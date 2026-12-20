<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Stakeholder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Organization::factory(3)->create()->each(function(Organization $org) {
            Stakeholder::factory(5)->for($org)->create();
        });
    }
}
