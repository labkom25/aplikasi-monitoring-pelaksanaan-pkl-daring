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
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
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
                                            {{ $jurnal->Student->nis }}
                                        </td>
                                        <td>
                                            {{ $jurnal->Student->name }}
                                        </td>
                                        <td>
                                            {{ $jurnal->Student->ClassRoom->ClassMain->name . ' ' . $jurnal->Student->ClassRoom->Major->name . ' ' . $jurnal->Student->ClassRoom->Rombel->number }}
                                        </td>
                                        <td>
                                            @if ($jurnal->status == 'IN_REVIEW')
                                                <span class="badge bg-warning">Menunggu Review</span>
                                            @elseif ($jurnal->status == 'APPROVED')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif ($jurnal->status == 'REJECTED')
                                                <span class="badge bg-danger" data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="Alasan: {{ $jurnal->reject_reason }}">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.jurnals.show', ['jurnal' => $jurnal]) }}"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat Data"
                                                class="btn btn-success"><i class="fa fa-eye"></i></a>
                                            @role('Admin')
                                                <button class="btn btn-danger delete-confirm" type="button"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Data"
                                                    data-action="{{ route('admin.jurnals.destroy', $jurnal) }}"><i
                                                        class="fa fa-trash"></i></button>
                                            @endrole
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

@push('script')
    @role('Admin')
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
