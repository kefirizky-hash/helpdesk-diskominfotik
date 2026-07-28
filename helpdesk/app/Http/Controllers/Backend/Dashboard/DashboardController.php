<?php

namespace App\Http\Controllers\Backend\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->level->code === 'teknisi') {
            return $this->teknisiDashboard();
        }

        $data['ticketStats'] = [
            'inbox' => Ticket::inbox()->count(),
            'disposisi' => Ticket::disposisi()->count(),
            'proses' => Ticket::proses()->count(),
            'selesai' => Ticket::selesai()->count(),
        ];
        $data['topTopics'] = Ticket::selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
        $data['priorities'] = Ticket::selectRaw('priority, count(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority')
            ->toArray();

        return view($this->view.'.index', $data);
    }

    public function teknisiDashboard()
    {
        $userId = auth()->id();
        $data['stats'] = [
            'masuk' => Ticket::where('assigned_to', $userId)->where('status', 'disposisi')->count(),
            'proses' => Ticket::where('assigned_to', $userId)->where('status', 'proses')->count(),
            'prioritas' => Ticket::where('assigned_to', $userId)->whereIn('priority', ['tinggi', 'kritis'])->whereIn('status', ['disposisi', 'proses'])->count(),
            'tutup' => Ticket::where('assigned_to', $userId)->where('status', 'selesai')->whereMonth('resolved_at', date('m'))->count(),
        ];
        $data['tickets'] = Ticket::with('user', 'categoryData')
            ->where('assigned_to', $userId)
            ->whereIn('status', ['disposisi', 'proses'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('backend.dashboard.teknisi', $data);
    }
}
