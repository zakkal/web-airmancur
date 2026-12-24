@echo off
echo ========================================
echo   Opening Firewall for Mosquitto MQTT
echo ========================================
echo.
echo Adding firewall rule for port 1883...
echo.

netsh advfirewall firewall add rule name="Mosquitto MQTT" dir=in action=allow protocol=TCP localport=1883

if %errorlevel% equ 0 (
    echo.
    echo SUCCESS! Firewall rule added.
    echo ESP32 can now connect to Mosquitto on port 1883.
) else (
    echo.
    echo ERROR! Failed to add firewall rule.
    echo Please run this file as Administrator:
    echo Right-click → Run as Administrator
)

echo.
echo Press any key to exit...
pause >nul
