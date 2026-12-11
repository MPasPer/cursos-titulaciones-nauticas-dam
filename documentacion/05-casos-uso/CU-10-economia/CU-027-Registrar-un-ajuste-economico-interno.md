# CU-027 — Registrar un ajuste económico interno

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-027 — Registrar un ajuste económico interno |
| **Identificador** | CU-027 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-10-28 |
| **Descripción** | Permite registrar un nuevo ajuste contable interno bajo contexto y autorización específicos, conservando importe, Fecha, causantes y relación con los antecedentes afectados, sin modificar retroactivamente los hechos históricos ni ejecutar por sí solo devoluciones o compensaciones. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · PRC-015 · RF-000 · DOM-002 · DOM-003 · CU-027 · DA-026 |
| **Dependencias** | RF-ECO-006/001/002/002A/005 · RN-ECO-008/001/002/002A/007 · PRC-015 §§1.9/8.25–8.33/8.36 · DOM-003 §§11.6/11.7/11.7.1 |
| **Palabras clave** | ajuste económico interno, ApunteContable, ApunteCausante, antecedentes, Fecha, Tipo, histórico |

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

Registrar manualmente un ajuste económico que exige un nuevo ApunteContable interno para representar una corrección de situación anterior, conservando fundamento, importe, Fecha, causantes y relación necesaria con los hechos afectados.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor bajo contexto de gestión y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado |
| Resultados | Ajuste interno registrado con efecto interpretable o límites comunicados; o ajuste no registrado con motivo |

RF-ECO-006 identifica expresamente el registro de ajustes preservando antecedentes. PRC-015 §§1.9/8.33/8.36 sustenta el nuevo hecho y la interpretación posterior; RF-ECO-001/002 delimita el movimiento interno y sus causantes. El objetivo se selecciona desde las fronteras pendientes de economía y no cierra todos los ajustes, devoluciones, compensaciones o gestión de obligaciones. Gestor es actor ordinario conforme a CU-000 §9.5 bis; una autorización especialmente restringida deberá comprobarse por actuación, sin crear otro Actor automáticamente.

## 2. Alcance y fronteras

Una actuación se refiere a un ajuste interno concreto determinado por reglas responsables, con antecedentes conservados y un nuevo ApunteContable. Sus varios contextos o causantes no generan movimientos duplicados. No se crea una clase AjusteEconomico por el nombre del objetivo: el ajuste representa funcionalmente el nuevo hecho contable dentro de este alcance.

No comprende corrección de un hecho externo sin efecto interno, registro inicial de Pago u obligación, aplicación de Pago, modificación o anulación silenciosa de antecedentes, lotes de regularización, revisión de precios/normas, contabilidad libre ni ejecución bancaria. Registrar un movimiento de ajuste no acredita automáticamente Pago, devolución material, compensación ejecutada o satisfacción. La operación económica que pudiera requerir varios hechos conserva su recorrido propio; no se presenta este caso de un ajuste concreto como solución completa de todos esos procesos.

El antecedente puede incluir ApunteContable y otros hechos económicos relevantes, como Pago, obligación o aplicación, cuando su relación sea necesaria y permitida. Debe determinarse qué hechos se corrigen o afectan y por qué, sin equiparar relación histórica a duplicación. No se identifica el nuevo ajuste con un movimiento anterior ya registrado: si la propuesta reproduce el mismo ajuste, se impide duplicarlo; no se registra otra vez ni se reescribe el anterior.

Importe, Fecha, naturaleza, concepto, causantes y datos necesarios del movimiento se determinan con reglas suficientes antes de registrar. No se inventan signos, límites, topes, monedas, tolerancias, fórmulas, cuentas, partida doble o algoritmos. No se impone un ajuste de importe opuesto al antecedente: el efecto depende de la regla responsable. La falta de fundamento, antecedente exigible o dato imprescindible impide registrar.

