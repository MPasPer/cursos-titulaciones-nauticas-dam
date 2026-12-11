# CU-011 — Asignar recursos a una actividad

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------- |
| **Documento** | Asignar recursos a una actividad |
| **Identificador** | `CU-011` |
| **Versión** | 1.3 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-20 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Permite al Gestor identificar, validar, mantener, sustituir o finalizar la asignación funcional de los recursos necesarios para una actividad, comprobando adecuación, disponibilidad, compatibilidad y demás condiciones aplicables sin confundir asignación con planificación ni utilización efectiva. |
| **Documentos relacionados** | `CU-000`, `CU-010`, `PRC-011`, `PRC-010`, `PRC-012`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `RF-000`, `DA-000`, `DA-010`, `DS-000`, `NOM-001`, `NOM-002`, `NOM-004 — Implementación del modelo UML en Visual Paradigm`, `ARQ-000`, `Plantilla-Caso-de-Uso.md` |
| **Dependencias** | `PRC-011`, reglas y requisitos vigentes de recursos y logística, condiciones especializadas de los elementos utilizados como Recurso, planificación relacionada cuando exista, autorización efectiva y contexto funcional de la actividad |
| **Palabras clave** | recursos, asignación, actividad, Gestor, Recurso, adecuación, disponibilidad, compatibilidad, periodo de compromiso, Instructor, Buque, Vehiculo, Remolque, Desplazamiento, Fecha, histórico, trazabilidad |

---

