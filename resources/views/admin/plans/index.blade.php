@extends('admin.layouts.app')

@section('title', 'Plan List')
@section('css')
    @include('admin.common.datatable_style')
@endsection
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Plans</h1>
            <div class="d-flex align-items-center justify-content-between bd-highlight">
                @can('plan-create')
                    <button class="btn btn-sm btn-primary mr-3" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus"></i> Add Plan
                    </button>
                @endcan
            </div>
        </div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">All Plan</h6>
            </div>
            <div class="card-body table-responsive">
                <table id="planTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>##</th>
                            <th>SL</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Discount</th>
                            <th>Total</th>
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

    @include('admin.plans.add-model')
    @include('admin.plans.edit-model')
@endsection

@section('scripts')
    <script src="{{ asset('admin/vendor/bootstrap-5.1.3-dist/js/bootstrap.bundle.js') }}"></script>
    @include('admin.common.datatable_js')
    <script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    @if ($errors->any())
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let errorMessages = '';
                @foreach ($errors->all() as $error)
                    errorMessages += '{{ $error }}<br>';
                @endforeach

                Swal.fire({
                    icon: 'error',
                    title: 'Field Error',
                    html: errorMessages,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    timer: 1500
                });
            });
        </script>
    @endif
    @if (session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timerProgressBar: true,
                    timer: 1500
                });
            });
        </script>
    @endif
    <script>
        $(document).ready(function() {
            $("#preloader").fadeOut(0);
        });
        // ----------------------------------------------------- Datatable
        function format(d) {
            var count = 0;
            var html = '';
            html += '<div class="p-2 row">';
            html += '<div class="col-md-12">';
            html += '<span><strong>Maximum Proposal : </strong>( '+d.max_proposal+' )</span>';
            html += '</div>';
            html += '<div class="col-md-12">';
            html += '<span><strong>Maximum Client : </strong>( '+d.max_client+' )</span>';
            html += '</div>';
            html += '<div class="col-md-12 mb-3">';
            html += '<span><strong>Maximum Template : </strong>( '+d.max_template+' )</span>';
            html += '</div>';
            html += '<div class="col-md-6 mb-3">';
            if (d.description != null) {
                html += '<span class="">' + d.description + '</span>';
            } else {
                html += '<div class="h-100 w-100 d-flex align-items-center justify-content-center">';
                html += '<span class="">Description is empty</span>';
                html += '</div>';
            }
            html += '</div>';
            html += '<div class="col-md-6 mb-3">';
            if (d.items.length > 0) {
                html += '<ul class="list-group">';
                d.items.forEach(item => {
                    html += '<li class="list-group-item ' + (item.status === 0 ? 'disabled' : '') + '">';
                    html += item.title;
                    if (item.sub_title != null) {
                        html += '<p class="m-0 text-secondary">' + item.sub_title + '</p>';
                    }
                    html += '</li>';
                });
                html += '</ul>';
            } else {
                html += '<div class="h-100 w-100 d-flex align-items-center justify-content-center">';
                html += '<span class="">Item is empty</span>';
                html += '</div>';
            }
            html += '</div>';
            html += '</div>';
            return html;
        }

        function showDatatable() {
            var devisData = $('#planTable').DataTable({
                bAutoWidth: false,
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                ajax: {
                    url: "{{ route('super-admin.plans.get') }}",
                    method: "GET",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                    }
                },
                columnDefs: [{
                        width: '5%',
                        className: 'text-center align-middle',
                        targets: [0]
                    },
                    {
                        width: '5%',
                        className: 'text-center align-middle',
                        targets: [1]
                    },
                    {
                        width: '15%',
                        className: 'text-center align-middle',
                        targets: [3, 4, 5, 6]
                    },
                    {
                        width: '10%',
                        className: 'text-center align-middle',
                        targets: [7]
                    },
                ],
                columns: [{
                        className: "dt-control align-middle",
                        orderable: false,
                        data: null,
                        defaultContent: ''
                    },
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'price',
                        name: 'price'
                    },
                    {
                        data: 'discount',
                        name: 'discount'
                    },
                    {
                        data: 'total',
                        name: 'total'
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
                    emptyTable: '<div class="py-4 border-1">No available Plans, Please add a Plan</div>'
                },
            });

            $('#planTable tbody').on('click', 'td.dt-control', function() {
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

        function editPlan(id) {
            var planId = $(id).attr('data-id');
            $.ajax({
                url: "{{ route('super-admin.plan.get') }}",
                method: "GET",
                data: {
                    id: planId,
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    $('#plan-edit-form').find('[name="id"]').val(data.id);
                    $('#plan-edit-form').find('[name="title"]').val(data.title);
                    $('#plan-edit-form').find('[name="price"]').val(data.price);
                    $('#plan-edit-form').find('[name="discount"]').val(data.discount);

                    // Dynamically set the validation options
                    let validationOptions = `<option value="1" ${data.validation == 1 ? 'selected' : ''}>Monthly</option>
                                    <option value="2" ${data.validation == 2 ? 'selected' : ''}>Yearly</option>`;
                    $('#plan-edit-form').find('[name="validation"]').html(validationOptions);

                    $('#plan-edit-form').find('[name="max_client"]').val(data.max_client);
                    $('#plan-edit-form').find('[name="max_proposal"]').val(data.max_proposal);
                    $('#plan-edit-form').find('[name="max_template"]').val(data.max_template);
                    $('#plan-edit-form').find('[name="description"]').val(data.description);

                    // Dynamically set the featured options
                    let featuredOptions = `<option value="1" ${data.featured == 1 ? 'selected' : ''}>Active</option>
                                    <option value="0" ${data.featured == 0 ? 'selected' : ''}>Inactive</option>`;
                    $('#plan-edit-form').find('[name="featured"]').html(featuredOptions);

                    // Dynamically set the status options
                    let statusOptions = `<option value="1" ${data.status == 1 ? 'selected' : ''}>Active</option>
                                    <option value="0" ${data.status == 0 ? 'selected' : ''}>Inactive</option>`;
                    $('#plan-edit-form').find('[name="status"]').html(statusOptions);

                    $('#plan-edit-items').html("");
                    data.items.forEach((item, index) => {
                        $('#plan-edit-items').append(planEditItems(index, item));
                    })

                    $('#editModal').modal('toggle');
                }
            });
        }

        function planEditItems(index, item) {
            var html = '';
            html += `<div class="row mb-3" id="item-${index}">`;
            html += `    <div class="col-md-4">`;
            html +=
                `        <input type="text" class="form-control form-control-user @error('items.${index}.title') is-invalid @enderror" placeholder="Item title" name="items[${index}][title]" value="` +
                item.title + `">`;
            html += `        @error('items.${index}.title')`;
            html += `            <span class="text-danger">{{ $message }}</span>`;
            html += `        @enderror`;
            html += `    </div>`;
            html += `    <div class="col-md-4">`;
            html +=
                `        <input type="text" class="form-control form-control-user @error('items.${index}.sub_title') is-invalid @enderror" placeholder="Item sub title" name="items[${index}][sub_title]" value="` +
                (item.sub_title != null ? item.sub_title : '') + `">`;
            html += `        @error('items.${index}.sub_title')`;
            html += `            <span class="text-danger">{{ $message }}</span>`;
            html += `        @enderror`;
            html += `    </div>`;
            html += `    <div class="col-md-3">`;
            html +=
                `        <select class="form-control form-control-user @error('items.${index}.status') is-invalid @enderror" name="items[${index}][status]">`;
            if (item.status == 1) {
                html += `            <option value="1" selected>Active</option>`;
                html += `            <option value="0">Inactive</option>`;
            } else {
                html += `            <option value="1">Active</option>`;
                html += `            <option value="0" selected>Inactive</option>`;
            }
            html += `        </select>`;
            html += `        @error('items.${index}.status')`;
            html += `            <span class="text-danger">{{ $message }}</span>`;
            html += `        @enderror`;
            html += `    </div>`;
            html += `    <div class="col-md-1">`;
            html +=
                `        <button class="btn btn-danger" type="button" onclick="deletePlanItem(this)" for="#item-${index}"><i class="fa-solid fa-trash"></i></button>`;
            html += `    </div>`;
            html += `</div>`;
            return html;
        }

        function deletePlan(id) {
            var planId = $(id).attr('data-id');
            swal.fire({
                title: "Are you sure?",
                text: "You want to delete this plan ?",
                icon: "warning",
                showCloseButton: true,
                showCancelButton: true,
                confirmButtonText: `Confirm`,
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: "{{ route('super-admin.plan.delete') }}",
                        method: "POST",
                        data: {
                            id: planId,
                            "_token": "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            $('#planTable').DataTable().ajax.reload();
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
                            $('#planTable').DataTable().ajax.reload();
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

        // Multiple plan item functions start
        function addPlanItem(data) {
            var for_id = $(data).attr('for');
            var selector = $(for_id + ' .row');
            console.log(selector.length);
            $(for_id).append(planHtml(selector.length));
        }

        function deletePlanItem(item) {
            var selector = $(item).attr('for');
            $(selector).html("").hide();
        }

        function planHtml(index) {
            var html = '';
            html += `<div class="row mb-3" id="item-${index}">`;
            html += `    <div class="col-md-4">`;
            html +=
                `        <input type="text" class="form-control form-control-user @error('items.${index}.title') is-invalid @enderror" placeholder="Item title" name="items[${index}][title]" value="{{ old('items.${index}.title') }}">`;
            html += `        @error('items.${index}.title')`;
            html += `            <span class="text-danger">{{ $message }}</span>`;
            html += `        @enderror`;
            html += `    </div>`;
            html += `    <div class="col-md-4">`;
            html +=
                `        <input type="text" class="form-control form-control-user @error('items.${index}.sub_title') is-invalid @enderror" placeholder="Item sub title" name="items[${index}][sub_title]" value="{{ old('items.${index}.sub_title') }}">`;
            html += `        @error('items.${index}.sub_title')`;
            html += `            <span class="text-danger">{{ $message }}</span>`;
            html += `        @enderror`;
            html += `    </div>`;
            html += `    <div class="col-md-3">`;
            html +=
                `        <select class="form-control form-control-user @error('items.${index}.status') is-invalid @enderror" name="items[${index}][status]">`;
            html += `            <option value="1" selected>Active</option>`;
            html += `            <option value="0">Inactive</option>`;
            html += `        </select>`;
            html += `        @error('items.${index}.status')`;
            html += `            <span class="text-danger">{{ $message }}</span>`;
            html += `        @enderror`;
            html += `    </div>`;
            html += `    <div class="col-md-1">`;
            html +=
                `        <button class="btn btn-danger" type="button" onclick="deletePlanItem(this)" for="#item-${index}"><i class="fa-solid fa-trash"></i></button>`;
            html += `    </div>`;
            html += `</div>`;
            return html;
        }
        // Multiple plan item functions end
    </script>
@endsection
