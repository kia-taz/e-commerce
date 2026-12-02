@echo off
title Ganti nama toko di layout admin
cd /d "%~dp0"
set F=resources\views\layouts\app.blade.php

if not exist "%F%" (
  echo File %F% tidak ditemukan.
  echo Pastikan file .bat ini ada di folder utama proyek, sejajar dengan file artisan.
  pause
  exit /b
)

copy /y "%F%" "%F%.bak" >nul
echo Cadangan dibuat: %F%.bak

powershell -NoProfile -Command "$p='%F%'; $t=[IO.File]::ReadAllText($p); $n=([regex]::Matches($t,'Kait &amp; Khad')).Count; $t=$t.Replace('Kait &amp; Khad','{{ \App\Support\StoreSettings::name() }}'); [IO.File]::WriteAllText($p,$t,(New-Object Text.UTF8Encoding($false))); Write-Host ('Selesai. Nama toko diganti di '+$n+' tempat.')"

echo.
echo Kalau tertulis 0 tempat, berarti sudah pernah diganti atau namanya sudah beda. Tidak apa-apa.
pause
