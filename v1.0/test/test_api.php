<?php
// Test automatici. Con i due servizi avviati: php test/test_api.php
// Ogni test chiama verifica(nome, valore atteso, valore ottenuto).
const DATI = 'http://localhost:8001/dati.php';
const APP  = 'http://localhost:8002/app.php';

$ok = 0;
$ko = 0;

// Invia una richiesta e restituisce [codice, corpo decodificato]
function richiesta($metodo, $url, $corpo = null) {
    $contesto = stream_context_create(['http' => [
        'method'        => $metodo,
        'header'        => "Content-Type: application/json\r\n",
        'content'       => $corpo === null ? '' : json_encode($corpo),
        'ignore_errors' => true]]);
    $testo = @file_get_contents($url, false, $contesto);
    if ($testo === false || !isset($http_response_header[0])) {
        return [0, null];
    }
    preg_match('#HTTP/\S+ (\d{3})#', $http_response_header[0], $m);
    return [isset($m[1]) ? (int) $m[1] : 0, json_decode($testo, true)];
}

function verifica($nome, $atteso, $reale) {
    global $ok, $ko;
    if ($atteso === $reale) { $ok++; echo "OK  $nome\n"; }
    else { $ko++; echo "KO  $nome (atteso " . json_encode($atteso) . ", ottenuto " . json_encode($reale) . ")\n"; }
}

// ---- Esempi già pronti -------------------------------------------------
[$c, $d] = richiesta('GET', DATI);
verifica('elenco: codice 200', 200, $c);
verifica('elenco: almeno 12 elementi', true, is_array($d) && count($d) >= 12);

[$c, $d] = richiesta('GET', DATI . '?id=9999');
verifica('dettaglio inesistente: 404', 404, $c);

// ---- Test del ciclo completo ------------------------------------------------
[$c, $d] = richiesta('GET', DATI . '?id=1');
verifica('dettaglio esistente: codice 200', 200, $c);
verifica('dettaglio esistente: id corretto', 1, is_array($d) ? ($d['id'] ?? null) : null);

$nuovo = [
    'titolo' => 'Libro di prova',
    'autore' => 'Autore di prova',
    'anno' => 2026,
    'pagine' => 123,
    'disponibile' => true,
    'generi' => ['test'],
];
[$c, $d] = richiesta('POST', DATI, $nuovo);
verifica('aggiunta valida: codice 201', 201, $c);
$nuovoId = is_array($d) ? ($d['id'] ?? null) : null;
verifica('aggiunta valida: id ricevuto', true, is_int($nuovoId));

[$c] = richiesta('POST', DATI, ['titolo' => '']);
verifica('aggiunta non valida: codice 400', 400, $c);

[$c, $d] = richiesta('GET', DATI . '?id=' . $nuovoId);
verifica('lettura aggiunto: codice 200', 200, $c);
verifica('lettura aggiunto: id corretto', $nuovoId, is_array($d) ? ($d['id'] ?? null) : null);

[$c] = richiesta('DELETE', DATI . '?id=' . $nuovoId);
verifica('eliminazione: codice 204', 204, $c);

[$c] = richiesta('DELETE', DATI . '?id=' . $nuovoId);
verifica('eliminazione ripetuta: codice 404', 404, $c);

[$c, $d] = richiesta('GET', APP . '?stat=1');
verifica('statistica app: codice 200', 200, $c);
verifica('statistica app: dati ricevuti', true, is_array($d) && isset($d['totale']));

echo "\nRisultato: $ok superati, $ko falliti\n";
exit($ko > 0 ? 1 : 0);
