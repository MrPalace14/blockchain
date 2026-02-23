<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Reservation Invitation</title>
</head>
<body>
    <h1>Hello,</h1>
    <p>You have been invited to complete your account creation process.</p>
    <p>Click the link below to proceed:</p>
    <p>
        <a href="{{ $link }}" target="_blank">{{ $link }}</a>
    </p>
    <p>This link will expire in 7 days. After that, the link will no longer be valid.</p>
</body>
</html>
