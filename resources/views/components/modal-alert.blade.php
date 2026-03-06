@props([
    'id',
    'type' => 'success',
    'title' => null,
    'show' => false
])

@php
    $configs = [
        'success' => [
            'bg' => '#f0fdf4',
            'icon_bg' => '#dcfce7',
            'icon_color' => '#16a34a',
            'btn_primary' => 'background: #16a34a; color: white;',
            'icon' => '<path d="M20 7l-8 8-4-4"/>'
        ],
        'error' => [
            'bg' => '#fff1f2',
            'icon_bg' => '#ffe4e6',
            'icon_color' => '#e11d48',
            'btn_primary' => 'background: #e11d48; color: white;',
            'icon' => '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>'
        ],
        'warning' => [
            'bg' => '#fffbeb',
            'icon_bg' => '#fef3c7',
            'icon_color' => '#d97706',
            'btn_primary' => 'background: #d97706; color: white;',
            'icon' => '<path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>'
        ],
        'info' => [
            'bg' => '#eff6ff',
            'icon_bg' => '#dbeafe',
            'icon_color' => '#2563eb',
            'btn_primary' => 'background: #2563eb; color: white;',
            'icon' => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>'
        ]
    ][$type] ?? $configs['success'];
@endphp

<div
    x-data="{ show: @js($show) }"
    x-show="show"
    x-on:open-alert-{{ $id }}.window="show = true"
    x-on:close-alert-{{ $id }}.window="show = false"
    x-on:keydown.escape.window="show = false"
    style="display: none; position: fixed; inset: 0; z-index: 100000; overflow-y: auto;"
>
    <!-- Backdrop -->
    <div 
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        style="position: fixed; inset: 0; background: rgba(0, 0, 0, 0.4); backdrop-filter: blur(4px); z-index: 100000;"
        @click="show = false"
    ></div>

    <!-- Alert Modal Content -->
    <div 
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        style="position: relative; margin: 10vh auto; width: 90%; max-width: 400px; background: white; border-radius: 20px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border: 1px solid var(--border); padding: 32px; text-align: center; z-index: 100001;"
    >
        <!-- Large Icon -->
        <div style="width: 64px; height: 64px; border-radius: 50%; background: {{ $configs['icon_bg'] }}; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
            <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="{{ $configs['icon_color'] }}" stroke-width="2.5">
                {!! $configs['icon'] !!}
            </svg>
        </div>

        <!-- Title -->
        @if($title)
            <h3 style="font-size: 20px; font-weight: 800; color: var(--text); letter-spacing: -0.03em; margin-bottom: 10px;">{{ $title }}</h3>
        @endif

        <!-- Message -->
        <div style="font-size: 14px; color: var(--muted); line-height: 1.6; margin-bottom: 28px;">
            {{ $slot }}
        </div>

        <!-- Actions -->
        <div style="display: flex; flex-direction: column; gap: 10px;">
            @isset($actions)
                {{ $actions }}
            @else
                <button @click="show = false" class="btn btn-primary" style="width: 100%; justify-content: center; {{ $configs['btn_primary'] }}">OK, Got it</button>
            @endisset
        </div>
    </div>
</div>
