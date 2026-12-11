# CU-051 — Cambiar el Centro principal de un Acta

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-051 — Cambiar el Centro principal de un Acta |
| **Identificador** | CU-051 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-13 |
| **Descripción** | Permite al Gestor autorizado cambiar el Centro principal de un Acta existente mediante una propuesta permitida, confirmada y revalidada, conservando un único principal efectivo y el histórico anterior sin alterar automáticamente adscripciones u otras participaciones. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-048 · CU-049 · CU-050 · CU-051 · DA-050 |
| **Dependencias** | RF-ACT-005 · RF-CEN-002/003 · RN-ACT-005/007 · RN-CEN-002/003 · RN-CEN-001/004/006 como fronteras · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §§7.3–7.6 y §§7.2/7.7/7.8 como fronteras |
| **Palabras clave** | Acta, Centro principal, ActaCentro, principal único, Tipo, sustitución, confirmación, histórico |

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

Cambiar el Centro principal de un Acta existente cuando la evolución organizativa esté permitida y sustentada, conservando exactamente un principal efectivo y la interpretación histórica de la situación anterior.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-05-actas |
| Actor principal | Gestor bajo autorización específica para cambio de Centro principal |
| Actores secundarios | Ninguno confirmado |
| Resultados | Principal cambiado o situación equivalente y alcance conservados; límites de conservación; propuesta no confirmada; cambio impedido |

Selección en inventario §26.117 e inicio §26.118. RF-ACT-005/RN-ACT-007 respalda concreción organizativa permitida; RF-CEN-002/003, RN-ACT-005/RN-CEN-002/003 y DOM-003 §§7.3–7.6 delimita participación y principal único. Estas fuentes no describen un procedimiento completo de sustitución: este CU concreta propuesta conjunta, confirmación, revalidación y conservación, sin deducir permiso universal de una cardinalidad o de la posibilidad de modificar Plantilla. Gestor según CU-000 §9.5 bis. No PRC específico u órgano aprobador inventados.

## 2. Alcance y fronteras

Identificar Acta y contexto de acceso; comprobar autorización; recuperar participaciones y principal establecido; precisar Centro propuesto, fundamento y alcance; valorar propuesta conjunta y límites organizativos; comprobar equivalencia completa; presentar transición y efectos conocidos; confirmar por Gestor; revalidar referencia/conjunto y propuesta antes de aplicar; efectuar sustitución sustentada; conservar principalidad y antecedente; verificar alcance exigible y comunicar resultado, límites, no confirmación o impedimento.

**Referencia:** Acta existente e identificable con principal establecido único e interpretable para el contexto efectivo de la actuación. Principal ausente, múltiple o indeterminable impide este cambio afirmativo; no elegir uno por defecto, crear otro primero o reparar automáticamente conjunto desconocido. Centro sustituto existente e identificable. No exigir que ya tenga ActaCentro: la designación principal puede requerir conservar su participación contextual mínima dentro del cambio. No alta de Acta, Centro o Empresa.

**Propuesta conjunta:** precisar principal anterior y propuesto, participaciones afectadas, función principal, fundamento, alcance y contexto temporal pertinentes. Sustitución incluye cese de la principalidad efectiva anterior y designación de la nueva dentro de un único resultado organizativo coherente. No dos operaciones independientes cuyo resultado intermedio se presente como válido con cero o dos principales. Valorar el conjunto completo, no sólo admisibilidad del nuevo Centro. Si falta sustento esencial para un componente, no aplicar sólo la parte aceptable de la propuesta. Otra propuesta requiere otra actuación fuera de este recorrido.

**Participaciones afectadas:** cesar principalidad no borra Centro, ActaCentro o significado histórico. No asignar automáticamente una función alternativa al principal anterior ni eliminar otras funciones legítimas suyas. Si el Centro nuevo ya participa con otra función, no fusionar participaciones por coincidencia de pareja Acta/Centro. DOM-003 §7.5 permite funciones diferenciadas; conservar o reutilizar una participación sólo cuando su significado completo corresponda al alcance propuesto, sin convertir toda colaboración en principalidad. Nueva participación necesaria para designar principal forma parte de este cambio, sin registro general libre o include obligatorio de CU-049. Mantener las funciones independientes salvo efecto sustentado que pertenezca al alcance delimitado de principalidad; cambios genéricos de otras funciones están fuera.

