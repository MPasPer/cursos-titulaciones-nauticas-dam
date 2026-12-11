# DA-058 — Mantener la base física de un Buque

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-058 — Mantener la base física de un Buque.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-058 — Mantener la base física de un Buque |
| **Identificador** | DA-058 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-14 |
| **Última revisión** | 2026-10-15 |
| **Descripción** | Representa el mantenimiento de BuqueBase, diferenciando autorización, contexto temporal, correspondencia, admisibilidad de periodos y efectos, equivalencia, confirmación, revalidación y conservación de aplicabilidad e histórico. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-011 · CU-012 · CU-049 · CU-050 · CU-051 · CU-059 · DA-058 |
| **Dependencias** | RF-REC-004 · RN-REC-007 · RN-CEN-004/006 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005 · RN-CFG-009 · DOM-003 §9.4 |
| **Palabras clave** | Buque, BuqueBase, base física, temporalidad, Fecha, Tipo, confirmación, aplicabilidad, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión material y Documentation pendiente](#41-revisión-material-y-documentation-pendiente)
  - [4.2. Corrección confirmada y cierre material](#42-corrección-confirmada-y-cierre-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-059](../../../05-casos-uso/CU-08-recursos-logistica/CU-059-Mantener-la-base-fisica-de-un-Buque.md).

**Documentation exacta del diagrama:**

> Representa el mantenimiento de BuqueBase, diferenciando autorización, contexto temporal, correspondencia, admisibilidad de periodos y efectos, equivalencia, confirmación, revalidación y conservación de aplicabilidad e histórico.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa mantenimiento de base física y confirma o no confirma la propuesta temporal concreta bajo responsabilidad de gestión y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación y recuperación de bases/periodos, correspondencia y admisibilidad temporal, presentación y revalidación de propuesta y conservación de aplicabilidad e histórico sin alterar funciones organizativas o hechos de actividad.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia mantenimiento de base física de un Buque bajo contexto de gestión verificable. | N02 — Solicitar mantenimiento de base física de un Buque |
| N02 | Gestor · Action | Solicitar mantenimiento de base física de un Buque | Solicita conservar base aplicable y evolución temporal de un Buque existente sin inferir Centro de referencia, propiedad o utilización efectiva. | N03 — Identificar Buque y ámbito del mantenimiento |
| N03 | Sistema · Action | Identificar Buque y ámbito del mantenimiento | Identifica Buque, necesidad y alcance para comprobar facultad específica, sin crear sujetos o asumir base activa previa. | N04 — ¿Está autorizado el mantenimiento de base del Buque? |
| N04 | Sistema · Decision Node | ¿Está autorizado el mantenimiento de base del Buque? | Distingue autorización efectiva sobre Buque, actuación y ámbito de ausencia o indeterminación, sin permiso universal de gestión. | [sí] N05 — Precisar propuesta de base y alcance temporal; [no] N28 — Reunir impedimentos de mantenimiento de base |
| N05 | Gestor · Action | Precisar propuesta de base y alcance temporal | Precisa establecimiento, cambio o finalización de aplicabilidad con base, ubicación, periodos y fundamento pertinentes como propuesta conjunta acotada. | N06 — Recuperar bases, periodos y reglas aplicables |
| N06 | Sistema · Action | Recuperar bases, periodos y reglas aplicables | Recupera referencias previas, temporalidad, condiciones, clasificaciones y usos afectados pertinentes, diferenciando ausencia conocida de información esencial desconocida. | N07 — ¿Es suficiente el contexto temporal de la base? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto temporal de la base? | Comprueba Buque, propuesta, referencias y reglas esenciales interpretables, sin inventar bases anteriores, extremos de periodo o políticas de simultaneidad. | [sí] N08 — Contrastar Buque, base y temporalidad previos; [no] N28 — Reunir impedimentos de mantenimiento de base |
| N08 | Sistema · Action | Contrastar Buque, base y temporalidad previos | Contrasta identidad y significado de Buque, base y ubicación junto con periodos previos y propuesta, sin equiparar coincidencia física con identidad o función. | N09 — ¿Es inequívoca la correspondencia de base y periodos? |
| N09 | Sistema · Decision Node | ¿Es inequívoca la correspondencia de base y periodos? | Comprueba correspondencia contextual y temporal suficientemente sustentada, sin fusionar, reasignar o reparar identidades y periodos por nombre o ubicación coincidentes. | [sí] N10 — Valorar admisibilidad y efectos temporales del conjunto; [no] N28 — Reunir impedimentos de mantenimiento de base |
| N10 | Sistema · Action | Valorar admisibilidad y efectos temporales del conjunto | Valora propuesta completa, condiciones, periodos afectados, solapamientos según reglas y preservación histórica, sin unicidad o simultaneidad universales ni recorte automático de intervalos. | N11 — ¿Es admisible la propuesta de mantenimiento de base? |
| N11 | Sistema · Decision Node | ¿Es admisible la propuesta de mantenimiento de base? | Comprueba conjunto permitido y sustentado; componente esencial incompatible, regla desconocida o reparación ajena impide aplicación afirmativa. | [sí] N12 — ¿Ya está conservada la situación equivalente completa?; [no] N28 — Reunir impedimentos de mantenimiento de base |
| N12 | Sistema · Decision Node | ¿Ya está conservada la situación equivalente completa? | Comprueba mismo Buque, base y ubicación funcional, periodos, condiciones y alcance realmente conservados; etiqueta o antecedente finalizado no acredita equivalencia actual. | [sí] N13 — Conservar trazabilidad de mantenimiento equivalente; [no] N14 — Presentar propuesta de base y efectos temporales |
| N13 | Sistema · Action | Conservar trazabilidad de mantenimiento equivalente | Conserva solicitud y situación equivalente completa sin duplicar base o periodos, reactivar antecedentes o generar cambio ficticio. | N22 — Reunir mantenimiento nuevo o equivalente de base |
| N14 | Sistema · Action | Presentar propuesta de base y efectos temporales | Presenta diferencias, periodos afectados, alcance e implicaciones históricas pertinentes de la propuesta admisible, sin afirmar aplicación o cambio ya efectivo. | N15 — Confirmar o no confirmar la propuesta de base |
| N15 | Gestor · Action | Confirmar o no confirmar la propuesta de base | Confirma o no confirma la propuesta concreta presentada con sus efectos temporales y alcance, sin permitir eludir condiciones o ampliar silenciosamente el mantenimiento. | N16 — ¿Se confirma la propuesta de mantenimiento de base? |
| N16 | Gestor · Decision Node | ¿Se confirma la propuesta de mantenimiento de base? | Distingue confirmación voluntaria de la propuesta presentada de no confirmación previa, sin confundir esta última con fallo o reversión de cambios aplicados. | [sí] N17 — Revalidar Buque, base y periodos antes de aplicar; [no] N26 — Conservar no confirmación de propuesta de base |
| N17 | Sistema · Action | Revalidar Buque, base y periodos antes de aplicar | Antes de aplicar, comprueba propuesta confirmada, Buque, base, periodos afectados, reglas y antecedentes, autorización y alcance actuales sin sobrescribir cambios intervenidos. | N18 — ¿Sigue siendo admisible la propuesta de base confirmada? |
| N18 | Sistema · Decision Node | ¿Sigue siendo admisible la propuesta de base confirmada? | Comprueba continuidad del conjunto confirmado; cambio relevante, aparición de equivalente o indeterminación impide aplicar condiciones anteriores sin duplicar, ampliar o sobrescribir. | [sí] N19 — Aplicar mantenimiento de base permitido y sustentado; [no] N28 — Reunir impedimentos de mantenimiento de base |
| N19 | Sistema · Action | Aplicar mantenimiento de base permitido y sustentado | Aplica únicamente establecimiento, cambio o finalización de aplicabilidad confirmados y todavía admisibles, sin cambiar Centro de referencia o registrar desplazamiento y uso efectivos. | N20 — Conservar base, periodos y fundamento del mantenimiento |
| N20 | Sistema · Action | Conservar base, periodos y fundamento del mantenimiento | Conserva base y aplicabilidad o finalización, significado, condiciones y alcance exigibles, diferenciando propuesta, efecto temporal y conservación realmente lograda. | N21 — Preservar evolución de bases y referencias históricas |
| N21 | Sistema · Action | Preservar evolución de bases y referencias históricas | Preserva valores y referencias para reconstruir bases por periodo independientemente de Auditoria, sin reescribir Actas, prácticas, asignaciones, desplazamientos o Resultados anteriores. | N22 — Reunir mantenimiento nuevo o equivalente de base |
| N22 | Sistema · Merge Node | Reunir mantenimiento nuevo o equivalente de base | Reúne mantenimiento nuevo o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible. | N23 — ¿Se ha conservado el alcance de base exigible? |
| N23 | Sistema · Decision Node | ¿Se ha conservado el alcance de base exigible? | Comprueba base y periodos o finalización, fundamento, alcance e histórico o trazabilidad exigibles, diferenciando completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N24 — Comunicar mantenimiento de base y alcance conservados; [no] N25 — Comunicar límites de conservación de base |
| N24 | Sistema · Action | Comunicar mantenimiento de base y alcance conservados | Comunica situación y alcance realmente conservados con su significado temporal, sin afirmar propiedad, disponibilidad para actividad o utilización efectiva del Buque. | N31 — Fin |
| N25 | Sistema · Action | Comunicar límites de conservación de base | Comunica alcance conocido y límites esenciales sin afirmar mantenimiento completo, ausencia absoluta de efectos, rollback o reparación automática. | N31 — Fin |
| N26 | Sistema · Action | Conservar no confirmación de propuesta de base | Conserva no confirmación voluntaria y trazabilidad exigible sin aplicar la propuesta ni revertir mantenimientos anteriores válidos. | N27 — Comunicar propuesta de base no confirmada |
| N27 | Sistema · Action | Comunicar propuesta de base no confirmada | Comunica propuesta no confirmada y situación previa conservada, diferenciando ausencia de aplicación de impedimento, fallo o cancelación posterior. | N31 — Fin |
| N28 | Sistema · Merge Node | Reunir impedimentos de mantenimiento de base | Reúne falta de autorización, contexto insuficiente, correspondencia ambigua, propuesta inadmisible o pérdida de sustento tras confirmación como alternativas previas a aplicación. | N29 — Conservar motivo de mantenimiento de base impedido |
| N29 | Sistema · Action | Conservar motivo de mantenimiento de base impedido | Conserva motivo y trazabilidad permitidos sin reparar periodos, crear sujetos, reasignar base o aplicar la propuesta impedida automáticamente. | N30 — Comunicar mantenimiento de base impedido |
| N30 | Sistema · Action | Comunicar mantenimiento de base impedido | Comunica impedimento y límites permitidos sin atribuir mantenimiento aplicado, base completa o consecuencias de actividad no realizadas. | N31 — Fin |
| N31 | Sistema · Activity Final Node | Fin | Finaliza con mantenimiento de base y alcance conservados, límites de conservación, propuesta no confirmada o actuación impedida sin extender resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Ocho decisiones: autorización, suficiencia temporal, correspondencia inequívoca, admisibilidad conjunta, equivalencia completa, confirmación, continuidad de propuesta confirmada y conservación exigible. Gestor confirma; Sistema controla condiciones y conserva. Simultaneidad de bases según reglas no es concurrencia UML.

Gestor contiene Inicio/solicitud/propuesta 1/2/5 y confirmación 15/16; Sistema restantes. Revalida 17/18 antes de aplicar 19. Merge 22 recibe equivalente/nuevo desde 13/21; Merge 28 cinco impedimentos de 4/7/9/11/18. No confirmación 16 conduce a 26/27, separada de impedimentos. Cuatro comunicaciones 24/25/27/30 llegan a Fin 31. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera o interrupción definidos.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-15:** CU-059, DA-058 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36); no confirmación voluntaria separada de fallos evaluada en criterio 25. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Resto de gestión de Buque, Centro, recursos y ajustes de otros diagramas mantiene fronteras/pendientes independientes.


### 4.1. Revisión material y Documentation pendiente

**Revisión material 2026-10-15:** imagen DA-058 — Mantener la base física de un Buque.jpg y fav(2).xmi de esta entrega. Confirmados 31 nodos, dos particiones, 38 Control Flows, ocho Decision Nodes, dos Merge Nodes y dieciséis guardas. Nombres, tipos, pertenencias, extremos, guardas, Documentation del diagrama/particiones y restantes nodos coinciden con fuente y guía. Flujos sin nombre y sin elementos estructurales adicionales o duplicados.

**Única corrección pendiente:** Documentation vacía en Decision Node ¿Se confirma la propuesta de mantenimiento de base?, paso 16, partición Gestor. Incorporar el texto canónico ya definido en fuente y guía:

> Distingue confirmación voluntaria de la propuesta presentada de no confirmación previa, sin confundir esta última con fallo o reversión de cambios aplicados.

Mantener nombre, tipo y partición. Conexiones existentes correctas: Confirmar o no confirmar la propuesta de base → ¿Se confirma la propuesta de mantenimiento de base?, sin nombre ni guarda; salida [sí] → Revalidar Buque, base y periodos antes de aplicar; salida [no] → Conservar no confirmación de propuesta de base. No modificar guardas o comportamiento para acomodar la omisión documental. Texto funcional sin códigos internos.

Gestor contiene Inicio, solicitud, precisión y confirmación en 1/2/5/15/16 por pertenencia real XMI y distribución visual; Sistema restantes. Revalidación 17/18 anterior a aplicación 19. Merge 22 recibe equivalente/nuevo desde 13/21; Merge 28 cinco impedimentos desde 4/7/9/11/18. No confirmación 16 conduce a 26/27, separada de impedimento/fallo. Cuatro comunicaciones 24/25/27/30 alcanzan Fin 31 mediante flujos sin nombre ni guarda. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones llevan salidas guardadas; recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera o interrupción.

Imagen legible, nombres completos, guardas visibles, recorridos identificables y cruces diferenciados de convergencias mediante saltos. Sin ajustes gráficos o estructurales adicionales. La omisión de Documentation no se observa en la imagen y se confirma en XMI; revisión visual no sustituye contraste interno. Temporalidad y efectos conjuntos, equivalencia, confirmación/revalidación y conservación diferenciadas. Base física no equivale a Centro de referencia, propiedad, disponibilidad para actividad o uso efectivo, e histórico preservado. Sin reglas universales de exclusividad o simultaneidad añadidas.

Contraste material completo abierto hasta trasladar Documentation del paso 16 y confirmar con XMI actualizado. Imagen actual conserva revisión de distribución si estructura/nombres no cambian. CU, fuente DA y guía DA mantienen 0.1 En elaboración, con revisión formal/global, fase En revisión y primera consolidación pendientes. Guía CU con materialización futura pendiente independiente. DS evaluado sin nuevo identificador; omisión textual no añade colaboración temporal. Rutas CU-08/DA03 y cierres anteriores conservados; otros ajustes terminológicos conservan su propio seguimiento. Imagen/XMI aportados sin modificación; sufijo de fav(2).xmi no es error documental.


### 4.2. Corrección confirmada y cierre material

**Corrección confirmada y contraste material cerrado 2026-10-15:** fav(3).xmi incorpora la Documentation canónica de la decisión ¿Se confirma la propuesta de mantenimiento de base? (paso 16, Gestor):

> Distingue confirmación voluntaria de la propuesta presentada de no confirmación previa, sin confundir esta última con fallo o reversión de cambios aplicados.

Recontrastados todos los elementos de DA-058: 31 nodos, dos particiones, 38 Control Flows, ocho Decision Nodes, dos Merge y dieciséis guardas. Nombres, tipos, Documentation de diagrama/particiones/nodos, pertenencias, extremos y guardas coinciden con fuente/guía, sin diferencias ni elementos adicionales/duplicados. Flujos sin nombre. Cada Action una entrada; Inicio ninguna y Fin sin salida. Gestor contiene 1/2/5/15/16; Sistema restantes. Revalidación 17/18 antes de aplicación 19; Merge 22 recibe 13/21 y Merge 28 cinco impedimentos desde 4/7/9/11/18. No confirmación 16 conduce a 26/27, separada de fallo/impedimento. Cuatro comunicaciones 24/25/27/30 llegan a Fin 31. Sólo decisiones con salidas guardadas; recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera o interrupción.

La imagen DA-058 — Mantener la base física de un Buque.jpg de la entrega anterior mantiene la revisión visual de distribución y recorridos. El nuevo XMI confirma texto y estructura sin afirmar recepción de imagen nueva. La única omisión anterior queda cerrada; no se modifica comportamiento o Documentation canónica para acomodar la herramienta. Imagen y exportaciones se conservan como evidencias sin modificación; sufijo de fav(3).xmi no es error documental.

Sin correcciones pendientes en Visual Paradigm para este DA. CU, fuente DA y guía DA permanecen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión persistida y primera consolidación. Guía CU con materialización futura pendiente independiente. DS evaluado sin colaboración temporal adicional suficientemente definida, sin nuevo identificador. Cierres previos, rutas CU-08/DA03 y seguimiento terminológico de otros diagramas conservados. Este cierre sustituye el pendiente del paso 16 registrado con fav(2).xmi; no extiende conformidad a otros diagramas de la exportación.


**Cierre formal 2026-10-15:** fase En revisión completada; 1.0 Consolidado. Registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura del CU.

RF-REC-004/RN-REC-007 y DOM-003 §9.4 fundamentan BuqueBase con aplicabilidad por periodo e histórico reconstruibles. RN-CEN-004/006 mantiene funciones distintas pese a coincidencia física. CU concreta solicitud, propuesta, confirmación/revalidación y controles ordinarios; fuentes no detallan ese procedimiento ni Actor expreso. Gestor canónico según CU-000 §9.5 bis bajo autorización específica RN-SEG-001 sobre Buque, actuación y alcance real, incluidas Empresas/referencias de ubicación pertinentes. Sin PRC, segundo aprobador o Administrador obligatorio inventados. Buque, base, Centro y titular declarado sujetos, no nuevos Actores o permiso universal.

Una propuesta conjunta acotada para un Buque existente: establecer, cambiar o finalizar aplicabilidad de base, sin CRUD universal, alta masiva, borrado físico o creación de sujetos/lugares ficticios. Ausencia conocida de base distinta de datos desconocidos; no base activa universal obligatoria. Finalización conserva antecedente sin sustituta automática; cambio no registra movimiento efectivo. Una base pertenece a un Buque y este puede disponer de cero/múltiples bases históricas. Base puede ser puerto, marina, instalación, almacén, ubicación terrestre, Centro si coincide físicamente u otro lugar adecuado; no puerto universal o propiedad jurídica inferida. Centro de referencia opcional e independiente, no cambiado por mantenimiento físico.

Contexto y correspondencia de identidad/significado de Buque, base/localización, periodos, condiciones y referencias de usos afectados sustentados, sin inferir por nombre, dirección o Centro coincidente. Ambigüedad/contradicción esencial impide sin fusión, reasignación o reparación. Localización suficiente según necesidad sin coordenadas, geocodificación, formato técnico o clase nueva impuestos. Base actual no demuestra lugar efectivo o Buque utilizado en hechos anteriores.

Temporalidad funcional suficiente para reconstruir qué base correspondía en cada periodo, con Fecha/Tipo cuando proceda y naturaleza/precisión/fundamento conocidos. Sin extremos, duración, instante exacto o zona horaria universales inventados. Periodo abierto sustentado distinto de fin desconocido. Propuesta futura, aplicabilidad en periodo considerado y hecho histórico diferenciados; registrar previsión no demuestra efecto ya realizado ni impone ejecución automática o espera de interacción. Efectos sobre bases/periodos y referencias valorados como conjunto sin cerrar todos los antecedentes o reemplazar pasado.

DOM-003 §9.4 condiciona simultaneidad de bases a reglas funcionales: cardinalidad histórica múltiple no autoriza concurrencia temporal por sí sola ni impone exclusividad universal. Evaluar solapamientos cuando sean pertinentes con las reglas existentes; falta de sustento esencial impide afirmación sin inventar permiso/prohibición, recortar intervalos o reparar contradicciones. Concurrencia temporal no es Fork/Join de ejecución. Este límite de información es un recorrido de impedimento explícito, no una regla provisional presentada como definitiva.

Clasificación de base por Tipo sólo cuando corresponda, independiente de naturaleza de Fecha. RF-CFG-005/RN-CFG-009 para descripción general, rama/anclaje, agrupadores, hojas y otros nodos admitidos. Extensiones compatibles por catálogo/reglas sin código por opción; etiquetas entre ramas conservan identidad contextual, sin lista cerrada, profundidad universal o capacidad nueva por etiqueta. Disponibilidad no acredita admisibilidad universal. No clase de Tipo paralela, catálogo de puertos obligatorio o clasificación de base impuesta donde fuente no la exige. Direccion/Enlace pertinentes sólo por necesidad/reglas/alcance; sin crear contacto o localización obligatorios para toda base.

Admisibilidad de conjunto por propuesta, temporalidad, condiciones y efectos; componente/regla esencial incompatible/desconocido impide sin aplicar sólo partes aceptables. Equivalencia completa exige mismo Buque, base y ubicación funcional, periodos, condiciones y alcance realmente conservados, no etiqueta o lugar coincidente. Antecedente finalizado/retirado/indeterminado no se reactiva o modifica para aparentar equivalencia. Reiteración conserva trazabilidad sin duplicación o cambio ficticio. Reparación de periodos y reasignación de Buque mantienen fronteras ajenas.

Propuesta nueva admisible presentada con diferencias, periodos afectados, alcance e implicaciones históricas; Gestor confirma o no confirma esa propuesta concreta. No confirmación voluntaria previa separada de impedimento/fallo y de cancelación de cambios aplicados, sin rollback o segundo aprobador. Revalidar propuesta confirmada, Buque, base, periodos afectados, reglas/Tipo, antecedentes, autorización y alcance antes de aplicar. Cambio relevante, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente. Propuesta modificada necesitaría nueva valoración/confirmación, sin bucle, espera, bloqueo, transacción o reintentos técnicos impuestos.

Propuesta, confirmación, aplicación y conservación diferenciadas. Conservar base/periodos o finalización, significado, condiciones, fundamento/alcance e histórico o trazabilidad exigibles. Parcialidad/fallo/indeterminación esenciales no acredita completitud, ausencia absoluta de efectos o reversión. Informar límite no sustituye obligación esencial; conservar lo válido e identificar otras actuaciones sin ejecutarlas. Incidencia de comunicación no borra mantenimiento válido. Histórico funcional independiente de Auditoria y base actual, mediante referencias/valores suficientes sin copia o versionado íntegros universales.

Cambio posterior no reescribe Actas, prácticas, lugares efectivos, Buques usados, asignaciones, Desplazamientos o Resultados anteriores. Base no acredita disponibilidad/adecuación para actividad, asignación o utilización efectiva. CU-011 §12.3 usa RF-REC-004 como contexto y excluye mantenimiento completo de BuqueBase; CU-012 conserva desplazamiento. CU-049/050/051 mantiene funciones de Centro. Compartir contexto no crea include/extend. Fuera identidad Buque, Centro de referencia, propiedad, crear lugares/contactos, uso de recursos, actividades/comunicaciones, administración de Tipo, permisos/políticas ausentes y persistencia. Cierres previos preservados.

DA-058 y guía conservan 31 pasos y 38 conexiones al existir extremos con nombre completo y referencia auxiliar; Documentation junto a cada elemento, códigos fuera de textos UML. Ocho decisiones, dos Merge y cuatro comunicaciones terminales. No confirmación voluntaria distinta de fallo/impedimento: criterio DA 25 conforme. Sin concurrencia de ejecución, interrupciones o notas UML: criterios 17/26/36 no aplicables. Omisión de Documentation del paso 16 corregida en fav(3).xmi; texto canónico y comportamiento no alterados para acomodar herramienta. Contraste completo cerrado; imagen previa conserva revisión visual sin afirmar imagen nueva.

DS reevaluado según DS-000 §§5/6.1: propuesta, comprobación contextual, confirmación/revalidación y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. Periodo no representa espera y simultaneidad de bases no implica interacción concurrente. No inventar geocodificador, proveedor o agenda para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante mensajes relevantes. Sin nuevo identificador. Guía CU revisada documentalmente: Gestor, Use Case, Association y Documentation coincidentes; materialización futura en vista temática útil pendiente, sin acreditarla.

Rutas verificadas: CU-08-recursos-logistica, DA 03-planificacion-y-recursos y guías por tipo. Índices/panel coordinados: 58 DA en diez grupos, cuatro en planificación/recursos. Sin carpetas nuevas, renumeración o cambios de paquetes/modelos UML. Terminología vigente elemento asociado/proceso asociado preservada. Otros ajustes textuales mantienen su seguimiento independiente; cierre material de este DA no acredita otros diagramas. Fuentes RF/DOM/NOM conservan sus estados. Sin agrupamientos, clases, datos o implementación y ningún pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-15 con imagen DA-058 — Mantener la base física de un Buque.jpg de la entrega inicial y fav(3).xmi corregido: 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes, incluida decisión del paso 16. Gestor contiene 1/2/5/15/16; Sistema restantes. Revalida 17/18 antes de aplicación 19. Merge 22 recibe 13/21; Merge 28 cinco impedimentos de 4/7/9/11/18. No confirmación 16 conduce a 26/27. Cuatro comunicaciones 24/25/27/30 llegan a Fin 31. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Imagen previa conserva revisión visual, nuevo XMI confirma texto y estructura sin afirmar recepción de imagen nueva. Sin correcciones pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad; omisión y corrección material permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Sin nuevas correcciones o reconstrucción del diagrama.

Evaluados **43 criterios: 40 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Temporalidad, efectos conjuntos, confirmación y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-059 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-059 §7 identifica RF-REC/RN-REC/DOM directas y fuentes contextuales. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales contrastadas; ninguna construcción histórica importada automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Análisis coherente con D14 sin mecanismo de almacenamiento impuesto. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen propuesta, contraste temporal, efectos, confirmación, aplicación y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 31 nodos; sin acción por campo o periodo, modalidades del mismo objetivo. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation completa conforme en XMI corregido, incluida decisión del paso 16. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation exacta junto al elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Ocho decisiones de autorización, suficiencia, correspondencia, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-059 §2 concreta controles con RF-REC-004/RN-REC-007 y DOM-003 §9.4. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Dieciséis guardas sí/no conformes; recuperación hacia suficiencia sin guarda. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation legibles sin códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Nuevo/equivalente, no confirmación, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 22 recibe 13/21; Merge 28 cinco impedimentos desde 4/7/9/11/18. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join: no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge como convergencias alternativas sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Simultaneidad temporal de bases no representa concurrencia de ejecución o mecanismo técnico. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor contiene 1/2/5/15/16; Sistema restantes, confirmado por XMI y distribución visual. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor canónico reutilizado en guía; sin Actor específico por objetivo. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Buque, BuqueBase, Centro y titular son sujetos, no Actores nuevos. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Suficiencia/identidad/reglas temporales desconocidas o cambio previo impiden afirmación. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación voluntaria 16→26/27 separada de impedimento/fallo y sin revertir mantenimiento previo. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; cuatro comunicaciones alcanzan Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro resultados derivados de admisibilidad, confirmación y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Confirmación/aplicación no acredita mantenimiento completamente conservado. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Propuesta futura, aplicabilidad por periodo, hecho histórico y conservación diferenciados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra lo válido o reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin geocodificación, agenda automática, bloqueo, persistencia o rollback impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado y sin PRC inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 31 pasos con Documentation junto al elemento y 38 conexiones por nombres completos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía progresiva por contexto/correspondencia, propuesta/confirmación y conservación/convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible con guardas, cruces diferenciados, no confirmación separada y cuatro llegadas al Fin. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(3).xmi recontrasta tipos, textos, pertenencias y flujos, incluida Documentation corregida del paso 16. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen previa aporta revisión visual; nuevo XMI confirma texto/estructura sin afirmar imagen nueva. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente/modelo coinciden: 31 nodos, dos particiones y 38 flujos tras corrección documental. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen, fav(2).xmi inicial y fav(3).xmi corregido trazados en fuente §§4.1/4.2 y guía §§3.1/3.2. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara base temporal, equivalencia y efectos sin confundir Centro, disponibilidad o uso efectivo. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-058 estable en 03-planificacion-y-recursos con identidad propia. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA/inventario coordinados: 58 DA, diez grupos y cuatro en planificación/recursos. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
