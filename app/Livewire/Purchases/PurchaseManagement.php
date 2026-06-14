<?php

namespace App\Livewire\Purchases;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Seat;
use App\Models\Session;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $filterType = '';

    public $standalone_product_search = '';

    public $session_product_search = '';

    public $showStandaloneModal = false;

    public $showSessionModal = false;

    public $selectedSession = null;

    // Standalone purchase form
    public $standalone_product_id = '';

    public $standalone_seat_id = '';

    public $standalone_quantity = 1;

    public $standalone_notes = '';

    // Session-attached purchase form
    public $session_product_id = '';

    public $session_quantity = 1;

    public $session_notes = '';

    protected $rules = [
        'standalone_product_id' => 'required|exists:products,id',
        'standalone_seat_id' => 'nullable|exists:seats,id',
        'standalone_quantity' => 'required|integer|min:1',
        'standalone_notes' => 'nullable|string',
        'session_product_id' => 'required|exists:products,id',
        'session_quantity' => 'required|integer|min:1',
        'session_notes' => 'nullable|string',
    ];

    protected function getMessages()
    {
        return [
            'standalone_quantity.max' => 'Quantity cannot exceed available stock.',
            'session_quantity.max' => 'Quantity cannot exceed available stock.',
        ];
    }

    public function mount()
    {
        // Load initial data
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterType()
    {
        $this->resetPage();
    }

    public function openStandaloneModal()
    {
        $this->resetStandaloneForm();
        $this->showStandaloneModal = true;
    }

    public function openSessionModal(Session $session)
    {
        $this->selectedSession = $session;
        $this->resetSessionForm();
        $this->showSessionModal = true;
    }

    public function closeModals()
    {
        $this->showStandaloneModal = false;
        $this->showSessionModal = false;
        $this->selectedSession = null;
        $this->resetStandaloneForm();
        $this->resetSessionForm();
    }

    public function resetStandaloneForm()
    {
        $this->standalone_product_id = '';
        $this->standalone_seat_id = '';
        $this->standalone_quantity = 1;
        $this->standalone_notes = '';
    }

    public function resetSessionForm()
    {
        $this->session_product_id = '';
        $this->session_quantity = 1;
        $this->session_notes = '';
    }

    public function createStandalonePurchase()
    {
        $this->validate([
            'standalone_product_id' => 'required|exists:products,id',
            'standalone_seat_id' => 'nullable|exists:seats,id',
            'standalone_quantity' => 'required|integer|min:1',
            'standalone_notes' => 'nullable|string',
        ]);

        // Custom validation for stock
        $product = Product::findOrFail($this->standalone_product_id);
        if ($this->standalone_quantity > $product->stock_quantity) {
            $this->addError('standalone_quantity', 'Quantity cannot exceed available stock ('.$product->stock_quantity.' units).');

            return;
        }

        try {
            \DB::transaction(function () use ($product) {
                $totalAmount = $product->price * $this->standalone_quantity;

                Purchase::create([
                    'product_id' => $this->standalone_product_id,
                    'seat_id' => $this->standalone_seat_id,  // Model mutator handles empty string conversion
                    'quantity' => $this->standalone_quantity,
                    'unit_price' => $product->price,
                    'total_amount' => $totalAmount,
                    'type' => 'standalone',
                    'notes' => $this->standalone_notes,
                    'purchased_at' => now(),
                ]);

                // Reduce stock
                $product->reduceStock($this->standalone_quantity);
            });

            $this->closeModals();
            session()->flash('message', 'Standalone purchase recorded successfully!');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function createSessionPurchase()
    {
        $this->validate([
            'session_product_id' => 'required|exists:products,id',
            'session_quantity' => 'required|integer|min:1',
            'session_notes' => 'nullable|string',
        ]);

        // Custom validation for stock
        $product = Product::findOrFail($this->session_product_id);
        if ($this->session_quantity > $product->stock_quantity) {
            $this->addError('session_quantity', 'Quantity cannot exceed available stock ('.$product->stock_quantity.' units).');

            return;
        }

        try {
            \DB::transaction(function () use ($product) {
                $totalAmount = $product->price * $this->session_quantity;

                Purchase::create([
                    'product_id' => $this->session_product_id,
                    'session_id' => $this->selectedSession->id,
                    'seat_id' => $this->selectedSession->seat_id,
                    'quantity' => $this->session_quantity,
                    'unit_price' => $product->price,
                    'total_amount' => $totalAmount,
                    'type' => 'session_attached',
                    'notes' => $this->session_notes,
                    'purchased_at' => now(),
                ]);

                // Reduce stock
                $product->reduceStock($this->session_quantity);
            });

            $this->closeModals();
            session()->flash('message', 'Session purchase recorded successfully!');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $purchases = Purchase::with(['product', 'session.seat', 'seat'])
            ->when($this->search, function ($query) {
                $query->whereHas('product', function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%');
                })->orWhereHas('seat', function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filterType, function ($query) {
                $query->where('type', $this->filterType);
            })
            ->latest('purchased_at')
            ->paginate(15);

        $products = Product::where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $seats = Seat::where('is_active', true)
            ->orderByNaturalName()
            ->get();

        $activeSessions = Session::with(['seat'])
            ->where('status', 'active')
            ->get();

        return view('livewire.purchases.purchase-management', [
            'purchases' => $purchases,
            'products' => $products,
            'seats' => $seats,
            'activeSessions' => $activeSessions,
        ])->layout('components.layouts.sidebar');
    }
}
