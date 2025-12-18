<?php

namespace Database\Seeders;

use App\Models\Jobtitle;
use Illuminate\Database\Seeder;

class JobtitleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        Jobtitle::create([
        'job_name' => 'head of department',
       
    ]);
    Jobtitle::create([
        'job_name' => 'manager',
       
    ]);
    Jobtitle::create([
        'job_name' => 'head of division',
       
    ]);
}
}
