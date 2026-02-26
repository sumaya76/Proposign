@extends('frontend.layouts.app')

@section('title', 'Resource')
@section('css')
    <style>
        .no-arrow::after {
            content: none;
            /* Removes the arrow content */
        }
    </style>
@endsection
@section('content')
@if (getPagesSlugToSection('resource','section_one','resource_banner_image'))
<section class="page-title" data-background="{{ asset(getPagesSlugToSection('resource','section_one','resource_banner_image')->value) }}">
    <div class="container">
        <div class="title-outer">
            <h1 class="title">{{ getPagesSlugToSection('resource','section_one','banner_title')->value }}</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>{{ getPagesSlugToSection('resource','section_one','banner_title')->value }}</li>
            </ul>
        </div>
    </div>
</section>
@endif
@if (getPagesSlugField('section_one','title'))
<section class="resource-area work-area-resource.details">
   <div class="container ">
      <div class="content-box text-center mb-50">
         <div class="sec-title">
            <h2>{{ getPagesSlugField('section_one','title')->value }}</h2>
        </div>
        <h5 class="sec-sub-title">
            {{ getPagesSlugField('section_one','sub_title')->value }}
        </h5>
      </div>
       <!-- Nav Tabs Carousel -->
       <div class="work-wrapper mt-5">
         <div class="row">
            @foreach ($resourceCategories as $cat)
             <div class="col-md-4 mb-4">
                 <div class="work-description">
                 <a  href="{{ route('resource.details',$cat->slug) }}" class="work-item">
                         <div class="work-item-img">
                             <img src="{{ asset($cat->image) }}" alt="Image">
                         </div>
                  </a>
                     <a href="{{ route('resource.details',$cat->slug) }}">
                         <h3 class="work-description-title truncate-2-custom pt-3">
                            {{ $cat->name }}
                         </h3>
                         <div class="description-title pt-2">
                             <p>{!! Str::words($cat->short_description, 15, '...') !!}</p>
                         </div>
                     </a>
                     <a class="theme-btn btn-style-one border-0" href="{{ route('resource.details',$cat->slug) }}">Read More <span class="fa fa-long-arrow-alt-right p-1"></span></a>
                 </div>
             </div>
            @endforeach
         </div>
         @if ($resourceCategories->hasPages())
                <div class="col-md-12 mt-2 text-center pb-50">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination com-pagination">
                            {{-- Previous Page Link --}}
                            @if ($resourceCategories->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">Previous</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $resourceCategories->previousPageUrl() }}" rel="prev">Previous</a>
                                </li>
                            @endif

                            {{-- Pagination Elements --}}
                            @foreach ($resourceCategories->links()->elements as $element)
                                {{-- "Three Dots" Separator --}}
                                @if (is_string($element))
                                    <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                                @endif

                                {{-- Page Number Links --}}
                                @if (is_array($element))
                                    @foreach ($element as $page => $url)
                                        @if ($page == $resourceCategories->currentPage())
                                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                @endif
                            @endforeach

                            {{-- Next Page Link --}}
                            @if ($resourceCategories->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $resourceCategories->nextPageUrl() }}" rel="next">Next</a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link">Next</span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            @endif
     </div>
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