**Situación vigente — 2026-11-14:** coordinación de Configuracion en recursos cerrada. fav(1).xmi confirma un nombre y once comentarios modificados: **95 descripciones conformes en texto/HTML**, conexiones y guardas conservadas. Imagen DA-087 — Registrar un Buque(2).jpg conforme: nuevo nombre completo y ramas legibles. DA-087/DA-010 y guías **1.2 Consolidados**; CU-088 **1.2** y CU-011 **1.3 Consolidados**. Sin cambios adicionales de Visual Paradigm. Siguiente: condiciones económicas y delimitación del registro de combustible. Inventario §26.657; plan §183.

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
21. [Ajuste compatible de correspondencia UML](#21-ajuste-compatible-de-correspondencia-uml)

---

## 1. Propósito

Permitir al `Gestor` identificar, validar y asignar los recursos necesarios para una actividad, manteniendo o modificando una asignación existente cuando cambien las condiciones y conservando la evolución funcional necesaria para interpretar posteriormente qué recursos fueron asignados y bajo qué contexto.

El caso de uso debe permitir responder principalmente a:

**¿qué Recurso puede quedar funcionalmente asignado a esta actividad para satisfacer una necesidad concreta durante el periodo necesario?**

La asignación representa una vinculación funcional entre una actividad, una necesidad y un elemento que actúa como Recurso dentro de ese contexto.

No representa por sí misma:

* la planificación temporal completa de la actividad;
* la utilización efectiva del Recurso;
* la realización de la actividad;
* la gestión completa de un Desplazamiento;
* ni una autorización de seguridad.

La condición de Recurso es contextual. El elemento asignado conserva su naturaleza propia y las reglas específicas que le correspondan.

---

## 2. Identificación funcional

| Campo | Valor |
| ----------------------------- | ------- |
| **Grupo funcional** | `CU-08-recursos-logistica` |
| **Actor principal** | `Gestor` |
| **Actores secundarios** | Ninguno universalmente necesario |
| **Proceso principal** | `PRC-011 — Asignar recursos a una actividad` |
| **Requisitos relacionados** | Estructurales: `RF-REC-001`, `RF-REC-002`, `RF-AUD-001`; condicionados: `RF-REC-003`, `RF-REC-005`, `RF-INS-002`, `RF-CAL-001`, `RF-NOR-001`, `RF-NOR-002` |
| **Reglas relacionadas** | Estructurales: `RN-REC-001`–`RN-REC-005`, `RN-AUD-001`, `RN-AUD-002`; condicionadas: `RN-REC-006`, `RN-REC-008`, `RN-INS-002`–`RN-INS-005`, `RN-CAL-001`, `RN-CAL-002`, `RN-NOR-001`–`RN-NOR-004` |

El objetivo pertenece a `CU-08-recursos-logistica` porque su responsabilidad nuclear consiste en determinar y conservar qué elementos del dominio actúan como recursos de una actividad, comprobando las condiciones necesarias para que su asignación resulte válida.

---

## 3. Alcance

**Consumo de Configuracion por Empresa.** Resolver `funcionalidad.buques_habilitada` en el contexto real de la actuación, mediante el contrato central de [DC-002 §14.3.1](../../07-diseno/DC-diagramas-clases/DC-002-Organizacion-y-Configuracion.md). Habilitación y Roles/Permisos son comprobaciones independientes. La ausencia o invalidez de configuración esencial no significa habilitación; no se modifica Configuracion desde este objetivo. Aplicar la misma condición en pantallas, llamadas directas, tareas y conservación, sin exigir datos exclusivos de usos no aplicables. Conservar las condiciones aplicadas cuando sean necesarias para interpretar el hecho y su histórico.

La condición se aplica por necesidad, recurso y actuación. Control de Buques deshabilitado impide nuevas asignaciones ordinarias de Buque; no deshabilita Instructor, Vehiculo, Remolque u otros recursos. No se pide un Buque ficticio ni se declara satisfecha una exigencia real de la actividad por ocultar esa función. Si no hay alternativa válida, conservar la necesidad pendiente y continuar las otras necesidades tratables. No borrar, invalidar o finalizar automáticamente asignaciones previas: identificar compromisos y tratamiento responsable de la transición, sin crear nuevas asignaciones ordinarias prohibidas.

### 3.1. Incluye

`CU-011` incluye:

* identificar la actividad que necesita uno o más recursos;
* identificar cada necesidad funcional que debe satisfacerse;
* determinar las condiciones que debe cumplir el Recurso para esa necesidad;
* identificar recursos candidatos;
* conservar la naturaleza propia de cada candidato;
* comprobar la adecuación del candidato para la función requerida;
* comprobar las condiciones especializadas que correspondan a su naturaleza;
* determinar el periodo completo durante el que debe permanecer comprometido;
* considerar Fechas funcionales cuando resulten necesarias;
* utilizar la planificación relacionada como contexto cuando exista;
* comprobar disponibilidad durante el periodo completo de compromiso;
* comprobar compatibilidad con la actividad, lugar, participantes, otros recursos y demás restricciones aplicables;
* comprobar vigencia, Documentos y Normativa cuando condicionen la asignación;
* detectar conflictos conocidos;
* comprobar combinaciones de recursos cuando la validez dependa del conjunto;
* identificar los candidatos que resultan válidos;
* seleccionar el Recurso cuando exista más de una alternativa válida;
* confirmar las condiciones relevantes antes de consolidar la asignación;
* establecer una nueva asignación;
* mantener una asignación existente cuando continúe siendo válida;
* sustituir un Recurso cuando resulte necesario y exista una alternativa válida;
* finalizar o liberar una asignación cuando corresponda;
* identificar las necesidades que todavía no hayan podido cubrirse;
* identificar efectos que deban ser tratados por planificación, Desplazamiento u otros procesos responsables;
* y conservar el histórico funcional necesario para interpretar asignaciones y sustituciones relevantes.

### 3.2. No incluye

`CU-011` no incluye por sí mismo:

* crear o preparar completamente un Acta;
* planificar o reprogramar completamente una actividad;
* realizar una Practica;
* gestionar completamente una convocatoria de Examen;
* ejecutar la actividad;
* considerar automáticamente que un Recurso asignado ha sido utilizado;
* gestionar completamente un Desplazamiento;
* mantener con carácter general la base física de un Buque;
* gestionar de forma independiente la capacitación general de un Instructor;
* mantener de forma general Documentos, Normativa o Configuracion;
* gestionar completamente lugares;
* gestionar comunicaciones;
* gestionar obligaciones económicas;
* administrar Roles o Permisos;
* emitir un Titulo;
* cerrar un Acta;
* ni sustituir los procesos especializados de los elementos que puedan actuar como Recurso.

### 3.3. Frontera funcional

Se aplicará el principio:

**asignar un Recurso ≠ utilizar efectivamente el Recurso.**

Además:

* elemento del dominio ≠ Recurso en todos los contextos;
* Recurso candidato ≠ Recurso válido;
* Recurso válido ≠ Recurso disponible;
* disponibilidad ≠ adecuación;
* adecuación ≠ compatibilidad;
* compatibilidad ≠ asignación;
* planificación ≠ asignación;
* asignación ≠ realización de la actividad;
* asignación ≠ Desplazamiento;
* compatibilidad de transporte ≠ utilización efectiva;
* autorización de seguridad ≠ validez funcional de la asignación;
* asignación funcional ≠ asignación de Rol o Permiso;
* y `Auditoria` ≠ histórico funcional.

La planificación podrá proporcionar el contexto temporal necesario para comprobar una asignación, pero no la producirá automáticamente.

La asignación podrá provocar la necesidad de revisar una planificación o un Desplazamiento, pero `CU-011` no deberá modificar automáticamente hechos pertenecientes a esos procesos.

---

## 4. Actores

### 4.1. Actor principal — Gestor

`Gestor` es el actor principal.

Representa la función responsable de organizar y coordinar ordinariamente la asignación de recursos necesarios para las actividades dentro del ámbito funcional autorizado.

El `Gestor`:

* identifica o selecciona la actividad;
* determina o confirma la necesidad que debe cubrirse;
* solicita la evaluación de recursos candidatos;
* aporta información organizativa cuando corresponda;
* valora las alternativas funcionalmente válidas;
* selecciona o confirma el Recurso que debe asignarse cuando la decisión pertenezca a su ámbito;
* puede decidir mantener una asignación existente cuando continúe siendo válida;
* puede promover una sustitución o finalización cuando las condiciones lo justifiquen;
* y recibe el Resultado de la actuación.

Su intervención no sustituye:

* la autorización efectiva;
* las condiciones obligatorias de la actividad;
* las reglas específicas del elemento utilizado como Recurso;
* ni las responsabilidades especializadas de otros procesos.

### 4.2. Usuario

`Usuario` no se incorpora como segundo actor únicamente porque el `Gestor` utilice una identidad de acceso para operar con el Sistema.

`Usuario` representa la identidad de acceso subyacente cuando corresponda; `Gestor` representa la función externa que persigue el objetivo de `CU-011`.

La autorización efectiva deberá comprobarse cuando la operación se encuentre protegida.

### 4.3. Instructor

`Instructor` puede actuar como Recurso cuando una actividad requiera esa función.

Esta condición no lo convierte automáticamente en actor interactivo de `CU-011`.

Cuando un Instructor actúe como Recurso deberán aplicarse, cuando correspondan, sus reglas específicas de:

* capacitación;
* vigencia;
* alcance;
* disponibilidad;
* y demás condiciones exigibles.

Una futura capacidad interactiva propia del Instructor deberá justificarse en el caso de uso que corresponda y no inferirse de su mera asignación como Recurso.

### 4.4. Alumno

`Alumno` no constituye actor interactivo de `CU-011` por el mero hecho de participar o resultar afectado por una actividad.

Su participación académica, Resultados, requisitos y demás hechos propios deberán mantenerse diferenciados de la asignación funcional de recursos.

### 4.5. Administrador del Sistema

`Administrador del Sistema` no es actor de la asignación ordinaria de recursos.

Su capacidad elevada se reserva para actuaciones administrativas o sensibles que la justifiquen expresamente y no sustituye la gestión ordinaria correspondiente al `Gestor`.

---

## 5. Disparador

El caso comienza cuando el `Gestor` necesita determinar, establecer, revisar, sustituir o finalizar la asignación de uno o más recursos respecto de una actividad identificable.

El disparador podrá responder, entre otras causas, a:

* una actividad que todavía no dispone de los recursos necesarios;
* una necesidad detectada durante la planificación;
* una necesidad de Recurso todavía no cubierta;
* revisión de una asignación existente;
* reprogramación de la actividad;
* cambio de Fecha o duración;
* cambio de lugar;
* cambio de participantes;
* cambio de condiciones de la actividad;
* indisponibilidad sobrevenida;
* pérdida de adecuación;
* pérdida de compatibilidad;
* pérdida de vigencia;
* avería;
* mantenimiento;
* inspección;
* cambio de capacitación;
* aparición de un conflicto;
* modificación de un Desplazamiento;
* necesidad de sustituir un Recurso;
* o finalización del periodo durante el que el Recurso debe permanecer comprometido.

La existencia de un cambio no implica automáticamente que la asignación deba modificarse. El efecto real deberá determinarse antes de actuar.

---

## 6. Precondiciones

### 6.1. Actividad identificable

Debe existir una actividad suficientemente identificable para determinar:

* qué se pretende desarrollar;
* qué necesidad debe satisfacerse;
* y en qué contexto deberá actuar el Recurso.

### 6.2. Necesidad funcional reconocible

Debe existir al menos una necesidad funcional de Recurso suficientemente determinada.

La necesidad deberá expresar la función que debe satisfacerse sin presuponer que exista ya un Recurso válido.

### 6.3. Contexto mínimo suficiente

Debe existir información suficiente para iniciar la evaluación de la asignación.

Según el caso podrá incluir:

* naturaleza de la actividad;
* planificación;
* Fecha o periodo previsto;
* duración;
* lugar;
* participantes;
* condiciones de utilización;
* restricciones;
* y demás información necesaria para identificar candidatos.

No toda esta información debe pertenecer funcionalmente a `CU-011`.

### 6.4. Revisión de asignación existente

Cuando se revise una asignación existente deberá poder identificarse:

* la asignación anterior;
* el Recurso relacionado;
* la necesidad que satisface;
* y la condición que provoca la revisión.

### 6.5. Autorización

El `Gestor` deberá disponer de autorización efectiva cuando la operación se encuentre protegida.

La autorización no implica por sí misma que el Recurso sea funcionalmente válido.

### 6.6. Condiciones no tratadas como precondiciones

No se exigirán como precondiciones aquellas condiciones cuya determinación forma parte del propio flujo, entre ellas:

* que exista un candidato adecuado;
* que exista un candidato disponible;
* que exista un candidato compatible;
* que todos los Documentos estén vigentes;
* que no existan conflictos;
* ni que pueda completarse finalmente la asignación.

Estas condiciones deberán comprobarse durante la interacción y podrán conducir a Resultados alternativos o pendientes.

---

## 7. Flujo principal

El flujo principal representa el recorrido ordinario en el que existe al menos un Recurso que puede satisfacer válidamente una necesidad de la actividad.

1. El `Gestor` solicita gestionar la asignación de recursos de una actividad.
2. El Sistema identifica la actividad y su contexto funcional relevante.
3. El Sistema determina la necesidad de Recurso que debe satisfacerse.
4. El Sistema determina las condiciones aplicables a esa necesidad, incluida la Configuracion efectiva de la Empresa y la habilitación de cada uso, separadas de los permisos del Gestor.
5. El Sistema identifica los recursos candidatos potencialmente utilizables.
6. El Sistema conserva para cada candidato su naturaleza funcional propia y determina las reglas especializadas que deben aplicarse.
7. El Sistema comprueba la adecuación de los candidatos para la función requerida.
8. El Sistema determina el periodo completo durante el que el Recurso deberá permanecer comprometido.
9. El Sistema obtiene de la planificación relacionada, cuando exista, las Fechas y condiciones temporales necesarias sin convertir dicha planificación en asignación.
10. El Sistema comprueba la disponibilidad de los candidatos durante todo el periodo de compromiso.
11. El Sistema comprueba la compatibilidad de los candidatos con la actividad, lugar, participantes, otros recursos y demás restricciones aplicables.
12. El Sistema comprueba vigencia, Documentos, Normativa, capacitación y habilitación del uso según el candidato; un Buque deshabilitado no se admite para una nueva asignación ordinaria ni impide tratar otros recursos.
13. El Sistema identifica los candidatos que continúan siendo funcionalmente válidos.
14. Cuando exista más de un candidato válido, el Sistema presenta al `Gestor` las alternativas funcionalmente admisibles.
15. El `Gestor` selecciona o confirma el Recurso que debe utilizarse para satisfacer la necesidad dentro de su ámbito de decisión.
16. El Sistema vuelve a comprobar autorización, habilitación y valores efectivos de Configuracion, junto con las demás condiciones relevantes que puedan haber cambiado antes de consolidar la asignación.
17. El Sistema establece la asignación, conservando actividad, necesidad, Recurso, función, periodo, Fechas y contexto funcional que resulten necesarios.
18. Cuando la actividad requiera varias necesidades de recursos, el Sistema determina cuáles han quedado cubiertas y cuáles permanecen pendientes.
19. El Sistema identifica las dependencias o procesos que deban revisarse como consecuencia de la asignación, sin modificarlos automáticamente fuera de su responsabilidad.
20. El Sistema conserva la trazabilidad funcional y las condiciones de Configuracion aplicadas cuando sean necesarias para interpretar la asignación, sin reescribirlas por cambios posteriores.
21. El Sistema informa al `Gestor` del Resultado de la asignación.

El flujo principal no implica que el Recurso asignado haya sido utilizado efectivamente.

---

## 8. Flujos alternativos

### 8.1. Asignación existente que continúa siendo válida

Si la actuación parte de una asignación existente y las condiciones relevantes continúan siendo válidas:

1. el Sistema identifica la asignación existente;
2. comprueba adecuación, disponibilidad, compatibilidad, vigencia y demás condiciones aplicables;
3. determina que la asignación puede mantenerse;
4. evita crear una asignación artificialmente duplicada;
5. conserva la trazabilidad de la revisión cuando resulte funcionalmente relevante;
6. e informa al `Gestor` de que la asignación permanece aplicable.

### 8.2. Sustitución de Recurso

Si una asignación existente deja de resultar válida, disponible o compatible y existe otro candidato válido:

1. el Sistema identifica la asignación anterior;
2. determina la causa que impide mantenerla;
3. evalúa los candidatos alternativos;
4. el `Gestor` selecciona o confirma el nuevo Recurso cuando corresponda;
5. el Sistema vuelve a comprobar las condiciones necesarias;
6. conserva la relación histórica con la asignación anterior cuando resulte funcionalmente relevante;
7. establece la nueva asignación;
8. identifica los efectos derivados que deban revisarse;
9. conserva la trazabilidad;
10. e informa al `Gestor` del Resultado de sustitución.

La sustitución no deberá reescribir retroactivamente qué Recurso estuvo asignado o fue utilizado anteriormente.

### 8.3. Varios candidatos válidos

Cuando varios candidatos satisfagan las condiciones necesarias:

1. el Sistema los mantiene diferenciados como alternativas válidas;
2. presenta al `Gestor` la información funcional necesaria para decidir;
3. el `Gestor` selecciona el Recurso conforme al contexto y criterios aplicables;
4. y el Sistema continúa con la comprobación final previa a la asignación.

`CU-011` no inventará un criterio universal de selección cuando este dependa de la Empresa, Configuracion, actividad o reglas especializadas.

### 8.4. Ningún candidato válido

La deshabilitación aplicable al uso de Buque se conserva como causa distinta de inexistencia, falta de adecuación o indisponibilidad. No se exige aportar datos de esa función para superar la validación; la necesidad real continúa pendiente si no puede cubrirse legítimamente, mientras las demás necesidades tratables siguen su recorrido.

Cuando no exista ningún candidato que satisfaga las condiciones necesarias:

1. el Sistema determina la causa o causas conocidas;
2. mantiene diferenciadas inexistencia, falta de adecuación, indisponibilidad, incompatibilidad, pérdida de vigencia y conflicto;
3. no crea una asignación inválida;
4. identifica, cuando proceda, la necesidad de buscar nuevos recursos, revisar la planificación, modificar la logística o realizar otra actuación responsable;
5. conserva la información necesaria para interpretar el Resultado;
6. e informa al `Gestor` de que la asignación no puede consolidarse actualmente.

La imposibilidad de asignación no equivale automáticamente a cancelación definitiva de la actividad.

### 8.5. Necesidades parcialmente cubiertas

Cuando una actividad requiera varias necesidades y solo algunas puedan cubrirse:

1. el Sistema conserva las asignaciones válidas que correspondan;
2. identifica las necesidades todavía pendientes;
3. evita considerar que la actividad dispone de todos los recursos por existir una asignación parcial;
4. identifica los efectos que deban revisarse;
5. e informa al `Gestor` de la situación parcial.

### 8.6. Reprogramación que afecta a una asignación

Cuando una reprogramación de `CU-010` afecte a una asignación existente:

1. el Sistema utiliza la nueva planificación como contexto;
2. revisa el periodo de compromiso;
3. vuelve a comprobar disponibilidad y compatibilidad;
4. determina si la asignación puede mantenerse;
5. si continúa siendo válida, la mantiene;
6. si deja de ser válida, continúa por sustitución o imposibilidad de asignación según corresponda;
7. y conserva la evolución funcional necesaria.

La reprogramación no sustituye automáticamente el Recurso.

### 8.7. Asignación que obliga a revisar la planificación

Cuando una asignación posible requiera condiciones temporales incompatibles con la planificación vigente:

1. `CU-011` identifica la incompatibilidad;
2. no modifica automáticamente la planificación;
3. señala la necesidad de revisión por el proceso responsable;
4. y mantiene la asignación pendiente o no consolidada cuando la planificación deba resolverse antes.

### 8.8. Necesidad de Desplazamiento

Cuando el Recurso deba trasladarse y el Desplazamiento resulte funcionalmente relevante:

1. `CU-011` identifica la necesidad logística;
2. considera sus efectos conocidos sobre el periodo de compromiso y la disponibilidad;
3. no sustituye la gestión propia de `PRC-012`;
4. identifica la necesidad de crear o revisar el Desplazamiento correspondiente;
5. y mantiene diferenciados asignación y Desplazamiento.

### 8.9. Finalización o liberación de la asignación

Cuando el Recurso deje de ser necesario:

1. el `Gestor` solicita o confirma la finalización cuando resulte necesaria una actuación interactiva;
2. el Sistema determina si ha finalizado realmente el periodo completo de compromiso;
3. considera, cuando corresponda, retorno, descarga, devolución, reacondicionamiento, mantenimiento y demás actuaciones todavía necesarias;
4. solo cuando el compromiso haya finalizado determina el fin funcional de la asignación o del periodo de compromiso;
5. conserva la asignación histórica y los hechos efectivos que correspondan;
6. no interpreta la liberación como inexistencia histórica de la asignación;
7. e informa del Resultado.

La finalización de la actividad principal no implica automáticamente que el Recurso haya quedado liberado o disponible.

### 8.10. Cambio del Recurso finalmente utilizado

Cuando el Recurso utilizado efectivamente difiera del inicialmente asignado:

1. no se reescribe la asignación histórica para hacerla coincidir artificialmente con la utilización;
2. se conserva la diferencia funcional cuando resulte relevante;
3. se determina si procede registrar una sustitución, corrección u otro hecho conforme al proceso responsable;
4. y se mantiene interpretable la evolución entre previsión, asignación y utilización efectiva.

---

## 9. Excepciones

### 9.1. Actividad no identificable

Si no puede identificarse suficientemente la actividad:

* no se realizará una asignación;
* se informará de la imposibilidad de continuar;
* y no se inventará un contexto funcional.

### 9.2. Necesidad insuficientemente definida

Si no puede determinarse qué función debe satisfacer el Recurso:

* la asignación permanecerá pendiente;
* se solicitará o identificará la información necesaria;
* y no se elegirá un Recurso únicamente por proximidad categorial.

### 9.3. Información insuficiente para evaluar candidatos

Si faltan datos necesarios para comprobar adecuación, disponibilidad, compatibilidad, vigencia u otra condición obligatoria:

* no se consolidará una asignación como válida;
* se identificará la información pendiente cuando sea posible;
* y la ausencia de información no se interpretará automáticamente como incumplimiento definitivo.

### 9.4. Recurso inadecuado

Si un candidato no puede desempeñar válidamente la función requerida:

* será descartado para esa necesidad;
* su invalidez contextual no modificará su identidad ni su posible utilidad en otros contextos;
* y podrán evaluarse otros candidatos.

### 9.5. Recurso no disponible

Si el candidato no se encuentra disponible durante todo el periodo necesario:

* no se consolidará su asignación;
* se mantendrá diferenciada indisponibilidad de inadecuación;
* y podrán evaluarse alternativas o derivarse una revisión de planificación.

### 9.6. Incompatibilidad

Si existe una incompatibilidad funcional, temporal, logística o técnica que impida la utilización:

* el candidato no se asignará mientras persista la incompatibilidad;
* se conservará la causa relevante;
* y podrán evaluarse otros candidatos o combinaciones.

### 9.7. Condición especializada no satisfecha

Si un Instructor, Buque, Vehiculo, Remolque, lugar u otro elemento no satisface una condición específica obligatoria:

* no se utilizará la condición genérica de Recurso para eludir dicha regla;
* no se consolidará la asignación incompatible;
* y se aplicará el tratamiento funcional correspondiente.

### 9.8. Documento o condición sin vigencia

Si una condición necesaria ha perdido vigencia:

* no se utilizará una validez histórica anterior como prueba de vigencia actual;
* no se consolidará la asignación cuando dicha vigencia resulte obligatoria;
* y se identificará la necesidad de actualización o alternativa correspondiente.

### 9.9. Conflicto sobrevenido antes de consolidar

Si después de una evaluación favorable aparece un conflicto antes de establecer la asignación:

* se repetirá la comprobación afectada;
* no se consolidará una decisión basada en condiciones que ya no sean válidas;
* y se determinará nuevamente el Resultado.

### 9.10. Pérdida posterior de validez

Si una asignación ya establecida deja posteriormente de resultar válida:

* no se reescribirá retroactivamente el periodo durante el que fue válida;
* se iniciará una revisión;
* podrá mantenerse, sustituirse o finalizarse según las nuevas condiciones;
* y se conservará la evolución funcional.

### 9.11. Cambio que pertenece a otro proceso

Cuando la solución necesaria corresponda realmente a:

* reprogramación;
* Desplazamiento;
* mantenimiento de un Documento;
* actualización de capacitación;
* gestión de lugar;
* comunicación;
* u otro proceso especializado,

`CU-011` identificará la necesidad sin absorber automáticamente dicho comportamiento.

### 9.12. Falta de autorización

Si el `Gestor` carece de autorización efectiva para la actuación:

* no se ejecutará la operación protegida;
* la falta de autorización se mantendrá diferenciada de la validez funcional del Recurso;
* y no se interpretará como inadecuación, indisponibilidad o incompatibilidad.

---

## 10. Postcondiciones

### 10.1. Asignación establecida

Cuando el caso finalice con una asignación válida:

* existe una actividad identificada;
* existe una necesidad funcional identificada;
* existe un Recurso asignado;
* se conserva su naturaleza propia;
* se ha comprobado la adecuación necesaria;
* se ha comprobado la disponibilidad durante el periodo aplicable;
* se ha comprobado la compatibilidad necesaria;
* se han considerado las condiciones especializadas exigibles;
* pueden determinarse periodo y Fechas funcionales cuando correspondan;
* y existe trazabilidad suficiente para interpretar la asignación.

### 10.2. Asignación mantenida

Cuando una asignación existente continúe siendo válida:

* permanece la misma asignación sin duplicación artificial;
* se conserva el Resultado de la revisión cuando resulte funcionalmente relevante;
* y no se crea un nuevo hecho únicamente por haber realizado la comprobación.

### 10.3. Recurso sustituido

Cuando se produzca una sustitución:

* puede determinarse la asignación anterior;
* puede determinarse el nuevo Recurso;
* se conservan las condiciones y Fechas relevantes;
* no se reescribe retroactivamente la asignación anterior;
* y la evolución permanece interpretable.

### 10.4. Asignación no consolidada

Cuando no pueda completarse una asignación:

* no existe una asignación inválida creada artificialmente;
* puede determinarse, cuando sea posible, la causa funcional;
* pueden identificarse las necesidades pendientes;
* y pueden quedar señaladas las actuaciones posteriores necesarias.

### 10.5. Asignación finalizada o Recurso liberado

Cuando finalice realmente el periodo completo de compromiso:

* puede determinarse el fin de la asignación cuando resulte funcionalmente relevante;
* han sido consideradas las actuaciones posteriores que todavía mantenían comprometido al Recurso;
* el Recurso no se considera liberado prematuramente por la mera finalización de la actividad principal;
* la asignación histórica no se elimina;
* y la liberación no modifica los hechos efectivos anteriores.

### 10.6. Efectos derivados

Cuando la actuación afecte a planificación, Desplazamiento, comunicaciones u otros procesos:

* se identifica la necesidad de revisión correspondiente;
* no se modifica automáticamente información cuya responsabilidad pertenezca a otro proceso;
* y se conserva la referencia necesaria para mantener la coherencia funcional.

### 10.7. Histórico funcional

En cualquier Resultado funcionalmente relevante deberá conservarse información suficiente para interpretar, cuando corresponda:

* actividad;
* necesidad;
* Recurso;
* función;
* periodo;
* Fechas;
* condiciones aplicadas;
* asignación anterior;
* sustituciones;
* finalización;
* y diferencias respecto de la utilización efectiva.

El histórico funcional no dependerá exclusivamente de `Auditoria`.

---

## 11. Reglas de negocio relacionadas

### 11.1. Reglas directas estructurales

`PRC-011` determina como reglas directas estructurales:

* `RN-REC-001` — utilización contextual de recursos;
* `RN-REC-002` — adecuación del Recurso;
* `RN-REC-003` — disponibilidad y compatibilidad de recursos;
* `RN-REC-004` — temporalidad de las asignaciones;
* `RN-REC-005` — conservación histórica de asignaciones;
* `RN-AUD-001` — conservación del significado histórico;
* `RN-AUD-002` — histórico funcional independiente de `Auditoria`.

Estas reglas intervienen en la definición nuclear de una asignación válida e interpretable.

### 11.2. Reglas directas condicionadas

Intervendrán cuando el contexto concreto lo requiera:

* `RN-REC-006` — adecuación específica del Buque;
* `RN-REC-008` — compatibilidad entre Buque, Remolque y Vehiculo;
* `RN-INS-002` — capacitación necesaria del Instructor;
* `RN-INS-003` — comprobación de capacitación antes de asignarlo;
* `RN-INS-004` — vigencia de la capacitación;
* `RN-INS-005` — alcance contextual de la capacitación;
* `RN-CAL-001` — conservación de Fechas funcionales;
* `RN-CAL-002` — diferencia entre Fecha funcional y marca temporal técnica;
* `RN-NOR-001` — identificación de la Normativa aplicable;
* `RN-NOR-002` — aplicación según vigencia y ámbito;
* `RN-NOR-003` — conservación de la referencia normativa;
* `RN-NOR-004` — ausencia de retroactividad automática de cambios normativos.

### 11.3. Reglas contextuales especialmente relacionadas

`PRC-011` determina como reglas contextuales especialmente relacionadas, sin convertirlas en reglas directas de `CU-011`:

* `RN-DOC-003` — acreditación documental de requisito;
* `RN-DOC-006` — vigencia documental;
* `RN-CFG-002` — conservación histórica de valores procedentes de Configuracion;
* `RN-REC-007` — base de un Buque mediante `BuqueBase`;
* `RN-REC-009` — conservación del Desplazamiento;
* `RN-CAL-005` — planificación mediante `EventoCalendario`;
* `RN-CAL-007` — efectos de la reprogramación;
* `RN-CEN-005` — validez funcional de los lugares;
* `RN-SEG-001` — autorización efectiva.

Estas reglas aportan condiciones o contexto únicamente cuando la asignación concreta lo requiere. Su utilización no transfiere a `CU-011` la gestión completa de Documentos, Configuracion, bases de Buque, Desplazamientos, planificación, lugares o seguridad.

Podrán intervenir además otras reglas especializadas del elemento utilizado como Recurso cuando el contexto lo exija, sin alterar la clasificación de las 19 reglas directas.

### 11.4. Criterio de frontera

Se mantiene el principio:

**una asignación válida exige que el elemento utilizado como Recurso conserve su naturaleza propia y resulte adecuado, disponible y compatible durante todo el periodo necesario.**

Las reglas de otros ámbitos se utilizarán únicamente para validar o contextualizar una asignación concreta. `CU-011` no absorberá sus procesos responsables.

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisitos directos estructurales

`PRC-011` determina como requisitos funcionales directos estructurales:

* `RF-REC-001` — utilizar elementos del dominio como recursos conservando su naturaleza y contexto;
* `RF-REC-002` — validar y conservar la asignación de un Recurso;
* `RF-AUD-001` — conservar el significado histórico independientemente de `Auditoria`.

### 12.2. Requisitos directos condicionados

Intervendrán cuando el contexto concreto lo requiera:

* `RF-REC-003` — validar específicamente un Buque cuando actúe como Recurso;
* `RF-REC-005` — validar la compatibilidad entre Buque, Remolque y Vehiculo;
* `RF-INS-002` — validar la capacitación del Instructor cuando actúe como Recurso;
* `RF-CAL-001` — representar las Fechas funcionales de la asignación;
* `RF-NOR-001` — determinar la Normativa aplicable cuando resulte necesaria;
* `RF-NOR-002` — conservar el contexto normativo histórico cuando corresponda.

### 12.3. Requisitos contextuales

`PRC-011` determina como requisitos funcionales contextuales especialmente relacionados:

* `RF-DOC-003` — determinar la evidencia necesaria para acreditar un requisito;
* `RF-DOC-004` — validar la vigencia de una acreditación documental;
* `RF-CFG-002` — conservar el efecto histórico de la configuración efectiva;
* `RF-REC-004` — mantener la base física de un Buque mediante `BuqueBase`;
* `RF-REC-006` — conservar un Desplazamiento y su contexto funcional;
* `RF-CAL-004` — planificar actividades mediante `EventoCalendario`;
* `RF-CAL-005` — reprogramar una actividad conservando su contexto;
* `RF-CEN-005` — validar un lugar para la actividad en la que vaya a utilizarse;
* `RF-SEG-001` — determinar la autorización efectiva mediante `UsuarioRol` y `PermisoRol`.

Estos requisitos aportan hechos, condiciones o contexto cuando resultan necesarios para validar una asignación concreta. No convierten a `CU-011` en responsable de gestionar completamente Documentos, Configuracion, `BuqueBase`, Desplazamientos, planificación, lugares o seguridad.

También podrán resultar relevantes requisitos de comunicaciones, prácticas, exámenes u otros ámbitos especializados cuando produzcan condiciones necesarias para una asignación, manteniéndose siempre fuera de la trazabilidad funcional directa mientras su objeto principal pertenezca a otro proceso.

### 12.4. Síntesis

Se mantienen:

**9 requisitos funcionales directos: 3 estructurales y 6 condicionados.**

`CU-011` no crea requisitos nuevos en esta fase. Cualquier necesidad funcional no cubierta que aparezca durante su revisión deberá corregirse primero en el documento responsable antes de propagarse al caso de uso.

---

## 13. Procesos relacionados

### 13.1. PRC-011 — Asignar recursos a una actividad

Es el proceso principal y fuente funcional directa de `CU-011`.

Define la identificación, validación, asignación, revisión, sustitución, liberación e histórico funcional de los recursos asociados a una actividad.

### 13.2. PRC-010 — Planificar y reprogramar una actividad

Puede proporcionar:

* actividad;
* Fechas;
* duración;
* periodo previsto;
* participantes;
* lugar;
* dependencias;
* y demás contexto temporal relevante.

`PRC-010` comprueba disponibilidad y compatibilidad cuando resultan necesarias para valorar la planificación, pero no realiza por ello la asignación funcional.

`CU-011` conserva la responsabilidad sobre la asignación.

Una imposibilidad de asignación podrá provocar la necesidad de revisar `CU-010`, sin modificar automáticamente su planificación.

### 13.3. PRC-012 — Gestionar un Desplazamiento

Cuando un Recurso deba trasladarse:

* `CU-011` considerará los efectos conocidos sobre disponibilidad y periodo de compromiso;
* identificará la necesidad logística;
* y `PRC-012` conservará la responsabilidad sobre el Desplazamiento.

Asignación y Desplazamiento permanecen diferenciados.

### 13.4. PRC-004 — Gestionar la realización de una Practica

Una Practica puede necesitar recursos como Instructor, Buque, lugar u otros elementos.

`CU-011` podrá gestionar su asignación cuando corresponda, pero no realizará la Practica ni producirá sus Resultados académicos.

### 13.5. PRC-006 — Gestionar la participación en una convocatoria de Examen

La organización de actividades relacionadas con Examen puede necesitar lugares, personas u otros recursos.

`CU-011` podrá utilizar el contexto necesario para asignarlos sin absorber la participación individual en convocatoria ni la evaluación.

### 13.6. Otros procesos especializados

La asignación podrá utilizar hechos procedentes de procesos responsables de:

* capacitación;
* Documentos;
* Normativa;
* Configuracion;
* lugares;
* comunicaciones;
* seguridad;
* mantenimiento;
* y otros ámbitos especializados.

Su utilización como condición de una asignación no transfiere a `CU-011` la responsabilidad completa de dichos procesos.

---

## 14. Auditoría

### 14.1. Diferencia entre histórico funcional y Auditoria

`CU-011` deberá conservar mediante los conceptos funcionales correspondientes la información necesaria para interpretar:

* qué Recurso fue asignado;
* a qué actividad;
* para qué necesidad o función;
* durante qué periodo;
* bajo qué condiciones;
* qué sustituciones se produjeron;
* cuándo finalizó el compromiso cuando resulte relevante;
* y qué diferencias existieron respecto del Recurso finalmente utilizado.

`Auditoria` podrá registrar quién realizó una actuación, cuándo se ejecutó técnicamente u otros datos de control, pero no sustituirá el histórico funcional de la asignación.

### 14.2. Trazabilidad de revisiones

Cuando una asignación sea revisada, mantenida, sustituida o finalizada deberá conservarse únicamente la trazabilidad funcional necesaria para interpretar la evolución real.

No deberá crearse una nueva asignación artificial por el mero hecho de efectuar una revisión.

---

## 15. Notificaciones y comunicaciones

### 15.1. Información al Gestor

El Sistema deberá informar al `Gestor` del Resultado funcional de la actuación, distinguiendo cuando corresponda:

* asignación establecida;
* asignación mantenida;
* Recurso sustituido;
* asignación finalizada;
* necesidades parcialmente cubiertas;
* imposibilidad actual de asignación;
* y necesidad de actuación adicional.

### 15.2. Comunicaciones derivadas

Una asignación, sustitución, indisponibilidad o conflicto podrá generar una necesidad de comunicación.

`CU-011` deberá identificar esa necesidad cuando resulte funcionalmente relevante, pero no absorberá automáticamente la gestión completa de comunicaciones correspondiente al proceso responsable.

---

## 16. Conceptos del dominio implicados

Los principales conceptos que pueden intervenir son:

* Recurso;
* actividad;
* Acta;
* `ActaPractica`;
* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* `LugarPractica`;
* `LugarExamen`;
* Fecha;
* `EventoCalendario`;
* Desplazamiento;
* `BuqueBase`;
* Tipo;
* Documento;
* Normativa;
* Configuracion;
* Usuario;
* Rol;
* Permiso;
* Auditoria;
* y demás conceptos especializados necesarios según la naturaleza del Recurso.

Su aparición en `CU-011` no implica que todos deban representarse como participantes UML ni que deban convertirse en nuevas clases o tablas.

Especialmente:

**Recurso representa una función contextual y no sustituye la identidad propia de Instructor, Buque, Vehiculo, Remolque, Centro u otros elementos.**

---

## 17. Relaciones con otros casos de uso

### 17.1. CU-010 — Planificar y reprogramar una actividad

Existe una relación funcional estrecha:

* `CU-010` puede detectar necesidades y comprobar disponibilidad/compatibilidad para valorar una planificación;
* `CU-011` realiza la asignación funcional de los recursos;
* una reprogramación puede obligar a revisar asignaciones;
* una imposibilidad de asignación puede obligar a revisar la planificación.

Esta relación no implica automáticamente `<<include>>` ni `<<extend>>`.

### 17.2. Casos futuros derivados de PRC-012

La necesidad de gestionar un Desplazamiento podrá aparecer como consecuencia de una asignación.

La secuencia o dependencia funcional no implica por sí sola una relación UML formal.

### 17.3. Casos de prácticas y exámenes

Los futuros casos derivados de `PRC-004` y `PRC-006` podrán necesitar recursos.

`CU-011` deberá permanecer reutilizable como objetivo funcional de asignación sin absorber la realización de Practicas ni la participación en Exámenes.

### 17.4. Relaciones UML

En esta fase no se establece ninguna relación `<<include>>` o `<<extend>>` obligatoria con otros casos de uso.

Cualquier relación UML deberá justificarse posteriormente conforme a `CU-000` y no por mera secuencia temporal, proximidad temática o dependencia documental.

---

## 18. Correspondencia UML canónica

### 18.0. Criterio de separación canónico–implementación

Esta sección conserva las decisiones UML propias de este caso de uso: elemento `Use Case`, actores, asociaciones, relaciones, `Documentation` canónica y evaluación de diagramas derivados. La materialización de estos elementos se rige por `NOM-004 — Implementación del modelo UML en Visual Paradigm` y por `CU-011-Implementacion-Visual-Paradigm.md`; este documento conserva únicamente su significado y decisiones UML canónicas.

Las referencias a Visual Paradigm, XMI o imágenes que documenten una revisión ya realizada se consideran evidencia de materialización y no una fuente funcional independiente.

### 18.1. Elemento Use Case

Se creará o reutilizará en el modelo UML el Use Case:

**Nombre exacto**

`Asignar recursos a una actividad`

**Documentation exacta**

> Permite al Gestor identificar, validar, mantener, sustituir o finalizar la asignación funcional de los recursos necesarios para una actividad, comprobando adecuación, disponibilidad, compatibilidad y demás condiciones aplicables y conservando su evolución sin confundir asignación con planificación ni utilización efectiva.

### 18.2. Actor principal

Se reutilizará el Actor UML canónico:

`Gestor`

No se creará un nuevo Actor `Gestor`.

La asociación principal será:

`Gestor` — `Asignar recursos a una actividad`

La asociación representa participación funcional y no autorización universal.

**Documentation exacta de la asociación:**

> Representa la participación funcional del Gestor que inicia y conduce el objetivo de asignar los recursos necesarios para una actividad dentro de su ámbito autorizado, sin que la asociación implique autorización universal ni convierta en actores a los elementos utilizados como Recurso.

### 18.3. Actores no incorporados por defecto

No se añadirán como actores del Use Case únicamente por aparecer en el dominio:

* `Usuario`;
* `Instructor`;
* `Alumno`;
* `Administrador del Sistema`;
* ni los elementos que actúen como Recurso.

`Instructor` puede ser objeto de una asignación como Recurso sin convertirse por ello en actor de `CU-011`.

### 18.4. Relaciones UML

No se establece inicialmente ninguna relación `<<include>>` o `<<extend>>`.

La relación funcional con `CU-010` se documenta sin convertirla automáticamente en relación UML.

### 18.5. Use Case Diagram

No se crea automáticamente un UCD exclusivo para `CU-011`.

El Use Case deberá poder reutilizarse posteriormente en una vista del grupo `CU-08-recursos-logistica` o en otra vista funcional que resulte útil, sin duplicar el elemento UML.

### 18.5.1. Implementación en Visual Paradigm 17

La guía específica de construcción del Actor, Use Case y asociación se mantiene en la capa de implementación:

`CU-011-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-011-Implementacion-Visual-Paradigm.md`)

