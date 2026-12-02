@echo off
echo === Pasang Galeri SMK TI DWIGUNA ===
call composer require intervention/image:^3.0
call php artisan migrate --force
call php artisan db:seed --force
call php artisan storage:link
call php artisan optimize:clear
echo.
echo Selesai. Buka situs lewat Herd (nama-folder.test) atau 127.0.0.1:8000
pause
