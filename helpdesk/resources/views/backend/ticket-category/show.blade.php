<div class="panel">
    <div class="panel-body">
        <table class="table table-bordered">
            <tr>
                <th width="40%">Nama Kategori</th>
                <td>{{ $data->name }}</td>
            </tr>
            <tr>
                <th>Kode</th>
                <td>{{ $data->code }}</td>
            </tr>
            <tr>
                <th>Icon</th>
                <td><i class="{{ $data->icon }}"></i> {{ $data->icon }}</td>
            </tr>
            <tr>
                <th>Warna</th>
                <td><span style="background: {{ $data->color }}; color: #fff; padding: 5px 10px; border-radius: 3px;">{{ $data->color }}</span></td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $data->active ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Nonaktif</span>' }}</td>
            </tr>
            <tr>
                <th>Ticket Terkait</th>
                <td>{{ $data->tickets_count ?? 0 }} ticket</td>
            </tr>
            <tr>
                <th>Dibuat Pada</th>
                <td>{{ $data->created_at->format('d M Y H:i') }}</td>
            </tr>
            <tr>
                <th>Terakhir Update</th>
                <td>{{ $data->updated_at->format('d M Y H:i') }}</td>
            </tr>
        </table>
    </div>
</div>
<script>
    $('.modal-title').html('<i class="fa fa-info-circle"></i> Detail Kategori: {{ $data->name }}');
</script>
