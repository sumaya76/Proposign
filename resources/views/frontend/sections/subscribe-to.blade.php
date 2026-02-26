<section class="subscribe">
    <div class="container">
        <div class="subscribe-form">
            <div class="section-title">
                @if (getPagesSlugField('section_eight','title') != null)
                <h2 class="font-semibold title">{{ getPagesSlugField('section_eight','title')->value }}</h2>
                @endif
                @if (getPagesSlugField('section_eight','sub_title') != null)
                <p class="mt-2 font-normal text-neutral-500">{{ getPagesSlugField('section_eight','sub_title')->value }}</p>
                @endif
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
