<script>
    function initSection(data) {
        @can('proposal-create', 'proposal-edit')
            if (data.status != 2) {
                $(".sections").find('.section').each(function() {
                    $(this).find('.add-section-btn').hide();
                    $(this).hover(function() {
                        $(this).toggleClass("border border-primary");
                        $(this).find('.add-section-btn').toggle();
                    });
                });
            }
        @endcan
    }

    function addSection(sectionData) {
        var sectionId = $(sectionData).attr('data-id');
        var proId = $(sectionData).attr('data-pro-id');
        if (sectionId != "") {
            $.ajax({
                url: "{{ route('users.section.get') }}",
                method: "GET",
                data: {
                    id: sectionId,
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    $('.modal-title').text("Create a new section");
                    $('#section-form').attr('action', "{{ route('users.section.add') }}");
                    $('#section-form').find('[name="title"]').val('');
                    $('#section-form').find('[name="sub_title"]').val('');
                    if (CKEDITOR.instances.editor) {
                        CKEDITOR.instances.editor.setData();
                    }
                    $('#section-form').find('[name="status"]').html(
                        '<option value="1" selected>Active</option><option value="0">Inactive</option>');
                    $('#sectionModal').find('#submitBtn').html("Create");

                    $('#sectionModal').find('#section-id').val(sectionId);
                    $('#sectionModal').find('#proposal-id').val(proId);
                    $('#sectionModal').modal('toggle');
                }
            });
        } else {
            $('.modal-title').text("Create a new section");
            $('#section-form').attr('action', "{{ route('users.section.add') }}");
            $('#section-form').find('[name="title"]').val('');
            $('#section-form').find('[name="sub_title"]').val('');
            if (CKEDITOR.instances.editor) {
                CKEDITOR.instances.editor.setData();
            }
            $('#section-form').find('[name="status"]').html(
                '<option value="1" selected>Active</option><optiovalue="0">Inactive</option>');
            $('#sectionModal').find('#submitBtn').html("Create");

            $('#sectionModal').find('#section-id').val(sectionId);
            $('#sectionModal').find('#proposal-id').val(proId);
            $('#sectionModal').modal('toggle');
        }
    }

    function editSection(sectionData) {
        var sectionId = $(sectionData).attr('data-id');
        $.ajax({
            url: "{{ route('users.section.get') }}",
            method: "GET",
            data: {
                id: sectionId,
                "_token": "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function(data) {
                console.log(data);
                $('.modal-title').text("Update this section");
                $('#section-form').attr('action', "{{ route('users.section.update') }}");
                $('#section-form').find('[name="title"]').val(data.title);
                $('#section-form').find('[name="sub_title"]').val(data.sub_title);
                if (CKEDITOR.instances.editor) {
                    CKEDITOR.instances.editor.setData(data.description);
                }
                var options = '';
                if (data.status == 1) {
                    options =
                        '<option value="1" selected>Active</option><option value="0">Inactive</option>';
                } else {
                    options =
                        '<option value="1">Active</option><option value="0" selected>Inactive</option>';
                }
                $('#section-form').find('[name="status"]').html(options);

                $('#sectionModal').find('#submitBtn').html("Update");

                $('#sectionModal').find('#section-id').val(sectionId);
                $('#sectionModal').modal('toggle');
            }
        });
    }

    function deleteSection(sectionData) {
        var sectionId = $(sectionData).attr('data-id');
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be delete this section!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true
        }).then((result) => {
            console.log(result);
            if (result.value == true) {
                $.ajax({
                    url: "{{ route('users.section.delete') }}",
                    method: "POST",
                    data: {
                        id: sectionId,
                        "_token": "{{ csrf_token() }}"
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data.status == 'success') {
                            Swal.fire({
                                title: 'Success',
                                text: data.message,
                                icon: 'success',
                                showConfirmButton: false,
                                timerProgressBar: true,
                                timer: 1500
                            }).then((_) => {
                                loadData();
                            });
                        } else {
                            Swal.fire({
                                title: 'Failed',
                                text: data.message,
                                icon: 'error',
                                showConfirmButton: false,
                                timerProgressBar: true,
                                timer: 1500
                            }).then((_) => {
                                loadData();
                            });
                        }
                        console.log(data);
                    },
                });
            } else {
                Swal.fire({
                    title: "Cancelled",
                    text: "Your section is safe",
                    icon: "error",
                    showConfirmButton: false,
                    timerProgressBar: true,
                    timer: 1500
                });
            }
        });

    }

    function submitSection() {
        event.preventDefault();
        var formData = $('#section-form').serializeArray();
        var formUrl = $('#section-form').attr('action');
        formData.push({
            name: 'description',
            value: CKEDITOR.instances.editor.getData()
        });

        $.ajax({
            url: formUrl,
            method: "POST",
            data: formData,
            dataType: 'json',
            success: function(data) {
                console.log(data);
                if (data.status == 'success') {
                    $('#sectionModal').modal('toggle');
                    Swal.fire({
                        title: 'Success',
                        text: data.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    }).then((_) => {
                        loadData();
                    });
                } else {
                    Swal.fire({
                        title: 'Failed',
                        text: data.message,
                        icon: 'error',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    }).then((_) => {
                        loadData();
                    });
                }
            },
            error: function(xhr, status, error) {
                console.log(xhr.status);
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    $('.is-invalid').removeClass('is-invalid');
                    $('.invalid-feedback').remove();

                    $.each(errors, function(field, messages) {
                        var input = $('[name="' + field + '"]');
                        input.addClass('is-invalid');

                        input.after('<span class="text-danger">' + messages[0] + '</span>');
                    });
                }
                if (xhr.status === 403) {
                    Swal.fire({
                        title: xhr.statusText,
                        text: xhr.responseJSON.message,
                        icon: 'error',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    });
                } else {
                    console.error('An unexpected error occurred:', error);
                }
            }
        });
    }

    function reviewerComment(sectionData) {
        var sectionId = $(sectionData).attr('data-id');
        if (sectionId != "") {
            $.ajax({
                url: "{{ route('users.section.get') }}",
                method: "GET",
                data: {
                    id: sectionId,
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(data) {
                    // console.log(data);
                    $('#section-comment-form').attr('action', "{{ route('users.section.comment.add') }}");
                    $('#section-comment-form').find('[name="section_id"]').val(sectionId);
                    sectionComments(data.section_comments);
                    $('#sectionCommentModal').modal('toggle');
                }
            });
        } else {

        }
    }

    function sectionComments(comments) {
        $("#section-comment-list").html("");
        if(comments.length > 0){
            comments.forEach(comment => {
                $html = '';
                $html += '<li class="list-group-item d-flex justify-content-between align-items-center shadow-sm">';
                $html += '    <div>';
                $html += '        <strong>' + comment.user.full_name + '</strong><br>';
                $html += '        <small class="text-muted">' + comment.comment + '</small>';
                $html += '    </div>';
                $html += '    <div>';
                if (comment.status == 2) {
                    $html += '      <i class="fa-solid fa-comment-xmark text-danger fs-4"></i>';
                } else if (comment.status == 1) {
                    $html += '      <i class="fa-solid fa-comment-check text-success fs-4"></i>';
                } else {
                    $html += '      <i class="fa-solid fa-comment-dots text-secondary fs-4"></i>';
                }
                $html += '    </div>';
                $html += '</li>';
                $("#section-comment-list").append($html);
            });
        }else{
            $html = '';
            $html += '<li class="list-group-item text-center text-muted">';
            $html += '    <div class="py-2"><i class="fas fa-user-slash fa-lg mb-1"></i><br>Comments not found</div>';
            $html += '</li>';
            $("#section-comment-list").html($html);
        }
    }

    function sectionCommentSave() {
        var formData = $('#section-comment-form').serializeArray();
        $.ajax({
            url: "{{ route('users.section.comment.add') }}",
            method: "POST",
            data: formData,
            dataType: 'json',
            success: function(data) {
                console.log("Return Data : ", data);
                // $("#preloader").fadeOut(0);
                if (data.status == 'success') {
                    Swal.fire({
                        title: 'Success',
                        text: data.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    }).then((_) => {
                        sectionComments(data.comments);
                    });
                } else {
                    Swal.fire({
                        title: 'Failed',
                        text: data.message,
                        icon: 'error',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    }).then((_) => {
                        sectionComments(data.comments);
                    });
                }
            },
            error: function(xhr, status, error) {
                // $("#preloader").fadeOut(0);
                if (xhr.status === 422) {
                    // Validation error response
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = "";
                    for (let field in errors) {
                        errorMessage += errors[field].join(" ") + "\n";
                        let input = $('[name="' + field + '"]');
                        input.next('.text-danger').remove();
                        let errorHtml = '<span class="text-danger">' + errorMessage + '</span>';
                        input.addClass("is-invalid").after(errorHtml);
                    }
                    Swal.fire({
                        title: 'Validation Error',
                        text: errorMessage,
                        icon: 'warning',
                        showConfirmButton: true
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: "Something went wrong. Please try again.",
                        icon: 'error',
                        showConfirmButton: true
                    });
                }
                sectionComments(data.comments);
            }
        });
    }

    function creatorReview(sectionData) {
        var sectionId = $(sectionData).attr('data-id');
        if (sectionId != "") {
            $.ajax({
                url: "{{ route('users.section.get') }}",
                method: "GET",
                data: {
                    id: sectionId,
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(data) {
                    // console.log(data);
                    $('#section-creator-comment-form').find('[name="section_id"]').val(sectionId);
                    sectionCreatorComments(data.section_comments);
                    $('#sectionCreatorCommentModal').modal('toggle');
                }
            });
        } else {

        }
    }

    function sectionCreatorComments(comments) {
        $("#section-creator-comment-list").html("");
        if(comments.length > 0){
            comments.forEach((comment, index) => {
                var activeClass = index < 1 ? 'active' : '';
                $html = '';
                $html += '<button type="button" class="btn btn-outline-primary ' + activeClass +
                    ' text-start d-flex justify-content-between align-items-center shadow-sm" onClick="changeReviewStatus(this)" data-id="' +
                    comment.id + '" data-status="' + comment.status + '">';
                $html += '  <div id="comment-info">';
                $html += '     <strong>' + comment.user.full_name + '</strong><br>';
                $html += '     <small>' + comment.comment + '</small>';
                $html += '  </div>';
                if (comment.status == 2) {
                    $html += '  <i class="fa-solid fa-comment-xmark text-danger fs-4"></i>';
                } else if (comment.status == 1) {
                    $html += '  <i class="fa-solid fa-comment-check text-success fs-4"></i>';
                } else {
                    $html += '  <i class="fa-solid fa-comment-dots text-secondary fs-4"></i>';
                }
                $html += '</button>';
                $("#section-creator-comment-list").append($html);
            });
        }else{
            $html = '';
            $html += '<button type="button" class="btn btn-outline-primary" disabled>';
            $html += '    <div class="py-2"><i class="fas fa-user-slash fa-lg mb-1"></i><br>Comments not found</div>';
            $html += '</button>';
            $("#section-creator-comment-list").html($html);
        }
        changeReviewStatus($("#section-creator-comment-list").find('.active'));
    }

    function changeReviewStatus(commentBtn) {
        $("#section-creator-comment-list").find('.active').removeClass('active');
        $(commentBtn).addClass('active');
        var commentId = $(commentBtn).attr('data-id');
        var commentStatus = parseInt($(commentBtn).attr('data-status'), 10);
        $("#section-creator-comment-form").find('[name="comment_id"]').val(commentId);
        $("#section-creator-comment-form").find('#comment-info').html($(commentBtn).find('#comment-info').html());
        $('#section-creator-comment-form').find('[name="status"]').val(commentStatus).change();
    }

    function sectionCommentUpdate() {
        var formData = $('#section-creator-comment-form').serializeArray();
        $.ajax({
            url: "{{ route('users.section.comment.update') }}",
            method: "POST",
            data: formData,
            dataType: 'json',
            success: function(data) {
                console.log("Return Data : ", data);
                // $("#preloader").fadeOut(0);
                if (data.status == 'success') {
                    Swal.fire({
                        title: 'Success',
                        text: data.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    }).then((_) => {
                        sectionCreatorComments(data.comments);
                        loadData();
                    });
                } else {
                    Swal.fire({
                        title: 'Failed',
                        text: data.message,
                        icon: 'error',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    }).then((_) => {
                        sectionCreatorComments(data.comments);
                    });
                }
            },
            error: function(xhr, status, error) {
                // $("#preloader").fadeOut(0);
                if (xhr.status === 422) {
                    // Validation error response
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = "";
                    for (let field in errors) {
                        errorMessage += errors[field].join(" ") + "\n";
                        let input = $('[name="' + field + '"]');
                        input.next('.text-danger').remove();
                        let errorHtml = '<span class="text-danger">' + errorMessage + '</span>';
                        input.addClass("is-invalid").after(errorHtml);
                    }
                    Swal.fire({
                        title: 'Validation Error',
                        text: errorMessage,
                        icon: 'warning',
                        showConfirmButton: true
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: "Something went wrong. Please try again.",
                        icon: 'error',
                        showConfirmButton: true
                    });
                }
                sectionCreatorComments(data.comments);
            }
        });
    }
</script>
