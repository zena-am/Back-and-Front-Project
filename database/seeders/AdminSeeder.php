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
            'phone' => '0937635633',
            'birth_date' => '2004-02-11',
            'password' => Hash::make('123456'), // كلمة مرور افتراضية
            'profile_image' => 'uploads/admins/admin1.png', // مسار الصورة
            'status' => 'active',
        ]);
        Role::create([
            'user_id' => $admin1->id,
            'role' => 'admin',
        ]);

        // الأدمن الثاني
        $admin2 = User::create([
            'first_name' => 'Mohammed',
            'last_name' => 'Fadel',
            'phone' => '0922222222',
            'birth_date' => null,
            'password' => Hash::make('123456'),
            'status' => 'active',
        ]);
        Role::create([
            'user_id' => $admin2->id,
            'role' => 'admin',
        ]);

        // الأدمن الثالث
        $admin3 = User::create([
            'first_name' => 'Mohammed',
            'last_name' => 'Shaker',
            'phone' => '0911111111',
            'birth_date' => null,
            'password' => Hash::make('123456'),
            'status' => 'active',
        ]);
        Role::create([
            'user_id' => $admin3->id,
            'role' => 'admin',
        ]);
    }
}
