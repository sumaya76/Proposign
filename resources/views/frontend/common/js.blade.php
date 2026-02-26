
<script src="{{ asset('frontend/assets-new/js/vendor/jquery.min.js') }}"></script>
<!-- JavaScript to Toggle Password Visibility -->
<script>
    function togglePassword(fieldId, iconElement) {
        const input = document.getElementById(fieldId);
        if (input.type === 'password') {
            input.type = 'text';
            $(iconElement).html('<i class="fa-solid fa-eye-slash"></i>');
        } else {
            input.type = 'password';
            $(iconElement).html('<i class="fa-solid fa-eye"></i>');
        }
    }
</script>
<script>
    // let loader = new lv();
    // loader.initLoaderAll();
    $(window).on('load', function(event) {
        $("#preloader").fadeOut(0);
    });
</script>
<script src="{{ asset('frontend/vendor/fontawesome-pro/js/all.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/vendor/modernizr-3.5.0.min.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/popper.min.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/jquery.fancybox.js') }}"></script>
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.js"></script>
<script src="{{ asset('frontend/assets-new/js/one-page-nav-min.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/slick.min.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/jquery.meanmenu.min.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/ajax-form.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/wow.min.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/jquery.scrollUp.min.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/backtotop.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/plugins.js') }}"></script>
<script src="{{ asset('frontend/assets-new/js/jquery.counterup.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.js"></script>
<script src="{{ asset('frontend/assets-new/js/main.js') }}"></script>



@include('frontend.common.player-js')
@include('frontend.common.register')
