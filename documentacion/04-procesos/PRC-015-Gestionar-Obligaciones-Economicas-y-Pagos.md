# PRC-015 — Gestionar obligaciones económicas y Pagos

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Gestionar obligaciones económicas y Pagos |
| **Identificador** | `PRC-015` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-23 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Define el proceso funcional mediante el que se identifican, conservan y relacionan las obligaciones económicas, Pagos, aplicaciones de Pagos, movimientos económicos internos, ajustes, devoluciones, compensaciones, Pagos externos y retribuciones del dominio. |
| **Documentos relacionados** | `PRC-000` · `PRC-001` · `PRC-003` · `PRC-007` · `PRC-008` · `PRC-009` · `PRC-011` · `PRC-012` · `PRC-013` · `PRC-014` · `PRC-016` · `PRC-017` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | economía, ObligacionEconomica, Pago, PagoObligacion, ApunteContable, ApunteCausante, tasa oficial, devolución, compensación, retribución |

---

## 1. Propósito

### 1.1. Objetivo general

El propósito de `PRC-015 — Gestionar obligaciones económicas y Pagos` es gestionar los hechos económicos derivados de los recorridos funcionales del dominio.

El proceso deberá permitir representar y conservar, cuando corresponda:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* situación económica;
* precio del curso;
* tasa oficial;
* ajustes;
* devoluciones;
* compensaciones;
* Pagos externos;
* ApunteContable;
* ApunteCausante;
* retribuciones;
* y demás hechos económicos aplicables.

`PRC-015` deberá mantener diferenciados:

**hecho funcional originador**

**obligación económica**

**Pago**

**aplicación del Pago a una obligación**

**movimiento económico interno**

**situación económica derivada**

e

**histórico económico**.

---

### 1.2. Principio económico general

La existencia de un hecho funcional con consecuencias económicas no deberá implicar automáticamente:

* existencia de Pago;
* satisfacción de una ObligacionEconomica;
* existencia de ApunteContable;
* modificación de la situación académica;
* ni generación de un único hecho económico.

Del mismo modo, la existencia de un Pago no deberá implicar automáticamente:

* satisfacción completa de una ObligacionEconomica;
* generación de ApunteContable;
* ni modificación de la situación académica.

La situación económica deberá derivarse de los hechos económicos aplicables y no sustituirlos como histórico.

---

### 1.3. ObligacionEconomica y Pago

`ObligacionEconomica` deberá representar aquello que debe satisfacerse económicamente cuando un recorrido funcional produzca dicha obligación.

`Pago` deberá representar el hecho de que se haya producido un Pago.

Ambos conceptos deberán mantenerse diferenciados.

Por tanto:

**existencia de ObligacionEconomica**

no equivale a

**existencia de Pago**;

y

**existencia de Pago**

no equivale necesariamente a

**ObligacionEconomica completamente satisfecha**.

Una ObligacionEconomica podrá ser satisfecha mediante uno o varios Pagos.

Un Pago podrá aplicarse total o parcialmente a una o varias ObligacionEconomica cuando las reglas aplicables lo permitan.

La aplicación deberá representarse mediante `PagoObligacion`.

---

### 1.4. PagoObligacion

`PagoObligacion` deberá representar la aplicación total o parcial de un Pago a una ObligacionEconomica.

Deberá permitir determinar:

* qué Pago se aplica;
* a qué ObligacionEconomica;
* y, cuando corresponda, qué importe se aplica.

Un Pago podrá existir sin `PagoObligacion` cuando no exista una `ObligacionEconomica` previa aplicable o cuando el recorrido económico real admitido permita registrarlo de forma independiente. Cuando exista aplicación a una obligación, el Pago deberá poder disponer de una o varias `PagoObligacion`.

Una ObligacionEconomica deberá poder relacionarse con uno o varios Pagos.

La existencia de `PagoObligacion` no deberá utilizarse para eliminar la identidad propia de:

* Pago;
* ni ObligacionEconomica.

---

### 1.5. Situación económica

La situación económica deberá representar una interpretación derivada de los hechos económicos aplicables.

Podrá depender, entre otros elementos, de:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* Pagos parciales;
* devoluciones;
* compensaciones;
* ajustes;
* y demás hechos económicos.

La situación económica no deberá sustituir dichos hechos como histórico.

Deberá mantenerse diferenciada de la situación académica final.

Por tanto:

**situación económica**

no equivale a

**situación académica**.

Una modificación económica no deberá modificar automáticamente la situación académica salvo que exista una regla específica que establezca dicha dependencia.

---

### 1.6. Precio del curso y tasa oficial

El precio establecido para participar en un Acta deberá mantenerse diferenciado de las tasas oficiales exigidas por:

* administración;
* organismo competente;
* u otro tercero correspondiente.

Por tanto:

**precio del curso**

no equivale a

**tasa oficial**.

Una tasa oficial tampoco deberá considerarse automáticamente:

* ingreso de Empresa;
* ingreso de Centro;
* ni movimiento económico interno del Sistema.

Su tratamiento dependerá del circuito económico real en el que se produzca.

---

### 1.7. ApunteContable

`ApunteContable` deberá representar un movimiento económico registrado dentro del ámbito contable interno del Sistema.

Podrán existir ApuntesContables relativos, entre otros, a:

* cargos;
* ingresos;
* cobros;
* pagos;
* gastos;
* devoluciones;
* ajustes;
* compensaciones;
* anticipos;
* liquidaciones;
* retribuciones;
* mantenimiento;
* desplazamientos;
* estancias;
* utilización de recursos;
* y otros hechos económicos internos.

La existencia de un hecho económico o de un Pago no deberá generar automáticamente un ApunteContable.

Cuando un Pago se produzca completamente fuera del circuito económico interno podrá conservarse el Pago o su acreditación sin crear artificialmente un ApunteContable.

---

### 1.8. ApunteCausante

`ApunteCausante` deberá permitir relacionar un ApunteContable con el elemento o participación del dominio que explica su origen o finalidad.

Todo ApunteContable deberá disponer de al menos un ApunteCausante.

Cuando existan varios:

* exactamente uno deberá identificarse como principal;
* los restantes podrán conservarse como secundarios o relacionados.

La existencia de varios causantes no deberá provocar la duplicación artificial del ApunteContable.

---

### 1.9. Ajustes, devoluciones y compensaciones

Las correcciones económicas deberán preservar los hechos históricos.

Cuando resulte necesario realizar:

* ajuste;
* devolución;
* compensación;
* corrección;
* u otra regularización,

no deberán modificarse retroactivamente los ApuntesContables ni demás hechos económicos históricos cuya conservación resulte necesaria.

Deberán generarse los nuevos hechos económicos necesarios para representar la nueva situación manteniendo la trazabilidad.

---

### 1.10. Pagos externos

Un Pago podrá producirse completamente fuera del Sistema.

Esto podrá ocurrir, entre otros casos, cuando una obligación sea satisfecha directamente ante:

* administración;
* organismo;
* u otro tercero.

En estos casos podrá conservarse:

* Pago;
* referencia;
* Documento acreditativo;
* u otra evidencia admitida,

sin generar artificialmente un ApunteContable cuando el hecho no afecte al circuito económico interno.

---

### 1.11. Retribuciones

Las retribuciones deberán poder relacionarse con la participación o trabajo concreto que las justifique.

La existencia de Instructor o su relación general con una Empresa no deberá implicar por sí sola derecho a una retribución determinada.

Deberán mantenerse diferenciados:

**participación funcional**

y

**consecuencia económica derivada**.

Cuando la retribución forme parte del circuito económico interno podrá producir los hechos económicos y ApuntesContables que correspondan.

---

### 1.12. Principio de trazabilidad

Los hechos económicos deberán conservar información suficiente para interpretar posteriormente:

* qué obligación existía;
* qué hecho la originó;
* qué Pagos se produjeron;
* a qué obligaciones se aplicaron;
* qué importes fueron aplicados cuando corresponda;
* qué movimientos afectaron al circuito económico interno;
* qué elementos originaron cada ApunteContable;
* qué ajustes, devoluciones o compensaciones se produjeron;
* y cuál fue la evolución de la situación económica.

Las correcciones posteriores no deberán reescribir los hechos económicos históricos.

---

## 2. Alcance

### 2.1. Incluido en el proceso

`PRC-015` comprende, cuando corresponda:

* identificar consecuencias económicas derivadas de hechos funcionales;
* determinar ObligacionEconomica;
* conservar ObligacionEconomica;
* determinar precio del curso;
* diferenciar precio del curso y tasa oficial;
* registrar Pago;
* relacionar Pago con ObligacionEconomica mediante PagoObligacion;
* gestionar Pagos totales;
* gestionar Pagos parciales;
* determinar la situación económica;
* registrar Pagos externos;
* conservar referencias o Documentos acreditativos de Pagos externos;
* determinar cuándo un hecho afecta al circuito económico interno;
* generar ApunteContable cuando corresponda;
* relacionar ApunteContable con sus causantes mediante ApunteCausante;
* identificar el causante principal;
* conservar causantes secundarios o relacionados;
* gestionar ajustes;
* gestionar devoluciones;
* gestionar compensaciones;
* conservar efectos económicos derivados de traslados;
* conservar efectos económicos derivados de cambios de titulación;
* gestionar consecuencias económicas de recursos y logística;
* gestionar retribuciones cuando correspondan;
* conservar Fechas funcionales económicas;
* conservar histórico económico;
* y mantener trazabilidad de los hechos económicos.

---

### 2.2. Fuera del alcance

`PRC-015` no deberá absorber:

* incorporación funcional de Alumno a un Acta;
* traslado de Alumno entre Actas;
* cambio de titulación;
* realización de Practica;
* participación en convocatoria de Examen;
* planificación o reprogramación de actividades;
* asignación funcional de recursos;
* gestión del Desplazamiento;
* acreditación funcional de requisitos;
* gestión de comunicaciones;
* gestión de asignaciones de seguridad;
* cierre funcional de Acta;
* ni cualquier otro proceso que origine una consecuencia económica.

Tampoco deberá convertir en procesos propios:

* determinación de Normativa;
* resolución general de Configuracion efectiva;
* autorización;
* Auditoria;
* histórico funcional;
* clasificación mediante `Tipo`;
* determinación contextual de Fecha;
* consultas;
* informes;
* exportaciones;
* ni mantenimiento CRUD.

Estos elementos podrán intervenir como mecanismos transversales o contextuales sin constituir el objeto principal de `PRC-015`.

---

### 2.3. Frontera con el proceso originador

`PRC-015` deberá comenzar a actuar cuando un hecho funcional produzca o pueda producir una consecuencia económica que deba gestionarse.

El proceso originador deberá conservar la responsabilidad sobre el hecho funcional.

`PRC-015` deberá conservar la responsabilidad sobre su consecuencia económica.

Por tanto:

**hecho funcional**

no equivale a

**hecho económico derivado**.

Ejemplos:

* un `AlumnoActaTraslado` no equivale a una compensación o devolución;
* un cambio de titulación no equivale a una nueva ObligacionEconomica;
* un Desplazamiento no equivale a un gasto;
* una participación de Instructor no equivale a una retribución;
* una inscripción o participación no equivale a un Pago.

---

### 2.4. Frontera entre ObligacionEconomica y Pago

La existencia de una ObligacionEconomica deberá poder mantenerse aunque todavía no exista Pago.

La existencia de un Pago deberá conservarse como hecho propio.

Su aplicación a una o varias obligaciones deberá realizarse mediante `PagoObligacion`.

No deberá deducirse automáticamente que:

**Pago existente = obligación satisfecha**.

La satisfacción deberá determinarse a partir del conjunto de aplicaciones y hechos económicos correspondientes.

---

### 2.5. Frontera entre Pago y ApunteContable

Pago y ApunteContable deberán mantenerse diferenciados.

Un Pago podrá:

* formar parte del circuito económico interno;
* producir uno o varios efectos internos cuando corresponda;
* o producirse completamente fuera del Sistema.

Por tanto:

**Pago**

no equivale automáticamente a

**ApunteContable**.

Una tasa oficial pagada directamente por un Alumno al organismo competente podrá conservarse como Pago o acreditación sin generar por sí sola un ApunteContable.

---

### 2.6. Frontera entre situación económica e histórico

La situación económica deberá derivarse de los hechos existentes.

No deberá sustituir:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* devolución;
* ajuste;
* compensación;
* ni demás hechos económicos.

El Estado o situación actual no deberá utilizarse para reescribir el recorrido económico anterior.

---

### 2.7. Frontera con la situación académica

La situación económica de un `AlumnoActa` deberá mantenerse diferenciada de su situación académica.

La existencia de:

* deuda;
* Pago;
* Pago parcial;
* obligación satisfecha;
* devolución;
* compensación;
* u otro hecho económico

no deberá modificar automáticamente la situación académica salvo que una regla específica establezca una dependencia.

---

### 2.8. Frontera con Auditoria

`Auditoria` podrá registrar actuaciones realizadas sobre los elementos económicos.

Sin embargo:

**Auditoria no deberá sustituir el histórico económico funcional.**

La reconstrucción de:

* obligaciones;
* Pagos;
* aplicaciones;
* ApuntesContables;
* causantes;
* ajustes;
* devoluciones;
* compensaciones;
* y demás hechos económicos

deberá depender de los conceptos propios del dominio.

---

### 2.9. Granularidad del proceso

`PRC-015` deberá mantenerse inicialmente como un único proceso económico.

Durante su definición deberá comprobarse si la diversidad de:

* obligaciones;
* Pagos;
* aplicación de Pagos;
* movimientos internos;
* ajustes;
* Pagos externos;
* logística;
* y retribuciones

continúa formando un recorrido funcional coherente.

No deberá dividirse preventivamente.

Cualquier futura división deberá justificarse por una frontera funcional real detectada durante la revisión y propagarse posteriormente al nivel documental correspondiente.

---

### 2.10. Aplicabilidad de la gestión económica interna

La gestión económica interna del Sistema podrá constituir una funcionalidad configurable cuando así lo establezcan las reglas aplicables.

Para cada Empresa deberá determinarse, mediante su Configuracion efectiva, si el ámbito correspondiente de gestión económica interna se encuentra habilitado.

Cuando la gestión económica interna se encuentre habilitada, `PRC-015` podrá gestionar, cuando corresponda:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* situación económica;
* ajustes;
* devoluciones;
* compensaciones;
* ApunteContable;
* ApunteCausante;
* retribuciones;
* y demás hechos pertenecientes al circuito económico interno.

Cuando dicha funcionalidad se encuentre deshabilitada, no deberán generarse artificialmente estos hechos únicamente para reproducir dentro del Sistema un circuito de cobro, deuda o contabilidad que la Empresa no gestiona mediante el sistema.

La deshabilitación de la gestión económica interna no deberá implicar:

* inexistencia de consecuencias económicas reales;
* inexistencia de tasas oficiales;
* satisfacción automática de obligaciones;
* inexistencia de Pagos realizados externamente;
* eliminación o reinterpretación de hechos económicos históricos;
* ni desaparición de requisitos que deban acreditarse por otros mecanismos.

Los hechos económicos externos que sigan siendo funcionalmente relevantes deberán poder conservarse o acreditarse mediante los mecanismos correspondientes, aunque la Empresa no gestione internamente cobros y Pagos mediante el Sistema.

La habilitación funcional deberá resolverse conforme a `RN-CFG-008` y `RF-CFG-004`.

---

## 3. Inicio

### 3.1. Inicio general

`PRC-015` podrá iniciarse cuando un hecho funcional:

* origine una ObligacionEconomica;
* produzca un Pago;
* requiera aplicar un Pago a una obligación;
* produzca un movimiento económico interno;
* requiera un ajuste, devolución o compensación;
* produzca una consecuencia económica derivada de recursos o logística;
* origine una retribución;
* o produzca cualquier otro hecho económico que deba conservarse.

---

### 3.2. Inicio por ObligacionEconomica

El proceso podrá iniciarse cuando una regla funcional determine que existe una obligación económica.

La obligación podrá derivar, entre otros contextos, de:

* participación en un Acta;
* precio del curso;
* tasa oficial;
* cambio de situación;
* traslado;
* cambio de titulación;
* utilización de recursos;
* logística;
* u otro hecho admitido.

La existencia de la obligación no deberá implicar que ya exista Pago.

---

### 3.3. Inicio por Pago

El proceso podrá iniciarse cuando se produzca o deba registrarse un Pago.

Deberá determinarse:

* qué Pago se produjo;
* a qué ObligacionEconomica se aplica cuando corresponda;
* si la aplicación es total o parcial;
* y si el Pago afecta al circuito económico interno.

La existencia del Pago no deberá interpretarse automáticamente como satisfacción completa de una obligación.

---

### 3.4. Inicio por Pago externo

El proceso podrá iniciarse cuando deba conservarse información sobre un Pago producido completamente fuera del Sistema.

Podrá ser necesario conservar:

* referencia;
* Documento;
* Fecha;
* importe;
* obligación relacionada;
* organismo o tercero;
* u otra información funcional.

La existencia de dicho Pago no deberá generar artificialmente un ApunteContable cuando no exista movimiento económico interno.

---

### 3.5. Inicio por movimiento económico interno

El proceso podrá iniciarse cuando un hecho requiera registro dentro del circuito económico interno.

Podrán existir, entre otros:

* cargo;
* ingreso;
* cobro;
* pago;
* gasto;
* devolución;
* ajuste;
* compensación;
* anticipo;
* liquidación;
* retribución;
* mantenimiento;
* Desplazamiento;
* estancia;
* utilización de Recurso;
* u otro movimiento económico.

Cuando corresponda deberá generarse el ApunteContable necesario.

---

### 3.6. Inicio por corrección o ajuste

El proceso podrá iniciarse cuando sea necesario corregir económicamente un hecho anterior mediante:

* devolución;
* compensación;
* ajuste;
* regularización;
* u otro mecanismo admitido.

La corrección deberá producir nuevos hechos económicos cuando resulte necesario.

No deberá modificar retroactivamente los hechos históricos que continúen siendo válidos como representación de lo ocurrido.

---

### 3.7. Inicio por cambio funcional con consecuencias económicas

El proceso podrá iniciarse como consecuencia de cambios producidos en otros procesos.

Podrán incluir:

* AlumnoActaTraslado;
* cambio de titulación;
* cambio de planificación;
* sustitución de Recurso;
* modificación de Desplazamiento;
* u otro cambio funcional.

Deberán determinarse únicamente las consecuencias económicas correspondientes.

`PRC-015` no deberá realizar ni sustituir el cambio funcional que las origina.

---

### 3.8. Inicio por consecuencia económica de recursos o logística

El proceso podrá iniciarse cuando:

* utilización;
* mantenimiento;
* asignación;
* Desplazamiento;
* estancia;
* u otra circunstancia relacionada con recursos

produzca un hecho económico.

La consecuencia deberá poder relacionarse con los elementos funcionales que la originan mediante ApunteCausante cuando corresponda.

---

### 3.9. Inicio por retribución

El proceso podrá iniciarse cuando una participación o trabajo concreto origine una retribución.

La retribución deberá relacionarse con la participación que la justifica.

La mera existencia de Instructor o su relación general con Empresa no deberá iniciar por sí sola una retribución concreta.

---

## 4. Resultado

### 4.1. Resultado general

El resultado de `PRC-015` deberá ser una situación económica interpretable y trazable, derivada de hechos económicos conservados de forma explícita.

Según el recorrido podrán existir:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* situación económica actualizada;
* Pago parcial;
* obligación satisfecha;
* obligación pendiente;
* Pago externo registrado;
* Documento acreditativo;
* ApunteContable;
* ApunteCausante;
* ajuste;
* devolución;
* compensación;
* retribución;
* u otro hecho económico.

---

### 4.2. Resultado de ObligacionEconomica

Cuando el proceso determine una ObligacionEconomica deberá conservarse información suficiente para interpretar:

* qué obligación existe;
* qué hecho la origina;
* qué importe o condición económica corresponde;
* qué Fechas resultan aplicables;
* qué Pagos se han aplicado;
* y cuál es su situación.

La obligación deberá mantenerse aunque no exista todavía Pago.

---

### 4.3. Resultado de Pago

Cuando se produzca un Pago deberá conservarse como hecho económico propio.

Deberá poder determinarse, cuando corresponda:

* importe;
* Fecha;
* referencia;
* Documento;
* pagador;
* destinatario económico;
* obligación o obligaciones relacionadas;
* y demás contexto necesario.

El Pago no deberá interpretarse automáticamente como satisfacción completa de todas las obligaciones relacionadas.

---

### 4.4. Resultado de PagoObligacion

Cuando un Pago se aplique a una ObligacionEconomica deberá conservarse mediante `PagoObligacion`.

Deberá poder determinarse:

* Pago;
* ObligacionEconomica;
* importe aplicado cuando corresponda;
* y demás información necesaria.

La existencia de varias aplicaciones deberá permitir interpretar correctamente cómo se distribuyó el Pago.

---

### 4.5. Resultado de Pago parcial

Cuando un Pago satisfaga solo una parte de una ObligacionEconomica deberá mantenerse:

* el Pago realizado;
* la aplicación mediante PagoObligacion;
* la parte todavía pendiente;
* y la situación económica derivada.

No deberá marcarse automáticamente la obligación como completamente satisfecha.

---

