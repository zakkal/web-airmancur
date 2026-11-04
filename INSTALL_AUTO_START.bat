@echo off
REM ============================================
REM PT. Istana Mulia Teknologi
REM Install Auto-Start for Windows Startup
REM ============================================

echo.
echo ========================================
echo   PT. Istana Mulia Teknologi
echo   Install Auto-Start
echo ========================================
echo.
echo This will configure the system to:
echo 1. Auto-start Laravel server on boot
echo 2. Auto-open Show Manager in kiosk mode
echo 3. Enable audio autoplay
echo.
echo IMPORTANT: Run this as Administrator!
echo.
pause

REM Get current directory
set CURRENT_DIR=%~dp0

REM Create startup script
echo @echo off > "%CURRENT_DIR%AUTO_STARTUP.bat"
echo cd /d "%CURRENT_DIR%" >> "%CURRENT_DIR%AUTO_STARTUP.bat"
echo start /min cmd /c "php artisan serve --host=0.0.0.0 --port=8000" >> "%CURRENT_DIR%AUTO_STARTUP.bat"
echo timeout /t 10 /nobreak >> "%CURRENT_DIR%AUTO_STARTUP.bat"
echo start "" "C:\Program Files\Google\Chrome\Application\chrome.exe" --autoplay-policy=no-user-gesture-required --kiosk --app=http://localhost:8000/show-manager >> "%CURRENT_DIR%AUTO_STARTUP.bat"

REM Add to Windows Startup folder
copy "%CURRENT_DIR%AUTO_STARTUP.bat" "%APPDATA%\Microsoft\Windows\Start Menu\Programs\Startup\Air_Mancur_Auto_Start.bat"

echo.
echo ========================================
echo   Installation Complete!
echo ========================================
echo.
echo Auto-start installed successfully!
echo.
echo The system will now:
echo - Start Laravel server automatically on boot
echo - Open Show Manager in kiosk mode
echo - Audio autoplay is ENABLED
echo.
echo Test by restarting your computer.
echo.
echo To uninstall: Delete this file:
echo %APPDATA%\Microsoft\Windows\Start Menu\Programs\Startup\Air_Mancur_Auto_Start.bat
echo.
pause
