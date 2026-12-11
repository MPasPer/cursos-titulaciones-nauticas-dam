# Vista de casos de uso — Funciones docentes e historial académico

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Presenta los objetivos de registrar funciones general e individual de Instructor, validar su capacitación para una actividad, consultar el historial académico de un Alumno y determinar la situación académica de un AlumnoActa, con Gestor como participante externo y sin confundir función, capacitación, consulta y determinación ni establecer dependencias entre casos por su proximidad gráfica.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Funciones docentes e historial académico](<../imagenes/diagramas-casos-uso/Funciones docentes e historial académico.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Gestor | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-020 | Determinar la situación académica de un AlumnoActa | Permite al Gestor autorizado determinar la situación académica de un AlumnoActa a partir del conjunto de condiciones realmente aplicables y hechos válidos, diferenciando situación final, situación en curso e información insuficiente o incoherente y conservando su fundamento sin modificar antecedentes, cerrar el Acta ni otorgar el Titulo. |
| CU-046 | Registrar la participación general de un Instructor en un Acta | Permite al Gestor autorizado registrar la participación general de un Instructor en un Acta y su función contextual, conservando fundamento e histórico sin atribuirle automáticamente participación en otras actividades, capacitación universal o permisos de seguridad. |
| CU-047 | Registrar la participación individual de un Instructor respecto de un AlumnoActa | Permite al Gestor autorizado registrar la función individual de un Instructor respecto de un AlumnoActa, conservando contexto, fundamento e histórico sin extenderla a otros alumnos o actividades ni acreditar intervenciones efectivas o permisos de seguridad. |
| CU-094 | Validar la capacitación de un Instructor para una actividad | Permite al Gestor autorizado comprobar la capacitación de un Instructor identificado para una actividad, función y referencia temporal concretas, interpretando condiciones exigibles y alternativas admitidas a partir de hechos y acreditaciones utilizables, sin crear evidencia, asignaciones o habilitaciones generales. |
| CU-097 | Consultar el historial académico de un Alumno | Permite al Gestor autorizado consultar la trayectoria académica de un Alumno identificado a partir de sus participaciones y hechos conservados, con contexto, procedencia, Fechas y límites de cobertura, distinguiendo historial recuperado, ausencia fundada e información limitada sin crear hechos, reconocer antecedentes o recalcular la situación académica. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Registrar la participación general de un Instructor en un Acta | Gestor solicita y precisa el registro de una función general de Instructor en un Acta bajo autorización específica y recibe su alcance, sin que la participación conceda permisos o acredite intervención en todas las actividades. |
| Gestor — Registrar la participación individual de un Instructor respecto de un AlumnoActa | Gestor solicita y precisa una función individual de Instructor respecto de un AlumnoActa bajo autorización específica y recibe el alcance conservado o sus límites, sin que el registro atribuya funciones sobre otros alumnos o conceda permisos. |
| Gestor — Validar la capacitación de un Instructor para una actividad | El Gestor solicita validar la capacitación de un Instructor para una actividad, precisa función, contexto y alcance temporal y recibe la conclusión, fundamento y límites permitidos, sin asignar al Instructor o gestionar una nueva acreditación. |
| Gestor — Consultar el historial académico de un Alumno | El Gestor solicita consultar el historial académico de un Alumno, precisa identidad, finalidad y alcance y recibe participaciones, hechos o detalle permitidos con procedencia y límites, sin modificar la trayectoria o producir nuevas decisiones académicas. |
| Gestor — Determinar la situación académica de un AlumnoActa | El Gestor solicita la determinación de la situación académica de la participación individual y recibe su síntesis y limitaciones dentro de su ámbito de autorización efectiva. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