`CU-011` conserva las decisiones funcionales y UML canónicas de §§18.1–18.5. La guía enlazada y `NOM-004` gobiernan su materialización en Visual Paradigm 17.

### 18.6. Activity Diagram

La necesidad de Activity Diagram ha sido evaluada independientemente conforme a `DA-000`.

`CU-011` presenta valor documental suficiente para una representación de actividad porque combina:

* comprobaciones sucesivas de adecuación, disponibilidad y compatibilidad;
* selección o confirmación del Recurso;
* recorridos diferenciados de asignación inicial, mantenimiento, sustitución, imposibilidad y finalización;
* cobertura de una o varias necesidades de recursos;
* revisión derivada de reprogramación sin sustitución automática;
* protección del histórico funcional;
* y Resultados cuyo significado depende del recorrido seguido.

La representación gráfica permitirá hacer visibles decisiones, convergencias, terminaciones y responsabilidades que resultarían menos claras mediante el flujo textual aislado.

Por tanto:

**necesidad de DA = justificada.**

**Activity Diagram derivado previsto = `DA-010 — Asignar recursos a una actividad`.**

**nivel = funcional o conceptual.**

La numeración `DA-010` corresponde al siguiente identificador previsto de la familia `DA` y no establece una correspondencia normativa entre los números de `CU` y `DA`.

