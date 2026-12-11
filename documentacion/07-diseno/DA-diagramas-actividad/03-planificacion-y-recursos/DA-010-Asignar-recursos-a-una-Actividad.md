# DA-010 — Asignar recursos a una actividad

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-010 — Asignar recursos a una actividad.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Asignar recursos a una actividad |
| **Identificador** | `DA-010` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Coordinación de Configuracion** | Cerrada — contraste XMI, revisión visual aplicable y revisión compatible conformes |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-20 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Representa mediante UML Activity Diagram el recorrido funcional por el que un Gestor establece, revisa, mantiene, sustituye o finaliza la asignación de recursos necesarios para una actividad, comprobando adecuación, disponibilidad y compatibilidad, conservando el histórico funcional y determinando el Resultado. |
| **Documentos relacionados** | `DA-000`, `CU-011`, `PRC-011`, `RF-000`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `CU-000`, `NOM-001`, `NOM-002`, `NOM-004`, `ARQ-000` |
| **Dependencias** | Comportamiento funcional definido por `CU-011 — Asignar recursos a una actividad` y `PRC-011 — Asignar Recursos a una Actividad`, junto con RF, RN y conceptos de dominio vigentes aplicables |
| **Palabras clave** | actividad, Gestor, Recurso, asignación, adecuación, disponibilidad, compatibilidad, sustitución, finalización, histórico, trazabilidad, Resultado |

---

**Situación vigente — 2026-11-14:** coordinación de Configuracion en recursos cerrada. fav(1).xmi confirma un nombre y once comentarios modificados: **95 descripciones conformes en texto/HTML**, conexiones y guardas conservadas. Imagen DA-087 — Registrar un Buque(2).jpg conforme: nuevo nombre completo y ramas legibles. DA-087/DA-010 y guías **1.2 Consolidados**; CU-088 **1.2** y CU-011 **1.3 Consolidados**. Sin cambios adicionales de Visual Paradigm. Siguiente: condiciones económicas y delimitación del registro de combustible. Inventario §26.657; plan §183.

## Índice

