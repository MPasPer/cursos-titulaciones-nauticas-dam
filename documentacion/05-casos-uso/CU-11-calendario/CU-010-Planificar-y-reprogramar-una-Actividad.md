# CU-010 — Planificar y reprogramar una actividad

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------- |
| **Documento** | Planificar y reprogramar una actividad |
| **Identificador** | `CU-010` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-18 |
| **Última revisión** | 2026-09-24 |
| **Descripción** | Permite al Gestor establecer, mantener o modificar la planificación temporal de una actividad, comprobando su viabilidad y conservando la evolución necesaria sin confundir previsión con realización efectiva. |
| **Documentos relacionados** | `CU-000`, `PRC-010`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `RF-000`, `PRC-004`, `PRC-006`, `PRC-011`, `PRC-012`, `PRC-014`, `PRC-017`, `DA-000`, `DS-000`, `NOM-001`, `NOM-002`, `NOM-004 — Implementación del modelo UML en Visual Paradigm`, `ARQ-000`, `Plantilla-Caso-de-Uso.md` |
| **Dependencias** | `PRC-010`, reglas y requisitos vigentes de calendario y planificación, autorización efectiva y contexto funcional de la actividad |
| **Palabras clave** | planificación, reprogramación, actividad, Gestor, EventoCalendario, Fecha, disponibilidad, recursos, lugar, Desplazamiento, histórico, trazabilidad |

---

## Índice

