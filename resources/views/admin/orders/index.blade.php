@extends('admin.layouts.app')

@section('title', 'Plan List')
@section('css')
    @include('admin.common.datatable_style')
@endsection
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Order's</h1>
        </div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Order List</h6>
            </div>
            <div class="card-body table-responsive">
                <table id="orderTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>##</th>
                            <th>Date</th>
                            <th>Plan</th>
                            <th>Validation Type</th>
                            <th>Price</th>
                            <th>Currency</th>
                            <th>Status</th>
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
    <script src="{{ asset('admin/vendor/bootstrap-5.1.3-dist/js/bootstrap.bundle.js') }}"></script>
    @include('admin.common.datatable_js')
    <script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $("#preloader").fadeOut(0);
        });
        // ----------------------------------------------------- Datatable
        function format(d) {
            var count = 0;
            var html = '';
            html += '<div class="p-2 row">';
            html += '   <div class="col-md-12">';
            html += '       <span><strong>Name : </strong> '+d.user.full_name+'</span>';
            html += '   </div>';
            html += '   <div class="col-md-12">';
            html += '       <span><strong>Email : </strong> '+d.user.email+'</span>';
            html += '   </div>';
            html += '   <div class="col-md-12 mb-3">';
            html += '       <span><strong>Phone : </strong> '+d.user.mobile_number+'</span>';
            html += '   </div>';
            html += '</div>';
            return html;
        }
        function showDatatable() {
            var devisData = $('#orderTable').DataTable({
                bAutoWidth: false,
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                ajax: {
                    url: "{{ route('super-admin.orders.get') }}",
                    method: "GET",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                    }
                },
                columnDefs: [
                    {
                        className: 'text-center',
                        width: '5%',
                        targets: [0]
                    },
                    {
                        className: 'text-center',
                        width: '10%',
                        targets: [4,5,6]
                    },
                    {
                        className: 'text-center',
                        width: '5%',
                        targets: [7]
                    },
                ],
                columns: [
                    {
                        className: "dt-control align-middle",
                        orderable: false,
                        data: null,
                        defaultContent: ''
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'plan',
                        name: 'plan'
                    },
                    {
                        data: 'duration',
                        name: 'duration'
                    },
                    {
                        data: 'price',
                        name: 'price'
                    },
                    {
                        data: 'currency',
                        name: 'currency'
                    },
                    {
                        data: 'status',
                        name: 'status'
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
                    emptyTable: 'No available bill, Please purchase a plan'
                },
            });

            $('#orderTable tbody').on('click', 'td.dt-control', function() {
                var tr = $(this).closest('tr');
                var row = devisData.row(tr);
                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    row.child(format(row.data())).show();
                    tr.addClass('shown');
                }
            });
        }
        showDatatable();
        // Multiple plan item functions end

        function activeWithoutPayment(data){
            var orderId = $(data).attr('data-id');
            swal.fire({
                title: "Are you sure?",
                text: "Active this order with out payment ?",
                icon: "warning",
                showCloseButton: true,
                showCancelButton: true,
                confirmButtonText: `Confirm`,
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: "{{ route('super-admin.orders.active') }}",
                        method: "POST",
                        data: {
                            order_id: orderId,
                            "_token": "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            $('#orderTable').DataTable().ajax.reload();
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
                            $('#orderTable').DataTable().ajax.reload();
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
