# DA-049 — Mantener la adscripción de un Centro a una Empresa

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-049 — Mantener la adscripción de un Centro a una Empresa.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-049 — Mantener la adscripción de un Centro a una Empresa |
| **Identificador** | DA-049 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-13 |
| **Descripción** | Representa el mantenimiento de la adscripción organizativa opcional de un Centro a una Empresa, diferenciando autorización, contexto suficiente, propuesta admisible, equivalencia, confirmación, revalidación y conservación exigible, sin alterar participaciones académicas anteriores. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-011 · CU-049 · CU-050 · DA-049 |
| **Dependencias** | RF-CEN-001 · RN-CEN-001 · RN-CEN-002/003 y RF-CEN-002/003 como fronteras · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §7.2 y §§7.3–7.8 como fronteras |
| **Palabras clave** | Centro, Empresa, adscripción opcional, relación organizativa, Tipo, confirmación, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión material y corrección de responsabilidad pendiente](#41-revisión-material-y-corrección-de-responsabilidad-pendiente)
  - [4.2. Cierre material tras corrección de responsabilidad](#42-cierre-material-tras-corrección-de-responsabilidad)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-050](../../../05-casos-uso/CU-08-recursos-logistica/CU-050-Mantener-la-adscripcion-de-un-Centro-a-una-Empresa.md).

**Documentation exacta del diagrama:**

> Representa el mantenimiento de la adscripción organizativa opcional de un Centro a una Empresa, diferenciando autorización, contexto suficiente, propuesta admisible, equivalencia, confirmación, revalidación y conservación exigible, sin alterar participaciones académicas anteriores.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa situación organizativa de Centro y confirma o no confirma una propuesta concreta bajo responsabilidad de gestión y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación, recuperación de adscripción, valoración, presentación y revalidación de propuesta, aplicación sustentada y conservación de situación e histórico sin alterar automáticamente participaciones académicas.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una actuación para mantener la adscripción organizativa de un Centro bajo contexto de gestión verificable. | N02 — Solicitar mantenimiento de adscripción de Centro |
| N02 | Gestor · Action | Solicitar mantenimiento de adscripción de Centro | Solicita reflejar la situación organizativa de un Centro existente sin que ello implique crear identidades o cambiar participaciones académicas. | N03 — Identificar Centro y contexto de acceso |
| N03 | Sistema · Action | Identificar Centro y contexto de acceso | Identifica el Centro y el contexto de acceso necesario para comprobar autorización específica sin inferirla de la mera identidad del Gestor. | N04 — ¿Está autorizado el mantenimiento de adscripción? |
| N04 | Sistema · Decision Node | ¿Está autorizado el mantenimiento de adscripción? | Distingue autorización específica para la actuación solicitada de ausencia o indeterminación de autorización, sin conceder permiso universal de gestión. | [sí] N05 — Recuperar adscripción y contexto organizativo; [no] N26 — Reunir impedimentos de mantenimiento organizativo |
| N05 | Sistema · Action | Recuperar adscripción y contexto organizativo | Recupera situación organizativa vigente conocida, antecedentes y restricciones pertinentes, diferenciando ausencia de Empresa de adscripción desconocida o contradictoria. | N06 — ¿Es suficiente el contexto de adscripción? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de adscripción? | Comprueba que Centro, situación de referencia y contexto esenciales son interpretables; adscripción desconocida o varias Empresas vigentes incompatibles no acreditan ausencia válida. | [sí] N07 — Precisar situación organizativa propuesta; [no] N26 — Reunir impedimentos de mantenimiento organizativo |
| N07 | Gestor · Action | Precisar situación organizativa propuesta | Precisa establecimiento, cambio o retirada de adscripción, Empresa cuando proceda, fundamento, alcance y contexto temporal pertinentes sin exigir destino empresarial para retirada. | N08 — Valorar propuesta de adscripción |
| N08 | Sistema · Action | Valorar propuesta de adscripción | Valora operación, identidad empresarial cuando proceda, fundamento, restricciones y clasificación de naturaleza si corresponde, sin inferir propiedad o cambiar participaciones en Actas. | N09 — ¿Es admisible la situación organizativa propuesta? |
| N09 | Sistema · Decision Node | ¿Es admisible la situación organizativa propuesta? | Comprueba situación sustentada y como máximo una Empresa vigente por Centro, con ausencia legítima permitida y sin aceptar desconocimiento o etiquetas como fundamento. | [sí] N10 — ¿Ya está conservada la situación equivalente completa?; [no] N26 — Reunir impedimentos de mantenimiento organizativo |
| N10 | Sistema · Decision Node | ¿Ya está conservada la situación equivalente completa? | Comprueba Centro, Empresa o ausencia conocida, naturaleza pertinente, fundamento, alcance y contexto temporal; misma Empresa o etiqueta sola no acredita equivalencia completa. | [sí] N11 — Conservar trazabilidad de situación equivalente; [no] N12 — Presentar propuesta concreta de adscripción |
| N11 | Sistema · Action | Conservar trazabilidad de situación equivalente | Conserva trazabilidad de la solicitud y alcance anterior completo verificado sin cambio ficticio, relación duplicada o Empresa inventada para ausencia conocida. | N20 — Reunir situación organizativa mantenida |
| N12 | Sistema · Action | Presentar propuesta concreta de adscripción | Presenta situación de referencia y situación propuesta, operación, fundamento y consecuencias conocidas para confirmar ese cambio concreto, sin aplicarlo todavía. | N13 — Confirmar o no confirmar propuesta de adscripción |
| N13 | Gestor · Action | Confirmar o no confirmar propuesta de adscripción | Expresa confirmación o no confirmación de la propuesta concreta presentada, sin sustituir autorización o admisibilidad ni aplicar por esa respuesta el cambio. | N14 — ¿Se confirma la propuesta de adscripción? |
| N14 | Gestor · Decision Node | ¿Se confirma la propuesta de adscripción? | Distingue confirmación explícita de esa propuesta de no confirmación dentro de la actuación actual, sin espera indefinida o aprobación de otro Actor. | [sí] N15 — Revalidar referencia y propuesta de adscripción; [no] N24 — Conservar no confirmación de propuesta |
| N15 | Sistema · Action | Revalidar referencia y propuesta de adscripción | Después de confirmar y antes de aplicar, comprueba Centro, situación de referencia, propuesta, autorización y condiciones actuales, sin sobrescribir cambios intervenidos. | N16 — ¿Sigue siendo admisible aplicar lo confirmado? |
| N16 | Sistema · Decision Node | ¿Sigue siendo admisible aplicar lo confirmado? | Comprueba continuidad del fundamento y correspondencia entre referencia actual y propuesta confirmada; cambio relevante o indeterminación esencial impide esa aplicación. | [sí] N17 — Aplicar mantenimiento de adscripción sustentado; [no] N26 — Reunir impedimentos de mantenimiento organizativo |
| N17 | Sistema · Action | Aplicar mantenimiento de adscripción sustentado | Aplica establecimiento, cambio o retirada admisibles y confirmados, manteniendo como máximo una Empresa vigente o ausencia conocida, sin borrar identidades ni alterar automáticamente ActaCentro. | N18 — Conservar situación y fundamento organizativos |
| N18 | Sistema · Action | Conservar situación y fundamento organizativos | Conserva situación resultante, naturaleza de relación cuando corresponda, fundamento, alcance y contexto temporal pertinentes sin presentar propuesta como aplicación completa. | N19 — Conservar histórico de adscripción de Centro |
| N19 | Sistema · Action | Conservar histórico de adscripción de Centro | Conserva interpretación de relación anterior y cambio realizado independiente de Auditoria; retirada no borra antecedente y cambios de clasificación no reescriben hechos anteriores. | N20 — Reunir situación organizativa mantenida |
| N20 | Sistema · Merge Node | Reunir situación organizativa mantenida | Reúne situación modificada o equivalente como alternativas, sin concurrencia y sin presumir conservación completa antes de comprobarla. | N21 — ¿Se ha conservado el alcance organizativo exigible? |
| N21 | Sistema · Decision Node | ¿Se ha conservado el alcance organizativo exigible? | Comprueba situación conocida, fundamento, histórico y trazabilidad exigibles, diferenciando conservación completa de parcialidad, fallo o indeterminación esencial. | [sí] N22 — Comunicar situación organizativa conservada; [no] N23 — Comunicar límites de conservación organizativa |
| N22 | Sistema · Action | Comunicar situación organizativa conservada | Comunica adscripción a Empresa o ausencia conocida y alcance realmente conservados, sin acreditar propiedad jurídica o cambios en participaciones y principalidad de Actas. | N29 — Fin |
| N23 | Sistema · Action | Comunicar límites de conservación organizativa | Comunica alcance conocido y límites esenciales de conservación sin afirmar mantenimiento completo, ausencia absoluta de cambios, rollback o reparación automática. | N29 — Fin |
| N24 | Sistema · Action | Conservar no confirmación de propuesta | Conserva respuesta y trazabilidad permitidas de no confirmación sin ejecutar esa propuesta, borrar relación anterior o tratar rechazo como reversión de cambio aplicado. | N25 — Comunicar propuesta de adscripción no confirmada |
| N25 | Sistema · Action | Comunicar propuesta de adscripción no confirmada | Comunica que la propuesta no fue confirmada y no se ejecuta en esta actuación, sin confundir esa respuesta con impedimento o fallo de conservación. | N29 — Fin |
| N26 | Sistema · Merge Node | Reunir impedimentos de mantenimiento organizativo | Reúne falta de autorización, contexto insuficiente, propuesta inadmisible o pérdida de admisibilidad tras confirmación como alternativas previas a la aplicación. | N27 — Conservar motivo de mantenimiento impedido |
| N27 | Sistema · Action | Conservar motivo de mantenimiento impedido | Conserva motivo y trazabilidad permitidos sin aplicar cambio solicitado, reparar automáticamente inconsistencias o revelar información fuera del contexto autorizado. | N28 — Comunicar mantenimiento de adscripción impedido |
| N28 | Sistema · Action | Comunicar mantenimiento de adscripción impedido | Comunica impedimento y límites permitidos de esta actuación sin atribuir cambios organizativos no comprobados o modificación de hechos académicos anteriores. | N29 — Fin |
| N29 | Sistema · Activity Final Node | Fin | Finaliza con situación y alcance conservados, límites de conservación, propuesta no confirmada o mantenimiento impedido sin extender resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, suficiencia, admisibilidad de propuesta, equivalencia completa, confirmación, continuidad de admisibilidad y conservación exigible. Confirmación y su decisión pertenecen a Gestor; revalidación a Sistema después de confirmar y antes de aplicar. Establecimiento, cambio y retirada se precisan como operaciones dentro de la propuesta; no hacen falta ramas gráficas duplicadas cuando comparten controles y conservación.

Dos Merge: situación modificada/equivalente en paso 20; cuatro impedimentos de 4/6/9/16 en paso 26. No confirmación sigue pasos 24/25 y no se confunde con impedimento o fallo. Cuatro comunicaciones de 22/23/25/28 alcanzan Fin del paso 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle o espera futura. Ausencia conocida de Empresa no equivale a contexto desconocido.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-13:** CU-050, DA-049 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; pendientes materialización/contraste de Use Case y Association en futura vista temática. DS evaluado sin nuevo identificador. No se declara cubierta gestión completa de Centro/Empresa o sustitución de principal en Acta. DS evaluado sin nuevo identificador; futura vista CU pendiente. Fuente en 08-organizacion; guía por tipo.


### 4.1. Revisión material y corrección de responsabilidad pendiente

**Revisión material 2026-10-13:** imagen DA-049 — Mantener la adscripción de un Centro a una Empresa.jpg y fav(3).xmi de esta entrega. Ambos archivos se han leído correctamente. Modelo con 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres completos, tipos, Documentation de diagrama, particiones y nodos, extremos y guardas coinciden con fuente y guía. Sin referencias repetidas a elementos representados ni nombres añadidos a los Control Flows. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible con nombres completos; cruces diferenciados de convergencias UML.

Se detecta una discrepancia de responsabilidad: la Action de confirmación y su Decision Node están situados y contenidos en Sistema tanto en la imagen como en el XMI. Fuente y guía asignan ambos a Gestor. La confirmación expresa una decisión del actor; Sistema presenta propuesta y revalida después, sin decidir por el Gestor.

| Paso de la guía | Elemento y nombre exactos | Pertenencia actual | Pertenencia requerida |
| --- | --- | --- | --- |
| 13 | Action — Confirmar o no confirmar propuesta de adscripción | Sistema | Gestor |
| 14 | Decision Node — ¿Se confirma la propuesta de adscripción? | Sistema | Gestor |

**Corrección en Visual Paradigm:** trasladar estos dos elementos a la Activity Partition Gestor y comprobar su pertenencia efectiva. Desplazar sólo las figuras sin cambiar el contenedor no completa la corrección. Gestor deberá contener Inicio, Solicitar mantenimiento de adscripción de Centro, Precisar situación organizativa propuesta y los dos elementos de confirmación. Sistema mantiene todos los demás nodos, incluida presentación, revalidación y comunicaciones.

Mantener nombres, tipos, Documentation y valores de guarda. Conservar los mismos Control Flows; sólo ajustar recorrido gráfico si es necesario:

| Origen | Destino | Guarda |
| --- | --- | --- |
| N12 — Presentar propuesta concreta de adscripción | N13 — Confirmar o no confirmar propuesta de adscripción | Sin guarda |
| N13 — Confirmar o no confirmar propuesta de adscripción | N14 — ¿Se confirma la propuesta de adscripción? | Sin guarda |
| N14 — ¿Se confirma la propuesta de adscripción? | N15 — Revalidar referencia y propuesta de adscripción | [sí] |
| N14 — ¿Se confirma la propuesta de adscripción? | N24 — Conservar no confirmación de propuesta | [no] |

Presentación del paso 12 y revalidación de pasos 15/16 permanecen en Sistema; aplicación sólo después de revalidación positiva. Equivalencia va a Merge 20 desde 11; situación modificada desde 19. Cuatro impedimentos de 4/6/9/16 convergen en Merge 26. Cuatro comunicaciones de 22/23/25/28 llegan al Fin 29. No se cambian conexiones, decisión de no confirmar o funciones de conservación.

Aportar imagen y XMI actualizados para comprobar ubicación y pertenencias reales. La modificación afecta a responsabilidad UML, por lo que una imagen sola no acredita cierre estructural. No modificar fuente o guía para acomodarlas a la pertenencia errónea del modelo. Los códigos de la tabla son referencias auxiliares y no se incorporan a nombres o Documentation UML.

Contraste material pendiente de corrección de pasos 13/14 y confirmación mediante imagen/XMI. Fuente, CU y guía mantienen 0.1 En elaboración; revisión formal/global, fase En revisión y primera consolidación pendientes. El sufijo fav(3).xmi no implica por sí solo error documental. DS reevaluado sin nuevo identificador: la corrección restituye una responsabilidad ya documentada, sin nueva colaboración temporal confirmada. Futura vista CU pendiente independiente.


### 4.2. Cierre material tras corrección de responsabilidad

**Cierre material 2026-10-13:** imagen DA-049 — Mantener la adscripción de un Centro a una Empresa(1).jpg y fav(5).xmi de esta entrega. Recontrastados 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas coinciden con fuente y guía; sin diferencias pendientes.

Corrección de responsabilidad confirmada: Confirmar o no confirmar propuesta de adscripción (Action, paso 13) y ¿Se confirma la propuesta de adscripción? (Decision Node, paso 14) están gráficamente dentro de Gestor y realmente contenidos en esa partición en el XMI. Gestor contiene Inicio, solicitud de mantenimiento, precisión de situación propuesta, confirmación y decisión de confirmar. Sistema contiene todos los demás nodos; presentación del paso 12, revalidación de 15/16 y aplicación de 17 permanecen en Sistema.

Confirmación positiva lleva a revalidación antes de aplicar; no confirmación conserva respuesta y comunica por 24/25 sin ejecutar propuesta. Equivalencia completa converge desde 11 en Merge 20, junto a situación modificada desde 19. Cuatro impedimentos desde 4/6/9/16 convergen en Merge 26. Cuatro comunicaciones de 22/23/25/28 alcanzan Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle o espera futura.

Imagen legible con nombres completos, guardas visibles y cruces diferenciados de convergencias; no ajustes gráficos adicionales necesarios. Se conserva el contenido funcional: adscripción opcional, ausencia conocida diferenciada de desconocimiento, como máximo una Empresa vigente, propuesta concreta confirmada y revalidada, histórico y participaciones académicas independientes. No nuevas conexiones, descripciones o reglas por la corrección de partición.

Este cierre sustituye los pendientes materiales registrados en la revisión anterior; su registro se conserva como antecedente. Fuente, CU y guía mantienen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión y primera consolidación. Guía CU con materialización en futura vista temática pendiente independiente. DS reevaluado sin nuevo identificador: la corrección restituye la responsabilidad prevista y no introduce colaboración temporal adicional confirmada. Los sufijos de archivos aportados no constituyen por sí solos error documental. No quedan cambios pendientes en Visual Paradigm para este DA.


**Cierre formal 2026-10-13:** fase En revisión completada; 1.0 Consolidado. Los estados de registros anteriores reflejan etapas previas y quedan sustituidos por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§10.9/14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces, rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental y material diferenciadas.

RF-CEN-001/RN-CEN-001 y DOM-003 §7.2 sustentan adscripción opcional de Centro existente, como máximo una Empresa vigente por Centro y múltiples Centros por Empresa. Ausencia conocida es legítima; desconocimiento o varias adscripciones incompatibles no acreditan ausencia ni referencia válida. Empresa existente cuando se proponga adscripción; retirada no exige destino empresarial ni borra identidades. Naturaleza organizativa no acredita propiedad jurídica. No coincidencia universal con Empresa de todas las Actas.

Establecimiento, cambio y retirada sustentados concretan mantenimiento sin permiso universal de desvinculación. Nueva información relevante puede exigir propuesta aun coincidiendo Empresa. Equivalencia completa considera Centro, Empresa o ausencia conocida, naturaleza pertinente, fundamento, alcance y contexto temporal; misma Empresa o etiqueta no basta. Reiteración completa conserva trazabilidad sin cambio ficticio. Propuesta concreta presentada se confirma por Gestor y se revalida antes de aplicación, sin atribuir al RF ese procedimiento literal. Confirmar no aplica ni elude autorización; no confirmación tiene recorrido propio y no cancela un cambio aplicado. Pérdida de sustento de referencia, propuesta, autorización o condiciones impide aplicar lo confirmado sin sobrescritura silenciosa. No bucle, espera futura, aprobador adicional o tecnología anticipados.

Gestor canónico según CU-000 §9.5 bis bajo autorización específica RN-SEG-001; Centro/Empresa sujetos del dominio. No Actor Centro, Actor Empresa, Persona con permiso universal o PRC específico inventado. Cuando se diferencie naturaleza de relación, usar apartado semántico de Tipo y hoja admisible separados de función Centro en Acta o lugar. No clasificación universal o catálogo cerrado; hojas compatibles futuras seleccionables sin código por hoja no implementan reglas, permisos o capacidades normativas nuevas. Retirada conserva significado histórico de clasificación sin atribuirlo a relación vigente inexistente.

RF-CEN-002/003, RN-CEN-002/003 y DOM-003 §§7.3–7.8 delimita independencia de participación, principalidad y lugar físico. Cambio organizativo no reescribe ActaCentro, funciones, Centro principal, Empresa responsable del Acta o hechos académicos anteriores. No revalidación indiscriminada de todas las Actas; restricciones reales se comprueban cuando procedan. Centro sin Empresa puede participar conforme a reglas de cada actuación, sin autorización universal futura. CU-049 participación, CU-009 preparación inicial y CU-011 recursos mantienen sus ámbitos; compartir contexto no impone include/extend. Alta/mantenimiento general, principalidad, configuración completa, lugares, actividades y economía/comunicaciones automáticas fuera de alcance.

RN-AUD-001/002/003 conserva antecedente, situación, fundamento y contexto independientes de Auditoria y de cambios de Tipo, Centro, Empresa o Configuracion. Fechas pertinentes mantienen naturaleza y precisión, sin fecha jurídica ficticia o timestamp universal. Situación conocida, propuesta, confirmación, aplicación e histórico diferenciados. Comprobar conservación exigible; parcialidad, fallo o indeterminación no acreditan completitud. Describir límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática.

DA-049 justificado por controles, confirmación y revalidación, equivalencia, aplicación/conservación y resultados distintos. Guía de 29 pasos y 35 conexiones al existir ambos extremos, con Documentation junto a cada elemento y nombres de origen/destino junto a referencia auxiliar; códigos fuera de nombres/descripciones UML. Corrección material de pertenencia de 13/14 confirmada por imagen/XMI actualizados. No se altera contenido canónico para acomodar error de construcción. Sin Fork/Join, bucle o espera futura. Criterio DA 25 conforme por no confirmación voluntaria diferenciada de fallo e impedimento, sin afirmar reversión de cambio ya aplicado.

DS reevaluado tras materialización: orden confirmar–revalidar–aplicar significativo y explícito en DA; no colaboración temporal adicional suficientemente definida que justifique otro diagrama ahora. Ausencia de sistema externo no lo excluye; reevaluar cuando haya mensajes relevantes entre responsabilidades o colaboración interactiva. Sin identificador reservado. Guía CU revisada documentalmente con Documentation Actor/Use Case/Association coincidente; no acredita construcción material en futura vista temática.

Rutas verificadas: CU en CU-08-recursos-logistica, DA en 08-organizacion y guías por tipo. Nuevo grupo organizativo mantiene ocho grupos y 49 DA sin renumeración o cambio de paquetes UML. Índices y seguimiento coordinados. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierre no modifica esos estados ni inicia clases, datos o implementación. Sin pendiente esencial dentro del mantenimiento delimitado.

Contraste material cerrado 2026-10-13 mediante imagen DA-049 — Mantener la adscripción de un Centro a una Empresa(1).jpg y fav(5).xmi: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación y decisión de confirmar (13/14) contenidas en Gestor; presentación (12), revalidación (15/16) y aplicación (17) en Sistema. Merge 20 recibe 11/19; Merge 26 recibe impedimentos de 4/6/9/16. Cuatro comunicaciones 22/23/25/28 llegan al Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; no cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de esta unidad; los registros materiales previos se conservan como antecedentes. Nombres, Documentation, particiones y conexiones permanecen. Actualización documental sin reconstrucción del diagrama.

Evaluados **43 criterios: 40 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Opcionalidad, propuesta, equivalencia, confirmación, revalidación y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-050 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-050 §7 identifica RF/RN/DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes contrastadas; ningún comportamiento histórico trasladado automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Representación de análisis coherente con fuentes, sin diseño técnico prematuro. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen precisar, valorar, confirmar, revalidar, aplicar y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 29 nodos; operaciones comparten controles sin ramas duplicadas por Empresa o Tipo. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos coincide en fav(5).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation exacta junto a cada paso de creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones: autorización, suficiencia, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-050 §§2/4/5 concreta controles sobre RF-CEN-001 y DOM-003 §7.2, sin atribuir procedimiento literal al RF. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Catorce guardas sí/no semánticas y conformes en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation legibles sin referencias auxiliares N01/N29. |
| 15 | las alternativas relevantes están representadas; | Conforme | Situación equivalente/modificada, no confirmación, impedimento y límites representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 20 reúne equivalente/modificado; Merge 26 reúne cuatro impedimentos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join; no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge diferenciados de sincronización y Fin ordinario compartido. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia, transacción o bloqueo técnico anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Confirmación y decisión en Gestor; presentación, revalidación y aplicación en Sistema. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases, servicios o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Gestor; partición DA expresa responsabilidad sin duplicar Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Centro y Empresa sujetos; sin Actor, servicio o aprobador adicional inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Autorización, contexto, propuesta y pérdida de admisibilidad impiden aplicación; conservación limitada diferenciada. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación voluntaria sigue 24/25, distinta de impedimento o fallo; no cancelación de cambio ya aplicado. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No interrupciones definidas; cuatro comunicaciones alcanzan Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro resultados derivan de admisibilidad, confirmación y conservación conocida. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud, propuesta y confirmación no acreditan aplicación o conservación completa. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Referencia vigente, propuesta, aplicación y antecedente histórico permanecen diferenciados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no demuestra ausencia absoluta de cambios o borra antecedente. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin clases técnicas, rollback o mecanismo transaccional impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM y marcos trazables; PRC no inventado y DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 29 pasos, Documentation exacta junto al elemento y 35 conexiones con nombre de extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía secuencial: contexto/propuesta, confirmación, aplicación/conservación y convergencias disponibles. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen corregida legible, confirmación en Gestor y cruces diferenciados de convergencias. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No existen notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(5).xmi confirma estructura, tipos, Documentation, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen corregida complementa comprobación del XMI; revisión visual registrada en §4.2. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente y modelo coinciden después de corregir pertenencia de pasos 13/14. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen inicial/fav(3).xmi y corregida/fav(5).xmi identificados en §§4.1/4.2. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | DA aclara confirmar–revalidar–aplicar, no confirmación y conservación exigible. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-049 estable en 08-organizacion; nombre organizativo y numeración independiente del CU. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA, mapa de ocho grupos e inventario coordinados con Consolidado. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
