# Vista de casos de uso — Convocatorias, participación y resultados de Examen

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Representa objetivos del Gestor sobre registro interno de convocatorias oficiales y sus condiciones publicadas, participación individual, Resultado inicial y revisión acreditada de Resultado de Examen, distinguiendo contexto oficial, hechos administrativos y evolución académica sin atribuir potestad para decidir condiciones oficiales o calificaciones.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Convocatorias, participación y resultados de Examen](<../imagenes/diagramas-casos-uso/Convocatorias, participación y resultados de Examen.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Gestor | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-016 | Gestionar la participación en una convocatoria de Examen | Permite al Gestor gestionar la participación individual de un AlumnoActa en la convocatoria oficial de Examen efectivamente utilizada, comprobando las condiciones aplicables y conservando sus hechos administrativos e histórico funcional sin inferir el Resultado académico. |
| CU-017 | Registrar resultado de Examen | Permite al Gestor registrar un Resultado académico de Examen en el nivel evaluativo aplicable, conservando su fuente y su vínculo inequívoco con la participación individual de origen sin confundirlo con el Estado administrativo ni sustituir Resultados anteriores. |
| CU-018 | Registrar una revisión de Resultado de Examen | Permite al Gestor registrar una revisión o rectificación acreditada de un Resultado o dato evaluativo de Examen previo, conservando su participación de origen, la actuación y la evolución entre el dato anterior y el válido posterior sin generar un nuevo intento ni perder antecedentes. |
| CU-062 | Registrar una convocatoria oficial de Examen | Permite al Gestor autorizado registrar internamente una convocatoria oficial de Examen para un Titulo existente, conservando identidad, procedencia y condiciones publicadas sin duplicación o alteración de convocatorias anteriores ni atribuir participación individual. |
| CU-063 | Actualizar las condiciones publicadas de una convocatoria de Examen | Permite al Gestor autorizado actualizar la representación interna de las condiciones publicadas de una convocatoria de Examen mediante propuesta confirmada y revalidada, conservando identidad, procedencia, aplicación e histórico sin modificar automáticamente participaciones o Resultados. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Registrar una convocatoria oficial de Examen | Gestor solicita y precisa el registro de una convocatoria oficial de Examen para un Titulo existente bajo autorización específica y recibe la convocatoria y alcance conservados o sus límites, sin emitir la publicación oficial, modificar condiciones anteriores o inscribir Alumnos. |
| Gestor — Actualizar las condiciones publicadas de una convocatoria de Examen | Gestor solicita y precisa una actualización sustentada de las condiciones publicadas de una convocatoria de Examen, confirma o no confirma la propuesta y recibe el alcance conservado o sus límites bajo autorización específica, sin decidir condiciones oficiales o alterar automáticamente actuaciones individuales. |
| Gestor — Gestionar la participación en una convocatoria de Examen | El Gestor inicia y desarrolla la gestión de una participación individual en una convocatoria de Examen dentro de su ámbito de autorización efectiva. |
| Gestor — Registrar resultado de Examen | El Gestor inicia y confirma el registro de un Resultado de Examen para una participación concreta dentro de su ámbito de autorización efectiva. |
| Gestor — Registrar una revisión de Resultado de Examen | El Gestor identifica el antecedente, aporta la actuación acreditada y confirma su registro dentro de su ámbito de autorización efectiva. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
