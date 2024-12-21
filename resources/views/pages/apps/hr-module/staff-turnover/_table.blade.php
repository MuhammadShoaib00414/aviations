<table class="table dataTable mt-4 tableStandard">
    <thead>
        <tr>
            <th class="px-4 align-middle">No</th>
            <th class="px-4 align-middle text-nowrap">First Name</th>
            <th class="px-4 align-middle text-nowrap">Last Name</th>
            <th class="px-4 align-middle">Station</th>
            <th class="px-4 align-middle">Position</th>
            <th class="px-4 align-middle">DOJ</th>
            <th class="px-4 align-middle">DOT</th>
            <th class="px-4 align-middle text-nowrap">Reason Of Termination</th>
            <th class="px-4 align-middle">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sorted_grouped_data as $monthYear => $employees)
        <tr class="dateRow" style="background-color: #e3f2fd;">
            <td>
            @if(request('period') === 'yearly')
    {{ $monthYear }}
@elseif(request('period') === 'quarterly')
    {{ str_replace('-', ' ', $monthYear) }}
@elseif(request('period') === 'weekly')
    {{ $monthYear }}
@else
    {{ \Carbon\Carbon::parse($monthYear . '-01')->format('M, Y') }}
@endif


            </td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="fw-bolder fs-6 text-success">
                +{{ $employees->count() }}
            </td>
            <td class="fw-bolder fs-6 text-danger">
                -{{ $employees->whereNotNull('company_dot')->count() }}
            </td>
            <td></td>
            <td class="fw-bolder fs-6 text-success">
                +{{ $totals[$monthYear] ?? 0 }}
            </td>
        </tr>
        @php
        $employeeCounter = 1;
        @endphp

        @foreach($employees as $staff_data)
        <tr>
            <td>{{ $employeeCounter++ }}</td>
            <td>
                <a href="{{ route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($staff_data->id)]) }}">
                    {{ $staff_data->first_name }}
                </a>
            </td>
            <td>
                <a href="{{ route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($staff_data->id)]) }}">
                    {{ $staff_data->last_name }}
                </a>
            </td>
            <td>{{ $staff_data->user->airport->iata_code ?? 'N/A' }}</td>
            <td>{{ $staff_data->designation->name ?? 'N/A' }}</td>
            <td>{{ $staff_data->company_doj }}</td>
            <td>{{ $staff_data->company_dot }}</td>
            <td>{{ $staff_data->reason_of_termination }}</td>
            <td></td>
        </tr>
        @endforeach
        @endforeach
    </tbody>
</table>