# Vista de casos de uso — Seguridad y acceso

**Versión:** 1.0 · **Fecha:** 2026-11-19 · **Estado:** Descripción de la vista existente.

**Descripción:** Presenta los objetivos de iniciar y cerrar sesión, recuperar y cambiar credenciales y restablecerlas administrativamente, con los actores externos que participan en cada objetivo y sin atribuir inclusión, extensión, generalización ni autorización compartida por su proximidad en la vista.

## Índice

1. [Representación](#1-representación)
2. [Actores](#2-actores)
3. [Casos de uso](#3-casos-de-uso)
4. [Asociaciones](#4-asociaciones)
5. [Interpretación y referencias](#5-interpretación-y-referencias)

## 1. Representación

![Seguridad y acceso](<../imagenes/diagramas-casos-uso/Seguridad y acceso.jpg>)

## 2. Actores

| Actor | Descripción |
|---|---|
| Administrador del Sistema | Actor funcional externo que actúa bajo el contexto administrativo correspondiente para iniciar y realizar actuaciones de administración del Sistema que requieran dicha responsabilidad, sin que su condición implique por sí misma autorización universal ni equivalencia con otros papeles funcionales que pueda desempeñar la misma persona. |
| Usuario | Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación. |

## 3. Casos de uso

| Código | Objetivo | Descripción |
|---|---|---|
| CU-001 | Iniciar sesión | Permite que un Usuario acredite su identidad ante el Sistema mediante un mecanismo de autenticación admitido para establecer de forma segura y trazable un contexto de acceso autenticado, sin que la autenticación conceda por sí misma autorización universal para ejecutar operaciones protegidas. |
| CU-002 | Cerrar sesión | Permite que un Usuario autenticado finalice de forma controlada su contexto de acceso al Sistema, garantizando que el contexto finalizado no continúe utilizándose como acceso válido y sin resolver automáticamente las operaciones funcionales pendientes. |
| CU-003 | Recuperar credenciales | Permite que un Usuario que no puede utilizar normalmente sus credenciales o evidencias de autenticación recupere de forma controlada su capacidad de autenticación, previa acreditación suficiente de su legitimidad y sin establecer automáticamente un contexto autenticado. |
| CU-004 | Cambiar credenciales | Permite que un Usuario sustituya sus propias credenciales o evidencias de autenticación mediante un procedimiento autorizado, conservando la trazabilidad exigible y diferenciando el cambio de la autenticación, la recuperación y el restablecimiento administrativo. |
| CU-005 | Restablecer administrativamente credenciales | Permite que un Administrador del Sistema autorizado restablezca de forma controlada las credenciales de otro Usuario mediante credenciales o evidencias sustitutorias provisionales, conservando la trazabilidad y permitiendo comunicar de forma segura las condiciones necesarias para recuperar el acceso. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Usuario — Iniciar sesión | El Usuario inicia y participa en el objetivo funcional de acreditar su identidad ante el Sistema para establecer un contexto de acceso autenticado seguro y trazable. |
| Usuario — Cerrar sesión | El Usuario solicita y participa en la finalización controlada de su contexto de acceso autenticado. |
| Usuario — Recuperar credenciales | El Usuario inicia y participa en la recuperación controlada de su propia capacidad de autenticación cuando no puede utilizar normalmente las credenciales o evidencias aplicables. |
| Usuario — Cambiar credenciales | El Usuario inicia o atiende la obligación de sustituir sus propias credenciales o evidencias de autenticación dentro de las condiciones aplicables. |
| Administrador del Sistema — Restablecer administrativamente credenciales | El Administrador del Sistema inicia y participa en el restablecimiento administrativo autorizado de las credenciales de otro Usuario cuando existe una causa funcional justificativa. |
| Usuario — Restablecer administrativamente credenciales | El Usuario participa como afectado por el restablecimiento y, cuando proceda, como destinatario externo de la comunicación necesaria para recuperar el acceso, sin iniciar ni autorizar la actuación administrativa. |

## 5. Interpretación y referencias

La vista agrupa objetivos; su proximidad y disposición no definen orden de ejecución, permisos compartidos ni relaciones de inclusión o extensión. La participación de cada actor se interpreta según la descripción de su asociación. Los papeles funcionales no sustituyen los controles de autorización ni la habilitación aplicable por Configuracion.

Los códigos CU identifican las especificaciones funcionales responsables. Esta ficha describe la representación gráfica; las fichas funcionales incorporadas a la entrega se identifican en el catálogo.

- [Índice de vistas](README.md).
- [Catálogo de fichas funcionales incluidas](../../05-casos-uso/CU-00-indices/README.md).
- [Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
