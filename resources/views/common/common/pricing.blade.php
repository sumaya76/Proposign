<script>
    // $(document).ready(function() {
    //     var variantSelect = $('#variant');
    //     variantSelect.on("change", function() {
    //         var variant = $(this).val();
    //         console.log(variant);
    //         getPlans(variant);
    //     });
    //     getPlans(variantSelect.val());

    //     // Dynamically set the plan title in the modal when "Buy Now" is clicked
    //     // $(document).on("click", ".theme-btn", function() {
    //     //     var planTitle = $(this).closest('.pricing-item').find('h3').text(); // Capture plan title
    //     //     $('#plan_title').val(planTitle); // Set plan title in the hidden input field
    //     // });
    // });

    // function getPlans(variant) {
    //     $.ajax({
    //         url: "{{ route('pricing.get') }}",
    //         method: "GET",
    //         data: {
    //             validation: variant,
    //             "_token": "{{ csrf_token() }}"
    //         },
    //         dataType: 'json',
    //         success: function(data) {
    //             load.hide();
    //             console.log(data);
    //             var html = '';
    //             data.forEach(plan => {
    //                 html += '<div class="col-lg-4 ' + (plan.featured == 1 ? "featured" : "") + '">';
    //                 html += '    <div class="pricing-item d-flex flex-column h-100">';
    //                 html += '        <h3>' + plan.title + '</h3>';
    //                 if('{{ getSetting('currency_position')->value }}' == 'left'){
    //                     html += '        <h4><sup>{{ getSetting('currency')->value }}</sup>' + plan.price + '<span> / ' + (plan.validation == 1 ? "Per Month" : "Per Year") + '</span></h4>';
    //                 }else{
    //                     html += '        <h4>' + plan.price + '<sup>{{ getSetting('currency')->value }}</sup><span> / ' + (plan.validation == 1 ? "Per Month" : "Per Year") + '</span></h4>';
    //                 }
    //                 if (plan.description != null) {
    //                     html += '        <p>' + plan.description + '</p>';
    //                 }
    //                 html += '        <ul class="py-2">';
    //                 plan.items.forEach(item => {
    //                     if (item.status == 1) {
    //                         html += '<li class="py-0 mb-2">';
    //                         html += '<i class="fas fa-check pe-2"></i>';
    //                         html += '<span>' + item.title;
    //                         if (item.sub_title != null) {
    //                             html += '<storng class="ps-3">' + item.sub_title +
    //                                 '</storng>';
    //                         }
    //                         html += '</span>';
    //                         html += '</li>';
    //                     } else {
    //                         html += '<li class="py-0 mb-2 na">';
    //                         html += '<i class="fas fa-times pe-2"></i>';
    //                         html += '<span>' + item.title;
    //                         if (item.sub_title != null) {
    //                             html += '<storng class="ps-3">' + item.sub_title +
    //                                 '</storng>';
    //                         }
    //                         html += '</span>';
    //                         // html += '<br><p class="m-0">Cannot be used at this moment</p>';
    //                         html += '</li>';
    //                     }
    //                 });
    //                 html += '        </ul>';
    //                 html +=
    //                 '        <div class="text-center mt-auto"><a href="#" class="theme-btn btn-style-three">Buy Now</a></div>';
    //                 html += '    </div>';
    //                 html += '</div>';
    //             });
    //             $('#pricing').html(html);
    //         },
    //         error: function(xhr, status, error) {
    //             var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message :
    //                 error;
    //             var html = '';
    //             html += '<div class="col-lg-12">';
    //             html += '   <div class="d-flex align-items-center justify-content-center">';
    //             html +=
    //                 '      <div class="alert alert-primary d-flex align-items-center w-50" role="alert">';
    //             html += '          <i class="fa-solid fa-circle-info fs-3 pe-2"></i>';
    //             html += '          <div>' + errorMessage + '</div>';
    //             html += '      </div>';
    //             html += '   </div>';
    //             html += '</div>';
    //             $('#pricing').html(html);
    //         }
    //     });
    // }
    function purchase(data){
        var planId = $(data).attr('data-plan');
        var planPrice = $(data).attr('data-price');
        var currency = $(data).attr('data-currency');
        var isAuthenticated = JSON.parse("{{ json_encode(auth()->check()) }}");
        if (isAuthenticated) {
            $("#purchase").find('[name="plan_id"]').val(planId);
            $("#purchase").find('[name="plan_price"]').val(planPrice);
            $("#purchase").find('[name="currency"]').val(currency);
            $("#purchase").modal("show")
        } else {
            $("#login").modal('show');
        }
    }

    $('.nav-link2').click(function () {
        // $("#preloader").fadeIn(0);
        const selectedCurrency = this.getAttribute('data-value');
        document.querySelectorAll('.nav-link2').forEach(btn => {
            btn.classList.remove('active');
            btn.setAttribute('disabled', true);
            btn.classList.add('bg-secondary');
        });
        document.querySelectorAll('.pricing-item').forEach(item => {
            const button = item.querySelector("button");
            if (button) {
                button.disabled = true;
                button.classList.add('bg-secondary');
            }
        });
        $.ajax({
            url: "{{ route('pricing.get') }}",
            method: "GET",
            data: {
                selected_currency: selectedCurrency,
                "_token": "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function(data) {
                console.log('New Pricing Data:', data);
                data.forEach(plan => {
                    $('.pricing-item-'+plan.id).find('.currency').text(selectedCurrency);
                    $('.pricing-item-'+plan.id).find('.price').text(plan.new_price);
                    $('.pricing-item-'+plan.id).find('button').attr("data-price", plan.new_price);
                    $('.pricing-item-'+plan.id).find('button').attr("data-currency", selectedCurrency);
                    plan.items.forEach(item => {
                        if(item.new_sub_title){
                            $('.plan-item-'+item.id).find('.new-sub-title').text(item.new_sub_title);
                        }
                    });
                });
                // $("#preloader").fadeOut(0);
                document.querySelectorAll('.nav-link2').forEach(btn => {
                    btn.removeAttribute('disabled');
                    btn.classList.remove('bg-secondary');
                });
                document.querySelectorAll('.pricing-item').forEach(item => {
                    const button = item.querySelector("button");
                    if (button) {
                        button.removeAttribute('disabled');
                        button.classList.remove('bg-secondary');
                    }
                });
            },
            error: function(xhr, status, error) {
            }
        });
        this.classList.add('active');
        // console.log('Selected currency:', selectedCurrency);
    });
</script>
