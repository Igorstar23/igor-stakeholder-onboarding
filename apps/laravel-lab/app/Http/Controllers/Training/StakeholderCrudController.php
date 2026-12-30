<?php

namespace App\Http\Controllers\Training;

use App\Models\Stakeholder;
use App\Http\Controllers\Controller;
use App\Http\Requests\Training\StoreStakeholderRequest;
use App\Http\Requests\Training\UpdateStakeholderRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class StakeholderCrudController extends Controller
{
    use AuthorizesRequests;

    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Stakeholder::class);

        $query = Stakeholder::query()->with('organization')->orderedByInfluence();

        if ($request->filled('search')) $query->search($request->input('search'));
        if ($request->filled('role')) $query->forRole($request->input('role'));
        if ($request->filled('organization_id')) $query->where('organization_id', $request->input('organization_id'));
        $stakeholders = $query->paginate(10)->withQueryString();
        return response()->json($stakeholders);
    }

    /**
     * Display the specified resource.
     */
    public function show(Stakeholder $stakeholder)
    {
        $this->authorize('view', $stakeholder);

        $stakeholder->load('organization');
        return response()->json($stakeholder);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStakeholderRequest $request)
    {
        $this->authorize('create', Stakeholder::class);

        $stakeholder = $request->user()->stakeholders()->create($request->validated());
        return response()->json($stakeholder, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStakeholderRequest $request, Stakeholder $stakeholder)
    {
        $this->authorize('update', $stakeholder);

        $stakeholder->update($request->validated());
        $stakeholder->load('organization');
        return response()->json($stakeholder);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stakeholder $stakeholder)
    {
        $this->authorize('delete', $stakeholder);
        
        $stakeholder->delete();
        return response()->noContent();
    }
}
