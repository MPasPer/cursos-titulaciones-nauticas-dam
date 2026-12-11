# Vista de casos de uso — Auditabilidad y consulta de Auditoria

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Representa objetivos del Administrador del Sistema para solicitar, refrendar y hacer efectiva o cancelar una desactivación de auditabilidad, activar un ámbito permitido y consultar registros de Auditoria dentro de autorización específica, conservando protección, antecedentes e inmutabilidad sin imponer secuencia obligatoria ni equiparar solicitud, refrendo y cambio efectivo.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Auditabilidad y consulta de Auditoria](<../imagenes/diagramas-casos-uso/Auditabilidad y consulta de Auditoria.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Administrador del Sistema | Actor funcional externo que actúa bajo el contexto administrativo correspondiente para iniciar y realizar actuaciones de administración del Sistema que requieran dicha responsabilidad, sin que su condición implique por sí misma autorización universal ni equivalencia con otros papeles funcionales que pueda desempeñar la misma persona. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-031 | Solicitar la desactivación de la auditabilidad | Permite al Administrador del Sistema autorizado registrar una solicitud de desactivación de la auditabilidad de un elemento o ámbito configurable, conservando sus fundamentos y trazabilidad y manteniendo la auditabilidad efectiva hasta un refrendo posterior válido y su aplicación conforme a las reglas responsables, sin alterar las Auditorias anteriores. |
| CU-032 | Refrendar y hacer efectiva una desactivación de auditabilidad | Permite al Administrador del Sistema autorizado refrendar una solicitud previa de desactivación de auditabilidad después del periodo de seguridad aplicable y hacer efectivo el cambio cuando las condiciones responsables lo permitan, conservando la trazabilidad del refrendo y del resultado y preservando las Auditorias anteriores. |
| CU-033 | Activar la auditabilidad de un ámbito configurable | Permite al Administrador del Sistema autorizado activar la auditabilidad de un elemento o ámbito configurable dentro de los límites responsables, conservando el resultado y su trazabilidad protegida y preservando las Auditorias anteriores, sin duplicar una activación ya efectiva ni cancelar automáticamente solicitudes de desactivación. |
| CU-034 | Cancelar una solicitud pendiente de desactivación de auditabilidad | Permite al Administrador del Sistema autorizado cancelar una solicitud pendiente de desactivación de auditabilidad cuando las reglas responsables lo permitan, conservando la cancelación y sus antecedentes, manteniendo la auditabilidad exigible y preservando las Auditorias anteriores sin revertir una desactivación ya aplicada. |
| CU-081 | Consultar registros de Auditoria | Permite exclusivamente al Administrador del Sistema con autorización efectiva consultar registros de Auditoria y su detalle permitido dentro de un ámbito y criterios interpretables, distinguiendo coincidencias, consulta sin coincidencias, impedimentos y límites, sin modificar registros, cambiar auditabilidad o acreditar por sí mismo hechos del dominio. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Administrador del Sistema — Solicitar la desactivación de la auditabilidad | Administrador del Sistema solicita y fundamenta una desactivación diferida de auditabilidad bajo autorización efectiva específica, sin que registrar la solicitud constituya refrendo ni cambio efectivo o permita eliminar u ocultar Auditorias anteriores. |
| Administrador del Sistema — Refrendar y hacer efectiva una desactivación de auditabilidad | Administrador del Sistema solicita el refrendo y la aplicación de una desactivación previamente solicitada, bajo autorización específica y condiciones temporales y funcionales responsables, sin que el refrendo constituya por sí solo un cambio efectivo. |
| Administrador del Sistema — Cancelar una solicitud pendiente de desactivación de auditabilidad | Administrador del Sistema solicita y precisa la cancelación de una solicitud pendiente de desactivación bajo contexto administrativo y autorización efectiva específicos, sin que cancelar implique borrar antecedentes, reducir auditabilidad o revertir un cambio ya aplicado. |
| Administrador del Sistema — Activar la auditabilidad de un ámbito configurable | Administrador del Sistema solicita y precisa una activación de auditabilidad bajo contexto administrativo y autorización efectiva específicos, sin que su papel habilite cualquier cambio o la cancelación automática de una solicitud previa de desactivación. |
| Administrador del Sistema — Consultar registros de Auditoria | El Administrador del Sistema solicita la consulta, precisa su finalidad y criterios dentro del ámbito permitido y recibe información autorizada y su alcance o los impedimentos y límites conocidos. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
