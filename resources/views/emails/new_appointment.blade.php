<!DOCTYPE html>
<html>
<head>
    <title>New Appointment</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <div style="background-color: #f0f0f0; padding: 20px; border-radius: 10px; margin: 20px auto; max-width: 500px;">
      <centre> <h1 style="color: #0066cc; text-decoration: none; font-weight: bold; margin-bottom: 10px; text-align: center;">Appointment for {{ $motherName }}</h1></centre>
    <p style="font-size: 16px; margin-bottom: 20px;">Dear {{ $expertName }}</p>
    <p style="font-size: 16px; margin-bottom: 20px;">A new appointment has been created for you.</p>

        <h2 style="color: #0066cc; text-decoration: underline; font-weight: bold; margin-bottom: 10px;">Details:</h2>
        <table style="border-collapse: collapse; width: 100%;">
            <tr>
                <td style="padding: 10px; font-weight: bold; width: 30%; vertical-align: top;">Mother Name:</td>
                <td style="padding: 10px; vertical-align: top;">{{ $motherName }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; font-weight: bold; vertical-align: top;">Suggested Date:</td>
                <td style="padding: 10px; vertical-align: top;">{{ $appointment->suggested_date }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; font-weight: bold; vertical-align: top;">Suggested Time:</td>
                <td style="padding: 10px; vertical-align: top;">{{ $appointment->suggested_time }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; font-weight: bold; vertical-align: top;">Reason:</td>
                <td style="padding: 10px; vertical-align: top;">{{ $appointment->reason }}</td>
            </tr>
        </table>
        <p style="font-size: 14px; margin-top: 30px;">Created by: {{ $createdByName }}</p>
        <p style="font-size: 14px; margin-top: 20px;">Thank you for your attention.</p>
     <centre>   <a href="#" style="display: inline-block; background-color: #4CAF50; text-align: center; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; margin-top: 20px;">Accept Appointment</a></centre>
    </div>
</body>
</html>
