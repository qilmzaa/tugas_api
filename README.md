# Data Users dari JSON API (PHP + MySQL / XAMPP)

## Struktur file
```
tugas_api/
├── database.sql        # skema database data_api + tabel users
├── import.php          # ambil data dari JSONPlaceholder lalu insert ke tabel users
├── index.html          # tampilan tabel + tambah/ubah/hapus + pagination
└── api/
    ├── config.php      # koneksi PDO + helper JSON
    ├── data_json.php   # GET  -> semua user dalam JSON
    ├── crud.php        # POST/PUT/DELETE -> tambah/ubah/hapus
    └── dummy.php       # tambah data dummy (uji pagination)
```

## Cara menjalankan
1. Buka **XAMPP Control Panel** → **Start** pada **Apache** dan **MySQL**.
2. Import database (pilih salah satu):
   - phpMyAdmin → Import → pilih `database.sql`, atau
   - CMD: `C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\tugas_api\database.sql`
3. Isi data awal (10 user dari JSONPlaceholder):
   - buka `http://localhost/tugas_api/import.php`, atau
   - CMD: `php C:\xampp\htdocs\tugas_api\import.php`
4. Buka halaman: `http://localhost/tugas_api/index.html`

## URL API
- `http://localhost/tugas_api/api/data_json.php` — semua user (JSON)
- `http://localhost/tugas_api/api/crud.php` — POST tambah, PUT ubah, DELETE hapus
- `http://localhost/tugas_api/api/dummy.php?count=10` — tambah data dummy

> Jika isi folder ini dipindah langsung ke `C:\xampp\htdocs\`, maka URL-nya menjadi
> `http://localhost/api/data_json.php` dst., dan ubah baris di `index.html`:
> `var API_BASE = 'http://localhost/api';`

## Contoh pemakaian crud.php
```bash
# tambah
curl -X POST http://localhost/tugas_api/api/crud.php -H "Content-Type: application/json" \
     -d '{"name":"Budi","username":"budi","email":"budi@mail.com",
          "address":{"street":"Jl. Merdeka","suite":"No 1","city":"Depok","zipcode":"16411"}}'

# ubah (id=5)
curl -X PUT "http://localhost/tugas_api/api/crud.php?id=5" -H "Content-Type: application/json" \
     -d '{"name":"Budi2","username":"budi","email":"budi@mail.com",
          "address":{"street":"Jl. Baru","suite":"No 2","city":"Bogor","zipcode":"16111"}}'

# hapus (id=5)
curl -X DELETE "http://localhost/tugas_api/api/crud.php?id=5"
```

## Pagination
JSONPlaceholder hanya punya 10 user. Untuk menguji pagination (15 data/halaman),
klik tombol **TAMBAH DATA DUMMY (uji pagination)** di halaman, atau buka
`http://localhost/tugas_api/api/dummy.php?count=10`.
# tugas_api
