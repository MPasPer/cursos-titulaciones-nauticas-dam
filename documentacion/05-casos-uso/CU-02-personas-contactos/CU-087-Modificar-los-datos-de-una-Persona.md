# CU-087 — Modificar los datos de una Persona

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-087 — Modificar los datos de una Persona |
| **Identificador** | CU-087 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-23 |
| **Última revisión** | 2026-10-24 |
| **Descripción** | Permite al Gestor autorizado corregir o actualizar datos comunes de una Persona existente, con propuesta confirmada y revalidada, conservando la correspondencia con la misma persona física, sus relaciones y el significado de los hechos históricos, y comunicando el resultado y sus límites reales. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-075 · CU-082 · CU-074 · CU-087 · DA-086 |
| **Dependencias** | RF-PER-003 · RN-PER-003 · RF-PER-001/002 · RN-PER-001/002 · RN-SEG-001/004 · RN-AUD-001/002/003 |
| **Palabras clave** | Persona, datos comunes, identidad, corrección, Gestor, fundamento, histórico |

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

Corregir o actualizar información personal común de una Persona física existente, manteniendo su identidad reutilizable y relaciones. No se divide por dato, función, participación o punto de entrada sin finalidad distinta.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-02-personas-contactos |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Requisito nuclear | RF-PER-003 |
| Regla nuclear | RN-PER-003 |
| Proceso específico | Sin PRC propio confirmado |
| Resultado | Modificación conservada, equivalencia sin cambio, no confirmación, impedimento previo o conservación limitada |

Selección §26.339; inicio §26.340.

## 3. Alcance

Una propuesta de corrección o actualización de datos personales comunes sobre la misma Persona física existente e inequívocamente identificada. No se exige cuenta, especialización o participación previa para mantener su información común. La entrada desde otro trabajo conserva el contexto pertinente sin ampliar facultades ni completar ese trabajo.

La propuesta expresa los datos y alcance admitidos por fuentes responsables y el fundamento pertinente; no se inventa un catálogo de atributos, DNI, contacto o prueba documental universales. La modificación de un dato identificativo puede ser admisible si mantiene correspondencia suficientemente sustentada con la misma persona física. Coincidencias de nombre, documento o contacto no prueban por sí solas identidad ni permiten cambiar a quién representa Persona. Conflicto esencial, identidad ambigua o información insuficiente impiden esta propuesta; no fusión, sustitución, duplicación o reasignación silenciosas.

La información común vigente podrá utilizarse por sus funciones y participaciones según contexto, sin duplicarse en Alumno, Instructor o Usuario. Preservar lo exigible para interpretar hechos anteriores, sin reconstruirlos desde datos actuales. No se congelan universalmente todas las vistas actuales, no se copia Persona completa por participación ni se impone versionado físico. Corregir un dato común no reemite documentación o rectifica resultados históricos por sí solo; esas actuaciones mantienen sus propias reglas.

Fuera: alta o baja de Persona, fusión, sustitución de identidad, autoservicio general, alta de especializaciones, edición de datos específicos de Alumno/Instructor, creación o reasignación de participaciones, modificación de Direccion/Email/Telefono, Documento/Enlace, vínculo Usuario, credenciales, Roles/Permisos o estado de acceso. No modificación de contenido externo, sincronización masiva, atributos, tablas, migración o carga. Cambio externo con enlace estable conserva §26.322 sin actuación exigida.

## 4. Actores

Gestor canónico de gestión ordinaria según CU-000 §9.5 bis, bajo autorización efectiva de actuación, Persona, datos y ámbito. Su condición no concede permiso universal. Identidad personal, función y acceso siguen diferenciados; el Actor Usuario de CU-082 para contacto no se extiende automáticamente a todos los datos personales.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

La Persona cuyos datos se mantienen es el sujeto de información; no Actor secundario obligatorio por existir. No proveedor externo o validador de identidad confirmado.

## 5. Disparador

El Gestor solicita corregir o actualizar datos comunes de una Persona existente, identificando contexto y finalidad pertinentes. Una coincidencia detectada durante alta puede motivar esta solicitud, sin ejecutar modificación silenciosa dentro de CU-075.

## 6. Precondiciones

1. Identidad de acceso y contexto identificables.
2. Referencia a una Persona existente que permita iniciar su recuperación.
3. Fuentes de información común y reglas responsables identificables para valorar la solicitud.

