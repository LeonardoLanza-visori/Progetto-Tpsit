<?php
// v0.2 - il server restituisce JSON, non HTML
header('Content-Type: application/json; charset=utf-8');

$contenuto = file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . 'dati.json');
if ($contenuto === false) {
    http_response_code(500);
    echo json_encode(['errore' => 'Impossibile leggere il catalogo']);
    exit;
}

$libri = json_decode($contenuto, true);
if (!is_array($libri) || json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(500);
    echo json_encode(['errore' => 'Catalogo non valido']);
    exit;
}

function rispondi($dati, $codice = 200) {
    http_response_code($codice);
    echo json_encode($dati, JSON_UNESCAPED_UNICODE);
    exit;
}

// api.php?id=3  ->  dettaglio
if (isset($_GET['id'])) {
    foreach ($libri as $l) {
        if ($l['id'] === (int)$_GET['id']) {
            rispondi($l);
        }
    }
    rispondi(['errore' => 'Libro non trovato'], 404);
}

// api.php?stat=pagine  ->  statistica
if (isset($_GET['stat'])) {
    $tot = 0;
    foreach ($libri as $l) {
        $tot += $l['pagine'];
    }
    $numeroLibri = count($libri);
    $pagineMedie = $numeroLibri > 0 ? round($tot / $numeroLibri) : 0;
    rispondi(['pagine_medie' => $pagineMedie, 'totale' => $numeroLibri]);
}

// api.php?autore=Anna  ->  filtro; senza parametri: elenco completo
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
