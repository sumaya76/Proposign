<section>
    <div class="home">
        <video muted loop autoplay>
            <source src="{{ asset(getPagesSlugField('banner','video')->value) }}" type="video/mp4">
        </video>
        <div class="container">
            <div class="home-content">
                <h1 class="mb-4">{{ getPagesSlugField('banner','title')->value }}</h1>
                <a class="btn border text-white" href="{{ url(getPagesSlugField('banner','button_link')->value) }}">Watch a vodcast</a>
            </div>
        </div>
    </div>
</section>
