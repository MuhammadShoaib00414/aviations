<!DOCTYPE html>
<html>
<head>
    <title>Account Created</title>
</head>
<body>
    <h2>Hello {{ $user->name }},</h2>

    <p>Your account has been created successfully.</p>
    <p>You can now login using your email: <strong>{{ $user->email }}</strong></p>

    <p>Regards,<br>Team</p>
</body>
</html>
