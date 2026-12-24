@echo off
echo ============================================================
echo MONAS DUAL-SHOW - AUDIO SD CARD PREPARATION
echo ============================================================
echo.

echo This script will help you prepare audio files for DFPlayer Mini SD card
echo.

echo REQUIREMENTS:
echo   1. SD Card (FAT32, max 32GB)
echo   2. Audio files:
echo      - TANAH AIRKU.mp3 (Show 1 - 3:11)
echo      - BUNGONG JEUMPA.mp3 (Show 2 - 3:09)
echo.

echo STEP 1: Format SD Card
echo   - Insert SD card into computer
echo   - Format as FAT32
echo   - Label: MONAS_AUDIO (optional)
echo.

pause

echo.
echo STEP 2: Copy Audio Files
echo.

set /p SD_DRIVE="Enter SD card drive letter (e.g. E): "
set SD_PATH=%SD_DRIVE%:

if not exist "%SD_PATH%\" (
    echo ERROR: Drive %SD_PATH% not found!
    pause
    exit /b 1
)

echo.
echo Target: %SD_PATH%
echo.

REM Check if audio files exist
if not exist "public\audio\TANAH AIRKU.m4a" (
    if not exist "public\audio\TANAH AIRKU.mp3" (
        echo ERROR: TANAH AIRKU audio file not found!
        echo Please place TANAH AIRKU.mp3 or .m4a in public\audio\
        pause
        exit /b 1
    )
)

if not exist "public\audio\BUNGONG JEUMPA.mp3" (
    echo ERROR: BUNGONG JEUMPA.mp3 not found!
    echo Please place BUNGONG JEUMPA.mp3 in public\audio\
    pause
    exit /b 1
)

echo Copying audio files...
echo.

REM Copy Show 1 audio (try .mp3 first, then .m4a)
if exist "public\audio\TANAH AIRKU.mp3" (
    echo [1/2] Copying TANAH AIRKU.mp3 as 001.mp3...
    copy /Y "public\audio\TANAH AIRKU.mp3" "%SD_PATH%\001.mp3"
) else (
    echo [1/2] NOTE: TANAH AIRKU.m4a found (M4A format^)
    echo        DFPlayer Mini requires MP3 format!
    echo        Please convert M4A to MP3 first using:
    echo        - Online converter (e.g. cloudconvert.com^)
    echo        - Or FFmpeg: ffmpeg -i "TANAH AIRKU.m4a" -codec:a libmp3lame -b:a 192k "TANAH AIRKU.mp3"
    echo.
    set /p SKIP_SHOW1="Skip Show 1 audio for now? (Y/N): "
    if /i "%SKIP_SHOW1%"=="N" (
        pause
        exit /b 1
    )
)

REM Copy Show 2 audio
if exist "public\audio\BUNGONG JEUMPA.mp3" (
    echo [2/2] Copying BUNGONG JEUMPA.mp3 as 002.mp3...
    copy /Y "public\audio\BUNGONG JEUMPA.mp3" "%SD_PATH%\002.mp3"
) else (
    echo ERROR: BUNGONG JEUMPA.mp3 not found!
    pause
    exit /b 1
)

echo.
echo ============================================================
echo AUDIO PREPARATION COMPLETE!
echo ============================================================
echo.

echo SD Card Contents:
dir /B "%SD_PATH%\*.mp3"
echo.

echo NEXT STEPS:
echo   1. Safely eject SD card
echo   2. Insert SD card into DFPlayer Mini
echo   3. Upload firmware: standalone_9decoder_2SHOWS_COMPLETE.ino
echo   4. Test shows via web control
echo.

pause
