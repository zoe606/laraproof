<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New User Registration</title>
</head>
<body>
    <h1>New User Registration</h1>

    <p>A new user has registered on the platform:</p>

    <ul>
        <li><strong>Name:</strong> {{ $userName }}</li>
        <li><strong>Email:</strong> {{ $userEmail }}</li>
        <li><strong>Registered at:</strong> {{ $registeredAt }}</li>
    </ul>

    <p>Best regards,<br>The System</p>
</body>
</html>
