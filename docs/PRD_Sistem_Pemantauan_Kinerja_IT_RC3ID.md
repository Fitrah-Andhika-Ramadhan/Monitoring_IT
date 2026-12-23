# Product Requirements Document (PRD)
**Produk:** RC3ID IT Work Hub — Ruang Kerja Harian & Pelaporan Staf IT RC3ID
**Versi:** 2.0 (Draf untuk direview HR dan atasan langsung)
**Tanggal:** 22 Desember 2026
**Referensi Dokumen:** Analisis Jabatan Staf IT – Programmer Web RC3ID (HR, Des 2026); Form FR-HR-1.3; UU 27/2022 (PDP); PP 35/2021.

---

## 1. Visi Produk & Objektif

**Visi Produk:**
Satu aplikasi tempat Staf IT RC3ID **bekerja setiap hari** — mengelola tiket, rilis, deploy, uptime, kerentanan, backup, dan dokumentasi dari satu tempat. Laporan kinerja (KPI, ABK, IDP, FR-HR-1.3) dihasilkan **otomatis sebagai efek samping** dari pekerjaan yang tercatat, bukan lewat pengawasan atau input tambahan.

**Prinsip posisi produk:**
1. **Pengguna utama adalah Staf IT sendiri.** Nilai utama sistem adalah mempercepat pekerjaannya: satu inbox untuk semua permintaan, checklist rilis, status uptime, antrean kerentanan, pengingat backup.
2. **Zero double entry.** Satu aksi kerja (tutup tiket, tag rilis, jalankan deploy) otomatis mengisi semua metrik. Tidak ada form HR terpisah yang harus diisi staf.
3. **HR membaca, tidak menambah beban.** HR dan atasan melihat tampilan turunan; mereka tidak meminta staf mencatat sesuatu yang sudah terekam.
4. **Transparan, bukan pengawasan.** Staf melihat data yang sama dengan atasan; angka dipakai untuk pembelajaran dan keputusan, bukan mikro-manajemen.

**Objektif Produk:**
1. Menjadi satu-satunya tempat staf IT mengelola pekerjaan harian: tiket bug/permintaan, sprint fitur (termasuk Career RC3ID/ATS), rilis & deploy, monitoring uptime, register kerentanan, jadwal & uji backup, dokumentasi sistem.
2. Menghasilkan KPI 7 indikator jabatan otomatis dari aktivitas tersebut, dengan baseline 3 bulan sebelum target final ditetapkan.
3. Mengelola progres IDP 12 bulan jalur server (Tahap 1–4) dengan bukti kompetensi dan gate hak akses.
4. Mengelola checklist validasi & pengesahan analisis jabatan bagi HR.
5. Menghasilkan ekspor periodik (bulanan, FR-HR-1.3 triwulanan, laporan keputusan 12 bulan) tanpa pengetikan ulang.

**Out of Scope (v1):**
- Penggajian dan penilaian grade.
- Administrasi server di luar lingkungan aplikasi web (batas Tugas No. 9 tetap).
- Modul rekrutmen ATS Career RC3ID (sistem terpisah; tiket terkait ATS tetap masuk inbox staf).

---

## 2. Persona Pengguna

1. **Staf IT – Programmer Web (pengguna utama, pengguna terberat):** memakai sistem sebagai ruang kerja sehari-hari; satu-satunya pihak yang memindahkan status pekerjaan dan mengunggah bukti.
2. **Atasan langsung / Koordinator Unit IT:** melihat antrean & prioritas staf, menyetujui rilis dan bukti IDP, membaca dashboard bulanan turunan.
3. **HR RC3ID:** memelihara master data jabatan & checklist validasi, membaca laporan turunan, menyusun FR-HR-1.3 dari ekspor.
4. **Manager SDM & Kepala RC3ID (penerima laporan):** melihat ringkasan triwulan dan rekomendasi opsi pasca-12 bulan.
5. **Pelapor tiket internal (peneliti, SDM, keuangan):** mengirim permintaan/bgi laporan lewat form sederhana atau email yang otomatis menjadi tiket — tanpa perlu akses penuh.

