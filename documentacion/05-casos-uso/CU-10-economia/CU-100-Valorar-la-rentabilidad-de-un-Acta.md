# CU-100 — Valorar la rentabilidad de un Acta

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Valorar la rentabilidad de un Acta |
| **Identificador** | CU-100 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-11-13 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Valora rentabilidad de un Acta con previsión, seguimiento y resultado diferenciados, fundamento, supuestos y límites, sin sustituir la decisión del Gestor. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · DC-027 · CU-009/084/098/099 · PRC-002/015 · RF-000 · DOM-002 |
| **Dependencias** | DC-027 §§13.13–13.14; RF-ACT-007 y RF-ECO-002/002A/009; RN-ACT-009/010, RN-ECO-002/002A/004/008, RN-SEG-001 y RN-AUD-001/002 |
| **Palabras clave** | rentabilidad, Acta, previsión, seguimiento, resultado económico, estimación, atribución, margen, Gestor |

**Situación vigente — 2026-11-14:** IVA/gastos fijos y política de cálculo en valoración/estimación cerrados: once comentarios confirmados mediante fav(3).xmi; **91 descripciones conformes**, texto/HTML de nodos y particiones coincidentes y comentarios de diagramas conformes. CU-100/CU-101, DA-099/100 y guías DA **1.2 Consolidados**. Nombres, tipos, particiones, conexiones, guardas y disposición gráfica conservados; no nuevas imágenes o modificaciones requeridas. Pagos y recursos siguen cerrados. Siguiente: delimitar el registro funcional de combustible. Inventario §26.661; plan §187.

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

Obtener una valoración interpretable de la rentabilidad de un Acta concreta, antes, durante o después de su realización, con resultado económico o estimación fundados y límites explícitos. La valoración informa al Gestor sin sustituir su decisión ni confundir beneficio con cobro completo.

La necesidad está confirmada en DC-027 §§13.13–13.14. Este CU desarrolla la consulta de valoración; no registra un presupuesto o una decisión sobre la realización del curso.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor autorizado para actuación, Acta, ámbito y contenido |
| Actores secundarios | Ninguno confirmado |
| Sujeto | Un Acta concreta y alcance económico interpretable |
| Fuente principal de la necesidad | DC-027 §§13.13–13.14 |
| Procesos de contexto | PRC-002 — Crear y preparar un Acta; PRC-015 — Gestionar Obligaciones Económicas y Pagos |
| Selección | Inventario §16.11.3 y §26.620 |
| Resultados | Valoración fundada, estimación identificada, información limitada/indeterminada, impedimento o conservación limitada |

CU-009 ya cubre información y decisión inicial de preparación. CU-084/098 determinan situación económica de obligaciones y CU-099 consulta movimientos; ninguno acredita por sí solo la rentabilidad solicitada.

## 3. Alcance

**Aplicación de Configuracion a IVA y gastos fijos.** Resolver para la Empresa del contexto el control económico y los usos de IVA/gastos fijos conforme a [DC-002 §§14.2.2/14.3.1](../../07-diseno/DC-diagramas-clases/DC-002-Organizacion-y-Configuracion.md). Habilitación, autorización y suficiencia económica son comprobaciones distintas. Control económico deshabilitado o habilitación esencial no resoluble impiden la nueva actuación ordinaria; no borran resultados conservados ni convierten el acceso histórico autorizado en una nueva valoración o revisión.

| Componente utilizada | Condiciones de interpretación |
| --- | --- |
| IVA | Utilizar porcentaje y tratamiento específicos del hecho cuando existan. El porcentaje por defecto sólo propone una condición en un uso que lo admita; distinguir importe con o sin IVA antes de calcular, aplicando una sola vez el tratamiento fundado. No sustituir información histórica por la configuración actual ni interpretar deshabilitación como exención o impuesto cero. No se crea un motor fiscal o una regla legal por esta configuración. |
| Gastos fijos por importe | Resolver importe de referencia por Acta y moneda. Es contribución estimada dentro del escenario/valoración admitidos; no una bolsa mensual cargada íntegramente a cada Acta ni un gasto real creado por configurar su valor. No exigir porcentaje/base propios del otro modo. |
| Gastos fijos por porcentaje | Resolver porcentaje por cien y selección de base. La magnitud base debe ser conocida y compatible en criterio, horizonte, moneda y cobertura: ingresos o gastos directos según modalidad admitida, excluyendo la propia imputación para evitar circularidad. Aplicar sólo con regla suficiente para esa base; no exigir el importe fijo del otro modo ni suponer base cero. |
| Hechos e imputaciones ya conocidos | Comprobar correspondencias antes de agregar: no sumar otra contribución configurada que represente el mismo coste y cobertura ya incorporados. Un hecho puede sustituir una previsión compatible sólo con fundamento; no restar automáticamente realizado de previsto ni asumir que todo el remanente conserva el importe inicial. Si no puede separarse la cobertura, declarar el límite. |
| Función deshabilitada | No pedir ni exigir sus parámetros exclusivos o generar nuevas componentes configuradas de ese uso. Conservar los hechos conocidos y su tratamiento histórico; desactivar no prueba que no existan impuestos o costes. Indicar el perímetro y las limitaciones cuando la valoración no cubra un componente necesario para su conclusión. |
| Precisión y conservación | Resolver la política de cálculo desde Configuracion conforme a DC-027 §§13.21/13.23: unidad, fase, posiciones intermedias, quantum compatible y operador. Cero explícito es valor, no ausencia. No imponer dos decimales, moneda, conversión o redondeo de pantalla ni volver a cuantizar hechos conservados. Preservar valores, procedencia y condiciones efectivamente aplicadas cuando sean necesarios para interpretar el resultado. |

