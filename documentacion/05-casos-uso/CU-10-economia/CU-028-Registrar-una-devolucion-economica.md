# CU-028 — Registrar una devolución económica

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-028 — Registrar una devolución económica |
| **Identificador** | CU-028 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-10-28 |
| **Descripción** | Permite registrar una devolución económica realizada y suficientemente fundamentada, conservando importe, Fechas y relación con sus antecedentes, con el movimiento interno y causantes cuando correspondan, sin borrar el Pago original ni ejecutar por sí solo la entrega o transferencia del importe. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · PRC-015 · RF-000 · DOM-002 · DOM-003 · CU-028 · DA-027 |
| **Dependencias** | RF-ECO-006/001/002/002A/005 · RN-ECO-008/001/002/002A/006/007 · PRC-015 §§8.25–8.36 · DOM-003 §§11.1/11.5–11.7.1/11.14–11.16 |
| **Palabras clave** | devolución económica, antecedentes, Pago, ApunteContable, ApunteCausante, Fecha, Tipo, histórico |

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

Registrar manualmente una devolución económica concreta como nuevo hecho trazable, total o parcial conforme a las reglas aplicables, conservando el antecedente económico y la consecuencia interna exigible.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor bajo contexto de gestión y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado |
| Resultados | Devolución registrada y efecto conocido o límites comunicados; o devolución no registrada con motivo |

RF-ECO-006 contempla expresamente registrar devoluciones. PRC-015 §8.34 exige el nuevo hecho y sus relaciones; §8.36 aporta interpretación posterior. DOM-003 §§11.1/11.14 conserva Pago y obligación históricos. Gestor es actor ordinario de registro conforme a CU-000 §9.5 bis, sujeto a autorización por actuación. Se particulariza aquí el registro manual de una devolución realizada, sin atribuir a las fuentes un procedimiento completo de solicitud, aprobación y ejecución bancaria.

El objetivo se selecciona desde las fronteras económicas pendientes tras CU-027. No duplica el ajuste interno: este caso conserva la devolución funcional y puede corresponder a una devolución sin movimiento interno; CU-027 registra un ajuste contable interno y no acredita entrega material por sí mismo.

## 2. Alcance y fronteras

Una actuación registra una devolución realizada con fundamento suficiente y referencias a los hechos económicos afectados. Su realización material se conoce y comprueba con la información admitida por las reglas responsables: una intención, autorización para devolver, saldo a favor, propuesta de ajuste o justificante no comprobado no equivalen automáticamente a devolución realizada.

No ejecuta entrega de efectivo, transferencia ni orden bancaria; no incluye solicitar o aprobar una devolución todavía pendiente de realización, gestionarla de principio a fin, importar lotes, acreditar pagos como objetivo general, compensar importes ni reescribir o borrar Pago, ObligacionEconomica, PagoObligacion o ApunteContable anteriores. No inventa una clase DevolucionEconomica por el nombre del objetivo ni decide su futura persistencia.

Identificar antecedente, motivo, importe, Fechas funcionales, contexto y participantes pertinentes permite interpretar qué se devuelve y a quién, sin inferir que pagador, obligado y destinatario sean siempre la misma Persona. No se obliga a que todas las relaciones posibles existan a la vez: se conservan las necesarias con Pago, obligación, movimiento, causantes y demás contexto. Si una referencia imprescindible no existe o no es verificable, no procede registrar.

Devolución total o parcial depende de reglas suficientes y hechos anteriores, incluidas otras devoluciones o compensaciones. No se fija fórmula universal, importe negativo, límite, moneda, tolerancia, cuenta bancaria o política de tasas. Una devolución anterior legítima no impide otra diferente admitida; reproducir el mismo hecho sí constituye duplicidad y no se registra de nuevo.

La consecuencia contable interna se determina antes de registrar. Cuando sea exigible se conserva el ApunteContable correspondiente y sus causantes sin duplicar un movimiento que ya represente exactamente ese mismo hecho. Un antecedente original distinto no se reutiliza como si fuera la devolución. La ausencia de movimiento solo se admite con fundamento suficiente de que este hecho no exige registro interno; llamarlo externo no prueba por sí solo esa ausencia. Si la necesidad, los datos o los causantes imprescindibles del movimiento no son determinables o conservables, no se anuncia registro completo.

