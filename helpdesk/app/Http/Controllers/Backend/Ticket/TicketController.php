<?php

namespace App\Http\Controllers\Backend\Ticket;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TicketController extends Controller
{
    public function index()
    {
        if (auth()->user()->level->code === 'teknisi') {
            return $this->teknisiView();
        }

        $data['stats'] = [
            'total' => Ticket::count(),
            'inbox' => Ticket::inbox()->count(),
            'disposisi' => Ticket::disposisi()->count(),
            'proses' => Ticket::proses()->count(),
            'selesai' => Ticket::selesai()->count(),
            'kritis' => Ticket::where('priority', 'kritis')->count(),
        ];

        return view($this->view.'.index', $data);
    }

    public function teknisiView()
    {
        $userId = auth()->id();
        $data['stats'] = [
            'baru' => Ticket::where('assigned_to', $userId)->where('status', 'disposisi')->count(),
            'proses' => Ticket::where('assigned_to', $userId)->where('status', 'proses')->count(),
            'selesai' => Ticket::where('assigned_to', $userId)->where('status', 'selesai')->count(),
            'tutup' => Ticket::where('assigned_to', $userId)->whereNotNull('resolved_at')->count(),
        ];
        
        $data['dataBaru'] = Ticket::with('user', 'categoryData')
            ->where('assigned_to', $userId)
            ->where('status', 'disposisi')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $data['dataProses'] = Ticket::with('user', 'categoryData')
            ->where('assigned_to', $userId)
            ->where('status', 'proses')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $data['dataSelesai'] = Ticket::with('user', 'categoryData')
            ->where('assigned_to', $userId)
            ->where('status', 'selesai')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $data['dataTutup'] = Ticket::with('user', 'categoryData')
            ->where('assigned_to', $userId)
            ->whereNotNull('resolved_at')
            ->orderBy('resolved_at', 'desc')
            ->get();

        return view($this->view.'.teknisi', $data);
    }

    public function create()
    {
        $data['users'] = User::where('deleted_at', null)->pluck('name', 'id');
        $data['categories'] = TicketCategory::active()->pluck('name', 'id');

        return view($this->view.'.create', $data);
    }

    public function data(Request $request)
    {
        $data = Ticket::with('user', 'assignedTo', 'categoryData');
        $user = $request->user();

        if ($user->level->code !== 'root') {
            $data->where('user_id', $user->id);
        }

        return datatables()->of($data)
            ->editColumn('priority', fn ($t) => $t->priority_badge)
            ->editColumn('status', fn ($t) => $t->status_badge)
            ->editColumn('user_id', fn ($t) => $t->user->name ?? '-')
            ->editColumn('assigned_to', fn ($t) => $t->assignedTo ? $t->assignedTo->name : '-')
            ->addColumn('action', function ($data) use ($user) {
                $button = '';
                if ($user->read) {
                    $button .= '<button type="button" class="btn-action btn btn-sm btn-outline" data-title="Detail" data-action="show" data-url="'.$this->url.'" data-id="'.$data->id.'" title="Tampilkan"><i class="fa fa-eye text-info"></i></button>';
                }
                if ($user->update && in_array($data->status, ['inbox', 'disposisi', 'proses'])) {
                    $button .= '<button class="btn-action btn btn-sm btn-outline" data-title="Edit" data-action="edit" data-url="'.$this->url.'" data-id="'.$data->id.'" title="Edit"> <i class="fa fa-edit text-warning"></i> </button> ';
                }
                if ($user->delete) {
                    $button .= '<button class="btn-action btn btn-sm btn-outline" data-title="Delete" data-action="delete" data-url="'.$this->url.'" data-id="'.$data->id.'" title="Delete"> <i class="fa fa-trash text-danger"></i> </button>';
                }

                return "<div class='btn-group'>".$button.'</div>';
            })
            ->addIndexColumn()
            ->rawColumns(['priority', 'status', 'action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'priority' => 'required|in:rendah,sedang,tinggi,kritis',
            'category' => 'nullable|exists:ticket_categories,id',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Data gagal disimpan',
                'data' => $validated->errors(),
            ]);
        }

