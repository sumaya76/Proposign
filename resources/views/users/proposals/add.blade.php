@extends('users.layouts.app')

@section('title', 'Builder')
@section('css')
    <link href="{{ asset('fornts/sacramento.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/vendor/signature_pad/css/signature-pad.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/vendor/cropper/cropper.css') }}" rel="stylesheet">
    @include('users.common.datatable_style')
    <style>
        /* Base styles */
        .section-title {
            font-family: "Poppins", sans-serif;
            font-weight: bold !important;
            color: rgb(5, 3, 77);
            font-weight: 400;
            font-size: 36px;
            line-height: 1.2;
        }

        .section-description {
            font-family: "Poppins", sans-serif;
            color: rgb(5, 3, 77);
            font-weight: 400;
            font-size: 16px;
        }

        .defult-signature {
            position: absolute;
            left: 50%;
            width: 100%;
            height: 100%;
            transform: translateX(-50%);
            font-family: Sacramento, sans-serif;
            font-size: 40px;
            text-align: center;
            display: flex;
            justify-content: center;
            flex-direction: column;
            line-height: .65em;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .preview {
            overflow: hidden;
            width: 160px;
            height: 160px;
            margin: 10px;
            border: 1px solid red;
        }

        .modal-lg {
            max-width: 1000px !important;
        }

        /* Responsive Layout Styles */
        body {
            overflow: hidden;
        }

        .builder-container {
            height: calc(100vh - 100px);
            /* Account for existing navbar */
            /* overflow: hidden; */
        }

        /* Mobile Toggle Buttons */
        .mobile-toggle-btn {
            position: fixed;
            top: 15px;
            z-index: 1000;
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 12px;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .mobile-toggle-btn:hover {
            background: #0056b3;
            transform: scale(1.1);
        }


        .mobile-toggle-sidebar {
            left: 20px;
        }

        .mobile-toggle-settings {
            right: 20px;
        }

        footer.sticky-footer {
            padding: 0 0;
            flex-shrink: 0;
            display: none;
        }

        /* Hide mobile buttons on desktop */
        @media (min-width: 993px) {
            .mobile-toggle-btn {
                display: none;
            }
        }

        .sidebar-menu {
            background: white;
            height: 100%;
            overflow-y: auto;
            border-right: 1px solid #dee2e6;
            transition: all 0.3s ease;
            min-width: 250px;
        }

        .sidebar-menu.collapsed {
            margin-left: -250px;
        }

        .builder-content {
            height: 100%;
            overflow-y: auto;
            background: #f8f9fa;
            position: relative;
            flex: 1;
        }

        .settings-sidebar {
            background: white;
            height: 100%;
            overflow-y: auto;
            border-left: 1px solid #dee2e6;
            transition: all 0.3s ease;
            min-width: 250px;
        }

        .settings-sidebar.collapsed {
            margin-right: -250px;
        }

        .builder-view {
            background-color: white;
            margin: 20px auto;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        /* Builder actions toolbar */
        .builder-actions {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            border-radius: 25px;
            padding: 10px 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            display: none;
        }

        .builder-actions.mobile-show {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .builder-action-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 15px;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }

        .builder-action-btn:hover {
            background: #0056b3;
            transform: translateY(-2px);
        }

        .builder-action-btn.secondary {
            background: #6c757d;
        }

        .builder-action-btn.secondary:hover {
            background: #545b62;
        }

        /* Show builder actions on mobile */
        @media (max-width: 992px) {
            .builder-actions {
                display: flex;
            }
        }

        /* Responsive adjustments */
        @media (max-width: 1200px) {
            .builder-view {
                max-width: 100% !important;
                width: 100% !important;
                margin: 10px;
            }

            .section-title {
                font-size: 28px;
            }
        }

        @media (max-width: 992px) {

            .sidebar-menu,
            .settings-sidebar {
                position: fixed;
                z-index: 999;
                top: 0;
                height: 100vh;
                padding-top: 80px;
            }

            .sidebar-menu {
                left: 0;
            }

            .settings-sidebar {
                right: 0;
            }

            .builder-content {
                width: 100%;
                padding: 0 5px;
            }

            .builder-view {
                margin: 10px 5px;
            }

            .section-title {
                font-size: 24px;
            }

            .defult-signature {
                font-size: 32px;
            }

            .builder-actions {
                bottom: 10px;
                padding: 8px 15px;
            }

            .builder-action-btn {
                padding: 6px 10px;
                font-size: 11px;
            }

            #content nav {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .builder-view {
                margin: 5px;
            }

            .section-title {
                font-size: 20px;
            }

            .section-description {
                font-size: 14px;
            }

            .defult-signature {
                font-size: 24px;
            }

            #header {
                height: 600px !important;
            }

            .position-absolute.top-0.start-0 {
                max-width: 40% !important;
            }
        }

        @media (max-width: 576px) {
            .builder-view {
                margin: 2px;
            }

            .section-title {
                font-size: 18px;
            }

            .section-description {
                font-size: 12px;
            }

            .defult-signature {
                font-size: 20px;
            }

            #header {
                height: 400px !important;
            }

            .position-absolute.top-0.start-0 {
                max-width: 50% !important;
                margin: 10px !important;
                padding: 10px !important;
            }

            .position-absolute.bottom-0 {
                margin: 10px !important;
                font-size: 12px;
            }

            .row.m-0 {
                flex-direction: column;
            }

            .col-md-4,
            .col-md-8 {
                padding: 10px !important;
            }

            .mobile-toggle-btn {
                top: 17px;
                width: 40px;
                height: 40px;
                padding: 8px;
            }

            .builder-actions {
                bottom: 5px;
                padding: 6px 12px;
            }

            .builder-action-btn {
                padding: 4px 8px;
                font-size: 10px;
            }
        }

        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
            display: none;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Desktop - hide overlay */
        @media (min-width: 993px) {
            .sidebar-overlay {
                display: none !important;
            }
        }

        /* Enhanced PDF generation styles */
        @media screen {
            .pdf-generating * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            .pdf-generating #builder-view {
                background: white !important;
                overflow: visible !important;
                width: 100% !important;
                max-width: 210mm !important;
            }

            .pdf-generating #builder-view img {
                max-width: 100% !important;
                height: auto !important;
            }

            .pdf-generating #header {
                width: 100% !important;
                height: 296mm !important;
                min-height: 296mm !important;
                max-height: 296mm !important;
                position: relative !important;
                background-size: cover !important;
                background-repeat: no-repeat !important;
            }

            .pdf-generating .sections {
                padding: 2mm !important;
            }

            .pdf-generating .section {
                padding: 2mm !important;
            }

            .pdf-generating #auth-signature,
            .pdf-generating #witness-signature {
                padding: 2mm !important;
            }

            .pdf-generating .mobile-toggle-btn,
            .pdf-generating .builder-actions {
                display: none !important;
            }
        }

        @media print {
            body * {
                visibility: hidden;
            }

            #builder-view,
            #builder-view * {
                visibility: visible;
            }

            #builder-view button,
            #builder-view .btn,
            #builder-view .add-section-btn {
                display: none !important;
            }

            .mobile-toggle-btn,
            .builder-actions {
                display: none !important;
            }
        }
    </style>

    <script type="text/javascript">
        var _gaq = _gaq || [];
        _gaq.push(['_setAccount', 'UA-39365077-1']);
        _gaq.push(['_trackPageview']);

        (function() {
            var ga = document.createElement('script');
            ga.type = 'text/javascript';
            ga.async = true;
            ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') +
                '.google-analytics.com/ga.js';
            var s = document.getElementsByTagName('script')[0];
            s.parentNode.insertBefore(ga, s);
        })();
    </script>
