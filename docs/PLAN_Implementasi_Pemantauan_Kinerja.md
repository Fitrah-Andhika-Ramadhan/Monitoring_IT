# Rencana Implementasi (PLAN)
**Judul:** IT Work Hub RC3ID — Ruang Kerja Harian Staf IT sekaligus Pengelolaan Tujuan Jabatan
**Versi:** 1.0 (Draf)
**Tanggal:** 11 Desember 2026
**Dokumen pendamping:** PRD_Sistem_Pemantauan_Kinerja_IT_RC3ID.md; Analisis Jabatan Staf IT – Programmer Web RC3ID (HR, Des 2026).

---

## 1. Tujuan Rencana

Membangun **RC3ID IT Work Hub**: satu sistem yang dipakai Staf IT untuk bekerja setiap hari (tiket, rilis, deploy, uptime, keamanan, backup, dokumentasi), dan yang sekaligus menghasilkan bukti bahwa tujuan jabatan tercapai — KPI, data ABK, IDP, dan pengesahan dokumen. Sistem adalah alat kerja staf lebih dulu; laporan HR/atasan adalah tampilan turunan otomatis. Rencana mencakup 3 fase: validasi & dasar (Bulan 1–3), operasionalisasi (Bulan 4–12), dan keputusan jabatan (Bulan 12).

---

## 2. Prinsip Pengelolaan

1. **Alat kerja dulu, laporan kemudian.** Sistem harus menghemat waktu staf IT sejak minggu pertama (satu inbox, checklist rilis, alert uptime, pengingat backup); KPI dihitung dari pekerjaan yang terjadi, bukan dari form tambahan.
2. **Zero double entry.** Tutup tiket / tag rilis / jalankan restore = sekaligus mengisi metrik. Tidak ada form HR yang meminta staf mengetik ulang.
3. **Baseline dulu, target kemudian.** Target angka final KPI ditetapkan setelah 3 bulan data (sesuai catatan analisis jabatan).
4. **Bukti, bukan kesan.** Setiap klaim memiliki artefak: ID tiket, tag rilis, file unggahan bukti.
5. **Gate akses.** Hak akses server bertambah hanya setelah tahap IDP lulus — tidak ada pengecualian lisan.
6. **Ritme tetap dan ringan.** Mingguan 15 menit, bulanan 30 menit, triwulanan uji restore + tinjauan keamanan, tahunan keputusan.
7. **Satu sumber kebenaran.** Semua pekerjaan dan datanya tinggal di satu tempat; alat lama yang tersebar (folder tiket, logbook, laporan harian) dimigrasi dan diarsipkan read-only.

---

## 3. Fase 1 — Validasi Dokumen & Baseline (Bulan 1–3)

| # | Aktivitas | PIC | Tenggat | Definisi Selesai |
|---|---|---|---|---|
| 1.1 | Konfirmasi atasan langsung, status kepegawaian, grade | HR | Minggu 1–2 | Tercatat resmi di identitas jabatan |
| 1.2 | Konfirmasi pengelola server RC3ID (internal / DSTI / vendor cloud) | HR + Koord IT | Minggu 2 | Terjawab; batas Tugas No. 9 dikoreksi bila perlu |
| 1.3 | Wawancara pemegang jabatan & atasan 30–45 menit | HR | Minggu 2–3 | Uraian tugas dan porsi waktu dikoreksi |
| 1.4 | Pasang alat kerja harian staf (MVP Opsi A PRD): papan tiket + form pelaporan internal + inbox "Hari ini" | HR + pemegang jabatan | Minggu 3 | Staf memakai papan sebagai satu-satunya tempat pekerjaan |
| 1.4a | Migrasi data dari alat lama (folder Ticketing System RC3ID, Laporan_Bug, Laporan Harian/Daily Activity, LOGBOOK KEGIATAN, PING WEBMASTER) ke sistem baru; arsipkan alat lama read-only | Pemegang jabatan | Minggu 4 | Tidak ada tiket/log aktif di luar sistem |
| 1.5 | Pasang uptime monitoring aplikasi web utama | Pemegang jabatan | Minggu 3 | Monitor aktif; notifikasi ke atasan & staf |
| 1.6 | Aktifkan pencatatan otomatis: rilis dari tag Git, tiket masuk dari form/email, register kerentanan | Pemegang jabatan | Minggu 3 | Semua tiket/rilis/kerentanan baru tercatat sejak tanggal tersebut tanpa input manual |
| 1.6a | Aktifkan draf log kerja otomatis dari tiket/rilis/alert; staf cukup koreksi durasi & kategori (tugas 1–9) | Pemegang jabatan | Minggu 4 | ≥ 4 minggu data kategori-durasi lengkap untuk ABK |
| 1.7 | Bangun MVP dashboard turunan (Sheets + Looker Studio, Opsi A PRD) | HR + pemegang jabatan | Minggu 4 | Dashboard menampilkan 7 KPI dari data kerja staf, mode baseline |
| 1.8 | Susun IDP 12 bulan detail (pola 70-20-10, mentor, jadwal tahap) | HR + atasan + staf | Minggu 4 | Dokumen IDP ditandatangani ketiga pihak |
| 1.9 | Uji pemulihan backup pertama | Pemegang jabatan | Bulan 3 | Hasil tercatat (sukses/gagal + perbaikan) |
| 1.10 | Tetapkan target final KPI dari baseline | HR + atasan | Akhir Bulan 3 | Target final menggantikan "usulan" di dokumen jabatan |
| 1.11 | Pengesahan dokumen (Manager SDM, Kepala RC3ID) & arsip Drive SDM | HR | Akhir Bulan 3 | Status "DRAF" dihapus; arsip tertaut |

