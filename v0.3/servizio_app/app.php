<?php
// Servizio 2 (porta 8002): non ha i dati, li chiede al servizio 1 via HTTP
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$risposta = @file_get_contents('http://localhost:8001/dati.php');
if ($risposta === false) {
    http_response_code(502);
    echo json_encode(['errore' => 'Servizio dati non raggiungibile']);
    exit;
}
$libri = json_decode($risposta, true);

// logica del servizio 2: statistiche
$tot = 0;
$disponibili = 0;
foreach ($libri as $l) {
    $tot = $tot + $l['pagine'];
    if ($l['disponibile']) {
        $disponibili = $disponibili + 1;
    }
}
echo json_encode([
    'totale'       => count($libri),
    'pagine_medie' => round($tot / count($libri)),
    'disponibili'  => $disponibili,
]);
