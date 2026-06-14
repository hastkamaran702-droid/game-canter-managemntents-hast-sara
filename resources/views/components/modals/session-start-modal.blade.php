<x-independent-modal
    modal-id="session-start-modal"
    title="Start New Session"
    description="Begin a gaming session"
    icon-color="green"
    max-width="md"
>
    <x-slot name="icon">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
    </x-slot>

    <form id="start-session-form" wire:submit.prevent="startSession">
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Which TV?</label>
                <select wire:model="seat_id" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Choose a TV...</option>
                    @foreach($seats->where('status', 'available') as $seat)
                        <option value="{{ $seat->id }}">{{ $seat->name }} ({{ $seat->getSeatTypeLabel() }})</option>
                    @endforeach
                </select>
                @error('seat_id') 
                    <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $message }}
                    </span> 
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">What game?</label>
                <select wire:model.live="game_id" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Choose a game...</option>
                    @if($seat_id)
                        @foreach($this->getAvailableGamesForSeat($seat_id) as $game)
                            <option value="{{ $game->id }}">{{ $game->name }}</option>
                        @endforeach
                    @else
                        <option value="" disabled>Please select a TV first</option>
                    @endif
                </select>
                @error('game_id') 
                    <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $message }}
                    </span> 
                @enderror
            </div>

            @if($game_id)
                @php
                    $selectedGame = $games->find($game_id);
                    $selectedSeat = $seats->find($seat_id);
                    $seatType = $selectedSeat ? $selectedSeat->seat_type : 'normal';
                @endphp
                @if($selectedGame && $selectedGame->pricing_tiers)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Choose option:
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($selectedGame->pricing_tiers as $tier)
                                @php
                                    $price = isset($tier['normal_price']) && isset($tier['vip_price']) 
                                        ? ($seatType === 'vip' ? $tier['vip_price'] : $tier['normal_price'])
                                        : ($tier['price'] ?? 0);
                                    if (!isset($tier['normal_price']) && isset($tier['price']) && $seatType === 'vip') {
                                        $price = $tier['price'] * 2;
                                    }
                                @endphp
                                <button type="button" wire:click="selectGameAttribute({{ $tier['attribute_value'] }})" class="p-4 border-2 rounded-xl transition-all duration-200 hover:scale-105 {{ $game_attribute_value == $tier['attribute_value'] ? 'bg-green-100 dark:bg-green-800 border-green-500 dark:border-green-400 shadow-lg' : 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 hover:border-green-300 dark:hover:border-green-500' }}">
                                    <div class="text-center">
                                        <div class="w-12 h-12 rounded-full flex items-center justify-center mb-2 mx-auto {{ $game_attribute_value == $tier['attribute_value'] ? 'bg-green-500 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300' }}">
                                            <span class="text-lg font-bold">{{ $tier['attribute_value'] }}</span>
                                        </div>
                                        <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $tier['description'] ?? $tier['attribute_value'] }}</div>
                                        <div class="text-xs font-bold text-green-600 dark:text-green-400 mt-1">{{ number_format($price) }} IQD</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">({{ $seatType === 'vip' ? 'VIP' : 'Normal' }})</div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                        @error('game_attribute_value') 
                            <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> 
                        @enderror
                    </div>
                @endif
            @endif
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes (optional)</label>
                <textarea wire:model="notes" rows="2" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors resize-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400" placeholder="Any notes..."></textarea>
            </div>
        </div>
    </form>

    <x-slot name="footer">
        <button type="button" onclick="ModalManager.close('session-start-modal')" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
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
    </x-slot>
</x-independent-modal>
