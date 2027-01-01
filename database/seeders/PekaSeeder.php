<?php

namespace Database\Seeders;

use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PekaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Default Admin & Pengguna
        User::create([
            'name' => 'Dr. Ardi (Pakar)',
            'email' => 'admin@peka.id',
            'role' => 'admin',
            'avatar' => 'kiko',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Sarah',
            'email' => 'sarah@peka.id',
            'role' => 'user',
            'avatar' => 'mochi',
            'password' => Hash::make('password123'),
        ]);

        // 2. Master Gangguan (Frame of Discernment Θ = {P01, P02})
        Gangguan::insert([
            [
                'kode_gangguan' => 'P01',
                'nama_gangguan' => 'Gangguan Panik (Panic Attack)',
                'keterangan_klinis' => 'Serangan panik berulang & tak terduga (≥ 1 bulan)',
                'solusi' => 'Latih teknik pernapasan 4-7-8 saat serangan muncul, kurangi kafein, dan jadwalkan konsultasi dengan psikolog atau psikiater untuk Terapi Perilaku Kognitif (CBT).',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'kode_gangguan' => 'P02',
                'nama_gangguan' => 'Agorafobia',
                'keterangan_klinis' => 'Takut situasi sulit dihindari/ditinggalkan (≥ 6 bulan)',
                'solusi' => 'Lakukan pemaparan bertahap (graded exposure) mulai dari lingkungan yang terasa paling aman didampingi orang tepercaya, serta konsultasikan dengan profesional kesehatan jiwa.',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        // 3. Basis Pengetahuan Gejala & Aturan (G01 - G11 sesuai Excel)
        $basis = [
            ['G01', 'G5',  'R01', 'Mengalami serangan panik: detak jantung cepat, sesak napas, panas/berkeringat, gemetar, nyeri dada, kram perut, pusing, merasa ingin pingsan, atau takut mati', ['P01'], 0.60],
            ['G02', 'G6',  'R02', 'Serangan panik timbul tidak terduga dan berulang, memuncak dalam hitungan menit, selama sekurang-kurangnya 1 bulan', ['P01'], 0.80],
            ['G03', 'G7',  'R03', 'Takut kehilangan kontrol atau menjadi gila', ['P01'], 0.60],
            ['G04', 'G8',  'R04', 'Muncul perasaan bahwa diri sendiri dan lingkungan sekitar tidak nyata', ['P01'], 0.40],
            ['G05', 'G17', 'R05', 'Takut atau cemas berlebih dan menetap di situasi keramaian, transportasi umum, area terbuka, area tertutup, atau saat keluar rumah, sekurangnya 6 bulan', ['P02'], 0.80],
            ['G06', 'G18', 'R06', 'Menghindari situasi ramai karena merasa sulit melarikan diri, terperangkap, tidak berdaya, atau malu (sekurangnya 6 bulan)', ['P02'], 0.60],
            ['G07', 'G19', 'R07', 'Saat berada di situasi ramai, membutuhkan orang yang dikenal untuk bertahan atau bertahan dengan rasa takut yang intens', ['P02'], 0.60],
            ['G08', 'G20', 'R08', 'Selalu meminta ditemani setiap bepergian atau meninggalkan rumah', ['P02'], 0.40],
            ['G09', 'G21', 'R09', 'Takut bepergian atau keluar rumah sendirian', ['P02'], 0.50],
            ['G10', 'G4',  'R10', 'Kecemasan bukan berasal dari zat yang berefek fisiologis (obat-obatan) atau kondisi medis lain', ['P01', 'P02'], 0.40],
            ['G11', 'G22', 'R11', 'Rasa cemas, takut, gejala, atau penghindaran sangat mengganggu aktivitas sehari-hari, sosial, dan pekerjaan', ['P01', 'P02'], 0.80],
        ];

        foreach ($basis as $row) {
            $gejala = Gejala::create([
                'kode_gejala' => $row[0],
                'kode_sumber' => $row[1],
                'nama_gejala' => $row[3],
            ]);

            Aturan::create([
                'kode_aturan' => $row[2],
                'gejala_id' => $gejala->id,
                'hipotesis' => $row[4],
                'densitas_pakar' => $row[5],
            ]);
        }
    }
}