@endsection

@section('content')
    <!-- Mobile Toggle Buttons -->
    <button class="mobile-toggle-btn mobile-toggle-sidebar d-lg-none" id="toggleSidebar">
        <i class="fas fa-bars"></i>
    </button>

    @can('proposal-create', 'proposal-edit')
        <button class="mobile-toggle-btn mobile-toggle-settings d-lg-none" id="toggleSettings">
            <i class="fas fa-cog"></i>
        </button>
    @endcan

    <!-- Mobile Builder Actions -->
    <div class="builder-actions d-lg-none" id="builderActions">
        <button class="builder-action-btn" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i>
            Back
        </button>
        <button class="builder-action-btn" onclick="downloadPDF()">
            <i class="fas fa-download"></i>
            PDF
        </button>
        @can('proposal-create', 'proposal-edit')
            @if ($control && !$locked)
                <button class="builder-action-btn" onclick="saveData(this)" data-id="{{ $proposal->id }}">
                    <i class="fas fa-save"></i>
                    Save
                </button>
            @endif
        @endcan
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="container-fluid builder-container">
        <div class="d-flex h-100">
            <!-- Sidebar Menu -->
            <div class="sidebar-menu" id="sidebarMenu">
                <div class="bg-white h-100">
                    <div class="p-3 border-bottom">
                        <h5 class="mb-0">Navigation</h5>
                    </div>
                    <ul class="list-group sections-menu">
                        <li class="list-group-item">Headline</li>
                    </ul>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="builder-content">
                <div class="d-flex justify-content-center p-3">
                    <div class="builder-view border" id="builder-view">
                        <div class="heading">
                            <div class="position-relative" id="header"
                                style="background: rgb(9,27,87); background: linear-gradient(180deg, rgba(9,27,87,1) 0%, rgba(83,120,239,1) 100%); height:1250px;">
                                <div class="position-absolute top-0 start-0 m-5 p-3 rounded"
                                    style="background: rgba(255, 255, 255, 0.549); max-width: 30%;">
                                    <img data-key="logo"
                                        src="{{ asset($proposal->logo != null ? $proposal->logo : getSetting('proposal-logo')->value) }}"
                                        width="100%" />
                                </div>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <h1 class="text-center text-white text-uppercase font-weight-bold pro-data"
                                        data-key="title">
                                        {{ $proposal->title }}
                                    </h1>
                                </div>
                                <div class="position-absolute bottom-0 start-0 m-5 text-left">
                                    <p class="text-white text-uppercase font-weight-bold pro-data m-0">To</p>
                                    <p class="text-white pro-data" data-key="name">
                                        {{ trim(optional($proposal->client)->first_name . ' ' . optional($proposal->client)->last_name) }}</p>
                                </div>
                                <div class="position-absolute bottom-0 end-0 m-5 text-left">
                                    <p class="text-white text-uppercase font-weight-bold pro-data m-0">Contract</p>
                                    <p class="text-white pro-data" data-key="email">{{ optional($proposal->client)->email }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="sections text-center">
                            @if ($proposal->sections->count() > 0)
                                @foreach ($proposal->sections as $section)
                                    <div class="section position-relative pb-4" id="section-{{ $section->id }}"
                                        data-id="{{ $section->id }}">
                                        <div class="row m-0">
                                            <div class="col-md-4 p-3">
                                                <p class="m-0 text-start text-capitalize section-title fs-3"
                                                    data-key="title">
                                                    {{ $section->title }}</p>
                                                @if ($section->sub_title != null)
                                                    <p class="m-0 text-start fs-6" data-key="sub_title">
                                                        {{ $section->sub_title }}</p>
                                                @endif
                                            </div>
                                            <div class="col-md-8 p-3 text-start section-description" data-key="description">
                                                {!! $section->description !!}</div>
                                        </div>
                                        {{-- @can('proposal-create', 'proposal-edit') --}}
                                            @if ($control)
                                                <div class="add-section-btn position-absolute bottom-0 end-0 btn-group"
                                                    role="group" aria-label="Basic example">
                                                    <button type="button" class="btn btn-sm btn-primary"
                                                        onclick="addSection(this)" data-id="{{ $section->id }}"
                                                        data-pro-id="{{ $proposal->id }}">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-primary"
                                                        onclick="editSection(this)" data-id="{{ $section->id }}">
                                                        <i class="fas fa-pen"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-primary"
                                                        onclick="deleteSection(this)" data-id="{{ $section->id }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            @endif
                                        {{-- @endcan --}}
                                    </div>
                                @endforeach
                            @else
                                <div class="p-3">
                                    <button type="button" class="btn btn-sm btn-primary" onclick="addSection(this)"
                                        data-id="" data-pro-id="{{ $proposal->id }}">
                                        <i class="fas fa-plus"></i> Add New Section
                                    </button>
                                </div>
                            @endif
                        </div>
                        <hr class="m-0">
                        {{-- Admin and Client Signatures --}}
                        <div class="m-3 d-flex justify-content-between flex-wrap" id="auth-signature">
                            @foreach ($proposal->signatures->where('type', 1) as $signature)
                                <div class="signature-container mb-3">
                                    <div class="position-relative signature-view d-flex justify-content-center align-items-center"
                                        data-control="{{ Auth()->user()->id == $signature->user_id ? 'true' : 'false' }}"
                                        style="height: 80px; min-width: 200px;">
                                        @if ($signature->image != null)
                                            <img class="h-75" src="{{ asset($signature->image) }}"
                                                alt="{{ $signature->title }}">
                                        @elseif ($signature->title != null)
                                            <span class="defult-signature">{{ $signature->title }}</span>
                                        @else
                                            @if (Auth()->user()->id == $signature->user_id)
                                                <button class="btn btn-sm btn-primary" onclick="updateSignature(this)"
                                                    data-id="{{ $signature->id }}" data-type="1">Create
                                                    Signature</button>
                                            @else
                                                <button class="btn btn-sm btn-outline-primary disabled">He didn't
                                                    give</button>
                                            @endif
                                        @endif
                                        @if (Auth()->user()->id == $signature->user_id)
                                            @if ($signature->image != null || $signature->title != null)
                                                <button type="button"
                                                    class="signature-edit btn btn-sm btn-secondary position-absolute bottom-0 end-0"
                                                    onclick="updateSignature(this)" data-id="{{ $signature->id }}"
                                                    data-type="1"><i class="fas fa-pen"></i></button>
                                            @endif
                                        @endif
                                    </div>
                                    <hr class="m-0">
                                    <div class="fs-6 section-title p-3">
                                        @if ($signature->user_id == $proposal->user_id)
                                            <strong>Authorised by : </strong>
                                        @elseif ($signature->user_id == $proposal->client_id)
                                            <strong>Client by : </strong>
                                        @else
                                            <strong>Witness by : </strong>
                                        @endif
                                        <small>{{ optional($signature->user)->full_name ?? '' }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        {{-- Witness Signatures --}}
                        @if ($proposal->signatures->where('type', 2)->count() > 0)
                            <fieldset class="border-top rounded p-3">
                                <legend class="border rounded w-auto px-3 fs-5 float-none">Witness Signatures</legend>
                                <div class="row" id="witness-signature">
                                    @foreach ($proposal->signatures->where('type', 2) as $signature)
                                        <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                                            <div class="position-relative signature-view d-flex justify-content-center align-items-center"
                                                data-control="{{ Auth()->user()->id == $signature->user_id ? 'true' : 'false' }}"
                                                style="height: 80px;">
                                                @if ($signature->image != null)
                                                    <img class="h-75" src="{{ asset($signature->image) }}"
                                                        alt="{{ $signature->title }}">
                                                @elseif ($signature->title != null)
                                                    <span class="defult-signature">{{ $signature->title }}</span>
                                                @else
                                                    @if (Auth()->user()->id == $signature->user_id)
                                                        <button class="btn btn-sm btn-primary"
                                                            onclick="updateSignature(this)"
                                                            data-id="{{ $signature->id }}" data-type="2">Create
                                                            Signature</button>
                                                    @else
                                                        <button class="btn btn-sm btn-outline-primary disabled">He didn't
                                                            give</button>
                                                    @endif
                                                @endif
                                                @if (Auth()->user()->id == $signature->user_id)
                                                    @if ($signature->image != null || $signature->title != null)
                                                        <button type="button"
                                                            class="signature-edit btn btn-sm btn-secondary position-absolute bottom-0 end-0"
                                                            onclick="updateSignature(this)"
                                                            data-id="{{ $signature->id }}" data-type="2"><i
                                                                class="fas fa-pen"></i></button>
                                                    @endif
                                                @endif
                                            </div>
                                            <hr class="m-0">
                                            <div class="fs-6 section-title p-3">
                                                <strong>Witness by : </strong>
                                                <small>{{ optional($signature->user)->full_name ?? '' }}</small>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endif
                    </div>
                </div>

                <div id="summery">

                </div>
            </div>

            <!-- Settings Menu -->
            @can('proposal-create', 'proposal-edit')
                <div class="settings-sidebar" id="settingsMenu">
                    <div class="bg-white h-100">
                        <div class="p-3 border-bottom">
                            <h5 class="mb-0">Settings</h5>
                        </div>
                        <ul class="list-group">
                            <li class="list-group-item text-center text-primary"><strong>Proposal Settings</strong>
                                @if ($proposal->client_id == (int) getSetting('demo_client')->value)
                                    <div class="alert alert-warning alert-sm m-0 py-1 fs-6" role="alert">Some features will
                                        be
                                        enabled when you set up the client.</div>
                                @endif
                            </li>
                                @if ($control)
                                    @if (!$locked)
                                        <li class="p-0 m-0 list-group-item form-group">
                                            <input type="file" name="logo" onchange="fileProposalsCrop(this)"
                                                data-size="300x150" data-ratio="16x8" id="logo_image"
                                                class="proposal-image pt-1 form-control d-none" accept="image/*">
                                            <label class="btn btn-outline-light text-secondary m-0 w-100 rounded-0 text-left"
                                                for="logo_image">
                                                <i class="fas fa-image pr-2"></i>Logo Change
                                            </label>
                                        </li>
                                        <li class="p-0 m-0 list-group-item form-group">
                                            <input type="file" name="cover" onchange="fileProposalsCrop(this)"
                                                data-size="900x1250" data-ratio="9/12.5" id="cover_image"
                                                class="proposal-image pt-1 form-control d-none" accept="image/*">
                                            <label class="btn btn-outline-light text-secondary m-0 w-100 rounded-0 text-left"
                                                for="cover_image">
                                                <i class="fas fa-image pr-2"></i>Cover Change
                                            </label>
                                        </li>
                                        <li class="p-0 m-0 list-group-item">
                                            <button class="btn btn-outline-light text-secondary m-0 w-100 rounded-0 text-left"
                                                type="button" data-toggle="modal" data-target="#clientSetupModal"><i
                                                    class="fas fa-solid fa-rotate pr-2"></i>Change Client</button>
                                        </li>
                                        <li class="p-0 m-0 list-group-item">
                                            <button class="btn btn-outline-light text-secondary m-0 w-100 rounded-0 text-left"
                                                type="submit" onclick="saveData(this)" data-id="{{ $proposal->id }}"><i
                                                    class="fas fa-save pr-2"></i>Save</button>
                                        </li>
                                        @if ($proposal->client_id != (int) getSetting('demo_client')->value)
                                            <li class="p-0 m-0 list-group-item">
                                                <button
                                                    class="btn btn-outline-light text-secondary m-0 w-100 rounded-0 text-left"
                                                    type="submit" onclick="sendData(this)" data-id="{{ $proposal->id }}"><i
                                                        class="fas fa-solid fa-envelope pr-2"></i>Send</button>
                                            </li>
                                        @else
                                            <li class="p-0 m-0 list-group-item">
                                                <button
                                                    class="btn btn-outline-light text-secondary m-0 w-100 rounded-0 text-left"
                                                    type="submit" disabled><i
                                                        class="fas fa-solid fa-envelope pr-2"></i>Send</button>
                                            </li>
                                        @endif
                                        <li class="p-0 m-0 list-group-item">
                                            <button class="btn btn-outline-light text-secondary m-0 w-100 rounded-0 text-left"
                                                type="submit" onclick="reviewSetup(this)" data-id="{{ $proposal->id }}"><i
                                                    class="fa-solid fa-star-sharp pr-2"></i>Review</button>
                                        </li>
                                        <li class="p-0 m-0 list-group-item">
                                            <button class="btn btn-outline-light text-secondary m-0 w-100 rounded-0 text-left"
                                                type="button" onclick="witnessSetup(this)" data-id="{{ $proposal->id }}"><i
                                                    class="fa-solid fa-graduation-cap pr-2"></i>Witness</button>
                                        </li>
                                    @endif
                                @endif
                            <li class="p-0 m-0 list-group-item">
                                <button class="btn btn-outline-light text-secondary m-0 w-100 rounded-0 text-left"
                                    type="submit" onclick="saveAsTemp(this)" data-id="{{ $proposal->id }}"><i
                                        class="fas fa-table-list pr-2"></i>Save as template</button>
                            </li>
                            @if (!$locked)
                                <li class="p-0 m-0 list-group-item">
                                    <button class="btn btn-outline-light text-secondary m-0 w-100 rounded-0 text-left"
                                        type="submit" onclick="aiContentGenerate(this)" data-id="{{ $proposal->id }}"><i
                                            class="fa-solid fa-robot pr-2"></i>Create AI Proposal</button>
                                </li>
                            @endif

                            <li class="p-0 m-0 list-group-item">
                                <a href="#">
                                    <button class="btn btn-outline-light text-secondary m-0 w-100 rounded-0 text-left"
                                        type="submit"><i class="fa-solid fa-robot pr-2"></i>Proposal Summery</button>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            @endcan
        </div>
    </div>

    @include('users.proposals.add-section-modal')
    @include('users.proposals.modals.review-setup-modal')
    @include('users.proposals.modals.client-setup-modal')
    @include('users.proposals.modals.section-comment-modal')
    @include('users.proposals.modals.section-creator-comment-modal')
    @include('users.proposals.modals.witness-setup-modal')
    @include('users.proposals.add-signature-modal')
    @include('users.proposals.cropper-proposal-model')
    @include('users.proposals.save-temp-modal')
    @include('users.proposals.ai-generate')
    @include('users.proposals.ai-generate-pdf')

    <form id="proposal-form" method="POST" action="{{ route('users.proposal.update') }}"
        enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $proposal->id }}" />
        <input type="hidden" class="form-control" name="cover" value="" />
        <input type="hidden" class="form-control" name="logo" value="" />
    </form>
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('admin/vendor/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('admin/vendor/signature_pad/js/signature_pad.js') }}"></script>
    <script src="{{ asset('admin/vendor/cropper/cropper.js') }}"></script>
    @include('users.common.alert_js')

    <script>
        // Responsive sidebar toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const toggleSidebar = document.getElementById('toggleSidebar');
            const toggleSettings = document.getElementById('toggleSettings');
            const sidebarMenu = document.getElementById('sidebarMenu');
            const settingsMenu = document.getElementById('settingsMenu');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            // Toggle sidebar menu
            if (toggleSidebar) {
                toggleSidebar.addEventListener('click', function(e) {
                    e.preventDefault();
                    sidebarMenu.classList.toggle('collapsed');
                    if (window.innerWidth <= 992) {
                        sidebarOverlay.classList.toggle('active');
                    }
                });
            }

            // Toggle settings menu
            if (toggleSettings) {
                toggleSettings.addEventListener('click', function(e) {
                    e.preventDefault();
                    settingsMenu.classList.toggle('collapsed');
                    if (window.innerWidth <= 992) {
                        sidebarOverlay.classList.toggle('active');
                    }
                });
            }

            // Close sidebar when clicking overlay
            sidebarOverlay.addEventListener('click', function() {
                sidebarMenu.classList.add('collapsed');
                settingsMenu.classList.add('collapsed');
                sidebarOverlay.classList.remove('active');
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 992) {
                    sidebarMenu.classList.remove('collapsed');
                    settingsMenu.classList.remove('collapsed');
                    sidebarOverlay.classList.remove('active');
                } else {
                    sidebarMenu.classList.add('collapsed');
                    settingsMenu.classList.add('collapsed');
                }
            });

            // Navigation menu item click handler
            document.addEventListener('click', function(e) {
                if (e.target.closest('.sections-menu a')) {
                    // Close sidebars on mobile when clicking navigation
                    if (window.innerWidth <= 992) {
                        sidebarMenu.classList.add('collapsed');
                        settingsMenu.classList.add('collapsed');
                        sidebarOverlay.classList.remove('active');
                    }
                }
            });

            // Initialize sidebar state based on screen size
            if (window.innerWidth <= 992) {
                sidebarMenu.classList.add('collapsed');
                settingsMenu.classList.add('collapsed');
            }
        });

        // PDF Download function
        function downloadPDF() {
            const element = document.getElementById('builder-view');
            const opt = {
                margin: 0.5,
                filename: '{{ $proposal->title ?? 'proposal' }}.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    allowTaint: true
                },
                jsPDF: {
                    unit: 'in',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };

            // Add PDF generating class
            document.body.classList.add('pdf-generating');

            html2pdf().set(opt).from(element).save().then(function() {
                // Remove PDF generating class
                document.body.classList.remove('pdf-generating');
            }).catch(function(error) {
                console.error('PDF generation failed:', error);
                document.body.classList.remove('pdf-generating');
                alert('PDF generation failed. Please try again.');
            });
        }

        CKEDITOR.replace('editor');
        $('.builder').ready(function() {
            $("#preloader").fadeIn(0);
        });

        function loadData() {
            console.log("----- Load Proposal Data -----");
            $.ajax({
                url: "{{ route('users.proposal.load', $proposal->slug) }}",
                method: "get",
                dataType: 'json',
                success: function(data) {
                    clientInfoHtml(data.client);
                    sectionsHtml(data.sections);
                    builderInit(data);
                },
                error: function(xhr, status, error) {
                    console.error('Failed to load proposal data:', error);
                    $("#preloader").fadeOut(0);
                }
            });
        }
        loadData();

        function clientInfoHtml(client) {
            if (!client) {
                $('.client-info').html('');
                return;
            }
            var html = "";
            html += "<span><strong>Client Name : </strong></span>" + (client.first_name || '') + " " + (client.last_name || '') + "<br>";
            html += "<span><strong>Email : </strong></span>" + (client.email || '');
            $('.client-info').html(html);
        }

        function sectionsHtml(sections) {
            $('.sections-menu').html('');
            $('.sections-menu').append('<a href="#header" class="list-group-item list-group-item-action p-2">Heading</a>');
            sections.forEach(section => {
                $('.sections-menu').append('<a href="#section-' + section.id +
                    '" class="list-group-item list-group-item-action p-2">' + section.title + '</a>');
            });
            $('.sections-menu').append(
                '<a href="#auth-signature" class="list-group-item list-group-item-action p-2">Authorise Signature</a>');
            $('.sections-menu').append(
                '<a href="#witness-signature" class="list-group-item list-group-item-action p-2">Witness Signature</a>');
        }

        function builderInit(data) {
            addHeading(data);
            addSections(data);
            addSignature(data);
            $("#preloader").fadeOut(0);
        }

        function addHeading(data) {
            if (data.cover != null) {
                var coverUrl = '{{ asset('') }}' + data.cover;
                var bgCss = {
                    "background-image": 'url(' + coverUrl + ')',
                    "background-size": 'cover',
                    "background-position": 'center',
                    "height": '1250px'
                };
            } else {
                var bgCss = {
                    "background": "rgb(9,27,87)",
                    "background": "linear-gradient(180deg, rgba(9,27,87,1) 0%, rgba(83,120,239,1) 100%)",
                    "height": '1250px'
                };
            }
            if (data.logo != null) {
                var logoUrl = '{{ asset('') }}' + data.logo;
            } else {
                var logoUrl = "{{ asset(getSetting('proposal-logo')->value) }}";
            }

            var html = '';
            html += '<div class="position-relative" id="header">';
            html +=
                '<div class="position-absolute top-0 start-0 m-5 p-3 rounded" id="logo_preview" style="background: rgba(255, 255, 255, 0.549); width: 300px;" ><img data-key="logo" src="' +
                logoUrl + '" width="100%" /></div>';
            @can('proposal-create', 'proposal-edit')
                html +=
                    '<div class="position-absolute top-50 start-50 translate-middle"><h1 class="text-center text-white text-uppercase font-weight-bold pro-data" data-key="title" contenteditable="true">' +
                    data.title + '</h1></div>';
            @endcan
            @cannot('proposal-create', 'proposal-edit')
                html +=
                    '<div class="position-absolute top-50 start-50 translate-middle"><h1 class="text-center text-white text-uppercase font-weight-bold pro-data" data-key="title" >' +
                    data.title + '</h1></div>';
            @endcannot
            var clientName = '';
            var clientEmail = '';
            if (data.client) {
                clientName = (data.client.first_name || '') + ' ' + (data.client.last_name || '');
                clientEmail = data.client.email || '';
            }
            html += '<div class="position-absolute bottom-0 start-0 m-5 text-left' +
                '>' +
                '<p class="text-white text-uppercase font-weight-bold pro-data m-0">To</p>' +
                '<p class="text-white pro-data" data-key="name">' + clientName +
                '</p>' +
                '</div>';
            html += '<div class="position-absolute bottom-0 end-0 m-5 text-left">' +
                '<p class="text-white text-uppercase font-weight-bold pro-data m-0">Contract</p>' +
                '<p class="text-white pro-data" data-key="email">' + clientEmail + '</p>' +
                '</div>';
            html += '</div>';
            $('.heading').html(html).find('#header').css(bgCss);
        }

        function addSections(data) {
            console.log("Data", data);
            if (data.sections.length > 0) {
                $('.sections').html("");
                var html = '';
                data.sections.forEach((section, index) => {
                    htmlJoin = '';
                    if (section.sub_title != null) {
                        var subTitle = section.sub_title;
                    } else {
                        var subTitle = '';
                    }
                    htmlJoin += '<div class="section position-relative pb-4" id="section-' + section.id +
                        '" data-id="' + section.id + '" >' +
                        '<div class="row m-0">' +
                        '    <div class="col-md-4 p-3">' +
                        '        <p class="m-0 text-start text-capitalize section-title fs-3" data-key="title">' +
                        section.title + '</p>' +
                        '        <p class="m-0 text-start fs-6" data-key="sub_title">' + subTitle +
                        '</p>' +
                        '    </div>' +
                        '    <div class="col-md-8 p-3 text-start section-description"  data-key="description">' +
                        section.description + '</div>' +
                        '</div>';
                    @can('proposal-create', 'proposal-edit')
                        var statusZeroCount = section.section_comments.length;
                        if (statusZeroCount > 99) {
                            statusZeroCount = '99+';
                        }
                        if ({{ json_encode($control) }} && data.status != 2) {
                            htmlJoin +=
                                '<div class="add-section-btn position-absolute bottom-0 end-0 btn-group" role="group" aria-label="Basic example">' +
                                '   <button type="button" class="btn btn-sm btn-primary" onclick="addSection(this)" data-id="' +
                                section.id + '"><i class="fas fa-plus"></i></button>' +
                                '   <button type="button" class="btn btn-sm btn-primary" onclick="editSection(this)" data-id="' +
                                section.id + '"><i class="fas fa-pen"></i></button>' +
                                '   <button type="button" class="btn btn-sm btn-primary" onclick="deleteSection(this)" data-id="' +
                                section.id + '"><i class="fas fa-trash"></i></button>' +
                                '   <button type="button" class="btn btn-sm btn-primary position-relative" onclick="creatorReview(this)" data-id="' +
                                section.id + '">' +
                                '       <i class="fa-solid fa-messages"></i>' +
                                '       <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">' +
                                statusZeroCount + '</span>' +
                                '   </button>' +
                                '</div>';
                        } else {
                            if (data.is_reviewer) {
                                htmlJoin +=
                                    '<div class="add-section-btn position-absolute bottom-0 end-0 btn-group" role="group" aria-label="Basic example">' +
                                    '    <button type="button" class="btn btn-sm btn-primary" onclick="reviewerComment(this)" data-id="' +
                                    section.id + '"><i class="fa-solid fa-comment"></i>' +
                                    '       <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">' +
                                    statusZeroCount + '</span>' +
                                    '   </button>' +
                                    '</div>';
                            }
                        }
                    @endcan
                    htmlJoin += '</div>';
                    html += htmlJoin;
                });
                $('.sections').append(html);
                initSection(data);
            } else {
                $('.sections').html("");
                var html = '';
                html += '<div class="p-3">' +
                    '<button type="button" class="btn btn-sm btn-primary" onclick="addSection(this)" data-id="" data-pro-id="' +
                    data.id + '"><i class="fas fa-plus"></i> Add New Section </button>' +
                    '</div>';
                $('.sections').append(html);
            }
        }

        function addSignature(data) {
            var authSignature = $("#auth-signature").html('');
            var witnessSignature = $("#witness-signature").html('');
            var thisUserId = parseInt('{{ Auth()->user()->id }}', 10);
            var isClient = thisUserId === data.client_id ? true : false;
            var witnessSignatureDone = true;
            data.signatures.forEach((signature, index) => {
                if (signature.type === 2) {
                    if (signature.image == null && signature.title == null) {
                        witnessSignatureDone = false;
                    }
                }
            });
            data.signatures.forEach((signature, index) => {
                if (signature.type === 1) {
                    var thisUserId = parseInt('{{ Auth()->user()->id }}', 10);
                    var a = thisUserId === signature.user_id ? true : false;
                    var sigImage = '{{ asset('') }}' + signature.image;
                    var authSigHtml = "";
                    var demoClient = parseInt("{{ getSetting('demo_client')->value }}", 10) === data.client_id;
                    if (!a && demoClient) {
                        authSigHtml += '<div class="w-25 d-flex justify-content-center align-items-center">';
                        authSigHtml +=
                            '    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#clientSetupModal">Update Client</button>';
                        authSigHtml += '</div>';
                    } else {
                        console.log("Witness Signaturew "+index+" : ", witnessSignatureDone+" is client : "+isClient+" Auth : "+a);
                        authSigHtml += '<div class="signature-container mb-3">';
                        authSigHtml +=
                            '    <div class="position-relative signature-view d-flex justify-content-center align-items-center"  data-control="' +
                            a + '" style="height: 80px; min-width: 200px;">';
                        if (signature.image != null) {
                            authSigHtml += '        <img class="h-75" src="' + sigImage + '">';
                        } else if (signature.title != null) {
                            authSigHtml += '        <span class="defult-signature">' + signature.title + '</span>';
                        } else {
                            if (a) {
                                if(isClient){
                                    if(witnessSignatureDone == true){
                                        authSigHtml +=
                                            '<button class="btn btn-sm btn-primary" onclick="updateSignature(this)" data-id="' +
                                            signature.id + '" data-type="1">Create Signature</button>';
                                    }else{
                                        authSigHtml +=
                                            '<button class="btn btn-sm btn-outline-primary disabled">Witness signature is pending</button>';
                                    }
                                }else{
                                    authSigHtml +=
                                        '        <button class="btn btn-sm btn-primary" onclick="updateSignature(this)" data-id="' +
                                        signature.id + '" data-type="1">Create Signature</button>';
                                }
                            } else {
                                authSigHtml +=
                                    '        <button class="btn btn-sm btn-outline-primary disabled">Signature pending</button>';
                            }
                        }
                        // if (a) {
                        //     if (signature.image == null && signature.title == null) {
                        //         authSigHtml +=
                        //             '        <button type="button" class="signature-edit btn btn-sm btn-secondary position-absolute bottom-0 end-0" onclick="updateSignature(this)" data-id="' +
                        //             signature.id + '" data-type="1"><i class="fas fa-pen"></i></button>';
                        //     }
                        // }
                        authSigHtml += '    </div>';
                        authSigHtml += '    <hr class="m-0">';
                        authSigHtml += '    <div class="fs-6 section-title p-3">';
                        if (signature.user_id === data.user_id) {
                            authSigHtml += '        <strong>Authorised by : </strong>';
                        } else if (signature.user_id === data.client_id) {
                            authSigHtml += '        <strong>Client by : </strong>';
                        } else {
                            authSigHtml += '        <strong>Witness by : </strong>';
                        }
                        authSigHtml += '        <small>' + signature.user.full_name + '</small>';
                        authSigHtml += '    </div>';
                        authSigHtml += '</div>';
                    }
                    authSignature.append(authSigHtml);
                } else {
                    var thisUserId = parseInt('{{ Auth()->user()->id }}', 10);
                    var a = thisUserId === signature.user_id ? true : false;
                    var sigImage = '{{ asset('') }}' + signature.image;
                    var witnessSigHtml = "";

                    witnessSigHtml += '<div class="col-lg-4 col-md-6 col-sm-12 mb-3">';
                    witnessSigHtml +=
                        '    <div class="position-relative signature-view d-flex justify-content-center align-items-center"  data-control="' +
                        a + '" style="height: 80px;">';
                    if (signature.image != null) {
                        witnessSigHtml += '        <img class="h-75" src="' + sigImage + '">';
                    } else if (signature.title != null) {
                        witnessSigHtml += '        <span class="defult-signature">' + signature.title + '</span>';
                    } else {
                        if (a) {
                            witnessSigHtml +=
                                '        <button class="btn btn-sm btn-primary" onclick="updateSignature(this)" data-id="' +
                                signature.id + '" data-type="2">Create Signature</button>';
                        } else {
                            witnessSigHtml +=
                                '        <button class="btn btn-sm btn-outline-primary disabled">Signature pending</button>';
                        }
                    }
                    // if (a) {
                    //     if (signature.image == null && signature.title == null) {
                    //         witnessSigHtml +=
                    //             '        <button type="button" class="signature-edit btn btn-sm btn-secondary position-absolute bottom-0 end-0" onclick="updateSignature(this)" data-id="' +
                    //             signature.id + '" data-type="2"><i class="fas fa-pen"></i></button>';
                    //     }
                    // }
                    witnessSigHtml += '    </div>';
                    witnessSigHtml += '    <hr class="m-0">';
                    witnessSigHtml += '    <div class="fs-6 section-title p-3">';
                    witnessSigHtml += '        <strong>Witness by : </strong>';
                    witnessSigHtml += '        <small>' + signature.user.full_name + '</small>';
                    witnessSigHtml += '    </div>';
                    witnessSigHtml += '</div>';
                    witnessSignature.append(witnessSigHtml);
                }
            });
        }

        function saveData(save) {
            $("#preloader").fadeIn(0);
            var proData = {};
            proData["_token"] = "{{ csrf_token() }}";
            proData["id"] = $(save).attr('data-id');
            $(document).find('.pro-data').each(function() {
                proData[$(this).attr('data-key')] = $(this).text();
            });
            console.log(proData);
            $.ajax({
                url: "{{ route('users.proposal.update') }}",
                method: "POST",
                data: proData,
                dataType: 'json',
                success: function(data) {
                    $("#preloader").fadeOut(0);
                    if (data.status == 'success') {
                        Swal.fire({
                            title: 'Success',
                            text: data.message,
                            icon: 'success',
                            showConfirmButton: false,
                            timerProgressBar: true,
                            timer: 1500
                        }).then((_) => {
                            window.location.href = "{{ route('users.proposal.show', ':slug') }}"
                                .replace(':slug', data.data.slug);
                        });
                    } else {
                        Swal.fire({
                            title: 'Failed',
                            text: data.message,
                            icon: 'error',
                            showConfirmButton: false,
                            timerProgressBar: true,
                            timer: 1500
                        }).then((_) => {
                            window.location.href = "{{ route('users.proposal.show', ':slug') }}"
                                .replace(':slug', data.data.slug);
                        });
                    }
                    console.log(data);
                },
                error: function(xhr, status, error) {
                    $("#preloader").fadeOut(0);
                    console.error('Save failed:', error);
                    Swal.fire({
                        title: 'Error',
                        text: 'Failed to save proposal. Please try again.',
                        icon: 'error',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    });
                }
            });
        }

        function sendData(thisData) {
            $("#preloader").fadeIn(0);
            var proId = $(thisData).attr('data-id');
            $.ajax({
                url: "{{ route('users.proposal.send') }}",
                method: "POST",
                data: {
                    id: proId,
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    $("#preloader").fadeOut(0);
                    if (data.status == 'success') {
                        Swal.fire({
                            title: 'Success',
                            text: data.message,
                            icon: 'success',
                            showConfirmButton: false,
                            timerProgressBar: true,
                            timer: 1500
                        });
                    } else {
                        Swal.fire({
                            title: 'Failed',
                            text: data.message,
                            icon: 'error',
                            showConfirmButton: false,
                            timerProgressBar: true,
                            timer: 1500
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log(error);
                    $("#preloader").fadeOut(0);
                    Swal.fire({
                        title: xhr.statusText,
                        text: xhr.responseJSON?.message ||
                            'An error occurred while sending the proposal.',
                        icon: 'error',
                        showConfirmButton: false,
                        timerProgressBar: true,
                        timer: 1500
                    });
                }
            });
        }

        // Initialize section functionality if needed
        function initSection(data) {
            // Add any section initialization logic here
            console.log('Sections initialized');
        }
    </script>

    @include('users.proposals.js.section')
    @include('users.proposals.js.signature')
    @include('users.common.datatable_js')
    <script src="{{ asset('admin/vendor/signature_pad/js/app.js') }}"></script>
    @include('users.proposals.settings')


    // Complete Proposal Summary JavaScript
    // Add this script to your blade template

    <script>
        // API Configuration
        const SUMMARY_API_URL = "{{ route('users.proxy_summary') }}";
        const csrfToken = "{{ csrf_token() }}";

        // Function to extract proposal content from the page
        function extractProposalContent() {
            let content = '';

            // Get proposal title
            const titleElement = document.querySelector('[data-key="title"]');
            if (titleElement) {
                content += titleElement.textContent.trim() + '\n\n';
            }

            // Get all section content
            const sections = document.querySelectorAll('.section');
            sections.forEach(section => {
                const titleElem = section.querySelector('[data-key="title"]');
                const subTitleElem = section.querySelector('[data-key="sub_title"]');
                const descriptionElem = section.querySelector('[data-key="description"]');

                if (titleElem && titleElem.textContent.trim()) {
                    content += titleElem.textContent.trim() + '\n';
                }

                if (subTitleElem && subTitleElem.textContent.trim()) {
                    content += subTitleElem.textContent.trim() + '\n';
                }

                if (descriptionElem && descriptionElem.textContent.trim()) {
                    // Remove HTML tags and get plain text
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = descriptionElem.innerHTML;
                    content += tempDiv.textContent.trim() + '\n\n';
                }
            });

            return content.trim();
        }

        // Function to generate proposal summary
        async function generateProposalSummary() {
            const summaryDiv = document.getElementById('summery');

            // try {
            // Show loading state
            summaryDiv.innerHTML = `
            <div class="text-center p-4">
                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                    <span class="sr-only">Loading...</span>
                </div>
                <p class="mt-3 text-muted">Generating AI summary...</p>
                <small class="text-muted">This may take a few seconds</small>
            </div>
            `;

            // Extract proposal content
            const proposalContent = extractProposalContent();
            console.log('Extracted content length:', proposalContent.length);

            // Validate content
            if (!proposalContent || proposalContent.length < 50) {
                summaryDiv.innerHTML = `
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Content Too Short:</strong> Please add more content to your proposal sections to generate a meaningful summary.
                </div>
            `;
                return;
            }
            // Get CSRF token

            // Make API request
            console.log('Making API request to:', SUMMARY_API_URL);
            const response = await fetch(SUMMARY_API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN':  csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    text: proposalContent
                })
            });

            console.log('API Response Status:', response.status);
            const data = await response.json();
            console.log('API Response Data:', data);

            if (response.ok && data.success) {
                // Success - display summary
                summaryDiv.innerHTML = `
                <div class="card shadow-sm">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <h6 class="mb-0">
                            <i class="fas fa-robot me-2"></i>
                            AI Generated Proposal Summary
                        </h6>
                    </div>
                    <div class="card-body">
                        <!-- Statistics Row -->
                        <div class="row mb-4">
                            <div class="col-md-4 col-sm-6 mb-2">
                                <div class="text-center p-3 bg-light rounded">
                                    <h4 class="text-primary mb-1">${(data.original_length || 0).toLocaleString()}</h4>
                                    <small class="text-muted">Original Words</small>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 mb-2">
                                <div class="text-center p-3 bg-light rounded">
                                    <h4 class="text-success mb-1">${(data.original_word_count || 0).toLocaleString()}</h4>
                                    <small class="text-muted">Summary Words</small>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 mb-2">
                                <div class="text-center p-3 bg-light rounded">
                                    <h4 class="text-info mb-1">${data.compression_ratio || 0}x</h4>
                                    <small class="text-muted">Compression</small>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Content -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-file-text me-2"></i>
                                Summary Content
                            </h6>
                            <div class="bg-light p-4 rounded" style="line-height: 1.7;">
                                <p class="mb-0">${data.summary || 'No summary generated'}</p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Generated: ${new Date().toLocaleString()}
                            </small>
                            <div class="btn-group">
                                <button class="btn btn-outline-primary btn-sm" onclick="copyToClipboard(\`${data.summary}\`)">
                                    <i class="fas fa-copy me-1"></i>
                                    Copy
                                </button>
                                <button class="btn btn-outline-success btn-sm" onclick="downloadSummary(\`${data.summary}\`)">
                                    <i class="fas fa-download me-1"></i>
                                    Download
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" onclick="generateProposalSummary()">
                                    <i class="fas fa-refresh me-1"></i>
                                    Regenerate
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

                console.log('Summary generated successfully');

            } else {
                // API error
                const errorMsg = data.error || 'Failed to generate summary';
                summaryDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>API Error:</strong> ${errorMsg}
                    <br><small class="text-muted">Please try again in a moment.</small>
                </div>
            `;
                console.error('API Error:', errorMsg);
            }

            //     } catch (error) {
            //         console.error('Summary generation error:', error);

            //         let errorMessage = 'An unexpected error occurred. Please try again.';
            //         if (error.name === 'TypeError' && error.message.includes('fetch')) {
            //             errorMessage = 'Network error. Please check your internet connection.';
            //         }

            //         summaryDiv.innerHTML = `
            //     <div class="alert alert-danger">
            //         <i class="fas fa-exclamation-triangle me-2"></i>
            //         <strong>Error:</strong> ${errorMessage}
            //         <br><small class="text-muted">Error details: ${error.message}</small>
            //     </div>
            // `;
                //     }
        }

        // Function to copy text to clipboard
        function copyToClipboard(text) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.position = 'absolute';
            textarea.style.left = '-9999px';
            document.body.appendChild(textarea);
            textarea.select();
            textarea.setSelectionRange(0, 99999);

            try {
                document.execCommand('copy');

                // Show feedback
                const btn = event.target.closest('button');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check me-1"></i>Copied!';
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-success');

                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-outline-primary');
                }, 2000);

            } catch (err) {
                console.error('Failed to copy:', err);
                alert('Failed to copy text. Please try manually selecting and copying.');
            }

            document.body.removeChild(textarea);
        }

        // Function to download summary as text file
        function downloadSummary(summaryText) {
            const content =
                `Proposal Summary\n\n${summaryText}\n\nGenerated on: ${new Date().toLocaleString()}\nGenerated by: AI Summary Tool`;
            const blob = new Blob([content], {
                type: 'text/plain'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'proposal-summary.txt';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }

        // Add click handler when DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded - Setting up proposal summary handler');

            // Method 1: Direct button targeting
            const summaryButtons = document.querySelectorAll('button');
            summaryButtons.forEach(button => {
                if (button.textContent.includes('Proposal Summery')) {
                    console.log('Found proposal summary button');
                    button.onclick = function(e) {
                        e.preventDefault();
                        console.log('Proposal summary button clicked');
                        generateProposalSummary();
                        return false;
                    };
                }
            });

            // Method 2: Event delegation for dynamically added buttons
            document.addEventListener('click', function(e) {
                const button = e.target.closest('button');
                if (button && button.textContent.includes('Proposal Summery')) {
                    e.preventDefault();
                    console.log('Proposal summary button clicked (event delegation)');
                    generateProposalSummary();
                }
            });
        });

        // Method 3: Alternative setup function (call this if buttons are loaded dynamically)
        function setupProposalSummaryHandler() {
            console.log('Setting up proposal summary handler');
            const summaryButtons = document.querySelectorAll('button');
            summaryButtons.forEach(button => {
                if (button.textContent.includes('Proposal Summery')) {
                    button.onclick = function(e) {
                        e.preventDefault();
                        generateProposalSummary();
                        return false;
                    };
                }
            });
        }

        // Call setup function after your existing loadData function if needed
        if (typeof loadData === 'function') {
            const originalLoadData = loadData;
            loadData = function() {
                originalLoadData();
                setTimeout(setupProposalSummaryHandler, 500);
            };
        }

        console.log('Proposal Summary JavaScript loaded successfully');
    </script>
@endsection
