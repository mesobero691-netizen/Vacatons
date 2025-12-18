<?php

namespace Database\Seeders;

use App\Models\Certificate;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    
    public function run(): void
    {
        Certificate::create([
        'certificate_name' => 'engieneer',
       
    ]);
    Certificate::create([
        'certificate_name' => 'mathmatics',
       
    ]);
    Certificate::create([
        'certificate_name' => 'economic',
       
    ]);
}
}