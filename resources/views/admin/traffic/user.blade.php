@extends('admin.layouts.app')

@section('title', 'Proposal List')
@section('css')
@include('admin.common.datatable_style')
@endsection
@section('content')
    <div class="container-fluid category-list">

        <!-- Page Heading -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Traffic</h1>
            <div class="d-flex align-items-center justify-content-between bd-highlight">
                {{-- <a href="{{ route('users.export') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-check"></i> Export To Excel
                </a> --}}
            </div>
        </div>
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">User Login Traffic</h6>

            </div>
            <div class="card-body table-responsive">
                <table id="trafficUserTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Ip</th>
                            <th>User</th>
                            <th>Address</th>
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
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>

    <script>
        // ----------------------------------------------------- Datatable Start
        function showDatatable(){
            var devisData = $('#trafficUserTable').DataTable({
                bAutoWidth: false,
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                ajax: {
                    url: "{{ route('super-admin.traffic.user.get') }}",
                    method: "GET",
                    data: function (d) {
                        d._token = "{{ csrf_token() }}";
                    }
                },
                columnDefs: [
                    {width: '5%', className: 'text-center', targets: [0] },
                    // {width: '5%', className: 'text-center', targets: [3] },
                ],
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'date', name: 'date'},
                    {data: 'ip', name: 'ip'},
                    // {data: 'user_id', name: 'user_id'},
                    {data: 'user_info', name: 'user_info'},
                    {data: 'geo_location', name: 'geo_location'},
                ],
                "aaSorting": [],
                language: {
                    emptyTable: '<div class="py-4 border-1">No available user traffic</div>'
                },
            });
        }
        showDatatable();
        // ----------------------------------------------------- Datatable End
    </script>
@endsection
