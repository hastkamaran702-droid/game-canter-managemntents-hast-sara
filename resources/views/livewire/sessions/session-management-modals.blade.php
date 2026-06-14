<!-- Start Session Modal -->
@if($showStartModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4">
        <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl transform transition-all">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">Start New Session</h3>
                        <p class="text-sm text-gray-500">Begin a gaming session</p>
                    </div>
                </div>
                <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600 transition-colors p-2 hover:bg-gray-100 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="p-6">
                <form id="start-session-form" wire:submit.prevent="startSession">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Seat</label>
                            <select wire:model="seat_id" class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                                <option value="">Choose a seat...</option>
                                @foreach($seats->where('status', 'available') as $seat)
                                    <option value="{{ $seat->id }}">{{ $seat->name }} - {{ $seat->console->name }} ({{ $seat->getSeatTypeLabel() }})</option>
                                @endforeach
                            </select>
                            @error('seat_id') <span class="text-red-500 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Game</label>
                            <select wire:model="game_id" class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                                <option value="">Choose a game...</option>
                                @if($seat_id)
                                    @php
                                        $availableGames = $this->getAvailableGamesForSeat($seat_id);
                                    @endphp
                                    @foreach($availableGames as $game)
                                        <option value="{{ $game->id }}">{{ $game->name }} ({{ ucfirst($game->category) }})</option>
                                    @endforeach
                                    @if($availableGames->isEmpty())
                                        <option disabled>No games available for this seat</option>
                                    @endif
                                @else
                                    <option disabled>Please select a seat first</option>
                                @endif
                            </select>
                            @error('game_id') <span class="text-red-500 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>
                        
                        @if($game_id)
                            @php
                                $selectedGame = $games->firstWhere('id', $game_id);
                                $selectedSeat = $seats->firstWhere('id', $seat_id);
                                $seatType = $selectedSeat ? $selectedSeat->seat_type : 'normal';
                            @endphp
                            @if($selectedGame)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $selectedGame->getPricingTypeLabel() }}</label>
                                    <select wire:model="game_attribute_value" class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                                        <option value="">Select {{ $selectedGame->getPricingTypeLabel() }}</option>
                                        @foreach($selectedGame->pricing_tiers as $tier)
                                            @php
                                                $price = isset($tier['normal_price']) && isset($tier['vip_price']) 
                                                    ? ($seatType === 'vip' ? $tier['vip_price'] : $tier['normal_price'])
                                                    : ($tier['price'] ?? 0);
                                                if (!isset($tier['normal_price']) && isset($tier['price']) && $seatType === 'vip') {
                                                    $price = $tier['price'] * 2;
                                                }
                                            @endphp
                                            <option value="{{ $tier['attribute_value'] }}">{{ $tier['attribute_value'] }} {{ $selectedGame->getAttributeUnit() }} - {{ number_format($price) }} IQD ({{ $seatType === 'vip' ? 'VIP' : 'Normal' }})</option>
                                        @endforeach
                                    </select>
                                    @error('game_attribute_value') <span class="text-red-500 text-sm mt-1 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ $message }}
                                    </span> @enderror
                                </div>
                            @endif
                        @endif
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Custom Game Name</label>
                            <input type="text" wire:model="game_name" class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors" placeholder="Enter custom game name...">
                            @error('game_name') <span class="text-red-500 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Session Notes</label>
                            <textarea wire:model="notes" rows="3" class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors resize-none" placeholder="Any special notes for this session..."></textarea>
                            @error('notes') <span class="text-red-500 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Modal Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 bg-gray-50 rounded-b-2xl">
                <button type="button" wire:click="closeModals" class="px-6 py-2.5 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                    Cancel
                </button>
                <button type="submit" form="start-session-form" class="px-6 py-2.5 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-medium rounded-xl hover:from-green-700 hover:to-green-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Start Session
                    </span>
                </button>
            </div>
        </div>
    </div>
@endif

