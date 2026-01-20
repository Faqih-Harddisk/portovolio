@extends('layouts.app')

@section('title', 'Prestasi | Muhammad Fagih Romadoni')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-14 md:py-16">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300">
                    <span class="size-1.5 rounded-full bg-sky-400"></span>
                    Prestasi & Sertifikat
                </div>
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                    Prestasi Saya
                </h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-zinc-300">
                    Berikut beberapa sertifikat yang saya dapatkan selama mengikuti kelas industri dan pembelajaran.
                </p>
            </div>

            <div class="flex items-center gap-3 rounded-3xl border border-white/10 bg-white/5 p-4">
                <img
                    src="{{ asset('assets/img/logo-sekolah.png') }}"
                    alt="Logo sekolah"
                    class="size-12 rounded-2xl border border-white/10 bg-white/5 object-contain p-1"
                    data-fallback="{{ asset('assets/img/placeholders/logo.svg') }}"
                />
                <div class="leading-tight">
                    <div class="text-sm font-semibold text-white">SMK Negeri 8 Jember</div>
                    <div class="text-xs text-zinc-400">Kelas Industri • HummaTech</div>
                </div>
            </div>
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-3">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-5 md:col-span-2">
                <div class="text-sm font-semibold text-white">Highlight</div>
                <ul class="mt-3 space-y-2 text-sm text-zinc-300">
                    <li class="flex gap-2">
                        <span class="mt-1 size-1.5 shrink-0 rounded-full bg-emerald-400"></span>
                        <span>Terbaik ke-3 (Kelas Industri).</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="mt-1 size-1.5 shrink-0 rounded-full bg-emerald-400"></span>
                        <span>Kompeten: Pemrograman Front End Web dengan Bootstrap.</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="mt-1 size-1.5 shrink-0 rounded-full bg-emerald-400"></span>
                        <span>Terbaik ke-3: Pemrograman Fundamental menggunakan Java.</span>
                    </li>
                </ul>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                <div class="text-sm font-semibold text-white">Catatan</div>
                <p class="mt-2 text-sm text-zinc-400">
                    Foto sertifikat ada di folder <span class="font-semibold text-zinc-200">public/assets/img/achievements</span>.
                    Nama file yang dipakai halaman ini:
                    <span class="font-semibold text-zinc-200">cert-1.jpg</span>,
                    <span class="font-semibold text-zinc-200">cert-2.jpg</span>,
                    <span class="font-semibold text-zinc-200">cert-3.jpg</span>.
                </p>
            </div>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-3">
            @php
                $certs = [
                    [
                        'src' => asset('assets/img/achievements/cert-1.jpg'),
                        'title' => 'Sertifikat Penghargaan (Terbaik ke-3)',
                        'desc' => 'Front End Web dengan Bootstrap',
                    ],
                    [
                        'src' => asset('assets/img/achievements/cert-2.jpg'),
                        'title' => 'Sertifikat Kompetensi',
                        'desc' => 'Front End Web dengan Bootstrap',
                    ],
                    [
                        'src' => asset('assets/img/achievements/cert-3.jpg'),
                        'title' => 'Sertifikat Penghargaan (Terbaik ke-3)',
                        'desc' => 'Pemrograman Fundamental menggunakan Java',
                    ],
                ];
            @endphp

            @foreach ($certs as $c)
                <div class="group overflow-hidden rounded-3xl border border-white/10 bg-white/5">
                    <div class="aspect-[4/3] overflow-hidden bg-zinc-950">
                        <img
                            src="{{ $c['src'] }}"
                            alt="{{ $c['title'] }}"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]"
                            loading="lazy"
                            data-fallback="{{ asset('assets/img/placeholders/cert.svg') }}"
                        />
                    </div>
                    <div class="p-5">
                        <div class="text-sm font-semibold text-white">{{ $c['title'] }}</div>
                        <div class="mt-1 text-sm text-zinc-400">{{ $c['desc'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            <a
                href="{{ url('/') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/10"
            >
                ← Kembali ke Home
            </a>
        </div>
    </section>
@endsection

