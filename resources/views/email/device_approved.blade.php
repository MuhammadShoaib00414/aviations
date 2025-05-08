<h2>Hello {{ $device->user->name }},</h2>

<p>Your device ({{ $device->device_name ?? 'Unknown Device' }}) has been <strong>approved</strong>.</p>

<p>You can now use it to access the system.</p>

<p>Thank you,<br/>Support Team</p>
