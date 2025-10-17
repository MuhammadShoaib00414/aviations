<div class="row d-flex">

    <div class="col-12 col-lg-8 flex-grow-1 order-1 order-lg-0">
        @foreach ($aircraft_types as $type)
            {{-- Card Header: Aircraft Type --}}
            <h2 id="type-{{ Str::slug($type->name) }}" class="text-subtitle-2 d-flex align-items-center">
                <span class="d-inline-flex me-2">
                    <svg height="30" viewBox="0 0 40 40" width="30" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="m61.1399988 66.0817022 1.4520953-1.4520952c.4809672-.4809673 1.8759658-2.0593527 4.6722532-1.4898372l3.8617702.9208055 2.4958038-2.4958039c.3188707-.3193545.8409669-.3193545 1.1598376 0l1.6645144 1.6640306c.3188706.3188706.3188706.8409668 0 1.1598375l-.7591928.7591927 3.6783833.8772572 3.4340287-3.4025771c1.086773-1.0775795 2.3153201-1.841611 3.6846736-2.2906428 1.3374179-.4383866 2.2553202-.4804834 2.9849969.104516.0343548.0275806.067258.06.0948386.0943548.5845155.7301605.5424188 1.6480628.104516 2.9854807-.4495157 1.3693534-1.2135471 2.5979006-2.2906428 3.6846736l-3.403061 3.4336416.8772572 3.6788672.7591927-.7591928c.3188707-.3188706.8414508-.3188706 1.1603214 0l1.6640306 1.6640305c.3188706.3188707.3188706.8414508 0 1.1603214l-2.4958039 2.4958039.9203216 3.8612863c.5699994 2.7967713-1.0088699 4.1917698-1.4898371 4.6727371l-1.4520953 1.4520953-5.9414455-12.1707939s-2.2301589 2.1111269-3.0982226 2.9791905c-.8680636.8680636-3.1006419 1.8599981-3.1006419 1.8599981s1.1501601 4.8101563 1.161773 4.8798336c.134516.8230637-.1088709.9333861-.3759674 1.2256439l-2.2920944 2.3656427-3.8593508-6.4117675-6.4122514-3.8593509 2.3656427-2.2925782c.2927416-.2666127.4030641-.5099995 1.2256439-.3754835.0701612.011129 4.8798336 1.1612891 4.8798336 1.1612891s.9919345-2.2320945 1.860482-3.1001581c.8680636-.8680636 2.9787066-3.0982226 2.9787066-3.0982226z"
                            fill="#d3d3d3" fill-opacity=".571" fill-rule="evenodd" transform="translate(-56 -55)" />
                    </svg>
                </span>
                {{ $type->name }}
            </h2>
            <div class="rounded-4 border border-dark border-opacity-25 table-responsive mb-5">
                <table class="table table-hover align-middle text-nowrap border-0 mb-0">
                    <thead>
                        <tr>
                            <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                scope="col">Reg</th>
                            <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                scope="col">
                                MVT</th>
                            <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                scope="col">
                                IATA</th>
                            <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                scope="col">
                                ICAO</th>
                            <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                scope="col">
                                Subfleet</th>
                            <th colspan="4"
                                class="p-3 border-bottom border-dark border-opacity-25 bg-secondary text-center bg-opacity-75"
                                scope="col">
                                Configuration</th>
                            <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                scope="col">Flexi Config</th>
                            <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                style="width: 16%" scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $type_ids = \App\Models\Admin\AircraftType::where('id', $type->id)
                                ->orWhere('parent', $type->id)
                                ->pluck('id');
                        @endphp

                        @forelse($aircraft_regs->whereIn('aircraft_type_id', $type_ids) as $ac)
                            <tr class=" border-bottom border-dark border-opacity-25">
                                <td class="p-3 border-0">{{ $ac->name }}</td>
                                <td class="p-3 border-0">{{ $ac->mvt_name }}</td>
                                <td class="p-3 border-0">{{ $type->iata_name }}</td>
                                <td class="p-3 border-0">{{ $type->icao }}</td>
                                <td class="p-3 border-0">{{ $type->sub_fleet_id }}</td>
                                @php
                                    $cabins = optional($ac->airline->setting)->cabins ?? collect();
                                @endphp
                                <td class="p-3 border-0">
                                    @php $first = $cabins->where('cabin_type', 'First class'); @endphp
                                    @if ($ac->config_a && $first->isNotEmpty())
                                        {{ $first->pluck('symbol')->implode('/') }} {{ $ac->config_a }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="p-3 border-0">
                                    @php $business = $cabins->where('cabin_type', 'Business class'); @endphp
                                    @if ($ac->config_c && $business->isNotEmpty())
                                        {{ $business->pluck('symbol')->implode('/') }} {{ $ac->config_c }}
                                    @else
                                        -
                                    @endif
                                </td>


                                <td class="p-3 border-0">
                                    @php $premium = $cabins->where('cabin_type', 'Premium economy'); @endphp
                                    @if ($ac->config_w && $premium->isNotEmpty())
                                    {{ $premium->pluck('symbol')->implode('/') }} {{ $ac->config_w }}
                                    @else
                                    -
                                    @endif
                                </td>
                                <td class="p-3 border-0">
                                    @php $economy = $cabins->where('cabin_type', 'Economy class'); @endphp
                                    @if ($ac->config_y && $economy->isNotEmpty())
                                        {{ $economy->pluck('symbol')->implode('/') }} {{ $ac->config_y }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="p-3 border-0">
                                    @if ($ac->flexi_config === 1)
                                        <span class="badge badge-light-success">Yes</span>
                                    @elseif($ac->flexi_config === 0)
                                        <span class="badge badge-light-danger">No</span>
                                    @else
                                        <span class="badge badge-light-danger">No</span>
                                    @endif
                                </td>
                                <td class="p-3 border-0">
                                    <a href="{{ route('admin.aircraft.detail', $ac->id) }}"
                                        class="btn btn-sm btn-primary">
                                        Details
                                    </a>

                                </td>
                            </tr>
                        @empty
                            <tr class=" border-bottom border-dark border-opacity-25">
                                <td colspan="9" class="text-center text-muted p-3">
                                    No aircraft registered for this type
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endforeach

    </div>
    <div class="col-12 col-lg-4 flex-grow-1 order-0 order-lg-1 mb-4 mb-lg-0 mt-2">
        <h2 class="text-subtitle-2">Overview</h2>
        <p class="mb-1">
            The {{ $airline->name }} fleet comprises a total of
            {{ $aircraft_types->sum('count') }} aircraft
            across {{ $aircraft_types->count() }} aircraft types
        </p>

        <div class="sticky-top pt-2" style="z-index: 5;top:70px">
            <div class="rounded-4 border border-dark border-opacity-25 table-responsive text-nowrap">
                <table class="table align-middle mb-0 border-0">
                    <tbody>
                        @forelse($aircraft_types as $type)
                            <tr class="border-bottom border-dark border-opacity-25">
                                <td style="width: 90%" class="border-0 py-2 px-4">
                                    <a href="#type-{{ Str::slug($type->name) }}" class="d-flex align-items-center">
                                        <span class="d-inline-flex me-2">
                                            <svg height="20" viewBox="0 0 40 40" width="20"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="m61.1399988 66.0817022 1.4520953-1.4520952c.4809672-.4809673 1.8759658-2.0593527 4.6722532-1.4898372l3.8617702.9208055 2.4958038-2.4958039c.3188707-.3193545.8409669-.3193545 1.1598376 0l1.6645144 1.6640306c.3188706.3188706.3188706.8409668 0 1.1598375l-.7591928.7591927 3.6783833.8772572 3.4340287-3.4025771c1.086773-1.0775795 2.3153201-1.841611 3.6846736-2.2906428 1.3374179-.4383866 2.2553202-.4804834 2.9849969.104516.0343548.0275806.067258.06.0948386.0943548.5845155.7301605.5424188 1.6480628.104516 2.9854807-.4495157 1.3693534-1.2135471 2.5979006-2.2906428 3.6846736l-3.403061 3.4336416.8772572 3.6788672.7591927-.7591928c.3188707-.3188706.8414508-.3188706 1.1603214 0l1.6640306 1.6640305c.3188706.3188707.3188706.8414508 0 1.1603214l-2.4958039 2.4958039.9203216 3.8612863c.5699994 2.7967713-1.0088699 4.1917698-1.4898371 4.6727371l-1.4520953 1.4520953-5.9414455-12.1707939s-2.2301589 2.1111269-3.0982226 2.9791905c-.8680636.8680636-3.1006419 1.8599981-3.1006419 1.8599981s1.1501601 4.8101563 1.161773 4.8798336c.134516.8230637-.1088709.9333861-.3759674 1.2256439l-2.2920944 2.3656427-3.8593508-6.4117675-6.4122514-3.8593509 2.3656427-2.2925782c.2927416-.2666127.4030641-.5099995 1.2256439-.3754835.0701612.011129 4.8798336 1.1612891 4.8798336 1.1612891s.9919345-2.2320945 1.860482-3.1001581c.8680636-.8680636 2.9787066-3.0982226 2.9787066-3.0982226z"
                                                    fill="#d3d3d3" fill-opacity=".571" fill-rule="evenodd"
                                                    transform="translate(-56 -55)" />
                                            </svg>
                                        </span>
                                        {{ $type->name }}
                                    </a>
                                </td>
                                <td class="text-end border-0 px-4">{{ $type->count ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center px-4">No aircraft types found for
                                    this airline.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
