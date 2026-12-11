# CU-086 — Consultar comunicaciones

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-086 — Consultar comunicaciones |
| **Identificador** | CU-086 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-22 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Usuario autorizado buscar comunicaciones conservadas y consultar su detalle e histórico funcional dentro del ámbito permitido, diferenciando coincidencias, ausencia fundada, información limitada e impedimentos sin ejecutar envíos o modificar estados, Resultados o hechos históricos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-040 · CU-044 · CU-086 · DA-085 |
| **Dependencias** | RF-NOT-008 · RN-NOT-012 · RF-NOT-001/002/005/007 · RN-NOT-001/002/005/007/009/010/011 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | comunicaciones, consulta, histórico, Notificacion, NotificacionDestinatario, Usuario, autorización, alcance, Resultado |

---

## Índice

- [Revisión acotada de ámbito — 2026-11-19](#revisión-acotada-de-ámbito--2026-11-19)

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

Buscar comunicaciones y conocer su detalle e histórico funcional conservado dentro de un ámbito autorizado, sin solicitar un nuevo intento o la determinación de un Resultado. Búsqueda y detalle sirven al mismo objetivo de consulta; no se crea otro CU por filtro o acceso directo.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actor principal | Usuario |
| Actores secundarios | Ninguno confirmado |
| Requisito nuclear | RF-NOT-008 |
| Regla nuclear | RN-NOT-012 |
| Proceso específico | Sin nuevo PRC confirmado |
| Resultado | Coincidencias y detalle solicitado, ausencia fundada, información limitada o impedimento; límites de trazabilidad diferenciados |

Selección §26.333; inicio §26.334.

## 3. Alcance

**Ámbito de Usuario:** la autorización efectiva debe cubrir la actuación concreta, la Empresa y el alcance solicitado. Habilitar una función en Configuracion no concede permiso ni extiende el acceso a otra Empresa. La participación en este objetivo no da acceso general al registro de Persona ni permite delimitar libremente mensajes o destinatarios; se mantienen las condiciones e indicaciones del Gestor y las reglas responsables. La condición de destinatario o titular tampoco sustituye la autorización.

La consulta conserva sus controles de actuación, ámbito, detalle y respuesta. Consultar comunicaciones no habilita mantenimiento de Persona, contenido o destinatarios ni acceso a Auditoria; la identidad vinculada no amplía permisos.

Una solicitud con criterios y ámbito interpretables. Puede buscar comunicaciones de distintas Notificaciones o consultar directamente un detalle identificado; no obliga a buscar primero ni a recorrer todos los destinatarios. El Usuario precisa desde la solicitud si requiere detalle y sus referencias, que podrán proceder de una consulta anterior. Tras recibir coincidencias puede iniciar otra solicitud de detalle bajo autorización vigente; no se impone una pantalla, paginación o bucle de navegación.

Criterios como origen, destinatario, contexto, intervalo, clasificación, estado o Resultado se aplican cuando proceda y existan fuentes suficientes. No todos son obligatorios. Una referencia o coincidencia no concede acceso a otros destinatarios, contenido, destinos o documentos relacionados. Un ámbito solicitado inadmisible no se sustituye silenciosamente por la parte visible presentada como completa.

Mantener Notificacion, NotificacionDestinatario y sus relaciones: cada destinatario individual pertenece a una Notificacion y un destinatario; una Notificacion puede existir antes de materializar sus destinatarios. No ocultar una Notificacion consultable sólo por no disponer aún de ellos. Distinguir estado general, estado individual, intentos, Resultados anteriores y Resultado vigente/consolidado opcional, clasificados mediante Tipo cuando corresponda. La ausencia de Resultado no es fallo; una programación o intento no acredita entrega, lectura o confirmación.

El detalle se limitará a información conservada y permitida de contenido, origen y destinatarios; Fechas y precisión, canal efectivo y destino utilizado, intentos/reintentos, errores, lectura, confirmación y Resultados cuando consten y sean pertinentes. Canal sugerido, previsto y efectivo mantienen significados distintos. No reconstruir hechos a partir de contactos, preferencias, Configuracion o plantillas actuales ni inventar horas, versiones anteriores o evidencias ausentes.

La falta de coincidencias exige base suficiente para criterios y ámbito consultados; no acredita inexistencia universal de comunicaciones. Fallo, parcialidad, cobertura desconocida o histórico insuficiente se comunican como límites. Las restricciones y límites se describen sin revelar existencia, recuentos, identificadores o contenido protegido.

Fuera: generación, programación, revisión/actualización/cancelación, envíos, reintentos, determinación de Resultados, registro de información posterior, lectura/confirmación automática por consultar, agregado de CU-044, estadísticas entre Notificaciones, cambio de preferencias, consulta de Auditoria, acceso obligatorio a proveedores, exportación o descarga. Sin diseño técnico o implementación.

## 4. Actores

Usuario canónico según CU-000 §§9.4/9.5 bis. La autorización efectiva debe cubrir actuación, ámbito, coincidencias y detalle solicitado. Cuenta, condición de destinatario, titularidad o papel funcional no conceden acceso universal a contenido, destinos, otros destinatarios o histórico. No se crean Actores por permiso; Auditoria sigue consultable exclusivamente por Administrador del Sistema.

**Documentation exacta del Actor Usuario:**

> Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación.

Notificacion, destinatario e histórico consultado son información del objetivo, no Actores adicionales. No proveedor externo confirmado para esta consulta.

## 5. Disparador

El Usuario solicita buscar comunicaciones o conocer un detalle identificado, con finalidad y contexto suficientes para precisar el ámbito. La entrada desde otro proceso o una coincidencia previa no amplía la autorización.

## 6. Precondiciones

1. Identidad de acceso y contexto identificables.
2. Solicitud y referencias iniciales suficientes para precisar criterios y ámbito.
3. Fuentes funcionales responsables identificables para iniciar valoración.

Autorización, admisibilidad, recuperación, coincidencias y suficiencia histórica se comprueban en el recorrido. No se presupone comunicación enviada, destinatario materializado o Resultado final existente.

## 7. Flujo principal

1. El Usuario solicita consultar comunicaciones.
2. El Sistema determina identidad, contexto y autorización inicial de actuación y ámbito.
3. El Usuario precisa criterios, alcance y, cuando corresponda, referencia y detalle requerido.
4. El Sistema comprueba admisibilidad y delimita fuentes y contenido permitido, incluido el detalle solicitado.
5. Recupera comunicaciones y contexto autorizados.
6. Interpreta identidades, relaciones, estados e información histórica disponible, detectando límites de recuperación o significado.
7. Comprueba suficiencia del alcance efectivamente consultado.
8. Distingue coincidencias de ausencia fundada y delimita el resultado; si la base es insuficiente, delimita información conocida y límites.
9. Si hay coincidencias y se ha solicitado detalle en esta petición, prepara únicamente el detalle e histórico permitido, conservando sus límites y sin modificar hechos.
10. Revalida autorización efectiva y vigencia suficiente de la respuesta preparada.
11. Conserva fundamento y trazabilidad realmente exigibles.
12. Comprueba esas obligaciones y comunica resultado, alcance y límites; si no están satisfechas, comunica esa limitación sin finalización íntegra ficticia.

## 8. Flujos alternativos

**A1 — Sin coincidencias (paso 8):** ausencia suficientemente sustentada para los criterios y alcance consultados; no inexistencia universal.

**A2 — Información limitada (pasos 5–9):** parte interpretable y límites de recuperación, cobertura o histórico; la preparación de detalle puede reconocer campos o hechos desconocidos sin inventarlos. No equiparar resultado parcial con vacío.

**A3 — Sin detalle en la solicitud:** preparar coincidencias y alcance; no recuperar todo el histórico de cada destinatario por defecto.

**A4 — Acceso directo a detalle:** referencia inicial delimita la consulta, que sigue autorización, recuperación y comprobación de suficiencia. No exige listado previo ni sustituye una referencia no encontrada por otra.

**A5 — Trazabilidad no exigible:** satisfecha sin crear otro registro cuando no hay obligación aplicable.

**A6 — Consulta posterior:** seleccionar una coincidencia recibida o cambiar criterios inicia otra solicitud con autorización vigente, sin repetición automática ni relación include/extend.

## 9. Excepciones

**E1:** autorización inicial insuficiente: impedir consulta sin recuperar o revelar información protegida.

**E2:** criterios, referencia, detalle o ámbito inadmisibles o esencialmente ambiguos: comunicar impedimento sin reducir silenciosamente la petición y darla por completa.

**E3:** recuperación, cobertura o interpretación insuficientes: comunicar límites permitidos, no vacío ficticio, entrega o fallo inventados. La falta de un dato histórico no se completa desde valores actuales.

**E4:** cambio esencial de contexto o autorización antes de responder: impedir presentación protegida o no sustentable; información ya preparada no conserva permiso por inercia.

**E5:** trazabilidad exigible parcial/fallida/indeterminada: distinguir contenido conocido de obligación no satisfecha sin éxito íntegro, reintento automático o rollback supuesto. Fallo de comunicación de respuesta no acredita recepción y no revierte lo conservado.

## 10. Postcondiciones

**Coincidencias:** información permitida identificada con alcance y, cuando se solicitó, detalle/histórico sustentado y límites explícitos.

**Sin coincidencias:** ausencia fundada sólo para el ámbito y criterios efectivamente consultados.

**Información limitada:** parte conocida y límites comunicados, sin totalidad, vacío o reconstrucción ficticios.

**Impedimento:** no se presenta información fuera de autorización ni otra consulta en sustitución.

**Trazabilidad limitada:** obligación no satisfecha diferenciada del contenido conocido. En todos los recorridos, comunicaciones, estados, Resultados e histórico conservan su significado y no se genera un intento, lectura o confirmación.

## 11. Reglas de negocio relacionadas

RN-NOT-012 nuclear. RN-NOT-001/002: origen y destinatarios; RN-NOT-005: estado/Resultado e histórico individual; RN-NOT-007/009: contenido y destino históricos; RN-NOT-010: canales diferenciados; RN-NOT-011: clasificación y estado general. RN-SEG-001 y RN-AUD-001/002/003: autorización, histórico y trazabilidad. No reglas nuevas de entrega o acceso universal.

## 12. Requisitos funcionales relacionados

RF-NOT-008 nuclear. RF-NOT-001/002/005/007 sustentan origen, destinatarios, información individual y estado general, sin que conservar información otorgue autorización para consultarla. No nueva RN/RF en esta fase.

## 13. Procesos relacionados

La comunicación mantiene su proceso funcional de origen. PRC-014 contextualiza la gestión de comunicación, pero no se le atribuye un procedimiento completo previamente establecido de búsqueda/listado general. La selección y delimitación autónoma constan en §26.333 y RF-NOT-008. Sin nuevo PRC o ejecución obligatoria de un proceso por consultar.

## 14. Auditoría y trazabilidad

Conservar sólo fundamento, alcance y trazabilidad exigibles de consulta o impedimento; no copia universal de respuestas, registro por coincidencia o Auditoria recursiva. Histórico funcional de comunicación distinto de trazabilidad de acceso. Auditoria no sustituye intentos o Resultados ni se convierte en Actor; su consulta sigue exclusivamente administrativa. Consultar el histórico no crea lectura o confirmación del destinatario.

## 15. Comunicaciones y resultados

La respuesta al Usuario distingue coincidencias, detalle sustentado, ausencia fundada, información limitada e impedimento, y los límites de trazabilidad. No es un envío al destinatario de la Notificacion. Resultado del objetivo de consulta y Resultado de comunicación individual son nociones distintas; obtener información no determina otro Resultado final ni acredita recepción. Sin consulta externa a proveedor obligatoria o nueva evidencia de entrega.

## 16. Conceptos del dominio relacionados

Notificacion, NotificacionDestinatario, destinatario, origen, Tipo, Fecha, canal, destino utilizado, intento e histórico funcional. DOM-003 §10.11 mantiene información individual y la separación de valores vigentes e historia; estado general e individual no se confunden. No nueva clase de consulta, Resultado, estado o histórico por aparecer en el recorrido.

## 17. Relaciones con otros casos de uso

CU-040 realiza un intento; CU-041 evalúa procedencia de reintento; CU-042 registra información posterior; CU-043 determina Resultado final; CU-044 obtiene visión agregada de una Notificacion. CU-086 recupera e interpreta información conservada sin ejecutar esos objetivos. CU-035–039 conservan generación y mantenimiento pendiente y CU-030 preferencias. Una consulta puede servir de contexto para otra actuación, pero compartir datos u orden temporal no justifica include/extend/generalización. Casos consolidados conservan sus Actores y comportamiento.

## 18. Representación UML canónica

**Use Case — Name:** Consultar comunicaciones

**Documentation exacta:**

> Permite al Usuario autorizado buscar comunicaciones conservadas y consultar su detalle e histórico funcional dentro del ámbito permitido, diferenciando coincidencias, ausencia fundada, información limitada e impedimentos sin ejecutar envíos o modificar estados, Resultados o hechos históricos.

**Actor:** Usuario canónico de §4.

**Association:** Usuario — Consultar comunicaciones, sin nombre visible.

**Documentation exacta:**

> El Usuario solicita buscar comunicaciones o consultar un detalle identificado, precisa criterios y alcance y recibe únicamente información y límites autorizados o el impedimento correspondiente.

[DA-085](../../07-diseno/DA-diagramas-actividad/06-comunicaciones/DA-085-Consultar-comunicaciones.md) justificado por autorización, criterios, suficiencia, coincidencias/ausencia/límites, detalle solicitado y respuesta protegida. DS evaluado según DS-000 §§5/6.1: no colaboración temporal adicional suficientemente definida frente al CU/DA; no se inventa proveedor, servicio o participante para consultar histórico. Sin DS reservado; reevaluar ante interacción nueva justificada.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-086-Implementacion-Visual-Paradigm.md`). Futura vista temática útil, sin UCD individual obligatorio; reutilizar identidades UML.

## 19. Criterios de aceptación

1. Usuario y autorización por actuación, ámbito y contenido, incluido detalle.
2. Búsqueda o acceso directo a detalle dentro del mismo objetivo, sin filtros universales obligatorios.
3. Notificacion sin destinatarios puede seguir consultable cuando corresponda.
4. Estado general/individual, intento, Resultado e histórico diferenciados.
5. Canal, destino y Fechas históricos no reinterpretados desde valores actuales.
6. Ausencia de Resultado no es fallo y consultar no crea lectura/confirmación.
7. Coincidencias/ausencia fundada/límites/impedimento diferenciados y respuesta protegida.
8. Trazabilidad sólo exigible, con límites y sin acceso de Usuario a Auditoria.
9. No envío, reintento, determinación de Resultados o agregado de CU-044.
10. Fuentes y guías coordinadas; contraste material cerrado §26.336 y revisión formal/global completada §26.337; fase En revisión previa a primera consolidación.

## 20. Cuestiones abiertas y estado funcional

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.338 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.336. Sin pendientes esenciales conocidos; esta fase se guarda antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste (estados de fases anteriores):**

**Primer contraste material 2026-10-23 (§26.335): dos ajustes pendientes.** Inspeccionados visualmente **DA-085 — Consultar comunicaciones.jpg** y estructuralmente **fav(9).xmi** frente a DA-085 y su guía. Coinciden **27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge y 14 guardas**. Nombres internos, tipos y marcadores de decisiones/convergencias, pertenencias, Documentation del diagrama y particiones, guardas y extremos semánticos/gráficos conformes. Documentation de 26 nodos conforme; **N27 — Fin carece de Documentation en el XMI**.

El recorrido visual distingue coincidencias, detalle solicitado, ausencia fundada y límites hacia N16 antes de revalidar. N22 reúne tres impedimentos; tres comunicaciones terminales llegan al mismo Fin. Las Actions conservan una entrada y una salida, con puentes que diferencian cruces y conexiones; sin bucles o sincronización impuestos. **N09 — Interpretar información conservada y alcance de las fuentes** muestra el nombre truncado con puntos suspensivos; ampliar la figura o ajustar el texto para mostrar completo el nombre canónico, sin abreviarlo o cambiarlo.

**Ajustes en Visual Paradigm:**

1. Incorporar a **N27 — Fin** la Documentation exacta de la fuente y guía:

> Finaliza con coincidencias y detalle solicitado, ausencia fundada, información limitada, límites de trazabilidad o impedimento comunicados, sin enviar o modificar comunicaciones, estados, Resultados o histórico.

2. Mostrar completo el nombre de **N09 — Interpretar información conservada y alcance de las fuentes** en la exportación visual.

No cambio funcional de fuente, numeración, conexiones o guardas. Fin se comprueba en XMI; no se pide mostrar su Documentation en la imagen. Tras corregir, contrastar nueva imagen y XMI. Contraste material todavía abierto; revisión formal/global y primera consolidación pendientes. Los cuatro documentos conservan **0.1 — En elaboración**. Futura vista CU y contraste independientes; sin DS reservado.

**Contraste material cerrado 2026-10-23 (§26.336):** inspeccionados visualmente **DA-085 — Consultar comunicaciones(1).jpg** y estructuralmente **fav(10).xmi** frente a fuente y guía. Resueltos los dos ajustes de §26.335: N09 muestra completo **Interpretar información conservada y alcance de las fuentes** y N27 — Fin incorpora exactamente la Documentation canónica, comprobada en XMI sin exigir visibilidad en imagen.

Coinciden **27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge y 14 guardas**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama/particiones y los 27 nodos, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales pendientes en Visual Paradigm.

La imagen permite seguir coincidencias, detalle solicitado, ausencia fundada y límites que confluyen en N16 antes de revalidar; N22 reúne tres impedimentos por separado. Tres comunicaciones terminales llegan al mismo Fin. Nombres completos, guardas legibles y cruces con puentes diferenciados de conexiones; Actions con una entrada y una salida, sin bucles o sincronización impuestos. El detalle no marca lectura/confirmación ni cambia estados o Resultados.

CU-086, DA-085 y ambas guías mantienen **0.1 — En elaboración**. Siguiente fase: revisión formal de CU-000 §25 / DA-000 §19 y global conforme a ARQ-000 §21.18, con fase En revisión guardada antes de primera consolidación. Futura materialización de vista CU y su contraste permanecen independientes; no acreditados por el DA. Sin DS adicional reservado.

**0.1 — En elaboración.** Contraste material cerrado (§26.336), sin diferencias pendientes en Visual Paradigm. Revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y primera consolidación pendientes; esta última requiere fase En revisión guardada. Futura vista CU y contraste independientes.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: objetivo de consulta y Usuario canónico; identidad, función, destinatario y autorización diferenciados; sin información histórica o proveedor como Actor. |
| 7–10 | Conforme | CU §§2–3/17: búsqueda y detalle son modalidades del mismo objetivo, distintas de realizar intento CU-040 y agregado CU-044; sin CU por filtro o destinatario. |
| 11–17 | Conforme | CU §§5–10: disparador y precondiciones coherentes, controles durante el flujo; seis alternativas, cinco excepciones y postcondiciones de coincidencias/detalle, ausencia fundada, límites e impedimento. |
| 18–21 | Conforme | RF-NOT-008/RN-NOT-012 nucleares; RF-NOT-001/002/005/007 y reglas NOT responsables; DOM-003 §10.11 mantiene relaciones y significado. No se atribuye búsqueda completa a PRC-014. |
| 22–25 | Conforme | CU §§11–16: histórico independiente de Auditoria y consulta administrativa exclusiva; respuesta de consulta distinta de envío, lectura, confirmación o Resultado individual; trazabilidad sin duplicar fuentes completas. |
| 26 | Conforme | CU §17 separa relación funcional de UML; consulta previa o datos compartidos no imponen dependencia de ejecución. |
| 27–28 | No aplicable | Sin include/extend confirmados ni necesarios; no se añaden por navegación, filtros o secuencia. |
| 29–34 | Conforme | Sin relaciones ornamentales, tecnología, interfaz o proveedor impuestos. Antecedentes sólo apoyo y selección §26.333; fuente activa comprensible sin acudir a históricos. |
| 35–39 | Conforme | CU §18 evalúa futura vista temática, justifica DA por controles/alternativas y descarta por ahora DS por falta de colaboración temporal adicional definida; no transforma cada paso textual en elemento UML. |
| 40–42 | Conforme en alcance documental | Actor Usuario, Use Case y Association con extremos/Documentation cotejados con guía. Reutilización y contraste material de futura vista CU pendientes explícitos, no acreditados por XMI del DA. |
| 43 | No aplicable | CU nuevo que prepara su primera consolidación; no modificación de caso consolidado con impacto en derivados anteriores. |
| 44–48 | Conforme | Nombres, identificadores, términos, referencias, índices y fase documental coordinados. Sin cuestiones esenciales conocidas en el alcance revisado; identidad y trazabilidad conservadas para evolución. |

**Balance:** 48 criterios, 45 conformes y tres no aplicables (27/28/43).

**Fuentes contrastadas:** RF-NOT-008/RN-NOT-012, RF-NOT-001/002/005/007 y RN-NOT-001/002/005/007/009/010/011; RN-SEG-001 y RN-AUD-001/002/003; DOM-003 §10.11. Fronteras CU-040/CU-044 contrastadas en selección §26.333: ejecución e información agregada distintas de búsqueda/detalle. No se atribuye a PRC-014 un procedimiento de consulta general previamente documentado, ni se declara lectura integral de todos los históricos. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin nuevas RN/RF o consolidación global de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos y escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios revisados: autorización insuficiente, criterio o referencia inadmisible, búsqueda con/sin coincidencias, detalle directo, consulta sin detalle, Notificacion sin destinatarios, ausencia de Resultado, distintos estados/Resultados por destinatario, recuperación o histórico insuficiente, cambio esencial antes de respuesta y trazabilidad exigible/no exigible/insuficiente. Sin contradicción esencial conocida; no revisión universal de enlaces históricos o externos ajenos al conjunto.

**Revisión formal y global 2026-10-23 (§26.337):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.336; no se requieren cambios de nombres, Documentation, guardas o conexiones.

CU-086, DA-085 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-23 (§26.338):** CU-086, DA-085 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.337), contraste material cerrado (§26.336) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Usuario** bajo autorización efectiva de actuación, ámbito y contenido. Búsqueda, detalle e histórico funcional conservado de comunicaciones, con coincidencias, ausencia fundada, información limitada e impedimentos diferenciados. Se mantienen **27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge y 14 guardas**. Sin cambios de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado con imagen corregida y fav(10).xmi, incluida Documentation de Fin.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. Consultar no envía, reintenta, determina nuevos Resultados, cambia estados o registra lectura/confirmación. No ejecuta agregado CU-044, estadísticas entre Notificaciones o acceso obligatorio a proveedores. El histórico conserva canal, destino y contexto conocidos sin reconstrucción desde condiciones actuales; Auditoria sigue consultable exclusivamente por Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RF-NOT-008, RN-NOT-012, RF-NOT-001/002/005/007, RN-NOT-001/002/005/007/009/010/011, RN-SEG-001, RN-AUD-001/002/003 y DOM-003 §10.11 permanecen compatibles; fronteras CU-040/CU-044 preservadas. Búsqueda y acceso directo a detalle sirven al mismo objetivo y no implican navegación obligatoria. Autorización cubre contenido y detalle; coincidencia no concede acceso universal. Notificacion sin destinatarios puede seguir consultable; estado general, individual, intento y Resultado opcional conservan significado. Ausencia de Resultado no implica fallo y consulta vacía exige base suficiente. Límites de recuperación, histórico y trazabilidad explícitos sin hechos ficticios o información protegida; respuesta revalidada. Sin contradicción esencial conocida; cabeceras, índices, guías y fuente coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.


## Revisión acotada de ámbito — 2026-11-19

Se revisan autorización, ámbito de Empresa, separación de Persona y límites de gestión. Precisión compatible del alcance ya autorizado: se conserva Consolidado. No cambian actor, objetivo, flujos ni Documentation UML; no se afirma un nuevo contraste material. La revisión no equivale al cierre global del bloque. Las vistas agrupadas mantienen sus identidades y asociaciones.
