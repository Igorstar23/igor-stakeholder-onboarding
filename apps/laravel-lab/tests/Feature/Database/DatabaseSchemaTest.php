<?php
namespace Tests\Feature\Database;

use App\Models\Stakeholder;
use App\Models\Organization;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Override;

class DatabaseSchemaTest extends TestCase {
    use RefreshDatabase;

    public function test_row_counts(): void {
        $this->seed();

        $this->assertDatabaseCount('organizations', 3);
        $this->assertDatabaseCount('stakeholders', 15);
    }

    public function test_foreign_key_constraint(): void {
        $this->expectException(QueryException::class);
        
        DB::table('stakeholders')->insert([
            'organization_id' => 999999,
            'name' => 'Invalid Stakeholder',
            'email' => 'invalid@example.test',
            'role' => 'backend',
            'influence' => 2,
            'active' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_email_unique(): void {
        $org = Organization::factory()->create();
        $user = User::factory()->create();

        $stakeholder = [
            'organization_id' => $org->id,
            'user_id' => $user->id,
            'name' => 'Test Stakeholder',
            'email' => 'duplicate@example.test',
            'role' => 'developer',
            'influence' => 3,
            'active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        DB::table('stakeholders')->insert($stakeholder);

        $this->expectException(QueryException::class);

        DB::table('stakeholders')->insert($stakeholder);
    }
}