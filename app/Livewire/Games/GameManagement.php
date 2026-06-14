<?php

namespace App\Livewire\Games;

use App\Models\Game;
use App\Models\GameCategory;
use App\Models\Seat;
use Livewire\Component;
use Livewire\WithPagination;

class GameManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $filterCategory = '';

    public $editingGame = null;

    public $selectedGameForAvailability = null;

    public $seatAvailability = [];

    // Form fields
    public $name = '';

    public $category = '';

    public $pricing_type = '';

    public $supports_multiplayer = false;

    public $pricing_tiers = [];

    public $description = '';

    public $is_active = true;

    public $attribute_unit = '';

    // Pricing tier management
    public $new_tier_attribute_value = '';

    public $new_tier_price = '';

    protected function rules()
    {
        // Filter out empty pricing tiers before validation
        $validTiers = array_filter($this->pricing_tiers, function ($tier) {
            return ! empty($tier['attribute_value']) && (! empty($tier['normal_price']) || ! empty($tier['vip_price']) || ! empty($tier['price']));
        });

        return [
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'pricing_type' => 'required|string|max:255',
            'pricing_tiers' => 'required|array|min:1',
            'pricing_tiers.*.attribute_value' => 'required|integer|min:1',
            'pricing_tiers.*.normal_price' => 'required_without:pricing_tiers.*.price|nullable|numeric|min:0',
            'pricing_tiers.*.vip_price' => 'required_without:pricing_tiers.*.price|nullable|numeric|min:0',
            'pricing_tiers.*.price' => 'required_without_all:pricing_tiers.*.normal_price,pricing_tiers.*.vip_price|nullable|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }

    public function mount()
    {
        // Load initial data and ensure clean state
        $this->resetModalState();
    }

    public function resetModalState()
    {
        $this->editingGame = null;
        $this->selectedGameForAvailability = null;
        $this->seatAvailability = [];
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
        // Initialize with one empty pricing tier (new format with normal_price and vip_price)
        $this->pricing_tiers = [
            ['attribute_value' => '', 'normal_price' => '', 'vip_price' => ''],
        ];
        $this->dispatch('open-modal', modalId: 'game-create-modal');
    }

    public function openEditModal(Game $game)
    {
        $this->editingGame = $game;
        $this->name = $game->name;
        $this->category = $game->category;
        $this->pricing_type = $game->pricing_type;
        $this->supports_multiplayer = $game->supports_multiplayer;

        // Convert old format (price) to new format (normal_price/vip_price) if needed
        $tiers = $game->pricing_tiers ?? [];
        $convertedTiers = [];
        foreach ($tiers as $tier) {
            if (isset($tier['normal_price']) && isset($tier['vip_price'])) {
                // Already in new format
                $convertedTiers[] = $tier;
            } elseif (isset($tier['price'])) {
                // Convert old format: use price as normal_price, calculate VIP as 2x
                $convertedTiers[] = [
                    'attribute_value' => $tier['attribute_value'] ?? '',
                    'normal_price' => $tier['price'],
                    'vip_price' => $tier['price'] * 2,
                    'description' => $tier['description'] ?? '',
                ];
            } else {
                // Fallback
                $convertedTiers[] = [
                    'attribute_value' => $tier['attribute_value'] ?? '',
                    'normal_price' => $tier['normal_price'] ?? '',
                    'vip_price' => $tier['vip_price'] ?? '',
                    'description' => $tier['description'] ?? '',
                ];
            }
        }
        $this->pricing_tiers = $convertedTiers;

        $this->description = $game->description;
        $this->is_active = $game->is_active;
        $this->attribute_unit = $game->attribute_unit ?? '';
        $this->dispatch('open-modal', modalId: 'game-edit-modal');
    }

    public function closeModals()
    {
        $this->editingGame = null;
        $this->selectedGameForAvailability = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->category = '';
        $this->pricing_type = '';
        $this->supports_multiplayer = false;
        $this->pricing_tiers = [];
        $this->description = '';
        $this->is_active = true;
        $this->attribute_unit = '';
        $this->new_tier_attribute_value = '';
        $this->new_tier_price = '';
        $this->seatAvailability = [];
    }

    public function addPricingTier()
    {
        // Add a new empty pricing tier (new format with normal_price and vip_price)
        $this->pricing_tiers[] = [
            'attribute_value' => '',
            'normal_price' => '',
            'vip_price' => '',
        ];
    }

    public function removePricingTier($index)
    {
        unset($this->pricing_tiers[$index]);
        $this->pricing_tiers = array_values($this->pricing_tiers);
    }

    public function createGame()
    {
        // Filter out empty pricing tiers
        $validTiers = array_filter($this->pricing_tiers, function ($tier) {
            return ! empty($tier['attribute_value']) && (! empty($tier['normal_price']) || ! empty($tier['vip_price']));
        });

        // Update pricing_tiers with only valid tiers and ensure both prices are set
        $this->pricing_tiers = array_values(array_map(function ($tier) {
            // Ensure both normal_price and vip_price are set
            return [
                'attribute_value' => $tier['attribute_value'],
                'normal_price' => $tier['normal_price'] ?? 0,
                'vip_price' => $tier['vip_price'] ?? 0,
                'description' => $tier['description'] ?? '',
            ];
        }, $validTiers));

        $this->validate();

        Game::create([
            'name' => $this->name,
            'category' => $this->category,
            'pricing_type' => $this->pricing_type,
            'supports_multiplayer' => $this->supports_multiplayer,
            'pricing_tiers' => $this->pricing_tiers,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'attribute_unit' => $this->attribute_unit,
        ]);

        $this->closeModals();
        session()->flash('message', 'Game created successfully!');
    }

    public function updateGame()
    {
        // Filter out empty pricing tiers
        $validTiers = array_filter($this->pricing_tiers, function ($tier) {
            return ! empty($tier['attribute_value']) && (! empty($tier['normal_price']) || ! empty($tier['vip_price']));
        });

        // Update pricing_tiers with only valid tiers and ensure both prices are set
        $this->pricing_tiers = array_values(array_map(function ($tier) {
            // Ensure both normal_price and vip_price are set
            return [
                'attribute_value' => $tier['attribute_value'],
                'normal_price' => $tier['normal_price'] ?? 0,
                'vip_price' => $tier['vip_price'] ?? 0,
                'description' => $tier['description'] ?? '',
            ];
        }, $validTiers));

        $this->validate();

        $this->editingGame->update([
            'name' => $this->name,
            'category' => $this->category,
            'pricing_type' => $this->pricing_type,
            'supports_multiplayer' => $this->supports_multiplayer,
            'pricing_tiers' => $this->pricing_tiers,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'attribute_unit' => $this->attribute_unit,
        ]);

        $this->closeModals();
        session()->flash('message', 'Game updated successfully!');
    }

    public function toggleGameStatus(Game $game)
    {
        $game->update(['is_active' => ! $game->is_active]);
        $status = $game->is_active ? 'activated' : 'deactivated';
        session()->flash('message', "Game {$status} successfully!");
    }

    public function deleteGame(Game $game)
    {
        // Check if game has active sessions
        $activeSessions = $game->sessions()->where('status', 'active')->count();
        if ($activeSessions > 0) {
            session()->flash('error', 'Cannot delete game with active sessions!');

            return;
        }

        $game->delete();
        session()->flash('message', 'Game deleted successfully!');
    }

    public function openAvailabilityModal(Game $game)
    {
        $this->selectedGameForAvailability = $game;

        // Initialize seat availability array
        $this->seatAvailability = [];
        $seats = Seat::where('is_active', true)->get();

        foreach ($seats as $seat) {
            $isAvailable = $game->seats()->where('seat_id', $seat->id)->wherePivot('is_available', true)->exists();
            $this->seatAvailability[$seat->id] = $isAvailable;
        }

        $this->dispatch('open-modal', modalId: 'game-availability-modal');
    }

    public function toggleGameAvailability(Game $game, Seat $seat)
    {
        $currentAvailability = $game->seats()->where('seat_id', $seat->id)->first();

        if ($currentAvailability) {
            // Toggle existing availability
            $game->seats()->updateExistingPivot($seat->id, [
                'is_available' => ! $currentAvailability->pivot->is_available,
                'updated_at' => now(),
            ]);
        } else {
            // Add new availability (default to true)
            $game->seats()->attach($seat->id, [
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        session()->flash('message', "Availability updated for {$seat->name}!");
    }

    public function setGameAvailability(Game $game, Seat $seat, $isAvailable)
    {
        $currentAvailability = $game->seats()->where('seat_id', $seat->id)->first();

        if ($currentAvailability) {
            // Update existing availability
            $game->seats()->updateExistingPivot($seat->id, [
                'is_available' => $isAvailable,
                'updated_at' => now(),
            ]);
        } else {
            // Add new availability
            $game->seats()->attach($seat->id, [
                'is_available' => $isAvailable,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function setAllSeatsAvailable()
    {
        if (! $this->selectedGameForAvailability) {
            session()->flash('error', 'No game selected for availability management.');

            return;
        }

        $seats = Seat::where('is_active', true)->get();

        foreach ($seats as $seat) {
            $this->selectedGameForAvailability->seats()->syncWithoutDetaching([
                $seat->id => [
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // Update the seat availability array for the UI
        foreach ($seats as $seat) {
            $this->seatAvailability[$seat->id] = true;
        }

        session()->flash('message', 'Game is now available on all seats!');
    }

    public function setAllSeatsUnavailable()
    {
        if (! $this->selectedGameForAvailability) {
            session()->flash('error', 'No game selected for availability management.');

            return;
        }

        $seats = Seat::where('is_active', true)->get();

        foreach ($seats as $seat) {
            $this->selectedGameForAvailability->seats()->syncWithoutDetaching([
                $seat->id => [
                    'is_available' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // Update the seat availability array for the UI
        foreach ($seats as $seat) {
            $this->seatAvailability[$seat->id] = false;
        }

        session()->flash('message', 'Game is now unavailable on all seats!');
    }

    public function saveSeatAvailability()
    {
        if (! $this->selectedGameForAvailability) {
            session()->flash('error', 'No game selected for availability management.');

            return;
        }

        $game = $this->selectedGameForAvailability;

        // Update seat availability based on the form data
        foreach ($this->seatAvailability as $seatId => $isAvailable) {
            $seat = Seat::find($seatId);
            if ($seat) {
                $this->setGameAvailability($game, $seat, $isAvailable);
            }
        }

        // Refresh the selected game to get updated data
        $this->selectedGameForAvailability = $game->fresh();

        session()->flash('message', 'Seat availability updated successfully!');
    }

    public function render()
    {
        $games = Game::when($this->search, function ($query) {
            $query
                ->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('category', 'like', '%'.$this->search.'%');
        })
            ->when($this->filterCategory, function ($query) {
                $query->where('category', $this->filterCategory);
            })
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(15);

        $categories = GameCategory::where('is_active', true)
            ->orderBy('name')
            ->get();
        $seats = Seat::where('is_active', true)
            ->orderByNaturalName()
            ->get();

        return view('livewire.games.game-management', [
            'games' => $games,
            'categories' => $categories,
            'seats' => $seats,
        ])->layout('components.layouts.sidebar');
    }
}