### 4.6. Resultado de Pago externo

Cuando el Pago se produzca fuera del circuito económico interno deberá poder conservarse:

* Pago;
* referencia;
* Documento acreditativo;
* obligación relacionada;
* Fecha;
* y demás información necesaria.

No deberá generarse ApunteContable únicamente para representar un movimiento que no se haya producido dentro del ámbito económico interno del Sistema.

---

### 4.7. Resultado de ApunteContable

Cuando un hecho económico afecte al circuito interno deberá poder generarse el ApunteContable correspondiente.

El ApunteContable deberá conservar, cuando corresponda:

* naturaleza;
* importe;
* Fechas funcionales;
* finalidad;
* causantes;
* y demás información necesaria.

Todo ApunteContable deberá disponer de al menos un ApunteCausante.

---

### 4.8. Resultado de ApunteCausante

Cada ApunteCausante deberá permitir explicar el origen o finalidad del ApunteContable.

Cuando existan varios causantes:

* uno deberá identificarse como principal;
* los demás podrán ser secundarios o relacionados.

La multiplicidad de causantes no deberá duplicar artificialmente el ApunteContable.

---

### 4.9. Resultado de ajuste, devolución o compensación

Cuando sea necesario modificar la situación económica derivada de hechos anteriores deberán conservarse nuevos hechos que representen:

* ajuste;
* devolución;
* compensación;
* corrección;
* u otra regularización.

Los hechos anteriores no deberán modificarse retroactivamente cuando sean necesarios para conservar la trazabilidad.

---

### 4.10. Resultado económico de un traslado

Cuando `AlumnoActaTraslado` produzca consecuencias económicas deberán conservarse los nuevos hechos necesarios.

Podrán existir:

* diferencias;
* nuevas obligaciones;
* compensaciones;
* devoluciones;
* ajustes;
* u otras consecuencias.

No deberá eliminarse ni modificarse retroactivamente la información económica correspondiente al `AlumnoActa` de origen.

---

### 4.11. Resultado económico de un cambio de titulación

Cuando un cambio de titulación modifique las obligaciones económicas aplicables deberán reflejarse las diferencias mediante nuevos hechos económicos cuando corresponda.

Los hechos anteriores deberán conservarse.

---

### 4.12. Resultado económico de recursos y logística

Cuando recursos o logística produzcan consecuencias económicas deberá poder conservarse:

* movimiento económico;
* ApunteContable cuando corresponda;
* causante principal;
* causantes secundarios;
* importe;
* Fecha;
* finalidad;
* y demás contexto.

No deberán generarse varios ApuntesContables únicamente porque un mismo hecho económico tenga varios elementos funcionales relacionados.

---

### 4.13. Resultado de retribución

Cuando exista una retribución deberá poder relacionarse con la participación o trabajo concreto que la justifica.

Podrá generar ApunteContable cuando forme parte del circuito económico interno.

La retribución deberá mantenerse diferenciada de la participación funcional.

---

### 4.14. Resultado sobre la situación económica

La situación económica resultante deberá derivarse del conjunto de hechos aplicables.

No deberá determinarse únicamente por:

* existencia de Pago;
* último Pago;
* existencia de ApunteContable;
* ni un único Estado aislado.

Deberá poder distinguir, cuando corresponda:

* obligación pendiente;
* obligación parcialmente satisfecha;
* obligación satisfecha;
* exceso;
* devolución;
* compensación;
* ajuste;
* u otra situación económica admitida.

---

### 4.15. Resultado sobre la situación académica

`PRC-015` no deberá modificar automáticamente la situación académica.

La situación económica y la académica deberán permanecer diferenciadas.

Cuando una regla específica establezca una consecuencia académica derivada de una condición económica, dicha consecuencia deberá producirse en el proceso funcional responsable.

---

### 4.16. Resultado histórico

Al finalizar cualquier actuación económica deberá conservarse información suficiente para reconstruir:

* hecho originador;
* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* ApunteCausante;
* Fechas;
* ajustes;
* devoluciones;
* compensaciones;
* Pagos externos;
* retribuciones;
* y situación económica derivada.

La situación actual no deberá borrar el recorrido que permitió alcanzarla.

---

### 4.17. Principio de resultado

Los resultados de `PRC-015` deberán interpretarse conforme al siguiente principio:

**el proceso conserva hechos económicos y deriva de ellos la situación económica, sin convertir el Estado actual en sustituto del histórico ni confundir obligación, Pago, aplicación del Pago y movimiento contable interno.**

Por tanto:

* ObligacionEconomica no equivale a Pago;
* Pago no equivale a PagoObligacion;
* Pago no equivale necesariamente a obligación satisfecha;
* Pago no equivale necesariamente a ApunteContable;
* tasa oficial no equivale a precio del curso;
* tasa oficial no equivale necesariamente a ingreso de Empresa o Centro;
* ApunteContable no equivale a su causante;
* varios causantes no equivalen a varios ApuntesContables;
* ajuste no debe reescribir el hecho anterior;
* situación económica no equivale a histórico económico;
* y situación económica no equivale a situación académica.

---

## 5. Entradas y salidas

### 5.1. Entradas generales

`PRC-015` podrá recibir como entrada cualquier hecho funcional que produzca o pueda producir una consecuencia económica.

La entrada deberá conservar contexto suficiente para determinar:

* qué hecho se produjo;
* qué elemento o participación lo origina;
* si existe una ObligacionEconomica;
* si existe un Pago;
* si el hecho afecta al circuito económico interno;
* si existe una tasa oficial;
* si existe precio del curso;
* si se requiere un ajuste;
* si existe una devolución;
* si procede una compensación;
* si existe una retribución;
* y qué demás condiciones económicas resultan aplicables.

La entrada funcional no deberá confundirse con el hecho económico derivado.

---

### 5.2. Entrada derivada de AlumnoActa

`AlumnoActa` podrá constituir contexto de entrada cuando su incorporación, participación o evolución produzca consecuencias económicas.

Podrán derivarse:

* una o varias ObligacionEconomica;
* precio del curso;
* tasa oficial;
* Pagos;
* Pagos parciales;
* ajustes;
* devoluciones;
* compensaciones;
* u otros hechos económicos.

La existencia de `AlumnoActa` no deberá implicar automáticamente que exista una obligación económica concreta.

La obligación deberá derivarse de las reglas aplicables al contexto.

---

### 5.3. Entrada derivada de Acta

Acta podrá aportar contexto necesario para determinar:

* precio del curso;
* condiciones económicas;
* Empresa;
* actividad formativa;
* hechos relacionados;
* y demás información necesaria.

El precio asociado a la participación en un Acta deberá mantenerse diferenciado de cualquier tasa oficial.

---

### 5.4. Entrada derivada de un traslado

`AlumnoActaTraslado` podrá actuar como entrada cuando produzca consecuencias económicas.

Podrán ser necesarias:

* nuevas obligaciones;
* diferencias;
* devoluciones;
* compensaciones;
* ajustes;
* o cualquier otro hecho económico.

El contexto económico del `AlumnoActa` de origen deberá conservarse y no deberá reescribirse retroactivamente.

---

### 5.5. Entrada derivada de un cambio de titulación

Un cambio de titulación podrá actuar como entrada cuando modifique las condiciones económicas aplicables.

Podrá requerir:

* nueva ObligacionEconomica;
* diferencia económica;
* devolución;
* compensación;
* ajuste;
* o cualquier otra consecuencia.

Los hechos económicos anteriores deberán conservarse.

---

### 5.6. Entrada derivada de recursos y logística

La utilización, mantenimiento o Desplazamiento de recursos podrá actuar como entrada cuando produzca consecuencias económicas.

Podrán encontrarse relacionados:

* Acta;
* ActaPractica;
* ActaInstructor;
* AlumnoActaInstructor;
* ActaPracticaInstructor;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Documento;
* u otros conceptos económicamente relevantes.

Cuando exista ApunteContable, los distintos contextos que expliquen el movimiento deberán conservarse mediante ApunteCausante cuando corresponda.

La existencia de varios contextos relacionados no deberá generar automáticamente varios ApuntesContables si representan un mismo hecho económico.

---

### 5.7. Entrada derivada de una participación de Instructor

La participación o trabajo concreto de Instructor podrá actuar como entrada cuando produzca una retribución.

La entrada deberá permitir determinar:

* participación concreta;
* actividad;
* Fecha;
* contexto;
* y demás información necesaria.

La mera existencia de Instructor o su relación general con Empresa no deberá considerarse entrada suficiente para originar una retribución.

---

### 5.8. Entrada de Pago

Cuando se registre un Pago deberán poder conocerse, cuando corresponda:

* importe;
* Fechas funcionales;
* medio de pago;
* obligado;
* pagador efectivo;
* destinatario;
* referencia;
* justificante;
* Estado de validación;
* observaciones;
* y demás información necesaria.

No todos estos elementos deberán resultar obligatorios en todos los contextos.

Su necesidad deberá depender del significado funcional del Pago y de las reglas aplicables.

---

### 5.9. Entrada de Pago externo

Cuando el Pago se haya realizado fuera del Sistema podrá recibirse como entrada:

* referencia;
* justificante;
* Documento;
* importe;
* Fecha;
* organismo o tercero;
* obligación relacionada;
* y demás información necesaria.

El sistema podrá conservar únicamente la información funcional necesaria para acreditar el Pago cuando no gestione directamente la transacción.

---

### 5.10. Entrada de ajuste, devolución o compensación

Cuando se necesite corregir una situación económica deberán identificarse:

* hecho económico anterior;
* causa;
* nuevo hecho económico;
* importe cuando corresponda;
* Fecha;
* causantes;
* y demás contexto.

La entrada de corrección no deberá modificar directamente el hecho histórico anterior cuando sea necesario preservar la trazabilidad.

---

### 5.11. Entrada de Configuracion

Configuracion podrá aportar valores aplicables cuando una condición económica sea configurable dentro de los límites permitidos.

Podrá influir, cuando corresponda, en:

* precio;
* importes configurables;
* reglas operativas;
* criterios internos;
* u otras condiciones permitidas.

Configuracion no deberá reducir ni eliminar obligaciones mínimas establecidas por reglas de negocio o Normativa.

---

### 5.12. Entrada de Normativa

Normativa podrá determinar:

* tasa oficial;
* obligación;
* importe;
* destinatario económico;
* vigencia;
* ámbito;
* condiciones;
* o cualquier otro elemento normativamente establecido.

`PRC-015` deberá utilizar el contexto normativo aplicable cuando corresponda.

No deberá definir Normativa.

---

### 5.13. Entrada de Documento o evidencia

Documento o evidencia podrán intervenir cuando resulte necesario acreditar:

* Pago;
* tasa;
* devolución;
* compensación;
* gasto;
* retribución;
* u otro hecho económico.

La acreditación completa deberá mantenerse coordinada con `PRC-013`.

`PRC-015` deberá conservar la relación económica necesaria sin absorber el proceso especializado de acreditación.

---

### 5.14. Salidas generales

`PRC-015` podrá producir como salida:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* situación económica derivada;
* ApunteContable;
* ApunteCausante;
* ajuste;
* devolución;
* compensación;
* registro de Pago externo;
* retribución;
* información para comunicación;
* información para otros procesos asociados;
* Fechas funcionales;
* y trazabilidad económica.

---

### 5.15. Salida hacia otros procesos

Otros procesos podrán consumir información económica generada por `PRC-015`.

Podrán necesitar conocer:

* existencia de ObligacionEconomica;
* situación económica;
* existencia de Pago;
* satisfacción total o parcial;
* Pago externo;
* ajuste;
* devolución;
* compensación;
* o cualquier otro Resultado económico.

El proceso asociado deberá conservar la responsabilidad sobre la consecuencia funcional perteneciente a su ámbito.

---

### 5.16. Salida hacia PRC-014

Cuando un hecho económico necesite ser comunicado, `PRC-015` deberá poder proporcionar a `PRC-014` información suficiente sobre:

* hecho que origina la comunicación;
* destinatario cuando pueda determinarse;
* importe;
* situación;
* Fecha;
* obligación;
* Pago;
* vencimiento;
* o cualquier otra circunstancia relevante.

`PRC-014` deberá conservar la responsabilidad sobre la comunicación.

---

### 5.17. Salida histórica

La salida de `PRC-015` no deberá limitarse al Estado económico actual.

Deberá permitir reconstruir:

* obligaciones generadas;
* Pagos;
* aplicaciones;
* ApuntesContables;
* causantes;
* ajustes;
* devoluciones;
* compensaciones;
* retribuciones;
* y demás hechos.

---

### 5.18. Principio de entradas y salidas

Las entradas y salidas de `PRC-015` deberán interpretarse conforme al siguiente principio:

**los hechos funcionales originan contexto económico, mientras que `PRC-015` produce y conserva los hechos económicos derivados sin modificar la identidad funcional de aquello que los originó.**

Por tanto:

* entrada funcional no equivale a ObligacionEconomica;
* ObligacionEconomica no equivale a Pago;
* Pago no equivale a PagoObligacion;
* Pago no equivale necesariamente a ApunteContable;
* salida económica no equivale a decisión académica;
* y Estado económico no sustituye los hechos que lo originan.

---

## 6. Participantes

### 6.1. Criterio general

Los participantes de `PRC-015` deberán interpretarse según su función dentro del hecho económico.

Podrán intervenir:

* Persona;
* Alumno;
* Instructor;
* Empresa;
* Centro;
* administración;
* organismo externo;
* tercero;
* Usuario;
* proceso originador;
* u otros participantes admitidos.

La participación económica no deberá crear automáticamente una identidad nueva en el dominio.

---

### 6.2. Persona

Persona podrá intervenir en distintos contextos económicos.

Podrá actuar como:

* obligado;
* pagador efectivo;
* destinatario económico;
* beneficiario;
* receptor de devolución;
* u otra función admitida.

La función económica concreta deberá mantenerse diferenciada de la identidad general de Persona.

---

### 6.3. Alumno

Alumno podrá intervenir en hechos económicos relacionados con su participación formativa.

Podrá ser, según el contexto:

* sujeto de una obligación;
* obligado económico;
* pagador;
* Persona respecto de la que se conserva un Pago;
* destinatario de devolución;
* u otro participante.

La condición de Alumno no deberá implicar automáticamente que sea siempre el pagador efectivo.

---

### 6.4. AlumnoActa

`AlumnoActa` constituye un contexto funcional relevante para las consecuencias económicas de la participación de un Alumno en un Acta.

Podrá relacionarse con:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* situación económica;
* precio del curso;
* tasa oficial;
* ajustes;
* devoluciones;
* compensaciones;
* y demás hechos.

La situación económica de `AlumnoActa` deberá mantenerse diferenciada de su situación académica.

---

### 6.5. Instructor

Instructor podrá intervenir cuando una participación o trabajo concreto produzca una retribución.

Podrá actuar como:

* beneficiario;
* destinatario económico;
* participante funcional que origina un gasto;
* u otra función económica.

La relación general de Instructor con Empresa no deberá generar por sí sola derecho económico concreto.

---

### 6.6. Empresa

Empresa podrá intervenir como:

* contexto económico;
* receptora de ingresos;
* pagadora;
* obligada;
* responsable de Configuracion aplicable;
* participante en el circuito económico interno;
* u otra función.

No todo Pago relacionado con una actividad de Empresa deberá considerarse ingreso suyo.

Especialmente, una tasa oficial destinada a una administración u organismo externo deberá mantenerse diferenciada.

---

### 6.7. Centro

Centro podrá intervenir cuando exista una relación económica funcionalmente válida.

Podrá actuar como:

* contexto;
* destinatario;
* pagador;
* receptor;
* u otra función admitida.

Una tasa oficial no deberá considerarse automáticamente ingreso de Centro.

---

### 6.8. Administración u organismo competente

Una administración u organismo externo podrá intervenir como destinatario económico de:

* tasas oficiales;
* Pagos externos;
* u otras obligaciones.

Cuando el Pago se realice completamente ante dicho tercero y fuera del circuito interno, podrá conservarse el Pago o su acreditación sin generar artificialmente ApunteContable.

---

### 6.9. Tercero externo

Un tercero podrá intervenir cuando una obligación se satisfaga fuera del Sistema.

La participación del tercero deberá permitir interpretar:

* destinatario del Pago;
* contexto;
* referencia;
* Documento;
* y demás información relevante.

---

### 6.10. Pagador efectivo

El pagador efectivo representa quien realiza realmente el Pago.

Deberá mantenerse diferenciado del obligado cuando ambas funciones no coincidan.

Por tanto:

**obligado**

no equivale necesariamente a

**pagador efectivo**.

El modelo conceptual contempla expresamente ambos datos dentro de la información potencial de Pago.

---

### 6.11. Obligado

El obligado representa la Persona, entidad o contexto sobre el que recae una ObligacionEconomica cuando corresponda.

La existencia de obligado no deberá determinar automáticamente quién realizará el Pago.

---

### 6.12. Destinatario económico

El destinatario económico representa quien recibe o debe recibir económicamente un Pago.

Podrá ser:

* Empresa;
* Centro;
* Instructor;
* administración;
* organismo;
* tercero;
* u otro concepto.

Deberá mantenerse diferenciado del proceso funcional que originó la obligación.

---

### 6.13. Usuario

Usuario podrá intervenir realizando operaciones económicas autorizadas.

Podrá:

* registrar Pago;
* generar o confirmar información;
* realizar ajuste;
* registrar devolución;
* o efectuar otras actuaciones permitidas.

La autorización técnica del Usuario deberá mantenerse diferenciada del significado económico del hecho registrado.

---

### 6.14. Proceso originador

El proceso originador representa el recorrido funcional que produce una consecuencia económica.

Podrá corresponder, entre otros, a:

* incorporación;
* traslado;
* cambio de titulación;
* Practica;
* asignación;
* Desplazamiento;
* utilización de recursos;
* cierre;
* u otro proceso.

`PRC-015` deberá conservar la consecuencia económica sin absorber la responsabilidad del proceso originador.

---

### 6.15. Participantes múltiples

Un mismo hecho económico podrá involucrar varios participantes.

Por ejemplo, un Pago podrá incluir:

* obligado;
* pagador efectivo;
* destinatario;
* Empresa;
* Alumno;
* organismo externo.

Estas funciones deberán mantenerse diferenciadas cuando tengan significado propio.

Una misma Persona o entidad podrá desempeñar varias funciones cuando el contexto lo permita.

---

### 6.16. Principio de participación

Los participantes de `PRC-015` deberán interpretarse conforme al siguiente principio:

**cada participante mantiene su identidad propia y desempeña únicamente la función económica que le corresponde dentro del hecho concreto.**

Por tanto:

* Alumno no equivale necesariamente a pagador;
* obligado no equivale necesariamente a pagador efectivo;
* Empresa no equivale necesariamente a destinatario de toda tasa;
* Instructor no equivale automáticamente a beneficiario de retribución;
* Usuario no equivale a participante económico;
* y proceso originador no equivale al hecho económico derivado.

---

## 7. Información y conceptos implicados

### 7.1. ObligacionEconomica

`ObligacionEconomica` representa una obligación de naturaleza económica derivada de un hecho o contexto funcional cuando las reglas aplicables así lo determinen.

Deberá poder conservar información suficiente para interpretar:

* origen;
* obligado;
* concepto;
* importe cuando corresponda;
* Fechas funcionales;
* Estado;
* Pagos aplicados;
* situación;
* y demás información necesaria.

Una ObligacionEconomica podrá existir sin Pago.

Una misma ObligacionEconomica podrá satisfacerse mediante varios Pagos.

---

### 7.2. Pago

`Pago` representa el hecho funcional de que se ha producido un Pago o de que debe conservarse su acreditación.

Cuando corresponda podrá conservar:

* importe;
* Fechas mediante Fecha y Tipo;
* medio de pago;
* obligado;
* pagador efectivo;
* destinatario;
* referencia;
* justificante;
* Estado de validación;
* observaciones;
* y demás información necesaria.

Pago deberá conservar identidad propia.

No deberá confundirse con:

* ObligacionEconomica;
* PagoObligacion;
* ApunteContable;
* ni situación económica.

---

### 7.3. PagoObligacion

`PagoObligacion` representa la relación mediante la que una parte de un Pago se aplica a una ObligacionEconomica.

Conceptualmente:

`Pago 1 — 0..* PagoObligacion`

`ObligacionEconomica 1 — 0..* PagoObligacion`.

Cada `PagoObligacion` deberá relacionar exactamente:

* un Pago;
* y una ObligacionEconomica.

Podrá conservar:

* importe aplicado;
* Fechas;
* Estado;
* observaciones;
* y demás información necesaria.

`PagoObligacion` no deberá sustituir a ninguno de los dos conceptos relacionados.

---

### 7.4. Importe aplicado

Importe aplicado representa la parte de un Pago atribuida a una ObligacionEconomica determinada.

Deberá conservarse cuando resulte necesario para interpretar:

* Pago parcial;
* aplicación múltiple;
* satisfacción de obligación;
* saldo pendiente;
* u otra situación.

La suma de los importes aplicados deberá respetar las reglas económicas correspondientes.

---

### 7.5. Pago total

Pago total representa una situación en la que los hechos económicos aplicables permiten determinar que una ObligacionEconomica ha sido completamente satisfecha.

No deberá deducirse únicamente de la existencia de un Pago.

