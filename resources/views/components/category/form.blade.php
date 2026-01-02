<div>
    <form wire:submit.prevent="save" class="space-y-4">
        <input type="text" wire:model="form.name" class="border w-full px-3 py-2"
            placeholder="{{ __('Category name') }}">
        @error('form.name')
            <span class="text-red-500 text-sm block">{{ $message }}</span>
        @enderror

        <textarea wire:model="form.description" class="border w-full px-3 py-2" placeholder="{{ __('Description') }}"></textarea>

        <div class="flex justify-end space-x-2">
            <x-ui.button color="secondary" type="button" @click="$dispatch('modal', ['category-form', 'close'])">
                <flux:icon.x-mark />
                Cancel
            </x-ui.button>
            <x-ui.button type="submit">
                <flux:icon.check />
                Save
            </x-ui.button>
        </div>
    </form>
</div>
