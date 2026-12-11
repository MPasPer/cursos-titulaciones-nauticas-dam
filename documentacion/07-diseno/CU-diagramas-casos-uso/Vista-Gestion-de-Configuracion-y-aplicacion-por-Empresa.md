# Vista de casos de uso — Gestión de Configuracion y aplicación por Empresa

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Representa objetivos del Administrador del Sistema para registrar una Configuracion específica, modificar valores generales o específicos, particularizar opciones de Tipo y cambiar la Configuracion asignada a una Empresa, conservando origen, alcance compartido, garantías e histórico sin confundir esas actuaciones o imponer una secuencia obligatoria.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Gestión de Configuracion y aplicación por Empresa](<../imagenes/diagramas-casos-uso/Gestión de Configuracion y aplicación por Empresa.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Administrador del Sistema | Actor funcional externo que actúa bajo el contexto administrativo correspondiente para iniciar y realizar actuaciones de administración del Sistema que requieran dicha responsabilidad, sin que su condición implique por sí misma autorización universal ni equivalencia con otros papeles funcionales que pueda desempeñar la misma persona. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-023 | Cambiar la Configuracion asignada a una Empresa | Permite cambiar la Configuracion asignada a una Empresa existente mediante autorización y comprobación de valores efectivos, límites funcionales e histórico, manteniendo una única asignación y comunicando si se modifica, ya coincide o no puede realizarse. |
| CU-052 | Particularizar opciones de Tipo en una Configuracion específica | Permite al Administrador del Sistema autorizado particularizar la selección de Tipo de un uso en una Configuracion específica existente, incluyendo anclaje, modo, reglas y excepciones contextuales, disponibilidad, restricción, prioridad y opciones propuestas, comprobando política, origen y alcance empresarial compartido, sin alterar nodos comunes ni reinterpretar hechos históricos. |
| CU-076 | Modificar valores de la Configuracion general | Permite al Administrador del Sistema autorizado conservar una propuesta coherente de valores funcionales permitidos en la Configuracion general existente, valorando efectos sobre Empresas que la utilizan directamente y perfiles específicos que heredan valores, con confirmación, revalidación y conservación histórica, sin cambiar asignaciones ni crear hechos o permisos por defecto. |
| CU-077 | Modificar valores de una Configuracion específica | Permite al Administrador del Sistema autorizado conservar una propuesta coherente de valores funcionales permitidos de una Configuracion específica existente, diferenciando contenido propio, valores heredados de general y alcance empresarial compartido, con confirmación, revalidación e histórico, sin mantener la selección de opciones de Tipo, modificar general o cambiar asignaciones. |
| CU-078 | Registrar una Configuracion específica | Permite al Administrador del Sistema autorizado registrar la identidad y el contenido inicial permitido de una Configuracion específica, comprobando correspondencia con perfiles existentes, origen propio y general, reglas y garantías, con confirmación, revalidación e histórico, sin asignarla automáticamente a Empresas ni modificar otros perfiles o particularizar opciones de Tipo. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Administrador del Sistema — Registrar una Configuracion específica | Administrador del Sistema solicita y precisa el registro de una Configuracion específica bajo autorización para su identidad, contenido inicial y alcance, confirma o no confirma la propuesta y recibe nuevo perfil, correspondencia existente, límites o impedimento sin cambiar asignaciones. |
| Administrador del Sistema — Modificar valores de la Configuracion general | Administrador del Sistema solicita y precisa una propuesta conjunta de valores generales, confirma o no confirma su contenido y alcance directo y por fallback bajo autorización específica y recibe el resultado conservado, sus límites o el impedimento. |
| Administrador del Sistema — Modificar valores de una Configuracion específica | Administrador del Sistema solicita y precisa valores particulares permitidos, confirma o no confirma la propuesta y su alcance compartido bajo autorización específica y recibe contenido conservado, equivalencia, límites o impedimento, sin intervenir aquí en la particularización de opciones de Tipo. |
| Administrador del Sistema — Particularizar opciones de Tipo en una Configuracion específica | Administrador del Sistema solicita y precisa la particularización de la selección de Tipo para un uso y perfil específicos, incluyendo anclaje, modo y condiciones contextuales permitidos; confirma o no confirma la propuesta y su alcance empresarial bajo autorización específica y recibe el resultado conservado o sus límites. |
| Administrador del Sistema — Cambiar la Configuracion asignada a una Empresa | El Administrador del Sistema inicia y precisa el cambio de Configuracion asignada a una Empresa bajo contexto y autorización efectiva específicos, sin que su condición conceda permisos universales. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