La situación económica posterior se interpreta desde el conjunto de hechos aplicables. Sus límites globales no borran una devolución válida ni permiten omitir datos o efectos imprescindibles de la propia devolución. El registro no anula automáticamente la obligación, deshace aplicaciones de Pago ni cambia la situación académica.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita registrar una devolución realizada e identifica ámbito y antecedentes económicos informados.

**Precondiciones:** identidad y contexto de gestión verificables, y referencias mínimas al contexto económico. No se presupone autorización, realización comprobada, suficiencia, validez ni existencia del nuevo registro: se comprueban durante el recorrido.

## 4. Flujo principal

1. Gestor solicita el registro e identifica ámbito y antecedente informado.
2. Sistema comprueba autorización efectiva para esta actuación.
3. Gestor precisa devolución realizada: motivo, importe, Fechas funcionales, participantes, referencias, información justificativa y contexto pertinente.
4. Sistema recupera Pago y demás antecedentes necesarios, devoluciones o ajustes anteriores, información admitida para comprobar realización y reglas económicas aplicables.
5. Comprueba suficiencia para valorar la devolución y su tratamiento contable completo, sin inventar hechos, datos ni reglas.
6. Valora realización suficientemente fundamentada, procedencia del registro, compatibilidad, importe total o parcial, Fechas, participantes, relaciones históricas, duplicidad y efecto económico imprescindible. Determina si requiere movimiento interno y, en ese caso, los datos y causantes exigibles, incluida correspondencia con un movimiento ya conservado del mismo hecho.
7. Comprueba validez y conservación del conjunto exigible. Una mera devolución pendiente o una propuesta duplicada no pasa a registro realizado.
8. Conserva la devolución como nuevo hecho funcional con identidad propia, importe, Fechas, fundamento y relaciones necesarias, manteniendo intactos los antecedentes. No prescribe clase, tabla o mecanismo técnico.
9. Según la valoración previa, conserva el ApunteContable interno correspondiente y sus causantes o el fundamento de ausencia de movimiento interno. Cuando existe movimiento debe haber al menos un ApunteCausante y exactamente uno principal; varios contextos no duplican el mismo movimiento.
10. Conserva motivo, contexto, autor, información justificativa, referencias, datos y resultado para reconstruir el histórico, con Auditoria complementaria.
11. Determina nuevamente la situación económica con todos los hechos aplicables, incluida la devolución. Conserva efecto conocido o límites y mantiene independencia de la situación académica.
12. Comunica devolución registrada, alcance del tratamiento contable y efecto conocido o límites. No afirma que Sistema haya ejecutado una transferencia ni que se haya satisfecho o anulado automáticamente una obligación.

El orden es funcional, no una especificación de transacciones o ejecución técnica parcial. El resultado registrado comprende todo el conjunto exigible; no presenta como satisfactorio un registro que omita antecedentes o consecuencia interna necesaria.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Devolución total o parcial | Conserva el importe y alcance admitidos por reglas y antecedentes, sin fórmulas universales |
| Varios contextos o participantes | Conserva relaciones pertinentes sin multiplicar el mismo hecho o movimiento |
| Devoluciones anteriores legítimas | Las considera al valorar; no presume duplicado un nuevo hecho diferente |
| Movimiento interno exigible | Conserva movimiento correspondiente y causantes, sin duplicar el mismo hecho ya contabilizado |
| Sin movimiento interno exigible | Conserva fundamento suficiente de su ausencia, sin crear movimiento artificial |
| Interpretación global limitada después de registro válido | Conserva devolución y comunica efecto conocido y límites, sin revertirla |
| Acceso denegado | No registra; comunica dentro del acceso permitido |
| Realización, antecedentes, datos o reglas imprescindibles insuficientes | No registra como realizada ni inventa hechos o tratamiento contable |
| Duplicidad, incompatibilidad, propuesta no autorizada o no conservable | No registra ni modifica retrospectivamente antecedentes |

