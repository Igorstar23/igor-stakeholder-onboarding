<?php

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
    $response = $this->get('/training/stakeholders/1');

    $response->assertStatus(200);
    $response->assertExactJson([
        'data' => [
            'id' => 1, 
            'name' => 'Jhon', 
            'role' => 'backend'
        ]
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
    
    expect(route('training.stakeholders.index'))
        ->toBe(url('/training/stakeholders'));
    expect(route('training.stakeholders.show', ['stakeholder'=>1]))
        ->toBe(url('/training/stakeholders/1'));
});