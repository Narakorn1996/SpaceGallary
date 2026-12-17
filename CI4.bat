@echo off
setlocal
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0tools\ci4\site.ps1" %*
exit /b %ERRORLEVEL%
