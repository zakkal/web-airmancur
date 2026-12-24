@echo off
echo ========================================
echo ESP32 QUICK CONNECTION TEST
echo ========================================
echo.
echo ESP32 IP: 192.168.43.51
echo.

echo [1] Testing /status endpoint...
curl -s http://192.168.43.51/status
echo.
echo.

echo [2] Testing web page...
curl -s -I http://192.168.43.51
echo.

echo ========================================
echo Test completed!
echo ========================================
echo.
echo Now you can:
echo 1. Open browser: http://192.168.43.51
echo 2. Start Laravel: php artisan serve
echo 3. Access: http://localhost:8000/monas-control
echo.
pause
