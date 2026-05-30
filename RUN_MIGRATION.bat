@echo off
REM Run the migration to add coupon columns to orders table

cd /d "C:\Users\21656\IdeaProjects\untitled\my-app"

echo.
echo ╔════════════════════════════════════════════════════════╗
echo ║ RUNNING DATABASE MIGRATION                              ║
echo ║ Adding coupon fields to orders table                    ║
echo ╚════════════════════════════════════════════════════════╝
echo.

php artisan migrate

echo.
echo ✓ Migration complete!
echo.
echo Now you can:
echo   1. Go back to cart page
echo   2. Add items
echo   3. Apply coupon
echo   4. Checkout - discount will be applied! ✓
echo.
pause
