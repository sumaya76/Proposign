@extends('users.layouts.app')

@section('title', 'Client List')
@section('css')
    @include('users.common.datatable_style')
@endsection
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Billing</h1>
        </div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">All Bills</h6>
            </div>
            <div class="card-body table-responsive">
                <table id="billingTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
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

    @include("common.sections.purchase-modal-update")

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
            var devisData = $('#billingTable').DataTable({
                bAutoWidth: false,
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                ajax: {
                    url: "{{ route('users.bills.get') }}",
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
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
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
        }
        showDatatable();

        function rePayment(data){
            var orderId = $(data).attr('data-id');
            $("#purchase-update-form").find('[name="order_id"]').val(orderId);
            $("#purchase-update").modal("show");
        }
    </script>
@endsection
