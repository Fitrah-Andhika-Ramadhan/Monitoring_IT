<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IdpStage;
use App\Models\IdpEvidence;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan bersih sebelum seed
        IdpEvidence::truncate();
        IdpStage::truncate();

        $stages = [
            [
                'stage_number'     => 1,
                'label'            => 'Fondasi',
                'period'           => 'Bulan 1–3',
                'status'           => 'active',   // ← tahap pertama langsung active
                'activities'       => ['Linux dasar, web server, DNS', 'SSL & kursus online', 'Setup staging environment'],
                'gate_description' => 'Staging penuh',
                'gate_open'        => false,
                'evidences'        => [
                    'Staging server berjalan + dokumentasi arsitektur',
                    'Verifikasi hasil staging (screenshot atau video)',
                ],
            ],
            [
                'stage_number'     => 2,
                'label'            => 'Operasional',
                'period'           => 'Bulan 4–6',
                'status'           => 'locked',
                'activities'       => ['Backup & pemulihan data', 'Monitoring uptime & log', 'Magang singkat DSTI UNPAD (opsional)'],
                'gate_description' => 'Deploy & monitor produksi web',
                'gate_open'        => false,
                'evidences'        => [
                    'Uji pemulihan backup lulus',
                    'Runbook insiden — panduan penanganan gangguan',
                ],
            ],
            [
                'stage_number'     => 3,
                'label'            => 'Keamanan',
                'period'           => 'Bulan 7–9',
                'status'           => 'locked',
                'activities'       => ['Hardening server & firewall', 'Manajemen akses & Docker', 'Checklist keamanan produksi'],
                'gate_description' => 'Konfigurasi server web produksi',
                'gate_open'        => false,
                'evidences'        => [
                    'Checklist hardening lulus tinjauan',
                    'Dokumentasi konfigurasi firewall & akses',
                ],
            ],
            [
                'stage_number'     => 4,
                'label'            => 'Lanjutan',
                'period'           => 'Bulan 10–12',
                'status'           => 'locked',
                'activities'       => ['Cloud & otomasi CI/CD', 'Sertifikasi (bila anggaran ada)', 'Proyek otomasi berjalan'],
                'gate_description' => 'Evaluasi peran baru (Bulan 12)',
                'gate_open'        => false,
                'evidences'        => [
                    'Sertifikat atau proyek CI/CD aktif berjalan',
                    'Laporan evaluasi peran pasca-12 bulan',
                ],
            ],
        ];

        foreach ($stages as $s) {
            $evidences = $s['evidences'];
            unset($s['evidences']);

            $stage = IdpStage::create($s);

            foreach ($evidences as $title) {
                IdpEvidence::create([
                    'idp_stage_id' => $stage->id,
                    'title'        => $title,
                    'status'       => 'missing',
                ]);
            }
        }
    }
}
