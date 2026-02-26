<script>
    function clientSearch() {
        var userid = $('#client-add-form').find('[name="find_client"]').val();
        if (userid != "") {
            $.ajax({
                url: "{{ route('users.clients.get-users') }}",
                method: "GET",
                data: {
                    id: userid,
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    swal.fire({
                        title: "Attention",
                        text: "Are you use this user for your client?",
                        icon: "info",
                        showCloseButton: true,
                        showCancelButton: true,
                        confirmButtonText: `Yes`,
                    }).then((result) => {
                        if (result.value == true) {
                            $('#client-add-form').find('[name="first_name"]').val(data.first_name);
                            $('#client-add-form').find('[name="last_name"]').val(data.last_name);
                            $('#client-add-form').find('[name="email"]').val(data.email);
                            $('#client-add-form').find('[name="mobile_number"]').val(data
                                .mobile_number);

                            // Dynamically set the status options
                            let statusOptions =
                                `<option value="1" ${data.status == 1 ? 'selected' : ''}>Active</option>
                                                    <option value="0" ${data.status == 0 ? 'selected' : ''}>Inactive</option>`;
                            $('#client-add-form').find('[name="status"]').html(statusOptions);
                        }
                    });

                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: (xhr.responseJSON?.message || error),
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    });
                }
            });
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: "Please input a client uid",
                showConfirmButton: false,
                timerProgressBar: true,
                timer: 1500
            });
        }
    }
</script>
