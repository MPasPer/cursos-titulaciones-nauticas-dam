# CU-029 — Registrar una compensación económica

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-029 — Registrar una compensación económica |
| **Identificador** | CU-029 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-10-28 |
| **Descripción** | Permite registrar una compensación económica admitida por las reglas aplicables, conservando qué se compensa, motivo, importe, Fechas y efectos, con antecedentes y tratamiento interno cuando corresponda, sin reescribir la obligación de origen ni convertir la compensación automáticamente en Pago o devolución. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · PRC-015 · RF-000 · DOM-002 · DOM-003 · CU-029 · DA-028 |
| **Dependencias** | RF-ECO-006/001/002/002A/005 · RN-ECO-008/001/002/002A/006/007 · PRC-015 §§8.25–8.36 · DOM-003 §§11.1/11.5–11.7.1/11.14–11.16 |
| **Palabras clave** | compensación económica, antecedentes, Pago, ApunteContable, ApunteCausante, Fecha, Tipo, histórico |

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

Registrar manualmente una compensación económica concreta admitida por reglas responsables, conservando los hechos e importes que se compensan, motivo, Fecha y efectos, con sus antecedentes y consecuencia interna exigible.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor bajo contexto de gestión y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado |
| Resultados | Compensación registrada y efecto conocido o límites comunicados; o compensación no registrada con motivo |

RF-ECO-006 contempla expresamente registrar compensaciones. PRC-015 §8.35 exige que las reglas permitan compensar importes o diferencias y conservar qué se compensa, por qué, importe, Fecha y efectos; §8.36 aporta interpretación posterior. DOM-003 §11.14 impide modificar retrospectivamente la obligación originaria. Se particulariza este registro manual, sin atribuir a las fuentes una política completa de compensaciones o ejecución de transferencias. Gestor es actor ordinario conforme a CU-000 §9.5 bis, con autorización por actuación.

El objetivo se selecciona desde las fronteras económicas pendientes. No duplica CU-024, CU-025, CU-026, CU-027 ni CU-028: la compensación tiene su propio fundamento y relación entre hechos, no es por sí sola aplicación de Pago, registro inicial, movimiento contable genérico o devolución material.

## 2. Alcance y fronteras

Una actuación conserva una compensación concreta cuyo fundamento y efecto imprescindible estén determinados y admitidos. Debe identificar qué hechos, importes o diferencias intervienen y cómo queda afectado el contexto económico conforme a su regla responsable. No basta con indicar un saldo a favor, dos cantidades o la intención de compensar: su mera coexistencia no autoriza ni hace efectiva una compensación.

No comprende diseñar políticas generales, compensación libre entre cualquier Persona o Empresa, lotes, solicitar o negociar acuerdos todavía indeterminados, ejecución bancaria, devolución material, registro de un Pago ni modificación o borrado de antecedentes. No se crea una clase CompensacionEconomica por el nombre del objetivo ni se decide persistencia técnica. Cuando un acuerdo o hecho previo sea necesario, se identifica y comprueba su suficiencia sin inventar un nuevo Actor externo o una negociación dentro de este caso.

Conserva las relaciones necesarias con obligaciones, Pagos, aplicaciones, movimientos u otros hechos relevantes, sin exigir todos a la vez ni presumir que sus participantes o ámbitos coincidan. Las reglas responsables deben admitir la combinación concreta y determinar importes y efectos. Si esos elementos imprescindibles no son verificables, suficientes o compatibles, no se registra.

Considera compensaciones, devoluciones y ajustes previos para no consumir o representar dos veces el mismo efecto. Un hecho previo legítimo no invalida automáticamente otra compensación distinta; una propuesta que reproduzca la misma operación no se registra de nuevo. No se fija signo, fórmula universal, límite, moneda, tolerancia, prioridad de imputación, compensación entre empresas o extinción automática de obligaciones.

