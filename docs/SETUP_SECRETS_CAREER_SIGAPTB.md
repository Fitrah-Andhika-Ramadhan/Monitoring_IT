# Cara Set GitHub Secrets di Career RC3ID & SiGaP TB

Panduan ini untuk menambahkan **RC3ID_MONITOR_URL** dan **RC3ID_MONITOR_TOKEN** ke GitHub repo Career RC3ID dan SiGaP TB.

---

## A. Career RC3ID

### 1. Buka repo Career RC3ID di GitHub

Buka browser → masuk ke:
```
https://github.com/[your-username]/career-rc3id
```
*(ganti `[your-username]` dengan username GitHub Anda)*

### 2. Masuk ke Settings

- Klik tab **Settings** (paling kanan atas repo)
- Di sidebar kiri, cari bagian **Security**
- Klik **Secrets and variables** → **Actions**

### 3. Tambah Secret pertama

Klik tombol **New repository secret** (hijau, kanan atas)

**Secret 1:**
```
Name  : RC3ID_MONITOR_URL
Value : https://support.meet-rc3id.id
```
- Paste persis seperti di atas
- Klik **Add secret**

### 4. Tambah Secret kedua

Klik **New repository secret** lagi

**Secret 2:**
```
Name  : RC3ID_MONITOR_TOKEN
Value : TWAm3tw1HpblS1Lc57JzQ2JMaTllrGQYrr5GvLcYCUI
```
- Paste persis seperti di atas
- Klik **Add secret**

### 5. Verifikasi

Setelah ditambahkan, Anda akan lihat 2 secrets di list:
- ✓ `RC3ID_MONITOR_URL`
- ✓ `RC3ID_MONITOR_TOKEN`

**Career RC3ID selesai!** ✓

---

## B. SiGaP TB

### 1. Buka repo SiGaP TB di GitHub

```
https://github.com/[your-username]/sigaptb
```

### 2. Masuk ke Settings

- Klik tab **Settings**
- Sidebar kiri → **Security** → **Secrets and variables** → **Actions**

### 3. Tambah Secret pertama

Klik **New repository secret**

**Secret 1:**
```
Name  : RC3ID_MONITOR_URL
Value : https://support.meet-rc3id.id
```
Klik **Add secret**

### 4. Tambah Secret kedua

Klik **New repository secret** lagi

**Secret 2:**
```
Name  : RC3ID_MONITOR_TOKEN
Value : TWAm3tw1HpblS1Lc57JzQ2JMaTllrGQYrr5GvLcYCUI
```
Klik **Add secret**

**SiGaP TB selesai!** ✓

---

## C. Test Integrasi (Opsional)

Setelah `support.meet-rc3id.id` live (dari GitHub Actions deploy), test webhook:

### Test dari terminal:

```bash
curl -X POST https://support.meet-rc3id.id/api/webhook/deploy \
  -H "X-RC3ID-Token: TWAm3tw1HpblS1Lc57JzQ2JMaTllrGQYrr5GvLcYCUI" \
  -H "Content-Type: application/json" \
  -d '{
    "system": "Career RC3ID",
    "version": "test-v1",
    "status": "success",
    "git_commit": "abc123",
    "actor": "Fitrah",
    "details": "Test webhook integration"
  }'
```

**Harusnya return:**
```json
{
  "message": "Deploy event dicatat",
  "release": {...}
}
```

### Test dari browser:

Buka: `https://support.meet-rc3id.id/api/v1/ping`

**Harusnya return:**
```json
{
  "status": "ok",
  "app": "RC3ID IT Work Hub",
  "ts": "2026-12-28T05:00:00.000000Z"
}
```

---

## D. Cara Kerja Setelah Secrets Diset

```
1. Push ke main (Career RC3ID repo)
        ↓
2. GitHub Actions deploy ke https://career-rc3id.id
        ↓
3. Setelah deploy sukses → kirim POST ke:
   https://support.meet-rc3id.id/api/webhook/deploy
   dengan header: X-RC3ID-Token: {TOKEN}
        ↓
4. IT Work Hub menerima → buat Release baru otomatis
        ↓
5. Muncul di dashboard https://support.meet-rc3id.id/releases
```

Sama untuk SiGaP TB.

---

## E. Troubleshooting

### Error: "Unauthorized — token tidak valid"
- Cek nama secret: harus **persis** `RC3ID_MONITOR_TOKEN` (huruf besar semua)
- Cek value token tidak ada spasi di depan/belakang

### Error: "404 Not Found"
- `support.meet-rc3id.id` belum deploy atau belum live
- Tunggu GitHub Actions workflow **Deploy IT Work Hub ke Hostinger** selesai dulu

### Webhook tidak terkirim
- Cek `.github/workflows/deploy.yml` sudah ter-push ke main
- Cek di tab Actions → lihat log "Notify IT Work Hub"

---

## F. Lokasi File yang Dimodifikasi

Jika perlu review atau edit manual:

**Career RC3ID:**
```
.env                               ← RC3ID_MONITOR_URL, RC3ID_MONITOR_TOKEN, ENABLED=true
.github/workflows/deploy.yml       ← step "Notify IT Work Hub"
app/Services/RC3IDMonitorService.php
bootstrap/app.php                  ← reportError() hook di exception handler
config/app.php                     ← rc3id_monitor_* config keys
```

**SiGaP TB:**
```
backend/.env                       ← RC3ID_MONITOR_URL, RC3ID_MONITOR_TOKEN, ENABLED=true
.github/workflows/deploy.yml       ← step "Notify IT Work Hub"
backend/app/Services/RC3IDMonitorService.php
backend/bootstrap/app.php          ← reportError() di exception report
backend/config/app.php             ← rc3id_monitor_* config keys
```

**IT Work Hub:**
```
src/.env                           ← WEBHOOK_TOKEN
src/routes/api.php                 ← endpoint /api/webhook/*
src/app/Http/Controllers/Api/WebhookController.php
src/app/Http/Middleware/VerifyWebhookToken.php
src/bootstrap/app.php              ← middleware alias + CSRF except
```

---

Selesai! Kalau ada error atau webhook tidak jalan, kirim screenshot error log dari GitHub Actions.
