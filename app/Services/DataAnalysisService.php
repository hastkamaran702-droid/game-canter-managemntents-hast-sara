<?php

namespace App\Services;

use App\Models\Game;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Seat;
use App\Models\Session;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DataAnalysisService
{
    /**
     * Get revenue statistics for a given period.
     */
    public function getRevenueStats(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ?? Carbon::now()->startOfMonth();
        $endDate = $endDate ?? Carbon::now()->endOfMonth();

        $sessionRevenue = Session::where('status', 'completed')
            ->whereBetween('ended_at', [$startDate, $endDate])
            ->sum('total_amount') ?? 0;

        $purchaseRevenue = Purchase::whereBetween('purchased_at', [$startDate, $endDate])
            ->sum('total_amount') ?? 0;

        $totalRevenue = $sessionRevenue + $purchaseRevenue;

        $previousPeriodStart = $startDate->copy()->subMonth()->startOfMonth();
        $previousPeriodEnd = $startDate->copy()->subMonth()->endOfMonth();

        $previousSessionRevenue = Session::where('status', 'completed')
            ->whereBetween('ended_at', [$previousPeriodStart, $previousPeriodEnd])
            ->sum('total_amount') ?? 0;

        $previousPurchaseRevenue = Purchase::whereBetween('purchased_at', [$previousPeriodStart, $previousPeriodEnd])
            ->sum('total_amount') ?? 0;

        $previousTotal = $previousSessionRevenue + $previousPurchaseRevenue;

        $revenueChange = $previousTotal > 0
            ? (($totalRevenue - $previousTotal) / $previousTotal) * 100
            : 0;

        return [
            'total_revenue' => $totalRevenue,
            'session_revenue' => $sessionRevenue,
            'purchase_revenue' => $purchaseRevenue,
            'revenue_change' => round($revenueChange, 2),
            'session_count' => Session::where('status', 'completed')
                ->whereBetween('ended_at', [$startDate, $endDate])
                ->count(),
            'purchase_count' => Purchase::whereBetween('purchased_at', [$startDate, $endDate])
                ->count(),
        ];
    }

    /**
     * Get daily revenue breakdown.
     */
    public function getDailyRevenue(Carbon $startDate, Carbon $endDate): Collection
    {
        $sessionRevenue = Session::where('status', 'completed')
            ->whereBetween('ended_at', [$startDate, $endDate])
            ->selectRaw('DATE(ended_at) as date, SUM(total_amount) as revenue')
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        $purchaseRevenue = Purchase::whereBetween('purchased_at', [$startDate, $endDate])
            ->selectRaw('DATE(purchased_at) as date, SUM(total_amount) as revenue')
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        $dates = collect();
        $current = $startDate->copy();

        while ($current <= $endDate) {
            $dateKey = $current->format('Y-m-d');
            $dates->push([
                'date' => $dateKey,
                'label' => $current->format('M d'),
                'session_revenue' => (float) ($sessionRevenue[$dateKey]->revenue ?? 0),
                'purchase_revenue' => (float) ($purchaseRevenue[$dateKey]->revenue ?? 0),
                'total_revenue' => (float) (($sessionRevenue[$dateKey]->revenue ?? 0) + ($purchaseRevenue[$dateKey]->revenue ?? 0)),
            ]);
            $current->addDay();
        }

        return $dates;
    }

    /**
     * Get hourly revenue breakdown for a specific day or average by hour.
     */
    public function getHourlyRevenue(?Carbon $date = null): Collection
    {
        $date = $date ?? Carbon::today();

        $sessionRevenue = Session::where('status', 'completed')
            ->whereDate('ended_at', $date)
            ->selectRaw('EXTRACT(HOUR FROM ended_at) as hour, SUM(total_amount) as revenue')
            ->groupBy('hour')
            ->get()
            ->keyBy('hour');

        $purchaseRevenue = Purchase::whereDate('purchased_at', $date)
            ->selectRaw('EXTRACT(HOUR FROM purchased_at) as hour, SUM(total_amount) as revenue')
            ->groupBy('hour')
            ->get()
            ->keyBy('hour');

        $hours = collect();
        for ($i = 0; $i < 24; $i++) {
            $hours->push([
                'hour' => $i,
                'label' => sprintf('%02d:00', $i),
                'session_revenue' => (float) ($sessionRevenue[$i]->revenue ?? 0),
                'purchase_revenue' => (float) ($purchaseRevenue[$i]->revenue ?? 0),
                'total_revenue' => (float) (($sessionRevenue[$i]->revenue ?? 0) + ($purchaseRevenue[$i]->revenue ?? 0)),
            ]);
        }

        return $hours;
    }

    /**
     * Get top games by revenue or sessions.
     */
    public function getTopGames(int $limit = 10, string $sortBy = 'revenue', ?Carbon $startDate = null, ?Carbon $endDate = null): Collection
    {
        $query = Session::where('status', 'completed')
            ->whereNotNull('game_id');

        // Apply date range filter if provided
        if ($startDate && $endDate) {
            $query->whereBetween('ended_at', [$startDate, $endDate]);
        }

        $query->select('game_id', 'game_name')
            ->selectRaw('COUNT(*) as session_count')
            ->selectRaw('SUM(total_amount) as total_revenue')
            ->selectRaw('AVG(duration_minutes) as avg_duration')
            ->selectRaw('SUM(duration_minutes) as total_duration')
            ->groupBy('game_id', 'game_name');

        if ($sortBy === 'revenue') {
            $query->orderByDesc('total_revenue');
        } elseif ($sortBy === 'sessions') {
            $query->orderByDesc('session_count');
        } else {
            $query->orderByDesc('total_duration');
        }

        return $query->limit($limit)->get();
    }

    /**
     * Get seat utilization statistics.
     */
    public function getSeatUtilization(?Carbon $startDate = null, ?Carbon $endDate = null): Collection
    {
        $startDate = $startDate ?? Carbon::now()->startOfMonth();
        $endDate = $endDate ?? Carbon::now()->endOfMonth();

        $totalSeats = Seat::where('is_active', true)->count();
        $totalMinutes = $startDate->diffInMinutes($endDate) * $totalSeats;

        $utilization = Seat::where('is_active', true)
            ->withCount([
                'sessions' => function ($query) use ($startDate, $endDate) {
                    $query->where('status', 'completed')
                        ->whereBetween('ended_at', [$startDate, $endDate]);
                },
            ])
            ->with([
                'sessions' => function ($query) use ($startDate, $endDate) {
                    $query->where('status', 'completed')
                        ->whereBetween('ended_at', [$startDate, $endDate]);
                },
            ])
            ->get()
            ->map(function ($seat) use ($startDate, $endDate) {
                $occupiedMinutes = $seat->sessions->sum('duration_minutes');
                $availableMinutes = $startDate->diffInMinutes($endDate);
                $utilizationRate = $availableMinutes > 0 ? ($occupiedMinutes / $availableMinutes) * 100 : 0;

                return [
                    'seat_id' => $seat->id,
                    'seat_name' => $seat->name,
                    'seat_type' => $seat->seat_type,
                    'session_count' => $seat->sessions_count,
                    'occupied_minutes' => $occupiedMinutes,
                    'available_minutes' => $availableMinutes,
                    'utilization_rate' => round($utilizationRate, 2),
                    'total_revenue' => $seat->sessions->sum('total_amount'),
                ];
            })
            ->sortByDesc('utilization_rate');

        return $utilization;
    }

    /**
     * Get product sales analytics.
     */
    public function getProductSales(?Carbon $startDate = null, ?Carbon $endDate = null): Collection
    {
        $startDate = $startDate ?? Carbon::now()->startOfMonth();
        $endDate = $endDate ?? Carbon::now()->endOfMonth();

        return Product::withCount([
            'purchases' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('purchased_at', [$startDate, $endDate]);
            },
        ])
            ->with([
                'purchases' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('purchased_at', [$startDate, $endDate]);
                },
            ])
            ->get()
            ->map(function ($product) {
                $totalRevenue = $product->purchases->sum('total_amount');
                $totalQuantity = $product->purchases->sum('quantity');
                $totalCost = $product->cost_price * $totalQuantity;
                $profit = $totalRevenue - $totalCost;

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'category' => $product->category,
                    'sales_count' => $product->purchases_count,
                    'quantity_sold' => $totalQuantity,
                    'total_revenue' => $totalRevenue,
                    'total_cost' => $totalCost,
                    'profit' => $profit,
                    'profit_margin' => $totalRevenue > 0 ? ($profit / $totalRevenue) * 100 : 0,
                ];
            })
            ->sortByDesc('total_revenue');
    }

    /**
     * Get peak hours analysis.
     */
    public function getPeakHours(?Carbon $startDate = null, ?Carbon $endDate = null): Collection
    {
        $startDate = $startDate ?? Carbon::now()->startOfMonth();
        $endDate = $endDate ?? Carbon::now()->endOfMonth();

        $peakHours = Session::where('status', 'completed')
            ->whereBetween('started_at', [$startDate, $endDate])
            ->selectRaw('EXTRACT(HOUR FROM started_at) as hour')
            ->selectRaw('COUNT(*) as session_count')
            ->selectRaw('AVG(duration_minutes) as avg_duration')
            ->groupBy('hour')
            ->orderByDesc('session_count')
            ->get()
            ->map(function ($item) {
                return [
                    'hour' => (int) $item->hour,
                    'label' => sprintf('%02d:00', $item->hour),
                    'session_count' => $item->session_count,
                    'avg_duration' => round($item->avg_duration, 2),
                ];
            });

        return $peakHours;
    }

    /**
     * Get session duration statistics.
     */
    public function getSessionDurationStats(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ?? Carbon::now()->startOfMonth();
        $endDate = $endDate ?? Carbon::now()->endOfMonth();

        $sessions = Session::where('status', 'completed')
            ->whereBetween('ended_at', [$startDate, $endDate])
            ->selectRaw('AVG(duration_minutes) as avg_duration')
            ->selectRaw('MIN(duration_minutes) as min_duration')
            ->selectRaw('MAX(duration_minutes) as max_duration')
            ->first();

        // Calculate median separately
        $durations = Session::where('status', 'completed')
            ->whereBetween('ended_at', [$startDate, $endDate])
            ->pluck('duration_minutes')
            ->sort()
            ->values();

        $medianDuration = 0;
        if ($durations->count() > 0) {
            $count = $durations->count();
            if ($count % 2 === 0) {
                $medianDuration = ($durations[$count / 2 - 1] + $durations[$count / 2]) / 2;
            } else {
                $medianDuration = $durations[intval($count / 2)];
            }
        }

        return [
            'avg_duration' => round($sessions->avg_duration ?? 0, 2),
            'min_duration' => $sessions->min_duration ?? 0,
            'max_duration' => $sessions->max_duration ?? 0,
            'median_duration' => round($medianDuration, 2),
        ];
    }

    /**
     * Get discount analysis.
     */
    public function getDiscountAnalysis(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ?? Carbon::now()->startOfMonth();
        $endDate = $endDate ?? Carbon::now()->endOfMonth();

        $sessionsWithDiscount = Session::where('status', 'completed')
            ->whereBetween('ended_at', [$startDate, $endDate])
            ->where('discount_amount', '>', 0)
            ->get();

        $totalDiscounts = $sessionsWithDiscount->sum('discount_amount');
        $totalOriginalRevenue = $sessionsWithDiscount->sum(function ($session) {
            return $session->final_price + $session->discount_amount;
        });

        return [
            'sessions_with_discount' => $sessionsWithDiscount->count(),
            'total_discount_amount' => $totalDiscounts,
            'avg_discount_per_session' => $sessionsWithDiscount->count() > 0
                ? $totalDiscounts / $sessionsWithDiscount->count()
                : 0,
            'discount_percentage' => $totalOriginalRevenue > 0
                ? ($totalDiscounts / $totalOriginalRevenue) * 100
                : 0,
        ];
    }

    /**
     * Get game category performance.
     */
    public function getGameCategoryPerformance(?Carbon $startDate = null, ?Carbon $endDate = null): Collection
    {
        $startDate = $startDate ?? Carbon::now()->startOfMonth();
        $endDate = $endDate ?? Carbon::now()->endOfMonth();

        return Game::whereHas('sessions', function ($query) use ($startDate, $endDate) {
            $query->where('status', 'completed')
                ->whereBetween('ended_at', [$startDate, $endDate]);
        })
            ->withCount([
                'sessions' => function ($query) use ($startDate, $endDate) {
                    $query->where('status', 'completed')
                        ->whereBetween('ended_at', [$startDate, $endDate]);
                },
            ])
            ->with([
                'sessions' => function ($query) use ($startDate, $endDate) {
                    $query->where('status', 'completed')
                        ->whereBetween('ended_at', [$startDate, $endDate]);
                },
            ])
            ->get()
            ->groupBy('category')
            ->map(function ($games, $category) {
                return [
                    'category' => $category,
                    'game_count' => $games->count(),
                    'session_count' => $games->sum('sessions_count'),
                    'total_revenue' => $games->sum(function ($game) {
                        return $game->sessions->sum('total_amount');
                    }),
                ];
            })
            ->sortByDesc('total_revenue')
            ->values();
    }

    /**
     * Get weekly/monthly trends.
     */
    public function getRevenueTrends(string $period = 'monthly'): Collection
    {
        if ($period === 'weekly') {
            $startDate = Carbon::now()->subWeeks(12)->startOfWeek();
            $endDate = Carbon::now()->endOfWeek();

            $sessionRevenue = Session::where('status', 'completed')
                ->whereBetween('ended_at', [$startDate, $endDate])
                ->selectRaw('DATE_TRUNC(\'week\', ended_at) as period')
                ->selectRaw('SUM(total_amount) as revenue')
                ->groupBy('period')
                ->orderBy('period')
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->period)->format('Y-W');
                });

            $purchaseRevenue = Purchase::whereBetween('purchased_at', [$startDate, $endDate])
                ->selectRaw('DATE_TRUNC(\'week\', purchased_at) as period')
                ->selectRaw('SUM(total_amount) as revenue')
                ->groupBy('period')
                ->orderBy('period')
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->period)->format('Y-W');
                });

            $periods = collect();
            $current = $startDate->copy();

            while ($current <= $endDate) {
                $periodKey = $current->format('Y-W');
                $periods->push([
                    'period' => $periodKey,
                    'label' => $current->format('M d').' - '.$current->copy()->endOfWeek()->format('M d'),
                    'session_revenue' => (float) ($sessionRevenue[$periodKey]->revenue ?? 0),
                    'purchase_revenue' => (float) ($purchaseRevenue[$periodKey]->revenue ?? 0),
                    'total_revenue' => (float) (($sessionRevenue[$periodKey]->revenue ?? 0) + ($purchaseRevenue[$periodKey]->revenue ?? 0)),
                ]);
                $current->addWeek();
            }

            return $periods;
        } else {
            $startDate = Carbon::now()->subMonths(12)->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();

            $sessionRevenue = Session::where('status', 'completed')
                ->whereBetween('ended_at', [$startDate, $endDate])
                ->selectRaw('DATE_TRUNC(\'month\', ended_at) as period')
                ->selectRaw('SUM(total_amount) as revenue')
                ->groupBy('period')
                ->orderBy('period')
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->period)->format('Y-m');
                });

            $purchaseRevenue = Purchase::whereBetween('purchased_at', [$startDate, $endDate])
                ->selectRaw('DATE_TRUNC(\'month\', purchased_at) as period')
                ->selectRaw('SUM(total_amount) as revenue')
                ->groupBy('period')
                ->orderBy('period')
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->period)->format('Y-m');
                });

            $periods = collect();
            $current = $startDate->copy();

            while ($current <= $endDate) {
                $periodKey = $current->format('Y-m');
                $periods->push([
                    'period' => $periodKey,
                    'label' => $current->format('M Y'),
                    'session_revenue' => (float) ($sessionRevenue[$periodKey]->revenue ?? 0),
                    'purchase_revenue' => (float) ($purchaseRevenue[$periodKey]->revenue ?? 0),
                    'total_revenue' => (float) (($sessionRevenue[$periodKey]->revenue ?? 0) + ($purchaseRevenue[$periodKey]->revenue ?? 0)),
                ]);
                $current->addMonth();
            }

            return $periods;
        }
    }

    /**
     * Get revenue trends for a specific date range (weekly or daily based on range).
     */
    public function getRevenueTrendsForDateRange(Carbon $startDate, Carbon $endDate): Collection
    {
        $daysDiff = $startDate->diffInDays($endDate);

        // Use weekly grouping if range is more than 60 days, otherwise daily
        if ($daysDiff > 60) {
            $period = 'week';
            $startDate = $startDate->copy()->startOfWeek();
            $endDate = $endDate->copy()->endOfWeek();

            $sessionRevenue = Session::where('status', 'completed')
                ->whereBetween('ended_at', [$startDate, $endDate])
                ->selectRaw('DATE_TRUNC(\'week\', ended_at) as period')
                ->selectRaw('SUM(total_amount) as revenue')
                ->groupBy('period')
                ->orderBy('period')
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->period)->format('Y-W');
                });

            $purchaseRevenue = Purchase::whereBetween('purchased_at', [$startDate, $endDate])
                ->selectRaw('DATE_TRUNC(\'week\', purchased_at) as period')
                ->selectRaw('SUM(total_amount) as revenue')
                ->groupBy('period')
                ->orderBy('period')
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->period)->format('Y-W');
                });

            $periods = collect();
            $current = $startDate->copy();

            while ($current <= $endDate) {
                $periodKey = $current->format('Y-W');
                $periods->push([
                    'period' => $periodKey,
                    'label' => $current->format('M d').' - '.$current->copy()->endOfWeek()->format('M d'),
                    'session_revenue' => (float) ($sessionRevenue[$periodKey]->revenue ?? 0),
                    'purchase_revenue' => (float) ($purchaseRevenue[$periodKey]->revenue ?? 0),
                    'total_revenue' => (float) (($sessionRevenue[$periodKey]->revenue ?? 0) + ($purchaseRevenue[$periodKey]->revenue ?? 0)),
                ]);
                $current->addWeek();
            }

            return $periods;
        } else {
            // Daily grouping for shorter ranges
            return $this->getDailyRevenue($startDate, $endDate);
        }
    }

    /**
     * Get revenue breakdown by product category.
     */
    public function getRevenueByCategory(?Carbon $startDate = null, ?Carbon $endDate = null): Collection
    {
        $startDate = $startDate ?? Carbon::now()->startOfMonth();
        $endDate = $endDate ?? Carbon::now()->endOfMonth();

        $purchaseRevenue = Purchase::whereBetween('purchased_at', [$startDate, $endDate])
            ->with('product')
            ->get()
            ->groupBy(function ($purchase) {
                return $purchase->product->category ?? 'uncategorized';
            })
            ->map(function ($purchases, $category) {
                return [
                    'category' => $category,
                    'total_revenue' => $purchases->sum('total_amount'),
                    'purchase_count' => $purchases->count(),
                ];
            })
            ->sortByDesc('total_revenue')
            ->values();

        return $purchaseRevenue;
    }

    /**
     * Get comprehensive dashboard summary.
     */
    public function getDashboardSummary(): array
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        $todayStats = $this->getRevenueStats($today, $today->copy()->endOfDay());
        $thisMonthStats = $this->getRevenueStats($thisMonth, Carbon::now()->endOfMonth());
        $lastMonthStats = $this->getRevenueStats($lastMonth, $lastMonth->copy()->endOfMonth());

        return [
            'today' => $todayStats,
            'this_month' => $thisMonthStats,
            'last_month' => $lastMonthStats,
            'top_games' => $this->getTopGames(5),
            'peak_hours' => $this->getPeakHours($thisMonth, Carbon::now()->endOfMonth())->take(5),
        ];
    }
}