El tratamiento contable interno se determina y valida antes de registrar. Si exige ApunteContable se conserva el movimiento correspondiente y sus causantes, sin duplicar uno que ya represente exactamente el mismo hecho. Un movimiento original distinto no se reutiliza como compensación. La ausencia de movimiento interno exige fundamento suficiente; llamar externa a una operación no lo demuestra. La falta de datos, causantes o consecuencia imprescindible impide anunciar registro completo.

El nuevo hecho explica el efecto de compensación sin cambiar retrospectivamente importe, Pago, obligación o aplicación anteriores. La situación económica se interpreta posteriormente desde el conjunto de hechos aplicables; sus límites globales no revierten una compensación válida ni suplen una regla o efecto imprescindible indeterminado. No se infiere satisfacción, anulación, Pago, devolución o cambio académico solo por existir el registro.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita registrar una compensación e identifica ámbito y hechos económicos informados que la motivan.

**Precondiciones:** identidad y contexto de gestión verificables, con referencias mínimas al contexto económico. No se presupone autorización, compatibilidad, regla suficiente, validez ni existencia del nuevo hecho; se comprueban durante el recorrido.

## 4. Flujo principal

1. Gestor solicita el registro e identifica ámbito y hechos que propone compensar.
2. Sistema comprueba autorización efectiva para esta actuación.
3. Gestor precisa qué se compensa, motivo, importe, Fechas funcionales, participantes, referencias y fundamento pertinente.
4. Sistema recupera antecedentes necesarios, compensaciones, devoluciones y ajustes previos, acuerdos exigibles e información y reglas económicas aplicables.
5. Comprueba suficiencia para valorar la compensación y todo su tratamiento interno, sin inventar reglas, hechos o datos.
6. Valora que la combinación concreta de hechos e importes sea admisible, su compatibilidad y ámbito autorizado, motivo, Fechas, duplicidad, relaciones históricas y efecto económico imprescindible. Determina si requiere movimiento interno y, en ese caso, sus datos y causantes y la correspondencia con un movimiento del mismo hecho ya conservado cuando exista.
7. Comprueba validez y conservación del conjunto exigible. Intención, regla inexistente, efecto indeterminado o propuesta duplicada impiden registrar.
8. Conserva la compensación como nuevo hecho funcional con identidad propia, qué se compensa, motivo, importe, Fechas, efectos y relaciones necesarias, sin reescribir antecedentes. No prescribe clase, tabla o mecanismo técnico.
9. Según valoración previa, conserva ApunteContable interno correspondiente y causantes o fundamento de ausencia de movimiento interno. Con movimiento debe haber al menos un ApunteCausante y exactamente uno principal; varios contextos no duplican el mismo movimiento.
10. Conserva motivo, regla aplicada, contexto, autor, referencias, datos y resultado para reconstruir el histórico, con Auditoria complementaria.
11. Determina nuevamente la situación económica con todos los hechos aplicables, incluida la compensación. Conserva efecto conocido o límites y mantiene independencia académica.
12. Comunica compensación registrada, alcance del tratamiento interno y efecto conocido o límites, sin declarar Pago, devolución material, transferencia o satisfacción por el mero registro.

El orden es funcional, sin prescribir transacciones o ejecución parcial técnica. Registro realizado comprende todo el conjunto exigible, no un nuevo hecho que omita relaciones o consecuencias internas necesarias.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Importes o diferencias admitidos | Conserva los que permite la regla concreta y su efecto, sin fórmula universal |
| Varios hechos o participantes | Conserva relaciones pertinentes y comprueba compatibilidad de ámbito sin duplicar hechos |
| Operaciones previas legítimas | Las considera al valorar el efecto disponible; no invalida una nueva compensación distinta |
| Movimiento interno exigible | Conserva movimiento correspondiente y causantes sin duplicar el mismo hecho |
| Sin movimiento interno exigible | Conserva fundamento suficiente, sin movimiento artificial |
| Interpretación global limitada después de registro válido | Conserva compensación y comunica efecto conocido y límites sin revertirla |
| Acceso denegado | No registra; comunica dentro del acceso permitido |
| Antecedentes, acuerdo exigible, datos, reglas o efecto imprescindible insuficientes | No registra ni inventa una compensación admisible |
| Duplicidad, incompatibilidad, propuesta no autorizada o no conservable | No registra ni modifica retrospectivamente hechos anteriores |

