<?php

namespace App\Livewire\Forms;

use App\Models\Category;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CategoryForm extends Form
{
    public ?int $id = null;
    
    #[Validate('required|string|max:255')]
    public string $name = '';
    #[Validate('nullable|string|max:1000')]
    public ?string $description = null;

    /**
     * Summary of save
     * @return void
     */
    public function save()
    {
        $this->validate();
        Category::query()->updateOrCreate(
            ['id' => $this->id],
            [
                'name' => $this->name,
                'description' => $this->description,
            ]
        );
    }
}