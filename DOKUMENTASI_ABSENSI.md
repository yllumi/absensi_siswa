# Sistem Absensi Siswa - CodeIgniter 4

Sistem absensi siswa per hari yang dibangun menggunakan CodeIgniter 4 dengan fitur CRUD lengkap.

## Fitur Utama

1. **CRUD Absensi**
   - Tambah absensi individual
   - Edit absensi
   - Hapus absensi
   - Lihat detail absensi
   - Filter berdasarkan tanggal dan kelas

2. **Absensi Massal**
   - Input absensi untuk seluruh siswa dalam satu kelas sekaligus
   - Set status massal (semua hadir, tidak hadir, dll)

3. **Laporan Absensi**
   - Laporan kehadiran per periode
   - Statistik kehadiran siswa
   - Filter berdasarkan kelas dan tanggal

## Struktur Database

### Tabel Kelas
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- nama_kelas (VARCHAR 100)
- created_at (DATETIME)
- updated_at (DATETIME)
```

### Tabel Siswa
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- nama (VARCHAR 100)
- nis (VARCHAR 20, UNIQUE)
- kelas_id (INT, FOREIGN KEY ke tabel kelas)
- created_at (DATETIME)
- updated_at (DATETIME)
```

### Tabel Absensi
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- siswa_id (INT, FOREIGN KEY ke tabel siswa)
- tanggal (DATE)
- status (ENUM: 'hadir', 'tidak_hadir', 'izin', 'sakit')
- keterangan (TEXT, nullable)
- created_at (DATETIME)
- updated_at (DATETIME)
- UNIQUE KEY (siswa_id, tanggal) // Mencegah duplikasi absensi
```

## File-file yang Dibuat

### Migrations
1. `app/Database/Migrations/2025-10-24-072801_CreateKelasTable.php`
2. `app/Database/Migrations/2025-10-24-072832_CreateSiswaTable.php`
3. `app/Database/Migrations/2025-10-24-072900_CreateAbsensiTable.php`

### Models
1. `app/Models/KelasModel.php`
   - Validasi nama kelas
   - Relasi ke siswa
   
2. `app/Models/SiswaModel.php`
   - Validasi nama, NIS, kelas
   - Relasi ke kelas dan absensi
   - Method getSiswaWithKelas()
   
3. `app/Models/AbsensiModel.php`
   - Validasi siswa, tanggal, status
   - Relasi ke siswa
   - Method getAbsensiWithDetails()
   - Method getAbsensiSummary()
   - Method hasAttendanceToday()

### Controller
`app/Controllers/AbsensiController.php`

**Methods:**
- `index()` - Menampilkan daftar absensi dengan filter
- `create()` - Form tambah absensi
- `store()` - Menyimpan absensi baru
- `show($id)` - Detail absensi
- `edit($id)` - Form edit absensi
- `update($id)` - Update absensi
- `delete($id)` - Hapus absensi
- `summary()` - Laporan absensi
- `bulkCreate()` - Form absensi massal
- `bulkStore()` - Simpan absensi massal

### Views
1. `app/Views/layout/main.php` - Layout utama dengan Bootstrap 5
2. `app/Views/absensi/index.php` - Daftar absensi
3. `app/Views/absensi/create.php` - Form tambah absensi
4. `app/Views/absensi/edit.php` - Form edit absensi
5. `app/Views/absensi/show.php` - Detail absensi
6. `app/Views/absensi/bulk_create.php` - Form absensi massal
7. `app/Views/absensi/summary.php` - Laporan absensi

### Routes
`app/Config/Routes.php` - Routes untuk semua fitur absensi

### Seeders
1. `app/Database/Seeds/KelasSeeder.php` - Data sample kelas
2. `app/Database/Seeds/SiswaSeeder.php` - Data sample siswa

## Cara Instalasi

1. **Setup Database**
   ```bash
   # Buat database MySQL
   CREATE DATABASE absensi_db;
   ```

2. **Konfigurasi Environment**
   ```bash
   # Copy file .env
   cp env .env
   
   # Edit file .env dan sesuaikan konfigurasi database:
   database.default.hostname = localhost
   database.default.database = absensi_db
   database.default.username = root
   database.default.password = your_password
   database.default.DBDriver = MySQLi
   ```

3. **Jalankan Migration**
   ```bash
   php spark migrate
   ```

4. **Jalankan Seeder (Opsional)**
   ```bash
   php spark db:seed KelasSeeder
   php spark db:seed SiswaSeeder
   ```

5. **Jalankan Server**
   ```bash
   php spark serve
   ```

6. **Akses Aplikasi**
   Buka browser dan akses: `http://localhost:8080/absensi`

## Fitur Keamanan

1. **Validasi Input**
   - Semua input divalidasi di level model dan controller
   - Prevent SQL injection dengan menggunakan Query Builder
   - XSS protection dengan htmlspecialchars()

2. **Unique Constraint**
   - Satu siswa hanya bisa absen sekali per hari
   - NIS siswa harus unique

3. **Foreign Key Constraints**
   - Referential integrity antara tabel

## Status Absensi

- **Hadir** - Siswa masuk sekolah
- **Tidak Hadir** - Siswa tidak masuk tanpa keterangan
- **Izin** - Siswa tidak masuk dengan izin
- **Sakit** - Siswa tidak masuk karena sakit

## Fitur Tambahan

1. **Filter dan Pencarian**
   - Filter berdasarkan tanggal
   - Filter berdasarkan kelas
   - Kombinasi filter

2. **Absensi Massal**
   - Set status untuk seluruh kelas sekaligus
   - Tombol quick action (semua hadir, dll)

3. **Laporan**
   - Summary kehadiran per periode
   - Persentase kehadiran
   - Export data (bisa dikembangkan)

4. **UI/UX**
   - Responsive design dengan Bootstrap 5
   - Icons dari Bootstrap Icons
   - Alert notifications
   - Confirmation dialogs

## Pengembangan Lanjutan

Fitur yang bisa ditambahkan:
1. Authentication dan authorization
2. Export laporan ke PDF/Excel
3. Dashboard dengan grafik
4. Notifikasi email/SMS
5. API endpoints
6. Multi-tenant untuk beberapa sekolah
7. Backup dan restore data
8. Audit trail

## Struktur URL

- `GET /absensi` - Daftar absensi
- `GET /absensi/create` - Form tambah absensi
- `POST /absensi` - Simpan absensi baru
- `GET /absensi/{id}` - Detail absensi
- `GET /absensi/{id}/edit` - Form edit absensi
- `PUT /absensi/{id}` - Update absensi
- `DELETE /absensi/{id}/delete` - Hapus absensi
- `GET /absensi/summary` - Laporan absensi
- `GET /absensi/bulk-create` - Form absensi massal
- `POST /absensi/bulk-store` - Simpan absensi massal