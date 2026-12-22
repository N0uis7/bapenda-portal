<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bapenda.test'],
            [
                'name' => 'Administrator Bapenda Kalsel',
                'password' => Hash::make('BapendaAdmin#2026'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@bapenda.test'],
            [
                'name' => 'Operator Bidang IPSIPD',
                'password' => Hash::make('BapendaOp#2026'),
                'role' => 'operator',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator.pelaihari@bapenda.test'],
            [
                'name' => 'Operator UPPD Pelaihari',
                'password' => Hash::make('PelaihariOp#2026'),
                'role' => 'operator',
                'is_active' => true,
            ]
        );
    }
}
