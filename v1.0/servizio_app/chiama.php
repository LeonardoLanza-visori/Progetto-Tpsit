<?php
// Invia una richiesta HTTP a un altro servizio.
// Restituisce [codice, testo]: il codice di risposta e il corpo come testo.
function chiama($metodo, $url, $corpo = '') {
    $contesto = stream_context_create(['http' => [
        'method'        => $metodo,
        'header'        => "Content-Type: application/json\r\n",
        'content'       => $corpo,
        'ignore_errors' => true,      // legge il corpo anche con 400, 404...
    ]]);
    $testo = @file_get_contents($url, false, $contesto);
    if ($testo === false) {
        return [502, json_encode(['errore' => 'Servizio dati non raggiungibile'])];
    }
    // $http_response_header[0] è la riga di stato, per esempio "HTTP/1.1 201 Created"
    preg_match('#HTTP/\S+ (\d{3})#', $http_response_header[0], $m);
    return [(int) $m[1], $testo];
}
