<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@canobsglobaltravel.com')],
            [
                'name' => 'Canobs Administrator',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe123!')),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $settings = [
            ['key' => 'site_phone', 'value' => '', 'group' => 'contact'],
            ['key' => 'site_whatsapp', 'value' => '', 'group' => 'contact'],
            ['key' => 'site_email', 'value' => '', 'group' => 'contact'],
            ['key' => 'site_address', 'value' => '', 'group' => 'contact'],
            ['key' => 'site_business_hours', 'value' => '', 'group' => 'contact'],
            ['key' => 'social_facebook', 'value' => '', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => '', 'group' => 'social'],
            ['key' => 'social_linkedin', 'value' => '', 'group' => 'social'],
            ['key' => 'social_tiktok', 'value' => '', 'group' => 'social'],
            ['key' => 'social_youtube', 'value' => '', 'group' => 'social'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'group' => $setting['group']]
            );
        }
    }
}
