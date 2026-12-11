# Vista de casos de uso — Registro de recursos y lugares

**Descripción:** Agrupa los objetivos de registro de identidades funcionales reutilizables de buques, vehículos, remolques y lugares de examen o práctica, diferenciando su existencia de su disponibilidad, adecuación, asignación o utilización efectiva.

**Versión:** 1.0 · **Estado:** Consolidado · **Fecha:** 2026-11-19.

## Índice

1. [Alcance](#1-alcance)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance

Agrupa los objetivos de registro de identidades funcionales reutilizables de buques, vehículos, remolques y lugares de examen o práctica, diferenciando su existencia de su disponibilidad, adecuación, asignación o utilización efectiva.

Vista contrastada con el modelo y su exportación gráfica el 19 de noviembre de 2026.

![Registro de recursos y lugares](<../imagenes/diagramas-casos-uso/Registro de recursos y lugares.jpg>)

## 2. Actor

**Gestor.** Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-088 | Registrar un Buque | Permite al Gestor autorizado registrar la identidad funcional reutilizable de un Buque o reconocer uno existente inequívoco admisible sin duplicarlo, conservando información y fundamento exigibles y comunicando el resultado real, sin acreditar disponibilidad o aptitud ni crear relaciones o usos automáticamente. |
| CU-089 | Registrar un Vehiculo | Permite al Gestor autorizado registrar la identidad funcional reutilizable de un Vehiculo o reconocer uno existente inequívoco admisible sin duplicarlo, conservando información y fundamento exigibles y comunicando el resultado real, sin acreditar disponibilidad o compatibilidad ni crear conductor, relaciones o traslados automáticamente. |
| CU-090 | Registrar un Remolque | Permite al Gestor autorizado registrar la identidad funcional reutilizable de un Remolque o reconocer uno existente inequívoco admisible sin duplicarlo, conservando información y fundamento exigibles y comunicando el resultado real, sin acreditar disponibilidad, capacidad o compatibilidad ni crear conductor, relaciones o traslados automáticamente. |
| CU-064 | Registrar un LugarExamen | Permite al Gestor autorizado registrar una identidad funcional reutilizable de lugar de examen, con información y alcance suficientes, sin duplicar lugares existentes, confundirla con Centro o lugar de práctica ni acreditar aptitud universal o asignación a una convocatoria o alumno. |
| CU-065 | Registrar un LugarPractica | Permite al Gestor autorizado registrar una identidad funcional reutilizable de lugar de práctica con información y alcance suficientes, sin duplicar lugares existentes, crear localizaciones específicas innecesarias cuando basta el Centro ni acreditar aptitud universal, asignación o utilización efectiva. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Registrar un Buque | El Gestor solicita registrar un Buque, precisa información, características y alcance pertinentes, confirma o descarta la propuesta de identidad nueva y recibe la identidad conservada o reconocida, los impedimentos o los límites conocidos. |
| Gestor — Registrar un Vehiculo | El Gestor solicita registrar un Vehiculo, precisa información, características y alcance pertinentes, confirma o descarta la propuesta de identidad nueva y recibe la identidad conservada o reconocida, los impedimentos o los límites conocidos. |
| Gestor — Registrar un Remolque | El Gestor solicita registrar un Remolque, precisa información, características y alcance pertinentes, confirma o descarta la propuesta de identidad nueva y recibe la identidad conservada o reconocida, los impedimentos o los límites conocidos. |
| Gestor — Registrar un LugarExamen | Gestor solicita y precisa el registro de un lugar de examen bajo autorización específica y recibe la identidad y alcance conservados o sus límites, sin adquirir autorización general de uso ni asignar el lugar a una convocatoria o alumno. |
| Gestor — Registrar un LugarPractica | Gestor solicita y precisa el registro de un lugar de práctica bajo autorización específica y recibe la identidad y alcance conservados o sus límites, sin asignarlo a una actividad ni acreditar su adecuación o utilización efectiva. |

## 5. Límites y trazabilidad

Una frontera Sistema contiene los objetivos; el actor Gestor permanece fuera. Las asociaciones expresan participación, sin nombre visible, sin orden de ejecución y sin autorización universal. No se definen relaciones include, extend ni generalización entre estos objetivos. Los objetos del dominio no constituyen actores por aparecer en sus nombres.

La habilitación de funciones y exigibilidad contextual se resuelven mediante Configuracion, separadas de los permisos. No se exige información de funciones deshabilitadas ni se deriva permiso de su habilitación. La agrupación no modifica las especificaciones funcionales ni sus estados.

El alta de recursos no demuestra aptitud o disponibilidad. El registro de lugares no obliga a crear una ubicación específica cuando el Centro resulta suficiente. No se introduce control de consumo de combustible.

Fuentes funcionales: CU-088 §18, CU-089 §18, CU-090 §18, CU-064 §7, CU-065 §7. Los códigos identifican sus documentos responsables; no se incluyen en los nombres o descripciones UML.

[Índice de vistas](README.md).