No se añade cancelación, negociación externa, reparación o ejecución automática sin fuente funcional.

## 6. Postcondiciones e histórico

En registro realizado existe un nuevo hecho de compensación con qué se compensa, motivo, importe, Fechas, efectos y relaciones necesarias, junto con consecuencia interna exigible o ausencia justificada. La obligación originaria y restantes antecedentes permanecen conservados. En no realización no se crea la compensación propuesta ni se reescribe el pasado; esto expresa no registro en Sistema, sin negar automáticamente hechos externos.

Auditoria complementa, no reemplaza, el histórico. Un Estado vigente o la modificación del importe original no sustituye el nuevo hecho. Efecto económico deriva de hechos y reglas, sin presumir satisfacción o anulación de una obligación, Pago, devolución ni cambio académico.

Naturaleza y concepto del ApunteContable, función y motivo de causantes y significado de cada Fecha mantienen clasificaciones diferenciadas mediante Tipo. Cada elemento asociado usa su rama y opciones admitidas; nuevas hojas legítimas se incorporan al catálogo para selecciones futuras sin cambiar código por cada opción, respetando reglas, disponibilidad e histórico. No se inventa lista cerrada o rama nueva de compensación. Catálogo completo y elementos asociados mantienen su tarea central en el inventario.

## 7. Fuentes y representación UML

| Fuente vigente | Aportación y frontera |
| --- | --- |
| RF-ECO-006; RN-ECO-008; PRC-015 §8.35; DOM-003 §11.14 | Compensación permitida, qué se compensa, motivo, importe, Fecha, efecto y antecedentes sin reescritura |
| RF-ECO-001/002; RN-ECO-001/002; PRC-015 §§8.25–8.32; DOM-003 §§11.6/11.7 | Movimiento interno condicionado, causantes y no duplicación |
| RF-ECO-005; RN-ECO-006/007; PRC-015 §8.36; DOM-003 §§11.15/11.16 | Interpretación conjunta e independencia académica |
| RF-ECO-002A; RN-ECO-002A; DOM-003 §11.7.1; RF-CFG-003/005; RN-CFG-005/009/011 | Clasificaciones por elemento asociado y extensión mediante Tipo |
| RN-AUD-001/002; RF-SEG-001; RN-SEG-001/002/003; CU-000 §9.5 bis | Histórico complementado por Auditoria y autorización efectiva de Gestor |

PRC-015 es proceso más amplio; el registro no define toda la política ni el ciclo de compensaciones. Relacionar antecedentes no es Association Actor–Use Case ni obliga a include con registros anteriores. No se exige ejecutar CU-027 como objetivo separado por cada compensación y no se convierte ésta en aplicación de Pago de CU-024.

**Documentation exacta del Use Case:**

> Permite registrar una compensación económica admitida por las reglas aplicables, conservando qué se compensa, motivo, importe, Fechas y efectos, con antecedentes y tratamiento interno cuando corresponda, sin reescribir la obligación de origen ni convertir la compensación automáticamente en Pago o devolución.

**Documentation exacta de la Association Gestor — Registrar una compensación económica:**

> Gestor solicita y precisa el registro de una compensación económica admitida bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni que el registro implique Pago, devolución o reescritura de la obligación original.

Una Association entre Gestor y el caso, sin include/extend/generalización artificiales. [DA-028](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-028-Registrar-una-compensacion-economica.md) aporta controles previos y alternativa de consecuencia interna. DS evaluado conforme a DS-000 §5: no se confirma colaboración temporal adicional o interacción bancaria dentro de este registro manual; no se reserva identificador. Reevaluar si una colaboración real aporta valor. Use Case y Association se materializarán en futura vista temática útil, sin UCD individual aislado.