Deberá derivarse de:

* PagoObligacion;
* importes aplicados;
* ajustes;
* devoluciones;
* compensaciones;
* y demás hechos relevantes.

---

### 7.6. Pago parcial

Pago parcial representa una situación en la que uno o varios Pagos satisfacen únicamente parte de una ObligacionEconomica.

La existencia de Pago parcial deberá mantener:

* obligación;
* Pago;
* aplicación;
* importe aplicado;
* parte pendiente;
* y situación derivada.

La existencia de un Pago no deberá convertir automáticamente la obligación en satisfecha.

---

### 7.7. Situación económica

La situación económica representa una conclusión derivada del conjunto de hechos económicos aplicables.

Podrá expresar, cuando corresponda:

* pendiente;
* parcialmente satisfecha;
* satisfecha;
* exceso;
* devolución pendiente;
* compensación;
* ajuste;
* u otra situación.

No deberá sustituir los hechos históricos que permiten determinarla.

Deberá mantenerse diferenciada de la situación académica.

---

### 7.8. Precio del curso

Precio del curso representa la condición económica asociada a la participación en un Acta cuando corresponda.

Deberá mantenerse diferenciado de tasa oficial.

El precio podrá formar parte de una ObligacionEconomica según las reglas aplicables.

---

### 7.9. Tasa oficial

Tasa oficial representa una obligación económica exigida por una administración u organismo competente.

No deberá confundirse con el precio del curso.

Tampoco deberá considerarse automáticamente ingreso de Empresa o Centro cuando su destinatario económico sea un tercero externo.

---

### 7.10. Pago externo

Pago externo representa un Pago producido completamente fuera del circuito económico interno del Sistema.

Podrá corresponder, por ejemplo, a una tasa oficial pagada directamente al organismo competente.

En estos casos Sistema podrá conservar:

* Pago;
* referencia;
* Documento;
* justificante;
* evidencia;
* y demás contexto

sin generar ApunteContable cuando no exista movimiento interno.

---

### 7.11. ApunteContable

`ApunteContable` representa un movimiento económico registrado dentro del ámbito contable interno del Sistema.

Podrá corresponder, entre otros, a:

* cargo;
* ingreso;
* cobro;
* pago;
* gasto;
* devolución;
* ajuste;
* compensación;
* anticipo;
* liquidación;
* retribución;
* mantenimiento;
* Desplazamiento;
* estancia;
* utilización de recursos;
* u otro movimiento interno.

Deberá conservar, cuando corresponda:

* naturaleza;
* importe;
* Fechas funcionales;
* finalidad;
* y demás información necesaria.

Pago y ApunteContable deberán mantenerse diferenciados.

---

### 7.12. ApunteCausante

`ApunteCausante` representa la relación entre un ApunteContable y el elemento o participación que explica su origen o finalidad.

Conceptualmente:

`ApunteContable 1 — 1..* ApunteCausante`.

Todo ApunteContable deberá disponer de al menos un ApunteCausante.

Cuando existan varios:

* exactamente uno deberá poder identificarse como principal;
* los restantes podrán conservarse como secundarios o relacionados.

La existencia de varios causantes no deberá provocar duplicación artificial del ApunteContable.

---

### 7.13. Causante principal

Causante principal representa el elemento que mejor explica el origen o finalidad principal de un ApunteContable cuando este disponga de varios causantes.

Cada ApunteContable con múltiples causantes deberá disponer exactamente de uno identificado como principal.

Los restantes deberán mantenerse como secundarios o relacionados.

---

### 7.14. Causante secundario o relacionado

Un causante secundario permite conservar otros contextos funcionalmente relevantes relacionados con el mismo movimiento económico.

Su existencia no deberá crear un nuevo ApunteContable cuando todos los causantes correspondan al mismo hecho económico.

---

### 7.15. Naturaleza económica

La naturaleza deberá permitir interpretar qué clase de movimiento representa un ApunteContable.

Podrá corresponder a:

* cargo;
* ingreso;
* cobro;
* gasto;
* devolución;
* ajuste;
* compensación;
* retribución;
* u otra categoría admitida.

Cuando la clasificación sea extensible podrá utilizarse `Tipo`.

---

### 7.16. Ajuste

Ajuste representa un nuevo hecho económico utilizado para corregir o regularizar una situación anterior sin modificar retroactivamente el histórico.

El ajuste deberá conservar relación suficiente con el contexto que lo justifica cuando resulte necesario.

---

### 7.17. Devolución

Devolución representa un hecho económico mediante el que se restituye total o parcialmente un importe cuando corresponda.

La devolución deberá conservarse como nuevo hecho.

No deberá eliminar ni modificar retroactivamente el Pago o ApunteContable anterior que originó su necesidad.

---

### 7.18. Compensación

Compensación representa un hecho económico mediante el que una cantidad, obligación o diferencia se aplica para compensar otra situación económica cuando las reglas lo permitan.

La compensación deberá mantenerse trazable.

No deberá convertir automáticamente los hechos anteriores en inexistentes.

---

### 7.19. Retribución

Retribución representa una consecuencia económica asociada a una participación o trabajo concreto.

Podrá relacionarse con:

* ActaInstructor;
* AlumnoActaInstructor;
* ActaPracticaInstructor;
* u otra participación funcional.

La retribución deberá mantenerse diferenciada de la participación que la justifica.

---

### 7.20. Medio de pago

Medio de pago podrá representar la forma mediante la que se ha realizado un Pago cuando dicha información resulte necesaria.

Su catálogo podrá gestionarse mediante `Tipo` cuando corresponda.

La existencia de un medio de pago no deberá implicar por sí sola que el Pago haya sido validado.

---

### 7.21. Referencia de Pago

Referencia representa un identificador o dato que permite contextualizar o localizar un Pago.

Podrá resultar especialmente relevante en Pagos externos.

La referencia no deberá sustituir al Pago.

---

### 7.22. Justificante

Justificante representa Documento o evidencia utilizada para acreditar un Pago cuando corresponda.

La existencia del justificante no deberá crear por sí sola el Pago si el hecho funcional no ha sido determinado.

Cuando resulte necesaria acreditación deberá coordinarse con `PRC-013`.

---

### 7.23. Estado de validación

Estado de validación podrá expresar la situación de comprobación de un Pago cuando resulte necesario.

Deberá mantenerse diferenciado de:

* Pago;
* PagoObligacion;
* situación económica;
* y Estado académico.

No deberá sustituir el histórico de validaciones cuando este resulte funcionalmente relevante.

---

### 7.24. Fecha

`Fecha` deberá utilizarse para representar los hechos temporales funcionales económicos.

Podrán existir, según corresponda:

* generación de obligación;
* vencimiento;
* Pago;
* aplicación;
* validación;
* devolución;
* ajuste;
* compensación;
* ApunteContable;
* retribución;
* u otros hechos.

Cada Fecha deberá conservar su significado mediante `Tipo`.

---

### 7.25. Tipo

`Tipo` podrá utilizarse para clasificar conceptos económicos extensibles.

Podrá aplicarse, cuando corresponda, a:

* naturaleza del ApunteContable;
* medio de pago;
* Tipo de Fecha;
* Estado;
* concepto económico;
* u otra clasificación.

`Tipo` deberá mantenerse como estructura central jerárquica y no deberá sustituir conceptos que necesiten identidad o relaciones propias.

---

### 7.26. Documento

Documento podrá intervenir para acreditar:

* Pago;
* tasa;
* gasto;
* devolución;
* retribución;
* u otro hecho económico.

Documento deberá conservar identidad propia.

No deberá confundirse con:

* Pago;
* ObligacionEconomica;
* ApunteContable;
* ni acreditación.

---

### 7.27. Configuracion

Configuracion podrá determinar valores económicos únicamente cuando su variación resulte permitida.

Deberá mantenerse diferenciada de:

* obligación normativa;
* tasa oficial;
* hecho económico;
* y situación derivada.

Los cambios posteriores de Configuracion no deberán modificar automáticamente hechos económicos históricos.

---

### 7.28. Normativa

Normativa podrá determinar:

* tasa;
* obligación;
* importe;
* destinatario;
* condiciones;
* vigencia;
* ámbito;
* u otras reglas económicas.

Cuando influya materialmente en un hecho económico deberá poder conservarse contexto suficiente para interpretarlo históricamente.

---

### 7.29. Estado económico

Estado económico podrá utilizarse como expresión resumida de la situación económica cuando resulte necesario.

No deberá constituir la única fuente para reconstruir el recorrido económico.

Deberá derivarse del conjunto de hechos aplicables.

---

### 7.30. Histórico económico

El histórico económico representa la conservación del recorrido completo de hechos económicos relevantes.

Deberá permitir reconstruir:

* origen;
* obligación;
* Pago;
* PagoObligacion;
* ApunteContable;
* causantes;
* Pagos externos;
* ajustes;
* devoluciones;
* compensaciones;
* retribuciones;
* Fechas;
* y demás contexto.

Las correcciones no deberán reescribir retroactivamente este histórico.

---

### 7.31. Auditoria

`Auditoria` podrá registrar actuaciones realizadas sobre los conceptos económicos.

Podrá conservar:

* creación;
* modificación;
* validación;
* actuación de Usuario;
* u otras operaciones.

Sin embargo:

**Auditoria no sustituye el histórico económico funcional.**

---

### 7.32. Principio conceptual

Los conceptos económicos implicados en `PRC-015` deberán interpretarse conforme al siguiente principio:

**la obligación expresa qué debe satisfacerse, el Pago representa el hecho de pagar, PagoObligacion materializa cómo se aplica dicho Pago, ApunteContable representa únicamente el movimiento interno cuando exista y ApunteCausante conserva el contexto funcional que lo justifica.**

Por tanto:

* ObligacionEconomica no equivale a Pago;
* Pago no equivale a PagoObligacion;
* PagoObligacion no sustituye Pago ni ObligacionEconomica;
* Pago no equivale necesariamente a ApunteContable;
* ApunteContable no equivale a ApunteCausante;
* varios causantes no implican varios ApuntesContables;
* precio del curso no equivale a tasa oficial;
* situación económica no equivale a situación académica;
* Estado económico no sustituye el histórico;
* y Auditoria no sustituye los hechos económicos del dominio.

---

## 8. Actividades principales

### 8.1. Identificar el hecho funcional con consecuencia económica

Deberá identificarse el hecho funcional que origina o puede originar una consecuencia económica.

Podrá corresponder, entre otros, a:

* incorporación de Alumno a Acta;
* participación;
* traslado entre Actas;
* cambio de titulación;
* utilización de recursos;
* mantenimiento;
* Desplazamiento;
* estancia;
* participación de Instructor;
* obligación normativa;
* Pago;
* devolución;
* compensación;
* u otro hecho funcional admitido.

`PRC-015` deberá conservar únicamente la consecuencia económica derivada.

No deberá sustituir ni modificar el hecho funcional originador.

---

### 8.2. Determinar si existe una consecuencia económica

Deberá determinarse si el hecho identificado produce realmente una consecuencia económica.

La existencia de:

* AlumnoActa;
* Acta;
* Instructor;
* Recurso;
* Desplazamiento;
* Documento;
* o cualquier otro elemento relacionado

no deberá producir automáticamente:

* ObligacionEconomica;
* Pago;
* ApunteContable;
* retribución;
* ni otro hecho económico.

La consecuencia deberá derivarse de las reglas aplicables.

---

### 8.3. Identificar el contexto económico

Cuando exista consecuencia económica deberá determinarse el contexto necesario para interpretarla.

Podrá ser necesario conocer:

* origen;
* Empresa;
* Centro;
* AlumnoActa;
* Persona;
* Instructor;
* actividad;
* Recurso;
* Desplazamiento;
* administración;
* organismo;
* tercero;
* Fecha;
* Normativa;
* Configuracion;
* y demás elementos.

El contexto deberá mantenerse diferenciado del propio hecho económico.

---

### 8.4. Determinar si existe una ObligacionEconomica

Cuando el hecho funcional implique una obligación deberá determinarse si corresponde crear o conservar una `ObligacionEconomica`.

Deberá poder identificarse, cuando corresponda:

* obligado;
* concepto;
* origen;
* importe;
* Fecha;
* vencimiento;
* destinatario económico;
* y demás condiciones.

La existencia de ObligacionEconomica no deberá implicar que exista Pago.

---

### 8.5. Determinar la naturaleza de la obligación

Deberá determinarse qué naturaleza tiene la obligación económica.

Podrá corresponder, entre otros contextos, a:

* precio del curso;
* tasa oficial;
* utilización de recursos;
* logística;
* retribución;
* ajuste;
* u otra obligación admitida.

La clasificación podrá apoyarse en `Tipo` cuando corresponda.

---

### 8.6. Diferenciar precio del curso y tasa oficial

Cuando existan ambos conceptos deberán mantenerse separados.

El precio del curso deberá corresponder a la condición económica asociada a la participación en el Acta cuando corresponda.

La tasa oficial deberá corresponder a la obligación exigida por una administración u organismo competente.

Una tasa oficial no deberá considerarse automáticamente ingreso de Empresa o Centro.

---

### 8.7. Determinar el obligado

Deberá identificarse quién o qué debe satisfacer económicamente la obligación cuando corresponda.

El obligado podrá ser:

* Persona;
* Alumno;
* Empresa;
* Centro;
* u otro participante admitido.

La condición de obligado deberá mantenerse diferenciada de quien realice efectivamente el Pago.

---

### 8.8. Determinar el destinatario económico

Deberá determinarse quién debe recibir el importe correspondiente cuando resulte necesario.

Podrá ser:

* Empresa;
* Centro;
* Instructor;
* administración;
* organismo;
* tercero;
* u otro destinatario.

El destinatario económico deberá mantenerse diferenciado del proceso que originó la obligación.

---

### 8.9. Determinar el importe o condición económica

Cuando la obligación disponga de importe deberá determinarse conforme a las reglas aplicables.

La determinación podrá depender de:

* precio;
* tasa;
* Configuracion;
* Normativa;
* participación;
* Recurso;
* actividad;
* u otras condiciones.

No deberán inventarse importes cuando la documentación o contexto no permitan determinarlos.

---

### 8.10. Determinar las Fechas funcionales de la obligación

Deberán conservarse mediante `Fecha` los hechos temporales relevantes.

Podrán existir:

* generación;
* exigibilidad;
* vencimiento;
* modificación;
* satisfacción;
* cancelación;
* u otras Fechas.

Cada Fecha deberá mantener su significado mediante `Tipo`.

---

### 8.11. Registrar la ObligacionEconomica

Una vez determinada deberá conservarse la ObligacionEconomica con información suficiente para interpretar:

* origen;
* obligado;
* importe cuando corresponda;
* concepto;
* Fechas;
* situación;
* y demás condiciones.

No deberá calcularse su satisfacción únicamente mediante un Estado almacenado.

La situación deberá derivarse de los hechos relacionados.

---

### 8.12. Identificar la existencia de un Pago

Cuando se produzca o deba acreditarse un Pago deberá identificarse el hecho correspondiente.

Podrá recibirse información como:

* importe;
* Fecha;
* medio;
* obligado;
* pagador efectivo;
* destinatario;
* referencia;
* justificante;
* Estado de validación;
* observaciones;
* y demás información necesaria.

---

### 8.13. Determinar el pagador efectivo

Cuando resulte relevante deberá identificarse quién realizó realmente el Pago.

Deberán mantenerse diferenciados:

**obligado**

y

**pagador efectivo**.

Ambos podrán coincidir o corresponder a participantes distintos.

---

### 8.14. Determinar el destinatario efectivo del Pago

Deberá poder determinarse, cuando corresponda, quién recibió el Pago.

Esta información resultará especialmente relevante para distinguir:

* Pagos internos;
* Pagos externos;
* tasas oficiales;
* retribuciones;
* y demás situaciones.

---

### 8.15. Determinar si el Pago necesita acreditación

Cuando el Pago no pueda considerarse validado únicamente con la información registrada podrá ser necesario utilizar:

* Documento;
* justificante;
* referencia;
* evidencia externa;
* evidencia interna;
* u otro mecanismo válido.

La acreditación deberá coordinarse con `PRC-013`.

`PRC-015` deberá mantener la información económica correspondiente sin sustituir el proceso especializado de acreditación.

---

### 8.16. Registrar el Pago

Cuando exista información suficiente deberá conservarse el Pago como hecho funcional propio.

La existencia del Pago no deberá implicar automáticamente:

* satisfacción completa de una ObligacionEconomica;
* generación de ApunteContable;
* ni modificación de situación académica.

---

### 8.17. Determinar qué ObligacionEconomica satisface el Pago

Deberá determinarse a qué obligación o conjunto de obligaciones se aplica el Pago.

Un Pago podrá aplicarse a varias ObligacionEconomica.

Una ObligacionEconomica podrá satisfacerse mediante varios Pagos.

---

### 8.18. Crear PagoObligacion

Por cada aplicación de un Pago a una ObligacionEconomica deberá conservarse la correspondiente `PagoObligacion`.

Cada `PagoObligacion` deberá relacionar exactamente:

* un Pago;
* y una ObligacionEconomica.

Podrá conservar además:

* importe aplicado;
* Fecha;
* Estado;
* observaciones;
* y demás información necesaria.

---

### 8.19. Determinar el importe aplicado

Cuando un Pago se aplique parcial o conjuntamente a varias obligaciones deberá determinarse el importe correspondiente a cada `PagoObligacion`.

La suma de los importes aplicados deberá respetar las reglas económicas correspondientes.

No deberá asignarse artificialmente un importe cuando la información disponible no permita determinarlo.

---

### 8.20. Determinar si la ObligacionEconomica está satisfecha

La satisfacción deberá derivarse del conjunto de hechos económicos aplicables.

Deberán considerarse:

* PagoObligacion;
* importes aplicados;
* Pagos parciales;
* devoluciones;
* ajustes;
* compensaciones;
* y demás hechos relevantes.

La mera existencia de un Pago no deberá implicar satisfacción completa.

---

### 8.21. Determinar si existe Pago parcial

Cuando el conjunto de aplicaciones no cubra completamente la ObligacionEconomica deberá mantenerse la situación parcial.

Deberá conservarse:

* obligación;
* Pagos existentes;
* importes aplicados;
* importe o condición pendiente cuando corresponda;
* y situación económica derivada.

---

### 8.22. Determinar la situación económica derivada

La situación económica deberá calcularse a partir de los hechos económicos aplicables.

No deberá derivarse únicamente:

* del último Pago;
* de la existencia de un Pago;
* de un Estado aislado;
* ni de un ApunteContable.

Podrán intervenir:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ajustes;
* devoluciones;
* compensaciones;
* y demás hechos.

La situación económica deberá mantenerse diferenciada de la situación académica.

---

### 8.23. Determinar si el Pago se produce dentro o fuera del circuito económico interno

Deberá determinarse si el Pago afecta realmente a la economía interna gestionada por el Sistema.

Podrá distinguirse:

* Pago interno;
* Pago externo;
* Pago relacionado con tasa oficial;
* u otra situación.

Esta decisión será necesaria para determinar si corresponde generar ApunteContable.

---

### 8.24. Gestionar un Pago externo

Cuando el Pago se produzca completamente fuera del Sistema deberá poder conservarse:

* Pago;
* referencia;
* Documento;
* justificante;
* Fecha;
* obligación relacionada;
* destinatario externo;
* y demás información necesaria.

No deberá generarse artificialmente un ApunteContable cuando el Pago no afecte al circuito económico interno.

---

### 8.25. Determinar si debe existir ApunteContable

Cuando el hecho económico requiera registro dentro del ámbito contable interno deberá generarse un ApunteContable.

La existencia de:

* ObligacionEconomica;
* Pago;
* Documento;
* o hecho funcional

no deberá implicar automáticamente ApunteContable.

`RN-ECO-001` establece que únicamente los hechos económicos que requieran registro interno deberán poder representarse mediante ApunteContable.

---

### 8.26. Crear ApunteContable

Cuando corresponda deberá generarse el ApunteContable necesario.

Deberá poder conservar:

* naturaleza;
* importe;
* Fecha;
* finalidad;
* contexto;
* y demás información relevante.

Las Fechas funcionales deberán representarse mediante `Fecha` y `Tipo`.

---

### 8.27. Determinar la naturaleza del ApunteContable

Deberá identificarse qué movimiento económico representa.

Podrá corresponder a:

* cargo;
* ingreso;
* cobro;
* pago;
* gasto;
* devolución;
* ajuste;
* compensación;
* anticipo;
* liquidación;
* retribución;
* mantenimiento;
* Desplazamiento;
* estancia;
* utilización de recursos;
* u otro movimiento interno.

---

### 8.28. Identificar los causantes del ApunteContable

Todo ApunteContable deberá disponer de al menos un ApunteCausante.

Podrán actuar como causantes:

* AlumnoActa;
* Acta;
* ActaInstructor;
* AlumnoActaInstructor;
* ActaPractica;
* ActaPracticaInstructor;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Documento;
* ObligacionEconomica;
* Pago;
* u otros hechos económicamente relevantes.

La relación deberá permitir explicar el origen o finalidad del movimiento.

---

### 8.29. Crear ApunteCausante

Por cada contexto económico que deba conservarse deberá poder crearse un `ApunteCausante`.

