<?php
session_start();
include "koneksi.php";
include "fungsi.php";

$namaMahasiswa = "Hellen Audreynalin";
$nimMahasiswa = "2622500062";
$kelasMahasiswa = "SI1J";
$prodiMahasiswa = "Sistem Informasi";

// P14: ambil flash message + old input + blokir form
$formErrors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];
$hasOldInput = isset($_SESSION["old_input"]);
$blokirForm = $_SESSION["blokir_form"] ?? false;
unset($_SESSION["form_errors"], $_SESSION["status_validasi"], $_SESSION["old_input"], $_SESSION["blokir_form"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // P14/P15: cek aksi formulir (menambahkan aksi 'hapus')
    $aksiForm = is_string($_POST["aksi"] ?? null) ? $_POST["aksi"] : "";
    $idUpdate = null;

    if (!in_array($aksiForm, ["tambah", "update", "hapus"], true)) {
        $_SESSION["form_errors"] = ["Aksi formulir tidak valid."];
        $_SESSION["blokir_form"] = true;
        header("Location: index.php#contact");
        exit;
    }

    // P15: Memvalidasi primary key sebelum proses DELETE dan menjalankan kueri DELETE
    if ($aksiForm === "hapus") {
        $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
        $idHapus = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

        if ($idHapus === false) {
            $_SESSION["form_errors"] = ["ID data tidak valid. Penghapusan tidak dapat dilakukan."];
            unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
        } else {
            $sqlDelete = "DELETE FROM tbl_kontak_2622500062 WHERE id = ?";
            $stmtDelete = mysqli_prepare($koneksi, $sqlDelete);
            if (!$stmtDelete) {
                $_SESSION["form_errors"] = ["Kueri DELETE gagal disiapkan."];
                unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
            } else {
                mysqli_stmt_bind_param($stmtDelete, "i", $idHapus);
                if (mysqli_stmt_execute($stmtDelete)) {
                    if (mysqli_stmt_affected_rows($stmtDelete) === 1) {
                        $_SESSION["status_validasi"] = "Data berhasil dihapus.";
                        unset($_SESSION["form_errors"], $_SESSION["old_input"]);
                    } else {
                        $_SESSION["form_errors"] = ["Data tidak ditemukan atau tidak ada data yang dihapus."];
                        unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
                    }
                } else {
                    $_SESSION["form_errors"] = ["Penghapusan data gagal dijalankan."];
                    unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
                }
                mysqli_stmt_close($stmtDelete);
            }
        }
        header("Location: index.php#contact");
        exit;
    }

    // P14: validasi primary key untuk UPDATE
    if ($aksiForm === "update") {
        $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
        $idUpdate = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        if ($idUpdate === false) {
            $_SESSION["form_errors"] = ["ID data tidak valid. Perubahan tidak dapat disimpan."];
            $_SESSION["old_input"] = [];
            $_SESSION["blokir_form"] = true;
            header("Location: index.php#contact");
            exit;
        }
    }

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $semester = trim($_POST["semester"] ?? "");
    $tanggal = trim($_POST["tanggal"] ?? "");
    $jenis_pesan = trim($_POST["jenis_pesan"] ?? "");
    $minat = $_POST["minat"] ?? [];
    if (!is_array($minat)) $minat = [];
    $prodi = trim($_POST["prodi"] ?? "");
    $pesan = trim($_POST["pesan"] ?? "");
    $errors = [];
    if ($nama === "") $errors[] = "Nama wajib diisi.";
    if ($email === "") $errors[] = "Email wajib diisi.";
    $minatStr = implode(", ", $minat);

    // P14: susun old_input untuk ditampilkan kembali kalau gagal
    $oldInputPost = [
        "nama" => $nama, "email" => $email, "semester" => $semester,
        "tanggal" => $tanggal, "jenis_pesan" => $jenis_pesan,
        "minat" => $minat, "prodi" => $prodi, "pesan" => $pesan
    ];

    if (count($errors) > 0) {
        $_SESSION["form_errors"] = $errors;
        $_SESSION["old_input"] = $oldInputPost;
        unset($_SESSION["status_validasi"]);
    } elseif ($aksiForm === "update") {
        // P14: cek record ada atau tidak
        $recordAda = false;
        $sqlCek = "SELECT id FROM tbl_kontak_2622500062 WHERE id = ?";
        $stmtCek = mysqli_prepare($koneksi, $sqlCek);
        if ($stmtCek) {
            mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);
            if (mysqli_stmt_execute($stmtCek)) {
                $hasilCek = mysqli_stmt_get_result($stmtCek);
                $recordAda = $hasilCek && mysqli_num_rows($hasilCek) === 1;
                if ($hasilCek) mysqli_free_result($hasilCek);
            }
            mysqli_stmt_close($stmtCek);
        }
        if (!$recordAda) {
            $_SESSION["form_errors"] = ["Data yang akan diubah tidak ditemukan atau tidak dapat diperiksa."];
            $_SESSION["old_input"] = $oldInputPost;
        } else {
            // P14: UPDATE pakai Prepared Statement
            $sqlUpdate = "UPDATE tbl_kontak_2622500062 SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?, minat = ?, prodi = ?, pesan = ? WHERE id = ?";
            $stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);
            if ($stmtUpdate) {
                mysqli_stmt_bind_param($stmtUpdate, "ssssssssi", $nama, $email, $semester, $tanggal, $jenis_pesan, $minatStr, $prodi, $pesan, $idUpdate);
                if (mysqli_stmt_execute($stmtUpdate)) {
                    $_SESSION["status_validasi"] = "Perubahan data berhasil disimpan.";
                    unset($_SESSION["form_errors"], $_SESSION["old_input"]);
                } else {
                    $_SESSION["form_errors"] = ["Perubahan data gagal disimpan ke database."];
                    $_SESSION["old_input"] = $oldInputPost;
                }
                mysqli_stmt_close($stmtUpdate);
            } else {
                $_SESSION["form_errors"] = ["Kueri UPDATE gagal disiapkan."];
                $_SESSION["old_input"] = $oldInputPost;
            }
        }
    } else {
        // CREATE tetap dari P12/P13
        $sql = "INSERT INTO tbl_kontak_2622500062 (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssss", $nama, $email, $semester, $tanggal, $jenis_pesan, $minatStr, $prodi, $pesan);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION["status_validasi"] = "Data berhasil disimpan.";
            unset($_SESSION["form_errors"], $_SESSION["old_input"]);
        } else {
            $_SESSION["form_errors"] = ["Data gagal disimpan ke database."];
            $_SESSION["old_input"] = $oldInputPost;
        }
        mysqli_stmt_close($stmt);
    }

    // P14: PRG - kalau UPDATE gagal, balik ke form edit yang sama
    $updateGagal = ($aksiForm === "update" && count($_SESSION["form_errors"] ?? []) > 0);
    $tujuan = $updateGagal ? "index.php?id=" . $idUpdate . "#contact" : "index.php#contact";
    header("Location: " . $tujuan);
    exit;
}

