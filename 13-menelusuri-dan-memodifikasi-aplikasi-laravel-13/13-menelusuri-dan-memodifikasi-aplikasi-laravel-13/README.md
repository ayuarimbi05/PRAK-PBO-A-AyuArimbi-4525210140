# Praktikum Sesi 13 – Menelusuri dan Memodifikasi Aplikasi Laravel 13

## Identitas Mahasiswa

- **Nama:** Ayu Arimbi
- **NPM:** 4525210140
- **Program Studi:** Informatika
- **Mata Kuliah:** Praktikum Pemrograman Berorientasi Objek (PBO)
- **Pertemuan:** 13

## Deskripsi Praktikum

Praktikum sesi 13 membahas tentang cara menelusuri, menjalankan, dan memodifikasi aplikasi menggunakan Laravel 13. Pada praktikum ini, mahasiswa mempelajari penerapan konsep Object Oriented Programming (OOP) di dalam framework Laravel serta memahami alur kerja aplikasi dari request hingga menghasilkan response.

Selain itu, praktikum ini juga melatih mahasiswa untuk menambahkan fitur baru, membuat custom exception, dan memahami penggunaan Service Container pada Laravel.

## Tujuan Praktikum

1. Menjalankan proyek Laravel dan memahami alur request HTTP.
2. Mengetahui penerapan konsep OOP pada framework Laravel.
3. Menambahkan fitur baru pada aplikasi Laravel.
4. Memahami penggunaan Service Container dan Dependency Injection.
5. Membandingkan struktur aplikasi Laravel dengan program yang dibuat pada praktikum sebelumnya.

## Teknologi yang Digunakan

- PHP
- Laravel 13
- Composer
- MySQL / MariaDB atau SQLite
- Visual Studio Code
- Postman
- Git dan GitHub

## Materi Praktikum

Beberapa materi yang dipelajari pada sesi ini:

1. Menjalankan aplikasi Laravel.
2. Menelusuri konsep OOP pada Laravel.
3. Memahami alur request dan response HTTP.
4. Menambahkan kolom bahasa pada tabel buku.
5. Membuat custom exception dengan method `render()`.
6. Memahami Service Container dan Dependency Injection.
7. Membandingkan kode Laravel dengan program hasil praktikum sebelumnya.

## Fitur yang Dikerjakan

- Menambahkan kolom bahasa pada data buku.
- Menambahkan validasi bahasa menggunakan Form Request.
- Menampilkan informasi bahasa pada respons API.
- Membuat query scope berdasarkan bahasa.
- Membuat custom exception untuk buku yang tidak dapat dipinjam.
- Menggunakan Service Container untuk mengganti implementasi repository.

## Struktur Folder

```text
sesi-13/
│
├── README.md
├── lembar-penelusuran.md
├── alur-request.md
├── container.md
└── perbandingan-dengan-punya-saya.md
```

## Cara Menjalankan Project

1. Masuk ke folder proyek Laravel.

```bash
cd studi-kasus/perpustakaan/03-laravel
```

2. Install dependency.

```bash
composer install
```

3. Buat file `.env`.

```bash
cp .env.example .env
```

4. Generate application key.

```bash
php artisan key:generate
```

5. Buat database SQLite apabila menggunakan SQLite.

```bash
touch database/database.sqlite
```

6. Jalankan migration dan seeder.

```bash
php artisan migrate --seed
```

7. Jalankan server Laravel.

```bash
php artisan serve
```

8. Buka API melalui browser atau Postman.

```text
http://localhost:8000/api/buku
```

## Kesimpulan

Melalui praktikum sesi 13 ini, mahasiswa dapat memahami bagaimana konsep OOP diterapkan dalam framework Laravel 13. Praktikum ini juga memberikan pengalaman dalam menjalankan, menelusuri, dan memodifikasi aplikasi Laravel dengan menambahkan fitur baru.

Dengan adanya praktikum ini, diharapkan mahasiswa dapat lebih memahami hubungan antara konsep OOP yang telah dipelajari sebelumnya dengan penerapannya dalam pengembangan aplikasi berbasis framework.

---

**Dibuat oleh:** Ayu Arimbi  
**NPM:** 4525210140  
**Program Studi:** Informatika  
**Universitas Pancasila**