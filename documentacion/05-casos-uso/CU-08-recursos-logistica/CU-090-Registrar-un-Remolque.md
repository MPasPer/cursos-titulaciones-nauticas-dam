# CU-090 — Registrar un Remolque

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-090 — Registrar un Remolque |
| **Identificador** | CU-090 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-25 |
| **Última revisión** | 2026-10-25 |
| **Descripción** | Permite al Gestor autorizado registrar la identidad funcional reutilizable de un Remolque o reconocer uno existente inequívoco admisible sin duplicarlo, conservando información y fundamento exigibles y comunicando el resultado real, sin acreditar disponibilidad, capacidad o compatibilidad ni crear conductor, relaciones o traslados automáticamente. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · CU-011 · CU-012 · CU-088 · CU-089 · CU-090 · DA-089 |
| **Dependencias** | RF-REC-010 · RN-REC-013 · RF-REC-001/002/005/006 · RN-REC-001/002/003/008/009 · RN-SEG-001 · RN-AUD-001/002/003 · RN-CFG-009 |
| **Palabras clave** | Remolque, transporte, logística, alta, identidad, Gestor, compatibilidad, histórico, reconocimiento |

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

Disponer de una identidad funcional reutilizable de Remolque mediante alta nueva controlada o reconocimiento de existente inequívoco admisible. Su finalidad es transportar elementos compatibles, especialmente Buques transportables, sin requerir Buque, Vehiculo o Desplazamiento concretos.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Requisito nuclear | RF-REC-010 |
| Regla nuclear | RN-REC-013 |
| Proceso específico | Sin PRC propio confirmado |
| Resultado | Alta nueva conservada, Remolque existente reconocido, no confirmación, impedimento previo o conservación limitada |

Selección §26.357; inicio §26.358.

## 3. Alcance

Una propuesta de identidad de Remolque con información y fundamento suficientes según contexto y fuentes responsables. Registro funcional distinto de inscripción oficial, propiedad, reserva o habilitación de uso. No matrícula, propietario, documento, conductor, Buque, Vehiculo o Desplazamiento universales obligatorios sin fuente responsable.

Contrastar antecedentes autorizados para distinguir identidad nueva de existente inequívoca. Coincidencias parciales de denominación, referencia declarada, ubicación o titular no demuestran identidad. Antecedentes desconocidos, ambigüedad o conflicto esenciales no permiten alta ficticia, duplicación, fusión, sustitución o edición silenciosa. Existente admisible reconocido sin completar, corregir o reactivar sus datos en esta solicitud.

Remolque existe independientemente de un Buque o Vehiculo concretos. Puede transportar distintos elementos compatibles; una necesidad logística puede motivar el registro sin producir traslado o requerir una combinación previa. Compatibilidad Buque–Remolque distinta de Remolque–Vehiculo: ninguna se infiere de la otra ni del alta, sin relación directa Buque–Vehiculo. La combinación prevista/efectiva pertenece a Desplazamiento.

Características, capacidad, clasificaciones, documentación, mantenimiento e inspecciones se interpretan según sus fuentes. Conservar datos declarados no acredita vigencia, capacidad suficiente, disponibilidad, cumplimiento o aptitud para cualquier uso. Tipo sólo cuando corresponda; no repertorio específico de Remolque confirmado en esta selección ni catálogo de Buque o Vehiculo trasladado por analogía. No inventar códigos, ramas, atributos, valores por defecto o profundidad fija para completar el alta.

El ámbito de Empresa y referencias se valora cuando corresponda sin inventar propiedad, asociación estructural o permiso universal entre ámbitos. El Gestor no necesita ser conductor o propietario por esta actuación.

Fuera: mantenimiento/baja/reactivación de Remolque existente, registro de Buque o Vehiculo, fusión, inscripción oficial, propiedad, conductor/habilitación, contacto/Documento/Enlace, compatibilidad, asignación CU-011, reserva, Desplazamiento CU-012, mantenimiento realizado, carga masiva o implementación. Registrar no sustituye RF-REC-005 o las comprobaciones del uso concreto.

## 4. Actores

Gestor canónico de gestión ordinaria según CU-000 §9.5 bis, con facultad específica de registro y ámbito real, incluidas referencias y Empresas pertinentes. Su condición, titularidad declarada o acceso a una actividad no conceden permiso universal. Remolque, Vehiculo, conductor, propietario o proveedor no se convierten en Actores por ser información de la propuesta.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

No propietario, conductor, Administrador o proveedor obligatorios. No servicio externo de identificación o validación confirmado.

## 5. Disparador

