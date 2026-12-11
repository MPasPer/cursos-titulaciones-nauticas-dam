# CU-048 — Adaptar las condiciones concretas de un Acta

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-048 — Adaptar las condiciones concretas de un Acta |
| **Identificador** | CU-048 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-12 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Permite al Gestor autorizado adaptar condiciones concretas de un Acta dentro del margen permitido, conservando fundamento, aplicación e histórico sin reducir obligaciones superiores ni reinterpretar automáticamente hechos o condiciones anteriores. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · PRC-002 · CU-009 · CU-010 · CU-011 · CU-019 · CU-020 · CU-021 · CU-023 · CU-048 · DA-047 |
| **Dependencias** | RF-ACT-002/005 · RF-NOR-004 · RN-ACT-002/003/007 · RN-NOR-004/006/007 · RN-CFG-001/002 · RN-AUD-001/002/003 · RN-SEG-001 · DOM-003 §6.16, Condiciones generales y condiciones concretas del Acta |
| **Palabras clave** | Acta, adaptación, condiciones concretas, mínimos, aplicación temporal, confirmación, histórico |

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas y límites](#5-alternativas-y-límites)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión formal, global y primera consolidación](#9-revisión-formal-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Adaptar de forma legítima e interpretable las condiciones concretas de un Acta existente, conservando qué cambia, su fundamento, ámbito y momento de aplicación y las condiciones anteriores.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-05-actas |
| Actor principal | Gestor bajo autorización específica para adaptar condiciones del Acta |
| Actores secundarios | Ninguno confirmado |
| Resultados | Adaptación o condiciones equivalentes y alcance conservados; continuidad sin aplicar propuesta no confirmada; impedimento; límites de conservación |

Selección en inventario §26.103 e inicio §26.104. RF-ACT-005 y RN-ACT-007 respaldan adaptación; RF-ACT-002 y RN-ACT-002/003 exigen contexto conservado. Gestor conforme a CU-000 §9.5 bis. Normativa, Titulo, Empresa, Centro, Plantilla y Configuracion son fuentes o contexto, no Actores por existir. PRC-002 es referencia de preparación inicial, no proceso específico de adaptación posterior inventado.

## 2. Alcance y fronteras

Identificar Acta y alcance, comprobar autorización, recuperar condiciones anteriores y fuentes, precisar propuesta y aplicación, valorar suficiencia y coherencia, comprobar variación permitida, distinguir equivalencia, presentar diferencias y efectos, decidir sobre propuesta, revalidarla antes de aplicar, conservar adaptación legítima e histórico y comunicar alcance real y límites.

**Contexto:** Acta existente e identificable con condiciones anteriores interpretables. No crear otra Acta, Titulo, Empresa o referencia ficticia. Adaptación dentro de preparación inicial pertenece a CU-009/PRC-002; este objetivo responde a solicitud autónoma sobre contexto ya establecido. CU-019 mantiene condiciones generales del Titulo y excluye adaptación concreta del Acta. No confundir cambio de condiciones con cambiar la titulación de un Alumno.

**Fuentes y límites:** identificar condiciones generales, Normativa, ámbito, organización, Centros, Configuracion y demás referencias pertinentes, recuperando significado anterior y aplicación real. RF-NOR-004 y RN-NOR-006/007 impiden reducir, eliminar, convertir en opcional o eludir obligación superior aplicable mediante decisiones, Plantilla o Configuracion. Condición adicional o más exigente sólo admisible cuando esté permitida y sea coherente; no basta que el Gestor la desee. Una fuente legítima nueva puede alterar qué resulte exigible según su aplicación, pero la adaptación no modifica Normativa como autoridad ni autoriza reinterpretación automática del pasado.

No tratar información esencial desconocida sobre fuentes, límites, contexto o aplicación como conformidad. RN-CFG-001 limita variación; RN-NOR-007 no presupone Configuracion propia del Centro por introducir condiciones adicionales. RN-CFG-002 permite preservar valores o referencias suficientes sin exigir copia o versionado íntegro de Configuracion.

**Propuesta:** precisar contenido anterior, contenido propuesto, fundamento y alcance temporal/funcional pertinentes. Diferenciar condición organizativa variable, condición adicional permitida y requisito mínimo. Valorar conjunto, coherencia y efectos conocidos: la validez de algunos componentes no acredita una propuesta conjunta cuyo componente esencial siga indeterminado o inadmisible. No aplicar automáticamente sólo los componentes aceptables de una propuesta conjunta; si se desea otro alcance coherente, precisar otra propuesta y valorarla. No fragmentar un CU por categoría de condición.

Identificar efectos que puedan exigir revisión de planificación, recursos, participación individual, cumplimiento, situación o comunicaciones sin afirmar que tales actuaciones se hayan realizado. Una adaptación no ejecuta automáticamente los procesos asociados ni recalcula Resultados anteriores. No convertir condiciones actuales en prueba de vigencia histórica. Restricciones de Acta, cierre o aplicación se comprueban según reglas reales, sin reapertura automática o prohibición absoluta inventada de toda evolución.

**Equivalencia:** considerar mismo Acta, conjunto de condiciones, fuentes/fundamento, ámbito, Fechas y alcance de aplicación ya conservados; coincidencia de valores o etiquetas no basta. Una aplicación temporal nueva no se descarta por tener igual valor. Ante equivalencia completa verificada, conservar trazabilidad exigible de solicitud e informar condiciones y alcance ya conservados, sin afirmar adaptación nueva. Ante novedad, continuar con propuesta válida y decisión.

**Decisión y revalidación:** presentar diferencias, fundamento, aplicación y efectos antes de solicitar confirmación. Decisión del Gestor no puede eludir obligación superior. No confirmación conserva continuidad del contexto anterior y trazabilidad permitida sin aplicar la propuesta; no es fallo de validez o conservación. No se inventa espera indefinida, aprobación de otro actor o bucle de edición libre.

Antes de aplicar, comprobar que autorización, condiciones de referencia, propuesta confirmada, límites y aplicación continúan siendo suficientes y compatibles. Un cambio relevante o indeterminación impide aplicar lo que dejó de estar sustentado; informar motivo y permitir nueva solicitud fuera de este recorrido. No aplicar una propuesta diferente de la presentada y confirmada. Revalidación funcional no impone bloqueo técnico, transacción o algoritmo de concurrencia.

**Aplicación e histórico:** aplicar exclusivamente adaptación confirmada y aún admisible dentro del alcance permitido. Conservar condiciones, fuentes, fundamento, ámbito y momento pertinentes e histórico que permita interpretar antes y después. DOM-003 tiene dos §6.16: se cita Condiciones generales y condiciones concretas del Acta, no Participación del Instructor en ActividadTeorica. RN-ACT-003, RN-NOR-004 y RN-AUD-001/002 preservan significado; cambios de Titulo, Normativa, Configuracion, Plantilla, Empresa o Centro no activan adaptación automática. No sobrescribir silenciosamente contexto anterior ni reinterpretar hechos, acreditaciones, reconocimientos o Resultados anteriores.

Propuesta, confirmación y adaptación efectiva son diferentes. Comprobar condiciones realmente aplicadas/conservadas, fundamento e histórico/trazabilidad esenciales. Fallo, parcialidad o indeterminación no acreditan aplicación completa, aunque exista confirmación o parte de los datos. Comunicar alcance conocido y límites; no fabricar reversión ni afirmar que nada cambió si hay efectos válidos conservados. Conservar motivo de limitación no satisface obligación esencial ausente. Fallo de comunicación o trazabilidad no borra información válida. Auditoria complementa histórico funcional; no lo sustituye.

**Tipo y exclusiones:** utilizar Tipo sólo cuando proceda clasificación extensible, con apartado semántico y hojas admisibles diferenciados. No convertir toda obligación, condición o cambio en etiqueta; nuevas hojas compatibles seleccionables sin código por hoja no implementan nuevas reglas normativas o cálculos. No crear/preparar Acta como objetivo completo, definir condiciones generales CU-019, cambiar Configuracion de Empresa CU-023, administrar Normativa o seguridad, reprogramar CU-010, asignar recursos CU-011, matricular, registrar docencia o Practica, acreditar/reconocer cumplimiento, determinar situación CU-020, revisar Examen, emitir Titulo o cerrar/reabrir CU-021. No generar economía o comunicaciones automáticamente. Compartir contexto no impone include/extend.

## 3. Disparador y precondiciones

Gestor necesita concretar o adaptar condiciones organizativas o adicionales de un Acta existente dentro del margen permitido.

Acta y contexto anterior identificables y contexto de acceso verificable. Autorización, suficiencia de fuentes, admisibilidad, equivalencia y continuidad de la propuesta se comprueban en flujo. No se presupone que la solicitud o la mera existencia de Normativa/Configuracion autoricen una adaptación.

## 4. Flujo principal

1. Gestor solicita adaptación; Sistema identifica Acta y alcance y comprueba autorización.
2. Sistema recupera condiciones anteriores, fuentes e histórico pertinente y comprueba suficiencia.
3. Gestor precisa propuesta, fundamento y aplicación; Sistema valora límites y coherencia y comprueba admisibilidad del conjunto.
4. Sistema comprueba equivalencia completa. Si existe, conserva trazabilidad de solicitud y alcance anterior verificado sin otra adaptación.
5. Ante novedad admisible, Sistema presenta diferencias y aplicación; Gestor decide si confirma.
6. Si no confirma, Sistema conserva trazabilidad de no confirmación y comunica continuidad sin aplicar propuesta.
7. Si confirma, Sistema revalida contexto y propuesta; impedimento o información esencial insuficiente impide aplicar.
8. Si sigue siendo admisible, Sistema aplica adaptación sustentada, conserva fuentes y alcance temporal, histórico y efectos pendientes de objetivos responsables.
9. Sistema reúne adaptación nueva o condiciones equivalentes y comprueba conservación del alcance exigible.
10. Sistema comunica condiciones/adaptación y alcance conservados o límites esenciales de conservación.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización, contexto esencial insuficiente o conjunto inadmisible | Impedir adaptación solicitada y conservar motivo permitido |
| Condición adicional o más exigente | Admitir sólo si variación permitida y conjunto coherente |
| Propuesta reduce o elude obligación superior vigente | No admitir aunque el Gestor confirme o exista valor configurable |
| Parte esencial de propuesta conjunta no validable | No aplicar subconjunto automáticamente; otra propuesta requiere valoración propia |
| Conjunto, fundamento y aplicación completos ya conservados | Conservar trazabilidad y alcance verificado sin adaptación ficticia |
| Mismos valores con nueva aplicación temporal o fundamento relevante | No decidir equivalencia por etiqueta; valorar significado y reglas |
| Propuesta no confirmada | Mantener continuidad del contexto anterior sin aplicarla; no tratar como fallo |
| Contexto cambia o deja de ser suficiente tras confirmación | Impedir aplicación de propuesta no sustentada y comunicar motivo |
| Acta cerrada o con restricción pertinente | Aplicar reglas reales; no reabrir o reinterpretar automáticamente |
| Efectos que requieren otro objetivo funcional | Conservar conocimiento y revisión pendiente; no afirmar efectos ejecutados |
| Aplicación o conservación parcial, fallida o indeterminada | Comunicar alcance real y preservar información válida sin declarar completitud |

## 6. Postcondiciones e histórico

**Alcance conservado:** adaptación legítima confirmada y efectivamente aplicada/conservada, o condiciones completas equivalentes verificadas, con fuentes, aplicación e histórico/trazabilidad exigibles. No se deduce cumplimiento individual.

**No confirmación:** propuesta no aplicada en este recorrido y continuidad del contexto anterior conservada dentro del alcance conocido; trazabilidad permitida sin convertir propuesta en condiciones vigentes.

**Impedimento:** no aplicar propuesta no autorizada, insuficiente, inadmisible o no vigente en su contexto; motivo permitido y antecedentes válidos conservados.

**Límites:** alcance efectivamente conocido/aplicado/conservado diferenciado de parte esencial fallida o indeterminada; no se afirma conservación completa, ausencia absoluta de cambios o rollback por defecto.

No se modifican automáticamente condiciones históricas, otros Actas, hechos de alumnos, Resultados, Configuracion general o Normativa. Conservar qué condiciones resultaban aplicables y qué efectos requieren objetivos responsables posteriores.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| RF-ACT-005; RN-ACT-007 | Adaptación permitida concreta |
| RF-ACT-002; RN-ACT-002/003 | Condiciones e histórico del Acta |
| RF-NOR-004; RN-NOR-004/006/007 | Límites, condiciones adicionales y no retroactividad automática |
| RN-CFG-001/002 | Variación permitida y valores históricos interpretables |
| DOM-003 §6.16, Condiciones generales y condiciones concretas del Acta | Condiciones contextuales diferenciadas de generales |
| RN-AUD-001/002/003; RN-SEG-001 | Histórico/trazabilidad y autorización efectiva |
| CU-000 §9.5 bis; PRC-002; CU-009/019/023 | Gestor y fronteras de preparación, definición general y configuración |
| CU-010/011/020/021 | Objetivos elementos asociados independientes |

DA-047 justificado por propuesta, equivalencia, confirmación, revalidación y conservación. DS evaluado según DS-000 §§5/6.1: el orden significativo queda explícito en DA; no se confirma todavía una colaboración temporal adicional cuyo intercambio aporte suficiente claridad para otra representación. Sin nuevo DS ni identificador reservado. Reevaluar al contrastar modelo o delimitar responsabilidades con mensajes relevantes, incluida colaboración conceptual sin sistema externo. UCD diferido a futura vista temática útil.

**Nombre UML:** Adaptar las condiciones concretas de un Acta.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado adaptar condiciones concretas de un Acta dentro del margen permitido, conservando fundamento, aplicación e histórico sin reducir obligaciones superiores ni reinterpretar automáticamente hechos o condiciones anteriores.

**Association Gestor → Adaptar las condiciones concretas de un Acta — Documentation exacta:**

> Gestor solicita y precisa una adaptación de condiciones concretas de un Acta, decide sobre la propuesta comprobada y recibe el alcance conservado o sus límites bajo autorización específica, sin poder dejar sin efecto obligaciones superiores.

## 8. Aceptación y estado

**Primera consolidación 2026-10-13:** CU-048, DA-047 y guía DA 1.0 Consolidados tras fase 0.1 En revisión guardada, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). El criterio DA 25 se evalúa conforme por la no confirmación voluntaria separada de fallos, sin introducir cancelación de cambios ya aplicados. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierto todo mantenimiento de Acta o interpretación normativa.

