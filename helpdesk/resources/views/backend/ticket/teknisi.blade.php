@extends('backend.main.index')
@push('title', 'Ticket Teknisi')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Ticket Teknisi</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item active">Ticket Teknisi</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header p-2">
                        <ul class="nav nav-tabs" id="ticket-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="baru-tab" data-toggle="tab" href="#baru" role="tab" aria-controls="baru" aria-selected="true">
                                    <span class="badge bg-info">{{ $stats['baru'] ?? 0 }}</span> Baru (Disposisi)
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="proses-tab" data-toggle="tab" href="#proses" role="tab" aria-controls="proses" aria-selected="false">
                                    <span class="badge bg-warning">{{ $stats['proses'] ?? 0 }}</span> Proses
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="selesai-tab" data-toggle="tab" href="#selesai" role="tab" aria-controls="selesai" aria-selected="false">
                                    <span class="badge bg-success">{{ $stats['selesai'] ?? 0 }}</span> Selesai
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tutup-tab" data-toggle="tab" href="#tutup" role="tab" aria-controls="tutup" aria-selected="false">
                                    <span class="badge bg-secondary">{{ $stats['tutup'] ?? 0 }}</span> Tutup Tiket
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane active" id="baru" role="tabpanel" aria-labelledby="baru-tab">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" style="width: 100%;">
                                        <thead class="bg-info">
                                        <tr>
                                            <th style="width: 50px;">No</th>
                                            <th>Nomor</th>
                                            <th>Pelapor</th>
                                            <th>Kategori</th>
                                            <th>Judul</th>
                                            <th>Prioritas</th>
                                            <th>Tanggal</th>
                                            <th style="width: 120px;" class="text-center">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($dataBaru as $index => $ticket)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $ticket->ticket_number }}</td>
                                                <td>{{ $ticket->user->name ?? '-' }}</td>
                                                <td><span class="badge badge-light">{{ $ticket->categoryData->name ?? 'Umum' }}</span></td>
                                                <td>{{ $ticket->title }}</td>
                                                <td><span class="badge {{ $ticket->priority_badge_color }}">{{ $ticket->priority }}</span></td>
                                                <td>{{ $ticket->created_at->format('d M Y') }}</td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-info btn-action" data-action="show" data-url="ticket" data-id="{{ $ticket->id }}" title="Detail"><i class="fas fa-eye"></i></button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="8" class="text-center text-muted">Belum ada ticket baru</td></tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane" id="proses" role="tabpanel" aria-labelledby="proses-tab">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" style="width: 100%;">
                                        <thead class="bg-warning">
                                        <tr>
                                            <th style="width: 50px;">No</th>
                                            <th>Nomor</th>
                                            <th>Pelapor</th>
                                            <th>Kategori</th>
                                            <th>Judul</th>
                                            <th>Prioritas</th>
                                            <th>Tanggal</th>
                                            <th style="width: 120px;" class="text-center">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($dataProses as $index => $ticket)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $ticket->ticket_number }}</td>
                                                <td>{{ $ticket->user->name ?? '-' }}</td>
                                                <td><span class="badge badge-light">{{ $ticket->categoryData->name ?? 'Umum' }}</span></td>
                                                <td>{{ $ticket->title }}</td>
                                                <td><span class="badge {{ $ticket->priority_badge_color }}">{{ $ticket->priority }}</span></td>
                                                <td>{{ $ticket->created_at->format('d M Y') }}</td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-info btn-action" data-action="show" data-url="ticket" data-id="{{ $ticket->id }}" title="Detail"><i class="fas fa-eye"></i></button>
                                                    @if($user->update)
                                                        <button type="button" class="btn btn-sm btn-warning btn-action" data-action="edit" data-url="ticket" data-id="{{ $ticket->id }}" title="Edit"><i class="fas fa-edit"></i></button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="8" class="text-center text-muted">Belum ada ticket yang sedang diproses</td></tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane" id="selesai" role="tabpanel" aria-labelledby="selesai-tab">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" style="width: 100%;">
                                        <thead class="bg-success">
                                        <tr>
                                            <th style="width: 50px;">No</th>
                                            <th>Nomor</th>
                                            <th>Pelapor</th>
                                            <th>Kategori</th>
                                            <th>Judul</th>
                                            <th>Prioritas</th>
                                            <th>Tanggal</th>
                                            <th style="width: 120px;" class="text-center">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($dataSelesai as $index => $ticket)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $ticket->ticket_number }}</td>
                                                <td>{{ $ticket->user->name ?? '-' }}</td>
                                                <td><span class="badge badge-light">{{ $ticket->categoryData->name ?? 'Umum' }}</span></td>
                                                <td>{{ $ticket->title }}</td>
                                                <td><span class="badge {{ $ticket->priority_badge_color }}">{{ $ticket->priority }}</span></td>
                                                <td>{{ $ticket->created_at->format('d M Y') }}</td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-info btn-action" data-action="show" data-url="ticket" data-id="{{ $ticket->id }}" title="Detail"><i class="fas fa-eye"></i></button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="8" class="text-center text-muted">Belum ada ticket selesai</td></tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane" id="tutup" role="tabpanel" aria-labelledby="tutup-tab">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" style="width: 100%;">
                                        <thead class="bg-secondary">
                                        <tr>
                                            <th style="width: 50px;">No</th>
                                            <th>Nomor</th>
                                            <th>Pelapor</th>
                                            <th>Kategori</th>
                                            <th>Judul</th>
                                            <th>Prioritas</th>
                                            <th>Tanggal Selesai</th>
                                            <th style="width: 120px;" class="text-center">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($dataTutup as $index => $ticket)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $ticket->ticket_number }}</td>
                                                <td>{{ $ticket->user->name ?? '-' }}</td>
                                                <td><span class="badge badge-light">{{ $ticket->categoryData->name ?? 'Umum' }}</span></td>
                                                <td>{{ $ticket->title }}</td>
                                                <td><span class="badge {{ $ticket->priority_badge_color }}">{{ $ticket->priority }}</span></td>
                                                <td>{{ $ticket->resolved_at ? $ticket->resolved_at->format('d M Y') : '-' }}</td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-info btn-action" data-action="show" data-url="ticket" data-id="{{ $ticket->id }}" title="Detail"><i class="fas fa-eye"></i></button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="8" class="text-center text-muted">Belum ada ticket yang ditutup</td></tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@push('js')
    <script>
        $(function() {
            $('#ticket-tabs a').on('click', function(e) {
                e.preventDefault();
                $(this).tab('show');
            });
        });
    </script>
@endpush
