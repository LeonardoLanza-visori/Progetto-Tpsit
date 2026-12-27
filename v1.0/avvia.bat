@echo off
start "servizio dati" C:\xampp\php\php.exe -S localhost:8001 -t servizio_dati
start "servizio app" C:\xampp\php\php.exe -S localhost:8002 -t servizio_app
echo Servizio dati: http://localhost:8001/dati.php
echo Servizio app:  http://localhost:8002/index.html