## 8. Aceptación y estado

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05. DA-028 y guía DA también 1.0 Consolidados; imagen y fav(10).xmi conformes, sin diferencias ni cambios necesarios en Visual Paradigm.

No quedan pendientes funcionales esenciales de este registro delimitado. Guía CU 0.1 En elaboración con revisión documental cerrada; pendientes únicamente materialización y contraste del Use Case y Association en futura vista temática. Política general, negociación de acuerdos indeterminados, ejecución bancaria y demás gestión económica mantienen fronteras propias. Catálogo completo de Tipo centralizado como pendiente en el inventario. No se inicia implementación.

## 9. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0, revisión guardada 8), DA-000 §19 (1.0, 13), DS-000 §5, PRC-015 (1.1 Consolidado, 3), RF-000 (0.9 En revisión, 25), DOM-002 (0.9 En revisión, 28), DOM-003 (1.2 Consolidado, 38), ARQ-000 §21.18 (1.1 En revisión, 3), NOM-001 §§13/14.4 (1.3, 4), NOM-002 (1.0, 6) y NOM-004 §§8–10 (1.1, 7). Las fuentes En revisión conservan su estado; el cierre de esta unidad no las consolida.

RF-ECO-006 y RN-ECO-008 aportan expresamente registrar compensaciones sin reescribir antecedentes. PRC-015 §8.35 exige que las reglas permitan compensar y conservar qué se compensa, por qué, importe, Fecha y efectos; DOM-003 §11.14 impide modificar retrospectivamente la obligación de origen. Se particulariza registro manual de una combinación concreta admitida, sin definir política completa ni negociación de acuerdos todavía indeterminados. RF-ECO-001/002, PRC-015 §§8.25–8.32 y DOM-003 §§11.6/11.7 sustentan consecuencia interna condicionada y causantes pertinentes, sin movimientos artificiales ni duplicación del mismo hecho. RF-ECO-005, RN-ECO-006/007, PRC-015 §8.36 y DOM-003 §§11.15/11.16 sustentan interpretación conjunta e independencia académica. Clasificaciones diferenciadas y extensibles mediante Tipo conforme a RF-ECO-002A, RN-ECO-002A y DOM-003 §11.7.1; autorización e histórico conforme a fuentes responsables de CU-029 §7.

