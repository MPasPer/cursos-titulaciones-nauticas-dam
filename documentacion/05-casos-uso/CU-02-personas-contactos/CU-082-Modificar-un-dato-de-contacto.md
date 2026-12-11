# CU-082 — Modificar un dato de contacto

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-082 — Modificar un dato de contacto |
| **Identificador** | CU-082 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-21 |
| **Última revisión** | 2026-10-22 |
| **Descripción** | Permite al Usuario autorizado modificar una Direccion, un Email o un Telefono existente, previa comprobación y confirmación de la propuesta, conservando identidad, mecanismo, elemento asociado y significado de usos anteriores, y comunicando el resultado y sus límites reales. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-058 · CU-030 · CU-082 · DA-081 |
| **Dependencias** | RF-CON-001 · RN-CON-001/002/003/004 · RN-SEG-001 · RN-AUD-001/002 · RN-CFG-009 |
| **Palabras clave** | contacto, Direccion, Email, Telefono, Usuario, autorización, modificación, histórico |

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

Actualizar el contenido pertinente de un contacto existente sin perder su identidad ni reinterpretar los usos anteriores de ese dato. Direccion, Email y Telefono son modalidades del mismo objetivo funcional, no tres CU obligatorios.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-02-personas-contactos |
| Actor principal | Usuario |
| Actores secundarios | Ninguno confirmado |
| Prioridad | P1/P2 según inventario §16.3 |
| Requisito nuclear | RF-CON-001 |
| Proceso específico | No se confirma PRC propio |
| Resultado | Modificación conservada, equivalencia sin cambio, propuesta no confirmada, impedimento o resultado limitado |

Selección y fuentes: inventario §26.309; actor e inicio: §26.310.

## 3. Alcance

Se modifica una única instancia existente y su contenido pertinente, incluida su clasificación funcional principal cuando resulte admisible para la misma identidad. Se mantienen mecanismo y pertenencia a exactamente un elemento asociado admitido. Cada contacto mantiene exactamente un Tipo funcional principal compatible; las ramas y opciones admisibles se determinan por contexto y Configuracion, sin fijar códigos o un catálogo inmutable.

No se reasigna a otro elemento, transforma una modalidad en otra, crea otro contacto o elemento asociado, fusiona identidades, da de baja, reactiva, marca un principal, cambia preferencias o efectúa comunicaciones. CU-058 mantiene el registro y CU-030 las preferencias. Un valor coincidente con el de otro elemento no prueba identidad compartida ni autoriza fusión.

La suficiencia depende del mecanismo, su función y contexto. No se impone una estructura postal universal, geocodificación, OTP o verificación externa. Modificar no acredita titularidad real, accesibilidad, consentimiento, residencia, disponibilidad o habilitación de un canal. No se diseñan clases, campos, tablas, versionado físico o implementación.

## 4. Actores

El actor es Usuario: pueden intervenir Gestor, Alumno e Instructor mediante su identidad de acceso cuando dispongan de autorización efectiva para modificar el contacto y actuar sobre su elemento asociado. La condición de Usuario, el papel desempeñado o ser la Persona a la que corresponde un contacto no conceden por sí solos autorización universal o automática.

Se reutiliza **Usuario** canónico según CU-000 §§9.4/9.5 bis. No se crean variantes «Usuario autorizado», «Usuario Alumno» o nuevas generalizaciones para este objetivo.

**Documentation exacta del Actor:**

> Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación.

## 5. Disparador

El Usuario solicita modificar una Direccion, un Email o un Telefono identificable desde su contexto de uso o mantenimiento. La entrada desde otro documento no altera la identidad ni concede permisos adicionales.

## 6. Precondiciones

1. Identidad de acceso y contexto identificables.
2. Contacto existente, mecanismo y único elemento asociado recuperables.
3. Contexto que admite la modificación solicitada, sujeto a autorización efectiva.
4. Reglas de información, Tipo e histórico determinables.

La autorización se comprueba en el flujo y se revalida antes de aplicar; no se presume satisfecha sólo por estas precondiciones.

## 7. Flujo principal

