# Pertemuan 12 - CRUD - CREATE: Penyimpanan Data dengan MySQLi Prepared Statement

## Identitas Mahasiswa
- **NIM:** [Isi NIM Anda, misal: 2622500062]
- **Nama:** [Hellen Audreynalin]
- **Program Studi:** Sistem Informasi
- **Mata Kuliah:** Pemrograman Web Dasar (IS205)

## 1. Persiapan Pengembangan dan Lingkungan (Bagian B)
- **Baseline:** Menyalin seluruh berkas dan direktori `pertemuan-11\` ke `pertemuan-12\` tanpa mengubah artefak P11.
- **Lingkungan Lokal:** Menjalankan layanan Apache dan MySQL menggunakan Laragon (`Start All`).
- **Lokasi Direktori:** `C:\laragon\www\pwd\[NIM-Kelas]\pertemuan-12\`
- **Akses Aplikasi:** `http://localhost/pwd/[NIM-Kelas]/pertemuan-12/`
- **Basis Data & Tabel:** Basis data `db_pwd_nim` dan tabel `tbl_kontak_nim` (9 atribut: `id` PK `AUTO_INCREMENT`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) telah diperiksa melalui phpMyAdmin dan berfungsi dengan baik.

## 2. Pemrosesan dan Validasi Data Formulir (Bagian D)
- Mengaktifkan `session_start()` pada bagian paling awal `index.php` sebelum keluaran HTML.
- Memeriksa metode permintaan HTTP menggunakan `$_SERVER["REQUEST_METHOD"] === "POST"`.
- Mengambil dan menormalisasi data masukan teks menggunakan `is_string()` dan `trim()`.
- Menerapkan validasi sisi peladen untuk seluruh kolom:
  - **Nama:** 3 sampai 50 karakter.
  - **Email:** Format alamat email valid (`FILTER_VALIDATE_EMAIL`).
  - **Semester:** Bilangan bulat rentang 1 sampai 14 (`FILTER_VALIDATE_INT`).
  - **Tanggal Kunjungan:** Format `YYYY-MM-DD` dan kalender valid (`checkdate()`).
  - **Jenis Pesan:** Pilihan `pertanyaan` atau `saran`.
  - **Minat (Checkbox):** Minimal 1 pilihan valid (`HTML` atau `CSS`), lalu digabungkan dengan `implode(", ", $minatValid)`.
  - **Program Studi:** Pilihan `SI` atau `TI`.
  - **Pesan:** Wajib diisi dan maksimal 300 karakter.
- **Hasil Pengujian Validasi:** Validasi sisi klien pada `script.js` sempat dinonaktifkan sementara (`data-validation="nonaktif"`) untuk menguji PHP secara langsung. Masukan tidak valid menghasilkan daftar pesan kesalahan sesuai aturan yang dilanggar, sedangkan masukan valid lolos ke tahap penyimpanan.

## 3. Penyimpanan Data dengan MySQLi Prepared Statement (Bagian E)
- Menyusun kueri `INSERT INTO tbl_kontak_nim (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)`.
- Menyiapkan statement dengan `mysqli_prepare($koneksi, $sqlInsert)`.
- Mengikat delapan parameter menggunakan `mysqli_stmt_bind_param($stmt, "ssisssss", ...)` dengan tipe `i` untuk semester dan `s` untuk tujuh parameter string lainnya.
- Menjalankan statement dengan `mysqli_stmt_execute($stmt)`, memeriksa hasil eksekusi untuk menyimpan status ke `$_SESSION`, dan menutup statement dengan `mysqli_stmt_close($stmt)`.
- **Hasil Pengujian INSERT:** Pengiriman data formulir valid berhasil menambahkan 1 record baru pada tabel `tbl_kontak_nim` di phpMyAdmin dan langsung tampil pada halaman web melalui operasi `READ`.

## 4. Penerapan PRG, Flash Message, dan Old Input Value (Bagian F)
- **Post-Redirect-Get (PRG):** Setelah pemrosesan `POST` selesai, browser diarahkan kembali ke halaman `GET` menggunakan `header("Location: index.php#contact"); exit;`.
- **Flash Message:** Status keberhasilan (`$_SESSION["status_validasi"]`) maupun daftar kesalahan (`$_SESSION["form_errors"]`) ditampilkan satu kali setelah redirect lalu dihapus dengan `unset()`.
- **Old Input Value & Pengamanan Output:** Nilai masukan sebelumnya (`$_SESSION["old_input"]`) dipulihkan ke elemen form (teks, radio, checkbox, select, textarea) saat validasi/penyimpanan gagal, dan diamankan menggunakan `htmlspecialchars(..., ENT_QUOTES, "UTF-8")` serta fungsi `bersihkan()`.
- **Hasil Pengujian PRG & Old Input:**
  - Ketika halaman dimuat ulang (refresh) setelah penyimpanan berhasil, browser tidak mengirim ulang data `POST` (tidak terjadi duplikasi data).
  - Ketika pengiriman formulir gagal validasi PHP, pesan kesalahan muncul di kotak merah dan seluruh nilai yang sudah diisi tetap bertahan di dalam formulir.