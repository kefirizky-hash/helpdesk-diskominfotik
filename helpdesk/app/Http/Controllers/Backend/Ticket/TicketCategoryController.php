<?php

namespace App\Http\Controllers\Backend\Ticket;

use App\Http\Controllers\Controller;
use App\Models\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TicketCategoryController extends Controller
{
    public function index()
    {
        return view($this->view.'.index');
    }

    public function create()
    {
        return view($this->view.'.create');
    }

    public function data(Request $request)
    {
        $data = TicketCategory::withCount('tickets');

        return datatables()->of($data)
            ->addColumn('action', function ($data) use ($request) {
                $user = $request->user();
                $button = '';
                if ($user->read) {
                    $button .= '<button type="button" class="btn-action btn btn-sm btn-outline" data-title="Detail" data-action="show" data-url="'.$this->url.'" data-id="'.$data->id.'" title="Tampilkan"><i class="fa fa-eye text-info"></i></button>';
                }
                if ($user->update) {
                    $button .= '<button class="btn-action btn btn-sm btn-outline" data-title="Edit" data-action="edit" data-url="'.$this->url.'" data-id="'.$data->id.'" title="Edit"> <i class="fa fa-edit text-warning"></i> </button> ';
                }
                if ($user->delete) {
                    $button .= '<button class="btn-action btn btn-sm btn-outline" data-title="Delete" data-action="delete" data-url="'.$this->url.'" data-id="'.$data->id.'" title="Delete"> <i class="fa fa-trash text-danger"></i> </button>';
                }

                return "<div class='btn-group'>".$button.'</div>';
            })
            ->editColumn('active', fn ($t) => $t->active ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Nonaktif</span>')
            ->addIndexColumn()
            ->rawColumns(['action', 'active'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'name' => 'required|unique:ticket_categories,name',
            'code' => 'required|unique:ticket_categories,code',
            'active' => 'nullable',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Data gagal disimpan',
                'data' => $validated->errors(),
            ]);
        }

        $request->merge(['active' => $request->has('active')]);

        if ($category = TicketCategory::create($request->all())) {
            return response()->json([
                'status' => true,
                'message' => 'Kategori ticket berhasil dibuat',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Data gagal disimpan',
        ]);
    }

    public function show($id)
    {
        $data = TicketCategory::withCount('tickets')->find($id);

        return view($this->view.'.show', compact('data'));
    }

    public function edit($id)
    {
        $data = TicketCategory::find($id);

        return view($this->view.'.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validated = Validator::make($request->all(), [
            'name' => 'required|unique:ticket_categories,name,'.$id,
            'code' => 'required|unique:ticket_categories,code,'.$id,
            'active' => 'nullable',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Data gagal disimpan',
                'data' => $validated->errors(),
            ]);
        }

        $request->merge(['active' => $request->has('active')]);

        if (TicketCategory::find($id)->update($request->all())) {
            return response()->json([
                'status' => true,
                'message' => 'Kategori ticket berhasil diperbarui',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Data gagal disimpan',
        ]);
    }

    public function delete($id)
    {
        $data = TicketCategory::find($id);

        return view($this->view.'.delete', compact('data'));
    }

    public function destroy($id)
    {
        $data = TicketCategory::find($id);

        if ($data->delete()) {
            return response()->json([
                'status' => true,
                'message' => 'Kategori ticket berhasil dihapus',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Data gagal dihapus',
        ]);
    }
}
