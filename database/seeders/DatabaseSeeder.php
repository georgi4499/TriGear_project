<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CatalogSeeder::class);

        // Akun demo untuk mencoba login
        User::updateOrCreate(
            ['email' => 'demo@trigear.com'],
            ['name' => 'Demo User', 'password' => Hash::make('password')]
        );
    }
}
