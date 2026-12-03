
<aside class="w-64 min-h-screen bg-[#191919] border-r border-white/5 flex flex-col p-5 shrink-0">

    {{-- Logo --}}
    <div class="flex items-center gap-3 mb-12 px-2">
        <div class="w-9 h-9 rounded-lg bg-violet-600 flex items-center justify-center font-bold text-lg">
            J
        </div>

        <span class="text-xl font-semibold tracking-wide">
            JobTrack
        </span>
    </div>

    {{-- Navigation --}}
    <div class="flex-1">

        <p class="text-xs text-gray-500 uppercase tracking-wider mb-4 px-3">
            Main Menu
        </p>

        <nav class="space-y-2">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ request()->routeIs('dashboard') ? 'bg-violet-600/20 text-violet-400' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <span>▦</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('applications.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ request()->routeIs('applications.*') ? 'bg-violet-600/20 text-violet-400' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <span>▣</span>
                <span> Job Applications</span>
            </a>

            <a href="{{ route('companies.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ request()->routeIs('companies.*') ? 'bg-violet-600/20 text-violet-400' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <span>▤</span>
                <span>Companies</span>
            </a>

        </nav>

        <p class="text-xs text-gray-500 uppercase tracking-wider mt-10 mb-4 px-3">
            Preferences
        </p>

        <nav class="space-y-2">
            <a href="#"
               class="flex items-center gap-3 px-3 py-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-white transition">
                <span>⚙</span>
                <span>Settings</span>
            </a>
        </nav>

    </div>

    {{-- Logout --}}
    <div class="border-t border-white/10 pt-5">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="w-full flex items-center gap-3 px-3 py-3 rounded-xl text-gray-400 hover:bg-red-500/10 hover:text-red-400 transition">
                <span>↪</span>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>