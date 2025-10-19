<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard</title>
</head>
<body>
    <h1>Welcome Seller!</h1>
    <p>You are logged in as: <strong>{{ $user->email }}</strong></p>
    <a href="{{ route('dashboard') }}">Go back to Dashboard</a>
</body>
</html>
