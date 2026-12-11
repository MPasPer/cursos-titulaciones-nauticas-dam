# DA-053 — Provisionar el catálogo base de Tipo en una instalación

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-053 — Provisionar el catálogo base de Tipo en una instalación.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-053 — Provisionar el catálogo base de Tipo en una instalación |
| **Identificador** | DA-053 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Representa la provisión inicial del catálogo base de Tipo en una instalación, diferenciando estado y necesidad inicial, identidad y duplicidad contextual, coherencia de conjunto, equivalencia, confirmación, revalidación y conservación exigible. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-022 · CU-023 · CU-052 · CU-053 · CU-054 · DA-053 |
| **Dependencias** | RF-CFG-005/006/007 · RN-CFG-001/002/009/010/011/012/013/014 · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §§12.5.2–12.5.7 |
| **Palabras clave** | Tipo, catálogo base, provisión inicial, identidad funcional, ramas, duplicidad contextual, extensiones, elemento asociado, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión visual y contraste XMI](#41-revisión-visual-y-contraste-xmi)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-054](../../../05-casos-uso/CU-09-tipos-configuracion/CU-054-Provisionar-el-catalogo-base-de-Tipo-en-una-instalacion.md).

**Documentation exacta del diagrama:**

> Representa la provisión inicial del catálogo base de Tipo en una instalación, diferenciando estado y necesidad inicial, identidad y duplicidad contextual, coherencia de conjunto, equivalencia, confirmación, revalidación y conservación exigible.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita y precisa conjunto inicial y fundamento de provisión, y confirma o no confirma la propuesta concreta bajo responsabilidad administrativa y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación, recuperación de definición/estado, valoración de necesidad inicial, identidad y admisibilidad conjunta, presentación/revalidación, provisión sustentada y conservación de catálogo, extensiones e histórico exigible.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una actuación administrativa de provisión inicial del catálogo base de Tipo en una instalación identificada. | N02 — Solicitar provisión inicial del catálogo base de Tipo |
| N02 | Administrador del Sistema · Action | Solicitar provisión inicial del catálogo base de Tipo | Solicita dotar a una instalación del catálogo base inicial desde definición reproducible, sin instalar el Sistema o escoger mecanismo técnico. | N03 — Identificar instalación, definición y alcance inicial |
| N03 | Sistema · Action | Identificar instalación, definición y alcance inicial | Identifica instalación, definición y conjunto inicial solicitado para comprobar acceso específico, sin inferir árbol vacío o permiso universal. | N04 — ¿Está autorizada la provisión inicial? |
| N04 | Sistema · Decision Node | ¿Está autorizada la provisión inicial? | Distingue autorización específica para provisión y alcance real de ausencia o indeterminación, sin habilitar todas las actuaciones administrativas. | [sí] N05 — Recuperar definición y estado de la instalación; [no] N30 — Reunir impedimentos de provisión |
| N05 | Sistema · Action | Recuperar definición y estado de la instalación | Recupera definición reproducible, catálogo/contenido existente, elementos asociados, políticas y referencias pertinentes, sin copiar taxonomía histórica o suponer vacío inicial. | N06 — ¿Es suficiente el contexto para valorar la provisión? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto para valorar la provisión? | Comprueba instalación, definición y estado interpretables con información esencial del conjunto inicial y dependencias; desconocimiento no acredita ausencia de catálogo. | [sí] N07 — Precisar conjunto inicial y fundamento de provisión; [no] N30 — Reunir impedimentos de provisión |
| N07 | Administrador del Sistema · Action | Precisar conjunto inicial y fundamento de provisión | Precisa conjunto inicial requerido y fundamento de provisión desde definición reproducible, sin fragmentar componentes esenciales para declarar resultado completo. | N08 — Valorar necesidad inicial y contenido existente |
| N08 | Sistema · Action | Valorar necesidad inicial y contenido existente | Distingue provisión nueva, complemento compatible de la misma o reiteración equivalente de actualización posterior; valora estado real sin borrar para empezar de cero. | N09 — ¿Corresponde la actuación a provisión inicial sustentada? |
| N09 | Sistema · Decision Node | ¿Corresponde la actuación a provisión inicial sustentada? | Comprueba necesidad inicial o repetición/complemento de la misma definidos; actualización posterior, fundamento incierto o contenido contradictorio impide ejecutarla como provisión. | [sí] N10 — Comparar identidades y diferencias de provisión; [no] N30 — Reunir impedimentos de provisión |
| N10 | Sistema · Action | Comparar identidades y diferencias de provisión | Compara identidad, rama y significado y determina contenido inicial aún necesario; etiquetas iguales entre ramas no se fusionan o tratan como duplicados globales. | N11 — ¿Son coherentes las identidades y la duplicidad contextual? |
| N11 | Sistema · Decision Node | ¿Son coherentes las identidades y la duplicidad contextual? | Comprueba referencias interpretables y ausencia de duplicación de la misma opción en su ámbito; identidad ambigua o significado contradictorio impide propuesta coherente. | [sí] N12 — Valorar admisibilidad conjunta de provisión; [no] N30 — Reunir impedimentos de provisión |
| N12 | Sistema · Action | Valorar admisibilidad conjunta de provisión | Valora políticas, protección, elementos asociados, dependencias, extensiones y referencias pertinentes del conjunto inicial, sin sobrescribir por omisión o aplicar sólo partes aceptables por defecto. | N13 — ¿Es admisible el conjunto inicial propuesto? |
| N13 | Sistema · Decision Node | ¿Es admisible el conjunto inicial propuesto? | Comprueba sustento del conjunto inicial y su compatibilidad con contenido previo, extensiones y referencias exigibles; componente esencial incompatible o desconocido impide aplicación. | [sí] N14 — ¿Ya está conservado el catálogo inicial equivalente completo?; [no] N30 — Reunir impedimentos de provisión |
| N14 | Sistema · Decision Node | ¿Ya está conservado el catálogo inicial equivalente completo? | Comprueba conjunto inicial completo por definición/contexto, identidad, significado, estructura y propiedades pertinentes; etiqueta, cantidad o éxito anterior declarado no basta. | [sí] N15 — Conservar trazabilidad de provisión equivalente; [no] N16 — Presentar propuesta y efectos de provisión |
| N15 | Sistema · Action | Conservar trazabilidad de provisión equivalente | Conserva solicitud y conjunto inicial equivalente completo verificado sin recrear estándares, fusionar etiquetas entre ramas o producir cambio ficticio. | N24 — Reunir catálogo inicial provisionado o equivalente |
| N16 | Sistema · Action | Presentar propuesta y efectos de provisión | Presenta definición, contenido previo a conservar, diferencias iniciales pendientes, efectos y alcance pertinentes para confirmar esa propuesta sin aplicarla todavía. | N17 — Confirmar o no confirmar provisión propuesta |
| N17 | Administrador del Sistema · Action | Confirmar o no confirmar provisión propuesta | Expresa confirmación o no confirmación de propuesta y alcance concretos sin aplicar por esa respuesta ni eludir políticas, protección o autorización. | N18 — ¿Se confirma la provisión propuesta? |
| N18 | Administrador del Sistema · Decision Node | ¿Se confirma la provisión propuesta? | Distingue confirmación explícita de esa propuesta de no confirmación en la actuación actual, sin aprobador adicional o espera indefinida. | [sí] N19 — Revalidar necesidad inicial y condiciones de provisión; [no] N28 — Conservar no confirmación de provisión |
| N19 | Sistema · Action | Revalidar necesidad inicial y condiciones de provisión | Después de confirmar y antes de aplicar, comprueba instalación, necesidad inicial, definición, estado, identidades, políticas, elementos asociados, dependencias, referencias/extensiones y autorización actuales. | N20 — ¿Sigue siendo admisible la provisión confirmada? |
| N20 | Sistema · Decision Node | ¿Sigue siendo admisible la provisión confirmada? | Comprueba continuidad de propuesta y necesidad inicial; cambio relevante o indeterminación impide aplicar sin convertirla en actualización, ampliar alcance o sobrescribir cambios intervenidos. | [sí] N21 — Provisionar contenido inicial permitido y sustentado; [no] N30 — Reunir impedimentos de provisión |
| N21 | Sistema · Action | Provisionar contenido inicial permitido y sustentado | Incorpora únicamente contenido inicial aún necesario, confirmado y admisible, sin duplicar estándares o sustituir destructivamente nodos previos. | N22 — Conservar catálogo inicial y fundamento de provisión |
| N22 | Sistema · Action | Conservar catálogo inicial y fundamento de provisión | Conserva resultado, identidades, definición, fundamento y alcance pertinentes, distinguiendo aplicación de completitud realmente acreditada. | N23 — Preservar contenido compatible, extensiones e histórico |
| N23 | Sistema · Action | Preservar contenido compatible, extensiones e histórico | Preserva contenido previo compatible, extensiones legítimas y referencias históricas exigibles cuando existan, sin inventar hechos anteriores o depender exclusivamente de Auditoria. | N24 — Reunir catálogo inicial provisionado o equivalente |
| N24 | Sistema · Merge Node | Reunir catálogo inicial provisionado o equivalente | Reúne resultado inicial provisionado o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible. | N25 — ¿Se ha conservado el conjunto inicial exigible? |
| N25 | Sistema · Decision Node | ¿Se ha conservado el conjunto inicial exigible? | Comprueba conjunto inicial completo, identidad, fundamento, extensiones y referencias o trazabilidad exigibles, distinguiendo completitud de parcialidad, fallo o indeterminación. | [sí] N26 — Comunicar catálogo inicial y alcance conservados; [no] N27 — Comunicar límites de conservación de provisión |
| N26 | Sistema · Action | Comunicar catálogo inicial y alcance conservados | Comunica provisión o equivalencia y alcance realmente conservados sin acreditar preparación integral de instalación, permisos universales u otros objetivos. | N33 — Fin |
| N27 | Sistema · Action | Comunicar límites de conservación de provisión | Comunica alcance conocido y límites esenciales sin afirmar provisión completa, ausencia absoluta de cambios, rollback o reparación automática. | N33 — Fin |
| N28 | Sistema · Action | Conservar no confirmación de provisión | Conserva respuesta y trazabilidad permitidas de no confirmación sin ejecutar propuesta o tratarla como reversión de contenido aplicado. | N29 — Comunicar provisión no confirmada |
| N29 | Sistema · Action | Comunicar provisión no confirmada | Comunica que la propuesta no fue confirmada y no se ejecuta en esta actuación, diferenciando respuesta de impedimento y conservación limitada. | N33 — Fin |
| N30 | Sistema · Merge Node | Reunir impedimentos de provisión | Reúne falta de autorización, contexto insuficiente, necesidad ajena a provisión inicial, identidades incoherentes, conjunto inadmisible o pérdida de sustento tras confirmar como alternativas previas a aplicación. | N31 — Conservar motivo de provisión impedida |
| N31 | Sistema · Action | Conservar motivo de provisión impedida | Conserva motivo y trazabilidad permitidos sin aplicar propuesta, reparar contexto o iniciar automáticamente actualización posterior. | N32 — Comunicar provisión impedida |
| N32 | Sistema · Action | Comunicar provisión impedida | Comunica impedimento y límites permitidos sin afirmar catálogo inicial completo, instalación técnica realizada o ejecución de otra actuación. | N33 — Fin |
| N33 | Sistema · Activity Final Node | Fin | Finaliza con catálogo inicial y alcance conservados, límites de conservación, propuesta no confirmada o provisión impedida sin extender resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Nueve decisiones: autorización, suficiencia, necesidad inicial, identidad/duplicidad contextual, admisibilidad conjunta, equivalencia, confirmación, continuidad y conservación. Necesidad inicial/complemento/reiteración se valora en 8/9; actualización posterior o indeterminación impide provisión. Identidad en 10/11 y admisibilidad conjunta en 12/13 diferenciadas. Etiquetas iguales entre ramas no son duplicado global.

Administrador del Sistema contiene Inicio, solicitud, precisión y confirmación/decisión 1/2/7/17/18. Sistema presenta 16, revalida 19/20 y provisiona 21. Merge 24 recibe nuevo/equivalente desde 15/23; Merge 30 recibe seis impedimentos desde guardas no de 4/6/9/11/13/20. No confirmación sigue 28/29. Cuatro comunicaciones 26/27/29/32 alcanzan Fin 33.

Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle por nodo o espera. Conjunto funcional sin algoritmo de inserciones/reanudación, transacción o atomicidad física. Contenido compatible, extensiones y referencias previas preservados cuando existan; no históricos ficticios.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-14:** CU-054, DA-053 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Catálogo documental completo y restantes objetivos de configuración mantienen pendientes independientes.


### 4.1. Revisión visual y contraste XMI

**Contraste material cerrado 2026-10-14:** imagen DA-053 — Provisionar el catálogo base de Tipo en una instalación.jpg y fav(10).xmi de esta entrega. Confirmados 33 nodos, dos particiones, 41 Control Flows, nueve Decision Nodes, dos Merge Nodes y dieciocho guardas. Nombres, tipos, Documentation exacta de diagrama, particiones y nodos, pertenencias, extremos y guardas coinciden con fuente y guía; sin diferencias pendientes. Flujos sin nombre, guardas sí/no y sin elementos adicionales o duplicados.

Administrador del Sistema contiene Inicio, solicitud, precisión y confirmación/decisión en pasos 1/2/7/17/18 tanto visualmente como por pertenencia real en XMI. Sistema contiene los demás nodos: presentación 16, revalidación 19/20 y provisión 21. Necesidad inicial/contenido existente en 8/9, identidad/duplicidad contextual en 10/11 y admisibilidad conjunta en 12/13 diferenciadas. Merge 24 recibe nuevo/equivalente desde 15/23; Merge 30 reúne seis impedimentos desde 4/6/9/11/13/20. No confirmación sigue 28/29.

Las cuatro comunicaciones terminales de pasos 26/27/29/32 llegan al mismo Fin 33 mediante Control Flows sin nombre ni guarda. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle o espera. Imagen legible, nombres completos, guardas visibles y cruces diferenciados de convergencias; recorridos identificables. No se requieren ajustes gráficos o estructurales.

Documentation conserva necesidad inicial frente a actualización posterior, complemento compatible de la misma provisión y reiteración equivalente sin recreación estándar. Ausencia conocida no equivale a estado desconocido. Etiquetas iguales entre ramas son admisibles sin fusión global; duplicación de la misma opción dentro del ámbito no se admite. Contenido compatible, extensiones válidas y referencias históricas exigibles preservados, sin históricos ficticios. Propuesta, confirmación, provisión y conservación diferenciadas; parcialidad no acredita conjunto inicial completo. No mecanismo técnico de instalación o actualización impuesto.

CU, fuente DA y guía DA permanecen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión persistida y primera consolidación. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin nueva colaboración temporal suficientemente definida que justifique otro identificador; ausencia de sistema externo no constituye el motivo único. No quedan cambios pendientes en Visual Paradigm para este DA. Imagen y XMI se conservan como evidencias aportadas, sin modificación.


**Cierre formal 2026-10-14:** fase En revisión completada; 1.0 Consolidado. Registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-14 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces y rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental diferenciada de materialización futura de CU.

RF-CFG-007 y RN-CFG-011 respalda provisión inicial reproducible requerida por elementos asociados activos. Se concreta procedimiento administrativo de solicitud, comparación, propuesta, confirmación y revalidación, sin atribuir esos pasos completos al RF. Catálogo documental P2 sigue pendiente: el recorrido exige definición suficiente para conjunto inicial y dependencias, no la inventa ni declara completo el catálogo documental general. No copia automática de taxonomías históricas. Provisión funcional no inicia despliegue, bootstrap de Usuario/permisos, seeds, migraciones, importación o algoritmo; DOM-003 §12.5.5 difiere mecanismos técnicos.

Administrador del Sistema canónico bajo autorización específica RN-SEG-001 para alcance real, con responsabilidad expresa conforme a CU-000 §9.5 bis. Instalación, catálogo, definición, Tipo, Empresa, Configuracion y elementos asociados son contexto/sujetos; sin nuevo Actor, PRC o aprobador externo. Contexto administrativo verificable permite iniciar comprobaciones sin presumir permiso o árbol vacío. CU-022 administra nodo, CU-023 asignación, CU-052 particularización y CU-053 actualización posterior. No include/extend por contexto ni ejecución automática de esos objetivos.

Necesidad inicial se valora separadamente de identidad y admisibilidad. Ausencia conocida no es estado desconocido; instalación identificada no demuestra falta de contenido o histórico. Provisión nueva requiere conjunto inicial sustentado. Contenido parcial de esa misma provisión admite complemento únicamente con identidad, significado, compatibilidad y alcance faltante interpretables; no reemplazar nodos incompatibles, borrar para empezar de cero o afirmar continuidad por éxito anterior declarado. Catálogo inicial completo equivalente conserva trazabilidad sin recreación. Alterar catálogo establecido a otra definición pertenece a actualización CU-053, no se ejecuta renombrándolo como provisión. Fundamento incierto, contradicción o indeterminación esencial impide esta actuación.

Tipo único jerárquico autorreferenciado sin Grupo/Subgrupo activos. DOM-003 §12.5.3 diferencia codigo funcional de clave técnica, profundidad, orden y ruta; no parsing o formato definitivo impuestos. Comparación por identidad y significado, sin correspondencia automática por etiquetas. Identidades ambiguas, referencia estándar duplicada o significado contradictorio impide propuesta coherente, sin recodificar, fusionar o reparar automáticamente. Precisión del usuario: «Pendiente» puede ser hoja distinta en Estados de Inscripción, Estados de pago y Estados de Factura. Cada nodo tiene identidad/contexto/elemento asociado propios; etiqueta entre ramas no es duplicación global. Dentro de cada ámbito no habrá dos opciones que dupliquen la misma opción. Ejemplos no declaran catálogo creado ni unicidad física por nombre/padre. NOM-002 exige reutilizar el mismo concepto UML, no fusionar conceptos distintos por su etiqueta.

RF-CFG-005/006, RN-CFG-009/010/013/014 y DOM-003 §§12.5.2–12.5.7 conserva políticas, protección, origen, editabilidad, disponibilidad y validez contextual diferenciados. Agrupadores y hojas, otros nodos seleccionables sólo cuando contrato lo admita y sin profundidad universal. Clasificaciones/ramas/elementos asociados con descripción general distinta de agrupadores/opciones. Propuesta conjunta considera dependencias esenciales dentro/fuera del alcance, extensiones y referencias pertinentes. Componente esencial incompatible o desconocido impide aplicación del conjunto, sin ejecutar partes aceptables por defecto. Conservar contenido compatible y extensiones legítimas sin sobrescribir por omisión; provisión no edita Configuracion o asignaciones.

Opciones iniciales abiertas a hojas compatibles futuras por catálogo/reglas declaradas sin código por opción; etiqueta nueva no implementa regla, permiso o capacidad. Añadir descendientes a hoja utilizada exige valorar selección futura conservando pasado. Disponibilidad no concede selección universal, autorización o preparación integral de instalación. Comprobar conjunto inicial completo por definición/contexto, identidad, significado, estructura y propiedades pertinentes; etiqueta, cantidad, coincidencia parcial o declaración anterior no acredita equivalencia. Repetición conserva trazabilidad sin recrear estándares.

Presentar propuesta concreta, contenido previo a conservar, diferencias iniciales, efectos y alcance. Administrador confirma o no confirma; confirmar no aplica todavía, no confirmación conserva respuesta sin ejecutar y se diferencia de fallo/reversión. Revalidar instalación/necesidad inicial, definición, estado, identidad, políticas/contratos, dependencias, referencias/extensiones y autorización antes de aplicar. Cambio relevante o indeterminación impide esa aplicación, sin ampliarla, sobrescribir o convertirla silenciosamente en actualización. No bucle por nodo, bloqueo, transacción o atomicidad física impuestos.

RN-CFG-002/012/013/014 y RN-AUD-001/002/003 contextualiza conservación/protección cuando existe contenido previo. Preservar extensiones y referencias históricas exigibles independientemente de Auditoria y catálogo actual; no inventar hechos históricos en instalación sin ellos ni destruir los existentes. Valores/referencias suficientes sin copia/versionado íntegros obligatorios. Fechas con naturaleza y precisión pertinentes, sin timestamp universal. Definición, propuesta, confirmación, provisión y conservación diferenciadas. Parcialidad/fallo/indeterminación no acredita conjunto inicial completo; comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. Identificar otras actuaciones sin ejecutarlas; no borrar, recalcular o reetiquetar hechos anteriores.

DA-053 justificado por necesidad inicial, identidad/contexto, admisibilidad, equivalencia, confirmación/revalidación y conservación, con nueve decisiones, dos Merge y cuatro comunicaciones terminales. Guía de 33 pasos con Documentation exacta junto al elemento y 41 conexiones al existir extremos por referencia auxiliar/nombre completo; códigos fuera de nombres/descripciones UML. Criterio DA 25 conforme por no confirmación voluntaria distinta de fallo/impedimento, sin reversión. Sin Fork/Join, interrupción o notas UML que evaluar. Contraste visual y XMI cerrados sin ajustes.

DS reevaluado según DS-000 §§5/6.1: solicitud, presentación, confirmación y resultado con valoración funcional del conjunto y conservación ordenadas en DA. Sin colaboración temporal adicional suficientemente definida; no inventar instalador/importador o lifelines técnicas. Ausencia de sistema externo no excluye DS; reevaluar al concretar responsabilidades/mensajes o continuidad parcial con explicación temporal adicional. Sin nuevo identificador. Guía CU revisada documentalmente: Actor, Use Case, Association y Documentation conformes sin acreditar materialización futura.

Rutas verificadas: CU-09-tipos-configuracion, DA 04-tipos-y-configuracion y guías por tipo. Índices/panel coordinados: 53 DA en ocho grupos, cinco en tipos/configuración. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierres anteriores conservados. Fuera catálogo documental completo P2, políticas ausentes, instalación técnica, creación de identidad/Empresa/Configuracion, actualización posterior, permisos/capacidades nuevos y hechos académicos/económicos. Sin nueva carpeta, renumeración, agrupamientos, clases, datos o implementación. No pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-14 con imagen DA-053 — Provisionar el catálogo base de Tipo en una instalación.jpg y fav(10).xmi: 33 nodos, dos particiones, 41 Control Flows, nueve decisiones, dos Merge y dieciocho guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Administrador contiene 1/2/7/17/18; confirmación/decisión realmente asignadas a su partición. Sistema presenta 16, revalida 19/20 y provisiona 21. Necesidad inicial en 8/9, identidad en 10/11 y admisibilidad conjunta en 12/13. Merge 24 recibe 15/23; Merge 30 impedimentos de 4/6/9/11/13/20. No confirmación sigue 28/29; cuatro comunicaciones 26/27/29/32 llegan al Fin 33. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin correcciones pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de la unidad; registros materiales permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Actualización documental sin reconstrucción del diagrama.

Evaluados **43 criterios: 40 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Necesidad inicial, identidad, conjunto y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-054 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-054 §7 identifica RF/RN/DOM y marcos. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales; histórico no trasladado automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel de análisis sin instalación técnica o almacenamiento impuesto. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen necesidad, comparación, valoración, confirmación y provisión. |
| 8 | la granularidad resulta coherente; | Conforme | 33 nodos sin acción por cada valor Tipo; necesidad separada de identidad. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos coincide en fav(10).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incluye Documentation exacta al crear cada elemento. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Nueve decisiones: autorización, suficiencia, necesidad, identidad, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-054 §2 concreta controles respaldados por RF-CFG-007/RN-CFG-011 y reglas de protección. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Dieciocho guardas sí/no semánticas y conformes en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres/Documentation legibles sin códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Nuevo/equivalente, impedimento, no confirmación y límites representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 24 reúne provisionado/equivalente; Merge 30 seis impedimentos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join: no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge convergen alternativas, sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia, transacción o bloqueo técnico anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Confirmación/decisión en Administrador; presentación/revalidación/provisión en Sistema. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Actor administrativo canónico reutilizado en guía; partición no crea Actor distinto. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Instalación/catálogo/definición/Tipo no son Actores nuevos. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Necesidad ajena, identidad, insuficiencia o pérdida de sustento impiden; conservación limitada diferenciada. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación voluntaria 28/29 distinta de fallo/impedimento, sin reversión. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; cuatro comunicaciones llegan al Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Resultados derivados de necesidad, admisibilidad, equivalencia y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Intento y confirmación no acreditan catálogo inicial completo. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Contenido previo, propuesta, provisión y conjunto conservado diferenciados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallos transversales no borran lo válido ni reinterpretan histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin atomicidad física, rollback, importación o algoritmo impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables, DS evaluado, sin PRC inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 33 pasos y 41 conexiones con Documentation y extremos por nombre completo. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía progresiva por contexto/necesidad, comparación, admisibilidad y conservación. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible, guardas visibles, cruces diferenciados y cuatro llegadas al Fin. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(10).xmi comprueba tipos, textos, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen complementa XMI, revisión visual registrada en §4.1. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente y modelo coinciden: 33 nodos, dos particiones y 41 flujos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen y fav(10).xmi identificados en fuente §4.1 y guía §3.1. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara provisión frente a actualización y conjunto inicial realmente conservado. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-053 estable en 04-tipos-y-configuracion con identidad propia. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados: 53 DA, ocho grupos, cinco en tipos/configuración. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
