<div class="table-responsive">
    <table class="table border border-dark border-opacity-50">
        {{-- CPT headers --}}
        <tr>
            @foreach (array_reverse($flight_data['cpm']['compartments'], true) as $cptKey => $cpt)
                @php
                    $colspan_stats = $cpt['uld_count'];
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
            <td><img src="{{ asset('storage/uploads/sample/tail.png') }}"></td>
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

                            if ($compartment === 'C') {
                                $color = 'blue';
                            } elseif (Str::startsWith($compartment, 'BT')) {
                                $color = 'purple';
                            } elseif (Str::startsWith($compartment, 'BM')) {
                                $color = 'purple';
                            } elseif (
                                Str::startsWith($compartment, 'BY') ||
                                Str::startsWith($compartment, 'BU') ||
                                Str::startsWith($compartment, 'BB')
                            ) {
                                $color = 'green';
                            } elseif ($compartment === 'D' || $compartment === 'X') {
                                $color = 'gray';
                            }

                            if (preg_match('/^([A-Z]+)(\d+)$/', $compartment, $matches)) {
                                $prefix = $matches[1];
                                $number = (int) $matches[2];

                                if (in_array($prefix, ['BT', 'BU', 'BY', 'BB', 'BM'])) {
                                    if ($number === 0) {
                                        $fill = 'fill-full';
                                    } elseif ($number === 1) {
                                        $fill = 'fill-half-bottom';
                                    } elseif ($number === 2) {
                                        $fill = 'fill-half';
                                    } elseif ($number === 3) {
                                        $fill = 'fill-quarter';
                                    } else {
                                        $fill = 'fill-full';
                                    }
                                } else {
                                    $fill = 'fill-full';
                                }
                            } else {
                                $fill = 'fill-full';
                            }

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
                            <a href="#" class="cabin-detail-trigger" data-bs-toggle="modal"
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
                                    <div class="mainBox split-half {{ $leftStyle['fill'] }} {{ $leftStyle['color'] }}">
                                        <small class="fw-bold">{{ $uld['position'] }}</small>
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
                                    <div class="mainBox split-half {{ $rightStyle['fill'] }} {{ $rightStyle['color'] }}">
                                        <small class="fw-bold">{{ $pairUld['position'] ?? '' }}</small>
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
                            <a href="#" class="cabin-detail-trigger" data-bs-toggle="modal"
                                data-bs-target="#cabinDetails"
                                data-position="{{ $uld['position'] }}"
                                data-container="{{ $uld['container'] ?? '-' }}"
                                data-weight="{{ $uld['weight_kgs'] ?? 0 }}"
                                data-compartment="{{ $uld['compartment'] ?? '' }}"
                                data-type="{{ $uld['type'] ?? '' }}"
                                data-status="{{ $uld['status'] ?? '' }}">
                                <div class="mainBox uld-box {{ $style['fill'] }} {{ $style['color'] }}">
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
            <td><img src="{{ asset('storage/uploads/sample/nose.png') }}"></td>
        </tr>
    </table>
</div>