La interpretación posterior de situación económica deriva del conjunto de hechos aplicables, incluido el nuevo ajuste. Puede conservar y comunicar límites cuando no sea determinable completamente; esto no elimina un ajuste válido ni sustituye los controles previos. Los límites del análisis global no justifican registrar un ajuste cuyo propio importe o efecto imprescindible esté indeterminado.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita registrar un ajuste interno e identifica ámbito y situación anterior que lo motiva.

**Precondiciones:** identidad y contexto de gestión verificables, con referencia mínima a antecedentes conservados. No se presupone que el ajuste esté autorizado ni que sea válido: autorización, recuperación, suficiencia, validez y duplicidad se comprueban en el recorrido. El nuevo ApunteContable no tiene que existir previamente.

## 4. Flujo principal

1. Gestor solicita el ajuste e identifica ámbito y antecedentes informados.
2. Sistema comprueba autorización efectiva de acceso a la actuación.
3. Gestor precisa motivo, hechos afectados, importe, Fecha funcional, naturaleza/concepto, finalidad, contexto y causantes pertinentes.
4. Sistema recupera antecedentes, ajustes ya registrados, reglas aplicables y hechos económicos relevantes. Obtiene información para determinar el nuevo movimiento, relaciones históricas necesarias y causantes.
5. Comprueba que puede valorar el ajuste completo con datos, antecedentes y reglas suficientes.
6. Valora necesidad y fundamento de corrección, ámbito autorizado de la propuesta, compatibilidad, importe/Fecha, efecto interno, duplicidad funcional, causantes, relaciones históricas y conservación del nuevo hecho sin alterar anteriores.
7. Decide si el registro propuesto es válido y conservable.
8. Registra un nuevo ApunteContable que representa el ajuste interno, con naturaleza, concepto, importe, Fecha, finalidad y demás datos exigibles. No reutiliza el antecedente para sustituirlo.
9. Conserva los ApunteCausante pertinentes, al menos uno y exactamente uno principal, y las relaciones con los antecedentes corregidos o afectados que sean necesarias para interpretar el ajuste. No inventa asociaciones técnicas o persistencia.
10. Conserva contexto, fundamento, autor, referencias, importe, Fecha y resultado de la actuación sin depender exclusivamente de Auditoria.
11. Determina nuevamente la situación económica con el conjunto completo de hechos aplicables, incluidos antecedentes y ajuste. Conserva alcance o límites; no infiere satisfacción únicamente del ajuste ni altera automáticamente situación académica.
12. Comunica ajuste registrado y efecto conocido o límites de interpretación, sin declarar devolución material, transferencia, compensación ejecutada o Pago por el mero registro.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Varios hechos o contextos relacionados | Conserva referencias y causantes pertinentes sin duplicar el mismo movimiento |
| Ajustes previos sobre el contexto | Los considera como antecedentes; no los sustituye ni presume inválido un nuevo ajuste legítimo diferente |
| Interpretación global incompleta después de un ajuste válido | Conserva el nuevo hecho y comunica efecto conocido y límites; no revierte el resultado |
| Falta de autorización | Ajuste no registrado; motivo dentro del acceso permitido |
| Antecedentes, importe, Fecha, datos o reglas imprescindibles insuficientes | Ajuste no registrado; no inventa datos o fundamento |
| Propuesta duplicada, incompatible, sin efecto interno o no autorizada concretamente | Ajuste no registrado; no cambia hechos existentes |
| Causantes, relación histórica exigible o nuevo movimiento no conservables | No anuncia un registro completo omitiendo sus elementos necesarios |

No se supone que cualquier corrección admita este recorrido interno. Una corrección externa, devolución material o compensación específica requiere su propia frontera responsable. No se añade cancelación o reparación automática sin fuente funcional.

## 6. Postcondiciones e histórico

