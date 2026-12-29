<?php

namespace Database\Seeders;

use App\Models\User;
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
        $stakeholderOwner = User::factory()->create([
            'name' => 'Stakeholder user owner', 
            'email' => 'user23@gmail.com'
        ]);
        User::factory()->create([
            'name' => 'Admin23',
            'email' => 'admin23@gmail.com',
            'is_admin' => true
        ]);

        Organization::factory(3)->create()->each(function(Organization $org) use ($stakeholderOwner) {
            Stakeholder::factory(5)->for($org)->for($stakeholderOwner)->create();
        });
    }
}