`DA-010` deberá derivarse del significado funcional de `CU-011` y `PRC-011`, sin transformar mecánicamente cada paso textual en una `Action`, cada alternativa en un `Decision Node` ni cada Resultado en un `Activity Final` independiente.

### 18.7. Sequence Diagram

La necesidad de Sequence Diagram se evaluará independientemente conforme a `DS-000` después de resolver la evaluación de Activity Diagram cuando corresponda.

No se trasladarán automáticamente a lifelines:

* Recurso;
* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Documento;
* Fecha;
* Normativa;
* ni demás conceptos del dominio.

Los participantes de un eventual `DS` deberán representar responsabilidades conceptuales justificadas por la interacción.

### 18.8. Nivel de representación

Las representaciones UML derivadas permanecerán en nivel funcional/conceptual o de análisis.

No se introducirán:

* controladores;
* servicios Laravel;
* repositorios;
* modelos Eloquent;
* endpoints;
* tablas;
* componentes Android;
* ni otros elementos técnicos todavía no definidos.

---

## 19. Criterios de aceptación

`CU-011` podrá considerarse funcionalmente satisfecho cuando, según el recorrido aplicable:

1. existe una actividad suficientemente identificada;
2. se identifica la necesidad funcional de Recurso;
3. la condición de Recurso se mantiene contextual;
4. el candidato conserva su naturaleza propia;
5. candidato no se confunde con Recurso válido;
6. se comprueba la adecuación necesaria;
7. disponibilidad permanece diferenciada de adecuación;
8. compatibilidad permanece diferenciada de disponibilidad y adecuación;
9. se determina el periodo completo de compromiso;
10. se consideran Fechas funcionales cuando resulten necesarias;
11. la planificación se utiliza como contexto sin convertirse en asignación;
12. se comprueba disponibilidad durante todo el periodo necesario;
13. se comprueban conflictos conocidos;
14. se aplican las condiciones especializadas del elemento cuando corresponda;
15. se comprueba capacitación del Instructor cuando actúe como Recurso y resulte exigible;
16. se comprueban las condiciones específicas del Buque cuando corresponda;
17. se comprueba la compatibilidad Buque–Remolque–Vehiculo cuando resulte necesaria;
18. se consideran Documentos y vigencia cuando condicionen la asignación;
19. se determina la Normativa aplicable cuando resulte necesaria;
20. varios candidatos válidos permanecen diferenciados del Recurso seleccionado;
21. el `Gestor` puede seleccionar o confirmar el Recurso dentro de su ámbito;
22. las condiciones relevantes se comprueban nuevamente antes de consolidar cuando puedan haber cambiado;
23. una asignación válida puede establecerse y conservarse;
24. una asignación existente válida puede mantenerse sin duplicación artificial;
25. una asignación inválida puede sustituirse cuando exista alternativa válida;
26. la sustitución conserva el significado histórico de la asignación anterior;
27. una imposibilidad de asignación no crea una asignación inválida;
28. una imposibilidad temporal no equivale automáticamente a cancelación de la actividad;
29. varias necesidades pueden quedar parcial o totalmente cubiertas;
30. una asignación parcial no se interpreta como cobertura completa;
31. una reprogramación puede provocar revisión sin sustitución automática;
32. una asignación puede provocar necesidad de revisar planificación sin modificarla automáticamente;
33. Desplazamiento y asignación permanecen diferenciados;
34. asignación y utilización efectiva permanecen diferenciadas;
35. el Recurso finalmente utilizado puede diferir del inicialmente asignado sin reescribir el histórico;
36. la liberación no elimina la asignación histórica;
37. autorización efectiva y validez funcional permanecen diferenciadas;
38. `Usuario`, `Gestor`, `Instructor`, `Alumno` y `Administrador del Sistema` conservan responsabilidades diferenciadas;
39. `Auditoria` no sustituye el histórico funcional;
40. las comunicaciones derivadas no son absorbidas automáticamente;
41. no se introducen relaciones `include` o `extend` sin justificación;
42. no se introducen decisiones técnicas prematuras;
43. el Use Case UML dispone de Documentation exacta;
44. se reutiliza el Actor UML canónico `Gestor`;
45. no se convierten automáticamente conceptos del dominio en actores o participantes;
46. el comportamiento permanece trazable con `PRC-011`;
47. los 9 RF directos y 19 RN directas permanecen correctamente delimitados;
48. y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental.

