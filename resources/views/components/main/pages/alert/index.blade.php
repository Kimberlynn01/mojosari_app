@props(['type' => 'info', 'title' => '', 'message' => ''])

@php
    $styles = [
        'success' => [
            'wrap' => 'border-success-500 bg-success-50 dark:border-success-500/30 dark:bg-success-500/15',
            'icon' => 'text-success-500',
        ],
        'error' => [
            'wrap' => 'border-error-500 bg-error-50 dark:border-error-500/30 dark:bg-error-500/15',
            'icon' => 'text-error-500',
        ],
        'warning' => [
            'wrap' => 'border-warning-500 bg-warning-50 dark:border-warning-500/30 dark:bg-warning-500/15',
            'icon' => 'text-warning-500',
        ],
        'info' => [
            'wrap' => 'border-blue-light-500 bg-blue-light-50 dark:border-blue-light-500/30 dark:bg-blue-light-500/15',
            'icon' => 'text-blue-light-500',
        ],
    ];
    $s = $styles[$type] ?? $styles['info'];
@endphp

<div role="alert" {{ $attributes->merge(['class' => "alert-box rounded-xl border p-4 {$s['wrap']}"]) }}>
    <div class="flex items-start gap-3">
        <div class="-mt-0.5 shrink-0 {{ $s['icon'] }}">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round">
                @if ($type === 'success')
                    <circle cx="12" cy="12" r="9" />
                    <path d="M8 12.5l2.5 2.5L16 9.5" />
                @elseif ($type === 'error')
                    <circle cx="12" cy="12" r="9" />
                    <path d="M9 9l6 6M15 9l-6 6" />
                @elseif ($type === 'warning')
                    <path d="M12 4l9 16H3L12 4z" />
                    <path d="M12 10v4M12 17.5v.01" />
                @else
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 11v5M12 8v.01" />
                @endif
            </svg>
        </div>

        <div class="min-w-0 flex-1">
            <h4 class="alert-title mb-1 text-sm font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h4>
            <p class="alert-message text-sm text-gray-500 dark:text-gray-400">{{ $message }}</p>

            @if (!$slot->isEmpty())
                <div class="alert-actions mt-3 text-sm text-gray-600 dark:text-gray-300">{{ $slot }}</div>
            @endif
        </div>
    </div>
</div>
