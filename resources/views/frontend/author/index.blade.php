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
    <section class="author">
        <div class="container">
            <div class="author-top">
                <div class="text-center  mb-5">
                    <div class="section-title">
                        <a class="px-2 py-1 mb-2 inline-block rounded-lg font-normal bg-primary-100 text-primary-500 text-base capitalize me-2"
                            href="#">travel</a>
                        <span class="text-gray-500 text-base ">{{ $author->created_at->format('M d, Y') }}</span>
                        <h2 class="title mt-2 font-semibold ">{{ $author->video_content->content->title }}</h2>
                    </div>
                    <div class="flex justify-center mb-8">
                        <img class="w-12 h-12 object-cover rounded-full" src="{{ $author->user_info->profile_image != null ? asset($author->user_info->profile_image) : $author->avatar_url }}" alt="">
                        <div class="ps-4">
                            <p class="text-gray-500 mb-1">{{ optional($author)->full_name ?? '' }}</p>
                            <p class="text-xs text-gray-500 font-semibold">{{ $author->role_name }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="author-des">
                <div class="post-item">
                    <div class="relative rounded-75 overflow-hidden">
                        <div class="relative inline-block  w-full">
                            <img class="w-100 img-rel" src="{{ $author->video_content->content->thumbnail_url }}">
                        </div>
                        <div class="absolute top-0 left-0 w-full h-full  to-black"></div>
                        <div class="absolute abs-middle">
                            <div class="w-100">
                                <div class="flex items-center justify-center">
                                    <div class="flex items-center justify-center rounded-full cursor-pointer h-12 w-12 bg-primary-500 me-3">
                                        <span class="youtube-btn text-center" onClick="playVideo(this)" youtubeid="{{ $author->video_content->content->youtube_id }}">
                                            <i class="fas fa-play fa-fade text-white fs-5"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-xl-12">
                            <div class="post-editor-content py-3">
                                {!! $author->video_content->content->description !!}
                            </div>
                            {{-- <div class="leave-comment">
                                <div class="title text-start"> Leave a comment </div>
                                <textarea class="message-input form-control my-3" name="comment" rows="4" placeholder="Write your message"></textarea>
                                <button type="button" class="btn btn-quote"> <b>Comment</b></button>
                            </div> --}}
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <section class="master-class-work mt-3">
        <div class="container">
            <div class="master-bg">
                <div class="row align-items-center justify-content-center">
                    <div class="col-md-6">
                        <div class="master-title">
                            <div class="section-title mb-3">
                                <h3 class="mt-2 text-white-50">Master Class At Work</h3>
                                <h2 class="font-semibold title text-white mt-2">
                                    Most Popular Vodcaster
                                </h2>
                                <p class="mt-2 font-normal text-neutral-500 text-white">
                                    See why leading organizations rely on MasterClass for learning & development
                                </p>
                            </div>
                            <div class="d-flex gap-2 mt-4">
                                <a class="text-white btn bg-primary-500  transition rounded-md px-2 cursor-pointer py-2"
                                    href="{{ route('contact') }}">Contact</a>
                                <a class="text-white bt transition rounded-md px-2 cursor-pointer py-2" href="{{ route('author.user', $popularUser->uid) }}">
                                    Learn More <i class="fa-solid fa-arrow-right fa-fade ps-1"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-4">
                        <img class="w-100 rounded-75 overflow-hidden" src="{{ asset($popularUser->user_info->vodcaster_image) }}">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Trending Aria --}}
    @include('frontend.sections.trending')

    <section class="subscribe">
        <div class="container">
            <div class="subscribe-form">
                <div class="section-title">
                    <h2 class="font-semibold title">Stay Up to Date </h2>
                    <p class="mt-2 font-normal text-neutral-500">Subscribe to our newsletter to receive our weekly feed.
                </div>
                <form action="">
                    <div class="flex max-w-xl mx-auto rounded-full bg-white mt-10 px-3 py-2">

                        <input type="text" placeholder="Email" class="p-2 outline-none w-full rounded-full px-3 py-3">
                        <button type="submit"
                            class="py-2 bg-primary-500 rounded-full text-white shadow-sm px-7">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        var load = $('.loader-overlay');
        $(document).ready(function() {
            load.hide();
        });
    </script>
@endsection
