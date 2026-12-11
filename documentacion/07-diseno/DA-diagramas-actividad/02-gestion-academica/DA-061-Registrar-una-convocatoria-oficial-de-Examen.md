# DA-061 — Registrar una convocatoria oficial de Examen

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-061 — Registrar una convocatoria oficial de Examen.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-061 — Registrar una convocatoria oficial de Examen |
| **Identificador** | DA-061 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-10-15 |
| **Descripción** | Representa el registro interno de una convocatoria oficial de Examen, diferenciando autorización, suficiencia, identidad y correspondencia, admisibilidad, equivalencia, revalidación y conservación de condiciones publicadas e histórico. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-016 · CU-055 · CU-057 · CU-061 · CU-062 · DA-061 |
| **Dependencias** | RF-EVA-005 · RN-EVA-007 · DOM-003 §§8.24/8.26/8.27 · RN-SEG-001 · RN-AUD-001/002/003 · RF-EVA-001 contextual · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | convocatoria oficial, Examen, TituloConvocatoriaExamen, procedencia, condiciones publicadas, identidad, equivalencia, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión visual y cierre material](#41-revisión-visual-y-cierre-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-062](../../../05-casos-uso/CU-07-examenes/CU-062-Registrar-una-convocatoria-oficial-de-Examen.md).

**Documentation exacta del diagrama:**

> Representa el registro interno de una convocatoria oficial de Examen, diferenciando autorización, suficiencia, identidad y correspondencia, admisibilidad, equivalencia, revalidación y conservación de condiciones publicadas e histórico.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa registro interno de una convocatoria oficial de Examen para un Titulo existente bajo responsabilidad de gestión y autorización específicas, sin emitir publicación oficial o decidir nuevas condiciones.

**Partición Sistema — Documentation exacta:**

> Representa identificación de Titulo y contexto, recuperación y contraste de fuentes y condiciones, identidad y admisibilidad, equivalencia y revalidación, y conservación de convocatoria e histórico sin alterar previsiones o participaciones.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia registro interno de una convocatoria oficial de Examen bajo contexto de gestión verificable. | N02 — Solicitar registro de convocatoria oficial |
| N02 | Gestor · Action | Solicitar registro de convocatoria oficial | Solicita conservar una convocatoria oficial de Examen para un Titulo existente sin emitir publicación oficial o registrar participación individual. | N03 — Identificar Titulo y ámbito de registro |
| N03 | Sistema · Action | Identificar Titulo y ámbito de registro | Identifica Titulo, contexto y alcance para comprobar facultad específica de registro sin crear sujetos o imponer Examen universal. | N04 — ¿Está autorizado registrar la convocatoria en este ámbito? |
| N04 | Sistema · Decision Node | ¿Está autorizado registrar la convocatoria en este ámbito? | Distingue autorización efectiva de registro, Titulo, contexto y alcance real de ausencia o indeterminación, sin permiso universal entre Empresas. | [sí] N05 — Precisar convocatoria, fuentes y condiciones publicadas; [no] N23 — Reunir impedimentos de registro de convocatoria |
| N05 | Gestor · Action | Precisar convocatoria, fuentes y condiciones publicadas | Precisa convocatoria concreta, procedencia oficial, condiciones pertinentes, finalidad y alcance del registro sin decidir nuevas condiciones o crear referencias ficticias. | N06 — Recuperar reglas, fuentes y convocatorias previas |
| N06 | Sistema · Action | Recuperar reglas, fuentes y convocatorias previas | Recupera Titulo y contexto de Examen, reglas, referencias oficiales y convocatorias ya conservadas, diferenciando ausencia conocida de información esencial desconocida. | N07 — ¿Es suficiente el contexto de registro de la convocatoria? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de registro de la convocatoria? | Comprueba Titulo, identidad candidata, procedencia y condiciones esenciales interpretables sin exigir todos los campos conceptuales o aceptar desconocimiento como no aplicabilidad. | [sí] N08 — Contrastar identidad oficial, Titulo y antecedentes; [no] N23 — Reunir impedimentos de registro de convocatoria |
| N08 | Sistema · Action | Contrastar identidad oficial, Titulo y antecedentes | Contrasta convocatoria, Titulo y procedencia con antecedentes, sin deducir identidad por nombre, año, Fecha, lugar o URL ni fusionar convocatorias que comparten publicación. | N09 — ¿Es inequívoca la identidad y correspondencia de la convocatoria? |
| N09 | Sistema · Decision Node | ¿Es inequívoca la identidad y correspondencia de la convocatoria? | Comprueba identidad oficial y pertenencia a un único Titulo sustentadas; ambigüedad o contradicción esencial impide sin fabricar oficialidad o reparar antecedentes. | [sí] N10 — Valorar condiciones y alcance como registro inicial; [no] N23 — Reunir impedimentos de registro de convocatoria |
| N10 | Sistema · Action | Valorar condiciones y alcance como registro inicial | Valora coherencia conjunta de fuentes, temporalidad, condiciones, lugares y alcance, diferenciando registro nuevo o equivalente completo de mantenimiento de convocatoria ya conocida. | N11 — ¿Es admisible la propuesta como registro de convocatoria? |
| N11 | Sistema · Decision Node | ¿Es admisible la propuesta como registro de convocatoria? | Comprueba conjunto permitido y suficiente; misma identidad que requiere actualización o corrección, incompatibilidad o desconocimiento esencial impide registro afirmativo sin duplicar o sobrescribir. | [sí] N12 — ¿Ya está conservada una convocatoria equivalente completa?; [no] N23 — Reunir impedimentos de registro de convocatoria |
| N12 | Sistema · Decision Node | ¿Ya está conservada una convocatoria equivalente completa? | Comprueba misma convocatoria y Titulo, condiciones, procedencia, fundamento y alcance realmente conservados; etiqueta o antecedente incompleto no acredita equivalencia completa. | [sí] N13 — Conservar trazabilidad de convocatoria equivalente; [no] N14 — Revalidar convocatoria y fuentes antes del registro |
| N13 | Sistema · Action | Conservar trazabilidad de convocatoria equivalente | Conserva solicitud y equivalencia completas sin duplicación, reactivación de antecedentes o registro ficticio. | N19 — Reunir convocatoria nueva o equivalente |
| N14 | Sistema · Action | Revalidar convocatoria y fuentes antes del registro | Antes de crear, comprueba Titulo, identidad y correspondencia, fuentes y condiciones, registros previos, autorización y alcance actuales sin sobrescribir cambios intervenidos. | N15 — ¿Sigue siendo admisible crear la convocatoria propuesta? |
| N15 | Sistema · Decision Node | ¿Sigue siendo admisible crear la convocatoria propuesta? | Comprueba continuidad de propuesta nueva; aparición de equivalente, cambio relevante o indeterminación impide aplicar condiciones anteriores sin duplicar, sobrescribir o ampliar. | [sí] N16 — Registrar convocatoria nueva para un único Titulo; [no] N23 — Reunir impedimentos de registro de convocatoria |
| N16 | Sistema · Action | Registrar convocatoria nueva para un único Titulo | Registra identidad oficial sustentada para exactamente un Titulo, sin emitir publicación, modificar convocatoria previa o constituir participación individual. | N17 — Conservar condiciones, procedencia y alcance |
| N17 | Sistema · Action | Conservar condiciones, procedencia y alcance | Conserva condiciones publicadas pertinentes, fuentes, fundamento y alcance exigibles sin presentar mera recepción de información o conjunto esencial incompleto como registro completo. | N18 — Preservar convocatorias y hechos históricos anteriores |
| N18 | Sistema · Action | Preservar convocatorias y hechos históricos anteriores | Preserva identidades, condiciones y referencias históricas exigibles independientemente de Auditoria, sin reinterpretar previsiones, participaciones, lugares efectivos o Resultados anteriores. | N19 — Reunir convocatoria nueva o equivalente |
| N19 | Sistema · Merge Node | Reunir convocatoria nueva o equivalente | Reúne registro nuevo o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible. | N20 — ¿Se ha conservado el alcance exigible de la convocatoria? |
| N20 | Sistema · Decision Node | ¿Se ha conservado el alcance exigible de la convocatoria? | Comprueba Titulo único, identidad, condiciones y procedencia, fundamento, alcance e histórico o trazabilidad exigibles, diferenciando completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N21 — Comunicar convocatoria y alcance conservados; [no] N22 — Comunicar límites de conservación de la convocatoria |
| N21 | Sistema · Action | Comunicar convocatoria y alcance conservados | Comunica convocatoria nueva o equivalente y alcance realmente conservados sin afirmar emisión oficial, apertura actual, inscripción, admisión o Resultado académico. | N26 — Fin |
| N22 | Sistema · Action | Comunicar límites de conservación de la convocatoria | Comunica alcance conocido y límites esenciales sin afirmar registro completo, ausencia absoluta de efectos, rollback o reparación automática. | N26 — Fin |
| N23 | Sistema · Merge Node | Reunir impedimentos de registro de convocatoria | Reúne falta de autorización, contexto insuficiente, identidad ambigua, propuesta inadmisible o pérdida de sustento antes de crear como alternativas previas al registro. | N24 — Conservar motivo de registro de convocatoria impedido |
| N24 | Sistema · Action | Conservar motivo de registro de convocatoria impedido | Conserva motivo y trazabilidad permitidos sin emitir publicación, crear sujetos o actualizar, retirar, fusionar o reparar convocatorias anteriores automáticamente. | N25 — Comunicar registro de convocatoria impedido |
| N25 | Sistema · Action | Comunicar registro de convocatoria impedido | Comunica impedimento y límites permitidos sin atribuir convocatoria nueva conservada, modificación oficial o participación individual no realizadas. | N26 — Fin |
| N26 | Sistema · Activity Final Node | Fin | Finaliza con convocatoria nueva o equivalente y alcance conservados, límites de conservación o registro impedido sin extender resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, suficiencia, identidad/correspondencia, admisibilidad como registro inicial, equivalencia completa, continuidad antes de crear y conservación exigible. Sin decisión de emitir convocatoria, cambiar condiciones oficiales o confirmar una adaptación.

Gestor contiene Inicio/solicitud/precisión 1/2/5; Sistema restantes. Revalida 14/15 antes de registrar 16. Merge 19 recibe equivalente/nuevo desde 13/18; Merge 23 cinco impedimentos desde 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan a Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera, no confirmación o interrupción definidos.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-15:** CU-062, DA-061 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36); sin cancelación o no confirmación definida en este registro. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Actualización/retirada de convocatorias y ajustes de otros diagramas mantienen fronteras y seguimiento independientes.


