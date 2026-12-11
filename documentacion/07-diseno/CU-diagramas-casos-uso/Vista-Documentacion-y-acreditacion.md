# Vista de casos de uso — Documentación y acreditación

**Descripción:** Agrupa el registro y la relación contextual de Documentos, la gestión de sus referencias de localización y la acreditación de requisitos mediante evidencia, manteniendo separados identidad documental, localización, uso contextual y conclusión de acreditación.

**Versión:** 0.2 · **Estado:** En revisión · **Fecha:** 2026-11-19.

## Índice

1. [Alcance y representación](#1-alcance-y-representación)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance y representación

Agrupa el registro y la relación contextual de Documentos, la gestión de sus referencias de localización y la acreditación de requisitos mediante evidencia, manteniendo separados identidad documental, localización, uso contextual y conclusión de acreditación.

Vista contrastada con cursos(6).xmi y su JPG el 19 de noviembre de 2026: cinco objetivos y cinco asociaciones con Gestor. Nombres, descripciones y extremos conformes; imagen legible.

![Documentación y acreditación](<../imagenes/diagramas-casos-uso/Documentación y acreditación.jpg>)

## 2. Actor

**Gestor.** Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-055 | Registrar un Documento | Permite al Gestor autorizado conservar un Documento con identidad, clasificación y referencias pertinentes independientes de la ubicación de su soporte, sin duplicarlo por contexto o localización ni concluir aceptación, acreditación o cumplimiento por su mera existencia. |
| CU-056 | Relacionar un Documento con un contexto funcional | Permite al Gestor autorizado conservar una relación admisible entre un Documento existente y un contexto funcional, manteniendo identidad y relaciones anteriores sin duplicación documental, edición implícita o conclusiones automáticas de aceptación, acreditación y cumplimiento. |
| CU-057 | Registrar un Enlace de localización | Permite al Gestor autorizado conservar un Enlace de localización clasificado por su función para un único elemento asociado existente, sin duplicación contextual, alteración de referencias anteriores o conclusiones automáticas sobre acceso, validez y uso probatorio del recurso. |
| CU-083 | Modificar un Enlace de localización | Permite al Gestor autorizado modificar la localización y clasificación funcional admisible de un Enlace existente, previa confirmación y revalidación, conservando identidad del Enlace, elemento asociado, recurso referido y significado de usos históricos, con comunicación del resultado y sus límites reales. |
| CU-013 | Gestionar la acreditación de un requisito mediante evidencia | Permite al Gestor determinar, obtener, comprobar y conservar la evidencia necesaria para acreditar un requisito o hecho dentro de un contexto funcional, manteniendo diferenciados requisito, evidencia, Documento, validez, vigencia, suficiencia, acreditación y la decisión del proceso asociado. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Registrar un Documento | Gestor solicita y precisa un registro documental autónomo bajo autorización específica y recibe el Documento y alcance conservados o sus límites, sin acreditar requisitos, emitir Documentos oficiales o modificar una identidad documental previa por defecto. |
| Gestor — Relacionar un Documento con un contexto funcional | Gestor solicita y precisa una relación documental autónoma bajo autorización específica sobre Documento, contexto y alcance real, y recibe la relación conservada o sus límites sin registrar otra identidad documental, modificar relaciones anteriores o concluir acreditación. |
| Gestor — Registrar un Enlace de localización | Gestor solicita y precisa un Enlace para un elemento asociado existente bajo autorización específica y recibe referencia, función y alcance conservados o sus límites, sin cambiar elementos asociados de Enlaces anteriores ni concluir accesibilidad, validez o acreditación. |
| Gestor — Modificar un Enlace de localización | El Gestor identifica el Enlace y su contexto, propone la actualización de localización del mismo recurso, confirma o descarta la propuesta y recibe el resultado permitido o los impedimentos y límites conocidos. |
| Gestor — Gestionar la acreditación de un requisito mediante evidencia | Representa la participación funcional del Gestor que inicia o conduce la acreditación de un requisito mediante evidencia dentro del contexto y autorización aplicables, sin que la asociación implique autorización universal ni transfiera al Gestor la responsabilidad propia del proceso asociado. |

## 5. Límites y trazabilidad

La evidencia puede ser documental o de otra naturaleza. Registrar un Documento o un Enlace no acredita un requisito ni garantiza acceso al recurso. Modificar un Enlace conserva su elemento asociado y el recurso referido; no modifica el contenido del documento externo. La acreditación mantiene la responsabilidad del proceso que utiliza su resultado. No hay ejecución obligatoria de los cinco objetivos ni relaciones include, extend o generalización confirmadas. Los actores secundarios de la acreditación son contextuales y no se añaden por la mera procedencia de una evidencia.

La asociación expresa participación bajo autorización específica; no otorga permiso universal. La habilitación funcional por Configuracion permanece separada de la autorización. La agrupación no modifica los estados de las fichas funcionales responsables.

Fuentes: CU-055, CU-056 y CU-057 §7; CU-083 y CU-013 §18. Los identificadores permiten trazar las especificaciones, sin incorporarse a los nombres UML. Esta ficha no equivale al traslado de sus especificaciones funcionales completas.

[Índice de vistas](README.md).