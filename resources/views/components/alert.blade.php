@props([
    'type' => 'info',
    'title' => null,
    'dismissible' => true
])

@php
    $configs = [
        'info' => [
            'bg' => '#eff6ff',
            'border' => '#bfdbfe',
            'icon_color' => '#3b82f6',
            'title_color' => '#1d4ed8',
            'text_color' => '#3b82f6',
            'icon' => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>'
        ],
        'success' => [
            'bg' => 'var(--brand-light)',
            'border' => '#bbf7d0',
            'icon_color' => '#22c55e',
            'title_color' => '#166534',
            'text_color' => '#16a34a',
            'icon' => '<path d="M20 7l-8 8-4-4"/>'
        ],
        'warning' => [
            'bg' => '#fffbeb',
            'border' => '#fde68a',
            'icon_color' => '#f59e0b',
            'title_color' => '#92400e',
            'text_color' => '#d97706',
            'icon' => '<path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>'
        ],
        'error' => [
            'bg' => '#fff1f2',
            'border' => '#fecdd3',
            'icon_color' => '#e11d48',
            'title_color' => '#9f1239',
            'text_color' => '#e11d48',
            'icon' => '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>'
        ]
    ][$type] ?? $configs['info'];
@endphp

<div 
    x-data="{ show: true }"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    style="display: flex; gap: 12px; padding: 14px 16px; border-radius: 14px; background: {{ $configs['bg'] }}; border: 1px solid {{ $configs['border'] }}; position: relative;"
>
    <!-- Icon -->
    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="{{ $configs['icon_color'] }}" stroke-width="2" style="flex-shrink: 0; margin-top: 2px;">
        {!! $configs['icon'] !!}
    </svg>

    <!-- Content -->
    <div style="flex: 1;">
        @if($title)
            <p style="font-size: 14px; font-weight: 700; color: {{ $configs['title_color'] }}; margin-bottom: 2px;">{{ $title }}</p>
        @endif
        <div style="font-size: 13px; color: {{ $configs['text_color'] }}; line-height: 1.5;">
            {{ $slot }}
        </div>
    </div>

    <!-- Dismiss Button -->
    @if($dismissible)
        <button @click="show = false" style="background: none; border: none; padding: 4px; color: {{ $configs['icon_color'] }}; opacity: 0.7; cursor: pointer; transition: opacity 0.2s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.7">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>
    @endif
</div>
