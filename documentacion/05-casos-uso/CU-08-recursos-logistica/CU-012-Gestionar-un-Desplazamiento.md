# CU-012 — Gestionar un Desplazamiento

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------- |
| **Documento** | Gestionar un Desplazamiento |
| **Identificador** | `CU-012` |
| **Versión** | 1.4 |
| **Estado** | Consolidado |
| **Gasto de combustible** | Registro voluntario del gasto; control de consumo descartado, sin nueva clase o modificación UML preparada |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-21 |
| **Última revisión** | 2026-11-15 |
| **Descripción** | Permite al Gestor preparar, validar, modificar, registrar, cancelar o finalizar un Desplazamiento funcionalmente relevante, conservando diferenciadas la previsión, la planificación y la realización efectiva del traslado. |
| **Documentos relacionados** | `CU-000`, `CU-010`, `CU-011`, `PRC-012`, `PRC-010`, `PRC-011`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `RF-000`, `DA-000`, `DS-000`, `NOM-001`, `NOM-002`, `ARQ-000`, `Plantilla-Caso-de-Uso.md` |
| **Dependencias** | `PRC-012`, reglas y requisitos vigentes de recursos y logística, planificación y asignaciones relacionadas cuando existan, condiciones de Personas y recursos participantes, autorización efectiva e histórico funcional |
| **Palabras clave** | Desplazamiento, Gestor, traslado, origen, destino, Persona, Recurso, Buque, Vehiculo, Remolque, planificación, realización efectiva, Fecha, incidencia, cancelación, histórico |

---

**Situación vigente — 2026-11-15:** CU-102 / DA-101 — Registrar un movimiento económico interno y guía DA **1.0 Consolidados**, tras fase En revisión guardada, contraste XMI/JPG y revisión formal/global: 48 criterios CU, 43 DA, 17 aspectos globales y doce escenarios documentales. Guía CU 0.3 En elaboración por futura vista temática independiente. Sin modificaciones adicionales de Visual Paradigm. Siguiente: seleccionar trabajo por inventario y dependencias. Inventario §26.668; plan §194.

## Índice

