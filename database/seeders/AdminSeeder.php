<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('admins')->insert([
            'id' => 1,
            'f_name' => 'Zain',
            'l_name' => 'Ali',
            'phone' => '01759412381',
            'email' => 'zain@ilab.sa',
            'image' => 'def.png',
            'password' => bcrypt('zain@1234'),
            'remember_token' =>Str::random(10),
            'created_at'=>now(),
            'updated_at'=>now(),
            'role_id'=>1
        ]);
    }
}
