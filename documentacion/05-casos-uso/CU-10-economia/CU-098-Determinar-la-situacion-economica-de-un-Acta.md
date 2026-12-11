# CU-098 — Determinar la situación económica de un Acta

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Determinar la situación económica de un Acta |
| **Identificador** | CU-098 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-11-10 |
| **Última revisión** | 2026-11-10 |
| **Descripción** | Síntesis económica de un Acta con hechos propios y compartidos atribuibles, desglose, circuitos diferenciados y límites de cobertura, sin nuevos movimientos o decisión de rentabilidad. |
| **Documentos relacionados** | CU-000 · CU-084 · CU-024–029 · PRC-015 · RF-000 · DOM-002 · DC-027 · DS-000 |
| **Dependencias** | RF-ECO-004/005/009; RN-ECO-003/004/005/006/007/008; RN-SEG-001; RN-AUD-001/002; DC-027 §13.12.2; inventario §16.11.1 |
| **Palabras clave** | Acta, situación económica, cobro, obligación, aplicación, circuito, atribución, cobertura, desglose |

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

Obtener una síntesis económica conjunta de un Acta identificada, desde los hechos pertinentes de sus AlumnoActa y los demás hechos propios o compartidos que le correspondan. El Gestor puede conocer qué obligaciones pertenecen al alcance, qué está cubierto y qué queda pendiente cuando sea determinable, con desglose y límites suficientes. No necesita registrar un Pago nuevo para solicitar la consulta.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor autorizado para actuación y ámbito económico |
| Actores secundarios | Ninguno confirmado |
| Proceso relacionado | PRC-015 — Gestionar Obligaciones Económicas y Pagos |
| Requisito nuclear | RF-ECO-005 — Determinar el Estado económico a partir de los hechos económicos |
| Necesidad específica del conjunto | Confirmación del responsable; inventario §16.11.1 y DC-027 §13.12.2 |
| Resultado | Síntesis conjunta fundada; síntesis limitada/indeterminada; impedimento; límites de conservación diferenciados |

RF-ECO-005 sustenta la determinación desde hechos; no se le atribuye una especificación completa previa de agregación de Acta. La autonomía está justificada por hechos propios y compartidos que no se resuelven sumando resultados individuales. CU-084 conserva su alcance de un AlumnoActa.

## 3. Alcance

Una solicitud se refiere a un Acta y un alcance contextual, económico y temporal interpretable. Delimita Empresa/circuito pertinente y dimensiones consultadas. Incluye participaciones y hechos atribuibles con fundamento; no todos los movimientos globales de Personas, instructores, proveedores o recursos relacionados con el curso.

Reunir ObligacionEconomica, Pago, PagoObligacion, ajustes, devoluciones, compensaciones y demás antecedentes pertinentes. Distinguir cobro del precio del curso, tasas externas y obligaciones de pago de la organización. La condición de participación, causante principal o recurso no atribuye por sí sola el importe íntegro de un hecho al Acta.

Los criterios de reunión, pertenencia, identidad, reparto y lectura del conjunto están en [DC-027 §13.12.2](../../07-diseno/DC-diagramas-clases/DC-027-Economia-Pagos-y-Trazabilidad-Contable.md). No sumar Pago, aplicación y apunte como importes económicos independientes de un mismo hecho ni repetirlo por rutas Acta/práctica/recurso. Conservar importe total e imputado diferenciados y sólo reunir magnitudes compatibles en moneda, criterio y periodo. No se impone fórmula, conversión, redondeo, tolerancia, compensación o política de exceso.

«Acta completamente cobrada» requiere alcance de cobro explícito, cobertura suficiente y todas sus obligaciones/efectos pertinentes fundados. No se deduce por mayoría de alumnos, etiquetas, coincidencia de totales o compensación aritmética entre personas. Ausencia fundada de deuda no afirma un Pago realizado. El cobro del curso no prueba que todos los gastos estén pagados ni que exista beneficio.

