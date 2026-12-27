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

function salvaCatalogo($libri) {
    $json = json_encode($libri, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false || file_put_contents(__DIR__ . DIRECTORY_SEPARATOR . 'dati.json', $json, LOCK_EX) === false) {
        rispondi(['errore' => 'Impossibile salvare il catalogo'], 500);
    }
}

function libroValido($libro) {
    return is_array($libro)
        && isset($libro['titolo'], $libro['autore'], $libro['anno'], $libro['pagine'], $libro['disponibile'], $libro['generi'])
        && is_string($libro['titolo']) && trim($libro['titolo']) !== ''
        && is_string($libro['autore']) && trim($libro['autore']) !== ''
        && is_int($libro['anno']) && $libro['anno'] > 0
        && is_int($libro['pagine']) && $libro['pagine'] > 0
        && is_bool($libro['disponibile'])
        && is_array($libro['generi']) && count($libro['generi']) > 0
        && count(array_filter($libro['generi'], 'is_string')) === count($libro['generi']);
}

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($metodo === 'POST') {
    $libro = json_decode(file_get_contents('php://input'), true);
    if (!libroValido($libro)) {
        rispondi(['errore' => 'Dati libro non validi'], 400);
    }

    $maxId = 0;
    foreach ($libri as $existente) {
        $maxId = max($maxId, $existente['id']);
    }
    $libro['id'] = $maxId + 1;
    $libri[] = $libro;
    salvaCatalogo($libri);
    rispondi($libro, 201);
}

if ($metodo === 'DELETE') {
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id === false) {
        rispondi(['errore' => 'ID non valido'], 400);
    }

    foreach ($libri as $indice => $libro) {
        if ($libro['id'] === $id) {
            array_splice($libri, $indice, 1);
            salvaCatalogo($libri);
            http_response_code(204);
            exit;
        }
    }
    rispondi(['errore' => 'Libro non trovato'], 404);
}

if ($metodo !== 'GET') {
    rispondi(['errore' => 'Metodo non supportato'], 405);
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