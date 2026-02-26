@extends('frontend.layouts.app')

@section('title', 'Contact')

@section('content')
@if (getPagesSlugToSection('contact','section_one','title'))
<section class="page-title" data-background="{{ asset(getPagesSlugToSection('contact','section_one','contact_banner_image')->value) }}">
    <div class="container">
        <div class="title-outer">
            <h1 class="title">{{ getPagesSlugToSection('contact','section_one','title')->value }}</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>{{ getPagesSlugToSection('contact','section_one','title')->value }}</li>
            </ul>
        </div>
    </div>
</section>
@endif
<!-- Slider Section -->
@if (getPagesSlugToSection('contact','google_location','google_location'))
<section class="contact-section pb-50">
    <div class="container">
        <div class="outer-box">
            <div class="sec-title">
                <span class="sub-title">GET IN TOUCH</span>
                <h2>Let's work together</h2>
            </div>
            @include('frontend.common.contact')
            <figure class="image"><img
                    src="{{ asset('frontend') }}/assets-new/img/home_1_contact_1705210297.png" alt="">
            </figure>
        </div>
    </div>
    <div class="col-md-12 pt-50">
        <iframe
            src="{!! strip_tags(getPagesSlugToSection('contact','google_location','google_location')->value) !!}"
            width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>
@endif
<!-- End Slider Section -->

{{-- Subscribe Aria --}}
{{-- @include('frontend.sections.subscribe-to') --}}

@endsection

@section('scripts')
@include('frontend.common.alert_js')
<script>
    var load = $('.loader-overlay');
    $(document).ready(function () {
        load.hide();
    });

</script>
<!-- <script>
    $(document).ready(function () {
        $('#contact-form').on('submit', function (e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('contact.store') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    alert(response.message);
                    $('#contact-form')[0].reset();
                },
                error: function (xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = "";
                        $.each(errors, function (key, value) {
                            errorMessages += value[0] + "\n";
                        });
                        alert(errorMessages);
                    } else {
                        alert(xhr.responseJSON.message);
                    }
                }
            });
        });
    });

</script> -->
@endsection
