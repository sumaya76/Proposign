@extends('admin.layouts.app')

@section('title', 'Resources List')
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
            <h1 class="h3 mb-0 text-gray-800">Resources</h1>
            <div class="d-flex align-items-center justify-content-between bd-highlight">
                @can('resource-create')
                    <button class="btn btn-sm btn-primary mr-3" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus"></i> New Resource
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
                <h6 class="m-0 font-weight-bold text-primary">All Resource</h6>

            </div>
            <div class="card-body table-responsive">
                <table id="resourceTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <!-- <th>Short Description</th> -->
                            <th>Description</th>
                            <th>details Image</th>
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

    @include('admin.resources.add-modal')
    @include('admin.resources.edit-modal')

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
        var devisData = $('#resourceTable').DataTable({
            bAutoWidth: false,
            processing: true,
            serverSide: true,
            iDisplayLength: 10,
            ajax: {
                url: "{{ route('super-admin.resources.get') }}",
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
                {data: 'title', name: 'title'},
                {data: 'description', name: 'description'},
                {data: 'details_image', name: 'details_image'},
                {data: 'status', name: 'status'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            "aaSorting": [],
            language: {
                emptyTable: '<div class="py-4 border-1">No available proposal</div>'
            },
        });
    }
    showDatatable();

    let editorInstance5;
    function editResource(id) {
        $("#preloader").fadeIn(0);
        var catId = $(id).attr('data-id');

        $.ajax({
            url: "{{ route('super-admin.resource.get') }}",
            method: "GET",
            data: {
                id: catId,
                "_token": "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function(data) {
                $("#preloader").fadeOut(0);
                console.log(data);

                $('#resource-edit-form').find('input[name="id"]').val(data.resource.id);
                $('#resource-edit-form').find('input[name="title"]').val(data.resource.title);
                $('#resource-edit-form').find('input[name="video_url"]').val(data.resource.video_url);
                $('#resource-edit-form #details_edit_image_preview').css({
                        "background-image": 'url("{{ asset('') }}' + data.resource.details_image + '")',
                        "background-size": "contain",
                        "background-position": "center",
                        "background-repeat": "no-repeat"
                    }).html("");

                // Description
                if (editorInstance5) {
                    editorInstance5.setData(data.resource.description);
                } else {
                    $('#resource-edit-form').find('textarea[name="description"]').val(data.resource.description);
                }

                // Populate resource categories dynamically
                let categoryOptions = '';
                data.resourceCategories.forEach(category => {
                    categoryOptions += `<option value="${category.id}" ${data.resource.category_id == category.id ? 'selected' : ''}>${category.name}</option>`;
                });
                $('#resource-edit-form').find('[name="category_id"]').html(categoryOptions);


                // Populate existing documents and pre-select linked ones
                let documents = '';
                const resourceDocumentIds = Array.isArray(data.resource.documents) ? data.resource.documents.map(doc => doc.id) : [];

                data.resourceDocuments.forEach(document => {
                    let isSelected = resourceDocumentIds.includes(document.id) ? 'selected' : '';
                    documents += `<option value="${document.id}" ${isSelected}>${document.path}</option>`;
                });
                // Append to the select field
                $('#existing-documents').html(documents);
                // Populate status dynamically
                let statusOptions = `
                    <option value="1" ${data.resource.status == 1 ? 'selected' : ''}>Active</option>
                    <option value="0" ${data.resource.status == 0 ? 'selected' : ''}>Inactive</option>`;
                $('#resource-edit-form').find('[name="status"]').html(statusOptions);

                $('#editModal').modal('toggle');
            }
        });
    }

    // Initialize CKEditor for description
    document.addEventListener("DOMContentLoaded", function () {
        ClassicEditor
            .create(document.querySelector('#editor5'))
            .then(editor => {
                editorInstance5 = editor; // Correctly assign instance
            })
            .catch(error => {
                console.error(error);
            });
    });


    function deleteResource(id){
        var catId = $(id).attr('data-id');
        swal.fire({
            title: "Are you sure?",
            text: "You want to delete this resources",
            icon: "warning",
            showCloseButton: true,
            showCancelButton: true,
            confirmButtonText: `Delete`,
        }).then((result) => {
            if (result.value == true) {
                $("#preloader").fadeIn(0);
                $.ajax({
                    url: "{{ route('super-admin.resource.delete') }}",
                    method: "POST",
                    data: {
                        id: catId,
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        $("#preloader").fadeOut(0);
                        $('#resourceTable').DataTable().ajax.reload();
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
                        $('#resourceTable').DataTable().ajax.reload();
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
<script>
    document.getElementById('video_url-video').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const videoURL = URL.createObjectURL(file);
            const video = document.getElementById('videoPreview');
            const source = document.getElementById('videoSource');

            source.src = videoURL;
            video.load();
            video.play();
        }
    });
</script>

<!-- <script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(editor => {
            console.log(editor);
        })
        .catch(error => {
            console.error(error);
        });
</script> -->
<script>
    ClassicEditor
        .create(document.querySelector('#editor1'))
        .then(editor => {
            console.log(editor);
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endsection
