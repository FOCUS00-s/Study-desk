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
if not exist "vendor\autoload.php" (
    echo Run composer install in this folder.
    pause
    exit /b 1
)
if not exist ".env" (
    copy .env.example .env >nul
    echo Configure MySQL in .env and create the studydeck database.
    echo Then run setup-windows.bat again.
    pause
    exit /b 0
)
findstr /b /c:"APP_KEY=base64:" .env >nul
if errorlevel 1 (
    php artisan key:generate
    if errorlevel 1 goto failed
)
php artisan migrate
if errorlevel 1 goto failed
echo Setup complete. Run start-windows.bat.
pause
exit /b 0
:failed
echo Setup stopped. Check the error above and README.md.
pause
exit /b 1