No se añade cancelación, reparación o ejecución automática sin fuente funcional. Solicitud y aprobación de devolución futura mantienen su frontera propia.

## 6. Postcondiciones e histórico

En registro realizado existe un nuevo hecho de devolución con datos, Fechas, fundamento y relaciones necesarias, junto con consecuencia interna exigible o ausencia justificada. El Pago original y restantes antecedentes permanecen conservados. En no realización no se crea devolución por la propuesta ni se reescribe el pasado; esto expresa que el registro no se realizó, sin negar automáticamente lo ocurrido fuera del Sistema.

Auditoria complementa, no reemplaza, el histórico funcional. La devolución no se representa exclusivamente mediante un Estado vigente ni mediante modificación de importe del Pago original. La situación económica se deriva de hechos; no se infiere anulación, satisfacción o cambio académico por el mero registro.

Naturaleza y concepto del ApunteContable, función y motivo de sus causantes y significado de cada Fecha mantienen clasificaciones diferenciadas mediante Tipo. Cada elemento asociado utiliza su rama y opciones admitidas; nuevas hojas legítimas se incorporan al catálogo para selecciones futuras sin cambiar código por cada opción, respetando reglas, disponibilidad e histórico. No se inventa ahora una lista cerrada ni una rama nueva de devolución. Catálogo completo y elementos asociados mantienen su tarea central en el inventario.

## 7. Fuentes y representación UML

| Fuente vigente | Aportación y frontera |
| --- | --- |
| RF-ECO-006; RN-ECO-008; PRC-015 §8.34; DOM-003 §§11.1/11.14 | Registrar devolución como nuevo hecho, conservar Pago y antecedentes |
| RF-ECO-001/002; RN-ECO-001/002; PRC-015 §§8.25–8.32; DOM-003 §§11.6/11.7 | Movimiento interno condicionado, causantes y no duplicación |
| RF-ECO-005; RN-ECO-006/007; PRC-015 §8.36; DOM-003 §§11.15/11.16 | Interpretación conjunta e independencia académica |
| RF-ECO-002A; RN-ECO-002A; DOM-003 §11.7.1; RF-CFG-003/005; RN-CFG-005/009/011 | Clasificaciones por elemento asociado y extensión mediante Tipo |
| RN-AUD-001/002; RF-SEG-001; RN-SEG-001/002/003; CU-000 §9.5 bis | Histórico complementado por Auditoria y autorización efectiva de Gestor |

PRC-015 es proceso más amplio; este caso no cierra toda su gestión de devoluciones. Las relaciones con hechos económicos no son Association Actor–Use Case ni obligan a include con sus registros iniciales. Se conservan fronteras de CU-024, CU-025, CU-026 y CU-027; no se exige ejecutar CU-027 como paso independiente para cada devolución.

**Documentation exacta del Use Case:**

> Permite registrar una devolución económica realizada y suficientemente fundamentada, conservando importe, Fechas y relación con sus antecedentes, con el movimiento interno y causantes cuando correspondan, sin borrar el Pago original ni ejecutar por sí solo la entrega o transferencia del importe.

**Documentation exacta de la Association Gestor — Registrar una devolución económica:**

> Gestor solicita y precisa el registro de una devolución económica realizada bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni que el registro ejecute una entrega material o elimine el Pago original.

Una Association entre Gestor y el caso, sin include/extend/generalización artificiales. [DA-027](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-027-Registrar-una-devolucion-economica.md) justificado por controles previos y alternativa de consecuencia interna. DS evaluado conforme a DS-000 §5: no se confirma colaboración temporal adicional ni interacción bancaria dentro de este registro manual; no se reserva identificador. Reevaluar si una colaboración real aporta valor. Use Case y Association se materializarán en futura vista temática útil, sin UCD individual aislado.

## 8. Aceptación y estado

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05. DA-027 y guía DA también 1.0 Consolidados; revisión visual previa y corrección de guarda confirmada mediante fav(9).xmi, sin diferencias ni cambios pendientes en Visual Paradigm.