// P13 E + F
$modeEdit = false;
$dataEdit = null;
$pesanEdit = "";
if (isset($_GET["id"])) {
    $idValid = filter_var($_GET["id"], FILTER_VALIDATE_INT);
    if ($idValid === false) {
        $pesanEdit = "ID data tidak valid.";
    } else {
        $sqlEdit = "SELECT * FROM tbl_kontak_2622500062 WHERE id = ?";
        $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);
        if (!$stmtEdit) {
            $pesanEdit = "Kueri pengambilan data gagal disiapkan.";
        } else {
            mysqli_stmt_bind_param($stmtEdit, "i", $idValid);
            if (!mysqli_stmt_execute($stmtEdit)) {
                $pesanEdit = "Kueri pengambilan data gagal dijalankan.";
            } else {
                $hasilEdit = mysqli_stmt_get_result($stmtEdit);
                if ($hasilEdit && mysqli_num_rows($hasilEdit) === 1) {
                    $dataEdit = mysqli_fetch_assoc($hasilEdit);
                    $modeEdit = true;
                } else {
                    $pesanEdit = "Data tidak ditemukan.";
                }
                if ($hasilEdit) mysqli_free_result($hasilEdit);
            }
            mysqli_stmt_close($stmtEdit);
        }
    }
}
$recordDitemukan = ($modeEdit && $dataEdit !== null);

// P14: sumber nilai form - old_input diprioritaskan kalau ada
if ($recordDitemukan && !$hasOldInput) {
    $nilaiForm = $dataEdit;
    $minatForm = array_map("trim", explode(",", $dataEdit["minat"] ?? ""));
} else {
    $nilaiForm = $oldInput;
    $minatForm = $oldInput["minat"] ?? [];
    if (!is_array($minatForm)) $minatForm = array_map("trim", explode(",", (string)$minatForm));
}

