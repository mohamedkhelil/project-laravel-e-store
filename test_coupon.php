@echo off
REM Quick test of the coupon functionality

cd /d "C:\Users\21656\IdeaProjects\untitled\my-app"

echo.
echo ╔════════════════════════════════════════════════════════╗
echo ║ TESTING COUPON FUNCTIONALITY                            ║
echo ╚════════════════════════════════════════════════════════╝
echo.
echo Running coupon feature tests...
echo.

php artisan test tests/Feature/CouponFeatureTest.php

echo.
echo ✓ Coupon tests complete!
echo.
pause