En resultado registrado existe un nuevo ApunteContable de ajuste con identidad propia, datos y causantes exigibles, fundamento y relaciones históricas necesarias. Se conservan intactos los hechos anteriores cuya trazabilidad es necesaria. En no realización no se crea movimiento por la propuesta ni se modifica retrospectivamente su antecedente.

El histórico funcional explica la corrección mediante hechos nuevos y contexto, con Auditoria complementaria. Las relaciones necesarias no se reemplazan por una nota o un Estado vigente. El efecto económico se interpreta desde los hechos aplicables, separado de acreditación de Pago, satisfacción y situación académica. El orden del DA es conceptual y no prescribe transacciones, rollback ni ejecución técnica parcial.

Naturaleza y concepto del ApunteContable, función y motivo del ApunteCausante y significado de cada Fecha son clasificaciones distintas mediante Tipo, conforme a RF-ECO-002A/RN-ECO-002A y DOM-003 §11.7.1. Cada elemento asociado usa su rama y opciones admitidas; nuevas hojas legítimas se incorporan al catálogo para selecciones futuras sin cambiar código por cada opción, respetando disponibilidad, reglas e histórico. No se crea una lista cerrada ni un Estado base. Definición completa del catálogo centralizada como pendiente en el inventario.

## 7. Fuentes y representación UML

| Fuente vigente | Aportación y frontera |
| --- | --- |
| RF-ECO-006; RN-ECO-008; PRC-015 §§1.9/8.33; DOM-003 §11.6 | Nuevo ajuste y conservación de antecedentes sin reescritura |
| RF-ECO-001/002; RN-ECO-001/002; PRC-015 §§8.25–8.32; DOM-003 §§11.6/11.7 | Movimiento interno, causantes y no duplicación |
| RF-ECO-005; RN-ECO-006/007; PRC-015 §8.36 | Interpretación posterior desde hechos e independencia académica |
| PRC-015 §§8.34/8.35 | Frontera de devoluciones y compensaciones; no ejecución material implícita |
| RF-ECO-002A; RN-ECO-002A; DOM-003 §11.7.1; RF-CFG-003/005; RN-CFG-005/009/011 | Clasificaciones por elemento asociado y extensión mediante Tipo |
| RN-AUD-001/002; RF-SEG-001; RN-SEG-001/002/003; CU-000 §9.5 bis | Histórico complementado por Auditoria y autorización efectiva de Gestor |

PRC-015 es proceso más amplio que este registro concreto. La relación con antecedentes económicos no es una Association Actor–Use Case ni impone include con su registro inicial. El caso no redefine el origen ni los objetivos ya cubiertos por CU-024, CU-025 y CU-026.

**Documentation exacta del Use Case:**

> Permite registrar un nuevo ajuste contable interno bajo contexto y autorización específicos, conservando importe, Fecha, causantes y relación con los antecedentes afectados, sin modificar retroactivamente los hechos históricos ni ejecutar por sí solo devoluciones o compensaciones.

**Documentation exacta de la Association Gestor — Registrar un ajuste económico interno:**

> Gestor solicita y precisa el registro de un ajuste económico interno bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni que el nuevo movimiento reescriba antecedentes o ejecute una devolución material.

Una Association entre Gestor y el caso; sin include/extend/generalización artificiales. [DA-026](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-026-Registrar-un-ajuste-economico-interno.md) aporta controles, convergencia de impedimentos e interpretación posterior. DS evaluado conforme a DS-000 §5: no hay colaboración temporal adicional o interacción externa confirmada dentro de este registro manual; no se reserva identificador. Reconsiderar si una interacción real lo justifica. Use Case y Association se materializarán en futura vista temática útil, sin UCD individual aislado.

## 8. Aceptación y estado

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05. DA-026 y guía DA también 1.0 Consolidados; imagen y fav(7).xmi conformes, sin cambios necesarios en Visual Paradigm.

