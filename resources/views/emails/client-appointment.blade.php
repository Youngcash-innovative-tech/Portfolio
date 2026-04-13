<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            background: #ffffff;
            margin: auto;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }
        .header {
            background: #111827;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 25px;
            color: #374151;
        }
        .details {
            background: #f9fafb;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
        .footer {
            text-align: center;
            padding: 15px;
            font-size: 12px;
            color: #9ca3af;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            background: #111827;
            color: #fff;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h2>✅ Appointment Confirmed</h2>
    </div>

    <div class="content">
        <p>Hello <strong>{{ $data['fullName'] }}</strong>,</p>

        <p>Your appointment has been successfully scheduled. 🎉</p>

        <div class="details">
            <p><strong>Date:</strong> {{ $data['appointmentDate'] }}</p>
            <p><strong>Time:</strong> {{ $data['appointmentTime'] }}</p>
        </div>

        <p>We look forward to seeing you. If you need to reschedule, please contact us.</p>

        <a href="#" class="btn">Contact Support</a>
    </div>

    <div class="footer">
        © {{ date('Y') }} Your Company. All rights reserved.
    </div>

</div>

</body>
</html>