Autorización, recuperación suficiente, identidad inequívoca y admisibilidad se comprueban en el flujo; no se presuponen por las precondiciones. Persona no requiere Alumno, Instructor o Usuario asociado.

## 7. Flujo principal

1. El Gestor identifica la Persona y solicita modificar sus datos comunes.
2. El Sistema determina contexto y autorización de actuación, Persona, datos y ámbito.
3. Recupera información y antecedentes permitidos y comprueba que puede interpretarse suficientemente la misma identidad física.
4. El Gestor precisa propuesta, fundamento y alcance de corrección o actualización.
5. El Sistema comprueba suficiencia, admisibilidad, correspondencia de identidad y preservación histórica.
6. Comprueba equivalencia íntegra de la propuesta con lo ya conservado.
7. Si requiere cambio, presenta datos anteriores pertinentes, propuesta, fundamento y efectos para confirmación.
8. El Gestor confirma la propuesta concreta.
9. El Sistema revalida autorización, Persona, información anterior, fundamento y condiciones de la propuesta confirmada.
10. Conserva cambio real, información resultante, alcance, fundamento, actor/origen y Fechas e histórico exigibles.
11. Comprueba alcance real de conservación.
12. Comunica modificación conservada y efectos pertinentes sin afirmar rectificación de otros hechos o actuaciones.

## 8. Flujos alternativos

**A1 — Equivalencia (paso 6):** propuesta íntegramente equivalente a información ya conservada para la misma Persona y alcance. Revalidar autorización y equivalencia vigente antes de reconocerla sin cambio ficticio; si no se sostienen, impedir.

**A2 — No confirmación (paso 8):** comunicar propuesta no aplicada; no equivale a fallo posterior, baja o reversión.

**A3 — Nuevos datos o propuesta:** nueva solicitud con valoración y confirmación propias cuando cambie sustancialmente la propuesta; sin bucle de reintento automático.

**A4 — Origen contextual:** misma capacidad desde trabajo pertinente, con facultad específica. El origen sólo continúa según su autorización y estado real; no se considera documento, función o participación completados por el mantenimiento personal.

## 9. Excepciones

**E1:** facultad insuficiente: impedir sin recuperar o mostrar datos personales protegidos.

**E2:** Persona no recuperable o contexto/identidad no interpretables: impedir sin seleccionar otra Persona, duplicar o reparar relaciones silenciosamente.

**E3:** propuesta insuficiente, inadmisible, conflicto o correspondencia de identidad/histórico no sustentables: impedir; no fusionar, sustituir persona física o reasignar vínculos para resolver el conflicto.

**E4:** cambio esencial de autorización, información anterior, identidad o condiciones antes de aplicar o reconocer equivalencia: no usar propuesta o confirmación anteriores para otro resultado.

**E5:** conservación parcial/fallida/indeterminada: comunicar hechos y límites sin éxito íntegro, reintento automático o rollback supuesto. Impedimento previo no aplica propuesta; límites posteriores no garantizan ausencia de efectos. Fallo de respuesta no revierte lo válidamente conservado.

## 10. Postcondiciones

**Modificación conservada:** datos comunes y obligaciones exigibles comprobados; misma Persona física, identidad y relaciones preservadas, con histórico interpretable.

**Equivalencia:** situación vigente reconocida sin nueva modificación.

**No confirmación/impedimento previo:** propuesta no aplicada por esta actuación.

**Conservación limitada:** parte conocida y límites comunicados sin garantizar reversión o ausencia de cambios. Ningún resultado concede funciones o acceso, modifica contacto o rectifica automáticamente otros hechos/documentos.

## 11. Reglas de negocio relacionadas

RN-PER-003 nuclear; RN-PER-001/002 conserva identidad común y frontera de alta. RN-SEG-001/004 separa autorización, Persona y seguridad; RN-AUD-001/002/003 conserva fundamento e histórico. RN-CAL-001/002 se aplica a Fechas funcionales pertinentes sin inventar nuevas Fechas obligatorias.

## 12. Requisitos funcionales relacionados

RF-PER-003 sustenta modificación. RF-PER-001/002 delimita alta y continuidad contextual sin conceder por sí sola facultad de modificación. RF-CON-001/CU-082 mantiene contacto distinto de datos comunes. No nuevas RN/RF en esta fase.

## 13. Procesos relacionados