El Gestor solicita registrar un Remolque reutilizable con referencias y contexto iniciales. Una necesidad de transportar elementos compatibles puede motivarlo sin que el Buque, Vehiculo o Desplazamiento concretos deban existir o completarse en esta actuación.

## 6. Precondiciones

1. Identidad de acceso y contexto identificables.
2. Referencias iniciales suficientes para precisar el Remolque propuesto e iniciar contraste.
3. Fuentes responsables identificables para valorar información y alcance.

No exigir Remolque inexistente como precondición: identidad, autorización, antecedentes y admisibilidad se comprueban en el flujo. No presumir Buque, Vehiculo, conductor, compatibilidad o disponibilidad.

## 7. Flujo principal

1. El Gestor solicita registrar un Remolque con referencias y contexto iniciales.
2. El Sistema determina contexto, identidad de acceso y autorización de actuación y ámbito.
3. Recupera antecedentes y reglas permitidos, contrasta el remolque y comprueba identidad y correspondencia suficientes.
4. El Gestor precisa propuesta, características, fundamento y alcance pertinentes.
5. El Sistema valora conjuntamente información, clasificación, identidad y admisibilidad.
6. Distingue identidad nueva de Remolque existente inequívoco admisible; si es existente, sigue reconocimiento A1.
7. Para identidad nueva, presenta propuesta y alcance para confirmación.
8. El Gestor confirma la propuesta concreta de alta.
9. El Sistema revalida autorización, identidad, antecedentes, información, reglas y propuesta antes de registrar.
10. Registra identidad nueva e información admitida y conserva fundamento, alcance, actor/origen y Fechas e histórico exigibles.
11. Comprueba alcance real de conservación.
12. Comunica identidad registrada y alcance sin acreditar disponibilidad, aptitud, asignación o uso.

## 8. Flujos alternativos

**A1 — Remolque existente (paso 6):** revalidar identidad, autorización, admisibilidad y trazabilidad exigible antes de comunicar referencia existente. No alta duplicada, edición o reactivación. Reconocer existencia no demuestra disponibilidad o compatibilidad para un traslado.

**A2 — No confirmación (paso 8):** propuesta nueva no aplicada, sin alta por esa propuesta. Distinta de fallo posterior, baja o reversión.

**A3 — Nueva propuesta:** cambios sustanciales requieren otra valoración y confirmación en nueva solicitud, sin repetición automática.

**A4 — Necesidad contextual:** disponer de Remolque puede servir a otra actuación; no completa ni autoriza conductor, relación de compatibilidad, asignación o Desplazamiento.

## 9. Excepciones

**E1:** facultad insuficiente: impedir sin recuperar o mostrar información protegida.

**E2:** información inicial, antecedentes o correspondencia no interpretables: no convertir desconocimiento en identidad nueva ni seleccionar otro Remolque por semejanza.

**E3:** propuesta insuficiente/inadmisible, identidad ambigua o clasificación incompatible: impedir sin duplicar, fusionar o corregir otro Remolque.

**E4:** cambio esencial antes de registrar o reconocer, incluido existente surgido después de confirmar: impedir propuesta anterior; no cambiar silenciosamente a alta, edición o reconocimiento no revalidado.

**E5:** conservación parcial/fallida/indeterminada: delimitar hechos y obligaciones no satisfechas y comunicar límites sin alta íntegra ficticia, ausencia de efectos, reintento o rollback supuestos. Fallo de respuesta no prueba recepción ni revierte registro válido.

## 10. Postcondiciones

**Alta nueva conservada:** identidad inequívoca, información admitida, alcance y obligaciones exigibles comprobados; Remolque reutilizable sin relaciones o uso automáticos.

**Existente reconocido:** referencia existente y alcance suficientemente sustentados bajo autorización vigente, sin alta nueva o modificación.

**No confirmación/impedimento previo:** no se crea el Remolque por esta propuesta.

**Conservación limitada:** hechos conocidos y límites comunicados sin garantizar ausencia de efectos o reversión. Ningún desenlace acredita por sí solo disponibilidad, adecuación, propiedad, inscripción oficial o uso.

## 11. Reglas de negocio relacionadas

RN-REC-013 nuclear. RN-REC-001/002/003/008/009 distingue recurso, adecuación/disponibilidad, compatibilidad y Desplazamiento. RN-SEG-001 autoriza actuación; RN-AUD-001/002/003 preserva histórico y trazabilidad; RN-CFG-009 contextualiza Tipo. No matrícula, conductor, documentación o inspecciones universales inventados.

## 12. Requisitos funcionales relacionados

