<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPAMAST SSG | Event Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
            --muted: #706B60;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: var(--cream);
            color: var(--black);
            line-height: 1.6;
        }

        /* HEADER */

        header {
            background: var(--forest);
            padding: 17px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .15);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 21px;
            font-weight: 800;
            color: var(--gold);
            letter-spacing: .5px;
        }

        .logo span {
            display: block;
            font-size: 10px;
            color: var(--cream);
            letter-spacing: 2.5px;
            font-weight: 600;
        }

        nav {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: var(--cream);
            font-weight: 600;
            font-size: 14px;
            transition: .2s ease;
        }

        nav a:hover {
            color: var(--gold);
        }

        nav .nav-button {
            background: var(--orange);
            color: var(--white);
            padding: 10px 21px;
            border-radius: 9px;
            box-shadow: 0 5px 14px rgba(255, 107, 0, .2);
        }

        nav .nav-button:hover {
            background: #E95700;
            color: var(--white);
            transform: translateY(-2px);
        }

        /* HERO SECTION */

        .hero {
            padding: 100px 8%;
            background:
                radial-gradient(circle at 85% 20%, rgba(255, 211, 78, .15), transparent 30%),
                linear-gradient(135deg, var(--forest), #002B17);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 55px;
            min-height: 570px;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border: 1px solid rgba(255, 211, 78, .15);
            border-radius: 50%;
            right: -150px;
            bottom: -220px;
        }

        .hero-content {
            max-width: 660px;
            position: relative;
            z-index: 1;
        }

        .tag {
            display: inline-block;
            background: rgba(255, 211, 78, .14);
            color: var(--gold);
            border: 1px solid rgba(255, 211, 78, .35);
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 24px;
        }

        h1 {
            font-size: clamp(38px, 5vw, 62px);
            line-height: 1.12;
            margin-bottom: 23px;
            color: var(--cream);
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        h1 span {
            color: var(--gold);
        }

        .hero-content > p {
            color: rgba(255, 249, 239, .8);
            font-size: 16px;
            max-width: 580px;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .button {
            display: inline-block;
            padding: 14px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: .25s ease;
            text-align: center;
        }

        .primary {
            background: var(--orange);
            color: var(--white);
            box-shadow: 0 7px 20px rgba(255, 107, 0, .23);
        }

        .primary:hover {
            background: #E95700;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 107, 0, .3);
        }

        .secondary {
            background: var(--cream);
            color: var(--forest);
            border: 1px solid rgba(255, 211, 78, .5);
        }

        .secondary:hover {
            background: var(--gold);
            transform: translateY(-3px);
        }

        /* HERO CARD */

        .hero-card {
            background: var(--cream);
            padding: 35px;
            border-radius: 22px;
            min-width: 270px;
            max-width: 330px;
            width: 100%;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .2);
            border: 1px solid rgba(255, 255, 255, .5);
            position: relative;
            z-index: 1;
        }

        .hero-card .symbol {
            width: 65px;
            height: 65px;
            background: var(--gold);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin-bottom: 23px;
        }

        .hero-card h2 {
            font-size: 24px;
            color: var(--forest);
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .hero-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .hero-card-line {
            width: 50px;
            height: 4px;
            border-radius: 10px;
            background: var(--orange);
            margin-top: 22px;
        }

        /* FEATURES */

        .features {
            padding: 85px 8%;
            text-align: center;
            background: var(--cream);
        }

        .section-label {
            color: var(--orange);
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
        }

        .features h2 {
            font-size: 35px;
            color: var(--forest);
            margin: 10px 0;
        }

        .section-description {
            color: var(--muted);
            margin-bottom: 42px;
            font-size: 15px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            text-align: left;
        }

        .feature {
            background: var(--white);
            padding: 27px 24px;
            border-radius: 16px;
            border: 1px solid #EDE3D3;
            transition: .25s ease;
            box-shadow: 0 5px 18px rgba(0, 59, 32, .035);
        }

        .feature:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 30px rgba(0, 59, 32, .09);
            border-color: var(--light-orange);
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            background: #FFF0DD;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin-bottom: 20px;
        }

        .feature h3 {
            font-size: 17px;
            color: var(--forest);
            margin-bottom: 9px;
        }

        .feature p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* CALL TO ACTION */

        .cta {
            margin: 0 8% 75px;
            padding: 55px 25px;
            background:
                radial-gradient(circle at 90% 10%, rgba(255, 211, 78, .15), transparent 30%),
                linear-gradient(135deg, var(--forest), #075C35);
            color: var(--cream);
            border-radius: 22px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 59, 32, .15);
        }

        .cta h2 {
            font-size: 31px;
            margin-bottom: 10px;
        }

        .cta p {
            color: rgba(255, 249, 239, .8);
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* FOOTER */

        footer {
            padding: 27px 8%;
            background: var(--forest);
            color: rgba(255, 249, 239, .75);
            text-align: center;
            border-top: 4px solid var(--orange);
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .hero {
                padding: 75px 6%;
            }

            .feature-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            header {
                padding: 16px 5%;
                flex-wrap: wrap;
            }

            nav {
                gap: 15px;
            }

            .hero {
                flex-direction: column;
                align-items: flex-start;
                padding: 65px 6%;
                gap: 40px;
            }

            .hero-card {
                max-width: 100%;
            }

            .features {
                padding: 65px 6%;
            }

            .cta {
                margin: 0 5% 50px;
            }
        }

        @media (max-width: 520px) {
            header {
                align-items: flex-start;
            }

            nav {
                width: 100%;
                justify-content: space-between;
                gap: 8px;
            }

            nav a {
                font-size: 12px;
            }

            nav .nav-button {
                padding: 8px 13px;
            }

            .hero {
                padding: 55px 5%;
            }

            h1 {
                font-size: 39px;
            }

            .hero-content > p {
                font-size: 14px;
            }

            .buttons {
                flex-direction: column;
                width: 100%;
            }

            .buttons .button {
                width: 100%;
            }

            .features {
                padding: 55px 5%;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .features h2 {
                font-size: 28px;
            }

            .cta {
                margin: 0 5% 45px;
                padding: 40px 20px;
            }

            .cta h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">
            SPAMAST SSG
            <span>EVENT MANAGEMENT SYSTEM</span>
        </div>

        <nav>
            <a href="#home">Home</a>
            <a href="#features">Features</a>
            <a href="{{ route('login') }}" class="nav-button">Login</a>
        </nav>
    </header>

    <main>

        <section class="hero" id="home">

            <div class="hero-content">

                <span class="tag">
                    STUDENT LEADERSHIP • CAMPUS EVENTS
                </span>

                <h1>
                    Every Event.<br>
                    Every Student.<br>
                    <span>One System.</span>
                </h1>

                <p>
                    Welcome to the SPAMAST SSG Event Management System.
                    A centralized platform designed to organize campus
                    events, manage student participation, monitor attendance,
                    and keep track of sanctions.
                </p>

                <div class="buttons">
                    <a href="{{ route('register') }}" class="button primary">
                        Get Started →
                    </a>

                    <a href="#features" class="button secondary">
                        Explore Features
                    </a>
                </div>

            </div>

            <div class="hero-card">
                <div class="symbol">🎓</div>

                <h2>Organize. Participate. Lead.</h2>

                <p>
                    Bringing student organizations and campus activities
                    together through one organized digital platform.
                </p>

                <div class="hero-card-line"></div>
            </div>

        </section>

        <section class="features" id="features">

            <span class="section-label">What You Can Do</span>

            <h2>Everything in One Place</h2>

            <p class="section-description">
                Tools to support student affairs and event management.
            </p>

            <div class="feature-grid">

                <article class="feature">
                    <div class="feature-icon">👥</div>

                    <h3>Register Students</h3>

                    <p>
                        Organize student information and maintain
                        accessible registration records.
                    </p>
                </article>

                <article class="feature">
                    <div class="feature-icon">📅</div>

                    <h3>Manage Events</h3>

                    <p>
                        Keep campus activities organized with clear
                        event information and schedules.
                    </p>
                </article>

                <article class="feature">
                    <div class="feature-icon">✓</div>

                    <h3>Attendance</h3>

                    <p>
                        Record and monitor student attendance during
                        school activities and events.
                    </p>
                </article>

                <article class="feature">
                    <div class="feature-icon">📋</div>

                    <h3>Sanctions</h3>

                    <p>
                        Maintain organized records of event-related
                        sanctions and student accountability.
                    </p>
                </article>

            </div>
        </section>

        <section class="cta" id="register">

            <h2>Be Part of Every Campus Event</h2>

            <p>
                Stay organized, stay informed, and stay involved.
            </p>

            <a href="{{ route('register') }}" class="button secondary">
                Register Now
            </a>

        </section>

    </main>

    <footer>
        <p>
            © <span id="year"></span> SPAMAST SSG Event Management System.
            All rights reserved.
        </p>
    </footer>

    <script>
        document.getElementById("year").textContent =
            new Date().getFullYear();
    </script>

</body>
</html>
