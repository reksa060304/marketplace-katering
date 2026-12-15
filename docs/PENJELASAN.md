# Penjelasan untuk Interview dan Live Coding

## Alur sebuah request (contoh: checkout)
1. `routes/web.php`: `POST /customer/checkout/{menu}`
2. Middleware `auth` lalu `role:customer`
3. `CheckoutRequest` memvalidasi porsi dan tanggal
4. `Customer\OrderController@store` menjalankan `DB::transaction`
5. Model `Order` dan `Invoice` menyimpan data
6. Redirect ke `customer.orders.show`, yang memakai `<x-invoice-detail>`

## Pertanyaan yang mungkin muncul
| Pertanyaan | Jawaban |
|---|---|
| Kenapa Form Request? | Validasi terpisah dari controller dan otomatis redirect dengan pesan error. |
| Apa gunanya `session()->regenerate()`? | Mencegah session fixation. |
| Bagaimana mencegah CSRF, XSS, SQL injection? | `@csrf`, output `{{ }}` yang di-escape, dan query builder dengan parameter binding. |
| Bagaimana jika merchant mengubah ID di URL? | `ensureOwner` dan `abort_unless` mengembalikan 403. |
| Kenapa harga tidak dikirim dari form? | Input dari browser bisa dimanipulasi. |
| Apa yang terjadi jika pembuatan invoice gagal? | Exception membuat transaksi rollback, order ikut batal, error dicatat di log. |
| Apa itu N+1? | Satu query daftar ditambah satu query per baris. Dicegah dengan `with()`. |
| Kenapa `scopeFilter`? | Logika pencarian terkumpul di model dan controller tetap ringkas. |
| Keterbatasan? | Satu order satu menu; belum ada pembayaran dan ubah status; nama menu dan profil di invoice mengikuti data terbaru. |

## Latihan live coding
1. Filter harga maksimum: tambah rule `max_price` di `CatalogController`, `when()` di `scopeFilter`, dan input di `catalog.blade.php`.
2. Tombol "Tandai Lunas" untuk merchant: route `PATCH`, method controller, cek kepemilikan, form di halaman order.
3. Minimal porsi 10: ubah rule di `CheckoutRequest` dan atribut `min` di form.
