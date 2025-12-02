@extends('layouts.main')

@section('title', 'Tambah Data Jurnal Harian')

@push('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/summernote.css') }}">
@endpush

@section('breadcrumb')
    <div class="col-6">
        <h3>Tambah Data Jurnal Harian</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('student.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active">Tambah Data Jurnal Harian</li>
        </ol>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-6 m-2">
                    <a class="btn btn-primary" href="{{ route('student.jurnals.index') }}"><i class="fa fa-arrow-left"></i>
                        Kembali
                        Ke Data Jurnal Harian</a>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5>Tambah Jurnal Harian</h5><span>Daftar Jurnal Harian Selama Praktik Kerja Lapangan</span>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('student.jurnals.store') }}" enctype="multipart/form-data"
                        class="theme-form mega-form">
                        @csrf
                        <div class="mb-3">
                            <label class="col-form-label">Pekerjaan <span class="text-danger">*</span></label>
                            <textarea class="summernote @error('work') is-invalid @enderror" name="work" required>{!! old('work') ?? '-' !!}</textarea>

                            @error('work')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="col-form-label" for="photo">Foto Kegiatan Hari Ini <span
                                    class="text-danger">*</span></label>
                            <input class="form-control @error('photo') is-invalid @enderror" type="file" id="photo"
                                name="photo" accept="image/*" required>

                            @error('photo')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <p class="text-muted">Maksimal ukuran foto 2MB</p>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary w-100">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/jquery.ui.min.js') }}"></script>
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/editor/summernote/summernote.js') }}"></script>
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/editor/summernote/summernote.custom.js') }}"></script>
@endpush
