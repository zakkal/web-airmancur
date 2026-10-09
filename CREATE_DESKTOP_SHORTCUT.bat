@echo off
title Create Desktop Shortcuts
color 0B

echo.
echo Creating desktop shortcuts...
echo.

set SCRIPT_PATH=%~dp0
set DESKTOP=%USERPROFILE%\Desktop

REM Create shortcut for START_SERVER
powershell "$s=(New-Object -COM WScript.Shell).CreateShortcut('%DESKTOP%\Air Mancur - Start Server.lnk');$s.TargetPath='%SCRIPT_PATH%START_SERVER.bat';$s.WorkingDirectory='%SCRIPT_PATH%';$s.IconLocation='%SystemRoot%\System32\SHELL32.dll,43';$s.Save()"

REM Create shortcut for STOP_SERVER
powershell "$s=(New-Object -COM WScript.Shell).CreateShortcut('%DESKTOP%\Air Mancur - Stop Server.lnk');$s.TargetPath='%SCRIPT_PATH%STOP_SERVER.bat';$s.WorkingDirectory='%SCRIPT_PATH%';$s.IconLocation='%SystemRoot%\System32\SHELL32.dll,131';$s.Save()"

REM Create shortcut for Browser
powershell "$s=(New-Object -COM WScript.Shell).CreateShortcut('%DESKTOP%\Air Mancur - Open Browser.lnk');$s.TargetPath='http://localhost:8000';$s.IconLocation='%ProgramFiles%\Internet Explorer\iexplore.exe,0';$s.Save()"

echo.
echo ✓ Desktop shortcuts created!
echo.
echo Shortcuts:
echo - Air Mancur - Start Server
echo - Air Mancur - Stop Server
echo - Air Mancur - Open Browser
echo.
pause
