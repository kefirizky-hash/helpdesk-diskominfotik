# Dokumentasi Seeder User dan Level

## 3 Level Akses yang Tersedia

### 1. ADMIN

- **Code**: `admin`
- **Email**: admin@helpdesk.com
- **Password**: admin123
- **Akses**: Full access (create, read, update, delete)

### 2. TEKNISI

- **Code**: `teknisi`
- **Email**: teknisi@helpdesk.com
- **Password**: teknisi123
- **Akses**: Full access (create, read, update, delete)

### 3. USER

- **Code**: `user`
- **Email**: user@helpdesk.com
- **Password**: user123
- **Akses**: Read dan create (tidak bisa delete dan update)

## Cara Menjalankan Seeder

### 1. Jalankan semua seeder (termasuk seeder lainnya)

```bash
php artisan db:seed
```

### 2. Jalankan seeder tertentu

```bash
# Seeder untuk Level
php artisan db:seed --class=LevelSeeder

# Seeder untuk User
php artisan db:seed --class=UserSeeder
```

### 3. Fresh database dan jalankan seeder

```bash
# Hapus semua tabel dan jalankan migrate + seed
php artisan migrate:fresh --seed

# Atau dengan mode step
php artisan migrate:refresh --seed
```

## Struktur Seeder

### Level Seeder (LevelSeeder.php)

- Mengambil data dari file `database/seeders/backup/level.json`
- Membuat 4 level: root, admin, user, teknisi
- Setiap level memiliki akses permissions berbeda

### User Seeder (UserSeeder.php)

- Membuat 3 user dengan role berbeda
- Menggunakan `updateOrCreate()` agar dapat di-run berkali-kali tanpa error
- Password di-hash menggunakan bcrypt

## File JSON Level

File `database/seeders/backup/level.json` berisi konfigurasi level dengan structure:

```json
{
    "id": 2,
    "code": "admin",
    "name": "Administrator",
    "access": {
        "read": true,
        "create": true,
        "delete": true,
        "update": true
    }
}
```

Jika perlu menambah/mengubah akses permissions, edit file JSON tersebut.

## Catatan Penting

1. Password di-hash otomatis menggunakan bcrypt
2. Seeder dapat di-run berkali-kali tanpa error (menggunakan updateOrCreate)
3. Ketiga user akan dibuat dengan `access_group_id = 1`
4. Jika ingin menambah user baru, edit `UserSeeder.php`
