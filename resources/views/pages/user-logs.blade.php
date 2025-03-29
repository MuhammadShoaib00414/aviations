
<x-default-layout>
    @section('title')
    Login History
    @endsection

    <style>
        .callout.callout-info {
            border-left-color: #117a8b;
        }

        .callout {
            border-left: 5px solid #e9ecef;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .label-warning {
            background-color: #ffc107;
        }

        .label-danger {
            background-color: #dc3545;
        }

        .label-success {
            background-color: #28a745;
        }
    </style>

    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Security</a></li>
                <li><a href="#" class="secondStep">Login History</a></li>
            </ul>
        </div>
    </div>

    <div class="callout callout-info p-4 my-3 bg-white rounded shadow-sm">
        Login logs older than 6 months will be automatically deleted.
    </div>

    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
        </div>
    </div>

    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Username</th>
                    <th class="text-center align-middle text-nowrap px-5">IP Address</th>
                    <th class="text-center align-middle text-nowrap px-5">Date & Time</th>
                    <th class="text-center align-middle text-nowrap px-5">Login Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $index => $log)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $log->user_name ?? 'Unknown User' }}</td> <!-- Updated to use user_name -->
                    <td class="text-center">{{ $log->ip_address }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($log->created_at)->format('Y-m-d H:i') }}</td>
                    <td class="text-center">
                        <span class="label {{ $log->event == 'login' ? 'label-success' : 'label-danger' }} rounded text-center p-1 text-light fw-normal">
                            {{ ucfirst($log->event) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @push('scripts')
    <script>
        // You can add any custom JS here if needed
    </script>
    @endpush

</x-default-layout>