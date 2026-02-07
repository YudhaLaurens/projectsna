# 🚀 Panduan Deploy Step-by-Step ke Railway

## 📌 Persiapan Awal

### 1. Download & Extract File
- Download folder aplikasi `laravel-railway-app`
- Extract ke folder di komputer Anda
- Buka terminal/command prompt di folder tersebut

### 2. Install Git (jika belum ada)
- Windows: Download dari https://git-scm.com
- Mac: `brew install git`
- Linux: `sudo apt install git`

### 3. Buat Akun Railway
- Kunjungi https://railway.app
- Klik "Login"
- Pilih "Login with GitHub"
- Authorize Railway

---

## 🔧 Cara Deploy (Langkah demi Langkah)

### **OPSI A: Deploy via GitHub (Recommended)**

#### Step 1: Buat Repository di GitHub
1. Login ke GitHub (https://github.com)
2. Klik tombol "+" di pojok kanan atas
3. Pilih "New repository"
4. Isi form:
   - Repository name: `laravel-task-manager`
   - Description: `Laravel Task Manager App`
   - Visibility: Public
   - **JANGAN** centang "Add a README file"
5. Klik "Create repository"

#### Step 2: Push Code ke GitHub
Buka terminal di folder `laravel-railway-app`, lalu jalankan:

```bash
# Initialize git
git init

# Add all files
git add .

# Commit
git commit -m "Initial commit - Laravel Task Manager"

# Add remote (ganti USERNAME dengan username GitHub Anda)
git remote add origin https://github.com/USERNAME/laravel-task-manager.git

# Push to GitHub
git branch -M main
git push -u origin main
```

#### Step 3: Deploy di Railway

**3.1. Buat Project Baru**
1. Buka https://railway.app/dashboard
2. Klik "New Project"
3. Pilih "Deploy from GitHub repo"
4. Cari dan pilih repository `laravel-task-manager`
5. Klik "Deploy Now"

Railway akan mulai build dan deploy aplikasi Anda!

**3.2. Tambahkan Database MySQL**
1. Di halaman project Railway, klik tombol "New" atau "+ New"
2. Pilih "Database"
3. Pilih "Add MySQL"
4. Database akan otomatis dibuat dalam beberapa detik

**3.3. Link Database ke Aplikasi**
Railway akan otomatis mendeteksi bahwa aplikasi Laravel membutuhkan database.

**3.4. Setup Environment Variables**
1. Klik pada service "laravel-task-manager" (bukan database)
2. Pilih tab "Variables"
3. Klik "RAW Editor"
4. Paste konfigurasi berikut:

```env
APP_NAME=Laravel Task Manager
APP_ENV=production
APP_KEY=base64:WILL_BE_GENERATED_AUTOMATICALLY
APP_DEBUG=false
APP_URL=https://your-app.railway.app

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQL_HOST}}
DB_PORT=${{MySQL.MYSQL_PORT}}
DB_DATABASE=${{MySQL.MYSQL_DATABASE}}
DB_USERNAME=${{MySQL.MYSQL_USER}}
DB_PASSWORD=${{MySQL.MYSQL_PASSWORD}}

SESSION_DRIVER=file
SESSION_LIFETIME=120

CACHE_DRIVER=file
```

5. Klik "Update Variables"

**PENTING**: 
- Railway akan otomatis replace `${{MySQL.MYSQL_HOST}}` dengan nilai sebenarnya dari database
- Untuk `APP_KEY`, Railway akan generate otomatis saat deployment

**3.5. Generate APP_KEY (jika belum ada)**
1. Klik tab "Deployments"
2. Klik deployment yang sedang berjalan
3. Klik "View Logs"
4. Cari di logs apakah ada error tentang APP_KEY
5. Jika ada, jalankan command berikut di Railway Shell:
   - Klik tab "Settings"
   - Scroll ke "Service"
   - Klik "Connect"
   - Jalankan: `php artisan key:generate --show`
   - Copy key yang di-generate
   - Masukkan ke environment variable `APP_KEY`

**3.6. Generate Public URL**
1. Klik tab "Settings"
2. Scroll ke bagian "Networking"
3. Klik "Generate Domain"
4. Railway akan memberikan domain publik (contoh: `laravel-task-manager-production-xxxx.up.railway.app`)

**3.7. Update APP_URL**
1. Copy domain yang baru di-generate
2. Kembali ke tab "Variables"
3. Update `APP_URL` dengan domain tersebut (tambahkan https://)
4. Contoh: `APP_URL=https://laravel-task-manager-production-xxxx.up.railway.app`

#### Step 4: Tunggu Deployment Selesai
1. Klik tab "Deployments"
2. Lihat progress deployment
3. Tunggu sampai status berubah menjadi "SUCCESS" (biasanya 3-5 menit)

#### Step 5: Test Aplikasi
1. Klik domain publik yang sudah di-generate
2. Aplikasi akan terbuka di browser
3. Test semua fitur:
   - Tambah task
   - Edit task
   - Mark as complete
   - Delete task

---

### **OPSI B: Deploy via Railway CLI**

#### Step 1: Install Railway CLI

**Windows (PowerShell):**
```powershell
iwr https://railway.app/install.ps1 | iex
```

**macOS/Linux:**
```bash
curl -fsSL https://railway.app/install.sh | sh
```

#### Step 2: Login ke Railway
```bash
railway login
```

Browser akan terbuka untuk autentikasi.

#### Step 3: Initialize Project
```bash
cd laravel-railway-app
railway init
```

Pilih "Create new project" dan beri nama.

#### Step 4: Add MySQL Database
```bash
railway add
```

Pilih "MySQL" dari menu.

#### Step 5: Set Environment Variables
```bash
railway variables set APP_NAME="Laravel Task Manager"
railway variables set APP_ENV=production
railway variables set APP_DEBUG=false
```

#### Step 6: Deploy
```bash
railway up
```

#### Step 7: Generate Domain
```bash
railway domain
```

#### Step 8: Open in Browser
```bash
railway open
```

---

## ✅ Checklist Post-Deployment

Setelah deployment selesai, pastikan:

- [ ] Aplikasi bisa diakses via URL publik
- [ ] Database terhubung (tidak ada error connection)
- [ ] Migration berhasil dijalankan
- [ ] Bisa membuat task baru
- [ ] Bisa edit task
- [ ] Bisa delete task
- [ ] Bisa toggle status task
- [ ] CSS tampil dengan benar
- [ ] No errors di browser console

---

## 🔍 Monitoring & Debugging

### Melihat Logs
**Via Dashboard:**
1. Buka Railway Dashboard
2. Pilih project Anda
3. Klik service aplikasi
4. Pilih tab "Deployments"
5. Klik deployment terbaru
6. Klik "View Logs"

**Via CLI:**
```bash
railway logs
```

### Melihat Database
**Via Railway Dashboard:**
1. Klik service MySQL
2. Pilih tab "Data"
3. Anda bisa melihat tables dan data

**Via CLI:**
```bash
railway run mysql -u root -p
```

### Redeploy Aplikasi
**Via Dashboard:**
1. Buka service aplikasi
2. Tab "Deployments"
3. Klik "..." pada deployment terakhir
4. Pilih "Redeploy"

**Via CLI:**
```bash
railway up
```

---

## 🐛 Common Issues & Solutions

### Issue 1: "Application Error" atau Error 500

**Solusi:**
1. Cek logs untuk melihat error detail
2. Pastikan APP_KEY sudah di-set
3. Pastikan semua environment variables benar
4. Redeploy aplikasi

### Issue 2: Database Connection Failed

**Solusi:**
1. Pastikan MySQL service running
2. Cek environment variables database
3. Pastikan menggunakan reference variables `${{MySQL.MYSQL_HOST}}`
4. Restart service

### Issue 3: Migration Failed

**Solusi:**
```bash
# Via CLI
railway run php artisan migrate:fresh --force

# Via Dashboard
# Redeploy aplikasi, migration akan otomatis dijalankan
```

### Issue 4: White Screen atau Blank Page

**Solusi:**
1. Cek browser console untuk JavaScript errors
2. Cek APP_URL sudah benar
3. Cek nginx logs
4. Clear browser cache

### Issue 5: CSS Tidak Muncul

**Solusi:**
1. Pastikan APP_URL menggunakan HTTPS
2. Hard refresh browser (Ctrl+Shift+R)
3. Cek network tab di browser DevTools

---

## 📊 Monitoring Aplikasi

### Resource Usage
1. Buka Railway Dashboard
2. Pilih project
3. Tab "Metrics"
4. Lihat CPU, Memory, Network usage

### Uptime Monitoring
Railway otomatis memonitor uptime aplikasi Anda.

---

## 🔄 Update Aplikasi

### Jika Ada Perubahan Code:

**Via GitHub:**
1. Edit code di local
2. Commit changes:
   ```bash
   git add .
   git commit -m "Update feature X"
   git push
   ```
3. Railway akan otomatis detect dan redeploy

**Via CLI:**
```bash
# Edit code
# Then deploy
railway up
```

---

## 💡 Tips & Best Practices

1. **Always Use Environment Variables**
   - Jangan hardcode sensitive data
   - Gunakan Railway variables

2. **Monitor Logs Regularly**
   - Check errors
   - Monitor performance

3. **Use Database Backups**
   - Railway provides automatic backups
   - Export data regularly

4. **Enable HTTPS**
   - Railway provides SSL by default
   - Always use HTTPS URLs

5. **Version Control**
   - Always commit changes to Git
   - Use meaningful commit messages

6. **Test Locally First**
   - Test changes di local environment
   - Baru push ke production

---

## 📞 Support & Resources

- Railway Docs: https://docs.railway.app
- Laravel Docs: https://laravel.com/docs
- Railway Discord: https://discord.gg/railway
- Railway Support: support@railway.app

---

**Selamat! Aplikasi Laravel Anda sekarang sudah live di internet! 🎉**
