@extends('layouts.template.app')

@section('content')

    <div class="text-center p-3">
        <h3 class="text-center">{{ $course }}</h3>
    </div>

    <div class="p-3">
    
        <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Teacher Name') }}</th>
                <th>{{ __('Semester Name') }}</th>
                <th>{{ __('Academic Year') }}</th>


        </tr>
            @isset($course_details)
                @php
                    $getLastSerialNo = getLastSerialNo($course_details);
                @endphp

                @foreach ($course_details as $key => $course_detail)
                    <tr>
                        <td>{{ $getLastSerialNo+ $key + 1 }}</td>
                        <td>
                            {{ $course_detail->teacher->teacher_name }}
                        </td>
                        <td>
                            {{ $course_detail->semester->name ?? 'N/A'}}
                        </td>
                        <td>
                            {{ $course_detail->academicYear->name }}
                        </td>
                    </tr>
                @endforeach
             @endisset
        </table>
        {{ $course_details->links() }}
    </div>

@endsection
