# Manual de instalación y configuración

**Descripción:** Procedimiento de preparación y comprobación del entorno, con un primer recorrido para MySQL en Windows y las condiciones de la futura instalación del Sistema. Distingue instrucciones, valores por entorno y resultados realmente comprobados.

| Campo | Valor |
|---|---|
| Documento | Manual de instalación y configuración |
| Identificador | — |
| Versión | 0.3 |
| Estado | En elaboración |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-11-17 |
| Última revisión | 2026-12-05 |

## Índice

1. [Alcance y estado](#1-alcance-y-estado)
2. [Requisitos y preparación](#2-requisitos-y-preparación)
3. [Instalación local de MySQL en paralelo](#3-instalación-local-de-mysql-en-paralelo)
4. [Comprobación de la nueva instancia](#4-comprobación-de-la-nueva-instancia)
5. [Conexiones de herramientas y aplicación](#5-conexiones-de-herramientas-y-aplicación)
6. [Instalación del Sistema y despliegue](#6-instalación-del-sistema-y-despliegue)
7. [Actualización y recuperación](#7-actualización-y-recuperación)
8. [Aceptación y evidencias](#8-aceptación-y-evidencias)
9. [Fuentes](#9-fuentes)

## 1. Alcance y estado

El [registro de entornos](../../06-arquitectura/Entornos-Herramientas-y-Dependencias.md) conserva versiones, puertos y propiedades vigentes; este manual conserva el procedimiento. La primera instancia documentada es la instalación local side-by-side comunicada por el responsable. Las instrucciones no acreditan que se hayan ejecutado o completado; el manual permanece En elaboración.

Se documenta la instancia local de MySQL en Windows y el arranque de la aplicación ya preparada en el portátil. La instalación desde el paquete final y el despliegue en la Federación quedan pendientes de verificación.

IntelliJ IDEA y Visual Paradigm son herramientas de desarrollo/modelado, no requisitos de cada usuario de la Federación. El acceso web previsto utiliza navegador y servidor de aplicación; MySQL reside en el entorno servidor correspondiente. Los componentes Android/Java tienen su instalación y aceptación específicas cuando existan.

## 2. Requisitos y preparación

Identificar equipo/entorno, sistema operativo, permisos administrativos necesarios y las instancias existentes. Consultar el registro de entornos antes de elegir versión o puerto. Obtener el instalador del proveedor oficial para la plataforma y conservar su identificación verificable; no confundir un cliente Workbench/Shell con MySQL Server.

En una instalación paralela, identificar la instancia anterior y los datos que deben conservarse. El puerto 3306 ocupado no debe liberarse deteniendo/eliminando un servicio desconocido. Anotar nombre del servicio, ejecutable, configuración y datadir existentes cuando sean pertinentes. Las copias de seguridad y sus credenciales se custodian fuera del repositorio público.

Para el caso local comunicado el 17-11-2026, la selección del responsable es MySQL Server 8.4.13 con puerto clásico 3316 en instancia separada. Los valores efectivos se comprobarán en §4. No es una orden de migrar o retirar MySQL 8.0.46.

## 3. Instalación local de MySQL en paralelo

Las pantallas de MySQL Configurator pueden variar con el paquete instalado. La opción documentada **Add a Separate MySQL Server Installation** crea una instalación separada; comprobar que el asistente está preparando esa instancia y no una actualización de la existente. Si la pantalla propone modificar la instancia anterior, revisar la selección antes de aplicar.

| Paso | Acción y resultado esperado |
|---|---|
| 1. Producto | Confirmar el paquete MySQL Server 8.4.13 destinado al equipo y su instalación independiente. |
| 2. Tipo de configuración | Para el equipo de desarrollo con otras aplicaciones, considerar Development; registrar lo que se seleccione realmente. No trasladar esa elección por defecto al servidor de la Federación. |
| 3. Conexión | Configurar TCP/IP, puerto clásico 3316 para este caso. Revisar otros endpoints habilitados, incluido X Protocol: tienen configuración propia y no se deducen del 3316. |
| 4. Alcance de red | Para comprobaciones sólo locales, no se necesita abrir acceso externo. Registrar interfaces y reglas realmente aplicadas; el acceso remoto de usuarios a la aplicación no exige publicar MySQL. |
| 5. Identidad de instancia | Servicio Windows con nombre distinto del anterior y datadir independiente; registrar ejecutable, archivo de opciones y rutas efectivos. No reutilizar el directorio de datos anterior como si fuese una instalación vacía. |
| 6. Cuentas | Configurar la cuenta administrativa mediante el instalador y custodiar su credencial. La aplicación tendrá su cuenta propia con permisos delimitados cuando se prepare su esquema; no copiar la cuenta administrativa como configuración del producto. |
| 7. Aplicación | Revisar el resumen y aplicar los ajustes de la nueva instancia. Conservar el resultado real del configurador y resolver errores identificados, sin borrar la instalación anterior por defecto. |
| 8. Arranque | Comprobar el nuevo servicio y continuar con §4. Que aparezca iniciado no demuestra qué instancia alcanza cada cliente. |

Servicio y datadir separados son requisitos técnicos de coexistencia; los nombres/rutas concretos aún no se han comunicado. No se incluyen órdenes de eliminación de servicios o inicialización del directorio existente. Los datos de la instancia anterior sólo se trasladarán mediante un procedimiento de migración expresamente identificado y probado si fuese necesario.

## 4. Comprobación de la nueva instancia

### 4.1. Conexión explícita

En el cliente SQL disponible, crear una conexión distinguible para desarrollo, con TCP, host 127.0.0.1 y puerto 3316. Usar la cuenta autorizada configurada; solicitar su contraseña de forma interactiva o mediante custodia del cliente, sin publicarla. Si se emplea el cliente mysql y root es la cuenta administrativa creada, el ejemplo es:

```bash
mysql --protocol=TCP --host=127.0.0.1 --port=3316 --user=root --password
```

Utilizar el ejecutable identificado de la instalación elegida si hay varios en PATH. No añadir la contraseña al comando ni al documento. El usuario root de este ejemplo es administrativo para comprobación; no es la cuenta futura de la aplicación. En un cliente gráfico, introducir los mismos datos de conexión y ejecutar la consulta siguiente en esa conexión.

### 4.2. Consultas de identificación

Consultas informativas, sin crear o modificar el esquema:

```sql
SELECT VERSION() AS version_servidor,
       @@port AS puerto_servidor,
       @@basedir AS directorio_programa,
       @@datadir AS directorio_datos;

SELECT @@default_storage_engine AS motor_predeterminado,
       @@character_set_server AS juego_caracteres_servidor,
       @@collation_server AS cotejamiento_servidor,
       @@sql_mode AS modo_sql,
       @@global.time_zone AS zona_horaria_global,
       @@session.time_zone AS zona_horaria_sesion;
```

Para esta nueva conexión, contrastar versión devuelta 8.4.13, puerto 3316 y rutas de la nueva instancia. Si se obtiene 8.0.46 u otro puerto, comprobar servicio/conexión antes de trabajar con datos; no interpretar la versión del cliente como la del servidor. Conservar la salida pertinente sin credenciales y trasladar los valores comprobados al registro de entornos.

Los valores de motor, cotejamiento, modo SQL y zona horaria se observan; no quedan aprobados como políticas del Sistema por esa consulta. Antes de ejecutar DDL deberán corresponder a las decisiones de datos y precisión/temporalidad del proyecto. No se ejecutan aquí creación de base, migraciones o carga de catálogos.

### 4.3. Resultado y coexistencia

Los valores recibidos y su procedencia se conservan en el registro de entornos §4.1: el responsable ha comunicado resultados de versión, puerto y rutas de la nueva instancia, además de juego de caracteres/cotejamiento. Se comprueba así esa consulta, sin declarar realizadas las pruebas de todas las herramientas o del Sistema. El nombre del servicio y la conservación de los ajustes tras un reinicio siguen pendientes.

Registrar fecha, cliente y versión, endpoint, servicio, versión real, rutas y resultado. Comprobar también que las aplicaciones que dependían de la instancia anterior mantienen su conexión, si las hay. Una instalación side-by-side no demuestra que sus datos hayan sido migrados.

Si falla la conexión, distinguir servicio detenido, endpoint incorrecto, error de autenticación o conflicto de puerto/configuración. Conservar el mensaje técnico pertinente sin secretos. No repetir una inicialización o sobrescribir un datadir como forma automática de resolverlo.

## 5. Conexiones de herramientas y aplicación

| Elemento | Configuración y comprobación |
|---|---|
| DataGrip u otro cliente elegido | Perfil de conexión con host/puerto explícitos, controlador/producto y versión registrados. Ejecutar §4.2 en ese perfil. |
| Visual Paradigm | Seleccionar MySQL como destino del modelo de datos. Cuando sea necesaria conexión real, usar la instancia de prueba identificada y comprobar controlador. Exportar DDL candidato no equivale a ejecutar esquema o necesitar credenciales remotas. |
| Servidor de aplicación | Usará las variables/archivos de configuración de su versión efectiva. Host y puerto deberán corresponder a ese entorno; 3316 es el caso local comunicado, no un valor universal. Conservar ejemplo sin secretos cuando exista el paquete. |
| Usuarios de PC, móvil o tableta | Acceso al servidor de aplicación mediante su interfaz prevista. No conexión directa pública de cada dispositivo a MySQL ni herramientas de desarrollo obligatorias. |

La base y cuenta de aplicación se crearán después de revisar el esquema y los permisos necesarios. No se presupone nombre de esquema, contraseña, servicio o dominio a partir del título del proyecto. Cambiar el puerto de conexión no obliga a añadir atributos a las clases ni cambia las opciones funcionales de Configuracion.

## 6. Instalación del Sistema y despliegue

### Arranque en el equipo preparado

El entorno comprobado dispone de PHP 8.6 con PDO para MySQL y SQLite, dependencias de Composer instaladas, una copia de la base de demostración con sus vistas y una cuenta técnica con los permisos del recorrido. La configuración local se guarda en `aplicacion/.env`. Comprueba el destino MySQL, el puerto 3316 y la base `cursos_nauticos_pruebas` antes de abrir la aplicación.

Desde PowerShell, en la carpeta que contiene `artisan`, ejecuta:

```powershell
php artisan config:clear
php artisan cursos:comprobar-entorno --base=cursos_nauticos_pruebas --puerto=3316
php artisan serve --host=127.0.0.1 --port=8000
```

Con el servidor en ejecución, abre `http://127.0.0.1:8000`, selecciona la empresa de demostración e inicia sesión como Gestor. En **Actas → Actas**, busca **CY-DIC-2026-MLG**, abre el nombre del curso y consulta **Prácticas**. La apertura de la ficha comprueba el acceso a vistas que la verificación inicial del entorno no ejercita. Para detener el servidor local pulsa Ctrl+C en esa consola.

### Instalación desde el paquete final

Para reproducir el recorrido en un equipo nuevo, seguir la [instalación de la demostración](../../implementacion/base-datos/mysql/demo/README.md). La instalación desde cero requiere comprobación en el equipo de destino.

## 7. Actualización y recuperación

Antes de cambiar una instalación utilizada, identificar origen/destino, compatibilidad, datos afectados, copia recuperable y procedimiento de vuelta admitido. Probar en entorno separado la actualización/restauración necesaria y conservar resultados. Instalar otra instancia no constituye por sí solo una copia de seguridad ni autoriza copiar directamente los archivos de datos entre versiones.

Actualizar después el registro técnico con la versión realmente comprobada y los cambios pertinentes de este manual. Mantener el historial ordinario en Git y la identificación de la versión entregada. No elevar versiones por rutina sin comprobar requisitos, controladores y datos del proyecto; tampoco mantener una versión retirada por omitir el mantenimiento.

Una recuperación debe comprobar contenido y funcionamiento, no sólo existencia de un archivo. Las copias con datos reales y las credenciales conservan su custodia fuera del repositorio de entrega público. El procedimiento específico de copia/restauración se concretará con los artefactos e infraestructura elegidos, sin declarar ahora probado un mecanismo no ejecutado.

## 8. Aceptación y evidencias

| Criterio | Situación a 17-11-2026 |
|---|---|
| MySQL 8.4.13, puerto 3316 | Valores devueltos por consulta comunicados por el responsable; modalidad paralela comunicada. |
| Directorios de programa y datos | Resultados de consulta comunicados, conservados en el registro técnico §4.1. |
| Servicio y archivo de opciones | Pendientes de identificar. |
| Juego de caracteres y cotejamiento globales | utf8mb4 / utf8mb4_es_0900_ai_ci, resultado comunicado; conservación tras reiniciar pendiente. |
| Consulta a la nueva instancia | Versión/puerto/rutas comunicados; identificar cliente y confirmar cada perfil de conexión de herramientas. |
| Instancia anterior conservada y conexiones distinguidas | Modalidad comunicada; comprobación pendiente. |
| ERD/DDL validado y base reproducible del Sistema | Sin ejecución acreditada por esta revisión. |
| Aplicación, acceso remoto y recorrido de la Federación | Pendientes de instalación/aceptación propias. |

Registrar resultado obtenido, fecha, versión del Sistema/entorno, comprobación y límites. Las instrucciones no se marcan verificadas por existir el documento; esta edición no ejecuta acciones en el ordenador del responsable. Las incidencias se corrigen en su procedimiento/artefacto responsable y se comprueban de nuevo según su impacto.

## 9. Fuentes

Referencias oficiales consultadas el 17-11-2026; los nombres de pantalla corresponden a la documentación del proveedor y deben contrastarse con el configurador instalado:

- [MySQL Configurator: instalación y configuración](https://dev.mysql.com/doc/refman/8.4/en/mysql-configurator-workflow-server.html).
- [Varias instancias como servicios de Windows](https://dev.mysql.com/doc/refman/8.4/en/multiple-windows-services.html).
- [Opciones de conexión al servidor](https://dev.mysql.com/doc/refman/8.4/en/connecting.html).
- [Registro de entornos, herramientas y dependencias](../../06-arquitectura/Entornos-Herramientas-y-Dependencias.md).
- [Modelo lógico del recorrido inicial](../../08-datos/especificacion/Modelo-Logico-Recorrido-Academico-Inicial.md).
- [Índice de manuales y entrega académica](../README.md).
