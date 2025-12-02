@extends('layouts.main')

@section('title', 'Data Siswa')

@section('breadcrumb')
    <div class="col-6">
        <h3>Data Siswa</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active">Data Siswa</li>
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
                                    <th>NISN</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Dibuat</th>
                                    <th>Diubah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $student)
                                    <tr>
                                        <td>{{ $student->nisn }}</td>
                                        <td>{{ $student->nis }}</td>
                                        <td>{{ $student->name }}</td>
                                        <td>{{ $student->ClassRoom->ClassMain->name . ' ' . $student->ClassRoom->Major->name . ' ' . $student->ClassRoom->Rombel->number }}
                                        </td>
                                        <td>{{ $student->gender == 'M' ? 'Laki-Laki' : 'Perempuan' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($student->created_at)->isoFormat('DD MMMM Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($student->updated_at)->isoFormat('DD MMMM Y') }}</td>
                                        <td>
                                            <button class="btn btn-success" type="button" data-toggle="tooltip" data-placement="top" title="Edit Data" data-bs-toggle="modal"
                                                data-bs-target="#modal-edit{{ $loop->iteration }}"><i
                                                    class="fa fa-edit"></i></button>
                                            <button class="btn btn-danger delete-confirm" type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Data"
                                                data-action="{{ route('admin.students.destroy', $student) }}"><i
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
                <form method="POST" action="{{ route('admin.students.store') }}">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="password" value="1234567890">

                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label" for="nisn">NISN</label>
                                    <input class="form-control @error('nisn') is-invalid @enderror" name="nisn"
                                        id="nisn" type="text" placeholder="Contoh: 1" value="{{ old('nisn') }}"
                                        required autofocus>

                                    @error('nisn')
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
                                    <label class="form-label" for="nis">NIS</label>
                                    <input class="form-control @error('nis') is-invalid @enderror" name="nis"
                                        id="nis" type="text" placeholder="Contoh: 1" value="{{ old('nis') }}"
                                        required autofocus>

                                    @error('nis')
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
                                    <label class="form-label" for="name">Nama Siswa</label>
                                    <input class="form-control @error('name') is-invalid @enderror" name="name"
                                        id="name" type="text" placeholder="Contoh: 1" value="{{ old('name') }}"
                                        required>

                                    @error('name')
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
                                    <label class="form-label" for="class_room_id">Kelas</label>
                                    <select class="form-control @error('class_room_id') is-invalid @enderror"
                                        name="class_room_id" id="class_room_id" required>
                                        <option value="" selected disabled>-- Pilih --</option>
                                        @foreach ($classRooms as $classRoom)
                                            <option value="{{ $classRoom->id }}"
                                                {{ old('class_room_id') == $classRoom->id ? 'selected' : '' }}>
                                                {{ $classRoom->ClassMain->name . ' ' . $classRoom->Major->name . ' ' . $classRoom->Rombel->number }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('class_room_id')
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
                                    <label class="form-label" for="gender">Jenis Kelamin</label>
                                    <select class="form-control @error('gender') is-invalid @enderror" name="gender"
                                        id="gender" required>
                                        <option value="" selected disabled>-- Pilih --</option>
                                        @php $genders = ['M', 'F'] @endphp
                                        @foreach ($genders as $gender)
                                            <option value="{{ $gender }}"
                                                {{ old('gender') == $gender ? 'selected' : '' }}>
                                                {{ $gender == 'M' ? 'Laki-Laki' : 'Perempuan' }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('gender')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <p>Password default: <span class="text-danger">1234567890</span></p>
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
                <form method="POST" action="{{ route('admin.students.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label" for="file">Format Impor Data Dari Excel ada <a
                                            href="{{ Storage::disk('s3')->url('pkl/assets/excel/format-siswa.xlsx') }}"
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

    @foreach ($students as $student)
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
                    <form method="POST" action="{{ route('admin.students.update', ['student' => $student]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label class="form-label" for="nisn">NISN</label>
                                        <input class="form-control @error('nisn') is-invalid @enderror" name="nisn"
                                            id="nisn" type="text" placeholder="Contoh: 1"
                                            value="{{ $student->nisn }}" required autofocus>

                                        @error('nisn')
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
                                        <label class="form-label" for="nis">NIS</label>
                                        <input class="form-control @error('nis') is-invalid @enderror" name="nis"
                                            id="nis" type="text" placeholder="Contoh: 1"
                                            value="{{ $student->nis }}" required autofocus>

                                        @error('nis')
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
                                        <label class="form-label" for="name">Nama Siswa</label>
                                        <input class="form-control @error('name') is-invalid @enderror" name="name"
                                            id="name" type="text" placeholder="Contoh: 1"
                                            value="{{ $student->name }}" required>

                                        @error('name')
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
                                        <label class="form-label" for="class_room_id">Kelas</label>
                                        <select class="form-control @error('class_room_id') is-invalid @enderror"
                                            name="class_room_id" id="class_room_id" required>
                                            <option value="" selected disabled>-- Pilih --</option>
                                            @foreach ($classRooms as $classRoom)
                                                <option value="{{ $classRoom->id }}"
                                                    {{ $student->class_room_id == $classRoom->id ? 'selected' : '' }}>
                                                    {{ $classRoom->ClassMain->name . ' ' . $classRoom->Major->name . ' ' . $classRoom->Rombel->number }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('class_room_id')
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
                                        <label class="form-label" for="gender">Jenis Kelamin</label>
                                        <select class="form-control @error('gender') is-invalid @enderror" name="gender"
                                            id="gender" required>
                                            <option value="" selected disabled>-- Pilih --</option>
                                            @php $genders = ['M', 'P'] @endphp
                                            @foreach ($genders as $gender)
                                                <option value="{{ $gender }}"
                                                    {{ $student->gender == $gender ? 'selected' : '' }}>
                                                    {{ $gender == 'M' ? 'Laki-Laki' : 'Perempuan' }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('gender')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <p>Kosongkan form dibawah jika kata sandi tidak ingin diubah!</p>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label class="form-label" for="password">Kata Sandi Baru</label>
                                        <input class="form-control @error('password') is-invalid @enderror"
                                            name="password" id="password" type="password"
                                            placeholder="Kata sandi baru">

                                        @error('password')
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
                                        <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi
                                            Baru</label>
                                        <input class="form-control @error('password_confirmation') is-invalid @enderror"
                                            name="password_confirmation" id="password_confirmation" type="password"
                                            placeholder="Konfirmasi kata sandi baru">

                                        @error('password_confirmation')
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

@push('script')
@role('Admin|RPL|TKRO|TITL|AKL|OTKP|TBSM')
<script>
    $('.delete-confirm').on('click', function(event) {
        event.preventDefault();
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Jika data dihapus maka data yang bersangkutan akan ikut terhapus juga.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                let action = $(this).attr('data-action');
                let token = jQuery('meta[name="csrf-token"]').attr('content');
                $('body').html(
                    "<form class='form-inline remove-form' method='post' action='" +
                    action + "'></form>");
                $('body').find('.remove-form').append(
                    '<input name="_method" type="hidden" value="delete">');
                $('body').find('.remove-form').append(
                    '<input name="_token" type="hidden" value="' +
                    token + '">');
                $('body').find('.remove-form').submit();
            }
        });
    });
</script>
@endrole
@endpush
