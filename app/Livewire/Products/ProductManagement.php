<?php

namespace App\Livewire\Products;

use App\Models\Product;
use App\Models\ProductCategory;
use Livewire\Component;
use Livewire\WithPagination;

class ProductManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $filterCategory = '';

    public $filterStock = '';

    public $showCreateModal = false;

    public $showEditModal = false;

    public $showStockModal = false;

    public $editingProduct = null;

    // Form fields
    public $name = '';

    public $category = '';

    public $description = '';

    public $price = '';

    public $cost_price = '';

    public $stock_quantity = '';

    public $min_stock = 5;

    public $is_active = true;

    // Stock adjustment
    public $stock_adjustment = '';

    public $adjustment_type = 'add';  // add or subtract

    public $stock_adjustment_type = 'add';

    public $stock_adjustment_quantity = '';

    public $stock_adjustment_reason = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'cost_price' => 'nullable|numeric|min:0',
        'stock_quantity' => 'required|integer|min:0',
        'min_stock' => 'required|integer|min:0',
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

    public function updatedFilterCategory()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal(Product $product)
    {
        $this->editingProduct = $product;
        $this->name = $product->name;
        $this->category = $product->category;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->cost_price = $product->cost_price;
        $this->stock_quantity = $product->stock_quantity;
        $this->min_stock = $product->min_stock;
        $this->is_active = $product->is_active;
        $this->showEditModal = true;
    }

    public function openStockModal(Product $product)
    {
        $this->editingProduct = $product;
        $this->stock_adjustment = '';
        $this->adjustment_type = 'add';
        $this->stock_adjustment_type = 'add';
        $this->stock_adjustment_quantity = '';
        $this->stock_adjustment_reason = '';
        $this->showStockModal = true;
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showStockModal = false;
        $this->editingProduct = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->category = '';
        $this->description = '';
        $this->price = '';
        $this->cost_price = '';
        $this->stock_quantity = '';
        $this->min_stock = 5;
        $this->is_active = true;
        $this->stock_adjustment = '';
        $this->adjustment_type = 'add';
        $this->stock_adjustment_type = 'add';
        $this->stock_adjustment_quantity = '';
        $this->stock_adjustment_reason = '';
    }

    public function createProduct()
    {
        $this->validate();

        Product::create([
            'name' => $this->name,
            'category' => $this->category,
            'description' => $this->description,
            'price' => $this->price,
            'cost_price' => $this->cost_price ?: null,
            'stock_quantity' => $this->stock_quantity,
            'min_stock' => $this->min_stock,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Product created successfully!');
    }

    public function updateProduct()
    {
        $this->validate();

        $this->editingProduct->update([
            'name' => $this->name,
            'category' => $this->category,
            'description' => $this->description,
            'price' => $this->price,
            'cost_price' => $this->cost_price ?: null,
            'stock_quantity' => $this->stock_quantity,
            'min_stock' => $this->min_stock,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Product updated successfully!');
    }

    public function adjustStock()
    {
        $this->validate([
            'stock_adjustment' => 'required|integer|min:0',
            'adjustment_type' => 'required|in:add,subtract,set',
        ]);

        if ($this->adjustment_type === 'add') {
            $this->editingProduct->addStock($this->stock_adjustment);
            $message = "Added {$this->stock_adjustment} items to stock";
        } elseif ($this->adjustment_type === 'subtract') {
            $this->editingProduct->reduceStock($this->stock_adjustment);
            $message = "Removed {$this->stock_adjustment} items from stock";
        } else {
            $this->editingProduct->update(['stock_quantity' => $this->stock_adjustment]);
            $message = "Stock set to {$this->stock_adjustment} items";
        }

        $this->closeModals();
        session()->flash('message', $message);
    }

    public function toggleProductStatus(Product $product)
    {
        $product->update(['is_active' => ! $product->is_active]);
        $status = $product->is_active ? 'activated' : 'deactivated';
        session()->flash('message', "Product {$status} successfully!");
    }

    public function deleteProduct(Product $product)
    {
        // Check if product has purchases
        $purchasesCount = $product->purchases()->count();
        if ($purchasesCount > 0) {
            session()->flash('error', 'Cannot delete product with purchase history!');

            return;
        }

        $product->delete();
        session()->flash('message', 'Product deleted successfully!');
    }

    public function render()
    {
        $products = Product::when($this->search, function ($query) {
            $query
                ->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('category', 'like', '%'.$this->search.'%');
        })
            ->when($this->filterCategory, function ($query) {
                $query->where('category', $this->filterCategory);
            })
            ->when($this->filterStock, function ($query) {
                if ($this->filterStock === 'out_of_stock') {
                    $query->where('stock_quantity', 0);
                } elseif ($this->filterStock === 'low_stock') {
                    $query->where('stock_quantity', '>', 0)->where('stock_quantity', '<=', 10);
                } elseif ($this->filterStock === 'in_stock') {
                    $query->where('stock_quantity', '>', 10);
                }
            })
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(15);

        $categories = ProductCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('livewire.products.product-management-improved', [
            'products' => $products,
            'categories' => $categories,
        ])->layout('components.layouts.sidebar');
    }
}
