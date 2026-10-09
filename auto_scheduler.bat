@echo off
echo ========================================
echo   AUTO SCHEDULER - Running Every 5s
echo ========================================
echo.
echo Press CTRL+C to stop
echo.

:loop
php artisan shows:play-scheduled
timeout /t 5 /nobreak >nul
goto loop
