<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

    <h2>Register User</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="/register">
        @csrf

        <div>
            <label>Name:</label>
            <input type="text" name="name">
        </div>

        <div>
            <label>Email:</label>
            <input type="email" name="email">
        </div>

        <div>
            <label>Phone (WhatsApp number):</label>
            <input type="text" name="phone">
        </div>

        <div>
            <label>Password:</label>
            <input type="password" name="password">
        </div>

        <div>
            <label>Confirm Password:</label>
            <input type="password" name="password_confirmation">
        </div>

        <button type="submit">Register</button>
    </form>

</body>
</html>