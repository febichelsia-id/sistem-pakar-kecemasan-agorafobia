<?php

namespace App\Services;

use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;
use Exception;

class DempsterShaferService
{
    /**
     * Menghitung kombinasi bukti menggunakan metode Dempster-Shafer (Aturan R01 - R16)
     *
     * @param array $gejalaIds Array ID gejala yang dipilih pengguna
     * @return array Hasil lengkap perhitungan, matriks langkah, dan keputusan akhir
     * @throws Exception
     */
    public function hitung(array $gejalaIds): array
    {
        // Ambil semua gangguan pembentuk Semesta Pembicaraan (Θ)
        $gangguans = Gangguan::orderBy('kode_gangguan')->get();
        $semestaCodes = $gangguans->pluck('kode_gangguan')->sort()->values()->toArray();
        $keyTheta = implode(',', $semestaCodes);

        // Ambil gejala & aturan terkait sesuai urutan kode gejala
        $gejalas = Gejala::whereIn('id', $gejalaIds)->orderBy('kode_gejala')->get();
        $evidences = [];

        foreach ($gejalas as $gejala) {
            $aturan = Aturan::where('gejala_id', $gejala->id)->first();
            if ($aturan) {
                $evidences[] = [
                    'gejala' => $gejala,
                    'aturan' => $aturan,
                ];
            }
        }

        // Aturan R12: Minimal 2 gejala valid yang memiliki aturan
        if (count($evidences) < 2) {
            throw new Exception('Aturan R12: Pilih minimal 2 gejala yang memiliki basis aturan pakar.');
        }

        $mCurrent = [];
        $langkahLog = [];

        foreach ($evidences as $idx => $item) {
            $gejala = $item['gejala'];
            $aturan = $item['aturan'];

            $hipSorted = $aturan->hipotesis ?? [];
            sort($hipSorted);
            $keyHip = implode(',', $hipSorted);
            $mVal = (float) $aturan->densitas_pakar;

            // Bentuk mass function evidence baru (Aturan R13)
            $mEvidence = [];
            if ($keyHip === $keyTheta) {
                $mEvidence[$keyTheta] = 1.0;
            } else {
                $mEvidence[$keyHip] = $mVal;
                $mEvidence[$keyTheta] = round(1 - $mVal, 6);
            }

            // Evidence pertama langsung menjadi m1
            if ($idx === 0) {
                $mCurrent = $mEvidence;
                $langkahLog[] = [
                    'step'            => 1,
                    'kode_gejala'     => $gejala->kode_gejala,
                    'nama_gejala'     => $gejala->nama_gejala,
                    'kode_aturan'     => $aturan->kode_aturan,
                    'densitas_pakar'  => $mVal,
                    'hipotesis_label' => $this->formatHipotesisLabel($hipSorted, $semestaCodes),
                    'konflik_k'       => 0,
                    'pembagi'         => 1,
                    'distribusi'      => $mCurrent,
                ];
                continue;
            }

            // Kombinasi Dempster-Shafer: mCurrent ⊕ mEvidence
            $tempComb = [];
            $konflikK = 0.0;

            foreach ($mCurrent as $setA => $valA) {
                $arrA = explode(',', $setA);

                foreach ($mEvidence as $setB => $valB) {
                    $arrB = explode(',', $setB);
                    $irisan = array_values(array_intersect($arrA, $arrB));
                    sort($irisan);

                    $prod = $valA * $valB;

                    if (count($irisan) === 0) {
                        // Irisan kosong (∅) masuk ke konflik k (Aturan R14)
                        $konflikK += $prod;
                    } else {
                        $keyIrisan = implode(',', $irisan);
                        $tempComb[$keyIrisan] = ($tempComb[$keyIrisan] ?? 0) + $prod;
                    }
                }
            }

            $pembagi = 1 - $konflikK;
            $mNext = [];

            foreach ($tempComb as $key => $val) {
                $mNext[$key] = $pembagi > 0 ? round($val / $pembagi, 6) : 0;
            }

            $mCurrent = $mNext;
            $langkahLog[] = [
                'step'            => $idx + 1,
                'kode_gejala'     => $gejala->kode_gejala,
                'nama_gejala'     => $gejala->nama_gejala,
                'kode_aturan'     => $aturan->kode_aturan,
                'densitas_pakar'  => $mVal,
                'hipotesis_label' => $this->formatHipotesisLabel($hipSorted, $semestaCodes),
                'konflik_k'       => round($konflikK, 6),
                'pembagi'         => round($pembagi, 6),
                'distribusi'      => $mCurrent,
            ];
        }

        // Evaluasi Keputusan Akhir (Aturan R15 & R16: hanya hipotesis tunggal, bukan Semesta Θ)
        $spesifik = [];
        foreach ($gangguans as $g) {
            $val = $mCurrent[$g->kode_gangguan] ?? 0;
            $spesifik[] = [
                'kode'       => $g->kode_gangguan,
                'nama'       => $g->nama_gangguan,
                'keterangan' => $g->keterangan_klinis,
                'solusi'     => $g->solusi,
                'nilai'      => $val,
                'persen'     => round($val * 100, 2),
            ];
        }

        usort($spesifik, fn($a, $b) => $b['nilai'] <=> $a['nilai']);

        $tertinggi = $spesifik[0]['nilai'] ?? 0;
        $pemenang = array_values(array_filter($spesifik, fn($s) => $s['nilai'] === $tertinggi && $tertinggi > 0));

        $status = 'Konklusif';
        $utama = null;

        if (count($pemenang) === 1) {
            $utama = $pemenang[0];
        } else {
            $status = 'Tidak Konklusif / Seri (Aturan R16)';
        }

        $nilaiTheta = $mCurrent[$keyTheta] ?? 0;

        return [
            'status'           => $status,
            'utama'            => $utama,
            'semua_hipotesis'  => $spesifik,
            'nilai_theta'      => $nilaiTheta,
            'persen_theta'     => round($nilaiTheta * 100, 2),
            'distribusi_akhir' => $mCurrent,
            'langkah'          => $langkahLog,
        ];
    }

    private function formatHipotesisLabel(array $hipArr, array $semestaCodes): string
    {
        if (count($hipArr) === count($semestaCodes)) {
            return 'Semesta Θ {' . implode(', ', $hipArr) . '}';
        }
        return '{' . implode(', ', $hipArr) . '}';
    }
}