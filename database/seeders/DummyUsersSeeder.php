<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $userData = [
            [
                'name'=>'Admin',
                'email'=>'pranab.sinha2018@gmail.com',
                'password'=> bcrypt('password'),
                'is_admin'=> 1,
                'is_email_verified'=> 1
            ],
        ];

        foreach ($userData as $key => $val) {
            User::create($val);
        }
    }
}
