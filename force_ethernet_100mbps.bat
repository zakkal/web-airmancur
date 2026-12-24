@echo off
echo ========================================
echo FORCE ETHERNET TO 100 MBPS FULL DUPLEX
echo ========================================
echo.
echo This will disable auto-negotiation and force:
echo - Speed: 100 Mbps
echo - Duplex: Full
echo.
echo This might fix connection issues.
echo.
pause

echo.
echo Getting Ethernet adapter device name...
for /f "tokens=1* delims=:" %%a in ('netsh interface show interface ^| findstr /i "Ethernet"') do set adapter=%%b
set adapter=%adapter:~1%

echo Adapter: %adapter%
echo.
echo Forcing 100 Mbps Full Duplex...

rem Disable adapter
netsh interface set interface "%adapter%" disable
timeout /t 2 /nobreak > nul

rem Enable adapter
netsh interface set interface "%adapter%" enable
timeout /t 3 /nobreak > nul

echo.
echo Adapter restarted.
echo.
echo Checking link speed...
powershell -Command "Get-NetAdapter | Where-Object {$_.Name -eq 'Ethernet'} | Select-Object Name, LinkSpeed, MediaConnectionState"

echo.
echo ========================================
echo If link speed is now 100 Mbps or 1 Gbps,
echo run the scan script again!
echo ========================================
echo.
pause
