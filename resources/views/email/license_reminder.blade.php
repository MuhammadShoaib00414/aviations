<!DOCTYPE html>
<html>
<head>
    <title>{{ $emailData['email_subject'] }}</title>
</head>
<body>
    {!! nl2br(e($emailBody)) !!}
    <p>Regards,<br>Your Company</p>
</body>
</html>