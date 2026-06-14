<div wire:poll.30s="checkStatus" class="flex items-center">
    @if($isUnlocked)
        <button wire:click="lock" 
                type="button" 
                class="p-2 text-gray-400 dark:text-gray-500 hover:text-red-500 dark:hover:text-red-400 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 transition-colors"
                title="Lock Analytics">
            <span class="sr-only">Lock Analytics</span>
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
        </button>
    @endif
</div>
