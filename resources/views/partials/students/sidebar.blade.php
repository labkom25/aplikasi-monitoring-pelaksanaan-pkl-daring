<div class="sidebar-wrapper">
    <div>
        <div class="logo-wrapper"><a href="{{ route('student.home') }}"><img class="img-fluid for-light"
                    src="https://academy.edutipa.com/public/images/20231122091203-light_logo352.png" width="100" alt=""><img
                    class="img-fluid for-dark" src="https://academy.edutipa.com/public/images/20231122091203-light_logo352.png" width="100"
                    alt=""></a>
            <div class="back-btn"><i class="fa fa-angle-left"></i></div>
            <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i></div>
        </div>
        <div class="logo-icon-wrapper"><a href="{{ route('student.home') }}"><img class="img-fluid"
                    src="https://academy.edutipa.com/public/images/20231122091203-light_logo352.png" width="100" alt=""></a></div>
        <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
            <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                    <li class="back-btn"><a href="{{ route('student.home') }}"><img class="img-fluid"
                                src="https://academy.edutipa.com/public/images/20231122091203-light_logo352.png" width="100" alt=""></a>
                        <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2"
                                aria-hidden="true"></i></div>
                    </li>
                    <li class="sidebar-main-title">
                        <div>
                            <h6>Halaman Utama</h6>
                            <p>Dashboard & Overview</p>
                        </div>
                    </li>
                    <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                            href="{{ route('student.home') }}"><i data-feather="home">
                            </i><span>Dashboard</span></a></li>
                    <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                            href="{{ route('student.attendances') }}"><i data-feather="refresh-ccw">
                            </i><span>Log Absen</span></a></li>
                    <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                            href="{{ route('student.jurnals.index') }}"><i data-feather="edit-2">
                            </i><span>Jurnal Harian</span></a></li>
                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </nav>
    </div>
</div>
