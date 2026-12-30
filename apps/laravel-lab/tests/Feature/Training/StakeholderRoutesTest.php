<?php

use App\Models\User;
use App\Models\Stakeholder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class)->beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('stakeholders endpoint returns all records', function () {
    $response = $this->get('/training/stakeholders');

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'data' => [
            '*' => ['id', 'name', 'role']
        ]
    ]);
});

test('stakeholders show returns records with specific id', function () {
    $stakeholder = Stakeholder::factory()->create();

    $response = $this->get('/training/stakeholders/' . $stakeholder->id);

    $response->assertStatus(200);
    $response->assertJson([
        'id' => $stakeholder->id,
        'name' => $stakeholder->name,
        'role' => $stakeholder->role,
    ]);
});

test('stakeholders show returns 404 for none exist id', function () {
    $response = $this->get('/training/stakeholders/999');

    $response->assertStatus(404);
});

test('stakeholders show returns 404 for invalid format id', function () {
    $response = $this->get('/training/stakeholders/abc');

    $response->assertStatus(404);
});

test('stakeholders named route generation gives correct urls', function () {
    
    expect(route('stakeholders.index'))
        ->toBe(url('/training/stakeholders'));
    expect(route('stakeholders.show', ['stakeholder'=>1]))
        ->toBe(url('/training/stakeholders/1'));
});