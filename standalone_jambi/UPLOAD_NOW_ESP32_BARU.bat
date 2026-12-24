@echo off
echo ========================================
echo JAMBI FOUNTAIN - ESP32 BARU
echo 4 DECODERS - 17 MENIT 9 DETIK
echo ========================================
echo.
echo FEATURES:
echo   - 4 Decoders (Mirroring Dec1=Dec3, Dec2=Dec4)
echo   - 17:09 full choreography
echo   - Gerak terus dari awal sampai akhir!
echo   - Music 001.mp3 synchronized
echo   - Loop forever
echo.
echo WIRING UPDATED:
echo   DFPlayer RX: GPIO 27 (CHANGED!)
echo   DFPlayer TX: GPIO 14 (CHANGED!)
echo.
echo UPLOAD:
echo   1. Upload speed: 115200
echo   2. Hold BOOT button saat "Connecting....."
echo   3. Test dengan ESP32 BARU!
echo.
echo ========================================
echo.

start "" standalone_jambi.ino

echo Arduino IDE will open...
echo.
echo Read: UPLOAD_ESP32_BARU.md for details
echo.
pause
