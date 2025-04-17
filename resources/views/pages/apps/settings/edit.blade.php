<x-fullscreen-layout>
    @section('title')
        Edit Setting
    @endsection
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
        <style>
            #dashboardTable tr {
                background: white !important
            }

            #dashboardTable td {
                border: 1px solid #ddd !important
            }

            #sortableTableBody tr {
                cursor: move;
            }
            .max-height-scrool {
        height: 325px !important;
        overflow: auto;
    }
    .sticky-left-panel {
    position: relative;
    top: auto;
    width: 100%;
    z-index: 100;
    transition: all 0.2s ease-in-out;
}

.sticky-fixed {
    position: fixed !important;
    top: 5px !important;
    width: 23.5% !important; /* Tweak if necessary to match .col-3 */
}

.sticky-absolute-bottom {
    position: absolute !important;
}

        </style>
    @endpush
    <div class="row align-items-center">
        <div class="col">
            <div class=" d-flex align-items-start mt-5">
                <div aria-label="Breadcrumb" class="steps rounded">
                    <ul class="d-flex mb-0 list-style-none ps-0">
                        <li><a href="#">Admin</a></li>
                        <li><a href="#" class="secondStep">Edit Setting</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6">   @php
            $logo = \App\Models\ClientConfiguration::first();
        @endphp
            <a href="{{ route('dashboard') }}" class="d-flex justify-content-end">
                <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                    class="mh-70px mw-150px">
            </a>
        </div>
    </div>

    <form action="{{ route('admin.settings.update', $template->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col mt-5">
                <div class="d-flex">
                    <label class="w-115px text-end pe-3">Template Name</label>
                    <input type="text" name="template_name" value="{{ $template->template_name }}"
                        class="input rounded w-200px" required>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt-3">
                <div class="d-flex justify-content-end align-items-center">
                <div class="d-flex">
                    <label class="w-85px text-end pe-3">Select Role</label>
                    <select name="role_id" class="input rounded w-200px" required>
                        <option value="">Select Role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" {{ $role->id == $template->role_id ? 'selected' : '' }}
                                {{ $role->has_template && $role->id != $template->role_id ? 'disabled' : '' }}
                                {{ $role->has_template ? 'class=text-muted' : '' }}>
                                {{ $role->name }} {{ $role->has_template ? '(Template Exists)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1 me-0 ">Save
                    Changes<i class="fa-save fa-solid"></i></button>
            </div>
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
            </div>

        </div>
        <div class="row mt-3">
            <div class="col-3 position-relative">
                <div class="data-table table-responsive sticky-left-panel">
                    <table class="table dataTable no-footer mt-0 tableStandard" id="dashboardTable"
                        style="margin-top: 0px !important">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-3 w-1">No</th>
                                <th class="text-center align-middle text-nowrap px-2">Title</th>
                            </tr>
                        </thead>
                        <tbody id="sortableTableBody">
                            @php
                                $positionMap = collect($template->template_sections)
                                    ->pluck('position', 'title')
                                    ->toArray();
                                $sortedSections = collect($sections)
                                    ->sortBy(function ($section) use ($positionMap) {
                                        return $positionMap[$section['title']] ?? PHP_INT_MAX;
                                    })
                                    ->values(); // Reset keys
                            @endphp
                            @foreach ($sortedSections as $index => $section)
                                @php
                                    $templateSection = collect($template->template_sections)->firstWhere(
                                        'title',
                                        $section['title'],
                                    );
                                @endphp
                                <tr>
                                    <td style="padding: 0px 10px !important">{{ $index + 1 }}</td>
                                    <td class="w-75" style="padding: 7px !important">
                                        <p class="d-inline-flex w-150px me-2 mb-0">{{ $section['title'] }}</p>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor"
                                            class="w-6 h-6 h-25px w-25px cursor-pointer float-end"
                                            data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
                                            data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z">
                                            </path>
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <div class="menu menu-sub menu-sub-dropdown menu-column w-100 w-sm-150px"
                                            data-kt-menu="true">
                                            <div class="p-2">
                                                <div class="d-flex align-items-center">
                                                    <p class="me-10 mb-0">Module:</p>
                                                    <div class="form-check form-switch float-end">
                                                        <input type="hidden"
                                                            name="sections[{{ $index }}][title]"
                                                            value="{{ $section['title'] }}">
                                                        <input type="checkbox"
                                                            name="sections[{{ $index }}][status]"
                                                            class="form-check-input" value="1"
                                                            {{ isset($templateSection['status']) && $templateSection['status'] ? 'checked' : '' }}>
                                                        <label class="form-check-label mt-1"
                                                            for="flexSwitchCheckDefault"
                                                            style="transform: none !important">On</label>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center mt-2 d-none">
                                                    <p class="me-2 mb-0">Manual Input:</p>
                                                    <input type="number"
                                                        name="sections[{{ $index }}][position]"
                                                        class="input rounded w-40px" min="1"
                                                        value="{{ $templateSection['position'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-9 ps-5">
                <div class="row g-5 g-xl-3 pb-10" id="dashboardContainer">
                    <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="on_time_performance_otp">
                        <!--begin::Chart widget 24-->
                        <div class="card card-flush   h-lg-100">
                            <!--begin::Header-->
                            <div class="card-header pb-0 pt-5">
                                <!--begin::Title-->
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-dark">On-Time Performance (OTP)</span>
                                    <span class="text-gray-400 mt-1 fw-semibold fs-6" id="totalFlightsByOTP">Total :
                                        0 Flights</span>
                                </h3>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-0">
                                <div class="row">
                                    <div class="col px-0">

                                        <div id="kt_charts_widget_603" class="h-150px mw-350px"
                                            style="min-height: 365px;">
                                            <div id="apexchartsq43jvgwwf"
                                                class="apexcharts-canvas apexchartsq43jvgwwf apexcharts-theme-light"
                                                style="width: 301px; height: 350px;"><svg id="SvgjsSvg1783"
                                                    width="301" height="350" xmlns="http://www.w3.org/2000/svg"
                                                    version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                                                    xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg"
                                                    xmlns:data="ApexChartsNS" transform="translate(0, 0)"
                                                    style="background: transparent;">
                                                    <foreignObject x="0" y="0" width="301" height="350">
                                                        <div class="apexcharts-legend"
                                                            xmlns="http://www.w3.org/1999/xhtml"
                                                            style="max-height: 175px;"></div>
                                                    </foreignObject>
                                                    <g id="SvgjsG1857" class="apexcharts-yaxis" rel="0"
                                                        transform="translate(13.59814453125, 0)">
                                                        <g id="SvgjsG1858" class="apexcharts-yaxis-texts-g"
                                                            transform="translate(-18.457305908203125, 0)"><text
                                                                id="SvgjsText1860" font-family="inherit" x="20"
                                                                y="33.5" text-anchor="start" dominant-baseline="auto"
                                                                font-size="11px" font-weight="600" fill="#252f4a"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1861">2.0</tspan>
                                                                <title>2.0</title>
                                                            </text><text id="SvgjsText1863" font-family="inherit"
                                                                x="20" y="79.18885756835937" text-anchor="start"
                                                                dominant-baseline="auto" font-size="11px"
                                                                font-weight="600" fill="#252f4a"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1864">1.6</tspan>
                                                                <title>1.6</title>
                                                            </text><text id="SvgjsText1866" font-family="inherit"
                                                                x="20" y="124.87771513671873" text-anchor="start"
                                                                dominant-baseline="auto" font-size="11px"
                                                                font-weight="600" fill="#252f4a"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1867">1.2</tspan>
                                                                <title>1.2</title>
                                                            </text><text id="SvgjsText1869" font-family="inherit"
                                                                x="20" y="170.5665727050781" text-anchor="start"
                                                                dominant-baseline="auto" font-size="11px"
                                                                font-weight="600" fill="#252f4a"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1870">0.8</tspan>
                                                                <title>0.8</title>
                                                            </text><text id="SvgjsText1872" font-family="inherit"
                                                                x="20" y="216.25543027343747" text-anchor="start"
                                                                dominant-baseline="auto" font-size="11px"
                                                                font-weight="600" fill="#252f4a"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1873">0.4</tspan>
                                                                <title>0.4</title>
                                                            </text><text id="SvgjsText1875" font-family="inherit"
                                                                x="20" y="261.94428784179684" text-anchor="start"
                                                                dominant-baseline="auto" font-size="11px"
                                                                font-weight="600" fill="#252f4a"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1876">0.0</tspan>
                                                                <title>0.0</title>
                                                            </text></g>
                                                    </g>
                                                    <g id="SvgjsG1785" class="apexcharts-inner apexcharts-graphical"
                                                        transform="translate(43.59814453125, 30)">
                                                        <defs id="SvgjsDefs1784">
                                                            <linearGradient id="SvgjsLinearGradient1789"
                                                                x1="0" y1="0" x2="0"
                                                                y2="1">
                                                                <stop id="SvgjsStop1790" stop-opacity="0.4"
                                                                    stop-color="rgba(216,227,240,0.4)" offset="0">
                                                                </stop>
                                                                <stop id="SvgjsStop1791" stop-opacity="0.5"
                                                                    stop-color="rgba(190,209,230,0.5)" offset="1">
                                                                </stop>
                                                                <stop id="SvgjsStop1792" stop-opacity="0.5"
                                                                    stop-color="rgba(190,209,230,0.5)" offset="1">
                                                                </stop>
                                                            </linearGradient>
                                                            <clipPath id="gridRectMaskq43jvgwwf">
                                                                <rect id="SvgjsRect1794" width="251.40185546875"
                                                                    height="228.44428784179684" x="-2" y="0"
                                                                    rx="0" ry="0" opacity="1"
                                                                    stroke-width="0" stroke="none"
                                                                    stroke-dasharray="0" fill="#fff"></rect>
                                                            </clipPath>
                                                            <clipPath id="forecastMaskq43jvgwwf"></clipPath>
                                                            <clipPath id="nonForecastMaskq43jvgwwf"></clipPath>
                                                            <clipPath id="gridRectMarkerMaskq43jvgwwf">
                                                                <rect id="SvgjsRect1795" width="251.40185546875"
                                                                    height="232.44428784179684" x="-2" y="-2"
                                                                    rx="0" ry="0" opacity="1"
                                                                    stroke-width="0" stroke="none"
                                                                    stroke-dasharray="0" fill="#fff"></rect>
                                                            </clipPath>
                                                        </defs>
                                                        <rect id="SvgjsRect1793" width="43.29532470703125"
                                                            height="228.44428784179684" x="0" y="0" rx="0"
                                                            ry="0" opacity="1" stroke-width="0"
                                                            stroke-dasharray="3" fill="url(#SvgjsLinearGradient1789)"
                                                            class="apexcharts-xcrosshairs" y2="228.44428784179684"
                                                            filter="none" fill-opacity="0.9"></rect>
                                                        <line id="SvgjsLine1830" x1="0"
                                                            y1="229.44428784179684" x2="0"
                                                            y2="235.44428784179684" stroke="#e0e0e0"
                                                            stroke-dasharray="0" stroke-linecap="butt"
                                                            class="apexcharts-xaxis-tick"></line>
                                                        <line id="SvgjsLine1832" x1="61.8504638671875"
                                                            y1="229.44428784179684" x2="61.8504638671875"
                                                            y2="235.44428784179684" stroke="#e0e0e0"
                                                            stroke-dasharray="0" stroke-linecap="butt"
                                                            class="apexcharts-xaxis-tick"></line>
                                                        <line id="SvgjsLine1834" x1="123.700927734375"
                                                            y1="229.44428784179684" x2="123.700927734375"
                                                            y2="235.44428784179684" stroke="#e0e0e0"
                                                            stroke-dasharray="0" stroke-linecap="butt"
                                                            class="apexcharts-xaxis-tick"></line>
                                                        <line id="SvgjsLine1836" x1="185.5513916015625"
                                                            y1="229.44428784179684" x2="185.5513916015625"
                                                            y2="235.44428784179684" stroke="#e0e0e0"
                                                            stroke-dasharray="0" stroke-linecap="butt"
                                                            class="apexcharts-xaxis-tick"></line>
                                                        <line id="SvgjsLine1838" x1="247.40185546875"
                                                            y1="229.44428784179684" x2="247.40185546875"
                                                            y2="235.44428784179684" stroke="#e0e0e0"
                                                            stroke-dasharray="0" stroke-linecap="butt"
                                                            class="apexcharts-xaxis-tick"></line>
                                                        <g id="SvgjsG1825" class="apexcharts-grid">
                                                            <g id="SvgjsG1826"
                                                                class="apexcharts-gridlines-horizontal"></g>
                                                            <g id="SvgjsG1827" class="apexcharts-gridlines-vertical">
                                                                <line id="SvgjsLine1829" x1="0"
                                                                    y1="0" x2="0"
                                                                    y2="228.44428784179684" stroke="#dbdfe9"
                                                                    stroke-dasharray="4" stroke-linecap="butt"
                                                                    class="apexcharts-gridline"></line>
                                                                <line id="SvgjsLine1831" x1="61.8504638671875"
                                                                    y1="0" x2="61.8504638671875"
                                                                    y2="228.44428784179684" stroke="#dbdfe9"
                                                                    stroke-dasharray="4" stroke-linecap="butt"
                                                                    class="apexcharts-gridline"></line>
                                                                <line id="SvgjsLine1833" x1="123.700927734375"
                                                                    y1="0" x2="123.700927734375"
                                                                    y2="228.44428784179684" stroke="#dbdfe9"
                                                                    stroke-dasharray="4" stroke-linecap="butt"
                                                                    class="apexcharts-gridline"></line>
                                                                <line id="SvgjsLine1835" x1="185.5513916015625"
                                                                    y1="0" x2="185.5513916015625"
                                                                    y2="228.44428784179684" stroke="#dbdfe9"
                                                                    stroke-dasharray="4" stroke-linecap="butt"
                                                                    class="apexcharts-gridline"></line>
                                                                <line id="SvgjsLine1837" x1="247.40185546875"
                                                                    y1="0" x2="247.40185546875"
                                                                    y2="228.44428784179684" stroke="#dbdfe9"
                                                                    stroke-dasharray="4" stroke-linecap="butt"
                                                                    class="apexcharts-gridline"></line>
                                                            </g>
                                                            <line id="SvgjsLine1840" x1="0"
                                                                y1="228.44428784179684" x2="247.40185546875"
                                                                y2="228.44428784179684" stroke="transparent"
                                                                stroke-dasharray="0" stroke-linecap="butt"></line>
                                                            <line id="SvgjsLine1839" x1="0" y1="1"
                                                                x2="0" y2="228.44428784179684"
                                                                stroke="transparent" stroke-dasharray="0"
                                                                stroke-linecap="butt"></line>
                                                        </g>
                                                        <g id="SvgjsG1796"
                                                            class="apexcharts-bar-series apexcharts-plot-series">
                                                            <g id="SvgjsG1797" class="apexcharts-series"
                                                                rel="1" seriesName="Flights"
                                                                data:realIndex="0">
                                                                <path id="SvgjsPath1802"
                                                                    d="M 9.277569580078126 228.44528784179684 L 9.277569580078126 228.44528784179684 L 52.57289428710938 228.44528784179684 L 52.57289428710938 228.44528784179684 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMaskq43jvgwwf)"
                                                                    pathTo="M 9.277569580078126 228.44528784179684 L 9.277569580078126 228.44528784179684 L 52.57289428710938 228.44528784179684 L 52.57289428710938 228.44528784179684 Z"
                                                                    pathFrom="M 9.277569580078126 228.44528784179684 L 9.277569580078126 228.44528784179684 L 52.57289428710938 228.44528784179684 L 52.57289428710938 228.44528784179684 L 52.57289428710938 228.44528784179684 L 52.57289428710938 228.44528784179684 L 52.57289428710938 228.44528784179684 L 9.277569580078126 228.44528784179684 Z"
                                                                    cy="228.44428784179684" cx="71.12803344726562"
                                                                    j="0" val="0" barHeight="0"
                                                                    barWidth="43.29532470703125"></path>
                                                                <path id="SvgjsPath1808"
                                                                    d="M 71.12803344726562 228.44528784179684 L 71.12803344726562 228.44528784179684 L 114.42335815429686 228.44528784179684 L 114.42335815429686 228.44528784179684 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMaskq43jvgwwf)"
                                                                    pathTo="M 71.12803344726562 228.44528784179684 L 71.12803344726562 228.44528784179684 L 114.42335815429686 228.44528784179684 L 114.42335815429686 228.44528784179684 Z"
                                                                    pathFrom="M 71.12803344726562 228.44528784179684 L 71.12803344726562 228.44528784179684 L 114.42335815429686 228.44528784179684 L 114.42335815429686 228.44528784179684 L 114.42335815429686 228.44528784179684 L 114.42335815429686 228.44528784179684 L 114.42335815429686 228.44528784179684 L 71.12803344726562 228.44528784179684 Z"
                                                                    cy="228.44428784179684" cx="132.97849731445314"
                                                                    j="1" val="0" barHeight="0"
                                                                    barWidth="43.29532470703125">
                                                                </path>
                                                                <path id="SvgjsPath1814"
                                                                    d="M 132.97849731445314 228.44528784179684 L 132.97849731445314 228.44528784179684 L 176.2738220214844 228.44528784179684 L 176.2738220214844 228.44528784179684 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMaskq43jvgwwf)"
                                                                    pathTo="M 132.97849731445314 228.44528784179684 L 132.97849731445314 228.44528784179684 L 176.2738220214844 228.44528784179684 L 176.2738220214844 228.44528784179684 Z"
                                                                    pathFrom="M 132.97849731445314 228.44528784179684 L 132.97849731445314 228.44528784179684 L 176.2738220214844 228.44528784179684 L 176.2738220214844 228.44528784179684 L 176.2738220214844 228.44528784179684 L 176.2738220214844 228.44528784179684 L 176.2738220214844 228.44528784179684 L 132.97849731445314 228.44528784179684 Z"
                                                                    cy="228.44428784179684" cx="194.82896118164064"
                                                                    j="2" val="0" barHeight="0"
                                                                    barWidth="43.29532470703125">
                                                                </path>
                                                                <path id="SvgjsPath1820"
                                                                    d="M 194.82896118164064 228.44528784179684 L 194.82896118164064 228.44528784179684 L 238.1242858886719 228.44528784179684 L 238.1242858886719 228.44528784179684 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMaskq43jvgwwf)"
                                                                    pathTo="M 194.82896118164064 228.44528784179684 L 194.82896118164064 228.44528784179684 L 238.1242858886719 228.44528784179684 L 238.1242858886719 228.44528784179684 Z"
                                                                    pathFrom="M 194.82896118164064 228.44528784179684 L 194.82896118164064 228.44528784179684 L 238.1242858886719 228.44528784179684 L 238.1242858886719 228.44528784179684 L 238.1242858886719 228.44528784179684 L 238.1242858886719 228.44528784179684 L 238.1242858886719 228.44528784179684 L 194.82896118164064 228.44528784179684 Z"
                                                                    cy="228.44428784179684" cx="256.67942504882814"
                                                                    j="3" val="0" barHeight="0"
                                                                    barWidth="43.29532470703125">
                                                                </path>
                                                                <g id="SvgjsG1799"
                                                                    class="apexcharts-bar-goals-markers"
                                                                    style="pointer-events: none">
                                                                    <g id="SvgjsG1801"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMaskq43jvgwwf)">
                                                                    </g>
                                                                    <g id="SvgjsG1807"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMaskq43jvgwwf)">
                                                                    </g>
                                                                    <g id="SvgjsG1813"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMaskq43jvgwwf)">
                                                                    </g>
                                                                    <g id="SvgjsG1819"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMaskq43jvgwwf)">
                                                                    </g>
                                                                </g>
                                                                <g id="SvgjsG1800"
                                                                    class="apexcharts-bar-shadows apexcharts-hidden-element-shown"
                                                                    style="pointer-events: none"></g>
                                                            </g>
                                                            <g id="SvgjsG1798"
                                                                class="apexcharts-datalabels apexcharts-hidden-element-shown"
                                                                data:realIndex="0">
                                                                <g id="SvgjsG1804" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1806"
                                                                        font-family="inherit" x="30.925231933593746"
                                                                        y="220.94428784179684" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="12px"
                                                                        font-weight="600" fill="#ffffff"
                                                                        class="apexcharts-datalabel"
                                                                        cx="30.925231933593746"
                                                                        cy="220.94428784179684"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1810" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1812"
                                                                        font-family="inherit" x="92.77569580078126"
                                                                        y="220.94428784179684" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="12px"
                                                                        font-weight="600" fill="#ffffff"
                                                                        class="apexcharts-datalabel"
                                                                        cx="92.77569580078126" cy="220.94428784179684"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1816" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1818"
                                                                        font-family="inherit" x="154.62615966796875"
                                                                        y="220.94428784179684" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="12px"
                                                                        font-weight="600" fill="#ffffff"
                                                                        class="apexcharts-datalabel"
                                                                        cx="154.62615966796875"
                                                                        cy="220.94428784179684"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1822" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1824"
                                                                        font-family="inherit" x="216.47662353515625"
                                                                        y="220.94428784179684" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="12px"
                                                                        font-weight="600" fill="#ffffff"
                                                                        class="apexcharts-datalabel"
                                                                        cx="216.47662353515625"
                                                                        cy="220.94428784179684"
                                                                        style="font-family: inherit;">0</text></g>
                                                            </g>
                                                        </g>
                                                        <g id="SvgjsG1828" class="apexcharts-grid-borders"></g>
                                                        <line id="SvgjsLine1841" x1="0" y1="0"
                                                            x2="247.40185546875" y2="0" stroke="#b6b6b6"
                                                            stroke-dasharray="0" stroke-width="1"
                                                            stroke-linecap="butt" class="apexcharts-ycrosshairs">
                                                        </line>
                                                        <line id="SvgjsLine1842" x1="0" y1="0"
                                                            x2="247.40185546875" y2="0" stroke-dasharray="0"
                                                            stroke-width="0" stroke-linecap="butt"
                                                            class="apexcharts-ycrosshairs-hidden"></line>
                                                        <g id="SvgjsG1843" class="apexcharts-xaxis"
                                                            transform="translate(0, 0)">
                                                            <g id="SvgjsG1844" class="apexcharts-xaxis-texts-g"
                                                                transform="translate(0, -10)"><text id="SvgjsText1846"
                                                                    font-family="inherit" x="30.92523193359375"
                                                                    y="251.44428784179684" text-anchor="end"
                                                                    dominant-baseline="auto" font-size="10px"
                                                                    font-weight="600" fill="#252f4a"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;"
                                                                    transform="rotate(-45 31.964881896972656 246.4442901611328)">
                                                                    <tspan id="SvgjsTspan1847">On-Time</tspan>
                                                                    <title>On-Time</title>
                                                                </text><text id="SvgjsText1849" font-family="inherit"
                                                                    x="92.77569580078125" y="251.44428784179684"
                                                                    text-anchor="end" dominant-baseline="auto"
                                                                    font-size="10px" font-weight="600" fill="#252f4a"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;"
                                                                    transform="rotate(-45 93.27569580078125 246.4442901611328)">
                                                                    <tspan id="SvgjsTspan1850">Within 15 min
                                                                    </tspan>
                                                                    <title>Within 15 min</title>
                                                                </text><text id="SvgjsText1852" font-family="inherit"
                                                                    x="154.62615966796875" y="251.44428784179684"
                                                                    text-anchor="end" dominant-baseline="auto"
                                                                    font-size="10px" font-weight="600" fill="#252f4a"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;"
                                                                    transform="rotate(-45 155.12615966796875 246.4442901611328)">
                                                                    <tspan id="SvgjsTspan1853">Within 30 min
                                                                    </tspan>
                                                                    <title>Within 30 min</title>
                                                                </text><text id="SvgjsText1855" font-family="inherit"
                                                                    x="216.47662353515625" y="251.44428784179684"
                                                                    text-anchor="end" dominant-baseline="auto"
                                                                    font-size="10px" font-weight="600" fill="#252f4a"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;"
                                                                    transform="rotate(-45 217.48521423339844 246.4442901611328)">
                                                                    <tspan id="SvgjsTspan1856">Above 1 hr</tspan>
                                                                    <title>Above 1 hr</title>
                                                                </text></g>
                                                        </g>
                                                        <g id="SvgjsG1877" class="apexcharts-yaxis-annotations">
                                                        </g>
                                                        <g id="SvgjsG1878" class="apexcharts-xaxis-annotations">
                                                        </g>
                                                        <g id="SvgjsG1879" class="apexcharts-point-annotations">
                                                        </g>
                                                    </g>
                                                </svg>
                                                <div class="apexcharts-tooltip apexcharts-theme-light">
                                                    <div class="apexcharts-tooltip-title"
                                                        style="font-family: inherit; font-size: 12px;"></div>
                                                    <div class="apexcharts-tooltip-series-group" style="order: 1;">
                                                        <span class="apexcharts-tooltip-marker"
                                                            style="background-color: rgb(80, 205, 137);"></span>
                                                        <div class="apexcharts-tooltip-text"
                                                            style="font-family: inherit; font-size: 12px;">
                                                            <div class="apexcharts-tooltip-y-group"><span
                                                                    class="apexcharts-tooltip-text-y-label"></span><span
                                                                    class="apexcharts-tooltip-text-y-value"></span>
                                                            </div>
                                                            <div class="apexcharts-tooltip-goals-group"><span
                                                                    class="apexcharts-tooltip-text-goals-label"></span><span
                                                                    class="apexcharts-tooltip-text-goals-value"></span>
                                                            </div>
                                                            <div class="apexcharts-tooltip-z-group"><span
                                                                    class="apexcharts-tooltip-text-z-label"></span><span
                                                                    class="apexcharts-tooltip-text-z-value"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light">
                                                    <div class="apexcharts-yaxistooltip-text"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--end::Body-->
                        </div>
                        <!--end::Chart widget 24-->
                    </div>
                    <div class="col-xl-4 mb-md-2 mb-xl-4" id="safety_security">
                        <!--begin::Table widget 14-->
                        <div class="card h-md-100">
                            <!--begin::Header-->
                            <div class="card-header border-0 pt-0 px-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-gray-900">Safety &amp; Security</span>


                                </h3>

                                <!--begin::Toolbar-->

                                <!--end::Toolbar-->
                            </div>
                            <!--end::Header-->

                            <!--begin::Body-->
                            <div class="card-body px-5 py-1">
                                <!--begin::Item-->
                                <div class="d-flex flex-stack">
                                    <!--begin::Section-->
                                    <a href="#" class="text-dark fw-semibold fs-6 me-2">
                                        sfsdfsd
                                    </a>
                                    <!--end::Section-->

                                    <!--begin::Action-->
                                    <a href="http://ams.test/Safety" target="_blank"
                                        class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                                        <i class="ki-duotone ki-exit-right-corner fs-2">
                                            <span class="path1"></span><span class="path2"></span>
                                        </i>
                                    </a>
                                    <!--end::Action-->
                                </div>
                                <!--end::Item-->

                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-3"></div>
                                <!--end::Separator-->
                                <!--begin::Item-->
                                <div class="d-flex flex-stack">
                                    <!--begin::Section-->
                                    <a href="#" class="text-dark fw-semibold fs-6 me-2">
                                        fdd
                                    </a>
                                    <!--end::Section-->

                                    <!--begin::Action-->
                                    <a href="http://ams.test/Safety" target="_blank"
                                        class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                                        <i class="ki-duotone ki-exit-right-corner fs-2">
                                            <span class="path1"></span><span class="path2"></span>
                                        </i>
                                    </a>
                                    <!--end::Action-->
                                </div>
                                <!--end::Item-->

                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-3"></div>
                                <!--end::Separator-->
                            </div>

                            <!--end::Item-->
                        </div>
                        <!--end: Card Body-->
                    </div>
                    <div class="col-xl-4 mb-md-2 mb-xl-4" id="read_sign">
                        <!--begin::Card widget 17-->
                        <div class="card card-flush  h-md-100">
                            <!--begin::Header-->
                            <div class="card-header pt-5 px-5">
                                <!--begin::Title-->
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-gray-900">Read &amp; Sign</span>
                                    <span class="text-gray-400 mt-1 fw-semibold fs-6" id="readAndSignCount">0 Docs
                                        Pending</span>
                                    <span class="text-gray-400 mt-1 fw-semibold fs-6"
                                        id="readAndSignDateRange">11-Apr-2025 - 17-Apr-2025</span>

                                </h3>

                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body py-0 px-4 max-height-scrool" id="readAndSignContainer">
                                <p class="text-center">Data Not Available</p>

                            </div>

                            <!--end::Body-->
                        </div>
                        <!--end::Card widget 17-->
                    </div>
                    <div class="col-xl-4 mb-md-2 mb-xl-4" id="license_approval">
                        <!--begin::Chart widget 24-->
                        <div class="card card-flush h-md-100">
                            <!--begin::Header-->
                            <div class="card-header pb-0 pt-0 px-5">
                                <!--begin::Title-->
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-dark">License / Approval</span>
                                </h3>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-0 pb-0 max-height-scrool px-5">
                                <!--begin::Header-->
                                <div class="d-flex justify-content-between align-item-center">
                                    <!--begin::Section-->
                                    <a class="text-center text-dark fw-bold fs-6 me-2 w-200px">Title</a>

                                    <a class="text-center text-dark fw-bold fs-6 me-2 w-100px">DEX</a>
                                    <!--end::Section-->
                                </div>
                                <!--end::Header-->

                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-3"></div>
                                <!--end::Separator-->
                                <!-- Display message if no records are available -->
                                <div class="d-flex justify-content-center">
                                    <span class="text-dark fw-bold fs-6">No records available</span>
                                </div>
                            </div>

                            <!--end::Body-->
                        </div>
                        <!--end::Chart widget 24-->
                    </div>
                    <div class="col-xl-8 mb-md-2 mb-xl-4" id="otp_by_station">
                        <!--begin::Chart widget 36-->
                        <div class="card card-flush">
                            <!--begin::Header-->
                            <div class="card-header pt-5 px-5">
                                <!--begin::Title-->
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-dark me-0">OTP By Station</span>
                                    <span class="text-gray-400 mt-1 fw-semibold fs-6" id="totalFlightsByStation">Total
                                        : 0 Flights</span>
                                    <span class="text-gray-500 mt-1 fw-semibold fs-7" id="flightDateRange">11-Apr-2025
                                        - 17-Apr-2025</span>
                                </h3>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Card body-->
                            <div class="card-body d-flex  py-0 px-3">

                                <div class="row">
                                    <div class="col px-0">
                                        <h4 class="ps-5">On-Time</h4>
                                        <div id="kt_charts_widget_38chart" class="h-150px w-325px"
                                            style="min-height: 165px;">
                                            <div id="apexchartso4ij6xhm"
                                                class="apexcharts-canvas apexchartso4ij6xhm apexcharts-theme-light"
                                                style="width: 325px; height: 150px;"><svg id="SvgjsSvg1443"
                                                    width="325" height="150" xmlns="http://www.w3.org/2000/svg"
                                                    version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                                                    xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg"
                                                    xmlns:data="ApexChartsNS" transform="translate(0, 0)"
                                                    style="background: transparent;">
                                                    <foreignObject x="0" y="0" width="325" height="150">
                                                        <div class="apexcharts-legend"
                                                            xmlns="http://www.w3.org/1999/xhtml"
                                                            style="max-height: 75px;"></div>
                                                    </foreignObject>
                                                    <g id="SvgjsG1517" class="apexcharts-yaxis" rel="0"
                                                        transform="translate(33.1650390625, 0)">
                                                        <g id="SvgjsG1518" class="apexcharts-yaxis-texts-g"><text
                                                                id="SvgjsText1520" font-family="inherit" x="20"
                                                                y="31.1" text-anchor="end" dominant-baseline="auto"
                                                                font-size="11px" font-weight="400" fill="#99a1b7"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1521">Infinity</tspan>
                                                                <title>Infinity</title>
                                                            </text><text id="SvgjsText1523" font-family="inherit"
                                                                x="20" y="113.448" text-anchor="end"
                                                                dominant-baseline="auto" font-size="11px"
                                                                font-weight="400" fill="#99a1b7"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1524">0</tspan>
                                                                <title>0</title>
                                                            </text></g>
                                                    </g>
                                                    <g id="SvgjsG1445" class="apexcharts-inner apexcharts-graphical"
                                                        transform="translate(63.1650390625, 30)">
                                                        <defs id="SvgjsDefs1444">
                                                            <linearGradient id="SvgjsLinearGradient1448"
                                                                x1="0" y1="0" x2="0"
                                                                y2="1">
                                                                <stop id="SvgjsStop1449" stop-opacity="0"
                                                                    stop-color="rgba(216,227,240,0)" offset="0">
                                                                </stop>
                                                                <stop id="SvgjsStop1450" stop-opacity="0"
                                                                    stop-color="rgba(190,209,230,0)" offset="1">
                                                                </stop>
                                                                <stop id="SvgjsStop1451" stop-opacity="0"
                                                                    stop-color="rgba(190,209,230,0)" offset="1">
                                                                </stop>
                                                            </linearGradient>
                                                            <clipPath id="gridRectMasko4ij6xhm">
                                                                <rect id="SvgjsRect1453" width="257.8349609375"
                                                                    height="84.348" x="-3" y="-1" rx="0"
                                                                    ry="0" opacity="1" stroke-width="0"
                                                                    stroke="none" stroke-dasharray="0"
                                                                    fill="#fff"></rect>
                                                            </clipPath>
                                                            <clipPath id="forecastMasko4ij6xhm"></clipPath>
                                                            <clipPath id="nonForecastMasko4ij6xhm"></clipPath>
                                                            <clipPath id="gridRectMarkerMasko4ij6xhm">
                                                                <rect id="SvgjsRect1454" width="255.8349609375"
                                                                    height="86.348" x="-2" y="-2" rx="0"
                                                                    ry="0" opacity="1" stroke-width="0"
                                                                    stroke="none" stroke-dasharray="0"
                                                                    fill="#fff"></rect>
                                                            </clipPath>
                                                        </defs>
                                                        <rect id="SvgjsRect1452" width="14.102757812500002"
                                                            height="82.348" x="0" y="0" rx="0" ry="0"
                                                            opacity="1" stroke-width="0" stroke-dasharray="3"
                                                            fill="url(#SvgjsLinearGradient1448)"
                                                            class="apexcharts-xcrosshairs" y2="82.348"
                                                            filter="none" fill-opacity="0.9"></rect>
                                                        <g id="SvgjsG1490" class="apexcharts-grid">
                                                            <g id="SvgjsG1491"
                                                                class="apexcharts-gridlines-horizontal"></g>
                                                            <g id="SvgjsG1492" class="apexcharts-gridlines-vertical">
                                                            </g>
                                                            <line id="SvgjsLine1497" x1="0" y1="82.348"
                                                                x2="251.8349609375" y2="82.348"
                                                                stroke="transparent" stroke-dasharray="0"
                                                                stroke-linecap="butt"></line>
                                                            <line id="SvgjsLine1496" x1="0" y1="1"
                                                                x2="0" y2="82.348" stroke="transparent"
                                                                stroke-dasharray="0" stroke-linecap="butt"></line>
                                                        </g>
                                                        <g id="SvgjsG1455"
                                                            class="apexcharts-bar-series apexcharts-plot-series">
                                                            <g id="SvgjsG1456" class="apexcharts-series"
                                                                rel="1" seriesName="On-Time"
                                                                data:realIndex="0">
                                                                <path id="SvgjsPath1461"
                                                                    d="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMasko4ij6xhm)"
                                                                    pathTo="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 Z"
                                                                    pathFrom="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 18.1321171875 82.349 Z"
                                                                    cy="82.348" cx="67.499109375" j="0"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1467"
                                                                    d="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMasko4ij6xhm)"
                                                                    pathTo="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 Z"
                                                                    pathFrom="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 68.499109375 82.349 Z"
                                                                    cy="82.348" cx="117.8661015625" j="1"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1473"
                                                                    d="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMasko4ij6xhm)"
                                                                    pathTo="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 Z"
                                                                    pathFrom="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 118.8661015625 82.349 Z"
                                                                    cy="82.348" cx="168.23309375000002" j="2"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1479"
                                                                    d="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMasko4ij6xhm)"
                                                                    pathTo="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 Z"
                                                                    pathFrom="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 169.23309375000002 82.349 Z"
                                                                    cy="82.348" cx="218.6000859375" j="3"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1485"
                                                                    d="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMasko4ij6xhm)"
                                                                    pathTo="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 Z"
                                                                    pathFrom="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 219.6000859375 82.349 Z"
                                                                    cy="82.348" cx="268.967078125" j="4"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <g id="SvgjsG1458"
                                                                    class="apexcharts-bar-goals-markers"
                                                                    style="pointer-events: none">
                                                                    <g id="SvgjsG1460"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMasko4ij6xhm)">
                                                                    </g>
                                                                    <g id="SvgjsG1466"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMasko4ij6xhm)">
                                                                    </g>
                                                                    <g id="SvgjsG1472"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMasko4ij6xhm)">
                                                                    </g>
                                                                    <g id="SvgjsG1478"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMasko4ij6xhm)">
                                                                    </g>
                                                                    <g id="SvgjsG1484"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMasko4ij6xhm)">
                                                                    </g>
                                                                </g>
                                                                <g id="SvgjsG1459"
                                                                    class="apexcharts-bar-shadows apexcharts-hidden-element-shown"
                                                                    style="pointer-events: none"></g>
                                                            </g>
                                                            <g id="SvgjsG1457"
                                                                class="apexcharts-datalabels apexcharts-hidden-element-shown"
                                                                data:realIndex="0">
                                                                <g id="SvgjsG1463" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1465"
                                                                        font-family="inherit" x="24.18349609375"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="24.18349609375" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1469" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1471"
                                                                        font-family="inherit" x="74.55048828125001"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="74.55048828125001" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1475" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1477"
                                                                        font-family="inherit" x="124.91748046875003"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="124.91748046875003" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1481" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1483"
                                                                        font-family="inherit" x="175.28447265625002"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="175.28447265625002" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1487" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1489"
                                                                        font-family="inherit" x="225.65146484375"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="225.65146484375" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                            </g>
                                                        </g>
                                                        <g id="SvgjsG1493" class="apexcharts-grid-borders">
                                                            <line id="SvgjsLine1494" x1="0" y1="0"
                                                                x2="251.8349609375" y2="0" stroke="#dbdfe9"
                                                                stroke-dasharray="5" stroke-linecap="butt"
                                                                class="apexcharts-gridline">
                                                            </line>
                                                            <line id="SvgjsLine1495" x1="0" y1="82.348"
                                                                x2="251.8349609375" y2="82.348"
                                                                stroke="#dbdfe9" stroke-dasharray="5"
                                                                stroke-linecap="butt" class="apexcharts-gridline">
                                                            </line>
                                                        </g>
                                                        <line id="SvgjsLine1498" x1="0" y1="0"
                                                            x2="251.8349609375" y2="0" stroke="#b6b6b6"
                                                            stroke-dasharray="0" stroke-width="1"
                                                            stroke-linecap="butt" class="apexcharts-ycrosshairs">
                                                        </line>
                                                        <line id="SvgjsLine1499" x1="0" y1="0"
                                                            x2="251.8349609375" y2="0"
                                                            stroke-dasharray="0" stroke-width="0"
                                                            stroke-linecap="butt"
                                                            class="apexcharts-ycrosshairs-hidden"></line>
                                                        <g id="SvgjsG1500" class="apexcharts-xaxis"
                                                            transform="translate(0, 0)">
                                                            <g id="SvgjsG1501" class="apexcharts-xaxis-texts-g"
                                                                transform="translate(0, -4)"><text
                                                                    id="SvgjsText1503" font-family="inherit"
                                                                    x="25.18349609375" y="111.348"
                                                                    text-anchor="middle" dominant-baseline="auto"
                                                                    font-size="11px" font-weight="400"
                                                                    fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1504">FRA</tspan>
                                                                    <title>FRA</title>
                                                                </text><text id="SvgjsText1506"
                                                                    font-family="inherit" x="75.55048828125001"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1507">HAM</tspan>
                                                                    <title>HAM</title>
                                                                </text><text id="SvgjsText1509"
                                                                    font-family="inherit" x="125.91748046875003"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1510">DUS</tspan>
                                                                    <title>DUS</title>
                                                                </text><text id="SvgjsText1512"
                                                                    font-family="inherit" x="176.28447265625002"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1513">MUC</tspan>
                                                                    <title>MUC</title>
                                                                </text><text id="SvgjsText1515"
                                                                    font-family="inherit" x="226.65146484375"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1516">STR</tspan>
                                                                    <title>STR</title>
                                                                </text></g>
                                                        </g>
                                                        <g id="SvgjsG1525" class="apexcharts-yaxis-annotations">
                                                        </g>
                                                        <g id="SvgjsG1526" class="apexcharts-xaxis-annotations">
                                                        </g>
                                                        <g id="SvgjsG1527" class="apexcharts-point-annotations">
                                                        </g>
                                                    </g>
                                                </svg>
                                                <div class="apexcharts-tooltip apexcharts-theme-light">
                                                    <div class="apexcharts-tooltip-title"
                                                        style="font-family: inherit; font-size: 12px;"></div>
                                                    <div class="apexcharts-tooltip-series-group" style="order: 1;">
                                                        <span class="apexcharts-tooltip-marker"
                                                            style="background-color: rgb(36, 178, 154);"></span>
                                                        <div class="apexcharts-tooltip-text"
                                                            style="font-family: inherit; font-size: 12px;">
                                                            <div class="apexcharts-tooltip-y-group"><span
                                                                    class="apexcharts-tooltip-text-y-label"></span><span
                                                                    class="apexcharts-tooltip-text-y-value"></span>
                                                            </div>
                                                            <div class="apexcharts-tooltip-goals-group"><span
                                                                    class="apexcharts-tooltip-text-goals-label"></span><span
                                                                    class="apexcharts-tooltip-text-goals-value"></span>
                                                            </div>
                                                            <div class="apexcharts-tooltip-z-group"><span
                                                                    class="apexcharts-tooltip-text-z-label"></span><span
                                                                    class="apexcharts-tooltip-text-z-value"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light">
                                                    <div class="apexcharts-yaxistooltip-text"></div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col px-0">
                                        <h4 class="ps-5">Within 30 min</h4>
                                        <div id="kt_charts_widget_38chart_2" class="h-150px w-325px"
                                            style="min-height: 165px;">
                                            <div id="apexcharts9s7bards"
                                                class="apexcharts-canvas apexcharts9s7bards apexcharts-theme-light"
                                                style="width: 325px; height: 150px;"><svg id="SvgjsSvg1528"
                                                    width="325" height="150"
                                                    xmlns="http://www.w3.org/2000/svg" version="1.1"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink"
                                                    xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg"
                                                    xmlns:data="ApexChartsNS" transform="translate(0, 0)"
                                                    style="background: transparent;">
                                                    <foreignObject x="0" y="0" width="325" height="150">
                                                        <div class="apexcharts-legend"
                                                            xmlns="http://www.w3.org/1999/xhtml"
                                                            style="max-height: 75px;"></div>
                                                    </foreignObject>
                                                    <g id="SvgjsG1602" class="apexcharts-yaxis" rel="0"
                                                        transform="translate(33.1650390625, 0)">
                                                        <g id="SvgjsG1603" class="apexcharts-yaxis-texts-g">
                                                            <text id="SvgjsText1605" font-family="inherit" x="20"
                                                                y="31.1" text-anchor="end" dominant-baseline="auto"
                                                                font-size="11px" font-weight="400" fill="#99a1b7"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1606">Infinity</tspan>
                                                                <title>Infinity</title>
                                                            </text><text id="SvgjsText1608" font-family="inherit"
                                                                x="20" y="113.448" text-anchor="end"
                                                                dominant-baseline="auto" font-size="11px"
                                                                font-weight="400" fill="#99a1b7"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1609">0</tspan>
                                                                <title>0</title>
                                                            </text>
                                                        </g>
                                                    </g>
                                                    <g id="SvgjsG1530" class="apexcharts-inner apexcharts-graphical"
                                                        transform="translate(63.1650390625, 30)">
                                                        <defs id="SvgjsDefs1529">
                                                            <linearGradient id="SvgjsLinearGradient1533"
                                                                x1="0" y1="0" x2="0"
                                                                y2="1">
                                                                <stop id="SvgjsStop1534" stop-opacity="0"
                                                                    stop-color="rgba(216,227,240,0)" offset="0">
                                                                </stop>
                                                                <stop id="SvgjsStop1535" stop-opacity="0"
                                                                    stop-color="rgba(190,209,230,0)" offset="1">
                                                                </stop>
                                                                <stop id="SvgjsStop1536" stop-opacity="0"
                                                                    stop-color="rgba(190,209,230,0)" offset="1">
                                                                </stop>
                                                            </linearGradient>
                                                            <clipPath id="gridRectMask9s7bards">
                                                                <rect id="SvgjsRect1538" width="257.8349609375"
                                                                    height="84.348" x="-3" y="-1" rx="0"
                                                                    ry="0" opacity="1" stroke-width="0"
                                                                    stroke="none" stroke-dasharray="0"
                                                                    fill="#fff"></rect>
                                                            </clipPath>
                                                            <clipPath id="forecastMask9s7bards"></clipPath>
                                                            <clipPath id="nonForecastMask9s7bards"></clipPath>
                                                            <clipPath id="gridRectMarkerMask9s7bards">
                                                                <rect id="SvgjsRect1539" width="255.8349609375"
                                                                    height="86.348" x="-2" y="-2" rx="0"
                                                                    ry="0" opacity="1" stroke-width="0"
                                                                    stroke="none" stroke-dasharray="0"
                                                                    fill="#fff"></rect>
                                                            </clipPath>
                                                        </defs>
                                                        <rect id="SvgjsRect1537" width="14.102757812500002"
                                                            height="82.348" x="0" y="0" rx="0"
                                                            ry="0" opacity="1" stroke-width="0"
                                                            stroke-dasharray="3"
                                                            fill="url(#SvgjsLinearGradient1533)"
                                                            class="apexcharts-xcrosshairs" y2="82.348"
                                                            filter="none" fill-opacity="0.9"></rect>
                                                        <g id="SvgjsG1575" class="apexcharts-grid">
                                                            <g id="SvgjsG1576"
                                                                class="apexcharts-gridlines-horizontal"></g>
                                                            <g id="SvgjsG1577"
                                                                class="apexcharts-gridlines-vertical"></g>
                                                            <line id="SvgjsLine1582" x1="0" y1="82.348"
                                                                x2="251.8349609375" y2="82.348"
                                                                stroke="transparent" stroke-dasharray="0"
                                                                stroke-linecap="butt">
                                                            </line>
                                                            <line id="SvgjsLine1581" x1="0" y1="1"
                                                                x2="0" y2="82.348" stroke="transparent"
                                                                stroke-dasharray="0" stroke-linecap="butt"></line>
                                                        </g>
                                                        <g id="SvgjsG1540"
                                                            class="apexcharts-bar-series apexcharts-plot-series">
                                                            <g id="SvgjsG1541" class="apexcharts-series"
                                                                rel="1" seriesName="Withinx30xmin"
                                                                data:realIndex="0">
                                                                <path id="SvgjsPath1546"
                                                                    d="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMask9s7bards)"
                                                                    pathTo="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 Z"
                                                                    pathFrom="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 18.1321171875 82.349 Z"
                                                                    cy="82.348" cx="67.499109375" j="0"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1552"
                                                                    d="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMask9s7bards)"
                                                                    pathTo="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 Z"
                                                                    pathFrom="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 68.499109375 82.349 Z"
                                                                    cy="82.348" cx="117.8661015625" j="1"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1558"
                                                                    d="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMask9s7bards)"
                                                                    pathTo="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 Z"
                                                                    pathFrom="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 118.8661015625 82.349 Z"
                                                                    cy="82.348" cx="168.23309375000002" j="2"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1564"
                                                                    d="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMask9s7bards)"
                                                                    pathTo="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 Z"
                                                                    pathFrom="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 169.23309375000002 82.349 Z"
                                                                    cy="82.348" cx="218.6000859375" j="3"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1570"
                                                                    d="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMask9s7bards)"
                                                                    pathTo="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 Z"
                                                                    pathFrom="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 219.6000859375 82.349 Z"
                                                                    cy="82.348" cx="268.967078125" j="4"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <g id="SvgjsG1543"
                                                                    class="apexcharts-bar-goals-markers"
                                                                    style="pointer-events: none">
                                                                    <g id="SvgjsG1545"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMask9s7bards)">
                                                                    </g>
                                                                    <g id="SvgjsG1551"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMask9s7bards)">
                                                                    </g>
                                                                    <g id="SvgjsG1557"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMask9s7bards)">
                                                                    </g>
                                                                    <g id="SvgjsG1563"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMask9s7bards)">
                                                                    </g>
                                                                    <g id="SvgjsG1569"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMask9s7bards)">
                                                                    </g>
                                                                </g>
                                                                <g id="SvgjsG1544"
                                                                    class="apexcharts-bar-shadows apexcharts-hidden-element-shown"
                                                                    style="pointer-events: none"></g>
                                                            </g>
                                                            <g id="SvgjsG1542"
                                                                class="apexcharts-datalabels apexcharts-hidden-element-shown"
                                                                data:realIndex="0">
                                                                <g id="SvgjsG1548" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1550"
                                                                        font-family="inherit" x="24.18349609375"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="24.18349609375" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1554" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1556"
                                                                        font-family="inherit" x="74.55048828125001"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="74.55048828125001" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1560" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1562"
                                                                        font-family="inherit" x="124.91748046875003"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="124.91748046875003" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1566" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1568"
                                                                        font-family="inherit" x="175.28447265625002"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="175.28447265625002" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1572" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1574"
                                                                        font-family="inherit" x="225.65146484375"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="225.65146484375" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                            </g>
                                                        </g>
                                                        <g id="SvgjsG1578" class="apexcharts-grid-borders">
                                                            <line id="SvgjsLine1579" x1="0" y1="0"
                                                                x2="251.8349609375" y2="0"
                                                                stroke="#dbdfe9" stroke-dasharray="5"
                                                                stroke-linecap="butt" class="apexcharts-gridline">
                                                            </line>
                                                            <line id="SvgjsLine1580" x1="0" y1="82.348"
                                                                x2="251.8349609375" y2="82.348"
                                                                stroke="#dbdfe9" stroke-dasharray="5"
                                                                stroke-linecap="butt" class="apexcharts-gridline">
                                                            </line>
                                                        </g>
                                                        <line id="SvgjsLine1583" x1="0" y1="0"
                                                            x2="251.8349609375" y2="0" stroke="#b6b6b6"
                                                            stroke-dasharray="0" stroke-width="1"
                                                            stroke-linecap="butt" class="apexcharts-ycrosshairs">
                                                        </line>
                                                        <line id="SvgjsLine1584" x1="0" y1="0"
                                                            x2="251.8349609375" y2="0"
                                                            stroke-dasharray="0" stroke-width="0"
                                                            stroke-linecap="butt"
                                                            class="apexcharts-ycrosshairs-hidden"></line>
                                                        <g id="SvgjsG1585" class="apexcharts-xaxis"
                                                            transform="translate(0, 0)">
                                                            <g id="SvgjsG1586" class="apexcharts-xaxis-texts-g"
                                                                transform="translate(0, -4)"><text
                                                                    id="SvgjsText1588" font-family="inherit"
                                                                    x="25.18349609375" y="111.348"
                                                                    text-anchor="middle" dominant-baseline="auto"
                                                                    font-size="11px" font-weight="400"
                                                                    fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1589">FRA</tspan>
                                                                    <title>FRA</title>
                                                                </text><text id="SvgjsText1591"
                                                                    font-family="inherit" x="75.55048828125001"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1592">HAM</tspan>
                                                                    <title>HAM</title>
                                                                </text><text id="SvgjsText1594"
                                                                    font-family="inherit" x="125.91748046875003"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1595">DUS</tspan>
                                                                    <title>DUS</title>
                                                                </text><text id="SvgjsText1597"
                                                                    font-family="inherit" x="176.28447265625002"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1598">MUC</tspan>
                                                                    <title>MUC</title>
                                                                </text><text id="SvgjsText1600"
                                                                    font-family="inherit" x="226.65146484375"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1601">STR</tspan>
                                                                    <title>STR</title>
                                                                </text></g>
                                                        </g>
                                                        <g id="SvgjsG1610" class="apexcharts-yaxis-annotations">
                                                        </g>
                                                        <g id="SvgjsG1611" class="apexcharts-xaxis-annotations">
                                                        </g>
                                                        <g id="SvgjsG1612" class="apexcharts-point-annotations">
                                                        </g>
                                                    </g>
                                                </svg>
                                                <div class="apexcharts-tooltip apexcharts-theme-light">
                                                    <div class="apexcharts-tooltip-title"
                                                        style="font-family: inherit; font-size: 12px;"></div>
                                                    <div class="apexcharts-tooltip-series-group" style="order: 1;">
                                                        <span class="apexcharts-tooltip-marker"
                                                            style="background-color: rgb(253, 126, 20);"></span>
                                                        <div class="apexcharts-tooltip-text"
                                                            style="font-family: inherit; font-size: 12px;">
                                                            <div class="apexcharts-tooltip-y-group"><span
                                                                    class="apexcharts-tooltip-text-y-label"></span><span
                                                                    class="apexcharts-tooltip-text-y-value"></span>
                                                            </div>
                                                            <div class="apexcharts-tooltip-goals-group"><span
                                                                    class="apexcharts-tooltip-text-goals-label"></span><span
                                                                    class="apexcharts-tooltip-text-goals-value"></span>
                                                            </div>
                                                            <div class="apexcharts-tooltip-z-group"><span
                                                                    class="apexcharts-tooltip-text-z-label"></span><span
                                                                    class="apexcharts-tooltip-text-z-value"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light">
                                                    <div class="apexcharts-yaxistooltip-text"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col px-0">
                                        <h4 class="ps-5">Within 15 min</h4>
                                        <div id="kt_charts_widget_38chart_1" class="h-150px w-325px"
                                            style="min-height: 165px;">
                                            <div id="apexcharts01hexcgj"
                                                class="apexcharts-canvas apexcharts01hexcgj apexcharts-theme-light"
                                                style="width: 325px; height: 150px;"><svg id="SvgjsSvg1613"
                                                    width="325" height="150"
                                                    xmlns="http://www.w3.org/2000/svg" version="1.1"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink"
                                                    xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg"
                                                    xmlns:data="ApexChartsNS" transform="translate(0, 0)"
                                                    style="background: transparent;">
                                                    <foreignObject x="0" y="0" width="325" height="150">
                                                        <div class="apexcharts-legend"
                                                            xmlns="http://www.w3.org/1999/xhtml"
                                                            style="max-height: 75px;"></div>
                                                    </foreignObject>
                                                    <g id="SvgjsG1687" class="apexcharts-yaxis" rel="0"
                                                        transform="translate(33.1650390625, 0)">
                                                        <g id="SvgjsG1688" class="apexcharts-yaxis-texts-g">
                                                            <text id="SvgjsText1690" font-family="inherit" x="20"
                                                                y="31.1" text-anchor="end" dominant-baseline="auto"
                                                                font-size="11px" font-weight="400" fill="#99a1b7"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1691">Infinity</tspan>
                                                                <title>Infinity</title>
                                                            </text><text id="SvgjsText1693" font-family="inherit"
                                                                x="20" y="113.448" text-anchor="end"
                                                                dominant-baseline="auto" font-size="11px"
                                                                font-weight="400" fill="#99a1b7"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1694">0</tspan>
                                                                <title>0</title>
                                                            </text>
                                                        </g>
                                                    </g>
                                                    <g id="SvgjsG1615" class="apexcharts-inner apexcharts-graphical"
                                                        transform="translate(63.1650390625, 30)">
                                                        <defs id="SvgjsDefs1614">
                                                            <linearGradient id="SvgjsLinearGradient1618"
                                                                x1="0" y1="0" x2="0"
                                                                y2="1">
                                                                <stop id="SvgjsStop1619" stop-opacity="0"
                                                                    stop-color="rgba(216,227,240,0)" offset="0">
                                                                </stop>
                                                                <stop id="SvgjsStop1620" stop-opacity="0"
                                                                    stop-color="rgba(190,209,230,0)" offset="1">
                                                                </stop>
                                                                <stop id="SvgjsStop1621" stop-opacity="0"
                                                                    stop-color="rgba(190,209,230,0)" offset="1">
                                                                </stop>
                                                            </linearGradient>
                                                            <clipPath id="gridRectMask01hexcgj">
                                                                <rect id="SvgjsRect1623" width="257.8349609375"
                                                                    height="84.348" x="-3" y="-1" rx="0"
                                                                    ry="0" opacity="1" stroke-width="0"
                                                                    stroke="none" stroke-dasharray="0"
                                                                    fill="#fff"></rect>
                                                            </clipPath>
                                                            <clipPath id="forecastMask01hexcgj"></clipPath>
                                                            <clipPath id="nonForecastMask01hexcgj"></clipPath>
                                                            <clipPath id="gridRectMarkerMask01hexcgj">
                                                                <rect id="SvgjsRect1624" width="255.8349609375"
                                                                    height="86.348" x="-2" y="-2" rx="0"
                                                                    ry="0" opacity="1" stroke-width="0"
                                                                    stroke="none" stroke-dasharray="0"
                                                                    fill="#fff"></rect>
                                                            </clipPath>
                                                        </defs>
                                                        <rect id="SvgjsRect1622" width="14.102757812500002"
                                                            height="82.348" x="0" y="0" rx="0"
                                                            ry="0" opacity="1" stroke-width="0"
                                                            stroke-dasharray="3"
                                                            fill="url(#SvgjsLinearGradient1618)"
                                                            class="apexcharts-xcrosshairs" y2="82.348"
                                                            filter="none" fill-opacity="0.9"></rect>
                                                        <g id="SvgjsG1660" class="apexcharts-grid">
                                                            <g id="SvgjsG1661"
                                                                class="apexcharts-gridlines-horizontal"></g>
                                                            <g id="SvgjsG1662"
                                                                class="apexcharts-gridlines-vertical"></g>
                                                            <line id="SvgjsLine1667" x1="0" y1="82.348"
                                                                x2="251.8349609375" y2="82.348"
                                                                stroke="transparent" stroke-dasharray="0"
                                                                stroke-linecap="butt">
                                                            </line>
                                                            <line id="SvgjsLine1666" x1="0" y1="1"
                                                                x2="0" y2="82.348" stroke="transparent"
                                                                stroke-dasharray="0" stroke-linecap="butt"></line>
                                                        </g>
                                                        <g id="SvgjsG1625"
                                                            class="apexcharts-bar-series apexcharts-plot-series">
                                                            <g id="SvgjsG1626" class="apexcharts-series"
                                                                rel="1" seriesName="Withinx15xmin"
                                                                data:realIndex="0">
                                                                <path id="SvgjsPath1631"
                                                                    d="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMask01hexcgj)"
                                                                    pathTo="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 Z"
                                                                    pathFrom="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 18.1321171875 82.349 Z"
                                                                    cy="82.348" cx="67.499109375" j="0"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1637"
                                                                    d="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMask01hexcgj)"
                                                                    pathTo="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 Z"
                                                                    pathFrom="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 68.499109375 82.349 Z"
                                                                    cy="82.348" cx="117.8661015625" j="1"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1643"
                                                                    d="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMask01hexcgj)"
                                                                    pathTo="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 Z"
                                                                    pathFrom="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 118.8661015625 82.349 Z"
                                                                    cy="82.348" cx="168.23309375000002" j="2"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1649"
                                                                    d="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMask01hexcgj)"
                                                                    pathTo="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 Z"
                                                                    pathFrom="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 169.23309375000002 82.349 Z"
                                                                    cy="82.348" cx="218.6000859375" j="3"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1655"
                                                                    d="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMask01hexcgj)"
                                                                    pathTo="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 Z"
                                                                    pathFrom="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 219.6000859375 82.349 Z"
                                                                    cy="82.348" cx="268.967078125" j="4"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <g id="SvgjsG1628"
                                                                    class="apexcharts-bar-goals-markers"
                                                                    style="pointer-events: none">
                                                                    <g id="SvgjsG1630"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMask01hexcgj)">
                                                                    </g>
                                                                    <g id="SvgjsG1636"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMask01hexcgj)">
                                                                    </g>
                                                                    <g id="SvgjsG1642"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMask01hexcgj)">
                                                                    </g>
                                                                    <g id="SvgjsG1648"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMask01hexcgj)">
                                                                    </g>
                                                                    <g id="SvgjsG1654"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMask01hexcgj)">
                                                                    </g>
                                                                </g>
                                                                <g id="SvgjsG1629"
                                                                    class="apexcharts-bar-shadows apexcharts-hidden-element-shown"
                                                                    style="pointer-events: none"></g>
                                                            </g>
                                                            <g id="SvgjsG1627"
                                                                class="apexcharts-datalabels apexcharts-hidden-element-shown"
                                                                data:realIndex="0">
                                                                <g id="SvgjsG1633" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1635"
                                                                        font-family="inherit" x="24.18349609375"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="24.18349609375" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1639" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1641"
                                                                        font-family="inherit" x="74.55048828125001"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="74.55048828125001" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1645" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1647"
                                                                        font-family="inherit" x="124.91748046875003"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="124.91748046875003" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1651" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1653"
                                                                        font-family="inherit" x="175.28447265625002"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="175.28447265625002" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1657" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1659"
                                                                        font-family="inherit" x="225.65146484375"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="225.65146484375" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                            </g>
                                                        </g>
                                                        <g id="SvgjsG1663" class="apexcharts-grid-borders">
                                                            <line id="SvgjsLine1664" x1="0" y1="0"
                                                                x2="251.8349609375" y2="0"
                                                                stroke="#dbdfe9" stroke-dasharray="5"
                                                                stroke-linecap="butt" class="apexcharts-gridline">
                                                            </line>
                                                            <line id="SvgjsLine1665" x1="0" y1="82.348"
                                                                x2="251.8349609375" y2="82.348"
                                                                stroke="#dbdfe9" stroke-dasharray="5"
                                                                stroke-linecap="butt" class="apexcharts-gridline">
                                                            </line>
                                                        </g>
                                                        <line id="SvgjsLine1668" x1="0" y1="0"
                                                            x2="251.8349609375" y2="0" stroke="#b6b6b6"
                                                            stroke-dasharray="0" stroke-width="1"
                                                            stroke-linecap="butt" class="apexcharts-ycrosshairs">
                                                        </line>
                                                        <line id="SvgjsLine1669" x1="0" y1="0"
                                                            x2="251.8349609375" y2="0"
                                                            stroke-dasharray="0" stroke-width="0"
                                                            stroke-linecap="butt"
                                                            class="apexcharts-ycrosshairs-hidden"></line>
                                                        <g id="SvgjsG1670" class="apexcharts-xaxis"
                                                            transform="translate(0, 0)">
                                                            <g id="SvgjsG1671" class="apexcharts-xaxis-texts-g"
                                                                transform="translate(0, -4)"><text
                                                                    id="SvgjsText1673" font-family="inherit"
                                                                    x="25.18349609375" y="111.348"
                                                                    text-anchor="middle" dominant-baseline="auto"
                                                                    font-size="11px" font-weight="400"
                                                                    fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1674">FRA</tspan>
                                                                    <title>FRA</title>
                                                                </text><text id="SvgjsText1676"
                                                                    font-family="inherit" x="75.55048828125001"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1677">HAM</tspan>
                                                                    <title>HAM</title>
                                                                </text><text id="SvgjsText1679"
                                                                    font-family="inherit" x="125.91748046875003"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1680">DUS</tspan>
                                                                    <title>DUS</title>
                                                                </text><text id="SvgjsText1682"
                                                                    font-family="inherit" x="176.28447265625002"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1683">MUC</tspan>
                                                                    <title>MUC</title>
                                                                </text><text id="SvgjsText1685"
                                                                    font-family="inherit" x="226.65146484375"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1686">STR</tspan>
                                                                    <title>STR</title>
                                                                </text></g>
                                                        </g>
                                                        <g id="SvgjsG1695" class="apexcharts-yaxis-annotations">
                                                        </g>
                                                        <g id="SvgjsG1696" class="apexcharts-xaxis-annotations">
                                                        </g>
                                                        <g id="SvgjsG1697" class="apexcharts-point-annotations">
                                                        </g>
                                                    </g>
                                                </svg>
                                                <div class="apexcharts-tooltip apexcharts-theme-light">
                                                    <div class="apexcharts-tooltip-title"
                                                        style="font-family: inherit; font-size: 12px;"></div>
                                                    <div class="apexcharts-tooltip-series-group" style="order: 1;">
                                                        <span class="apexcharts-tooltip-marker"
                                                            style="background-color: rgb(50, 121, 245);"></span>
                                                        <div class="apexcharts-tooltip-text"
                                                            style="font-family: inherit; font-size: 12px;">
                                                            <div class="apexcharts-tooltip-y-group"><span
                                                                    class="apexcharts-tooltip-text-y-label"></span><span
                                                                    class="apexcharts-tooltip-text-y-value"></span>
                                                            </div>
                                                            <div class="apexcharts-tooltip-goals-group"><span
                                                                    class="apexcharts-tooltip-text-goals-label"></span><span
                                                                    class="apexcharts-tooltip-text-goals-value"></span>
                                                            </div>
                                                            <div class="apexcharts-tooltip-z-group"><span
                                                                    class="apexcharts-tooltip-text-z-label"></span><span
                                                                    class="apexcharts-tooltip-text-z-value"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light">
                                                    <div class="apexcharts-yaxistooltip-text"></div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col px-0">
                                        <h4 class="ps-5">Above 1 hr</h4>
                                        <div id="kt_charts_widget_38chart_3" class="h-150px w-325px"
                                            style="min-height: 165px;">
                                            <div id="apexchartsvgnfwr4jk"
                                                class="apexcharts-canvas apexchartsvgnfwr4jk apexcharts-theme-light"
                                                style="width: 325px; height: 150px;"><svg id="SvgjsSvg1698"
                                                    width="325" height="150"
                                                    xmlns="http://www.w3.org/2000/svg" version="1.1"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink"
                                                    xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg"
                                                    xmlns:data="ApexChartsNS" transform="translate(0, 0)"
                                                    style="background: transparent;">
                                                    <foreignObject x="0" y="0" width="325" height="150">
                                                        <div class="apexcharts-legend"
                                                            xmlns="http://www.w3.org/1999/xhtml"
                                                            style="max-height: 75px;"></div>
                                                    </foreignObject>
                                                    <g id="SvgjsG1772" class="apexcharts-yaxis" rel="0"
                                                        transform="translate(33.1650390625, 0)">
                                                        <g id="SvgjsG1773" class="apexcharts-yaxis-texts-g">
                                                            <text id="SvgjsText1775" font-family="inherit" x="20"
                                                                y="31.1" text-anchor="end" dominant-baseline="auto"
                                                                font-size="11px" font-weight="400" fill="#99a1b7"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1776">Infinity</tspan>
                                                                <title>Infinity</title>
                                                            </text><text id="SvgjsText1778" font-family="inherit"
                                                                x="20" y="113.448" text-anchor="end"
                                                                dominant-baseline="auto" font-size="11px"
                                                                font-weight="400" fill="#99a1b7"
                                                                class="apexcharts-text apexcharts-yaxis-label "
                                                                style="font-family: inherit;">
                                                                <tspan id="SvgjsTspan1779">0</tspan>
                                                                <title>0</title>
                                                            </text>
                                                        </g>
                                                    </g>
                                                    <g id="SvgjsG1700" class="apexcharts-inner apexcharts-graphical"
                                                        transform="translate(63.1650390625, 30)">
                                                        <defs id="SvgjsDefs1699">
                                                            <linearGradient id="SvgjsLinearGradient1703"
                                                                x1="0" y1="0" x2="0"
                                                                y2="1">
                                                                <stop id="SvgjsStop1704" stop-opacity="0"
                                                                    stop-color="rgba(216,227,240,0)" offset="0">
                                                                </stop>
                                                                <stop id="SvgjsStop1705" stop-opacity="0"
                                                                    stop-color="rgba(190,209,230,0)" offset="1">
                                                                </stop>
                                                                <stop id="SvgjsStop1706" stop-opacity="0"
                                                                    stop-color="rgba(190,209,230,0)" offset="1">
                                                                </stop>
                                                            </linearGradient>
                                                            <clipPath id="gridRectMaskvgnfwr4jk">
                                                                <rect id="SvgjsRect1708" width="257.8349609375"
                                                                    height="84.348" x="-3" y="-1" rx="0"
                                                                    ry="0" opacity="1" stroke-width="0"
                                                                    stroke="none" stroke-dasharray="0"
                                                                    fill="#fff"></rect>
                                                            </clipPath>
                                                            <clipPath id="forecastMaskvgnfwr4jk"></clipPath>
                                                            <clipPath id="nonForecastMaskvgnfwr4jk"></clipPath>
                                                            <clipPath id="gridRectMarkerMaskvgnfwr4jk">
                                                                <rect id="SvgjsRect1709" width="255.8349609375"
                                                                    height="86.348" x="-2" y="-2" rx="0"
                                                                    ry="0" opacity="1" stroke-width="0"
                                                                    stroke="none" stroke-dasharray="0"
                                                                    fill="#fff"></rect>
                                                            </clipPath>
                                                        </defs>
                                                        <rect id="SvgjsRect1707" width="14.102757812500002"
                                                            height="82.348" x="0" y="0" rx="0"
                                                            ry="0" opacity="1" stroke-width="0"
                                                            stroke-dasharray="3"
                                                            fill="url(#SvgjsLinearGradient1703)"
                                                            class="apexcharts-xcrosshairs" y2="82.348"
                                                            filter="none" fill-opacity="0.9"></rect>
                                                        <g id="SvgjsG1745" class="apexcharts-grid">
                                                            <g id="SvgjsG1746"
                                                                class="apexcharts-gridlines-horizontal"></g>
                                                            <g id="SvgjsG1747"
                                                                class="apexcharts-gridlines-vertical"></g>
                                                            <line id="SvgjsLine1752" x1="0" y1="82.348"
                                                                x2="251.8349609375" y2="82.348"
                                                                stroke="transparent" stroke-dasharray="0"
                                                                stroke-linecap="butt">
                                                            </line>
                                                            <line id="SvgjsLine1751" x1="0" y1="1"
                                                                x2="0" y2="82.348" stroke="transparent"
                                                                stroke-dasharray="0" stroke-linecap="butt"></line>
                                                        </g>
                                                        <g id="SvgjsG1710"
                                                            class="apexcharts-bar-series apexcharts-plot-series">
                                                            <g id="SvgjsG1711" class="apexcharts-series"
                                                                rel="1" seriesName="Abovex1xhr"
                                                                data:realIndex="0">
                                                                <path id="SvgjsPath1716"
                                                                    d="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMaskvgnfwr4jk)"
                                                                    pathTo="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 Z"
                                                                    pathFrom="M 18.1321171875 82.349 L 18.1321171875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 32.234875 82.349 L 18.1321171875 82.349 Z"
                                                                    cy="82.348" cx="67.499109375" j="0"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1722"
                                                                    d="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMaskvgnfwr4jk)"
                                                                    pathTo="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 Z"
                                                                    pathFrom="M 68.499109375 82.349 L 68.499109375 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 82.6018671875 82.349 L 68.499109375 82.349 Z"
                                                                    cy="82.348" cx="117.8661015625" j="1"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1728"
                                                                    d="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMaskvgnfwr4jk)"
                                                                    pathTo="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 Z"
                                                                    pathFrom="M 118.8661015625 82.349 L 118.8661015625 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 132.96885937500002 82.349 L 118.8661015625 82.349 Z"
                                                                    cy="82.348" cx="168.23309375000002" j="2"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1734"
                                                                    d="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMaskvgnfwr4jk)"
                                                                    pathTo="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 Z"
                                                                    pathFrom="M 169.23309375000002 82.349 L 169.23309375000002 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 183.3358515625 82.349 L 169.23309375000002 82.349 Z"
                                                                    cy="82.348" cx="218.6000859375" j="3"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <path id="SvgjsPath1740"
                                                                    d="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 Z"
                                                                    fill="none" fill-opacity="1"
                                                                    stroke-opacity="1" stroke-linecap="round"
                                                                    stroke-width="0" stroke-dasharray="0"
                                                                    class="apexcharts-bar-area" index="0"
                                                                    clip-path="url(#gridRectMaskvgnfwr4jk)"
                                                                    pathTo="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 Z"
                                                                    pathFrom="M 219.6000859375 82.349 L 219.6000859375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 233.70284375 82.349 L 219.6000859375 82.349 Z"
                                                                    cy="82.348" cx="268.967078125" j="4"
                                                                    val="0" barHeight="0"
                                                                    barWidth="14.102757812500002"></path>
                                                                <g id="SvgjsG1713"
                                                                    class="apexcharts-bar-goals-markers"
                                                                    style="pointer-events: none">
                                                                    <g id="SvgjsG1715"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMaskvgnfwr4jk)">
                                                                    </g>
                                                                    <g id="SvgjsG1721"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMaskvgnfwr4jk)">
                                                                    </g>
                                                                    <g id="SvgjsG1727"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMaskvgnfwr4jk)">
                                                                    </g>
                                                                    <g id="SvgjsG1733"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMaskvgnfwr4jk)">
                                                                    </g>
                                                                    <g id="SvgjsG1739"
                                                                        className="apexcharts-bar-goals-groups"
                                                                        class="apexcharts-hidden-element-shown"
                                                                        clip-path="url(#gridRectMarkerMaskvgnfwr4jk)">
                                                                    </g>
                                                                </g>
                                                                <g id="SvgjsG1714"
                                                                    class="apexcharts-bar-shadows apexcharts-hidden-element-shown"
                                                                    style="pointer-events: none"></g>
                                                            </g>
                                                            <g id="SvgjsG1712"
                                                                class="apexcharts-datalabels apexcharts-hidden-element-shown"
                                                                data:realIndex="0">
                                                                <g id="SvgjsG1718" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1720"
                                                                        font-family="inherit" x="24.18349609375"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="24.18349609375" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1724" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1726"
                                                                        font-family="inherit" x="74.55048828125001"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="74.55048828125001" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1730" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1732"
                                                                        font-family="inherit" x="124.91748046875003"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="124.91748046875003" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1736" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1738"
                                                                        font-family="inherit" x="175.28447265625002"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="175.28447265625002" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                                <g id="SvgjsG1742" class="apexcharts-data-labels"
                                                                    transform="rotate(0)"><text id="SvgjsText1744"
                                                                        font-family="inherit" x="225.65146484375"
                                                                        y="68.348" text-anchor="middle"
                                                                        dominant-baseline="auto" font-size="11px"
                                                                        font-weight="600" fill="#071437"
                                                                        class="apexcharts-datalabel"
                                                                        cx="225.65146484375" cy="68.348"
                                                                        style="font-family: inherit;">0</text></g>
                                                            </g>
                                                        </g>
                                                        <g id="SvgjsG1748" class="apexcharts-grid-borders">
                                                            <line id="SvgjsLine1749" x1="0" y1="0"
                                                                x2="251.8349609375" y2="0"
                                                                stroke="#dbdfe9" stroke-dasharray="5"
                                                                stroke-linecap="butt" class="apexcharts-gridline">
                                                            </line>
                                                            <line id="SvgjsLine1750" x1="0" y1="82.348"
                                                                x2="251.8349609375" y2="82.348"
                                                                stroke="#dbdfe9" stroke-dasharray="5"
                                                                stroke-linecap="butt" class="apexcharts-gridline">
                                                            </line>
                                                        </g>
                                                        <line id="SvgjsLine1753" x1="0" y1="0"
                                                            x2="251.8349609375" y2="0" stroke="#b6b6b6"
                                                            stroke-dasharray="0" stroke-width="1"
                                                            stroke-linecap="butt" class="apexcharts-ycrosshairs">
                                                        </line>
                                                        <line id="SvgjsLine1754" x1="0" y1="0"
                                                            x2="251.8349609375" y2="0"
                                                            stroke-dasharray="0" stroke-width="0"
                                                            stroke-linecap="butt"
                                                            class="apexcharts-ycrosshairs-hidden"></line>
                                                        <g id="SvgjsG1755" class="apexcharts-xaxis"
                                                            transform="translate(0, 0)">
                                                            <g id="SvgjsG1756" class="apexcharts-xaxis-texts-g"
                                                                transform="translate(0, -4)"><text
                                                                    id="SvgjsText1758" font-family="inherit"
                                                                    x="25.18349609375" y="111.348"
                                                                    text-anchor="middle" dominant-baseline="auto"
                                                                    font-size="11px" font-weight="400"
                                                                    fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1759">FRA</tspan>
                                                                    <title>FRA</title>
                                                                </text><text id="SvgjsText1761"
                                                                    font-family="inherit" x="75.55048828125001"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1762">HAM</tspan>
                                                                    <title>HAM</title>
                                                                </text><text id="SvgjsText1764"
                                                                    font-family="inherit" x="125.91748046875003"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1765">DUS</tspan>
                                                                    <title>DUS</title>
                                                                </text><text id="SvgjsText1767"
                                                                    font-family="inherit" x="176.28447265625002"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1768">MUC</tspan>
                                                                    <title>MUC</title>
                                                                </text><text id="SvgjsText1770"
                                                                    font-family="inherit" x="226.65146484375"
                                                                    y="111.348" text-anchor="middle"
                                                                    dominant-baseline="auto" font-size="11px"
                                                                    font-weight="400" fill="#99a1b7"
                                                                    class="apexcharts-text apexcharts-xaxis-label "
                                                                    style="font-family: inherit;">
                                                                    <tspan id="SvgjsTspan1771">STR</tspan>
                                                                    <title>STR</title>
                                                                </text></g>
                                                        </g>
                                                        <g id="SvgjsG1780" class="apexcharts-yaxis-annotations">
                                                        </g>
                                                        <g id="SvgjsG1781" class="apexcharts-xaxis-annotations">
                                                        </g>
                                                        <g id="SvgjsG1782" class="apexcharts-point-annotations">
                                                        </g>
                                                    </g>
                                                </svg>
                                                <div class="apexcharts-tooltip apexcharts-theme-light">
                                                    <div class="apexcharts-tooltip-title"
                                                        style="font-family: inherit; font-size: 12px;"></div>
                                                    <div class="apexcharts-tooltip-series-group" style="order: 1;">
                                                        <span class="apexcharts-tooltip-marker"
                                                            style="background-color: rgb(255, 65, 129);"></span>
                                                        <div class="apexcharts-tooltip-text"
                                                            style="font-family: inherit; font-size: 12px;">
                                                            <div class="apexcharts-tooltip-y-group"><span
                                                                    class="apexcharts-tooltip-text-y-label"></span><span
                                                                    class="apexcharts-tooltip-text-y-value"></span>
                                                            </div>
                                                            <div class="apexcharts-tooltip-goals-group"><span
                                                                    class="apexcharts-tooltip-text-goals-label"></span><span
                                                                    class="apexcharts-tooltip-text-goals-value"></span>
                                                            </div>
                                                            <div class="apexcharts-tooltip-z-group"><span
                                                                    class="apexcharts-tooltip-text-z-label"></span><span
                                                                    class="apexcharts-tooltip-text-z-value"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light">
                                                    <div class="apexcharts-yaxistooltip-text"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Chart widget -->
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="attendance">
                        <div class="card card-flush h-lg-100 h-100">
                            <!--begin::Header-->
                            <div class="card-header px-5 align-items-center">
                                <!--begin::Title-->
                                <h3 class="card-title text-gray-800 fw-bold">Attendence</h3>
                                <p class="text-muted fw-semibold mt-1">
                                    11 Apr 2025 - 17 Apr 2025
                                </p>

                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-0 px-3 max-height-scrool">
                                <div class="d-flex justify-content-center">
                                    <span class="text-dark fw-bold fs-6">No records available</span>
                                </div>
                                <table class="table p-2 border-0">
                                    <thead>
                                        <tr>
                                            <th class="fw-bold text-center px-2 pt-0">
                                                Date
                                            </th>
                                            <th class="fw-bold text-center px-2 pt-0">
                                                IN
                                            </th>
                                            <th class="fw-bold text-center px-2 pt-0">
                                                OUT
                                            </th>
                                            <th class="fw-bold text-center px-2 pt-0">
                                                Total
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Display message if no records are available -->

                                    </tbody>
                                </table>
                            </div>

                            <!--end::Body-->
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="otp_by_airline_departure">
                        <div class=" h-md-100" id="otp_by_airline">
                            <div class="card card-flush h-md-100 mb-5 mb-xl-10 ">
                                <!--begin::Header-->
                                <div class="card-header px-lg-5 pt-0">
                                    <h3 class="card-title align-items-start flex-column">
                                        <div class="card-label fw-bold text-dark me-0">OTP By Airline - <div
                                                class="d-inline-block text-start text-nowrap ToggleCell cursor-pointer">
                                                <span class="ToggleText">Departure</span>
                                                <select class="form-control ToggleDropdown d-none">
                                                    <option value="Arrival">Arrival</option>
                                                    <option value="Departure">Departure</option>
                                                </select>
                                            </div>
                                        </div>
                                    </h3>
                                    <p class="text-muted fw-semibold mt-1">
                                        11 Apr 2025 - 17 Apr 2025
                                    </p>
                                </div>
                                <div class="tab-content mt-2">
                                    <div class="tab-pane fade" id="arrival-pane">

                                        <span class="text-gray-400 mt-1 fw-semibold fs-6">Total :
                                            383 Flights</span>
                                        <div class="card-body px-xxl-54 px-lg-0 max-height-scrool pb-3">


                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/airline_1744202098.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        108 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/IB.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        65 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/VY.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        40 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/airline_1740560632.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        39 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/EI.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        34 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/AI.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        18 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/TU.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        15 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/UX.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        13 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/SK LOGO.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        7 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/EY.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        7 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/airline_1737706398.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        6 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/WY.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        6 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/MS.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        5 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/AC.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        5 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/airline_1730589388.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        4 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/airline_1739611749.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        4 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/airline_1740218317.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        3 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/AH.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        2 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/gpx.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        1 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                            <div class="d-flex flex-stack">
                                                <div class="d-flex flex-column align-items-center me-0">
                                                    <img class="ops-airline-logo w-80px"
                                                        src="http://ams.test/storage/airline_img/NE.png">
                                                    <span class="text-gray-600 fw-semibold w-100px mt-2 ps-3">
                                                        1 Flights
                                                    </span>
                                                </div>

                                                <div class="progressBars" style="width: 70%">
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            On time
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-green"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 15 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-blue" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Within 30 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-orange"
                                                                    role="progressbar" style="width: 0%"
                                                                    aria-valuenow="0" aria-valuemin="0"
                                                                    aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex align-items-center w-100 float-end justify-content-between mt-2">
                                                        <span class="text-gray-500 fw-semibold pe-3 w-100px">
                                                            Above 60 min
                                                        </span>
                                                        <div class="w-xxl-85px w-lg-60px w-xl-60px">
                                                            <div class="text-gray-500 fw-semibold text-center fs-9">
                                                                0%
                                                            </div>
                                                            <div class="progress h-6px w-100 me-3">
                                                                <div class="progress-bar bg-pink" role="progressbar"
                                                                    style="width: 0%" aria-valuenow="0"
                                                                    aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-35px">
                                                            <span class="text-gray-500 fw-semibold ms-3">
                                                                0
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="separator separator-dashed my-3"></div>
                                            <!--end::Separator-->
                                        </div>

                                    </div>
                                    <div class="tab-pane fade show active" id="departure-pane">

                                        <span class="text-gray-400 mt-1 fw-semibold fs-6">Total :
                                            0 Flights</span>
                                        <div class="card-body px-xxl-54 px-lg-0 max-height-scrool pb-3">

                                        </div>
                                    </div>
                                </div>

                                <!--end::Body-->
                            </div>
                            <!--end::Chart Widget 35-->
                        </div>
                    </div>
                    <div class="col-xl-8 mb-md-2 mb-xl-4" id="total_searched_flights">
                        <!--begin::Card widget 17-->
                        <div class="card card-flush h-md-100 mb-5 mb-xl-10">
                            <!--begin::Header-->
                            <div class="card-header px-5 pt-0">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-gray-900">Total Searched Flights</span>
                                    <span class="text-gray-500 mt-1 fw-semibold fs-6">2736 Flights</span>
                                </h3>
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-0 px-3">

                                <!-- Nav tabs -->
                                <ul class="nav d-flex justify-content-between mb-3 mx-1" role="tablist">
                                    <!--begin::Item-->
                                    <li class="nav-item mb-3 h-40px w-sm-100px w-lg-150px w-xxl-200px"
                                        role="presentation">
                                        <!--begin::Link-->
                                        <a class="nav-link btn flex-center  btn-color-gray-600 rounded-2 p-1 active"
                                            data-bs-toggle="tab" id="fltDelayTab1" href="#fltDelayTab"
                                            role="tab" aria-selected="true">
                                            <h3 class=" card-title align-items-start text-center flex-column fs-6">
                                                <span class="card-label fw-bold text-dark">322/2736</span><br>
                                                <span class="text-dark mt-1 fw-semibold fs-8">Flights Delay</span>
                                            </h3>
                                        </a>
                                        <!--end::Link-->
                                    </li>
                                    <!--end::Item-->
                                    <!--begin::Item-->
                                    <li class="nav-item mb-3 h-40px w-sm-100px w-lg-150px w-xxl-200px"
                                        role="presentation">
                                        <!--begin::Link-->
                                        <a class="nav-link btn flex-center  btn-color-gray-600 rounded-2 p-1"
                                            data-bs-toggle="tab" id="fltAvgDelayTab1" href="#fltAvgDelayTab"
                                            role="tab" tabindex="-1" aria-selected="false">
                                            <h3 class=" card-title align-items-start text-center flex-column fs-6">
                                                <span class="card-label fw-bold text-dark">23 min</span><br>
                                                <span class="text-dark mt-1 fw-semibold fs-8">Average Delay
                                                    Time</span>
                                            </h3>
                                        </a>
                                        <!--end::Link-->
                                    </li>
                                    <!--end::Item-->
                                    <!--begin::Item-->
                                    <li class="nav-item mb-3 h-40px w-sm-100px w-lg-150px w-xxl-200px"
                                        role="presentation">
                                        <!--begin::Link-->
                                        <a class="nav-link btn flex-center text-center btn-color-gray-600 rounded-2 p-1"
                                            data-bs-toggle="tab" id="fltScheduleTab1" role="tab"
                                            href="#fltScheduleTab" aria-selected="false" tabindex="-1">
                                            <h3 class=" card-title align-items-start flex-column fs-6">
                                                <span class="card-label fw-bold text-dark">82.8%</span><br>
                                                <span class="text-dark mt-1 fw-semibold fs-8">On Schedule %</span>
                                            </h3>
                                        </a>
                                        <!--end::Link-->
                                    </li>
                                    <!--end::Item-->
                                </ul>
                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <div class="tab-pane fade active show" id="fltDelayTab" role="tabpanel"
                                        aria-labelledby="fltDelayTab1">
                                        <div class="row align-items-center mx-0 w-100">
                                            <!--begin::Col-->
                                            <div class="col-6 px-0">
                                                <!--begin::Labels-->
                                                <div class="d-flex flex-column content-justify-center">
                                                    <!--begin::Label-->
                                                    <div class="d-flex fs-6 fw-semibold align-items-center">
                                                        <!--begin::Bullet-->
                                                        <div class="bullet bg-green me-3"
                                                            style="border-radius: 3px;width: 12px;height: 12px">
                                                        </div>
                                                        <!--end::Bullet-->

                                                        <!--begin::Label-->
                                                        <div class="fs-5 fw-bold text-gray-600 me-5">On-Time:
                                                        </div>
                                                        <!--end::Label-->

                                                        <!--begin::Stats-->
                                                        <div class="ms-auto fw-bolder text-gray-700 text-end">
                                                            72.56%</div>
                                                        <!--end::Stats-->
                                                    </div>
                                                    <!--end::Label-->

                                                    <!--begin::Label-->
                                                    <div class="d-flex fs-6 fw-semibold align-items-center my-4">
                                                        <!--begin::Bullet-->
                                                        <div class="bullet bg-blue me-3"
                                                            style="border-radius: 3px;width: 12px;height: 12px">
                                                        </div>
                                                        <!--end::Bullet-->

                                                        <!--begin::Label-->
                                                        <div class="fs-5 fw-bold text-gray-600 me-5">Controllable
                                                            Delays:</div>
                                                        <!--end::Label-->

                                                        <!--begin::Stats-->
                                                        <div class="ms-auto fw-bolder text-gray-700 text-end">
                                                            29.34%</div>
                                                        <!--end::Stats-->
                                                    </div>
                                                    <!--end::Label-->

                                                    <!--begin::Label-->
                                                    <div class="d-flex fs-6 fw-semibold align-items-center">
                                                        <!--begin::Bullet-->
                                                        <div class="bullet me-3"
                                                            style="border-radius: 3px;background-color: #E4E6EF;width: 12px;height: 12px">
                                                        </div>
                                                        <!--end::Bullet-->

                                                        <!--begin::Label-->
                                                        <div class="fs-5 fw-bold text-gray-600 me-5">
                                                            Uncontrollable Delays:</div>
                                                        <!--end::Label-->

                                                        <!--begin::Stats-->
                                                        <div class="ms-auto fw-bolder text-gray-700 text-end">
                                                            17.83%</div>
                                                        <!--end::Stats-->
                                                    </div>
                                                    <!--end::Label-->
                                                </div>
                                                <!--end::Labels-->
                                            </div>
                                            <!--end::Col-->

                                            <!--begin::Col-->
                                            <div class="col-6 d-flex justify-content-end ps-0 pe-10">
                                                <!--begin::Chart-->
                                                <div id="kt_card_widget_19_chart" class="min-h-auto h-150px w-150px"
                                                    data-kt-size="150" data-kt-line="25">
                                                    <span></span><canvas height="150" width="150"></canvas>
                                                </div>
                                                <!--end::Chart-->
                                            </div>
                                            <!--end::Col-->
                                        </div>

                                    </div>
                                    <div class="tab-pane fade" id="fltAvgDelayTab" role="tabpanel"
                                        aria-labelledby="fltAvgDelayTab1">.,,,,.</div>
                                    <div class="tab-pane fade" id="fltScheduleTab" role="tabpanel"
                                        aria-labelledby="fltScheduleTab1">......................</div>
                                </div>
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Card widget 17-->
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 " id="current_affairs">
                        <!--begin::Chart Widget 35-->
                        <div class="card card-flush  h-md-100 ">
                            <!--begin::Header-->
                            <div class="card-header px-6 pt-0">
                                <!--begin::Title-->
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-dark me-0">Current Affairs</span>

                                </h3>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body px-6 py-1 max-height-scrool">
                                <span class=" fw-semibold text-dark me-0 fs-7">Updated : Dec 22, 2023</span><br>
                                <span class="card-label fw-bold text-dark me-0 fs-5 my-10">Boeing delivers first
                                    Dreamliner to
                                    China
                                    since 2019: flight data</span>
                                <p>A 787-9 for Juneyao Airlines, a privately owned Chinese carrier, took off from
                                    Everett Paine
                                    Field in Washington state at 11:24 a.m. Pacific Time and headed toward Shanghai,
                                    data from
                                    Flightradar 24 showed.
                                </p>
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Chart Widget 35-->
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4 " id="quick_links">
                        <!--begin::Chart Widget 35-->
                        <div class="card card-flush  h-md-100 ">
                            <!--begin::Header-->
                            <div class="card-header px-5 pt-0">
                                <!--begin::Title-->
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-dark me-0">Quick Links</span>

                                </h3>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <div class="card-body px-5 py-1 max-height-scrool">
                                <!--begin::Item-->
                                <div class="d-flex flex-stack">
                                    <!--begin::Section-->
                                    <a href="#" class="text-primary fw-semibold fs-6 me-2">Access
                                        Emails</a>
                                    <!--end::Section-->

                                    <!--begin::Action-->
                                    <button type="button"
                                        class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end"
                                        fdprocessedid="ce88le">
                                        <i class="ki-duotone ki-exit-right-corner fs-2"><span
                                                class="path1"></span><span class="path2"></span></i></button>
                                    <!--end::Action-->
                                </div>
                                <!--end::Item-->

                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-3"></div>
                                <!--end::Separator-->

                                <!--begin::Item-->
                                <div class="d-flex flex-stack">
                                    <!--begin::Section-->
                                    <a href="#" class="text-primary fw-semibold fs-6 me-2">Instagram
                                        Followers</a>
                                    <!--end::Section-->

                                    <!--begin::Action-->
                                    <button type="button"
                                        class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end"
                                        fdprocessedid="uz2i3t">
                                        <i class="ki-duotone ki-exit-right-corner fs-2"><span
                                                class="path1"></span><span class="path2"></span></i></button>
                                    <!--end::Action-->
                                </div>
                                <!--end::Item-->

                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-3"></div>
                                <!--end::Separator-->

                                <!--begin::Item-->
                                <div class="d-flex flex-stack">
                                    <!--begin::Section-->
                                    <a href="#" class="text-primary fw-semibold fs-6 me-2">Google Ads
                                        CPC</a>
                                    <!--end::Section-->

                                    <!--begin::Action-->
                                    <button type="button"
                                        class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end"
                                        fdprocessedid="izzkts">
                                        <i class="ki-duotone ki-exit-right-corner fs-2"><span
                                                class="path1"></span><span class="path2"></span></i></button>
                                    <!--end::Action-->
                                </div>
                                <!--end::Item-->


                            </div>
                        </div>
                        <!--end::Chart Widget 35-->
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="today_tasks">
                        <!--begin::Card widget 17-->
                        <div class="card card-flush  h-md-100">
                            <!--begin::Header-->
                            <div class="card-header px-5 pt-0">
                                <!--begin::Title-->
                                <div class="card-title d-flex flex-column">
                                    <!--begin::Info-->
                                    <div class="d-flex align-items-center">
                                        <!--begin::Currency-->
                                        <span class="fs-4 fw-semibold text-gray-400 me-1 align-self-start"></span>
                                        <!--end::Currency-->
                                        <!--begin::Amount-->
                                        <span class="card-label fw-bold text-dark me-0">Today Tasks</span>
                                        <!--end::Amount-->
                                        <!--begin::Badge-->

                                        <!--end::Badge-->
                                    </div>
                                    <!--end::Info-->
                                    <!--begin::Subtitle-->
                                    <!--end::Subtitle-->
                                </div>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-0 px-5 max-height-scrool">
                                <!--begin::Item-->
                                <div class="d-flex justify-content-between align-item-center">
                                    <!--begin::Section-->
                                    <a class="text-dark fw-bold fs-6 me-2">No.</a>
                                    <a class="text-dark fw-bold fs-6 me-2">Subject</a>

                                    <a class="text-dark fw-bold fs-6 me-2">Detail</a>
                                    <!--end::Section-->
                                </div>
                                <!--end::Item-->
                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-3"></div>
                                <!--end::Separator-->
                                <!--begin::Item-->
                                <div class="d-flex flex-stack">
                                    <a class="text-dark fw-bold fs-6 me-2 w-30px">1.</a>
                                    <div class="d-flex flex-column">
                                        <a class="text-dark fw-bold fs-6 me-2 w-200px">Loading and unloading
                                            bags</a>
                                        <span class="text-gray-600 fw-semibold w-150px mt-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-calendar-plus-fill me-3"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2M8.5 8.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5a.5.5 0 0 1 1 0">
                                                </path>
                                            </svg>27 DEC 2023
                                        </span>
                                    </div>
                                    <a class="btn btn-sm bg-success px-2 py-2">View</a>
                                </div>
                                <!--end::Item-->
                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-3"></div>

                                <!--end::Separator-->
                                <!--begin::Item-->
                                <div class="d-flex flex-stack">
                                    <a class="text-dark fw-bold fs-6 me-2 w-30px">2.</a>
                                    <div class="d-flex flex-column">
                                        <a class="text-dark fw-bold fs-6 me-2 w-200px">Directing passengers
                                            through security</a>
                                        <span class="text-gray-600 fw-semibold w-150px mt-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-calendar-plus-fill me-3"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2M8.5 8.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5a.5.5 0 0 1 1 0">
                                                </path>
                                            </svg>27 DEC 2023
                                        </span>
                                    </div>
                                    <a class="btn btn-sm bg-success px-2 py-2">View</a>

                                </div>
                                <!--end::Item-->
                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-3"></div>
                                <!--end::Separator-->
                                <!--begin::Item-->
                                <div class="d-flex flex-stack">
                                    <a class="text-dark fw-bold fs-6 me-2 w-30px">3.</a>
                                    <div class="d-flex flex-column">
                                        <a class="text-dark fw-bold fs-6 me-2 w-200px">Directing passengers to
                                            departure gates</a>
                                        <span class="text-gray-600 fw-semibold w-150px mt-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-calendar-plus-fill me-3"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2M8.5 8.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5a.5.5 0 0 1 1 0">
                                                </path>
                                            </svg>27 DEC 2023
                                        </span>
                                    </div>

                                    <a class="btn btn-sm bg-success px-2 py-2">View</a>
                                </div>
                                <!--end::Item-->
                                <div class="separator separator-dashed my-3"></div>

                                <div class="d-flex flex-stack">
                                    <a class="text-dark fw-bold fs-6 me-2 w-30px">1.</a>
                                    <div class="d-flex flex-column">
                                        <a class="text-dark fw-bold fs-6 me-2 w-200px">Loading and unloading
                                            bags</a>
                                        <span class="text-gray-600 fw-semibold w-150px mt-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-calendar-plus-fill me-3"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2M8.5 8.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5a.5.5 0 0 1 1 0">
                                                </path>
                                            </svg>27 DEC 2023
                                        </span>
                                    </div>
                                    <a class="btn btn-sm bg-success px-2 py-2">View</a>
                                </div>
                                <!--end::Item-->
                                <!--begin::Separator-->
                                <!--begin::Separator-->

                                <!--end::Item-->
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Card widget 17-->
                        <!--begin::Col-->
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="today_announcement">
                        <div class="card card-flush  h-md-100">
                            <!--begin::Header-->
                            <div class="card-header flex-nowrap pt-0 px-5">
                                <!--begin::Title-->
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold fs-4 text-gray-800">Today's
                                        Announcement</span>

                                </h3>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->

                            <!--begin::Body-->
                            <div class="card-body pt-0 max-height-scrool px-5">
                                <!--begin::Item-->
                                <div class="d-flex align-items-center">
                                    <a class="text-dark fw-bold fs-6 w-30px">1.</a>

                                    <div class="d-flex flex-column w-100">
                                        <div class="d-flex">
                                            <a class="text-dark fw-bold fs-5 me-2 w-100">bcvb</a>
                                            <span class="text-gray-600 fw-semibold w-100 mt-1 pe-3 text-end">
                                                07:17
                                            </span>
                                        </div>

                                        <a class="text-dark fw-semibold fs-6 me-2 w-100">
                                            vbc
                                        </a>
                                    </div>
                                </div>
                                <!--end::Item-->

                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-3"></div>
                                <!--end::Separator-->
                            </div>
                            <!--end::Body-->

                            <!--end::Item-->
                        </div>
                        <!--end::Body-->
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="calender">
                        <!--begin::Table widget 14-->
                        <div class="card card-flush  h-md-100">
                            <!--begin::Header-->
                            <div class="card-header border-0 pt-0 px-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-gray-900">Calender</span>


                                </h3>

                                <!--begin::Toolbar-->

                                <!--end::Toolbar-->
                            </div>
                            <!--end::Header-->

                            <!--begin::Body-->
                            <div class="card-body pt-0 px-0 pb-0 max-height-scrool">
                                <!--begin::Nav-->
                                <ul class="nav nav-stretch nav-pills nav-pills-custom nav-pills-active-custom d-flex justify-content-between mb-8 px-5"
                                    role="tablist">
                                    <!--begin::Nav item-->
                                    <li class="nav-item p-0 ms-0 h-45px" role="presentation">
                                        <!--begin::Date-->
                                        <a class="nav-link btn d-flex flex-column flex-center rounded-pill min-w-45px py-4 px-3  "
                                            data-bs-toggle="tab" href="#kt_timeline_widget_3_tab_content_1"
                                            aria-selected="false" tabindex="-1" role="tab">
                                            <span class="fs-7 fw-bold text-dark">Tu</span>
                                            <span class="fs-6 fw-bold text-dark">23</span>
                                        </a>
                                        <!--end::Date-->
                                    </li>
                                    <!--end::Nav item-->
                                    <!--begin::Nav item-->
                                    <li class="nav-item p-0 ms-0 h-45px" role="presentation">
                                        <!--begin::Date-->
                                        <a class="nav-link btn d-flex flex-column flex-center rounded-pill min-w-45px py-4 px-3  "
                                            data-bs-toggle="tab" href="#kt_timeline_widget_3_tab_content_4"
                                            aria-selected="false" tabindex="-1" role="tab">
                                            <span class="fs-7 fw-bold text-dark">Tu</span>
                                            <span class="fs-6 fw-bold text-dark">23</span>
                                        </a>
                                        <!--end::Date-->
                                    </li>
                                    <!--end::Nav item-->
                                    <!--begin::Nav item-->
                                    <li class="nav-item p-0 ms-0 h-45px" role="presentation">
                                        <!--begin::Date-->
                                        <a class="nav-link btn d-flex flex-column flex-center rounded-pill min-w-45px py-4 px-3  active"
                                            data-bs-toggle="tab" href="#kt_timeline_widget_3_tab_content_3"
                                            aria-selected="true" role="tab">
                                            <span class="fs-7 fw-bold text-dark">Su</span>
                                            <span class="fs-6 fw-bold text-dark">22</span>
                                        </a>
                                        <!--end::Date-->
                                    </li>
                                    <!--end::Nav item-->
                                    <!--begin::Nav item-->
                                    <li class="nav-item p-0 ms-0 h-45px" role="presentation">
                                        <!--begin::Date-->
                                        <a class="nav-link btn d-flex flex-column flex-center rounded-pill min-w-45px py-4 px-3  "
                                            data-bs-toggle="tab" href="#kt_timeline_widget_3_tab_content_4"
                                            aria-selected="false" tabindex="-1" role="tab">
                                            <span class="fs-7 fw-bold text-dark">Tu</span>
                                            <span class="fs-6 fw-bold text-dark">23</span>
                                        </a>
                                        <!--end::Date-->
                                    </li>
                                    <!--end::Nav item-->
                                    <!--begin::Nav item-->
                                    <li class="nav-item p-0 ms-0 h-45px" role="presentation">
                                        <!--begin::Date-->
                                        <a class="nav-link btn d-flex flex-column flex-center rounded-pill min-w-45px py-4 px-3  "
                                            data-bs-toggle="tab" href="#kt_timeline_widget_3_tab_content_5"
                                            aria-selected="false" tabindex="-1" role="tab">
                                            <span class="fs-7 fw-bold text-dark">Tu</span>
                                            <span class="fs-6 fw-bold text-dark">24</span>
                                        </a>
                                        <!--end::Date-->
                                    </li>
                                    <!--end::Nav item-->
                                </ul>
                                <!--end::Nav-->

                                <!--begin::Tab Content (ishlamayabdi)-->
                                <div class="tab-content mb-2 px-9">
                                    <!--begin::Tap pane-->
                                    <div class="tab-pane fade " id="kt_timeline_widget_3_tab_content_1"
                                        role="tabpanel">

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-success"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-2">
                                                    10:20 - 11:00
                                                    <span class="text-gray-500 fw-semibold fs-7">
                                                        AM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    9 Degree Project Estimation Meeting
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-warning"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-2">
                                                    12:00 - 13:40
                                                    <span class="text-gray-500 fw-semibold fs-7">
                                                        AM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    Dashboard UI/UX Design Review
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-info"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    16:30 - 17:00
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        PM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    Marketing Campaign Discussion
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->
                                    </div>
                                    <!--end::Tap pane-->
                                    <!--begin::Tap pane-->
                                    <div class="tab-pane fade " id="kt_timeline_widget_3_tab_content_2"
                                        role="tabpanel">

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-warning"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    16:30 - 17:00
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        PM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    Marketing Campaign Discussion
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-info"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    12:00 - 13:40
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        AM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    9 Degree Project Estimation Meeting
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-success"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    10:20 - 11:00
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        AM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    9 Degree Project Estimation Meeting
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->
                                    </div>
                                    <!--end::Tap pane-->
                                    <!--begin::Tap pane-->
                                    <div class="tab-pane fade show active" id="kt_timeline_widget_3_tab_content_3"
                                        role="tabpanel">

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-primary"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    10:20 - 11:00
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        AM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    9 Degree Project Estimation Meeting
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-warning"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    12:00 - 13:40
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        AM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    Marketing Campaign Discussion
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-info"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    16:30 - 17:00
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        PM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    Marketing Campaign Discussion
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->
                                    </div>
                                    <!--end::Tap pane-->
                                    <!--begin::Tap pane-->
                                    <div class="tab-pane fade " id="kt_timeline_widget_3_tab_content_4"
                                        role="tabpanel">

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-info"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    10:20 - 11:00
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        AM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    9 Degree Project Estimation Meeting
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-warning"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    16:30 - 17:00
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        PM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    Dashboard UI/UX Design Review
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-success"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    12:00 - 13:40
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        AM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    Marketing Campaign Discussion
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->
                                    </div>
                                    <!--end::Tap pane-->
                                    <!--begin::Tap pane-->
                                    <div class="tab-pane fade " id="kt_timeline_widget_3_tab_content_5"
                                        role="tabpanel">

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-danger"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    12:00 - 13:40
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        AM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    9 Dashboard UI/UX Design Review
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-warning"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    10:20 - 11:00
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        AM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    9 Degree Project Estimation Meeting
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->

                                        <!--begin::Wrapper-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Bullet-->
                                            <span data-kt-element="bullet"
                                                class="bullet bullet-vertical d-flex align-items-center min-h-55px mh-100 me-4 bg-info"></span>
                                            <!--end::Bullet-->

                                            <!--begin::Info-->
                                            <div class="flex-grow-1 me-5">
                                                <!--begin::Time-->
                                                <div class="text-gray-800 fw-semibold fs-4">
                                                    16:30 - 17:00
                                                    <span class="text-gray-500 fw-semibold fs-8">
                                                        PM </span>
                                                </div>
                                                <!--end::Time-->

                                                <!--begin::Description-->
                                                <div class="text-gray-700 fw-semibold fs-6">
                                                    Marketing Campaign Discussion
                                                </div>
                                                <!--end::Description-->

                                            </div>
                                            <!--end::Info-->

                                            <!--begin::Action-->
                                            <a href="#" class="btn btn-sm btn-success px-2 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#kt_modal_create_project">View</a>
                                            <!--end::Action-->
                                        </div>
                                        <!--end::Wrapper-->
                                    </div>
                                    <!--end::Tap pane-->

                                </div>
                                <!--end::Tab Content-->

                                <!--begin::Action-->
                                <div class="float-end d-none">
                                    <a href="#" class="btn btn-sm btn-light me-2" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_create_project">Add Lesson</a>

                                    <a href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_create_app">Call Sick for Today</a>
                                </div>
                                <!--end::Action-->
                            </div>
                            <!--end: Card Body-->
                        </div>
                        <!--end::Table widget 14-->
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="my_leaves">
                        <!--begin::List widget 26-->
                        <div class="card card-flush  h-lg-100">
                            <!--begin::Header-->
                            <div class="card-header px-5 align-items-center">
                                <!--begin::Title-->
                                <h3 class="card-title text-gray-800 fw-bold">My Leaves</h3>
                                <button data-url="" data-title="Apply for Leave" class="submitButton"
                                    data-size="lg" data-bs-toggle="modal" data-bs-target="#applyLeave"
                                    data-bs-original-title="Apply for Leave" style="width: 10rem"
                                    fdprocessedid="fsdhe">
                                    Apply For Leave
                                </button>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-0 px-3 max-height-scrool">
                                <div class="d-flex justify-content-around align-item-center">
                                    <!--begin::Section-->
                                    <a class="text-dark text-center w-75px fw-bold fs-6 me-2">Leave Type</a>
                                    <a class="text-dark text-center w-80px fw-bold fs-6 me-2">Entitlement
                                        (Days)</a>
                                    <a class="text-dark text-center w-75px fw-bold fs-6 me-2">Used (Days)</a>
                                    <a class="text-dark text-center w-75px fw-bold fs-6 me-2">Balance (Days)</a>
                                    <!--end::Section-->
                                </div>

                                <!-- Display message if no records are available -->
                                <div class="d-flex justify-content-center">
                                    <span class="text-dark fw-bold fs-6">No records available</span>
                                </div>

                                <!--end::Item-->
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::LIst widget 26-->
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 mb-md-2 mb-xl-4" id="upcoming_holidays">
                        <!--begin::Chart widget 24-->
                        <div class="card card-flush h-lg-100">
                            <!--begin::Header-->
                            <div class="card-header px-5 pb-0 pt-0">
                                <!--begin::Title-->
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-dark">Upcoming Holidays</span>
                                </h3>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body px-5 pt-0 max-height-scrool">
                                <!--begin::Header-->
                                <div class="d-flex justify-content-around align-item-center">
                                    <!--begin::Section-->
                                    <a class="text-dark fw-bold fs-6 me-2">Title</a>
                                    <a class="text-dark fw-bold fs-6 me-2">Date</a>
                                    <a class="text-dark fw-bold fs-6 me-2">Day</a>
                                    <!--end::Section-->
                                </div>
                                <!--end::Header-->

                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-3"></div>
                                <!--end::Separator-->
                                <!-- Display message if no records are available -->
                                <div class="d-flex justify-content-center">
                                    <span class="text-dark fw-bold fs-6">No records available</span>
                                </div>
                            </div>

                            <!--end::Body-->
                        </div>
                        <!--end::Chart widget 24-->
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-lg-3 col-sm-6">
                <div class="d-flex">
                    <label class="w-115px text-end pe-3">Logout Time</label>
                    <select name="logout_time" class="input rounded w-150px" required>
                        <option value="">Select Time</option>
                        <option value="15" {{ $template->logout_time == 15 ? 'selected' : '' }}>15 Minutes
                        </option>
                        <option value="30" {{ $template->logout_time == 30 ? 'selected' : '' }}>30 Minutes
                        </option>
                        <option value="45" {{ $template->logout_time == 45 ? 'selected' : '' }}>45 Minutes
                        </option>
                        <option value="60" {{ $template->logout_time == 60 ? 'selected' : '' }}>1 Hour</option>
                        <option value="120" {{ $template->logout_time == 120 ? 'selected' : '' }}>2 Hours
                        </option>
                        <option value="180" {{ $template->logout_time == 180 ? 'selected' : '' }}>3 Hours
                        </option>
                        <option value="240" {{ $template->logout_time == 240 ? 'selected' : '' }}>4 Hours
                        </option>
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="d-flex justify-content-end">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1 me-0 mt-0">Save
                        Changes<i class="fa-save fa-solid"></i></button>
                    {{-- <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary ms-2">Cancel</a> --}}
                </div>

            </div>
        </div>
    </form>

    @push('scripts')
        
        <script>
            document.addEventListener("DOMContentLoaded", function () {
    const leftPanel = document.querySelector(".sticky-left-panel");
    const dashboardContainer = document.getElementById("dashboardContainer");
    const colWrapper = leftPanel.closest(".col-3");
    const offsetTop = leftPanel.getBoundingClientRect().top + window.scrollY;
    const paddingTop = 5;

    let panelOriginalWidth = colWrapper.offsetWidth + 'px'; // cache width

    const setSticky = () => {
        const scrollTop = window.scrollY;
        const dashboardBottom = dashboardContainer.offsetTop + dashboardContainer.offsetHeight;
        const panelHeight = leftPanel.offsetHeight;
        const maxScroll = dashboardBottom - panelHeight - paddingTop;

        if (scrollTop >= offsetTop - paddingTop && scrollTop < maxScroll) {
            leftPanel.style.position = 'fixed';
            leftPanel.style.top = paddingTop + 'px';
            leftPanel.style.width = panelOriginalWidth;
        } else if (scrollTop >= maxScroll) {
            leftPanel.style.position = 'absolute';
            leftPanel.style.top = (dashboardBottom - panelHeight - colWrapper.offsetTop) + 'px';
            leftPanel.style.width = panelOriginalWidth;
        } else {
            leftPanel.style.position = 'relative';
            leftPanel.style.top = 'auto';
            leftPanel.style.width = panelOriginalWidth;
        }
    };

    const updateWidth = () => {
        panelOriginalWidth = colWrapper.offsetWidth + 'px';
        leftPanel.style.width = panelOriginalWidth;
    };

    setSticky();
    window.addEventListener('scroll', setSticky);
    window.addEventListener('resize', () => {
        updateWidth();
        setSticky();
    });
});

$(function () {
    // Sortable logic
    $("#sortableTableBody").sortable({
        helper: "clone",
        update: function () {
            const dashboardContainer = $("#dashboardContainer"); // use specific ID

            $("#sortableTableBody tr").each(function (index) {
                // Update position number
                $(this).find("td:first").text(index + 1);
                $(this).find('input[type="number"]').val(index + 1);
                
                // Get title and convert to ID format
                const title = $(this).find("input[type='hidden']").val().trim();
                const sectionId = title
                    .toLowerCase()
                    .replace(/\s+/g, ' ')
                    .trim()
                    .replace(/[^a-z0-9]+/g, '_')
                    .replace(/^_+|_+$/g, '');
                    
                    const card = $("#" + sectionId);
                    
                    if (card.length) {
                    dashboardContainer.append(card.detach());
                } else {
                    console.warn("Missing card for ID:", sectionId);
                }
                console.log(sectionId, card.length);
            });
        }
    });

    // Checkbox toggle behavior to hide/show cards
    const checkboxes = document.querySelectorAll('.form-check-input[type="checkbox"]');

    checkboxes.forEach((checkbox) => {
        checkbox.addEventListener('change', function () {
            const row = this.closest('tr');
            const titleInput = row.querySelector('input[type="hidden"]');
            const title = titleInput.value.trim();

            const sectionId = title
                .toLowerCase()
                .replace(/\s+/g, ' ')
                .trim()
                .replace(/[^a-z0-9]+/g, '_')
                .replace(/^_+|_+$/g, '');

            const card = document.getElementById(sectionId);

            if (card) {
                if (this.checked) {
                    card.classList.remove('d-none');
                } else {
                    card.classList.add('d-none');
                }
            }
        });
    });

    // Initial hide/show based on checkbox status
    checkboxes.forEach((checkbox) => {
        checkbox.dispatchEvent(new Event('change'));
    });
});
// Sort cards based on saved order on page load
$("#sortableTableBody tr").each(function (index) {
    const title = $(this).find("input[type='hidden']").val().trim();
    const sectionId = title
        .toLowerCase()
        .replace(/\s+/g, ' ')
        .trim()
        .replace(/[^a-z0-9]+/g, '_')
        .replace(/^_+|_+$/g, '');

    const card = $("#" + sectionId);
    const dashboardContainer = $("#dashboardContainer");

    if (card.length) {
        dashboardContainer.append(card.detach());
    }
});


            document.addEventListener('DOMContentLoaded', function() {
                const checkboxes = document.querySelectorAll('.form-check-input[type="checkbox"]');
                const positionInputs = document.querySelectorAll('input[type="number"]');

                checkboxes.forEach((checkbox, index) => {
                    checkbox.addEventListener('change', function() {
                        positionInputs[index].disabled = !this.checked;
                        if (!this.checked) {
                            positionInputs[index].value = '';
                        }
                    });

                    // Set initial state
                    positionInputs[index].disabled = !checkbox.checked;
                });
            });
        </script>
    @endpush
</x-fullscreen-layout>
