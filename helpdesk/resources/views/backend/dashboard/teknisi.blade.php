@extends('backend.main.index')
@push('title', 'Dashboard Teknisi')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Dashboard Teknisi</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item active">Dashboard Teknisi</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $stats['masuk'] ?? 0 }}</h3>
                                <p>Tiket Masuk</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-inbox"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $stats['proses'] ?? 0 }}</h3>
                                <p>Sedang Dikerjakan</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-refresh"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $stats['prioritas'] ?? 0 }}</h3>
                                <p>Prioritas Tinggi</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-exclamation-triangle"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $stats['tutup'] ?? 0 }}</h3>
                                <p>Ditutup Bulan Ini</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-7">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-list"></i> Tiket Saya</h3>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table class="table table-hover text-nowrap mb-0">
                                    <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nomor</th>
                                        <th>Pelapor</th>
                                        <th>Kategori</th>
                                        <th>Judul</th>
                                        <th>Tanggal</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($tickets as $index => $ticket)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><a href="#" class="btn-action text-primary" data-action="show" data-url="ticket" data-id="{{ $ticket->id }}">{{ $ticket->ticket_number }}</a></td>
                                            <td>{{ $ticket->user->name ?? '-' }}</td>
                                            <td><span class="badge badge-primary">{{ $ticket->categoryData->name ?? 'Umum' }}</span></td>
                                            <td>{{ $ticket->title }}</td>
                                            <td>{{ $ticket->created_at->format('d M Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">Belum ada tiket yang ditugaskan kepada Anda</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-chart-pie"></i> Statistik</h3>
                            </div>
                            <div class="card-body">
                                @foreach([
                                    'Tiket Masuk (Disposisi)' => ['value' => $stats['masuk'] ?? 0, 'color' => 'primary'],
                                    'Sedang Dikerjakan (Proses)' => ['value' => $stats['proses'] ?? 0, 'color' => 'success'],
                                    'Prioritas Tinggi' => ['value' => $stats['prioritas'] ?? 0, 'color' => 'warning'],
                                    'Tiket Ditutup (Bulan Ini)' => ['value' => $stats['tutup'] ?? 0, 'color' => 'danger'],
                                ] as $label => $item)
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>{{ $label }}</span>
                                            <strong>{{ $item['value'] }}</strong>
                                        </div>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-{{ $item['color'] }}" style="width: {{ max(0, min(100, $item['value'] * 10)) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@push('js')
    <script src="{{ url($template.'/assets/vendor_components/jquery-validation-1.17.0/lib/jquery.form.js') }}"></script>
    <script src="{{ url('js/jquery-crud.js?id='.time()) }}"></script>
@endpush
