<!-- sidebar area start -->
<div class="sidebar__area">
    <div class="sidebar__wrapper">
        <div class="sidebar__close">
            <button class="sidebar__close-btn" id="sidebar__close-btn">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="sidebar__content">
            <div class="sidebar__logo mb-40 w-50">
                <a href="{{ route('home') }}"><img
                        src="{{ getSetting('app-logo') != null ? asset(getSetting('app-logo')->value) : '' }}"
                        alt=""></a>
            </div>
            {{-- <div class="sidebar__search mb-25">
                <form action="#">
                    <input type="text" placeholder="What are you searching for?">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div> --}}
            <div class="mobile-menu fix"></div>
            @if (getPagesSlugToSection('footer', 'section_one', 'address'))
                <div class="sidebar__contact mt-30 mb-20">
                    <h4>Contact Info</h4>
                    <ul>
                        <li class="d-flex align-items-center">
                            <div class="sidebar__contact-icon mb-0 mr-15">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="sidebar__contact-text">
                                <div class="text">
                                    {{ getPagesSlugToSection('footer', 'section_one', 'address')->value }}
                                </div>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="sidebar__contact-icon mb-0 mr-15">
                                <i class="far fa-phone"></i>
                            </div>
                            <div class="sidebar__contact-text">
                                <div class="text"><a
                                        href="tel:{{ getPagesSlugToSection('footer', 'section_one', 'call')->value }}">{{ getPagesSlugToSection('footer', 'section_one', 'call')->value }}</a>
                                </div>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="sidebar__contact-icon mb-0 mr-15">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="sidebar__contact-text">
                                <div class="text"><a
                                        href="mailto:{{ getPagesSlugToSection('footer', 'section_one', 'email')->value }}">{{ getPagesSlugToSection('footer', 'section_one', 'email')->value }}</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            @endif

            @if (getPagesSlugToSection('footer', 'section_two', 'twitter'))
                <div class="sidebar__social">
                    <ul>
                        <li><a href="{{ getPagesSlugToSection('footer', 'section_two', 'twitter')->value }}"><i
                                    class="fab fa-twitter"></i></a></li>
                        <li><a href="{{ getPagesSlugToSection('footer', 'section_two', 'facebook')->value }}"><i
                                    class="fab fa-facebook-f"></i></a></li>
                        <li><a href="{{ getPagesSlugToSection('footer', 'section_two', 'instagram')->value }}"><i
                                    class="fab fa-instagram"></i></a></li>
                        <li><a href="{{ getPagesSlugToSection('footer', 'section_two', 'pinterest')->value }}"><i
                                    class="fab fa-linkedin"></i></a></li>
                    </ul>
                </div>
            @endif

        </div>
    </div>
</div>
<!-- sidebar area end -->
