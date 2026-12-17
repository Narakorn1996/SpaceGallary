@echo off
setlocal
pushd "%~dp0"
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0tools\demo\demo-control.ps1" -Action start-admin %*
set "EXITCODE=%ERRORLEVEL%"
popd
set "NONINTERACTIVE="
for %%A in (%*) do if /I "%%~A"=="-NonInteractive" set "NONINTERACTIVE=1"
if defined NONINTERACTIVE exit /b %EXITCODE%
echo.
pause
exit /b %EXITCODE%
