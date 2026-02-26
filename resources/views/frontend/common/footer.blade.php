<footer class="main-footer">
    @if (getPagesSlugToSection('footer', 'section_one', 'call'))
    <div class="footer-upper">
        <div class="container">
            <div class="row">
                @if (getPagesSlugToSection('footer', 'section_one', 'call'))
                    <div class="contact-info-block col-lg-4 col-md-6">
                        <div class="inner">
                            <i class="icon fa fa-phone-square"></i>
                            <span class="sub-title">Call Anytime</span>
                            <div class="text"><a
                                    href="tel:{{ getPagesSlugToSection('footer', 'section_one', 'call')->value }}">{{ getPagesSlugToSection('footer', 'section_one', 'call')->value }}</a>
                            </div>
                        </div>
                    </div>
                @endif
                @if (getPagesSlugToSection('footer', 'section_one', 'email'))
                    <div class="contact-info-block col-lg-4 col-md-6">
                        <div class="inner">
                            <i class="icon fa fa-envelope"></i>
                            <span class="sub-title">Send Email</span>
                            <div class="text"><a
                                    href="mailto:{{ getPagesSlugToSection('footer', 'section_one', 'email') ? getPagesSlugToSection('footer', 'section_one', 'email')->value : '' }}">{{ getPagesSlugToSection('footer', 'section_one', 'email') ? getPagesSlugToSection('footer', 'section_one', 'email')->value : '' }}</a>
                            </div>
                        </div>
                    </div>
                @endif
                @if (getPagesSlugToSection('footer', 'section_one', 'address'))
                    <div class="contact-info-block col-lg-4 col-md-6">
                        <div class="inner">
                            <i class="icon fa fa-map-marker"></i>
                            <span class="sub-title">Address</span>
                            <div class="text">{{ getPagesSlugToSection('footer', 'section_one', 'address') ? getPagesSlugToSection('footer', 'section_one', 'address')->value : '' }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif
    <!-- Widgets Section -->
    <div class="widgets-section">
        <div class="container">
            <div class="row">
                <!-- Footer COlumn -->
                <div class="footer-column col-xl-5 col-lg-4 col-md-12 ">
                    <div class="footer-widget about-widget">
                        <div class="widget-content">
                            <div class="logo"><a href="{{ route('home') }}"><img
                                        src="{{ asset(getPagesSlugToSection('footer', 'section_two', 'footer_logo') ? getPagesSlugToSection('footer', 'section_two', 'footer_logo')->value : '') }}"
                                        alt=""></a></div>
                            <div class="text">{{ getPagesSlugToSection('footer', 'section_two', 'content') ? getPagesSlugToSection('footer', 'section_two', 'content')->value : '' }}
                            </div>
                            <ul class="social-icon-two">
                                <li><a href="{{ getPagesSlugToSection('footer', 'section_two', 'twitter') ? getPagesSlugToSection('footer', 'section_two', 'twitter')->value : '#' }}"><i
                                            class="fab fa-twitter"></i></a></li>
                                <li><a href="{{ getPagesSlugToSection('footer', 'section_two', 'facebook') ? getPagesSlugToSection('footer', 'section_two', 'facebook')->value : '#' }}"><i
                                            class="fab fa-facebook-f"></i></a></li>
                                <li><a href="{{ getPagesSlugToSection('footer', 'section_two', 'instagram') ? getPagesSlugToSection('footer', 'section_two', 'instagram')->value : '#' }}"><i
                                            class="fab fa-instagram"></i></a></li>
                                <li><a href="{{ getPagesSlugToSection('footer', 'section_two', 'pinterest') ? getPagesSlugToSection('footer', 'section_two', 'pinterest')->value : '#' }}"><i
                                            class="fab fa-pinterest-p"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Footer COlumn -->
                <div class="footer-column col-xl-4 col-lg-4 col-md-6 ">
                    <div class="widget links-widget">
                        <h5 class="widget-title">Explore</h5>
                        <div class="widget-content">
                            <ul class="user-links two-column">
                                <li><a href="{{ route('work') }}">How It Work</a></li>
                                <li><a href="{{ route('templates') }}">PS Templates</a></li>
                                <li><a href="{{ route('resource') }}">Resources</a></li>
                                <li><a href="{{ route('pricing') }}">Pricing</a></li>
                                <li><a href="{{ route('blog') }}">Blog</a></li>
                                <li><a href="{{ route('contact') }}">Contact</a></li>
                                <li><a href="{{ route('terms') }}">Terms & Conditions</a></li>
                                <li><a href="{{ route('policy') }}">Privacy & Policy</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="footer-column col-xl-3 col-lg-4 col-md-6 col-sm-12">
                    <div class="widget newsletter-widget">
                        <h5 class="widget-title">Newsletter</h5>
                        <div class="widget-content">
                            <div class="text">Subsrcibe our newsletter to get latest news.</div>
                            <div class="subscribe-form">
                                @if (session('primary'))
                                    <div class="alert alert-success" id="primary-alert">
                                        {{ session('primary') }}
                                    </div>
                                    <script>
                                        setTimeout(function() {
                                            $('#primary-alert').fadeOut('slow');
                                        }, 5000);
                                    </script>
                                @endif
                                <form method="POST" action="{{ route('newsletter.subscribe') }}">
                                    @csrf
                                    {{-- <input type="hidden"> --}}
                                    <div class="form-group">
                                        <input type="email" class="theme-btn btn-style-two" name="email"
                                            class="email" value="" placeholder="Email Address" required=""
                                            autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="theme-btn btn-style-one"><span
                                                class="btn-title">Subscribe</span></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="copyright-text">
                <p class="mb-0 text-black address-details">
                    {{ getPagesSlugToSection('footer', 'section_three', 'copyright') ? getPagesSlugToSection('footer', 'section_three', 'copyright')->value : '' }}
                    <a target="__blank"
                        href="{{ getPagesSlugToSection('footer', 'section_three', 'web_side_link') ? getPagesSlugToSection('footer', 'section_three', 'web_side_link')->value : '#' }}"
                        class="text-decoration">
                        <span
                            class="me-1">{{ getPagesSlugToSection('footer', 'section_three', 'company_name') ? getPagesSlugToSection('footer', 'section_three', 'company_name')->value : '' }}</span>
                        <img src="{{ asset(getPagesSlugToSection('footer', 'section_three', 'company_logo') ? getPagesSlugToSection('footer', 'section_three', 'company_logo')->value : '') }}">
                    </a>
                </p>
            </div>

        </div>
    </div>
</footer>
