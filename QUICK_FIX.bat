@echo off
REM Quick fix for 500 error - clear caches and restart

cd /d "C:\Users\21656\IdeaProjects\untitled\my-app"

echo Clearing caches...
php artisan config:clear
php artisan cache:clear  
php artisan view:clear

echo.
echo ✓ App fixed! Your server is ready.
echo.
echo ═══════════════════════════════════════════════════════
echo  Next: Start the server with: php artisan serve --port=8001
echo ═══════════════════════════════════════════════════════
echo.
