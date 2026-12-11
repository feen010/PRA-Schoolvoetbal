<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wedstrijdschema | Schoolvoetbal</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #152034;
            background: #edf4ff;
        }

        main {
            max-width: 640px;
            margin: 32px auto;
            padding: 0 16px;
        }

        section {
            overflow: hidden;
            border: 1px solid #b2c4dc;
            border-radius: 12px;
            background: white;
        }

        header, .inhoud {
            padding: 16px;
        }

        header {
            background: #cfe2ff;
            border-bottom: 1px solid #b2c4dc;
        }

        header a {
            color: #173a69;
            font-weight: bold;
        }

        h1 {
            margin: 0 0 16px;
        }

        select {
            max-width: 100%;
            margin-left: 8px;
            padding: 6px;
            font: inherit;
        }

        table {
            width: 100%;
            margin-top: 16px;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            border: 1px solid #d5deeb;
            padding: 10px;
        }

        th {
            background: #edf4ff;
        }
    </style>
</head>
<body>
    <main>
        <section>
            <header><a href="{{ url('/') }}">Schoolvoetbal</a></header>

            <div class="inhoud">
                <h1>Wedstrijdschema</h1>

                <label for="toernooi">Toernooi</label>
                <select id="toernooi">
                    <option>Voorjaarstoernooi 2027</option>
                </select>

                <table>
                    <thead>
                        <tr>
                            <th scope="col">Tijd</th>
                            <th scope="col">Veld</th>
                            <th scope="col">Teams</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($wedstrijden as $wedstrijd)
                            <tr>
                                <td>{{ substr($wedstrijd->begintijd, 0, 5) }}</td>
                                <td>{{ $wedstrijd->veldnummer }}</td>
                                <td>{{ $wedstrijd->thuisteam }} – {{ $wedstrijd->uitteam }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">Er zijn nog geen wedstrijden ingepland.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
