
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spelregels - Schoolvoetbaltoernooi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800">

    <!-- NAVIGATIE -->
    <header class="border-b border-blue-100 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <a href="/">
                <img src="{{ asset('images/school.png') }}"
                     alt="Schoolvoetbal logo"
                     class="h-16 w-auto">
            </a>

            <nav class="flex items-center gap-6">
                <a href="/" class="font-semibold text-slate-600 hover:text-school-primary">
                    Home
                </a>

                <a href="{{ route('spelregels') }}"
                   class="font-semibold text-school-blue">
                    Spelregels
                </a>
            </nav>

        </div>
    </header>

    <!-- PAGINA INTRO -->
    <section class="bg-gradient-to-r from-school-blue to-school-primary px-6 py-16 text-center">
        <h1 class="text-4xl font-extrabold text-white sm:text-5xl">
            Spelregels
        </h1>

        <p class="mt-4 text-lg text-blue-100">
            Alle afspraken voor een eerlijk en sportief schoolvoetbaltoernooi.
        </p>
    </section>

    <!-- SPELREGELS -->
    <main class="mx-auto max-w-4xl px-6 py-16">

        <div class="space-y-6">

            <div class="rounded-2xl bg-white p-7 shadow-sm">
                <h2 class="text-xl font-bold text-school-blue">1. Teams en spelers</h2>
                <p class="mt-3 leading-relaxed text-slate-600">
                    Elk team bestaat uit spelers van dezelfde school.
                    Het aantal spelers wordt vooraf door de organisatie bepaald.
                </p>
            </div>

            <div class="rounded-2xl bg-white p-7 shadow-sm">
                <h2 class="text-xl font-bold text-school-blue">2. Wedstrijdduur</h2>
                <p class="mt-3 leading-relaxed text-slate-600">
                    Iedere wedstrijd heeft een vooraf bepaalde speeltijd.
                    De scheidsrechter houdt de tijd in de gaten.
                </p>
            </div>

            <div class="rounded-2xl bg-white p-7 shadow-sm">
                <h2 class="text-xl font-bold text-school-blue">3. Wissels</h2>
                <p class="mt-3 leading-relaxed text-slate-600">
                    Teams mogen tijdens de wedstrijd spelers wisselen,
                    volgens de afspraken van de organisatie.
                </p>
            </div>

            <div class="rounded-2xl bg-white p-7 shadow-sm">
                <h2 class="text-xl font-bold text-school-blue">4. Fair play</h2>
                <p class="mt-3 leading-relaxed text-slate-600">
                    Respecteer je tegenstanders, teamgenoten en scheidsrechter.
                    Onsportief gedrag wordt niet geaccepteerd.
                </p>
            </div>

            <div class="rounded-2xl bg-white p-7 shadow-sm">
                <h2 class="text-xl font-bold text-school-blue">5. Scheidsrechter</h2>
                <p class="mt-3 leading-relaxed text-slate-600">
                    De scheidsrechter leidt de wedstrijd en neemt beslissingen.
                    Deze beslissingen moeten door alle spelers worden gerespecteerd.
                </p>
            </div>

            <div class="rounded-2xl bg-white p-7 shadow-sm">
                <h2 class="text-xl font-bold text-school-blue">6. Veiligheid</h2>
                <p class="mt-3 leading-relaxed text-slate-600">
                    Spelers dragen geschikte sportkleding en voetbalschoenen.
                    Sieraden zijn tijdens het spelen niet toegestaan.
                </p>
            </div>

            <div class="rounded-2xl bg-white p-7 shadow-sm">
                <h2 class="text-xl font-bold text-school-blue">7. Winnaar</h2>
                <p class="mt-3 leading-relaxed text-slate-600">
                    Het team dat aan het einde van de wedstrijd de meeste
                    doelpunten heeft gemaakt, wint de wedstrijd.
                </p>
            </div>

        </div>

        <div class="mt-12 text-center">
            <a href="/"
               class="inline-block rounded-xl bg-school-blue px-8 py-4 font-bold text-white transition hover:bg-school-primary">
                ← Terug naar home
            </a>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-950 px-6 py-8 text-center text-sm text-slate-400">
        &copy; {{ date('Y') }} Schoolvoetbaltoernooi. Alle rechten voorbehouden.
    </footer>

</body>
</html>