No quedan pendientes funcionales esenciales de este registro delimitado. Guía CU 0.1 En elaboración con revisión documental cerrada; pendientes únicamente materialización y contraste del Use Case y Association en futura vista temática. Solicitud, aprobación y ejecución material de devoluciones, compensaciones y demás gestión económica mantienen objetivos y fronteras propios. Catálogo completo de Tipo centralizado como pendiente en el inventario. No se inicia implementación.

## 9. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0, revisión guardada 8), DA-000 §19 (1.0, 13), DS-000 §5, PRC-015 (1.1 Consolidado, 3), RF-000 (0.9 En revisión, 25), DOM-002 (0.9 En revisión, 28), DOM-003 (1.2 Consolidado, 38), ARQ-000 §21.18 (1.1 En revisión, 3), NOM-001 §§13/14.4 (1.3, 4), NOM-002 (1.0, 6) y NOM-004 §§8–10 (1.1, 7). Las fuentes En revisión conservan su estado; el cierre de esta unidad no las consolida.

RF-ECO-006 y RN-ECO-008 aportan expresamente registrar devoluciones sin reescribir antecedentes. PRC-015 §8.34 y DOM-003 §§11.1/11.14 requieren el nuevo hecho y conservación del Pago original; se particulariza registro manual de devolución realizada, sin atribuir a las fuentes un procedimiento completo de solicitud, aprobación y ejecución bancaria. RF-ECO-001/002, PRC-015 §§8.25–8.32 y DOM-003 §§11.6/11.7 sustentan consecuencia interna condicionada y causantes pertinentes, sin movimientos artificiales ni duplicación del mismo hecho. RF-ECO-005, RN-ECO-006/007, PRC-015 §8.36 y DOM-003 §§11.15/11.16 sustentan interpretación conjunta e independencia académica. Clasificaciones diferenciadas y extensibles mediante Tipo conforme a RF-ECO-002A, RN-ECO-002A y DOM-003 §11.7.1; autorización e histórico conforme a fuentes responsables de CU-028 §7.

