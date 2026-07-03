@echo off
REM Property Hunt - Quick Start Script for Windows
REM This script helps you get the website running quickly

echo.
echo ====================================
echo   Property Hunt - Quick Start
echo ====================================
echo.

REM Check PHP
echo Checking PHP installation...
php -v >nul 2>&1
if errorlevel 1 (
    echo ERROR: PHP not found in PATH
    echo Please install PHP 7.4+ from https://www.php.net/downloads
    echo And add PHP to your PATH environment variable
    pause
    exit /b 1
)
echo ✓ PHP found

REM Check MySQL
echo Checking MySQL installation...
mysql --version >nul 2>&1
if errorlevel 1 (
    echo WARNING: MySQL not found in PATH
    echo You need to start MySQL manually or add it to PATH
    echo You can install MySQL from: https://dev.mysql.com/downloads/
)
echo.

REM Ask user what to do
echo Choose an option:
echo 1 - Start PHP Server (localhost:8000)
echo 2 - Start MySQL Service
echo 3 - Open Database Setup (requires running PHP server)
echo 4 - Open Website in Browser
echo 5 - Exit
echo.

set /p choice="Enter your choice (1-5): "

if "%choice%"=="1" (
    cls
    echo Starting PHP Server on localhost:8000...
    echo.
    echo Access the website at: http://localhost:8000
    echo.
    echo Press Ctrl+C to stop the server
    echo.
    cd /d "%~dp0web"
    php -S localhost:8000
) else if "%choice%"=="2" (
    echo Starting MySQL...
    net start MySQL80
    if errorlevel 1 (
        echo Trying alternative MySQL service name...
        net start MySQL57
    )
    if errorlevel 1 (
        echo Trying MariaDB...
        net start MariaDB
    )
    pause
) else if "%choice%"=="3" (
    echo.
    echo Make sure PHP server is running first!
    echo Opening: http://localhost:8000/backend/setup.php
    echo.
    start "" "http://localhost:8000/backend/setup.php"
    pause
) else if "%choice%"=="4" (
    echo Opening website...
    start "" "http://localhost:8000"
    pause
) else (
    echo Exiting...
    exit /b 0
)

goto start