---

## 20. Cuestiones abiertas y estado funcional

### 20.1. Estado actual

**Versión 1.3 — Consolidado.** Consumo de Configuracion y ampliación DA-010 cerrados: cinco comentarios confirmados, 65 descripciones texto/HTML y estructura conformes. Revisión compatible completada; histórico y compromisos anteriores conservados. DS-010 mantiene su alcance ya revisado, sin nuevo intercambio o comentario. Sin modificación adicional de modelo.

**Secuencia existente revisada:** DS-010 §§10.3–10.5/10.12 contempla contexto, tratamiento no automático de asignaciones anteriores, condiciones especializadas por candidato y reconfirmación antes de asignar. Esas responsabilidades admiten la habilitación configurada como condición contextual sin nuevos mensajes, participantes, guardas o cambios de Documentation canónica del DS. No se declara un contraste material nuevo de DS-010.

### 20.2. Decisiones iniciales establecidas

Se consideran inicialmente establecidas:

* objetivo funcional = asignar recursos a una actividad;
* grupo = `CU-08-recursos-logistica`;
* actor principal ordinario = `Gestor`;
* `Usuario` no se añade como segundo actor por la mera identidad de acceso;
* `Instructor` puede actuar como Recurso sin convertirse automáticamente en actor interactivo;
* `Alumno` no es actor interactivo por defecto;
* `Administrador del Sistema` no interviene en la asignación ordinaria;
* Recurso es una función contextual;
* planificación ≠ asignación;
* disponibilidad ≠ asignación;
* asignación ≠ utilización efectiva;
* asignación ≠ Desplazamiento;
* autorización ≠ validez funcional;
* histórico funcional ≠ `Auditoria`;
* y no existe relación UML obligatoria con `CU-010` por la mera relación funcional entre ambos.

