@props(['model', 'maxWidth' => '2xl', 'id' => 'modal-id', 'title' => '', 'dispatcher' => null])

@php
    $maxWidths = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
        '3xl' => 'sm:max-w-3xl',
    ];
    $maxWidthClass = $maxWidths[$maxWidth] ?? $maxWidths['2xl'];
@endphp

<div x-data="{
    open: @if ($attributes->wire('model')?->value()) @entangle($attributes->wire('model')) @else false @endif,
    handleClose() {
        const afterClose = $refs.dispatcherEvent.value;
        if (afterClose && afterClose.startsWith('closed:')) {
            const method = afterClose.split(':')[1];
            if (method && typeof $wire[method] === 'function') {
                $wire[method]();
            } else if (method) {
                $wire.call(method);
            }
        }
    }
}" x-cloak x-show="open" x-transition.opacity.duration.200ms
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @keydown.escape.window="open = false"
    x-effect="
        if (open === false) {
            handleClose();
        }
    "
    @modal.window="
        const [target, action, params] = $event.detail;
        if (target == '{{ $id }}') {
            if (action === 'open') {
                open = true;
            } else if (action === 'close') {
                open = false;
            }
        }

        if (params) {
            Alpine.store('globalState').set(params);
        }
    ">
    <div x-show="open" x-transition class="bg-white w-full {{ $maxWidthClass }} rounded-lg shadow-lg p-6 relative">
        <div class="flex justify-between items-center mb-4 py-3 {{ $title ? 'border-b' : '' }}">
            <input type="hidden" x-ref="dispatcherEvent" value="{{ $dispatcher }}">
            <h3 class="text-lg font-semibold">{{ $title }} </h3>
            <button type="button" @click="open = false"
                class="cursor-pointer absolute top-2 right-3 text-gray-400 hover:text-gray-600">
                ✕
            </button>
        </div>

        <div>
            {{ $slot }}
        </div>
    </div>
</div>
