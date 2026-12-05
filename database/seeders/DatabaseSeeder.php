<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LcaMasterDataSeeder::class,
        ]);

        User::query()->firstOrCreate(
            ['email' => 'admin@gekiori.or.id'],
            ['name' => 'Sekar Kawung', 'password' => '!Admin135', 'role' => UserRole::Admin],
        );

        User::query()->firstOrCreate(
            ['email' => 'superadmin@gekiori.or.id'],
            ['name' => 'Super Admin', 'password' => '!SuperAdmin135', 'role' => UserRole::Superadmin],
        );
    }
}
