<div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
    <ul class="navbar-nav float-left mr-auto">
        <li class="nav-item d-none d-md-block"><a class="nav-link sidebartoggler waves-effect waves-light text-light" href="javascript:void(0)" data-sidebartype="mini-sidebar"><i class="fa-solid fa-bars font-17"></i></a></li>
    </ul>
    <ul class="navbar-nav float-right">
        
        <li class="nav-item">
            <!-- <a class="nav-link dropdown-toggle waves-effect waves-dark text-light" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="fa-solid fa-bell"></i>
                @if(count(getAllNoti()) != 0) {!! countNoti(count(getAllNoti())) !!} @endif
            </a> -->
            <div class="dropdown-menu dropdown-menu-right noti-dropdrown">
                @foreach(getAllNoti()??[] as $noti)
                <a href="{{ $noti->redirect_url }}">
                <button class="dropdown-item" type="button">
                    <strong>
                        {{  $noti->user->name  }}

                        @if($role = $noti->user->roles->first())
                            ( {{ $role->name }} ) 
                        @endif
                    </strong>
                    <br>
                    {{ $noti->message }}
                </button>
                </a>
                <hr>
                @endforeach
            </div>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle waves-effect pro-pic text-light" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa-solid fa-circle-user"></i></a>
            <div class="dropdown-menu dropdown-menu-right user-dd animated">
                <div class="dropdown-divider"></div>
                <div class="p-l-30 p-10"><a href="javascript:void(0)" class="btn btn-sm btn-success btn-rounded">{{ Auth::user()->name }}</a></div>
                <a class="dropdown-item" href="{{ route('user.logout') }}"><i class="fa fa-power-off m-r-5 m-l-5"></i> Logout</a>
            </div>
        </li>
    </ul>
</div>