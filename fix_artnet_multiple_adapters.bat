@echo off
echo ========================================
echo FIX ARTNET - MULTIPLE ADAPTERS
echo ========================================
echo.
echo Laptop kamu punya multiple Ethernet adapters:
echo - Ethernet
echo - Ethernet 2
echo.
echo Ini bisa bikin konflik routing!
echo.
echo PILIHAN:
echo.
echo 1. Test dengan adapter "Ethernet" (yang sudah ada IP 2.0.0.100)
echo 2. Test dengan adapter "Ethernet 2" (yang ada IP 2.0.0.2)
echo 3. Lihat semua adapter
echo.
set /p choice="Pilih (1/2/3): "

if "%choice%"=="1" goto ethernet1
if "%choice%"=="2" goto ethernet2
if "%choice%"=="3" goto show_all
goto end

:show_all
echo.
echo Semua Network Adapters:
netsh interface show interface
echo.
pause
goto end

:ethernet1
echo.
echo Testing dengan adapter "Ethernet"...
echo ----------------------------------------
echo.
echo Current IP:
ipconfig | findstr /i "Ethernet:" -A 5 | findstr /i "IPv4"
echo.
echo Ping Artnet dari adapter Ethernet...
ping -n 6 -S 2.0.0.100 2.0.0.1
echo.
if %errorlevel%==0 (
    echo SUKSES! Artnet ketemu!
) else (
    echo GAGAL! Artnet tidak respond
    echo.
    echo Coba:
    echo 1. Cabut kabel Ethernet dari port lain
    echo 2. Pastikan kabel colokan di port yang benar
    echo 3. Cek LED port Ethernet Artnet (harus nyala)
)
pause
goto end

:ethernet2
echo.
echo Testing dengan adapter "Ethernet 2"...
echo ----------------------------------------
echo.
echo Set IP Ethernet 2 ke 2.0.0.100...
netsh interface ip set address name="Ethernet 2" static 2.0.0.100 255.0.0.0
timeout /t 3 /nobreak > nul
echo.
echo Ping Artnet...
ping -n 6 2.0.0.1
echo.
if %errorlevel%==0 (
    echo SUKSES! Artnet ketemu di Ethernet 2!
) else (
    echo GAGAL! Artnet tidak respond
    echo.
    echo Kemungkinan Artnet colokan di adapter "Ethernet" (bukan "Ethernet 2")
)
pause
goto end

:end
