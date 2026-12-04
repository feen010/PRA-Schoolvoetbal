
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Toernooien - Schoolvoetbal</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">

    <!-- Navigatie -->
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">

            <a href="/" class="text-2xl font-bold text-blue-900">
                ⚽ Schoolvoetbal
            </a>

            <div class="flex items-center gap-8">
                <a href="/" class="text-sm font-medium text-slate-600 hover:text-blue-700">
                    Home
                </a>

                <a href="{{ route('tournaments.index') }}"
                   class="text-sm font-semibold text-blue-700">
                    Toernooien
                </a>

                <a href="#" class="text-sm font-medium text-slate-600 hover:text-blue-700">
                    Info
                </a>

                <a href="#" class="rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                    Inloggen
                </a>
            </div>

        </div>
    </nav>


    <!-- Hoofdinhoud -->
    <main class="mx-auto max-w-7xl px-6 py-12">

        <!-- Succesmelding -->
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
                {{ session('success') }}
            </div>
        @endif


        <!-- Pagina titel -->
        <div class="mb-8 flex items-center justify-between">

            <div>
                <h1 class="text-3xl font-bold text-slate-900">
                    Toernooien
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Bekijk alle aankomende schoolvoetbaltoernooien.
                </p>
            </div>

            <a href="{{ route('tournaments.create') }}"
               class="rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                + Nieuw toernooi
            </a>

        </div>


        <!-- Toernooien -->
        <div class="space-y-4">

            @forelse ($tournaments as $tournament)

                <div class="flex items-center gap-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">

                    <!-- Icoon -->
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-2xl">
                        ⚽
                    </div>

                    <!-- Toernooi informatie -->
                    <div class="flex-1">

                        <h2 class="text-lg font-bold text-slate-900">
                            {{ $tournament->name }}
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $tournament->date->format('d-m-Y') }}

                            @if ($tournament->location)
                                | {{ $tournament->location }}
                            @endif
                        </p>

                        @if ($tournament->date->isPast())
                            <span class="mt-3 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                Afgelopen
                            </span>
                        @elseif ($tournament->date->isFuture())
                            <span class="mt-3 inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                Binnenkort
                            </span>
                        @else
                            <span class="mt-3 inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                Vandaag
                            </span>
                        @endif

                    </div>

                    <!-- Pijltje -->
                    <span class="text-2xl text-slate-400">
                        ›
                    </span>

                </div>

            @empty

                <!-- Geen toernooien -->
                <div class="rounded-xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">

                    <div class="mb-4 text-5xl">
                        ⚽
                    </div>

                    <h2 class="text-lg font-bold text-slate-900">
                        Nog geen toernooien
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Er zijn momenteel nog geen toernooien aangemaakt.
                    </p>

                    <a href="{{ route('tournaments.create') }}"
                       class="mt-6 inline-block rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">
                        Eerste toernooi aanmaken
                    </a>

                </div>

            @endforelse

        </div>

    </main>

</body>
</html>
