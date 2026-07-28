{!! html()->form('DELETE', route($page->url.'.destroy', $data->id))->id('form-delete-'.$page->code)->open() !!}
<div class="panel">
    <div class="panel-body">
        <h5 class="text-danger mb-3">Apakah Anda yakin ingin menghapus kategori ini?</h5>
        <table class="table table-bordered">
            <tr>
                <th width="30%">Nama Kategori</th>
                <td>{{ $data->name }}</td>
            </tr>
            <tr>
                <th>Kode</th>
                <td>{{ $data->code }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $data->active ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Nonaktif</span>' }}</td>
            </tr>
        </table>
        <div class="alert alert-warning">
            <i class="fa fa-warning"></i> Data yang dihapus tidak dapat dikembalikan dan akan menghapus relasi dengan ticket!
        </div>
    </div>
</div>
{!! html()->hidden('table-id','datatable') !!}
{!! html()->form()->close() !!}
<script>
    $('.modal-title').html('<i class="fa fa-trash"></i> Hapus Kategori: {{ $data->name }}');
</script>
