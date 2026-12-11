# CU-083 — Modificar un Enlace de localización

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-083 — Modificar un Enlace de localización |
| **Identificador** | CU-083 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-22 |
| **Última revisión** | 2026-10-22 |
| **Descripción** | Permite al Gestor autorizado modificar la localización y clasificación funcional admisible de un Enlace existente, previa confirmación y revalidación, conservando identidad del Enlace, elemento asociado, recurso referido y significado de usos históricos, con comunicación del resultado y sus límites reales. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-057 · CU-055 · CU-056 · CU-013 · CU-083 · DA-082 |
| **Dependencias** | RF-DOC-009/013 · RN-DOC-010/011/014/016/017 · RN-SEG-001 · RN-AUD-001/002/003 · RN-CFG-009 |
| **Palabras clave** | Enlace, localización, recurso, elemento asociado, Gestor, correspondencia, histórico |

---

## Índice

- [1. Propósito](#1-propósito)
- [2. Identificación funcional](#2-identificación-funcional)
- [3. Alcance](#3-alcance)
- [4. Actores](#4-actores)
- [5. Disparador](#5-disparador)
- [6. Precondiciones](#6-precondiciones)
- [7. Flujo principal](#7-flujo-principal)
- [8. Flujos alternativos](#8-flujos-alternativos)
- [9. Excepciones](#9-excepciones)
- [10. Postcondiciones](#10-postcondiciones)
- [11. Reglas de negocio relacionadas](#11-reglas-de-negocio-relacionadas)
- [12. Requisitos funcionales relacionados](#12-requisitos-funcionales-relacionados)
- [13. Procesos relacionados](#13-procesos-relacionados)
- [14. Auditoría y trazabilidad](#14-auditoría-y-trazabilidad)
- [15. Comunicaciones y resultados](#15-comunicaciones-y-resultados)
- [16. Conceptos del dominio relacionados](#16-conceptos-del-dominio-relacionados)
- [17. Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
- [18. Representación UML canónica](#18-representación-uml-canónica)
- [19. Criterios de aceptación](#19-criterios-de-aceptación)
- [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)
- [21. Revisión formal y global](#21-revisión-formal-y-global)

---

## 1. Propósito

Actualizar una referencia de localización existente cuando cambia la ubicación del mismo recurso, manteniendo la identidad del Enlace y sus usos interpretables. No se divide por fichero, carpeta, web, protocolo o elemento asociado sin objetivo distinto.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-16-gestion-documental |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Prioridad | P1/P2, inventario §16.18 |
| Requisito nuclear | RF-DOC-013 |
| Capacidad transversal | RF-DOC-009 |
| Proceso específico | Sin PRC propio confirmado |
| Resultado | Modificación conservada, equivalencia sin cambio, no confirmación, impedimento previo o conservación limitada |

Selección y fuentes en §26.316; inicio en §26.317.

## 3. Alcance

Una instancia existente de Enlace con exactamente un elemento asociado y un Tipo funcional principal compatible. Puede cambiar la localización y, si corresponde, su clasificación funcional para la misma identidad. Las ramas, agrupadores, hojas y otras opciones expresamente seleccionables se interpretan según función, contrato y Configuracion; disponibilidad no equivale a admisibilidad universal. No catálogo cerrado o profundidad impuesta.

La nueva referencia debe corresponder al mismo recurso según modalidad y finalidad. Una ruta diferente puede localizarlo; idéntica URL, etiqueta o nombre no acredita su identidad o equivalencia. Una sustitución del recurso o correspondencia esencial ambigua no se resuelve sobrescribiendo este Enlace. No se exige identidad documental o clave universal a cada página o carpeta.

Fuera: crear recurso/elemento asociado, registrar otro Enlace, reasignar, fusionar, retirar/reactivar, sustituir identidad del recurso, mover/copiar/descargar bytes, emitir o modificar Documento, gestionar evidencias o conclusiones, conceder acceso, acreditar disponibilidad/validez/aceptación/cumplimiento. No comprobación remota, URL o protocolo universal. No Fecha propia, VersionEnlace, copia completa o versionado físico impuestos.

## 4. Actores

Gestor canónico de gestión ordinaria según CU-000 §9.5 bis, bajo autorización efectiva de actuación, Enlace y elemento asociado. Su condición no concede permiso universal ni acceso al recurso externo. No se exige Administrador del Sistema ni se propaga por analogía el Actor Usuario de modificación de contactos.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

Elemento asociado, Enlace, recurso y proveedor no son actores por existir; no se inventa participación externa para verificar o mover recursos.

## 5. Disparador

El Gestor solicita actualizar la localización de un Enlace existente desde su contexto de uso o mantenimiento. La entrada desde otro documento no concede facultades adicionales ni convierte esta actuación en mantenimiento completo de ese documento.

## 6. Precondiciones

1. Contexto e identidad de acceso identificables.
2. Enlace existente y único elemento asociado recuperables.
3. Reglas de función, modalidad y conservación histórica determinables para ese contexto.

Autorización, suficiencia, correspondencia del recurso y admisibilidad se comprueban en el flujo y se revalidan; no se presume accesibilidad o validez por estas condiciones.

## 7. Flujo principal

1. El Gestor identifica el Enlace y solicita modificar su localización.
2. El Sistema determina contexto y autorización de actuación, referencia y elemento asociado.
3. Recupera localización anterior, función, clasificación, elemento asociado, recurso referido y usos históricos pertinentes; comprueba interpretación suficiente.
4. El Gestor precisa nueva localización y clasificación funcional cuando proceda.
5. El Sistema valora conjuntamente suficiencia, correspondencia con el mismo recurso, función, Tipo y preservación histórica.
6. Comprueba equivalencia íntegra del resultado pretendido con lo ya conservado.
7. Si requiere cambio, presenta referencia anterior, propuesta y efectos pertinentes para confirmación.
8. El Gestor confirma la propuesta presentada.
9. El Sistema revalida autorización, Enlace, elemento asociado, correspondencia y vigencia de la propuesta confirmada.
10. Conserva localización resultante, clasificación cuando proceda, cambio y fundamento histórico/trazabilidad exigibles.
11. Comprueba alcance real de la conservación exigible.
12. Comunica modificación conservada y efectos pertinentes sin acreditar acceso, validez o utilización probatoria.

## 8. Flujos alternativos

**A1 — Equivalencia (paso 6):** resultado íntegramente equivalente para el mismo Enlace, elemento asociado, recurso, función, localización y condiciones pertinentes. Revalidar autorización y vigencia antes de reconocerlo sin nuevo cambio ficticio. Si no puede sostenerse, impedir sin aplicar la propuesta.

**A2 — No confirmación (paso 8):** comunicar propuesta no aplicada; no equiparar a retirada, fallo posterior o reversión.

**A3 — Nueva propuesta:** corrección posterior como nueva solicitud en su contexto; no bucle automático.

**A4 — Modalidades:** fichero, carpeta, web u otro recurso admitido siguen el mismo objetivo con suficiencia contextual. Inaccesibilidad conocida puede ser compatible con conservar una referencia si el contrato lo permite; si falta una comprobación esencial no se afirma admisibilidad completa.

## 9. Excepciones

**E1:** autorización insuficiente: impedir sin mostrar referencias protegidas.

**E2:** Enlace, elemento asociado o contexto no interpretables: no seleccionar otra instancia o reparar referencias silenciosamente.

**E3:** propuesta insuficiente/incompatible, correspondencia esencial ambigua, recurso distinto o Tipo/histórico inadmisibles: impedir mantenimiento de esta identidad; otra actuación requiere su objetivo responsable.

**E4:** cambio de autorización, contexto o correspondencia antes de aplicar/reconocer equivalencia: no sostener el resultado anterior ni aplicar una propuesta distinta con la confirmación previa.

**E5:** conservación parcial/fallida/indeterminada: delimitar y comunicar alcance real, sin éxito íntegro, ausencia absoluta de efectos, reintento automático o rollback supuestos. Un impedimento previo no aplica la propuesta; un límite tras intentar conservar no garantiza ausencia de cambios.

## 10. Postcondiciones

**Modificación conservada:** resultado y obligaciones exigibles comprobados; misma identidad, elemento asociado y recurso; usos anteriores interpretables.

**Equivalencia:** resultado vigente reconocido sin nueva modificación.

**No confirmación/impedimento previo:** propuesta no aplicada por esta actuación.

**Conservación limitada:** parte conocida y límites comunicados; no se asegura reversión o ausencia de cambios. Ningún desenlace acredita automáticamente accesibilidad, validez, aceptación o cumplimiento.

## 11. Reglas de negocio relacionadas

RN-DOC-016/017: localización, pertenencia, función e identidad del mantenimiento; RN-DOC-010/011/014: identidad documental, decisiones funcionales y evidencia utilizada; RN-SEG-001: autorización; RN-AUD-001/002/003: histórico/trazabilidad; RN-CFG-009: selección contextual mediante Tipo.

## 12. Requisitos funcionales relacionados

RF-DOC-013 sustenta modificación. RF-DOC-009 conserva capacidad transversal de localización; RF-DOC-007/008/012 delimitan identidad de Documento, contextos y conservación histórica de acreditaciones. No se atribuye a RF-DOC-009 un procedimiento detallado previo.

## 13. Procesos relacionados

Sin PRC específico confirmado. Una necesidad de mantenimiento surgida desde otro proceso conserva su contexto y autorización sin absorber la totalidad de ese proceso o ejecutar sus decisiones.

## 14. Auditoría y trazabilidad

Conservar cambio, desenlace y fundamento exigibles; histórico funcional independiente de Auditoria. No registro por cada paso, copia íntegra del recurso o versión física obligatoria. Cambio de localización no reescribe evidencia originalmente utilizada, Documento, AcreditacionEvidencia, Acreditacion, Reconocimiento, CumplimientoRequisito o Resultados. La consulta de Auditoria permanece exclusiva del Administrador del Sistema.

## 15. Comunicaciones y resultados

Respuesta al Gestor diferencia cinco desenlaces y límites pertinentes sin exponer información fuera de autorización. No afirma recepción por emitir respuesta; fallo de comunicación no revierte lo válidamente conservado. No notificaciones, descarga, movimiento o reparación automáticos. Otras referencias y usos posteriores siguen sus propias reglas; no actualización masiva implícita.

## 16. Conceptos del dominio relacionados

Enlace, elemento asociado, recurso referido, Tipo, Configuracion, Documento e histórico funcional. D14 conserva cero o múltiples Enlaces por elemento asociado y uno por Enlace. Sin Enlazable, VersionEnlace, TipoEnlace o nueva clase intermediaria.

## 17. Relaciones con otros casos de uso

CU-057 registra, sin editar Enlace anterior; CU-083 modifica la misma referencia. CU-055 registra Documento, CU-056 lo relaciona con contexto y CU-013 valora evidencia; compartir referencia no impone include/extend ni repetir esos objetivos. Sin relaciones UML o dependencias obligatorias nuevas.

## 18. Representación UML canónica

**Use Case — Name:** Modificar un Enlace de localización

**Documentation exacta:**

> Permite al Gestor autorizado modificar la localización y clasificación funcional admisible de un Enlace existente, previa confirmación y revalidación, conservando identidad del Enlace, elemento asociado, recurso referido y significado de usos históricos, con comunicación del resultado y sus límites reales.

**Actor:** Gestor canónico de §4.

**Association:** Gestor — Modificar un Enlace de localización, sin nombre visible.

**Documentation exacta:**

> El Gestor identifica el Enlace y su contexto, propone la actualización de localización del mismo recurso, confirma o descarta la propuesta y recibe el resultado permitido o los impedimentos y límites conocidos.

[DA-082](../../07-diseno/DA-diagramas-actividad/09-gestion-documental/DA-082-Modificar-un-Enlace-de-localizacion.md) justificado por autorización, interpretación, correspondencia/admisibilidad, equivalencia, confirmación, revalidación y conservación. DS evaluado según DS-000 §§5/6.1: no se confirma colaboración temporal adicional que aporte suficiente valor; no se inventa servicio o proveedor remoto. Sin nuevo DS reservado; reevaluar ante interacción justificada.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-083-Implementacion-Visual-Paradigm.md`). Futura vista temática útil; sin UCD individual exigido.

## 19. Criterios de aceptación

1. Gestor canónico y autorización efectiva por actuación, Enlace y elemento asociado.
2. Identidad, pertenencia y recurso conservados; no identidad por semejanza de URL/nombre.
3. Suficiencia, correspondencia y Tipo contextual conjuntamente admisibles.
4. Propuesta presentada y confirmada antes de aplicar.
5. Equivalencia íntegra revalidada sin nuevo cambio ficticio.
6. Revalidación previa a cambio impide usar propuesta o confirmación desactualizadas.
7. Histórico interpretable independiente de Auditoria; sin reescritura de evidencia o conclusiones.
8. No confirmación/impedimento previo distintos de conservación limitada posterior.
9. Sin descarga, movimiento, acceso, validez o acreditación automáticos; sin rollback supuesto.
10. Fuentes, guía y conexiones coordinadas; contraste material cerrado §26.318 y revisión formal/global completada §26.319.

## 20. Cuestiones abiertas y estado funcional

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.320 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.318. Sin pendientes esenciales conocidos; fase diferenciada que debe guardarse antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste:**

**0.1 — En elaboración.** Comprobación documental inicial realizada. Construcción/contraste visual y XMI del DA cerrados (§26.318); revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18 pendientes. Primera consolidación requiere fase En revisión guardada. Futura vista temática CU y su contraste independientes; modelo DA construido y contrastado; no se declara materialización de los elementos CU.

**Contraste material cerrado 2026-10-22 (§26.318).** Abiertos e inspeccionados visualmente **DA-082 — Modificar un Enlace de localización.jpg** y estructuralmente **fav(6).xmi** frente a fuente y guía, pese al aviso inicial de ruta inexistente. Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Nombres, tipos y marcadores de decisión/convergencia, pertenencias, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos conformes. Documentation de Fin comprobada en XMI sin exigir visibilidad en imagen.

Imagen legible: Gestor/Sistema, decisiones con ramas sí/no, equivalencia separada de modificación, no confirmación distinta de impedimentos previos y límites de conservación. N24 reúne cinco impedimentos alternativos; cinco comunicaciones terminales llegan al mismo Fin. Cada Action tiene una entrada y una salida; cruces con puentes diferenciados de conexiones, sin bucles o sincronización impuestos. N10 → N20 conserva Guard sí; N17 y N19 llegan directamente a Fin. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Se mantiene Gestor autorizado; correspondencia del mismo recurso, identidad del Enlace y elemento asociado preservados. El mantenimiento de localización no implica sustitución del recurso, movimiento de bytes o reescritura de usos históricos. Sin cambios funcionales nuevos o DS adicional.

CU-083, DA-082 y guía DA mantienen **0.1 — En elaboración**. Pendientes revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión guardada antes de primera consolidación. Guía CU mantiene futura materialización/contraste en vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: objetivo y Actor Gestor canónico bajo autorización efectiva; identidad de acceso, función y permiso distintos, sin proveedor o recurso como actores. |
| 7–10 | Conforme | CU §§2–3/17: misma referencia y recurso; actualización de ubicación distinta de registro CU-057, Documento CU-055, relación CU-056 y acreditación CU-013. |
| 11–17 | Conforme | CU §§5–10: condiciones previas, correspondencia, equivalencia, confirmación y revalidación, alternativas/excepciones y cinco desenlaces con postcondiciones coherentes. |
| 18–21 | Conforme | RN-DOC-017, RF-DOC-013, RN-DOC-010/011/014/016 y DOM-003 D14 sustentan identidad, localización, pertenencia y recurso; sin PRC inventado. |
| 22–25 | Conforme | CU §§11–16: histórico independiente de Auditoria; respuesta y límites explícitos; sin reinterpretar evidencia, decisiones o Resultados ni duplicar fuentes. |
| 26 | Conforme | CU §17 diferencia relaciones funcionales de relaciones UML; compartir referencia no implica include/extend. |
| 27–28 | No aplicable | Sin include/extend confirmados; no se añaden por compartir datos u orden de actuación. |
| 29–34 | Conforme | Sin conexiones ornamentales, tecnología prematura o incorporación automática de históricos; la fuente activa es autocontenida. |
| 35–39 | Conforme | CU §18 evalúa futura vista temática, DA justificado y contrastado y DS sin colaboración temporal adicional suficiente; sin proveedor remoto inventado. |
| 40–42 | Conforme en alcance documental | Gestor, Use Case y Association con Documentation concordantes en guía; reutilización y contraste material de futura vista CU pendientes expresos, no acreditados por XMI DA. |
| 43 | No aplicable | Primera consolidación de un CU nuevo, sin revisión de un CU ya consolidado. |
| 44–48 | Conforme | Estado e índices coordinados, terminología e identidad estables; sin cuestión esencial abierta que impida comprender alcance y evolución. |

**Balance:** 48 criterios, 45 conformes y tres no aplicables (27/28/43).

**Fuentes contrastadas:** RF-DOC-013 y RF-DOC-009; RN-DOC-010/011/014/016/017, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009; DOM-003 cierre D14. Fronteras CU-057/CU-055/CU-056/CU-013 y selección §26.316 conservadas. CU-000 §§9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin cambio del registro o consolidación global implícita de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: Gestor autorizado o impedido, contexto no interpretable, localización nueva del mismo recurso, referencia a recurso distinto o ambiguo, Tipo inadmisible, equivalencia vigente/perdida, propuesta confirmada/no confirmada, revalidación insuficiente y conservación completa/parcial/fallida/indeterminada. Sin contradicción esencial conocida; no se declara revisión universal de rutas históricas o enlaces externos ajenos al alcance.

**Revisión formal y global 2026-10-22 (§26.319):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.318; no se requieren cambios de nombres, Documentation, guardas o conexiones.

CU-083, DA-082 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-22 (§26.320):** CU-083, DA-082 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.319), contraste material cerrado (§26.318) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados, sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Gestor** con autorización efectiva de actuación, Enlace y elemento asociado. Actualización de localización del mismo recurso, con identidad y pertenencia conservadas; correspondencia, propuesta, equivalencia sin cambio, confirmación, revalidación y conservación limitada diferenciadas. Se mantienen 27 nodos, dos particiones, 34 flujos y 16 guardas. Sin cambios de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado.

Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o nuevo DS reservado. CU-057 conserva el registro; la actualización no ejecuta CU-055/CU-056/CU-013, sustituye el recurso o reescribe evidencias y decisiones anteriores. La consulta de Auditoria sigue exclusiva del Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces y rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RF-DOC-013/009, RN-DOC-010/011/014/016/017, DOM-003 D14 y fronteras de CU-057/CU-055/CU-056/CU-013 permanecen compatibles. Correspondencia del mismo recurso, confirmación y revalidación previas al cambio; histórico funcional independiente de Auditoria y alcance de conservación real, sin rollback o repetición automáticos. Sin contradicción esencial conocida; cabeceras, índices, fuentes y guías coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.
