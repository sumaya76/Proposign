<script>
    function teamSearch() {
        var userid = $('#team-add-form').find('[name="find_team"]').val();
        if (userid != "") {
            $.ajax({
                url: "{{ route('users.teams.get-users') }}",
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
                        text: "Are you use this user for your team?",
                        icon: "info",
                        showCloseButton: true,
                        showCancelButton: true,
                        confirmButtonText: `Yes`,
                    }).then((result) => {
                        if (result.value == true) {
                            $('#team-add-form').find('#name').text(data.full_name);
                            $('#team-add-form').find('#email').text(data.email);
                            $('#team-add-form').find('#phone').text(data.mobile_number);

                            if (data.user_info != null && data.user_info.profile_image_url !=
                                null) {
                                $('#team-add-form').find('#user-image').attr('src',
                                    "{{ asset('uploads/') }}/" + data.user_info
                                    .profile_image_url);
                            } else {
                                $('#team-add-form').find('#user-image').attr('src', data
                                .avatar_url);
                            }
                            $('#createTeam').prop('disabled', false);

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
                text: "Please input a team uid",
                showConfirmButton: false,
                timerProgressBar: true,
                timer: 1500
            });
        }
    }
</script>
