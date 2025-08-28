<?php

namespace Database\Seeders;

use App\Models\Course\Department;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Department::truncate();
        DB::table('departments')->insert([
            [
                'department_name' => 'Faculty of Computer Science',
                'description' => 'Department of Computer Science',
                'head_of_department' => 'Dr. Alice Smith',
                'room_no' => '101',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'department_name' => 'Faculty of Computer Systems & Technologies',
                'description' => 'Department of Faculty of Computer Systems & Technologies',
                'head_of_department' => 'Dr. John Doe',
                'room_no' => '102',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'department_name' => 'Faculty of Information Science',
                'description' => 'Department of Faculty of Information Science',
                'head_of_department' => 'Dr. Jane Doe',
                'room_no' => '103',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'department_name' => 'Faculty of Computing',
                'description' => 'Department of Faculty of Computing',
                'head_of_department' => 'Dr. Jane Doe',
                'room_no' => '104',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'department_name' => 'Department of Information Technology Supporting & Maintenance',
                'description' => 'Department of Faculty of Information Science',
                'head_of_department' => 'Dr. Jane Doe',
                'room_no' => '105',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'department_name' => 'Department of Natural Science (Physics)',
                'description' => 'Department of Natural Science (Physics)',
                'head_of_department' => 'Dr. Jane Doe',
                'room_no' => '106',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'department_name' => 'Department of Language',
                'description' => 'Department of Language',
                'head_of_department' => 'Dr. Jane Doe',
                'room_no' => '107',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'department_name' => 'Department of Admin',
                'description' => 'Department of Admin',
                'head_of_department' => 'Dr. Smith',
                'room_no' => '108',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
            ,[
                'department_name' => 'Department of Finance',
                'description' => ' Department of Finance',
                'head_of_department' => 'Dr.Joneee',
                'room_no' => '109',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'department_name' => 'Department of Student Affairs',
                'description' => 'Department of Student Affairs',
                'head_of_department' => 'Dr.Joneee',
                'room_no' => '110',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
           
           
            // Add more departments as needed
        ]);
    }
}
