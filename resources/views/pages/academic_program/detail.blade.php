@extends('layouts.template.app')

@section('content')

    <div class="text-center p-3">
        <h3 class="text-center">{{ $academic_program }}</h3>
    </div>

    <div class="p-3">
    
        <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('သင်တန်းအမည်') }}</th>

            </tr>
            @isset($academic_program_details)
                @php
                    $getLastSerialNo = getLastSerialNo($academic_program_details);
                @endphp

                @foreach ($academic_program_details as $key => $academic_program_detail)
                    <tr>
                        <td>{{ $getLastSerialNo+ $key + 1 }}</td>
                        <td>
                            {{ $academic_program_detail->academicLevel->level_name }}

                    </tr>
                @endforeach
             @endisset
        </table>
        {{ $academic_program_details->links() }}
    </div>

@endsection
