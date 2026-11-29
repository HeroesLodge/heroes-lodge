<?php

namespace Database\Seeders;


use App\Enums\UserRole;
use App\Enums\UserViewMode;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class AdminUserSeeder extends Seeder
{

    public function run(): void
    {
        $accounts = [
            ['data' => config('admins.dev'), 'role' => UserRole::Dev],
            ['data' => config('admins.head'), 'role' => UserRole::Head],

        ];

        foreach ($accounts as $account) {
            $data = $account['data'];

            if (empty($data['email']) || empty($data['password'])) {
                continue;
            }

            User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'username' => $data['username'],
                    'password' => Hash::make($data['password']),
                    'role' => $account['role'],
                    'can_gm' => true,
                    'view_mode' => UserViewMode::Both,
                    'mail_list' => false,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
