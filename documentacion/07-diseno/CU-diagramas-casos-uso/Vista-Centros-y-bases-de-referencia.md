# Vista de casos de uso — Centros y bases de referencia

**Descripción:** Agrupa los objetivos de participación de Centros en Actas, adscripción organizativa de Centros, mantenimiento de bases físicas y Centros de referencia de buques, conservando la independencia de sus funciones y efectos.

**Versión:** 1.0 · **Estado:** Consolidado · **Fecha:** 2026-11-19.

## Índice

1. [Alcance](#1-alcance)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance

Agrupa los objetivos de participación de Centros en Actas, adscripción organizativa de Centros, mantenimiento de bases físicas y Centros de referencia de buques, conservando la independencia de sus funciones y efectos.

Vista contrastada con el modelo y su exportación gráfica el 19 de noviembre de 2026.

![Centros y bases de referencia](<../imagenes/diagramas-casos-uso/Centros y bases de referencia.jpg>)

## 2. Actor

**Gestor.** Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-049 | Registrar la participación de un Centro en un Acta | Permite al Gestor autorizado registrar la participación y función contextual de un Centro en un Acta, conservando fundamento e histórico y preservando un Centro principal único, sin modificar adscripción organizativa o atribuir otras funciones físicas. |
| CU-050 | Mantener la adscripción de un Centro a una Empresa | Permite al Gestor autorizado mantener la adscripción organizativa opcional de un Centro a una Empresa, estableciendo, cambiando o retirando la relación cuando proceda y conservando fundamento e histórico, sin modificar automáticamente su participación o principalidad en Actas. |
| CU-059 | Mantener la base física de un Buque | Permite al Gestor autorizado mantener la base física de un Buque mediante una propuesta temporal admisible, confirmada y revalidada, conservando aplicabilidad e histórico sin alterar Centro de referencia, asignaciones o utilizaciones anteriores. |
| CU-060 | Mantener el Centro de referencia de un Buque | Permite al Gestor autorizado mantener el Centro de referencia opcional de un Buque mediante una propuesta admisible, confirmada y revalidada, conservando como máximo una referencia e histórico sin alterar base física, propiedad o hechos de actividad. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Registrar la participación de un Centro en un Acta | Gestor solicita y precisa la función de un Centro en un Acta bajo autorización específica y recibe el alcance conservado o sus límites, sin que el registro cambie adscripción organizativa o permita duplicar el Centro principal. |
| Gestor — Mantener la adscripción de un Centro a una Empresa | Gestor solicita y precisa la situación organizativa de un Centro, confirma el cambio propuesto bajo autorización específica y recibe la adscripción o ausencia de Empresa conservadas y sus límites, sin autorización universal ni modificación automática de participaciones en Actas. |
| Gestor — Mantener la base física de un Buque | Gestor solicita y precisa el mantenimiento de base física de un Buque, confirma o no confirma la propuesta temporal concreta y recibe el alcance conservado o sus límites bajo autorización específica, sin propiedad o disponibilidad universales inferidas. |
| Gestor — Mantener el Centro de referencia de un Buque | Gestor solicita y precisa establecimiento, cambio o retirada del Centro de referencia de un Buque, confirma o no confirma la propuesta concreta y recibe el alcance conservado o sus límites bajo autorización específica, sin propiedad o disponibilidad universales inferidas. |

## 5. Límites y trazabilidad

Una frontera Sistema contiene los objetivos; el actor Gestor permanece fuera. Las asociaciones expresan participación, sin nombre visible, sin orden de ejecución y sin autorización universal. No se definen relaciones include, extend ni generalización entre estos objetivos. Los objetos del dominio no constituyen actores por aparecer en sus nombres.

La habilitación de funciones y exigibilidad contextual se resuelven mediante Configuracion, separadas de los permisos. No se exige información de funciones deshabilitadas ni se deriva permiso de su habilitación. La agrupación no modifica las especificaciones funcionales ni sus estados.

La participación de un Centro en un Acta, su adscripción a Empresa, la base física y el Centro de referencia de un Buque conservan finalidades distintas aunque coincidan físicamente.

Fuentes funcionales: CU-049 §7, CU-050 §7, CU-059 §7, CU-060 §7. Los códigos identifican sus documentos responsables; no se incluyen en los nombres o descripciones UML.

[Índice de vistas](README.md).