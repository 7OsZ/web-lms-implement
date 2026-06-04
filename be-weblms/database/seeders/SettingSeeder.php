<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::insert([
            ['key' => 'max_borrow_limit', 'value' => '3'],
            ['key' => 'borrow_duration_days', 'value' => '7'],
            ['key' => 'fine_per_day', 'value' => '1000'],
        ]);
    }
}
