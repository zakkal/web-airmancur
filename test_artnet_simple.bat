@echo off
echo ========================================
echo TEST ARTNET CONNECTION - SIMPLE
echo ========================================
echo.

echo [1] Cek IP Laptop
ipconfig | findstr /i "IPv4" | findstr "2.0.0"
echo.

echo [2] Ping Artnet 2.0.0.1
ping -n 8 2.0.0.1
echo.

if %errorlevel%==0 (
    echo ========================================
    echo [SUKSES] Artnet terdeteksi di 2.0.0.1!
    echo ========================================
    echo.
    echo Artnet ONLINE dan siap dipakai!
    echo.
    echo NEXT: Setup Sunlite
    echo 1. Buka Sunlite Suite
    echo 2. Setup - Art-Net Settings
    echo 3. Enable Art-Net Output
    echo 4. Target IP: 2.0.0.1
    echo 5. Universe: Sunlite 1 to Art-Net 0
    echo.
) else (
    echo ========================================
    echo [GAGAL] Artnet TIDAK terdeteksi!
    echo ========================================
    echo.
    echo CEK FISIK:
    echo 1. Kabel Ethernet masih terpasang?
    echo 2. LED di port Ethernet Artnet nyala?
    echo 3. Power Artnet nyala?
    echo 4. Dial Universe = 0, Sub-Net = 0?
    echo.
    echo Kalau semua OK tapi masih gagal:
    echo - Restart Artnet (cabut power, colok lagi)
    echo - Ganti kabel Ethernet
    echo - Atau pakai router
    echo.
)

pause
