<script>
    // function settingProposal(data){
    //     var proId = $(data).attr("data-id");
    //     $('#settingsModal').find('#proposal-id').val(proId);
    //     $('#settingsModal').modal('toggle');
    // }

    function fileProposalsCrop(data) {
        let name = $(data).attr('name');
        let img_size = $(data).attr('data-size');
        let img_ratio = $(data).attr('data-ratio');
        $("#cropperProposalModal #crop").attr('data-name', name);
        $("#cropperProposalModal #crop").attr('data-size', img_size);
        $("#cropperProposalModal #crop").attr('data-ratio', img_ratio);
    }

    var $proposalModal = $('#cropperProposalModal');
    var proposalImage = document.getElementById('proposal-image');
    var cropper;
    $("body").on("change", ".proposal-image", function(e) {
        var files = e.target.files;
        var done = function(url) {
            proposalImage.src = url;
            $proposalModal.modal('show');
        };
        var reader;
        var file;
        var url;
        if (files && files.length > 0) {
            file = files[0];
            if (URL) {
                done(URL.createObjectURL(file));
            } else if (FileReader) {
                reader = new FileReader();
                reader.onload = function(e) {
                    done(reader.result);
                };
                reader.readAsDataURL(file);
            }
        }
    });

    $proposalModal.on('shown.bs.modal', function() {
        let img_size = $("#crop").attr('data-size');
        let img_ratio = $("#crop").attr('data-ratio');
        if (!img_size || !img_size.includes('x')) {
            console.error("Invalid data-size format. Expected 'widthxheight'.");
            return;
        }
        var csize = img_size.split('x');
        var cratio = img_ratio.split('/');
        // console.log(parseInt(csize[0]),parseInt(csize[1]));
        cropper = new Cropper(proposalImage, {
            aspectRatio: cratio[0] / cratio[1],
            dragMode: 'move',
            restore: false,
            guides: true,
            center: false,
            highlight: false,
            mouseWheelZoom: true,
            touchDragZoom: true,
            cropBoxMovable: true,
            cropBoxResizable: false,
            toggleDragModeOnDblclick: false,
            data: {
                width: parseInt(csize[0]),
                height: parseInt(csize[1])
            },
            preview: '.preview'
        });
    }).on('hidden.bs.modal', function() {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
    });

    $("#crop").click(function() {
        // alert('okay');
        let fieldName = $(this).attr('data-name');
        let img_size = $(this).attr('data-size');
        var csize = img_size.split('x');
        canvas = cropper.getCroppedCanvas({
            width: parseInt(csize[0]),
            height: parseInt(csize[1]),
        });
        canvas.toBlob(function(blob) {
            url = URL.createObjectURL(blob);
            var reader = new FileReader();
            reader.readAsDataURL(blob);
            reader.onloadend = function() {
                var base64data = reader.result;
                console.log("base64 data", base64data, fieldName)
                $('#proposal-form').find('input[name=' + fieldName + ']').val(base64data);
                if (fieldName == 'cover') {
                    var bgCss = {
                        "background-image": 'url(' + base64data + ')',
                        "height": '1250px'
                    };
                    $('.heading').find('#header').css(bgCss);
                } else if (fieldName == 'logo') {

                }

                $proposalModal.modal('hide');
                saveCover();
            }
        });
    })

    function saveCover() {
        $("#preloader").fadeIn(0);
        var formData = $('#proposal-form').serializeArray();
        $.ajax({
            url: "{{ route('users.proposal.update') }}",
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
            }
        });
    }

    function base64ToFile(base64String, fileName) {
        let arr = base64String.split(',');
        let mime = arr[0].match(/:(.*?);/)[1];
        let bstr = atob(arr[1]);
        let n = bstr.length;
        let u8arr = new Uint8Array(n);

        while (n--) {
            u8arr[n] = bstr.charCodeAt(n);
        }

        return new File([u8arr], fileName, {
            type: mime
        });
    }

    function saveAsTemp(data) {
        $('#tempModal').modal('show');
    }

    function reviewSetup(data) {
        $("#preloader").fadeIn(0);
        reviewerDataTable($(data).attr('data-id'));
        $("#reviewer-add-form").find('[name="proposal_id"]').val($(data).attr('data-id'));
        $("#reviewSetupModal").modal('show');
    }

    function reviewerDataTable(proId) {
        $.ajax({
            url: "{{ route('users.proposal.reviewer.get') }}",
            method: "POST",
            data: {
                "pro_id": proId,
                "_token": "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function(data) {
                console.log("Return Data : ", data);
                $("#review-user-list").html("");
                if (data.length > 0) {
                    data.forEach(team => {
                        $html = '';
                        $html +=
                            '<li class="list-group-item d-flex justify-content-between align-items-center shadow-sm">';
                        $html += '    <div>';
                        $html += '        <strong>' + team.user_info.full_name + '</strong><br>';
                        $html += '        <small class="text-muted">' + team.user_info.email +
                            '</small>';
                        $html += '    </div>';
                        $html +=
                            '    <div><button class="btn btn-outline-danger btn-sm" onclick="deleteMember(' +
                            team.id + ')">';
                        $html += '            <i class="fa-solid fa-trash"></i>';
                        $html += '    </button></div>';
                        $html += '</li>';
                        $("#review-user-list").append($html);
                    });
                } else {
                    $html = '';
                    $html += '<li class="list-group-item text-center text-muted">';
                    $html +=
                        '    <div class="py-2"><i class="fas fa-user-slash fa-lg mb-1"></i><br>Reviewer not found</div>';
                    $html += '</li>';
                    $("#review-user-list").html($html);
                }
                $("#preloader").fadeOut(0);
            }
        });
    }

    function reviewerSave() {
        // $("#preloader").fadeIn(0);
        var formData = $('#reviewer-add-form').serializeArray();
        var proposalId = formData.find(item => item.name === "proposal_id")?.value || "";
        $.ajax({
            url: "{{ route('users.proposal.reviewer.add') }}",
            method: "POST",
            data: formData,
            dataType: 'json',
            beforeSend: function() {
                $('#reviewer-add-form').find('.text-danger').remove();
            },
            success: function(data) {
                console.log("Return Data : ", data);
                // $("#preloader").fadeOut(0);
                if (data.success || data.status == 'success') {
                    Swal.fire({
                        title: 'Success',
                        text: data.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    }).then((_) => {
                        reviewerDataTable(proposalId);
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
                        reviewerDataTable(proposalId);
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
                reviewerDataTable(proposalId);
            }
        });
    }

    function deleteMember(teamId) {
        var proposalId = $('#reviewer-add-form').find('[name="proposal_id"]').val();
        $.ajax({
            url: "{{ route('users.proposal.reviewer.delete') }}",
            method: "POST",
            data: {
                "team_id": teamId,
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
                        reviewerDataTable(proposalId);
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
                        reviewerDataTable(proposalId);
                    });
                }
            },
            error: function(xhr, status, error) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = "";
                    for (let field in errors) {
                        errorMessage += errors[field].join(" ") + "\n";
                        let input = $('[name="' + field + '"]');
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
                reviewerDataTable(proposalId);
            }
        });
    }
    // ------------------------------------------ Witness
    function witnessSetup(data) {
        $("#preloader").fadeIn(0);
        witnessDataTable($(data).attr('data-id'));
        $("#witness-add-form").find('[name="proposal_id"]').val($(data).attr('data-id'));
        $("#witnessSetupModal").modal('show');
    }

    function witnessDataTable(proId) {
        $.ajax({
            url: "{{ route('users.proposal.witness.get') }}",
            method: "POST",
            data: {
                "pro_id": proId,
                "_token": "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function(data) {
                console.log("Return Data : ", data);
                $("#witness-user-list").html("");
                if (data.length > 0) {
                    data.forEach(team => {
                        $html = '';
                        $html +=
                            '<li class="list-group-item d-flex justify-content-between align-items-center shadow-sm">';
                        $html += '    <div>';
                        $html += '        <strong>' + team.user_info.full_name + '</strong><br>';
                        $html += '        <small class="text-muted">' + team.user_info.email +
                            '</small>';
                        $html += '    </div>';
                        $html +=
                            '    <div><button class="btn btn-outline-danger btn-sm" onclick="deleteWitnessMember(' +
                            team.id + ')">';
                        $html += '            <i class="fa-solid fa-trash"></i>';
                        $html += '    </button></div>';
                        $html += '</li>';
                        $("#witness-user-list").append($html);
                    });
                } else {
                    $html = '';
                    $html += '<li class="list-group-item text-center text-muted">';
                    $html +=
                        '    <div class="py-2"><i class="fas fa-user-slash fa-lg mb-1"></i><br>Witness not found</div>';
                    $html += '</li>';
                    $("#witness-user-list").html($html);
                }
                $("#preloader").fadeOut(0);
            }
        });
    }

    function witnessSave() {
        // $("#preloader").fadeIn(0);
        var formData = $('#witness-add-form').serializeArray();
        var proposalId = formData.find(item => item.name === "proposal_id")?.value || "";
        $.ajax({
            url: "{{ route('users.proposal.witness.add') }}",
            method: "POST",
            data: formData,
            dataType: 'json',
            beforeSend: function() {
                $('#witness-add-form').find('.text-danger').remove();
            },
            success: function(data) {
                console.log("Return Data : ", data);
                // $("#preloader").fadeOut(0);
                if (data.success || data.status == 'success') {
                    Swal.fire({
                        title: 'Success',
                        text: data.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    }).then((_) => {
                        witnessDataTable(proposalId);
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
                        witnessDataTable(proposalId);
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
                witnessDataTable(proposalId);
            }
        });
    }

    function deleteWitnessMember(teamId) {
        var proposalId = $('#witness-add-form').find('[name="proposal_id"]').val();
        $.ajax({
            url: "{{ route('users.proposal.witness.delete') }}",
            method: "POST",
            data: {
                "team_id": teamId,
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
                        witnessDataTable(proposalId);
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
                        witnessDataTable(proposalId);
                    });
                }
            },
            error: function(xhr, status, error) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = "";
                    for (let field in errors) {
                        errorMessage += errors[field].join(" ") + "\n";
                        let input = $('[name="' + field + '"]');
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
                witnessDataTable(proposalId);
            }
        });
    }

    function downloadDivAsPdf() {
            // Show loading
            $("#preloader").fadeIn(0);

            // Get the builder-view element
            const element = document.getElementById('builder-view');

            if (!element) {
                console.error('Element with id "builder-view" not found');
                $("#preloader").fadeOut(0);
                return;
            }

            // Wait for all images to load before generating PDF
            const images = element.querySelectorAll('img');
            let imagesLoaded = 0;
            const totalImages = images.length;

            function checkAllImagesLoaded() {
                if (totalImages === 0 || imagesLoaded === totalImages) {
                    generatePDF();
                }
            }

            // Check if images are already loaded or load them
            if (totalImages > 0) {
                images.forEach(img => {
                    if (img.complete) {
                        imagesLoaded++;
                    } else {
                        img.onload = () => {
                            imagesLoaded++;
                            checkAllImagesLoaded();
                        };
                        img.onerror = () => {
                            imagesLoaded++;
                            checkAllImagesLoaded();
                        };
                    }
                });
                checkAllImagesLoaded();
            } else {
                generatePDF();
            }

            function generatePDF() {
                // Add temporary styles to hide interactive elements and fix gaps
                const tempStyle = document.createElement('style');
                tempStyle.id = 'pdf-temp-style';
                tempStyle.textContent = `
            @media screen {
                .pdf-generating #builder-view button,
                .pdf-generating #builder-view .btn,
                .pdf-generating #builder-view .add-section-btn,
                .pdf-generating #builder-view .signature-edit,
                .pdf-generating #builder-view .btn-group {
                    display: none !important;
                    visibility: hidden !important;
                }

                /* Keep signature content visible */
                .pdf-generating #builder-view .signature,
                .pdf-generating #builder-view .signature-pad,
                .pdf-generating #builder-view .signature-image,
                .pdf-generating #builder-view .signature-content,
                .pdf-generating #builder-view canvas.signature {
                    display: block !important;
                    visibility: visible !important;
                    opacity: 1 !important;
                }

                                .pdf-generating #builder-view {
                    background: white !important;
                    padding: 0 !important;
                    margin: 0 !important;
                    box-sizing: border-box !important;
                    border: none !important;
                    transform: none !important;
                }

                .pdf-generating #builder-view * {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                    color-adjust: exact !important;
                    box-sizing: border-box !important;
                }

                /* Override existing CSS margins and padding */
                .pdf-generating body,
                .pdf-generating html {
                    margin: 0 !important;
                    padding: 0 !important;
                }

                /* Remove all margins and padding that cause gaps */
                .pdf-generating .page-footer,
                .pdf-generating .footer {
                    margin: 0 !important;
                    padding: 0 !important;
                }

                /* Remove any unnecessary spacing */
                .pdf-generating br {
                    display: none !important;
                }

                .pdf-generating p:empty {
                    display: none !important;
                }

                /* Reset ALL elements in builder-view */
                .pdf-generating #builder-view,
                .pdf-generating #builder-view * {
                    margin: 0 !important;
                    transform: none !important;
                }

                /* Only add padding where needed for content sections */
                .pdf-generating #builder-view .sections .section {
                    padding: 5mm !important;
                    margin: 0 !important;
                }

                /* Keep signature padding minimal */
                .pdf-generating #builder-view #auth-signature,
                .pdf-generating #builder-view #witness-signature {
                    padding: 2mm !important;
                    margin: 0 !important;
                }
            }
        `;
                document.head.appendChild(tempStyle);

                // Add temporary class to body
                document.body.classList.add('pdf-generating');

                // PDF configuration options with proper margins
                const opt = {
                    filename: 'proposal-' + Date.now() + '.pdf',
                    image: {
                        type: 'jpeg',
                        quality: 0.95
                    },
                    html2canvas: {
                        scale: 2,
                        useCORS: true,
                        allowTaint: true,
                        logging: false,
                        letterRendering: true,
                        backgroundColor: '#ffffff',
                        width: element.scrollWidth,
                        height: element.scrollHeight,
                        scrollX: 0,
                        scrollY: 0,
                        windowWidth: element.scrollWidth,
                        windowHeight: element.scrollHeight,
                        removeContainer: true,
                        onclone: function(clonedDoc) {
                            const clonedElement = clonedDoc.getElementById('builder-view');
                            const sections = clonedDoc.querySelectorAll('#auth-signature, .other-section');
                            sections.forEach(section => {
                                section.style.display = 'block';
                                section.style.visibility = 'visible';
                                section.style.opacity = '1';
                            });
                            // Prevent page breaks within these sections
                            sections.forEach(section => {
                                section.style.pageBreakInside = 'avoid';
                            });
                            if (clonedElement) {
                                // Remove border and reset all margins/padding
                                clonedElement.style.border = 'none';
                                clonedElement.style.margin = '0';
                                clonedElement.style.padding = '0';
                                clonedElement.style.width = element.scrollWidth + 'px';
                                clonedElement.style.boxSizing = 'border-box';

                                // Remove all buttons and interactive elements
                                clonedElement.querySelectorAll(
                                    'button, .btn, .add-section-btn, .signature-edit, .btn-group'
                                ).forEach(el => {
                                    if (!el.closest('.signature') && !el.closest('.signature-content')) {
                                        el.remove();
                                    }
                                });

                                // Ensure signature elements are properly visible
                                clonedElement.querySelectorAll(
                                    '.signature, .signature-pad, .signature-image, .signature-content, canvas.signature'
                                ).forEach(sig => {
                                    sig.style.display = 'block';
                                    sig.style.visibility = 'visible';
                                    sig.style.opacity = '1';

                                    if (sig.tagName === 'CANVAS') {
                                        sig.style.border = '1px solid #ccc';
                                        sig.style.background = 'white';
                                    }
                                });

                                // Reset all margins and padding from major containers
                                clonedElement.querySelectorAll('.heading, .sections, .section, #header').forEach(
                                    container => {
                                        container.style.margin = '0';
                                        container.style.padding = '0';
                                    });

                                // Remove margins from first and last child to eliminate gaps
                                const firstChild = clonedElement.firstElementChild;
                                const lastChild = clonedElement.lastElementChild;

                                if (firstChild) {
                                    firstChild.style.marginTop = '0';
                                    firstChild.style.paddingTop = '0';
                                }

                                if (lastChild) {
                                    lastChild.style.marginBottom = '0';
                                    lastChild.style.paddingBottom = '0';
                                }

                                // Remove empty elements
                                clonedElement.querySelectorAll('p:empty, br').forEach(el => {
                                    el.remove();
                                });

                                // Ensure all elements have consistent styling
                                clonedElement.querySelectorAll('*').forEach(el => {
                                    const computedStyle = window.getComputedStyle(el);
                                    if (computedStyle.color === 'rgba(0, 0, 0, 0)' || computedStyle
                                        .color === 'transparent') {
                                        el.style.color = '#000000';
                                    }
                                });
                            }
                        }
                    },
                    jsPDF: {
                        unit: 'mm',
                        format: 'a4',
                        orientation: 'portrait',
                        compress: true,
                        // Set margins to zero to eliminate gaps
                        margin: [0, 0, 0, 0] // [top, left, bottom, right]
                    },
                    pagebreak: {
                        mode: ['avoid-all', 'css', 'legacy']
                    }
                };

                // Generate PDF with page numbers
                html2pdf()
                    .set(opt)
                    .from(element)
                    .toPdf()
                    .get('pdf')
                    .then(function(pdf) {
                        const totalPages = pdf.internal.getNumberOfPages();
                        const pageWidth = pdf.internal.pageSize.getWidth();
                        const pageHeight = pdf.internal.pageSize.getHeight();

                        // Add page numbers to each page
                        for (let i = 1; i <= totalPages; i++) {
                            pdf.setPage(i);

                            // Set font for page numbers
                            pdf.setFontSize(10);
                            pdf.setTextColor(100, 100, 100); // Gray color

                            // Add page number at bottom center
                            const pageText = `Page ${i} of ${totalPages}`;
                            const textWidth = pdf.getStringUnitWidth(pageText) * pdf.internal.getFontSize() / pdf
                                .internal.scaleFactor;
                            const x = (pageWidth - textWidth) / 2;
                            const y = pageHeight - 5; // 5mm from bottom

                            pdf.text(pageText, x, y);
                        }

                        return pdf;
                    })
                    .save()
                    .then(() => {
                        console.log('PDF generated successfully with page numbers');
                        cleanup();

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                title: 'Success!',
                                text: 'PDF generated successfully without gaps',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    })
                    .catch((error) => {
                        console.error('PDF generation error:', error);
                        cleanup();

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to generate PDF: ' + error.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        } else {
                            alert('Failed to generate PDF: ' + error.message);
                        }
                    });
            }

            function cleanup() {
                document.body.classList.remove('pdf-generating');
                const tempStyleElement = document.getElementById('pdf-temp-style');
                if (tempStyleElement) {
                    tempStyleElement.remove();
                }
                $("#preloader").fadeOut(0);
            }
        }
