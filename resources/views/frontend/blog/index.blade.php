@extends('frontend.layouts.app')

@section('title', 'Blog')

@section('css')
<style>
    .no-arrow::after {
        content: none;
    }
</style>
@endsection

@section('content')

{{-- Banner Section --}}
@if (getPagesSlugToSection('blog','section_one','Banner_title'))
<section class="page-title" data-background="{{ asset(getPagesSlugToSection('blog','section_one','blog_banner_image')->value) }}">
    <div class="container">
        <div class="title-outer">
            <h1 class="title">{{ getPagesSlugToSection('blog','section_one','Banner_title')->value }}</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>{{ getPagesSlugToSection('blog','section_one','Banner_title')->value }}</li>
            </ul>
        </div>
    </div>
</section>
@endif

{{-- Blog Section --}}
@if (getPagesSlugField('section_one','title'))
<section class="blog">
    <div class="container">
        <div class="content-box text-center mb-50">
            <div class="sec-title">
                <h2>{{ getPagesSlugField('section_one','title')->value }}</h2>
            </div>
            <h5 class="sec-sub-title">
                {{ getPagesSlugField('section_one','sub_title')->value }}
            </h5>
        </div>

        <div class="row">
            {{-- Blog List --}}
            <div class="col-lg-9">
                <div class="row">
                    @foreach($blogs as $blog)
                    <div class="col-lg-6">
                        <div class="blog-one__single">
                            <div class="blog-one__image">
                                <div class="blog-one__image-inner">
                                    <img src="{{ asset($blog->image) }}" alt="blog">
                                    <a href="{{ route('blog.details',$blog->slug) }}" class="blog-one__image-link">
                                        <i class="fa fa-link"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="blog-one__content">
                                <div class="blog-one__meta">
                                    <a href="javascript:void(0);">
                                        {{ trim(($blog->user->first_name ?? '') . ' ' . ($blog->user->last_name ?? '')) }}
                                    </a>
                                    <a href="javascript:void(0);">Immigration</a>
                                </div>

                                <h3 class="blog-one__title">
                                    <a href="{{ route('blog.details',$blog->slug) }}">{{ $blog->title }}</a>
                                </h3>

                                <p class="blog-one__text">{!! Str::words($blog->short_description, 10, '...') !!}</p>

                                <div class="blog-one__bottom">
                                    <a class="blog-one__link" href="{{ route('blog.details',$blog->slug) }}">
                                        <span>More Details</span> <i class="fas fa-long-arrow-alt-right"></i>
                                    </a>

                                    <a href="javascript:void(0);" class="blog-one__share" data-bs-toggle="modal" data-bs-target="#shareModal">
                                        <i class="fa fa-share-alt"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="col-md-12 mt-2 text-center">
                    {{ $blogs->links('pagination::bootstrap-5') }}
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-3">
                <div class="sidebar sidebar__right">
                    <div class="sidebar__single">
                        <h3 class="sidebar__title">Categories</h3>
                        <ul class="list-unstyled sidebar__cat-list">
                            @foreach($blog_categories as $category)
                            <li>
                                <a href="{{ route('blog', ['slug' => $category->slug]) }}">
                                    <i class="fa fa-long-arrow-alt-right"></i>
                                    {{ $category->name }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endif

{{-- Contact Section --}}
<section class="contact-section pb-50">
    <div class="container">
        <div class="outer-box">
            <div class="sec-title">
                <span class="sub-title">GET IN TOUCH</span>
                <h2>Let's work together</h2>
            </div>

            @include('frontend.common.contact')

            <figure class="image">
                <img src="{{ asset('frontend/assets-new/img/home_1_contact_1705210297.png') }}" alt="">
            </figure>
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

                $('#add-playlist').find('input[name="video_id"]').val(videoId);
                var html = $('#playlist-items').html('');

                data.forEach(item => {
                    var checked = item.list_items.some(citem => citem.content_id == videoId) ? 'checked' : '';

                    var itemHtml = `
                        <li class="list-group-item">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="labels[]" value="${item.id}" ${checked}>
                                <label class="form-check-label">${item.name}</label>
                            </div>
                        </li>
                    `;
                    html.append(itemHtml);
                });

                $('#playlistAddModal').modal('show');
            }
        });
    }
</script>
@endsection
