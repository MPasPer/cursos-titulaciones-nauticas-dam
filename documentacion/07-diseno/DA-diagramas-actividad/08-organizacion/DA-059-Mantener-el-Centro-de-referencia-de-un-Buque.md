# DA-059 — Mantener el Centro de referencia de un Buque

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-059 — Mantener el Centro de referencia de un Buque.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-059 — Mantener el Centro de referencia de un Buque |
| **Identificador** | DA-059 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-10-15 |
| **Descripción** | Representa el mantenimiento de la referencia organizativa opcional entre Buque y Centro, diferenciando autorización, referencia o ausencia conocidas, propuesta admisible, equivalencia, confirmación, revalidación y conservación de singularidad e histórico. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-011 · CU-012 · CU-049 · CU-050 · CU-051 · CU-059 · CU-060 · DA-059 |
| **Dependencias** | DOM-003 §§7.9/9.4 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CEN-004 · RN-CEN-004/006 como fronteras · RF-CFG-005/RN-CFG-009 contextuales |
| **Palabras clave** | Buque, Centro de referencia, relación organizativa, referencia opcional, singularidad, confirmación, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión material y ajustes pendientes](#41-revisión-material-y-ajustes-pendientes)
  - [4.2. Correcciones confirmadas y cierre material](#42-correcciones-confirmadas-y-cierre-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-060](../../../05-casos-uso/CU-08-recursos-logistica/CU-060-Mantener-el-Centro-de-referencia-de-un-Buque.md).

**Documentation exacta del diagrama:**

> Representa el mantenimiento de la referencia organizativa opcional entre Buque y Centro, diferenciando autorización, referencia o ausencia conocidas, propuesta admisible, equivalencia, confirmación, revalidación y conservación de singularidad e histórico.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa mantenimiento del Centro de referencia de un Buque y confirma o no confirma esa propuesta bajo responsabilidad de gestión y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación y recuperación de referencia o ausencia conocidas, valoración/presentación y revalidación de propuesta, mantenimiento de singularidad y conservación de referencia e histórico sin alterar base física u otras funciones.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia mantenimiento de referencia organizativa de un Buque bajo contexto de gestión verificable. | N02 — Solicitar mantenimiento del Centro de referencia |
| N02 | Gestor · Action | Solicitar mantenimiento del Centro de referencia | Solicita conservar o modificar la referencia organizativa opcional de un Buque existente sin inferir base física, propiedad o utilización. | N03 — Identificar Buque y ámbito de actuación |
| N03 | Sistema · Action | Identificar Buque y ámbito de actuación | Identifica Buque, necesidad y ámbito para comprobar facultad específica de mantenimiento sin crear sujetos o asumir Centro obligatorio. | N04 — ¿Está autorizado el mantenimiento de la referencia? |
| N04 | Sistema · Decision Node | ¿Está autorizado el mantenimiento de la referencia? | Distingue autorización efectiva sobre actuación, Buque, Centro cuando proceda y alcance real de ausencia o indeterminación, sin permiso universal. | [sí] N05 — Recuperar Centro de referencia o ausencia y reglas; [no] N26 — Reunir impedimentos de mantenimiento organizativo |
| N05 | Sistema · Action | Recuperar Centro de referencia o ausencia y reglas | Recupera referencia anterior o ausencia conocida, identidades, reglas y contexto pertinente, diferenciando ausencia legítima de desconocimiento esencial o referencias contradictorias. | N06 — ¿Es suficiente el contexto de referencia organizativa? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de referencia organizativa? | Comprueba Buque, referencia previa o ausencia y reglas esenciales interpretables, sin reparar multiplicidad contradictoria o inferir ausencia por falta de datos. | [sí] N07 — Precisar propuesta de referencia organizativa; [no] N26 — Reunir impedimentos de mantenimiento organizativo |
| N07 | Gestor · Action | Precisar propuesta de referencia organizativa | Precisa establecimiento, cambio o retirada sustentados, Centro propuesto cuando proceda, resultado y alcance como propuesta conjunta sin crear sujetos o ampliar permisos. | N08 — Valorar propuesta y efectos sobre la referencia |
| N08 | Sistema · Action | Valorar propuesta y efectos sobre la referencia | Valora identidades, relación organizativa, singularidad, autorización y efectos del conjunto, sin confundir Centro con base, propiedad o actividad ni imponer misma Empresa universal. | N09 — ¿Es admisible la propuesta de referencia organizativa? |
| N09 | Sistema · Decision Node | ¿Es admisible la propuesta de referencia organizativa? | Comprueba conjunto permitido y sustentado con resultado de cero o un Centro; componente esencial incompatible o desconocido y reparación ajena impide aplicación afirmativa. | [sí] N10 — ¿Ya está conservada la referencia o ausencia equivalente?; [no] N26 — Reunir impedimentos de mantenimiento organizativo |
| N10 | Sistema · Decision Node | ¿Ya está conservada la referencia o ausencia equivalente? | Comprueba mismo Buque, misma referencia o ausencia conocida y condiciones/alcance realmente conservados; etiqueta o antecedente histórico no acredita equivalencia actual completa. | [sí] N11 — Conservar trazabilidad de referencia equivalente; [no] N12 — Presentar propuesta y efectos organizativos |
| N11 | Sistema · Action | Conservar trazabilidad de referencia equivalente | Conserva solicitud y referencia o ausencia equivalente completas sin duplicación, reactivación de antecedentes o cambio ficticio. | N20 — Reunir referencia organizativa nueva o equivalente |
| N12 | Sistema · Action | Presentar propuesta y efectos organizativos | Presenta referencia anterior, resultado propuesto, diferencias, efectos y alcance pertinentes sin afirmar aplicación o conservación completadas. | N13 — Confirmar o no confirmar la referencia propuesta |
| N13 | Gestor · Action | Confirmar o no confirmar la referencia propuesta | Confirma o no confirma la propuesta concreta de referencia o retirada presentada, sin permitir eludir reglas o ampliar silenciosamente el mantenimiento. | N14 — ¿Se confirma la propuesta de referencia organizativa? |
| N14 | Gestor · Decision Node | ¿Se confirma la propuesta de referencia organizativa? | Distingue confirmación voluntaria de no confirmación previa, sin confundir esta última con fallo, impedimento o reversión de cambios aplicados. | [sí] N15 — Revalidar Buque, Centro y propuesta antes de aplicar; [no] N24 — Conservar no confirmación de referencia propuesta |
| N15 | Sistema · Action | Revalidar Buque, Centro y propuesta antes de aplicar | Antes de aplicar, comprueba Buque, referencia previa/propuesta, Centro, reglas, autorización y alcance actuales sin sobrescribir cambios intervenidos. | N16 — ¿Sigue siendo admisible la referencia confirmada? |
| N16 | Sistema · Decision Node | ¿Sigue siendo admisible la referencia confirmada? | Comprueba continuidad del conjunto confirmado; cambio esencial, aparición de equivalente o indeterminación impide aplicar condiciones anteriores sin duplicar, ampliar o sobrescribir. | [sí] N17 — Aplicar mantenimiento organizativo permitido; [no] N26 — Reunir impedimentos de mantenimiento organizativo |
| N17 | Sistema · Action | Aplicar mantenimiento organizativo permitido | Aplica sólo establecimiento, cambio o retirada confirmados y todavía admisibles, conservando como máximo una referencia sin cambiar base física, adscripciones o hechos de actividad. | N18 — Conservar referencia o ausencia resultantes y fundamento |
| N18 | Sistema · Action | Conservar referencia o ausencia resultantes y fundamento | Conserva Centro de referencia o ausencia conocida permitida, fundamento y alcance exigibles, diferenciando propuesta, aplicación y conservación efectiva. | N19 — Preservar antecedente e histórico organizativo |
| N19 | Sistema · Action | Preservar antecedente e histórico organizativo | Preserva referencia anterior y valores o referencias históricas exigibles independientemente de Auditoria, sin reinterpretar Actas, prácticas, asignaciones, desplazamientos o Resultados pasados. | N20 — Reunir referencia organizativa nueva o equivalente |
| N20 | Sistema · Merge Node | Reunir referencia organizativa nueva o equivalente | Reúne mantenimiento nuevo o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible. | N21 — ¿Se ha conservado el alcance organizativo exigible? |
| N21 | Sistema · Decision Node | ¿Se ha conservado el alcance organizativo exigible? | Comprueba referencia singular o ausencia conocida, fundamento, alcance e histórico o trazabilidad exigibles, diferenciando completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N22 — Comunicar referencia y alcance conservados; [no] N23 — Comunicar límites de conservación organizativa |
| N22 | Sistema · Action | Comunicar referencia y alcance conservados | Comunica referencia organizativa o ausencia conocida y alcance realmente conservados sin afirmar propiedad, base física, disponibilidad o utilización efectiva. | N29 — Fin |
| N23 | Sistema · Action | Comunicar límites de conservación organizativa | Comunica alcance conocido y límites esenciales sin afirmar mantenimiento completo, ausencia absoluta de efectos, rollback o reparación automática. | N29 — Fin |
| N24 | Sistema · Action | Conservar no confirmación de referencia propuesta | Conserva no confirmación voluntaria y trazabilidad exigible sin aplicar propuesta ni revertir relaciones anteriores válidas. | N25 — Comunicar referencia propuesta no confirmada |
| N25 | Sistema · Action | Comunicar referencia propuesta no confirmada | Comunica propuesta no confirmada y situación previa conservada, diferenciando ausencia de aplicación de fallo, impedimento o cancelación posterior. | N29 — Fin |
| N26 | Sistema · Merge Node | Reunir impedimentos de mantenimiento organizativo | Reúne falta de autorización, contexto insuficiente, propuesta inadmisible o pérdida de sustento tras confirmación como alternativas previas a aplicación. | N27 — Conservar motivo de mantenimiento organizativo impedido |
| N27 | Sistema · Action | Conservar motivo de mantenimiento organizativo impedido | Conserva motivo y trazabilidad permitidos sin reparar referencias, crear sujetos o aplicar propuesta impedida automáticamente. | N28 — Comunicar mantenimiento de referencia impedido |
| N28 | Sistema · Action | Comunicar mantenimiento de referencia impedido | Comunica impedimento y límites permitidos sin atribuir nueva referencia conservada o consecuencias de base, propiedad o actividad no realizadas. | N29 — Fin |
| N29 | Sistema · Activity Final Node | Fin | Finaliza con referencia organizativa o ausencia y alcance conservados, límites, propuesta no confirmada o mantenimiento impedido sin extender resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, suficiencia de referencia/ausencia conocidas, admisibilidad conjunta, equivalencia completa, confirmación, continuidad antes de aplicar y conservación exigible. Confirmación en Gestor; controles y conservación en Sistema. Centro de referencia opcional, sin propiedad o base física inferidas.

Gestor contiene Inicio/solicitud/propuesta 1/2/7 y confirmación 13/14; Sistema restantes. Revalida 15/16 antes de aplicar 17. Merge 20 recibe equivalente/nuevo desde 11/19; Merge 26 cuatro impedimentos de 4/6/9/16. No confirmación 14 conduce a 24/25, distinta de impedimento/fallo. Cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera o interrupción.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-15:** CU-060, DA-059 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36); criterio 25 conforme por no confirmación voluntaria diferenciada de fallos. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Otras funciones de Buque/Centro y ajustes de otros diagramas conservan fronteras y seguimiento independientes.


### 4.1. Revisión material y ajustes pendientes

**Revisión material 2026-10-15:** imagen DA-059 — Mantener el Centro de referencia de un Buque.jpg y fav(1).xmi de esta entrega. Se confirman 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres completos del modelo, tipos, pertenencias, extremos y guardas coinciden con fuente y guía; flujos sin nombre, sin elementos estructurales adicionales o duplicados. Documentation del diagrama, particiones y restantes nodos conforme.

**Corrección documental pendiente:** Merge Node Reunir referencia organizativa nueva o equivalente, paso 20, partición Sistema, tiene Documentation vacía. Incorporar el texto canónico ya definido:

> Reúne mantenimiento nuevo o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible.

Mantener nombre, tipo, partición y conexiones: Conservar trazabilidad de referencia equivalente → Reunir referencia organizativa nueva o equivalente; Preservar antecedente e histórico organizativo → Reunir referencia organizativa nueva o equivalente; salida → ¿Se ha conservado el alcance organizativo exigible? Todos estos flujos sin nombre ni guarda. No sustituir Merge por Decision, Fork o Join.

**Ajuste visual pendiente:** ampliar el ancho o alto de Action Conservar motivo de mantenimiento organizativo impedido, paso 27, Sistema, hasta mostrar su nombre íntegro; en la imagen aparece recortado con puntos suspensivos. El nombre interno y su Documentation son correctos en XMI: conservarlos. Mantener su entrada desde Reunir impedimentos de mantenimiento organizativo y su salida hacia Comunicar mantenimiento de referencia impedido, sin nombre ni guarda. Resto de distribución, nombres, guardas y recorridos legible; cruces diferenciados de convergencias por saltos.

Gestor contiene 1/2/7/13/14 y Sistema restantes, por pertenencia XMI y distribución visual. Revalidación 15/16 anterior a aplicación 17; Merge 20 recibe equivalente/nuevo desde 11/19; Merge 26 recibe cuatro impedimentos de 4/6/9/16. No confirmación 14 conduce a 24/25, separada de impedimento y fallo. Cuatro comunicaciones 22/23/25/28 alcanzan Fin 29. Cada Action tiene una entrada, Inicio ninguna y Fin sin salida. Sólo decisiones llevan salidas guardadas; recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera o interrupción.

Se mantiene referencia organizativa opcional y singular, ausencia conocida distinta de desconocimiento, confirmación/revalidación y conservación efectiva diferenciadas. No inferir propiedad, base física, disponibilidad o uso efectivo ni reescribir hechos de actividad. No se requiere cambio funcional de fuente o guía para acomodar estas omisiones materiales.

Contraste material completo pendiente de XMI actualizado para Documentation del paso 20 e imagen actualizada que muestre íntegro el paso 27. Adjuntos recibidos sin modificación. CU, fuente DA y guía DA mantienen 0.1 En elaboración; revisión formal/global, fase En revisión y primera consolidación posteriores pendientes. Guía CU con materialización futura independiente. DS evaluado sin nuevo identificador; las correcciones no añaden colaboración temporal. Cierres anteriores y otros ajustes terminológicos conservan seguimiento propio.


### 4.2. Correcciones confirmadas y cierre material

**Correcciones confirmadas y contraste material cerrado 2026-10-15:** imagen DA-059 — Mantener el Centro de referencia de un Buque(1).jpg y fav(2).xmi de esta entrega. El Merge Reunir referencia organizativa nueva o equivalente, paso 20, Sistema, incorpora la Documentation canónica:

> Reúne mantenimiento nuevo o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible.

La imagen nueva muestra íntegro el nombre de Action Conservar motivo de mantenimiento organizativo impedido, paso 27, Sistema. Nombre interno y Documentation se mantienen correctos. Quedan resueltos los dos ajustes de la revisión anterior, sin modificar comportamiento o textos canónicos.

Recontrastados todos los elementos de DA-059: 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama/particiones/nodos, pertenencias, extremos y guardas coinciden con fuente y guía, sin diferencias ni elementos adicionales o duplicados. Flujos sin nombre. Cada Action tiene una entrada, Inicio ninguna y Fin sin salida. Gestor contiene 1/2/7/13/14 y Sistema restantes. Revalidación 15/16 anterior a aplicación 17; Merge 20 recibe 11/19 y Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 conduce a 24/25, separada de fallo/impedimento. Cuatro comunicaciones 22/23/25/28 alcanzan Fin 29. Sólo decisiones con salidas guardadas; recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera o interrupción.

Distribución visual legible, nombres completos, guardas visibles y recorridos identificables; cruces diferenciados de convergencias mediante saltos. Referencia opcional singular, ausencia conocida, equivalencia, confirmación/revalidación e histórico preservan la delimitación funcional, sin inferir propiedad, base física, disponibilidad o uso efectivo.

Sin correcciones pendientes en Visual Paradigm para este DA. CU, fuente DA y guía DA permanecen 0.1 En elaboración; pendientes revisión formal/global, fase En revisión persistida y primera consolidación. Guía CU con materialización futura independiente. DS evaluado sin colaboración temporal adicional suficientemente definida, sin nuevo identificador. Cierres previos, rutas CU-08/DA08 y seguimiento terminológico de otros diagramas conservados. Este cierre sustituye los dos pendientes registrados en §26.159 y no extiende conformidad a otros diagramas de la exportación. Adjuntos conservados sin modificación; sus sufijos automáticos no constituyen errores documentales.


**Cierre formal 2026-10-15:** fase En revisión completada; 1.0 Consolidado. Registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura del CU.

DOM-003 §§7.9/9.4 fundamenta directamente la referencia organizativa opcional: un Buque dispone de cero o un Centro de referencia y un Centro puede ser referencia de cero o múltiples Buques. No depende de participación simultánea en Acta. RF-CEN-004/RN-CEN-004/006 conserva diferenciación de funciones pese a coincidencia física. RF-REC-004/CU-059 delimita base física, no aporta procedimiento de mantenimiento de referencia organizativa. No RF/PRC específico de este mantenimiento o Actor expresamente atribuido confirmado; CU concreta solicitud, propuesta, confirmación/revalidación y controles ordinarios como decisión de cobertura registrada en inventario §§26.157/26.158, sin atribuir contenido inexistente a fuentes.

Gestor canónico según CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 sobre Buque, Centro cuando proceda, actuación y alcance real, incluidas Empresas pertinentes. Identidad de acceso, papel funcional y autorización diferenciados. Consultar uno de los extremos, coincidir con titular o desempeñar otro papel no autoriza el conjunto. Sin Administrador obligatorio, segundo aprobador, autoservicio o permisos universales inventados. Buque, Centro, Empresa y titular son sujetos, no Actores adicionales. Centro sin Empresa no obliga a adscripción ficticia; tampoco se inventa política universal de mismo ámbito empresarial o compartición entre Empresas. Desconocimiento esencial de reglas/permisos impide la actuación ordinaria.

Una propuesta acotada sobre Buque existente e inequívoco y Centro existente e identificable cuando corresponda. Establecer, cambiar o retirar son modalidades del mismo objetivo; no CRUD universal, alta masiva, borrado físico, fusión, reparación de referencias contradictorias o creación de sujetos. La referencia es opcional: ausencia conocida legítima distinta de desconocimiento y de múltiples referencias no resueltas. No imponer Centro por existir base, Acta, propiedad o utilización; Buque alquilado/prestado puede carecer de referencia organizativa. Un Centro puede ser referencia de varios Buques sin permitir varios Centros simultáneos para el mismo Buque.

Relación organizativa distinta de propiedad jurídica, puerto, amarre, BuqueBase, disponibilidad, autorización de uso, asignación o utilización efectiva. Identidad y significado no inferidos por nombre, dirección, titular o coincidencia física. Recuperar referencia anterior o ausencia conocida, Centro propuesto, fundamento, reglas, ámbito e histórico pertinente; contexto esencial ambiguo/contradictorio impide sin asumir ausencia o retirada. Propuesta completa y efectos se valoran conjuntamente: no aplicar sólo partes aceptables cuando el conjunto no sea admisible. Retirar referencia conserva ausencia conocida e histórico, sin eliminar Buque/Centro ni exigir sustituto.

Clasificaciones existentes de Buque/Centro sólo cuando afectan admisibilidad, sin nuevo Tipo de vínculo o principalidad obligatorio. RF-CFG-005/RN-CFG-009 para apartado general, rama/anclaje, agrupadores, hojas y otras opciones admitidas por contexto; extensiones compatibles por catálogo/reglas sin código por opción. Etiquetas pueden repetirse entre ramas con identidad contextual distinta, sin duplicación de opción en un mismo ámbito de selección; sin lista cerrada o profundidad universal. Opción disponible no acredita admisibilidad universal ni crea capacidad por etiqueta. No se administra Tipo ni se completan políticas ausentes dentro de este CU.

Equivalencia completa exige mismo Buque, misma referencia o ausencia conocida y condiciones/alcance realmente conservados. Nombre, ubicación o antecedente histórico no basta; referencia retirada o desconocida no se reactiva automáticamente. Conservar trazabilidad del equivalente actual sin duplicación, cambio ficticio o reparación silenciosa. Propuesta nueva admisible se presenta con situación anterior, resultado, diferencias, efectos y alcance. Gestor confirma o no confirma la propuesta concreta. No confirmación voluntaria anterior a aplicación diferenciada de impedimento/fallo o cancelación posterior, sin reversión de relación previa válida.

Antes de aplicar, revalidar Buque, referencia anterior/propuesta, Centro, reglas/Tipo pertinentes, autorización y alcance actuales. Cambio esencial, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente. Propuesta modificada requeriría nueva valoración/confirmación; no bucle, espera, bloqueo, transacción o reintento técnico impuesto. Aplicar sólo mantenimiento confirmado todavía admisible, conservando como máximo una referencia, sin representar estados intermedios técnicos o borrado general.

Propuesta, confirmación, aplicación y conservación efectiva diferenciadas. Conservar referencia o ausencia conocida, fundamento/alcance e histórico o trazabilidad exigibles. Parcialidad/fallo/indeterminación esenciales no acredita completitud, ausencia absoluta de efectos, rollback o reparación; comunicar límites no satisface obligaciones esenciales. Conservar lo válido e identificar otras actuaciones sin ejecutarlas. Incidencia transversal de comunicación no borra relación válida ni reinterpreta pasado. Histórico funcional RN-AUD-001/002/003 independiente de activación de Auditoria, con valores/referencias suficientes sin copia/versionado íntegros universales.

Cambio organizativo posterior no reescribe Actas, prácticas, asignaciones, Desplazamientos o Resultados anteriores. No heredar temporalidad de BuqueBase ni imponer Fecha/periodo universal de vínculo: sólo información temporal funcionalmente necesaria con naturaleza, precisión y fundamento pertinentes. Base física CU-059, adscripción Centro–Empresa CU-050, participación/principalidad CU-049/051, asignación CU-011 y Desplazamiento CU-012 mantienen objetivos independientes. Compartir contexto no genera include/extend. Fuera identidad de sujetos, propiedad, actividad efectiva, contactos/documentos, permisos/políticas ausentes, clases, datos y persistencia. Cierres anteriores conservados.

DA-059 y guía mantienen 29 pasos y 35 conexiones creadas al existir ambos extremos, con nombres completos y códigos sólo auxiliares fuera de textos UML; Documentation junto a cada elemento. Siete decisiones, dos Merge y cuatro comunicaciones terminales. No confirmación voluntaria diferenciada de fallo: criterio DA 25 conforme. Sin concurrencia de ejecución, interrupciones o notas UML: criterios 17/26/36 no aplicables. Documentation del Merge del paso 20 y nombre visible del paso 27 corregidos y contrastados en imagen/XMI nuevos; textos canónicos y comportamiento no alterados para acomodar la herramienta. Antecedentes de las omisiones permanecen trazables.

DS reevaluado según DS-000 §§5/6.1: solicitud, contexto, propuesta/confirmación, revalidación y conservación quedan ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar servicio organizativo, repositorio o aprobador para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU revisada documentalmente: Gestor, Use Case, Association y Documentation coincidentes; materialización futura en vista temática útil pendiente, sin acreditarla.

Rutas verificadas: CU-08-recursos-logistica, DA 08-organizacion y guías por tipo. Índices/panel coordinados: 59 DA en diez grupos, dos en organización. Sin nuevas carpetas, renumeración o cambios de paquetes/modelos UML. Terminología vigente elemento asociado/proceso asociado preservada cuando proceda. Fuentes RF/DOM/NOM conservan sus estados. Cierre material limitado a DA-059, sin afirmar actualización de otros diagramas de la exportación o de ajustes terminológicos independientes. Ningún pendiente esencial impide comprender el objetivo delimitado; evolución posterior preservará identidad, trazabilidad y responsabilidad documental.

Contraste material cerrado 2026-10-15 con imagen DA-059 — Mantener el Centro de referencia de un Buque(1).jpg y fav(2).xmi corregidos: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation de diagrama/particiones/nodos, pertenencias, extremos y guardas conformes. Documentation del Merge del paso 20 incorporada; nombre del paso 27 íntegro visible. Gestor contiene 1/2/7/13/14; Sistema restantes. Revalida 15/16 antes de aplicar 17. Merge 20 recibe 11/19; Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 conduce a 24/25; cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas. Sin diferencias, duplicados, elementos adicionales, Fork/Join, bucle, espera o interrupción. Revisión visual y estructural independientes, sin correcciones pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad; omisiones y correcciones materiales permanecen como antecedentes. Sin nuevas correcciones o reconstrucción del diagrama.

Evaluados **43 criterios: 40 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Singularidad, equivalencia, confirmación/revalidación y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-060 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-060 §7 distingue DOM directa, CEN/CFG contextuales y REC/base como frontera. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes contrastadas; ninguna construcción histórica importada automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel coherente con relación conceptual Buque–Centro, sin clase de vínculo o persistencia impuestas. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen propuesta, valoración, confirmación, aplicación y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 29 nodos; sin acción por campo o CU por modalidad de mantenimiento. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation completa en XMI corregido, incluido Merge del paso 20. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation exacta junto a cada elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones: autorización, suficiencia, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-060 §2 concreta controles desde DOM-003 §§7.9/9.4 y SEG/AUD; sin atribuir RF procedimental inexistente. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Catorce guardas sí/no conformes; recuperación hacia suficiencia sin guarda. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation comprensibles sin códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Nuevo/equivalente, no confirmación, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 20 recibe 11/19 y Merge 26 cuatro impedimentos de 4/6/9/16. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join: no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge como convergencias de alternativas sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia de ejecución ni mecanismos técnicos anticipados por la relación organizativa. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor contiene 1/2/7/13/14; Sistema restantes, confirmado visualmente y en XMI. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor canónico reutilizado en guía; sin Actor específico del mantenimiento. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Buque, Centro, Empresa y titular son sujetos; no nuevos Actores, servicios o clase de vínculo. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Falta de autorización, contexto insuficiente, propuesta inadmisible o cambio previo representados. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación 14→24/25 distinta de fallo/impedimento y sin revertir relación previa. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; cuatro comunicaciones llegan a Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro resultados derivados de admisibilidad, confirmación y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Confirmación/aplicación no acredita referencia completamente conservada. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Referencia propuesta, aplicación y referencia/ausencia realmente conservadas diferenciadas. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra lo válido ni reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin bloqueo, repositorio, transacción o rollback impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado y sin PRC específico inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 29 pasos con Documentation junto al elemento y 35 conexiones con nombres completos de extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía progresiva por contexto/propuesta, confirmación/revalidación y conservación/convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen corregida legible, nombre del paso 27 íntegro y cruces diferenciados de convergencias. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(2).xmi confirma tipos, textos, pertenencias y flujos, incluido Merge del paso 20. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen nueva revisada separadamente del XMI; nombre completo del paso 27 confirmado. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente/modelo coincidentes: 29 nodos, dos particiones y 35 flujos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen/XMI iniciales y corregidos trazados en fuente §§4.1/4.2 y guía §§3.1/3.2. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara singularidad opcional, ausencia conocida, equivalencia y conservación sin confundir base o actividad. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-059 estable en 08-organizacion, con identidad y nombre propios. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA/inventario coordinados: 59 DA en diez grupos, dos en organización. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
