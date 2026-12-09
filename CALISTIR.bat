@echo off
chcp 65001 >nul
title Laravel Tasarim Desenleri - Tek Tikla Calistirici
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0calistir.ps1"
if errorlevel 1 (
    echo.
    echo Program bir hatayla sonlandi. Yukaridaki mesaji kontrol edin.
    pause
)
