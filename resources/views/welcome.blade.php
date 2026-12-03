<!DOCTYPE html>
<html lang="id" data-theme="night" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Maesaraga Kelana — Fullstack Web Developer</title>
    <meta name="description" content="Portofolio Maesaraga Kelana, Fullstack Web Developer dengan fokus pada backend engineering, pengelolaan data, dan perancangan sistem.">
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="icon" type="image/png" href="/favicon-dark.png" media="(prefers-color-scheme: dark)">
    <link rel="apple-touch-icon" href="/favicon-dark.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">

    <header class="sticky top-0 z-50 border-b border-base-300 bg-base-100/80 backdrop-blur">
        <div class="navbar mx-auto max-w-6xl px-4 sm:px-6">
            <div class="navbar-start">
                <a href="#top" class="btn btn-ghost gap-2 px-2 font-semibold">
                    <img src="/favicon-dark.png" alt="Logo Maesaraga Kelana" width="36" height="36" class="size-9 rounded-box ring-1 ring-base-300">
                    <span class="hidden sm:inline">Maesaraga Kelana</span>
                </a>
            </div>

            <div class="navbar-center hidden md:flex">
                <ul class="menu menu-horizontal gap-1">
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#pengalaman">Pengalaman</a></li>
                    <li><a href="#pendidikan">Pendidikan</a></li>
                </ul>
            </div>

            <div class="navbar-end gap-2">
                <label class="swap swap-rotate btn btn-ghost btn-circle btn-sm" title="Ganti tema terang/gelap">
                    <input type="checkbox" value="light" class="theme-controller" aria-label="Ganti tema terang/gelap" />
                    <svg class="swap-off size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                    <svg class="swap-on size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                </label>
                <a href="#kontak" class="btn btn-sm hidden md:inline-flex">Kontak</a>
                <details class="dropdown dropdown-end md:hidden">
                    <summary class="btn btn-ghost btn-sm">Menu</summary>
                    <ul class="menu dropdown-content z-50 mt-2 w-52 rounded-box bg-base-200 p-2 shadow-xl">
                        <li><a href="#tentang">Tentang</a></li>
                        <li><a href="#pengalaman">Pengalaman</a></li>
                        <li><a href="#pendidikan">Pendidikan</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                    </ul>
                </details>
            </div>
        </div>
    </header>

    <main id="top">
        <section class="hero bg-base-100">
            <div class="hero-content mx-auto w-full max-w-6xl flex-col gap-12 px-4 py-16 sm:px-6 lg:flex-row lg:justify-between lg:py-24">
                <div class="max-w-xl">
                    <span class="badge badge-outline">Terbuka untuk freelance &amp; full-time</span>

                    <h1 class="mt-6 text-4xl font-black leading-tight tracking-tight sm:text-6xl">
                        Fullstack<br>
                        <span class="text-primary">Web Developer</span>
                    </h1>

                    <p class="mt-6 text-lg leading-relaxed text-base-content/70">
                        Fokus pada <strong class="text-base-content">backend engineering</strong>,
                        pengelolaan data, dan perancangan sistem. Membangun aplikasi web
                        end-to-end: antarmuka, business logic, database, hingga integrasi API.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#pengalaman" class="btn btn-primary">Lihat Pengalaman</a>
                        <a href="/cv.pdf" download="CV-Maesaraga-Kelana.pdf" class="btn">Unduh CV</a>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-2">
                        @foreach (['PHP', 'Laravel', 'Livewire', 'TailwindCSS', 'DaisyUI', 'React', 'VueJS', 'MySQL', 'MongoDB', 'Docker'] as $skill)
                            <span class="badge badge-ghost">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="card w-full max-w-sm bg-base-200 shadow-xl">
                    <figure>
                        <img src="/me.jpg" alt="Foto Maesaraga Kelana" class="aspect-4/5 w-full object-cover" loading="eager">
                    </figure>
                    <div class="card-body gap-1">
                        <p class="text-xs uppercase tracking-wider text-base-content/60">Berbasis di</p>
                        <p class="card-title text-base">Sukabumi, Jawa Barat</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="tentang" class="bg-base-200">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20">
                <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-primary">Tentang</h2>
                <p class="mt-3 max-w-2xl text-3xl font-bold tracking-tight sm:text-4xl">
                    Solusi efisien, terstruktur, scalable, dan mudah dipelihara.
                </p>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    <div class="card bg-base-100">
                        <div class="card-body">
                            <span class="text-2xl">⚙️</span>
                            <h3 class="card-title text-base">Backend Engineering</h3>
                            <p class="text-sm leading-relaxed text-base-content/70">
                                Business logic, RESTful API, autentikasi, dan integrasi layanan
                                dengan pendekatan yang rapi dan teruji.
                            </p>
                        </div>
                    </div>
                    <div class="card bg-base-100">
                        <div class="card-body">
                            <span class="text-2xl">🗄️</span>
                            <h3 class="card-title text-base">Data &amp; Database</h3>
                            <p class="text-sm leading-relaxed text-base-content/70">
                                Perancangan skema, query efisien, dan pengelolaan data untuk
                                kebutuhan operasional maupun pelaporan.
                            </p>
                        </div>
                    </div>
                    <div class="card bg-base-100">
                        <div class="card-body">
                            <span class="text-2xl">🧩</span>
                            <h3 class="card-title text-base">Perancangan Sistem</h3>
                            <p class="text-sm leading-relaxed text-base-content/70">
                                Menerjemahkan kebutuhan menjadi alur sistem dan UI/UX yang
                                jelas, dari desain database sampai deployment.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="pengalaman" class="bg-base-100">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20">
                <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-primary">Pengalaman Kerja</h2>
                <p class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Jejak profesional</p>

                <ul class="timeline timeline-vertical timeline-snap-icon max-md:timeline-compact mt-12">
                    <li>
                        <div class="timeline-middle">
                            <span class="grid size-4 place-items-center rounded-full bg-primary"></span>
                        </div>
                        <div class="timeline-start mb-10 md:text-end">
                            <span class="badge badge-primary">2023 — 2025</span>
                        </div>
                        <div class="timeline-end timeline-box mb-10 w-full md:ml-8">
                            <h3 class="font-bold">Badan Pengelolaan Keuangan dan Pendapatan Daerah</h3>
                            <p class="text-sm font-medium text-primary">Tenaga Kerja Sukarela — IT Support</p>
                            <ul class="mt-3 list-disc space-y-1 pl-4 text-sm leading-relaxed text-base-content/70">
                                <li>Maintenance perangkat keras kantor.</li>
                                <li>Merancang database, desain, dan UI/UX untuk website internal dan eksternal dinas.</li>
                                <li>Membangun website profil dinas BPKPD.</li>
                                <li>Membangun aplikasi Document Management System (DMS).</li>
                            </ul>
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach (['PHP 8.0', 'Laravel 10', 'Livewire v2', 'TailwindCSS v3', 'AdminLTE 4', 'Bootstrap 4', 'MySQL', 'VPS', 'Apache 2.4'] as $stack)
                                    <span class="badge badge-outline badge-sm">{{ $stack }}</span>
                                @endforeach
                            </div>
                            <div class="mt-4 flex flex-wrap gap-2 text-sm">
                                <a class="link link-primary link-hover" href="https://bpkpd.sukabumikota.go.id" target="_blank" rel="noopener">bpkpd.sukabumikota.go.id</a>
                                <a class="link link-primary link-hover" href="https://sekrebpkpd.sukabumikota.go.id" target="_blank" rel="noopener">sekrebpkpd.sukabumikota.go.id</a>
                            </div>
                        </div>
                    </li>

                    <li>
                        <hr class="bg-primary">
                        <div class="timeline-middle">
                            <span class="grid size-4 place-items-center rounded-full bg-primary"></span>
                        </div>
                        <div class="timeline-start mb-10 md:text-end">
                            <span class="badge badge-primary">2025 — 2026</span>
                        </div>
                        <div class="timeline-end timeline-box mb-10 w-full md:ml-8">
                            <h3 class="font-bold">CHIRO IT SOLUTION</h3>
                            <p class="text-sm font-medium text-primary">Freelance Worker</p>
                            <ul class="mt-3 list-disc space-y-1 pl-4 text-sm leading-relaxed text-base-content/70">
                                <li>Membuat website profil Desa Cicadas.</li>
                                <li>Membuat website dashboard integrasi data pajak bumi dan bangunan (PBB).</li>
                            </ul>
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach (['PHP 8.2', 'Laravel 12', 'Livewire v4', 'React', 'ViteJS', 'DaisyUI', 'TailwindCSS v4', 'RESTful API', 'MySQL', 'MongoDB', 'Docker'] as $stack)
                                    <span class="badge badge-outline badge-sm">{{ $stack }}</span>
                                @endforeach
                            </div>
                            <div class="mt-4 flex flex-wrap gap-2 text-sm">
                                <a class="link link-primary link-hover" href="https://desacicadas.id" target="_blank" rel="noopener">desacicadas.id</a>
                                <a class="link link-primary link-hover" href="http://uptdppd.sukabumikota.go.id" target="_blank" rel="noopener">uptdppd.sukabumikota.go.id</a>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <section id="pendidikan" class="bg-base-200">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20">
                <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-primary">Pendidikan Terakhir</h2>
                <p class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">SMK Komputer Abdi Bangsa</p>

                <div class="card mt-8 bg-base-100 sm:card-side">
                    <div class="card-body sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="card-title">Rekayasa Perangkat Lunak (RPL)</h3>
                            <p class="text-sm text-base-content/60">Sukabumi, Jawa Barat</p>
                        </div>
                        <span class="badge badge-primary badge-lg">2017 — 2020</span>
                    </div>
                </div>
            </div>
        </section>

        <section id="kontak" class="bg-base-100">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-24">
                <div class="card mx-auto max-w-2xl bg-base-200">
                    <div class="card-body items-center text-center">
                        <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-primary">Kontak</h2>
                        <p class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Mari bangun sesuatu bersama.</p>
                        <p class="mt-4 max-w-lg text-base-content/70">
                            Terbuka untuk proyek freelance, kerja sama, maupun posisi full-time
                            sebagai backend atau fullstack web developer.
                        </p>

                        <div class="mt-6 flex w-full max-w-md items-start gap-3 rounded-box border border-base-300 p-5 text-left">
                            <svg class="mt-0.5 size-5 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-base-content/50">Alamat</p>
                                <address class="mt-1 text-sm not-italic leading-relaxed text-base-content/80">
                                    JL. Bhineka Karya Rt.003 / 006, Kel. Karamat,<br>
                                    Kec. Gunung Puyuh, Kota Sukabumi,<br>
                                    Jawa Barat, Indonesia, 43122
                                </address>
                            </div>
                        </div>

                        <div class="card-actions mt-6 justify-center">
                            <a href="mailto:maesaraga02@gmail.com" class="btn btn-primary">Email Saya</a>
                            <a href="https://wa.me/6285846162554" target="_blank" rel="noopener" class="btn btn-success">WhatsApp</a>
                            <a href="/cv.pdf" download="CV-Maesaraga-Kelana.pdf" class="btn">Unduh CV</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer sm:footer-horizontal footer-center border-t border-base-300 bg-base-200 p-6 text-sm text-base-content/60">
        <aside>
            <p>© {{ date('Y') }} Maesaraga Kelana. Dibangun dengan Laravel, Livewire, TailwindCSS &amp; DaisyUI.</p>
        </aside>
        <nav>
            <a href="#top" class="link link-hover">Kembali ke atas ↑</a>
        </nav>
    </footer>
</body>
</html>