---

## 3. Struktur Data yang Dipantau (Domain Model)

| Entitas | Sumber (aksi kerja staf) | KPI/hasil turunan |
|---|---|---|
| Tiket (bug, permintaan, prioritas, tenggat, status papan) | Form internal / email→tiket / input staf | Tiket selesai sesuai tenggat ≥ 90% |
| Pekerjaan fitur / sprint (terkait repo & tiket) | Daftar kerja staf | Ketepatan rilis ≥ 85% |
| Rilis & deploy (versi, checklist staging, hasil deploy, rollback) | Log deploy + tag Git | Kualitas rilis ≤ 10% rollback |
| Uptime & insiden aplikasi web utama | Monitor uptime (otomatis, alert masuk inbox staf) | Uptime ≥ 99% |
| Kerentanan (temuan, tingkat, tutup) | Antrean triase staf + pemindaian | Tutup kritis ≤ 7 hari |
| Backup & uji pemulihan | Pengingat terjadwal + catatan hasil runbook | Uji restore 1x/triwulan |
| Dokumentasi sistem (status terkini per sistem) | Tautan repo/README diperbarui saat rilis | Dokumentasi 100% |
| Log kerja (kategori tugas 1–9, durasi) | Diturunkan dari tiket/rilis/aktivitas; koreksi manual opsional ≤ 2 menit/hari | Porsi waktu; data ABK |
| IDP (tahap 1–4, bukti, persetujuan) | Unggahan staf, persetujuan atasan | Gate hak akses server |
| Checklist validasi jabatan (7 item) | HR | Pengesahan analisis jabatan |
| Akses produksi (log) | Dicatat saat akses dilakukan | Kepatuhan PDP / least privilege |

---

## 4. Fitur Utama & Kebutuhan Fungsional (User Stories)

### Epic 1: Inbox Kerja Harian Staf IT ("My Day")
- **US 1.1:** Sebagai Staf IT, saya ingin satu tampilan "Hari ini" berisi tiket aktif, alert uptime/SSL yang menyala, kerentanan menunggu triase, rilis yang menunggu persetujuan, dan tugas backup terjadwal, agar saya mulai kerja dari satu layar tanpa membuka banyak tab.
- **US 1.2:** Sebagai Staf IT, saya ingin mengubah status pekerjaan (todo → doing → done) langsung dari papan kanban tiket, agar progres tercatat tanpa form terpisah.
- **US 1.3:** Sebagai pelapor internal (peneliti/SDM), saya ingin form lapor singkat atau email yang otomatis jadi tiket di inbox staf, agar laporan bug tidak tersebar di chat.

### Epic 2: Alur Rilis & Deploy (alat kerja, sekaligus sumber KPI)
- **US 2.1:** Sebagai Staf IT, saya ingin checklist rilis bawaan (uji fungsi → staging → persetujuan atasan → deploy produksi → catatan rilis → rollback bila gagal), agar tiap rilis konsisten dan tercatat otomatis.
- **US 2.2:** Sebagai atasan, saya ingin tombol setuju/menunda pada rilis yang menunggu, agar persetujuan tidak lewat chat pribadi.
- **US 2.3:** Sebagai Staf IT, saya ingin log deploy terhubung tag Git, agar riwayat versi tidak diketik dua kali.

### Epic 3: Operasional Web (uptime, keamanan, backup)
- **US 3.1:** Sebagai Staf IT, saya ingin alert monitor uptime dan kedaluwarsa SSL masuk sebagai kartu di "My Day", agar gangguan ditangani dari alat yang sama.
- **US 3.2:** Sebagai Staf IT, saya ingin antrean kerentanan dengan umur temuan dihitung otomatis dan urutan kritis di atas, agar saya memprioritaskan tutup ≤ 7 hari tanpa menghitung manual.
- **US 3.3:** Sebagai Staf IT, saya ingin pengingat uji pemulihan backup tiap triwulan plus runbook yang menempel pada sistem terkait, agar uji restore terjadwal dan terdokumentasi.
- **US 3.4:** Sebagai atasan/HR/DSTI, saya ingin log akses data produksi tercatat saat akses dilakukan, agar kepatuhan PDP tidak direkonstruksi belakangan.

