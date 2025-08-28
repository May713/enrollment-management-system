@extends('layouts.template.app')

@section('content')

<div class="text-center p-3">
    <h3 class="text-center">{{ __('Enrollment Lists') }}</h3>
</div>

    
        @include('pages.backend.enrollment.forms.filter')
    

<div class="p-3">
    <table class="table table-bordered mt-2">
        <tr>
            <th>{{ __('No.') }}</th>
            <th>{{ __('Name') }}</th>
            <th>{{ __('Academic Year') }}</th>
            <th>{{ __('Academic Level') }}</th>
            <th>{{ __('Academic Program') }}</th>
            <th>{{ __('Roll No') }}</th>
            <th>{{ __('Enrollment Date') }}</th>
            <th>{{ __('Other Information') }}</th>
            <th>{{ __('Action') }}</th>
        </tr>

        @isset($students)
        @php
            $getLastSerialNo = getLastSerialNo($students);
        @endphp

        @foreach ($students as $key => $enrollment)
            <tr>
                <td>{{ $getLastSerialNo + $key + 1 }}</td>
                <td>{{ optional($enrollment->student)->name }}</td>
                <td>{{ optional($enrollment->academicYear)->name }}</td>
                <td>{{ optional($enrollment->academicLevel)->level_name }}</td>
                <td>{{ optional($enrollment->academicProgram)->name }}</td>
                <td>{{ $enrollment->roll_no }}</td>
                
                <td>{{ $enrollment->enrollment_date }}</td>
                

                <td>
                            <a class="btn btn-primary btn-hover" title="Student Record" href="{{ route('student-records.show', $enrollment->student_id) }}" aria-expanded="false">
                                <x-forms.icon src="{{ asset('images/student-record.png') }}" alt="Student Record" text="" />
                            </a>
                            

                            <a class="btn btn-primary btn-hover" title="Parents Information" href="{{ route('enrollments.parent_info', $enrollment->student_id) }}" aria-expanded="false">
                                <x-forms.icon src="{{ asset('images/parent.png') }}" alt="Parents Information" text="" />
                            </a>

                </td>
                <td>
                    <form method="POST" action="{{ route('enrollments.approve', $enrollment->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-hover" title="Approved">
                            <x-forms.icon src="{{ asset('images/approved.png') }}" alt="" text="" />
                        </button>
                    </form>
                </td>

            </tr>
        @endforeach
        @endisset
    </table>
    {{ $students->links() }}
</div>

@endsection
