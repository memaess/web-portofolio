<!DOCTYPE html>
<html lang="id" data-theme="light" data-type="service" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Maesaraga Kelana — Fullstack Web Developer di Sukabumi</title>
    <meta name="description" content="Portofolio Maesaraga Kelana, fullstack web developer di Sukabumi. Membangun aplikasi web dari antarmuka sampai database, API, dan deployment.">
    <meta name="page-type" content="service">
    <meta name="site-kind" content="other">
    <meta property="og:title" content="Maesaraga Kelana — Fullstack Web Developer">
    <meta property="og:description" content="Empat sistem pemerintahan dan desa sudah berjalan. Backend, data, dan perancangan sistem.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="/me.jpg">
    <meta name="theme-color" content="#eef0f3">
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="icon" type="image/png" href="/favicon-dark.png" media="(prefers-color-scheme: dark)">
    <link rel="apple-touch-icon" href="/favicon-dark.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">

    <a href="#layanan" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-field focus:bg-primary focus:px-4 focus:py-2 focus:text-primary-content">
        Lewati ke konten
    </a>

    <header class="sticky top-0 z-50 bg-base-100/85 backdrop-blur">
        <div class="navbar mx-auto h-16 max-w-[1200px] px-5 sm:px-8">
            <div class="navbar-start">
                <a href="#atas" class="btn btn-ghost gap-2.5 px-1.5">
                    <img src="/favicon-dark.png" alt="Logo Maesaraga Kelana" width="32" height="32" class="size-8 rounded-field ring-1 ring-base-300">
                    <span class="font-display text-[15px] font-medium tracking-tight max-[359px]:hidden">Maesaraga Kelana</span>
                </a>
            </div>

            <div class="navbar-center hidden md:flex">
                <ul class="menu menu-horizontal gap-0.5 text-sm">
                    <li><a href="#layanan">Layanan</a></li>
                    <li><a href="#karya">Karya</a></li>
                    <li><a href="#pengalaman">Pengalaman</a></li>
                </ul>
            </div>

            <div class="navbar-end gap-1.5">
                <label class="swap swap-rotate btn btn-ghost btn-circle btn-sm size-11" title="Ganti tema terang atau gelap">
                    <input type="checkbox" value="night" class="theme-controller" aria-label="Ganti tema terang atau gelap" />
                    <svg class="swap-off size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                    <svg class="swap-on size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </label>

                <a href="mailto:maesaraga02@gmail.com" class="btn btn-primary btn-sm hidden sm:inline-flex">Email saya</a>

                <details class="dropdown dropdown-end md:hidden">
                    <summary class="btn btn-ghost btn-sm h-11 px-3">Menu</summary>
                    <ul class="menu dropdown-content z-50 mt-2 w-52 rounded-box bg-base-200 p-2 shadow-xl">
                        <li><a href="#layanan">Layanan</a></li>
                        <li><a href="#karya">Karya</a></li>
                        <li><a href="#pengalaman">Pengalaman</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                    </ul>
                </details>
            </div>
        </div>
    </header>

    <main id="atas">
        <section class="mx-auto grid max-w-[1200px] gap-12 px-5 pb-14 pt-12 sm:px-8 md:min-h-[calc(100svh-4rem)] md:grid-cols-12 md:items-center md:gap-10 lg:gap-16 lg:pb-20 lg:pt-16">
            <div class="md:col-span-7">
                <p class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-base-content/60" data-enter>
                    <span>Sukabumi, Jawa Barat</span>
                    <span aria-hidden="true">·</span>
                    <span class="text-base-content">Terbuka untuk proyek dan posisi penuh waktu</span>
                </p>

                <h1 class="mt-6 max-w-[15ch] font-display text-[clamp(2.8rem,6.2vw,5.5rem)] font-normal leading-[0.98] tracking-[-0.045em] text-balance" data-enter style="--d: 60ms">
                    Fullstack web developer di <span class="text-primary">Sukabumi.</span>
                </h1>

                <p class="mt-7 max-w-[48ch] text-[17px] leading-7 text-base-content/75" data-enter style="--d: 120ms">
                    Saya membangun aplikasi web dari antarmuka sampai database dan integrasi API.
                    Empat sistem pemerintahan dan desa sudah berjalan, dengan fokus pada backend,
                    data, dan perancangan sistem.
                </p>

                <div class="mt-9 flex flex-col gap-3 sm:flex-row" data-enter style="--d: 180ms">
                    <a href="mailto:maesaraga02@gmail.com" class="btn btn-primary btn-lg px-6">Email saya</a>
                    <a href="/cv.pdf" download="CV-Maesaraga-Kelana.pdf" class="btn btn-outline btn-lg px-6">Unduh CV</a>
                </div>
            </div>

            <div class="md:col-span-5" data-enter style="--d: 140ms">
                <figure class="mx-auto max-w-sm overflow-hidden rounded-box border border-base-300 bg-base-200 md:max-w-none">
                    <img src="/me.jpg" alt="Maesaraga Kelana" class="aspect-[4/5] w-full object-cover" loading="eager">
                </figure>
            </div>
        </section>

        <section id="layanan" class="scroll-mt-16 bg-base-100">
            <div class="mx-auto flex min-h-[calc(100svh-4rem)] max-w-[1200px] flex-col justify-center px-5 py-20 sm:px-8 lg:py-24">
                <h2 class="max-w-[18ch] font-display text-[clamp(2.2rem,4.4vw,3.75rem)] font-normal leading-[1.04] tracking-[-0.035em]" data-reveal>
                    Yang saya bangun
                </h2>
                <p class="mt-5 max-w-[52ch] text-base leading-7 text-base-content/70" data-reveal style="--d: 70ms">
                    Tiga bagian pekerjaan, satu alur: dari skema data sampai server yang berjalan.
                </p>

                <ul class="mt-12 divide-y divide-base-300 border-y border-base-300" data-reveal style="--d: 140ms">
                    <li class="grid gap-4 py-8 sm:grid-cols-12 sm:items-start sm:gap-6">
                        <h3 class="font-display text-2xl font-medium tracking-tight sm:col-span-4">Backend dan API</h3>
                        <p class="text-[15px] leading-7 text-base-content/70 sm:col-span-5">
                            Laravel, Livewire, REST API, autentikasi, dan integrasi layanan.
                        </p>
                        <div class="flex flex-wrap gap-2 sm:col-span-3 sm:justify-end">
                            <span class="badge badge-ghost">Laravel</span>
                            <span class="badge badge-ghost">PHP</span>
                            <span class="badge badge-ghost">Livewire</span>
                        </div>
                    </li>
                    <li class="grid gap-4 py-8 sm:grid-cols-12 sm:items-start sm:gap-6">
                        <h3 class="font-display text-2xl font-medium tracking-tight sm:col-span-4">Database dan data</h3>
                        <p class="text-[15px] leading-7 text-base-content/70 sm:col-span-5">
                            Skema, migrasi, query, dan pengolahan data operasional.
                        </p>
                        <div class="flex flex-wrap gap-2 sm:col-span-3 sm:justify-end">
                            <span class="badge badge-ghost">MySQL</span>
                            <span class="badge badge-ghost">MongoDB</span>
                            <span class="badge badge-ghost">SQLite</span>
                        </div>
                    </li>
                    <li class="grid gap-4 py-8 sm:grid-cols-12 sm:items-start sm:gap-6">
                        <h3 class="font-display text-2xl font-medium tracking-tight sm:col-span-4">Sistem dan deployment</h3>
                        <p class="text-[15px] leading-7 text-base-content/70 sm:col-span-5">
                            Perancangan alur, UI/UX, server VPS, Docker, dan Apache.
                        </p>
                        <div class="flex flex-wrap gap-2 sm:col-span-3 sm:justify-end">
                            <span class="badge badge-ghost">Docker</span>
                            <span class="badge badge-ghost">VPS</span>
                            <span class="badge badge-ghost">Apache</span>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <section id="karya" class="scroll-mt-16 bg-base-200">
            <div class="mx-auto flex min-h-[calc(100svh-4rem)] max-w-[1200px] flex-col justify-center px-5 py-20 sm:px-8 lg:py-24">
                <h2 class="max-w-[20ch] font-display text-[clamp(2.2rem,4.4vw,3.75rem)] font-normal leading-[1.04] tracking-[-0.035em]" data-reveal>
                    Sistem yang sudah berjalan
                </h2>
                <p class="mt-5 max-w-[52ch] text-base leading-7 text-base-content/70" data-reveal style="--d: 70ms">
                    Empat sistem publik di dua instansi. Semuanya bisa dibuka.
                </p>

                <div class="mt-12 grid gap-4 sm:grid-cols-2" data-reveal style="--d: 120ms">
                    <a href="https://bpkpd.sukabumikota.go.id" target="_blank" rel="noopener" class="group card border border-base-300 bg-base-100 transition duration-200 hover:-translate-y-0.5 hover:border-base-content/25 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <div class="card-body gap-0 p-6">
                            <div class="flex items-baseline justify-between gap-4 text-sm text-base-content/60">
                                <span>BPKPD Kota Sukabumi</span>
                                <span>2023—2025</span>
                            </div>
                            <h3 class="mt-3 font-display text-2xl font-medium tracking-tight">Website profil dinas</h3>
                            <div class="mt-5 flex flex-wrap gap-2">
                                <span class="badge badge-outline badge-sm">Laravel 10</span>
                                <span class="badge badge-outline badge-sm">Livewire</span>
                                <span class="badge badge-outline badge-sm">TailwindCSS</span>
                                <span class="badge badge-outline badge-sm">MySQL</span>
                            </div>
                            <div class="mt-8 flex items-center justify-between border-t border-base-300 pt-4 text-sm">
                                <span class="text-base-content/60">bpkpd.sukabumikota.go.id</span>
                                <span aria-hidden="true" class="transition duration-200 group-hover:translate-x-0.5">↗</span>
                            </div>
                        </div>
                    </a>

                    <a href="https://sekrebpkpd.sukabumikota.go.id" target="_blank" rel="noopener" class="group card border border-base-300 bg-base-100 transition duration-200 hover:-translate-y-0.5 hover:border-base-content/25 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <div class="card-body gap-0 p-6">
                            <div class="flex items-baseline justify-between gap-4 text-sm text-base-content/60">
                                <span>Sekretariat BPKPD</span>
                                <span>2023—2025</span>
                            </div>
                            <h3 class="mt-3 font-display text-2xl font-medium tracking-tight">Document Management System</h3>
                            <div class="mt-5 flex flex-wrap gap-2">
                                <span class="badge badge-outline badge-sm">Laravel 10</span>
                                <span class="badge badge-outline badge-sm">Livewire</span>
                                <span class="badge badge-outline badge-sm">AdminLTE</span>
                                <span class="badge badge-outline badge-sm">MySQL</span>
                            </div>
                            <div class="mt-8 flex items-center justify-between border-t border-base-300 pt-4 text-sm">
                                <span class="text-base-content/60">sekrebpkpd.sukabumikota.go.id</span>
                                <span aria-hidden="true" class="transition duration-200 group-hover:translate-x-0.5">↗</span>
                            </div>
                        </div>
                    </a>

                    <a href="https://desacicadas.id" target="_blank" rel="noopener" class="group card border border-base-300 bg-base-100 transition duration-200 hover:-translate-y-0.5 hover:border-base-content/25 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <div class="card-body gap-0 p-6">
                            <div class="flex items-baseline justify-between gap-4 text-sm text-base-content/60">
                                <span>Desa Cicadas</span>
                                <span>2025—2026</span>
                            </div>
                            <h3 class="mt-3 font-display text-2xl font-medium tracking-tight">Website profil desa</h3>
                            <div class="mt-5 flex flex-wrap gap-2">
                                <span class="badge badge-outline badge-sm">React</span>
                                <span class="badge badge-outline badge-sm">ViteJS</span>
                                <span class="badge badge-outline badge-sm">REST API</span>
                                <span class="badge badge-outline badge-sm">MongoDB</span>
                            </div>
                            <div class="mt-8 flex items-center justify-between border-t border-base-300 pt-4 text-sm">
                                <span class="text-base-content/60">desacicadas.id</span>
                                <span aria-hidden="true" class="transition duration-200 group-hover:translate-x-0.5">↗</span>
                            </div>
                        </div>
                    </a>

                    <a href="http://uptdppd.sukabumikota.go.id" target="_blank" rel="noopener" class="group card border border-base-300 bg-base-100 transition duration-200 hover:-translate-y-0.5 hover:border-base-content/25 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <div class="card-body gap-0 p-6">
                            <div class="flex items-baseline justify-between gap-4 text-sm text-base-content/60">
                                <span>UPTD PPD Sukabumi</span>
                                <span>2025—2026</span>
                            </div>
                            <h3 class="mt-3 font-display text-2xl font-medium tracking-tight">Dashboard integrasi PBB</h3>
                            <div class="mt-5 flex flex-wrap gap-2">
                                <span class="badge badge-outline badge-sm">Laravel 12</span>
                                <span class="badge badge-outline badge-sm">Livewire 4</span>
                                <span class="badge badge-outline badge-sm">DaisyUI</span>
                                <span class="badge badge-outline badge-sm">MySQL</span>
                            </div>
                            <div class="mt-8 flex items-center justify-between border-t border-base-300 pt-4 text-sm">
                                <span class="text-base-content/60">uptdppd.sukabumikota.go.id</span>
                                <span aria-hidden="true" class="transition duration-200 group-hover:translate-x-0.5">↗</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <section id="pengalaman" class="scroll-mt-16 bg-base-100">
            <div class="mx-auto flex min-h-[calc(100svh-4rem)] max-w-[1200px] flex-col justify-center px-5 py-20 sm:px-8 lg:py-24">
                <h2 class="font-display text-[clamp(2.2rem,4.4vw,3.75rem)] font-normal leading-[1.04] tracking-[-0.035em]" data-reveal>
                    Pengalaman kerja
                </h2>
                <p class="mt-5 max-w-[52ch] text-base leading-7 text-base-content/70" data-reveal style="--d: 70ms">
                    Dua peran, empat sistem, dari maintenance perangkat sampai deployment server.
                </p>

                <div class="mt-12 divide-y divide-base-300 border-y border-base-300" data-reveal style="--d: 120ms">
                    <article class="grid gap-4 py-8 sm:grid-cols-12 sm:gap-6">
                        <div class="sm:col-span-3">
                            <p class="text-sm text-base-content/60">2023—2025</p>
                            <p class="mt-1 text-sm text-base-content/60">Kota Sukabumi</p>
                        </div>
                        <div class="sm:col-span-9">
                            <h3 class="font-display text-2xl font-medium tracking-tight">IT Support, Tenaga Kerja Sukarela</h3>
                            <p class="mt-1 text-sm text-base-content/60">Badan Pengelolaan Keuangan dan Pendapatan Daerah</p>
                            <ul class="mt-4 list-disc space-y-1.5 pl-4 text-[15px] leading-7 text-base-content/75">
                                <li>Maintenance perangkat keras kantor.</li>
                                <li>Merancang database, desain, dan UI/UX website internal dan eksternal.</li>
                                <li>Membangun website profil dinas dan Document Management System.</li>
                            </ul>
                        </div>
                    </article>
                    <article class="grid gap-4 py-8 sm:grid-cols-12 sm:gap-6">
                        <div class="sm:col-span-3">
                            <p class="text-sm text-base-content/60">2025—2026</p>
                            <p class="mt-1 text-sm text-base-content/60">Freelance</p>
                        </div>
                        <div class="sm:col-span-9">
                            <h3 class="font-display text-2xl font-medium tracking-tight">Freelance worker</h3>
                            <p class="mt-1 text-sm text-base-content/60">CHIRO IT Solution</p>
                            <ul class="mt-4 list-disc space-y-1.5 pl-4 text-[15px] leading-7 text-base-content/75">
                                <li>Membangun website profil Desa Cicadas.</li>
                                <li>Membangun dashboard integrasi data pajak bumi dan bangunan (PBB).</li>
                            </ul>
                        </div>
                    </article>
                </div>

                <div class="mt-8 grid gap-3 sm:grid-cols-12" data-reveal style="--d: 160ms">
                    <h3 class="text-sm text-base-content/60 sm:col-span-3">Pendidikan</h3>
                    <p class="text-[15px] leading-7 text-base-content/75 sm:col-span-9">
                        SMK Komputer Abdi Bangsa, Rekayasa Perangkat Lunak (RPL), 2017—2020.
                    </p>
                </div>
            </div>
        </section>

        <section id="kontak" class="scroll-mt-16 bg-base-200">
            <div class="mx-auto flex min-h-[calc(100svh-4rem)] max-w-[1200px] flex-col justify-center px-5 py-20 sm:px-8 lg:py-24">
                <p class="text-sm font-medium text-primary">Kontak</p>
                <h2 class="mt-4 max-w-[22ch] font-display text-[clamp(2.4rem,5.2vw,4.5rem)] font-normal leading-[1.02] tracking-[-0.04em] text-balance" data-reveal>
                    Ceritakan sistem yang ingin dibangun.
                </h2>
                <p class="mt-6 max-w-[52ch] text-base leading-7 text-base-content/70" data-reveal style="--d: 70ms">
                    Terbuka untuk proyek freelance, kerja sama, dan posisi penuh waktu sebagai
                    backend atau fullstack web developer.
                </p>

                <div class="mt-9 flex flex-col gap-3 sm:flex-row" data-reveal style="--d: 120ms">
                    <a href="mailto:maesaraga02@gmail.com" class="btn btn-primary btn-lg px-6">Email saya</a>
                    <a href="https://wa.me/6285846162554" target="_blank" rel="noopener" class="btn btn-outline btn-lg px-6">WhatsApp</a>
                </div>

                <dl class="mt-16 grid gap-8 border-t border-base-300 pt-8 text-sm sm:grid-cols-3" data-reveal style="--d: 180ms">
                    <div>
                        <dt class="text-base-content/60">Alamat</dt>
                        <dd class="mt-2 leading-6">
                            <address class="not-italic">
                                JL. Bhineka Karya Rt.003 / 006, Kel. Karamat,<br>
                                Kec. Gunung Puyuh, Kota Sukabumi,<br>
                                Jawa Barat, Indonesia, 43122
                            </address>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-base-content/60">Email</dt>
                        <dd class="mt-2 break-words"><a class="link link-hover" href="mailto:maesaraga02@gmail.com">maesaraga02@gmail.com</a></dd>
                    </div>
                    <div>
                        <dt class="text-base-content/60">WhatsApp</dt>
                        <dd class="mt-2"><a class="link link-hover" href="https://wa.me/6285846162554" target="_blank" rel="noopener">0858 4616 2554</a></dd>
                    </div>
                </dl>
            </div>
        </section>
    </main>

    <footer class="bg-base-200">
        <div class="mx-auto flex max-w-[1200px] flex-col gap-4 border-t border-base-300 px-5 py-8 text-sm text-base-content/60 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p>© {{ date('Y') }} Maesaraga Kelana. Dibangun dengan Laravel, Livewire, dan DaisyUI.</p>
            <nav class="flex flex-wrap items-center gap-x-5 gap-y-2" aria-label="Tautan footer">
                <a href="/cv.pdf" download="CV-Maesaraga-Kelana.pdf" class="link link-hover inline-flex min-h-11 items-center">Unduh CV</a>
                <a href="#atas" class="link link-hover inline-flex min-h-11 items-center">Kembali ke atas</a>
            </nav>
        </div>
    </footer>
</body>
</html>
