# Vista de casos de uso — Situación económica y consultas

**Descripción:** Agrupa los objetivos de consulta de situación económica individual y conjunta, extracto de un elemento y procedencia retributiva de una participación de Instructor, con fundamento y límites, sin crear los hechos económicos consultados.

**Versión:** 1.0 · **Estado:** Consolidado · **Fecha:** 2026-11-19.

## Índice

1. [Alcance](#1-alcance)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance

Agrupa los objetivos de consulta de situación económica individual y conjunta, extracto de un elemento y procedencia retributiva de una participación de Instructor, con fundamento y límites, sin crear los hechos económicos consultados.

Vista contrastada con el modelo y su exportación gráfica el 19 de noviembre de 2026.

![Situación económica y consultas](<../imagenes/diagramas-casos-uso/Situación económica y consultas.jpg>)

## 2. Actor

**Gestor.** Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-084 | Determinar la situación económica de un AlumnoActa | Permite al Gestor autorizado determinar la situación económica de un AlumnoActa a partir de obligaciones, Pagos, aplicaciones y demás hechos pertinentes, conservando fundamento, alcance y límites sin crear movimientos, sustituir el histórico o modificar la situación académica. |
| CU-098 | Determinar la situación económica de un Acta | Permite al Gestor autorizado determinar la situación económica conjunta de un Acta a partir de sus participaciones y demás hechos económicos atribuibles, distinguiendo circuitos, obligaciones y aplicaciones sin duplicar importes, con fundamento, desglose y límites, sin crear movimientos ni decidir su rentabilidad, cierre o continuidad. |
| CU-099 | Consultar el extracto económico de un elemento | Permite al Gestor autorizado consultar los movimientos económicos relacionados con un elemento admitido y su detalle pertinente, distinguiendo funciones de relación, importes totales y cuantías atribuibles sin duplicación, con cobertura y límites explícitos, sin crear hechos, repartos o conclusiones de satisfacción o rentabilidad. |
| CU-093 | Determinar si una participación de Instructor genera retribución | Permite al Gestor autorizado determinar con fundamento si una participación o trabajo identificado de Instructor genera retribución en un contexto y alcance interpretables, valorando las posibles consecuencias y sus condiciones sin presumir procedencia o ausencia por datos incompletos ni crear obligaciones, Pagos o movimientos contables. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Determinar la situación económica de un AlumnoActa | El Gestor identifica el AlumnoActa y el alcance pertinente de la solicitud y recibe la síntesis económica fundada, sus límites o el impedimento dentro de su autorización efectiva. |
| Gestor — Determinar la situación económica de un Acta | El Gestor identifica el Acta y el alcance económico pertinente y recibe la síntesis conjunta y su desglose autorizado, sus límites o el impedimento, sin que su condición conceda acceso económico universal. |
| Gestor — Consultar el extracto económico de un elemento | El Gestor identifica el elemento y el alcance económico solicitado y recibe el extracto, detalle o magnitudes fundamentadas dentro de su autorización, o la ausencia fundada, límites o impedimento correspondientes. |
| Gestor — Determinar si una participación de Instructor genera retribución | El Gestor solicita determinar la procedencia retributiva de una participación de Instructor, precisa contexto y alcance y recibe la conclusión, fundamento y límites permitidos, sin solicitar por ello un pago o registro económico. |

## 5. Límites y trazabilidad

Una frontera Sistema contiene los objetivos; el actor Gestor permanece fuera. Las asociaciones expresan participación, sin nombre visible, sin orden de ejecución y sin autorización universal. No se definen relaciones include, extend ni generalización entre estos objetivos. Los objetos del dominio no constituyen actores por aparecer en sus nombres.

La habilitación de funciones y exigibilidad contextual se resuelven mediante Configuracion, separadas de los permisos. No se exige información de funciones deshabilitadas ni se deriva permiso de su habilitación. La agrupación no modifica las especificaciones funcionales ni sus estados.

La precisión, el redondeo y los parámetros económicos aplicables se resuelven en Configuracion. La habilitación por Empresa no equivale a autorización del Gestor. Una tasa oficial no se presume ingreso propio; una situación de cobro no determina rentabilidad. El histórico funcional no se sustituye por Auditoria. El gasto de combustible puede registrarse cuando el Gestor lo indique, sin control de consumo.

Fuentes funcionales: CU-084 §18, CU-098 §18, CU-099 §18, CU-093 §18. Los códigos identifican sus documentos responsables; no se incluyen en los nombres o descripciones UML.

[Índice de vistas](README.md).