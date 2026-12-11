# DS-012 — Gestionar la acreditación de un requisito mediante evidencia

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-012 — Gestionar la acreditación de un requisito mediante evidencia.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Gestionar la acreditación de un requisito mediante evidencia |
| **Identificador** | `DS-012` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-25 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Representa la colaboración temporal necesaria para obtener, comprobar y conservar evidencia y determinar un Resultado de acreditación funcionalmente interpretable y trazable. |
| **Documentos relacionados** | `DS-000`, `CU-013`, `DA-012`, `PRC-013`, `PRC-005`, `PRC-014`, `PRC-016`, `NOM-001`, `NOM-002`, `NOM-004`, `ARQ-000` |
| **Dependencias** | Comportamiento funcional definido por `CU-013`, `PRC-013` y `DA-012`, junto con RF, RN y dominio vigentes aplicables |
| **Palabras clave** | acreditación, requisito, evidencia, Gestor, aportante, validación, Resultado, histórico, interacción |

---

## Índice

1. [Propósito](#1-propósito)
2. [Justificación del Sequence Diagram](#2-justificación-del-sequence-diagram)
3. [Nivel y fuentes](#3-nivel-y-fuentes)
4. [Fronteras de la interacción](#4-fronteras-de-la-interacción)
5. [Participantes](#5-participantes)
6. [Orden temporal de alto nivel](#6-orden-temporal-de-alto-nivel)
7. [Catálogo definitivo de mensajes](#7-catálogo-definitivo-de-mensajes)
8. [Alternativas y Combined Fragments](#8-alternativas-y-combined-fragments)
9. [Resultados](#9-resultados)
10. [Criterios de representación](#10-criterios-de-representación)
11. [Correspondencia con la materialización UML](#11-correspondencia-con-la-materialización-uml)
12. [Estado de revisión](#12-estado-de-revisión)
13. [Guía específica de implementación](#13-guía-específica-de-implementación)

---

## 1. Propósito

`DS-012` representa la colaboración temporal necesaria para gestionar la acreditación de un requisito mediante evidencia desde la solicitud o asunción de la gestión hasta la determinación, conservación y devolución de un Resultado.

No reproduce mecánicamente `DA-012`. El Activity Diagram conserva decisiones, retornos y convergencias; `DS-012` expresa quién solicita, aporta, comprueba, conserva o informa cuando existe colaboración temporal relevante.

### 1.1. Documentation UML exacta del diagrama

> Representa la colaboración temporal necesaria para gestionar la acreditación de un requisito mediante evidencia, desde la solicitud o asunción de la gestión y la determinación, obtención y comprobación de la evidencia aplicable hasta la determinación de un Resultado acreditado, no acreditado, pendiente o indeterminado, su conservación histórica y su comunicación al Gestor, manteniendo diferenciadas la acreditación, el reconocimiento, la autorización efectiva y la decisión propia del proceso asociado.

---

## 2. Justificación del Sequence Diagram

La evaluación independiente conforme a §5 de `DS-000`, realizada después de consolidar `DA-012`, resulta positiva.

Existe valor adicional para representar:

* solicitud y aportación del contexto por el `Gestor`;
* determinación y obtención de evidencia;
* posible aportación o validación por un agente externo contextual;
* comprobaciones coordinadas de correspondencia, validez, vigencia, aplicabilidad y suficiencia;
* necesidad de evidencia adicional o subsanación;
* espera o respuesta externa que puede mantener la acreditación pendiente;
* resolución de discrepancias;
* conservación histórica de la acreditación y evidencia utilizada;
* y devolución del Resultado al `Gestor`.

Por tanto:

**necesidad de Sequence Diagram = justificada.**

---

## 3. Nivel y fuentes

### 3.1. Nivel

**Conceptual o de análisis.**

No se introducirán controladores, servicios, repositorios, endpoints, tablas, clases técnicas ni mecanismos concretos de persistencia.

### 3.2. Fuentes

Fuente principal: `CU-013`.

Proceso principal: `PRC-013`.

Fuente gráfica complementaria: `DA-012`.

Fuentes de frontera: `PRC-005`, `PRC-014` y `PRC-016`.

Fuentes transversales: DOM, RF, RN, `DS-000`, `NOM-001`, `NOM-002`, `NOM-004` y `ARQ-000`.

---

## 4. Fronteras de la interacción

Se conservarán expresamente:

**evidencia existente ≠ evidencia válida ≠ evidencia aplicable ≠ evidencia suficiente ≠ acreditación positiva.**

**Documento ≠ evidencia universal.**

**reconocimiento ≠ acreditación.**

**autorización efectiva ≠ validez de evidencia.**

**Resultado de acreditación ≠ decisión completa del proceso asociado.**

**histórico funcional ≠ Auditoria.**

El DS podrá identificar necesidad de reconocimiento, comunicación o autorización sin ejecutar íntegramente los procesos especializados correspondientes.

---

## 5. Participantes

Se establecen inicialmente cuatro responsabilidades/lifelines conceptuales.

### 5.1. `Gestor`

Actor UML canónico reutilizado.

**Documentation del elemento UML**

Se conserva **sin modificación** la `Documentation` propia del Actor UML canónico `Gestor` ya existente en el modelo. La participación específica que desempeña en `DS-012` se expresa mediante los mensajes y responsabilidades definidos en este documento; no se sobrescribe la documentación compartida del Actor para adaptarla a un único diagrama.

### 5.2. `Gestión de la acreditación`

Responsabilidad conceptual coordinadora.

**Documentation exacta**

> Coordina funcionalmente la acreditación del requisito, determina las comprobaciones necesarias, integra la evidencia disponible, mantiene las fronteras con procesos especializados y determina el Resultado sin anticipar una solución técnica de implementación.

### 5.3. `Aportante o validador contextual`

Participante conceptual contextual.

**Documentation exacta**

> Representa, únicamente cuando exista interacción directa, al agente externo que aporta, confirma o valida evidencia necesaria para la acreditación, sin convertir su mera procedencia o condición de emisor en validez automática ni en participación universal.

Esta lifeline podrá corresponder contextualmente a `Alumno`, `Instructor`, `Centro`, `Empresa`, organismo oficial, administración competente, profesional evaluador, entidad formativa, organismo certificador, sistema externo u otro agente justificado.

No representa una nueva clase, Actor UML genérico ni supertipo de los actores existentes.

### 5.4. `Histórico funcional de acreditación`

Responsabilidad conceptual de conservación.

**Documentation exacta**

> Conserva el requisito evaluado, el contexto, el Resultado, la evidencia efectivamente utilizada y las referencias funcionales necesarias para interpretar históricamente la acreditación sin sustituir este significado por Auditoria técnica.

No se crearán lifelines para `Requisito`, `Documento`, `Evidencia`, `Acreditacion`, `AcreditacionEvidencia`, `Fecha`, `Normativa`, `Resultado`, `Auditoria` o `Configuracion` únicamente por ser conceptos o información utilizados durante la interacción.

---

## 6. Orden temporal de alto nivel

La interacción seguirá conceptualmente:

1. solicitud o asunción de la gestión;
2. aportación o confirmación del contexto;
3. entrada en el ciclo de obtención y comprobación mientras exista una condición resoluble y sea posible continuar;
4. determinación de la evidencia necesaria para la iteración;
5. localización de evidencia ya disponible;
6. cuando todavía sea necesaria evidencia o validación adicional, solicitud al `Gestor` para promover su obtención;
7. cuando exista interacción directa con un agente externo contextual, aportación, confirmación o validación de evidencia por dicho agente;
8. comprobación de correspondencia y condiciones aplicables;
9. resolución de discrepancias cuando existan y puedan tratarse dentro de la acreditación;
10. determinación de si resulta necesaria otra iteración;
11. salida del ciclo cuando exista información suficiente para determinar el Resultado o cuando no resulte posible continuar completando la evidencia;
12. determinación de uno de los cuatro Resultados funcionales;
13. confirmación o registro funcional por el `Gestor` cuando corresponda;
14. conservación del histórico funcional;
15. información del Resultado al `Gestor`.

La repetición representa comportamiento funcional real de obtención, subsanación o complementación de evidencia. No representa reintentos técnicos.
---

## 7. Catálogo definitivo de mensajes

### 7.1. M01 — `Solicitar gestión de acreditación`
`Gestor` → `Gestión de la acreditación`

> Solicita gestionar la acreditación de un requisito o hecho dentro de un contexto funcional suficientemente identificable.

### 7.2. M02/R02 — `Solicitar contexto de acreditación` / `Aportar contexto de acreditación`
`Gestión de la acreditación` ↔ `Gestor`

> Solicita al Gestor el contexto que deba aportar o confirmar para interpretar correctamente el requisito y su acreditación.

> Aporta o confirma el contexto conocido por el Gestor sin inventar información todavía no determinable.

### 7.3. M03 — `Determinar evidencia necesaria`
Self-message de `Gestión de la acreditación`.

> Determina qué evidencia puede resultar admisible y necesaria en la iteración conforme al requisito, contexto y reglas aplicables, sin exigir artificialmente soporte documental externo.

### 7.4. M04 — `Localizar evidencia disponible`
Self-message de `Gestión de la acreditación`.

> Localiza evidencia interna, previa o ya conservada que pueda resultar aplicable, sin asumir que su existencia o utilización anterior determine su validez actual.

### 7.5. M05 — `Solicitar promoción de evidencia o validación`
`Gestión de la acreditación` → `Gestor`

> Solicita al Gestor promover la obtención, aportación, confirmación o validación de la evidencia que todavía resulte necesaria dentro de su ámbito de actuación.

### 7.6. M06 — `Aportar, confirmar o validar evidencia`
`Aportante o validador contextual` → `Gestión de la acreditación`

> Aporta, confirma o valida evidencia mediante interacción contextual con el Sistema, sin determinar por sí mismo el Resultado de acreditación ni convertir su participación en obligatoria para toda ejecución.

### 7.7. M07 — `Comprobar evidencia aplicable`
Self-message de `Gestión de la acreditación`.

> Comprueba correspondencia, procedencia, validez, vigencia, ámbito, competencia, Fecha funcional, Normativa, aplicabilidad y suficiencia en la medida en que resulten exigibles al contexto.

### 7.8. M08 — `Resolver discrepancias de evidencia`
Self-message de `Gestión de la acreditación`.

> Resuelve, cuando sea posible conforme a las reglas aplicables, discrepancias entre evidencias sin seleccionar automáticamente la más reciente ni reescribir el significado histórico.

### 7.9. M09 — `Determinar necesidad adicional`
Self-message de `Gestión de la acreditación`.

> Determina si resulta necesaria otra iteración para obtener evidencia complementaria, subsanar, completar una validación, disponer de reconocimiento o resolver otra condición antes de poder concluir válidamente.

### 7.10. M10 — `Determinar Resultado de acreditación`
Self-message de `Gestión de la acreditación`.

> Determina el Resultado funcional como acreditado, no acreditado, pendiente o indeterminado conforme a la evidencia, contexto y reglas disponibles.

### 7.11. M11/R11 — `Solicitar confirmación o registro del Resultado` / `Confirmar o registrar Resultado`
`Gestión de la acreditación` ↔ `Gestor`

> Solicita al Gestor la confirmación o registro que corresponda dentro de su responsabilidad y ámbito autorizado.

> Confirma o registra el Resultado que corresponda sin sustituir las comprobaciones internas del Sistema ni la decisión propia del proceso asociado.

### 7.12. M12/R12 — `Conservar acreditación y evidencia utilizada` / `Acreditación conservada`
`Gestión de la acreditación` ↔ `Histórico funcional de acreditación`

> Solicita conservar el requisito, contexto, Resultado y evidencia efectivamente utilizada con las referencias funcionales necesarias para interpretar históricamente la acreditación.

> Confirma la conservación funcional necesaria para interpretar posteriormente la acreditación sin reducirla a Auditoria técnica.

### 7.13. M13 — `Informar Resultado de acreditación`
`Gestión de la acreditación` → `Gestor`

> Informa el Resultado funcional alcanzado manteniéndolo diferenciado de la consecuencia que corresponda al proceso asociado.
---

## 8. Alternativas y Combined Fragments

La estructura queda cerrada con cuatro Combined Fragments, organizados de la siguiente forma:

### 8.1. `Ciclo de obtención y comprobación de evidencia`

**Operador:** `loop`  
**Guarda:** `[mientras exista condición resoluble y sea posible completar la evidencia]`

Contiene, en este orden:

1. M03 `Determinar evidencia necesaria`;
2. M04 `Localizar evidencia disponible`;
3. `Obtención adicional necesaria` (`opt`);
4. M07 `Comprobar evidencia aplicable`;
5. `Discrepancia entre evidencias` (`opt`);
6. M09 `Determinar necesidad adicional`.

**Documentation exacta**

> Repite la obtención, complementación, subsanación y comprobación de evidencia mientras exista una condición funcional resoluble y sea posible avanzar hacia una conclusión válida, sin representar reintentos técnicos ni forzar una conclusión cuando ya no pueda completarse la información necesaria.

### 8.2. `Obtención adicional necesaria`

**Operador:** `opt`  
**Padre:** `Ciclo de obtención y comprobación de evidencia`  
**Guarda:** `[evidencia o validación adicional necesaria]`

Contiene:

1. M05 `Solicitar promoción de evidencia o validación`;
2. `Aportación o validación externa` (`opt`).

**Documentation exacta**

> Representa la colaboración necesaria para promover la obtención, aportación, confirmación o validación de evidencia adicional cuando la disponible todavía no permite continuar suficientemente la acreditación.

### 8.3. `Aportación o validación externa`

**Operador:** `opt`  
**Padre:** `Obtención adicional necesaria`  
**Guarda:** `[interacción externa contextual producida]`

Contiene:

* M06 `Aportar, confirmar o validar evidencia`.

**Documentation exacta**

> Representa la interacción directa de un agente externo contextualmente justificado cuando aporta, confirma o valida evidencia, sin convertir dicha participación en universal ni atribuir al agente la determinación del Resultado de acreditación.

La ausencia de este fragmento en una ejecución no impide que la evidencia pueda incorporarse por otros mecanismos admitidos.

### 8.4. `Discrepancia entre evidencias`

**Operador:** `opt`  
**Padre:** `Ciclo de obtención y comprobación de evidencia`  
**Guarda:** `[existe discrepancia que requiere tratamiento]`

Contiene:

* M08 `Resolver discrepancias de evidencia`.

**Documentation exacta**

> Representa el tratamiento funcional de una discrepancia entre evidencias cuando esta requiere resolución antes de determinar si puede continuarse, obtenerse evidencia adicional o alcanzarse un Resultado.

### 8.5. `Resultado de acreditación`

**Operador:** `alt`  
**Posición:** después de M10 `Determinar Resultado de acreditación`; fuera del `loop`.

Operandos:

1. `[acreditado]`;
2. `[no acreditado]`;
3. `[pendiente]`;
4. `[indeterminado]`.

Los cuatro operandos permanecen **intencionadamente sin mensajes propios**. Su función es conservar explícitamente la diferencia semántica entre los cuatro Resultados mutuamente excluyentes. Después del `alt`, la interacción común continúa mediante M11/R11, M12/R12 y M13.

**Documentation exacta**

> Expresa los cuatro Resultados funcionales mutuamente excluyentes que puede determinar la acreditación, manteniendo diferenciados acreditado, no acreditado, pendiente e indeterminado sin duplicar las interacciones comunes de confirmación, conservación e información posteriores.

Esta utilización de operandos sin mensajes es intencionada: la guarda expresa el Resultado y las colaboraciones posteriores son comunes a los cuatro recorridos.
---

## 9. Resultados

`DS-012` conservará cuatro Resultados funcionalmente diferenciados:

* `Acreditado`;
* `No acreditado`;
* `Pendiente`;
* `Indeterminado`.

Ninguno sustituye la decisión funcional completa del proceso asociado.

---

## 10. Criterios de representación

* No crear participantes técnicos prematuros.
* No convertir conceptos del dominio en lifelines sin responsabilidad dinámica.
* Utilizar replies conceptuales únicamente para respuestas directas.
* Utilizar self-messages solo cuando la actuación interna sea temporalmente relevante.
* No traducir cada Decision Node de `DA-012` a un Combined Fragment.
* Mantener denominaciones humanas para Combined Fragments; códigos auxiliares solo en documentación/guía.
* Conservar la participación externa como contextual, no universal.
* No convertir `Aportante o validador contextual` en un nuevo Actor UML canónico.

---

## 11. Correspondencia con la materialización UML

El modelo editable de Visual Paradigm 17 conservará la materialización UML.

Este documento conserva la definición canónica independiente de herramienta. XMI e imágenes serán evidencias de contraste, no fuentes funcionales.

La construcción material deberá seguir `NOM-004` y la guía específica de implementación de `DS-012`.

---

## 12. Estado de revisión

`DS-012` queda en:

**Versión 1.0 — Consolidado.**

La estructura definitiva de participantes, mensajes, replies, self-messages, Combined Fragments, guardas, anidamiento, Resultados y `Documentation` fue construida en Visual Paradigm 17 y contrastada materialmente mediante representación visual y XMI.

La revisión material final confirma:

* cuatro participantes y orden horizontal correcto;
* reutilización del Actor canónico `Gestor`;
* ausencia de un Actor UML genérico para `Aportante o validador contextual`;
* mensajes M01–M13 y replies R02/R11/R12 con origen, destino y tipo coherentes;
* self-messages únicamente en `Gestión de la acreditación`;
* `loop` `Ciclo de obtención y comprobación de evidencia`;
* `opt` anidados `Obtención adicional necesaria`, `Aportación o validación externa` y `Discrepancia entre evidencias`;
* `alt` `Resultado de acreditación` con `[acreditado]`, `[no acreditado]`, `[pendiente]` e `[indeterminado]`;
* continuación común posterior mediante M11/R11, M12/R12 y M13;
* conservación histórica separada de `Auditoria`;
* ausencia de clases o componentes técnicos prematuros;
* y correspondencia suficiente entre fuente canónica, guía y materialización.

La revisión transversal final contra `DS-000`, `NOM-001`, `NOM-002`, `NOM-004`, `ARQ-000`, `CU-013`, `DA-012`, `PRC-013`, RF/RN y dominio vigentes no identifica bloqueadores funcionales, UML, documentales o de trazabilidad.

**Correcciones materiales pendientes = 0.**

**Propagación funcional correctiva pendiente = 0.**
---

## 13. Guía específica de implementación

Se preparará:

`DS-012-Implementacion-Visual-Paradigm.md`

La guía deberá permitir construir el diagrama por bloques amplios, incluir junto a cada elemento su `Documentation` exacta y mantener nombres humanos como referencia principal.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
