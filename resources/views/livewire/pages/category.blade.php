<div>
    <x-ui.loading />
    <div class="mx-auto p-6 space-y-6">
        <h2 class="text-xl font-semibold">Categories</h2>
        <div class="p-6 bg-white rounded-lg border">
            <div class="flex justify-between items-start">
                <div class="w-72">
                    <input type="text" wire:model.live.debounce.500ms="search" placeholder="Search category..."
                        class="border rounded-md w-full px-3 py-2">
                </div>
                <x-ui.button @click="$dispatch('modal', ['category-form', 'open'])" color="primary" class="ml-4">
                    <flux:icon.plus />
                    New Category
                </x-ui.button>
            </div>

            <div class="mt-4">
                <livewire:pages.category.table :items="$categories->items()" @edit="edit($event.detail)"
                    @delete="$dispatch('modal', ['category-delete', 'open', $event.detail])" />
            </div>
            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        </div>
    </div>

    <x-ui.modal wire:model="isOpen" id="category-form" :title="$form?->id ? 'Edit Category' : 'New Category'" :dispatcher="$form?->id ? 'closed:resetForm' : null">
        <x-category.form />
    </x-ui.modal>

    <x-ui.modal id="category-delete" maxWidth="md">
        <x-ui.delete-confirmation id="category-delete"
            message="Are you sure you want to delete this category? This action cannot be undone."
            @confirmed="$dispatch('category:delete', [$store.globalState.get()])" />
    </x-ui.modal>
</div>
