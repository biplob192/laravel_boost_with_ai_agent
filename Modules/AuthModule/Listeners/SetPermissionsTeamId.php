<?php

namespace Modules\AuthModule\Listeners;

use Spatie\Permission\PermissionRegistrar;
use Stancl\Tenancy\Events\TenancyInitialized;

class SetPermissionsTeamId
{
    /**
     * Handle the event.
     */
    public function handle(TenancyInitialized $event): void
    {
        // The tenant is already set in the tenancy container
        $tenantId = tenant('id');

        if ($tenantId) {
            // Set the permissions team ID for spatie/laravel-permission
            app(PermissionRegistrar::class)->setPermissionsTeamId($tenantId);
        }
    }
}
