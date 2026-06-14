<?php

namespace App\Livewire\Components;

use App\Services\PasswordLockService;
use Livewire\Component;

class AnalyticsLockButton extends Component
{
    public bool $isUnlocked = false;

    protected PasswordLockService $lockService;

    public function boot(PasswordLockService $lockService): void
    {
        $this->lockService = $lockService;
    }

    public function mount(): void
    {
        $this->checkStatus();
    }

    public function checkStatus(): void
    {
        $this->isUnlocked = $this->lockService->isUnlocked();
    }

    public function lock(): void
    {
        $this->lockService->lock();
        $this->checkStatus();
        $this->dispatch('password-locked');
    }

    public function getListeners(): array
    {
        return [
            'password-unlocked' => 'checkStatus',
            'password-locked' => 'checkStatus',
        ];
    }

    public function render()
    {
        // Auto-refresh every 30 seconds to update remaining time
        return view('livewire.components.analytics-lock-button');
    }
}