**Principal único e histórico:** RF-CEN-003/RN-CEN-003 identifica principal exclusivamente mediante ActaCentro y clasificación Tipo correspondiente. El conjunto resultante debe tener exactamente un principal efectivo para el contexto vigente considerado. Interpretar el principal anterior como antecedente, sin contarlo como segunda principalidad vigente. Conservar el hecho de que fue principal y su alcance anterior; no reetiquetar silenciosamente pasado con clasificación actual ni crear otra referencia directa Acta–Centro. Esta distinción funcional de vigente y antecedente no define clases, atributos físicos o arquitectura de versionado. Se aplica al contexto organizativo efectivo de esta actuación; no se incorpora programación futura o corrección retroactiva de principalidad como edición libre.

**Condiciones y autorización:** comprobar situación de referencia, autorización específica, fundamento, principal propuesto y restricciones reales del Acta. No permiso universal por ser Gestor. Evolución organizativa sólo cuando permitida por Normativa/reglas aplicables, sin eludir obligaciones superiores mediante sustitución. No inventar documentos, aprobación externa, propiedad jurídica, disponibilidad física o adscripción obligatoria universales. Restricciones de cierre se comprueban según reglas reales, sin reapertura automática o prohibición absoluta de toda evolución. Centro externo o sin Empresa no queda excluido por esa sola condición; no igualdad empresarial universal con Empresa responsable del Acta. Información esencial desconocida no acredita admisibilidad.

**Tipo:** principalidad siempre mediante apartado semántico pertinente de función Centro en Acta y hoja admisible. Apartados generales y hojas seleccionables diferenciados. Hoja de adscripción o de lugar no se utiliza por semejanza de etiqueta. Nuevas hojas compatibles ampliables y seleccionables sin código por hoja; nueva etiqueta no implementa permiso, capacidad normativa o regla de unicidad. No catálogo cerrado o clase asociativa por función. Cambios de Tipo no reinterpretan principalidad histórica.

**Equivalencia:** si la solicitud propone el mismo Centro principal, comprobar participación principal, función, fundamento, alcance y contexto completos ya conservados. Coincidencia de Centro o etiqueta no basta; carencia esencial no se presenta como equivalencia. Situación completa equivalente conserva trazabilidad sin crear otro principal o afirmar sustitución nueva. Solicitud del mismo Centro con cambios distintos de la sustitución no concede edición libre de su participación: si no corresponde a reiteración completa o a cambio principal sustentado, impedirla o delimitarla como objetivo responsable separado. No usar esta vía para rectificar silenciosamente antecedente.

**Confirmación y revalidación:** presentar referencia, propuesta conjunta, diferencias, fundamento y efectos conocidos antes de decisión. Gestor confirma esa propuesta específica o no la confirma. No confirmación conserva respuesta y no ejecuta propuesta; no es fallo ni reversión de cambio ya aplicado. Confirmar no aplica todavía ni elude controles. Después de confirmar y antes de aplicar, revalidar Acta, conjunto/principal de referencia, participaciones afectadas, propuesta, autorización y condiciones actuales. Cambio relevante o indeterminación impide aplicar lo confirmado; no reemplazarlo silenciosamente por otro alcance o sobrescribir cambios intervenidos. Sin bucle, espera futura o aprobador adicional. Control funcional sin imponer bloqueo, transacción, servicio o repositorio técnico.

**Conservación:** aplicar sólo sustitución confirmada y aún admisible, conservar transición de función principal, principal resultante, referencia anterior, fundamento y alcance temporal/funcional pertinentes. RN-AUD-001/002/003 conserva interpretación histórica independiente de Auditoria y de posteriores cambios de Tipo, Centro, Empresa, Configuracion o Plantilla. Fechas pertinentes mantienen naturaleza y precisión conocidas, sin timestamp universal o fecha ficticia. Propuesta, confirmación, aplicación y conservación diferenciadas. Comprobar conjunto principal resultante conocido, fundamento e histórico/trazabilidad exigibles; fallo, parcialidad o indeterminación no acredita cambio completo. Comunicar límites no satisface obligación esencial ni valida cero o dos principales. Ante fallo no asumir ausencia absoluta de cambios, rollback o reparación automática; informar alcance conocido sin borrar información válida.

**Independencia y efectos:** cambio no modifica automáticamente adscripción Centro–Empresa, Empresa responsable del Acta, otras funciones/participaciones, condiciones académicas, planificación, recursos, docencia/práctica/examen o Resultados anteriores. Identificar efectos conocidos que exijan otra actuación sin afirmar que se ha ejecutado. Centro principal no acredita que toda actividad se realice físicamente allí ni habilita un lugar para cualquier uso. Plantilla aporta previsión inicial; modificarla no sustituye principal de Actas creadas.

