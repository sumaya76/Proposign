<section class="carousel-section">
    <div class="container">
        <div class="section-title">
            @if (getPagesSlugField('section_four','title') != null)
                <h2 class="font-semibold title">{{ getPagesSlugField('section_four','title')->value }}</h2>
                @endif
                @if (getPagesSlugField('section_four','sub_title') != null)
                <p class="mt-2 font-normal text-neutral-500">{{ getPagesSlugField('section_four','sub_title')->value }}</p>
                @endif
        </div>
        <div class="trending-carousel owl-carousel owl-theme">
            {{-- @dd($trendingUsers->first()->id) --}}
            @foreach ($trendingUsers as $trendingUser)
            <div class="carousel-wrapper">
                <div class="carousel-item__card">
                    @if ($trendingUsers->first()->id == $trendingUser->id)
                    <span class="version-n">New</span>
                    @endif
                    <img src="{{ asset($trendingUser->user_info->vodcaster_image) }}" alt="vodcaster1">
                    <div class="vodcast-his">
                        <a href="{{ route('author.user', $trendingUser->uid) }}" class="vodcaster-name">{{ optional($trendingUser)->full_name ?? '' }}</a>
                        @if ($trendingUser->user_info->youtube_id)
                        <hr class="w-50">
                        <div class="d-inline-block mb-2">
                            <div class="flex items-center justify-center rounded-circle cursor-pointer h-10 w-10 bg-primary-500">
                                <span class="youtube-btn text-center" onClick="playVideo(this)" youtubeid="{{ $trendingUser->user_info->youtube_id }}">
                                    <i class="fas fa-play fa-fade text-white fs-5"></i>
                                </span>
                            </div>
                        </div>
                        @endif
                        {{-- <h5 class="vodcaster-desi">Teacher Cooking</h5>
                        <p class="vodcaster-time">3 hours 54 minutes</p> --}}
                    </div>
                </div>
            </div>
            @endforeach
            {{-- <div class="carousel-wrapper">
                <div class="carousel-item__card">
                    <span class="version-n">Popular</span>
                    <img src="{{ asset('frontend/assets/img/vodcaster2.jpg') }}" alt="vodcaster1">
                    <div class="vodcast-his">
                        <a href="vodcast.html" class="vodcaster-name">Gordan <br> Ramsay</a>
                        <hr>
                        <h5 class="vodcaster-desi">Teacher Cooking</h5>
                        <p class="vodcaster-time">3 hours 54 minutes</p>
                    </div>
                </div>
            </div>
            <div class="carousel-wrapper">
                <div class="carousel-item__card">
                    <span class="version-n">Most Views</span>
                    <img src="{{ asset('frontend/assets/img/vodcaster3.jpg') }}" alt="vodcaster1">
                    <div class="vodcast-his">
                        <a href="vodcast.html" class="vodcaster-name">Gordan <br> Ramsay</a>
                        <hr>
                        <h5 class="vodcaster-desi">Teacher Cooking</h5>
                        <p class="vodcaster-time">3 hours 54 minutes</p>
                    </div>
                </div>
            </div>
            <div class="carousel-wrapper">
                <div class="carousel-item__card">
                    <span class="version-n">New</span>
                    <img src="{{ asset('frontend/assets/img/vodcaster4.jpg') }}" alt="vodcaster1">
                    <div class="vodcast-his">
                        <a href="vodcast.html" class="vodcaster-name">Gordan <br> Ramsay</a>
                        <hr>
                        <h5 class="vodcaster-desi">Teacher Cooking</h5>
                        <p class="vodcaster-time">3 hours 54 minutes</p>
                    </div>
                </div>
            </div>
            <div class="carousel-wrapper">
                <div class="carousel-item__card">
                    <span class="version-n">New</span>
                    <img src="{{ asset('frontend/assets/img/vodcaster1.jpg') }}" alt="vodcaster1">
                    <div class="vodcast-his">
                        <a href="vodcast.html" class="vodcaster-name">Gordan <br> Ramsay</a>
                        <hr>
                        <h5 class="vodcaster-desi">Teacher Cooking</h5>
                        <p class="vodcaster-time">3 hours 54 minutes</p>
                    </div>
                </div>
            </div>
            <div class="carousel-wrapper">
                <div class="carousel-item__card">
                    <span class="version-n">Most Views</span>
                    <img src="{{ asset('frontend/assets/img/vodcaster2.jpg') }}" alt="vodcaster1">
                    <div class="vodcast-his">
                        <a href="vodcast.html" class="vodcaster-name">Gordan <br> Ramsay</a>
                        <hr>
                        <h5 class="vodcaster-desi">Teacher Cooking</h5>
                        <p class="vodcaster-time">3 hours 54 minutes</p>
                    </div>
                </div>
            </div>
            <div class="carousel-wrapper">
                <div class="carousel-item__card">
                    <span class="version-n">New</span>
                    <img src="{{ asset('frontend/assets/img/vodcaster4.jpg') }}" alt="vodcaster1">
                    <div class="vodcast-his">
                        <a href="vodcast.html" class="vodcaster-name">Gordan <br> Ramsay</a>
                        <hr>
                        <h5 class="vodcaster-desi">Teacher Cooking</h5>
                        <p class="vodcaster-time">3 hours 54 minutes</p>
                    </div>
                </div>
            </div> --}}

        </div>
    </div>
</section>
