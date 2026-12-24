@echo off
echo ========================================
echo SETUP ART-NET - ETHERNET 2
echo ========================================
echo.

echo [1] Setting IP di Ethernet 2 ke 2.0.0.100...
netsh interface ip set address name="Ethernet 2" static 2.0.0.100 255.0.0.0

timeout /t 3 >nul

echo.
echo [2] Checking IP configuration...
ipconfig | findstr /C:"Ethernet 2" /A:3

echo.
echo [3] Testing connection to Art-Net box (2.0.0.11)...
ping -n 4 2.0.0.11

echo.
echo ========================================
if %errorlevel% equ 0 (
    echo SUCCESS! Art-Net box found at 2.0.0.11
    echo Now you can configure Sunlite with IP: 2.0.0.11
) else (
    echo FAILED! Art-Net box not responding.
    echo Check:
    echo 1. Power ON Art-Net box
    echo 2. Ethernet cable connected to Ethernet 2 port
    echo 3. LED on Art-Net box is lit
)
echo ========================================
pause
