@echo off
echo ========================================
echo   GENERATE SHOW 3 DATA
echo ========================================
echo.

cd /d "%~dp0"
php generate_show3.php

echo.
echo ========================================
echo   DONE! Check show3_data.h file
echo ========================================
echo.
pause
