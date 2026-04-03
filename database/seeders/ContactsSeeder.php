<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contacts')->insert([
            [
                'name' => 'Petar',
                'lastname' => 'Marković',
                'email' => 'petar@example.com',
                'message' => 'Ovo je testna poruka.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jovana',
                'lastname' => 'Jovanović',
                'email' => 'jovana@example.com',
                'message' => 'Zanima me vaša usluga.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
