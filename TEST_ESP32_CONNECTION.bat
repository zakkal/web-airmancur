@echo off
echo ========================================
echo TEST ESP32 CONNECTION
echo ========================================
echo.

echo [1] Testing 192.168.4.1 (AP mode)...
curl -s -m 3 http://192.168.4.1/status
echo.

echo [2] Testing 192.168.43.51 (Station mode - from code)...
curl -s -m 3 http://192.168.43.51/status
echo.

echo [3] Scan network for ESP32...
echo Checking common IPs...

for /L %%i in (1,1,254) do (
    ping -n 1 -w 100 192.168.1.%%i >nul 2>&1
    if !errorlevel! equ 0 (
        curl -s -m 1 http://192.168.1.%%i/status 2>nul | findstr "playing" >nul
        if !errorlevel! equ 0 echo Found ESP32 at: 192.168.1.%%i
    )
)

echo.
echo ========================================
pause