Configuración o información insuficiente de una componente no equivale a cero ni obliga a descartar otras partes interpretables. La consulta comunica límites; el registro sólo admite cobertura limitada si cumple su propio contrato, manteniendo identidad, autorización e integridad exigibles. No declarar beneficio, margen o resultado completo sobre una base insuficiente. Las condiciones confirmadas se revalidan antes de comunicar o conservar según el recorrido; no incorporar un cambio relevante silenciosamente. La recuperación de una petición ya conservada utiliza su resultado y condiciones, sin recalcular con valores actuales.

La misma aplicabilidad rige pantallas, llamadas directas, tareas y conservación; ocultar un campo no basta. No se edita Configuracion desde estos objetivos, ni se crean obligaciones, Pagos, aplicaciones o apuntes por calcular una previsión. Registrar una estimación no decide realizar el curso; valorar rentabilidad tampoco sustituye la decisión del Gestor.

Una solicitud identifica un Acta y el contexto, momento de corte, periodo, criterio económico y modalidad pertinentes, sin exigir todos ellos como filtros universales ni todas las modalidades a la vez. La fase de vida del Acta no impone por sí sola una fórmula o un resultado definitivo. El acceso histórico permitido se distingue de su disponibilidad para operaciones ordinarias.

| Modalidad pertinente | Información y frontera |
| --- | --- |
| Previsión | Ingresos esperados y costes/gastos estimados con procedencia, supuestos, alcance y criterio suficientes. No requieren hechos económicos ya realizados ni los crean. |
| Seguimiento | Hechos conocidos e importes pendientes interpretados según el criterio, con estimación restante cuando esté disponible y sea suficiente. Resultado a la fecha y previsión final revisada permanecen diferenciados. |
| Resultado final o revisado | Ingresos, costes/gastos y correcciones atribuibles al alcance/periodo. Denominarlo final no acredita por sí solo cobertura completa, cierre académico o inmutabilidad frente a un ajuste posterior. |

Se recuperan sólo hechos, estimaciones, antecedentes y reglas disponibles y autorizados. No se presume una fuente de estimaciones ya implementada; la consulta no introduce un formulario obligatorio, registra/edita previsiones ni decide su representación o versionado técnico. Si faltan, se conserva información interpretable y se comunica el límite de la modalidad, sin inventar un presupuesto.

Distinguir ingreso/gasto reconocido, cobro/pago y previsión. Importe pendiente de cobro no se presenta como dinero recibido. Tasas a organismo externo no son automáticamente ingreso propio. Relación con Acta, práctica, Persona, Buque o recurso no implica atribución íntegra: importe total e imputado y base/conjunto de reparto deben ser suficientes. No repetir un hecho por varias relaciones, sumar Pago/aplicación/apunte como efectos económicos nuevos o sumar realizado y previsión de ese mismo efecto sin correspondencia justificada.

Beneficio o pérdida requieren cobertura y criterio suficientes; el margen, cuando se solicite, requiere además regla definida y base interpretable. Sin fórmula universal, umbral de beneficio, moneda común ficticia, conversión, redondeo, tolerancia o imputación del 100 % supuestos. Si el margen no es determinable, una valoración fundada en otros términos conserva su significado. Información incompleta no equivale a cero ingresos, cero costes o equilibrio.

Cada Empresa determina sus finalidades y criterios dentro de las condiciones obligatorias. El interés formativo o institucional puede justificar que la federación realice un curso sin beneficio; no transforma una pérdida en ganancia. La valoración no aprueba, cancela, bloquea, prepara o cierra el Acta, ni neutraliza impedimentos normativos o de seguridad.

Fuera: alta/edición de presupuestos, tarifas o previsiones; registrar obligaciones, Pagos, aplicaciones, apuntes, devoluciones o compensaciones; corregir causantes o repartos; producir una decisión de realización/continuidad, satisfacer obligaciones, modificar situación académica o exportar un informe. No nueva clase Rentabilidad, cuenta económica o instantánea universal.

## 4. Actores

Gestor canónico conforme a CU-000 §9.5 bis, con autorización efectiva por actuación, Acta, ámbito y contenido. Empresa, Persona, Instructor, Buque, causantes y mecanismos de cálculo no se convierten en actores por figurar en los datos. Consulta de Auditoria reservada al Administrador del Sistema autorizado.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita conocer o revisar la valoración de rentabilidad de un Acta en un alcance determinado. Puede hacerlo durante su vida útil sin proponer un movimiento, reabrir su preparación o registrar una decisión sobre el curso.

