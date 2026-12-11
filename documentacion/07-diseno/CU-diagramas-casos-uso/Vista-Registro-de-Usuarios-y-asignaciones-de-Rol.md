# Vista de casos de uso — Registro de Usuarios y asignaciones de Rol

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Representa el registro de una identidad Usuario por el Gestor con asignación inicial efectiva del Rol por defecto configurado y la gestión de asignaciones de Rol por el Administrador del Sistema, conservando facultad específica, identidad, garantías e histórico sin imponer orden de ejecución o autorización universal.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Registro de Usuarios y asignaciones de Rol](<../imagenes/diagramas-casos-uso/Registro de Usuarios y asignaciones de Rol.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Administrador del Sistema | Actor funcional externo que actúa bajo el contexto administrativo correspondiente para iniciar y realizar actuaciones de administración del Sistema que requieran dicha responsabilidad, sin que su condición implique por sí misma autorización universal ni equivalencia con otros papeles funcionales que pueda desempeñar la misma persona. |
| Gestor | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-066 | Asignar un Rol a un Usuario | Permite al Administrador del Sistema, bajo autorización específica, asignar un Rol existente a un Usuario existente mediante UsuarioRol con ámbito, condiciones y trazabilidad suficientes, sin duplicar asignaciones equivalentes ni confundir la asignación con autorización universal, habilitación funcional o validez de una operación. |
| CU-067 | Dar de baja una asignación de Rol a un Usuario | Permite al Administrador del Sistema dar de baja una asignación concreta de Rol a un Usuario bajo autorización específica, garantizando la asignación efectiva del Rol por defecto indicado en Configuracion, con propuesta confirmada y revalidada y conservación del histórico, sin eliminar la relación ni atribuir pérdida universal de capacidades. |
| CU-070 | Modificar las condiciones de una asignación de Rol a un Usuario | Permite al Administrador del Sistema modificar condiciones permitidas de un UsuarioRol concreto bajo facultad específica, conservando sus sujetos, identidad, garantías aplicables e histórico anterior y posterior, con propuesta confirmada y revalidada, sin ejecutar una nueva asignación, baja o reactivación de forma implícita. |
| CU-071 | Reactivar una asignación de Rol a un Usuario | Permite al Administrador del Sistema reactivar un UsuarioRol concreto previamente dado de baja, bajo facultad específica y condiciones nuevamente válidas, con propuesta confirmada y revalidada e histórico de baja y reactivación conservado, sin crear otra relación, sustituir sujetos o asegurar acceso universal. |
| CU-074 | Registrar un Usuario | Permite al Gestor registrar una identidad Usuario bajo facultad específica, con Persona opcional y asignación efectiva inicial del Rol por defecto configurado, conservando el conjunto y su histórico antes de considerar completa el alta, sin asegurar autenticación o acceso universal. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Registrar un Usuario | El Gestor solicita y precisa el registro de Usuario, confirma o no confirma la propuesta con su asignación inicial por defecto y recibe el resultado conjunto conservado o sus límites bajo facultad específica. |
| Administrador del Sistema — Asignar un Rol a un Usuario | El Administrador del Sistema solicita y precisa una asignación de Rol a un Usuario, confirma o no confirma la propuesta y recibe el alcance conservado o sus límites bajo autorización específica, sin adquirir facultad universal para conceder Roles o ejecutar operaciones protegidas. |
| Administrador del Sistema — Dar de baja una asignación de Rol a un Usuario | El Administrador del Sistema solicita y precisa la baja de una asignación concreta, confirma o no confirma sus efectos y la garantía de la asignación por defecto necesaria y recibe el alcance conservado o sus límites bajo autorización específica. |
| Administrador del Sistema — Modificar las condiciones de una asignación de Rol a un Usuario | El Administrador del Sistema solicita y precisa las nuevas condiciones de un UsuarioRol, confirma o no confirma la propuesta presentada y recibe el alcance conservado o sus límites bajo facultad específica de modificación. |
| Administrador del Sistema — Reactivar una asignación de Rol a un Usuario | El Administrador del Sistema solicita y precisa la reactivación de un UsuarioRol, confirma o no confirma la propuesta presentada y recibe el alcance conservado o sus límites bajo facultad específica de reactivación. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
