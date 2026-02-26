<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $proposal->title }}</title>

    <link href="{{ asset('admin/vendor/bootstrap-5.1.3-dist/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <style>
        /* Default page margins for content pages only */
        @page {
            margin: 0;
        }

        @page :first {
            margin: 0; /* No margin for cover page */
        }

        @page content {
            padding: 50pt 36pt 70pt 36pt; /* top, right, bottom, left */
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #000;
            font-size: 11pt;
            line-height: 1.6;
        }

        /* Page break utilities */
        .page-break {
            page-break-after: always;
            break-after: page;
        }

        .page-break-before {
            page-break-before: always;
            break-before: page;
        }

        .avoid-break {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        /* Images */
        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        td {
            vertical-align: top;
            padding: 8px;
        }

        /* Cover page - Full page with no margins */
        .cover-full {
            background-size: cover !important;
            background-position: center center !important;
            width: 100%;
            height: 297mm; /* Exact A4 height */
            color: #FFF;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            margin: 0;
            padding: 0;
        }

        .cover-logo {
            position: absolute;
            top: 30px;
            left: 30px;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 8px;
            padding: 15px;
            max-width: 30%;
        }

        .cover-logo img {
            max-height: 80px;
        }

        .cover-title {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            width: 80%;
        }

        .cover-title h1 {
            font-size: 2.5rem;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .cover-footer {
            position: absolute;
            bottom: 30px;
            left: 30px;
            right: 30px;
            display: flex;
            justify-content: space-between;
        }

        .cover-footer-item {
            text-align: left;
        }

        .cover-footer-item p {
            margin: 5px 0;
        }

        .cover-footer-label {
            text-transform: uppercase;
            font-weight: bold;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        /* Content sections - with margins */
        .content-wrapper {
            padding: 36pt; /* Top, Right, Bottom, Left margins for content pages */
            padding-bottom: 60pt; /* Extra bottom padding for page numbers */
        }

        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: bold;
            color: #091B57;
            text-transform: capitalize;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #5378EF;
        }

        .section-subtitle {
            font-size: 1rem;
            color: #666;
            margin-bottom: 10px;
            font-style: italic;
        }

        .section-content {
            margin-top: 15px;
            text-align: justify;
        }

        /* Signature container */
        .signature-container {
            margin-top: 40px;
            page-break-inside: avoid;
        }

        .signature-divider {
            border-bottom: 2px solid #091B57;
            margin: 20px 0;
        }

        .signature-box {
            text-align: center;
            padding: 15px;
        }

        .signature-image {
            max-width: 150px;
            margin: 0 auto 10px;
        }

        .signature-line {
            border-bottom: 1px solid #333;
            margin: 15px auto 10px;
            width: 200px;
        }

        .signature-label {
            font-weight: bold;
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .signature-name {
            font-size: 0.85rem;
            color: #555;
        }

        .signature-pending {
            display: inline-block;
            padding: 8px 16px;
            border: 1px solid #5378EF;
            border-radius: 4px;
            color: #5378EF;
            font-size: 0.85rem;
            background: transparent;
        }

        /* Witness signatures */
        .witness-fieldset {
            border: 2px solid #091B57;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            page-break-inside: avoid;
        }

        .witness-legend {
            border: 2px solid #091B57;
            border-radius: 4px;
            padding: 5px 15px;
            font-size: 1.1rem;
            font-weight: bold;
            color: #091B57;
            background: #fff;
        }
    </style>
</head>

<body>
    @php
        $headBg = "background: rgb(9,27,87); background: linear-gradient(180deg, rgba(9,27,87,1) 0%, rgba(83,120,239,1) 100%);";
        if($proposal->cover != null){
            $headBg = "background-image: url('".asset($proposal->cover)."'); background-size: cover; background-repeat: no-repeat;";
        }
    @endphp

    {{-- COVER PAGE - Full page without margins --}}
    <div class="cover-full" style="{{ $headBg }}">
        <div class="cover-logo">
            <img src="{{ asset($proposal->logo ?? getSetting('proposal-logo')->value) }}" alt="Logo" />
        </div>

        <div class="cover-title">
            <h1>{{ $proposal->title }}</h1>
        </div>

        <div class="cover-footer">
            <div class="cover-footer-item">
                <p class="cover-footer-label">To</p>
                <p>{{ optional($proposal->client)->full_name ?? 'N/A' }}</p>
            </div>
            <div class="cover-footer-item" style="text-align: right;">
                <p class="cover-footer-label">Contact</p>
                <p>{{ optional($proposal->client)->email ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    {{-- Page break after cover --}}
    <div class="page-break"></div>

    {{-- CONTENT SECTIONS - with margins --}}
    <div class="content-wrapper">
        @foreach ($proposal->sections as $section)
            <div class="section">
                <h2 class="section-title">{{ $section->title }}</h2>

                @if ($section->sub_title)
                    <div class="section-subtitle">{{ $section->sub_title }}</div>
                @endif

                <div class="section-content">
                    {!! $section->description !!}
                </div>
            </div>
        @endforeach

        {{-- SIGNATURES --}}
        <div class="signature-container avoid-break">
            <div class="signature-divider"></div>

            {{-- Main Signatures (Type 1) --}}
            @if ($proposal->signatures->where('type', 1)->count() > 0)
                <table>
                    <tr>
                        @foreach ($proposal->signatures->where('type', 1) as $signature)
                            <td class="signature-box" style="width: 50%;">
                                @if ($signature->image)
                                    <img class="signature-image" src="{{ asset($signature->image) }}" alt="{{ $signature->title }}">
                                @elseif ($signature->title)
                                    <div style="padding: 20px;">
                                        <strong>{{ $signature->title }}</strong>
                                    </div>
                                @else
                                    <div class="signature-pending">Signature Pending</div>
                                @endif

                                <div class="signature-line"></div>

                                <div class="signature-label">
                                    @if ($signature->user_id == $proposal->user_id)
                                        Authorized by
                                    @elseif ($signature->user_id == $proposal->client_id)
                                        Client
                                    @else
                                        Witness
                                    @endif
                                </div>

                                <div class="signature-name">
                                    {{ optional($signature->user)->full_name ?? 'N/A' }}
                                </div>
                            </td>
                        @endforeach
                    </tr>
                </table>
            @endif

            {{-- Witness Signatures (Type 2) --}}
            @if ($proposal->signatures->where('type', 2)->count() > 0)
                <div class="witness-fieldset">
                    <div class="witness-legend">Witness Signatures</div>

                    <table>
                        @foreach($proposal->signatures->where('type', 2)->chunk(3) as $chunk)
                            <tr>
                                @foreach($chunk as $item)
                                    <td class="signature-box" style="width: 33.33%;">
                                        @if ($item->image)
                                            <img class="signature-image" src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                                        @elseif ($item->title)
                                            <div style="padding: 15px;">
                                                <strong>{{ $item->title }}</strong>
                                            </div>
                                        @else
                                            <div class="signature-pending">Signature Pending</div>
                                        @endif

                                        <div class="signature-line"></div>

                                        <div class="signature-label">Witness</div>
                                        <div class="signature-name">
                                            {{ optional($item->user)->full_name ?? 'N/A' }}
                                        </div>
                                    </td>
                                @endforeach

                                {{-- Fill empty cells --}}
                                @for ($i = $chunk->count(); $i < 3; $i++)
                                    <td style="width: 33.33%;"></td>
                                @endfor
                            </tr>
                        @endforeach
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- FOOTER SCRIPT (Page Numbers) --}}

</body>
</html>