## 6. Precondiciones

1. Identidad de acceso y contexto de gestión identificables.
2. Referencia inicial suficiente al Acta y al objetivo de valoración para comenzar su comprobación.

Existencia, autorización, admisión del alcance, cobertura y suficiencia se verifican en el flujo. No es precondición que haya Alumnos, Pagos, apuntes, estimaciones completas, saldo positivo o un Acta académicamente cerrada.

## 7. Flujo principal

1. El Gestor solicita la valoración e identifica el Acta y alcance inicial.
2. El Sistema comprueba autorización de acceso a la actuación y ámbito solicitado.
3. El Gestor precisa la referencia y, cuando corresponda, periodo/momento de corte, modalidad, criterio de valoración y margen solicitado. No se exige solicitar todas las modalidades.
4. El Sistema resuelve Acta y contexto e interpreta admisión y autorización de la propuesta, distinguiendo disponibilidad ordinaria de acceso histórico permitido.
5. Identifica fuentes, criterio, periodos, monedas, antecedentes y Configuracion efectiva de Empresa: control económico, usos de IVA/gastos fijos y política de cálculo aplicables. Distingue habilitación esencial no resoluble de insuficiencia de una componente económica que admite comunicar límites.
6. Recupera hechos económicos y estimaciones autorizados pertinentes, con su fundamento y contexto histórico. No fabrica información o una fuente de presupuestos ausente.
7. Comprueba identidad, correspondencias y atribución: deduplica hechos y contribuciones configuradas que cubran el mismo coste, y diferencia importe total/imputado y previsión/realización. No suma dos veces ni resta automáticamente realizado de previsto; conserva límites de correspondencia o reparto.
8. Interpreta la modalidad solicitada: previsión con supuestos; seguimiento con resultado conocido y estimación restante diferenciados; o resultado final/revisado en su alcance, con correcciones y antecedente interpretable cuando corresponda.
9. Valora cobertura y coherencia de ingresos, costes/gastos, efectos, periodo, monedas y criterio; aplica IVA/gastos fijos sólo en sus usos admitidos conforme a §3. Prepara conclusiones fundamentadas o información conocida con límites, identificando las contribuciones estimadas sin convertirlas en hechos.
10. Si se solicitó margen, comprueba regla y base suficientes y prepara el margen fundamentado o su límite, conservando las demás partes interpretables de la valoración.
11. Reúne valoración, desglose pertinente, procedencia, supuestos y límites diferenciados. No equipara pérdida, ausencia fundada, estimación o insuficiencia ni presenta un subconjunto como resultado completo.
12. Revalida autorización, habilitación, contexto, alcance, condiciones de Configuracion aplicadas y vigencia suficiente antes de comunicar. Un cambio relevante no se incorpora silenciosamente ni provoca recálculo automático en bucle.
13. Conserva fundamento, alcance, referencias, supuestos, límites, condiciones de Configuracion efectivamente aplicadas y política de cálculo cuando sean necesarias; comprueba la exigencia real sin registro adicional universal. La revisión mantiene antecedente sin sobrescribir o recalcular una valoración anterior.
14. Comunica valoración o estimación fundadas, información conocida, límites o impedimento permitidos, incluyendo el límite de conservación cuando exista, sin decidir por el Gestor la realización o continuidad del curso.

La recuperación insuficiente, incluso sin hechos recuperables, no acredita ingresos/costes nulos o beneficio cero. Una modalidad limitada o un margen indeterminado no eliminan otras partes interpretables; tampoco autorizan ampliar la consulta a otra Acta o ámbito.

## 8. Flujos alternativos

| Alternativa y origen | Tratamiento y continuidad |
| --- | --- |
| A1 — Previsión sin hechos realizados, pasos 6–9 | Si existen estimaciones y criterio suficientes, preparar previsión identificada con supuestos, sin crear hechos para validarla. Continuar a margen si procede, reunión, revalidación y conservación. |
| A2 — Seguimiento con estimación restante limitada, pasos 8–9 | Conservar el resultado conocido que sea fundamentable y el límite de previsión final; no exigir una cifra final para comunicar lo conocido. |
| A3 — Resultado revisado, pasos 6–9/13 | Interpretar correcciones y antecedente disponibles en su contexto; cuando deba conservarse la revisión, mantener su relación con la valoración anterior sin sobrescribirla. |
| A4 — Pérdida o finalidad institucional, pasos 9/14 | Comunicar resultado económico sin cambiar su signo por el interés formativo. La Empresa/Gestor conserva su decisión dentro de las condiciones obligatorias. |
| A5 — Ausencia de partidas con cobertura suficiente, pasos 6–9 | Expresar ausencia sólo del alcance acreditado. El significado de una eventual cuantía nula requiere criterio suficiente; no deducir rentabilidad o equilibrio de falta de datos. |
| A6 — Margen no solicitado, paso 10 | Continuar sin producirlo ni imponer una fórmula. |
| A7 — Histórico consultable fuera de disponibilidad ordinaria, paso 4 | Continuar bajo identidad histórica y permiso suficientes, sin restaurar el Acta o reabrir su preparación. |
| A8 — Conservación adicional no exigible, paso 13 | Responsabilidad satisfecha sin instantánea o Auditoria universal; comunicar respuesta autorizada. |

