<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PadiCare AI - Deteksi Penyakit Daun Padi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,800;9..144,900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Fraunces', serif; }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }
        .animate-float { animation: float 4s ease-in-out infinite; }

        @keyframes cloudScrollLeft {
            0% { transform: translate3d(0%, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        @keyframes cloudScrollRight {
            0% { transform: translate3d(-50%, 0, 0); }
            100% { transform: translate3d(0%, 0, 0); }
        }
        .cloud-tier-3 {
            animation: cloudScrollLeft 45s linear infinite;
            will-change: transform;
        }
        .cloud-tier-2 {
            animation: cloudScrollRight 34s linear infinite;
            will-change: transform;
        }
        .cloud-tier-1 {
            animation: cloudScrollLeft 26s linear infinite;
            will-change: transform;
        }
        
        @media (min-width: 1024px) {
            body, a, button, label, input {
                cursor: none !important;
            }
        }

        #cursor-canvas {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 9997;
        }

        #cursor-dot {
            position: fixed;
            top: 0;
            left: 0;
            width: 10px;
            height: 10px;
            margin-left: -5px;
            margin-top: -5px;
            background: #fbbf24; 
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            will-change: transform;
            box-shadow: 0 0 12px #fbbf24, 0 0 24px #10b981;
            transition: width 0.2s ease, height 0.2s ease, margin 0.2s ease, background 0.2s ease;
        }

        /* Cincin 3d */
        #cursor-ring-3d {
            position: fixed;
            top: 0;
            left: 0;
            width: 44px;
            height: 44px;
            margin-left: -22px;
            margin-top: -22px;
            border: 2px solid rgba(52, 211, 153, 0.9);
            border-top-color: #fbbf24;
            border-bottom-color: #fbbf24;
            border-radius: 50%;
            pointer-events: none;
            z-index: 9998;
            will-change: transform;
            transform-style: preserve-3d;
            box-shadow: 0 0 18px rgba(16, 185, 129, 0.35), inset 0 0 10px rgba(251, 191, 36, 0.25);
            transition: width 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                        height 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                        margin 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                        background 0.25s ease,
                        border-color 0.25s ease;
        }

        /* Efek saat kursor */
        body.cursor-hover #cursor-ring-3d {
            width: 66px;
            height: 66px;
            margin-left: -33px;
            margin-top: -33px;
            background: rgba(16, 185, 129, 0.14);
            border-color: #fbbf24;
        }

        body.cursor-hover #cursor-dot {
            width: 6px;
            height: 6px;
            margin-left: -3px;
            margin-top: -3px;
            background: #ffffff;
        }
    </style>
