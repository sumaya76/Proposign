@extends('admin.layouts.app')

@section('title', 'Resource Category List')
@section('css')
<style>
    #copperModal .modal-dialog {
        width: 100%;
        max-width: 90%;
        max-height: 90vh;
        margin: 0 auto;
        overflow: hidden;
    }
    #copperModal .modal-body {
        max-height: 70vh;
        overflow-y: auto;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #copperModal .modal-body img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    @media (min-width: 992px) {
        #copperModal .modal-dialog {
            max-width: 70%;
        }
    }
</style>
@include('admin.common.datatable_style')
@endsection
@section('content')
    <div class="container-fluid category-list">

        <!-- Page Heading -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Resource Categories</h1>
            <div class="d-flex align-items-center justify-content-between bd-highlight">
                @can('resource-category-create')
                    <button class="btn btn-sm btn-primary mr-3" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus"></i> New Resource Category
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
                <h6 class="m-0 font-weight-bold text-primary">All Resource Category</h6>

            </div>
            <div class="card-body table-responsive">
                <table id="resCategoryTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Short Description</th>
                            <th>Image</th>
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

    @include('admin.res_categories.add-modal')
    @include('admin.res_categories.edit-modal')

@endsection

@section('scripts')
<script src="{{ asset('admin/vendor/bootstrap-5.1.3-dist/js/bootstrap.bundle.js') }}"></script>
@include('admin.common.datatable_js')
<script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
@if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timerProgressBar: true,
                timer: 1500
            });
        });
    </script>
@endif
@if(session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "{{ session('error') }}",
                showConfirmButton: false,
                timerProgressBar: true,
                timer: 1500
            });
        });
    </script>
@endif
@if($errors->any())
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let errorMessages = '';
            @foreach($errors->all() as $error)
                errorMessages += '{{ $error }}<br>';
            @endforeach

            Swal.fire({
                icon: 'error',
                title: 'Field Error',
                html: errorMessages,
                showConfirmButton: false,
                timerProgressBar: true,
                timer: 1500
            }).then((result) => {
                // console.log("idhodshgdf");
                $('#addModal').modal('show');
            });
        });
    </script>
@endif
<script>
    // ----------------------------------------------------- Datatable
    function showDatatable(){
        var devisData = $('#resCategoryTable').DataTable({
            bAutoWidth: false,
            processing: true,
            serverSide: true,
            iDisplayLength: 10,
            ajax: {
                url: "{{ route('super-admin.resource.categories.get') }}",
                method: "GET",
                data: function (d) {
                    d._token = "{{ csrf_token() }}";
                }
            },
            columnDefs: [
                {width: '5%', className: 'text-center', targets: [0] },
                {width: '5%', className: 'text-center', targets: [3] },
            ],
             columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                {data: 'name', name: 'name'},
                {data: 'short_description', name: 'short_description'},
                {data: 'image', name: 'image'},
                {data: 'status', name: 'status'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            "aaSorting": [],
            language: {
                emptyTable: '<div class="py-4 border-1">No available resource</div>'
            },
        });
    }
    showDatatable();

    let editorInstance4;
    function editResourceCategory(id){
        $("#preloader").fadeIn(0);
        var catId = $(id).attr('data-id');
        $.ajax({
            url: "{{ route('super-admin.resource.category.get') }}",
            method: "GET",
            data: {
                id: catId,
                "_token": "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function(data) {
                $("#preloader").fadeOut(0);
                console.log(data);
                $('#resource-category-edit-form').find('input[name="id"]').val(data.id);
                $('#resource-category-edit-form').find('input[name="name"]').val(data.name);
                $('#resource-category-edit-form').find('textarea[name="short_description"]').val(data.short_description);
                $('#resource-category-edit-form #res_edit_image_preview').css({
                        "background-image": 'url("{{ asset('') }}' + data.image + '")',
                        "background-size": "contain",
                        "background-position": "center",
                        "background-repeat": "no-repeat"
                    }).html("");
                // Dynamically set the status options
                let statusOptions = `<option value="1" ${data.status == 1 ? 'selected' : ''}>Active</option>
                                    <option value="0" ${data.status == 0 ? 'selected' : ''}>Inactive</option>`;
                $('#resource-category-edit-form').find('[name="status"]').html(statusOptions);
                $('#editModal').modal('toggle');
            }
        });
    }


    function deleteResourceCategory(id){
        var catId = $(id).attr('data-id');
        swal.fire({
            title: "Are you sure?",
            text: "You want to delete this resource category",
            icon: "warning",
            showCloseButton: true,
            showCancelButton: true,
            confirmButtonText: `Delete`,
        }).then((result) => {
            if (result.value == true) {
                $("#preloader").fadeIn(0);
                $.ajax({
                    url: "{{ route('super-admin.resource.category.delete') }}",
                    method: "POST",
                    data: {
                        id: catId,
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        $("#preloader").fadeOut(0);
                        $('#resCategoryTable').DataTable().ajax.reload();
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
                        $("#preloader").fadeOut(0);
                        $('#resCategoryTable').DataTable().ajax.reload();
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