**Fronteras:** CU-009 determina principal durante creación/preparación inicial; CU-049 registra función contextual preservando principal y excluye su sustitución; CU-050 mantiene adscripción; CU-048 adapta condiciones concretas sin materializar por sí sola cambio de principal. Compartir contexto no impone include/extend. No alta/mantenimiento general de Acta/Centro, reparación global de principalidad, retirada sin sustituto, edición libre o finalización de todas las participaciones, adscripción, configuración completa, Normativa/Titulo, lugares/BuqueBase, recursos, actividades académicas, situación, cierre/reapertura, permisos o economía/comunicaciones automáticas.

## 3. Disparador y precondiciones

Gestor necesita cambiar el Centro de referencia principal de un Acta existente por un motivo organizativo sustentado.

Acta y Centro propuesto existentes e identificables y contexto de acceso verificable. Autorización, suficiencia, principal de referencia único, admisibilidad de propuesta y continuidad se comprueban en recorrido; no se presuponen por identificar Acta/Centro. No exigir participación previa del Centro propuesto o adscripción empresarial universal.

## 4. Flujo principal

1. Gestor solicita cambio; Sistema identifica Acta y comprueba autorización específica.
2. Sistema recupera conjunto de participaciones y principal establecido; comprueba suficiencia y referencia única interpretable.
3. Gestor precisa Centro propuesto, transición, fundamento y alcance; Sistema valora propuesta conjunta y restricciones.
4. Sistema comprueba admisibilidad y situación completa equivalente. Ante reiteración conserva trazabilidad sin nuevo principal o cambio ficticio.
5. Ante cambio admisible, Sistema presenta referencia, propuesta conjunta y efectos; Gestor confirma o no confirma.
6. Si confirma, Sistema revalida conjunto, referencia, propuesta, autorización y condiciones antes de aplicar; pérdida de sustento impide esa aplicación.
7. Sistema efectúa sustitución conjunta sustentada, conserva principalidad resultante y antecedente/histórico sin borrar otras funciones.
8. Sistema reúne situación cambiada o equivalente, comprueba conservación y principal único conocido y comunica alcance o límites. No confirmación e impedimento tienen comunicaciones propias.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización o contexto esencial insuficiente | Impedir cambio afirmativo; conservar motivo y comunicar límites permitidos |
| Principal anterior ausente, múltiple o indeterminable | No elegir uno ni crear otro por defecto; este CU no repara conjunto |
| Centro propuesto aún sin participación | Valorar y conservar participación principal necesaria dentro de sustitución sustentada |
| Centro propuesto con otra función | No fusión por pareja ni conversión automática de toda participación en principal |
| Principal anterior conserva otras funciones | Cese de principalidad no elimina automáticamente esas funciones |
| Mismo principal y situación completa equivalente | Conservar trazabilidad sin otro principal ni sustitución ficticia |
| Mismo Centro con otra edición no sustentada por este objetivo | No edición libre o rectificación histórica encubierta |
| Propuesta parcial, inadmisible o sin sustituto | No aplicar componente aceptable aislado ni dejar cero/dos principales como resultado válido |
| Centro externo o sin Empresa | No excluir por esa sola condición; valorar reglas reales |
| Gestor no confirma | No ejecutar esa propuesta; conservar respuesta y comunicar no confirmación |
| Referencia/conjunto o autorización dejan de sustentar lo confirmado | Impedir aplicación de esa propuesta sin sobrescritura silenciosa |
| Conservación parcial, fallida o indeterminada | Informar alcance conocido y límites sin validar principalidad o rollback ficticios |

## 6. Postcondiciones e histórico

Cuando conservación exigible esté acreditada, Acta dispone de un único principal efectivo en el contexto considerado, con cambio sustentado o situación equivalente y alcance conservados. Principalidad anterior permanece históricamente interpretable y no se cuenta como segundo principal vigente. Otras funciones y adscripciones no se modifican automáticamente.

No confirmación conserva respuesta sin ejecutar propuesta. Impedimento previo conserva motivo permitido y no ejecuta cambio solicitado. Límite de conservación informa lo conocido sin declarar sustitución completa, principalidad válida no comprobada, ausencia absoluta de efectos o reversión automática. No acredita uso físico, habilitación de lugar, cambio de Empresa responsable o nuevas actuaciones académicas.