1. El Usuario identifica el contacto y solicita modificarlo.
2. El Sistema determina contexto, identidad de acceso y autorización sobre contacto y elemento asociado.
3. Recupera contenido, mecanismo, pertenencia, clasificación y contexto histórico pertinentes; comprueba que permiten interpretar el mantenimiento de la misma instancia.
4. El Usuario precisa la propuesta de contenido y, cuando proceda, de clasificación funcional.
5. El Sistema comprueba conjuntamente suficiencia, compatibilidad, Tipo y preservación histórica, sin reasignar o transformar la instancia.
6. Comprueba si el resultado pretendido ya está conservado de forma equivalente.
7. Si requiere cambio, presenta contenido anterior, propuesta y efectos pertinentes para confirmación.
8. El Usuario confirma la propuesta presentada.
9. El Sistema revalida autorización, contacto, contexto y vigencia de la propuesta confirmada antes de aplicar.
10. Conserva el contenido resultante, el cambio y el fundamento histórico y trazabilidad exigibles.
11. Comprueba el alcance real de conservación.
12. Comunica la modificación conservada y los efectos pertinentes, sin reinterpretar usos anteriores.

## 8. Flujos alternativos

**A1 — Resultado ya equivalente (paso 6):** el contenido pretendido ya consta íntegramente para la misma identidad, mecanismo, elemento asociado, clasificación y contexto pertinentes. El Sistema revalida autorización y vigencia del resultado antes de comunicar equivalencia sin cambio; no inventa modificación o repetición. Si el contexto ya no permite sostener ese resultado, comunica impedimento y no aplica la propuesta.

**A2 — No confirmación (paso 8):** comunica propuesta no aplicada por no confirmación. No modifica el contacto ni afirma que haya existido una baja o reversión.

**A3 — Otra propuesta:** una corrección o solicitud posterior constituye una nueva actuación; no se impone un bucle automático.

**A4 — Funciones y modalidades:** Gestor, Alumno o Instructor usan el mismo Actor Usuario bajo autorización; Direccion, Email y Telefono siguen el mismo objetivo con suficiencia contextual. No se crean ramas técnicas por cada papel o modalidad.

## 9. Excepciones

**E1:** autorización inicial insuficiente: impedir la modificación sin revelar contenido protegido.

**E2:** contacto, pertenencia o contexto no recuperables/interpretables: no modificar otra instancia elegida silenciosamente.

**E3:** propuesta insuficiente o incompatible, clasificación inadmisible o histórico no preservable: no aplicar. Una instancia distinta se tratará por su objetivo responsable.

**E4:** autorización o contexto cambian antes de aplicar/presentar equivalencia: no usar la confirmación anterior para un resultado distinto; comunicar impedimento.

**E5:** conservación parcial, fallida o indeterminada: delimitar y comunicar el alcance conocido, sin éxito íntegro ficticio, rollback supuesto o repetición automática. No confundir un fallo posterior a intentar conservar con un impedimento anterior que garantiza no haber aplicado la propuesta.

## 10. Postcondiciones

**Éxito:** contenido resultante y conservación exigible comprobados; identidad, mecanismo y elemento asociado mantenidos. Usos anteriores interpretables según el momento en que ocurrieron.

**Equivalencia:** resultado vigente reconocido sin nuevo cambio ficticio.

**No confirmación o impedimento previo:** propuesta no aplicada por esta actuación.

**Resultado limitado:** se conocen y comunican los límites de conservación; no se asegura ausencia de cambios ni reversión automática.

## 11. Reglas de negocio relacionadas

RN-CON-001: pertenencia única; RN-CON-002: Tipo funcional principal; RN-CON-003: elementos admitidos por mecanismo; RN-CON-004: modificación e histórico; RN-SEG-001: autorización efectiva; RN-AUD-001/002: histórico y trazabilidad; RN-CFG-009: clasificación contextual.

## 12. Requisitos funcionales relacionados

**RF-CON-001** sustenta el objetivo. RF-NOT-003 delimita uso de canales y evita equiparar existencia o modificación de contacto con consentimiento o autorización de comunicación.

## 13. Procesos relacionados

No se incorpora un PRC específico sin necesidad acreditada. Una actuación iniciada desde otro proceso mantiene su contexto y autorización; el CU no redefine el proceso completo.

## 14. Auditoría y trazabilidad

Conservar actuación, cambio, desenlace y contexto exigibles conforme a RN-AUD-001/002, sin imponer que cada paso genere una Auditoria. El histórico funcional de usos anteriores debe ser interpretable independientemente de Auditoria. Trazabilidad no conservada cuando sea exigible limita la finalización íntegra. La consulta de Auditoria continúa reservada al Administrador del Sistema; Usuario no recibe acceso a ella por ejecutar este CU.

