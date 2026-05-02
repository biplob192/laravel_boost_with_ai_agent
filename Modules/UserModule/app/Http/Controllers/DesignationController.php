<?php

namespace Modules\UserModule\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Modules\UserModule\app\Http\Requests\DesignationRequest;
use Modules\UserModule\app\Models\Designation;

class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // Authorization check - will be handled by policy
        // Gate::authorize('viewAny', Designation::class);

        $designations = Designation::where('tenant_id', tenant('id'))
            ->orderBy('order')
            ->orderBy('title')
            ->paginate(20);

        return view('usermodule::designations.index', compact('designations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // Gate::authorize('create', Designation::class);

        return view('usermodule::designations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DesignationRequest $request): RedirectResponse
    {
        // Gate::authorize('create', Designation::class);

        $designation = Designation::create([
            'tenant_id' => tenant('id'),
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'order' => $request->validated('order', 0),
            'is_active' => $request->validated('is_active', true),
        ]);

        return redirect()
            ->route('designations.index')
            ->with('success', "Designation '{$designation->title}' created successfully.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Designation $designation): View
    {
        // Gate::authorize('view', $designation);
        $this->ensureTenantScope($designation);

        return view('usermodule::designations.show', compact('designation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Designation $designation): View
    {
        // Gate::authorize('update', $designation);
        $this->ensureTenantScope($designation);

        return view('usermodule::designations.edit', compact('designation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DesignationRequest $request, Designation $designation): RedirectResponse
    {
        // Gate::authorize('update', $designation);
        $this->ensureTenantScope($designation);

        $designation->update($request->validated());

        return redirect()
            ->route('designations.index')
            ->with('success', "Designation '{$designation->title}' updated successfully.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Designation $designation): RedirectResponse
    {
        // Gate::authorize('delete', $designation);
        $this->ensureTenantScope($designation);

        // Check if designation is being used by any teacher
        if ($designation->teachers()->exists()) {
            return redirect()
                ->route('designations.index')
                ->with('error', "Cannot delete designation '{$designation->title}' because it is assigned to teachers.");
        }

        $designation->delete();

        return redirect()
            ->route('designations.index')
            ->with('success', "Designation '{$designation->title}' deleted successfully.");
    }

    /**
     * Ensure the model belongs to the current tenant.
     */
    private function ensureTenantScope(Designation $designation): void
    {
        if ($designation->tenant_id !== tenant('id')) {
            abort(404);
        }
    }
}
