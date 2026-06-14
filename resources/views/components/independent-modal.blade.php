@props([
    'modalId' => null,
    'title' => '',
    'description' => '',
    'icon' => null,
    'iconColor' => 'blue',
    'maxWidth' => '2xl',
    'closeable' => true,
    'persistent' => false,
    'zIndex' => 'z-50'
])

@php
$maxWidthClasses = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md', 
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
    '3xl' => 'sm:max-w-3xl',
    '4xl' => 'sm:max-w-4xl',
    '5xl' => 'sm:max-w-5xl',
    '6xl' => 'sm:max-w-6xl',
    '7xl' => 'sm:max-w-7xl',
][$maxWidth];

$iconColors = [
    'blue' => 'bg-blue-100 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400',
    'green' => 'bg-green-100 dark:bg-green-900/20 text-green-600 dark:text-green-400',
    'red' => 'bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400',
    'purple' => 'bg-purple-100 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400',
    'yellow' => 'bg-yellow-100 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400',
    'gray' => 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400',
];
@endphp

<div
    id="{{ $modalId }}"
    x-data="{
        show: false,
        init() {
            // Listen for open events
            this.$watch('show', (value) => {
                if (value) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            });
            
            // Listen for custom events
            this.$el.addEventListener('open-modal', () => {
                this.show = true;
            });
            
            this.$el.addEventListener('close-modal', () => {
                this.show = false;
            });
        }
    }"
    x-show="show"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @keydown.escape.window="if (!@js($persistent)) show = false"
    class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 {{ $zIndex }}"
    style="display: none;"
>
    <!-- Backdrop -->
    <div 
        class="fixed inset-0 bg-black bg-opacity-50 dark:bg-black dark:bg-opacity-75 transition-opacity"
        @click="if (!@js($persistent)) show = false"
    ></div>

    <!-- Modal Container -->
    <div class="relative w-full {{ $maxWidthClasses }} mx-auto">
        <!-- Modal Content -->
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-2xl transform transition-all">
            <!-- Header -->
            @if($title || $description || $icon)
                <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center">
                        @if($icon)
                            <div class="w-10 h-10 {{ $iconColors[$iconColor] }} rounded-xl flex items-center justify-center mr-3">
                                {!! $icon !!}
                            </div>
                        @endif
                        <div>
                            @if($title)
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">{{ $title }}</h3>
                            @endif
                            @if($description)
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $description }}</p>
                            @endif
                        </div>
                    </div>
                    @if($closeable)
                        <button 
                            @click="show = false"
                            class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    @endif
                </div>
            @endif

            <!-- Body -->
            <div class="p-6">
                {{ $slot }}
            </div>

            <!-- Footer -->
            @if(isset($footer))
                <div class="flex items-center justify-end space-x-3 p-6 bg-gray-50 dark:bg-gray-700 rounded-b-2xl">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>

