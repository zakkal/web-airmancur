@echo off
echo ============================================================
echo MONAS DUAL-SHOW WEB CONTROL - STARTING...
echo ============================================================
echo.

cd /d "%~dp0"

echo [1/2] Starting Laravel server...
start "MONAS Web Server" cmd /k "php artisan serve"

timeout /t 3 /nobreak >nul

echo [2/2] Opening browser...
start http://localhost:8000/monas-control

echo.
echo ============================================================
echo MONAS WEB CONTROL READY!
echo ============================================================
echo.
echo Web URL: http://localhost:8000/monas-control
echo.
echo Features:
echo   - Auto-Sequence: Show 1 -^> 5s pause -^> Show 2
echo   - Individual Show Control
echo   - Real-time Status
echo   - Audio Sync
echo.
echo Press Ctrl+C in the server window to stop
echo ============================================================
