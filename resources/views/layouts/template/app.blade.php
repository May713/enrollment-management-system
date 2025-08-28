<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="post market surveillance">
    <meta name="author" content="SMS">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('css/images/blogo1.png') }}">
    <!-- {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css"> --}} -->
    <title>Enrollment System</title>
    <link href="{{ asset('css/all.css') }}" rel="stylesheet">
</head>

<body>
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <div id="main-wrapper"  class="common">
        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md" >
                <div class="navbar-header" data-logobg="skin5">
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i class="ti-menu ti-close"></i></a>
                    <a href="" class="navbar-brand align-items-center" >
                        <img src="{{asset('images/university_logo.png')}}" width="50px;" height="50px;" alt="sitelog" />
                        <span class="pl-3">
                            <h5 class="ms-2 text-white">Enrollment</h5>
                            <h5 class="ms-2 text-white">Management System</h5>
                        </span>
                    </a>
                    <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i class="ti-more"></i></a>
                </div>
                @include('layouts.template.header')            
            </nav>
        </header>
        <aside class="left-sidebar" style="transition-duration: 400ms;" data-sidebarbg="skin5">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav" class="" style="background:#417caf;">
                        @include('layouts.template.sidebar')
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
            <div class="page-wrapper">
                <div class="container-fluid">
                    @if(1 === auth()->user()->id || session('is_technical_user') )
                        @include('pages.auth.view-as-selected')
                    @endif
                    <!-- Content Input-->
                    <div class="shadow p-1 main-content">
                        @include('layouts.template.message')
                        @yield('content')
                    </div>
                </div>
            </div>
    </div>
    <!-- script -->
    <script src="{{ asset('js/all.js') }}"></script>

    @if (Session::has('success'))
        <script>
            $(document).ready(function() {
                toastr.options.positionClass = 'toast-bottom-right';
                toastr.success('{{Session::get("success")}}')
            });
        </script>
    @endif

    @if (Session::has('error'))
        <script>
            $(document).ready(function() {
                toastr.error('{{Session::get("error")}}')
            });
        </script>
    @endif

    @yield('js')
    <!-- end script -->

</body>

</html>
