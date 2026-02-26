@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('css')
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

        <!-- Content Row -->
        <div class="row m-3">

            <!-- Total Subscribes -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <a class="row no-gutters align-items-center" href="{{ route('super-admin.subscribes') }}">
                            <div class="col mr-2">
                                <div class="text-xl font-weight-bold text-primary text-uppercase mb-1">
                                    Total Subscribes
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ totalSubscribesCount() }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-bell fa-2x text-gray-300"></i>


                            </div>
                        </a>
                    </div>
                </div>
            </div>




            <!-- User's Card Example -->

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <a class="row no-gutters align-items-center" href="{{ route('super-admin.users') }}">
                            <div class="col mr-2">
                                <div class="text-xl font-weight-bold text-success text-uppercase mb-1">
                                    User's
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ userCount() }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-solid fa-users fa-2x text-gray-300"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Orders Card Example -->

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <a class="row no-gutters align-items-center" href="{{ route('super-admin.orders') }}">
                            <div class="col mr-2">
                                <div class="text-xl font-weight-bold text-warning text-uppercase mb-1">
                                    Orders
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ totalOrdersCount() }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-solid fa-shopping-cart fa-2x text-gray-300"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- proposals Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <a class="row no-gutters align-items-center" href="{{ route('super-admin.proposals.inbox') }}">
                            <div class="col mr-2">
                                <div class="text-xl font-weight-bold text-danger text-uppercase mb-1">
                                    Proposals
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ totalProposalsCount() }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-file-contract fa-2x text-gray-300"></i>


                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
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
