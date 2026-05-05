@echo off
title GroceryCompare - Laravel Server
echo.
echo ===================================================
echo   GroceryCompare - Laravel + SQLite (XAMPP)
echo ===================================================
echo.

SET PHP_EXE=C:\xampp\php\php.exe
IF NOT EXIST "%PHP_EXE%" (
    SET PHP_EXE=php
)

cd /d "%~dp0"

REM --- Safety: ensure required directories exist (Windows unzip can drop empty dirs) ---
IF NOT EXIST "storage\framework\views" mkdir "storage\framework\views" >nul 2>&1
IF NOT EXIST "storage\framework\cache\data" mkdir "storage\framework\cache\data" >nul 2>&1
IF NOT EXIST "storage\framework\sessions" mkdir "storage\framework\sessions" >nul 2>&1
IF NOT EXIST "storage\logs" mkdir "storage\logs" >nul 2>&1
IF NOT EXIST "bootstrap\cache" mkdir "bootstrap\cache" >nul 2>&1
IF NOT EXIST "database\database.sqlite" type nul > "database\database.sqlite"

echo Using PHP: %PHP_EXE%
echo.
echo Clearing caches...
"%PHP_EXE%" artisan config:clear >nul 2>&1
"%PHP_EXE%" artisan view:clear >nul 2>&1
"%PHP_EXE%" artisan cache:clear >nul 2>&1
echo.

echo Starting Laravel server on http://localhost:8000
echo.
echo Press Ctrl+C to stop the server.
echo.
"%PHP_EXE%" artisan serve --host=0.0.0.0 --port=8000

pause
