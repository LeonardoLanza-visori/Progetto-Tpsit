<?php
// Servizio dati (porta 8001) v0.3: elenco, filtro per autore, dettaglio con 404
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

function rispondi($dati, $codice = 200) {
    http_response_code($codice);
    echo json_encode($dati, JSON_UNESCAPED_UNICODE);
    exit;
}

$contenuto = file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . 'dati.json');
if ($contenuto === false) {
    rispondi(['errore' => 'Impossibile leggere il catalogo'], 500);
}
$libri = json_decode($contenuto, true);
if (!is_array($libri) || json_last_error() !== JSON_ERROR_NONE) {
    rispondi(['errore' => 'Catalogo non valido'], 500);
}

// dati.php?id=3  ->  dettaglio
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if ($id === false) {
        rispondi(['errore' => 'ID non valido'], 400);
    }
    foreach ($libri as $l) {
        if ($l['id'] === $id) {
            rispondi($l);
        }
    }
    rispondi(['errore' => 'Libro non trovato'], 404);
}

// dati.php?autore=Anna  ->  filtro; senza parametri: elenco completo
if (isset($_GET['autore']) && trim($_GET['autore']) !== '') {
    $cercato = trim($_GET['autore']);
    $trovati = [];
    foreach ($libri as $l) {
        if (stripos($l['autore'], $cercato) !== false) {
            $trovati[] = $l;
        }
    }
    $libri = $trovati;
}

rispondi($libri);