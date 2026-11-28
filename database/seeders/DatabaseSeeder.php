<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@inventarisku.test'],
            [
                'name' => 'Admin Lab',
                'password' => Hash::make('password'),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'mahasiswa@inventarisku.test'],
            [
                'name' => 'Mahasiswa Demo',
                'password' => Hash::make('password'),
            ]
        );

        $this->call([
            ItemSeeder::class,
        ]);
    }
}
