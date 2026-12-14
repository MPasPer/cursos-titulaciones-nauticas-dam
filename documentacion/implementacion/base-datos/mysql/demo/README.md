# Ejecutar la demostración en Windows

El recorrido utiliza la aplicación Laravel incluida, el Acta CY-DIC-2026-MLG y los datos de demostración del 5 de diciembre. Los scripts de esta carpeta forman una instalación independiente de los cinco scripts del catálogo inicial que hay en la carpeta superior.

## 1. Preparar MySQL

Usa una instancia local separada de MySQL 8.4 en el puerto 3316, sin la base cursos_nauticos_pruebas ni la cuenta cursos_tribunal. El portátil preparado para la defensa ya tiene su propia instalación. Para un equipo nuevo, abre **Símbolo del sistema (cmd.exe)** en esta carpeta. El cliente mysql debe estar en PATH. Sustituye Angel por la cuenta administradora local autorizada. Ejecuta cada línea por separado y continúa solo si termina correctamente.

~~~bat
mysql --protocol=TCP -h 127.0.0.1 -P 3316 -u Angel -p --default-character-set=utf8mb4 < 01-Restaurar-demo.sql
mysql --protocol=TCP -h 127.0.0.1 -P 3316 -u Angel -p < 02-Acceso-demo.sql
mysql --protocol=TCP -h 127.0.0.1 -P 3316 -u cursos_tribunal -p < 03-Verificar-demo.sql
~~~

El primer script empieza con CREATE DATABASE y requiere una base nueva. El segundo muestra una contraseña aleatoria para la cuenta MySQL del tribunal. Guárdala para la verificación y para DB_PASSWORD. El tercero debe devolver el Acta abierta y filas de su ficha. Los objetos que requieren un definidor se crean con el usuario de restauración. Esa cuenta debe mantenerse en la instancia. El perfil técnico suministrado permite la consulta de la demostración y las escrituras necesarias para iniciar y cerrar sesión y registrar su auditoría.

### Incorporar la ficha y su horario en una instalación nueva

Tras crear la base y la cuenta del tribunal, ejecuta desde esta carpeta como administrador en cmd.exe:

~~~bat
mysql --protocol=TCP -h 127.0.0.1 -P 3316 -u Angel -p --default-character-set=utf8mb4 < ficha-acta/01-Estructura-ficha-acta.sql
mysql --protocol=TCP -h 127.0.0.1 -P 3316 -u Angel -p --default-character-set=utf8mb4 < ficha-acta/03-Horario-ejemplo-diciembre.sql
~~~

El primero crea las tablas de asignaciones y horarios y la vista de detalle. El segundo incorpora el horario de demostración de diciembre. La cuenta de lectura del tribunal recibe acceso de consulta a la base en el paso 02. Para habilitar la edición en una instalación de gestión, aplica además de 04 los permisos de ficha, docencia y titulación correspondientes a la cuenta MySQL utilizada. En un equipo con el Acta y su calendario ya preparados, continúa directamente con la comprobación de la aplicación.

## 2. Preparar Laravel

Utiliza PHP 8.6 con PDO MySQL, PDO SQLite, mbstring, openssl, fileinfo, curl y zip, además de Composer. En PowerShell, abre la carpeta aplicacion del proyecto extraído. En una instalación nueva:

~~~powershell
Copy-Item .env.example .env
notepad .env
~~~

Introduce en DB_PASSWORD la contraseña local generada para cursos_tribunal, entre comillas dobles si contiene espacios o caracteres que interpreta dotenv. Conserva APP_ENV=local, el puerto 3316 y SESSION_DRIVER=file. A continuación:

~~~powershell
composer install
php artisan key:generate
php artisan config:clear
php artisan cursos:comprobar-entorno --base=cursos_nauticos_pruebas --puerto=3316 --tipos-minimos=1099
php artisan serve --host=127.0.0.1 --port=8000
~~~

Los recursos de interfaz compilados están en public/build. La estructura de MySQL proviene del SQL de esta carpeta. El recorrido de instalación prescinde de artisan migrate. El lanzador Iniciar-formacion.cmd permite arrancar de nuevo el entorno una vez configurado.

## 3. Recorrido del tribunal

Abre http://127.0.0.1:8000, selecciona Aula Náutica de la Dársena e inicia sesión con el usuario de aplicación **gestor** y la contraseña de demostración **Darsena-Demo-2026**. Estas credenciales corresponden exclusivamente a la copia distribuida para uso local. Busca CY-DIC-2026-MLG, abre su ficha y comprueba los alumnos de Radio y el buque Bahía Seis. En Preparar un Acta, introduce el código existente y comprueba el aviso de duplicidad.

## 4. Pruebas

Con las dependencias de desarrollo instaladas y PDO SQLite habilitado, ejecuta php artisan test desde aplicacion. El resultado histórico comunicado para el portátil es de 168 pruebas superadas. La ejecución sobre la copia restaurada debe verificarse en el entorno de destino.

## Operaciones de gestión en una copia local

Para ensayar operaciones que modifican el curso, el administrador puede aplicar 04-Permisos-de-gestion.sql después de 02. Reúne permisos de escritura documentados para los objetos de esta versión y la ejecución de los dos procedimientos llamados por Laravel. El recorrido de la defensa utiliza el perfil de consulta de 02.

La suite general incluye 178 métodos. Ejecuta `php artisan config:clear`, `php artisan view:clear` y `php artisan test` desde la carpeta `aplicacion`. PHPUnit está configurado con SQLite en memoria. Para comprobar MySQL, abre el curso desde el navegador con la cuenta de demostración.
