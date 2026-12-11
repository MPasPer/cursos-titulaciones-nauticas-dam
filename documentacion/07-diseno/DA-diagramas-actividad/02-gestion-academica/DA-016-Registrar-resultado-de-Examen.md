# DA-016 — Registrar resultado de Examen

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-016 — Registrar resultado de Examen.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-016 — Registrar resultado de Examen |
| **Identificador** | `DA-016` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Coordinación de Configuracion** | Cerrada — contraste material y revisión compatible conformes |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-29 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Representa las decisiones de procedencia, nivel evaluativo, duplicación y coherencia en el registro inicial de un Resultado de Examen. |
| **Documentos relacionados** | `CU-017` · `CU-016` · `DA-000` · `RF-000` · `DOM-002` · `DOM-003` |
| **Dependencias** | `CU-017` · `DA-000` · `RF-EVA-003/007/008` · `RN-EVA-011/012/013` |
| **Palabras clave** | Examen, Resultado, participación de origen, nivel evaluativo, duplicación |

---

**Situación vigente — 2026-11-14:** coordinación de Configuracion de CU-017/DA-016 y CU-047/DA-046 cerrada tras confirmar fav(20261114-191637).xmi: seis comentarios corregidos y **54 descripciones conformes en texto/HTML**. DA-016 conserva 26 nodos/34 flujos/15 guardas; DA-046, 22 nodos/26 flujos/10 guardas. Fuentes CU/DA y guías DA **1.2 Consolidadas**, revisión compatible cerrada; sin otro cambio de Visual Paradigm. Siguiente: coordinar recursos/economía y delimitar registro de combustible. Inventario §26.655; plan §181.

## Índice

