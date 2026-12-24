@echo off
echo ========================================
echo SET STATIC IP - PERMANENT
echo ========================================
echo.
echo This will set PERMANENT static IP for Arnet connection:
echo.
echo   IP Address: 10.101.1.100
echo   Subnet Mask: 255.255.255.0
echo   Default Gateway: 10.101.1.1
echo   DNS: 8.8.8.8 (Google DNS)
echo.
echo Press Ctrl+C to cancel, or
pause

echo.
echo Setting static IP...
netsh interface ip set address name="Ethernet" static 10.101.1.100 255.255.255.0 10.101.1.1

echo.
echo Setting DNS servers...
netsh interface ip set dns name="Ethernet" static 8.8.8.8
netsh interface ip add dns name="Ethernet" 8.8.4.4 index=2

echo.
echo ========================================
echo STATIC IP CONFIGURED!
echo ========================================
echo.
echo Configuration:
netsh interface ip show config name="Ethernet"

echo.
echo Testing connection to Arnet...
ping -n 4 10.101.1.1

echo.
echo ========================================
echo If ping successful, you're ready for Sunlite!
echo ========================================
echo.
pause