2. [Propósito](#2-propósito)
3. [Justificación del Activity Diagram](#3-justificación-del-activity-diagram)
4. [Nivel de representación](#4-nivel-de-representación)
5. [Fuentes y trazabilidad](#5-fuentes-y-trazabilidad)
6. [Particiones](#6-particiones)
7. [Decisiones estructurales del recorrido](#7-decisiones-estructurales-del-recorrido)
8. [Resultados funcionales representados](#8-resultados-funcionales-representados)
9. [Estructura funcional propuesta](#9-estructura-funcional-propuesta)
10. [Elementos UML previstos](#10-elementos-uml-previstos)
11. [Criterios de representación](#11-criterios-de-representación)
12. [Correspondencia con la materialización UML](#12-correspondencia-con-la-materialización-uml)
13. [Estado de revisión](#13-estado-de-revisión)
14. [Guía específica de implementación](#14-guía-específica-de-implementación)
15. [Revisión material completa](DA-010-Asignar-recursos-a-una-Actividad.md)
16. [Revisión formal conforme a DA-000](#16-revisión-formal-conforme-a-da-000)
17. [Revisión global, transversal y consolidación](#17-revisión-global-transversal-y-consolidación)

---

## 2. Propósito

`DA-010` representa gráficamente el comportamiento funcional mediante el que el `Gestor` solicita establecer, revisar, mantener, sustituir o finalizar la asignación de recursos necesarios para una actividad y el Sistema determina si los elementos considerados pueden actuar válidamente como Recurso durante el periodo completo de compromiso.

El diagrama debe permitir observar con claridad:

* identificación de la actividad y de la necesidad concreta;
* diferenciación entre asignación nueva y asignación existente;
* comprobación de adecuación, disponibilidad y compatibilidad;
* aplicación de condiciones especializadas cuando correspondan;
* selección funcional del Recurso;
* reconfirmación previa a consolidar una asignación;
* mantenimiento, sustitución y finalización;
* cobertura de varias necesidades de recursos;
* imposibilidad o cobertura parcial;
* protección del histórico funcional;
* y determinación del Resultado.

No representa la ejecución efectiva de la actividad ni afirma que el Recurso asignado haya sido finalmente utilizado.

---

## 3. Justificación del Activity Diagram

La necesidad de `DA-010` fue evaluada positivamente en `CU-011`.

El comportamiento contiene decisiones y convergencias cuyo significado resulta más claro gráficamente que mediante el flujo textual aislado:

* asignación inicial frente a revisión de una asignación existente;
* asignación válida frente a necesidad de sustitución;
* candidato adecuado frente a candidato descartado;
* disponibilidad diferenciada de adecuación;
* compatibilidad diferenciada de disponibilidad;
* condiciones especializadas;
* selección entre varios candidatos válidos;
* pérdida de validez antes de consolidar;
* cobertura de una o varias necesidades;
* finalización condicionada al periodo completo de compromiso;
* y varios Resultados funcionales.

Por tanto:

**existencia de DA-010 = justificada.**

---

## 4. Nivel de representación

### 4.1. Nivel

`DA-010` se mantendrá en:

**nivel funcional o conceptual.**

### 4.2. Exclusiones técnicas

No deberán incorporarse:

* controladores;
* servicios técnicos;
* repositorios;
* endpoints;
* tablas;
* modelos Eloquent;
* clases Java;
* componentes Android;
* transacciones;
* consultas SQL;
* ni decisiones de persistencia todavía no definidas.

### 4.3. Significado de los elementos

Las `Action`, `Decision Node`, `Merge Node`, `Activity Final` y `Activity Partition` representan comportamiento funcional.

Su existencia no implica automáticamente clase, método, componente, servicio o tabla futura.

---

## 5. Fuentes y trazabilidad

### 5.1. Fuente principal

La fuente funcional principal es:

`CU-011 — Asignar recursos a una actividad`.

### 5.2. Proceso principal

El proceso principal relacionado es:

`PRC-011 — Asignar Recursos a una Actividad`.

### 5.3. Fuentes complementarias

Se contrastarán cuando corresponda:

* `DOM-000` a `DOM-003`;
* `RF-000`;
* las 19 RN directas identificadas por `CU-011`;
* los 9 RF directos identificados por `CU-011`;
* RN y RF contextuales;
* `PRC-010` para planificación;
* `PRC-012` para Desplazamiento;
* `CU-010` como frontera con planificación;
* `DA-000`;
* `NOM-001`;
* `NOM-002`;
* y `ARQ-000`.

Los precedentes `DA-004`, `DA-005` y `DA-009` se utilizarán únicamente por patrones de representación pertinentes, sin copiar mecánicamente su estructura.

---

## 6. Particiones

Se establecen inicialmente dos `Activity Partition`.

### 6.1. `Gestor`

**Responsabilidad**

Representa las decisiones e intervenciones externas que corresponden al Gestor: iniciar la gestión, seleccionar un Recurso cuando existan alternativas funcionalmente válidas y decidir, cuando exista una asignación revisable, si procede mantenerla, sustituirla o solicitar su finalización.

**Documentation exacta**

> Representa la responsabilidad funcional externa del Gestor durante la asignación de recursos: inicia la gestión, selecciona entre alternativas funcionalmente válidas y adopta las decisiones organizativas que le correspondan dentro de su ámbito autorizado, sin asumir las comprobaciones internas de adecuación, disponibilidad, compatibilidad o validez.

### 6.2. `Sistema`

**Responsabilidad**

Representa las comprobaciones, determinaciones, conservación de trazabilidad y obtención de Resultados que corresponden al Sistema.

**Documentation exacta**

> Representa la responsabilidad del Sistema de identificar el contexto de la actividad y sus necesidades de recursos, comprobar las condiciones funcionales aplicables, determinar candidatos válidos, mantener diferenciadas adecuación, disponibilidad y compatibilidad, conservar la evolución histórica de las asignaciones y determinar el Resultado alcanzado.

No se crean particiones para Instructor, Buque, Vehiculo, Remolque, Centro, Documento, Normativa, Configuracion, Auditoria ni otros conceptos que únicamente aporten información o puedan actuar como Recurso.

---

## 7. Decisiones estructurales del recorrido

### 7.1. Identificación y suficiencia

Antes de buscar recursos debe quedar determinada una actividad identificable y una necesidad suficientemente definida.

### 7.2. Asignación existente

Deshabilitar el control de Buques no borra, invalida ni finaliza automáticamente una asignación anterior. Reevaluar sus condiciones y compromisos permite determinar el tratamiento responsable de la transición; no autoriza nuevas asignaciones ordinarias de Buque. Conservar histórico y condiciones aplicadas cuando sean necesarias, incluso si después cambia Configuracion.

La existencia de una asignación previa no implica que deba sustituirse. Primero se revisan sus condiciones actuales.

### 7.3. Condición funcional y decisión del Gestor

Debe mantenerse diferenciada:

**validez funcional comprobada por el Sistema**

de:

**decisión organizativa del Gestor sobre mantener, sustituir o finalizar cuando corresponda.**

### 7.4. Validación de candidatos

**Configuracion efectiva por Empresa — 2026-11-14:** Determinar condiciones aplicables resuelve la habilitación por necesidad/uso; Comprobar condiciones especializadas, vigencia y contexto aplicable excluye de nuevas asignaciones ordinarias al candidato Buque si el control está deshabilitado o no puede resolverse su configuración esencial. El descarte no equivale a inexistencia, falta de adecuación o indisponibilidad. No se solicitan datos exclusivos no aplicables ni se deshabilitan otros recursos. Si una exigencia real no puede cubrirse, conservarla pendiente y tratar las demás necesidades mediante el recorrido existente. Reconfirmar condiciones antes de asignar comprueba de nuevo autorización y configuración, sin modificarla. Contrato central: DC-002 §§14.2.2/14.3.1; RN-CFG-001/002/008 y RF-CFG-001/002/004.

La secuencia conceptual conserva diferenciados:

`candidato → adecuado → disponible → compatible → válido → seleccionado → asignado`.

No deberán fusionarse estos estados mediante una única decisión genérica.

### 7.5. Varias necesidades

Una actividad puede requerir más de un Recurso o más de una necesidad de recursos. El diagrama debe permitir volver a tratar la siguiente necesidad sin duplicar gráficamente todo el comportamiento.

### 7.6. Finalización

La finalización de la actividad principal no libera automáticamente al Recurso.

La liberación solo puede considerarse cuando haya concluido el periodo completo de compromiso, incluyendo cuando corresponda retorno, descarga, devolución, reacondicionamiento, mantenimiento u otras actuaciones posteriores.

### 7.7. Histórico

Sustituir o finalizar una asignación no elimina su significado histórico.

`Auditoria` no sustituye el histórico funcional de la asignación.

---

## 8. Resultados funcionales representados

Se utilizarán cuatro terminaciones funcionales principales.

### 8.1. `Asignación gestionada`

Se alcanza cuando las necesidades tratadas han quedado asignadas, mantenidas o sustituidas de forma funcionalmente válida.

### 8.2. `Asignación parcialmente resuelta`

Se alcanza cuando se han podido cubrir algunas necesidades pero permanecen otras sin Recurso válido.

### 8.3. `Asignación no consolidada`

Se alcanza cuando no puede establecerse o mantenerse una asignación funcionalmente válida para la necesidad necesaria.

### 8.4. `Asignación finalizada`

Se alcanza cuando una asignación existente ha podido finalizar realmente después de completar el periodo funcional de compromiso.

Los finales representan Resultados funcionales, no simples terminaciones técnicas del flujo.

---

## 9. Estructura funcional propuesta

### 9.1. Inicio común

`Initial Node`
→ `Solicitar gestión de recursos de la actividad`
→ `Identificar actividad y contexto`
→ `¿La actividad es identificable?`

Ramas:

* `[sí]` → `Identificar necesidad de recursos`;
* `[no]` → `Informar imposibilidad de identificar la actividad` → `Asignación no consolidada`.

### 9.2. Definición de la necesidad

`Identificar necesidad de recursos`
→ `Determinar condiciones aplicables`
→ `¿La necesidad está suficientemente definida?`

Ramas:

* `[sí]` → `Comprobar si existe asignación para la necesidad`;
* `[no]` → `Informar necesidad insuficientemente definida` → `Asignación no consolidada`.

### 9.3. Revisión de asignación existente

`Comprobar si existe asignación para la necesidad`
→ `¿Existe asignación previa?`

Rama `[sí]`:

`Reevaluar adecuación, disponibilidad, compatibilidad y condiciones`
→ `¿La asignación continúa siendo funcionalmente válida?`

Si `[sí]`:

`Presentar situación de la asignación`
→ en `Gestor`: `Decidir actuación sobre la asignación`
→ `¿Qué actuación procede?`

* `[mantener]` → `Mantener asignación vigente`;
* `[sustituir]` → recorrido de búsqueda de candidatos;
* `[finalizar]` → recorrido de finalización.

Si `[no]`:

→ recorrido de búsqueda de candidatos para sustitución.

Rama `[no]`:

→ recorrido de búsqueda de candidatos para asignación inicial.

### 9.4. Determinación de candidatos válidos

Convergencia de asignación inicial, sustitución voluntaria o pérdida de validez:

`Identificar candidatos`
→ `Comprobar naturaleza propia y adecuación del candidato`
→ `¿El candidato es adecuado?`

Si `[no]`:

→ `¿Existen más candidatos?`

Si `[sí]`, continuar:

`Determinar periodo completo de compromiso`
→ `Consultar contexto de planificación aplicable`
→ `Comprobar disponibilidad durante el periodo completo`
→ `¿Está disponible?`

Si `[sí]`:

`Comprobar compatibilidad`
→ `¿Es compatible?`

Si `[sí]`:

`Comprobar condiciones especializadas, vigencia y contexto aplicable`
→ `¿Cumple las condiciones aplicables?`

Si `[sí]`:

`Incorporar candidato válido`
→ `¿Deben evaluarse más candidatos?`

El recorrido permite reunir más de una alternativa válida sin confundir candidato válido con Recurso ya asignado.

### 9.5. Selección y consolidación

Cuando haya candidatos válidos:

`Presentar candidatos válidos`
→ en `Gestor`: `Seleccionar Recurso`
→ en `Sistema`: `Reconfirmar condiciones antes de asignar`
→ `¿Continúa siendo válida la selección?`

Si `[sí]`:

`Establecer o sustituir asignación`
→ `Conservar histórico de la asignación`
→ `¿Quedan necesidades de recursos por tratar?`

Si `[no]`:

→ volver a alternativas válidas cuando existan o determinar imposibilidad.

### 9.6. Necesidades restantes

Después de una asignación válida:

`¿Quedan necesidades de recursos por tratar?`

* `[sí]` → `Seleccionar siguiente necesidad` → volver a `Determinar condiciones aplicables`;
* `[no]` → `Determinar cobertura alcanzada`.

`Determinar cobertura alcanzada`
→ `¿Han quedado cubiertas todas las necesidades necesarias?`

* `[sí]` → `Informar asignación gestionada` → final `Asignación gestionada`;
* `[no]` → `Informar cobertura parcial` → final `Asignación parcialmente resuelta`.

### 9.7. Imposibilidad de asignación

Cuando no exista candidato válido o se agoten las alternativas:

`Registrar necesidad no cubierta`
→ `¿Existen otras necesidades tratables?`

* `[sí]` → continuar con la siguiente necesidad;
* `[no]` → `Determinar cobertura alcanzada`.

Si ninguna necesidad necesaria ha podido quedar resuelta, el Resultado será `Asignación no consolidada`.

### 9.8. Finalización

Desde `[finalizar]`:

`Determinar periodo pendiente de compromiso`
→ `¿Ha finalizado el periodo completo de compromiso?`

* `[no]` → `Informar que el Recurso continúa comprometido` → conservar la asignación vigente y determinar el Resultado correspondiente;
* `[sí]` → `Finalizar asignación sin eliminar su histórico`
→ `Conservar trazabilidad de la finalización`
→ `Informar asignación finalizada`
→ final `Asignación finalizada`.

---

## 10. Elementos UML previstos

### 10.1. Activity Diagram

**Nombre exacto**

`DA-010 — Asignar recursos a una actividad`

**Documentation exacta**

> Representa el recorrido funcional mediante el que el Gestor solicita gestionar los recursos necesarios para una actividad y el Sistema identifica las necesidades, revisa asignaciones existentes, comprueba adecuación, disponibilidad, compatibilidad y demás condiciones aplicables, permite seleccionar, mantener, sustituir o finalizar asignaciones, conserva su evolución histórica y determina el Resultado alcanzado sin confundir asignación con planificación ni con utilización efectiva.

### 10.2. Nodo inicial

**Elemento UML:** Initial Node.  
**Partición:** `Gestor`.

**Documentation exacta**

> Indica el inicio del recorrido funcional de gestión de recursos para una actividad identificable.

### 10.3. Finales

Los cuatro `Activity Final` utilizarán como nombres visibles:

* `Asignación gestionada`;
* `Asignación parcialmente resuelta`;
* `Asignación no consolidada`;
* `Asignación finalizada`.

Cada final deberá mantener el significado definido en §8.

---

## 11. Criterios de representación

### 11.1. Decisions y Merge Nodes

Cada `Decision Node` deberá expresar una pregunta funcional real.

Los `Merge Node` se utilizarán para convergencias alternativas, nunca como sustitutos de `Join Node`.

### 11.2. Fork y Join

No se identifica inicialmente concurrencia funcional obligatoria.

Por tanto:

**Fork = no previsto inicialmente.**

**Join = no previsto inicialmente.**

### 11.3. Object Nodes

No se crearán automáticamente Object Nodes para Recurso, actividad, Instructor, Buque, Vehiculo, Remolque, Documento, Normativa, Fecha o EventoCalendario.

### 11.4. Guardas

Las guardas deberán expresar significado funcional, por ejemplo:

* `[sí]` / `[no]`;
* `[mantener]`;
* `[sustituir]`;
* `[finalizar]`;
* `[existen más candidatos]`;
* `[sin más candidatos]`.

Cuando una formulación más específica mejore la lectura se preferirá a una guarda genérica.

---

## 12. Correspondencia con la materialización UML

El documento se encuentra preparado para construir materialmente el Activity Diagram.

La construcción deberá respetar la siguiente cadena de autoridad y contraste:

`CU-011 / PRC-011 — fuentes responsables`
→
`DA-010 — fuente canónica`
→
`Activity Diagram en Visual Paradigm 17 — materialización`
→
`XMI — evidencia estructural`.

El XMI será evidencia estructural complementaria y no fuente funcional o UML independiente.

---

## 13. Estado de revisión

### 13.1. Estado actual

**Versión 1.2 — Consolidado.** Coordinación de Configuracion cerrada tras contraste XMI y revisión compatible. Las cinco Documentation están aplicadas; sin nuevo cambio de modelo. El cierre anterior conserva su alcance histórico.

### 13.2. Decisiones iniciales establecidas

* existencia del DA justificada;
* fuente principal `CU-011`;
* proceso principal `PRC-011`;
* nivel funcional o conceptual;
* actor funcional principal `Gestor`;
* dos particiones: `Gestor | Sistema`;
* asignación ≠ planificación;
* asignación ≠ utilización efectiva;
* asignación ≠ Desplazamiento;
* Recurso como función contextual;
* adecuación ≠ disponibilidad;
* disponibilidad ≠ compatibilidad;
* candidato válido ≠ Recurso asignado;
* histórico funcional ≠ `Auditoria`;
* liberación condicionada al periodo completo de compromiso;
* ausencia inicial de concurrencia obligatoria;
* y cuatro Resultados funcionales principales.

### 13.3. Cuestiones comprobadas durante la construcción

Durante la materialización se comprobó especialmente:

* si el recorrido de varias necesidades mantiene buena legibilidad;
* si la reutilización del corredor de candidatos evita duplicación sin ocultar la diferencia entre asignación inicial y sustitución;
* si la rama de finalización debe converger con algún tramo común o conservar final propio;
* si la cobertura parcial queda visualmente inequívoca;
* y si las convergencias requieren Merge Nodes adicionales para evitar Control Flows ambiguos.

Estas comprobaciones fueron de representación y no reabrieron por sí mismas las decisiones funcionales de `CU-011`; su resultado quedó integrado en la revisión material y formal posterior.

---

## 14. Guía específica de implementación

**Cambios confirmados — 2026-11-14:** cinco Documentation de condiciones, revisión de asignación previa, condiciones especializadas, reconfirmación e histórico coinciden en texto/HTML. Estructura y guardas conservadas; no requiere modificación adicional.

**Evidencia — 2026-11-14:** fav(1).xmi, SHA-256 94ca8ef2171c1911b180ed792ae944a93fdeacfc6bd7a29a211f72f20f49cf3e, comparado con fav(20261114-191637).xmi. DA-087: 27 nodos, dos particiones, 34 flujos, 16 guardas y 30 descripciones conformes en texto/HTML; un nombre y seis comentarios cambiados. DA-010: 62 nodos, dos particiones, 77 flujos, 36 guardas y 65 descripciones conformes; sólo cinco comentarios cambiados. Tipos/marcadores, pertenencia, extremos semánticos/gráficos y guardas conservados. DA-087 conserva geometría; DA-010 traslada uniformemente figuras y puntos de conectores (-34, -30), sin alterar tamaños o disposición relativa. Imagen DA-087 — Registrar un Buque(2).jpg inspeccionada: decisión nueva completa, ramas sí/no, puentes de cruces, reconocimiento, no confirmación, impedimentos y conservación limitada legibles. No se ha aportado ni exigido otra imagen de DA-010 por esta modificación textual y traslación uniforme.

**Revisión compatible cerrada:** consumo de habilitación por Empresa separado de autorización; configuración esencial no resoluble impide el uso aplicable; revalidación antes de registrar o asignar; otras necesidades y recursos mantienen su tratamiento; ausencia de control no simula cobertura, borra histórico o finaliza compromisos. Contrato CU y descripciones fuente/guía conformes al modelo; fronteras de identidad, disponibilidad, adecuación, asignación y uso conservadas. DS-010 conserva su intercambio de condiciones/reconfirmación; no nuevo mensaje, clase o relación. Estados, versiones, índices y pendientes coordinados. Este cierre no implementa pantallas o validación de datos ni revalida otros diagramas del XMI.


La guía de implementación enlazada conserva exclusivamente el procedimiento material específico de Visual Paradigm 17. La semántica del flujo, los elementos UML, sus nombres, guardas, responsabilidades y descripciones canónicas permanecen bajo autoridad de este documento y de sus fuentes responsables. El modelo editable, las imágenes y el XMI son materializaciones y evidencias de contraste; no constituyen fuentes canónicas independientes.
La construcción material de este Activity Diagram se mantiene en la capa de implementación:

`DA-010-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-010-Implementacion-Visual-Paradigm.md`)

`DA-010` conserva la definición canónica del flujo, actividades, decisiones, guardas, convergencias, particiones, finales, trazabilidad y `Documentation` que corresponda. La guía enlazada y `NOM-004` conservan el procedimiento concreto de materialización, revisión visual, XMI y exportaciones.

## 16. Revisión formal conforme a DA-000

### 16.1. Método de aplicación

Se ha realizado la revisión formal completa de `DA-010` contra los **43 criterios de calidad vigentes** definidos en §19 de `DA-000 — Marco de diagramas de actividad`.

La comprobación combina:

* el presente documento Markdown;
* la representación material revisada en Visual Paradigm 17;
* el JPG final utilizado en la revisión visual;
* la exportación XMI `fav(9).xmi`;
* `CU-011 — Asignar recursos a una actividad`;
* `PRC-011 — Asignar Recursos a una Actividad`;
* RF y RN vigentes identificados por la fuente funcional;
* documentación de dominio y procesos relacionados;
* `NOM-001`, `NOM-002` y `ARQ-000`;
* y el `../README.md` vigente de la familia DA.

El XMI se utiliza como contraste estructural complementario y no como fuente funcional independiente.

### 16.2. Justificación, fuentes y nivel — criterios 1–10

1. **Satisfecho.** Existe una necesidad real que justifica `DA-010`: revisión de asignaciones existentes, corredor iterativo de candidatos, selección, reconfirmación, varias necesidades, cobertura parcial y finalización aportan complejidad de flujo suficiente.
2. **Satisfecho.** La fuente principal está identificada de forma estable como `CU-011 — Asignar recursos a una actividad`.
3. **Satisfecho.** Las fuentes directas y contextuales relevantes están identificadas, incluyendo `PRC-011`, RF, RN, dominio, planificación y Desplazamiento cuando actúan como fronteras o contexto.
4. **Satisfecho.** Los precedentes `DA-004`, `DA-005` y `DA-009` se utilizan únicamente como referencia de representación; no se ha trasladado automáticamente comportamiento histórico o ajeno.
5. **Satisfecho.** El nivel está declarado como **funcional o conceptual**.
6. **Satisfecho.** El nivel es coherente con la madurez documental actual y no anticipa diseño técnico o implementación.
7. **Satisfecho.** Las Actions poseen significado funcional reconocible y expresan responsabilidades del Gestor o del Sistema.
8. **Satisfecho.** La granularidad permite comprender las comprobaciones y decisiones relevantes sin convertir literalmente cada paso de `CU-011` o `PRC-011` en un elemento UML.
9. **Satisfecho.** Cada Action relevante dispone en §14 de `Documentation exacta` suficiente para interpretar su significado.
10. **Satisfecho.** La Documentation se encuentra integrada junto a cada elemento en la guía de construcción y ha sido utilizada durante la materialización.

**Resultado — criterios 1–10 = 10/10 satisfechos.**

### 16.3. Decisiones, guardas y convergencias — criterios 11–20

11. **Satisfecho.** Los Decision Nodes representan condiciones reales del comportamiento: identificación, suficiencia, existencia y validez de asignación, adecuación, disponibilidad, compatibilidad, condiciones aplicables, candidatos, reconfirmación, necesidades, cobertura y finalización.
12. **Satisfecho.** Las decisiones derivan de `CU-011`, `PRC-011` y sus reglas y requisitos aplicables; no se ha introducido una decisión meramente gráfica sin respaldo funcional.
13. **Satisfecho.** Las guardas son semánticas y comprensibles, utilizando `[sí]`, `[no]`, `[mantener]`, `[sustituir]`, `[finalizar]`, `[completa]`, `[parcial]` y `[no consolidable]` según corresponde.
14. **Satisfecho.** No se utilizan identificadores auxiliares como significado visible del comportamiento; los códigos B–H existen únicamente como referencias documentales de construcción.
15. **Satisfecho.** Se representan las alternativas relevantes, incluidas asignación inicial, mantenimiento, sustitución, descarte de candidatos, cobertura parcial, imposibilidad y finalización.
16. **Satisfecho.** Los Merge Nodes materializados representan convergencia de alternativas y reutilización de corredores comunes sin reinterpretar las causas de entrada.
17. **Satisfecho.** No se utilizan `Fork Node` ni `Join Node`, porque no existe concurrencia funcional obligatoria que los justifique.
18. **Satisfecho.** Las convergencias alternativas permanecen diferenciadas de una sincronización concurrente.
19. **Satisfecho.** No se anticipa ningún mecanismo técnico de concurrencia o ejecución paralela.
20. **Satisfecho.** Las dos particiones `Gestor` y `Sistema` aportan claridad suficiente sobre la responsabilidad de las intervenciones externas y las comprobaciones internas.

**Resultado — criterios 11–20 = 10/10 satisfechos.**

### 16.4. Responsabilidades, excepciones y Resultados — criterios 21–30

21. **Satisfecho.** Las particiones expresan responsabilidades funcionales y no implican automáticamente clases, componentes, servicios o capas futuras.
22. **Satisfecho.** `Gestor` se reutiliza con el mismo significado funcional ya establecido; los conceptos del dominio se mantienen como conceptos existentes y no se duplican como actores o particiones.
23. **Satisfecho.** No se inventan actores, clases, servicios ni componentes; Instructor, Alumno, Buque, Vehiculo, Remolque, Documento, Normativa, Configuracion y Auditoria no se convierten artificialmente en particiones.
24. **Satisfecho.** Las excepciones funcionalmente significativas quedan representadas mediante imposibilidad de identificar actividad, necesidad insuficiente, descartes, ausencia de candidatos, pérdida de validez y cobertura no consolidable.
25. **Satisfecho.** No se representa una cancelación como si fuera un fallo; la finalización solicitada de una asignación dispone de recorrido propio y condicionado.
26. **Satisfecho.** La interrupción o imposibilidad de continuar una asignación permanece diferenciada de la finalización ordinaria de una asignación existente.
27. **Satisfecho.** Los cuatro Resultados funcionales se derivan inequívocamente del recorrido: `Asignación gestionada`, `Asignación parcialmente resuelta`, `Asignación no consolidada` y `Asignación finalizada`.
28. **Satisfecho.** Solicitar, identificar, seleccionar o intentar asignar no se interpreta automáticamente como Resultado satisfactorio.
29. **Satisfecho.** El estado efectivo permanece diferenciado del intento: una selección solo produce asignación tras reconfirmación, y una solicitud de finalización no libera el Recurso mientras persista el periodo de compromiso.
30. **Satisfecho.** La trazabilidad y el histórico funcional conservan el significado del Resultado y no lo reinterpretan; `Auditoria` tampoco sustituye dicho histórico.

**Resultado — criterios 21–30 = 10/10 satisfechos.**

### 16.5. Trazabilidad, construcción y correspondencia material — criterios 31–40

31. **Satisfecho.** No aparecen mecanismos técnicos incompatibles con el nivel funcional/conceptual: controladores, servicios, repositorios, endpoints, tablas, transacciones o decisiones de persistencia permanecen fuera.
32. **Satisfecho.** La trazabilidad con `CU-011`, `PRC-011`, RF, RN, dominio, `ARQ-000`, `NOM-001`, `NOM-002` y procesos fronterizos resulta suficiente para interpretar el comportamiento.
33. **Satisfecho.** La guía específica de implementación proporciona junto a cada elemento su tipo UML, nombre, partición, entradas/salidas o guardas cuando corresponden y la `Documentation` canónica repetida de forma controlada.
34. **Satisfecho.** La construcción se organizó progresivamente por bloques A–H y checkpoints funcionalmente significativos, evitando revisiones triviales elemento a elemento.
35. **Satisfecho.** La revisión visual final permite seguir los recorridos principales y laterales sin ambigüedad funcional relevante; las líneas largas de retorno no alteran el significado.
36. **Satisfecho.** No se utilizan Notes UML para sustituir decisiones, acciones, guardas, convergencias o comportamiento que deba representarse estructuralmente.
37. **Satisfecho.** `fav(9).xmi` se ha utilizado como comprobación estructural de elementos, conexiones y Documentation, incluyendo la continuidad de la rama no satisfactoria de `¿Continúa siendo válida la selección?`.
38. **Satisfecho.** La revisión mediante XMI se ha realizado como complemento de la revisión visual del JPG y no como sustitución de esta.
39. **Satisfecho.** El Activity Diagram material representa el comportamiento funcional definido por la fuente canónica después de las correcciones realizadas durante la construcción.
40. **Satisfecho.** La materialización Visual Paradigm/XMI permanece trazable y coherente con la fuente canónica respecto de la estructura revisada.

**Resultado — criterios 31–40 = 10/10 satisfechos.**

### 16.6. Valor documental e inventario — criterios 41–43

41. **Satisfecho.** El diagrama aporta claridad adicional respecto de la especificación textual al hacer visibles las convergencias, el corredor común de candidatos, la iteración de necesidades, la selección y reconfirmación, la cobertura parcial y la finalización condicionada.
42. **Satisfecho.** El identificador `DA-010` y el nombre `Asignar recursos a una actividad` permiten localizar de forma estable el documento y su representación.
43. **Satisfecho.** El `../README.md` de la familia DA incorpora `DA-010` al inventario y refleja su estado vigente `En revisión`.

**Resultado — criterios 41–43 = 3/3 satisfechos.**

### 16.7. Resultado formal de la revisión

La revisión formal completa de los **43 criterios vigentes de `DA-000`** queda concluida.

Resultado acumulado:

* criterios 1–10: **10/10 satisfechos**;
* criterios 11–20: **10/10 satisfechos**;
* criterios 21–30: **10/10 satisfechos**;
* criterios 31–40: **10/10 satisfechos**;
* criterios 41–43: **3/3 satisfechos**.

Por tanto:

**criterios evaluados formalmente = 43/43.**

**criterios satisfechos = 43.**

**criterios que requieren corrección = 0.**

**criterios no aplicables = 0.**

**revisión formal conforme a DA-000 = satisfactoria.**

La superación de la revisión formal no modificó por sí sola el estado documental. Tras ella se realizó la revisión global y transversal final documentada en §17, incluyendo residuos documentales y propagación hacia las fuentes y derivados afectados.
---

## 17. Revisión global, transversal y consolidación

### 17.1. Alcance de la revisión final

Completadas la construcción material, la revisión visual, el contraste mediante XMI y la revisión formal de 43 criterios, se realiza la revisión global y transversal final contra las fuentes responsables activas y los documentos relacionados que pueden verse afectados.

Se han contrastado especialmente:

* `CU-011 — Asignar recursos a una actividad`;
* `PRC-011 — Asignar Recursos a una Actividad`;
* `DOM-002 — Reglas de Negocio del Dominio`;
* los RF y RN de recursos, calendario, Instructor, Normativa y Auditoria referenciados por `CU-011`;
* `CU-010` y `PRC-010` como frontera con planificación;
* `PRC-012` como responsable de Desplazamiento;
* `DA-000`, `NOM-001`, `NOM-002` y `ARQ-000`;
* y el inventario vigente de la familia DA.

### 17.2. Coherencia con CU-011 y PRC-011

La revisión confirma que `DA-010` conserva el objetivo y las fronteras funcionales de sus fuentes:

* `Recurso` continúa siendo una función contextual y no sustituye la naturaleza propia del elemento;
* necesidad, candidato, candidato válido, Recurso seleccionado, Recurso asignado y Recurso efectivamente utilizado permanecen diferenciados;
* adecuación, disponibilidad y compatibilidad se comprueban de forma separada;
* la disponibilidad se evalúa durante el periodo completo de compromiso;
* la selección no consolida por sí misma la asignación;
* las condiciones relevantes se reconfirman antes de asignar;
* una asignación existente puede mantenerse, sustituirse o finalizarse según el recorrido aplicable;
* varias necesidades pueden quedar completa o parcialmente cubiertas;
* una necesidad no cubierta no crea artificialmente una asignación;
* planificación y asignación permanecen diferenciadas;
* Desplazamiento y asignación permanecen diferenciados;
* asignación y utilización efectiva permanecen diferenciadas;
* la liberación solo se produce después de finalizar el periodo completo de compromiso;
* y el histórico funcional no depende exclusivamente de `Auditoria`.

No se identifica contradicción que requiera corregir `PRC-011` ni el comportamiento funcional de `CU-011`.

### 17.3. Coherencia con dominio, RF y RN

El contraste transversal confirma que la representación es compatible con las reglas vigentes de recursos:

* contextualidad de `Recurso`;
* adecuación para la función concreta;
* disponibilidad y compatibilidad;
* temporalidad de la asignación;
* conservación histórica;
* condiciones específicas de Instructor y Buque cuando correspondan;
* compatibilidad entre recursos relacionados;
* tratamiento funcional de Fechas;
* Normativa aplicable;
* y separación entre histórico funcional y `Auditoria`.

`DA-010` no introduce una RN ni un RF nuevo y tampoco redefine las reglas existentes.

Por tanto:

**DA-010 → DOM/RF/RN = sin propagación correctiva pendiente.**

### 17.4. Fronteras con planificación y Desplazamiento

La consulta del contexto de planificación se utiliza exclusivamente para comprobar condiciones relevantes de la asignación.

`DA-010` no crea ni modifica automáticamente la planificación y no absorbe la responsabilidad de `CU-010` o `PRC-010`.

De igual forma, la posible necesidad de Desplazamiento puede afectar al periodo, disponibilidad o compatibilidad, pero `DA-010` no gestiona el Desplazamiento completo ni sustituye a `PRC-012`.

Resultado:

**fronteras planificación/asignación = coherentes.**

**frontera asignación/Desplazamiento = coherente.**

### 17.5. Revisión de residuos documentales

Se han comprobado:

* cabecera y estado documental;
* índice;
* referencias internas;
* formulaciones que describían fases todavía pendientes;
* correspondencia entre §§13, 15 y 16;
* inventario de la familia DA;
* y artefactos temporales de revisión mantenidos en la raíz de Biblioteca.

Las formulaciones de estado se actualizan para reflejar el cierre real de la fase.

Los JPG y XMI utilizados durante la construcción y revisión son evidencias temporales de trabajo y no forman parte de la fuente documental responsable. Una vez concluida la revisión, pueden retirarse de la raíz de Biblioteca sin afectar al modelo mantenido en Visual Paradigm ni al Markdown consolidado.

### 17.6. Propagación

La revisión no descubre una decisión funcional nueva que deba propagarse a `PRC-011`, dominio, RF o RN.

Sí existe una propagación documental hacia `CU-011`: su apartado de próxima actuación debe dejar de presentar `DA-010` como trabajo futuro y pasar a registrar que el Activity Diagram ha sido construido y estabilizado, quedando como siguiente decisión la evaluación independiente del posible Sequence Diagram conforme a `DS-000`.

También deberá actualizarse el `../README.md` de la familia DA para reflejar `DA-010` como consolidado.

### 17.7. Resultado global y transversal

Resultado conjunto:

**revisión material = satisfactoria.**

**revisión formal DA-000 = 43/43 criterios satisfechos.**

**revisión global = satisfactoria.**

**revisión transversal = satisfactoria.**

**correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica = satisfactoria.**

**propagación funcional correctiva = 0.**

**propagación documental = CU-011 + README DA.**

**cuestiones funcionales bloqueantes = 0.**

**cuestiones UML o materiales bloqueantes = 0.**

**residuos documentales bloqueantes = 0.**

### 17.8. Consolidación

Completadas las comprobaciones exigibles y no permaneciendo ninguna cuestión bloqueante:

**DA-010 — Versión 1.0 — Consolidado.**

La consolidación estabiliza la representación vigente de la asignación de recursos. Cualquier evolución posterior deberá responder a una necesidad funcional real y propagarse únicamente a los documentos afectados.

La siguiente actuación del flujo de trabajo es evaluar de forma independiente, conforme a `DS-000`, si `CU-011` y `DA-010` justifican un Sequence Diagram. La existencia de `DA-010` no implica por sí misma que deba crearse dicho DS.

**Fin de DA-010 — Versión 1.0 — Consolidado.**

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
