<?php

namespace App\Services;

use App\Models\Setting;
use Carbon\Carbon;

class PasswordLockService
{
    private const SESSION_KEY = 'password_unlocked_until';

    /**
     * Check if password-protected features are currently unlocked.
     */
    public function isUnlocked(?string $feature = null): bool
    {
        $unlockedUntil = session()->get(self::SESSION_KEY);

        if (! $unlockedUntil) {
            return false;
        }

        // Check if unlock has expired
        if (Carbon::parse($unlockedUntil)->isPast()) {
            $this->lock();

            return false;
        }

        return true;
    }

    /**
     * Unlock all password-protected features for a configured period of time.
     */
    public function unlock(?string $feature = null): void
    {
        $durationMinutes = $this->getUnlockDuration();
        $expiresAt = Carbon::now()->addMinutes($durationMinutes);
        session()->put(self::SESSION_KEY, $expiresAt->toDateTimeString());
    }

    /**
     * Lock all password-protected features immediately.
     */
    public function lock(?string $feature = null): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Get the unlock duration from settings (in minutes).
     */
    protected function getUnlockDuration(): int
    {
        $duration = Setting::get('password_unlock_duration_minutes', '60');

        return max(1, (int) $duration); // Minimum 1 minute
    }
}
