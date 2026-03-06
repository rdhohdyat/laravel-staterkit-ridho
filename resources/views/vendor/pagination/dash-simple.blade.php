@if ($paginator->hasPages())
    <div style="display:flex;align-items:center;justify-content:space-between;width:100%;">
        <span style="font-size:13px;color:var(--muted);">
            Menampilkan {{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} dari {{ $paginator->total() }} pengguna
        </span>
        <div style="display:flex;gap:8px;">
            @if ($paginator->onFirstPage())
                <button class="btn btn-sm btn-secondary" disabled>Sebelumnya</button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-sm btn-secondary">Sebelumnya</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-sm btn-primary">Selanjutnya</a>
            @else
                <button class="btn btn-sm btn-primary" disabled>Selanjutnya</button>
            @endif
        </div>
    </div>
@endif
