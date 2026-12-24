@echo off
echo ========================================
echo   RESTARTING LARAVEL MQTT VERSION
echo ========================================
echo.

cd /d "%~dp0"

echo [1/4] Clearing cache...
php artisan config:clear
php artisan cache:clear
php artisan view:clear
echo.

echo [2/4] Stopping any existing Laravel server...
taskkill /F /IM php.exe >nul 2>&1
timeout /t 2 >nul
echo.

echo [3/4] Starting Laravel server...
start "Laravel MQTT Server" cmd /k "cd /d %~dp0 && echo Laravel Server Starting... && php artisan serve --host=0.0.0.0 --port=8000"
timeout /t 3 >nul
echo.

echo [4/4] Opening browser...
start http://127.0.0.1:8000/effect-tester
echo.

echo ========================================
echo   READY TO TEST!
echo ========================================
echo.
echo Server: http://127.0.0.1:8000
echo Effect Tester: http://127.0.0.1:8000/effect-tester
echo.
echo NOTES:
echo - Effect Tester now uses MQTT (not HTTP)
echo - ESP32 must be connected to MQTT broker
echo - Check Serial Monitor to see MQTT messages
echo.
pause
