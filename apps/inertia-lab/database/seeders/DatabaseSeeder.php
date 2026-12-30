<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Stakeholder;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void {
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