**Gerbang Fase 1:** baseline KPI ≥ 3 bulan tersedia, IDP aktif, dokumen jabatan tersahkan.

---

## 4. Fase 2 — Operasionalisasi & Pemantauan Rutin (Bulan 4–12)

### 4.1 Ritme pemantauan

| Ritme | Kegiatan | Peserta | Durasi |
|---|---|---|---|
| Harian | Bekerja dari sistem (papan tiket, checklist rilis, alert); koreksi draf log kerja otomatis | Pemegang jabatan | Tanpa waktu tambahan di luar pekerjaan |
| Mingguan | Cek KPI minggu berjalan; sepakati prioritas minggu depan; isi aksi untuk KPI merah | Staf + atasan | 15 menit |
| Bulanan | Review dashboard 7 KPI; tinjau register kerentanan & rilis; catat pembelajaran | Staf + atasan (+HR) | 30 menit |
| Triwulanan | Uji pemulihan backup; tinjauan keamanan & log akses produksi; laporan ringkas ke Manager SDM | Staf + atasan + HR | 1–2 jam |
| Per tahap IDP | Verifikasi bukti kompetensi; buka gate hak akses bila lulus | Atasan (+mentor) | 1 jam |

### 4.2 Target pemantauan selama Fase 2 (finalisasi dari baseline)

| KPI | Ukuran | Target usulan | Frekuensi cek |
|---|---|---|---|
| Uptime | Ketersediaan bulanan aplikasi utama | ≥ 99% | Otomatis + review bulanan |
| Tiket | Selesai sesuai tenggat disepakati | ≥ 90% | Mingguan |
| Rilis tepat waktu | Fitur prioritas sesuai jadwal | ≥ 85% | Bulanan |
| Keamanan | Umur kerentanan kritis/tinggi | ≤ 7 hari | Insidental + bulanan |
| Kualitas rilis | Rilis perlu rollback/hotfix | ≤ 10% rilis | Bulanan |
| Backup | Uji pemulihan berhasil | 1x per triwulan | Triwulanan |
| Dokumentasi | Sistem utama terdokumentasi terkini | 100% | Per rilis |

### 4.3 Milestone IDP (jalur server)

| Tahap | Periode | Bukti yang diverifikasi | Gate hak akses |
|---|---|---|---|
| 1. Fondasi | Bulan 1–3 | Server staging berjalan + dokumentasi | Staging penuh |
| 2. Operasional | Bulan 4–6 | Uji pemulihan backup + runbook insiden | Deploy & pemantauan produksi web |
| 3. Keamanan | Bulan 7–9 | Checklist hardening lulus tinjauan | Konfigurasi server web produksi |
| 4. Lanjutan | Bulan 10–12 | Sertifikat / proyek otomasi CI-CD berjalan | Evaluasi peran baru |

