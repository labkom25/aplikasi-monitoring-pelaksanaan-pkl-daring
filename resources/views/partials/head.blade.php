<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description"
    content="Website Praktik Kerja Lapangan (PKL) SMKN 4 Kuningan untuk mencatat tentang absensi, jurnal dan lainnya selama PKL berlangsung">
<meta name="keywords"
    content="smkn4kuningan, smkn4kng, smkn 4 kuningan, smk negeri 4 kuningan, pkl, praktik kerja lapangan">
<meta name="author" content="RPL SMKN 4 Kuningan">

<!-- <link rel="apple-touch-icon" sizes="180x180" href={{ Storage::disk('s3')->url('pkl/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ Storage::disk('s3')->url('pkl/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ Storage::disk('s3')->url('pkl/favicon-16x16.png') }}">
<link rel="manifest" href="{{ Storage::disk('s3')->url('pkl/site.webmanifest') }}">
<link rel="mask-icon" href="{{ Storage::disk('s3')->url('pkl/safari-pinned-tab.svg') }}" color="#5bbad5"> -->
<meta name="msapplication-TileColor" content="#da532c">
<meta name="theme-color" content="#ffffff">

<title>@yield('title') - Praktik Kerja Lapangan SMKN 4 Kuningan</title>

<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<meta name="google-site-verification" content="aWneh6-3abypmsNeCezLIUEy7dbzl5NM4bciaXX0ukI" />

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-C98NH7802J"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-C98NH7802J');
</script>

<!-- Google font-->
<link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap"
    rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/fontawesome.css') }}">

<!-- Themify icon-->
<link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/vendors/themify.css') }}">

@if (!(Request::is('auth/v1/login') || Request::is('admint/login')))
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/vendors/icofont.css') }}">

    <!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/vendors/flag-icon.css') }}">

    <!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/vendors/feather-icon.css') }}">

    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/vendors/scrollbar.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/vendors/datatables.css') }}">
    <!-- Plugins css Ends-->
@endif

<!-- Bootstrap & App css -->
<link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/vendors/bootstrap.css') }}">

<!-- App css-->
<link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/style.css') }}">
<link id="color" rel="stylesheet" href="{{ Storage::disk('s3')->url('pkl/assets/css/color-1.css') }}" media="screen">

<!-- Responsive css-->
<link rel="stylesheet" type="text/css" href="{{ Storage::disk('s3')->url('pkl/assets/css/responsive.css') }}">

<style>
    .float {
        position: fixed;
        width: 60px;
        height: 60px;
        bottom: 40px;
        right: 40px;
        background-color: #25d366;
        color: #FFF;
        border-radius: 50px;
        text-align: center;
        font-size: 30px;
        box-shadow: 2px 2px 3px #999;
        z-index: 100;
    }

    .float:hover {
        color: rgb(236, 236, 236);
    }

    .my-float {
        margin-top: 16px;
    }
</style>

@stack('style')
