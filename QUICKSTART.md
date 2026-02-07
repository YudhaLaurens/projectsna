# ⚡ Quick Start Guide - Laravel Task Manager

## 🎯 Cara Tercepat Deploy ke Railway (5 Menit!)

### 1️⃣ Persiapan (1 menit)
- [ ] Akun GitHub: https://github.com/signup
- [ ] Akun Railway: https://railway.app (login with GitHub)
- [ ] Git terinstall di komputer

### 2️⃣ Upload Code ke GitHub (2 menit)

```bash
# 1. Buka terminal di folder laravel-railway-app
cd laravel-railway-app

# 2. Initialize Git
git init
git add .
git commit -m "Initial commit"

# 3. Buat repo di GitHub, lalu:
git remote add origin https://github.com/USERNAME/REPO-NAME.git
git branch -M main
git push -u origin main
```

### 3️⃣ Deploy di Railway (2 menit)

1. **Buka** https://railway.app/dashboard
2. **Klik** "New Project" → "Deploy from GitHub repo"
3. **Pilih** repository Anda → "Deploy Now"
4. **Klik** "New" → "Database" → "Add MySQL"
5. **Klik** service Laravel → "Settings" → "Networking" → "Generate Domain"

### 4️⃣ Set Environment Variables

Klik service Laravel → "Variables" → "RAW Editor" → Paste:

```
APP_NAME=Laravel Task Manager
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQL_HOST}}
DB_PORT=${{MySQL.MYSQL_PORT}}
DB_DATABASE=${{MySQL.MYSQL_DATABASE}}
DB_USERNAME=${{MySQL.MYSQL_USER}}
DB_PASSWORD=${{MySQL.MYSQL_PASSWORD}}
```

Klik "Update Variables"

### 5️⃣ Done! 🎉

- Tunggu 3-5 menit untuk deployment selesai
- Klik domain yang di-generate
- Aplikasi Anda sudah LIVE!

---

## 🔧 Troubleshooting Cepat

**Error 500?**
→ Cek logs: Railway → Service → Deployments → View Logs

**Database Error?**
→ Pastikan MySQL service running & variables benar

**White Screen?**
→ Hard refresh browser (Ctrl+Shift+R)

---

## 📚 Dokumentasi Lengkap

- README.md - Dokumentasi lengkap aplikasi
- DEPLOYMENT_GUIDE.md - Panduan deploy step-by-step

---

**Need Help?** Baca DEPLOYMENT_GUIDE.md untuk panduan detail!
