# Progetto-Tpsit

## Componenti
1. _Leonardo Lanza_
2. _Alessandro Carraro_

| __Comando__ | __Che cosa fa__ |
| :---------- | :-------------- |
| _git clone URL_ | Copia un repository da Github |
| _git status_ | Mostra che cosa è cambiato | 
| _git add FILE_ | Prepara il file per il commt | 
| _git commit -m "..."_ | Salva nella cronologia |
| _git push | Invia su GitHub |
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