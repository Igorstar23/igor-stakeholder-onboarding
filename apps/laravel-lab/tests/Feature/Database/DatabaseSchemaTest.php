<?php
namespace Tests\Feature\Database;

use App\Models\Stakeholder;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class DatabaseSchemaTest extends TestCase {
    use RefreshDatabase;

    protected $seed = true;

    
    public function test_row_counts(): void {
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
        $orgId = DB::table('organizations')->value('id');

        $stakeholder = [
            'organization_id' => $orgId,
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