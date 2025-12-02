<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
</head>

<body @if (Request::is('auth/v1/home') || Request::is('admint/home')) onload="startTime()" @endif>
    <!-- loader starts-->
    <div class="loader-wrapper">
        <div class="loader-index"><span></span></div>
        <svg>
            <defs></defs>
            <filter id="goo">
                <fegaussianblur in="SourceGraphic" stddeviation="11" result="blur"></fegaussianblur>
                <fecolormatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="goo">
                </fecolormatrix>
            </filter>
        </svg>
    </div>
    <!-- loader ends-->
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends-->
    <!-- page-wrapper Start-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
        <!-- Page Header Start-->
        <div class="page-header">
            @auth('web')
                @include('partials.admin.nav')
            @endauth

            @auth('student')
                @include('partials.students.nav')
            @endauth
        </div>
        <!-- Page Header Ends -->
        <!-- Page Body Start-->
        <div class="page-body-wrapper">
            <!-- Page Sidebar Start-->
            @auth('web')
                @include('partials.admin.sidebar')
            @endauth

            @auth('student')
                @include('partials.students.sidebar')
            @endauth
            <!-- Page Sidebar Ends-->
            <div class="page-body">
                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            @yield('breadcrumb')
                        </div>
                    </div>
                </div>
                <!-- Container-fluid starts-->
                <div class="container-fluid">
                    @yield('content')
                </div>
                <!-- Container-fluid Ends-->
            </div>

            @include('partials.footer')

            <!-- <a href="https://api.whatsapp.com/send?phone=6283120847424&text=Assalamualaikum,%20Saya%20ingin%20menanyakan%20tentang%20website%20PKL%20SMKN%204%20Kuningan"
                class="float" target="_blank">
                <i class="fa fa-whatsapp my-float"></i>
            </a> -->
        </div>
    </div>

    @include('partials.scripts')
</body>

</html>
