@extends('frontend.layouts.app')

@section('title', 'IT Work')
@section('css')
    <style>
        .no-arrow::after {
            content: none;
            /* Removes the arrow content */
        }
    </style>
@endsection
@section('content')
<section class="page-title" data-background="{{ asset(getPagesSlugToSection('work','section_one','work_banner_image')->value) }}">
    <div class="container">
        <div class="title-outer">
            <h1 class="title">How It Work</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>How It Work</li>
            </ul>
        </div>
    </div>
</section>
<section class="feature-area">
        <div class="container-fluid">
            <div class="content-box text-center mb-5">
                <div class="sec-title">
                    <h2>{{ getPagesSlugField('section_one','title')->value }}</h2>
                </div>
            </div>

            <div class="feature-box">
                @foreach ($works as $index => $work)
                    <div class="row align-items-center {{ $index % 2 == 0 ? '' : 'f-column-reverse' }}">
                        @if ($index % 2 == 0)
                            <!-- Image on the right, text on the left -->
                            <div class="col-lg-5 offset-lg-1 col-md-6 mb-4">
                                <div class="feature-box">
                                    <div class="sec-title">
                                        <h2>{{ $work->title }}</h2>
                                    </div>
                                    <h5 class="sec-sub-title">{!! $work->short_description !!}</h5>
                                    <div class="feature-btn mt-4">
                                        <a href="{{ route('work.details',$work->slug) }}" class="theme-btn btn-style-three">Read More
                                            <span class="fa fa-long-arrow-alt-right"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 mb-4">
                                <div class="feature-img">
                                    <img src="{{ asset($work->image) }}" alt="{{ $work->title }}">
                                </div>
                            </div>
                        @else
                            <!-- Image on the left, text on the right -->
                            <div class="col-xl-6 col-md-6 mb-4">
                                <div class="feature-img">
                                    <img src="{{ asset($work->image) }}" alt="{{ $work->title }}">
                                </div>
                            </div>
                            <div class="col-lg-5 offset-lg-1 col-md-6 mb-4">
                                <div class="feature-box">
                                    <div class="sec-title">
                                        <h2>{{ $work->title }}</h2>
                                    </div>
                                    <h5 class="sec-sub-title">{!! $work->short_description !!}</h5>
                                    <div class="feature-btn mt-4">
                                        <a href="{{ route('work.details', $work->slug) }}" class="theme-btn btn-style-three hover-purple">Read More
                                            <span class="fa fa-long-arrow-alt-right"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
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
          <figure class="image"><img src="{{ asset('frontend') }}/assets-new/img/home_1_contact_1705210297.png" alt=""></figure>
       </div>
    </div>
 </section>
 <!-- End Slider Section -->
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
