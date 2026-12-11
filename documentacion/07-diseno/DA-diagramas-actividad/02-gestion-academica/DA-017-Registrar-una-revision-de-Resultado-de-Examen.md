# DA-017 — Registrar una revisión de Resultado de Examen

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-017 — Registrar una revisión de Resultado de Examen.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-017 — Registrar una revisión de Resultado de Examen |
| **Identificador** | `DA-017` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-29 |
| **Última revisión** | 2026-11-15 |
| **Descripción** | Define decisiones y alternativas del registro de una revisión de Resultado o dato evaluativo previo. |
| **Documentos relacionados** | `CU-018` · `CU-017` · `DA-000` · `RF-000` · `DOM-002` · `DOM-003` |
| **Dependencias** | `CU-018` · `DA-000` · `RF-EVA-008` · `RN-EVA-013` |
| **Palabras clave** | Examen, revisión, rectificación, evolución, antecedente, actividad |

---

## Índice

1. [1. Propósito y frontera](#1-propósito-y-frontera)
2. [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
3. [3. Ramas, convergencias y trazabilidad](#3-ramas-convergencias-y-trazabilidad)
4. [4. Revisión y estado](#4-revisión-y-estado)
5. [5. Coordinación de Configuracion — preparación contrastada](#5-coordinación-de-configuracion--preparación-contrastada)
- [6. Cierre de coordinación de Configuracion](#6-cierre-de-coordinación-de-configuracion)

---

**Coordinación de Configuracion — Consolidada:** comentarios N03/N12/N17/N20 confirmados en fav(9).xmi, con 27 descripciones/HTML conformes y estructura conservada. Cierre material y revisión compatible en §6; sin correcciones pendientes de esta coordinación.

## 1. Propósito y frontera

Representar el registro de una actuación acreditada sobre un antecedente existente. El diagrama no tramita una alegación pendiente ni decide una calificación por cuenta del organismo competente. La confirmación sin cambio y la rectificación son alternativas del mismo objetivo. Los hechos de otras participaciones se preservan y el registro no crea un nuevo intento.

**Nivel:** funcional o conceptual. **Particiones:** Gestor y Sistema. Los códigos de paso son auxiliares de construcción y quedan fuera de nombres y Documentation UML.

**Documentation del diagrama:** Representa el registro de una revisión acreditada de un antecedente evaluativo de Examen, comprobando procedencia, duplicación y coherencia y conservando la confirmación o rectificación y su evolución sin generar otro intento.

**Documentation de Gestor:** Representa a quien solicita, aporta y confirma el registro de una revisión acreditada dentro de su ámbito de autorización efectiva.

**Documentation de Sistema:** Representa las comprobaciones y la conservación trazable de la revisión y su efecto sobre el antecedente evaluativo.

## 2. Nodos y recorrido canónico

| Paso | Partición y tipo | Nombre visible | Documentation exacta | Salida |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Comienza el registro de una revisión acreditada de un antecedente evaluativo de Examen. | N02 |
| N02 | Gestor · Action | Solicitar registro de revisión | El Gestor identifica la participación y el elemento evaluativo afectado y solicita registrar la actuación de revisión. | N03 |
| N03 | Sistema · Action | Recuperar antecedente y revisiones | Recupera el Resultado o dato previo, su evolución y las condiciones evaluativas y de seguimiento aplicadas al antecedente. Resuelve la Configuracion pertinente para registrar la revisión en la Empresa, diferenciándola del contexto histórico; la modalidad actual no reescribe el hecho ni determina su calificación. | N04 |
| N04 | Gestor · Action | Indicar actuación y efecto acreditado | El Gestor aporta la actuación, Fecha, procedencia, motivo y soporte necesarios, indicando confirmación o rectificación acreditada. | N05 |
| N05 | Sistema · Decision Node | ¿Está autorizada la actuación? | Comprueba la autorización efectiva para registrar esta actuación sobre el antecedente indicado. | [sí] N06; [no] N22 |
| N06 | Sistema · Decision Node | ¿Coincide el contexto del antecedente? | Comprueba que el antecedente general, de módulo o materia pertenece al AlumnoActa y la participación de origen de la revisión. | [sí] N07; [no] N22 |
| N07 | Sistema · Decision Node | ¿Es suficiente la fuente? | Comprueba que la fuente permite acreditar la actuación, su procedencia y el efecto sobre el dato evaluativo. | [sí] N08; [no] N22 |
| N08 | Sistema · Action | Buscar revisión equivalente | Busca la misma actuación de revisión en el contexto individual y ámbito afectados para evitar duplicaciones. | N09 |
| N09 | Sistema · Decision Node | ¿Existe la misma revisión? | Distingue actuación idéntica conservada, discrepancia respecto de la misma actuación y ausencia de registro anterior. | [idéntica] N10; [discrepante] N22; [ausente] N11 |
| N10 | Sistema · Action | Informar de revisión existente | Comunica la existencia de la actuación idéntica ya conservada sin crear otra revisión ni cambiar su efecto. | N24 |
| N11 | Sistema · Action | Preparar evolución documentada | Relaciona el antecedente afectado, la actuación y el efecto acreditado con las revisiones anteriores que sean relevantes. | N12 |
| N12 | Sistema · Decision Node | ¿Es reconstruible la evolución? | Comprueba que pueden determinarse el antecedente, su contexto histórico y el efecto acreditado con condiciones suficientes para este registro. Una Configuracion esencial inválida o no resoluble y la falta de condiciones necesarias impiden afirmar una evolución reconstruible; no se suplen con la modalidad actual ni con el dato recibido más tarde. | [sí] N13; [no] N22 |
| N13 | Sistema · Decision Node | ¿Confirma o rectifica el dato previo? | Distingue confirmación del dato anterior y rectificación acreditada según la actuación que se registra. | [confirma] N14; [rectifica] N15 |
| N14 | Sistema · Action | Preparar confirmación del dato previo | Prepara la conservación de una revisión que confirma el antecedente sin inventar una modificación académica. | N16 |
| N15 | Sistema · Action | Preparar rectificación acreditada | Prepara la relación entre dato anterior y posterior respaldada por la fuente sin destruir el antecedente ni inventar una calificación. | N16 |
| N16 | Sistema · Merge Node | Reunir efectos de revisión | Reúne las alternativas de confirmación y rectificación antes de comprobar la coherencia del efecto. | N17 |
| N17 | Sistema · Decision Node | ¿Es coherente el efecto evaluativo? | Comprueba la compatibilidad del efecto con los niveles evaluativos y condiciones aplicables al hecho revisado y con su evolución acreditada. El seguimiento sólo general no exige parciales ficticios; cambiar la modalidad de Empresa no elimina un antecedente parcial ni su exigencia histórica. La Configuracion no rebaja condiciones de la evaluación ni sustituye autorización. | [sí] N18; [no] N22 |
| N18 | Sistema · Action | Presentar revisión verificada | Presenta al Gestor la actuación, el antecedente, la participación de origen y el efecto comprobado para confirmar el registro. | N19 |
| N19 | Gestor · Action | Confirmar registro de revisión | El Gestor confirma la actuación y el efecto verificados para su conservación trazable. | N20 |
| N20 | Sistema · Action | Conservar revisión y evolución | Conserva la actuación con identidad propia, dato previo y posterior, origen, Fechas, soporte y condiciones aplicadas suficientes para reconstruir la revisión. Preserva la distinción entre contexto histórico y Configuracion utilizada en este registro, sin recalcular Resultados por cambios de modalidad ni crear otro intento. | N21 |
| N21 | Sistema · Action | Comunicar revisión registrada | Comunica la actuación conservada y su efecto sin afirmar situación académica global ni obtención del Titulo. | N24 |
| N22 | Sistema · Merge Node | Reunir impedimentos | Reúne los rechazos de autorización, contexto, fuente, discrepancia, evolución y coherencia como alternativas sin concurrencia. | N23 |
| N23 | Sistema · Action | Comunicar impedimento | Comunica la causa que impide registrar una evolución válida sin alterar los antecedentes conservados. | N24 |
| N24 | Sistema · Activity Final Node | Fin | Concluye la actuación con revisión registrada, existencia informada o impedimento comunicado. | — |

## 3. Ramas, convergencias y trazabilidad

Reunir efectos de revisión es un Merge Node con dos entradas alternativas. Reunir impedimentos reúne seis rechazos: autorización, contexto, fuente, discrepancia, evolución y coherencia. No se representan sincronizaciones concurrentes. Las guardas pertenecen a los Control Flows salientes de decisiones. La actuación idéntica llega al final tras informar, sin conservación duplicada.

La evolución se comprueba respecto del antecedente afectado, no por igualdad automática con el último dato recibido. Una recepción tardía exige interpretar la secuencia acreditada antes de aplicar su efecto. Cada recorrido mantiene el ámbito general, módulo o materia y su participación de origen. Una fuente común para varios alumnos se usa en actuaciones individuales, sin una nueva participación ni fusionar antecedentes.

Fuentes principales: CU-018, RF-EVA-008, RN-EVA-013 y DOM-003 §8.30. RF-EVA-007 y RN-EVA-011/012 justifican origen e histórico; DOM-003 §§8.19–8.22 sustenta coherencia entre niveles.

## 4. Revisión y estado

El DA se justifica por las decisiones de procedencia, duplicación, evolución y efecto con o sin cambio, y por el rechazo que preserva antecedentes. La guía específica presenta construcción secuencial con nombres, Documentation y extremos junto a cada elemento.

**Contraste material cerrado el 2026-09-30:** imagen de DA-017 revisada y XMI corregido `fav(20260929-225832).xmi`. Coinciden los 24 nodos, sus tipos, nombres y Documentation, las dos particiones con sus pertenencias, los 31 Control Flows con extremos y guardas, y la Documentation del diagrama y particiones. La omisión de «Comunicar impedimento» detectada en `fav(20260929-225114).xmi` está subsanada. Los dos elementos de convergencia son Merge Node y las siete decisiones conservan sus alternativas. No se requieren cambios materiales adicionales.

**Revisión documental formal de 2026-09-30 — DA-000 §19:** se han evaluado los 43 criterios según su aplicabilidad.

| Criterios | Comprobación y resultado |
| --- | --- |
| 1–8 | Necesidad real por duplicación, evolución y efecto con o sin cambio; CU-018 como fuente principal; RF, RN y DOM como fuentes directas; nivel funcional o conceptual y granularidad coherentes. Conforme; no se utiliza una fuente histórica para introducir comportamiento. |
| 9–15 | Documentation exacta en los 24 nodos; decisiones y guardas semánticas justificadas; confirmación, rectificación, duplicado y rechazo representados. Códigos auxiliares fuera de nombres y descripciones UML. Conforme. |
| 16–23 | Dos Merge Nodes para alternativas y particiones Gestor/Sistema por responsabilidad; no hay concurrencia ni componentes técnicos inventados. Conforme; Fork y Join no aplicables. |
| 24–30 | Rechazos reúnen impedimentos sin modificar antecedentes. Registro, duplicado e impedimento diferenciados; no se confunde intención con efecto. No hay cancelación o interrupción específica confirmada ni fallo transversal definido que requiera otra rama; esos supuestos no se inventan. Conforme según el alcance actual. |
| 31–34 | Independencia técnica y trazabilidad a CU-018, RF-EVA-008, RN-EVA-013 y DOM-003 §8.30; guía secuencial con tipo, partición, Documentation y extremos junto al elemento. Conforme. |
| 35–40 | Imagen legible con alternativas y convergencias identificables; XMI confirma estructura y Documentation, sin sustituir revisión visual. Fuente y materialización representan el mismo comportamiento. Conforme; no se necesitan notas UML para sustituir estructura. |
| 41–43 | El DA aclara la evolución y los recorridos; identidad estable e inventario actualizado. Conforme. |

Contraste transversal con NOM-001, NOM-002, NOM-004 y ARQ-000: separación de definición y operación de herramienta, metadatos e índices completos, autoridad canónica y evolución trazable. No se introducen clases técnicas, mecanismo físico de versionado ni nuevos actores. La falta de DS adicional no impide el cierre del DA.

**Estado: 1.0 — Consolidado.** Revisión documental y contraste material cerrados.


## 5. Coordinación de Configuracion — preparación contrastada

CU-018 1.1 concreta modalidad por uso y separación del contexto histórico. La guía DA 1.1 incorpora cada texto completo junto a los pasos 03/12/17/20. No se crean parámetros, nodos, aristas o guardas. Se mantienen 24 nodos, dos particiones y 31 flujos. N12/N17 conservan sus salidas de impedimento para insuficiencia del contexto o incoherencia, sin añadir una decisión de autorización a un nodo de conservación. La garantía técnica de conservar condiciones coherentes y evitar cambios concurrentes sigue pendiente antes de ejecución real; no se simula con una rama inexistente.

Revisión documental compatible: sólo general, parcial histórico con modalidad actual final, nueva modalidad detallada, configuración esencial inválida y fuente insuficiente coherentes con CU-018. Contraste final de cuatro textos/HTML y conservación de estructura confirmado en §6. No hace falta otro JPG: la geometría permanece intacta.


## 6. Cierre de coordinación de Configuracion

**Situación vigente — 2026-11-15:** coordinación de Configuracion en CU-018/DA-017 cerrada: fav(9).xmi confirma cuatro comentarios actualizados y **27 descripciones/HTML conformes**. Se conservan 24 nodos, dos particiones, 31 flujos, guardas, pertenencias y geometría. CU/DA y guías 1.2 Consolidados; DC-002 1.17 coordina consumo. Sin cambios adicionales necesarios en Visual Paradigm. Inventario §26.693; plan §219.

**Evidencia material:** fav(9).xmi, libfile_fa99db9441b481918523b4843fccdf6f, SHA-256 6aebca00d31d63c4904fd65bdc92cf5d1771683bb272cb2128b450fd57119934, sólo leído. Comparado con fav(8).xmi: las únicas modificaciones de elementos semánticos son las cuatro Documentation previstas; las dos decisiones actualizan también su metadato técnico pmLastModified. No cambian perfiles o pertenencias de nodos, particiones y flujos, extremos o guardas. 27/27 descripciones conformes en texto/HTML: 24 nodos, dos particiones y diagrama. Geometría y sujetos de la vista conservados; no se necesita otra imagen por comentarios sin cambio gráfico. No se afirma recepción de nuevo JPG. Las 89 clases y 313 asociaciones del modelo conservan íntegramente su serialización respecto de la base.

**Revisión compatible:** CU-018 y DA-017/guía coinciden en contexto histórico distinto de Configuracion de registro actual, suficiencia de condiciones, sólo general sin parciales ficticios y antecedente parcial preservado aunque cambie la modalidad. Se mantienen autorización, fuente, objetivo individual, duplicidad, confirmación y rectificación; registrar no genera una decisión oficial ni una nueva participación. Los textos y efectos documentados no acreditan implementación de validadores, concurrencia, conservación recuperable o aplicación técnica.

Revisados propósito, alcance, estructura, coherencia interna/externa, fuentes, rutas, dependencias, terminología, pendientes, ejemplos, estado, versión, fecha, trazabilidad, normas y ubicación activa conforme a ARQ-000 §21.18; representación y guía contrastadas conforme a DA-000/NOM-004 en el alcance modificado. Bases ya Consolidadas: cierre de coordinación compatible, sin simular otra primera consolidación. Se conserva la evidencia histórica; no se reauditan diagramas ajenos ni se declara implementado el sistema.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
