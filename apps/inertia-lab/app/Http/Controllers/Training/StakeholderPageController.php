<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Stakeholder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StakeholderPageController extends Controller
{
    public function index(): Response {
        $stakeholders = Stakeholder::with('organization')->orderBy('id')->get()->map(fn(Stakeholder $stakeholder) => [
            'id' => $stakeholder->id,
            'name' => $stakeholder->name,
            'role' => $stakeholder->role,
            'influence' => $stakeholder->influence,
            'organization' => $stakeholder->organization->name
        ]);

        return Inertia::render('training/stakeholders/index', [
            'stakeholders' =>$stakeholders
        ]);
    }

    public function show(Stakeholder $stakeholder): Response {
        $stakeholder->load('organization');
        
        return Inertia::render('/training/stakeholders/show', [
            'stakeholders' => [
                'id' => $stakeholder->id,
                'name' => $stakeholder->name,
                'email' => $stakeholder->email,
                'role' => $stakeholder->role,
                'influence' => $stakeholder->influence,
                'active' => $stakeholder->active,
                'notes' => $stakeholder->note,
                'organization' => $stakeholder->organization->name
            ]
        ]);
    }
}