No quedan pendientes funcionales esenciales de este ajuste interno concreto. Guía CU 0.1 En elaboración con revisión documental cerrada; pendientes únicamente materialización y contraste del Use Case y Association en futura vista temática. Ajustes externos, ejecución de devoluciones y compensaciones y demás gestión económica mantienen objetivos y fronteras propios. Catálogo completo de Tipo centralizado como pendiente en el inventario. No se inicia implementación.

## 9. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0, revisión guardada 8), DA-000 §19 (1.0, 13), DS-000 §5, PRC-015 (1.1 Consolidado, 3), RF-000 (0.9 En revisión, 25), DOM-002 (0.9 En revisión, 28), DOM-003 (1.2 Consolidado, 38), ARQ-000 §21.18 (1.1 En revisión, 3), NOM-001 §§13/14.4 (1.3, 4), NOM-002 (1.0, 6) y NOM-004 §§8–10 (1.1, 7). Las fuentes En revisión conservan su estado; el cierre de esta unidad no las consolida.

RF-ECO-006 y RN-ECO-008 sustentan explícitamente ajustes y conservación de antecedentes. PRC-015 §§1.9/8.33 y DOM-003 §11.6 requieren nuevos hechos y movimientos cuando corresponde efecto interno, sin reescritura; RF-ECO-001/002, PRC-015 §§8.25–8.32 y DOM-003 §§11.6/11.7 sustentan ApunteContable y causantes pertinentes. RF-ECO-005, RN-ECO-006/007 y PRC-015 §8.36 sustentan interpretar nuevamente el conjunto de hechos económicos, sin equivalencia automática con situación académica. PRC-015 §§8.34/8.35 conserva las fronteras de devolución y compensación. Clasificaciones diferenciadas y extensibles mediante Tipo conforme a RF-ECO-002A, RN-ECO-002A y DOM-003 §11.7.1; autorización e histórico conforme a fuentes responsables de CU-027 §7.

