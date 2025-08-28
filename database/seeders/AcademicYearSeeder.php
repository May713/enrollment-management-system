<?php

namespace Database\Seeders;

use App\Models\Academic\AcademicYear;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AcademicYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // AcademicYear::truncate();
        DB::table('academic_years')->insert([
            [
                'academic_level_id' => 1,
                'name' => '2024-2025',
                'start_date' => Carbon::create(2024, 9, 1),
                'end_date' => Carbon::create(2025, 6, 30),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'academic_level_id' => 2,
                'name' => '2024-2025',
                'start_date' => Carbon::create(2024, 10, 1),
                'end_date' => Carbon::create(2025, 7, 31),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'academic_level_id' => 3,
                'name' => '2024-2025',
                'start_date' => Carbon::create(2024, 11, 1),
                'end_date' => Carbon::create(2025, 8, 31),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'academic_level_id' => 4,
                'name' => '2024-2025',
                'start_date' => Carbon::create(2024, 10, 1),
                'end_date' => Carbon::create(2025, 7, 31),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'academic_level_id' => 5,
                'name' => '2024-2025',
                'start_date' => Carbon::create(2024, 11, 1),
                'end_date' => Carbon::create(2025, 8, 31),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
