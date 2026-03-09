<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body style="text-align:center">
    <h1>Registration Form</h1>
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <label>User Name:</label>
        <input type="text" name="username" /><br><br>
        <label>Email:</label>
        <input type="email" name="email" /><br><br>
        <label>Password:</label>
        <input type="password" name="password" /><br><br>
        <label>Role:</label>
        <input type="text" name="role" /><br><br>
        <button type="submit">Register</button>
    </form>
    <a href="{{ route('logout') }}">Logout</a>
</body>
</html>