
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Schoolvoetbaltoernooi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-slate-800 antialiased">

    <!-- NAVIGATIEBALK -->
    <header class="sticky top-0 z-50 border-b border-blue-100 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-3">

            <!-- LOGO -->
            <a href="/" class="flex items-center">
                <img
                    src="{{ asset('images/school.png') }}"
                    alt="Schoolvoetbal logo"
                    class="h-16 w-auto object-contain"
                >
            </a>

            <!-- NAVIGATIE -->
            <nav class="hidden items-center gap-8 md:flex">

                <a href="/" class="font-semibold text-school-blue transition hover:text-school-primary">
                    Home
                </a>

                <a href="#toernooien" class="font-medium text-slate-600 transition hover:text-school-primary">
                    Toernooien
                </a>

                <a href="#info" class="font-medium text-slate-600 transition hover:text-school-primary">
                    Info
                </a>

                <a href="{{ route('spelregels') }}" class="font-medium text-slate-600 transition hover:text-school-primary">
                    Spelregels
                </a>

            </nav>

            <!-- LOGIN -->
            <div class="flex items-center gap-3">

                @if (Route::has('login'))
                    @auth

                        <a href="{{ url('/dashboard') }}"
                           class="rounded-xl bg-school-blue px-5 py-3 font-semibold text-white shadow-md transition hover:bg-school-primary">
                            Dashboard
                        </a>

                    @else

                        <a href="{{ route('login') }}"
                           class="rounded-xl bg-school-blue px-6 py-3 font-semibold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-school-primary">
                            Inloggen
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="hidden rounded-xl border border-school-blue px-5 py-3 font-semibold text-school-blue transition hover:bg-school-light sm:block">
                                Registreren
                            </a>
                        @endif

                    @endauth
                @endif

            </div>

        </div>
    </header>


    <!-- HERO SECTIE -->
    <main>

        <section class="relative overflow-hidden bg-gradient-to-br from-school-blue via-school-primary to-blue-500">

            <!-- Decoratieve achtergrond -->
            <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-white/10"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 h-80 w-80 rounded-full bg-white/10"></div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-6 py-24 md:grid-cols-2 md:py-32">

                <!-- TEKST -->
                <div class="text-center md:text-left">

                    <span class="inline-block rounded-full border border-white/30 bg-white/15 px-5 py-2 text-sm font-semibold text-white">
                        ⚽ HET SPORTIEFSTE SCHOOLTOERNOOI
                    </span>

                    <h1 class="mt-7 text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Samen spelen.
                        <span class="block text-blue-200">
                            Samen winnen.
                        </span>
                    </h1>

                    <p class="mx-auto mt-6 max-w-xl text-lg leading-relaxed text-blue-50 md:mx-0">
                        Voor basisscholen en middelbare scholen.
                        Doe mee aan het schoolvoetbaltoernooi en strijd samen
                        met jouw school voor de kampioenstitel!
                    </p>

                    <!-- KNOPPEN -->
                    <div class="mt-9 flex flex-wrap justify-center gap-4 md:justify-start">

                        <a href="#toernooien"
                           class="rounded-xl bg-white px-8 py-4 font-bold text-school-blue shadow-lg transition hover:-translate-y-1 hover:bg-blue-50">
                            Bekijk toernooien →
                        </a>

                        <a href="{{ route('spelregels') }}"
                           class="rounded-xl border border-white/60 px-8 py-4 font-bold text-white transition hover:bg-white/10">
                            Spelregels bekijken
                        </a>

                    </div>

                </div>

                <!-- VISUEEL BLOK -->
                <div class="flex justify-center">

                    <div class="relative flex h-72 w-72 items-center justify-center rounded-full border border-white/30 bg-white/10 shadow-2xl backdrop-blur-sm sm:h-96 sm:w-96">

                        <div class="absolute inset-5 rounded-full border border-dashed border-white/30"></div>

                        <div class="text-9xl drop-shadow-xl sm:text-[150px]">
                            ⚽
                        </div>

                        <div class="absolute -bottom-3 right-0 rounded-2xl bg-white px-6 py-4 shadow-xl">
                            <p class="text-sm font-bold text-school-blue">
                                Speel mee!
                            </p>
                            <p class="text-xs text-slate-500">
                                Beleef het toernooi
                            </p>
                        </div>

                    </div>

                </div>

            </div>
        </section>


        <!-- INTRODUCTIE -->
        <section id="info" class="mx-auto max-w-7xl px-6 py-20">

            <div class="mx-auto max-w-3xl text-center">

                <span class="text-sm font-bold uppercase tracking-widest text-school-primary">
                    Welkom bij Schoolvoetbal
                </span>

                <h2 class="mt-4 text-3xl font-extrabold text-school-blue sm:text-4xl">
                    Voetbal brengt scholen samen
                </h2>

                <p class="mt-6 text-lg leading-relaxed text-slate-600">
                    Op onze website kunnen basisscholen en middelbare scholen
                    deelnemen aan verschillende schoolvoetbaltoernooien.
                    Ontdek de toernooien, meld jouw school aan en beleef
                    samen een sportieve dag!
                </p>

            </div>

        </section>


        <!-- TOERNOOIEN -->
        <section id="toernooien" class="bg-school-light py-20">

            <div class="mx-auto max-w-7xl px-6">

                <div class="text-center">

                    <span class="text-sm font-bold uppercase tracking-widest text-school-primary">
                        Doe mee
                    </span>

                    <h2 class="mt-3 text-3xl font-extrabold text-school-blue sm:text-4xl">
                        Ontdek onze toernooien
                    </h2>

                    <p class="mt-4 text-slate-600">
                        Bekijk de mogelijkheden en bereid jouw team voor!
                    </p>

                </div>

                <div class="mt-12 grid gap-8 md:grid-cols-2">

                    <!-- BASISSCHOOL -->
                    <div class="rounded-2xl border border-blue-100 bg-white p-8 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">

                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-school-light text-3xl">
                            🏫
                        </div>

                        <h3 class="mt-6 text-xl font-bold text-school-blue">
                            Basisschooltoernooi
                        </h3>

                        <p class="mt-3 leading-relaxed text-slate-600">
                            Voor leerlingen van basisscholen die samen
                            willen voetballen, plezier maken en strijden
                            voor de overwinning.
                        </p>

                        <a href="#toernooien"
                           class="mt-6 inline-block font-bold text-school-primary transition hover:text-school-blue">
                            Meer informatie →
                        </a>

                    </div>


                    <!-- MIDDELBARE SCHOOL -->
                    <div class="rounded-2xl border border-blue-100 bg-white p-8 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">

                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-school-light text-3xl">
                            ⚽
                        </div>

                        <h3 class="mt-6 text-xl font-bold text-school-blue">
                            Middelbare schooltoernooi
                        </h3>

                        <p class="mt-3 leading-relaxed text-slate-600">
                            Voor middelbare scholen die hun voetbaltalent
                            willen laten zien en samen de strijd aangaan
                            met andere scholen.
                        </p>

                        <a href="#toernooien"
                           class="mt-6 inline-block font-bold text-school-primary transition hover:text-school-blue">
                            Meer informatie →
                        </a>

                    </div>

                </div>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="bg-slate-950 text-white">

        <div class="mx-auto max-w-7xl px-6 py-10">

            <div class="flex flex-col items-center justify-between gap-6 md:flex-row">

                <div class="text-center md:text-left">
                    <h3 class="text-xl font-bold">
                        Schoolvoetbaltoernooi
                    </h3>

                    <p class="mt-2 text-sm text-slate-400">
                        Samen spelen. Samen winnen.
                    </p>
                </div>

                <div class="flex flex-wrap justify-center gap-6 text-sm text-slate-300">

                    <a href="/" class="transition hover:text-white">Home</a>

                    <a href="#toernooien" class="transition hover:text-white">Toernooien</a>

                    <a href="#info" class="transition hover:text-white">Info</a>

                    <a href="{{ route('spelregels') }}" class="transition hover:text-white">Spelregels</a>

                </div>

            </div>

            <div class="mt-8 border-t border-slate-800 pt-6 text-center text-sm text-slate-500">

                &copy; {{ date('Y') }} Schoolvoetbaltoernooi. Alle rechten voorbehouden.

            </div>

        </div>

    </footer>

</body>
</html>
