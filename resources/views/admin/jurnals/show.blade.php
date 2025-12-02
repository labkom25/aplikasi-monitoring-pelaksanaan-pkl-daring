@extends('layouts.main')

@section('title', 'Data Jurnal Harian ' . $jurnal->Student->name)

@push('style')
    <link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/vendors/summernote.css') }}">
@endpush

@section('breadcrumb')
    <div class="col-6">
        <h3>Data Jurnal Harian {{ $jurnal->Student->name }}</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active">Data Jurnal Harian {{ $jurnal->Student->name }}</li>
        </ol>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-6 m-2">
                    <a class="btn btn-primary" href="{{ route('admin.jurnals.index') }}"><i class="fa fa-arrow-left"></i>
                        Kembali
                        Ke Data Jurnal Harian</a>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <form class="theme-form mega-form">
                        <div class="mb-3">
                            <label class="col-form-label">Pekerjaan <span class="text-danger">*</span></label>
                            <div class="form-control" name="work" contenteditable="false">
                                {!! $jurnal->work !!}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="col-form-label" for="photo">Foto Kegiatan Hari Ini</label><br>
                            <img src="{{ Storage::disk('s3')->url('pkl/activities/' . $jurnal->photo) }}" class="img-fluid"
                                alt="{{ auth()->user()->name }}" width="200">
                        </div>
                    </form>

                    @if ($jurnal->status == 'IN_REVIEW')
                        <div class="d-flex gap-2">
                            <!-- Form Approve -->
                            <form action="{{ route('admin.jurnals.approve', $jurnal) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success">Terima Jurnal</button>
                            </form>

                            <!-- Tombol Tolak -->
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                data-bs-target="#modal-reject">Tolak Jurnal</button>
                        </div>
                    @elseif ($jurnal->status == 'REJECTED')
                        <div class="alert alert-danger mt-3">
                            <strong>Jurnal Ditolak:</strong> {{ $jurnal->reject_reason }}
                        </div>
                    @elseif ($jurnal->status == 'APPROVED')
                        <div class="alert alert-success mt-3">
                            <strong>Jurnal telah disetujui.</strong>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tolak Jurnal -->
    <div class="modal fade" id="modal-reject" tabindex="-1" aria-labelledby="modal-reject-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded shadow border-0">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title" id="modal-reject-title">Tolak Jurnal</h5>
                    <button type="button" class="btn btn-icon btn-close" data-bs-dismiss="modal"><i
                            class="uil uil-times fs-4 text-dark"></i></button>
                </div>
                <form method="POST" action="{{ route('admin.jurnals.reject', $jurnal) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan</label>
                            <textarea class="form-control" name="reject_reason" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Tolak</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
