<div class="row g-3 align-items-center mb-3">
    <div class="col-12 col-md-auto d-flex align-items-center gap-2">
        <span class="text-muted small">Tampilkan</span>
        <form action="{{ url()->current() }}" method="GET" id="form-per-page">
            @foreach(request()->except(['per_page', 'page']) as $key => $val)
                @if(is_array($val))
                    @foreach($val as $v)
                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                    @endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endif
            @endforeach
            <select name="per_page" class="form-select form-select-sm" onchange="document.getElementById('form-per-page').submit()" style="width: 75px;">
                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
            </select>
        </form>
        <span class="text-muted small">data</span>
    </div>

    <div class="col-12 col-md ms-md-auto d-flex flex-wrap justify-content-md-end align-items-center gap-2">
        @if(request()->hasAny(['search', 'date_filter', 'status_filter', 'status_manajer', 'status_pengadaan', 'status_logistik', 'status', 'supplier_id', 'produk_jadi_id', 'status_bahan', 'role']))
            <a href="{{ url()->current() }}" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-arrow-counterclockwise"></i>
                <span>Reset Filter</span>
            </a>
        @endif

        <form id="form-pencarian" action="{{ url()->current() }}" method="GET" class="d-flex gap-2">
            @foreach(request()->except(['search', 'page']) as $key => $val)
                @if(is_array($val))
                    @foreach($val as $v)
                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                    @endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endif
            @endforeach
            <div class="input-group input-group-sm" style="min-width: 220px; max-width: 320px;">
                <span class="input-group-text bg-white border-end-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="input-pencarian" name="search" class="form-control border-start-0 ps-0" 
                       placeholder="Cari data..." value="{{ request('search') }}">
                @if(request('search'))
                    <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="btn btn-sm btn-outline-secondary d-flex align-items-center" title="Hapus kata kunci">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="mb-3 px-1 d-flex justify-content-between align-items-center">
    <span class="text-muted small">
        Menampilkan <strong>{{ method_exists($collection, 'firstItem') ? ($collection->firstItem() ?? 0) : 1 }}</strong>–<strong>{{ method_exists($collection, 'lastItem') ? ($collection->lastItem() ?? 0) : count($collection) }}</strong> dari <strong>{{ method_exists($collection, 'total') ? ($collection->total() ?? 0) : count($collection) }}</strong> data
    </span>
</div>