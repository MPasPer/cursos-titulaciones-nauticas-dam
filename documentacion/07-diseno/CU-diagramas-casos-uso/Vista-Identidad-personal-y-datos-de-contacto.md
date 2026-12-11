# Vista de casos de uso — Identidad personal y datos de contacto

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Presenta los objetivos de registrar y modificar una Persona y registrar y modificar un dato de contacto, con Gestor y Usuario en sus actuaciones responsables, distinguiendo identidad personal, contacto y autorización sin atribuir relaciones de inclusión, extensión o generalización por su agrupación.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Identidad personal y datos de contacto](<../imagenes/diagramas-casos-uso/Identidad personal y datos de contacto.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Gestor | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |
| Usuario | Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-058 | Registrar un dato de contacto | Permite al Gestor autorizado conservar una Direccion, un Email o un Telefono con clasificación funcional para un único elemento asociado existente admitido, manteniendo datos anteriores e histórico sin duplicación contextual ni autorización automática de comunicación. |
| CU-075 | Registrar una Persona | Permite al Gestor registrar una Persona física bajo facultad específica, de forma independiente o desde la creación o mantenimiento de un contexto donde participará, conservando identidad personal e histórico y comunicando el resultado para continuar, sin duplicar identidades ni conceder funciones o acceso automáticamente. |
| CU-082 | Modificar un dato de contacto | Permite al Usuario autorizado modificar una Direccion, un Email o un Telefono existente, previa comprobación y confirmación de la propuesta, conservando identidad, mecanismo, elemento asociado y significado de usos anteriores, y comunicando el resultado y sus límites reales. |
| CU-087 | Modificar los datos de una Persona | Permite al Gestor autorizado corregir o actualizar datos comunes de una Persona existente, con propuesta confirmada y revalidada, conservando la correspondencia con la misma persona física, sus relaciones y el significado de los hechos históricos, y comunicando el resultado y sus límites reales. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Registrar una Persona | El Gestor solicita y precisa el alta de Persona, identifica su contexto y función prevista cuando corresponda, confirma o no confirma la propuesta y recibe la identidad conservada o los límites para continuar su trabajo bajo autorización específica. |
| Gestor — Modificar los datos de una Persona | El Gestor identifica la Persona y su contexto, precisa los datos comunes que propone corregir o actualizar y su fundamento, confirma o descarta la propuesta y recibe el resultado permitido o los impedimentos y límites conocidos. |
| Gestor — Registrar un dato de contacto | Gestor solicita y precisa un dato de contacto para un elemento asociado existente bajo autorización específica y recibe el dato y alcance conservados o sus límites, sin crear elemento asociado, reasignar contactos anteriores o autorizar el uso de un canal. |
| Usuario — Modificar un dato de contacto | El Usuario identifica el contacto y su elemento asociado, propone cambios permitidos, confirma o descarta la propuesta y recibe el resultado autorizado o los impedimentos y límites conocidos. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
