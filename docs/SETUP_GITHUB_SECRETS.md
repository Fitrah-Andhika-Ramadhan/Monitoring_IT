# Setup GitHub Secrets — RC3ID IT Work Hub

Dokumen ini mencatat semua GitHub Secrets yang perlu diset agar deploy dan integrasi berjalan otomatis.

---

## 1. Repo: Monitoring_IT (IT Work Hub)

Buka: `https://github.com/Fitrah-Andhika-Ramadhan/Monitoring_IT/settings/secrets/actions`

| Secret | Nilai | Keterangan |
|---|---|---|
| `HOSTINGER_HOST` | IP server Hostinger | Cek di hPanel → Hosting → SSH Access |
| `HOSTINGER_USERNAME` | Username SSH Hostinger | Biasanya `u123456789` |
| `HOSTINGER_PASSWORD` | Password SSH Hostinger | — |
| `HOSTINGER_PORT` | `65002` | Port SSH default Hostinger |

**Setelah set secrets** → push ke `main` atau klik **Run workflow** di tab Actions.

---

## 2. Repo: Career RC3ID

Buka: `https://github.com/[your-org]/career-rc3id/settings/secrets/actions`

| Secret | Nilai |
|---|---|
| `RC3ID_MONITOR_URL` | `https://support.meet-rc3id.id` |
| `RC3ID_MONITOR_TOKEN` | `TWAm3tw1HpblS1Lc57JzQ2JMaTllrGQYrr5GvLcYCUI` |

---

## 3. Repo: SiGaP TB

Buka: `https://github.com/[your-org]/sigaptb/settings/secrets/actions`

| Secret | Nilai |
|---|---|
| `RC3ID_MONITOR_URL` | `https://support.meet-rc3id.id` |
| `RC3ID_MONITOR_TOKEN` | `TWAm3tw1HpblS1Lc57JzQ2JMaTllrGQYrr5GvLcYCUI` |

---

## 4. Setup .env di Hostinger (manual sekali)

SSH ke server lalu:

```bash
cd ~/domains/support.meet-rc3id.id/public_html

# Clone repo (pertama kali saja)
git clone https://github.com/Fitrah-Andhika-Ramadhan/Monitoring_IT.git .

# Masuk ke folder src
cd src

# Setup .env
cp .env.example .env
php artisan key:generate

# Edit .env
nano .env
```

Isi `.env` yang perlu diubah:
```
APP_NAME="RC3ID IT Work Hub"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://support.meet-rc3id.id

DB_CONNECTION=sqlite

WEBHOOK_TOKEN=TWAm3tw1HpblS1Lc57JzQ2JMaTllrGQYrr5GvLcYCUI
```

---

## 5. Alur setelah semua secrets diset

```
Push ke main (Monitoring_IT)
        ↓
GitHub Actions: build assets → SSH ke Hostinger → migrate → cache
        ↓
https://support.meet-rc3id.id ← IT Work Hub live

Push ke main (Career RC3ID)
        ↓
GitHub Actions: deploy → kirim POST /api/webhook/deploy
        ↓
IT Work Hub mencatat deploy Career RC3ID otomatis

Error di https://career-rc3id.id
        ↓
RC3IDMonitorService::reportError() → POST /api/webhook/error
        ↓
IT Work Hub buat Vulnerability baru + Tiket HIGH otomatis

Error di https://sigaptb.id
        ↓
Sama seperti Career RC3ID di atas
```

---

## 6. Test integrasi setelah deploy

```bash
# Test webhook dari terminal (ganti TOKEN dan URL sesuai .env)
curl -X POST https://support.meet-rc3id.id/api/webhook/deploy \
  -H "X-RC3ID-Token: TWAm3tw1HpblS1Lc57JzQ2JMaTllrGQYrr5GvLcYCUI" \
  -H "Content-Type: application/json" \
  -d '{"system":"Career RC3ID","version":"v-test","status":"success","git_commit":"abc123","actor":"Fitrah","details":"Test integrasi"}'

# Harusnya return:
# {"message":"Deploy event dicatat","release":{...}}

# Test error webhook
curl -X POST https://support.meet-rc3id.id/api/webhook/error \
  -H "X-RC3ID-Token: TWAm3tw1HpblS1Lc57JzQ2JMaTllrGQYrr5GvLcYCUI" \
  -H "Content-Type: application/json" \
  -d '{"system":"SiGaP TB","message":"Test error dari SiGaP TB","severity":"high"}'

# Health check
curl https://support.meet-rc3id.id/api/v1/ping
```
