@extends('layouts.template.app')
@section('content')
        <div class="col-md-10 p-5">
            <div class="text-center pb-5"><h3><u>{{ __($title) }}</u></h3></div>
            @include('pages.backend.enrollment.forms.create')
        </div>
@endsection
