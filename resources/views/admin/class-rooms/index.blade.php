@extends('layouts.main')

@section('title', 'Data Kelas')

@section('breadcrumb')
    <div class="col-6">
        <h3>Data Kelas</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active">Data Kelas</li>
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
                                    <th>Kelas</th>
                                    <th>Jurusan</th>
                                    <th>Rombel</th>
                                    <th>Dibuat</th>
                                    <th>Diubah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($classRooms as $classRoom)
                                    <tr>
                                        <td>{{ $classRoom->ClassMain->name }}</td>
                                        <td>{{ $classRoom->Major->name }}</td>
                                        <td>{{ $classRoom->Rombel->number }}</td>
                                        <td>{{ \Carbon\Carbon::parse($classRoom->created_at)->isoFormat('DD MMMM Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($classRoom->updated_at)->isoFormat('DD MMMM Y') }}</td>
                                        <td>
                                            <button class="btn btn-success" type="button" data-toggle="tooltip" data-placement="top" title="Edit Data" data-bs-toggle="modal"
                                                data-bs-target="#modal-edit{{ $loop->iteration }}"><i
                                                    class="fa fa-edit"></i></button>
                                            <button class="btn btn-danger delete-confirm" type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Data"
                                                data-action="{{ route('admin.class-rooms.destroy', $classRoom) }}"><i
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
                <form method="POST" action="{{ route('admin.class-rooms.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label" for="class_main_id">Nomor Kelas</label>
                                    <select class="form-control @error('class_main_id') is-invalid @enderror"
                                        name="class_main_id" id="class_main_id" required>
                                        <option value="" selected disabled>-- Pilih --</option>
                                        @foreach ($classMains as $classMain)
                                            <option value="{{ $classMain->id }}"
                                                {{ old('class_main_id') == $classMain->id ? 'selected' : '' }}>
                                                {{ $classMain->name }}</option>
                                        @endforeach
                                    </select>

                                    @error('class_main_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label" for="major_id">Jurusan</label>
                                    <select class="form-control @error('major_id') is-invalid @enderror" name="major_id"
                                        id="major_id" required>
                                        <option value="" selected disabled>-- Pilih --</option>
                                        @foreach ($majors as $major)
                                            <option value="{{ $major->id }}"
                                                {{ old('major_id') == $major->id ? 'selected' : '' }}>
                                                {{ $major->name }}</option>
                                        @endforeach
                                    </select>

                                    @error('major_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label" for="rombel_id">Rombel</label>
                                    <select class="form-control @error('rombel_id') is-invalid @enderror" name="rombel_id"
                                        id="rombel_id" required>
                                        <option value="" selected disabled>-- Pilih --</option>
                                        @foreach ($rombels as $rombel)
                                            <option value="{{ $rombel->id }}"
                                                {{ old('rombel_id') == $rombel->id ? 'selected' : '' }}>
                                                {{ $rombel->number }}</option>
                                        @endforeach
                                    </select>

                                    @error('rombel_id')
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

    @foreach ($classRooms as $classRoom)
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
                    <form method="POST" action="{{ route('admin.class-rooms.update', ['class_room' => $classRoom]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label class="form-label" for="class_main_id">Nomor Kelas</label>
                                        <select class="form-control @error('class_main_id') is-invalid @enderror"
                                            name="class_main_id" id="class_main_id" required>
                                            <option value="" selected disabled>-- Pilih --</option>
                                            @foreach ($classMains as $classMain)
                                                <option value="{{ $classMain->id }}"
                                                    {{ $classMain->id == $classRoom->class_main_id ? 'selected' : '' }}>
                                                    {{ $classMain->name }}</option>
                                            @endforeach
                                        </select>

                                        @error('class_main_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label class="form-label" for="major_id">Jurusan</label>
                                        <select class="form-control @error('major_id') is-invalid @enderror"
                                            name="major_id" id="major_id" required>
                                            <option value="" selected disabled>-- Pilih --</option>
                                            @foreach ($majors as $major)
                                                <option value="{{ $major->id }}"
                                                    {{ $major->id == $classRoom->major_id ? 'selected' : '' }}>
                                                    {{ $major->name }}</option>
                                            @endforeach
                                        </select>

                                        @error('major_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label class="form-label" for="rombel_id">Rombel</label>
                                        <select class="form-control @error('rombel_id') is-invalid @enderror"
                                            name="rombel_id" id="rombel_id" required>
                                            <option value="" selected disabled>-- Pilih --</option>
                                            @foreach ($rombels as $rombel)
                                                <option value="{{ $rombel->id }}"
                                                    {{ $rombel->id == $classRoom->rombel_id ? 'selected' : '' }}>
                                                    {{ $rombel->number }}</option>
                                            @endforeach
                                        </select>

                                        @error('rombel_id')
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
