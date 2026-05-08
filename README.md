# Warehouse Management System

Sistem manajemen gudang berbasis Laravel + Livewire.

## Fitur
- **Receiving** — Penerimaan barang dari supplier
- **Dispatching** — Pengeluaran/pengiriman barang
- **Stock Opname** — Penyesuaian stok fisik
- **Goods Management** — Master data barang & kategori
- **Supplier & Shipper** — Master data pemasok & jasa kirim
- **Role & Permission** — Super Admin dan Warehouse Admin
- **Laporan PDF** — Cetak laporan transaksi

## Tech Stack
- Laravel 9
- Livewire 2
- Spatie Permission
- SQLite (default) / MySQL
- Rappasoft Livewire Tables
- DomPDF

---

## Cara Install (SQLite)

### 1. Install dependencies
```bash
composer install
npm install
```

### 2. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Buat file SQLite
```bash
# Linux/Mac
touch database/database.sqlite

# Windows (di CMD)
type nul > database\database.sqlite
```

### 4. Migrate & Seed
```bash
php artisan migrate:fresh --seed
```

### 5. Build assets & jalankan server
```bash
npm run dev
# (buka terminal baru)
php artisan serve
```

### 6. Login
- **URL**: http://localhost:8000
- **Email**: `superadmin@example.com`
- **Password**: `password`

---

## Struktur Seeder

| Seeder | Isi |
|--------|-----|
| `UnitSeeder` | 10 satuan unit (pcs, box, kg, dll) |
| `RoleSeeder` | Role: Super Admin, Warehouse Admin |
| `PermissionSeeder` | Semua permission + assign ke role |
| `SuperAdminUserSeeder` | User login awal |
| `GoodsTransactionCategorySeeder` | Kategori Receiving & Dispatching (locked) |
| `GoodsCategorySeeder` | 5 kategori barang |
| `SupplierSeeder` | 4 supplier sample |
| `ShipperSeeder` | 5 jasa pengiriman |
| `GoodsSeeder` | 8 barang sample dengan stok |

---

## Role & Permission

### Super Admin
Akses penuh ke semua fitur.

### Warehouse Admin
- Bisa: lihat & buat transaksi, kelola barang, supplier, shipper
- Tidak bisa: hapus data, manage user, manage role/permission

---

## Troubleshooting

**Error: `SQLSTATE[HY000] [2002] No connection`**
→ Pastikan DB_CONNECTION=sqlite di .env dan file database/database.sqlite sudah ada.

**Error: `Class not found` saat seeding**
→ Jalankan `php artisan optimize:clear` dulu.

**Error: `Call to undefined method assignRole`**
→ Pastikan `RoleSeeder` dijalankan sebelum `SuperAdminUserSeeder`.

**Login gagal padahal password benar**
→ Jalankan `php artisan migrate:fresh --seed` ulang (password lama tidak di-hash).
