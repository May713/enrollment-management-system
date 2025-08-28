
<div class="h3-logo-row py-2">
  <div class="container">
      <div class="row align-items-center">
          <div class="col-md-2 col-sm-2 text-center">
              <img src="{{ asset('images/uni-logo.png') }}" alt="MCRD Logo">
          </div>
          <div class="col-md-8 col-sm-6 text-center" style="font-family: 'Pyidaungsu', sans-serif;">

              <div class="department">Enrollment Management System</div>

          </div>
      </div>
  </div>
</div>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: hsl(225, 62%, 45%);position: fixed; width: 100%; z-index: 1000;">
    <div class="container px-5">
      <!-- Navbar toggler button -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <i class="fas fa-bars"></i>
      </button>

      <!-- Navbar collapse content -->
      <div class="collapse navbar-collapse " id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item fs-5 me-4 mr-5 ">
            <a class="nav-link" href="{{ route('home') }}">
              <i class="fas fa-home"></i> 
            </a>
          </li>
          <li class="nav-item fs-5 me-4 mr-5">
            <a class="nav-link" href="{{ route('announcement') }}">Announcements</a>
          </li>
          <li class="nav-item fs-5 me-4">
              <a class="nav-link" href="{{ route('academic-programme') }}">
              Academic Programme
              </a>
          </li>
          <li class="nav-item fs-5 me-4 mr-5">
            <a class="nav-link" href="{{ route('history') }}">Background History</a>
          </li>
         
          <li class="nav-item fs-5 me-4 mr-5">
            <a class="nav-link" href="{{ route('contact-us') }}">Contact Us</a>
          </li>
          @if (isSuperAdmin())
          <li class="nav-item">
            {{-- <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a> --}}
          </li>
          @endif
        @guest
          <li class="nav-item">
            <a class="btn btn-outline-light me-2 mr-5 bg-primary" href="{{ route('website.login') }}">Login</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-info" href="{{ route('website.register') }}">Register</a>
          </li>
        @endguest

        @auth
        
            <li class="nav-item">
              <a class="btn btn-outline-light me-2 mr-5 bg-primary" href="{{ route('user.logout') }}">Logout</a>
            </li>
            @if (auth()->user()->user_type=='student')
                <li class="nav-item">
                  <a class="btn btn-info" href="{{ route('enrollments.index') }}">Enrollment</a>
                </li>
            @endif
       
        @endauth
          
        </ul>
      </div>
    </div>
  </nav>
  <style>
       /* Custom CSS */
       .h3-logo-row {
            background-color: #5f88e2;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        .department {
            position: relative;
            padding: 2px;
            font-weight: bold;
            margin-bottom: 5px;
            font-family: 'Arial', sans-serif;
            font-size: 40px;
            color: hsl(180, 24%, 93%);
            text-align: center;
        }
        .department:hover {
            transform: translateY(-5px);
        }
        .h3-logo-row img {
            width: 120px;
        }
        body {
            padding-top: 130px; /* Adjust padding to prevent content overlap */
        }
        /* Responsive adjustments */
        @media (max-width: 768px) {
            body {
                padding-top: 150px; /* Adjust padding for smaller screens */
            }
            .department {
                font-size: 30px; /* Adjust font size for smaller screens */
            }
        }
        @media (max-width: 576px) {
            body {
                padding-top: 170px; /* Adjust padding for extra small screens */
            }
            .department {
                font-size: 25px; /* Adjust font size for extra small screens */
            }
        }
    /* Custom CSS for hover effect */
    .nav-item:hover .dropdown-menu {
        display: block;
        margin-top: 0; /* Adjust the dropdown position */
    }
    .nav-link:hover {
        color: #0056b3; /* Change link color on hover */
    }
    .dropdown-menu {
        margin-top: 0; /* Prevent default margin */
    }
    .dropdown-item:hover {
            background-color: #0056b3; /* Highlight color */
            
        }
</style>