<?php

namespace App\Livewire\Games;

use App\Models\GameCategory;
use Livewire\Component;
use Livewire\WithPagination;

class GameCategoryManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $showCreateModal = false;

    public $showEditModal = false;

    public $editingCategory = null;

    // Form fields
    public $name = '';

    public $description = '';

    public $is_active = true;

    protected $rules = [
        'name' => 'required|string|max:255|unique:game_categories,name',
        'description' => 'nullable|string',
        'is_active' => 'boolean',
    ];

    public function mount()
    {
        // Load initial data
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function openEditModal(GameCategory $category)
    {
        $this->editingCategory = $category;
        $this->name = $category->name;
        $this->description = $category->description ?? '';
        $this->is_active = $category->is_active;
        $this->resetValidation();
        $this->showEditModal = true;
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->editingCategory = null;
        $this->resetForm();
        $this->resetValidation();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->is_active = true;
    }

    public function createCategory()
    {
        $this->validate();

        GameCategory::create([
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Game category created successfully!');
    }

    public function updateCategory()
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:game_categories,name,'.$this->editingCategory->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $this->editingCategory->update([
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Game category updated successfully!');
    }

    public function deleteCategory(GameCategory $category)
    {
        // Check if category has games
        $gamesCount = $category->games()->count();
        if ($gamesCount > 0) {
            session()->flash('error', 'Cannot delete category with associated games! Please remove or reassign games first.');

            return;
        }

        $category->delete();
        session()->flash('message', 'Game category deleted successfully!');
    }

    public function toggleCategoryStatus(GameCategory $category)
    {
        $category->update(['is_active' => ! $category->is_active]);
        $status = $category->is_active ? 'activated' : 'deactivated';
        session()->flash('message', "Game category {$status} successfully!");
    }

    public function render()
    {
        $categories = GameCategory::when($this->search, function ($query) {
            $query
                ->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('description', 'like', '%'.$this->search.'%');
        })
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.games.game-category-management', [
            'categories' => $categories,
        ])->layout('components.layouts.sidebar');
    }
}
