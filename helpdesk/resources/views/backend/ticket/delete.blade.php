{!! html()->form('DELETE', route($page->url.'.destroy', $data->id))->id('form-delete-'.$page->code)->open() !!}
<div class="panel">
    <div class="panel-body">
        <h5 class="text-danger mb-3">Apakah Anda yakin ingin menghapus ticket ini?</h5>
        <table class="table table-bordered">
            <tr>
                <th width="30%">Nomor Ticket</th>
                <td>{{ $data->ticket_number }}</td>
            </tr>
            <tr>
                <th>Judul</th>
                <td>{{ $data->title }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{!! $data->status_badge !!}</td>
            </tr>
            <tr>
                <th>Pelapor</th>
                <td>{{ $data->user->name ?? '-' }}</td>
            </tr>
        </table>
        <div class="alert alert-warning">
            <i class="fa fa-warning"></i> Data yang dihapus tidak dapat dikembalikan!
        </div>
    </div>
</div>
{!! html()->hidden('table-id','datatable') !!}
{!! html()->form()->close() !!}
<script>
    $('.modal-title').html('<i class="fa fa-trash"></i> Hapus Ticket #{{ $data->ticket_number }}');
</script>