### 20.3. Revisión funcional por bloques

#### 20.3.1. Revisión de §§1–10

Se ha completado la revisión funcional conjunta de propósito, identificación funcional, alcance, actores, disparador, precondiciones, flujo principal, alternativas, excepciones y postcondiciones contra `PRC-011` y el precedente funcional consolidado de planificación.

La revisión confirma:

* objetivo autónomo y reconocible centrado en la asignación funcional de recursos a una actividad;
* pertenencia correcta a `CU-08-recursos-logistica`;
* `Gestor` como actor principal ordinario del caso de uso, manteniendo la variabilidad organizativa de `PRC-011` dentro del contexto autorizado de la Empresa;
* ausencia de actor secundario universal;
* diferenciación entre `Gestor`, `Usuario`, responsable funcional, Persona asignada e Instructor utilizado como Recurso;
* condición de Recurso mantenida como función contextual que no sustituye la naturaleza propia del elemento;
* separación entre candidato, Recurso válido, Recurso disponible, Recurso compatible, Recurso asignado y Recurso efectivamente utilizado;
* separación entre planificación y asignación;
* separación entre asignación y Desplazamiento;
* tratamiento coherente de asignación inicial, mantenimiento, sustitución, imposibilidad de asignación, cobertura parcial, revisión por reprogramación y finalización;
* protección del histórico frente a sustituciones y cambios posteriores;
* conservación de la diferencia entre Recurso inicialmente asignado y Recurso finalmente utilizado;
* y postcondiciones coherentes con los Resultados definidos por `PRC-011`.

La revisión ha requerido una precisión material en §§8.9 y 10.5: la liberación solo puede considerarse producida cuando ha finalizado el **periodo completo de compromiso**, incluyendo cuando corresponda retorno, descarga, devolución, reacondicionamiento, mantenimiento u otras actuaciones posteriores. La finalización de la actividad principal no implica disponibilidad inmediata del Recurso.

No se identifica ninguna contradicción restante en §§1–10 que requiera modificar `PRC-011`, RF o RN antes de continuar.

**CU-011 §§1–10 = revisión funcional completada, con precisión sobre la finalización real del periodo de compromiso incorporada.**

#### 20.3.2. Revisión de §§11–16

Se ha completado la revisión conjunta de reglas de negocio, requisitos funcionales, procesos relacionados, Auditoría, comunicaciones y conceptos del dominio contra `PRC-011`, `DOM-000`–`DOM-003`, `RF-000` y las fuentes activas relacionadas.

La revisión confirma:

* correspondencia completa con las **19 reglas de negocio directas** determinadas por `PRC-011`: **7 estructurales** y **12 condicionadas**;
* correspondencia completa con los **9 requisitos funcionales directos** determinados por `PRC-011`: **3 estructurales** y **6 condicionados**;
* conservación separada de reglas y requisitos contextuales, evitando convertirlos artificialmente en trazabilidad directa;
* incorporación explícita de las nueve reglas contextuales especialmente relacionadas determinadas por `PRC-011`;
* incorporación explícita de los nueve requisitos contextuales especialmente relacionados determinados por `PRC-011`;
* `PRC-011` permanece como proceso principal;
* `PRC-010` aporta contexto temporal y puede ser revisado como consecuencia de una asignación sin perder la responsabilidad sobre planificación;
* `PRC-012` conserva la responsabilidad completa sobre Desplazamiento;
* `PRC-004` y `PRC-006` pueden requerir recursos sin transferir a `CU-011` la realización de Practicas ni la participación en convocatorias de Examen;
* `Auditoria` permanece diferenciada del histórico funcional de las asignaciones;
* las comunicaciones derivadas se identifican sin absorber el proceso responsable de comunicación;
* `Recurso` permanece como función contextual y no sustituye la identidad de Instructor, Buque, Vehiculo, Remolque, Centro u otros elementos;
* y la aparición de conceptos en §16 no implica su conversión automática en clases, tablas, actores o participantes UML.

La revisión ha requerido ampliar §§11.3 y 12.3 para hacer explícita la trazabilidad contextual ya determinada por `PRC-011`. No se ha creado ninguna RN ni RF nueva.

No se identifica ninguna contradicción restante en §§11–16 que requiera modificar `PRC-011`, `DOM-002` o `RF-000` antes de continuar.

**CU-011 §§11–16 = revisión funcional completada, con trazabilidad contextual explicitada.**

#### 20.3.3. Revisión de §§17–20

Se ha completado la revisión conjunta de relaciones con otros casos de uso, representación UML, criterios de aceptación y estado funcional contra `CU-000`, `DA-000`, `DS-000`, `NOM-001`, `NOM-002` y `ARQ-000`.

La revisión confirma:

* la relación con `CU-010` es funcional y no justifica por sí sola `<<include>>` ni `<<extend>>`;
* la futura relación con casos derivados de `PRC-012`, prácticas o exámenes tampoco se convierte automáticamente en relación UML;
* el Use Case UML `Asignar recursos a una actividad` debe existir como un único elemento reutilizable;
* el Actor UML canónico `Gestor` debe reutilizarse y no duplicarse;
* `Usuario`, `Instructor`, `Alumno`, `Administrador del Sistema` y los elementos utilizados como Recurso no se incorporan como actores por mera presencia en el dominio;
* no se justifica actualmente un Use Case Diagram exclusivo para `CU-011`;
* el nivel de representación permanece funcional/conceptual o de análisis, sin introducir decisiones de implementación;
* los 48 criterios de aceptación de §19 cubren las fronteras, trazabilidad y decisiones funcionales esenciales del caso;
* y no permanece una cuestión funcional abierta que impida comprender el comportamiento.