Fuera: alta/corrección/aplicación de hechos, acreditación especializada de evidencia, cobro/transferencia, reparto nuevo para completar datos, síntesis global de Persona/Empresa, extracto general por cualquier elemento, informe/exportación, previsiones, rentabilidad, decisión de viabilidad, situación académica y cierre o continuidad del Acta. No nuevo saldo editable, clase de agregado o instantánea obligatoria.

## 4. Actores

Gestor actúa bajo la facultad específica de consulta y acceso al ámbito/contenido económico. Su papel no concede acceso universal ni consulta de Auditoria. Alumno, Instructor, Empresa, organismo y banco no son actores adicionales por aparecer en los hechos recuperados.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita conocer la situación económica de un Acta, identificándolo y precisando el alcance pertinente. La vía de entrada no amplía sus permisos ni obliga a registrar un movimiento.

## 6. Precondiciones

1. Identidad de acceso y contexto de gestión identificables.
2. Referencia suficiente al Acta y al alcance solicitado para iniciar la comprobación.

Existencia efectiva, autorización, delimitación, pertenencia, hechos y reglas suficientes se comprueban durante el recorrido. No exigir como precondición que el Acta esté cobrada, que todos los hechos sean completos o que cada AlumnoActa tenga una síntesis previa conservada.

## 7. Flujo principal

1. El Gestor solicita la síntesis e identifica el Acta y alcance inicial.
2. El Sistema comprueba autorización para la actuación y el ámbito económico solicitado.
3. El Gestor precisa el alcance pertinente; el Sistema recupera Acta y contexto y determina si puede delimitarse sin seleccionar otro curso o ámbito silenciosamente.
4. Identifica las participaciones, obligaciones y demás hechos propios/compartidos pertinentes y las fuentes/reglas necesarias; valora qué cobertura puede sostenerse.
5. Delimita circuitos y unidades funcionales de interpretación, identificando hechos y correspondencias para no repetirlos por rutas diferentes. Una unidad es una responsabilidad de análisis, no una nueva clase o registro obligatorio.
6. Para las unidades identificadas, interpreta obligaciones, aplicaciones, situación de comprobación de Pagos, ajustes y demás efectos; incorpora fundamento y cuantía atribuible sólo cuando sean suficientes, o parte conocida y límite explícito.
7. Reúne las conclusiones y comprueba pertenencia, identidad de hechos, aplicaciones compartidas, repartos admitidos y compatibilidad de magnitudes. No incorpora de nuevo el importe íntegro de un Pago o apunte ya considerado en su dimensión.
8. Valora cobertura y coherencia conjunta por circuito y alcance. Una parte fundada no convierte el conjunto en completo, y una deuda ajena no se extingue por el saldo a favor de otro participante.
9. Prepara síntesis conjunta fundada o información conocida con límites; prepara su desglose y referencias explicativas dentro del acceso permitido.
10. Revalida autorización, contexto y vigencia suficiente de la respuesta antes de comunicarla.
11. Conserva fundamento, alcance, referencias y trazabilidad realmente exigibles y comprueba esa conservación, sin reemplazar el histórico ni crear otro registro cuando no exista exigencia adicional.
12. Comunica síntesis, desglose y alcance autorizado, o impedimento/límites correspondientes; distingue las conclusiones de cobro de las demás dimensiones económicas.

El recorrido no impone consultar CU-084 por cada AlumnoActa, recorrer una unidad por cada apunte, crear una instantánea física, bloquear la consulta hasta liquidar todo el curso o recalcular automáticamente en bucle.

## 8. Flujos alternativos

