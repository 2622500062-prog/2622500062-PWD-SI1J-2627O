## P13 - Pemilihan Data untuk Edit
- Link Edit: `index.php?id={id}#contact`
- Validasi ID: `FILTER_VALIDATE_INT`
- Query: `SELECT * FROM tbl_kontak_2622500062 WHERE id = ?`
- Prefill: data lama tampil di form edit
- Mode edit: submit dicegah dengan `onsubmit="return false;"`
- CREATE dan READ P12 tetap jalan