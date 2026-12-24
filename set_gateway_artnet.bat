@echo off
echo ========================================
echo SET GATEWAY TO ARNET IP
echo ========================================
echo.
echo This will set Arnet (10.101.1.1) as default gateway.
echo.
pause

netsh interface ip set address name="Ethernet" static 10.101.1.100 255.255.255.0 10.101.1.1

echo.
echo Done! Gateway set to 10.101.1.1
echo.
echo Testing connection...
ping -n 4 10.101.1.1

echo.
pause
