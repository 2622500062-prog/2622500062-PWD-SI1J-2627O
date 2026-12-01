// 1. Ganti halaman saat menu diklik
function buka(id, el) {
  document.querySelectorAll('.halaman').forEach(function (h) {
    h.classList.remove('tampil');
  });
  document.querySelectorAll('nav a').forEach(function (a) {
    a.classList.remove('aktif');
  });
  document.getElementById(id).classList.add('tampil');
  el.classList.add('aktif');
}

// 2. Validasi & kirim form pendaftaran
var form = document.getElementById('formDaftar');

form.addEventListener('submit', function (e) {
  e.preventDefault();
  var nama = form.nama.value.trim();
  var email = form.email.value.trim();
  var pass = form.pass.value;

  if (nama.length < 3) { alert('Nama minimal 3 karakter!'); return; }
  if (email.indexOf('@') === -1) { alert('Format email tidak valid!'); return; }
  if (pass.length < 6) { alert('Password minimal 6 karakter!'); return; }

  alert('Pendaftaran berhasil! Terima kasih, ' + nama + ' 🎉');
  form.reset();
});

// 3. Tanggal & jam otomatis
function tampilJam() {
  var s = new Date();
  document.getElementById('jam').textContent =
    s.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
    + ' | ' + s.toLocaleTimeString('id-ID');
}
tampilJam();
setInterval(tampilJam, 1000);

// 4. Sapaan sesuai waktu
var jam = new Date().getHours();
var sapaan = 'Selamat malam';
if (jam < 11) sapaan = 'Selamat pagi';
else if (jam < 15) sapaan = 'Selamat siang';
else if (jam < 18) sapaan = 'Selamat sore';
document.getElementById('sapaan').textContent = sapaan + ', selamat datang di blog saya! 👋';