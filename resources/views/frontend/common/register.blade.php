<script>


    function registerSubmit(){
        var formData = $('#register-form').serializeArray();
        var formUrl = $('#register-form').attr('action');
        load.show();
        $.ajax({
            url: formUrl,
            method: "POST",
            data: formData,
            dataType: 'json',
            success: function(data) {
                load.hide();
                console.log(data);
                if (data.status == 'success') {
                    $('#login').modal('hide');
                    Swal.fire({
                        title: 'Success',
                        text: data.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    }).then((_) => {
                        $('#email-otp-verify').find('[name="user_id"]').val(data.user_id);
                        $('#email-verify').modal('show');
                    });
                } else {
                    Swal.fire({
                        title: 'Failed',
                        text: data.message,
                        icon: 'error',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    });
                }
            },
            error: function(xhr, status, error) {
                load.hide();
                if (xhr.status === 422) {
                    // Validation error response
                    let errors = xhr.responseJSON.errors;
                    let errorMessageAll = "";
                    for (let field in errors) {
                        errorMessageAll += errors[field].join(" ") + "\n";
                        let errorMessage = errors[field].join(" ") + "\n";
                        let input = $('[name="' + field + '"]');
                        input.next('.text-danger').remove();
                        let errorHtml = '<span class="text-danger">' + errorMessage + '</span>';
                        input.addClass("is-invalid").after(errorHtml);
                    }
                    Swal.fire({
                        title: 'Validation Error',
                        text: errorMessageAll,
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
            }
        });
    }

    function submitOtpVerify(){
        var formData = $('#email-otp-verify').serializeArray();
        var formUrl = $('#email-otp-verify').attr('action');
        load.show();
        $.ajax({
            url: formUrl,
            method: "POST",
            data: formData,
            dataType: 'json',
            success: function(data) {
                load.hide();
                console.log(data);
                if (data.status == 'success') {
                    Swal.fire({
                        title: 'Success',
                        text: data.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    }).then((_) => {
                        $('#email-otp-verify').find('[name="user_id"]').val('');
                        $('#email-otp-verify').find('[name="code"]').val('');
                        $('#email-verify').modal('hide');
                        window.location.href = data.redirect_url;
                    });
                } else {
                    Swal.fire({
                        title: 'Failed',
                        text: data.message,
                        icon: 'error',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    });
                }
            },
            error: function(xhr, status, error) {
                load.hide();
                if (xhr.status === 422) {
                    // Validation error response
                    let errors = xhr.responseJSON.errors;
                    let errorMessageAll = "";
                    for (let field in errors) {
                        errorMessageAll += errors[field].join(" ") + "\n";
                        let errorMessage = errors[field].join(" ") + "\n";
                        let input = $('[name="' + field + '"]');
                        input.next('.text-danger').remove();
                        let errorHtml = '<span class="text-danger">' + errorMessage + '</span>';
                        input.addClass("is-invalid").after(errorHtml);
                    }
                    Swal.fire({
                        title: 'Validation Error',
                        text: errorMessageAll,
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
            }
        });
    }

</script>
