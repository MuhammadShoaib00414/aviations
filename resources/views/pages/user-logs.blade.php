<!-- resources/views/pages/user-logs.blade.php -->

<x-default-layout>
    <h3>User Logs</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Event</th>
                <th>IP Address</th>
                <th>Timestamp</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
                <tr>
                    <td>{{ ucfirst($log->event) }}</td>
                    <td>{{ $log->ip_address ?? 'N/A' }}</td>
                    <td>{{ $log->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-default-layout>
