@extends('layouts.auth')

@section('title', 'Home')

@section('content')
    <div class="login-card">
        <div>
            <div><a class="logo" href="{{ route('student.login') }}"><img class="img-fluid for-light" width="75"
                        src="{{ Storage::disk('s3')->url('pkl/assets/images/logo/logo-smk.png') }}" alt="looginpage"><img class="img-fluid for-dark"
                        width="75" src="{{ Storage::disk('s3')->url('pkl/assets/images/logo/logo-smk.png') }}" alt="looginpage"></a></div>
            <div class="login-main">
                <div class="row">
                    <h5>PKL Tahun 2022 Telah Berakhir, Sampai Jumpa Ditahun Berikutnya!</h5>
                    <hr>
                    <img src="{{ Storage::disk('s3')->url('pkl/assets/images/logo/logo-jurusan.png') }}" alt="Logo Jurusan" class="img-fluid pt-3">
                </div>
            </div>
        </div>
    </div>
@endsection

