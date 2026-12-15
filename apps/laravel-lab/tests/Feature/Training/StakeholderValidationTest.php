<?php

// Post tests
test('stakeholders create validate', function () {
    $this->postJson('/training/stakeholders/validate', [
        'name' => 'Jhon Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 4,
        'notes' => 'backend developer'
    ]) 
    ->assertOk()
    ->assertJsonPath('data.name', 'Jhon Smith');
});

//name
test('stakeholders create name required', function() {
    $this->postJson('/training/stakeholders/validate', [
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 1,
        'notes' => 'backend developer'
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors('name');
});
test('stakeholders create name must not exceed 100 characters', function () {
    $this->postJson('/training/stakeholders/validate', [
        'name' => str_repeat('a', 101),
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 1,
        'notes' => 'backend developer',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('name');
});

//email
test('stakeholders create email required', function() {
    $this->postJson('/training/stakeholders/validate', [
        'name' => 'Jhon2 Smith',
        'role' => 'backend',
        'influence' => 1,
        'notes' => 'backend developer'
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors('email');
});
test('stakeholders create email validation', function() {
    $this->postJson('/training/stakeholders/validate', [
        'name' => 'Jhon2 Smith',
        'email' => 'badmail.com',
        'role' => 'backend',
        'influence' => 1,
        'notes' => 'backend developer'
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors('email');
});

//role
test('stakeholders create role required', function () {
    $this->postJson('/training/stakeholders/validate', [
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'influence' => 1,
        'notes' => 'backend developer'
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('role');
});
test('stakeholders create role validation', function () {
    $this->postJson('/training/stakeholders/validate', [
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'role' => 'none',
        'influence' => 1,
        'notes' => 'backend developer'
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('role');
});

//influence
test('stakeholders create influence validation below limit', function() {
     $this->postJson('/training/stakeholders/validate', [
        'name' => 'Jhon Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 0,
        'notes' => 'backend developer'
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors('influence');
});
test('stakeholders create influence validation over limit', function() {
     $this->postJson('/training/stakeholders/validate', [
        'name' => 'Jhon Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 6,
        'notes' => 'backend developer'
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors('influence');
});

//notes
test('stakeholders create notes must not exceed 1000 characters', function () {
    $this->postJson('/training/stakeholders/validate', [
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 1,
        'notes' => str_repeat('a', 1001),
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('notes');
});
test('stakeholders create notes can be null', function () {
    $this->postJson('/training/stakeholders/validate', [
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 1,
        'notes' => null,
    ])
        ->assertOk()
        ->assertJsonPath('data.notes', null);
});

// Put tests
test('stakeholders update validate', function() {
    $this->putJson('/training/stakeholders/1/validate', [
        'name' => 'Jhon2 Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 4,
        'notes' => 'backend developer'
    ])
    ->assertOk()
    ->assertJsonPath('data.name', 'Jhon2 Smith');
});

//name
test('stakeholders update name required', function() {
    $this->putJson('/training/stakeholders/1/validate', [
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 1,
        'notes' => 'backend developer'
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors('name');
});
test('stakeholders update name must not exceed 100 characters', function () {
    $this->putJson('/training/stakeholders/1/validate', [
        'name' => str_repeat('a', 101),
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 1,
        'notes' => 'backend developer',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('name');
});

// email
test('stakeholders update email required', function() {
    $this->putJson('/training/stakeholders/1/validate', [
        'name' => 'Jhon2 Smith',
        'role' => 'backend',
        'influence' => 1,
        'notes' => 'backend developer'
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors('email');
});
test('stakeholders update email validation', function() {
    $this->putJson('/training/stakeholders/1/validate', [
        'name' => 'Jhon2 Smith',
        'email' => 'badmail.com',
        'role' => 'backend',
        'influence' => 1,
        'notes' => 'backend developer'
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors('email');
});

//role
test('stakeholders update role required', function () {
    $this->putJson('/training/stakeholders/1/validate', [
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'influence' => 1,
        'notes' => 'backend developer'
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('role');
});
test('stakeholders update role validation', function () {
    $this->putJson('/training/stakeholders/1/validate', [
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'role' => 'none',
        'influence' => 1,
        'notes' => 'backend developer'
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('role');
});

//influence
test('stakeholders update influence validation below limit', function() {
     $this->putJson('/training/stakeholders/1/validate', [
        'name' => 'Jhon2 Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 0,
        'notes' => 'backend developer'
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors('influence');
});
test('stakeholders update influence validation over limit', function() {
     $this->putJson('/training/stakeholders/1/validate', [
        'name' => 'Jhon2 Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 6,
        'notes' => 'backend developer'
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors('influence');
});

//notes
test('stakeholders update notes must not exceed 1000 characters', function () {
    $this->putJson('/training/stakeholders/1/validate', [
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 1,
        'notes' => str_repeat('a', 1001),
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('notes');
});
test('stakeholders update notes can be null', function () {
    $this->putJson('/training/stakeholders/1/validate', [
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 1,
        'notes' => null,
    ])
        ->assertOk()
        ->assertJsonPath('data.notes', null);
});