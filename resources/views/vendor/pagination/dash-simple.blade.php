@if ($paginator->hasPages())
    <div style="display:flex;align-items:center;justify-content:space-between;width:100%;flex-wrap:wrap;gap:12px;">
        <span style="font-size:13px;color:var(--muted);">
            Menampilkan <span style="font-weight:600;color:var(--text);">{{ $paginator->firstItem() }}</span> -
            <span style="font-weight:600;color:var(--text);">{{ $paginator->lastItem() }}</span> dari
            <span style="font-weight:600;color:var(--text);">{{ $paginator->total() }}</span> data
        </span>
        <div style="display:flex;gap:8px;">
            @if ($paginator->onFirstPage())
                <button class="btn btn-sm btn-secondary" disabled style="padding:6px 12px;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                        style="margin-right:4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Sebelumnya
                </button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-sm btn-secondary"
                    style="padding:6px 12px;text-decoration:none;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                        style="margin-right:4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-sm btn-secondary"
                    style="padding:6px 12px;text-decoration:none;">
                    Selanjutnya
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                        style="margin-left:4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @else
                <button class="btn btn-sm btn-secondary" disabled style="padding:6px 12px;">
                    Selanjutnya
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                        style="margin-left:4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            @endif
        </div>
    </div>
@endif