// Navigasi responsif.
const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");
if (navToggle && navMenu) {
navToggle.addEventListener("click", () => {
const isOpen = navMenu.classList.toggle("nav-open");
navToggle.setAttribute("aria-expanded", String(isOpen));
navToggle.setAttribute(
"aria-label",
isOpen ? "Tutup navigasi" : "Buka navigasi",
);
});
}