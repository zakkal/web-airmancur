@echo off
title Air Mancur Controller - STOP SERVER
color 0C

echo.
echo ╔═══════════════════════════════════════════════╗
echo ║  AIR MANCUR SMART CONTROLLER - STOP           ║
echo ╚═══════════════════════════════════════════════╝
echo.
echo Stopping Laravel server...
echo.

taskkill /F /IM php.exe >nul 2>&1

echo ═══════════════════════════════════════════════
echo.
echo ✓ Server stopped!
echo.
echo Untuk menjalankan lagi: START_SERVER.bat
echo.
echo ═══════════════════════════════════════════════
echo.
pause
