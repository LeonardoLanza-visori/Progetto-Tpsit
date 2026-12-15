<?php
// Servizio 1 (porta 8001): conosce i dati, risponde solo in JSON
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$libri = json_decode(file_get_contents('dati.json'), true);

if (isset($_GET['id'])) {
    foreach ($libri as $l) {
        if ($l['id'] == $_GET['id']) { echo json_encode($l); exit; }
    }
    http_response_code(404);
    echo json_encode(['errore' => 'Libro non trovato']);
    exit;
}
echo json_encode($libri);
