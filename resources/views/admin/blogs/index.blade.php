@extends('admin.layouts.app')

@section('title', 'Blogs List')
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
            <h1 class="h3 mb-0 text-gray-800">Blogs</h1>
            <div class="d-flex align-items-center justify-content-between bd-highlight">
                @can('blog-create')
                    <button class="btn btn-sm btn-primary mr-3" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus"></i> New Blog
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
                <h6 class="m-0 font-weight-bold text-primary">All Blog</h6>

            </div>
            <div class="card-body table-responsive">
                <table id="blogTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Short Description</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th>Is-Success</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('admin.blogs.add-modal')
    @include('admin.blogs.edit-modal')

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
        var devisData = $('#blogTable').DataTable({
            bAutoWidth: false,
            processing: true,
            serverSide: true,
            iDisplayLength: 10,
            ajax: {
                url: "{{ route('super-admin.blogs.get') }}",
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
                {data: 'short_description', name: 'short_description'},
                {data: 'description', name: 'description'},
                {data: 'image', name: 'image'},
                {data: 'status', name: 'status'},
                {data: 'is_success', name: 'is_success'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            "aaSorting": [],
            language: {
                emptyTable: '<div class="py-4 border-1">No available proposal</div>'
            },
        });
    }
    showDatatable();

    let editorInstance4;
    let editorInstance5;

    function editBlog(id) {
        $("#preloader").fadeIn(0);
        var catId = $(id).attr('data-id');

        $.ajax({
            url: "{{ route('super-admin.blog.get') }}",
            method: "GET",
            data: {
                id: catId,
                "_token": "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function(data) {
                $("#preloader").fadeOut(0);
                console.log(data);

                $('#blog-edit-form').find('input[name="id"]').val(data.blog.id);
                $('#blog-edit-form').find('input[name="title"]').val(data.blog.title);
                $('#blog-edit-form').find('input[name="media_name"]').val(data.blog.media_name);
                $('#blog-edit-form').find('input[name="video_url"]').val(data.blog.video_url);
                $('#blog-edit-form #blog_edit_image_preview').css({
                        "background-image": 'url("{{ asset('') }}' + data.blog.image + '")',
                        "background-size": "contain",
                        "background-position": "center",
                        "background-repeat": "no-repeat"
                    }).html("");
                $('#blog-edit-form #details_edit_image_preview').css({
                        "background-image": 'url("{{ asset('') }}' + data.blog.details_image + '")',
                        "background-size": "contain",
                        "background-position": "center",
                        "background-repeat": "no-repeat"
                    }).html("");

                // Short Description
                if (editorInstance4) {
                    editorInstance4.setData(data.blog.short_description);
                } else {
                    $('#blog-edit-form').find('textarea[name="short_description"]').val(data.blog.short_description);
                }

                // Description
                if (editorInstance5) {
                    editorInstance5.setData(data.blog.description);
                } else {
                    $('#blog-edit-form').find('textarea[name="description"]').val(data.blog.description);
                }

                // Populate blog categories dynamically
                let categoryOptions = '';
                data.blogCategories.forEach(category => {
                    categoryOptions += `<option value="${category.id}" ${data.blog.category_id == category.id ? 'selected' : ''}>${category.name}</option>`;
                });
                $('#blog-edit-form').find('[name="category_id"]').html(categoryOptions);

                // Populate status dynamically
                let statusOptions = `
                    <option value="1" ${data.blog.status == 1 ? 'selected' : ''}>Active</option>
                    <option value="0" ${data.blog.status == 0 ? 'selected' : ''}>Inactive</option>`;
                $('#blog-edit-form').find('[name="status"]').html(statusOptions);

                // Populate is_success dynamically
                let successOptions = `
                    <option value="1" ${data.blog.is_success == 1 ? 'selected' : ''}>Yes</option>
                    <option value="0" ${data.blog.is_success == 0 ? 'selected' : ''}>No</option>`;
                $('#blog-edit-form').find('[name="is_success"]').html(successOptions);

                $('#editModal').modal('toggle');
            }
        });
    }

    // Initialize CKEditor for short description
    document.addEventListener("DOMContentLoaded", function () {
        ClassicEditor
            .create(document.querySelector('#editor4'))
            .then(editor => {
                editorInstance4 = editor; // Correctly assign instance
            })
            .catch(error => {
                console.error(error);
            });
    });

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


    function deleteBlog(id){
        var catId = $(id).attr('data-id');
        swal.fire({
            title: "Are you sure?",
            text: "You want to delete this work",
            icon: "warning",
            showCloseButton: true,
            showCancelButton: true,
            confirmButtonText: `Delete`,
        }).then((result) => {
            if (result.value == true) {
                $("#preloader").fadeIn(0);
                $.ajax({
                    url: "{{ route('super-admin.blog.delete') }}",
                    method: "POST",
                    data: {
                        id: catId,
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        $("#preloader").fadeOut(0);
                        $('#blogTable').DataTable().ajax.reload();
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
                        $('#blogTable').DataTable().ajax.reload();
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
    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(editor => {
            console.log(editor);
        })
        .catch(error => {
            console.error(error);
        });
</script>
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
@endsection
