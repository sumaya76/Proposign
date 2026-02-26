@extends('frontend.layouts.app')

@section('title', 'Plan & Pricing')
@section('css')
    <style>
        .no-arrow::after {
            content: none;
        }
    </style>
@endsection
@section('content')
    @if (getPagesSlugToSection('pricing', 'section_one', 'pricing_banner_image'))
        <section class="page-title"
            data-background="{{ asset(getPagesSlugToSection('pricing', 'section_one', 'pricing_banner_image')->value) }}">
            <div class="container">
                <div class="title-outer">
                    <h1 class="title">Plan & Pricing</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li>Plan & Pricing</li>
                    </ul>
                </div>
            </div>
        </section>
    @endif


    <!-- Priceing Section -->
    @include('common.sections.pricing')

    <!-- Slider Section -->
    @if (getPagesSlugToSection('contact', 'google_location', 'google_location'))
        <section class="contact-section pb-50">
            <div class="container">
                <div class="outer-box">
                    <div class="sec-title">
                        <span class="sub-title">GET IN TOUCH</span>
                        <h2>Let's work together</h2>
                    </div>
                    @include('frontend.common.contact')
                    <figure class="image"><img src="{{ asset('frontend') }}/assets-new/img/home_1_contact_1705210297.png"
                            alt=""></figure>
                </div>
            </div>
            <div class="col-md-12 pt-50">
                <iframe src="{!! strip_tags(getPagesSlugToSection('contact', 'google_location', 'google_location')->value) !!}" width="100%" height="400" style="border:0;" allowfullscreen=""
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
    </script>
    @include('common.common.pricing')
@endsection
