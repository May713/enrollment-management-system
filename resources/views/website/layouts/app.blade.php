<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="post market surveillance">
    <meta name="author" content="">
    <link rel="icon" type="images/png" sizes="16x16" href="{{ asset('css/images/blogo1.png') }}">
    <link href="{{ asset('css/all.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('bootstrap/all.min.css')}}">
    <!-- {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" /> --}} -->
    <link href="{{ asset('css/user/all.css') }}" rel="stylesheet">
    <link href="{{asset('css/toastr.min.css')}}" rel="stylesheet">

    <!-- {{-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> --}} -->

</head>
<body>
    <header>
        @include('website.layouts.navbar')   
    </header>

    @yield('content')

    <div class="container-fluid bg-white mt-5">
        @include('website.layouts.footer')
    </div>

    <!-- script -->
    <script src="{{asset('bootstrap/all.min.js')}}"></script>
    <script src="{{asset('js/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('js/toastr.min.js')}}"></script>
    <script src="{{ asset('js/all.js') }}"></script>

    @if(session()->has('success'))
        <script>
            toastr.success('{{session()->get('success')}}')
        </script>
    @endif
    @if(session()->has('warning'))
        <script>
            toastr.warning('{{session()->get('warning')}}')
        </script>
    @endif

    @if(session()->has('error'))
        <script>
            toastr.error('{{session()->get('error')}}')
        </script>
    @endif

    @yield('js')
    <!-- end script -->

</body>

</html>
