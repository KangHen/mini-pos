<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Reactive;

new class extends Component {
    #[Reactive]
    public array $items = [];
}; ?>

<div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Name
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Description
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    #
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach ($items as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $item->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $item->description }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <div class="flex gap-2">
                            <x-ui.button size="xs" color="clear" @click="$dispatch('edit', {{ $item->id }})">
                                <flux:icon.pencil-square />
                            </x-ui.button>
                            <x-ui.button color="clear" size="xs"
                                @click="$dispatch('delete', {{ $item->id }})">
                                <flux:icon.trash class="text-red-500" />
                            </x-ui.button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
