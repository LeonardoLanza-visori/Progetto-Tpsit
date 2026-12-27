# Architettura

## Schema

(disegno in testo: browser, servizio app, servizio dati, porte e frecce)

## Servizi e richieste

| Servizio | Richiesta | Che cosa fa | Codici possibili |
|----------|-----------|-------------|------------------|
| dati | `GET /dati.php` | Elenco | 200 |
| dati | `GET /dati.php?id=N` | Dettaglio | 200, 404 |
| dati | `POST /dati.php` | Aggiunge un elemento | 201, 400 |
| dati | `DELETE /dati.php?id=N` | Elimina un elemento | 204, 404 |
| app | `GET /app.php?stat=1` | Statistica | 200, 502 |

(completare con le richieste del proprio progetto e con le funzioni a scelta)

## Percorso di una richiesta di scrittura

(tre o quattro frasi: dal clic su «Aggiungi» alla riga che compare nella tabella)

## Funzioni a scelta

(per ciascuna: quale, come si usa, quali codici nuovi introduce)

## Come si avvia e si prova

(comandi per avviare i servizi, per eseguire i test)
