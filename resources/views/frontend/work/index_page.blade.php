@extends('frontend.layouts.app')

@section('title', 'How it Work')
@section('css')
<style>
    .no-arrow::after {
        content: none;
        /* Removes the arrow content */
    }

</style>
@endsection
@section('content')
@if (getPagesSlugToSection('work','section_one','work_details_banner_image'))
<section class="page-title" data-background="{{ asset(getPagesSlugToSection('work','section_one','work_banner_image')->value) }}">
    <div class="container">
        <div class="title-outer">
            <h1 class="title">{{ getPagesSlugToSection('work','section_one','title')->value }}</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>{{ getPagesSlugToSection('work','section_one','title')->value }}</li>
            </ul>
        </div>
    </div>
</section>
@endif
@if (getPagesSlugToSection('work','section_two','sub_title'))
<section class="detials-section">
    <!--Default Blog Post-->
    <div class="container">
        <div class="content-box text-center mb-50">
            <div class="sec-title">
            <h2>{{ getPagesSlugToSection('work','section_two','title')->value }}</h2>
            </div>
            <h5 class="sec-sub-title">
                {{ getPagesSlugToSection('work','section_two','sub_title')->value }}
            </h5>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11 col-md-12 col-sm-12">
                <div class="default-blog-post">
                    <div class="inner-box">
                        <figure class="image-box position-relative">
                            <img src="{{ asset(getPagesSlugToSection('work','section_two','work_content_image')->value) }}" alt="video-img">
                            @if (getPagesSlugToSection('work','section_two','work_content_video')->value)
                            <a href="{{ getPagesSlugToSection('work','section_two','work_content_video')->value }}" class="video-icon">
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
                        </figure>

                        <div class="post-content  mt-5">
                            <h4 class="agreement_title mb-3">{{ getPagesSlugToSection('work','section_three','work_content_title')->value }}</h4>
                            <div class="text">
                                <p>{{ getPagesSlugToSection('work','section_three','work_content_text_1')->value }}</p>
                                <p>{{ getPagesSlugToSection('work','section_three','work_content_text_2')->value }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endif
@if (getPagesSlugField('section_one','title'))
<section class="feature-area">
    <div class="container-fluid">
        <div class="content-box text-center mb-5">
            <div class="sec-title">
                <h2>{{ getPagesSlugField('section_one','title')->value }}</h2>
            </div>
        </div>

        @include('frontend.common.work')
    </div>
</section>
@endif

<!-- Slider Section -->
<section class="contact-section pb-50">
    <div class="container">
        <div class="outer-box">
            <div class="sec-title">
                <span class="sub-title">GET IN TOUCH</span>
                <h2>Let's work together</h2>
            </div>
            @include('frontend.common.contact')
            <figure class="image"><img src="assets/img/home_1_contact_1705210297.png" alt=""></figure>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
    var load = $('.loader-overlay');
    $(document).ready(function () {
        load.hide();
    });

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
            success: function (data) {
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
