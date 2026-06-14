<?php

namespace App\Livewire\Settings;

use App\Models\Setting;
use Livewire\Component;

class SettingManagement extends Component
{
    // Define available settings with user-friendly labels
    protected array $settingDefinitions = [
        'general' => [
            'app_name' => [
                'label' => 'Application Name',
                'description' => 'The name of your game center',
                'type' => 'text',
                'placeholder' => 'My Game Center',
                'icon' => 'building',
            ],
            'default_currency' => [
                'label' => 'Default Currency',
                'description' => 'Currency symbol displayed throughout the system',
                'type' => 'text',
                'placeholder' => 'IQD',
                'icon' => 'currency',
            ],
            'business_hours_start' => [
                'label' => 'Business Hours (Start)',
                'description' => 'Opening time (24-hour format)',
                'type' => 'time',
                'icon' => 'clock',
            ],
            'business_hours_end' => [
                'label' => 'Business Hours (End)',
                'description' => 'Closing time (24-hour format)',
                'type' => 'time',
                'icon' => 'clock',
            ],
        ],
        'security' => [
            'revenue_password' => [
                'label' => 'Revenue Password',
                'description' => 'Password to access revenue reports and financial data',
                'type' => 'password',
                'placeholder' => 'Enter new password',
                'icon' => 'lock',
            ],
            'password_unlock_duration_minutes' => [
                'label' => 'Password Unlock Duration (minutes)',
                'description' => 'How long password-protected features stay unlocked after entering password',
                'type' => 'number',
                'placeholder' => '60',
                'icon' => 'timer',
            ],
        ],
        'notifications' => [
            'low_stock_notification' => [
                'label' => 'Low Stock Notification',
                'description' => 'Enable notifications when products are running low on stock',
                'type' => 'checkbox',
                'icon' => 'package',
            ],
            'session_reminder' => [
                'label' => 'Session Reminder',
                'description' => 'Enable reminders for long-running sessions',
                'type' => 'checkbox',
                'icon' => 'clock',
            ],
            'session_reminder_threshold' => [
                'label' => 'Session Reminder Threshold (minutes)',
                'description' => 'Alert when sessions exceed this duration (in minutes)',
                'type' => 'number',
                'placeholder' => '120',
                'icon' => 'timer',
            ],
        ],
    ];

    public $settings = [];

    public $showEditModal = false;

    public $editingKey = '';

    public $editingValue = '';

    public $editingLabel = '';

    public $editingDescription = '';

    public $editingType = 'text';

    public $currentPassword = '';

    public $newPassword = '';

    public $confirmPassword = '';

    public $passwordError = '';

    public function mount()
    {
        $this->loadSettings();
    }

    public function loadSettings()
    {
        $this->settings = [];
        foreach ($this->settingDefinitions as $category => $definitions) {
            foreach ($definitions as $key => $definition) {
                $setting = Setting::where('key', $key)->first();
                $this->settings[$category][$key] = [
                    'key' => $key,
                    'label' => $definition['label'],
                    'description' => $definition['description'],
                    'type' => $definition['type'],
                    'placeholder' => $definition['placeholder'] ?? '',
                    'value' => $setting?->value ?? '',
                ];
            }
        }
    }

    public function openEditModal(string $key, string $category)
    {
        if (! isset($this->settings[$category][$key])) {
            return;
        }

        $setting = $this->settings[$category][$key];
        $this->editingKey = $key;
        // For password fields, reset all password fields
        if ($setting['type'] === 'password') {
            $this->editingValue = '';
            $this->currentPassword = '';
            $this->newPassword = '';
            $this->confirmPassword = '';
            $this->passwordError = '';
        } elseif ($setting['type'] === 'checkbox') {
            // For checkboxes, convert to boolean
            $this->editingValue = ($setting['value'] === '1' || $setting['value'] === 'true' || $setting['value'] === 'on');
        } elseif ($setting['type'] === 'number') {
            // For numbers, ensure it's a valid integer
            $this->editingValue = $setting['value'] ? (int) $setting['value'] : '';
        } else {
            $this->editingValue = $setting['value'];
        }
        $this->editingLabel = $setting['label'];
        $this->editingDescription = $setting['description'];
        $this->editingType = $setting['type'];
        $this->showEditModal = true;
    }

