<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Requests\Training\StoreOrganizationStakeholderRequest;
use App\Http\Requests\Training\StoreStakeholderRequest;
use App\Models\Organization;


class OrganizationStakeholderController extends Controller
{
    public function index() {
        $org = Organization::with('stakeholders')->get();
        return response()->json($org);
    }

    public function store(StoreOrganizationStakeholderRequest $request, Organization $organization) {
        $stakeholder = $organization->stakeholders()->create([
            ...$request->validated(),
            'user_id' => $request->user()->id
        ]);
        return response()->json($stakeholder, 201);
    }
}
