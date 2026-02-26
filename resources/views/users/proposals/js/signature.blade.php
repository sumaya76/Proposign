<script>
    // function initSignature() {
    //     $(document).find('.signature-view').each(function() {
    //         $(this).find('.signature-edit').hide();
    //         $(this).hover(function() {
    //             let isControlEnabled = $(this).attr('data-control') === 'true' || $(this).attr(
    //                 'data-control') === '1';
    //             isControlEnabled = Boolean(JSON.parse(isControlEnabled));
    //             if (isControlEnabled) {
    //                 $(this).toggleClass("border border-secondary");
    //                 $(this).find('.signature-edit').toggle();
    //             }
    //         });
    //     });
    // }

    function updateSignature(sigData) {
        var signatureId = $(sigData).attr('data-id');
        var dataType = $(sigData).attr('data-type');

        $('#signature-form').find('[name="data_type"]').val(dataType);
        $('#signature-form').find('[name="signature_id"]').val(signatureId);

        // get user signeture
        $.ajax({
            url: "{{ route('users.signature.get') }}",
            method: "POST",
            data: {
                "_token": "{{ csrf_token() }}",
                signature_id: signatureId,
                data_type: dataType,
            },
            dataType: 'json',
            success: function(data) {
                console.log("Signature", data);
                getAndSetSignatureData(data);

                // ---------------- All tab conteiner hide and selected tab show
                $('#signature-form').find('.sig-view').hide();
                var selectedId = $('#signature-form').find('input:checked').attr('data-show');
                $(selectedId).toggle();

                $('#signatureModal').modal('toggle');
            },
            error: function() {
                $('#signature-form').find('.defult-signature').text("Please type a signature");
            }
        });
        // ------
    }

    function getAndSetSignatureData(data) {
        if (data.title != null) {
            $('#signature-form').find('.defult-signature').text(data.title);
        } else {
            $('#signature-form').find('.defult-signature').text("Please type a signature");
        }
        if(data.image != null){
            var oldImage = '{{ asset('') }}' + data.image;
            $('#upload-image-view').css({
                "background-image": "url('" + oldImage + "')",
                "background-size": "contain",
                "background-position": "center",
                "background-repeat": "no-repeat"
            });
        }
    }

    // ---------------- Tab change function
    $('#signature-form').find('input[name="sig_type"]').on('change', function() {
        $('#signature-form').find('.sig-view').each(function() {
            $(this).hide();
        });

        var selectedValue = $(this).val();
        var selectedId = $(this).attr('data-show');
        $(selectedId).toggle();

        // console.log("Selected Signature Option:", selectedValue);
        if (selectedValue === "1") {
            console.log("Showing Id : ", selectedId);
        } else if (selectedValue === "2") {
            console.log("Showing Id : ", selectedId);
        } else if (selectedValue === "3") {
            console.log("Showing Id : ", selectedId);
            window.onresize = resizeCanvas;
            resizeCanvas();
        }
    });

    // ---------------- Signature image browse function
    $('#imageUpload').on('change', function(event) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var base64Image = e.target.result;
            $("#baseImage").val(base64Image);
            $('#upload-image-view').css({
                "background-image": "url('" + base64Image + "')",
                "background-size": "contain",
                "background-position": "center",
                "background-repeat": "no-repeat"
            });
        };
        reader.readAsDataURL(event.target.files[0]);
    });

    function saveSignature() {
        var formData = $('#signature-form').serializeArray();

        var selectedValue = formData.find(field => field.name === 'sig_type')?.value || null;

        if (selectedValue === "1") {
            console.log("Showing Id : ", selectedValue);
            if ($('#signature-form').find('.defult-signature').text() != "") {
                formData.push({
                    name: 'title',
                    value: $('#signature-form').find('.defult-signature').text()
                });
                uploadSignature(formData);
            } else {
                Swal.fire({
                    title: 'Failed',
                    text: "Please type a signature",
                    icon: 'error',
                    showConfirmButton: false,
                    timerProgressBar: true,
                    timer: 1500
                });
            }
        } else if (selectedValue === "2") {
            console.log("Showing Id : ", selectedValue);
            if (formData.find(field => field.name === 'upload_image') != null) {
                uploadSignature(formData);
            } else {
                Swal.fire({
                    title: 'Failed',
                    text: "Please upload a signature",
                    icon: 'error',
                    showConfirmButton: false,
                    timerProgressBar: true,
                    timer: 1500
                });
            }
        } else if (selectedValue === "3") {
            console.log("Showing Id : ", selectedValue);
            if (!signaturePad.isEmpty()) {
                formData.push({
                    name: 'drow_image',
                    value: signaturePad.toDataURL()
                });
                uploadSignature(formData)
            } else {
                Swal.fire({
                    title: 'Failed',
                    text: "Please draw a signature",
                    icon: 'error',
                    showConfirmButton: false,
                    timerProgressBar: true,
                    timer: 1500
                });
            }
        }

    }

    function uploadSignature(formData) {
        $.ajax({
            url: "{{ route('users.signature.save') }}",
            method: "POST",
            data: formData,
            dataType: 'json',
            success: function(data) {
                if (data.status == 'success') {
                    $('#signatureModal').modal('toggle');
                    Swal.fire({
                        title: 'Success',
                        text: data.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    }).then((_) => {
                        location.reload();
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
    }
</script>
