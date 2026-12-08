<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PadiController extends Controller
{
    public function index()
    {
        return view('scanner.index');
    }

    public function predict(Request $request)
    {
        $request->validate([
            'leaf_image' => 'required|file|mimes:jpeg,png,jpg|max:5120',
        ], [
            'leaf_image.required' => 'Silakan pilih foto daun padi terlebih dahulu.',
            'leaf_image.mimes'    => 'Format file harus JPG, PNG, atau JPEG.',
            'leaf_image.max'      => 'Ukuran gambar maksimal 5MB.',
        ]);

        try {
            $file = $request->file('leaf_image');
            $imageBytes = file_get_contents($file->getRealPath());
            $extension = strtolower($file->getClientOriginalExtension());
            $mime = ($extension === 'png') ? 'image/png' : 'image/jpeg';

            $originalBase64 = 'data:' . $mime . ';base64,' . base64_encode($imageBytes);

            // Default ke FastAPI lokal (Port 8001) jika FASTAPI_URL di .env tidak diatur
            $apiUrl = rtrim(env('FASTAPI_URL', 'http://127.0.0.1:8001'), '/');

            $response = Http::timeout(60)->attach(
                'file',
                $imageBytes,
                $file->getClientOriginalName()
            )->post($apiUrl . '/api/predict');

            if ($response->failed()) {
                return back()->with('error', 'Server AI gagal memproses gambar (' . $response->status() . '): ' . $response->body());
            }

            $data = $response->json() ?? [];

            // Ambil Peta Panas Grad-CAM dari FastAPI
            $gradcamBase64 = !empty($data['gradcam_base64'])
                ? 'data:image/jpeg;base64,' . $data['gradcam_base64']
                : $originalBase64;

            $klasifikasi = $data['hasil_klasifikasi'] ?? [];
            $evaluasi    = $data['evaluasi_standar_ilmiah'] ?? [];
            $kuantitatif  = $data['parameter_gejala_kuantitatif'] ?? [];
            $isWeed      = (bool) ($data['is_weed_or_unknown'] ?? false);

            // Daftar nama penyakit & patogen sesuai 10 kelas dataset Paddy Doctor
            $classMetadata = [
                'bacterial_leaf_blight'    => ['nama' => 'Bacterial Leaf Blight (Hawar Daun Bakteri)', 'patogen' => 'Xanthomonas oryzae pv. oryzae'],
                'bacterial_leaf_streak'    => ['nama' => 'Bacterial Leaf Streak (Garis Daun Bakteri)', 'patogen' => 'Xanthomonas oryzae pv. oryzicola'],
                'bacterial_panicle_blight' => ['nama' => 'Bacterial Panicle Blight (Hawar Malai Bakteri)', 'patogen' => 'Burkholderia glumae'],
                'blast'                    => ['nama' => 'Blast (Blas Daun)', 'patogen' => 'Pyricularia oryzae (Magnaporthe oryzae)'],
                'brown_spot'               => ['nama' => 'Brown Spot (Bercak Cokelat)', 'patogen' => 'Bipolaris oryzae'],
                'dead_heart'               => ['nama' => 'Dead Heart (Sundep / Penggerek Batang)', 'patogen' => 'Scirpophaga incertulas (Hama)'],
                'downy_mildew'             => ['nama' => 'Downy Mildew (Bulai)', 'patogen' => 'Sclerophthora macrospora'],
                'hispa'                    => ['nama' => 'Rice Hispa (Hama Hispa)', 'patogen' => 'Dicladispa armigera (Hama)'],
                'tungro'                   => ['nama' => 'Penyakit Tungro', 'patogen' => 'Rice Tungro Bacilliform & Spherical Virus'],
                'normal'                   => ['nama' => 'Normal (Daun Sehat)', 'patogen' => 'Tidak ada (Tanaman Sehat)'],
            ];

            // Ambil Top-3 prediksi murni dari respons FastAPI
            $rawTop = $data['top_predictions'] ?? $data['top_3'] ?? $data['top3'] ?? [];
            $topPredictions = [];

            if (is_array($rawTop) && count($rawTop) > 0) {
                foreach ($rawTop as $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $label = $item['kelas_prediksi'] ?? $item['label'] ?? $item['class'] ?? null;
                    if (!$label) {
                        continue;
                    }
                    $prob = (float) ($item['probabilitas_persen'] ?? $item['confidence_model_persen'] ?? $item['probability'] ?? $item['confidence'] ?? 0);
                    $meta = $classMetadata[$label] ?? null;

                    $topPredictions[] = [
                        'class_label'  => $label,
                        'display_name' => $item['nama_penyakit'] ?? ($meta['nama'] ?? ucwords(str_replace('_', ' ', $label))),
                        'patogen'      => $item['patogen'] ?? ($meta['patogen'] ?? '-'),
                        'probability'  => round($prob, 2),
                        'is_healthy'   => ($label === 'normal'),
                    ];
                }

                // Urutkan dari probabilitas tertinggi ke terendah dan ambil maksimal 3
                usort($topPredictions, fn ($a, $b) => $b['probability'] <=> $a['probability']);
                $topPredictions = array_slice($topPredictions, 0, 3);
            } elseif (!empty($klasifikasi['kelas_prediksi'])) {
                $primaryLabel = $klasifikasi['kelas_prediksi'];
                $meta = $classMetadata[$primaryLabel] ?? null;
                $topPredictions[] = [
                    'class_label'  => $primaryLabel,
                    'display_name' => $klasifikasi['nama_penyakit'] ?? ($meta['nama'] ?? ucwords(str_replace('_', ' ', $primaryLabel))),
                    'patogen'      => $klasifikasi['patogen'] ?? ($meta['patogen'] ?? '-'),
                    'probability'  => round((float) ($klasifikasi['confidence_model_persen'] ?? 0), 2),
                    'is_healthy'   => ($primaryLabel === 'normal'),
                ];
            }

            $primaryPrediction = $topPredictions[0] ?? [
                'class_label'  => $klasifikasi['kelas_prediksi'] ?? 'unknown',
                'display_name' => $klasifikasi['nama_penyakit'] ?? 'Tidak Diketahui',
                'patogen'      => $klasifikasi['patogen'] ?? '-',
                'probability'  => round((float) ($klasifikasi['confidence_model_persen'] ?? 0), 2),
                'is_healthy'   => (($klasifikasi['kelas_prediksi'] ?? '') === 'normal'),
            ];

            $topConfidence = (float) $primaryPrediction['probability'];
            $secondConfidence = isset($topPredictions[1]) ? (float) $topPredictions[1]['probability'] : 0.0;
            $apiLowConfidence = (bool) ($data['is_low_confidence'] ?? false);
            $isLowConfidence = !$isWeed && (
                $apiLowConfidence ||
                $topConfidence < 60.0 ||
                ($topConfidence < 75.0 && ($topConfidence - $secondConfidence) < 10.0)
            );

            // Indikator ke-3: Luas Terserang (%) & Jumlah Lesi dari FastAPI
            $affectedAreaPercent = round((float) ($kuantitatif['persentase_luas_lesi'] ?? 0), 2);
            $lesionCount         = (int) ($kuantitatif['jumlah_bercak_terdeteksi'] ?? 0);

            return view('scanner.result', [
                'class_label'           => $primaryPrediction['class_label'],
                'confidence'            => $topConfidence,
                'top_predictions'       => $topPredictions,
                'affected_area_percent' => $affectedAreaPercent,
                'lesion_count'          => $lesionCount,
                'is_low_confidence'     => $isLowConfidence,
                'is_weed'               => $isWeed,
                'original_image'        => $originalBase64,
                'gradcam_image'         => $gradcamBase64,
                'recommendation'        => [
                    'category'               => $primaryPrediction['is_healthy'] ? 'healthy' : 'disease',
                    'display_name'           => $primaryPrediction['display_name'],
                    'patogen'                => $primaryPrediction['patogen'],
                    'symptoms'               => $evaluasi['gejala_khas'] ?? $evaluasi['deskripsi_morfologi_literatur'] ?? '-',
                    'differential_diagnosis' => $evaluasi['penyebab_lain'] ?? $evaluasi['diagnosis_banding'] ?? $evaluasi['interpretasi_skala'] ?? null,
                    'fertilizer_advice'      => $data['rekomendasi_penanganan'] ?? 'Sesuaikan pemupukan N-P-K berimbang dan hindari nitrogen berlebih.',
                ],
                'quantitative'          => $kuantitatif,
                'ses_evaluation'        => $evaluasi,
            ]);

        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal terhubung ke Server AI (Port 8001): ' . $e->getMessage());
        }
    }
}