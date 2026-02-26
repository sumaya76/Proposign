@extends('users.layouts.app')

@section('title', 'Users List')

@section('css')
    <style>
        .dashboard-box {
            width: 100%;
            min-height: 150px;
            background-color: #ffffff;
            border-radius: 15px;
            position: relative;
            box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.322);
        }

        .corner-highlight {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 15px;
        }

        /* Specific corner highlights */
        .b-left::before,
        .b-right::before {
            content: "";
            position: absolute;
            background-color: rgba(255, 0, 0, 0.349);
            width: 20px;
            height: 100%;
        }

        .b-top::before,
        .b-bottom::before {
            content: "";
            position: absolute;
            background-color: rgba(255, 0, 0, 0.349);
            width: 100%;
            height: 20px;
        }

        .b-left::before {
            top: 0;
            left: 0;
            border-top-left-radius: 15px;
            border-bottom-left-radius: 15px;
        }

        .b-right::before {
            top: 0;
            right: 0;
            border-top-right-radius: 15px;
            border-bottom-right-radius: 15px;
        }

        .b-top::before {
            top: 0;
            left: 0;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .b-bottom::before {
            bottom: 0;
            right: 0;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
        }
    </style>
@endsection
@section('content')
    {{-- @include('users.users.delete-modal') --}}
    <div class="container-fluid">

        <!-- Page Heading -->
        {{-- <div class="d-sm-flex align-items-center justify-content-between m-3">
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
            </a>
        </div> --}}

        <div class="row mb-5">
            <div class="col-md-12">
                <h2 class="text-center mb-3">Welcome To {{ getSetting('app-name')->value }} Dashboard!</h2>
            </div>
        </div>
        {{-- @dd(dashboardCounters()); --}}
        <!-- Content Row -->
        <div class="row justify-content-center mt-0" style="margin: 150px;">
            <!-- Row 1 -->
            {{-- @dd(dashboardCounters()); --}}
            @foreach (dashboardCounters() as $key => $item)
                @php
                    $pClass = '';
                    if ($key == 0) {
                        $pClass = 'b-left';
                    } elseif ($key == 2) {
                        $pClass = 'b-top';
                    } elseif ($key == 3) {
                        $pClass = 'b-bottom';
                    } elseif ($key == 5) {
                        $pClass = 'b-right';
                    } else {
                        $pClass = '';
                    }
                @endphp
                <a class="col-md-4 p-0 pr-2 pb-2" href="{{ $item->url }}">
                    <div class="p-4 dashboard-box {{ $pClass }} d-flex justify-content-center align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-{{ $item->color }} text-uppercase mb-1">
                                {{ $item->title }}
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $item->count }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-solid {{ $item->icon }} fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </a>
            @endforeach
            {{-- <div class="col-md-4 p-0 pr-2 pb-2">
                <div class="dashboard-box"></div>
            </div>
            <div class="col-md-4 p-0 pr-2 pb-2">
                <div class="dashboard-box b-top"></div>
            </div>
            <div class="col-md-4 p-0 pr-2 pb-2">
                <div class="dashboard-box"></div>
            </div>
            <div class="col-md-4 p-0 pr-2 pb-2">
                <div class="dashboard-box"></div>
            </div>
            <div class="col-md-4 p-0 pr-2 pb-2">
                <div class="dashboard-box"></div>
            </div>
            <div class="col-md-4 p-0 pr-2 pb-2">
                <div class="dashboard-box b-bottom"></div>
            </div>
            <div class="col-md-4 p-0 pr-2 pb-2">
                <div class="dashboard-box"></div>
            </div>
            <div class="col-md-4 p-0 pr-2 pb-2">
                <div class="dashboard-box b-right"></div>
            </div> --}}
        </div>


        {{-- <div class="row m-3">

            <!-- Earnings (Monthly) Card Example -->
            @foreach (dashboardCounters() as $item)
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-{{ $item->color }} shadow h-100 py-2">
                        <div class="card-body">
                            <a class="row no-gutters align-items-center" href="{{ $item->url }}">
                                <div class="col mr-2">
                                    <div class="text-xl font-weight-bold text-{{ $item->color }} text-uppercase mb-1">
                                        {{ $item->title }}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $item->count }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-solid {{ $item->icon }} fa-2x text-gray-300"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div> --}}
    </div>

@endsection

@section('scripts')
    <script>
        var load = $('.loader-overlay');
        $(document).ready(function() {
            $("#preloader").fadeOut(0);
        });
    </script>
@endsection
