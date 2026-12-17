<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Usuario demo + productos de ejemplo.
     * Acceso demo:  demo@techstore.com  /  demo1234
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demo@techstore.com'],
            [
                'name'     => 'Usuario Demo',
                'password' => Hash::make('demo1234'),
            ]
        );

        $this->call(ProductoSeeder::class);
    }
}
