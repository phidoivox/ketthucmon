<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'id' => 1,
            'baotri' => 0,
            'site_name' => 'TOTA',
            'site_author' => 'TEAM',
            'site_brand' => 'TOTA',
            'site_email_contact' => 'admin@example.com',
            'site_phone' => '0123456789',
            'site_address' => 'Default Address',
            'site_des' => 'Site Description',
            'site_key' => 'Keywords',
            'site_logo' => 'logo.png',
            'site_favicon' => 'favicon.ico',
            'site_icon' => 'icon.png',
        ]);
    }
}
