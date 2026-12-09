# Web Service Wilayah (Laravel 13)

- Nama: Rizqy Alfian Maulana
- NIM: ISI-NIM-LENGKAP

## Perhitungan Nomor Provinsi

Dua digit terakhir NIM = 08 → 8 mod 38 = 8 → nomor provinsi = 8 + 1 = 9
→ Kepulauan Bangka Belitung (kode 19, singkatan BABEL).

## Endpoint City

| Method    | URL                              | Keterangan                                  |
| --------- | -------------------------------- | ------------------------------------------- |
| GET       | /api/cities                      | Daftar kota, 10 per halaman, urut code      |
| GET       | /api/provinces/{province}/cities | Daftar kota di satu provinsi                |
| GET       | /api/cities/{city}               | Detail kota beserta province                |
| POST      | /api/cities                      | Tambah kota                                 |
| PUT/PATCH | /api/cities/{city}               | Ubah kota                                   |
| DELETE    | /api/cities/{city}               | Hapus kota (409 jika masih punya kecamatan) |

## Endpoint District

| Method    | URL                          | Keterangan                                  |
| --------- | ---------------------------- | ------------------------------------------- |
| GET       | /api/districts               | Daftar kecamatan, 10 per halaman, urut code |
| GET       | /api/cities/{city}/districts | Daftar kecamatan di satu kota               |
| GET       | /api/districts/{district}    | Detail kecamatan beserta city               |
| POST      | /api/districts               | Tambah kecamatan                            |
| PUT/PATCH | /api/districts/{district}    | Ubah kecamatan                              |
| DELETE    | /api/districts/{district}    | Hapus kecamatan (soft delete)               |

## Menjalankan

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
