# Mini Project – RS Delta Surya (Peresepan Obat)

## Requirement
- PHP 8.2+
- Composer
- Node.js 18+ & npm
- Database: PostgreSQL / MySQL / SQLite

## Setup Cepat
1) Install dependency
```bash
composer install
npm install
```

2) Copy env + generate key
```bash
cp .env.example .env
php artisan key:generate
```

3) Set database di `.env` (contoh PostgreSQL)
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=delta_surya
DB_USERNAME=postgres
DB_PASSWORD=secret
```

## Set ENV DELTA_SURYA_*
Isi di `.env`:
```env
DELTA_SURYA_BASE_URL=http://recruitment.rsdeltasurya.com/api/v1/
DELTA_SURYA_EMAIL=your_email@example.com
DELTA_SURYA_PASSWORD=your_password
```

## Migration + Seeder
```bash
php artisan migrate --seed
```

## Run (Dev)
Terminal 1:
```bash
php artisan serve --port=8080
```

Terminal 2:
```bash
npm run dev
```

## Akun Dummy (Seeder)
- Dokter: `doctor@example.com` / `password`
- Apoteker: `pharmacist@example.com` / `password`

## Catatan
- Pastikan Set ENV DELTA_SURYA_* ketiga variabel ini terisi dengan benar, agar service integrasi API bisa berjalan lancar.
