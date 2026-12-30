<?php

use App\Models\User;
use App\Models\Organization;
use App\Models\Stakeholder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('another user cannot update stakeholder', function() {
    $stakeholderOwner = User::factory()->create();
    $anotherUser = User::factory()->create();
    $org = Organization::factory()->create();

    $stakeholder = Stakeholder::factory()->for($org)->for($stakeholderOwner)->create();
    $stakeholderName = $stakeholder->name;

    $response = $this->actingAs($anotherUser)->putJson("/training/stakeholders/{$stakeholder->id}", [
        'organization_id' => $org->id,
        'name' => 'Changed Name',
        'email' => 'changed@example.com',
        'role' => 'backend',
        'influence' => 5
    ]);
    
    $response->assertForbidden();
    expect($stakeholder->fresh()->name)->toBe($stakeholderName);
});

test('another user cannot delete stakeholder', function() {
    $stakeholderOwner = User::factory()->create();
    $anotherUser = User::factory()->create();
    $org = Organization::factory()->create();

    $stakeholder = Stakeholder::factory()->for($org)->for($stakeholderOwner)->create();

    $response = $this->actingAs($anotherUser)->deleteJson("/training/stakeholders/{$stakeholder->id}");
    
    $response->assertForbidden();
    $this->assertDatabaseHas('stakeholders', [
        'id' => $stakeholder->id,
        'user_id' => $stakeholderOwner->id
    ]);
});

test('user can update own stakeholder', function() {
    $stakeholderOwner = User::factory()->create();
    $org = Organization::factory()->create();

    $stakeholder = Stakeholder::factory()->for($org)->for($stakeholderOwner)->create();

    $response = $this->actingAs($stakeholderOwner)->putJson("/training/stakeholders/{$stakeholder->id}", [
        'organization_id' => $org->id,
        'name' => 'Owner update this',
        'email' => 'update@example.com',
        'role' => 'backend',
        'influence' => 5
    ]);

    $response->assertOk();
    $this->assertDatabaseHas('stakeholders', [
        'id' => $stakeholder->id,
        'user_id' => $stakeholderOwner->id,
        'name' => 'Owner update this'
    ]);
});

test('user can delete own stakeholder', function() {
    $stakeholderOwner = User::factory()->create();
    $org = Organization::factory()->create();

    $stakeholder = Stakeholder::factory()->for($org)->for($stakeholderOwner)->create();

    $response = $this->actingAs($stakeholderOwner)->deleteJson("/training/stakeholders/{$stakeholder->id}");
   
    $response->assertNoContent();
    $this->assertDatabaseMissing('stakeholders', [
        'id' => $stakeholder->id
    ]);
});

test('admin can update another user stakeholder', function() {
    $stakeholderOwner = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $org = Organization::factory()->create();

    $stakeholder = Stakeholder::factory()->for($org)->for($stakeholderOwner)->create();
    
    $response = $this->actingAs($admin)->putJson("/training/stakeholders/{$stakeholder->id}", [
        'organization_id' => $org->id,
        'name' => 'Admin update this',
        'email' => 'adminupdate@example.com',
        'role' => 'backend',
        'influence' => 5,
    ]);

    $response->assertOk();
    $this->assertDatabaseHas('stakeholders', [
        'id' => $stakeholder->id,
        'user_id' => $stakeholderOwner->id,
        'name' => 'Admin update this'
    ]);
});

test('admin can delete another user stakeholder', function() {
    $stakeholderOwner = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $org = Organization::factory()->create();

    $stakeholder = Stakeholder::factory()->for($org)->for($stakeholderOwner)->create();
    
    $response = $this->actingAs($admin)->deleteJson("/training/stakeholders/{$stakeholder->id}");

    $response->assertNoContent();
    $this->assertDatabaseMissing('stakeholders', [
        'id' => $stakeholder->id
    ]);
});

test('guest cannot use stakeholders CRUD', function() {
    $stakeholder = Stakeholder::factory()->create();

    $this->getJson('/training/stakeholders')->assertUnauthorized();
    $this->getJson("/training/stakeholders/{$stakeholder->id}")->assertUnauthorized();
    $this->postJson("/training/stakeholders", [])->assertUnauthorized();
    $this->putJson("/training/stakeholders/{$stakeholder->id}", [])->assertUnauthorized();
    $this->deleteJson("/training/stakeholders/{$stakeholder->id}")->assertUnauthorized();
});

test('auth user can view/any stakeholders', function() {
    $stakeholderOwner = User::factory()->create();
    $anotherUser = User::factory()->create();

    $stakeholder = Stakeholder::factory()->for($stakeholderOwner)->create();

    $this->actingAs($anotherUser)->getJson('/training/stakeholders')->assertOk();
    $this->actingAs($anotherUser)->getJson("/training/stakeholders/{$stakeholder->id}")->assertOk();
});

test('auth user can create stakeholders and be owner', function() {
    $user = User::factory()->create();
    $org = Organization::factory()->create();
    
    $response = $this->actingAs($user)->postJson('/training/stakeholders', [
        'organization_id' => $org->id,
        'name' => 'User create stakeholder',
        'email' => 'usercreat@example.com',
        'role' => 'backend',
        'influence' => 4
    ]);

    $response->assertCreated();
    $this->assertDatabaseHas('stakeholders', [
        'email' => 'usercreat@example.com',
        'user_id' => $user->id
    ]);
});

test('auth user cannot create stakeholder with invalid data', function() {
    $user = User::factory()->create();
    
    $response = $this->actingAs($user)->postJson('/training/stakeholders', [
            'organization_id' => 99999,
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

test('auth user can create stakeholder via organization', function() {
    $user = User::factory()->create();
    $org = Organization::factory()->create();

    $response = $this->actingAs($user)->postJson("/training/organizations/{$org->id}/stakeholders",  [
        'name' => 'Stakeholder via organization',
        'email' => 'stakeviaorg@example.com',
        'role' => 'backend',
        'influence' => 3
    ]);

    $response->assertCreated();
    $this->assertDatabaseHas('stakeholders', [
        'email' => 'stakeviaorg@example.com',
        'organization_id' => $org->id,
        'user_id' => $user->id
    ]);
});