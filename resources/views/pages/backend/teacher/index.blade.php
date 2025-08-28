@extends('layouts.template.app')

@section('content')

    <div class="text-center p-3">
        <h3 class="text-center">{{ __('Teacher Lists') }}</h3>
    </div>

    @if (isSuperAdmin())
        @include('pages.backend.teacher.forms.filter')
    @endif

    <div class="p-3">
        @if (isSuperAdmin())
            <a href="{{ route('teachers.create') }}" class="btn btn-success btn-hover" id="btn-create-edit">{{ __('New Teacher') }}
                <i class="fa-solid fa-circle-plus"></i></a>
        @endif

        <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                
                <th>{{ __('Teacher Name') }}</th>
                <th>{{ __('Department Name') }}</th>
                <th>{{ __('Date of Birth') }}</th>
                <th>{{ __('Email') }}</th>
                <th>{{ __('Phone') }}</th>
                <th>{{ __('Address') }}</th>
                <th>{{ __('Action') }}</th>
            </tr>
            @isset($teachers)
                @php
                    $getLastSerialNo = getLastSerialNo($teachers);
                @endphp

                @foreach ($teachers as $key => $teacher)
                    <tr>
                        <td>{{ $getLastSerialNo + $key + 1 }}</td>
                        
                        <td>{{ $teacher['teacher_name'] }}</td>
                        <td>{{ $teacher['department_name'] }}</td>
                        <td>{{ $teacher['date_of_birth'] }}</td>
                        <td>{{ $teacher['email'] }}</td>
                        <td>{{ $teacher['phone'] }}</td>
                        <td>{{ $teacher['address'] }}</td>
                        <td>
                            @if (isSuperAdmin())
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-primary btn-hover fast-title',
                                    'url' => route('teachers.edit', $teacher['id']),
                                    'type' => 'edit',
                                    'title' => 'Edit',
                                ]" />
                                
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-danger btn-hover fast-title delete-data',
                                    'url' => route('teachers.delete', $teacher['id']),
                                    'type' => 'delete',
                                    'title' => 'Delete',
                                ]" />
                            @endif
                        </td>
                    </tr>
                @endforeach
            @endisset
        </table>
        {{ $teachers->links() }}
    </div>

@endsection