### 4.1. Revisión visual y cierre material

**Revisión visual y contraste XMI cerrados 2026-10-15:** imagen DA-061 — Registrar una convocatoria oficial de Examen.jpg y fav(1).xmi de esta entrega. Confirmados 26 nodos, dos particiones, 32 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas coinciden con fuente y guía sin diferencias. Documentation completa, incluidos decisiones y Merge; flujos sin nombre y sin elementos estructurales adicionales o duplicados.

Gestor contiene Inicio, solicitud y precisión en 1/2/5; Sistema restantes, por pertenencia real XMI y distribución visual. Revalidación 14/15 anterior a registro 16. Merge 19 reúne equivalente/nuevo desde 13/18; Merge 23 cinco impedimentos desde 4/7/9/11/15. Tres comunicaciones 21/22/25 alcanzan Fin 26 mediante flujos sin nombre ni guarda. Cada Action tiene una entrada, Inicio ninguna y Fin sin salida. Sólo decisiones llevan salidas guardadas; precisión hacia recuperación y recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera, no confirmación o interrupción definidos.

Imagen legible, nombres íntegros sin recortes, guardas visibles y recorridos identificables; cruces diferenciados de convergencias mediante saltos y convergencias en los Merge documentados. Revisión visual independiente del contraste interno XMI. Sin correcciones gráficas, textuales o estructurales pendientes en Visual Paradigm para este DA.