Sin PRC específico confirmado. El contexto de origen mantiene sus propias condiciones y resultado; no se convierte el mantenimiento común de Persona en proceso universal de todas sus funciones.

## 14. Auditoría y trazabilidad

Conservar cambio, información resultante, fundamento, alcance, actor/origen y Fechas e histórico exigibles. Histórico funcional independiente de Auditoria; no registro por cada paso ni copia completa por participación impuestos. La consulta de Auditoria sigue exclusiva del Administrador del Sistema. Hechos anteriores, documentación emitida y decisiones conservan su significado; su eventual rectificación mantiene actuación responsable propia.

## 15. Comunicaciones y resultados

Respuesta al Gestor distingue los cinco desenlaces y límites permitidos. No afirma recepción por emitir respuesta; fallo de comunicación no revierte el cambio conservado. No notificación automática, renovación documental, sincronización externa o reevaluación de resultados por cambiar datos comunes.

## 16. Conceptos del dominio relacionados

Persona como persona física e información común, identidad, contexto, Fecha e histórico; Alumno, Instructor y Usuario diferenciados según DOM-003 §§5.1/5.2. Sus relaciones mantienen identidad y reglas; no herencia o atributos nuevos definidos desde este CU, ni nueva clase de rectificación, versión o mantenimiento.

## 17. Relaciones con otros casos de uso

CU-075 registra Persona y excluye modificarla silenciosamente; CU-087 mantiene datos comunes existentes sin nuevo registro. CU-082 modifica contacto; CU-074 registra Usuario; especializaciones, participaciones, Documento y Enlace mantienen objetivos propios. CU-075 puede detectar necesidad de corrección sin ejecutar este CU obligatoriamente. Sin include/extend/generalización por compartir Persona o secuencia; casos consolidados no cambian Actor o comportamiento.

## 18. Representación UML canónica

**Use Case — Name:** Modificar los datos de una Persona

**Documentation exacta:**

> Permite al Gestor autorizado corregir o actualizar datos comunes de una Persona existente, con propuesta confirmada y revalidada, conservando la correspondencia con la misma persona física, sus relaciones y el significado de los hechos históricos, y comunicando el resultado y sus límites reales.

**Actor:** Gestor canónico de §4.

**Association:** Gestor — Modificar los datos de una Persona, sin nombre visible.

**Documentation exacta:**

> El Gestor identifica la Persona y su contexto, precisa los datos comunes que propone corregir o actualizar y su fundamento, confirma o descarta la propuesta y recibe el resultado permitido o los impedimentos y límites conocidos.

