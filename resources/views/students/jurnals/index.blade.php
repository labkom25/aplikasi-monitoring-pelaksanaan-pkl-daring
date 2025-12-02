@extends('layouts.main')

@section('title', 'Jurnal Harian')

@section('breadcrumb')
    <div class="col-6">
        <h3>Jurnal Harian</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('student.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active">Jurnal Harian</li>
        </ol>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-6 m-2">
                    <a class="btn btn-primary" href="{{ route('student.home') }}"><i class="fa fa-arrow-left"></i> Kembali
                        Ke Halaman Utama</a>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Rekap Jurnal Harian</h4>
                </div>
                <div class="card-body">
                    <form target="_blank" action="{{ route('student.jurnals.recap') }}" method="POST">
                        @csrf

                        <div class="mb-3 row">
                            <label class="col-form-label col-md-2">Dari Tanggal <span class="text-danger">*</span></label>
                            <div class="col-md-3">
                                <input type="date" name="start_date" id="start-date"
                                    class="form-control @error('start_date') is-invalied @enderror">
                            </div>
                            @error('start_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                            <label class="col-form-label col-md-2">Sampai Tanggal <span class="text-danger">*</span></label>
                            <div class="col-md-3">
                                <input type="date" name="end_date" id="end-date"
                                    class="form-control @error('end_date') is-invalied @enderror">
                            </div>
                            @error('end_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Rekap</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5>Jurnal Harian</h5><span>Daftar Jurnal Harian Selama Praktik Kerja Lapangan</span>
                    <a href="{{ route('student.jurnals.create') }}" class="btn btn-success mt-3">Tambah Data
                        +</a>
                    {{-- <a href="{{ route('student.jurnals.export') }}" target="_blank" class="btn btn-secondary mt-3">Export Data</a> --}}
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Foto Kegiatan</th>
                                    <th>Pekerjaan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jurnals as $jurnal)
                                    <tr>
                                        <th>{{ $loop->iteration }}</th>
                                        <td>
                                            {{ \Carbon\Carbon::parse($jurnal->created_at)->isoFormat('dddd, DD MMMM Y') }}
                                        </td>
                                        <td>
                                            @if ($jurnal->Student->CheckIn->description == 'PRESENT')
                                                <img src="{{ Storage::disk('s3')->url('pkl/activities/' . $jurnal->photo) }}"
                                                    alt="{{ $jurnal->Student->name }} Jurnal" class="img-fluid"
                                                    width="100">
                                            @else
                                                <img src="{{ Storage::disk('s3')->url('pkl/assets/images/' . $jurnal->photo) }}"
                                                    alt="{{ $jurnal->Student->name }} Jurnal" class="img-fluid"
                                                    width="100">
                                            @endif
                                        </td>
                                        <td>
                                            {!! Str::limit(strip_tags($jurnal->work), 50, '...') !!}
                                        </td>
                                        <td>
                                            @if ($jurnal->status == 'APPROVED')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif ($jurnal->status == 'REJECTED')
                                                <span class="badge bg-danger">Ditolak</span>
                                                <div class="text-danger mt-1">
                                                    <strong>Alasan:</strong> {{ $jurnal->reject_reason }}
                                                </div>
                                            @else
                                                <span class="badge bg-warning">Menunggu Persetujuan Mentor</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($jurnal->status == 'REJECTED')
                                                <a href="{{ route('student.jurnals.edit', ['jurnal' => $jurnal]) }}"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Data"
                                                    class="btn btn-success">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
