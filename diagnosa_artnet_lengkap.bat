@echo off
echo ========================================
echo DIAGNOSA ARTNET-DMX2 LENGKAP
echo ========================================
echo.

echo [1] CEK NETWORK ADAPTER STATUS
echo ----------------------------------------
netsh interface show interface | findstr /i "Ethernet"
echo.

echo [2] CEK IP LAPTOP SEKARANG
echo ----------------------------------------
ipconfig | findstr /i "IPv4 Ethernet" | findstr /v "169.254"
echo.

echo [3] CEK LINK SPEED (harus 100 Mbps atau 1 Gbps)
echo ----------------------------------------
netsh interface ipv4 show interfaces | findstr /i "Ethernet"
echo.

echo [4] SET IP LAPTOP KE 2.0.0.100
echo ----------------------------------------
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 3 /nobreak > nul
echo IP laptop di-set ke 2.0.0.100
echo.

echo [5] PING ARTNET 2.0.0.1
echo ----------------------------------------
ping -n 6 2.0.0.1
echo.

if %errorlevel%==0 (
    echo [SUKSES] Artnet ketemu di 2.0.0.1!
    goto :found
)

echo [GAGAL] Artnet tidak respond di 2.0.0.1
echo.

echo [6] CEK ARP TABLE (device yang terdeteksi)
echo ----------------------------------------
arp -a | findstr /i "2.0.0"
echo.

echo [7] BROADCAST PING (cari semua device di 2.x.x.x)
echo ----------------------------------------
ping -n 1 2.255.255.255 > nul
timeout /t 2 /nobreak > nul
arp -a | findstr /i "2.0.0" | findstr /v "ff-ff-ff-ff"
echo.

echo [8] COBA IP ALTERNATIF 10.0.0.1
echo ----------------------------------------
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0
timeout /t 3 /nobreak > nul
ping -n 6 10.0.0.1
echo.

if %errorlevel%==0 (
    echo [SUKSES] Artnet ketemu di 10.0.0.1!
    goto :found
)

echo.
echo ========================================
echo ARTNET TIDAK DITEMUKAN
echo ========================================
echo.
echo KEMUNGKINAN MASALAH:
echo.
echo 1. KABEL ETHERNET LEPAS/RUSAK
echo    - Cek LED di port Ethernet Artnet
echo    - Kalau MATI = kabel lepas atau port rusak
echo.
echo 2. DIAL UNIVERSE/SUB-NET SALAH
echo    - Universe harus = 0
echo    - Sub-Net harus = 0
echo.
echo 3. LINK SPEED RENDAH (10 Mbps)
echo    - Kalau link speed cuma 10 Mbps = kabel jelek
echo    - Harus 100 Mbps atau 1 Gbps
echo.
echo 4. PORT ETHERNET LAPTOP BERMASALAH
echo    - Coba port Ethernet lain (kalau ada)
echo    - Atau pakai USB to Ethernet adapter
echo.
echo 5. ARTNET DEVICE RUSAK
echo    - Power nyala tapi tidak bisa communicate
echo.
echo SOLUSI:
echo - Ganti kabel Ethernet dengan yang baru
echo - Colok Artnet + Laptop ke ROUTER (pakai DHCP)
echo - Atau pakai ESP32 sebagai pengganti Artnet
echo.
goto :end

:found
echo.
echo ========================================
echo ARTNET DITEMUKAN!
echo ========================================
echo.
echo LANGKAH SELANJUTNYA:
echo 1. Buka Sunlite Suite
echo 2. Setup - Art-Net/sACN Settings
echo 3. Enable Art-Net Output
echo 4. Mode: Unicast
echo 5. Target IP: (IP yang ketemu di atas)
echo 6. Universe: Sunlite 1 to Art-Net 0
echo 7. Patch fixture 30 channel
echo 8. Test slider!
echo.

:end
pause
