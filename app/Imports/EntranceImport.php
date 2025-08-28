<?php

namespace App\Imports;

use App\Models\Student\Entrance;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Exception;

class EntranceImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
     
        $validator = Validator::make($rows->toArray(), [
            '*.rollno' => 'required|string',
            '*.nrc' => 'required|string',
            '*.name' => 'required|string',
            '*.gender' => ['required'], // Example validation rule for gender
            '*.total' => 'numeric',
            '*.year' => 'required|integer',
        ]);

        if ($validator->fails()) {
            // Handle validation errors (log, notify, etc.)
            $errors = $validator->errors()->all();
           
            // Optionally, throw an exception to stop the import process
            // throw new Exception('Validation failed: ' . implode(', ', $errors));
        }

        DB::beginTransaction();
   
        try {
            foreach ($rows as $row) {
                // Skip row if validation fails for any column
                if ($validator->fails()) {
                    continue;
                }

                // Process each row here
                $rollNo = $row['rollno'];
                $nrc = $row['nrc'];
                $name = $row['name'];
                $gender = $row['gender'];
                $totalMarks = $row['total'];
                $passYear = $row['year'];
                $isExist = Entrance::where('nrc', $nrc)->exists();
                if(!$isExist){
                    DB::table('entrances')->insert([
                        'roll_no' => $rollNo,
                        'nrc' => $nrc,
                        'name' => $name,
                        'gender' => $gender,
                        'total_marks' => $totalMarks,
                        'pass_year' => $passYear,
                    ]);
                }
                            }

            DB::commit();
            return  true;
        } catch (Exception $e) {
            DB::rollBack();

            // Handle the exception as needed (e.g., log, notify, etc.)
            return  false;

            // Optionally, throw the exception to stop the import process
            // throw $e;
        }
    }
}
