# Vista de casos de uso — Obligaciones, pagos y aplicaciones

**Descripción:** Agrupa los objetivos de registro de obligaciones económicas y Pagos y de aplicación de Pagos a obligaciones, conservando la identidad y finalidad de cada hecho sin equiparar registro, aplicación y satisfacción económica.

**Versión:** 1.0 · **Estado:** Consolidado · **Fecha:** 2026-11-19.

## Índice

1. [Alcance](#1-alcance)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance

Agrupa los objetivos de registro de obligaciones económicas y Pagos y de aplicación de Pagos a obligaciones, conservando la identidad y finalidad de cada hecho sin equiparar registro, aplicación y satisfacción económica.

Vista contrastada con el modelo y su exportación gráfica el 19 de noviembre de 2026.

![Obligaciones, pagos y aplicaciones](<../imagenes/diagramas-casos-uso/Obligaciones, pagos y aplicaciones.jpg>)

## 2. Actor

**Gestor.** Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-026 | Registrar una ObligacionEconomica | Permite registrar una obligación económica bajo contexto y autorización específicos, conservando su origen, participantes, condiciones y Fechas y el tratamiento contable interno exigible, sin confundir el registro con Pago, satisfacción de la obligación o cambio académico. |
| CU-025 | Registrar un Pago | Permite conservar un Pago bajo contexto y autorización específicos, comprobando el hecho informado, los datos y la acreditación exigibles y el efecto sobre el circuito económico interno, sin confundir registro con satisfacción de obligaciones, validación completa o cambio académico. |
| CU-024 | Aplicar un Pago a una ObligacionEconomica | Permite aplicar total o parcialmente un Pago ya registrado a una ObligacionEconomica existente, comprobando autorización, contexto, validez e importes cuando correspondan y conservando PagoObligacion e histórico sin deducir satisfacción completa, movimiento contable o cambio académico por la mera aplicación. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Registrar una ObligacionEconomica | Gestor solicita y precisa el registro de una obligación económica bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni que el registro equivalga a Pago o satisfacción. |
| Gestor — Registrar un Pago | Gestor solicita y precisa el registro de un Pago bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni que el registro equivalga a validación completa, aplicación o satisfacción de obligaciones. |
| Gestor — Aplicar un Pago a una ObligacionEconomica | Gestor solicita y precisa una aplicación de Pago a una ObligacionEconomica bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni satisfacción económica automática. |

## 5. Límites y trazabilidad

Una frontera Sistema contiene los objetivos; el actor Gestor permanece fuera. Las asociaciones expresan participación, sin nombre visible, sin orden de ejecución y sin autorización universal. No se definen relaciones include, extend ni generalización entre estos objetivos. Los objetos del dominio no constituyen actores por aparecer en sus nombres.

La habilitación de funciones y exigibilidad contextual se resuelven mediante Configuracion, separadas de los permisos. No se exige información de funciones deshabilitadas ni se deriva permiso de su habilitación. La agrupación no modifica las especificaciones funcionales ni sus estados.

La precisión, el redondeo y los parámetros económicos aplicables se resuelven en Configuracion. La habilitación por Empresa no equivale a autorización del Gestor. Una tasa oficial no se presume ingreso propio; una situación de cobro no determina rentabilidad. El histórico funcional no se sustituye por Auditoria. El gasto de combustible puede registrarse cuando el Gestor lo indique, sin control de consumo.

Fuentes funcionales: CU-026 §7, CU-025 §7, CU-024 §7. Los códigos identifican sus documentos responsables; no se incluyen en los nombres o descripciones UML.

[Índice de vistas](README.md).