| Alternativa y origen | Tratamiento y continuidad |
| --- | --- |
| A1 — Base parcial o recuperación limitada, pasos 4–6 | Identificar parte interpretable y causas/límites. No afirmar conjunto vacío o deuda cero. Continuar a valoración conjunta con cobertura limitada, sin fabricar unidades desconocidas. |
| A2 — Unidad o atribución no interpretable, pasos 6–7 | Incorporar conocimiento y límite sin inventar importe o reparto; continuar con unidades identificadas. Trasladar la limitación material al conjunto. |
| A3 — Hecho compartido, pasos 5–7 | Incorporar una vez la aplicación o cuantía pertinente, conservando relación con el hecho original y excluyendo lo ajeno al alcance. Continuar sin duplicar por rutas. |
| A4 — Sin obligaciones exigibles, pasos 4–8 | Valorar suficiencia de cobertura y reglas; sólo comunicar ausencia fundada si está justificada. Conjunto vacío por sí solo no demuestra pago ni ausencia de deuda. Continuar a respuesta y conservación. |
| A5 — Circuito externo, pasos 6–8 | Interpretar fundamento efectivamente conservado, sin ingreso/caja interna artificial ni ejecutar acreditación. Mantenerlo en su dimensión y continuar. |
| A6 — Conservación adicional no exigible, paso 11 | Dar por satisfecha esa responsabilidad sin crear snapshot o Auditoria universal; continuar a comunicación. |

## 9. Excepciones

| Excepción | Resultado |
| --- | --- |
| E1 — Autorización inicial insuficiente, paso 2 | Impedir la consulta sin divulgar datos protegidos. |
| E2 — Acta o delimitación esencial no interpretables, paso 3 | Comunicar impedimento permitido; no sustituir por otro Acta o por consulta individual. |
| E3 — Reglas, importes, moneda, pertenencia o efectos insuficientes, pasos 4–9 | Conservar alcance interpretable y límites; no síntesis completa, conversión o regla inventada. |
| E4 — Respuesta deja de ser autorizada o suficientemente vigente, paso 10 | No presentar la síntesis preparada como actual/autorizada; comunicar impedimento dentro del acceso permitido, sin recálculo automático impuesto. |
| E5 — Conservación exigible no completada o indeterminada, paso 11 | Comunicar alcance conocido y límite de conservación, sin finalización íntegra ficticia ni borrar hechos económicos válidos o suponer rollback. |

Un fallo de recuperación, acceso o comunicación no demuestra ausencia de hechos, recepción de la respuesta ni anulación de la conservación válida.

## 10. Postcondiciones

| Resultado | Garantía funcional |
| --- | --- |
| Síntesis conjunta fundada | Hechos, reglas, atribución, contexto y cobertura suficientes para el alcance comunicado; desglose autorizado interpretable y conservación exigible satisfecha. |
| Síntesis limitada/indeterminada | Parte conocida y límites explícitos por circuito/conjunto; no declaración de cobro completo o deuda cero sin fundamento. |
| Impedimento | No se presenta otra Acta/contexto ni información fuera de autorización. |
| Conservación limitada | Se comunica la responsabilidad no satisfecha sin afirmar éxito íntegro; no reescritura o creación de hechos económicos para completarla. |

Ningún resultado crea Pago, obligación, aplicación, apunte o compensación ni cambia situación académica, cierre o decisión de viabilidad.

## 11. Reglas de negocio relacionadas

| Regla | Responsabilidad en esta consulta |
| --- | --- |
| RN-ECO-003/004 | Precio del curso y tasa oficial con destinatario/circuito distintos. |
| RN-ECO-005/006 | Aplicaciones y parcialidad; situación desde el conjunto de hechos. |
| RN-ECO-007 | Hechos económicos preservados y situación académica diferenciada. |
| RN-ECO-008 | Ajustes y antecedentes sin modificación retroactiva. |
| RN-SEG-001 | Autorización efectiva por Roles/Permisos, sin facultad universal de Gestor. |
| RN-AUD-001/002 | Histórico funcional suficiente e independiente de Auditoria. |

Fuente: [DOM-002](../../02-dominio/DOM-002-Reglas-Negocio-Dominio.md), reglas citadas. No catálogo universal de estados, fórmula o política monetaria deducidos de la consulta.

