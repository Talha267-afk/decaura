<div class="navbar-custom">
    <ul class="list-unstyled topnav-menu float-right mb-0">


@php
    $name = App\Models\Admin::first();
@endphp
        <li class="dropdown notification-list">
            <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <img src="{{asset('admin')}}/assets/images/users/avatar-1.jpg" alt="user-image" class="rounded-circle">
                <span class="d-none d-sm-inline-block ml-1">Awais</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                <!-- item-->
                <div class="dropdown-header noti-title">
                    <h6 class="text-overflow m-0">Welcome !</h6>
                </div>

                <!-- item-->
                <a href="{{route('admin.settings')}}" class="dropdown-item notify-item">
                    <i class="mdi mdi-account-outline"></i>
                    <span>Settings</span>
                </a>



                <div class="dropdown-divider"></div>

                <!-- item-->
                @if(Auth::guard('admin')->check())
                <a href="{{route('admin.logout')}}" class="dropdown-item notify-item">
                    <i class="mdi mdi-logout-variant"></i>
                    <span>Logout</span>
                </a>
                @endif


            </div>
        </li>



    </ul>

    <!-- LOGO -->
    <div class="logo-box">
        <a href="{{route('admin.dashboard')}}" class="logo text-center">
            <span class="logo-lg">
                <img src="{{asset('admin')}}/assets/images/logo-light.png" alt="" height="50">
            </span>
            <span class="logo-sm">
                <img src="{{asset('admin')}}/assets/images/logo-sm.png" alt="" height="40">
            </span>
        </a>
    </div>

    <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
        <li>
            <button class="button-menu-mobile waves-effect">
                <i class="mdi mdi-menu"></i>
            </button>
        </li>







    </ul>
</div>
