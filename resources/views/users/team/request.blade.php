@extends('users.layouts.app')

@section('title', 'Team List')
@section('css')
    @include('users.common.datatable_style')
    <style>
        .hide-arrow::after {
            display: none !important;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Team Request</h1>
        </div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header d-flex align-items-center justify-content-between py-3">
                <h6 class="m-0 font-weight-bold text-primary">All Request for Team</h6>
                <div>
                    <label for="statusFilter">Filter Table : </label>
                    <select id="statusFilter" class="form-control" style="width: 200px; display: inline-block; margin-bottom: 10px;">
                        <option value="">All</option>
                        <option value="2">Received</option>
                        <option value="3">Approved</option>
                        <option value="4">Decline</option>
                    </select>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table id="teamRequestTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Your Activity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    @include('users.common.datatable_js')
    <script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    @include('users.common.alert_js')

    <script>
        $(document).ready(function() {
            $("#preloader").fadeOut(0);
        });
        // ----------------------------------------------------- Datatable
        function showDatatable() {
            var devisData = $('#teamRequestTable').DataTable({
                bAutoWidth: false,
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                ajax: {
                    url: "{{ route('users.teams.request.get') }}",
                    method: "GET",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.filter = $('#statusFilter').val();
                    }
                },
                columnDefs: [{
                        width: '5%',
                        className: 'text-center',
                        targets: [0]
                    },
                    {
                        className: 'text-center',
                        targets: [3]
                    },
                    {
                        width: '15%',
                        className: 'text-center',
                        targets: [4]
                    },
                    {
                        width: '5%',
                        className: 'text-center',
                        targets: [5]
                    },
                ],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'team_user_status',
                        name: 'team_user_status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                "aaSorting": [],
                language: {
                    emptyTable: 'No available request, Please wait for request'
                },
                drawCallback: function () {
                    $('.dataTables_paginate .pagination .page-item').addClass('text-center');
                },
            });
            $('#statusFilter').on('change', function() {
                devisData.ajax.reload(); // Reload table with new filter
            });
        }
        showDatatable();

        function approvedRequest(btn) {
            var teamId = $(btn).attr('data-id');
            swal.fire({
                title: "Are you sure?",
                text: "You want to approved this request",
                icon: "question",
                showCloseButton: true,
                showCancelButton: true,
                confirmButtonText: `Approved`,
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: "{{ route('users.team.request.approved') }}",
                        method: "POST",
                        data: {
                            id: teamId,
                            "_token": "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            $('#teamRequestTable').DataTable().ajax.reload();
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Approved!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timerProgressBar: true,
                                    timer: 1500
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timerProgressBar: true,
                                    timer: 1500
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#teamRequestTable').DataTable().ajax.reload();
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'An unexpected error occurred. Please try again later.',
                                showConfirmButton: false,
                                timerProgressBar: true,
                                timer: 1500
                            });
                        }
                    });
                }
            });
        }

        function declineRequest(btn) {
            var teamId = $(btn).attr('data-id');
            swal.fire({
                title: "Are you sure?",
                text: "You want to decline this request",
                icon: "question",
                showCloseButton: true,
                showCancelButton: true,
                confirmButtonText: `Decline`,
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: "{{ route('users.team.request.decline') }}",
                        method: "POST",
                        data: {
                            id: teamId,
                            "_token": "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            $('#teamRequestTable').DataTable().ajax.reload();
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Decline!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timerProgressBar: true,
                                    timer: 1500
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timerProgressBar: true,
                                    timer: 1500
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#teamRequestTable').DataTable().ajax.reload();
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'An unexpected error occurred. Please try again later.',
                                showConfirmButton: false,
                                timerProgressBar: true,
                                timer: 1500
                            });
                        }
                    });
                }
            });
        }
    </script>
@endsection
