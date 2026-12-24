@echo off
echo ========================================
echo CHECKING ARNET CONNECTION
echo ========================================
echo.

echo [1] Checking Network Adapter Status...
echo ========================================
ipconfig | findstr /i "Ethernet IPv4 Subnet"
echo.

echo [2] Checking Physical Connection...
echo ========================================
netsh interface show interface | findstr /i "Ethernet"
echo.

echo [3] Scanning ARP Table (Devices in Network)...
echo ========================================
arp -a | findstr /i "2.0.0 10.0.0 192.168"
echo.

echo [4] Pinging Common Art-Net IPs...
echo ========================================
echo Testing 2.0.0.1...
ping -n 2 -w 500 2.0.0.1 | findstr /i "Reply TTL"
echo.
echo Testing 2.10.10.1...
ping -n 2 -w 500 2.10.10.1 | findstr /i "Reply TTL"
echo.
echo Testing 10.0.0.1...
ping -n 2 -w 500 10.0.0.1 | findstr /i "Reply TTL"
echo.

echo [5] Checking if Art-Net port 6454 is accessible...
echo ========================================
netstat -an | findstr ":6454"
echo.

echo ========================================
echo SCAN COMPLETE
echo ========================================
echo.
echo If you see "Reply from" above, that IP is your Arnet!
echo If all timeouts, check cable connection or use router.
echo.
pause
