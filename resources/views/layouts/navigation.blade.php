<nav class="bg-gray-900 border-b border-gray-700">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center h-16">

            {{-- LOGO --}}
            <div class="flex items-center">

                <a href="{{ route('dashboard') }}" class="flex items-center text-white font-bold text-lg group">
                    {{-- Logo Immagine --}}
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="h-14 w-auto mr-3 transition-transform group-hover:scale-105">

                    <span class="tracking-wider">TMS</span>
                </a>

                {{-- MENU DESKTOP --}}
                <div class="hidden md:flex space-x-6 ml-10">

                    {{-- Accesso consentito ad Admin e Ufficio --}}
                    @if(Auth::user()->canManage())

                        <a href="{{ route('dashboard') }}"
                           class="text-gray-300 hover:text-white transition">
                            Dashboard
                        </a>

                        <a href="{{ route('commesse.index') }}"
                           class="text-gray-300 hover:text-white transition">
                            Commesse
                        </a>

                        <a href="{{ route('produzioni.index') }}"
                           class="text-gray-300 hover:text-white transition">
                            Produzione
                        </a>

                        <a href="{{ route('magazzino.index') }}"
                           class="text-gray-300 hover:text-white font-semibold transition">
                            Magazzino
                        </a>

                        <a href="{{ route('spedizioni.index') }}"
                           class="text-gray-300 hover:text-white font-semibold transition">
                            Spedizioni
                        </a>

                        <a href="{{ route('tipi.index') }}"
                           class="text-gray-300 hover:text-white transition">
                            Tipi
                        </a>

                        <a href="{{ route('admin.users.index') }}"
                           class="text-gray-300 hover:text-white transition">
                            Utenti
                        </a>

                    @endif

                </div>

            </div>


            {{-- UTENTE --}}
            <div class="hidden md:flex items-center space-x-4">

                <div class="flex flex-col items-end mr-2">
                    <span class="text-white text-sm font-bold">
                        {{ Auth::user()->name }}
                    </span>
                    <span class="text-gray-500 text-[10px] uppercase tracking-widest">
                        {{ Auth::user()->ruolo }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="text-red-400 hover:text-red-300 text-sm border border-red-900/50 px-3 py-1 rounded-lg hover:bg-red-900/20 transition">
                        Logout
                    </button>

                </form>

            </div>


            {{-- HAMBURGER --}}
            <button
                id="menuButton"
                class="md:hidden text-gray-300 hover:text-white focus:outline-none">

                <svg id="iconOpen"
                     class="h-6 w-6"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>

                </svg>

                <svg id="iconClose"
                     class="h-6 w-6 hidden"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>

                </svg>

            </button>

        </div>

    </div>


    {{-- MENU MOBILE --}}
    <div id="mobileMenu"
         class="hidden md:hidden bg-gray-800 border-t border-gray-700">

        <div class="px-4 py-4 space-y-3">

            @if(Auth::user()->canManage())

                <a href="{{ route('dashboard') }}"
                   class="block text-gray-300 hover:text-white">
                    Dashboard
                </a>

                <a href="{{ route('commesse.index') }}"
                   class="block text-gray-300 hover:text-white">
                    Commesse
                </a>

                <a href="{{ route('produzioni.index') }}"
                   class="block text-gray-300 hover:text-white">
                    Produzione
                </a>

                <a href="{{ route('magazzino.index') }}"
                   class="block text-gray-300 hover:text-white font-semibold">
                    Magazzino
                </a>

                <a href="{{ route('spedizioni.index') }}"
                   class="block text-gray-300 hover:text-white font-semibold">
                    Spedizioni
                </a>

                <a href="{{ route('tipi.index') }}"
                   class="block text-gray-300 hover:text-white">
                    Tipi
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="block text-gray-300 hover:text-white">
                    Utenti
                </a>

            @endif

            <div class="border-t border-gray-700 pt-3">

                <div class="mb-3">
                    <span class="block text-white text-sm font-bold">
                        {{ Auth::user()->name }}
                    </span>
                    <span class="block text-gray-500 text-[10px] uppercase">
                        Ruolo: {{ Auth::user()->ruolo }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="text-red-400 hover:text-red-300 text-sm">
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </div>


    <script>
        const btn = document.getElementById("menuButton")
        const menu = document.getElementById("mobileMenu")

        const openIcon = document.getElementById("iconOpen")
        const closeIcon = document.getElementById("iconClose")

        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden")
            openIcon.classList.toggle("hidden")
            closeIcon.classList.toggle("hidden")
        })
    </script>

</nav>
