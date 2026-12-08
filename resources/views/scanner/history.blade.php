@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Riwayat Pemeriksaan</h1>
            <p class="text-xs text-slate-500">Daftar hasil identifikasi citra daun padi sebelumnya</p>
        </div>
        <a href="{{ route('scan.index') }}" class="bg-emerald-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl hover:bg-emerald-700 transition">
            + Scan Baru
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <!-- Card Dummy 1 -->
        <a href="{{ route('scan.result') }}" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition group">
            <div class="aspect-video bg-slate-100 overflow-hidden relative">
                <img src="https://placehold.co/400x250/16a34a/ffffff?text=Hawar+Daun+Bakteri" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                <span class="absolute top-2.5 right-2.5 bg-slate-900/75 text-white text-[11px] font-semibold px-2.5 py-1 rounded-lg">
                    96.8%
                </span>
            </div>
            <div class="p-4">
                <span class="text-[11px] text-slate-400">23 Nov 2026, 12:30</span>
                <h3 class="font-bold text-slate-900 text-base mt-0.5 truncate">Hawar Daun Bakteri</h3>
                <p class="text-xs text-emerald-600 font-medium mt-2">Lihat Grad-CAM & Rekomendasi &rarr;</p>
            </div>
        </a>

        <!-- Card Dummy 2 -->
        <a href="{{ route('scan.result') }}" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition group">
            <div class="aspect-video bg-slate-100 overflow-hidden relative">
                <img src="https://placehold.co/400x250/ea580c/ffffff?text=Penyakit+Tungro" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                <span class="absolute top-2.5 right-2.5 bg-slate-900/75 text-white text-[11px] font-semibold px-2.5 py-1 rounded-lg">
                    93.4%
                </span>
            </div>
            <div class="p-4">
                <span class="text-[11px] text-slate-400">22 Nov 2026, 16:15</span>
                <h3 class="font-bold text-slate-900 text-base mt-0.5 truncate">Penyakit Tungro</h3>
                <p class="text-xs text-emerald-600 font-medium mt-2">Lihat Grad-CAM & Rekomendasi &rarr;</p>
            </div>
        </a>

        <!-- Card Dummy 3 -->
        <a href="{{ route('scan.gulma') }}" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition group">
            <div class="aspect-video bg-slate-100 overflow-hidden relative">
                <img src="https://placehold.co/400x250/eab308/ffffff?text=Alang-alang+/+Gulma" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                <span class="absolute top-2.5 right-2.5 bg-amber-600 text-white text-[11px] font-semibold px-2.5 py-1 rounded-lg">
                    94.2%
                </span>
            </div>
            <div class="p-4">
                <span class="text-[11px] text-slate-400">21 Nov 2026, 09:40</span>
                <h3 class="font-bold text-slate-900 text-base mt-0.5 truncate">Alang-Alang / Gulma</h3>
                <p class="text-xs text-amber-600 font-medium mt-2">Objek Bukan Padi &rarr;</p>
            </div>
        </a>
    </div>
</div>
@endsection