@extends('layouts.main')

@section('title', 'Data Absen Keluar')

@push('style')
    <link rel="stylesheet" href="{{ Storage::disk('s3')->url('pkl/assets/css/vendors/lightbox.min.css') }}" />
@endpush

@section('breadcrumb')
    <div class="col-6">
        <h3>Data Absen Keluar</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active">Data Absen Keluar</li>
        </ol>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <a href="{{ route('admin.check-outs.index') }}?filter=belum-absen" class="btn btn-success">Filter Siswa
                        Belum Absen Keluar</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="data-table">
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Latitude</th>
                                    <th>Longitude</th>
                                    <th>Absen Keluar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/jquery.lazyload.min.js') }}"></script>
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/lightbox/lightbox.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.check-outs.index') }}",
                columns: [{
                        data: 'photo',
                        name: 'photo',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nis',
                        name: 'nis'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'latitude',
                        name: 'latitude'
                    },
                    {
                        data: 'longitude',
                        name: 'longitude'
                    },
                    {
                        data: 'absen_keluar',
                        name: 'absen_keluar'
                    },
                    {
                        data: 'aksi',
                        name: 'aksi'
                    }
                ],
                drawCallback: function() {
                    $("img.lazyload").lazyload({
                        effect: "fadeIn"
                    });
                }
            });

            $('#data-table').DataTable().on('click', '.delete-confirm', function(event) {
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
        });
    </script>
@endpush
