@echo off
echo ========================================
echo   TEST KEYFRAMES API
echo ========================================
echo.

echo Testing /api/show/48/keyframes...
echo.

curl -s http://127.0.0.1:8000/api/show/48/keyframes

echo.
echo.
echo ========================================
echo If you see JSON with "keyframes" array = SUCCESS
echo If you see error or HTML = FAILED
echo ========================================
pause
