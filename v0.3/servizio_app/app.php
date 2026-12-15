<?php
// Servizio app (porta 8002) v0.3: non ha i dati, li chiede al servizio dati
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

function rispondi($dati, $codice = 200) {
    http_response_code($codice);
    echo json_encode($dati, JSON_UNESCAPED_UNICODE);
    exit;
}

function conteggioPerGenere($libri) {
    $conteggi = [];
    foreach ($libri as $libro) {
        foreach ($libro['generi'] as $genere) {
            if (!isset($conteggi[$genere])) {
                $conteggi[$genere] = 0;
            }
            $conteggi[$genere]++;
        }
    }

    $risultato = [];
    foreach ($conteggi as $genere => $conteggio) {
        $risultato[] = ['genere' => $genere, 'libri' => $conteggio];
    }
    usort($risultato, function ($a, $b) {
        if ($a['libri'] !== $b['libri']) {
            return $b['libri'] - $a['libri'];
        }
        return strcmp($a['genere'], $b['genere']);
    });

    return $risultato;
}

$risposta = @file_get_contents('http://localhost:8001/dati.php');
if ($risposta === false) {
    rispondi(['errore' => 'Servizio dati non raggiungibile'], 502);
}
$libri = json_decode($risposta, true);
if (!is_array($libri) || isset($libri['errore'])) {
    rispondi(['errore' => 'Risposta non valida dal servizio dati'], 502);
}

// Statistica del progetto: totale dei libri e pagine medie
$totale = count($libri);
$tot = 0;
foreach ($libri as $l) {
    $tot += $l['pagine'];
}

rispondi([
    'totale'           => $totale,
    'pagine_medie'     => $totale > 0 ? (int) round($tot / $totale) : 0,
    'libri_per_genere' => conteggioPerGenere($libri),
]);