# Tugas Pertemuan 12 — Validation Advanced, Bulk Delete & Export CSV

**Nama:** Inf-R  
**Mata Kuliah:** Pemrograman Web  

---

## 📋 Tugas

### Tugas 1: Validation Rules Advanced (30%)

**Custom Rule:** `app/Rules/KodeBukuFormat.php`
- Format valid: `BK-[A-Z]{2,4}-\d{3}`
- Contoh: `BK-PROG-001`, `BK-DB-002`, `BK-WEB-010`

**Conditional Validation** (di `StoreBukuRequest` & `UpdateBukuRequest`):
- Jika kategori "Programming" → bahasa harus "Inggris"
- Jika tahun terbit < 2000 → stok maksimal 5

**Custom Error Messages:**
- Semua pesan error dalam Bahasa Indonesia

**Form Requests:**
- `app/Http/Requests/StoreBukuRequest.php`
- `app/Http/Requests/UpdateBukuRequest.php`

---

### Tugas 2: Bulk Delete Operations (35%)

**Route:** `POST /buku/bulk-delete`  
**Method:** `BukuController@bulkDelete`

Fitur:
- Checkbox per buku di halaman index
- Select All checkbox
- Tombol "Hapus yang Dipilih" aktif hanya jika ada yang dipilih
- Konfirmasi sebelum hapus

---

### Tugas 3: Export Buku ke CSV (35%)

**Route:** `GET /buku/export`  
**Method:** `BukuController@export`

Kolom CSV:
`Kode Buku | Judul | Kategori | Pengarang | Penerbit | Tahun | Bahasa | ISBN | Harga | Stok`

---

## Cara Menjalankan

```bash
# 1. Copy file ke project Laravel
# 2. Jalankan migration untuk menambah kolom baru
php artisan migrate

# 3. Jalankan server
php artisan serve
```

| URL | Keterangan |
|-----|-----------|
| `/buku` | Index + Bulk Delete + Export CSV |
| `/buku/create` | Form tambah buku dengan validasi |
| `/buku/{id}/edit` | Form edit buku dengan validasi |
| `/buku/export` | Download CSV |

---

## Struktur File

```
├── app/
│   ├── Http/
│   │   ├── Controllers/BukuController.php
│   │   └── Requests/
│   │       ├── StoreBukuRequest.php
│   │       └── UpdateBukuRequest.php
│   ├── Models/Buku.php
│   └── Rules/KodeBukuFormat.php
├── database/migrations/
│   └── ..._add_extra_fields_to_buku_table.php
├── resources/views/buku/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
└── routes/web.php
```
