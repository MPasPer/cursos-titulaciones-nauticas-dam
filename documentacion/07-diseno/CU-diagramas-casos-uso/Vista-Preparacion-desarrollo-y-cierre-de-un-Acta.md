# Vista de casos de uso — Preparación, desarrollo y cierre de un Acta

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Representa objetivos del Gestor sobre preparación, adaptación permitida, Centro principal, convocatoria de Examen prevista, registro de impartición teórica y cierre general de un Acta, sin establecer orden obligatorio ni deducir efectos académicos individuales de su agrupación.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Preparación, desarrollo y cierre de un Acta](<../imagenes/diagramas-casos-uso/Preparación, desarrollo y cierre de un Acta.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Gestor | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-009 | Crear y preparar un Acta | Permite al Gestor crear el contexto inicial de una nueva Acta, reunir y valorar la información pertinente para decidir sobre su realización y, cuando decide realizarla y se satisfacen las condiciones obligatorias, consolidar un contexto suficientemente preparado para los procesos posteriores. |
| CU-021 | Cerrar un Acta | Permite al Gestor autorizado comprobar la finalización del recorrido general de un Acta y formalizar su cierre con Fecha funcional y contexto histórico, sin modificar situaciones académicas individuales ni deducir obtención del Titulo, y conservando el motivo cuando el cierre no puede realizarse. |
| CU-045 | Registrar la impartición de una ActividadTeorica | Permite al Gestor autorizado registrar impartición teórica sustentada y sus condiciones efectivas, conservando participaciones exigibles y límites sin deducir realización de planificación ni acreditar cumplimiento individual automáticamente. |
| CU-048 | Adaptar las condiciones concretas de un Acta | Permite al Gestor autorizado adaptar condiciones concretas de un Acta dentro del margen permitido, conservando fundamento, aplicación e histórico sin reducir obligaciones superiores ni reinterpretar automáticamente hechos o condiciones anteriores. |
| CU-051 | Cambiar el Centro principal de un Acta | Permite al Gestor autorizado cambiar el Centro principal de un Acta existente mediante una propuesta permitida, confirmada y revalidada, conservando un único principal efectivo y el histórico anterior sin alterar automáticamente adscripciones u otras participaciones. |
| CU-061 | Mantener la convocatoria de Examen prevista de un Acta | Permite al Gestor autorizado establecer, cambiar o retirar la convocatoria de Examen prevista de un Acta mediante una propuesta admisible, confirmada y revalidada, conservando una referencia opcional y singular e histórico sin alterar participaciones efectivas o Resultados. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Crear y preparar un Acta | Representa la interacción mediante la que el Gestor estudia y prepara una posible Acta y adopta la decisión funcional sobre su realización. |
| Gestor — Adaptar las condiciones concretas de un Acta | Gestor solicita y precisa una adaptación de condiciones concretas de un Acta, decide sobre la propuesta comprobada y recibe el alcance conservado o sus límites bajo autorización específica, sin poder dejar sin efecto obligaciones superiores. |
| Gestor — Cambiar el Centro principal de un Acta | Gestor solicita y precisa el cambio de Centro principal de un Acta, confirma o no confirma la propuesta concreta bajo autorización específica y recibe el alcance conservado o sus límites, sin permiso universal o modificación automática de otras participaciones. |
| Gestor — Mantener la convocatoria de Examen prevista de un Acta | Gestor solicita y precisa establecimiento, cambio o retirada de la convocatoria de Examen prevista de un Acta, confirma o no confirma la propuesta concreta y recibe el alcance conservado o sus límites bajo autorización específica, sin inscribir Alumnos o modificar condiciones oficiales. |
| Gestor — Registrar la impartición de una ActividadTeorica | Gestor solicita y precisa un registro docente bajo autorización específica y recibe su alcance, sin que la solicitud o la matrícula de los participantes pruebe impartición, asistencia o cumplimiento. |
| Gestor — Cerrar un Acta | El Gestor solicita el cierre del Acta, indica la Fecha funcional cuando procede y recibe el cierre realizado, el cierre previo existente o el impedimento dentro de su autorización efectiva. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
