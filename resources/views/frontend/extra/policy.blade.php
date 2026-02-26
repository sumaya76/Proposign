@extends('frontend.layouts.app')

@section('title', 'Privacy & Policy')
@section('css')
    <style>
        .no-arrow::after {
            content: none;
            /* Removes the arrow content */
        }
    </style>
@endsection
@section('content')
@if (getPagesSlugToSection('privacy_policy','section_one','banner_image'))
<section class="page-title" data-background="{{ asset(getPagesSlugToSection('privacy_policy','section_one','banner_image')->value) }}">
    <div class="container">
        <div class="title-outer">
            <h1 class="title">{{ getPagesSlugToSection('privacy_policy','section_one','title')->value }}</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>{{ getPagesSlugToSection('privacy_policy','section_one','title')->value }}</li>
            </ul>
        </div>
    </div>
</section>
@endif
@if (getPagesSlugToSection('privacy_policy','section_one','title'))
<section class="terms py-3">
    <div class="container">
        <div class="content-box text-center mb-50">
            <div class="sec-title">
            <h2>{{ getPagesSlugToSection('privacy_policy','section_one','title')->value }}</h2>
            </div>
            <h5 class="sec-sub-title">
                {{ getPagesSlugToSection('privacy_policy','section_one','sub_title')->value }}
            </h5>
        </div>

        <div class="row">
            <div class="terms-inner-container">
                {!! getPagesSlugToSection('privacy_policy','section_one','content')->value !!}
            </div>
        </div>
    </div>
</section>
@endif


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
