<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Surat Scanner</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        /** @type {import('tailwindcss').Config} */
        globalThis.tailwind = globalThis.tailwind || {};
        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'success': '#15803D',
                        'on-success': '#FFFFFF',
                        'success-container': '#DCFCE7',
                        'on-success-container': '#14532D',
                        'warning': '#B45309',
                        'on-warning': '#FFFFFF',
                        'warning-container': '#FEF3C7',
                        'on-warning-container': '#78350F',
                        'info': '#1D4ED8',
                        'on-info': '#FFFFFF',
                        'info-container': '#DBEAFE',
                        'on-info-container': '#1E3A8A',
                        'light-primary': '#0037B0',
                        'light-on-primary': '#FFFFFF',
                        'light-primary-container': '#1D4ED8',
                        'light-on-primary-container': '#FFFFFF',
                        'light-secondary': '#4D5B94',
                        'light-on-secondary': '#FFFFFF',
                        'light-secondary-container': '#DCE1FF',
                        'light-on-secondary-container': '#1D2C63',
                        'light-tertiary': '#7F2500',
                        'light-on-tertiary': '#FFFFFF',
                        'light-tertiary-container': '#FFDBCF',
                        'light-on-tertiary-container': '#5C1900',
                        'light-error': '#BA1A1A',
                        'light-on-error': '#FFFFFF',
                        'light-error-container': '#FFDAD6',
                        'light-on-error-container': '#93000A',
                        'light-background': '#FAF8FF',
                        'light-on-background': '#1A1B23',
                        'light-surface': '#FAF8FF',
                        'light-surface-dim': '#D9D9E5',
                        'light-surface-bright': '#FFFFFF',
                        'light-surface-container-lowest': '#FFFFFF',
                        'light-surface-container-low': '#F3F2FE',
                        'light-surface-container': '#EDEDF9',
                        'light-surface-container-high': '#E8E7F3',
                        'light-surface-container-highest': '#E2E1ED',
                        'light-on-surface': '#1A1B23',
                        'light-surface-variant': '#E0E1F4',
                        'light-on-surface-variant': '#434655',
                        'light-outline': '#747686',
                        'light-outline-variant': '#C4C5D7',
                        'light-inverse-surface': '#2E3039',
                        'light-inverse-on-surface': '#F0F0FB',
                        'light-inverse-primary': '#B7C4FF',
                        'dark-primary': '#B7C4FF',
                        'dark-on-primary': '#002682',
                        'dark-primary-container': '#1D4ED8',
                        'dark-on-primary-container': '#FFFFFF',
                        'dark-secondary': '#B7C4FF',
                        'dark-on-secondary': '#1D2C63',
                        'dark-secondary-container': '#35437B',
                        'dark-on-secondary-container': '#DCE1FF',
                        'dark-tertiary': '#FFB59C',
                        'dark-on-tertiary': '#5C1900',
                        'dark-tertiary-container': '#A73400',
                        'dark-on-tertiary-container': '#FFC9B7',
                        'dark-error': '#FFB4AB',
                        'dark-on-error': '#690005',
                        'dark-error-container': '#93000A',
                        'dark-on-error-container': '#FFDAD6',
                        'dark-background': '#11131B',
                        'dark-on-background': '#E2E1ED',
                        'dark-surface': '#11131B',
                        'dark-surface-dim': '#11131B',
                        'dark-surface-bright': '#373942',
                        'dark-surface-container-lowest': '#0C0E16',
                        'dark-surface-container-low': '#1A1B23',
                        'dark-surface-container': '#1E1F27',
                        'dark-surface-container-high': '#282932',
                        'dark-surface-container-highest': '#33343D',
                        'dark-on-surface': '#E2E1ED',
                        'dark-surface-variant': '#434655',
                        'dark-on-surface-variant': '#C4C5D7',
                        'dark-outline': '#8E90A0',
                        'dark-outline-variant': '#434655',
                        'dark-inverse-surface': '#E2E1ED',
                        'dark-inverse-on-surface': '#2E3039',
                        'dark-inverse-primary': '#2151DA',
                    },
                    borderRadius: {
                        'sm': '4px',
                        'DEFAULT': '8px',
                        'md': '12px',
                        'lg': '16px',
                        'full': '9999px',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '40px',
                        'page-margin': '24px',
                    },
                    fontFamily: {
                        'display': ['"Albert Sans"', 'sans-serif'],
                        'headline': ['"Albert Sans"', 'sans-serif'],
                        'title': ['"Albert Sans"', 'sans-serif'],
                        'body': ['"Lato"', 'sans-serif'],
                        'label': ['"Lato"', 'sans-serif'],
                        'mono': ['"Spline Sans Mono"', 'monospace'],
                    },
                    fontSize: {
                        'display-lg': ['36px', {
                            lineHeight: '44px',
                            letterSpacing: '-0.5px',
                            fontWeight: '700'
                        }],
                        'display-lg-mobile': ['28px', {
                            lineHeight: '34px',
                            letterSpacing: '-0.25px',
                            fontWeight: '700'
                        }],
                        'headline-lg': ['24px', {
                            lineHeight: '30px',
                            letterSpacing: '-0.25px',
                            fontWeight: '700'
                        }],
                        'headline-md': ['20px', {
                            lineHeight: '26px',
                            letterSpacing: '-0.15px',
                            fontWeight: '600'
                        }],
                        'title-lg': ['18px', {
                            lineHeight: '24px',
                            letterSpacing: '0px',
                            fontWeight: '600'
                        }],
                        'title-md': ['16px', {
                            lineHeight: '22px',
                            letterSpacing: '0px',
                            fontWeight: '600'
                        }],
                        'body-lg': ['16px', {
                            lineHeight: '24px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'body-md': ['14px', {
                            lineHeight: '20px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'body-sm': ['12px', {
                            lineHeight: '16px',
                            letterSpacing: '0.1px',
                            fontWeight: '400'
                        }],
                        'label-lg': ['14px', {
                            lineHeight: '20px',
                            letterSpacing: '0.1px',
                            fontWeight: '700'
                        }],
                        'label-md': ['12px', {
                            lineHeight: '16px',
                            letterSpacing: '0.25px',
                            fontWeight: '700'
                        }],
                        'label-sm': ['12px', {
                            lineHeight: '14px',
                            letterSpacing: '0.3px',
                            fontWeight: '700'
                        }],
                        'mono-md': ['13px', {
                            lineHeight: '18px',
                            letterSpacing: '0px',
                            fontWeight: '500'
                        }],
                    },
                    transitionDuration: {
                        'state-change': '120ms',
                        'surface-enter': '200ms',
                        'surface-exit': '150ms',
                    },
                    transitionDelay: {
                        'state-change': '0ms',
                        'surface-enter': '0ms',
                        'surface-exit': '0ms',
                    },
                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
                    },
                },
            },
        };
        if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Albert+Sans:wght@600;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans+Mono:wght@500&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
    <style>
        .material-symbols-outlined,
        .material-symbols-rounded,
        .material-symbols-sharp,
        .material-icons {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }

        [hidden] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-[1024px] flex flex-col bg-light-surface" data-stitch-vh="min-h-[1024px]===min-h-screen">
        <!-- Top Header -->
        <header class="sticky top-0 z-20 bg-light-surface-container-lowest border-b border-light-outline-variant">
            <div class="max-w-7xl mx-auto px-gutter-lg py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
                <div class="flex items-center gap-gutter-md">
                    <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">mail</span>
                    </div>
                    <div class="flex flex-col">
                        <span data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Surat Scanner</span>
                        <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">WebCam surat masuk</span>
                    </div>
                </div>

                <button id="btn-add-mail" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" type="button" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 active:opacity-90 transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
                    <span data-design-text-token="label-lg">Tambah Surat Masuk</span>
                </button>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 max-w-7xl w-full mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg">
            <!-- Page Heading -->
            <section class="flex flex-col gap-gutter-xs">
                <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface text-balance">Dashboard Surat Masuk</h1>
                <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
                    Pantau, catat, perbarui, dan kelola seluruh arsip surat masuk instansi dalam satu tempat.
                </p>
            </section>

            <!-- Summary Metric Cards -->
            <section aria-label="Ringkasan Surat Masuk" class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md items-stretch">
                <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Total Surat Masuk</span>
                        <span id="stat-total" data-design-text-token="display-lg" class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface tabular-nums">6</span>
                    </div>
                    <div class="w-12 h-12 rounded-md bg-info-container text-on-info-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">inbox</span>
                    </div>
                </article>

                <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Baru Masuk &amp; Disposisi</span>
                        <span id="stat-pending" data-design-text-token="display-lg" class="font-display text-display-lg-mobile md:text-display-lg text-light-primary tabular-nums">4</span>
                    </div>
                    <div class="w-12 h-12 rounded-md bg-warning-container text-on-warning-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">mark_email_unread</span>
                    </div>
                </article>

                <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Selesai Diproses</span>
                        <span id="stat-done" data-design-text-token="display-lg" class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface tabular-nums">2</span>
                    </div>
                    <div class="w-12 h-12 rounded-md bg-success-container text-on-success-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">task_alt</span>
                    </div>
                </article>
            </section>

            <!-- Incoming Mail Data Table Card -->
            <section aria-label="Daftar Surat Masuk" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
                <!-- Toolbar -->
                <div class="px-gutter-lg py-gutter-md border-b border-light-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Daftar Surat Masuk</h2>
                        <span id="table-count-badge" data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full bg-info-container text-on-info-container font-label text-label-sm tabular-nums">
                            <span data-design-text-token="label-sm">6</span>
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm">
                        <!-- Search Input -->
                        <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="relative flex items-center w-full sm:w-72">
                            <span class="sr-only">Cari surat masuk</span>
                            <span aria-hidden="true" class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none">search</span>
                            <input id="search-input" type="search" placeholder="Cari no. surat, pengirim, perihal..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary transition-colors duration-state-change ease-state-change">
                        </label>

                        <!-- Status Filter -->
                        <label class="flex items-center">
                            <span class="sr-only">Filter status surat</span>
                            <select id="status-filter" class="w-full sm:w-44 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary transition-colors duration-state-change ease-state-change">
                                <option value="ALL">Semua Status</option>
                                <option value="Baru Masuk">Baru Masuk</option>
                                <option value="Didisposisikan">Didisposisikan</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </label>
                    </div>
                </div>

                <!-- Table -->
                <div data-component-id="table-interactive" data-component-type="table" data-component-variant="interactive" class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <tr>
                                <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-light-on-surface-variant">
                                    <span data-design-text-token="label-md">No. Surat</span>
                                </th>
                                <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-light-on-surface-variant">
                                    <span data-design-text-token="label-md">Tanggal Terima</span>
                                </th>
                                <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-light-on-surface-variant">
                                    <span data-design-text-token="label-md">Pengirim</span>
                                </th>
                                <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-light-on-surface-variant">
                                    <span data-design-text-token="label-md">Perihal</span>
                                </th>
                                <th scope="col" class="px-gutter-md py-3.5 font-label text-label-md text-light-on-surface-variant">
                                    <span data-design-text-token="label-md">Status</span>
                                </th>
                                <th scope="col" class="px-gutter-lg py-3.5 text-right font-label text-label-md text-light-on-surface-variant">
                                    <span data-design-text-token="label-md">Aksi</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="mail-table-body" class="divide-y divide-light-outline-variant">
                            <!-- Populated by inline script -->
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div id="empty-state" hidden class="px-gutter-lg py-section flex flex-col items-center justify-center text-center gap-gutter-md">
                    <div class="w-12 h-12 rounded-full bg-light-surface-container-low text-light-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">mail_off</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs max-w-sm">
                        <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Tidak ada surat ditemukan</h3>
                        <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">
                            Ubah kata kunci pencarian atau pilih status lain untuk menampilkan daftar surat masuk.
                        </p>
                    </div>
                    <button id="btn-reset-filter" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                        <span data-design-text-token="label-lg">Reset Filter</span>
                    </button>
                </div>

                <!-- Table Footer -->
                <div class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between gap-gutter-md">
                    <span id="showing-summary" data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                        Menampilkan 6 dari 6 surat masuk
                    </span>
                    <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">
                        Diurutkan berdasarkan tanggal terbaru
                    </span>
                </div>
            </section>
        </main>

        <!-- Toast Notification -->
        <div id="toast-banner" hidden role="status" aria-live="polite" class="fixed bottom-6 right-6 z-30 flex items-center gap-gutter-sm px-gutter-md py-3 rounded-md bg-light-inverse-surface text-light-inverse-on-surface shadow-lg">
            <span class="material-symbols-outlined text-title-lg text-light-inverse-primary" aria-hidden="true">check_circle</span>
            <span id="toast-message" data-design-text-token="body-md" class="font-body text-body-md">Perubahan berhasil disimpan.</span>
        </div>
    </div>

    <!-- Modal: Tambah / Edit Surat Masuk -->
    <dialog id="mail-form-modal" data-component-id="modal-standard" data-component-type="modal" data-component-variant="standard" aria-labelledby="form-modal-title" aria-describedby="form-modal-desc" class="w-full max-w-lg rounded-lg bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant shadow-xl p-0 backdrop:bg-light-on-surface/40">
        <form id="mail-form" class="flex flex-col">
            <header class="flex items-start justify-between gap-gutter-md px-gutter-lg py-gutter-md border-b border-light-outline-variant">
                <div>
                    <h2 id="form-modal-title" data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Tambah Surat Masuk</h2>
                    <p id="form-modal-desc" data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant mt-0.5">
                        Isi rincian surat masuk di bawah ini dengan lengkap.
                    </p>
                </div>
                <button id="btn-close-form-modal" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Tutup dialog" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
                </button>
            </header>

            <div class="px-gutter-lg py-gutter-lg flex flex-col gap-gutter-md">
                <input type="hidden" id="field-id">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-1.5">
                        <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface">Nomor Surat</span>
                        <input id="field-no-surat" type="text" required placeholder="007/UND/I/2027" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-mono text-mono-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </label>

                    <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-1.5">
                        <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface">Tanggal Terima</span>
                        <input id="field-tanggal" type="date" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </label>
                </div>

                <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-1.5">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface">Pengirim / Instansi</span>
                    <input id="field-pengirim" type="text" required placeholder="Contoh: Dinas Komunikasi dan Informatika" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                </label>

                <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-1.5">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface">Perihal Surat</span>
                    <input id="field-perihal" type="text" required placeholder="Contoh: Undangan Rapat Koordinasi Tahunan" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-1.5">
                        <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface">Status</span>
                        <select id="field-status" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                            <option value="Baru Masuk">Baru Masuk</option>
                            <option value="Didisposisikan">Didisposisikan</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </label>

                    <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-1.5">
                        <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface">Tujuan Disposisi</span>
                        <input id="field-disposisi" type="text" placeholder="Contoh: Kepala Bagian Umum" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </label>
                </div>

                <label class="flex flex-col gap-1.5">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface">Catatan Tambahan</span>
                    <textarea id="field-catatan" rows="3" placeholder="Ringkasan isi surat atau instruksi tindak lanjut..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
                </label>
            </div>

            <footer class="flex items-center justify-end gap-gutter-sm px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant">
                <button id="btn-cancel-form" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change ease-state-change">
                    <span data-design-text-token="label-lg">Batal</span>
                </button>
                <button id="btn-submit-form" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                    <span data-design-text-token="label-lg">Simpan Surat</span>
                </button>
            </footer>
        </form>
    </dialog>

    <!-- Modal: Detail Surat Masuk (Read) -->
    <dialog id="mail-detail-modal" data-component-id="modal-standard" data-component-type="modal" data-component-variant="standard" aria-labelledby="detail-modal-title" class="w-full max-w-lg rounded-lg bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant shadow-xl p-0 backdrop:bg-light-on-surface/40">
        <header class="flex items-start justify-between gap-gutter-md px-gutter-lg py-gutter-md border-b border-light-outline-variant">
            <div>
                <h2 id="detail-modal-title" data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Detail Surat Masuk</h2>
                <p id="detail-no-surat" data-design-text-token="mono-md" class="font-mono text-mono-md text-light-primary mt-0.5 tabular-nums">-</p>
            </div>
            <button id="btn-close-detail-modal" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Tutup dialog" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
            </button>
        </header>

        <div class="px-gutter-lg py-gutter-lg flex flex-col gap-gutter-md">
            <div class="grid grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-1">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Tanggal Terima</span>
                    <span id="detail-tanggal" data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface tabular-nums">-</span>
                </div>
                <div class="flex flex-col gap-1 items-start">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Status</span>
                    <span id="detail-status-badge" class="inline-flex items-center justify-center px-2.5 py-1 rounded-full bg-info-container text-on-info-container font-label text-label-sm">
                        <span data-design-text-token="label-sm">-</span>
                    </span>
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Pengirim</span>
                <span id="detail-pengirim" data-design-text-token="body-lg" class="font-body text-body-lg text-light-on-surface">-</span>
            </div>

            <div class="flex flex-col gap-1">
                <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Perihal</span>
                <span id="detail-perihal" data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface">-</span>
            </div>

            <div class="flex flex-col gap-1">
                <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Tujuan Disposisi</span>
                <span id="detail-disposisi" data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface">-</span>
            </div>

            <div class="flex flex-col gap-1 p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant">
                <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Catatan</span>
                <p id="detail-catatan" data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface text-pretty">-</p>
            </div>
        </div>

        <footer class="flex items-center justify-end gap-gutter-sm px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant">
            <button id="btn-detail-close" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change ease-state-change">
                <span data-design-text-token="label-lg">Tutup</span>
            </button>
            <button id="btn-detail-edit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" class="px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                <span data-design-text-token="label-lg">Edit Surat</span>
            </button>
        </footer>
    </dialog>

    <!-- Modal: Konfirmasi Hapus (Delete) -->
    <dialog id="delete-confirm-modal" role="alertdialog" data-component-id="modal-alert" data-component-type="modal" data-component-variant="alert" aria-labelledby="delete-modal-title" aria-describedby="delete-modal-desc" class="w-full max-w-md rounded-lg bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant shadow-xl p-0 backdrop:bg-light-on-surface/40">
        <header class="px-gutter-lg pt-gutter-lg pb-gutter-sm flex items-center gap-gutter-sm">
            <div class="w-10 h-10 rounded-full bg-light-error-container text-light-on-error-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">delete_forever</span>
            </div>
            <h2 id="delete-modal-title" data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Hapus Surat Masuk?</h2>
        </header>

        <div id="delete-modal-desc" class="px-gutter-lg pb-gutter-lg">
            <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">
                Apakah Anda yakin ingin menghapus surat <strong id="delete-target-label" class="text-light-on-surface"></strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <footer class="flex items-center justify-end gap-gutter-sm px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant">
            <button id="btn-cancel-delete" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" type="button" class="px-gutter-md py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change ease-state-change">
                <span data-design-text-token="label-lg">Batal</span>
            </button>
            <button id="btn-confirm-delete" data-component-id="button-destructive" data-component-type="button" data-component-variant="destructive" type="button" class="px-gutter-md py-2 rounded bg-light-error text-light-on-error font-label text-label-lg hover:opacity-90 transition-colors duration-state-change ease-state-change">
                <span data-design-text-token="label-lg">Hapus Surat</span>
            </button>
        </footer>
    </dialog>

    <script src="{{ asset('js/mail-scanner.js') }}" defer></script>
</body>
</html>