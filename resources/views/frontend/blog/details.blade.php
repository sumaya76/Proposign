@extends('frontend.layouts.app')

@section('title', 'Blog')
@section('css')
<style>
    .no-arrow::after {
        content: none;
        /* Removes the arrow content */
    }

</style>
@endsection
@section('content')
<section class="page-title" data-background="{{ asset(getPagesSlugToSection('blog','section_one','blog_details_banner_image')->value) }}">

    <div class="container">
        <div class="title-outer">
            <h1 class="title">{{ $blog->category ? $blog->category->name : '' }}</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('blog') }}">Blog</a></li>
                <li>{{ $blog->title }}</li>
            </ul>
        </div>
    </div>
</section>
<section class="blog-one blog-one__classic blog-details-page">
    <div class="container">
        <div class="row no-gutters">
            <div class="col-lg-9">
                <div class="blog-one__classic-content">
                    <div class="blog-one__single">

                        <figure class="image-box position-relative">
                            <img src="{{ asset($blog->details_image ? $blog->details_image : 'No Image') }}"
                                    alt="Awesome Image">
                            @if ($blog->video_url)
                            <a href="{{ $blog->video_url }}" class="video-icon">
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
                        <div class="blog-one__content">
                            <div class="blog-one__date">
                                <span>{{ \Carbon\Carbon::parse($blog->created_at)->format('d') }}</span>
                                {{ \Carbon\Carbon::parse($blog->created_at)->format('M') }}
                            </div>
                            <div class="blog-one__meta">
                                <a
                                    href="javascript:void(0);">{{ $blog->user ? $blog->user->first_name . ' ' . $blog->user->last_name : '' }}</a>
                                <a href="javascript:void(0);">Immigration</a>
                                <a href="javascript:void(0);">Comments
                                    ({{ $blog->comments ? $blog->comments->count() : 0 }})</a>
                            </div>
                            <h3 class="blog-one__title">{{ $blog->title }}</h3>
                            <p class="blog-one__text">{!! $blog->short_description !!}</p>
                            <p class="blog-one__text">{!! $blog->description !!}</p>

                            <div class="blog-one__bottom">
                                <div class="blog-details__tags">
                                    @foreach(explode(',', $blog->media_name) as $tag)
                                        <a href="#">{{ trim($tag) }}</a>
                                    @endforeach
                                </div>
                                <a href="#" class="blog-one__share" data-bs-toggle="modal" data-bs-target="#shareModal"><i class="fa fa-share-alt"></i><span
                                        class="text-uppercase">Share this</span></a>
                            </div>
                        </div>
                    </div>

                    <!-- Display Comments -->
                    <div class="comment-one">
                        <h3 class="blog-details__block-title">Comments
                            ({{ $blog->comments ? $blog->comments->count() : 0 }})</h3>

                        @foreach($blog->comments as $comment)
                            <div class="comment-one__single">
                                <div class="comment-one__image">
                                    <div class="comment-one__image-inner">
                                        @if ($comment->user)
                                            <img src="{{ asset($comment->user->user_info ? $comment->user->user_info->profile_image : 'No Image') }}" alt="Awesome Image">
                                        @else
                                            <img src="{{ asset('frontend/assets-new/img/No_Pic.jpg') }}" alt="Commenter Image">
                                        @endif
                                    </div>
                                </div>
                                <div class="comment-one__content">
                                    <h4 class="comment-one__title">{{ $comment->name }}</h4>
                                    <div class="comment-one__meta">
                                        <a
                                            href="#">{{ $comment->created_at->format('M d, Y') }}</a>
                                    </div>
                                    <div class="comment-one__text">
                                        <p>{{ $comment->message }}</p>
                                    </div>
                                    @if ($comment->weblink)
                                        <div class="comment-one__text">
                                            <p>
                                                <a href="{{ $comment->weblink }}" target="_blank" rel="noopener noreferrer">
                                                    {{ $comment->weblink }}
                                                </a>
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Leave a Comment Form -->
                    <div class="comment-form">
                        <h3 class="blog-details__block-title">Leave a Reply</h3>
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show mt-3">
                                <strong>Success!</strong> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('comments.store', $blog->id ?? 0) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="case-form-one__field">
                                        <textarea name="message" rows="10" cols="30" placeholder="Message" required></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="case-form-one__field">
                                        <input type="text" name="name" placeholder="Your Name" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="case-form-one__field">
                                        <input type="email" name="email" placeholder="Email" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="case-form-one__field">
                                        <input type="text" name="weblink" placeholder="Webside Link" required>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 mt-5">
                                    <div class="case-form-one__field text-left mb-0">
                                        <button type="submit" class="theme-btn btn-style-one border-0">Post Comment <i
                                                class="fa fa-long-arrow-alt-right p-1"></i></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="sidebar sidebar__right">
                    <div class="sidebar__single sidebar__search">
                        <form action="{{ route('blog.search') }}" method="GET"
                            class="sidebar__search-form">
                            <input type="search" name="search" placeholder="Search..."
                                value="{{ request('search') }}">
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </form>
                    </div><!-- /.sidebar__single -->

                    <div class="sidebar__single">
                        <h3 class="sidebar__title">Success Stories</h3><!-- /.sidebar__title -->
                        @foreach($successStoies as $story)
                            <div class="sidebar__post-single">
                                <div class="sidebar__post-image">
                                    <div class="sidebar__post-image-inner">
                                        <img src="{{ asset($story->details_image ? $story->details_image : 'No Image') }}"
                                            alt="Awesome Image">
                                    </div><!-- /.sidebar__post-image-inner -->
                                </div><!-- /.sidebar__post-image -->
                                <div class="sidebar__post-content">
                                    <!-- <a href="#" class="sidebar__post-cata">Finance, Legal</a> -->
                                    <h3 class="sidebar__post-title"><a
                                            href="{{ route('blog.details',$story->slug) }}">{{ $story->title }}</a>
                                    </h3><!-- /.sidebar__post-title -->
                                </div><!-- /.sidebar__post-content -->
                            </div><!-- /.sidebar__post-single -->
                        @endforeach

                    </div><!-- /.sidebar__single -->

                    <div class="sidebar__single">
                        <div class="sidebar__cta">
                            <h3 class="sidebar__cta-title">{{ getPagesSlugToSection('blog','section_one','blog_contact_title')->value }}</h3>
                            <!-- /.sidebar__cta-title -->
                            <p class="sidebar__cta-text">{{ getPagesSlugToSection('blog','section_one','blog_contact_sub_title')->value }}</p><!-- /.sidebar__cta-text -->
                            <a href="{{ route('contact') }}"
                                class="theme-btn btn-style-one border-0">Get in touch <i
                                    class="fa fa-long-arrow-alt-right p-1"></i></a>
                        </div><!-- /.sidebar__cta -->
                    </div><!-- /.sidebar__single -->
                    <div class="sidebar__single">
                        <h3 class="sidebar__title">Tags</h3><!-- /.sidebar__title -->
                        <div class="sidebar__tags-list">
                            <!-- Loop through media_name to display dynamic tags -->
                            @foreach(explode(',', $blog->media_name) as $tag)
                                <a href="javascript:void(0);">{{ trim($tag) }}</a>
                            @endforeach
                        </div><!-- /.sidebar__tags-list -->
                    </div><!-- /.sidebar__single -->



                </div><!-- /.sidebar -->
            </div><!-- /.col-lg-3 -->
        </div><!-- /.row -->
    </div><!-- /.container -->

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
