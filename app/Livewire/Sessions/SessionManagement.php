<?php

namespace App\Livewire\Sessions;

use App\Models\Game;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Seat;
use App\Models\Session;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class SessionManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $filterStatus = '';

    public $purchase_product_search = '';

    public $selectedSeat = null;

    public $selectedSession = null;

    // Start session form
    public $seat_id = '';

    public $game_id = '';

    public $game_name = '';

    public $game_attribute_value = '';

    public $number_of_players = 1;

    public $hourly_rate = '';

    public $notes = '';

    // Purchase form
    public $purchase_product_id = '';

    public $purchase_quantity = 1;

    public $purchase_notes = '';

    // Discount
    public $discount_amount = 0;

    protected $rules = [
        'seat_id' => 'required|exists:seats,id',
        'game_id' => 'required|exists:games,id',
        'game_name' => 'required|string|max:255',
        'game_attribute_value' => 'required|integer|min:1',
        'number_of_players' => 'required|integer|min:1|max:4',
        'notes' => 'nullable|string',
    ];

    protected $messages = [
        'seat_id.required' => 'Please select a seat.',
        'seat_id.exists' => 'Selected seat does not exist.',
        'game_id.required' => 'Please select a game.',
        'game_id.exists' => 'Selected game does not exist.',
        'game_name.required' => 'Please enter a game name.',
        'game_name.max' => 'Game name cannot exceed 255 characters.',
        'game_attribute_value.required' => 'Please select the game attribute value.',
        'game_attribute_value.integer' => 'Game attribute value must be a number.',
        'game_attribute_value.min' => 'Game attribute value must be at least 1.',
        'number_of_players.required' => 'Please select number of players.',
        'number_of_players.integer' => 'Number of players must be a number.',
        'number_of_players.min' => 'Number of players must be at least 1.',
        'number_of_players.max' => 'Number of players cannot exceed 4.',
    ];

    public function mount()
    {
        // Ensure clean state on component mount
        $this->resetModalState();
    }

    public function resetModalState()
    {
        $this->selectedSeat = null;
        $this->selectedSession = null;
        $this->seat_id = '';
        $this->game_id = '';
        $this->game_name = '';
        $this->game_attribute_value = '';
        $this->number_of_players = 1;
        $this->notes = '';
    }

    public function refreshComponent()
    {
        $this->resetModalState();
    }

    public function forceRefresh()
    {
        // Force refresh the component state
        $this->resetModalState();
        $this->render();
    }

    public function refreshData()
    {
        // This method is called by the refresh button
        $this->resetModalState();
        $this->render();
    }

    public function updatedSeatId()
    {
        // Reset game selection when seat changes
        $this->game_id = '';
        $this->game_name = '';
        $this->game_attribute_value = '';
    }

    public function updatedGameId()
    {
        if ($this->game_id) {
            $game = Game::find($this->game_id);
            if ($game) {
                $this->game_name = $game->name;
                // Don't reset game_attribute_value here - let user select it
            }
        } else {
            $this->game_name = '';
            $this->game_attribute_value = '';
        }
    }

    public function loadDashboardData()
    {
        // This method is called by the auto-refresh polling
        // The data will be refreshed automatically
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    public function openStartModal(?Seat $seat = null)
    {
        $this->selectedSeat = $seat;
        $this->seat_id = $seat ? $seat->id : '';
        $this->game_id = '';
        $this->game_name = '';
        $this->game_attribute_value = '';
        $this->number_of_players = 1;
        $this->notes = '';
        $this->dispatch('open-modal', modalId: 'session-start-modal');
    }

    public function openEndModal(Session $session)
    {
        $this->selectedSession = $session;
        $this->number_of_players = $session->number_of_players;
        $this->dispatch('open-modal', modalId: 'session-end-modal');
    }

    public function openPurchaseModal(Session $session)
    {
        $this->selectedSession = $session;
        $this->resetPurchaseForm();
        $this->dispatch('open-modal', modalId: 'session-purchase-modal');
    }

    public function openEndWithPurchaseModal(Session $session)
    {
        $this->selectedSession = $session;
        $this->number_of_players = $session->number_of_players;
        $this->resetPurchaseForm();
        $this->dispatch('open-modal', modalId: 'session-end-with-purchase-modal');
    }

    public function closeModals()
    {
        $this->selectedSeat = null;
        $this->selectedSession = null;
        $this->resetForm();
        $this->resetPurchaseForm();
        $this->discount_amount = 0;
    }

    public function resetForm()
    {
        $this->seat_id = '';
        $this->game_id = '';
        $this->game_name = '';
        $this->game_attribute_value = '';
        $this->number_of_players = 1;
        $this->notes = '';
        $this->discount_amount = 0;
    }

    public function resetPurchaseForm()
    {
        $this->purchase_product_id = '';
        $this->purchase_quantity = 1;
        $this->purchase_notes = '';
        $this->discount_amount = 0;
    }

    public function startSession()
    {
        $this->validate([
            'seat_id' => 'required|exists:seats,id',
            'game_id' => 'required|exists:games,id',
            'game_name' => 'required|string|max:255',
            'game_attribute_value' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $seat = Seat::find($this->seat_id);
        $game = Game::find($this->game_id);

        if ($seat->status !== 'available') {
            session()->flash('error', 'This seat is not available!');

            return;
        }

        // Calculate initial pricing (per game, not time-based)
        // Always use at least 2 players for pricing
        $seatType = $seat->seat_type ?? 'normal';
        $playerMultiplier = max(2, $this->number_of_players ?? 1);
        $gamePrice = $game->calculatePrice($this->game_attribute_value, $seatType) * $playerMultiplier;
        $finalPrice = $gamePrice;

        $session = Session::create([
            'seat_id' => $this->seat_id,
            'game_id' => $this->game_id,
            'game_name' => $this->game_name,
            'game_attribute_value' => $this->game_attribute_value,
            'number_of_players' => $this->number_of_players,
            'game_price' => $gamePrice,
            'final_price' => $finalPrice,
            'started_at' => now(),
            'hourly_rate' => $seat->hourly_rate,
            'status' => 'active',
            'notes' => $this->notes,
        ]);

        // Update seat status
        $seat->update(['status' => 'occupied']);

        // Dispatch event for real-time updates
        $this->dispatch('session-started', [
            'seat_name' => $seat->name,
            'game_name' => $this->game_name,
            'console_name' => $seat->console->name,
            'game_price' => $gamePrice,
            'final_price' => $finalPrice,
        ]);

        $this->closeModals();
        session()->flash('message', 'Session started successfully!');
    }

    public function updatePlayerCount(Session $session, int $players)
    {
        if (! $session->game || ! $session->game->supports_multiplayer) {
            session()->flash('error', 'This game does not support multiple players!');

            return;
        }

        if ($players < 1 || $players > 4) {
            session()->flash('error', 'Number of players must be between 1 and 4!');

            return;
        }

        $session->update(['number_of_players' => $players]);

        // Recalculate pricing using the session's calculateGamePrice method
        // This will properly account for number of games played and players
        $gamePrice = $session->calculateGamePrice();
        $seatPrice = $session->calculateSeatPrice();
        $finalPrice = max($gamePrice, $seatPrice);

        $session->update([
            'game_price' => $gamePrice,
            'final_price' => $finalPrice,
        ]);

        session()->flash('message', "Updated to {$players} player".($players > 1 ? 's' : '').'! New total: '.number_format($finalPrice).' IQD');
    }

    public function selectPlayerCount($players)
    {
        $this->number_of_players = $players;
        $this->updatedNumberOfPlayers();
    }

    public function selectGameAttribute($attributeValue)
    {
        $this->game_attribute_value = $attributeValue;
    }

    public function updatedNumberOfPlayers()
    {
        // This method will be called automatically when number_of_players changes
        if ($this->selectedSession) {
            // Update the session with new player count
            $this->selectedSession->update(['number_of_players' => $this->number_of_players]);

            // Recalculate pricing if it's a multiplayer game
            if ($this->selectedSession->game && $this->selectedSession->game->supports_multiplayer) {
                // Use calculateGamePrice to properly account for games played and players
                $gamePrice = $this->selectedSession->calculateGamePrice();
                $seatPrice = $this->selectedSession->calculateSeatPrice();
                $finalPrice = max($gamePrice, $seatPrice);

                $this->selectedSession->update([
                    'game_price' => $gamePrice,
                    'final_price' => $finalPrice,
                ]);
            }
        }
    }

    public function endSession()
    {
        if (! $this->selectedSession) {
            return;
        }

        // Validate discount amount if provided
        if ($this->discount_amount > 0) {
            $this->validate([
                'discount_amount' => 'nullable|numeric|min:0',
            ], [
                'discount_amount.numeric' => 'Discount must be a valid number.',
                'discount_amount.min' => 'Discount cannot be negative.',
            ]);

            // Ensure discount doesn't exceed the total price
            $totalPrice = $this->selectedSession->calculateTotal();
            if ($this->discount_amount > $totalPrice) {
                $this->addError('discount_amount', 'Discount cannot exceed the total price ('.number_format($totalPrice).' IQD).');

                return;
            }
        }

        // Update the number of players before ending the session
        $this->selectedSession->update([
            'number_of_players' => $this->number_of_players,
        ]);

        $seatName = $this->selectedSession->seat->name;

        // End session with discount
        $this->selectedSession->endSession($this->discount_amount > 0 ? (float) $this->discount_amount : null);

        $totalAmount = $this->selectedSession->calculateTotal();

        // Dispatch event for real-time updates
        $this->dispatch('session-ended', [
            'seat_name' => $seatName,
            'total_amount' => $totalAmount,
        ]);

        $this->closeModals();
        session()->flash('message', 'Session ended successfully!');
    }

    public function addPurchaseToSession()
    {
        $this->validate([
            'purchase_product_id' => 'required|exists:products,id',
            'purchase_quantity' => 'required|integer|min:1',
            'purchase_notes' => 'nullable|string',
        ], [
            'purchase_product_id.required' => 'Please select a product.',
            'purchase_product_id.exists' => 'Selected product does not exist.',
            'purchase_quantity.required' => 'Please enter quantity.',
            'purchase_quantity.integer' => 'Quantity must be a number.',
            'purchase_quantity.min' => 'Quantity must be at least 1.',
        ]);

        // Custom validation for stock
        $product = Product::findOrFail($this->purchase_product_id);
        if ($this->purchase_quantity > $product->stock_quantity) {
            $this->addError('purchase_quantity', 'Quantity cannot exceed available stock ('.$product->stock_quantity.' units).');

            return;
        }

        try {
            DB::transaction(function () use ($product) {
                $totalAmount = $product->price * $this->purchase_quantity;

                Purchase::create([
                    'product_id' => $this->purchase_product_id,
                    'session_id' => $this->selectedSession->id,
                    'seat_id' => $this->selectedSession->seat_id,
                    'quantity' => $this->purchase_quantity,
                    'unit_price' => $product->price,
                    'total_amount' => $totalAmount,
                    'type' => 'session_attached',
                    'notes' => $this->purchase_notes,
                    'purchased_at' => now(),
                ]);

                // Reduce stock
                $product->reduceStock($this->purchase_quantity);
            });

            $this->closeModals();
            session()->flash('message', 'Purchase added to session successfully!');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function endSessionWithPurchase()
    {
        $this->validate([
            'purchase_product_id' => 'required|exists:products,id',
            'purchase_quantity' => 'required|integer|min:1',
            'purchase_notes' => 'nullable|string',
            'discount_amount' => 'nullable|numeric|min:0',
        ], [
            'purchase_product_id.required' => 'Please select a product.',
            'purchase_product_id.exists' => 'Selected product does not exist.',
            'purchase_quantity.required' => 'Please enter quantity.',
            'purchase_quantity.integer' => 'Quantity must be a number.',
            'purchase_quantity.min' => 'Quantity must be at least 1.',
            'discount_amount.numeric' => 'Discount must be a valid number.',
            'discount_amount.min' => 'Discount cannot be negative.',
        ]);

        // Custom validation for stock
        $product = Product::findOrFail($this->purchase_product_id);
        if ($this->purchase_quantity > $product->stock_quantity) {
            $this->addError('purchase_quantity', 'Quantity cannot exceed available stock ('.$product->stock_quantity.' units).');

            return;
        }

        // Validate discount amount if provided
        if ($this->discount_amount > 0) {
            $totalPrice = $this->selectedSession->calculateTotal();
            if ($this->discount_amount > $totalPrice) {
                $this->addError('discount_amount', 'Discount cannot exceed the total price ('.number_format($totalPrice).' IQD).');

                return;
            }
        }

        try {
            DB::transaction(function () use ($product) {
                // Update the number of players before ending the session
                $this->selectedSession->update([
                    'number_of_players' => $this->number_of_players,
                ]);

                $totalAmount = $product->price * $this->purchase_quantity;

                // Create purchase first
                Purchase::create([
                    'product_id' => $this->purchase_product_id,
                    'session_id' => $this->selectedSession->id,
                    'seat_id' => $this->selectedSession->seat_id,
                    'quantity' => $this->purchase_quantity,
                    'unit_price' => $product->price,
                    'total_amount' => $totalAmount,
                    'type' => 'session_attached',
                    'notes' => $this->purchase_notes,
                    'purchased_at' => now(),
                ]);

                // Reduce stock
                $product->reduceStock($this->purchase_quantity);

                // End the session with discount
                $this->selectedSession->endSession($this->discount_amount > 0 ? (float) $this->discount_amount : null);
            });

            // Dispatch event for real-time updates
            $this->dispatch('session-ended', [
                'seat_name' => $this->selectedSession->seat->name,
                'total_amount' => $this->selectedSession->calculateTotal(),
            ]);

            $this->closeModals();
            session()->flash('message', 'Session ended with purchase successfully!');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $sessions = Session::with(['seat.console'])
            ->when($this->search, function ($query) {
                $query
                    ->where('game_name', 'like', '%'.$this->search.'%')
                    ->orWhereHas('seat', function ($q) {
                        $q->where('name', 'like', '%'.$this->search.'%');
                    });
            })
            ->when($this->filterStatus, function ($query) {
                $query->where('status', $this->filterStatus);
            })
            ->latest('started_at')
            ->paginate(15);

        $seats = Seat::where('is_active', true)
            ->with('console')
            ->orderByNaturalName()
            ->get();

        $products = Product::where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $games = Game::where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('livewire.sessions.session-management-new', [
            'sessions' => $sessions,
            'seats' => $seats,
            'products' => $products,
            'games' => $games,
        ])->layout('components.layouts.sidebar');
    }

    public function getAvailableGamesForSeat($seatId)
    {
        $seat = Seat::find($seatId);
        if (! $seat) {
            return collect();
        }

        return $seat->availableGames()->where('is_active', true)->get();
    }
}
