
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'JobTrack')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#111111] text-white">

    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        @include('components.sidebar')

        {{-- Main Content --}}
        <main class="flex-1 min-w-0">

            {{-- Top Navigation --}}
            <header class="h-20 px-8 flex items-center justify-between border-b border-white/5">
                <div>
                    <h1 class="text-xl font-semibold">
                        @yield('page-heading', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-4">
                    <button class="w-10 h-10 rounded-full border border-white/10 hover:bg-white/10">
                        <span>♧</span>
                    </button>

                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-violet-600 flex items-center justify-center font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <span class="text-sm text-gray-300">
                            {{ auth()->user()->name }}
                        </span>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <section class="p-8">
                @yield('content')
            </section>

        </main>

    </div>

</body>
</html>
