<?php

namespace Tests\Feature\Training;

use App\Models\User;
use App\Models\Organization;
use App\Models\Stakeholder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OrganizationRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_organizations_count_queries(): void {
        $orgs = Organization::factory()
            ->count(3)
            ->create();

        foreach ($orgs as $org) {
            Stakeholder::factory()
                ->count(2)
                ->create([
                    'organization_id' => $org->id,
                ]);
        }

        DB::enableQueryLog();
        DB::flushQueryLog();

        $response = $this->getJson(
            '/training/organizations/stakeholders'
        );

        $queries = DB::getQueryLog();

        DB::disableQueryLog();

        $response->assertOk();

        $selectQueries = array_filter(
            $queries,
            fn (array $query) => str_starts_with(
                strtolower(ltrim($query['query'])),
                'select'
            )
        );

        $this->assertCount(2, $selectQueries);
    }

    public function test_organization_has_many_stakeholders(): void {
        $org = Organization::factory()->create();

        $stakeholder = Stakeholder::factory()->create([
            'organization_id' => $org->id,
        ]);

        $this->assertTrue(
            $org->stakeholders->contains($stakeholder)
        );
    }
    public function test_stakeholder_belongs_to_organization(): void {
        $org = Organization::factory()->create();

        $stakeholder = Stakeholder::factory()->create([
            'organization_id' => $org->id,
        ]);

        $this->assertTrue(
            $stakeholder->organization->is($org)
        );
    }

    public function test_organizations_with_stakeholders_nested_list(): void {
        $org = Organization::factory()->create();

        $stakeholder = Stakeholder::factory()->create([
            'organization_id' => $org->id,
        ]);
        for ($i = 0; $i < 3; $i++) {
            Stakeholder::factory()->create([
                'organization_id' => $org->id,
            ]);
        }

        $response = $this->getJson(
            '/training/organizations/stakeholders'
        );

        $response->assertOk();

        $response->assertJsonPath(
            '0.id',
            $org->id
        );
        $response->assertJsonPath(
            '0.stakeholders.0.id',
            $stakeholder->id
        );

        for ($i = 0; $i < 3; $i++) {
            $response->assertJsonPath(
                "0.stakeholders.{$i}.organization_id",
                $org->id
            );
        }
    }

     public function test_organization_without_stakeholders(): void {
        $org = Organization::factory()->create();

        $response = $this->getJson(
            '/training/organizations/stakeholders'
        );

        $response->assertOk();

        $response->assertJsonFragment([
            'id' => $org->id,
            'name' => $org->name,
            'stakeholders' => [],
        ]);
    }

    public function test_stakeholder_create_through_organization(): void {
        $org = Organization::factory()->create();

        $response = $this->postJson(
            "/training/organizations/{$org->id}/stakeholders",
            [
                'name' => 'Test Stakeholder',
                'email' => 'test@example.com',
                'role' => 'backend',
                'influence' => 4,
                'notes' => 'Created through relationship',
            ]
        );

        $response->assertCreated();

        $this->assertDatabaseHas('stakeholders', [
            'organization_id' => $org->id,
            'name' => 'Test Stakeholder',
            'email' => 'test@example.com',
        ]);
    }

    public function test_creating_stakeholder_for_missing_organization(): void {
        $response = $this->postJson(
            '/training/organizations/99999/stakeholders',
            [
                'name' => 'Test Stakeholder',
                'email' => 'missing@example.com',
                'role' => 'backend',
                'influence' => 4,
            ]
        );

        $response->assertNotFound();
    }

}