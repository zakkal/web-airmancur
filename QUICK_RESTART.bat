@echo off
echo ========================================
echo   QUICK RESTART - Fountain Controller
echo ========================================
echo.

REM Stop running PHP server if exists
echo [1/4] Stopping existing server...
taskkill /F /IM php.exe >nul 2>&1
timeout /t 1 /nobreak >nul

REM Clear only view cache (fastest)
echo [2/4] Clearing view cache...
cd /d "%~dp0"
php artisan view:clear >nul 2>&1

REM Start server with optimized settings
echo [3/4] Starting optimized server...
start /B php artisan serve --host=0.0.0.0 --port=8000

REM Wait for server to be ready
echo [4/4] Waiting for server...
timeout /t 2 /nobreak >nul

echo.
echo ========================================
echo   Server restarted successfully!
echo   Access: http://localhost:8000
echo ========================================
echo.
pause
