
<section>
    <div class="home vodcast-banner">
        <video muted loop autoplay>
            <source src="{{ asset(getPagesSlugField('banner','video')->value) }}" type="video/mp4">
        </video>
        <div class="container">
            <div class="home-content">
                <h2 class="mb-4">{{ getPagesSlugField('banner','title')->value }}</h2>
            </div>
        </div>
    </div>
    </div>
</section>
