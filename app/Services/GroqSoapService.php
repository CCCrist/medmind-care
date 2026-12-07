<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqSoapService
{
    /**
     * Hasilkan ringkasan klinis format SOAP (maksimal 150 kata) via Groq API,
     * dengan fallback deterministik aman jika API key kosong atau koneksi gagal.
     */
    public function generateSoap(
        string $category,
        array $rawAnswers,
        int $totalScore,
        string $severityLevel,
        array $probabilities
    ): string {
        $apiKey = env('GROQ_API_KEY');

        if (!empty($apiKey)) {
            try {
                $domainLabel = $category === 'psychological'
                    ? 'psikolog klinis (skrining PHQ-9 & GAD-7)'
                    : 'dokter umum (anamnesis triase medis)';

                $prompt = sprintf(
                    "Anda adalah asisten klinis untuk %s. Susun ringkasan triase pra-konseling dalam format SOAP (S:, O:, A:, P:) berbahasa Indonesia yang ringkas, profesional, dan maksimal 130 kata berdasarkan data berikut:\n- Skor Total: %d\n- Tingkat Urgensi: %s\n- Distribusi Probabilitas: %s\n- Jawaban Pasien: %s",
                    $domainLabel,
                    $totalScore,
                    $severityLevel,
                    json_encode($probabilities, JSON_UNESCAPED_UNICODE),
                    json_encode($rawAnswers, JSON_UNESCAPED_UNICODE)
                );

                $response = Http::withToken($apiKey)
                    ->timeout(12)
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model' => 'llama-3.3-70b-versatile',
                        'messages' => [
                            [
                                'role' => 'system',
                                'content' => 'Hasilkan hanya ringkasan klinis format S: O: A: P: tanpa pembuka atau penutup tambahan.',
                            ],
                            [
                                'role' => 'user',
                                'content' => $prompt,
                            ],
                        ],
                        'temperature' => 0.3,
                        'max_tokens' => 300,
                    ]);

                if ($response->successful()) {
                    $content = trim((string) data_get($response->json(), 'choices.0.message.content'));
                    if ($content !== '') {
                        return $content;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('GroqSoapService fallback triggered: ' . $e->getMessage());
            }
        }

        return $this->buildFallbackSoap($category, $rawAnswers, $totalScore, $severityLevel, $probabilities);
    }

    /**
     * Fallback deterministik terstruktur agar proses triase tidak pernah gagal.
     */
    protected function buildFallbackSoap(
        string $category,
        array $rawAnswers,
        int $totalScore,
        string $severityLevel,
        array $probabilities
    ): string {
        arsort($probabilities);
        $topCondition = array_key_first($probabilities) ?? 'Evaluasi Lanjutan';
        $topPercent = $probabilities[$topCondition] ?? 0;

        if ($category === 'psychological') {
            return "S: Pasien menyelesaikan skrining emosional 10 butir (adaptasi PHQ-9 & GAD-7).\n"
                . "O: Skor total triase = {$totalScore}/30 dengan klasifikasi tingkat urgensi '{$severityLevel}'.\n"
                . "A: Indikasi klinis tertinggi mengarah pada {$topCondition} (probabilitas {$topPercent}%).\n"
                . "P: Lakukan eksplorasi klinis mendalam melalui sesi konseling, validasi faktor pemicu, dan susun rencana intervensi psikologis.";
        }

        $keluhan = $rawAnswers['Keluhan Utama'] ?? 'Keluhan fisik akut';
        $deskripsi = $rawAnswers['Deskripsi Gejala'] ?? '-';
        $nyeri = $rawAnswers['Skala Nyeri (1-10)'] ?? '-';
        $suhu = $rawAnswers['Suhu Tubuh'] ?? 'Tidak diukur';

        return "S: Pasien mengeluhkan {$keluhan} ({$deskripsi}).\n"
            . "O: Skor triase medis = {$totalScore} (urgensi '{$severityLevel}'), skala nyeri {$nyeri}/10, suhu tubuh: {$suhu}.\n"
            . "A: Diagnosis banding utama mengarah pada {$topCondition} (probabilitas {$topPercent}%).\n"
            . "P: Lakukan anamnesis terarah pada sesi telekonsultasi, edukasi tanda bahaya, serta berikan terapi simtomatik atau rujukan bila diperlukan.";
    }
}