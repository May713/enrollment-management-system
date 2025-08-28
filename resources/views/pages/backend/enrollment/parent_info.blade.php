@extends('layouts.template.app')

@section('content')

<div class="text-center p-3">
    <h3 class="text-center">{{ __('Parents Information of ') }} {{ $student->name }}</h3>
</div>

<div class="p-3">
    <table class="table table-bordered mt-2">
        <tr>
            <th>{{ __('Name') }}</th>
            <th>{{ __('Email') }}</th>
            <th>{{ __('Phone') }}</th>
            <th>{{ __('Address') }}</th>
            <th>{{ __('Relationship') }}</th>
            <th>{{ __('Job') }}</th>
        </tr>

        @foreach ($parents as $parent)
            <tr>
                <td>{{ $parent->name }}</td>
                <td>{{ $parent->email }}</td>
                <td>{{ $parent->phone }}</td>
                <td>{{ $parent->address }}</td>
                <td>{{ $parent->relationship }}</td>
                <td>{{ $parent->job }}</td>
            </tr>
        @endforeach
    </table>
    <a href="{{ route('enrollments.list') }}" class="btn btn-secondary mb-3">Back</a>
</div>

@endsection