Identidad oficial, procedencia y condiciones publicadas diferenciadas de mera coincidencia de nombre/año/Fecha y de convocatoria abierta hoy. Misma identidad con cambios que requieren mantenimiento no se duplica ni sobrescribe como registro nuevo. Equivalencia completa, revalidación y conservación efectiva diferenciadas de solicitud/registro. Titulo único e histórico preservados; registro interno no emite publicación, altera condiciones oficiales, mantiene previsión del Acta o acredita participación/Resultado. No confirmación independiente no justificada por mera simetría, sin alterar controles de admisibilidad o revalidación.

Contraste material de DA-061 cerrado con esta imagen y exportación. CU, fuente DA y guía DA mantienen 0.1 En elaboración; pendientes revisión formal/global, fase En revisión persistida y primera consolidación. Guía CU con materialización futura independiente. DS evaluado sin nuevo identificador. Rutas CU-07/DA02, cierres anteriores y otros ajustes terminológicos conservan seguimiento propio; conformidad limitada a este DA, no al conjunto de diagramas del XMI. Adjuntos conservados sin modificación; sufijo de exportación no constituye error documental.


**Cierre formal 2026-10-15:** fase En revisión completada; 1.0 Consolidado. Registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura del CU.

RF-EVA-005/RN-EVA-007 y DOM-003 §§8.24/8.26/8.27 fundamentan conservar identidad, procedencia y condiciones publicadas de TituloConvocatoriaExamen. Una convocatoria corresponde a un único Titulo existente y no es sólo Fecha de calendario. Periodos/Plazos y lugares oficiales conservan significado propio. Registro interno distinto de emitir la convocatoria por el organismo o modificar condiciones oficiales. CU concreta solicitud, precisión, controles y revalidación como decisión de cobertura, sin atribuir Actor expreso o procedimiento detallado a fuentes que no lo establecen, ni inventar PRC específico.

