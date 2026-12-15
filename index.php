<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengurusan Eksekutif | Her Majesty Raja Zarith Sofiah Executive Leadership Programme</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js untuk Analitik Visual -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Google Fonts: Inter & Playfair Display untuk estetika Diraja-Akademik Oxford -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        royal: {
                            navy: '#0B1D3A',
                            deep: '#071326',
                            blue: '#16325C',
                            gold: '#C8962E',
                            amber: '#D4AF37',
                            lightGold: '#F5E6C4',
                            ivory: '#FAF8F5',
                            parchment: '#F2EDE4',
                            slate: '#475569'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Corak Geometri Islamik halus berasaskan kulit buku program OCIS */
        .islamic-tile-pattern {
            background-color: #0B1D3A;
            background-image: 
                radial-gradient(circle at 100% 150%, #0B1D3A 24%, #132c54 25%, #132c54 28%, #0B1D3A 29%, #0B1D3A 36%, #132c54 36%, #132c54 40%, transparent 40%, transparent),
                radial-gradient(circle at 0 150%, #0B1D3A 24%, #132c54 25%, #132c54 28%, #0B1D3A 29%, #0B1D3A 36%, #132c54 36%, #132c54 40%, transparent 40%, transparent),
                radial-gradient(circle at 50% 100%, #16325C 10%, #0B1D3A 11%, #0B1D3A 23%, #132c54 24%, #132c54 30%, #0B1D3A 31%, #0B1D3A 43%, #132c54 44%, #132c54 50%, #0B1D3A 51%, #0B1D3A 63%, #132c54 64%, #132c54 71%, transparent 71%, transparent);
            background-size: 48px 24px;
        }
        
        .gold-border-accent {
            border-bottom: 3px solid #D4AF37;
            box-shadow: 0 4px 20px -2px rgba(11, 29, 58, 0.15);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #FAF8F5;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #C8962E;
        }

        .tab-active {
            background-color: #0B1D3A;
            color: #FFFFFF;
            border-color: #D4AF37;
        }
    </style>
</head>
<body class="bg-royal-ivory text-slate-800 font-sans antialiased selection:bg-royal-gold selection:text-white">

    <!-- Notifikasi Toast (Menggantikan alert()) -->
    <div id="toastNotification" class="fixed bottom-5 right-5 z-50 transform translate-y-24 opacity-0 transition-all duration-300 bg-royal-navy text-white px-5 py-3.5 rounded-xl shadow-2xl border-l-4 border-royal-amber flex items-center gap-3 max-w-sm">
        <svg class="w-5 h-5 text-royal-amber shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span id="toastMessage" class="text-sm font-medium">Tindakan berjaya dikemas kini.</span>
    </div>

    <!-- Header Utama Diraja-Akademik -->
    <header class="islamic-tile-pattern text-white gold-border-accent sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <!-- Identiti Program -->
                <div class="flex items-start sm:items-center gap-4">
                    <!-- Lambang / Ikon Mahkota & Oxford -->
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-gradient-to-br from-royal-amber to-royal-gold p-0.5 shadow-lg shrink-0 flex items-center justify-center">
                        <div class="w-full h-full bg-royal-navy rounded-[10px] flex flex-col items-center justify-center text-royal-amber">
                            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1z"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold tracking-wider uppercase text-royal-amber mb-0.5">
                            <span>Oxford Centre for Islamic Studies (OCIS)</span>
                            <span>•</span>
                            <span>Yayasan Raja Zarith Sofiah Negeri Johor</span>
                        </div>
                        <h1 class="font-serif text-lg sm:text-2xl font-bold text-white leading-tight">
                            Her Majesty Raja Zarith Sofiah Executive Leadership Programme
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-300 mt-0.5">
                            Akademi Perkhidmatan Tadbir Negeri Johor • <span class="text-royal-lightGold font-medium" data-i18n="programDates">23 November – 8 Disember 2026</span>
                        </p>
                    </div>
                </div>

                <!-- Status Pantas, Tarikh & Penukar Dwi-Bahasa -->
                <div class="flex flex-wrap items-center gap-2.5 self-start lg:self-center">
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 px-3 py-2 rounded-xl text-xs">
                        <span class="text-slate-300 block" data-i18n="mainLocationLabel">Lokasi Utama</span>
                        <span class="font-semibold text-white">Oxford & London, UK</span>
                    </div>
                    <div class="bg-royal-gold/20 border border-royal-amber/40 px-3 py-2 rounded-xl text-xs">
                        <span class="text-royal-lightGold block" data-i18n="coordinatorLabel">Penyelaras Program</span>
                        <span class="font-semibold text-white">Prof. Shahid Jameel</span>
                    </div>
                    <!-- Penukar Bahasa BM / EN -->
                    <div class="bg-royal-deep/80 border border-royal-amber/50 p-1 rounded-xl flex items-center shadow-inner" role="group" aria-label="Penukar Bahasa / Language Switcher">
                        <button onclick="setLanguage('ms')" id="lang-ms" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-royal-amber text-royal-navy shadow-sm">
                            BM
                        </button>
                        <button onclick="setLanguage('en')" id="lang-en" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all text-slate-300 hover:text-white">
                            EN
                        </button>
                    </div>
                </div>
            </div>

            <!-- Navigasi Tab Utama -->
            <nav class="flex overflow-x-auto gap-2 mt-5 pt-3 border-t border-white/15 pb-1 no-scrollbar" aria-label="Navigasi Dashboard">
                <button onclick="switchTab('overview')" id="nav-overview" class="nav-btn px-4 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2 whitespace-nowrap bg-royal-amber text-royal-navy shadow-md font-semibold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span data-i18n="navOverview">Ringkasan Eksekutif</span>
                </button>
                <button onclick="switchTab('schedule')" id="nav-schedule" class="nav-btn px-4 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2 whitespace-nowrap text-slate-200 hover:bg-white/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span data-i18n="navSchedule">Jadual & Dwi-Trek (16 Hari)</span>
                </button>
                <button onclick="switchTab('speakers')" id="nav-speakers" class="nav-btn px-4 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2 whitespace-nowrap text-slate-200 hover:bg-white/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span data-i18n="navSpeakers">Direktori Penceramah (27)</span>
                </button>
                <button onclick="switchTab('logistics')" id="nav-logistics" class="nav-btn px-4 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2 whitespace-nowrap text-slate-200 hover:bg-white/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    <span data-i18n="navLogistics">Tugasan & Logistik Peserta</span>
                </button>
                <button onclick="switchTab('contacts')" id="nav-contacts" class="nav-btn px-4 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2 whitespace-nowrap text-slate-200 hover:bg-white/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span data-i18n="navContacts">Hubungan OCIS & Lokasi</span>
                </button>
            </nav>
        </div>
    </header>

    <!-- Kandungan Utama -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

        <!-- ========================================== -->
        <!-- TAB 1: RINGKASAN EKSEKUTIF (OVERVIEW)      -->
        <!-- ========================================== -->
        <section id="tab-overview" class="tab-content space-y-6">
            <!-- Kad KPI Utama -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-royal-navy/5 rounded-bl-full -mr-4 -mt-4"></div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" data-i18n="kpiDurationLabel">Tempoh Program</p>
                    <h3 class="text-2xl sm:text-3xl font-bold text-royal-navy mt-1" data-i18n="kpiDurationVal">16 Hari</h3>
                    <p class="text-xs text-slate-600 mt-2 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span data-i18n="kpiDurationSub">23 Nov – 8 Dis 2026 (Oxford & London)</span>
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-royal-gold/10 rounded-bl-full -mr-4 -mt-4"></div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" data-i18n="kpiSessionsLabel">Jumlah Sesi & Modul</p>
                    <h3 class="text-2xl sm:text-3xl font-bold text-royal-navy mt-1" id="kpiTotalSessions">56 Sesi</h3>
                    <p class="text-xs text-slate-600 mt-2 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-royal-gold"></span>
                        <span data-i18n="kpiSessionsSub">Plenar, Bengkel, Dwi-Trek & Lawatan</span>
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-blue-500/5 rounded-bl-full -mr-4 -mt-4"></div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" data-i18n="kpiSpeakersLabel">Barisan Pakar & Tetamu</p>
                    <h3 class="text-2xl sm:text-3xl font-bold text-royal-navy mt-1" data-i18n="kpiSpeakersVal">27 Tokoh</h3>
                    <p class="text-xs text-slate-600 mt-2 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                        <span data-i18n="kpiSpeakersSub">22 Biografi Utama + 5 Tetamu Kehormat</span>
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-amber-500/10 rounded-bl-full -mr-4 -mt-4"></div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" data-i18n="kpiProgressLabel">Kemajuan Pelaksanaan</p>
                    <div class="flex items-baseline gap-2 mt-1">
                        <h3 class="text-2xl sm:text-3xl font-bold text-royal-navy" id="kpiProgressPercent">0%</h3>
                        <span class="text-xs text-slate-500" id="kpiProgressCount">(0/56 sesi selesai)</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 mt-2.5 overflow-hidden">
                        <div id="kpiProgressBar" class="bg-gradient-to-r from-royal-navy to-royal-gold h-2 rounded-full transition-all duration-500" style="width: 0%"></div>
                    </div>
                </div>
            </div>

            <!-- Grid Analitik & Tonggak Utama -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Carta Agihan Kurikulum -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 lg:col-span-1 flex flex-col justify-between">
                    <div>
                        <h2 class="font-serif text-lg font-bold text-royal-navy" data-i18n="chartCurriculumTitle">Struktur Kurikulum Dwi-Trek</h2>
                        <p class="text-xs text-slate-500 mt-0.5" data-i18n="chartCurriculumSub">Pecahan modul mengikut kategori dan trek kepimpinan</p>
                    </div>
                    <div class="relative h-60 my-4 flex items-center justify-center">
                        <canvas id="curriculumChart"></canvas>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs pt-3 border-t border-slate-100">
                        <div class="bg-royal-ivory p-2.5 rounded-xl">
                            <span class="font-semibold text-royal-navy block">Track A</span>
                            <span class="text-slate-600" data-i18n="trackADesc">Perkhidmatan Awam (Civil Service)</span>
                        </div>
                        <div class="bg-royal-ivory p-2.5 rounded-xl">
                            <span class="font-semibold text-royal-gold block">Track B</span>
                            <span class="text-slate-600" data-i18n="trackBDesc">Perkhidmatan Agama (Religious Service)</span>
                        </div>
                    </div>
                </div>

                <!-- Carta Intensiti Harian -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 lg:col-span-2 flex flex-col justify-between">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 class="font-serif text-lg font-bold text-royal-navy" data-i18n="chartDailyTitle">Taburan Aktiviti Akademik & Lawatan (23 Nov – 8 Dis)</h2>
                            <p class="text-xs text-slate-500 mt-0.5" data-i18n="chartDailySub">Bilangan sesi berjadual setiap hari sepanjang 16 hari program</p>
                        </div>
                        <button onclick="switchTab('schedule')" class="text-xs font-semibold text-royal-gold hover:text-royal-navy transition-colors flex items-center gap-1 self-start" data-i18n="viewFullScheduleBtn">
                            Lihat Jadual Penuh →
                        </button>
                    </div>
                    <div class="relative h-64 mt-4">
                        <canvas id="dailyDensityChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Tonggak Utama & Acara Diraja (Key Milestones) -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                    <div>
                        <h2 class="font-serif text-lg font-bold text-royal-navy" data-i18n="milestonesTitle">Tonggak Utama, Protokol Diraja & Tarikh Akhir Penting</h2>
                        <p class="text-xs text-slate-500" data-i18n="milestonesSub">Peristiwa berprofil tinggi dan keperluan logistik kritikal daripada buku panduan program</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-royal-lightGold/50 text-royal-navy border border-royal-gold/30" data-i18n="execPriorityBadge">
                        Keutamaan Eksekutif
                    </span>
                </div>

                <div id="milestonesGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Kad tonggak dijana secara dinamik oleh JS mengikut bahasa -->
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 2: JADUAL & PENGURUSAN PROGRAM         -->
        <!-- ========================================== -->
        <section id="tab-schedule" class="tab-content hidden space-y-6">
            <!-- Bar Kawalan & Penapis -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-royal-navy" data-i18n="schedHeaderTitle">Jadual Induk & Pengurusan Sesi (23 Nov – 8 Dis 2026)</h2>
                        <p class="text-xs text-slate-500" data-i18n="schedHeaderSub">Tapis mengikut tarikh, trek perkhidmatan, lokasi, atau tandakan status pelaksanaan setiap sesi.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button onclick="markAllVisibleComplete()" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition-colors" data-i18n="markVisibleDoneBtn">
                            ✓ Tandakan Paparan Selesai
                        </button>
                        <button onclick="resetFilters()" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors" data-i18n="resetFilterBtn">
                            Set Semula Penapis
                        </button>
                    </div>
                </div>

                <!-- Grid Input Penapis -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-2 border-t border-slate-100">
                    <!-- Carian Teks -->
                    <div class="relative">
                        <input type="text" id="scheduleSearch" oninput="renderSchedule()" placeholder="Cari tajuk modul, penceramah..." class="w-full pl-9 pr-3 py-2.5 bg-royal-ivory border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-royal-gold">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <!-- Penapis Tarikh -->
                    <select id="dateFilter" onchange="renderSchedule()" class="w-full px-3 py-2.5 bg-royal-ivory border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-royal-gold">
                        <option value="ALL">Semua Tarikh (16 Hari)</option>
                    </select>

                    <!-- Penapis Trek -->
                    <select id="trackFilter" onchange="renderSchedule()" class="w-full px-3 py-2.5 bg-royal-ivory border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-royal-gold">
                        <!-- Dijana oleh JS -->
                    </select>

                    <!-- Penapis Lokasi -->
                    <select id="venueFilter" onchange="renderSchedule()" class="w-full px-3 py-2.5 bg-royal-ivory border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-royal-gold">
                        <!-- Dijana oleh JS -->
                    </select>
                </div>
            </div>

            <!-- Senarai Jadual Mengikut Hari -->
            <div id="scheduleContainer" class="space-y-6">
                <!-- Kandungan dijana secara dinamik oleh JS -->
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 3: DIREKTORI PENCERAMAH & JURULATIH    -->
        <!-- ========================================== -->
        <section id="tab-speakers" class="tab-content hidden space-y-6">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-royal-navy" data-i18n="speakersHeaderTitle">Direktori Penceramah, Jurulatih & Tetamu Kehormat</h2>
                        <p class="text-xs text-slate-500" data-i18n="speakersHeaderSub">Klik pada mana-mana profil untuk membaca biografi penuh dan sesi yang dikendalikan.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                        <div class="relative flex-1 sm:w-64">
                            <input type="text" id="speakerSearch" oninput="renderSpeakers()" placeholder="Cari nama, kepakaran, institusi..." class="w-full pl-9 pr-3 py-2 bg-royal-ivory border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-royal-gold">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <select id="speakerDomainFilter" onchange="renderSpeakers()" class="px-3 py-2 bg-royal-ivory border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-royal-gold">
                            <!-- Dijana oleh JS -->
                        </select>
                    </div>
                </div>
            </div>

            <!-- Grid Kad Penceramah -->
            <div id="speakersGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <!-- Kad dijana oleh JS -->
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 4: TUGASAN & LOGISTIK PESERTA          -->
        <!-- ========================================== -->
        <section id="tab-logistics" class="tab-content hidden space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Senarai Semak Interaktif -->
                <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                        <div>
                            <h2 class="font-serif text-xl font-bold text-royal-navy" data-i18n="logisticsHeaderTitle">Senarai Semak Tindakan & Logistik Peserta</h2>
                            <p class="text-xs text-slate-500" data-i18n="logisticsHeaderSub">Penjejak keperluan teknikal, pembentangan akhir, dan aturan persendirian peserta.</p>
                        </div>
                        <span id="checklistBadge" class="px-3 py-1 rounded-full text-xs font-bold bg-royal-navy text-royal-amber self-start">
                            0 / 8 Selesai
                        </span>
                    </div>

                    <div id="checklistContainer" class="space-y-3">
                        <!-- Item senarai semak dijana oleh JS -->
                    </div>

                    <!-- Tambah Tugasan Tersuai -->
                    <form onsubmit="addCustomTask(event)" class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row gap-2">
                        <input type="text" id="newTaskInput" required placeholder="Tambah nota atau tugasan penyelaras baharu..." class="flex-1 px-4 py-2.5 bg-royal-ivory border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-royal-gold">
                        <button type="submit" class="px-5 py-2.5 bg-royal-navy text-white text-sm font-semibold rounded-xl hover:bg-royal-blue transition-colors whitespace-nowrap" data-i18n="addTaskBtn">
                            + Tambah Tugasan
                        </button>
                    </form>
                </div>

                <!-- Ringkasan Peraturan & Nota Penting -->
                <div class="space-y-5">
                    <div class="bg-royal-navy text-white rounded-2xl p-6 shadow-md border-t-4 border-royal-amber">
                        <h3 class="font-serif text-lg font-bold text-royal-amber mb-3" data-i18n="opsGuideTitle">Panduan Operasi & Keperluan Khas</h3>
                        <ul id="opsGuideList" class="space-y-3 text-xs text-slate-200 leading-relaxed">
                            <!-- Dijana oleh JS -->
                        </ul>
                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
                        <h3 class="font-serif text-base font-bold text-royal-navy mb-2" data-i18n="prayerGuideTitle">Solat Berjemaah & Waktu Rehat</h3>
                        <p class="text-xs text-slate-600 leading-relaxed" data-i18n="prayerGuideDesc">
                            Jadual harian di OCIS memperuntukkan waktu rehat makan tengah hari dan <strong>Solat Zohor pada jam 12:30 tengah hari</strong> (dan <strong>Solat Jumaat</strong> pada 27 Nov & 4 Dis). Kemudahan surau/masjid disediakan di dalam kawasan Oxford Centre for Islamic Studies.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 5: DIREKTORI HUBUNGAN OCIS & LOKASI    -->
        <!-- ========================================== -->
        <section id="tab-contacts" class="tab-content hidden space-y-6">
            <!-- Bantuan Kecemasan 24 Jam -->
            <div class="bg-gradient-to-r from-red-900 to-royal-navy text-white rounded-2xl p-5 sm:p-6 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start sm:items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center shrink-0 text-amber-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-300" data-i18n="emergencyBadge">Bantuan Kecemasan 24 Jam (24-Hour Assistance)</span>
                        <h3 class="font-serif text-xl font-bold">OCIS Porter's Lodge</h3>
                        <p class="text-xs text-slate-200 mt-0.5" data-i18n="emergencyDesc">Hubungi kaunter keselamatan & bantuan 24 jam OCIS untuk sebarang kecemasan penginapan atau akses kampus.</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button onclick="copyToClipboard('01865 599966', currentLang === 'ms' ? 'Nombor telefon Lodge (01865 599966) disalin' : 'Lodge phone number (01865 599966) copied')" class="px-4 py-2.5 bg-white text-royal-navy font-bold text-xs rounded-xl hover:bg-amber-100 transition-colors flex items-center gap-1.5">
                        📞 01865 599966
                    </button>
                    <button onclick="copyToClipboard('lodge@oxcis.ac.uk', currentLang === 'ms' ? 'E-mel lodge@oxcis.ac.uk disalin' : 'Email lodge@oxcis.ac.uk copied')" class="px-4 py-2.5 bg-white/15 text-white font-semibold text-xs rounded-xl hover:bg-white/25 transition-colors border border-white/20">
                        ✉️ lodge@oxcis.ac.uk
                    </button>
                </div>
            </div>

            <!-- Grid Hubungan Akademik & Penginapan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Pertanyaan Umum & Akademik -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h3 class="font-serif text-lg font-bold text-royal-navy" data-i18n="genEnqTitle">Pertanyaan Umum & Pejabat Akademik</h3>
                        <p class="text-xs text-slate-500" data-i18n="genEnqSub">Penyelarasan kurikulum, jadual penceramah, dan hal ehwal akademik OCIS</p>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="p-4 rounded-xl bg-royal-ivory border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-bold uppercase text-royal-gold" data-i18n="roleCoord">Penyelaras Program</span>
                                <h4 class="font-bold text-sm text-royal-navy">Professor Shahid Jameel</h4>
                                <p class="text-xs text-slate-600">centre.coordinator@oxcis.ac.uk • 01865 952505</p>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="copyToClipboard('centre.coordinator@oxcis.ac.uk', currentLang === 'ms' ? 'E-mel Prof Shahid Jameel disalin' : 'Prof Shahid Jameel email copied')" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium hover:border-royal-gold" data-i18n="copyEmailBtn">Salin E-mel</button>
                                <button onclick="copyToClipboard('01865 952505', currentLang === 'ms' ? 'Telefon Prof Shahid Jameel disalin' : 'Prof Shahid Jameel phone copied')" class="px-3 py-1.5 bg-royal-navy text-white rounded-lg text-xs font-medium hover:bg-royal-blue" data-i18n="copyTelBtn">Salin Tel</button>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-royal-ivory border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-bold uppercase text-slate-500" data-i18n="roleAcadOffice">Pejabat Akademik</span>
                                <h4 class="font-bold text-sm text-royal-navy">Dr Paul Churchill</h4>
                                <p class="text-xs text-slate-600">academic.office2@oxcis.ac.uk • 01865 952529</p>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="copyToClipboard('academic.office2@oxcis.ac.uk', currentLang === 'ms' ? 'E-mel Dr Paul Churchill disalin' : 'Dr Paul Churchill email copied')" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium hover:border-royal-gold" data-i18n="copyEmailBtn">Salin E-mel</button>
                                <button onclick="copyToClipboard('01865 952529', currentLang === 'ms' ? 'Telefon Dr Paul Churchill disalin' : 'Dr Paul Churchill phone copied')" class="px-3 py-1.5 bg-royal-navy text-white rounded-lg text-xs font-medium hover:bg-royal-blue" data-i18n="copyTelBtn">Salin Tel</button>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-royal-ivory border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-bold uppercase text-slate-500" data-i18n="roleAcadOffice">Pejabat Akademik</span>
                                <h4 class="font-bold text-sm text-royal-navy">Ms Liz Imlah</h4>
                                <p class="text-xs text-slate-600">academic.office@oxcis.ac.uk • 01865 952530</p>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="copyToClipboard('academic.office@oxcis.ac.uk', currentLang === 'ms' ? 'E-mel Ms Liz Imlah disalin' : 'Ms Liz Imlah email copied')" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium hover:border-royal-gold" data-i18n="copyEmailBtn">Salin E-mel</button>
                                <button onclick="copyToClipboard('01865 952530', currentLang === 'ms' ? 'Telefon Ms Liz Imlah disalin' : 'Ms Liz Imlah phone copied')" class="px-3 py-1.5 bg-royal-navy text-white rounded-lg text-xs font-medium hover:bg-royal-blue" data-i18n="copyTelBtn">Salin Tel</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pertanyaan Penginapan & Fasiliti -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h3 class="font-serif text-lg font-bold text-royal-navy" data-i18n="accommTitle">Pengurusan Penginapan & Fasiliti</h3>
                        <p class="text-xs text-slate-500" data-i18n="accommSub">Waktu operasi pejabat: 9:00 pagi – 4:30 petang (Isnin – Jumaat)</p>
                    </div>

                    <div class="space-y-3">
                        <div class="p-4 rounded-xl bg-royal-ivory border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-bold uppercase text-royal-gold" data-i18n="roleResidence">Pengurusan Kediaman</span>
                                <h4 class="font-bold text-sm text-royal-navy">Home Bursar</h4>
                                <p class="text-xs text-slate-600">home.bursar@oxcis.ac.uk • 01865 950840</p>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="copyToClipboard('home.bursar@oxcis.ac.uk', currentLang === 'ms' ? 'E-mel Home Bursar disalin' : 'Home Bursar email copied')" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium hover:border-royal-gold" data-i18n="copyEmailBtn">Salin E-mel</button>
                                <button onclick="copyToClipboard('01865 950840', currentLang === 'ms' ? 'Telefon Home Bursar disalin' : 'Home Bursar phone copied')" class="px-3 py-1.5 bg-royal-navy text-white rounded-lg text-xs font-medium hover:bg-royal-blue" data-i18n="copyTelBtn">Salin Tel</button>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-royal-ivory border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-bold uppercase text-slate-500" data-i18n="roleHousekeeping">Pengemasan Bilik</span>
                                <h4 class="font-bold text-sm text-royal-navy">Housekeeping Manager</h4>
                                <p class="text-xs text-slate-600">housekeeping.manager@oxcis.ac.uk • 01865 950841</p>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="copyToClipboard('housekeeping.manager@oxcis.ac.uk', currentLang === 'ms' ? 'E-mel Housekeeping disalin' : 'Housekeeping email copied')" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium hover:border-royal-gold" data-i18n="copyEmailBtn">Salin E-mel</button>
                                <button onclick="copyToClipboard('01865 950841', currentLang === 'ms' ? 'Telefon Housekeeping disalin' : 'Housekeeping phone copied')" class="px-3 py-1.5 bg-royal-navy text-white rounded-lg text-xs font-medium hover:bg-royal-blue" data-i18n="copyTelBtn">Salin Tel</button>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-royal-ivory border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-bold uppercase text-slate-500" data-i18n="roleMaintenance">Penyelenggaraan & Estet</span>
                                <h4 class="font-bold text-sm text-royal-navy">Maintenance / Estates</h4>
                                <p class="text-xs text-slate-600">estates@oxcis.ac.uk</p>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="copyToClipboard('estates@oxcis.ac.uk', currentLang === 'ms' ? 'E-mel Estates disalin' : 'Estates email copied')" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium hover:border-royal-gold" data-i18n="copyEmailBtn">Salin E-mel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Matriks Ruang & Lokasi Lawatan -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
                <h3 class="font-serif text-lg font-bold text-royal-navy mb-4" data-i18n="venueMatrixTitle">Matriks Ruang OCIS & Destinasi Lawatan</h3>
                <div id="venueMatrixGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                    <!-- Dijana oleh JS -->
                </div>
            </div>
        </section>

    </main>

    <!-- Modal Profil Biografi Penceramah -->
    <div id="speakerModal" class="fixed inset-0 z-50 hidden bg-royal-deep/75 backdrop-blur-sm flex items-center justify-center p-4" onclick="closeSpeakerModal(event)">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-royal-gold/40" onclick="event.stopPropagation()">
            <div class="islamic-tile-pattern p-6 text-white flex items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div id="modalAvatar" class="w-14 h-14 rounded-2xl bg-royal-amber text-royal-navy font-serif font-bold text-xl flex items-center justify-center shrink-0 shadow-md">
                        AB
                    </div>
                    <div>
                        <span id="modalRoleTag" class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider bg-royal-amber/20 text-royal-amber border border-royal-amber/40 mb-1">
                            Penceramah Utama
                        </span>
                        <h3 id="modalSpeakerName" class="font-serif text-xl sm:text-2xl font-bold text-white">Nama Penceramah</h3>
                        <p id="modalSpeakerTitle" class="text-xs sm:text-sm text-slate-300 mt-0.5">Jawatan & Institusi</p>
                    </div>
                </div>
                <button onclick="closeSpeakerModal()" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2" data-i18n="modalBioHeading">Biografi & Latar Belakang Profesional</h4>
                    <p id="modalSpeakerBio" class="text-sm text-slate-700 leading-relaxed whitespace-pre-line"></p>
                </div>
                <div class="pt-4 border-t border-slate-100">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5" data-i18n="modalSessionsHeading">Sesi Yang Dikendalikan Dalam Program Ini</h4>
                    <div id="modalSpeakerSessions" class="space-y-2">
                        <!-- Sesi berkaitan -->
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 bg-royal-ivory border-t border-slate-200/70 flex justify-end">
                <button onclick="closeSpeakerModal()" class="px-5 py-2 bg-royal-navy text-white text-xs font-semibold rounded-xl hover:bg-royal-blue transition-colors" data-i18n="closeProfileBtn">
                    Tutup Profil
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 border-t border-slate-200/80 mt-8 text-center sm:text-left flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
        <div>
            <strong>Oxford Centre for Islamic Studies (OCIS)</strong> • Yayasan Raja Zarith Sofiah Negeri Johor • Akademi Perkhidmatan Tadbir Negeri Johor
        </div>
        <div data-i18n="footerSystem">
            Sistem Pengurusan Eksekutif • 23 November – 8 Disember 2026
        </div>
    </footer>

    <!-- Logik Aplikasi & Data Lengkap PDF (Dwi-Bahasa BM / EN) -->
    <script>
        // =========================================================================
        // 0. KAMUS TERJEMAHAN DWI-BAHASA (BM & EN)
        // =========================================================================
        let currentLang = localStorage.getItem('rzs_elp_lang') || 'ms';
        let curriculumChartInstance = null;
        let dailyChartInstance = null;

        const i18n = {
            ms: {
                programDates: '23 November – 8 Disember 2026',
                mainLocationLabel: 'Lokasi Utama',
                coordinatorLabel: 'Penyelaras Program',
                navOverview: 'Ringkasan Eksekutif',
                navSchedule: 'Jadual & Dwi-Trek (16 Hari)',
                navSpeakers: 'Direktori Penceramah (27)',
                navLogistics: 'Tugasan & Logistik Peserta',
                navContacts: 'Hubungan OCIS & Lokasi',
                kpiDurationLabel: 'Tempoh Program',
                kpiDurationVal: '16 Hari',
                kpiDurationSub: '23 Nov – 8 Dis 2026 (Oxford & London)',
                kpiSessionsLabel: 'Jumlah Sesi & Modul',
                kpiSessionsSub: 'Plenar, Bengkel, Dwi-Trek & Lawatan',
                kpiSpeakersLabel: 'Barisan Pakar & Tetamu',
                kpiSpeakersVal: '27 Tokoh',
                kpiSpeakersSub: '22 Biografi Utama + 5 Tetamu Kehormat',
                kpiProgressLabel: 'Kemajuan Pelaksanaan',
                chartCurriculumTitle: 'Struktur Kurikulum Dwi-Trek',
                chartCurriculumSub: 'Pecahan modul mengikut kategori dan trek kepimpinan',
                trackADesc: 'Perkhidmatan Awam (Civil Service)',
                trackBDesc: 'Perkhidmatan Agama (Religious Service)',
                chartDailyTitle: 'Taburan Aktiviti Akademik & Lawatan (23 Nov – 8 Dis)',
                chartDailySub: 'Bilangan sesi berjadual setiap hari sepanjang 16 hari program',
                viewFullScheduleBtn: 'Lihat Jadual Penuh →',
                milestonesTitle: 'Tonggak Utama, Protokol Diraja & Tarikh Akhir Penting',
                milestonesSub: 'Peristiwa berprofil tinggi dan keperluan logistik kritikal daripada buku panduan program',
                execPriorityBadge: 'Keutamaan Eksekutif',
                schedHeaderTitle: 'Jadual Induk & Pengurusan Sesi (23 Nov – 8 Dis 2026)',
                schedHeaderSub: 'Tapis mengikut tarikh, trek perkhidmatan, lokasi, atau tandakan status pelaksanaan setiap sesi.',
                markVisibleDoneBtn: '✓ Tandakan Paparan Selesai',
                resetFilterBtn: 'Set Semula Penapis',
                searchSchedPlaceholder: 'Cari tajuk modul, penceramah...',
                allDatesOpt: 'Semua Tarikh (16 Hari)',
                speakersHeaderTitle: 'Direktori Penceramah, Jurulatih & Tetamu Kehormat',
                speakersHeaderSub: 'Klik pada mana-mana profil untuk membaca biografi penuh dan sesi yang dikendalikan.',
                searchSpeakerPlaceholder: 'Cari nama, kepakaran, institusi...',
                logisticsHeaderTitle: 'Senarai Semak Tindakan & Logistik Peserta',
                logisticsHeaderSub: 'Penjejak keperluan teknikal, pembentangan akhir, dan aturan persendirian peserta.',
                newTaskPlaceholder: 'Tambah nota atau tugasan penyelaras baharu...',
                addTaskBtn: '+ Tambah Tugasan',
                opsGuideTitle: 'Panduan Operasi & Keperluan Khas',
                prayerGuideTitle: 'Solat Berjemaah & Waktu Rehat',
                prayerGuideDesc: 'Jadual harian di OCIS memperuntukkan waktu rehat makan tengah hari dan <strong>Solat Zohor pada jam 12:30 tengah hari</strong> (dan <strong>Solat Jumaat</strong> pada 27 Nov & 4 Dis). Kemudahan surau/masjid disediakan di dalam kawasan Oxford Centre for Islamic Studies.',
                emergencyBadge: 'Bantuan Kecemasan 24 Jam (24-Hour Assistance)',
                emergencyDesc: 'Hubungi kaunter keselamatan & bantuan 24 jam OCIS untuk sebarang kecemasan penginapan atau akses kampus.',
                genEnqTitle: 'Pertanyaan Umum & Pejabat Akademik',
                genEnqSub: 'Penyelarasan kurikulum, jadual penceramah, dan hal ehwal akademik OCIS',
                roleCoord: 'Penyelaras Program',
                roleAcadOffice: 'Pejabat Akademik',
                accommTitle: 'Pengurusan Penginapan & Fasiliti',
                accommSub: 'Waktu operasi pejabat: 9:00 pagi – 4:30 petang (Isnin – Jumaat)',
                roleResidence: 'Pengurusan Kediaman',
                roleHousekeeping: 'Pengemasan Bilik',
                roleMaintenance: 'Penyelenggaraan & Estet',
                copyEmailBtn: 'Salin E-mel',
                copyTelBtn: 'Salin Tel',
                venueMatrixTitle: 'Matriks Ruang OCIS & Destinasi Lawatan',
                modalBioHeading: 'Biografi & Latar Belakang Profesional',
                modalSessionsHeading: 'Sesi Yang Dikendalikan Dalam Program Ini',
                closeProfileBtn: 'Tutup Profil',
                footerSystem: 'Sistem Pengurusan Eksekutif • 23 November – 8 Disember 2026',
                readBioBtn: 'Baca Biografi & Jadual Sesi',
                markDoneBtn: '○ Tandakan Selesai',
                doneBtn: '✓ Selesai',
                sessionsScheduled: 'Sesi Berjadual',
                targetDate: 'Tarikh Sasaran',
                notePrefix: '⚠️ Nota:'
            },
            en: {
                programDates: '23 November – 8 December 2026',
                mainLocationLabel: 'Main Locations',
                coordinatorLabel: 'Programme Coordinator',
                navOverview: 'Executive Summary',
                navSchedule: 'Schedule & Dual-Track (16 Days)',
                navSpeakers: 'Speakers Directory (27)',
                navLogistics: 'Tasks & Participant Logistics',
                navContacts: 'OCIS Contacts & Venues',
                kpiDurationLabel: 'Programme Duration',
                kpiDurationVal: '16 Days',
                kpiDurationSub: '23 Nov – 8 Dec 2026 (Oxford & London)',
                kpiSessionsLabel: 'Total Sessions & Modules',
                kpiSessionsSub: 'Plenary, Workshops, Dual-Track & Visits',
                kpiSpeakersLabel: 'Speakers & Dignitaries',
                kpiSpeakersVal: '27 Figures',
                kpiSpeakersSub: '22 Core Biographies + 5 Special Guests',
                kpiProgressLabel: 'Execution Progress',
                chartCurriculumTitle: 'Dual-Track Curriculum Structure',
                chartCurriculumSub: 'Module breakdown by category and leadership track',
                trackADesc: 'Civil Service Track',
                trackBDesc: 'Religious Service Track',
                chartDailyTitle: 'Daily Academic & Excursion Distribution (23 Nov – 8 Dec)',
                chartDailySub: 'Number of scheduled sessions per day across the 16-day programme',
                viewFullScheduleBtn: 'View Full Schedule →',
                milestonesTitle: 'Key Milestones, Royal Protocol & Important Deadlines',
                milestonesSub: 'High-profile events and critical logistical requirements from the programme handbook',
                execPriorityBadge: 'Executive Priority',
                schedHeaderTitle: 'Master Schedule & Session Management (23 Nov – 8 Dec 2026)',
                schedHeaderSub: 'Filter by date, service track, venue, or mark the completion status of each session.',
                markVisibleDoneBtn: '✓ Mark Visible Completed',
                resetFilterBtn: 'Reset Filters',
                searchSchedPlaceholder: 'Search module title, speaker...',
                allDatesOpt: 'All Dates (16 Days)',
                speakersHeaderTitle: 'Directory of Speakers, Trainers & Special Guests',
                speakersHeaderSub: 'Click on any profile card to read the full biography and sessions led.',
                searchSpeakerPlaceholder: 'Search name, expertise, institution...',
                logisticsHeaderTitle: 'Participant Action & Logistics Checklist',
                logisticsHeaderSub: 'Tracker for technical requirements, final assignments, and personal arrangements.',
                newTaskPlaceholder: 'Add a new coordinator note or task...',
                addTaskBtn: '+ Add Task',
                opsGuideTitle: 'Operational Guide & Special Requirements',
                prayerGuideTitle: 'Congregational Prayers & Breaks',
                prayerGuideDesc: 'The daily schedule at OCIS allocates lunch breaks and <strong>Zuhr prayers at 12:30 PM</strong> (and <strong>Jumu\'ah prayers</strong> on 27 Nov & 4 Dec). Prayer facilities are available within the Oxford Centre for Islamic Studies.',
                emergencyBadge: '24-Hour Assistance',
                emergencyDesc: 'Contact the OCIS 24-hour security & assistance desk for any accommodation emergencies or campus access.',
                genEnqTitle: 'General Enquiries & Academic Office',
                genEnqSub: 'Curriculum coordination, speaker schedules, and OCIS academic matters',
                roleCoord: 'Programme Coordinator',
                roleAcadOffice: 'Academic Office',
                accommTitle: 'Accommodation & Facilities Management',
                accommSub: 'Office hours: 9:00 am – 4:30 pm (Monday – Friday)',
                roleResidence: 'Residential Management',
                roleHousekeeping: 'Housekeeping',
                roleMaintenance: 'Maintenance & Estates',
                copyEmailBtn: 'Copy Email',
                copyTelBtn: 'Copy Tel',
                venueMatrixTitle: 'OCIS Rooms & Excursion Destinations Matrix',
                modalBioHeading: 'Biography & Professional Background',
                modalSessionsHeading: 'Sessions Led in This Programme',
                closeProfileBtn: 'Close Profile',
                footerSystem: 'Executive Management System • 23 November – 8 December 2026',
                readBioBtn: 'Read Biography & Sessions',
                markDoneBtn: '○ Mark Completed',
                doneBtn: '✓ Completed',
                sessionsScheduled: 'Scheduled Sessions',
                targetDate: 'Target Date',
                notePrefix: '⚠️ Note:'
            }
        };

        const milestonesData = [
            {
                dateMs: '23 NOV 2026', dateEn: '23 NOV 2026',
                badgeMs: 'Pembukaan', badgeEn: 'Opening',
                badgeClass: 'bg-royal-navy text-white', dateClass: 'text-royal-gold',
                titleMs: 'Ucaptama Kepimpinan & Universiti Kolegiat',
                titleEn: 'Leadership Keynote & Collegiate University',
                descMs: "Tan Sri Abdul Wahid Omar (Lower Hall) & Syarahan Peripatetik oleh Dato' Dr Afifi Al-Akiti di Worcester College.",
                descEn: "Tan Sri Abdul Wahid Omar (Lower Hall) & Peripatetic Lecture by Dato' Dr Afifi Al-Akiti at Worcester College."
            },
            {
                dateMs: '24 & 27 NOV 2026', dateEn: '24 & 27 NOV 2026',
                badgeMs: 'Tindakan Peserta', badgeEn: 'Participant Action',
                badgeClass: 'bg-amber-100 text-amber-800', dateClass: 'text-amber-700',
                titleMs: 'Coaching Individu & Bengkel Siber',
                titleEn: 'Individual Coaching & Cyber Workshop',
                descMs: 'Tempah sesi bimbingan peribadi Dr Simon Kay (sebelum 21 Dis). Wajib bawa komputer riba/tablet pada 27 Nov.',
                descEn: 'Book private coaching with Dr Simon Kay (by 21 Dec). Laptop or tablet required for the 27 Nov Cybersecurity workshop.'
            },
            {
                dateMs: '28 NOV & 1 DIS 2026', dateEn: '28 NOV & 1 DEC 2026',
                badgeMs: 'Lawatan London', badgeEn: 'London Excursions',
                badgeClass: 'bg-blue-100 text-blue-800', dateClass: 'text-blue-700',
                titleMs: 'Parlimen, Mahkamah Agung & City Hall',
                titleEn: 'Parliament, Supreme Court & City Hall',
                descMs: "Lawatan Westminster & Regent's Park (28 Nov); Supreme Court UK & City Hall bersama Alderman Kawsar Zaman (1 Dis).",
                descEn: "Westminster & Regent's Park (28 Nov); UK Supreme Court & City Hall with Alderman Kawsar Zaman (1 Dec)."
            },
            {
                dateMs: '2 DIS 2026', dateEn: '2 DEC 2026',
                badgeMs: 'Syarahan Khas', badgeEn: 'Special Lecture',
                badgeClass: 'bg-emerald-100 text-emerald-800', dateClass: 'text-emerald-700',
                titleMs: 'HRH Prince Hassan bin Talal',
                titleEn: 'HRH Prince Hassan bin Talal',
                descMs: '"A New International Humanitarian Order: Dignity for All" di Malaysia Auditorium (16:30).',
                descEn: '"A New International Humanitarian Order: Dignity for All" at the Malaysia Auditorium (16:30).'
            },
            {
                dateMs: '4 & 5 DIS 2026', dateEn: '4 & 5 DEC 2026',
                badgeMs: 'Waqf & Budaya', badgeEn: 'Waqf & Culture',
                badgeClass: 'bg-purple-100 text-purple-800', dateClass: 'text-purple-700',
                titleMs: 'Inisiatif Waqf Johor & Stratford-Upon-Avon',
                titleEn: 'Johor Waqf Initiative & Stratford-Upon-Avon',
                descMs: 'Reka bentuk Waqf untuk Johor bersama Dr Abdulkader Thomas (4 Dis) & Royal Shakespeare Company Theatre (5 Dis).',
                descEn: 'Designing a Social Impact Initiative or Waqf for Johor with Dr Abdulkader Thomas (4 Dec) & RSC Theatre (5 Dec).'
            },
            {
                dateMs: '6 DIS 2026', dateEn: '6 DEC 2026',
                badgeMs: 'Libat Urus', badgeEn: 'Engagement',
                badgeClass: 'bg-indigo-100 text-indigo-800', dateClass: 'text-indigo-700',
                titleMs: 'Pertemuan Bersama JSOUK London',
                titleEn: 'Meeting with JSOUK in London',
                descMs: 'Sesi ramah mesra dan jaringan strategik bersama Johor Student Organisation United Kingdom (JSOUK) di London.',
                descEn: 'Networking and engagement session with Johor Student Organisation United Kingdom (JSOUK) in London.'
            },
            {
                dateMs: '7 DIS 2026', dateEn: '7 DEC 2026',
                badgeMs: 'Tugasan Akhir', badgeEn: 'Final Assignment',
                badgeClass: 'bg-slate-200 text-slate-800', dateClass: 'text-royal-navy',
                titleMs: 'Pembentangan & Makan Malam SUK Johor',
                titleEn: 'Presentations & Dinner with Johor State Secretary',
                descMs: "Cross-Track Learning & 5 kes cabaran kepimpinan. Makan malam bersama YB Dato' Mohammed Ridha bin Dato' Abd Kadir.",
                descEn: "Cross-Track Learning & 5 real-world leadership challenges. Dinner with HE Dato' Mohammed Ridha bin Dato' Abd Kadir."
            },
            {
                dateMs: '8 DIS 2026', dateEn: '8 DEC 2026',
                badgeMs: 'Istiadat Diraja', badgeEn: 'Royal Ceremony',
                badgeClass: 'bg-royal-amber text-royal-navy', dateClass: 'text-royal-amber',
                isRoyal: true,
                titleMs: 'Majlis Penutup oleh KDYMM Raja Permaisuri Agong',
                titleEn: 'Closing Ceremony by Her Majesty Raja Zarith Sofiah',
                descMs: 'Pelan Tindakan Johor (09:30), Majlis Penutup oleh Raja Zarith Sofiah (12:30) & Santapan Tengah Hari anjuran Dr Farhan Nizami.',
                descEn: 'Johor Leadership Action Plan (09:30), Closing Ceremony presided over by HM Raja Zarith Sofiah (12:30) & Luncheon by Dr Farhan Nizami.'
            }
        ];

        const venueMatrixData = [
            { title: 'Lower Hall (OCIS)', descMs: 'Sesi Plenar Minggu 1, Bengkel Keselamatan Siber & Majlis Penutup Diraja (8 Dis).', descEn: 'Week 1 Plenary sessions, Cybersecurity Workshop & Royal Closing Ceremony (8 Dec).' },
            { title: 'Damascus Room (OCIS)', descMs: 'Sesi Plenar Minggu 2, Track B (Religious Service), Tugasan Akhir & Pelan Tindakan Johor.', descEn: 'Week 2 Plenary sessions, Track B (Religious Service), Final Assignment & Johor Action Plan.' },
            { title: 'Bukhara Room (OCIS)', descMs: 'Bilik khusus bagi semua modul Track A (Civil Service / Perkhidmatan Awam).', descEn: 'Dedicated room for all Track A (Civil Service) parallel modules.' },
            { title: 'Malaysia Auditorium & Jerusalem Room', descMs: 'Syarahan Khas HRH Prince Hassan bin Talal (Malaysia Auditorium) & Dr Steven Monroe (Jerusalem Room).', descEn: 'Special Lecture by HRH Prince Hassan bin Talal (Malaysia Auditorium) & Dr Steven Monroe (Jerusalem Room).' },
            { title: 'Worcester College & Ashmolean Museum', descMs: 'Syarahan peripatetik (23 Nov), lawatan warisan muzium (26 Nov) & makan malam rasmi (30 Nov).', descEn: 'Peripatetic lecture (23 Nov), cultural heritage museum visit (26 Nov) & formal dinner (30 Nov).' },
            { title: "BMW's MINI Car Factory, Oxford", descMs: 'Lawatan industri & ekonomi tempatan pada petang Isnin, 30 November 2026.', descEn: 'Industrialization and local economy site visit on Monday afternoon, 30 November 2026.' },
            { title: 'Westminster, Supreme Court & City Hall', descMs: 'Lawatan institusi perundangan, parlimen & kewangan di London (28 Nov, 1 Dis & 6 Dis bersama JSOUK).', descEn: 'Visits to Parliament, Supreme Court & City Hall in London (28 Nov, 1 Dec & 6 Dec with JSOUK).' },
            { title: 'Stratford-Upon-Avon', descMs: 'Lawatan warisan teater & persembahan Royal Shakespeare Company Theatre (Sabtu, 5 Dis).', descEn: 'Theatrical heritage visit & performance at the Royal Shakespeare Company Theatre (Saturday, 5 Dec).' }
        ];

        // =========================================================================
        // 1. PANGKALAN DATA LENGKAP JADUAL HARIAN (23 NOV – 8 DIS 2026)
        // =========================================================================
        const scheduleData = [
            // HARI 1: ISNIN 23 NOV
            { id: 's1', date: '23 Nov', dateEn: '23 Nov', dayLabelMs: 'Isnin, 23 November 2026', dayLabelEn: 'Monday, 23rd November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '09:30', title: 'Introduction to the Leadership Programme', speaker: 'Professor Shahid Jameel', role: 'Sultan Qaboos Fellow, OCIS; Research Fellow, Green Templeton College; Programme Coordinator', venue: 'Lower Hall', venueGroup: 'Lower Hall', track: 'Plenary', noteMs: '', noteEn: '' },
            { id: 's2', date: '23 Nov', dateEn: '23 Nov', dayLabelMs: 'Isnin, 23 November 2026', dayLabelEn: 'Monday, 23rd November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '10:00', title: 'What does it mean to lead? Leadership, Authority & Public Good', speaker: 'Tan Sri Abdul Wahid bin Omar', role: 'Formerly Minister of Economic Planning, Malaysia; Chairman of PNB; President and CEO of Maybank', venue: 'Lower Hall', venueGroup: 'Lower Hall', track: 'Plenary', noteMs: '', noteEn: '' },
            { id: 's3', date: '23 Nov', dateEn: '23 Nov', dayLabelMs: 'Isnin, 23 November 2026', dayLabelEn: 'Monday, 23rd November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '12:30', title: 'Lunch and Zuhr prayers', speaker: 'OCIS Hospitality & Imam', role: 'Midday Break & Zuhr Congregational Prayers', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },
            { id: 's4', date: '23 Nov', dateEn: '23 Nov', dayLabelMs: 'Isnin, 23 November 2026', dayLabelEn: 'Monday, 23rd November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '14:00', title: 'The Idea of a Collegiate University (Peripatetic Lecture)', speaker: "Dato' Dr Afifi Al-Akiti", role: 'Kuwait Fellow in Islamic Studies, OCIS; Fellow, Worcester College, Oxford', venue: 'Worcester College', venueGroup: 'External', track: 'Excursion', noteMs: 'Syarahan berjalan kaki (peripatetic lecture) bermula di Worcester College.', noteEn: 'Peripatetic lecture starting at Worcester College.' },
            { id: 's5', date: '23 Nov', dateEn: '23 Nov', dayLabelMs: 'Isnin, 23 November 2026', dayLabelEn: 'Monday, 23rd November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '18:30', title: 'Dinner at the Centre', speaker: 'OCIS Dining Hall', role: 'Group Dinner', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },

            // HARI 2: SELASA 24 NOV
            { id: 's6', date: '24 Nov', dateEn: '24 Nov', dayLabelMs: 'Selasa, 24 November 2026', dayLabelEn: 'Tuesday, 24th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '09:30', title: 'Self-Awareness, Values & Emotional Intelligence (Workshop: Part 1)', speaker: 'Dr Simon Kay', role: 'Formerly Head of International Operations and Partnerships at Wellcome Trust UK; Kay Coaching and Consulting', venue: 'Lower Hall', venueGroup: 'Lower Hall', track: 'Plenary', noteMs: '', noteEn: '' },
            { id: 's7', date: '24 Nov', dateEn: '24 Nov', dayLabelMs: 'Selasa, 24 November 2026', dayLabelEn: 'Tuesday, 24th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '12:30', title: 'Lunch and Zuhr prayers', speaker: 'OCIS Hospitality & Imam', role: 'Midday Break & Zuhr Congregational Prayers', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },
            { id: 's8', date: '24 Nov', dateEn: '24 Nov', dayLabelMs: 'Selasa, 24 November 2026', dayLabelEn: 'Tuesday, 24th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '14:00', title: 'Self-Awareness, Values & Emotional Intelligence (Workshop: Part 2)', speaker: 'Dr Simon Kay', role: 'Kay Coaching and Consulting', venue: 'Lower Hall', venueGroup: 'Lower Hall', track: 'Plenary', noteMs: 'PENTING: Setiap peserta layak menempah sesi bimbingan peribadi (private coaching) bersama Dr Simon Kay selewat-lewatnya pada 21 Disember.', noteEn: 'IMPORTANT: Each participant is entitled to book an individual private coaching session with Dr Simon Kay. Please book by 21 December.' },
            { id: 's9', date: '24 Nov', dateEn: '24 Nov', dayLabelMs: 'Selasa, 24 November 2026', dayLabelEn: 'Tuesday, 24th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '18:30', title: 'Dinner at the Centre', speaker: 'OCIS Dining Hall', role: 'Group Dinner', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },

            // HARI 3: RABU 25 NOV
            { id: 's10', date: '25 Nov', dateEn: '25 Nov', dayLabelMs: 'Rabu, 25 November 2026', dayLabelEn: 'Wednesday, 25th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '09:30', title: 'Governance, Ethics & Institutional Trust', speaker: 'Dr Basil Mustafa', role: 'Senior Associate Member, Oxford Centre for Islamic Studies', venue: 'Lower Hall', venueGroup: 'Lower Hall', track: 'Plenary', noteMs: '', noteEn: '' },
            { id: 's11', date: '25 Nov', dateEn: '25 Nov', dayLabelMs: 'Rabu, 25 November 2026', dayLabelEn: 'Wednesday, 25th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '12:30', title: 'Lunch and Zuhr prayers', speaker: 'OCIS Hospitality & Imam', role: 'Midday Break & Zuhr Congregational Prayers', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },
            { id: 's12', date: '25 Nov', dateEn: '25 Nov', dayLabelMs: 'Rabu, 25 November 2026', dayLabelEn: 'Wednesday, 25th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '16:30', title: 'Mirages of Reform: The Politics of Elite Protectionism in the Arab World', speaker: 'Dr Steven Monroe', role: 'National University of Singapore (NUS)', venue: 'Jerusalem Room', venueGroup: 'Jerusalem Room', track: 'Plenary', noteMs: 'Syarahan Akademik Khas di Jerusalem Room.', noteEn: 'Special Academic Lecture at Jerusalem Room.' },
            { id: 's13', date: '25 Nov', dateEn: '25 Nov', dayLabelMs: 'Rabu, 25 November 2026', dayLabelEn: 'Wednesday, 25th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '19:00', title: 'Dinner at the Centre', speaker: 'OCIS Dining Hall', role: 'Group Dinner', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },

            // HARI 4: KHAMIS 26 NOV
            { id: 's14', date: '26 Nov', dateEn: '26 Nov', dayLabelMs: 'Khamis, 26 November 2026', dayLabelEn: 'Thursday, 26th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '09:30', title: 'People, Communication & Collaboration', speaker: 'Dr Basil Mustafa', role: 'Senior Associate Member, Oxford Centre for Islamic Studies', venue: 'Lower Hall', venueGroup: 'Lower Hall', track: 'Plenary', noteMs: '', noteEn: '' },
            { id: 's15', date: '26 Nov', dateEn: '26 Nov', dayLabelMs: 'Khamis, 26 November 2026', dayLabelEn: 'Thursday, 26th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '11:30', title: 'Leading with Values, Navigating a Fragmenting World', speaker: 'Ms Sarah Joseph OBE', role: 'Broadcaster, writer, and founder of EMEL', venue: 'Lower Hall', venueGroup: 'Lower Hall', track: 'Plenary', noteMs: '', noteEn: '' },
            { id: 's16', date: '26 Nov', dateEn: '26 Nov', dayLabelMs: 'Khamis, 26 November 2026', dayLabelEn: 'Thursday, 26th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '12:30', title: 'Lunch and Zuhr prayers', speaker: 'OCIS Hospitality & Imam', role: 'Midday Break & Zuhr Congregational Prayers', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },
            { id: 's17', date: '26 Nov', dateEn: '26 Nov', dayLabelMs: 'Khamis, 26 November 2026', dayLabelEn: 'Thursday, 26th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '14:30', title: 'The Stewardship of Cultural Heritage in a Changing World', speaker: 'Dr Veronika Poier', role: 'Fellow in the History of Islamic Art, OCIS; Associate Curator, History of Science Museum, Oxford', venue: 'Ashmolean Museum', venueGroup: 'External', track: 'Excursion', noteMs: 'Lawatan akademik dan kuratorial di Ashmolean Museum, Oxford.', noteEn: 'Academic and curatorial visit at the Ashmolean Museum, Oxford.' },
            { id: 's18', date: '26 Nov', dateEn: '26 Nov', dayLabelMs: 'Khamis, 26 November 2026', dayLabelEn: 'Thursday, 26th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '18:30', title: 'Dinner at the Centre', speaker: 'OCIS Dining Hall', role: 'Group Dinner', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },

            // HARI 5: JUMAAT 27 NOV
            { id: 's19', date: '27 Nov', dateEn: '27 Nov', dayLabelMs: 'Jumaat, 27 November 2026', dayLabelEn: 'Friday, 27th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '09:30', title: 'Cyber Hygiene and Cybersecurity (Workshop)', speaker: 'Ms Samrah Khan & Mr Varun Pathak', role: 'Cyber Security Analyst, CFC & NED Panchariya Cyber Security | CTO, Techniki IT Solutions', venue: 'Lower Hall', venueGroup: 'Lower Hall', track: 'Plenary', noteMs: 'WAJIB: Setiap peserta perlu membawa komputer riba (laptop) atau tablet untuk sesi bengkel ini.', noteEn: 'REQUIRED: Please note each participant will require a laptop or tablet for this workshop.' },
            { id: 's20', date: '27 Nov', dateEn: '27 Nov', dayLabelMs: 'Jumaat, 27 November 2026', dayLabelEn: 'Friday, 27th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '12:30', title: "Lunch and Jumu'ah prayers", speaker: 'OCIS Hospitality & Imam', role: "Lunch & Friday Jumu'ah Prayers", venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },
            { id: 's21', date: '27 Nov', dateEn: '27 Nov', dayLabelMs: 'Jumaat, 27 November 2026', dayLabelEn: 'Friday, 27th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '15:00', title: 'Leadership, Authority and Institutional Governance', speaker: 'Dr Sohail Hanif', role: 'CEO of National Zakat Foundation, UK', venue: 'Lower Hall', venueGroup: 'Lower Hall', track: 'Plenary', noteMs: '', noteEn: '' },
            { id: 's22', date: '27 Nov', dateEn: '27 Nov', dayLabelMs: 'Jumaat, 27 November 2026', dayLabelEn: 'Friday, 27th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '18:30', title: 'Dinner at the Centre', speaker: 'OCIS Dining Hall', role: 'Group Dinner', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },

            // HARI 6: SABTU 28 NOV
            { id: 's23', date: '28 Nov', dateEn: '28 Nov', dayLabelMs: 'Sabtu, 28 November 2026', dayLabelEn: 'Saturday, 28th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '08:30 - 19:00', title: 'The Role of Parliament & Faith in a Multi-Cultural Setting (London Excursion)', speaker: 'Professor Shahid Jameel', role: "Westminster & Institutions of Government | Islamic Cultural Centre, Regent's Park, London", venue: "Westminster & Regent's Park, London", venueGroup: 'External', track: 'Excursion', noteMs: "Lawatan seharian ke London (08:30 – c.19:00), termasuk makan tengah hari dan lawatan ke Islamic Cultural Centre, Regent's Park.", noteEn: "Full-day London excursion (08:30 – c.19:00), including lunch and visit to the Islamic Cultural Centre, Regent's Park." },
            { id: 's24', date: '28 Nov', dateEn: '28 Nov', dayLabelMs: 'Sabtu, 28 November 2026', dayLabelEn: 'Saturday, 28th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '20:00', title: 'Dinner at the Centre', speaker: 'OCIS Dining Hall', role: 'Dinner upon return from London', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },

            // HARI 7: AHAD 29 NOV
            { id: 's25', date: '29 Nov', dateEn: '29 Nov', dayLabelMs: 'Ahad, 29 November 2026', dayLabelEn: 'Sunday, 29th November 2026', weekMs: 'Minggu 1', weekEn: 'Week 1', time: '10:00', title: 'Breakfast at the Centre & Free Day', speaker: 'Participants Own Arrangements', role: "Breakfast at the Centre; participants' own arrangements for lunch and dinner", venue: 'Dining Hall / Oxford', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: 'HARI BEBAS: Peserta menguruskan sendiri makan tengah hari dan makan malam.', noteEn: "FREE DAY: Participants' own arrangements for lunch and dinner." },

            // HARI 8: ISNIN 30 NOV
            { id: 's26', date: '30 Nov', dateEn: '30 Nov', dayLabelMs: 'Isnin, 30 November 2026', dayLabelEn: 'Monday, 30th November 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '10:00', title: 'TRACK A (Civil Service): Leading Reform, Innovation and AI', speaker: 'Dr Mazhar Ali Bari', role: 'Senior Partner, CognoVation; Previously CEO Consultant, Ajlan & Bros; SVP Siemens Saudi Arabia', venue: 'Bukhara Room', venueGroup: 'Bukhara Room', track: 'Track A', noteMs: 'Sesi selari khusus untuk peserta Perkhidmatan Awam (Civil Service).', noteEn: 'Parallel session dedicated to Civil Service track participants.' },
            { id: 's27', date: '30 Nov', dateEn: '30 Nov', dayLabelMs: 'Isnin, 30 November 2026', dayLabelEn: 'Monday, 30th November 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '10:00', title: 'TRACK B (Religious Service): Islamic Ethics and Decision-Making', speaker: 'Mr Iqbal Ahmad Khan', role: 'CEO, Fajr Capital; Board Member Aster Healthcare; Formerly Founding CEO of HSBC Amanah', venue: 'Damascus Room', venueGroup: 'Damascus Room', track: 'Track B', noteMs: 'Sesi selari khusus untuk peserta Perkhidmatan Agama (Religious Service).', noteEn: 'Parallel session dedicated to Religious Service track participants.' },
            { id: 's28', date: '30 Nov', dateEn: '30 Nov', dayLabelMs: 'Isnin, 30 November 2026', dayLabelEn: 'Monday, 30th November 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '12:30', title: 'Lunch and Zuhr prayers', speaker: 'OCIS Hospitality & Imam', role: 'Midday Break & Zuhr Congregational Prayers', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },
            { id: 's29', date: '30 Nov', dateEn: '30 Nov', dayLabelMs: 'Isnin, 30 November 2026', dayLabelEn: 'Monday, 30th November 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '14:00', title: 'Industrialization and the Local Economy (Site Visit)', speaker: "BMW's MINI Car Factory", role: 'Industrial & Automotive Manufacturing Visit', venue: "BMW's MINI Car Factory, Oxford", venueGroup: 'External', track: 'Excursion', noteMs: 'Lawatan tapak ke kilang pengeluaran MINI BMW di Oxford.', noteEn: "Site visit to BMW's MINI Car Factory in Oxford." },
            { id: 's30', date: '30 Nov', dateEn: '30 Nov', dayLabelMs: 'Isnin, 30 November 2026', dayLabelEn: 'Monday, 30th November 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '17:30', title: 'Dinner at Worcester College, Oxford', speaker: 'Worcester College', role: 'Formal Collegiate Dinner', venue: 'Worcester College, Oxford', venueGroup: 'External', track: 'Hospitality', noteMs: '', noteEn: '' },

            // HARI 9: SELASA 1 DIS
            { id: 's31', date: '1 Dis', dateEn: '1 Dec', dayLabelMs: 'Selasa, 1 Disember 2026', dayLabelEn: 'Tuesday, 1st December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '08:30 - 18:45', title: 'The Judiciary and The City: Supreme Court of the UK (09:30) & The City as Financial Capital (11:15)', speaker: 'Professor Shahid Jameel & Mr Kawsar Zaman', role: 'Supreme Court of the UK | Alderman of the City of London at City Hall', venue: 'Supreme Court & City Hall, London', venueGroup: 'External', track: 'Excursion', noteMs: 'Lawatan ke Mahkamah Agung UK (09:30) dan pengenalan ibu kota kewangan UK di City Hall bersama Alderman Kawsar Zaman (11:15).', noteEn: 'Visit to the Supreme Court of the UK (09:30) & City Hall with Alderman Kawsar Zaman (11:15).' },
            { id: 's32', date: '1 Dis', dateEn: '1 Dec', dayLabelMs: 'Selasa, 1 Disember 2026', dayLabelEn: 'Tuesday, 1st December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '19:30', title: 'Dinner at the Centre', speaker: 'OCIS Dining Hall', role: 'Dinner upon return from London', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },

            // HARI 10: RABU 2 DIS
            { id: 's33', date: '2 Dis', dateEn: '2 Dec', dayLabelMs: 'Rabu, 2 Disember 2026', dayLabelEn: 'Wednesday, 2nd December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '09:30', title: 'Leading with Sustainability: Systems Thinking for Leaders', speaker: 'Dr Abrar Chaudhury', role: 'Senior Research Fellow, Saïd Business School and Green Templeton College, Oxford', venue: 'Damascus Room', venueGroup: 'Damascus Room', track: 'Plenary', noteMs: '', noteEn: '' },
            { id: 's34', date: '2 Dis', dateEn: '2 Dec', dayLabelMs: 'Rabu, 2 Disember 2026', dayLabelEn: 'Wednesday, 2nd December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '11:15', title: 'TRACK A (Civil Service): Housing, Health, and Social Care', speaker: 'Mr Irfan Suleman', role: 'Civil Servant (MHCLG); Founder & CEO, Muslims in Public Policy', venue: 'Bukhara Room', venueGroup: 'Bukhara Room', track: 'Track A', noteMs: '', noteEn: '' },
            { id: 's35', date: '2 Dis', dateEn: '2 Dec', dayLabelMs: 'Rabu, 2 Disember 2026', dayLabelEn: 'Wednesday, 2nd December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '11:15', title: 'TRACK B (Religious Service): Religious Institutions, Waqf, and Social Finance: Designing for Impact', speaker: 'Professor Muhammad Meki', role: 'Sultan Hassanal Bolkiah Fellow in Islamic Finance, OCIS; Associate Professor, University of Oxford', venue: 'Damascus Room', venueGroup: 'Damascus Room', track: 'Track B', noteMs: '', noteEn: '' },
            { id: 's36', date: '2 Dis', dateEn: '2 Dec', dayLabelMs: 'Rabu, 2 Disember 2026', dayLabelEn: 'Wednesday, 2nd December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '12:30', title: 'Lunch and Zuhr prayers', speaker: 'OCIS Hospitality & Imam', role: 'Midday Break & Zuhr Congregational Prayers', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },
            { id: 's37', date: '2 Dis', dateEn: '2 Dec', dayLabelMs: 'Rabu, 2 Disember 2026', dayLabelEn: 'Wednesday, 2nd December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '16:30', title: 'A New International Humanitarian Order: Dignity for All (Special Lecture)', speaker: 'HRH Prince Hassan bin Talal', role: 'Nelson Mandela Fellow, Oxford Centre for Islamic Studies', venue: 'Malaysia Auditorium', venueGroup: 'Malaysia Auditorium', track: 'Plenary', noteMs: 'Syarahan Khas Diraja di Malaysia Auditorium.', noteEn: 'Special Royal Lecture at the Malaysia Auditorium.' },
            { id: 's38', date: '2 Dis', dateEn: '2 Dec', dayLabelMs: 'Rabu, 2 Disember 2026', dayLabelEn: 'Wednesday, 2nd December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '19:00', title: 'Dinner', speaker: 'OCIS Dining Hall', role: 'Group Dinner', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },

            // HARI 11: KHAMIS 3 DIS
            { id: 's39', date: '3 Dis', dateEn: '3 Dec', dayLabelMs: 'Khamis, 3 Disember 2026', dayLabelEn: 'Thursday, 3rd December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '09:30', title: 'Economic Development and Finance', speaker: 'Professor Adeel Malik', role: 'Globe Fellow, OCIS; Senior Research Fellow, Lady Margaret Hall, Oxford', venue: 'Damascus Room', venueGroup: 'Damascus Room', track: 'Plenary', noteMs: '', noteEn: '' },
            { id: 's40', date: '3 Dis', dateEn: '3 Dec', dayLabelMs: 'Khamis, 3 Disember 2026', dayLabelEn: 'Thursday, 3rd December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '12:30', title: 'Lunch and Zuhr prayers', speaker: 'OCIS Hospitality & Imam', role: 'Midday Break & Zuhr Congregational Prayers', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },
            { id: 's41', date: '3 Dis', dateEn: '3 Dec', dayLabelMs: 'Khamis, 3 Disember 2026', dayLabelEn: 'Thursday, 3rd December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '14:30', title: 'TRACK A (Civil Service): Public Health as a Government Leadership Problem', speaker: 'Professor Shahid Jameel', role: 'Sultan Qaboos Fellow, OCIS; Research Fellow, Green Templeton College', venue: 'Bukhara Room', venueGroup: 'Bukhara Room', track: 'Track A', noteMs: '', noteEn: '' },
            { id: 's42', date: '3 Dis', dateEn: '3 Dec', dayLabelMs: 'Khamis, 3 Disember 2026', dayLabelEn: 'Thursday, 3rd December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '14:30', title: 'TRACK B (Religious Service): Religious Leadership and Crisis Management', speaker: 'Maulana Ibrahim Mohammad Amin', role: 'Abul Hasan Ali Nadwi Fellow and Imam, Oxford Centre for Islamic Studies', venue: 'Damascus Room', venueGroup: 'Damascus Room', track: 'Track B', noteMs: '', noteEn: '' },
            { id: 's43', date: '3 Dis', dateEn: '3 Dec', dayLabelMs: 'Khamis, 3 Disember 2026', dayLabelEn: 'Thursday, 3rd December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '18:30', title: 'Dinner at the Centre', speaker: 'OCIS Dining Hall', role: 'Group Dinner', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },

            // HARI 12: JUMAAT 4 DIS
            { id: 's44', date: '4 Dis', dateEn: '4 Dec', dayLabelMs: 'Jumaat, 4 Disember 2026', dayLabelEn: 'Friday, 4th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '09:30', title: 'TRACK A (Civil Service): Crisis and Communications in Government & From Strategy to Policy', speaker: 'Mr Fabian Hartwell & Ms Hajarah Chaudhry', role: 'Team Leader, Geopolitics Directorate (FCDO) | Strategy Lead, MHCLG & Co-Chair MHCLG Muslim Network', venue: 'Bukhara Room', venueGroup: 'Bukhara Room', track: 'Track A', noteMs: 'Dua modul berturut-turut untuk Trek Perkhidmatan Awam di Bukhara Room.', noteEn: 'Consecutive morning modules for the Civil Service track in Bukhara Room.' },
            { id: 's45', date: '4 Dis', dateEn: '4 Dec', dayLabelMs: 'Jumaat, 4 Disember 2026', dayLabelEn: 'Friday, 4th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '09:30', title: 'TRACK B (Religious Service): Challenges in Religious Leadership', speaker: "Dato' Dr Afifi Al-Akiti", role: 'Kuwait Fellow in Islamic Studies, OCIS; Fellow in Theology, Worcester College', venue: 'Damascus Room', venueGroup: 'Damascus Room', track: 'Track B', noteMs: '', noteEn: '' },
            { id: 's46', date: '4 Dis', dateEn: '4 Dec', dayLabelMs: 'Jumaat, 4 Disember 2026', dayLabelEn: 'Friday, 4th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '12:30', title: "Lunch and Jumu'ah prayers", speaker: 'OCIS Hospitality & Imam', role: "Lunch & Friday Jumu'ah Prayers", venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },
            { id: 's47', date: '4 Dis', dateEn: '4 Dec', dayLabelMs: 'Jumaat, 4 Disember 2026', dayLabelEn: 'Friday, 4th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '14:30', title: 'Designing a Social Impact Initiative or Waqf for Johor', speaker: 'Dr Abdulkader Thomas', role: 'Sultan Nazrin Shah Fellow for Islamic Capital Markets, Oxford Centre for Islamic Studies', venue: 'Damascus Room', venueGroup: 'Damascus Room', track: 'Plenary', noteMs: 'Malam: Peserta menguruskan sendiri makan malam.', noteEn: "Evening: Participants' own arrangements for dinner." },

            // HARI 13: SABTU 5 DIS
            { id: 's48', date: '5 Dis', dateEn: '5 Dec', dayLabelMs: 'Sabtu, 5 Disember 2026', dayLabelEn: 'Saturday, 5th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '09:30 - 18:00', title: "In Shakespeare's Footsteps: Cultural and Theatrical Heritage", speaker: 'Dr Maria Shmygol', role: 'Joint Chair, British Shakespeare Association; Publications & Special Projects Manager, OCIS', venue: 'Stratford-Upon-Avon & RSC Theatre', venueGroup: 'External', track: 'Excursion', noteMs: 'Lawatan ke kampung halaman Shakespeare di Stratford-Upon-Avon serta persembahan di Royal Shakespeare Company Theatre.', noteEn: "Introduction to Shakespeare's home town of Stratford-Upon-Avon and a performance at the Royal Shakespeare Company Theatre." },
            { id: 's49', date: '5 Dis', dateEn: '5 Dec', dayLabelMs: 'Sabtu, 5 Disember 2026', dayLabelEn: 'Saturday, 5th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '19:00', title: 'Dinner at the Centre', speaker: 'OCIS Dining Hall', role: 'Group Dinner', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },

            // HARI 14: AHAD 6 DIS
            { id: 's50', date: '6 Dis', dateEn: '6 Dec', dayLabelMs: 'Ahad, 6 Disember 2026', dayLabelEn: 'Sunday, 6th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '07:00 - 08:00', title: 'Breakfast at the Centre & Meeting with Johor Student Organisation United Kingdom (JSOUK) in London', speaker: 'Johor Delegation & JSOUK', role: 'Engagement with Johor Students in the United Kingdom', venue: 'London', venueGroup: 'External', track: 'Excursion', noteMs: 'Sarapan awal di OCIS (07:00–08:00) sebelum bertolak ke London untuk pertemuan bersama JSOUK.', noteEn: 'Early breakfast at OCIS (07:00–08:00) prior to departure for London meeting with JSOUK.' },

            // HARI 15: ISNIN 7 DIS
            { id: 's51', date: '7 Dis', dateEn: '7 Dec', dayLabelMs: 'Isnin, 7 Disember 2026', dayLabelEn: 'Monday, 7th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '12:30', title: 'Return to Oxford, Lunch and Zuhr prayers', speaker: 'OCIS Hospitality & Imam', role: 'Return to Oxford, Lunch & Zuhr Prayers', venue: 'Dining Hall / Centre', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: '', noteEn: '' },
            { id: 's52', date: '7 Dis', dateEn: '7 Dec', dayLabelMs: 'Isnin, 7 Disember 2026', dayLabelEn: 'Monday, 7th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '14:30', title: 'Module: Final Assignment (Session 1: Cross-Track Learning & Session 2: Leadership Challenges)', speaker: 'Professor Shahid Jameel', role: 'Group Presentations & Mixed-Group Feedback', venue: 'Damascus Room', venueGroup: 'Damascus Room', track: 'Plenary', noteMs: 'Sesi 1: "What does the other profession understand about leadership that we had underestimated?" | Sesi 2: 3 pegawai awam & 2 pegawai agama membentangkan cabaran kepimpinan sebenar.', noteEn: 'Session 1: "What does the other profession understand about leadership that we had underestimated?" | Session 2: Three civil servants and two religious officers present real-world leadership challenges.' },
            { id: 's53', date: '7 Dis', dateEn: '7 Dec', dayLabelMs: 'Isnin, 7 Disember 2026', dayLabelEn: 'Monday, 7th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '18:30', title: "Dinner with HE Dato' Mohammed Ridha bin Dato' Abd Kadir", speaker: "HE Dato' Mohammed Ridha bin Dato' Abd Kadir", role: 'State Secretary of Johor', venue: 'Dining Hall', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: 'Majlis Makan Malam Rasmi bersama Setiausaha Kerajaan Johor.', noteEn: 'Official Dinner with the State Secretary of Johor.' },

            // HARI 16: SELASA 8 DIS
            { id: 's54', date: '8 Dis', dateEn: '8 Dec', dayLabelMs: 'Selasa, 8 Disember 2026', dayLabelEn: 'Tuesday, 8th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '09:30 - 11:30', title: 'Module: Johor Leadership Action Plan', speaker: 'Professor Shahid Jameel', role: 'Oxford Centre for Islamic Studies', venue: 'Damascus Room', venueGroup: 'Damascus Room', track: 'Plenary', noteMs: 'Pembentangan akhir pelan tindakan strategik untuk Negeri Johor.', noteEn: 'Final presentation of the Johor Leadership Action Plan.' },
            { id: 's55', date: '8 Dis', dateEn: '8 Dec', dayLabelMs: 'Selasa, 8 Disember 2026', dayLabelEn: 'Tuesday, 8th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '12:30', title: 'Closing Ceremony presided over by Her Majesty Raja Zarith Sofiah, Queen of Malaysia', speaker: 'Her Majesty Raja Zarith Sofiah', role: 'Queen of Malaysia', venue: 'Lower Hall', venueGroup: 'Lower Hall', track: 'Plenary', noteMs: 'Istiadat Majlis Penutup Rasmi disempurnakan oleh KDYMM Raja Zarith Sofiah.', noteEn: 'Official Closing Ceremony presided over by Her Majesty Raja Zarith Sofiah, Queen of Malaysia.' },
            { id: 's56', date: '8 Dis', dateEn: '8 Dec', dayLabelMs: 'Selasa, 8 Disember 2026', dayLabelEn: 'Tuesday, 8th December 2026', weekMs: 'Minggu 2', weekEn: 'Week 2', time: '13:30', title: 'Luncheon in honour of Her Majesty Raja Zarith Sofiah', speaker: 'Dr Farhan Nizami', role: 'Director of the Oxford Centre for Islamic Studies', venue: 'Dining Hall', venueGroup: 'Dining Hall', track: 'Hospitality', noteMs: 'Majlis Santapan Tengah Hari bagi memuliakan keberangkatan KDYMM Raja Zarith Sofiah.', noteEn: 'Luncheon in honour of Her Majesty Raja Zarith Sofiah hosted by Dr Farhan Nizami.' }
        ];

        // =========================================================================
        // 2. PANGKALAN DATA BIOGRAFI LENGKAP PENCERAMAH & TETAMU KEHORMAT
        // =========================================================================
        const speakersData = [
            {
                id: 'sp1',
                name: 'Tan Sri Abdul Wahid bin Omar',
                title: 'Former Chairman of Bursa Malaysia & UKM; Former Minister of Economic Planning',
                domain: 'Governance',
                domainLabelMs: 'Tadbir Urus & Korporat',
                domainLabelEn: 'Governance & Corporate',
                bio: "Tan Sri Abdul Wahid bin Omar has most recently served as Chairman of the Bursa Malaysia and as the chairman of the National University of Malaysia (UKM). He was the President & CEO of Maybank: Malaysia's largest publicly listed company and one of the largest financial services groups in Southeast Asia. He was appointed as Senator and Minister in the Prime Minister's Department in charge of Economic Planning and was the Group Chairman of the Permodalan Nasional Berhad (PNB), one of Malaysia's largest fund management companies. During an illustrious career, he managed the restructuring and development of UEM Group, Telekom Malaysia, and Maybank. He comes from Johor."
            },
            {
                id: 'sp2',
                name: "Dato' Dr Afifi Al-Akiti",
                title: 'Kuwait Fellow in Islamic Studies, OCIS; Fellow, Worcester College, Oxford',
                domain: 'Islamic',
                domainLabelMs: 'Pengajian Islam & Teologi',
                domainLabelEn: 'Islamic Studies & Theology',
                bio: "Dato' Dr Afifi Al-Akiti is the Kuwait Fellow in Islamic Studies at the Oxford Centre for Islamic Studies and Islamic Centre Lecturer in Islamic Studies at the Faculty of Theology, University of Oxford, as well as College Lecturer in World Religions at Worcester College. Aside from his teaching and supervising duties for the University, he is the joint editor of the Journal of Islamic Studies (Oxford University Press, 1990–). His areas of expertise are Islamic theology, philosophy and science."
            },
            {
                id: 'sp3',
                name: 'Dr Simon Kay',
                title: 'Executive Coach (ICF PCC); Former Head of International Operations, Wellcome Trust UK',
                domain: 'Leadership',
                domainLabelMs: 'Kepimpinan & Bimbingan',
                domainLabelEn: 'Leadership & Coaching',
                bio: "Dr Simon Kay was Head of International Operations and Partnerships at Wellcome Trust, UK for nine years, where he led its funding operations in South East Asia, India and Africa. He holds a PhD in Immunology and an MSc in Coaching and Behavioural Change. He is an International Coaching Federation (ICF) Professional Certified Coach with more than 1,300 hours of coaching experience. His international and cross-cultural experience includes 26 years with the British Council, with postings in Singapore, Bangladesh, Nigeria, Sudan, Russia and the UK."
            },
            {
                id: 'sp4',
                name: 'Dr Basil Mustafa',
                title: 'Senior Associate Member, Oxford Centre for Islamic Studies',
                domain: 'Leadership',
                domainLabelMs: 'Kepimpinan & Tadbir Urus',
                domainLabelEn: 'Leadership & Governance',
                bio: "Dr Basil Mustafa is a former Fellow and current Senior Associate Member of the Oxford Centre for Islamic Studies. With a special interest in e-learning and training programmes, he has taught courses at the University of Oxford and contributed to leadership development programmes at the Saïd Business School, Oxford. He has served as lead coach for several corporate and public leadership trainings in the UK and overseas."
            },
            {
                id: 'sp5',
                name: 'Ms Sarah Joseph OBE',
                title: 'Writer, Broadcaster & Founder of EMEL',
                domain: 'Leadership',
                domainLabelMs: 'Komunikasi & Nilai Kepimpinan',
                domainLabelEn: 'Communication & Values',
                bio: "Ms Sarah Joseph OBE is a writer, broadcaster, a well-known public speaker, and entrepreneur. Known for her independent and innovative thinking, she has addressed audiences the world over from South Asia's leading CEOs at the Khazanah Mega Trends Forum in Malaysia to worshipers at Westminster Abbey in London; from educationalists in Singapore to academics in Georgetown University in Washington. She has spent almost 25 years in various forms of media, and in 2003 she founded EMEL - a brand which first created the concept and then detailed the progression of Muslim Lifestyle. She was awarded an OBE in the June 2004 Queen's Birthday Honour's List for services to interfaith dialogue and the promotion of women's rights, and has been listed as one of the UK's most powerful Muslims in the Muslim Power 100."
            },
            {
                id: 'sp6',
                name: 'Dr Veronika Poier',
                title: 'Fellow in the History of Islamic Art, OCIS; Associate Curator, History of Science Museum',
                domain: 'Leadership',
                domainLabelMs: 'Warisan Budaya & Kesenian',
                domainLabelEn: 'Cultural Heritage & Art',
                bio: "Dr Veronika Poier is Fellow in the History of Islamic Art and Material Culture at the Oxford Centre for Islamic Studies and Associate Curator at the History of Science Museum, Oxford. She holds a PhD in the History of Art and Architecture from Harvard University and has previously taught Art History at Harvard, Political Humanities at Sciences Po and Islamic Art at Vienna University. Her research focuses on knowledge exchange among artistic and scientific communities, and she has also worked at UNESCO on capacity building and the preservation of skills in the context of the reconstruction of heritage sites in Syria and Iraq."
            },
            {
                id: 'sp7',
                name: 'Ms Samrah Khan',
                title: 'Cyber Security Analyst (CFC & Solis); Non-Executive Director, Panchariya Cyber Security',
                domain: 'Tech',
                domainLabelMs: 'Keselamatan Siber & Digital',
                domainLabelEn: 'Cybersecurity & Digital',
                bio: "Ms Samrah Khan is a Cyber Security Analyst working across CFC, one of Europe's leading cyber insurance providers, and its sister company, Solis. She holds a Master's degree in Cyber Crime and specialises in Threat Intelligence and Managed Detection and Response. Beyond her corporate role, Samrah serves as a Non-Executive Director at Panchariya Cyber Security, contributing to initiatives that bridge the global cybersecurity divide and strengthen digital resilience in remote and underserved nations. She also leads a Women in Tech forum within her company, championing greater access to cybersecurity careers and creating opportunities for women from diverse backgrounds to enter, develop and thrive in the industry."
            },
            {
                id: 'sp8',
                name: 'Mr Varun Pathak',
                title: 'CTO of Techniki IT Solutions; Cybersecurity Consultant & Global Trainer',
                domain: 'Tech',
                domainLabelMs: 'Keselamatan Siber & Digital',
                domainLabelEn: 'Cybersecurity & Digital',
                bio: "Mr Varun Pathak is an established cybersecurity consultant, incident response specialist and global trainer with more than a decade of experience. He has delivered over 800 training sessions and empowered more than 100,000 professionals across government, finance, telecom, healthcare and critical infrastructure sectors. As CTO of Techniki IT Solutions, Varun blends hands-on consulting with impactful education to help organizations defend, respond and recover from cyber threats."
            },
            {
                id: 'sp9',
                name: 'Dr Sohail Hanif',
                title: 'CEO of the National Zakat Foundation, UK',
                domain: 'Islamic',
                domainLabelMs: 'Pengajian Islam & Institusi Zakat',
                domainLabelEn: 'Islamic Studies & Zakat',
                bio: "Dr Sohail Hanif is CEO of the National Zakat Foundation, UK. Prior to this, he was BA Manager and Lecturer at Cambridge Muslim College, NZF's Head of Research and Development, and Head of Sciences at Qasid Arabic Institute in Amman. His PhD on Islamic legal epistemology, awarded by the University of Oxford, won the 2019 prize of the British Association for Islamic Studies. He has lectured widely on Islamic law and Qur'anic studies in academic, public and traditional settings."
            },
            {
                id: 'sp10',
                name: 'Dr Mazhar Ali Bari',
                title: 'Senior Partner at CognoVation (Riyadh); Former SVP, Siemens Saudi Arabia',
                domain: 'Tech',
                domainLabelMs: 'Inovasi, AI & Teknologi',
                domainLabelEn: 'Innovation, AI & DeepTech',
                bio: "Dr Mazhar Ali Bari is a Cambridge-trained physicist, and an expert in deeptech and cleantech, with over 20 years of industry experience. He excels in business analysis, operational efficiency, strategy development, and techno-economic analysis, and is skilled in leadership and fostering cross-functional collaboration, forming high-impact teams and valuable partnerships. He is a Senior Partner at CognoVation, a lean technology company based in Riyadh, Saudi Arabia. He previously served as CEO Consultant for Ajlan & Bros, and Senior Vice President of Technology and Innovation at Siemens Saudi Arabia."
            },
            {
                id: 'sp11',
                name: 'Mr Iqbal Ahmad Khan',
                title: 'CEO of Fajr Capital; Founding CEO of HSBC Amanah',
                domain: 'Islamic',
                domainLabelMs: 'Kewangan Islam & Etika',
                domainLabelEn: 'Islamic Finance & Ethics',
                bio: "Mr Iqbal Ahmad Khan is the Chief Executive Officer of Fajr Capital. He is also a member of the Board of Directors of Aster Healthcare, Cravia Group and MENA Infrastructure. Prior to Fajr Capital, he was the founding CEO of HSBC Amanah, where he built the business and its team over eight years into one of the fastest growing and most successful emerging businesses in the HSBC Group. He is a long-time advocate of the Islamic financial services industry, serving as an advisor to government initiatives in Brunei, Malaysia, Saudi Arabia, Singapore, United Arab Emirates and the United Kingdom."
            },
            {
                id: 'sp12',
                name: 'Mr Kawsar Zaman',
                title: 'Alderman of the City of London; Barrister',
                domain: 'Governance',
                domainLabelMs: 'Perundangan & Kewangan Global',
                domainLabelEn: 'Law & Global Finance',
                bio: "Mr Kawsar Zaman is an Alderman of the City of London. He is an experienced barrister enjoying a diverse practice, with particular expertise in Employment, Regulatory and Public Law. He graduated with a first-class law degree from the London School of Economics, before reading for the BCL at Oxford University as an OCIS Scholar, and then the LLM at Harvard Law School, where he was Fulbright Scholar. In 2009, he held a Prime Minister's Global Fellowship under Gordon Brown."
            },
            {
                id: 'sp13',
                name: 'Dr Abrar Chaudhury',
                title: 'Senior Research Fellow, Saïd Business School & Green Templeton College, Oxford',
                domain: 'Governance',
                domainLabelMs: 'Kelestarian & Pemikiran Sistem',
                domainLabelEn: 'Sustainability & Systems Thinking',
                bio: "Dr Abrar Chaudhury is a Senior Research Fellow at the University of Oxford's Saïd Business School and Green Templeton College. With over 25 years of global experience in bridging research and practice, his expertise spans climate resilience, climate finance, business sustainability and strategy implementation. He co-leads the Sustainability and Systems Transformation Learning Lab at Oxford's Skoll Centre and supports the United Nations Development Programme on blended finance for scaling climate resilience in emerging countries. At Oxford, he teaches and directs programmes in the MBA, EMBA, MSc, and Executive Education portfolios."
            },
            {
                id: 'sp14',
                name: 'Mr Irfan Suleman',
                title: 'UK Civil Servant (MHCLG); Founder & CEO, Muslims in Public Policy',
                domain: 'Governance',
                domainLabelMs: 'Dasar Awam & Kesejahteraan Sosial',
                domainLabelEn: 'Public Policy & Social Care',
                bio: "Mr Irfan Suleman is a UK civil servant and Founder and CEO of Muslims in Public Policy. Within the Ministry of Housing, Communities and Local Government, he oversees the funding and governance of Housing Support and Drug and Alcohol Treatment. Previously, he was a Housing Policy Lead reshaping the National Planning Policy Framework (NPPF), and shaping Government guarantees in the National Housing Delivery Fund. Before joining the Civil Service, he was a Strategic Commissioner at the London Borough of Redbridge. He is certified in Leadership & Management (Level 7), the flagship local government leadership programme."
            },
            {
                id: 'sp15',
                name: 'Professor Muhammad Meki',
                title: 'Sultan Hassanal Bolkiah Fellow in Islamic Finance, OCIS; Associate Professor, Oxford',
                domain: 'Islamic',
                domainLabelMs: 'Waqf & Kewangan Sosial',
                domainLabelEn: 'Waqf & Social Finance',
                bio: "Professor Muhammad Meki is Sultan Hassanal Bolkiah Fellow in Islamic Finance at the Oxford Centre for Islamic Studies, and Associate Professor, Oxford Department of International Development, Oxford University. His research focuses on the effect of equity-like (musharakah-based) microfinance contracts, on the investment and growth of microenterprises in developing countries. He is an Associate of Pembroke College, Oxford, and an Affiliated Professor at the Abdul Latif Jameel Poverty Action Lab (J-PAL). Prior to his research training, he worked on financial markets at Bank of America and Deutsche Bank."
            },
            {
                id: 'sp16',
                name: 'Professor Adeel Malik',
                title: 'Globe Fellow, OCIS; Senior Research Fellow, Lady Margaret Hall, Oxford',
                domain: 'Governance',
                domainLabelMs: 'Pembangunan Ekonomi & Politik',
                domainLabelEn: 'Economic Development & Policy',
                bio: "Professor Adeel Malik is Globe Fellow at the Oxford Centre for Islamic Studies, the Islamic Centre Lecturer in the Economies of Muslim Societies at the Oxford Department of International Development, University of Oxford, and a Senior Research Fellow at Lady Margaret Hall, Oxford. He is an economist with a strong multi-disciplinary orientation, whose research focuses on the political economy of development in Muslim societies with a regional focus on the Middle East and North Africa. He is also a Senior Associate of the Cairo-based Economic Research Forum, Senior Fellow of the Policy Initiative in Beirut, and Research Fellow of CERP in Pakistan."
            },
            {
                id: 'sp17',
                name: 'Professor Shahid Jameel',
                title: 'Programme Coordinator; Sultan Qaboos bin Said Fellow, OCIS; Green Templeton College',
                domain: 'Governance',
                domainLabelMs: 'Penyelaras Utama & Kesihatan Awam',
                domainLabelEn: 'Programme Coordinator & Public Health',
                bio: "Professor Shahid Jameel is Centre Coordinator, Sultan Qaboos bin Said Fellow at the Oxford Centre for Islamic Studies, where he leads the project on 'Science, Technology and Environment in Muslim Societies', and is also a Research Fellow at Green Templeton College, Oxford. His research is focussed on the impacts of climate change and disruptive and emerging technologies on Muslim societies. With over 40 years of experience as a researcher, academic leader and CEO of a large biomedical research charity, he has managed people and funds. For his work on COVID-19 he was named among Apolitical's 100 Most Influential Academics in Government."
            },
            {
                id: 'sp18',
                name: 'Maulana Ibrahim Mohammad Amin',
                title: 'Abul Hasan Ali Nadwi Fellow and Imam, Oxford Centre for Islamic Studies',
                domain: 'Islamic',
                domainLabelMs: 'Kepimpinan Agama & Pengurusan Krisis',
                domainLabelEn: 'Religious Leadership & Crisis',
                bio: "Maulana Ibrahim Mohammad Amin is the Abul Hasan Ali Nadwi Fellow and Imam at the Oxford Centre for Islamic Studies. He received his early training in Qur'anic recitation and memorization in Kuwait, his formal training in Islamic Sciences in India and graduated from Darul Uloom Al-Arabiya Al-Islamiyya, Bury, UK. He is a member of the Oxford University Chaplains network and serves as a Muslim chaplain to the students of the University."
            },
            {
                id: 'sp19',
                name: 'Mr Fabian Hartwell',
                title: 'Team Leader, Geopolitics Directorate, Foreign, Commonwealth and Development Office (FCDO)',
                domain: 'Governance',
                domainLabelMs: 'Komunikasi Krisis & Geopolitik',
                domainLabelEn: 'Crisis Communications & Geopolitics',
                bio: "Mr Fabian Hartwell is a UK civil servant, currently a Team Leader in the Geopolitics Directorate in the Foreign, Commonwealth and Development Office. He has served as the Regional Trade and Development Advisor for South and Southeast Asia for FCDO, and has worked on UK post-Brexit trading strategy. Prior to FCDO, he also served as Private Secretary in the Department for Environment, Food and Rural Affairs. His skills include public diplomacy, stakeholder engagement, and policy analysis."
            },
            {
                id: 'sp20',
                name: 'Ms Hajarah Chaudhry',
                title: 'Strategy Lead, Ministry of Housing, Communities and Local Government (MHCLG)',
                domain: 'Governance',
                domainLabelMs: 'Strategi & Dasar Sektor Awam',
                domainLabelEn: 'Public Sector Strategy & Policy',
                bio: "Ms Hajarah Chaudhry is a UK Civil Servant with experience spanning national resilience, crisis preparedness and public sector strategy. Currently a strategy lead at the Ministry of Housing, Communities and Local Government, she has worked in the Cabinet Office's resilience and contingencies arm (now COBR Unit), delivered a major strategic plan to accelerate the pace of building remediation and shaped best-practice sharing across England's police forces. She currently heads up strategic resilience planning for the Fire and Rescue sector, alongside co-chairing the MHCLG Muslim Network. Hajarah is an alumna of the University of Oxford, holding a MSc from the School of Global and Area Studies, and OCIS' Young Muslim Leadership Programme."
            },
            {
                id: 'sp21',
                name: 'Dr Abdulkader Thomas',
                title: 'Sultan Nazrin Shah Fellow for Islamic Capital Markets, OCIS',
                domain: 'Islamic',
                domainLabelMs: 'Pasaran Modal Islam & Waqf Johor',
                domainLabelEn: 'Islamic Capital Markets & Johor Waqf',
                bio: "Dr Abdulkader Thomas is the Sultan Nazrin Shah Fellow for Islamic Capital Markets at the Oxford Centre for Islamic Studies. His interdisciplinary research addresses Islamic finance from the perspectives of fiqh, law, and public policy. An economist trained at the University of Chicago (USA) and SOAS (UK), he has taught Islamic finance and markets at institutions in Bahrain and Saudi Arabia, and has led research-based projects to support regulatory developments in the US, UK, West Africa, and the Gulf."
            },
            {
                id: 'sp22',
                name: 'Dr Maria Shmygol',
                title: 'Joint Chair, British Shakespeare Association; Publications & Special Projects Manager, OCIS',
                domain: 'Leadership',
                domainLabelMs: 'Warisan Sastera & Teater',
                domainLabelEn: 'Literary & Theatrical Heritage',
                bio: "Dr Maria Shmygol is the Joint Chair of the British Shakespeare Association, and Publications and Special Projects Manager at the Oxford Centre for Islamic Studies. With a PhD in English Literature, she specializes in textual editing and is a general editor for the Malone Society. She has prepared scholarly editions of William Percy's The Aphrodysial (1602) and the German play Tito Andronico (1620). She is assistant editor of the Oxford Complete Works of John Marston and has co-edited a special issue of the Shakespeare journal on the theme of 'Shakespeare in Action'."
            },
            // Tetamu Diraja & Kehormat Tambahan dalam Jadual
            {
                id: 'sp23',
                name: 'Her Majesty Raja Zarith Sofiah (KDYMM Raja Permaisuri Agong)',
                title: 'Queen of Malaysia | Royal Patron of the Executive Leadership Programme',
                domain: 'Dignitary',
                domainLabelMs: 'Penaung Diraja',
                domainLabelEn: 'Royal Patron',
                bio: "Her Majesty Raja Zarith Sofiah, Queen of Malaysia, graciously presides over the Closing Ceremony of the Her Majesty Raja Zarith Sofiah Executive Leadership Programme on Tuesday, 8th December 2026 in the Lower Hall, Oxford Centre for Islamic Studies, in collaboration with Yayasan Raja Zarith Sofiah Negeri Johor and Akademi Perkhidmatan Tadbir Negeri Johor."
            },
            {
                id: 'sp24',
                name: 'HRH Prince Hassan bin Talal',
                title: 'Nelson Mandela Fellow, Oxford Centre for Islamic Studies',
                domain: 'Dignitary',
                domainLabelMs: 'Tetamu Kehormat Diraja',
                domainLabelEn: 'Royal Dignitary',
                bio: "HRH Prince Hassan bin Talal is a Nelson Mandela Fellow at the Oxford Centre for Islamic Studies. His Royal Highness delivers the special lecture titled 'A New International Humanitarian Order: Dignity for All' on Wednesday, 2nd December 2026 at the Malaysia Auditorium, OCIS."
            },
            {
                id: 'sp25',
                name: "HE Dato' Mohammed Ridha bin Dato' Abd Kadir",
                title: 'State Secretary of Johor (Setiausaha Kerajaan Johor)',
                domain: 'Dignitary',
                domainLabelMs: 'Kepimpinan Tertinggi Negeri Johor',
                domainLabelEn: 'Johor State Leadership',
                bio: "HE Dato' Mohammed Ridha bin Dato' Abd Kadir is the State Secretary of Johor, hosting and joining participants for the Official Dinner on Monday, 7th December 2026 in the Dining Hall, OCIS ahead of the Johor Leadership Action Plan presentation."
            },
            {
                id: 'sp26',
                name: 'Dr Farhan Nizami',
                title: 'Director of the Oxford Centre for Islamic Studies (OCIS)',
                domain: 'Dignitary',
                domainLabelMs: 'Pengarah OCIS',
                domainLabelEn: 'Director of OCIS',
                bio: "Dr Farhan Nizami is the Founder Director of the Oxford Centre for Islamic Studies (OCIS), hosting the Royal Luncheon in honour of Her Majesty Raja Zarith Sofiah, Queen of Malaysia on Tuesday, 8th December 2026."
            },
            {
                id: 'sp27',
                name: 'Dr Steven Monroe',
                title: 'National University of Singapore (NUS)',
                domain: 'Governance',
                domainLabelMs: 'Sains Politik & Reformasi',
                domainLabelEn: 'Political Science & Reform',
                bio: "Dr Steven Monroe from the National University of Singapore (NUS) delivers the lecture titled 'Mirages of Reform: The Politics of Elite Protectionism in the Arab World' on Wednesday, 25th November 2026 in the Jerusalem Room, OCIS."
            }
        ];

        // =========================================================================
        // 3. SENARAI SEMAK LOGISTIK & TUGASAN PESERTA (DWI-BAHASA)
        // =========================================================================
        const defaultChecklist = [
            {
                id: 'c1',
                textMs: 'Tempah sesi bimbingan peribadi (Private Coaching) bersama Dr Simon Kay (Tarikh akhir: 21 Disember)',
                textEn: 'Book individual private coaching session with Dr Simon Kay (Deadline: 21 December)',
                categoryMs: 'Bimbingan Eksekutif', categoryEn: 'Executive Coaching',
                deadlineMs: '21 Dis 2026', deadlineEn: '21 Dec 2026',
                done: false
            },
            {
                id: 'c2',
                textMs: 'Sediakan komputer riba (laptop) atau tablet untuk Bengkel Cyber Hygiene & Cybersecurity (27 Nov, 09:30)',
                textEn: 'Prepare laptop or tablet required for the Cyber Hygiene & Cybersecurity Workshop (27 Nov, 09:30)',
                categoryMs: 'Keperluan Teknikal', categoryEn: 'Technical Requirement',
                deadlineMs: '27 Nov 2026', deadlineEn: '27 Nov 2026',
                done: false
            },
            {
                id: 'c3',
                textMs: 'Aturan makan tengah hari & makan malam sendiri sempena Hari Bebas di Oxford (Ahad, 29 Nov)',
                textEn: 'Own arrangements for lunch and dinner on Free Day in Oxford (Sunday, 29 Nov)',
                categoryMs: 'Logistik Sajian', categoryEn: 'Dining Logistics',
                deadlineMs: '29 Nov 2026', deadlineEn: '29 Nov 2026',
                done: false
            },
            {
                id: 'c4',
                textMs: 'Aturan makan malam sendiri selepas bengkel Reka Bentuk Inisiatif Waqf Johor (Jumaat, 4 Dis)',
                textEn: 'Own arrangements for dinner following the Johor Waqf Design workshop (Friday, 4 Dec)',
                categoryMs: 'Logistik Sajian', categoryEn: 'Dining Logistics',
                deadlineMs: '4 Dis 2026', deadlineEn: '4 Dec 2026',
                done: false
            },
            {
                id: 'c5',
                textMs: 'Persediaan delegasi untuk pertemuan bersama Johor Student Organisation UK (JSOUK) di London (Ahad, 6 Dis)',
                textEn: 'Delegation preparation for meeting with Johor Student Organisation UK (JSOUK) in London (Sunday, 6 Dec)',
                categoryMs: 'Libat Urus', categoryEn: 'Engagement',
                deadlineMs: '6 Dis 2026', deadlineEn: '6 Dec 2026',
                done: false
            },
            {
                id: 'c6',
                textMs: 'Sediakan pembentangan kumpulan Sesi 1: Cross-Track Learning ("What does the other profession understand about leadership...")',
                textEn: 'Prepare group presentation Session 1: Cross-Track Learning ("What does the other profession understand about leadership...")',
                categoryMs: 'Tugasan Akhir', categoryEn: 'Final Assignment',
                deadlineMs: '7 Dis 2026', deadlineEn: '7 Dec 2026',
                done: false
            },
            {
                id: 'c7',
                textMs: 'Penyelarasan pembentang Sesi 2: 3 Pegawai Awam & 2 Pegawai Agama bagi kes Cabaran Kepimpinan Sebenar',
                textEn: 'Coordinate Session 2 presenters: 3 civil servants & 2 religious officers presenting real-world leadership challenges',
                categoryMs: 'Tugasan Akhir', categoryEn: 'Final Assignment',
                deadlineMs: '7 Dis 2026', deadlineEn: '7 Dec 2026',
                done: false
            },
            {
                id: 'c8',
                textMs: 'Muktamadkan dokumen Johor Leadership Action Plan & protokol Majlis Penutup bersama KDYMM Raja Zarith Sofiah',
                textEn: 'Finalise Johor Leadership Action Plan & Closing Ceremony protocol with Her Majesty Raja Zarith Sofiah',
                categoryMs: 'Protokol & Dasar', categoryEn: 'Protocol & Policy',
                deadlineMs: '8 Dis 2026', deadlineEn: '8 Dec 2026',
                done: false
            }
        ];

        // =========================================================================
        // 4. PENGURUSAN STATE (LOCALSTORAGE)
        // =========================================================================
        let completedSessions = JSON.parse(localStorage.getItem('rzs_elp_completed_sessions') || '[]');
        let checklistState = JSON.parse(localStorage.getItem('rzs_elp_checklist_bilingual') || 'null') || defaultChecklist;

        function saveState() {
            localStorage.setItem('rzs_elp_completed_sessions', JSON.stringify(completedSessions));
            localStorage.setItem('rzs_elp_checklist_bilingual', JSON.stringify(checklistState));
            updateKPIs();
        }

        // =========================================================================
        // 5. FUNGSI PENUKAR BAHASA (BM / EN) & UTILITI
        // =========================================================================
        function setLanguage(lang) {
            currentLang = lang;
            localStorage.setItem('rzs_elp_lang', lang);
            document.documentElement.lang = lang;

            // Kemas kini gaya butang BM / EN
            const btnMs = document.getElementById('lang-ms');
            const btnEn = document.getElementById('lang-en');
            if (lang === 'ms') {
                btnMs.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-royal-amber text-royal-navy shadow-sm';
                btnEn.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition-all text-slate-300 hover:text-white';
            } else {
                btnEn.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-royal-amber text-royal-navy shadow-sm';
                btnMs.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition-all text-slate-300 hover:text-white';
            }

            // Terjemah semua elemen statik bertanda data-i18n
            const dict = i18n[lang];
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (dict[key]) {
                    el.innerHTML = dict[key];
                }
            });

            // Terjemah placeholder input
            document.getElementById('scheduleSearch').placeholder = dict.searchSchedPlaceholder;
            document.getElementById('speakerSearch').placeholder = dict.searchSpeakerPlaceholder;
            document.getElementById('newTaskInput').placeholder = dict.newTaskPlaceholder;

            // Kemas kini dropdown penapis & komponen dinamik
            populateFilters();
            renderMilestones();
            renderOpsGuide();
            renderVenueMatrix();
            renderSchedule();
            renderSpeakers();
            renderChecklist();
            updateKPIs();
            initCharts();
        }

        function renderMilestones() {
            const grid = document.getElementById('milestonesGrid');
            grid.innerHTML = milestonesData.map(m => {
                const date = currentLang === 'ms' ? m.dateMs : m.dateEn;
                const badge = currentLang === 'ms' ? m.badgeMs : m.badgeEn;
                const title = currentLang === 'ms' ? m.titleMs : m.titleEn;
                const desc = currentLang === 'ms' ? m.descMs : m.descEn;

                if (m.isRoyal) {
                    return `
                    <div class="p-4 rounded-xl bg-gradient-to-br from-royal-navy to-royal-blue text-white border border-royal-amber shadow-md">
                        <div class="flex items-center justify-between text-xs font-bold ${m.dateClass} mb-1.5">
                            <span>${date}</span>
                            <span class="px-2 py-0.5 ${m.badgeClass} rounded-md text-[10px]">${badge}</span>
                        </div>
                        <h4 class="font-semibold text-sm text-white">${title}</h4>
                        <p class="text-xs text-slate-200 mt-1">${desc}</p>
                    </div>`;
                }

                return `
                <div class="p-4 rounded-xl bg-royal-ivory border border-slate-200/70 hover:border-royal-gold transition-all">
                    <div class="flex items-center justify-between text-xs font-bold ${m.dateClass} mb-1.5">
                        <span>${date}</span>
                        <span class="px-2 py-0.5 ${m.badgeClass} rounded-md text-[10px]">${badge}</span>
                    </div>
                    <h4 class="font-semibold text-sm text-royal-navy">${title}</h4>
                    <p class="text-xs text-slate-600 mt-1">${desc}</p>
                </div>`;
            }).join('');
        }

        function renderOpsGuide() {
            const list = document.getElementById('opsGuideList');
            if (currentLang === 'ms') {
                list.innerHTML = `
                    <li class="flex items-start gap-2.5"><span class="text-royal-amber font-bold mt-0.5">01.</span><span><strong class="text-white">Peranti Wajib (27 Nov):</strong> Setiap peserta mesti membawa komputer riba (laptop) atau tablet untuk bengkel <em>Cyber Hygiene and Cybersecurity</em>.</span></li>
                    <li class="flex items-start gap-2.5"><span class="text-royal-amber font-bold mt-0.5">02.</span><span><strong class="text-white">Bimbingan Peribadi Dr Simon Kay:</strong> Setiap peserta layak menempah 1 sesi coaching individu. Tarikh akhir tempahan ialah <strong>21 Disember</strong>.</span></li>
                    <li class="flex items-start gap-2.5"><span class="text-royal-amber font-bold mt-0.5">03.</span><span><strong class="text-white">Sajian Persendirian:</strong> Peserta perlu menguruskan sendiri makan tengah hari & makan malam pada <strong>Ahad, 29 Nov</strong> (Hari Bebas) serta makan malam pada <strong>Jumaat, 4 Dis</strong>.</span></li>
                    <li class="flex items-start gap-2.5"><span class="text-royal-amber font-bold mt-0.5">04.</span><span><strong class="text-white">Struktur Tugasan Akhir (7 Dis):</strong> Sesi 1 merangkumi pembentangan kumpulan <em>Cross-Track Learning</em>; Sesi 2 melibatkan pembentangan kes sebenar oleh <strong>3 pegawai tadbir awam</strong> dan <strong>2 pegawai hal ehwal agama</strong>.</span></li>
                `;
            } else {
                list.innerHTML = `
                    <li class="flex items-start gap-2.5"><span class="text-royal-amber font-bold mt-0.5">01.</span><span><strong class="text-white">Required Device (27 Nov):</strong> Each participant will require a laptop or tablet for the <em>Cyber Hygiene and Cybersecurity</em> workshop.</span></li>
                    <li class="flex items-start gap-2.5"><span class="text-royal-amber font-bold mt-0.5">02.</span><span><strong class="text-white">Private Coaching with Dr Simon Kay:</strong> Each participant is entitled to book 1 individual coaching session. Please book by <strong>21 December</strong>.</span></li>
                    <li class="flex items-start gap-2.5"><span class="text-royal-amber font-bold mt-0.5">03.</span><span><strong class="text-white">Own Meal Arrangements:</strong> Participants make their own arrangements for lunch and dinner on <strong>Sunday, 29 Nov</strong> (Free Day) and dinner on <strong>Friday, 4 Dec</strong>.</span></li>
                    <li class="flex items-start gap-2.5"><span class="text-royal-amber font-bold mt-0.5">04.</span><span><strong class="text-white">Final Assignment Structure (7 Dec):</strong> Session 1 features group presentations on <em>Cross-Track Learning</em>; Session 2 involves real-world leadership challenges presented by <strong>3 civil servants</strong> and <strong>2 religious officers</strong>.</span></li>
                `;
            }
        }

        function renderVenueMatrix() {
            const grid = document.getElementById('venueMatrixGrid');
            grid.innerHTML = venueMatrixData.map(v => `
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="font-bold text-royal-navy block text-sm">${v.title}</span>
                    <span class="text-slate-600 mt-1 block">${currentLang === 'ms' ? v.descMs : v.descEn}</span>
                </div>
            `).join('');
        }

        let toastTimeout;
        function showToast(msg) {
            const toast = document.getElementById('toastNotification');
            const msgEl = document.getElementById('toastMessage');
            msgEl.textContent = msg;
            toast.classList.remove('translate-y-24', 'opacity-0');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.add('translate-y-24', 'opacity-0');
            }, 3000);
        }

        function copyToClipboard(text, label) {
            const tempInput = document.createElement('textarea');
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            try {
                document.execCommand('copy');
                showToast(label || (currentLang === 'ms' ? 'Disalin ke papan keratan.' : 'Copied to clipboard.'));
            } catch (err) {
                showToast(currentLang === 'ms' ? 'Gagal menyalin teks.' : 'Failed to copy text.');
            }
            document.body.removeChild(tempInput);
        }

        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.getElementById(`tab-${tabName}`).classList.remove('hidden');

            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove('bg-royal-amber', 'text-royal-navy', 'shadow-md', 'font-semibold');
                btn.classList.add('text-slate-200', 'hover:bg-white/10');
            });

            const activeBtn = document.getElementById(`nav-${tabName}`);
            activeBtn.classList.remove('text-slate-200', 'hover:bg-white/10');
            activeBtn.classList.add('bg-royal-amber', 'text-royal-navy', 'shadow-md', 'font-semibold');
        }

        // =========================================================================
        // 6. KEMAS KINI KPI & CARTA ANALITIK
        // =========================================================================
        function updateKPIs() {
            const total = scheduleData.length;
            const doneCount = completedSessions.length;
            const pct = Math.round((doneCount / total) * 100);

            document.getElementById('kpiTotalSessions').textContent = currentLang === 'ms' ? `${total} Sesi` : `${total} Sessions`;
            document.getElementById('kpiProgressPercent').textContent = `${pct}%`;
            document.getElementById('kpiProgressCount').textContent = currentLang === 'ms'
                ? `(${doneCount}/${total} sesi selesai)`
                : `(${doneCount}/${total} sessions completed)`;
            document.getElementById('kpiProgressBar').style.width = `${pct}%`;

            const checkDone = checklistState.filter(i => i.done).length;
            document.getElementById('checklistBadge').textContent = currentLang === 'ms'
                ? `${checkDone} / ${checklistState.length} Selesai`
                : `${checkDone} / ${checklistState.length} Completed`;
        }

        function initCharts() {
            if (curriculumChartInstance) curriculumChartInstance.destroy();
            if (dailyChartInstance) dailyChartInstance.destroy();

            const counts = {
                Plenary: scheduleData.filter(s => s.track === 'Plenary').length,
                TrackA: scheduleData.filter(s => s.track === 'Track A').length,
                TrackB: scheduleData.filter(s => s.track === 'Track B').length,
                Excursion: scheduleData.filter(s => s.track === 'Excursion').length,
                Hospitality: scheduleData.filter(s => s.track === 'Hospitality').length
            };

            const ctx1 = document.getElementById('curriculumChart').getContext('2d');
            curriculumChartInstance = new Chart(ctx1, {
                type: 'doughnut',
                data: {
                    labels: currentLang === 'ms' ? [
                        'Plenar & Kepimpinan Teras',
                        'Track A: Civil Service',
                        'Track B: Religious Service',
                        'Lawatan Lapangan & Budaya',
                        'Protokol, Jamuan & Ibadah'
                    ] : [
                        'Plenary & Core Leadership',
                        'Track A: Civil Service',
                        'Track B: Religious Service',
                        'Field & Cultural Excursions',
                        'Protocol, Dining & Prayers'
                    ],
                    datasets: [{
                        data: [counts.Plenary, counts.TrackA, counts.TrackB, counts.Excursion, counts.Hospitality],
                        backgroundColor: ['#0B1D3A', '#2563EB', '#C8962E', '#0D9488', '#94A3B8'],
                        borderWidth: 2,
                        borderColor: '#FFFFFF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 10,
                                font: { size: 11, family: 'Inter' },
                                padding: 10
                            }
                        }
                    }
                }
            });

            const uniqueDatesRaw = [...new Set(scheduleData.map(s => s.date))];
            const uniqueDatesDisplay = uniqueDatesRaw.map(d => {
                const item = scheduleData.find(s => s.date === d);
                return currentLang === 'ms' ? item.date : item.dateEn;
            });
            const dailyCounts = uniqueDatesRaw.map(d => scheduleData.filter(s => s.date === d).length);

            const ctx2 = document.getElementById('dailyDensityChart').getContext('2d');
            dailyChartInstance = new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: uniqueDatesDisplay,
                    datasets: [{
                        label: currentLang === 'ms' ? 'Bilangan Sesi / Aktiviti' : 'Number of Sessions / Activities',
                        data: dailyCounts,
                        backgroundColor: uniqueDatesRaw.map(d => (d === '30 Nov' || d === '2 Dis' || d === '3 Dis' || d === '4 Dis') ? '#C8962E' : '#0B1D3A'),
                        borderRadius: 6,
                        barPercentage: 0.65
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, font: { size: 11 } },
                            grid: { color: '#F1F5F9' }
                        },
                        x: {
                            ticks: { font: { size: 10 } },
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                afterLabel: function(context) {
                                    const rawDate = uniqueDatesRaw[context.dataIndex];
                                    if (['30 Nov', '2 Dis', '3 Dis', '4 Dis'].includes(rawDate)) {
                                        return currentLang === 'ms'
                                            ? 'Termasuk Sesi Selari Dwi-Trek (Track A & B)'
                                            : 'Includes Dual-Track Parallel Sessions (Track A & B)';
                                    }
                                    return '';
                                }
                            }
                        }
                    }
                }
            });
        }

        // =========================================================================
        // 7. PAPARAN & PENAPIS JADUAL INTERAKTIF
        // =========================================================================
        function populateFilters() {
            // Penapis Tarikh
            const dateSelect = document.getElementById('dateFilter');
            const prevDate = dateSelect.value || 'ALL';
            dateSelect.innerHTML = `<option value="ALL">${currentLang === 'ms' ? 'Semua Tarikh (16 Hari)' : 'All Dates (16 Days)'}</option>`;
            const seen = new Set();
            scheduleData.forEach(item => {
                if (!seen.has(item.date)) {
                    seen.add(item.date);
                    const opt = document.createElement('option');
                    opt.value = item.date;
                    opt.textContent = currentLang === 'ms'
                        ? `${item.dayLabelMs} (${item.weekMs})`
                        : `${item.dayLabelEn} (${item.weekEn})`;
                    dateSelect.appendChild(opt);
                }
            });
            dateSelect.value = prevDate;

            // Penapis Trek
            const trackSelect = document.getElementById('trackFilter');
            const prevTrack = trackSelect.value || 'ALL';
            trackSelect.innerHTML = currentLang === 'ms' ? `
                <option value="ALL">Semua Trek & Kategori</option>
                <option value="Plenary">Plenar / Kepimpinan Umum</option>
                <option value="Track A">Track A: Civil Service (Perkhidmatan Awam)</option>
                <option value="Track B">Track B: Religious Service (Perkhidmatan Agama)</option>
                <option value="Excursion">Lawatan Lapangan & Kebudayaan</option>
                <option value="Hospitality">Protokol, Jamuan & Ibadah</option>
            ` : `
                <option value="ALL">All Tracks & Categories</option>
                <option value="Plenary">Plenary / General Leadership</option>
                <option value="Track A">Track A: Civil Service</option>
                <option value="Track B">Track B: Religious Service</option>
                <option value="Excursion">Field & Cultural Excursions</option>
                <option value="Hospitality">Protocol, Dining & Prayers</option>
            `;
            trackSelect.value = prevTrack;

            // Penapis Lokasi
            const venueSelect = document.getElementById('venueFilter');
            const prevVenue = venueSelect.value || 'ALL';
            venueSelect.innerHTML = currentLang === 'ms' ? `
                <option value="ALL">Semua Lokasi & Bilik</option>
                <option value="Lower Hall">Lower Hall (OCIS)</option>
                <option value="Damascus Room">Damascus Room (OCIS)</option>
                <option value="Bukhara Room">Bukhara Room (OCIS)</option>
                <option value="Jerusalem Room">Jerusalem Room (OCIS)</option>
                <option value="Malaysia Auditorium">Malaysia Auditorium (OCIS)</option>
                <option value="Dining Hall">Dining Hall / Centre</option>
                <option value="External">Lokasi Luar (London / Stratford / Oxford Colleges)</option>
            ` : `
                <option value="ALL">All Venues & Rooms</option>
                <option value="Lower Hall">Lower Hall (OCIS)</option>
                <option value="Damascus Room">Damascus Room (OCIS)</option>
                <option value="Bukhara Room">Bukhara Room (OCIS)</option>
                <option value="Jerusalem Room">Jerusalem Room (OCIS)</option>
                <option value="Malaysia Auditorium">Malaysia Auditorium (OCIS)</option>
                <option value="Dining Hall">Dining Hall / Centre</option>
                <option value="External">External Venues (London / Stratford / Oxford Colleges)</option>
            `;
            venueSelect.value = prevVenue;

            // Penapis Bidang Penceramah
            const domainSelect = document.getElementById('speakerDomainFilter');
            const prevDomain = domainSelect.value || 'ALL';
            domainSelect.innerHTML = currentLang === 'ms' ? `
                <option value="ALL">Semua Bidang Kepakaran</option>
                <option value="Governance">Tadbir Urus & Dasar Awam</option>
                <option value="Islamic">Pengajian Islam, Waqf & Kewangan</option>
                <option value="Tech">Teknologi, AI & Keselamatan Siber</option>
                <option value="Leadership">Kepimpinan, Bimbingan & Budaya</option>
                <option value="Dignitary">Tetamu Diraja & Kehormat</option>
            ` : `
                <option value="ALL">All Areas of Expertise</option>
                <option value="Governance">Governance & Public Policy</option>
                <option value="Islamic">Islamic Studies, Waqf & Finance</option>
                <option value="Tech">Technology, AI & Cybersecurity</option>
                <option value="Leadership">Leadership, Coaching & Culture</option>
                <option value="Dignitary">Royal & Distinguished Guests</option>
            `;
            domainSelect.value = prevDomain;
        }

        function getTrackBadge(track) {
            switch (track) {
                case 'Track A':
                    return '<span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-100 text-blue-800 border border-blue-200">TRACK A • Civil Service</span>';
                case 'Track B':
                    return '<span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-100 text-amber-900 border border-amber-300">TRACK B • Religious Service</span>';
                case 'Excursion':
                    return `<span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-teal-100 text-teal-800 border border-teal-200">${currentLang === 'ms' ? 'Lawatan & Kebudayaan' : 'Excursion & Culture'}</span>`;
                case 'Hospitality':
                    return `<span class="px-2.5 py-1 rounded-lg text-[11px] font-medium bg-slate-100 text-slate-600 border border-slate-200">${currentLang === 'ms' ? 'Jamuan / Ibadah' : 'Dining / Prayers'}</span>`;
                default:
                    return `<span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-royal-navy text-royal-amber">${currentLang === 'ms' ? 'Plenar / Teras' : 'Plenary / Core'}</span>`;
            }
        }

        function toggleSessionStatus(sessionId) {
            if (completedSessions.includes(sessionId)) {
                completedSessions = completedSessions.filter(id => id !== sessionId);
                showToast(currentLang === 'ms' ? 'Status sesi dikembalikan kepada Akan Datang.' : 'Session status reverted to Upcoming.');
            } else {
                completedSessions.push(sessionId);
                showToast(currentLang === 'ms' ? 'Sesi ditandakan sebagai Selesai.' : 'Session marked as Completed.');
            }
            saveState();
            renderSchedule();
        }

        function getFilteredSchedule() {
            const q = document.getElementById('scheduleSearch').value.toLowerCase().trim();
            const dFilter = document.getElementById('dateFilter').value;
            const tFilter = document.getElementById('trackFilter').value;
            const vFilter = document.getElementById('venueFilter').value;

            return scheduleData.filter(item => {
                const matchSearch = !q || 
                    item.title.toLowerCase().includes(q) || 
                    item.speaker.toLowerCase().includes(q) || 
                    item.venue.toLowerCase().includes(q) ||
                    (item.noteMs && item.noteMs.toLowerCase().includes(q)) ||
                    (item.noteEn && item.noteEn.toLowerCase().includes(q));
                const matchDate = dFilter === 'ALL' || item.date === dFilter;
                const matchTrack = tFilter === 'ALL' || item.track === tFilter;
                const matchVenue = vFilter === 'ALL' || item.venueGroup === vFilter;
                return matchSearch && matchDate && matchTrack && matchVenue;
            });
        }

        function markAllVisibleComplete() {
            const visible = getFilteredSchedule();
            let added = 0;
            visible.forEach(s => {
                if (!completedSessions.includes(s.id)) {
                    completedSessions.push(s.id);
                    added++;
                }
            });
            saveState();
            renderSchedule();
            showToast(currentLang === 'ms'
                ? `${added} sesi dalam paparan semasa telah ditandakan selesai.`
                : `${added} visible sessions marked as completed.`);
        }

        function resetFilters() {
            document.getElementById('scheduleSearch').value = '';
            document.getElementById('dateFilter').value = 'ALL';
            document.getElementById('trackFilter').value = 'ALL';
            document.getElementById('venueFilter').value = 'ALL';
            renderSchedule();
        }

        function renderSchedule() {
            const container = document.getElementById('scheduleContainer');
            const filtered = getFilteredSchedule();
            const dict = i18n[currentLang];

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="bg-white rounded-2xl p-10 text-center border border-slate-200">
                        <p class="text-slate-500 text-sm">${currentLang === 'ms' ? 'Tiada sesi ditemui yang sepadan dengan kriteria penapis anda.' : 'No sessions found matching your filter criteria.'}</p>
                        <button onclick="resetFilters()" class="mt-3 px-4 py-2 bg-royal-navy text-white text-xs font-semibold rounded-xl">${dict.resetFilterBtn}</button>
                    </div>`;
                return;
            }

            const groupedByDay = {};
            filtered.forEach(item => {
                const dayKey = currentLang === 'ms' ? item.dayLabelMs : item.dayLabelEn;
                const weekVal = currentLang === 'ms' ? item.weekMs : item.weekEn;
                if (!groupedByDay[dayKey]) {
                    groupedByDay[dayKey] = {
                        week: weekVal,
                        sessions: []
                    };
                }
                groupedByDay[dayKey].sessions.push(item);
            });

            let html = '';
            for (const [dayLabel, group] of Object.entries(groupedByDay)) {
                html += `
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                    <div class="bg-royal-navy px-5 py-3.5 flex flex-wrap items-center justify-between gap-2 border-b-2 border-royal-gold">
                        <div class="flex items-center gap-2.5">
                            <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-royal-amber text-royal-navy">${group.week}</span>
                            <h3 class="font-serif text-base sm:text-lg font-bold text-white">${dayLabel}</h3>
                        </div>
                        <span class="text-xs text-slate-300">${group.sessions.length} ${dict.sessionsScheduled}</span>
                    </div>
                    <div class="divide-y divide-slate-100">
                `;

                group.sessions.forEach(s => {
                    const isDone = completedSessions.includes(s.id);
                    const noteText = currentLang === 'ms' ? s.noteMs : s.noteEn;
                    const rowBg = isDone ? 'bg-emerald-50/40' : (s.track === 'Track A' ? 'bg-blue-50/20' : (s.track === 'Track B' ? 'bg-amber-50/20' : 'bg-white'));
                    
                    html += `
                        <div class="p-4 sm:p-5 ${rowBg} hover:bg-royal-ivory/70 transition-colors flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="flex flex-col sm:flex-row sm:items-start gap-3 sm:gap-5 flex-1">
                                <!-- Masa -->
                                <div class="sm:w-28 shrink-0">
                                    <span class="inline-block font-mono text-xs sm:text-sm font-bold text-royal-navy bg-royal-parchment px-2.5 py-1 rounded-lg border border-slate-200">
                                        ${s.time}
                                    </span>
                                </div>

                                <!-- Butiran Sesi -->
                                <div class="space-y-1.5 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        ${getTrackBadge(s.track)}
                                        <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-md">
                                            📍 ${s.venue}
                                        </span>
                                    </div>
                                    <h4 class="font-bold text-sm sm:text-base text-royal-navy ${isDone ? 'line-through text-slate-500' : ''}">
                                        ${s.title}
                                    </h4>
                                    <p class="text-xs sm:text-sm font-medium text-slate-700">
                                        👤 ${s.speaker} <span class="text-slate-400 font-normal text-xs">— ${s.role}</span>
                                    </p>
                                    ${noteText ? `
                                        <div class="mt-2 p-2.5 rounded-xl bg-amber-50 border border-amber-200/80 text-xs text-amber-900 flex items-start gap-2">
                                            <span class="font-bold shrink-0">${dict.notePrefix}</span>
                                            <span>${noteText}</span>
                                        </div>
                                    ` : ''}
                                </div>
                            </div>

                            <!-- Butang Tindakan Status -->
                            <div class="flex items-center justify-end gap-2 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                                <button onclick="toggleSessionStatus('${s.id}')" class="px-3.5 py-2 rounded-xl text-xs font-semibold transition-all flex items-center gap-1.5 ${
                                    isDone 
                                    ? 'bg-emerald-600 text-white shadow-sm hover:bg-emerald-700' 
                                    : 'bg-white text-slate-700 border border-slate-300 hover:border-royal-navy hover:text-royal-navy'
                                }">
                                    ${isDone ? dict.doneBtn : dict.markDoneBtn}
                                </button>
                            </div>
                        </div>
                    `;
                });

                html += `</div></div>`;
            }

            container.innerHTML = html;
        }

        // =========================================================================
        // 8. DIREKTORI PENCERAMAH & MODAL BIOGRAFI
        // =========================================================================
        function getInitials(name) {
            return name.replace(/(Tan Sri|Dato'|Dr|Prof|Professor|Ms|Mr|Maulana|HRH|KDYMM|YB|Seri Paduka Baginda|Her Majesty)/gi, '')
                       .trim()
                       .split(/\s+/)
                       .slice(0, 2)
                       .map(n => n[0])
                       .join('')
                       .toUpperCase();
        }

        function renderSpeakers() {
            const q = document.getElementById('speakerSearch').value.toLowerCase().trim();
            const domain = document.getElementById('speakerDomainFilter').value;
            const grid = document.getElementById('speakersGrid');
            const dict = i18n[currentLang];

            const filtered = speakersData.filter(sp => {
                const matchSearch = !q || 
                    sp.name.toLowerCase().includes(q) || 
                    sp.title.toLowerCase().includes(q) || 
                    sp.bio.toLowerCase().includes(q);
                const matchDomain = domain === 'ALL' || sp.domain === domain;
                return matchSearch && matchDomain;
            });

            if (filtered.length === 0) {
                grid.innerHTML = `<div class="col-span-full bg-white rounded-2xl p-8 text-center text-sm text-slate-500 border border-slate-200">${currentLang === 'ms' ? 'Tiada penceramah ditemui untuk carian ini.' : 'No speakers found matching this search.'}</div>`;
                return;
            }

            grid.innerHTML = filtered.map(sp => {
                const isRoyal = sp.domain === 'Dignitary';
                const dLabel = currentLang === 'ms' ? sp.domainLabelMs : sp.domainLabelEn;
                return `
                <div onclick="openSpeakerModal('${sp.id}')" class="cursor-pointer group bg-white rounded-2xl p-5 shadow-sm border ${isRoyal ? 'border-royal-gold/60 bg-gradient-to-b from-royal-lightGold/15 to-white' : 'border-slate-200/80'} hover:border-royal-gold hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-start gap-3.5">
                            <div class="w-12 h-12 rounded-xl ${isRoyal ? 'bg-royal-gold text-royal-navy' : 'bg-royal-navy text-royal-amber'} font-serif font-bold text-base flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                                ${getInitials(sp.name)}
                            </div>
                            <div class="min-w-0 flex-1">
                                <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider ${isRoyal ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-600'} mb-1">
                                    ${dLabel}
                                </span>
                                <h3 class="font-bold text-sm sm:text-base text-royal-navy group-hover:text-royal-gold transition-colors leading-snug">
                                    ${sp.name}
                                </h3>
                                <p class="text-xs text-slate-500 line-clamp-2 mt-0.5">${sp.title}</p>
                            </div>
                        </div>
                        <p class="text-xs text-slate-600 line-clamp-3 mt-3.5 leading-relaxed">
                            ${sp.bio}
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-royal-navy group-hover:text-royal-gold">
                        <span>${dict.readBioBtn}</span>
                        <span>→</span>
                    </div>
                </div>
                `;
            }).join('');
        }

        function openSpeakerModal(speakerId) {
            const sp = speakersData.find(s => s.id === speakerId);
            if (!sp) return;

            document.getElementById('modalAvatar').textContent = getInitials(sp.name);
            document.getElementById('modalRoleTag').textContent = currentLang === 'ms' ? sp.domainLabelMs : sp.domainLabelEn;
            document.getElementById('modalSpeakerName').textContent = sp.name;
            document.getElementById('modalSpeakerTitle').textContent = sp.title;
            document.getElementById('modalSpeakerBio').textContent = sp.bio;

            const cleanName = sp.name.replace(/\(.*?\)/g, '').trim();
            const lastNameToken = cleanName.split(' ').pop().toLowerCase();
            const relatedSessions = scheduleData.filter(s => 
                s.speaker.toLowerCase().includes(lastNameToken) && s.track !== 'Hospitality'
            );

            const sessionsContainer = document.getElementById('modalSpeakerSessions');
            if (relatedSessions.length > 0) {
                sessionsContainer.innerHTML = relatedSessions.map(rs => `
                    <div class="p-3 rounded-xl bg-royal-ivory border border-slate-200 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-1 font-bold text-royal-navy">
                            <span>${currentLang === 'ms' ? rs.dayLabelMs : rs.dayLabelEn} • ${rs.time}</span>
                            <span class="text-royal-gold">📍 ${rs.venue}</span>
                        </div>
                        <p class="text-slate-700 font-medium mt-1">${rs.title}</p>
                    </div>
                `).join('');
            } else {
                sessionsContainer.innerHTML = `<p class="text-xs text-slate-500 italic">${currentLang === 'ms' ? 'Sesi khas / protokol rasmi sepanjang program.' : 'Special session / official protocol during the programme.'}</p>`;
            }

            document.getElementById('speakerModal').classList.remove('hidden');
        }

        function closeSpeakerModal(event) {
            if (!event || event.target.id === 'speakerModal') {
                document.getElementById('speakerModal').classList.add('hidden');
            }
        }

        // =========================================================================
        // 9. PENGURUSAN SENARAI SEMAK LOGISTIK & TUGASAN
        // =========================================================================
        function renderChecklist() {
            const container = document.getElementById('checklistContainer');
            const dict = i18n[currentLang];
            container.innerHTML = checklistState.map((item, idx) => {
                const text = item.custom ? item.text : (currentLang === 'ms' ? item.textMs : item.textEn);
                const category = currentLang === 'ms' ? (item.categoryMs || item.category) : (item.categoryEn || item.category);
                const deadline = currentLang === 'ms' ? (item.deadlineMs || item.deadline) : (item.deadlineEn || item.deadline);

                return `
                <div class="p-3.5 rounded-xl border ${item.done ? 'bg-emerald-50/50 border-emerald-200' : 'bg-royal-ivory border-slate-200/80'} flex items-start justify-between gap-3 transition-all">
                    <label class="flex items-start gap-3 cursor-pointer flex-1">
                        <input type="checkbox" ${item.done ? 'checked' : ''} onchange="toggleChecklist(${idx})" class="mt-1 w-4 h-4 rounded text-royal-navy focus:ring-royal-gold cursor-pointer">
                        <div>
                            <span class="text-xs sm:text-sm font-medium ${item.done ? 'line-through text-slate-400' : 'text-slate-800'}">
                                ${text}
                            </span>
                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-white border border-slate-200 text-slate-600">${category}</span>
                                <span class="text-[11px] text-royal-gold font-semibold">${dict.targetDate}: ${deadline}</span>
                            </div>
                        </div>
                    </label>
                    ${item.custom ? `
                        <button onclick="deleteCustomTask(${idx})" class="text-xs text-red-500 hover:text-red-700 px-2 py-1" title="Padam">✕</button>
                    ` : ''}
                </div>
                `;
            }).join('');
            updateKPIs();
        }

        function toggleChecklist(index) {
            checklistState[index].done = !checklistState[index].done;
            saveState();
            renderChecklist();
            showToast(checklistState[index].done
                ? (currentLang === 'ms' ? 'Tugasan ditandakan selesai.' : 'Task marked as completed.')
                : (currentLang === 'ms' ? 'Status tugasan dikemas kini.' : 'Task status updated.'));
        }

        function addCustomTask(e) {
            e.preventDefault();
            const input = document.getElementById('newTaskInput');
            const val = input.value.trim();
            if (!val) return;
            checklistState.push({
                id: 'custom_' + Date.now(),
                text: val,
                categoryMs: 'Nota Penyelaras',
                categoryEn: 'Coordinator Note',
                deadlineMs: 'Semasa Program',
                deadlineEn: 'During Programme',
                done: false,
                custom: true
            });
            input.value = '';
            saveState();
            renderChecklist();
            showToast(currentLang === 'ms' ? 'Tugasan baharu berjaya ditambah.' : 'New task successfully added.');
        }

        function deleteCustomTask(index) {
            checklistState.splice(index, 1);
            saveState();
            renderChecklist();
            showToast(currentLang === 'ms' ? 'Tugasan dipadam.' : 'Task deleted.');
        }

        // =========================================================================
        // 10. INISIALISASI APLIKASI
        // =========================================================================
        window.addEventListener('DOMContentLoaded', () => {
            setLanguage(currentLang);
        });
    </script>
</body>
</html>
