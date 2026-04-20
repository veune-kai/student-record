@echo off
set HOST=%1
set PORT=%2

if "%HOST%"=="" set HOST=127.0.0.1
if "%PORT%"=="" set PORT=8000

echo Starting PHP server at http://%HOST%:%PORT%
php -S %HOST%:%PORT% -t .
