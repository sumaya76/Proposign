@extends('frontend.layouts.app')

@section('title', 'PS Template')
@section('css')
    <style>
        .no-arrow::after {
            content: none;
            /* Removes the arrow content */
        }
    </style>
@endsection
@section('content')
    <section class="page-title"
        data-background="{{ asset(getPagesSlugToSection('proposign', 'section_one', 'proposign_banner_image')->value) }}">
        <div class="container">
            <div class="title-outer">
                <h1 class="title">PS Template</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Sample Agreements</li>
                </ul>
            </div>
        </div>
    </section>
    <section class="services__details-area single-agreement">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <aside class="services__sidebar">
                        <div class="sidebar__widget sidebar__widget-two">
                            <div class="sidebar__cat-list-two">
                                <ul class="nav nav-pills list-wrap mb-3" id="pills-tab" role="tablist">
                                    @foreach ($categories as $key => $category)
                                        <li>
                                            <button class="truncate-1-custom nav-link @if ($key == 0) active @endif"
                                                id="pills-{{ $category->id }}-tab" data-bs-toggle="pill" data-bs-target="#pills-{{ $category->id }}"
                                                type="button" role="tab" aria-controls="pills-{{ $category->id }}"
                                                aria-selected="true">
                                                {{ $category->name }}
                                                @if ($key == 0)
                                                    <i class="fa fa-long-arrow-alt-right"></i>
                                                @endif
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @include('frontend.blog.letest-blogs')
                    </aside>
                </div>
                <div class="col-md-8">
                    <div class="tab-content" id="pills-tabContent">
                        @foreach ($categories as $key => $category)
                        <div class="tab-pane fade @if ($key == 0) show active @endif" id="pills-{{ $category->id }}" role="tabpanel" aria-labelledby="pills-{{ $category->id }}-tab">
                            <div class="service-right-w">

                                <div class="services__details-thumb">
                                    <img src="{{ asset($category->image) }}" loading="lazy" alt="Risk Manager" class="entered loaded" />
                                </div>
                                <div class="services__details-content">
                                    {!! $category->description !!}
                                </div>
                                <div class="services__details-list ">
                                    <div class="row">
                                        @foreach ($category->category_proposals as $item)
                                        <div class="col-lg-6 col-md-12">
                                            <button class="services__details-list-box w-100 bg-white" onclick="authCheckAndGoTo(this)" data-url="{{ route('users.template', ['type' => 'spacial', 'id' => encrypt($item->proposal->id)]) }}" data-id="{{ encrypt($item->proposal->id) }}">
                                                <div class="icon document-icon">
                                                    <img src="{{ asset('frontend') }}/assets-new/img/document.png" alt="">
                                                </div>
                                                <div class="content">
                                                    <h4 class="title truncate-2-custom">{{ $item->proposal->title }}</h4>
                                                    <p class="truncate-3-custom"><strong>Section : </strong>{{ $item->proposal->sections->count() }}</p>
                                                </div>
                                            </button>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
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

        function authCheckAndGoTo(t){
            var u = $(t).attr('data-url');
            var isAuthenticated = JSON.parse("{{ json_encode(auth()->check()) }}");
            var dataId = $(t).attr('data-id'); // capture data-id
            if (isAuthenticated) {
                window.open(u, '_self');
            } else {
                $("#template_data_id").val(dataId);
                $("#login").modal('show');
            }
        }

        function addPlaylist(data) {
            // var videoId = $(data).attr('data-id');
            // load.show();
            // $.ajax({
            //     url: "{{ route('users.view.playlist.get') }}",
            //     method: "POST",
            //     data: {
            //         playlist_id: 0,
            //         "_token": "{{ csrf_token() }}"
            //     },
            //     dataType: 'json',
            //     success: function(data) {
            //         load.hide();
            //         console.log(data);
            //         $('#add-playlist').find('input[name="video_id"]').val(videoId);
            //         var html = $('#playlist-items').html('');
            //         data.forEach(item => {
            //             var checked = '';
            //             if (item.list_items.some(citem => citem.content_id == videoId)) {
            //                 checked = 'checked';
            //             }
            //             var itemHtml = '<li class="list-group-item">' +
            //                 '    <div class="form-check">' +
            //                 '        <input class="form-check-input" type="checkbox" name="labels[]" value="' +
            //                 item.id + '" id="flexCheckChecked" ' + checked + '>' +
            //                 '        <label class="form-check-label" for="flexCheckChecked">' + item
            //                 .name + '</label>' +
            //                 '    </div>' +
            //                 '</li>';
            //             html.append(itemHtml);
            //         });
            //         $('#playlistAddModal').modal('show');
            //     }
            // });
        }
    </script>
@endsection