### Epic 4: Log Kerja & Dokumentasi (ringan, sebagian otomatis)
- **US 4.1:** Sebagai Staf IT, saya ingin draf log kerja harian terisi otomatis dari tiket/rilis/alert yang saya tangani, dan saya cukup koreksi durasi/kategori (tugas 1–9), agar pemenuhan ABK tidak jadi tugas administratif.
- **US 4.2:** Sebagai HR, saya ingin rekap porsi waktu per kategori per minggu, agar validasi uraian tugas berbasis data.
- **US 4.3:** Sebagai Staf IT, saya ingin status dokumentasi tiap sistem utama terbarui saat rilis terkait selesai (checklist "dokumen ikut diperbarui"), agar target dokumentasi 100% tercapai lewat alur kerja, bukan tugas terpisah.

### Epic 5: IDP 12 Bulan & Gate Hak Akses
- **US 5.1:** Sebagai Staf IT, saya ingin ruang IDP per tahap (Fondasi/Operasional/Keamanan/Lanjutan) tempat saya mengunggah bukti (server staging, uji restore, runbook, checklist hardening, sertifikat/proyek CI-CD), agar kemajuan terlihat dan bisa saya kelola sendiri.
- **US 5.2:** Sebagai atasan, saya ingin menandai bukti "diterima", karena hak akses baru hanya terbuka setelah tahap sebelumnya lulus.
- **US 5.3:** Sebagai HR, saya ingin peringatan bila tahap melewati 3 bulan tanpa bukti, agar IDP tidak menggantung.

### Epic 6: Tampilan Turunan untuk HR & Atasan (read-mostly)
- **US 6.1:** Sebagai atasan, saya ingin dashboard bulanan 7 KPI (uptime, tiket, rilis, keamanan, rollback, backup, dokumentasi) yang nilainya dihitung dari data kerja, agar review 30 menit berbasis angka dan tidak ada input tambahan dari staf.
- **US 6.2:** Sebagai HR, saya ingin mode baseline 3 bulan (target ditandai sementara) lalu penetapan target final, sesuai catatan analisis jabatan.
- **US 6.3:** Sebagai HR, saya ingin ekspor otomatis ke format FR-HR-1.3 tiap 3 bulan, dan laporan 12 bulan berisi rekap KPI, ABK dari log kerja, status IDP, serta rekomendasi salah satu dari tiga opsi (tetap + DevOps; Web & Infrastructure Engineer; SysAdmin terpisah).
- **US 6.4:** Sebagai Manager SDM/Kepala RC3ID, saya ingin halaman checklist validasi jabatan (7 item) dengan PIC, tenggat, status pengesahan, dan tautan arsip Drive.

---

## 5. Kebutuhan Non-Fungsional

1. **Cepat dipakai staf:** buka "My Day" < 2 detik; ubah status pekerjaan ≤ 2 klik; log kerja koreksi ≤ 2 menit/hari.
2. **Otomasi lebih dulu:** uptime, rilis dari Git, umur kerentanan, jadwal backup, draf log kerja — dihitung sistem, bukan diketik staf.
3. **Akses berbasis peran:** Staf IT (kelola pekerjaan & bukti), atasan (setujui, prioritas), pelapor internal (kirim tiket saja), HR (master data & laporan), Manager SDM/Kepala (baca ringkasan). Tidak ada data pribadi pelamar/pegawai di sistem ini — hanya metrik dan artefak kerja.
4. **Auditabilitas:** setiap perubahan status (rilis disetujui, bukti IDP diterima, target KPI final) tercatat siapa-kapan.
5. **Kontinuitas & kepemilikan:** data dapat diekspor (CSV/Drive SDM); sistem adalah milik unit kerja, bukan milik satu orang.
6. **Skala kecil:** 1 staf IT inti + pelapor tiket; jangan bangun infrastruktur berlebih.