1. [Propósito](#1-propósito)
2. [Identificación funcional](#2-identificación-funcional)
3. [Alcance](#3-alcance)
4. [Actores](#4-actores)
5. [Disparador](#5-disparador)
6. [Precondiciones](#6-precondiciones)
7. [Flujo principal](#7-flujo-principal)
8. [Flujos alternativos](#8-flujos-alternativos)
9. [Excepciones](#9-excepciones)
10. [Postcondiciones](#10-postcondiciones)
11. [Reglas de negocio relacionadas](#11-reglas-de-negocio-relacionadas)
12. [Requisitos funcionales relacionados](#12-requisitos-funcionales-relacionados)
13. [Procesos relacionados](#13-procesos-relacionados)
14. [Auditoría](#14-auditoría)
15. [Notificaciones y comunicaciones](#15-notificaciones-y-comunicaciones)
16. [Conceptos del dominio implicados](#16-conceptos-del-dominio-implicados)
17. [Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
18. [Correspondencia UML canónica](#18-correspondencia-uml-canónica)
19. [Criterios de aceptación](#19-criterios-de-aceptación)
20. [Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)

---

## 1. Propósito

Permitir al `Gestor` establecer, mantener o modificar la organización temporal prevista de una actividad que necesite planificación, comprobando las condiciones necesarias para que la previsión resulte funcionalmente válida y conservando su evolución cuando se produzcan reprogramaciones.

El caso de uso debe permitir responder principalmente a:

**¿cuándo y bajo qué condiciones temporales está previsto desarrollar esta actividad?**

La planificación representa una previsión. No representa la realización efectiva de la actividad ni sustituye los procesos especializados responsables de prácticas, exámenes, recursos, Desplazamientos, comunicaciones u otros hechos relacionados.

La planificación inicial y la reprogramación forman parte del mismo objetivo funcional: gestionar la previsión temporal de una misma actividad y su evolución.

---

## 2. Identificación funcional

| Campo | Valor |
| ----------------------------- | ------- |
| **Grupo funcional** | `CU-11-calendario` |
| **Actor principal** | `Gestor` |
| **Actores secundarios** | Ninguno universalmente necesario |
| **Proceso principal** | `PRC-010 — Planificar y reprogramar una actividad` |
| **Requisitos relacionados** | `RF-CAL-001`, `RF-CAL-004`, `RF-CAL-005`, `RF-CAL-006`, `RF-AUD-001`; condicionados `RF-CAL-002`, `RF-CAL-003`, `RF-CAL-007` |
| **Reglas relacionadas** | `RN-CAL-005`, `RN-CAL-006`, `RN-CAL-007` y reglas temporales, de disponibilidad, trazabilidad y autorización aplicables |

El objetivo pertenece a `CU-11-calendario` porque su responsabilidad nuclear es la organización temporal de actividades y su evolución, con independencia del ámbito funcional de la actividad planificada.

---

## 3. Alcance

### 3.1. Incluye

`CU-010` incluye:

* identificar la actividad cuya organización temporal debe gestionarse;
* determinar si se trata de planificación inicial, revisión de una planificación existente o reprogramación;
* determinar el contexto temporal aplicable;
* identificar Fechas, duración y restricciones relevantes;
* considerar participantes, recursos, lugares, dependencias y Desplazamientos cuando afecten a la viabilidad temporal;
* comprobar disponibilidad y compatibilidad cuando resulte necesario;
* detectar conflictos conocidos;
* establecer una planificación inicial válida;
* mantener una planificación existente cuando siga siendo válida;
* reprogramar la misma actividad cuando cambien las condiciones;
* cancelar una planificación cuando corresponda sin eliminar la actividad ni su histórico;
* conservar la planificación anterior cuando posea significado funcional;
* identificar efectos sobre elementos dependientes;
* y conservar trazabilidad suficiente para interpretar la evolución temporal.

### 3.2. No incluye

`CU-010` no incluye por sí mismo:

* crear o preparar completamente un Acta;
* realizar una Practica;
* gestionar la participación individual en una convocatoria de Examen;
* producir Resultados;
* determinar la situación académica de un `AlumnoActa`;
* asignar funcionalmente recursos;
* gestionar completamente un Desplazamiento;
* acreditar requisitos;
* gestionar completamente las comunicaciones derivadas;
* gestionar obligaciones económicas o Pagos;
* emitir un Titulo;
* cerrar un Acta;
* ni sustituir otros procesos especializados.

### 3.3. Frontera funcional

Se aplicará el principio:

**planificar una actividad ≠ realizar la actividad.**

Además:

* actividad ≠ `EventoCalendario`;
* Fecha ≠ `EventoCalendario`;
* Fecha prevista ≠ Fecha efectiva;
* planificación confirmada ≠ actividad realizada;
* reprogramación ≠ nueva actividad;
* disponibilidad ≠ asignación;
* disponibilidad ≠ adecuación;
* Notificacion ≠ planificación;
* Recordatorio ≠ Fecha;
* y `Auditoria` ≠ histórico funcional.

Una reprogramación solo será tal cuando continúe tratándose de la misma actividad. Si el cambio representa un hecho funcional diferente, deberá gestionarse mediante el proceso correspondiente.

---

## 4. Actores

### 4.1. Actor principal — Gestor

`Gestor` es el actor principal.

Representa la función responsable de organizar y coordinar la planificación y reprogramación ordinarias de las actividades dentro del ámbito funcional autorizado.

El `Gestor`:

* identifica o selecciona la actividad;
* solicita establecer o revisar su planificación;
* aporta o determina la información organizativa que corresponda;
* valora las alternativas funcionalmente disponibles;
* decide la previsión que debe establecerse o modificarse cuando la decisión pertenezca a su ámbito;
* y confirma la actuación funcional correspondiente.

Su intervención no sustituye la autorización efectiva ni permite ignorar restricciones obligatorias.

### 4.2. Usuario

`Usuario` no se incorpora como segundo actor del caso únicamente porque el `Gestor` utilice una identidad de acceso para operar con el Sistema.

`Usuario` representa la identidad de acceso subyacente cuando corresponda; `Gestor` representa la función externa que persigue el objetivo de CU-010.

### 4.3. Instructor

`Instructor` no constituye actor secundario universal de CU-010.

Su disponibilidad o participación prevista puede condicionar la planificación. En contextos de Empresa donde un Instructor disponga de capacidad interactiva propia para operaciones especializadas, dicha intervención deberá justificarse en el caso de uso correspondiente.

La responsabilidad general de organizar y coordinar la planificación permanece en `Gestor`.

### 4.4. Alumno

`Alumno` puede resultar afectado por una planificación académica, pero no constituye actualmente actor interactivo de CU-010 por ese solo hecho.

Su participación, situación académica, Resultados y demás hechos propios deberán mantenerse diferenciados de la planificación.

### 4.5. Administrador del Sistema

`Administrador del Sistema` no es actor de la planificación ordinaria.

Su capacidad administrativa elevada no lo convierte en participante de CU-010 salvo que una actuación futura, sensible o de gobierno del Sistema justifique expresamente su intervención.

---

## 5. Disparador

El caso comienza cuando el `Gestor` necesita establecer, revisar o modificar la organización temporal de una actividad identificable.

El disparador podrá responder, entre otras causas, a:

* una actividad todavía no planificada;
* necesidad de establecer una nueva previsión;
* cambio de condiciones;
* conflicto temporal;
* cambio de disponibilidad;
* modificación de una dependencia;
* incidencia relacionada con recursos, lugar o Desplazamiento;
* imposibilidad de mantener la previsión anterior;
* cancelación de la planificación existente;
* o cualquier otra causa funcional válida que requiera revisar la organización temporal.

---

## 6. Precondiciones

Antes de comenzar deberá existir:

1. un `Gestor` actuando dentro de un contexto autorizado;
2. una actividad identificable;
3. un contexto funcional suficiente para interpretar la actividad;
4. necesidad real de establecer, revisar o modificar una previsión temporal;
5. posibilidad de determinar las condiciones temporales relevantes.

Cuando se trate de reprogramación deberá existir además una planificación anterior suficientemente identificable.

No constituye precondición que:

* todos los recursos estén ya asignados;
* todos los participantes estén materializados definitivamente;
* exista una comunicación previa;
* la actividad se haya iniciado;
* ni exista ya un `EventoCalendario`.

Estas circunstancias se comprobarán o utilizarán durante el recorrido cuando correspondan.

---

## 7. Flujo principal

El flujo principal representa el recorrido ordinario en el que el `Gestor` consigue establecer o actualizar una planificación temporal válida.

1. El `Gestor` solicita planificar o revisar la planificación de una actividad.
2. El Sistema identifica la actividad y recupera su contexto funcional relevante.
3. El Sistema determina si existe una planificación anterior relacionada.
4. El Sistema presenta la planificación existente cuando corresponda y la información temporal disponible.
5. El `Gestor` indica o confirma las condiciones temporales que deben considerarse.
6. El Sistema determina las Fechas funcionales, duración y restricciones aplicables según la información disponible.
7. El Sistema identifica, cuando corresponda, participantes, recursos, lugares, dependencias y Desplazamientos relevantes para evaluar la viabilidad temporal.
8. El Sistema comprueba la disponibilidad y compatibilidad conocidas durante el periodo completo necesario.
9. El Sistema identifica conflictos temporales, Fechas oficiales u otras restricciones que no puedan ser modificadas mediante planificación organizativa.
10. El Sistema presenta al `Gestor` la situación de planificación y las condiciones relevantes detectadas.
11. El `Gestor` determina la previsión temporal que desea establecer o mantener dentro de las alternativas válidas.
12. El Sistema comprueba que la previsión seleccionada resulta coherente con las restricciones y dependencias obligatorias conocidas.
13. Si no existía planificación, el Sistema establece la planificación inicial.
14. Si existía una planificación que debe modificarse y continúa tratándose de la misma actividad, el Sistema conserva el contexto histórico necesario y establece la nueva planificación.
15. El Sistema conserva las Fechas funcionales y relaciones necesarias sin transformar la previsión en realización efectiva.
16. El Sistema identifica los elementos dependientes que deben revisarse como consecuencia de la planificación o reprogramación.
17. El Sistema conserva la trazabilidad necesaria entre actividad, planificación anterior cuando exista, planificación aplicable y efectos relevantes.
18. El Sistema informa al `Gestor` del Resultado de la planificación.

---

## 8. Flujos alternativos

### A1. Mantener la planificación existente

Se origina después de revisar la planificación existente.

1. El Sistema determina que la planificación actual continúa siendo viable.
2. El `Gestor` decide mantenerla.
3. El Sistema no crea una reprogramación innecesaria.
4. Se conserva la planificación existente como previsión aplicable.
5. El caso finaliza informando que no se han requerido cambios.

### A2. Planificación sin EventoCalendario

Se origina cuando existe necesidad temporal pero no necesidad real de coordinación operativa mediante `EventoCalendario`.

1. El Sistema determina que las Fechas funcionales correspondientes son suficientes.
2. No se crea un `EventoCalendario` únicamente por existir una Fecha.
3. Se conserva la información temporal mediante los conceptos funcionales aplicables.
4. El caso continúa hasta consolidar el Resultado.

### A3. Planificación específica o individual

Se origina cuando la previsión corresponde a un contexto específico y puede diferir de la planificación general.

1. El Sistema identifica el ámbito específico.
2. Comprueba que la variación está permitida.
3. El `Gestor` establece la previsión correspondiente.
4. El Sistema conserva la planificación específica sin modificar automáticamente la general ni la de otros participantes.

### A4. Reprogramación

Se origina cuando existe una planificación anterior que debe modificarse.

1. El Sistema identifica la planificación anterior.
2. Comprueba que continúa tratándose de la misma actividad.
3. Conserva la información anterior con relevancia histórica.
4. Reevalúa Fechas, duración, disponibilidad, compatibilidad, dependencias, participantes, recursos, lugares y demás condiciones afectadas.
5. El `Gestor` determina la nueva previsión entre las alternativas válidas.
6. El Sistema consolida la nueva planificación.
7. Identifica los elementos dependientes que requieren revisión.
8. El caso retorna al cierre del flujo principal.

### A5. Cancelar la planificación

Se origina cuando la previsión existente deja de ser válida y no procede mantenerla.

1. El `Gestor` determina que la planificación debe cancelarse dentro de su ámbito funcional.
2. El Sistema conserva la planificación anterior y su significado histórico.
3. Registra la cancelación como hecho temporal cuando corresponda.
4. No elimina automáticamente la actividad.
5. No modifica hechos efectivos ya producidos.
6. El caso finaliza con Resultado de planificación cancelada.

### A6. Información o condición pendiente

Se origina cuando todavía no puede determinarse una previsión válida.

1. El Sistema identifica la información, disponibilidad, dependencia o condición pendiente.
2. No consolida una planificación incompatible o insuficientemente determinada.
3. Conserva, cuando corresponda, la situación necesaria para continuar posteriormente.
4. Informa al `Gestor`.
5. El caso finaliza sin planificación válida o queda pendiente de actuación posterior según el contexto.

### A7. Cambio que representa otra actividad

Se origina durante una pretendida reprogramación.

1. El Sistema o el `Gestor` determina que el cambio ya no corresponde a la misma actividad.
2. No se registra como reprogramación.
3. Se conserva la planificación e histórico de la actividad original.
4. La nueva necesidad se deriva al proceso responsable de crear o gestionar el nuevo hecho funcional.
5. CU-010 finaliza sin utilizar la reprogramación para ocultar una actividad diferente.

### A8. Efectos sobre elementos dependientes

Se origina cuando una planificación o reprogramación afecta a recursos, lugares, Desplazamientos, Recordatorios, Notificaciones u otras actividades.

1. El Sistema identifica los elementos potencialmente afectados.
2. Determina qué revisiones resultan necesarias.
3. No modifica automáticamente el hecho especializado.
4. Conserva la relación necesaria para que el proceso responsable pueda actuar.
5. CU-010 continúa o finaliza con la planificación temporal correspondiente.

---

## 9. Excepciones

### E1. Actividad inexistente o no identificable

No se establece planificación cuando no puede determinarse el hecho funcional que la origina.

### E2. Planificación anterior no identificable

No se registra una reprogramación cuando no puede determinarse suficientemente qué planificación está siendo modificada.

### E3. Fecha sin significado funcional

No se consolida una Fecha cuya función dentro del contexto no pueda interpretarse.

### E4. Conflicto temporal no resoluble

No se consolida una planificación mientras exista una incompatibilidad obligatoria que impida desarrollar correctamente la actividad.

### E5. Recurso, participante o lugar indisponible

No se considera viable la previsión cuando un elemento indispensable no se encuentra disponible durante el periodo completo necesario.

### E6. Elemento disponible pero incompatible

La mera disponibilidad no permite consolidar la previsión cuando el elemento no resulta adecuado para la actividad.

### E7. Duración insuficiente

No se consolida una previsión que omita tiempos necesarios de preparación, utilización, Desplazamiento, regreso u otras operaciones obligatorias.

### E8. Fecha oficial incompatible con la reprogramación

Una reprogramación organizativa no modifica automáticamente una Fecha oficial. La actuación deberá remitirse al proceso responsable del hecho oficial cuando corresponda.

### E9. Hecho efectivo ya consolidado

Una reprogramación no modifica retroactivamente realizaciones, participaciones, Resultados, Fechas efectivas, asignaciones consumadas ni otros hechos históricos.

### E10. Autorización insuficiente

Cuando el contexto de seguridad no permita la actuación solicitada, el Sistema no deberá aplicar la planificación o reprogramación protegida.

---

## 10. Postcondiciones

### 10.1. En caso de planificación inicial válida

Queda establecida una previsión temporal interpretable y relacionada con la actividad correspondiente.

### 10.2. En caso de reprogramación válida

Queda establecida una nueva previsión para la misma actividad y se conserva información suficiente para interpretar la planificación anterior y su evolución.

### 10.3. En caso de mantenimiento

La planificación existente continúa siendo la previsión aplicable y no se crea una reprogramación artificial.

### 10.4. En caso de cancelación

La planificación queda cancelada sin eliminar automáticamente la actividad ni reescribir hechos históricos.

### 10.5. En caso de imposibilidad o información pendiente

No queda consolidada una previsión inválida. Se preserva la información necesaria para interpretar el intento y continuar posteriormente cuando corresponda.

### 10.6. Invariantes

En todos los recorridos:

* la actividad conserva su identidad;
* previsión y realización efectiva permanecen diferenciadas;
* una reprogramación no representa una actividad diferente;
* los hechos históricos no se reescriben retroactivamente;
* y la trazabilidad funcional no depende exclusivamente de `Auditoria`.

---

## 11. Reglas de negocio relacionadas

### 11.1. Reglas directas estructurales

Conforme a `PRC-010`, CU-010 mantiene trazabilidad directa estructural con:

* `RN-CAL-005 — Planificación mediante EventoCalendario`;
* `RN-CAL-006 — Reprogramación sin pérdida histórica`;
* `RN-CAL-007 — Efectos de la reprogramación`;
* `RN-CAL-001 — Conservación de Fechas funcionales`;
* `RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica`;
* `RN-CAL-009 — Representación funcional mediante Fecha`;
* `RN-CAL-010 — Clasificación de Fecha`;
* `RN-CAL-011 — Multiplicidad histórica de Fecha`;
* `RN-CAL-012 — Conservación del histórico temporal`;
* `RN-CAL-014 — Precisión temporal`;
* `RN-CAL-015 — Fecha funcional frente a marca temporal técnica`;
* `RN-AUD-001 — Conservación del histórico funcional`;
* y `RN-AUD-002 — Histórico funcional independiente de Auditoria`.

Dentro de este conjunto, `RN-CAL-005`, `RN-CAL-006` y `RN-CAL-007` expresan el núcleo específico de planificación y reprogramación. Las restantes reglas estructurales garantizan la representación temporal, clasificación, precisión, multiplicidad e histórico necesarios para que dicho núcleo conserve significado funcional.

### 11.2. Reglas directas condicionadas

Se aplicarán cuando se produzca su supuesto funcional:

* `RN-CAL-003 — Fechas oficiales`;
* `RN-CAL-004 — Fechas individuales`;
* `RN-CAL-008 — Planificación individual`;
* y `RN-CAL-013 — Estado de Fecha`.

Su carácter condicionado no las convierte en reglas contextuales externas: forman parte de la trazabilidad directa de CU-010 cuando el recorrido concreto requiere tratar Fechas oficiales, variaciones individuales o determinar qué Fecha resulta aplicable.

### 11.3. Reglas contextuales

Podrán resultar aplicables, entre otras, reglas vigentes de recursos, lugares, Desplazamiento, comunicaciones, Configuracion y seguridad, especialmente cuando la planificación necesite consultar disponibilidad, compatibilidad, restricciones o efectos derivados.

Entre las expresamente relacionadas por `PRC-010` se encuentran `RN-REC-001` a `RN-REC-005` cuando corresponda, `RN-CEN-005`, `RN-REC-009`, `RN-NOT-001`, `RN-NOT-004`, `RN-NOT-006`, `RN-CFG-002` y `RN-SEG-001`.

CU-010 utilizará dichas reglas únicamente dentro de su frontera temporal: consultar la información necesaria, comprobar viabilidad, detectar impactos y provocar las revisiones correspondientes no transfiere a CU-010 la responsabilidad funcional de los procesos especializados.

### 11.4. Síntesis

La trazabilidad directa de CU-010 comprende **17 reglas de negocio directas**: **13 estructurales** y **4 condicionadas**.

Se mantiene el principio:

**planificar y reprogramar significa gestionar la previsión temporal y conservar su evolución, revisando las dependencias afectadas sin sustituir los hechos funcionales ni los procesos responsables de dichas dependencias.**

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisitos directos estructurales

* `RF-CAL-004 — Planificar actividades mediante EventoCalendario`;
* `RF-CAL-005 — Reprogramar una actividad conservando su contexto`;
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`;
* `RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas`;
* `RF-AUD-001`, como garantía transversal de conservación del significado histórico independientemente de Auditoria.

### 12.2. Requisitos directos condicionados

* `RF-CAL-002`, cuando deban determinarse Fechas aplicables a un Acta;
* `RF-CAL-003`, cuando exista una excepción temporal individual;
* `RF-CAL-007`, cuando deba determinarse la vigencia o situación temporal aplicable conforme a su definición vigente.

### 12.3. Requisitos contextuales

Podrán resultar aplicables requisitos de:

* autorización efectiva;
* recursos;
* Desplazamientos;
* comunicaciones;
* Normativa;
* Configuracion;
* prácticas;
* exámenes;
* y demás ámbitos relacionados.

Su presencia en la trazabilidad no transfiere a CU-010 la responsabilidad funcional de dichos ámbitos.

---

## 13. Procesos relacionados

### 13.1. PRC-010 — Planificar y reprogramar una actividad

Es el proceso principal y fuente funcional responsable de CU-010.

### 13.2. PRC-002 — Crear y preparar un Acta

Puede producir previsiones y necesidades posteriores de planificación. CU-010 no sustituye la decisión de crear y preparar el Acta.

### 13.3. PRC-004 — Gestionar la realización de una Practica

CU-010 puede organizar temporalmente una Practica. Su realización efectiva permanece en PRC-004.

### 13.4. PRC-006 — Gestionar la participación en una convocatoria de Examen

CU-010 puede intervenir en organización temporal relacionada con Examen, sin sustituir convocatoria oficial, participación individual ni Resultado.

### 13.5. PRC-011 — Gestionar la asignación de recursos

CU-010 utiliza disponibilidad y compatibilidad para evaluar viabilidad temporal. La asignación funcional permanece en PRC-011.

### 13.6. PRC-012 — Gestionar un Desplazamiento

CU-010 considera tiempos y efectos del Desplazamiento cuando condicionan la planificación. La gestión del Desplazamiento permanece en PRC-012.

### 13.7. PRC-014 — Gestionar una comunicación

Una planificación o reprogramación puede originar una necesidad de comunicación. Su gestión completa permanece en PRC-014.

### 13.8. PRC-017 — Cerrar un Acta

El cierre puede utilizar el histórico temporal conservado. CU-010 no cierra el Acta.

---

## 14. Auditoría

Las actuaciones relevantes de planificación, mantenimiento, reprogramación o cancelación podrán quedar auditadas conforme a las reglas transversales vigentes.

La `Auditoria` no sustituye el histórico funcional.

Deberá poder interpretarse funcionalmente, cuando resulte necesario:

* qué actividad fue planificada;
* qué previsión existía;
* qué modificación se produjo;
* qué planificación quedó posteriormente aplicable;
* qué motivo o contexto justificó el cambio cuando sea relevante;
* y qué elementos dependientes resultaron afectados.

La información necesaria para reconstruir esa evolución deberá conservarse en el dominio funcional aunque también exista registro técnico de Auditoria.

---

## 15. Notificaciones y comunicaciones

CU-010 puede originar la necesidad de comunicar:

* una planificación inicial;
* una confirmación;
* una reprogramación;
* un cambio de Fecha;
* una cancelación;
* o cualquier modificación relevante para participantes o responsables.

CU-010 deberá identificar el hecho funcional que origina la necesidad de comunicación.

La selección de destinatarios, generación, envío, recepción, reintentos, conservación y demás gestión de la comunicación pertenecen a `PRC-014` cuando corresponda.

Una Notificacion no sustituye la planificación que la originó.

---

## 16. Conceptos del dominio implicados

Los conceptos especialmente relevantes son:

* actividad, como noción funcional planificable;
* `EventoCalendario`;
* `Fecha`;
* `Tipo`, para clasificación temporal;
* `Gestor`, como función actora;
* `Usuario`, como identidad de acceso cuando corresponda;
* Empresa;
* Configuracion;
* Persona;
* Alumno;
* Instructor;
* `AlumnoActa`;
* `ActaPractica`;
* Examen;
* `TituloConvocatoriaExamen`;
* Recurso;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* `LugarPractica`;
* `LugarExamen`;
* Desplazamiento;
* Recordatorio;
* Notificacion;
* Estado;
* Normativa;
* Resultado;
* y `Auditoria`.

Su aparición en CU-010 no implica automáticamente clase UML, tabla, servicio, componente, participante de Sequence Diagram ni actor.

---

## 17. Relaciones con otros casos de uso

### 17.1. Criterio general

La relación funcional de CU-010 con otros objetivos no implica por sí misma `<<include>>` ni `<<extend>>`.

La planificación es transversal y puede ser requerida por múltiples procesos sin que ello obligue a convertir cada dependencia en una relación UML entre casos de uso.

### 17.2. Casos consolidados actualmente relacionados

| Caso de uso | Relación funcional | Relación UML candidata | Estado de decisión |
| --- | --- | --- | --- |
| `CU-009 — Crear y preparar un Acta` | CU-009 puede producir previsiones y necesidades que posteriormente deban planificarse formalmente | Ninguna obligatoria | No se justifica actualmente `include` ni `extend` |
| `CU-008 — Incorporar un Alumno a un Acta` | Una planificación individual puede afectar posteriormente al contexto de `AlumnoActa` | Ninguna obligatoria | No se justifica actualmente |
| `CU-007 — Cambiar de titulación` | Un cambio académico puede provocar revisión temporal posterior | Ninguna obligatoria | No se justifica actualmente |
| `CU-006 — Trasladar un Alumno entre Actas` | Un traslado puede provocar revisión de planificaciones aplicables | Ninguna obligatoria | No se justifica actualmente |

Los futuros casos de prácticas, exámenes, recursos, Desplazamientos o comunicaciones deberán evaluarse cuando existan; no se anticiparán relaciones UML todavía inexistentes.

---

## 18. Correspondencia UML canónica

### 18.0. Criterio de separación canónico–implementación

Esta sección conserva las decisiones UML propias de este caso de uso: elemento `Use Case`, actores, asociaciones, relaciones, `Documentation` canónica y evaluación de diagramas derivados. La materialización de estos elementos se rige por `NOM-004 — Implementación del modelo UML en Visual Paradigm` y por `CU-010-Implementacion-Visual-Paradigm.md`; este documento conserva únicamente su significado y decisiones UML canónicas.

Las referencias a Visual Paradigm, XMI o imágenes que documenten una revisión ya realizada se consideran evidencia de materialización y no una fuente funcional independiente.

### 18.1. Use Case

Deberá crearse o reutilizarse un elemento UML `Use Case` denominado:

**`Planificar y reprogramar una actividad`**

La Documentation funcional del elemento deberá resumir el objetivo sin introducir diseño técnico:

**Documentation exacta:**

Permite al Gestor establecer, mantener o modificar la organización temporal prevista de una actividad, comprobando las condiciones necesarias para que la planificación resulte funcionalmente válida y conservando su evolución cuando se produzcan reprogramaciones, sin confundir la previsión con la realización efectiva ni sustituir los procesos especializados relacionados.

### 18.2. Actor

El actor UML principal será el Actor reutilizable:

**`Gestor`**

**Documentation exacta:**

`Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.`

Esta Documentation procede del criterio transversal de `CU-000` y no deberá redefinirse específicamente para CU-010.

No deberá crearse un nuevo Actor por CU-010.

La asociación principal será:

`Gestor` — `Planificar y reprogramar una actividad`

**Documentation exacta de la asociación:**

`El Gestor inicia y participa en el objetivo funcional de establecer, mantener o modificar la planificación temporal prevista de una actividad dentro de las condiciones aplicables.`

No se añadirá `Usuario` como segundo actor por el mero hecho de que el Gestor utilice una identidad de acceso.

### 18.3. Grupo y vistas

CU-010 pertenece documentalmente a:

`CU-11-calendario`

La ubicación del Use Case en una vista UML de calendario no modifica su identidad ni impide reutilizar el mismo elemento en vistas relacionadas con prácticas, exámenes, recursos o logística cuando aporte valor.

### 18.4. Relaciones UML

No se confirma actualmente ninguna relación `<<include>>` ni `<<extend>>` con CU-001–CU-009.

Las dependencias funcionales con procesos especializados deberán mantenerse mediante trazabilidad hasta que existan casos de uso concretos cuya relación UML pueda evaluarse.

### 18.5. Evaluación formal de Activity Diagram

La necesidad de Activity Diagram ha sido evaluada expresamente conforme a `DA-000`.

CU-010 presenta un comportamiento cuyo significado depende de visualizar conjuntamente:

* planificación inicial, revisión y reprogramación;
* mantenimiento de una planificación válida sin generar una modificación artificial;
* cancelación de la planificación diferenciada de la cancelación de la actividad;
* información suficiente o insuficiente para continuar;
* comprobación de restricciones temporales;
* disponibilidad y compatibilidad;
* conflictos conocidos;
* dependencias con otros elementos;
* diferenciación entre planificación general y específica;
* protección de Fechas oficiales y hechos efectivos;
* comprobación de que una modificación continúa correspondiendo a la misma actividad;
* convergencia de recorridos después de comprobaciones distintas;
* conservación de la planificación anterior cuando posee significado histórico;
* identificación de elementos dependientes afectados;
* y varios Resultados funcionales cuyo significado depende del recorrido seguido.

La representación gráfica aporta claridad adicional respecto de la especificación textual porque permite observar las decisiones, convergencias, interrupciones y terminaciones sin convertir cada paso textual en un elemento UML.

Por tanto:

**necesidad de Activity Diagram = justificada.**

El siguiente identificador libre de la familia, después de `DA-008`, es:

**`DA-009 — Planificar y reprogramar una actividad`.**

El diagrama deberá mantenerse en nivel:

**funcional o conceptual.**

Su fuente funcional principal será `CU-010`, con `PRC-010`, RF, RN y dominio vigentes como fuentes complementarias.

La creación de `DA-009` no implica todavía necesidad de Sequence Diagram.

**CU existente ≠ DA automático.**

**DA existente ≠ DS automático.**

### 18.6. Evaluación inicial de Sequence Diagram

CU-010 implica interacción entre el `Gestor` y múltiples responsabilidades conceptuales potenciales relacionadas con planificación, disponibilidad, calendario, recursos, Desplazamientos y trazabilidad.

Sin embargo, la necesidad de Sequence Diagram deberá evaluarse independientemente conforme a `DS-000`, una vez estabilizado CU-010 y, si procede, después del Activity Diagram.

No se reserva todavía identificador `DS`.

### 18.7. No anticipar implementación

CU-010 no determina:

* controladores;
* servicios;
* repositorios;
* endpoints;
* pantallas;
* tablas;
* claves foráneas;
* métodos;
* clases de implementación;
* ni arquitectura técnica.

`EventoCalendario`, `Fecha` y los demás conceptos se utilizan en su significado funcional vigente.

---

## 19. Criterios de aceptación

CU-010 se considerará funcionalmente satisfecho cuando pueda comprobarse que:

1. el `Gestor` puede iniciar la planificación de una actividad identificable;
2. el Sistema diferencia planificación inicial, mantenimiento, reprogramación y cancelación;
3. una Fecha aislada no obliga a crear `EventoCalendario`;
4. la planificación conserva relación con la actividad que la origina;
5. las Fechas funcionales mantienen significado interpretable;
6. la previsión se mantiene diferenciada de la realización efectiva;
7. se consideran las restricciones temporales aplicables;
8. se puede comprobar disponibilidad durante el periodo completo necesario;
9. disponibilidad y compatibilidad permanecen diferenciadas;
10. pueden detectarse conflictos temporales conocidos;
11. se consideran dependencias relevantes;
12. una Fecha oficial no se modifica automáticamente mediante reprogramación organizativa;
13. una planificación específica no modifica automáticamente la general;
14. una reprogramación solo se utiliza cuando continúa tratándose de la misma actividad;
15. la planificación anterior se conserva cuando posee significado histórico;
16. una reprogramación no modifica hechos efectivos consolidados;
17. los elementos dependientes afectados pueden identificarse para revisión;
18. dichos elementos no se modifican automáticamente fuera de la responsabilidad de CU-010;
19. una planificación existente puede mantenerse sin generar una reprogramación artificial;
20. una planificación puede cancelarse sin eliminar automáticamente la actividad;
21. una imposibilidad temporal no se interpreta automáticamente como cancelación definitiva de la actividad;
22. el Resultado informa al `Gestor` de la situación obtenida;
23. la trazabilidad funcional no depende exclusivamente de `Auditoria`;
24. el caso no absorbe responsabilidades de prácticas, exámenes, recursos, Desplazamientos o comunicaciones;
25. la actuación permanece sometida a autorización efectiva;
26. `Gestor` permanece diferenciado de `Usuario`, `Instructor`, `Alumno` y `Administrador del Sistema`;
27. no se introducen decisiones técnicas prematuras;
28. y el comportamiento permanece trazable con `PRC-010`, RF y RN vigentes.

---

## 20. Cuestiones abiertas y estado funcional

### 20.1. Estado actual

`CU-010 — Planificar y reprogramar una actividad` se encuentra en:

**Versión 1.0 — Consolidado.**

La revisión funcional, los 48 criterios de `CU-000`, las evaluaciones independientes de diagramas derivados y la revisión transversal final de la unidad `CU-010 ↔ DA-009 ↔ DS-009` han concluido satisfactoriamente.

### 20.2. Decisiones ya establecidas

Se consideran establecidas:

* actor principal = `Gestor`;
* `Usuario` no se añade como actor secundario por la mera identidad de acceso;
* `Instructor` no es actor universal de planificación;
* `Alumno` no es actor interactivo por defecto;
* `Administrador del Sistema` no interviene en planificación ordinaria;
* planificación inicial y reprogramación pertenecen al mismo objetivo funcional;
* planificación ≠ realización;
* disponibilidad ≠ asignación;
* reprogramación ≠ nueva actividad;
* histórico funcional ≠ `Auditoria`;
* y grupo funcional = `CU-11-calendario`.

### 20.3. Revisión funcional completada

La revisión funcional por bloques de `CU-010` ha sido completada sobre §§1–20.

#### 20.3.1. Revisión de §§1–10

Se han contrastado propósito, identificación funcional, alcance, actores, disparador, precondiciones, flujo principal, alternativas, excepciones y postcondiciones con `PRC-010` y las fuentes activas relacionadas.

La revisión confirma:

* propósito autónomo y reconocible centrado en la organización temporal de una actividad;
* pertenencia correcta a `CU-11-calendario`;
* `Gestor` como actor principal ordinario y ausencia de actor secundario universal;
* diferenciación entre `Gestor`, `Usuario`, `Instructor`, `Alumno` y `Administrador del Sistema`;
* separación entre planificación y realización efectiva;
* separación entre disponibilidad y asignación;
* separación entre actividad y `EventoCalendario`;
* tratamiento coherente de planificación inicial, mantenimiento, reprogramación, cancelación, planificación específica, información pendiente y cambio que representa otra actividad;
* protección frente a modificación organizativa de Fechas oficiales;
* protección de hechos efectivos e histórico funcional;
* y postcondiciones coherentes con los Resultados admitidos por `PRC-010`.

No se identificó contradicción que requiriera modificar §§1–10.

**CU-010 §§1–10 = revisión funcional completada sin correcciones pendientes.**

#### 20.3.2. Revisión de §§11–16

La revisión conjunta contra `PRC-010`, `DOM-002`, `RF-000` y las fuentes activas relacionadas requirió corregir §11 para explicitar la clasificación completa de las **17 reglas directas** determinada por `PRC-010`: **13 estructurales** y **4 condicionadas**.

Se confirma además:

* §12 conserva los **8 requisitos funcionales directos** de `PRC-010`: 5 estructurales y 3 condicionados;
* los requisitos contextuales no transfieren a CU-010 responsabilidades de recursos, lugares, Desplazamientos, comunicaciones, Normativa, Configuracion, prácticas o exámenes;
* §13 mantiene `PRC-010` como proceso principal y las fronteras con `PRC-002`, `PRC-004`, `PRC-006`, `PRC-011`, `PRC-012`, `PRC-014` y `PRC-017`;
* §14 diferencia histórico funcional y `Auditoria`;
* §15 identifica la necesidad comunicativa derivada sin absorber `PRC-014`;
* §16 utiliza los conceptos del dominio sin convertirlos automáticamente en clases, tablas, actores o participantes UML;
* y no se introducen decisiones de implementación.

**CU-010 §§11–16 = revisión funcional completada, con corrección de trazabilidad de RN incorporada.**

#### 20.3.3. Revisión de §§17–20

La revisión conjunta de relaciones con otros casos, representación UML, criterios de aceptación y cierre funcional confirma:

* las relaciones funcionales con `CU-006` a `CU-009` no justifican actualmente `<<include>>` ni `<<extend>>`;
* la transversalidad de la planificación no obliga a crear relaciones UML artificiales;
* el Use Case UML se denomina `Planificar y reprogramar una actividad`;
* se reutiliza el Actor UML canónico `Gestor`;
* la asociación principal es `Gestor` — `Planificar y reprogramar una actividad`;
* no se añade `Usuario` como actor secundario por la mera identidad de acceso;
* la pertenencia documental a `CU-11-calendario` no limita la reutilización del mismo Use Case en vistas UML relacionadas;
* no se confirma actualmente ninguna relación UML obligatoria con CU-001–CU-009;
* los 28 criterios de aceptación cubren los Resultados, fronteras e invariantes funcionales documentados;
* no permanece cuestión funcional abierta que impida comprender el comportamiento de CU-010;
* y la evaluación de diagramas derivados continúa siendo independiente de la mera existencia del caso.

**CU-010 §§17–20 = revisión funcional completada sin correcciones funcionales pendientes.**

Por tanto:

**CU-010 §§1–20 = revisión funcional por bloques completada.**

### 20.4. Diagramas derivados

Existe indicio fuerte de utilidad de Activity Diagram, pero:

**CU existente ≠ DA automático.**

La evaluación formal se realizará conforme a `DA-000` después de estabilizar CU-010.

La necesidad de Sequence Diagram se evaluará de manera independiente:

**DA existente ≠ DS automático.**

No se reservan todavía `DA-009` ni `DS-009`.

### 20.5. Revisión formal conforme a CU-000 — criterios 1–24

Se ha aplicado la primera mitad de la lista completa de calidad de `CU-000`:

1. objetivo funcional reconocible = **satisfecho**;
2. actor externo justificable = **satisfecho**;
3. actor principal correctamente identificado = **satisfecho**;
4. actores secundarios solo con participación externa real = **satisfecho**;
5. actores no confundidos con clases, servicios, componentes o permisos = **satisfecho**;
6. `Usuario`, funciones del dominio, Roles y Permisos diferenciados = **satisfecho**;
7. ausencia de duplicados funcionales con otra denominación = **satisfecho**;
8. granularidad sin convertir pasos triviales en casos independientes = **satisfecho**;
9. granularidad sin agrupar objetivos independientes en un macrocaso = **satisfecho**;
10. alcance suficientemente delimitado = **satisfecho**;
11. disparador coherente con el comienzo del comportamiento = **satisfecho**;
12. precondiciones diferenciadas de pasos del flujo = **satisfecho**;
13. flujo principal representativo del recorrido ordinario = **satisfecho**;
14. flujos alternativos funcionalmente válidos = **satisfecho**;
15. excepciones diferenciadas de alternativas = **satisfecho**;
16. postcondiciones coherentes con los Resultados = **satisfecho**;
17. Resultados comprensibles a partir de los recorridos = **satisfecho**;
18. reglas de negocio referenciadas desde su fuente responsable = **satisfecho**;
19. requisitos relacionados clasificados conforme a su relación real = **satisfecho**;
20. procesos relacionados no confundidos con el propio caso = **satisfecho**;
21. conceptos del dominio conservan significado canónico = **satisfecho**;
22. `Auditoria` no se convierte en actor ni sustituye al histórico funcional = **satisfecho**;
23. comunicaciones documentadas cuando resultan relevantes = **satisfecho**;
24. trazabilidad suficiente para comprender por qué existe el caso = **satisfecho**.

Resultado parcial:

**criterios 1–24 = 24/24 satisfechos.**

**correcciones pendientes derivadas de este bloque = 0.**

### 20.6. Revisión formal conforme a CU-000 — criterios 25–48

Se ha aplicado la segunda mitad de la lista completa de calidad de `CU-000`:

25. trazabilidad sin duplicación íntegra de otras fuentes = **satisfecho**;
26. relaciones funcionales diferenciadas de relaciones UML = **satisfecho**;
27. toda relación `<<include>>` dispone de justificación suficiente = **satisfecho**, sin relaciones `include` confirmadas actualmente;
28. toda relación `<<extend>>` dispone de justificación suficiente = **satisfecho**, sin relaciones `extend` confirmadas actualmente;
29. secuencia temporal entre casos no convertida automáticamente en relación UML = **satisfecho**;
30. ausencia de relaciones añadidas solo para conectar visualmente elementos = **satisfecho**;
31. independencia de frameworks, base de datos, endpoints, controladores y clases técnicas = **satisfecho**;
32. documentación anterior utilizada únicamente como apoyo y contraste = **satisfecho**;
33. ningún identificador, actor, relación o comportamiento histórico incorporado automáticamente = **satisfecho**;
34. comprensión autónoma del caso sin consultar documentación anterior = **satisfecho**;
35. posible necesidad de Use Case Diagram evaluada = **satisfecho**;
36. posible necesidad de Activity Diagram evaluada conforme al marco vigente = **satisfecho**;
37. posible necesidad de Sequence Diagram evaluada de forma independiente = **satisfecho**;
38. ausencia de DA o DS admitida cuando no aporten valor suficiente = **satisfecho**;
39. ausencia de transformación automática de elementos textuales en UML = **satisfecho**;
40. reutilización del Actor UML consolidado `Gestor` = **satisfecho**;
41. reutilización futura del mismo Use Case UML en diferentes vistas sin duplicación conceptual = **satisfecho**;
42. Documentation UML correspondiente al documento funcional responsable = **satisfecho**;
43. criterio de revisión de derivados únicamente ante impacto real = **satisfecho**;
44. índice general coherente con los casos consolidados = **satisfecho**; `CU-010` se incorpora al índice general como parte de esta consolidación;
45. estado y versión documental coherentes con `NOM-001` = **satisfecho**; el cierre establece Versión 1.0 — Consolidado;
46. terminología coherente con dominio y nomenclatura vigentes = **satisfecho**;
47. ausencia de cuestiones abiertas que impidan comprender el comportamiento = **satisfecho**;
48. evolución posterior posible conservando identidad, trazabilidad y responsabilidad documental = **satisfecho**.

Resultado de la revisión formal:

**criterios 1–48 = 48/48 satisfechos.**

**criterios que requieren corrección = 0.**

**criterios no aplicables = 0.**

### 20.7. Revisión previa al estado En revisión

Se ha comprobado de forma completa:

* cabecera documental y fecha de última revisión;
* propósito, identidad, alcance y actor;
* disparador, precondiciones, flujo principal, alternativas, excepciones y postcondiciones;
* Resultados funcionales;
* reglas de negocio y requisitos funcionales;
* procesos relacionados y fronteras;
* Auditoria y comunicaciones;
* conceptos del dominio;
* relaciones con otros casos de uso;
* representación UML y Documentation exacta;
* criterios de aceptación;
* coherencia con `PRC-010`, `DOM-000` a `DOM-003` y `RF-000`;
* independencia de implementación;
* los 48 criterios de calidad de `CU-000`;
* y ausencia de cuestiones funcionales bloqueantes.

La revisión previa resulta satisfactoria.

Por tanto:

**CU-010 = Versión 0.1 — En revisión.**

### 20.8. Diagramas derivados completados

La evaluación independiente conforme a `DA-000` justificó:

**`DA-009 — Planificar y reprogramar una actividad`.**

Estado final:

**Versión 1.0 — Consolidado.**

La evaluación independiente posterior conforme a `DS-000` justificó:

**`DS-009 — Planificar y reprogramar una actividad`.**

Estado final:

**Versión 1.0 — Consolidado.**

Se mantiene expresamente:

**CU existente ≠ DA automático.**

**DA existente ≠ DS automático.**

Los dos diagramas son perspectivas complementarias de `CU-010` y no transformaciones mecánicas de su especificación textual.

### 20.9. Revisión transversal final

La unidad funcional:

`CU-010 ↔ DA-009 ↔ DS-009`

ha sido revisada conjuntamente contra `PRC-010`, `DOM-000`–`DOM-003`, `RF-000`, las RN aplicables, `NOM-001`, `NOM-002`, `ARQ-000`, `CU-000`, `DA-000`, `DS-000` y las fuentes normativas u oficiales que puedan condicionar una planificación concreta.

La revisión confirma:

* `CU-010` continúa definiendo el objetivo funcional, alcance, actor, recorridos y Resultados;
* `DA-009` representa decisiones, recorridos, convergencias y terminaciones sin alterar el significado del caso;
* `DS-009` representa colaboración temporal y delimitación dinámica de responsabilidades sin introducir comportamiento funcional nuevo;
* planificación, realización efectiva y cancelación de la actividad permanecen diferenciadas;
* `Fecha` y `EventoCalendario` permanecen diferenciados;
* reprogramar la misma actividad no equivale a crear otra;
* disponibilidad y compatibilidad no equivalen a asignación;
* Fechas oficiales y hechos efectivos no pueden ser reinterpretados por una decisión organizativa;
* las dependencias se identifican para tratamiento por sus procesos responsables sin modificarlas automáticamente;
* histórico funcional y `Auditoria` permanecen diferenciados;
* `Gestor` continúa como actor principal ordinario sin adquirir autorización universal;
* los RF y RN vigentes proporcionan cobertura suficiente;
* no se ha detectado necesidad de crear o modificar RF, RN o conceptos de dominio por efecto de los diagramas;
* y no existe contradicción funcional conocida entre las tres perspectivas.

Por tanto:

**DA-009 → CU-010 = sin corrección funcional pendiente.**

**DS-009 → CU-010 = sin corrección funcional pendiente.**

**CU-010 ↔ DA-009 ↔ DS-009 = unidad funcional revisada y coherente.**

**propagación correctiva pendiente = 0.**

### 20.10. Consolidación

La revisión formal de `CU-010` permanece en:

**48/48 criterios satisfechos.**

Además:

* revisión funcional = satisfactoria;
* revisión transversal = satisfactoria;
* `DA-009` = Versión 1.0 — Consolidado;
* `DS-009` = Versión 1.0 — Consolidado;
* cuestiones funcionales bloqueantes = 0;
* correcciones derivadas pendientes = 0.

Por tanto:

**`CU-010 — Planificar y reprogramar una actividad` queda establecido como Versión 1.0 — Consolidado.**

El índice general de casos de uso se actualiza conjuntamente para incorporar `CU-010` como caso consolidado dentro de `CU-11-calendario`.

La consolidación no impide evolución posterior. Cualquier cambio futuro deberá revisar únicamente los documentos y representaciones realmente afectados, manteniendo la trazabilidad y las reglas de versionado vigentes.

---

**Fin de CU-010 — Versión 1.0 — Consolidado.**