</script>

<script>
    $(document).ready(function() {
        const proposalAddModal = document.getElementById('proposalAddModal');
        const urlParams = new URLSearchParams(window.location.search);
        var dataId = urlParams.get('check');
        if (dataId == 'ai-proposal-page') {
            aiContentGenerate();
        } else if (dataId == 'ai-proposal-page-pdf') {
            $('#pdfAiGenerateModal').modal('show');
        }
    });

    function aiContentGenerate(data) {
        $('#aiGenerateModal').modal('show');
    }

    function addSectionAi() {
        const wrapper = document.getElementById('section-wrapper');

        const html = `
            <div class="section-group border rounded p-3 mb-3 position-relative">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-2" onclick="removeSection(this)" aria-label="Close"></button>

                <div class="mb-3">
                    <label>Title <span style="color:red;">*</span></label>
                    <input type="text" class="form-control" name="title[]" value="">
                </div>
                <div class="mb-3">
                    <label>Content <span style="color:red;">*</span></label>
                    <input type="text" class="form-control" name="content[]" value="">
                </div>
            </div>
        `;

        wrapper.insertAdjacentHTML('beforeend', html);
    }

    function removeSection(button) {
        const section = button.closest('.section-group');
        if (section) section.remove();
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const fileTypeRadios = document.querySelectorAll('input[name="file_type"]');
        const pdfOptions = document.querySelector('.pdf-options');
        const pageNumberInput = document.querySelector('.page-number-input');
        const pageSelectionRadios = document.querySelectorAll('input[name="page_selection"]');

        // Show/hide PDF options
        fileTypeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'pdf') {
                    pdfOptions.classList.remove('d-none');
                    const selected = document.querySelector(
                        'input[name="page_selection"]:checked');
                    if (selected && selected.value === 'specific') {
                        pageNumberInput.classList.remove('d-none');
                    }
                } else {
                    pdfOptions.classList.add('d-none');
                    pageNumberInput.classList.add('d-none');
                }
            });
        });

        // Show/hide page number input
        pageSelectionRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'specific') {
                    pageNumberInput.classList.remove('d-none');
                } else {
                    pageNumberInput.classList.add('d-none');
                }
            });
        });
    });
</script>
