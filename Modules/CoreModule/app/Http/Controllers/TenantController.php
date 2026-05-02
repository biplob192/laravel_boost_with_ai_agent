<?php

namespace Modules\CoreModule\app\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\CoreModule\app\Models\TenantDetail;
use Stancl\Tenancy\Database\Models\Domain;

class TenantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');
        $status = $request->input('status');
        $subscriptionPlan = $request->input('subscription_plan');
        $createdFrom = $request->input('created_from');
        $createdTo = $request->input('created_to');
        $hasDomain = $request->input('has_domain');
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');

        // Start query
        $query = TenantDetail::with('tenant');

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('tenant_id', 'like', "%{$search}%")
                    ->orWhere('school_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('domain', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if ($status) {
            $query->where('status', $status);
        }

        // Apply subscription plan filter
        if ($subscriptionPlan) {
            $query->where('subscription_plan', $subscriptionPlan);
        }

        // Apply date range filter
        if ($createdFrom) {
            $query->whereDate('created_at', '>=', $createdFrom);
        }
        if ($createdTo) {
            $query->whereDate('created_at', '<=', $createdTo);
        }

        // Apply domain status filter
        if ($hasDomain !== null && $hasDomain !== '') {
            if ($hasDomain == '1') {
                $query->whereNotNull('domain')->where('domain', '!=', '');
            } else {
                $query->where(function ($q) {
                    $q->whereNull('domain')->orWhere('domain', '');
                });
            }
        }

        // Apply sorting
        $validSortColumns = ['created_at', 'school_name', 'tenant_id', 'status'];
        $sortBy = in_array($sortBy, $validSortColumns) ? $sortBy : 'created_at';
        $sortOrder = in_array($sortOrder, ['asc', 'desc']) ? $sortOrder : 'desc';

        $query->orderBy($sortBy, $sortOrder);

        // Get paginated results with query string preservation
        $tenantDetails = $query->paginate($perPage)->withQueryString();

        return view('coremodule::tenants.index', compact('tenantDetails', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('coremodule::tenants.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|string|max:255|unique:tenants,id|regex:/^[a-z0-9\-]+$/',
            'school_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'domain' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,suspended',
            'subscription_plan' => 'nullable|string|max:100',
            'subscription_expires_at' => 'nullable|date',
        ]);

        // Create Tenant record
        $tenant = Tenant::create([
            'id' => $validated['tenant_id'],
            'data' => ['name' => $validated['school_name']],
        ]);

        // Create domain record for multi-tenancy
        $domainValue = $validated['domain'] ?? $validated['tenant_id'].'.localhost';
        Domain::create([
            'domain' => $domainValue,
            'tenant_id' => $validated['tenant_id'],
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('tenant-logos', 'public');
            $validated['logo'] = $path;
        }

        // Create TenantDetail record
        TenantDetail::create($validated);

        return redirect()->route('tenants.index')
            ->with('success', 'Tenant, domain, and tenant details created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TenantDetail $tenant)
    {
        return view('coremodule::tenants.show', compact('tenant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TenantDetail $tenant)
    {
        return view('coremodule::tenants.edit', compact('tenant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TenantDetail $tenant)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|string|max:255|exists:tenants,id',
            'school_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'domain' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,suspended',
            'subscription_plan' => 'nullable|string|max:100',
            'subscription_expires_at' => 'nullable|date',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($tenant->logo && Storage::disk('public')->exists($tenant->logo)) {
                Storage::disk('public')->delete($tenant->logo);
            }

            $path = $request->file('logo')->store('tenant-logos', 'public');
            $validated['logo'] = $path;
        } else {
            // Keep existing logo if not uploading new one
            unset($validated['logo']);
        }

        $tenant->update($validated);

        // Update Tenant record's data if school_name changed
        $tenantModel = Tenant::find($validated['tenant_id']);
        if ($tenantModel && isset($validated['school_name'])) {
            $tenantModel->update([
                'data' => array_merge((array) $tenantModel->data, ['name' => $validated['school_name']]),
            ]);
        }

        // Update or create domain record
        $domainValue = $validated['domain'] ?? $validated['tenant_id'].'.localhost';
        $domain = Domain::where('tenant_id', $validated['tenant_id'])->first();

        if ($domain) {
            // Update existing domain
            $domain->update(['domain' => $domainValue]);
        } else {
            // Create new domain if doesn't exist
            Domain::create([
                'domain' => $domainValue,
                'tenant_id' => $validated['tenant_id'],
            ]);
        }

        return redirect()->route('tenants.index')
            ->with('success', 'Tenant details and domain updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TenantDetail $tenant)
    {
        // Delete logo file if exists
        if ($tenant->logo && Storage::disk('public')->exists($tenant->logo)) {
            Storage::disk('public')->delete($tenant->logo);
        }

        $tenantId = $tenant->tenant_id;

        // Delete TenantDetail record
        $tenant->delete();

        // Delete Domain record
        Domain::where('tenant_id', $tenantId)->delete();

        // Delete Tenant record
        Tenant::where('id', $tenantId)->delete();

        return redirect()->route('tenants.index')
            ->with('success', 'Tenant, domain, and tenant details deleted successfully.');
    }
}
