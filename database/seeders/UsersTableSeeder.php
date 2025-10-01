<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Helpers\Qs;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // حذف كل المستخدمين الحاليين (truncate لتنظيف الجدول)
        DB::table('users')->truncate();

        $this->createNewUsers();
        $this->createManyUsers(3);
    }

    protected function createNewUsers()
    {
        $password = Hash::make('cj');  
        $d = [
            [
                'name' => 'Hajar Admin',
                'email' => 'hajar@admin.com',
                'username' => 'hajar_admin',  
                'password' => $password,
                'user_type' => 'super_admin',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Khadija Admin',
                'email' => 'khadija@admin.com',
                'username' => 'khadija_admin',
                'password' => $password,
                'user_type' => 'admin',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Ilham Teacher',
                'email' => 'ilham@teacher.com',
                'username' => 'ilham_teacher',
                'password' => $password,
                'user_type' => 'teacher',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Mohamed Parent',
                'email' => 'mohamed@parent.com',
                'username' => 'mohamed_parent',
                'password' => $password,
                'user_type' => 'parent',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Youssef Accountant',
                'email' => 'youssef@accountant.com',
                'username' => 'youssef_accountant',
                'password' => $password,
                'user_type' => 'accountant',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
        ];

        DB::table('users')->insert($d);
    }

    protected function createManyUsers(int $count)
    {
        $data = [];
        $user_types = Qs::getAllUserTypes(['super_admin', 'librarian', 'student']);
        $names = ['Sara', 'Zakaria', 'Aya', 'Soukaina', 'Walid', 'Laila', 'Yassine', 'Rania', 'Fatima', 'Ilyass'];

        for ($i = 1; $i <= $count; $i++) {
            foreach ($user_types as $ut) {
                $name = $names[array_rand($names)];
                // تكوين username فريد بإضافة نوع المستخدم
                $username = strtolower($name) . $i . '_' . strtolower($ut);

                $data[] = [
                    'name' => $name . ' ' . ucfirst($ut),
                    'email' => $username . '@example.com', // ايمايل فريد كذلك
                    'username' => $username,
                    'user_type' => $ut,
                    'password' => Hash::make($ut),
                    'code' => strtoupper(Str::random(10)),
                    'remember_token' => Str::random(10),
                ];
            }
        }

        DB::table('users')->insert($data);
    }
}
