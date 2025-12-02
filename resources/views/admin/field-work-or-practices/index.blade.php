@extends('layouts.main')

@section('title', 'Data Tempat PKL')

@section('breadcrumb')
    <div class="col-6">
        <h3>Data Tempat PKL</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active">Data Tempat PKL</li>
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
                    <button class="btn btn-secondary" type="button" data-bs-toggle="modal"
                        data-bs-target="#modal-import">Import
                        Data +</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tempat PKL</th>
                                    <th>Alamat</th>
                                    <th>Pembimbing</th>
                                    <th>Dibuat</th>
                                    <th>Diubah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($fieldWorkOfPractices as $fieldWorkOfPractice)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $fieldWorkOfPractice->place }}</td>
                                        <td>{{ $fieldWorkOfPractice->address }}</td>
                                        <td>{{ $fieldWorkOfPractice->Mentor->name ?? 'Tidak Ada' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($fieldWorkOfPractice->created_at)->isoFormat('DD MMMM Y') }}
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($fieldWorkOfPractice->updated_at)->isoFormat('DD MMMM Y') }}
                                        </td>
                                        <td>
                                            <button class="btn btn-success" type="button" data-bs-toggle="modal"
                                                data-bs-target="#modal-edit{{ $loop->iteration }}"><i
                                                    class="fa fa-edit"></i></button>
                                            <button class="btn btn-danger delete-confirm" type="button"
                                                data-action="{{ route('admin.field-work-of-practices.destroy', $fieldWorkOfPractice) }}"><i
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
                <form method="POST" action="{{ route('admin.field-work-of-practices.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label" for="place">Nama Tempat</label>
                                    <input class="form-control @error('place') is-invalid @enderror" name="place"
                                        id="place" type="text" placeholder="Contoh: SMKN 4 Kuningan"
                                        value="{{ old('place') }}" required autofocus>

                                    @error('place')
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
                                    <label class="form-label" for="name">Alamat</label>
                                    <input class="form-control @error('address') is-invalid @enderror" name="address"
                                        id="address" type="text" placeholder="Contoh: Jln. Cikeusik Cidahu"
                                        value="{{ old('address') }}" required>

                                    @error('address')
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
                                    <label class="form-label" for="mentor_id">Nama Pembimbing</label>
                                    <select class="form-control @error('mentor_id') is-invalid @enderror" name="mentor_id"
                                        id="mentor_id" required>
                                        <option value="" selected disabled>-- Pilih --</option>
                                        @foreach ($mentors as $mentor)
                                            <option value="{{ $mentor->id }}"
                                                {{ old('mentor_id') == $mentor->id ? 'selected' : '' }}>
                                                {{ $mentor->name }}</option>
                                        @endforeach
                                    </select>

                                    @error('mentor')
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

    <!-- Modal Content Start -->
    <div class="modal fade" id="modal-import" tabindex="-1" aria-labelledby="modal-import-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded shadow border-0">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title" id="modal-import-title">Tambah Data</h5>
                    <button type="button" class="btn btn-icon btn-close" data-bs-dismiss="modal" id="close-modal"><i
                            class="uil uil-times fs-4 text-dark"></i></button>
                </div>
                <form method="POST" action="{{ route('admin.field-work-of-practices.import') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label" for="file">Format Impor Data Dari Excel ada <a
                                            href="{{ asset('assets/excel/format-tempat-pkl.xlsx') }}"
                                            target="_blank">disini</a></label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label" for="file">Impor Data Dari Excel</label>
                                    <input class="form-control @error('file') is-invalid @enderror" name="file"
                                        id="file" type="file" required autofocus>

                                    @error('file')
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
                        <button type="submit" class="btn btn-primary">Impor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Content End -->

    @foreach ($fieldWorkOfPractices as $fieldWorkOfPractice)
        <!-- Modal Content Start -->
        <div class="modal fade" id="modal-edit{{ $loop->iteration }}" tabindex="-1" aria-labelledby="modal-edit-title"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded shadow border-0">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title" id="modal-edit-title">Edit Data</h5>
                        <button type="button" class="btn btn-icon btn-close" data-bs-dismiss="modal"
                            id="close-modal"><i class="uil uil-times fs-4 text-dark"></i></button>
                    </div>
                    <form method="POST"
                        action="{{ route('admin.field-work-of-practices.update', ['field_work_of_practice' => $fieldWorkOfPractice]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label class="form-label" for="place">Nama Tempat</label>
                                        <input class="form-control @error('place') is-invalid @enderror" name="place"
                                            id="place" type="text" placeholder="Contoh: SMKN 4 Kuningan"
                                            value="{{ old('place') ?? $fieldWorkOfPractice->place }}" required autofocus>

                                        @error('place')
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
                                        <label class="form-label" for="name">Alamat</label>
                                        <input class="form-control @error('address') is-invalid @enderror" name="address"
                                            id="address" type="text" placeholder="Contoh: Jln. Cikeusik Cidahu"
                                            value="{{ old('address') ?? $fieldWorkOfPractice->address }}" required>

                                        @error('address')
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
                                        <label class="form-label" for="mentor_id">Nama Pembimbing</label>
                                        <select class="form-control @error('mentor_id') is-invalid @enderror"
                                            name="mentor_id" id="mentor_id" required>
                                            <option value="" selected disabled>-- Pilih --</option>
                                            @foreach ($mentors as $mentor)
                                                <option value="{{ $mentor->id }}"
                                                    {{ (old('mentor_id') ?? $fieldWorkOfPractice->mentor_id) == $mentor->id ? 'selected' : '' }}>
                                                    {{ $mentor->name }}</option>
                                            @endforeach
                                        </select>

                                        @error('mentor')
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
