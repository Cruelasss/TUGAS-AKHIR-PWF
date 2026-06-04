# Panduan Struktur Tampilan UI (Bantu-Apa-Aja)

Dokumen ini memetakan di mana letak file-file HTML/Blade (*User Interface*) untuk masing-masing *Role* di aplikasi ini. Jika teman Anda atau UI/UX Designer ingin mengubah desain, warna, atau tata letak halaman tertentu, silakan mengedit file-file berikut.

Semua file antarmuka (UI) berada di dalam folder **`resources/views/`**.

---

## 1. Komponen Utama (Global Layouts)
File-file di bawah ini digunakan secara global oleh seluruh halaman di dalam aplikasi (membungkus dashboard Customer, Vendor, maupun Admin).

* **`resources/views/layouts/app.blade.php`**
  Ini adalah cangkang utama/kerangka HTML untuk seluruh halaman yang memerlukan login (Dashboard). Semua file CSS, font Google (Outfit/Inter), dan tag `<body>` utama dikelola di sini.
* **`resources/views/layouts/navigation.blade.php`**
  Ini adalah komponen **Navbar (Menu Atas)**. Di sini letaknya logo, menu navigasi, dan tombol "Log Out" atau Profile Dropdown.
* **`resources/views/welcome.blade.php`**
  Ini adalah halaman awal / *Landing Page* sebelum *user* melakukan Login.

---

## 2. Tampilan Customer (Pelanggan Jasa)
Customer adalah entitas yang mencari jasa. Jika ingin memoles pengalaman pelanggan, fokuslah pada file-file berikut:

* **`resources/views/dashboard.blade.php`**
  Ini adalah **Dashboard Utama Customer**.
  *Menampilkan:* Kartu saldo (Wallet), tombol "Top Up Dummy", dan daftar tiket "Permintaan Jasa" yang sedang dicari, dikerjakan, maupun selesai. Di sini juga terdapat tombol aksi Customer seperti Menerima Penawaran Vendor dan Melaporkan Sengketa (*Dispute*).
* **`resources/views/service_requests/create.blade.php`**
  Ini adalah halaman formulir **"Buat Permintaan Jasa"**.
  *Menampilkan:* Input Judul, Kategori Jasa, Kota, Alamat, dan Deskripsi detail kerusakan/kebutuhan pelanggan.

---

## 3. Tampilan Vendor (Penyedia Jasa)
Vendor memiliki halaman yang lebih kompleks karena mereka harus diseleksi sebelum bisa beroperasi.

* **`resources/views/vendor/register.blade.php`**
  Formulir pendaftaran profil bisnis. 
  *Penting:* Di bagian bawah file ini terdapat blok `<script>` JavaScript yang mengatur *AJAX Request* (Dropdown wilayah Provinsi, Kota, Kecamatan secara dinamis). Jangan menghapus *script* tersebut jika hanya ingin memoles UI-nya!
* **`resources/views/vendor/pending_verification.blade.php`**
  Ini adalah halaman **"Ruang Tunggu"** (Warning Screen) yang akan dilihat oleh Vendor jika akun mereka belum di-*approve* (disetujui) oleh Superadmin. 
* **`resources/views/vendor/dashboard.blade.php`**
  Ini adalah **Dashboard Utama Vendor (Job Board)** yang terbuka setelah mereka diverifikasi.
  *Menampilkan:* Daftar pekerjaan/request yang tersedia di sekitar mereka (*Open Jobs*), riwayat pekerjaan yang mereka tangani, form untuk mengajukan Penawaran Harga (*Bidding*), dan saldo dompet pendapatan mereka.

---

## 4. Tampilan Superadmin (Pengendali Sistem)
Superadmin adalah petugas utama pengelola aplikasi. Tampilannya sengaja dipisahkan demi keamanan data.

* **`resources/views/admin/dashboard.blade.php`**
  Ini adalah pusat kendali (*Control Panel*) Superadmin.
  Halaman ini terbagi menjadi dua seksi tabel utama:
  1. **Tabel Verifikasi Vendor:** Menampilkan vendor-vendor baru yang berstatus `pending` lengkap dengan tombol aksi "Approve" (Setujui) dan "Reject" (Tolak).
  2. **Tabel Penyelesaian Sengketa (Disputed Tasks):** Menampilkan pekerjaan yang dilaporkan bermasalah oleh Customer, dilengkapi dua tombol penengah yang sangat krusial yaitu: **"Refund Pelanggan"** dan **"Pencairan Paksa ke Vendor"**.

---

### Tips Pengembangan (Tailwind CSS)
Aplikasi ini di-styling menggunakan **Tailwind CSS**. Jika Anda mengubah warna atau menambah class baru, pastikan Anda sambil menjalankan perintah di terminal:
```bash
npm run dev
```
Perintah tersebut akan "mendengarkan" (watch) setiap perubahan Anda di file `.blade.php` dan otomatis meng-compile-nya.