Gestor canónico según CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 para registro, Titulo, contexto y alcance real, incluidas Empresas/ámbitos pertinentes. Identidad de acceso, papel funcional y autorización diferenciados. Consultar publicación no autoriza registrar en cualquier contexto. Organismo, Titulo, Documento y convocatoria son fuentes/sujetos, no Actores sin interacción externa directa. Sin Administrador, segundo aprobador, autoservicio o permiso entre Empresas universales inventados. Desconocimiento esencial impide sin política ficticia.

Una convocatoria oficial identificable por actuación, para Titulo existente, sin Acta/AlumnoActa obligatorios. Sin importación masiva, alta ficticia de Titulo/lugar/organismo, fusión o emisión oficial. RF-EVA-001 recuerda que no todos los Titulos exigen Examen. Publicación compartida por varios Titulos no fusiona convocatorias; nombre, año, Fecha, lugar o URL iguales no acreditan identidad. Varias convocatorias del mismo Titulo/año pueden ser distintas. Procedencia y datos suficientes deben distinguir convocatoria y contexto, sin número oficial, URL, fichero o firma digital obligatorios universales inventados. Guardar Documento/Enlace no demuestra por sí solo autenticidad, aceptación o vigencia; fuente esencial desconocida/ambigua/contradictoria impide registro afirmativo sin fabricar oficialidad.

Recuperar reglas, Titulo, referencias oficiales y convocatorias previas. Condiciones temporales, territoriales, administrativas, normativas, Documentos y lugares se conservan cuando sean necesarios para interpretar esta convocatoria. Lista conceptual no obliga a todos los campos en cada registro. Ausencia conocida o no aplicabilidad distinta de desconocimiento esencial; propuesta conjunta con componente esencial no sustentado no se aplica parcialmente como completa. Condiciones no se alteran para hacer compatible la propuesta ni se confunden con participación individual.

Temporalidad mediante Fecha/Tipo cuando corresponde: Fecha publicada, apertura/cierre/ampliación, Fecha de Examen y actuación interna diferenciadas, con naturaleza, precisión y fundamento pertinentes. Sin Fecha genérica única, extremos exactos o zona horaria universales inventados. Varios periodos/Plazos pueden proceder de la publicación; su existencia no inscribe oficialmente al Alumno. Periodo cerrado no invalida por sí solo existencia de convocatoria pasada; finalidad/momento y reglas reales permiten interpretar registro histórico legítimo sin afirmar inscripción abierta hoy. Fuentes actuales no sustituyen condiciones históricas o reinterpretan pasado sin fundamento de aplicación.

Lugares oficiales: cero o múltiples referencias cuando correspondan, sin que cero demuestre inexistencia de un lugar exigible. LugarExamen distinto de Centro y del lugar previsto, asignado o efectivamente utilizado por participación individual. Lugar esencial no identificado no se inventa para continuar. DOM-003 §8.27 reserva denominación/representación de relación con contenido propio para necesidad consolidada: no nueva clase asociativa por comodidad o diseño estructural anticipado. No se declara cubierta gestión universal de lugares.

