# CU-094 — Validar la capacitación de un Instructor para una actividad

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-094 — Validar la capacitación de un Instructor para una actividad |
| **Identificador** | CU-094 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-26 |
| **Última revisión** | 2026-10-26 |
| **Descripción** | Permite al Gestor autorizado comprobar la capacitación de un Instructor identificado para una actividad, función y referencia temporal concretas, interpretando condiciones exigibles y alternativas admitidas a partir de hechos y acreditaciones utilizables, sin crear evidencia, asignaciones o habilitaciones generales. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · PRC-011/013 · CU-011/013/046/047/091/092/093 · DA-010/012/019 · DS-010/016 · CU-094 · DA-093 · DS-021 |
| **Dependencias** | RF-INS-002 · RN-INS-002/003/004/005 · RN-REC-002 · RN-SEG-001 · RN-AUD-001/002/003 · fuentes normativas, documentales y temporales aplicables |
| **Palabras clave** | Instructor, capacitación, actividad, vigencia, condiciones, alternativas, acreditación, fundamento, límites |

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
- [18. Representación UML y contraste de precedentes](#18-representación-uml-y-contraste-de-precedentes)
- [19. Criterios de aceptación](#19-criterios-de-aceptación)
- [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)
- [21. Incorporación del diagrama de secuencia](#21-incorporación-del-diagrama-de-secuencia)
- [22. Revisión formal y global](#22-revisión-formal-y-global)

---

## 1. Propósito

Comprobar con fundamento si un Instructor satisface la capacitación exigible para una actividad y función concretas en el contexto y momento pertinentes, sin realizar su asignación ni gestionar nuevas acreditaciones.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-03-alumnos-instructores |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Requisito nuclear | RF-INS-002 |
| Reglas nucleares | RN-INS-002/003/004/005 |
| Procesos contextuales | PRC-011 y PRC-013; sin nuevo PRC |
| Resultado | Cumplimiento sustentado, incumplimiento decisivo o validación limitada; impedimento y límites de conservación diferenciados |

Selección §26.382; desarrollo §26.383. RF-INS-002 sustenta comprobación especializada; no se declara cerrada la gestión integral de información profesional.

## 3. Alcance

Un Instructor inequívocamente identificado, una actividad concreta identificable, función que desempeñaría, Empresa/ámbito y referencia temporal interpretables. La existencia de Persona, Instructor, especialidad, participación, título o asignación previa no concede capacidad universal. Una capacitación válida para otra actividad, función, ámbito o momento no se traslada automáticamente. No se equipara titulación formativa de Alumno con capacitación profesional docente.

El Sistema identifica las condiciones realmente exigibles y su combinación según fuentes: titulación, habilitación, certificación, autorización profesional, vigencia, Titulo, Practica, Tipo, actividad, ámbito, Normativa u otras cuando procedan. No son una lista de atributos obligatorios ni se impone un catálogo cerrado. Las reglas pueden exigir condiciones acumulativas o admitir alternativas/equivalencias válidas; no se inventa su composición, prioridad o suficiencia. Una equivalencia o reconocimiento sólo se utiliza si ya resulta válido en ese contexto; este caso no lo concede.

Se determinan los momentos en que debe cumplirse cada condición. La Fecha de consulta no sustituye el momento exigible de la actividad y tampoco se impone vigencia durante todo intervalo en cualquier supuesto. Si el alcance temporal esencial no se puede interpretar, hay impedimento; si se conoce la pregunta pero faltan hechos para alguna vigencia, hay limitación de evaluación. Condiciones actuales no reescriben lo que se exigió o acreditó en hechos históricos.

Aplicabilidad antes de recuperar hechos protegidos. Sólo para condiciones aplicables se consultan hechos y acreditaciones ya utilizables, con sujeto, procedencia, validez, vigencia y ámbito pertinentes. No aplicable no es prueba de cumplimiento; aplicabilidad desconocida no equivale a no exigencia. Falta de evidencia/acreditación, pendiente, fallo de recuperación, incoherencia o acceso parcial se conservan como límites, sin convertirlos automáticamente en incumplimiento material. No se gestiona su aportación, subsanación, reconocimiento o acreditación mediante este recorrido: CU-013/PRC-013 conserva esa responsabilidad.

La valoración conjunta establece si existe fundamento suficiente para la capacitación exigible considerando todas las condiciones necesarias y alternativas admitidas; cumplir un requisito aislado no basta. Una vía alternativa íntegramente válida puede sustentar la conclusión aunque otra vía no utilizada esté limitada, siempre que el resto de condiciones comunes y cobertura sean suficientes. Si no se sustenta cumplimiento, sólo se afirma incumplimiento cuando existe fundamento decisivo según reglas y alternativas pertinentes; un documento caducado o un dato desfavorable no invalida automáticamente otra vía admitida. Sin conclusión positiva suficiente ni incumplimiento decisivo se responde con validación limitada/indeterminada. Cero condiciones conocidas, una clasificación o un expediente vacío no prueban capacitación ni su ausencia.

La respuesta limita conclusión, fundamento, Instructor, actividad, función, ámbito y referencia temporal. No constituye una habilitación general o perpetua, expedición de título, reconocimiento de autoridad, disponibilidad temporal, compatibilidad global, selección o asignación válida. El proceso originador conserva sus controles y revalidación vigentes antes de actuar. Una consulta de alcance menor no certifica el resto de actividades, funciones o periodos.

Fuera: alta/modificación de Persona/Instructor, mantenimiento de ficha profesional, expedición o renovación de acreditaciones/títulos, nueva evidencia, cambios de Documento/Enlace, Normativa o Configuracion, Roles/Permisos, reserva, asignación, participación, asistencia, realización o retribución. Capacitación profesional distinta de autorización de acceso al Sistema. No clase Capacitacion, atributo capacitado universal, expediente técnico, registro/instantánea por consulta, requisitos profesionales, fórmulas, equivalencias o normas externas inventados. Esta unidad no declara verificada legislación profesional externa ni amplía el catálogo oficial de titulaciones.

## 4. Actores

Gestor canónico según CU-000 §9.5 bis, con facultad específica sobre Instructor, actividad, contexto, información y respuesta. No acceso universal por función, propiedad o identidad. Instructor es sujeto; no autoservicio o Actor interactivo confirmado. Organismos, evaluadores y fuentes de evidencia no intervienen necesariamente en esta consulta.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita validar capacitación de un Instructor para una actividad/función identificables, independientemente o desde un contexto que necesite esa comprobación antes de actuar.

## 6. Precondiciones

1. Identidad de acceso y contexto de gestión identificables.
2. Referencias iniciales del Instructor, actividad y pregunta formulada.

No se exige capacitación conforme, evidencia completa, asignación previa o acreditación positiva como precondiciones. Autorización e interpretabilidad se comprueban en el flujo; datos faltantes de una condición se tratan como límites sin inventarlos.

## 7. Flujo principal

1. El Gestor solicita la validación de capacitación.
2. El Sistema determina contexto y autorización específica sobre consulta y referencias.
3. El Gestor precisa Instructor, actividad, función, Empresa/ámbito y alcance temporal; el Sistema resuelve su interpretación sin sustituir identidades.
4. Determina los momentos exigibles y las fuentes/condiciones pertinentes, su combinación y alternativas admitidas y los límites de cobertura.
5. Para cada condición potencial pendiente determina aplicabilidad, no aplicabilidad o incertidumbre antes de consultar hechos protegidos.
6. Para condición aplicable recupera hechos y acreditaciones existentes permitidos, comprueba si permiten valorar y determina cumplimiento o incumplimiento fundado de esa condición en contexto. Con insuficiencia conserva límites; A1/A2 mantienen las otras alternativas.
7. Relaciona condición, hechos, fundamento y límites antes de continuar, sin crear acreditación o registro persistente por iteración.
8. Fuera del recorrido interpreta conjuntamente condiciones y alternativas. Si puede sustentar capacitación exigible, la determina para el alcance; si no, sólo determina incumplimiento cuando resulta decisivo considerando las alternativas. En otro caso delimita validación limitada/indeterminada.
9. Revalida contexto, referencia temporal, fundamento y autorización y atiende conservación exigible.
10. Comunica validación, alcance, fundamento y límites permitidos, sin asignar Instructor, conceder habilitación o ejecutar otra actuación.

## 8. Flujos alternativos

**A1 — Condición no aplicable (paso 5):** identificarla y fundamentarla, sin recuperar sus hechos como aplicables o tratarla como prueba favorable/negativa; relacionar y continuar.

**A2 — Aplicabilidad/hechos/cobertura limitados (pasos 4–6):** mantener incertidumbre y seguir otras comprobaciones interpretables. Acreditación pendiente o insuficiente no equivale a incumplimiento material; necesidad de CU-013 queda delimitada sin ejecutarlo.

**A3 — Vía alternativa válida (paso 8):** utilizarla sólo si su composición, vigencia, condiciones comunes y cobertura permiten sustentar toda la pregunta. Las lagunas de otra vía no utilizada no se ocultan ni descartan universalmente la válida.

**A4 — Incumplimiento decisivo (paso 8):** debe estar sustentado según la combinación y alternativas responsables; no se infiere de un documento aislado o de mera falta de información. Conservar otros límites sin afirmar inexistencia universal de capacitación.

**A5 — Validación limitada (paso 8):** sin cumplimiento suficiente ni incumplimiento decisivo, comunicar lo conocido y lo no determinable. Conjunto desconocido o cero condiciones recorridas no acredita capacidad.

**A6 — Consulta desde otro objetivo:** devolver resultado identificable y permitido; selección, acreditación nueva y asignación conservan recorridos propios. Cambio esencial de sujeto, actividad, función o tiempo exige nueva delimitación, no bucle de reintento ni include/extend automático.

## 9. Excepciones

**E1 — Facultad insuficiente:** impedir sin revelar información protegida o atribuir falta de capacitación al Instructor.

**E2 — Identidad/contexto/tiempo esenciales no interpretables:** comunicar impedimento sin inventar una actividad, Instructor o referencia alternativos.

**E3 — Fuentes no recuperadas, insuficientes o incoherentes:** delimitar condición/cobertura; no certificar cumplimiento o incumplimiento ficticios. Las otras comprobaciones interpretables conservan su valor, incluidas alternativas realmente admitidas.

**E4 — Respuesta sin vigencia o autorización suficiente:** impedir presentación como actual/permitida, sin repetir automáticamente o revelar información excluida.

**E5 — Conservación exigible parcial/fallida/indeterminada:** comunicar resultado material conocido y límites de conservación, sin cierre íntegro ficticio ni recalcular capacitación como incumplida. No reversión, nuevo registro universal o recepción acreditada supuestos.

## 10. Postcondiciones

**Cumplimiento sustentado:** capacitación suficientemente fundada para Instructor, actividad, función, ámbito y referencia temporal, con límites pertinentes explícitos. No se ha asignado ni concedido habilitación general.

**Incumplimiento decisivo:** causa y alcance sustentados considerando condiciones y alternativas, sin negar otras capacitaciones o contextos.

**Validación limitada:** hechos conocidos y lagunas sin conclusión material ficticia. **Conservación limitada:** resultado material diferenciado de obligaciones de conservación no satisfechas o indeterminadas. **Impedimento:** motivo permitido sin atribuir incumplimiento profesional. Participaciones, acreditaciones y fuentes permanecen sin modificar.

## 11. Reglas de negocio relacionadas

RN-INS-002/003/004/005 nucleares: capacidad no universal, comprobación previa, vigencia y alcance. RN-REC-002 preserva naturaleza y función del Instructor como posible Recurso. RN-SEG-001 limita actuación/información; RN-AUD-001/002/003 conserva trazabilidad aplicable sin sustituir histórico o dar acceso a Auditoria. Las condiciones documentales, temporales y normativas mantienen sus fuentes, sin reescribirlas aquí.

## 12. Requisitos funcionales relacionados

RF-INS-002 sustenta el objetivo; RF-INS-001 registra participación y no la sustituye. Requisitos DOC de acreditación y conservación aportan hechos utilizables dentro de sus condiciones, sin nuevo Resultado de acreditación producido por esta consulta. RF de asignación, disponibilidad y compatibilidad mantienen sus fronteras. No RF/RN nuevos equivalentes ni exigencias profesionales concretas sin fuente suficiente.

## 13. Procesos relacionados

PRC-011 utiliza condiciones especializadas al asignar; PRC-013 y CU-013 gestionan acreditación. Este objetivo devuelve la comprobación contextual sin ejecutar íntegramente esos procesos, reservar Instructor o corregir evidencias. Sin nuevo PRC o cierre global de gestión de capacitación.

## 14. Auditoría y trazabilidad

Relacionar Instructor, actividad, función, ámbito, momentos exigibles, condiciones/fuentes, hechos/acreditaciones utilizados, alternativas consideradas, conclusión y límites en la medida exigible. No imponer nuevo registro, instantánea íntegra o Auditoria por consulta/iteración. Histórico funcional independiente de Auditoria; sólo Administrador del Sistema puede consultar ésta. Acceso ordinario a fundamento no equivale a acceso de Auditoria.

## 15. Comunicaciones y resultados

Respuesta directa al Gestor o retorno permitido al contexto originador: cumplimiento, incumplimiento decisivo o límites, siempre acotados; impedimento y conservación limitada diferenciados. No se generan Notificaciones o comunicaciones externas obligatorias. Emisión no acredita recepción y validación no garantiza condiciones futuras.

## 16. Conceptos del dominio relacionados

Persona/Instructor, identidad profesional, capacitación, actividad y función, Titulo, Practica, Tipo, Normativa, Fecha pertinente, evidencia/acreditación utilizable y fundamento. DOM-003 §§5.5–5.7 conserva identidad y participaciones diferentes; Recurso contextual no sustituye reglas del Instructor. No clases nuevas por los nombres del objetivo o responsabilidades del futuro DS; Tipo sigue jerárquico/extensible.

## 17. Relaciones con otros casos de uso

CU-011 asigna y revalida condiciones vigentes; CU-013 acredita evidencia; CU-046/047 registra participación; CU-091 disponibilidad, CU-092 compatibilidad y CU-093 procedencia retributiva. Ninguno se ejecuta por consultar capacitación y ninguno queda globalmente satisfecho por una respuesta positiva. No include/extend confirmados. Documento externo con enlace estable conserva criterio §26.322, sin modificación o actuación automática.

## 18. Representación UML y contraste de precedentes

| Precedente | Frontera o patrón pertinente | Aplicación en esta unidad |
| --- | --- | --- |
| CU-011, flujo principal; DA-010 §§9.3–9.4 | Naturaleza/adecuación, disponibilidad, compatibilidad, comprobaciones especializadas y revalidación antes de asignar | Comprobar sólo capacitación sin búsqueda de candidatos, selección o consolidación de asignación |
| CU-013 §§1–3; DA-012 §§1–2 | Acreditación transversal de requisito, evidencia, suficiencia e histórico; decisión del proceso utilizador separada | Consultar hechos/acreditaciones utilizables sin aportar, renovar o acreditar evidencia nueva |
| DS-010 §5.4 | Condiciones del recurso aporta capacitación/vigencia sin decidir disponibilidad, selección o asignación | Delimitar la comprobación especializada y su respuesta frente al proceso originador |
| DS-016 §§1–3 | Condiciones/aplicabilidad antes de hechos, fundamento por iteración y síntesis fuera del bucle | Fundamentar colaboración conceptual de condiciones exigibles, hechos existentes y valoración conjunta, sin copiar situación académica o participantes por entidad |

Selección §26.382 y ampliación documental de DS-016 al desarrollar; contraste acotado de fuentes canónicas, sin nueva inspección visual/XMI de los modelos previos. H4-RAD-004 y H4-MAN-004 del Inventario-Fuentes-Historicas separan clasificación/especialidad, capacitación, función e intervención; no proporcionan por sí solos catálogo vigente de requisitos o habilitaciones.

**DA justificado:** aplicabilidad y hechos por condición, fundamento antes de repetir, vigencia en momentos exigibles y valoración conjunta de condiciones/alternativas, además de límites, impedimentos y conservación. Sin concurrencia real o Fork/Join requeridos.

**DS complementario justificado conforme a DS-000 §§5/6.1:** aportará quién determina condiciones exigibles, combinaciones y momentos; quién devuelve hechos/acreditaciones existentes pertinentes sólo tras fijar aplicabilidad; y quién integra comprobaciones, alternativas y límites antes de devolver una validación acotada al contexto originador. El orden y responsabilidad permiten distinguir consulta de acreditaciones existentes de ejecutar CU-013/PRC-013 y validación especializada de asignar CU-011. DS-010 §5.4 y DS-016 §§1–3 respaldan estas fronteras y colaboración conceptual; no se crea una lifeline por Instructor, Documento o requisito ni se presuponen servicios, organismos externos o clases. No es justificación por mera existencia de bucle/DA o por correspondencia numérica. DS-021 desarrolla esa colaboración (§26.385), con contraste material cerrado (§26.386) y revisión formal/global completada (§26.387).

**Vista CU:** futura vista temática útil, con reutilización del Actor Gestor y del Use Case; no UCD individual obligatorio. Inicio desde asignación o necesidad de acreditación no establece include/extend automáticamente.

**Use Case — Name:** Validar la capacitación de un Instructor para una actividad

**Documentation exacta:**

> Permite al Gestor autorizado comprobar la capacitación de un Instructor identificado para una actividad, función y referencia temporal concretas, interpretando condiciones exigibles y alternativas admitidas a partir de hechos y acreditaciones utilizables, sin crear evidencia, asignaciones o habilitaciones generales.

**Association Gestor — Use Case, sin nombre — Documentation exacta:**

> El Gestor solicita validar la capacitación de un Instructor para una actividad, precisa función, contexto y alcance temporal y recibe la conclusión, fundamento y límites permitidos, sin asignar al Instructor o gestionar una nueva acreditación.

## 19. Criterios de aceptación

1. Gestor con facultad específica sobre consulta y referencias; Instructor no recibe permiso por ser sujeto profesional.
2. Instructor, actividad, función, Empresa/ámbito y referencia temporal esenciales interpretables sin sustitución o hechos fabricados.
3. Condición general de Instructor, especialidad, título o participación previa no acredita capacitación universal.
4. Condiciones y sus combinaciones proceden de fuentes responsables sin imponer lista cerrada o todas las condiciones acumulativas.
5. Equivalencia o reconocimiento se utiliza sólo si ya resulta válido; no se concede en esta consulta.
6. Momento de vigencia corresponde al exigible, sin sustituirlo por Fecha de consulta o periodo universal inventado.
7. Aplicabilidad se fija antes de recuperar hechos protegidos de la condición.
8. No aplicable no es incumplimiento ni prueba favorable; aplicabilidad desconocida conserva límite.
9. Hechos y acreditaciones existentes se comprueban por sujeto/contexto, validez, vigencia y suficiencia, sin crear nueva acreditación.
10. Acreditación pendiente, recuperación fallida, incoherencia y acceso parcial no se convierten automáticamente en incumplimiento material.
11. Fundamento por condición se relaciona antes de repetir y valoración conjunta queda fuera del bucle.
12. Cumplimiento exige todas las condiciones necesarias o una vía íntegra admitida con condiciones comunes y cobertura suficientes.
13. Una vía válida no se descarta por lagunas de otra no utilizada cuando las reglas permiten sustentar la conclusión.
14. Incumplimiento sólo si resulta decisivo conforme a fuentes y alternativas; un documento caducado aislado no basta universalmente.
15. Sin cumplimiento suficiente o incumplimiento decisivo se comunica resultado limitado/indeterminado; cero iteraciones no acredita ningún resultado material.
16. La respuesta se limita a Instructor, actividad, función, ámbito y referencia temporal; no habilitación general o perpetua.
17. Revalidación de contexto, vigencia y autorización antes de respuesta; no garantía futura o reintento automático.
18. Conservación sólo exigible, sin registro universal; sus límites no cambian el cumplimiento material conocido.
19. La consulta no ejecuta CU-013 ni asigna Instructor, crea participación/retribución o cambia fuentes y permisos de acceso.
20. Histórico funcional independiente de Auditoria; consulta de ésta sólo Administrador del Sistema y emisión distinta de recepción.

## 20. Cuestiones abiertas y estado funcional

**Contraste material cerrado 2026-10-26 (§26.384):** inspeccionados visualmente **DA-093 — Validar la capacitación de un Instructor para una actividad.jpg** y estructuralmente **fav(1).xmi** de esta aportación. Coinciden **38 nodos, dos particiones, 47 flujos, nueve decisiones, cinco Merge y 19 guardas**. Nombres, tipos/marcadores, pertenencias, Documentation del diagrama, ambas particiones y todos los nodos —incluido Fin—, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

La imagen permite seguir Inicio en Gestor, solicitud, autorización y precisión de Instructor/actividad/alcance, momentos exigibles y condiciones/alternativas antes del recorrido. Bucle por condiciones a la derecha y valoración conjunta fuera de él. La decisión de aplicabilidad conserva aplicable/no aplicable/indeterminada; sólo aplicable recupera hechos y acreditaciones utilizables. Valoración, no aplicabilidad e incertidumbre convergen antes de relacionar fundamento; esa Action vuelve al Merge de entrada a la siguiente condición. La síntesis comprueba capacitación sustentada antes de incumplimiento decisivo; una condición aislada no se representa como habilitación o veto universal de alternativas.

Cumplimiento, incumplimiento decisivo y validación limitada convergen antes de revalidar. Tres impedimentos se reúnen en su Merge propio; tres comunicaciones terminales llegan al mismo Fin. Nombres completos y guardas legibles, con cruces iniciales diferenciados mediante puentes. Actions con una entrada y una salida; decisión de aplicabilidad de tres alternativas y otras ocho binarias, cinco Merge de alternativas sin sincronización. Todos los nodos alcanzables y con recorrido hasta Fin; sin Fork/Join o reintento automático. Fin tiene Documentation exacta comprobada en XMI sin exigir visibilidad en imagen.

CU-094, DA-093 y ambas guías mantienen **0.1 — En elaboración**. El próximo paso es desarrollar el **DS complementario ya justificado en §26.383**, sobre el recorrido DA contrastado y las fronteras con CU-013/acreditación y CU-011/asignación; todavía sin identificador DS reservado. Revisión formal/global completa de la unidad y primera consolidación posteriores, con fase En revisión guardada requerida. Futura materialización/contraste de vista CU independientes. No se declara todavía Consolidado ni construida la interacción de secuencia. Sin cambios de comportamiento o Documentation canónica, ni modificación de los archivos aportados.

Evidencia: imagen libfile_66f3ad4408c48191ba440c08fb330ced; XMI libfile_9ad63c855cf8819186b2236f50bd8bfa, SHA-256 14ddb524526a475fb805eaa24c19e0dad592e0d6b9342aac24e31df3707142da. El nombre fav(1).xmi identifica esta aportación concreta, sin confundir exportaciones anteriores con el mismo nombre.

**1.0 — Consolidado.** Primera consolidación de CU-094/DA-093/DS-021 y guías DA/DS (§26.388), tras fase 0.1 En revisión guardada (§26.387), contrastes materiales cerrados (§26.384/386) y comprobación global final. Sin pendientes esenciales conocidos del alcance consolidado; futura vista CU independiente.

Ausencia de una fuente o hecho imprescindible durante ejecución se expresa como límite y no se suple con regla inventada. Contraste DA cerrado en §26.384; DS-021 y guía creados en §26.385, con construcción/contraste y revisión formal/global completa de la unidad pendientes. DC-031 pausado.


## 21. Incorporación del diagrama de secuencia

**Inicio 2026-10-26 (§26.385):** DS-021 — Validar la capacitación de un Instructor para una actividad y su guía **0.1 — En elaboración**, sobre CU-094 y DA-093 materialmente cerrado. Cinco participantes, 39 mensajes: 19 síncronos —17 entre participantes y dos self-messages— y 20 replies; seis combined fragments —cinco alt y un loop— y doce operandos/guardas. Momentos exigibles antes de condiciones; aplicabilidad antes de hechos/acreditaciones existentes; fundamento por condición dentro del loop y valoración conjunta fuera. Revalidación y conservación exigible antes de respuesta; cuatro replies terminales alternativos a una solicitud inicial. Construcción/contraste y revisión formal/global de la unidad pendientes. DA conserva 38 nodos, 47 flujos y 19 guardas sin cambios; futura vista CU independiente.

[DS-021](../../07-diseno/DS-diagramas-secuencia/DS-021-Validar-la-capacitacion-de-un-Instructor-para-una-actividad.md) · Guía DS (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-secuencia/DS-021-Implementacion-Visual-Paradigm.md`).

| Fuente CU/DA | Colaboración de DS-021 |
| --- | --- |
| CU-094 §§4–7; DA-093 N02–N07 | Solicitud, autorización y precisión del Gestor; delimitar Instructor/contexto y devolver alcance |
| DA-093 N08–N09 | Determinar y devolver momentos exigibles; identificar condiciones/alternativas y devolver cobertura |
| DA-093 N10–N13 | Recorrer condiciones y devolver aplicabilidad/fundamento antes de consultar hechos |
| DA-093 N14–N20 | Consultar hechos/acreditaciones sólo en aplicable; valorar condición o delimitar incertidumbre; no aplicable/indeterminada con fundamento |
| DA-093 N21 → N10 | Relacionar condición, fundamento y límites y reply dentro del loop, después del alt, antes de repetir |
| DA-093 N22–N28 | Interpretar conjuntamente y devolver cumplimiento, incumplimiento decisivo o límites, fuera del loop |
| DA-093 N29–N34 | Revalidar; atender conservación y responder al Gestor. Resultado y límites de conservación son contenidos del mismo intercambio, sin alt artificial adicional |
| DA-093 N35–N37 | Atender motivo permitido y responder impedimento inicial, contextual o sobrevenido |

No conversión uno a uno de nodos en mensajes. La capacitación sustentada requiere condiciones comunes y vía íntegra admitida o conjunto necesario suficientemente comprobado. Un dato desfavorable sólo es decisivo según sus fuentes y alternativas; desconocimiento o acreditación pendiente no significan incumplimiento. Ningún intercambio aporta, renueva o reconoce evidencia: la consulta de resultados existentes mantiene frontera con CU-013/PRC-013. La validación tampoco ejecuta asignación CU-011/PRC-011.

**Contraste material cerrado 2026-10-26 (§26.386):** inspeccionados visualmente **DS-021 — Validar la capacitación de un Instructor para una actividad.jpg** y estructuralmente **fav(2).xmi** de esta aportación. Conformes **cinco participantes, 39 mensajes —19 síncronos, incluidos dos self-messages, y 20 replies—, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Nombres, tipos de mensaje, extremos, Documentation del diagrama, participantes, mensajes, fragmentos y operandos, guardas, jerarquía, pertenencia de ambos eventos y orden vertical conformes. Replies con extremos inversos a sus solicitudes; cuatro respuestas terminales alternativas a la misma solicitud inicial. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

La imagen confirma precisión del Gestor, momentos exigibles y condiciones/alternativas antes del recorrido, aplicabilidad antes de consultar hechos y acreditaciones existentes y Hechos interpretables sólo dentro de [aplicable]. Relacionar condición, fundamento y límites y su reply están dentro del loop después del alt; valoración conjunta y revalidación están fuera. M30 — Informar validación, fundamento y límites es Reply Message hacia Gestor, como respuesta a M01. M33, M36 y M39 son las otras respuestas terminales alternativas. Conservación exigible y sus límites no alteran por sí solos la capacitación material. Activaciones automáticas aceptadas como presentación conceptual, sin número fijo o ajustes imposibles exigidos. La Interaction no exporta Documentation independiente en esta aportación, sin atribuir una omisión editable; la del diagrama está comprobada.

CU-094, DA-093, DS-021 y sus guías mantienen **0.1 — En elaboración**. Ambos contrastes materiales cerrados: DA-093 §26.384 y DS-021 §26.386. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 / DS-000 §17 y global ARQ-000 §21.18 de la unidad, con fase En revisión guardada antes de primera consolidación. Futura vista CU independiente. Sin cambios de comportamiento o Documentation canónica ni modificación de los archivos aportados.

Evidencia: imagen libfile_9cc314f587dc8191942defa1f8d40091; XMI libfile_63848d3166988191a967f34482a46b4f, SHA-256 1a1c75735d825bc3ca5ca55263035648bb2d9659a16f0f03fd931a64a7e8f5a4. fav(2).xmi identifica esta aportación concreta, sin confundir exportaciones anteriores con igual nombre.

## 22. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: objetivo contextual reconocible; Gestor canónico con facultad específica. Instructor es sujeto, no Actor automático; capacitación profesional distinta de Rol/Permiso. |
| 7–10 | Conforme | CU §3: un Instructor, actividad, función, Empresa/ámbito y tiempo. No mantenimiento profesional integral, disponibilidad, compatibilidad, asignación o acreditación nueva. |
| 11–17 | Conforme | CU §§5–10: referencias iniciales sin capacitación positiva como precondición; diez pasos, seis alternativas y cinco excepciones. Cumplimiento sustentado, incumplimiento decisivo, límites e impedimento diferenciados. |
| 18–21 | Conforme | RF-INS-002 y RN-INS-002/003/004/005 directos; RN-REC-002 y DOM-003 §§5.5–5.7 conservan naturaleza, contexto y participaciones. PRC-011/013 contextuales, sin nuevo proceso. |
| 22–25 | Conforme | CU §§14–15: fundamento exigible sin registro universal; histórico independiente de Auditoria y consulta de ésta sólo Administrador. Respuesta permitida no acredita recepción; referencias sin duplicación íntegra. |
| 26 | Conforme | CU §17: relación funcional con asignación/acreditación no implica ejecución ni relación UML. |
| 27–28 | No aplicable | Sin include/extend confirmados; comprobación previa o retorno a contexto originador no los justifica. |
| 29–34 | Conforme | Sin relaciones ornamentales o implementación. CU §18 y selección §26.382 conservan precedentes e históricos como contraste, sin importar sus identificadores/modelos ni exigirlos para comprender el caso. |
| 35–39 | Conforme | Vista CU temática futura evaluada; DA-093 justificado por recorrido y DS-021 por colaboración temporal de condiciones, hechos y valoración. Sin transformación uno a uno obligatoria. |
| 40–42 | Conforme en alcance documental | Actor, Use Case, Association, extremos y Documentation cotejados con guía CU. Reutilización prevista sin duplicados; materialización de futura vista temática pendiente de forma independiente. |
| 43 | No aplicable | Primera revisión de caso nuevo; sin cambio de comportamiento de casos consolidados o sus derivados. |
| 44–48 | Conforme | Índices/rutas coordinados, nomenclatura y estado 0.1 En revisión previos a primera 1.0. Sin pendientes esenciales conocidos del alcance; condiciones faltantes en ejecución producen límites, sin reglas inventadas. |

**Balance:** 45 conformes y tres no aplicables de 48; alcance documental expreso para futura vista CU.

**Fuentes y alcance:** RF-INS-002, RN-INS-002/003/004/005 y DOM-003 §§5.5–5.7 contrastados en sus textos vigentes; RN-REC-002 conserva naturaleza/función de Instructor como posible Recurso. CU-011, flujo principal pasos 12/16, y PRC-011 mantienen comprobación especializada y revalidación antes de asignar; CU-013/PRC-013 conserva aportación/acreditación nueva. RN-SEG-001 y RN-AUD-001/002/003 preservan autorización y trazabilidad, sin consulta de Auditoria por Gestor. Precedentes e históricos contrastados en §26.382/383: DA-010/012/019 y DS-010/016; DS-020 sólo como precedente operativo de guía/replies, sin importar sus reglas de disponibilidad. Contraste acotado, sin nueva revisión material de modelos anteriores. CU-091/092/093 mantienen disponibilidad, compatibilidad y procedencia retributiva independientes. NOM-001 §14.4, NOM-002/004 y especialmente NOM-004 §§10.3–10.4 aplicables. Sin nueva normativa profesional externa, equivalencias, catálogos Tipo, RF/RN/PRC, clases o atributos. No se certifica legislación externa ni capacitación real de una persona concreta.

**Revisión global ARQ-000 §21.18 — 17 aspectos:**

| Aspecto | Dictamen y evidencia |
| --- | --- |
| Propósito | Conforme: Validación contextual de capacitación sin conceder habilitación ni asignar. |
| Alcance | Conforme: Un Instructor, actividad, función, Empresa/ámbito y referencia temporal; alternativas según fuentes responsables. |
| Estructura | Conforme: Cabeceras completas, índices y fuentes/guías físicamente separadas conforme a NOM-004. |
| Coherencia interna | Conforme: Diez pasos, seis alternativas, cinco excepciones y resultados CU corresponden a DA/DS sin exigir igualdad de elementos. |
| Coherencia con otros documentos | Conforme: RF/RN/DOM conservan naturaleza profesional y fronteras de asignación/acreditación/participación. |
| Referencias | Conforme: Fuentes responsables y precedentes identificados, históricos sólo como apoyo; futura vista CU no declarada construida. |
| Enlaces y rutas relativas | Conforme: Anclas y enlaces locales de los seis documentos comprobados; carpetas CU-03 y DA02 y rama DS existentes. Sin certificación universal de enlaces históricos/externos. |
| Dependencias | Conforme: No se exige capacitación positiva, documentación completa o asignación previa; autorización/interpretabilidad se comprueban y carencias conservan límites. |
| Terminología | Conforme: Instructor, capacitación, función, condición, alternativa y acreditación con significado estable; por defecto distinto de exigencia obligatoria. |
| Pendientes | Conforme: Sin esenciales conocidos del alcance; vista CU temática y primera consolidación pendientes independientes. |
| Ejemplos y escenarios | Conforme: Vía alternativa válida con otra limitada, condición común incumplida, documento caducado no decisivo, cero condiciones, tiempo desconocido, acceso parcial y conservación limitada revisados. |
| Estado | Conforme: CU/DA/DS y guías DA/DS 0.1 En revisión; guía CU 0.1 En elaboración con revisión documental completada y futura vista pendiente. |
| Versión | Conforme: 0.1 anterior a primera 1.0, sin Consolidado anticipado. |
| Fecha de revisión | Conforme: 2026-10-26; fechas de creación preservadas. |
| Trazabilidad relevante | Conforme: Selección §26.382, desarrollo §26.383/385, cierres materiales §26.384/386 y revisión §26.387 relacionados. |
| Normas aplicables | Conforme: 48 criterios CU, 43 DA y 45 DS cubiertos por aplicabilidad; 20 comprobaciones CU §19 y guía autocontenida verificadas. |
| Estructura activa del repositorio | Conforme: Fuentes e implementaciones por tipo y grupo, índices coordinados; sin nuevos paquetes estructurales o implementación. |


**Revisión formal y global 2026-10-26 (§26.387):** CU-094: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-093: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**. DS-021: **45 criterios, 44 conformes y uno no aplicable (17)**. Veinte comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos del alcance.

CU-094, DA-093, DS-021 y guías DA/DS pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Contrastes materiales cerrados DA §26.384 y DS §26.386. Sin cambios de nombres, Documentation canónica, guardas, tipos o conexiones y sin nueva exportación requerida. Todavía no se declara Consolidado.

**Primera consolidación 2026-10-26 (§26.388):** CU-094, DA-093, DS-021 y guías DA/DS alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.387), contrastes materiales cerrados DA §26.384 / DS §26.386 y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). DS: 45 criterios, 44 conformes y uno no aplicable (17). Veinte comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos en el alcance consolidado.

La validación se limita a Instructor, actividad, función, Empresa/ámbito y referencia temporal interpretables. Condiciones, combinaciones, alternativas admitidas y momentos exigibles proceden de fuentes responsables. Aplicabilidad antes de consultar hechos/acreditaciones existentes, fundamento por condición antes de repetir y valoración conjunta fuera del bucle. Cumplimiento sustentado exige condiciones comunes y vía íntegra admitida o conjunto necesario suficientemente comprobado; una vía válida no se descarta automáticamente por lagunas de otra no utilizada. Incumplimiento sólo cuando resulta decisivo según fuentes y alternativas. Sin conclusión material suficientemente fundada se conserva validación limitada; cero condiciones o un expediente vacío no acreditan capacidad ni su ausencia.

DA conserva **38 nodos, dos particiones, 47 flujos, nueve decisiones, cinco Merge y 19 guardas**, incluida Documentation exacta de Fin comprobada en XMI. DS conserva **cinco participantes, 39 mensajes —19 síncronos, incluidos dos self-messages, y 20 replies—, seis fragmentos —cinco alt y un loop— y doce operandos/guardas**. Ambos eventos de mensajes y fragmentos anidados mantienen pertenencia y orden conformes; cuatro replies terminales alternativos responden a M01. Activaciones automáticas admitidas sin número fijo. Sin cambios adicionales de nombres, tipos, Documentation, guardas o conexiones; no nueva exportación requerida.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. La consolidación no concede habilitaciones, acredita evidencia nueva, asigna Instructor ni cierra su gestión profesional integral.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RF-INS-002, RN-INS-002/003/004/005 y DOM-003 §§5.5–5.7 mantienen capacitación contextual y vigencia en los momentos exigibles. RN-REC-002 conserva naturaleza del Instructor; condición profesional distinta de Actor, Rol, Permiso o capacidad universal. CU-011/PRC-011 mantienen comprobación especializada y revalidación antes de asignar; CU-013/PRC-013 conserva acreditación nueva. Disponibilidad CU-091, compatibilidad CU-092, participación y retribución CU-093 siguen independientes. Contraste histórico y de diagramas anteriores de §26.382/383 acotado, sin nueva revisión integral ni importación automática de modelos.

Comprobados escenarios de autorización inicial/final insuficiente, sujeto/actividad/tiempo esenciales no interpretables, aplicabilidad desconocida, condición no aplicable, hechos insuficientes/incoherentes, acceso parcial, vigencia distinta de Fecha de consulta, alternativas válidas con otras limitadas, condición común necesaria incumplida, documento caducado aislado no decisivo, cobertura desconocida, conjunto vacío y conservación parcial/fallida/indeterminada. No se inventan composiciones acumulativas, equivalencias, exigencias profesionales o reglas legales externas. Revalidación antes de respuesta; conservación sólo exigible y distinta del resultado material. Emisión no acredita recepción y consulta de Auditoria sólo por Administrador del Sistema, independiente del histórico funcional. Primera 1.0 conforme a NOM-001 §14.4; guías conforme a NOM-004 §§10.3–10.4, sin modificación del modelo material.
