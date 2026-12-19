# PWD – Pertemuan 14 (UPDATE II)

## Identitas Pengembangan
- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan-14/`
- Baseline: Kode final P13

## Ruang Lingkup P14
Melanjutkan aplikasi P13 dengan menambahkan validasi dan penyimpanan perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_2622500062`.
Ruang lingkup: POST form edit, validasi primary key + data masukan, normalisasi (trim), UPDATE pakai MySQLi Prepared Statement, PRG + flash message, pertahankan old_input kalau gagal, verifikasi lewat READ. CREATE dan READ P13 tetap dipertahankan. DELETE tidak dibahas.

## D. Formulir Edit via POST
- Form `#contactForm`: `action="index.php" method="post"`, `onsubmit="return false;"` sudah dihapus.
- Mode edit + record ditemukan: hidden `aksi=update` + hidden `id`.
- Mode tambah: hidden `aksi=tambah`.
- Tombol edit: `Simpan Perubahan` + link `Batal` ke `index.php#contact`.
- Tombol tambah: `Kirim` + `Batal` (reset).
- Record tidak ditemukan: hidden + tombol kirim tidak ditampilkan.
- Status: Selesai.

## E. Validasi Permintaan UPDATE
- Metode: `$_SERVER["REQUEST_METHOD"] === "POST"`.
- Aksi: `$aksiForm` dari `$_POST["aksi"]`, hanya `tambah` / `update` (cek `in_array()`). Kalau tidak valid: simpan error ke session, `blokir_form = true`, redirect, `exit`.
- Primary key: `$_POST["id"]` dicek `FILTER_VALIDATE_INT` min 1. Kalau tidak valid: error, `old_input = []`, `blokir_form = true`, redirect, `exit`.
- Status: Selesai.

## F. Validasi + Normalisasi Data
- Ambil data dari `$_POST`, teks pakai `trim()`.
- Minat: dipastikan array, disimpan `implode(", ", $minat)`.
- Validasi di proyek ini: nama wajib diisi, email wajib diisi.
- Kalau error: `$_SESSION["form_errors"]` + `$_SESSION["old_input"]` diisi, UPDATE/CREATE tidak jalan.
- `$oldInput` berisi 8 field: nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan.
- Status: Selesai.

## G. UPDATE dengan Prepared Statement
- Cek record dulu: `SELECT id FROM tbl_kontak_2622500062 WHERE id = ?`, hasil di `$recordAda`.
- Kalau record tidak ada: error "Data yang akan diubah tidak ditemukan...", old_input dipertahankan.
- Query: `UPDATE tbl_kontak_2622500062 SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?, minat = ?, prodi = ?, pesan = ? WHERE id = ?`
- Bind: `mysqli_stmt_bind_param(..., "sssssssss", ...)` 9 parameter, terakhir `$idUpdate`.
- Berhasil: `$_SESSION["status_validasi"] = "Perubahan data berhasil disimpan."`, hapus error + old_input.
- Gagal prepare / gagal execute: error disimpan, old_input dipertahankan. Statement ditutup.
- CREATE (INSERT) tetap dipertahankan di cabang `else`.
- Status: Selesai.

## H. PRG + Flash Message
- `$updateGagal = ($aksiForm === "update" && ada form_errors)`.
- Gagal: redirect `index.php?id={id}#contact` (balik ke form edit yang sama).
- Berhasil / CREATE: redirect `index.php#contact`.
- Setelah redirect: `header()` + `exit`.
- Flash: `$formErrors` + `$statusValidasi` diambil dari session lalu di-`unset` biar cuma tampil sekali.
- `$blokirForm` diambil dari `$_SESSION["blokir_form"]`, kalau true form tidak ditampilkan.
- Status: Selesai.

## I. Pertahankan Nilai Kalau Gagal
- `$hasOldInput = isset($_SESSION["old_input"])`.
- Sumber nilai: `($recordDitemukan && !$hasOldInput) ? $dataEdit : $oldInput`.
- `$minatForm`: dari `old_input` kalau ada, kalau tidak dari `explode(",", $dataEdit["minat"])`.
- Semua elemen (nama, email, semester, tanggal, radio, checkbox, select, pesan) pakai `$nilaiForm` / `$minatForm` + `bersihkan()`.
- Status: Selesai.

## J. Pengujian
- Tambah: form tambah masih jalan, data baru masuk.
- Edit berhasil: ID 1, nama sebelum "Data Tes" → sesudah "Data Tes Edit 14", pesan "Perubahan data berhasil disimpan." tampil, data baru tampil di READ.
- Edit gagal (nama dikosongkan): error tampil, balik ke form edit yang sama, input terakhir tetap tampil.
- Record tidak ditemukan (`?id=9999`): pesan "Data tidak ditemukan.", tombol Simpan tidak tampil.
- Status: Berhasil

## Catatan Kendala
Tidak ada

## Status Akhir P14
Selesai, pengujian di localhost berhasil. ID 1: "Data Tes" → "Data Tes Edit 14"