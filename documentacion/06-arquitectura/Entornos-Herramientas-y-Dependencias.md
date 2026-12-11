# Entornos, herramientas y dependencias

**Descripción:** Registro técnico de las herramientas, versiones y configuraciones relevantes por entorno, con procedencia y grado real de comprobación. Es la referencia de datos técnicos para instalación y mantenimiento, sin contener secretos.

| Campo | Valor |
|---|---|
| Documento | Entornos, herramientas y dependencias |
| Identificador | — |
| Versión | 0.3 |
| Estado | En elaboración |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-11-17 |
| Última revisión | 2026-11-24 |

## Índice

1. [Alcance y lectura](#1-alcance-y-lectura)
2. [Entornos identificados](#2-entornos-identificados)
3. [Herramientas y versiones](#3-herramientas-y-versiones)
4. [Instancias y configuración de MySQL](#4-instancias-y-configuración-de-mysql)
5. [Dependencias y compatibilidad](#5-dependencias-y-compatibilidad)
6. [Comprobación y mantenimiento](#6-comprobación-y-mantenimiento)
7. [Referencias](#7-referencias)
8. [Equipos y comprobaciones actuales](#8-equipos-y-comprobaciones-actuales)

## 1. Alcance y lectura

Este documento responde a qué se utiliza y con qué configuración. El [manual de instalación](../10-tfg/manuales/Manual-de-Instalacion-y-Configuracion.md) explica cómo preparar y comprobar el entorno. La configuración funcional de cada Empresa mantiene su definición en el dominio y en Configuracion; no se duplica aquí como opciones técnicas del servidor.

Los estados de las filas son operativos, distintos del estado documental de la cabecera: **comunicado** significa declarado por el responsable; **en instalación** significa proceso en curso; **verificado** requiere resultado identificable de una comprobación; **previsto** identifica una dependencia futura; **pendiente de confirmar** no equivale a no instalado. Una recomendación o un instalador descargado no prueban un servicio ejecutándose.

No existe aún una matriz completa de compatibilidad ejecutada ni una instalación reproducible del Sistema acreditada. La versión de la cabecera corresponde a este documento, no a la aplicación. Las versiones de producto se registran exactamente, incluida edición/build cuando sean relevantes.

## 2. Entornos identificados

| Entorno | Finalidad | Situación conocida | Comprobación necesaria |
|---|---|---|---|
| Desarrollo local | Documentación, UML/ERD, construcción y pruebas del responsable | Windows 11 comunicado; IntelliJ IDEA y Visual Paradigm 17 en uso. Consulta de MySQL 8.4.13/3316 y directorios comunicada por el responsable el 17-11-2026; utf8mb4 y cotejamiento español confirmados por resultado comunicado | Build/ediciones y servicios/conexiones efectivos. |
| Pruebas locales del Sistema | Validar esquema y recorrido sobre datos de prueba distinguibles | Esquema creado; Laravel 13.44.1 arranca y lee 94 tipos en cursos_nauticos_pruebas, confirmado el 24-11-2026 | Identificar instancia/esquema, versión de aplicación y resultados antes de declararlo operativo. |
| Presentación y piloto remoto | Uso desde ordenador, móvil y tableta por usuarios autorizados | Previsto; servidor, URL y versiones efectivas por concretar | Instalación, HTTPS, recorrido, separación de datos y recuperación comprobados. |
| Instalación de la Federación | Servicio mantenible para la implantación | No acreditada por la preparación local | Identificar alojamiento/SO, versiones compatibles, puertos y responsables; no copiar como efectivos los valores de desarrollo. |

Los clientes web utilizan la aplicación servidora; no se les exige instalar MySQL, IntelliJ o Visual Paradigm para utilizarla. Los componentes Android/Java mantienen su preparación y verificación propias conforme al alcance. La carpeta de entrega no constituye por sí sola un paquete instalable.

## 3. Herramientas y versiones

| Aplicación/componente | Versión o edición conocida | Uso/entorno | Estado y procedencia | Dato por completar |
|---|---|---|---|---|
| Windows | 11 | Desarrollo local | Comunicado por el responsable | Edición, compilación y arquitectura efectivas. |
| Visual Paradigm | 17 | UML y ERD local | Uso actual comunicado | Edición, versión completa/build y funciones de ingeniería disponibles. |
| IntelliJ IDEA | No recuperada | Documentación y desarrollo local | Uso actual comunicado | Versión completa, edición/build y plugins pertinentes. |
| Git | 2.56.0.windows.1 | Desarrollo local | Salida comunicada 24-11-2026 | Versión del portátil pendiente. |
| DataGrip | No recuperada | Acceso y comprobación de datos | Herramienta utilizada en el anteproyecto; versión actual pendiente | Versión/build, controlador MySQL y conexión verificada. |
| LibreOffice | No recuperada | Documentación académica | Herramienta utilizada en el anteproyecto; versión actual pendiente | Versión completa cuando intervenga en la entrega. |
| WebStorm | No recuperada | Herramienta de apoyo citada en el anteproyecto | No se presupone uso actual para sustituir IntelliJ | Confirmar sólo si continúa interviniendo. |
| MySQL Server, instancia anterior | 8.0.46 | Equipo local | Versión instalada comunicada por el responsable el 17-11-2026; servicio/puerto sin verificar | Identidad del servicio, rutas, puerto y bases que deban conservarse. |
| MySQL Server, instancia nueva | 8.4.13 | Desarrollo local | Resultado de consulta comunicado el 17-11-2026: puerto 3316 y directorios identificados; modalidad side-by-side comunicada | Nombre del servicio, archivo de opciones y persistencia de ajustes tras reinicio; pruebas del Sistema. |
| Cliente MySQL / MySQL Shell / Workbench | No confirmadas | Administración cuando se utilicen | No se infiere su versión desde MySQL Server | Registrar producto/versión del cliente elegido; no exige instalar los tres. |
| PHP / Laravel / Composer | 8.4.21 / 13.44.1 / 2.11.3 | Desarrollo local | Versiones, diagnose y check-platform-reqs correctos comunicados 24-11-2026 | Reproducción en portátil y servidor pendiente. |
| Node / npm | 26.13.1 / 11.20.0 | Recursos web locales | Salidas comunicadas 24-11-2026 | Portátil pendiente. |
| FreeFileSync | Versión no comunicada | Copias ordenador → portátil | Uso habitual confirmado; copia previa a últimos cambios del día | Revisar pares, exclusiones y conservación de versiones. |
| Android Studio, Kotlin y JDK/Java | Versiones por concretar | Cliente Android/componentes previstos | Alcance propio, sin instalación actual acreditada aquí | Versiones requeridas por cada componente y resultados de construcción. |
| Servicio web y HTTPS | Productos/versiones por concretar | Presentación/piloto/implantación | Previsto | SO, servidor, certificados, recursos y mantenimiento. |

Las herramientas históricas adicionales no se convierten automáticamente en dependencias del producto. Cuando una aplicación no intervenga en construcción, pruebas o mantenimiento, no se exige instalarla en la Federación. Las bibliotecas efectivamente utilizadas se identificarán por los manifiestos/archivos de dependencias del código y su versión entregada, enlazados desde esta ficha cuando existan.

**Procedencia del registro inicial:** declaraciones del responsable de noviembre de 2026 y herramientas enumeradas en el anteproyecto revisado de septiembre. La búsqueda del registro anterior no ha recuperado una lista inequívoca de versiones exactas; no se considera demostrado que no exista. Los campos no recuperados permanecen pendientes, sin sustituirlos por versiones actuales supuestas. Una versión antigua localizada después conservará su fecha/origen y deberá comprobarse antes de tratarla como instalación vigente.

## 4. Instancias y configuración de MySQL

### 4.1. Desarrollo local: nueva instancia

| Propiedad | Valor conocido o propuesta delimitada | Estado |
|---|---|---|
| Producto | MySQL Server | Comunicado. |
| Versión devuelta por el servidor | 8.4.13, rama 8.4 LTS | Resultado de consulta comunicado por el responsable el 17-11-2026. |
| Modalidad | Side-by-side: instancia separada de la anterior | Comunicado; no actualización in-place ni migración de bases acreditada. |
| Puerto TCP clásico devuelto por el servidor | 3316 | Resultado de consulta comunicado por el responsable el 17-11-2026. |
| Motivo del puerto | 3306 está ocupado | Comunicado; no se atribuye el ocupante automáticamente a MySQL 8.0.46. |
| Host para comprobación local | 127.0.0.1 por TCP | Parámetro propuesto del procedimiento local; no nombre real de servidor remoto. |
| Nombre del servicio Windows | Pendiente | Debe identificar inequívocamente la nueva instancia. |
| Directorio de programa / basedir | `C:\Program Files\MySQL\MySQL Server 8.4\` | Resultado de consulta comunicado por el responsable el 17-11-2026. |
| Directorio de datos / datadir | `C:\ProgramData\MySQL\MySQL Server 8.4\Data\` | Resultado de consulta comunicado por el responsable el 17-11-2026. |
| Ejecutable del servicio y archivo de opciones | Pendientes | No se infieren del basedir o datadir; identificar la configuración efectiva del servicio. |
| X Protocol y otros endpoints, si están habilitados | Pendientes | No se deducen del puerto 3316; comprobar conflictos y necesidad. |
| Usuario de comprobación | Cuenta administrativa configurada localmente, sin publicar credencial | Nombre/alcance a comprobar; no cuenta de ejecución de la aplicación. |
| Base y cuenta de aplicación local | cursos_nauticos_pruebas; cursos_app@127.0.0.1 | Lectura de 94 tipos confirmada; SELECT sólo sobre tipos. |
| Juego de caracteres global consultado | utf8mb4 | Resultado comunicado por el responsable el 17-11-2026. |
| Cotejamiento global consultado | utf8mb4_es_0900_ai_ci | Resultado comunicado tras solicitar español moderno; no implica conversión de objetos existentes. |
| Motor, modo SQL y zona horaria | Pendientes de comunicar/comprobar | No se deducen del cotejamiento o de la versión. |

El 3316 pertenece a esta instancia local. El servidor de la Federación puede utilizar otro puerto según su instalación; debe registrarse en su propia ficha y usarse coherentemente en conexiones/configuración. Elegir 3316 no cambia las clases UML, el modelo lógico o la numeración documental.

**Alcance de la comprobación recibida:** versión, puerto, basedir, datadir, juego de caracteres y cotejamiento son resultados de consulta comunicados por el responsable, no una conexión ejecutada por el asistente. El cotejamiento se registra como valor global observado; su conservación tras reiniciar sigue pendiente. No se acredita que se hayan convertido bases/tablas/columnas existentes, ni probado una instalación limpia del esquema. El esquema existente y la lectura del catálogo se confirmaron posteriormente el 24-11-2026. Las comparaciones de códigos/identificadores conservan sus reglas específicas; el valor general del servidor no sustituye esos contratos.

### 4.2. Coexistencia y conexiones

Identificar cada instancia por conjunto de versión real, servicio/ejecutable, datadir y endpoint, no sólo por el nombre mostrado en un cliente. Mantener la instancia anterior hasta decidir expresamente su tratamiento. Una instalación paralela no copia automáticamente sus bases, cuentas o permisos y no prueba que un proyecto existente ya utilice la nueva.

DataGrip, Visual Paradigm y el cliente SQL deben señalar la instancia que corresponda a su tarea. Un botón de conexión correcto sin consultar versión/puerto puede conducir a comprobar otra instancia. El manual §4 contiene la comprobación local y la información que se debe trasladar a esta ficha.

No conservar contraseñas, tokens, claves privadas, cadenas de conexión con secretos o copias de bases reales en la documentación pública. Registrar el mecanismo de custodia y responsable cuando proceda. La configuración técnica de conexión pertenece a cada entorno; las opciones funcionales de Empresa permanecen en Configuracion.

## 5. Dependencias y compatibilidad

| Comprobación | Estado inicial | Evidencia para darla por verificada |
|---|---|---|
| Consulta local → MySQL 8.4.13:3316 | Resultados comunicados de versión/puerto/directorios y cotejamiento | Identificar cliente utilizado y versión; cada herramienta deberá comprobar su propia conexión. |
| Visual Paradigm → motor de destino | Pendiente | Edición/build y configuración MySQL, ERD/DDL candidato y contraste de tipos/restricciones. La exportación no demuestra ejecución. |
| PHP/controlador → MySQL | Lectura comprobada 24-11-2026 | Versiones y autenticación compatibles, conexión de la aplicación y operación real de prueba. |
| Laravel/Composer/PHP | Arranque y requisitos locales comprobados 24-11-2026 | Versiones compatibles y dependencias reproducibles, sin elegir por la última versión disponible automáticamente. |
| Desarrollo → piloto/Federación | Pendiente | Matriz de versiones por entorno, instalación repetible y recorrido comprobado en el destino. |
| Copia → restauración | Pendiente | Recuperación probada en un entorno distinto, sin sobrescribir la instancia origen. |

No se fija todavía una versión mínima universal de Windows/PHP/JDK ni un proveedor de alojamiento sin selección y comprobación. Los parches se adoptan por necesidad de soporte, corrección y compatibilidad; un cambio debe conservar la posibilidad de reproducir el entorno entregado.

## 6. Comprobación y mantenimiento

Para cada actualización registrar versión anterior/nueva, entorno e instancia, motivo, fecha, procedimiento/artefacto utilizado, resultado real, incidencias y evidencia. Actualizar la fila vigente de este documento; el historial ordinario queda en Git. Una decisión relevante o una incidencia conserva su registro responsable, sin añadir relatos de modificación a cada apartado del manual entregable.

La comprobación debe distinguir versión del cliente y del servidor. El comando de versión de un ejecutable sólo identifica ese ejecutable; una consulta al servidor conectado identifica la instancia alcanzada. Para VP/IntelliJ/DataGrip registrar About/Ayuda cuando esté disponible y conservar edición/build sin licencias o datos personales innecesarios. Para Git puede usarse git --version; para Windows, la información de versión del sistema. Son procedimientos de recogida, no resultados ejecutados aquí.

Esta ficha inicial no contiene comprobaciones ejecutadas por el asistente en el equipo del responsable. La instalación se marcará completada/verificada al disponer del resultado, sin convertir automáticamente el estado documental en Consolidado. Primera consolidación documental 1.0 y posteriores 1.x conforme a las normas del proyecto.

## 7. Referencias

- [Manual de instalación y configuración](../10-tfg/manuales/Manual-de-Instalacion-y-Configuracion.md).
- [Modelo lógico vigente](../08-datos/especificacion/Modelo-Logico-Recorrido-Academico-Inicial.md).
- [Modelo conceptual y configuración funcional](../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md).
- [Índice de arquitectura](README.md).
- [Índice documental](../README.md).

## 8. Equipos y comprobaciones actuales

| Equipo | Estado al 24-11-2026 | Pendiente |
|---|---|---|
| Ordenador Windows 11 | PHP/Composer/Node/npm/Git y Laravel identificados; página inicial visible; MySQL 8.4.13:3316, servidor PC-Miguel; lectura de 94 tipos | Inicio de sesión funcional, permisos y creación de Acta |
| Portátil Windows 11 | Utilizado durante el curso; copia habitual mediante FreeFileSync y copia previa a los últimos cambios de hoy confirmadas | Inventariar herramientas; actualizar rutas; restaurar SQL; configurar .env propio; ensayar con y sin Internet |
| Servidor Proyecto-FAVM | Sesión Linux comunicada; ejecutar artisan en ~ produjo ausencia del archivo | Ruta de despliegue, versiones, URL/HTTPS, cuenta de servicio y publicación de la aplicación por verificar |

Código local: `D:\Proyectos\cursos-titulaciones-nauticas\aplicacion`. Nombre visible: Gestión de Cursos y Titulaciones Náuticas. FAVM corresponde a la instalación posterior. Configuración PHP: `C:\php\php-8.4\php.ini`; controlador pdo_mysql disponible. Cuenta cursos_app con caching_sha2_password y sin bloqueo, sin privilegios de escritura ni DDL. Sesiones/caché en archivos y cola síncrona para este arranque.

La contraseña literal de ejemplo causó el error 1045; el responsable la corrigió con ALTER USER y sincronizó .env. Resultado posterior correcto confirmado. No se conservan secretos en esta ficha.

La copia previa a la reorganización no se considera actualizada ni restauración probada. Procedimiento y límites en el [manual §§10–11](../10-tfg/manuales/Manual-de-Instalacion-y-Configuracion.md).
