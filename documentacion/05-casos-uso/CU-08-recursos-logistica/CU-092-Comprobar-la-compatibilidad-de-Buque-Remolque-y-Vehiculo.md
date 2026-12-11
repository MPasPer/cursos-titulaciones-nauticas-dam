# CU-092 — Comprobar la compatibilidad de Buque, Remolque y Vehiculo

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-092 — Comprobar la compatibilidad de Buque, Remolque y Vehiculo |
| **Identificador** | CU-092 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-25 |
| **Última revisión** | 2026-10-26 |
| **Descripción** | Permite al Gestor autorizado comprobar la compatibilidad de una combinación identificada de Buque, Remolque y Vehiculo para un propósito y alcance interpretables, contrastando separadamente ambas parejas y las condiciones del conjunto que procedan y comunicando conclusión, fundamento y límites sin asignar, reservar o realizar el transporte. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · CU-011/012/088/089/090/091 · PRC-011/012 · DS-010/011 · DA-011/090 · CU-092 · DA-091 |
| **Dependencias** | RF-REC-005 · RN-REC-008 · RN-REC-002/003/009 · RF-REC-001/002/006 · RN-SEG-001 · RN-AUD-001/002/003 · fuentes de condiciones y vigencias aplicables |
| **Palabras clave** | Buque, Remolque, Vehiculo, compatibilidad, combinación, aplicabilidad, fundamento, límites |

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
- [21. Revisión formal y global](#21-revisión-formal-y-global)

---

## 1. Propósito

Obtener una conclusión fundada sobre la compatibilidad de una combinación identificada para transporte, manteniendo diferenciadas ambas parejas, condiciones del conjunto y límites del alcance comprobado.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Requisito nuclear | RF-REC-005 |
| Regla nuclear | RN-REC-008 |
| Procesos contextuales | PRC-011 y PRC-012; sin nuevo PRC |
| Resultado | Compatibilidad, incompatibilidad o conclusión limitada del alcance; impedimento y límites de conservación diferenciados |

Selección §26.371 y desarrollo §26.372 del inventario lógico.

## 3. Alcance

Una combinación identificada y un propósito de transporte suficientemente precisado. El alcance ordinario comprende Buque–Remolque, Remolque–Vehiculo y las condiciones del conjunto que realmente correspondan. La referencia temporal se precisa cuando condiciona la vigencia de información o reglas; no se exige un Desplazamiento existente ni un intervalo artificial para cualquier comprobación.

Puede delimitarse expresamente una sola pareja como comprobación parcial del mismo objetivo. Sólo se exigirán las identidades pertinentes a ese alcance. Los bloques ajenos al alcance se identifican como no evaluados y no recuperan información protegida. Una conclusión favorable sobre la pareja no certifica el conjunto de tres elementos; se comunica siempre el alcance comprobado. No se amplía silenciosamente el objetivo por disponer de datos de otra pareja.

Buque–Remolque y Remolque–Vehiculo son compatibilidades independientes. Ninguna permite inferir la otra y no se crea una relación directa Buque–Vehiculo. Dos parejas favorables no permiten omitir las condiciones conjuntas que procedan. Las relaciones N:M siguen simples por defecto; no se introduce identidad, clase, tabla o registro universal de combinación.

Se determina aplicabilidad antes de recuperar información protegida. Dimensiones, pesos, capacidades, características técnicas, autorizaciones, Documento, mantenimiento y demás condiciones se consideran sólo cuando fuentes responsables y contexto lo requieran. No son un conjunto cerrado de atributos ni se inventan valores, fórmulas, tolerancias, unidades, límites legales o reglas de homologación. No se declara verificada normativa técnica externa mediante este documento.

Cada bloque distingue condiciones aplicables, no aplicables, fuera del alcance e indeterminadas; hechos conocidos, vigencia, contradicciones, cobertura y límites de acceso o recuperación. No aplicable no significa evidencia favorable, y desconocimiento de aplicabilidad no significa que no existan condiciones. La evaluación y su fundamento pueden expresar compatibilidad, incompatibilidad o límites, sin requerir un nodo de decisión por cada atributo o condición interna.

La síntesis sólo afirma compatibilidad si todas las condiciones necesarias del alcance solicitado están suficientemente sustentadas y son coherentes. Una causa suficiente permite afirmar incompatibilidad para ese alcance aunque otras condiciones sigan limitadas; esos límites permanecen visibles. Sin causa negativa suficiente ni cobertura positiva suficiente, el resultado es limitado o indeterminado. Falta de datos, cero condiciones conocidas, relación histórica, disponibilidad individual o uso pasado no prueban compatibilidad actual.

Fuera: búsqueda u optimización de combinaciones, edición de características o relaciones, alta de recursos, habilitación personal, validación integral de legalidad del transporte, disponibilidad, reserva, asignación, mantenimiento realizado, planificación, modificación documental o gestión del Desplazamiento. La comprobación no acredita utilización efectiva ni garantía futura; la actuación de origen revalida sus condiciones vigentes.

## 4. Actores

Gestor canónico según CU-000 §9.5 bis, con facultad específica para comprobación, elementos, información y ámbito. No autorización universal por función, titularidad o identidad de acceso. Buque, Remolque, Vehiculo y Documento son información de dominio, no Actores; no se confirma intervención externa de autoridad, fabricante, conductor o Administrador.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita comprobar una combinación o una pareja expresamente delimitada para una necesidad de transporte, de forma independiente o desde otro contexto funcional.

## 6. Precondiciones

1. Identidad de acceso y contexto de actuación identificables.
2. Referencias iniciales para precisar los elementos y propósito.

No son precondiciones compatibilidad, disponibilidad, información completa, Documento concreto, actividad asignada o Desplazamiento existente. Autorización e interpretabilidad se comprueban durante el recorrido.

## 7. Flujo principal

1. El Gestor solicita la comprobación de compatibilidad.
2. El Sistema determina contexto y facultad específica, incluidas referencias permitidas.
3. El Gestor precisa elementos, propósito, alcance completo o parcial y referencia temporal pertinente; el Sistema resuelve su interpretación sin sustituir identidades.
4. El Sistema determina condiciones y aplicabilidad de Buque–Remolque dentro del alcance; recupera sólo hechos autorizados de condiciones aplicables, evalúa y relaciona conclusión, fundamento y límites.
5. Realiza el contraste independiente de Remolque–Vehiculo, sin inferirlo del anterior, y relaciona su fundamento y límites.
6. Determina condiciones del conjunto y cobertura necesarias para el alcance; recupera información autorizada pertinente, evalúa y relaciona fundamento y límites, sin inventar condiciones adicionales universales.
7. Sintetiza ambas parejas y conjunto. Si existe causa suficiente determina incompatibilidad; en otro caso sólo afirma compatibilidad con cobertura positiva suficiente y coherente. Si ninguna conclusión está sustentada, delimita resultado limitado o indeterminado.
8. Revalida contexto, vigencia y autorización de respuesta, sin garantizar condiciones futuras.
9. Atiende fundamento e histórico realmente exigibles y comprueba su conservación.
10. Comunica conclusión, alcance, fundamento y límites permitidos, diferenciando límites de conservación y sin ejecutar otra actuación.

## 8. Flujos alternativos

**A1 — Pareja como alcance parcial (pasos 3–6):** sólo se exigen sus elementos; los bloques ajenos se identifican fuera del alcance sin recuperar sus hechos. Se comprueban las condiciones pertinentes de la pareja y su contexto, y la síntesis se limita expresamente a ellos. No se extiende el resultado al conjunto.

**A2 — Condición no aplicable o indeterminada (pasos 4–6):** dejar constancia del significado y fundamento de no aplicabilidad o de incertidumbre. Sólo recuperar hechos de condiciones confirmadas aplicables y autorizadas; continuar con lo interpretable. No aplicabilidad no acredita compatibilidad por sí sola.

**A3 — Incompatibilidad sustentada (paso 7):** una causa suficiente impide compatibilidad del alcance solicitado aunque otros datos sigan limitados; comunicar causa y límites sin afirmar conocimiento exhaustivo.

**A4 — Conclusión positiva (paso 7):** cobertura suficiente y coherente de ambas parejas y conjunto para alcance completo, o del alcance parcial expresamente solicitado. No asignación, disponibilidad, habilitación personal o transporte efectivo inferidos.

**A5 — Conclusión limitada (paso 7):** ausencia de causa negativa suficiente y de cobertura positiva suficiente; comunicar lo conocido y lo no determinable sin usar desconocimiento como favorabilidad.

**A6 — Inicio contextual:** resultado identificable para el contexto solicitante permitido, cuya continuación y revalidación son propias. No se crea una relación include/extend ni se completa automáticamente ese objetivo. Cambio esencial de elementos, propósito o alcance requiere nueva delimitación, no reintento automático.

## 9. Excepciones

**E1 — Facultad insuficiente:** impedir y comunicar motivo permitido sin revelar hechos protegidos o calificar incompatibilidad técnica.

**E2 — Identidad o contexto esenciales no interpretables:** impedir sin inventar valores o sustituir por otra combinación; no confundir con una combinación evaluada e incompatible.

**E3 — Recuperación fallida, datos contradictorios o vigencia insuficiente:** mantener límites del bloque y cobertura. Pueden continuar los otros contrastes interpretables; una causa negativa suficiente de otro bloque conserva su valor. Nunca concluir ausencia de condición por no recuperar información.

**E4 — Respuesta sin vigencia o autorización suficiente tras revalidación:** impedir presentación de conclusión como actual o permitida; sin repetición automática y sin revelar datos excluidos.

**E5 — Conservación exigible fallida, parcial o indeterminada:** comunicar resultado material conocido y limitaciones de conservación sin afirmar cierre íntegro ni convertirlo en incompatibilidad. No rollback, registro universal, envío externo o recepción acreditada supuestos.

## 10. Postcondiciones

**Respuesta completa:** conclusión sustentada y fundamento dentro del alcance completo o parcial solicitado, con contexto, referencia temporal pertinente y límites comunicados y conservación exigible satisfecha.

**Respuesta limitada:** conocimiento y lagunas explícitos sin compatibilidad positiva ficticia. Una incompatibilidad suficientemente fundada puede coexistir con otras lagunas.

**Conservación limitada:** resultado material conocido diferenciado de trazabilidad no satisfecha o indeterminada; no finalización íntegra declarada.

**Impedimento:** motivo permitido y límites, sin presentar incompatibilidad del conjunto no comprobado. En todos los resultados permanecen sin modificar recursos, relaciones y compromisos; no se acredita transporte efectivo.

## 11. Reglas de negocio relacionadas

RN-REC-008 es nuclear. RN-REC-002/003 diferencian adecuación, disponibilidad y compatibilidad; RN-REC-009 conserva el Desplazamiento y su uso efectivo. RN-SEG-001 limita actuación e información. RN-AUD-001/002/003 mantienen trazabilidad aplicable sin sustituir histórico o autorizar consulta de Auditoria al Gestor. La determinación temporal y las condiciones documentales conservan sus fuentes pertinentes, sin reescribirlas aquí.

## 12. Requisitos funcionales relacionados

RF-REC-005 fundamenta la comprobación; RF-REC-001/002 y RF-REC-006 delimitan uso contextual, asignación y Desplazamiento. RF-REC-011 / CU-091 mantienen disponibilidad como resultado propio. No se crea otro RF equivalente ni se declara cerrada la validación integral de todo transporte.

## 13. Procesos relacionados

PRC-011 y PRC-012 conservan objetivos y decisiones propias. En particular, PRC-012 §2.11 y §§7.16–7.19 distinguen ambas parejas, composición y uso efectivo. Este CU detalla una comprobación utilizable desde esos contextos y no absorbe gestión del traslado ni confirma un PRC nuevo.

## 14. Auditoría y trazabilidad

Relacionar alcance, elementos, propósito, condiciones/fuentes, referencia temporal pertinente, conclusión, fundamento, límites y actor/origen en la medida exigible. No se impone nuevo registro, instantánea íntegra, copia de Documentos o evento de Auditoria por cada consulta. Histórico funcional y Auditoria permanecen independientes; la consulta de Auditoria sólo corresponde al Administrador del Sistema. Acceso a información ordinaria de fundamento no autoriza consultar Auditoria.

## 15. Comunicaciones y resultados

Respuesta directa al Gestor o retorno al contexto permitido: compatibilidad, incompatibilidad o información limitada/indeterminada para el alcance identificado; impedimento diferenciado. Límites de conservación no recalculan la compatibilidad. No se generan Notificaciones ni comunicaciones externas obligatorias y emisión no acredita recepción.

## 16. Conceptos del dominio relacionados

Buque, Remolque, Vehiculo, condiciones técnicas y funcionales, compatibilidad, Documento, Fecha cuando proceda, propósito y alcance. DOM-003 §§9.7–9.9: dos relaciones N:M independientes, simples por defecto, sin vínculo directo Buque–Vehiculo. Desplazamiento y función contextual de Recurso se conservan como fronteras. Tipo sigue jerárquico y extensible, sin nuevos catálogos o códigos impuestos por este CU.

## 17. Relaciones con otros casos de uso

CU-011 asigna; CU-012 gestiona traslado; CU-088/089/090 registran identidades; CU-091 determina disponibilidad. Este CU consulta compatibilidad y no cambia sus Actores, condiciones o estado. Sin include/extend justificados ni nuevos participantes por coincidencia de conceptos. No gestiona contenido externo: §26.322 del inventario sigue vigente cuando un Documento externo cambia y su enlace permanece estable.

## 18. Representación UML y contraste de precedentes

| Precedente | Aportación pertinente | Aplicación en esta unidad |
| --- | --- | --- |
| DS-010 §§2.1–2.5 | Condiciones, disponibilidad, compatibilidad, selección y asignación diferenciadas | Comprobar una combinación sin seleccionar candidatos ni establecer asignaciones |
| DA-011 §9.2–9.3 | Combinación prevista antes de comprobar compatibilidades; información pendiente distinta de imposibilidad | Identificar el alcance y conservar límites sin tratarlos como incompatibilidad automática |
| DS-011 §§1–5 | Condiciones de recursos distintas de coordinación, condiciones del traslado e histórico | No importar participantes o gestionar el Desplazamiento completo |
| DA-090 / DS-020 | Fundamento, cobertura y límites diferenciados de disponibilidad | Reutilizar el criterio de suficiencia sin copiar bucle por aspectos, participantes o mensajes |

Contraste documental de la selección §26.371, complementado por fuentes vigentes al desarrollar; no nueva inspección material de todos esos modelos. Inventario-Fuentes-Historicas, D6-UML-004, confirma las dos relaciones simples por defecto; los antecedentes no imponen atributos, fórmulas o niveles Tipo.

**DA justificado:** hace explícitos los dos contrastes independientes y la evaluación del conjunto antes de sintetizar, además de distinguir impedimento, conclusión limitada y límites de conservación. Se utiliza secuencia de tres bloques; no repetición de candidatos, bucle de aspectos de DA-090, concurrencia o confirmación de una modificación.

**DS no justificado en el alcance actual, conforme a DS-000 §§5/6.1:** las fuentes confirman condiciones y un orden de evaluación, pero esta unidad no concreta una colaboración adicional entre responsabilidades que aporte información suficiente más allá del CU/DA. Separar las dos parejas como lifelines por sus entidades o repetir cada Action como mensaje no añade esa colaboración. DS-010 y DS-011 ya sitúan estas comprobaciones dentro de asignación y traslado; DS-020 justifica su colaboración propia de disponibilidad y no obliga a reproducirla aquí. Si posteriormente se concreta una colaboración relevante, se reevaluará con sus fuentes, sin reservar ahora otro identificador.

**Vista CU:** reutilización futura en una vista temática útil; no UCD individual obligatorio, ni include/extend por compartir condiciones o preceder una asignación.

**Use Case — Name:** Comprobar la compatibilidad de Buque, Remolque y Vehiculo

**Documentation exacta:**

> Permite al Gestor autorizado comprobar la compatibilidad de una combinación identificada de Buque, Remolque y Vehiculo para un propósito y alcance interpretables, contrastando separadamente ambas parejas y las condiciones del conjunto que procedan y comunicando conclusión, fundamento y límites sin asignar, reservar o realizar el transporte.

**Association Gestor — Use Case, sin nombre — Documentation exacta:**

> El Gestor solicita la comprobación de compatibilidad, precisa los elementos, propósito y alcance y recibe la conclusión, fundamento y límites autorizados, sin confirmar por ello una asignación o utilización efectiva.

## 19. Criterios de aceptación

1. Sólo actúa Gestor con facultad específica y no se recuperan hechos protegidos antes de la autorización pertinente.
2. Identidades ambiguas, propósito insuficiente o referencia temporal esencial desconocida producen impedimento, sin sustitución automática de elementos.
3. El alcance completo requiere los tres elementos; el parcial sólo las identidades de su pareja y se comunica como tal.
4. Aplicabilidad se determina antes de recuperar hechos; lo no aplicable o fuera de alcance no se consulta ni cuenta como evidencia favorable.
5. Aplicabilidad indeterminada, recuperación fallida, acceso parcial y cobertura desconocida conservan límites distintos de ausencia de condición.
6. Buque–Remolque se evalúa y fundamenta independientemente de Remolque–Vehiculo.
7. Remolque–Vehiculo se evalúa y fundamenta sin inferencia desde la otra pareja o desde disponibilidad individual.
8. El conjunto evalúa sólo las condiciones adicionales realmente pertinentes y no presupone una relación Buque–Vehiculo.
9. Dos parejas compatibles no bastan si hay condiciones conjuntas desconocidas, incumplidas o incoherentes.
10. Una causa suficiente autorizada permite concluir incompatibilidad aunque existan otras lagunas, preservadas en la respuesta.
11. Compatibilidad positiva exige cobertura suficiente y coherente del alcance solicitado; cero condiciones conocidas o ausencia de conflicto no bastan.
12. Sin causa negativa suficiente ni cobertura positiva suficiente se comunica resultado limitado o indeterminado.
13. No se inventan cálculos, requisitos de homologación, documentación obligatoria universal o límites legales.
14. Información histórica o uso anterior no sustituyen vigencia y condiciones del propósito actual.
15. Antes de responder se revalidan contexto, fundamento y autorización; cambios esenciales no permiten una respuesta positiva obsoleta.
16. Conservación exigible puede satisfacerse sin nuevo registro; fallo o incertidumbre no cambian la compatibilidad material determinada.
17. La respuesta parcial no se presenta como compatibilidad del conjunto y emisión no se trata como recepción acreditada.
18. No se modifica ningún recurso o relación, ni se reserva, asigna, realiza transporte o habilita a una Persona.
19. Histórico funcional conserva su responsabilidad y consulta de Auditoria sólo Administrador del Sistema.
20. Actor, Use Case y Association conservan su Documentation exacta; fuentes, guía y futuro modelo DA mantienen correspondencia.

## 20. Cuestiones abiertas y estado funcional

**Contraste material cerrado 2026-10-26 (§26.373):** inspeccionados visualmente **DA-091 — Comprobar la compatibilidad de Buque, Remolque y Vehiculo.jpg** y estructuralmente **fav(20261026-102620).xmi** de esta aportación. Confirmados **33 nodos, dos particiones, 38 flujos, seis decisiones, dos Merge y doce guardas**. Nombres, tipos y marcadores, Documentation del diagrama, ambas particiones y todos los nodos —incluido Fin—, guardas y extremos semánticos/gráficos conformes, con la armonización de pertenencia de Inicio indicada a continuación.

**Única diferencia detectada y resuelta documentalmente:** N01 — Inicio pertenece a **Gestor** tanto en imagen como en XMI; la tabla de DA-091 y el paso 01 de su guía indicaban Sistema. Se adopta **Gestor** en ambas fuentes documentales por coherencia con la solicitud externa que inicia este recorrido, sin alterar el significado del nodo, su Documentation, tipo o flujo hacia Solicitar comprobación de compatibilidad. DA-000 §§8/11 permite interpretar inicio y particiones en su contexto sin exigir Sistema para todo Initial Node. No se modifica el archivo aportado ni se solicita mover el nodo o repetir la exportación. El resto de pertenencias coincide con la fuente. Esta armonización no establece una regla para cambiar Inicio en otros diagramas.

La revisión visual permite seguir autorización y precisión del alcance, los tres bloques secuenciales Buque–Remolque, Remolque–Vehiculo y condiciones del conjunto, y la síntesis posterior. La rama sí de causa suficiente llega a incompatibilidad; sólo no continúa a la comprobación de compatibilidad positiva. Compatibilidad, incompatibilidad y resultado limitado convergen en el Merge de conclusión antes de revalidar. Los tres impedimentos convergen en su Merge propio; las tres comunicaciones terminales llegan al mismo Fin. Guardas legibles, nombres completos y cruce inicial con puente diferenciado de una conexión. Actions con una entrada y una salida, decisiones binarias y Merge con grados conformes; todos los nodos alcanzables y con recorrido hasta Fin. Sin Fork/Join, bucle, reintento o confirmación de cambio introducidos.

Comprobación parcial conserva su alcance en la Documentation: bloques ajenos identificados como no evaluados, sin recuperar hechos protegidos; conclusión favorable de pareja no acredita el conjunto. Aplicabilidad precede a hechos y fundamento de cada bloque precede al siguiente. Dos parejas favorables no sustituyen condiciones conjuntas; causa negativa suficiente y desconocimiento siguen diferenciados. La pertenencia inicial corregida no afecta estos recorridos. Fin tiene Documentation exacta comprobada en XMI; no se exige mostrarla en la imagen.

CU-092, DA-091 y ambas guías mantienen **0.1 — En elaboración**. Sin diferencias materiales pendientes en Visual Paradigm tras la armonización documental. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18, con fase En revisión guardada antes de primera consolidación. No se declara todavía revisión formal/global completa ni Consolidado. Sin DS adicional justificado en este alcance; futura materialización y contraste de vista CU independientes.

Evidencia: imagen libfile_7c626e0cc18c8191b53459fa0463134f; XMI libfile_da7b699f4a488191925b5752bc6cce93, SHA-256 cb3c63a2629de5c368dd86b183934fb6cbccddb517f302983a3da1e38301942a. El nombre fav(20261026-102620).xmi identifica esta aportación concreta. Archivos aportados sin modificar.

**1.0 — Consolidado.** Primera consolidación de CU-092/DA-091 y guía DA (§26.375), tras fase 0.1 En revisión guardada (§26.374), contraste material cerrado (§26.373) y comprobación global final. Sin pendientes esenciales conocidos en el alcance consolidado. Futura vista CU independiente; sin DS adicional justificado.

No queda regla técnica numérica inventada para suplir una fuente desconocida: esa falta se expresa como límite en la ejecución. Revisión formal/global completada en §26.374; comprobación final y primera consolidación realizadas en §26.375. DC-031 permanece pausado.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: objetivo reconocible de comprobación de combinación, Gestor canónico con facultad específica; recursos y Documento no son Actores, sin participantes externos obligatorios. |
| 7–10 | Conforme | CU §§3/17: comprobación propia sin alta CU-088/089/090, disponibilidad CU-091, asignación CU-011 o gestión del traslado CU-012. Pareja como alcance parcial explícito, sin duplicar objetivos por pareja. |
| 11–17 | Conforme | CU §§5–10: solicitud y referencias iniciales sin compatibilidad, disponibilidad o información completa como precondiciones. Flujo de diez pasos, seis alternativas y cinco excepciones con resultados, límites e impedimentos diferenciados. |
| 18–21 | Conforme | RF-REC-005/RN-REC-008 nucleares; PRC-011/012 contextuales, DOM-003 §§9.7–9.9 conserva dos relaciones N:M independientes, simples por defecto, sin relación Buque–Vehiculo o clase relacional impuesta. |
| 22–25 | Conforme | CU §§14–15: fundamento e histórico exigibles sin registro universal, Auditoria independiente y consulta sólo Administrador del Sistema. Comunicación permitida; emisión no acredita recepción; referencias no duplican íntegramente fuentes. |
| 26 | Conforme | CU §17 separa utilización contextual de relaciones UML; comprobar desde otro contexto no ejecuta su objetivo ni establece relaciones de compatibilidad. |
| 27–28 | No aplicable | Sin include/extend confirmados; compartir condiciones o preceder asignación no los justifica. |
| 29–34 | Conforme | Sin vínculos ornamentales o implementación. Selección §26.371 y CU §18 mantienen antecedentes como contraste acotado, no como autoridad o condición para comprender el CU vigente. |
| 35–39 | Conforme | CU §18 justifica DA por tres bloques y síntesis; no nuevo DS por falta de aportación colaborativa adicional; futura vista CU útil, sin obligación numérica o conversión de cada paso textual a elemento UML. |
| 40–42 | Conforme en alcance documental | CU §§4/18 y guía CU: Actor canónico, Use Case, Association y extremos con Documentation coincidente; reutilización prevista sin duplicados. No se acredita materialización de futura vista CU mediante el DA; ese contraste sigue independiente. |
| 43 | No aplicable | CU nuevo antes de primera consolidación; no cambio del comportamiento de CU consolidados o sus derivados. |
| 44–48 | Conforme | Índices, rutas, estado y vocabulario coordinados. Fase 0.1 En revisión guardada antes de primera consolidación; sin pendientes esenciales conocidos de este objetivo. Carencia de una fuente técnica en ejecución produce límite, no regla ficticia. |

**Balance:** 45 conformes y tres no aplicables de 48, con alcance documental expreso de la futura vista CU.

**Fuentes y límites del contraste:** RF-REC-005 y RN-REC-008 nucleares; RN-REC-002/003/009, RF-REC-001/002/006 y RF-REC-011 delimitan adecuación, disponibilidad, asignación y utilización. RN-SEG-001 y RN-AUD-001/002/003 conservan autorización y trazabilidad exigibles sin atribuir consulta de Auditoria al Gestor. DOM-003 §§9.7–9.9 conserva identidades y dos compatibilidades N:M independientes; Tipo mantiene su significado vigente sin nuevos catálogos o códigos. Fronteras CU-011/012/088/089/090/091 y PRC-011/012 conforme a selección §26.371 y desarrollo §26.372, en especial PRC-012 §2.11 / §§7.16–7.19. Contraste previo de DS-010 §§2.1–2.5, DA-011 §9.2–9.3 y DS-011 §§1–5, con referencia adicional DA-090/DS-020, sin nueva revisión material integral de modelos anteriores. Histórico D6-UML-004 como apoyo, no fuente de atributos o reglas técnicas recuperadas automáticamente. CU-000 §25, DA-000 §§8/11/19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4 y NOM-002/004, especialmente NOM-004 §§10.3–10.4. No se declara verificada normativa técnica externa ni legalidad integral de un transporte concreto.

**Revisión global ARQ-000 §21.18 — 17 aspectos:**

| Aspecto | Dictamen y evidencia |
| --- | --- |
| Propósito | Conforme: Comprobación fundada de una combinación identificada, sin ejecutar su utilización. |
| Alcance | Conforme: Completo o pareja parcial explícita; límites frente a disponibilidad, asignación y traslado conservados. |
| Estructura | Conforme: Cabeceras estándar, índices reales, secciones canónicas y guías separadas con metadatos de implementación. |
| Coherencia interna | Conforme: Precondiciones, flujo, seis alternativas, cinco excepciones y resultados compatibles con recorrido DA. |
| Coherencia con otros documentos | Conforme: RF/RN nucleares, dominio y fronteras de procesos/casos previos respetados. |
| Referencias | Conforme: Fuentes responsables identificadas; antecedentes acotados y futura vista CU no declarada materializada. |
| Enlaces y rutas relativas | Conforme: Enlaces y anclas de la unidad comprobados; carpetas CU-08 y DA03 existentes. Sin certificación de todos los enlaces históricos o externos. |
| Dependencias | Conforme: No compatibilidad positiva, datos completos o Desplazamiento previo exigidos como entrada; condiciones desconocidas delimitadas. |
| Terminología | Conforme: Buque, Remolque, Vehiculo, Gestor, Tipo, alcance y fundamento coherentes; sin Grupo/Subgrupo o consumidor. |
| Pendientes | Conforme: Sin esenciales conocidos en este alcance; revisión de futura vista CU y primera consolidación diferenciadas. |
| Ejemplos y escenarios | Conforme: Pareja parcial, identidad ambigua, autorización insuficiente, condición no aplicable/indeterminada, dos parejas favorables con conjunto insuficiente, causa negativa con lagunas y conservación limitada revisados. |
| Estado | Conforme: CU, DA y guía DA en 0.1 En revisión; guía CU 0.1 En elaboración con revisión documental completada. |
| Versión | Conforme: 0.1 previa a primera 1.0; no Consolidado anticipado. |
| Fecha de revisión | Conforme: 2026-10-26; fecha de creación 2026-10-25 preservada. |
| Trazabilidad relevante | Conforme: Selección §26.371, desarrollo §26.372, cierre material §26.373 y revisión actual §26.374 relacionados. |
| Normas aplicables | Conforme: Criterios CU/DA completos, evaluación DS y gobierno revisados; Documentation adyacente y guía subordinada a fuente. |
| Estructura activa del repositorio | Conforme: Fuentes en carpetas funcionales y guías por tipo; índices actualizados sin nuevos paquetes o clases UML. |


**Revisión formal y global 2026-10-26 (§26.374):** CU-092: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-091: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos en el alcance de la unidad.

CU-092, DA-091 y guía DA pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Contraste material DA cerrado §26.373, con Inicio en Gestor ya armonizado en fuente/guía. Sin cambios adicionales de nombres, Documentation, guardas o conexiones; no se requiere nueva exportación. Se mantiene evaluación sin DS adicional justificado. Todavía no se declara Consolidado.

**Primera consolidación 2026-10-26 (§26.375):** CU-092, DA-091 y guía DA alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.374), contraste material cerrado (§26.373) y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos en el alcance consolidado.

