<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Gaming Seats</h1>
                        <p class="mt-2 text-gray-600 dark:text-gray-400">Manage active gaming sessions - Press F1-F11 for quick seat access</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button wire:click="refreshData" 
                                class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Refresh
                        </button>
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if (session()->has('message'))
                <div class="mb-6 bg-green-100 dark:bg-green-900/20 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-400 px-4 py-3 rounded-2xl">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mb-6 bg-red-100 dark:bg-red-900/20 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-400 px-4 py-3 rounded-2xl">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                @php
                    $activeSessions = $seats->map(function($seat) {
                        return $seat->sessions()->where('status', 'active')->first();
                    })->filter();
                    $availableSeats = $seats->count() - $activeSessions->count();
                @endphp
                
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 dark:bg-green-900/20 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Available Seats</dt>
                                    <dd class="text-2xl font-bold text-gray-900 dark:text-white">{{ $availableSeats }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-red-100 dark:bg-red-900/20 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Active Sessions</dt>
                                    <dd class="text-2xl font-bold text-gray-900 dark:text-white">{{ $activeSessions->count() }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/20 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Seats</dt>
                                    <dd class="text-2xl font-bold text-gray-900 dark:text-white">{{ $seats->count() }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/20 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Utilization</dt>
                                    <dd class="text-2xl font-bold text-gray-900 dark:text-white">{{ $seats->count() > 0 ? round(($activeSessions->count() / $seats->count()) * 100) : 0 }}%</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gaming Seats Grid -->
            <div class="space-y-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Gaming Seats</h2>
                
                <!-- Available Seats Row -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300 flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                        Available Seats
                    </h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        @foreach($seats as $seat)
                            @php
                                $activeSession = $seat->sessions()->where('status', 'active')->first();
                            @endphp
                            @if(!$activeSession)
                                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-green-200 dark:border-green-700 hover:border-green-300 dark:hover:border-green-600 transition-all duration-200 hover:shadow-md" wire:key="seat-{{ $seat->id }}">
                                    <div class="p-6">
                                        <div class="flex items-center justify-between mb-4">
                                            <div>
                                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $seat->name }}</h4>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $seat->console->name }}</p>
                                            </div>
                                            <div class="flex items-center">
                                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                                <span class="text-sm font-medium text-green-600 dark:text-green-400">Available</span>
                                            </div>
                                        </div>

                                        <div class="mb-6">
                                            <div class="text-center">
                                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $seat->getSeatTypeLabel() }} Seat</p>
                                            </div>
                                        </div>

                                        <button wire:click="openStartModal({{ $seat->id }})" 
                                                class="w-full inline-flex justify-center items-center px-4 py-3 border border-transparent text-sm font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 dark:focus:ring-offset-gray-800 transition-colors">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Start Session
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Active Sessions Row -->
                @if($activeSessions->count() > 0)
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300 flex items-center">
                            <div class="w-3 h-3 bg-red-500 rounded-full mr-2 animate-pulse"></div>
                            Active Sessions ({{ $activeSessions->count() }})
                        </h3>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            @foreach($seats as $seat)
                                @php
                                    $activeSession = $seat->sessions()->where('status', 'active')->first();
                                @endphp
                                @if($activeSession)
                                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-2xl border border-red-200 dark:border-red-700 hover:border-red-300 dark:hover:border-red-600 transition-all duration-300 hover:shadow-xl hover:-translate-y-1" wire:key="active-seat-{{ $seat->id }}">
                                        <!-- Header with gradient background -->
                                        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <h4 class="text-xl font-bold text-white">{{ $seat->name }}</h4>
                                                    <p class="text-red-100 text-sm">{{ $seat->console->name }}</p>
                                                </div>
                                                <div class="flex items-center bg-white/20 backdrop-blur-sm rounded-full px-3 py-1">
                                                    <div class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></div>
                                                    <span class="text-white text-sm font-medium">Active</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Session Info Card -->
                                        <div class="p-6">
                                            <div class="space-y-4">
                                                @if($activeSession->game && $activeSession->game_attribute_value)
                                                    <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                                                        <div class="flex items-center mb-3">
                                                            <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center mr-3">
                                                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h1m4 0h1m-6-8h8a2 2 0 012 2v8a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2z"></path>
                                                                </svg>
                                                            </div>
                                                            <div class="flex-1">
                                                                <h5 class="font-semibold text-gray-900 dark:text-white">{{ $activeSession->game_name }}</h5>
                                                                <p class="text-sm text-gray-500 dark:text-gray-400">({{ $activeSession->game_attribute_value }})</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="grid grid-cols-2 gap-4">
                                                        <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-4">
                                                            <div class="flex items-center">
                                                                <div class="w-8 h-8 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center mr-3">
                                                                    <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                                                    </svg>
                                                                </div>
                                                                <div>
                                                                    <p class="text-xs text-green-600 dark:text-green-400 font-medium">Players</p>
                                                                    <p class="text-lg font-bold text-green-700 dark:text-green-300">{{ $activeSession->number_of_players }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="bg-purple-50 dark:bg-purple-900/20 rounded-xl p-4">
                                                            <div class="flex items-center">
                                                                <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center mr-3">
                                                                    <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                                    </svg>
                                                                </div>
                                                                <div>
                                                                    <p class="text-xs text-purple-600 dark:text-purple-400 font-medium">Seat Type</p>
                                                                    <p class="text-lg font-bold text-purple-700 dark:text-purple-300">{{ $activeSession->seat->getSeatTypeLabel() }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div class="bg-orange-50 dark:bg-orange-900/20 rounded-xl p-4">
                                                        <div class="flex items-center">
                                                            <div class="w-8 h-8 bg-orange-100 dark:bg-orange-900/30 rounded-lg flex items-center justify-center mr-3">
                                                                <svg class="w-4 h-4 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                </svg>
                                                            </div>
                                                            <div>
                                                                <p class="text-xs text-orange-600 dark:text-orange-400 font-medium">Started</p>
                                                                <p class="text-lg font-bold text-orange-700 dark:text-orange-300">{{ $activeSession->started_at->format('g:i A') }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-4">
                                                        <div class="flex items-center">
                                                            <div class="w-8 h-8 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center mr-3">
                                                                <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                                                </svg>
                                                            </div>
                                                            <div>
                                                                <p class="text-xs text-indigo-600 dark:text-indigo-400 font-medium">Duration</p>
                                                                <p class="text-lg font-bold text-indigo-700 dark:text-indigo-300">{{ $activeSession->getFormattedDuration() }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="bg-gradient-to-r from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 rounded-xl p-4 border border-red-200 dark:border-red-700">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            <div class="w-8 h-8 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center mr-3">
                                                                <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                                </svg>
                                                            </div>
                                                            <div>
                                                                <p class="text-xs text-red-600 dark:text-red-400 font-medium">Total Price</p>
                                                                <p class="text-xl font-bold text-red-700 dark:text-red-300">{{ number_format($activeSession->calculateTotal()) }} IQD</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="pt-4 border-t border-gray-200 dark:border-gray-600">
                                            <div class="space-y-3">
                                                <button wire:click="openEndModal({{ $activeSession->id }})" 
                                                        class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-sm font-semibold rounded-xl text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 dark:focus:ring-offset-gray-800 transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5">
                                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                    Stop Session
                                                </button>
                                                
                                                <div class="grid grid-cols-2 gap-3">
                                                    <button wire:click="openPurchaseModal({{ $activeSession->id }})" 
                                                            class="inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-xl text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:focus:ring-offset-gray-800 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                                        </svg>
                                                        Add Purchase
                                                    </button>
                                                    
                                                    <button wire:click="openEndWithPurchaseModal({{ $activeSession->id }})" 
                                                            class="inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-xl text-white bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 dark:focus:ring-offset-gray-800 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                                        </svg>
                                                        Stop + Buy
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Recent Sessions Section -->
            <div class="mt-12">
                <div class="flex items-center mb-6">
                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Recent Sessions</h2>
                </div>
                
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse($sessions as $session)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-2xl border border-gray-200 dark:border-gray-700 hover:border-gray-300 dark:hover:border-gray-600 transition-all duration-300 hover:shadow-xl hover:-translate-y-1" wire:key="recent-session-{{ $session->id }}">
                        <!-- Header -->
                        <div class="bg-gradient-to-r from-gray-500 to-gray-600 px-6 py-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-lg font-bold text-white">{{ $session->seat->name }}</h4>
                                    <p class="text-gray-100 text-sm">{{ $session->seat->console->name }}</p>
                                </div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    @if($session->status === 'active') bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-200
                                    @elseif($session->status === 'completed') bg-blue-100 dark:bg-blue-900/20 text-blue-800 dark:text-blue-200
                                    @else bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300
                                    @endif">
                                    {{ ucfirst($session->status) }}
                                </span>
                            </div>
                        </div>

                        <!-- Session Info -->
                        <div class="p-6">
                            <div class="space-y-4">
                                @if($session->game_name)
                                    <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center mr-3">
                                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h1m4 0h1m-6-8h8a2 2 0 012 2v8a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2z"></path>
                                                </svg>
                                            </div>
                                            <div class="flex-1">
                                                <h5 class="font-semibold text-gray-900 dark:text-white truncate">{{ $session->game_name }}</h5>
                                                @if($session->game_attribute_value)
                                                    <p class="text-sm text-gray-500 dark:text-gray-400">({{ $session->game_attribute_value }})</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center mr-3">
                                                <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-xs text-indigo-600 dark:text-indigo-400 font-medium">Duration</p>
                                                <p class="text-lg font-bold text-indigo-700 dark:text-indigo-300">{{ $session->getFormattedDuration() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center mr-3">
                                                <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-xs text-green-600 dark:text-green-400 font-medium">Total</p>
                                                <p class="text-lg font-bold text-green-700 dark:text-green-300">{{ number_format($session->total_amount ?? $session->calculateTotal()) }} IQD</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-8 text-center">
                            <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Recent Sessions</h3>
                            <p class="text-gray-500 dark:text-gray-400">Get started by creating a new gaming session.</p>
                        </div>
                    </div>
                    @endforelse
                </div>
                
                @if($sessions->hasPages())
                    <div class="mt-6">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-4">
                            {{ $sessions->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
