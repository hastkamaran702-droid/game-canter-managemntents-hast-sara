<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Set default revenue password if not exists
        if (! Setting::where('key', 'revenue_password')->exists()) {
            Setting::set('revenue_password', Hash::make('admin123'));
        }

        // Set default password unlock duration (60 minutes)
        if (! Setting::where('key', 'password_unlock_duration_minutes')->exists()) {
            Setting::set('password_unlock_duration_minutes', '60');
        }
    }
}
