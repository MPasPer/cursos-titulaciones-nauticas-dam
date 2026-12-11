# Vista de casos de uso — Objetivos académicos individuales

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Presenta los objetivos de incorporar un Alumno a un Acta, trasladarlo entre Actas, cambiar de titulación y reconocer un antecedente para una condición concreta, con los actores externos que participan en cada objetivo y sin atribuir relaciones funcionales adicionales por su proximidad gráfica.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Objetivos académicos individuales](<../imagenes/diagramas-casos-uso/Objetivos académicos individuales.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Usuario | Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación. |
| Gestor | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-006 | Trasladar un Alumno entre Actas | Permite a un Gestor trasladar un Alumno desde un Acta de origen a otra Acta de destino, conservando el AlumnoActa de origen, creando un nuevo AlumnoActa para el destino y manteniendo la relación histórica entre ambas participaciones mediante AlumnoActaTraslado, junto con la trazabilidad y las consecuencias funcionales que correspondan. |
| CU-007 | Cambiar de titulación | Permite a un Gestor cambiar el contexto académico de un Alumno hacia un Titulo diferente, comprobando las condiciones aplicables al nuevo Titulo, conservando íntegramente la trayectoria anterior y utilizando antecedentes previos únicamente cuando resulten válidos, aplicables, acreditados y reconocidos cuando corresponda. |
| CU-008 | Incorporar un Alumno a un Acta | Permite a un Usuario solicitar la incorporación de un Alumno a un Acta válida y preparada, constituyendo mediante AlumnoActa el contexto individual de participación necesario para desarrollar y conservar posteriormente su recorrido académico, comprobando únicamente las condiciones que deban encontrarse resueltas en el momento de incorporación y preservando el significado histórico de dicha participación. |
| CU-015 | Reconocer antecedentes académicos | Permite al Gestor determinar y conservar un Reconocimiento de un antecedente académico perteneciente a un Alumno para una condición concreta de un AlumnoActa de destino existente, comprobando su evidencia, validez y aplicabilidad, conservando la procedencia y determinando por separado el CumplimientoRequisito cuando corresponda. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Usuario — Incorporar un Alumno a un Acta | El Usuario solicita la incorporación de un Alumno a un Acta determinada y recibe el Resultado funcional correspondiente; la identidad de acceso utilizada no implica autorización universal ni sustituye las condiciones funcionales necesarias para constituir AlumnoActa. |
| Gestor — Trasladar un Alumno entre Actas | El Gestor inicia y persigue el objetivo funcional de trasladar un Alumno desde una participación existente en un Acta de origen hacia una nueva participación en otra Acta de destino. |
| Gestor — Cambiar de titulación | El Gestor inicia y persigue el objetivo funcional de cambiar el contexto académico de un Alumno hacia un Titulo diferente. |
| Gestor — Reconocer antecedentes académicos | El Gestor inicia y participa en la valoración y decisión de reconocimiento de un antecedente académico para una condición de destino concreta, dentro del ámbito de autorización aplicable. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
