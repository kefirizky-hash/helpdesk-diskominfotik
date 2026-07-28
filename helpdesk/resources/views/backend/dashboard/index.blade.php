@extends('backend.main.index')
@push('title', 'Dashboard')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Dashboard</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item active">Dashboard</li>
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
                                <h3>{{ $ticketStats['inbox'] ?? 0 }}</h3>
                                <p>Inbox</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-envelope"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $ticketStats['disposisi'] ?? 0 }}</h3>
                                <p>Disposisi</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-user-times"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $ticketStats['proses'] ?? 0 }}</h3>
                                <p>Proses</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-refresh"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $ticketStats['selesai'] ?? 0 }}</h3>
                                <p>Selesai</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-check"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Top 5 Topik</h3>
                            </div>
                            <div class="card-body">
                                @forelse($topTopics as $topic)
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>{{ $topic->category ?: 'Tanpa Kategori' }}</span>
                                            <strong>{{ $topic->total }}</strong>
                                        </div>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-primary" style="width: {{ max(5, min(100, $topic->total * 10)) }}%"></div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">Belum ada data ticket.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card card-danger">
                            <div class="card-header">
                                <h3 class="card-title">Prioritas</h3>
                            </div>
                            <div class="card-body">
                                @foreach(['rendah' => 'info', 'sedang' => 'primary', 'tinggi' => 'warning', 'kritis' => 'danger'] as $priority => $color)
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-capitalize">{{ $priority }}</span>
                                            <strong>{{ $priorities[$priority] ?? 0 }}</strong>
                                        </div>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-{{ $color }}" style="width: {{ max(5, min(100, ($priorities[$priority] ?? 0) * 10)) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @include('backend.main.menu.announcement')
                </div>
            </div>
        </section>
    </div>
@endsection
@push('js')
    <script src="{{ url($template.'/assets/vendor_components/jquery-validation-1.17.0/lib/jquery.form.js') }}"></script>
    <script src="{{ url('js/jquery-crud.js?id='.time()) }}"></script>
@endpush
