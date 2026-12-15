@echo off
REM Nhar 1 : prepare le projet (fichier .env, cle, base MySQL, tables) puis lance le site
cd /d "%~dp0"
title CareerPath - Nhar 1

REM ---- Trouver PHP (celui de XAMPP) ----
set "PHP=php"
where php >nul 2>nul
if not errorlevel 1 goto php_ok
if exist "C:\xampp\php\php.exe" set "PHP=C:\xampp\php\php.exe"
if exist "%USERPROFILE%\OneDrive\Desktop\OOOOOO\php\php.exe" set "PHP=%USERPROFILE%\OneDrive\Desktop\OOOOOO\php\php.exe"
:php_ok
echo PHP utilise : %PHP%

REM ---- 1. Creer .env a partir du modele ----
if not exist ".env" (
  copy .env.example .env >nul
  echo [1] Fichier .env cree depuis .env.example
) else (
  echo [1] Fichier .env deja present
)

REM ---- 2. Mettre MySQL (base careerpath_app) dans .env ----
powershell -NoProfile -Command "$c = Get-Content .env; $c = $c -replace '^DB_CONNECTION=.*','DB_CONNECTION=mysql' -replace '^#?\s*DB_HOST=.*','DB_HOST=127.0.0.1' -replace '^#?\s*DB_PORT=.*','DB_PORT=3306' -replace '^#?\s*DB_DATABASE=.*','DB_DATABASE=careerpath_app' -replace '^#?\s*DB_USERNAME=.*','DB_USERNAME=root' -replace '^#?\s*DB_PASSWORD=.*','DB_PASSWORD='; Set-Content -Path .env -Value $c -Encoding ASCII"
echo [2] .env : DB_CONNECTION=mysql, DB_DATABASE=careerpath_app

REM ---- 3. Generer la cle de l'application ----
"%PHP%" artisan key:generate --force
echo [3] APP_KEY generee

REM ---- 4. Creer la base si elle n'existe pas ----
"%PHP%" -r "try { $p = new PDO('mysql:host=127.0.0.1;port=3306', 'root', ''); $p->exec('CREATE DATABASE IF NOT EXISTS careerpath_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'); echo '[4] Base careerpath_app OK'.PHP_EOL; } catch (Exception $e) { echo 'ERREUR : MySQL ne repond pas. Demarrez MySQL dans XAMPP puis relancez.'.PHP_EOL; exit(1); }"
if errorlevel 1 (
  pause
  exit /b 1
)

REM ---- 5. Creer les tables (migrations) ----
"%PHP%" artisan config:clear
"%PHP%" artisan migrate --force
echo [5] Tables creees

REM ---- 6. Lancer le site ----
echo.
echo Site : http://127.0.0.1:8000   (pour arreter : fermez cette fenetre)
start "" cmd /c "timeout /t 3 >nul & start http://127.0.0.1:8000"
"%PHP%" artisan serve
pause