</head>
<body class="bg-emerald-950 text-slate-800 overflow-x-hidden">
    <canvas id="cursor-canvas" class="hidden lg:block"></canvas>
    <div id="cursor-dot" class="hidden lg:block"></div>
    <div id="cursor-ring-3d" class="hidden lg:block"></div>

    <!-- NAVBAR -->
    <header class="fixed top-5 left-0 right-0 z-50 px-6 sm:px-10 flex justify-between items-center">
        <!-- Logo -->
        <a href="{{ route('scan.index') }}#hero" class="flex items-center gap-2.5 bg-white/95 backdrop-blur-md px-4 py-2 rounded-full shadow-lg border border-emerald-100 w-fit">
            <img src="{{ asset('storage/logo.png') }}" alt="Logo PadiCareAI" class="w-6 h-6 object-contain">
            <span class="font-bold text-emerald-950 tracking-tight text-sm sm:text-base">PadiCare<span class="text-emerald-600">AI</span></span>
        </a>

        <!-- Pill Menu Kanan -->
        <nav class="bg-white/95 backdrop-blur-md px-2 py-1.5 rounded-full shadow-lg border border-emerald-100 flex items-center gap-1 sm:gap-2">
            <a href="#hero" class="px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-semibold bg-emerald-100 text-emerald-900 transition">
                Home
            </a>
            <a href="#tentang" class="hidden sm:inline-block px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-medium text-slate-600 hover:text-emerald-800 transition">
                Tentang AI
            </a>
            <a href="#penyakit" class="hidden md:inline-block px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-medium text-slate-600 hover:text-emerald-800 transition">
                Jenis Penyakit
            </a>
            <a href="#scanner" class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-semibold bg-slate-900 text-white hover:bg-emerald-800 transition flex items-center gap-1.5 shadow-sm">
                <span>✦</span> Scan Penyakit
            </a>
        </nav>
    </header>

    <!-- SECTION 1-->
    <section id="hero" class="relative min-h-screen flex flex-col items-center justify-center text-center px-4 pt-20 pb-28 bg-gradient-to-b from-emerald-600 via-teal-700 to-emerald-950 overflow-hidden">
        <!-- awan awan -->
        <div class="absolute top-0 left-0 right-0 h-36 sm:h-48 md:h-60 lg:h-64 pointer-events-none overflow-hidden select-none z-0">
            
            <div class="cloud-tier-3 flex w-[480%] sm:w-[320%] md:w-[240%] lg:w-[200%] h-full absolute top-0 left-0">
                <svg class="w-1/2 h-full text-emerald-200/20" viewBox="0 0 1440 240" preserveAspectRatio="none" fill="currentColor">
                    <path d="M0,0 L1440,0 L1440,138 C1365,180 1255,180 1185,138 C1095,185 955,185 865,134 C775,178 665,178 585,138 C495,184 355,184 265,134 C175,180 75,180 0,138 Z"/>
                </svg>
                <svg class="w-1/2 h-full text-emerald-200/20" viewBox="0 0 1440 240" preserveAspectRatio="none" fill="currentColor">
                    <path d="M0,0 L1440,0 L1440,138 C1365,180 1255,180 1185,138 C1095,185 955,185 865,134 C775,178 665,178 585,138 C495,184 355,184 265,134 C175,180 75,180 0,138 Z"/>
                </svg>
            </div>
            <div class="cloud-tier-2 flex w-[480%] sm:w-[320%] md:w-[240%] lg:w-[200%] h-full absolute top-0 left-0">
                <svg class="w-1/2 h-full text-emerald-100/35" viewBox="0 0 1440 240" preserveAspectRatio="none" fill="currentColor">
                    <path d="M0,0 L1440,0 L1440,93 C1355,135 1245,135 1175,93 C1085,140 945,140 855,89 C765,133 655,133 575,93 C485,139 345,139 255,89 C165,135 65,135 0,93 Z"/>
                </svg>
                <svg class="w-1/2 h-full text-emerald-100/35" viewBox="0 0 1440 240" preserveAspectRatio="none" fill="currentColor">
                    <path d="M0,0 L1440,0 L1440,93 C1355,135 1245,135 1175,93 C1085,140 945,140 855,89 C765,133 655,133 575,93 C485,139 345,139 255,89 C165,135 65,135 0,93 Z"/>
                </svg>
            </div>
            <div class="cloud-tier-1 flex w-[480%] sm:w-[320%] md:w-[240%] lg:w-[200%] h-full absolute top-0 left-0">
                <svg class="w-1/2 h-full text-emerald-100/80" viewBox="0 0 1440 240" preserveAspectRatio="none" fill="currentColor">
                    <path d="M0,0 L1440,0 L1440,48 C1360,88 1250,88 1180,48 C1090,95 950,95 860,44 C770,85 660,85 580,48 C490,92 350,92 260,44 C170,88 70,88 0,48 Z"/>
                </svg>
                <svg class="w-1/2 h-full text-emerald-100/80" viewBox="0 0 1440 240" preserveAspectRatio="none" fill="currentColor">
                    <path d="M0,0 L1440,0 L1440,48 C1360,88 1250,88 1180,48 C1090,95 950,95 860,44 C770,85 660,85 580,48 C490,92 350,92 260,44 C170,88 70,88 0,48 Z"/>
                </svg>
            </div>
        </div>

        <div class="absolute inset-0 pointer-events-none">
            <span class="absolute top-1/4 left-1/4 text-amber-200/60 text-xl">✦</span>
            <span class="absolute top-1/3 right-1/4 text-amber-200/50 text-2xl">✧</span>
            <span class="absolute bottom-1/3 left-1/5 text-emerald-200/40 text-lg">✦</span>
        </div>

        <div class="relative z-10 max-w-3xl mx-auto">
            <span class="inline-block bg-white/15 backdrop-blur-sm text-amber-200 border border-white/20 text-xs font-semibold px-4 py-1.5 rounded-full mb-5 tracking-wide uppercase">
                Sistem Identifikasi Cerdas Pertanian
            </span>

            <h1 class="font-display text-5xl sm:text-7xl md:text-8xl font-black text-white tracking-tight leading-none drop-shadow-md">
                PADICARE
                <span class="block text-amber-300 mt-2">AI 2026</span>
            </h1>

            <p class="mt-6 text-emerald-100 text-sm sm:text-base max-w-xl mx-auto leading-relaxed">
                Deteksi penyakit daun padi secara instan menggunakan arsitektur <strong>MobileNetV3</strong>, analisis visual <strong>Grad-CAM</strong>, serta rekomendasi pupuk dan senyawa aktif.
            </p>

            <!-- Ajakan Scroll -->
            <a href="#tentang" class="inline-flex flex-col items-center mt-10 text-white/90 hover:text-amber-300 transition group">
                <span class="text-xs sm:text-sm font-medium tracking-wider mb-2">scroll ke halaman utama!</span>
                <div class="w-24 h-px bg-white/40 group-hover:bg-amber-300 transition"></div>
                <svg class="w-5 h-5 mt-2 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </a>
        </div>

        <!--Hamster-->
        <div class="hidden lg:flex flex-col items-center absolute right-16 bottom-24 z-10 animate-float">
            <div class="w-32 h-32 bg-amber-300/20 backdrop-blur-md border-2 border-amber-200/40 rounded-full flex items-center justify-center shadow-2xl overflow-hidden">
                <img src="{{ asset('storage/hamster.png') }}" alt="Maskot Hamster" class="w-full h-full object-cover">
            </div>
            <span class="mt-2 bg-white/90 text-emerald-950 text-[11px] font-bold px-3 py-1 rounded-full shadow">
                Siap Cek Padi!
            </span>
        </div>

        <div class="absolute bottom-0 left-0 right-0 pointer-events-none">
            <svg viewBox="0 0 1440 160" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                <path d="M0 96C180 30 360 140 540 90C720 40 900 130 1080 85C1260 40 1380 95 1440 110V160H0V96Z" fill="#ECFDF5" fill-opacity="0.25"/>
                <path d="M0 120C240 60 480 150 720 110C960 70 1200 140 1440 100V160H0V120Z" fill="#F8FAFC"/>
            </svg>
        </div>
    </section>

    <!-- SECTION 2 -->
    <section id="tentang" class="bg-slate-50 py-20 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-14">
                <span class="text-emerald-600 font-bold text-xs uppercase tracking-widest">Tentang AI</span>
                <h2 class="font-display text-3xl sm:text-5xl font-black text-slate-900 mt-2">
                    APA ITU PADICARE AI?
                </h2>
                <p class="text-slate-600 text-sm sm:text-base max-w-2xl mx-auto mt-4 leading-relaxed">
                    Platform web berbasis kecerdasan buatan yang dirancang membantu petani dan peneliti mengenali penyakit tanaman padi secara cepat, akurat, dan transparan langsung dari browser tanpa perlu login.
                </p>
            </div>

            <!-- Fitur -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-700 rounded-2xl flex items-center justify-center text-2xl mb-4">⚡</div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">Model Ringan MobileNetV3</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Dilatih menggunakan dataset <em>Paddy Doctor</em> dengan augmentasi pencahayaan agar tetap stabil pada kondisi cahaya sawah yang berubah-ubah, serta mampu membedakan padi dari <strong>alang-alang dan gulma</strong>.
                    </p>
                </div>

                <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-amber-100 text-amber-700 rounded-2xl flex items-center justify-center text-2xl mb-4">🔍</div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">Visualisasi Grad-CAM</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Tidak sekadar menebak, sistem menampilkan peta panas (<em>heatmap</em>) pada bagian daun yang sakit sehingga keputusan model mudah dipahami secara visual.
                    </p>
                </div>

                <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-blue-100 text-blue-700 rounded-2xl flex items-center justify-center text-2xl mb-4">🧪</div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">Rekomendasi Pupuk & Obat</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Dilengkapi panduan penanganan praktis ala Plantix: rekomendasi bahan/senyawa aktif (fungisida/bakterisida) dan pengaturan dosis pupuk yang tepat.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3 -->
    <section id="penyakit" class="bg-white py-20 px-4 sm:px-6 border-t border-slate-200">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <span class="text-emerald-600 font-bold text-xs uppercase tracking-widest">Cakupan 10 Kelas Dataset</span>
                <h2 class="font-display text-3xl sm:text-4xl font-black text-slate-900 mt-1">Jenis Penyakit & Kondisi Daun Padi</h2>
                <p class="text-sm text-slate-600 mt-2">Seluruh 10 kelas kondisi tanaman padi yang dapat dikenali oleh model MobileNetV3 beserta ciri visual utamanya.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <!-- 1. bacterial_leaf_blight -->
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                    <span class="text-[11px] font-bold text-red-600 bg-red-100 px-2.5 py-1 rounded-md">Bakteri</span>
                    <h4 class="font-bold text-slate-900 text-sm mt-3 mb-1">Bacterial Leaf Blight</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Garis basah kekuningan dari tepi daun yang merambat dan mengering putih keabu-abuan.</p>
                </div>

                <!-- 2. bacterial_leaf_streak -->
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                    <span class="text-[11px] font-bold text-red-600 bg-red-100 px-2.5 py-1 rounded-md">Bakteri</span>
                    <h4 class="font-bold text-slate-900 text-sm mt-3 mb-1">Bacterial Leaf Streak</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Garis-garis sempit basah berwarna hijau gelap hingga kuning-oranye di antara tulang daun.</p>
                </div>

                <!-- 3. bacterial_panicle_blight -->
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                    <span class="text-[11px] font-bold text-red-600 bg-red-100 px-2.5 py-1 rounded-md">Bakteri</span>
                    <h4 class="font-bold text-slate-900 text-sm mt-3 mb-1">Bacterial Panicle Blight</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Perubahan warna cokelat keabu-abuan pada malai/gabah dan garis nekrotik pada daun bendera.</p>
                </div>

                <!-- 4. blast -->
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                    <span class="text-[11px] font-bold text-purple-700 bg-purple-100 px-2.5 py-1 rounded-md">Jamur</span>
                    <h4 class="font-bold text-slate-900 text-sm mt-3 mb-1">Blast (Blas Daun)</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Bercak berbentuk belah ketupat (<em>spindle-shaped</em>) dengan pusat abu-abu dan tepi cokelat.</p>
                </div>

                <!-- 5. brown_spot -->
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                    <span class="text-[11px] font-bold text-orange-700 bg-orange-100 px-2.5 py-1 rounded-md">Jamur</span>
                    <h4 class="font-bold text-slate-900 text-sm mt-3 mb-1">Brown Spot</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Bercak bulat hingga oval cokelat gelap merata dengan lingkaran kuning (halo) di tepinya.</p>
                </div>

                <!-- 6. dead_heart -->
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                    <span class="text-[11px] font-bold text-amber-800 bg-amber-100 px-2.5 py-1 rounded-md">Hama</span>
                    <h4 class="font-bold text-slate-900 text-sm mt-3 mb-1">Dead Heart (Sundep)</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Pucuk daun tengah menguning, layu, dan mengering akibat serangan penggerek batang.</p>
                </div>

                <!-- 7. downy_mildew -->
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                    <span class="text-[11px] font-bold text-indigo-700 bg-indigo-100 px-2.5 py-1 rounded-md">Oomycete</span>
                    <h4 class="font-bold text-slate-900 text-sm mt-3 mb-1">Downy Mildew</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Bercak klorotik memutih hingga kekuningan di sepanjang daun disertai daun terpilin.</p>
                </div>

                <!-- 8. hispa -->
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                    <span class="text-[11px] font-bold text-amber-800 bg-amber-100 px-2.5 py-1 rounded-md">Hama</span>
                    <h4 class="font-bold text-slate-900 text-sm mt-3 mb-1">Rice Hispa</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Goresan garis-garis putih memanjang sejajar tulang daun akibat jaringan hijau daun dikikis.</p>
                </div>

                <!-- 9. tungro -->
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                    <span class="text-[11px] font-bold text-rose-700 bg-rose-100 px-2.5 py-1 rounded-md">Virus</span>
                    <h4 class="font-bold text-slate-900 text-sm mt-3 mb-1">Penyakit Tungro</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Daun berubah kuning-oranye dari ujung ke pangkal disertai pertumbuhan tanaman kerdil.</p>
                </div>

                <!-- 10. normal -->
                <div class="bg-emerald-50/70 p-5 rounded-2xl border border-emerald-200">
                    <span class="text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-md">Sehat</span>
                    <h4 class="font-bold text-emerald-950 text-sm mt-3 mb-1">Normal (Daun Sehat)</h4>
                    <p class="text-xs text-emerald-800/80 leading-relaxed">Permukaan daun berwarna hijau segar merata tanpa bercak nekrotik, halo, maupun hawar.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: SCAN PENYAKIT (TERHUBUNG KE PadiController) -->
    <section id="scanner" class="bg-slate-50 py-20 px-4 sm:px-6 border-t border-slate-200">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-8">
                <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3.5 py-1 rounded-full">Scan Penyakit</span>
                <h2 class="font-display text-3xl sm:text-4xl font-black text-slate-900 mt-3">Unggah Foto Daun Padi</h2>
                <p class="text-sm text-slate-600 mt-2">Pilih atau ambil foto helai daun padi Anda untuk melihat hasil diagnosa dan Grad-CAM.</p>
            </div>

            <!-- Alert Error Validasi / Koneksi Server -->
            @if(session('error'))
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl text-sm text-center font-medium">
                    {{ session('error') }}
                </div>
            @endif
            @error('leaf_image')
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl text-sm text-center font-medium">
                    {{ $message }}
                </div>
            @enderror

            <!-- Form Upload ke PadiController -->
            <form action="{{ route('scan.predict') }}" method="POST" enctype="multipart/form-data" id="scanForm">
                @csrf

                <!-- Box Upload -->
                <div id="dropzone" class="bg-white rounded-3xl border-2 border-dashed border-emerald-400 p-8 text-center shadow-sm hover:bg-emerald-50/30 transition">
                    <input type="file" name="leaf_image" id="leaf_image" accept="image/*" class="hidden" required onchange="previewImage(event)">

                    <div id="placeholderContent">
                        <div class="w-16 h-16 bg-emerald-600 text-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-md">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base mb-1">Seret foto ke sini atau klik tombol di bawah</h3>
                        <p class="text-xs text-slate-500 mb-5">Mendukung format JPG, PNG, JPEG (Maks. 5MB)</p>
                        <button type="button" onclick="document.getElementById('leaf_image').click()" class="bg-emerald-600 text-white text-sm font-semibold px-6 py-3 rounded-xl hover:bg-emerald-700 transition shadow-sm">
                            Pilih Foto Daun
                        </button>
                    </div>

                    <!-- Preview Image -->
                    <div id="previewContainer" class="hidden">
                        <img id="imagePreview" src="#" alt="Preview" class="max-h-64 mx-auto rounded-2xl shadow-md mb-4 object-contain">
                        <button type="button" onclick="document.getElementById('leaf_image').click()" class="text-xs font-semibold text-emerald-700 underline">
                            Ganti Gambar Lain
                        </button>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="w-full mt-6 bg-slate-900 text-white font-semibold py-3.5 px-5 rounded-xl text-center text-sm hover:bg-emerald-800 transition shadow-sm flex items-center justify-center gap-2">
                    <span id="btnText">Analisis Penyakit Daun Sekarang &rarr;</span>
                </button>
            </form>
        </div>
    </section>

    <footer class="bg-emerald-950 text-emerald-200/80 py-8 px-4 text-center text-xs">
        <p class="font-semibold text-white mb-1">PadiCare AI • Klasifikasi Penyakit Daun Padi</p>
        <p>Departemen Sistem Komputer • Fakultas Ilmu Komputer • Universitas Sriwijaya (2026)</p>
    </footer>

    <script>
        function previewImage(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('imagePreview').src = e.target.result;
                    document.getElementById('placeholderContent').classList.add('hidden');
                    document.getElementById('previewContainer').classList.remove('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        document.getElementById('scanForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            btnText.innerHTML = 'Memproses Citra & Grad-CAM...';
        });

        // 3. Kursor 
        document.addEventListener("DOMContentLoaded", () => {
            const dot = document.getElementById("cursor-dot");
            const ring = document.getElementById("cursor-ring-3d");
            const canvas = document.getElementById("cursor-canvas");

            if (!dot || !ring || !canvas || window.innerWidth < 1024) return;

            const ctx = canvas.getContext("2d");
            let width = (canvas.width = window.innerWidth);
            let height = (canvas.height = window.innerHeight);

            window.addEventListener("resize", () => {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            });

            let mouseX = width / 2;
            let mouseY = height / 2;
            let dotX = mouseX;
            let dotY = mouseY;
            let ringX = mouseX;
            let ringY = mouseY;
            let currentTiltX = 0;
            let currentTiltY = 0;
            let angle = 0;

            const particles = [];
            const colors = ["#fbbf24", "#34d399", "#a7f3d0", "#fde047"];

            window.addEventListener("mousemove", (e) => {
                const dx = e.clientX - mouseX;
                const dy = e.clientY - mouseY;
                mouseX = e.clientX;
                mouseY = e.clientY;

                const speed = Math.hypot(dx, dy);
                if (speed > 3 && particles.length < 60) {
                    particles.push({
                        x: mouseX,
                        y: mouseY,
                        vx: (Math.random() - 0.5) * 1.8,
                        vy: (Math.random() - 0.5) * 1.8,
                        size: Math.random() * 3.5 + 1.5,
                        color: colors[Math.floor(Math.random() * colors.length)],
                        alpha: 1
                    });
                }
            }, { passive: true });

            function render() {
                dotX += (mouseX - dotX) * 0.45;
                dotY += (mouseY - dotY) * 0.45;

                const vx = mouseX - ringX;
                const vy = mouseY - ringY;
                ringX += vx * 0.18;
                ringY += vy * 0.18;

                const targetTiltX = Math.max(-45, Math.min(45, -vy * 1.3));
                const targetTiltY = Math.max(-45, Math.min(45, vx * 1.3));
                currentTiltX += (targetTiltX - currentTiltX) * 0.15;
                currentTiltY += (targetTiltY - currentTiltY) * 0.15;
                angle = (angle + 2.2) % 360;

                dot.style.transform = `translate3d(${dotX}px, ${dotY}px, 0)`;
                ring.style.transform = `translate3d(${ringX}px, ${ringY}px, 0) perspective(350px) rotateX(${currentTiltX}deg) rotateY(${currentTiltY}deg) rotateZ(${angle}deg)`;

                ctx.clearRect(0, 0, width, height);
                for (let i = particles.length - 1; i >= 0; i--) {
                    const p = particles[i];
                    p.x += p.vx;
                    p.y += p.vy;
                    p.alpha -= 0.025;
                    p.size *= 0.97;

                    if (p.alpha <= 0) {
                        particles.splice(i, 1);
                        continue;
                    }

                    ctx.save();
                    ctx.globalAlpha = p.alpha;
                    ctx.fillStyle = p.color;
                    ctx.shadowBlur = 8;
                    ctx.shadowColor = p.color;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                }

                requestAnimationFrame(render);
            }
            render();

            // Efek hover
            document.querySelectorAll("a, button, #dropzone, input[type='file']").forEach((el) => {
                el.addEventListener("mouseenter", () => document.body.classList.add("cursor-hover"));
                el.addEventListener("mouseleave", () => document.body.classList.remove("cursor-hover"));
            });

            // Efek
            document.querySelectorAll("#tentang .bg-white, #penyakit .bg-slate-50").forEach((card) => {
                card.style.willChange = "transform";
                card.addEventListener("mousemove", (e) => {
                    const rect = card.getBoundingClientRect();
                    const rotateX = (((e.clientY - rect.top) / rect.height) - 0.5) * -12;
                    const rotateY = (((e.clientX - rect.left) / rect.width) - 0.5) * 12;
                    card.style.transform = `perspective(800px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
                });
                card.addEventListener("mouseleave", () => {
                    card.style.transition = "transform 0.35s cubic-bezier(0.22, 1, 0.36, 1)";
                    card.style.transform = "perspective(800px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)";
                    setTimeout(() => { card.style.transition = ""; }, 350);
                });
            });
        });
    </script>
</body>
</html>