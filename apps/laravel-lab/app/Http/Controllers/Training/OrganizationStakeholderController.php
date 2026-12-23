<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Requests\Training\StoreStakeholderRequest;
use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationStakeholderController extends Controller
{
    public function index() {
        $org = Organization::with('stakeholders')->get();
        return response()->json($org);
    }

    public function store(StoreStakeholderRequest $request, Organization $organization) {
        $stakeholder = $organization->stakeholders()->create(
            $request->validated()
        );
        return response()->json($stakeholder, 201);
    }
}
