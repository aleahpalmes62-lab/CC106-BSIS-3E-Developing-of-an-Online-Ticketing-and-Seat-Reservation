
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Registration | Cat Island</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #F2F6FA;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .register-container {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo h1 {
            color: #07549B;
            font-size: 27px;
        }

        .logo p {
            color: #666;
            margin-top: 8px;
            font-size: 14px;
        }

        .yellow-line {
            width: 65px;
            height: 4px;
            background: #FFCC33;
            margin: 15px auto;
            border-radius: 5px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #D5DDE5;
            border-radius: 7px;
            outline: none;
        }

        input:focus {
            border-color: #07549B;
        }

        .register-btn {
            width: 100%;
            padding: 13px;
            background: #07549B;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
        }

        .login-link a {
            color: #07549B;
            font-weight: bold;
            text-decoration: none;
        }

        .error {
            color: #C62828;
            font-size: 13px;
            margin-bottom: 12px;
        }
    </style>
</head>

<body>
<div class="register-container">

    <div class="logo">
        <h1>CAT ISLAND</h1>
        <div class="yellow-line"></div>
        <p>Passenger Registration</p>
        <p>Create your account to book your trip.</p>
    </div>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                value="{{ old('name') }}"
                placeholder="Enter your full name" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                placeholder="Create a password" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation"
                name="password_confirmation"
                placeholder="Confirm your password" required>
        </div>

        <button type="submit" class="register-btn">
            Create Account
        </button>
    </form>

    <div class="login-link">
        Already have an account?
        <a href="{{ route('login') }}">Login Here</a>
    </div>

</div>
</body>
</html>
