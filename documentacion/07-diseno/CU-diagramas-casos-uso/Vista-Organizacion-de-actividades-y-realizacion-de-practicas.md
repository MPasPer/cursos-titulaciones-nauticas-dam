# Vista de casos de uso — Organización de actividades y realización de prácticas

**Versión:** 1.2 · **Fecha:** 2026-11-19 · **Estado:** En revisión.

**Descripción:** Representa la organización temporal de actividades, la asignación de recursos, la gestión de Desplazamientos y la realización de Practicas por el Gestor, junto con la consulta del calendario funcional por el Usuario autorizado. Distingue consulta, planificación y realización, sin restringir el calendario a estos contextos ni imponer un recorrido entre objetivos.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

**Contraste material:** cinco objetivos y cinco asociaciones comprobados en cursos(6).xmi. Gestor participa en los cuatro objetivos de gestión y Usuario en la consulta del calendario. La imagen corregida de 19 de noviembre resuelve el contraste de las líneas.

![Organización de actividades y realización de prácticas](<../imagenes/diagramas-casos-uso/Organización de actividades y realización de prácticas.jpg>)

**Descripción del diagrama:** Representa la organización temporal de actividades, la asignación de recursos, la gestión de Desplazamientos y la realización de Practicas por el Gestor, junto con la consulta del calendario funcional por el Usuario autorizado. Distingue consulta, planificación y realización, sin restringir el calendario a estos contextos ni imponer un recorrido entre objetivos.

## 2. Actores

| Actor | Descripción |
|---|---|
| Gestor | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |
| Usuario | Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-010 | Planificar y reprogramar una actividad | Permite al Gestor establecer, mantener o modificar la organización temporal prevista de una actividad, comprobando las condiciones necesarias para que la planificación resulte funcionalmente válida y conservando su evolución cuando se produzcan reprogramaciones, sin confundir la previsión con la realización efectiva ni sustituir los procesos especializados relacionados. |
| CU-011 | Asignar recursos a una actividad | Permite al Gestor identificar, validar, mantener, sustituir o finalizar la asignación funcional de los recursos necesarios para una actividad, comprobando adecuación, disponibilidad, compatibilidad y demás condiciones aplicables y conservando su evolución sin confundir asignación con planificación ni utilización efectiva. |
| CU-012 | Gestionar un Desplazamiento | Permite al Gestor preparar, validar, modificar, registrar, cancelar o finalizar un Desplazamiento funcionalmente relevante entre un origen y un destino, conservando Personas, recursos, Fechas y demás contexto necesario para diferenciar lo previsto de lo efectivamente realizado sin confundir Desplazamiento con planificación ni asignación de recursos. |
| CU-014 | Gestionar la realización de una Practica | Permite al Gestor gestionar una realización concreta de Practica dentro del contexto de un Acta, conservando las condiciones aplicables, los Instructores cuando correspondan, la ubicación, los recursos, las Fechas, las participaciones individuales de los AlumnoActa, los Resultados y los efectos funcionales de la realización, sin confundir planificación, realización efectiva, participación, satisfacción ni reconocimiento. |
| CU-085 | Consultar el calendario funcional | Permite al Usuario autorizado consultar una visión temporal de hechos y planificaciones pertinentes, con criterios y alcance interpretables, distinguiendo coincidencias, consulta sin coincidencias, límites e impedimentos sin modificar fuentes o deducir realización y disponibilidad de la mera presentación. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Planificar y reprogramar una actividad | El Gestor inicia y participa en el objetivo funcional de establecer, mantener o modificar la planificación temporal prevista de una actividad dentro de las condiciones aplicables. |
| Gestor — Asignar recursos a una actividad | Representa la participación funcional del Gestor que inicia y conduce el objetivo de asignar los recursos necesarios para una actividad dentro de su ámbito autorizado, sin que la asociación implique autorización universal ni convierta en actores a los elementos utilizados como Recurso. |
| Gestor — Gestionar un Desplazamiento | Representa la participación del Gestor en el objetivo funcional de preparar, validar, modificar, registrar, cancelar o finalizar un Desplazamiento dentro del contexto y autorización aplicables. |
| Gestor — Gestionar la realización de una Practica | El Gestor inicia y participa en el objetivo funcional de gestionar y conservar una realización concreta de Practica y sus participaciones dentro del contexto y autorización aplicables. |
| Usuario — Consultar el calendario funcional | El Usuario solicita la consulta, precisa su finalidad y criterios pertinentes y recibe información temporal, alcance y límites permitidos o el impedimento, sin cambiar la planificación. |

## 5. Interpretación y referencias

La consulta temporal conserva el alcance transversal de CU-085 §18 y su autorización específica. No modifica fuentes, no acredita disponibilidad o realización ni concede al Usuario las actuaciones del Gestor. La vista contiene cinco objetivos y cinco asociaciones; la imagen incorpora la consulta del calendario.

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).