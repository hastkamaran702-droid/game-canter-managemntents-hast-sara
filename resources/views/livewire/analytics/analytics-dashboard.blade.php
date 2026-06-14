<div>
    <!-- Password Modal -->
    @if($showPasswordModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" wire:click="closePasswordModal">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800" @click.stop>
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Enter Password</h3>
                        <button wire:click="closePasswordModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Please enter the password to access analytics.</p>
                    <form wire:submit.prevent="unlockAnalytics">
                        <div class="mb-4">
                            <input wire:model="analyticsPassword" 
                                   type="password" 
                                   placeholder="Password" 
                                   autofocus
                                   class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('analyticsPassword') border-red-500 @enderror">
                            @if($passwordError)
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $passwordError }}</p>
                            @endif
                        </div>
                        <div class="flex justify-end space-x-2">
                            <button type="button" 
                                    wire:click="closePasswordModal"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-md hover:bg-gray-200 dark:hover:bg-gray-600">
                                Cancel
                            </button>
                            <button type="submit" 
                                    class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                                Unlock
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Analytics Content (only show if unlocked) -->
    @if($analyticsUnlocked)
    <div wire:init="loadData" x-data x-init="setTimeout(() => { window.dispatchEvent(new Event('analytics-ready')); }, 300)">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Data Analysis</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Comprehensive analytics and insights</p>
            </div>
            <div class="flex items-center space-x-3">
                <!-- Date Range Selector -->
                <select wire:model.live="dateRange" class="rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                    <option value="year">This Year</option>
                    <option value="custom">Custom Range</option>
                </select>
                
                @if($dateRange === 'custom')
                    <input type="date" wire:model.live="startDate" class="rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white text-sm">
                    <span class="text-gray-500 dark:text-gray-400">to</span>
                    <input type="date" wire:model.live="endDate" class="rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white text-sm">
                @endif
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mb-6 border-b border-gray-200 dark:border-gray-700">
        <nav class="-mb-px flex space-x-8 overflow-x-auto">
            <button wire:click="switchTab('overview')" 
                    class="@if($activeTab === 'overview') border-indigo-500 text-indigo-600 dark:text-indigo-400 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 @endif whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Overview
            </button>
            <button wire:click="switchTab('revenue')" 
                    class="@if($activeTab === 'revenue') border-indigo-500 text-indigo-600 dark:text-indigo-400 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 @endif whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Revenue
            </button>
            <button wire:click="switchTab('sessions')" 
                    class="@if($activeTab === 'sessions') border-indigo-500 text-indigo-600 dark:text-indigo-400 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 @endif whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Sessions
            </button>
            <button wire:click="switchTab('products')" 
                    class="@if($activeTab === 'products') border-indigo-500 text-indigo-600 dark:text-indigo-400 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 @endif whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Products
            </button>
            <button wire:click="switchTab('seats')" 
                    class="@if($activeTab === 'seats') border-indigo-500 text-indigo-600 dark:text-indigo-400 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 @endif whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Seats
            </button>
            <button wire:click="switchTab('games')" 
                    class="@if($activeTab === 'games') border-indigo-500 text-indigo-600 dark:text-indigo-400 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 @endif whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Games
            </button>
        </nav>
    </div>

    <!-- Overview Tab -->
    @if($activeTab === 'overview')
        <!-- Revenue Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-lg bg-green-100 dark:bg-green-900/20">
                            <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Revenue</dt>
                            <dd class="text-lg font-semibold text-gray-900 dark:text-white">{{ number_format($revenueStats['total_revenue'] ?? 0) }} IQD</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-lg bg-blue-100 dark:bg-blue-900/20">
                            <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Session Revenue</dt>
                            <dd class="text-lg font-semibold text-gray-900 dark:text-white">{{ number_format($revenueStats['session_revenue'] ?? 0) }} IQD</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-lg bg-purple-100 dark:bg-purple-900/20">
                            <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Product Sales</dt>
                            <dd class="text-lg font-semibold text-gray-900 dark:text-white">{{ number_format($revenueStats['purchase_revenue'] ?? 0) }} IQD</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-lg bg-yellow-100 dark:bg-yellow-900/20">
                            <svg class="h-6 w-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Revenue Change</dt>
                            <dd class="text-lg font-semibold @if(($revenueStats['revenue_change'] ?? 0) >= 0) text-green-600 dark:text-green-400 @else text-red-600 dark:text-red-400 @endif">
                                {{ ($revenueStats['revenue_change'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($revenueStats['revenue_change'] ?? 0, 2) }}%
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Daily Revenue Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Daily Revenue</h3>
                @if(!empty($dailyRevenue) && count($dailyRevenue) > 0)
                    <div class="relative h-64">
                        <canvas id="dailyRevenueChart"></canvas>
                    </div>
                @else
                    <div class="relative h-64 flex items-center justify-center">
                        <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No data available</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Top Games Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Top Games by Revenue</h3>
                @if(!empty($topGames) && count($topGames) > 0)
                    <div class="relative h-64">
                        <canvas id="topGamesChart"></canvas>
                    </div>
                @else
                    <div class="relative h-64 flex items-center justify-center">
                        <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No data available</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tables Row -->
        <div class="grid grid-cols-1 lg:grid-cols-1 gap-6">
            <!-- Peak Hours -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Peak Hours</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Hour</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sessions</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Avg Duration</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($peakHours as $peak)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $peak['label'] ?? '' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $peak['session_count'] ?? 0 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ number_format($peak['avg_duration'] ?? 0, 1) }} min</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Revenue Tab -->
    @if($activeTab === 'revenue')
        <div class="space-y-6">
            <!-- Revenue Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Revenue</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($revenueStats['total_revenue'] ?? 0) }} IQD</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Session Revenue</div>
                    <div class="mt-2 text-2xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($revenueStats['session_revenue'] ?? 0) }} IQD</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Product Revenue</div>
                    <div class="mt-2 text-2xl font-bold text-purple-600 dark:text-purple-400">{{ number_format($revenueStats['purchase_revenue'] ?? 0) }} IQD</div>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Revenue Trend</h3>
                    @if(!empty($revenueTrends) && count($revenueTrends) > 0)
                        <div class="relative h-64">
                            <canvas id="revenueTrendsChart"></canvas>
                        </div>
                    @else
                        <div class="relative h-64 flex items-center justify-center">
                            <div class="text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No data available</p>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Revenue by Product Category</h3>
                    @if(!empty($revenueByCategory) && count($revenueByCategory) > 0)
                        <div class="relative h-64">
                            <canvas id="revenueByCategoryChart"></canvas>
                        </div>
                    @else
                        <div class="relative h-64 flex items-center justify-center">
                            <div class="text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No data available</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Daily Revenue Breakdown</h3>
                @if(!empty($dailyRevenue) && count($dailyRevenue) > 0)
                    <div class="relative h-80">
                        <canvas id="dailyRevenueChart"></canvas>
                    </div>
                @else
                    <div class="relative h-80 flex items-center justify-center">
                        <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No data available</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Sessions Tab -->
    @if($activeTab === 'sessions')
        <div class="space-y-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Avg Duration</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($sessionDurationStats['avg_duration'] ?? 0, 1) }} min</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Min Duration</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($sessionDurationStats['min_duration'] ?? 0, 1) }} min</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Max Duration</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($sessionDurationStats['max_duration'] ?? 0, 1) }} min</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Median Duration</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($sessionDurationStats['median_duration'] ?? 0, 1) }} min</div>
                </div>
            </div>

            <!-- Discount Analysis -->
            @if(!empty($discountAnalysis))
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Discount Analysis</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Sessions with Discount</div>
                            <div class="text-xl font-semibold text-gray-900 dark:text-white">{{ $discountAnalysis['sessions_with_discount'] ?? 0 }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Total Discount</div>
                            <div class="text-xl font-semibold text-gray-900 dark:text-white">{{ number_format($discountAnalysis['total_discount_amount'] ?? 0) }} IQD</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Avg Discount</div>
                            <div class="text-xl font-semibold text-gray-900 dark:text-white">{{ number_format($discountAnalysis['avg_discount_per_session'] ?? 0) }} IQD</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Discount %</div>
                            <div class="text-xl font-semibold text-gray-900 dark:text-white">{{ number_format($discountAnalysis['discount_percentage'] ?? 0, 2) }}%</div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Peak Hours Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Peak Hours</h3>
                @if(!empty($peakHours) && count($peakHours) > 0)
                    <div class="relative h-64">
                        <canvas id="peakHoursChart"></canvas>
                    </div>
                @else
                    <div class="relative h-64 flex items-center justify-center">
                        <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No data available</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Products Tab -->
    @if($activeTab === 'products')
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Product Sales Analysis</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sales</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Qty Sold</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Revenue</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Profit</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Margin</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($productSales as $product)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $product['name'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $product['category'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $product['sales_count'] ?? 0 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $product['quantity_sold'] ?? 0 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ number_format($product['total_revenue'] ?? 0) }} IQD</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm @if(($product['profit'] ?? 0) >= 0) text-green-600 dark:text-green-400 @else text-red-600 dark:text-red-400 @endif">{{ number_format($product['profit'] ?? 0) }} IQD</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm @if(($product['profit_margin'] ?? 0) >= 0) text-green-600 dark:text-green-400 @else text-red-600 dark:text-red-400 @endif">{{ number_format($product['profit_margin'] ?? 0, 2) }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Seats Tab -->
    @if($activeTab === 'seats')
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Seat Utilization</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Seat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sessions</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Occupied (min)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Utilization</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($seatUtilization as $seat)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $seat['seat_name'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium @if(($seat['seat_type'] ?? '') === 'vip') bg-yellow-100 dark:bg-yellow-900/20 text-yellow-800 dark:text-yellow-200 @else bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 @endif">
                                        {{ ucfirst($seat['seat_type'] ?? 'normal') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $seat['session_count'] ?? 0 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ number_format($seat['occupied_minutes'] ?? 0) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 mr-2">
                                            <div class="bg-indigo-600 dark:bg-indigo-400 h-2 rounded-full" style="width: {{ min(100, $seat['utilization_rate'] ?? 0) }}%"></div>
                                        </div>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ number_format($seat['utilization_rate'] ?? 0, 1) }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ number_format($seat['total_revenue'] ?? 0) }} IQD</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Games Tab -->
    @if($activeTab === 'games')
        <div class="space-y-6">
            <!-- Top Games Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Top Games by Revenue</h3>
                @if(!empty($topGames) && count($topGames) > 0)
                    <div class="relative h-64">
                        <canvas id="topGamesRevenueChart"></canvas>
                    </div>
                @else
                    <div class="relative h-64 flex items-center justify-center">
                        <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No data available</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Top Games Table -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Game Performance</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Game</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sessions</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Revenue</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Avg Duration</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($topGames as $game)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $game['game_name'] ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $game['session_count'] ?? 0 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ number_format($game['total_revenue'] ?? 0) }} IQD</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ number_format($game['avg_duration'] ?? 0, 1) }} min</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    @endif

    <!-- Chart.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <script>
        // Store chart instances globally
        const chartInstances = {};
        let initializationTimeout = null;
        let isInitializing = false;

        // Helper function to format IQD numbers
        function formatIQD(value) {
            if (value >= 1000000) {
                return (value / 1000000).toFixed(1) + 'M';
            } else if (value >= 1000) {
                return (value / 1000).toFixed(1) + 'K';
            }
            return value.toString();
        }

        // Helper function to format full IQD with tooltip
        function formatFullIQD(value) {
            return new Intl.NumberFormat('en-US').format(Math.round(value)) + ' IQD';
        }

        // Destroy existing chart if it exists
        function destroyChart(chartId) {
            if (chartInstances[chartId]) {
                chartInstances[chartId].destroy();
                delete chartInstances[chartId];
            }
        }

        // Initialize all charts (with debouncing to prevent excessive calls)
        function initializeCharts() {
            // Clear any pending initialization
            if (initializationTimeout) {
                clearTimeout(initializationTimeout);
            }

            // Debounce initialization to prevent multiple rapid calls
            initializationTimeout = setTimeout(() => {
                if (isInitializing) {
                    return; // Already initializing, skip
                }
                isInitializing = true;

                // Check if any chart canvas exists - if not, charts section might not be rendered yet
                // This handles both initial load and password unlock scenarios
                const hasChartCanvases = document.querySelector('canvas[id*="Chart"]');
                if (!hasChartCanvases) {
                    isInitializing = false;
                    return;
                }

                _initializeChartsInternal();
                isInitializing = false;
            }, 100);
        }

        // Internal function that actually initializes the charts
        function _initializeChartsInternal() {

            // Daily Revenue Chart
            const dailyRevenueCtx = document.getElementById('dailyRevenueChart');
            if (dailyRevenueCtx) {
                destroyChart('dailyRevenueChart');
                const dailyData = @json($dailyRevenue ?? []);
                chartInstances['dailyRevenueChart'] = new Chart(dailyRevenueCtx, {
                    type: 'line',
                    data: {
                        labels: dailyData.map(d => d.label),
                        datasets: [{
                            label: 'Session Revenue',
                            data: dailyData.map(d => d.session_revenue),
                            borderColor: 'rgb(59, 130, 246)',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4
                        }, {
                            label: 'Product Revenue',
                            data: dailyData.map(d => d.purchase_revenue),
                            borderColor: 'rgb(168, 85, 247)',
                            backgroundColor: 'rgba(168, 85, 247, 0.1)',
                            tension: 0.4
                        }, {
                            label: 'Total Revenue',
                            data: dailyData.map(d => d.total_revenue),
                            borderColor: 'rgb(34, 197, 94)',
                            backgroundColor: 'rgba(34, 197, 94, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        aspectRatio: 2,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' + formatFullIQD(context.parsed.y);
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return formatIQD(value);
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Top Games Chart
            const topGamesCtx = document.getElementById('topGamesChart');
            if (topGamesCtx) {
                destroyChart('topGamesChart');
                const topGamesData = @json($topGames ?? []);
                if (topGamesData && topGamesData.length > 0) {
                    chartInstances['topGamesChart'] = new Chart(topGamesCtx, {
                        type: 'bar',
                        data: {
                            labels: topGamesData.map(g => g.game_name || 'N/A'),
                            datasets: [{
                                label: 'Revenue (IQD)',
                                data: topGamesData.map(g => g.total_revenue || 0),
                                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                                borderColor: 'rgb(59, 130, 246)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            aspectRatio: 2,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return 'Revenue: ' + formatFullIQD(context.parsed.y);
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    display: true
                                },
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return formatIQD(value);
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }

            // Revenue Trends Chart
            const revenueTrendsCtx = document.getElementById('revenueTrendsChart');
            if (revenueTrendsCtx) {
                destroyChart('revenueTrendsChart');
                const trendsData = @json($revenueTrends ?? []);
                
                if (trendsData && Array.isArray(trendsData) && trendsData.length > 0) {
                    chartInstances['revenueTrendsChart'] = new Chart(revenueTrendsCtx, {
                        type: 'line',
                        data: {
                            labels: trendsData.map(t => t.label || t.period || ''),
                            datasets: [{
                                label: 'Session Revenue',
                                data: trendsData.map(t => parseFloat(t.session_revenue || 0)),
                                borderColor: 'rgb(59, 130, 246)',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                tension: 0.4,
                                fill: true
                            }, {
                                label: 'Product Revenue',
                                data: trendsData.map(t => parseFloat(t.purchase_revenue || 0)),
                                borderColor: 'rgb(168, 85, 247)',
                                backgroundColor: 'rgba(168, 85, 247, 0.1)',
                                tension: 0.4,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            aspectRatio: 2,
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return context.dataset.label + ': ' + formatFullIQD(context.parsed.y);
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    display: true,
                                    grid: {
                                        display: false
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return formatIQD(value);
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }

            // Revenue by Category Chart
            const revenueByCategoryCtx = document.getElementById('revenueByCategoryChart');
            if (revenueByCategoryCtx) {
                destroyChart('revenueByCategoryChart');
                const categoryData = @json($revenueByCategory ?? []);
                
                if (categoryData && Array.isArray(categoryData) && categoryData.length > 0) {
                    chartInstances['revenueByCategoryChart'] = new Chart(revenueByCategoryCtx, {
                        type: 'doughnut',
                        data: {
                            labels: categoryData.map(c => c.category || 'Uncategorized'),
                            datasets: [{
                                label: 'Revenue',
                                data: categoryData.map(c => parseFloat(c.total_revenue || 0)),
                                backgroundColor: [
                                    'rgba(59, 130, 246, 0.8)',
                                    'rgba(168, 85, 247, 0.8)',
                                    'rgba(34, 197, 94, 0.8)',
                                    'rgba(251, 191, 36, 0.8)',
                                    'rgba(239, 68, 68, 0.8)',
                                    'rgba(236, 72, 153, 0.8)',
                                    'rgba(14, 165, 233, 0.8)',
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            aspectRatio: 1.5,
                            plugins: {
                                legend: {
                                    position: 'right',
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            const label = context.label || '';
                                            const value = context.parsed || 0;
                                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = ((value / total) * 100).toFixed(1);
                                            return label + ': ' + formatFullIQD(value) + ' (' + percentage + '%)';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }

            // Peak Hours Chart
            const peakHoursCtx = document.getElementById('peakHoursChart');
            if (peakHoursCtx) {
                destroyChart('peakHoursChart');
                const peakData = @json($peakHours ?? []);
                if (peakData && peakData.length > 0) {
                    chartInstances['peakHoursChart'] = new Chart(peakHoursCtx, {
                        type: 'bar',
                        data: {
                            labels: peakData.map(p => p.label),
                            datasets: [{
                                label: 'Sessions',
                                data: peakData.map(p => p.session_count),
                                backgroundColor: 'rgba(168, 85, 247, 0.8)',
                                borderColor: 'rgb(168, 85, 247)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            aspectRatio: 2,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                x: {
                                    display: true
                                },
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1
                                    }
                                }
                            }
                        }
                    });
                }
            }

            // Top Games Revenue Chart
            const topGamesRevenueCtx = document.getElementById('topGamesRevenueChart');
            if (topGamesRevenueCtx) {
                destroyChart('topGamesRevenueChart');
                const topGamesData = @json($topGames ?? []);
                if (topGamesData && topGamesData.length > 0) {
                    chartInstances['topGamesRevenueChart'] = new Chart(topGamesRevenueCtx, {
                        type: 'bar',
                        data: {
                            labels: topGamesData.map(g => g.game_name || 'N/A'),
                            datasets: [{
                                label: 'Revenue (IQD)',
                                data: topGamesData.map(g => g.total_revenue || 0),
                                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                                borderColor: 'rgb(59, 130, 246)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            aspectRatio: 2,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return 'Revenue: ' + formatFullIQD(context.parsed.y);
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    display: true
                                },
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return formatIQD(value);
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }

        }

        // Initialize charts function that can be called multiple times
        function initializeChartsWhenReady() {
            // Check if the analytics are unlocked before initializing
            const analyticsContent = document.querySelector('[wire\\:id]');
            if (analyticsContent) {
                setTimeout(() => {
                    initializeCharts();
                }, 100);
            }
        }

        // Listen for analytics-ready event (fired when component is ready)
        window.addEventListener('analytics-ready', () => {
            setTimeout(() => {
                initializeCharts();
            }, 200);
        });

        // Listen for data-loaded event from Livewire component
        document.addEventListener('livewire:init', () => {
            Livewire.on('data-loaded', () => {
                setTimeout(() => {
                    initializeCharts();
                }, 300);
            });
        });

        // Initialize charts on page load (after a delay to ensure Livewire is ready)
        document.addEventListener('DOMContentLoaded', function() {
            // Check if we're on analytics page
            if (window.location.pathname.includes('/analytics')) {
                setTimeout(() => {
                    initializeCharts();
                }, 800);
            }
        });

        // Re-initialize charts when Livewire updates
        function setupLivewireHooks() {
            if (typeof Livewire !== 'undefined') {
                // Hook into morph.updated to catch all updates
                Livewire.hook('morph.updated', ({ el, component }) => {
                    // Wait a bit for DOM to be ready, especially for tab switching
                    setTimeout(() => {
                        initializeCharts();
                    }, 200);
                });
            }
        }

        // Setup hooks immediately if Livewire is available
        setupLivewireHooks();

        // Also setup hooks when Livewire initializes
        document.addEventListener('livewire:init', () => {
            setupLivewireHooks();
            
            // Initialize charts once Livewire is ready
            setTimeout(() => {
                initializeCharts();
            }, 500);
        });

        // Also listen when Livewire finishes loading
        document.addEventListener('livewire:load', () => {
            setTimeout(() => {
                initializeCharts();
            }, 500);
        });

        // Listen for password unlock event
        document.addEventListener('livewire:init', () => {
            Livewire.on('password-unlocked', () => {
                // Wait for the DOM to update with unlocked content
                // Use a longer delay and multiple attempts to ensure charts render
                setTimeout(() => {
                    initializeCharts();
                }, 400);
                
                // Also try again after a longer delay in case DOM takes longer
                setTimeout(() => {
                    initializeCharts();
                }, 800);
            });
        });

        // Re-initialize charts when tab changes
        document.addEventListener('livewire:init', () => {
            Livewire.on('tab-switched', () => {
                setTimeout(() => {
                    initializeCharts();
                }, 300);
            });
        });

        // Also listen for Livewire updates more broadly
        window.addEventListener('livewire:update', () => {
            setTimeout(() => {
                initializeCharts();
            }, 300);
        });

        // Listen for component mount/load
        document.addEventListener('livewire:init', () => {
            // Listen for component initialization
            Livewire.hook('component.initialized', ({ component }) => {
                if (component && (component.name === 'analytics.analytics-dashboard' || component.el?.closest('[wire\\:id]'))) {
                    setTimeout(() => {
                        initializeCharts();
                    }, 500);
                }
            });

            // Also listen for morph to catch updates
            Livewire.hook('morph', ({ el, component, skip }) => {
                // After component morphs, check if we need to initialize charts
                const isAnalyticsComponent = component && (
                    component.name === 'analytics.analytics-dashboard' ||
                    el?.closest('[wire\\:id]')?.querySelector('canvas[id*="Chart"]')
                );
                
                if (isAnalyticsComponent) {
                    setTimeout(() => {
                        initializeCharts();
                    }, 300);
                }
            });
        });

        // Use MutationObserver to watch for when chart canvases appear
        const observer = new MutationObserver((mutations) => {
            let shouldInitialize = false;
            mutations.forEach((mutation) => {
                mutation.addedNodes.forEach((node) => {
                    if (node.nodeType === 1) { // Element node
                        if (node.querySelector && node.querySelector('canvas[id*="Chart"]')) {
                            shouldInitialize = true;
                        }
                        if (node.tagName === 'CANVAS' && node.id && node.id.includes('Chart')) {
                            shouldInitialize = true;
                        }
                    }
                });
            });
            
            if (shouldInitialize) {
                setTimeout(() => {
                    initializeCharts();
                }, 200);
            }
        });

        // Start observing when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                observer.observe(document.body, {
                    childList: true,
                    subtree: true
                });
            });
        } else {
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        }
    </script>
    </div>
    @else
    <!-- Locked State -->
    <div class="flex items-center justify-center min-h-[60vh]">
        <div class="text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">Analytics Locked</h3>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 mb-6">Please enter the password to access analytics.</p>
            <button wire:click="showUnlockModal" 
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                </svg>
                Unlock Analytics
            </button>
        </div>
    </div>
    @endif
</div>
