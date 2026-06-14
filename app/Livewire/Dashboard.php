<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Seat;
use App\Models\Session;
use App\Models\Setting;
use App\Services\PasswordLockService;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Dashboard extends Component
{
    public $totalSeats;

    public $availableSeats;

    public $occupiedSeats;

    public $activeSessions;

    public $todayRevenue;

    public $todayProductSales;

    public $lowStockProducts;

    public $recentSessions;

    public $recentPurchases;

    public $notifications = [];

    public $showNotifications = false;

    public $revenueUnlocked = false;

    public $showPasswordModal = false;

    public $revenuePassword = '';

    public $passwordError = '';

    protected PasswordLockService $lockService;

    public function boot(PasswordLockService $lockService): void
    {
        $this->lockService = $lockService;
    }

    public function mount()
    {
        // Check if already unlocked via centralized system
        $this->revenueUnlocked = $this->lockService->isUnlocked();
        $this->loadDashboardData();
    }

    public function loadDashboardData()
    {
        $this->totalSeats = Seat::where('is_active', true)->count();
        $this->availableSeats = Seat::where('is_active', true)->where('status', 'available')->count();
        $this->occupiedSeats = Seat::where('is_active', true)->where('status', 'occupied')->count();
        $this->activeSessions = Session::where('status', 'active')->count();

        // Calculate today's session revenue
        $sessionRevenue = Session::where('status', 'completed')
            ->whereDate('ended_at', today())
            ->sum('total_amount') ?? 0;

        // Calculate today's product sales
        $this->todayProductSales = Purchase::whereDate('purchased_at', today())
            ->sum('total_amount') ?? 0;

        // Total revenue = session revenue + product sales
        $this->todayRevenue = $sessionRevenue + $this->todayProductSales;

        // Count low stock products
        $this->lowStockProducts = Product::where('is_active', true)
            ->whereRaw('stock_quantity <= min_stock')
            ->count();

        // Get recent sessions
        $this->recentSessions = Session::with(['seat.console'])
            ->latest('started_at')
            ->limit(5)
            ->get();

        // Get recent purchases
        $this->recentPurchases = Purchase::with(['product', 'seat'])
            ->latest('purchased_at')
            ->limit(5)
            ->get();

        // Check for session reminders
        $this->checkSessionReminders();
    }

    public function checkSessionReminders()
    {
        // Check if session reminders are enabled
        $remindersEnabled = Setting::get('session_reminder', '0') === '1';
        if (! $remindersEnabled) {
            return;
        }

        // Get reminder threshold (default to 120 minutes if not set)
        $thresholdMinutes = (int) Setting::get('session_reminder_threshold', '120');
        if ($thresholdMinutes <= 0) {
            $thresholdMinutes = 120; // Default 2 hours
        }

        // Get all active sessions
        $activeSessions = Session::where('status', 'active')
            ->with(['seat', 'game'])
            ->get();

        // Remove old notifications for sessions that are no longer active
        $activeSessionIds = $activeSessions->pluck('id')->toArray();
        $this->notifications = array_filter($this->notifications, function ($notification) use ($activeSessionIds) {
            // Keep notifications that don't have a session_id or if the session is still active
            if (! isset($notification['session_id'])) {
                return true;
            }

            return in_array($notification['session_id'], $activeSessionIds);
        });

        // Check each session for long duration
        foreach ($activeSessions as $session) {
            $durationMinutes = $session->calculateDuration();

            if ($durationMinutes >= $thresholdMinutes) {
                // Check if we already have a notification for this session
                $existingNotification = collect($this->notifications)->first(function ($notification) use ($session) {
                    return isset($notification['session_id']) && $notification['session_id'] === $session->id;
                });

                if (! $existingNotification) {
                    $hours = floor($durationMinutes / 60);
                    $minutes = $durationMinutes % 60;
                    $durationText = $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";

                    $gameName = $session->game ? $session->game->name : 'Unknown Game';

                    $this->notifications[] = [
                        'type' => 'warning',
                        'message' => "Long-running session: {$session->seat->name} ({$gameName}) has been active for {$durationText}",
                        'time' => now()->format('H:i:s'),
                        'session_id' => $session->id,
                        'seat_name' => $session->seat->name,
                        'duration' => $durationMinutes,
                        'is_reminder' => true,
                    ];
                } else {
                    // Update existing notification with current duration
                    $index = array_search($existingNotification, $this->notifications);
                    if ($index !== false) {
                        $hours = floor($durationMinutes / 60);
                        $minutes = $durationMinutes % 60;
                        $durationText = $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";
                        $gameName = $session->game ? $session->game->name : 'Unknown Game';

                        $this->notifications[$index]['message'] = "Long-running session: {$session->seat->name} ({$gameName}) has been active for {$durationText}";
                        $this->notifications[$index]['duration'] = $durationMinutes;
                        $this->notifications[$index]['time'] = now()->format('H:i:s');
                    }
                }
            }
        }

        // Sort notifications by time (newest first)
        usort($this->notifications, function ($a, $b) {
            return strcmp($b['time'] ?? '', $a['time'] ?? '');
        });
    }

    public function refreshData()
    {
        $this->loadDashboardData();
        $this->dispatch('data-refreshed');
    }

    public function toggleNotifications()
    {
        $this->showNotifications = ! $this->showNotifications;
    }

    public function clearNotifications()
    {
        $this->notifications = [];
    }

    public function showUnlockModal()
    {
        $this->showPasswordModal = true;
        $this->revenuePassword = '';
        $this->passwordError = '';
    }

    public function closePasswordModal()
    {
        $this->showPasswordModal = false;
        $this->revenuePassword = '';
        $this->passwordError = '';
    }

    public function unlockRevenue()
    {
        $this->passwordError = '';

        if (empty($this->revenuePassword)) {
            $this->passwordError = 'Password is required';

            return;
        }

        $storedPassword = Setting::get('revenue_password');

        if (empty($storedPassword)) {
            $this->passwordError = 'Revenue password is not configured. Please contact administrator.';

            return;
        }

        if (! Hash::check($this->revenuePassword, $storedPassword)) {
            $this->passwordError = 'Incorrect password';
            $this->revenuePassword = '';

            return;
        }

        // Unlock all password-protected features using centralized system
        $this->lockService->unlock();
        $this->revenueUnlocked = true;
        $this->closePasswordModal();
        $this->dispatch('password-unlocked');
    }

    public function lockRevenue()
    {
        $this->lockService->lock();
        $this->revenueUnlocked = false;
        $this->dispatch('password-locked');
    }

    public function getListeners()
    {
        return [
            'session-started' => 'handleSessionStarted',
            'session-ended' => 'handleSessionEnded',
            'seat-status-changed' => 'handleSeatStatusChanged',
            'password-unlocked' => 'handlePasswordUnlocked',
            'password-locked' => 'handlePasswordLocked',
        ];
    }

    public function handlePasswordUnlocked(): void
    {
        $this->revenueUnlocked = true;
    }

    public function handlePasswordLocked(): void
    {
        $this->revenueUnlocked = false;
    }

    public function handleSessionStarted($data)
    {
        $this->notifications[] = [
            'type' => 'success',
            'message' => "Session started at {$data['seat_name']} - Game: {$data['game_name']}",
            'time' => now()->format('H:i:s'),
        ];
        $this->loadDashboardData();
    }

    public function handleSessionEnded($data)
    {
        $this->notifications[] = [
            'type' => 'info',
            'message' => "Session ended at {$data['seat_name']} - Total: ".number_format($data['total_amount']).' IQD',
            'time' => now()->format('H:i:s'),
        ];
        $this->loadDashboardData();
    }

    public function handleSeatStatusChanged($data)
    {
        $this->notifications[] = [
            'type' => 'warning',
            'message' => "Seat {$data['seat_name']} status changed to {$data['status']}",
            'time' => now()->format('H:i:s'),
        ];
        $this->loadDashboardData();
    }

    public function render()
    {
        return view('livewire.dashboard')
            ->layout('components.layouts.sidebar');
    }
}