## 7. Fuentes y representación UML

Fuentes: RF-ACT-005/RN-ACT-007 para evolución organizativa permitida; RF-CEN-002/003, RN-ACT-005/RN-CEN-002/003 y DOM-003 §§7.3–7.6 para participación y principal único. RN-CEN-001/004/006 y DOM-003 §§7.2/7.7/7.8 delimita adscripción, previsión de Plantilla y lugar físico. RN-SEG-001 autorización y RN-AUD-001/002/003 histórico. CU-000 §9.5 bis para Gestor canónico. Estados de fuentes RF/RN/DOM se conservan; no se consolidan por crear este caso.

Actor principal **Gestor**, Use Case **Cambiar el Centro principal de un Acta** y Association sin nombre. Identificador documental fuera de nombre y Documentation funcional. Sin actores secundarios, include, extend o generalización confirmados; no Actor Acta, Centro o Empresa por ser sujetos.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado cambiar el Centro principal de un Acta existente mediante una propuesta permitida, confirmada y revalidada, conservando un único principal efectivo y el histórico anterior sin alterar automáticamente adscripciones u otras participaciones.

**Documentation exacta de la Association Gestor → Cambiar el Centro principal de un Acta:**

> Gestor solicita y precisa el cambio de Centro principal de un Acta, confirma o no confirma la propuesta concreta bajo autorización específica y recibe el alcance conservado o sus límites, sin permiso universal o modificación automática de otras participaciones.

DA-050 aporta control del conjunto, propuesta conjunta, confirmación, revalidación, conservación e histórico. Dos particiones Gestor/Sistema. DS evaluado según DS-000 §§5/6.1: transición conjunta y orden confirmar–revalidar–aplicar son relevantes y explícitos en DA; no se ha definido colaboración temporal adicional de valor suficiente para otro diagrama ahora. No excluir DS por ausencia de sistema externo; reevaluar al precisar responsabilidades con mensajes significativos o interacción directa. Sin identificador reservado. UCD diferido a futura vista temática útil; no clases o diseño técnico nuevos.

Fuente CU en CU-05-actas, DA en 02-gestion-academica y guías por tipo. Rutas completas y seguimiento en preparación de guías e inventario §26.118. No carpetas nuevas o cambio de organización UML por ubicación documental.

## 8. Aceptación y estado

**Primera consolidación 2026-10-13:** CU-051, DA-050 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierta gestión completa de Acta/Centro, reparación global de principalidad o edición libre de todas las participaciones.

Contraste material cerrado 2026-10-13 mediante imagen DA-050 — Cambiar el Centro principal de un Acta.jpg y fav(6).xmi: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación/decisión (13/14) realmente contenidas en Gestor; presentación (12), revalidación (15/16) y sustitución (17) en Sistema. Merge 20 recibe 11/19; Merge 26 impedimentos de 4/6/9/16. No confirmación sigue 24/25; cuatro comunicaciones de 22/23/25/28 llegan al Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces, rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental y material diferenciadas.

RF-ACT-005/RN-ACT-007 respalda concreción organizativa permitida, sin eludir obligaciones superiores. RF-CEN-002/003, RN-ACT-005/RN-CEN-002/003 y DOM-003 §§7.3–7.6 sustenta participación contextual y principal único mediante ActaCentro/Tipo, sin referencia adicional Acta–Centro. Las fuentes no detallan un procedimiento completo de sustitución: propuesta conjunta, confirmación, revalidación y conservación constituyen concreción de CU-051, no permiso universal deducido de cardinalidad o modificación de Plantilla.

Acta existente y referencia con principal establecido único e interpretable; Centro sustituto existente. Principal ausente, múltiple o indeterminable impide este cambio afirmativo sin elección arbitraria, creación de otro primero o reparación automática. Propuesta conjunta precisa principal anterior/propuesto, participaciones afectadas, transición, fundamento y alcance. Cese anterior y nueva designación forman un resultado coherente con un principal efectivo; no aplicar parte aceptable aislada de propuesta insuficiente ni presentar cero/dos principales como resultado válido.

Antecedente conserva significado de principal anterior sin contarlo como segundo principal vigente o reetiquetar pasado. Distinción funcional de contexto efectivo y antecedente no impone clases, atributos o técnica de versionado. No programación futura o rectificación retroactiva como edición libre. Nueva designación puede conservar participación contextual mínima aunque Centro no participe previamente, sin include obligatorio de CU-049. Si ya tiene otra función, no fusionar por pareja Acta/Centro ni convertirla automáticamente en principal. Cese de principalidad no elimina otras funciones del Centro anterior ni asigna otra por defecto. DOM-003 §7.5 conserva funciones diferenciadas; autorización de cambio principal no concede edición general de participaciones.

