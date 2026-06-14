<?php

namespace App\Livewire\Analytics;

use App\Models\Setting;
use App\Services\DataAnalysisService;
use App\Services\PasswordLockService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class AnalyticsDashboard extends Component
{
    public string $activeTab = 'overview';

    public string $dateRange = 'month';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public array $revenueStats = [];

    public array $dailyRevenue = [];

    public array $topGames = [];

    public array $seatUtilization = [];

    public array $productSales = [];

    public array $peakHours = [];

    public array $sessionDurationStats = [];

    public array $discountAnalysis = [];

    public array $gameCategoryPerformance = [];

    public array $revenueTrends = [];

    public array $revenueByCategory = [];

    public bool $analyticsUnlocked = false;

    public bool $showPasswordModal = false;

    public string $analyticsPassword = '';

    public string $passwordError = '';

    protected DataAnalysisService $analysisService;

    protected PasswordLockService $lockService;

    public function boot(DataAnalysisService $analysisService, PasswordLockService $lockService): void
    {
        $this->analysisService = $analysisService;
        $this->lockService = $lockService;
    }

    public function mount(): void
    {
        $this->setDateRange();

        // Check if already unlocked via session (centralized unlock)
        if ($this->lockService->isUnlocked()) {
            $this->analyticsUnlocked = true;
            $this->loadData();

            return;
        }

        // Check if password is required
        $storedPassword = Setting::get('revenue_password');
        if (! empty($storedPassword)) {
            // Password is set, require authentication
            $this->showPasswordModal = false; // Don't auto-show modal, wait for unlock button
        } else {
            // No password set, allow access
            $this->analyticsUnlocked = true;
            $this->loadData();
        }
    }

    public function setDateRange(): void
    {
        $today = Carbon::today();

        match ($this->dateRange) {
            'today' => [
                $this->startDate = $today->format('Y-m-d'),
                $this->endDate = $today->format('Y-m-d'),
            ],
            'week' => [
                $this->startDate = $today->copy()->startOfWeek()->format('Y-m-d'),
                $this->endDate = $today->copy()->endOfWeek()->format('Y-m-d'),
            ],
            'month' => [
                $this->startDate = $today->copy()->startOfMonth()->format('Y-m-d'),
                $this->endDate = $today->copy()->endOfMonth()->format('Y-m-d'),
            ],
            'year' => [
                $this->startDate = $today->copy()->startOfYear()->format('Y-m-d'),
                $this->endDate = $today->copy()->endOfYear()->format('Y-m-d'),
            ],
            'custom' => [
                // Keep existing dates or set defaults
                $this->startDate = $this->startDate ?? $today->copy()->startOfMonth()->format('Y-m-d'),
                $this->endDate = $this->endDate ?? $today->copy()->endOfMonth()->format('Y-m-d'),
            ],
        };
    }

    public function updatedDateRange(): void
    {
        $this->setDateRange();
        $this->loadData();
    }

    public function updatedStartDate(): void
    {
        $this->dateRange = 'custom';
        $this->loadData();
    }

    public function updatedEndDate(): void
    {
        $this->dateRange = 'custom';
        $this->loadData();
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->loadData();
        $this->dispatch('tab-switched');
    }

    public function getListeners(): array
    {
        return [
            'password-locked' => 'handleLocked',
        ];
    }

    public function handleLocked(): void
    {
        $this->analyticsUnlocked = false;
        $this->showPasswordModal = false;
    }

    public function loadData(): void
    {
        // Only load data if analytics is unlocked
        if (! $this->analyticsUnlocked) {
            return;
        }

        $startDate = Carbon::parse($this->startDate)->startOfDay();
        $endDate = Carbon::parse($this->endDate)->endOfDay();

        // Load data based on active tab
        switch ($this->activeTab) {
            case 'overview':
                $this->loadOverviewData($startDate, $endDate);
                break;
            case 'revenue':
                $this->loadRevenueData($startDate, $endDate);
                break;
            case 'sessions':
                $this->loadSessionData($startDate, $endDate);
                break;
            case 'products':
                $this->loadProductData($startDate, $endDate);
                break;
            case 'seats':
                $this->loadSeatData($startDate, $endDate);
                break;
            case 'games':
                $this->loadGameData($startDate, $endDate);
                break;
        }

        // Dispatch event after data is loaded to trigger chart initialization
        $this->dispatch('data-loaded');
    }

    protected function loadOverviewData(Carbon $startDate, Carbon $endDate): void
    {
        $this->revenueStats = $this->analysisService->getRevenueStats($startDate, $endDate);
        $this->dailyRevenue = $this->analysisService->getDailyRevenue($startDate, $endDate)->toArray();
        $this->topGames = $this->analysisService->getTopGames(5, 'revenue', $startDate, $endDate)->toArray();
        $this->peakHours = $this->analysisService->getPeakHours($startDate, $endDate)->take(5)->toArray();
    }

    protected function loadRevenueData(Carbon $startDate, Carbon $endDate): void
    {
        $this->revenueStats = $this->analysisService->getRevenueStats($startDate, $endDate);
        $this->dailyRevenue = $this->analysisService->getDailyRevenue($startDate, $endDate)->toArray();
        // Get weekly revenue trends for the date range
        $this->revenueTrends = $this->analysisService->getRevenueTrendsForDateRange($startDate, $endDate)->toArray();
        // Get revenue by category
        $this->revenueByCategory = $this->analysisService->getRevenueByCategory($startDate, $endDate)->toArray();
    }

    protected function loadSessionData(Carbon $startDate, Carbon $endDate): void
    {
        $this->sessionDurationStats = $this->analysisService->getSessionDurationStats($startDate, $endDate);
        $this->peakHours = $this->analysisService->getPeakHours($startDate, $endDate)->toArray();
        $this->discountAnalysis = $this->analysisService->getDiscountAnalysis($startDate, $endDate);
    }

    protected function loadProductData(Carbon $startDate, Carbon $endDate): void
    {
        $this->productSales = $this->analysisService->getProductSales($startDate, $endDate)->toArray();
    }

    protected function loadSeatData(Carbon $startDate, Carbon $endDate): void
    {
        $this->seatUtilization = $this->analysisService->getSeatUtilization($startDate, $endDate)->toArray();
    }

    protected function loadGameData(Carbon $startDate, Carbon $endDate): void
    {
        $this->topGames = $this->analysisService->getTopGames(10, 'revenue', $startDate, $endDate)->toArray();
        $this->gameCategoryPerformance = $this->analysisService->getGameCategoryPerformance($startDate, $endDate)->toArray();
    }

    public function exportData(): void
    {
        // TODO: Implement export functionality
        session()->flash('message', 'Export functionality coming soon!');
    }

    public function unlockAnalytics(): void
    {
        $this->passwordError = '';

        if (empty($this->analyticsPassword)) {
            $this->passwordError = 'Password is required';

            return;
        }

        $storedPassword = Setting::get('revenue_password');

        if (empty($storedPassword)) {
            $this->passwordError = 'Analytics password is not configured. Please contact administrator.';

            return;
        }

        if (! Hash::check($this->analyticsPassword, $storedPassword)) {
            $this->passwordError = 'Incorrect password';
            $this->analyticsPassword = '';

            return;
        }

        // Unlock all password-protected features for a period of time
        $this->lockService->unlock();
        $this->analyticsUnlocked = true;
        $this->closePasswordModal();
        $this->loadData();
        $this->dispatch('password-unlocked');
    }

    public function showUnlockModal(): void
    {
        $this->showPasswordModal = true;
        $this->analyticsPassword = '';
        $this->passwordError = '';
    }

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->analyticsPassword = '';
        $this->passwordError = '';
    }

    public function render()
    {
        return view('livewire.analytics.analytics-dashboard')
            ->layout('components.layouts.sidebar');
    }
}
