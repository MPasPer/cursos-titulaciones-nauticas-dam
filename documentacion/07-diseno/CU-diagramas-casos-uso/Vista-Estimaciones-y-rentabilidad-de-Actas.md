# Vista de casos de uso — Estimaciones y rentabilidad de Actas

**Descripción:** Agrupa los objetivos de registro de estimaciones económicas y valoración de rentabilidad de Actas, diferenciando propuestas conservadas, hechos y resultados analíticos sin decidir automáticamente la realización, continuidad o cierre de un curso.

**Versión:** 1.0 · **Estado:** Consolidado · **Fecha:** 2026-11-19.

## Índice

1. [Alcance](#1-alcance)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance

Agrupa los objetivos de registro de estimaciones económicas y valoración de rentabilidad de Actas, diferenciando propuestas conservadas, hechos y resultados analíticos sin decidir automáticamente la realización, continuidad o cierre de un curso.

Vista contrastada con el modelo y su exportación gráfica el 19 de noviembre de 2026.

![Estimaciones y rentabilidad de Actas](<../imagenes/diagramas-casos-uso/Estimaciones y rentabilidad de Actas.jpg>)

## 2. Actor

**Gestor.** Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-101 | Registrar una estimación económica de un Acta | Permite al Gestor autorizado registrar una primera estimación económica de un Acta o una nueva revisión, conservando alcance, escenario, criterio, partidas, fuentes, supuestos, condiciones aplicadas, cobertura y antecedente pertinentes, sin sobrescribir versiones previas, modificar hechos económicos realizados o decidir la realización, continuidad o cierre del curso. |
| CU-100 | Valorar la rentabilidad de un Acta | Permite al Gestor autorizado obtener una valoración de rentabilidad de un Acta en el alcance solicitado, distinguiendo previsión, seguimiento y resultado económico, hechos y estimaciones, atribución, fundamento y límites, sin crear hechos o presupuestos ni decidir automáticamente la realización, continuidad o cierre del curso. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Registrar una estimación económica de un Acta | El Gestor identifica el Acta y el alcance de la estimación, aporta la propuesta inicial o revisada y su fundamento, confirma o cancela antes de conservar y recibe la versión registrada, el resultado existente recuperado o los límites, impedimento o conflicto correspondientes dentro de su autorización. |
| Gestor — Valorar la rentabilidad de un Acta | El Gestor identifica el Acta, el alcance y la modalidad de valoración pertinente y recibe el resultado económico o la estimación fundamentados, la información conocida con sus límites o el impedimento correspondiente dentro de su autorización. |

## 5. Límites y trazabilidad

Una frontera Sistema contiene los objetivos; el actor Gestor permanece fuera. Las asociaciones expresan participación, sin nombre visible, sin orden de ejecución y sin autorización universal. No se definen relaciones include, extend ni generalización entre estos objetivos. Los objetos del dominio no constituyen actores por aparecer en sus nombres.

La habilitación de funciones y exigibilidad contextual se resuelven mediante Configuracion, separadas de los permisos. No se exige información de funciones deshabilitadas ni se deriva permiso de su habilitación. La agrupación no modifica las especificaciones funcionales ni sus estados.

La precisión, el redondeo y los parámetros económicos aplicables se resuelven en Configuracion. La habilitación por Empresa no equivale a autorización del Gestor. Una tasa oficial no se presume ingreso propio; una situación de cobro no determina rentabilidad. El histórico funcional no se sustituye por Auditoria. El gasto de combustible puede registrarse cuando el Gestor lo indique, sin control de consumo.

Fuentes funcionales: CU-101 §18, CU-100 §18. Los códigos identifican sus documentos responsables; no se incluyen en los nombres o descripciones UML.

[Índice de vistas](README.md).