Contraste material cerrado mediante imagen DA-047 — Adaptar las condiciones concretas de un Acta.jpg y fav(1).xmi aportados el 2026-10-13: 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Confirmación pertenece a Gestor; revalidación en Sistema después de confirmación y antes de aplicación. Merge 20 reúne adaptación/equivalencia; Merge 26 reúne cuatro impedimentos. No confirmación sigue 24/25; cuatro comunicaciones llegan al Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen y XMI revisados de forma complementaria; sin cambios materiales necesarios en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 y NOM-004. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces, rutas, dependencias, terminología, estados, fechas, trazabilidad y pendientes. Criterios literales con evidencia individual.

RF-ACT-005/RN-ACT-007 fundamenta adaptación de condiciones organizativas o adicionales dentro del margen permitido. RF-ACT-002/RN-ACT-002/003 exige conservar condiciones concretas y sus referencias. RF-NOR-004/RN-NOR-006/007 protege mínimos y obligaciones superiores: decisión humana, Plantilla o Configuracion no permite reducir, eliminar, convertir en opcional o eludir lo que siga siendo obligatorio. Más exigente sólo admisible cuando permitido y coherente. Condición esencial desconocida no acredita conformidad. Una fuente nueva puede alterar obligaciones según su aplicación real; adaptación no modifica Normativa como autoridad o reescribe el pasado automáticamente.

