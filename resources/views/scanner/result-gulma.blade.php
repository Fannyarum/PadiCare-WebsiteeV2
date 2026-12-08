@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('scan.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-emerald-700 transition">
            &larr; Kembali ke Scanner
        </a>
    </div>

    <div class="bg-amber-50 border-2 border-amber-300 rounded-2xl p-6 sm:p-10 text-center">
        <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <span class="bg-amber-200 text-amber-900 text-xs font-bold px-3 py-1 rounded-full uppercase">Objek Bukan Tanaman Padi</span>
        <h2 class="text-2xl font-bold text-slate-900 mt-3 mb-2">Terdeteksi sebagai Alang-Alang / Gulma</h2>
        <p class="text-sm text-slate-600 max-w-lg mx-auto mb-6">
            Sistem mendeteksi objek pada foto ini sebagai gulma liar dengan tingkat keyakinan <strong>94.2%</strong>. Silakan arahkan kamera secara fokus pada helai daun padi.
        </p>
        <img src="https://placehold.co/400x260/eab308/ffffff?text=Contoh+Foto+Alang-Alang" class="max-h-56 mx-auto rounded-xl shadow-sm border border-amber-200 mb-6">
        <a href="{{ route('scan.index') }}" class="inline-block bg-slate-900 text-white text-sm font-semibold px-6 py-3 rounded-xl hover:bg-slate-800 transition">
            Ambil Ulang Foto Daun Padi
        </a>
    </div>
</div>
@endsection