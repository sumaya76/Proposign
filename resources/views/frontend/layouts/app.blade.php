<!DOCTYPE html>
<html lang="en">
{{-- Include Head --}}
@include('frontend.common.head')

<body>
    <!-- back-to-top-start -->
    {{-- <div class="progress-wrap active-progress">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
           <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919px, 307.919px; stroke-dashoffset: 273.713px;"></path>
        </svg>
        <i class="fa-solid fa-arrow-up" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 24px;"></i>
    </div> --}}

    <!-- Page Loader -->
    {{-- <div class="loader-overlay">
        <div class="lv-squares lv-mid md"></div>
    </div> --}}

    <!-- preloader start -->
    <div id="preloader">
        <div id="loader" class="loader">
            <div class="loader-container">
                <div class="loader-icon">
                    <img loading="lazy" alt="Preloader" class="entered exited"
                        src="{{ asset(getSetting('app-favicon')->value) }}">
                </div>
            </div>
        </div>
    </div>
    <!-- preloader end -->

    <!-- sidebar area start -->
    @include('frontend.common.sidebar')
    <!-- sidebar area end -->
    <!-- Page header menu start -->
    @include('frontend.common.header')
    <!-- Page header menu end -->
    @include('cookie-consent')
    <main>
        @yield('content')


        {{-- share modal --}}
        <div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="shareModalLabel">Share this Blog</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Share this blog on your social media:</p>
                        @if (isset($blog))
                            <div class="social-share-buttons">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.details', $blog->id)) }}"
                                    target="_blank" class="btn btn-primary mt-2">
                                    <i class="fab fa-facebook"></i> Facebook
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('blog.details', $blog->id)) }}&text={{ urlencode($blog->title) }}"
                                    target="_blank" class="btn btn-info mt-2">
                                    <i class="fab fa-twitter"></i> Twitter
                                </a>
                                <a href="https://api.whatsapp.com/send?text={{ urlencode($blog->title . ' ' . route('blog.details', $blog->id)) }}"
                                    target="_blank" class="btn btn-success mt-2">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </a>
                                <a href="mailto:?subject={{ urlencode($blog->title) }}&body={{ urlencode(route('blog.details', $blog->id)) }}"
                                    class="btn btn-secondary mt-2">
                                    <i class="fa fa-envelope"></i> Email
                                </a>
                                <a href="https://web.skype.com/share?url={{ urlencode(route('blog.details', $blog->id)) }}"
                                    target="_blank" class="btn btn-primary mt-2">
                                    <i class="fab fa-skype"></i> Skype
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Page Footer -->
    @include('frontend.common.modals')
    @include('frontend.common.footer')

    <!-- js -->
    @include('frontend.common.js')

    <script>
        // Copy to clipboard function
        function copyToClipboard(button) {
            const input = document.getElementById('calender_link2');
            input.select();
            document.execCommand('copy');

            // Change button appearance temporarily to show success
            button.innerHTML = '<i class="fa fa-check" aria-hidden="true"></i>';
            button.style.backgroundColor = '#28a745';
            setTimeout(() => {
                button.innerHTML = '<i class="fa fa-clone" aria-hidden="true"></i>';
                button.style.backgroundColor = '#0e0e95';
            }, 2000);
        }

        // Social sharing functions
        function shareFacebook(element) {
            const url = element.getAttribute('data-attr');
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank');
        }

        function shareTwitter(element) {
            const url = element.getAttribute('data-attr');
            window.open(`https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}`, '_blank');
        }

        function shareLinkedIn(element) {
            const url = element.getAttribute('data-attr');
            window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(url)}`, '_blank');
        }
    </script>

    <!-- Page js -->
    @yield('scripts')

    @include('frontend.common.contact_js')
    {{-- JavaScript to auto-show login modal --}}
    @if (session('show_login_modal'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Auto-show login modal when redirected from password set
                var loginModal = new bootstrap.Modal(document.getElementById('login'));
                loginModal.show();

                // Optional: Add a gentle highlight to show pre-filled fields
                setTimeout(function() {
                    const emailField = document.getElementById('email');
                    const passwordField = document.getElementById('password');

                    if (emailField.value) {
                        emailField.style.backgroundColor = '#e8f5e8';
                        emailField.style.border = '2px solid #28a745';
                    }

                    if (passwordField.value) {
                        passwordField.style.backgroundColor = '#e8f5e8';
                        passwordField.style.border = '2px solid #28a745';
                    }

                    // Remove highlights after 3 seconds
                    setTimeout(function() {
                        emailField.style.backgroundColor = '';
                        emailField.style.border = '';
                        passwordField.style.backgroundColor = '';
                        passwordField.style.border = '';
                    }, 3000);
                }, 500);
            });
        </script>
    @endif
    <script>
        $(document).ready(function() {
            // Show only if NOT accepted before
            if (!localStorage.getItem('cookieConsent')) {
                $('.cookie-consent-wrap').fadeIn();
            }

            // Accept button
            $('#accept-cookies').on('click', function() {
                localStorage.setItem('cookieConsent', 'accepted');
                $('.cookie-consent-wrap').fadeOut();
            });

            // Cancel button - hide only
            $('#cancel-cookies').on('click', function() {
                $('.cookie-consent-wrap').fadeOut();
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // URL থেকে email read করা
            const urlParams = new URLSearchParams(window.location.search);
            const email = urlParams.get("email");

            // যদি email থাকে, modal auto open হবে এবং registration form-এ সেট হবে
            if (email) {
                // Registration modal open
                var modal = new bootstrap.Modal(document.getElementById('login'));
                modal.show();

                // Login hide, Register show
                document.getElementById('loginbox').style.display = 'none';
                document.getElementById('signupbox').style.display = 'block';

                // Email field auto-fill
                document.querySelector("#signupbox input[name='email']").value = email;
            }

        });
    </script>


</html>
