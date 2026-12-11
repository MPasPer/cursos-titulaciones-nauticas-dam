# Vista de casos de uso — Disponibilidad, compatibilidad y validación de recursos

**Descripción:** Agrupa los objetivos de determinación de disponibilidad, comprobación de compatibilidad y validación contextual de lugares y buques, conservando su fundamento y límites sin convertir las conclusiones en asignaciones, reservas o utilizaciones efectivas.

**Versión:** 1.0 · **Estado:** Consolidado · **Fecha:** 2026-11-19.

## Índice

1. [Alcance](#1-alcance)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance

Agrupa los objetivos de determinación de disponibilidad, comprobación de compatibilidad y validación contextual de lugares y buques, conservando su fundamento y límites sin convertir las conclusiones en asignaciones, reservas o utilizaciones efectivas.

Vista contrastada con el modelo y su exportación gráfica el 19 de noviembre de 2026.

![Disponibilidad, compatibilidad y validación de recursos](<../imagenes/diagramas-casos-uso/Disponibilidad, compatibilidad y validación de recursos.jpg>)

## 2. Actor

**Gestor.** Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-091 | Determinar la disponibilidad de un Recurso | Permite al Gestor autorizado determinar la disponibilidad de un recurso identificado para una Fecha o intervalo y contexto interpretables, valorando aspectos aplicables y sus hechos antes de sintetizar disponibilidad, indisponibilidad o límites con fundamento, sin asignar, reservar o modificar el recurso. |
| CU-092 | Comprobar la compatibilidad de Buque, Remolque y Vehiculo | Permite al Gestor autorizado comprobar la compatibilidad de una combinación identificada de Buque, Remolque y Vehiculo para un propósito y alcance interpretables, contrastando separadamente ambas parejas y las condiciones del conjunto que procedan y comunicando conclusión, fundamento y límites sin asignar, reservar o realizar el transporte. |
| CU-095 | Validar un lugar para una actividad | Permite al Gestor autorizado comprobar la validez funcional de un LugarPractica o LugarExamen identificado para una actividad, uso y referencia temporal concretos, valorando condiciones aplicables y hechos utilizables con fundamento y límites, sin registrar el lugar, designarlo oficialmente, asignarlo o acreditar su utilización efectiva. |
| CU-096 | Validar un Buque antes de su utilización como Recurso | Permite al Gestor autorizado validar un Buque identificado antes de utilizarlo como Recurso en una actividad concreta, comprobando condición funcional de activo, disponibilidad para el compromiso y condiciones exigibles del uso con fundamento y límites, sin activar, asignar o registrar utilización efectiva del Buque. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Determinar la disponibilidad de un Recurso | El Gestor solicita determinar la disponibilidad de un recurso, precisa identidad, finalidad y alcance temporal y recibe únicamente la conclusión, causas y límites autorizados, sin confirmar una asignación o reserva. |
| Gestor — Comprobar la compatibilidad de Buque, Remolque y Vehiculo | El Gestor solicita la comprobación de compatibilidad, precisa los elementos, propósito y alcance y recibe la conclusión, fundamento y límites autorizados, sin confirmar por ello una asignación o utilización efectiva. |
| Gestor — Validar un lugar para una actividad | El Gestor solicita validar un lugar para una actividad, precisa identidad funcional, uso, contexto y alcance temporal y recibe la conclusión, fundamento y límites permitidos, sin modificar el lugar ni solicitar por ello su asignación o designación oficial. |
| Gestor — Validar un Buque antes de su utilización como Recurso | El Gestor solicita validar un Buque para su utilización como Recurso, precisa actividad, función, contexto y alcance temporal y recibe la conclusión conjunta y sus límites permitidos, sin solicitar por ello activación, asignación o utilización efectiva. |

## 5. Límites y trazabilidad

Una frontera Sistema contiene los objetivos; el actor Gestor permanece fuera. Las asociaciones expresan participación, sin nombre visible, sin orden de ejecución y sin autorización universal. No se definen relaciones include, extend ni generalización entre estos objetivos. Los objetos del dominio no constituyen actores por aparecer en sus nombres.

La habilitación de funciones y exigibilidad contextual se resuelven mediante Configuracion, separadas de los permisos. No se exige información de funciones deshabilitadas ni se deriva permiso de su habilitación. La agrupación no modifica las especificaciones funcionales ni sus estados.

Disponibilidad, compatibilidad y validez del uso son comprobaciones distintas. Compartir condiciones o utilizar sus conclusiones en otro contexto no crea por sí solo una relación include/extend.

Fuentes funcionales: CU-091 §18, CU-092 §18, CU-095 §18, CU-096 §18. Los códigos identifican sus documentos responsables; no se incluyen en los nombres o descripciones UML.

[Índice de vistas](README.md).