@props([
    'type' => 'info',
    'duration' => 3000
])

@php
    $configs = [
        'info' => [
            'bg' => 'white',
            'border' => '#bfdbfe',
            'icon_color' => '#3b82f6',
            'icon' => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>'
        ],
        'success' => [
            'bg' => 'white',
            'border' => '#bbf7d0',
            'icon_color' => '#22c55e',
            'icon' => '<path d="M20 7l-8 8-4-4"/>'
        ],
        'warning' => [
            'bg' => 'white',
            'border' => '#fde68a',
            'icon_color' => '#f59e0b',
            'icon' => '<path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>'
        ],
        'error' => [
            'bg' => 'white',
            'border' => '#fecdd3',
            'icon_color' => '#e11d48',
            'icon' => '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>'
        ]
    ][$type] ?? $configs['info'];
@endphp

<div 
    x-data="{ show: false, message: '', timer: null }"
    x-show="show"
    x-on:notify.window="
        message = $event.detail.message;
        if ($event.detail.type === @js($type) || (!$event.detail.type && @js($type) === 'info')) {
            show = true;
            clearTimeout(timer);
            timer = setTimeout(() => show = false, @js($duration));
        }
    "
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-x-8"
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 translate-x-8"
    style="display: none; position: fixed; top: 24px; right: 24px; z-index: 100000; width: 100%; max-width: 380px; padding: 16px; background: white; border-radius: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.12); border: 1px solid {{ $configs['border'] }}; overflow: hidden;"
>
    <div style="display: flex; gap: 12px; align-items: flex-start;">
        <div style="width: 36px; height: 36px; border-radius: 10px; background: {{ $configs['bg'] }}; border: 1px solid {{ $configs['border'] }}; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="{{ $configs['icon_color'] }}" stroke-width="2.5">
                {!! $configs['icon'] !!}
            </svg>
        </div>
        <div style="flex: 1; padding-top: 2px;">
            <p x-text="message" style="font-size: 13px; font-weight: 600; color: var(--text); line-height: 1.5;"></p>
        </div>
        <button @click="show = false" style="background: none; border: none; padding: 4px; color: var(--muted-light); cursor: pointer; opacity: 0.6;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.6">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>
    </div>
    
    <!-- Progress Bar (Optional visual duration) -->
    <div style="position: absolute; bottom: 0; left: 0; height: 3px; background: {{ $configs['icon_color'] }}; opacity: 0.15; transition: width linear;" :style="{ width: show ? '100%' : '0%', transitionDuration: show ? @js($duration) + 'ms' : '0ms' }"></div>
</div>