1. [Propósito](#1-propósito)
2. [Identificación funcional](#2-identificación-funcional)
3. [Alcance](#3-alcance)
   - [3.4. Registro voluntario del gasto de combustible](#34-registro-voluntario-del-gasto-de-combustible)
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

Permitir al `Gestor` gestionar un traslado funcionalmente relevante de Personas, recursos u otros elementos entre un origen y un destino, conservando el contexto necesario para interpretar tanto lo previsto como lo que efectivamente ocurrió.

El caso de uso debe permitir responder principalmente a:

**¿qué Desplazamiento debe prepararse o gestionarse, bajo qué condiciones y qué ocurrió finalmente en el traslado?**

`Desplazamiento` constituye un hecho operativo propio del dominio.

No representa por sí mismo:

* cualquier movimiento físico;
* la planificación temporal completa de la actividad causante;
* la asignación funcional completa de recursos;
* la participación académica;
* la autorización de seguridad;
* ni una mera colección de Fechas, ubicaciones o recursos.

El mismo objetivo funcional puede evolucionar desde la preparación del traslado hasta su realización, cancelación, interrupción o imposibilidad. Estas situaciones no constituyen automáticamente casos de uso independientes: representan estados, alternativas o Resultados del objetivo del `Gestor` de gestionar el Desplazamiento conservando su continuidad e histórico.

---

## 2. Identificación funcional

| Campo | Valor |
| ----------------------------- | ------- |
| **Grupo funcional** | `CU-08-recursos-logistica` |
| **Actor principal** | `Gestor` |
| **Actores secundarios** | Ninguno universalmente necesario |
| **Proceso principal** | `PRC-012 — Gestionar un Desplazamiento` |
| **Requisitos relacionados** | Estructurales: `RF-REC-006`, `RF-CAL-001`, `RF-CAL-006`, `RF-AUD-001`; condicionados: `RF-REC-007`, `RF-REC-005` |
| **Reglas relacionadas** | Estructurales: `RN-REC-009`, `RN-CAL-001`, `RN-CAL-002`, `RN-CAL-009`, `RN-CAL-010`, `RN-CAL-011`, `RN-CAL-012`, `RN-CAL-014`, `RN-CAL-015`, `RN-AUD-001`, `RN-AUD-002`; condicionadas: `RN-REC-010`, `RN-REC-008` |

La evaluación conforme a `CU-000` confirma que existe un objetivo funcional suficientemente autónomo:

* existe un actor externo identificable: `Gestor`;
* el actor persigue un Resultado funcional observable sobre un Desplazamiento;
* existe interacción relevante con el Sistema;
* el objetivo puede describirse sin tecnología concreta;
* no está absorbido por `CU-010 — Planificar y reprogramar una actividad`;
* no está absorbido por `CU-011 — Asignar recursos a una actividad`;
* y su separación mejora la claridad funcional y la trazabilidad.

Por tanto se reserva:

**`CU-012 — Gestionar un Desplazamiento`.**

### 2.1. Decisión de granularidad

Se mantiene inicialmente **un único caso de uso** para el ciclo funcional del Desplazamiento.

No se crean casos independientes para:

* preparar;
* planificar;
* validar;
* modificar;
* reprogramar;
* registrar la realización;
* registrar una realización parcial;
* cancelar;
* interrumpir;
* ni determinar la imposibilidad.

La razón es que, en la documentación vigente, estas actuaciones modifican o determinan el estado y Resultado del mismo hecho operativo y comparten identidad, contexto, histórico y objetivo organizativo.

Esta decisión no impide que una evolución posterior revele un objetivo autónomo de otro actor. Si apareciera, deberá evaluarse conforme a `CU-000` antes de dividir el caso.

---

## 3. Alcance

### 3.1. Incluye

`CU-012` incluye:

* identificar una necesidad funcional de traslado;
* determinar si el movimiento posee relevancia suficiente para representarse como Desplazamiento;
* identificar, cuando exista, la actividad causante;
* determinar origen y destino;
* identificar Personas, recursos y otros elementos que deban trasladarse;
* determinar las funciones contextuales de las Personas cuando resulten relevantes;
* utilizar asignaciones existentes cuando correspondan sin asumir la responsabilidad completa de `CU-011`;
* determinar la combinación prevista de Buque, Vehiculo y Remolque cuando corresponda;
* comprobar compatibilidades aplicables;
* determinar Fechas y duración propias del Desplazamiento;
* considerar el periodo completo de compromiso cuando intervengan recursos;
* utilizar o coordinar la planificación relacionada sin asumir la responsabilidad completa de `CU-010`;
* comprobar las condiciones funcionales necesarias para validar el traslado;
* mantener un Desplazamiento todavía en preparación cuando falte información no inventable;
* modificar o reprogramar el Desplazamiento cuando cambie su contexto;
* cancelar un Desplazamiento previsto cuando corresponda;
* registrar el inicio y la realización efectiva cuando se produzcan;
* conservar diferencias relevantes entre previsión y realización;
* registrar realización parcial, interrupción, incidencias o imposibilidad cuando correspondan;
* conservar origen, destino, Fechas, Personas, funciones y recursos efectivos;
* conservar el histórico funcional necesario;
* identificar efectos que deban revisarse en recursos, planificación, comunicaciones u otros procesos;
* y determinar el Resultado funcional alcanzado.

### 3.2. No incluye

`CU-012` no incluye por sí mismo:

* crear o preparar completamente un Acta;
* incorporar un Alumno a un Acta;
* realizar una Practica como proceso académico;
* gestionar una convocatoria de Examen;
* determinar Resultados académicos;
* asignar completamente los recursos necesarios para una actividad;
* validar completamente la naturaleza propia de cada Recurso;
* mantener con carácter general la base física de un Buque;
* gestionar completamente la planificación temporal de la actividad causante;
* gestionar completamente las comunicaciones derivadas;
* acreditar requisitos mediante evidencia;
* gestionar obligaciones económicas o Pagos;
* gestionar asignaciones de seguridad;
* emitir un Titulo;
* cerrar un Acta;
* ni sustituir los procesos especializados correspondientes.

### 3.3. Fronteras funcionales

Se mantendrán expresamente diferenciados:

* movimiento físico ≠ Desplazamiento;
* actividad causante ≠ Desplazamiento;
* planificación ≠ Desplazamiento;
* `EventoCalendario` ≠ Desplazamiento;
* asignación de Recurso ≠ Desplazamiento;
* Recurso previsto ≠ Recurso utilizado;
* Persona prevista ≠ Persona participante efectiva;
* compatibilidad ≠ utilización efectiva;
* Fecha prevista ≠ Fecha efectiva;
* función de dominio de Persona ≠ Rol de seguridad;
* autorización de seguridad ≠ validez funcional del traslado;
* Estado ≠ Fecha;
* Estado ≠ Resultado;
* y `Auditoria` ≠ histórico funcional.

Un Desplazamiento ya realizado no deberá reinterpretarse retroactivamente por cambios posteriores en planificación, recursos, bases, Normativa, Configuracion u otros elementos relacionados.

### 3.4. Registro voluntario del gasto de combustible

**Alcance confirmado por el usuario:** el proyecto permite recoger el **gasto de combustible realizado que el Gestor decida indicar**, asociado al Desplazamiento pertinente. No controla consumo, litros, repostajes, depósitos, distancias o rendimientos, ni calcula ese gasto desde cantidades consumidas y precios unitarios.

El Gestor puede indicar el gasto en el momento en que disponga de la información. No es obligatorio informar combustible para preparar, realizar o finalizar todos los desplazamientos; omitir este registro voluntario no constituye por sí solo un impedimento del traslado. Tampoco significa que se haya acreditado gasto cero.

| Información del gasto indicado | Condición |
| --- | --- |
| Importe y moneda | Cuantía económica indicada por el Gestor, con moneda suficiente para interpretarla. Son datos del gasto, no valores de consumo o un precio por litro obtenido de Configuracion. |
| Fecha y concepto | Fecha funcional del gasto y concepto de combustible dentro de la clasificación económica existente, según el procedimiento de registro aplicable. No exigir una medición del consumo o una fecha de repostaje adicional. |
| Desplazamiento y alcance económico | Identificar el traslado al que se asocia y el importe que se le atribuye. Si el gasto corresponde a varios contextos, conservar la atribución indicada y su fundamento sin cargar el importe íntegro a cada uno. |
| Referencias adicionales | Recurso, Acta, proveedor, justificante, Documento o Enlace sólo cuando estén disponibles y resulten pertinentes; no obligatorios por este alcance sin regla responsable. No exigir identificar un vehículo consumidor para admitir un gasto de traslado. |
| Situación de pago | Distinguir el gasto de su Pago. No generar un Pago, una aplicación o una obligación nueva por la mera asociación del gasto; si se informa un pago realizado, tratarlo conforme a su procedimiento económico y sin duplicar el mismo hecho. |

**Configuracion y permisos.** La opción `funcionalidad.combustible_desplazamiento_habilitado` se limita a ofrecer este registro opcional de **gasto**, bajo control económico y autorización efectivos; no habilita un módulo de consumo. Deshabilitada, no solicitar ni exigir sus datos exclusivos, manteniendo los gastos históricos conservados. Habilitarla no obliga al Gestor a registrar un gasto por cada traslado ni concede permisos. No se requieren unidad de consumo, precio unitario de referencia o moneda de ese precio; el importe/moneda del gasto se recogen como información económica del hecho.

**Representación y trazabilidad.** Reutilizar los conceptos económicos y sus relaciones con el Desplazamiento. Cuando corresponda ApunteContable, conservar la asociación funcional mediante ApunteCausante, con concepto de combustible, importe atribuible y contexto; varios causantes no generan varios gastos por el mismo hecho. No se crea una clase, tabla o colección de consumo de combustible ni se amplía Desplazamiento con cantidades físicas. El registro voluntario respeta el circuito económico aplicable: no activa contabilidad por sí solo ni omite una consecuencia que el propio registro exija.

**Entrada económica según el hecho informado.** Para un Pago realizado, utilizar CU-025 — Registrar un Pago; para una obligación fundada, CU-026 — Registrar una ObligacionEconomica; para el movimiento interno inicial indicado manualmente, sin acreditar por ello Pago u obligación, [CU-102 — Registrar un movimiento económico interno](../CU-10-economia/CU-102-Registrar-un-movimiento-economico-interno.md). Reutilizar el movimiento correspondiente si ya existe; no ejecutar los tres registros ni duplicar el gasto. CU-102 requiere habilitación económica y contable efectivas, además de la opción de combustible cuando corresponda; esta opción no activa contabilidad. Su preparación documental no acredita operativa implementada.

**Valoración del Acta.** Un gasto de combustible registrado puede intervenir como gasto conocido en su alcance atribuible, conforme al criterio de CU-100 y a las correspondencias económicas existentes. No calcularlo desde litros, kilómetros o un precio configurado; no sumarlo nuevamente por sus relaciones con Pago, apunte, Desplazamiento, Vehiculo o Acta. La voluntariedad del registro no transforma la información disponible en cobertura económica completa o en gasto cero, ni bloquea por sí sola la gestión del traslado.

La conservación, corrección e histórico se rigen por los procedimientos económicos responsables, manteniendo referencias y autorización. No se preparan nuevas clases de consumo o modificaciones de DA-011/DS-011 por este alcance. La propuesta anterior de control cuantitativo de combustible queda descartada.

---

## 4. Actores

### 4.1. Actor principal — Gestor

`Gestor` es el actor principal.

Representa la función externa responsable de organizar, coordinar y registrar ordinariamente los Desplazamientos funcionalmente relevantes dentro del ámbito autorizado.

El `Gestor` puede:

* iniciar la gestión ante una necesidad de traslado;
* aportar o confirmar el contexto organizativo;
* determinar o confirmar origen y destino cuando la decisión le corresponda;
* identificar participantes y elementos que deban trasladarse;
* solicitar o promover las comprobaciones necesarias;
* adoptar decisiones organizativas entre alternativas funcionalmente válidas;
* modificar o reprogramar el Desplazamiento cuando corresponda;
* decidir su cancelación dentro de su ámbito;
* registrar o confirmar hechos efectivos del traslado;
* registrar incidencias relevantes;
* y recibir el Resultado de la gestión.

La condición de `Gestor` no implica autorización universal.

Las operaciones protegidas deberán comprobar la autorización efectiva del `Usuario` subyacente conforme a las reglas de seguridad aplicables.

### 4.2. Usuario

`Usuario` no se incorpora como segundo actor únicamente porque el `Gestor` utilice una identidad de acceso.

`Usuario` representa la identidad de acceso y la autorización técnica cuando corresponda; `Gestor` representa la función externa que persigue el objetivo funcional del caso.

### 4.3. Personas participantes

Las Personas que:

* conduzcan;
* sean responsables del transporte;
* se desplacen como Instructor;
* actúen como acompañantes;
* presten apoyo;
* o desempeñen otras funciones dentro del traslado

no se convierten automáticamente en actores interactivos de `CU-012`.

Su función dentro del Desplazamiento pertenece al dominio y deberá mantenerse diferenciada de un Rol de seguridad.

### 4.4. Instructor y Alumno

`Instructor` y `Alumno` pueden participar físicamente en un Desplazamiento sin convertirse por ello en actores secundarios universales del caso.

Una capacidad interactiva propia deberá justificarse separadamente si aparece en la documentación futura.

### 4.5. Administrador del Sistema

`Administrador del Sistema` no constituye actor de la gestión ordinaria del Desplazamiento.

Las actuaciones elevadas o administrativas que requieran dicho actor deberán permanecer en el objetivo funcional que las justifique y no desplazar la responsabilidad ordinaria del `Gestor`.

---

## 5. Disparador

El caso comienza cuando el `Gestor` identifica o recibe una necesidad de trasladar Personas, recursos u otros elementos y debe determinar si corresponde gestionar un Desplazamiento funcionalmente relevante.

La necesidad podrá proceder, entre otras causas, de:

* una Practica;
* una actividad relacionada con Examen;
* una actividad logística;
* una actividad administrativa;
* mantenimiento;
* inspección;
* planificación;
* asignación de recursos;
* cambio de lugar;
* traslado de un Buque;
* traslado de un Instructor u otras Personas;
* necesidad de utilizar Vehiculo o Remolque;
* o cualquier otro hecho funcional que requiera conservar el traslado.

La existencia de movimiento físico no inicia necesariamente un Desplazamiento persistente. Primero deberá determinarse su relevancia funcional.

---

## 6. Precondiciones

Para iniciar la gestión deberá existir:

* un `Gestor` que actúe dentro de un contexto funcional identificable;
* una necesidad de traslado suficientemente identificable;
* y contexto mínimo suficiente para comenzar a evaluar el movimiento.

No se exige como precondición:

* disponer ya de origen definitivo;
* disponer ya de destino definitivo;
* disponer de todas las Fechas;
* disponer de todos los participantes;
* disponer de todos los recursos;
* disponer de planificación completa;
* ni que el Desplazamiento resulte ya válido.

Cuando una actuación esté protegida deberá existir autorización efectiva para realizarla. La autorización técnica no sustituirá la validez funcional del traslado.

---

## 7. Flujo principal

El recorrido ordinario de `CU-012` será:

1. El `Gestor` solicita gestionar una necesidad de traslado.
2. El Sistema identifica el contexto disponible y la necesidad funcional.
3. El Sistema determina si el movimiento posee relevancia suficiente para conservarse como Desplazamiento.
4. El Sistema identifica la actividad causante cuando exista.
5. El `Gestor` aporta o confirma la información organizativa que le corresponda.
6. El Sistema determina el origen aplicable.
7. El Sistema determina el destino aplicable.
8. El Sistema identifica las Personas, recursos y demás elementos que deben intervenir en el traslado.
9. Cuando participen Personas y su función resulte relevante, el Sistema determina las funciones previstas aplicables.
10. Cuando se necesiten recursos funcionalmente asignados, el Sistema utiliza las asignaciones válidas correspondientes sin sustituir `CU-011`.
11. Cuando intervengan Buque, Remolque y/o Vehiculo, el Sistema determina la combinación prevista y comprueba las compatibilidades aplicables.
12. El Sistema determina las Fechas y duración necesarias para interpretar el Desplazamiento.
13. Cuando intervengan recursos comprometidos, el Sistema considera el periodo completo de compromiso aplicable.
14. Cuando resulte necesaria planificación temporal, el Sistema utiliza o coordina el contexto de planificación sin sustituir `CU-010`.
15. El Sistema comprueba Documentos, vigencias, autorizaciones funcionales, restricciones y demás condiciones exigibles cuando correspondan.
16. El Sistema determina si el Desplazamiento dispone de condiciones suficientes para considerarse preparado o validado según el momento funcional.
17. El `Gestor` confirma la actuación organizativa que le corresponda.
18. El Sistema conserva la previsión funcional del Desplazamiento sin convertirla en realización efectiva.
19. Cuando el traslado comience, el `Gestor` registra o confirma el inicio efectivo.
20. Durante la realización, el `Gestor` aporta los cambios, incidencias o hechos efectivos relevantes.
21. El Sistema conserva, sin sobrescribir la previsión, origen, destino, Fechas, Personas, funciones, recursos y combinación efectivamente utilizados cuando difieran o resulten relevantes.
22. El Sistema determina si el Desplazamiento se ha realizado completamente, parcialmente, se ha interrumpido o ha resultado imposible.
23. El Sistema conserva el histórico funcional necesario para reconstruir previsión, modificaciones y realización.
24. El Sistema identifica las dependencias que deban revisarse por planificación, asignación de recursos, comunicaciones u otros procesos responsables.
25. El Sistema informa al `Gestor` del Resultado alcanzado.

---

## 8. Flujos alternativos

### 8.1. Movimiento sin relevancia funcional

Si el movimiento no necesita conservarse como hecho propio del dominio:

1. el Sistema determina que no corresponde crear o mantener un Desplazamiento;
2. informa al `Gestor`;
3. y finaliza la gestión sin registrar artificialmente un hecho logístico.

### 8.2. Desplazamiento en preparación

Si existe una necesidad válida pero faltan datos todavía determinables:

1. se conserva únicamente la información conocida;
2. no se inventan origen, destino, Fechas, Personas, recursos ni condiciones;
3. el Desplazamiento puede permanecer en preparación;
4. y podrá retomarse cuando exista información suficiente.

### 8.3. Modificación antes de la realización

Si cambian origen, destino, Fechas, Personas, recursos u otras condiciones antes del inicio:

1. se determina el efecto real del cambio;
2. se revisan las condiciones afectadas;
3. se conserva el histórico cuando resulte relevante;
4. y se mantiene, modifica, reprograma o invalida la previsión según corresponda.

### 8.4. Reprogramación

Si cambia la planificación:

1. se identifica el Desplazamiento afectado;
2. se revisan Fechas, duración, Personas, recursos, disponibilidad, compatibilidad y periodo de compromiso;
3. no se modifica automáticamente el traslado;
4. y se conserva la relación entre previsión anterior, nueva planificación y realización efectiva.

### 8.5. Sustitución de recursos

Si `CU-011` sustituye un Recurso que afecta al traslado:

1. se revisa el efecto sobre el Desplazamiento;
2. se comprueban nuevamente las condiciones afectadas;
3. se actualiza la previsión cuando corresponda;
4. y no se reescriben utilizaciones efectivas ya producidas.

### 8.6. Cancelación antes del inicio

Si el `Gestor` decide cancelar un Desplazamiento todavía no iniciado:

1. se conserva el contexto previo relevante;
2. se registra la cancelación;
3. no se registra realización efectiva;
4. y se identifican las dependencias que deban revisarse.

### 8.7. Cambio o incidencia durante el traslado

Si durante el traslado cambia una condición relevante:

1. se conserva la incidencia;
2. se determina su efecto;
3. se mantienen los hechos ya producidos;
4. se actualiza únicamente la información efectiva correspondiente;
5. y se continúa, modifica, interrumpe o finaliza el Desplazamiento según el Resultado real.

### 8.8. Realización parcial

Si el traslado comienza pero no alcanza completamente el Resultado previsto:

1. se conservan los hechos efectivamente producidos;
2. se identifican los elementos no completados;
3. se registra el Resultado parcial;
4. y se determinan las actuaciones posteriores necesarias.

### 8.9. Interrupción

Si un Desplazamiento iniciado debe interrumpirse:

1. se conserva el momento y contexto de la interrupción;
2. se conservan lugar, Personas, recursos y situación alcanzada cuando sean relevantes;
3. se determina si procede retorno, nuevo Desplazamiento u otra actuación;
4. y no se trata el caso como si nunca hubiera comenzado.

### 8.10. Desplazamiento imposible

Si ninguna alternativa válida permite realizar el traslado:

1. se determina la imposibilidad;
2. se conserva la causa funcional conocida;
3. se identifican las dependencias afectadas;
4. y no se infiere automáticamente que la actividad causante sea definitivamente imposible.

---

## 9. Excepciones

Constituyen situaciones que impiden continuar normalmente la actuación concreta, entre otras:

* contexto insuficiente para identificar siquiera una necesidad funcional de traslado;
* origen necesario no determinable en el momento en que resulte imprescindible;
* destino necesario no determinable;
* incompatibilidad técnica sin alternativa válida;
* recurso necesario no disponible y sin sustitución válida;
* documentación o vigencia obligatoria insuficiente;
* autorización efectiva insuficiente para la actuación protegida;
* información contradictoria que impida determinar el hecho;
* pérdida sobrevenida de una condición obligatoria;
* o imposibilidad de determinar con fiabilidad qué ocurrió efectivamente.

Una excepción no deberá resolverse inventando información ni reinterpretando hechos históricos.

Cuando pueda mantenerse el Desplazamiento en preparación, pendiente o con Resultado parcial, deberá conservarse el estado funcional real en lugar de convertirlo artificialmente en error definitivo.

---

## 10. Postcondiciones

Al finalizar una ejecución de `CU-012` podrá ocurrir que:

* no se haya creado un Desplazamiento por carecer el movimiento de relevancia funcional;
* el Desplazamiento permanezca en preparación;
* quede planificado;
* quede validado;
* quede modificado o reprogramado;
* quede cancelado antes de comenzar;
* quede realizado;
* quede parcialmente realizado;
* quede interrumpido;
* resulte imposible;
* o permanezca pendiente de una actuación posterior.

Cuando exista realización efectiva, deberá conservarse suficiente información para distinguirla de la previsión.

Los hechos históricos relevantes no deberán ser eliminados por cambios posteriores.

---

## 11. Reglas de negocio relacionadas

### 11.1. Reglas directas estructurales

`CU-012` mantiene trazabilidad directa estructural con:

* `RN-REC-009`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-CAL-009`;
* `RN-CAL-010`;
* `RN-CAL-011`;
* `RN-CAL-012`;
* `RN-CAL-014`;
* `RN-CAL-015`;
* `RN-AUD-001`;
* `RN-AUD-002`.

### 11.2. Reglas directas condicionadas

Cuando resulte aplicable:

* `RN-REC-010`;
* `RN-REC-008`.

Total:

**13 reglas de negocio directas: 11 estructurales y 2 condicionadas.**

### 11.3. Reglas contextuales

Podrán intervenir, sin convertirse por ello en responsabilidad nuclear de `CU-012`, reglas relativas a:

* utilización contextual, adecuación, disponibilidad y asignación de recursos;
* `BuqueBase`;
* planificación y reprogramación;
* Normativa;
* Configuracion;
* Documentos y vigencia;
* comunicaciones;
* seguridad;
* y demás condiciones especializadas de los elementos participantes.

Las reglas contextuales se aplicarán únicamente cuando el Desplazamiento concreto las requiera.

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisitos directos estructurales

* `RF-REC-006 — Conservar un Desplazamiento y su contexto funcional`;
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`;
* `RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas`;
* `RF-AUD-001` — conservar el significado histórico independientemente de `Auditoria`.

### 12.2. Requisitos directos condicionados

* `RF-REC-007 — Registrar la función de una Persona en un Desplazamiento`;
* `RF-REC-005 — Validar la compatibilidad de Buque, Remolque y Vehiculo`.

Total:

**6 requisitos funcionales directos: 4 estructurales y 2 condicionados.**

### 12.3. Requisitos contextuales

Podrán resultar aplicables requisitos relativos a:

* recursos y asignaciones;
* planificación;
* vigencia;
* Normativa;
* Documentos;
* Configuracion;
* seguridad;
* comunicaciones;
* y condiciones propias de Persona, Instructor, Buque, Vehiculo, Remolque u otros elementos.

La autorización efectiva del `Usuario` será contextual cuando la actuación esté protegida y no deberá confundirse con la validez funcional del Desplazamiento.

---

## 13. Procesos relacionados

### 13.1. PRC-010 — Planificar y reprogramar una actividad

Proporciona o modifica contexto temporal cuando resulte necesario.

`CU-012` no absorbe la planificación general de la actividad.

### 13.2. PRC-011 — Asignar recursos a una actividad

Conserva la responsabilidad sobre adecuación, disponibilidad, asignación, sustitución y periodo de compromiso de los recursos funcionalmente asignados.

`CU-012` conserva la responsabilidad sobre el traslado y la utilización efectiva dentro del Desplazamiento.

### 13.3. Procesos académicos y operativos

Una Practica, Examen, mantenimiento, inspección u otra actividad puede causar un Desplazamiento sin quedar absorbida por él.

### 13.4. PRC-014 — Gestionar una comunicación

Las comunicaciones derivadas se gestionan por su proceso responsable. Un fallo de comunicación no modifica automáticamente el hecho funcional del Desplazamiento.

### 13.5. PRC-016 — Gestionar asignaciones de seguridad

La autorización efectiva permanece diferenciada de la función de dominio de las Personas y de la validez funcional del traslado.

---

## 14. Auditoría

Las actuaciones relevantes sobre un Desplazamiento podrán estar sujetas a `Auditoria`.

Podrán resultar auditables:

* creación;
* modificación;
* reprogramación;
* validación;
* cancelación;
* registro de realización;
* incidencias;
* interrupciones;
* y otras actuaciones relevantes.

Sin embargo:

**`Auditoria` no sustituye el histórico funcional.**

La reconstrucción de qué estaba previsto y qué ocurrió deberá poder realizarse mediante los conceptos propios del dominio.

---

## 15. Notificaciones y comunicaciones

`CU-012` podrá identificar la necesidad de comunicar:

* creación o modificación de una previsión;
* reprogramación;
* cancelación;
* incidencia;
* interrupción;
* cambio relevante;
* o Resultado del Desplazamiento.

La gestión completa de la comunicación corresponde al proceso responsable.

Deberán mantenerse diferenciados:

**Desplazamiento ≠ comunicación ≠ recepción ≠ conocimiento del destinatario.**

---

## 16. Conceptos del dominio implicados

Podrán intervenir, según el recorrido:

* `Desplazamiento`;
* Persona;
* Instructor;
* Alumno;
* Recurso;
* Buque;
* `BuqueBase`;
* Vehiculo;
* Remolque;
* Direccion;
* Fecha;
* `EventoCalendario`;
* Tipo;
* Estado;
* Resultado;
* Documento;
* Normativa;
* Configuracion;
* `Auditoria`;
* Acta;
* `ActaPractica`;
* Practica;
* y actividad causante.

La aparición de un concepto no implica automáticamente una nueva clase UML, tabla, actor, lifeline, Activity Partition ni caso de uso.

---

## 17. Relaciones con otros casos de uso

### 17.1. CU-010 — Planificar y reprogramar una actividad

Existe relación funcional, pero no se establece automáticamente `<<include>>` ni `<<extend>>`.

Un Desplazamiento puede necesitar planificación propia o verse afectado por la reprogramación de su actividad causante.

### 17.2. CU-011 — Asignar recursos a una actividad

Existe relación funcional directa.

La asignación puede proporcionar recursos previstos para el Desplazamiento, pero:

**asignación ≠ utilización efectiva.**

La sustitución de un Recurso puede obligar a revisar el Desplazamiento sin modificarlo automáticamente.

### 17.3. Otras relaciones

La relación con casos académicos, comunicaciones, seguridad u otros objetivos se documentará funcionalmente y solo se convertirá en relación UML cuando exista justificación conforme a `CU-000`.

Actualmente no se identifica una relación UML obligatoria `<<include>>`, `<<extend>>` o generalización.

---

## 18. Correspondencia UML canónica

### 18.1. Alcance de la correspondencia

`CU-012` define el significado funcional que deberá conservar cualquier representación UML asociada al caso de uso.

La materialización concreta mediante Visual Paradigm 17 queda gobernada por:

`NOM-004 — Implementación del modelo UML en Visual Paradigm`.

Por tanto, este apartado conserva únicamente las decisiones canónicas que deben sobrevivir a un cambio de herramienta.

### 18.2. Actor UML canónico

El actor principal es:

**`Gestor`**

Deberá reutilizarse el mismo Actor UML canónico cuando ya exista en el modelo. No deberá crearse una copia específica para `CU-012`.

**Documentation canónica del Actor**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

La participación de `Gestor` en `CU-012` expresa que persigue el objetivo funcional dentro del contexto y autorización aplicables.

No se añaden como actores por mera participación:

* `Usuario`;
* Instructor;
* Alumno;
* otras Personas participantes;
* ni `Administrador del Sistema` sin un objetivo elevado propio.

### 18.3. Use Case UML

El modelo UML deberá contener un único Use Case canónico:

**Name**

`Gestionar un Desplazamiento`

**Identificador documental asociado**

`CU-012`

**Documentation canónica del Use Case**

> Permite al Gestor preparar, validar, modificar, registrar, cancelar o finalizar un Desplazamiento funcionalmente relevante entre un origen y un destino, conservando Personas, recursos, Fechas y demás contexto necesario para diferenciar lo previsto de lo efectivamente realizado sin confundir Desplazamiento con planificación ni asignación de recursos.

No deberán crearse casos de uso independientes únicamente para:

* preparar;
* validar;
* modificar;
* reprogramar;
* registrar la realización;
* cancelar;
* interrumpir;
* o registrar la imposibilidad del mismo Desplazamiento.

Estos comportamientos pertenecen actualmente a recorridos de `CU-012`.

### 18.4. Asociación principal

Cuando el caso aparezca en una vista de casos de uso, se representará mediante una asociación UML simple:

`Gestor` ↔ `Gestionar un Desplazamiento`

**Documentation canónica de la asociación**

> Representa la participación del Gestor en el objetivo funcional de preparar, validar, modificar, registrar, cancelar o finalizar un Desplazamiento dentro del contexto y autorización aplicables.

La asociación no implica autorización universal ni introduce por sí misma `<<include>>`, `<<extend>>` o generalización.

### 18.5. Reutilización y vistas

No se requiere un Use Case Diagram exclusivo para `CU-012`.

Si existe una vista funcional adecuada, el Actor, el Use Case y su asociación podrán incorporarse reutilizando los mismos elementos del modelo.

Si no existe una vista que aporte contexto suficiente, el Use Case podrá mantenerse en el modelo sin crear una vista aislada carente de valor adicional.

La ausencia de un UCD exclusivo no significa ausencia del elemento UML Use Case.

### 18.6. Evaluación de Activity Diagram

La necesidad de Activity Diagram ha sido evaluada expresamente conforme a `DA-000`.

`CU-012` presenta un comportamiento cuyo significado depende de visualizar conjuntamente:

* determinación de si el movimiento posee relevancia funcional;
* preparación progresiva con información todavía incompleta;
* determinación de origen y destino;
* Personas previstas y funciones aplicables;
* recursos previstos;
* compatibilidades;
* Fechas y duración;
* periodo de compromiso;
* validación;
* cambios antes de la realización;
* reprogramación;
* sustitución de recursos;
* cancelación;
* comienzo efectivo;
* incidencias durante el traslado;
* diferencia entre previsión y realización;
* realización completa o parcial;
* interrupción;
* imposibilidad;
* conservación histórica;
* y dependencias que deban revisarse.

La representación gráfica aporta valor porque permite observar decisiones, convergencias, continuaciones y terminaciones sin convertir cada paso textual en un elemento UML.

Por tanto:

**necesidad de Activity Diagram = justificada.**

Se reserva:

**`DA-011 — Gestionar un Desplazamiento`.**

`DA-011` ha sido construido y revisado materialmente en Visual Paradigm 17. Su revisión formal conforme a `DA-000` ha resultado satisfactoria y la revisión transversal final de la unidad confirma su coherencia con el presente caso de uso.

### 18.7. Evaluación de Sequence Diagram

Estabilizado `DA-011`, se ha realizado la evaluación definitiva conforme a `DS-000`.

La representación temporal aporta información adicional relevante porque permite distinguir la colaboración entre:

* `Gestor`;
* coordinación funcional del Desplazamiento;
* planificación y contexto temporal;
* asignación y condiciones de recursos;
* condiciones propias del Desplazamiento;
* dependencias afectadas;
* y conservación del histórico funcional.

La interacción exige solicitudes, respuestas y decisiones encadenadas cuyo orden permite delimitar responsabilidades sin transformar mecánicamente las acciones de `DA-011` en mensajes.

Se mantienen expresamente las fronteras:

**planificación ≠ Desplazamiento.**

**asignación ≠ Desplazamiento.**

**previsión ≠ realización efectiva.**

**Auditoria ≠ histórico funcional.**

Por tanto:

**Sequence Diagram = justificado conforme a `DS-000`.**

Se crea:

**`DS-011 — Gestionar un Desplazamiento`.**

Su fuente principal será `CU-012`, con `PRC-012` y `DA-011` como fuentes complementarias responsables. Su construcción no será una transformación uno a uno del Activity Diagram.

### 18.8. Resultado UML esperado

El modelo UML deberá expresar, en lo relativo al caso:

`Gestor`

↔

`Gestionar un Desplazamiento`

sin añadir artificialmente otros actores o relaciones UML.

El detalle de preparación, validación, modificación, reprogramación, cancelación, realización, parcialidad, interrupción e imposibilidad permanecerá en la especificación textual y, cuando corresponda, en `DA-011`.

### 18.9. Información trasladada a la capa de implementación

Las siguientes materias dejan de ser responsabilidad de `CU-012` y se aplicarán desde `NOM-004` y los artefactos de implementación correspondientes:

* procedimiento paso a paso para localizar, crear o reutilizar elementos en Visual Paradigm;
* identificadores internos XMI de elementos concretos;
* instrucciones para copiar texto al campo `Documentation`;
* comprobaciones específicas de la interfaz o del Model Explorer;
* procedimiento de guardado;
* exportación XMI;
* exportación de imágenes;
* y checkpoints puramente materiales de la herramienta.

Esta separación no elimina las decisiones UML de §§18.2–18.8 ni su Documentation canónica; únicamente evita que `CU-012` actúe como manual operativo de Visual Paradigm.

---

## 19. Criterios de aceptación

`CU-012` será funcionalmente aceptable cuando permita comprobar que:

1. solo se representa como Desplazamiento un movimiento con relevancia funcional suficiente;
2. el `Gestor` puede iniciar y gestionar el objetivo dentro de su ámbito autorizado;
3. origen y destino pueden conservarse con el contexto temporal aplicable;
4. Personas previstas y efectivas pueden diferenciarse cuando resulte relevante;
5. las funciones contextuales de Personas pueden conservarse;
6. recursos previstos y utilizados pueden diferenciarse;
7. Buque, Vehiculo y Remolque pueden intervenir de forma independiente o combinada;
8. las compatibilidades necesarias se comprueban sin convertirlas en utilización efectiva;
9. Fechas previstas y efectivas permanecen diferenciadas;
10. planificación y Desplazamiento permanecen diferenciados;
11. asignación y utilización efectiva permanecen diferenciadas;
12. un Desplazamiento puede permanecer en preparación sin inventar información;
13. una modificación o reprogramación no reescribe hechos históricos;
14. una cancelación previa al inicio no crea realización efectiva;
15. una interrupción conserva los hechos ya producidos;
16. una realización parcial no se registra como realización completa;
17. la imposibilidad del traslado no implica automáticamente imposibilidad definitiva de la actividad causante;
18. los cambios de recursos provocan revisión cuando corresponda sin modificación automática;
19. las dependencias se identifican para sus procesos responsables;
20. la autorización técnica permanece diferenciada de la validez funcional;
21. `Auditoria` no sustituye el histórico funcional;
22. y el Resultado permite interpretar qué ocurrió realmente.

---

## 20. Cuestiones abiertas y estado funcional

**Estado vigente — 1.4:** base Consolidada conservada. §3.4 concreta CU-025/Pago, CU-026/obligación y CU-102/movimiento interno manual. CU-102/DA-101 y guía DA 1.0 Consolidados; guía CU 0.3 En elaboración por vista futura; no consumo o clase específica ni gasto obligatorio por traslado.

**Antecedentes del alcance consolidado anterior:**

### 20.1. Evaluación del candidato conforme a CU-000

La evaluación inicial confirma los seis criterios de identificación de §8 de `CU-000`:

1. actor externo identificable = **satisfecho: `Gestor`**;
2. Resultado funcional perseguido por el actor = **satisfecho**;
3. interacción relevante con el Sistema = **satisfecho**;
4. valor observable para el actor o parte interesada = **satisfecho**;
5. independencia tecnológica = **satisfecho**;
6. separación útil para claridad y trazabilidad = **satisfecho**.

También se ha comprobado inicialmente:

* no constituye duplicado de `CU-010`;
* no constituye duplicado de `CU-011`;
* no es una simple operación CRUD;
* no es una actividad automática interna;
* y no depende de la existencia de una clase o tabla denominada `Desplazamiento`.

Resultado:

**candidato a caso de uso = confirmado.**

**identificador reservado = `CU-012`.**

### 20.2. Granularidad

La amplitud de `PRC-012` ha sido revisada antes de crear el caso.

La documentación vigente no justifica actualmente dividir en casos independientes:

* preparación;
* validación;
* modificación;
* reprogramación;
* realización;
* cancelación;
* interrupción;
* e imposibilidad.

Todos estos recorridos conservan como núcleo la gestión del mismo Desplazamiento y su continuidad histórica.

Por tanto:

**granularidad inicial = un único `CU-012 — Gestionar un Desplazamiento`.**

### 20.3. Actor

Se establece:

**Actor principal = `Gestor`.**

No se identifica actualmente actor secundario universalmente necesario.

`Usuario` permanece como identidad de acceso cuando corresponda; las Personas participantes en el traslado permanecen como conceptos del dominio salvo que una interacción externa futura justifique otra decisión.

### 20.4. Revisión funcional §§1–10

Se ha realizado una primera revisión funcional amplia de las secciones §§1–10 contrastándolas con `CU-000` y `PRC-012`.

La revisión confirma:

* **propósito e identidad:** el objetivo permanece centrado en gestionar un Desplazamiento funcionalmente relevante y no en registrar cualquier movimiento físico;
* **granularidad:** preparación, modificación, reprogramación, realización, cancelación, interrupción e imposibilidad continúan siendo recorridos del mismo objetivo y no casos de uso independientes en el estado documental actual;
* **actor:** `Gestor` permanece como actor principal y no se identifica actor secundario universal; `Usuario` conserva su responsabilidad como identidad de acceso cuando corresponda y las Personas participantes permanecen como conceptos del dominio salvo interacción externa expresamente justificada;
* **frontera con planificación:** `CU-010` conserva la planificación y reprogramación general, mientras `CU-012` conserva el hecho operativo del traslado y su previsión/realización propias;
* **frontera con asignación:** `CU-011` conserva adecuación, disponibilidad y asignación funcional de recursos, mientras `CU-012` conserva qué recursos y combinación fueron efectivamente utilizados en el traslado;
* **disparador y precondiciones:** no se exige disponer anticipadamente de todos los datos que precisamente deben determinarse durante la interacción;
* **flujo principal:** el recorrido distingue necesidad, relevancia funcional, contexto, origen, destino, participantes, recursos, compatibilidad, temporalidad, preparación, previsión, comienzo, hechos efectivos, Resultado, histórico y dependencias;
* **alternativas:** los recorridos de preparación, modificación, reprogramación, sustitución, cancelación, incidencia, realización parcial, interrupción e imposibilidad mantienen continuidad con el mismo Desplazamiento;
* **excepciones:** la ausencia o insuficiencia de información no autoriza a inventar hechos ni convierte automáticamente una situación pendiente en error definitivo;
* **postcondiciones:** los estados alcanzables permanecen diferenciados y la realización efectiva no sobrescribe la previsión con significado histórico.

Durante esta revisión se ha detectado una precisión de clasificación necesaria: **movimiento sin relevancia funcional** se mantiene correctamente como flujo alternativo de `CU-012` y no como excepción, porque `PRC-012` establece expresamente que esta situación no constituye un error.

También se confirma que la información efectiva deberá añadirse conservando la previsión anterior cuando esta posea significado funcional, especialmente para origen, destino, Fechas, Personas, funciones y recursos.

Resultado del bloque:

**CU-012 §§1–10 = revisión funcional satisfactoria.**

**correcciones funcionales bloqueantes = 0.**

**propagación previa hacia `PRC-012`, DOM, RF o RN = no necesaria en este bloque.**

### 20.5. Estado actual

`CU-012` se crea como:

**Versión 0.1 — En elaboración.**

Antes de pasar a `En revisión` deberá realizarse la revisión funcional completa por bloques y aplicar los 48 criterios de calidad de `CU-000`.

La evaluación de representaciones derivadas se realizará únicamente después de estabilizar suficientemente el caso.

---


### 20.5. Revisión funcional — §§11–20

Se ha completado conjuntamente la revisión funcional de las secciones 11–20 contra `PRC-012`, `DOM-000` a `DOM-003`, `RF-000`, `CU-000`, `DA-000`, `DS-000`, `NOM-001`, `NOM-002`, `ARQ-000` y los casos relacionados vigentes.

#### 20.5.1. Reglas de negocio y requisitos funcionales — §§11–12

La trazabilidad directa coincide con la clasificación vigente de `PRC-012`.

Se mantienen:

**13 RN directas = 11 estructurales + 2 condicionadas.**

y:

**6 RF directos = 4 estructurales + 2 condicionados.**

Las reglas y requisitos de planificación, asignación, documentación, Normativa, Configuracion, seguridad, comunicaciones y condiciones propias de los elementos participantes permanecen contextuales cuando corresponda y no transfieren a `CU-012` la responsabilidad completa de sus procesos especializados.

No se identifica necesidad de modificar `DOM-002`, `RF-000` ni `PRC-012`.

#### 20.5.2. Procesos, Auditoria, comunicaciones y dominio — §§13–16

La revisión confirma:

* `PRC-012` permanece como proceso principal;
* `PRC-010` proporciona contexto de planificación sin quedar absorbido;
* `PRC-011` conserva adecuación, disponibilidad, asignación, sustitución y periodo de compromiso de los recursos;
* `CU-012` conserva el hecho operativo del traslado y su realización efectiva;
* los procesos académicos u operativos pueden causar un Desplazamiento sin quedar absorbidos por él;
* `PRC-014` conserva la responsabilidad de gestionar las comunicaciones derivadas;
* `PRC-016` conserva la responsabilidad sobre asignaciones de seguridad;
* `Auditoria` puede registrar actuaciones técnicas relevantes, pero no sustituye el histórico funcional;
* la necesidad de comunicar no equivale a comunicación realizada, recepción ni conocimiento;
* y la utilización de conceptos del dominio no implica automáticamente crear clases, tablas, actores, lifelines, partitions o nuevos casos de uso.

Se mantienen especialmente las fronteras:

**planificación ≠ Desplazamiento.**

**asignación ≠ Desplazamiento.**

**Recurso previsto ≠ Recurso utilizado.**

**Persona prevista ≠ participante efectivo.**

**Fecha prevista ≠ Fecha efectiva.**

**función de Persona en el Desplazamiento ≠ Rol de seguridad.**

**Auditoria ≠ histórico funcional.**

#### 20.5.3. Relaciones entre casos y representación UML — §§17–18

La relación funcional con `CU-010` y `CU-011` no justifica actualmente `<<include>>`, `<<extend>>` ni generalización.

Se mantiene un único elemento Use Case UML:

`Gestionar un Desplazamiento`

asociado al Actor canónico reutilizado:

`Gestor`.

No deberán añadirse automáticamente como actores `Usuario`, Instructor, Alumno, conductor, responsable del transporte, acompañante, personal de apoyo ni `Administrador del Sistema`.

La Documentation exacta definida en §18.2 se considera coherente con el objetivo y las fronteras funcionales del caso.

No se justifica actualmente un Use Case Diagram exclusivo para `CU-012`.

La necesidad de Activity Diagram se evalúa positivamente de forma preliminar por la existencia de:

* determinación de relevancia funcional;
* preparación y validación progresivas;
* cambios de origen, destino, Fechas, Personas y recursos;
* reprogramación;
* cancelación;
* inicio y realización efectiva;
* diferencias entre previsión y realidad;
* realización parcial;
* interrupción;
* imposibilidad;
* dependencias derivadas;
* y múltiples Resultados dependientes del recorrido.

La decisión formal y el diseño del Activity Diagram deberán realizarse conforme a `DA-000` después de completar la revisión formal del caso.

La necesidad de Sequence Diagram se evaluó posteriormente de forma independiente conforme a `DS-000` y resultó justificada, dando lugar a `DS-011 — Gestionar un Desplazamiento`.

#### 20.5.4. Criterios de aceptación y estado funcional — §§19–20

Los 22 criterios de aceptación cubren las fronteras y Resultados nucleares del caso y permiten comprobar, entre otros aspectos:

* relevancia funcional del movimiento;
* intervención del `Gestor`;
* conservación de origen y destino;
* diferencia entre Personas previstas y efectivas;
* diferencia entre recursos previstos y utilizados;
* compatibilidad;
* Fechas previstas y efectivas;
* preparación sin invención de datos;
* modificación y reprogramación sin reescritura histórica;
* cancelación sin realización ficticia;
* realización parcial;
* interrupción;
* imposibilidad;
* efectos de cambios de recursos;
* dependencias;
* autorización;
* histórico funcional;
* y Resultado.

Las decisiones de §20 permanecen coherentes:

* candidato confirmado;
* identificador `CU-012`;
* granularidad única;
* `Gestor` como actor principal;
* ausencia de actor secundario universal;
* y estado `Versión 0.1 — En elaboración`.

No quedan cuestiones funcionales abiertas que impidan iniciar la revisión formal.

### 20.6. Cierre de la revisión funcional por bloques

La revisión funcional por bloques de `CU-012` queda completada sobre §§1–20.

Resultado:

**CU-012 §§1–10 = revisión funcional satisfactoria.**

**CU-012 §§11–20 = revisión funcional satisfactoria.**

**revisión funcional §§1–20 = completada.**

**cuestiones funcionales bloqueantes = 0.**

**modificaciones necesarias en PRC/DOM/RF/RN = 0.**

**Activity Diagram = candidatura justificada preliminarmente; decisión formal pendiente conforme a `DA-000`.**

**Sequence Diagram = pendiente de evaluación independiente posterior conforme a `DS-000`.**

La siguiente fase será la revisión formal de `CU-012` conforme a los **48 criterios de calidad de §25 de `CU-000`**, en bloques amplios.



### 20.7. Revisión formal conforme a CU-000

Se inicia la revisión formal de `CU-012` contra los **48 criterios de calidad** establecidos en §25 de `CU-000 — Marco General de Casos de Uso`.

#### 20.7.1. Identidad, actores y granularidad — criterios 1–10

1. objetivo funcional reconocible = **satisfecho**; el caso persigue gestionar un Desplazamiento funcionalmente relevante y conservar la continuidad entre previsión y realización efectiva;
2. actor externo justificable = **satisfecho**; existe intervención funcional real del `Gestor`;
3. actor principal correctamente identificado = **satisfecho**; `Gestor`;
4. actores secundarios únicamente con participación externa real = **satisfecho**; no se incorpora ninguno de forma artificial;
5. actores no confundidos con clases, servicios, componentes internos ni permisos = **satisfecho**;
6. `Usuario`, funciones del dominio, Roles y Permisos diferenciados = **satisfecho**; las funciones de conductor, responsable del transporte, Instructor desplazado, acompañante o apoyo no se convierten en Roles de seguridad ni actores por mera presencia;
7. ausencia de duplicado funcional = **satisfecho**; `CU-010` conserva planificación y reprogramación, `CU-011` asignación funcional de recursos y `CU-012` el hecho operativo del traslado;
8. ausencia de casos triviales artificiales = **satisfecho**; preparar, validar, modificar, registrar, cancelar, interrumpir o determinar imposibilidad no se separan mecánicamente en casos independientes;
9. ausencia de macrocaso con objetivos independientes = **satisfecho**; planificación general, asignación completa de recursos, procesos académicos, comunicaciones, seguridad y demás procesos especializados permanecen fuera;
10. alcance suficientemente delimitado = **satisfecho**; §§3.1–3.3 distinguen expresamente inclusiones, exclusiones y fronteras funcionales.

**Resultado — criterios 1–10 = 10/10 satisfechos.**

#### 20.7.2. Comportamiento y Resultados — criterios 11–17

11. disparador coherente con el comienzo del comportamiento = **satisfecho**; la interacción comienza ante una necesidad de traslado que debe evaluarse funcionalmente;
12. precondiciones diferenciadas de pasos del flujo = **satisfecho**; se exige contexto mínimo y actor funcional, pero no se anticipan origen, destino, Fechas, participantes, recursos o planificación que deben determinarse durante la interacción;
13. flujo principal representa el recorrido ordinario = **satisfecho**; distingue necesidad, relevancia funcional, actividad causante, origen, destino, participantes, recursos, compatibilidad, temporalidad, validación, previsión, comienzo, hechos efectivos, Resultado, histórico y dependencias;
14. alternativas representan recorridos funcionales válidos = **satisfecho**; se contemplan movimiento sin relevancia funcional, preparación, modificación, reprogramación, sustitución, cancelación, incidencia, realización parcial, interrupción e imposibilidad sin perder la identidad del Desplazamiento;
15. excepciones diferenciadas de alternativas = **satisfecho**; una situación pendiente o un movimiento sin relevancia funcional no se convierte artificialmente en error, mientras que la imposibilidad de continuar una actuación concreta por falta imprescindible de información, incompatibilidad, vigencia o autorización se trata separadamente;
16. postcondiciones coherentes con los Resultados posibles = **satisfecho**; se admiten ausencia justificada de Desplazamiento, preparación, planificación/validación, modificación o reprogramación, cancelación, realización, realización parcial, interrupción, imposibilidad y situaciones pendientes;
17. Resultados funcionales comprensibles a partir de los recorridos documentados = **satisfecho**; previsión, realización efectiva, cancelación, parcialidad, interrupción e imposibilidad conservan significado propio y no se reducen a Estado, Fecha o Auditoria.

**Resultado — criterios 11–17 = 7/7 satisfechos.**

### 20.8. Resultado parcial de la revisión formal

El primer bloque formal queda cerrado con:

**criterios 1–17 = 17/17 satisfechos.**

No se identifica en este bloque:

* duplicidad funcional;
* actor artificial;
* confusión entre `Usuario`, función de dominio y Rol de seguridad;
* granularidad excesivamente fina;
* macrocaso que absorba objetivos ajenos;
* precondición utilizada como paso;
* alternativa tratada indebidamente como excepción;
* postcondición incompatible;
* ni Resultado funcional ininterpretable.

**Correcciones documentales necesarias por los criterios 1–17 = 0.**

La siguiente revisión formal abarcará conjuntamente los **criterios 18–34**, cubriendo trazabilidad con RN/RF/procesos/dominio, coherencia transversal, relaciones UML e independencia de implementación.


### 20.9. Trazabilidad, dominio y responsabilidades — criterios 18–25

18. reglas de negocio relevantes referenciadas desde su fuente responsable = **satisfecho**; se mantienen 13 RN directas —11 estructurales y 2 condicionadas— y el contexto aplicable permanece diferenciado;
19. requisitos relacionados correctamente clasificados según su relación con el caso = **satisfecho**; se mantienen 6 RF directos —4 estructurales y 2 condicionados— y los requisitos contextuales no se convierten artificialmente en responsabilidad nuclear;
20. procesos relacionados no confundidos con el propio caso = **satisfecho**; `PRC-012` permanece como proceso principal, mientras planificación, asignación de recursos, comunicaciones, seguridad y procesos académicos u operativos conservan sus responsabilidades propias;
21. conceptos del dominio conservan significado canónico = **satisfecho**; `Desplazamiento`, Recurso, Persona, Fecha, `EventoCalendario`, Estado, Resultado y demás conceptos se utilizan sin redefinirlos desde el caso de uso;
22. `Auditoria` no se convierte automáticamente en actor ni sustituye al histórico funcional = **satisfecho**;
23. comunicaciones documentadas cuando forman parte relevante del comportamiento = **satisfecho**; se identifica cuándo puede surgir una necesidad de comunicación y se mantiene su gestión completa en el proceso responsable;
24. trazabilidad suficiente para comprender por qué existe el caso = **satisfecho**; `PRC-012 — Gestionar un Desplazamiento` constituye la fuente funcional principal y se conservan las relaciones necesarias con dominio, RN y RF;
25. trazabilidad sin duplicación íntegra injustificada de otras fuentes = **satisfecho**; el caso referencia y sintetiza únicamente la información necesaria para comprender el objetivo y sus fronteras.

**Resultado — criterios 18–25 = 8/8 satisfechos.**

### 20.10. Relaciones UML e independencia — criterios 26–34

26. relaciones funcionales diferenciadas de relaciones UML = **satisfecho**; la dependencia funcional con `CU-010`, `CU-011` y otros casos no se traduce automáticamente a relaciones UML;
27. relaciones `<<include>>` únicamente con justificación funcional suficiente = **satisfecho**; no se establece ninguna actualmente;
28. relaciones `<<extend>>` únicamente con justificación funcional suficiente = **satisfecho**; no se establece ninguna actualmente;
29. secuencia temporal entre casos no convertida automáticamente en relación UML = **satisfecho**; planificación, asignación, Desplazamiento y comunicaciones pueden relacionarse temporalmente sin que ello determine `<<include>>` o `<<extend>>`;
30. ausencia de relaciones añadidas únicamente para conectar visualmente elementos = **satisfecho**;
31. independencia respecto de frameworks, base de datos, endpoints, controladores y clases técnicas = **satisfecho**; el caso permanece en nivel funcional/conceptual;
32. documentación histórica utilizada únicamente como apoyo y contraste cuando corresponda = **satisfecho**; ninguna solución histórica se adopta como vigente por procedencia;
33. ausencia de incorporación automática de identificadores, actores, relaciones o comportamientos históricos = **satisfecho**;
34. comprensión autónoma del caso activo sin depender de documentación histórica = **satisfecho**; el documento contiene propósito, actor, alcance, comportamiento, trazabilidad, fronteras y criterios suficientes para comprender el caso vigente.

**Resultado — criterios 26–34 = 9/9 satisfechos.**

### 20.11. Resultado acumulado de la revisión formal

Con los dos bloques ya revisados:

**criterios 1–17 = 17/17 satisfechos.**

**criterios 18–25 = 8/8 satisfechos.**

**criterios 26–34 = 9/9 satisfechos.**

Por tanto:

**criterios 1–34 = 34/34 satisfechos.**

**Correcciones formales pendientes detectadas hasta el criterio 34 = 0.**

No se identifica necesidad de modificar previamente `PRC-012`, DOM, RF, RN, `CU-010` o `CU-011`.

La siguiente revisión formal abarcará conjuntamente los **criterios 35–48**, cerrando evaluación UML, reutilización, correspondencia documental, evolución, índice, versión, terminología y cuestiones abiertas.


### 20.12. Evaluación UML — criterios 35–42

35. necesidad de Use Case Diagram evaluada = **satisfecho**; no se justifica actualmente un UCD exclusivo para `CU-012`, porque la asociación principal `Gestor` ↔ `Gestionar un Desplazamiento` puede reutilizarse en las vistas funcionales que correspondan sin crear una vista aislada carente de valor adicional;
36. necesidad de Activity Diagram evaluada conforme a `DA-000` = **satisfecho**; se justifica la creación posterior de `DA-011 — Gestionar un Desplazamiento` por la existencia de decisiones, preparación progresiva, modificaciones, reprogramación, cancelación, comienzo, realización efectiva, realización parcial, interrupción, imposibilidad, dependencias y Resultados dependientes del recorrido;
37. posible necesidad de Sequence Diagram evaluada conforme a `DS-000` = **satisfecho en esta fase**; existe interacción temporal potencialmente relevante entre `Gestor` y responsabilidades conceptuales de Desplazamiento, recursos, planificación, condiciones, dependencias e histórico, pero la decisión definitiva se pospone hasta disponer de `DA-011` estabilizado como fuente complementaria;
38. ausencia de DA o DS permitida cuando no aporten valor suficiente = **satisfecho**; `DA-011` se justifica por valor documental y no se fuerza anticipadamente un DS;
39. ausencia de transformación automática de elementos textuales en UML = **satisfecho**; Personas, recursos, Fechas, origen, destino, incidencias, Resultado y demás conceptos no se convierten automáticamente en actores, casos, partitions, lifelines u otros elementos;
40. reutilización de actores UML consolidados = **satisfecho**; deberá reutilizarse el Actor canónico `Gestor`;
41. reutilización del mismo Use Case UML en diferentes vistas = **satisfecho**; el elemento `Gestionar un Desplazamiento` deberá reutilizarse si aparece en más de una vista;
42. Documentation UML correspondiente al documento funcional responsable = **satisfecho**; §18.3 contiene la Documentation canónica del Use Case.

La satisfacción del criterio 37 significa que la **posible necesidad** de Sequence Diagram ha sido evaluada, no que se haya decidido crear `DS-011`. La decisión definitiva continúa gobernada por `DS-000` y deberá realizarse después de estabilizar `DA-011`.

**Resultado — criterios 35–42 = 8/8 satisfechos.**

### 20.13. Evolución y coherencia documental — criterios 43–48

43. revisión de derivados únicamente ante impacto real = **satisfecho**; `CU-012` es nuevo y no obliga a modificar casos o diagramas consolidados por mera relación funcional;
44. índice general coherente con los casos consolidados = **satisfecho**; tras completar derivados y revisión transversal final, `CU-012` puede incorporarse al índice como caso consolidado;
45. estado y versión coherentes con `NOM-001` = **satisfecho**; completadas la revisión formal, los derivados y la revisión transversal final sin cuestiones bloqueantes, el documento alcanza **Versión 1.0 — Consolidado**;
46. terminología coherente con dominio y nomenclatura vigentes = **satisfecho**; se mantienen `Desplazamiento`, Recurso, Persona, Fecha, Resultado, Estado, `Auditoria` y demás términos con su significado canónico;
47. ausencia de cuestiones abiertas que impidan comprender el comportamiento = **satisfecho**; la evaluación definitiva de un futuro DS no impide comprender ni revisar el caso de uso;
48. evolución posterior posible conservando identidad, trazabilidad y responsabilidad documental = **satisfecho**; cualquier cambio futuro deberá revisar únicamente las fuentes y derivados realmente afectados.

**Resultado — criterios 43–48 = 6/6 satisfechos.**

### 20.14. Resultado formal de la revisión

La aplicación individual de los 48 criterios de §25 de `CU-000` produce:

**criterios 1–17 = 17/17 satisfechos.**

**criterios 18–25 = 8/8 satisfechos.**

**criterios 26–34 = 9/9 satisfechos.**

**criterios 35–42 = 8/8 satisfechos.**

**criterios 43–48 = 6/6 satisfechos.**

Por tanto:

**revisión formal = 48/48 criterios satisfechos.**

**cuestiones funcionales bloqueantes = 0.**

**correcciones documentales pendientes del CU = 0.**

**modificaciones necesarias en PRC/DOM/RF/RN = 0.**

**Use Case Diagram exclusivo = no justificado actualmente.**

**Activity Diagram = justificado; se reserva `DA-011 — Gestionar un Desplazamiento`.**

**Sequence Diagram = justificado y materializado como `DS-011 — Gestionar un Desplazamiento`.**

### 20.15. Estado después de la revisión formal

Completadas:

* revisión funcional §§1–20;
* revisión formal 48/48;
* evaluación de actor y granularidad;
* evaluación de relaciones UML;
* evaluación independiente inicial de UCD, DA y DS;
* y comprobación de ausencia de cuestiones bloqueantes,

las condiciones que mantenían `CU-012` en revisión han quedado satisfechas:

1. `DA-011 — Gestionar un Desplazamiento` ha sido construido, revisado materialmente y supera 43/43 criterios de `DA-000`;
2. `DS-011 — Gestionar un Desplazamiento` ha sido construido, revisado y consolidado;
3. se ha completado la revisión global y transversal de la unidad `CU-012 ↔ DA-011 ↔ DS-011`;
4. el contraste con `PRC-012`, `DOM-002`, `RF-000`, RN vigentes, `NOM-001`, `NOM-002`, `NOM-004` y `ARQ-000` no identifica contradicciones funcionales ni UML bloqueantes;
5. se mantienen las fronteras planificación ≠ Desplazamiento, asignación ≠ Desplazamiento, previsión ≠ realización efectiva y `Auditoria` ≠ histórico funcional;
6. no se requieren modificaciones adicionales en PRC, DOM, RF o RN.

Por tanto:

**revisión formal = 48/48 criterios satisfechos.**

**revisión transversal final = satisfactoria.**

**cuestiones funcionales bloqueantes = 0.**

**propagación funcional correctiva pendiente = 0.**

**`CU-012 — Gestionar un Desplazamiento` queda establecido como Versión 1.0 — Consolidado.**

La consolidación no impide evolución posterior. Cualquier cambio futuro deberá revisar únicamente las fuentes, derivados y representaciones realmente afectados.

**Fin de CU-012 — Versión 1.0 — Consolidado.**
