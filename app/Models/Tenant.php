<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\CoreModule\app\Models\TenantDetail;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    /**
     * Get the tenant detail associated with the tenant.
     */
    public function detail(): HasOne
    {
        return $this->hasOne(TenantDetail::class, 'tenant_id', 'id');
    }
}
