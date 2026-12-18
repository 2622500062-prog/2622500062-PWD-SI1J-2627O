document.addEventListener("DOMContentLoaded", function () {
  var form = document.getElementById("contactForm");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    // Kalau lagi mode Edit, jangan validasi / jangan submit (sesuai modul P13)
    if (form.getAttribute("onsubmit")) return;

    var nama = form.querySelector('[name="nama"]');
    var email = form.querySelector('[name="email"]');

    if (nama && nama.value.trim() === "") {
      alert("Nama wajib diisi.");
      nama.focus();
      e.preventDefault();
      return;
    }
    if (email && email.value.trim() === "") {
      alert("Email wajib diisi.");
      email.focus();
      e.preventDefault();
      return;
    }
  });
});