1. [1. Propósito y frontera](#1-propósito-y-frontera)
2. [2. Construcción secuencial de nodos](#2-construcción-secuencial-de-nodos)
3. [3. Control de ramas y convergencias](#3-control-de-ramas-y-convergencias)
4. [4. Revisión](#4-revisión)

---

## 1. Propósito y frontera

Representar el registro inicial solicitado por el Gestor para una participación individual de Examen. El Gestor es el Actor actual correspondiente al anterior Personal de gestión, confirmado por el responsable del proyecto para el registro manual. La fuente externa se representa como procedencia del dato, sin crear otro Actor. No se modelan la revisión y rectificación de un Resultado previo, la determinación de situación académica, el cierre del Acta ni la obtención del Titulo.

**Nivel:** funcional o conceptual. **Particiones:** `Gestor` y `Sistema`. Los códigos `N01`–`N26` solo ayudan a construir el diagrama; no son nombres ni descripciones UML.

**Documentation del Activity Diagram:** Representa el registro inicial de un Resultado de Examen en el nivel evaluativo aplicable, comprobando procedencia, duplicación y coherencia y conservando su vínculo con la participación de origen sin sustituir antecedentes válidos.

**Documentation de Gestor:** Representa la intervención de quien solicita, aporta y confirma el registro manual de un Resultado de Examen en su ámbito de autorización efectiva.

**Documentation de Sistema:** Representa la comprobación de procedencia y coherencia, la conservación del Resultado con su origen y la comunicación del desenlace.

## 2. Construcción secuencial de nodos

**Documentation confirmada — 2026-11-14:** el texto de este elemento coincide en texto y HTML con el XMI actualizado; sin modificación adicional de nombre, tipo, partición, flujos o guardas.

Crear los nodos en el orden de la tabla. Cada salida señala el destino por referencia auxiliar; la guía de Visual Paradigm expresa también su nombre visible exacto junto al paso. Copiar la Documentation sin anteponer códigos internos.

| Paso | Partición y tipo | Nombre visible | Documentation del nodo | Salida |
| --- | --- | --- | --- | --- |
| N01 | — · Initial Node | Inicio | Comienza la actuación de registro de un Resultado de Examen. | N02 |
| N02 | Gestor · Action | Solicitar registro de Resultado | El Gestor identifica la participación individual y solicita registrar un Resultado recibido o acreditado. | N03 |
| N03 | Sistema · Action | Recuperar participación y antecedentes | El Sistema recupera el AlumnoActa, la convocatoria efectiva, la estructura evaluativa, los Resultados anteriores relevantes y la Configuracion efectiva de la Empresa para la modalidad de registro, sin sustituir antecedentes por valores actuales. | N04 |
| N04 | Gestor · Action | Indicar Resultado y procedencia | El Gestor indica el Resultado, su fuente, Fecha funcional y ámbito evaluativo aplicable. | N05 |
| N05 | Sistema · Decision Node | ¿Está autorizada la actuación? | Comprueba la autorización efectiva del Gestor para este registro concreto. | [sí] N06; [no] N24 |
| N06 | Sistema · Decision Node | ¿Es suficiente la procedencia? | Comprueba que la fuente acredita la atribución del Resultado a la participación y al hecho evaluativo indicados. | [sí] N07; [no] N24 |
| N07 | Sistema · Decision Node | ¿Corresponde el ámbito al Examen? | Comprueba la correspondencia entre AlumnoActaConvocatoria, estructura y nivel evaluativo aplicable, incluida la modalidad permitida por la Configuracion de Empresa. Una modalidad esencial no resoluble o incompatible impide el registro; no cambia la estructura del Examen para aceptarla. | [sí] N08; [no] N24 |
| N08 | Sistema · Action | Buscar hecho evaluativo equivalente | Busca un registro del mismo hecho en la participación de origen sin confundirlo con otro intento o convocatoria. | N09 |
| N09 | Sistema · Decision Node | ¿Existe el mismo hecho? | Distingue un registro idéntico, un Resultado diferente para el mismo hecho y la ausencia de registro previo. | [idéntico] N10; [diferente] N11; [ausente] N12 |
| N10 | Sistema · Action | Informar de Resultado existente | Comunica que el mismo Resultado ya está conservado con procedencia válida sin crear un duplicado. | N26 |
| N11 | Sistema · Action | Identificar necesidad de revisión | Identifica que un Resultado diferente para el mismo hecho exige una actuación de revisión o rectificación con trazabilidad propia. | N24 |
| N12 | Sistema · Action | Determinar detalle exigible | Determina el detalle exigible según la modalidad configurada compatible con la evaluación. Sólo resultado final no exige módulos o materias que no correspondan; el control detallado exige sus datos aplicables, sin convertir omisiones en valoración desfavorable. | N13 |
| N13 | Sistema · Decision Node | ¿Qué nivel evaluativo corresponde? | Selecciona Resultado general, módulos, materias o combinación compatible según la modalidad configurada, la estructura y la fuente aplicables. La elección no inventa resultados parciales, reglas de agregación o superación del conjunto. | [general] N14; [módulos] N15; [materias] N16; [combinado] N17 |
| N14 | Sistema · Action | Preparar Resultado general | Prepara únicamente el Resultado general cuando es suficiente y está acreditado. | N18 |
| N15 | Sistema · Action | Preparar Resultados por módulos | Prepara los Resultados de módulos evaluados que exige la estructura aplicable. | N18 |
| N16 | Sistema · Action | Preparar Resultados por materias | Prepara los Resultados de materias evaluadas que exige la estructura aplicable. | N18 |
| N17 | Sistema · Action | Preparar niveles combinados | Prepara los niveles simultáneos acreditados que deben guardar coherencia sin crear detalle ficticio. | N18 |
| N18 | Sistema · Merge Node | Reunir niveles evaluativos | Reúne los recorridos alternativos de nivel para comprobar la compatibilidad del conjunto. | N19 |
| N19 | Sistema · Decision Node | ¿Son coherentes los Resultados? | Comprueba la coherencia exigible entre niveles y antecedentes sin sustituir Resultados de otras convocatorias. | [sí] N20; [no] N24 |
| N20 | Sistema · Action | Presentar Resultado verificado | Presenta al Gestor el Resultado concreto y su procedencia para confirmar el registro. | N21 |
| N21 | Gestor · Action | Confirmar registro | El Gestor confirma el registro del hecho evaluativo verificado. | N22 |
| N22 | Sistema · Action | Conservar Resultado y origen | Conserva el Resultado con su ámbito, Fecha, fuente y vínculo inequívoco a la participación de origen, preservando el historial. | N23 |
| N23 | Sistema · Action | Comunicar Resultado registrado | Comunica el registro y su contexto sin inferir superación global, cierre de Acta ni obtención del Titulo. | N26 |
| N24 | Sistema · Merge Node | Reunir impedimentos | Reúne alternativas que impiden el registro inicial sin sincronizar actividades concurrentes. | N25 |
| N25 | Sistema · Action | Comunicar impedimento | Comunica la causa de rechazo sin alterar Resultados válidos conservados ni generar otro intento. | N26 |
| N26 | — · Activity Final Node | Fin | Concluye la actuación con el Resultado registrado, la existencia informada o el impedimento comunicado. | — |

## 3. Control de ramas y convergencias

Las guardas pertenecen a los Control Flows salientes de las decisiones. `Reunir niveles evaluativos` recibe cuatro recorridos excluyentes; `Reunir impedimentos` reúne rechazos de autorización, fuente, ámbito, discrepancia de un hecho previo e incoherencia. Ambos son **Merge Node**, nunca Join Node. El Resultado idéntico ya registrado termina tras informar de su existencia; la divergencia se remite a revisión y comunica el impedimento para este registro inicial. Las salidas finales de éxito, duplicado idéntico e impedimento llegan separadas al Activity Final Node.

## 4. Revisión

El DA aporta valor por las decisiones de nivel, procedencia, duplicación y coherencia justificadas por `CU-017`, `RF-EVA-003/007/008`, `RN-EVA-011/012/013` y `DOM-003 §§8.19–8.22`. El orden material y la Documentation exacta están en `DA-016-Implementacion-Visual-Paradigm.md`.

**Estado 1.0 — Consolidado.** La imagen y `fav(20260929-203141).xmi` confirman 26 nodos, dos particiones, 34 flujos, extremos y guardas. Las descripciones coinciden con la fuente canónica. Las dos convergencias representan alternativas, sin concurrencia. El nodo inicial se exporta sin nombre visible, conservando su Documentation. El contraste material y la revisión documental quedan cerrados. La procedencia oficial se comprueba durante cada actuación, conforme a CU-017.

## 5. Comprobación documental del recorrido

Revisión realizada el 2026-09-29 conforme a los 43 criterios de `DA-000 §19`, contrastando el alcance de CU-017 con `RF-EVA-003/007/008`, `RN-EVA-011/012/013` y `DOM-003 §§8.19–8.22`.

| Criterios de DA-000 §19 | Resultado y evidencia |
| --- | --- |
| 1–6 | Necesidad y fuente principal CU-017 identificadas; nivel funcional compatible con la madurez del caso. El histórico es apoyo y el Gestor está confirmado por el responsable del proyecto. |
| 7–15 | Acciones, decisiones, guardas, excepciones y granularidad comprensibles; cada nodo tiene Documentation. Los identificadores de construcción quedan fuera de nombres y descripciones UML. |
| 16–23 | Dos convergencias de alternativas, sin concurrencia; particiones Gestor y Sistema representan responsabilidades funcionales y no clases. |
| 24–30 | Duplicado idéntico, necesidad de revisión e impedimento diferenciados del registro efectuado. No se añade cancelación o interrupción como comportamiento obligatorio sin fuente; no se modela un protocolo técnico de recuperación. |
| 31–34 | Sin mecanismos técnicos anticipados; trazabilidad suficiente y guía secuencial con descripciones y extremos junto a cada paso. |
| 35–40 | Imagen y XMI revisados conjuntamente; 26 nodos y 34 flujos, descripciones, guardas y extremos coincidentes con la fuente canónica. |
| 41–43 | El diagrama aclara los niveles y desenlaces, conserva identidad documental y figura en el inventario de familia. |

En `Buscar hecho evaluativo equivalente` y `¿Existe el mismo hecho?`, la equivalencia se evalúa dentro de la participación y del ámbito concreto: Resultado general, módulo o materia. Un Resultado inicial de otro módulo o materia sigue la rama [ausente] cuando sea aplicable; una valoración distinta del mismo hecho y ámbito sigue [diferente]. Esta precisión conserva los nodos, sus nombres y Documentation y los 34 flujos ya contrastados. No exige cambios en Visual Paradigm.

**Resultado:** coherencia documental del recorrido comprobada; contraste material cerrado. La revisión final de CU-017, las convenciones semánticas de NOM-002, los criterios de materialización de NOM-004 y la separación documental de ARQ-000 no revelan discrepancias pendientes en este alcance. Estado 1.0 — Consolidado conforme a NOM-001.

**Coordinación cerrada — 2026-11-14:** 29 Documentation conformes en texto/HTML —diagrama, dos particiones y 26 nodos—; 34 flujos y 15 guardas conformes a la fuente. Los 4 comentarios previstos coinciden; no falta otro comentario o conexión. **1.2 — Consolidado**, sin reconstrucción ni exportación adicional requerida.

**Evidencia leída sin modificar:** fav(20261114-191637).xmi, SHA-256 746677839d477db2457954891efe996862a306f367f31ea9d48c80eed6e24bef. Comparación con fav(20261114-173623).xmi en los dos DA: sólo cambian los seis comentarios previstos; nodos, tipos/marcadores, pertenencia, extremos, guardas y disposición de figuras/conectores conservados. El exportador actualiza metadatos de lienzo/referencia de partición; no son cambios de recorrido o disposición. Las imágenes ya revisadas conservan su alcance visual; no se exige otra imagen por esta corrección sólo de Documentation.

**Revisión compatible del alcance:** propósito y frontera conservados; modalidad y detalle coherentes con CU-017 y su combinación compatible, o habilitación individual separada de permisos conforme a CU-047; descripciones fuente/guía idénticas, tipos y decisiones coherentes, datos condicionales sin hechos ficticios, histórico y resultados preservados. Referencias a DC-002 y DOM-004, índices, estados, versiones, fechas y pendientes coordinados. El cierre no implementa validadores o pantallas ni revisa por arrastre otros diagramas del XMI.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
