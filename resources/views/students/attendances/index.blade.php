@extends('layouts.main')

@section('title', 'Log Absen')

@section('breadcrumb')
    <div class="col-6">
        <h3>Log Absen</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('student.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active">Log Absen</li>
        </ol>
    </div>
@endsection

@section('content')
    <div class="row">
        <!-- Zero Configuration  Starts-->
        <div class="col-sm-12">
            <div class="row">
                <div class="col-6 m-2">
                    <a class="btn btn-primary" href="{{ route('student.home') }}"><i class="fa fa-arrow-left"></i> Kembali
                        Ke Halaman Utama</a>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5>Log Absen</h5><span>Daftar Log Absensi</span>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item"><a class="nav-link active fw-bold text-decoration-underline" id="log-absen-tab"
                                data-bs-toggle="tab" href="#log-absen" role="tab" aria-controls="log-absen"
                                aria-selected="true">Log
                                Absensi</a></li>
                        <li class="nav-item"><a class="nav-link fw-bold text-decoration-underline" id="photo-absen-tabs"
                                data-bs-toggle="tab" href="#photo-absen" role="tab" aria-controls="photo-absen"
                                aria-selected="false">Foto
                                Absensi</a></li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="log-absen" role="tabpanel"
                            aria-labelledby="log-absen-tab">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Log Absensi</h5><span>Daftar Absensi Harian Selama Praktik Kerja Lapangan</span>
                                    {{-- <a href="{{ route('student.attendances.export') }}" target="_blank" class="btn btn-secondary mt-3">Export Data</a> --}}
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="display" id="basic-1">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Tanggal</th>
                                                    <th>Absensi Masuk</th>
                                                    <th>Absensi Keluar</th>
                                                    <th>Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($checkIns as $checkIn)
                                                    <tr>
                                                        <th>{{ $loop->iteration }}</th>
                                                        <td>
                                                            {{ \Carbon\Carbon::parse($checkIn->created_at)->isoFormat('dddd, DD MMMM Y') }}
                                                        </td>
                                                        @if ($checkIn->description == 'ABSENT')
                                                            <td>Tidak Ada</td>
                                                        @else
                                                            <td>
                                                                {{ $checkIn->created_at ? \Carbon\Carbon::parse($checkIn->created_at)->isoFormat('HH:mm:ss') : 'Tidak Ada' }}
                                                            </td>
                                                        @endif
                                                        <td>
                                                            {{ $checkIn->CheckOut ? \Carbon\Carbon::parse($checkIn->CheckOut->created_at)->isoFormat('HH:mm:ss') : 'Tidak Ada' }}
                                                        </td>
                                                        @if ($checkIn->description == 'PRESENT')
                                                            <td>Hadir</td>
                                                        @elseif($checkIn->description == 'LATE')
                                                            <td>Terlambat</td>
                                                        @elseif($checkIn->description == 'SICK')
                                                            <td>Sakit</td>
                                                        @elseif($checkIn->description == 'PERMISSION')
                                                            <td>Izin</td>
                                                        @elseif($checkIn->description == 'HOLIDAY')
                                                            <td>Libur</td>
                                                        @elseif($checkIn->description == 'ABSENT')
                                                            <td>Tanpa Keterangan</td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="photo-absen" role="tabpanel" aria-labelledby="photo-absen-tab">
                            <div class="table-responsive">
                                <table class="display" id="basic-2">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Absensi Masuk</th>
                                            <th>Absensi Keluar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($checkIns as $checkIn)
                                            @if ($checkIn->description != 'ABSENT')
                                                <tr>
                                                    <th>{{ $loop->iteration }}</th>
                                                    <td>
                                                        {{ \Carbon\Carbon::parse($checkIn->created_at)->isoFormat('dddd, DD MMMM Y') }}
                                                    </td>
                                                    @if ($checkIn->created_at)
                                                        @if ($checkIn->description == 'PRESENT' || $checkIn->description == 'SICK')
                                                            <td><img src="{{ Storage::disk('s3')->url('pkl/attendances/check-ins/' . $checkIn->photo) }}"
                                                                    alt="{{ auth()->user()->name }}" width="100"></td>
                                                        @else
                                                            <td><img src="{{ Storage::disk('s3')->url('pkl/assets/images/' . $checkIn->photo) }}"
                                                                    alt="{{ auth()->user()->name }}" width="100"></td>
                                                        @endif
                                                    @else
                                                        <td>Tidak Ada </td>
                                                    @endif
                                                    @if ($checkIn->CheckOut)
                                                        @if ($checkIn->description == 'PRESENT')
                                                            <td><img src="{{ Storage::disk('s3')->url('pkl/attendances/check-outs/' . $checkIn->CheckOut->photo) }}"
                                                                    alt="{{ auth()->user()->name }}" width="100"></td>
                                                        @else
                                                            <td><img src="{{ Storage::disk('s3')->url('pkl/assets/images/' . $checkIn->CheckOut->photo) }}"
                                                                    alt="{{ auth()->user()->name }}" width="100"></td>
                                                        @endif
                                                    @else
                                                        <td>Tidak Ada </td>
                                                    @endif
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