## 12. Requisitos funcionales relacionados

| Requisito | Aportación y frontera |
| --- | --- |
| RF-ECO-005 | Situación derivada desde hechos, no desde un Pago o estado aislado. Respaldo general, distinto de la necesidad específica de agregación confirmada. |
| RF-ECO-004 | Significado de PagoObligacion y aplicaciones múltiples/parciales; la consulta no las ejecuta. |
| RF-ECO-009 | Pago externo sin contabilidad interna artificial; no ejecución de acreditación. |

Fuente: [RF-000 §§22.4–22.5 y 22.9](../../03-requisitos/RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md). Estos requisitos no se presentan como un procedimiento de rentabilidad o cálculo agregado ya implementado.

## 13. Procesos relacionados

[PRC-015](../../04-procesos/PRC-015-Gestionar-Obligaciones-Economicas-y-Pagos.md) §§1.1–1.6, 4.14, 5.3 y 14.6–14.15: responsabilidades económicas, contexto del Acta, aplicaciones, histórico y causantes múltiples. CU-098 selecciona una consulta del conjunto; no absorbe registros, correcciones o todo el proceso.

## 14. Auditoría

Conservar fundamento, alcance, referencias y límites cuando sean exigibles, sin copiar íntegramente todo el histórico. Auditoria es complementaria y su consulta sigue reservada al Administrador del Sistema autorizado. No crear registro recursivo de toda lectura ni convertir una marca técnica en Fecha funcional por defecto.

## 15. Notificaciones y comunicaciones

La respuesta al Gestor comunica conclusión, desglose autorizado, límites o impedimento. No implica envío externo, certificado de pago, informe exportable o Notificacion nueva. La síntesis no decide realizar, cancelar o cerrar el curso ni cambia la situación de sus alumnos.

## 16. Conceptos del dominio implicados

Acta, AlumnoActa, ObligacionEconomica, Pago, PagoObligacion, hechos de ajuste/devolución/compensación y ApunteContable/ApunteCausante cuando sean pertinentes, con Tipo, Fecha y contexto histórico. Las participaciones/recursos permiten interpretar atribución, no incorporar todos sus movimientos. No nuevas clases conceptuales de síntesis o Rentabilidad.

## 17. Relaciones con otros casos de uso

CU-084 conserva la síntesis individual. CU-024–029 aplican o registran hechos y CU-093 determina procedencia de retribución; compartir antecedentes no impone include/extend/generalización ni ejecución nueva. CU-020/021 conservan determinación académica y cierre; CU-009 conserva preparación y decisión del Gestor. No se requiere producir nuevos hechos para consultar los existentes.

## 18. Correspondencia UML canónica

**Use Case — Name:** Determinar la situación económica de un Acta

**Documentation exacta:**

> Permite al Gestor autorizado determinar la situación económica conjunta de un Acta a partir de sus participaciones y demás hechos económicos atribuibles, distinguiendo circuitos, obligaciones y aplicaciones sin duplicar importes, con fundamento, desglose y límites, sin crear movimientos ni decidir su rentabilidad, cierre o continuidad.

**Actor:** Gestor, Documentation canónica de §4.

**Association:** Gestor — Determinar la situación económica de un Acta, sin nombre visible.

**Documentation exacta:**

> El Gestor identifica el Acta y el alcance económico pertinente y recibe la síntesis conjunta y su desglose autorizado, sus límites o el impedimento, sin que su condición conceda acceso económico universal.

**[DA-097](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-097-Determinar-la-situacion-economica-de-un-Acta.md) preparado en 0.1 — En elaboración:** delimitar conjunto, reunir hechos propios/compartidos, interpretar partes y conjunto, tratar insuficiencia, revalidar y comprobar conservación. No copiar DA-083 cambiando nombres ni imponer una unidad por cada AlumnoActa; Estructura canónica en su fuente y guía; contraste material del DA cerrado en DA-097 §7.