Gestor con facultad específica comprueba elementos identificados, propósito y alcance completo o parcial. Buque–Remolque y Remolque–Vehiculo se evalúan independientemente y no sustituyen las condiciones conjuntas pertinentes. Aplicabilidad antes de recuperar hechos; fundamento de cada bloque antes del siguiente. Causa negativa suficiente puede sostener incompatibilidad aunque existan otras lagunas, que permanecen visibles. Compatibilidad positiva exige cobertura suficiente y coherente de todo el alcance solicitado; una pareja favorable no acredita el conjunto. Sin causa negativa suficiente ni cobertura positiva suficiente, conclusión limitada o indeterminada.

DA conserva **33 nodos, dos particiones, 38 flujos, seis decisiones, dos Merge y doce guardas**. Inicio permanece en Gestor, conforme a la armonización documental de §26.373. Documentation completa, incluida Fin comprobada en XMI. Sin cambios adicionales de nombres, tipos, Documentation, guardas o conexiones respecto de la evidencia de cierre; no nueva exportación requerida.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. Se mantiene evaluación sin DS adicional justificado en este alcance; no número reservado. Esta consolidación no cierra la gestión integral de recursos, compatibilidades o transportes ni valida la legalidad de un transporte concreto.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RF-REC-005/RN-REC-008 permanecen compatibles con DOM-003 §§9.7–9.9 y las fronteras de CU-011/PRC-011, CU-012/PRC-012, altas CU-088/089/090 y disponibilidad CU-091. Dos relaciones N:M independientes, simples por defecto, sin relación directa Buque–Vehiculo, clase relacional o registro universal de combinación. Tipo conserva jerarquía y extensibilidad; no nuevos códigos o catálogos. Contraste previo de diagramas antiguos e histórico de §26.371 se mantiene como antecedente acotado, sin declarar revisión integral nueva.

Comprobados escenarios de alcance parcial, identidad/contexto esenciales insuficientes, autorización inicial/final, condición no aplicable o de aplicabilidad indeterminada, información incoherente o no recuperada, dos parejas favorables con conjunto insuficiente, causa negativa con otras lagunas, cobertura positiva suficiente, conclusión limitada y conservación parcial/fallida/indeterminada. La falta de información no prueba incompatibilidad ni compatibilidad; bloques fuera del alcance no recuperan hechos ni aportan evidencia favorable. No disponibilidad, asignación, habilitación personal o utilización efectiva inferidas. Sin modificación de recursos o relaciones, reserva, planificación, mantenimiento realizado o gestión del Desplazamiento. Conservación exigible distinta del resultado material y emisión distinta de recepción; Auditoria independiente y sólo consultable por Administrador del Sistema. Sin reglas numéricas, fórmulas o límites legales inventados. Primera versión 1.0 conforme a NOM-001 §14.4, sin modificación del modelo material.
