@echo off
echo ================================================
echo   FIX CHROME SERVICE WORKER - NUCLEAR OPTION
echo ================================================
echo.
echo This will CLEAR Chrome cache and service workers
echo Only use if schedule auto-play completely broken
echo.
pause
echo.

echo Checking if Chrome is running...
tasklist /FI "IMAGENAME eq chrome.exe" 2>NUL | find /I /N "chrome.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo Chrome is running. Closing all Chrome windows...
    taskkill /IM chrome.exe /F
    timeout /t 3
) else (
    echo Chrome is not running.
)

echo.
echo Deleting Chrome service worker cache...
RD /S /Q "%LocalAppData%\Google\Chrome\User Data\Default\Service Worker" 2>NUL
if exist "%LocalAppData%\Google\Chrome\User Data\Default\Service Worker" (
    echo Failed to delete service worker folder
) else (
    echo Service worker folder deleted!
)

echo.
echo Deleting Chrome cache...
RD /S /Q "%LocalAppData%\Google\Chrome\User Data\Default\Cache" 2>NUL
if exist "%LocalAppData%\Google\Chrome\User Data\Default\Cache" (
    echo Failed to delete cache folder
) else (
    echo Cache folder deleted!
)

echo.
echo Deleting Chrome Code Cache...
RD /S /Q "%LocalAppData%\Google\Chrome\User Data\Default\Code Cache" 2>NUL

echo.
echo ================================================
echo   DONE!
echo ================================================
echo.
echo Now restart Chrome and test schedule auto-play
echo Use START_SHOW_MANAGER.bat to open with audio enabled
echo.
pause
