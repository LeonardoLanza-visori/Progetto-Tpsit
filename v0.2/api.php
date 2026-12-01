<?php
// v0.4 - elenco, filtro per autore, dettaglio con 404, statistica pagine, conteggio per categoria
header('Content-Type: application/json; charset=utf-8');

function rispondi($dati, $codice = 200) {
    http_response_code($codice);
    echo json_encode($dati, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Conta i libri per categoria (genere).
 * Un libro con più generi viene contato in ciascuna delle sue categorie.
 * Restituisce un elenco ordinato per numero di libri (decrescente), poi per nome.
 */
function contaPerCategoria(array $libri) {
    $conteggi = [];
    foreach ($libri as $l) {
        foreach (array_unique($l['generi']) as $genere) {
            if (!isset($conteggi[$genere])) {
                $conteggi[$genere] = ['categoria' => $genere, 'libri' => 0, 'disponibili' => 0];
            }
            $conteggi[$genere]['libri']++;
            if ($l['disponibile']) {
                $conteggi[$genere]['disponibili']++;
            }
        }
    }
    $risultato = array_values($conteggi);
    usort($risultato, function ($a, $b) {
        if ($a['libri'] !== $b['libri']) {
            return $b['libri'] - $a['libri'];
        }
        return strcmp($a['categoria'], $b['categoria']);
    });
    return $risultato;
}

$contenuto = file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . 'dati.json');
if ($contenuto === false) {
    rispondi(['errore' => 'Impossibile leggere il catalogo'], 500);
}
$libri = json_decode($contenuto, true);
if (!is_array($libri) || json_last_error() !== JSON_ERROR_NONE) {
    rispondi(['errore' => 'Catalogo non valido'], 500);
}

// api.php?id=3  ->  dettaglio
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

// api.php?stat=pagine  ->  statistica
if (isset($_GET['stat'])) {
    $tot = 0;
    foreach ($libri as $l) {
        $tot += $l['pagine'];
    }
    $numeroLibri = count($libri);
    rispondi([
        'pagine_medie' => $numeroLibri > 0 ? (int) round($tot / $numeroLibri) : 0,
        'totale' => $numeroLibri
    ]);
}

// api.php?conteggio=categorie  ->  numero di libri e di disponibili per ogni categoria
if (isset($_GET['conteggio'])) {
    if ($_GET['conteggio'] !== 'categorie') {
        rispondi(['errore' => 'Conteggio non supportato'], 400);
    }
    $categorie = contaPerCategoria($libri);
    rispondi(['totale_categorie' => count($categorie), 'categorie' => $categorie]);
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