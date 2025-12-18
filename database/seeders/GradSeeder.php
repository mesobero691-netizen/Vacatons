<?php

namespace Database\Seeders;

use App\Models\Grad;
use Illuminate\Database\Seeder;

class GradSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        Grad::create([
        'grad_name' => 'first',
       
    ]);
    Grad::create([
        'grad_name' => 'second',
       
    ]);
    Grad::create([
        'grad_name' => 'third',
       
    ]);
}
}
