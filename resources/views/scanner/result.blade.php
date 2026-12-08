@extends('layouts.app')

@section('content')
@php
    $is_weed = $is_weed ?? false;
    $is_low_confidence = $is_low_confidence ?? false;
    $class_label = $class_label ?? 'blast';
    $confidence = $confidence ?? 93.9;
    $top_predictions = $top_predictions ?? [
        [
            'class_label'  => $class_label,
            'display_name' => $recommendation['display_name'] ?? 'Blast (Blas Daun)',
            'patogen'      => $recommendation['patogen'] ?? 'Pyricularia oryzae',
            'probability'  => $confidence,
            'is_healthy'   => ($class_label === 'normal'),
        ],
    ];
    $original_image = $original_image ?? 'https://placehold.co/400x400/16a34a/ffffff?text=Foto+Daun+Asli';
    $gradcam_image = $gradcam_image ?? 'https://placehold.co/400x400/dc2626/fde047?text=Heatmap+Grad-CAM';
    $recommendation = $recommendation ?? [
        'category'               => 'disease',
        'display_name'           => 'Blast (Blas Daun)',
        'patogen'                => '-',
        'fertilizer_advice'      => 'Sesuaikan pemupukan N-P-K berimbang dan hindari nitrogen berlebih.',
        'symptoms'               => '-',
        'differential_diagnosis' => null,
    ];
    $quantitative = $quantitative ?? [];
    $ses_evaluation = $ses_evaluation ?? [];

    // Bar 1: Dugaan Utama
    $primary_pred = $top_predictions[0] ?? [
        'class_label'  => $class_label,
        'display_name' => $recommendation['display_name'] ?? 'Tidak Diketahui',
        'probability'  => $confidence,
        'is_healthy'   => ($class_label === 'normal'),
    ];
    $primary_prob = (float) ($primary_pred['probability'] ?? $confidence);

    // Bar 2: Kemungkinan Lain (Peringkat 2 & 3 dari output model)
    $other_predictions = array_slice($top_predictions, 1, 2);
    $second_prob = isset($other_predictions[0]) ? (float) ($other_predictions[0]['probability'] ?? 0) : 0.0;
    $other_prob_text = collect($other_predictions)
        ->map(fn ($item) => ($item['display_name'] ?? '-') . ' (' . number_format((float) ($item['probability'] ?? 0), 1) . '%)')
        ->implode(', ');

    // Bar 3: Luas Terserang & Jumlah Lesi
    $affected_area = (float) ($quantitative['persentase_luas_lesi'] ?? $quantitative['luas_terserang_persen'] ?? 0);
    $lesion_count  = (int) ($quantitative['jumlah_bercak_terdeteksi'] ?? $quantitative['jumlah_lesi'] ?? 0);

    // Card Bawah: Hanya Gejala Khas & Penyebab Lain
    $characteristic_symptoms = $ses_evaluation['gejala_khas']
        ?? $ses_evaluation['deskripsi_morfologi_literatur']
        ?? $recommendation['symptoms']
        ?? null;
    $other_causes = $ses_evaluation['penyebab_lain']
        ?? $ses_evaluation['diagnosis_banding']
        ?? $recommendation['differential_diagnosis']
        ?? null;
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
    <!-- KONDISI 1: JIKA TERDETEKSI GULMA / ALANG-ALANG / BUKAN PADI -->
    @if($is_weed || ($recommendation['category'] ?? '') === 'weed')
        <div class="bg-amber-50 border-2 border-amber-300 rounded-3xl p-6 sm:p-10 text-center shadow-sm">
            <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <span class="bg-amber-200 text-amber-900 text-xs font-bold px-3.5 py-1 rounded-full uppercase">Objek Bukan Tanaman Padi</span>
            <h1 class="font-display text-2xl sm:text-3xl font-black text-slate-900 mt-3 mb-2">
                {{ $recommendation['display_name'] }}
            </h1>
            <p class="text-sm text-slate-600 max-w-lg mx-auto mb-6 leading-relaxed">
                Sistem mendeteksi citra ini berada di luar ambang keyakinan daun padi (keyakinan tertinggi hanya <strong>{{ $confidence }}%</strong>). Kemungkinan objek adalah alang-alang, gulma liar, atau foto kurang fokus.
            </p>
            <img src="{{ $original_image }}" alt="Citra Diunggah" class="max-h-60 mx-auto rounded-2xl shadow-md border border-amber-200 mb-6 object-contain">
            <div>
                <a href="{{ route('scan.index') }}#scanner" class="inline-block bg-slate-900 text-white text-sm font-semibold px-6 py-3 rounded-xl hover:bg-emerald-800 transition">
                    Ambil Ulang Foto Daun Padi
                </a>
            </div>
        </div>

    <!-- KONDISI 2 & 3: DAUN PADI TERDETEKSI (SAKIT ATAU SEHAT) -->
    @else
        @if($is_low_confidence)
            <div class="mb-6 bg-amber-50 border border-amber-300 rounded-3xl p-5 sm:p-6 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 bg-amber-100 text-amber-700 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm sm:text-base font-bold text-amber-950">Hasil Analisis Belum Cukup Meyakinkan</h2>
                        <p class="text-xs sm:text-sm text-amber-900/90 mt-1 leading-relaxed">
                            Probabilitas model relatif rendah atau selisih antar kemungkinan berdekatan (probabilitas tertinggi <strong>{{ number_format($confidence, 2) }}%</strong>). Silakan unggah foto daun padi yang lebih jelas dan fokus.
                        </p>
                    </div>
                </div>
                <a href="{{ route('scan.index') }}#scanner" class="shrink-0 bg-amber-900 text-white text-xs font-semibold px-4 py-2.5 rounded-xl hover:bg-amber-800 transition">
                    Unggah Foto Lebih Jelas
                </a>
            </div>
        @endif

        <!-- Kartu Utama Diagnosis -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8 mb-6">
            <!-- Header Judul Penyakit -->
            <div class="border-b border-slate-100 pb-5">
                @if($is_low_confidence)
                    <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3.5 py-1 rounded-full">⚠ Prediksi Tidak Meyakinkan (Perlu Verifikasi)</span>
                @elseif(($recommendation['category'] ?? '') === 'healthy')
                    <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3.5 py-1 rounded-full">✓ Kondisi Optimal (Sehat)</span>
                @else
                    <span class="bg-red-100 text-red-700 text-xs font-bold px-3.5 py-1 rounded-full">⚠ Hasil Identifikasi Penyakit</span>
                @endif

                <h1 class="font-display text-2xl sm:text-3xl font-black text-slate-900 mt-2.5">
                    @if($is_low_confidence)
                        Kemungkinan Terdekat: {{ $recommendation['display_name'] }}
                    @else
                        {{ $recommendation['display_name'] }}
                    @endif
                </h1>
                <p class="text-xs text-slate-500 mt-1.5">
                    Label Kelas: <code class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded font-mono">{{ $class_label }}</code>
                    @if(!empty($recommendation['patogen']) && $recommendation['patogen'] !== '-')
                        <span class="mx-1.5">•</span> Patogen: <em class="text-slate-700">{{ $recommendation['patogen'] }}</em>
                    @endif
                </p>
            </div>

            <!-- 3 BAR INDIKATOR PERSENTASE -->
            <div class="mt-6 border-b border-slate-100 pb-6 space-y-3">
                <!-- BAR 1: Dugaan Utama -->
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/40 p-4">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold bg-emerald-700 text-white">1</span>
                            <span class="font-bold text-sm text-slate-900">
                                Dugaan Utama: {{ $primary_pred['display_name'] }}
                            </span>
                        </div>
                        <span class="text-sm font-extrabold text-emerald-700">
                            {{ number_format($primary_prob, 1) }}%
                        </span>
                    </div>
                    <div class="w-full bg-emerald-100 rounded-full h-2.5 overflow-hidden">
                        <div data-width="{{ $primary_prob }}" class="confidence-bar-item {{ $is_low_confidence ? 'bg-amber-500' : 'bg-emerald-600' }} h-2.5 rounded-full transition-all duration-700 w-0"></div>
                    </div>
                </div>

                <!-- BAR 2: Kemungkinan Lain -->
                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold bg-slate-700 text-white shrink-0">2</span>
                            <span class="font-bold text-sm text-slate-800 truncate">
                                Kemungkinan: {{ !empty($other_prob_text) ? $other_prob_text : 'Menunggu pembaruan API Top-3' }}
                            </span>
                        </div>
                        <span class="text-sm font-extrabold text-slate-700 shrink-0">
                            {{ number_format($second_prob, 1) }}%
                        </span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2.5 overflow-hidden">
                        <div data-width="{{ $second_prob }}" class="confidence-bar-item bg-slate-500 h-2.5 rounded-full transition-all duration-700 w-0"></div>
                    </div>
                </div>

                <!-- BAR 3: Luas Terserang & Jumlah Lesi -->
                <div class="rounded-2xl border border-rose-200 bg-rose-50/40 p-4">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold bg-rose-600 text-white">3</span>
                            <span class="font-bold text-sm text-slate-900">
                                Luas Terserang: {{ number_format($affected_area, 1) }}% dari luas daun <span class="text-slate-400 mx-1">|</span> Jumlah lesi: {{ $lesion_count }}
                            </span>
                        </div>
                        <span class="text-sm font-extrabold text-rose-700">
                            {{ number_format($affected_area, 1) }}%
                        </span>
                    </div>
                    <div class="w-full bg-rose-100 rounded-full h-2.5 overflow-hidden">
                        <div data-width="{{ $affected_area }}" class="confidence-bar-item bg-rose-600 h-2.5 rounded-full transition-all duration-700 w-0"></div>
                    </div>
                </div>
            </div>

            <!-- CARD BAWAH: HANYA GEJALA KHAS & PENYEBAB LAIN -->
            <div class="mt-6 border-b border-slate-100 pb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-emerald-50/50 border border-emerald-200/80 p-4">
                        <div class="flex items-center gap-2 text-xs font-bold text-emerald-800 uppercase tracking-wider mb-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            Gejala Khas
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                            {{ !empty($characteristic_symptoms) && $characteristic_symptoms !== '-' ? $characteristic_symptoms : 'Tidak ada gejala bercak patogen terdeteksi pada helai daun.' }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-amber-50/50 border border-amber-200/80 p-4">
                        <div class="flex items-center gap-2 text-xs font-bold text-amber-800 uppercase tracking-wider mb-1.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            Penyebab Lain
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                            {{ !empty($other_causes) && $other_causes !== '-' ? $other_causes : 'Periksa kondisi nutrisi tanah, kelembapan sawah, atau goresan fisik daun sebagai pembanding.' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Perbandingan Visual: Citra Asli vs Heatmap Grad-CAM -->
            <div class="mt-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-slate-800">Analisis Visual Area Perhatian Model (Grad-CAM)</h3>
                    <span class="text-[11px] bg-amber-100 text-amber-900 font-semibold px-2.5 py-0.5 rounded-full">Explainable AI</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="bg-slate-50 rounded-2xl p-3.5 border border-slate-200">
                        <div class="aspect-square bg-slate-200 rounded-xl overflow-hidden mb-3">
                            <img src="{{ $original_image }}" alt="Citra Daun Asli" class="w-full h-full object-cover">
                        </div>
                        <p class="text-xs font-bold text-center text-slate-800">1. Citra Daun Padi Asli</p>
                        <p class="text-[11px] text-center text-slate-500 mt-0.5">Gambar masukan dari pengguna</p>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-3.5 border border-slate-200">
                        <div class="aspect-square bg-slate-200 rounded-xl overflow-hidden mb-3">
                            <img src="{{ $gradcam_image }}" alt="Visualisasi Grad-CAM" class="w-full h-full object-cover">
                        </div>
                        <p class="text-xs font-bold text-center text-slate-800">2. Peta Panas Grad-CAM</p>
                        <p class="text-[11px] text-center text-slate-500 mt-0.5">Area merah/kuning adalah fokus utama deteksi MobileNetV3</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu Rekomendasi Penanganan -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="flex border-b border-slate-200 bg-slate-50/80 overflow-x-auto">
                <button type="button" id="tab-pupuk" class="px-6 py-4 text-sm font-bold text-emerald-700 border-b-2 border-emerald-600 whitespace-nowrap">
                    🌱 Rekomendasi Pupuk
                </button>
            </div>

            <div id="content-pupuk" class="p-6 sm:p-8">
                <div class="flex items-start gap-4">
                    <div class="bg-emerald-100 text-emerald-700 p-3 rounded-2xl shrink-0 text-xl">🌱</div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-base mb-2">Pengaturan Dosis & Jenis Pupuk</h4>
                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $recommendation['fertilizer_advice'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const bars = document.querySelectorAll(".confidence-bar-item");
        bars.forEach((bar) => {
            setTimeout(() => {
                bar.style.width = Math.min(100, Math.max(0, parseFloat(bar.getAttribute("data-width") || "0"))) + "%";
            }, 100);
        });
    });
</script>
@endpush