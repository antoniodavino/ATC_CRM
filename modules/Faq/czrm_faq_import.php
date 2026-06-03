<?php
/**
 * Stub import CSV per il modulo FAQ.
 * Tracciato atteso: oggetto, servizio, categoria, sottocategoria, domanda, soluzione, stato, comune
 * La logica di processing non è ancora attiva.
 */

$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array(
        'stub'    => true,
        'message' => 'Import CSV in sviluppo - funzionalità non ancora attiva',
    ));
    exit;
}

$expectedColumns = array(
    'oggetto', 'servizio', 'categoria', 'sottocategoria',
    'domanda', 'soluzione', 'stato', 'comune',
);
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>Import FAQ da CSV</title>
<style>
body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; }
h2   { color: #333; }
.notice { background: #fff3cd; border: 1px solid #ffc107; padding: 10px 14px;
          border-radius: 4px; margin-bottom: 20px; }
label { display: block; margin-bottom: 6px; font-weight: bold; }
input[type=file] { margin-bottom: 16px; }
button { padding: 8px 20px; background: #0078d4; color: #fff;
         border: none; border-radius: 3px; cursor: pointer; }
pre  { background: #f4f4f4; padding: 10px; border-radius: 4px; font-size: 12px; }
</style>
</head>
<body>
<h2>Import FAQ da CSV (stub)</h2>

<div class="notice">
    <strong>Nota:</strong> questa funzionalità è in sviluppo e non elabora ancora il file.
</div>

<form method="post" enctype="multipart/form-data" id="faq-import-form">
    <label for="csv_file">Seleziona file CSV:</label>
    <input type="file" name="csv_file" id="csv_file" accept=".csv,text/csv" required>

    <p style="color:#555;font-size:13px;">
        Tracciato atteso (intestazione obbligatoria nella prima riga):
    </p>
    <pre><?php echo implode(', ', $expectedColumns); ?></pre>

    <button type="submit">Carica CSV</button>
</form>

<div id="result" style="margin-top:20px;"></div>

<script>
document.getElementById('faq-import-form').addEventListener('submit', function (e) {
    e.preventDefault();
    var fd = new FormData(this);
    fetch(window.location.href, { method: 'POST', body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        document.getElementById('result').innerHTML =
            '<p style="color:#856404;background:#fff3cd;padding:10px;border-radius:4px;">' +
            data.message + '</p>';
    });
});
</script>
</body>
</html>
