{!! html()->form('PUT', route($page->url.'.update', $data->id))->id('form-edit-'.$page->code)->open() !!}
<div class="panel">
    <div class="panel-body">
        <div class="form-group">
            {!! html()->label('Nomor Ticket','ticket_number')->class('control-label') !!}
            {!! html()->text('ticket_number', $data->ticket_number)->class('form-control')->attribute('readonly', true) !!}
        </div>
        <div class="form-group">
            {!! html()->label('Judul Ticket','title')->class('control-label') !!}
            <span class="text-danger">*</span>
            {!! html()->text('title', $data->title)->placeholder('Masukkan judul ticket')->class('form-control')->required() !!}
        </div>
        <div class="form-group">
            {!! html()->label('Kategori','category')->class('control-label') !!}
            {!! html()->select('category', $categories ?? [], $data->category)->class('form-control select2')->placeholder('Pilih Kategori') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Prioritas','priority')->class('control-label') !!}
            <span class="text-danger">*</span>
            {!! html()->select('priority', ['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi', 'kritis' => 'Kritis'], $data->priority)->class('form-control select2')->required() !!}
        </div>
        <div class="form-group">
            {!! html()->label('Status','status')->class('control-label') !!}
            <span class="text-danger">*</span>
            {!! html()->select('status', ['inbox' => 'Inbox', 'disposisi' => 'Disposisi', 'proses' => 'Proses', 'selesai' => 'Selesai'], $data->status)->class('form-control select2')->required() !!}
        </div>
        <div class="form-group">
            {!! html()->label('Ditugaskan Kepada','assigned_to')->class('control-label') !!}
            {!! html()->select('assigned_to', $users ?? [], $data->assigned_to)->class('form-control select2')->placeholder('Pilih Teknisi') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Catatan / Respon','description')->class('control-label') !!}
            {!! html()->textarea('description')->rows(4)->placeholder('Tambahkan catatan atau respon')->class('form-control') !!}
        </div>
        <div class="form-group">
            <div class="checkbox">
                {!! html()->checkbox('is_internal', false, 0)->id('is_internal') !!}
                {!! html()->label('Catatan internal (tidak terlihat oleh pelapor)', 'is_internal') !!}
            </div>
        </div>
    </div>
</div>
{!! html()->hidden('table-id','datatable') !!}
{!! html()->form()->close() !!}
<script>
    $('.modal-title').html('<i class="fa fa-edit"></i> Edit Ticket #{{ $data->ticket_number }}');
    $('.select2').select2({
        dropdownParent: $('.modal')
    });
</script>