RF-REC-010 nuclear. RF-REC-001/002/005/006 delimita recurso, asignación, compatibilidad y traslado, sin atribuirle alta completa previamente detallada. RF-CFG-005 para Tipo cuando proceda; Fechas funcionales según fuentes responsables si son exigibles. No nuevas RN/RF en esta fase.

## 13. Procesos relacionados

Sin PRC de alta propio confirmado. CU-012 §3 y PRC-012 §2 conservan combinación prevista/efectiva y condiciones del traslado; sus apartados revisados no detallan alta autónoma de Remolque. Pueden utilizar información del recurso sin asumir todos sus objetivos. Selección §26.357 y DOM-003 §§9.8–9.9 fundamentan esta delimitación sin copiar procedimiento histórico o imponer nuevo PRC.

## 14. Auditoría y trazabilidad

Conservar identidad, información admitida, fundamento, alcance, actor/origen y Fechas e histórico exigibles. Reconocimiento sólo con trazabilidad aplicable; sin registro adicional universal por cada paso. Auditoria complementa, no sustituye información funcional; su consulta continúa exclusivamente administrativa. No versionado físico universal, copia íntegra, borrado o reparación automáticos.

## 15. Comunicaciones y resultados

Respuesta al Gestor distingue alta nueva, existente reconocido, no confirmación, impedimento y conservación limitada. Emitir respuesta no acredita recepción. No notificación externa, verificación registral, sincronización de inventarios o habilitación automática por registrar.

## 16. Conceptos del dominio relacionados

Remolque con identidad independiente y reutilizable; características, capacidad, Tipo, contexto, Fecha e histórico. Buque, Vehiculo, compatibilidad y utilización mantienen significado propio según DOM-003 §§9.8–9.9. Compatibilidad potencial no acredita uso; sin relación directa Buque–Vehiculo inferida, superclase Recurso, atributos o tablas nuevos definidos desde el CU.

## 17. Relaciones con otros casos de uso

CU-012 / PRC-012 conservan Desplazamiento y combinación prevista/efectiva; CU-011 asigna recursos. CU-090 no los ejecuta automáticamente. CU-088 registra Buque y CU-089 registra Vehiculo; ninguno registra el Remolque por esta solicitud. Compatibilidades Buque–Remolque y Remolque–Vehiculo conservan su actuación responsable y no se crean con el alta. Contactos, Documentos, Enlaces, conductor/habilitación y mantenimiento mantienen objetivos propios. Sin include/extend/generalización por compartir contexto u orden temporal; ningún Actor o diagrama consolidado cambia.

## 18. Representación UML canónica

**Use Case — Name:** Registrar un Remolque

**Documentation exacta:**

> Permite al Gestor autorizado registrar la identidad funcional reutilizable de un Remolque o reconocer uno existente inequívoco admisible sin duplicarlo, conservando información y fundamento exigibles y comunicando el resultado real, sin acreditar disponibilidad, capacidad o compatibilidad ni crear conductor, relaciones o traslados automáticamente.

**Actor:** Gestor canónico de §4.

**Association:** Gestor — Registrar un Remolque, sin nombre visible.

**Documentation exacta:**

> El Gestor solicita registrar un Remolque, precisa información, características y alcance pertinentes, confirma o descarta la propuesta de identidad nueva y recibe la identidad conservada o reconocida, los impedimentos o los límites conocidos.