`ApunteCausante` deberá mantenerse diferenciado del ApunteContable.

La existencia de varios ApunteCausante no deberá originar automáticamente varios ApuntesContables.

---

### 8.30. Determinar el causante principal

Cuando un ApunteContable disponga de varios ApunteCausante deberá identificarse exactamente uno como principal.

El causante principal deberá representar el elemento que mejor explique el origen o finalidad principal del movimiento.

---

### 8.31. Conservar causantes secundarios

Los demás ApunteCausante podrán mantenerse como:

* secundarios;
* relacionados;
* o equivalentes según el modelo.

Deberán permitir conservar contexto adicional sin duplicar artificialmente el movimiento económico.

---

### 8.32. Evitar duplicación de ApunteContable

Cuando un mismo hecho económico se encuentre relacionado con varios conceptos funcionales deberá comprobarse si todos ellos representan contextos del mismo movimiento.

En ese caso deberá existir un único ApunteContable con varios ApunteCausante.

No deberán generarse varios movimientos internos únicamente por existir múltiples contextos relacionados.

---

### 8.33. Gestionar ajustes económicos

Cuando resulte necesario corregir una situación anterior deberá generarse el nuevo hecho económico correspondiente.

El ajuste deberá:

* mantener relación con el contexto anterior cuando resulte necesario;
* conservar Fecha;
* conservar importe;
* generar ApunteContable cuando forme parte del circuito interno;
* y mantener trazabilidad.

No deberá modificar retroactivamente el hecho económico anterior.

---

### 8.34. Gestionar devoluciones

Cuando corresponda devolver total o parcialmente un importe deberá generarse la devolución como nuevo hecho económico.

La devolución deberá poder relacionarse con:

* Pago;
* obligación;
* ApunteContable;
* causante;
* y demás contexto relevante.

El Pago original no deberá eliminarse ni convertirse retrospectivamente en inexistente.

---

### 8.35. Gestionar compensaciones

Cuando las reglas permitan compensar importes o diferencias deberá generarse la compensación correspondiente.

Deberá conservarse suficiente información para interpretar:

* qué se compensa;
* por qué;
* importe;
* Fecha;
* y efectos económicos.

La compensación no deberá reescribir los hechos anteriores.

---

### 8.36. Recalcular la situación económica después de ajustes

Después de:

* Pago;
* devolución;
* ajuste;
* compensación;
* o cualquier otro hecho relevante,

deberá poder determinarse nuevamente la situación económica.

La nueva situación deberá derivarse del conjunto completo de hechos vigentes e históricos aplicables.

---

### 8.37. Gestionar consecuencias económicas de AlumnoActaTraslado

Cuando un traslado produzca consecuencias económicas deberán generarse los nuevos hechos necesarios.

Podrán existir:

* nuevas obligaciones;
* diferencias;
* devoluciones;
* compensaciones;
* ajustes;
* nuevos ApuntesContables;
* u otras consecuencias.

No deberá eliminarse ni modificarse la información económica del `AlumnoActa` de origen.

---

### 8.38. Gestionar consecuencias económicas de cambio de titulación

Cuando un cambio de titulación modifique las condiciones económicas deberán generarse los nuevos hechos correspondientes.

Los hechos económicos anteriores deberán conservarse.

La diferencia podrá producir:

* nueva obligación;
* devolución;
* compensación;
* ajuste;
* u otra consecuencia.

---

### 8.39. Gestionar consecuencias económicas de recursos

Cuando la utilización o mantenimiento de recursos produzca consecuencias económicas deberá identificarse:

* hecho funcional;
* Recurso;
* importe;
* Fecha;
* movimiento económico;
* y causantes.

Cuando exista un movimiento interno deberá representarse mediante ApunteContable.

---

### 8.40. Gestionar consecuencias económicas de Desplazamiento

Cuando un Desplazamiento produzca:

* gasto;
* estancia;
* utilización de Vehiculo;
* utilización de Remolque;
* utilización de Buque;
* u otro hecho económico,

deberá poder conservarse dicha consecuencia.

El Desplazamiento podrá actuar como ApunteCausante cuando corresponda.

---

### 8.41. Gestionar una retribución

Cuando una participación de Instructor origine una retribución deberá identificarse la participación concreta que la justifica.

Podrá corresponder a:

* ActaInstructor;
* AlumnoActaInstructor;
* ActaPracticaInstructor;
* u otra participación válida.

La relación general entre Instructor y Empresa no deberá generar por sí sola una retribución.

---

### 8.42. Generar el movimiento interno de una retribución cuando corresponda

Cuando la retribución forme parte del circuito económico interno deberá poder generarse el ApunteContable correspondiente.

La participación funcional deberá poder actuar como causante.

La retribución y la participación deberán mantenerse diferenciadas.

---

### 8.43. Conservar las Fechas funcionales económicas

Todos los hechos temporales que necesiten significado funcional deberán representarse mediante `Fecha`.

Podrán existir, entre otros:

* generación de obligación;
* vencimiento;
* Pago;
* aplicación;
* ApunteContable;
* devolución;
* ajuste;
* compensación;
* retribución;
* validación;
* u otros.

Las marcas temporales técnicas no deberán sustituir Fechas funcionales.

---

### 8.44. Conservar la documentación económica cuando corresponda

Cuando un hecho económico disponga de:

* justificante;
* factura;
* comprobante;
* Documento oficial;
* referencia;
* u otra evidencia,

deberá poder conservarse su relación con el hecho económico.

Documento no deberá sustituir Pago, ObligacionEconomica ni ApunteContable.

---

### 8.45. Conservar el contexto normativo cuando corresponda

Cuando una obligación o tasa dependa de Normativa deberá conservarse contexto suficiente para interpretar:

* disposición aplicable;
* importe;
* destinatario;
* Fecha;
* vigencia;
* y demás condiciones relevantes.

Los cambios posteriores de Normativa no deberán modificar automáticamente hechos económicos históricos.

---

### 8.46. Conservar el contexto de Configuracion cuando corresponda

Cuando Configuracion haya influido materialmente en una condición económica deberá conservarse contexto suficiente para reconstruir qué valor resultaba aplicable.

Los cambios posteriores no deberán reinterpretar automáticamente los hechos económicos ya producidos.

---

### 8.47. Identificar necesidades de comunicación

Cuando un hecho económico necesite ser comunicado deberá identificarse la necesidad correspondiente.

Podrán requerir comunicación:

* creación de obligación;
* vencimiento;
* Pago;
* Pago parcial;
* situación pendiente;
* devolución;
* ajuste;
* compensación;
* u otros hechos.

La comunicación completa deberá permanecer en `PRC-014`.

---

### 8.48. Proporcionar información a procesos asociados

Cuando otro proceso necesite conocer una condición económica, `PRC-015` deberá proporcionar información suficiente.

Podrá indicar:

* existencia de obligación;
* situación económica;
* Pago existente;
* satisfacción total;
* satisfacción parcial;
* Pago externo;
* devolución;
* ajuste;
* compensación;
* u otro Resultado.

El proceso asociado deberá aplicar la consecuencia funcional propia de su ámbito.

---

### 8.49. Conservar el histórico económico

El proceso deberá conservar suficiente información para reconstruir:

* origen de cada obligación;
* evolución de las obligaciones;
* Pagos;
* aplicaciones mediante PagoObligacion;
* importes aplicados;
* Pagos parciales;
* movimientos contables internos;
* causantes;
* ajustes;
* devoluciones;
* compensaciones;
* Pagos externos;
* retribuciones;
* Fechas;
* y situación económica derivada.

Las correcciones posteriores no deberán sobrescribir automáticamente los hechos anteriores.

---

### 8.50. Registrar Auditoria cuando corresponda

Las actuaciones relevantes podrán registrarse mediante Auditoria.

Podrán resultar auditables:

* creación de obligación;
* registro de Pago;
* validación;
* aplicación;
* ajuste;
* devolución;
* compensación;
* creación de ApunteContable;
* u otras operaciones.

Sin embargo:

**Auditoria no deberá sustituir el histórico económico funcional.**

---

### 8.51. Recalcular sin reescribir el histórico

Cuando cambie la situación económica como consecuencia de nuevos hechos, el sistema deberá poder recalcular el Resultado actual.

Dicho recálculo no deberá modificar:

* Pagos anteriores;
* aplicaciones anteriores;
* ApuntesContables históricos;
* ajustes;
* devoluciones;
* compensaciones;
* ni demás hechos ya producidos.

La nueva situación deberá coexistir con el recorrido histórico que la explica.

---

### 8.52. Principio de ejecución

Las actividades de `PRC-015` deberán interpretarse conforme al siguiente principio:

**gestionar economía significa identificar una consecuencia económica, conservar la obligación cuando exista, registrar los Pagos, relacionarlos mediante PagoObligacion, generar únicamente los movimientos contables internos que correspondan y conservar mediante nuevos hechos cualquier ajuste posterior sin reescribir el histórico.**

Por tanto:

* hecho funcional no equivale automáticamente a hecho económico;
* ObligacionEconomica no equivale a Pago;
* Pago no equivale a satisfacción completa;
* Pago no equivale necesariamente a ApunteContable;
* PagoObligacion materializa la aplicación del Pago;
* Estado económico debe derivarse de los hechos;
* varios causantes no deben duplicar ApunteContable;
* Pago externo no debe generar movimiento interno artificial;
* ajuste no debe modificar retroactivamente el hecho anterior;
* retribución debe relacionarse con la participación que la justifica;
* situación económica no equivale a situación académica;
* y Auditoria no sustituye el histórico económico funcional.

---

### 8.53. Determinar la aplicabilidad del circuito económico interno

Cuando la consecuencia económica pueda pertenecer al circuito económico interno del Sistema, deberá determinarse si dicha funcionalidad se encuentra habilitada para la Empresa correspondiente.

La determinación deberá considerar:

* la Empresa afectada;
* su Configuracion efectiva;
* la habilitación funcional aplicable;
* la Normativa;
* el Titulo;
* el Acta;
* el hecho funcional originador;
* y las demás condiciones que correspondan.

Si la gestión económica interna se encuentra habilitada, el proceso continuará por el recorrido económico interno aplicable.

Si se encuentra deshabilitada, deberá determinarse si existe algún hecho económico externo que continúe siendo relevante.

En particular, podrán seguir siendo relevantes:

* una tasa oficial;
* un Pago realizado ante una administración u organismo externo;
* un Documento justificativo;
* una evidencia de Pago;
* o cualquier requisito económico externo cuya acreditación continúe siendo exigible.

La ausencia de gestión económica interna no deberá provocar la creación artificial de ObligacionEconomica, PagoObligacion o ApunteContable cuando dichos conceptos no correspondan al recorrido real.

---

## 9. Decisiones y condiciones

### 9.1. Determinar si un hecho funcional produce una consecuencia económica

Antes de generar cualquier hecho económico deberá determinarse si el hecho funcional produce realmente una consecuencia económica.

La existencia de:

* AlumnoActa;
* Acta;
* AlumnoActaTraslado;
* cambio de titulación;
* Instructor;
* Recurso;
* Desplazamiento;
* Documento;
* u otro elemento

no deberá implicar automáticamente:

* ObligacionEconomica;
* Pago;
* ApunteContable;
* ajuste;
* devolución;
* compensación;
* ni retribución.

La consecuencia económica deberá derivarse de las reglas aplicables.

---

### 9.2. Determinar si existe una ObligacionEconomica

Cuando un hecho tenga consecuencia económica deberá determinarse si dicha consecuencia constituye una ObligacionEconomica.

La decisión deberá considerar, cuando corresponda:

* origen funcional;
* obligado;
* concepto;
* importe;
* Fecha;
* Normativa;
* Configuracion;
* destinatario económico;
* y demás condiciones.

La obligación podrá existir aunque todavía no exista Pago.

---

### 9.3. Determinar si una condición corresponde a precio del curso o tasa oficial

Cuando una condición económica esté relacionada con la participación en un Acta deberá determinarse si corresponde a:

* precio del curso;
* tasa oficial;
* o ambos como conceptos independientes.

El precio del curso deberá mantenerse diferenciado de la tasa oficial.

Una tasa oficial no deberá considerarse automáticamente ingreso de Empresa o Centro cuando corresponda a una administración u organismo externo.

---

### 9.4. Determinar el obligado

Deberá determinarse quién o qué soporta la ObligacionEconomica.

El obligado podrá coincidir o no con:

* Alumno;
* Persona;
* pagador efectivo;
* Empresa;
* Centro;
* u otro participante.

La condición de obligado no deberá determinar automáticamente quién realizará el Pago.

---

### 9.5. Determinar el destinatario económico

Deberá determinarse quién debe recibir el importe correspondiente cuando esta información forme parte del hecho económico.

Podrá corresponder a:

* Empresa;
* Centro;
* Instructor;
* administración;
* organismo;
* tercero;
* u otro destinatario admitido.

Una tasa destinada a un organismo externo no deberá reinterpretarse como ingreso interno.

---

### 9.6. Determinar el importe aplicable

Cuando el hecho económico disponga de importe deberá determinarse conforme a:

* reglas funcionales;
* Normativa;
* Configuracion permitida;
* precio;
* tasa;
* participación;
* o demás condiciones aplicables.

No deberá generarse un importe por aproximación o inferencia cuando el dominio no permita determinarlo.

---

### 9.7. Determinar si un Pago existe realmente

Deberá distinguirse entre:

* intención de Pago;
* solicitud de Pago;
* Pago informado;
* Pago acreditado;
* y Pago efectivamente conservado como hecho.

La mera existencia de:

* referencia;
* Documento;
* justificante;
* o información declarada

no deberá sustituir la determinación funcional del Pago cuando resulte necesaria validación adicional.

---

### 9.8. Determinar si el Pago necesita acreditación

Cuando el Pago dependa de evidencia deberá decidirse si:

* existe evidencia suficiente;
* necesita Documento;
* requiere validación;
* o debe permanecer pendiente.

La acreditación deberá coordinarse con `PRC-013`.

`PRC-015` no deberá duplicar el recorrido funcional de acreditación.

---

### 9.9. Determinar el pagador efectivo

Cuando resulte necesario deberá identificarse quién realizó realmente el Pago.

La documentación conceptual permite conservar de forma diferenciada:

* obligado;
* pagador efectivo;
* destinatario;
* referencia;
* justificante;
* y demás contexto.

Por tanto:

**obligado**

no equivale necesariamente a

**pagador efectivo**.

---

### 9.10. Determinar a qué ObligacionEconomica se aplica un Pago

Todo Pago que satisfaga una obligación deberá relacionarse con una o varias ObligacionEconomica mediante `PagoObligacion`.

La aplicación deberá indicar, cuando corresponda:

* Pago;
* obligación;
* importe aplicado;
* Fecha;
* Estado;
* y observaciones.

Cada `PagoObligacion` deberá relacionar exactamente un Pago con exactamente una ObligacionEconomica.

---

### 9.11. Determinar si un Pago se aplica a varias obligaciones

Cuando un Pago pueda aplicarse a varias ObligacionEconomica deberá determinarse la distribución correspondiente.

Deberá crearse una `PagoObligacion` independiente por cada aplicación.

No deberá confundirse:

**un único Pago aplicado a varias obligaciones**

con

**varios Pagos**.

---

### 9.12. Determinar si una obligación recibe varios Pagos

Una ObligacionEconomica podrá satisfacerse mediante varios Pagos.

Cada aplicación deberá mantenerse individualizada mediante PagoObligacion.

La existencia de varias aplicaciones deberá permitir reconstruir:

* Pagos utilizados;
* importes aplicados;
* Fechas;
* y evolución de la obligación.

---

### 9.13. Determinar el importe aplicado

Cuando la aplicación no sea necesariamente por la totalidad del Pago deberá determinarse qué importe corresponde a cada PagoObligacion.

La suma de los importes aplicados deberá respetar las reglas económicas correspondientes.

No deberá asignarse automáticamente la totalidad del Pago a una única obligación cuando existan varias aplicaciones válidas.

---

### 9.14. Determinar si una ObligacionEconomica está completamente satisfecha

La satisfacción completa deberá derivarse del conjunto de hechos económicos aplicables.

Deberán considerarse, cuando corresponda:

* PagoObligacion;
* importes aplicados;
* Pagos parciales;
* devoluciones;
* compensaciones;
* ajustes;
* y demás hechos relevantes.

La mera existencia de un Pago no deberá implicar satisfacción completa.

---

### 9.15. Determinar si la satisfacción es parcial

Cuando el conjunto de aplicaciones no cubra completamente la ObligacionEconomica deberá conservarse la situación parcial.

No deberá considerarse satisfecha únicamente porque exista al menos un Pago.

---

### 9.16. Determinar si existe exceso de aplicación

Cuando la suma de importes aplicados supere lo permitido por la obligación deberá impedirse una interpretación económica inconsistente.

La documentación establece que la suma de importes aplicados debe respetar las reglas económicas correspondientes.

El tratamiento concreto del exceso deberá depender de las reglas aplicables.

`PRC-015` no deberá inventar automáticamente:

* devolución;
* saldo a favor;
* compensación;
* ni nueva obligación

si no existe una regla que lo determine.

---

### 9.17. Determinar la situación económica

La situación económica deberá derivarse del conjunto de hechos aplicables.

No deberá establecerse exclusivamente a partir de:

* último Pago;
* existencia de Pago;
* existencia de ApunteContable;
* o Estado almacenado.

La situación económica deberá reflejar la interpretación actual sin sustituir el histórico.

---

### 9.18. Determinar si el Pago pertenece al circuito económico interno

Deberá decidirse si el Pago afecta al ámbito económico interno del Sistema.

Esta decisión podrá depender de:

* destinatario;
* origen;
* naturaleza;
* Empresa;
* Centro;
* organismo;
* tercero;
* y demás contexto.

Un Pago podrá existir sin producir movimiento contable interno.

---

### 9.19. Determinar si el Pago es externo

Un Pago deberá considerarse externo cuando se produzca completamente fuera del Sistema y no afecte al circuito económico interno.

Podrá ocurrir, entre otros casos, cuando una tasa oficial sea pagada directamente al organismo competente.

Cuando una tasa, Pago externo u otro hecho económico deba acreditarse mediante Documento o evidencia, `PRC-015` deberá conservar únicamente la responsabilidad económica que le corresponda.

La obtención, comprobación y acreditación de la evidencia corresponderá a `PRC-013`.

La deshabilitación de la gestión económica interna no deberá impedir esta acreditación cuando el requisito continúe siendo exigible.

En estos casos podrá conservarse:

* Pago;
* referencia;
* Documento;
* justificante;
* o evidencia

sin generar artificialmente ApunteContable.

---

### 9.20. Determinar si debe generarse ApunteContable

Deberá generarse ApunteContable únicamente cuando el hecho económico requiera registro dentro del ámbito contable interno.

La existencia de:

* Pago;
* ObligacionEconomica;
* tasa;
* Documento;
* o hecho funcional

no deberá implicar automáticamente ApunteContable.

`RN-ECO-001` establece expresamente esta separación.

---

### 9.21. Determinar la naturaleza del ApunteContable

Cuando proceda un ApunteContable deberá determinarse qué movimiento representa.

Podrá corresponder a:

* cargo;
* ingreso;
* cobro;
* pago;
* gasto;
* devolución;
* ajuste;
* compensación;
* anticipo;
* liquidación;
* retribución;
* mantenimiento;
* Desplazamiento;
* estancia;
* utilización de recursos;
* u otro hecho interno.

---

### 9.22. Determinar los ApunteCausante

Todo ApunteContable deberá disponer de al menos un ApunteCausante.

Deberán identificarse los elementos o participaciones que expliquen:

* origen;
* finalidad;
* o contexto económico.

Un mismo ApunteContable podrá disponer de varios ApunteCausante.

---

### 9.22.1. Determinar la función y el motivo de cada ApunteCausante

Para cada ApunteCausante deberá determinarse la función que desempeña respecto del ApunteContable y clasificarla mediante `Tipo`. La función podrá expresar, entre otras posibilidades abiertas, causante principal, secundario, imputación, recurso o contexto organizativo.

Cuando resulte funcionalmente necesario deberá poder determinarse además un motivo, igualmente clasificado mediante `Tipo`. La función y el motivo representan dimensiones diferentes.

La existencia de una ruta indirecta entre el ApunteContable y un elemento del dominio no impedirá conservarlo directamente como ApunteCausante cuando resulte necesario para trazabilidad, imputación, consulta, agregación o análisis económico.

### 9.23. Determinar el causante principal

Cuando existan varios ApunteCausante deberá identificarse exactamente uno como principal.

Los restantes podrán mantenerse como:

* secundarios;
* relacionados;
* o equivalentes según el modelo.

La existencia de varios causantes no deberá provocar duplicación artificial del ApunteContable.

---

### 9.24. Determinar si varios contextos corresponden al mismo hecho económico

Cuando un movimiento esté relacionado con varios elementos deberá decidirse si todos explican el mismo hecho económico.

En ese caso:

* deberá mantenerse un único ApunteContable;
* y deberán utilizarse varios ApunteCausante cuando corresponda.

No deberán generarse movimientos duplicados únicamente por multiplicidad de contexto.

---

### 9.25. Determinar si procede un ajuste

Cuando una situación económica anterior necesite corrección deberá decidirse si corresponde generar un ajuste.

