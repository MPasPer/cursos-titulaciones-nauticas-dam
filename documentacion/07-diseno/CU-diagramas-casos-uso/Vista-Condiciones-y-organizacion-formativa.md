# Vista de casos de uso — Condiciones y organización formativa

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Representa objetivos del Gestor para definir o revisar condiciones de obtención de un Titulo, ProgramaTeorico y previsiones docentes reutilizables de Plantilla de Acta, conservando fuentes oficiales, aplicación e histórico, sin acreditar impartición o cumplimiento individual.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Condiciones y organización formativa](<../imagenes/diagramas-casos-uso/Condiciones y organización formativa.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Gestor | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-019 | Definir y mantener las condiciones de obtención de un Titulo | Permite al Gestor autorizado definir o revisar las condiciones generales de obtención de un Titulo, justificando los requisitos aplicables, su vigencia y ámbito y conservando su evolución sin modificar automáticamente condiciones históricas de Actas ni hechos académicos anteriores. |
| CU-079 | Definir y mantener un ProgramaTeorico | Permite al Gestor autorizado definir o revisar un ProgramaTeorico de un Titulo y organizar sus ContenidoTeorico, distinguiendo contenido oficial y preparación adicional de la Empresa, comprobando coherencia y aplicación y conservando la interpretación histórica sin actualizar automáticamente actividades existentes ni acreditar impartición o cumplimiento individual. |
| CU-080 | Definir y mantener previsiones docentes en una Plantilla de Acta | Permite al Gestor autorizado definir o revisar previsiones docentes reutilizables mediante PlantillaActividadTeorica dentro de una Plantilla de Acta, comprobando pertenencia, coherencia y condiciones aplicables, con confirmación y conservación, sin crear actividades concretas, reservar recursos, acreditar realización o modificar automáticamente Actas existentes. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Definir y mantener las condiciones de obtención de un Titulo | El Gestor aporta las fuentes y las condiciones generales propuestas y confirma el conjunto comprobado dentro de su ámbito de autorización efectiva. |
| Gestor — Definir y mantener un ProgramaTeorico | El Gestor solicita la definición o revisión del programa, aporta finalidad, procedencia, aplicación y contenidos, confirma o no confirma la propuesta comprobada y recibe el resultado dentro de su autorización efectiva. |
| Gestor — Definir y mantener previsiones docentes en una Plantilla de Acta | El Gestor solicita y precisa las previsiones docentes de una Plantilla de Acta, confirma o no confirma la propuesta comprobada y recibe su alcance conservado o los límites e impedimentos dentro de su autorización efectiva. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
