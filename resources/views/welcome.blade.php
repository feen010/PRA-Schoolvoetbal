<header>
    @if (Route::has('login'))
        <nav class="">
            @auth
                <a
                    href="{{ url('/dashboard') }}"

                >
                    Dashboard
                </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
                >
                    Log in
                </a>

                @if (Route::has('register'))
                    <a
                        href="{{ route('register') }}"
                    >
                        Register
                    </a>
                @endif
            @endauth
        </nav>
    @endif
</header>
