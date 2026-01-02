@props([
    'type' => 'button',
    'color' => 'primary',
    'size' => 'sm',
])
@php
    $colorClasses = match ($color) {
        'primary' => 'bg-gray-900 text-white hover:bg-gray-800',
        'secondary' => 'bg-gray-300 text-gray-800 hover:bg-gray-400',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        'success' => 'bg-green-600 text-white hover:bg-green-700',
        'warning' => 'bg-yellow-500 text-black hover:bg-yellow-600',
        'clear' => 'bg-transparent text-gray-800 hover:bg-gray-100',
        default => 'bg-gray-500 text-white hover:bg-gray-400',
    };

    $sizeClasses = match ($size) {
        'xs' => 'px-2 py-1 text-xs rounded',
        'sm' => 'px-3 py-1.5 text-sm rounded-md',
        'md' => 'px-4 py-2 text-base rounded-lg',
        'lg' => 'px-5 py-2.5 text-lg rounded-xl',
        default => 'px-3 py-1.5 text-sm rounded-md',
    };
@endphp

<button type="{{ $type }}"
    {{ $attributes->merge([
        'class' => "{$colorClasses} {$sizeClasses} flex items-center gap-2 cursor-pointer font-medium transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#999]",
    ]) }}>
    {{ $slot }}
</button>
