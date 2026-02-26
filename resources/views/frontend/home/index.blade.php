@extends('frontend.layouts.app')

@section('title', 'Home')
@section('css')
    <style>
        .no-arrow::after {
            content: none;
            /* Removes the arrow content */
        }
    </style>
@endsection
@section('content')

    @if (getPagesSlugField('section_one', 'title'))
        <section class="banner-area">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <div class="banner-left-content">
                            <div class="banner-title">
                                <h1>{{ getPagesSlugField('section_one', 'title')->value }}
                                </h1>
                                <h3 class="py-3">
                                    {{ getPagesSlugField('section_one', 'sub_title')->value }}
                                </h3>
                                <p>{{ getPagesSlugField('section_one', 'description')->value }}
                                </p>
                            </div>
                            @if (session('success'))
                                <div class="alert alert-success" id="success-alert">
                                    {{ session('success') }}
                                </div>
                                <script>
                                    setTimeout(function() {
                                        $('#success-alert').fadeOut('slow');
                                    }, 3000);
                                </script>
                            @endif
                            <div class="banner-btn mt-5">
                                <a href="{{ route('free_consultation') }}" target="_blank" class="theme-btn btn-style-one">
                                    <span class="btn-title">Book a demo</span>
                                </a>
                                <form class="newsletter-form" method="POST" action="{{ route('demo.request') }}">
                                    @csrf
                                    <input type="email" name="email" placeholder="Enter your email..." required>
                                    <button type="submit">Try for free</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="banner-right-content position-relative">
                            <img src="{{ asset(getPagesSlugField('section_one', 'image')->value) }}" alt="video-img">
                            @if (getPagesSlugField('section_one', 'video_link')->value)
                                <a href="{{ asset(getPagesSlugField('section_one', 'video_link')->value) }}"
                                    class="video-icon">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px"
                                            viewBox="0 0 24 24" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M19.2661 10.4837C20.258 11.2512 20.258 12.7487 19.2661 13.5162C16.2685 15.8356 12.9213 17.6637 9.34979 18.9322L8.69731 19.1639C7.44904 19.6073 6.13053 18.7627 5.96154 17.4742C5.48938 13.8739 5.48938 10.126 5.96154 6.52574C6.13053 5.23719 7.44904 4.39263 8.69732 4.83597L9.34979 5.06771C12.9213 6.33619 16.2685 8.16434 19.2661 10.4837ZM18.3481 12.3298C18.5639 12.1628 18.5639 11.837 18.3481 11.6701C15.4763 9.44796 12.2695 7.69648 8.84777 6.4812L8.19529 6.24947C7.87034 6.13406 7.49691 6.35401 7.44881 6.72079C6.99363 10.1915 6.99363 13.8084 7.4488 17.2791C7.49691 17.6459 7.87034 17.8658 8.19529 17.7504L8.84777 17.5187C12.2695 16.3034 15.4763 14.5519 18.3481 12.3298Z"
                                                fill="white"></path>
                                        </svg>
                                    </div>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    @if (getPagesSlugField('section_two', 'image'))
        <section class="work-area py-5">
            <div class="container-full">
                <img src="{{ asset(getPagesSlugField('section_two', 'image')->value) }}" alt="Image" width="100%">
            </div>
        </section>
    @endif
    @if (getPagesSlugField('section_three', 'section_three'))
        <section class="signature-area">
            <div class="container">
                <div class="content-box text-center">
                    <div class="sec-title">
                        <h2>{{ getPagesSlugField('section_three', 'section_three')->value }}
                        </h2>
                    </div>
                    <h5 class="sec-sub-title">
                        {{ getPagesSlugField('section_three', 'sub_title')->value }}
                    </h5>
                </div>
                <div class="row pt-50">
                    <div class="col-md-6 mb-3">
                        <div class="document-box bg-2">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="document-content">
                                        <div class="document-text">
                                            <h3>{{ getPagesSlugField('section_three', 'left_title')->value }}
                                            </h3>
                                            <p>{{ getPagesSlugField('section_three', 'left_sub_title')->value }}
                                            </p>
                                        </div>
                                        <div class="document-btn">
                                            <a href="{{ getPagesSlugField('section_three', 'left_button_link')->value }}">
                                                Choose a document
                                                <span class="fa fa-long-arrow-alt-right"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="document-img">
                                        <img src="{{ asset(getPagesSlugField('section_three', 'left_image')->value) }}"
                                            alt="">
                                    </div>
                                </div>
                            </div>
                            @if (auth()->check())
                                <a class="file-input"
                                    href="{{ route('users.index', ['check' => 'ai-proposal-create-pdf']) }}">
                                </a>
                            @else
                                <a class="file-input" href="#" data-bs-toggle="modal" data-bs-target="#login"
                                    data-redirect="ai-proposal-create-pdf">
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="document-box bg-1">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="document-content">
                                        <div class="document-text">
                                            <h3>{{ getPagesSlugField('section_three', 'right_title')->value }}
                                            </h3>
                                            <p>{{ getPagesSlugField('section_three', 'right_sub_title')->value }}
                                            </p>
                                        </div>
                                        <div class="document-btn">
                                            <a href="{{ getPagesSlugField('section_three', 'right_button_link')->value }}">
                                                Choose a document
                                                <span class="fa fa-long-arrow-alt-right"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="document-img">
                                        <img src="{{ asset(getPagesSlugField('section_three', 'right_image')->value) }}"
                                            alt="">
                                    </div>
                                </div>
                            </div>

                            @if (auth()->check())
                                <a class="file-input"
                                    href="{{ route('users.index', ['check' => 'ai-proposal-create-pdf']) }}">
                                </a>
                            @else
                                <a class="file-input" href="#" data-bs-toggle="modal" data-bs-target="#login"
                                    data-redirect="ai-proposal-create-pdf">

                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    @if (getPagesSlugField('section_four', 'title'))
        <section class="partner-area">

            <div class="marquee-wrapper">
                <div class="conatienr">
                    <div class="content-box text-center">
                        <div class="sec-title">
                            <h2>{{ getPagesSlugField('section_four', 'title')->value }}
                            </h2>
                        </div>
                        <h5 class="sec-sub-title">
                            {{ getPagesSlugField('section_four', 'sub_title')->value }}
                        </h5>
                    </div>
                </div>
                <div class="marquee-wrapper-linear mt-50">
                    <ul>
                        @foreach ($organisations as $organisation)
                            <li>
                                <img src="{{ asset($organisation->image) }}" alt="{{ $organisation->name }}">
                            </li>
                        @endforeach
                    </ul>
                    <ul>
                        @foreach ($organisations as $organisation)
                            <li>
                                <img src="{{ asset($organisation->image) }}" alt="{{ $organisation->name }}">
                            </li>
                        @endforeach
                    </ul>
                    <ul>
                        @foreach ($organisations as $organisation)
                            <li>
                                <img src="{{ asset($organisation->image) }}" alt="{{ $organisation->name }}">
                            </li>
                        @endforeach
                    </ul>
                </div>

            </div>
        </section>
    @endif
    @if (getPagesSlugField('section_five', 'title'))
        <section class="feature-area">
            <div class="container-fluid">
                <div class="content-box text-center mb-5">
                    <div class="sec-title">
                        <h2>{{ getPagesSlugField('section_five', 'title')->value }}
                        </h2>
                    </div>
                </div>

                @include('frontend.common.homework')

            </div>
        </section>
    @endif
    @if (getPagesSlugField('section_six', 'title'))
        <section class="resource-area work-area-details">
            <div class="container ">
                <div class="content-box text-center mb-50">
                    <div class="sec-title">
                        <h2>{{ getPagesSlugField('section_six', 'title')->value }}</h2>
                    </div>
                    <h5 class="sec-sub-title">
                        {{ getPagesSlugField('section_six', 'sub_title')->value }}
                    </h5>
                </div>
                <!-- Nav Tabs Carousel -->
                <div class="work-wrapper mt-5">
                    <div class="row">
                        @foreach ($resourceCategories as $cat)
                            <div class="col-md-4 mb-4">
                                <div class="work-description">
                                    <a href="{{ route('resource.details', $cat->slug) }}" class="work-item">
                                        <div class="work-item-img">
                                            <img src="{{ asset($cat->image) }}" alt="Image">
                                        </div>
                                    </a>
                                    <a href="{{ route('resource.details', $cat->slug) }}">
                                        <h3 class="work-description-title truncate-2-custom pt-3">
                                            {{ $cat->name }}
                                        </h3>
                                        <div class="description-title pt-2">
                                            <p>{!! $cat->short_description !!}</p>
                                        </div>
                                    </a>
                                    <a class="theme-btn btn-style-one border-0"
                                        href="{{ route('resource.details', $cat->slug) }}">Read More <span
                                            class="fa fa-long-arrow-alt-right p-1"></span></a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="load-btn text-center mt-4 ">
                        <a class="theme-btn  btn-style-three" href="{{ route('resource') }}">View
                            All
                            Resources <span class="fa fa-long-arrow-alt-right p-1"></span></a>
                    </div>
                </div>
            </div>
        </section>
    @endif
    @if (getPagesSlugField('section_seven', 'title'))
        <section class="blog pt-50">
            <div class="container">
                <div class="content-box text-center mb-50">
                    <div class="sec-title">
                        <h2> {{ getPagesSlugField('section_seven', 'title')->value }}
                        </h2>
                    </div>
                    <h5 class="sec-sub-title">
                        {{ getPagesSlugField('section_seven', 'sub_title')->value }}
                    </h5>
                </div>
                <div class="row">
                    @foreach ($blogs as $blog)
                        <div class="col-lg-6">
                            <div class="blog-one__single">
                                <div class="blog-one__image">
                                    <div class="blog-one__image-inner">
                                        <img src="{{ asset($blog->image) }}" alt="blog">
                                        <a href="{{ route('blog.details', $blog->slug) }}"
                                            class="blog-one__image-link"><i class="fa fa-link"></i></a>
                                    </div><!-- /.blog-one__image-inner -->
                                </div><!-- /.blog-one__image -->
                                <div class="blog-one__content">
                                    <div class="blog-one__meta">
                                        <a
                                            href="#">{{ trim(($blog->user ? $blog->user->first_name : '') . ' ' . ($blog->user ? $blog->user->last_name : '')) }}</a>
                                        <a href="#">Immigration</a>
                                    </div><!-- /.blog-one__meta -->
                                    <h3 class="blog-one__title"><a
                                            href="{{ route('blog.details', $blog->slug) }}">{{ $blog->title }}</a>
                                    </h3><!-- /.blog-one__title -->
                                    <p class="blog-one__text">{!! $blog->short_description !!}</p><!-- /.blog-one__text -->
                                    <div class="blog-one__bottom">
                                        <a class="blog-one__link"
                                            href="{{ route('blog.details', $blog->slug) }}"><span>More
                                                Details</span> <i class="fas fa-long-arrow-alt-right"></i></a>
                                        <a href="#" class="blog-one__share" data-bs-toggle="modal"
                                            data-bs-target="#shareModal"><i class="fa fa-share-alt"></i></a>
                                    </div><!-- /.blog-one__bottom -->
                                </div><!-- /.blog-one__content -->
                            </div><!-- /.blog-one__single -->
                        </div>
                    @endforeach

                    <div class="col-md-12 mt-2 text-center">
                        <a class="theme-btn btn-style-one border-0" href="{{ route('blog') }}">View More <span
                                class="fa fa-long-arrow-alt-right p-1"></span></a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Slider Section -->
    <section class="faq pb-50 pt-50">
        <div class="container">
            <!--Section Title-->
            <div class="content-box text-center mb-50">
                <div class="sec-title ">
                    <h2>FAQs</h2>
                </div>
            </div>
            <div class="row ">
                <div class="col">
                    <ul class="accordion-box">
                        @foreach ($faqs as $index => $faq)
                            <li class="accordion block {{ $index == 0 ? 'active-block' : '' }}">
                                <div class="acc-btn {{ $index == 0 ? 'active' : '' }}">
                                    {{ $faq->question }}
                                    <div class="icon fa fa-plus"></div>
                                </div>
                                <div class="acc-content {{ $index == 0 ? 'current' : '' }}">
                                    <div class="content">
                                        <div class="text">
                                            <p>{{ strip_tags($faq->answer) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Slider Section -->
    <!-- Slider Section -->
    <section class="contact-section  pb-50">
        <div class="container">
            <div class="outer-box">
                <div class="content-box text-center">
                    <div class="sec-title">
                        <h2>GET IN TOUCH</h2>
                    </div>
                    <h5 class="sec-sub-title">Let's work together</h5>
                </div>
                @include('frontend.common.contact')
                <figure class="image"><img
                        src="{{ asset('frontend/assets-new/img/home_1_contact_1705210297.png') }}" alt="">
                </figure>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script>
        var load = $('.loader-overlay');
        $(document).ready(function() {
            load.hide();
        });
    </script>
    @if (session('verify_success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('verify_success') }}',
                    showConfirmButton: false,
                    timerProgressBar: true,
                    timer: 1500
                });
            });
        </script>
    @endif
    <script>
        function addPlaylist(data) {
            var videoId = $(data).attr('data-id');
            load.show();
            $.ajax({
                url: "{{ route('users.view.playlist.get') }}",
                method: "POST",
                data: {
                    playlist_id: 0,
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(data) {
                    load.hide();
                    console.log(data);
                    $('#add-playlist').find('input[name="video_id"]').val(videoId);
                    var html = $('#playlist-items').html('');
                    data.forEach(item => {
                        var checked = '';
                        if (item.list_items.some(citem => citem.content_id == videoId)) {
                            checked = 'checked';
                        }
                        var itemHtml = '<li class="list-group-item">' +
                            '    <div class="form-check">' +
                            '        <input class="form-check-input" type="checkbox" name="labels[]" value="' +
                            item.id + '" id="flexCheckChecked" ' + checked + '>' +
                            '        <label class="form-check-label" for="flexCheckChecked">' + item
                            .name + '</label>' +
                            '    </div>' +
                            '</li>';
                        html.append(itemHtml);
                    });
                    $('#playlistAddModal').modal('show');
                }
            });
        }
    </script>
@endsection
