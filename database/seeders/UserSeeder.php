<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo tài khoản admin với quyền tối cao
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@trangsuc.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Tạo tài khoản admin thứ 2
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@trangsuc.com',
            'password' => Hash::make('super123'),
            'role' => 'admin',
        ]);

        // Tạo tài khoản moderator
        User::create([
            'name' => 'Moderator',
            'email' => 'moderator@trangsuc.com',
            'password' => Hash::make('mod123'),
            'role' => 'moderator',
        ]);

        // Tạo một số tài khoản user thường
        User::create([
            'name' => 'Nguyễn Văn A',
            'email' => 'user1@example.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        // Tạo thêm 5 user ngẫu nhiên
        User::factory(5)->create();
    }
}
