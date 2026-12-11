# DA-048 — Registrar la participación de un Centro en un Acta

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-048 — Registrar la participación de un Centro en un Acta.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-048 — Registrar la participación de un Centro en un Acta |
| **Identificador** | DA-048 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-13 |
| **Descripción** | Representa el registro de participación de Centro en Acta, diferenciando autorización, función admisible, conjunto con Centro principal único, equivalencia y conservación exigible, sin alterar adscripción a Empresa o confundir lugares físicos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-011 · CU-014 · CU-016 · CU-048 · CU-049 · DA-048 |
| **Dependencias** | RF-CEN-002/003; RF-CEN-001/004 como fronteras · RN-ACT-005 · RN-CEN-001/002/003/004/006 · RN-AUD-001/002/003 · RN-SEG-001 · DOM-003 §§7.2–7.8 |
| **Palabras clave** | Centro, Acta, función contextual, ActaCentro, principal único, Tipo, adscripción, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión material y ajustes visuales pendientes](#41-revisión-material-y-ajustes-visuales-pendientes)
  - [4.2. Cierre material tras ajustes visuales](#42-cierre-material-tras-ajustes-visuales)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-049](../../../05-casos-uso/CU-08-recursos-logistica/CU-049-Registrar-la-participacion-de-un-Centro-en-un-Acta.md).

**Documentation exacta del diagrama:**

> Representa el registro de participación de Centro en Acta, diferenciando autorización, función admisible, conjunto con Centro principal único, equivalencia y conservación exigible, sin alterar adscripción a Empresa o confundir lugares físicos.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa función contextual de Centro en Acta bajo responsabilidad de gestión y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación, valoración de función y conjunto con principal único, registro contextual y conservación de histórico y alcance sin cambiar adscripción o funciones físicas.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de registro de participación y función de Centro en Acta existente. | N02 — Solicitar registro de participación de Centro |
| N02 | Gestor · Action | Solicitar registro de participación de Centro | Solicita registrar función contextual de Centro en Acta sin afirmar adscripción empresarial, utilización física o docencia realizada. | N03 — Identificar Acta y Centro |
| N03 | Sistema · Action | Identificar Acta y Centro | Identifica Acta y Centro existentes sin crear identidades, exigir adscripción a Empresa o confundir Centro con lugar físico. | N04 — ¿Está autorizado el registro de Centro? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro de Centro? | Comprueba autorización efectiva del Gestor para registrar participación de Centro en el ámbito solicitado sin autorización universal. | [sí] N05 — Recuperar contexto y participaciones de Centros; [no] N21 — Reunir impedimentos de participación de Centro |
| N05 | Sistema · Action | Recuperar contexto y participaciones de Centros | Recupera condiciones y participaciones anteriores del Acta, incluido principal de referencia, sin deducir participación de Plantilla o adscripción empresarial. | N06 — ¿Es suficiente el contexto de participación de Centro? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de participación de Centro? | Comprueba identidades y contexto esenciales interpretables sin fabricar relaciones o aceptar información desconocida como válida. | [sí] N07 — Precisar función de Centro y alcance; [no] N21 — Reunir impedimentos de participación de Centro |
| N07 | Gestor · Action | Precisar función de Centro y alcance | Precisa función contextual, fundamentos y datos exigibles sin convertirla en característica permanente del Centro o prueba de otra función física. | N08 — Valorar función y condiciones de participación |
| N08 | Sistema · Action | Valorar función y condiciones de participación | Valora función, apartado y hoja admisibles de Tipo cuando corresponda, fundamento y condiciones reales sin inventar adscripción o documentación universal. | N09 — ¿Es admisible la función y el registro? |
| N09 | Sistema · Decision Node | ¿Es admisible la función y el registro? | Comprueba función y registro legítimos e interpretables, sin aceptar clasificación ajena, condición esencial desconocida o actuación incompatible. | [sí] N10 — Comprobar conjunto y Centro principal; [no] N21 — Reunir impedimentos de participación de Centro |
| N10 | Sistema · Action | Comprobar conjunto y Centro principal | Comprueba participaciones del Acta, principal establecido y alcance resultante del registro sin contar sólo relación aislada o inferir principalidad por dirección o antigüedad. | N11 — ¿Se preserva un Centro principal único? |
| N11 | Sistema · Decision Node | ¿Se preserva un Centro principal único? | Comprueba principal único determinable y preservado sin crear otro, sustituir el existente o reparar inconsistencia automáticamente como simple registro. | [sí] N12 — ¿Está conservada una participación de Centro equivalente completa?; [no] N21 — Reunir impedimentos de participación de Centro |
| N12 | Sistema · Decision Node | ¿Está conservada una participación de Centro equivalente completa? | Comprueba Acta, Centro, función, fundamento, alcance y contexto temporal pertinentes ya conservados sin equivalencia sólo por pareja o etiqueta. | [sí] N13 — Conservar trazabilidad de participación de Centro existente; [no] N14 — Registrar participación de Centro sustentada |
| N13 | Sistema · Action | Conservar trazabilidad de participación de Centro existente | Conserva trazabilidad exigible de solicitud y alcance anterior verificado sin duplicar participación o principal ni afirmar novedad no registrada. | N17 — Reunir participación de Centro nueva o existente |
| N14 | Sistema · Action | Registrar participación de Centro sustentada | Registra función contextual legítima o novedad compatible preservando principal establecido, sin adscribir Centro a Empresa o atribuir función a otros contextos. | N15 — Conservar función y fundamentos de Centro |
| N15 | Sistema · Action | Conservar función y fundamentos de Centro | Conserva función, alcance, datos y fundamentos exigibles con significado contextual sin convertirlos en permiso, propiedad jurídica o habilitación de lugar. | N16 — Conservar histórico de participación de Centro |
| N16 | Sistema · Action | Conservar histórico de participación de Centro | Preserva antecedentes y contexto de interpretación sin sobrescribir silenciosamente histórico o reinterpretarlo desde Tipo, Centro, Empresa o condiciones actuales modificados. | N17 — Reunir participación de Centro nueva o existente |
| N17 | Sistema · Merge Node | Reunir participación de Centro nueva o existente | Reúne novedad conservada o participación completa equivalente anterior como alternativas antes de comprobar alcance exigible, sin concurrencia. | N18 — ¿Se ha conservado el alcance de participación exigible? |
| N18 | Sistema · Decision Node | ¿Se ha conservado el alcance de participación exigible? | Comprueba participación, función, fundamento, histórico o trazabilidad exigibles y coherencia de principalidad en conjunto conocido, sin declarar completos datos esenciales ausentes. | [sí] N19 — Comunicar participación de Centro y alcance conservados; [no] N20 — Comunicar límites de conservación de participación de Centro |
| N19 | Sistema · Action | Comunicar participación de Centro y alcance conservados | Comunica función contextual nueva o equivalente y alcance realmente conservados con principal único preservado, sin afirmar adscripción, uso físico o docencia efectiva. | N24 — Fin |
| N20 | Sistema · Action | Comunicar límites de conservación de participación de Centro | Comunica alcance conocido, parcialidad, fallo o indeterminación esencial sin fabricar registro completo, ausencia absoluta de cambios o rollback automático. | N24 — Fin |
| N21 | Sistema · Merge Node | Reunir impedimentos de participación de Centro | Reúne falta de autorización, contexto insuficiente, función inadmisible o principalidad incompatible como alternativas previas al registro, sin concurrencia. | N22 — Conservar motivo de impedimento de participación de Centro |
| N22 | Sistema · Action | Conservar motivo de impedimento de participación de Centro | Conserva motivo y trazabilidad permitidos sin crear participación ficticia, borrar antecedentes válidos o revelar información no autorizada. | N23 — Comunicar registro de Centro impedido |
| N23 | Sistema · Action | Comunicar registro de Centro impedido | Comunica impedimento y límites permitidos sin afirmar ausencia de toda intervención material o reparación de inconsistencias anteriores. | N24 — Fin |
| N24 | Sistema · Activity Final Node | Fin | Finaliza con participación y alcance conservados, límites de conservación o registro impedido sin atribuir otras funciones, adscripción o actuaciones automáticas. | Sin salida |

## 3. Decisiones y convergencias

Seis decisiones: autorización, suficiencia, función admisible, conjunto con principal único, equivalencia y conservación exigible. La validez de relación aislada no basta para admitir conjunto incompatible. Principal ya conservado puede ser equivalente; función adicional no principal compatible mantiene la restricción. Sin sustitución del principal o reparación automática dentro del registro.

Dos Merge: nuevo/existente en paso 17 e impedimentos de pasos 4/6/9/11 en paso 21. Tres comunicaciones de pasos 19/20/23 alcanzan Fin del paso 24. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle o espera futura. Adscripción y lugares físicos independientes.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-13:** CU-049, DA-048 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierta gestión completa de Centros, sustitución del principal o adscripción organizativa.


### 4.1. Revisión material y ajustes visuales pendientes

**Revisión material 2026-10-13:** imagen DA-048 — Registrar la participación de un Centro en un Acta.jpg y fav(2).xmi de esta entrega. Contraste estructural conforme: 24 nodos, dos particiones, 29 Control Flows, seis Decision Nodes, dos Merge Nodes y doce guardas. Nombres completos, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas coinciden. Gestor contiene Inicio, solicitud y precisión de función; Sistema las demás responsabilidades. Cada Action una entrada; Inicio ninguna y Fin sin salida. Cuatro impedimentos convergen en el Merge del paso 21; nuevo/equivalente en el del paso 17; tres comunicaciones alcanzan Fin.

La imagen permite seguir recorridos y cruces; la comprobación del conjunto y principal único precede a equivalencia y registro. Se detectan dos nombres visuales truncados con puntos suspensivos, aunque el XMI conserva los nombres completos correctos:

| Paso de la guía | Nombre completo que debe verse | Ajuste exclusivamente visual |
| --- | --- | --- |
| 20 | Comunicar límites de conservación de participación de Centro | Ampliar ancho o alto de la Action hasta mostrar el nombre íntegro |
| 22 | Conservar motivo de impedimento de participación de Centro | Ampliar ancho o alto de la Action hasta mostrar el nombre íntegro |

No renombrar elementos ni cambiar Documentation, tipos, particiones, guardas o conexiones. Puede ajustarse distribución local para que los flujos mantengan legibilidad al ampliar las acciones. No reducir o abreviar nombres para ocultar el truncamiento. Aportar una imagen actualizada para comprobar lectura completa; no es necesario otro XMI si únicamente cambia tamaño/distribución gráfica.

Contraste estructural cerrado; cierre material global pendiente de los dos ajustes visuales y su confirmación. Fuente y guía siguen 0.1 En elaboración; revisión formal/global pendiente. El nombre fav(2).xmi no implica por sí solo error de nomenclatura. DS reevaluado sin nuevo identificador; la representación no introduce colaboración temporal adicional confirmada. Futura vista CU pendiente independiente.


### 4.2. Cierre material tras ajustes visuales

**Cierre material 2026-10-13:** imagen actualizada DA-048 — Registrar la participación de un Centro en un Acta(1).jpg revisada. Los nombres de pasos 20 y 22 se muestran completos: Comunicar límites de conservación de participación de Centro y Conservar motivo de impedimento de participación de Centro. Ampliación gráfica conforme, sin truncamiento o ajustes de legibilidad pendientes.

La imagen mantiene los recorridos, particiones, decisiones, guardas, convergencias y las tres comunicaciones hacia Fin. La comprobación de conjunto y principal único permanece antes de equivalencia/registro. Se integra con contraste estructural previo de fav(2).xmi: 24 nodos, dos particiones, 29 Control Flows, seis Decision Nodes, dos Merge Nodes y doce guardas, con nombres, tipos, Documentation, pertenencias y extremos conformes. La actualización sólo gráfica no requiere otra exportación XMI para repetir ese contraste.

Construcción y contraste material cerrados. Este cierre sustituye los pendientes visuales de la revisión anterior y no implica primera consolidación. Fuente y guía 0.1 En elaboración; revisión formal/global pendiente. Guía CU con futura materialización pendiente. DS evaluado sin nuevo identificador.


**Cierre formal 2026-10-13:** fase En revisión completada; 1.0 Consolidado. Los estados anteriores del registro material reflejan etapas previas y quedan sustituidos por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 y NOM-004. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, rutas, dependencias, terminología, estados, fechas, trazabilidad y pendientes. Criterios literales con evidencia individual.

RF-CEN-002, RN-ACT-005 y RN-CEN-002 fundamentan función contextual mediante ActaCentro. DOM-003 §§7.3/7.4 vincula exactamente un Acta y un Centro por participación, con información propia. §7.5 permite distintas funciones de misma pareja cuando reglas lo admiten; no unicidad universal por pareja, fusión de etiquetas o clase asociativa diferente por función. Equivalencia completa incluye función, fundamento, alcance y contexto temporal pertinente. Reiteración conserva trazabilidad sin participación ficticia; novedad compatible conserva interpretación anterior sin duplicación o sobrescritura silenciosa.

RF-CEN-001/RN-CEN-001 y DOM-003 §7.2 mantiene adscripción organizativa independiente y opcional. Centro externo, independiente o colaborador no requiere Empresa asociada universalmente; participar no adscribe a Empresa del Acta, exige misma Empresa o acredita propiedad jurídica. Acta y Centro existentes, sin alta de identidades o Usuario obligatorio al Centro. Gestor canónico conforme a CU-000 §9.5 bis bajo autorización específica RN-SEG-001; Centro, Acta y Empresa no son Actores por su sola condición. Sin PRC específico inventado.

RF-CEN-003/RN-CEN-003 y DOM-003 §7.6 exige exactamente un ActaCentro clasificado como Centro principal por Acta, sin segunda referencia directa. Este registro conserva principal establecido; comprobar conjunto anterior y alcance resultante, no sólo relación aislada. Principal inexistente, múltiple o no determinable impide registro afirmativo sin reparación automática. Propuesta de segundo principal o sustitución no se admite como simple registro. Sustitución/finalización mantiene objetivo propio fuera de alcance; no se presenta como prohibición general para toda evolución futura. Principal equivalente no se duplica; Centro adicional o función no principal compatible puede registrarse preservando restricción. Dirección, antigüedad o etiqueta similar no determina principalidad.

Cuando corresponda clasificar función, usar apartado semántico pertinente y hoja admisible de Tipo, separados de adscripción y lugar. Principalidad siempre clasificada en ActaCentro. Ejemplos abiertos, sin catálogo cerrado; hojas compatibles futuras seleccionables sin código por hoja no implementan permiso, regla o capacidad normativa nueva. No inventar documentos, disponibilidad, adscripción, uso físico o capacitación universales. Condición esencial desconocida no demuestra validez. Restricciones reales de Acta/cierre se comprueban sin reapertura automática o prohibición absoluta de información posterior.

RF-CEN-004/RN-CEN-004/006 y DOM-003 §7.8 separa Centro, LugarPractica, LugarExamen y BuqueBase. Coincidencia espacial no fusiona identidad ni acredita habilitación o uso. Principal no obliga a realizar toda actividad allí ni excluye otros Centros/lugares. DOM-003 §7.7 distingue principal previsto en Plantilla de participación efectiva; cambios de Plantilla no alteran Actas creadas. CU-009 cubre preparación inicial; CU-011 asignación de recursos; CU-014 realización práctica; CU-016 participación en convocatoria y CU-048 adaptación. Compartir contexto no impone include/extend ni transforma Centro como fuente en otra participación automáticamente.

RN-AUD-001/002/003 conserva función e histórico independientes de Auditoria, sin reinterpretación por Tipo, Centro, Empresa, Configuracion o Plantilla modificados. Fechas pertinentes preservan naturaleza y precisión, sin duración, asistencia o timestamp universal. Comprobar alcance realmente conservado, fundamento, histórico/trazabilidad y coherencia conocida del principal. Parcialidad, fallo o indeterminación no acredita completitud; describir límite no satisface obligación esencial ausente. Fallo al comunicar/conservar no borra información válida ni presume rollback, ausencia absoluta de cambios o reparación automática.

DA-048 justificado por seis decisiones, dos Merge y tres comunicaciones finales. Guía de 24 pasos incorpora Documentation exacta junto al elemento y 29 conexiones al existir ambos extremos por referencia auxiliar/nombre; códigos fuera de nombres y Documentation UML. Gestor contiene Inicio, solicitud y precisión; Sistema valora función y conjunto, registra y conserva. Sin concurrencia, bucle o espera futura. Ajustes exclusivamente gráficos de pasos 20/22 confirmados por imagen actualizada; no se requiere nuevo XMI por ampliación de tamaño. Revisión visual complementa contraste estructural previo.

DS reevaluado después de materializar según DS-000 §§5/6.1: controles y orden explícitos en DA, sin intercambio temporal adicional confirmado de valor suficiente para otro diagrama. Ausencia de sistema externo no lo excluye; reevaluar ante interacción directa, comprobación externa interactiva o responsabilidades con mensajes relevantes. Sin identificador reservado. Guía CU revisada documentalmente, sin acreditar creación de Use Case/Association en futura vista temática.

Rutas conforme a NOM-001 §10.9 y NOM-004 §10.4: fuente CU en CU-08-recursos-logistica, DA en 02-gestion-academica por participación organizativa del Acta y guías por tipo. Índices y seguimiento coordinados; grupos no obligan a replicar carpetas CU ni cambiar modelo. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado; no se modifican por este cierre. No gestión completa de Centros, adscripción, sustitución del principal, lugares, cumplimiento o economía/comunicaciones automáticas. Sin pendiente esencial del objetivo delimitado; no se inicia clases, datos o implementación.

Contraste material cerrado 2026-10-13 con imagen DA-048 — Registrar la participación de un Centro en un Acta(1).jpg y contraste estructural previo de fav(2).xmi: 24 nodos, dos particiones, 29 Control Flows, seis Decision Nodes, dos Merge Nodes y doce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Nombres de pasos 20/22 completos en imagen corregida. Merge 17 reúne nuevo/equivalente; Merge 21 cuatro impedimentos. Tres comunicaciones de 19/20/23 llegan al Fin 24. Cada Action una entrada, Inicio ninguna y Fin sin salida. Sin cambios pendientes en Visual Paradigm.

El cierre conserva nombres, Documentation, particiones y conexiones; las actualizaciones documentales no requieren reconstrucción del diagrama.
Evaluados **43 criterios: 39 conformes y cuatro no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Función, conjunto con principal único, equivalencia y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-049 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-049 §7 identifica RF, RN, DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales contrastadas; no incorpora comportamiento histórico automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Representación de análisis coherente, sin solución técnica anticipada. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen solicitud, precisión, valoración, registro y comunicación. |
| 8 | la granularidad resulta coherente; | Conforme | 24 nodos; no acción separada por Centro, función o hoja. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation exacta de diagrama, particiones y 24 nodos coincide en XMI. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation exacta junto al elemento en cada paso. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Seis decisiones de autorización, suficiencia, función, principalidad, equivalencia y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-049 §§2/5, RF-CEN/RN-CEN y DOM-003 justifican controles y principal único. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Doce guardas sí/no comprensibles y coincidentes en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation sin referencias auxiliares N01/N24. |
| 15 | las alternativas relevantes están representadas; | Conforme | Nuevo, equivalente, impedido y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge reúnen nuevo/equivalente y cuatro impedimentos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork o Join; no concurrencia definida. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge diferenciados de sincronización; Fin ordinario compartido. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia o mecanismo técnico de bloqueo anticipado. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor solicita y precisa función; Sistema valora, registra y conserva. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen servicios, clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Gestor; partición del DA no duplica el Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Centro, Acta y Empresa sujetos/contexto; sin Actores o servicios inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Impedimentos por autorización, contexto, función o principalidad, y fallo de conservación diferenciados. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | No se define cancelación dentro del registro delimitado. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No se define interrupción; tres comunicaciones alcanzan Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres resultados coherentes con admisibilidad y alcance realmente conservado. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud o registro parcial no acreditan conservación completa ni otras intervenciones. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Participación conservada distinguida de intento, previsión y actividad efectiva. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo conservativo o al comunicar no borra participaciones válidas anteriores. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin rollback, transacción, atributos técnicos o clases de implementación. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado sin nuevo identificador. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 24 pasos y 29 conexiones; Documentation junto al nodo y extremos por nombre/referencia. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Construcción secuencial por contexto, registro/convergencias y conservación. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen corregida legible, con nombres completos de pasos 20/22 y tres llegadas a Fin. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No existen notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI confirma estructura, tipos, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Revisión visual complementaria al XMI ya registrada en §4.1. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente y diagrama coinciden; corrección exclusivamente visual de dos nombres truncados confirmada. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen inicial/corregida y fav(2).xmi de entrega 2026-10-13 identificados en §§4.1/4.2. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara principalidad previa al registro, equivalencia y conservación del conjunto. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-048 estable y ubicado en 02-gestion-academica por participación organizativa del Acta. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con cierre formal y Consolidado. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
