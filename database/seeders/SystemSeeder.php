<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\AcademicModule\app\Models\ClassModel;
use Modules\CoreModule\app\Models\TenantDetail;

class SystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create all system-level roles (tenant_id = null)
        $systemRoles = [
            'super-admin',
            'admin',
            'school-admin',
            'teacher',
            'accountant',
            'student',
            'parent',
        ];

        foreach ($systemRoles as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
                'tenant_id' => null,
            ]);
        }

        // 2. Create Central Super Admin user (no tenant_id)
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@system.local'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'tenant_id' => null,
            ]
        );

        // Assign super-admin role
        $superAdmin->assignRole('super-admin');

        // 3. Create System Admin user (no tenant_id)
        $systemAdmin = User::firstOrCreate(
            ['email' => 'admin@system.local'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'tenant_id' => null,
            ]
        );

        // Assign admin role
        $systemAdmin->assignRole('admin');

        // 4. Create a Sample Tenant ('Greenwood High')
        $tenant = Tenant::firstOrCreate(
            ['id' => 'greenwood-high'],
            [
                'name' => 'Greenwood High',
                'data' => [
                    'school_name' => 'Greenwood High School',
                    'address' => '123 Education Street, City, Country',
                    'phone' => '+1234567890',
                    'email' => 'info@greenwoodhigh.edu',
                ],
            ]
        );

        // Create tenant_details record
        TenantDetail::firstOrCreate(
            ['tenant_id' => $tenant->id],
            [
                'school_name' => 'Greenwood High School',
                'email' => 'info@greenwoodhigh.edu',
                'phone' => '+1234567890',
                'address' => '123 Education Street, City, Country',
                'domain' => 'greenwood.localhost',
                'status' => 'active',
                'subscription_plan' => 'Premium',
                'subscription_expires_at' => now()->addYear(),
            ]
        );

        // Initialize tenancy for the tenant to create its database and run migrations
        tenancy()->initialize($tenant);

        // 5. Create tenant-specific roles (with tenant_id set)
        // These will be separate from system roles due to tenant_id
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
                'tenant_id' => $tenant->getKey(),
            ]);
        }

        // 6. Create a School Admin for that tenant
        $schoolAdmin = User::firstOrCreate(
            ['email' => 'admin@greenwoodhigh.edu'],
            [
                'name' => 'School Admin',
                'password' => Hash::make('password'),
                'tenant_id' => $tenant->getKey(),
            ]
        );

        $schoolAdmin->assignRole('school-admin');

        // 7. Populate global_classes (Nursery to Twelve)
        $classes = [
            ['name' => 'Nursery', 'code' => 'NUR', 'order' => 1],
            ['name' => 'LKG', 'code' => 'LKG', 'order' => 2],
            ['name' => 'UKG', 'code' => 'UKG', 'order' => 3],
            ['name' => 'Class 1', 'code' => '1', 'order' => 4],
            ['name' => 'Class 2', 'code' => '2', 'order' => 5],
            ['name' => 'Class 3', 'code' => '3', 'order' => 6],
            ['name' => 'Class 4', 'code' => '4', 'order' => 7],
            ['name' => 'Class 5', 'code' => '5', 'order' => 8],
            ['name' => 'Class 6', 'code' => '6', 'order' => 9],
            ['name' => 'Class 7', 'code' => '7', 'order' => 10],
            ['name' => 'Class 8', 'code' => '8', 'order' => 11],
            ['name' => 'Class 9', 'code' => '9', 'order' => 12],
            ['name' => 'Class 10', 'code' => '10', 'order' => 13],
            ['name' => 'Class 11', 'code' => '11', 'order' => 14],
            ['name' => 'Class 12', 'code' => '12', 'order' => 15],
        ];

        foreach ($classes as $class) {
            ClassModel::firstOrCreate(
                ['name' => $class['name'], 'tenant_id' => $tenant->getKey()],
                [
                    'code' => $class['code'],
                    'order' => $class['order'],
                    'description' => $class['name'].' standard class',
                ]
            );
        }

        // End tenancy
        tenancy()->end();
    }
}
