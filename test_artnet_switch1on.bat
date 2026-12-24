@echo off
echo ========================================
echo TEST ARTNET - SWITCH 1 ON ONLY
echo ========================================
echo.
echo PASTIKAN DIP SWITCH:
echo   RUN:  Switch 1 ON, Switch 2 OFF
echo   IP:   Switch 1 ON, sisanya OFF
echo   AD:   Semua OFF
echo   TEST: Switch 1 ON, Switch 2 OFF
echo.
echo LED Artnet harus NYALA HIJAU!
echo.
pause

echo.
echo [1] Setting laptop IP ke 2.0.0.100...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 3 /nobreak > nul

echo.
echo [2] Testing ping ke 2.0.0.1...
ping -n 6 2.0.0.1

if %errorlevel%==0 (
    echo.
    echo ========================================
    echo SUKSES! Artnet ketemu di 2.0.0.1
    echo ========================================
    goto :found
)

echo.
echo Tidak ketemu di 2.0.0.1
echo.
echo [3] Coba scan broadcast ke semua device di 2.x.x.x...
for /L %%i in (1,1,254) do (
    ping -n 1 -w 100 2.0.0.%%i | findstr /i "Reply" && echo Device found: 2.0.0.%%i
)

echo.
echo [4] Testing ping ke 2.10.10.1...
netsh interface ip set address name="Ethernet" static 2.10.10.100 255.255.255.0
timeout /t 3 /nobreak > nul
ping -n 6 2.10.10.1

if %errorlevel%==0 (
    echo.
    echo ========================================
    echo SUKSES! Artnet ketemu di 2.10.10.1
    echo ========================================
    goto :found
)

echo.
echo [5] Testing ping ke 10.0.0.1...
netsh interface ip set address name="Ethernet" static 10.0.0.100 255.255.255.0
timeout /t 3 /nobreak > nul
ping -n 6 10.0.0.1

if %errorlevel%==0 (
    echo.
    echo ========================================
    echo SUKSES! Artnet ketemu di 10.0.0.1
    echo ========================================
    goto :found
)

echo.
echo ========================================
echo TIDAK KETEMU
echo ========================================
echo.
echo Kemungkinan masalah:
echo 1. DIP switch IP belum sesuai
echo 2. Kabel Ethernet rusak
echo 3. Port Ethernet laptop bermasalah
echo 4. Artnet device rusak
echo.
echo COBA:
echo - Ganti kabel Ethernet
echo - Coba port Ethernet laptop yang lain (kalau ada)
echo - Coba lewat router (pakai DHCP)
echo.
goto :end

:found
echo.
echo LANGKAH SELANJUTNYA:
echo ========================================
echo 1. Buka Sunlite Suite
echo 2. Menu - Setup - Art-Net/sACN Settings
echo 3. ✓ Enable Art-Net Output
echo 4. Mode: Unicast
echo 5. Target IP: (IP yang ketemu di atas)
echo 6. Universe Mapping:
echo    - Sunlite Universe 1 → Art-Net Universe 0
echo 7. Click OK
echo.
echo 8. Test dengan DMX slider!
echo.

:end
pause
