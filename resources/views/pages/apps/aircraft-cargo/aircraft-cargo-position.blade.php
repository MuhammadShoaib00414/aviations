<x-default-layout>
    <style>
        .blue {
            background-color: #A5CEFF !important
        }

        .purple {
            background-color: #FAD0FF !important
        }

        .green {
            background-color: #AEFFB8 !important
        }

        .lightgreen {
            background-color: #E6FFD5 !important
        }

        .skyblue {
            background-color: #B8FEFC !important
        }

        .caramel {
            background-color: #F8FEDC !important
        }

        .pink {
            background-color: #FAD5C2 !important
        }

        .white {
            background-color: #ffffff !important
        }

        .gray {
            background-color: #ABABAB !important
        }

        td {
            font-size: 0.8rem !important;
            vertical-align: top !important;
            padding: 0 !important;
        }

        /* Box colors - removed old background-color definitions */

        /* Normal ULD box */
        .uld-box {
            height: 170px;
            width: 130px;
            border: 1px solid #000;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 6px;
            font-size: 0.75rem;
            font-weight: 500;
            box-sizing: border-box;
            position: relative;
            background: white;
        }

        /* Dynamic fill levels using gradients */
        .fill-full {
            background: currentColor !important;
            color: white;
        }

        /* Half fill (bottom to top) */
        .fill-half {
            background: linear-gradient(to top, currentColor 50%, transparent 50%) !important;
            color: black;
        }

        .fill-half-bottom {
            background: linear-gradient(to top, currentColor 75%, transparent 75%) !important;
            color: black;
        }

        /* Quarter fill */
        .fill-quarter {
            background: linear-gradient(to top, currentColor 25%, transparent 25%) !important;
            color: black;
        }

        /* Third fill */
        .fill-third {
            background: linear-gradient(to top, currentColor 33.3%, transparent 33.3%) !important;
            color: black;
        }

        /* Fifth fill */
        .fill-fifth {
            background: linear-gradient(to top, currentColor 20%, transparent 20%) !important;
            color: black;
        }

        /* Sixth fill */
        .fill-sixth {
            background: linear-gradient(to top, currentColor 16.67%, transparent 16.67%) !important;
            color: black;
        }

        /* Seventh fill */
        .fill-seventh {
            background: linear-gradient(to top, currentColor 14.29%, transparent 14.29%) !important;
            color: black;
        }

        /* Eighth fill */
        .fill-eighth {
            background: linear-gradient(to top, currentColor 12.5%, transparent 12.5%) !important;
            color: black;
        }

        /* Ninth fill */
        .fill-ninth {
            background: linear-gradient(to top, currentColor 11.11%, transparent 11.11%) !important;
            color: black;
        }

        /* Color classes using currentColor system */
        .blue {
            color: #A5CEFF;
        }

        .purple {
            color: #E8C9FF;
        }

        .green {
            color: #C9F9C9;
        }

        .gray {
            color: #E8EAEA;
        }

        .caramel {
            color: #F8FEDC;
        }

        /* Ensure text is visible over colored backgrounds */
        .uld-box>div {
            position: relative;
            z-index: 1;
            padding: 2px;
            border-radius: 2px;
            margin: 1px;
            color: #333 !important;
        }

        .uld-box:first-of-type {
            border-left: none;
        }

        /* Split L/R box */
        .split-box {
            height: 170px;
            width: 80px;
            /* border: 1px solid #000; */
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }

        .split-half {
            flex: 1;
            border: 1px solid #000;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-size: 0.75rem;
            font-weight: 500;
            padding: 4px;
            text-align: center;
            position: relative;
            background: white;
        }

        /* Split boxes inherit the same fill classes */

        /* Ensure text is visible over colored backgrounds in split boxes */
        .split-half>* {
            position: relative;
            z-index: 1;
            padding: 1px;
            border-radius: 2px;
            margin: 1px;
            color: #333 !important;
        }


        /* CPT headers & stats */
        .cpt-header {
            font-weight: 700;
            font-size: 0.9rem;
            text-align: center;
            border: 1px solid #000;
            background: #f9f9f9;
        }

        .stats-box {
            border: 1px solid #000;
            text-align: center;
            font-size: 0.75rem;
            padding: 6px;
        }

        .mainBox:hover {
            border-color: orange !important;
            cursor: pointer
        }
    </style>

    <!-- Flight Selection Dropdown -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header p-4">
                    <h3 class="card-title">Select Flight for Current Month</h3>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="flightSelect" class="form-label">Available Flights</label>
                            <select id="flightSelect" class="input rounded h-25px">
                                <option value="">Select Flight</option>
                                @foreach ($flights as $flight)
                                    @php
                                        $messageTypes = $flight->messages
                                            ->pluck('message_type')
                                            ->unique()
                                            ->implode('-');
                                        $displayName = sprintf(
                                            '%s - %s (%s)',
                                            $flight->flight_info,
                                            $flight->flight_datetime
                                                ? \Carbon\Carbon::parse($flight->flight_datetime)->format('M d, Y H:i')
                                                : 'N/A',
                                            $messageTypes ?: 'N/A',
                                        );
                                    @endphp
                                    <option value="{{ $flight->id }}"
                                        {{ request('flight_id') == $flight->id ? 'selected' : '' }}>
                                        {{ $displayName }}
                                    </option>
                                @endforeach
                            </select>

                        </div>

                    </div>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div id="mainLoader" class="d-none text-center py-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-3">Loading cargo visualization...</p>
                            </div>

                            @if (empty($flight_data['cpm']) || empty($flight_data['cpm']['compartments']))
                                <div id="noFlightMessage" class="alert alert-info text-center">
                                    <h4>No Flight Selected</h4>
                                    <p>Please select a flight from the dropdown above to view the cargo visualization.
                                    </p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table border border-dark border-opacity-50">

                                        {{-- CPT headers --}}
                                        <tr>
                                            @foreach (array_reverse($flight_data['cpm']['compartments'], true) as $cptKey => $cpt)
                                                @php
                                                    $colspan_stats = $cpt['uld_count'];
                                                    // Set fixed column counts for alignment
                                                @endphp
                                                <td class="cpt-header text-center border-end border-bottom border-dark border-opacity-50 py-1"
                                                    colspan="{{ $colspan_stats }}">
                                                    {{ $cptKey }}
                                                </td>
                                            @endforeach
                                        </tr>

                                        {{-- Stats row --}}
                                        <tr>
                                            @foreach (array_reverse($flight_data['cpm']['compartments'], true) as $cptKey => $cpt)
                                                @php
                                                    $colspan_stats = $cpt['uld_count'];
                                                    // Match colspans for stats row
                                                @endphp
                                                <td class="stats-box text-center border-end border-bottom border-dark border-opacity-50"
                                                    colspan="{{ $colspan_stats }}">
                                                    <p class="my-1">Weight (KGs)</p>
                                                    <p class="mb-1">CPM: {{ $cpt['CPM'] }}</p>
                                                    <p class="mb-1">LDM: 0 </p>
                                                </td>
                                            @endforeach
                                        </tr>

                                        {{-- ULD positions --}}
                                        <tr>
                                            <td><img src="{{ asset(path: 'storage/uploads/sample/tail.png') }}"></td>
                                            @foreach (array_reverse($flight_data['cpm']['compartments'], true) as $cptKey => $cpt)
                                                @php $rendered = []; @endphp

                                                @foreach ($cpt['ulds'] as $uld)
                                                    @if (in_array($uld['position'], $rendered))
                                                        @continue
                                                    @endif

                                                    @php
                                                        $pos = $uld['position'];
                                                        $pairPos = null;

                                                        if (Str::endsWith($pos, 'L')) {
                                                            $pairPos = Str::replaceLast('L', 'R', $pos);
                                                        } elseif (Str::endsWith($pos, 'R')) {
                                                            $pairPos = Str::replaceLast('R', 'L', $pos);
                                                        }

                                                        $pairUld = $pairPos
                                                            ? collect($cpt['ulds'])->firstWhere('position', $pairPos)
                                                            : null;
                                                        $isPair = $pairUld !== null;

                                                        $rendered[] = $pos;
                                                        if ($isPair) {
                                                            $rendered[] = $pairPos;
                                                        }

                                                        // Color and fill logic
                                                        $getColorAndFill = function ($u) {
                                                            if (!$u) {
                                                                return ['color' => 'gray', 'fill' => 'fill-full'];
                                                            }

                                                            if ($u['type'] === 'bulk') {
                                                                return ['color' => 'caramel', 'fill' => 'fill-full'];
                                                            }

                                                            $compartment = $u['compartment'] ?? '';
                                                            $color = 'gray';
                                                            $fill = 'fill-full';

                                                            // Determine color based on compartment
                                                            if ($compartment === 'C') {
                                                                $color = 'blue';
                                                            } elseif (Str::startsWith($compartment, 'BT')) {
                                                                $color = 'purple'; // BT compartments are purple/pink in the image
                                                            }elseif (Str::startsWith($compartment, 'BM')) {
                                                                $color = 'purple';
                                                            }
                                                             elseif (
                                                                Str::startsWith($compartment, 'BY') ||
                                                                Str::startsWith($compartment, 'BU') ||
                                                                Str::startsWith($compartment, 'BB')
                                                            ) {
                                                                $color = 'green'; // BY/BU compartments are green
                                                            } elseif ($compartment === 'D' || $compartment === 'X') {
                                                                $color = 'gray';
                                                            }

                                                            // Special logic for BT*, BU*, BY* , BB* based on number rules
                                                            if (
                                                                preg_match('/^([A-Z]+)(\d+)$/', $compartment, $matches)
                                                            ) {
                                                                $prefix = $matches[1];

                                                                $number = (int) $matches[2];

                                                                // Apply fill logic based on number for BT, BU, and BY compartments
                                                                if (in_array($prefix, ['BT', 'BU', 'BY', 'BB', 'BM'])) {
                                                                    if ($number === 0) {
                                                                        $fill = 'fill-full'; // fully filled
                                                                    } elseif ($number === 1) {
                                                                        $fill = 'fill-half-bottom'; //  filled
                                                                    } elseif ($number === 2) {
                                                                        $fill = 'fill-half'; // half filled
                                                                    } elseif ($number === 3) {
                                                                        $fill = 'fill-quarter'; // quarter filled
                                                                    } else {
                                                                        $fill = 'fill-full'; // default full
                                                                    }
                                                                } else {
                                                                    $fill = 'fill-full'; // default for other prefixes
                                                                }
                                                            } else {
                                                                // If no number (like "X") or other cases, always full
                                                                $fill = 'fill-full';
                                                            }

                                                            // Debug output (remove in production)
                                                            // echo "<!-- Debug: Compartment: {$compartment}, Color: {$color}, Fill: {$fill} -->";

                                                            return ['color' => $color, 'fill' => $fill];
                                                        };

                                                    @endphp

                                                    {{-- Render split L/R --}}
                                                    @if ($isPair && Str::endsWith($pos, 'L'))
                                                        @php
                                                            $leftStyle = $getColorAndFill($uld);
                                                            $rightStyle = $getColorAndFill($pairUld);
                                                        @endphp
                                                        <td>
                                                            <a href="#" class="cabin-detail-trigger" 
                                                               data-bs-toggle="modal" 
                                                               data-bs-target="#cabinDetails"
                                                               data-position="{{ $uld['position'] }}"
                                                               data-container="{{ $uld['container'] ?? '-' }}"
                                                               data-weight="{{ $uld['weight_kgs'] ?? 0 }}"
                                                               data-compartment="{{ $uld['compartment'] ?? '' }}"
                                                               data-type="{{ $uld['type'] ?? '' }}"
                                                               data-status="{{ $uld['status'] ?? '' }}"
                                                               data-pair-position="{{ $pairUld['position'] ?? '' }}"
                                                               data-pair-container="{{ $pairUld['container'] ?? '-' }}"
                                                               data-pair-weight="{{ $pairUld['weight_kgs'] ?? 0 }}"
                                                               data-pair-compartment="{{ $pairUld['compartment'] ?? '' }}">
                                                                <div class="split-box">

                                                                    <div
                                                                        class="mainBox split-half {{ $leftStyle['fill'] }} {{ $leftStyle['color'] }}">
                                                                        <small
                                                                            class="fw-bold">{{ $uld['position'] }}</small>
                                                                        <span>{{ $uld['container'] ?? '-' }}</span>
                                                                        <span>
                                                                            @if (empty($uld['weight_kgs']))
                                                                                N
                                                                            @else
                                                                                {{ $uld['weight_kgs'] }} KGs
                                                                            @endif
                                                                        </span>
                                                                        <small>{{ $uld['compartment'] ?? '' }}</small>
                                                                    </div>
                                                                    <div
                                                                        class="mainBox split-half {{ $rightStyle['fill'] }} {{ $rightStyle['color'] }}">
                                                                        <small
                                                                            class="fw-bold">{{ $pairUld['position'] ?? '' }}</small>
                                                                        <span>{{ $pairUld['container'] ?? '-' }}</span>
                                                                        <span>
                                                                            @if (empty($uld['weight_kgs']))
                                                                                N
                                                                            @else
                                                                                {{ $uld['weight_kgs'] }} KGs
                                                                            @endif
                                                                        </span>
                                                                        <small>{{ $pairUld['compartment'] ?? '' }}</small>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </td>
                                                    @elseif(!$isPair)
                                                        {{-- Normal ULD box --}}
                                                        @php
                                                            $style = $getColorAndFill($uld);
                                                        @endphp
                                                        <td>
                                                            <a href="#" class="cabin-detail-trigger" 
                                                               data-bs-toggle="modal" 
                                                               data-bs-target="#cabinDetails"
                                                               data-position="{{ $uld['position'] }}"
                                                               data-container="{{ $uld['container'] ?? '-' }}"
                                                               data-weight="{{ $uld['weight_kgs'] ?? 0 }}"
                                                               data-compartment="{{ $uld['compartment'] ?? '' }}"
                                                               data-type="{{ $uld['type'] ?? '' }}"
                                                               data-status="{{ $uld['status'] ?? '' }}">
                                                                <div
                                                                    class="mainBox uld-box {{ $style['fill'] }} {{ $style['color'] }}">
                                                                    <div><strong>{{ $uld['position'] }}</strong></div>
                                                                    <div class="text-center">
                                                                        {{ $uld['container'] ?? '-' }}<br>
                                                                        @if (empty($uld['weight_kgs']))
                                                                            N
                                                                        @else
                                                                            {{ $uld['weight_kgs'] }} KGs
                                                                        @endif


                                                                    </div>
                                                                    <div class="text-end">
                                                                        <small>{{ $uld['compartment'] }}</small>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </td>
                                                    @endif
                                                @endforeach
                                            @endforeach
                                            <td><img src="{{ asset(path: 'storage/uploads/sample/nose.png') }}"></td>
                                        </tr>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CPM Total Weight Summary -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">

                <div class="card-header p-4">
                    <h5 class="card-title">Cargo Type Legend</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px blue me-2 border border-dark"></div>
                                <span>Baggage</span>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px green me-2 border border-dark"></div>
                                <span>Cargo</span>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px purple me-2 border border-dark"></div>
                                <span>Mail</span>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px lightgreen me-2 border border-dark"></div>
                                <span>Bulk</span>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px skyblue me-2 border border-dark"></div>
                                <span>Courier</span>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px gray me-2 border border-dark"></div>
                                <span>Empty/No Data</span>
                            </div>
                        </div>
                    </div>

                </div>
                @if (!empty($flight_data['cpm']) && !empty($flight_data['cpm']['compartments']))
                    <div class="card-header p-4">
                        <h5 class="card-title">Weight Summary</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-4">
                                <div
                                    class="d-flex align-items-center justify-content-between p-3 bg-primary bg-opacity-10 rounded">
                                    <div>
                                        <h6 class="mb-0 text-primary">CPM Total Weight</h6>
                                        <small class="text-muted">Container Position Message</small>
                                    </div>
                                    <div class="text-end">
                                        <h4 class="mb-0 text-primary fw-bold">
                                            {{ number_format($flight_data['cpm']['total_weight']) }} KGs
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div
                                    class="d-flex align-items-center justify-content-between p-3 bg-success bg-opacity-10 rounded">
                                    <div>
                                        <h6 class="mb-0 text-success">LDM Total Weight</h6>
                                        <small class="text-muted">Load Distribution Message</small>
                                    </div>
                                    <div class="text-end">
                                        @php
                                            $ldmTotal = 0;
                                            foreach ($flight_data['cpm']['compartments'] as $cpt) {
                                                $ldmTotal += $cpt['LDM'];
                                            }
                                        @endphp
                                        <h4 class="mb-0 text-success fw-bold"> 0
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div
                                    class="d-flex align-items-center justify-content-between p-3 bg-info bg-opacity-10 rounded">
                                    <div>
                                        <h6 class="mb-0 text-info">Total Compartments</h6>
                                        <small class="text-muted">Active compartments</small>
                                    </div>
                                    <div class="text-end">
                                        <h4 class="mb-0 text-info fw-bold">
                                            {{ count($flight_data['cpm']['compartments']) }}
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-3">
                                <div
                                    class="d-flex align-items-center justify-content-between p-3 bg-warning bg-opacity-10 rounded">
                                    <div>
                                        <h6 class="mb-0 text-warning">Total ULDs</h6>
                                        <small class="text-muted">Unit Load Devices</small>
                                    </div>
                                    <div class="text-end">
                                        @php
                                            $totalUlds = 0;
                                            foreach ($flight_data['cpm']['compartments'] as $cpt) {
                                                $totalUlds += count($cpt['ulds']);
                                            }
                                        @endphp
                                        <h4 class="mb-0 text-warning fw-bold">{{ $totalUlds }}</h4>
                                    </div>
                                </div>
                            </div> -->
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <div class="card mt-4">
        <div id="mainLoader" class="d-none text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Loading cargo visualization...</p>
        </div>
        <div class="card-body p-4">
            <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                <li class="nav-item-inner me-3" role="presentation">
                    <a role="tab" aria-selected="true" href="#List" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-3 text-dark rounded border-0 active"
                        tabindex="-1"> List
                    </a>
                </li>
                <li class="nav-item-inner me-3" role="presentation">
                    <a role="tab" aria-selected="true" href="#CPM" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-3 text-dark rounded border-0"
                        tabindex="-1"> CPM
                    </a>
                </li>
                <li class="nav-item-inner me-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#LDM" data-bs-toggle="tab" id=""
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-3 text-dark rounded border-0">
                        LDM
                    </a>
                </li>
                <li class="nav-item-inner me-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#UCM" data-bs-toggle="tab" id=""
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-3 text-dark rounded border-0">
                        UCM
                    </a>
                </li>
            </ul>
            <div class="tab-content mt-4">
                <div class="tab-pane fade show active" id="List" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  ">
                        <table class="table tableStandard table-bordered border-dark mt-0 align-middle"
                            id="">
                            <thead class="text-center h-20px">
                                <tr>
                                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">No</th>
                                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap">Source</th>
                                    <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">CPT</th>
                                    <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">Position</th>
                                    <th colspan="4" class="px-5 align-middle" nowrap="nowrap">Container Details
                                    </th>
                                    <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">Weight (KGs)</th>
                                    <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">Content</th>
                                    <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">VR</th>
                                </tr>
                                <tr>
                                    <th nowrap="nowrap" class="px-5 pt-1">CPM</th>
                                    <th nowrap="nowrap" class="px-5">UCM</th>
                                    <th nowrap="nowrap" class="px-5">Type</th>
                                    <th nowrap="nowrap" class="px-5">ID</th>
                                    <th nowrap="nowrap" class="px-5">Owner</th>
                                    <th nowrap="nowrap" class="px-5">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($cpm_data && $cpm_data->details)
                                    @foreach ($cpm_data->details as $index => $detail)
                                        <tr >
                                            <td  class="text-center">{{ $index + 1 }}</td>
                                            <td  class="text-center">✅</td>
                                            <td  class="text-center">{{ $detail->status !== 'NIL' ? '-' : '❌' }}</td>
                                            <td  class="text-center">{{ substr($detail->position, 0, 1) }}</td>
                                            <td  class="text-center">{{ $detail->position }}</td>
                                            <td  class="text-center">{{ substr($detail->uld ?? '', 0, 3) }}</td> {{-- 3 digit ULD type --}}
                                            <td  class="text-center">{{ $detail->uld ?? '-' }}</td>
                                            <td  class="text-center">{{ substr($detail->uld, -2) ?? '-' }}</td>
                                            <td  class="text-center">{{ $detail->status ?? '-' }}</td>
                                            <td  class="text-center">{{ $detail->weight ?? 0 }}</td>
                                            <td  class="text-center">{{ $detail->compartment ?? ' ' }}-{{ mapCompartmentCode($detail->compartment) }}</td>
                                            <td  class="text-center"> -
                                                <!-- {{ $detail->is_bulk ? 'Bulk' : 'ULD' }} -->
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="12" class="text-center">No CPM data available for this flight
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="CPM" role="tabpanel" aria-labelledby="flightsTab-tab">
                    @if ($cpm_data)
                        <div class="row">
                            <div class="col-md-12">
                                <h5>Raw CPM Message</h5>
                                <div class="bg-light p-3 rounded"
                                    style="font-family: monospace; white-space: pre-wrap; max-height: 400px; overflow-y: auto;">
                                    @if ($cpm_data->flight && $cpm_data->flight->messages->where('message_type', 'CPM')->first())
                                        {{ $cpm_data->flight->messages->where('message_type', 'CPM')->first()->message }}
                                    @else
                                        CPM message content not available
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning text-center">
                            <h5>No CPM Data Available</h5>
                            <p>CPM data is not available for the selected flight.</p>
                        </div>
                    @endif
                </div>
                <div class="tab-pane fade" id="LDM" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div id="ldmLoader" class="d-none text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3">Loading LDM data...</p>
                    </div>
                    <div id="ldmContent" class="alert alert-info text-center">
                        <h5>In Progress</h5>
                        <p>LDM data processing is currently in development.</p>
                    </div>
                </div>
                <div class="tab-pane fade" id="UCM" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div id="ucmLoader" class="d-none text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3">Loading UCM data...</p>
                    </div>
                    <div id="ucmContent" class="alert alert-info text-center">
                        <h5>In Progress</h5>
                        <p>UCM data processing is currently in development.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="cabinDetails" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="modal-position">44L</span>
                    </h5>
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <span id="modal-container">AKE19696R7</span>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-5">
                            <label class="w-100px">Weight:</label>
                            <label id="modal-weight">666 KGs</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-7 mb-3">
                            <label class="w-100px">Content:</label>
                            <label id="modal-compartment">C.PEP</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-3 mb-3">
                            <label class="w-100px">Type:</label>
                            <label id="modal-type">-</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-3 mb-3">
                            <label class="w-100px">Status:</label>
                            <label id="modal-status">-</label>
                        </div>
                        <div id="pair-info" class="col-sm-12 mt-4" style="display: none;">
                            <hr>
                            <h6 class="fw-bold">Pair Information:</h6>
                            <div class="d-flex mt-3">
                                <label class="w-100px">Position:</label>
                                <label id="modal-pair-position">-</label>
                            </div>
                            <div class="d-flex mt-3">
                                <label class="w-100px">Container:</label>
                                <label id="modal-pair-container">-</label>
                            </div>
                            <div class="d-flex mt-3">
                                <label class="w-100px">Weight:</label>
                                <label id="modal-pair-weight">-</label>
                            </div>
                            <div class="d-flex mt-3 mb-3">
                                <label class="w-100px">Content:</label>
                                <label id="modal-pair-compartment">-</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Select2
            $('#flightSelect').select2({
                theme: 'bootstrap-5',
                placeholder: 'Search and select a flight...',
                allowClear: true,
                width: '100%'
            });

            const flightSelect = document.getElementById('flightSelect');
            const flightInfo = document.getElementById('flightInfo');
            const selectedFlightInfo = document.getElementById('selectedFlightInfo');
            const selectedDateTime = document.getElementById('selectedDateTime');

            // Flight data from backend
            const flightsData = {!! json_encode($flights) !!};

            $('#flightSelect').on('change', function() {
                const selectedFlightId = this.value;

                if (!selectedFlightId) {
                    flightInfo.classList.add('d-none');
                    return;
                }

                // Check if this flight is already loaded to prevent infinite refresh
                const urlParams = new URLSearchParams(window.location.search);
                const currentFlightId = urlParams.get('flight_id');

                if (currentFlightId === selectedFlightId) {
                    // Flight already loaded, just update the display
                    const selectedFlight = flightsData.find(flight => flight.id == selectedFlightId);
                    if (selectedFlight) {
                        flightInfo.classList.remove('d-none');
                        selectedFlightInfo.textContent = selectedFlight.flight_info || 'N/A';

                        if (selectedFlight.flight_datetime) {
                            const flightDate = new Date(selectedFlight.flight_datetime);
                            selectedDateTime.textContent = flightDate.toLocaleString('en-US', {
                                year: 'numeric',
                                month: 'short',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                        } else {
                            selectedDateTime.textContent = 'N/A';
                        }
                    }
                    return;
                }

                // Hide main content and show main loader
                const noFlightMessage = document.getElementById('noFlightMessage');
                const mainLoader = document.getElementById('mainLoader');
                const cargoVisualization = document.querySelector('.table-responsive');

                if (noFlightMessage) noFlightMessage.classList.add('d-none');
                if (cargoVisualization) cargoVisualization.style.display = 'none';
                if (mainLoader) mainLoader.classList.remove('d-none');

                // Find selected flight data
                const selectedFlight = flightsData.find(flight => flight.id == selectedFlightId);

                if (selectedFlight) {
                    // Reload page with selected flight data after showing loader
                    setTimeout(() => {
                        window.location.href = window.location.pathname + '?flight_id=' +
                            selectedFlightId;
                    }, 1000);
                } else {
                    // Hide loader and show error
                    if (mainLoader) mainLoader.classList.add('d-none');
                    flightInfo.classList.remove('d-none');
                    selectedFlightInfo.textContent = 'Flight not found';
                    selectedDateTime.textContent = 'N/A';
                }
            });

            // Handle LDM tab click
            const ldmTab = document.querySelector('a[href="#LDM"]');
            const ldmLoader = document.getElementById('ldmLoader');
            const ldmContent = document.getElementById('ldmContent');

            if (ldmTab) {
                ldmTab.addEventListener('shown.bs.tab', function() {
                    // Show loader and hide content
                    ldmLoader.classList.remove('d-none');
                    ldmContent.classList.add('d-none');

                    // Hide loader and show content after 3 seconds
                    setTimeout(() => {
                        ldmLoader.classList.add('d-none');
                        ldmContent.classList.remove('d-none');
                    }, 2000);
                });
            }

            // Handle UCM tab click
            const ucmTab = document.querySelector('a[href="#UCM"]');
            const ucmLoader = document.getElementById('ucmLoader');
            const ucmContent = document.getElementById('ucmContent');

            if (ucmTab) {
                ucmTab.addEventListener('shown.bs.tab', function() {
                    // Show loader and hide content
                    ucmLoader.classList.remove('d-none');
                    ucmContent.classList.add('d-none');

                    // Hide loader and show content after 3 seconds
                    setTimeout(() => {
                        ucmLoader.classList.add('d-none');
                        ucmContent.classList.remove('d-none');
                    }, 2000);
                });
            }

            // Handle cabin detail modal
            document.querySelectorAll('.cabin-detail-trigger').forEach(function(trigger) {
                trigger.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Get data attributes
                    const position = this.getAttribute('data-position');
                    const container = this.getAttribute('data-container');
                    const weight = this.getAttribute('data-weight');
                    const compartment = this.getAttribute('data-compartment');
                    const type = this.getAttribute('data-type');
                    const status = this.getAttribute('data-status');
                    
                    // Pair data (if exists)
                    const pairPosition = this.getAttribute('data-pair-position');
                    const pairContainer = this.getAttribute('data-pair-container');
                    const pairWeight = this.getAttribute('data-pair-weight');
                    const pairCompartment = this.getAttribute('data-pair-compartment');
                    
                    // Update modal content
                    document.getElementById('modal-position').textContent = position || '-';
                    document.getElementById('modal-container').textContent = container || '-';
                    document.getElementById('modal-weight').textContent = weight ? weight + ' KGs' : 'N';
                    document.getElementById('modal-compartment').textContent = compartment || '-';
                    document.getElementById('modal-type').textContent = type || '-';
                    document.getElementById('modal-status').textContent = status || '-';
                    
                    // Handle pair information
                    const pairInfo = document.getElementById('pair-info');
                    if (pairPosition && pairPosition !== '') {
                        // Show pair information
                        pairInfo.style.display = 'block';
                        document.getElementById('modal-pair-position').textContent = pairPosition;
                        document.getElementById('modal-pair-container').textContent = pairContainer || '-';
                        document.getElementById('modal-pair-weight').textContent = pairWeight ? pairWeight + ' KGs' : 'N';
                        document.getElementById('modal-pair-compartment').textContent = pairCompartment || '-';
                    } else {
                        // Hide pair information
                        pairInfo.style.display = 'none';
                    }
                });
            });
        });
    </script>

</x-default-layout>
