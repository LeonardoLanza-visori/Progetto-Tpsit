| __Richiesta__ | __Cosa chiede__ | __Codice__ | __Content-Type__ | __Riga di accesso.log__ |
|:--------------|:----------------|:-----------|:-----------------|:------------------------|
| 1. Elenco completo | La pagina intera | 200 | application/json; charset=utf-8 | ::1 - - [09/Dec/2026:21:08:13 +0100] "GET /TPSIT/api.php HTTP/1.1" 200 2030 "-" "curl/8.23.0" |
| 2. Dettaglio di un id esistente | Tutti i dati del libro con id --> 3 | 200 | application/json; charset=utf-8 | ::1 - - [09/Dec/2026:20:50:56 +0100] "GET /TPSIT/api.php?id=3 HTTP/1.1" 200 139 "-" "curl/8.23.0" |
| 3. Dettaglio di un id inesistente | Tutti i dati del libro con id --> 16 (ovvero nulla, dato che restituisce __404 Not Found__) | 404 |application/json; charset=utf-8 | ::1 - - [09/Dec/2026:21:08:27 +0100] "GET /TPSIT/api.php?id=16 HTTP/1.1" 404 30 "-" "curl/8.23.0" |

