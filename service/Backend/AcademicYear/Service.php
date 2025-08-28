<?php

namespace Service\Backend\AcademicYear;

use Illuminate\Support\Facades\DB;
use App\Models\Academic\AcademicYear;


class Service 
{
    public function showAcademicYear()
    {
    //  $academic_year=DB::table('academic_years')->paginate(10);
    //  return $academic_year;

    $academic = AcademicYear::with('academicLevel')->filter()->paginate(request('pgn', 25));;
    $levels = DB::table('academic_levels')->pluck('level_name','id');
    $start_date = DB::table('academic_years')->pluck('start_date');
    $end_date = DB::table('academic_years')->pluck('end_date');

    
    // dd($levels);

    $year_lists = [
                    '2023-2024'=> '2023-2024',
                    '2024-2025'=> '2024-2025',
                    '2025-2026' => '2025-2026',
                    '2027-2028' => '2027-2028',
                    '2028-2029' => '2028-2029',
                    '2029-2030' => '2029-2030',
                    '2030-2031' =>'2030-2031' ,
                    '2031-2032' => '2031-2032'
                ];
                $data = [
                   'academic' => $academic,
                   'levels' => $levels,
                   'year_lists' => $year_lists,
                   'start_date' => $start_date,
                   'end_date' => $end_date
                ];
                return $data;
    }

    public function createAcademicYear($request)
    {
                // dd($request);
                $academic_year = AcademicYear::create([
                    'academic_level_id' => $request['academic_level_id'],
                    'name' => $request['year'],  
                    'start_date' => $request['start_date'],
                    'end_date' => $request['end_date'],
                ]);

                return $academic_year;

    }

    public function DeleteAcademicYear($academic)
    {
        // $academic = AcademicYear::find($academic);
        if($academic) {
            $academic->delete();
        }
    }
    
    public function updateAcademicYear($request, AcademicYear $year)
    {
        // dd($request);
        
        $academic_year = $year->update([
            'academic_level_id' => $request['academic_level_id'], 
            'name' => $request['year'],
            'start_date' => $request['start_date'],
            'end_date' => $request['end_date'],
        ]);
        
        return $academic_year;
    }

}