<h1>Activity Logs for {{ $user->name }}</h1>

<table border="1">
    <tr>
        <th>#</th>
        <th>Activity</th>
        <th>URL</th>
        <th>Method</th>
        <th>IP Address</th>
        <th>Details</th>
        <th>Time</th>
    </tr>
    @foreach ($logs as $log)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $log->activity }}</td>
            <td>{{ $log->url }}</td>
            <td>{{ $log->method }}</td>
            <td>{{ $log->ip_address }}</td>
            <td>{{ $log->details }}</td>
            <td>{{ $log->created_at }}</td>
        </tr>
    @endforeach
</table>
