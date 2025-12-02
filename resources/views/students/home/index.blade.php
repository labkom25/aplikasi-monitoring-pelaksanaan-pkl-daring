@extends('layouts.main')

@section('title', 'Home')

@section('breadcrumb')
    <div class="col-6">
        <h3>Dashboard</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('student.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </div>
@endsection

@section('content')
    <div class="row second-chart-list third-news-update">
        <div class="col-xl-4 col-lg-12 xl-50 morning-sec box-col-12">
            <div class="card profile-greeting">
                <div class="card-body pb-0">
                    <div class="media">
                        <div class="media-body">
                            <div class="greeting-user">
                                <h4 class="f-w-600 font-primary" id="greeting">Good Morning</h4>
                                <h5>{{ auth()->user()->name }}</h5>
                                <p>{{ auth()->user()->ClassRoom->ClassMain->name . ' ' . auth()->user()->ClassRoom->Major->name . ' ' . auth()->user()->ClassRoom->Rombel->number }}
                                </p>
                            </div>
                        </div>
                        <div class="badge-groups">
                            <div class="badge f-10"><i class="me-1" data-feather="clock"></i><span id="txt"></span>
                            </div>
                        </div>
                    </div>
                    <div class="cartoon"><img class="img-fluid"
                            src="{{ Storage::disk('s3')->url('pkl/assets/images/dashboard/cartoon.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-12 box-col-12 xl-50">
            <div>
                <div class="card">
                    <div class="card-header">
                        <h5>Absensi Hari Ini</h5>
                    </div>
                    <div class="card-body">
                        <div class="activity-media">
                            <div class="media">
                                <div class="recent-circle bg-primary"></div>
                                <div class="media-body">
                                    <h6 class="f-18 font-roboto">
                                        {{ $todayNormalFormat }}
                                    </h6>
                                    <p>Absensi Masuk : {{ $checkInTime }}</p>
                                    <p>Absensi Pulang : {{ $checkOutTime }}</p>
                                    <p>Keterangan : {{ $description ?? 'Belum Melakukan Absensi' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-12 xl-100 dashboard-sec box-col-12">
        <div class="card earning-card">
            <div class="card-body p-0">
                <div class="row m-0">
                    <div class="col-xl-9 p-0">
                        <div class="row border-top m-0">
                            <div class="col-xl-4 ps-0 col-md-6 col-sm-6">
                                @if ($checkInStatus)
                                    <a onclick="javascript:void(0)"
                                        class="d-flex justify-content-between align-items-center text-muted">
                                    @else
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#absen-masuk"
                                            class="d-flex justify-content-between align-items-center">
                                @endif
                                <div class="media p-0">
                                    <div class="media-left"><i class="icofont icofont-login"></i>
                                    </div>
                                    <div class="media-body mt-2">
                                        <h6>Absensi Masuk</h6>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-xl-4 col-md-6 col-sm-6">
                                @if ($checkOutStatus)
                                    <a onclick="javascript:void(0)"
                                        class="d-flex justify-content-between align-items-center text-muted">
                                    @else
                                        @if (
                                            $description == 'Sakit' ||
                                                $description == 'Izin' ||
                                                $description == 'Libur' ||
                                                $description == 'Tanpa Keterangan' ||
                                                is_null($checkInStatus))
                                            <a onclick="javascript:void(0)"
                                                class="d-flex justify-content-between align-items-center text-muted">
                                            @else
                                                @if ($jurnalStatus)
                                                    <a href="#" data-bs-toggle="modal" data-bs-target="#absen-pulang"
                                                        id="absen-pulang-btn"
                                                        class="d-flex justify-content-between align-items-center">
                                                    @else
                                                        <a href="#" id="belum-isi-jurnal"
                                                            class="d-flex justify-content-between align-items-center">
                                                @endif
                                        @endif
                                @endif
                                <div class="media p-0">
                                    <div class="media-left bg-secondary"><i class="icofont icofont-logout"></i></div>
                                    <div class="media-body mt-2">
                                        <h6>Absen Pulang</h6>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-xl-4 col-md-12 pe-0">
                                <a href="{{ route('student.attendances') }}"
                                    class="d-flex justify-content-between align-items-center">
                                    <div class="media p-0">
                                        <div class="media-left bg-info"><i class="icofont icofont-history"></i>
                                        </div>
                                        <div class="media-body mt-2">
                                            <h6>Log Absen</h6>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Content Start -->
    <div class="modal fade" id="absen-masuk" tabindex="-1" aria-labelledby="absen-masuk-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded shadow border-0">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title" id="absen-masuk-title">Absen Masuk</h5>
                    <button type="button" class="btn btn-icon btn-close" data-bs-dismiss="modal" id="close-modal"><i
                            class="uil uil-times fs-4 text-dark"></i></button>
                </div>
                <form>
                    <div class="modal-body">
                        <div class="p-3 rounded box-shadow">
                            <div id="alert"></div>

                            <div id="foto-absen-masuk">
                                <h5 id="title-foto-absen-masuk">Foto :</h5>
                                <video autoplay playsinline muted id="video" class="w-100"></video>

                                <canvas id="canvas" class="d-none"></canvas>
                                {{-- <center><canvas id="canvas"></canvas></center> --}}

                                <img id="photo" alt="The screen capture will appear in this box." class="d-none">

                                <video autoplay playsinline muted id="video-sakit" class="w-100"></video>

                                <canvas id="canvas-sakit" class="d-none"></canvas>
                            </div>

                            <h6>Keterangan <span class="text-danger">*</span></h6>
                            <div class="custom-control custom-radio custom-control-inline">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" value="PRESENT" type="radio" name="description"
                                        id="inputAbsenHadir" required>
                                    <label class="form-check-label" for="inputAbsenHadir">Hadir</label>
                                </div>
                            </div>

                            {{-- <div class="custom-control custom-radio custom-control-inline">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" value="LATE" type="radio" name="description"
                                        id="inputAbsenTerlambat" required>
                                    <label class="form-check-label" for="inputAbsenTerlambat">Terlambat</label>
                                </div>
                            </div> --}}

                            <div class="custom-control custom-radio custom-control-inline">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" value="SICK" type="radio" name="description"
                                        id="inputAbsenSakit" required>
                                    <label class="form-check-label" for="inputAbsenSakit">Sakit</label>
                                </div>
                            </div>

                            <div class="custom-control custom-radio custom-control-inline">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" value="PERMISSION" type="radio" name="description"
                                        id="inputAbsenIzin" required>
                                    <label class="form-check-label" for="inputAbsenIzin">Izin</label>
                                    </i>
                                </div>
                            </div>

                            <div class="custom-control custom-radio custom-control-inline">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" value="HOLIDAY" type="radio" name="description"
                                        id="inputAbsenLibur" required>
                                    <label class="form-check-label" for="inputAbsenLibur">Libur</label>
                                    </i>
                                </div>
                            </div>

                            <div id="form-alasan">
                                <h6>Alasan Izin <span class="text-danger">*</span></h6>
                                <input type="text" class="form-control" name="reason" id="reason">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary" id="submit-absen-masuk">Absen Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Content End -->

    <!-- Modal Content Start -->
    <div class="modal fade" id="absen-pulang" tabindex="-1" aria-labelledby="absen-pulang-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded shadow border-0">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title" id="absen-pulang-title">Absen Pulang</h5>
                    <button type="button" class="btn btn-icon btn-close" data-bs-dismiss="modal" id="close-modal"><i
                            class="uil uil-times fs-4 text-dark"></i></button>
                </div>
                <form>
                    <div class="modal-body">
                        <div class="p-3 rounded box-shadow">
                            <div id="alert-checkout"></div>

                            <input type="hidden" name="check_in_id"
                                value="{{ $checkInStatus ? $checkInStatus->id : 0 }}">

                            <h5>Foto :</h5>
                            <video autoplay playsinline muted id="video-pulang" class="w-100"></video>

                            <canvas id="canvas-pulang" class="d-none"></canvas>

                            <img id="photo-pulang" alt="The screen capture will appear in this box." class="d-none">

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary" id="submit-absen-pulang">Absen Pulang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Content End -->
@endsection

@push('script')
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/camvas.min.js') }}"></script>
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/pico.min.js') }}"></script>
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/lploc.min.js') }}"></script>
    <script>
        const CREATE_JURNAL = "{{ route('student.jurnals.create') }}";
        const CHECK_IN = "{{ route('student.check-in.store') }}";
        const CHECK_OUT = "{{ route('student.check-out.store') }}";
    </script>
    <script src="{{ asset('assets/js/student.js') }}"></script>
@endpush
