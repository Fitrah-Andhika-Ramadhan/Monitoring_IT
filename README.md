# RC3ID IT Work Hub — Monitoring Kinerja Staf IT

Sistem ruang kerja harian Staf IT RC3ID yang sekaligus menghasilkan laporan kinerja (KPI) secara otomatis sebagai efek samping dari pekerjaan yang tercatat — bukan alat pengawasan.

## Prinsip Utama

- **Alat kerja dulu, laporan kemudian** — staf IT memakai sistem ini untuk bekerja setiap hari (tiket, rilis, deploy, uptime, keamanan, backup, dokumentasi). KPI dihitung dari pekerjaan yang terjadi.
- **Zero double entry** — tutup tiket / tag rilis / jalankan restore otomatis mengisi semua metrik. Tidak ada form HR terpisah.
- **HR membaca, tidak menambah beban** — HR dan atasan hanya melihat tampilan turunan.

## Isi Repositori

```
Monitoring_IT/
├── docs/
│   ├── PRD_Sistem_Pemantauan_Kinerja_IT_RC3ID.md   # PRD lengkap v2.0
│   ├── PLAN_Implementasi_Pemantauan_Kinerja.md      # Rencana implementasi 3 fase
│   └── PROMPT_Mockup_Stitch_FigmaMake.md            # Prompt siap pakai Stitch/Figma Make
├── design/
│   └── rc3id_it_work_hub_design_system.md           # Design system & token warna
├── mockups/
│   └── README.md                                     # Indeks mockup SVG per layar
├── src/
│   └── .gitkeep                                      # Placeholder — kode app masuk sini
├── .github/
│   ├── ISSUE_TEMPLATE/
│   │   ├── bug_report.md
│   │   └── feature_request.md
│   └── pull_request_template.md
├── .gitignore
├── CONTRIBUTING.md
├── CHANGELOG.md
└── README.md
```

## Status Proyek

| Fase | Periode | Status |
|---|---|---|
| Fase 1 — Validasi & Baseline | Bulan 1–3 | 🟡 Berjalan |
| Fase 2 — Operasionalisasi | Bulan 4–12 | ⬜ Belum mulai |
| Fase 3 — Keputusan Jabatan | Bulan 12 | ⬜ Belum mulai |

## Cara Berkontribusi

Baca [`CONTRIBUTING.md`](CONTRIBUTING.md) untuk aturan branch, commit message, dan pull request.

## Referensi Dokumen

- Analisis Jabatan Staf IT – Programmer Web RC3ID (HR, Des 2026)
- Form evaluasi FR-HR-1.3
- UU 27/2022 tentang Pelindungan Data Pribadi
- PP 35/2021

---

*Dikelola oleh: Fitrah Andhika Ramadhan — Staf IT RC3ID UNPAD*
