<?php

namespace Database\Seeders;

use App\Models\VacationBalance;
use Illuminate\Database\Seeder;

class VacationBalanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        VacationBalance::create([
        'year_num' => '5',
        'day_num'=> '15'
       
    ]);
    VacationBalance::create([
        'year_num' => '10',
        'day_num'=> '21'
       
    ]);
    VacationBalance::create([
        'year_num' => '15',
        'day_num'=> '26'
       
    ]);
    VacationBalance::create([
        'year_num' => '20',
        'day_num'=> '30'
       
    ]);
}
}
