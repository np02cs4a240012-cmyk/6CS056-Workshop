
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <p>Email:</p>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <p>Password:</p>
        <input type="password" name="password" required>

        <br><br>
        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
</body>
</html>
