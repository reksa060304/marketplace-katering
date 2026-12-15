# Cara Menjalankan (Windows, terminal MSYS2)

1. Ekstrak zip ke `D:\marketplace-katering`, pilih **Replace / timpa** jika ditanya.
2. Di terminal:

```bash
cd /d/marketplace-katering
bash pasang.sh
export PATH="$PATH:/c/Program Files/PostgreSQL/17/bin"
psql -U postgres -h 127.0.0.1 -c "CREATE DATABASE marketplace_katering_test;"
php artisan config:clear
php artisan migrate:fresh --seed     # menghapus isi database lalu mengisi data demo
php artisan storage:link
php artisan test
php artisan serve
```

3. Buka http://127.0.0.1:8000. Akun demo ada di `README.md`.

Jika upload foto gagal, aktifkan `extension=fileinfo` di `php.ini`.

## Uji manual (15 menit)

- [ ] Daftar akun merchant baru, ubah profil
- [ ] Tambah menu dengan foto, edit, hapus
- [ ] Login kantor, cari berdasarkan lokasi dan jenis makanan
- [ ] Pesan menu, cek invoice di portal kantor
- [ ] Login merchant pemilik menu, cek order dan invoice
- [ ] Coba tampilan di lebar HP (F12, mode perangkat)

## File SQL (wajib dikumpulkan)

```bash
php artisan migrate:fresh --seed
"/c/Program Files/PostgreSQL/18/bin/pg_dump" -U postgres -h 127.0.0.1 --no-owner --no-privileges --inserts -f database/database.sql marketplace_katering
```

## GitHub (repository publik)

Buat repository kosong di GitHub, lalu:

```bash
git init
git add .
git status          # pastikan .env dan vendor/ TIDAK ada di daftar
git commit -m "Marketplace Katering"
git branch -M main
git remote add origin https://github.com/USERNAME/marketplace-katering.git
git push -u origin main
```

## Email
Kirim ke hrd@transindodata.com, cc shafirarecruitmenttdp@gmail.com,
subjek `Nama Lengkap_Hasil Tes`, sertakan link repository.