El ajuste deberá representar un nuevo hecho económico.

No deberá modificar retroactivamente el hecho anterior cuando sea necesario conservar la trazabilidad.

---

### 9.26. Determinar si procede una devolución

Cuando corresponda devolver total o parcialmente un importe deberá generarse una devolución como nuevo hecho.

La decisión deberá considerar:

* Pago anterior;
* obligación;
* importe;
* causa;
* Fecha;
* y demás contexto.

La devolución no deberá eliminar el Pago original.

---

### 9.27. Determinar si procede una compensación

Cuando las reglas permitan aplicar un importe o diferencia a otra situación económica deberá decidirse si corresponde una compensación.

La compensación deberá conservar:

* origen;
* importe;
* destino;
* Fecha;
* y contexto.

No deberá modificar retroactivamente los hechos compensados.

---

### 9.28. Determinar el efecto económico de AlumnoActaTraslado

Cuando un traslado produzca consecuencias económicas deberá decidirse qué nuevos hechos son necesarios.

Podrán existir:

* nuevas obligaciones;
* diferencias;
* ajustes;
* devoluciones;
* compensaciones;
* Pagos;
* o ApuntesContables.

La información económica del AlumnoActa de origen deberá conservarse.

---

### 9.29. Determinar el efecto económico de un cambio de titulación

Cuando cambie la titulación deberá determinarse si cambian las obligaciones aplicables.

Las diferencias deberán representarse mediante nuevos hechos económicos cuando corresponda.

No deberán modificarse retroactivamente los hechos anteriores.

---

### 9.30. Determinar si recursos o logística generan consecuencia económica

La utilización, mantenimiento o Desplazamiento de recursos podrá producir consecuencias económicas.

Deberá determinarse si realmente existe un hecho económico y qué elementos lo causan.

La existencia del Recurso o del Desplazamiento no deberá generar automáticamente gasto o ApunteContable.

---

### 9.31. Determinar si una participación genera retribución

Cuando Instructor participe en una actividad deberá decidirse si dicha participación produce retribución.

La mera relación general entre Instructor y Empresa no deberá generar automáticamente derecho económico.

La retribución deberá vincularse a la participación o trabajo concreto que la justifica.

---

### 9.32. Determinar si la retribución genera ApunteContable

Cuando la retribución forme parte del circuito económico interno deberá determinarse si corresponde ApunteContable.

La participación podrá actuar como ApunteCausante.

La retribución y la participación deberán mantenerse diferenciadas.

---

### 9.33. Determinar las Fechas económicas aplicables

Cada hecho económico deberá conservar las Fechas funcionales necesarias.

Podrán corresponder a:

* generación;
* vencimiento;
* Pago;
* aplicación;
* ApunteContable;
* ajuste;
* devolución;
* compensación;
* validación;
* retribución;
* u otros hechos.

Las Fechas deberán clasificarse mediante `Tipo`.

---

### 9.34. Determinar si un Documento es necesario

Cuando un hecho económico necesite soporte documental deberá determinarse si corresponde conservar:

* justificante;
* factura;
* referencia;
* Documento oficial;
* evidencia;
* u otro soporte.

Documento no deberá sustituir al hecho económico.

---

### 9.35. Determinar si debe conservarse contexto normativo

Cuando Normativa determine:

* tasa;
* importe;
* obligación;
* destinatario;
* Fecha;
* vigencia;
* o cualquier otra condición,

deberá conservarse contexto suficiente para interpretar el hecho económico cuando resulte históricamente relevante.

---

### 9.36. Determinar si debe conservarse Configuracion efectiva

Cuando Configuracion haya influido materialmente en una condición económica deberá determinarse si es necesario conservar:

* referencia;
* valor utilizado;
* o contexto equivalente.

Los cambios posteriores de Configuracion no deberán reescribir el hecho histórico.

---

### 9.37. Determinar si procede comunicación

Cuando un hecho económico necesite ser comunicado deberá identificarse la necesidad.

Podrá tratarse de:

* nueva obligación;
* vencimiento;
* Pago;
* Pago parcial;
* deuda pendiente;
* devolución;
* compensación;
* ajuste;
* u otro hecho.

La comunicación completa deberá permanecer en `PRC-014`.

---

### 9.38. Determinar el efecto sobre un proceso asociado

Cuando otro proceso utilice información económica deberá proporcionársele el Resultado necesario.

Podrá necesitar conocer:

* obligación existente;
* obligación satisfecha;
* obligación parcialmente satisfecha;
* Pago;
* Pago externo;
* deuda;
* devolución;
* compensación;
* u otra situación.

El proceso asociado deberá aplicar la consecuencia funcional de su ámbito.

---

### 9.39. Determinar el nivel de trazabilidad necesario

La trazabilidad deberá permitir reconstruir, cuando corresponda:

* hecho originador;
* obligación;
* Pago;
* aplicaciones;
* importes;
* Pagos parciales;
* destinatarios económicos;
* ApuntesContables;
* causantes;
* ajustes;
* devoluciones;
* compensaciones;
* retribuciones;
* Fechas;
* Normativa;
* Configuracion;
* y situación económica derivada.

No deberá depender exclusivamente de Auditoria.

---

### 9.40. Principio de decisión

Las decisiones de `PRC-015` deberán interpretarse conforme al siguiente principio:

**cada hecho económico deberá determinarse a partir de su contexto real, manteniendo diferenciados obligación, Pago, aplicación, movimiento interno, ajuste y situación derivada, y evitando crear o modificar hechos económicos por inferencias automáticas no respaldadas por las reglas aplicables.**

Por tanto:

* hecho funcional no implica automáticamente obligación;
* obligación no implica Pago;
* Pago no implica satisfacción completa;
* Pago no implica ApunteContable;
* Pago externo no implica movimiento interno;
* varios causantes no implican varios movimientos;
* participación no implica retribución;
* ajuste no debe modificar retroactivamente el histórico;
* y situación económica no equivale a situación académica.

---

### 9.41. Determinar si la consecuencia pertenece a una funcionalidad económica habilitada

La existencia de una consecuencia económica no deberá implicar automáticamente que deba gestionarse mediante el circuito económico interno del Sistema.

Cuando el ámbito correspondiente sea configurable deberá comprobarse su habilitación funcional para la Empresa.

Deberán distinguirse:

**Consecuencia económica interna**

→ pertenece a una funcionalidad económica habilitada y deberá gestionarse mediante los conceptos económicos internos que correspondan.

**Hecho económico externo funcionalmente relevante**

→ deberá conservarse o acreditarse cuando resulte necesario, sin generar artificialmente un circuito económico interno.

**Hecho económico no gestionado por el Sistema**

→ no deberá originar registros económicos internos cuando ninguna regla exija conservarlo o acreditarlo.

La Configuracion no deberá permitir ignorar:

* requisitos normativos;
* tasas oficiales exigibles;
* evidencias obligatorias;
* hechos históricos ya producidos;
* ni cualquier otra obligación no configurable.

---

## 10. Excepciones

### 10.1. Hecho funcional sin consecuencia económica

Cuando un hecho funcional no produzca consecuencia económica no deberá generarse artificialmente:

* ObligacionEconomica;
* Pago;
* ApunteContable;
* retribución;
* ni otro hecho económico.

La ausencia de consecuencia económica no constituye error.

---

### 10.2. ObligacionEconomica sin importe determinado

Cuando exista una obligación pero todavía no pueda determinarse su importe deberá conservarse únicamente si el dominio permite representar válidamente dicha situación.

No deberá inventarse un importe.

La obligación podrá permanecer pendiente de determinación cuando corresponda.

---

### 10.3. ObligacionEconomica sin Pago

Una obligación podrá existir sin que todavía se haya producido Pago.

No deberá considerarse automáticamente:

* incumplida definitivamente;
* cancelada;
* ni satisfecha.

La situación deberá derivarse de las reglas y Fechas aplicables.

---

### 10.4. Pago sin obligación identificada

Cuando exista un Pago pero todavía no pueda determinarse a qué obligación corresponde no deberá crearse una PagoObligacion ficticia.

Deberá mantenerse el Pago con la información conocida y resolver posteriormente su aplicación cuando las reglas lo permitan.

---

### 10.5. Pago asociado a varias obligaciones

Cuando un Pago corresponda a varias ObligacionEconomica deberá distribuirse mediante varias PagoObligacion.

No deberá duplicarse el Pago.

---

### 10.6. Obligación satisfecha mediante varios Pagos

Cuando una ObligacionEconomica reciba varios Pagos deberá conservarse cada Pago y cada PagoObligacion.

No deberán fusionarse artificialmente en un único Pago histórico.

---

### 10.7. Pago parcial

Cuando un Pago cubra únicamente parte de la obligación no deberá considerarse satisfacción completa.

La situación económica deberá reflejar la parte pendiente.

---

### 10.8. Sobreaplicación de Pago

Cuando la suma de importes aplicados resulte incompatible con las reglas económicas deberá impedirse la consolidación de una situación incorrecta.

No deberá asumirse automáticamente que el exceso representa:

* saldo a favor;
* devolución;
* compensación;
* o nueva obligación.

El tratamiento deberá proceder de reglas específicas.

---

### 10.9. Pago inferior al importe previsto

Cuando el Pago sea inferior al importe necesario y se admitan Pagos parciales deberá conservarse como aplicación parcial.

Cuando no se admitan Pagos parciales deberá aplicarse la regla específica correspondiente.

`PRC-015` no deberá inventar el tratamiento.

---

### 10.10. Pago superior al importe previsto

Cuando un Pago supere el importe de una obligación deberá determinarse cómo puede aplicarse conforme a las reglas económicas.

Podrá resultar necesario:

* distribuirlo entre varias obligaciones;
* generar devolución;
* compensación;
* u otro tratamiento.

No deberá elegirse automáticamente ninguna opción sin regla aplicable.

---

### 10.11. Pago informado pero no validado

Cuando exista información de Pago pero su validez todavía no esté acreditada deberá mantenerse diferenciada:

* existencia de información;
* validación;
* y utilización económica.

Cuando resulte necesario deberá coordinarse con `PRC-013`.

---

### 10.12. Justificante sin Pago determinado

La existencia de Documento, referencia o justificante no deberá crear automáticamente un Pago.

Deberá determinarse el hecho funcional correspondiente.

---

### 10.13. Pago externo

Cuando el Pago se produzca completamente fuera del Sistema deberá poder conservarse sin ApunteContable si no afecta al circuito económico interno.

No deberá generarse movimiento interno artificial para mantener simetría técnica con otros Pagos.

---

### 10.14. Tasa oficial pagada directamente al organismo

Cuando una tasa oficial sea pagada directamente por el Alumno al organismo competente:

* podrá conservarse el Pago o su acreditación;
* no deberá considerarse automáticamente ingreso de Empresa o Centro;
* y no deberá generar por sí sola ApunteContable interno.

---

### 10.15. Pago interno sin ApunteContable todavía generado

Cuando un Pago afecte al circuito interno pero falte el movimiento contable correspondiente deberá mantenerse diferenciada la existencia del Pago de la falta de registro interno.

No deberá considerarse inexistente el Pago únicamente porque falte ApunteContable.

---

### 10.16. ApunteContable sin Pago

Un ApunteContable podrá corresponder a hechos económicos que no constituyan Pago.

Podrá representar, por ejemplo:

* cargo;
* gasto;
* ajuste;
* compensación;
* retribución;
* mantenimiento;
* u otro movimiento interno.

Por tanto:

**ApunteContable**

no implica necesariamente

**Pago**.

---

### 10.17. ApunteContable sin causante

Todo ApunteContable deberá disponer de al menos un ApunteCausante.

No deberá considerarse completo un movimiento interno sin contexto funcional suficiente para explicar su origen o finalidad.

---

### 10.18. Varios causantes sin principal

Cuando un ApunteContable disponga de varios ApunteCausante deberá existir exactamente uno identificado como principal.

La ausencia de principal deberá considerarse una situación incompleta del contexto económico.

---

### 10.19. Varios causantes que representan el mismo hecho

Cuando varios elementos expliquen un mismo movimiento deberán conservarse como causantes del mismo ApunteContable.

No deberán generarse movimientos duplicados.

---

### 10.20. Causantes realmente independientes

Cuando dos contextos representen hechos económicos distintos no deberán fusionarse artificialmente en un único ApunteContable.

La decisión deberá depender del significado funcional del movimiento.

---

### 10.21. Ajuste de un hecho histórico

Cuando se detecte que una situación anterior necesita corrección deberá generarse un nuevo hecho económico.

No deberá modificarse retroactivamente:

* ApunteContable;
* Pago;
* ObligacionEconomica;
* u otro hecho

cuando su conservación sea necesaria para representar correctamente lo ocurrido.

---

### 10.22. Devolución posterior

Cuando exista devolución deberán mantenerse tanto:

* Pago original;
* como devolución posterior.

La devolución no deberá convertir el Pago original en inexistente.

---

### 10.23. Compensación posterior

Cuando exista compensación deberán conservarse:

* hechos originales;
* compensación;
* importe;
* Fecha;
* y relación correspondiente.

La compensación no deberá reescribir el origen.

---

### 10.24. Error económico corregido

Cuando un dato económico erróneo necesite corrección deberá determinarse si:

* puede corregirse como dato no consolidado;
* o requiere un nuevo hecho económico por existir ya relevancia histórica.

No deberá eliminarse trazabilidad funcional necesaria.

---

### 10.25. Traslado sin efecto económico

Cuando `AlumnoActaTraslado` no produzca consecuencias económicas no deberá generarse:

* devolución;
* compensación;
* ajuste;
* nueva obligación;
* ni ApunteContable

únicamente por existir el traslado.

---

### 10.26. Traslado con efecto económico

Cuando exista consecuencia económica deberán crearse los nuevos hechos necesarios conservando la información económica del AlumnoActa de origen.

---

### 10.27. Cambio de titulación sin diferencia económica

Cuando un cambio de titulación no modifique las condiciones económicas no deberá generar artificialmente ajustes u obligaciones.

---

### 10.28. Cambio de titulación con diferencia económica

Cuando el cambio produzca diferencias deberán representarse mediante nuevos hechos económicos.

No deberán modificarse retroactivamente las obligaciones o Pagos anteriores.

---

### 10.29. Recurso utilizado sin coste

La utilización de un Recurso no deberá generar automáticamente gasto ni ApunteContable.

La consecuencia deberá existir realmente conforme a las reglas aplicables.

---

### 10.30. Varios recursos relacionados con un único gasto

Cuando varios recursos formen parte del contexto de un mismo gasto deberá evitarse generar movimientos duplicados.

Podrán utilizarse varios ApunteCausante cuando corresponda.

---

### 10.31. Desplazamiento sin consecuencia económica

Un Desplazamiento podrá existir sin producir necesariamente un hecho económico gestionado por `PRC-015`.

No deberá generarse gasto artificialmente.

---

### 10.32. Desplazamiento con varios contextos económicos

Cuando un único gasto de Desplazamiento esté relacionado con:

* Vehiculo;
* Remolque;
* Buque;
* Acta;
* Practica;
* u otros elementos,

deberá determinarse si representan causantes del mismo movimiento.

La multiplicidad de contexto no deberá provocar duplicación.

---

### 10.33. Instructor sin retribución

La existencia de Instructor o su participación en el dominio no deberá implicar automáticamente retribución.

La consecuencia económica deberá estar vinculada al trabajo o participación concreta que la justifica.

---

### 10.34. Retribución sin participación identificada

Cuando no pueda identificarse qué participación concreta justifica una retribución no deberá atribuirse arbitrariamente a una relación general de Instructor.

Deberá conservarse únicamente cuando exista contexto funcional suficiente.

---

### 10.35. Retribución externa al circuito interno

Si una retribución se produce fuera del ámbito económico interno gestionado por el Sistema deberá determinarse si corresponde conservar únicamente el hecho o evidencia correspondiente.

No deberá generarse artificialmente ApunteContable interno.

---

### 10.36. Situación económica distinta de situación académica

Una deuda, Pago parcial, devolución, exceso o cualquier otra situación económica no deberá modificar automáticamente la situación académica.

La separación entre ambas dimensiones está expresamente establecida por `RN-ECO-007`.

---

### 10.37. Situación académica modificada

Cuando cambie la situación académica no deberá suponerse automáticamente que deba cambiar la situación económica.

Solo deberá producirse consecuencia económica cuando una regla funcional específica así lo determine.

---

### 10.38. Estado económico incorrecto frente a hechos conservados

Cuando el Estado económico resumido resulte inconsistente con:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ajustes;
* devoluciones;
* compensaciones;
* u otros hechos,

deberá prevalecer la reconstrucción funcional a partir de los hechos económicos.

El Estado no deberá utilizarse para reescribir el histórico.

---

### 10.39. Configuracion modificada posteriormente

Los cambios posteriores de Configuracion podrán afectar a hechos económicos futuros.

No deberán modificar automáticamente:

* importes históricos;
* obligaciones anteriores;
* Pagos;
* ApuntesContables;
* ni demás hechos ya producidos.

---

### 10.40. Cambio normativo posterior

Cuando cambie Normativa deberá aplicarse su contexto temporal correspondiente.

No deberá reinterpretarse automáticamente un hecho económico histórico conforme a una disposición posterior.

---

### 10.41. Documento eliminado o sustituido

Cuando un Documento económico sea sustituido o deje de estar disponible, el hecho económico al que servía de evidencia no deberá desaparecer automáticamente.

Cuando resulte necesario deberá mantenerse suficiente trazabilidad para interpretar qué evidencia justificó originalmente el hecho.

---

### 10.42. Comunicación fallida

Cuando `PRC-014` no consiga comunicar:

* deuda;
* Pago;
* vencimiento;
* devolución;
* u otro hecho económico,

el fallo de comunicación no deberá modificar automáticamente:

* obligación;
* Pago;
* situación económica;
* ni movimiento contable.

Comunicación y hecho económico deberán mantenerse diferenciados.

---

### 10.43. Usuario no autorizado

Cuando un Usuario carezca de autorización para realizar una operación económica protegida no deberá permitirse dicha actuación.

La falta de autorización técnica deberá mantenerse diferenciada del significado económico de los hechos ya existentes.

---

### 10.44. Auditoria incompleta

Cuando Auditoria no permita reconstruir:

* obligación;
* Pago;
* aplicación;
* importe;
* ApunteContable;
* causantes;
* ajuste;
* devolución;
* compensación;
* o retribución,

no deberá considerarse suficiente como histórico económico.

---

### 10.45. Eliminación lógica

La eliminación lógica de un elemento económico no deberá destruir la información necesaria para interpretar hechos históricos consolidados.

Deberá conservarse la trazabilidad cuando resulte funcionalmente necesaria.

---

### 10.46. Imposibilidad de determinar una consecuencia económica

Cuando la información disponible no permita determinar válidamente:

* obligación;
* importe;
* aplicación;
* causante;
* o consecuencia,

no deberá inventarse una conclusión.

La situación podrá mantenerse pendiente hasta disponer de contexto suficiente.

---

### 10.47. Principio de tratamiento de excepciones

Las excepciones de `PRC-015` deberán resolverse conforme al siguiente principio:

**una inconsistencia, ausencia de información, corrección o cambio posterior deberá afectar únicamente a los hechos económicos realmente implicados, preservando siempre la identidad y trazabilidad de los hechos históricos que continúen representando correctamente lo ocurrido.**

Por tanto:

* Pago parcial no equivale a satisfacción completa;
* justificante no equivale automáticamente a Pago;
* Pago externo no genera automáticamente ApunteContable;
* ApunteContable no exige necesariamente Pago;
* varios causantes no deben duplicar movimientos;
* ajuste no debe borrar el hecho original;
* devolución no debe eliminar el Pago;
* traslado o cambio de titulación no deben reescribir economía anterior;
* participación no implica retribución;
* situación económica no equivale a situación académica;
* y Auditoria no sustituye el histórico económico funcional.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-ECO-001 — Registrar únicamente los hechos económicos que correspondan al circuito contable interno

`RF-ECO-001` constituye un requisito funcional directo y nuclear de `PRC-015`.

El sistema deberá permitir representar mediante `ApunteContable` aquellos hechos económicos que requieran registro dentro del circuito contable interno del Sistema.

La existencia de:

* un hecho económico;
* una ObligacionEconomica;
* o un Pago

no deberá implicar automáticamente la existencia de ApunteContable cuando la transacción se produzca completamente fuera del circuito económico interno.

La ausencia de ApunteContable no deberá impedir conservar la información funcional necesaria sobre un hecho económico externo.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ECO-002 — Relacionar un ApunteContable con sus ApunteCausante

`RF-ECO-002` constituye un requisito funcional directo y nuclear de `PRC-015`.

Todo ApunteContable deberá disponer de al menos un ApunteCausante que permita explicar:

* origen;
* finalidad;
* o contexto funcional.

Cuando existan varios ApunteCausante:

* exactamente uno deberá poder identificarse como principal;
* los restantes podrán mantenerse como secundarios o relacionados;
* y no deberá duplicarse artificialmente el ApunteContable cuando todos correspondan al mismo hecho económico.

Podrán actuar como causantes, entre otros:

* Acta;
* ActaPractica;
* ActaInstructor;
* AlumnoActaInstructor;
* ActaPracticaInstructor;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Documento;
* u otros conceptos relevantes.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ECO-003 — Diferenciar precio del curso y tasa oficial

