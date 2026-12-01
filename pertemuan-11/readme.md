# Pertemuan 11 - Analisis Kebutuhan Data dan Dasar MySQL Satu Tabel

**Mata Kuliah:** Pemrograman Web Dasar (IS205)  
**Program Studi:** Sistem Informasi  
**Fakultas:** Teknologi Informasi  
**Institusi:** Institut Sains dan Bisnis Atma Luhur  
**Semester:** Gasal 2026/2027  

**Identitas Mahasiswa:**
- **Nama:** [Hellen Audreynalin]
- **NIM:** [2622500062]
- **Kelas:** [Sistem Informasi 1J]

---

## Deskripsi Singkat
Pengembangan pada Pertemuan 11 (P11) berfokus pada integrasi aplikasi web PHP dengan basis data MySQL menggunakan ekstensi **MySQLi** (pendekatan prosedural) serta penerapan operasi **READ** (`SELECT`) pada satu tabel. Proyek ini melanjutkan artefak dari Pertemuan 10 (`pertemuan-10\`) sebagai *baseline*, di mana penyajian data kontak yang sebelumnya bersumber dari *session* kini digantikan dengan data yang diambil langsung dari basis data MySQL (`db_pwd_[NIM_KAMU]`).

---

## Struktur Direktori `pertemuan-11\`

```text
pertemuan-11\
├── index.php                # Halaman utama (dimodifikasi untuk integrasi MySQLi & operasi READ)
├── fungsi.php               # Kumpulan fungsi bantuan (bersihkan() & tebal())
├── koneksi.php              # Berkas baru untuk konfigurasi dan koneksi PHP-MySQL
├── script.js                # Validasi formulir sisi klien & navigasi responsif
├── style.css                # Pengaturan tata letak dan gaya halaman web
├── README.md                # Dokumentasi proses pengembangan dan hasil pengujian P11
├── db_pwd_[NIM_KAMU].sql    # Hasil ekspor struktur dan data basis data praktikum P11
└── img\
    └── foto-profil.jpg      # Aset gambar profil mahasiswa