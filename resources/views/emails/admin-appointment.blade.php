<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Appointment Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">

    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 20px; border-radius: 8px;">

        <h2 style="color: #2c3e50;">Appointment Confirmed</h2>

        <p>Hello {{ $data['fullName'] }},</p>

        <p>Your appointment has been received successfully. Below are your details:</p>

        <hr>

        <p><strong>Date:</strong> {{ $data['appointmentDate'] }}</p>
        <p><strong>Time:</strong> {{ $data['appointmentTime'] }}</p>

        @if(!empty($data['email']))
            <p><strong>Email:</strong> {{ $data['email'] }}</p>
        @endif

        @if(!empty($data['phone']))
            <p><strong>Phone:</strong> {{ $data['phone'] }}</p>
        @endif

        <hr>

        <p>We will contact you shortly to confirm your appointment.</p>

        <p style="margin-top: 30px;">
            Regards,<br>
            <strong>Your Company Name</strong>
        </p>

    </div>

</body>
</html>
