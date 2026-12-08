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

        @media (min-width: 1024px) {
            body, a, button {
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
            transition: width 0.2s, height 0.2s, margin 0.2s, background 0.2s;
        }

        #cursor-ring-3d {
            position: fixed;
            top: 0;
            left: 0;
            width: 42px;
            height: 42px;
            margin-left: -21px;
            margin-top: -21px;
            border: 2px solid rgba(52, 211, 153, 0.85);
            border-top-color: #fbbf24;
            border-bottom-color: #fbbf24;
            border-radius: 50%;
            pointer-events: none;
            z-index: 9998;
            will-change: transform;
            transform-style: preserve-3d;
            box-shadow: 0 0 18px rgba(16, 185, 129, 0.35), inset 0 0 10px rgba(251, 191, 36, 0.25);
            transition: width 0.25s ease, height 0.25s ease, margin 0.25s ease, border-color 0.25s ease, background 0.25s ease;
        }

        body.cursor-hover #cursor-ring-3d {
            width: 64px;
            height: 64px;
            margin-left: -32px;
            margin-top: -32px;
            background: rgba(16, 185, 129, 0.15);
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
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col overflow-x-hidden">

    <canvas id="cursor-canvas" class="hidden lg:block"></canvas>
    <div id="cursor-dot" class="hidden lg:block"></div>
    <div id="cursor-ring-3d" class="hidden lg:block"></div>

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo Pil Identik dengan index.blade.php -->
                <a href="{{ route('scan.index') }}" class="flex items-center gap-2.5 bg-white/95 backdrop-blur-md px-4 py-2 rounded-full shadow-md border border-emerald-100 hover:shadow-lg transition">
                    <img src="{{ asset('storage/logo.png') }}" alt="Logo PadiCareAI" class="w-6 h-6 object-contain">
                    <span class="font-bold text-emerald-950 tracking-tight text-sm sm:text-base">PadiCare<span class="text-emerald-600">AI</span></span>
                </a>

                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('scan.index') }}#hero" class="text-xs sm:text-sm font-medium text-slate-600 hover:text-emerald-700 px-3 py-2 rounded-lg transition">Home</a>
                    <a href="{{ route('scan.index') }}#tentang" class="hidden sm:inline-block text-xs sm:text-sm font-medium text-slate-600 hover:text-emerald-700 px-3 py-2 rounded-lg transition">Tentang AI</a>
                    <a href="{{ route('scan.index') }}#penyakit" class="hidden md:inline-block text-xs sm:text-sm font-medium text-slate-600 hover:text-emerald-700 px-3 py-2 rounded-lg transition">Jenis Penyakit</a>
                    <a href="{{ route('scan.index') }}#scanner" class="text-xs sm:text-sm font-semibold text-white bg-emerald-600 px-3.5 py-2 rounded-lg hover:bg-emerald-700 transition">Scan Penyakit</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-5 mt-12">
        <div class="max-w-5xl mx-auto px-4 text-center text-xs text-slate-500">
            Sistem Klasifikasi Penyakit Daun Padi &bull; Tugas Mata Kuliah Pengenalan Pola (Sistem Komputer UNSRI)
        </div>
    </footer>

    <script>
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

            let mouseX = width / 2, mouseY = height / 2;
            let dotX = mouseX, dotY = mouseY, ringX = mouseX, ringY = mouseY;
            let currentTiltX = 0, currentTiltY = 0, angle = 0;
            const particles = [];
            const colors = ["#fbbf24", "#34d399", "#a7f3d0", "#fde047"];

            window.addEventListener("mousemove", (e) => {
                const dx = e.clientX - mouseX;
                const dy = e.clientY - mouseY;
                mouseX = e.clientX;
                mouseY = e.clientY;
                if (Math.hypot(dx, dy) > 3 && particles.length < 60) {
                    particles.push({
                        x: mouseX, y: mouseY,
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
                const vx = mouseX - ringX, vy = mouseY - ringY;
                ringX += vx * 0.18;
                ringY += vy * 0.18;
                currentTiltX += (Math.max(-45, Math.min(45, -vy * 1.3)) - currentTiltX) * 0.15;
                currentTiltY += (Math.max(-45, Math.min(45, vx * 1.3)) - currentTiltY) * 0.15;
                angle = (angle + 2.2) % 360;

                dot.style.transform = `translate3d(${dotX}px, ${dotY}px, 0)`;
                ring.style.transform = `translate3d(${ringX}px, ${ringY}px, 0) perspective(350px) rotateX(${currentTiltX}deg) rotateY(${currentTiltY}deg) rotateZ(${angle}deg)`;

                ctx.clearRect(0, 0, width, height);
                for (let i = particles.length - 1; i >= 0; i--) {
                    const p = particles[i];
                    p.x += p.vx; p.y += p.vy; p.alpha -= 0.025; p.size *= 0.97;
                    if (p.alpha <= 0) { particles.splice(i, 1); continue; }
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

            document.querySelectorAll("a, button").forEach((el) => {
                el.addEventListener("mouseenter", () => document.body.classList.add("cursor-hover"));
                el.addEventListener("mouseleave", () => document.body.classList.remove("cursor-hover"));
            });
        });
    </script>

    @stack('scripts')
</body>
</html>