## 15. Comunicaciones y resultados

La respuesta al Usuario distingue modificación conservada, equivalencia sin cambio, no confirmación, impedimento previo y conservación limitada. No envía ni repite comunicaciones, cambia automáticamente preferencias o destinos anteriores, ni altera Resultados históricos. El nuevo contenido sólo podrá utilizarse después conforme a las reglas del contexto correspondiente.

## 16. Conceptos del dominio relacionados

Direccion, Email, Telefono, elemento asociado, Tipo, Configuracion, Usuario e histórico funcional. Persona y papeles funcionales no se equiparan con la identidad de acceso. No se crea clase DatoContacto o Contactable.

## 17. Relaciones con otros casos de uso

CU-058 registra una instancia nueva o reconoce una referencia equivalente sin editarla; CU-082 modifica la misma instancia. CU-030 mantiene preferencias como objetivo distinto. No se confirma include, extend o generalización. No se modifica el actor de CU-058 por esta decisión.

## 18. Representación UML canónica

**Use Case — Name:** Modificar un dato de contacto

**Documentation exacta:**

> Permite al Usuario autorizado modificar una Direccion, un Email o un Telefono existente, previa comprobación y confirmación de la propuesta, conservando identidad, mecanismo, elemento asociado y significado de usos anteriores, y comunicando el resultado y sus límites reales.

**Actor:** Usuario canónico de §4.

**Association:** Usuario — Modificar un dato de contacto, sin nombre visible.

**Documentation exacta:**

> El Usuario identifica el contacto y su elemento asociado, propone cambios permitidos, confirma o descarta la propuesta y recibe el resultado autorizado o los impedimentos y límites conocidos.

