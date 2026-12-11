@echo off
setlocal DisableDelayedExpansion
cd /d "%~dp0aplicacion" || goto :fallo
where php >nul 2>nul || (echo Falta php.exe en PATH. & goto :fallo)
php -v || goto :fallo
php -r "foreach (['pdo_mysql','mbstring','openssl','fileinfo','curl','zip'] as $ext) { if (!extension_loaded($ext)) { fwrite(STDERR, 'Falta extension: '.$ext.PHP_EOL); exit(1); } }" || goto :fallo
if not exist "vendor\autoload.php" (echo Faltan dependencias. Ejecuta composer install en aplicacion. & goto :fallo)
php -r "require 'vendor/autoload.php';" || goto :fallo
if not exist ".env" (echo Falta .env de la instalacion local. & goto :fallo)
php -r "foreach (['storage/framework/sessions','storage/framework/views','storage/logs','bootstrap/cache'] as $dir) { if (!is_writable($dir)) { fwrite(STDERR, 'Revisar directorio: '.$dir.PHP_EOL); exit(1); } }" || goto :fallo
php -r "$s=@fsockopen('127.0.0.1',3316,$errno,$msg,1); exit($s ? 0 : 1);"
if not errorlevel 1 goto :base
if "%~1"=="" (echo MySQL no responde en 3316. Inicia su servicio en services.msc o pasa su nombre al lanzador. & goto :fallo)
sc.exe start "%~1" || goto :fallo
php -r "for ($i=0;$i<30;$i++){if (@fsockopen('127.0.0.1',3316,$e,$m,1)) exit(0);sleep(1);}exit(1);" || goto :fallo
:base
php artisan cursos:comprobar-entorno --base=cursos_nauticos_pruebas --puerto=3316 --tipos-minimos=1099 || goto :fallo
php -r "$s=@fsockopen('127.0.0.1',8000,$errno,$msg,1); exit($s ? 0 : 1);"
if not errorlevel 1 goto :comprobar
start "Formacion nautica deportiva - Laravel" php artisan serve --host=127.0.0.1 --port=8000 --tries=1
:comprobar
powershell -NoProfile -Command "for ($i=0;$i -lt 12;$i++){try {$r=Invoke-RestMethod 'http://127.0.0.1:8000/estado-de-acceso' -TimeoutSec 3; if ($r.disponible -eq $true){exit 0}}catch{};Start-Sleep -Seconds 1};exit 1"
if errorlevel 1 (echo El servidor en 8000 no responde como esta aplicacion. Revisa la consola del servidor. & goto :fallo)
start "" "http://127.0.0.1:8000/"
exit /b 0
:fallo
pause
exit /b 1
