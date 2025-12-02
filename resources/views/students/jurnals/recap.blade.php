<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="apple-touch-icon" sizes="180x180" href={{ Storage::disk('s3')->url('pkl/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ Storage::disk('s3')->url('pkl/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ Storage::disk('s3')->url('pkl/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ Storage::disk('s3')->url('pkl/site.webmanifest') }}">
    <link rel="mask-icon" href="{{ Storage::disk('s3')->url('pkl/safari-pinned-tab.svg') }}" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">

    <title>Recap Jurnal Harian - Praktik Kerja Lapangan SMKN 4 Kuningan</title>

    <link rel="stylesheet" type="text/css"
        href="{{ Storage::disk('s3')->url('pkl/assets/css/vendors/bootstrap.css') }}">
    <style type="text/css">
        table tr td,
        table tr th {
            font-size: 9pt;
        }
    </style>
</head>

<body>
    <div class="row text-center">
        <h4>Jurnal Harian {{ auth()->user()->name }}</h4>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered text-center">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Foto Kegiatan</th>
                    <th>Pekerjaan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($jurnals as $jurnal)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($jurnal->created_at)->isoFormat('DD MMMM Y') }}
                        </td>
                        <td>
                            @if ($jurnal->Student->CheckIn->description == 'PRESENT')
                                <img src="{{ Storage::disk('s3')->url('pkl/activities/' . $jurnal->photo) }}"
                                    alt="{{ $jurnal->Student->name }} Jurnal" class="img-fluid" width="100">
                            @else
                                <img src="{{ Storage::disk('s3')->url('pkl/assets/images/' . $jurnal->photo) }}"
                                    alt="{{ $jurnal->Student->name }} Jurnal" class="img-fluid" width="100">
                            @endif
                        </td>
                        <td>
                            {!! $jurnal->work !!}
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
    </div>
</body>

</html>
