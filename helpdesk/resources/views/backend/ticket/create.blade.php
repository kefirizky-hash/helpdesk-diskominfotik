{!! html()->form('POST', route($page->url.'.store'))->id('form-create-'.$page->code)->open() !!}
<div class="panel">
    <div class="panel-body">
        <div class="form-group">
            {!! html()->label('Judul Ticket','title')->class('control-label') !!}
            <span class="text-danger">*</span>
            {!! html()->text('title')->placeholder('Masukkan judul ticket')->class('form-control')->required() !!}
        </div>
        <div class="form-group">
            {!! html()->label('Kategori','category')->class('control-label') !!}
            {!! html()->select('category', $categories ?? [])->class('form-control select2')->placeholder('Pilih Kategori') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Prioritas','priority')->class('control-label') !!}
            <span class="text-danger">*</span>
            {!! html()->select('priority', ['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi', 'kritis' => 'Kritis'])->class('form-control select2')->required() !!}
        </div>
        <div class="form-group">
            {!! html()->label('Deskripsi','description')->class('control-label') !!}
            <span class="text-danger">*</span>
            {!! html()->textarea('description')->rows(5)->placeholder('Jelaskan masalah secara detail')->class('form-control')->required() !!}
        </div>
        <div class="form-group">
            {!! html()->label('Lampiran','attachments')->class('control-label') !!}
            {!! html()->file('attachments[]')->class('form-control')->attribute('multiple', true) !!}
            <small class="text-muted">File maksimal 5MB (jpg, png, pdf, doc, docx)</small>
        </div>
    </div>
</div>
{!! html()->hidden('table-id','datatable') !!}
{!! html()->form()->close() !!}
<script>
    $('.modal-title').html('<i class="fa fa-plus"></i> Buat Ticket Baru');
    $('.select2').select2({
        dropdownParent: $('.modal')
    });
</script>
