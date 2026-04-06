<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Education;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        Education::create([
        'school'     => 'SMKN 1 Bangsri',
        'level'      => 'SMK',
        'major'      => 'Pengembangan Perangkat Lunak dan Gim (PPLG)',
        'start_year' => 2024,
        'end_year'   => 2027,
    ]);
    }
}
