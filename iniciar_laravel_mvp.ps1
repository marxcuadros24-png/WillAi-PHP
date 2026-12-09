# Script de Inicio — WillAI MVP en PHP/Laravel + Microservicio Python ML
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "  INICIANDO WILLAI MVP (LARAVEL 13 + MICROSERVICIO ML)" -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

$laravelDir = Join-Path $PSScriptRoot "laravel-mvp"
$mlScript   = Join-Path $PSScriptRoot "ml-service\server.py"
$venvPython = "C:\Users\MARX\Desktop\Nueva carpeta\WillAi-ML\backend\.venv\Scripts\python.exe"

if (-not (Test-Path $venvPython)) {
    $venvPython = "python"
}

Write-Host "[1/2] Iniciando Microservicio Python ML (Puerto 8001)..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "& '$venvPython' '$mlScript'"

Write-Host "[2/2] Iniciando Servidor Laravel (Puerto 8000)..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$laravelDir'; php artisan serve --host=127.0.0.1 --port=8000"

Write-Host "==========================================================" -ForegroundColor Green
Write-Host "  App Laravel:      http://127.0.0.1:8000/" -ForegroundColor Green
Write-Host "  Microservicio ML: http://127.0.0.1:8001/health" -ForegroundColor Green
Write-Host "  Admin Demo:       admin@willai.pe / admin12345" -ForegroundColor Green
Write-Host "==========================================================" -ForegroundColor Green