[DA-089](../../07-diseno/DA-diagramas-actividad/03-planificacion-y-recursos/DA-089-Registrar-un-Remolque.md) justificado por facultad, identidad, admisibilidad, reconocimiento/alta nueva, confirmación, revalidación y conservación. DS evaluado según DS-000 §§5/6.1: no colaboración temporal adicional suficiente frente al CU/DA; no proveedor registral, verificador o servicio inventado. Sin nuevo DS reservado; reevaluar si aparece interacción responsable nueva.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-090-Implementacion-Visual-Paradigm.md`). Futura vista temática útil, sin UCD individual obligatorio.

## 19. Criterios de aceptación

1. Gestor canónico con facultad específica y ámbito real.
2. Remolque con identidad independiente de Buque, Vehiculo y traslado.
3. Antecedentes contrastados sin identidad por semejanza, duplicación o fusión.
4. Existente reconocido sin alta, edición o reactivación implícitas.
5. Identidad nueva con propuesta confirmada y revalidada.
6. Clasificaciones sustentadas, sin catálogo de Buque/Vehiculo ni opciones por defecto inventadas.
7. Información e histórico exigibles conservados antes de comunicar alta completa.
8. No confirmación e impedimento previo distintos de conservación limitada posterior.
9. Sin disponibilidad, capacidad suficiente, compatibilidad, habilitación o uso inferidos; las dos compatibilidades permanecen independientes.
10. Fuentes y guías coordinadas; contraste material cerrado §26.359 y revisión formal/global completada §26.360; primera consolidación completada §26.361.

## 20. Cuestiones abiertas y estado funcional

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.361 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.359. Sin pendientes esenciales conocidos; esta fase se guarda antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste (estados de fases anteriores):**

**Contraste material cerrado 2026-10-25 (§26.359):** inspeccionados visualmente **DA-089 — Registrar un Remolque.jpg** y estructuralmente **fav(6).xmi** de esta aportación. Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama, ambas particiones y los 27 nodos —incluido Fin—, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales pendientes en Visual Paradigm.

La imagen permite seguir alta nueva, reconocimiento de existente, no confirmación, impedimentos y conservación limitada. N24 reúne cinco impedimentos alternativos y cinco comunicaciones terminales llegan al mismo Fin. Nombres completos, guardas legibles y cruces con puentes diferenciados de conexiones; Actions con una entrada y una salida, sin bucles o sincronización impuestos. La guarda no de N12 → N23 diferencia no confirmación de fallos. Documentation de Fin comprobada en XMI, sin exigir que aparezca en imagen.

Registrar Remolque no acredita disponibilidad, capacidad suficiente, compatibilidad o habilitación del conductor ni crea Buque, Vehiculo, relaciones, asignaciones o traslados automáticamente. Compatibilidades Buque–Remolque y Remolque–Vehiculo permanecen independientes; no relación directa Buque–Vehiculo inferida.

CU-090, DA-089 y ambas guías mantienen **0.1 — En elaboración**. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18, con fase En revisión guardada antes de primera consolidación. Futura materialización y contraste de vista CU independientes, no acreditados por el DA. Sin DS adicional reservado. No se modifican archivos aportados ni comportamiento funcional.

Evidencia de esta revisión: imagen libfile_b4dede062f608191a74ef2268d47597c; XMI libfile_c85e816840ec81918bdaac7656ce87e7, SHA-256 a242fe9dd7088b1885d1aa21c9c362ca92f3adfa47ea6c621a5d603a3ac5e4a9. El nombre fav(6).xmi identifica esta aportación concreta.

**0.1 — En elaboración.** Contraste material cerrado (§26.359), sin diferencias pendientes en Visual Paradigm. Revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y primera consolidación pendientes; esta última requiere fase En revisión guardada. Futura vista CU y contraste independientes.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: identidad funcional reutilizable de Remolque y Gestor canónico con facultad específica. Buque, Vehiculo, conductor, propietario y referencias son información; no Actores obligatorios ni autorización universal. |
| 7–10 | Conforme | CU §§2–3/17: registro independiente de Buque CU-088 y Vehiculo CU-089, asignación CU-011 y Desplazamiento CU-012. Sin macrogestión de recursos, mantenimiento o alta por característica. |
| 11–17 | Conforme | CU §§5–10: disparador y precondiciones coherentes, sin inexistencia, conductor, Buque o Vehiculo previos obligatorios. Cuatro alternativas y cinco excepciones; cinco desenlaces con postcondiciones diferenciadas. |
| 18–21 | Conforme | RN-REC-013/RF-REC-010 nucleares y fuentes REC/SEG/AUD/CFG; DOM-003 §§9.8–9.9. CU-012 §3 / PRC-012 §2 como fronteras, sin PRC de alta o catálogo específico de Tipo inventados. |
| 22–25 | Conforme | CU §§11–16: histórico independiente de Auditoria y consulta administrativa exclusiva; respuesta no acredita recepción, disponibilidad o reversión. Fuentes referenciadas sin duplicación íntegra. |
| 26 | Conforme | CU §17 diferencia fronteras funcionales y relaciones UML; alta no ejecuta compatibilidad, asignación CU-011 o Desplazamiento CU-012. |
| 27–28 | No aplicable | Sin include/extend confirmados; compartir Remolque, contexto o secuencia no los justifica. |
| 29–34 | Conforme | Sin relaciones ornamentales, verificación registral o tecnología impuestas. Contraste histórico acotado en selección §26.357 como apoyo, sin atribuir procedimiento de alta no confirmado ni importar campos o validaciones antiguas. |
| 35–39 | Conforme | CU §18 evalúa futura vista temática, DA por decisiones/desenlaces y DS sin colaboración temporal adicional suficiente; no correspondencia textual uno a uno obligatoria. |
| 40–42 | Conforme en alcance documental | Gestor, Use Case y Association con extremos/Documentation cotejados con guía. Materialización y contraste de futura vista CU pendientes explícitos, no acreditados por el DA. |
| 43 | No aplicable | Caso nuevo antes de primera consolidación; no se altera un CU consolidado o sus derivados. |
| 44–48 | Conforme | Nombres, identificadores, índices, enlaces, términos, versión y estado coordinados; sin pendiente esencial conocido en el alcance revisado y evolución trazable. |

**Balance:** 48 criterios, 45 conformes y tres no aplicables (27/28/43).

**Fuentes contrastadas:** RN-REC-013/RF-REC-010; RN-REC-001/002/003/008/009, RF-REC-001/002/005/006, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009/RF-CFG-005; DOM-003 §§9.8–9.9. CU-011, CU-012 §3 / PRC-012 §2 y altas CU-088/CU-089 conservan sus fronteras delimitadas en selección §26.357. Contraste histórico acotado registrado allí como antecedente, sin nueva lectura integral o importación de procedimiento antiguo. Tipo contextual sin repertorio específico de Remolque confirmado; DOM-004 no ampliado por analogía. CU-000 §25, DA-000 §19 y ARQ-000 §21.18; NOM-001 §14.4 y NOM-004 §§10.3–10.4 para versión, cabeceras, índices y rutas. Evaluación DS-000 §§5/6.1 mantenida, sin colaboración temporal adicional o participantes externos confirmados que justifiquen DS. Sin nuevo PRC/RN/RF ni cierre global de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: facultad insuficiente, identidad ambigua, antecedentes desconocidos, propuesta inadmisible, existente reconocido/no reconocible, nueva identidad confirmada/no confirmada, cambio esencial o existente surgido antes de registrar, conservación completa/parcial/fallida/indeterminada, clasificación contextual y uso posterior independiente. Sin contradicción esencial conocida; no revisión universal de enlaces históricos o externos ajenos al conjunto.

**Revisión formal y global 2026-10-25 (§26.360):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Criterio DA 25 conforme por no confirmación voluntaria diferenciada de fallos. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.359; sin cambios de nombres, Documentation, guardas o conexiones.

CU-090, DA-089 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-25 (§26.361):** CU-090, DA-089 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.360), contraste material cerrado (§26.359) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Gestor** con facultad específica de registro y ámbito real. Remolque nuevo o existente inequívoco reconocido sin duplicación, independiente de Buque, Vehiculo o Desplazamiento concretos. Cinco desenlaces: alta nueva conservada, existente reconocido, no confirmación, impedimento previo y conservación limitada. Se mantienen **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Sin cambios de nombres, Documentation, guardas o conexiones respecto de DA-089 — Registrar un Remolque.jpg y fav(6).xmi de §26.359; Documentation de Fin conforme.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. Registrar no acredita inscripción oficial, propiedad, disponibilidad, capacidad suficiente, compatibilidad, habilitación del conductor o uso. No crea Buque, Vehiculo, conductor, contacto, Documento, reserva, relación de compatibilidad, asignación, mantenimiento realizado o Desplazamiento automáticamente. Compatibilidades Buque–Remolque y Remolque–Vehiculo independientes, sin relación directa Buque–Vehiculo inferida. Sin repertorio específico de Tipo para Remolque confirmado ni catálogos ajenos o valores por defecto inventados. Auditoria sigue consultable exclusivamente por Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas comprobados conforme a ARQ-000 §21.18. RN-REC-013/RF-REC-010; RN-REC-001/002/003/008/009, RF-REC-001/002/005/006, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009/RF-CFG-005 permanecen compatibles con el comportamiento documentado. DOM-003 §§9.8–9.9 conserva identidad y compatibilidades; fronteras CU-011, CU-012 §3 / PRC-012 §2 y altas CU-088/CU-089 preservadas. Antecedentes y propuesta suficientes sin identidad por semejanza o ausencia por desconocimiento. Reconocimiento revalidado sin edición/reactivación; alta nueva confirmada y revalidada, incluido existente surgido o cambio esencial tras confirmar. No confirmación e impedimento previo no crean Remolque por esa propuesta; conservación parcial/fallida/indeterminada no acredita alta íntegra, ausencia de efectos o rollback. Histórico independiente de Auditoria. Fuente, guías, cabeceras, anclas, rutas e índices coordinados; sin cambios en modelo material. Primera versión 1.0 conforme a NOM-001 §14.4. El contraste histórico acotado de selección §26.357 se mantiene como antecedente, sin nueva atribución de lectura integral ni importación de campos, normas técnicas o procedimientos antiguos.