        $request->merge(['user_id' => $request->user()->id]);

        if ($ticket = Ticket::create($request->all())) {
            $ticket->responses()->create([
                'user_id' => $request->user()->id,
                'message' => $request->description,
                'is_internal' => false,
            ]);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $ticket->files()->create([
                        'data' => [
                            'name' => $file->getClientOriginalName(),
                            'disk' => config('filesystems.default'),
                            'target' => Storage::putFile('tickets', $file),
                        ],
                    ]);
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Ticket berhasil dibuat',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Data gagal disimpan',
        ]);
    }

    public function show($id)
    {
        $data['ticket'] = Ticket::with('user', 'assignedTo', 'responses.user', 'files')->find($id);
        $data['users'] = User::where('deleted_at', null)->pluck('name', 'id');

        return view($this->view.'.show', $data);
    }

    public function edit($id)
    {
        $data['data'] = Ticket::find($id);
        $data['users'] = User::where('deleted_at', null)->pluck('name', 'id');
        $data['categories'] = TicketCategory::active()->pluck('name', 'id');

        return view($this->view.'.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $validated = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'priority' => 'required|in:rendah,sedang,tinggi,kritis',
            'status' => 'required|in:inbox,disposisi,proses,selesai',
            'assigned_to' => 'nullable|exists:users,id',
            'category' => 'nullable|exists:ticket_categories,id',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Data gagal disimpan',
                'data' => $validated->errors(),
            ]);
        }

        $ticket = Ticket::find($id);

        if ($request->has('description') && $request->description) {
            $ticket->responses()->create([
                'user_id' => $request->user()->id,
                'message' => $request->description,
                'is_internal' => $request->get('is_internal', false),
            ]);
        }

        $request->merge(['assigned_to' => $request->get('assigned_to')]);
        if ($request->get('status') === 'selesai') {
            $request->merge(['resolved_at' => now()]);
        }

        if ($ticket->update($request->all())) {
            return response()->json([
                'status' => true,
                'message' => 'Ticket berhasil diperbarui',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Data gagal disimpan',
        ]);
    }

    public function delete($id)
    {
        $data = Ticket::find($id);

        return view($this->view.'.delete', compact('data'));
    }

    public function destroy($id)
    {
        $data = Ticket::find($id);

        if ($data->delete()) {
            return response()->json([
                'status' => true,
                'message' => 'Ticket berhasil dihapus',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Data gagal dihapus',
        ]);
    }

    public function assign(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'ticket_id' => 'required|exists:tickets,id',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Data gagal disimpan',
                'data' => $validated->errors(),
            ]);
        }

        $ticket = Ticket::find($request->ticket_id);
        $ticket->update([
            'status' => 'disposisi',
            'assigned_to' => $request->user_id,
        ]);

        $ticket->responses()->create([
            'user_id' => $request->user()->id,
            'message' => 'Ticket dideposisi ke '.User::find($request->user_id)->name,
            'is_internal' => true,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Ticket berhasil dideposisi',
        ]);
    }

    public function response(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'ticket_id' => 'required|exists:tickets,id',
            'message' => 'required',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Respons gagal disimpan',
                'data' => $validated->errors(),
            ]);
        }

        $ticket = Ticket::find($request->ticket_id);
        $ticket->responses()->create([
            'user_id' => $request->user()->id,
            'message' => $request->message,
            'is_internal' => $request->get('is_internal', false),
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $ticket->responses->last()->files()->create([
                    'data' => [
                        'name' => $file->getClientOriginalName(),
                        'disk' => config('filesystems.default'),
                        'target' => Storage::putFile('ticket_responses', $file),
                    ],
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Respons berhasil dikirim',
        ]);
    }
}
