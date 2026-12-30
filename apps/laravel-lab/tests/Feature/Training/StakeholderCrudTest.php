<?php

use App\Models\User;
use App\Models\Organization;
use App\Models\Stakeholder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class)->beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('stakeholders get list', function () {
    $org = Organization::factory()->create();

    Stakeholder::factory()->count(3)->create([
        'organization_id' => $org->id,
    ]);

    $response = $this->getJson('/training/stakeholders');

    $response->assertOk()->assertJsonCount(3, 'data');
});

test('stakeholders index pagination', function () {
    $org = Organization::factory()->create();

    Stakeholder::factory()->count(12)->create([
        'organization_id' => $org->id,
    ]);

    $response = $this->getJson('/training/stakeholders');

    $response->assertOk()->assertJsonCount(10, 'data')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('per_page', 10)
        ->assertJsonPath('last_page', 2)
        ->assertJsonPath('total', 12);
});

test('stakeholders index pagination second page', function () {
    $org = Organization::factory()->create();

    Stakeholder::factory()->count(12)->create([
        'organization_id' => $org->id,
    ]);

    $response = $this->getJson('/training/stakeholders?page=2');

    $response->assertOk()->assertJsonCount(2, 'data')
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('total', 12);
});

test('stakeholders search by name', function () {
    $org = Organization::factory()->create();

    Stakeholder::factory()->create([
        'organization_id' => $org->id,
        'name' => 'John Smith',
        'email' => 'john@example.com',
    ]);
    Stakeholder::factory()->create([
        'organization_id' => $org->id,
        'name' => 'Anna Brown',
        'email' => 'anna@example.com',
    ]);

    $response = $this->getJson('/training/stakeholders?search=John');

    $response ->assertOk()->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'John Smith');
});

test('stakeholders search by email', function () {
    $org = Organization::factory()->create();

    Stakeholder::factory()->create([
        'organization_id' => $org->id,
        'email' => 'john@gmail.com',
    ]);
    Stakeholder::factory()->create([
        'organization_id' => $org->id,
        'email' => 'anna@gmail.com',
    ]);

    $response = $this->getJson('/training/stakeholders?search=john@gmail.com');

    $response->assertOk()->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.email', 'john@gmail.com');
});

test('stakeholders search returns empty list', function () {
    $org = Organization::factory()->create();

    Stakeholder::factory()->create([
        'organization_id' => $org->id,
        'name' => 'John Smith',
    ]);

    $response = $this->getJson('/training/stakeholders?search=Unknown');

    $response->assertOk()->assertJsonCount(0, 'data');
});

test('stakeholders role filter', function () {
    $org = Organization::factory()->create();

    Stakeholder::factory()->create([
        'organization_id' => $org->id,
        'role' => 'frontend',
    ]);
    Stakeholder::factory()->create([
        'organization_id' => $org->id,
        'role' => 'backend',
    ]);
    Stakeholder::factory()->create([
        'organization_id' => $org->id,
        'role' => 'fullstack',
    ]);

    $response = $this->getJson('/training/stakeholders?role=backend');

    $response->assertOk()->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.role', 'backend');
});

test('stakeholders role filter returns empty list', function () {
    $org = Organization::factory()->create();

    Stakeholder::factory()->create([
        'organization_id' => $org->id,
        'role' => 'frontend',
    ]);

    $response = $this->getJson('/training/stakeholders?role=backend');

    $response->assertOk()->assertJsonCount(0, 'data');
});

test('stakeholders organization filter', function () {
    $firstOrg = Organization::factory()->create();
    $secondOrg = Organization::factory()->create();

    Stakeholder::factory()->count(2)->create([
        'organization_id' => $firstOrg->id,
    ]);
    Stakeholder::factory()->count(3)->create([
        'organization_id' => $secondOrg->id,
    ]);

    $response = $this->getJson('/training/stakeholders?organization_id=' . $firstOrg->id);

    $response->assertOk()->assertJsonCount(2, 'data')->assertJsonPath(
            'data.0.organization_id',
            $firstOrg->id
    );
});

test('stakeholders organization filter returns empty list', function () {
    $org = Organization::factory()->create();

    $response = $this->getJson('/training/stakeholders?organization_id=9999' . $org->id);

    $response->assertOk()->assertJsonCount(0, 'data');
});

test('stakeholders filtered by search role and organization', function () {
    $firstOrg = Organization::factory()->create();
    $secondOrg = Organization::factory()->create();

    Stakeholder::factory()->create([
        'organization_id' => $firstOrg->id,
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
    ]);
    Stakeholder::factory()->create([
        'organization_id' => $firstOrg->id,
        'name' => 'John Brown',
        'email' => 'john2@example.com',
        'role' => 'frontend',
    ]);
    Stakeholder::factory()->create([
        'organization_id' => $secondOrg->id,
        'name' => 'John Wilson',
        'email' => 'john3@example.com',
        'role' => 'backend',
    ]);
    Stakeholder::factory()->create([
        'organization_id' => $firstOrg->id,
        'name' => 'Anna Brown',
        'email' => 'anna@example.com',
        'role' => 'backend',
    ]);

    $response = $this->getJson('/training/stakeholders?search=John&role=backend&organization_id='.$firstOrg->id);

    $response->assertOk()->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'John Smith')
        ->assertJsonPath('data.0.role', 'backend')
        ->assertJsonPath('data.0.organization_id', $firstOrg->id);
});

