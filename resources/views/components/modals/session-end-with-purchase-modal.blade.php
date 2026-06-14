<x-independent-modal
    modal-id="session-end-with-purchase-modal"
    title="End Session with Purchase"
    description="Complete session and add purchase"
    icon-color="purple"
    max-width="md"
>
    <x-slot name="icon">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
        </svg>
    </x-slot>

    <!-- Session Details -->
    @if($selectedSession)
        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-xl mb-6">
            <h4 class="font-medium text-gray-900 dark:text-white mb-3">Session Summary</h4>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-400">TV:</span>
                    <span class="text-gray-900 dark:text-white font-medium">{{ $selectedSession->seat->name }} ({{ $selectedSession->seat->getSeatTypeLabel() }})</span>
                </div>
                @if($selectedSession->game && $selectedSession->game_attribute_value)
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Game:</span>
                        <span class="text-gray-900 dark:text-white font-medium truncate ml-2">{{ $selectedSession->game_name }} ({{ $selectedSession->game_attribute_value }})</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Players:</span>
                        <span class="text-gray-900 dark:text-white font-medium">{{ $selectedSession->number_of_players }} Player{{ $selectedSession->number_of_players > 1 ? 's' : '' }}</span>
                    </div>
                @endif
                <div class="flex justify-between border-t border-gray-300 dark:border-gray-600 pt-2">
                    <span class="text-gray-600 dark:text-gray-400 font-semibold">Time:</span>
                    <span class="text-gray-900 dark:text-white font-medium">{{ $selectedSession->calculateDuration() }} min</span>
                </div>
                <div class="flex justify-between border-t border-gray-300 dark:border-gray-600 pt-2">
                    <span class="text-gray-900 dark:text-white font-bold">Total:</span>
                    <div class="text-right">
                        @php
                            $basePrice = $selectedSession->calculateTotal();
                            $finalPrice = $basePrice;
                            if ($discount_amount > 0) {
                                $finalPrice = max(0, $basePrice - $discount_amount);
                            }
                        @endphp
                        @if($discount_amount > 0)
                            <div class="text-sm text-gray-500 dark:text-gray-400 line-through">{{ number_format($basePrice) }} IQD</div>
                            <div class="text-green-600 dark:text-green-400 font-bold">{{ number_format($finalPrice) }} IQD</div>
                            <div class="text-xs text-red-600 dark:text-red-400">Discount: -{{ number_format($discount_amount) }} IQD</div>
                        @else
                            <span class="text-green-600 dark:text-green-400 font-bold">{{ number_format($basePrice) }} IQD</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <form id="end-with-purchase-form" wire:submit.prevent="endSessionWithPurchase">
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">What to buy?</label>
                <select wire:model="purchase_product_id" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Choose a product...</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} - {{ number_format($product->price) }} IQD</option>
                    @endforeach
                </select>
                @error('purchase_product_id') 
                    <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $message }}
                    </span> 
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">How many?</label>
                <input type="number" wire:model="purchase_quantity" min="1" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="Enter quantity...">
                @error('purchase_quantity') 
                    <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $message }}
                    </span> 
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes (Optional)</label>
                <textarea wire:model="purchase_notes" rows="3" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors resize-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400" placeholder="Any special notes..."></textarea>
                @error('purchase_notes') 
                    <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $message }}
                    </span> 
                @enderror
            </div>
            
            <!-- Discount Input -->
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-xl p-4">
                <h4 class="text-sm font-semibold text-yellow-900 dark:text-yellow-100 mb-3 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Discount (Optional)
                </h4>
                <div>
                    <label for="discount_amount_purchase" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Discount Amount (IQD)
                    </label>
                    <input type="number" 
                           id="discount_amount_purchase"
                           wire:model.live="discount_amount" 
                           min="0"
                           step="0.01"
                           class="block w-full px-4 py-3 border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 dark:bg-gray-700 dark:text-white transition-all @error('discount_amount') border-red-500 @enderror"
                           placeholder="Enter discount amount (e.g., 5000)">
                    @error('discount_amount')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                    @if($discount_amount > 0)
                        @php
                            $maxDiscount = $selectedSession->calculateTotal();
                        @endphp
                        @if($discount_amount > $maxDiscount)
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Discount cannot exceed total price ({{ number_format($maxDiscount) }} IQD)
                            </p>
                        @else
                            <p class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
                                Final price after discount: <span class="font-bold">{{ number_format(max(0, $selectedSession->calculateTotal() - $discount_amount)) }} IQD</span>
                            </p>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </form>

    <x-slot name="footer">
        <button type="button" onclick="ModalManager.close('session-end-with-purchase-modal')" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
            Cancel
        </button>
        <button type="submit" form="end-with-purchase-form" class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 text-white text-sm font-medium rounded-xl hover:from-purple-700 hover:to-purple-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 shadow-lg hover:shadow-xl">
            <span class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                End Session & Add Purchase
            </span>
        </button>
    </x-slot>
</x-independent-modal>
