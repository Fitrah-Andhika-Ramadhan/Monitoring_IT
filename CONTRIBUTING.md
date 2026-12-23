# Panduan Kontribusi — RC3ID IT Work Hub

Dokumen ini adalah pintu masuk untuk kontributor baru.  
**Semua aturan Git lengkap ada di [`docs/GIT_CONVENTION.md`](docs/GIT_CONVENTION.md).**

---

## Ringkasan Cepat

### Branch
- Fitur/fix/docs/chore → branch dari `develop`, merge ke `develop` via PR
- Hotfix darurat → branch dari `main`, merge ke `main` + `develop`
- Tidak boleh push langsung ke `main` atau `develop`

### Commit — Conventional Commits
```
<type>(<scope>): <deskripsi singkat>
```
Type: `feat` `fix` `docs` `style` `refactor` `test` `chore` `ci` `hotfix` `revert`

Contoh:
```
feat(ticket): tambah filter prioritas di papan kanban
fix(uptime): perbaiki duplikasi notifikasi alert SSL
docs(prd): perbarui PRD v2.0
hotfix(ssl): perpanjang sertifikat career portal
```

### Pull Request
1. `git checkout develop && git pull origin develop`
2. `git checkout -b feat/nama-fitur`
3. Kerjakan → commit → push
4. Buka PR ke `develop` di GitHub
5. Minta review sebelum merge

---

Baca [`docs/GIT_CONVENTION.md`](docs/GIT_CONVENTION.md) untuk aturan lengkap: penamaan branch, format commit, checklist PR, aturan merge, tag rilis, file sensitif, dan branch protection.
