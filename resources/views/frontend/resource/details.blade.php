@extends('frontend.layouts.app')

@section('title', 'Resource')
@section('css')
<style>
    .no-arrow::after {
        content: none;
    }
    .resource-link.active {
        background-color: #007bff;
        color: #fff;
        padding: 5px 10px;
        border-radius: 5px;
    }

</style>
@endsection
@section('content')
<section class="page-title" data-background="{{ asset(getPagesSlugToSection('resource','section_one','resource_details_banner_image')->value) }}">
    <div class="container">
        <div class="title-outer">
            @if (($resources->isNotEmpty() && $resources[0]->category))
                <h1 class="title">{{ $resources[0]->category ? $resources[0]->category->name : '' }}</h1>
            @endif
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('resource') }}">Resource</a></li>
                <li id="resource-title"></li>
            </ul>
        </div>
    </div>
</section>
<section class="services__details-area">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-4">
                <aside class="services__sidebar">
                    <div class="sidebar__widget sidebar__widget-two">
                        <div class="sidebar__cat-list-two">
                            <ul class="list-wrap">
                                @foreach ($resources as $key => $resource)
                                <li>
                                    <a class="truncate-1-custom resource-link {{ $key == 0 ? 'active' : '' }}"
                                       href="javascript:void(0);"
                                       data-id="{{ $resource->id }}">
                                        {{ $resource->title }}
                                        <i class="fa fa-long-arrow-alt-right"></i>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Brochure Downloads -->
                    <div class="sidebar__widget brochure-downloads-widget">
                        <h4 class="sidebar__widget-title">Documents</h4>
                        <div class="sidebar__brochure" id="brochure-container">
                            <p>No documents available.</p>
                        </div>
                    </div>

                    <!-- Latest Blogs -->
                    <div class="sidebar__widget widget-blog-posts">
                        <h4 class="sidebar__widget-title">Latest Resource</h4>
                        <div class="sidebar__post-list">
                            @foreach ($resourceCategories as $cat)
                            <div class="sidebar__post-item">
                                <div class="sidebar__post-thumb">
                                    <a href="{{ route('resource.details',$cat->slug) }}">
                                        <img src="{{ asset($cat->image) }}" loading="lazy" alt="{{ $cat->name }}">
                                    </a>
                                </div>
                                <div class="sidebar__post-content">
                                    <h5 class="title">
                                        <a class="truncate-2-custom" href="{{ route('resource.details',$cat->slug) }}">{{ $cat->name }}</a>
                                    </h5>
                                    <span class="date">
                                        <i class="fas fa-calendar-alt"></i>
                                        {{ \Carbon\Carbon::parse($cat->created_at)->format('M d, Y') }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Resource Details Section -->

            @if ($resources->count() > 0)
            <div class="col-md-8">
                <div class="service-right-w">
                    <figure class="image-box position-relative">
                        <img id="resource-image" src="" loading="lazy" alt="Resource Image">
                        <a href="#" id="resource-video-url" class="video-icon" target="_blank">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px"
                                    viewBox="0 0 24 24" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M19.2661 10.4837C20.258 11.2512 20.258 12.7487 19.2661 13.5162C16.2685 15.8356 12.9213 17.6637 9.34979 18.9322L8.69731 19.1639C7.44904 19.6073 6.13053 18.7627 5.96154 17.4742C5.48938 13.8739 5.48938 10.126 5.96154 6.52574C6.13053 5.23719 7.44904 4.39263 8.69732 4.83597L9.34979 5.06771C12.9213 6.33619 16.2685 8.16434 19.2661 10.4837ZM18.3481 12.3298C18.5639 12.1628 18.5639 11.837 18.3481 11.6701C15.4763 9.44796 12.2695 7.69648 8.84777 6.4812L8.19529 6.24947C7.87034 6.13406 7.49691 6.35401 7.44881 6.72079C6.99363 10.1915 6.99363 13.8084 7.4488 17.2791C7.49691 17.6459 7.87034 17.8658 8.19529 17.7504L8.84777 17.5187C12.2695 16.3034 15.4763 14.5519 18.3481 12.3298Z"
                                        fill="white"></path>
                                </svg>
                            </div>
                        </a>
                    </figure>
                    <div class="services__details-content">
                        <div class="ck-content">
                            <p id="resource-description"></p>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="col-md-8" style="margin-top:40px">
                <div class="service-right-w">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title text-center">No resources found</h5>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</section>
<!-- Slider Section -->
<section class="contact-section pb-50">
    <div class="container">
        <div class="outer-box">
            <div class="sec-title">
                <span class="sub-title">GET IN TOUCH</span>
                <h2>Let's work together</h2>
            </div>
            @include('frontend.common.contact')
            <figure class="image"><img src="{{ asset('frontend') }}/assets/img/home_1_contact_1705210297.png" alt=""></figure>
        </div>
    </div>
</section>
<!-- End Slider Section -->
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

    var load = $('.loader-overlay');
        $(document).ready(function () {
            load.hide();
        });

    $(document).ready(function () {
        // Load the first resource by default
        let firstResourceId = $('.resource-link').first().data('id');
        if (firstResourceId) {
            loadResourceDetails(firstResourceId);
        }

        // Handle resource link click event
        $('.resource-link').on('click', function () {
            let resourceId = $(this).data('id');

            // Remove active class from all links and add to clicked link
            $('.resource-link').removeClass('active');
            $(this).addClass('active');

            loadResourceDetails(resourceId);
        });

        // Function to load resource details
        function loadResourceDetails(resourceId) {
            $.ajax({
                url: `/resource-details/${resourceId}`,
                type: 'GET',
                success: function (data) {
                    $('#resource-image').attr('src', '{{ asset('') }}' + data.details_image);

                    $('#resource-description').html(data.description || 'No description available.');
                    $('#resource-title').html(data.title || 'No title available.');

                    if (data.video_url) {
                        $('#resource-video-url').attr('href', data.video_url).show();
                    } else {
                        $('#resource-video-url').hide();
                    }

                    let brochures = '';
                    if (data.images.length > 0) {
                        // brochures += '<h5>Documents:</h5>';
                        data.images.forEach(function (image, index) {
                            let documentNumber = index + 1; // Start numbering from 1
                            brochures += `<a href="/uploads/document/${image.path}" target="_blank">
                        <i class="fa-solid fa-file-pdf fs-5"></i> Document (${documentNumber})
                      </a><br>`;
                        });
                    } else {
                        brochures = '<p>No brochures available.</p>';
                    }
                    $('#brochure-container').html(brochures);
                },
                error: function () {
                    $('#resource-description').html('<p>Error loading resource details.</p>');
                }
            });
        }
    });
</script>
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
