# Jalankan dari terminal VS Code / PowerShell di root project Laravel (Herd)
$ErrorActionPreference = "Stop"
$utf8NoBom = New-Object System.Text.UTF8Encoding($false)
$tmp = "C:\php-temp"

Write-Host "== 1. Diagnosa ==" -ForegroundColor Cyan
Write-Host "Versi intervention/image:"
composer show intervention/image | Select-String "versions"
Write-Host "Temp dir PHP sekarang: $(php -r 'echo sys_get_temp_dir();')"
Write-Host "Test mime_content_type (SEBELUM):"
php -r "var_dump(@mime_content_type('data://text/plain;base64,SGVsbG8='));"
Get-PSDrive C | ForEach-Object { Write-Host ("Sisa ruang C: {0:N1} GB" -f ($_.Free/1GB)) }

Write-Host "`n== 2. Buat folder temp ==" -ForegroundColor Cyan
New-Item -ItemType Directory -Force -Path $tmp | Out-Null
Write-Host "Folder: $tmp"

Write-Host "`n== 3. Set php.ini ==" -ForegroundColor Cyan
$line = (php --ini | Select-String "Loaded Configuration File").ToString()
$ini = $line.Split(":", 2)[1].Trim()
if ($ini -eq "(none)" -or -not (Test-Path $ini)) {
    Write-Host "php.ini tidak ditemukan. Buka Herd > Settings > PHP dan klik 'Open php.ini', lalu tambahkan manual:" -ForegroundColor Yellow
    Write-Host "sys_temp_dir = `"$tmp`""
    Write-Host "upload_tmp_dir = `"$tmp`""
    exit 1
}
Write-Host "php.ini: $ini"
Copy-Item $ini "$ini.bak" -Force
$lines = [System.IO.File]::ReadAllLines($ini) | Where-Object { $_ -notmatch '^\s*(sys_temp_dir|upload_tmp_dir)\s*=' }
$lines += "sys_temp_dir = `"$tmp`""
$lines += "upload_tmp_dir = `"$tmp`""
[System.IO.File]::WriteAllLines($ini, $lines, $utf8NoBom)

Write-Host "`n== 4. Cek hasil ==" -ForegroundColor Cyan
Write-Host "Temp dir PHP sekarang: $(php -r 'echo sys_get_temp_dir();')"
Write-Host "Test mime_content_type (SESUDAH):"
php -r "var_dump(mime_content_type('data://text/plain;base64,SGVsbG8='));"
php artisan optimize:clear
Write-Host "`nSelesai. Hentikan 'php artisan serve' (Ctrl+C), jalankan lagi, lalu coba tambah album." -ForegroundColor Green
Write-Host "Jika pakai Herd (.test), klik Herd > Restart services." -ForegroundColor Green
