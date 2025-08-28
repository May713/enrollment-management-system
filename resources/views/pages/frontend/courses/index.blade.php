<!-- Path: C:\laragon\www\project-base-frame\resources\views\pages\frontend\courses\index.blade.php -->

@extends('layouts.template.app')

@section('content')
    <div class="container mt-5">
        <div class="text-center mb-4">
            <h2>{{ $title }}</h2>
        </div>

        <!-- Display Academic Year and Semester at the top -->
        @if ($courses->isNotEmpty())
            @php
                $firstCourse = $courses->first();
                $academicYearName = $firstCourse->academicYear->name;
                $semesterName = $firstCourse->semester->name;
            @endphp

            <div class="text-center mb-5">
                <h3>Academic Year: {{ $academicYearName }}</h3>
                <h3>Semester: {{ $semesterName }}</h3>
            </div>

            @php
                $groupedCourses = $courses->groupBy('course.academicLevel.level_name');
            @endphp

            @foreach ($groupedCourses as $level => $levelCourses)
                <div class="mb-5">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h3 class="mb-0">{{ $level }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Name</th>
                                            <th>Teacher</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($levelCourses as $course)
                                            <tr>
                                                <td>{{ $course->course->course_code }}</td>
                                                <td>{{ $course->course->course_name }}</td>
                                                <td>{{ $course->teacher->teacher_name }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-info text-center" role="alert">
                No courses found for the selected program.
            </div>
        @endif
    </div>
@endsection
