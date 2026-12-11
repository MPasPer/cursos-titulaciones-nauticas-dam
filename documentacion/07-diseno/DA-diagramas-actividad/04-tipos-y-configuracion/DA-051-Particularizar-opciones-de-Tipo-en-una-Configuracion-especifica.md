# DA-051 — Particularizar opciones de Tipo en una Configuracion específica

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-051 — Particularizar opciones de Tipo en una Configuracion específica.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-051 — Particularizar opciones de Tipo en una Configuracion específica |
| **Identificador** | DA-051 |
| **Versión** | 1.3 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-19 |
| **Descripción** | Representa la particularización de la selección de Tipo de un uso en una Configuracion específica existente: anclaje, modo, reglas y excepciones contextuales y opciones permitidas, con controles de política, origen, alcance compartido, equivalencia, confirmación, revalidación y conservación, sin alterar nodos comunes ni hechos anteriores. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · DOM-004 · CU-022 · CU-023 · CU-052 · DA-051 |
| **Dependencias** | RF-CFG-005/006/009 · RN-CFG-001/002/007/009/010/015 · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §§7.10/7.11/12.2/12.3/12.5.2/12.5.7 · DOM-004 §§10.5/10.6/14/15 |
| **Palabras clave** | Tipo, Configuracion específica, política de rama, elemento asociado, opciones, alcance compartido, valores heredados, histórico |


