# CU-095 — Validar un lugar para una actividad

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-095 — Validar un lugar para una actividad |
| **Identificador** | CU-095 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-26 |
| **Última revisión** | 2026-10-26 |
| **Descripción** | Permite al Gestor autorizado comprobar la validez funcional de un LugarPractica o LugarExamen identificado para una actividad, uso y referencia temporal concretos, valorando condiciones aplicables y hechos utilizables con fundamento y límites, sin registrar el lugar, designarlo oficialmente, asignarlo o acreditar su utilización efectiva. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · PRC-004/006/011/013 · CU-011/013/014/016/062/063/064/065/091/092 · DA-010/013/015/063/064 · DS-010 · CU-095 · DA-094 |
| **Dependencias** | RF-CEN-005 · RN-CEN-005 · RN-CEN-004/006 · RN-PRA-005 · RN-EVA-007 · DOM-003 §§7.8/9.11–9.13 · RN-SEG-001 · RN-AUD-001/002/003 · fuentes documentales, temporales y normativas aplicables |
| **Palabras clave** | lugar, LugarPractica, LugarExamen, actividad, adecuación, condiciones, vigencia, fundamento, límites |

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
- [21. Cierre del contraste material](#21-cierre-del-contraste-material)
- [22. Revisión formal y global](#22-revisión-formal-y-global)

---

## 1. Propósito

Comprobar con fundamento si un LugarPractica o LugarExamen satisface las condiciones aplicables a una actividad y uso concretos, conservando alcance y límites sin asignar, designar oficialmente o registrar utilización efectiva.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Requisito nuclear | RF-CEN-005 |
| Regla nuclear | RN-CEN-005 |
| Fuentes condicionadas | RN-PRA-005 / RN-EVA-007; RN-CEN-004/006 y DOM-003 §§7.8/9.11–9.13 |
| Procesos contextuales | PRC-004/006/011/013, sin nuevo PRC |
| Resultado | Validez sustentada, falta de validez decisiva o comprobación limitada; impedimento y límites de conservación diferenciados |

Selección §26.389; desarrollo §26.390. No se declara cerrada gestión integral de lugares, prácticas, convocatorias o recursos.

## 3. Alcance

Una solicitud sobre un lugar inequívocamente identificado en su función de LugarPractica o LugarExamen, una actividad concreta identificable, uso, Empresa/ámbito y referencia temporal interpretables. No se exigen ambos tipos de lugar ni se crean dos casos por su naturaleza. El término lugar no introduce una clase genérica Lugar. La validez para otro uso, actividad, grupo, convocatoria, ámbito o momento no se traslada automáticamente.

Centro, LugarPractica, LugarExamen y BuqueBase conservan sus responsabilidades aunque compartan dirección o espacio físico. Si la referencia ordinaria de Centro basta para una práctica, CU-014 conserva ese recorrido y no se crea o exige un LugarPractica para representar aulas o espacios internos. Esta consulta no resuelve una referencia insuficiente creando un lugar, cambiando su función o eligiendo otra identidad. Si falta la identidad funcional necesaria para la pregunta, se comunica impedimento y se mantiene la actuación responsable separada.

Para Examen se utiliza la convocatoria concreta cuando su información sea necesaria para determinar condiciones. La previsión de Acta/Plantilla no prevalece sobre la fuente oficial de TituloConvocatoriaExamen. Una convocatoria con varios lugares exige interpretar el lugar admisible o pertinente para el alcance individual cuando corresponda; no se presupone que todos los lugares admitidos sean intercambiables. Validar un candidato no lo designa oficialmente, no sustituye un lugar asignado ni modifica convocatoria o participación.

Se determinan las condiciones realmente exigibles y los momentos en que deben satisfacerse, conforme a fuentes identificables: naturaleza de actividad y uso, capacidad y grupo cuando procedan, instalaciones, medios, documentación o autorizaciones, vigencia, ámbito territorial/normativo, condiciones de convocatoria u otras pertinentes. No son campos obligatorios universales ni una lista cerrada de requisitos. Tipo puede clasificar función o actividad dentro del apartado admitido; una etiqueta o estar registrado no demuestra aptitud. No se inventan aforos, titulaciones, seguros, autorizaciones, distancias, plazos o reglas legales externas.

La condición se interpreta según su fuente y combinación: requisitos necesarios, condiciones comunes y alternativas sólo cuando estén realmente admitidas. No se inventa que todo sea acumulativo o que una alternativa exista. Si una alternativa íntegra y las condiciones comunes sustentan el alcance, la limitación de otra no utilizada no invalida automáticamente la conclusión. Un dato desfavorable sólo fundamenta falta de validez cuando es decisivo conforme a las reglas del uso. Datos contradictorios sin interpretación suficiente conservan límites; no se elige arbitrariamente entre fuentes.

Aplicabilidad antes de recuperar hechos protegidos de cada condición. Para las aplicables se utilizan hechos, documentación, acreditaciones o resultados de comprobaciones ya pertinentes y utilizables, con sujeto, procedencia, alcance, validez y vigencia suficientes. No aplicable no es prueba favorable o desfavorable; desconocimiento, acreditación pendiente, recuperación fallida, insuficiencia, incoherencia o acceso parcial no equivalen a invalidez material. CU-013/PRC-013 conserva aportación, subsanación y acreditación nueva: esta consulta no las ejecuta.

Cuando una condición del uso requiera disponibilidad u otra comprobación especializada, se utiliza un resultado existente pertinente, suficientemente fundado y vigente o se delimita lo que falta. No se ejecuta automáticamente CU-091 ni se duplica su recorrido de disponibilidad; CU-092 conserva compatibilidad de Buque/Remolque/Vehiculo. Una comprobación acotada de ciertas condiciones declara ese alcance y no se presenta como validación global del uso, disponibilidad, reserva o garantía futura. La Fecha de consulta no sustituye el momento exigible; tampoco se impone vigencia durante cualquier intervalo universal. Si el tiempo esencial de la pregunta no es interpretable hay impedimento; si la pregunta es conocida y faltan hechos de vigencia, hay limitación de valoración.

La síntesis diferencia validez sustentada para todas las condiciones necesarias del alcance, falta de validez fundada en condición decisiva o comprobación limitada/indeterminada cuando no se sustenta ninguna de las anteriores. La falta de datos no se convierte en falta de validez. Cero condiciones conocidas o expediente vacío tampoco sustentan validez ni invalidez. La respuesta identifica lugar, función, actividad/uso, ámbito, tiempo, fuentes, fundamento y límites permitidos; una validez parcial no certifica el resto del uso. Revalidación antes de responder sin reintento automático.

Fuera alta, modificación, baja o fusión del lugar; gestión de Persona/contactos, Documento/Enlace, Normativa/Configuracion o permisos; ocupación, reserva, búsqueda/selección de lugares, asignación de recursos, designación oficial o cambio de convocatoria, planificación, comunicación administrativa, participación, realización efectiva o Resultado académico. No clase Validez, atributo apto universal, registro o instantánea por consulta, ni autorización oficial producida por el resultado. Conservar fundamento sólo en la medida exigible; histórico funcional independiente de Auditoria, consultable ésta sólo por Administrador del Sistema. Documento externo con enlace estable conserva §26.322.

## 4. Actores

Gestor canónico según CU-000 §9.5 bis, con facultad específica sobre consulta y referencias. Propiedad del lugar, pertenencia a Empresa o función de Gestor no otorgan permiso universal. Lugar, Centro, Instructor, Alumno, organismo o fuente documental no son Actores interactivos confirmados en esta consulta.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita validar un lugar identificado para una actividad/uso concretos, de forma independiente o desde un contexto que necesita esa comprobación antes de actuar.

## 6. Precondiciones

1. Identidad de acceso y contexto de gestión identificables.
2. Referencias iniciales de lugar, actividad y pregunta formulada.

No se exige validez positiva, acreditación completa, reserva o asignación previas. Autorización, identidad y suficiencia del contexto se comprueban en el recorrido; no se presuponen por aportar un nombre o dirección.

## 7. Flujo principal

1. El Gestor solicita validar un lugar para una actividad.
2. El Sistema determina contexto y autorización específica de consulta y referencias.
3. El Gestor precisa lugar y función, actividad, uso, Empresa/ámbito y tiempo; el Sistema resuelve identidad y alcance sin sustituirlos o crear un lugar.
4. El Sistema determina condiciones y fuentes aplicables, combinaciones o alternativas admitidas, cobertura y momentos exigibles; distingue previsión organizativa de información oficial cuando corresponda.
5. Para cada condición potencial pendiente determina aplicabilidad, no aplicabilidad o incertidumbre antes de consultar sus hechos protegidos.
6. Para condición aplicable recupera hechos, acreditaciones y resultados existentes pertinentes y permitidos; comprueba suficiencia y coherencia y valora cumplimiento contextual. Con límites conserva incertidumbre; no ejecuta una acreditación o comprobación especializada nueva.
7. Relaciona condición, fundamento y límites antes de continuar, sin imponer registro persistente por iteración.
8. Fuera del recorrido interpreta conjuntamente condiciones, combinaciones, fuentes y cobertura. Determina validez sustentada para el alcance, falta de validez por condición decisiva o comprobación limitada/indeterminada conforme al fundamento disponible.
9. Revalida identidad/contexto, referencia temporal, fundamento y autorización y atiende conservación exigible.
10. Comunica conclusión, alcance, fundamento y límites permitidos, sin modificar lugar, designación, asignación, participación o realización.

## 8. Flujos alternativos

**A1 — Condición no aplicable (paso 5):** identificar y fundamentar sin recuperar sus hechos como aplicables ni tratarla como prueba favorable; relacionar y continuar.

**A2 — Aplicabilidad, hechos o cobertura limitados (pasos 4–6):** delimitar incertidumbre y continuar otras comprobaciones interpretables. Acreditación o resultado especializado pendiente no se simula ni se convierte en invalidez material.

**A3 — Alternativa admitida (paso 8):** sólo utilizarla cuando fuentes, condiciones comunes y cobertura permitan sustentar el alcance completo. La limitación de otra vía no utilizada se conserva sin veto universal.

**A4 — Falta de validez decisiva (paso 8):** fundamentar condición incompatible con el uso, atendiendo combinaciones/alternativas. Puede ser decisiva pese a otras lagunas si su fuente lo permite; no inferirla por mera ausencia de documentación.

**A5 — Comprobación limitada (paso 8):** sin conclusión material sustentable, comunicar lo conocido y lo no determinable. Cero condiciones, contradicción no resuelta o expediente vacío no aportan validez o invalidez ficticias.

**A6 — Inicio desde otro objetivo:** devolver una comprobación identificable y permitida; el proceso originador conserva controles y revalidación antes de actuar. Cambio esencial de lugar, función, actividad o tiempo exige nueva delimitación, sin reintento automático o include/extend.

## 9. Excepciones

**E1 — Facultad insuficiente:** impedir consulta o respuesta sin revelar información protegida y sin declarar inválido el lugar.

**E2 — Identidad o contexto esenciales no interpretables:** comunicar impedimento. No crear LugarPractica si basta Centro, sustituir por otro lugar o inventar convocatoria/tiempo para completar la pregunta.

**E3 — Fuentes o hechos insuficientes, no recuperados o incoherentes:** conservar límites de la condición/cobertura; otras comprobaciones interpretables conservan su valor. No fabricar capacidad, autorización, vigencia o resultado de disponibilidad.

**E4 — Respuesta sin vigencia o autorización suficiente:** impedir presentarla como actual/permitida, sin reintento automático o conclusión de invalidez material por ese motivo.

**E5 — Conservación exigible parcial, fallida o indeterminada:** comunicar resultado material conocido con límites de conservación; no recalcular validez ni afirmar cierre íntegro, registro universal o recepción acreditada.

## 10. Postcondiciones

**Validez sustentada:** conclusión fundada y acotada a lugar, función, actividad/uso, ámbito y tiempo; no designación oficial, reserva o asignación producida.

**Falta de validez decisiva:** condición y alcance fundamentados según fuentes, sin negar otros usos del lugar.

**Comprobación limitada:** hechos conocidos y lagunas diferenciados sin conclusión material ficticia. **Conservación limitada:** obligaciones de conservación no satisfechas o indeterminadas diferenciadas del resultado. **Impedimento:** motivo permitido, sin atribuir invalidez material. Lugar, fuentes, convocatorias y hechos de participación/realización permanecen sin modificar.

## 11. Reglas de negocio relacionadas

RN-CEN-005 nuclear. RN-CEN-004/006 distingue funciones aunque coincidan físicamente; RN-PRA-005 condiciona uso para práctica y RN-EVA-007 condiciones de convocatoria/lugar cuando proceda. RN-SEG-001 limita acceso; RN-AUD-001/002/003 preserva trazabilidad e histórico sin acceso de Gestor a Auditoria. Condiciones de documento, tiempo y normativa mantienen su fuente; no se definen umbrales o autorizaciones nuevos.

## 12. Requisitos funcionales relacionados

RF-CEN-005 directo. RF-CEN-004 conserva Centro/lugar diferenciados. RF-PRA-005 y RF-EVA-005 condicionados al uso; RF-REC-002 y objetivos CU-091/092 preservan comprobaciones especializadas sin ejecución automática. RF-DOC de evidencia/conservación aporta hechos utilizables, sin acreditar evidencia nueva. No RF/RN equivalente nuevo.

## 13. Procesos relacionados

PRC-004 utiliza condiciones y ubicación de realización; PRC-006 mantiene participación en convocatoria; PRC-011 asignación de recursos; PRC-013 acreditación de requisito mediante evidencia. Relaciones contextuales sin ejecución íntegra o nuevo PRC; validar lugar no consolida ninguno de esos objetivos.

## 14. Auditoría y trazabilidad

Relacionar lugar y función, actividad/uso, ámbito, momentos, condiciones/fuentes, hechos/resultados utilizados, conclusión y límites en la medida exigible. No registro o instantánea por consulta/iteración obligatorios. Histórico funcional independiente de Auditoria; consulta de ésta sólo Administrador del Sistema. Acceso a fundamento permitido no equivale a acceso de Auditoria.

## 15. Comunicaciones y resultados

Respuesta directa al Gestor o retorno permitido al contexto originador, con conclusión y alcance identificables. No se generan Notificaciones o comunicaciones a organismos obligatorias por validar. Emisión no demuestra recepción, designación oficial, disponibilidad futura o utilización efectiva.

## 16. Conceptos del dominio relacionados

LugarPractica, LugarExamen, Centro y BuqueBase diferenciados; Practica/ActaPractica, Examen/TituloConvocatoriaExamen y contexto individual cuando proceda, Tipo, Normativa, Fecha, evidencia/acreditación y fundamento. DOM-003 §§7.8/9.11–9.13 responsable. Tipo conserva jerarquía/extensibilidad, sin Grupo/Subgrupo o catálogo cerrado por diagrama.

## 17. Relaciones con otros casos de uso

CU-064/065 registra identidad; CU-011 asigna; CU-014 realiza práctica; CU-016 gestiona participación; CU-062/063 mantiene convocatoria oficial; CU-013 acredita; CU-091 disponibilidad y CU-092 compatibilidad especializada. Ninguno se ejecuta automáticamente al consultar validez. No include/extend confirmados ni duplicación por tener el mismo lugar como dato.

## 18. Representación UML y contraste de precedentes

| Precedente contrastado en §26.389 | Patrón o frontera | Aplicación |
| --- | --- | --- |
| DA-010 §§9.3–9.4; CU-011 flujo principal | Adecuación y condiciones dentro de asignación; disponibilidad, compatibilidad y selección diferenciadas | Consulta acotada sin buscar candidatos o consolidar asignación |
| DS-010 §5.4 | Condiciones del recurso como responsabilidad conceptual especializada | No crear lifeline por lugar/condición ni imponer un DS por analogía |
| DA-013 §§4.3/8.3; CU-014 pasos 5/8/17 | Centro suficiente o ubicación específica, condiciones y coherencia global de realización | No forzar LugarPractica o tramos ni gestionar realización desde la consulta |
| DA-015 §2 N06–N08/N14 y §3 | Condiciones de convocatoria y lugar, lugar asignado/efectivo y hechos individuales | No modificar lugar oficial, participación o Resultado por validar |
| DA-063/064; CU-064/065 §2 | Alta de identidad sin aptitud universal o asignación implícita | No repetir registro ni convertir existencia en validez |

Inventario-Fuentes-Historicas §10.7, H2-REC-008/009, distingue aptitud contextual, capacidad, vigencia/intervalo y lugar previsto/asignado/efectivo frente al oficial de convocatoria. Se conserva necesidad funcional, no clases ActaLugarPractica/ActaLugarExamen, atributos o métodos históricos. Contraste documental acotado de diagramas antiguos y recientes, sin nueva inspección visual/XMI de anteriores; fuentes vigentes prevalecen.

**DA justificado:** delimita función/uso, condiciones y momentos, aplicabilidad antes de hechos, fundamento por condición, valoración conjunta y resultados distintos de impedimento o conservación limitada. Una decisión de síntesis con tres salidas representa conclusiones excluyentes; no impone dos decisiones binarias por imitación de otro DA. Sin concurrencia real o Fork/Join.

**DS no adicionalmente justificado conforme a DS-000 §§5/6.1 en el alcance actual:** fuentes y hechos/resultados existentes son entradas de la comprobación; todavía no se confirma un intercambio entre responsabilidades cuya secuencia aporte claridad adicional suficiente al CU/DA. Dividir la misma comprobación en lifelines de condiciones/hechos/valoración, copiar DS-021 o repetir Actions como mensajes no constituye por sí solo esa justificación. DS-010 §5.4 respalda la responsabilidad especializada, sin obligar a subdividirla. La ausencia de un sistema externo no es el motivo. Se reevaluará si surge una colaboración temporal concreta —por ejemplo, una intervención responsable confirmada con respuesta propia—, sin inventarla ni reservar número ahora.

**Vista CU:** futura vista temática útil de recursos/logística y actividades, reutilizando Actor Gestor y Use Case sin UCD individual obligatorio. Inicio desde otro contexto no establece include/extend automáticamente.

**Use Case — Name:** Validar un lugar para una actividad

**Documentation exacta:**

> Permite al Gestor autorizado comprobar la validez funcional de un LugarPractica o LugarExamen identificado para una actividad, uso y referencia temporal concretos, valorando condiciones aplicables y hechos utilizables con fundamento y límites, sin registrar el lugar, designarlo oficialmente, asignarlo o acreditar su utilización efectiva.

**Association Gestor — Use Case, sin nombre — Documentation exacta:**

> El Gestor solicita validar un lugar para una actividad, precisa identidad funcional, uso, contexto y alcance temporal y recibe la conclusión, fundamento y límites permitidos, sin modificar el lugar ni solicitar por ello su asignación o designación oficial.

## 19. Criterios de aceptación

1. Gestor con facultad específica sobre lugar, actividad, contexto, información y respuesta antes de consultar hechos protegidos.
2. Identidad funcional LugarPractica o LugarExamen, actividad/uso, Empresa/ámbito y tiempo esenciales interpretables; no se exigen ambos tipos ni se inventa clase Lugar.
3. Centro suficiente para una práctica no obliga a crear LugarPractica, aulas, salas o tramos.
4. Coincidencia física con Centro, BuqueBase u otra función no fusiona identidades ni acredita adecuación.
5. Lugar previsto de Acta/Plantilla no prevalece sobre convocatoria oficial; validar candidato no designa, sustituye o modifica lugares oficiales.
6. Condiciones y combinaciones proceden de fuentes responsables; no catálogo cerrado, campos universales o alternativas inventadas.
7. Momentos exigibles diferenciados de Fecha de consulta y de intervalos universales no justificados.
8. Aplicabilidad antes de recuperar hechos de la condición; no aplicable no significa favorable y desconocida conserva límite.
9. Hechos, acreditaciones y resultados utilizados corresponden al lugar, función, uso, ámbito y tiempo pertinentes.
10. Pendiente, recuperación fallida, incoherencia, acceso parcial o falta de datos no se convierten automáticamente en invalidez material.
11. Fundamento por condición relacionado antes de repetir; valoración conjunta fuera del bucle.
12. Validez sustentada exige cobertura suficiente y conjunto necesario o vía íntegra realmente admitida con condiciones comunes satisfechas.
13. Falta de validez requiere condición decisiva conforme a fuentes; un dato aislado no veta alternativas válidas automáticamente.
14. Sin conclusión material suficiente se comunica comprobación limitada; cero condiciones o expediente vacío no prueban validez o invalidez.
15. Disponibilidad u otra comprobación requerida usa resultado pertinente y vigente o conserva límite, sin ejecutar automáticamente CU-091/092 o garantizar uso global.
16. Revalidación de contexto, vigencia del fundamento y autorización antes de respuesta; no garantía futura o reintento automático.
17. Conservación sólo exigible y sin registro universal; sus límites no cambian la validez material conocida.
18. No se crean acreditaciones, autorizaciones oficiales, reservas, asignaciones, participaciones o realizaciones ni se alteran fuentes.
19. Respuesta acotada a lugar/función/actividad/uso/ámbito/tiempo; emisión no acredita recepción o utilización efectiva.
20. Histórico funcional independiente de Auditoria; consulta de ésta sólo Administrador del Sistema.

## 20. Cuestiones abiertas y estado funcional

**1.0 — Consolidado.** Primera consolidación de CU-095/DA-094 y guía DA (§26.393), tras fase 0.1 En revisión guardada (§26.392), contraste material cerrado (§26.391) y comprobación global final. Sin pendientes esenciales conocidos del alcance consolidado. Futura vista CU independiente; sin DS adicional justificado.

Sin pendientes esenciales conocidos en la delimitación inicial; condiciones concretas no disponibles en ejecución se tratan como límites, sin suplir sus fuentes. Diagrama aportado y contraste material cerrado (§26.391); revisión formal/global completada (§26.392), comprobación final y primera consolidación realizadas (§26.393). Sin implementación o detalle estructural; DC-031 pausado.

## 21. Cierre del contraste material

**Contraste material cerrado 2026-10-26 (§26.391):** inspeccionados visualmente **DA-094 — Validar un lugar para una actividad.jpg** y estructuralmente **fav(3).xmi** de esta aportación. Coinciden **36 nodos, dos particiones, 45 flujos, ocho decisiones, cinco Merge y 18 guardas**. Nombres, tipos/marcadores, pertenencias, Documentation del diagrama, ambas particiones y todos los nodos —incluido Fin—, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

La imagen permite seguir Inicio en Gestor, solicitud, autorización y precisión de lugar/actividad/uso, condiciones y momentos antes del recorrido. Bucle por condiciones a la derecha, con tres ramas de aplicabilidad: sólo aplicable recupera hechos y comprobaciones utilizables. Valoración, no aplicabilidad e incertidumbre convergen antes de relacionar fundamento y volver al Merge de entrada. La valoración conjunta queda fuera del bucle. La síntesis conserva tres guardas excluyentes: validez sustentada, falta de validez decisiva y comprobación limitada, con acciones de conclusión propias antes de converger y revalidar. No se convierte información ausente en invalidez ni se certifica el uso por existir el lugar.

Impedimentos iniciales, de contexto o sobrevenidos convergen en su Merge; conservación exigible diferenciada de validez material; tres comunicaciones terminales llegan al mismo Fin. Nombres y guardas legibles, cruces iniciales diferenciados con puentes. Actions con una entrada y una salida; N12 y N22 con tres alternativas, otras seis decisiones binarias; cinco Merge de alternativas, sin Fork/Join. Todos los nodos alcanzables y con recorrido hasta Fin; sin reintento automático. Fin tiene Documentation exacta comprobada en XMI sin exigir mostrarla en imagen.

CU-095, DA-094 y ambas guías mantienen **0.1 — En elaboración**. El siguiente paso es revisión formal/global completa de la unidad y fase En revisión guardada antes de primera consolidación. Se mantiene evaluación sin DS adicional justificado; futura materialización/contraste de vista CU independientes. Sin cambios de comportamiento, nombres, Documentation canónica, guardas, tipos o conexiones; no nueva exportación requerida. No se modifican los archivos aportados. Quedan disponibles las fuentes, guías y referencias preparadas en §26.390, cuyo guardado anterior no había quedado completado.

Evidencia: imagen libfile_4342826eb450819190e6ea540db1d55e; XMI libfile_68a2829bab348191b423aff95df39d66, SHA-256 cf169a7e7a2005c3ee526b22daaf087ec6d5768ce21d4d83c50465e8b5e28697. fav(3).xmi identifica esta aportación concreta, sin confundir exportaciones anteriores con igual nombre.

## 22. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: objetivo reconocible, Gestor canónico con facultad específica. LugarPractica/LugarExamen son sujetos, no Actores; función, propiedad, Rol y Permiso diferenciados. |
| 7–10 | Conforme | CU §3: una consulta de validez para lugar/función, actividad/uso, ámbito y tiempo; dos naturalezas dentro del mismo objetivo. Sin duplicar alta, asignación, acreditación o realización. |
| 11–17 | Conforme | CU §§5–10: referencias iniciales sin validez positiva como precondición. Diez pasos, seis alternativas y cinco excepciones; resultados materiales, límites de conservación e impedimento diferenciados. |
| 18–21 | Conforme | RF-CEN-005/RN-CEN-005 directos; RN-PRA-005/RN-EVA-007 condicionados. DOM-003 §§7.8/9.11–9.13 conserva Centro suficiente, funciones y lugar oficial. PRC contextuales no sustituidos. |
| 22–25 | Conforme | CU §§14–15: fundamento exigible sin registro universal; histórico independiente de Auditoria, consultable sólo por Administrador. Respuesta no acredita recepción o uso efectivo; fuentes sin duplicación íntegra. |
| 26 | Conforme | CU §17 diferencia relaciones funcionales y UML; el contexto originador conserva decisión, controles y revalidación. |
| 27–28 | No aplicable | Sin include/extend confirmados; compartir lugar o utilizar una comprobación no los justifica automáticamente. |
| 29–34 | Conforme | Sin relaciones ornamentales o implementación. CU §18, selección §26.389 e históricos como apoyo acotado, sin importar clases/códigos previos ni depender de ellos para comprender el caso. |
| 35–39 | Conforme | Vista CU temática futura evaluada; DA por aplicabilidad y síntesis justificado. DS evaluado sin colaboración temporal adicional suficiente confirmada; no rechazado por falta de sistema externo. |
| 40–42 | Conforme en alcance documental | Actor, Use Case, Association, extremos y Documentation cotejados con guía CU. Reutilización prevista sin duplicados; materialización/contraste de futura vista temática pendientes independientemente del DA. |
| 43 | No aplicable | Caso nuevo antes de primera consolidación; sin cambios de comportamiento en casos consolidados o derivados. |
| 44–48 | Conforme | Índices/rutas coordinados; términos y estado 0.1 En revisión coherentes con normas. Sin pendientes esenciales conocidos del alcance; datos no disponibles en ejecución conservan límites. |

**Balance:** 45 conformes y tres no aplicables de 48; futura vista CU con alcance documental expreso.

**Fuentes y alcance:** RF-CEN-005 y RN-CEN-005 directos; RN-CEN-004/006 y DOM-003 §§7.8/9.11–9.13 para funciones, Centro suficiente, lugar previsto/asignado/efectivo y fuente oficial de convocatoria. RN-PRA-005 y RN-EVA-007 releídos como condiciones según sujeto/contexto y momento exigible, no catálogo universal. CU-014/PRC-004 conserva realización, CU-016/PRC-006 participación, CU-011/PRC-011 asignación y CU-013/PRC-013 acreditación nueva; CU-062/063 mantiene convocatoria oficial. CU-091/092 conserva comprobaciones especializadas: utilizar resultado existente pertinente o conservar límite no ejecuta automáticamente esos objetivos. RN-SEG-001 y RN-AUD-001/002/003 preservan acceso, fundamento e histórico sin consulta de Auditoria por Gestor. Precedentes DA-010/013/015/063/064 y DS-010 §5.4 e históricos H2-REC-008/009 contrastados en §26.389/390, sin nueva revisión material integral o importación de estructuras antiguas. Normas: CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4 y NOM-002/004, especialmente NOM-004 §§10.3–10.4. Sin nuevas RF/RN/PRC, autorizaciones, aforos, equivalencias o reglas externas inventadas; no se certifica legislación externa ni validez real de un lugar concreto.

**Revisión global ARQ-000 §21.18 — 17 aspectos:**

| Aspecto | Dictamen y evidencia |
| --- | --- |
| Propósito | Conforme: Validar un lugar para un uso concreto sin asignar, designar oficialmente o registrar utilización. |
| Alcance | Conforme: LugarPractica o LugarExamen, identidad/función, actividad/uso, Empresa/ámbito y tiempo interpretables; un solo objetivo. |
| Estructura | Conforme: Cabeceras estándar, índices y fuentes/guías separadas; secciones responsables claras. |
| Coherencia interna | Conforme: Diez pasos, seis alternativas y cinco excepciones corresponden a DA y resultados; síntesis de tres ramas excluyentes. |
| Coherencia con otros documentos | Conforme: Centro suficiente, fuente oficial de convocatoria y funciones distintas preservadas; alta, asignación y acreditación independientes. |
| Referencias | Conforme: Fuentes responsables y precedentes identificados; históricos sólo apoyo, futura vista CU no declarada materializada. |
| Enlaces y rutas relativas | Conforme: Anclas y enlaces locales de los cuatro documentos comprobados; carpetas CU-08 y DA03 existentes. Sin certificación universal de enlaces históricos/externos. |
| Dependencias | Conforme: Sin validez positiva, acreditación completa, reserva o asignación previas impuestas; carencias esenciales producen impedimento, otras límites. |
| Terminología | Conforme: Lugar funcional, Centro, validez, uso y fuente oficial conservan significado; sin clase Lugar/Validez o atributo apto universal. |
| Pendientes | Conforme: Sin esenciales conocidos del alcance; vista CU futura y primera consolidación mantienen tratamiento independiente. |
| Ejemplos y escenarios | Conforme: Centro suficiente, lugar oficial distinto, varios lugares admitidos, falta de capacidad decisiva, resultados especializados limitados y vacío/contradicción revisados. |
| Estado | Conforme: CU/DA y guía DA 0.1 En revisión; guía CU 0.1 En elaboración con revisión documental completada y futura materialización pendiente. |
| Versión | Conforme: 0.1 anterior a primera 1.0; sin Consolidado anticipado. |
| Fecha de revisión | Conforme: 2026-10-26; creación preservada. |
| Trazabilidad relevante | Conforme: Selección §26.389, desarrollo §26.390, cierre material §26.391 y revisión §26.392 relacionados. |
| Normas aplicables | Conforme: 48 criterios CU, 43 DA, 20 comprobaciones funcionales y evaluación DS revisados por aplicabilidad. |
| Estructura activa del repositorio | Conforme: Fuentes por tipo/grupo, guías por tipo e índices coordinados; sin nuevas clases, tablas o implementación. |


**Revisión formal y global 2026-10-26 (§26.392):** CU-095: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-094: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos del alcance.

CU-095, DA-094 y guía DA pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Contraste material DA cerrado (§26.391); sin cambios de nombres, Documentation canónica, tipos, guardas o conexiones y sin nueva exportación requerida. Se mantiene evaluación sin DS adicional justificado; todavía no se declara Consolidado.

**Primera consolidación 2026-10-26 (§26.393):** CU-095, DA-094 y guía DA alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.392), contraste material cerrado (§26.391) y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos en el alcance consolidado.

Validación acotada a LugarPractica o LugarExamen, función, actividad/uso, Empresa/ámbito y tiempo interpretables. Centro suficiente no exige crear LugarPractica, y previsión de Acta/Plantilla no prevalece sobre fuente oficial de convocatoria. Condiciones y momentos proceden de fuentes responsables; aplicabilidad antes de hechos protegidos, fundamento por condición antes de repetir y valoración conjunta fuera del bucle. Validez requiere cobertura suficiente y conjunto necesario o vía íntegra admitida con condiciones comunes; falta de validez exige condición decisiva conforme a sus fuentes. Falta de datos, expediente vacío, contradicción no resuelta o resultados especializados pendientes conservan límites, sin fabricar validez o invalidez.

DA conserva **36 nodos, dos particiones, 45 flujos, ocho decisiones, cinco Merge y 18 guardas**. Documentación completa, incluida Fin, comprobada en fav(3).xmi. N12 y N22 mantienen tres alternativas; otras seis decisiones sí/no. Cinco Merge de alternativas sin concurrencia y tres comunicaciones terminales a Fin. Sin cambios adicionales de nombres, tipos, Documentation, guardas o conexiones; no nueva exportación requerida.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. Se mantiene evaluación sin DS adicional justificado, sin número reservado. Esta consolidación no asigna el lugar, lo designa oficialmente, acredita evidencia nueva o registra utilización efectiva, ni cierra la gestión integral de lugares o actividades.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RF-CEN-005/RN-CEN-005 directos, RN-CEN-004/006 y DOM-003 §§7.8/9.11–9.13 conservan funciones y ubicación; RN-PRA-005/RN-EVA-007 condicionan práctica/convocatoria y momentos realmente exigibles. CU-011/PRC-011, CU-014/PRC-004, CU-016/PRC-006, CU-013/PRC-013 y CU-062/063 conservan asignación, realización, participación, acreditación nueva y convocatoria oficial. Disponibilidad CU-091 o compatibilidad CU-092 no se ejecutan automáticamente: resultado existente pertinente y vigente o límite explícito. Precedentes DA-010/013/015/063/064, DS-010 §5.4 e históricos H2-REC-008/009 de §26.389/390 mantienen contraste acotado, sin importar estructura anterior o nueva revisión material integral.

Revisados escenarios de Centro suficiente sin lugar específico, funciones coincidentes físicamente, lugar previsto distinto del oficial, convocatoria con varios lugares sin intercambiabilidad universal, condición necesaria incumplida, alternativa completa con otra limitada, capacidad o autorización decisiva según fuente, resultado especializado ausente o fuera de tiempo, identidad/tiempo esenciales no interpretables, acceso parcial, cobertura desconocida, cero condiciones, contradicción y conservación parcial/fallida/indeterminada. Revalidación antes de responder; conservación sólo exigible y diferenciada del resultado material. Sin aforos, autorizaciones, equivalencias, requisitos universales o normas externas inventados. Emisión distinta de recepción y uso efectivo; histórico funcional independiente de Auditoria, consultable ésta sólo por Administrador del Sistema. Primera 1.0 conforme a NOM-001 §14.4; guías conforme a NOM-004 §§10.3–10.4. Modelo material sin cambios.
