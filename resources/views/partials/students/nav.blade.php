<div class="header-wrapper row m-0">
    <div class="header-logo-wrapper col-auto p-0">
        <div class="logo-wrapper"><a href="index.html"><img class="img-fluid"
                    src="https://academy.edutipa.com/public/images/20231122091203-light_logo352.png" width="50" alt=""></a>
        </div>
        <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i></div>
    </div>
    <div class="left-header col horizontal-wrapper ps-0">
        <ul class="horizontal-menu">
            <li class="d-md-none mega-menu outside"><a class="nav-link" href="{{ route('student.logout') }}"
                    onclick=" event.preventDefault();
                document.getElementById('logout-form').submit();"><i
                        data-feather="log-out"></i><span>Log Out</span></a>
            </li>
        </ul>
    </div>
    <div class="nav-right col-8 pull-right right-header p-0">
        <ul class="nav-menus">
            <li>
                <div class="mode mt-1"><i class="fa fa-moon-o"></i></div>
            </li>
            <li class="maximize">
                <a data-toggle="tooltip" data-placement="bottom" title="Full Screen" class="text-dark" href="#!"
                    onclick="javascript:toggleFullScreen()">
                    <i data-feather="maximize"></i>
                </a>
            </li>
            <li class="profile-nav onhover-dropdown p-0 me-0">
                <div class="media profile-media"><img class="b-r-10"
                        src="{{ Storage::disk('s3')->url('pkl/assets/images/dashboard/profile.jpg') }}" alt="">
                    <div class="media-body"><span>{{ auth()->user()->name }}</span>
                        <p class="mb-0 font-roboto">
                            Kelas :
                            {{ auth()->user()->with('ClassRoom')->first()->ClassRoom->ClassMain->name }}
                            <i class="middle fa fa-angle-down"></i>
                        </p>
                    </div>
                </div>
                <ul class="profile-dropdown onhover-show-div">
                    <li>
                        <a href="{{ route('student.logout') }}"
                            onclick=" event.preventDefault();
                                        document.getElementById('logout-form').submit();">
                            <i data-feather="log-out"></i>
                            <span>Log out</span>
                        </a>
                    </li>
                    <form id="logout-form" action="{{ route('student.logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </ul>
            </li>
        </ul>
    </div>
</div>