`RF-ECO-003` constituye un requisito funcional directo y nuclear de `PRC-015`.

El sistema deberá mantener diferenciados:

* precio establecido para participar en un Acta;
* y tasa oficial exigida por una administración u organismo competente.

Una tasa oficial no deberá considerarse automáticamente ingreso de Empresa o Centro cuando corresponda económicamente a un organismo externo.

La coexistencia de ambos importes dentro del mismo recorrido económico no deberá eliminar su distinta naturaleza.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ECO-004 — Gestionar la aplicación de Pagos a ObligacionEconomica mediante PagoObligacion

`RF-ECO-004` constituye un requisito funcional directo y nuclear de `PRC-015`.

El sistema deberá representar mediante PagoObligacion la aplicación total o parcial de un Pago a una ObligacionEconomica.

Deberá permitir que:

* un Pago se aplique a una o varias ObligacionEconomica;
* una ObligacionEconomica sea satisfecha mediante uno o varios Pagos;
* se conserve el importe aplicado cuando corresponda;
* y los Pagos parciales no se interpreten automáticamente como satisfacción completa.

Pago, ObligacionEconomica y PagoObligacion deberán conservar responsabilidades diferenciadas.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ECO-005 — Determinar el Estado económico a partir de los hechos económicos

`RF-ECO-005` constituye un requisito funcional directo y nuclear de `PRC-015`.

El sistema deberá determinar la situación económica a partir del conjunto de hechos económicos aplicables.

Deberán considerarse, cuando corresponda:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ajustes;
* devoluciones;
* compensaciones;
* y demás hechos económicos.

La situación económica no deberá derivarse únicamente de la existencia de un Pago.

La situación económica de AlumnoActa deberá mantenerse diferenciada de su situación académica final.

Los hechos que justifican el Estado deberán conservarse y no ser sustituidos por el Estado resultante.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ECO-006 — Registrar ajustes económicos conservando sus antecedentes

`RF-ECO-006` constituye un requisito funcional directo y nuclear de `PRC-015`.

El sistema deberá permitir registrar:

* devoluciones;
* compensaciones;
* correcciones;
* y ajustes económicos

sin modificar retroactivamente los ApunteContable y demás hechos económicos históricos cuando resulte necesario conservar la trazabilidad.

Cuando sea necesario deberá poder determinarse qué hechos anteriores resultaron:

* corregidos;
* compensados;
* ajustados;
* o afectados.

La corrección económica deberá producir un nuevo hecho cuando corresponda, no una reescritura del histórico.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ECO-007 — Gestionar las consecuencias económicas de un traslado entre Actas

`RF-ECO-007` constituye un requisito funcional directo condicionado de `PRC-015`.

Cuando AlumnoActaTraslado produzca consecuencias económicas, el sistema deberá permitir determinar y conservar:

* nuevas ObligacionEconomica;
* compensaciones;
* devoluciones;
* diferencias;
* ajustes;
* Pagos;
* ApunteContable;
* y ApunteCausante.

La nueva situación no deberá eliminar ni modificar retroactivamente la información económica correspondiente al AlumnoActa de origen.

No todo traslado deberá producir necesariamente consecuencias económicas.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-ECO-008 — Gestionar las consecuencias económicas de un cambio de titulación

`RF-ECO-008` constituye un requisito funcional directo condicionado de `PRC-015`.

Cuando un cambio de titulación modifique las obligaciones económicas del AlumnoActa o del nuevo contexto formativo deberán determinarse y conservarse las diferencias correspondientes.

Los hechos económicos de la titulación anterior no deberán modificarse retroactivamente.

Cambio académico y consecuencia económica deberán mantenerse como hechos relacionados pero distintos.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-ECO-009 — Conservar un Pago externo sin generar contabilidad interna artificial

`RF-ECO-009` constituye un requisito funcional directo y nuclear de `PRC-015`.

El sistema deberá permitir conservar un Pago realizado completamente fuera del Sistema cuando corresponda a una obligación satisfecha directamente ante:

* administración;
* organismo;
* u otro tercero.

Cuando corresponda deberá poder conservarse:

* Pago;
* referencia;
* Documento acreditativo;
* y demás contexto necesario.

No deberá generarse artificialmente ApunteContable cuando el hecho no afecte al circuito económico interno.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ECO-010 — Relacionar una retribución con la participación que la justifica

`RF-ECO-010` constituye un requisito funcional directo condicionado de `PRC-015`.

La retribución de Instructor deberá poder relacionarse con la participación o trabajo concreto que la justifique.

Podrá corresponder, cuando proceda, a:

* ActaInstructor;
* AlumnoActaInstructor;
* ActaPracticaInstructor.

La existencia general de Instructor o su relación con Empresa no deberá implicar por sí sola derecho a una retribución concreta.

La participación funcional y su consecuencia económica deberán mantenerse diferenciadas.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo y estructural de `PRC-015`.

Los hechos temporales económicos con significado funcional deberán conservarse mediante Fecha.

Podrán existir, entre otros:

* generación de ObligacionEconomica;
* vencimiento;
* Pago;
* aplicación mediante PagoObligacion;
* validación;
* ApunteContable;
* devolución;
* compensación;
* ajuste;
* retribución;
* y demás momentos relevantes.

Cada Fecha deberá:

* relacionarse con el concepto correspondiente;
* disponer de Tipo;
* y conservar la precisión temporal necesaria.

Las marcas temporales técnicas no deberán sustituir Fechas funcionales.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas

`RF-CAL-006` constituye un requisito funcional directo y estructural de `PRC-015`.

Un concepto económico podrá disponer de varias Fechas cuando representen hechos funcionales diferentes.

También podrán conservarse varias Fechas del mismo Tipo cuando correspondan a hechos históricos distintos.

La incorporación de una nueva Fecha no deberá sobrescribir automáticamente otra anterior que continúe representando un hecho válido.

Esta capacidad resultará especialmente relevante para:

* sucesivos Pagos;
* aplicaciones;
* vencimientos;
* ajustes;
* devoluciones;
* compensaciones;
* y demás evoluciones económicas.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y estructural de `PRC-015`.

Los hechos económicos deberán conservar suficiente información funcional para interpretar el histórico aunque posteriormente cambien:

* situación económica;
* Configuracion;
* Normativa;
* Documento;
* relaciones;
* importes derivados;
* u otras condiciones.

Auditoria podrá complementar esta información.

No deberá sustituir:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* ApunteCausante;
* ajustes;
* devoluciones;
* compensaciones;
* ni demás hechos económicos.

**Clasificación:** requisito funcional directo y estructural.

---

### 11.2. Requisitos funcionales directos condicionados de apoyo transversal

#### RF-DOC-001 — Conservar el Documento necesario y su soporte

`RF-DOC-001` constituye un requisito funcional directo condicionado de `PRC-015` cuando un hecho económico necesite soporte documental.

Podrá resultar aplicable, entre otros casos, a:

* Pago externo;
* justificante;
* tasa oficial;
* devolución;
* gasto;
* retribución;
* u otro hecho económico.

La existencia de Documento no deberá sustituir al hecho económico.

Cuando el Documento sea utilizado para acreditar formalmente el hecho deberá coordinarse con `PRC-013`.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-001 — Determinar la Normativa aplicable

`RF-NOR-001` constituye un requisito funcional directo condicionado de `PRC-015` cuando:

* tasa;
* obligación;
* importe;
* destinatario;
* vigencia;
* u otra condición económica

dependa de Normativa.

Deberá determinarse la disposición aplicable conforme a:

* Fecha;
* vigencia;
* ámbito;
* y demás condiciones correspondientes.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-002 — Conservar el contexto normativo histórico

`RF-NOR-002` constituye un requisito funcional directo condicionado de `PRC-015` cuando una condición económica dependa materialmente de Normativa.

Deberá poder reconstruirse qué contexto normativo justificaba:

* obligación;
* tasa;
* importe;
* destinatario;
* o tratamiento económico.

Los cambios normativos posteriores no deberán modificar automáticamente hechos económicos históricos.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CFG-001 — Resolver la configuración efectiva dentro de los límites permitidos

`RF-CFG-001` constituye un requisito funcional directo condicionado de `PRC-015` cuando una condición económica pueda variar mediante Configuracion.

La Configuracion efectiva deberá resolverse conforme al mecanismo general aplicable.

Sus valores únicamente podrán modificar aquellos aspectos cuya variación se encuentre permitida.

Configuracion no deberá:

* reducir;
* eliminar;
* ni convertir en opcional

una obligación mínima impuesta por reglas de negocio o Normativa.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CFG-002 — Conservar el efecto histórico de la Configuracion efectiva

`RF-CFG-002` constituye un requisito funcional directo condicionado de `PRC-015` cuando Configuracion haya influido materialmente en:

* precio;
* importe;
* criterio económico;
* u otra condición.

Los cambios posteriores no deberán impedir interpretar qué valores resultaban aplicables al hecho económico ya producido.

**Clasificación:** requisito funcional directo condicionado.

---

### 11.3. Requisitos funcionales contextuales

#### RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito

`RF-DOC-003` constituye un requisito funcional contextual para `PRC-015`.

Cuando un Pago u otro hecho económico necesite acreditación formal, `PRC-015` deberá aportar su contexto económico y consumir el resultado correspondiente.

La gestión completa de la acreditación deberá permanecer en `PRC-013`.

**Clasificación:** requisito funcional contextual.

---

#### RF-NOT-001 — Relacionar una Notificacion con su origen funcional

`RF-NOT-001` constituye un requisito funcional contextual para `PRC-015`.

Cuando un hecho económico origine una necesidad de comunicación deberá poder conservarse la relación correspondiente.

La gestión completa de Notificacion deberá permanecer en `PRC-014`.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-015`.

Las operaciones económicas protegidas deberán realizarse únicamente por Usuarios autorizados.

La autorización técnica no deberá confundirse con la validez o significado económico del hecho registrado.

**Clasificación:** requisito funcional transversal y contextual.

---

#### RF-CFG-004 — Resolver la disponibilidad de funcionalidades configurables para una Empresa

`RF-CFG-004` deberá aplicarse cuando el ámbito económico correspondiente haya sido definido expresamente como configurable.

Permitirá determinar si la gestión económica interna se encuentra habilitada para la Empresa sin alterar la existencia ni el significado de hechos económicos externos, requisitos obligatorios o información histórica.

**Clasificación:** requisito funcional contextual condicionado.

---

#### RF-AUD-002 — Registrar mediante Auditoria las actuaciones relevantes

`RF-AUD-002` constituye un requisito funcional transversal y contextual para `PRC-015`.

Las actuaciones económicas podrán registrarse mediante Auditoria cuando su relevancia funcional o de seguridad lo requiera.

Auditoria deberá complementar, no sustituir, el histórico económico.

**Clasificación:** requisito funcional transversal y contextual.

---

### 11.4. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-015` aquellos cuyo objeto principal sea:

* crear AlumnoActa;
* realizar un traslado entre Actas;
* gestionar el cambio de titulación;
* realizar una Practica;
* gestionar un Examen;
* planificar actividades;
* asignar recursos;
* gestionar un Desplazamiento;
* acreditar requisitos como proceso completo;
* gestionar comunicaciones;
* gestionar seguridad;
* cerrar Actas;
* ni decidir consecuencias académicas.

Dichos procesos podrán:

* originar consecuencias económicas;
* o consumir información económica.

`PRC-015` deberá conservar únicamente las responsabilidades económicas correspondientes.

---

### 11.5. Síntesis de trazabilidad funcional directa

La revisión inicial de `RF-000` determina como requisitos funcionales directos de `PRC-015`:

| Requisito | Función dentro de `PRC-015` |
| --- | --- |
| `RF-ECO-001` | Registrar únicamente movimientos del circuito contable interno |
| `RF-ECO-002` | Relacionar ApunteContable con sus ApunteCausante |
| `RF-ECO-003` | Diferenciar precio del curso y tasa oficial |
| `RF-ECO-004` | Aplicar Pagos mediante PagoObligacion |
| `RF-ECO-005` | Determinar la situación económica a partir de hechos |
| `RF-ECO-006` | Registrar ajustes conservando antecedentes |
| `RF-ECO-007` | Gestionar efectos económicos de traslados |
| `RF-ECO-008` | Gestionar efectos económicos de cambios de titulación |
| `RF-ECO-009` | Conservar Pagos externos sin contabilidad artificial |
| `RF-ECO-010` | Relacionar retribución y participación |
| `RF-CAL-001` | Representar Fechas económicas funcionales |
| `RF-CAL-006` | Conservar multiplicidad e histórico temporal |
| `RF-AUD-001` | Conservar el histórico funcional independientemente de Auditoria |
| `RF-DOC-001` | Conservar Documento cuando resulte necesario |
| `RF-NOR-001` | Determinar Normativa económica aplicable |
| `RF-NOR-002` | Conservar contexto normativo histórico |
| `RF-CFG-001` | Resolver Configuracion efectiva dentro de límites permitidos |
| `RF-CFG-002` | Conservar contexto histórico de Configuracion |

Se determinan:

**18 requisitos funcionales directos.**

Deberán distinguirse:

**Requisitos directos estructurales**

* `RF-ECO-001`;
* `RF-ECO-002`;
* `RF-ECO-003`;
* `RF-ECO-004`;
* `RF-ECO-005`;
* `RF-ECO-006`;
* `RF-ECO-009`;
* `RF-CAL-001`;
* `RF-CAL-006`;
* `RF-AUD-001`.

**Requisitos directos condicionados**

* `RF-ECO-007`;
* `RF-ECO-008`;
* `RF-ECO-010`;
* `RF-DOC-001`;
* `RF-NOR-001`;
* `RF-NOR-002`;
* `RF-CFG-001`;
* `RF-CFG-002`.

---

### 11.6. Criterio de frontera funcional

La trazabilidad funcional de `PRC-015` deberá interpretarse conforme al siguiente principio:

**PRC-015 conserva y relaciona los hechos económicos producidos por los recorridos funcionales, pero no sustituye el hecho originador, la acreditación, la comunicación, la seguridad ni la consecuencia académica que otros procesos deban determinar.**

Por tanto:

* hecho funcional no equivale a hecho económico;
* ObligacionEconomica no equivale a Pago;
* Pago no equivale a PagoObligacion;
* Pago no equivale a ApunteContable;
* Estado económico no equivale a histórico económico;
* situación económica no equivale a situación académica;
* Documento no equivale al hecho económico;
* y Auditoria no sustituye el histórico económico funcional.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas del área económica

#### RN-ECO-001 — Registro contable interno mediante ApunteContable

`RN-ECO-001` constituye una regla de negocio directa y nuclear de `PRC-015`.

Los hechos económicos que requieran registro dentro del ámbito contable interno del Sistema deberán poder representarse mediante ApunteContable.

La existencia de un hecho económico o Pago no deberá implicar automáticamente ApunteContable cuando la transacción se produzca completamente fuera del circuito interno.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ECO-002 — Identificación mediante ApunteCausante

`RN-ECO-002` constituye una regla de negocio directa y nuclear de `PRC-015`.

Todo ApunteContable deberá disponer de al menos un ApunteCausante.

Cuando disponga de varios:

* exactamente uno deberá identificarse como principal;
* los restantes podrán ser secundarios o relacionados;
* y la multiplicidad no deberá provocar duplicación artificial del ApunteContable.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ECO-003 — Diferencia entre precio del curso y tasa oficial

`RN-ECO-003` constituye una regla de negocio directa y nuclear de `PRC-015`.

El precio establecido para participar en un Acta deberá mantenerse diferenciado de las tasas oficiales exigidas por una administración u organismo competente.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ECO-004 — Destino de la tasa oficial

`RN-ECO-004` constituye una regla de negocio directa y nuclear de `PRC-015`.

Una tasa oficial no deberá considerarse automáticamente ingreso de Empresa o Centro cuando corresponda económicamente a una administración u organismo externo.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ECO-005 — Pago y ObligacionEconomica

`RN-ECO-005` constituye una regla de negocio directa y nuclear de `PRC-015`.

La aplicación total o parcial de un Pago a una ObligacionEconomica deberá representarse mediante PagoObligacion.

Un Pago deberá disponer de una o varias PagoObligacion que permitan determinar a qué obligaciones se aplica.

Una ObligacionEconomica podrá satisfacerse mediante uno o varios Pagos.

La existencia de Pago no deberá implicar automáticamente satisfacción completa.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ECO-006 — Pagos parciales

`RN-ECO-006` constituye una regla de negocio directa y nuclear de `PRC-015`.

Cuando una obligación admita Pagos parciales, la existencia de un Pago no deberá interpretarse automáticamente como satisfacción completa.

El Estado económico deberá derivarse del conjunto de hechos económicos aplicables.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ECO-007 — Separación entre situación económica y situación académica final

`RN-ECO-007` constituye una regla de negocio directa y nuclear de `PRC-015`.

La situación económica de AlumnoActa deberá mantenerse diferenciada de su situación académica final.

La modificación de una dimensión no deberá implicar automáticamente modificación de la otra salvo regla específica.

La situación económica deberá derivarse de los hechos económicos y no sustituirlos como histórico.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ECO-008 — Ajustes sin modificación retroactiva

`RN-ECO-008` constituye una regla de negocio directa y nuclear de `PRC-015`.

Las:

* devoluciones;
* compensaciones;
* correcciones;
* y ajustes

deberán registrarse sin modificar retroactivamente ApunteContable y demás hechos históricos cuando resulte necesario conservar la trazabilidad.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ECO-009 — Efectos económicos de AlumnoActaTraslado

`RN-ECO-009` constituye una regla de negocio directa condicionada de `PRC-015`.

Cuando AlumnoActaTraslado produzca consecuencias económicas deberán determinarse y conservarse nuevos hechos sin eliminar ni modificar la información económica del AlumnoActa de origen.

Las diferencias, compensaciones, devoluciones o ajustes deberán mantenerse de forma trazable.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-ECO-010 — Efectos económicos del cambio de titulación

`RN-ECO-010` constituye una regla de negocio directa condicionada de `PRC-015`.

Cuando un cambio de titulación modifique las obligaciones económicas aplicables deberán reflejarse las diferencias correspondientes sin alterar retroactivamente los hechos anteriores.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-ECO-011 — Pago externo

`RN-ECO-011` constituye una regla de negocio directa y nuclear de `PRC-015`.

Un Pago podrá producirse completamente fuera del Sistema cuando corresponda a una obligación satisfecha directamente ante:

* administración;
* organismo;
* u otro tercero.

Podrá conservarse Pago, referencia o Documento acreditativo sin generar artificialmente ApunteContable cuando el hecho no afecte al circuito interno.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ECO-012 — Consecuencias económicas de recursos y logística

`RN-ECO-012` constituye una regla de negocio directa condicionada de `PRC-015`.

La utilización, mantenimiento o Desplazamiento de recursos podrá producir consecuencias económicas.

Podrán actuar como causantes, entre otros:

* Acta;
* ActaPractica;
* ActaInstructor;
* AlumnoActaInstructor;
* ActaPracticaInstructor;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Documento;
* u otros conceptos relevantes.

La existencia de varios conceptos relacionados no deberá producir ApuntesContables duplicados cuando representen el mismo hecho económico.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-ECO-013 — Retribución vinculada a participación

`RN-ECO-013` constituye una regla de negocio directa condicionada de `PRC-015`.

La retribución a Instructor deberá poder relacionarse con la participación o trabajo concreto que la justifique.

La existencia general de Instructor o su relación con Empresa no deberá implicar por sí sola derecho a retribución.

La consecuencia económica deberá mantenerse diferenciada de la participación funcional.

**Clasificación:** regla de negocio directa condicionada.

---

### 12.2. Reglas temporales directas

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa y estructural de `PRC-015`.

Las Fechas económicas con significado funcional deberán conservarse mediante Fecha.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa y estructural de `PRC-015`.

Una marca temporal técnica no deberá sustituir una Fecha económica funcional cuando ambas representen hechos distintos.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-009 — Representación funcional mediante Fecha

`RN-CAL-009` constituye una regla de negocio directa y estructural de `PRC-015`.

Los hechos temporales económicos deberán representarse mediante Fecha cuando dispongan de significado funcional propio.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-010 — Clasificación de Fecha

`RN-CAL-010` constituye una regla de negocio directa y estructural de `PRC-015`.

Toda Fecha funcional deberá disponer de Tipo suficiente para determinar su significado.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-011 — Multiplicidad histórica de Fecha

`RN-CAL-011` constituye una regla de negocio directa y estructural de `PRC-015`.

Un concepto económico podrá disponer de múltiples Fechas, incluso del mismo Tipo, cuando correspondan a hechos históricos diferentes.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-012 — Conservación del histórico temporal

`RN-CAL-012` constituye una regla de negocio directa y estructural de `PRC-015`.

La incorporación de una nueva Fecha no deberá sobrescribir automáticamente otra anterior que represente un hecho histórico válido.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-014 — Precisión temporal

`RN-CAL-014` constituye una regla de negocio directa y estructural de `PRC-015`.

Fecha deberá conservar la precisión temporal necesaria para representar correctamente cada hecho económico.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-015 — Fecha funcional frente a marca temporal técnica

`RN-CAL-015` constituye una regla de negocio directa y estructural de `PRC-015`.

