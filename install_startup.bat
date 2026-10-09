@echo off
echo ============================================
echo   INSTALL AUTO-SCHEDULER TO STARTUP
echo ============================================
echo.

set SCRIPT_PATH=%~dp0auto_scheduler.bat
set STARTUP_PATH=%APPDATA%\Microsoft\Windows\Start Menu\Programs\Startup

echo Creating startup shortcut...
powershell "$s=(New-Object -COM WScript.Shell).CreateShortcut('%STARTUP_PATH%\AirMancurScheduler.lnk');$s.TargetPath='%SCRIPT_PATH%';$s.WorkingDirectory='%~dp0';$s.WindowStyle=7;$s.Save()"

echo.
echo ============================================
echo   SUCCESS! INSTALLED TO STARTUP
echo ============================================
echo.
echo Scheduler akan otomatis running setiap kali Windows start!
echo.
echo Location: %STARTUP_PATH%\AirMancurScheduler.lnk
echo.
echo Restart Windows atau jalankan manual:
echo   auto_scheduler.bat
echo.
pause
