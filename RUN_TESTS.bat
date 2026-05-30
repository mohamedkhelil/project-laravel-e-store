@echo off
REM Run Laravel tests and display results

cd /d "C:\Users\21656\IdeaProjects\untitled\my-app"

echo.
echo ╔════════════════════════════════════════════════════════╗
echo ║         RUNNING ALL TESTS                              ║
echo ║     Validating all 87 test cases                       ║
echo ╚════════════════════════════════════════════════════════╝
echo.

php artisan test

if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Some tests failed!
    echo.
    pause
    exit /b 1
)

echo.
echo ╔════════════════════════════════════════════════════════╗
echo ║       ✓ ALL TESTS PASSED!                              ║
echo ╚════════════════════════════════════════════════════════╝
echo.
pause