<!-- End Session Modal -->
@if($showEndModal && $selectedSession)
    <div class="fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4">
        <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl transform transition-all">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">End Session</h3>
                        <p class="text-sm text-gray-500">Complete the gaming session</p>
                    </div>
                </div>
                <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600 transition-colors p-2 hover:bg-gray-100 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="p-6">
                <div class="space-y-6">
                    <!-- Session Summary Card -->
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 p-6 rounded-xl border border-gray-200">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Session Summary
                        </h4>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Seat:</span>
                                    <span class="font-medium text-gray-900">{{ $selectedSession->seat->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Console:</span>
                                    <span class="font-medium text-gray-900">{{ $selectedSession->seat->console->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Game:</span>
                                    <span class="font-medium text-gray-900">{{ $selectedSession->game_name }}</span>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Started:</span>
                                    <span class="font-medium text-gray-900">{{ $selectedSession->started_at->format('H:i:s') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Duration:</span>
                                    <span class="font-medium text-gray-900">{{ $selectedSession->calculateDuration() }} min <span class="text-xs text-gray-500">(for statistics)</span></span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total Amount Highlight -->
                        <div class="mt-6 pt-4 border-t border-gray-300">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-semibold text-gray-900">Total Amount:</span>
                                <span class="text-2xl font-bold text-green-600">{{ number_format($selectedSession->calculateTotal()) }} IQD</span>
                            </div>
                        </div>
                    </div>
                    
                    @if($selectedSession->notes)
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-200">
                            <h5 class="text-sm font-medium text-blue-900 mb-2">Session Notes</h5>
                            <p class="text-sm text-blue-800">{{ $selectedSession->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 bg-gray-50 rounded-b-2xl">
                <button type="button" wire:click="closeModals" class="px-6 py-2.5 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                    Cancel
                </button>
                <button wire:click="endSession" class="px-6 py-2.5 bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-medium rounded-xl hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                        End Session & Collect Payment
                    </span>
                </button>
            </div>
        </div>
    </div>
@endif

<!-- Add Purchase Modal -->
@if($showPurchaseModal && $selectedSession)
    <div class="fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4">
        <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl transform transition-all">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">Add Purchase</h3>
                        <p class="text-sm text-gray-500">Add product to session</p>
                    </div>
                </div>
                <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600 transition-colors p-2 hover:bg-gray-100 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
                
                <div class="mb-4 bg-gray-50 p-3 rounded-md">
                    <h4 class="font-medium text-gray-900">Session Details</h4>
                    <div class="mt-1 text-sm text-gray-600">
                        <div>{{ $selectedSession->seat->name }} - {{ $selectedSession->game_name }}</div>
                        <div>Duration: {{ $selectedSession->calculateDuration() }} min</div>
                        <div>Current Total: {{ number_format($selectedSession->calculateTotal()) }} IQD</div>
                    </div>
                </div>
                
                <form wire:submit.prevent="addPurchaseToSession">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Product</label>
                            <select wire:model="purchase_product_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} - {{ number_format($product->price) }} IQD (Stock: {{ $product->stock_quantity }})</option>
                                @endforeach
                            </select>
                            @error('purchase_product_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Quantity</label>
                            <input type="number" wire:model="purchase_quantity" min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('purchase_quantity') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                            <textarea wire:model="purchase_notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Any special notes..."></textarea>
                            @error('purchase_notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" wire:click="closeModals" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                            Add Purchase
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

<!-- End Session with Purchase Modal -->
@if($showEndWithPurchaseModal && $selectedSession)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">End Session with Purchase</h3>
                    <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="mb-4 bg-gray-50 p-3 rounded-md">
                    <h4 class="font-medium text-gray-900">Session Details</h4>
                    <div class="mt-1 text-sm text-gray-600">
                        <div>{{ $selectedSession->seat->name }} - {{ $selectedSession->game_name }}</div>
                        <div>Duration: {{ $selectedSession->calculateDuration() }} min</div>
                        <div>Session Total: {{ number_format($selectedSession->calculateTotal()) }} IQD</div>
                    </div>
                </div>
                
                <form wire:submit.prevent="endSessionWithPurchase">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Product</label>
                            <select wire:model="purchase_product_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} - {{ number_format($product->price) }} IQD (Stock: {{ $product->stock_quantity }})</option>
                                @endforeach
                            </select>
                            @error('purchase_product_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Quantity</label>
                            <input type="number" wire:model="purchase_quantity" min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('purchase_quantity') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                            <textarea wire:model="purchase_notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Any special notes..."></textarea>
                            @error('purchase_notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" wire:click="closeModals" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700">
                            End Session & Add Purchase
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

<!-- Keyboard Shortcuts Script -->
<script>
    document.addEventListener('keydown', function(e) {
        // F1-F11 keys for quick seat access
        if (e.key >= 'F1' && e.key <= 'F11') {
            e.preventDefault();
            const seatNumber = e.key.replace('F', '');
            const seatElement = document.querySelector(`[wire\\:click*="openStartModal"][wire\\:click*="${seatNumber}"]`);
            if (seatElement) {
                seatElement.click();
            }
        }
        
        // Escape key to close modals
        if (e.key === 'Escape') {
            const closeButtons = document.querySelectorAll('[wire\\:click="closeModals"]');
            closeButtons.forEach(button => {
                if (button.offsetParent !== null) { // Check if visible
                    button.click();
                }
            });
        }
    });
</script>
