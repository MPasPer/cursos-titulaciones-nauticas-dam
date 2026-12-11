# Vista de casos de uso — Catálogo de Tipo

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Representa objetivos del Administrador del Sistema para provisionar inicialmente el catálogo base de Tipo, actualizarlo posteriormente y realizar actuaciones permitidas sobre nodos concretos, bajo autorización específica y preservando identidad, extensiones válidas e interpretación histórica, sin imponer orden de ejecución o un despliegue técnico.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Catálogo de Tipo](<../imagenes/diagramas-casos-uso/Catálogo de Tipo.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Administrador del Sistema | Actor funcional externo que actúa bajo el contexto administrativo correspondiente para iniciar y realizar actuaciones de administración del Sistema que requieran dicha responsabilidad, sin que su condición implique por sí misma autorización universal ni equivalencia con otros papeles funcionales que pueda desempeñar la misma persona. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-022 | Administrar un nodo de Tipo | Permite al Administrador del Sistema realizar una actuación administrativa sobre un nodo de Tipo únicamente cuando la autorización, la política de la rama, el origen, la protección y el impacto sobre elementos asociados y referencias históricas lo permiten, conservando el significado y el fundamento de la actuación. Incluye ampliar las opciones de una clasificación existente mediante catálogo para su uso en selecciones futuras, sin cambios de código para añadir cada opción legítima y respetando las reglas de cada elemento asociado. |
| CU-053 | Actualizar el catálogo base de Tipo | Permite al Administrador del Sistema autorizado conservar una actualización posterior del catálogo base de Tipo desde una definición reproducible, evitando duplicación de nodos estándar y preservando identidad, extensiones válidas y referencias históricas dentro del alcance comprobado. |
| CU-054 | Provisionar el catálogo base de Tipo en una instalación | Permite al Administrador del Sistema autorizado dotar a una instalación del catálogo base inicial de Tipo desde una definición reproducible, comprobando necesidad inicial, identidad y compatibilidad con contenido existente, sin duplicar estándares, destruir extensiones válidas o reinterpretar referencias históricas. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Administrador del Sistema — Provisionar el catálogo base de Tipo en una instalación | Administrador del Sistema solicita y precisa la provisión inicial del catálogo base de Tipo, confirma o no confirma la propuesta concreta bajo autorización específica y recibe el resultado conservado o sus límites, sin convertir la actuación en actualización posterior o despliegue técnico. |
| Administrador del Sistema — Actualizar el catálogo base de Tipo | Administrador del Sistema solicita y precisa el alcance de una actualización del catálogo base de Tipo, confirma o no confirma la propuesta concreta bajo autorización específica y recibe el resultado conservado o sus límites, sin autorización universal ni sustitución de referencias históricas. |
| Administrador del Sistema — Administrar un nodo de Tipo | El Administrador del Sistema solicita y precisa una actuación sobre un nodo de Tipo y recibe su resultado bajo autorización efectiva específica, sin que su condición administrativa permita modificar cualquier rama o referencia. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
