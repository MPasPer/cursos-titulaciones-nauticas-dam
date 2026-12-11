# CU-026 — Registrar una ObligacionEconomica

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-026 — Registrar una ObligacionEconomica |
| **Identificador** | CU-026 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-10-28 |
| **Descripción** | Permite registrar una obligación económica bajo contexto y autorización específicos, conservando su origen, participantes, condiciones y Fechas y el tratamiento contable interno exigible, sin confundir el registro con Pago, satisfacción de la obligación o cambio académico. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · PRC-015 · RF-000 · DOM-002 · DOM-003 · CU-026 · DA-025 |
| **Dependencias** | PRC-015 §§8.1–8.11/8.25–8.29 · RF-ECO-001/002/002A/003/005 · RN-ECO-001/002/002A/003/004/005/007/008 · DOM-003 §§11/11.1/11.2/11.6/11.7 |
| **Palabras clave** | ObligacionEconomica, origen, condiciones económicas, Fecha, Tipo, ApunteContable, histórico |

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión global y primera consolidación](#9-revisión-global-y-primera-consolidación)
- [10. Compleción documental de la Association](#10-compleción-documental-de-la-association)

---

## 1. Objetivo y selección

Registrar manualmente una ObligacionEconomica determinada a partir de un origen funcional admitido y reglas suficientes, conservando su identidad, información y consecuencia contable interna cuando resulte exigible.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor bajo contexto de gestión y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado |
| Resultados | ObligacionEconomica registrada con condiciones y alcance comunicados; o registro no realizado con motivo |

PRC-015 §§8.1–8.11 aporta la fuente directa de determinación y registro. Se particulariza un objetivo manual del candidato Gestionar obligación económica del inventario; no se declara cubierta toda su gestión. RF-ECO-001/002/002A/003/005 sustentan consecuencias, distinciones y clasificación; no se les atribuye un requisito que detalle íntegramente el registro manual. Gestor es el actor ordinario conforme a CU-000 §9.5 bis. Obligado y destinatario económico no se convierten en actores sin participación externa real.

## 2. Alcance y fronteras

Cada actuación se refiere a una obligación nueva propuesta, con origen admitido, participantes y condiciones suficientes. Comprende acceso, propuesta, antecedentes, valoración, registro, condiciones y Fechas, tratamiento contable exigible, histórico y comunicación. No exige Pago previo ni registra PagoObligacion. Una obligación correspondiente a participación académica conserva exactamente el AlumnoActa de ese contexto; no se fuerza dicha pertenencia a obligaciones de otros contextos expresamente definidos por el dominio.

La mera existencia de Acta, AlumnoActa, recurso, Documento u otro elemento no crea automáticamente una obligación. Debe existir fundamento funcional y reglas responsables. Precio del curso y tasa oficial mantienen naturaleza y destinatario distintos; una tasa no equivale por sí sola a ingreso de Empresa, Centro o Instructor. Obligado no equivale a pagador efectivo; registrar la obligación no presupone que alguien haya pagado.

La obligación tampoco genera automáticamente ApunteContable. Si el hecho exige registro interno, su movimiento y causantes se conservan como consecuencia del mismo recorrido o se vincula el movimiento ya existente del mismo hecho, sin duplicarlo ni alterar antecedentes. Debe conservar al menos un ApunteCausante y exactamente uno principal. Antes de registrar se comprueban los datos y fundamento necesarios para toda consecuencia exigible.

Quedan fuera modificar o anular una obligación existente, corregir hechos históricos, crear el hecho funcional originador, cambiar precios o normas, generar obligaciones masivas, ejecutar cobros, registrar/acreditar Pagos, aplicar Pagos, resolver compensaciones/devoluciones/ajustes y mantener libremente la contabilidad. La creación automática de obligaciones como consecuencia de otro objetivo conserva su recorrido responsable; no se impone ejecutar este CU manual mediante include.

No se inventan importes, monedas, vencimientos, tolerancias, redondeos, algoritmos o Estados universales. Una obligación sin importe numérico solo se admite cuando las reglas permitan determinar y conservar suficientemente otra condición económica; no sirve para registrar una obligación indeterminada. La ausencia de datos o reglas imprescindibles impide registrar.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita registrar una obligación económica e identifica su ámbito y origen funcional.

**Precondiciones:** identidad y contexto de gestión verificables, con referencia mínima al origen informado. La nueva obligación no debe existir ya como condición previa. La autorización, determinación económica, suficiencia, validez y duplicidad se comprueban durante el recorrido.

## 4. Flujo principal

1. Gestor solicita el registro e identifica ámbito y origen informado.
2. Sistema comprueba autorización efectiva de acceso a la actuación.
3. Gestor precisa origen, naturaleza/concepto, obligado, destinatario económico, importe o condición, Fechas, vencimiento, contexto y demás datos cuando correspondan; no todos son obligatorios en cualquier contexto.
4. Sistema recupera hecho originador, reglas aplicables, antecedentes del mismo hecho y ámbito económico, condiciones y necesidad contable. Si exige movimiento interno, obtiene datos, fundamento y causantes necesarios para conservarlo sin duplicidad.
5. Comprueba suficiencia para valorar la obligación y todas sus consecuencias. No sustituye un importe exigible desconocido por cero o aproximación.
6. Valora fundamento de la obligación, naturaleza, participantes, condiciones y Fechas, autorización de la propuesta concreta, duplicidad funcional, consecuencia contable e histórico. Distingue precio y tasa; no modifica el hecho originador.
7. Determina si el registro completo es válido y conservable.
8. Registra ObligacionEconomica con identidad propia, origen y relaciones exigibles.
9. Conserva condiciones, Fechas mediante Fecha y Tipo, fundamento y situación interpretable desde los hechos disponibles. No declara satisfacción por un Estado elegido ni por el mero registro.
10. Si requiere registro contable interno, registra o vincula movimiento del mismo hecho con sus datos y causantes, sin duplicarlo ni corregir antecedentes.
11. Si no corresponde movimiento interno, conserva el fundamento de esa ausencia, sin inventar ingreso, caja o Pago.
12. Reúne alternativas y conserva origen, referencias, autor, contexto, fundamento y resultado de la actuación.
13. Comunica obligación registrada, condiciones y alcance conocido, sin declarar Pago, aplicación, satisfacción ni cambio académico automáticos.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Obligación de participación académica | Conserva AlumnoActa correspondiente y su origen; no crea nueva participación |
| Obligación de otro contexto admitido y definido | Conserva el origen correspondiente sin forzar AlumnoActa |
| Tasa oficial | Conserva naturaleza y destinatario competente separados del precio del curso; no presume ingreso propio |
| Condición económica admitida sin importe numérico | Solo registra si las reglas permiten determinar suficientemente esa condición; no suple un importe obligatorio desconocido |
| Consecuencia contable interna exigible | Conserva o vincula movimiento del mismo hecho y causantes sin duplicidad |
| Ausencia justificada de movimiento interno | Conserva fundamento e información necesaria sin movimiento artificial |
| Acceso no autorizado | Registro no realizado y motivo dentro del acceso permitido |
| Origen, participantes, datos, condiciones o reglas imprescindibles insuficientes | Registro no realizado; no inventa obligación, importe o vencimiento |
| Propuesta incompatible, duplicidad o falta de fundamento | Registro no realizado; no modifica obligación o contabilidad existente |
| Consecuencia contable obligatoria o histórico no conservables | No anuncia registro completo omitiendo consecuencias exigibles |

No se impone unicidad por una referencia aislada: semejanza no demuestra identidad de la obligación. No se añade una vía de modificación, cancelación o reparación automática sin su objetivo y fuente responsables.

## 6. Postcondiciones e histórico

En registro realizado existe una ObligacionEconomica con identidad propia, origen, participantes, condiciones y Fechas exigibles. Su consecuencia contable interna queda conservada o vinculada cuando corresponde; la ausencia de movimiento tiene fundamento. En registro no realizado no se crea la obligación propuesta ni movimiento por ella; los antecedentes conservan su significado. El DA representa orden conceptual, sin prescribir ejecución parcial, transacciones ni rollback.

El registro no crea Pago ni PagoObligacion y no demuestra satisfacción. La situación económica se interpreta desde hechos aplicables, sin sustituirlos por un Estado; se mantiene distinta de la situación académica. Auditoria complementa el histórico funcional sin sustituir el fundamento.

La naturaleza de la obligación puede apoyarse en Tipo conforme a PRC-015 §8.5. Fechas y su significado, Estados aplicables a ObligacionEconomica, naturaleza y concepto de ApunteContable y función/motivo de ApunteCausante mantienen clasificaciones distintas por elemento asociado. RF-ECO-002A/RN-ECO-002A no se presentan como catálogo completo de naturaleza o concepto de la obligación. Las opciones legítimas se amplían mediante catálogo para futuras selecciones sin cambiar código por cada hoja, respetando ámbito, disponibilidad, reglas e histórico. No se inventa una lista cerrada de hojas ni un Estado base. Definición completa del catálogo centralizada como pendiente en el inventario.

## 7. Fuentes y representación UML

| Fuente vigente | Aportación y frontera |
| --- | --- |
| PRC-015 §§8.1–8.11; DOM-003 §§11/11.1 | Origen y consecuencia económica, participantes, condiciones, Fechas y registro |
| PRC-015 §§8.25–8.29; RF-ECO-001/002; RN-ECO-001/002; DOM-003 §§11.6/11.7 | Movimiento interno condicionado y causantes sin duplicidad |
| RF-ECO-003; RN-ECO-003/004; DOM-003 §11.2 | Precio del curso y tasa oficial distintos |
| RF-ECO-004/005; RN-ECO-005/006/007 | Registro distinto de Pago, aplicación, satisfacción y situación académica |
| PRC-015 §§8.5/8.10; RF-ECO-002A; RN-ECO-002A; RF-CFG-003/005; RN-CFG-005/009/011 | Clasificaciones por elemento asociado y extensión mediante Tipo |
| RN-ECO-008; RN-AUD-001/002 | Histórico funcional conservado sin edición retroactiva |
| RF-SEG-001; RN-SEG-001/002/003; CU-000 §9.5 bis | Autorización efectiva y actor ordinario Gestor |

Los ejemplos de origen de PRC-015 no incorporan automáticamente nuevos objetivos o reglas al caso. Un mismo hecho puede tener distintas obligaciones legítimas bajo reglas responsables; no se confunden automáticamente con duplicidad. Registrar la consecuencia económica no modifica ni ejecuta de nuevo el hecho originador.

**Documentation exacta del Use Case:**

> Permite registrar una obligación económica bajo contexto y autorización específicos, conservando su origen, participantes, condiciones y Fechas y el tratamiento contable interno exigible, sin confundir el registro con Pago, satisfacción de la obligación o cambio académico.

**Documentation exacta de la Association Gestor — Registrar una ObligacionEconomica:**

> Gestor solicita y precisa el registro de una obligación económica bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni que el registro equivalga a Pago o satisfacción.

Una Association entre Gestor y el caso, sin include/extend/generalización artificiales. [DA-025](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-025-Registrar-una-ObligacionEconomica.md) aporta controles y alternativa contable. DS evaluado conforme a DS-000 §5: no hay participación externa o colaboración temporal adicional confirmada en esta frontera; no se reserva identificador. Reconsiderar si una interacción real lo justifica. Use Case y Association se materializarán en futura vista temática útil, sin UCD individual aislado.

## 8. Aceptación y estado

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05. DA-025 y guía DA también 1.0 Consolidados; imagen y fav(6).xmi conformes: 21 nodos, dos particiones y 24 flujos, sin diferencias ni cambios necesarios en Visual Paradigm.

No quedan pendientes funcionales esenciales de este registro manual. Guía CU 0.1 En elaboración con revisión documental cerrada; pendientes únicamente materialización y contraste de Use Case y Association en futura vista temática. Modificación, anulación, ajustes y restante gestión de obligaciones mantienen pendientes y fronteras propios. Registrar Pago y aplicar Pago conservan CU-025 y CU-024. Catálogo completo de Tipo centralizado en el inventario. No se inicia implementación.

## 9. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0, revisión guardada 8), DA-000 §19 (1.0, 13), DS-000 §5, PRC-015 (1.1 Consolidado, 3), RF-000 (0.9 En revisión, 25), DOM-002 (0.9 En revisión, 28), DOM-003 (1.2 Consolidado, 38), ARQ-000 §21.18 (1.1 En revisión, 3), NOM-001 §§13/14.4 (1.3, 4), NOM-002 (1.0, 6) y NOM-004 §§8–10 (1.1, 7). Las fuentes En revisión conservan su estado; el cierre de esta unidad no las consolida.

PRC-015 §§8.1–8.11 aporta origen, naturaleza, participantes, importe o condición, Fechas y registro; §§8.25–8.29 aporta efecto contable condicionado. DOM-003 §§11/11.1/11.2/11.6/11.7 delimita obligación, participación académica, precio/tasa, ApunteContable y causantes. RF-ECO-001/002/002A/003/004/005 y RN-ECO-001/002/002A/003/004/005/006/007/008 conservan distinciones, clasificación, histórico y consecuencias; no se atribuye a RF-ECO-001 un procedimiento íntegro de registro manual. Seguridad, Auditoria y extensión de Tipo conforme a CU-026 §7 y sus fuentes responsables. La naturaleza de obligación apoyada en Tipo procede de PRC-015 §8.5, sin afirmar que RF-ECO-002A contenga su catálogo completo.

Evaluados individualmente **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia o motivo.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar manualmente una obligación determinada y conservar origen, condiciones y consecuencias exigibles. |
| 2 | existe un actor externo justificable; | Conforme | Gestor solicita y precisa la actuación desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme | CU-000 §9.5 bis y §1: Gestor bajo contexto y autorización específicos. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin actores secundarios confirmados; obligado y destinatario no implican interacción externa real. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Gestor no representa clases, servicios ni Permisos; Sistema es responsabilidad interna. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1/3/4 separan identidad, contexto de gestión, Persona y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | Registro de obligación distinto de registrar Pago, aplicar Pago y modificar o anular antecedentes. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Origen, condiciones, controles y consecuencia contable son pasos, no CU triviales. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2 delimita una obligación nueva, sin absorber toda su gestión ni el hecho originador. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Registro manual con origen admitido; excluye modificación, anulación, lotes, Pagos y ajustes. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 solicita registro e identifica ámbito y origen, coherente con Inicio y solicitud del DA. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 no presupone existencia de la nueva obligación ni resultados de acceso, suficiencia o validez. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: acceso, propuesta, antecedentes, valoración, registro, condiciones/Fechas, contabilidad, histórico y comunicación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: contextos académicos u otros definidos, tasa oficial y condición sin importe solo cuando admitida. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | Denegación, insuficiencia, incompatibilidad y duplicidad diferenciadas de variantes válidas. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: obligación y efecto exigible conservados o propuesta no registrada sin alterar antecedentes. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 y DA: obligación registrada o registro no realizado, con alcance comunicado. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 traza reglas económicas, seguridad, histórico y Tipo a fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | PRC-015 aporta registro directo; RF económicos sustentan consecuencias y fronteras, no un procedimiento íntegro ficticio. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §1 y §7 utilizan PRC-015 sin confundir el proceso económico completo con este objetivo manual. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | ObligacionEconomica conserva origen y participantes; Pago y PagoObligacion no se crean por el registro. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §6: Auditoria complementa el histórico y no es actor ni sustituto del fundamento funcional. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA comunican registro y condiciones o impedimento, sin satisfacción automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | PRC-015 §§8.1–8.11 y DOM-003 §11.1 justifican registro y selección desde inventario. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Síntesis y referencias, sin duplicar íntegramente procesos o reglas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Relación de origen económico distinta de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no hay relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no hay relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Registro de Pago o aplicación posterior no crea relación UML temporal; generación desde otro objetivo no impone include manual. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7 y guía prevén una Association con Gestor, sin relaciones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin frameworks, tablas, endpoints, controladores, algoritmos o transacciones técnicos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; no se usa documentación histórica antigua como autoridad. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Numeración y actor vigentes, sin importar identificadores, actores o comportamientos anteriores automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Caso comprensible con sus fuentes activas sin consulta histórica obligatoria. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática útil; no UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-025 justificado por controles previos y tratamiento contable alternativo. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §5, sin colaboración temporal adicional confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS motivada; se reconsiderará si una interacción real aporta valor. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Obligado, destinatario, referencia y condiciones no se transforman automáticamente en actores o elementos UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía paso 1 prescribe reutilizar Gestor y su Documentation canónica general. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía paso 2 prescribe un Use Case reutilizable, sin duplicados; materialización futura pendiente explícita. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | CU/guía coinciden literalmente y DA/XMI están conformes; no se afirma contraste del Use Case aún pendiente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no se modifica un caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado con actor, grupo, nombre y ruta estables. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de 1.0 Consolidado; guía CU conserva pendiente material propio. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Origen, ObligacionEconomica, Fecha, Tipo, contabilidad y causantes coherentes con DOM y NOM. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendientes esenciales: origen, importe o condición y consecuencias deben ser determinables; insuficiencia impide registrar. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, fuentes y fronteras conservadas; gestión restante y catálogo de Tipo mantienen pendientes centrales. |

Se mantienen Documentation del actor y caso y el recorrido ya contrastado de DA-025. El origen admitido no se modifica; una condición económica sin importe solo se conserva bajo reglas suficientes y no suple un importe obligatorio desconocido. La obligación no crea Pago, satisfacción o situación académica automáticos. Primera consolidación conforme a NOM-001 §14.4 después de la fase requerida por ARQ-000 §21.18.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.

## 10. Compleción documental de la Association

**Corrección 2026-10-28 (§26.450): CU-026 1.2 — Consolidado.** Se completa la Documentation exacta de la Association ya definida en la guía, resolviendo la omisión registrada en §26.449. Actor, Name, tipo y extremos conservados.

**Revisión compatible del cambio:** comprobados Gestor, facultad específica, objetivo y alcance de la participación frente a la fuente, Actor general de CU-000 §9.5 bis y guía existente. La nueva cita reproduce literalmente la guía; no introduce otra relación, extremo, permiso, regla o comportamiento. CU-000 §§17/25 (correspondencia documental del criterio 42), NOM-001 §14.5 y ARQ-000 §21.18 aplicados al cambio: propósito/alcance conservados; estructura, coherencia interna y transversal, referencias, rutas, dependencias, terminología, ejemplos, pendientes, estado/versión, fecha, trazabilidad y ubicación activa revisados. La matriz funcional de la consolidación anterior se conserva con su alcance; no se afirma una nueva reevaluación integral de los 48 criterios.

No se modifican DA/DS o sus guías: la omisión está en el texto canónico de la Association del caso. La asociación sólo se materializará cuando una vista justificada lo necesite, reutilizando identidades; no se exige Use Case Diagram individual ni convertir todo CU ausente del XMI en trabajo obligatorio.
