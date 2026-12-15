<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'superadmin@campusdesk.local'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => UserRole::SuperAdmin,
                'preferred_language' => 'km',
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'admin@campusdesk.local'],
            [
                'name' => 'Campus Admin',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'preferred_language' => 'km',
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'staff@campusdesk.local'],
            [
                'name' => 'Maintenance Staff',
                'password' => Hash::make('password'),
                'role' => UserRole::Staff,
                'preferred_language' => 'km',
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'student@campusdesk.local'],
            [
                'name' => 'Demo Student',
                'password' => Hash::make('password'),
                'role' => UserRole::Student,
                'preferred_language' => 'km',
                'is_active' => true,
            ]
        );

        $categories = [
            ['slug' => 'electrical', 'name_en' => 'Electrical', 'name_km' => 'អគ្គិសនី', 'sort_order' => 1],
            ['slug' => 'plumbing', 'name_en' => 'Plumbing', 'name_km' => 'ប្រព័ន្ធទឹក', 'sort_order' => 2],
            ['slug' => 'furniture', 'name_en' => 'Furniture', 'name_km' => 'គ្រឿងសង្ហារឹម', 'sort_order' => 3],
            ['slug' => 'cleaning', 'name_en' => 'Cleaning', 'name_km' => 'អនាម័យ', 'sort_order' => 4],
            ['slug' => 'equipment', 'name_en' => 'Equipment Maintenance', 'name_km' => 'ថែទាំបរិក្ខា', 'sort_order' => 5],
            ['slug' => 'other', 'name_en' => 'Other', 'name_km' => 'ផ្សេងៗ', 'sort_order' => 99],
        ];

        foreach ($categories as $cat) {
            Category::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, [
                    'description_en' => $cat['name_en'].' related campus issues',
                    'description_km' => 'បញ្ហាទាក់ទង '.$cat['name_km'],
                    'is_active' => true,
                ])
            );
        }

        SystemSetting::setValue('app_name', 'CampusDesk');
        SystemSetting::setValue('ticket_overdue_days', '7');
    }
}
