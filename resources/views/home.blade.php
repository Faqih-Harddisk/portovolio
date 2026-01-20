@extends('layouts.app')

@section('title', 'Portofolio | Muhammad Fagih Romadoni')

<style>
    .particle {
        position: absolute;
        border-radius: 9999px;
        opacity: 0.18;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.5) 0%, rgba(255, 255, 255, 0) 70%);
        filter: drop-shadow(0 0 6px rgba(255, 255, 255, 0.3));
        will-change: transform;
        animation: float3d linear infinite;
    }

    @keyframes float3d {
        0% {
            transform: translate3d(var(--x-start), var(--y-start), 0) scale(var(--s));
            opacity: 0.1;
        }
        50% {
            transform: translate3d(calc(var(--x-start) + var(--dx)), calc(var(--y-start) + var(--dy)), 0) scale(calc(var(--s) * 1.3));
            opacity: 0.35;
        }
        100% {
            transform: translate3d(var(--x-start), var(--y-start), 0) scale(var(--s));
            opacity: 0.1;
        }
    }
</style>

@section('content')
    <section class="relative mx-auto grid max-w-6xl gap-10 px-4 py-14 md:grid-cols-2 md:items-center md:py-20" data-particles="28">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute inset-0 bg-[radial-gradient(800px_circle_at_20%_30%,rgba(59,130,246,0.12),transparent_60%),radial-gradient(800px_circle_at_80%_40%,rgba(236,72,153,0.10),transparent_60%)]"></div>
            <div class="absolute inset-0" id="particle-layer"></div>
        </div>
        <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300">
                <span class="size-1.5 rounded-full bg-emerald-400"></span>
                Siswa SMK Negeri 8 Jember • Front End
            </div>

            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                Muhammad Fagih Romadoni
            </h1>
            <p class="mt-3 text-base leading-relaxed text-zinc-300">
                Saya fokus di pengembangan web, terutama <span class="font-semibold text-zinc-100">Front End</span> dengan Bootstrap/Tailwind.
                Saya suka bikin UI yang rapi, cepat, dan mudah dipakai.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a
                    href="{{ route('prestasi') }}"
                    class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-zinc-200"
                >
                    Lihat Prestasi
                </a>
                <a
                    href="#project"
                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/10"
                >
                    Lihat Project
                </a>
            </div>

            <div class="mt-8 flex flex-wrap gap-2">
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300">HTML</span>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300">CSS</span>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300">Bootstrap</span>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300">Tailwind</span>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300">Laravel</span>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -inset-4 -z-10 rounded-3xl bg-white/5 blur-2xl"></div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <img
                            src="{{ asset('assets/img/logo-sekolah.png') }}"
                            alt="Logo sekolah"
                            class="size-10 rounded-xl border border-white/10 bg-white/5 object-contain p-1"
                            data-fallback="{{ asset('assets/img/placeholders/logo.svg') }}"
                        />
                        <div>
                            <div class="text-sm font-semibold text-white">SMK Negeri 8 Jember</div>
                            <div class="text-xs text-zinc-400">Kelas Industri</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-zinc-400">Tema</div>
                        <div class="text-sm font-semibold text-white">Hitam • Abu • Gradasi</div>
                    </div>
                </div>

                <div class="mt-4 overflow-hidden rounded-2xl border border-white/10 bg-zinc-950">
                    <img
                        src="{{ asset('assets/img/profile/profile.jpg') }}"
                        alt="Foto Muhammad Fagih Romadoni"
                        class="aspect-4/5 w-full object-cover object-[50%_25%]"
                        data-fallback="{{ asset('assets/img/placeholders/profile.svg') }}"
                    />
                </div>

                <div class="mt-4 grid grid-cols-3 gap-3">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                        <div class="text-xs text-zinc-400">Fokus</div>
                        <div class="mt-1 text-sm font-semibold text-white">Front End</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                        <div class="text-xs text-zinc-400">Tools</div>
                        <div class="mt-1 text-sm font-semibold text-white">Bootstrap</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                        <div class="text-xs text-zinc-400">Stack</div>
                        <div class="mt-1 text-sm font-semibold text-white">Laravel</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="mx-auto max-w-6xl px-4 py-14">
        <div class="grid gap-6 md:grid-cols-3">
            <div class="md:col-span-1">
                <h2 class="text-xl font-bold tracking-tight text-white">Tentang Saya</h2>
                <p class="mt-2 text-sm text-zinc-400">Ringkas, jelas, dan fokus ke kemampuan.</p>
            </div>
            <div class="md:col-span-2">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                    <p class="text-zinc-200">
                        Saya <span class="font-semibold text-white">Muhammad Fagih Romadoni</span>, siswa SMK Negeri 8 Jember.
                        Saya tertarik pada pengembangan web, terutama membuat tampilan yang modern dan responsive.
                    </p>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl border border-white/10 bg-zinc-950/40 p-4">
                            <div class="text-sm font-semibold text-white">Kuat di UI</div>
                            <div class="mt-1 text-sm text-zinc-400">Layout rapi, typography enak, dan konsisten.</div>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-zinc-950/40 p-4">
                            <div class="text-sm font-semibold text-white">Responsive</div>
                            <div class="mt-1 text-sm text-zinc-400">Tampilan nyaman di HP sampai desktop.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="skill" class="mx-auto max-w-6xl px-4 py-14">
        <div class="flex items-end justify-between gap-6">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-white">Skill</h2>
                <p class="mt-2 text-sm text-zinc-400">Yang saya gunakan untuk membangun web.</p>
            </div>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $skills = [
                    ['title' => 'HTML & CSS', 'desc' => 'Menyusun struktur dan styling yang rapi.'],
                    ['title' => 'Bootstrap', 'desc' => 'Membangun UI cepat dengan komponen.'],
                    ['title' => 'TailwindCSS', 'desc' => 'Utility-first untuk desain modern.'],
                    ['title' => 'JavaScript', 'desc' => 'Interaksi sederhana & DOM.'],
                    ['title' => 'Laravel', 'desc' => 'Blade, routing, dan struktur project.'],
                    ['title' => 'UI/UX dasar', 'desc' => 'Rapi, konsisten, dan mudah dipakai.'],
                ];
            @endphp

            @foreach ($skills as $s)
                <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                    <div class="text-sm font-semibold text-white">{{ $s['title'] }}</div>
                    <div class="mt-2 text-sm text-zinc-400">{{ $s['desc'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <section id="project" class="mx-auto max-w-6xl px-4 py-14">
        <div class="flex items-end justify-between gap-6">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-white">Project</h2>
                <p class="mt-2 text-sm text-zinc-400">Tempat untuk menampilkan karya-karya kamu.</p>
            </div>
            <a
                href="{{ route('prestasi') }}"
                class="hidden rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/10 sm:inline-flex"
            >
                Lihat Sertifikat →
            </a>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                <div class="text-sm font-semibold text-white">Portfolio Website</div>
                <div class="mt-2 text-sm text-zinc-400">
                    Landing page portofolio dengan tema dark gradient, section prestasi, dan layout modern.
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs text-zinc-300">Laravel</span>
                    <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs text-zinc-300">Blade</span>
                    <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs text-zinc-300">Tailwind</span>
                </div>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                <div class="text-sm font-semibold text-white">UI Practice</div>
                <div class="mt-2 text-sm text-zinc-400">
                    Kumpulan latihan UI (card, navbar, form, landing page) untuk meningkatkan skill front end.
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs text-zinc-300">Bootstrap</span>
                    <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs text-zinc-300">HTML</span>
                    <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs text-zinc-300">CSS</span>
                </div>
            </div>
        </div>
    </section>
@endsection

