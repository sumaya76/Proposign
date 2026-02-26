<div class="feature-box">
    @foreach($works as $index => $work)
        <div
            class="row align-items-center {{ $index % 2 == 0 ? '' : 'f-column-reverse' }}">
            @if($index % 2 == 0)
                <!-- Image on the right, text on the left -->
                <div class="col-lg-5 offset-lg-1 col-md-6 mb-4">
                    <div class="feature-box">
                        <div class="sec-title">
                            <h2>{{ $work->title }}</h2>
                        </div>
                        <h5 class="sec-sub-title">{!! $work->short_description !!}</h5>
                        <!--<div class="feature-btn mt-4">-->
                        <!--    <a href="{{ route('work.details',$work->slug) }}"-->
                        <!--        class="theme-btn btn-style-three">Read More-->
                        <!--        <span class="fa fa-long-arrow-alt-right p-1"></span>-->
                        <!--    </a>-->
                        <!--</div>-->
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
                        <!--<div class="feature-btn mt-4">-->
                        <!--    <a href="{{ route('work.details',$work->slug) }}"-->
                        <!--        class="theme-btn btn-style-three hover-purple">Read More-->
                        <!--        <span class="fa fa-long-arrow-alt-right p-1"></span>-->
                        <!--    </a>-->
                        <!--</div>-->
                    </div>
                </div>
            @endif
        </div>
    @endforeach
</div>