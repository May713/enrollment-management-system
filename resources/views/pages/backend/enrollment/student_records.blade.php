@extends('layouts.template.app')

@section('content')

<div class="text-center p-3">
    <h3 class="text-center">{{ __('Student Records of :studentName', ['studentName' => $studentName]) }} </h3>
</div>

<div class="p-3">
    <table class="table table-bordered mt-2">
        <tr>
            <th>{{ __('Academic Year') }}</th>
            <th>{{ __('Grade Level') }}</th>
            <th>{{ __('Enrollment Date') }}</th>
            <th>{{ __('Graduation Date') }}</th>
            <th>{{ __('Roll No') }}</th>
            <th>{{ __('Status') }}</th>
        </tr>

        @foreach ($studentRecords as $record)
            <tr>
                <td>{{ $record->academicYear->name ?? 'N/A' }}</td> <!-- Display academic year name -->
                <td>{{ $record->grade_level }}</td>
                <td>{{ $record->enrollment_date }}</td>
                <td>{{ $record->graduation_date ?? 'N/A' }}</td>
                <td>{{ $record->roll_no }}</td>
                <td>{{ $record->status }}</td>
            </tr>
        @endforeach
    </table>
    <a href="{{ route('enrollments.list') }}" class="btn btn-secondary mb-3">Back</a>
</div>

@endsection
