@extends('frontend.layouts.app')

@section('title', 'Calendar')

@section('content')
<!-- Slider Section -->
<section class="contact-section mt-50">
    <div class="container">
        <div class="col-md-12">
            <div class="card shadow rounded-3">
                <div class="card-body p-4">
                    <!-- Calendar iframe -->
                    <iframe src="{{ strip_tags(getPagesSlugToSection('home','section_one','book_demo')->value) }}"
                            style="border: 0" width="100%" height="600" frameborder="0"></iframe>

                    <!-- Link copy + social share -->
                    <div class="d-flex flex-column flex-md-row align-items-center gap-3 w-100 mt-4">
                        <!-- Copy Link Input -->
                        <div class="copy-item d-flex align-items-center w-100">
                            <input type="text" id="calender_link2"
                                   class="form-control rounded-0 rounded-start"
                                   value="{{ route('free_consultation') }}"
                                   readonly style="flex: 1;">
                            <button class="btn btn-primary rounded-0 rounded-end px-3"
                                    onclick="copyToClipboard(this)">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>

                        <!-- Social Share -->
                        <div class="social-share d-flex align-items-center gap-2">
                            <span class="d-none d-md-inline">Share:</span>
                            <ul class="list-unstyled d-flex align-items-center gap-2 mb-0">
                                <li>
                                    <a href="javascript:void(0)" onclick="shareFacebook(this)"
                                       data-attr="{{ route('free_consultation') }}"
                                       class="btn btn-primary p-2">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" onclick="shareTwitter(this)"
                                       data-attr="{{ route('free_consultation') }}"
                                       class="btn btn-primary p-2">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" onclick="shareLinkedIn(this)"
                                       data-attr="{{ route('free_consultation') }}"
                                       class="btn btn-danger p-2">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div> <!-- /card-body -->
            </div> <!-- /card -->
        </div>
    </div>
</section>
<!-- End Slider Section -->

@endsection
@section('scripts')
@include('frontend.common.alert_js')
<script>
    var load = $('.loader-overlay');
    $(document).ready(function () {
        load.hide();
    });

</script>
@endsection
