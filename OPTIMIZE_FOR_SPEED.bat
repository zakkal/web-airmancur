@echo off
echo ========================================
echo   OPTIMIZING FOR MAXIMUM SPEED
echo ========================================
echo.

cd /d "%~dp0"

echo [1/7] Clearing old caches...
php artisan cache:clear >nul 2>&1
php artisan view:clear >nul 2>&1
php artisan route:clear >nul 2>&1
php artisan config:clear >nul 2>&1

echo [2/7] Caching configuration...
php artisan config:cache

echo [3/7] Caching routes...
php artisan route:cache

echo [4/7] Caching events...
php artisan event:cache

echo [5/7] Optimizing composer autoloader...
composer dump-autoload --optimize --classmap-authoritative --no-dev >nul 2>&1
if errorlevel 1 (
    echo    Warning: Composer optimize failed, trying without --no-dev...
    composer dump-autoload --optimize --classmap-authoritative
)

echo [6/7] Optimizing database for WAL mode...
php artisan tinker --execute="DB::statement('PRAGMA journal_mode=WAL');" >nul 2>&1

echo [7/7] Creating optimization timestamp...
echo Last optimized: %date% %time% > storage\framework\cache\.optimized

echo.
echo ========================================
echo   OPTIMIZATION COMPLETE!
echo   
echo   Your application is now running at:
echo   - Maximum performance mode
echo   - Cached configs and routes
echo   - Optimized autoloader
echo   - WAL mode for database
echo.
echo   Next steps:
echo   1. Use QUICK_RESTART.bat for restarts
echo   2. Run this again after code changes
echo ========================================
echo.
pause
