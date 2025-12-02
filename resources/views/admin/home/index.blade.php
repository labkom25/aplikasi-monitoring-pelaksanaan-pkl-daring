@extends('layouts.main')

@section('title', 'Home')

@section('breadcrumb')
    <div class="col-6">
        <h3>Dashboard</h3>
    </div>
    <div class="col-6">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i data-feather="home"></i></a>
            </li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </div>
@endsection

@section('content')
    <div class="row second-chart-list third-news-update">
        <div class="col-xl-4 col-lg-12 xl-50 morning-sec box-col-12">
            <div class="card profile-greeting">
                <div class="card-body pb-0">
                    <div class="media">
                        <div class="media-body">
                            <div class="greeting-user">
                                <h4 class="f-w-600 font-primary" id="greeting">Good Morning</h4>
                                <h5>{{ auth()->user()->name }}</h5>
                                </p>
                            </div>
                        </div>
                        <div class="badge-groups">
                            <div class="badge f-10"><i class="me-1" data-feather="clock"></i><span id="txt"></span>
                            </div>
                        </div>
                    </div>
                    <div class="cartoon"><img class="img-fluid" src="{{ Storage::disk('s3')->url('pkl/assets/images/dashboard/cartoon.png') }}"
                            alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
