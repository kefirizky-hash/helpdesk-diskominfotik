{!! html()->form('PUT', route($page->url.'.update', $data->id))->id('form-edit-'.$page->code)->open() !!}
<div class="panel">
    <div class="panel-body">
        <div class="form-group">
            {!! html()->label('Nama Kategori','name')->class('control-label') !!}
            <span class="text-danger">*</span>
            {!! html()->text('name', $data->name)->class('form-control')->required() !!}
        </div>
        <div class="form-group">
            {!! html()->label('Kode','code')->class('control-label') !!}
            <span class="text-danger">*</span>
            <span class="text-muted">Tidak dapat diubah setelah dibuat</span>
            {!! html()->text('code', $data->code)->class('form-control')->attribute('readonly', true) !!}
        </div>
        <div class="form-group">
            {!! html()->label('Icon (FontAwesome)','icon')->class('control-label') !!}
            <span class="text-muted">Contoh: fa fa-network-wired</span>
            {!! html()->text('icon', $data->icon)->placeholder('FontAwesome icon class')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Warna','color')->class('control-label') !!}
            <span class="text-muted">Contoh: #00a65a (hex code)</span>
            {!! html()->text('color', $data->color)->placeholder('#00a65a')->class('form-control') !!}
        </div>
        <div class="form-group">
            <div class="checkbox">
                {!! html()->checkbox('active', $data->active, 1)->id('active') !!}
                {!! html()->label('Aktif', 'active') !!}
            </div>
        </div>
    </div>
</div>
{!! html()->hidden('table-id','datatable') !!}
{!! html()->form()->close() !!}
<script>
    $('.modal-title').html('<i class="fa fa-edit"></i> Edit Kategori: {{ $data->name }}');
</script>
