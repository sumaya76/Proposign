@extends('admin.layouts.app')

@section('title', 'Proposal List')
@section('css')
    @include('admin.common.datatable_style')
@endsection
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Proposals</h1>
            {{-- <div class="d-flex align-items-center justify-content-between bd-highlight">
                @can('proposal-create')
                    @if (request()->routeIs('admin.proposals.send'))
                        <button class="btn btn-sm btn-primary mr-3" data-toggle="modal" data-target="#addModal">
                            <i class="fas fa-plus"></i> New Proposal
                        </button>
                    @endif
                @endcan
            </div> --}}
        </div>
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">All Proposal</h6>
            </div>
            <div class="card-body table-responsive">
                <table id="proposalTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Client</th>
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
    @include('admin.common.datatable_js')
    @include('admin.common.alert_js')
    <script>
        // ----------------------------------------------------- Datatable
        function format(d) {
            var count = 0;
            var html = '';
            html += '<div class="row">';
            d.sections.forEach(datarow => {
                console.log(datarow);
                var a = datarow.title;
                count++;
                html += '<div class="col-md-2">' + a + '</div>';
            });
            html += '</div>';
            return html;
        }

        function showDatatable() {
            var devisData = $('#proposalTable').DataTable({
                bAutoWidth: false,
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                ajax: {
                    url: "{{ $getDataRoute }}",
                    method: "GET",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                    },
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
                        width: '5%',
                        className: 'text-center',
                        targets: [4]
                    },
                ],
                columns: [{
                        className: "dt-control",
                        orderable: false,
                        data: null,
                        defaultContent: '',
                    },
                    // {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'client',
                        name: 'client'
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
                    emptyTable: '<div class="py-4 border-1">No available proposal</div>'
                },
            });

            // var customFilter = '<label class="ml-2">aaaa: <select id="statusFilter" class="form-control form-control-sm" name="" style="min-width: 200px;"><option value="">All Statuses</option><option value="approved">Approved</option><option value="pending">Pending</option><option value="rejected">Rejected</option></select></label>';

            // $('.dataTables_filter').append(customFilter);

            $('#proposalTable tbody').on('click', 'td.dt-control', function() {
                var tr = $(this).closest('tr');
                var row = devisData.row(tr);
                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    row.child(format(row.data())).show();
                    tr.addClass('shown');
                    // $(tr).next('tr').children().addClass('p-0');
                }
            });
        }
        showDatatable();

        function deleteProposal(data) {
            var proId = $(data).attr('data-id');
            swal.fire({
                title: "Are you sure?",
                text: "You want to delete this proposal",
                icon: "info",
                showCloseButton: true,
                showCancelButton: true,
                confirmButtonText: `Delete`,
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: "{{ route('users.proposal.delete') }}",
                        method: "POST",
                        data: {
                            id: proId,
                            "_token": "{{ csrf_token() }}"
                        },
                        dataType: 'json',
                        success: function(response) {
                            console.log(response);
                            $('#proposalTable').DataTable().ajax.reload();
                            Swal.fire({
                                icon: response.status,
                                title: 'Proposal deleted!',
                                text: response.message,
                                showConfirmButton: false,
                                timerProgressBar: true,
                                timer: 1500
                            });
                        },
                        error: function(xhr, status, error) {
                            $('#proposalTable').DataTable().ajax.reload();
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
