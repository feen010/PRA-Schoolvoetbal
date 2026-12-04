
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Schoolvoetbaltoernooi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #174A8B;
            background: #ffffff;
        }

        /* NAVIGATIEBALK */
        .site-header {
            background: #ffffff;
            border-bottom: 3px solid #EAF3FF;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .nav-inner {
            max-width: 1200px;
            min-height: 85px;
            margin: auto;
            padding: 10px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .logo img {
            width: 220px;
            height: auto;
            display: block;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            color: #174A8B;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #2468BD;
        }

        .nav-links .login-button {
            background: #2468BD;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
        }

        .nav-links .login-button:hover {
            background: #174A8B;
            color: white;
        }

        /* HOMEPAGE */
        .hero {
            max-width: 1200px;
            margin: 55px auto;
            padding: 0 25px;
        }

        .hero-content {
            background: #EAF3FF;
            border-radius: 18px;
            padding: 65px 30px;
            text-align: center;
            border: 1px solid #D5E6FA;
        }

        .hero-icon {
            font-size: 65px;
            margin-bottom: 20px;
        }

        .hero h1 {
            color: #174A8B;
            font-size: 42px;
            margin-bottom: 15px;
        }

        .hero p {
            color: #444444;
            font-size: 19px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        /* KNOPPEN */
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .button {
            display: inline-block;
            padding: 14px 28px;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .button-primary {
            background: #2468BD;
            color: white;
        }

        .button-primary:hover {
            background: #174A8B;
            transform: translateY(-2px);
        }

        .button-secondary {
            background: white;
            color: #174A8B;
            border: 2px solid #2468BD;
        }

        .button-secondary:hover {
            background: #174A8B;
            color: white;
        }

        /* EXTRA INFORMATIE */
        .intro {
            max-width: 900px;
            margin: 70px auto;
            padding: 0 25px;
            text-align: center;
        }

        .intro h2 {
            font-size: 29px;
            margin-bottom: 18px;
        }

        .intro p {
            color: #555555;
            font-size: 16px;
            line-height: 1.8;
        }

        /* FOOTER */
        footer {
            background: #174A8B;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 80px;
            font-size: 14px;
        }

        /* MOBIELE WEERGAVE */
        @media (max-width: 700px) {
            .nav-inner {
                flex-direction: column;
                padding: 15px;
            }

            .logo img {
                width: 190px;
            }

            .nav-links {
                justify-content: center;
                flex-wrap: wrap;
                gap: 18px;
            }

            .hero {
                margin: 30px auto;
            }

            .hero-content {
                padding: 45px 20px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .hero p {
                font-size: 16px;
            }

            .button {
                width: 100%;
                text-align: center;
            }

            .intro h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATIEBALK -->
    <header class="site-header">
        <div class="nav-inner">

            <!-- LOGO -->
            <a href="/" class="logo">
                <img src="{{ asset('images/logo-schoolvoetbal.png') }}"
                     alt="Schoolvoetbaltoernooi logo">
            </a>

            <!-- NAVIGATIE -->
            <nav class="nav-links">

                <a href="/">Home</a>

                <a href="#toernooien">Toernooien</a>

                <a href="#info">Info</a>

                <!-- LARAVEL LOGIN / DASHBOARD -->
                @if (Route::has('login'))
                    @auth

                        <a href="{{ url('/dashboard') }}" class="login-button">
                            Dashboard
                        </a>

                    @else

                        <a href="{{ route('login') }}" class="login-button">
                            Inloggen
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}">
                                Registreren
                            </a>
                        @endif

                    @endauth
                @endif

            </nav>

        </div>
    </header>

    <!-- HOOFDINHOUD -->
    <main>

        <!-- WELKOMSTSECTIE -->
        <section class="hero">
            <div class="hero-content">

                <div class="hero-icon">⚽</div>

                <h1>Schoolvoetbaltoernooi</h1>

                <p>
                    Voor basisscholen en middelbare scholen.
                    Doe mee, speel samen en ontdek wie de kampioen wordt!
                </p>

                <div class="hero-buttons">

                    <a href="#toernooien" class="button button-primary">
                        Toernooien bekijken
                    </a>

                    <a href="#spelregels" class="button button-secondary">
                        Spelregels
                    </a>

                </div>

            </div>
        </section>

        <!-- INTRODUCTIE -->
        <section class="intro" id="info">

            <h2>Welkom bij Schoolvoetbaltoernooi!</h2>

            <p>
                Op deze website kunnen basisscholen en middelbare scholen
                deelnemen aan schoolvoetbaltoernooien.
                Ontdek de beschikbare toernooien, bekijk de spelregels
                en strijd samen met jouw school voor de overwinning!
            </p>

        </section>

    </main>

    <!-- FOOTER -->
    <footer>

        <p>
            &copy; {{ date('Y') }} Schoolvoetbaltoernooi.
            Alle rechten voorbehouden.
        </p>

    </footer>

</body>
</html>
