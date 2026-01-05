<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //Admin korisnik
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@dobardent.test',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        //Ostali semenčar-eri aplikacije
        $this->call([
            PatientSeeder::class,
            DentistSeeder::class,
            ServiceSeeder::class,
            AppointmentSeeder::class,
        ]);
    }
}
