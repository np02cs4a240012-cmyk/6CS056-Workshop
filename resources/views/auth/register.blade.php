
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <p>Name:</p>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <p>Email:</p>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <p>Password:</p>
        <input type="password" name="password" required>

        <p>Confirm Password:</p>
        <input type="password" name="password_confirmation" required>

        <br><br>
        <button type="submit">Register</button>
    </form>

    <p>Already registered? <a href="{{ route('login') }}">Login</a></p>
</body>
</html>
