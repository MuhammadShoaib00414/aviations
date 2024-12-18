{{--<!DOCTYPE html>--}}
{{--<html>--}}
{{--<head>--}}
{{--    <title>Flight Delay Notification</title>--}}
{{--</head>--}}
{{--<body>--}}
{{--<h2>Flight Delay Notification</h2>--}}
{{--<p><strong>Airline:</strong> {{ $delayDetails['airline'] }}</p>--}}
{{--<p><strong>Delay Code:</strong> {{ $delayDetails['delay_code'] }}</p>--}}
{{--<p><strong>Description:</strong> {{ $delayDetails['description'] }}</p>--}}
{{--<p>Please take the necessary actions.</p>--}}
{{--</body>--}}
{{--</html>--}}


<h1>New Delay Code Notification</h1>
<p>Dear User,</p>
<p>A new delay code has been added:</p>
<ul>
    <li>Group Name: {{ $delayCode->delay_code_group_id }}</li>
    <li>Airline: {{ $delayCode->airline }}</li>
    <li>Description: {{ $delayCode->description }}</li>
</ul>