Los valores técnicos de creación, modificación o eliminación lógica no deberán sustituir ni generar automáticamente una Fecha económica funcional.

**Clasificación:** regla de negocio directa y estructural.

---

### 12.3. Reglas directas condicionadas de Normativa y Configuracion

#### RN-NOR-001 — Identificación de la Normativa aplicable

`RN-NOR-001` constituye una regla de negocio directa condicionada de `PRC-015` cuando una condición económica dependa de Normativa.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito

`RN-NOR-002` constituye una regla de negocio directa condicionada de `PRC-015`.

La disposición deberá resultar vigente y aplicable al ámbito correspondiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-003 — Conservación de la referencia normativa

`RN-NOR-003` constituye una regla de negocio directa condicionada de `PRC-015` cuando la referencia normativa resulte necesaria para interpretar históricamente:

* obligación;
* tasa;
* importe;
* destinatario;
* o tratamiento económico.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-004 — No retroactividad automática de cambios normativos

`RN-NOR-004` constituye una regla de negocio directa condicionada de `PRC-015`.

Los cambios posteriores de Normativa no deberán modificar automáticamente hechos económicos históricos producidos bajo un contexto anterior.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CFG-001 — Configuracion dentro de límites permitidos

`RN-CFG-001` constituye una regla de negocio directa condicionada de `PRC-015`.

Configuracion solo podrá modificar aquellos aspectos económicos cuya variación resulte permitida por las reglas y Normativa.

No podrá reducir, eliminar ni convertir en opcional una obligación mínima obligatoria.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CFG-007 — Resolución mediante Configuracion asignada y fallback

`RN-CFG-007` constituye una regla de negocio directa condicionada de `PRC-015` cuando sea necesario resolver un valor económico configurable.

Deberá aplicarse el mecanismo general de Configuracion efectiva y fallback correspondiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CFG-002 — Conservación histórica de valores procedentes de Configuracion

`RN-CFG-002` constituye una regla de negocio directa condicionada de `PRC-015` cuando Configuracion haya influido materialmente en un hecho económico.

Los cambios posteriores no deberán impedir conocer qué valores resultaban aplicables cuando se produjo dicho hecho.

**Clasificación:** regla de negocio directa condicionada.

---

### 12.4. Reglas directas de histórico funcional

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y estructural de `PRC-015`.

Los hechos económicos deberán mantener información suficiente para interpretar el histórico aunque posteriormente cambie su situación derivada.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y estructural de `PRC-015`.

La reconstrucción económica no deberá depender exclusivamente de Auditoria.

Deberá poder realizarse mediante:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* ApunteCausante;
* ajustes;
* devoluciones;
* compensaciones;
* Fechas;
* y demás conceptos propios del dominio.

**Clasificación:** regla de negocio directa y estructural.

---

### 12.5. Reglas de negocio contextuales

#### RN-DOC-001 — Conservación del Documento necesario

`RN-DOC-001` constituye una regla de negocio contextual para `PRC-015` cuando un hecho económico necesite Documento.

`PRC-015` deberá mantener la relación económica correspondiente.

La responsabilidad documental general deberá mantenerse en el ámbito documental.

**Clasificación:** regla de negocio contextual.

---

#### RN-DOC-003 — Acreditación documental de requisito

`RN-DOC-003` constituye una regla de negocio contextual para `PRC-015` cuando un Pago u otro hecho económico necesite acreditación.

La acreditación completa deberá permanecer en `PRC-013`.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOT-001 — Notificacion vinculada a su origen

`RN-NOT-001` constituye una regla de negocio contextual para `PRC-015`.

Los hechos económicos podrán originar comunicaciones.

La gestión completa deberá permanecer en `PRC-014`.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Usuario autorizado mediante Rol

`RN-SEG-001` constituye una regla transversal y contextual para `PRC-015`.

Las actuaciones protegidas deberán realizarse por Usuarios autorizados.

La autorización técnica no deberá sustituir el significado económico del hecho.

**Clasificación:** regla de negocio transversal y contextual.

---

#### RN-CFG-008 — Habilitación de funcionalidades opcionales mediante Configuracion

`RN-CFG-008` deberá aplicarse cuando una funcionalidad económica haya sido definida expresamente como configurable.

La deshabilitación deberá limitarse al ámbito económico opcional correspondiente y no deberá interpretarse como satisfacción de obligaciones, inexistencia de hechos externos ni eliminación de información histórica.

**Clasificación:** regla contextual condicionada.

---

#### RN-AUD-003 — Auditoría de actuaciones relevantes

`RN-AUD-003` constituye una regla transversal y contextual para `PRC-015`.

Las actuaciones económicas podrán registrarse mediante Auditoria cuando corresponda.

Auditoria no deberá sustituir el histórico funcional económico.

**Clasificación:** regla de negocio transversal y contextual.

---

### 12.6. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-015` aquellas cuyo objeto principal sea:

* crear o trasladar AlumnoActa;
* gestionar un cambio de titulación como proceso académico;
* gestionar una Practica;
* gestionar un Examen;
* planificar;
* asignar recursos;
* gestionar Desplazamientos;
* acreditar evidencia;
* gestionar Notificaciones;
* gestionar Roles y Permisos;
* emitir Títulos;
* cerrar Actas;
* ni determinar situaciones académicas.

Las reglas de dichos ámbitos podrán originar hechos económicos o utilizar sus Resultados.

`PRC-015` deberá conservar únicamente la consecuencia económica correspondiente.

---

### 12.7. Síntesis de reglas de negocio directas

La revisión inicial de `DOM-002` determina como reglas de negocio directas de `PRC-015`:

| Regla | Función dentro de `PRC-015` |
| --- | --- |
| `RN-ECO-001` | Registrar contabilidad interna mediante ApunteContable |
| `RN-ECO-002` | Identificar ApunteContable mediante ApunteCausante |
| `RN-ECO-003` | Diferenciar precio del curso y tasa oficial |
| `RN-ECO-004` | Mantener el destino económico correcto de la tasa |
| `RN-ECO-005` | Relacionar Pago y ObligacionEconomica |
| `RN-ECO-006` | Gestionar Pagos parciales |
| `RN-ECO-007` | Separar situación económica y académica |
| `RN-ECO-008` | Registrar ajustes sin reescribir el histórico |
| `RN-ECO-009` | Gestionar efectos económicos de traslados |
| `RN-ECO-010` | Gestionar efectos económicos de cambios de titulación |
| `RN-ECO-011` | Conservar Pagos externos |
| `RN-ECO-012` | Gestionar economía de recursos y logística |
| `RN-ECO-013` | Vincular retribución con participación |
| `RN-CAL-001` | Conservar Fechas funcionales |
| `RN-CAL-002` | Diferenciar Fecha funcional y marca técnica |
| `RN-CAL-009` | Representar temporalidad mediante Fecha |
| `RN-CAL-010` | Clasificar Fecha mediante Tipo |
| `RN-CAL-011` | Permitir multiplicidad histórica de Fechas |
| `RN-CAL-012` | Conservar histórico temporal |
| `RN-CAL-014` | Conservar precisión temporal |
| `RN-CAL-015` | Separar Fecha funcional y marca técnica |
| `RN-NOR-001` | Identificar Normativa aplicable |
| `RN-NOR-002` | Aplicar Normativa según vigencia y ámbito |
| `RN-NOR-003` | Conservar referencia normativa |
| `RN-NOR-004` | Evitar retroactividad normativa automática |
| `RN-CFG-001` | Respetar límites de Configuracion |
| `RN-CFG-007` | Resolver Configuracion mediante asignación y fallback |
| `RN-CFG-002` | Conservar Configuracion histórica |
| `RN-AUD-001` | Conservar histórico funcional |
| `RN-AUD-002` | Mantener histórico independiente de Auditoria |

Se determinan:

**30 reglas de negocio directas.**

Deberán distinguirse:

**Reglas directas estructurales**

* `RN-ECO-001`;
* `RN-ECO-002`;
* `RN-ECO-003`;
* `RN-ECO-004`;
* `RN-ECO-005`;
* `RN-ECO-006`;
* `RN-ECO-007`;
* `RN-ECO-008`;
* `RN-ECO-011`;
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

* `RN-ECO-009`;
* `RN-ECO-010`;
* `RN-ECO-012`;
* `RN-ECO-013`;
* `RN-NOR-001`;
* `RN-NOR-002`;
* `RN-NOR-003`;
* `RN-NOR-004`;
* `RN-CFG-001`;
* `RN-CFG-007`;
* `RN-CFG-002`.

---

### 12.8. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-015` deberán interpretarse conforme al siguiente principio:

**el recorrido económico deberá conservar cada obligación, Pago, aplicación, movimiento interno y corrección como hechos diferenciados y trazables, derivando de ellos la situación económica sin modificar retroactivamente el histórico ni absorber los procesos que originan las consecuencias económicas.**

Por tanto:

* ObligacionEconomica no equivale a Pago;
* Pago no equivale a PagoObligacion;
* Pago no equivale necesariamente a satisfacción;
* Pago no equivale necesariamente a ApunteContable;
* Pago externo no implica contabilidad interna;
* ApunteContable debe disponer de ApunteCausante;
* varios causantes no implican varios ApuntesContables;
* precio del curso no equivale a tasa oficial;
* tasa oficial no equivale necesariamente a ingreso de Empresa o Centro;
* ajuste no modifica retroactivamente el histórico;
* situación económica no sustituye los hechos económicos;
* situación económica no equivale a situación académica;
* Configuracion no puede eliminar obligaciones mínimas;
* Normativa posterior no debe reinterpretar automáticamente hechos históricos;
* y Auditoria no sustituye el histórico económico funcional.

---

## 13. Procesos relacionados

### 13.1. PRC-001 — Gestionar las condiciones de un Titulo

Las condiciones generales de un Titulo podrán determinar elementos con consecuencias económicas.

Podrán resultar relevantes, cuando corresponda:

* condiciones de participación;
* tasas;
* requisitos;
* obligaciones;
* Normativa;
* y demás elementos de los que pueda derivarse una consecuencia económica.

`PRC-001` deberá conservar la responsabilidad sobre la definición de las condiciones generales del Titulo.

`PRC-015` deberá conservar la responsabilidad sobre los hechos económicos concretos que dichas condiciones produzcan.

Por tanto:

**condición económica general**

no equivale a

**ObligacionEconomica concreta**.

Del mismo modo, la existencia de una condición general no deberá crear automáticamente:

* Pago;
* PagoObligacion;
* ApunteContable;
* ni situación económica concreta

hasta que exista el contexto funcional que corresponda.

---

### 13.2. PRC-003 — Incorporar un Alumno a un Acta

La incorporación de un Alumno a un Acta podrá producir consecuencias económicas.

Podrán derivarse, cuando corresponda:

* ObligacionEconomica;
* precio del curso;
* tasa oficial;
* condiciones de Pago;
* u otros hechos económicos.

`PRC-003` deberá conservar la responsabilidad sobre:

* incorporación;
* Alumno;
* Acta;
* AlumnoActa;
* y condiciones funcionales de participación.

`PRC-015` deberá conservar la responsabilidad sobre la consecuencia económica derivada.

Por tanto:

**incorporación a un Acta**

no equivale a

**Pago**;

y

**AlumnoActa**

no equivale automáticamente a

**ObligacionEconomica**.

La obligación deberá existir únicamente cuando las reglas aplicables así lo determinen.

---

### 13.3. PRC-007 — Determinar la situación académica de un AlumnoActa

`PRC-007` y `PRC-015` deberán mantener claramente diferenciadas:

**situación académica**

y

**situación económica**.

`PRC-015` deberá poder proporcionar, cuando resulte necesario:

* existencia de ObligacionEconomica;
* Pago;
* satisfacción parcial;
* satisfacción completa;
* situación pendiente;
* devolución;
* compensación;
* u otro Resultado económico.

`PRC-007` deberá conservar la responsabilidad sobre la determinación de la situación académica.

Una modificación económica no deberá modificar automáticamente la situación académica salvo que una regla funcional específica establezca dicha dependencia.

---

### 13.4. PRC-008 — Trasladar un Alumno entre Actas

Cuando un AlumnoActaTraslado produzca consecuencias económicas deberá intervenir `PRC-015`.

Podrán generarse, según corresponda:

* nuevas ObligacionEconomica;
* diferencias;
* compensaciones;
* devoluciones;
* ajustes;
* Pagos;
* ApunteContable;
* ApunteCausante;
* u otros hechos económicos válidos.

`PRC-008` deberá:

* gestionar el traslado;
* conservar AlumnoActa de origen;
* crear el contexto de destino;
* y determinar que existen consecuencias económicas cuando corresponda.

`PRC-015` deberá gestionar dichas consecuencias.

Los hechos económicos correspondientes al AlumnoActa de origen no deberán modificarse retroactivamente para representar el destino.

Por tanto:

**traslado**

no equivale a

**ajuste económico**;

y

**Pago histórico del origen**

no equivale automáticamente a

**Pago o satisfacción económica en el destino**.

---

### 13.5. PRC-009 — Gestionar un cambio de titulación

Cuando un cambio de titulación modifique las obligaciones económicas deberán generarse los hechos económicos correspondientes mediante `PRC-015`.

Podrán existir:

* nuevas ObligacionEconomica;
* diferencias;
* devoluciones;
* compensaciones;
* ajustes;
* Pagos;
* ApunteContable;
* ApunteCausante;
* u otras consecuencias.

`PRC-009` deberá conservar la responsabilidad sobre el cambio de titulación.

`PRC-015` deberá conservar la responsabilidad sobre la consecuencia económica.

Los hechos económicos correspondientes al contexto anterior deberán permanecer históricos.

Por tanto:

**cambio de titulación**

no equivale a

**modificación de una ObligacionEconomica histórica**.

Las diferencias deberán representarse mediante nuevos hechos cuando corresponda.

---

### 13.6. PRC-011 — Asignar recursos a una actividad

La asignación o utilización de recursos podrá producir consecuencias económicas cuando exista una regla que así lo determine.

Podrán resultar económicamente relevantes:

* Buque;
* Vehiculo;
* Remolque;
* otros recursos;
* utilización;
* mantenimiento;
* participación;
* y demás contextos.

`PRC-011` deberá conservar la responsabilidad sobre:

* adecuación;
* disponibilidad;
* asignación;
* periodo de compromiso;
* y sustitución de recursos.

`PRC-015` deberá conservar únicamente la consecuencia económica derivada.

La existencia de una asignación no deberá implicar automáticamente:

* gasto;
* Pago;
* retribución;
* ni ApunteContable.

Cuando un único hecho económico tenga varios contextos funcionales relacionados deberán poder utilizarse varios ApunteCausante sin duplicar artificialmente el ApunteContable.

---

### 13.7. PRC-012 — Gestionar un Desplazamiento

Un Desplazamiento podrá producir consecuencias económicas relacionadas con:

* Vehiculo;
* Remolque;
* Buque;
* combustible;
* estancia;
* mantenimiento;
* utilización de recursos;
* Persona;
* u otros elementos.

`PRC-012` deberá conservar la responsabilidad sobre:

* necesidad del traslado;
* Personas;
* recursos;
* compatibilidad;
* origen;
* destino;
* Fechas;
* realización;
* incidencias;
* y Resultado operativo.

`PRC-015` deberá conservar la responsabilidad sobre los hechos económicos derivados cuando existan.

Un Desplazamiento no deberá generar automáticamente un gasto.

Cuando exista un único movimiento económico relacionado con varios elementos del Desplazamiento deberán utilizarse, cuando corresponda, varios ApunteCausante sin duplicar el ApunteContable.

---

### 13.8. PRC-013 — Acreditar un requisito mediante evidencia

Un Pago u otro hecho económico podrá necesitar acreditación.

Podrá ser necesario acreditar:

* Pago externo;
* tasa oficial;
* justificante;
* devolución;
* gasto;
* retribución;
* u otro hecho económico.

`PRC-015` deberá conservar:

* el hecho económico;
* su relación funcional;
* y la necesidad de acreditación cuando corresponda.

`PRC-013` deberá conservar la responsabilidad sobre:

* determinación de evidencia;
* validez;
* vigencia;
* suficiencia;
* y Resultado de acreditación.

Por tanto:

**Documento o justificante**

no equivale automáticamente a

**Pago válido**.

Del mismo modo:

**acreditación de Pago**

no equivale a

**PagoObligacion**.

La aplicación económica deberá permanecer en `PRC-015`.

---

### 13.9. PRC-014 — Gestionar una comunicación

Los hechos económicos podrán generar necesidades de comunicación.

Podrán comunicarse, entre otros:

* creación de ObligacionEconomica;
* vencimiento;
* Pago registrado;
* Pago parcial;
* obligación pendiente;
* satisfacción de obligación;
* devolución;
* compensación;
* ajuste;
* u otra circunstancia económica.

`PRC-015` deberá identificar el hecho económico que origina la necesidad.

`PRC-014` deberá gestionar:

* Notificacion;
* destinatarios;
* canal;
* destino;
* programación;
* intentos;
* reintentos;
* y Resultado de comunicación.

Deberán mantenerse diferenciados:

**hecho económico**

y

**comunicación sobre dicho hecho**.

Por tanto:

**Notificacion de Pago**

no equivale a

**Pago**;

y

**Notificacion de deuda**

no equivale a

**ObligacionEconomica**.

Un fallo de comunicación no deberá modificar automáticamente la situación económica.

---

### 13.10. PRC-016 — Gestionar asignaciones de seguridad

Cuando una actuación económica constituya una operación protegida deberá comprobarse la autorización efectiva correspondiente.

Podrán encontrarse protegidas, entre otras:

* creación de ObligacionEconomica;
* registro o validación de Pago;
* aplicación mediante PagoObligacion;
* creación de ApunteContable;
* ajuste;
* devolución;
* compensación;
* y otras actuaciones económicas.

`PRC-016` deberá conservar la responsabilidad sobre:

* UsuarioRol;
* PermisoRol;
* vigencia;
* ámbito;
* Estado;
* y autorización efectiva.

`PRC-015` deberá conservar la responsabilidad sobre el hecho económico.

Por tanto:

**Usuario autorizado para registrar un Pago**

no equivale a

**Pago válido**.

La autorización técnica y el significado económico deberán permanecer diferenciados.

---

### 13.11. PRC-017 — Cerrar un Acta

El cierre de un Acta podrá necesitar conocer la situación económica relacionada cuando una regla funcional así lo establezca.

`PRC-015` podrá proporcionar:

* ObligacionEconomica existente;
* situación pendiente;
* Pago parcial;
* satisfacción completa;
* devolución;
* compensación;
* u otra información económica.

`PRC-017` deberá conservar la responsabilidad sobre la decisión de cierre.

`PRC-015` no deberá cerrar el Acta.

Por tanto:

**situación económica satisfecha**

no equivale automáticamente a

**Acta cerrable**;

y

**obligación económica pendiente**

no deberá impedir automáticamente el cierre salvo que exista una regla específica que establezca dicha dependencia.

---

### 13.12. Relación entre procesos

Las relaciones de `PRC-015` con los demás procesos deberán interpretarse conforme al siguiente principio:

**PRC-015 constituye el proceso económico transversal que recibe hechos funcionales de otros procesos, conserva las consecuencias económicas que realmente correspondan y proporciona posteriormente su situación económica sin absorber el hecho originador ni la decisión funcional del proceso asociado.**

Deberán mantenerse especialmente diferenciados:

* condición de Titulo y ObligacionEconomica;
* incorporación y obligación económica;
* situación académica y situación económica;
* traslado y consecuencia económica;
* cambio de titulación y consecuencia económica;
* asignación de Recurso y gasto;
* Desplazamiento y movimiento económico;
* evidencia y hecho económico;
* comunicación y hecho económico;
* autorización y validez económica;
* situación económica y cierre de Acta.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

Todo hecho económico funcionalmente relevante deberá conservar información suficiente para poder reconstruir posteriormente:

* qué hecho funcional lo originó;
* qué ObligacionEconomica existió;
* quién era el obligado;
* quién realizó el Pago cuando corresponda;
* quién fue el destinatario económico;
* qué Pago se produjo;
* a qué obligaciones se aplicó;
* qué importe se aplicó en cada PagoObligacion cuando corresponda;
* qué movimientos pertenecieron al circuito económico interno;
* qué ApunteContable se generaron;
* qué ApunteCausante explicaron dichos movimientos;
* qué ajustes se produjeron;
* qué devoluciones existieron;
* qué compensaciones se realizaron;
* qué Pagos se produjeron externamente;
* qué retribuciones existieron;
* qué Fechas resultaron relevantes;
* y cómo se obtuvo la situación económica actual.

El histórico económico deberá conservarse mediante los conceptos funcionales propios del dominio.

No deberá depender exclusivamente de Auditoria.

---

### 14.2. Hecho funcional originador

Cuando un hecho económico derive de otro proceso deberá poder conservarse suficiente relación para interpretar:

* qué hecho lo originó;
* qué contexto existía;
* y por qué produjo una consecuencia económica.

Podrá tratarse, entre otros, de:

* AlumnoActa;
* AlumnoActaTraslado;
* cambio de titulación;
* participación de Instructor;
* utilización de Recurso;
* Desplazamiento;
* obligación normativa;
* u otro hecho.

