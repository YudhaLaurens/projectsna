# 📝 Dokumentasi Hosting Laravel Task Manager di Railway

## 📋 Daftar Isi
1. [Tentang Aplikasi](#tentang-aplikasi)
2. [Teknologi yang Digunakan](#teknologi-yang-digunakan)
3. [Fitur Aplikasi](#fitur-aplikasi)
4. [Persiapan](#persiapan)
5. [Cara Deploy ke Railway](#cara-deploy-ke-railway)
6. [Konfigurasi Database](#konfigurasi-database)
7. [Testing Aplikasi](#testing-aplikasi)
8. [Troubleshooting](#troubleshooting)

---

## 🎯 Tentang Aplikasi

**Laravel Task Manager** adalah aplikasi web manajemen tugas (To-Do List) yang dibangun menggunakan PHP Laravel dengan fitur lengkap CRUD (Create, Read, Update, Delete). Aplikasi ini mendemonstrasikan bagaimana cara hosting aplikasi Laravel di platform Railway dengan menggunakan Docker.

### Screenshot Aplikasi
- **Halaman Utama**: Menampilkan daftar semua task
- **Tambah Task**: Form untuk menambahkan task baru
- **Edit Task**: Form untuk mengedit task yang sudah ada
- **Status Task**: Toggle untuk menandai task sebagai selesai/belum selesai

---

## 🛠️ Teknologi yang Digunakan

### Backend
- **PHP 8.2**: Bahasa pemrograman utama
- **Laravel 10**: Framework PHP modern
- **MySQL**: Database relasional

### Frontend
- **Blade Template**: Template engine Laravel
- **CSS3**: Styling dengan gradient modern
- **Responsive Design**: Tampilan mobile-friendly

### DevOps
- **Docker**: Containerization
- **Nginx**: Web server
- **PHP-FPM**: FastCGI Process Manager
- **Supervisor**: Process manager untuk menjalankan multiple services
- **Railway**: Platform hosting cloud

---

## ✨ Fitur Aplikasi

### 1. **Manajemen Task**
   - ✅ Membuat task baru dengan judul dan deskripsi
   - ✅ Melihat daftar semua task
   - ✅ Mengedit task yang sudah ada
   - ✅ Menghapus task
   - ✅ Menandai task sebagai selesai/belum selesai

### 2. **User Interface**
   - 🎨 Desain modern dengan gradient warna purple
   - 📱 Responsive untuk mobile dan desktop
   - 🔔 Notifikasi sukses untuk setiap aksi
   - ⚡ Animasi smooth pada interaksi

### 3. **Database**
   - 💾 Penyimpanan persistent dengan MySQL
   - 🔄 Migration otomatis saat deploy
   - 🗄️ Struktur tabel yang terorganisir

---

## 📦 Persiapan

### Yang Anda Butuhkan:

1. **Akun Railway**
   - Daftar gratis di [railway.app](https://railway.app)
   - Dapat menggunakan akun GitHub untuk sign up

2. **Akun GitHub** (opsional tapi direkomendasikan)
   - Untuk menyimpan source code
   - Untuk integrasi dengan Railway

3. **Git** (terinstall di komputer)
   - Download dari [git-scm.com](https://git-scm.com)

---

## 🚀 Cara Deploy ke Railway

### **Metode 1: Deploy Langsung dari File Lokal**

#### Langkah 1: Persiapkan File Aplikasi
```bash
# Download/extract file aplikasi ke folder di komputer Anda
cd laravel-railway-app
```

#### Langkah 2: Inisialisasi Git Repository
```bash
# Inisialisasi git repository
git init

# Tambahkan semua file
git add .

# Commit perubahan
git commit -m "Initial commit - Laravel Task Manager"
```

#### Langkah 3: Push ke GitHub
```bash
# Buat repository baru di GitHub (melalui web interface)
# Kemudian jalankan:
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
git branch -M main
git push -u origin main
```

#### Langkah 4: Deploy di Railway

1. **Login ke Railway**
   - Buka [railway.app](https://railway.app)
   - Klik "Login" dan pilih "Login with GitHub"

2. **Buat Project Baru**
   - Klik "New Project"
   - Pilih "Deploy from GitHub repo"
   - Pilih repository yang baru Anda buat
   - Klik "Deploy Now"

3. **Tambahkan MySQL Database**
   - Di project Railway, klik "New"
   - Pilih "Database" → "Add MySQL"
   - Database akan otomatis dibuat

4. **Konfigurasi Environment Variables**
   - Klik service Laravel Anda
   - Pilih tab "Variables"
   - Tambahkan variable berikut:

   ```
   APP_NAME=Laravel Task Manager
   APP_ENV=production
   APP_KEY=base64:GENERATE_THIS_KEY
   APP_DEBUG=false
   APP_URL=https://your-app.railway.app
   
   DB_CONNECTION=mysql
   DB_HOST=${{MySQL.MYSQL_HOST}}
   DB_PORT=${{MySQL.MYSQL_PORT}}
   DB_DATABASE=${{MySQL.MYSQL_DATABASE}}
   DB_USERNAME=${{MySQL.MYSQL_USER}}
   DB_PASSWORD=${{MySQL.MYSQL_PASSWORD}}
   ```

5. **Generate APP_KEY**
   - Railway akan otomatis menjalankan deployment
   - Setelah selesai, buka "Settings" → "Deployment"
   - Klik "View Logs" untuk melihat proses deployment

6. **Akses Aplikasi**
   - Klik tab "Settings"
   - Scroll ke "Networking"
   - Klik "Generate Domain"
   - Domain publik Anda akan muncul (contoh: `yourapp.up.railway.app`)
   - Buka domain tersebut di browser

---

### **Metode 2: Deploy dengan Railway CLI**

#### Langkah 1: Install Railway CLI
```bash
# macOS/Linux
curl -fsSL https://railway.app/install.sh | sh

# Windows (PowerShell)
iwr https://railway.app/install.ps1 | iex
```

#### Langkah 2: Login ke Railway
```bash
railway login
```

#### Langkah 3: Inisialisasi Project
```bash
cd laravel-railway-app
railway init
```

#### Langkah 4: Tambahkan MySQL
```bash
railway add --database mysql
```

#### Langkah 5: Deploy
```bash
railway up
```

#### Langkah 6: Generate Domain
```bash
railway domain
```

---

## 🗄️ Konfigurasi Database

### Struktur Database

Aplikasi menggunakan tabel `tasks` dengan struktur:

```sql
CREATE TABLE tasks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### Migration Otomatis

Migration akan otomatis dijalankan saat deployment melalui script `railway-start.sh`:

```bash
php artisan migrate --force
```

### Cara Manual Menjalankan Migration

Jika perlu menjalankan migration manual:

1. Buka Railway Dashboard
2. Pilih service Laravel Anda
3. Klik "Settings" → "Deployment"
4. Scroll ke bawah dan klik "Deploy Trigger"
5. Pilih "Redeploy"

---

## 🧪 Testing Aplikasi

### 1. Test Halaman Utama
- Buka domain Railway Anda
- Seharusnya muncul halaman "Task Manager"
- Jika belum ada task, akan muncul pesan "No tasks yet!"

### 2. Test Membuat Task
- Klik tombol "➕ Add New Task"
- Isi form:
  - **Title**: "Belajar Laravel"
  - **Description**: "Memahami cara deploy Laravel ke Railway"
- Klik "✓ Create Task"
- Task baru akan muncul di halaman utama

### 3. Test Edit Task
- Klik tombol "✏️ Edit" pada task
- Ubah title atau description
- Klik "✓ Update Task"
- Perubahan akan tersimpan

### 4. Test Toggle Status
- Klik tombol "✓ Mark Complete"
- Task akan bergaris coret (completed)
- Klik "↩️ Mark Incomplete" untuk kembali

### 5. Test Delete Task
- Klik tombol "🗑️ Delete"
- Konfirmasi penghapusan
- Task akan terhapus dari database

---

## 🐛 Troubleshooting

### Error 500 - Internal Server Error

**Penyebab**: APP_KEY belum di-generate atau environment variables tidak lengkap

**Solusi**:
1. Cek Railway Logs: `railway logs`
2. Pastikan semua environment variables sudah diset
3. Generate APP_KEY baru jika perlu

### Database Connection Error

**Penyebab**: Koneksi ke MySQL gagal

**Solusi**:
1. Pastikan MySQL service sudah running di Railway
2. Cek environment variables database:
   ```
   DB_HOST=${{MySQL.MYSQL_HOST}}
   DB_PORT=${{MySQL.MYSQL_PORT}}
   DB_DATABASE=${{MySQL.MYSQL_DATABASE}}
   DB_USERNAME=${{MySQL.MYSQL_USER}}
   DB_PASSWORD=${{MySQL.MYSQL_PASSWORD}}
   ```
3. Redeploy aplikasi

### Migration Failed

**Penyebab**: Migration belum dijalankan atau ada error

**Solusi**:
1. Cek logs: `railway logs`
2. Redeploy aplikasi
3. Atau jalankan manual melalui Railway Shell:
   ```bash
   railway run php artisan migrate --force
   ```

### CSS Tidak Muncul

**Penyebab**: Asset tidak ter-load dengan benar

**Solusi**:
1. Cek APP_URL di environment variables
2. Pastikan menggunakan HTTPS
3. Clear browser cache

### Port 8080 Error

**Penyebab**: Railway menggunakan PORT environment variable

**Solusi**: Sudah di-handle dalam Dockerfile, nginx dikonfigurasi untuk listen di port 8080

---

## 📝 Catatan Penting

### Environment Variables Wajib
```
APP_NAME
APP_ENV
APP_KEY
APP_DEBUG
APP_URL
DB_CONNECTION
DB_HOST
DB_PORT
DB_DATABASE
DB_USERNAME
DB_PASSWORD
```

### File Penting
- `Dockerfile`: Konfigurasi Docker container
- `railway-start.sh`: Script untuk startup aplikasi
- `docker/nginx.conf`: Konfigurasi web server
- `docker/supervisord.conf`: Konfigurasi process manager

### Struktur Folder
```
laravel-railway-app/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── TaskController.php
│   └── Models/
│       └── Task.php
├── config/
├── database/
│   └── migrations/
├── docker/
│   ├── nginx.conf
│   ├── default.conf
│   └── supervisord.conf
├── public/
│   └── index.php
├── resources/
│   └── views/
│       ├── layouts/
│       └── tasks/
├── routes/
│   └── web.php
├── storage/
├── Dockerfile
├── railway-start.sh
└── composer.json
```

---

## 🎓 Penjelasan Manual vs DevOps

### **Manual Hosting**
- Setup server sendiri (VPS/dedicated server)
- Install PHP, MySQL, Nginx manual
- Konfigurasi satu per satu
- Update dan maintenance manual
- Scaling sulit

### **DevOps dengan Railway**
- ✅ Automated deployment
- ✅ Auto-scaling
- ✅ Managed database
- ✅ Zero-downtime deployment
- ✅ Built-in monitoring
- ✅ HTTPS otomatis
- ✅ Environment variable management
- ✅ Git-based workflow

### Keuntungan Menggunakan Docker
1. **Consistency**: Environment sama di local dan production
2. **Isolation**: Aplikasi terisolasi dalam container
3. **Portability**: Bisa di-deploy di platform manapun
4. **Scalability**: Mudah di-scale horizontal

---

## 📚 Referensi

- [Laravel Documentation](https://laravel.com/docs)
- [Railway Documentation](https://docs.railway.app)
- [Docker Documentation](https://docs.docker.com)
- [Nginx Documentation](https://nginx.org/en/docs)

---

## 👨‍💻 Developer Notes

### Local Development
```bash
# Install dependencies
composer install

# Copy .env
cp .env.example .env

# Generate key
php artisan key:generate

# Run migrations
php artisan migrate

# Start server
php artisan serve
```

### Database Seeding (Optional)
Anda bisa menambahkan sample data dengan membuat seeder:

```bash
php artisan make:seeder TaskSeeder
php artisan db:seed
```

---

## 📄 License

This project is open-source and available under the MIT License.

---

## 🙏 Acknowledgments

- Laravel Framework
- Railway Platform
- Docker Community
- Nginx Team

---

**Dibuat dengan ❤️ untuk pembelajaran DevOps dan Web Development**
