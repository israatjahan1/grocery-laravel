@echo off
title GroceryCompare - Install Dependencies
echo.
echo ===================================================
echo   GroceryCompare - Install / Setup
echo ===================================================
echo.

SET PHP_EXE=C:\xampp\php\php.exe
IF NOT EXIST "%PHP_EXE%" (
    SET PHP_EXE=php
)

cd /d "%~dp0"

echo [1/4] Creating required storage directories...
IF NOT EXIST "storage\framework" mkdir "storage\framework"
IF NOT EXIST "storage\framework\cache" mkdir "storage\framework\cache"
IF NOT EXIST "storage\framework\cache\data" mkdir "storage\framework\cache\data"
IF NOT EXIST "storage\framework\sessions" mkdir "storage\framework\sessions"
IF NOT EXIST "storage\framework\views" mkdir "storage\framework\views"
IF NOT EXIST "storage\framework\testing" mkdir "storage\framework\testing"
IF NOT EXIST "storage\logs" mkdir "storage\logs"
IF NOT EXIST "storage\app" mkdir "storage\app"
IF NOT EXIST "storage\app\public" mkdir "storage\app\public"
IF NOT EXIST "bootstrap\cache" mkdir "bootstrap\cache"
echo Done.
echo.

echo [2/4] Ensuring database file exists...
IF NOT EXIST "database\database.sqlite" (
    type nul > "database\database.sqlite"
)
echo Done.
echo.

echo [3/4] Generating application key (if needed)...
"%PHP_EXE%" artisan key:generate --force --no-interaction
echo.

echo [4/4] Running migrations and seeding database...
"%PHP_EXE%" artisan migrate:fresh --seed --force

echo.
echo ===================================================
echo   Installation complete!
echo   Run START_SERVER.bat to launch the app.
echo ===================================================
pause
