@echo off
echo ========================================
echo    SalePro GitHub Upload Script
echo    Partnership: Ali & LionCoder
echo ========================================
echo.

echo Checking Git status...
git status

echo.
echo Attempting to upload to GitHub...
echo Repository: https://github.com/atech2021715-commits/POS-SYSTEM.git
echo.

git push -u origin main

if %errorlevel% equ 0 (
    echo.
    echo ========================================
    echo    SUCCESS! Project uploaded to GitHub
    echo ========================================
    echo.
    echo Your repository is now available at:
    echo https://github.com/atech2021715-commits/POS-SYSTEM
    echo.
    echo Next steps:
    echo 1. Configure repository settings
    echo 2. Add repository topics
    echo 3. Create first release (v1.0.0)
    echo 4. Share with collaborators
    echo.
) else (
    echo.
    echo ========================================
    echo    UPLOAD FAILED
    echo ========================================
    echo.
    echo Possible solutions:
    echo 1. Create repository first on GitHub.com
    echo 2. Check authentication credentials
    echo 3. Verify repository URL is correct
    echo 4. Use Personal Access Token for password
    echo.
    echo Manual upload instructions:
    echo 1. Go to https://github.com/atech2021715-commits
    echo 2. Click "New Repository"
    echo 3. Name: POS-SYSTEM
    echo 4. Upload files manually or use GitHub Desktop
    echo.
)

pause