RN-CFG-001 permite variar sólo aspectos admitidos. RN-CFG-002 conserva valores o referencias históricas suficientes sin copia/versionado íntegro universal. Condiciones adicionales de Centro no presuponen Configuracion propia según RN-NOR-007. DOM-003 contiene dos §6.16: se utiliza el titulado Condiciones generales y condiciones concretas del Acta; no se modifica numeración del marco en este cierre. Histórico permite conocer condiciones aplicables al Acta y participantes en su momento.

CU-009 y PRC-002 crean y preparan Acta inicialmente; adaptación dentro de esa preparación permanece en su recorrido. CU-019 define/revisa condiciones generales y excluye adaptación concreta; CU-023 cambia asignación de Configuracion de Empresa. Este objetivo actúa sobre contexto ya establecido sin crear otra Acta ni duplicar dichos casos. CU-010 reprograma, CU-011 asigna recursos, CU-020 sintetiza situación y CU-021 cierra; adaptación no absorbe sus actuaciones. No inventar PRC específico posterior, include/extend o Actor por fuente. Gestor canónico conforme a CU-000 §9.5 bis bajo autorización específica RN-SEG-001; sin facultad universal de adaptación.

Precisar propuesta, fundamento, diferencias, ámbito y aplicación antes de valorar conjunto. Componentes válidos no permiten aplicar automáticamente subconjunto de una propuesta esencialmente inadmisible o indeterminada; otro alcance requiere propuesta y valoración propias. Equivalencia completa exige mismas condiciones, fuentes/fundamento, ámbito y aplicación conservados: mismo valor o etiqueta no bastan, y novedad temporal no se descarta. Rama equivalente conserva trazabilidad y alcance anterior verificado sin adaptación ficticia.

