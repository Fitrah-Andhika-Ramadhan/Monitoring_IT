# RC3ID IT Work Hub — Desktop Installer

**Version**: 1.0.0  
**Size**: 88.4 MB  
**Platform**: Windows 10/11 64-bit

---

## 📥 Download

**Installer**: `RC3ID IT Work Hub Setup 1.0.0.exe` (88.4 MB)

**Lokasi**: `desktop/dist/RC3ID IT Work Hub Setup 1.0.0.exe`

---

## ⚠️ Prerequisites

**WAJIB** install salah satu sebelum jalankan app:

### Option 1: XAMPP (Recommended)
- Download: https://www.apachefriends.org/
- Install dengan default settings
- PHP akan otomatis tersedia di `C:\xampp\php\php.exe`

### Option 2: Laragon
- Download: https://laragon.org/
- Install dengan default settings
- PHP akan otomatis ter-detect

### Option 3: PHP Standalone
- Download: https://windows.php.net/download/
- Extract ke folder (misal `C:\php`)
- Tambahkan ke PATH system

---

## 🚀 Cara Install

1. **Install prerequisite** (XAMPP/Laragon/PHP) terlebih dahulu
2. Double-click `RC3ID IT Work Hub Setup 1.0.0.exe`
3. Ikuti wizard instalasi:
   - Pilih lokasi instalasi (default: `C:\Program Files\RC3ID IT Work Hub`)
   - Create desktop shortcut ✓
   - Create start menu shortcut ✓
4. Klik **Install**
5. Setelah selesai → klik **Finish**
6. Buka aplikasi dari desktop shortcut atau Start Menu

---

## 🔧 Cara Kerja

### Auto-detect PHP
App akan otomatis mencari PHP di:
1. **System PATH** → `where php`
2. **XAMPP** → `C:\xampp\php\php.exe`
3. **Laragon** → `C:\laragon\bin\php\php-*\php.exe`

Jika tidak ada → error: *"PHP tidak ditemukan. Install XAMPP atau tambahkan PHP ke PATH."*

### Laravel Server
- App menjalankan `php artisan serve --port=8765`
- Akses via Electron browser internal (tidak buka browser external)
- Database: SQLite lokal di `%APPDATA%\RC3ID IT Work Hub\database.sqlite`

---

## 🐛 Troubleshooting

### Error: "PHP tidak ditemukan"
**Solusi:**
1. Install XAMPP: https://www.apachefriends.org/
2. Restart aplikasi
3. Jika masih error → cek XAMPP ter-install di `C:\xampp\php\php.exe`

### Error: "Port 8765 already in use"
**Solusi:**
1. Tutup instance RC3ID IT Work Hub yang lain
2. Atau kill process: `taskkill /F /IM php.exe`
3. Restart aplikasi

### App tidak buka / blank screen
**Solusi:**
1. Tutup app
2. Hapus cache: `%APPDATA%\RC3ID IT Work Hub\Cache`
3. Restart app

### Database error
**Solusi:**
1. Backup dulu: `%APPDATA%\RC3ID IT Work Hub\database.sqlite`
2. Hapus database lama
3. Restart app → database baru ter-create otomatis

---

## 📂 File Locations

| File | Lokasi |
|---|---|
| **Aplikasi** | `C:\Program Files\RC3ID IT Work Hub\` |
| **Database** | `%APPDATA%\RC3ID IT Work Hub\database.sqlite` |
| **Logs** | `%APPDATA%\RC3ID IT Work Hub\storage\logs\laravel.log` |
| **Cache** | `%APPDATA%\RC3ID IT Work Hub\Cache\` |

---

## 🔄 Update

### Manual Update
1. Download installer versi baru
2. Jalankan installer → akan auto-replace versi lama
3. Database tetap terjaga (di `%APPDATA%`)

### Auto-update (Coming Soon)
Fitur auto-update akan ditambahkan di versi mendatang.

---

## ❓ FAQ

### Apakah butuh internet?
**Tidak.** App berjalan 100% offline dengan SQLite lokal.

### Apakah bisa sync dengan web version?
**Tidak (saat ini).** Desktop app standalone. Web version: `https://support.meet-rc3id.id`

### Apakah XAMPP harus running?
**Tidak.** App hanya butuh `php.exe` dari XAMPP, tidak perlu Apache/MySQL running.

### Bagaimana cara uninstall?
- Control Panel → Programs → Uninstall `RC3ID IT Work Hub`
- Atau jalankan `C:\Program Files\RC3ID IT Work Hub\Uninstall RC3ID IT Work Hub.exe`

---

## 📊 System Requirements

| Requirement | Minimum | Recommended |
|---|---|---|
| **OS** | Windows 10 64-bit | Windows 11 64-bit |
| **RAM** | 2 GB | 4 GB |
| **Storage** | 500 MB free | 1 GB free |
| **PHP** | 8.2+ (via XAMPP/Laragon) | 8.3+ |
| **Screen** | 1024x768 | 1920x1080 |

---

## 🛠️ Build Info

- **Electron**: 36.0.0
- **Laravel**: 12.x
- **PHP**: 8.3+ (required, not bundled)
- **Database**: SQLite 3
- **UI**: Tailwind CSS v4 + Alpine.js

---

## 📝 Changelog

### Version 1.0.0 (2026-12-28)
- ✅ Initial release
- ✅ Auto-detect PHP dari system (XAMPP/Laragon/PATH)
- ✅ 9 modul: Dashboard, Tickets, Releases, Uptime, Security, Backups, IDP, Reports, Docs
- ✅ SQLite database
- ✅ Offline-first
- ✅ System tray integration
- ✅ Auto-start Laravel server

---

## 📞 Support

- **Developer**: Fitrah Andhika Ramadhan
- **Email**: fitrahramdhan31@gmail.com
- **GitHub**: https://github.com/Fitrah-Andhika-Ramadhan/Monitoring_IT
- **Web Version**: https://support.meet-rc3id.id

---

**Made with ❤️ for RC3ID UNPAD IT Team**
