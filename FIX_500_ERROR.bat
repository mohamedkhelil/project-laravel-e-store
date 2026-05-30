@echo off
REM Quick fix for 500 error - clear caches only

cd /d "C:\Users\21656\IdeaProjects\untitled\my-app"

echo.
echo ╔════════════════════════════════════════════════════════╗
echo ║ Clearing Laravel Caches (Quick Fix)                    ║
echo ╚════════════════════════════════════════════════════════╝
echo.

php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo.
echo [OK] ✓ Caches cleared!
echo.
echo Your app should now work without errors.
echo.
