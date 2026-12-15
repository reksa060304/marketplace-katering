# Marketplace Katering

Aplikasi web yang mempertemukan katering (merchant) dengan kantor (customer).
Dibuat dengan Laravel (tanpa starter kit / admin builder), PostgreSQL, Blade, dan Tailwind CSS CDN.

## Fitur
- Registrasi dan login manual, akses dipisah dengan middleware `CheckRole`
- Merchant: profil, CRUD menu dengan foto, daftar order dan invoice
- Kantor: pencarian menu (lokasi, jenis, kata kunci), checkout, riwayat dan invoice
- Order dan invoice disimpan atomik dengan `DB::transaction()`

## Menjalankan
Butuh PHP 8.3+ (dengan `pdo_pgsql`), Composer, PostgreSQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
# isi DB_* di .env dan buat database marketplace_katering
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Set juga `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync` di `.env`.

Alternatif tanpa migrate: impor `database/database.sql`:
`psql -U postgres -d marketplace_katering -f database/database.sql`

## Akun demo (password: password123)
| Role | Email |
|---|---|
| Merchant | merchant@demo.test |
| Merchant | merchant2@demo.test |
| Kantor | customer@demo.test |
