# Vista de casos de uso — Rectificaciones y movimientos internos

**Descripción:** Agrupa los objetivos de registro de movimientos económicos internos, ajustes, devoluciones y compensaciones, conservando sus antecedentes y efectos sin reescribir hechos previos ni confundir el registro con la ejecución material de un pago o devolución.

**Versión:** 1.0 · **Estado:** Consolidado · **Fecha:** 2026-11-19.

## Índice

1. [Alcance](#1-alcance)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance

Agrupa los objetivos de registro de movimientos económicos internos, ajustes, devoluciones y compensaciones, conservando sus antecedentes y efectos sin reescribir hechos previos ni confundir el registro con la ejecución material de un pago o devolución.

Vista contrastada con el modelo y su exportación gráfica el 19 de noviembre de 2026.

![Rectificaciones y movimientos internos](<../imagenes/diagramas-casos-uso/Rectificaciones y movimientos internos.jpg>)

## 2. Actor

**Gestor.** Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-102 | Registrar un movimiento económico interno | Permite al Gestor autorizado registrar manualmente un movimiento económico interno mediante un ApunteContable y sus causantes, comprobando habilitación, identidad, datos, atribución y ausencia de duplicidad, con propuesta confirmada y conservación exigible, sin crear automáticamente Pago u obligación ni modificar hechos anteriores. |
| CU-027 | Registrar un ajuste económico interno | Permite registrar un nuevo ajuste contable interno bajo contexto y autorización específicos, conservando importe, Fecha, causantes y relación con los antecedentes afectados, sin modificar retroactivamente los hechos históricos ni ejecutar por sí solo devoluciones o compensaciones. |
| CU-028 | Registrar una devolución económica | Permite registrar una devolución económica realizada y suficientemente fundamentada, conservando importe, Fechas y relación con sus antecedentes, con el movimiento interno y causantes cuando correspondan, sin borrar el Pago original ni ejecutar por sí solo la entrega o transferencia del importe. |
| CU-029 | Registrar una compensación económica | Permite registrar una compensación económica admitida por las reglas aplicables, conservando qué se compensa, motivo, importe, Fechas y efectos, con antecedentes y tratamiento interno cuando corresponda, sin reescribir la obligación de origen ni convertir la compensación automáticamente en Pago o devolución. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Registrar un movimiento económico interno | El Gestor solicita registrar el movimiento, precisa datos y causantes pertinentes, confirma o descarta la propuesta presentada y recibe el resultado conservado, la referencia existente o los impedimentos y límites permitidos, dentro de su autorización efectiva. |
| Gestor — Registrar un ajuste económico interno | Gestor solicita y precisa el registro de un ajuste económico interno bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni que el nuevo movimiento reescriba antecedentes o ejecute una devolución material. |
| Gestor — Registrar una devolución económica | Gestor solicita y precisa el registro de una devolución económica realizada bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni que el registro ejecute una entrega material o elimine el Pago original. |
| Gestor — Registrar una compensación económica | Gestor solicita y precisa el registro de una compensación económica admitida bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni que el registro implique Pago, devolución o reescritura de la obligación original. |

## 5. Límites y trazabilidad

Una frontera Sistema contiene los objetivos; el actor Gestor permanece fuera. Las asociaciones expresan participación, sin nombre visible, sin orden de ejecución y sin autorización universal. No se definen relaciones include, extend ni generalización entre estos objetivos. Los objetos del dominio no constituyen actores por aparecer en sus nombres.

La habilitación de funciones y exigibilidad contextual se resuelven mediante Configuracion, separadas de los permisos. No se exige información de funciones deshabilitadas ni se deriva permiso de su habilitación. La agrupación no modifica las especificaciones funcionales ni sus estados.

La precisión, el redondeo y los parámetros económicos aplicables se resuelven en Configuracion. La habilitación por Empresa no equivale a autorización del Gestor. Una tasa oficial no se presume ingreso propio; una situación de cobro no determina rentabilidad. El histórico funcional no se sustituye por Auditoria. El gasto de combustible puede registrarse cuando el Gestor lo indique, sin control de consumo.

Fuentes funcionales: CU-102 §18, CU-027 §7, CU-028 §7, CU-029 §7. Los códigos identifican sus documentos responsables; no se incluyen en los nombres o descripciones UML.

[Índice de vistas](README.md).