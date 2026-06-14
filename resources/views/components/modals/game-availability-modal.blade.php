<x-independent-modal
    modal-id="game-availability-modal"
    title="Game Availability"
    description="Manage seat availability for this game"
    icon-color="purple"
    max-width="4xl"
>
    <x-slot name="icon">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
    </x-slot>

    <div class="space-y-6">
        <!-- Quick Actions -->
        <div class="flex items-center justify-between p-4 bg-purple-50 dark:bg-purple-900/20 rounded-xl border border-purple-200 dark:border-purple-800">
            <div class="text-sm">
                <div class="font-medium text-purple-900 dark:text-purple-100">Quick Actions</div>
                <div class="text-purple-700 dark:text-purple-300">Select all or none seats for this game</div>
            </div>
            <div class="flex space-x-2">
                <button wire:click="setAllSeatsAvailable" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                    Select All
                </button>
                <button wire:click="setAllSeatsUnavailable" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                    Select None
                </button>
            </div>
        </div>
        
        <!-- Seats Grid -->
        @if($selectedGameForAvailability)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($seats as $seat)
                    <label class="flex items-center p-4 border border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors {{ $seat->isGameAvailable($selectedGameForAvailability->id) ? 'bg-green-50 dark:bg-green-900/20 border-green-300 dark:border-green-600' : 'bg-gray-50 dark:bg-gray-700' }}">
                        <input type="checkbox" 
                               wire:model="seatAvailability.{{ $seat->id }}" 
                               class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                        <div class="ml-3 flex-1">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $seat->name }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $seat->console->name }}</div>
                        </div>
                    </label>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                No game selected for availability management.
            </div>
        @endif
    </div>

    <x-slot name="footer">
        <button type="button" onclick="ModalManager.close('game-availability-modal')" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
            Cancel
        </button>
        <button wire:click="saveSeatAvailability" class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 text-white text-sm font-medium rounded-xl hover:from-purple-700 hover:to-purple-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 shadow-lg hover:shadow-xl">
            <span class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Save Availability
            </span>
        </button>
    </x-slot>
</x-independent-modal>
