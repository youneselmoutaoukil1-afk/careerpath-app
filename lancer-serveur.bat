@echo off
cd /d "%~dp0"
echo Mise a jour de la base de donnees (nouvelles migrations)...
php artisan migrate --force
echo.
echo Lancement de Laravel sur http://127.0.0.1:8002
echo (Ne ferme pas cette fenetre)
php artisan serve --port=8002
pause
