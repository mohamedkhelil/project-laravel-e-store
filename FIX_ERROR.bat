@echo off
cd /d "C:\Users\21656\IdeaProjects\untitled\my-app"

echo.
echo ╔════════════════════════════════════════════════════╗
echo ║ FIXING 500 ERROR - Clearing Caches                 ║
echo ╚════════════════════════════════════════════════════╝
echo.

echo Clearing Laravel caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:cache

echo.
echo ✓ Caches cleared!
echo.
echo Now the app should work!
echo.
pause
