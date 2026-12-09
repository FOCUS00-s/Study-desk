@echo off
setlocal
cd /d "%~dp0"
where php.exe >nul 2>&1
if errorlevel 1 (
    if exist "C:\php\php.exe" (
        set "PATH=C:\php;%PATH%"
    ) else if exist "C:\xampp\php\php.exe" (
        set "PATH=C:\xampp\php;%PATH%"
    ) else (
        echo Install PHP 8.3 or newer. Read README.md.
        pause
        exit /b 1
    )
)
if not exist ".env" (
    echo Run setup-windows.bat first and configure MySQL in .env.
    pause
    exit /b 1
)
if not exist "vendor\autoload.php" (
    echo Run composer install in this folder.
    pause
    exit /b 1
)
echo Open http://127.0.0.1:8000 in your browser.
php artisan serve --host=127.0.0.1 --port=8000
if errorlevel 1 pause
