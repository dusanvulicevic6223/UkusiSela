<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insertGetId([
            'name' => 'Admin',
            'lastname' => 'Sela',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('Admin123*'),
            'is_admin' => 1,
        ]);

        DB::table('users')->insertGetId([
            'name' => 'Marko',
            'lastname' => 'Marković',
            'email' => 'marko@gmail.com',
            'phone'=>'064524534',
            'address'=>'Zdravka Celara 1 Beograd',
            'password' => Hash::make('Marko123*'),
            'is_admin' => 0,
        ]);
    }
}
