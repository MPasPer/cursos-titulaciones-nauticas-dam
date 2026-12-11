# Diagramas de clases

**Entrega provisional para revisión del tutor — no definitiva.**

## Índice

1. [Fichas incluidas](#1-fichas-incluidas)
2. [Modelo y alcance](#2-modelo-y-alcance)

## 1. Fichas incluidas

| Documento | Contenido |
|---|---|
| [DC-000 — Marco de diagramas de clases](DC-000-Marco-Diagramas-Clases.md) | Criterios comunes, multiplicidades, identidad y documentación. |
| [DC-001 — Personas y seguridad](DC-001-Personas-y-Seguridad.md) | Ocho clases; 73 atributos; veinte asociaciones y dos generalizaciones. |
| [DC-002 — Organización y configuración](DC-002-Organizacion-y-Configuracion.md) | Cinco clases; 63 atributos, parámetros tipados y configuración por Empresa. |
| [DC-003 — Núcleo académico](DC-003-Nucleo-Academico.md) | Acta y AlumnoActa; 31 atributos y siete asociaciones; contratos académicos. |
| [DC-004 — Requisitos, cumplimiento y reconocimiento](DC-004-Requisitos-Cumplimiento-y-Reconocimiento.md) | Cuatro clases; 62 atributos propios; cinco asociaciones y una generalización. |
| [DC-005 — Titulaciones y normativa](DC-005-Titulaciones-y-Normativa.md) | 2 clases; 27 atributos propios; 3 asociaciones. |
| [DC-006 — Definición de formación teórica](DC-006-Definicion-de-Formacion-Teorica.md) | 2 clases; 24 atributos propios; 7 asociaciones. |
| [DC-007 — Realización y participación en formación teórica](DC-007-Realizacion-y-Participacion-en-Formacion-Teorica.md) | 3 clases; 55 atributos propios; 10 asociaciones. |
| [DC-008 — Definición y exigencia de prácticas](DC-008-Definicion-y-Exigencia-de-Practicas.md) | 4 clases; 54 atributos propios; 11 asociaciones. |
| [DC-009 — Realización y participación de prácticas](DC-009-Realizacion-y-Participacion-de-Practicas.md) | 3 clases; 64 atributos propios; 13 asociaciones. |
| [DC-010 — Plantillas y materialización de Actas](DC-010-Plantillas-y-Materializacion-de-Actas.md) | 3 clases; 59 atributos propios; 8 asociaciones. |
| [DC-011 — Participaciones y recursos contextuales del Acta](DC-011-Participaciones-y-Recursos-Contextuales-del-Acta.md) | 5 clases; 94 atributos propios; 23 asociaciones. |
| [DC-012 — Convocatorias y participación en Examen](DC-012-Convocatorias-y-Participacion-en-Examen.md) | 3 clases; 66 atributos propios; 10 asociaciones. |
| [DC-013 — Estructura del Examen por Título](DC-013-Estructura-del-Examen-por-Titulo.md) | 2 clases; 46 atributos propios; 7 asociaciones. |
| [DC-014 — Resultados parciales y procedencia de Examen](DC-014-Resultados-Parciales-y-Procedencia-de-Examen.md) | 2 clases; 45 atributos propios; 8 asociaciones. |
| [DC-015 — Revisión y trazabilidad de Resultados de Examen](DC-015-Revision-y-Trazabilidad-de-Resultados-de-Examen.md) | 1 clases; 25 atributos propios; 4 asociaciones. |

| [DC-016 — Tipo y clasificación jerárquica](DC-016-Tipo-Clasificacion-Jerarquica.md) | Una clase; 9 atributos; 1 asociaciones presentes en XMI. |
| [DC-017 — Realización combinada de prácticas](DC-017-Realizacion-Combinada-de-Practicas.md) | Una clase; 19 atributos; 1 asociaciones presentes en XMI. |
| [DC-018 — Fecha y clasificación temporal](DC-018-Fecha-y-Clasificacion-Temporal.md) | Una clase; 19 atributos; 2 asociaciones comprobadas en cursos(1).xmi. |
| [DC-019 — EventoCalendario y planificación temporal](DC-019-EventoCalendario-y-Planificacion-Temporal.md) | Una clase; 29 atributos; 3 asociaciones presentes en XMI. |
| [DC-020 — LugarExamen efectivo de la participación](DC-020-LugarExamen-Efectivo-de-la-Participacion.md) | Una clase; 25 atributos; 3 asociaciones presentes en XMI. |
| [DC-021 — Base física e histórica del Buque](DC-021-Base-Fisica-e-Historica-del-Buque.md) | Una clase; 21 atributos; 2 asociaciones presentes en XMI. |

| [DC-022 — Localización contextual de la realización de prácticas](DC-022-Localizacion-Contextual-de-la-Realizacion-de-Practicas.md) | 2 clases; 49 atributos propios; 13 asociaciones del alcance. |
| [DC-023 — Compatibilidad logística de Buque, Remolque y Vehiculo](DC-023-Compatibilidad-Logistica-de-Buque-Remolque-y-Vehiculo.md) | 2 clases; 67 atributos propios; 4 asociaciones del alcance. |
| [DC-024 — Desplazamiento, participación contextual y recursos logísticos](DC-024-Desplazamiento-Participacion-Contextual-y-Recursos-Logisticos.md) | 2 clases; 44 atributos propios; 12 asociaciones del alcance. |
| [DC-025 — Contacto transversal y clasificación funcional](DC-025-Contacto-transversal-y-clasificacion-funcional.md) | 3 clases; 38 atributos propios; 4 asociaciones del alcance. |

| [DC-026 — Comunicaciones, notificaciones y preferencias](DC-026-Comunicaciones-Notificaciones-y-Preferencias.md) | 5 clases; 110 atributos propios; 15 asociaciones. |
| [DC-027 — Economía, pagos y trazabilidad contable](DC-027-Economia-Pagos-y-Trazabilidad-Contable.md) | 7 clases; 170 atributos propios; 24 asociaciones. |
| [DC-028 — Gestión documental y acreditación mediante evidencia](DC-028-Gestion-Documental-y-Acreditacion-Mediante-Evidencia.md) | 4 clases; 70 atributos propios; 5 asociaciones. |
| [DC-029 — Auditoria y trazabilidad de actuaciones](DC-029-Auditoria-y-Trazabilidad-de-Actuaciones.md) | 1 clases; 18 atributos propios; 4 asociaciones. |
| [DC-030 — Traslado entre participaciones AlumnoActa](DC-030-Traslado-entre-Participaciones-AlumnoActa.md) | 1 clases; 27 atributos propios; 2 asociaciones. |
| [DC-031 — Metadatos y selección contextual de Tipo](DC-031-Metadatos-y-Seleccion-Contextual-de-Tipo.md) | 6 clases; 58 atributos propios; 13 asociaciones. |
| [DC-032 — Personas de contacto y funciones contextuales](DC-032-Personas-de-Contacto-y-Funciones-Contextuales.md) | 1 clases; 13 atributos propios; 2 asociaciones. |

## 2. Modelo y alcance

Las fichas contienen las definiciones vigentes, con las descripciones de atributos y relaciones en su lugar. Los procedimientos de construcción y registros de revisiones permanecen en federacion-vela. Sus versiones consolidadas mantienen la serie 1; el carácter provisional corresponde al conjunto entregado al tutor.

Los [JPG de clases](<../imagenes/diagramas-clase/README.md>) y el modelo editable conservan sus ubicaciones. DC-000 es el marco documental; «DC-000 General Completo.jpg» es una vista general distinta, en elaboración y sin las relaciones con Tipo ni las comunicaciones.

Los nombres y roles se contrastaron con cursos.xmi y su continuidad con cursos(1).xmi el 19 de noviembre de 2026. La asociación tipoFecha de DC-018 está comprobada en cursos(1).xmi y pertenece a Tiempo conforme a la decisión vigente. Las imágenes conservan su propia revisión; la comprobación del XMI no acredita su actualización visual. Las referencias a otros DC identifican dependencias que no se consideran incorporadas por citarlas.

La consolidación del diseño no acredita tablas creadas, código funcional, controles de integridad ejecutados ni pruebas de aceptación superadas.

- [Diseño](../README.md).
- [Índice documental](../../README.md).

Las fichas DC-000–DC-032 están incorporadas. Este inventario completo de fichas no equivale a una validación integral del modelo físico o de la aplicación.
