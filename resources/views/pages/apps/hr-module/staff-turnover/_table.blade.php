
<table class="table dataTable mt-4 tableStandard">
    <thead>
        <tr>
            @if(request('total_only'))
            <th class="px-4 align-middle">Period</th>
            <th class="px-4 align-middle">Joined</th>
            <th class="px-4 align-middle">Left</th>
            <th class="px-4 align-middle">Total</th>
            @else
            <th class="px-4 align-middle">No</th>
            <th class="px-4 align-middle text-nowrap">First Name</th>
            <th class="px-4 align-middle text-nowrap">Last Name</th>
            <th class="px-4 align-middle">Station</th>
            <th class="px-4 align-middle">Position</th>
            <th class="px-4 align-middle">DOJ</th>
            <th class="px-4 align-middle">DOT</th>
            <th class="px-4 align-middle text-nowrap">Reason Of Termination</th>
            <th class="px-4 align-middle">Total</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @php
        $yearlyTotals = [];
        $grandTotal = ['joined' => 0, 'left' => 0, 'total' => 0];
        @endphp

        @if(request('total_only'))
        @foreach($table_data as $period => $data)
        @php
        $year = substr($period, 0, 4);
        if (!isset($yearlyTotals[$year])) {
        $yearlyTotals[$year] = ['joined' => 0, 'left' => 0, 'total' => 0];
        }
        $yearlyTotals[$year]['joined'] += $data['joined'];
        $yearlyTotals[$year]['left'] += $data['left'];
        $yearlyTotals[$year]['total'] += $data['total'];
        $grandTotal['joined'] += $data['joined'];
        $grandTotal['left'] += $data['left'];
        $grandTotal['total'] += $data['total'];
        @endphp

        <tr class="{{ $data['total'] > 0 ? 'bg-light-success' : 'bg-light-danger' }}">
            <td>{{ request('period') === 'yearly' ? $period : (request('period') === 'quarterly' ? str_replace('-', ' ', $period) : \Carbon\Carbon::parse($period . '-01')->format('M, Y')) }}</td>
            <td class="text-success">+{{ $data['joined'] }}</td>
            <td class="text-danger">-{{ $data['left'] }}</td>
            <td class="{{ $data['total'] > 0 ? 'text-success' : 'text-danger' }}">{{ $data['total'] > 0 ? '+' : '' }}{{ $data['total'] }}</td>
        </tr>

        <!-- @if(!isset($table_data->keys()[$loop->index + 1]) || substr($table_data->keys()[$loop->index + 1], 0, 4) !== $year)
        <tr class="fw-bold bg-light">
            <td>{{ $year }} Total</td>
            <td class="text-success">+{{ $yearlyTotals[$year]['joined'] }}</td>
            <td class="text-danger">-{{ $yearlyTotals[$year]['left'] }}</td>
            <td class="{{ $yearlyTotals[$year]['total'] > 0 ? 'text-success' : 'text-danger' }}">{{ $yearlyTotals[$year]['total'] > 0 ? '+' : '' }}{{ $yearlyTotals[$year]['total'] }}</td>
        </tr> -->
        @endif
        @endforeach
        @else
        @foreach($sorted_grouped_data as $monthYear => $employees)
        @php
        $year = substr($monthYear, 0, 4);
        if (!isset($yearlyTotals[$year])) {
        $yearlyTotals[$year] = ['joined' => 0, 'left' => 0, 'total' => 0];
        }
        $joined = $employees->count();
        $left = $employees->whereNotNull('date_of_termination')->count();
        $total = $totals[$monthYear] ?? ($joined - $left);
        $yearlyTotals[$year]['joined'] += $joined;
        $yearlyTotals[$year]['left'] += $left;
        $yearlyTotals[$year]['total'] += $total;
        $grandTotal['joined'] += $joined;
        $grandTotal['left'] += $left;
        $grandTotal['total'] += $total;
        @endphp

        <tr class="dateRow">
            <td>{{ request('period') === 'yearly' ? $monthYear : (request('period') === 'quarterly' ? str_replace('-', ' ', $monthYear) : \Carbon\Carbon::parse($monthYear . '-01')->format('M, Y')) }}</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="fw-bolder fs-6 text-success">+{{ $joined }}</td>
            <td class="fw-bolder fs-6 text-danger">-{{ $left }}</td>
            <td></td>
            <td class="fw-bolder fs-6 {{ $total > 0 ? 'text-success' : 'text-danger' }}">{{ $total > 0 ? '+' : '' }}{{ $total }}</td>
        </tr>

        @foreach($employees as $staff_data)
        <tr style="{{ !empty($staff_data->date_of_termination) ? 'background-color: #ffebee !important;' : '' }}">
            <td>{{ $loop->iteration }}</td>
            <td><a href="{{ route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($staff_data->id)]) }}">{{ $staff_data->first_name }}</a></td>
            <td><a href="{{ route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($staff_data->id)]) }}">{{ $staff_data->last_name }}</a></td>
            <td>{{ $staff_data->user->airport->iata_code ?? 'N/A' }}</td>
            <td>{{ $staff_data->designation->name ?? 'N/A' }}</td>
            <td>{{ $staff_data->company_doj }}</td>
            <td>{{ $staff_data->date_of_termination }}</td>
            <td>{{ $staff_data->reason_of_termination }}</td>
            <td></td>
        </tr>
        @endforeach

        @if(!isset($sorted_grouped_data->keys()[$loop->index + 1]) || substr($sorted_grouped_data->keys()[$loop->index + 1], 0, 4) !== $year)
        <tr class="fw-bold bg-light">
            <td colspan="5">{{ $year }} Total</td>
            <td class="text-success">+{{ $yearlyTotals[$year]['joined'] }}</td>
            <td class="text-danger">-{{ $yearlyTotals[$year]['left'] }}</td>
            <td></td>
            <td class="{{ $yearlyTotals[$year]['total'] > 0 ? 'text-success' : 'text-danger' }}">{{ $yearlyTotals[$year]['total'] > 0 ? '+' : '' }}{{ $yearlyTotals[$year]['total'] }}</td>
        </tr>
        @endif
        @endforeach
        @endif

        <tr class="fw-bolder bg-secondary">
            <td colspan="{{ request('total_only') ? '1' : '5' }}">Grand Total</td>
            <td class="text-success">+{{ $grandTotal['joined'] }}</td>
            <td class="text-danger">-{{ $grandTotal['left'] }}</td>
            @if(!request('total_only'))
            <td></td>
            @endif
            <td class="{{ $grandTotal['total'] > 0 ? 'text-success' : 'text-danger' }}">{{ $grandTotal['total'] > 0 ? '+' : '' }}{{ $grandTotal['total'] }}</td>
        </tr>
    </tbody>
</table>