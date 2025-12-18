<?php

namespace Database\Seeders;

use App\Models\VacationType;
use Illuminate\Database\Seeder;

class VacationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        VacationType::create([
        'vac_type' =>'administative',
       
    ]);
    VacationType::create([
        'vac_type' =>'healthy',
       
    ]);
    VacationType::create([
        'vac_type' =>'unpaid',
       
    ]);
}
}