La evaluación específica conforme a `DA-000` determina que la combinación de decisiones, recorridos alternativos, convergencias, sustituciones, imposibilidad de asignación, varias necesidades y Resultados dependientes del recorrido aporta valor gráfico suficiente.

Por tanto:

**necesidad de DA = justificada.**

**Activity Diagram derivado previsto = `DA-010 — Asignar recursos a una actividad`.**

La necesidad de Sequence Diagram permanece pendiente de evaluación independiente conforme a `DS-000` y deberá resolverse después de estabilizar `DA-010`, evitando deducirla automáticamente de la existencia del caso de uso o del Activity Diagram.

**CU-011 §§17–20 = revisión funcional completada.**

### 20.3.4. Cierre de la revisión funcional por bloques

La revisión funcional por bloques de `CU-011` queda completada sobre §§1–20.

No se han identificado necesidades nuevas que obliguen a modificar previamente `PRC-011`, `DOM-002`, `RF-000` u otra fuente responsable.

Las correcciones realizadas durante esta fase han consistido en:

* precisar la finalización real del periodo completo de compromiso del Recurso;
* explicitar la trazabilidad contextual de RN;
* explicitar la trazabilidad contextual de RF;
* y resolver formalmente la necesidad de Activity Diagram.

Por tanto:

**revisión funcional §§1–20 = completada.**

**cuestiones funcionales bloqueantes = 0.**

**siguiente fase = revisión formal conforme a los 48 criterios de `CU-000`.**

### 20.4. Revisión formal conforme a CU-000

Se ha realizado la revisión formal completa de `CU-011` contra los **48 criterios de calidad** establecidos en §25 de `CU-000 — Marco General de Casos de Uso`.

#### 20.4.1. Identidad, actores y granularidad — criterios 1–10

1. objetivo funcional reconocible = **satisfecho**; el caso persigue asignar recursos a una actividad;
2. actor externo justificable = **satisfecho**; existe intervención funcional del `Gestor`;
3. actor principal correctamente identificado = **satisfecho**; `Gestor`;
4. actores secundarios solo con participación externa real = **satisfecho**; no se incorpora ninguno de forma artificial;
5. actores no confundidos con clases, servicios, componentes o permisos = **satisfecho**;
6. `Usuario`, funciones del dominio, Roles y Permisos diferenciados = **satisfecho**;
7. ausencia de duplicado funcional = **satisfecho**; `CU-010` planifica, mientras `CU-011` asigna;
8. ausencia de casos triviales artificiales = **satisfecho**;
9. ausencia de macrocaso con objetivos independientes = **satisfecho**; planificación, Desplazamiento, realización y comunicaciones permanecen fuera;
10. alcance suficientemente delimitado = **satisfecho**.

**Resultado — criterios 1–10 = 10/10 satisfechos.**

#### 20.4.2. Comportamiento y Resultados — criterios 11–17

11. disparador coherente = **satisfecho**;
12. precondiciones diferenciadas de pasos del flujo = **satisfecho**;
13. flujo principal representa el recorrido ordinario = **satisfecho**;
14. alternativas representan recorridos funcionales válidos = **satisfecho**;
15. excepciones diferenciadas de alternativas = **satisfecho**;
16. postcondiciones coherentes con los Resultados = **satisfecho**;
17. Resultados comprensibles a partir de los recorridos = **satisfecho**.

La revisión confirma especialmente la coherencia entre asignación inicial, mantenimiento, sustitución, cobertura parcial, imposibilidad y liberación después del periodo completo de compromiso.

**Resultado — criterios 11–17 = 7/7 satisfechos.**

#### 20.4.3. Trazabilidad, dominio y responsabilidades — criterios 18–25

18. reglas de negocio referenciadas desde su fuente responsable = **satisfecho**; 19 RN directas y contexto relacionado permanecen diferenciados;
19. requisitos relacionados correctamente clasificados = **satisfecho**; 9 RF directos y requisitos contextuales permanecen diferenciados;
20. procesos relacionados no confundidos con el caso = **satisfecho**;
21. conceptos del dominio conservan significado canónico = **satisfecho**;
22. `Auditoria` no actúa como actor ni sustituye histórico funcional = **satisfecho**;
23. comunicaciones documentadas cuando resultan relevantes = **satisfecho**;
24. trazabilidad suficiente para comprender la existencia del caso = **satisfecho**; `PRC-011` constituye la fuente funcional principal;
25. trazabilidad sin duplicación íntegra injustificada de otras fuentes = **satisfecho**.

**Resultado — criterios 18–25 = 8/8 satisfechos.**

#### 20.4.4. Relaciones UML e independencia — criterios 26–34

26. relaciones funcionales diferenciadas de relaciones UML = **satisfecho**;
27. relaciones `<<include>>` únicamente con justificación = **satisfecho**; no se establece ninguna actualmente;
28. relaciones `<<extend>>` únicamente con justificación = **satisfecho**; no se establece ninguna actualmente;
29. secuencia temporal no convertida automáticamente en relación UML = **satisfecho**;
30. ausencia de relaciones creadas únicamente para conectar elementos = **satisfecho**;
31. independencia respecto de frameworks, base de datos, endpoints, controladores y clases técnicas = **satisfecho**;
32. documentación histórica utilizada únicamente como apoyo y contraste cuando corresponda = **satisfecho**;
33. ausencia de incorporación automática de identificadores, actores, relaciones o comportamientos históricos = **satisfecho**;
34. comprensión autónoma del caso activo sin depender de documentación histórica = **satisfecho**.

**Resultado — criterios 26–34 = 9/9 satisfechos.**

#### 20.4.5. Evaluación UML — criterios 35–42

35. necesidad de Use Case Diagram evaluada = **satisfecho**; no se justifica actualmente un UCD exclusivo para `CU-011`;
36. necesidad de Activity Diagram evaluada conforme a `DA-000` = **satisfecho**; se justifica `DA-010 — Asignar recursos a una actividad`;
37. posible necesidad de Sequence Diagram evaluada conforme a `DS-000` = **satisfecho en esta fase**; existe candidatura real por la interacción entre `Gestor`, coordinación de asignación, comprobaciones especializadas, dependencias y trazabilidad, pero la decisión definitiva se pospone hasta disponer de `DA-010` estabilizado como fuente complementaria;
38. ausencia de DA o DS permitida cuando no aporten valor suficiente = **satisfecho**; `DA-010` se justifica por valor documental y no se fuerza un DS anticipadamente;
39. ausencia de transformación automática de elementos textuales en UML = **satisfecho**;
40. reutilización de actores UML consolidados = **satisfecho**; deberá reutilizarse `Gestor`;
41. reutilización del mismo Use Case UML en diferentes vistas = **satisfecho**;
42. Documentation UML correspondiente al documento funcional responsable = **satisfecho**; §18.1 contiene el texto exacto.

La satisfacción del criterio 37 significa que la **posible necesidad** de DS ha sido evaluada, no que se haya decidido ya crear uno. La decisión definitiva continúa gobernada por `DS-000` y se realizará después de estabilizar `DA-010`.

**Resultado — criterios 35–42 = 8/8 satisfechos.**

#### 20.4.6. Evolución y coherencia documental — criterios 43–48

43. revisión de derivados únicamente ante impacto real = **satisfecho**;
44. índice general coherente con los casos consolidados = **satisfecho**; `CU-011` todavía no es consolidado y no debe incorporarse como tal;
45. estado y versión coherentes con `NOM-001` = **satisfecho**; después de esta revisión el documento pasa a `Versión 0.1 — En revisión`;
46. terminología coherente con dominio y nomenclatura vigentes = **satisfecho**;
47. ausencia de cuestiones abiertas que impidan comprender el comportamiento = **satisfecho**;
48. evolución posterior posible conservando identidad, trazabilidad y responsabilidad documental = **satisfecho**.

**Resultado — criterios 43–48 = 6/6 satisfechos.**

### 20.5. Resultado formal de la revisión

Resultado conjunto:

**criterios evaluados = 48/48.**

**criterios satisfechos = 48.**

**criterios que requieren corrección = 0.**

**criterios no aplicables = 0.**

Por tanto:

**revisión formal conforme a CU-000 = satisfactoria.**

La revisión no identifica ninguna modificación necesaria en `PRC-011`, RF, RN, dominio, `CU-000`, `DA-000`, `DS-000`, `NOM-001`, `NOM-002` o `ARQ-000`.

### 20.6. Revisión previa al estado En revisión

Antes del cambio de estado se ha comprobado de forma conjunta:

* cabecera documental y fecha de última revisión;
* propósito e identidad funcional;
* alcance y fronteras;
* actor principal y ausencia de actores secundarios artificiales;
* disparador y precondiciones;
* flujo principal;
* flujos alternativos;
* excepciones;
* postcondiciones y Resultados;
* 19 RN directas y trazabilidad contextual;
* 9 RF directos y trazabilidad contextual;
* procesos relacionados;
* Auditoria;
* comunicaciones;
* conceptos del dominio;
* relaciones con otros casos de uso;
* representación UML;
* `Documentation exacta` del Use Case;
* evaluación de Use Case Diagram;
* evaluación positiva de Activity Diagram;
* evaluación inicial independiente de Sequence Diagram;
* los 48 criterios de calidad de `CU-000`;
* coherencia con `PRC-011`, dominio, RF y RN vigentes;
* independencia de implementación;
* terminología;
* y ausencia de cuestiones funcionales bloqueantes.

