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
<section class="page-title" data-background="{{ asset('frontend') }}/assets-new/img/about-banner.jpg">
    <div class="container">
        <div class="title-outer">
            <h1 class="title">Blog Search</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>Blog Search</li>
            </ul>
        </div>
    </div>
</section>
<section class="blog-one blog-one__classic blog-details-page">
   <div class="container">
       <div class="row no-gutters">
           <div class="col-lg-12">
               <div class="sidebar sidebar__right">
                   <div class="sidebar__single">
                   @if(request('search'))
                        <h3>Search Results for "{{ request('search') }}"</h3>
                        @if($searchResults->isNotEmpty())
                            @foreach($searchResults as $blog)
                            <div class="col-lg-6">
                                <div class="blog-one__single">
                                    <div class="blog-one__image">
                                        <div class="blog-one__image-inner">
                                            <img src="{{ asset($blog->details_image ?? 'No Image') }}" alt="{{ $blog->title }}">
                                            <a href="{{ route('blog.details',$blog->slug) }}" class="blog-one__image-link"><i class="fa fa-link"></i></a>
                                        </div><!-- /.blog-one__image-inner -->
                                    </div><!-- /.blog-one__image -->
                                    <div class="blog-one__content">
                                        <div class="blog-one__meta">
                                        <a href="#">{{ trim(($blog->user ? $blog->user->first_name : '') . ' ' . ($blog->user ? $blog->user->last_name : '')) }}</a>
                                            <a href="#">Immigration</a>
                                        </div><!-- /.blog-one__meta -->
                                        <h3 class="blog-one__title"><a href="{{ route('blog.details',$blog->slug) }}">{{ $blog->title }}</a></h3><!-- /.blog-one__title -->
                                        <p class="blog-one__text">{!! $blog->short_description !!}</p><!-- /.blog-one__text -->
                                        <div class="blog-one__bottom">
                                            <a class="blog-one__link" href="{{ route('blog.details',$blog->slug) }}"><span>More Details</span> <i
                                                    class="fas fa-long-arrow-alt-right"></i></a>
                                            <a href="#" class="blog-one__share"><i class="fa fa-share-alt"></i></a>
                                        </div><!-- /.blog-one__bottom -->
                                    </div><!-- /.blog-one__content -->
                                </div><!-- /.blog-one__single -->
                            </div>
                            @endforeach
                        @else
                            <p>No results found.</p>
                        @endif
                    @endif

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
        $(document).ready(function() {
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
