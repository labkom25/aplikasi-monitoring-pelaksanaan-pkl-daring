<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rekap Absensi</title>
    <link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/vendors/bootstrap.css') }}">
    <style type="text/css">
        table tr td,
        table tr th {
            font-size: 9pt;
        }
    </style>
</head>

<body>
    <table class="table table-bordered">
        <thead>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Absen Masuk</th>
            <th>Absen Pulang</th>
            <th>Keterangan</th>
            <th>Total Kehadiran</th>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->nis }}</td>
                    <td>{{ $student->name }}</td>
                    <td>
                        {{ $student->ClassRoom->ClassMain->name . ' ' . $student->ClassRoom->Major->name . ' ' . $student->ClassRoom->Rombel->number }}
                    </td>
                    <td>
                        @foreach ($student->CheckIns as $checkIn)
                            <table class="table">
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($checkIn->created_at)->isoFormat('DD MMMM YYYY HH:mm:ss') }}
                                    </td>
                                </tr>
                            </table>
                        @endforeach
                    </td>
                    <td>
                        @foreach ($student->CheckIns as $checkIn)
                            <table class="table">
                                <tr>
                                    <td>{{ $checkIn->CheckOut ? \Carbon\Carbon::parse($checkIn->CheckOut->created_at)->isoFormat('DD MMMM YYYY HH:mm:ss') : '-' }}
                                    </td>
                                </tr>
                            </table>
                        @endforeach
                    </td>
                    <td>
                        @foreach ($student->CheckIns as $checkIn)
                            <table class="table">
                                <tr>
                                    <td>
                                        @if ($checkIn->description == 'PRESENT')
                                            Hadir
                                        @elseif($checkIn->description == 'SICK')
                                            Sakit
                                        @elseif($checkIn->description == 'PERMISSION')
                                            Izin
                                        @elseif($checkIn->description == 'HOLIDAY')
                                            Libur
                                        @else
                                            Tidak Ada Keterangan
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        @endforeach
                    </td>
                    <td>
                        Total Kehadiran: {{ $student->CheckIns->where('description', 'PRESENT')->count() }} <br>
                        Total Sakit: {{ $student->CheckIns->where('description', 'SICK')->count() }} <br>
                        Total Izin: {{ $student->CheckIns->where('description', 'PERMISSION')->count() }} <br>
                        Total Libur: {{ $student->CheckIns->where('description', 'HOLIDAY')->count() }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <script>
        window.print();
        window.onfocus = function() {
            window.close();
        }
    </script>
</body>

</html>
