<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description"
    content="Website Praktik Kerja Lapangan (PKL) SMKN 4 Kuningan untuk mencatat tentang absensi, jurnal dan lainnya selama PKL berlangsung">
<meta name="keywords"
    content="smkn4kuningan, smkn4kng, smkn 4 kuningan, smk negeri 4 kuningan, pkl, praktik kerja lapangan">
<meta name="author" content="RPL SMKN 4 Kuningan">

<link rel="apple-touch-icon" sizes="180x180" href={{ Storage::disk('s3')->url('pkl/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ Storage::disk('s3')->url('pkl/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ Storage::disk('s3')->url('pkl/favicon-16x16.png') }}">
<link rel="manifest" href="{{ Storage::disk('s3')->url('pkl/site.webmanifest') }}">
<link rel="mask-icon" href="{{ Storage::disk('s3')->url('pkl/safari-pinned-tab.svg') }}" color="#5bbad5">
<meta name="msapplication-TileColor" content="#da532c">
<meta name="theme-color" content="#ffffff">

<title>Export Absensi Harian - Praktik Kerja Lapangan SMKN 4 Kuningan</title>

@php
    echo '<style>' . file_get_contents(Storage::disk('s3')->url('pkl/assets/css/vendors/v4/bootstrap.min.css')) . '</style>'
@endphp
</head>
<body>
    <div class="row text-center">
        <h4>Absensi Harian {{ auth()->user()->name }}</h4>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered text-center">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Foto Absensi Masuk</th>
                    <th>Absensi Masuk</th>
                    <th>Foto Absensi Keluar</th>
                    <th>Absensi Keluar</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($checkIns as $checkIn)
                    <tr>
                        <th>{{ $loop->iteration }}</th>
                        <td>
                            {{ \Carbon\Carbon::parse($checkIn->created_at)->isoFormat('DD MMMM Y') }}
                        </td>
                        @if ($checkIn->created_at)
                        <td><img src="{{ Storage::disk('s3')->url('pkl/attendances/check-ins/' . $checkIn->photo) }}"
                                alt="{{ auth()->user()->name }}" width="100"></td>
                        @else
                            <td>Tidak Ada </td>
                        @endif
                        @if($checkIn->description == 'ABSENT')
                            <td>Tidak Ada</td>
                        @else
                            <td>
                                {{ $checkIn->created_at ? \Carbon\Carbon::parse($checkIn->created_at)->isoFormat('HH:mm:ss') : 'Tidak Ada' }}
                            </td>
                        @endif
                        @if ($checkIn->CheckOut)
                        <td><img src="{{ Storage::disk('s3')->url('pkl/attendances/check-outs/' . $checkIn->CheckOut->photo) }}"
                                alt="{{ auth()->user()->name }}" width="100"></td>
                        @else
                            <td>Tidak Ada </td>
                        @endif
                        <td>
                            {{ $checkIn->CheckOut ? \Carbon\Carbon::parse($checkIn->CheckOut->created_at)->isoFormat('HH:mm:ss') : 'Tidak Ada' }}
                        </td>
                        @if ($checkIn->description == 'PRESENT')
                            <td>Hadir</td>
                        @elseif($checkIn->description == 'LATE')
                            <td>Terlambat</td>
                        @elseif($checkIn->description == 'SICK')
                            <td>Sakit</td>
                        @elseif($checkIn->description == 'PERMISSION')
                            <td>Izin</td>
                        @elseif($checkIn->description == 'HOLIDAY')
                            <td>Libur</td>
                        @elseif($checkIn->description == 'ABSENT')
                            <td>Tanpa Keterangan</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
