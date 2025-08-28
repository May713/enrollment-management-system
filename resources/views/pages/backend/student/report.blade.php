@extends('layouts.template.app')

@section('content')

    <div class="text-center p-3">
        <h3 class="text-center">{{ __('Department Lists') }}</h3>
    </div>


    <div class="p-3">
        <h2>TODO:: Create Button For Excel Export  with Modal Box</h2>
    <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Name') }}</th>
                <th>{{ __('Description') }}</th>
                <th>{{ __('Head of Department') }}</th>
                <th>{{ __('Location') }}</th>
                <th>{{ __('Action') }}</th>
            </tr>
        </table>
    </div>
@endsection
