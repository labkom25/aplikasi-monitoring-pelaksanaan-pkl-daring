@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="login-card">
        <div>
            <div class="login-main">
                <form method="POST" action="{{ route('student.login') }}" class="theme-form">
                    @csrf
                    <h4>Sign in</h4>
                    <p>Masukan NIS & Password Untuk Login</p>
                    <div class="form-group">
                        <label for="nis" class="col-form-label">NIS</label>
                        <input id="nis" type="number" class="form-control @error('nis') is-invalid @enderror"
                            placeholder="Nomor Induk Siswa" name="nis" value="{{ old('nis') }}" required
                            autocomplete="nis" autofocus>

                        @error('nis')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="col-form-label">Password</label>
                        <div class="form-input position-relative">
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" placeholder="Password"
                                name="password" required autocomplete="current-password">
                            <div class="show-hide"><span class="show"> </span></div>

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <div class="checkbox p-0">
                            <input id="checkbox1" type="checkbox" {{ old('remember') ? 'checked' : '' }} name="remember">
                            <label class="text-muted" for="checkbox1">Remember Me</label>
                            <div class="text-end mt-3">
                                <button class="btn btn-primary btn-block w-100" type="submit">Sign
                                    in</button>
                            </div>
                        </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/browser-detect.min.js') }}"></script>
@endpush
