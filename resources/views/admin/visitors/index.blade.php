@extends('layouts.main')

@section('title', 'Data Pengunjung Website')

@section('breadcrumb')
    <div class="col-6">
        <h3>Data Pengunjung Website</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active">Data Pengunjung Website</li>
        </ol>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="data-table">
                            <thead>
                                <tr>
                                    <th>URL</th>
                                    <th>User Agent</th>
                                    <th>IP Address</th>
                                    <th>Dibuat</th>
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
    <script>
        $(document).ready(function() {
            $('#data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.visitors.index') }}",
                columns: [
                    {
                        data: 'url',
                        name: 'url'
                    },
                    {
                        data: 'useragent',
                        name: 'useragent'
                    },
                    {
                        data: 'ip',
                        name: 'ip'
                    },
                    {
                        data: 'dibuat',
                        name: 'dibuat'
                    }
                ]
            });
        });
    </script>
@endpush
