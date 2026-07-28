@extends('backend.main.index')
@push('title', $page->title ?? 'Ticket')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1><i class="{{ $page->icon }}"></i> {{ $page->title ?? 'Ticket' }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item active">{{ $page->subtitle ?? 'Manajemen Ticket Helpdesk' }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $stats['inbox'] ?? 0 }}</h3>
                                <p>Inbox</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-inbox"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $stats['disposisi'] ?? 0 }}</h3>
                                <p>Disposisi</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-times"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3>{{ $stats['proses'] ?? 0 }}</h3>
                                <p>Proses</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-spinner"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $stats['selesai'] ?? 0 }}</h3>
                                <p>Selesai</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Daftar Ticket</h3>
                                @if($user->create)
                                    <button type="button" class="btn btn-success btn-sm float-right btn-action" data-title="Buat Ticket" data-action="create" data-url="{{ $page->url ?? '' }}">
                                        <i class="fas fa-plus-circle"></i> Buat Ticket
                                    </button>
                                @endif
                            </div>
                            <div class="card-body">
                                <table id="datatable" class="table table-bordered table-striped table-hover" style="width: 100%;">
                                    <thead>
                                    <tr>
                                        <th style="width: 50px;">No</th>
                                        <th>Nomor Ticket</th>
                                        <th>Judul</th>
                                        <th>Pelapor</th>
                                        <th>Ditugaskan</th>
                                        <th>Prioritas</th>
                                        <th>Status</th>
                                        <th style="width: 150px;" class="text-center">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@push('js')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{ url('/js/'.$backend.'/'.$page->code.'/datatable.js') }}"></script>
@endpush
