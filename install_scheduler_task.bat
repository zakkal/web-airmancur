@echo off
echo ========================================
echo   INSTALL SCHEDULER AS WINDOWS SERVICE
echo ========================================
echo.
echo This will install the scheduler to run automatically
echo in background - even after PC restart!
echo.
echo Please run this as Administrator
echo.
pause

REM Get current directory
set PROJECT_DIR=%~dp0

REM Create task to run scheduler every minute
schtasks /create /tn "AirMancurAutoScheduler" /tr "cmd /c cd /d %PROJECT_DIR% && php artisan shows:play-scheduled" /sc minute /mo 1 /f /rl HIGHEST

if %errorlevel% equ 0 (
    echo.
    echo ========================================
    echo   SUCCESS! Scheduler Installed
    echo ========================================
    echo.
    echo The scheduler will now run automatically:
    echo - Every 1 minute
    echo - Even after restart
    echo - In background (no window)
    echo.
    echo To uninstall: run uninstall_scheduler.bat
    echo.
) else (
    echo.
    echo ========================================
    echo   ERROR! Please run as Administrator
    echo ========================================
    echo.
    echo Right-click this file and select "Run as Administrator"
    echo.
)

pause
