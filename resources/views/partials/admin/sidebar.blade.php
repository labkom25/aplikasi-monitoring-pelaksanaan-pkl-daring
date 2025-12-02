<div class="sidebar-wrapper">
    <div>
        <div class="logo-wrapper"><a href="{{ route('admin.home') }}"><img class="img-fluid for-light"
                    src="https://academy.edutipa.com/public/images/20231122091203-light_logo352.png" width="100"
                    alt=""><img class="img-fluid for-dark"
                    src="https://academy.edutipa.com/public/images/20231122091203-light_logo352.png" width="100"
                    alt=""></a>
            <div class="back-btn"><i class="fa fa-angle-left"></i></div>
            <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i></div>
        </div>
        <div class="logo-icon-wrapper"><a href="{{ route('admin.home') }}"><img class="img-fluid"
                    src="https://academy.edutipa.com/public/images/20231122091203-light_logo352.png" width="100"
                    alt=""></a></div>
        <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
            <div id="sidebar-menu">
                <ul class="sidebar-links pb-4" id="simple-bar">
                    <li class="back-btn"><a href="{{ route('admin.home') }}"><img class="img-fluid"
                                src="https://academy.edutipa.com/public/images/20231122091203-light_logo352.png"
                                width="100" alt=""></a>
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
                    @role('Admin')
                        <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                                href="{{ route('admin.class-mains.index') }}"><i data-feather="hash">
                                </i><span>Data Nomor Kelas</span></a></li>
                        <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                                href="{{ route('admin.majors.index') }}"><i data-feather="align-center">
                                </i><span>Data Jurusan</span></a></li>
                        <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                                href="{{ route('admin.rombels.index') }}"><i data-feather="align-left">
                                </i><span>Data Rombel</span></a></li>
                        <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                                href="{{ route('admin.class-rooms.index') }}"><i data-feather="command">
                                </i><span>Data Kelas</span></a></li>
                        <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                                href="{{ route('admin.students.index') }}"><i data-feather="user">
                                </i><span>Data Siswa</span></a></li>
                        <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                                href="{{ route('admin.mentors.index') }}"><i data-feather="user">
                                </i><span>Data Mentor</span></a></li>
                        <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                                href="{{ route('admin.mentor-students.index') }}"><i data-feather="user">
                                </i><span>Data Siswa & Mentor</span></a></li>
                        <!-- <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                                                                    href="{{ route('admin.field-work-of-practices.index') }}"><i data-feather="user">
                                                                    </i><span>Data Tempat PKL</span></a></li>
                                                            <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                                                                    href="{{ route('admin.visitors.index') }}"><i data-feather="map-pin">
                                                                    </i><span>Data Pengunjung Website</span></a></li> -->
                    @endrole
                    <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                            href="{{ route('admin.check-ins.index') }}"><i data-feather="map-pin">
                            </i><span>Data Absen Masuk</span></a></li>
                    <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                            href="{{ route('admin.check-outs.index') }}"><i data-feather="map-pin">
                            </i><span>Data Absen Keluar</span></a></li>
                    <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                            href="{{ route('admin.jurnals.index') }}"><i data-feather="edit-2">
                            </i><span>Data Jurnal Harian</span></a></li>
                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </nav>
    </div>
</div>
