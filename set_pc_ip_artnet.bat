@echo off
echo ========================================
echo SET PC IP UNTUK ARTNET
echo ========================================
echo.
echo Setting IP laptop ke 2.0.0.100...
echo Artnet ada di 2.0.0.1
echo.

netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0 2.0.0.1

timeout /t 2 /nobreak > nul

echo.
echo Checking...
ipconfig | findstr /i "IPv4 Subnet"

echo.
echo Testing ping ke Artnet...
ping -n 4 2.0.0.1

echo.
echo ========================================
echo DONE!
echo ========================================
echo.
echo PC IP: 2.0.0.100
echo Artnet IP: 2.0.0.1
echo.
pause
