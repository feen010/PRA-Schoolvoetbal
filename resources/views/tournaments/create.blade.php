<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nieuw toernooi - Schoolvoetbal</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">

    <!-- Navigatie -->
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">

            <a href="/" class="text-2xl font-bold text-blue-900">
                ⚽ Schoolvoetbal
            </a>

            <a href="{{ route('tournaments.index') }}"
               class="text-sm font-medium text-slate-600 hover:text-blue-700">
                Terug naar toernooien
            </a>

        </div>
    </nav>


    <!-- Formulier -->
    <main class="mx-auto max-w-3xl px-6 py-12">

        <a href="{{ route('tournaments.index') }}"
           class="text-sm font-medium text-blue-700 hover:underline">
            ← Terug naar overzicht
        </a>

        <div class="mt-6 rounded-xl border border-slate-200 bg-white p-8 shadow-sm">

            <h1 class="text-2xl font-bold text-slate-900">
                Nieuw toernooi aanmaken
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Vul de gegevens in om een nieuw schoolvoetbaltoernooi aan te maken.
            </p>


            <!-- Algemene foutmeldingen -->
            @if ($errors->any())
                <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold">Controleer de volgende gegevens:</p>

                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <!-- Succesmelding -->
            @if (session('success'))
                <div class="mt-6 rounded-lg bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif


            <form action="{{ route('tournaments.store') }}"
                  method="POST"
                  class="mt-8 space-y-6">

                @csrf


                <!-- Naam -->
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                        Naam van het toernooi *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Bijvoorbeeld: Voorjaarstoernooi 2027"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>


                <!-- Datum -->
                <div>
                    <label for="date" class="mb-2 block text-sm font-semibold text-slate-700">
                        Datum *
                    </label>

                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="{{ old('date') }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>


                <!-- Locatie -->
                <div>
                    <label for="location" class="mb-2 block text-sm font-semibold text-slate-700">
                        Locatie
                    </label>

                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="{{ old('location') }}"
                        placeholder="Naam van de sportlocatie"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('location')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>


                <!-- Beschrijving -->
                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                        Beschrijving
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Beschrijf het toernooi..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>


                <!-- Knoppen -->
                <div class="flex justify-end gap-3 border-t border-slate-100 pt-6">

                    <a href="{{ route('tournaments.index') }}"
                       class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Annuleren
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800"
                    >
                        Toernooi aanmaken
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>
</html>
