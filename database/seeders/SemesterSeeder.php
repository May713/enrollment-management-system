<?php

namespace Database\Seeders;

use App\Models\Course\Semester;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SemesterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Use delete instead of truncate
        Semester::query()->delete();

        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Insert new records
        DB::table('semesters')->insert([
            [
                'name' => 'First Semester',
                'start_date' => Carbon::create(2023, 12, 1),
                'end_date' => Carbon::create(2024, 4, 30), // Corrected the date to 30th April
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Second Semester',
                'start_date' => Carbon::create(2025, 6, 1),
                'end_date' => Carbon::create(2025, 10, 31),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
