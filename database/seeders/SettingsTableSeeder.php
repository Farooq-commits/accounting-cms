<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 

class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['name' => 'new_task_alert', 'enabled' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'task_over_time_alert', 'enabled' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'tax_lead_customer_alert', 'enabled' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'tax_lead_admin_alert', 'enabled' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'leadInfo_alert', 'enabled' => true, 'created_at' => now(), 'updated_at' => now()],


            // Add more settings as needed
        ];

        DB::table('settings')->insert($settings);
    }
}
