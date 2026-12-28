<?php
/**
 * Membersihkan teks sebelum ditampilkan ke HTML
 * untuk mencegah celah keamanan XSS (Cross-Site Scripting).
 */
function bersihkan($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, "UTF-8");
}
?>