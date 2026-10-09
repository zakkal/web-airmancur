@echo off
title Air Mancur Controller - INSTALLER
color 0B

echo.
echo ╔═══════════════════════════════════════════════╗
echo ║  AIR MANCUR SMART CONTROLLER - INSTALLER      ║
echo ╚═══════════════════════════════════════════════╝
echo.
echo Installer akan setup system secara otomatis.
echo Tunggu hingga selesai...
echo.
echo ═══════════════════════════════════════════════
echo.

REM Check if PHP installed
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP belum terinstall!
    echo.
    echo Silakan install PHP terlebih dahulu:
    echo https://windows.php.net/download/
    echo.
    pause
    exit
)

REM Check if Composer installed
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Composer belum terinstall!
    echo.
    echo Silakan install Composer terlebih dahulu:
    echo https://getcomposer.org/download/
    echo.
    pause
    exit
)

REM Check if Node.js installed
node --version >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Node.js belum terinstall!
    echo.
    echo Silakan install Node.js terlebih dahulu:
    echo https://nodejs.org/
    echo.
    pause
    exit
)

echo [1/10] Menyalin file konfigurasi...
if not exist ".env" copy .env.example .env

echo [2/10] Generate Application Key...
php artisan key:generate --force

echo [3/10] Install dependencies PHP...
composer install --optimize-autoloader --no-dev --quiet

echo [4/10] Install dependencies JavaScript...
call npm install --silent

echo [5/10] Setup database...
php artisan migrate --force

echo [6/10] Build frontend assets...
call npm run build

echo [7/10] Optimize Laravel...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo [8/10] Link storage...
php artisan storage:link

echo [9/10] Setup auto-scheduler...
if exist "install_startup.bat" call install_startup.bat

echo [10/10] Selesai!
echo.
echo ═══════════════════════════════════════════════
echo.
echo ✓ INSTALASI BERHASIL!
echo.
echo System sudah siap digunakan.
echo.
echo Cara menjalankan:
echo   1. Double-click: START_SERVER.bat
echo   2. Buka browser: http://localhost:8000
echo.
echo ═══════════════════════════════════════════════
echo.
pause