Evaluados individualmente **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia o motivo.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar un ajuste interno concreto mediante nuevo ApunteContable y preservar sus antecedentes. |
| 2 | existe un actor externo justificable; | Conforme | Gestor solicita y precisa la actuación desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme | CU-000 §9.5 bis y §1: Gestor con contexto y autorización efectiva específicos. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin actores secundarios confirmados; participantes de antecedentes no implican interacción externa real. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Gestor no representa clases, componentes internos ni Permisos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1/3/4 separan identidad, contexto de gestión y autorización efectiva por actuación. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | Ajuste distinto de registro inicial de Pago, obligación, aplicación y ejecución de devolución o compensación. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Autorización, antecedentes, causantes e interpretación son pasos del objetivo, no casos triviales. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2 delimita un ajuste interno y no engloba toda la gestión económica o correcciones externas. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Registro nuevo concreto; excluye lotes, corrección silenciosa, contabilidad libre y ejecución bancaria. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 solicita ajuste e identifica ámbito y antecedentes, coherente con Inicio y solicitud del DA. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 no presupone autorización, suficiencia, validez ni existencia del nuevo ApunteContable. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: solicitud, controles, propuesta, antecedentes, valoración, nuevo movimiento, causantes, histórico y resultado. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: varios antecedentes, ajustes previos legítimos e interpretación global limitada sin revertir el ajuste válido. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | Denegación, insuficiencia y propuesta inválida o duplicada diferenciadas de alternativas válidas. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: movimiento nuevo conservado o no registro, sin modificar retrospectivamente antecedentes. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 y DA: ajuste registrado con efecto conocido o límites, o no registrado con motivo. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 remite reglas económicas, seguridad, Auditoria y Tipo a fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-ECO-006 identifica directamente ajustes; RF-ECO-001/002 sustentan movimiento y causantes, RF-ECO-005 interpretación. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-015 es proceso económico más amplio; §§1.9/8.33/8.36 sustentan este objetivo concreto. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | ApunteContable nuevo y ApunteCausante conservan sentido; no se crea clase AjusteEconomico ni Pago automático. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §6: Auditoria complementa, no sustituye histórico funcional y no es Actor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA comunican registro y efecto conocido o límites, o impedimento dentro del acceso permitido. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | RF-ECO-006, RN-ECO-008 y PRC-015 justifican objetivo y selección desde pendientes económicos. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Síntesis con referencias, sin duplicar procesos o reglas completos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Relaciones con antecedentes y causantes diferentes de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no hay relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no hay relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Un antecedente previamente registrado no impone include ni otra relación UML temporal. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7 y guía prevén Association con Gestor, sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2 y §6: sin frameworks, endpoints, persistencia, clases técnicas, algoritmos o transacciones prescritos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; documentación histórica antigua no se utiliza como autoridad funcional. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Numeración y Gestor vigentes, sin importar automáticamente identificadores o comportamientos antiguos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Caso comprensible con fuentes activas, sin consulta histórica obligatoria. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática útil; sin UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-026 justificado por controles previos, convergencia de impedimentos y posterior interpretación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §5; sin colaboración temporal adicional ni intercambio externo confirmado. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS motivada, reconsiderable si una interacción real aporta valor. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Antecedentes, motivos y causantes no se convierten automáticamente en Actor ni nuevas clases UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía prescribe reutilizar Gestor con su Documentation canónica general. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía prescribe Use Case reutilizable sin duplicados; materialización futura pendiente explícita. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | CU y guía coinciden literalmente; DA y XMI conformes, sin afirmar contraste del Use Case pendiente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación: no se modifica un caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado con actor, grupo, nombre y ruta estables. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de 1.0 Consolidado; guía CU conserva pendiente material propio. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | ApunteContable, ApunteCausante, Fecha, Tipo y antecedentes coherentes con DOM y NOM vigentes. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendientes esenciales: importe, datos, antecedentes y reglas imprescindibles insuficientes impiden registrar. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, fuentes y fronteras estables; catálogo Tipo, ajustes externos y ejecución económica mantienen pendientes propios. |

La revisión conserva Documentation y recorrido ya contrastados. El ajuste requiere movimiento nuevo, datos y causantes exigibles y relación necesaria con antecedentes, sin reescritura ni duplicación. Los límites de interpretación global posteriores no revierten un ajuste válido ni permiten registrar otro cuyo propio importe o efecto imprescindible sea indeterminado. Primera consolidación conforme a NOM-001 §14.4 después de la fase requerida por ARQ-000 §21.18.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.

## 10. Compleción documental de la Association

**Corrección 2026-10-28 (§26.450): CU-027 1.2 — Consolidado.** Se completa la Documentation exacta de la Association ya definida en la guía, resolviendo la omisión registrada en §26.449. Actor, Name, tipo y extremos conservados.

**Revisión compatible del cambio:** comprobados Gestor, facultad específica, objetivo y alcance de la participación frente a la fuente, Actor general de CU-000 §9.5 bis y guía existente. La nueva cita reproduce literalmente la guía; no introduce otra relación, extremo, permiso, regla o comportamiento. CU-000 §§17/25 (correspondencia documental del criterio 42), NOM-001 §14.5 y ARQ-000 §21.18 aplicados al cambio: propósito/alcance conservados; estructura, coherencia interna y transversal, referencias, rutas, dependencias, terminología, ejemplos, pendientes, estado/versión, fecha, trazabilidad y ubicación activa revisados. La matriz funcional de la consolidación anterior se conserva con su alcance; no se afirma una nueva reevaluación integral de los 48 criterios.

No se modifican DA/DS o sus guías: la omisión está en el texto canónico de la Association del caso. La asociación sólo se materializará cuando una vista justificada lo necesite, reutilizando identidades; no se exige Use Case Diagram individual ni convertir todo CU ausente del XMI en trabajo obligatorio.