Por tanto:

**revisión previa al estado En revisión = satisfactoria.**

**CU-011 = Versión 0.1 — En revisión.**

### 20.7. Evolución UML derivada

La representación material del Use Case ha sido realizada reutilizando el Actor UML canónico `Gestor` y el Use Case `Asignar recursos a una actividad`, sin introducir actores ni relaciones adicionales sin justificación.

La evaluación positiva de Activity Diagram se ha materializado mediante:

`DA-010 — Asignar recursos a una actividad`.

`DA-010` ha completado construcción material, revisión visual, contraste estructural mediante XMI, revisión formal conforme a `DA-000`, revisión global y transversal y consolidación como **Versión 1.0 — Consolidado**.

La construcción de `DA-010` no ha identificado ninguna corrección funcional que obligue a modificar el comportamiento de `CU-011`, `PRC-011`, DOM, RF o RN.

### 20.8. Evaluación independiente de Sequence Diagram conforme a DS-000

La necesidad de Sequence Diagram se ha evaluado después de estabilizar `DA-010`, evitando deducirla automáticamente de la existencia de `CU-011` o del Activity Diagram.

Conforme a §5 de `DS-000`, la creación de un `DS` se justifica cuando la representación temporal de las interacciones aporta claridad suficiente respecto de la especificación textual y resulta especialmente útil ante colaboración entre varias responsabilidades, orden de interacción significativo, alternativas relevantes, delimitación de responsabilidades o repetición significativa.

En `CU-011` concurren de forma material varios de estos factores:

* existe una interacción externa clara entre `Gestor` y la responsabilidad que coordina la asignación;
* la asignación necesita coordinar comprobaciones conceptualmente diferenciadas de adecuación y condiciones propias del Recurso, disponibilidad y compatibilidad, dependencias funcionales y trazabilidad;
* el orden temporal es significativo: identificar necesidad y candidatos → comprobar condiciones → presentar alternativas → seleccionar → reconfirmar → consolidar o sustituir → conservar histórico;
* una asignación existente introduce una colaboración temporal diferente entre mantenimiento, sustitución y finalización;
* la selección del `Gestor` requiere una respuesta posterior de reconfirmación antes de consolidar, por lo que selección y asignación no pueden colapsarse temporalmente;
* la evaluación de candidatos es repetitiva y puede descartar alternativas antes de presentar candidatos válidos;
* varias necesidades pueden exigir repetir el ciclo de asignación sin convertir cada necesidad en un nuevo caso de uso;
* la finalización requiere distinguir la solicitud de liberar de la finalización real del periodo completo de compromiso;
* planificación y Desplazamiento pueden aportar contexto o recibir una necesidad de revisión sin ser absorbidos por la responsabilidad de asignación;
* y el cierre histórico/trazable debe producirse después de la actuación funcional correspondiente, sin convertir `Auditoria` en responsable del histórico funcional.

`DA-010` representa correctamente el flujo, las decisiones, convergencias y recorridos. Sin embargo, no pretende resolver por sí mismo qué responsabilidades colaboran, qué solicitud se dirige a cada una, qué respuestas regresan a la coordinación ni en qué orden temporal deben cerrarse esas colaboraciones. Esa perspectiva es precisamente la responsabilidad documental de la familia `DS`.

Por tanto:

**evaluación de necesidad de Sequence Diagram = positiva.**

La evaluación no se basa en correspondencia numérica `CU → DS`, sino en valor documental adicional respecto de `CU-011` y `DA-010`.

### 20.9. Reserva del Sequence Diagram derivado

Se reserva:

**`DS-010 — Asignar recursos a una actividad`.**

Fuente funcional principal:

`CU-011 — Asignar recursos a una actividad`.

Fuente complementaria estabilizada:

`DA-010 — Asignar recursos a una actividad`.

Proceso principal relacionado:

`PRC-011 — Asignar Recursos a una Actividad`.

Nivel previsto:

**conceptual o de análisis**.

La reserva de `DS-010` no fija todavía de forma definitiva todas sus lifelines, mensajes ni Combined Fragments. Su selección deberá realizarse durante la planificación documental del propio DS conforme a `DS-000`.

Como hipótesis inicial de responsabilidades que deberán evaluarse —no como inventario material todavía aprobado— aparecen:

* `Gestor`;
* una responsabilidad coordinadora de asignación de recursos;
* validación de condiciones del Recurso;
* disponibilidad y compatibilidad;
* dependencias relacionadas con planificación y Desplazamiento cuando correspondan;
* y trazabilidad/histórico funcional.

No deberán convertirse automáticamente en lifelines:

* `Recurso`;
* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Documento;
* Normativa;
* Fecha;
* EventoCalendario;
* Configuracion;
* `Auditoria`;
* ni cada Action de `DA-010`.

La planificación de `DS-010` deberá decidir las responsabilidades mínimas suficientes por significado temporal y no por correspondencia mecánica con conceptos del dominio o elementos del Activity Diagram.

### 20.10. Sequence Diagram derivado completado

La evaluación independiente positiva conforme a `DS-000` se ha materializado mediante:

`DS-010 — Asignar recursos a una actividad`.

`DS-010` ha completado:

* planificación documental;
* construcción material en Visual Paradigm 17;
* revisión visual;
* contraste estructural mediante XMI;
* revisión formal conforme a los 36 criterios vigentes de `DS-000`;
* revisión global;
* y revisión transversal.

Estado final:

**Versión 1.0 — Consolidado.**

La construcción y revisión de `DS-010` no ha identificado una corrección funcional que obligue a modificar `PRC-011`, dominio, RF o RN.

Las precisiones surgidas durante la construcción afectan a la representación temporal de la pérdida sobrevenida de validez de una selección y se mantienen dentro del comportamiento ya definido por `CU-011`: cuando quedan alternativas válidas se conserva la necesidad de una nueva selección; cuando deben repetirse comprobaciones se conserva la necesidad de reevaluar candidatos. No se asigna automáticamente una alternativa distinta de la elegida por el Gestor.

### 20.11. Revisión transversal final de la unidad funcional

La unidad:

`CU-011 ↔ DA-010 ↔ DS-010`

ha sido revisada conjuntamente contra `PRC-011`, documentación de dominio vigente, RF/RN directos y contextuales, `NOM-001`, `NOM-002`, `ARQ-000`, `CU-000`, `DA-000` y `DS-000`.

La revisión confirma:

* `CU-011` continúa definiendo el objetivo funcional, alcance, actor, recorridos y Resultados;
* `DA-010` representa decisiones, recorridos, convergencias y terminaciones sin alterar el significado del caso;
* `DS-010` representa colaboración temporal y delimitación dinámica de responsabilidades sin introducir comportamiento funcional nuevo;
* `Gestor` continúa como actor principal ordinario sin adquirir autorización universal;
* `Recurso` continúa siendo una función contextual;
* candidato, candidato válido, Recurso seleccionado, Recurso asignado y Recurso utilizado permanecen diferenciados;
* adecuación, disponibilidad y compatibilidad permanecen diferenciadas;
* selección y asignación permanecen diferenciadas;
* la liberación exige la finalización real del periodo completo de compromiso;
* planificación, asignación y realización efectiva permanecen diferenciadas;
* asignación y Desplazamiento permanecen diferenciados;
* las dependencias se identifican sin modificar automáticamente los procesos responsables;
* histórico funcional y `Auditoria` permanecen diferenciados;
* los 9 RF directos y las 19 RN directas continúan proporcionando cobertura suficiente junto con su contexto identificado;
* no se detecta necesidad de crear o modificar RF, RN, conceptos de dominio, actores o procesos;
* y no existe contradicción funcional conocida entre las tres perspectivas.

Por tanto:

**DA-010 → CU-011 = sin corrección funcional pendiente.**

**DS-010 → CU-011 = sin corrección funcional pendiente.**

**CU-011 ↔ DA-010 ↔ DS-010 = unidad funcional revisada y coherente.**

**propagación funcional correctiva pendiente = 0.**

### 20.12. Consolidación

La revisión formal de `CU-011` permanece en:

**48/48 criterios satisfechos.**

Además:

* revisión funcional = satisfactoria;
* revisión transversal = satisfactoria;
* `DA-010` = Versión 1.0 — Consolidado;
* `DS-010` = Versión 1.0 — Consolidado;
* cuestiones funcionales bloqueantes = 0;
* correcciones derivadas pendientes = 0.

Por tanto:

**`CU-011 — Asignar recursos a una actividad` queda establecido como Versión 1.0 — Consolidado.**

El índice general de casos de uso se actualiza conjuntamente para incorporar `CU-011` como caso consolidado dentro de `CU-08-recursos-logistica`.

La consolidación no impide evolución posterior. Cualquier cambio futuro deberá revisar únicamente los documentos y representaciones realmente afectados, manteniendo la trazabilidad y las reglas de versionado vigentes.

---

**Fin de CU-011 — Versión 1.0 — Consolidado.**

## 21. Ajuste compatible de correspondencia UML

**2026-10-27: 1.1 — Consolidado (§26.427).** Se incorpora en §18.2 la Documentation exacta de Association que ya estaba conservada en la guía CU-011, como copia controlada del significado de participación funcional. Se corrige su enlace a la carpeta activa de guías. No nuevo comportamiento, Actor, relación, permiso o cambio de DA-010/DS-010; conserva Consolidado. La nueva guía temática tiene construcción y revisión propias pendientes.
