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
            <h1 class="h3 mb-0 text-gray-800">Teams</h1>
        </div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">All Team Member</h6>
            </div>
            <div class="card-body table-responsive">
                <table id="teamTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Activity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('users.team.edit-model')

@endsection

@section('scripts')
    {{-- <script src="{{ asset('admin/vendor/bootstrap-5.1.3-dist/js/bootstrap.bundle.js') }}"></script> --}}
    @include('users.common.datatable_js')
    <script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    @include('users.common.alert_js')

    <script>
        $(document).ready(function() {
            $("#preloader").fadeOut(0);
        });
        // ----------------------------------------------------- Datatable
        function showDatatable() {
            var devisData = $('#teamTable').DataTable({
                bAutoWidth: false,
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                ajax: {
                    url: "{{ route('users.teams.get') }}",
                    method: "GET",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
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
                    emptyTable: 'No available member, Please add a member'
                },
                drawCallback: function () {
                    $('.dataTables_paginate .pagination .page-item').addClass('text-center');
                },
            });
        }
        showDatatable();

        function editTeamSearch() {
            var userid = $('#team-edit-form').find('[name="find_team"]').val();
            if (userid != "") {
                $.ajax({
                    url: "{{ route('users.teams.get-users') }}",
                    method: "GET",
                    data: {
                        id: userid,
                        "_token": "{{ csrf_token() }}"
                    },
                    dataType: 'json',
                    success: function(data) {
                        console.log(data);
                        swal.fire({
                            title: "Attention",
                            text: "Are you use this user for your team?",
                            icon: "info",
                            showCloseButton: true,
                            showCancelButton: true,
                            confirmButtonText: `Yes`,
                        }).then((result) => {
                            if (result.value == true) {
                                $('#team-edit-form').find('#name').text(data.full_name);
                                $('#team-edit-form').find('#email').text(data.email);
                                $('#team-edit-form').find('#phone').text(data.mobile_number);

                                if(data.user_info != null && data.user_info.profile_image_url != null){
                                    $('#team-edit-form').find('#user-image').attr('src', "{{ asset('uploads/') }}/" + data.user_info.profile_image_url);
                                }else{
                                    $('#team-edit-form').find('#user-image').attr('src', data.avatar_url);
                                }

                                // Dynamically set the status options
                                // $('#team-edit-form').find('[name="status"]').each(function(){

                                // })
                                // if(data.status == 1){

                                // }else if(data.status == 2){

                                // }else{

                                // }

                                // $('#team-edit-form').find('[name="status"]').html(statusOptions);
                            }
                        });

                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: (xhr.responseJSON?.message || error),
                            showConfirmButton: false,
                            timerProgressBar: true,
                            timer: 1500
                        });
                    }
                });
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    text: "Please input a team uid",
                    showConfirmButton: false,
                    timerProgressBar: true,
                    timer: 1500
                });
            }
        }

        function editTeam(btn) {
            var teamId = $(btn).attr('data-id');
            $.ajax({
                url: "{{ route('users.team.get') }}",
                method: "GET",
                data: {
                    id: teamId,
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    $('#team-edit-form').find('[name="id"]').val(data.id);
                    $('#team-edit-form').find('[name="find_team"]').val(data.team_user_info.uid);
                    $('#team-edit-form').find('#name').text(data.team_user_info.full_name);
                    $('#team-edit-form').find('#email').text(data.team_user_info.email);
                    $('#team-edit-form').find('#phone').text(data.team_user_info.mobile_number);

                    if(data.team_user_info.user_info != null && data.team_user_info.user_info.profile_image_url != null){
                        $('#team-edit-form').find('#user-image').attr('src', "{{ asset('uploads/') }}/" + data.team_user_info.user_info.profile_image_url);
                    }else{
                        $('#team-edit-form').find('#user-image').attr('src', data.team_user_info.avatar_url);
                    }

                    $('#team-edit-form').find('[name="type"]').val(data.type).change();

                    $('#teamEditModal').modal('toggle');
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong: ' + (xhr.responseJSON?.message || error),
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    });
                }
            });
        }

        function deleteTeam(btn) {
            var teamId = $(btn).attr('data-id');
            swal.fire({
                title: "Are you sure?",
                text: "You want to delete this team member",
                icon: "warning",
                showCloseButton: true,
                showCancelButton: true,
                confirmButtonText: `Delete`,
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: "{{ route('users.team.delete') }}",
                        method: "POST",
                        data: {
                            id: teamId,
                            "_token": "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            $('#teamTable').DataTable().ajax.reload();
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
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
                            $('#teamTable').DataTable().ajax.reload();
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
