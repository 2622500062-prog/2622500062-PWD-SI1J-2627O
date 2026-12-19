<?php
function bersihkan($data) {
    return htmlspecialchars($data ?? "", ENT_QUOTES, "UTF-8");
}
?>