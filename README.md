# Progetto-Tpsit

## Ultimo Compito
<!-- LATEST_ASSIGNMENT_START -->
👉 **[v1.0](https://classroom.google.com/c/ODg1MTEzNDc0MzQ4/a/ODk4MjczMzI1NjQ2/details)**
<!-- LATEST_ASSIGNMENT_END -->


## Componenti
1. _Leonardo Lanza_
2. _Alessandro Carraro_

| __Comando__ | __Che cosa fa__ |
| :---------- | :-------------- |
| _git clone URL_ | Copia un repository da Github |
| _git status_ | Mostra che cosa è cambiato | 
| _git add FILE_ | Prepara il file per il commt | 
| _git commit -m "..."_ | Salva nella cronologia |
| _git push_ | Invia su GitHub |
| _git pull_ | Riceve da GitHub |
| _git switch -c NOME_ | Crea un branch e ci passa |
| _git switch NOME_ | Cambia branch |
| _git branch_ | Elenca i branch |
| _git log --oneline_ | Cronologia dei commit |

# Titolo-B

## Note per Esercizio v0.1 per 23/11/26
> Per visualizzare index.php su browser spostare tutta la cartella in __"C:\xampp\php"__ ed eseguire questo comando nel terminale --> __.\php.exe -S localhost:8000 -t "C:\xampp\php\Progetto\Progetto-Tpsit\miaCartella"__

## Note per esercizio v0.2 per 30/11/26
> Fermarsi a _Consegna 1_ / _Pagina 5_
<img width="624" height="108" alt="image" src="https://github.com/user-attachments/assets/3ec4db50-89f3-4cb7-ad4c-fdb563e2567e" />

> Parte 5 esercizio v0.2
<img width="628" height="167" alt="image" src="https://github.com/user-attachments/assets/03312413-d968-44f8-bd21-7817179df5ab" />

## Apache e HTTPS _(esercizio 09/12 - Eseguito fino a esercizio 2)_
> Lavorare in C:\xampp\htdocs\TPSIT, con il contenuto di v0.2

1. Richiedo elenco (index.html) --> _::1 - - [09/Dec/2026:13:10:35 +0100] "GET /TPSIT/api.php?stat=pagine HTTP/1.1" 200 32 "http://localhost/TPSIT/" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36"_

2. Richiedo ID 1 --> _::1 - - [09/Dec/2026:13:12:03 +0100] "GET /TPSIT/api.php?id=1 HTTP/1.1" 200 137 "http://localhost/TPSIT/" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36"_

3. Richiedo ID 16 (404) --> _::1 - - [09/Dec/2026:13:12:43 +0100] "GET /TPSIT/api.php?id=16 HTTP/1.1" 404 30 "http://localhost/TPSIT/" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36"_

## Esercizio 1 - 15/12
Terminando il _servizio dati_ mentre _servizio app_ è in esecuzione e eseguendo la richhiesta _curl.exe -i localhost:8002/app.php_ viene restituito __502: Bad Gateway__
> ```http
> HTTP/1.1 502 Bad Gateway
> Host: localhost:8002
> Date: Tue, 15 Dec 2026 10:07:57 GMT
> Connection: close
> X-Powered-By: PHP/8.0.30
> Content-Type: application/json; charset=utf-8
> Access-Control-Allow-Origin: *
> 
> {"errore":"Servizio dati non raggiungibile"}
> ```

## Documentazione dell'architettura di v0.3 - 15/12
| __Servizio__ | __Come si avvia__ | __Porta__ | __Cosa fa__ |
| :----------- | :---------------- | :-------- | :---------- |
| Servizio dati | C:\xampp\php\php.exe -S localhost:8001 -t servizio_dati | 8001 | Conosce e visualizza dati.json in base a cosa riceve: 1. Se non riceve nulla restituisce tutto dati.json. 2. Se riceve __id__ allora restituisce il libro con l'id corrispondente (400 se id invalido, 404 se libro con __id__ insistente). 3. Se riceve __autore__ allora restituisce il/i libro/i con l'autore corrispondente/i (non implementato codice errore) |
| Servizio app | C:\xampp\php\php.exe -S localhost:8002 -t servizio_app | 8002 | Chiede i dati attraverso HTTP e restituisce: 1. Il numero totale di libri, la media di pagine, il numero di libri per ogni genere. Inoltre ordina i generi dal più frequente al meno frequente; a parità di conteggio, li ordina alfabeticamente. 2. Se il servizio non risponde allora __502 (Bad GW)__ |

### Schema con le frecce delle richieste (Documentazione dell'architettura di v0.3)

```text
Browser ---> servizio app (8002) (HTTP)---> servizio dati (8001)

                  |                                |
                  |                                |
                  v                                v
             JSON (app.php)     (<------)    JSON (dati.php)
```


### Tabella di endpoint (Documentazione dell'architettura di v0.3)
| __Servizio__ | __Richiesta__ | __Risposta__ | __Codici possibili__ |
|:-------------|:--------------|:-------------|:---------------------|
| dati | GET /dati.php | Elenco in JSON | 200, 500, 500 | 
| dati | GET /dati.php?id=anyValid ( $_GET['id'] ) | Un libro con id corrispondente | 200, 400, 404 |
| dati | GET /dati.php?autore=anyValid ( $_GET['autore'] ) | I libri con autore corrispondente | 200, [] (Nessun codice di errore previsto, dato che l'autore potrebbe non esserci) |
| app | GET /app.php | # totale libri, Media pagine, # libri x genere | 200, 502, 502 |

> Dopo aver avviato i due servizi con avvia.bat, premendo Cerca nel browser index.html esegue carica() e invia in parallelo richieste a http://localhost:8001/dati.php e http://localhost:8002/app.php. dati.php legge dati.json e restituisce il risultato in JSON; app.php richiede al servizio dati l’elenco completo e calcola le statistiche. JavaScript converte le risposte JSON e aggiorna la tabella dei libri, le statistiche e la tabella dei generi.

> Nel caso _servizio dati_ non risponda viene gestito con codice 502 (riga 37 a 44 app.php), si gestisce sia la casistica "Servizio dati non raggiungibile" sia "Risposta non valida dal servizio dati"


## Esercizio 1 - v1.0
Verifica funzionamento _test_api.php_
> OK  elenco: codice 200
> OK  elenco: almeno 12 elementi
> OK  dettaglio inesistente: 404
> OK  dettaglio esistente: codice 200
> OK  dettaglio esistente: id corretto
> OK  aggiunta valida: codice 201
> OK  aggiunta valida: id ricevuto
> OK  aggiunta non valida: codice 400
> OK  lettura aggiunto: codice 200
> OK  lettura aggiunto: id corretto
> OK  eliminazione: codice 204
> OK  eliminazione ripetuta: codice 404
> OK  statistica app: codice 200
> OK  statistica app: dati ricevuti
> 
> Risultato: 14 superati, 0 falliti


## Esercizio 2 - v1.0

#### Comando
> curl.exe -i -X POST -H "Content-Type: application/json" -d "@nuovo.json" http://localhost:8001/dati.php

- Situazione con tutti i campi completi
 ```text
  HTTP/1.1 201 Created
  Host: localhost:8001
  Date: Mon, 28 Dec 2026 19:27:01 GMT
  Connection: close
  X-Powered-By: PHP/8.2.12
  Content-Type: application/json; charset=utf-8
  Access-Control-Allow-Origin: *

  {"titolo":"Il nome della rosa","autore":"Umberto Eco","anno":1980,"pagine":512,"disponibile":true,"generi":["giallo","narrativa"],"id":19}
```
> Da notare, ogni volta che viene eseguito il comando viene eseguita una scrittura automatica su dati.json del contenuto di nuovo.json, pertanto id progredirà.

- Situazione con campo _disponibile_ mancante
```text
  HTTP/1.1 400 Bad Request
  Host: localhost:8001
  Date: Mon, 28 Dec 2026 19:29:52 GMT
  Connection: close
  X-Powered-By: PHP/8.2.12
  Content-Type: application/json; charset=utf-8
  Access-Control-Allow-Origin: *
  
  {"errori":["disponibile: valore booleano obbligatorio"]}
```

## Esercizio 3 - v1.0

#### Comando
> curl.exe -i -X DELETE "http://localhost:8001/dati.php?id=13"

- Situzione 204 (record trovato in _dati.json_ e eliminato con successo)
```text
HTTP/1.1 204 No Content
Host: localhost:8001
Date: Mon, 28 Dec 2026 19:52:05 GMT
Connection: close
X-Powered-By: PHP/8.2.12
Content-Type: application/json; charset=utf-8
Access-Control-Allow-Origin: *
```

- Situzione 404 (record non trovato in _dati.json_)
```
HTTP/1.1 404 Not Found
Host: localhost:8001
Date: Mon, 28 Dec 2026 19:52:13 GMT
Connection: close
X-Powered-By: PHP/8.2.12
Content-Type: application/json; charset=utf-8
Access-Control-Allow-Origin: *

{"errore":"Libro non trovato"}
```

- Situzione 405 (situazione non gestita - esempio con metodo PATCH)

#### Comando
> curl.exe -i -X PATCH "http://localhost:8001/dati.php?id=13"
```
HTTP/1.1 405 Method Not Allowed
Host: localhost:8001
Date: Mon, 28 Dec 2026 19:52:29 GMT
Connection: close
X-Powered-By: PHP/8.2.12
Content-Type: application/json; charset=utf-8
Access-Control-Allow-Origin: *

{"errore":"Metodo non supportato"}
```
