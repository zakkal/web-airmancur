@echo off
echo ========================================
echo FINDING ART-NET DEVICE - COMPREHENSIVE SCAN
echo ========================================
echo.

echo Current IP Configuration:
ipconfig | findstr /i "IPv4 Ethernet"
echo.

echo ========================================
echo Testing Common Art-Net IPs...
echo ========================================

echo [Test 1] Trying 2.0.0.1...
ping -n 1 -w 500 2.0.0.1 | findstr /i "Reply TTL bytes"

echo [Test 2] Trying 2.10.10.1...
ping -n 1 -w 500 2.10.10.1 | findstr /i "Reply TTL bytes"

echo [Test 3] Trying 10.0.0.1...
ping -n 1 -w 500 10.0.0.1 | findstr /i "Reply TTL bytes"

echo [Test 4] Trying 10.101.1.1...
ping -n 1 -w 500 10.101.1.1 | findstr /i "Reply TTL bytes"

echo.
echo ========================================
echo Checking Ethernet Link Status...
echo ========================================
netsh interface ip show config name="Ethernet"

echo.
echo ========================================
echo RECOMMENDATION:
echo ========================================
echo 1. If NO replies above, Arnet IP might be different
echo 2. Check Arnet manual or sticker for default IP
echo 3. Try using DHCP (connect via router) instead
echo 4. Or use Arnet config software to find device
echo.
pause