[DA-086](../../07-diseno/DA-diagramas-actividad/10-personas-contactos/DA-086-Modificar-los-datos-de-una-Persona.md) justificado por autorización, identidad/admisibilidad, equivalencia, confirmación, revalidación y conservación. DS evaluado según DS-000 §§5/6.1: no colaboración temporal adicional suficientemente definida frente al CU/DA; no proveedor, servicio o participante de validación inventado. Sin nuevo DS reservado; reevaluar si aparece interacción responsable nueva.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-087-Implementacion-Visual-Paradigm.md`). Futura vista temática útil, sin UCD individual obligatorio.

## 19. Criterios de aceptación

1. Gestor y facultad efectiva sobre actuación, Persona, datos y ámbito.
2. Misma persona física, identidad y relaciones preservadas.
3. Propuesta y fundamento suficientes, sin identificación o atributos universales inventados.
4. Equivalencia íntegra revalidada sin cambio ficticio.
5. Propuesta presentada, confirmada y revalidada antes de cambio efectivo.
6. Conflicto o ambigüedad esencial impiden sin fusión o sustitución.
7. Histórico interpretable y datos comunes sin duplicación en especializaciones.
8. No confirmación/impedimento previo distintos de conservación limitada posterior.
9. Contacto, funciones, documentación y acceso no cambian por esta actuación; sin rollback supuesto.
10. Fuentes y guías coordinadas; contraste material cerrado §26.342 y revisión formal/global completada §26.343; fase En revisión previa a primera consolidación.

## 20. Cuestiones abiertas y estado funcional

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.344 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.342. Sin pendientes esenciales conocidos; esta fase se guarda antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste (estados de fases anteriores):**

**Primer contraste material 2026-10-24 (§26.341): una guarda pendiente.** Inspeccionados visualmente **DA-086 — Modificar los datos de una Persona.jpg** y estructuralmente **fav(20261024-163040).xmi** frente a fuente y guía. Coinciden **27 nodos, dos particiones y 34 flujos**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama, particiones y los 27 nodos —incluida Fin—, y extremos semánticos/gráficos conformes. Se conservan ocho decisiones y un Merge; hay **15 guardas de las 16 previstas**.

**Único ajuste en Visual Paradigm:** añadir **Guard = sí** al Control Flow desde **N21 — ¿Puede reconocerse el resultado equivalente vigente?** hasta **N22 — Comunicar equivalencia sin nuevo cambio**. Los extremos son correctos; el flujo existe, pero su guarda está vacía en el XMI y ausente en la imagen. Mantener la rama no hacia N24 — Reunir impedimentos previos. No crear otro flujo ni cambiar el recorrido.

La imagen muestra nombres completos y permite seguir modificación, equivalencia, no confirmación, impedimentos y conservación limitada. N24 reúne cinco impedimentos alternativos; cinco comunicaciones terminales llegan al mismo Fin. Actions con una entrada y una salida; puentes distinguen cruces y conexiones, sin bucle o sincronización impuestos. No otros ajustes materiales detectados.

CU-087, DA-086 y ambas guías mantienen **0.1 — En elaboración**. Contraste material abierto hasta comprobar la guarda en imagen/XMI corregidos; revisión formal/global y primera consolidación posteriores. No cambio de fuente funcional, Documentation o conexiones. Futura vista CU independiente; sin DS adicional reservado.

**Contraste material cerrado 2026-10-24 (§26.342):** inspeccionados visualmente **DA-086 — Modificar los datos de una Persona(1).jpg** y estructuralmente **fav(20261024-163309).xmi** frente a fuente y guía. La guarda **sí** en **N21 — ¿Puede reconocerse el resultado equivalente vigente? → N22 — Comunicar equivalencia sin nuevo cambio** aparece en imagen y XMI. Resuelto el único ajuste de §26.341.

Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama, particiones y los 27 nodos —incluido Fin—, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales pendientes en Visual Paradigm.

La imagen permite seguir modificación, equivalencia revalidada, no confirmación, impedimentos y conservación limitada. N24 reúne cinco impedimentos alternativos y cinco comunicaciones terminales llegan al mismo Fin. Nombres completos, guardas legibles y cruces con puentes diferenciados de conexiones; Actions con una entrada y una salida, sin bucles o sincronización impuestos. El modelo mantiene la misma Persona física y el significado histórico sin ejecutar otras actuaciones.

CU-087, DA-086 y ambas guías mantienen **0.1 — En elaboración**. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18, con fase En revisión guardada antes de primera consolidación. Futura materialización y contraste de vista CU independientes; no acreditados por el DA. Sin DS adicional reservado.

**0.1 — En elaboración.** Contraste material cerrado (§26.342), sin diferencias pendientes en Visual Paradigm. Revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y primera consolidación pendientes; esta última requiere fase En revisión guardada. Futura vista CU y contraste independientes.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: corrección o actualización de datos comunes y Gestor canónico; Persona mantenida no Actor obligatorio. Identidad, función y acceso diferenciados, sin permiso universal por condición de Gestor. |
| 7–10 | Conforme | CU §§2–3/17: misma persona física, objetivo distinto de alta CU-075, contacto CU-082 y Usuario CU-074. Sin macrocaso de funciones o mantenimiento por atributo. |
| 11–17 | Conforme | CU §§5–10: disparador/precondiciones y controles coherentes; cuatro alternativas y cinco excepciones. Cinco desenlaces y postcondiciones consistentes, sin confundir impedimento previo con conservación limitada posterior. |
| 18–21 | Conforme | RN-PER-003/RF-PER-003 y fuentes de identidad, seguridad e histórico; DOM-003 §§5.1/5.2. Sin PRC propio confirmado o proceso genérico ficticio. |
| 22–25 | Conforme | CU §§11–16: histórico independiente de Auditoria y consulta administrativa exclusiva; respuesta y límites sin recepción o reversión supuestas. Referencias suficientes sin duplicar íntegramente fuentes. |
| 26 | Conforme | CU §17 distingue fronteras funcionales de relaciones UML; detectar corrección durante alta no impone ejecución obligatoria. |
| 27–28 | No aplicable | Sin include/extend confirmados ni necesarios por compartir Persona, punto de entrada o secuencia. |
| 29–34 | Conforme | Sin relaciones ornamentales, proveedor, tecnología o interfaz obligatorios; histórico Clase 33 sólo apoyo contrastado en §26.339, sin importar personas jurídicas, atributos o validaciones antiguas. |
| 35–39 | Conforme | CU §18 evalúa futura vista temática, DA por controles y cinco desenlaces y DS sin colaboración temporal adicional suficiente. No transforma automáticamente cada paso en UML. |
| 40–42 | Conforme en alcance documental | Gestor, Use Case y Association, extremos y Documentation cotejados con guía. Reutilización y contraste material de futura vista CU pendientes explícitos e independientes del DA. |
| 43 | No aplicable | Caso nuevo en primera revisión, sin modificar casos consolidados anteriores. |
| 44–48 | Conforme | Identidad, nombres, terminología, índice, referencias y estados coherentes; sin pendientes esenciales conocidos para este alcance y evolución trazable. |

**Balance:** 48 criterios, 45 conformes y tres no aplicables (27/28/43).

**Fuentes contrastadas:** RN-PER-003/RF-PER-003 y RN-PER-001/002, RF-PER-001/002; RN-SEG-001/004, RN-AUD-001/002/003 y RN-CAL-001/002 pertinentes; DOM-003 §§5.1/5.2. CU-075 conserva alta y frontera de edición, CU-082 contacto y CU-074 acceso; ningún Actor/modelo consolidado cambia. Antecedente Relaciones_Unificadas, Clase 33 §§6.1–6.5, contrastado en §26.339 sólo como apoyo; no procedimiento completo antiguo, atributos, obligaciones o personas jurídicas importados. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin nuevo PRC/RN/RF o consolidación global implícita de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: facultad insuficiente, Persona no recuperable o ambigua, datos identificativos corregibles de la misma persona, propuesta insuficiente/conflictiva, equivalencia vigente/no vigente, confirmación/no confirmación, cambio esencial antes de aplicar, modificación comprobada y conservación parcial/fallida/indeterminada, entrada contextual y usos actuales/históricos. Sin contradicción esencial conocida; no revisión universal de enlaces históricos o externos ajenos al conjunto.

**Revisión formal y global 2026-10-24 (§26.343):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Criterio DA 25 conforme por no confirmación voluntaria diferenciada de fallos. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.342; sin cambios de nombres, Documentation, guardas o conexiones.

CU-087, DA-086 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-24 (§26.344):** CU-087, DA-086 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.343), contraste material cerrado (§26.342) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36), con criterio 25 conforme por no confirmación diferenciada de fallos. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Gestor** bajo facultad específica de actuación, Persona, datos y ámbito. Corrección o actualización de datos comunes de la misma persona física, conservando identidad y relaciones. Cinco desenlaces: modificación conservada, equivalencia sin cambio, no confirmación, impedimento previo y conservación limitada. Se mantienen **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Sin cambios de nombres, Documentation, guardas o conexiones respecto de imagen corregida y fav(20261024-163309).xmi; guarda sí N21 → N22 y Documentation de Fin conformes.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. No alta, fusión, sustitución de identidad o reasignación de relaciones; contacto, documentación, especializaciones, participaciones y seguridad mantienen sus objetivos propios. Los datos vigentes son reutilizables sin duplicación en especializaciones; hechos anteriores conservan su significado sin rectificación automática o reconstrucción desde valores actuales. Auditoria sigue consultable exclusivamente por Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RN-PER-003/RF-PER-003 y RN-PER-001/002, RF-PER-001/002, RN-SEG-001/004, RN-AUD-001/002/003, RN-CAL-001/002 pertinentes y DOM-003 §§5.1/5.2 permanecen compatibles; fronteras CU-075, CU-082 y CU-074 preservadas. Gestor con facultad específica, identidad física inequívoca y propuesta sustentada; semejanza de datos no prueba identidad. Equivalencia y propuesta confirmada revalidadas antes de respuesta o cambio; no confirmación e impedimento previo no aplican propuesta. Conservación exigible comprobada antes de modificación completa, con parcialidad/fallo/indeterminación diferenciados sin rollback o repetición automática supuestos. Histórico independiente de Auditoria, sin atributos, validaciones antiguas o versionado físico universal impuestos. Sin contradicción esencial conocida; fuente, cabeceras, guías e índices coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.