Gestor canónico según CU-000 §9.5 bis bajo autorización específica RN-SEG-001; Acta, Centro y Empresa sujetos/contexto. No Actor nuevo, PRC específico o aprobador adicional inventados. Restricciones reales se comprueban sin reapertura automática o prohibición absoluta de toda evolución posterior. Centro externo o sin Empresa no se excluye por esa sola condición; no igualdad empresarial universal, propiedad jurídica, disponibilidad física o documento obligatorio inventados. Información esencial desconocida no acredita admisibilidad.

Principalidad siempre clasificada mediante apartado semántico de función Centro en Acta y hoja admisible de Tipo, separados de adscripción o lugar. Apartados generales/hojas seleccionables diferenciados y compatibles futuras ampliables sin código por hoja; etiqueta nueva no implementa regla, permiso o capacidad normativa. No clase asociativa por función. Tipo posterior no reinterpreta principalidad histórica.

Equivalencia completa considera Acta/principal, participación, función, fundamento, alcance y contexto; identidad o etiqueta sola no basta. Reiteración completa conserva trazabilidad sin otro principal o sustitución ficticia. Otra edición del mismo Centro no se incorpora como rectificación encubierta o mantenimiento libre. Propuesta concreta presentada se confirma por Gestor; no confirmación sigue recorrido propio y no ejecuta esa propuesta. Confirmar no aplica todavía ni elude autorización. Después de confirmar, Sistema revalida Acta, conjunto/principal de referencia, participaciones, propuesta, autorización y condiciones antes de sustituir. Cambio relevante o indeterminación impide aplicación de lo confirmado sin sobrescritura silenciosa. Sin bucle, espera futura, transacción o bloqueo técnico impuestos.

RN-AUD-001/002/003 conserva transición, principal resultante, antecedente, fundamento y alcance independientes de Auditoria y de cambios de Tipo, Centro, Empresa, Configuracion o Plantilla. Fechas pertinentes mantienen naturaleza/precisión conocidas sin fecha ficticia o timestamp universal. Propuesta, confirmación, aplicación y conservación diferenciadas. Comprobar principal resultante único conocido y conservación exigible; parcialidad, fallo o indeterminación no acredita cambio completo. Comunicar límite no satisface obligación esencial ni valida principalidad indeterminada. No ausencia absoluta de cambios, rollback o reparación automática presumidos ante fallo; conservar información válida conocida.

Cambio no modifica automáticamente adscripción, Empresa responsable del Acta, otras funciones/participaciones, condiciones, planificación, recursos o hechos académicos anteriores. Identificar efectos conocidos sin afirmar ejecución de otras actuaciones. Principal no acredita uso físico o habilitación universal de lugar; Plantilla sólo aporta previsión inicial y cambios posteriores no sustituyen principal de Actas creadas. CU-009 determinación inicial, CU-049 participación genérica, CU-050 adscripción y CU-048 condiciones conservan fronteras; no include/extend por compartir contexto. Gestión general, reparación global, retirada sin sustituto, edición de todas las funciones, lugares, actividades, cierre/reapertura o economía/comunicaciones automáticas fuera de alcance.

DA-050 justificado por referencia/conjunto, propuesta conjunta, equivalencia, confirmación y revalidación, sustitución e histórico y resultados distintos. Guía con 29 pasos, Documentation junto a elemento y 35 conexiones al existir ambos extremos, por nombre/referencia auxiliar; códigos fuera de nombres/descripciones UML. Gestor contiene Inicio, solicitud, precisión y confirmación/decisión; Sistema las otras responsabilidades. Sin Fork/Join, bucle o espera. Criterio DA 25 conforme por no confirmación voluntaria diferenciada de fallo/impedimento, sin cancelación de sustitución aplicada.

DS reevaluado tras materialización conforme a DS-000 §§5/6.1: transición conjunta y orden confirmar–revalidar–sustituir significativos y explícitos en DA, sin colaboración temporal adicional suficientemente definida para otro diagrama ahora. Ausencia de sistema externo no lo excluye; reevaluar ante responsabilidades con mensajes relevantes o interacción directa. Sin identificador reservado. Guía CU revisada documentalmente con Actor/Use Case/Association coincidentes, sin acreditar materialización en futura vista temática.

