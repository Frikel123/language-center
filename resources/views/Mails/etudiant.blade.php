<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap');

        body {
            font-family: 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        .email-wrapper {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #4a90e2;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }

        .email-body {
            padding: 40px 30px;
        }

        .email-title {
            font-size: 24px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .email-subtitle {
            font-size: 18px;
            font-weight: 400;
            color: #34495e;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ecf0f1;
        }

        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .message {
            font-size: 16px;
            margin-bottom: 30px;
        }

        .email-footer {
            background-color: #ecf0f1;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #7f8c8d;
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <div class="header">
            <h1>LightSchool Academy</h1>
        </div>
        <div class="email-body">
            <h1 class="email-title">{{ $emailTitle }}</h1>
            <p class="greeting">Hello {{ $etudiantName }},</p>
            <div class="message">
                {{ $emailMessage }}
            </div>
        </div>
        <div class="email-footer">
            <p>Thank you for your attention!</p>
            <p>&copy; {{ date('Y') }} LightSchool Academy. All rights reserved.</p>
        </div>
    </div>
</body>

</html>
