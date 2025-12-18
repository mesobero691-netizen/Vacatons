<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            UserSeeder::class,
            CertificateSeeder::class,
            DepartmentSeeder::class,
            GradSeeder::class,
            JobtitleSeeder::class,
            VacationBalanceSeeder::class,
            VacationTypeSeeder::class,
            
        ]);

    }
}