Rutas verificadas: CU en CU-05-actas, DA en 02-gestion-academica y guías por tipo. Índices coordinados, 50 DA en ocho grupos y 19 en gestión académica; no carpeta nueva, renumeración o cambio de paquetes UML. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. No se modifica esos estados ni se inicia clases, datos o implementación. Sin pendiente esencial del cambio delimitado.

Contraste material cerrado 2026-10-13 mediante imagen DA-050 — Cambiar el Centro principal de un Acta.jpg y fav(6).xmi: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación/decisión (13/14) realmente contenidas en Gestor; presentación (12), revalidación (15/16) y sustitución (17) en Sistema. Merge 20 recibe 11/19; Merge 26 impedimentos de 4/6/9/16. No confirmación sigue 24/25; cuatro comunicaciones de 22/23/25/28 llegan al Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

Este cierre sustituye los estados y pendientes anteriores de esta unidad; se conservan registros materiales como antecedentes. Nombres, Documentation, particiones y conexiones permanecen; actualización documental sin reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: cambiar Centro principal de Acta existente preservando principal único e histórico. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 identifica Gestor autorizado específicamente para sustituir principal. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin participación externa directa confirmada de Centro, Acta o Empresa. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Recuperación, valoración, revalidación y conservación pertenecen a Sistema, no nuevos Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 diferencia sujetos Centro/Acta, contexto de acceso y autorización RN-SEG-001. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 distingue CU-009 preparación, CU-049 participación, CU-050 adscripción y CU-048 condiciones. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Transición de principalidad forma un objetivo conjunto, sin CU por Centro, paso o hoja. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2 excluye mantenimiento general, reparación global y edición libre de otras funciones. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Referencia establecida, principal único, transición conjunta y fronteras temporal/funcional expresas. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Gestor solicita cambio de Centro de referencia por motivo organizativo sustentado. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 separa Acta/Centro identificables de controles de autorización, referencia y admisibilidad. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena referencia, propuesta conjunta, equivalencia, confirmación, revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 contempla Centro nuevo en participación, otras funciones y equivalencia completa. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 diferencia referencia inválida, propuesta inadmisible, no confirmación y conservación limitada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 distingue principal cambiado/equivalente, límites, no confirmación e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Los cuatro resultados se derivan de admisibilidad, confirmación y conservación efectiva. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 refiere RN-ACT-005/007, RN-CEN-002/003, RN-SEG-001 y RN-AUD-001/002/003. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-ACT-005 fundamenta evolución permitida; RF-CEN-002/003 participación y restricción de principal. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | Sin PRC específico inventado o procedimiento completo atribuido literalmente a RF-CEN-003. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | DOM-003 §§7.3–7.6 conserva ActaCentro contextual y principal único, sin referencia directa adicional. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Antecedente e histórico independientes de Auditoria; sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 informa principalidad, alcance y motivos permitidos sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Selección §26.117 e inicio §26.118 trazan respaldo y exclusión de sustitución en CU-049. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 identifica aportación de fuentes sin reproducir íntegramente RF/RN/DOM. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Participación de dominio distinta de Association Actor–Use Case; sin UML por compartir contexto. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Orden de cambio o futura actuación no impone relaciones UML entre casos. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association Gestor justificada por solicitud, precisión, confirmación y recepción del resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin clase técnica, atributos físicos, transacción, bloqueo o endpoint impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes sostienen objetivo; histórico sólo como posible apoyo de contraste. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No traslada automáticamente identificadores, Actores o comportamientos antiguos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión completa mediante fuentes vigentes sin recurrir a documentación histórica. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-050 justificado por referencia/conjunto, propuesta conjunta, confirmación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS reevaluado conforme a DS-000 §§5/6.1 después de contraste material. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Transición y orden explícitos en DA; sin colaboración temporal adicional suficiente para nuevo DS. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Conceptos Acta/Centro/Empresa no se convierten automáticamente en nuevos elementos UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige crear o reutilizar mismo Use Case y Association en futuras vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association coincidente en guía; DA material coincide con fuente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de un CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU actualizado a Consolidado con materialización futura pendiente diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión guardada antes de primera consolidación 1.0, según ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Terminología canónica y referencias auxiliares fuera de nombres/Documentation UML. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendiente esencial del cambio delimitado; reparación, programación futura y rectificación fuera de alcance. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Acta, funciones afectadas, fundamento e histórico conservan identidad y responsabilidad documental. |
