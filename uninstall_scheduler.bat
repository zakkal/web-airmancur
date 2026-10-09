@echo off
echo ========================================
echo   UNINSTALL AUTO SCHEDULER
echo ========================================
echo.

schtasks /delete /tn "AirMancurAutoScheduler" /f

if %errorlevel% equ 0 (
    echo.
    echo SUCCESS! Scheduler uninstalled
    echo.
) else (
    echo.
    echo Scheduler not found or already removed
    echo.
)

pause
