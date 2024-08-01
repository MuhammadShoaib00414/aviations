<x-fullscreen-layout>
    @section('title')
        Crawler history
    @endsection
    @php
        $data = \App\Models\Admin\CrawlerHistory::orderBy('id', 'DESC')->paginate(20);
    @endphp
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10 my-6">
        <h3>Crawler history</h3>
        <div class="table-responsive">
            <table class="table table-sm table-striped table-hover align-middle table-row-dashed fs-8 gy-1 gs-1 text-gray fw-semibold">
                <thead>
                    <tr class="text-start bg-primary text-white fw-bold fs-8 text-uppercase gs-0">
                        <th>ID</th>
                        <th>Flight#</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>status</th>
                        <th>cancellation_reason</th>
                        <th>std</th>
                        <th>abn</th>
                        <th>sta</th>
                        <th>tdn</th>
                        <th>scheduled_departure_time</th>
                        <th>scheduled_arrival_time</th>
                        <th>aircraft_id</th>
                        <th>aircraft_type_id</th>
                        <th>call_sign</th>
                        <th>gate</th>
                        <th>gate_dep</th>
                        <th>hex</th>
                        <th>created_at</th>
                        <th>Function</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $crawler_history)
                        <tr>
                            <td>{{ $crawler_history->id ?? '--' }}</td>
                            <td>{{ $crawler_history->flight_id ?? '--' }}</td>
                            <td>{{ $crawler_history->old_departure_airport_id ?? '--' }}</td>
                            <td>{{ $crawler_history->old_arrival_airport_id ?? '--' }}</td>
                            <td>{{ $crawler_history->old_status ?? '--' }}</td>
                            <td>{{ $crawler_history->old_cancellation_reason ?? '--' }}</td>
                            <td>{{ $crawler_history->old_std ?? '--' }}</td>
                            <td>{{ $crawler_history->old_abn ?? '--' }}</td>
                            <td>{{ $crawler_history->old_sta ?? '--' }}</td>
                            <td>{{ $crawler_history->old_tdn ?? '--' }}</td>
                            <td>{{ $crawler_history->old_scheduled_departure_time ?? '--' }}</td>
                            <td>{{ $crawler_history->old_scheduled_arrival_time ?? '--' }}</td>
                            <td>{{ $crawler_history->old_aircraft_id ?? '--' }}</td>
                            <td>{{ $crawler_history->old_aircraft_type_id ?? '--' }}</td>
                            <td>{{ $crawler_history->old_call_sign ?? '--' }}</td>
                            <td>{{ $crawler_history->old_gate ?? '--' }}</td>
                            <td>{{ $crawler_history->old_gate_dep ?? '--' }}</td>
                            <td>{{ $crawler_history->old_hex ?? '--' }}</td>
                            <td>--</td>
                            <td>--</td>
                        </tr>
                        <tr class="bg-secondary">
                            <td>--</td>
                            <td>--</td>
                            <td>{{ $crawler_history->departure_airport_id ?? '--' }}</td>
                            <td>{{ $crawler_history->arrival_airport_id ?? '--' }}</td>
                            <td>{{ $crawler_history->status ?? '--' }}</td>
                            <td>{{ $crawler_history->cancellation_reason ?? '--' }}</td>
                            <td>{{ $crawler_history->std ?? '--' }}</td>
                            <td>{{ $crawler_history->abn ?? '--' }}</td>
                            <td>{{ $crawler_history->sta ?? '--' }}</td>
                            <td>{{ $crawler_history->tdn ?? '--' }}</td>
                            <td>{{ $crawler_history->scheduled_departure_time ?? '--' }}</td>
                            <td>{{ $crawler_history->scheduled_arrival_time ?? '--' }}</td>
                            <td>{{ $crawler_history->aircraft_id ?? '--' }}</td>
                            <td>{{ $crawler_history->aircraft_type_id ?? '--' }}</td>
                            <td>{{ $crawler_history->call_sign ?? '--' }}</td>
                            <td>{{ $crawler_history->gate ?? '--' }}</td>
                            <td>{{ $crawler_history->gate_dep ?? '--' }}</td>
                            <td>{{ $crawler_history->hex ?? '--' }}</td>
                            <td>{{ $crawler_history->created_at }}</td>
                            <th>{{ $crawler_history->function_name }}</th>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center" colspan="18">No data found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $data->links() }}
        </div>
    </div>
</x-fullscreen-layout>

