<?php

use App\Models\Organization;
use App\Models\Stakeholder;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

test('guest cannot use stakeholders pages', function () {
    $stakeholder = Stakeholder::factory()->create();

    $this->get(route('training.stakeholders.index'))->assertRedirect(route('login'));
    $this->get(route('training.stakeholders.show', $stakeholder))->assertRedirect(route('login'));
});

test('auth user can view stakeholders index', function() {
    $user = User::factory()->create();
    $org = Organization::factory()->create();
    Stakeholder::factory(3)->for($org)->for($user)->create();

    $this->actingAs($user)->get(route('training.stakeholders.index'))->assertOk()->assertInertia(fn(AssertableInertia $page) 
        => $page->component('training/stakeholders/index')
        ->has('stakeholders', 3)->has('stakeholders.0', fn (AssertableInertia $stakeholder) => $stakeholder
            ->has('name')
            ->has('role')
            ->has('influence')
            ->has('organization')
            ->etc()
        )
    );
});

test('auth user can view an existing stakeholder', function () {
    $user = User::factory()->create();
    $stakeholder = Stakeholder::factory()
        ->for($user)
        ->create();

    $this->actingAs($user)->get(route('training.stakeholders.show', $stakeholder))->assertOk()->assertInertia(fn (AssertableInertia $page) 
        => $page
        ->component('training/stakeholders/show')
        ->has('stakeholder', fn (AssertableInertia $data) => $data
            ->where('id', $stakeholder->id)
            ->where('name', $stakeholder->name)
            ->where('email', $stakeholder->email)
            ->where('role', $stakeholder->role)
            ->where('influence', $stakeholder->influence)
            ->has('organization')
            ->etc()
        )
    );
});

test('missing stakeholder returns 404', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('training.stakeholders.show', 9999))
        ->assertNotFound();
});