Evaluados individualmente **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia o motivo.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar una devolución concreta como nuevo hecho conservando antecedentes y consecuencia interna exigible. |
| 2 | existe un actor externo justificable; | Conforme | Gestor solicita y precisa el registro desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme | CU-000 §9.5 bis y §1: Gestor bajo contexto y autorización específicos. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin actores secundarios confirmados; destinatarios o entidades bancarias no interactúan dentro de este alcance. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Gestor no representa clases, componentes internos ni Permisos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1/3/4 separan identidad, función de gestión y autorización efectiva por actuación. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §1 distingue devolución funcional de ajuste interno CU-027 y registros iniciales CU-024/025/026. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Controles, movimiento y causantes son pasos del registro, no casos triviales separados. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2 delimita un registro; no engloba solicitud, aprobación ni ejecución material de devoluciones. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Devolución realizada fundamentada; excluye intención, transferencia, lotes, compensación y reescritura. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 solicita registro e informa antecedentes, coherente con Inicio y solicitud del DA. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 no presupone autorización, realización comprobada, suficiencia, validez ni nuevo hecho ya existente. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: controles, propuesta, recuperación, valoración completa, hecho nuevo, tratamiento interno, histórico y comunicación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: total/parcial según reglas, varios contextos, movimiento exigible o ausencia justificada y análisis global limitado. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | Denegación, insuficiencia y registro inválido o duplicado diferenciados de alternativas válidas. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: hecho conservado con conjunto exigible o no registro; esto no niega automáticamente realización externa. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 y DA explican devolución registrada y alcance, o no registrada con motivo. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 referencia reglas económicas, seguridad, Auditoria y Tipo desde sus fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-ECO-006 aporta registro de devoluciones; RF-ECO-001/002 consecuencia interna condicionada y RF-ECO-005 interpretación. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-015 es proceso más amplio; §8.34 sustenta registro sin atribuirle un procedimiento completo de devolución. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Pago original preservado; ApunteContable y causantes con significado propio, sin inventar clase DevolucionEconomica. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §6: Auditoria complementa, no sustituye el histórico y no es Actor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA comunican registro, tratamiento interno y efecto conocido o límites, o impedimento. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | RF-ECO-006, RN-ECO-008 y PRC-015 §8.34 justifican selección desde fronteras económicas pendientes. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Síntesis y referencias, sin copiar procesos o reglas íntegros. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Relaciones con antecedentes diferentes de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no hay relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no hay relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Antecedente previamente registrado no impone include; no se requiere ejecutar CU-027 como objetivo separado. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7 y guía prevén Association con Gestor, sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2 y §4: no prescribe frameworks, persistencia, clases técnicas, endpoints ni transacciones. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; histórico antiguo no se utiliza como autoridad funcional. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Numeración y Gestor vigentes, sin incorporar identificadores o comportamientos antiguos automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Caso comprensible con fuentes activas, sin consulta histórica obligatoria. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática útil, sin UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-027 justificado por controles previos y alternativa de consecuencia contable interna. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §5, sin colaboración temporal adicional ni interacción bancaria confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS motivada y reconsiderable cuando una colaboración real añada valor. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Nombre funcional no crea una clase; participantes y antecedentes no se convierten automáticamente en actores. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía prescribe reutilizar Gestor y su Documentation canónica general. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía prescribe Use Case reutilizable sin duplicados; materialización futura pendiente explícita. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | CU y guía coinciden literalmente; DA/XMI conformes, sin afirmar contraste del Use Case pendiente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación: no se modifica un caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado con identidad, actor, grupo, nombre y ruta estables. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de 1.0 Consolidado; guía CU conserva pendiente material propio. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Devolución, Pago, ApunteContable, ApunteCausante, Fecha y Tipo coherentes con DOM y NOM vigentes. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendientes esenciales: realización, datos, reglas o efecto imprescindible indeterminados impiden registrar. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, fuentes y fronteras estables; devolución futura, ejecución material, compensaciones y catálogo Tipo mantienen pendientes propios. |

Se conserva íntegramente Documentation y recorrido ya contrastados. Realización de devolución y registro en Sistema son hechos diferentes; una propuesta o intención no sustituye una devolución realizada, y no registrar no niega por sí solo lo ocurrido fuera del Sistema. El tratamiento interno y conjunto imprescindible se validan antes de registrar, sin reutilizar el Pago original ni duplicar un movimiento del mismo hecho. Límites del análisis posterior no revierten devolución válida. Primera consolidación conforme a NOM-001 §14.4 después de la fase requerida por ARQ-000 §21.18.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.

## 10. Compleción documental de la Association

**Corrección 2026-10-28 (§26.450): CU-028 1.2 — Consolidado.** Se completa la Documentation exacta de la Association ya definida en la guía, resolviendo la omisión registrada en §26.449. Actor, Name, tipo y extremos conservados.

**Revisión compatible del cambio:** comprobados Gestor, facultad específica, objetivo y alcance de la participación frente a la fuente, Actor general de CU-000 §9.5 bis y guía existente. La nueva cita reproduce literalmente la guía; no introduce otra relación, extremo, permiso, regla o comportamiento. CU-000 §§17/25 (correspondencia documental del criterio 42), NOM-001 §14.5 y ARQ-000 §21.18 aplicados al cambio: propósito/alcance conservados; estructura, coherencia interna y transversal, referencias, rutas, dependencias, terminología, ejemplos, pendientes, estado/versión, fecha, trazabilidad y ubicación activa revisados. La matriz funcional de la consolidación anterior se conserva con su alcance; no se afirma una nueva reevaluación integral de los 48 criterios.

No se modifican DA/DS o sus guías: la omisión está en el texto canónico de la Association del caso. La asociación sólo se materializará cuando una vista justificada lo necesite, reutilizando identidades; no se exige Use Case Diagram individual ni convertir todo CU ausente del XMI en trabajo obligatorio.
