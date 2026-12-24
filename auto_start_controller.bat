@echo off
REM =============================================
REM Auto-Start Laravel Controller for ESP32
REM Buat laptop di Yogya yang connect ke ESP32
REM =============================================

echo Starting Laravel Controller...
echo.

REM Ganti path ini sesuai lokasi project kamu
cd /d "C:\projectwater\projectwater mqtt"

REM Check if Laravel exists
if not exist "artisan" (
    echo ERROR: File artisan tidak ditemukan!
    echo Pastikan path project sudah benar.
    pause
    exit
)

REM Install dependencies jika belum (optional - cuma pas pertama kali)
REM composer install --no-dev --optimize-autoloader

REM Start Laravel server
echo Laravel Controller is RUNNING on http://localhost:8000
echo.
echo JANGAN TUTUP WINDOW INI!
echo Minimize aja biar jalan di background.
echo.

php artisan serve --host=0.0.0.0 --port=8000

pause
