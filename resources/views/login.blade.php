<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body style="text-align:center">
    <h1>Login Form</h1>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <label>User Name:</label>
        <input type="text" name="username" /><br><br>
        <label>Password:</label>
        <input type="password" name="password" /><br><br>
        <button type="submit">Login</button>
    </form>
    <br><br>
    <a href= "{{ route('register.form') }}" >Registration</a>
</body>
</html>