Evaluados individualmente **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia o motivo.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar una compensación concreta admitida por reglas y conservar qué se compensa, motivo, importe, Fechas y efectos. |
| 2 | existe un actor externo justificable; | Conforme | Gestor solicita y precisa el registro desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme | CU-000 §9.5 bis y §1: Gestor bajo contexto y autorización específicos. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin actores secundarios confirmados; no existe negociación o interacción bancaria dentro de este alcance. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Gestor no representa clases, componentes internos ni Permisos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1/3/4 separan identidad, función de gestión y autorización efectiva por actuación. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §1 distingue compensación de CU-024/025/026/027/028; no es aplicación de Pago, devolución o movimiento contable genérico. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Controles, movimiento y causantes son pasos del registro, no casos triviales separados. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2 delimita un registro, sin englobar política general, negociación de acuerdos o gestión económica completa. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Registro admitido por regla concreta; excluye compensación libre, lotes, negociación indeterminada, transferencia y reescritura. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 solicita registro e informa antecedentes, coherente con Inicio y solicitud del DA. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 no presupone autorización, compatibilidad, regla suficiente, validez ni nuevo hecho ya existente. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: controles, propuesta, recuperación, valoración completa, hecho nuevo, tratamiento interno, histórico y comunicación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: importes o diferencias admitidos, varios contextos, operaciones previas, movimiento exigible o ausencia justificada y límites globales. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | Denegación, insuficiencia y registro inválido o duplicado diferenciados de alternativas válidas. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: compensación y conjunto exigible conservados o no registro, sin reescritura ni negación automática de hechos externos. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 y DA explican compensación registrada y alcance, o no registrada con motivo. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 referencia reglas económicas, seguridad, Auditoria y Tipo desde sus fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-ECO-006 aporta registro de compensaciones; RF-ECO-001/002 consecuencia interna condicionada y RF-ECO-005 interpretación. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-015 es proceso más amplio; §8.35 sustenta compensación permitida sin atribuirle política o procedimiento completo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Obligación original preservada; Pago, ApunteContable y causantes conservan significado, sin inventar clase CompensacionEconomica. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §6: Auditoria complementa, no sustituye el histórico y no es Actor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA comunican registro, tratamiento interno y efecto conocido o límites, o impedimento. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | RF-ECO-006, RN-ECO-008 y PRC-015 §8.35 justifican selección desde fronteras pendientes. |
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
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-028 justificado por controles previos y alternativa de consecuencia contable interna. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §5, sin colaboración temporal adicional ni interacción bancaria confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS motivada y reconsiderable cuando una colaboración real añada valor. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Nombre funcional no crea clase ni Actor; acuerdos exigibles no inventan negociación externa. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía prescribe reutilizar Gestor y su Documentation canónica general. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía prescribe Use Case reutilizable sin duplicados; materialización futura pendiente explícita. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | CU y guía coinciden literalmente; DA/XMI conformes, sin afirmar contraste del Use Case pendiente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación: no se modifica un caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado con identidad, actor, grupo, nombre y ruta estables. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de 1.0 Consolidado; guía CU conserva pendiente material propio. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Compensación, Pago, ApunteContable, ApunteCausante, Fecha y Tipo coherentes con DOM y NOM vigentes. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendientes esenciales: combinación no admitida, regla o efecto imprescindible indeterminados impiden registrar. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, fuentes y fronteras estables; política general, acuerdos indeterminados, ejecución bancaria y catálogo Tipo mantienen pendientes propios. |

Se conserva Documentation y recorrido ya contrastados. La regla responsable debe admitir la combinación concreta de hechos e importes y determinar el efecto imprescindible; no se registra intención, efecto indeterminado o duplicidad. El nuevo hecho explica la compensación sin reescribir la obligación original. Tratamiento interno y conjunto exigible se validan previamente, sin duplicar movimientos. Límites globales posteriores no revierten compensación válida. Primera consolidación conforme a NOM-001 §14.4 después de la fase requerida por ARQ-000 §21.18.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.

## 10. Compleción documental de la Association

**Corrección 2026-10-28 (§26.450): CU-029 1.2 — Consolidado.** Se completa la Documentation exacta de la Association ya definida en la guía, resolviendo la omisión registrada en §26.449. Actor, Name, tipo y extremos conservados.

**Revisión compatible del cambio:** comprobados Gestor, facultad específica, objetivo y alcance de la participación frente a la fuente, Actor general de CU-000 §9.5 bis y guía existente. La nueva cita reproduce literalmente la guía; no introduce otra relación, extremo, permiso, regla o comportamiento. CU-000 §§17/25 (correspondencia documental del criterio 42), NOM-001 §14.5 y ARQ-000 §21.18 aplicados al cambio: propósito/alcance conservados; estructura, coherencia interna y transversal, referencias, rutas, dependencias, terminología, ejemplos, pendientes, estado/versión, fecha, trazabilidad y ubicación activa revisados. La matriz funcional de la consolidación anterior se conserva con su alcance; no se afirma una nueva reevaluación integral de los 48 criterios.

No se modifican DA/DS o sus guías: la omisión está en el texto canónico de la Association del caso. La asociación sólo se materializará cuando una vista justificada lo necesite, reutilizando identidades; no se exige Use Case Diagram individual ni convertir todo CU ausente del XMI en trabajo obligatorio.
