<?php

namespace Database\Seeders;

use App\Models\Academic\AcademicLevel;
use App\Models\Academic\AcademicYear;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AcademicLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('academic_levels')->insert([
            [
                'level_name' => 'First Year',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'level_name' => 'Second Year',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'level_name' => 'Third Year',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'level_name' => 'Fourth Year',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'level_name' => 'Fifth Year',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
            // Add more academic levels as needed
        ]);
    }
}