    public function closeModals()
    {
        $this->showEditModal = false;
        $this->editingKey = '';
        $this->editingValue = '';
        $this->editingLabel = '';
        $this->editingDescription = '';
        $this->editingType = 'text';
        $this->currentPassword = '';
        $this->newPassword = '';
        $this->confirmPassword = '';
        $this->passwordError = '';
    }

    public function updateSetting()
    {
        if (! $this->editingKey) {
            return;
        }

        // Validate based on type
        if ($this->editingType === 'password') {
            // Check if password already exists
            $storedPassword = Setting::get($this->editingKey);
            $hasExistingPassword = ! empty($storedPassword);

            // Validate password change - requires current password only if password exists
            $validationRules = [
                'newPassword' => 'required|string|min:6',
                'confirmPassword' => 'required|string|same:newPassword',
            ];

            $validationMessages = [
                'newPassword.required' => 'New password is required.',
                'newPassword.min' => 'New password must be at least 6 characters.',
                'confirmPassword.required' => 'Please confirm your new password.',
                'confirmPassword.same' => 'New password and confirmation do not match.',
            ];

            if ($hasExistingPassword) {
                $validationRules['currentPassword'] = 'required|string';
                $validationMessages['currentPassword.required'] = 'Current password is required.';
            }

            $this->validate($validationRules, $validationMessages);

            if ($hasExistingPassword) {
                // Verify current password
                if (! \Hash::check($this->currentPassword, $storedPassword)) {
                    $this->passwordError = 'Current password is incorrect. Please try again.';
                    $this->currentPassword = '';

                    return;
                }
            }

            // Clear any previous password errors if validation passes
            $this->passwordError = '';

            // Update password
            Setting::set($this->editingKey, bcrypt($this->newPassword));
            session()->flash('message', $hasExistingPassword ? $this->editingLabel.' updated successfully!' : $this->editingLabel.' set successfully!');
        } elseif ($this->editingType === 'checkbox') {
            // Convert boolean to string
            Setting::set($this->editingKey, $this->editingValue ? '1' : '0');
            session()->flash('message', $this->editingLabel.' updated successfully!');
        } elseif ($this->editingType === 'number') {
            // Validate number input
            $this->validate([
                'editingValue' => 'required|integer|min:1',
            ], [
                'editingValue.required' => 'Please enter a value for '.strtolower($this->editingLabel).'.',
                'editingValue.integer' => 'Please enter a valid whole number.',
                'editingValue.min' => 'Please enter a positive number (minimum 1).',
            ]);

            Setting::set($this->editingKey, (string) $this->editingValue);
            session()->flash('message', $this->editingLabel.' updated successfully!');
        } elseif ($this->editingType === 'time') {
            // Validate time input
            $this->validate([
                'editingValue' => 'required|regex:/^([01][0-9]|2[0-3]):[0-5][0-9]$/',
            ], [
                'editingValue.required' => 'Please enter a time for '.strtolower($this->editingLabel).'.',
                'editingValue.regex' => 'Please enter a valid time in 24-hour format (HH:MM).',
            ]);

            Setting::set($this->editingKey, $this->editingValue);
            session()->flash('message', $this->editingLabel.' updated successfully!');
        } else {
            // Validate text input
            $this->validate([
                'editingValue' => 'required|string|max:255',
            ], [
                'editingValue.required' => 'Please enter a value for '.strtolower($this->editingLabel).'.',
                'editingValue.string' => 'Please enter a valid text value.',
                'editingValue.max' => 'The value cannot exceed 255 characters.',
            ]);

            Setting::set($this->editingKey, $this->editingValue);
            session()->flash('message', $this->editingLabel.' updated successfully!');
        }

        $this->loadSettings();
        $this->closeModals();
    }

    public function getSettingCategories(): array
    {
        return [
            'general' => 'General Settings',
            'security' => 'Security',
            'notifications' => 'Notifications',
        ];
    }

    public function render()
    {
        $categories = $this->getSettingCategories();

        return view('livewire.settings.setting-management', [
            'categories' => $categories,
            'settingDefinitions' => $this->settingDefinitions,
        ])->layout('components.layouts.sidebar');
    }
}
