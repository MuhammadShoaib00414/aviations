<!DOCTYPE html>
<html>
<head>
    <title>Password Reset OTP</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 6px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
    <h2 style="color: #333;">Hello {{ $name }},</h2>

    <p style="font-size: 16px; color: #555;">You recently requested to reset your password.</p>

    <p style="font-size: 16px; color: #555;">Here is your One-Time Password (OTP):</p>

    <p style="font-size: 24px; font-weight: bold; color: #1a73e8; text-align: center; margin: 20px 0;">
        {{ $otp }}
    </p>

    <p style="font-size: 14px; color: #999;">This OTP is valid for the next 10 minutes.</p>

    <p style="font-size: 16px; color: #555;">If you did not request a password reset, please ignore this email.</p>

    <p style="margin-top: 30px; font-size: 14px; color: #999;">Regards,<br>Team</p>
</div>
</body>
</html>
