# RNF-000 — Requisitos no funcionales

**Descripción:** Catálogo inicial de condiciones de calidad, compatibilidad y operación, con escenarios de verificación y límites explícitos.

| Campo | Valor |
|---|---|
| Documento | Marco y catálogo de requisitos no funcionales |
| Identificador | RNF-000 |
| Versión | 0.1 |
| Estado | En elaboración |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-11-16 |
| Última revisión | 2026-11-16 |
| Dependencias | Anteproyecto revisado; RF-000; DOM-002/003/004; alcance de la versión y entorno de verificación |

## Índice

1. [Propósito y autoridad](#1-propósito-y-autoridad)
2. [Alcance y aplicación](#2-alcance-y-aplicación)
3. [Catálogo y criterios de verificación](#3-catálogo-y-criterios-de-verificación)
4. [Registro de verificación](#4-registro-de-verificación)
5. [Decisiones de calidad todavía no fijadas](#5-decisiones-de-calidad-todavía-no-fijadas)
6. [Fuentes responsables](#6-fuentes-responsables)

## 1. Propósito y autoridad

Este documento reúne condiciones de calidad y operación derivadas de decisiones ya documentadas del proyecto. Su formulación como catálogo y sus escenarios de comprobación constituyen una primera definición En elaboración; no acreditan revisión global, consolidación ni ejecución de software.

RF-000 conserva la autoridad sobre las capacidades funcionales y DOM-002/003/004 sobre sus reglas y contratos. RNF-000 no crea por sí solo nuevos procesos, permisos, clases, valores configurados o algoritmos. Los escenarios describen cómo obtener evidencia y no son resultados de pruebas ya realizadas.

## 2. Alcance y aplicación

Los requisitos se aplican al componente y recorrido declarados para cada versión. El análisis del producto completo no demuestra que todos sus componentes estén implementados. Una capacidad deshabilitada por Empresa se interpreta conforme a Configuracion, sin convertir esa decisión en permiso ni anular obligaciones independientes.

Web, Android y sincronización conservan sus responsabilidades previstas; una demostración web no las sustituye. Las dependencias de diseño aún no concretadas se identifican antes de evaluar el requisito que las necesite. Declarar no aplicable exige una justificación de alcance, no el mero hecho de que una función esté pendiente de construir.

## 3. Catálogo y criterios de verificación

Cada requisito identifica condición exigida, escenario y fuente. La aceptación requiere comparar el resultado observado con la condición, registrar límites y conservar evidencia. No se fijan cifras de rendimiento, disponibilidad o recuperación sin base acordada.

### RNF-TEC-001 — Compatibilidad de la solución y entorno identificable

**Condición:** El servidor de aplicación y persistencia se ajustará a la arquitectura prevista de Laravel/PHP y MySQL. El cliente web, Android/Kotlin y los componentes Java necesarios conservarán sus responsabilidades. Cada versión entregada identificará las versiones y dependencias que necesita; que una carpeta exista no acredita su implementación.

**Escenario de verificación:** Instalar y ejecutar el alcance declarado en un entorno documentado, registrar versiones y dependencias, y comprobar conexión de aplicación a MySQL. Identificar por separado qué se ha ejecutado en web, Android y Java. Un cliente web operativo no acredita el cliente Android ni su sincronización.

**Base:** Anteproyecto revisado 2026–2027; arquitectura prevista y puesta en uso confirmadas por el responsable. RF-000 expresa las capacidades del recorrido; la instalación aporta la evidencia técnica.

### RNF-ACC-001 — Uso web desde ordenador, móvil y tableta

**Condición:** El recorrido web entregado deberá poder utilizarse desde ordenador, móvil y tableta. Navegación, formularios, listados, acciones y mensajes necesarios deben ser accesibles y legibles en cada entorno declarado, sin ocultar información imprescindible por la disposición de pantalla.

**Escenario de verificación:** Ejecutar el mismo recorrido autorizado de consulta y modificación desde las tres categorías de dispositivo; registrar navegador, versión, sistema y tamaño de pantalla. Comprobar acceso a campos, acciones, mensajes y detalle necesario. Una captura de portada no demuestra este criterio.

**Base:** Acceso multidispositivo y piloto por Internet confirmados por el responsable; DOM-004 §54, presentación contextual.

### RNF-USA-001 — Validación comprensible y coherente entre canales

**Condición:** La interfaz facilitará la introducción de datos y explicará las incidencias junto al dato o actuación pertinente. El servidor repetirá las validaciones responsables, también si la petición evita el formulario. La interfaz no anunciará como aceptada una actuación rechazada, incompleta o no verificable.

**Escenario de verificación:** Probar datos válidos, ausencia exigible, formato incorrecto, referencia inadmisible y una petición directa que eluda la interfaz. Comparar mensaje, estado comunicado y hechos persistidos. No exigir datos exclusivos de una capacidad deshabilitada cuando no sean aplicables.

**Base:** DOM-003 §12.21; RF-000 y contratos de cada actuación.

### RNF-SEG-001 — Autorización efectiva y separación de contextos

**Condición:** Toda operación protegida comprobará identidad de acceso, permisos, contexto y condiciones aplicables en el servidor. Ocultar un control no sustituye la comprobación. Autenticación, Rol por defecto, vínculo con Persona y disponibilidad de una capacidad no conceden por sí solos facultades sobre cualquier Empresa o elemento.

**Escenario de verificación:** Con dos contextos organizativos, probar un acceso permitido y otro no autorizado a consulta y modificación, también mediante petición directa y referencia alterada. El acceso denegado no devolverá el contenido protegido ni realizará el efecto solicitado. Revalidar condiciones antes de conservar cuando el proceso lo requiera.

**Base:** RF-SEG-001 a RF-SEG-007; reglas de seguridad de DOM-002; DOM-003 §12.

### RNF-SEG-002 — Protección de credenciales y configuración sensible

**Condición:** El perfil inicial de autenticación local conservará contraseñas mediante hash, sin texto claro ni contraseña inicial universal. Credenciales de despliegue y demás secretos no formarán parte de los archivos públicos de entrega ni de mensajes ordinarios de error. Los recorridos de credenciales conservarán sus reglas y facultades propias.

**Escenario de verificación:** Revisar almacenamiento, archivos publicados y errores de acceso; comprobar que la contraseña original no se recupera como dato legible y que los recorridos previstos de acceso y cambio siguen funcionando. Verificar con datos de prueba, sin incorporar secretos reales a evidencias o al repositorio.

**Base:** DOM-003 §12.19 y fuentes de credenciales; preparación de despliegue del piloto.

### RNF-SEG-003 — Exposición de datos limitada al alcance autorizado

**Condición:** Pantallas, consultas, archivos, descargas y respuestas mostrarán sólo la información autorizada para su contexto. Los errores no expondrán secretos ni detalles técnicos de depuración a usuarios ordinarios. El permiso para consultar un elemento no habilita automáticamente todos sus documentos, destinatarios o datos relacionados.

**Escenario de verificación:** Comparar respuestas y archivos con dos perfiles de acceso diferentes y solicitar directamente un recurso no autorizado. Provocar un error controlado y revisar la respuesta visible. Comprobar que las evidencias de demostración y pruebas no publican datos personales reales del piloto.

**Base:** DOM-002, seguridad y consulta autorizada; DOM-003, límites de contactos, comunicaciones, Auditoria e histórico; condiciones del piloto.

### RNF-CFG-001 — Aplicabilidad de funciones y obligatoriedad por Empresa

**Condición:** La configuración efectiva determinará las capacidades utilizadas por cada Empresa. Una parte deshabilitada quedará fuera de sus pantallas, rutas, archivos y validaciones exclusivas. Las obligaciones independientes y los permisos seguirán aplicándose. La diferencia de configuración no exigirá un esquema físico distinto por Empresa.

**Escenario de verificación:** Con la misma versión y esquema, habilitar una capacidad para una Empresa y deshabilitarla para otra. Comprobar interfaz, petición directa, archivos y validación: un dato exclusivo no aplicable no impide una actuación legítima; una obligación independiente sí conserva su exigencia. Verificar que habilitar la capacidad no concede permisos.

**Base:** RF-CFG-009; DOM-002, reglas de Configuracion; DOM-003 §12; DOM-004 §§14/54.

### RNF-CFG-002 — Resolución explícita de valores configurados

**Condición:** La única Configuracion asignada a una Empresa se resolverá según sus contratos. Un contenido específico válido prevalece; una ausencia admisible puede resolverse desde la general. false y cero informados no equivalen a ausencia. Un valor inválido no se ignora para aplicar silenciosamente otro valor. La general no hereda de otra superior.

**Escenario de verificación:** Probar valor específico válido, ausencia admisible, false, cero, valor incompatible y falta de un dato esencial. Registrar el origen del valor efectivo y comprobar que cada caso sigue su regla. No comunicar una resolución completa si falta información esencial.

**Base:** DOM-003 §§12.1–12.3/12.24/12.25; DOM-004 §§14/23/54.

### RNF-DAT-001 — Integridad de identidad, pertenencia y referencias

**Condición:** Los datos aceptados deberán respetar la identidad, pertenencia, referencias y restricciones de su fuente responsable. La validación funcional y las garantías físicas aplicables se complementarán bajo concurrencia. No se creará una unicidad universal por analogía cuando el modelo no la establezca.

**Escenario de verificación:** Probar referencia inexistente o de otro contexto, duplicado definido por el contrato y dos peticiones concurrentes equivalentes. En Persona, contrastar la clave documental compuesta y su normalización. En AlumnoActa, no deducir del par Alumno–Acta una prohibición universal no aprobada. El resultado y los hechos conservados deben explicar qué se aceptó y qué se rechazó.

**Base:** DOM-003, identidad y perfiles de participación; DOM-002; NOM-003. Los detalles físicos dependen del diseño de datos aprobado.

### RNF-DAT-002 — Exactitud, unidad y precisión de cantidades

**Condición:** Los importes y magnitudes que exijan exactitud se tratarán conforme a su representación y regla responsable. Precisión, redondeo, moneda, unidad, base y significado deben ser interpretables; sus valores configurables se centralizan en Configuracion. Ausencia no equivale a cero y una cuantía prevista no se transforma en un hecho realizado.

**Escenario de verificación:** Usar casos con decimales y límites de redondeo conforme a la regla documentada, cero informado, ausencia e incompatibilidad de moneda o unidad. Comparar cálculo, almacenamiento, presentación y exportación. Repetir con una configuración válida diferente y comprobar el criterio de conservación de hechos anteriores.

**Base:** DOM-003 §§11/27 y perfiles de magnitudes; DOM-004 §§23/54; decisión del responsable sobre precisión centralizada.

### RNF-HIS-001 — Conservación del significado histórico

**Condición:** Los hechos cuya interpretación deba conservarse mantendrán información suficiente sobre condiciones, valores, origen y contexto utilizados. Cambiar configuración, contacto, clasificación o situación actual no reescribirá automáticamente su significado anterior. Auditoria y timestamps no sustituyen ese histórico funcional ni obligan a copiar íntegramente todo recurso externo.

**Escenario de verificación:** Registrar un hecho con sus condiciones y después modificar un dato o configuración que pueda afectarlo. Consultar el hecho anterior y comprobar que se reconstruye su significado. Repetir un caso aplicable con Auditoria opcional no utilizada; el fundamento funcional exigible debe continuar disponible.

**Base:** DOM-002, reglas de histórico y auditabilidad; DOM-003, contratos de cada ámbito.

### RNF-SIN-001 — Continuidad e identidad en operaciones sin conexión

**Condición:** Las operaciones delimitadas como aptas para trabajo sin conexión conservarán su identidad y estado pendiente hasta que se compruebe su sincronización. La reconexión, los reintentos y los conflictos no deberán producir duplicados indebidos, sobrescritura silenciosa de hechos incompatibles o una comunicación ficticia de éxito. Los datos y actuaciones disponibles sin conexión conservarán el alcance autorizado que se defina.

**Escenario de verificación:** Una vez delimitados operación, datos disponibles y política de conflicto, ejecutar desconexión, trabajo local admitido, reconexión, interrupción y reintento. Comparar identidades y efectos finales; introducir un cambio concurrente incompatible y comprobar que su tratamiento responde a la política declarada. Mientras falte esa delimitación no se acredita el criterio ni se asume que todas las operaciones pueden funcionar sin conexión.

**Base:** Anteproyecto revisado: sincronización de las operaciones que deban funcionar sin conexión. DOM-002/003: identidad, contexto e histórico. La política concreta conserva diseño propio.

### RNF-OPS-001 — Instalación y actualización reproducibles

**Condición:** La versión entregada identificará sus requisitos de ejecución, dependencias, configuración y pasos necesarios para instalarla. Esquema y datos iniciales tendrán un origen controlado y reproducible. Una actualización conservará los datos de uso que deban mantenerse y permitirá conocer su resultado y límites.

**Escenario de verificación:** Instalar la versión desde el paquete o repositorio en un entorno limpio documentado y ejecutar el recorrido declarado. Probar una actualización sobre datos de prueba previos y comprobar su conservación. No validar la instalación únicamente sobre la máquina de desarrollo ni ejecutar un DDL candidato sobre datos reales como prueba.

**Base:** Condiciones de entrega e instalación; decisiones de MySQL y preparación del piloto. NOM-003 regula nombres, no acredita ejecución.

### RNF-OPS-002 — Copia recuperable y restauración comprobada

**Condición:** El alcance puesto en uso dispondrá de una copia recuperable de los datos y archivos necesarios, con instrucciones de restauración y acceso autorizado. El éxito de generar una copia no acredita por sí solo su recuperación. La política de operación debe declarar frecuencia, conservación y responsabilidades antes del uso real al que correspondan.

**Escenario de verificación:** Crear una copia identificada de un conjunto de prueba, restaurarla en un entorno separado y comprobar datos, archivos referenciados y el recorrido declarado. Registrar fecha, versión, alcance, resultado y límites. No se fija aquí un tiempo máximo de pérdida o recuperación sin una decisión y medición específicas.

**Base:** Planificación de entrega y recuperación; conservación y cambios del piloto.

### RNF-OPS-003 — Acceso remoto protegido y piloto identificable

**Condición:** La versión publicada para presentación y piloto tendrá una URL y entorno identificados, acceso protegido y configuración adecuada al uso. El cliente accederá al servidor de aplicación; la puesta en Internet no convierte MySQL en una conexión pública directa de cada dispositivo. Las pruebas y la demostración se distinguirán del uso real para no alterar sus hechos involuntariamente.

**Escenario de verificación:** Comprobar URL HTTPS, acceso autorizado y recorrido persistente desde ordenador, móvil y tableta. Revisar que no se envían credenciales por un canal desprotegido ni se publica depuración sensible. Identificar versión, configuración, datos de demostración y procedimiento de comunicación de incidencias.

**Base:** Objetivo confirmado de presentación y piloto remoto; condiciones de despliegue y conservación documentadas.

### RNF-MAN-001 — Extensibilidad con responsabilidad y fuente única

**Condición:** Las opciones legítimas y agrupaciones de Tipo podrán evolucionar mediante el catálogo y sus reglas sin multiplicar clases por etiqueta o fijar niveles por longitud del código. Un nuevo valor no implementa por sí solo un algoritmo, capacidad visual o conducta nueva. Las decisiones y valores configurables conservarán una fuente responsable identificable.

**Escenario de verificación:** Añadir o reorganizar una opción admitida para un uso de prueba y comprobar selección e interpretación de referencias anteriores. Verificar que una opción sin comportamiento soportado no se ofrece como capacidad ejecutable. Localizar la regla y configuración responsables sin mantener listas contradictorias en cada pantalla.

**Base:** DOM-003 §12; DOM-004 §§3/10/14/15/54; reglas de configuración y clasificación.

### RNF-VER-001 — Evidencia de aceptación por versión y alcance

**Condición:** Cada criterio comunicado como verificado dispondrá de evidencia identificada de ejecución, entorno, datos y resultado. Consolidar un documento, recibir un diagrama o generar código no equivale a superar una prueba. Las incidencias conservarán información suficiente para reproducirlas y comprobar la corrección.

**Escenario de verificación:** Revisar el conjunto de aceptación de una versión: cada resultado conforme debe remitir a su escenario y evidencia; los rechazos e incidencias deben conservar resultado observado y comprobación posterior. Las pruebas pendientes, no ejecutadas, fallidas o no verificables permanecen identificadas sin convertirlas en conformes.

**Base:** Criterios de entrega, aceptación del recorrido y piloto; separación entre diseño, implementación y verificación de ARQ-000.

## 4. Registro de verificación

| Requisito | Situación de la evidencia en esta edición |
|---|---|
| RNF-TEC-001 | Pendiente de ejecución y registro. |
| RNF-ACC-001 | Pendiente de ejecución y registro. |
| RNF-USA-001 | Pendiente de ejecución y registro. |
| RNF-SEG-001 | Pendiente de ejecución y registro. |
| RNF-SEG-002 | Pendiente de ejecución y registro. |
| RNF-SEG-003 | Pendiente de ejecución y registro. |
| RNF-CFG-001 | Pendiente de ejecución y registro. |
| RNF-CFG-002 | Pendiente de ejecución y registro. |
| RNF-DAT-001 | Pendiente de ejecución y registro. |
| RNF-DAT-002 | Pendiente de ejecución y registro. |
| RNF-HIS-001 | Pendiente de ejecución y registro. |
| RNF-SIN-001 | Pendiente de ejecución y registro. |
| RNF-OPS-001 | Pendiente de ejecución y registro. |
| RNF-OPS-002 | Pendiente de ejecución y registro. |
| RNF-OPS-003 | Pendiente de ejecución y registro. |
| RNF-MAN-001 | Pendiente de ejecución y registro. |
| RNF-VER-001 | Pendiente de ejecución y registro. |

Cada ejecución registrará: identificador de prueba, requisito, versión, fecha, entorno, configuración relevante, datos utilizados, actuación, resultado esperado, resultado observado, evidencia, responsable y límites. Las referencias deben identificar la evidencia real y evitar datos personales o secretos innecesarios.

Los estados de prueba no sustituyen el estado documental. Un resultado no ejecutado, fallido o no verificable no se presenta como conforme; una corrección requiere la comprobación pertinente antes de cerrar la incidencia.

## 5. Decisiones de calidad todavía no fijadas

| Aspecto | Información necesaria para poder evaluarlo |
|---|---|
| Rendimiento y carga | Recorridos representativos, volumen, concurrencia, entorno, método de medición y umbrales aceptables. No se ha fijado un tiempo máximo de respuesta. |
| Disponibilidad del servicio | Horario de uso, ventanas de mantenimiento, dependencias y nivel de servicio que se pretenda comprometer. No se declara un porcentaje garantizado. |
| Recuperación | Frecuencia y conservación de copias, responsabilidad, pérdida admisible y tiempo de recuperación que se necesite. La restauración se prueba sin inventar RPO/RTO. |
| Compatibilidad concreta | Versiones de servidor, cliente, navegadores y sistemas de los dispositivos utilizados. No se afirma compatibilidad universal con cualquier versión. |
| Trabajo sin conexión | Operaciones admitidas, datos locales, facultades, expiración de acceso, reintentos, conflictos y evidencia de sincronización. No se presume que toda actuación pueda realizarse desconectada. |
| Alcance de conformidad | Estándares o certificaciones que se decida exigir y sus criterios. La adaptación de pantalla no acredita por sí sola una conformidad de accesibilidad. |

Estas decisiones son límites explícitos de la especificación inicial. Mientras falten datos esenciales no se declara superado el criterio dependiente ni se rellena el vacío con un valor por defecto ficticio.

## 6. Fuentes responsables

- Anteproyecto revisado 2026–2027, descripción y arquitectura: Laravel/PHP, MySQL, cliente web, Android/Kotlin, componentes Java y sincronización prevista.
- [RF-000 — Requisitos funcionales](RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md).
- [DOM-002 — Reglas de negocio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md).
- [DOM-003 — Modelo conceptual](../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md).
- [DOM-004 — Catálogo funcional](../02-dominio/DOM-004-Catalogo-Funcional-Tipo-y-Elementos-Asociados.md).
- Decisiones del responsable sobre configuración central, acceso multidispositivo y piloto por Internet, y planificación de instalación, pruebas y recuperación.

Las guías de construcción y el seguimiento interno permanecen en el proyecto de trabajo. No constituyen evidencia de que estas condiciones estén implementadas o verificadas.
