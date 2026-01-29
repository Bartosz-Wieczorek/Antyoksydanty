@echo off
echo Uruchamianie serwera MovieFind pod adresem http://localhost:8000...
echo Aby zatrzymac, nacisnij CTRL+C
cd /d "%~dp0"
php -S localhost:8000 -t public
pause
