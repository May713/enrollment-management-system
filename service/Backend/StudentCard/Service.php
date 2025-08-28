<?php

namespace Service\Backend\StudentCard;

use Illuminate\Support\Facades\DB;

class Service 
{
    public function showCardList()
{
    $studentCards = DB::table('enrollments')
        ->join('students', 'enrollments.student_id', '=', 'students.id')
        ->leftJoin('academic_levels', 'enrollments.academic_level_id', '=', 'academic_levels.id')
        ->leftJoin('academic_programs', 'enrollments.academic_program_id', '=', 'academic_programs.id')
        ->leftJoin('academic_years', 'enrollments.academic_year_id', '=', 'academic_years.id') // Join with academic_years
        ->leftJoin('parents', function ($join) {
            $join->on('students.id', '=', 'parents.student_id')
                ->where('parents.relationship', '=', 'father');
        })
        ->where('enrollments.status', '=', 'approved') // Filter by status = 'approve'
        ->select(
            'students.name as student_name',
            'students.id as student_id',
            'academic_levels.level_name as academic_level_name',
            'academic_programs.name as academic_program_name',
            'academic_years.name as academic_year_name', // Include academic_year_name
            'enrollments.roll_no as student_roll_no',
            'students.nrc_number as student_nrc',
            'parents.name as father_name',
            'students.address as student_address',
            'enrollments.photo'
        )
        ->paginate(10);

    return $studentCards;
}


    public function generateCard($studentId)
{
    $studentCard = DB::table('enrollments')
        ->join('students', 'enrollments.student_id', '=', 'students.id')
        ->leftJoin('academic_levels', 'enrollments.academic_level_id', '=', 'academic_levels.id')
        ->leftJoin('academic_programs', 'enrollments.academic_program_id', '=', 'academic_programs.id')
        ->leftJoin('academic_years', 'enrollments.academic_year_id', '=', 'academic_years.id') // Join with academic_years
        ->leftJoin('parents', function ($join) {
            $join->on('students.id', '=', 'parents.student_id')
                 ->where('parents.relationship', '=', 'father');
        })
        ->where('students.id', '=', $studentId)
        ->select(
            'students.name as student_name',
            'academic_levels.level_name as academic_level_name',
            'academic_programs.name as academic_program_name',
            'academic_years.name as academic_year_name', // Select academic year name
            'enrollments.roll_no as student_roll_no',
            'students.nrc_number as student_nrc',
            'parents.name as father_name',
            'students.address as student_address',
            // Use a placeholder if no photo is available
            DB::raw("COALESCE(enrollments.photo, 'images/default-photo.jpg') as photo") // Placeholder for missing photo
        )
        ->first();

    return $studentCard;
}


    public function previewCard($studentId)
    {
        $studentCard = DB::table('enrollments')
            ->join('students', 'enrollments.student_id', '=', 'students.id')
            ->leftJoin('academic_levels', 'enrollments.academic_level_id', '=', 'academic_levels.id')
            ->leftJoin('academic_programs', 'enrollments.academic_program_id', '=', 'academic_programs.id')
            ->leftJoin('academic_years', 'enrollments.academic_year_id', '=', 'academic_years.id') // Join with academic_years
            ->leftJoin('parents', function ($join) {
                $join->on('students.id', '=', 'parents.student_id')
                     ->where('parents.relationship', '=', 'father');
            })
            ->where('students.id', '=', $studentId)
            ->select(
                'students.name as student_name',
                'academic_levels.level_name as academic_level_name',
                'academic_programs.name as academic_program_name',
                'academic_years.name as academic_year_name', // Select academic year name
                'enrollments.roll_no as student_roll_no',
                'students.nrc_number as student_nrc',
                'parents.name as father_name',
                'students.address as student_address',
                'enrollments.photo' // Include photo field from enrollments table
            )
            ->first();

        return $studentCard;
    }

    public function filterCardList($academicYear, $academicLevel)
{
    $query = DB::table('enrollments')
        ->join('students', 'enrollments.student_id', '=', 'students.id')
        ->leftJoin('academic_levels', 'enrollments.academic_level_id', '=', 'academic_levels.id')
        ->leftJoin('academic_programs', 'enrollments.academic_program_id', '=', 'academic_programs.id')
        ->leftJoin('academic_years', 'enrollments.academic_year_id', '=', 'academic_years.id')
        ->leftJoin('parents', function ($join) {
            $join->on('students.id', '=', 'parents.student_id')
                ->where('parents.relationship', '=', 'father');
        })
        ->where('enrollments.status', '=', 'approved');

    // Apply filters
    if ($academicYear) {
        $query->where('academic_years.name', 'like', "%$academicYear%");
    }
    if ($academicLevel) {
        $query->where('academic_levels.level_name', 'like', "%$academicLevel%");
    }

    $studentCards = $query->select(
        'students.name as student_name',
        'students.id as student_id',
        'academic_levels.level_name as academic_level_name',
        'academic_programs.name as academic_program_name',
        'academic_years.name as academic_year_name',
        'enrollments.roll_no as student_roll_no',
        'students.nrc_number as student_nrc',
        'parents.name as father_name',
        'students.address as student_address',
        'enrollments.photo'
    )->paginate(10);

    return $studentCards;
}

}