Los cambios posteriores del hecho originador no deberán modificar automáticamente la consecuencia económica ya producida.

---

### 14.3. ObligacionEconomica

La ObligacionEconomica deberá conservar identidad propia durante todo su recorrido.

Deberá poder determinarse históricamente:

* origen;
* obligado;
* concepto;
* importe cuando corresponda;
* Fechas;
* Pagos relacionados;
* aplicaciones;
* ajustes;
* y situación derivada.

Una obligación posteriormente satisfecha no deberá eliminarse como hecho histórico.

---

### 14.4. Pago

Todo Pago deberá conservarse como hecho propio.

Deberá poder interpretarse, cuando corresponda:

* importe;
* Fecha;
* medio;
* obligado;
* pagador efectivo;
* destinatario;
* referencia;
* justificante;
* Estado de validación;
* y demás contexto.

Una modificación posterior de la situación de la obligación no deberá modificar retroactivamente el Pago.

---

### 14.5. Obligado y pagador efectivo

Cuando obligado y pagador efectivo sean distintos deberá conservarse dicha diferencia.

Los cambios posteriores sobre las Personas o entidades relacionadas no deberán modificar quién:

* estaba obligado;
* ni quién realizó realmente el Pago.

---

### 14.6. PagoObligacion

Deberá poder reconstruirse cómo se aplicó cada Pago a cada ObligacionEconomica.

Cada PagoObligacion deberá permitir determinar:

* Pago;
* ObligacionEconomica;
* importe aplicado cuando corresponda;
* Fecha;
* y demás contexto.

Una aplicación posterior no deberá modificar aplicaciones anteriores salvo que la actuación todavía no constituya un hecho consolidado y las reglas permitan su corrección.

---

### 14.7. Pagos parciales

Cuando una obligación haya sido satisfecha mediante varios Pagos deberá conservarse cada uno individualmente.

El histórico deberá permitir conocer:

* qué Pago se realizó;
* cuándo;
* qué parte de la obligación satisfizo;
* qué parte permaneció pendiente;
* y cómo evolucionó la situación.

La satisfacción final no deberá ocultar la existencia de Pagos parciales anteriores.

---

### 14.8. Pago aplicado a varias obligaciones

Cuando un Pago haya sido distribuido entre varias ObligacionEconomica deberá conservarse cada PagoObligacion.

No deberá reconstruirse posteriormente la distribución únicamente a partir del Estado actual de las obligaciones.

---

### 14.9. Situación económica

La situación económica deberá ser una consecuencia derivada de los hechos.

Deberá poder reconstruirse a partir de:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ajustes;
* devoluciones;
* compensaciones;
* y demás hechos económicos.

Un cambio de Estado no deberá eliminar ni sustituir los hechos que justificaban Estados anteriores.

---

### 14.10. Precio del curso y tasa oficial

Cuando ambos conceptos hayan intervenido deberá poder determinarse históricamente cuál era:

* precio del curso;
* tasa oficial;
* destinatario económico correspondiente;
* y contexto aplicable.

Un cambio posterior de precio o tasa no deberá reinterpretar automáticamente los hechos económicos anteriores.

---

### 14.11. Pago externo

Cuando un Pago se haya producido completamente fuera del Sistema deberá poder conservarse suficiente información para interpretar:

* obligación satisfecha;
* organismo o tercero;
* Pago;
* referencia;
* Documento o justificante;
* Fecha;
* y demás contexto.

La ausencia de ApunteContable deberá formar parte del significado correcto del hecho y no considerarse una carencia cuando no existió movimiento interno.

---

### 14.12. ApunteContable

Todo ApunteContable deberá conservar identidad como movimiento económico interno.

Deberá poder conocerse:

* naturaleza;
* importe;
* Fecha;
* finalidad;
* causantes;
* y demás contexto.

Los cambios posteriores en el hecho funcional relacionado no deberán modificar automáticamente el movimiento histórico.

---

### 14.13. ApunteCausante

Todo ApunteContable deberá conservar al menos un ApunteCausante.

Cuando existan varios deberá poder determinarse:

* cuál fue principal;
* cuáles fueron secundarios o relacionados;
* y qué función cumplía cada uno para interpretar el movimiento.

La eliminación o modificación posterior del elemento causante no deberá impedir reconstruir el contexto económico histórico cuando resulte necesario.

---

### 14.14. Causante principal

Cuando un ApunteContable haya tenido varios causantes deberá conservarse cuál fue identificado como principal.

La evolución posterior del contexto no deberá cambiar automáticamente qué elemento explicó originalmente la finalidad principal del movimiento.

---

### 14.15. Causantes múltiples

La existencia histórica de varios ApunteCausante deberá conservarse sin duplicar artificialmente el ApunteContable.

Deberá poder distinguirse:

**un movimiento con varios contextos**

de

**varios movimientos económicos independientes**.

---

### 14.16. Ajustes

Cuando se produzca un ajuste deberá conservarse:

* hecho anterior afectado;
* causa;
* nuevo hecho económico;
* importe cuando corresponda;
* Fecha;
* y Resultado derivado.

El ajuste no deberá modificar retroactivamente el hecho anterior cuando este continúe representando correctamente lo ocurrido.

---

### 14.17. Devoluciones

Una devolución deberá conservarse como hecho posterior al Pago o situación que la origina.

Deberá poder reconstruirse:

* Pago original;
* importe devuelto;
* causa;
* Fecha;
* destinatario;
* movimiento interno cuando corresponda;
* y Resultado económico posterior.

El Pago original no deberá eliminarse.

---

### 14.18. Compensaciones

Una compensación deberá permitir conocer:

* hecho económico de origen;
* hecho o obligación con la que se compensa;
* importe;
* Fecha;
* y consecuencia.

La compensación no deberá hacer desaparecer los hechos que relaciona.

---

### 14.19. Traslado entre Actas

Cuando un traslado haya producido consecuencias económicas deberá poder reconstruirse:

* AlumnoActa de origen;
* AlumnoActa de destino;
* AlumnoActaTraslado;
* situación económica anterior;
* nuevos hechos económicos;
* diferencias;
* ajustes;
* devoluciones;
* compensaciones;
* y situación resultante.

Los hechos económicos del contexto de origen deberán permanecer inalterados.

---

### 14.20. Cambio de titulación

Cuando un cambio de titulación haya producido diferencias económicas deberá poder determinarse:

* contexto anterior;
* nuevo contexto;
* obligaciones anteriores;
* nuevas obligaciones;
* diferencias;
* ajustes;
* devoluciones;
* compensaciones;
* y demás hechos.

El cambio académico no deberá reinterpretar retroactivamente la economía anterior.

---

### 14.21. Recursos y logística

Cuando un hecho económico haya sido producido por recursos o logística deberá poder conservarse suficiente contexto para conocer:

* actividad;
* Recurso;
* Desplazamiento cuando corresponda;
* movimiento económico;
* ApunteContable;
* causante principal;
* causantes secundarios;
* importe;
* y Fecha.

La existencia de varios contextos no deberá impedir identificar que se trataba de un único movimiento cuando así fuera.

---

### 14.22. Retribuciones

Cuando exista retribución deberá poder reconstruirse:

* Instructor;
* participación concreta;
* actividad o trabajo;
* importe cuando corresponda;
* Fecha;
* movimiento económico;
* y demás contexto.

La modificación posterior de la relación general de Instructor con Empresa no deberá modificar la justificación histórica de la retribución.

---

### 14.23. Fechas funcionales

Los hechos temporales económicos deberán conservarse mediante Fecha.

Podrán existir, entre otras:

* generación de obligación;
* vencimiento;
* Pago;
* aplicación;
* validación;
* ApunteContable;
* ajuste;
* devolución;
* compensación;
* retribución;
* u otros momentos.

Cada Fecha deberá clasificarse mediante Tipo.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

---

### 14.24. Multiplicidad temporal

Un mismo concepto económico podrá disponer de múltiples Fechas.

También podrán existir varias Fechas del mismo Tipo cuando correspondan a hechos diferentes.

Por ejemplo, una obligación podrá relacionarse históricamente con:

* varios Pagos;
* varios ajustes;
* varias compensaciones;
* o varios hechos temporales.

Una nueva Fecha no deberá sobrescribir automáticamente otra anterior que represente un hecho válido.

---

### 14.25. Normativa

Cuando un hecho económico dependa de Normativa deberá poder conservarse contexto suficiente para interpretar:

* disposición aplicable;
* vigencia;
* ámbito;
* tasa;
* importe;
* destinatario;
* y demás condiciones.

Los cambios normativos posteriores no deberán modificar automáticamente hechos económicos históricos.

---

### 14.26. Configuracion

Cuando Configuracion haya influido materialmente en una condición económica deberá poder reconstruirse qué valor resultaba efectivo.

Los cambios posteriores podrán afectar a hechos futuros.

No deberán modificar automáticamente:

* obligaciones anteriores;
* importes históricos;
* Pagos;
* ApuntesContables;
* ni demás hechos consolidados.

---

### 14.27. Documento y evidencia

Cuando un Documento o evidencia haya sido utilizado para justificar un hecho económico deberá poder conservarse la relación necesaria.

La sustitución posterior del Documento no deberá modificar automáticamente:

* Pago;
* ObligacionEconomica;
* ApunteContable;
* ni demás hechos económicos.

Cuando resulte necesario conocer qué evidencia justificó originalmente el hecho deberá poder conservarse dicha trazabilidad mediante el ámbito documental y de acreditación correspondiente.

---

### 14.28. Comunicaciones

Las comunicaciones relacionadas con hechos económicos deberán conservar su propio histórico mediante `PRC-014`.

Una Notificacion de:

* obligación;
* vencimiento;
* Pago;
* deuda;
* ajuste;
* devolución;
* o compensación

no deberá sustituir al hecho económico comunicado.

Del mismo modo, un fallo de comunicación no deberá modificar la situación económica.

---

### 14.29. Seguridad

Los cambios posteriores en:

* Usuario;
* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* vigencia;
* o ámbito

no deberán modificar automáticamente los hechos económicos ya producidos.

Deberán mantenerse diferenciados:

**quién podía realizar una actuación**

y

**qué hecho económico existió**.

---

### 14.30. Auditoria

Auditoria podrá registrar las acciones relevantes realizadas sobre los conceptos económicos.

Podrá resultar necesario conocer:

* quién realizó una actuación;
* cuándo;
* sobre qué elemento;
* y qué operación técnica se produjo.

Sin embargo:

**Auditoria no sustituye el histórico económico funcional**.

No deberá utilizarse como única fuente para reconstruir:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* ApunteCausante;
* ajuste;
* devolución;
* compensación;
* retribución;
* ni situación económica.

---

### 14.31. Principio de trazabilidad

La trazabilidad de `PRC-015` deberá interpretarse conforme al siguiente principio:

**todo Resultado económico deberá poder reconstruirse a partir de los hechos económicos que lo producen, manteniendo su relación con el contexto funcional originador y conservando las correcciones como nuevos hechos sin reescribir retroactivamente el recorrido económico.**

Por tanto:

* Estado actual no sustituye ObligacionEconomica;
* obligación satisfecha no elimina la obligación histórica;
* Pago posterior no elimina Pagos anteriores;
* PagoObligacion actual no debe ocultar aplicaciones anteriores;
* devolución no elimina Pago;
* compensación no elimina los hechos compensados;
* ajuste no sustituye el hecho ajustado;
* situación económica no sustituye el histórico;
* Configuracion actual no sustituye Configuracion histórica;
* Normativa actual no sustituye contexto normativo anterior;
* y Auditoria no sustituye los conceptos económicos funcionales.

---

## 15. Resultado consolidado del proceso

### 15.1. Recorrido funcional consolidado

`PRC-015` puede representarse inicialmente mediante el siguiente recorrido:

`identificar hecho funcional con posible consecuencia económica`

→

`determinar si existe consecuencia económica`

→

`identificar contexto económico`

→

`determinar si existe ObligacionEconomica`

→

`diferenciar precio del curso y tasa oficial cuando corresponda`

→

`determinar obligado`

→

`determinar destinatario económico`

→

`determinar importe y Fechas cuando corresponda`

→

`conservar ObligacionEconomica`

→

`identificar Pago cuando se produzca`

→

`determinar pagador efectivo`

→

`determinar destinatario efectivo`

→

`acreditar el Pago cuando resulte necesario`

→

`conservar Pago`

→

`determinar si el Pago se aplica a alguna ObligacionEconomica`

→

`crear PagoObligacion únicamente cuando exista aplicación`

→

`determinar importe aplicado`

→

`determinar satisfacción total o parcial`

→

`determinar si el Pago pertenece al circuito económico interno`

→

`conservar Pago externo sin contabilidad artificial cuando corresponda`

→

`generar ApunteContable únicamente cuando exista movimiento interno`

→

`determinar naturaleza del movimiento`

→

`identificar ApunteCausante`

→

`identificar causante principal`

→

`conservar causantes secundarios`

→

`gestionar ajustes, devoluciones o compensaciones cuando correspondan`

→

`gestionar consecuencias económicas de traslado, cambio de titulación, recursos, logística o retribuciones cuando existan`

→

`determinar la situación económica`

→

`identificar necesidades de comunicación`

→

`proporcionar información a los procesos asociados`

→

`conservar trazabilidad e histórico económico`.

---

### 15.2. Resultado funcional

El resultado de `PRC-015` constituye:

**un conjunto coherente y trazable de hechos económicos derivados de los recorridos funcionales del dominio, mediante los que pueden conocerse las obligaciones existentes, los Pagos producidos, su aplicación, los movimientos económicos internos, las correcciones posteriores y la situación económica resultante sin sustituir el histórico ni el hecho funcional originador.**

---

### 15.3. Resultado relativo a una ObligacionEconomica

Cuando exista ObligacionEconomica deberá poder determinarse, según corresponda:

* pendiente;
* parcialmente satisfecha;
* satisfecha;
* afectada por ajuste;
* afectada por devolución;
* compensada;
* o cualquier otra situación admitida.

La situación deberá derivarse de los hechos relacionados.

---

### 15.4. Resultado relativo a un Pago

Cuando exista Pago deberá conservarse como hecho propio.

Podrá:

* aplicarse totalmente;
* aplicarse parcialmente;
* distribuirse entre varias obligaciones;
* permanecer temporalmente sin aplicación determinada;
* corresponder a un Pago externo;
* o participar en otro tratamiento económico permitido.

Su mera existencia no deberá determinar automáticamente la situación completa de las obligaciones relacionadas.

---

### 15.5. Resultado relativo a PagoObligacion

PagoObligacion deberá permitir conocer cómo se aplicó económicamente un Pago.

El conjunto de PagoObligacion deberá permitir reconstruir:

* distribución de un Pago;
* satisfacción parcial;
* satisfacción total;
* y evolución de las obligaciones.

---

### 15.6. Resultado relativo al circuito contable interno

Cuando exista movimiento interno deberá poder conservarse mediante ApunteContable.

Cuando el hecho sea completamente externo no deberá generarse movimiento interno artificial.

Por tanto, la ausencia de ApunteContable podrá constituir el Resultado correcto para determinados Pagos.

---

### 15.7. Resultado relativo a ApunteCausante

Todo ApunteContable deberá quedar contextualizado mediante al menos un ApunteCausante.

Cuando existan varios:

* exactamente uno deberá ser principal;
* los demás podrán complementar el contexto;
* y todos deberán referirse al mismo movimiento cuando corresponda.

---

### 15.8. Resultado de corrección económica

Cuando una situación anterior necesite corrección deberá generarse el nuevo hecho correspondiente.

Podrá tratarse de:

* ajuste;
* devolución;
* compensación;
* u otra regularización.

El Resultado posterior deberá coexistir con el hecho histórico anterior.

---

### 15.9. Resultado económico derivado de otros procesos

Traslado, cambio de titulación, recursos, logística o participación de Instructor podrán producir consecuencias económicas.

Cuando existan deberán representarse mediante los conceptos económicos generales de `PRC-015`.

No deberán crearse mecanismos económicos paralelos específicos para cada proceso originador si pueden representarse correctamente mediante:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* ApunteCausante;
* ajuste;
* devolución;
* compensación;
* u otros conceptos económicos generales.

---

### 15.10. Resultado sobre la situación académica

`PRC-015` no produce por sí mismo una situación académica.

Podrá proporcionar información económica a otros procesos.

La consecuencia académica, cuando exista una regla que la vincule a una condición económica, deberá determinarse en el proceso funcional correspondiente.

---

### 15.11. Posibles consecuencias

`PRC-015` podrá producir, cuando corresponda:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* Pago parcial;
* obligación satisfecha;
* obligación pendiente;
* Pago externo registrado;
* ApunteContable;
* ApunteCausante;
* ajuste;
* devolución;
* compensación;
* diferencia económica;
* retribución;
* situación económica actualizada;
* necesidad de acreditación;
* necesidad de comunicación;
* o imposibilidad de determinar una consecuencia económica por falta de información suficiente.

---

### 15.12. Hechos que no produce por sí mismo

`PRC-015` no constituye por sí mismo:

* incorporación de Alumno;
* traslado entre Actas;
* cambio de titulación;
* realización de Practica;
* participación en Examen;
* planificación;
* asignación de Recurso;
* Desplazamiento;
* acreditación;
* Notificacion;
* autorización de seguridad;
* situación académica;
* emisión de Titulo;
* ni cierre de Acta.

---

### 15.13. Evaluación de granularidad

La definición detallada de `PRC-015` confirma inicialmente que las distintas capacidades económicas comparten un mismo núcleo funcional:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* ApunteCausante;
* situación económica;
* y conservación histórica.

Los casos de:

* traslado;
* cambio de titulación;
* Pago externo;
* recursos;
* logística;
* retribuciones;
* ajustes;
* devoluciones;
* y compensaciones

representan variaciones o fuentes de hechos económicos que desembocan en dicho núcleo común.

Por tanto, en esta fase:

**no se identifica una frontera funcional suficiente que justifique dividir preventivamente `PRC-015` en varios procesos independientes.**

La granularidad deberá volver a comprobarse durante la revisión transversal.

---

### 15.14. Principio de resultado consolidado

El resultado consolidado de `PRC-015` deberá interpretarse conforme al siguiente principio:

**el proceso conserva los hechos económicos como hechos funcionales propios y deriva de ellos la situación económica, manteniendo diferenciados obligación, Pago, aplicación del Pago, movimiento contable interno, causantes y correcciones posteriores.**

Por tanto:

* ObligacionEconomica no equivale a Pago;
* Pago no equivale a PagoObligacion;
* Pago no equivale a obligación satisfecha;
* Pago no equivale necesariamente a ApunteContable;
* Pago externo no debe generar contabilidad interna artificial;
* ApunteContable no equivale a ApunteCausante;
* varios causantes no equivalen a varios movimientos;
* precio del curso no equivale a tasa oficial;
* devolución no elimina Pago;
* ajuste no reescribe el histórico;
* Estado económico no sustituye los hechos;
* situación económica no equivale a situación académica;
* y Auditoria no sustituye el histórico económico funcional.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-001 — Gestionar las condiciones de un Titulo`.
* `PRC-003 — Incorporar un Alumno a un Acta`.
* `PRC-007 — Determinar la situación académica de un AlumnoActa`.
* `PRC-008 — Trasladar un Alumno entre Actas`.
* `PRC-009 — Gestionar un cambio de titulación`.
* `PRC-011 — Asignar recursos a una actividad`.
* `PRC-012 — Gestionar un Desplazamiento`.
* `PRC-013 — Acreditar un requisito mediante evidencia`.
* `PRC-014 — Gestionar una comunicación`.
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
* `RF-ECO-001 — Registrar únicamente los hechos económicos que correspondan al circuito contable interno`.
* `RF-ECO-002 — Relacionar un ApunteContable con sus ApunteCausante`.
* `RF-ECO-003 — Diferenciar precio del curso y tasa oficial`.
* `RF-ECO-004 — Gestionar la aplicación de Pagos a ObligacionEconomica mediante PagoObligacion`.
* `RF-ECO-005 — Determinar el Estado económico a partir de los hechos económicos`.
* `RF-ECO-006 — Registrar ajustes económicos conservando sus antecedentes`.
* `RF-ECO-007 — Gestionar las consecuencias económicas de un traslado entre Actas`.
* `RF-ECO-008 — Gestionar las consecuencias económicas de un cambio de titulación`.
* `RF-ECO-009 — Conservar un Pago externo sin generar contabilidad interna artificial`.
* `RF-ECO-010 — Relacionar una retribución con la participación que la justifica`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas`.
* `RF-DOC-001 — Conservar el Documento necesario y su soporte`.
* `RF-NOR-001 — Determinar la Normativa aplicable`.
* `RF-NOR-002 — Conservar el contexto normativo histórico`.
* `RF-CFG-001 — Resolver la configuración efectiva dentro de los límites permitidos`.
* `RF-CFG-004 — Resolver la disponibilidad de funcionalidades configurables para una Empresa`.
* `RF-CFG-002 — Conservar el efecto histórico de la Configuracion efectiva`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.

La trazabilidad funcional directa de `PRC-015` queda establecida en la sección 11.

Los requisitos funcionales contextuales relacionados se encuentran igualmente documentados en dicha sección y no forman parte del recuento de requisitos directos.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-015` quedan establecidas en la sección 12.

---


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.
