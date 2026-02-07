# 🔧 Railway Deployment Troubleshooting Guide

## ❌ Error: "The /var/www/bootstrap/cache directory must be present and writable"

### Penyebab:
Laravel memerlukan direktori `bootstrap/cache` untuk menyimpan compiled config dan routes. Error ini terjadi karena direktori belum dibuat atau tidak memiliki permission yang tepat.

### ✅ Solusi yang Sudah Diterapkan:

File aplikasi sudah diupdate dengan solusi berikut:

#### 1. **Dockerfile** sudah diperbaiki:
```dockerfile
# Create required directories with proper permissions
RUN mkdir -p /var/www/bootstrap/cache \
    /var/www/storage/framework/cache \
    /var/www/storage/framework/sessions \
    /var/www/storage/framework/views \
    /var/www/storage/logs \
    && chown -R www-data:www-data /var/www \
    && chmod -R 775 /var/www/storage \
    && chmod -R 775 /var/www/bootstrap/cache
```

#### 2. **railway-start.sh** sudah ditambahkan:
```bash
mkdir -p /var/www/bootstrap/cache
chmod -R 775 /var/www/bootstrap/cache
```

#### 3. **Struktur direktori** sudah lengkap dengan .gitignore

---

## 🚀 Cara Deploy Ulang (Setelah Fix):

### Option A: Via Railway Dashboard

1. **Download File Baru:**
   - Download ulang `laravel-railway-app.zip` yang sudah diperbaiki
   - Extract file

2. **Update GitHub Repository:**
   ```bash
   cd laravel-railway-app
   
   # Jika sudah ada git repo
   git add .
   git commit -m "Fix: Add bootstrap/cache directory and permissions"
   git push
   
   # Jika belum ada git repo
   git init
   git add .
   git commit -m "Initial commit with fixes"
   git remote add origin https://github.com/USERNAME/REPO.git
   git push -u origin main
   ```

3. **Railway Auto-Deploy:**
   - Railway akan otomatis detect perubahan dan redeploy
   - Atau manual redeploy: Service → Deployments → "Redeploy"

### Option B: Deploy Fresh

1. **Hapus Service Lama di Railway** (optional)
   - Settings → Danger → "Remove Service from Project"

2. **Deploy Baru:**
   - New Project → Deploy from GitHub repo
   - Pilih repository yang sudah diupdate
   - Add MySQL database
   - Set environment variables

---

## 📋 Checklist Sebelum Deploy:

- [ ] Struktur folder lengkap (bootstrap/cache, storage/*, dll)
- [ ] .gitignore ada di setiap folder storage
- [ ] Dockerfile sudah updated
- [ ] railway-start.sh executable (`chmod +x railway-start.sh`)
- [ ] composer.json ada
- [ ] .env.example ada

---

## 🔍 Verifikasi Setelah Deploy:

### 1. Cek Build Logs
Railway Dashboard → Service → Deployments → View Logs

**Yang harus SUKSES:**
```
✓ Initialization
✓ Build → Build image
✓ Deploy
```

### 2. Cek Runtime Logs
Harus muncul:
```
Creating required directories...
Setting permissions...
Running migrations...
Clearing and caching config...
Starting application...
```

### 3. Test Aplikasi
- Buka domain Railway
- Harus muncul halaman Task Manager
- Test create task

---

## 🐛 Error Lainnya & Solusi:

### Error: "Class not found"
**Solusi:**
```bash
# Di Railway, run command:
php artisan clear-compiled
composer dump-autoload
```

### Error: "Database connection failed"
**Solusi:**
- Pastikan MySQL service running
- Cek environment variables:
  ```
  DB_HOST=${{MySQL.MYSQL_HOST}}
  DB_PORT=${{MySQL.MYSQL_PORT}}
  DB_DATABASE=${{MySQL.MYSQL_DATABASE}}
  DB_USERNAME=${{MySQL.MYSQL_USER}}
  DB_PASSWORD=${{MySQL.MYSQL_PASSWORD}}
  ```

### Error: "APP_KEY not set"
**Solusi:**
```bash
# Generate key di Railway shell:
php artisan key:generate --show

# Copy output dan set di Variables:
APP_KEY=base64:xxxxxxxxxxxxx
```

### Error: "Migration failed"
**Solusi:**
```bash
# Di Railway shell:
php artisan migrate:fresh --force
```

### Error: "Permission denied"
**Solusi:**
- Redeploy aplikasi (Dockerfile sudah fix permission)
- Atau run di Railway shell:
  ```bash
  chmod -R 775 /var/www/storage
  chmod -R 775 /var/www/bootstrap/cache
  ```

---

## 💡 Best Practices:

### 1. **Selalu Test Locally Dulu**
```bash
# Test di local dengan Docker:
docker build -t laravel-app .
docker run -p 8080:8080 laravel-app

# Akses: http://localhost:8080
```

### 2. **Gunakan .env.example**
```bash
# Copy dan edit untuk local:
cp .env.example .env
php artisan key:generate
```

### 3. **Commit dengan Descriptive Message**
```bash
git commit -m "Fix: Add required Laravel directories for Railway deployment"
```

### 4. **Monitor Logs**
Selalu cek Railway logs setelah deploy untuk memastikan tidak ada error.

---

## 📞 Masih Bermasalah?

### Langkah Debugging:

1. **Download Logs:**
   - Railway Dashboard → Deployments → Download Logs

2. **Cek Full Error Message:**
   - Biasanya ada detail error di bawah pesan utama

3. **Cek File Structure:**
   ```bash
   # Di Railway shell:
   ls -la /var/www/bootstrap/cache
   ls -la /var/www/storage
   ```

4. **Cek Permissions:**
   ```bash
   ls -la /var/www
   ```

### Railway Shell Access:
- Service → Settings → Environment → "Open Shell"
- Jalankan commands untuk debug

---

## 📚 Resources:

- [Laravel Deployment Docs](https://laravel.com/docs/deployment)
- [Railway Docs](https://docs.railway.app)
- [Docker Laravel Best Practices](https://laravel.com/docs/sail)

---

**File sudah diperbaiki dan siap deploy ulang!** 🚀
