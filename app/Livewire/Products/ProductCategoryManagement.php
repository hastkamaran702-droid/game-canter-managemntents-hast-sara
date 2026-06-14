<?php

namespace App\Livewire\Products;

use App\Models\ProductCategory;
use Livewire\Component;
use Livewire\WithPagination;

class ProductCategoryManagement extends Component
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
        'name' => 'required|string|max:255|unique:product_categories,name',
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

    public function openEditModal(ProductCategory $category)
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

        ProductCategory::create([
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Product category created successfully!');
    }

    public function updateCategory()
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:product_categories,name,'.$this->editingCategory->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $this->editingCategory->update([
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Product category updated successfully!');
    }

    public function deleteCategory(ProductCategory $category)
    {
        // Check if category has products
        $productsCount = $category->products()->count();
        if ($productsCount > 0) {
            session()->flash('error', 'Cannot delete category with associated products! Please remove or reassign products first.');

            return;
        }

        $category->delete();
        session()->flash('message', 'Product category deleted successfully!');
    }

    public function toggleCategoryStatus(ProductCategory $category)
    {
        $category->update(['is_active' => ! $category->is_active]);
        $status = $category->is_active ? 'activated' : 'deactivated';
        session()->flash('message', "Product category {$status} successfully!");
    }

    public function render()
    {
        $categories = ProductCategory::when($this->search, function ($query) {
            $query
                ->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('description', 'like', '%'.$this->search.'%');
        })
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.products.product-category-management', [
            'categories' => $categories,
        ])->layout('components.layouts.sidebar');
    }
}