Tipo conserva descripción general, significado y rama/anclaje, agrupadores/hojas y otras opciones expresamente admitidas según RF-CFG-005/RN-CFG-009. Hojas compatibles futuras por catálogo/reglas sin código por opción; etiquetas entre ramas con identidad contextual, sin duplicación de opción del mismo ámbito. No catálogo cerrado universal de Estados/Plazos, profundidad fija, Tipo paralelo o capacidad nueva por etiqueta. Disponibilidad de nodo no acredita admisibilidad universal. Registro no administra catálogo o completa políticas ausentes.

Correspondencia inequívoca con Titulo y procedencia precede admisibilidad conjunta de condiciones y alcance. Misma identidad ya conservada con condiciones nuevas, rectificadas, incompletas o contradictorias requiere mantenimiento ajeno: no se duplica ni sobrescribe por registro inicial. Publicación rectificativa no genera automáticamente nueva convocatoria; convocatoria realmente distinta requiere fundamento suficiente. No reparación o fusión de antecedentes. Equivalente completo exige misma convocatoria/Titulo, condiciones/procedencia, fundamento/alcance e información exigible realmente conservados, sin reactivación o registro ficticio. Ante equivalente actual, conservar trazabilidad sin duplicación.

Antes de crear, revalidar identidad/correspondencia, Titulo, fuentes/condiciones, registros previos, autorización y alcance. Aparición de equivalente, cambio relevante o indeterminación impide propuesta anterior sin duplicar, sobrescribir o ampliar silenciosamente. Otra solicitud o actualización conserva objetivo responsable; sin bucle, bloqueo, transacción, rollback o reintento técnico impuestos. No se añade confirmación independiente por simetría: Gestor precisa incorporar información oficial, sin decidir condiciones nuevas o sustituir relaciones. Solicitud no acredita admisibilidad y revalidación sigue exigible. Si futura decisión de confirmación aporta efectos propios, se revisará fuente; no se presenta como pendiente esencial actual o se inventa cancelación posterior.

Solicitud/propuesta, recepción de publicación, registro y conservación efectiva diferenciados. Conservar convocatoria para Titulo único, condiciones/procedencia, fundamento/alcance e histórico/trazabilidad exigibles. Parcialidad/fallo/indeterminación esencial no acredita completitud, ausencia absoluta de efectos o reversión; comunicar límites no satisface obligación esencial ausente. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Fallo de comunicación no borra registro válido. RN-AUD-001/002 exige preservar histórico independientemente de Auditoria; RN-AUD-003 aporta trazabilidad de acciones relevantes. Valores/referencias suficientes sin copia/versionado íntegros universales.

Estado o condiciones actuales no reescriben convocatorias, previsiones, participaciones, lugares efectivos o Resultados anteriores. Registro no emite publicación, demuestra apertura actual, obliga a usar convocatoria en Acta, inscribe/admite/presenta Alumnos o acredita Resultado. CU-016 conserva identificación de candidata/referencia oficial y controles contextuales dentro de participación: no se extraen pasos ni se impone include o prerrequisito UML universal. CU-061 conserva mantenimiento de previsión y CU-009 preparación inicial. CU-055/057 conserva gestión documental/localización, distinta de registrar convocatoria o acreditar condiciones. Fuera actualizar/retirar convocatoria ya registrada o corregir condiciones, emitir publicación, crear sujetos/lugares, gestionar Normativa, previsión, participación, Resultados, situación académica, tasas/cobros, reprogramación, comunicaciones automáticas, permisos/políticas ausentes y persistencia. Cierres previos y estados de fuentes conservados.

DA-061 y guía: 26 pasos y 32 conexiones al existir extremos con nombre completo/código auxiliar; Documentation junto a diagrama, particiones y todos los nodos, incluidas decisiones y Merge. Siete decisiones, dos Merge, tres comunicaciones terminales. Sin concurrencia de ejecución, cancelación/no confirmación, interrupciones o notas UML: criterios DA 17/25/26/36 no aplicables. Resto de 39 criterios conforme con evidencia individual; CU 45 conformes y tres no aplicables. Imagen y XMI revisados independientemente, ambos conformes desde esta entrega, sin omisiones o ajustes gráficos pendientes. No se atribuyen correcciones inexistentes o conformidad a otros diagramas del XMI.

