# ✅ IT Work Hub — Ready to Deploy

Deploy workflow sudah aktif dan siap jalan.

## Status Setup

| Item | Status |
|---|---|
| ✅ Laravel app siap | `src/` complete |
| ✅ GitHub workflow | `.github/workflows/deploy.yml` |
| ✅ GitHub Secrets (Monitoring_IT) | `HOSTINGER_*` sudah diset |
| ✅ GitHub Secrets (Career RC3ID) | `RC3ID_MONITOR_*` sudah diset |
| ✅ GitHub Secrets (SiGaP TB) | `RC3ID_MONITOR_*` sudah diset |
| ✅ Webhook integration | Career & SiGaP → IT Work Hub |
| ✅ Desktop installer | `desktop/dist/RC3ID IT Work Hub Setup 1.0.0.exe` (141 MB) |

## Deploy ke Production

### Cara 1: Push dummy commit (auto trigger)

```bash
git commit --allow-empty -m "trigger: deploy to support.meet-rc3id.id"
git push origin main
```

### Cara 2: Manual trigger via GitHub UI

1. Buka: `https://github.com/Fitrah-Andhika-Ramadhan/Monitoring_IT/actions`
2. Klik workflow: **Deploy IT Work Hub ke Hostinger**
3. Klik tombol **Run workflow** (kanan atas)
4. Pilih branch: `main`
5. Klik **Run workflow** (hijau)

Proses deploy ~5-8 menit.

## Setelah Deploy Selesai

**URL Production:** `https://support.meet-rc3id.id`

### Test endpoint:

```bash
# Health check
curl https://support.meet-rc3id.id/api/v1/ping

# Test webhook (harus return 401 jika token salah)
curl https://support.meet-rc3id.id/api/webhook/deploy

# Dashboard
open https://support.meet-rc3id.id/dashboard
```

## Monitoring Deploy

- **GitHub Actions log:** `https://github.com/Fitrah-Andhika-Ramadhan/Monitoring_IT/actions`
- **Hostinger file manager:** `hPanel → File Manager → domains/support.meet-rc3id.id/public_html/`

## Troubleshooting

| Error | Solusi |
|---|---|
| `git clone failed` | Repo harus public atau setup SSH key di Hostinger |
| `composer: command not found` | Hostinger biasanya punya di `~/bin/composer` atau pakai `php ~/composer.phar` |
| `npm: command not found` | Aktifkan Node.js di hPanel atau build lokal lalu upload `public/build/` |
| `Permission denied` | SSH ke Hostinger, jalankan `chmod -R 755 storage bootstrap/cache` |

---

**Next Deploy:** Tinggal push ke `main` → GitHub Actions otomatis deploy 🚀
