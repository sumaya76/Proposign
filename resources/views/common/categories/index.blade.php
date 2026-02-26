@php
    $layout = auth()->user()->hasRole('Admin') ? 'admin.layouts.app' : 'users.layouts.app';
@endphp
@extends($layout)

@section('title', 'Categories')
@section('css')
    @include('common.common.datatable_style')
@endsection
@section('content')
    <div class="container-fluid category-list">

        <!-- Page Heading -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Categories</h1>
            <div class="d-flex align-items-center justify-content-between bd-highlight">
                @can('category-create')
                    <button class="btn btn-sm btn-primary mr-3" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus"></i> New Category
                    </button>
                @endcan
                {{-- <a href="{{ route('users.export') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-check"></i> Export To Excel
                </a> --}}
            </div>
        </div>
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">All Category</h6>

            </div>
            <div class="card-body table-responsive">
                <table id="categoryTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th>Publicity</th>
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

    @include('common.categories.add-modal')
    @include('common.categories.edit-modal')

@endsection

@section('scripts')
    @include('common.common.datatable_js')
    <script src="{{ asset('admin/vendor/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script>
        // Loading overlay function
        var load = {
            show: function() {
                $('#loading').show();
            },
            hide: function() {
                $('#loading').hide();
            }
        };

        $(document).ready(function() {
            $('.ckeditor').each(function() {
                CKEDITOR.replace($(this).attr('name'));
            });
        });
        // ----------------------------------------------------- Datatable
        function showDatatable() {
            var userRole = "{{ auth()->user()->hasRole('Admin') }}";
            var devisData = $('#categoryTable').DataTable({
                bAutoWidth: false,
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                ajax: {
                    url: "{{ route('users.categories.get') }}",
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
                        width: '10%',
                        className: 'text-center',
                        targets: [3]
                    },
                    {
                        width: '10%',
                        className: 'text-center align-middle',
                        targets: [4]
                    },
                    {
                        width: '10%',
                        className: 'text-center align-middle',
                        targets: [5]
                    },
                    {
                        width: '5%',
                        className: 'text-center align-middle',
                        targets: [6]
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
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'image',
                        name: 'image'
                    },
                    {
                        data: 'publicity',
                        name: 'publicity',
                        visible: userRole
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
        }
        showDatatable();

        function editCategory(id) {
            load.show();
            var catId = $(id).attr('data-id');
            $.ajax({
                url: "{{ route('super-admin.category.get') }}",
                method: "GET",
                data: {
                    id: catId,
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(data) {
                    load.hide();
                    // console.log(data);
                    $('#category-edit-form').find('input[name="id"]').val(data.id);
                    $('#category-edit-form').find('input[name="title"]').val(data.name);
                    // $('#category-edit-form').find('textarea[name="description"]').val(data.description);
                    var editorId = $('#category-edit-form').find('.ckeditor').attr('id');
                    CKEDITOR.instances[editorId].setData(data.description);
                    $('#category-edit-form #cat_edit_image_preview').css({
                        "background-image": 'url("{{ asset('') }}' + data.image + '")',
                        "background-size": "contain",
                        "background-position": "center",
                        "background-repeat": "no-repeat"
                    }).html("");

                    let isPriceOptions = `<option value="1" ${data.is_public == 1 ? 'selected' : ''}>Public</option>
                    <option value="0" ${data.is_public == 0 ? 'selected' : ''}>Private</option>`;
                    $('#category-edit-form').find('[name="is_public"]').html(isPriceOptions);

                    let statusOptions = `<option value="1" ${data.is_active == 1 ? 'selected' : ''}>Active</option>
                    <option value="0" ${data.is_active == 0 ? 'selected' : ''}>Inactive</option>`;
                    $('#category-edit-form').find('[name="status"]').html(statusOptions);

                    $('#editModal').modal('toggle');
                }
            });
        }

        function deleteCategory(id) {
            var catId = $(id).attr('data-id');
            swal.fire({
                title: "Are you sure?",
                text: "You want to delete this category",
                icon: "warning",
                showCloseButton: true,
                showCancelButton: true,
                confirmButtonText: `Delete`,
            }).then((result) => {
                if (result.value == true) {
                    load.show();
                    $.ajax({
                        url: "{{ route('super-admin.category.delete') }}",
                        method: "POST",
                        data: {
                            id: catId,
                            "_token": "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            load.hide();
                            $('#categoryTable').DataTable().ajax.reload();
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
                            load.hide();
                            $('#categoryTable').DataTable().ajax.reload();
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