**Mantenimiento 2026-10-19 (§26.258):** ampliación compatible 1.3; se mantiene Consolidado conforme a ARQ-000 §21.18 y NOM-001 §14.5. La ampliación está redactada; contraste material de DA-051 cerrado en §26.259, incluida su Documentation actualizada. Revisión formal/global cerrada en §26.260. Los cierres anteriores conservan su alcance; la entrega de §26.259 acredita los textos DA actuales.

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión material y conexiones terminales pendientes](#41-revisión-material-y-conexiones-terminales-pendientes)
  - [4.2. Cierre material tras completar conexiones terminales](#42-cierre-material-tras-completar-conexiones-terminales)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)
- [6. Ampliación de selección contextual y correspondencia pendiente](#6-ampliación-de-selección-contextual-y-correspondencia-pendiente)
  - [6.1. Cierre material de la ampliación](#61-cierre-material-de-la-ampliación)
- [7. Revisión formal y global de la ampliación](#7-revisión-formal-y-global-de-la-ampliación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-052](../../../05-casos-uso/CU-09-tipos-configuracion/CU-052-Particularizar-opciones-de-Tipo-en-una-Configuracion-especifica.md).

**Documentation exacta del diagrama:**

> Representa la particularización de la selección de Tipo de un uso en una Configuracion específica existente: anclaje, modo, reglas y excepciones contextuales y opciones permitidas, con controles de política, origen, alcance compartido, equivalencia, confirmación, revalidación y conservación, sin alterar nodos comunes ni hechos anteriores.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita y precisa una particularización acotada y confirma o no confirma propuesta y alcance empresarial bajo responsabilidad administrativa y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación del perfil y uso, recuperación de política, anclaje, modo, reglas, excepciones y origen, valoración conjunta de selección y alcance compartido, presentación, revalidación, aplicación y conservación sin alterar nodos comunes ni histórico.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una actuación administrativa de particularización de opciones de Tipo en un perfil específico bajo contexto verificable. | N02 — Solicitar particularización de opciones de Tipo |
| N02 | Administrador del Sistema · Action | Solicitar particularización de opciones de Tipo | Solicita una particularización acotada en una Configuracion específica sin editar catálogo maestro, crear perfiles o cambiar asignaciones por defecto. | N03 — Identificar perfil y ámbito de particularización |
| N03 | Sistema · Action | Identificar perfil y ámbito de particularización | Identifica Configuracion específica existente y uso funcional, elemento asociado y ámbito de selección; localiza el anclaje actual sin deducirlo del código ni inferir autorización por identidad administrativa. | N04 — ¿Está autorizada la particularización del perfil? |
| N04 | Sistema · Decision Node | ¿Está autorizada la particularización del perfil? | Distingue autorización específica para actuación y alcance de ausencia o indeterminación de autorización, sin conceder permiso universal. | [sí] N05 — Recuperar política, elementos asociados y contexto del perfil; [no] N28 — Reunir impedimentos de particularización |
| N05 | Sistema · Action | Recuperar política, elementos asociados y contexto del perfil | Recupera política y contratos del uso, anclaje, modo, reglas de función agrupador/valor y excepciones, opciones y propiedades actuales, origen expreso o heredado, valores generales pertinentes y Empresas que comparten el perfil. | N06 — ¿Es suficiente el contexto de particularización? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de particularización? | Comprueba perfil específico y contexto esencial suficiente para resolver política, anclaje, modo, función de nodos, origen y alcance; una falta esencial impide aplicar sin ofrecer todo el catálogo o inventar una alternativa. | [sí] N07 — Precisar propuesta de particularización; [no] N28 — Reunir impedimentos de particularización |
| N07 | Administrador del Sistema · Action | Precisar propuesta de particularización | Precisa una propuesta conjunta para el uso y perfil: introducir, modificar o retirar anclaje, modo, reglas o excepciones contextuales, disponibilidad, restricciones, prioridades u opciones propuestas, con fundamento y alcance; sin editar libremente el perfil o los nodos comunes. | N08 — Valorar política y selección contextual |
| N08 | Sistema · Action | Valorar política y selección contextual | Valora conjuntamente anclaje, pertenencia y jerarquía acíclica, función contextual, modo y opciones conforme a política y contratos. En valores finales exige nodo terminal con función de valor; un agrupador vacío queda fuera. En agrupaciones o mixto exige admisión expresa del uso, también para seleccionar el anclaje o nodos con descendientes. No deduce función de dígitos ni aplica partes aceptables de un conjunto incompatible. | N09 — ¿Es compatible la propuesta con política y elemento asociado? |
| N09 | Sistema · Decision Node | ¿Es compatible la propuesta con política y elemento asociado? | Comprueba que anclaje, modo, reglas, excepciones y opciones forman una selección contextual permitida y coherente con el uso y obligaciones superiores; no concede seleccionabilidad global ni cambia funciones de otros usos. | [sí] N10 — Valorar alcance compartido y origen de valores; [no] N28 — Reunir impedimentos de particularización |
| N10 | Sistema · Action | Valorar alcance compartido y origen de valores | Valora Empresas y elementos asociados afectados, autorización del alcance real y efectos conjuntos de anclaje, modo, reglas, excepciones y opciones, incluido contenido fuera de la nueva rama. Resuelve origen y retirada conforme a general; falso o cero válidos no son ausencia y fallback no repara contradicciones. | N11 — ¿Son admisibles los efectos y el alcance compartido? |
| N11 | Sistema · Decision Node | ¿Son admisibles los efectos y el alcance compartido? | Comprueba efectos conjuntos sustentados y alcance empresarial autorizado; referencias o excepciones incompatibles con el anclaje propuesto impiden aplicar el conjunto, sin tratar un perfil compartido como exclusivo ni inventar contexto esencial. | [sí] N12 — ¿Ya está conservada la particularización equivalente completa?; [no] N28 — Reunir impedimentos de particularización |
| N12 | Sistema · Decision Node | ¿Ya está conservada la particularización equivalente completa? | Compara perfil, uso, ámbito, anclaje, modo, reglas y excepciones, opciones y propiedades, origen expreso o heredado, fundamento y alcance completos. Iguales etiquetas, hojas visibles o valores efectivos no prueban equivalencia. | [sí] N13 — Conservar trazabilidad de particularización equivalente; [no] N14 — Presentar propuesta y alcance de particularización |
| N13 | Sistema · Action | Conservar trazabilidad de particularización equivalente | Conserva trazabilidad de solicitud y alcance anterior completo verificado sin cambio ficticio o duplicación innecesaria de contenido. | N22 — Reunir particularización nueva o equivalente |
| N14 | Sistema · Action | Presentar propuesta y alcance de particularización | Presenta referencia y propuesta conjunta, diferencias de anclaje, modo, reglas, excepciones, opciones y origen, efectos conocidos en selección futura y alcance sobre Empresas y elementos asociados, antes de confirmar y sin aplicarlos. | N15 — Confirmar o no confirmar particularización propuesta |
| N15 | Administrador del Sistema · Action | Confirmar o no confirmar particularización propuesta | Expresa confirmación o no confirmación de propuesta y alcance concretos, sin eludir política, Normativa, contrato o autorización ni aplicar por esa respuesta. | N16 — ¿Se confirma la particularización propuesta? |
| N16 | Administrador del Sistema · Decision Node | ¿Se confirma la particularización propuesta? | Distingue confirmación explícita de esa propuesta de no confirmación dentro de actuación actual, sin espera indefinida o aprobación de otro Actor. | [sí] N17 — Revalidar referencia y alcance de particularización; [no] N26 — Conservar no confirmación de particularización |
| N17 | Sistema · Action | Revalidar referencia y alcance de particularización | Después de confirmar y antes de aplicar revalida perfil, uso, anclaje, jerarquía, función contextual, modo, reglas, excepciones, opciones, política, contratos, valores generales, asignaciones y autorización. Cambios relevantes impiden aplicar esa propuesta sin sobrescribirlos o sustituirla silenciosamente. | N18 — ¿Sigue siendo admisible la particularización confirmada? |
| N18 | Sistema · Decision Node | ¿Sigue siendo admisible la particularización confirmada? | Comprueba continuidad de referencia, política, propuesta y alcance confirmado; cambio relevante o indeterminación esencial impide esa aplicación sin ampliarla silenciosamente. | [sí] N19 — Aplicar particularización permitida y sustentada; [no] N28 — Reunir impedimentos de particularización |
| N19 | Sistema · Action | Aplicar particularización permitida y sustentada | Aplica únicamente la propuesta conjunta confirmada y aún admisible de anclaje, modo, reglas, excepciones y opciones para ese uso y perfil; no mueve, recodifica o modifica nodos comunes, crea perfiles o cambia asignaciones. | N20 — Conservar contenido, origen y fundamento particularizados |
| N20 | Sistema · Action | Conservar contenido, origen y fundamento particularizados | Conserva contenido particularizado del uso, anclaje, modo, reglas y excepciones, opciones y propiedades, origen, fundamento y alcance pertinentes, sin presentar una propuesta o un resultado parcial como conservación completa. | N21 — Conservar histórico de particularización |
| N21 | Sistema · Action | Conservar histórico de particularización | Conserva valores o referencias necesarios para interpretar hechos anteriores independientes de Auditoria y de configuración actual, sin reetiquetar, recalcular o invalidar históricos. | N22 — Reunir particularización nueva o equivalente |
| N22 | Sistema · Merge Node | Reunir particularización nueva o equivalente | Reúne contenido modificado o equivalente como alternativas sin concurrencia, antes de comprobar conservación exigible del alcance. | N23 — ¿Se ha conservado el alcance particularizado exigible? |
| N23 | Sistema · Decision Node | ¿Se ha conservado el alcance particularizado exigible? | Comprueba conservación exigible del perfil y uso, anclaje, modo, reglas y excepciones, opciones, origen, fundamento, alcance e histórico o trazabilidad; distingue completitud de parcialidad, fallo o indeterminación esencial. | [sí] N24 — Comunicar particularización y alcance conservados; [no] N25 — Comunicar límites de conservación de particularización |
| N24 | Sistema · Action | Comunicar particularización y alcance conservados | Comunica contenido nuevo o equivalente y alcance realmente conservados, sin afirmar permiso universal, selección automática de opción o modificación de hechos anteriores. | N31 — Fin |
| N25 | Sistema · Action | Comunicar límites de conservación de particularización | Comunica alcance conocido y límites esenciales sin afirmar particularización completa, ausencia absoluta de cambios, rollback o reparación automática. | N31 — Fin |
| N26 | Sistema · Action | Conservar no confirmación de particularización | Conserva respuesta y trazabilidad permitidas de no confirmación sin ejecutar esa propuesta, borrar contenido previo o tratar rechazo como reversión de cambio aplicado. | N27 — Comunicar particularización no confirmada |
| N27 | Sistema · Action | Comunicar particularización no confirmada | Comunica que la propuesta no fue confirmada y no se ejecuta en esta actuación, sin confundir respuesta con impedimento o fallo de conservación. | N31 — Fin |
| N28 | Sistema · Merge Node | Reunir impedimentos de particularización | Reúne falta de autorización, contexto insuficiente, política/elemento asociado incompatibles, efectos/alcance inadmisibles o pérdida de sustento tras confirmación como alternativas previas a aplicación. | N29 — Conservar motivo de particularización impedida |
| N29 | Sistema · Action | Conservar motivo de particularización impedida | Conserva motivo y trazabilidad permitidos sin aplicar contenido solicitado, inventar política o reparar automáticamente el contexto desconocido. | N30 — Comunicar particularización impedida |
| N30 | Sistema · Action | Comunicar particularización impedida | Comunica impedimento y límites permitidos sin atribuir cambios no comprobados o efectos exclusivos inexistentes en perfil compartido. | N31 — Fin |
| N31 | Sistema · Activity Final Node | Fin | Finaliza con particularización y alcance conservados, límites de conservación, propuesta no confirmada o actuación impedida sin extender resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Ocho decisiones: autorización, suficiencia, política/elemento asociado, efectos/alcance compartido, equivalencia completa, confirmación, continuidad de admisibilidad y conservación exigible. Política/selección y alcance empresarial/origen tienen controles separados. Confirmación y decisión de confirmar pertenecen a Administrador del Sistema; revalidación/aplicación a Sistema. Valor explícito legítimo falso o cero no es ausencia; valor efectivo coincidente no demuestra equivalencia del origen.

Dos Merge: nuevo/equivalente en paso 22; cinco impedimentos de 4/6/9/11/18 en paso 28. No confirmación sigue 26/27, distinta de fallo o impedimento. Cuatro comunicaciones de 24/25/27/30 alcanzan Fin 31. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle o espera futura. Particularización no concede validez universal o altera el catálogo maestro.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-13:** CU-052, DA-051 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Catálogo base/elementos asociados y gestión completa de Configuracion mantienen sus objetivos independientes.


### 4.1. Revisión material y conexiones terminales pendientes

**Revisión material 2026-10-13:** imagen DA-051 — Particularizar opciones de Tipo en una Configuracion específica.jpg y fav(7).xmi de esta entrega. Ambos archivos se han leído correctamente. Comprobados 31 nodos, dos particiones, ocho Decision Nodes, dos Merge Nodes y dieciséis guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias y guardas coinciden con fuente y guía. Los 35 Control Flows existentes tienen extremos correctos y no añaden nombres; faltan tres de los 38 previstos. Sin referencias repetidas a elementos representados.

Administrador del Sistema contiene Inicio, solicitud, precisión, confirmación y decisión de confirmar. Pasos 15/16 realmente contenidos en su partición y visibles dentro de ella. Sistema contiene los demás nodos: presentación en 14, revalidación en 17/18 y aplicación en 19. Política/elemento asociado se comprueba en 8/9 y efectos/alcance compartido y origen en 10/11. Merge 22 recibe 13/21; Merge 28 recibe cinco impedimentos de 4/6/9/11/18. No confirmación sigue 26/27. Cada Action una entrada; Inicio ninguna y Fin sin salida.

La imagen y el XMI muestran únicamente la llegada al Fin desde Comunicar particularización y alcance conservados (paso 24). Las otras tres comunicaciones terminales carecen de salida. Añadir los siguientes Control Flows al Fin existente del paso 31:

| Paso de origen | Origen por nombre | Destino | Guarda |
| --- | --- | --- | --- |
| 25 | Comunicar límites de conservación de particularización | Paso 31 — Fin | Sin guarda |
| 27 | Comunicar particularización no confirmada | Paso 31 — Fin | Sin guarda |
| 30 | Comunicar particularización impedida | Paso 31 — Fin | Sin guarda |

Estos flujos figuran ya en el paso 31 de la guía: crearlos cuando existen ambos extremos. Usar Control Flow sin nombre y sin guarda, conservando el flujo de paso 24 al mismo Fin. No crear otro Fin, Merge, Fork o Join: Activity Final Node admite entradas desde esas comunicaciones alternativas. Mantener nombres, Documentation, tipos, particiones y guardas de los elementos existentes. Ajustar sólo recorrido gráfico de los flujos para conservar legibilidad y diferenciar cruces de conexiones reales.

La imagen permite leer nombres completos y seguir controles, confirmación y convergencias. No se detectan otros ajustes gráficos o de contenido necesarios. Con las tres conexiones añadidas, las cuatro comunicaciones 24/25/27/30 deben alcanzar Fin 31 y el modelo tener 38 flujos. Aportar imagen y XMI actualizados para comprobar las relaciones nuevas y sus extremos; una imagen sola no acredita cierre estructural.

Contraste material pendiente de esas tres conexiones y confirmación mediante imagen/XMI. Fuente, CU y guía mantienen 0.1 En elaboración; revisión formal/global, fase En revisión y primera consolidación pendientes. No se modifica contenido canónico para acomodar omisión de construcción. DS reevaluado sin nuevo identificador; el sufijo fav(7).xmi no constituye por sí solo error documental. Guía CU con materialización futura pendiente independiente.


### 4.2. Cierre material tras completar conexiones terminales

**Cierre material 2026-10-13:** imagen DA-051 — Particularizar opciones de Tipo en una Configuracion específica(1).jpg y fav(8).xmi de esta entrega. Recontrastados 31 nodos, dos particiones, 38 Control Flows, ocho Decision Nodes, dos Merge Nodes y dieciséis guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas coinciden con fuente y guía; sin diferencias pendientes.

Confirmadas las tres conexiones añadidas: Comunicar límites de conservación de particularización (25), Comunicar particularización no confirmada (27) y Comunicar particularización impedida (30) llegan al Fin existente (31), sin nombre ni guarda. Se conserva la llegada desde Comunicar particularización y alcance conservados (24). Las cuatro comunicaciones terminales alcanzan el mismo Activity Final Node; no se añade otro Fin o Merge.

Administrador del Sistema contiene Inicio, solicitud, precisión y confirmación/decisión de pasos 15/16, tanto gráficamente como por pertenencia real en XMI. Sistema contiene los demás nodos; presentación en 14, revalidación en 17/18 y aplicación en 19. Política/elemento asociado se valida en 8/9 y efectos/alcance compartido/origen en 10/11. Merge 22 recibe equivalente/modificado desde 13/21; Merge 28 reúne cinco impedimentos de 4/6/9/11/18. No confirmación sigue 26/27. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle o espera futura.

Imagen legible con nombres completos, guardas visibles y cruces diferenciados de convergencias. Conexiones finales nuevas y otros recorridos identificables; no ajustes gráficos o estructurales adicionales necesarios. Se conserva el contenido funcional de particularización permitida, política/elemento asociado, alcance compartido, origen expreso/heredado e histórico sin alterar catálogo maestro o asignaciones.

Este cierre sustituye los pendientes materiales de la revisión anterior; su registro permanece como antecedente. Fuente, CU y guía mantienen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión y primera consolidación. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin nuevo identificador: conexiones añadidas completan la finalización prevista sin nueva colaboración temporal confirmada. Los sufijos de archivos aportados no constituyen por sí solos error documental. No quedan cambios pendientes en Visual Paradigm para este DA.


**Cierre formal 2026-10-13:** fase En revisión completada; 1.0 Consolidado. Los estados y pendientes de registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces, rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental y material diferenciadas.

RF-CFG-009/RN-CFG-015 y DOM-003 §12.5.7 respalda adaptación del catálogo inicial y particularización conforme a condiciones documentadas por uso y límites concretos. RF-CFG-005/006 y RN-CFG-009/010 exige política y reglas aplicables a los elementos asociados pertinentes. El CU concreta propuesta administrativa, confirmación/revalidación y conservación de contenido acotado de opciones en perfil específico existente, sin atribuir al RF un procedimiento ya detallado. Disponibilidad, restricción, prioridad o propuesta son modalidades del mismo resultado, sin CU por propiedad o edición libre del perfil.

Administrador del Sistema canónico según CU-000 §9.5 bis bajo autorización específica RN-SEG-001 por impacto administrativo sobre configuración/selecciones; sin permiso universal o Gestor administrador por defecto. Perfil, Tipo, Empresa y elemento asociado sujetos/responsabilidades. No Actor, PRC específico o aprobador adicional inventados. CU-022 mantiene administración del catálogo y excluye particularización; CU-023 cambia asignación y excluye edición de perfiles. No include/extend por compartir contexto. RF-CFG-005 aporta resolución transversal sin otra consulta aislada duplicada.

Política expresa identifica rama particularizable, operaciones/nodos admitidos y límites; desconocimiento no habilita modificación. La pertenencia a una familia no impone inmutabilidad ni prohibición general de particularización; se preservan las obligaciones, responsabilidades y referencias concretas según la precisión de 2026-10-19 (§26.252 del Inventario). Clasificación general y descripción, rama/anclaje, elementos asociados y opciones documentados. Agrupadores/hojas diferenciados, nodos con descendientes sólo cuando se admita y sin profundidad universal. Nodo existente/activo no acredita validez de selección. Particularización no sustituye disponibilidad maestra, contrato, autorización, Normativa o requisito mínimo; no ocultar/invalidar valor obligatorio ni proponer opción inválida como selección automática. No inventar rama concreta o completar catálogo base para dar por satisfecho el control.

DOM-003 §12.2 admite perfil específico compartido por múltiples Empresas. Recuperar asignaciones y contextos pertinentes, valorar y confirmar alcance real completo. Solicitud desde una Empresa no convierte perfil en individual. Efecto exclusivo incompatible o alcance esencial desconocido impide aplicar como si fuera exclusivo, sin crear perfil, duplicar árbol, reasignar o inventar capa empresarial paralela. Autorización cubre alcance actual valorado, sin permiso universal para cualquier uso futuro. Propuesta conjunta no aplica sólo partes aceptables si falta sustento de componente esencial.

RN-CFG-007 y DOM-003 §§7.10/7.11/12.2/12.3 conserva una Configuracion asignada por Empresa, valores explícitos válidos prioritarios y general para ausentes. Configuración efectiva es resultado de resolución, no perfil nuevo o segunda asignación. Falso/cero legítimos no son ausencia. Retirada de contenido explícito valora general resultante y su validez; no supone necesariamente deshabilitación o inexistencia de valor efectivo. Equivalencia completa compara perfil, rama/contexto, opciones/propiedades, contenido/origen, fundamento y alcance. Mismo valor efectivo o etiqueta no basta: introducir explícito igual al heredado o retirarlo puede modificar dependencia y evolución futura. Reiteración completa conserva trazabilidad sin cambio ficticio; no copia indiscriminada de valores generales.

Presentar referencia, propuesta concreta, diferencias de contenido/origen, efecto conocido en selección y alcance de Empresas/elementos asociados. Administrador confirma o no confirma; no confirmación no ejecuta propuesta ni revierte contenido aplicado. Confirmar no aplica todavía o elude política/Normativa/contrato. Antes de aplicar, revalidar perfil, referencia, catálogo, política, elementos asociados, valores generales pertinentes, asignaciones/alcance y autorización. Cambio relevante o indeterminación impide aplicar lo confirmado sin ampliar alcance, sustituir propuesta o sobrescribir silenciosamente. Sin transacción, bloqueo, bucle o espera futura impuestos.

Tipo único y jerárquico autorreferenciado, sin Grupo/Subgrupo activos o árbol por Empresa. Identidad, padre y significado de nodos comunes no cambian aquí. Apartados/hojas con descripciones comprensibles sin códigos auxiliares; hojas compatibles futuras incorporables a selecciones mediante catálogo/reglas sin código por opción. Restricción o subconjunto particularizado precisa efecto sobre extensiones futuras, sin lista cerrada universal o admisión automática. Etiqueta nueva no implementa regla, permiso o capacidad normativa. Catálogo base/políticas/elementos asociados completos conservan tarea P2 independiente; política indeterminada es impedimento del recorrido, no decisión pendiente sobre su comportamiento.

RN-CFG-001/002 y RN-AUD-001/002/003 conserva contenido/origen, fundamento, alcance y valores/referencias para interpretar hechos anteriores independientemente de Auditoria o configuración actual. No copiar/versionar íntegramente perfiles cuando bastan valores/referencias. Fechas pertinentes mantienen naturaleza/precisión sin timestamp universal. Propuesta, confirmación, aplicación y conservación diferenciadas; comprobar contenido, origen, fundamento, alcance e histórico/trazabilidad exigibles. Parcialidad, fallo o indeterminación no acredita completitud. Describir límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. No reetiquetar, recalcular o invalidar históricos; identificar efectos sin ejecutar otras actuaciones automáticamente.

DA-051 justificado por ocho decisiones, controles separados de política/selección y efectos/alcance/origen, dos Merge y cuatro resultados terminales. Guía de 31 pasos con Documentation junto al elemento y 38 conexiones al existir extremos por nombre/referencia auxiliar; códigos fuera de nombres/descripciones UML. Sin Fork/Join, bucle o espera. Criterio DA 25 conforme por no confirmación voluntaria distinta de fallo/impedimento, sin cancelación de contenido aplicado. Tres conexiones terminales omitidas en primera entrega están confirmadas en imagen/XMI corregidos; no se modifica fuente para acomodar omisión de construcción.

DS reevaluado tras materialización según DS-000 §§5/6.1: origen/fallback y alcance compartido tienen orden de valoración explícito en DA, sin colaboración temporal adicional suficientemente definida para otro diagrama ahora. Ausencia de sistema externo no lo excluye; reevaluar ante responsabilidades con mensajes relevantes o interacción directa. Sin identificador reservado. Guía CU revisada documentalmente con Actor/Use Case/Association coincidentes, sin acreditar materialización en futura vista temática.

Rutas verificadas: CU en CU-09-tipos-configuracion, DA en 04-tipos-y-configuracion y guías por tipo. Índices y seguimiento coordinados; 51 DA en ocho grupos, tres en tipos/configuración. No nueva carpeta, renumeración o cambio de paquetes UML. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Sin modificar esos estados o iniciar clases, datos o implementación. No gestión completa de Configuracion, catálogo/políticas/provisión, reasignación, preferencias personales, hechos académicos/económicos o comunicaciones automáticas. Sin pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-13 mediante imagen DA-051 — Particularizar opciones de Tipo en una Configuracion específica(1).jpg y fav(8).xmi: 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación/decisión 15/16 realmente contenidas en Administrador del Sistema; presentación 14, revalidación 17/18 y aplicación 19 en Sistema. Merge 22 recibe 13/21; Merge 28 impedimentos de 4/6/9/11/18. No confirmación sigue 26/27; cuatro comunicaciones 24/25/27/30 llegan al Fin 31. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de esta unidad; registros materiales previos permanecen como antecedentes. Nombres, Documentation, particiones y conexiones se conservan. Actualización documental sin reconstrucción del diagrama.

Evaluados **43 criterios: 40 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Política/elemento asociado, alcance compartido/origen y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-052 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-052 §7 identifica RF/RN/DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales contrastadas; no comportamiento histórico trasladado automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel de análisis coherente, sin estructura técnica de configuración o árbol impuesta. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen precisar, valorar política/alcance, confirmar, revalidar, aplicar y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 31 nodos; controles separados de política/selección y efectos/alcance, sin acción por hoja. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos coincide en fav(8).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation exacta junto al elemento en cada paso. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Ocho decisiones de autorización, suficiencia, política/elemento asociado, efectos/alcance, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-052 §2 y RF-CFG-005/006/009 justifican controles dentro de política y contrato declarados. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Dieciséis guardas sí/no semánticas y conformes en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation sin referencias auxiliares N01/N31. |
| 15 | las alternativas relevantes están representadas; | Conforme | Nuevo/equivalente, no confirmación, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 22 reúne nuevo/equivalente; Merge 28 cinco impedimentos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join; no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge diferenciados de sincronización; cuatro comunicaciones alcanzan Fin ordinario. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia, transacción o bloqueo técnico anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Confirmación/decisión en Administrador del Sistema; presentación, revalidación y aplicación en Sistema. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases, servicios o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía reutiliza Administrador del Sistema; partición DA no crea Actor nuevo por objetivo. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Tipo, Empresa, perfil y elemento asociado son sujetos/responsabilidades sin Actores adicionales inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Falta de política, elemento asociado/alcance inadmisibles y pérdida de sustento impiden aplicación; conservación limitada diferenciada. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación voluntaria 26/27 distinta de fallo/impedimento, sin reversión de contenido aplicado. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No interrupción definida; cuatro comunicaciones llegan al Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro resultados derivan de propuesta, decisión y conservación realmente comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud, propuesta y confirmación no acreditan particularización completa. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Contenido explícito/heredado, referencia, propuesta y aplicación/conservación diferenciados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra información válida o reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin rollback, copia/versionado íntegros, servicios o técnica transaccional impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; sin PRC inventado y DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 31 pasos, Documentation junto al elemento y 38 conexiones con nombre de extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía secuencial por contexto/política, alcance/origen, confirmación y conservación/convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen corregida legible, guardas visibles y cuatro llegadas a Fin, con cruces diferenciados. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No existen notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(8).xmi comprueba estructura, tipos, Documentation, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen corregida complementa XMI; revisión visual registrada en §4.2. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente y modelo coinciden tras completar las tres conexiones terminales ausentes. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen inicial/fav(7).xmi y corregida/fav(8).xmi identificados en §§4.1/4.2. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara política antes de aplicar, alcance compartido, origen y conservación exigible. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-051 estable en 04-tipos-y-configuracion, con nombre e identificador independientes del CU. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA y seguimiento coordinados con Consolidado; 51 DA en ocho grupos. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

 
**Corrección compatible 2026-10-19 — 1.2 En revisión (§26.254):** actualizadas las referencias explicativas de política al catálogo inicial adaptable DOM-004 y DOM-003 1.8. No prohibición general por familia. La política del uso debe ser conocida; adaptación no elude autorización, alcance compartido u obligaciones/histórico concretos. Guardados en fase En revisión antes de cerrar la corrección.

No se amplía el alcance del recorrido a editar cualquier valor de Configuracion o cambiar anclajes/grupos superiores: esa capacidad general de las fuentes necesita delimitar su cobertura funcional específica. Este CU/DA mantiene particularización acotada de disponibilidad, restricción, prioridad o propuesta de opciones. Administración de nodos sigue en CU-022; provisión/actualización siguen en CU-054/053.

Nombres, Documentation exacta, particiones, flujos, guardas, Actor, Use Case y Association se conservan. La corrección explicativa no requiere otra imagen/XMI del modelo sin cambios ni reevalúa materialmente una entrega nueva; la evidencia consolidada previa mantiene su alcance. No se cambia la guía de construcción por no variar los campos que introduce.

 
**Cierre de corrección compatible 2026-10-19 (§26.254):** **1.2 Consolidado** tras fase En revisión guardada. Revisados los pasajes de política frente a DOM-003 1.8, DOM-004 1.0 y RF-CFG-009/RN-CFG-015 actuales: adaptación por uso sin veto general por familia, conservando condiciones conocidas, autorización, alcance compartido, valores por defecto e histórico. Revisión limitada al cambio explicativo y su coherencia global; no se reutiliza la matriz antigua como si hubiera revisado esta precisión. Nombres, Documentation exacta y recorrido canónico no cambian, sin nueva revisión material o guía que reconstruir. El alcance de particularización de opciones se mantiene; configuración de anclajes/grupos superiores requiere delimitar cobertura funcional posterior.


## 6. Ampliación de selección contextual y correspondencia pendiente

**2026-10-19 — 1.3 Consolidado, mantenimiento §26.258:** anclaje, modo, reglas de función y excepciones se integran en recuperación, propuesta y controles conjuntos existentes, conforme a CU-052 1.3 y DOM-004 1.1 §§10.5–10.6. No añaden decisiones independientes: la suficiencia se resuelve en N06, compatibilidad en N09 y efectos en N11; sus impedimentos confluyen en N28. Confirmación, revalidación, aplicación y conservación mantienen su orden y responsabilidad.

Se actualiza Documentation de diagrama, partición Sistema y N03/N05/N06/N07/N08/N09/N10/N11/N12/N14/N17/N19/N20/N23. Se conservan nombres, tipos, pertenencias, 31 nodos, dos particiones, 38 flujos, ocho decisiones, dos Merge y 16 guardas. La guía §4 contiene el traslado exacto. Documentation de Administrador del Sistema y los demás nodos permanece. Los contrastes de §§4–5 prueban las versiones entonces entregadas, no estos nuevos textos.

Comprobación documental de desarrollo: flujo y estructura conservados; textos nuevos cubren suficiencia esencial sin sustitución ficticia, pertenencia y función contextual, modos, agrupadores vacíos, compatibilidad de reglas previas al cambiar rama, alcance compartido, retirada/fallback, equivalencia completa y revalidación. Pendientes revisión formal/global de la ampliación y contraste imagen/XMI actualizado tras trasladar Documentation a Visual Paradigm. No se afirma nueva inspección material ni cierre actual de esos pendientes.


### 6.1. Cierre material de la ampliación

**Cierre material de la ampliación 2026-10-19 (§26.259):** DA-051 1.3 y guía DA 1.2 contrastados con la imagen DA-051 — Particularizar opciones de Tipo en una Configuracion específica(2).jpg y fav(3).xmi. Confirmados 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y 16 guardas. Nombres, tipos, Documentation de diagrama, particiones y todos los nodos, pertenencias, extremos semánticos/gráficos y guardas coinciden con la fuente. Incluye los nuevos textos de partición Sistema y catorce nodos. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm para DA-051. Imagen legible, nombres completos, guardas y recorridos reconocibles; cruces diferenciados de conexiones. Los archivos se han leído correctamente; los sufijos de subida no son errores documentales.

Confirmación y decisión N15/N16 pertenecen realmente a Administrador del Sistema; presentación N14, revalidación N17/N18 y aplicación N19 a Sistema. Merge N22 recibe N13/N21; N28 recibe impedimentos de N04/N06/N09/N11/N18. No confirmación conserva N26/N27. Las cuatro comunicaciones N24/N25/N27/N30 llegan al mismo Fin N31. Acciones con una entrada y una salida, Inicio sin entrada y Fin sin salida. No se han añadido nodos, bucles, Fork/Join o relaciones por la ampliación.

Se sustituye el pendiente material de §6 y de §26.258; se mantienen sus registros históricos. DA-051 1.3 y guía DA 1.2 conservan Consolidado. Pendiente revisión formal/global de la ampliación; no se presenta este contraste como dicha revisión. DS sin nuevo identificador.


## 7. Revisión formal y global de la ampliación

**Cierre formal y global 2026-10-19 (§26.260):** ampliación de CU-052/DA-051 1.3 y guía DA 1.2 revisada y reconsolidada manteniendo Consolidado. CU-000 §25: 48 criterios, 46 conformes y dos no aplicables (27/28); DA-000 §19: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte criterios específicos de selección contextual y los 17 aspectos de ARQ-000 §21.18 conformes. Contraste material actual cerrado en §26.259; sin cambios adicionales en nombres, Documentation o estructura UML durante esta revisión.

Fuentes y evaluación contextual/global en CU-052 §11: 20 criterios específicos y 17 aspectos de gobierno conformes. Se reevalúan aquí los 43 criterios literales DA-000 §19 para el modelo ampliado actual, con evidencia de §6.1 y §26.259; no se presenta el contraste anterior como entrega nueva.

| Nº | Criterio literal del marco | Evaluación actual | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Controles de propuesta conjunta, política, alcance, equivalencia y conservación justifican el DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-052 1.3 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7 identifican RF/RN/DOM y marcos; DOM-004 1.1/DOM-003 1.9 sustentan ampliación. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Ningún comportamiento histórico se incorpora automáticamente; el catálogo se contrasta desde su fuente vigente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Sin clases técnicas o estructura física; nivel adecuado a la definición funcional disponible. |
| 7 | las actividades tienen un significado claro; | Conforme | §2 distingue recuperar, precisar, valorar, presentar, confirmar, revalidar, aplicar y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 31 nodos; nuevos componentes integrados en controles existentes, sin acción por propiedad u opción. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de los 31 nodos coincide con fuente en fav(3).xmi (§6.1). |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía pasos 01–31 incluye Documentation exacta junto al elemento; §4 guía el mantenimiento. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Ocho decisiones corresponden a condiciones efectivas del recorrido, con alternativas sí/no. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2/4/5 y RF-CFG-005/006/009 justifican suficiencia, compatibilidad y efectos de la selección. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | 16 guardas sí/no coinciden con condiciones y extremos en el XMI actual. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Referencias N01–N31 sólo documentales; nombres y Documentation legibles sin códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Cambio/equivalente, no confirmación, impedimentos y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | N22 reúne nuevo/equivalente; N28 reúne cinco impedimentos sin concurrencia. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join ni concurrencia que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge conserva alternativas; cuatro comunicaciones llegan al mismo Fin, sin Join ficticio. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No concurrencia ni mecanismo transaccional o de bloqueo anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | N15/N16 en Administrador del Sistema; recuperación, valoración y aplicación en Sistema, confirmado por XMI. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones delimitan responsabilidad funcional sin imponer clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Se reutilizan identidades del modelo; no se sustituyen nodos al actualizar Documentation. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin nuevos Actores, servicios, clases o componentes para anclaje/modo. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Falta esencial, combinación incompatible o pérdida de sustento van a N28; límite de conservación a N25. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación N26/N27 distinta de impedimento y fallo; no revierte contenido ya aplicado. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No interrupción definida; finalización ordinaria desde cuatro comunicaciones. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | N24/N25/N27/N30 derivan del recorrido y de lo efectivamente conservado. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitar, proponer y confirmar no prueban aplicación ni conservación completas. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | N05/N07/N12/N19/N23 distinguen referencia, propuesta, origen y resultado conservado. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Conservación limitada comunica lo conocido sin afirmar rollback o borrar hechos válidos. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | No se impone transacción, persistencia de configuración efectiva o copia/versionado íntegros. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM y selección inventario trazables; PRC no exigido ni DS automático. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: tipo, nombre, partición, Documentation y flujos con extremos/guardas junto al paso; fuente canónica enlazada. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Secuencia por contexto, propuesta, controles, confirmación y conservación; ampliación acotada en guía §4. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen (2) legible, nombres completos, guardas y cruces/conexiones reconocibles; contraste §6.1. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar; comportamiento representado en nodos y flujos. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(3).xmi verifica estructura, pertenencias, textos, extremos semánticos/gráficos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Revisión visual de imagen (2) complementa el XMI; ambas evidencias registradas en §26.259. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente DA 1.3 y modelo coinciden incluidos textos nuevos de diagrama, Sistema y catorce nodos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §6.1 identifica imagen/XMI actuales; guía §4.1 traza su traslado desde fuente. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara orden de controles, propuesta conjunta, revalidación y finales respecto al texto CU. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Identificador DA-051, título y carpeta se conservan; la ampliación no crea un diagrama distinto. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario actualizados al cierre; 74 DA y 19 DS sin nueva reserva. |

Guía DA 1.2 sincronizada y contrastada; sin nuevo cambio material tras fav(3).xmi e imagen (2). Permanecen 31 nodos, dos particiones, 38 flujos, ocho decisiones, dos Merge y 16 guardas. Revisión formal/global y correspondencia material cerradas. No nueva imagen/XMI necesaria por registrar este cierre o corregir remisiones documentales de cobertura. DS evaluado sin reserva; guía CU con futura vista temática pendiente independiente.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
