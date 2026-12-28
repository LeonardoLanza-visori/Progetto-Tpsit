<?php
// Servizio dati (porta 8001) v0.3: elenco, filtro per autore, dettaglio con 404
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// Invia una risposta JSON e termina l'esecuzione dello script.
function rispondi($dati, $codice = 200) {
    http_response_code($codice);
    echo json_encode($dati, JSON_UNESCAPED_UNICODE);
    exit;
}

// Legge il catalogo dal file JSON prima di gestire la richiesta.
$contenuto = file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . 'dati.json');
if ($contenuto === false) {
    rispondi(['errore' => 'Impossibile leggere il catalogo'], 500);
}
$libri = json_decode($contenuto, true);
if (!is_array($libri) || json_last_error() !== JSON_ERROR_NONE) {
    rispondi(['errore' => 'Catalogo non valido'], 500);
}

// Salva l'elenco nel file JSON mantenendo una lista consecutiva.
function salva($elementi) {
    // array_values() elimina eventuali indici non consecutivi dell'elenco.
    $testo = json_encode(array_values($elementi), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    // LOCK_EX impedisce scritture concorrenti sul file.
    if ($testo === false || file_put_contents(__DIR__ . DIRECTORY_SEPARATOR . 'dati.json', $testo, LOCK_EX) === false) {
        rispondi(['errore' => 'Impossibile salvare il catalogo'], 500);
    }
}

// Controlla il libro ricevuto e restituisce tutti gli errori trovati.
function errori($libro) {
    // Il corpo JSON deve essere un oggetto, quindi una matrice associativa.
    if (!is_array($libro)) {
        return ['il corpo deve essere un oggetto JSON'];
    }

    // Ogni controllo aggiunge un messaggio senza interrompere la validazione.
    $errori = [];
    if (!isset($libro['titolo']) || !is_string($libro['titolo']) || trim($libro['titolo']) === '') {
        $errori[] = 'titolo: testo obbligatorio';
    }
    if (!isset($libro['autore']) || !is_string($libro['autore']) || trim($libro['autore']) === '') {
        $errori[] = 'autore: testo obbligatorio';
    }
    if (!isset($libro['anno']) || !is_int($libro['anno']) || $libro['anno'] < 1000) {
        $errori[] = 'anno: numero intero maggiore di 999';
    }
    if (!isset($libro['pagine']) || !is_int($libro['pagine']) || $libro['pagine'] <= 0) {
        $errori[] = 'pagine: numero intero maggiore di 0';
    }
    if (!isset($libro['disponibile']) || !is_bool($libro['disponibile'])) {
        $errori[] = 'disponibile: valore booleano obbligatorio';
    }
    if (!isset($libro['generi'])
        || !is_array($libro['generi'])
        || count($libro['generi']) === 0
        || count(array_filter($libro['generi'], 'is_string')) !== count($libro['generi'])) {
        $errori[] = 'generi: lista non vuota di testi';
    }

    return $errori;
}

// Determina il tipo di operazione richiesta dal client.
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// POST: valida il libro, assegna un nuovo ID e aggiorna il catalogo.
if ($metodo === 'POST') {
    $libro = json_decode(file_get_contents('php://input'), true);
    $errori = errori($libro);
    if (count($errori) > 0) {
        rispondi(['errori' => $errori], 400);
    }

    $maxId = 0;
    foreach ($libri as $existente) {
        $maxId = max($maxId, $existente['id']);
    }
    $libro['id'] = $maxId + 1;
    $libri[] = $libro;
    salva($libri);
    rispondi($libro, 201);
}

// DELETE: elimina il libro corrispondente all'ID richiesto.
if ($metodo === 'DELETE') {
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id === false) {
        rispondi(['errore' => 'ID non valido'], 400);
    }

    foreach ($libri as $indice => $libro) {
        if ($libro['id'] === $id) {
            array_splice($libri, $indice, 1);
            salva($libri);
            http_response_code(204);
            exit;
        }
    }
    rispondi(['errore' => 'Libro non trovato'], 404);
}

// Gli altri metodi sono ammessi solo per la lettura.
if ($metodo !== 'GET') {
    rispondi(['errore' => 'Metodo non supportato'], 405);
}

// GET con id: restituisce il dettaglio del libro richiesto.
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

// GET con autore: filtra per nome; senza parametri restituisce l'elenco completo.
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