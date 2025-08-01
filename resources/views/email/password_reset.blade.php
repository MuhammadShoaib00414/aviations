<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Reset</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 40px;">
<table align="center" width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; background-color: #ffffff; padding: 40px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
    <tr>
        <td align="center" style="padding-bottom: 30px;">
            <h2 style="color: #333;">Hello {{ $name }}</h2>
            <p style="color: #555; font-size: 16px;">You are receiving this email because we received a password reset request for your account.</p>
        </td>
    </tr>
    <tr>
        <td align="center" style="padding: 20px 0;">
            <a href="{{ $resetUrl }}" style="background-color: #0d6efd; color: #fff; text-decoration: none; padding: 12px 30px; border-radius: 5px; font-size: 16px; display: inline-block;">Reset Password</a>
        </td>
    </tr>
    <tr>
        <td align="center" style="padding-top: 20px;">
            <p style="color: #888; font-size: 14px;">This password reset link will expire in 60 minutes.</p>
            <p style="color: #888; font-size: 14px;">If you did not request a password reset, no further action is required.</p>
        </td>
    </tr>
    <tr>
        <td align="center" style="padding-top: 30px;">
            <p style="color: #333; font-size: 16px;">Regards,<br><strong>Aviation</strong></p>
        </td>
    </tr>
</table>
</body>
</html>
