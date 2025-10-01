<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('states')->truncate();

        $states = [
            ['id' => 1, 'name' => 'Hajar'],
            ['id' => 2, 'name' => 'Ilyass'],
            ['id' => 3, 'name' => 'Khadija'],
            ['id' => 4, 'name' => 'Fatima'],
            ['id' => 5, 'name' => 'Fatiha'],
            ['id' => 6, 'name' => 'Sara'],
            ['id' => 7, 'name' => 'Amine'],
            ['id' => 8, 'name' => 'Youssef'],
            ['id' => 9, 'name' => 'Mohamed'],
            ['id' => 10, 'name' => 'Salma'],
            ['id' => 11, 'name' => 'Rania'],
            ['id' => 12, 'name' => 'Soukaina'],
            ['id' => 13, 'name' => 'Aya'],
            ['id' => 14, 'name' => 'Zakaria'],
            ['id' => 15, 'name' => 'Omar'],
            ['id' => 16, 'name' => 'Imane'],
            ['id' => 17, 'name' => 'Walid'],
            ['id' => 18, 'name' => 'Hamza'],
            ['id' => 19, 'name' => 'Yassine'],
            ['id' => 20, 'name' => 'Laila'],
            ['id' => 21, 'name' => 'Asmae'],
            ['id' => 22, 'name' => 'Reda'],
            ['id' => 23, 'name' => 'Hind'],
            ['id' => 24, 'name' => 'Nadia'],
            ['id' => 25, 'name' => 'Anas'],
            ['id' => 26, 'name' => 'Rachid'],
            ['id' => 27, 'name' => 'Salim'],
            ['id' => 28, 'name' => 'Karim'],
            ['id' => 29, 'name' => 'Saad'],
            ['id' => 30, 'name' => 'Ayman'],
            ['id' => 31, 'name' => 'Marwa'],
            ['id' => 32, 'name' => 'Nour'],
            ['id' => 33, 'name' => 'Mounir'],
            ['id' => 34, 'name' => 'Hayat'],
            ['id' => 35, 'name' => 'Jalil'],
            ['id' => 36, 'name' => 'Yahya'],
            ['id' => 37, 'name' => 'Chakib'],
        ];

        DB::table('states')->insert($states);
    }
}
