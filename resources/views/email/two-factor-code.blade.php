<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2FA Verification Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        p {
            line-height: 1.5;
            color: #555;
        }
        .code {
            font-weight: bold;
            font-size: 1.5em;
            color: #007bff;
            display: inline-block;
            margin: 10px 0;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9em;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>2FA Verification Code</h1>
        <p>Hello,{{ $user->name }}
        </p>
        <p>Your 2FA verification code is:</p>
        <p class="code">{{ $twoFactorCode }}</p>
        <p>The code expires in 60 day's.</p>
        <div class="footer">
            <p>Thank you for using our services!</p>
        </div>
    </div>
</body>
</html>
