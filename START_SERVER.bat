@echo off
title Air Mancur Controller - SERVER
color 0A

echo.
echo ╔═══════════════════════════════════════════════╗
echo ║  AIR MANCUR SMART CONTROLLER - RUNNING        ║
echo ╚═══════════════════════════════════════════════╝
echo.
echo Server is starting...
echo.
echo ═══════════════════════════════════════════════
echo.
echo ✓ Server RUNNING di http://localhost:8000
echo.
echo Buka browser dan akses:
echo   → http://localhost:8000
echo.
echo JANGAN TUTUP WINDOW INI!
echo Minimize saja biar server tetap jalan.
echo.
echo Tekan Ctrl+C untuk stop server.
echo.
echo ═══════════════════════════════════════════════
echo.

php artisan serve --host=0.0.0.0 --port=8000

pause
