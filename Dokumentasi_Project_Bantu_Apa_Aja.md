# Laporan & Dokumentasi Proyek: Platform "Bantu-Apa-Aja"

**Deskripsi Singkat:**
Bantu-Apa-Aja adalah sebuah aplikasi *Hyperlocal Marketplace* (menyerupai model bisnis Sejasa.com) yang mempertemukan pengguna (Customer) yang membutuhkan jasa harian dengan penyedia jasa (Vendor/Helper) terdekat. Platform ini mengusung sistem penawaran harga (*bidding*), verifikasi keamanan berlapis, dan menggunakan dompet virtual (*escrow*) untuk menjamin transaksi antar pengguna aman dari penipuan.

---

## 1. Arsitektur Aktor (Multi-Role System)
Aplikasi ini dikendalikan oleh 3 jenis aktor utama:

1. **Customer (Pelanggan)**: Pihak yang membuat pengumuman pencarian jasa, melakukan top-up saldo virtual, menyeleksi tawaran harga, dan memegang kendali untuk menyatakan bahwa pekerjaan telah selesai.
2. **Vendor (Penyedia Jasa)**: Pihak yang mencari pekerjaan. Vendor diwajibkan melewati tahap verifikasi dokumen legal (KTP, SKCK, dll.) sebelum dapat melihat dan menawar pekerjaan.
3. **Superadmin**: Pihak pengelola platform yang bertugas memvalidasi kelayakan Vendor baru dan menjadi hakim penengah apabila terjadi perselisihan (*dispute*) antara Customer dan Vendor.

---

## 2. Struktur & Relasi Database (ERD)
Sistem ini menggunakan *relational database* (MySQL) dengan tabel-tabel utama sebagai berikut:

- `users`: Menyimpan kredensial otentikasi. Memiliki kolom `role` (`customer`, `vendor`, `superadmin`) dan kolom `balance` untuk saldo virtual.
- `vendor_profiles`: Menyimpan data legalitas dan detail bisnis Vendor. Berelasi 1-to-1 dengan `users`. Memiliki kolom `status` (`pending`, `approved`, `rejected`) yang dikontrol oleh Superadmin.
- `service_requests`: Menyimpan pengumuman/tiket pencarian jasa yang dibuat oleh Customer. Memiliki parameter `max_budget` dan `status` pekerjaan (state machine).
- `quotations`: Tabel pelelangan harga (*bidding*). Berisi tawaran dari Vendor untuk sebuah `service_requests`. Memiliki limitasi logika maksimal 5 penawaran per tiket.
- `transactions`: Jurnal pencatatan mutasi saldo (Top Up, Escrow Hold, Escrow Release, Refund) untuk menjaga jejak audit keuangan.
- **Tabel Wilayah Indonesia**: Menggunakan *package* `laravolt/indonesia` yang berisi puluhan ribu row data hierarki `provinces`, `cities`, `districts`, dan `villages`.

---

## 3. Fitur Utama & Alur Bisnis (Business Flow)

Aplikasi ini menonjolkan fitur-fitur transaksional yang kompleks dan aman:

### A. Fitur Verifikasi Vendor & Dropdown Wilayah Dinamis
Vendor yang mendaftar wajib mengisi formulir legalitas. Pemilihan wilayah jangkauan kerja mereka dibuat menggunakan **AJAX/Fetch API** agar *dropdown* Kota otomatis menyesuaikan dengan Provinsi yang dipilih secara riil-time (diambil dari database `laravolt/indonesia`). Setelah mendaftar, Vendor terkunci dan menunggu "Approve" dari Superadmin agar sistem bebas dari akun fiktif/spam.

### B. Request Jasa & Sistem Lelang Tertutup (Max 5 Bids)
Customer memposting pencarian jasa. Pekerjaan yang diposting (*Open*) akan masuk ke Dashboard para Vendor terverifikasi. 
Sistem membatasi agar sebuah pekerjaan **maksimal hanya dapat menerima 5 tawaran (Quotation)** dari Vendor yang berbeda. Jika batas terpenuhi, status tiket otomatis berubah menjadi `bidding_closed`. Ini mencegah pelanggan kebingungan memilih dari ratusan tawaran, dan menjaga persaingan Vendor tetap sehat.

### C. Pembayaran Dompet Virtual & Escrow (Rekening Bersama)
Ketika Customer menyetujui salah satu penawaran Vendor:
1. Uang tidak langsung ditransfer ke Vendor.
2. Saldo dompet virtual Customer dipotong, lalu dicatat di jurnal transaksi sebagai `escrow_hold` (Dana Ditahan).
3. Vendor mengerjakan tugas tersebut (`in_progress`).

### D. Pelepasan Dana (Release) & Sistem Sengketa (Dispute)
Sistem memiliki pengaman *state machine* di akhir transaksi:
- **Jalan Damai (Selesai):** Saat Vendor menandai pekerjaan selesai, dan Customer memverifikasi bahwa pekerjaan memuaskan (Konfirmasi Selesai), dana *escrow* secara otomatis cair ke saldo Vendor (`escrow_release`).
- **Jalan Sengketa (Dispute):** Jika pekerjaan berantakan atau Vendor kabur, Customer bisa menekan tombol **"Laporkan Masalah"**. Pekerjaan masuk ke status `disputed`. Superadmin akan turun tangan dan memutuskan melalui panel khusus: menekan tombol **Refund Pelanggan** atau menekan tombol **Pencairan Paksa ke Vendor**.

---

## 4. Stack Teknologi & Keamanan
- **Framework:** Laravel 11 (PHP).
- **Frontend / UI:** Blade Templates, Tailwind CSS (Custom Styling untuk antarmuka menyerupai Sejasa.com), Vanilla JS untuk integrasi API wilayah.
- **Database:** MySQL (dengan sistem relasional dan Referential Integrity Constraints / Cascade).
- **Keamanan:** 
  - Validasi *Input* berlapis pada level *Controller*.
  - Pengecekan *Saldo (Wallet check)* secara presisi di level *backend* untuk menghindari saldo minus / eksploitasi transaksi.
  - *Role Middleware* berlapis untuk memisahkan gerbang akses antara Customer, Vendor *Pending*, Vendor Terverifikasi, dan Superadmin.
