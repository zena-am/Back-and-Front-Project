<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // إنشاء مستخدم أدمن
        $admin = User::create([
            'first_name' => 'System',
            'last_name' => 'Admin',
            'phone' => '0912345678',
            'birth_date' => '2004-01-01',
            'password' => '123456', // كلمة مرور افتراضية
            'status' => 'active',
        ]);

        // تعيين دور الأدمن
        Role::create([
            'user_id' => $admin->id,
            'role' => 'admin',
        ]);
    }
}
