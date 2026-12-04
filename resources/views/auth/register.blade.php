<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registreren | Schoolvoetbal</title>
    <style>
        [role="alert"]:empty, [role="status"]:empty { display: none; }
        @layer theme, base, schoolFallback, components, utilities;
        @layer schoolFallback {
            * { box-sizing: border-box; }
            body { margin:0; padding:16px; display:flex; min-height:100vh; background:#eff6ff; color:#10213c; font:16px/1.5 system-ui,sans-serif; }
            main { margin:auto; width:100%; max-width:448px; min-width:0; display:grid; background:white; border:1px solid #dbeafe; border-radius:16px; overflow:hidden; box-shadow:0 16px 40px #10213c18; }
            form { padding:32px 24px; min-width:0; overflow-wrap:anywhere; }
            h1 { margin:0; font-size:30px; }
            form p { font-size:14px; margin:8px 0 24px; }
            [role=alert] { color:#b42329; margin:6px 0; }
            label, a { font-size:14px; color:inherit; }
            label[for] { display:block; font-weight:600; margin-bottom:8px; }
            form > div + div { margin-top:20px; }
            label + div { position:relative; }
            label + div svg { position:absolute; top:calc(50% - 10px); left:12px; fill:none; stroke:currentColor; pointer-events:none; }
            input:not([type=checkbox],[type=hidden]) { width:100%; font:inherit; padding:12px 10px 12px 44px; border:1px solid #94a3b8; border-radius:8px; }
            button[type=submit] { margin-top:24px; }
            button, form > a { width:100%; padding:13px 20px; font:inherit; font-weight:700; border-radius:8px; color:inherit; }
            button { display:flex; align-items:center; justify-content:center; border:1px solid #1d4ed8; background:#1d4ed8; cursor:pointer; }
            form > a { display:block; margin-top:12px; text-align:center; text-decoration:none; border:1px solid; }
            .brand { text-align:center; color:#1d4ed8; font-weight:700; font-size:16px; margin:0 0 4px; }
            h1 { text-align:center; margin-bottom:28px; }
            a { color:#1d4ed8; }
            button { color:white; justify-content:center; }
            form > a { color:#1d4ed8; }
            button:hover { background:#1e40af; }
            form > a:hover { background:#eff6ff; }
            :focus-visible { outline:2px solid #1d4ed8; outline-offset:2px; }
        }
    </style>
    {{ (is_file(public_path('hot')) || is_file(public_path('build/manifest.json')))
        ? app(\Illuminate\Foundation\Vite::class)(['resources/css/app.css'])
        : '' }}
</head>
<body class="flex min-h-screen bg-[#eff6ff] p-3 font-sans text-[#10213c] antialiased sm:p-8">
<main class="m-auto w-full min-w-0 max-w-md rounded-2xl border border-blue-100 bg-white shadow-lg">
    <form class="min-w-0 px-6 py-8 [overflow-wrap:anywhere] sm:p-10"
          method="POST" action="{{ route('register') }}">
        @csrf
        <p class="brand mb-1 text-center text-base font-bold text-blue-700">Schoolvoetbal</p>
        <h1 class="mb-7 text-center text-3xl font-bold tracking-tight">Registreren</h1>

        <p class="mb-3 text-sm text-green-800" role="status">{{ session('status') }}</p>

        <div>
            <label class="mb-2 block text-sm font-semibold" for="name">Naam</label>
            <div class="relative">
                <svg width="20" height="20" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 fill-none stroke-current" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21v-2a8 6 0 0 1 16 0v2"/>
                </svg>
                <input class="block w-full rounded-lg border border-slate-400 bg-white py-3 pl-11 pr-3 text-base placeholder:text-slate-500 focus:border-blue-700 focus:ring-2 focus:ring-blue-700"
                       id="name" name="name" type="text" value="{{ old('name') }}"
                       autofocus autocomplete="name" required
                       aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" aria-describedby="name-error">
            </div>
            <p class="mt-1.5 text-left text-sm text-red-700" id="name-error" role="alert">{{ $errors->first('name') }}</p>
        </div>

        <div class="mt-5">
            <label class="mb-2 block text-sm font-semibold" for="email">E-mailadres</label>
            <div class="relative">
                <svg width="20" height="20" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 fill-none stroke-current" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="m4 7 8 6 8-6"/>
                </svg>
                <input class="block w-full rounded-lg border border-slate-400 bg-white py-3 pl-11 pr-3 text-base placeholder:text-slate-500 focus:border-blue-700 focus:ring-2 focus:ring-blue-700"
                       id="email" name="email" type="email" value="{{ old('email') }}"
                       placeholder="naam@school.nl" autocomplete="username" required
                       aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" aria-describedby="email-error">
            </div>
            <p class="mt-1.5 text-left text-sm text-red-700" id="email-error" role="alert">{{ $errors->first('email') }}</p>
        </div>

        <div class="mt-5">
            <label class="mb-2 block text-sm font-semibold" for="password">Wachtwoord</label>
            <div class="relative">
                <svg width="20" height="20" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 fill-none stroke-current" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>
                </svg>
                <input class="block w-full rounded-lg border border-slate-400 bg-white py-3 pl-11 pr-3 text-base placeholder:text-slate-500 focus:border-blue-700 focus:ring-2 focus:ring-blue-700"
                       id="password" name="password" type="password"
                       autocomplete="new-password" required
                       aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" aria-describedby="password-error">
            </div>
            <p class="mt-1.5 text-left text-sm text-red-700" id="password-error" role="alert">{{ $errors->first('password') }}</p>
        </div>

        <div class="mt-5">
            <label class="mb-2 block text-sm font-semibold" for="password_confirmation">Herhaal wachtwoord</label>
            <div class="relative">
                <svg width="20" height="20" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 fill-none stroke-current" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>
                </svg>
                <input class="block w-full rounded-lg border border-slate-400 bg-white py-3 pl-11 pr-3 text-base placeholder:text-slate-500 focus:border-blue-700 focus:ring-2 focus:ring-blue-700"
                       id="password_confirmation" name="password_confirmation" type="password"
                       autocomplete="new-password" required
                       aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}" aria-describedby="password_confirmation-error">
            </div>
            <p class="mt-1.5 text-left text-sm text-red-700" id="password_confirmation-error" role="alert">{{ $errors->first('password_confirmation') }}</p>
        </div>

        <button type="submit"
                class="mt-6 block w-full cursor-pointer rounded-lg border border-blue-700 bg-blue-700 py-3 text-center font-semibold text-white hover:bg-blue-800 focus-visible:ring-2 focus-visible:ring-blue-700 focus-visible:ring-offset-2">
            Registreren
        </button>

        <a href="{{ route('login') }}"
           class="mt-3 block w-full rounded-lg border border-blue-700 px-5 py-3 text-center font-semibold text-blue-700 hover:bg-blue-50 focus-visible:ring-2 focus-visible:ring-blue-700 focus-visible:ring-offset-2">
            Al een account? Inloggen
        </a>
    </form>
</main>
</body>
</html>
