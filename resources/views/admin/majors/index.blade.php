@extends('layouts.main')

@section('title', 'Data Jurusan')

@section('breadcrumb')
    <div class="col-6">
        <h3>Data Jurusan</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active">Data Jurusan</li>
        </ol>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modal-add">Tambah
                        Data +</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>
                                <tr>
                                    <th>Nama Jurusan</th>
                                    <th>Dibuat</th>
                                    <th>Diubah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($majors as $major)
                                    <tr>
                                        <td>{{ $major->name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($major->created_at)->isoFormat('DD MMMM Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($major->updated_at)->isoFormat('DD MMMM Y') }}</td>
                                        <td>
                                            <button class="btn btn-success" type="button" data-toggle="tooltip" data-placement="top" title="Edit Data" data-bs-toggle="modal"
                                                data-bs-target="#modal-edit{{ $loop->iteration }}"><i
                                                    class="fa fa-edit"></i></button>
                                            <button class="btn btn-danger delete-confirm" type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Data"
                                                data-action="{{ route('admin.majors.destroy', $major) }}"><i
                                                    class="fa fa-trash"></i></button>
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

    <!-- Modal Content Start -->
    <div class="modal fade" id="modal-add" tabindex="-1" aria-labelledby="modal-add-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded shadow border-0">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title" id="modal-add-title">Tambah Data</h5>
                    <button type="button" class="btn btn-icon btn-close" data-bs-dismiss="modal" id="close-modal"><i
                            class="uil uil-times fs-4 text-dark"></i></button>
                </div>
                <form method="POST" action="{{ route('admin.majors.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label" for="name">Nama Jurusan</label>
                                    <input class="form-control @error('name') is-invalid @enderror" name="name"
                                        id="name" type="text" placeholder="Nama Jurusan" value="{{ old('name') }}"
                                        required autofocus>

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Content End -->

    @foreach ($majors as $major)
        <!-- Modal Content Start -->
        <div class="modal fade" id="modal-edit{{ $loop->iteration }}" tabindex="-1" aria-labelledby="modal-edit-title"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded shadow border-0">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title" id="modal-edit-title">Edit Data</h5>
                        <button type="button" class="btn btn-icon btn-close" data-bs-dismiss="modal" id="close-modal"><i
                                class="uil uil-times fs-4 text-dark"></i></button>
                    </div>
                    <form method="POST" action="{{ route('admin.majors.update', ['major' => $major]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Nama Jurusan</label>
                                        <input class="form-control @error('name') is-invalid @enderror" name="name"
                                            id="name" type="text" placeholder="Nama Jurusan"
                                            value="{{ $major->name ?? old('name') }}" required autofocus>

                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary">Ubah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Modal Content End -->
    @endforeach
@endsection
