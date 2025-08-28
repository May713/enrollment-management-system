@extends('layouts.template.app')

@section('content')

    <div class="text-center p-3">
        <h3 class="text-center">{{ __('Department List') }}</h3>
    </div>

    @if (isSuperAdmin())
        @include('pages.backend.department.forms.filter')
    @endif

    <div class="p-3">
        @if (isSuperAdmin())
            <a href="{{ route('departments.create') }}" class="btn btn-success btn-hover" id="btn-create-edit">{{ __('New Department') }}
                <i class="fa-solid fa-circle-plus"></i></a>
        @endif

        <table class="table table-bordered mt-2">
            <tr>
                <th class="">{{ __('No.') }}</th>
                <th class="">{{ __('Name') }}</th>
                <th class="">{{ __('Description') }}</th>
                <th class="">{{ __('Head of Department') }}</th>
                <th class="">{{ __('Room No') }}</th>
                <th class="col-2">{{ __('Action') }}</th>
            </tr>
            @isset($departments)
                @php
                    $getLastSerialNo = getLastSerialNo($departments);
                @endphp

                @foreach ($departments as $key => $department)
                    <tr>
                        <td>{{ $getLastSerialNo + $key + 1 }}</td>
                        <td>{{ $department->department_name }}</td>
                        
                        <td>{{ $department->description }}</td>

                        <td>{{ $department->head_of_department }}</td>
                        
                        <td>{{ $department->room_no }}</td>
                        <td>
                            @if (isSuperAdmin())
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-primary btn-hover fast-title',
                                    'url' => route('departments.edit', $department->id),
                                    'type' => 'edit',
                                    'title' => 'Edit',
                                ]" />
                                
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-danger btn-hover fast-title delete-data',
                                    'url' => route('departments.delete', $department->id),
                                    'type' => 'delete',
                                    'title' => 'Delete',
                                ]" />
                            @endif
                        </td>
                    </tr>
                @endforeach
            @endisset
        </table>
        {{ $departments->links() }}
    </div>

@endsection