Aturan: hak admin penuh tidak diberikan sebelum Tahap 3 lulus; magang singkat dengan DSTI UNPAD dijadwalkan pada Tahap 2 bila memungkinkan; bila RC3ID membiayai sertifikasi mahal, ikatan dinas tertulis dibuat sebelum pendaftaran.

### 4.4 Evaluasi 3 bulanan staf baru (bila berlaku)

Gunakan ekspor data KPI ke form FR-HR-1.3 pada akhir Bulan 3, 6, 9, dan 12. Data yang diekspor: realisasi 7 KPI, ringkasan tiket/rilis, status IDP, catatan insiden.

---

## 5. Fase 3 — Keputusan Bulan ke-12

| # | Aktivitas | PIC | Keluaran |
|---|---|---|---|
| 5.1 | Susun laporan tahunan: realisasi KPI, ABK dari log kerja 12 bulan, status IDP | HR + atasan | Laporan 12 bulan |
| 5.2 | Analisis beban server aktual (jam/bulan dari log kategori Tugas No. 9 dan bukti IDP) | HR | Data ABK |
| 5.3 | Rapat keputusan: pilih Opsi 1 (tetap + kompetensi DevOps), Opsi 2 (perluasan Web & Infrastructure Engineer), atau Opsi 3 (SysAdmin terpisah + rekrut pengganti bila perlu) | Kepala RC3ID + Manager SDM + atasan | Notulis keputusan tertulis |
| 5.4 | Bila Opsi 2/3: revisi analisis jabatan, evaluasi grade, adendum kontrak/PKWT, mulai siklus Fase 1 untuk jabatan baru | HR | Dokumen jabatan baru tersahkan |

---

## 6. RACI Ringkas

| Aktivitas | Pemegang jabatan | Atasan langsung | HR | Manager SDM/Kepala |
|---|---|---|---|---|
| Log kerja & bukti IDP | R | I | I | — |
| Verifikasi bukti & gate akses | C | A | I | — |
| Dashboard KPI & data | R | C | A | I |
| Target final KPI | C | A | R | I |
| Pengesahan dokumen | — | C | R | A |
| Keputusan opsi bulan-12 | C | C | R | A |

R = mengerjakan, A = menyetujui, C = dikonsultasikan, I = diinformasikan.

---

## 7. Risiko Rencana & Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Asumsi jabatan keliru (atasan/grade/server) | Dokumen dan KPI salah sasaran | Selesaikan item 1.1–1.2 di minggu pertama; koreksi dokumen sebelum pengesahan |
| Baseline tidak terkumpul penuh | Target KPI final menggantung | Tenggat eksplisit akhir Bulan 3; HR menagih pada review bulanan |
| Ritme review diabaikan saat sibuk | Pemantauan mati | Review mingguan hanya 15 menit; agenda KPI merah otomatis masuk tiket di papan kerja staf |
| Staf berhenti memakai sistem karena terasa alat pengawasan | Laporan KPI kehilangan sumber data | Nilai harian harus nyata (inbox tunggal, checklist rilis, alert uptime, pengingat backup); zero double entry; HR hanya membaca tampilan turunan |
| Stagnasi IDP | Jalur server menggantung; akses tidak naik secara aman | Peringatan otomatis saat tahap lewat 3 bulan; mentor ditetapkan di IDP |
| Kompensasi kerja di luar jam/on-call tidak jelas | Sengketa sesuai PP 35/2021 | Tetapkan kebijakan on-call tertulis sebelum insiden pertama (masukkan ke checklist Fase 1 bila relevan) |
| Sistem monitoring sendiri terlalu berat | Beban tambahan tanpa nilai | Tetap di Opsi A (Sheets) hingga volume membuktikan kebutuhan modul web |

---

## 8. Indikator Keberhasilan Rencana Ini Sendiri

1. Dokumen jabatan berstatus tersahkan ≤ akhir Bulan 3.
2. Baseline 4 minggu log kerja + 3 bulan KPI tersedia penuh.
3. Tidak ada KPI merah yang bertahan > 2 review bulanan tanpa aksi tercatat.
4. Empat tahap IDP selesai dengan bukti dan gate sesuai jadwal 12 bulan.
5. Keputusan Opsi 1/2/3 terdokumentasi tertulis pada Bulan ke-12.
