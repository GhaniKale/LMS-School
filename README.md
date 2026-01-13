# LMS School (Laravel 11 + Blade)

Website LMS sederhana dengan role Admin, Guru, dan Siswa.

## Setup Cepat

1) Install dependency:
```bash
composer install
npm install
```

2) Salin env dan generate key:
```bash
cp .env.example .env
php artisan key:generate
```

3) Jalankan migrasi + seeder:
```bash
php artisan migrate --seed
```

4) Jalankan Vite dan server:
```bash
npm run dev
php artisan serve
```

## Akun Demo

- Admin: `admin@example.test` / `password`
- Guru: `guru@example.test` / `password`
- Siswa: `murid@example.test` / `password`

## Route Utama

- `/dashboard` otomatis redirect sesuai role.
- Admin: `/admin/dashboard`
- Guru: `/guru/dashboard`
- Siswa: `/siswa/dashboard`

## Catatan

- Default DB menggunakan SQLite (file `database/database.sqlite`).
- Untuk MySQL, ubah `DB_CONNECTION` di `.env`.
