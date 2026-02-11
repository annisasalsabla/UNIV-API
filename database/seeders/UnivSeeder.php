<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Semester;
use App\Models\Subject;

class UnivSeeder extends Seeder
{
    /**
     * Seed university master data.
     */
    public function run(): void
    {
        // Insert semesters (static data)
        for ($i = 1; $i <= 8; $i++) {
            Semester::create([
                'name' => "Semester $i"
            ]);
        }

        // Insert sample subject
        Subject::create([
            'code'    => 'IF101',
            'name'    => 'Pemrograman Web',
            'credits' => 3
        ]);
    }
}
