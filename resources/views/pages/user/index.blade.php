@extends('layouts.template.app')

@section('content')

    <div class="text-center p-3">
        <h3 class="text-center">{{ __('User Lists') }}</h3>
    </div>

    @if (isSuperAdmin())
        @include('pages.user.forms.filter')
    @endif

    <div class="p-3">
        @if (isSuperAdmin())
            <a href="{{ route('users.create') }}" class="btn btn-success btn-hover" id="btn-create-edit">{{ __('New User') }}
                <i class="fa-solid fa-circle-plus"></i></a>
        @endif

        <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Name') }}</th>
                <th>{{ __('Role') }}</th>
                <th>{{ __('Email') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Action') }}</th>
            </tr>
            @isset($users)
                @php
                    $getLastSerialNo = getLastSerialNo($users);
                @endphp

                @foreach ($users as $key => $user)
                    <tr>
                        <td>{{ $getLastSerialNo + $key + 1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->roles()->first()->name ?? '-' }}</td>
                        
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="@if ($user->status == 'active') text-success @else  text-danger @endif">
                                {{ $user->status }}
                            </span>
                        </td>
                        <td>
                            @if (isSuperAdmin())
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-warning btn-hover fast-title',
                                    'url' => route('users.edit', $user->id),
                                    'type' => 'edit',
                                    'title' => 'Edit',
                                ]" />
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-info btn-hover fast-title',
                                    'url' => route('user_permission.create', ['user' => $user->id]),
                                    'type' => 'permission',
                                    'title' => 'Permission',
                                ]" />
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-danger btn-hover fast-title delete-data',
                                    'url' => route('users.delete', $user->id),
                                    'type' => 'delete',
                                    'title' => 'Delete',
                                ]" />
                            @endif
                        </td>
                    </tr>
                @endforeach
            @endisset
        </table>
        {{ $users->links() }}
    </div>

@endsection
