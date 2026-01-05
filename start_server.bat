@echo off
echo Stopping any existing php process on port 8000...
for /f "tokens=5" %%a in ('netstat -aon ^| find ":8000" ^| find "LISTENING"') do taskkill /f /pid %%a >nul 2>&1

echo Starting PeriziaHub Server with Email Support (SSL Enabled)...
echo Open http://localhost:8000 in your browser.
php -S localhost:8000 -d extension_dir="C:\php\ext" -d extension=openssl
pause
