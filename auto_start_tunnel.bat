@echo off
REM =============================================
REM Auto-Start CloudFlare Tunnel
REM Biar controller bisa diakses dari luar (Jakarta, HP, dll)
REM =============================================

echo Starting CloudFlare Tunnel...
echo.

REM Pastikan cloudflared udah install!
REM Download: https://developers.cloudflare.com/cloudflare-one/connections/connect-networks/downloads/

REM Ganti 'air-mancur-controller' dengan nama tunnel kamu
REM (nama tunnel dibuat pas setup: cloudflared tunnel create air-mancur-controller)

cloudflared tunnel run air-mancur-controller

REM Kalo belum setup tunnel, jalanin command ini dulu (sekali aja):
REM 1. cloudflared login
REM 2. cloudflared tunnel create air-mancur-controller
REM 3. cloudflared tunnel route dns air-mancur-controller controller.your-domain.com

pause
