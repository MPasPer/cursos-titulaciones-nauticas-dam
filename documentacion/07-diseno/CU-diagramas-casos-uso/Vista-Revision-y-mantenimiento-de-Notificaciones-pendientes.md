# Vista de casos de uso — Revisión y mantenimiento de Notificaciones pendientes

**Descripción:** Agrupa la revisión ante cambios del origen, la actualización y la cancelación de Notificaciones pendientes, diferenciando determinación de efectos y aplicación de cambios y preservando los hechos históricos.

**Versión:** 0.3 · **Estado:** En revisión · **Fecha:** 2026-11-19.

## Índice

1. [Alcance](#1-alcance)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance

Agrupa la revisión ante cambios del origen, la actualización y la cancelación de Notificaciones pendientes, diferenciando determinación de efectos y aplicación de cambios y preservando los hechos históricos.

Vista y descripciones contrastadas con cursos(5).xmi y su exportación gráfica el 19 de noviembre de 2026.

![Revisión y mantenimiento de Notificaciones pendientes](<../imagenes/diagramas-casos-uso/Revisión y mantenimiento de Notificaciones pendientes.jpg>)

La revisión material es conforme. El estado En revisión conserva pendiente la armonización transversal de responsabilidades en las fuentes funcionales y diagramas dependientes del bloque.

## 2. Actor

**Usuario.** Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-037 | Revisar una Notificacion pendiente ante cambios del origen | Permite al Usuario autorizado revisar una Notificacion pendiente frente al contexto vigente de su origen, determinar y conservar su continuidad de validez o las actuaciones necesarias, sin presentar como aplicados los efectos todavía pendientes. |
| CU-038 | Actualizar una Notificacion pendiente | Permite al Usuario autorizado conservar una actualización admisible de una Notificacion pendiente manteniendo su identidad, contexto e histórico individual de destinatarios, sin equiparar actualización con envío o aplicación de actuaciones ajenas al alcance solicitado. |
| CU-039 | Cancelar una Notificacion pendiente | Permite al Usuario autorizado conservar la cancelación admisible del alcance pendiente de una Notificacion, preservando identidad e histórico común e individual y diferenciando cancelación aplicada, alcance ya cancelado e impedimento. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Usuario — Revisar una Notificacion pendiente ante cambios del origen | Usuario solicita y precisa el contexto de revisión de una Notificacion pendiente bajo autorización efectiva específica, sin que la determinación de efectos implique su aplicación automática o permiso universal para comunicar. |
| Usuario — Actualizar una Notificacion pendiente | Usuario solicita y precisa una actualización de Notificacion pendiente bajo autorización efectiva específica, conservando identidad e histórico y sin que la actuación implique permiso universal o realización de la comunicación. |
| Usuario — Cancelar una Notificacion pendiente | Usuario solicita y precisa una cancelación de Notificacion pendiente bajo autorización efectiva específica, sin que su participación implique autorización universal ni permita alterar hechos históricos realizados. |

## 5. Límites y trazabilidad

**Ámbito de Usuario:** la autorización efectiva debe cubrir la actuación concreta, la Empresa y el alcance solicitado. Habilitar una función en Configuracion no concede permiso ni extiende el acceso a otra Empresa. La participación en este objetivo no da acceso general al registro de Persona ni permite delimitar libremente mensajes o destinatarios; se mantienen las condiciones e indicaciones del Gestor y las reglas responsables. La condición de destinatario o titular tampoco sustituye la autorización.

**CU-037:** La revisión determina efectos dentro del alcance permitido; su conclusión no autoriza aplicar cambios, cancelar o generar otra comunicación. La información del origen se limita a la necesaria y autorizada.

**CU-038:** El Usuario únicamente propone y aplica modificaciones admitidas por la gestión para esa Notificacion. Contenido, destinatarios, canales y condiciones se ajustan a los límites e indicaciones vigentes del Gestor y a las reglas aplicables. Si una propuesta requiere redefinir el mensaje o el conjunto de destinatarios fuera de esos límites, se impide esa actualización; corresponde al Gestor resolverla mediante el objetivo pertinente. No se exige aprobación manual adicional para cada cambio ya autorizado.

**CU-039:** La cancelación requiere causa válida y alcance pendiente autorizado por la gestión; no permite elegir arbitrariamente destinatarios ni anular obligaciones de comunicación. No modifica el origen ni genera un mensaje sustituto.

Una frontera Sistema contiene los objetivos; el actor Usuario permanece fuera. Las asociaciones expresan participación, sin nombre visible, sin orden de ejecución y sin autorización universal. No se definen relaciones include, extend ni generalización entre estos objetivos. Los objetos del dominio no constituyen actores por aparecer en sus nombres.

La habilitación de funciones y exigibilidad contextual se resuelven mediante Configuracion, separadas de los permisos. No se exige información de funciones deshabilitadas ni se deriva permiso de su habilitación. La agrupación no modifica las especificaciones funcionales ni sus estados.

La generación, programación, realización de un intento, entrega, lectura y confirmación conservan significados distintos. El canal efectivo y el destino se resuelven antes de actuar conforme a las reglas aplicables. Un reintento solicitado admisible pertenece al intento individual; evaluar su procedencia no lo ejecuta. La incertidumbre no acredita fallo ni permite repetir automáticamente. El histórico no se reconstruye con preferencias, contactos o plantillas actuales. No se añade proveedor ni destinatario como Actor sin una participación externa confirmada por la fuente funcional.

Fuentes funcionales: CU-037 §7, CU-038 §7, CU-039 §7. Los códigos identifican sus documentos responsables; no se incluyen en los nombres o descripciones UML.

[Índice de vistas](README.md).

**Revisión documental acotada — 2026-11-19:** ámbito de las fichas funcionales revisado. Nombres, actores, asociaciones y Documentation UML de esta vista permanecen iguales; no se requiere reconstrucción ni nueva imagen por esta precisión. La armonización material de los DA/DS sigue pendiente. Las fichas funcionales completas aún no se incorporan por esta actualización.
