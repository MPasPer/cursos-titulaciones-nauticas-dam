# Vista de casos de uso — Asignaciones de Permiso a Rol

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Representa objetivos del Administrador del Sistema para asignar, dar de baja, modificar condiciones o reactivar asignaciones concretas de Permiso a Rol bajo facultad específica, conservando sujetos, alcance e histórico sin modificar el significado del Permiso ni atribuir capacidades universales a los Usuarios.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Asignaciones de Permiso a Rol](<../imagenes/diagramas-casos-uso/Asignaciones de Permiso a Rol.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Administrador del Sistema | Actor funcional externo que actúa bajo el contexto administrativo correspondiente para iniciar y realizar actuaciones de administración del Sistema que requieran dicha responsabilidad, sin que su condición implique por sí misma autorización universal ni equivalencia con otros papeles funcionales que pueda desempeñar la misma persona. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-068 | Asignar un Permiso a un Rol | Permite al Administrador del Sistema, bajo autorización específica de concesión, asignar un Permiso existente a un Rol existente mediante PermisoRol con condiciones, ámbito y trazabilidad suficientes, sin duplicar asignaciones equivalentes ni confundir la asignación con autorización universal, habilitación funcional o validez de una operación. |
| CU-069 | Dar de baja una asignación de Permiso a un Rol | Permite al Administrador del Sistema dar de baja una asignación concreta de Permiso a un Rol bajo facultad específica de retirada, con propuesta confirmada y revalidada, alcance e histórico conservados, sin eliminar el Permiso o atribuir pérdida universal de capacidades a los Usuarios. |
| CU-072 | Modificar las condiciones de una asignación de Permiso a un Rol | Permite al Administrador del Sistema modificar condiciones permitidas de un PermisoRol concreto bajo facultad específica, conservando sus sujetos, identidad, garantías aplicables e histórico anterior y posterior, con propuesta confirmada y revalidada, sin ejecutar una nueva asignación, baja o reactivación de forma implícita. |
| CU-073 | Reactivar una asignación de Permiso a un Rol | Permite al Administrador del Sistema reactivar un PermisoRol concreto previamente dado de baja, bajo facultad específica y condiciones nuevamente válidas, con propuesta confirmada y revalidada e histórico de baja y reactivación conservado, sin crear otra relación, sustituir sujetos o asegurar acceso universal. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Administrador del Sistema — Asignar un Permiso a un Rol | El Administrador del Sistema solicita y precisa la asignación de un Permiso a un Rol, confirma o no confirma la propuesta y recibe su alcance conservado o sus límites bajo facultad específica de concesión. |
| Administrador del Sistema — Dar de baja una asignación de Permiso a un Rol | El Administrador del Sistema solicita y precisa la baja de una asignación de Permiso a un Rol, confirma o no confirma la propuesta y recibe el alcance conservado o sus límites bajo facultad específica de retirada. |
| Administrador del Sistema — Modificar las condiciones de una asignación de Permiso a un Rol | El Administrador del Sistema solicita y precisa las nuevas condiciones de un PermisoRol, confirma o no confirma la propuesta presentada y recibe el alcance conservado o sus límites bajo facultad específica de modificación. |
| Administrador del Sistema — Reactivar una asignación de Permiso a un Rol | El Administrador del Sistema solicita y precisa la reactivación de un PermisoRol, confirma o no confirma la propuesta presentada y recibe el alcance conservado o sus límites bajo facultad específica de reactivación. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
