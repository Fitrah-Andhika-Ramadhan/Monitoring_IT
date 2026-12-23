# Git Convention — RC3ID IT Work Hub

Dokumen ini adalah **satu-satunya referensi aturan Git** di repositori ini.  
Semua kontributor wajib mengikutinya tanpa pengecualian.

---

## Daftar Isi

1. [Alur Kerja Branch](#1-alur-kerja-branch)
2. [Penamaan Branch](#2-penamaan-branch)
3. [Commit Message](#3-commit-message)
4. [Alur Pull Request](#4-alur-pull-request)
5. [Aturan Merge](#5-aturan-merge)
6. [Tag & Rilis](#6-tag--rilis)
7. [Aturan File Sensitif](#7-aturan-file-sensitif)
8. [Branch Protection](#8-branch-protection)
9. [Referensi Cepat](#9-referensi-cepat)

---

## 1. Alur Kerja Branch

Repositori menggunakan **Git Flow yang disederhanakan** dengan dua branch utama permanen:

```
main       ← produksi — selalu stabil, selalu siap deploy
develop    ← integrasi — tempat semua fitur berkumpul sebelum ke main
```

Alur lengkap:

```
main
 └── develop
       ├── feat/nama-fitur
       ├── fix/nama-bug
       ├── docs/nama-dokumen
       ├── chore/nama-tugas
       └── hotfix/nama-darurat  ← satu-satunya yang langsung ke main
```

**Aturan utama:**
- `feat/*`, `fix/*`, `docs/*`, `chore/*` → merge ke **`develop`** via PR
- `develop` → merge ke **`main`** via PR (dilakukan saat siap rilis)
- `hotfix/*` → merge langsung ke **`main`** + **`develop`** sekaligus (darurat produksi)
- **Tidak boleh push langsung ke `main` atau `develop`**

---

## 2. Penamaan Branch

### Format

```
<type>/<deskripsi-singkat>
```

### Type yang berlaku

| Type | Kapan dipakai | Merge ke |
|---|---|---|
| `feat` | Fitur baru | `develop` |
| `fix` | Perbaikan bug non-darurat | `develop` |
| `docs` | Perubahan dokumentasi saja | `develop` |
| `chore` | Konfigurasi, build, dependensi | `develop` |
| `refactor` | Refaktor kode tanpa ubah perilaku | `develop` |
| `test` | Tambah/perbaiki tes | `develop` |
| `hotfix` | Perbaikan darurat produksi | `main` + `develop` |

### Aturan penulisan

- Selalu **lowercase**
- Kata dipisah tanda hubung `-`
- Tanpa spasi, underscore, atau karakter khusus
- Singkat tapi deskriptif (maks 4–5 kata)

### Contoh

| ✅ Benar | ❌ Salah |
|---|---|
| `feat/ticket-board-kanban` | `Feature/TicketBoard` |
| `fix/uptime-alert-duplicate` | `fix uptime bug` |
| `docs/update-prd-v2` | `DOCS-update` |
| `chore/add-eslint-config` | `chore_eslint` |
| `hotfix/ssl-expired-career` | `hotfix SSL` |

---

## 3. Commit Message

### Format — Conventional Commits

```
<type>(<scope>): <deskripsi singkat>
│      │          │
│      │          └─ kalimat perintah, huruf kecil, tanpa titik, maks 72 karakter
│      └─────────── modul/area yang berubah (opsional tapi disarankan)
└────────────────── lihat tabel type di bawah
```

```
[baris kosong]
[body — opsional]
Jelaskan MENGAPA berubah, bukan APA yang berubah.
Maks 72 karakter per baris.

[baris kosong]
[footer — opsional]
Closes #14
BREAKING CHANGE: deskripsi perubahan yang tidak kompatibel ke belakang
```

---

### Type Commit

| Type | Kapan dipakai | Contoh |
|---|---|---|
| `feat` | Tambah fitur baru | `feat(ticket): tambah filter prioritas kanban` |
| `fix` | Perbaiki bug | `fix(uptime): perbaiki duplikasi notifikasi SSL` |
| `docs` | Perubahan dokumentasi | `docs(prd): perbarui PRD v2.0` |
| `style` | Format/styling tanpa ubah logika | `style(css): rapikan indentasi komponen card` |
| `refactor` | Refaktor tanpa tambah fitur/fix | `refactor(api): sederhanakan handler tiket` |
| `test` | Tambah/perbaiki tes | `test(ticket): tambah unit test filter kanban` |
| `chore` | Konfigurasi, build, dependensi | `chore(ci): tambah workflow lint markdown` |
| `ci` | Konfigurasi CI/CD | `ci: tambah GitHub Actions deploy staging` |
| `hotfix` | Perbaikan darurat produksi | `hotfix(ssl): perpanjang sertifikat career portal` |
| `revert` | Batalkan commit sebelumnya | `revert: batalkan feat(ticket) filter prioritas` |

---

### Scope yang Berlaku

```
ticket    · release   · uptime   · security  · backup
docs      · idp       · kpi      · auth       · api
db        · ci        · mockups  · design     · prd
```

---

### Aturan Penulisan Deskripsi

| Aturan | Benar | Salah |
|---|---|---|
| Kalimat perintah (imperative) | `tambah`, `perbaiki`, `hapus` | `menambahkan`, `diperbaiki` |
| Huruf kecil di awal | `tambah filter...` | `Tambah filter...` |
| Tanpa titik di akhir | `tambah filter prioritas` | `tambah filter prioritas.` |
| Maks 72 karakter baris pertama | ✅ | ❌ |
| Bahasa Indonesia | `tambah fitur kanban` | `add kanban feature` |

---

### Contoh Commit Lengkap

**Fitur baru:**
```
feat(ticket): tambah filter prioritas di papan kanban

Pengguna dapat memfilter tiket berdasarkan Tinggi/Sedang/Rendah
tanpa reload halaman menggunakan Alpine.js reactive state.

Closes #12
```

**Perbaikan bug:**
```
fix(uptime): perbaiki duplikasi notifikasi alert SSL

Alert SSL terpicu dua kali karena cron job berjalan paralel.
Tambah advisory lock di tabel job untuk mencegah race condition.

Closes #18
```

**Dokumentasi:**
```
docs(prd): perbarui PRD v2.0 — ubah posisi produk ke alat kerja IT

Sistem bukan alat pengawasan HR. Laporan KPI adalah tampilan
turunan otomatis dari aktivitas kerja staf (zero double entry).
```

**Hotfix darurat:**
```
hotfix(ssl): perpanjang sertifikat SSL career.rc3id.ac.id

Sertifikat kedaluwarsa 3 Januari 2027. Diperpanjang manual via
Hostinger panel. Auto-renew diaktifkan untuk mencegah kejadian ulang.

Closes #24
```

**Revert:**
```
revert: batalkan feat(ticket) filter prioritas

Menyebabkan crash di mobile Safari karena Alpine.js v3 tidak
mendukung sintaks yang dipakai. Akan dikerjakan ulang di #25.

This reverts commit a3c89f2.
```

---

### Contoh Commit yang Salah ❌

```
update file                        ← tidak ada type/scope, terlalu umum
Fixed the bug                      ← past tense, huruf kapital
feat: Menambahkan fitur baru KPI   ← past tense + terlalu panjang + huruf kapital
WIP                                ← jangan push WIP ke branch shared
fix semua error                    ← tidak spesifik
feat(ticket): add kanban feature   ← bahasa Inggris (inkonsisten)
```

---

## 4. Alur Pull Request

### Langkah-langkah

```bash
# 1. Ambil develop terbaru
git checkout develop
git pull origin develop

# 2. Buat branch dari develop
git checkout -b feat/nama-fitur

# 3. Kerjakan perubahan
#    — commit kecil dan sering, tiap commit satu tujuan —

# 4. Pastikan tidak ada file sensitif
git status   # periksa sebelum add

# 5. Stage dan commit
git add .
git commit -m "feat(ticket): tambah kolom wait-approval di kanban"

# 6. Push dan buka PR ke develop
git push origin feat/nama-fitur
```

### Checklist sebelum buka PR

- [ ] Commit message mengikuti Conventional Commits
- [ ] Tidak ada `.env`, token, password, atau data pribadi
- [ ] Dokumentasi diperbarui bila ada perubahan fitur
- [ ] Branch sudah rebase/merge dengan `develop` terbaru (tidak ketinggalan)
- [ ] PR diarahkan ke `develop`, bukan `main`

### Checklist reviewer

- [ ] Commit message sudah sesuai konvensi
- [ ] Tidak ada file sensitif
- [ ] Logika perubahan masuk akal dan tidak memperkenalkan risiko baru
- [ ] Squash merge sebelum approve bila ada commit "WIP" atau terlalu banyak

---

## 5. Aturan Merge

| Situasi | Cara merge | Catatan |
|---|---|---|
| `feat/*` / `fix/*` / `docs/*` / `chore/*` → `develop` | **Squash and merge** via PR | Riwayat `develop` tetap linier |
| `develop` → `main` (rilis) | **Merge commit** via PR | Buat tag rilis setelah merge |
| `hotfix/*` → `main` | Merge langsung (darurat) | Langsung buka issue retroaktif |
| `hotfix/*` → `develop` | Merge setelah `main` selesai | Jangan lupakan sync ke `develop` |
| Push langsung ke `main` | ❌ **Tidak diizinkan** | Branch protection aktif |
| Push langsung ke `develop` | ❌ **Tidak diizinkan** | Selalu lewat PR |
| Force push ke mana pun | ❌ **Tidak diizinkan** | Tanpa pengecualian |

---

## 6. Tag & Rilis

### Format — Semantic Versioning

```
vMAJOR.MINOR.PATCH

v1.0.0  ← rilis stabil pertama
v1.1.0  ← fitur baru (backward compatible)
v1.1.1  ← perbaikan bug kecil
v2.0.0  ← breaking change
```

### Kapan menaikkan versi

| Situasi | Yang naik | Contoh |
|---|---|---|
| Perbaikan bug kecil | PATCH | `v1.0.0` → `v1.0.1` |
| Fitur baru, tidak breaking | MINOR | `v1.0.1` → `v1.1.0` |
| Perubahan tidak kompatibel ke belakang | MAJOR | `v1.1.0` → `v2.0.0` |

### Cara membuat tag

```bash
# Pastikan di main dan sudah pull terbaru
git checkout main
git pull origin main

# Buat tag beranotasi
git tag -a v1.0.0 -m "feat: rilis MVP — papan tiket, pipeline rilis, dashboard KPI"

# Push tag ke GitHub
git push origin v1.0.0
```

### Catatan rilis

Setiap tag rilis wajib disertai entri di `CHANGELOG.md` dengan format:

```markdown
## [1.0.0] — 2027-01-15

### Added
- feat(ticket): papan kanban 5 kolom dengan detail panel
- feat(release): pipeline rilis 7 langkah dengan gate persetujuan

### Fixed
- fix(uptime): perbaiki duplikasi notifikasi alert SSL

### Changed
- docs(prd): perbarui PRD v2.0 — posisi produk sebagai alat kerja IT
```

---

## 7. Aturan File Sensitif

File berikut **tidak boleh pernah masuk repositori:**

| Kategori | Contoh file |
|---|---|
| Environment & konfigurasi lokal | `.env`, `.env.local`, `.env.production` |
| Token & kredensial | `*_token*.txt`, API key, password |
| Kunci kriptografi | `*.pem`, `*.key`, `*.p12`, `*.pfx` |
| Dump database | `*.sql`, `*.dump`, `*.db` |
| Data pribadi | File berisi data pelamar, pegawai, atau peserta studi |
| File besar tidak perlu | `node_modules/`, `vendor/`, `dist/` |

### Jika tidak sengaja ter-commit

> ⚠️ **Jangan cukup hapus di commit berikutnya.** Riwayat Git tetap menyimpan file tersebut dan bisa diakses siapa pun yang clone repo.

Langkah yang harus diambil:
1. **Segera invalidasi kredensial** yang ter-expose (ganti token/password).
2. Hubungi Fitrah atau atasan.
3. Jalankan `git filter-repo` untuk menghapus file dari seluruh riwayat.
4. Force push hasil filter (koordinasi dengan semua kontributor aktif).

---

## 8. Branch Protection

Dua branch utama dilindungi di GitHub Settings → Branches:

### `main`
- ✅ Require pull request sebelum merge
- ✅ Require 1 approval (atasan atau rekan IT)
- ✅ Dismiss stale reviews saat ada push baru
- ✅ Require status checks passed (bila CI aktif)
- ❌ Allow force push — **dinonaktifkan**
- ❌ Allow deletions — **dinonaktifkan**

### `develop`
- ✅ Require pull request sebelum merge
- ✅ Require 1 approval
- ❌ Allow force push — **dinonaktifkan**
- ❌ Allow deletions — **dinonaktifkan**

---

## 9. Referensi Cepat

### Mulai fitur baru

```bash
git checkout develop && git pull origin develop
git checkout -b feat/nama-fitur
# ... kerjakan ...
git add .
git commit -m "feat(scope): deskripsi singkat"
git push origin feat/nama-fitur
# → buka PR ke develop di GitHub
```

### Perbaiki bug

```bash
git checkout develop && git pull origin develop
git checkout -b fix/nama-bug
# ... perbaiki ...
git commit -m "fix(scope): perbaiki deskripsi-bug"
git push origin fix/nama-bug
# → buka PR ke develop
```

### Hotfix darurat produksi

```bash
git checkout main && git pull origin main
git checkout -b hotfix/nama-darurat
# ... perbaiki ...
git commit -m "hotfix(scope): perbaiki deskripsi-darurat"
git push origin hotfix/nama-darurat
# → PR ke main (review cepat) → setelah merge, buat tag
# → cherry-pick atau merge ke develop juga
git checkout develop && git merge hotfix/nama-darurat
git push origin develop
```

### Rilis develop → main

```bash
# Pastikan develop sudah stabil dan semua PR merged
git checkout develop && git pull origin develop
# → buka PR dari develop ke main di GitHub
# → setelah merge:
git checkout main && git pull origin main
git tag -a v1.1.0 -m "feat: ringkasan rilis"
git push origin v1.1.0
# → update CHANGELOG.md lalu commit
git commit -m "docs(changelog): tambah entri rilis v1.1.0"
git push origin main
```

### Bersihkan branch lokal setelah merge

```bash
git checkout develop
git pull origin develop
git branch -d feat/nama-fitur
```

---

*Versi dokumen: 1.0 · Dibuat: Desember 2026 · Pemilik: Fitrah Andhika Ramadhan — Staf IT RC3ID UNPAD*
