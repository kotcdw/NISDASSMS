@echo off
setlocal EnableDelayedExpansion
title NISDAS - send to GitHub
cd /d C:\xampp\htdocs\NISDASSMS || (echo Folder not found. & pause & exit /b 1)
where git >nul 2>nul || (echo Git for Windows is not installed: https://git-scm.com/download/win & pause & exit /b 1)

if not exist .git git init -q
git remote get-url origin >nul 2>nul || git remote add origin git@github.com:kotcdw/NISDASSMS.git
git config user.name >nul 2>nul || git config user.name "KOTCSOLUTIONS"
git config user.email >nul 2>nul || git config user.email "kingscenturykoc@gmail.com"

echo.
echo 1/4  Getting the latest from GitHub...
git fetch origin
if errorlevel 1 (
    echo     SSH key not set up on this PC - switching to a normal GitHub sign-in ^(a browser window may open^)...
    git remote set-url origin https://github.com/kotcdw/NISDASSMS.git
    git fetch origin
    if errorlevel 1 (echo Could not reach the GitHub repository. Check the internet and your GitHub sign-in. & pause & exit /b 1)
)

set BRANCH=main
set REMOTE=
git remote set-head origin -a >nul 2>nul
for /f "tokens=*" %%b in ('git symbolic-ref --short refs/remotes/origin/HEAD 2^>nul') do set REMOTE=%%b
if defined REMOTE set BRANCH=!REMOTE:origin/=!

rem First time on this PC: start from what is already on GitHub, keeping every file in this folder as it is
git rev-parse --verify -q HEAD >nul 2>nul
if errorlevel 1 (
    git symbolic-ref HEAD refs/heads/!BRANCH!
    if defined REMOTE git reset -q !REMOTE!
)

echo 2/4  Collecting the changes...
git rm -r -q --cached --ignore-unmatch storage/app.key storage/backups config/config.local.php "Claude outputs" _project-files >nul 2>nul
git add -A
git diff --cached --quiet
if errorlevel 1 (
    git commit -q -F "scripts\commit-message.txt"
    echo     Saved:
    git --no-pager show --stat --oneline HEAD
) else (
    echo     Nothing new to send.
)

echo 3/4  Joining with anything new on GitHub...
if defined REMOTE git pull -q --rebase origin !BRANCH!
if errorlevel 1 (echo Could not join with GitHub's latest version - nothing was sent. Tell Claude what you see above. & pause & exit /b 1)

echo 4/4  Sending to GitHub...
git push -u origin !BRANCH!
if errorlevel 1 (echo Sending failed - tell Claude what you see above. & pause & exit /b 1)

echo.
echo Done: https://github.com/kotcdw/NISDASSMS
pause
