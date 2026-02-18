@echo off
echo ====================================
echo    FIXING 419 PAGE EXPIRED ERROR
echo ====================================
echo.

cd /d C:\xampp\htdocs\IT15_ENROLLMENT_SYSTEM

echo Stopping PHP processes...
taskkill /F /IM php.exe 2>nul

echo.
echo Clearing Laravel caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan clear-compiled

echo.
echo Fixing session directory...
rmdir /s /q storage\framework\sessions 2>nul
mkdir storage\framework\sessions
icacls storage\framework\sessions /grant Everyone:F /T

echo.
echo Fixing cache directory...
rmdir /s /q storage\framework\cache 2>nul
mkdir storage\framework\cache
icacls storage\framework\cache /grant Everyone:F /T

echo.
echo Regenerating key...
php artisan key:generate

echo.
echo Starting server...
start php artisan serve

echo.
echo ====================================
echo ✅ FIX APPLIED!
echo ====================================
echo Opening browser...
timeout /t 3
start http://127.0.0.1:8000/student/login
pause