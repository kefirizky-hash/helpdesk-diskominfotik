<aside class="control-sidebar control-sidebar-dark">
    <div class="p-3">
        <h5>FAQ & Help</h5>
        <div class="mb-4">
            <input type="text" id="search-faq" class="form-control form-control-sm" placeholder="Cari FAQ...">
        </div>
        <div class="media-list" id="faq-list">
        </div>
        <div class="text-center mt-3">
            <a href="{{ url(config('master.app.url.backend').'/faq') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-list"></i> Lihat Semua FAQ
            </a>
        </div>
    </div>
</aside>
