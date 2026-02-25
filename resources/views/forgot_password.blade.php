<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Email Template</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI",
            Roboto, Inter, Arial, sans-serif;
            color: #000000;
        }

        .wrapper {
            width: 100%;
            padding: 48px 16px;
            box-sizing: border-box;
        }

        .card {
            max-width: 460px;
            margin: 0 auto;
            padding: 32px;
            border: 1px solid #000000;
        }

        .title {
            font-size: 20px;
            font-weight: 500;
            margin-bottom: 12px;
            letter-spacing: -0.2px;
        }

        .text {
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .code-wrapper {
            border: 1px solid #000000;
            padding: 20px 0;
            margin-bottom: 28px;
            text-align: center;
        }

        .code {
            font-size: 28px;
            font-weight: 600;
            letter-spacing: 6px;
        }

        .hint {
            font-size: 12px;
            line-height: 1.5;
            opacity: 0.85;
        }

        .divider {
            height: 1px;
            background: #000000;
            margin: 32px 0 16px;
        }

        .footer {
            font-size: 11px;
            text-align: center;
            opacity: 0.7;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="card">
        <div class="title">Your new generated password</div>
        <div class="text">
            Enter the following password to login.
        </div>
        <div class="code-wrapper">
            <div class="code">{{$newPassword}}</div>
        </div>
        <div class="hint">
            If you didn’t request this password, you can safely ignore this email.
        </div>
        <div class="divider"></div>
        <div class="footer">
            © 2026 Nodis
        </div>
    </div>
</div>
</body>
</html>
