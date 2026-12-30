<?php

namespace Tests\Feature\Training;

use App\Models\Organization;
use App\Models\Stakeholder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StakeholderQueryTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_active_stakeholders(): void {
        $org = Organization::factory()->create();

        for ($i = 0; $i < 3; $i++) {
            Stakeholder::factory()->create([
                'organization_id' => $org->id,
                'active' => true
            ]);
        }
        for ($i = 0; $i < 2; $i++) {
            Stakeholder::factory()->create([
                'organization_id' => $org->id,
                'active' => false
            ]);
        }
        $stakeholders = Stakeholder::active(true)->get();
        $this->assertCount(3, $stakeholders);
        foreach($stakeholders as $stakeholder) $this->assertTrue($stakeholder->active);
    }

    public function test_get_stakeholders_with_role(): void {
        $org = Organization::factory()->create();

        for ($i = 0; $i < 3; $i++) {
            Stakeholder::factory()->create([
                'organization_id' => $org->id,
                'role' => 'backend'
            ]);
        }
        for ($i = 0; $i < 2; $i++) {
            Stakeholder::factory()->create([
                'organization_id' => $org->id,
                'role' => 'frontend'
            ]);
        }
        $stakeholders = Stakeholder::forRole('backend')->get();
        $this->assertCount(3, $stakeholders);
        foreach($stakeholders as $stakeholder) $this->assertTrue($stakeholder->role == 'backend');
    }

    public function test_get_stakeholders_with_influence(): void {
        $org = Organization::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            Stakeholder::factory()->create([
                'organization_id' => $org->id,
                'influence' => $i+1
            ]);
        }
        $stakeholders = Stakeholder::orderedByInfluence()->get();
        $this->assertCount(5, $stakeholders);
        $this->assertSame([5, 4, 3, 2, 1], $stakeholders->pluck('influence')->all());
    }

    public function test_get_stakeholders_with_name_email(): void {
        $org = Organization::factory()->create();
        Stakeholder::factory()->create([
            'organization_id' => $org->id,
            'name' => 'Jhon Kage',
            'email' => 'jhon@gmail.com'
        ]);
        Stakeholder::factory()->create([
            'organization_id' => $org->id,
            'name' => 'Adam Smith',
            'email' => 'adam@gmail.com'
        ]);
        
        $findJhon = Stakeholder::search('Jhon')->get();
        $findAdam = Stakeholder::search('adam@gmail.com')->get();

        $this->assertCount(1, $findJhon);
        $this->assertCount(1, $findAdam);
        $this->assertSame('Jhon Kage', $findJhon->first()->name);
        $this->assertSame('adam@gmail.com', $findAdam->first()->email);
    }
    
    public function test_get_active_stakeholders_with_combined_search(): void {
        $org = Organization::factory()->create();
        
        Stakeholder::factory()->create([
            'organization_id' => $org->id,
            'name' => 'Jhon Kage',
            'email' => 'jhon@gmail.com',
            'role' => 'backend',
            'influence' => 5,
            'active' => true
        ]);
        Stakeholder::factory()->create([
            'organization_id' => $org->id,
            'name' => 'Jhon Smith',
            'email' => 'adam@gmail.com',
            'role' => 'backend',
            'influence' => 4,
            'active' => false
        ]);
        Stakeholder::factory()->create([
            'organization_id' => $org->id,
            'name' => 'Jhon Ford',
            'email' => 'ford@gmail.com',
            'role' => 'fullstack',
            'influence' => 5,
            'active' => true
        ]);

        Stakeholder::factory()->create([
            'organization_id' => $org->id,
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'role' => 'frontend',
            'influence' => 3,
            'active' => true,
        ]);

        $stakeholders = Stakeholder::active(true)->forRole('backend')
            ->search('Jhon')
            ->orderedByInfluence()
            ->get();

        $this->assertCount(1, $stakeholders);
        $this->assertSame('Jhon Kage', $stakeholders->first()->name);
    }

    public function test_get_stakeholders_empty_search(): void {
        $org = Organization::factory()->create();

        Stakeholder::factory()->count(3)->create([
            'organization_id' => $org->id,
        ]);

        $response = $this->getJson('/training/stakeholders/query?search=');

        $response->assertOk();
        $response->assertJsonCount(3);
    }

    public function test_stakeholders_mass_assigment_casts(): void {
        $org = Organization::factory()->create();
        $user = User::factory()->create();

        $stakeholder = Stakeholder::create([
            'organization_id' => $org->id,
            'user_id' => $user->id,
            'name' => 'John Kage',
            'email' => 'john@gmail.com',
            'role' => 'backend',
            'influence' => '5',
            'active' => 1,
            'notes' => null,
        ]);

        $this->assertSame('John Kage', $stakeholder->name);
        $this->assertIsInt($stakeholder->influence);
        $this->assertSame(5, $stakeholder->influence);
        $this->assertIsBool($stakeholder->active);
        $this->assertTrue($stakeholder->active);
    }

    public function test_get_stakeholders_search_with_case_insensitive(): void {
        $org = Organization::factory()->create();

        Stakeholder::factory()->create([
            'organization_id' => $org->id,
            'name' => 'Carmen Smith',
            'email' => 'carmen@gmail.com',
        ]);

        $response = $this->getJson('/training/stakeholders/query?search=carmen');
        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Carmen Smith');

        $response = $this->getJson('/training/stakeholders/query?search=cARMEN');
        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Carmen Smith');
    }
}