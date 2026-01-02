<?php

namespace App\Livewire\Pages;

use App\Livewire\Forms\CategoryForm;
use App\Models\Category;
use Livewire\Attributes\On;
use Livewire\Component;

class CategoryPage extends Component
{
    public string $search = '';
    public bool $isOpen = false;
    public CategoryForm $form;

    /**
     * Summary of edit
     * @param int $id
     * @return void
     */
    public function edit(int $id)
    {
        $category = Category::findOrFail($id);
        $this->form->fill($category);
        $this->isOpen = true;
    }

    /**
     * Summary of save
     * @return void
     */
    public function save()
    {
        $this->form->save();
        $this->form->reset();
        $this->isOpen = false;
    }

    /**
     * Summary of destroy
     * @param int $id
     * @return void
     */
    #[On('category:delete')]
    public function destroy(int $id)
    {
        Category::query()
            ->where('id', $id)
            ->delete();
        $this->redirect('/categories', navigate: false);
    }

    /**
     * Summary of resetForm
     * @return void
     */
    public function resetForm()
    {
        $this->form->reset();
    }
    
    /**
     * Summary of render
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        $categories = Category::query()
            ->when($this->search, fn ($query) => $query->where('name', 'like', '%' . $this->search . '%'))
            ->paginate(10);

        return view('livewire.pages.category', [
            'categories' => $categories,
        ]);
    }
}