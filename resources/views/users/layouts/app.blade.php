<!DOCTYPE html>
<html lang="en">

{{-- Include Head --}}
@include('users.common.head')

<body id="page-top">
    {{-- <div class="loader-overlay">
        <div class="lv-squares lv-mid md"></div>
    </div> --}}

    <!-- preloader start -->
    <div id="preloader">
        <div id="loader" class="loader">
            <div class="loader-container">
                <div class="loader-icon justify-content-center">
                    <img loading="lazy" alt="Preloader" class="entered exited"
                        src="{{ asset(getSetting('app-favicon')->value) }}">
                </div>
            </div>
        </div>
    </div>
    <!-- preloader end -->

    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        @if (!request()->routeIs('users.proposal.show'))
            @include('users.common.sidebar')
        @endif
        <!-- End of Sidebar -->
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                @if (!request()->routeIs('users.proposal.show'))
                    @include('users.common.header')
                @else
                    @include('users.common.builder')
                @endif
                <!-- End of Topbar -->
                <!-- Begin Page Content -->
                @yield('content')
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
            <!-- Footer -->
            @include('users.common.footer')
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->

        <!-- Common Models -->
        @include('users.common.cropper_model')
        @include('users.common.pricing_model')

    </div>
    <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <!-- Modals-->
    @include('users.common.create.client-add-model')
    @include('users.common.create.team-add-model')
    @include('users.common.create.reg-request-model')
    @include('users.common.create.proposal-add-modal')
    {{-- @include('users.common.create.new-label-modal') --}}
    {{-- @include('users.common.create.youtube-playlist-modal') --}}
    @include('users.common.player')
    @include('users.common.logout-modal')
    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('js/app.js') }}"></script>
    <!-- Custom scripts for all pages-->
    <script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('frontend/vendor/fontawesome-pro/js/all.js') }}"></script>
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/js/all.min.js" ></script> --}}
    <script src="{{ asset('admin/vendor/cropper/cropper.js') }}"></script>
    <script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>

    @livewireScripts
    {{-- <script>
        let loader = new lv();
        loader.initLoaderAll();
        var load = $('.loader-overlay');
    </script> --}}
    @yield('scripts')
    {{-- <script>
        $(document).ready(function() {
            $("#preloader").fadeOut(0);
        });
    </script> --}}
    <script>
        $(window).on('load', function(event) {
            $("#preloader").fadeOut(0);
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const input = document.querySelector("#mobile_number");

            // Only initialize if input exists (profile page)
            if (input) {
                // intl-tel-input initialization
                const iti = window.intlTelInput(input, {
                    initialCountry: "bd", // Bangladesh default
                    separateDialCode: false,
                    nationalMode: false,
                    formatOnDisplay: true,
                    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
                });

                // Set the initial country based on the existing number
                if (input.value) {
                    iti.setNumber(input.value);
                }

                // Submit full international number format
                input.form.addEventListener("submit", function(e) {
                    // Get the number in international format BEFORE validation
                    const fullNumber = iti.getNumber();
                    input.value = fullNumber;
                    // Example output: +8801712345678
                });
            }

        });
    </script>

    @include('common.common.pricing')
    @include('users.common.cropper')
    @include('users.common.create-js')
    @include('users.common.player-js')
    @include('users.common.js.client-js')
    @include('users.common.js.team-js')
    @include('users.common.js.reg-request-js')
    @include('users.common.alert_js')

    <script>
        $(document).ready(function() {
            const $modal = $('#proposalAddModal');
            const $redirectInput = $('#proposal_ai_check');

            // If modal is shown via button click
            $modal.on('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                if (button) {
                    const redirect = $(button).data('redirect');
                    if (redirect) {
                        $redirectInput.val(redirect);
                    }
                }
            });

            // If modal is triggered from URL param (?check=...)
            const urlParams = new URLSearchParams(window.location.search);
            const check = urlParams.get('check');
            if (check === 'ai-proposal-create' || check === 'ai-proposal-create-pdf') {
                $redirectInput.val(check);
                $modal.modal('show');
            }
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const forms = document.querySelectorAll("form");

            forms.forEach(form => {
                form.addEventListener("submit", function() {

                    let btn = form.querySelector("button[type='submit']");
                    if (btn) {
                        btn.classList.add("btn-loader");
                        btn.disabled = true;

                        // add loader circle
                        let loader = document.createElement("span");
                        loader.classList.add("loader");
                        btn.appendChild(loader);
                    }
                });
            });
        });
    </script>

</body>

</html>
