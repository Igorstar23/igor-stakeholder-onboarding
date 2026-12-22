<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Stakeholder;
use Illuminate\Http\Request;

class StakeholderQueryController extends Controller
{
    public function query(Request $request) {
        $query = Stakeholder::query();

        $active = $request->query('active') !== null? 
            filter_var($request->query('active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
            : null;
        $role = $request->query('role');
        $search = $request->query('search');

        if ($active !== null) $query->active($active);
        if ($role !== null) $query->forRole($role);
        if ($search !== null && trim($search) !== '') $query->search($search);
        $query->orderedByInfluence();
        $stakeholders = $query->get();     
        return response()->json($stakeholders);
    }
}
