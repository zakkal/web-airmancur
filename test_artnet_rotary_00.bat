@echo off
echo ========================================
echo TEST ARTNET - ROTARY DIAL 0-0
echo ========================================
echo.
echo PASTIKAN:
echo   Universe dial = 0
echo   Sub-Net dial  = 0
echo.
echo LED di port Ethernet HARUS nyala hijau/kuning!
echo Kalau mati = kabel atau port rusak!
echo.
pause

echo.
echo [1] Checking network adapter...
ipconfig | findstr /i "Ethernet"
echo.

echo.
echo [2] Setting laptop IP ke 2.0.0.100...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 5 /nobreak > nul

echo.
echo [3] Testing 2.0.0.1 (default Art-Net IP)...
ping -n 8 2.0.0.1

if %errorlevel%==0 (
    echo.
    echo ========================================
    echo SUKSES! Artnet di 2.0.0.1
    echo ========================================
    goto :found
)

echo.
echo [4] Testing 10.0.0.1 (alternative Art-Net IP)...
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0
timeout /t 5 /nobreak > nul
ping -n 8 10.0.0.1

if %errorlevel%==0 (
    echo.
    echo ========================================
    echo SUKSES! Artnet di 10.0.0.1
    echo ========================================
    goto :found
)

echo.
echo [5] Checking ARP table...
arp -a | findstr /i "2.0.0 10.0.0"
echo.

echo.
echo [6] Trying broadcast ping...
ping -n 1 2.255.255.255
timeout /t 2 /nobreak > nul
arp -a | findstr /i "2.0.0"
echo.

echo.
echo ========================================
echo TIDAK KETEMU!
echo ========================================
echo.
echo TROUBLESHOOTING:
echo.
echo 1. CEK LED DI PORT ETHERNET ARTNET
echo    - Kalau MATI = kabel rusak atau port rusak
echo    - Kalau NYALA HIJAU = koneksi OK, coba langkah lain
echo.
echo 2. CEK IPCONFIG
echo    - Link Speed harus 100 Mbps atau 1 Gbps
echo    - Kalau 10 Mbps = kabel jelek atau port rusak
echo.
echo 3. COBA KABEL ETHERNET BARU
echo.
echo 4. COBA PORT ETHERNET LAIN DI LAPTOP (kalau ada)
echo.
echo 5. COBA LEWAT ROUTER
echo    - Colok Artnet ke router
echo    - Colok laptop ke router (Ethernet atau WiFi)
echo    - Artnet akan dapat IP otomatis dari router (DHCP)
echo    - Scan IP router (misal 192.168.1.x)
echo.
goto :end

:found
echo.
echo NEXT STEPS - SETUP SUNLITE:
echo ========================================
echo 1. Buka Sunlite Suite
echo 2. Menu → Setup → Art-Net/sACN Settings
echo 3. ✓ Enable Art-Net Output
echo 4. Mode: Unicast
echo 5. Target IP: (IP yang ketemu di atas)
echo 6. Universe Mapping:
echo    Sunlite Universe 1 → Art-Net Universe 0
echo 7. Click OK
echo.
echo 8. Menu → Patch → Easy View
echo 9. Add fixture: Generic → Generic 30 Channel
echo 10. DMX Address: 1
echo 11. Universe: 1
echo 12. Test dengan slider channel 1-30!
echo.

:end
echo.
echo CEK LINK SPEED:
netsh interface ipv4 show interfaces | findstr /i "Ethernet"
echo.
pause
