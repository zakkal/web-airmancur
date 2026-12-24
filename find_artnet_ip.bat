@echo off
echo ========================================
echo MENCARI IP ART-NET DEVICE
echo ========================================
echo.

echo [1] Setting IP laptop ke 2.0.0.100...
netsh interface ip set address name="Ethernet" static 2.0.0.100 255.0.0.0
timeout /t 2 >nul

echo.
echo [2] Scanning subnet 2.0.0.x...
echo.

FOR /L %%i IN (1,1,254) DO (
    ping -n 1 -w 100 2.0.0.%%i >nul 2>&1
    if !errorlevel! equ 0 (
        echo [FOUND] 2.0.0.%%i
    )
)

echo.
echo [3] ARP Table (MAC addresses):
arp -a | findstr "2.0.0"

echo.
echo ========================================
echo Selesai! IP yang FOUND di atas adalah device yang aktif.
echo Biasanya Art-Net ada di: 2.0.0.1 atau 2.0.0.10
echo ========================================
pause
