# CU-099 — Consultar el extracto económico de un elemento

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Consultar el extracto económico de un elemento |
| **Identificador** | CU-099 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-11-10 |
| **Última revisión** | 2026-11-13 |
| **Descripción** | Consulta movimientos relacionados con un elemento, sus funciones y cuantías atribuibles, con detalle, cobertura y límites diferenciados. |
| **Documentos relacionados** | CU-000 · DS-000 · DC-027 · PRC-015 · RF-000 · DOM-002 · CU-084 · CU-098 |
| **Dependencias** | RF-ECO-002/002A/009; RN-ECO-002/002A/004/008; RN-SEG-001; RN-AUD-001/002; DC-027 §13.12 |
| **Palabras clave** | extracto, ApunteContable, ApunteCausante, elemento, atribución, funciones, detalle, cobertura |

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
- [14. Auditoría](#14-auditoría)
- [15. Notificaciones y comunicaciones](#15-notificaciones-y-comunicaciones)
- [16. Conceptos del dominio implicados](#16-conceptos-del-dominio-implicados)
- [17. Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
- [18. Correspondencia UML canónica](#18-correspondencia-uml-canónica)
- [19. Criterios de aceptación](#19-criterios-de-aceptación)
- [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)
- [21. Revisión formal y global](#21-revisión-formal-y-global)
- [22. Primera consolidación](#22-primera-consolidación)

## 1. Propósito

Consultar los ApunteContable relacionados con un elemento concreto mediante ApunteCausante, interpretando funciones, contexto, antecedentes e importes atribuibles con su fundamento. El Gestor obtiene un extracto o detalle autorizado y, cuando lo solicite y sea suficientemente determinable, magnitudes económicas del alcance. No se necesita registrar un movimiento para solicitar la consulta.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor autorizado para actuación, elemento, ámbito y contenido |
| Actores secundarios | Ninguno confirmado |
| Proceso relacionado | PRC-015 — Gestionar Obligaciones Económicas y Pagos |
| Respaldo funcional | RF-ECO-002/002A y necesidad confirmada en DC-027 §13.12 |
| Origen de selección | Inventario §16.11.2 |
| Resultados | Extracto/detalle fundado, ausencia fundada, información limitada, impedimento o límites de conservación diferenciados |

El objetivo no duplica CU-084 o CU-098: consultar relaciones y cuantías de movimientos no determina por sí solo satisfacción de obligaciones. Un mismo mecanismo admite distintos conceptos pertinentes, sin un CU por clase.

## 3. Alcance

Una solicitud identifica un elemento funcional admitido y un alcance contextual/temporal y económico interpretable. Ejemplos confirmados: Acta, práctica realizada, Persona, Buque o participación. La enumeración no constituye por sí sola un registro técnico abierto a cualquier clase; la referencia debe resolverse de forma controlada y dentro del permiso. No elegir otro elemento por coincidir su nombre o identificador numérico.

Recuperar apuntes y relaciones pertinentes, con naturaleza/concepto, importe y moneda, Fechas funcionales, funciones de relación y antecedentes necesarios. El conjunto se delimita por relaciones y criterio expresos, no por todos los movimientos globales de recursos o personas alcanzables indirectamente. Un movimiento figura una vez aunque existan varias funciones o rutas hacia el mismo elemento.

Distinguir importe total e imputado. Principal, pagador, beneficiario, recurso y contexto no acreditan por sí solos atribución íntegra. La cuantía atribuible necesita base/conjunto de reparto, función y fundamento suficientes; no 100 % por defecto ni suma de repartos alternativos. Los criterios responsables se conservan en [DC-027 §13.12](../../07-diseno/DC-diagramas-clases/DC-027-Economia-Pagos-y-Trazabilidad-Contable.md).

Detalle y magnitudes pueden solicitarse según el alcance, sin obligar a consultar antes todos los movimientos, abrir una pantalla o recorrer cada apunte mediante bucle. Saldo inicial/final, ingresos o gastos sólo se presentan si criterio, cobertura, periodo, moneda y efectos permiten fundamentarlos. Una lista conocida puede conservarse aunque sus totales no sean determinables. No fórmula universal, conversión, redondeo, tolerancia o compensación supuestos.

Fuera: registrar/corregir apuntes, causantes, repartos o hechos; aplicar Pagos; acreditar evidencia; transferir dinero; crear devoluciones/compensaciones; determinar satisfacción completa de AlumnoActa/Acta, rentabilidad/previsión, situación académica, cierre o continuidad; producir informe exportable o comunicación externa. No clases de extracto/cuenta económica, saldo editable o instantánea obligatoria. Pago externo sin apunte no se convierte en movimiento interno para completar el extracto; sólo puede explicar el contexto que realmente esté conservado.

## 4. Actores

Gestor canónico conforme a CU-000 §9.5 bis. Autorizar actuación, referencia concreta y contenido; el acceso al elemento no concede todos sus movimientos ni el detalle de todos sus causantes. Los sujetos de los movimientos y los mecanismos internos no se convierten en actores adicionales. Consulta de Auditoria reservada al Administrador del Sistema autorizado.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita el extracto de un elemento y precisa el alcance pertinente, pudiendo solicitar detalle o magnitudes del mismo objetivo. No requiere proponer un hecho nuevo o una determinación económica previa.

## 6. Precondiciones

1. Identidad de acceso y contexto de gestión identificables.
2. Referencia suficiente al concepto/elemento y alcance para iniciar la comprobación.

Existencia, pertenencia, admisión de la referencia, autorización, cobertura y suficiencia se verifican durante el flujo. No se presupone que existan movimientos, que el elemento esté disponible para toda operación ordinaria o que puedan calcularse totales.

## 7. Flujo principal

1. El Gestor solicita el extracto e identifica elemento y alcance inicial.
2. El Sistema comprueba autorización de acceso a la actuación y ámbito solicitado.
3. El Gestor precisa referencia, criterio contextual/temporal, funciones pertinentes y, cuando corresponda, detalle o magnitudes solicitados. No todos son filtros obligatorios universales.
4. El Sistema resuelve el concepto admitido y elemento concreto, interpreta alcance y autorización de la propuesta; distingue disponibilidad ordinaria y acceso histórico permitido.
5. Recupera apuntes, ApunteCausante y antecedentes pertinentes del alcance permitido; comprueba correspondencias e identidad para no repetir un movimiento por varias funciones/rutas.
6. Valora cobertura y suficiencia de recuperación y significado de los hechos y relaciones; identifica coincidencias, ausencia suficientemente fundada o información conocida con límites.
7. Interpreta movimientos y funciones, separando importe total y cuantía atribuible con base/conjunto de reparto y reglas existentes. Conserva límites de atribución sin convertir contexto en imputación íntegra.
8. Si se solicitó detalle, comprueba la pertinencia y permiso del movimiento/relaciones solicitados y prepara el detalle permitido, o su límite sin divulgar información ajena.
9. Si se solicitaron magnitudes, valora cobertura, moneda, periodo, efectos y criterios; prepara sólo las fundamentadas o expresa por qué su alcance es limitado/indeterminado.
10. Reúne extracto, detalle y magnitudes pertinentes con fundamento, referencias y límites diferenciados; una parte fundada no acredita completitud de todas las demás.
11. Revalida autorización, alcance y vigencia suficiente de la respuesta antes de comunicarla.
12. Conserva fundamento, alcance, referencias y trazabilidad realmente exigibles y comprueba su cumplimiento; no crea otro registro cuando no existe exigencia adicional.
13. Comunica extracto/detalle autorizado, ausencia fundada, parte conocida o límites, distinguiendo lo relacionado de lo atribuible y los límites de conservación.

Una respuesta sin movimientos sólo deriva de cobertura suficiente del alcance; recuperación fallida no llega por sí sola a ausencia fundada. La selección de detalle y magnitudes es funcional y no impone pantallas, exportación, paginación, consultas completas previas o recálculo automático en bucle.

## 8. Flujos alternativos

| Alternativa y origen | Tratamiento y continuidad |
| --- | --- |
| A1 — Sin coincidencias con cobertura suficiente, paso 6 | Preparar ausencia fundada sólo para el elemento/alcance consultados; no inexistencia global de hechos, deuda cero o Pago. Continuar a reunión, revalidación y conservación. |
| A2 — Recuperación o interpretación parciales, pasos 5–7 | Preparar movimientos y relaciones conocidos con límites de cobertura/atribución; no vacío ficticio. Continuar con el alcance que sea interpretable. |
| A3 — Varias funciones o rutas, pasos 5–7 | Mostrar una vez el movimiento y diferenciar funciones pertinentes sin multiplicar importes. Mantener fundamento de cada atribución. |
| A4 — Detalle no solicitado, paso 8 | Continuar sin exigir recuperar o mostrar todo el detalle de los causantes. |
| A5 — Magnitudes no solicitadas, paso 9 | Continuar con extracto/detalle sin totalización obligatoria. |
| A6 — Elemento fuera de disponibilidad ordinaria, paso 4 | Si identidad histórica y permiso permiten la consulta, conservar contexto y continuar; no restaurar el elemento ni borrar su historia. |
| A7 — Conservación adicional no exigible, paso 12 | Responsabilidad satisfecha sin instantánea o Auditoria universal; comunicar la respuesta autorizada. |

## 9. Excepciones

| Excepción | Tratamiento |
| --- | --- |
| E1 — Actuación/ámbito no autorizados, paso 2 | Impedir sin revelar movimientos o relaciones protegidos. |
| E2 — Concepto/elemento/alcance esenciales no resolubles o admitidos, paso 4 | Comunicar impedimento permitido, sin elegir otra clase/registro, inventar referencia o afirmar ausencia de movimientos. |
| E3 — Recuperación, efectos, moneda o atribución insuficientes, pasos 5–9 | Comunicar información interpretable y límites, sin total o imputación ficticios. |
| E4 — Detalle no pertinente o restringido, paso 8 | Limitar el detalle dentro de lo comunicable; no divulgar sus relaciones ajenas ni convertirlo en ausencia global. El extracto permitido conserva su alcance. |
| E5 — Magnitud solicitada no fundamentable, paso 9 | No producirla con datos/reglas supuestos; conservar extracto/detalle interpretables y señalar límite de la magnitud. |
| E6 — Respuesta deja de ser vigente/autorizada, paso 11 | No presentarla como actual o permitida; comunicar impedimento dentro del acceso, sin recalcular automáticamente en bucle. |
| E7 — Conservación exigible incompleta/indeterminada, paso 12 | Comunicar el límite sin éxito íntegro ficticio, repetir actuación, borrar hechos o suponer rollback. |

Fallo de comunicación no demuestra recepción ni invalida conservación válida. La consulta no repara referencias, datos o reglas ausentes.

## 10. Postcondiciones

| Resultado | Garantía |
| --- | --- |
| Extracto o detalle fundado | Correspondencia, significado, cobertura y atribución suficientes para el contenido comunicado; desglose y referencias autorizados. Las magnitudes sólo se incluyen si están fundamentadas. |
| Ausencia fundada | Sin movimientos pertinentes bajo cobertura suficiente del alcance, sin afirmar ausencia global, satisfacción o cantidad cero no justificada. |
| Información limitada/indeterminada | Movimientos, detalle y magnitudes conocidos diferenciados de sus límites; no completitud por disponer de una lista parcial. |
| Impedimento | No información fuera de autorización ni extracto de otro elemento/contexto. |
| Conservación limitada | Responsabilidad no satisfecha comunicada sin finalización íntegra ficticia ni modificación de los hechos. |

Ningún resultado crea movimientos, repartos o decisiones económicas/académicas, ni cambia disponibilidad del elemento.

## 11. Reglas de negocio relacionadas

| Regla | Aportación y frontera |
| --- | --- |
| RN-ECO-002/002A | Identidad, función y trazabilidad directa de causantes múltiples sin duplicación. |
| RN-ECO-004 | Tasa externa distinta de ingreso propio. |
| RN-ECO-008 | Correcciones y antecedentes sin reescritura retroactiva. |
| RN-SEG-001 | Autorización efectiva por actuación, ámbito y contenido. |
| RN-AUD-001/002 | Histórico interpretable e independiente de Auditoria. |

Fuente: [DOM-002](../../02-dominio/DOM-002-Reglas-Negocio-Dominio.md). No nuevas reglas monetarias o de restauración deducidas del objetivo de consulta.

## 12. Requisitos funcionales relacionados

| Requisito | Aportación y frontera |
| --- | --- |
| RF-ECO-002 | Relación con causantes y no duplicación de ApunteContable. |
| RF-ECO-002A | Clasificaciones variables separadas de referencias e histórico. |
| RF-ECO-009 | Pago externo sin contabilidad interna artificial. |

Fuente: [RF-000 §§22.2–22.2.1 y 22.9](../../03-requisitos/RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md). La necesidad expresa de extractos e ingresos/gastos por elemento se recoge en DC-027 §13.12; no se presenta cada RF como un procedimiento completo de extracto o totalización.

## 13. Procesos relacionados

[PRC-015](../../04-procesos/PRC-015-Gestionar-Obligaciones-Economicas-y-Pagos.md) §§1.7–1.8 y 14.12–14.15: registro interno, causantes e interpretación histórica. CU-099 consulta hechos y relaciones conservados; no ejecuta todo el proceso, registros o acreditación especializada.

## 14. Auditoría

Conservar sólo alcance, fundamento, referencias y límites exigibles para interpretar la consulta; sin copia íntegra universal del histórico o instantánea obligatoria. Auditoria complementaria no sustituye hechos y su consulta no queda autorizada por ser Gestor económico. Marcas técnicas no se convierten automáticamente en Fecha funcional.

## 15. Notificaciones y comunicaciones

Respuesta al Gestor con extracto, detalle, magnitudes suficientes, ausencia o límites permitidos. No emisión de certificado, Notificacion, archivo exportable o envío externo. El contenido no certifica por sí solo pago, liquidación o rentabilidad.

## 16. Conceptos del dominio implicados

ApunteContable, ApunteCausante, Tipo, Fecha y elemento funcional admitido, con antecedentes pertinentes. Pago, ObligacionEconomica, PagoObligacion o Documento pueden explicar contexto conservado, sin tratarlos como nuevos apuntes internos ni ejecutarlos. Sin superclase SujetoEconomico, cuenta o extracto persistente por esta consulta.

## 17. Relaciones con otros casos de uso

CU-084 y CU-098 determinan situación individual/conjunta; este extracto no los amplía ni obliga a invocarlos. CU-024–029 registran/aplican hechos diferentes, no se ejecutan para completar datos de consulta. CU-093 conserva procedencia de retribución, no implica Pago. Compartir Acta, Persona o recurso no crea include, extend, generalización o secuencia obligatoria.

## 18. Correspondencia UML canónica

**Use Case — Name:** Consultar el extracto económico de un elemento

**Documentation exacta:**

> Permite al Gestor autorizado consultar los movimientos económicos relacionados con un elemento admitido y su detalle pertinente, distinguiendo funciones de relación, importes totales y cuantías atribuibles sin duplicación, con cobertura y límites explícitos, sin crear hechos, repartos o conclusiones de satisfacción o rentabilidad.

**Actor:** Gestor canónico de §4.

**Association:** Gestor — Consultar el extracto económico de un elemento, sin nombre visible.

**Documentation exacta:**

> El Gestor identifica el elemento y el alcance económico solicitado y recibe el extracto, detalle o magnitudes fundamentadas dentro de su autorización, o la ausencia fundada, límites o impedimento correspondientes.

**[DA-098 — Consultar el extracto económico de un elemento](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-098-Consultar-el-extracto-economico-de-un-elemento.md) consolidado en 1.0:** distingue identidad/alcance, ausencia fundada y recuperación insuficiente, funciones/atribución, detalle y magnitudes opcionales y limitables por separado, revalidación y conservación. Fuente y guía secuencial preparadas; construcción y contraste material cerrados: imagen previa y fav(5).xmi conformes, descripción del paso 11 incluida. Sin cambios pendientes en Visual Paradigm. No adopta el bucle de unidades de DA-097.

**DS evaluado conforme a DS-000 §§5/6.1:** no hay colaboración temporal adicional o integración externa confirmadas que aporten claridad suficiente frente al texto y DA previsto. Sin DS reservado ni banco/servicio contable ficticio; reevaluar ante una interacción concreta.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-099-Implementacion-Visual-Paradigm.md`): elementos para futura vista temática útil, sin UCD individual obligatorio.

## 19. Criterios de aceptación

1. Referencia a concepto y elemento admitidos, contexto y autorización suficientes, sin selección por identificador aislado.
2. Un apunte una vez aunque el elemento participe con varias funciones o existan varias rutas.
3. Funciones de pagador, beneficiario, principal, recurso o contexto diferenciadas de imputación íntegra.
4. Importe total e imputado con base/conjunto y fundamento, sin 100 % supuesto o repartos alternativos sumados.
5. Detalle no solicitado no obliga a recuperar/mostrar todos los causantes.
6. Detalle restringido conserva el extracto permitido y no revela relaciones protegidas.
7. Magnitudes no solicitadas no obligan a totalizar; insuficiencia para total no elimina la lista interpretable.
8. Monedas/efectos/atribuciones incompatibles impiden totales universales o conversiones supuestas.
9. Sin coincidencias requiere cobertura suficiente; recuperación fallida no equivale a vacío o cero.
10. Histórico autorizado puede conservarse pese a indisponibilidad ordinaria del elemento, sin restaurarlo.
11. Pago externo no crea apunte ficticio; extracto no determina automáticamente deuda satisfecha o rentabilidad.
12. Revalidación y conservación exigible con resultados/límites diferenciados; tres bloques UML y guía concordantes.

Criterios de aceptación revisados documentalmente en §21; no pruebas ejecutadas de cálculo, permisos, recuperación o persistencia.

## 20. Cuestiones abiertas y estado funcional

**1.0 — Consolidado.** Primera consolidación tras guardar 0.1 En revisión, completar los 48 criterios CU y 43 DA, los 17 aspectos globales y doce criterios de aceptación documental y cerrar el contraste material de DA-098. Sin pendientes esenciales conocidos del recorrido funcional consolidado. La futura vista CU y su contraste siguen independientes; guía CU 0.1 En elaboración.

Representación controlada de referencias heterogéneas, efectos/antecedentes recuperables, precisión/política monetaria, límites, integridad y pruebas siguen pendientes antes de ejecución. El recorrido conserva información conocida y comunica magnitudes insuficientemente fundamentadas; esta consolidación no implementa esos mecanismos ni amplía CU-084/098, registros económicos o PRC-015 completo.

## 21. Revisión formal y global

Registro de la revisión previa a primera consolidación, realizada en fase 0.1 En revisión.

**CU-000 §25: 48 criterios, 45 conformes en el alcance y tres no aplicables (27, 28, 43).** La conformidad de representación/reutilización documental no acredita la futura materialización del Use Case en una vista temática. Los tres bloques canónicos coinciden con la guía.

| Nº | Criterio | Resultado | Evidencia |
| ---: | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible | Conforme en el alcance | §1/2: conocer movimientos relacionados y atribución de un elemento constituye un objetivo de gestión reconocible. |
| 2 | existe un actor externo justificable | Conforme en el alcance | §4: Gestor externo canónico bajo autorización específica. |
| 3 | el actor principal está correctamente identificado | Conforme en el alcance | §2/4: Gestor como actor principal, sin acceso universal. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real | Conforme en el alcance | §2/4: ningún actor secundario confirmado por figurar como causante o beneficiario. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos | Conforme en el alcance | §4/16: Persona, Buque, Tipo y medios internos conservan naturaleza de dominio, no de actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados | Conforme en el alcance | §4/11: identidad de acceso, sujeto del movimiento, funciones, Roles y Permisos diferenciados. |
| 7 | no existen duplicados funcionales con denominaciones diferentes | Conforme en el alcance | §2/17: CU-084 y CU-098 determinan situación económica; este objetivo consulta extracto/detalle. |
| 8 | la granularidad no convierte pasos triviales en casos independientes | Conforme en el alcance | §7: recuperación, deduplicación y valoración no generan un CU por clase o paso. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso | Conforme en el alcance | §3/17: no agrupa registros, pagos, rentabilidad, exportación o cierre académico. |
| 10 | el alcance está suficientemente delimitado | Conforme en el alcance | §3: concepto/elemento admitido y alcance económico, temporal y contextual explícitos. |
| 11 | el disparador es coherente con el comienzo del comportamiento | Conforme en el alcance | §5: solicitud de consulta sin necesidad de un movimiento nuevo. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo | Conforme en el alcance | §6: identidad y referencia iniciales; existencia, autorización y cobertura se verifican en el flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente | Conforme en el alcance | §7: trece pasos desde solicitud hasta respuesta revalidada y conservación exigible. |
| 14 | los flujos alternativos representan recorridos funcionales válidos | Conforme en el alcance | §8: siete alternativas con origen y continuidad, incluidos vacío fundado, opciones omitidas e histórico. |
| 15 | las excepciones están diferenciadas de las alternativas | Conforme en el alcance | §9: siete excepciones; restricciones de detalle/magnitudes no se convierten en impedimento global automático. |
| 16 | las postcondiciones son coherentes con los Resultados posibles | Conforme en el alcance | §10: extracto/detalle, ausencia fundada, información limitada, impedimento y conservación limitada con garantías propias. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados | Conforme en el alcance | §7–10 y DA §5: cada resultado se deriva de decisiones y recorrido identificables. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable | Conforme en el alcance | §11: reglas económicas, SEG y AUD remitidas a DOM-002 con aportación y fronteras. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso | Conforme en el alcance | §12: RF-ECO-002/002A/009 apoyan relaciones, clasificación y pago externo; necesidad específica atribuida a DC-027 §13.12. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso | Conforme en el alcance | §13: PRC-015 contextualiza registro e interpretación; la consulta no ejecuta el proceso íntegro. |
| 21 | los conceptos del dominio conservan su significado canónico | Conforme en el alcance | §3/16: ApunteContable, ApunteCausante, total, atribución y función conservan significados distintos. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional | Conforme en el alcance | §14: Auditoria complementa y no sustituye histórico; su consulta sigue reservada al Administrador del Sistema autorizado. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento | Conforme en el alcance | §15: respuesta al Gestor diferenciada de Notificacion, exportación, envío externo o recepción acreditada. |
| 24 | la trazabilidad permite comprender por qué existe el caso | Conforme en el alcance | §2/12/13 y DC-027 §13.12: necesidad confirmada, selección y fuentes responsables trazadas. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes | Conforme en el alcance | §3/11–13: referencias con aportación; no reproducción íntegra de política monetaria o contratos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML | Conforme en el alcance | §17: compartir Persona, Acta o recurso no implica relaciones UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente | No aplica | No relación include propuesta; ninguna que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente | No aplica | No relación extend propuesta; ninguna que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML | Conforme en el alcance | §17: consulta no obliga a ejecutar CU-024–029, CU-084 o CU-098 ni a una secuencia fija. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos | Conforme en el alcance | §18: Association funcional Gestor–objetivo; no relaciones para conectar casos visualmente. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas | Conforme en el alcance | §3/20: sin framework, endpoint, SQL, fórmula, bloqueo o saldo persistente anticipados. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste | Conforme en el alcance | DC-027 conserva contraste histórico previo; el CU no adopta comportamiento histórico sin fuente vigente. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo | Conforme en el alcance | Identificador comprobado al iniciar; Gestor vigente reutilizado; no importación automática de actor o relación anterior. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior | Conforme en el alcance | §1–20: recorrido comprensible desde fuente activa sin consultar documentación histórica. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram | Conforme en el alcance | §18 y guía CU: futura vista temática útil evaluada; no UCD individual obligatorio. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000` | Conforme en el alcance | §18 y DA §1: Activity Diagram justificado, preparado y materialmente contrastado. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000` | Conforme en el alcance | §18: DS evaluado conforme a DS-000 §§5/6.1 sin interacción temporal adicional que justifique otro diagrama. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente | Conforme en el alcance | §18: no DS reservado por correspondencia numérica o volumen documental. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML | Conforme en el alcance | §18 y guía: el texto funcional no acredita materialización del Use Case en una futura vista. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto | Conforme en el alcance | Guía CU paso 1: reutilización del Gestor canónico prescrita; contraste material CU futuro independiente. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales | Conforme en el alcance | Guía CU paso 2: comprobar existencia y conservar identidad en diferentes vistas, sin duplicados conceptuales. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable | Conforme en el alcance | Tres bloques canónicos CU/guía idénticos; 39 bloques DA/guía coincidentes con el XMI confirmado. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real | No aplica | Unidad nueva; no modificación de un CU consolidado en este alcance. |
| 44 | el índice general refleja correctamente los casos consolidados | Conforme en el alcance | Fila CU-099 actualizada al estado de esta fase, sin afirmar consolidación prematura. |
| 45 | el estado y versión documental son coherentes con `NOM-001` | Conforme en el alcance | 0.1 En revisión diferenciada para fuente CU/DA y guía DA; guía CU conserva En elaboración por vista futura. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes | Conforme en el alcance | §3/16: relacionado y atribuible, ausencia e insuficiencia, extracto y satisfacción diferenciados. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento | Conforme en el alcance | §20: no pendiente esencial para comprender el recorrido; representación y políticas previas a ejecución separadas. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental | Conforme en el alcance | Identidad y responsabilidad documental estables; nuevas necesidades no duplican este objetivo. |

**Revisión global — ARQ-000 §21.18: 17 aspectos.**

| Aspecto | Comprobación |
| --- | --- |
| Propósito | Consulta autorizada de movimientos y atribución por elemento. |
| Alcance | Un concepto/elemento y alcance interpretables; satisfacción, rentabilidad, registros y exportación fuera. |
| Estructura | Veinte apartados funcionales CU y fichas DA/guía; índices al principio y descripciones junto a cada elemento. |
| Coherencia interna | Recuperación insuficiente no equivale a vacío; límites de detalle y totales conservan lo interpretable. |
| Coherencia con otros documentos | Fronteras de CU-084/098 y CU-024–029 conservadas; DC-027 no reabierto. |
| Referencias | RF-ECO-002/002A/009, RN económicas/SEG/AUD, PRC-015 y DC-027 con aportación explícita. |
| Enlaces y rutas relativas | Fuentes CU/DA, guías y anclas revisadas; 35 enlaces JPG DC conservados. |
| Dependencias | Políticas monetarias, referencias y controles ejecutables siguen pendientes antes de implementación. |
| Terminología | Importe total y atribuido, función y concepto, ausencia y límite diferenciados. |
| Pendientes | Sin pendiente esencial conocido del recorrido; futura vista CU y decisiones técnicas independientes. |
| Ejemplos | Doce criterios de aceptación revisados documentalmente con trazabilidad; no simulación de datos ni pruebas ejecutables. |
| Estado | CU/DA/guía DA pasan a En revisión; guía CU En elaboración por vista futura. |
| Versión | 0.1 antes de primera consolidación; después 1.0 y sucesivas 1.x. |
| Fecha de revisión | 2026-11-13; imagen y XMI confirmado identificados. |
| Trazabilidad relevante | 48 criterios CU, 43 DA, 39 bloques DA y tres bloques CU/guía concordantes. |
| Normas aplicables | CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001/004. |
| Estructura activa del repositorio | Fuente CU en CU-10-economia, DA en 05-gestion-economica; guías en sus carpetas propias. |

**Doce criterios de aceptación de §19 — revisión documental.**

| Nº | Criterio de §19 | Comprobación documental |
| ---: | --- | --- |
| 1 | Identidad y autorización | Conforme: CU pasos 2/4 y DA resolver/admisibilidad: concepto y elemento juntos, sin fallback por identificador. |
| 2 | Un apunte una vez | Conforme: CU pasos 5/7 y DA recuperación/interpretación: varias rutas y funciones sin duplicar movimiento. |
| 3 | Funciones sin imputación automática | Conforme: Interpretación distingue principal, pagador, beneficiario, recurso y contexto. |
| 4 | Importe total y atribuible | Conforme: CU §3/DA interpretación: base y conjunto suficientes, sin 100 % supuesto o suma de repartos alternativos. |
| 5 | Detalle no solicitado | Conforme: Decisión de solicitud y salida no a Merge sin comprobación adicional obligatoria. |
| 6 | Detalle restringido | Conforme: Rama de detalle limitado continúa hacia magnitudes/reunión, conserva listado permitido. |
| 7 | Magnitudes opcionales/limitadas | Conforme: Ramas sin totalización o con total limitado continúan sin perder lista y detalle interpretables. |
| 8 | Monedas y efectos | Conforme: Valoración del fundamento impide magnitudes sin cobertura/compatibilidad y conversiones supuestas. |
| 9 | Ausencia fundada | Conforme: Decisión de ausencia sólo sí bajo cobertura; no incluye recuperación insuficiente. |
| 10 | Histórico autorizado | Conforme: Resolución distingue disponibilidad ordinaria de consulta histórica, sin restauración. |
| 11 | Pago externo y fronteras | Conforme: No apunte ficticio ni satisfacción/rentabilidad deducidas del extracto. |
| 12 | Revalidación/conservación y UML | Conforme: Revalidación, tres comunicaciones y conservación exigible diferenciadas; paridad de descripciones CU/guía y DA/guía comprobada. |

No se ejecutan pruebas de software, permisos, recuperación, cálculo, concurrencia o persistencia. Fase 0.1 En revisión anterior a primera consolidación; fuente RF-000/DOM-002 y demás cierres no se consolidan por arrastre.

## 22. Primera consolidación

**2026-11-13 — 1.0 Consolidado.** Comprobación final sin diferencias funcionales, canónicas o materiales nuevas desde la fase En revisión guardada. CU-099: 48 criterios, 45 conformes y tres no aplicables; DA-098: 43 criterios, 39 conformes y cuatro no aplicables. Diecisiete aspectos globales y doce criterios de aceptación documental revisados. Evidencia material en DA-098 §7, revisión CU §21 y DA §8.

Fuente CU, fuente DA y guía DA alcanzan 1.0. Guía CU conserva 0.1 En elaboración por futura vista temática independiente, sin afirmar materialización de sus elementos. No cambios de Visual Paradigm, nueva exportación, código o pruebas ejecutables por este cierre. Revisiones posteriores de los documentos consolidados seguirán en 1.x.
