<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // الأدمن الأول
        $admin1 = User::create([
            'first_name' => 'Mohammed',
            'last_name' => 'Fadel',
            'phone' => '0912345678',
            'birth_date' => '2004-02-11',
            'password' => Hash::make('123456'), // كلمة مرور افتراضية
            'profile_image' => 'uploads/admins/admin1.jpg', // مسار الصورة
            'status' => 'active',
        ]);
        Role::create([
            'user_id' => $admin1->id,
            'role' => 'admin',
        ]);

        // الأدمن الثاني

    }
}
