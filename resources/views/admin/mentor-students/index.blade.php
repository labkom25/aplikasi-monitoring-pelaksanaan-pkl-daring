@extends('layouts.main')

@section('title', 'Kelola Mentor dan Siswa')

@section('breadcrumb')
    <div class="col-6">
        <h3>Kelola Mentor dan Siswa</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active">Kelola Mentor dan Siswa</li>
        </ol>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modal-add">Tambah
                        Siswa ke Mentor +</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>
                                <tr>
                                    <th>Nama Mentor</th>
                                    <th>Daftar Siswa</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mentors as $mentor)
                                    <tr>
                                        <td>{{ $mentor->User?->name }}</td>
                                        <td>
                                            <ul>
                                                @forelse ($mentor->Students as $student)
                                                    <li>
                                                        {{ $student->name }}
                                                        <form method="POST"
                                                            action="{{ route('admin.mentor-students.remove') }}"
                                                            class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="mentor_id"
                                                                value="{{ $mentor->id }}">
                                                            <input type="hidden" name="student_id"
                                                                value="{{ $student->id }}">
                                                            <button type="submit"
                                                                class="btn btn-danger btn-sm">Hapus</button>
                                                        </form>
                                                    </li>
                                                @empty
                                                    <li>Tidak ada siswa</li>
                                                @endforelse
                                            </ul>
                                        </td>
                                        <td>
                                            <button class="btn btn-success" type="button" data-bs-toggle="modal"
                                                data-bs-target="#modal-add{{ $mentor->id }}">Tambah Siswa</button>
                                        </td>
                                    </tr>

                                    <!-- Modal Tambah Siswa -->
                                    <div class="modal fade" id="modal-add{{ $mentor->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Tambah Siswa ke Mentor</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="{{ route('admin.mentor-students.assign') }}">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <input type="hidden" name="mentor_id" value="{{ $mentor->id }}">
                                                        <div class="mb-3">
                                                            <label class="form-label">Pilih Siswa</label>
                                                            <select class="form-control" name="student_id" required>
                                                                <option value="" disabled selected>-- Pilih Siswa --
                                                                </option>
                                                                @foreach ($students as $student)
                                                                    <option value="{{ $student->id }}">
                                                                        {{ $student->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-primary">Tambahkan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Modal -->
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
