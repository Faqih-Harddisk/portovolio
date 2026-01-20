<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="theme-color" content="#0b0f17" />

        <title>@yield('title', 'Portofolio')</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-zinc-950 text-zinc-100 selection:bg-zinc-200/30 selection:text-zinc-50">
        <div class="pointer-events-none fixed inset-0 -z-10">
            <div
                class="absolute inset-0 bg-[radial-gradient(900px_circle_at_20%_10%,rgba(148,163,184,0.12),transparent_55%),radial-gradient(900px_circle_at_80%_20%,rgba(244,244,245,0.10),transparent_55%),linear-gradient(180deg,#05070b_0%,#0a0c10_30%,#05070b_100%)]"
            ></div>
            <div class="absolute inset-0 opacity-[0.14] [background-image:radial-gradient(rgba(255,255,255,0.16)_1px,transparent_1px)] [background-size:22px_22px]"></div>
        </div>

        <header class="sticky top-0 z-40 border-b border-white/5 bg-zinc-950/70 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
                <a href="{{ url('/') }}" class="group flex items-center gap-3">
                    <span
                        class="grid size-9 place-items-center rounded-xl border border-white/10 bg-white/5 text-sm font-semibold tracking-tight"
                        aria-hidden="true"
                    >
                        MF
                    </span>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold text-zinc-50">Portofolio</div>
                        <div class="text-xs text-zinc-400">SMK Negeri 8 Jember</div>
                    </div>
                </a>

                <nav class="flex items-center gap-2 text-sm">
                    <a
                        href="{{ url('/#tentang') }}"
                        class="rounded-lg px-3 py-2 text-zinc-200 hover:bg-white/5 hover:text-white"
                    >
                        Tentang
                    </a>
                    <a
                        href="{{ url('/#skill') }}"
                        class="rounded-lg px-3 py-2 text-zinc-200 hover:bg-white/5 hover:text-white"
                    >
                        Skill
                    </a>
                    <a
                        href="{{ url('/#project') }}"
                        class="rounded-lg px-3 py-2 text-zinc-200 hover:bg-white/5 hover:text-white"
                    >
                        Project
                    </a>
                    <a
                        href="{{ route('prestasi') }}"
                        class="rounded-lg bg-white px-3 py-2 font-semibold text-zinc-950 hover:bg-zinc-200"
                    >
                        Prestasi
                    </a>
                </nav>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="mt-16 border-t border-white/5">
            <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-10 text-sm text-zinc-400 md:flex-row md:items-center md:justify-between">
                <div>© {{ date('Y') }} Muhammad Fagih Romadoni</div>
                <div class="flex gap-4">
                    <a href="{{ url('/') }}" class="hover:text-zinc-200">Home</a>
                    <a href="{{ route('prestasi') }}" class="hover:text-zinc-200">Prestasi</a>
                </div>
            </div>
        </footer>
    </body>
</html>

