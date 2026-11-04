@echo off
REM ============================================
REM PT. Istana Mulia Teknologi
REM Auto-Start Show Manager with Audio Enabled
REM ============================================

echo.
echo ========================================
echo   PT. Istana Mulia Teknologi
echo   Air Mancur Controller - Show Manager
echo ========================================
echo.
echo Starting Chrome with audio autoplay enabled...
echo.

REM Kill any existing Chrome processes to ensure clean start
taskkill /F /IM chrome.exe >nul 2>&1
timeout /t 2 /nobreak >nul

REM Start Chrome in fullscreen kiosk mode with autoplay enabled
start "" "C:\Program Files\Google\Chrome\Application\chrome.exe" ^
  --autoplay-policy=no-user-gesture-required ^
  --kiosk ^
  --app=http://localhost:8000/show-manager

echo.
echo Chrome started in kiosk mode!
echo Audio autoplay: ENABLED
echo Page: Show Manager
echo.
echo CTRL+ALT+F4 to exit kiosk mode
echo.
pause
