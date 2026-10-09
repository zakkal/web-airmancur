@echo off
title Air Mancur Controller - UPDATE
color 0E

echo.
echo ╔═══════════════════════════════════════════════╗
echo ║  AIR MANCUR SMART CONTROLLER - UPDATE         ║
echo ╚═══════════════════════════════════════════════╝
echo.
echo Updating system...
echo.
echo ═══════════════════════════════════════════════
echo.

echo [1/7] Update dependencies PHP...
composer install --optimize-autoloader --no-dev --quiet

echo [2/7] Update dependencies JavaScript...
call npm install --silent

echo [3/7] Update database...
php artisan migrate --force

echo [4/7] Build assets...
call npm run build

echo [5/7] Clear cache...
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo [6/7] Optimize...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo [7/7] Done!
echo.
echo ═══════════════════════════════════════════════
echo.
echo ✓ UPDATE SELESAI!
echo.
echo Restart server dengan: START_SERVER.bat
echo.
echo ═══════════════════════════════════════════════
echo.
pause