**DS evaluado según DS-000 §§5/6.1:** no hay colaboración temporal adicional, participante externo o integración confirmados que aporten claridad suficiente frente al texto y DA previsto. No se reserva DS ni se inventa servicio contable/lifelines. Reevaluar si se concreta una colaboración que lo justifique.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-098-Implementacion-Visual-Paradigm.md`): elementos reutilizables para futura vista temática útil; no UCD aislado obligatorio.

## 19. Criterios de aceptación

1. Un Acta y alcance autorizado, sin ampliación silenciosa a Persona/Empresa u otro curso.
2. Hechos propios del Acta considerados aunque no pertenezcan a AlumnoActa.
3. Pago compartido: sólo aplicaciones pertinentes; sin total íntegro repetido por destino.
4. Apunte alcanzado por Acta, práctica y recurso: una incorporación por dimensión; atribución fundada.
5. Cobro del curso separado de tasa externa y obligaciones de pago de la organización.
6. Curso cobrado y gasto pendiente no se presentan como todo liquidado o rentable.
7. Deuda de un alumno y saldo a favor de otro no se compensan automáticamente.
8. Falta de datos, acceso, moneda o atribución suficiente limita el resultado, sin cero ficticio.
9. Ausencia fundada de deuda distinta de Pago realizado; vacío de recuperación insuficiente no basta.
10. Revalidación antes de comunicar y conservación sólo exigible, con sus límites diferenciados.
11. Histórico y contratos de hechos individuales preservados, sin nuevos movimientos o cambios académicos.
12. Documentation de Actor/Use Case/Association y guía concordantes; revisión formal/global completada en §21. Futura vista CU y su evidencia material independientes.

Criterios preparados como aceptación funcional; no pruebas ejecutadas de cálculo, permisos, concurrencia o conservación física.

## 20. Cuestiones abiertas y estado funcional

**1.0 — Consolidado.** Primera consolidación después de guardar la fase 0.1 En revisión, completar 48 criterios CU/43 criterios DA y 17 aspectos globales y cerrar el contraste material de DA-097. No quedan pendientes esenciales conocidos en el alcance funcional consolidado. La futura vista CU y su contraste siguen independientes; guía CU 0.1 En elaboración.

Representación controlada de referencias/efectos, política monetaria y de límites, integridad/concurrencia y pruebas conservan su pendiente antes de implementación. La consolidación no acredita esos mecanismos ni amplía CU-084, los registros económicos o todo PRC-015.

## 21. Revisión formal y global

**CU-000 §25: 48 criterios, 45 conformes en el alcance y tres no aplicables (27, 28, 43).** La conformidad documental de reutilización y representación del CU no acredita su futura materialización en vista temática. Actor/Use Case/Association conservan textos idénticos a la guía; no se afirma contraste material CU.

| Nº | Criterio | Resultado | Evidencia |
| ---: | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible | Conforme en el alcance | §1/2: síntesis del conjunto económico del Acta con valor propio para gestión. |
| 2 | existe un actor externo justificable | Conforme en el alcance | §4: Gestor externo canónico, con autorización específica. |
| 3 | el actor principal está correctamente identificado | Conforme en el alcance | §2/4: actor principal inequívoco. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real | Conforme en el alcance | §2/4: no actor secundario confirmado por mera aparición en datos. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos | Conforme en el alcance | §4: no banco, permiso, servicio o Sistema como Actor nuevo. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados | Conforme en el alcance | §4/11: identidad y autorización por Roles/Permisos diferenciadas de sujetos del dominio. |
| 7 | no existen duplicados funcionales con denominaciones diferentes | Conforme en el alcance | §2/17: CU-084 individual; hechos propios/compartidos justifican alcance distinto. |
| 8 | la granularidad no convierte pasos triviales en casos independientes | Conforme en el alcance | §7: pasos internos no generan otros casos por clase o cálculo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso | Conforme en el alcance | §3/17: sin registros, rentabilidad, cierre o macrogestión económica. |
| 10 | el alcance está suficientemente delimitado | Conforme en el alcance | §3: un Acta, contexto, periodo y dimensiones pertinentes. |
| 11 | el disparador es coherente con el comienzo del comportamiento | Conforme en el alcance | §5: solicitud de conocer síntesis sin nuevo movimiento. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo | Conforme en el alcance | §6: referencias e identidad iniciales; existencia y permisos se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente | Conforme en el alcance | §7: acceso, delimitación, interpretación, síntesis, revalidación y respuesta. |
| 14 | los flujos alternativos representan recorridos funcionales válidos | Conforme en el alcance | §8: seis alternativas con origen y continuidad explicitados. |
| 15 | las excepciones están diferenciadas de las alternativas | Conforme en el alcance | §9: cinco impedimentos/límites diferenciados de modalidades válidas. |
| 16 | las postcondiciones son coherentes con los Resultados posibles | Conforme en el alcance | §10: garantías de síntesis fundada/limitada, impedimento y conservación limitada. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados | Conforme en el alcance | §7–10 y DA: cada resultado se explica desde decisiones/recorridos. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable | Conforme en el alcance | §11: RN económicas, SEG y AUD referenciadas a DOM-002. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso | Conforme en el alcance | §12: RF-ECO-005 general, 004/009 fronteras; necesidad de conjunto identificada sin atribuirla íntegra al RF. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso | Conforme en el alcance | §13: PRC-015 es más amplio que esta consulta. |
| 21 | los conceptos del dominio conservan su significado canónico | Conforme en el alcance | §3/16: Pago, aplicación, obligación, apunte y atribución distintos. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional | Conforme en el alcance | §14: Auditoria complementaria, consulta administrativa no concedida a Gestor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento | Conforme en el alcance | §15: respuesta de consulta; sin Notificacion, informe o recepción acreditada implícitos. |
| 24 | la trazabilidad permite comprender por qué existe el caso | Conforme en el alcance | §2/12/13: confirmación responsable, selección, RF, RN y PRC identificados. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes | Conforme en el alcance | §3/12: criterio de atribución remitido al responsable, no reproducción íntegra de otras fuentes. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML | Conforme en el alcance | §17: relación funcional sin relación UML añadida. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente | No aplica | No include propuesto; ninguno que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente | No aplica | No extend propuesto; ninguno que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML | Conforme en el alcance | §17: ni secuencia de registros ni CU-084 requieren include. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos | Conforme en el alcance | §18: una Association; sin relaciones para conectar visualmente casos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas | Conforme en el alcance | §3/20: sin framework, tabla, endpoint, fórmula o bloqueo técnico. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste | Conforme en el alcance | Contraste histórico previo de DC-027 preservado; no fórmula histórica importada al CU. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo | Conforme en el alcance | Numeración nueva comprobada y Actor vigente reutilizado, sin importación automática. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior | Conforme en el alcance | §1–20: comprensión autónoma con referencias activas. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram | Conforme en el alcance | §18: futura vista temática útil, no UCD individual obligatorio. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000` | Conforme en el alcance | §18: DA-097 justificado, preparado y materialmente contrastado. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000` | Conforme en el alcance | §18: DS evaluado según DS-000 §§5/6.1, sin colaboración adicional suficiente. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente | Conforme en el alcance | §18: sin DS reservado por correspondencia numérica. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML | Conforme en el alcance | §18 y guía: texto no acredita Use Case materializado en futura vista. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto | Conforme en el alcance | §4 y guía paso 1: reutilización canónica de Gestor prescrita; vista CU material pendiente separada. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales | Conforme en el alcance | Guía paso 2: comprobar existencia y reutilizar identidad en vistas; no materialización nueva afirmada. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable | Conforme en el alcance | Paridad de tres bloques CU/guía comprobada; DA y sus 37 bloques ya contrastados. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real | No aplica | Unidad nueva; no modificación de CU consolidado en este alcance. |
| 44 | el índice general refleja correctamente los casos consolidados | Conforme en el alcance | Fila CU-098 e inicio actualizados como En revisión, sin consolidación prematura. |
| 45 | el estado y versión documental son coherentes con `NOM-001` | Conforme en el alcance | 0.1 En revisión real, guardada antes de primera consolidación; guía CU conserva En elaboración. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes | Conforme en el alcance | Nombres funcionales y términos Acta/AlumnoActa/circuitos coherentes. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento | Conforme en el alcance | No pendiente esencial para comprender el recorrido; fórmulas/representación quedan previas a implementación. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental | Conforme en el alcance | Identidad y fuente responsable estables, evolución posterior sin duplicación de objetivos. |

**Revisión global — ARQ-000 §21.18: 17 aspectos.**

| Aspecto | Comprobación |
| --- | --- |
| Propósito | Síntesis conjunta autorizada, sin registros nuevos. |
| Alcance | Acta y circuitos delimitados; rentabilidad, cierre y continuidad fuera. |
| Estructura | 20 apartados CU; DA y guía con fichas y flujos; índices al principio. |
| Coherencia interna | Unidad limitada se conserva; conjunto vacío pasa por valoración de cobertura. |
| Coherencia con otros documentos | CU-084 y CU-024–029 no ampliados; reglas responsables respetadas. |
| Referencias | RF/RN/PRC y DC-027 con aportación y fronteras expresas. |
| Enlaces y rutas relativas | Referencias CU/DA/guías y anclas revisadas; ubicación JPG de clases registrada separadamente. |
| Dependencias | Cierre funcional distinto de moneda, integridad, representación y pruebas técnicas. |
| Terminología | Cobrado, pagado, atribuible y rentable no se equiparan. |
| Pendientes | Sin pendientes esenciales del comportamiento; futura vista CU y datos/ejecución independientes. |
| Ejemplos | Doce criterios de aceptación revisados como consistencia, sin pruebas ejecutables afirmadas. |
| Estado | En revisión guardada para CU/DA/guía DA; guía CU En elaboración por vista pendiente. |
| Versión | 0.1 hasta primera consolidación; después 1.0 y sucesivas 1.x. |
| Fecha de revisión | 2026-11-10; evidencia material identificada. |
| Trazabilidad relevante | 48 criterios CU y 43 DA individualizados, 37 descripciones y 41 flujos ya conformes. |
| Normas aplicables | CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18 y NOM-001. |
| Estructura activa del repositorio | Fuentes y guías en sus carpetas; JPG DC en ruta comunicada por responsable, sin inferir otros movimientos. |

Doce criterios de aceptación de §19 revisados documentalmente, incluidos pagos compartidos, hechos propios del Acta, circuitos, atribución múltiple, vacío, limitación, revalidación y conservación. No pruebas de cálculo, software o persistencia ejecutadas. En revisión guardada antes de primera consolidación; cierre material del DA no modifica sus hechos de entrada ni consolida las familias RF/DOM por arrastre.

## 22. Primera consolidación

**2026-11-10 — 1.0 Consolidado.** Comprobación final sin diferencias funcionales, canónicas o materiales nuevas desde la revisión guardada. CU-098: 48 criterios, 45 conformes y tres no aplicables; DA-097: 43 criterios, 39 conformes y cuatro no aplicables. Diecisiete aspectos globales y doce criterios de aceptación documental revisados. Evidencias y detalle de contraste en DA-097 §7; revisión CU §21 y DA §8.

Fuente CU, fuente DA y guía DA alcanzan 1.0. Guía CU mantiene 0.1 En elaboración por futura vista pendiente; no se afirma materialización de sus elementos. No nueva imagen/XMI, código, fórmulas o pruebas ejecutadas por este cierre. Las futuras revisiones de estos documentos consolidados seguirán en 1.x.
