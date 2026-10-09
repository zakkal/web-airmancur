@echo off
echo ========================================
echo   CLEAR ALL PENDING SCHEDULES
echo ========================================
echo.
echo This will delete all pending schedules from database
echo.
pause

php artisan tinker --execute="DB::table('show_schedules')->where('status', 'pending')->delete(); echo 'All pending schedules deleted!' . PHP_EOL;"

echo.
echo Done!
pause