DS reevaluado según DS-000 §§5/6.1: precisión de información oficial, controles y conservación suficientemente ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar portal/proveedor/servicio para lifelines; ausencia de sistema externo no excluye DS. Reevaluar ante mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU revisada documentalmente: Gestor, Use Case, Association y Documentation coincidentes; materialización/contraste en futura vista temática útil permanece pendiente, sin acreditarla. No UCD individual aislado.

Rutas verificadas: CU-07-examenes, DA 02-gestion-academica y guías por tipo. Índices/panel coordinados: 61 DA en diez grupos, veintiuno en gestión académica. Carpetas existentes, sin renumeración o cambios de paquetes/modelos UML. Terminología vigente preservada y textos UML sin códigos internos. Otros ajustes terminológicos conservan seguimiento independiente. Sin agrupamientos, clases, datos o implementación y ningún pendiente esencial que impida comprender el objetivo delimitado. Evolución posterior conserva identidad, trazabilidad y responsabilidad documental.

Contraste material cerrado 2026-10-15 con imagen DA-061 — Registrar una convocatoria oficial de Examen.jpg y fav(1).xmi de esta unidad: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes, sin diferencias, duplicados o elementos adicionales. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 cinco impedimentos desde 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan a Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Flujos sin nombre, nombres íntegros visibles y recorridos legibles, con cruces diferenciados de convergencias mediante saltos. Sin Fork/Join, bucle, espera, no confirmación o interrupción definidos. Sin correcciones materiales pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad. Contraste material conservado, sin nuevas correcciones o reconstrucción del diagrama.

Evaluados **43 criterios: 39 conformes y cuatro no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Identidad/procedencia, correspondencia, equivalencia/revalidación y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-062 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-062 §7 diferencia RF-EVA-005/RN-EVA-007/DOM directas y fuentes contextuales. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes contrastadas; ninguna construcción histórica importada automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel coherente con convocatoria del dominio y condiciones publicadas, sin diseño de persistencia impuesto. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen precisión, recuperación, identidad, valoración, registro y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 26 nodos; sin acción por campo, periodo o lugar. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de todos los nodos, decisiones y Merge completa en fav(1).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation exacta junto a cada elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones: autorización, suficiencia, identidad/correspondencia, admisibilidad, equivalencia, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-062 §2 concreta controles desde RF-EVA-005/RN-EVA-007 y DOM-003 §§8.24/8.26/8.27 con SEG/AUD. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Catorce guardas sí/no conformes; recuperación hacia suficiencia sin guarda. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation comprensibles sin códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Nuevo/equivalente, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 19 recibe 13/18; Merge 23 cinco impedimentos desde 4/7/9/11/15. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join: no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge como convergencias alternativas sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Periodos y lugares múltiples no anticipan concurrencia de ejecución o mecanismos técnicos. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor contiene 1/2/5; Sistema restantes, conforme en XMI y distribución visual. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor canónico reutilizado en guía; sin Actor específico del registro. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Titulo, Documento, convocatoria y organismo son sujetos/fuentes, sin servicios o clases nuevas inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Falta de autorización, insuficiencia, identidad ambigua, inadmisibilidad o cambio previo representados. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación o no confirmación definida que evaluar; no se añade por simetría. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; tres comunicaciones llegan a Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres resultados derivados de admisibilidad, revalidación y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud/registro no acredita conservación completa ni participación individual. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Propuesta/recepción de publicación, registro y convocatoria realmente conservada diferenciados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra lo válido ni reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin portal, integración, bloqueo, transacción o rollback impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado y sin PRC específico inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 26 pasos con Documentation junto al elemento y 32 conexiones con nombres completos de extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía progresiva por contexto/identidad, admisibilidad/equivalencia y registro/conservación/convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible con nombres íntegros, guardas, cruces diferenciados y tres llegadas al Fin. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(1).xmi confirma nombres, tipos, textos, pertenencias, extremos y guardas sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen revisada independientemente del XMI, sin recortes o correcciones pendientes. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente/modelo coinciden: 26 nodos, dos particiones y 32 flujos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen y fav(1).xmi trazados en fuente §4.1 y guía §3.1. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara identidad/equivalencia y conservación sin confundir registro con actualización, emisión oficial o inscripción. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-061 estable en 02-gestion-academica, con identidad y nombre propios. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA/inventario coordinados: 61 DA en diez grupos, veintiuno en gestión académica. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
