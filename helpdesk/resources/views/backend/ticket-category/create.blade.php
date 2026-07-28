{!! html()->form('POST', route($page->url.'.store'))->id('form-create-'.$page->code)->open() !!}
<div class="panel">
    <div class="panel-body">
        <div class="form-group">
            {!! html()->label('Nama Kategori','name')->class('control-label') !!}
            <span class="text-danger">*</span>
            {!! html()->text('name')->placeholder('Contoh: Jaringan')->class('form-control')->required() !!}
        </div>
        <div class="form-group">
            {!! html()->label('Kode','code')->class('control-label') !!}
            <span class="text-danger">*</span>
            <span class="text-muted">Contoh: jaringan</span>
            {!! html()->text('code')->placeholder('Kode kategori (huruf kecil, tanpa spasi)')->class('form-control')->required() !!}
        </div>
        <div class="form-group">
            {!! html()->label('Icon (FontAwesome)','icon')->class('control-label') !!}
            <span class="text-muted">Contoh: fa fa-network-wired</span>
            {!! html()->text('icon')->placeholder('FontAwesome icon class')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Warna','color')->class('control-label') !!}
            <span class="text-muted">Contoh: #00a65a (hex code)</span>
            {!! html()->text('color')->placeholder('#00a65a')->class('form-control') !!}
        </div>
        <div class="form-group">
            <div class="checkbox">
                {!! html()->checkbox('active', true, 1)->id('active') !!}
                {!! html()->label('Aktif (tick untuk mengaktifkan)', 'active') !!}
            </div>
        </div>
    </div>
</div>
{!! html()->hidden('table-id','datatable') !!}
{!! html()->form()->close() !!}
<script>
    $('.modal-title').html('<i class="fa fa-plus"></i> Tambah Kategori');
</script>