Pueden existir varios límites simultáneos; conservar su alcance propio sin convertir la valoración entera en cero.

## 9. Excepciones

| Excepción | Tratamiento |
| --- | --- |
| E1 — Actuación/ámbito no autorizados, paso 2 | Impedir y comunicar sólo motivo permitido, sin datos económicos protegidos. |
| E2 — Acta, contexto o alcance esencial no resolubles/admitidos, pasos 4–5 | Comunicar impedimento, sin seleccionar otra Acta, inferir un criterio distinto o inventar una referencia. |
| E3 — Fuentes, reglas, estimaciones, atribución o cobertura insuficientes, pasos 5–9 | Preparar información conocida con límites o indeterminación; no fabricar ingresos, costes, repartos o presupuesto. No confundir insuficiencia económica con falta de identidad esencial. |
| E4 — Monedas, periodos, efectos o previsión/realización incompatibles, pasos 7–9 | No producir una conclusión conjunta sin fundamento. Conservar información distinguible y límites sin conversión o compensación supuestas. |
| E5 — Margen solicitado no fundamentable, paso 10 | Explicar el límite y conservar valoración/desglose interpretables; no imponer porcentaje, denominador o fórmula. |
| E6 — Contexto, permiso o vigencia de respuesta insuficientes, paso 12 | No comunicar como actual/autorizado el contenido preparado; comunicar impedimento dentro del acceso, sin recálculo automático. |
| E7 — Conservación exigible incompleta/indeterminada, paso 13 | Comunicar límite sin finalización íntegra ficticia, repetir consulta, borrar hechos o suponer rollback. |

Fallo de comunicación no demuestra recepción ni invalida conservación válida. El recorrido no repara datos o reglas ausentes.

## 10. Postcondiciones

| Resultado | Garantía |
| --- | --- |
| Valoración fundada | Conclusiones suficientes para alcance/criterio y cobertura comunicados; desglose y procedencia autorizados, sin certificar satisfacción de obligaciones. |
| Estimación identificada | Modalidad prevista o parte estimada expresamente diferenciada de hechos, con supuestos y fundamento suficientes. No acredita realización futura. |
| Información limitada/indeterminada | Parte conocida y límites por modalidad, cobertura, atribución o margen diferenciados; sin cero, completitud o ganancia ficticios. |
| Impedimento | No divulgación fuera de autorización ni valoración de otra Acta o criterio seleccionado silenciosamente. |
| Conservación limitada | Responsabilidad no satisfecha comunicada sin éxito íntegro ficticio ni modificación de hechos. |

No se crea un presupuesto, hecho económico o decisión de realizar/continuar/cerrar. Si corresponde conservar una revisión, no se sobrescribe la valoración anterior.

## 11. Reglas de negocio relacionadas

RN-CFG-001/002/008: resolución central, datos condicionales, habilitación e histórico. RF-CFG-001/002/004 y DC-002 §§14.2.2/14.3.1 definen el contrato de los valores utilizados; no son hechos económicos o permisos. DC-027 §§13.21–13.24 conserva política monetaria, correspondencias y cobertura.

| Regla | Aportación y frontera |
| --- | --- |
| RN-ACT-009/010 | Información y decisión inicial de preparación, valoración distinta de impedimento obligatorio; no procedimiento completo de rentabilidad durante toda la vida útil. |
| RN-ECO-002/002A | Identidad y funciones de causantes, relaciones múltiples sin duplicar hechos. |
| RN-ECO-004 | Tasa externa distinta de ingreso propio. |
| RN-ECO-008 | Antecedentes de corrección sin reescritura histórica. |
| RN-SEG-001 | Autorización efectiva por actuación, ámbito y contenido. |
| RN-AUD-001/002 | Histórico interpretable separado de Auditoria. |

Fuente: [DOM-002](../../02-dominio/DOM-002-Reglas-Negocio-Dominio.md). La necesidad específica durante la vida útil se apoya en DC-027 §§13.13–13.14; no nueva política monetaria o de aprobación deducida de estas reglas.

## 12. Requisitos funcionales relacionados

| Requisito | Aportación y frontera |
| --- | --- |
| RF-ACT-007 | Información económica y estimaciones para decidir y preparar inicialmente un Acta; no define todo este recorrido ni una clase Rentabilidad. |
| RF-ECO-002/002A | Trazabilidad de hechos y clasificación de funciones separada de referencias. |
| RF-ECO-009 | Pago externo sin apunte interno artificial. |

