<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\CoreModule\app\Models\TenantDetail;
use Stancl\Tenancy\Database\Models\Domain;

class TenantSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Set the total number of tenants to create
        $totalTenant = 100;

        // Available subscription plans
        $plans = ['Free', 'Premium', 'Enterprise'];

        // Available statuses
        $statuses = ['active', 'inactive', 'suspended'];

        // School types for generating school names
        $schoolTypes = ['High School', 'Academy', 'College', 'Institute', 'School', 'University', 'Campus'];

        // City names for addresses
        $cities = ['New York', 'Los Angeles', 'Chicago', 'Houston', 'Phoenix', 'Philadelphia', 'San Antonio', 'San Diego', 'Dallas', 'San Jose'];

        for ($i = 1; $i <= $totalTenant; $i++) {
            // Generate tenant ID and name
            $tenantId = 'tenant-'.$i;
            $tenantName = fake()->company().' '.fake()->randomElement($schoolTypes);

            // Clean name for domain generation
            $cleanName = strtolower(preg_replace('/[^a-zA-Z0-9]/', '-', $tenantName));
            $domain = $cleanName.'.localhost';

            // Select random plan and status
            $plan = fake()->randomElement($plans);
            $status = fake()->randomElement($statuses);

            // Generate tenant data with only 3 params as requested
            $tenantData = [
                'id' => $tenantId,
                'name' => $tenantName,
                'plan' => $plan,
            ];

            // Create tenant with minimal data
            $tenant = Tenant::firstOrCreate(
                ['id' => $tenantData['id']],
                [
                    'name' => $tenantData['name'],
                    'data' => [
                        'school_name' => $tenantData['name'],
                        'address' => fake()->streetAddress().', '.fake()->randomElement($cities),
                        'phone' => fake()->phoneNumber(),
                        'email' => 'info@'.str_replace(' ', '', strtolower($tenantData['name'])).'.edu',
                    ],
                ]
            );

            // Create domain
            Domain::firstOrCreate(
                ['domain' => $domain],
                [
                    'tenant_id' => $tenant->id,
                ]
            );

            // Generate subscription expiration date based on plan
            $subscriptionExpiresAt = match ($plan) {
                'Free' => now()->addMonths(1),
                'Premium' => now()->addYear(),
                'Enterprise' => now()->addYears(2),
                default => now()->addMonths(6),
            };

            // Create tenant_details record with generated data
            TenantDetail::firstOrCreate(
                ['tenant_id' => $tenant->id],
                [
                    'school_name' => $tenantName,
                    'email' => 'info@'.str_replace(' ', '', strtolower($tenantName)).'.edu',
                    'phone' => fake()->phoneNumber(),
                    'address' => fake()->streetAddress().', '.fake()->randomElement($cities),
                    'domain' => $domain,
                    'status' => $status,
                    'subscription_plan' => $plan,
                    'subscription_expires_at' => $subscriptionExpiresAt,
                ]
            );

            // Initialize tenancy to create tenant database and run migrations
            tenancy()->initialize($tenant);

            // Create all tenant-specific roles
            $tenantRoles = [
                'school-admin',
                'teacher',
                'accountant',
                'student',
                'parent',
            ];

            foreach ($tenantRoles as $roleName) {
                Role::firstOrCreate([
                    'name' => $roleName,
                    'guard_name' => 'web',
                    'tenant_id' => $tenant->id,
                ]);
            }

            // Create users for this tenant (2-5 random users)
            $userCount = fake()->numberBetween(2, 5);
            $userRoles = ['school-admin', 'teacher', 'student', 'parent', 'accountant'];

            for ($j = 1; $j <= $userCount; $j++) {
                $firstName = fake()->firstName();
                $lastName = fake()->lastName();
                $userName = $firstName.' '.$lastName;
                $userEmail = strtolower($firstName.'.'.$lastName.'@'.str_replace(' ', '', strtolower($tenantName)).'.edu');
                $userRole = fake()->randomElement($userRoles);

                $user = User::firstOrCreate(
                    ['email' => $userEmail],
                    [
                        'name' => $userName,
                        'password' => Hash::make('password'),
                        'tenant_id' => $tenant->id,
                    ]
                );

                // Assign role
                $user->assignRole($userRole);
            }

            // End tenancy
            tenancy()->end();

            // Progress indicator for large seed counts
            if ($i % 10 === 0) {
                $this->command?->info("Created {$i}/{$totalTenant} tenants...");
            }
        }

        $this->command?->info("Successfully created {$totalTenant} tenants with tenant_details records.");
    }
}
