<?php

namespace App\Services;

class TriageEngineService
{
    /**
     * Evaluasi data kuesioner triase (medical / psychological).
     */
    public function evaluate(string $category, array $payload): array
    {
        if ($category === 'psychological') {
            return $this->evaluatePsychological($payload);
        }

        return $this->evaluateMedical($payload);
    }

    /**
     * Kalkulasi Triase Psikologis (10 butir PHQ-9 & GAD-7).
     */
    protected function evaluatePsychological(array $payload): array
    {
        $answers = $payload['answers'] ?? $payload;
        $totalScore = 0;

        foreach ($answers as $key => $value) {
            if (str_starts_with((string) $key, 'PSY-')) {
                $totalScore += (int) $value;
            }
        }

        $psy10 = (int) ($answers['PSY-10'] ?? 0);
        $isRedFlag = $psy10 >= 1;
        $blockSession = $psy10 >= 2;

        // Tentukan tingkat keparahan & distribusi probabilitas prediksi
        if ($totalScore <= 5) {
            $severity = 'normal';
            $probabilities = [
                'Kondisi Psikologis Stabil' => 65,
                'Kelelahan Harian Ringan' => 25,
                'Risiko Distres Klinis' => 10,
            ];
        } elseif ($totalScore <= 12) {
            $severity = 'mild';
            $probabilities = [
                'Stres Akademik / Pekerjaan' => 52,
                'Kecemasan Ringan' => 33,
                'Gejala Depresif Awal' => 15,
            ];
        } elseif ($totalScore <= 20) {
            $severity = 'moderate';
            $probabilities = [
                'Gangguan Kecemasan Sedang' => 46,
                'Burnout Emosional' => 34,
                'Episode Depresif Sedang' => 20,
            ];
        } else {
            $severity = 'severe';
            $probabilities = [
                'Episode Depresif Berat' => 54,
                'Gangguan Kecemasan Menyeluruh' => 31,
                'Risiko Krisis Psikologis' => 15,
            ];
        }

        // Override status prioritas jika PSY-10 terdeteksi
        if ($isRedFlag) {
            $severity = 'CRITICAL_ALERT';
        }

        return [
            'raw_answers' => $answers,
            'total_score' => $totalScore,
            'severity_level' => $severity,
            'probability_json' => $probabilities,
            'is_red_flag' => $isRedFlag,
            'block_session' => $blockSession,
        ];
    }

    /**
     * Kalkulasi Triase Medis Umum.
     */
    protected function evaluateMedical(array $payload): array
    {
        $redFlags = $payload['red_flags'] ?? [];
        $hasRedFlag = is_array($redFlags) && count($redFlags) > 0;

        $keluhanUtama = $payload['keluhan_utama'] ?? 'Lainnya';
        $durasiSkor = (int) ($payload['durasi_skor'] ?? 1);
        $skalaNyeri = (int) ($payload['skala_nyeri'] ?? 1);
        $suhu = isset($payload['suhu']) && $payload['suhu'] !== '' ? (float) $payload['suhu'] : null;
        $adaKomorbid = (int) ($payload['ada_komorbid'] ?? 0) === 1;

        $totalScore = $durasiSkor
            + $skalaNyeri
            + ($suhu !== null && $suhu >= 38.5 ? 3 : 0)
            + ($adaKomorbid ? 2 : 0);

        if ($hasRedFlag) {
            $severity = 'EMERGENCY';
        } elseif ($totalScore <= 6) {
            $severity = 'low';
        } elseif ($totalScore <= 11) {
            $severity = 'moderate';
        } else {
            $severity = 'high';
        }

        $probabilities = match ($keluhanUtama) {
            'Demam' => [
                'Infeksi Virus Akut / Influenza' => 58,
                'ISPA' => 27,
                'Observasi Demam Berdarah (DBD)' => 15,
            ],
            'Batuk & Pilek' => [
                'ISPA / Faringitis Akut' => 70,
                'Rinitis Alergi' => 20,
                'Bronkitis Akut' => 10,
            ],
            'Nyeri Lambung & Mual' => [
                'Dispepsia / Gastritis Akut' => 75,
                'GERD' => 18,
                'Gastroenteritis Ringan' => 7,
            ],
            'Sakit Kepala' => [
                'Tension-Type Headache' => 64,
                'Migrain Akut' => 26,
                'Kelelahan / Dehidrasi' => 10,
            ],
            'Alergi & Ruam Kulit' => [
                'Dermatitis Kontak / Alergi' => 78,
                'Urtikaria Akut' => 15,
                'Infeksi Kulit Sekunder' => 7,
            ],
            default => [
                'Sindrom Kelelahan / Akut Non-Spesifik' => 60,
                'Infeksi Ringan' => 25,
                'Perlu Evaluasi Fisik' => 15,
            ],
        };

        $structuredAnswers = [
            'Keluhan Utama' => $keluhanUtama,
            'Deskripsi Gejala' => $payload['deskripsi_keluhan'] ?? '-',
            'Durasi Skor' => $durasiSkor . ' poin',
            'Skala Nyeri (1-10)' => $skalaNyeri,
            'Suhu Tubuh' => $suhu ? $suhu . ' °C' : 'Tidak diukur',
            'Riwayat Alergi' => $payload['alergi'] ?: 'Tidak ada',
            'Penyakit Bawaan/Kronis' => $adaKomorbid ? 'Ya, ada' : 'Tidak ada',
            'Gejala Darurat (Red Flags)' => $hasRedFlag ? implode(', ', $redFlags) : 'Tidak ada',
        ];

        return [
            'raw_answers' => $structuredAnswers,
            'total_score' => $totalScore,
            'severity_level' => $severity,
            'probability_json' => $probabilities,
            'is_red_flag' => $hasRedFlag,
            'block_session' => $hasRedFlag,
        ];
    }
}