test('stakeholders pagination links save applied filters', function () {
    $org = Organization::factory()->create();

    Stakeholder::factory()->count(12)->create([
        'organization_id' => $org->id,
        'role' => 'backend',
    ]);

    $response = $this->getJson('/training/stakeholders?role=backend&organization_id=' . $org->id);

    $response->assertOk()->assertJsonCount(10, 'data');
    $nextPageUrl = $response->json('next_page_url');

    expect($nextPageUrl)->toContain('role=backend')
        ->and($nextPageUrl)->toContain('organization_id=' . $org->id)
        ->and($nextPageUrl)->toContain('page=2');
});

test('stakeholder store valid', function () {
    $org = Organization::factory()->create();

    $data = [
        'organization_id' => $org->id,
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 4,
        'notes' => 'Test stakeholder',
    ];

    $response = $this->postJson('/training/stakeholders', $data);

    $response->assertCreated()
        ->assertJsonPath('name', 'John Smith')
        ->assertJsonPath('email', 'john@example.com')
        ->assertJsonPath('role', 'backend')
        ->assertJsonPath('organization_id', $org->id);

    $this->assertDatabaseHas('stakeholders', [
        'email' => 'john@example.com',
        'organization_id' => $org->id,
    ]);
});

test('stakeholder store invalid', function () {
    $response = $this->postJson('/training/stakeholders', [
        'organization_id' => 999999,
        'name' => '',
        'email' => 'invalid-email',
        'role' => 'unknown',
        'influence' => 10,
    ]);

    $response->assertUnprocessable()->assertJsonValidationErrors([
        'organization_id',
        'name',
        'email',
        'role',
        'influence',
    ]);
});

test('stakeholder show ', function () {
    $org = Organization::factory()->create([
        'name' => 'EPAM',
    ]);

    $stakeholder = Stakeholder::factory()->create([
        'organization_id' => $org->id,
        'name' => 'John Smith',
        'role' => 'backend',
    ]);

    $response = $this->getJson("/training/stakeholders/{$stakeholder->id}");

    $response->assertOk()
        ->assertJsonPath('id', $stakeholder->id)
        ->assertJsonPath('name', 'John Smith')
        ->assertJsonPath('role', 'backend')
        ->assertJsonPath('organization.id', $org->id)
        ->assertJsonPath('organization.name', 'EPAM');
});

test('stakeholder show invalid id', function () {
    $response = $this->getJson('/training/stakeholders/999999');

    $response->assertNotFound();
});

test('stakeholder update', function () {
    $org = Organization::factory()->create();

    $stakeholder = Stakeholder::factory()->for($org)->for(auth()->user())->create([
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'role' => 'frontend',
            'influence' => 2,
    ]);

    $data = [
        'organization_id' => $org->id,
        'name' => 'John Updated',
        'email' => 'john.updated@example.com',
        'role' => 'backend',
        'influence' => 5,
        'notes' => 'Updated notes',
    ];

    $response = $this->putJson("/training/stakeholders/{$stakeholder->id}", $data);

    $response->assertOk()
        ->assertJsonPath('name', 'John Updated')
        ->assertJsonPath('email', 'john.updated@example.com')
        ->assertJsonPath('role', 'backend')
        ->assertJsonPath('influence', 5)
        ->assertJsonPath('organization.id', $org->id);

    $this->assertDatabaseHas('stakeholders', [
        'id' => $stakeholder->id,
        'name' => 'John Updated',
        'email' => 'john.updated@example.com',
    ]);
});

test('stakeholder cannot be updated with invalid data', function () {
    $org = Organization::factory()->create();

    $stakeholder = Stakeholder::factory()->create([
        'organization_id' => $org->id,
    ]);

    $response = $this->putJson("/training/stakeholders/{$stakeholder->id}",[
        'organization_id' => 999999,
        'name' => '',
        'email' => 'invalid-email',
        'role' => 'unknown',
        'influence' => 10,
    ]);

    $response->assertUnprocessable()->assertJsonValidationErrors([
        'organization_id',
        'name',
        'email',
        'role',
        'influence',
    ]);
});

test('update missing stakeholder returns 404', function () {
    $org = Organization::factory()->create();

    $response = $this->putJson('/training/stakeholders/999999', [
        'organization_id' => $org->id,
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'role' => 'backend',
        'influence' => 4,
        'notes' => null,
    ]);

    $response->assertNotFound();
});

test('stakeholder delete', function () {
    $org = Organization::factory()->create();

    $stakeholder = Stakeholder::factory()->for($org)->for(auth()->user())->create();

    $response = $this->deleteJson("/training/stakeholders/{$stakeholder->id}");

    $response->assertNoContent();
    $this->assertDatabaseMissing('stakeholders', ['id' => $stakeholder->id,]);
});

test('delete missing stakeholder returns 404', function () {
    $response = $this->deleteJson('/training/stakeholders/999999');

    $response->assertNotFound();
});