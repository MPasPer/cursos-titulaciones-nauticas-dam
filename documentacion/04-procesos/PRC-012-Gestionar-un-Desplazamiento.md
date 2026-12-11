# PRC-012 — Gestionar un Desplazamiento

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Gestionar un Desplazamiento |
| **Identificador** | `PRC-012` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-22 |
| **Última revisión** | 2026-08-24 |
| **Descripción** | Define el proceso mediante el que se identifica, prepara, valida, desarrolla, revisa y conserva un traslado funcionalmente relevante de Personas o recursos entre un origen y un destino. |
| **Documentos relacionados** | `PRC-000` · `PRC-004` · `PRC-006` · `PRC-010` · `PRC-011` · `PRC-013` · `PRC-014` · `PRC-015` · `PRC-016` · `PRC-017` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Desplazamiento, origen, destino, Persona, Recurso, Buque, Vehiculo, Remolque, Fecha, planificación, traslado |

---

## Índice

1. [Propósito](#1-propósito)
2. [Alcance](#2-alcance)
3. [Objetivo del proceso](#3-objetivo-del-proceso)
4. [Inicio](#4-inicio)
5. [Resultado](#5-resultado)
6. [Participantes](#6-participantes)
7. [Información y conceptos implicados](#7-información-y-conceptos-implicados)
8. [Actividades principales](#8-actividades-principales)
9. [Decisiones y condiciones](#9-decisiones-y-condiciones)
10. [Excepciones](#10-excepciones)
11. [Requisitos funcionales relacionados](#11-requisitos-funcionales-relacionados)
12. [Reglas de negocio relacionadas](#12-reglas-de-negocio-relacionadas)
13. [Procesos relacionados](#13-procesos-relacionados)
14. [Trazabilidad e histórico funcional](#14-trazabilidad-e-histórico-funcional)
15. [Resultado consolidado del proceso](#15-resultado-consolidado-del-proceso)
16. [Referencias](#16-referencias)

---

## 1. Propósito

El propósito de `PRC-012` es describir el recorrido funcional mediante el que se gestiona un Desplazamiento cuando resulte necesario trasladar Personas o recursos entre un origen y un destino y dicho traslado tenga relevancia para el dominio.

`PRC-012` deberá permitir representar el Desplazamiento como un hecho funcional propio cuando sea necesario conservar información suficiente para interpretar:

* por qué se produce;
* desde dónde se realiza;
* hacia dónde se dirige;
* qué Personas participan;
* qué recursos intervienen;
* qué función desempeña cada elemento cuando resulte relevante;
* qué Fechas delimitan o describen el traslado;
* qué actividad lo origina;
* qué planificación se encuentra relacionada;
* qué compatibilidades o restricciones resultan aplicables;
* qué Estado presenta;
* qué cambios se producen durante su gestión;
* y cuál fue finalmente su resultado funcional.

El Desplazamiento deberá mantenerse diferenciado de un simple movimiento físico carente de relevancia funcional.

Por tanto:

**movimiento físico**

no equivale necesariamente a

**Desplazamiento**.

Solo deberá representarse mediante `Desplazamiento` cuando resulte necesario conservar el traslado como hecho propio del dominio por afectar a:

* una actividad;
* una Persona;
* un Recurso;
* una asignación;
* una planificación;
* una obligación organizativa;
* una necesidad logística;
* un hecho histórico;
* o cualquier otra circunstancia con relevancia funcional.

La existencia de un Desplazamiento deberá permitir relacionar, según corresponda:

**origen**

→ lugar desde el que comienza el traslado;

**destino**

→ lugar al que se dirige;

**actividad causante**

→ hecho funcional que origina o justifica el traslado;

**Personas participantes**

→ Personas que intervienen en el Desplazamiento;

**recursos**

→ elementos materiales o funcionales utilizados o trasladados;

**funciones**

→ responsabilidad o participación concreta de cada elemento cuando resulte necesario;

**Fechas**

→ hechos temporales funcionales asociados al traslado;

**planificación**

→ organización temporal prevista cuando exista;

**Estado**

→ situación funcional del Desplazamiento cuando resulte necesario expresarla;

**resultado efectivo**

→ lo que finalmente ocurrió respecto del traslado previsto.

`PRC-012` deberá mantener especialmente diferenciados:

**Desplazamiento**

→ hecho funcional de traslado entre origen y destino;

**planificación del Desplazamiento**

→ organización temporal prevista del traslado;

**asignación de recursos**

→ vinculación funcional de recursos necesarios para realizarlo;

**participación**

→ intervención de Personas o elementos en el traslado;

**utilización efectiva**

→ empleo real de los recursos durante el Desplazamiento;

**movimiento físico**

→ cambio material de ubicación que podrá carecer de relevancia funcional propia.

Un Desplazamiento podrá requerir planificación.

Un Desplazamiento podrá requerir recursos.

Un Desplazamiento podrá requerir Personas.

Un Desplazamiento podrá verse afectado por cambios de planificación o asignación.

Sin embargo, ninguno de estos hechos deberá sustituir al propio Desplazamiento.

Por tanto:

**planificación**

no equivale a

**Desplazamiento**;

**asignación de Recurso**

no equivale a

**Desplazamiento**;

**participación de Persona**

no equivale a

**Desplazamiento**;

y

**EventoCalendario**

no equivale a

**Desplazamiento**.

El Desplazamiento podrá disponer de planificación propia mediante `EventoCalendario`, pero la planificación deberá conservarse como un hecho distinto del traslado que organiza.

Del mismo modo, los recursos utilizados para realizar el Desplazamiento deberán validarse y asignarse mediante las responsabilidades propias de `PRC-011`, sin convertir dicha asignación en sustituto del Desplazamiento.

La gestión deberá conservar información suficiente para poder interpretar posteriormente, cuando resulte necesario:

* qué traslado estaba previsto;
* qué traslado se realizó;
* qué Personas participaron;
* qué recursos se utilizaron;
* qué elementos fueron transportados;
* qué origen y destino resultaban aplicables;
* qué cambios se produjeron;
* y cuál fue el contexto funcional del Desplazamiento.

---

## 2. Alcance

### 2.1. Incluye

`PRC-012` incluye funcionalmente:

* identificar la necesidad de un Desplazamiento;
* determinar si un movimiento debe conservarse como hecho funcional propio;
* identificar la actividad o necesidad que lo origina;
* determinar el origen;
* determinar el destino;
* identificar las Personas que deban participar;
* identificar los recursos necesarios;
* identificar los elementos que deban ser transportados;
* determinar las funciones de las Personas participantes cuando resulte necesario;
* determinar las funciones de otros elementos cuando tengan relevancia;
* identificar Fechas funcionales;
* establecer o utilizar la planificación relacionada;
* coordinar el Desplazamiento con `EventoCalendario` cuando exista planificación;
* considerar la duración prevista;
* considerar los periodos de compromiso de los recursos;
* considerar compatibilidades técnicas y funcionales;
* comprobar restricciones aplicables;
* considerar disponibilidad de recursos;
* considerar disponibilidad de Personas cuando resulte necesario;
* considerar la relación con asignaciones realizadas mediante `PRC-011`;
* considerar la relación con la actividad causante;
* revisar el Desplazamiento cuando cambien sus condiciones;
* registrar cambios de origen o destino cuando proceda;
* registrar cambios de Personas o recursos;
* registrar cambios de Fechas;
* diferenciar previsión y realización efectiva;
* conservar el Estado cuando resulte funcionalmente necesario;
* conservar el histórico del Desplazamiento;
* y mantener la trazabilidad necesaria para reconstruir su contexto posteriormente.

El Desplazamiento podrá estar relacionado con actividades de distinta naturaleza.

Podrá producirse, entre otras situaciones, para:

* trasladar un Buque;
* trasladar un Instructor;
* trasladar Personal;
* trasladar Alumnos cuando exista una necesidad funcional que deba conservarse;
* desplazar un Vehiculo;
* desplazar un Remolque;
* transportar equipamiento;
* transportar documentación o material;
* acudir a una Practica;
* acudir a una actividad relacionada con Examen;
* acudir a una inspección;
* acudir a mantenimiento;
* realizar una actividad logística;
* o atender cualquier otra necesidad funcional admitida por el dominio.

El mismo Desplazamiento podrá involucrar simultáneamente:

* Personas;
* Buque;
* Vehiculo;
* Remolque;
* equipamiento;
* otros recursos;
* y otros elementos transportados.

La existencia de varios elementos dentro de un mismo traslado no deberá implicar que todos desempeñen la misma función.

---

### 2.2. No incluye

`PRC-012` no incluye por sí mismo:

* crear o preparar completamente un Acta;
* incorporar un Alumno a un Acta;
* realizar una Practica;
* gestionar una convocatoria de Examen;
* determinar Resultados académicos;
* asignar funcionalmente todos los recursos necesarios para la actividad;
* validar completamente la naturaleza propia de cada Recurso;
* modificar artificialmente las condiciones de un Recurso para hacerlo utilizable;
* mantener la base física de un Buque como responsabilidad independiente;
* gestionar completamente la planificación temporal de la actividad causante;
* gestionar completamente las comunicaciones derivadas del Desplazamiento;
* acreditar requisitos mediante evidencia;
* gestionar obligaciones económicas o Pagos;
* gestionar asignaciones de seguridad;
* emitir un Titulo;
* cerrar un Acta;
* ni sustituir los procesos especializados correspondientes.

Cuando `PRC-012` necesite información de otros procesos deberá utilizarla sin asumir sus responsabilidades completas.

En particular:

* `PRC-010` deberá conservar la responsabilidad sobre la planificación y reprogramación;
* `PRC-011` deberá conservar la responsabilidad sobre la validación y asignación funcional de recursos;
* los procesos académicos deberán conservar sus hechos propios;
* los procesos documentales deberán conservar la acreditación;
* los procesos de comunicación deberán gestionar las comunicaciones;
* y los procesos especializados deberán conservar las responsabilidades de sus respectivos conceptos.

---

### 2.3. Frontera entre movimiento físico y Desplazamiento

No todo movimiento físico deberá representarse como Desplazamiento.

Deberá existir relevancia funcional suficiente para justificar su conservación como hecho del dominio.

Podrá existir dicha relevancia cuando el traslado necesite conservar alguno de los siguientes elementos:

* origen;
* destino;
* Fecha;
* duración;
* actividad causante;
* participantes;
* recursos;
* funciones;
* compatibilidades;
* planificación;
* Estado;
* resultado;
* incidencias;
* histórico;
* o cualquier otra información necesaria para interpretar el hecho.

Por ejemplo, un cambio incidental de ubicación sin efecto funcional podrá no requerir un Desplazamiento.

En cambio, el traslado de:

* un Buque para realizar una Practica;
* un Instructor para acudir a una actividad;
* Personas que deban participar funcionalmente en un traslado;
* un Vehiculo o Remolque necesario para transportar un Buque;
* o recursos que deban quedar comprometidos durante un periodo determinado

podrá requerir la existencia de un Desplazamiento cuando resulte necesario conservar dicho hecho.

Por tanto:

**existencia de movimiento**

no implica automáticamente

**existencia de Desplazamiento**.

---

### 2.4. Frontera con la planificación

`PRC-012` deberá mantenerse diferenciado de `PRC-010`.

`PRC-010` organiza temporalmente una actividad o hecho planificable.

`PRC-012` conserva y gestiona el hecho funcional de traslado.

Un Desplazamiento podrá disponer de planificación propia.

Dicha planificación podrá representar mediante `EventoCalendario`, según corresponda:

* Fecha;
* hora;
* duración;
* participantes;
* recursos;
* lugar;
* dependencias;
* y demás información operativa.

Sin embargo:

**EventoCalendario**

no equivale a

**Desplazamiento**.

La eliminación, cancelación o modificación de una planificación no deberá eliminar automáticamente el Desplazamiento cuando este conserve significado funcional propio.

De igual forma, la modificación de la actividad principal deberá provocar la revisión del Desplazamiento cuando resulte afectado, pero no deberá modificarlo automáticamente.

La revisión deberá determinar el efecto real sobre:

* origen;
* destino;
* Fechas;
* duración;
* participantes;
* recursos;
* compatibilidades;
* y demás condiciones relacionadas.

---

### 2.5. Frontera con la asignación de recursos

`PRC-012` deberá mantenerse diferenciado de `PRC-011`.

`PRC-011` identifica, valida y asigna los recursos necesarios para una actividad durante el periodo completo en el que deban permanecer comprometidos.

`PRC-012` gestiona el traslado funcionalmente relevante.

Por tanto:

**asignación de Recurso**

no equivale a

**Desplazamiento**.

Un Desplazamiento podrá necesitar recursos como:

* Buque;
* Vehiculo;
* Remolque;
* Personal;
* Instructor;
* equipamiento;
* u otros elementos.

La utilización de dichos elementos deberá respetar sus condiciones específicas.

Cuando sea necesaria una asignación funcional deberá intervenir `PRC-011`.

`PRC-012` podrá utilizar la asignación existente para determinar:

* qué recursos participan;
* durante qué periodo permanecen comprometidos;
* qué compatibilidades deben respetarse;
* y qué restricciones afectan al traslado.

La existencia de una asignación no deberá crear automáticamente un Desplazamiento.

De igual forma, la existencia de un Desplazamiento no deberá implicar que todos los recursos relacionados hayan sido asignados válidamente.

---

### 2.6. Frontera entre recurso utilizado y elemento transportado

Dentro de un Desplazamiento deberá poder diferenciarse, cuando resulte necesario:

**Recurso utilizado para realizar el traslado**

y

**elemento transportado durante el traslado**.

Por ejemplo:

* un Vehiculo podrá utilizarse como Recurso;
* un Remolque podrá utilizarse como Recurso;
* un Buque podrá ser el elemento transportado;
* una Persona podrá participar como conductor;
* otra Persona podrá participar como acompañante;
* y un Instructor podrá desplazarse como participante por necesidades de una actividad.

Un mismo elemento podrá asumir diferentes funciones según el contexto.

Por tanto, el hecho de aparecer relacionado con el Desplazamiento no deberá determinar automáticamente qué función desempeña.

Cuando dicha función resulte relevante deberá poder conservarse explícitamente.

---

### 2.7. Frontera con la participación de Personas

Una Persona podrá formar parte de un Desplazamiento cuando su participación tenga relevancia funcional.

Podrá intervenir, entre otras funciones, como:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* Personal de apoyo;
* participante de la actividad;
* u otra función admitida.

La participación de una Persona en el Desplazamiento deberá mantenerse diferenciada de:

* su identidad;
* sus relaciones organizativas;
* su condición de Instructor;
* su condición de Alumno;
* su condición de Personal;
* su eventual asignación como Recurso;
* y sus Roles o Permisos de seguridad.

La participación en un Desplazamiento no deberá otorgar automáticamente ninguna de dichas condiciones.

---

### 2.8. Frontera entre previsión y realización efectiva

El Desplazamiento previsto y el Desplazamiento efectivamente realizado deberán poder mantenerse diferenciados cuando exista relevancia funcional.

Podrán diferir:

* origen previsto y origen efectivo;
* destino previsto y destino efectivo;
* Fecha prevista y Fecha efectiva;
* duración prevista y duración efectiva;
* Personas previstas y participantes efectivos;
* recursos previstos y recursos utilizados;
* ruta prevista y circunstancias reales cuando dicha información sea relevante;
* o cualquier otra condición.

La realización efectiva no deberá modificar retrospectivamente la información histórica necesaria para interpretar qué estaba previsto.

Del mismo modo, la información prevista no deberá utilizarse como sustituto automático de lo que realmente ocurrió.

---

### 2.9. Frontera con la actividad causante

Un Desplazamiento podrá originarse por una actividad concreta.

Podrá estar relacionado, según corresponda, con:

* Acta;
* ActaPractica;
* Practica;
* actividad relacionada con Examen;
* mantenimiento;
* inspección;
* actividad logística;
* actividad administrativa;
* u otro hecho funcional.

La relación con la actividad causante deberá permitir interpretar por qué se produce el Desplazamiento.

Sin embargo:

**actividad causante**

no equivale a

**Desplazamiento**.

La modificación, cancelación o finalización de la actividad deberá provocar la revisión del Desplazamiento cuando resulte afectado.

No deberá eliminarlo o modificarlo automáticamente cuando el Desplazamiento conserve relevancia histórica propia.

---

### 2.10. Frontera con BuqueBase

Cuando el lugar desde el que parte o al que debe regresar un Buque dependa de su base física, deberá utilizarse `BuqueBase` conforme a las reglas del dominio.

`BuqueBase` podrá proporcionar información necesaria para determinar:

* origen;
* destino;
* preparación;
* disponibilidad;
* logística;
* duración;
* periodo de compromiso;
* y necesidad de transporte.

La relación organizativa entre Centro y Buque no deberá utilizarse como sustituto de `BuqueBase`.

El Desplazamiento deberá utilizar la base que resulte funcionalmente aplicable sin asumir la responsabilidad de mantener el histórico de bases del Buque.

---

### 2.11. Frontera con la compatibilidad técnica

Cuando un Desplazamiento implique transportar un Buque utilizando Remolque y Vehiculo deberá comprobarse la compatibilidad correspondiente.

Podrán resultar relevantes:

* dimensiones;
* pesos;
* capacidades;
* características técnicas;
* autorizaciones;
* Documentos;
* mantenimiento;
* y demás condiciones exigibles.

La existencia de compatibilidad no deberá implicar:

* asignación;
* realización del Desplazamiento;
* ni utilización efectiva del conjunto.

La compatibilidad constituye una condición necesaria cuando resulte aplicable, pero deberá mantenerse diferenciada del hecho del traslado.

---

### 2.12. Principio de alcance

El alcance de `PRC-012` deberá interpretarse conforme al siguiente principio:

**un Desplazamiento representa un traslado funcionalmente relevante de Personas o recursos entre un origen y un destino y deberá conservar su identidad propia respecto de la planificación, la asignación de recursos, la participación y la utilización efectiva.**

Por tanto:

* no todo movimiento físico constituye Desplazamiento;
* origen y destino deberán interpretarse funcionalmente;
* actividad causante y Desplazamiento no son el mismo hecho;
* planificación no equivale a Desplazamiento;
* `EventoCalendario` no equivale a Desplazamiento;
* asignación de Recurso no equivale a Desplazamiento;
* participación de Persona no equivale automáticamente a asignación de Recurso;
* Recurso utilizado no equivale necesariamente a elemento transportado;
* previsión no equivale a realización efectiva;
* compatibilidad no equivale a utilización efectiva;
* y los cambios posteriores no deberán reescribir automáticamente el histórico del traslado.

---

### 2.13. Aplicabilidad de la gestión de Desplazamientos

La gestión de Desplazamientos como hechos funcionales propios del Sistema podrá constituir una funcionalidad configurable cuando así lo establezcan las reglas aplicables.

Cuando dicha funcionalidad sea configurable deberá determinarse, mediante la Configuracion efectiva de la Empresa, si la gestión de Desplazamientos se encuentra habilitada.

Cuando se encuentre habilitada, `PRC-012` deberá utilizarse para representar y conservar los traslados que tengan relevancia funcional suficiente conforme a este proceso.

Cuando se encuentre deshabilitada, la existencia de un movimiento físico real no deberá provocar por sí sola la creación artificial de un Desplazamiento en el Sistema.

La deshabilitación no deberá interpretarse como:

* inexistencia del movimiento físico;
* inexistencia de Personas o recursos trasladados;
* inexistencia de necesidades logísticas reales;
* satisfacción automática de condiciones necesarias para realizar el traslado;
* desaparición de requisitos normativos, documentales o de seguridad;
* eliminación de Desplazamientos históricos;
* ni modificación de hechos ya consolidados.

Los procesos que originen una necesidad de traslado deberán conservar los hechos pertenecientes a su propio ámbito aunque la Empresa no gestione el Desplazamiento como hecho funcional independiente.

La posibilidad de deshabilitar esta funcionalidad deberá estar expresamente admitida conforme a `RN-CFG-008` y `RF-CFG-004`.

---

## 3. Objetivo del proceso

El objetivo de `PRC-012` es establecer un mecanismo funcional coherente para gestionar un traslado relevante de Personas o recursos entre un origen y un destino.

El proceso deberá permitir que todo Desplazamiento funcionalmente relevante pueda interpretarse mediante información suficiente sobre:

* causa;
* origen;
* destino;
* Fechas;
* planificación;
* participantes;
* funciones;
* recursos;
* elementos transportados;
* compatibilidades;
* restricciones;
* Estado;
* cambios;
* realización efectiva;
* e histórico.

El proceso deberá garantizar que un Desplazamiento:

* responda a una necesidad funcional identificable;
* disponga de origen cuando resulte necesario;
* disponga de destino cuando resulte necesario;
* pueda relacionarse con la actividad que lo origina;
* pueda disponer de Fechas funcionales;
* pueda disponer de planificación sin confundirse con ella;
* pueda relacionarse con Personas;
* permita determinar sus funciones cuando sean relevantes;
* pueda relacionarse con recursos;
* respete la validación y asignación de dichos recursos;
* considere la compatibilidad técnica cuando resulte necesaria;
* considere las condiciones específicas de los elementos participantes;
* pueda revisarse cuando cambien las circunstancias;
* permita diferenciar información prevista e información efectiva;
* conserve la trazabilidad necesaria;
* y mantenga su significado histórico aunque posteriormente cambien sus condiciones relacionadas.

`PRC-012` deberá permitir responder, según el contexto, a cuestiones como:

* qué necesidad origina el Desplazamiento;
* qué actividad lo causa;
* desde qué origen debe realizarse;
* hacia qué destino;
* cuándo debe comenzar;
* cuándo debe finalizar;
* cuánto tiempo deberá durar;
* qué Personas deben participar;
* qué función desempeña cada Persona;
* qué recursos son necesarios;
* qué elemento debe transportarse;
* qué Vehiculo se utilizará;
* qué Remolque se utilizará;
* qué Buque debe transportarse;
* qué compatibilidades deben comprobarse;
* qué planificación se encuentra asociada;
* si existe conflicto con otras actividades o compromisos;
* qué cambios se han producido;
* qué estaba previsto;
* qué ocurrió efectivamente;
* y qué información debe conservarse para interpretar posteriormente el traslado.

`PRC-012` deberá mantener diferenciados al menos los siguientes niveles:

**necesidad de traslado**

→ motivo funcional que hace necesario mover Personas o recursos;

**Desplazamiento**

→ hecho funcional que representa el traslado entre origen y destino;

**planificación**

→ organización temporal prevista del traslado;

**participación**

→ intervención de Personas u otros elementos dentro del Desplazamiento;

**asignación de recursos**

→ vinculación funcional de recursos necesarios para realizarlo;

**compatibilidad**

→ condición necesaria para poder combinar válidamente determinados elementos;

**realización efectiva**

→ traslado que finalmente se produjo;

**histórico**

→ información necesaria para interpretar tanto lo previsto como lo realmente ocurrido.

El objetivo final será disponer de un Desplazamiento:

* identificable;
* funcionalmente justificado;
* relacionado con su origen y destino;
* temporalmente interpretable;
* coordinado con sus participantes y recursos;
* compatible con las restricciones aplicables;
* diferenciado de su planificación;
* diferenciado de las asignaciones de recursos;
* trazable;
* y conservado sin modificar retroactivamente los hechos históricos producidos.

---

## 4. Inicio

### 4.1. Condición general de inicio

`PRC-012` se inicia cuando se identifica la necesidad de trasladar una o varias Personas, recursos u otros elementos entre un origen y un destino y dicho traslado posee relevancia funcional suficiente para ser gestionado como Desplazamiento.

La necesidad podrá surgir antes de que exista una planificación completa.

También podrá surgir como consecuencia de:

* una actividad ya planificada;
* una asignación de recursos;
* una modificación de planificación;
* una sustitución de Recurso;
* un cambio de lugar;
* una necesidad logística;
* una incidencia;
* o cualquier otro hecho funcional que requiera un traslado.

La identificación de la necesidad no deberá implicar automáticamente que exista un Desplazamiento válido.

Antes de consolidarlo deberá determinarse que el movimiento necesita conservarse como hecho funcional propio.

---

### 4.2. Inicio derivado de una actividad

Una actividad podrá originar la necesidad de uno o varios Desplazamientos.

Podrá ocurrir cuando:

* una Persona deba acudir a un lugar distinto de aquel en el que se encuentra;
* un Recurso deba trasladarse hasta el lugar de la actividad;
* un Buque deba desplazarse desde su base;
* un Buque deba transportarse mediante Vehiculo y Remolque;
* deba trasladarse equipamiento;
* deban trasladarse varias Personas o recursos conjuntamente;
* sea necesario realizar un traslado previo a la actividad;
* sea necesario realizar un traslado posterior;
* o exista cualquier otra necesidad logística funcionalmente relevante.

La actividad causante deberá mantenerse diferenciada del Desplazamiento.

Una misma actividad podrá originar:

* ningún Desplazamiento;
* un único Desplazamiento;
* o varios Desplazamientos.

De igual forma, no deberá suponerse que todos los participantes o recursos de una actividad forman parte del mismo Desplazamiento.

---

### 4.3. Inicio derivado de la planificación

`PRC-010` podrá identificar la necesidad de gestionar un Desplazamiento durante la planificación o reprogramación de una actividad.

La planificación podrá aportar información sobre:

* actividad;
* lugar;
* Fechas;
* duración;
* participantes;
* recursos;
* dependencias;
* y demás circunstancias relevantes.

Cuando de dicha información se deduzca que Personas o recursos deben trasladarse entre un origen y un destino, deberá determinarse si procede iniciar o revisar `PRC-012`.

La planificación no deberá crear automáticamente el Desplazamiento.

`PRC-012` deberá determinar su contexto funcional propio.

Una reprogramación podrá provocar:

* creación de una nueva necesidad de Desplazamiento;
* revisión de uno existente;
* modificación funcional del traslado previsto;
* necesidad de otro Desplazamiento;
* o desaparición de la necesidad futura.

No deberá modificar retroactivamente Desplazamientos ya realizados.

---

### 4.4. Inicio derivado de la asignación o sustitución de un Recurso

`PRC-011` podrá identificar que un Recurso asignado necesita trasladarse.

Podrá producirse, entre otros casos, cuando se asigne:

* Buque;
* Vehiculo;
* Remolque;
* Instructor;
* Personal;
* equipamiento;
* u otro Recurso cuya utilización requiera traslado.

La asignación podrá proporcionar información sobre:

* Recurso;
* actividad;
* función;
* periodo de compromiso;
* disponibilidad;
* lugar;
* compatibilidad;
* y demás condiciones aplicables.

Cuando el Recurso necesite un traslado funcionalmente relevante deberá iniciarse o revisarse `PRC-012`.

Una sustitución de Recurso podrá requerir revisar:

* origen;
* destino;
* Personas;
* Vehiculo;
* Remolque;
* Buque;
* Fechas;
* duración;
* compatibilidades;
* y periodo de compromiso.

La sustitución no deberá modificar automáticamente el Desplazamiento.

Deberá determinarse el efecto real de la nueva asignación.

---

### 4.5. Inicio derivado de un cambio de lugar

Un cambio del lugar relacionado con una actividad podrá crear, modificar o eliminar una necesidad futura de Desplazamiento.

Deberá revisarse, cuando corresponda:

* origen;
* destino;
* distancia funcional;
* Fechas;
* duración;
* recursos;
* Personas;
* compatibilidades;
* planificación;
* y demás condiciones afectadas.

El cambio de lugar no deberá modificar automáticamente el Desplazamiento.

Si el traslado ya se hubiera producido, el nuevo lugar no deberá reinterpretar retroactivamente su origen o destino histórico.

---

### 4.6. Inicio derivado de la base de un Buque

Cuando un Buque deba participar en una actividad realizada fuera de su base aplicable podrá surgir una necesidad de Desplazamiento.

La determinación deberá utilizar la información correspondiente de `BuqueBase`.

Podrá resultar necesario considerar:

* base aplicable;
* lugar de la actividad;
* Fecha;
* periodo de compromiso;
* necesidad de transporte;
* Vehiculo;
* Remolque;
* Personas;
* y demás condiciones logísticas.

La existencia de una base distinta del lugar de la actividad no deberá implicar automáticamente que exista un Desplazamiento.

Deberá determinarse si el movimiento correspondiente posee relevancia funcional.

---

### 4.7. Inicio derivado de una incidencia

Una incidencia podrá provocar la creación o revisión de un Desplazamiento.

Podrán producir esta situación, entre otras:

* avería de Vehiculo;
* avería de Remolque;
* indisponibilidad de Buque;
* indisponibilidad de una Persona;
* incompatibilidad sobrevenida;
* pérdida de vigencia de una condición necesaria;
* cambio de origen;
* cambio de destino;
* retraso;
* cancelación de actividad;
* modificación de Fecha;
* imposibilidad de acceso;
* necesidad de sustituir un Recurso;
* o cualquier otra circunstancia que afecte al traslado.

La incidencia deberá evaluarse conforme a su efecto real.

No toda incidencia deberá provocar:

* cancelación;
* sustitución;
* nueva planificación;
* ni creación de un nuevo Desplazamiento.

---

### 4.8. Información mínima para iniciar la gestión

La gestión podrá comenzar con información incompleta cuando todavía se esté preparando el Desplazamiento.

Deberá existir, como mínimo, una necesidad funcional identificable de traslado.

Durante la preparación deberán poder determinarse progresivamente, cuando correspondan:

* actividad causante;
* origen;
* destino;
* Personas;
* recursos;
* elementos transportados;
* funciones;
* Fechas;
* duración;
* planificación;
* compatibilidades;
* restricciones;
* y demás condiciones necesarias.

La ausencia inicial de alguno de estos datos no deberá obligar a inventar información ni a considerar válido un Desplazamiento todavía incompleto.

---

### 4.9. Criterio de inicio

El inicio de `PRC-012` deberá interpretarse conforme al siguiente principio:

**la necesidad de trasladar Personas o recursos podrá iniciar la evaluación de un Desplazamiento, pero solo deberá consolidarse como hecho funcional cuando el movimiento posea relevancia suficiente para el dominio.**

Por tanto:

* necesidad de traslado no equivale todavía a realización;
* planificación no equivale a Desplazamiento;
* asignación no equivale a Desplazamiento;
* cambio de lugar no implica automáticamente Desplazamiento;
* diferencia entre base y lugar no implica automáticamente Desplazamiento;
* y una incidencia deberá provocar revisión antes de determinar sus consecuencias.

---

## 5. Resultado

### 5.1. Resultado general

`PRC-012` podrá producir como resultado:

* Desplazamiento preparado;
* Desplazamiento planificado;
* Desplazamiento validado;
* Desplazamiento modificado;
* Desplazamiento reprogramado;
* Desplazamiento realizado;
* Desplazamiento parcialmente realizado;
* Desplazamiento cancelado;
* Desplazamiento imposible;
* necesidad de revisar recursos;
* necesidad de revisar planificación;
* necesidad de comunicación;
* necesidad de actuación adicional;
* o conservación histórica de un Desplazamiento ya finalizado.

El resultado deberá representar lo que funcionalmente haya ocurrido sin inferir hechos que no se hayan producido.

---

### 5.2. Resultado de preparación

Cuando exista una necesidad válida de traslado pero todavía no se hayan completado todas sus condiciones, el Desplazamiento podrá permanecer en preparación.

Podrán encontrarse pendientes:

* origen definitivo;
* destino definitivo;
* Fechas;
* Personas;
* recursos;
* Vehiculo;
* Remolque;
* compatibilidades;
* planificación;
* autorizaciones;
* Documentos;
* u otras condiciones.

La existencia de un Desplazamiento en preparación no deberá implicar que pueda realizarse.

---

### 5.3. Resultado de planificación

Cuando el Desplazamiento disponga de organización temporal suficiente podrá considerarse planificado en el sentido que corresponda al dominio.

Podrá disponer de `EventoCalendario` propio.

La planificación podrá contener:

* Fecha prevista de inicio;
* Fecha prevista de finalización;
* duración;
* origen;
* destino;
* participantes previstos;
* recursos previstos;
* y demás información organizativa.

La planificación no deberá implicar realización.

---

### 5.4. Resultado de validación

Antes de realizar el Desplazamiento deberán poder comprobarse las condiciones necesarias cuando resulten aplicables.

La validación podrá considerar:

* origen;
* destino;
* Fechas;
* disponibilidad;
* Personas;
* recursos;
* asignaciones;
* compatibilidades;
* vigencias;
* Documentos;
* mantenimiento;
* restricciones;
* y demás condiciones exigibles.

Un Desplazamiento validado no deberá considerarse realizado únicamente por haber superado dichas comprobaciones.

---

### 5.5. Resultado de realización

Cuando el traslado se produzca deberá poder conservarse su realización efectiva cuando tenga relevancia funcional.

Deberá poder determinarse, según corresponda:

* origen efectivo;
* destino efectivo;
* Fecha efectiva de inicio;
* Fecha efectiva de finalización;
* Personas participantes;
* recursos utilizados;
* elementos transportados;
* funciones efectivamente desempeñadas;
* incidencias;
* cambios respecto de la previsión;
* y demás información necesaria para reconstruir el hecho.

La realización efectiva deberá mantenerse diferenciada de la planificación previa.

---

### 5.6. Resultado de realización parcial

Podrá existir realización parcial cuando el Desplazamiento previsto no llegue a completarse en las condiciones inicialmente establecidas.

Podrá ocurrir, por ejemplo, cuando:

* se inicie pero no se alcance el destino previsto;
* solo se traslade una parte de los elementos;
* alguna Persona prevista no participe;
* algún Recurso previsto no sea utilizado;
* se produzca un cambio de destino;
* se interrumpa el traslado;
* o exista cualquier otra desviación funcionalmente relevante.

La realización parcial no deberá registrarse automáticamente como realización completa ni como simple cancelación.

Deberá conservarse el hecho realmente producido.

---

### 5.7. Resultado de modificación

Un Desplazamiento pendiente podrá modificarse cuando cambien sus condiciones.

Podrán modificarse:

* origen;
* destino;
* Fechas;
* duración;
* Personas;
* funciones;
* recursos;
* elementos transportados;
* planificación;
* o demás circunstancias.

La modificación deberá conservar el histórico cuando resulte necesario.

No deberá reinterpretar retroactivamente hechos ya producidos.

---

### 5.8. Resultado de cancelación

Un Desplazamiento pendiente podrá cancelarse cuando desaparezca la necesidad de realizarlo o resulte procedente impedir su ejecución.

Podrán motivar la cancelación:

* cancelación de la actividad causante;
* cambio de lugar;
* cambio de planificación;
* indisponibilidad definitiva;
* imposibilidad logística;
* decisión organizativa;
* o cualquier otra causa válida.

La cancelación de un Desplazamiento no deberá implicar automáticamente la cancelación de la actividad causante.

Del mismo modo, la cancelación de la actividad causante deberá provocar la revisión del Desplazamiento, pero deberá conservarse cualquier parte del traslado que ya se hubiera realizado.

---

### 5.9. Resultado de imposibilidad

`PRC-012` podrá finalizar sin un Desplazamiento realizable cuando no puedan satisfacerse sus condiciones necesarias.

Podrán producir dicha situación:

* inexistencia de origen o destino válido;
* falta de recursos;
* indisponibilidad;
* incompatibilidad;
* imposibilidad de asignación;
* avería;
* ausencia de Personas necesarias;
* conflicto temporal;
* insuficiencia del periodo disponible;
* pérdida de vigencia;
* restricción documental;
* restricción administrativa;
* imposibilidad técnica;
* o cualquier otra condición relevante.

La imposibilidad deberá poder provocar, según corresponda:

* revisión de `PRC-010`;
* revisión de `PRC-011`;
* búsqueda de alternativas;
* modificación logística;
* comunicación;
* cancelación;
* o decisión funcional adicional.

No deberá suponerse automáticamente que la actividad causante resulta imposible.

---

### 5.10. Resultado de revisión

Cuando cambie una condición relevante deberá poder revisarse un Desplazamiento existente.

La revisión podrá concluir que:

* continúa siendo válido sin cambios;
* necesita modificación;
* necesita reprogramación;
* requiere nuevos recursos;
* requiere sustitución de recursos;
* requiere cambios de participantes;
* debe cancelarse;
* debe sustituirse por otro Desplazamiento;
* o necesita una decisión adicional.

La mera revisión no deberá crear automáticamente un nuevo Desplazamiento.

---

### 5.11. Consecuencias sobre la planificación

Cuando el resultado de `PRC-012` afecte a la planificación deberá identificarse la necesidad de revisar `PRC-010`.

Podrán requerir revisión:

* Fecha;
* duración;
* lugar;
* participantes;
* recursos;
* dependencias;
* actividad principal;
* u otros Desplazamientos relacionados.

`PRC-012` no deberá modificar automáticamente la planificación de la actividad causante.

---

### 5.12. Consecuencias sobre los recursos

Cuando el resultado del Desplazamiento afecte a un Recurso deberá identificarse la necesidad de revisar `PRC-011`.

Podrá ocurrir por:

* cambio de Fechas;
* cambio de duración;
* cambio de origen;
* cambio de destino;
* incompatibilidad;
* avería;
* indisponibilidad;
* sustitución;
* modificación del periodo de compromiso;
* o cualquier otra circunstancia relevante.

`PRC-012` no deberá sustituir la validación y asignación funcional realizada por `PRC-011`.

---

### 5.13. Consecuencias sobre comunicaciones

La creación, modificación, reprogramación, cancelación, imposibilidad o realización de un Desplazamiento podrá generar necesidades de comunicación.

`PRC-012` deberá poder identificar:

* el hecho que origina la necesidad;
* los elementos afectados;
* y el contexto funcional que deba comunicarse.

La gestión completa de la comunicación deberá permanecer en `PRC-014`.

La comunicación no deberá convertirse en fuente del Desplazamiento.

---

### 5.14. Conservación del resultado histórico

Una vez producido un hecho relativo al Desplazamiento deberá conservarse la información necesaria para interpretarlo posteriormente.

Los cambios posteriores no deberán modificar retroactivamente:

* qué origen resultaba aplicable;
* qué destino resultaba aplicable;
* qué estaba previsto;
* qué se realizó;
* qué Personas participaron;
* qué recursos fueron utilizados;
* qué elementos fueron transportados;
* qué funciones se desempeñaron;
* qué Fechas resultaron efectivas;
* ni qué incidencias se produjeron.

`Auditoria` podrá complementar esta información, pero no deberá sustituir el histórico funcional.

---

### 5.15. Criterio de resultado

El resultado de `PRC-012` deberá representar el estado funcional real del traslado.

Por tanto:

* preparación no equivale a planificación;
* planificación no equivale a validación;
* validación no equivale a realización;
* inicio no equivale a finalización;
* realización parcial no equivale a realización completa;
* cancelación no deberá borrar hechos anteriores;
* imposibilidad del Desplazamiento no equivale automáticamente a imposibilidad de la actividad;
* y la información efectiva no deberá reescribir la previsión histórica.

---

## 6. Participantes

### 6.1. Criterio general

Los participantes de `PRC-012` deberán entenderse funcionalmente.

Una Persona o elemento podrá intervenir en un Desplazamiento con una función determinada sin adquirir por ello una identidad nueva dentro del dominio.

La participación deberá conservar el contexto necesario para determinar:

* quién o qué participa;
* en qué Desplazamiento;
* con qué función;
* durante qué periodo;
* y bajo qué condiciones.

---

### 6.2. Persona

`Persona` podrá participar en un Desplazamiento cuando su intervención resulte funcionalmente relevante.

La Persona deberá conservar su identidad propia.

La participación no deberá crear una nueva clase de Persona ni modificar automáticamente sus demás condiciones.

Una Persona podrá intervenir en diferentes Desplazamientos con funciones distintas.

---

### 6.3. Instructor

Un Instructor podrá participar cuando deba desplazarse para desarrollar una actividad.

Podrá hacerlo, según corresponda:

* como Recurso asignado a la actividad;
* como conductor;
* como responsable del traslado;
* como acompañante;
* o mediante otra función funcionalmente válida.

La condición de Instructor y la participación en el Desplazamiento deberán mantenerse diferenciadas.

Cuando el Instructor actúe además como Recurso deberá respetarse la validación correspondiente de `PRC-011`.

---

### 6.4. Alumno

Un Alumno podrá participar en un Desplazamiento cuando exista una necesidad funcional de conservar su traslado.

La participación en el Desplazamiento no deberá modificar:

* su relación con `AlumnoActa`;
* su situación académica;
* su participación en una Practica;
* su participación en una convocatoria;
* ni sus Resultados.

El Desplazamiento deberá limitarse a conservar el hecho logístico correspondiente.

---

### 6.5. Personal

El Personal podrá participar cuando resulte necesario para:

* conducción;
* apoyo;
* logística;
* mantenimiento;
* supervisión;
* transporte;
* asistencia;
* u otra función.

Su participación deberá mantenerse diferenciada de sus relaciones organizativas y de cualquier otra función desempeñada fuera del Desplazamiento.

---

### 6.6. Conductor

Cuando la conducción resulte funcionalmente relevante deberá poder determinarse qué Persona desempeña dicha función.

La condición de conductor deberá interpretarse dentro del contexto correspondiente.

No deberá suponerse que toda Persona participante puede conducir cualquier Vehiculo o conjunto.

Cuando existan condiciones de:

* autorización;
* capacitación;
* vigencia;
* compatibilidad;
* documentación;
* o cualquier otro requisito

deberán comprobarse conforme a las reglas aplicables.

---

### 6.7. Responsable del Desplazamiento

Cuando resulte necesario podrá identificarse una Persona responsable del Desplazamiento.

La responsabilidad podrá comprender, según el contexto:

* coordinación;
* supervisión;
* comprobación de condiciones;
* gestión de incidencias;
* confirmación;
* o demás funciones definidas.

La condición de responsable deberá ser contextual al Desplazamiento.

No deberá convertirse automáticamente en un Rol de seguridad ni en una identidad permanente de la Persona.

---

### 6.8. Buque

Un Buque podrá intervenir en `PRC-012` de diferentes formas.

Podrá ser:

* elemento transportado;
* Recurso relacionado con la actividad causante;
* elemento cuyo traslado constituye la razón principal del Desplazamiento;
* o elemento participante en otra función admitida.

Su intervención deberá conservar la naturaleza propia de `Buque`.

Cuando sea transportado mediante Remolque y Vehiculo deberán comprobarse las compatibilidades necesarias.

Cuando resulte relevante deberá considerarse su `BuqueBase`.

---

### 6.9. Vehiculo

Un Vehiculo podrá actuar como Recurso utilizado para realizar el Desplazamiento.

Deberá conservar su naturaleza propia.

Cuando transporte un Remolque o un Buque deberán considerarse las condiciones de compatibilidad correspondientes.

La aparición de un Vehiculo dentro de un Desplazamiento no deberá implicar automáticamente:

* disponibilidad;
* asignación válida;
* compatibilidad;
* ni utilización efectiva.

---

### 6.10. Remolque

Un Remolque podrá actuar como Recurso cuando sea necesario para transportar un Buque u otro elemento compatible.

Deberá conservar su identidad y condiciones propias.

Cuando se utilice conjuntamente con Vehiculo y Buque deberá comprobarse la compatibilidad del conjunto conforme a las reglas aplicables.

La asignación del Remolque deberá mantenerse diferenciada de su utilización efectiva.

---

### 6.11. Otros recursos

Podrán participar otros recursos necesarios para realizar el Desplazamiento.

Podrán incluir:

* equipamiento;
* material;
* dispositivos;
* medios auxiliares;
* documentación funcionalmente relevante;
* u otros elementos admitidos por el dominio.

La condición de Recurso deberá mantenerse contextual.

`PRC-012` no deberá convertir la participación en una identidad propia del elemento.

---

### 6.12. Elementos transportados

Un elemento transportado podrá formar parte del Desplazamiento sin actuar necesariamente como Recurso utilizado para realizarlo.

Deberá poder diferenciarse:

**elemento que permite realizar el traslado**

de

**elemento que es objeto del traslado**.

Esta distinción será especialmente relevante para conjuntos como:

**Vehiculo**

→ permite realizar el transporte;

**Remolque**

→ participa como medio de transporte;

**Buque**

→ podrá constituir el elemento transportado.

La función concreta deberá determinarse por el contexto y no únicamente por la clase del elemento.

---

### 6.13. Origen y destino

Aunque origen y destino no sean participantes personales, constituyen elementos esenciales del contexto del proceso.

Deberán poder representar los lugares funcionalmente aplicables al Desplazamiento.

La localización funcional del Desplazamiento deberá representarse mediante el mecanismo transversal `Direccion` cuando corresponda. Cada `Direccion` vinculada al Desplazamiento podrá clasificarse mediante `Tipo` para expresar la función que desempeña en ese contexto, incluyendo origen, destino u otras funciones futuras admitidas por la jerarquía de tipos.

La clasificación no deberá convertir origen, destino u otras denominaciones en clases ni asociaciones estructurales independientes. Los valores concretos y la profundidad de la jerarquía permanecerán extensibles.

La `Direccion` podrá corresponder funcionalmente a la localización de un lugar de actividad, `BuqueBase`, Centro, instalación, puerto u otro concepto válido del dominio, sin utilizar Centro como sustituto genérico de lugar.

Cuando una localización prevista y la efectiva difieran y esa diferencia resulte relevante, ambas deberán conservarse sin sobrescritura retroactiva.

---

### 6.14. Actividad causante

La actividad causante participa como contexto funcional que justifica el Desplazamiento.

Deberá permitir determinar por qué se necesita el traslado.

Podrá influir sobre:

* destino;
* Fechas;
* duración;
* participantes;
* recursos;
* y demás condiciones.

No deberá convertirse en sustituto del propio Desplazamiento.

---

### 6.15. Participación múltiple

Un mismo Desplazamiento podrá involucrar múltiples Personas y múltiples recursos.

Una misma Persona podrá desempeñar más de una función cuando resulte válido.

Un mismo elemento podrá mantener varias relaciones funcionales cuando sean compatibles.

Sin embargo, la existencia de múltiples funciones no deberá inferirse automáticamente.

Cuando resulte relevante deberá poder determinarse explícitamente cada función.

---

### 6.16. Cambios de participantes

Los participantes previstos podrán cambiar antes o durante el Desplazamiento.

Podrán producirse:

* incorporación;
* retirada;
* sustitución;
* cambio de función;
* cambio de Recurso;
* o modificación del elemento transportado.

Los cambios deberán provocar las validaciones necesarias.

No deberán modificar retroactivamente quién participó anteriormente.

Cuando una sustitución afecte a un Recurso deberá revisarse `PRC-011` cuando corresponda.

Cuando afecte a la planificación deberá revisarse `PRC-010`.

---

### 6.17. Participantes previstos y efectivos

Deberá poder diferenciarse, cuando resulte necesario:

* Persona prevista y Persona participante efectiva;
* Recurso previsto y Recurso utilizado;
* Vehiculo previsto y Vehiculo utilizado;
* Remolque previsto y Remolque utilizado;
* Buque previsto y Buque efectivamente transportado;
* función prevista y función efectivamente desempeñada.

La diferencia entre previsión y realidad deberá conservarse cuando tenga relevancia funcional.

---

### 6.18. Principio de participación

La participación en `PRC-012` deberá interpretarse conforme al siguiente principio:

**Personas y elementos participan en un Desplazamiento conservando su naturaleza propia y asumiendo únicamente las funciones que les correspondan dentro de ese contexto.**

Por tanto:

* Persona participante no constituye una nueva identidad;
* Instructor participante continúa siendo Persona e Instructor;
* Alumno participante mantiene su contexto académico independiente;
* conductor constituye una función contextual cuando corresponda;
* responsable del Desplazamiento constituye una función contextual;
* Recurso continúa conservando su naturaleza propia;
* Buque podrá ser Recurso, elemento transportado o mantener otra función contextual;
* Vehiculo no implica automáticamente transporte válido;
* Remolque no implica automáticamente compatibilidad;
* elemento transportado no equivale necesariamente a Recurso utilizado;
* participación prevista no equivale a participación efectiva;
* y la participación en el Desplazamiento no sustituye la asignación funcional de recursos.

---

## 7. Información y conceptos implicados

### 7.1. Desplazamiento

`Desplazamiento` representa un traslado concreto previsto o realizado entre un origen y un destino.

Constituye un hecho operativo propio del dominio.

No deberá interpretarse como:

* Recurso;
* planificación;
* asignación;
* actividad académica;
* participación;
* ni simple movimiento físico sin relevancia funcional.

Un Desplazamiento podrá relacionarse, según corresponda, con:

* Acta;
* ActaPractica;
* otra actividad que lo origine;
* Persona;
* Buque;
* Vehiculo;
* Remolque;
* materiales;
* equipamiento;
* origen;
* destino;
* Fechas;
* Estado;
* `Tipo`;
* planificación;
* y demás conceptos necesarios para interpretar el traslado.

El Desplazamiento deberá conservar identidad propia respecto de los hechos que lo motivan.

---

### 7.2. Relevancia funcional del Desplazamiento

No todo movimiento deberá conservarse mediante `Desplazamiento`.

La existencia del concepto deberá depender de que el traslado posea relevancia funcional suficiente.

Podrá existir dicha relevancia cuando sea necesario conocer posteriormente:

* quién o qué fue trasladado;
* desde qué origen;
* hacia qué destino;
* cuándo estaba previsto;
* cuándo ocurrió efectivamente;
* qué actividad lo motivó;
* qué Personas participaron;
* qué Vehiculo se utilizó;
* qué Remolque se utilizó;
* qué Buque fue transportado;
* qué función desempeñó cada Persona;
* qué incidencias se produjeron;
* o cualquier otra circunstancia relevante.

La mera variación física de ubicación no deberá obligar a crear un Desplazamiento.

---

### 7.3. Origen

Origen representa el lugar desde el que comienza el Desplazamiento.

Deberá poder determinarse mediante un concepto de lugar válido para el dominio.

Podrá corresponder, según el contexto, a:

* Centro;
* puerto;
* marina;
* instalación;
* almacén;
* `BuqueBase`;
* dirección;
* lugar de actividad;
* u otro lugar válido.

El origen deberá mantenerse diferenciado de la actividad que motiva el Desplazamiento.

Cuando el origen previsto y el efectivo difieran y dicha diferencia resulte relevante deberán poder conservarse ambos hechos.

---

### 7.4. Destino

Destino representa el lugar hacia el que se dirige el Desplazamiento.

Podrá corresponder a:

* lugar de Practica;
* lugar relacionado con Examen;
* Centro;
* puerto;
* marina;
* instalación;
* almacén;
* ubicación administrativa;
* lugar de mantenimiento;
* lugar de inspección;
* `BuqueBase`;
* u otro lugar funcionalmente válido.

Cuando el destino previsto y el efectivo difieran deberá poder conservarse la diferencia cuando resulte relevante.

El destino no deberá confundirse con la actividad que se desarrolla en dicho lugar.

---

### 7.5. Actividad causante

La actividad causante representa el hecho funcional que origina o justifica el Desplazamiento.

Podrá corresponder, entre otros, a:

* Acta;
* ActaPractica;
* Practica;
* actividad relacionada con Examen;
* mantenimiento;
* inspección;
* actividad administrativa;
* actividad logística;
* u otra actividad gestionada.

La actividad causante deberá proporcionar contexto para interpretar el motivo del traslado.

Sin embargo:

**actividad causante**

no equivale a

**Desplazamiento**.

Un mismo hecho podrá originar varios Desplazamientos.

---

### 7.6. Motivo del Desplazamiento

Cuando resulte necesario deberá poder determinarse el motivo funcional del traslado.

El motivo podrá expresar, entre otras circunstancias:

* traslado de Buque;
* asistencia de Instructor;
* asistencia de Personal;
* desplazamiento de participantes;
* transporte de material;
* transporte de equipamiento;
* mantenimiento;
* inspección;
* apoyo logístico;
* preparación de actividad;
* retorno;
* u otro motivo válido.

El motivo podrá clasificarse mediante `Tipo` cuando resulte necesaria una clasificación extensible.

El motivo no deberá sustituir la relación con la actividad causante cuando esta sea necesaria para interpretar el contexto.

---

### 7.7. Persona participante

Una Persona podrá participar en un Desplazamiento cuando su intervención resulte funcionalmente relevante.

La participación deberá conservarse dentro del contexto del Desplazamiento.

La misma Persona podrá participar en diferentes Desplazamientos y asumir funciones diferentes.

La participación no deberá modificar su identidad ni sus demás relaciones del dominio.

---

### 7.8. Función de la Persona

Cuando resulte necesario deberá poder determinarse la función que desempeña una Persona dentro del Desplazamiento.

La función podrá clasificarse mediante `Tipo`.

Podrá representar, entre otras posibilidades:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* personal de apoyo;
* participante;
* u otra función admitida.

Una misma Persona podrá desempeñar más de una función cuando el contexto lo permita.

La condición de Instructor no deberá implicar automáticamente que dicha Persona actúe como conductor.

La participación tampoco deberá otorgar automáticamente un Rol o Permiso de seguridad.

---

### 7.9. Conductor

Conductor representa la función contextual de la Persona que conduce el Vehiculo utilizado en el Desplazamiento cuando dicha información resulte relevante.

La función de conductor deberá mantenerse diferenciada de:

* Persona;
* Instructor;
* Personal;
* responsable del Desplazamiento;
* Usuario;
* Rol;
* y demás condiciones propias de la Persona.

Cuando la conducción esté sometida a requisitos deberá poder comprobarse:

* capacitación;
* habilitación;
* autorización;
* vigencia;
* documentación;
* ámbito;
* o cualquier otra condición aplicable.

La mera participación de una Persona en el Desplazamiento no deberá implicar capacidad para conducir.

---

### 7.10. Responsable del transporte

Cuando resulte necesario podrá identificarse una Persona como responsable del transporte.

La responsabilidad deberá ser contextual al Desplazamiento correspondiente.

Podrá abarcar, según el caso:

* coordinación;
* supervisión;
* organización;
* comprobación de condiciones;
* gestión de incidencias;
* o cualquier otra función admitida.

La responsabilidad funcional del transporte no deberá convertirse automáticamente en autorización técnica ni en Rol de seguridad.

---

### 7.11. Buque

Buque podrá relacionarse con un Desplazamiento cuando:

* sea transportado;
* deba desplazarse para participar en una actividad;
* constituya el elemento principal que motiva el traslado;
* o resulte necesario conservar su relación con el Desplazamiento por otra causa funcional.

Cuando un Buque sea transportado mediante Remolque y Vehiculo deberán mantenerse diferenciados:

* Buque transportado;
* Remolque utilizado;
* Vehiculo utilizado;
* Personas participantes;
* y Desplazamiento.

La participación del Buque en un Desplazamiento no deberá sustituir su utilización funcional en la actividad que lo motiva.

---

### 7.12. Buque transportado

Cuando el objeto principal del traslado sea un Buque deberá poder identificarse cuál fue el Buque transportado.

La relación deberá permitir diferenciar:

* Buque previsto;
* Buque efectivamente transportado;
* compatibilidad previa;
* y utilización efectiva.

La compatibilidad de un Buque con un Remolque no deberá interpretarse como prueba de que dicho transporte ocurrió.

El transporte efectivo deberá conservarse en el Desplazamiento correspondiente.

---

### 7.13. BuqueBase

`BuqueBase` representa la base física aplicable a un Buque en un periodo determinado.

Podrá resultar relevante para determinar:

* origen;
* destino de retorno;
* tiempo de preparación;
* logística;
* periodo de compromiso;
* necesidad de transporte;
* y demás circunstancias del Desplazamiento.

Cuando un Buque disponga de distintas bases a lo largo del tiempo deberá utilizarse la base aplicable al periodo correspondiente.

La relación organizativa entre Centro y Buque no deberá utilizarse como sustituto de `BuqueBase`.

---

### 7.14. Vehiculo

Vehiculo representa un elemento del dominio que podrá utilizarse para realizar un Desplazamiento.

Podrá utilizarse, entre otras funciones, para:

* transportar Remolque;
* trasladar Personas;
* transportar material;
* transportar equipamiento;
* prestar apoyo logístico;
* u otras necesidades admitidas.

La existencia de un Vehiculo no deberá implicar:

* disponibilidad;
* adecuación;
* compatibilidad;
* asignación;
* ni utilización efectiva.

Cuando participe en un Desplazamiento deberá poder determinarse si fue el Vehiculo efectivamente utilizado.

---

### 7.15. Remolque

Remolque representa un recurso destinado a transportar elementos compatibles, especialmente Buques transportables.

Deberá existir independientemente de un Buque o Vehiculo concreto.

Un mismo Remolque podrá:

* ser compatible con varios Buques;
* ser compatible con varios Vehiculos;
* participar en distintos Desplazamientos;
* y permanecer independiente de cualquier combinación concreta.

La compatibilidad no deberá interpretarse como utilización efectiva.

Cuando se utilice en un traslado deberá poder conservarse qué Remolque participó realmente.

---

### 7.16. Compatibilidad Buque–Remolque

Cuando un Buque deba ser transportado mediante Remolque deberá comprobarse que ambos resultan compatibles.

La compatibilidad podrá depender de:

* dimensiones;
* pesos;
* capacidad;
* características constructivas;
* puntos de apoyo;
* restricciones técnicas;
* autorizaciones;
* Documentos;
* mantenimiento;
* y demás condiciones aplicables.

La compatibilidad representa una posibilidad de utilización.

No representa el hecho histórico de utilización.

---

### 7.17. Compatibilidad Remolque–Vehiculo

Cuando un Vehiculo deba utilizar un Remolque deberá comprobarse la compatibilidad entre ambos.

Podrán resultar relevantes:

* capacidad de arrastre;
* masa;
* características técnicas;
* enganche;
* autorizaciones;
* documentación;
* restricciones;
* mantenimiento;
* y demás condiciones exigibles.

La disponibilidad independiente de ambos elementos no deberá implicar que puedan utilizarse conjuntamente.

---

### 7.18. Combinación efectiva de Buque, Remolque y Vehiculo

Cuando un Desplazamiento se realice utilizando conjuntamente Buque, Remolque y Vehiculo deberá poder conservarse la combinación efectivamente utilizada.

Deberán mantenerse diferenciados:

**compatibilidad potencial**

→ combinación que podría utilizarse;

y

**utilización efectiva**

→ combinación realmente utilizada en un Desplazamiento concreto.

La combinación efectiva deberá pertenecer al contexto histórico del Desplazamiento.

La utilización conjunta de los tres elementos no será obligatoria. Vehiculo, Remolque y Buque podrán intervenir de forma independiente o mediante combinaciones parciales válidas según las necesidades del trayecto. Entre otros casos, podrá existir Vehiculo sin Remolque, Vehiculo con Remolque sin Buque o utilización conjunta de Vehiculo, Remolque y Buque.

La composición utilizada en la ida no determinará la composición de un eventual regreso. Cuando resulte funcionalmente relevante, cada trayecto entre origen y destino deberá conservarse como Desplazamiento propio con los elementos efectivos que intervengan. Un Buque podrá permanecer en el destino temporalmente o sin retorno determinado, mientras Vehiculo y/o Remolque realizan un Desplazamiento posterior sin él.

Cuando la permanencia del Buque en el destino responda a un cambio de ubicación con significado funcional, el Desplazamiento podrá clasificarse mediante `Tipo` conforme a la naturaleza que corresponda, incluido el traslado cuando proceda. La ausencia de regreso del Buque no constituirá por sí sola una regla estructural aplicable a todos los Desplazamientos.

---

### 7.19. Recurso

Los elementos utilizados para realizar el Desplazamiento podrán actuar como recursos conforme a `PRC-011`.

La condición de Recurso deberá mantenerse contextual.

`PRC-012` deberá utilizar la asignación funcional cuando sea necesaria, sin sustituir la responsabilidad de `PRC-011`.

Un elemento podrá:

* ser compatible;
* encontrarse disponible;
* estar asignado;
* y finalmente no ser utilizado.

Estas situaciones deberán mantenerse diferenciadas cuando tengan relevancia funcional.

---

### 7.20. Elemento transportado

Elemento transportado representa aquello cuyo traslado constituye parte del objeto del Desplazamiento.

Podrá corresponder a:

* Buque;
* material;
* equipamiento;
* documentación;
* otros recursos;
* u otros elementos admitidos.

Un elemento transportado no deberá considerarse automáticamente medio de transporte.

Deberá mantenerse diferenciada su función de la de los elementos utilizados para efectuar el traslado.

---

### 7.21. Fecha prevista

Las Fechas previstas deberán representar momentos temporales planificados del Desplazamiento cuando resulten funcionalmente relevantes.

Podrán corresponder, entre otros, a:

* salida prevista;
* llegada prevista;
* inicio previsto;
* finalización prevista;
* retorno previsto;
* u otros momentos planificados.

Deberán representarse mediante `Fecha` y su clasificación correspondiente cuando proceda.

---

### 7.22. Fecha efectiva

Las Fechas efectivas deberán representar los momentos realmente producidos en el Desplazamiento.

Podrán corresponder a:

* salida efectiva;
* llegada efectiva;
* inicio efectivo;
* finalización efectiva;
* retorno efectivo;
* interrupción;
* cancelación;
* u otros hechos temporales relevantes.

Las Fechas efectivas no deberán sobrescribir las previstas.

---

### 7.23. Diferencia entre Fecha prevista y efectiva

Cuando la previsión y la realidad difieran deberán poder conservarse ambas.

Por tanto:

**Fecha prevista**

no equivale a

**Fecha efectiva**.

Una modificación posterior no deberá eliminar la información necesaria para determinar qué estaba previsto originalmente.

---

### 7.24. EventoCalendario

`EventoCalendario` podrá representar la planificación operativa del Desplazamiento mediante `PRC-010`.

Podrá aportar:

* Fechas;
* duración;
* participantes;
* recursos;
* lugares;
* dependencias;
* y demás información organizativa.

Sin embargo:

**EventoCalendario**

no deberá sustituir

**Desplazamiento**.

El Desplazamiento deberá mantener su identidad funcional propia.

---

### 7.25. Duración

Cuando resulte necesario deberá poder determinarse la duración prevista o efectiva del Desplazamiento.

La duración podrá influir sobre:

* disponibilidad;
* periodo de compromiso;
* compatibilidad temporal;
* planificación;
* actividades dependientes;
* y asignaciones de recursos.

La duración prevista y efectiva podrán diferir.

---

### 7.26. Periodo de compromiso

Los recursos utilizados en el Desplazamiento podrán permanecer comprometidos durante un periodo superior al tiempo estrictamente empleado en el trayecto.

Podrán formar parte del periodo de compromiso:

* preparación;
* carga;
* recogida;
* salida;
* trayecto;
* descarga;
* espera;
* retorno;
* devolución;
* reacondicionamiento;
* y demás operaciones necesarias.

La determinación del periodo de compromiso deberá coordinarse con `PRC-011`.

---

### 7.27. Estado

Estado podrá expresar la situación funcional del Desplazamiento cuando resulte necesario.

Podrá permitir interpretar situaciones como:

* preparación;
* previsto;
* planificado;
* listo;
* iniciado;
* en curso;
* realizado;
* parcialmente realizado;
* cancelado;
* interrumpido;
* imposible;
* finalizado;
* u otras admitidas por el dominio.

`PRC-012` no deberá fijar un catálogo técnico cerrado de Estados.

El Estado no deberá sustituir:

* Fechas;
* Resultado;
* planificación;
* ni histórico funcional.

---

### 7.28. Tipo

`Tipo` podrá utilizarse para clasificar elementos extensibles relacionados con el Desplazamiento.

Podrá intervenir en:

* motivo;
* función de Persona;
* modalidad de traslado;
* clasificación de Fecha;
* clasificación de Estado cuando corresponda;
* u otros significados extensibles.

La utilización de `Tipo` deberá respetar su papel central y jerárquico dentro del dominio.

No deberá utilizarse para sustituir relaciones funcionales necesarias.

---

### 7.29. Documento

Documento podrá resultar necesario para acreditar condiciones relacionadas con:

* Vehiculo;
* Remolque;
* Buque;
* conductor;
* autorizaciones;
* inspecciones;
* seguro;
* mantenimiento;
* permisos;
* u otras exigencias.

La existencia de Documento no deberá implicar automáticamente:

* vigencia;
* adecuación;
* compatibilidad;
* autorización;
* ni realización del Desplazamiento.

Cuando una condición necesite acreditación formal deberá intervenir el mecanismo correspondiente.

---

### 7.30. Vigencia

Cuando una condición necesaria para realizar el Desplazamiento dependa del tiempo deberá comprobarse su vigencia en el momento exigible.

Podrán requerir vigencia:

* autorización;
* habilitación;
* documentación;
* inspección;
* seguro;
* capacitación;
* certificación;
* u otros requisitos.

La existencia histórica de una condición no deberá implicar vigencia actual.

---

### 7.31. Planificación

La planificación representa la organización temporal del Desplazamiento.

Podrá incluir:

* Fechas;
* duración;
* origen;
* destino;
* Personas;
* recursos;
* dependencias;
* y otros elementos operativos.

La planificación podrá modificarse sin que el Desplazamiento realizado históricamente deba reinterpretarse.

---

### 7.32. Desplazamiento previsto

Desplazamiento previsto representa el traslado todavía no realizado cuyas condiciones se encuentran preparadas o planificadas.

Podrá incluir información sobre:

* origen previsto;
* destino previsto;
* Fechas previstas;
* Personas previstas;
* recursos previstos;
* combinación prevista de Vehiculo, Remolque y Buque;
* y demás condiciones.

La previsión no deberá interpretarse como realización.

---

### 7.33. Desplazamiento efectivo

Desplazamiento efectivo representa el traslado que realmente se produjo.

Deberá poder conservar, cuando corresponda:

* origen efectivo;
* destino efectivo;
* Fechas efectivas;
* Personas participantes;
* funciones desempeñadas;
* Vehiculo utilizado;
* Remolque utilizado;
* Buque transportado;
* elementos transportados;
* incidencias;
* y demás información necesaria.

La información efectiva no deberá eliminar la prevista.

---

### 7.34. Incidencia

Una incidencia representa una circunstancia que altera o puede alterar las condiciones previstas del Desplazamiento.

Podrá estar relacionada con:

* retraso;
* avería;
* indisponibilidad;
* cambio de origen;
* cambio de destino;
* cambio de Persona;
* cambio de Recurso;
* incompatibilidad;
* interrupción;
* imposibilidad;
* u otra circunstancia.

Cuando la incidencia tenga relevancia funcional deberá poder conservarse suficiente información para interpretar sus efectos.

---

### 7.35. Modificación

Una modificación representa un cambio funcional de las condiciones del Desplazamiento.

Podrá afectar a:

* origen;
* destino;
* Fechas;
* duración;
* Personas;
* funciones;
* Vehiculo;
* Remolque;
* Buque;
* elementos transportados;
* planificación;
* o cualquier otra circunstancia.

Las modificaciones posteriores no deberán reescribir hechos ya producidos.

---

### 7.36. Cancelación

La cancelación representa la decisión de no realizar un Desplazamiento previsto o de finalizar su previsión antes de comenzar.

La cancelación deberá diferenciarse de:

* realización;
* realización parcial;
* interrupción;
* imposibilidad;
* y eliminación técnica.

Cuando existan hechos previos con relevancia deberán conservarse.

---

### 7.37. Interrupción

Un Desplazamiento iniciado podrá interrumpirse antes de alcanzar su resultado previsto.

La interrupción deberá permitir conservar, cuando corresponda:

* momento;
* lugar;
* motivo;
* Personas;
* recursos;
* situación alcanzada;
* y consecuencias.

No deberá registrarse automáticamente como si el Desplazamiento nunca hubiera comenzado.

---

### 7.38. Histórico funcional

El histórico funcional deberá permitir reconstruir, cuando resulte necesario:

* necesidad de traslado;
* actividad causante;
* origen previsto;
* origen efectivo;
* destino previsto;
* destino efectivo;
* Fechas previstas;
* Fechas efectivas;
* participantes previstos;
* participantes efectivos;
* funciones;
* recursos previstos;
* recursos utilizados;
* Buque transportado;
* Vehiculo utilizado;
* Remolque utilizado;
* incidencias;
* modificaciones;
* cancelaciones;
* interrupciones;
* y resultado final.

El histórico funcional no deberá depender exclusivamente de `Auditoria`.

---

### 7.39. Auditoria

`Auditoria` podrá conservar acciones realizadas sobre la gestión del Desplazamiento conforme a las reglas generales del sistema.

Sin embargo:

**Auditoria no sustituye el histórico funcional.**

La reconstrucción del traslado deberá poder realizarse mediante los conceptos propios del dominio.

---

### 7.40. Principio conceptual del Desplazamiento

Los conceptos implicados en `PRC-012` deberán interpretarse conforme al siguiente principio:

**Desplazamiento constituye un hecho operativo que conserva un traslado funcionalmente relevante previsto o realizado entre un origen y un destino, junto con las Personas, recursos, Fechas y circunstancias necesarias para interpretar qué estaba previsto y qué ocurrió efectivamente.**

Por tanto:

* movimiento físico no equivale automáticamente a Desplazamiento;
* Desplazamiento no constituye Recurso;
* actividad causante no equivale a Desplazamiento;
* planificación no equivale a Desplazamiento;
* compatibilidad no equivale a utilización efectiva;
* Recurso previsto no equivale a Recurso utilizado;
* Persona prevista no equivale a Persona participante efectiva;
* Fecha prevista no equivale a Fecha efectiva;
* Buque compatible no equivale a Buque transportado;
* Vehiculo disponible no equivale a Vehiculo utilizado;
* Remolque compatible no equivale a Remolque utilizado;
* y `Auditoria` no sustituye el histórico funcional.

---

## 8. Actividades principales

### 8.1. Identificar la necesidad de traslado

Deberá identificarse la necesidad funcional que puede requerir el traslado de Personas, recursos u otros elementos.

La necesidad podrá proceder de:

* actividad;
* Acta;
* ActaPractica;
* planificación;
* asignación de Recurso;
* mantenimiento;
* inspección;
* logística;
* cambio de lugar;
* u otro hecho admitido.

La existencia de necesidad no deberá implicar automáticamente la creación de un Desplazamiento.

---

### 8.2. Determinar la relevancia funcional

Deberá comprobarse si el movimiento necesita conservarse como hecho propio del dominio.

Podrá considerarse relevante cuando resulte necesario mantener:

* origen;
* destino;
* Fechas;
* participantes;
* funciones;
* recursos;
* actividad causante;
* utilización efectiva;
* histórico;
* o demás contexto.

Si el movimiento carece de relevancia funcional suficiente podrá no requerir `Desplazamiento`.

---

### 8.3. Identificar la actividad causante

Cuando exista deberá identificarse la actividad que origina el Desplazamiento.

La relación deberá permitir interpretar por qué se produce el traslado.

La identificación de la actividad no deberá sustituir el resto de información propia del Desplazamiento.

---

### 8.4. Determinar el origen

Deberá determinarse la localización funcional que actúe como origen del traslado.

Cuando corresponda, se representará mediante `Direccion` asociada al `Desplazamiento` y clasificada mediante `Tipo` con la función aplicable. La Dirección podrá expresar la localización correspondiente a ubicación actual, `BuqueBase`, Centro, instalación, puerto, lugar anterior u otro origen válido.

El origen deberá corresponder al contexto temporal aplicable. Si existe diferencia entre el origen previsto y el efectivo y resulta funcionalmente relevante, deberán conservarse ambos hechos sin sobrescritura retroactiva.

---

### 8.5. Determinar el destino

Deberá determinarse la localización funcional que actúe como destino del traslado.

Cuando corresponda, se representará mediante `Direccion` asociada al `Desplazamiento` y clasificada mediante `Tipo` con la función aplicable. El destino deberá corresponder al lugar realmente necesario para la actividad o finalidad correspondiente.

Cuando exista cambio de destino deberá conservarse la diferencia entre la previsión y la localización efectiva cuando resulte funcionalmente relevante, sin sobrescribir la información histórica anterior.

---

### 8.6. Comprobar si interviene BuqueBase

Cuando el Desplazamiento afecte a un Buque deberá comprobarse si su base física resulta necesaria para determinar el origen, retorno o contexto logístico.

Cuando proceda deberá utilizarse `BuqueBase`.

No deberá sustituirse dicha información mediante la relación organizativa entre Centro y Buque.

---

### 8.7. Identificar los elementos que deben trasladarse

Deberá identificarse qué Personas, recursos o elementos forman parte del objeto del traslado.

Podrán incluir:

* Buque;
* Personas;
* material;
* equipamiento;
* documentación;
* otros recursos;
* u otros elementos.

Deberá distinguirse entre elemento transportado y medio utilizado para realizar el transporte.

---

### 8.8. Identificar las Personas participantes

Deberán identificarse las Personas cuya participación resulte necesaria.

Podrán participar:

* conductor;
* responsable del transporte;
* Instructor;
* Personal;
* Alumno;
* acompañante;
* personal de apoyo;
* u otras Personas.

La mera relación con la actividad no deberá implicar automáticamente participación en el Desplazamiento.

---

### 8.9. Determinar la función de cada Persona

Cuando resulte relevante deberá establecerse la función concreta de cada Persona.

La función podrá clasificarse mediante `Tipo`.

Una Persona no deberá considerarse conductor únicamente por participar en el Desplazamiento.

---

### 8.10. Comprobar las condiciones de las Personas

Cuando una función exija condiciones específicas deberán comprobarse antes de considerarla válida.

Podrán resultar necesarias:

* habilitación;
* autorización;
* capacitación;
* vigencia;
* documentación;
* disponibilidad;
* o cualquier otra condición aplicable.

La validación deberá respetar el concepto especializado correspondiente.

---

### 8.11. Identificar los recursos necesarios

Deberán identificarse los recursos necesarios para realizar el traslado.

Podrán incluir:

* Vehiculo;
* Remolque;
* Buque;
* Personal;
* equipamiento;
* u otros elementos.

Cuando dichos elementos requieran asignación deberá intervenir `PRC-011`.

---

### 8.12. Determinar el Vehiculo necesario

Cuando resulte necesario deberá identificarse el Vehiculo candidato para realizar el Desplazamiento.

Deberán considerarse sus condiciones propias.

La existencia o disponibilidad del Vehiculo no deberá implicar que resulte válido para el traslado concreto.

---

### 8.13. Determinar el Remolque necesario

Cuando el traslado requiera Remolque deberá identificarse el candidato adecuado.

Deberán considerarse:

* capacidad;
* características;
* disponibilidad;
* documentación;
* mantenimiento;
* compatibilidad con Vehiculo;
* compatibilidad con el elemento transportado;
* y demás condiciones.

---

### 8.14. Identificar el Buque transportado

Cuando proceda deberá identificarse el Buque que debe trasladarse.

Deberán mantenerse diferenciados:

* Buque que necesita traslado;
* Buque compatible;
* Buque previsto;
* y Buque efectivamente transportado.

---

### 8.15. Comprobar compatibilidad Buque–Remolque

Cuando el Buque deba transportarse mediante Remolque deberá comprobarse su compatibilidad.

La comprobación deberá realizarse antes de considerar válida la combinación propuesta.

La compatibilidad no deberá interpretarse como utilización efectiva.

---

### 8.16. Comprobar compatibilidad Remolque–Vehiculo

Cuando el Remolque deba ser utilizado por un Vehiculo deberá comprobarse que ambos resultan compatibles.

La comprobación podrá considerar las condiciones técnicas, administrativas y documentales aplicables.

---

### 8.17. Comprobar la compatibilidad conjunta

Cuando intervengan Buque, Remolque y Vehiculo deberá verificarse que la combinación completa resulta válida.

La validez independiente de cada elemento no deberá implicar automáticamente validez del conjunto.

---

### 8.18. Comprobar asignaciones de recursos

Cuando los elementos utilizados deban estar asignados funcionalmente deberá comprobarse el resultado correspondiente de `PRC-011`.

`PRC-012` no deberá crear artificialmente una asignación para completar el Desplazamiento.

Si falta una asignación necesaria deberá identificarse dicha necesidad.

---

### 8.19. Determinar las Fechas previstas

Deberán determinarse las Fechas previstas necesarias para organizar el Desplazamiento.

Podrán incluir:

* salida;
* llegada;
* inicio;
* finalización;
* retorno;
* u otros momentos.

Las Fechas deberán mantener su significado funcional.

---

### 8.20. Determinar la duración prevista

Cuando resulte relevante deberá establecerse la duración prevista.

La duración deberá considerar no únicamente el trayecto principal, sino las operaciones necesarias relacionadas con el traslado.

---

### 8.21. Determinar el periodo de compromiso de los recursos

Deberá determinarse durante cuánto tiempo quedan comprometidos los recursos utilizados.

Podrá comprender:

* preparación;
* carga;
* traslado;
* espera;
* descarga;
* retorno;
* devolución;
* reacondicionamiento;
* y otras operaciones.

La determinación deberá coordinarse con `PRC-011`.

---

### 8.22. Crear o consultar la planificación

Cuando el Desplazamiento necesite planificación deberá utilizarse `PRC-010`.

Podrá disponerse de `EventoCalendario` propio.

La planificación no deberá sustituir el Desplazamiento.

---

### 8.23. Comprobar conflictos temporales

Deberá comprobarse si las Fechas y periodos del Desplazamiento resultan compatibles con:

* disponibilidad de Personas;
* disponibilidad de recursos;
* otras asignaciones;
* otras actividades;
* otros Desplazamientos;
* mantenimiento;
* inspecciones;
* y demás compromisos relevantes.

Cuando exista conflicto deberá resolverse antes de consolidar condiciones incompatibles.

---

### 8.24. Comprobar documentación y vigencia

Cuando alguna condición del Desplazamiento dependa de Documento o acreditación deberá comprobarse su existencia y vigencia.

La mera existencia documental no deberá implicar validez automática.

Cuando sea necesaria acreditación formal deberá utilizarse el proceso especializado correspondiente.

---

### 8.25. Validar las condiciones del Desplazamiento

Antes de considerar realizable el Desplazamiento deberá comprobarse que se cumplen las condiciones necesarias.

Podrán incluir:

* origen válido;
* destino válido;
* Fechas;
* Personas;
* funciones;
* recursos;
* asignaciones;
* compatibilidad;
* disponibilidad;
* documentación;
* vigencia;
* planificación;
* y demás restricciones.

---

### 8.26. Consolidar la previsión

Cuando las condiciones previstas resulten válidas deberá poder consolidarse el Desplazamiento previsto.

Deberá conservarse información suficiente para determinar:

* qué debía trasladarse;
* desde dónde;
* hasta dónde;
* cuándo;
* con qué Personas;
* con qué recursos;
* y para qué finalidad.

---

### 8.27. Revisar cambios antes de la realización

Antes de realizar el Desplazamiento deberá poder revisarse cualquier cambio producido desde su preparación.

Podrán revisarse:

* actividad;
* origen;
* destino;
* Fechas;
* Personas;
* recursos;
* compatibilidades;
* disponibilidad;
* documentación;
* y demás condiciones.

---

### 8.28. Gestionar una reprogramación

Cuando `PRC-010` modifique la planificación deberán revisarse las condiciones afectadas.

La reprogramación no deberá modificar automáticamente:

* origen;
* destino;
* Personas;
* recursos;
* ni Desplazamiento.

Deberá determinarse el efecto real.

---

### 8.29. Gestionar cambios de recursos

Cuando cambie un Recurso utilizado deberá revisarse la asignación y las condiciones del Desplazamiento.

Podrán verse afectados:

* Vehiculo;
* Remolque;
* Buque;
* Personas;
* compatibilidad;
* Fechas;
* duración;
* y periodo de compromiso.

Cuando corresponda deberá intervenir `PRC-011`.

---

### 8.30. Gestionar cambios de Personas

Cuando cambie una Persona participante deberá comprobarse:

* nueva función;
* condiciones exigibles;
* disponibilidad;
* autorizaciones;
* Fechas;
* y demás consecuencias.

La sustitución no deberá modificar retrospectivamente quién estaba previsto o quién participó anteriormente.

---

### 8.31. Registrar el inicio efectivo

Cuando el Desplazamiento comience y resulte relevante deberá poder conservarse el inicio efectivo mediante la Fecha correspondiente.

El inicio efectivo no deberá sustituir la Fecha prevista.

---

### 8.32. Registrar la combinación efectivamente utilizada

Cuando el Desplazamiento utilice Vehiculo, Remolque y Buque deberá poder registrarse la combinación realmente utilizada.

Esta información deberá mantenerse diferenciada de las relaciones generales de compatibilidad.

---

### 8.33. Registrar las Personas efectivamente participantes

Deberá poder conservarse qué Personas participaron realmente.

Cuando resulte relevante deberá registrarse también la función efectivamente desempeñada.

La participación efectiva podrá diferir de la prevista.

---

### 8.34. Registrar cambios durante el Desplazamiento

Cuando durante el traslado se produzcan cambios relevantes deberán poder conservarse.

Podrán afectar a:

* origen;
* destino;
* ruta cuando sea funcionalmente necesaria;
* Personas;
* recursos;
* Fechas;
* duración;
* o cualquier otra circunstancia.

---

### 8.35. Gestionar incidencias

Cuando ocurra una incidencia deberá determinarse su efecto funcional.

Podrá requerir:

* continuar;
* modificar condiciones;
* sustituir Recurso;
* cambiar Persona;
* reprogramar;
* interrumpir;
* cancelar;
* o realizar otra actuación.

La incidencia no deberá modificar automáticamente el histórico anterior.

---

### 8.36. Registrar una interrupción

Cuando el Desplazamiento se interrumpa deberá conservarse suficiente información para interpretar:

* qué parte se realizó;
* hasta qué momento;
* hasta qué lugar;
* con qué Personas;
* con qué recursos;
* y por qué se interrumpió.

---

### 8.37. Registrar la llegada efectiva

Cuando se alcance el destino deberá poder conservarse la Fecha efectiva correspondiente cuando resulte relevante.

La llegada efectiva podrá diferir de la prevista.

---

### 8.38. Registrar la finalización

Cuando el Desplazamiento termine deberá poder determinarse su finalización funcional.

La finalización podrá producirse:

* al alcanzar el destino;
* tras descarga;
* tras retorno;
* tras devolución de recursos;
* tras completar operaciones asociadas;
* o en otro momento funcionalmente aplicable.

---

### 8.39. Determinar el resultado efectivo

Al finalizar deberá poder determinarse qué ocurrió realmente.

Podrá resultar:

* realizado conforme a previsión;
* realizado con cambios;
* parcialmente realizado;
* interrumpido;
* cancelado;
* imposible;
* u otra situación admitida.

El resultado no deberá deducirse exclusivamente del Estado.

---

### 8.40. Comparar previsión y realización

Cuando resulte relevante deberá compararse:

* origen previsto y efectivo;
* destino previsto y efectivo;
* Fechas previstas y efectivas;
* Personas previstas y efectivas;
* recursos previstos y utilizados;
* combinación prevista y efectiva;
* duración prevista y efectiva;
* y demás condiciones.

Las diferencias deberán conservarse cuando aporten significado funcional.

---

### 8.41. Revisar las asignaciones tras la realización

Cuando la realización efectiva difiera de las asignaciones previstas deberá determinarse si `PRC-011` necesita conservar o revisar información adicional.

No deberá modificarse una asignación histórica únicamente para hacerla coincidir artificialmente con lo ocurrido.

---

### 8.42. Revisar la planificación tras la realización

Cuando existan diferencias relevantes respecto de la planificación deberá poder informarse a `PRC-010` cuando sea necesario para:

* actualizar actividades relacionadas;
* revisar dependencias;
* ajustar actividades futuras;
* o mantener coherencia operativa.

La realización efectiva no deberá borrar la planificación histórica.

---

### 8.43. Identificar necesidades de comunicación

Los hechos producidos durante el Desplazamiento podrán originar necesidades de comunicación.

Podrán requerir comunicación:

* preparación;
* confirmación;
* cambio;
* retraso;
* sustitución;
* incidencia;
* cancelación;
* interrupción;
* llegada;
* o finalización.

La comunicación deberá gestionarse mediante `PRC-014`.

---

### 8.44. Conservar el histórico funcional

Al finalizar o modificar el Desplazamiento deberá conservarse la información necesaria para reconstruir el hecho.

El histórico deberá permitir interpretar tanto:

**lo previsto**

como

**lo realmente ocurrido**.

No deberá depender exclusivamente de `Auditoria`.

---

### 8.45. Principio de ejecución

Las actividades de `PRC-012` deberán interpretarse conforme al siguiente principio:

**gestionar un Desplazamiento significa identificar, preparar, validar, realizar y conservar un traslado funcionalmente relevante sin confundir la previsión con la ejecución ni la compatibilidad potencial con la utilización efectiva.**

Por tanto:

* identificar necesidad no equivale a crear automáticamente un Desplazamiento;
* planificar no equivale a realizar;
* validar compatibilidad no equivale a utilizar;
* asignar Recurso no equivale a utilizarlo;
* prever Persona no equivale a participación efectiva;
* prever Vehiculo no equivale a utilizarlo;
* prever Remolque no equivale a utilizarlo;
* prever Buque no equivale a transportarlo;
* iniciar no equivale a finalizar;
* y los hechos posteriores no deberán reescribir el significado histórico de los anteriores.

---

### 8.46. Determinar la aplicabilidad de la gestión de Desplazamientos

Cuando la gestión de Desplazamientos haya sido definida como funcionalidad configurable deberá determinarse si se encuentra habilitada para la Empresa correspondiente.

La determinación deberá considerar:

* Empresa;
* Configuracion efectiva;
* habilitación funcional;
* actividad o necesidad originadora;
* Normativa;
* y demás condiciones aplicables.

Cuando se encuentre habilitada, deberá continuarse el recorrido de `PRC-012` cuando el traslado tenga relevancia funcional suficiente.

Cuando se encuentre deshabilitada, no deberá crearse artificialmente un Desplazamiento únicamente para reflejar un movimiento físico.

Esta decisión no deberá eliminar ni modificar los hechos pertenecientes al proceso originador ni los Desplazamientos históricos previamente consolidados.

---

## 9. Decisiones y condiciones

### 9.1. Determinar si el movimiento constituye un Desplazamiento

Antes de gestionar un traslado deberá determinarse si el movimiento posee relevancia funcional suficiente para conservarse como `Desplazamiento`.

Deberá considerarse especialmente si resulta necesario conservar:

* origen;
* destino;
* Fechas;
* actividad causante;
* Personas participantes;
* funciones;
* recursos utilizados;
* elementos transportados;
* Estado;
* planificación;
* incidencias;
* o histórico funcional.

Si dicha relevancia no existe, el movimiento podrá quedar fuera de `PRC-012`.

Por tanto:

**movimiento físico**

no deberá implicar automáticamente

**Desplazamiento**.

---

### 9.2. Determinar si existe una actividad causante

Cuando el traslado se produzca por necesidades de una actividad deberá poder identificarse dicha actividad.

Podrá corresponder a:

* Acta;
* ActaPractica;
* Practica;
* actividad relacionada con Examen;
* mantenimiento;
* inspección;
* actividad logística;
* actividad administrativa;
* u otro hecho funcional.

La ausencia de una relación con Acta o ActaPractica no deberá impedir la existencia de un Desplazamiento cuando exista otra actividad válida que lo justifique.

---

### 9.3. Determinar el origen aplicable

Deberá determinarse qué lugar constituye el origen funcional del Desplazamiento.

La decisión deberá considerar el contexto efectivo.

Cuando intervenga un Buque podrá resultar necesario utilizar `BuqueBase`.

La relación organizativa entre Centro y Buque no deberá utilizarse como sustituto de `BuqueBase`.

Cuando existan distintas bases históricas deberá utilizarse aquella que resulte aplicable al periodo correspondiente.

---

### 9.4. Determinar el destino aplicable

Deberá identificarse el destino funcional correspondiente al traslado.

La decisión podrá depender de:

* actividad causante;
* planificación;
* lugar de Practica;
* lugar relacionado con Examen;
* mantenimiento;
* inspección;
* Centro;
* instalación;
* puerto;
* `BuqueBase`;
* u otro lugar válido.

Cuando cambie el destino deberá revisarse el Desplazamiento.

La modificación no deberá reescribir automáticamente el destino histórico de un traslado ya realizado.

---

### 9.5. Determinar si existe planificación propia

Un Desplazamiento podrá requerir planificación mediante `EventoCalendario`.

Deberá decidirse si la complejidad temporal u organizativa requiere mantener dicha planificación.

Podrá resultar especialmente necesaria cuando deban coordinarse:

* Fechas;
* duración;
* Personas;
* recursos;
* actividad causante;
* otros Desplazamientos;
* periodos de compromiso;
* o dependencias.

La ausencia de `EventoCalendario` no deberá impedir la existencia de un Desplazamiento cuando su planificación especializada no resulte necesaria.

---

### 9.6. Determinar las Fechas funcionales necesarias

Deberá determinarse qué Fechas poseen significado funcional para el Desplazamiento.

Podrán incluir:

* salida prevista;
* llegada prevista;
* salida efectiva;
* llegada efectiva;
* inicio;
* finalización;
* retorno;
* cancelación;
* interrupción;
* u otros momentos relevantes.

No deberán crearse Fechas funcionales sin necesidad.

Tampoco deberán sustituirse mediante marcas temporales técnicas.

---

### 9.7. Determinar si deben diferenciarse previsión y realidad

Cuando exista información prevista y posteriormente se produzcan hechos efectivos deberá decidirse si ambos deben conservarse.

La diferenciación será necesaria cuando resulte funcionalmente relevante conocer:

* qué estaba previsto;
* qué cambió;
* y qué ocurrió finalmente.

No deberá sustituirse automáticamente una previsión anterior mediante el dato efectivo posterior.

---

### 9.8. Determinar las Personas necesarias

Deberá decidirse qué Personas necesitan participar en el Desplazamiento.

La necesidad deberá derivarse de una función concreta.

Podrán existir, según el caso:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* personal de apoyo;
* otras Personas necesarias.

La existencia de una relación con la actividad causante no deberá implicar automáticamente participación en el Desplazamiento.

---

### 9.9. Determinar la función de cada Persona

Cuando una Persona participe deberá decidirse si resulta necesario conservar la función desempeñada.

La función podrá clasificarse mediante `Tipo`.

Cuando una misma Persona pueda desempeñar varias funciones deberán conservarse únicamente aquellas que tengan significado funcional.

La condición de Instructor no deberá implicar automáticamente función de conductor.

---

### 9.10. Determinar si la Persona puede desempeñar la función

Cuando la función esté sometida a requisitos deberá comprobarse si la Persona reúne las condiciones aplicables.

Podrán resultar necesarias:

* habilitación;
* autorización;
* capacitación;
* vigencia;
* documentación;
* disponibilidad;
* ámbito;
* u otras condiciones.

La participación prevista no deberá consolidarse como válida si falta una condición necesaria.

---

### 9.11. Determinar qué elementos son medios de transporte

Deberá diferenciarse qué elementos se utilizan para realizar el traslado.

Podrán actuar como medios, según el contexto:

* Vehiculo;
* Remolque;
* equipamiento auxiliar;
* u otros recursos.

La existencia de dichos elementos no deberá implicar automáticamente que sean utilizados.

---

### 9.12. Determinar qué elementos son transportados

Deberá identificarse qué elementos constituyen el objeto del traslado.

Podrán ser:

* Buque;
* material;
* equipamiento;
* documentación;
* otros recursos;
* u otros elementos.

Un elemento transportado no deberá confundirse con el medio utilizado para transportarlo.

---

### 9.13. Determinar la necesidad de Vehiculo

Deberá determinarse si el traslado requiere Vehiculo.

Cuando resulte necesario deberá comprobarse que el Vehiculo:

* resulta adecuado;
* se encuentra disponible;
* puede permanecer comprometido durante el periodo necesario;
* cumple sus condiciones propias;
* y resulta compatible con los demás elementos implicados.

La mera existencia de Vehiculo no deberá implicar que pueda utilizarse.

---

### 9.14. Determinar la necesidad de Remolque

Cuando un elemento requiera transporte mediante Remolque deberá identificarse dicha necesidad.

Deberá comprobarse:

* adecuación;
* capacidad;
* disponibilidad;
* documentación;
* mantenimiento;
* compatibilidad con Vehiculo;
* compatibilidad con Buque o carga;
* y demás condiciones exigibles.

La existencia de Remolque compatible no deberá implicar utilización efectiva.

---

### 9.15. Determinar si un Buque debe ser transportado

Cuando intervenga un Buque deberá distinguirse si:

* se desplaza por sus propios medios;
* debe ser transportado;
* únicamente se encuentra relacionado con la actividad;
* o no forma parte del Desplazamiento.

Cuando deba transportarse deberá poder identificarse expresamente como Buque transportado.

---

### 9.16. Determinar la compatibilidad Buque–Remolque

Cuando un Buque deba transportarse sobre un Remolque deberá comprobarse la compatibilidad.

La decisión podrá depender de:

* dimensiones;
* pesos;
* capacidades;
* características técnicas;
* autorizaciones;
* Documento;
* mantenimiento;
* y demás condiciones aplicables.

Una relación general de compatibilidad deberá interpretarse como posibilidad de utilización.

No deberá considerarse evidencia de utilización efectiva.

---

### 9.17. Determinar la compatibilidad Remolque–Vehiculo

Cuando un Vehiculo deba utilizar un Remolque deberá comprobarse la compatibilidad correspondiente.

La decisión deberá considerar todas las condiciones técnicas y administrativas necesarias.

La compatibilidad Buque–Remolque no deberá implicar automáticamente compatibilidad Remolque–Vehiculo.

Ambas relaciones deberán evaluarse de forma independiente cuando corresponda.

---

### 9.18. Determinar la compatibilidad de la combinación completa

Cuando se utilicen conjuntamente Buque, Remolque y Vehiculo deberá decidirse si la combinación completa resulta válida.

La validez independiente de cada relación parcial no deberá impedir comprobar las condiciones globales cuando sean necesarias.

No deberá consolidarse una combinación incompatible.

---

### 9.19. Determinar si los recursos requieren asignación

Cuando Vehiculo, Remolque, Buque, Personas u otros elementos actúen como recursos deberá determinarse si necesitan asignación funcional mediante `PRC-011`.

`PRC-012` deberá utilizar la asignación correspondiente.

No deberá sustituirla mediante la mera inclusión del elemento dentro del Desplazamiento.

---

### 9.20. Determinar la disponibilidad

Los recursos y Personas necesarios deberán encontrarse disponibles durante el periodo aplicable cuando dicha condición resulte exigible.

La disponibilidad deberá considerar, según corresponda:

* preparación;
* carga;
* trayecto;
* espera;
* descarga;
* retorno;
* devolución;
* reacondicionamiento;
* y otras operaciones necesarias.

La disponibilidad durante únicamente el trayecto principal no deberá considerarse suficiente si el elemento permanece comprometido durante un periodo superior.

---

### 9.21. Determinar el periodo de compromiso

Cuando un Recurso participe en el Desplazamiento deberá determinarse el periodo completo durante el que queda comprometido.

La decisión deberá coordinarse con `PRC-011`.

El inicio y fin del compromiso no deberán deducirse automáticamente de la salida y llegada del traslado.

---

### 9.22. Determinar la vigencia de las condiciones

Toda condición sometida a vigencia deberá encontrarse vigente en el momento en que resulte exigible.

Podrán resultar afectadas:

* habilitaciones;
* autorizaciones;
* Documentos;
* seguros;
* inspecciones;
* capacitaciones;
* certificaciones;
* u otros requisitos.

La validez histórica no deberá implicar vigencia actual.

---

### 9.23. Determinar la necesidad de evidencia

Cuando una condición necesaria para el Desplazamiento requiera acreditación deberá determinarse qué evidencia resulta válida.

`PRC-012` podrá utilizar la evidencia correspondiente.

No deberá asumir la responsabilidad completa del proceso de acreditación.

Cuando resulte necesario deberá intervenir `PRC-013`.

---

### 9.24. Determinar si el Desplazamiento puede validarse

El Desplazamiento podrá considerarse preparado para su realización únicamente cuando las condiciones necesarias se encuentren satisfechas.

Deberán evaluarse, cuando correspondan:

* origen;
* destino;
* actividad causante;
* Fechas;
* Personas;
* funciones;
* recursos;
* asignaciones;
* disponibilidad;
* compatibilidad;
* vigencia;
* documentación;
* planificación;
* y demás restricciones.

Una única condición favorable no deberá implicar validez global.

---

### 9.25. Determinar el efecto de una reprogramación

Cuando `PRC-010` modifique la planificación relacionada deberá determinarse si el cambio afecta al Desplazamiento.

Podrá requerir revisar:

* Fechas;
* origen;
* destino;
* duración;
* Personas;
* recursos;
* disponibilidad;
* compatibilidad;
* periodo de compromiso;
* y demás condiciones.

La reprogramación no deberá modificar automáticamente el Desplazamiento.

---

### 9.26. Determinar el efecto de un cambio de Recurso

Cuando `PRC-011` sustituya o modifique un Recurso relacionado deberá determinarse el efecto sobre el Desplazamiento.

Podrá requerirse revisar:

* Vehiculo;
* Remolque;
* Buque;
* Persona;
* compatibilidad;
* Fechas;
* duración;
* origen;
* destino;
* y periodo de compromiso.

El cambio deberá validarse antes de considerarse aplicable.

---

### 9.27. Determinar el efecto de una incidencia

Toda incidencia deberá evaluarse conforme a su efecto real.

La incidencia podrá:

* no requerir cambios;
* requerir modificación;
* requerir reprogramación;
* exigir sustitución;
* provocar interrupción;
* provocar cancelación;
* impedir la realización;
* o requerir otra actuación.

No deberá existir una consecuencia automática común para todas las incidencias.

---

### 9.28. Determinar si procede continuar

Cuando se produzca una incidencia durante el traslado deberá decidirse si puede continuarse.

La decisión deberá considerar:

* seguridad;
* condiciones técnicas;
* disponibilidad;
* compatibilidad;
* Personas;
* recursos;
* destino;
* Fechas;
* y demás circunstancias aplicables.

No deberá continuarse cuando falte una condición obligatoria.

---

### 9.29. Determinar si existe realización parcial

Cuando un Desplazamiento iniciado no alcance todas las condiciones previstas deberá determinarse si existe realización parcial.

Podrá existir cuando:

* se haya realizado parte del trayecto;
* se haya alcanzado un destino distinto;
* solo se hayan trasladado algunos elementos;
* hayan participado solo algunas Personas;
* se haya utilizado una combinación diferente;
* o se haya producido otra desviación significativa.

La realización parcial deberá mantenerse diferenciada de cancelación previa e imposibilidad absoluta.

---

### 9.30. Determinar la realización efectiva

Al finalizar deberá determinarse qué traslado ocurrió realmente.

Deberá poder identificarse, cuando corresponda:

* origen efectivo;
* destino efectivo;
* Fechas efectivas;
* Personas participantes;
* funciones desempeñadas;
* Vehiculo utilizado;
* Remolque utilizado;
* Buque transportado;
* otros elementos transportados;
* incidencias;
* y Resultado.

No deberá deducirse la realización únicamente de la existencia de planificación.

---

### 9.31. Determinar las diferencias respecto de la previsión

Cuando existan diferencias entre previsión y realidad deberá determinarse cuáles resultan funcionalmente relevantes.

Podrán afectar a:

* origen;
* destino;
* Fechas;
* duración;
* Personas;
* funciones;
* recursos;
* combinación de transporte;
* o demás condiciones.

Las diferencias relevantes deberán conservarse sin eliminar la previsión original.

---

### 9.32. Determinar si procede una comunicación

Los cambios o resultados de un Desplazamiento podrán originar una necesidad de comunicación.

Podrán requerirla, entre otros:

* confirmación;
* retraso;
* cambio de Fecha;
* cambio de origen;
* cambio de destino;
* sustitución;
* incidencia;
* interrupción;
* cancelación;
* llegada;
* o finalización.

`PRC-012` deberá identificar la necesidad.

`PRC-014` deberá gestionar la comunicación.

---

### 9.33. Determinar qué información debe conservarse históricamente

Deberá conservarse aquella información necesaria para interpretar posteriormente el Desplazamiento.

Podrá resultar necesario conservar:

* previsión;
* realización;
* cambios;
* sustituciones;
* Personas;
* funciones;
* recursos;
* compatibilidades utilizadas;
* Fechas;
* origen;
* destino;
* incidencias;
* Estado;
* y Resultado.

Los cambios posteriores no deberán reescribir el significado histórico de hechos ya producidos.

---

### 9.34. Principio de decisión

Las decisiones de `PRC-012` deberán interpretarse conforme al siguiente principio:

**la validez de un Desplazamiento deberá determinarse mediante el conjunto de condiciones funcionales que resulten aplicables al traslado concreto y no mediante la existencia aislada de planificación, disponibilidad, compatibilidad, asignación o documentación.**

Por tanto:

* movimiento no equivale automáticamente a Desplazamiento;
* planificación no equivale a realización;
* disponibilidad no equivale a compatibilidad;
* compatibilidad no equivale a asignación;
* asignación no equivale a utilización efectiva;
* participación prevista no equivale a participación efectiva;
* Documento no equivale a vigencia;
* evidencia no equivale por sí sola a validez completa;
* Estado no equivale a Resultado;
* y realización efectiva no deberá eliminar la previsión histórica.

---

### 9.35. Determinar si la gestión del Desplazamiento resulta aplicable

Cuando la funcionalidad sea configurable deberán distinguirse:

**Gestión de Desplazamientos habilitada**

→ el traslado funcionalmente relevante podrá gestionarse mediante `PRC-012`.

**Gestión de Desplazamientos deshabilitada**

→ no deberá crearse un Desplazamiento únicamente para representar el movimiento físico.

**Gestión de Desplazamientos obligatoria**

→ la Configuracion no deberá permitir su deshabilitación cuando la conservación del Desplazamiento resulte necesaria por Normativa, requisito mínimo u otra regla no configurable.

La habilitación funcional no deberá confundirse con:

* autorización del Usuario;
* necesidad física del traslado;
* planificación;
* asignación de recursos;
* ni realización efectiva.

---

## 10. Excepciones

### 10.1. Movimiento sin relevancia funcional

Cuando un movimiento físico no posea relevancia suficiente para el dominio no deberá crearse un Desplazamiento únicamente por haberse producido un cambio de ubicación.

Esta situación no deberá tratarse como error.

Representará simplemente un movimiento fuera del alcance funcional de `PRC-012`.

---

### 10.2. Origen no determinado

Cuando no pueda determinarse el origen necesario no deberá consolidarse información inventada.

El Desplazamiento podrá permanecer:

* en preparación;
* pendiente de información;
* o en otra situación admitida

hasta disponer del contexto suficiente.

---

### 10.3. Destino no determinado

Cuando el destino todavía no se encuentre suficientemente definido deberá evitarse considerar completamente preparado el Desplazamiento.

Podrá resultar necesario:

* completar la planificación;
* determinar el lugar de la actividad;
* consultar la información relacionada;
* o realizar una decisión organizativa.

---

### 10.4. Cambio de origen

Cuando cambie el origen de un Desplazamiento pendiente deberán revisarse sus consecuencias.

Podrán verse afectados:

* Fechas;
* duración;
* Personas;
* recursos;
* compatibilidad;
* planificación;
* periodo de compromiso;
* y demás condiciones.

No deberá sustituirse retroactivamente el origen de un Desplazamiento ya realizado.

---

### 10.5. Cambio de destino

Cuando cambie el destino deberá revisarse la validez del traslado.

El nuevo destino podrá afectar a:

* distancia;
* duración;
* disponibilidad;
* Personas;
* recursos;
* planificación;
* compatibilidad;
* retorno;
* y demás condiciones.

La modificación no deberá interpretarse como simple cambio descriptivo si altera funcionalmente el Desplazamiento.

---

### 10.6. Actividad causante cancelada

Cuando se cancele la actividad que motivaba el Desplazamiento deberá revisarse si continúa existiendo necesidad de traslado.

Podrá ocurrir que:

* el Desplazamiento todavía no haya comenzado y deba cancelarse;
* exista otra causa que justifique mantenerlo;
* haya comenzado y deba gestionarse retorno;
* ya se haya realizado;
* o requiera otra actuación.

La cancelación de la actividad no deberá borrar un traslado ya producido.

---

### 10.7. Reprogramación de la actividad

Cuando la actividad sea reprogramada deberá revisarse el Desplazamiento relacionado.

La reprogramación podrá afectar a:

* salida;
* llegada;
* duración;
* origen;
* destino;
* Personas;
* recursos;
* periodo de compromiso;
* y otras dependencias.

No deberá modificarse automáticamente el Desplazamiento sin determinar primero el efecto real.

---

### 10.8. Persona necesaria no disponible

Cuando una Persona necesaria no se encuentre disponible deberá determinarse si:

* puede sustituirse;
* puede modificarse su función;
* puede reprogramarse el traslado;
* puede realizarse sin dicha Persona;
* o el Desplazamiento resulta imposible.

No deberá asignarse automáticamente otra Persona sin realizar las comprobaciones necesarias.

---

### 10.9. Conductor no válido

Cuando la Persona prevista como conductor no reúna las condiciones exigibles no deberá permitirse que desempeñe dicha función.

Podrá requerirse:

* otra Persona;
* otro Vehiculo;
* modificación del Desplazamiento;
* reprogramación;
* o cancelación.

La condición de Instructor, Personal o responsable no deberá utilizarse como sustituto de la habilitación necesaria.

---

### 10.10. Vehiculo no disponible

Cuando el Vehiculo previsto no se encuentre disponible deberá revisarse el Desplazamiento.

Podrá buscarse otro Vehiculo únicamente si:

* resulta adecuado;
* está disponible;
* cumple sus condiciones propias;
* y es compatible con el Remolque cuando corresponda.

La sustitución deberá respetar `PRC-011`.

---

### 10.11. Remolque no disponible

Cuando el Remolque previsto no se encuentre disponible podrá considerarse otro únicamente tras comprobar:

* capacidad;
* adecuación;
* compatibilidad con Buque;
* compatibilidad con Vehiculo;
* disponibilidad;
* documentación;
* mantenimiento;
* y demás condiciones.

La existencia de otro Remolque no deberá implicar que resulte sustituto válido.

---

### 10.12. Buque no disponible

Cuando el Buque relacionado con el Desplazamiento deje de encontrarse disponible deberá determinarse el efecto sobre:

* actividad causante;
* asignación;
* transporte;
* Vehiculo;
* Remolque;
* Personas;
* planificación;
* y demás condiciones.

La sustitución de Buque deberá tratarse como cambio funcional relevante.

---

### 10.13. Incompatibilidad Buque–Remolque

Cuando el Buque y el Remolque no resulten compatibles no deberá permitirse dicha combinación.

Deberá:

* seleccionarse otro Remolque;
* seleccionarse otro Buque cuando funcionalmente proceda;
* modificarse el modo de traslado;
* o declararse la imposibilidad correspondiente.

No deberá modificarse artificialmente una relación de compatibilidad para reflejar una utilización que no era válida.

---

### 10.14. Incompatibilidad Remolque–Vehiculo

Cuando Vehiculo y Remolque sean incompatibles no deberá utilizarse dicha combinación.

La disponibilidad simultánea de ambos elementos no deberá justificar su utilización.

---

### 10.15. Incompatibilidad conjunta

Aunque las relaciones parciales parezcan válidas, cuando exista una condición global que impida utilizar conjuntamente Buque, Remolque y Vehiculo no deberá realizarse el traslado con dicha combinación.

Deberá identificarse una combinación válida o gestionar la imposibilidad.

---

### 10.16. Falta de asignación necesaria

Cuando un Recurso necesite asignación funcional y esta no exista no deberá considerarse válida su utilización únicamente por estar incluido en el Desplazamiento.

Deberá intervenir `PRC-011`.

La creación del Desplazamiento no deberá sustituir una asignación necesaria.

---

### 10.17. Pérdida de vigencia

Cuando una condición necesaria pierda vigencia antes o durante el periodo en que resulte exigible deberá revisarse el Desplazamiento.

Podrán verse afectados:

* conductor;
* Vehiculo;
* Remolque;
* Buque;
* autorización;
* seguro;
* inspección;
* Documento;
* u otros requisitos.

No deberá utilizarse una condición vencida únicamente porque era válida cuando se preparó el traslado.

---

### 10.18. Falta de evidencia

Cuando una condición necesaria requiera acreditación y no exista evidencia suficiente no deberá darse por satisfecha mediante información meramente declarada.

Podrá ser necesario utilizar `PRC-013`.

La falta de evidencia deberá mantenerse diferenciada de:

* incumplimiento;
* inexistencia absoluta de la condición;
* y falta temporal de documentación accesible.

---

### 10.19. Conflicto temporal

Cuando una Persona o Recurso se encuentre comprometido en otro hecho incompatible durante el mismo periodo no deberá consolidarse el nuevo uso sin resolver el conflicto.

Podrá requerirse:

* modificar Fechas;
* sustituir Recurso;
* sustituir Persona;
* modificar el periodo;
* o reprogramar.

---

### 10.20. Retraso antes del inicio

Cuando exista un retraso antes de comenzar deberá determinarse si afecta a:

* llegada;
* actividad causante;
* disponibilidad;
* periodo de compromiso;
* Personas;
* recursos;
* comunicaciones;
* u otras dependencias.

No todo retraso deberá implicar cancelación.

---

### 10.21. Retraso durante el Desplazamiento

Cuando el retraso se produzca durante el traslado deberá conservarse cuando resulte funcionalmente relevante.

Podrá provocar:

* nueva estimación de llegada;
* revisión de actividad;
* modificación de disponibilidad;
* ampliación de compromiso;
* comunicación;
* o incidencias adicionales.

La Fecha efectiva deberá mantenerse diferenciada de la prevista.

---

### 10.22. Avería de Vehiculo

Cuando el Vehiculo sufra una avería deberá evaluarse si puede continuar utilizándose válidamente.

Cuando no pueda continuar podrán resultar necesarias:

* sustitución;
* asistencia;
* nuevo Vehiculo;
* modificación del traslado;
* interrupción;
* cancelación;
* o reprogramación.

No deberá conservarse artificialmente el Vehiculo inicial como utilizado durante todo el Desplazamiento si fue sustituido.

---

### 10.23. Avería de Remolque

Cuando una avería afecte al Remolque deberá comprobarse la seguridad y posibilidad de continuar.

Si existe sustitución deberá validarse nuevamente la compatibilidad necesaria.

---

### 10.24. Incidencia sobre el Buque transportado

Cuando se produzca una incidencia sobre el Buque transportado deberá determinarse si afecta a:

* posibilidad de continuar;
* destino;
* Remolque;
* Vehiculo;
* actividad causante;
* seguridad;
* o necesidad de actuación adicional.

El Desplazamiento deberá conservar la situación real producida.

---

### 10.25. Sustitución durante el Desplazamiento

Cuando un Recurso se sustituya después de iniciado el traslado deberán conservarse:

* Recurso inicial;
* Recurso sustituto;
* momento del cambio;
* contexto;
* y utilización efectiva de cada uno cuando resulte relevante.

No deberá reescribirse el Desplazamiento como si el Recurso sustituto hubiera sido utilizado desde el principio.

---

### 10.26. Cambio de Persona durante el Desplazamiento

Cuando cambie una Persona participante o su función deberá conservarse el hecho cuando tenga relevancia funcional.

Si cambia el conductor deberán comprobarse las condiciones del nuevo conductor.

---

### 10.27. Interrupción

Cuando el Desplazamiento no pueda continuar deberá poder registrarse como interrumpido cuando corresponda.

La interrupción deberá permitir conservar:

* lo ya realizado;
* Fecha;
* lugar alcanzado;
* Personas;
* recursos;
* causa;
* y demás circunstancias.

No deberá tratarse como si el traslado nunca hubiera comenzado.

---

### 10.28. Destino no alcanzado

Cuando el Desplazamiento finalice sin alcanzar el destino previsto deberá determinarse el resultado real.

Podrá tratarse de:

* realización parcial;
* interrupción;
* destino alternativo;
* cancelación durante ejecución;
* u otra situación.

No deberá registrarse automáticamente como realización completa.

---

### 10.29. Destino alternativo

Cuando se alcance un destino diferente del previsto deberán poder conservarse ambos.

El destino efectivo no deberá sobrescribir el previsto.

Deberá determinarse el motivo del cambio cuando resulte funcionalmente relevante.

---

### 10.30. Participante previsto que no participa

Cuando una Persona prevista finalmente no participe deberá conservarse dicha diferencia cuando sea relevante.

No deberá registrarse como participante efectivo únicamente por aparecer en la planificación.

---

### 10.31. Participante no previsto

Cuando una Persona no prevista participe efectivamente y dicha participación posea relevancia funcional deberá poder conservarse.

Deberá determinarse su función y comprobarse las condiciones exigibles cuando corresponda.

---

### 10.32. Recurso previsto no utilizado

Cuando un Recurso previsto no sea utilizado deberá mantenerse la diferencia entre:

* previsión;
* asignación;
* y utilización efectiva.

La no utilización no deberá borrar automáticamente la asignación histórica si esta tuvo significado funcional.

---

### 10.33. Recurso utilizado distinto del previsto

Cuando se utilice un Recurso diferente del previsto deberá conservarse qué elemento fue realmente utilizado.

Cuando sea necesaria una nueva asignación o validación deberá intervenir `PRC-011`.

---

### 10.34. Cancelación antes del inicio

Cuando se cancele el Desplazamiento antes de comenzar deberán conservarse, cuando resulte necesario:

* planificación;
* Personas previstas;
* recursos previstos;
* origen;
* destino;
* Fechas;
* motivo de cancelación;
* y demás contexto.

No deberá existir realización efectiva.

---

### 10.35. Cancelación después del inicio

Cuando la decisión de cancelar se produzca después de comenzar deberá mantenerse diferenciada de una cancelación previa.

Deberán conservarse los hechos ya realizados.

Podrá existir además:

* interrupción;
* retorno;
* nuevo Desplazamiento;
* o necesidad logística adicional.

---

### 10.36. Imposibilidad del Desplazamiento

Cuando ninguna alternativa válida permita realizar el traslado deberá poder determinarse su imposibilidad.

La imposibilidad podrá derivar de:

* recursos;
* Personas;
* compatibilidad;
* documentación;
* vigencia;
* condiciones técnicas;
* planificación;
* origen;
* destino;
* o cualquier otra restricción.

La imposibilidad del Desplazamiento no deberá implicar automáticamente la imposibilidad definitiva de la actividad causante.

---

### 10.37. Falta de comunicación

La ausencia o fallo de una comunicación no deberá modificar automáticamente el hecho funcional del Desplazamiento.

Deberán mantenerse diferenciados:

* Desplazamiento;
* comunicación;
* recepción;
* y conocimiento del destinatario.

Cuando proceda deberá intervenir `PRC-014`.

---

### 10.38. Cambios posteriores de Configuracion

Cuando determinados valores de Configuracion hayan influido en un Desplazamiento, los cambios posteriores no deberán modificar automáticamente el significado de lo ya realizado.

Cuando sea necesario deberá conservarse contexto suficiente para conocer qué condiciones resultaban aplicables.

---

### 10.39. Cambio posterior de Normativa

Cuando una condición del Desplazamiento dependa de Normativa, una modificación posterior no deberá reinterpretar automáticamente un traslado histórico.

Deberá poder determinarse el contexto normativo aplicable cuando resulte necesario.

---

### 10.40. Eliminación o modificación técnica

La eliminación lógica, modificación técnica o cambio de registros auxiliares no deberá destruir la información funcional necesaria para interpretar un Desplazamiento histórico.

El histórico deberá conservarse mediante los conceptos del dominio.

---

### 10.41. Auditoria insuficiente

Cuando `Auditoria` disponga de registros técnicos de cambios pero estos no permitan reconstruir adecuadamente:

* origen;
* destino;
* Personas;
* funciones;
* recursos;
* Fechas;
* previsión;
* realización;
* o incidencias,

no deberá considerarse que el histórico funcional está correctamente conservado.

`Auditoria` deberá mantenerse como mecanismo complementario.

---

### 10.42. Principio de tratamiento de excepciones

Las excepciones de `PRC-012` deberán resolverse conforme al siguiente principio:

**una incidencia, ausencia de información, incompatibilidad, sustitución, reprogramación o cambio de condiciones deberá modificar únicamente los hechos funcionales que realmente resulten afectados y nunca reescribir retrospectivamente el Desplazamiento ya producido.**

Por tanto:

* ausencia de información no autoriza a inventarla;
* indisponibilidad no equivale automáticamente a cancelación;
* incompatibilidad no debe ignorarse por existir planificación;
* sustitución no debe borrar el Recurso anterior;
* cambio de Persona no debe borrar la participación previa;
* cambio de destino no debe eliminar el destino previsto;
* Fecha efectiva no debe sustituir la prevista;
* cancelación después del inicio no equivale a cancelación previa;
* interrupción no equivale a inexistencia del traslado;
* y `Auditoria` no sustituye la conservación funcional del histórico.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-REC-006 — Conservar un Desplazamiento y su contexto funcional

`RF-REC-006` constituye el requisito funcional directo y nuclear principal de `PRC-012`.

El sistema deberá permitir conservar un `Desplazamiento` cuando una Persona o Recurso deba trasladarse entre un origen y un destino por necesidades de un Acta, `ActaPractica` u otra actividad gestionada y dicho traslado resulte funcionalmente relevante.

El Desplazamiento deberá permitir identificar, cuando corresponda:

* origen;
* destino;
* Fechas funcionales;
* Acta o `ActaPractica` que lo motiva;
* otra actividad causante cuando corresponda;
* Buque transportado;
* Vehiculo utilizado;
* Remolque utilizado;
* Personas participantes;
* Estado;
* y demás circunstancias necesarias.

La existencia de movimiento físico no deberá implicar automáticamente la creación de un Desplazamiento.

La necesidad de conservarlo deberá depender de su relevancia funcional.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-REC-007 — Registrar la función de una Persona en un Desplazamiento

`RF-REC-007` constituye un requisito funcional directo condicionado de `PRC-012` cuando participen Personas y resulte necesario conocer la función que desempeñan.

El sistema deberá permitir determinar dicha función dentro del Desplazamiento.

La función podrá clasificarse mediante `Tipo` y podrá representar, entre otras posibilidades:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* personal de apoyo;
* u otra función admitida.

Una misma Persona podrá desempeñar funciones diferentes en Desplazamientos distintos.

La función deberá mantenerse contextual.

No deberá transformarse automáticamente en:

* Rol;
* Permiso;
* autorización de seguridad;
* ni condición permanente de la Persona.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-REC-005 — Validar la compatibilidad de Buque, Remolque y Vehiculo

`RF-REC-005` constituye un requisito funcional directo condicionado de `PRC-012` cuando un Buque deba transportarse utilizando Remolque y Vehiculo.

Deberá poder comprobarse la compatibilidad técnica y funcional de los elementos utilizados.

La compatibilidad podrá depender, cuando corresponda, de:

* dimensiones;
* pesos;
* capacidades;
* características técnicas;
* autorizaciones;
* Documento;
* mantenimiento;
* y demás condiciones exigibles.

La existencia de compatibilidad no deberá interpretarse como evidencia de utilización efectiva.

Cuando el traslado se realice deberá poder conservarse en el Desplazamiento la combinación concreta efectivamente utilizada.

Por tanto deberán mantenerse diferenciados:

* compatibilidad Buque–Remolque;
* compatibilidad Remolque–Vehiculo;
* combinación potencialmente válida;
* y combinación efectivamente utilizada.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo de `PRC-012`.

Los hechos temporales con significado funcional para el Desplazamiento deberán poder representarse mediante `Fecha`.

Podrán corresponder, según resulte necesario, a:

* salida prevista;
* llegada prevista;
* salida efectiva;
* llegada efectiva;
* inicio;
* finalización;
* retorno;
* interrupción;
* cancelación;
* modificación;
* u otro momento relevante.

Cada Fecha deberá:

* relacionarse con el concepto al que corresponda;
* disponer de un `Tipo` que determine su significado;
* y conservar la precisión temporal necesaria.

Las Fechas previstas y efectivas deberán poder coexistir cuando representen hechos diferentes.

Las marcas temporales técnicas no deberán utilizarse como sustituto de las Fechas funcionales.

**Clasificación:** requisito funcional directo.

---

#### RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas

`RF-CAL-006` constituye un requisito funcional directo y estructural de `PRC-012`.

El sistema deberá permitir que un Desplazamiento disponga de múltiples Fechas cuando representen hechos temporales funcionales diferentes.

También deberá permitir conservar varias Fechas del mismo `Tipo` cuando correspondan a hechos históricos distintos.

Esta capacidad deberá permitir conservar, según corresponda:

* Fechas previstas;
* Fechas efectivas;
* sucesivas previsiones;
* modificaciones;
* reprogramaciones;
* interrupciones;
* cancelaciones;
* retornos;
* y demás hechos temporales relevantes.

No deberá establecerse una unicidad funcional general entre:

* Desplazamiento;
* y `Tipo` de Fecha.

La incorporación de una nueva Fecha del mismo `Tipo` no deberá:

* sobrescribir;
* eliminar;
* ni invalidar automáticamente

una Fecha anterior cuando esta continúe representando un hecho histórico válido.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y nuclear de `PRC-012`.

La información necesaria para interpretar un Desplazamiento anterior deberá conservarse aunque posteriormente cambien:

* planificación;
* origen;
* destino;
* Personas;
* recursos;
* asignaciones;
* compatibilidades;
* Normativa;
* Configuracion;
* Fechas futuras;
* u otras condiciones relacionadas.

Deberá poder determinarse, cuando corresponda:

* qué estaba previsto;
* qué cambió;
* qué Personas participaron;
* qué funciones desempeñaron;
* qué recursos estaban previstos;
* qué recursos fueron utilizados;
* qué Buque fue transportado;
* qué Vehiculo y Remolque se utilizaron;
* qué Fechas fueron efectivas;
* qué incidencias se produjeron;
* y cuál fue el resultado funcional.

Los cambios posteriores no deberán modificar automáticamente el significado del traslado ya producido.

La reconstrucción histórica no deberá depender exclusivamente de `Auditoria`.

**Clasificación:** requisito funcional directo y nuclear.

---

### 11.2. Requisitos funcionales contextuales

#### RF-REC-004 — Mantener la base física de un Buque mediante BuqueBase

`RF-REC-004` constituye un requisito funcional contextual para `PRC-012`.

Cuando la base física de un Buque resulte necesaria para determinar:

* origen;
* destino de retorno;
* disponibilidad;
* logística;
* preparación;
* duración;
* o periodo de compromiso,

deberá utilizarse `BuqueBase`.

Cuando existan distintas bases históricas deberá utilizarse la correspondiente al periodo aplicable.

La relación organizativa entre Centro y Buque no deberá utilizarse como sustituto de `BuqueBase`.

`PRC-012` deberá consumir dicha información cuando resulte necesaria, pero no asumir la responsabilidad de mantener el histórico general de bases del Buque.

**Clasificación:** requisito funcional contextual.

---

#### RF-REC-001 — Utilizar elementos del dominio como recursos conservando su naturaleza y contexto

`RF-REC-001` constituye un requisito funcional contextual para `PRC-012`.

Cuando Vehiculo, Remolque, Buque, Persona u otro elemento actúe como Recurso del Desplazamiento deberá conservar su naturaleza propia.

La participación en el traslado no deberá sustituir:

* identidad;
* reglas específicas;
* disponibilidad;
* adecuación;
* asignación;
* ni demás condiciones del concepto participante.

La condición contextual de Recurso deberá mantenerse en el ámbito de `PRC-011`.

**Clasificación:** requisito funcional contextual.

---

#### RF-REC-002 — Validar y conservar la asignación de un Recurso

`RF-REC-002` constituye un requisito funcional contextual para `PRC-012`.

Cuando un elemento utilizado en el Desplazamiento requiera asignación funcional deberá utilizarse la asignación válida correspondiente.

`PRC-012` podrá necesitar conocer:

* Recurso;
* función;
* disponibilidad;
* periodo de compromiso;
* sustituciones;
* y demás condiciones de la asignación.

Sin embargo, no deberá sustituir `PRC-011`.

La mera inclusión de un elemento dentro del Desplazamiento no deberá constituir automáticamente su asignación.

**Clasificación:** requisito funcional contextual.

---

#### RF-CAL-004 — Planificar actividades mediante EventoCalendario

`RF-CAL-004` constituye un requisito funcional contextual para `PRC-012`.

Cuando el Desplazamiento necesite planificación temporal podrá disponer de `EventoCalendario`.

La planificación podrá coordinar:

* Fechas;
* duración;
* Personas;
* recursos;
* lugares;
* dependencias;
* y demás información operativa.

`EventoCalendario` no deberá sustituir el Desplazamiento.

No todo Desplazamiento deberá disponer necesariamente de `EventoCalendario`.

**Clasificación:** requisito funcional contextual.

---

#### RF-CAL-005 — Reprogramar una actividad conservando su contexto

`RF-CAL-005` constituye un requisito funcional contextual especialmente relacionado con `PRC-012`.

Cuando una reprogramación afecte al Desplazamiento deberán revisarse los elementos dependientes que resulten afectados.

Podrán requerir revisión:

* origen;
* destino;
* Fechas;
* duración;
* Personas;
* recursos;
* periodo de compromiso;
* compatibilidades;
* y comunicaciones.

La reprogramación no deberá modificar automáticamente el Desplazamiento.

Deberá determinarse el efecto real sobre cada elemento.

**Clasificación:** requisito funcional contextual.

---

#### RF-NOR-001 — Determinar la Normativa aplicable

`RF-NOR-001` constituye un requisito funcional contextual para `PRC-012` cuando alguna condición del Desplazamiento dependa de Normativa.

Deberá poder determinarse la disposición aplicable atendiendo, cuando corresponda, a:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y Fecha relevante.

La mera existencia de una disposición no deberá implicar su aplicabilidad al Desplazamiento.

**Clasificación:** requisito funcional contextual.

---

#### RF-NOR-002 — Conservar el contexto normativo histórico

`RF-NOR-002` constituye un requisito funcional contextual para `PRC-012` cuando la interpretación histórica de una condición del Desplazamiento dependa de Normativa.

Deberá conservarse o poder reconstruirse información suficiente para determinar qué contexto normativo justificaba la condición correspondiente.

Los cambios posteriores de Normativa no deberán modificar automáticamente el significado histórico de un Desplazamiento ya producido.

**Clasificación:** requisito funcional contextual.

---

#### RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito

`RF-DOC-003` constituye un requisito funcional contextual para `PRC-012`.

Cuando una condición necesaria para realizar el Desplazamiento requiera acreditación formal deberá utilizarse la evidencia válida exigible.

Podrá resultar necesaria para acreditar:

* habilitación del conductor;
* autorización;
* documentación de Vehiculo;
* documentación de Remolque;
* documentación de Buque;
* inspección;
* seguro;
* certificación;
* u otra condición.

`PRC-012` deberá utilizar la evidencia necesaria para validar la condición correspondiente.

No deberá sustituir `PRC-013`.

**Clasificación:** requisito funcional contextual.

---

#### RF-DOC-004 — Validar la vigencia de una acreditación documental

`RF-DOC-004` constituye un requisito funcional contextual para `PRC-012`.

Cuando un Documento, habilitación, autorización, inspección, seguro, certificación u otra acreditación necesaria se encuentre sometida a vigencia deberá comprobarse que continúa siendo válida en el momento exigible.

La existencia histórica de una acreditación no deberá implicar vigencia actual.

**Clasificación:** requisito funcional contextual.

---

#### RF-CFG-002 — Conservar el efecto histórico de la configuración efectiva

`RF-CFG-002` constituye un requisito funcional contextual para `PRC-012` cuando valores procedentes de Configuracion hayan determinado condiciones relevantes del Desplazamiento.

Cuando dichos valores tengan relevancia histórica deberá conservarse información suficiente para reconstruir qué configuración efectiva resultaba aplicable.

Los cambios posteriores de Configuracion no deberán modificar automáticamente el significado de un Desplazamiento anterior.

Configuracion y hecho funcional materializado deberán mantenerse diferenciados.

**Clasificación:** requisito funcional contextual.

---

#### RF-CFG-004 — Resolver la disponibilidad de funcionalidades configurables para una Empresa

`RF-CFG-004` constituye un requisito funcional contextual condicionado para `PRC-012`.

Cuando la gestión de Desplazamientos haya sido definida expresamente como configurable, deberá determinarse si dicha funcionalidad se encuentra habilitada para la Empresa.

`PRC-012` deberá utilizar el resultado para determinar si corresponde gestionar el traslado como Desplazamiento funcional propio.

La deshabilitación no deberá modificar hechos históricos ni eliminar las responsabilidades propias del proceso que origine la necesidad de traslado.

La resolución general de la Configuracion efectiva deberá permanecer fuera de `PRC-012`.

**Clasificación:** requisito funcional contextual condicionado.

---

#### RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-012`.

Cuando crear, modificar, confirmar, cancelar o registrar un Desplazamiento constituya una operación protegida deberá comprobarse la autorización efectiva del Usuario.

Deberán mantenerse diferenciadas:

* autorización técnica para realizar la operación;
* función de dominio de la Persona dentro del Desplazamiento;
* y validez funcional del traslado.

Un Rol de seguridad no deberá utilizarse para representar funciones como:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* ni personal de apoyo.

**Clasificación:** requisito funcional transversal y contextual.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-012` aquellos cuyo objeto principal sea:

* planificar completamente una actividad;
* asignar recursos como proceso independiente;
* mantener la base física general de un Buque;
* gestionar la naturaleza propia de Vehiculo;
* gestionar la naturaleza propia de Remolque;
* gestionar las condiciones generales de Instructor;
* acreditar evidencia como proceso independiente;
* gestionar completamente Documentos;
* gestionar comunicaciones;
* gestionar asignaciones de seguridad;
* gestionar obligaciones económicas;
* realizar una Practica;
* gestionar una convocatoria de Examen;
* determinar situaciones académicas;
* emitir un Titulo;
* ni cerrar un Acta.

`PRC-012` podrá utilizar información o provocar actuaciones pertenecientes a dichos ámbitos cuando resulten necesarias para gestionar el Desplazamiento.

No deberá asumir sus procesos especializados completos.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión transversal de `RF-000` determina como requisitos funcionales directos de `PRC-012`:

| Requisito | Función dentro de `PRC-012` |
| -------------- | ------------------------------------------------------------------------------- |
| `RF-REC-006` | Conservar el Desplazamiento y su contexto funcional |
| `RF-REC-007` | Conservar la función de las Personas participantes cuando resulte relevante |
| `RF-REC-005` | Validar la compatibilidad entre Buque, Remolque y Vehiculo cuando corresponda |
| `RF-CAL-001` | Representar mediante Fecha los hechos temporales funcionales |
| `RF-CAL-006` | Conservar la multiplicidad y el histórico de Fechas |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |

Se determinan:

**6 requisitos funcionales directos.**

Deberán distinguirse:

**Requisitos directos estructurales**

* `RF-REC-006`;
* `RF-CAL-001`;
* `RF-CAL-006`;
* `RF-AUD-001`.

**Requisitos directos condicionados**

* `RF-REC-007`;
* `RF-REC-005`.

---

### 11.5. Criterio de frontera funcional

La trazabilidad de `PRC-012` deberá interpretarse conforme al siguiente principio:

**PRC-012 conserva y gestiona el hecho operativo del Desplazamiento y su realización efectiva; utiliza planificación, asignaciones, evidencia, seguridad y demás contextos especializados sin sustituir los procesos responsables de ellos.**

Por tanto:

* movimiento físico no equivale automáticamente a Desplazamiento;
* planificación no equivale a Desplazamiento;
* `EventoCalendario` no equivale a Desplazamiento;
* asignación de Recurso no equivale a Desplazamiento;
* compatibilidad no equivale a utilización efectiva;
* Recurso previsto no equivale a Recurso utilizado;
* Persona prevista no equivale a Persona participante efectiva;
* función de dominio no equivale a Rol de seguridad;
* Documento no equivale a vigencia;
* Fecha prevista no equivale a Fecha efectiva;
* y `Auditoria` no sustituye el histórico funcional.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-REC-009 — Conservación del Desplazamiento

`RN-REC-009` constituye la regla de negocio directa y nuclear principal de `PRC-012`.

Cuando una Persona o Recurso deba trasladarse entre un origen y un destino por necesidades de un Acta, ActaPractica u otra actividad gestionada deberá poder conservarse el Desplazamiento correspondiente cuando resulte funcionalmente relevante.

El Desplazamiento deberá permitir identificar, según corresponda:

* origen;
* destino;
* Fechas funcionales;
* Acta o ActaPractica que lo motiva;
* Buque transportado;
* Vehiculo utilizado;
* Remolque utilizado;
* Personas participantes;
* Estado;
* y demás circunstancias necesarias.

No todo movimiento físico deberá convertirse en Desplazamiento.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-REC-010 — Participación de Personas en Desplazamiento

`RN-REC-010` constituye una regla de negocio directa condicionada de `PRC-012` cuando participen Personas y su función resulte funcionalmente relevante.

Deberá poder determinarse la función desempeñada.

La función podrá clasificarse mediante `Tipo` y podrá representar, entre otras:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* personal de apoyo;
* u otra función admitida.

La función deberá mantenerse contextual al Desplazamiento correspondiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-REC-008 — Compatibilidad entre Buque, Remolque y Vehiculo

`RN-REC-008` constituye una regla de negocio directa condicionada de `PRC-012` cuando un Buque deba transportarse mediante Remolque y Vehiculo.

Deberá comprobarse que los elementos utilizados resultan compatibles con las condiciones técnicas y funcionales aplicables.

La compatibilidad podrá depender, entre otros aspectos, de:

* dimensiones;
* pesos;
* capacidades;
* características técnicas;
* autorizaciones;
* Documento;
* mantenimiento;
* y demás condiciones exigibles.

La existencia de compatibilidad no deberá implicar que dicha combinación haya sido utilizada efectivamente.

La utilización concreta deberá conservarse en el Desplazamiento correspondiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa de `PRC-012`.

Las Fechas con significado funcional para un Desplazamiento deberán conservarse cuando resulten necesarias para interpretar correctamente:

* previsión;
* realización;
* salida;
* llegada;
* interrupción;
* cancelación;
* modificación;
* u otro hecho temporal relevante.

Las Fechas previstas y efectivas deberán mantenerse diferenciadas cuando representen hechos diferentes.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa de `PRC-012`.

Una marca temporal técnica de:

* creación;
* modificación;
* eliminación lógica;
* o procesamiento

no deberá utilizarse como sustituto de una Fecha funcional del Desplazamiento cuando ambas representen hechos diferentes.

La trazabilidad temporal del traslado deberá conservarse mediante los conceptos funcionales correspondientes.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-009 — Representación funcional mediante Fecha

`RN-CAL-009` constituye una regla de negocio directa y estructural de `PRC-012`.

Los hechos temporales funcionales del Desplazamiento deberán representarse mediante `Fecha` y relacionarse con el concepto al que correspondan.

No deberán introducirse mecanismos temporales funcionalmente equivalentes mediante atributos específicos cuando puedan representarse correctamente mediante `Fecha` y `Tipo`, salvo decisión conceptual expresamente documentada.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-010 — Clasificación de Fecha

`RN-CAL-010` constituye una regla de negocio directa y estructural de `PRC-012`.

Toda Fecha funcional del Desplazamiento deberá disponer de un `Tipo` que determine su significado dentro del contexto correspondiente.

Deberán poder distinguirse mediante dicha clasificación, cuando proceda:

* salida prevista;
* salida efectiva;
* llegada prevista;
* llegada efectiva;
* inicio;
* finalización;
* retorno;
* interrupción;
* cancelación;
* y demás hechos temporales admitidos.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-011 — Multiplicidad histórica de Fecha

`RN-CAL-011` constituye una regla de negocio directa y estructural de `PRC-012`.

Un Desplazamiento podrá disponer de:

* múltiples Fechas;
* y varias Fechas del mismo `Tipo`

cuando correspondan a hechos históricos diferentes.

No deberá establecerse una unicidad funcional general entre Desplazamiento y `Tipo` de Fecha.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-012 — Conservación del histórico temporal

`RN-CAL-012` constituye una regla de negocio directa y estructural de `PRC-012`.

La incorporación de una nueva Fecha del mismo `Tipo` no deberá:

* sobrescribir;
* eliminar;
* ni invalidar automáticamente

una Fecha anterior cuando esta represente un hecho histórico válido.

Esta regla deberá aplicarse especialmente a:

* sucesivas previsiones;
* reprogramaciones;
* cambios de salida o llegada;
* y demás modificaciones temporales del Desplazamiento.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-014 — Precisión temporal

`RN-CAL-014` constituye una regla de negocio directa y estructural de `PRC-012`.

Fecha deberá permitir conservar la precisión temporal necesaria para representar correctamente el hecho funcional del Desplazamiento.

Cuando el contexto lo requiera deberá poder conservarse:

* fecha;
* hora;
* o la precisión temporal necesaria.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-015 — Fecha funcional frente a marca temporal técnica

`RN-CAL-015` constituye una regla de negocio directa y estructural de `PRC-012`.

Los valores técnicos utilizados exclusivamente para registrar:

* creación;
* modificación;
* eliminación lógica;
* u otras actuaciones técnicas

no deberán sustituir ni generar automáticamente una Fecha funcional del Desplazamiento.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y nuclear de `PRC-012`.

La información necesaria para interpretar correctamente un Desplazamiento histórico deberá conservarse aunque posteriormente cambien:

* condiciones;
* relaciones;
* planificación;
* Normativa;
* Configuracion;
* recursos;
* Personas;
* lugares;
* u otros elementos relacionados.

Los cambios posteriores no deberán modificar automáticamente el significado funcional del hecho ya producido.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y nuclear de `PRC-012`.

El histórico funcional deberá permitir reconstruir el Desplazamiento mediante los conceptos propios del dominio.

No deberá depender exclusivamente de los registros de `Auditoria`.

**Clasificación:** regla de negocio directa y nuclear.

---

### 12.2. Reglas de negocio contextuales

#### RN-REC-007 — Base de un Buque mediante BuqueBase

`RN-REC-007` constituye una regla de negocio contextual para `PRC-012`.

Cuando sea necesario conocer la base física de un Buque deberá utilizarse `BuqueBase`.

La base podrá corresponder físicamente a:

* puerto;
* marina;
* instalación;
* almacén;
* ubicación terrestre;
* Centro;
* u otro lugar adecuado.

Cuando existan varias bases históricas deberá utilizarse la aplicable al periodo correspondiente.

La relación organizativa entre Centro y Buque no deberá utilizarse como sustituto de `BuqueBase`.

**Clasificación:** regla de negocio contextual.

---

#### RN-REC-001 — Utilización contextual de recursos

`RN-REC-001` constituye una regla de negocio contextual para `PRC-012`.

Cuando un elemento participe como Recurso del Desplazamiento deberá conservar su naturaleza propia.

La condición contextual de Recurso no deberá sustituir las reglas específicas de:

* Vehiculo;
* Remolque;
* Buque;
* Persona;
* Instructor;
* ni demás conceptos participantes.

**Clasificación:** regla de negocio contextual.

---

#### RN-REC-002 — Adecuación del recurso

`RN-REC-002` constituye una regla de negocio contextual para `PRC-012`.

Todo Recurso utilizado deberá resultar adecuado para la función concreta que deba desempeñar.

`PRC-012` deberá respetar dicha condición sin asumir la gestión completa de la asignación.

**Clasificación:** regla de negocio contextual.

---

#### RN-REC-003 — Disponibilidad y compatibilidad de recursos

`RN-REC-003` constituye una regla de negocio contextual para `PRC-012`.

Un Recurso necesario para el Desplazamiento no deberá utilizarse cuando:

* no se encuentre disponible;
* o exista una incompatibilidad que impida su utilización.

La disponibilidad deberá considerar el periodo completo durante el que el Recurso permanezca comprometido.

La comprobación y asignación funcional deberán mantenerse coordinadas con `PRC-011`.

**Clasificación:** regla de negocio contextual.

---

#### RN-CAL-005 — Planificación mediante EventoCalendario

`RN-CAL-005` constituye una regla de negocio contextual para `PRC-012`.

Cuando el Desplazamiento necesite planificación temporal podrá utilizar `EventoCalendario`.

`EventoCalendario` no deberá sustituir el hecho funcional del Desplazamiento.

**Clasificación:** regla de negocio contextual.

---

#### RN-CAL-006 — Reprogramación sin pérdida histórica

`RN-CAL-006` constituye una regla de negocio contextual para `PRC-012`.

Una reprogramación no deberá eliminar la planificación anterior cuando resulte funcional o históricamente relevante.

El Desplazamiento deberá mantener diferenciadas:

* previsión anterior;
* nueva planificación;
* y realización efectiva.

**Clasificación:** regla de negocio contextual.

---

#### RN-CAL-007 — Efectos de la reprogramación

`RN-CAL-007` constituye una regla de negocio contextual especialmente relacionada con `PRC-012`.

Cuando una reprogramación afecte al Desplazamiento deberán revisarse los elementos dependientes que resulten afectados.

Podrán incluir:

* Personas;
* recursos;
* origen;
* destino;
* Fechas;
* duración;
* periodo de compromiso;
* compatibilidades;
* comunicaciones;
* y demás condiciones.

La obligación de revisión no deberá implicar automáticamente modificación.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOR-001 — Identificación de la Normativa aplicable

`RN-NOR-001` constituye una regla de negocio contextual para `PRC-012` cuando alguna condición del Desplazamiento dependa de Normativa.

Deberá poder determinarse la Normativa aplicable al hecho, condición o decisión correspondiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito

`RN-NOR-002` constituye una regla de negocio contextual para `PRC-012`.

Una disposición normativa solo deberá utilizarse cuando resulte aplicable conforme a:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y Fecha relevante.

La mera existencia de una disposición no deberá implicar su aplicabilidad al Desplazamiento.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOR-003 — Conservación de la referencia normativa

`RN-NOR-003` constituye una regla de negocio contextual para `PRC-012`.

Cuando una condición, validación o decisión relevante del Desplazamiento dependa de Normativa deberá conservarse o poder reconstruirse la referencia necesaria para determinar qué disposición justificaba dicha condición, validación o decisión.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOR-004 — No retroactividad automática de cambios normativos

`RN-NOR-004` constituye una regla de negocio contextual para `PRC-012`.

Los cambios posteriores de Normativa no deberán modificar automáticamente:

* las condiciones históricas del Desplazamiento;
* las validaciones realizadas;
* las decisiones adoptadas;
* los hechos ya producidos;
* ni el significado funcional del contexto ya constituido.

**Clasificación:** regla de negocio contextual.

---

#### RN-DOC-003 — Acreditación documental de requisito

`RN-DOC-003` constituye una regla de negocio contextual para `PRC-012`.

Cuando una condición necesaria para realizar un Desplazamiento requiera evidencia documental deberá disponerse del Documento exigible o de otra evidencia válida admitida.

La mera existencia de información declarada no deberá sustituir la evidencia cuando sea necesaria acreditación formal.

**Clasificación:** regla de negocio contextual.

---

#### RN-DOC-006 — Vigencia documental

`RN-DOC-006` constituye una regla de negocio contextual para `PRC-012`.

Cuando la validez de un Documento o acreditación necesaria para el traslado esté limitada temporalmente deberá comprobarse su vigencia en el momento exigible.

**Clasificación:** regla de negocio contextual.

---

#### RN-CFG-002 — Conservación histórica de valores procedentes de Configuracion

`RN-CFG-002` constituye una regla de negocio contextual para `PRC-012` cuando Configuracion haya determinado condiciones del Desplazamiento.

Los cambios posteriores de Configuracion no deberán impedir conocer o interpretar qué valores resultaban aplicables cuando se materializó el hecho correspondiente.

Configuracion y Desplazamiento deberán mantenerse diferenciados.

**Clasificación:** regla de negocio contextual.

---

#### RN-CFG-008 — Habilitación de funcionalidades opcionales mediante Configuracion

`RN-CFG-008` constituye una regla de negocio contextual condicionada para `PRC-012`.

Cuando la gestión de Desplazamientos haya sido definida como funcionalidad configurable, su disponibilidad para una Empresa deberá determinarse mediante su Configuracion efectiva.

La deshabilitación deberá afectar únicamente a la gestión del Desplazamiento como hecho funcional propio del Sistema.

No deberá interpretarse como inexistencia del traslado físico, satisfacción de requisitos relacionados, eliminación de hechos históricos ni autorización para incumplir condiciones obligatorias.

**Clasificación:** regla de negocio contextual condicionada.

---

#### RN-SEG-004 — Rol no sustituye función de dominio

`RN-SEG-004` constituye una regla de negocio transversal y contextual especialmente relevante para `PRC-012`.

Rol deberá utilizarse exclusivamente para autorización y seguridad.

Las funciones del Desplazamiento, entre ellas:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* y personal de apoyo

deberán representarse mediante los conceptos, relaciones y clasificaciones del dominio.

Cuando una función necesite clasificación podrá utilizarse `Tipo`.

No deberá utilizarse Rol como sustituto de la función contextual.

**Clasificación:** regla de negocio transversal y contextual.

---

#### RN-SEG-001 — Usuario autorizado mediante Rol

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-012`.

Cuando una operación sobre el Desplazamiento esté protegida deberá comprobarse la autorización del Usuario mediante los mecanismos de seguridad correspondientes.

La autorización técnica deberá mantenerse diferenciada de la validez funcional del Desplazamiento.

**Clasificación:** regla de negocio transversal y contextual.

---

### 12.3. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-012` aquellas cuyo objeto principal sea:

* gestionar la asignación general de recursos;
* mantener el histórico general de `BuqueBase`;
* gestionar completamente Vehiculo;
* gestionar completamente Remolque;
* gestionar completamente Buque;
* mantener las condiciones generales de Instructor;
* planificar actividades como proceso independiente;
* acreditar evidencia;
* gestionar Documentos como ámbito independiente;
* gestionar comunicaciones;
* gestionar seguridad;
* gestionar obligaciones económicas;
* realizar actividades académicas;
* gestionar Resultados;
* emitir Títulos;
* ni cerrar Actas.

`PRC-012` deberá utilizar dichas reglas únicamente cuando resulten necesarias para gestionar un Desplazamiento concreto.

---

### 12.4. Síntesis de reglas de negocio directas

La revisión transversal de `DOM-002` determina como reglas de negocio directas de `PRC-012`:

| Regla | Función dentro de `PRC-012` |
| -------------- | ------------------------------------------------------------ |
| `RN-REC-009` | Conservar el Desplazamiento y su contexto |
| `RN-REC-010` | Conservar la función de las Personas participantes |
| `RN-REC-008` | Validar compatibilidad entre Buque, Remolque y Vehiculo |
| `RN-CAL-001` | Conservar las Fechas funcionales |
| `RN-CAL-002` | Diferenciar Fecha funcional y marca temporal técnica |
| `RN-CAL-009` | Representar los hechos temporales mediante Fecha |
| `RN-CAL-010` | Clasificar las Fechas mediante Tipo |
| `RN-CAL-011` | Permitir multiplicidad histórica de Fechas |
| `RN-CAL-012` | Conservar el histórico temporal |
| `RN-CAL-014` | Conservar la precisión temporal necesaria |
| `RN-CAL-015` | Separar Fecha funcional y marca temporal técnica |
| `RN-AUD-001` | Conservar el significado histórico |
| `RN-AUD-002` | Mantener el histórico funcional independiente de Auditoria |

Se determinan:

**13 reglas de negocio directas.**

Deberán distinguirse:

**Reglas directas estructurales**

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

**Reglas directas condicionadas**

* `RN-REC-010`;
* `RN-REC-008`.

---

### 12.5. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-012` deberán interpretarse conforme al siguiente principio:

**un Desplazamiento conserva el hecho operativo del traslado y la información necesaria para saber qué estaba previsto y qué ocurrió realmente, utilizando sin sustituir las reglas especializadas de planificación, recursos, documentación, seguridad y demás ámbitos relacionados.**

Por tanto:

* movimiento no equivale automáticamente a Desplazamiento;
* Desplazamiento no constituye Recurso;
* planificación no equivale a realización;
* compatibilidad no equivale a utilización;
* disponibilidad no equivale a asignación;
* asignación no equivale a utilización efectiva;
* Buque compatible no equivale a Buque transportado;
* Vehiculo previsto no equivale a Vehiculo utilizado;
* Remolque previsto no equivale a Remolque utilizado;
* Persona prevista no equivale a Persona participante;
* función de dominio no equivale a Rol;
* Fecha técnica no equivale a Fecha funcional;
* Fecha prevista no equivale a Fecha efectiva;
* los cambios posteriores no deberán reescribir el Desplazamiento histórico;
* y `Auditoria` no sustituye el histórico funcional.

---

## 13. Procesos relacionados

### 13.1. PRC-010 — Planificar y reprogramar una actividad

`PRC-010` establece y modifica la planificación temporal de una actividad o hecho planificable.

Cuando una actividad requiera trasladar Personas o recursos entre un origen y un destino, `PRC-012` deberá gestionar el Desplazamiento funcionalmente relevante.

El Desplazamiento podrá disponer de planificación propia mediante `EventoCalendario`.

`PRC-010` podrá coordinar, cuando resulte necesario:

* actividad principal;
* Desplazamiento;
* Fechas;
* duración;
* Personas;
* recursos;
* lugares;
* dependencias;
* y periodos de compromiso.

Deberán mantenerse diferenciados:

**planificación del Desplazamiento**

y

**Desplazamiento**.

`EventoCalendario` no deberá sustituir el hecho operativo del traslado.

Cuando `PRC-010` reprograme la actividad causante y dicha modificación afecte al Desplazamiento, `PRC-012` deberá revisar:

* origen;
* destino;
* Fechas;
* duración;
* Personas;
* recursos;
* disponibilidad;
* compatibilidad;
* periodo de compromiso;
* y demás condiciones relacionadas.

La reprogramación no deberá modificar automáticamente el Desplazamiento.

Deberá determinarse el efecto real sobre el traslado.

Un Desplazamiento ya realizado no deberá reinterpretarse retroactivamente por una planificación posterior.

---

### 13.2. PRC-011 — Asignar recursos a una actividad

`PRC-011` identifica, valida y asigna los recursos necesarios para una actividad durante el periodo completo en el que deban permanecer comprometidos.

`PRC-012` podrá necesitar recursos como:

* Vehiculo;
* Remolque;
* Buque;
* Instructor;
* Personal;
* equipamiento;
* u otros elementos.

Cuando dichos elementos deban actuar como recursos funcionalmente asignados, `PRC-011` deberá conservar la responsabilidad sobre:

* adecuación;
* disponibilidad;
* asignación;
* sustitución;
* periodo de compromiso;
* y demás condiciones propias de la asignación.

`PRC-012` deberá conservar la responsabilidad sobre:

* traslado;
* origen;
* destino;
* Personas participantes;
* funciones;
* elementos transportados;
* combinación efectivamente utilizada;
* Fechas propias del Desplazamiento;
* incidencias;
* y realización efectiva.

Deberán mantenerse diferenciados:

**asignación de Recurso**

y

**utilización efectiva dentro del Desplazamiento**.

Un Recurso podrá encontrarse asignado y finalmente no ser utilizado.

Del mismo modo, la aparición de un elemento dentro de una previsión de Desplazamiento no deberá constituir automáticamente una asignación funcional.

Cuando una sustitución realizada en `PRC-011` afecte al traslado deberá revisarse `PRC-012`.

Podrán verse afectados:

* origen;
* destino;
* Vehiculo;
* Remolque;
* Buque;
* Personas;
* Fechas;
* duración;
* compatibilidad;
* y periodo de compromiso.

---

### 13.3. PRC-004 — Gestionar la realización de una Practica

Una Practica podrá originar uno o varios Desplazamientos cuando resulte necesario trasladar:

* Instructor;
* Alumnos;
* Personal;
* Buque;
* Vehiculo;
* Remolque;
* equipamiento;
* material;
* u otros elementos.

`PRC-004` deberá conservar la responsabilidad sobre:

* realización de la Practica;
* participación académica;
* utilización formativa;
* Resultado;
* y demás hechos propios de `ActaPractica`.

`PRC-012` deberá conservar la responsabilidad sobre el traslado funcionalmente relevante necesario para hacer posible dicha actividad.

Especialmente deberán mantenerse diferenciados:

**utilización de un Buque en una Practica**

y

**Desplazamiento necesario para trasladar dicho Buque**.

La realización de uno de estos hechos no deberá sustituir la representación del otro.

Un Desplazamiento realizado tampoco deberá implicar que la Practica se haya realizado.

---

### 13.4. PRC-006 — Gestionar la participación en una convocatoria de Examen

Una actividad relacionada con una convocatoria de Examen podrá originar necesidades de Desplazamiento.

Podrá resultar necesario trasladar:

* Alumnos;
* Personal;
* recursos;
* documentación;
* equipamiento;
* u otros elementos.

`PRC-006` deberá conservar la responsabilidad sobre:

* `TituloConvocatoriaExamen`;
* `AlumnoActaConvocatoria`;
* participación;
* presentación;
* condiciones administrativas;
* y demás hechos propios del contexto de Examen.

`PRC-012` deberá limitarse al traslado cuando este constituya un hecho funcional propio.

Por tanto:

**participación en convocatoria**

no equivale a

**Desplazamiento**.

La realización del traslado no deberá implicar presentación efectiva al Examen ni Resultado académico.

---

### 13.5. PRC-013 — Acreditar un requisito mediante evidencia

Cuando alguna condición necesaria para realizar el Desplazamiento requiera acreditación formal deberá utilizarse `PRC-013` cuando dicha acreditación constituya un proceso funcional independiente.

Podrá resultar necesaria evidencia para:

* habilitación de conductor;
* autorización;
* documentación de Vehiculo;
* documentación de Remolque;
* documentación de Buque;
* inspección;
* seguro;
* mantenimiento;
* certificación;
* vigencia;
* u otra condición.

`PRC-012` deberá poder consumir la acreditación válida para decidir si la condición correspondiente se encuentra satisfecha.

No deberá asumir:

* obtención completa de evidencia;
* validación documental general;
* conservación documental como ámbito independiente;
* ni decisión de acreditación que corresponda a `PRC-013`.

Deberán mantenerse diferenciados:

**Documento**

→ soporte o elemento documental;

**evidencia**

→ elemento capaz de justificar una condición;

**acreditación**

→ determinación de que la evidencia resulta válida para el requisito correspondiente;

**condición válida para el Desplazamiento**

→ consecuencia funcional utilizada por `PRC-012`.

La existencia de Documento no deberá implicar automáticamente que el Desplazamiento resulte válido.

---

### 13.6. PRC-014 — Gestionar una comunicación

La gestión de un Desplazamiento podrá generar necesidades de comunicación.

Podrán requerir comunicación, entre otros hechos:

* creación de un Desplazamiento;
* confirmación;
* salida prevista;
* cambio de Fecha;
* cambio de origen;
* cambio de destino;
* cambio de Persona;
* cambio de Recurso;
* sustitución;
* retraso;
* incidencia;
* interrupción;
* cancelación;
* llegada;
* finalización;
* u otro cambio relevante.

`PRC-012` deberá identificar:

* el hecho que origina la necesidad;
* los elementos afectados;
* y el contexto funcional que resulte necesario comunicar.

`PRC-014` deberá gestionar:

* origen de la comunicación;
* destinatarios;
* canal;
* destino efectivo;
* programación;
* intentos;
* reintentos;
* Resultado;
* Fechas;
* y conservación histórica

de la comunicación correspondiente.

Deberán mantenerse diferenciados:

**Desplazamiento**

y

**comunicación sobre el Desplazamiento**.

La existencia de una Notificacion no deberá convertirse en fuente del traslado.

La ausencia o fallo de comunicación tampoco deberá modificar automáticamente lo que realmente ocurrió en el Desplazamiento.

---

### 13.7. PRC-015 — Gestionar obligaciones económicas y Pagos

Un Desplazamiento podrá originar consecuencias económicas cuando así resulte de las condiciones aplicables.

Podrán derivarse, cuando corresponda, de:

* utilización de recursos;
* transporte;
* participación de Personas;
* dietas;
* kilometraje;
* gastos;
* retribuciones;
* servicios externos;
* u otros hechos relacionados.

`PRC-012` deberá conservar el Desplazamiento como hecho funcional originador cuando resulte necesario.

La consecuencia económica deberá gestionarse mediante `PRC-015`.

`PRC-012` no deberá:

* crear ObligacionEconomica por el mero hecho de existir un Desplazamiento;
* registrar Pagos;
* aplicar Pagos mediante PagoObligacion;
* generar ApunteContable;
* ni asumir el circuito económico correspondiente.

Desplazamiento y consecuencia económica deberán mantenerse como hechos relacionados pero distintos.

---

### 13.8. PRC-016 — Gestionar asignaciones de seguridad

Cuando crear, modificar, consultar, confirmar, cancelar o registrar un Desplazamiento constituya una operación protegida deberá aplicarse el contexto de seguridad correspondiente.

`PRC-016` deberá conservar la responsabilidad sobre:

* `UsuarioRol`;
* `PermisoRol`;
* Roles;
* Permisos;
* ámbito;
* vigencia;
* Estado;
* y autorización efectiva.

`PRC-012` deberá conservar las funciones propias del dominio.

Especialmente:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* personal de apoyo;
* u otras funciones del Desplazamiento

no deberán representarse mediante Rol por el mero hecho de constituir una función.

Cuando necesiten clasificación deberá utilizarse el mecanismo de dominio correspondiente, incluido `Tipo` cuando resulte adecuado.

La autorización de un Usuario para registrar o modificar un Desplazamiento no deberá implicar que el Desplazamiento resulte funcionalmente válido.

---

### 13.9. PRC-017 — Cerrar un Acta

Cuando un Desplazamiento forme parte del recorrido funcional de un Acta, el cierre podrá necesitar considerar su situación cuando resulte relevante.

`PRC-012` podrá proporcionar información sobre:

* Desplazamientos previstos;
* Desplazamientos realizados;
* cancelaciones;
* interrupciones;
* Fechas;
* recursos utilizados;
* Personas participantes;
* incidencias;
* y demás hechos operativos relacionados.

`PRC-017` deberá conservar la responsabilidad sobre la decisión de cierre del Acta.

`PRC-012` no deberá cerrar el Acta.

La existencia de un Desplazamiento pendiente no deberá interpretarse automáticamente como impedimento de cierre sin aplicar las reglas propias de `PRC-017`.

Del mismo modo, el cierre del Acta no deberá modificar retroactivamente Desplazamientos históricos.

---

### 13.10. Relación entre procesos

Las relaciones de `PRC-012` con otros procesos deberán interpretarse conforme al siguiente principio:

**PRC-012 gestiona el hecho operativo del traslado y utiliza los resultados de otros procesos cuando resulten necesarios, sin absorber las responsabilidades especializadas de planificación, asignación, actividad académica, evidencia, comunicación, seguridad o cierre.**

Deberán mantenerse especialmente diferenciados:

* actividad y Desplazamiento;
* planificación y Desplazamiento;
* asignación y utilización efectiva;
* Practica y traslado necesario para realizarla;
* participación en Examen y traslado;
* acreditación y condición funcional;
* comunicación y hecho comunicado;
* autorización de seguridad y función de dominio;
* cierre de Acta y Desplazamiento.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

Todo Desplazamiento funcionalmente relevante deberá conservar información suficiente para poder interpretar posteriormente:

* qué traslado se necesitaba;
* por qué se necesitaba;
* qué estaba previsto;
* qué ocurrió realmente;
* y qué diferencias existieron entre previsión y realización.

La trazabilidad deberá pertenecer a los conceptos funcionales del dominio.

No deberá depender exclusivamente de información técnica de Auditoria.

---

### 14.2. Identidad del Desplazamiento

El Desplazamiento deberá conservar identidad propia respecto de:

* actividad causante;
* planificación;
* `EventoCalendario`;
* asignaciones;
* recursos;
* Personas;
* comunicaciones;
* y demás elementos relacionados.

La eliminación, modificación o evolución posterior de alguno de estos conceptos no deberá provocar la pérdida del significado histórico del Desplazamiento.

---

### 14.3. Actividad causante

Cuando exista una actividad causante deberá poder determinarse qué hecho motivó el traslado.

Podrá corresponder a:

* Acta;
* ActaPractica;
* Practica;
* actividad relacionada con Examen;
* mantenimiento;
* inspección;
* logística;
* u otra actividad.

Los cambios posteriores sobre dicha actividad no deberán reescribir automáticamente el motivo histórico del Desplazamiento.

---

### 14.4. Origen y destino

Deberá poder reconstruirse, cuando resulte necesario:

* origen previsto;
* origen efectivo;
* destino previsto;
* destino efectivo.

Cuando una modificación cambie alguno de estos valores deberá conservarse la información histórica necesaria para interpretar el contexto anterior.

No deberá utilizarse únicamente el valor actualmente vigente para reinterpretar un Desplazamiento anterior.

---

### 14.5. Fechas previstas y efectivas

Las Fechas con significado funcional deberán conservarse mediante `Fecha`.

Deberá poder diferenciarse, según corresponda:

* salida prevista;
* salida efectiva;
* llegada prevista;
* llegada efectiva;
* inicio;
* finalización;
* retorno;
* interrupción;
* cancelación;
* y demás hechos temporales.

Una Fecha efectiva no deberá sobrescribir automáticamente la Fecha prevista.

Las marcas temporales técnicas no deberán sustituir estos hechos.

---

### 14.6. Personas previstas y participantes efectivas

Cuando resulte funcionalmente relevante deberá poder determinarse:

* qué Personas estaban previstas;
* cuáles participaron realmente;
* qué función estaba prevista;
* y qué función se desempeñó efectivamente.

Los cambios posteriores en:

* identidad;
* relaciones organizativas;
* condición de Instructor;
* Roles;
* Permisos;
* u otros contextos de la Persona

no deberán modificar automáticamente su participación histórica.

---

### 14.7. Funciones de las Personas

Cuando la función desempeñada tenga relevancia deberá conservarse dentro del contexto del Desplazamiento correspondiente.

Podrá ser necesario conocer históricamente quién actuó como:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* personal de apoyo;
* u otra función.

La función histórica no deberá deducirse posteriormente de un Rol de seguridad ni de una condición general de la Persona.

---

### 14.8. Recursos previstos y utilizados

Deberá poder diferenciarse, cuando sea relevante:

* Recurso previsto;
* Recurso asignado;
* Recurso sustituido;
* y Recurso efectivamente utilizado.

Una sustitución posterior no deberá modificar retroactivamente qué Recurso participó anteriormente.

La no utilización efectiva tampoco deberá borrar automáticamente una asignación que tuviera significado histórico propio.

---

### 14.9. Compatibilidad y utilización efectiva

Las relaciones generales de compatibilidad deberán mantenerse diferenciadas de la combinación efectivamente utilizada.

Cuando un Desplazamiento implique Buque, Remolque y Vehiculo deberá poder reconstruirse:

* Buque transportado;
* Remolque utilizado;
* Vehiculo utilizado;
* y combinación efectiva.

La modificación posterior de una relación de compatibilidad no deberá modificar qué combinación se utilizó históricamente.

---

### 14.10. BuqueBase

Cuando `BuqueBase` haya resultado relevante para determinar origen, destino o logística deberá poder utilizarse la base aplicable al periodo correspondiente.

Un cambio posterior de base no deberá reinterpretar el Desplazamiento anterior.

La relación organizativa actual entre Centro y Buque tampoco deberá sustituir la información histórica de `BuqueBase`.

---

### 14.11. Planificación

Cuando el Desplazamiento haya dispuesto de planificación deberá poder diferenciarse:

* planificación inicial;
* reprogramaciones;
* planificación aplicable;
* y realización efectiva.

Una reprogramación posterior no deberá eliminar el significado de una planificación anterior cuando resulte funcional o históricamente relevante.

---

### 14.12. Incidencias

Cuando una incidencia produzca consecuencias funcionales deberá poder conservarse suficiente información para interpretar:

* qué ocurrió;
* cuándo;
* qué elementos resultaron afectados;
* qué decisión se adoptó;
* y qué consecuencia tuvo sobre el Desplazamiento.

La incidencia podrá explicar diferencias entre previsión y realización.

---

### 14.13. Interrupciones y realizaciones parciales

Cuando un Desplazamiento se interrumpa o se realice parcialmente deberá poder reconstruirse:

* qué parte llegó a realizarse;
* origen efectivo;
* lugar alcanzado o destino efectivo cuando corresponda;
* Fechas;
* Personas;
* recursos;
* elementos transportados;
* causa;
* y Resultado.

No deberá reconstruirse posteriormente como si:

* nunca hubiera comenzado;
* o hubiera sido realizado completamente.

---

### 14.14. Cancelaciones

Una cancelación deberá conservarse dentro de su contexto temporal.

Deberá poder distinguirse:

* cancelación antes del inicio;
* cancelación después de haberse producido algún hecho;
* e interrupción de un traslado iniciado.

La cancelación no deberá eliminar planificación, decisiones o hechos anteriores cuando estos tengan relevancia histórica.

---

### 14.15. Configuracion

Cuando valores procedentes de Configuracion hayan influido en condiciones relevantes del Desplazamiento deberá conservarse, cuando resulte necesario, información suficiente para interpretar qué configuración efectiva resultaba aplicable.

Los cambios posteriores de Configuracion no deberán modificar automáticamente el significado de hechos ya producidos.

No será necesario duplicar íntegramente la Configuracion cuando pueda conservarse correctamente el contexto mediante referencias o valores materializados suficientes.

---

### 14.16. Normativa

Cuando la interpretación de una condición del Desplazamiento dependa de Normativa deberá evitarse que un cambio normativo posterior reinterprete automáticamente el hecho histórico.

Cuando resulte necesario deberá poder conocerse qué contexto normativo era aplicable.

La Normativa vigente en el momento de consulta no deberá utilizarse por sí sola para reconstruir un traslado anterior si el contexto histórico era diferente.

---

### 14.17. Evidencia y documentación

Cuando una condición del Desplazamiento haya dependido de una acreditación deberá poder conservarse la relación funcional necesaria para interpretar por qué dicha condición se consideró válida.

No será responsabilidad de `PRC-012` reproducir el proceso completo de acreditación.

Sin embargo, la pérdida posterior de vigencia o modificación de un Documento no deberá cambiar automáticamente la interpretación del Desplazamiento ya realizado.

---

### 14.18. Comunicaciones

Las comunicaciones relacionadas con el Desplazamiento deberán mantener su propio histórico.

Un cambio posterior del traslado no deberá reescribir una comunicación ya realizada.

Del mismo modo, una comunicación anterior no deberá utilizarse como sustituto del histórico funcional del Desplazamiento.

---

### 14.19. Estado

Cuando se utilice Estado deberá permitir interpretar la situación funcional del Desplazamiento en el contexto correspondiente.

El Estado no deberá sustituir:

* Fechas;
* incidencias;
* Resultado;
* previsión;
* ni realización efectiva.

No deberá reconstruirse todo el histórico únicamente a partir del Estado actual.

---

### 14.20. Cambios posteriores

Los cambios posteriores en:

* actividad;
* planificación;
* origen;
* destino;
* `BuqueBase`;
* Personas;
* funciones;
* recursos;
* compatibilidades;
* Normativa;
* Configuracion;
* Documentos;
* Roles;
* Permisos;
* o cualquier otro contexto relacionado

no deberán modificar automáticamente el significado de un Desplazamiento ya producido.

---

### 14.21. Auditoria

Las actuaciones relevantes sobre el Desplazamiento podrán estar sujetas a `Auditoria`.

Podrán resultar auditables, según las reglas generales:

* creación;
* modificación;
* cancelación;
* registro de realización;
* sustituciones;
* cambios relevantes;
* u otras actuaciones.

Sin embargo:

**Auditoria no sustituye histórico funcional.**

Los registros técnicos no deberán ser la única fuente necesaria para saber:

* qué estaba previsto;
* qué ocurrió;
* quién participó;
* con qué función;
* qué recursos se utilizaron;
* qué origen y destino resultaron aplicables;
* ni qué Fechas representaron los hechos funcionales.

---

### 14.22. Principio de trazabilidad

La trazabilidad de `PRC-012` deberá interpretarse conforme al siguiente principio:

**el Desplazamiento debe conservar mediante los conceptos propios del dominio suficiente información para distinguir la previsión, sus modificaciones y la realización efectiva, sin depender de la situación actual de los elementos relacionados ni exclusivamente de Auditoria.**

Por tanto:

* valor actual no equivale necesariamente a valor histórico;
* planificación actual no sustituye planificaciones anteriores;
* asignación actual no sustituye utilización histórica;
* compatibilidad actual no sustituye combinación utilizada;
* base actual no sustituye `BuqueBase` histórica;
* Persona actualmente habilitada no demuestra automáticamente que lo estuviera en otro momento;
* Documento actual no sustituye el contexto documental histórico;
* Estado actual no reconstruye por sí solo todo el recorrido;
* y `Auditoria` no sustituye el histórico funcional.

---

## 15. Resultado consolidado del proceso

### 15.1. Recorrido funcional consolidado

`PRC-012` puede representarse inicialmente mediante el siguiente recorrido:

`identificar necesidad de traslado`

→

`determinar relevancia funcional`

→

`identificar actividad causante`

→

`determinar origen`

→

`determinar destino`

→

`identificar Personas y elementos que deben trasladarse`

→

`determinar funciones de las Personas cuando corresponda`

→

`identificar recursos necesarios`

→

`comprobar asignaciones cuando resulten necesarias`

→

`determinar Vehiculo, Remolque y Buque cuando corresponda`

→

`validar compatibilidades`

→

`determinar Fechas y duración`

→

`determinar periodo de compromiso`

→

`utilizar o coordinar planificación cuando resulte necesaria`

→

`comprobar documentación, vigencia y demás condiciones aplicables`

→

`validar el Desplazamiento previsto`

→

`revisar cambios e incidencias`

→

`registrar realización efectiva`

→

`conservar Personas, funciones y recursos efectivamente utilizados`

→

`determinar Resultado`

→

`diferenciar previsión y realización`

→

`identificar consecuencias sobre otros procesos`

→

`conservar histórico funcional`.

---

### 15.2. Resultado funcional

El resultado de `PRC-012` constituye:

**un Desplazamiento funcionalmente relevante, previsto o realizado, entre un origen y un destino, interpretable mediante las Personas, funciones, recursos, Fechas, actividad causante, circunstancias y resultado que correspondan.**

Cuando se haya producido realización efectiva deberá poder determinarse, según corresponda:

* qué se trasladó;
* desde dónde;
* hasta dónde;
* cuándo;
* qué Personas participaron;
* qué función desempeñaron;
* qué Vehiculo se utilizó;
* qué Remolque se utilizó;
* qué Buque se transportó;
* qué otros elementos participaron;
* qué incidencias se produjeron;
* y cuál fue el resultado real.

---

### 15.3. Resultado previsto

Cuando el Desplazamiento todavía no se haya realizado podrá existir un contexto previsto que permita conocer:

* necesidad;
* actividad causante;
* origen previsto;
* destino previsto;
* Fechas previstas;
* Personas previstas;
* recursos previstos;
* combinación prevista;
* planificación;
* y condiciones necesarias.

La existencia de dicha previsión no deberá interpretarse como realización.

---

### 15.4. Resultado efectivo

Cuando el traslado se haya producido deberá conservarse el resultado efectivo.

Este podrá ser:

* realizado conforme a previsión;
* realizado con modificaciones;
* parcialmente realizado;
* interrumpido;
* cancelado después del inicio;
* o cualquier otro resultado funcional admitido.

La realización efectiva deberá coexistir con la previsión cuando ambas resulten necesarias para interpretar el histórico.

---

### 15.5. Posibles consecuencias

`PRC-012` podrá producir, según corresponda:

* Desplazamiento preparado;
* Desplazamiento planificado;
* Desplazamiento validado;
* Desplazamiento realizado;
* realización parcial;
* modificación;
* reprogramación;
* interrupción;
* cancelación;
* imposibilidad;
* necesidad de revisar planificación;
* necesidad de revisar asignaciones;
* necesidad de sustituir recursos;
* necesidad de revisar Personas;
* necesidad de nueva acreditación;
* necesidad de comunicación;
* o cualquier otra consecuencia funcional derivada del traslado.

---

### 15.6. Hechos que no produce por sí mismo

`PRC-012` no constituye por sí mismo:

* realización de una Practica;
* participación académica;
* presentación a Examen;
* Resultado académico;
* asignación funcional de Recurso;
* compatibilidad general permanente;
* mantenimiento de `BuqueBase`;
* acreditación de un requisito;
* comunicación realizada;
* autorización de seguridad;
* obligación económica;
* Pago;
* emisión de Titulo;
* ni cierre de Acta.

---

### 15.7. Principio de resultado consolidado

El resultado consolidado de `PRC-012` deberá interpretarse conforme al siguiente principio:

**el proceso conserva el traslado como hecho operativo propio, distinguiendo siempre entre lo previsto, las condiciones que permitían realizarlo y aquello que ocurrió efectivamente.**

Por tanto:

* necesidad no equivale a realización;
* planificación no equivale a realización;
* compatibilidad no equivale a utilización;
* asignación no equivale a utilización;
* Persona prevista no equivale a participante efectivo;
* Recurso previsto no equivale a Recurso utilizado;
* Fecha prevista no equivale a Fecha efectiva;
* Estado no equivale por sí solo a Resultado;
* y modificación posterior no deberá reescribir el histórico funcional.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-004 — Gestionar la realización de una Practica`.
* `PRC-006 — Gestionar la participación en una convocatoria de Examen`.
* `PRC-010 — Planificar y reprogramar una actividad`.
* `PRC-011 — Asignar recursos a una actividad`.
* `PRC-013 — Acreditar un requisito mediante evidencia`.
* `PRC-014 — Gestionar una comunicación`.
* `PRC-015 — Gestionar obligaciones económicas y Pagos`.
* `PRC-016 — Gestionar asignaciones de seguridad`.
* `PRC-017 — Cerrar un Acta`.

---

### 16.2. Dominio

* `DOM-000 — Mapa del dominio`.
* `DOM-001 — Glosario del dominio`.
* `DOM-002 — Reglas de negocio del dominio`.
* `DOM-003 — Modelo conceptual del dominio`.

---

### 16.3. Requisitos funcionales

* `RF-000 — Marco y catálogo de requisitos funcionales`.
* `RF-REC-006 — Conservar un Desplazamiento y su contexto funcional`.
* `RF-REC-007 — Registrar la función de una Persona en un Desplazamiento`.
* `RF-REC-005 — Validar la compatibilidad de Buque, Remolque y Vehiculo`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas`.
* `RF-CFG-004 — Resolver la disponibilidad de funcionalidades configurables para una Empresa`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.

La trazabilidad funcional directa de `PRC-012` queda establecida en la sección 11.

Los requisitos contextuales relacionados se encuentran igualmente documentados en dicha sección y no forman parte del recuento de requisitos funcionales directos.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-012` quedan establecidas en la sección 12.

---
