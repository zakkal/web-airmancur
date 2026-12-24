@echo off
echo ========================================
echo   STARTING LARAVEL FRESH (MQTT VERSION)
echo ========================================
echo.

cd /d "%~dp0"

echo [1/3] Clearing ALL caches...
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
echo.

echo [2/3] Starting Laravel server...
start "Laravel MQTT Server" cmd /k "cd /d %~dp0 && php artisan serve --host=0.0.0.0 --port=8000"
timeout /t 3 >nul
echo.

echo [3/3] Testing keyframes API...
timeout /t 2 >nul
curl http://127.0.0.1:8000/api/test/keyframes
echo.
echo.

echo ========================================
echo   READY!
echo ========================================
echo.
echo Now open browser: http://127.0.0.1:8000/show-decoder-config
echo.
pause
