<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AppSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name'          => 'Test User',
                'password'      => Hash::make('password'),
                'currency'      => 'USD',
                'timezone'      => 'Europe/Kyiv',
                'reminder_days' => 3,
            ]
        );

        $categories = [
            ['name' => 'Streaming', 'color' => '#E53935'],
            ['name' => 'SaaS',      'color' => '#1E88E5'],
            ['name' => 'Mobile',    'color' => '#43A047'],
        ];

        $created = collect($categories)->map(fn ($c) => Category::firstOrCreate(
            ['user_id' => $user->id, 'name' => $c['name']],
            ['color' => $c['color']]
        ));

        [$streaming, $saas, $mobile] = $created->values();

        $subs = [
            ['name' => 'Netflix',    'price' => 15.99, 'billing_period' => 'monthly', 'next_billing_date' => Carbon::today()->addDays(5),  'category_id' => $streaming->id],
            ['name' => 'Spotify',    'price' => 9.99,  'billing_period' => 'monthly', 'next_billing_date' => Carbon::today()->addDays(12), 'category_id' => $streaming->id],
            ['name' => 'YouTube',    'price' => 13.99, 'billing_period' => 'monthly', 'next_billing_date' => Carbon::today()->addDays(2),  'category_id' => $streaming->id],
            ['name' => 'GitHub Pro', 'price' => 4.00,  'billing_period' => 'monthly', 'next_billing_date' => Carbon::today()->addDays(20), 'category_id' => $saas->id],
            ['name' => 'Figma',      'price' => 12.00, 'billing_period' => 'monthly', 'next_billing_date' => Carbon::today()->addDays(8),  'category_id' => $saas->id],
            ['name' => 'Notion',     'price' => 96.00, 'billing_period' => 'yearly',  'next_billing_date' => Carbon::today()->addMonths(6), 'category_id' => $saas->id],
            ['name' => 'App Store',  'price' => 2.99,  'billing_period' => 'monthly', 'next_billing_date' => Carbon::today()->addDays(1),  'category_id' => $mobile->id],
            ['name' => 'Google One', 'price' => 29.99, 'billing_period' => 'yearly',  'next_billing_date' => Carbon::today()->addMonths(3), 'category_id' => $mobile->id],
        ];

        foreach ($subs as $sub) {
            Subscription::firstOrCreate(
                ['user_id' => $user->id, 'name' => $sub['name']],
                array_merge($sub, ['user_id' => $user->id, 'status' => 'active'])
            );
        }
    }
}
