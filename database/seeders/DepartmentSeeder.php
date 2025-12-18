<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        Department::create([
        'depart_name' => 'informatic',
       
    ]);
    Department::create([
        'depart_name' => 'dewan',
       
    ]);
    Department::create([
        'depart_name' => 'tax',
       
    ]);
}
}
