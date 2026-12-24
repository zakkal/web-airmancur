@echo off
echo Creating ULTRA STABLE version...
echo.

REM Copy fast version
copy "standalone_jambi_fast\standalone_jambi_fast.ino" "standalone_jambi_ultrastable\standalone_jambi_ultrastable.ino" /Y

echo File copied!
echo.
echo Now manually edit to change:
echo 1. Header: FAST -^> ULTRA STABLE - GA ILANG SINYAL!
echo 2. Task stack: 8192 -^> 10240
echo 3. DMX repeat: 5x -^> 4x  
echo 4. Max steps: 3 -^> 2
echo 5. Delay: 100ms -^> 150ms
echo 6. Add watchdog handling
echo.
echo File ready at: standalone_jambi_ultrastable\standalone_jambi_ultrastable.ino
echo.
pause