[DA-081](../../07-diseno/DA-diagramas-actividad/10-personas-contactos/DA-081-Modificar-un-dato-de-contacto.md) representa decisiones de autorización, suficiencia, admisibilidad, equivalencia, confirmación, revalidación y conservación. DS evaluado según DS-000 §§5/6.1: no se confirma colaboración temporal adicional que aporte valor suficiente frente a CU/DA; sin nuevo DS reservado. Reevaluar ante nuevas interacciones justificadas.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-082-Implementacion-Visual-Paradigm.md`). Materializar en futura vista temática útil; no se exige UCD individual.

## 19. Criterios de aceptación

1. Usuario reutilizado; Gestor, Alumno e Instructor pueden actuar bajo autorización efectiva.
2. Una sola identidad, mecanismo y pertenencia mantenidos.
3. Suficiencia y Tipo compatibles según contexto; no estructura o verificación universal.
4. Propuesta presentada y confirmada antes de aplicar; no confirmación sin aplicación.
5. Revalidación antes de aplicar y antes de afirmar equivalencia.
6. Equivalencia íntegra sin cambio ficticio; semejanza de valores no fusiona identidades.
7. Histórico interpretable independiente de Auditoria; no reescritura de destinos, preferencias o Resultados.
8. Conservación parcial/fallida/indeterminada diferenciada de impedimentos previos.
9. Sin reintento automático, reversión supuesta o acreditación externa.
10. Fuente, guía y conexiones concordantes; contraste material cerrado §26.313 y revisión formal/global completada §26.314.

## 20. Cuestiones abiertas y estado funcional

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.315 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.313. Sin pendientes esenciales conocidos; fase diferenciada que debe guardarse antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste:**

**0.1 — En elaboración.** Comprobación documental inicial realizada; construcción y contraste visual/XMI del DA cerrados (§26.313); revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18 pendientes. Primera consolidación requiere fase En revisión guardada. Modelo DA construido y contrastado; no se declara materialización de los elementos CU. La futura vista temática CU y su contraste son independientes.

**Contraste material 2026-10-22 (§26.311): pendiente de tres correcciones.** Abiertos e inspeccionados **DA-081 — Modificar un dato de contacto.jpg** y **fav(2).xmi**, pese al aviso inicial de ruta inexistente. Nombres, tipos y marcadores UML, particiones y pertenencias, Documentation del diagrama/particiones/27 nodos —incluido Fin— y correspondencia de extremos gráficos con semánticos conformes. La fuente exige **34 flujos y 16 guardas**; la exportación contiene **32 flujos y 15 guardas**.

| Ajuste | Origen | Destino correcto | Guarda |
| --- | --- | --- | --- |
| Añadir | N10 — ¿Está conservado de forma equivalente el resultado pretendido? | N20 — Revalidar equivalencia y autorización de respuesta | sí |
| Añadir | N17 — Comunicar modificación conservada | N27 — Fin | Sin guarda |
| Corregir destino del flujo existente | N19 — Comunicar resultado limitado de conservación | N27 — Fin | Sin guarda |

Retirar la conexión N19 → N20: un resultado limitado tras intentar conservar no debe continuar como reconocimiento de equivalencia sin cambio. La rama sí de N10 debe llegar directamente a N20. Cada comunicación terminal debe llegar a Fin; N17 no puede quedar sin salida. Tras estos ajustes deben resultar 27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas, con cinco entradas a Fin. Solicitar nueva imagen y XMI para comprobar ajustes y legibilidad; no se declara contraste cerrado.

CU-082, DA-081 y guía DA mantienen **0.1 — En elaboración**. Pendientes cierre material, revisión formal/global y fase En revisión guardada antes de primera consolidación. Guía CU mantiene su futura vista temática independiente. Actor Usuario y alcance funcional sin cambios; no se reserva DS nuevo.

**Segundo contraste material 2026-10-22 (§26.312): conexiones corregidas; una guarda pendiente.** Inspeccionados **DA-081 — Modificar un dato de contacto(1).jpg** y **fav(3).xmi** frente a fuente y guía. Los tres ajustes de §26.311 están resueltos: N10 conecta a N20; N17 y N19 conectan a N27 — Fin; eliminada N19 → N20. Coinciden 27 nodos, dos particiones y 34 flujos, sus extremos semánticos/gráficos, nombres, tipos, pertenencias y Documentation, incluida la de Fin. Cinco comunicaciones terminales llegan al mismo Fin; imagen legible con cruces y puentes diferenciados.

**Única diferencia pendiente:** introducir **sí** en la propiedad **Guard** del Control Flow desde **N10 — ¿Está conservado de forma equivalente el resultado pretendido?** hacia **N20 — Revalidar equivalencia y autorización de respuesta**, sin corchetes literales y sin usar Name como sustituto. La conexión existe, pero su guarda está vacía en el XMI y no figura en la imagen. Se mantienen 34 flujos; las guardas deberán pasar de 15 a 16. No es sólo un ajuste de visibilidad.

Este resultado sustituye los tres pendientes materiales de §26.311 por esa única guarda. Contraste todavía abierto; aportar nueva imagen y XMI tras corregirla. CU-082, DA-081 y guía DA mantienen **0.1 — En elaboración**; revisión formal/global y fase En revisión previas a primera consolidación pendientes. Fuente y guía ya contienen la guarda correcta, sin cambio funcional o de actor. Guía CU con materialización temática independiente; sin nuevo DS.

**Contraste material cerrado 2026-10-22 (§26.313).** Inspeccionados visualmente **DA-081 — Modificar un dato de contacto(2).jpg** y estructuralmente **fav(5).xmi** frente a fuente y guía. Confirmada la guarda **sí** de N10 — ¿Está conservado de forma equivalente el resultado pretendido? hacia N20 — Revalidar equivalencia y autorización de respuesta, visible en la imagen y conservada como Guard en el XMI. Los ajustes de §26.311 y §26.312 están resueltos.

Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Nombres, tipos y marcadores de decisión/convergencia, pertenencias, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos conformes. Documentation de Fin comprobada en XMI sin exigir visibilidad en imagen. Cada Action tiene una entrada y una salida; las ocho decisiones tienen ramas sí/no excluyentes; cinco impedimentos convergen alternativamente y cinco comunicaciones terminales llegan al mismo Fin. Imagen legible con cruces y puentes distinguibles de conexiones; sin bucles o sincronización impuestos. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Actor **Usuario** conservado, con Gestor, Alumno e Instructor bajo autorización efectiva; sin acceso general a Auditoria. Identidad, mecanismo y elemento asociado mantenidos; equivalencia sin cambio, no confirmación, impedimento previo y conservación limitada diferenciados. Sin cambio funcional nuevo o DS adicional.

CU-082, DA-081 y guía DA mantienen **0.1 — En elaboración**. Pendientes revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión guardada antes de primera consolidación. Guía CU conserva futura materialización/contraste en vista temática útil independiente; el XMI del DA no acredita sus elementos UML. Este cierre sustituye los pendientes materiales de §26.311 y §26.312; no declara revisión formal completada.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: objetivo y Actor Usuario canónico, acceso diferenciado de Persona, funciones, Roles y autorización; Gestor, Alumno e Instructor sin actores artificiales. |
| 7–10 | Conforme | CU §§2–3/17: una instancia, modalidades del mismo objetivo; distinto de registro CU-058, preferencias CU-030, retirada, reactivación y reasignación. |
| 11–17 | Conforme | CU §§5–10: disparador, condiciones previas, propuesta, equivalencia, confirmación, revalidación y cinco desenlaces con postcondiciones coherentes; excepciones distintas de alternativas. |
| 18–21 | Conforme | RN-CON-001/002/003/004, RF-CON-001 y DOM-003 §3.7 sustentan identidad, pertenencia, mecanismo y Tipo; sin PRC inventado. |
| 22–25 | Conforme | CU §§11–16: histórico funcional independiente de Auditoria, respuesta diferenciada y uso futuro condicionado; sin copiar catálogos completos o abrir consulta de Auditoria. |
| 26 | Conforme | Relaciones funcionales de CU §17 diferenciadas de relaciones UML de §18. |
| 27–28 | No aplicable | Sin include/extend confirmados; no se añaden por secuencia, afinidad o compartir datos. |
| 29–34 | Conforme | Sin relaciones ornamentales, tecnología prematura o incorporación automática de históricos; fuente activa autocontenida. |
| 35–39 | Conforme | CU §18: futura vista temática CU, DA justificado y contrastado; DS evaluado sin colaboración temporal adicional de suficiente valor. |
| 40–42 | Conforme en alcance documental | Usuario, Use Case y Association y Documentation coinciden con guía CU; reutilización material y contraste de futura vista pendientes expresos e independientes del XMI DA. |
| 43 | No aplicable | Primera consolidación de un CU nuevo; no modificación de CU ya consolidado. |
| 44–48 | Conforme | Índice/estado coordinados, nomenclatura y terminología coherentes; sin cuestión esencial abierta; evolución conservando identidad y responsabilidad. |

**Balance:** 48 criterios, 45 conformes y tres no aplicables (27/28/43).

**Fuentes contrastadas:** RN-CON-001/002/003/004 y RF-CON-001; DOM-003 §3.7 y fronteras CU-058/CU-030; RN-SEG-001, RN-AUD-001/002, RN-CFG-009 y RF-NOT-003. Decisión del autor §26.310 sobre Usuario respetada. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. No se altera el actor del registro CU-058 ni se declara consolidación global de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: Usuario autorizado en las funciones admitidas, falta de autorización, contexto no interpretable, propuesta inadmisible, equivalencia vigente o perdida, propuesta confirmada/no confirmada, revalidación insuficiente y conservación completa/parcial/fallida/indeterminada. Sin contradicción esencial conocida; no se afirma validación universal de rutas históricas o enlaces externos ajenos al conjunto.

**Revisión formal y global 2026-10-22 (§26.314):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.313; no se requieren cambios de nombres, Documentation, guardas o conexiones.

CU-082, DA-081 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-22 (§26.315):** CU-082, DA-081 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.314), contraste material cerrado (§26.313) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados, sin pendientes esenciales conocidos dentro del alcance consolidado.

Actor **Usuario**, permitiendo Gestor, Alumno e Instructor bajo autorización efectiva para la actuación, contacto y elemento asociado. Identidad, mecanismo, pertenencia y significado histórico conservados; propuesta, equivalencia sin cambio, confirmación, revalidación y conservación limitada diferenciados. Se mantienen 27 nodos, dos particiones, 34 flujos y 16 guardas. Sin cambios de nombres, Documentation o conexiones respecto del modelo material contrastado.

Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido ni DS adicional reservado. Esta consolidación no modifica el actor de registro CU-058 ni amplía la consulta de Auditoria, exclusiva del Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces y rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RN-CON-001/002/003/004, RF-CON-001, DOM-003 §3.7 y fronteras de CU-058/CU-030 permanecen compatibles. Confirmación y revalidación previas al cambio, preservación histórica independiente de Auditoria y comunicación del alcance real sin rollback o reintento automático. Sin contradicción esencial conocida. Cabeceras, índices, criterios y guías coordinados; primera versión 1.0 conforme a NOM-001 §14.4.
