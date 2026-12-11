# CU-096 — Validar un Buque antes de su utilización como Recurso

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-096 — Validar un Buque antes de su utilización como Recurso |
| **Identificador** | CU-096 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-26 |
| **Última revisión** | 2026-10-27 |
| **Descripción** | Permite al Gestor autorizado validar un Buque identificado antes de utilizarlo como Recurso en una actividad concreta, comprobando condición funcional de activo, disponibilidad para el compromiso y condiciones exigibles del uso con fundamento y límites, sin activar, asignar o registrar utilización efectiva del Buque. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · PRC-004/011/012/013 · CU-011/012/013/014/059/060/088/091/092/094/095 · DA-010/013/087/090/091/094 · DS-010/020 · CU-096 · DA-095 · DS-022 |
| **Dependencias** | RF-REC-003 · RN-REC-001/002/003/006 · RN-PRA-005 cuando corresponda · DOM-003 §§9.2–9.6 · RN-SEG-001 · RN-AUD-001/002/003 · fuentes temporales, documentales y normativas aplicables |
| **Palabras clave** | Buque, Recurso, actividad, uso, activo, disponibilidad, compromiso, condiciones, fundamento, límites |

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
- [21. Primer contraste material](#21-primer-contraste-material)
- [22. Corrección y cierre material](#22-corrección-y-cierre-material)
- [23. Incorporación del diagrama de secuencia](#23-incorporación-del-diagrama-de-secuencia)
- [24. Revisión formal y global](#24-revisión-formal-y-global)

---

## 1. Propósito

Comprobar conjuntamente si un Buque identificado está activo, disponible y reúne las condiciones exigibles para un uso concreto antes de su utilización como Recurso, con fundamento y límites diferenciados de activación, asignación o hecho efectivo.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Requisito nuclear | RF-REC-003, especialización de RF-REC-002 |
| Regla nuclear | RN-REC-006 |
| Fuentes de contexto | RN-REC-001/002/003, RN-PRA-005 cuando corresponda y DOM-003 §§9.2–9.6 |
| Procesos contextuales | PRC-004/011/012/013, sin nuevo PRC |
| Resultado | Uso sustentado, causa decisiva que lo impide o comprobación limitada; impedimento de consulta/respuesta y conservación limitada diferenciados |

Selección §26.394; desarrollo §26.395. No cierra gestión integral de Buque o recursos.

## 3. Alcance

Una solicitud sobre un Buque inequívocamente identificado, actividad concreta identificable, función/uso, Empresa/ámbito, momentos exigibles y periodo de compromiso interpretables. Puede iniciarse independientemente o desde otro contexto que necesite comprobar el uso; no búsqueda de todos los candidatos o selección de sustitutos. Recurso expresa función contextual, sin crear una clase general Recurso o perder naturaleza de Buque.

La comprobación conjunta mantiene tres dimensiones necesarias para una respuesta integral favorable: condición funcional de activo, disponibilidad suficiente para el compromiso y condiciones exigibles de adecuación/uso. Son significados funcionales, no atributos físicos obligatorios o un Estado único. Registro, clasificación, propiedad, previsión, asignación o uso anterior no prueban por sí solos ninguna de ellas. No se activa un Buque para hacer favorable la consulta, ni ausencia de baja conocida equivale a activo si falta fundamento suficiente.

Delimitar antes de comprobar los momentos en que se exige cada condición y el periodo completo de compromiso: preparación, desplazamientos, utilización, regreso, descarga, reacondicionamiento u otras operaciones necesarias cuando lo requieran sus fuentes. No imponer todas esas fases o inventar duraciones, límites temporales o equivalencias para completar datos desconocidos. Una consulta acotada sólo responde sobre ese alcance y no permite declarar validación integral favorable de todo el uso si faltan dimensiones o periodos necesarios. Fecha de consulta no sustituye momento exigible; la situación actual no reescribe hechos históricos ni garantiza futuro.

La condición de activo se comprueba mediante hechos y fuentes pertinentes y autorizados para su momento funcional, conservando activo sustentado, no activo sustentado o incertidumbre. No se crea un campo activo universal, una taxonomía fija de Estados o un nuevo procedimiento administrativo. Si el fundamento es insuficiente, antiguo, incoherente o parcial, no se fabrica actividad o inactividad.

La disponibilidad conserva la responsabilidad especializada de CU-091/DA-090/DS-020. Obtener e interpretar una comprobación o fundamento ya utilizable y pertinente, con identidad, finalidad, periodo, cobertura, vigencia y límites. No se representa aquí el recorrido interno completo de CU-091, ni la mera llamada o existencia de un resultado equivale a disponibilidad positiva. Si falta comprobación suficiente, se conserva el límite y la actuación responsable necesaria, sin simular un resultado. Disponibilidad de una parte del compromiso no cubre el resto; ausencia de conflictos conocidos no basta con cobertura desconocida. Se mantienen causa de indisponibilidad suficiente, disponibilidad sustentada o información limitada según sus fuentes, sin reservar, resolver conflictos o realizar mantenimiento.

Las condiciones especializadas se determinan según actividad, función, ámbito, Normativa y demás fuentes: características, capacidad, medios/equipamiento, documentación, autorizaciones, vigencia, compatibilidad u otras sólo cuando realmente procedan. No lista cerrada, inspecciones, seguros, titulaciones, equipos, umbrales o reglas legales externas inventados. Clasificación Tipo no crea capacidades o autorización; DOM-004 aporta catálogo inicial contextual adaptable, no una obligación por cada etiqueta. Centro de referencia o BuqueBase no prueba ubicación física actual, disponibilidad o aptitud del Buque.

Determinar aplicabilidad antes de recuperar hechos protegidos de cada condición. Utilizar hechos/acreditaciones/resultados existentes correspondientes a Buque, contexto y momentos exigibles; no crear nueva evidencia, reconocimiento o acreditación CU-013/PRC-013. No aplicable no es prueba favorable o desfavorable, y aplicabilidad desconocida no implica ausencia de exigencia. Incertidumbre, pendiente, recuperación fallida, acceso parcial, contradicción o expediente vacío conservan límites. Condiciones comunes, combinaciones y alternativas se interpretan sólo conforme a fuentes, sin imponer que todo sea acumulativo o que existan vías alternativas.

Compatibilidad con actividad, lugar, participantes y otros recursos se valora cuando sea exigible. Si procede transportar con Remolque/Vehiculo, CU-092 conserva ambas parejas y condiciones conjuntas: utilizar fundamento pertinente o mantener límite, sin duplicar su recorrido ni suponer esos medios necesarios para todo uso náutico. Compatibilidad del transporte no prueba aptitud de la actividad. CU-012 conserva Desplazamiento distinto de utilización formativa; CU-094/095 conserva capacitación/lugar y no queda globalmente satisfecho por validar Buque.

La síntesis integra fundamentos y límites de activo, disponibilidad y condiciones. Uso sustentado sólo con las tres dimensiones suficientemente fundadas y coherentes en todo el alcance necesario. Una condición necesaria con incumplimiento decisivo según fuente, como no activo o indisponibilidad suficientemente sustentados para el uso, puede impedirlo aunque existan otras lagunas explícitas que no invaliden su carácter decisivo. Un dato desfavorable de una alternativa no veta otra vía realmente admitida automáticamente. Sin fundamento suficiente de uso favorable ni impedimento material decisivo se comunica comprobación limitada/indeterminada. Una contradicción no resuelta no se resuelve eligiendo arbitrariamente fuentes.

Revalidar contexto, fundamento, periodo y autorización antes de comunicar Buque, uso, ámbito, tiempos, conclusión y límites permitidos. El proceso que finalmente utiliza conserva sus controles y comprobación de cambios relevantes en el momento exigible; consulta anticipada o asignación anterior no los sustituye. No garantía futura, habilitación legal, consentimiento del propietario, certificación de navegación, reserva, selección, asignación o utilización efectiva. Conservar fundamento sólo en la medida exigible, sin instantánea o registro universales por consulta/condición.

Fuera alta/modificación/baja/reactivación o activación del Buque, fusión, inscripción oficial, mantenimiento realizado, base o Centro de referencia, contactos, Documento/Enlace, cambios de fuentes/Normativa/Configuracion o permisos, reserva/ocupación, planificación, Desplazamiento, asignación, participación, realización, Resultado académico o retribución. Sin clase ValidacionBuque, atributo apto universal, tablas o implementación. Histórico funcional independiente de Auditoria, consultable ésta sólo por Administrador del Sistema. Documento externo con enlace estable conserva §26.322.

## 4. Actores

Gestor canónico según CU-000 §9.5 bis, con facultad específica sobre consulta y referencias. Propiedad o asignación no concede autorización universal; propietario, capitán, Instructor, Buque, Centro u organismo no son Actores interactivos confirmados en esta consulta.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita validar un Buque para actividad/uso concretos, independientemente o desde un contexto que debe comprobar condiciones antes de utilizarlo.

## 6. Precondiciones

1. Identidad de acceso y contexto de gestión identificables.
2. Referencias iniciales de Buque, actividad y finalidad de la consulta.

No se exige activo, disponible, documentación completa, asignación o uso anteriores como precondiciones. Autorización e interpretabilidad se comprueban en flujo, sin presuponer resultado favorable.

## 7. Flujo principal

1. El Gestor solicita validar un Buque antes de su utilización como Recurso.
2. El Sistema determina contexto y autorización específica de consulta y referencias.
3. El Gestor precisa Buque, actividad, función/uso, Empresa/ámbito y referencias temporales; el Sistema interpreta identidad y alcance sin sustituirlos.
4. El Sistema delimita momentos exigibles y periodo completo de compromiso según el uso y sus fuentes.
5. Comprueba la condición funcional de activo y su fundamento para el momento exigible, manteniendo incertidumbre si no resulta suficiente.
6. Obtiene e interpreta comprobación/fundamento de disponibilidad utilizable para el Buque, finalidad y compromiso delimitados, con cobertura y límites; no duplica el recorrido interno de CU-091 ni crea disponibilidad ficticia por una solicitud sin respuesta suficiente.
7. Identifica condiciones especializadas, combinaciones/alternativas admitidas y cobertura. Para cada condición pertinente pendiente determina aplicabilidad antes de recuperar hechos protegidos; valora sólo con fundamento suficiente y coherente o delimita incertidumbre.
8. Relaciona fundamento y límites de cada condición antes de continuar, sin imponer registro por iteración.
9. Fuera del recorrido interpreta conjuntamente activo, disponibilidad y condiciones. Determina uso sustentado, causa material decisiva que lo impide o comprobación limitada/indeterminada.
10. Revalida contexto, tiempos, fundamento y autorización; atiende conservación exigible y comunica conclusión, alcance y límites permitidos, sin activar, asignar o registrar utilización efectiva.

## 8. Flujos alternativos

**A1 — Activo o disponibilidad limitados (pasos 5–6):** conservar fundamento y límites sin convertir desconocimiento en actividad, inactividad o indisponibilidad. Continuar condiciones pertinentes a la pregunta, sin exigir comprobaciones innecesarias por una clasificación fija.

**A2 — Condición no aplicable (paso 7):** identificarla y fundamentar sin recuperar hechos como aplicables o tomarla como prueba favorable/desfavorable; relacionar y continuar.

**A3 — Aplicabilidad, hechos o cobertura limitados (pasos 6–7):** conservar incertidumbre y comprobar otros aspectos interpretables; acreditación o comprobación especializada pendiente conserva su actuación responsable, sin ejecutarla ficticiamente.

**A4 — Causa material decisiva (paso 9):** fundamentar condición necesaria incompatible con uso, incluida no actividad o indisponibilidad sustentada cuando proceda. Puede impedir uso con otros límites que no alteren su carácter decisivo; un dato de vía no utilizada no veta alternativas admitidas automáticamente.

**A5 — Comprobación limitada (paso 9):** sin uso favorable suficiente ni causa decisiva, comunicar lo conocido y lo no determinable. Un resultado parcial no certifica las tres dimensiones de todo el compromiso.

**A6 — Inicio desde otro objetivo:** devolver comprobación identificable; quien asigna o utiliza conserva controles/revalidación del momento exigible. Cambio esencial de Buque, actividad o tiempo exige nueva delimitación, sin reintento automático o include/extend.

## 9. Excepciones

**E1 — Facultad insuficiente:** impedir sin revelar hechos protegidos o afirmar inactividad/ineptitud del Buque.

**E2 — Identidad, uso o tiempo esenciales no interpretables:** comunicar impedimento sin inventar Buque, actividad, periodo o duraciones ni sustituirlo por otro recurso.

**E3 — Fuentes o hechos no recuperados, insuficientes o incoherentes:** conservar límites de activo, disponibilidad o condiciones, sin falsear resultado material. Otros fundamentos interpretables mantienen su valor conforme a fuentes.

**E4 — Respuesta sin vigencia o autorización suficiente:** impedir presentarla como actual/permitida, sin repetir automáticamente o declarar por ello inválido el uso material.

**E5 — Conservación exigible parcial, fallida o indeterminada:** comunicar resultado material conocido y límites de conservación; no recalcular actividad/disponibilidad/aptitud, imponer registro universal o afirmar cierre íntegro ficticio.

## 10. Postcondiciones

**Uso sustentado:** activo, disponibilidad y condiciones necesarios suficientemente fundados para Buque/actividad/función/ámbito/tiempos; no activación, autorización legal, reserva o asignación producidas.

**Uso impedido por causa material decisiva:** causa y alcance sustentados, sin negar otros usos o periodos. **Comprobación limitada:** fundamentos conocidos y lagunas diferenciados sin resultado ficticio. **Conservación limitada:** obligaciones no satisfechas o indeterminadas distintas del resultado material. **Impedimento de consulta/respuesta:** motivo permitido sin atribuir inactividad o ineptitud.

Buque, fuentes, asignaciones, planificación y realizaciones permanecen sin modificar; no utilización efectiva registrada.

## 11. Reglas de negocio relacionadas

RN-REC-006 nuclear exige activo/disponible/condiciones antes de uso; RN-REC-001/002/003 preserva naturaleza, adecuación, disponibilidad y compatibilidad, RN-PRA-005 cuando corresponda práctica. RN-REC-004/005 y reglas temporales/contextuales pertinentes mantienen significado de asignación e histórico sin crearla aquí. RN-SEG-001 y RN-AUD-001/002/003 limitan acceso y preservan trazabilidad, sin acceso de Gestor a Auditoria. No requisitos técnicos o normativos nuevos.

## 12. Requisitos funcionales relacionados

RF-REC-003 directo, especializa RF-REC-002. RF-PRA-005 condicionado a práctica, RF-REC-005 cuando corresponda transporte, RF-CAL y RF-DOC aplicables a fundamento temporal/documental sin modificarlo o acreditar evidencia nueva. CU-091 conserva disponibilidad. Sin RF/RN equivalentes nuevos.

## 13. Procesos relacionados

PRC-011 asigna y revalida; PRC-004 gestiona realización; PRC-012 mantiene Desplazamiento; PRC-013 acredita evidencia. La consulta devuelve comprobación contextual sin absorber esos procesos o registrar hechos. Sin nuevo PRC.

## 14. Auditoría y trazabilidad

Relacionar Buque, actividad/uso, ámbito, momentos/compromiso, fuentes y fundamentos de activo/disponibilidad/condiciones, conclusión y límites en la medida exigible. No instantánea o Auditoria por consulta/iteración universales. Histórico funcional independiente de Auditoria, consultable ésta sólo Administrador del Sistema.

## 15. Comunicaciones y resultados

Respuesta directa al Gestor o retorno permitido al contexto originador con alcance y fundamento identificables. No Notificaciones u organismos externos obligatorios. Emisión no acredita recepción, activación, disponibilidad futura o utilización efectiva.

## 16. Conceptos del dominio relacionados

Buque y función contextual de Recurso, actividad, Practica/ActaPractica cuando proceda, finalidad de uso, condición funcional de activo, disponibilidad, compromiso, características, Tipo, Fecha, Normativa y hechos/acreditaciones. DOM-003 §§9.2–9.6 distingue identidad/asignación/uso; base y Centro de referencia mantienen significado propio. Sin clase general Recurso/ValidacionBuque o Estado universal.

## 17. Relaciones con otros casos de uso

CU-088 registra identidad, CU-059/060 base/referencia, CU-091 disponibilidad, CU-092 compatibilidad especializada, CU-011 asignación, CU-012 Desplazamiento, CU-013 acreditación y CU-014 realización. CU-094 y CU-095 mantienen sus validaciones de capacitación y lugar, respectivamente. Consulta de fundamento utilizable no ejecuta íntegramente sus recorridos ni confirma include/extend por compartir datos.

## 18. Representación UML y contraste de precedentes

| Precedente contrastado en §26.394 | Frontera o colaboración pertinente | Decisión de esta unidad |
| --- | --- | --- |
| CU-011 flujo principal; DA-010 §§9.3–9.4 | Naturaleza/adecuación, periodo, disponibilidad, compatibilidad y condiciones en asignación | No buscar candidatos, seleccionar o consolidar asignación; comprobación antes de uso conserva valor propio |
| DS-010 §§5.4–5.5 | Condiciones del recurso separadas de disponibilidad/compatibilidad | Conservar respuesta temporal especializada de disponibilidad distinta de condiciones del uso |
| CU-014 pasos 5/9/17; DA-013 §8.3 | Condiciones de recursos y coherencia global de realización | No registrar utilización, participación o realización por validar |
| CU-088 §3; DA-087 | Identidad y características no acreditan activo/aptitud/disponibilidad | No repetir alta, editar o activar para completar la consulta |
| CU-091 §3; DA-090/DS-020 | Compromiso completo, cobertura y límites de disponibilidad | No aceptar respuesta parcial/antigua como cobertura integral o duplicar evaluación interna |
| CU-092/DA-091 | Dos parejas y conjunto de transporte | Sólo cuando proceda, sin sustituir aptitud del uso náutico |

Inventario-Fuentes-Historicas §10.7 H2-REC-007: recurso, finalidad, intervalo y situación operativa, con mantenimiento/revisiones que podían impedir uso. No importar uso_id, métodos históricos, exclusividad universal o estructura antigua. Contraste documental acotado de modelos antiguos y recientes, sin nueva inspección visual/XMI de anteriores.

**DA justificado:** representa explícitamente activo, interpretación de disponibilidad para compromiso y condiciones especializadas, fundamento por condición y síntesis conjunta. La incertidumbre de una dimensión no equivale a incumplimiento; una causa decisiva suficientemente sustentada puede impedir uso con otros límites explícitos. Revalidación, conservación e impedimentos diferenciados; sin Fork/Join o concurrencia funcional requerida.

**DS complementario justificado conforme a DS-000 §§5/6.1:** delimitar uso/periodo antes de solicitar a la responsabilidad de disponibilidad una comprobación/fundamento contextual y recibir su cobertura y límites; obtener interpretación de condición funcional de activo y condiciones del uso y reunir esas respuestas antes de emitir validación integral. La respuesta de disponibilidad tiene responsabilidad y alcance temporal propios, no intercambiables con activo o adecuación. DS-010 §§5.4–5.5 y DS-020 ya distinguen estas colaboraciones; no se copia su recorrido interno ni se crean lifelines por Buque, documento o condición. Se representará la consulta de fundamento utilizable y la síntesis, sin ejecutar reserva, mantenimiento o asignación y sin inventar sistema externo o servicio técnico. Aporta frontera y orden de responsabilidades, no justificación por mera existencia de bucle o analogía con DS-021. DS-022 desarrolla esa colaboración (§26.398), con contraste material cerrado (§26.400) y revisión formal/global completada (§26.401).

**Vista CU:** futura vista temática útil de recursos y actividades, reutilizando Gestor/Use Case sin UCD individual obligatorio. Relación funcional con disponibilidad o inicio desde realización/asignación no impone include/extend.

**Use Case — Name:** Validar un Buque antes de su utilización como Recurso

**Documentation exacta:**

> Permite al Gestor autorizado validar un Buque identificado antes de utilizarlo como Recurso en una actividad concreta, comprobando condición funcional de activo, disponibilidad para el compromiso y condiciones exigibles del uso con fundamento y límites, sin activar, asignar o registrar utilización efectiva del Buque.

**Association Gestor — Use Case, sin nombre — Documentation exacta:**

> El Gestor solicita validar un Buque para su utilización como Recurso, precisa actividad, función, contexto y alcance temporal y recibe la conclusión conjunta y sus límites permitidos, sin solicitar por ello activación, asignación o utilización efectiva.

## 19. Criterios de aceptación

1. Gestor con facultad específica sobre consulta, Buque, contexto, hechos y respuesta; sin acceso universal por propiedad o función.
2. Buque, actividad, uso, Empresa/ámbito y referencias temporales esenciales interpretables sin sustitución o datos fabricados.
3. Activo, disponibilidad y condiciones del uso permanecen diferenciados; registro, Tipo, previsión, asignación o uso previo no los acreditan.
4. Condición funcional de activo se fundamenta para momento exigible sin imponer atributo/Estado único o activar el Buque.
5. Periodo de compromiso comprende fases necesarias según fuente, sin imponer todas o inventar duraciones.
6. Consulta temporal o material parcial no se presenta como validación integral favorable de todo el uso.
7. Disponibilidad usa comprobación/fundamento pertinente, autorizado, vigente y con cobertura suficiente, distinto de activo o adecuación.
8. Disponibilidad parcial, antigua, ausente o limitada no se convierte en disponibilidad total; ausencia de conflictos no basta sin cobertura.
9. Condiciones, combinaciones y alternativas sólo según fuentes, sin listas de equipo, autorizaciones o umbrales universales inventados.
10. Aplicabilidad antes de recuperar hechos de condición; no aplicable no es evidencia favorable y desconocida conserva límite.
11. Hechos/acreditaciones corresponden a Buque, uso, ámbito y tiempos; pendiente, contradicción, recuperación fallida o acceso parcial no implican incumplimiento material.
12. Fundamento por condición relacionado antes de repetir; síntesis de las tres dimensiones fuera del bucle.
13. Uso sustentado exige activo, disponibilidad y conjunto necesario o vía íntegra admitida con condiciones comunes suficientemente comprobados.
14. Causa material decisiva puede impedir uso con otros límites explícitos; no se infiere de mera falta de datos o de una alternativa aislada.
15. Sin conclusión suficiente se comunica comprobación limitada; expediente vacío o cero condiciones no acreditan aptitud.
16. Compatibilidad de transporte sólo cuando corresponda; no sustituye aptitud náutica y no supone Remolque/Vehiculo obligatorios.
17. Revalidación antes de responder y controles del proceso que utiliza en momento exigible, sin garantía futura o reintento automático.
18. Conservación sólo exigible, sin registro universal; sus límites no recalculan resultado material.
19. No activación, acreditación nueva, mantenimiento, reserva, asignación, Desplazamiento o utilización efectiva producidos por validar.
20. Histórico funcional independiente de Auditoria; consulta de ésta sólo Administrador del Sistema y emisión distinta de recepción.

## 20. Cuestiones abiertas y estado funcional

**1.0 — Consolidado.** Primera consolidación de CU-096/DA-095/DS-022 y guías DA/DS (§26.402), tras fase 0.1 En revisión guardada (§26.401), contrastes materiales cerrados (§26.397/400) y comprobación global final. Sin pendientes esenciales conocidos del alcance consolidado; futura vista CU independiente.

Sin pendientes esenciales conocidos en delimitación inicial; fuentes o datos no disponibles durante ejecución conservan límites sin inventarlos. DA y DS materialmente contrastados (§26.397/400); revisión formal/global completada (§26.401), comprobación final y primera consolidación realizadas (§26.402). Sin implementación o detalle estructural; DC-031 pausado.

## 21. Primer contraste material

**Primer contraste material 2026-10-26 (§26.396): Documentation de N02 pendiente de corrección.** Inspeccionados visualmente **DA-095 — Validar un Buque antes de su utilización como Recurso.jpg** y estructuralmente **fav(5).xmi** de esta aportación. Confirmados **39 nodos, dos particiones, 48 flujos, ocho decisiones, cinco Merge y 18 guardas**. Nombres, tipos/marcadores, pertenencias, guardas y extremos semánticos/gráficos conformes. Documentation del diagrama, ambas particiones y 38 nodos —incluido Fin— coincide con fuente y guía. Única diferencia: **N02 — Solicitar validación de un Buque** contiene la Documentation de Inicio, en vez de la propia Action.

**Único ajuste en Visual Paradigm:** en la Action **Solicitar validación de un Buque**, partición **Gestor**, paso **02** de la guía, sustituir el contenido de Documentation por este texto exacto:

> Solicita comprobar conjuntamente activo, disponibilidad y condiciones exigibles de un Buque para una actividad concreta, sin alta, activación, reserva o asignación.

El texto actualmente exportado en esa Action comienza «Inicia solicitud de validar un Buque» y corresponde a Inicio; Inicio permanece conforme. Entrada de la Action desde **Inicio** y salida a **Determinar contexto y autorización**, ambas sin guarda. Nombre, tipo, partición, guardas y conexiones no requieren cambios. Fuente y guía ya contienen el texto correcto, sin modificación canónica. Sólo se requiere XMI actualizado para verificar la corrección; no otra imagen si el dibujo no cambia ni mostrar la Documentation en ella.

La revisión visual permite seguir Inicio en Gestor, autorización y precisión, compromiso temporal, activo y disponibilidad explícitos antes de condiciones especializadas. Bucle a la derecha: tres ramas de aplicabilidad, hechos sólo en aplicable, valoración/no aplicabilidad/incertidumbre convergentes antes de relacionar fundamento y volver al Merge de entrada. La síntesis de activo, disponibilidad y condiciones queda fuera del bucle. Tres guardas excluyentes y acciones de conclusión propias convergen antes de revalidar; causa material que impide uso diferenciada de impedimento de consulta/respuesta. Conservación y sus límites no recalculan resultado material.

Nombres y guardas legibles, cruces iniciales con puentes diferenciados de conexiones. Actions con una entrada y una salida; N15 y N25 con tres alternativas y otras seis decisiones sí/no. Cinco Merge de alternativas sin sincronización, todos los nodos alcanzables y con recorrido hasta Fin; sin Fork/Join o reintento automático. Tres comunicaciones terminales llegan al mismo Fin. Fin con Documentation exacta comprobada en XMI sin exigir visibilidad en imagen. Sin otros ajustes materiales detectados.

CU-096, DA-095 y ambas guías mantienen **0.1 — En elaboración**. Contraste material abierto hasta corregir N02 y verificar XMI. Después desarrollar el DS complementario justificado (§26.395), sin identificador reservado ahora, antes de revisión formal/global completa de la unidad y primera consolidación con fase En revisión guardada. Futura vista CU independiente. Sin cambios del comportamiento o de los archivos aportados.

Evidencia: imagen libfile_c95d4bbb35808191b0b5e0ab9bef4bf8; XMI libfile_73315c26b8c08191b60a5a468227d206, SHA-256 6b4ce6395ae18578cc0025a875b5f77bf5e95c55443f9e20570da001a9821fbc. fav(5).xmi identifica esta aportación concreta, sin confundir exportaciones anteriores con igual nombre.

## 22. Corrección y cierre material

**Corrección y cierre material 2026-10-26 (§26.397):** **fav(6).xmi** confirma corregida la Documentation de **N02 — Solicitar validación de un Buque**, que ahora coincide exactamente con fuente y guía. Resuelta la única diferencia registrada en §26.396; Inicio conserva su Documentation propia conforme.

Conformes **39 nodos, dos particiones, 48 flujos, ocho decisiones, cinco Merge y 18 guardas**. Nombres, tipos/marcadores, pertenencias, Documentation del diagrama, ambas particiones y todos los nodos —incluido Fin—, guardas y extremos semánticos/gráficos coinciden con fuente y guía. Atributos de todos los elementos gráficos idénticos entre fav(5).xmi y fav(6).xmi: se conserva la revisión visual de la imagen aportada en §26.396, sin requerir nueva imagen para la corrección documental. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Se mantienen activo y disponibilidad explícitos antes de condiciones especializadas; aplicabilidad de tres alternativas, fundamento por condición antes de repetir y síntesis conjunta fuera del bucle. Tres resultados materiales distintos de impedimento de consulta/respuesta; conservación y sus límites sin recalcular resultado material. Actions con una entrada y una salida, N15/N25 con tres alternativas y otras seis decisiones binarias; cinco Merge sin sincronización, todos los nodos alcanzables y con recorrido hasta Fin, tres comunicaciones terminales. Sin Fork/Join o reintento automático. Fin documentado en XMI sin exigir mostrar Documentation en imagen.

CU-096, DA-095 y ambas guías mantienen **0.1 — En elaboración**. El siguiente paso es desarrollar el **DS complementario ya justificado (§26.395)** sobre el recorrido DA contrastado, sin identificador DS reservado ahora. Después de su construcción/contraste se realizará la revisión formal/global completa de la unidad y fase En revisión guardada antes de primera consolidación. Futura vista CU independiente. Sin cambios de comportamiento o Documentation canónica y sin modificación de los archivos aportados.

Evidencia de cierre: XMI libfile_d9a92983a2d481918e68388587a86d29, SHA-256 2a2e00556db3e3c131412d8d6995b2dca839986cd34b91690d608681e330a106. Revisión visual conservada de imagen libfile_c95d4bbb35808191b0b5e0ab9bef4bf8 (§26.396). fav(6).xmi identifica esta aportación concreta.


## 23. Incorporación del diagrama de secuencia

**Inicio 2026-10-26 (§26.398):** DS-022 — Validar un Buque antes de su utilización como Recurso y su guía **0.1 — En elaboración**, sobre CU-096 y DA-095 materialmente cerrado. Cinco participantes, 43 mensajes: 21 síncronos —19 entre participantes y dos self-messages— y 22 replies; seis combined fragments —cinco alt y un loop— y doce operandos/guardas. Compromiso antes de activo/disponibilidad, respuesta especializada de disponibilidad con cobertura/límites, aplicabilidad antes de hechos, fundamento por condición dentro del loop y síntesis de las tres dimensiones fuera. Revalidación y conservación antes de respuesta; cuatro replies terminales alternativos a solicitud inicial. Construcción/contraste y revisión formal/global pendientes; DA conserva 39 nodos, 48 flujos y 18 guardas sin cambios, futura vista CU independiente.

[DS-022](../../07-diseno/DS-diagramas-secuencia/DS-022-Validar-un-Buque-antes-de-su-utilizacion-como-Recurso.md) · Guía DS (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-secuencia/DS-022-Implementacion-Visual-Paradigm.md`).

| Fuente CU/DA | Colaboración de DS-022 |
| --- | --- |
| CU-096 §§4–7 / DA-095 N02–N07 | Solicitud, autorización, precisión y delimitación del contexto |
| DA-095 N08 | Determinar momentos/compromiso y devolver alcance antes de disponibilidad |
| DA-095 N09 | Comprobar activo y devolver condición funcional/fundamento |
| DA-095 N10 | Consulta especializada de disponibilidad y respuesta con periodo/cobertura/límites |
| DA-095 N11–N15 | Condiciones/composición/cobertura y aplicabilidad antes de hechos |
| DA-095 N16–N22 | Hechos existentes pertinentes, valoración, no aplicabilidad o incertidumbre |
| DA-095 N23 → N12 | Relacionar fundamento antes de repetir, dentro del loop |
| DA-095 N24–N29 | Integrar activo, disponibilidad y condiciones, fuera del loop; conclusión y límites como contenido de respuesta |
| DA-095 N30–N35 | Revalidación, conservación exigible y reply al Gestor, sin nuevo alt por conservación |
| DA-095 N36–N38 | Motivo permitido y respuestas terminales de impedimento de consulta/respuesta |

No conversión uno a uno de nodos en mensajes. Una respuesta parcial de disponibilidad no cubre compromiso integral; condición desconocida no demuestra incumplimiento. No se activa, asigna, acredita evidencia nueva o registra utilización efectiva. Consulta anticipada no sustituye controles del momento de uso.

**Primer contraste material 2026-10-27 (§26.399): dos mensajes con ajustes.** Inspeccionados visualmente **DS-022 — Validar un Buque antes de su utilización como Recurso.jpg** y estructuralmente **fav(7).xmi** de esta aportación. Confirmados **cinco participantes, 43 mensajes, dos self-messages, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Se exportan 21 replies en vez de los 22 previstos por el tipo incorrecto de Informar impedimento de autorización.

**Ajuste 1 — M26 — Devolver límites de aplicabilidad, paso 26 de la guía.** Es Reply Message con origen **Valoración del uso y fundamento** y destino **Coordinación de validación del Buque**, como respuesta a **Delimitar aplicabilidad indeterminada** (M25). Tipo, extremos, nombre y Documentation ya conformes. Sus eventos de envío y recepción están exportados directamente en el loop, fuera del alt de aplicabilidad; la imagen también lo sitúa bajo el borde inferior de ese alt. Ambos eventos deben pertenecer al siguiente camino completo:

**Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [indeterminada].**

Situarlo después de **Delimitar aplicabilidad indeterminada** y antes de cerrar **Aplicabilidad de la condición**, al final de [indeterminada]. Corregir pertenencia de ambos eventos, no sólo apariencia gráfica. **Relacionar condición, fundamento y límites** (M27) y **Confirmar fundamento de la condición** (M28) permanecen después de cerrar ese alt, dentro del loop, ya conformes. No cambiar Documentation, origen/destino o tipo de M26 ni crear mensaje adicional.

**Ajuste 2 — M43 — Informar impedimento de autorización, paso 43 de la guía.** Cambiar **Synchronous Message** por **Reply Message**. Origen **Coordinación de validación del Buque**, destino **Gestor**, como respuesta directa a **Solicitar validación de un Buque** (M01). Ubicación **Autorización de validación → [no autorizada]**, después de **Devolver fundamento del impedimento de autorización** (M42), como respuesta terminal alternativa sin continuación por operandos hermanos. Extremos, nombre, Documentation y ubicación ya conformes; conservarlos. No crear mensaje adicional. Tras corregir el tipo habrá **21 síncronos —incluidos dos self-messages— y 22 replies**, manteniendo 43 mensajes.

**Resto conforme:** nombres, Documentation de diagrama, cinco participantes, 43 mensajes, seis fragmentos y doce operandos; operadores, guardas y jerarquía de fragmentos. Tipos y extremos de los otros mensajes conformes; ambos eventos de todos los demás pertenecen al operando esperado y el orden vertical es correcto. Replies conformes con extremos inversos a sus solicitudes. La Interaction no exporta Documentation independiente en esta aportación, sin atribuir omisión editable; la del diagrama está comprobada.

La imagen confirma precisión del Gestor, momentos/compromiso antes de activo/disponibilidad, respuesta especializada de disponibilidad antes de condiciones y Hechos interpretables sólo en aplicable. Fundamento de condición dentro del loop después del alt; síntesis de las tres dimensiones y revalidación fuera. Continuidad de la respuesta conserva sus dos alternativas; los otros tres replies terminales llegan al Gestor. Sin otros ajustes detectados. Activaciones automáticas admitidas sin número fijo o cambios imposibles exigidos.

CU-096, DA-095, DS-022 y sus guías mantienen **0.1 — En elaboración**. Contraste material DS abierto hasta corregir/verificar ambos ajustes; DA mantiene cierre §26.397 sin nueva exportación exigida. Revisión formal/global completa y primera consolidación posteriores, con fase En revisión guardada. Futura vista CU independiente. Fuentes y guías canónicas ya contienen estructura/tipo correctos; no se cambia comportamiento, nombres, Documentation o archivos aportados.

Evidencia: imagen libfile_b6fe6805b0848191ab5ed139b43e30fc; XMI libfile_8e5522d278e4819196eb901956fd41c1, SHA-256 47d41dfcf63cb2b0d13f45e24b6dfea26e7d2e002420a13658273bf9035d76d7. fav(7).xmi identifica esta aportación concreta.

**Corrección y cierre material 2026-10-27 (§26.400):** inspeccionados visualmente **DS-022 — Validar un Buque antes de su utilización como Recurso(1).jpg** y estructuralmente **fav(8).xmi** de esta aportación. Resueltos ambos ajustes de §26.399: **M26 — Devolver límites de aplicabilidad** tiene eventos de envío y recepción dentro de Aplicabilidad de la condición → [indeterminada], después de Delimitar aplicabilidad indeterminada y antes de cerrar el alt; **M43 — Informar impedimento de autorización** es Reply Message de Coordinación de validación del Buque hacia Gestor como respuesta a Solicitar validación de un Buque.

Conformes **cinco participantes, 43 mensajes —21 síncronos, incluidos dos self-messages, y 22 replies—, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Nombres, tipos, extremos, Documentation del diagrama, participantes, mensajes, fragmentos y operandos, guardas, jerarquía, pertenencia de ambos eventos y orden vertical conformes. Replies con extremos inversos a sus solicitudes; cuatro respuestas terminales alternativas a una misma solicitud inicial. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

La imagen confirma momentos/compromiso antes de activo/disponibilidad, respuesta especializada de disponibilidad antes de condiciones y Hechos interpretables sólo en aplicable. Relacionar condición, fundamento y límites y su reply permanecen dentro del loop después de cerrar el alt de aplicabilidad; síntesis conjunta de las tres dimensiones y revalidación fuera del loop. Continuidad de la respuesta y los cuatro replies terminales conservan alternativas sin continuación entre operandos hermanos. Activaciones automáticas aceptadas sin número fijo o ajustes imposibles exigidos. La Interaction no exporta Documentation independiente en esta aportación, sin atribuir omisión editable; la del diagrama está comprobada.

CU-096, DA-095, DS-022 y sus guías mantienen **0.1 — En elaboración**. Ambos contrastes materiales cerrados: DA-095 §26.397 y DS-022 §26.400. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 / DS-000 §17 y global ARQ-000 §21.18 de la unidad, con fase En revisión guardada antes de primera consolidación. Futura vista CU independiente. Sin cambios de comportamiento o Documentation canónica ni modificación de los archivos aportados.

Evidencia: imagen libfile_1ca50d9cef148191bd3e918f60d722ef; XMI libfile_69957afe74fc8191bcfe04162a447df7, SHA-256 e51e09bc5e32e6c07471645530c655c5688a16b84aed729949fe60f22937a553. fav(8).xmi identifica esta aportación concreta.

## 24. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: validación previa reconocible, Gestor canónico con facultad específica; propietario, capitán, Instructor o Buque no se convierten en Actores automáticos. Función, Rol y Permiso diferenciados. |
| 7–10 | Conforme | CU §3: un Buque, actividad/uso, ámbito y tiempos; activo, disponibilidad y condiciones integrados sin duplicar registro, asignación, disponibilidad completa o realización. |
| 11–17 | Conforme | CU §§5–10: referencias iniciales sin activo/disponible/aptitud positiva como precondiciones. Diez pasos, seis alternativas y cinco excepciones; uso sustentado, causa material decisiva, límites e impedimento de consulta/respuesta diferenciados. |
| 18–21 | Conforme | RF-REC-003/RN-REC-006 directos; RN-REC-001/002/003, RN-PRA-005 cuando corresponda y DOM-003 §§9.2–9.6 preservan naturaleza, compromiso y diferencia asignación/utilización. PRC contextuales no sustituidos. |
| 22–25 | Conforme | CU §§14–15 conserva fundamento exigible sin registro universal; histórico independiente de Auditoria y consulta sólo Administrador. Respuesta no acredita recepción/uso; fuentes sin duplicación íntegra. |
| 26 | Conforme | CU §17 diferencia consulta de fundamento, relación funcional y UML; contexto originador conserva controles y revalidación del momento de uso. |
| 27–28 | No aplicable | Sin include/extend confirmados; compartir recurso o solicitar disponibilidad no los establece automáticamente. |
| 29–34 | Conforme | Sin relaciones ornamentales o implementación; CU §18, selección §26.394 e históricos como contraste acotado, sin importar estructuras antiguas o depender de ellas para comprender el caso. |
| 35–39 | Conforme | Vista CU futura evaluada; DA representa dimensiones y síntesis. DS-022 justificado por compromiso previo a respuesta especializada de disponibilidad, condiciones y valoración conjunta, sin correspondencia uno a uno. |
| 40–42 | Conforme en alcance documental | Actor, Use Case, Association, extremos y Documentation cotejados con guía CU; reutilización sin duplicados prevista. Futura vista temática pendiente independientemente de DA/DS; no se atribuye su materialización a estos diagramas. |
| 43 | No aplicable | Caso nuevo antes de primera consolidación; sin cambio de comportamiento de casos consolidados/derivados. |
| 44–48 | Conforme | Índices/rutas y términos coordinados. Estado 0.1 En revisión previo a primera 1.0; sin pendientes esenciales conocidos del alcance; carencias de ejecución tratadas como límites. |

**Balance:** 45 conformes y tres no aplicables de 48, con alcance documental expreso de futura vista CU.

**Fuentes y alcance:** RF-REC-003 y RN-REC-006 releídos como obligación previa al uso de activo, disponible y condiciones; RN-REC-001/002/003 y RN-PRA-005 cuando corresponda delimitan naturaleza, adecuación, compromiso y condiciones especializadas. DOM-003 §§9.2–9.6 mantiene identidad, previsión, asignación y utilización diferentes; no asignación previa al Acta universal sin regla expresa. CU-091/DA-090/DS-020 preserva disponibilidad por identidad/finalidad/periodo, con cobertura y límites; CU-092 compatibilidad de transporte sólo cuando proceda. CU-011/PRC-011, CU-014/PRC-004, CU-012/PRC-012 y CU-013/PRC-013 conservan asignación, realización, Desplazamiento y acreditación nueva. RN-SEG-001 y RN-AUD-001/002/003 preservan acceso e histórico sin consulta de Auditoria por Gestor. Precedentes DA-010/013/087/090/091, DS-010 §§5.4–5.5 y DS-020, e histórico H2-REC-007 contrastados en §26.394/395; DS-021 como forma de guía/replies, sin importar capacitación profesional. Contraste acotado, sin nueva revisión material integral de anteriores. Normas CU-000 §25, DA-000 §19, DS-000 §§14.8/17, ARQ-000 §21.18, NOM-001 §14.4 y NOM-002/004, especialmente NOM-004 §§10.3–10.4. No nuevas RF/RN/PRC, campos activo/Estado universales, catálogos Tipo, autorizaciones, equipos o reglas legales externas inventados. No se certifica legislación externa ni aptitud real de un Buque concreto.

**Revisión global ARQ-000 §21.18 — 17 aspectos:**

| Aspecto | Dictamen y evidencia |
| --- | --- |
| Propósito | Conforme: Validación conjunta antes del uso sin activar, reservar, asignar o registrar utilización. |
| Alcance | Conforme: Un Buque, actividad/función, Empresa/ámbito, momentos y compromiso; tres dimensiones necesarias para positivo integral. |
| Estructura | Conforme: Cabeceras completas, índices y fuentes/guías separadas conforme a NOM-004. |
| Coherencia interna | Conforme: Diez pasos, seis alternativas, cinco excepciones y resultados corresponden a DA/DS sin igualdad obligatoria de elementos. |
| Coherencia con otros documentos | Conforme: Identidad, disponibilidad, condiciones, asignación y uso diferenciados; fuentes y comprobaciones especializadas preservadas. |
| Referencias | Conforme: Fuentes responsables y precedentes identificados; históricos como apoyo y futura vista CU no materializada por DA/DS. |
| Enlaces y rutas relativas | Conforme: Anclas y enlaces locales de seis documentos comprobados; CU-08, DA03 y rama DS existentes. Sin certificación universal de históricos/enlaces externos. |
| Dependencias | Conforme: Sin activo/disponibilidad/aptitud positivos, evidencia completa o asignación previos como entrada; carencias esenciales producen impedimento, otras límites. |
| Terminología | Conforme: Recurso contextual, activo, disponibilidad, compromiso, aptitud y causa decisiva distintos de Actor/Rol/Permiso y de activaciones UML. |
| Pendientes | Conforme: Sin esenciales conocidos del alcance; vista CU futura y primera consolidación independientes. |
| Ejemplos y escenarios | Conforme: Activo desconocido, causa negativa decisiva con otras lagunas, compromiso parcial/antiguo, alternativas, vacío/contradicción y conservación limitada revisados. |
| Estado | Conforme: CU/DA/DS y guías DA/DS 0.1 En revisión; guía CU 0.1 En elaboración con revisión documental completada y futura vista pendiente. |
| Versión | Conforme: 0.1 anterior a primera 1.0; sin Consolidado anticipado. |
| Fecha de revisión | Conforme: 2026-10-27; creación 2026-10-26 preservada. |
| Trazabilidad relevante | Conforme: Selección §26.394, desarrollo §26.395/398, cierres §26.397/400 y revisión §26.401 relacionados; ajustes N02/M26/M43 resueltos. |
| Normas aplicables | Conforme: 48 CU, 43 DA, 45 DS y 20 comprobaciones funcionales cubiertos por aplicabilidad. |
| Estructura activa del repositorio | Conforme: Fuentes por tipo/grupo, guías por tipo e índices coordinados; sin nuevos paquetes estructurales o implementación. |


**Revisión formal y global 2026-10-27 (§26.401):** CU-096: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-095: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**. DS-022: **45 criterios, 44 conformes y uno no aplicable (17)**. Veinte comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos del alcance.

CU-096, DA-095, DS-022 y guías DA/DS pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Contrastes materiales cerrados DA §26.397 y DS §26.400; N02, M26 y M43 conformes. Sin cambios de nombres, Documentation canónica, tipos, guardas o conexiones ni nueva exportación requerida. Todavía no se declara Consolidado.

**Primera consolidación 2026-10-27 (§26.402):** CU-096, DA-095, DS-022 y guías DA/DS alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.401), contrastes materiales cerrados DA §26.397 / DS §26.400 y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). DS: 45 criterios, 44 conformes y uno no aplicable (17). Veinte comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos del alcance consolidado.

Validación conjunta para un Buque, actividad/función, Empresa/ámbito y tiempos interpretables. Uso favorable integral sólo con activo, disponibilidad para el compromiso y condiciones exigibles suficientemente fundados. Registro, clasificación, previsión, asignación o utilización anterior no equivalen a esas comprobaciones. Compromiso/momentos antes de activo y disponibilidad, condiciones especializadas con aplicabilidad antes de hechos y fundamento por condición antes de repetir; síntesis conjunta fuera del bucle. Causa necesaria decisiva puede impedir uso con otros límites explícitos que no alteren su fundamento; datos desconocidos, contradicción no resuelta o comprobación parcial no se convierten en aptitud o incumplimiento ficticios.

DA conserva **39 nodos, dos particiones, 48 flujos, ocho decisiones, cinco Merge y 18 guardas**, incluida Documentation exacta de N02 y Fin comprobada en XMI. DS conserva **cinco participantes, 43 mensajes —21 síncronos, incluidos dos self-messages, y 22 replies—, seis fragmentos —cinco alt y un loop— y doce operandos/guardas**. Ambos eventos de M26 dentro de [indeterminada] y M43 Reply Message hacia Gestor conformes; cuatro replies terminales alternativos a la solicitud inicial. Activaciones automáticas admitidas sin número fijo. Sin cambios adicionales de nombres, tipos, Documentation, guardas o conexiones; no nueva exportación requerida.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. La consolidación no activa, reserva, asigna, acredita evidencia nueva o registra utilización efectiva del Buque, ni cierra su mantenimiento integral.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RF-REC-003/RN-REC-006 mantienen activo/disponible/condiciones antes de uso; RN-REC-001/002/003, RN-PRA-005 cuando corresponda y DOM-003 §§9.2–9.6 conservan naturaleza, compromiso, identidad/asignación/utilización y condiciones contextuales. Disponibilidad CU-091/DA-090/DS-020 aporta fundamento pertinente y vigente con cobertura/límites, sin copiar su recorrido interno. CU-092 conserva transporte sólo cuando proceda y no sustituye aptitud náutica. CU-011/PRC-011, CU-014/PRC-004, CU-012/PRC-012 y CU-013/PRC-013 mantienen asignación, realización, Desplazamiento y acreditación nueva. Precedentes antiguos DA-010/013, DS-010 §§5.4–5.5 y posteriores DA-087/090/091, DS-020 e histórico H2-REC-007 mantienen contraste acotado de §26.394/395, sin importar diseño histórico o nueva revisión material integral.

Revisados escenarios de activo desconocido, no activo/indisponibilidad decisivos con otras lagunas, resultado de disponibilidad parcial/antiguo o ausente, ausencia de conflictos con cobertura desconocida, compromiso con preparación/desplazamiento, causa necesaria incumplida, alternativa admitida con otra limitada, transporte no requerido, identidad/periodo esenciales no interpretables, contradicción, cero condiciones, acceso parcial y conservación parcial/fallida/indeterminada. No registro universal ni campos activo/Estado, listas de equipo, inspecciones, seguros, autorizaciones o reglas legales externas inventados. Revalidación antes de respuesta y controles del proceso que finalmente utiliza en momento exigible; sin garantía futura o reintento automático. Conservación sólo exigible, distinta del resultado material; emisión distinta de recepción y utilización efectiva. Histórico funcional independiente de Auditoria, consultable ésta sólo por Administrador del Sistema. Primera 1.0 conforme a NOM-001 §14.4; guías conforme a NOM-004 §§10.3–10.4. Modelo material sin cambios.
