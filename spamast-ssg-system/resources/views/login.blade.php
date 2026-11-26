<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPAMAST SSG</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --forest: #003B20;
            --forest-light: #075C35;
            --orange: #FF6B00;
            --gold: #FFD34E;
            --cream: #FFF9EF;
            --black: #111111;
            --light-orange: #FFC078;
            --white: #FFFFFF;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(255, 211, 78, .22), transparent 35%),
                linear-gradient(135deg, var(--forest), #001F11);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: var(--black);
            position: relative;
            overflow: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 107, 0, .13);
            pointer-events: none;
        }

        body::before {
            width: 340px;
            height: 340px;
            top: -130px;
            right: -100px;
        }

        body::after {
            width: 260px;
            height: 260px;
            bottom: -110px;
            left: -80px;
            background: rgba(255, 211, 78, .12);
        }

        .card {
            position: relative;
            z-index: 1;
            background: var(--cream);
            width: 100%;
            max-width: 440px;
            padding: 42px 38px;
            border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, .35);
            box-shadow: 0 24px 65px rgba(0, 0, 0, .28);
        }

        .brand {
            text-align: center;
            margin-bottom: 34px;
        }

        .brand-mark {
            width: 62px;
            height: 62px;
            margin: 0 auto 15px;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--orange), #E95700);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 25px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(255, 107, 0, .25);
        }

        .brand h2 {
            color: var(--forest);
            font-size: 26px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand span {
            display: block;
            font-size: 10px;
            letter-spacing: 3px;
            color: #777064;
            margin-top: 6px;
            font-weight: 700;
        }

        h1 {
            font-size: 25px;
            color: var(--forest);
            margin-bottom: 7px;
        }

        .sub {
            color: #777064;
            font-size: 14px;
            margin-bottom: 26px;
        }

        label {
            display: block;
            font-weight: 700;
            font-size: 13px;
            color: var(--black);
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #E4D9C8;
            border-radius: 11px;
            font-size: 14px;
            margin-bottom: 20px;
            outline: none;
            background: var(--white);
            color: var(--black);
            transition: .2s ease;
        }

        input:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 4px rgba(255, 107, 0, .12);
        }

        input::placeholder {
            color: #A49B8D;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--orange), #E95700);
            color: var(--white);
            border: none;
            border-radius: 11px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
            box-shadow: 0 7px 17px rgba(255, 107, 0, .22);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(255, 107, 0, .3);
        }

        .error {
            background: #FCE8E4;
            color: #A52B1D;
            border: 1px solid #F4C5BB;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .switch {
            text-align: center;
            margin-top: 24px;
            font-size: 13px;
            color: #777064;
        }

        .switch a {
            color: var(--forest);
            font-weight: 800;
            text-decoration: none;
        }

        .switch a:hover {
            color: var(--orange);
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 17px;
            font-size: 13px;
            color: #777064;
            text-decoration: none;
            transition: .2s;
        }

        .back:hover {
            color: var(--orange);
        }

        .bottom-line {
            width: 55px;
            height: 4px;
            background: var(--gold);
            border-radius: 10px;
            margin: 0 auto 25px;
        }

        @media (max-width: 480px) {
            .card {
                padding: 34px 25px;
            }

            .brand h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>
    <div class="card">

        <div class="brand">
            <div class="brand-mark">S</div>
            <h2>SPAMAST SSG</h2>
            <span>EVENT MANAGEMENT SYSTEM</span>
        </div>

        <div class="bottom-line"></div>

        <h1>Welcome Back!</h1>
        <p class="sub">Log in to your account to continue.</p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit">Login to Account</button>
        </form>

        <p class="switch">
            No account yet?
            <a href="{{ route('register') }}">Register here</a>
        </p>

        <a class="back" href="{{ url('/') }}">
            &larr; Back to Home
        </a>

    </div>
</body>
</html>