Presentar diferencias y efectos antes de decisión del Gestor. No confirmación voluntaria conserva continuidad sin aplicar propuesta y sigue salida propia, distinta de impedimento o fallo; no se inventa cancelación de adaptación ya aplicada. Confirmación no acredita aplicación ni permite eludir mínimo. Revalidar continuidad de autorización, referencia, contenido confirmado, límites y aplicación antes de actuar. Cambio relevante o indeterminación esencial impide aplicación y requiere otra valoración; no aplicar contenido diferente de lo presentado y confirmado. No se impone bloqueo, transacción o bucle de edición.

Conservar adaptación legítima y significado anterior mediante condiciones, fuentes, ámbito y momento pertinentes. Cambios de Titulo, Normativa, Configuracion, Plantilla, Empresa o Centro no activan adaptación automática. Restricciones reales de cierre y contexto se comprueban sin reapertura automática o prohibición absoluta de toda evolución. Identificar efectos que deban revisar objetivos elementos asociados, sin afirmar que ya se ejecutaron ni recalcular automáticamente hechos, acreditaciones, reconocimientos o Resultados anteriores. Tipo sólo clasifica cuando procede, con apartados y hojas admisibles diferenciados; ampliación compatible sin código por hoja no implementa regla normativa o cálculo nuevo.

