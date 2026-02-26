<div class="container mb-5">
    <div class="tab-class text-center pricing">
        <div class="d-block mb-3">
            <ul class="nav nav-pills d-inline-flex justify-content-center bg-primary-gradient rounded-pill">
                <li class="nav-item">
                    <button class="py-1 px-2 position-relative nav-link2 @if (getSetting('currency')->value == '$') active @endif" data-value="$">$</button>
                </li>
                <li class="nav-item">
                    <button class="py-1 px-2 position-relative nav-link2 @if (getSetting('currency')->value == '£') active @endif" data-value="£">£</button>
                </li>
                <li class="nav-item">
                    <button class="py-1 px-2 position-relative nav-link2 @if (getSetting('currency')->value == '€') active @endif" data-value="€">€</button>
                </li>
            </ul>
        </div>
        <ul class="nav nav-pills d-inline-flex justify-content-center bg-primary-gradient rounded-pill mb-5">
            <li class="nav-item">
                <button class="position-relative nav-link active" data-bs-toggle="pill" href="#tab-1">Monthly</button>
            </li>
            <li class="nav-item">
                <button class="position-relative nav-link" data-bs-toggle="pill" href="#tab-2">
                    Yearly <span class="save-abs">Save Upto 40%</span>
                </button>
            </li>
        </ul>
        <div class="tab-content text-start">
            @if (plans()->where('validation', 1))
                <div id="tab-1" class="tab-pane show p-0 active">
                    <div class="row g-4 g-lg-0">
                        @foreach (plans()->where('validation', 1) as $plan)
                        <div class="col-lg-4 @if ($plan->featured == 1) featured @endif">
                            <div class="pricing-item pricing-item-{{ $plan->id }} d-flex flex-column h-100">
                                <h3>{{ $plan->title }}</h3>
                                @if (getSetting('currency_position')->value == 'left')
                                <h4><sup class="currency">{{ getSetting('currency')->value }}</sup><small class="price">{{ $plan->price }}</small><span> / Per Month</span></h4>
                                @else
                                <h4><small class="price">{{ $plan->price }}</small><sup class="currency">{{ getSetting('currency')->value }}</sup><span> / Per Month</span></h4>
                                @endif
                                @if ($plan->description != null)
                                <p>{{ $plan->description }}</p>
                                @endif
                                <ul class="py-2">
                                    @foreach ($plan->items as $item)
                                        @if ($item->status == 1)
                                            <li class="py-0 mb-2 plan-item-{{ $item->id }}">
                                                <i class="fas fa-check pe-2"></i>
                                                <span>{{ $item->title }}@if ($item->sub_title != null)<storng class="new-sub-title">{{ $item->sub_title }}</storng>@endif</span>
                                            </li>
                                        @else
                                            <li class="py-0 mb-2 plan-item-{{ $item->id }} na">
                                                <i class="fas fa-times pe-2"></i>
                                                <span>{{ $item->title }}@if ($item->sub_title != null)<storng class="new-sub-title">{{ $item->sub_title }}</storng>@endif</span>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                                <div class="text-center mt-auto">
                                    <button class="theme-btn btn-style-three" onclick="purchase(this)" data-plan="{{ $plan->id }}" data-price="{{ $plan->price }}" data-currency="{{ getSetting('currency')->value }}">Buy Now</button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endif
            @if (plans()->where('validation', 2))
                <div id="tab-2" class="tab-pane p-0">
                    <div class="row g-4 g-lg-0">
                        @foreach (plans()->where('validation', 2) as $plan)
                        <div class="col-lg-4 @if ($plan->featured == 1) featured @endif">
                            <div class="pricing-item pricing-item-{{ $plan->id }} d-flex flex-column h-100">
                                <h3>{{ $plan->title }}</h3>
                                @if (getSetting('currency_position')->value == 'left')
                                <h4><sup class="currency">{{ getSetting('currency')->value }}</sup><small class="price">{{ $plan->price }}</small><span> / Per Year</span></h4>
                                @else
                                <h4><small class="price">{{ $plan->price }}</small><sup class="currency">{{ getSetting('currency')->value }}</sup><span> / Per Year</span></h4>
                                @endif
                                @if ($plan->description != null)
                                <p>{{ $plan->description }}</p>
                                @endif
                                <ul class="py-2">
                                    @foreach ($plan->items as $item)
                                        @if ($item->status == 1)
                                            <li class="py-0 mb-2 plan-item-{{ $item->id }}">
                                                <i class="fas fa-check pe-2"></i>
                                                <span>{{ $item->title }}@if ($item->sub_title != null)<storng class="new-sub-title">{{ $item->sub_title }}</storng>@endif</span>
                                            </li>
                                        @else
                                            <li class="py-0 mb-2 plan-item-{{ $item->id }} na">
                                                <i class="fas fa-times pe-2"></i>
                                                <span>{{ $item->title }}@if ($item->sub_title != null)<storng class="new-sub-title">{{ $item->sub_title }}</storng>@endif</span>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                                <div class="text-center mt-auto">
                                    <button class="theme-btn btn-style-three" onclick="purchase(this)" data-plan="{{ $plan->id }}" data-price="{{ $plan->price }}" data-currency="{{ getSetting('currency')->value }}">Buy Now</button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@include("common.sections.purchase-modal")

<!-- Filter Section -->
{{-- <section class="container pb-5 d-flex align-items-center justify-content-center">
    <div class="w-25">
        <select class="form-select" id="variant" aria-label="Default select example">
            <option value="1">Monthly</option>
            <option value="2">Yearly</option>
        </select>
    </div>
</section> --}}
<!-- End Filter Section -->
{{-- <section class="pricing pb-5">
    <div class="container">
        <div class="row g-4 g-lg-0" id="pricing"></div>
    </div>
</section> --}}
