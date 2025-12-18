<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
    User::create([        
        'name' => 'mais',
        'email' => 'mais@example.com',
        'password' => 'mais'
        
        
    ]);
    User::create([        
        'name' => 'abeer',
        'email' => 'abeer@example.com',
        'password' => 'abeer'
        
        
    ]);
    User::create([        
        'name' => 'iman',
        'email' => 'iman@example.com',
        'password' => 'iman'
        
        
    ]);

   
    }
}
