ERROR: mime_content_type(): Unable to create temporary file
Artinya PHP tidak bisa menulis ke folder temp bawaan. Script ini membuat C:\php-temp
dan mengisi sys_temp_dir + upload_tmp_dir di php.ini (backup: php.ini.bak).

PENTING: intervention/image sekarang v3 (method read() sudah benar).
JANGAN jalankan fix-intervention-v4.ps1 dari zip sebelumnya, karena akan mengubah read() jadi decode().

Cara pakai: ekstrak ke root project, double-click jalankan-fix.bat
atau di terminal:  powershell -ExecutionPolicy Bypass -File .\fix-temp-dir.ps1