RN-AUD-001/002/003 mantiene histórico independiente de Auditoria y trazabilidad pertinente. Verificar alcance efectivamente aplicado/conservado, fundamento e histórico exigibles. Parcialidad, fallo o indeterminación no acreditan conservación completa aunque haya confirmación; documentar límite no satisface obligación esencial ausente. No afirmar ausencia absoluta de cambios o rollback cuando hay efectos conocidos o desconocidos. Fallo de comunicación/trazabilidad no borra información válida. Sin versión técnica, almacenamiento o atributo físico impuesto.

DA-047 representa siete decisiones, dos Merge y cuatro comunicaciones finales. Guía de 29 pasos incluye Documentation exacta junto al elemento y 35 conexiones al existir ambos extremos, con nombre y referencia auxiliar; códigos fuera de nombres y Documentation UML. Confirmación en Gestor y revalidación posterior en Sistema. Sin Fork/Join, bucle o espera indefinida. DS reevaluado tras materialización conforme a DS-000 §§5/6.1: orden explícito en DA y sin intercambio adicional confirmado de valor suficiente para otro diagrama. Ausencia de sistema externo no lo excluye; reevaluar al precisar responsabilidades con mensajes significativos. Sin identificador reservado. Futura vista CU pendiente independiente.

Rutas conforme a NOM-001 §10.9 y NOM-004 §10.4: fuente CU en CU-05-actas, DA en 02-gestion-academica y guías por tipo. Índices generales y seguimiento coordinados. Nombres, Documentation, pertenencias y conexiones permanecen. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado; no se modifican por este cierre. Sin pendiente esencial del objetivo delimitado; no se inicia clases, datos o implementación.

