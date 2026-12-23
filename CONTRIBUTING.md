# Panduan Kontribusi — RC3ID IT Work Hub

Dokumen ini mengatur **aturan Git** yang berlaku di repositori ini.

---

## 1. Branch Strategy (GitHub Flow)

```
main
 ├── feat/nama-fitur       ← fitur baru
 ├── fix/nama-bug          ← perbaikan bug
 ├── docs/nama-dokumen     ← perubahan dokumentasi
 ├── chore/nama-tugas      ← konfigurasi / tooling
 └── hotfix/nama-darurat   ← darurat produksi
```

**Aturan:**
- Tidak boleh push langsung ke `main` — selalu lewat Pull Request.
- Pengecualian: `hotfix/*` darurat boleh merge langsung, lalu buka issue retroaktif.
- Nama branch: **lowercase**, kata dipisah `-`, tanpa spasi atau karakter khusus.

| Benar | Salah |
|---|---|
| `feat/ticket-board-kanban` | `Feature/TicketBoard` |
| `fix/uptime-alert-duplicate` | `fix uptime` |
| `docs/update-prd-v2` | `DOCS-update` |

---

## 2. Commit Message — Conventional Commits

```
<type>(<scope>): <deskripsi singkat>

[body — opsional, jelaskan MENGAPA bukan APA]

[footer — opsional: Closes #14, BREAKING CHANGE: ...]
```

### Type

| Type | Kapan dipakai |
|---|---|
| `feat` | Tambah fitur baru |
| `fix` | Perbaiki bug |
| `docs` | Perubahan dokumentasi (PRD, README, PLAN, dsb.) |
| `style` | Format / styling tanpa ubah logika |
| `refactor` | Refaktor kode tanpa tambah fitur / fix bug |
| `test` | Tambah atau perbaiki tes |
| `chore` | Konfigurasi, build tool, dependensi |
| `ci` | Konfigurasi CI/CD |
| `hotfix` | Perbaikan darurat produksi |
| `revert` | Batalkan commit sebelumnya |

### Scope (opsional, disarankan)

`ticket` · `release` · `uptime` · `security` · `backup` · `docs` · `idp` · `kpi` · `auth` · `api` · `db` · `ci`

### Aturan penulisan

- **Kalimat perintah** (imperative): `tambah`, `perbaiki`, `hapus` — bukan `menambahkan`, `diperbaiki`.
- **Huruf kecil** di awal, tanpa titik di akhir.
- Maks **72 karakter** di baris pertama.
- Bahasa **Indonesia** (konsisten dengan dokumen proyek).

### Contoh benar ✅

```
feat(ticket): tambah filter prioritas di papan kanban
```
```
fix(uptime): perbaiki duplikasi notifikasi alert SSL

Alert SSL terpicu dua kali karena cron job berjalan paralel.
Tambah lock file untuk mencegah race condition.

Closes #18
```
```
docs(prd): perbarui PRD v2.0 — ubah posisi produk ke alat kerja IT
```
```
chore(ci): tambah workflow lint markdown
```

### Contoh salah ❌

```
update file                   ← tidak ada type/scope
Fixed the bug                 ← past tense, huruf kapital
feat: Menambahkan fitur baru  ← past tense + terlalu panjang
WIP                           ← jangan push WIP ke branch shared
```

---

## 3. Alur Pull Request

```bash
# 1. Ambil main terbaru
git checkout main && git pull origin main

# 2. Buat branch
git checkout -b feat/nama-fitur

# 3. Kerjakan & commit
git add .
git commit -m "feat(ticket): tambah kolom wait-approval di kanban"

# 4. Push & buka PR
git push origin feat/nama-fitur
```

Isi template PR yang muncul otomatis, lalu minta review sebelum merge.
**Squash merge** disarankan agar riwayat `main` tetap linier.

---

## 4. Aturan Merge

| Kondisi | Cara |
|---|---|
| Fitur / fix / docs biasa | Squash and merge via PR |
| Hotfix darurat | Merge langsung + buka issue retroaktif |
| Tanpa review | ❌ Tidak diizinkan |
| Force push ke `main` | ❌ Tidak diizinkan sama sekali |

---

## 5. File Sensitif — Tidak Boleh Masuk Repo

- `.env`, token, password, kunci SSH/SSL (`*.pem`, `*.key`)
- Dump database (`*.sql`, `*.dump`)
- Data pribadi pelamar/pegawai

Jika tidak sengaja ter-commit, **jangan cukup hapus di commit berikutnya** — riwayat Git tetap menyimpannya. Segera jalankan `git filter-repo` dan invalidasi kredensial.

---

## 6. Tag & Rilis (Semantic Versioning)

```
v1.0.0  ← rilis stabil pertama
v1.1.0  ← fitur minor baru
v1.1.1  ← bug fix kecil
v2.0.0  ← breaking change
```

```bash
git tag -a v1.0.0 -m "feat: rilis MVP dashboard KPI dan papan tiket"
git push origin v1.0.0
```

---

## 7. Referensi Cepat

```bash
# Mulai kerja
git checkout main && git pull origin main
git checkout -b feat/nama-fitur

# Simpan
git add .
git commit -m "feat(scope): deskripsi singkat"

# Push
git push origin feat/nama-fitur

# Bersihkan branch lokal setelah merge
git checkout main && git pull origin main
git branch -d feat/nama-fitur
```
