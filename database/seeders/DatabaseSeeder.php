<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@sekolah.local',
                'password' => 'admin123',
                'role' => 'admin'
            ],
            [
                'name' => 'Guru',
                'username' => 'guru',
                'email' => 'guru@sekolah.local',
                'password' => 'guru123',
                'role' => 'guru'
            ],
            [
                'name' => 'Siswa',
                'username' => 'siswa',
                'email' => 'siswa@sekolah.local',
                'password' => 'siswa123',
                'role' => 'siswa'
            ]
        ];

        foreach ($accounts as $account) {
            $user = User::where('role', $account['role'])->first();

            if (!$user) {
                $user = new User();
            }

            $user->name = $account['name'];
            $user->username = $account['username'];
            $user->email = $account['email'];
            $user->password = Hash::make($account['password']);
            $user->role = $account['role'];

            $user->save();
        }
    }
}