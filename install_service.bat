@echo off
echo ============================================
echo   INSTALL AUTO-SCHEDULER SERVICE
echo ============================================
echo.

REM Get current directory
set CURRENT_DIR=%~dp0

REM Create NSSM directory
if not exist "%CURRENT_DIR%nssm" mkdir "%CURRENT_DIR%nssm"

echo [1/3] Downloading NSSM (Windows Service Manager)...
powershell -Command "Invoke-WebRequest -Uri 'https://nssm.cc/release/nssm-2.24.zip' -OutFile '%CURRENT_DIR%nssm.zip'"

echo [2/3] Extracting NSSM...
powershell -Command "Expand-Archive -Path '%CURRENT_DIR%nssm.zip' -DestinationPath '%CURRENT_DIR%nssm' -Force"

echo [3/3] Installing service...
"%CURRENT_DIR%nssm\nssm-2.24\win64\nssm.exe" install AirMancurScheduler "%CURRENT_DIR%auto_scheduler.bat"
"%CURRENT_DIR%nssm\nssm-2.24\win64\nssm.exe" set AirMancurScheduler AppDirectory "%CURRENT_DIR%"
"%CURRENT_DIR%nssm\nssm-2.24\win64\nssm.exe" set AirMancurScheduler DisplayName "Air Mancur Auto Scheduler"
"%CURRENT_DIR%nssm\nssm-2.24\win64\nssm.exe" set AirMancurScheduler Description "Automatically plays scheduled fountain shows"
"%CURRENT_DIR%nssm\nssm-2.24\win64\nssm.exe" set AirMancurScheduler Start SERVICE_AUTO_START

echo.
echo ============================================
echo   SERVICE INSTALLED SUCCESSFULLY!
echo ============================================
echo.
echo Service name: AirMancurScheduler
echo Status: Installed
echo.
echo To start service: net start AirMancurScheduler
echo To stop service:  net stop AirMancurScheduler
echo.
pause
