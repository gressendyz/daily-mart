# Daily Mart

Daily Mart adalah aplikasi pengelolaan minimarket untuk mencatat pengadaan, penerimaan barang, penjualan, dan retur ke vendor. Kartu Stok menampilkan riwayat mutasi dari transaksi tersebut. Setiap akun mendapat dashboard dan menu sesuai perannya.

Proyek ini dibuat untuk mata kuliah Pemrograman Basis Data (Praktikum). Aplikasi menggunakan Laravel, Blade, dan MySQL. Controller mengakses database dengan SQL langsung melalui facade `DB`. Proses transaksi menggunakan objek database seperti stored procedure dan trigger.

## Fitur dan hak akses

| Peran | Akses |
| --- | --- |
| Owner | Dashboard ringkasan operasional dan seluruh modul |
| Admin | Dashboard dan Data Master, meliputi Barang, Satuan, Vendor, User, Role, dan Margin Penjualan |
| Petugas Pengadaan | Dashboard, Pengadaan, dan Kartu Stok |
| Petugas Gudang | Dashboard, Penerimaan, Retur ke Vendor, dan Kartu Stok |
| Kasir | Dashboard, Penjualan, cetak nota, dan Kartu Stok |

Nomor transaksi ditampilkan dengan awalan modul, misalnya `PGD-000007`, `PNR-000010`, `PJL-000004`, dan `RTR-000002`.

## Menjalankan secara lokal

Siapkan PHP yang memenuhi syarat di `composer.json`, Composer, dan MySQL. Jika menggunakan Laragon, aktifkan MySQL dan buka terminal di folder proyek hasil clone.

1. Pasang dependensi dan buat konfigurasi lokal. Contoh berikut menggunakan PowerShell.

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

2. Buat database MySQL lokal dan impor dump SQL Daily Mart. Jika dump belum tersedia di repositori, minta salinan dari pengelola proyek. Gunakan dump yang memuat skema, view, function, stored procedure, trigger, serta data awal yang diperlukan untuk login dan demo.

3. Sesuaikan koneksi di `.env` dengan database lokal. Nama database di bawah ini adalah contoh.

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=daily_mart
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Jika konfigurasi proyek menggunakan Vite, pasang dan kompilasi aset frontend dengan `npm install` dan `npm run build`.

5. Jalankan aplikasi.

   ```powershell
   php artisan serve
   ```

   Buka [http://127.0.0.1:8000](http://127.0.0.1:8000) dan masuk dengan akun demo yang disiapkan pengelola proyek.

## Skenario demo

Gunakan satu barang aktif dan catat saldo awalnya. Pastikan margin penjualan aktif sudah dikonfigurasi.

| Langkah | Peran | Hasil yang diharapkan |
| --- | --- | --- |
| Buat pengadaan 10 unit | Petugas Pengadaan | Pengadaan muncul di dashboard Gudang. |
| Terima 6 unit | Petugas Gudang | Stok bertambah 6 dan 4 unit masih menunggu penerimaan. |
| Jual 2 unit dan cetak nota | Kasir | Stok berkurang 2. Tombol **Cetak Nota** membuka dialog cetak browser. |
| Retur 1 unit dari penerimaan tadi | Petugas Gudang | Stok berkurang 1 dan mutasi tercatat sebagai **Retur ke Vendor**. |
| Periksa Dashboard dan Kartu Stok | Owner | Penjualan baru tampil dan saldo akhir bertambah 3 unit dari saldo awal. |
