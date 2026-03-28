<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create test user
        $user = User::firstOrCreate([
            'email' => 'admin@ragakustudio.com',
        ], [
            'name' => 'Raku - IT Advisor',
            'password' => bcrypt('Ra1112Nyad99'),
        ]);

        // Call role seeder
        $this->call(RoleSeeder::class);

        // Assign role
        $user->assignRole(['admin']);
    }
}