---

## 6. Kebutuhan Teknis & Opsi Implementasi

**Opsi A — MVP tanpa pengembangan baru (Bulan 1–3):**
- Kanban tiket: Trello/Notion board atau sheet sederhana; form pelaporan internal via Google Form yang menulis ke board yang sama; filter email laporan bgi otomatis.
- Uptime/SSL: UptimeRobot atau Uptime Kuma dengan notifikasi ke kanal yang staf pantau.
- Rilis: checklist template dalam repo + tag Git sebagai catatan rilis.
- Dashboard turunan & log kerja: Google Sheets + Apps Script (menghitung umur kerentanan, status KPI, draf log mingguan) + Looker Studio untuk tampilan bulanan.

**Opsi B — Aplikasi web internal (Bulan 4+, jalur yang disarankan):**
- Modul dalam aplikasi web RC3ID (stack konsisten dengan PRD SiGaP TB: Laravel, MySQL, Tailwind): entitas sesuai bagian 3; layar "My Day", papan tiket, alur rilis, register kerentanan, ruang IDP, dashboard turunan, ekspor PDF FR-HR-1.3.
- Menjadi portofolio kerja staf (Tugas No. 1 analisis jabatan) sekaligus alat kerjanya sendiri.
- Integrasi: repositori Git (tag/catatan rilis), monitor uptime (API), Google Workspace (form tiket, kalender pengingat backup & review, arsip Drive SDM).

---

## 7. Kriteria Penerimaan (Acceptance Criteria)

1. Staf IT dapat menjalankan hari kerja penuh (terima tiket → kerjakan → rilis → deploy → tutup) hanya dari sistem ini tanpa membuka form HR apa pun.
2. Semua 7 KPI terisi otomatis dari aksi kerja; tidak ada KPI yang mengandalkan input manual staf selain koreksi durasi log kerja.
3. Pelapor internal dapat mengirim laporan tanpa akun penuh dan laporan otomatis menjadi tiket.
4. Alert uptime/SSL dan pengingat uji backup muncul di "My Day" dan tercatat sebagai aktivitas.
5. Empat tahap IDP terlacak dengan bukti dan persetujuan; hak akses tidak bertambah tanpa penanda tahap lulus.
6. Checklist 7 item validasi jabatan lengkap dengan PIC, tenggat, status, dan arsip pengesahan.
7. Ekspor FR-HR-1.3 berhasil dari data sistem; laporan 12 bulan menghasilkan rekomendasi opsi jabatan.

---

## 8. Risiko Produk & Mitigasi

| Risiko | Mitigasi |
|---|---|
| Sistem terasa seperti alat pengawasan sehingga staf enggan memakai | Posisi produk: alat kerja dulu, laporan turunan; staf melihat data yang sama dengan atasan; fitur penghemat waktu (inbox, checklist, alert) harus terasa manfaatnya di minggu pertama |
| Input manual kembali muncul dari kebutuhan HR | Aturan zero double entry pada setiap permintaan fitur baru; HR hanya boleh meminta tampilan turunan |
| Data dasar 3 bulan tidak lengkap | Otomasi sumber KPI dipasang pada minggu pertama Fase 1; item checklist dengan tenggat eksplisit |
| Migrasi dari alat lama (folder tiket, logbook, laporan harian tersebar) melelahkan | Impor sekali jalan; alat lama diarsipkan read-only setelah data pindah |
| Bukti IDP diajukan tanpa verifikasi | Persetujuan atasan wajib sebelum gate akses; sampel uji praktik untuk tahap keamanan |
| Kebocoran data dari sistem itu sendiri | Simpan hanya metrik & artefak kerja, tanpa data pribadi pelamar; akses berbasis peran; log aktivitas |