$dataKontak = [];
$hasil = mysqli_query($koneksi, "SELECT * FROM tbl_kontak_2622500062 ORDER BY id DESC");
if ($hasil) {
    while ($row = mysqli_fetch_assoc($hasil)) $dataKontak[] = $row;
    mysqli_free_result($hasil);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>P15 - <?= bersihkan($namaMahasiswa) ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <img src="img/foto-profil.png" alt="Foto Profil" width="120">
  <h1><?= bersihkan($namaMahasiswa) ?></h1>
  <p>NIM: <?= bersihkan($nimMahasiswa) ?> | Kelas: <?= bersihkan($kelasMahasiswa) ?> | <?= bersihkan($prodiMahasiswa) ?></p>
  <nav><a href="#contact">Kontak</a> | <a href="#data">Data Kontak</a></nav>
</header>
<main>
<section id="contact">
  <h2><?= $modeEdit ? "Edit Kontak" : "Formulir Kontak" ?></h2>
  <?php if ($pesanEdit !== ""): ?><p><?= bersihkan($pesanEdit) ?></p><?php endif; ?>
  <?php foreach ($formErrors as $e): ?><p><?= bersihkan($e) ?></p><?php endforeach; ?>
  <?php if ($statusValidasi !== ""): ?><p><?= bersihkan($statusValidasi) ?></p><?php endif; ?>
  <?php if (!$blokirForm): ?>
  <form id="contactForm" action="index.php" method="post" novalidate>
    <?php if ($modeEdit && $recordDitemukan): ?>
      <input type="hidden" name="aksi" value="update" />
      <input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]); ?>" />
    <?php elseif (!$modeEdit): ?>
      <input type="hidden" name="aksi" value="tambah" />
    <?php endif; ?>
    <label>Nama: <input type="text" name="nama" value="<?= bersihkan($nilaiForm["nama"] ?? "") ?>"></label><br>
    <label>Email: <input type="email" name="email" value="<?= bersihkan($nilaiForm["email"] ?? "") ?>"></label><br>
    <label>Semester: <input type="number" name="semester" value="<?= bersihkan($nilaiForm["semester"] ?? "") ?>"></label><br>
    <label>Tanggal: <input type="date" name="tanggal" value="<?= bersihkan($nilaiForm["tanggal"] ?? "") ?>"></label><br>
    <p>Jenis Pesan:</p>
    <label><input type="radio" name="jenis_pesan" value="Pertanyaan" <?= ($nilaiForm["jenis_pesan"] ?? "") === "Pertanyaan" ? "checked" : "" ?>> Pertanyaan</label>
    <label><input type="radio" name="jenis_pesan" value="Saran" <?= ($nilaiForm["jenis_pesan"] ?? "") === "Saran" ? "checked" : "" ?>> Saran</label>
    <label><input type="radio" name="jenis_pesan" value="Kritik" <?= ($nilaiForm["jenis_pesan"] ?? "") === "Kritik" ? "checked" : "" ?>> Kritik</label>
    <p>Minat:</p>
    <label><input type="checkbox" name="minat[]" value="Web" <?= in_array("Web", $minatForm) ? "checked" : "" ?>> Web</label>
    <label><input type="checkbox" name="minat[]" value="Mobile" <?= in_array("Mobile", $minatForm) ? "checked" : "" ?>> Mobile</label>
    <label><input type="checkbox" name="minat[]" value="Desain" <?= in_array("Desain", $minatForm) ? "checked" : "" ?>> Desain</label>
    <label>Prodi:
      <select name="prodi">
        <option value="">-- Pilih --</option>
        <option value="Sistem Informasi" <?= ($nilaiForm["prodi"] ?? "") === "Sistem Informasi" ? "selected" : "" ?>>Sistem Informasi</option>
        <option value="Teknik Informatika" <?= ($nilaiForm["prodi"] ?? "") === "Teknik Informatika" ? "selected" : "" ?>>Teknik Informatika</option>
        <option value="Manajemen" <?= ($nilaiForm["prodi"] ?? "") === "Manajemen" ? "selected" : "" ?>>Manajemen</option>
      </select>
    </label><br>
    <label>Pesan:<br><textarea name="pesan"><?= bersihkan($nilaiForm["pesan"] ?? "") ?></textarea></label><br>
    <?php if ($modeEdit && $recordDitemukan): ?>
      <button type="submit">Simpan Perubahan</button>
      <a href="index.php#contact">Batal</a>
    <?php elseif (!$modeEdit): ?>
      <button type="submit">Kirim</button>
      <button type="reset">Batal</button>
    <?php endif; ?>
  </form>
  <?php endif; ?>
</section>
<section id="data">
  <h2>Data Kontak</h2>
  <?php foreach ($dataKontak as $data): ?>
  <section>
    <!-- P13/P15 -->
    <div class="aksi-data">
      <a class="btn-edit" href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a>
      <form action="index.php" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
        <input type="hidden" name="aksi" value="hapus" />
        <input type="hidden" name="id" value="<?= bersihkan($data["id"]); ?>" />
        <button class="btn-delete" type="submit">Delete</button>
      </form>
    </div>
    <p><strong>ID:</strong> <?= bersihkan($data["id"]) ?></p>
    <p><strong>Nama:</strong> <?= bersihkan($data["nama"]) ?></p>
    <p><strong>Email:</strong> <?= bersihkan($data["email"]) ?></p>
    <p><strong>Semester:</strong> <?= bersihkan($data["semester"]) ?></p>
    <p><strong>Tanggal:</strong> <?= bersihkan($data["tanggal"]) ?></p>
    <p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]) ?></p>
    <p><strong>Minat:</strong> <?= bersihkan($data["minat"]) ?></p>
    <p><strong>Prodi:</strong> <?= bersihkan($data["prodi"]) ?></p>
    <p><strong>Pesan:</strong> <?= bersihkan($data["pesan"]) ?></p>
  </section>
  <?php endforeach; ?>
  <?php if (count($dataKontak) === 0): ?><p>Belum ada data.</p><?php endif; ?>
</section>
</main>
<script src="script.js"></script>
</body>
</html>