Contraste material cerrado mediante imagen DA-047 — Adaptar las condiciones concretas de un Acta.jpg y fav(1).xmi aportados el 2026-10-13: 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Confirmación pertenece a Gestor; revalidación en Sistema después de confirmación y antes de aplicación. Merge 20 reúne adaptación/equivalencia; Merge 26 reúne cuatro impedimentos. No confirmación sigue 24/25; cuatro comunicaciones llegan al Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen y XMI revisados de forma complementaria; sin cambios materiales necesarios en Visual Paradigm.

El cierre incorpora evidencias, estados y seguimiento sin reconstrucción del diagrama.
Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: adaptar condiciones concretas de Acta existente dentro del margen permitido. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo conforme a CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | Gestor responsable bajo autorización específica para adaptación. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | No se confirma otro Actor; Normativa y Configuracion son fuentes. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Fuentes, valoración y conservación no se convierten en Actores o permisos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 distingue identidad de acceso, función Gestor y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa preparación CU-009, condiciones generales CU-019 y configuración CU-023. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | No crea un CU por condición, valor o categoría. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No absorbe cumplimiento, reprogramación, recursos, cierre o definición normativa. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 limita adaptación de contexto ya establecido y sus efectos permitidos. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Gestor solicita concretar o adaptar condiciones del Acta. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Acta/contexto identificables y acceso verificable; autorización y validez se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena fuentes, propuesta, valoración, equivalencia, decisión, revalidación y aplicación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 distingue equivalencia, novedad temporal, condición adicional permitida y no confirmación. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | Impedimento y conservación limitada diferenciados de decisión humana de no confirmar. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 distingue alcance conservado, no confirmación, impedimento y límites. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Cuatro resultados explicables por admisibilidad, decisión y conservación real. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 refiere RN-ACT/NOR/CFG/AUD/SEG desde DOM-002. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-ACT-005 fundamenta adaptación; RF-ACT-002 histórico y RF-NOR-004 límites. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-002 contextual de creación inicial, sin PRC específico de adaptación inventado. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Condiciones generales, concretas, Configuracion, fundamento y aplicación conservan significado. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Auditoria complementa histórico funcional, sin Actor ni sustitución exclusiva. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | Cuatro comunicaciones de alcance al Gestor, sin generación automática de Notificacion. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Selección §26.103 e inicio §26.104 con RF-ACT-005 justifican autonomía. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 identifica aportaciones sin reproducir íntegramente fuentes responsables. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Compartir fuentes y contexto no impone relaciones UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Adaptación y revisiones posteriores no imponen include por orden temporal. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association Gestor fundamentada por solicitud, precisión, decisión y recepción. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, endpoint, almacenamiento, bloqueo o rollback impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes actuales sustentan adaptación; histórico sólo como apoyo de contraste. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Sin Actor, identificador o comportamiento histórico trasladado automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensible con fuentes vigentes sin consultar documentos antiguos. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-047 justificado por confirmación, revalidación y cuatro salidas funcionales. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS reevaluado conforme a DS-000 §§5/6.1 tras materialización. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Sin intercambio temporal adicional confirmado de valor suficiente para otro DS. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Condición variable no se convierte automáticamente en Tipo, clase o participante. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige reutilizar Use Case y Association en futuras vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association coincidente en guía; fuente DA conforme a imagen/XMI. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado con Consolidado y pendiente material de futura vista diferenciado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión guardada antes de primera consolidación 1.0. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Terminología canónica; nombres y Documentation UML independientes de códigos auxiliares. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendiente esencial de la adaptación delimitada; interpretación normativa no se amplía arbitrariamente. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, fundamento, aplicación y responsabilidad histórica preservados para evolución. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.
