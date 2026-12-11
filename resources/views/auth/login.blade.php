
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cat Island | Passenger Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #06366b, #0876c9);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 580px;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 15px 45px rgba(0,0,0,.2);
        }

        .left-panel {
            background: linear-gradient(145deg, #0756a2, #062e60);
            color: white;
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            font-size: 28px;
            font-weight: bold;
            color: #ffda44;
            margin-bottom: 25px;
        }

        .left-panel h1 {
            font-size: 35px;
            font-weight: bold;
            line-height: 1.3;
        }

        .left-panel p {
            color: #e0ecfa;
            line-height: 1.7;
            margin-top: 12px;
        }

        .bus-image {
            width: 100%;
            height: 190px;
            object-fit: contain;
            margin: 20px 0;
        }

        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px;
        }

        .login-box {
            width: 100%;
            max-width: 370px;
        }

        .mini-label {
            color: #e2a900;
            font-weight: bold;
            letter-spacing: 2px;
            font-size: 12px;
        }

        .login-box h2 {
            color: #073b75;
            font-weight: bold;
            margin-top: 12px;
        }

        .form-control {
            padding: 12px;
            border-radius: 9px;
        }

        .form-label {
            font-weight: 600;
            color: #26384c;
        }

        .login-btn {
            background: #ffca28;
            border: none;
            color: #073b75;
            padding: 13px;
            border-radius: 9px;
            font-weight: bold;
            width: 100%;
        }

        .login-btn:hover {
            background: #f0b900;
        }

        .passenger-btn {
            display: block;
            width: 100%;
            padding: 13px;
            border: 2px solid #0756a2;
            border-radius: 9px;
            color: #0756a2;
            background: white;
            text-decoration: none;
            text-align: center;
            font-weight: bold;
            transition: .2s;
        }

        .passenger-btn:hover {
            background: #0756a2;
            color: white;
        }

        .register-link {
            color: #0756a2;
            font-weight: bold;
            text-decoration: none;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .left-panel {
                padding: 30px;
            }

            .left-panel h1 {
                font-size: 27px;
            }

            .bus-image {
                height: 130px;
            }

            .right-panel {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- LEFT PANEL -->
    <div class="left-panel">

        <div class="brand">CAT ISLAND</div>

        <h1>Your Journey Starts Here!</h1>

        <p>
            Book your bus tickets, choose your preferred seats,
            and check your travel schedules through our online
            ticketing and seat reservation system.
        </p>

        <img
            src="{{ asset('images/cat-island-bus-final.png') }}"
            alt="Cat Island Bus"
            class="bus-image"
        >

        <small>
            ONLINE TICKETING AND SEAT RESERVATION SYSTEM
        </small>

    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">

        <div class="login-box">

            <div class="mini-label">WELCOME PASSENGER</div>

            <h2>Sign In</h2>

            <p class="text-secondary mb-4">
                Enter your account details to continue.
            </p>

            <!-- ERROR MESSAGE -->
            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- LOGIN FORM -->
            <form action="{{ route('login.attempt') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <button type="submit" class="login-btn">
                    SIGN IN
                </button>

            </form>

            <!-- DIVIDER -->
            <div class="text-center my-3">
                <span class="text-secondary">OR</span>
            </div>

            <!-- CONTINUE AS PASSENGER -->
            <a
                href="{{ route('trips.search') }}"
                class="passenger-btn"
            >
                <i class="bi bi-bus-front-fill"></i>
                CONTINUE AS PASSENGER
            </a>

            <!-- REGISTER LINK -->
            <p class="text-center text-secondary small mt-4">
                Don't have an account?
                <a href="{{ route('register') }}" class="register-link">
                    Register here
                </a>
            </p>

            <p class="text-secondary small text-center mt-3">
                Cat Island Online Ticketing System
            </p>

        </div>

    </div>

</div>

</body>
</html>