Fuente: [RF-000 §§10.7, 22.2–22.2.1 y 22.9](../../03-requisitos/RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md). Ningún requisito de la tabla se presenta como fórmula o procedimiento completo de rentabilidad. Fuente principal de la necesidad: [DC-027 §§13.13–13.14](../../07-diseno/DC-diagramas-clases/DC-027-Economia-Pagos-y-Trazabilidad-Contable.md).

## 13. Procesos relacionados

[PRC-002 §2.1](../../04-procesos/PRC-002-Crear-y-Preparar-un-Acta.md#21-incluido-en-el-proceso) reúne información para la decisión y preparación inicial; este CU no crea o prepara de nuevo el Acta ni ejecuta su decisión.

[PRC-015](../../04-procesos/PRC-015-Gestionar-Obligaciones-Economicas-y-Pagos.md) contextualiza hechos, causantes e histórico. La valoración no registra obligaciones, Pagos, aplicaciones o correcciones para completar sus entradas ni equivale al proceso económico íntegro.

## 14. Auditoría

Conservar únicamente fundamento, alcance, referencias, supuestos, límites y antecedentes de revisión realmente exigibles. No copia íntegra universal, instantánea obligatoria o Auditoria por cada consulta; esta no sustituye histórico funcional. La consulta administrativa de Auditoria no se concede por ser Gestor económico. Marcas técnicas no se convierten por defecto en Fecha funcional.

## 15. Notificaciones y comunicaciones

Respuesta al Gestor con valoración, estimación, desglose y límites permitidos. No Notificacion, informe exportable, certificado o envío externo por este objetivo. Comunicar beneficio, pérdida o incertidumbre no es aprobar o cancelar el curso ni acreditar cobro o recepción.

## 16. Conceptos del dominio implicados

Acta, Empresa y contexto pertinente; ApunteContable, ApunteCausante, Tipo, Fecha y antecedentes disponibles de hechos. ObligacionEconomica, Pago, PagoObligacion o Documento pueden aportar contexto conservado sin convertirse en efectos económicos nuevos sumables entre sí.

Previsión, supuesto, criterio y antecedente de valoración son responsabilidades de información funcional, sin clase, tabla, código de Tipo o mecanismo de persistencia nuevo decidido por este CU. Su representación y versionado deben concretarse antes de implementar previsiones.

## 17. Relaciones con otros casos de uso

CU-009 conserva información y decisión de preparación inicial. CU-084/098 determinan situación de obligaciones y CU-099 consulta movimientos/detalle; sus resultados no acreditan por sí solos rentabilidad. CU-024–029 registran o aplican hechos distintos y CU-093 conserva procedencia de retribución; no se ejecutan para completar esta consulta.

Compartir Acta, fuentes o criterio económico no crea include, extend, generalización o secuencia obligatoria. Registrar previsiones, tarifas o decidir continuidad no queda cubierto por mencionar sus datos.

## 18. Correspondencia UML canónica

**Use Case — Name:** Valorar la rentabilidad de un Acta

**Documentation exacta:**

> Permite al Gestor autorizado obtener una valoración de rentabilidad de un Acta en el alcance solicitado, distinguiendo previsión, seguimiento y resultado económico, hechos y estimaciones, atribución, fundamento y límites, sin crear hechos o presupuestos ni decidir automáticamente la realización, continuidad o cierre del curso.

**Actor:** Gestor canónico de §4.

**Association:** Gestor — Valorar la rentabilidad de un Acta, sin nombre visible.

**Documentation exacta:**

> El Gestor identifica el Acta, el alcance y la modalidad de valoración pertinente y recibe el resultado económico o la estimación fundamentados, la información conocida con sus límites o el impedimento correspondiente dentro de su autorización.

**[DA-099 — Valorar la rentabilidad de un Acta](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-099-Valorar-la-rentabilidad-de-un-Acta.md), fuente/guía 1.2 Consolidadas:** coordinación cerrada mediante fav(3).xmi, 44 descripciones conformes y 6 comentarios modificados confirmados. Nombres, tipos, particiones, conexiones, guardas y apariencia conservados; sin otra modificación de modelo, diagrama de clases o imagen requerida. Evidencia y revisión compatible centralizadas en Inventario §26.661.

**DS evaluado conforme a DS-000 §§5/6.1:** no se ha confirmado colaboración temporal adicional, proveedor de previsiones o integración externa cuyo modelado aporte claridad suficiente frente al texto y DA previsto. Sin DS reservado, motor contable o servicio de presupuestos ficticios; reevaluar ante una interacción concreta justificada.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-100-Implementacion-Visual-Paradigm.md`): Actor, Use Case y Association reutilizables en una futura vista temática útil, sin UCD individual obligatorio.

## 19. Criterios de aceptación

**Coordinación comprobada documentalmente:** IVA incluido/excluido aplicado una vez, porcentaje del hecho preservado, cero explícito distinto de ausencia; gastos fijos por importe o porcentaje con datos propios y base sin circularidad; coste ya cubierto no duplicado; función deshabilitada sin datos ficticios; insuficiencia con límite propio; condiciones cambiadas antes de comunicar/conservar tratadas; histórico y resultado de petición conservados sin recalcular con configuración actual. No pruebas de software ejecutadas.

1. Acta, contexto y autorización suficientes sin acceso económico universal ni sustitución silenciosa del Acta o criterio.
2. Modalidades pertinentes antes/durante/después sin obligar a producirlas todas ni decidir preparación o continuidad.
3. Previsión identificada con procedencia y supuestos suficientes, sin exigir o crear hechos realizados.
4. Seguimiento distingue resultado conocido y estimación restante/final; pendiente de cobro no equivale a caja recibida.
5. Realizado y previsión del mismo efecto no se suman sin correspondencia justificada.
6. Un hecho una vez pese a varias rutas o representaciones; no suma artificial de Pago, aplicación y apunte.
7. Importe total y atribuible con base/conjunto y fundamento; no imputación del 100 % por función contextual.
8. Cobertura insuficiente no acredita ausencia, equilibrio o ingresos/costes nulos.
9. Periodos, monedas, efectos y criterio suficientes para cada conclusión; sin conversión o compensación supuestas.
10. Margen no solicitado no se impone; margen no fundamentable conserva valoración interpretable sin porcentaje o fórmula inventados.
11. Antecedentes y revisiones conservados cuando corresponda, sin reconstruir supuestos históricos ausentes o sobrescribir una valoración previa.
12. Beneficio/pérdida, cobro completo y decisión del Gestor diferenciados; finalidad institucional no cambia el signo económico ni elimina condiciones obligatorias.
13. Tasas externas o costes compartidos no se convierten automáticamente en ingresos propios o atribución íntegra.
14. Revalidación y conservación exigible diferenciadas, sin éxito ficticio por fallo de conservación; tres bloques UML y guía concordantes.

Criterios de aceptación revisados documentalmente en §21; no pruebas ejecutadas de software, cálculo, recuperación, permisos o persistencia.

## 20. Cuestiones abiertas y estado funcional

**1.2 — Consolidado.** Coordinación de IVA/gastos fijos cerrada con fav(3).xmi: comentarios fuente/guía conformes y estructura gráfica conservada, revisión compatible completada. No otra modificación o imagen requerida; futuras vistas CU conservan su fase propia. Las evidencias de primera consolidación siguientes mantienen su alcance histórico.

**Antecedente consolidado:**

**1.0 — Consolidado.** Primera consolidación tras guardar 0.1 En revisión, completar 48 criterios CU y 43 DA, 17 aspectos globales y catorce criterios de aceptación documental y cerrar el contraste material de DA-099. Sin pendientes esenciales conocidos del recorrido funcional. Futura vista CU y contraste propios independientes; guía CU 0.1 En elaboración.

Representación de previsiones/versiones, fuentes recuperables, atribuciones, reglas/fórmulas monetarias, precisión/redondeo e integridad siguen pendientes antes de ejecución. La valoración conserva información conocida y comunica límites sin inventar entradas o conclusiones. La consolidación no implementa esos mecanismos, no decide la realización/continuidad del curso ni amplía CU-009/084/098/099 o PRC-002/015 completos.

## 21. Revisión formal y global

Registro de la revisión previa a primera consolidación, realizada en fase 0.1 En revisión.

**CU-000 §25: 48 criterios, 45 conformes en el alcance y tres no aplicables (27, 28, 43).** La conformidad documental de reutilización/representación no acredita materialización del Use Case en una futura vista temática. Tres bloques canónicos idénticos a la guía.

| Nº | Criterio | Resultado | Evidencia |
| ---: | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible | Conforme en el alcance | §1/2: valoración de rentabilidad del Acta con valor propio para el Gestor. |
| 2 | existe un actor externo justificable | Conforme en el alcance | §4: Gestor externo canónico con autorización específica. |
| 3 | el actor principal está correctamente identificado | Conforme en el alcance | §2/4: actor principal inequívoco, sin permiso económico universal. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real | Conforme en el alcance | §2/4: no actores secundarios por figurar en los datos o estimaciones. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos | Conforme en el alcance | §4/16: Empresa, recursos, causantes y mecanismos internos no son actores de la consulta. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados | Conforme en el alcance | §4/11: identidad de acceso, funciones del dominio y autorización diferenciadas. |
| 7 | no existen duplicados funcionales con denominaciones diferentes | Conforme en el alcance | §2/17: CU-009 prepara/decide inicialmente; CU-084/098 determinan obligaciones y CU-099 consulta extractos. |
| 8 | la granularidad no convierte pasos triviales en casos independientes | Conforme en el alcance | §7: modalidades y comprobación de margen no generan un CU por paso o cálculo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso | Conforme en el alcance | §3: fuera alta/edición de presupuestos, hechos económicos, decisión de continuidad, cierre e informe. |
| 10 | el alcance está suficientemente delimitado | Conforme en el alcance | §3: un Acta, alcance temporal/económico y modalidades pertinentes sin exigirlas todas. |
| 11 | el disparador es coherente con el comienzo del comportamiento | Conforme en el alcance | §5: solicitud de conocer o revisar valoración, sin nuevo movimiento o decisión. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo | Conforme en el alcance | §6: identidad/referencia iniciales; permisos, existencia, cobertura y suficiencia comprobados en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente | Conforme en el alcance | §7: catorce pasos desde solicitud a respuesta revalidada y conservación exigible. |
| 14 | los flujos alternativos representan recorridos funcionales válidos | Conforme en el alcance | §8: ocho alternativas con origen/continuidad, incluida previsión sin realización, pérdida e histórico. |
| 15 | las excepciones están diferenciadas de las alternativas | Conforme en el alcance | §9: siete excepciones; insuficiencia económica y del margen distintas de identidad o autorización esenciales. |
| 16 | las postcondiciones son coherentes con los Resultados posibles | Conforme en el alcance | §10: valoración, estimación, información limitada, impedimento y conservación limitada con garantías propias. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados | Conforme en el alcance | §7–10 y DA §5: resultados comprensibles desde recorridos, sin pérdida convertida en fallo automático. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable | Conforme en el alcance | §11: reglas ACT/ECO/SEG/AUD remitidas a DOM-002, con fronteras expresas. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso | Conforme en el alcance | §12: RF-ACT-007 y ECO-002/002A/009 aportan contexto; necesidad de vida útil atribuida a DC-027 §§13.13–13.14. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso | Conforme en el alcance | §13: PRC-002/015 son contextos más amplios, no el objetivo íntegro de valoración. |
| 21 | los conceptos del dominio conservan su significado canónico | Conforme en el alcance | §3/16: hechos, estimaciones, cobros/pagos, atribución y antecedentes mantienen significados propios. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional | Conforme en el alcance | §14: Auditoria complementaria, sin reemplazar histórico o dar consulta administrativa al Gestor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento | Conforme en el alcance | §15: respuesta al Gestor, no Notificacion, certificado, exportación o recepción acreditada. |
| 24 | la trazabilidad permite comprender por qué existe el caso | Conforme en el alcance | §2/12 y DC-027 §§13.13–13.14: necesidad confirmada, selección y respaldo identificados. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes | Conforme en el alcance | §11–13: aportación de fuentes delimitada, sin reproducción íntegra de políticas o contratos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML | Conforme en el alcance | §17: compartir Acta/fuentes no crea por sí solo relaciones UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente | No aplica | No include propuesto; ninguna relación de ese tipo que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente | No aplica | No extend propuesto; ninguna relación de ese tipo que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML | Conforme en el alcance | §17: no ejecución obligatoria de registros o consultas previas como secuencia UML. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos | Conforme en el alcance | §18: Association Gestor–objetivo, sin relaciones por conexión visual. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas | Conforme en el alcance | §3/20: sin framework, SQL, endpoint, motor o tabla de previsiones anticipados. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste | Conforme en el alcance | DC-027 mantiene su contraste histórico; el CU no importa reglas históricas sin fuente vigente. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo | Conforme en el alcance | Identificador comprobado al crear; Actor y relaciones vigentes se reutilizan por significado. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior | Conforme en el alcance | §1–20: comprensión autónoma desde fuente activa, sin dependencia de documentación anterior. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram | Conforme en el alcance | §18/guía: futura vista temática útil evaluada, sin UCD individual obligatorio. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000` | Conforme en el alcance | §18: DA-099 justificado, preparado y contrastado materialmente. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000` | Conforme en el alcance | §18: DS evaluado según DS-000 §§5/6.1, sin colaboración temporal adicional suficiente. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente | Conforme en el alcance | §18: no DS reservado por número, proveedor de previsiones o motor ficticio. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML | Conforme en el alcance | §18: texto CU no afirma materialización de Use Case o Association en futura vista. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto | Conforme en el alcance | Guía paso 1: reutilizar Gestor canónico; futura evidencia CU sigue independiente. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales | Conforme en el alcance | Guía paso 2: comprobar existencia y conservar identidad en distintas vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable | Conforme en el alcance | Tres bloques CU/guía idénticos; 44 bloques DA/guía materialmente conformes. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real | No aplica | Unidad nueva, sin modificación de CU consolidado en este alcance. |
| 44 | el índice general refleja correctamente los casos consolidados | Conforme en el alcance | Índice CU actualizado al estado de esta fase; no consolidación prematura. |
| 45 | el estado y versión documental son coherentes con `NOM-001` | Conforme en el alcance | 0.1 En revisión diferenciada para CU/DA/guía DA; guía CU En elaboración por vista futura. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes | Conforme en el alcance | §3: modalidad, realizado/estimado, rentabilidad/satisfacción y valoración/decisión diferenciados. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento | Conforme en el alcance | §20: sin pendiente esencial conocido para comprender el comportamiento; políticas/representación previas a ejecución separadas. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental | Conforme en el alcance | Identidad, trazabilidad y responsabilidad conservables en evolución, sin duplicar el objetivo. |

**Revisión global — ARQ-000 §21.18: 17 aspectos.**

| Aspecto | Comprobación |
| --- | --- |
| Propósito | Valoración autorizada de rentabilidad de un Acta con fundamento y límites. |
| Alcance | Previsión, seguimiento y resultado pertinentes; no presupuestos, registros o decisión del curso. |
| Estructura | Veinte apartados funcionales CU y fichas/flujos DA; índices iniciales, descripciones junto al elemento. |
| Coherencia interna | Una modalidad limitada conserva otras partes; margen indeterminado no elimina valoración. |
| Coherencia con otros documentos | CU-009 y CU-084/098/099 conservan objetivos; DC-027 mantiene perfil y cierre. |
| Referencias | Necesidad expresa DC-027 y aportación acotada de RF/RN/PRC, sin fórmulas importadas. |
| Enlaces y rutas relativas | Fuentes, guías y anclas coordinadas; 35 enlaces JPG DC conservados. |
| Dependencias | Representación de estimaciones/versiones, políticas monetarias y controles ejecutables siguen pendientes antes de ejecución. |
| Terminología | Hecho/estimación, ingreso/cobro, atribución/relación, valoración/decisión distintos. |
| Pendientes | Ninguno esencial conocido del recorrido; futura vista CU y decisiones técnicas propias separadas. |
| Ejemplos | Catorce criterios de aceptación revisados documentalmente; sin simulación monetaria o pruebas ejecutables. |
| Estado | CU/DA/guía DA pasan a En revisión; guía CU sigue En elaboración por vista futura. |
| Versión | 0.1 en fase previa a primera consolidación; después 1.0 y sucesivas 1.x. |
| Fecha de revisión | 2026-11-13; imagen actualizada y fav(7).xmi identificados. |
| Trazabilidad relevante | 48 criterios CU, 43 DA y 44 descripciones DA; tres bloques CU/guía idénticos. |
| Normas aplicables | CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18 y NOM-001/004. |
| Estructura activa del repositorio | CU en CU-10-economia, DA en 05-gestion-economica y guías en sus carpetas propias. |

**Catorce criterios de aceptación de §19 — revisión documental.**

| Nº | Criterio de §19 | Comprobación documental |
| ---: | --- | --- |
| 1 | Identidad y autorización | Conforme: CU pasos 2/4 y DA acceso/admisibilidad: Acta y alcance esenciales sin sustitución. |
| 2 | Modalidades pertinentes | Conforme: Tres decisiones opcionales; admisibilidad exige significado suficiente de alguna modalidad, sin decisión automática. |
| 3 | Previsión identificada | Conforme: Interpretar previsión y supuestos no exige hechos realizados ni crea presupuesto. |
| 4 | Seguimiento | Conforme: Conocido y estimación restante separados; pendiente no equivale a caja. |
| 5 | Previsión/realización | Conforme: Correspondencias separan el mismo efecto antes de preparar conclusiones. |
| 6 | Hecho único | Conforme: Recuperación/atribución no suman rutas, Pago/aplicación/apunte como efectos nuevos. |
| 7 | Atribución | Conforme: Total/imputado requieren base y conjunto; no 100 % contextual. |
| 8 | Cobertura | Conforme: Valoración conocida/limitada no convierte falta de datos en equilibrio o cero. |
| 9 | Compatibilidad | Conforme: Periodos, monedas, efectos y criterio valorados sin conversiones supuestas. |
| 10 | Margen | Conforme: Sin solicitud evita cálculo; no fundamentable conserva resto de valoración. |
| 11 | Antecedentes | Conforme: Resultado revisado y conservación exigible no sobrescriben valoración previa ni reconstruyen supuestos ausentes. |
| 12 | Decisión y finalidad | Conforme: Pérdida/finalidad institucional no modifican signo ni bloquean automáticamente; condiciones obligatorias no neutralizadas. |
| 13 | Tasas y costes compartidos | Conforme: Contexto reunido y criterio de atribución no crean ingreso propio o reparto íntegro automáticos. |
| 14 | Revalidación y conservación/UML | Conforme: Respuesta revalidada, conservación limitada distinguida; tres bloques CU/guía y 44 DA/guía conformes. |

Sin pruebas ejecutadas de software, recuperación, permisos, cálculo, concurrencia o persistencia. Fase 0.1 En revisión anterior a primera consolidación; otras fuentes conservan sus estados y cierres propios.

## 22. Primera consolidación

**2026-11-13 — 1.0 Consolidado.** Comprobación final sin diferencias funcionales, canónicas o materiales nuevas desde En revisión guardada. CU-100: 48 criterios, 45 conformes y tres no aplicables; DA-099: 43 criterios, 39 conformes y cuatro no aplicables. Diecisiete aspectos globales y catorce criterios de aceptación documental revisados. Evidencia material en DA-099 §7, revisión CU §21 y DA §8.

Fuente CU, fuente DA y guía DA alcanzan 1.0. Guía CU conserva 0.1 En elaboración por futura vista temática independiente; no se afirma materialización de sus elementos. Sin cambios de Visual Paradigm, nueva exportación, código o pruebas ejecutables por este cierre. Revisiones posteriores de documentos consolidados en 1.x.
