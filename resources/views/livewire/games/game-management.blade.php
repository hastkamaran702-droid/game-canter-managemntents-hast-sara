<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Simple Header -->
            <div class="mb-8">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Games</h1>
                        <p class="mt-1 text-lg text-gray-600 dark:text-gray-300">Manage your games and pricing</p>
                    </div>
                    <div class="mt-6 lg:mt-0 lg:ml-8">
                        <button wire:click="openCreateModal" 
                                class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-semibold rounded-xl shadow-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Game
                        </button>
                    </div>
                </div>
            </div>

            <!-- Simple Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Active Games</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $games->where('is_active', true)->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/20 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Multiplayer Games</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $games->where('supports_multiplayer', true)->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Games</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $games->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Simple Search -->
            <div class="mb-8 bg-white dark:bg-gray-800 rounded-xl shadow border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search Games</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input type="text" wire:model.live="search" 
                                   class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400"
                                   placeholder="Search games...">
                        </div>
                    </div>
                    <div class="sm:w-48">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Category</label>
                        <select wire:model.live="filterCategory" 
                                class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->name }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if (session()->has('message'))
                <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-200 px-6 py-4 rounded-2xl shadow-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ session('message') }}
                    </div>
                </div>
            @endif
            @if (session()->has('error'))
                <div class="mb-6 bg-gradient-to-r from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 px-6 py-4 rounded-2xl shadow-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Enhanced Games Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($games as $game)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow" wire:key="game-{{ $game->id }}">
                        <div class="p-6">
                            <!-- Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">{{ $game->name }}</h3>
                                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                        <span class="bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded text-xs">{{ ucfirst($game->category) }}</span>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        @if($game->is_active) bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-200
                                        @else bg-red-100 dark:bg-red-900/20 text-red-800 dark:text-red-200
                                        @endif">
                                        {{ $game->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Game Info -->
                            <div class="mb-4 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm text-gray-600 dark:text-gray-300">Pricing:</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $game->getPricingTypeLabel() }}</span>
                                </div>
                                <div class="flex items-center text-sm">
                                    @if($game->supports_multiplayer)
                                        <span class="text-blue-600 dark:text-blue-400 font-medium">Multiplayer (1-4 players)</span>
                                    @else
                                        <span class="text-gray-500 dark:text-gray-400">Single Player Only</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Pricing Tiers -->
                            <div class="mb-4">
                                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Pricing Tiers</h4>
                                <div class="space-y-2">
                                    @foreach($game->pricing_tiers as $tier)
                                        <div class="py-2 px-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-xs font-medium text-gray-600 dark:text-gray-300">{{ $tier['attribute_value'] }} {{ $game->getAttributeUnit() }}</span>
                                            </div>
                                            @if(isset($tier['normal_price']) && isset($tier['vip_price']))
                                                <div class="flex justify-between items-center gap-2 text-xs">
                                                    <span class="text-gray-600 dark:text-gray-400">Normal:</span>
                                                    <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($tier['normal_price']) }} IQD</span>
                                                </div>
                                                <div class="flex justify-between items-center gap-2 text-xs">
                                                    <span class="text-gray-600 dark:text-gray-400">VIP:</span>
                                                    <span class="font-bold text-yellow-600 dark:text-yellow-400">{{ number_format($tier['vip_price']) }} IQD</span>
                                                </div>
                                            @elseif(isset($tier['price']))
                                                <div class="flex justify-between items-center text-xs">
                                                    <span class="text-gray-600 dark:text-gray-400">Price:</span>
                                                    <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($tier['price']) }} IQD</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="space-y-2">
                                <!-- First Row: Edit and Seats -->
                                <div class="flex gap-2">
                                    <button wire:click="openEditModal({{ $game->id }})" 
                                            class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                                        Edit
                                    </button>
                                    <button wire:click="openAvailabilityModal({{ $game->id }})" 
                                            class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-blue-300 dark:border-blue-600 text-sm font-medium rounded-lg text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                                        Seats
                                    </button>
</div>

                                <!-- Second Row: Activate/Deactivate and Delete -->
                                <div class="flex gap-2">
                                    <button wire:click="toggleGameStatus({{ $game->id }})" 
                                            class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                                        {{ $game->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                    <button wire:click="deleteGame({{ $game->id }})" 
                                            wire:confirm="Are you sure you want to delete this game? This action cannot be undone."
                                            class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-red-300 dark:border-red-600 text-sm font-medium rounded-lg text-red-700 dark:text-red-300 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/30 focus:outline-none focus:ring-2 focus:ring-red-500 transition-colors">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="text-center py-16">
                            <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600 rounded-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">No Games Yet</h3>
                            <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">Start building your game library</p>
                            <button wire:click="openCreateModal" 
                                    class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-2xl shadow-lg hover:from-purple-700 hover:to-pink-700 transform hover:scale-105 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-purple-300 dark:focus:ring-purple-800">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add First Game
                            </button>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Enhanced Pagination -->
            @if($games->hasPages())
                <div class="mt-12 flex justify-center">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-4">
                        {{ $games->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Include independent modals -->
    @include('components.modals.game-create-modal')
    @include('components.modals.game-edit-modal')
    @include('components.modals.game-availability-modal')
</div>

<script>
// Modal event handling
document.addEventListener('livewire:init', function() {
    // Listen for modal open events from Livewire
    Livewire.on('open-modal', (event) => {
        const modalId = event.modalId;
        if (modalId && window.ModalManager) {
            window.ModalManager.open(modalId);
        }
    });
});
</script>