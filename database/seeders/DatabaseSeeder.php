<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call the system seeder for core infrastructure
        $this->call(SystemSeeder::class);

        // Create tenants, domains, and users
        $this->call(TenantSeeder::class);

        // Optionally create additional test data
        // User::factory(10)->create();
    }
}
