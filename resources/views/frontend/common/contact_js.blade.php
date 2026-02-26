<script>
    $(document).ready(function () {
        $('#contact-form').on('submit', function (e) {
            e.preventDefault();

            let formData = new FormData(this);
            $.ajax({
                url: "{{ route('contact.store') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    alert(response.message);
                    $('#contact-form')[0].reset();
                },
                error: function (xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = "";
                        $.each(errors, function (key, value) {
                            errorMessages += value[0] + "\n";
                        });
                        alert(errorMessages);
                    } else {
                        alert(xhr.responseJSON.message);
                    }
                }
            });
        });
    });

</script>
