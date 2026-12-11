# PRC-014 — Gestionar una comunicación

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Gestionar una comunicación |
| **Identificador** | `PRC-014` |
| **Versión** | 1.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-23 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Define el proceso mediante el que se genera, dirige, programa, realiza y conserva una comunicación derivada de un hecho funcional, manteniendo individualmente su origen, destinatarios, canal efectivo, destino utilizado, intentos, reintentos, Resultado, Fechas e histórico. |
| **Documentos relacionados** | `PRC-000` · `PRC-002` · `PRC-003` · `PRC-004` · `PRC-006` · `PRC-008` · `PRC-009` · `PRC-010` · `PRC-011` · `PRC-012` · `PRC-013` · `PRC-015` · `PRC-016` · `PRC-017` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Notificacion, NotificacionDestinatario, comunicación, destinatario, canal, destino efectivo, PreferenciaComunicacion, PlantillaNotificacion, Fecha, Resultado, intento, reintento, programación, histórico |

---

## Índice

1. [Propósito](#1-propósito)
2. [Alcance](#2-alcance)
3. [Objetivo del proceso](#3-objetivo-del-proceso)
4. [Inicio](#4-inicio)
5. [Resultado](#5-resultado)
6. [Participantes](#6-participantes)
7. [Información y conceptos implicados](#7-información-y-conceptos-implicados)
8. [Actividades principales](#8-actividades-principales)
9. [Decisiones y condiciones](#9-decisiones-y-condiciones)
10. [Excepciones](#10-excepciones)
11. [Requisitos funcionales relacionados](#11-requisitos-funcionales-relacionados)
12. [Reglas de negocio relacionadas](#12-reglas-de-negocio-relacionadas)
13. [Procesos relacionados](#13-procesos-relacionados)
14. [Trazabilidad e histórico funcional](#14-trazabilidad-e-histórico-funcional)
15. [Resultado consolidado del proceso](#15-resultado-consolidado-del-proceso)
16. [Referencias](#16-referencias)

---

## 1. Propósito

El propósito de `PRC-014` es describir el recorrido funcional mediante el que se genera, dirige, programa, realiza y conserva una comunicación derivada de un hecho funcional del dominio.

`PRC-014` deberá permitir conservar suficiente información para interpretar:

* qué hecho originó la necesidad de comunicación;
* qué Notificacion se generó;
* a quién debía comunicarse;
* qué canal podía utilizarse;
* qué canal se utilizó efectivamente;
* qué destino concreto se empleó;
* cuándo debía realizarse la comunicación;
* cuándo se intentó realmente;
* qué Resultado obtuvo cada destinatario;
* qué errores se produjeron;
* qué reintentos fueron necesarios;
* y qué información debe conservarse para interpretar históricamente la comunicación.

El proceso deberá mantener especialmente diferenciados:

**hecho funcional de origen**

→ hecho, actividad, modificación, decisión o circunstancia que genera la necesidad de comunicar;

**Notificacion**

→ comunicación funcional generada a partir de dicho origen;

**NotificacionDestinatario**

→ materialización individual de la comunicación para un destinatario concreto;

**destinatario**

→ Persona, Usuario, Empresa, Centro u otro elemento admitido al que debe dirigirse la comunicación;

**canal de comunicación**

→ medio potencial mediante el que puede producirse la comunicación;

**canal efectivo**

→ canal finalmente seleccionado para un destinatario concreto;

**destino utilizado**

→ dirección, número, cuenta, referencia u otro destino concreto empleado para intentar la comunicación;

**programación**

→ organización temporal prevista de la comunicación;

**intento**

→ actuación concreta destinada a realizar la comunicación;

**reintento**

→ nuevo intento posterior cuando resulte necesario;

**Resultado**

→ consecuencia funcional obtenida para el destinatario correspondiente.

Por tanto:

**hecho funcional**

no equivale a

**Notificacion**.

Del mismo modo:

**Notificacion**

no equivale a

**NotificacionDestinatario**.

Una misma Notificacion podrá dirigirse a varios destinatarios.

Cada destinatario deberá poder disponer de su propio contexto individual de comunicación.

Por ello, una misma Notificacion podrá producir:

* diferentes canales efectivos;
* diferentes destinos utilizados;
* diferentes Fechas;
* diferentes intentos;
* diferentes errores;
* diferentes reintentos;
* y diferentes Resultados

para destinatarios distintos.

La comunicación deberá conservar su relación con el hecho que la origina cuando dicha relación resulte necesaria para interpretarla.

La Notificacion no deberá convertirse en fuente del hecho funcional comunicado.

Por ejemplo:

* una Notificacion sobre una reprogramación no constituye la reprogramación;
* una Notificacion sobre una asignación no constituye la asignación;
* una Notificacion sobre un Desplazamiento no constituye el Desplazamiento;
* una Notificacion sobre una acreditación no constituye la acreditación;
* y una Notificacion sobre un Pago no constituye el hecho económico correspondiente.

`PRC-014` deberá mantener igualmente diferenciados:

**existencia de dato de contacto**

y

**autorización para utilizar un canal**.

La existencia de:

* Email;
* Telefono;
* u otro dato de contacto

no deberá implicar automáticamente que el canal asociado pueda utilizarse.

La selección del canal efectivo deberá considerar, cuando corresponda:

* canales técnicamente disponibles;
* datos de contacto existentes;
* `PreferenciaComunicacion`;
* restricciones;
* clasificación de la comunicación mediante `Tipo`;
* obligatoriedad de la comunicación;
* Configuracion aplicable;
* y demás reglas funcionales.

Deberán poder distinguirse:

* canal disponible;
* canal permitido;
* canal preferente;
* canal excluido;
* canal obligatorio cuando una regla superior así lo determine;
* y canal efectivo finalmente utilizado.

La inexistencia de otro canal permitido no deberá interpretarse por sí sola como autorización para utilizar un canal expresamente excluido.

`PRC-014` deberá permitir también programar una comunicación para un momento futuro cuando dependa de:

* `Fecha`;
* `EventoCalendario`;
* Recordatorio;
* Configuracion;
* regla funcional;
* u otra condición temporal.

Sin embargo:

**programación de una Notificacion**

no equivale a

**envío efectivo**.

Cuando cambie el hecho que originó una Notificacion pendiente o programada deberá poder revisarse si la comunicación:

* continúa siendo válida;
* necesita actualizarse;
* o debe cancelarse.

La revisión no deberá modificar retroactivamente comunicaciones ya realizadas.

Cuando una comunicación no pueda completarse deberá conservarse dicha situación cuando resulte funcionalmente relevante.

Un intento fallido no deberá interpretarse como entrega correcta.

Podrán existir, entre otras causas:

* contacto inexistente;
* destino inválido;
* canal no disponible;
* error de envío;
* PlantillaNotificacion no válida;
* u otra incidencia.

Cuando sea necesario un reintento deberá poder mantenerse diferenciado del intento anterior.

El proceso deberá conservar suficiente trazabilidad para interpretar:

* intento inicial;
* error;
* reintento;
* eventual cambio de canal;
* eventual cambio de destino;
* y Resultado final.

Los cambios posteriores de:

* datos de contacto;
* `PreferenciaComunicacion`;
* `PlantillaNotificacion`;
* Configuracion;
* reglas aplicables;
* o demás contexto relacionado

no deberán reinterpretar automáticamente las comunicaciones históricas ya realizadas.

`Auditoria` podrá complementar la trazabilidad de las actuaciones realizadas, pero no deberá sustituir `NotificacionDestinatario` ni el histórico funcional propio de cada comunicación individual.

---

## 2. Alcance

### 2.1. Incluye

`PRC-014` incluye funcionalmente:

* identificar una necesidad de comunicación derivada de un hecho funcional;
* determinar el origen funcional de la comunicación;
* generar la Notificacion correspondiente;
* clasificar la comunicación mediante `Tipo` cuando corresponda;
* determinar uno o varios destinatarios;
* materializar individualmente cada destinatario mediante `NotificacionDestinatario`;
* determinar los datos de contacto disponibles;
* consultar `PreferenciaComunicacion` cuando corresponda;
* considerar restricciones aplicables;
* considerar obligatoriedad;
* considerar Configuracion;
* determinar el canal efectivo de cada destinatario;
* determinar el destino concreto que debe utilizarse;
* utilizar `PlantillaNotificacion` cuando corresponda;
* generar el contenido funcional de la Notificacion;
* programar la comunicación cuando deba realizarse en un momento futuro;
* relacionar la programación con `Fecha`, `EventoCalendario`, Recordatorio u otra condición temporal cuando proceda;
* revisar comunicaciones pendientes cuando cambie su hecho de origen;
* determinar si una comunicación programada continúa siendo válida;
* actualizarla cuando las reglas permitan hacerlo;
* cancelarla cuando deje de resultar aplicable;
* realizar un intento de comunicación;
* conservar el canal efectivamente utilizado;
* conservar el destino utilizado;
* conservar las Fechas funcionales necesarias;
* registrar el Resultado individual;
* conservar errores;
* realizar y conservar reintentos cuando corresponda;
* diferenciar intentos sucesivos;
* diferenciar Resultados entre destinatarios;
* conservar lectura o confirmación cuando resulte conocida y funcionalmente relevante;
* conservar el histórico de la comunicación;
* y mantener trazabilidad suficiente para interpretar posteriormente dónde, cómo y con qué Resultado se intentó comunicar.


La preparación y delimitación de mensajes corresponde al Gestor autorizado: generación y programación de Notificaciones, realización de intentos, valoración de reintentos y registro de información posterior. Las actuaciones de Usuario para revisar, actualizar o cancelar Notificaciones pendientes y determinar o consultar resultados conservan su autorización específica y los límites establecidos por la gestión. No conceden acceso general a Persona ni facultad libre para redefinir contenido o destinatarios.

El Sistema puede ejecutar automáticamente actuaciones previstas por PlantillaNotificacion, Recordatorio y reglas vigentes según las indicaciones del Gestor. La ejecución automática no exige una solicitud manual por cada aviso autorizado; mantiene las comprobaciones de habilitación, condiciones, canal, destino y trazabilidad aplicables. Sistema no constituye un Actor externo de sí mismo. La evaluación favorable de un reintento no equivale a realizarlo, y la incertidumbre del resultado previo no autoriza por sí sola a repetir.

El mantenimiento de PreferenciaComunicacion se resuelve según la Configuracion efectiva de la Empresa responsable y la autorización específica. En el alcance actual, la gestión corresponde al Gestor autorizado. Una Empresa podrá habilitar que una Persona mantenga sus propias preferencias mediante un Usuario autorizado y vinculado a ella; esa habilitación no concede permiso por sí sola. El Sistema comprobará por separado habilitación, identidad, vinculación con la Persona y ámbito permitido. Si la autogestión no está habilitada, la actuación corresponde al Gestor. La autogestión se limita a las preferencias propias y condiciones admitidas: no concede acceso a otras Personas, configuración general de Empresa ni delimitación de mensajes o destinatarios. Tampoco permite habilitar canales deshabilitados o contradecir obligaciones superiores. Los permisos de datos de contacto definidos en otros objetivos conservan su alcance.

---

### 2.2. Comunicaciones a uno o varios destinatarios

Una Notificacion podrá estar dirigida a:

* un único destinatario;
* o varios destinatarios.

Cuando existan varios destinatarios, cada uno deberá materializarse mediante su propio `NotificacionDestinatario`.

Esto deberá permitir conservar individualmente:

* destinatario;
* canal efectivo;
* destino utilizado;
* Fechas;
* Estado de entrega;
* lectura;
* confirmación;
* errores;
* intentos;
* reintentos;
* Resultado;
* y demás información necesaria.

Un fallo respecto de un destinatario no deberá implicar automáticamente que la Notificacion haya fallado para los demás.

Del mismo modo, una entrega correcta a un destinatario no deberá implicar entrega correcta a todos.

---

### 2.3. Destinatarios admitidos

El destinatario podrá corresponder, según el contexto y las reglas aplicables, a conceptos como:

* Persona;
* Usuario;
* Empresa;
* Centro;
* u otro destinatario admitido por el dominio.

La identificación del destinatario deberá mantenerse diferenciada del destino concreto utilizado para comunicarse con él.

Por tanto:

**destinatario**

no equivale a

**Email**;

**destinatario**

no equivale a

**Telefono**;

y

**destinatario**

no equivale a

**destino utilizado**.

---

### 2.4. Canales de comunicación

`PRC-014` podrá utilizar distintos canales admitidos por el dominio.

Podrán existir, entre otros:

* correo electrónico;
* llamada telefónica;
* SMS;
* mensajería;
* comunicación interna;
* correo postal;
* y otros canales admitidos.

Los canales podrán clasificarse mediante `Tipo` cuando corresponda.

La existencia de un canal técnicamente disponible no deberá implicar automáticamente que dicho canal resulte permitido para el destinatario y la comunicación concretos.

---

### 2.5. PreferenciaComunicacion

Cuando una Persona disponga de `PreferenciaComunicacion`, `PRC-014` deberá considerarla al determinar el canal efectivo cuando resulte aplicable.

Las preferencias podrán establecer, entre otras condiciones:

* canal permitido;
* canal preferente;
* canal excluido;
* horario permitido;
* prioridad;
* aceptación o rechazo de comunicaciones opcionales;
* restricciones;
* y demás condiciones admitidas.

Las preferencias podrán variar según:

* `Tipo` de comunicación;
* canal;
* u otras circunstancias.

La existencia de `PreferenciaComunicacion` deberá mantenerse diferenciada de:

* Configuracion;
* `PlantillaNotificacion`;
* datos de contacto;
* y Notificacion concreta.


El mantenimiento de PreferenciaComunicacion se resuelve según la Configuracion efectiva de la Empresa responsable y la autorización específica. En el alcance actual, la gestión corresponde al Gestor autorizado. Una Empresa podrá habilitar que una Persona mantenga sus propias preferencias mediante un Usuario autorizado y vinculado a ella; esa habilitación no concede permiso por sí sola. El Sistema comprobará por separado habilitación, identidad, vinculación con la Persona y ámbito permitido. Si la autogestión no está habilitada, la actuación corresponde al Gestor. La autogestión se limita a las preferencias propias y condiciones admitidas: no concede acceso a otras Personas, configuración general de Empresa ni delimitación de mensajes o destinatarios. Tampoco permite habilitar canales deshabilitados o contradecir obligaciones superiores. Los permisos de datos de contacto definidos en otros objetivos conservan su alcance.

---

### 2.6. Comunicaciones obligatorias

Determinadas comunicaciones podrán estar sujetas a una obligación superior.

Cuando exista una obligación:

* normativa;
* administrativa;
* funcional;
* u otra regla aplicable,

la selección del canal deberá considerar dicha circunstancia.

La existencia de una preferencia personal no deberá eliminar automáticamente una obligación superior.

Tampoco deberá asumirse que toda comunicación es obligatoria.

La obligatoriedad deberá proceder de las reglas aplicables al contexto correspondiente.

---

### 2.7. PlantillaNotificacion

`PlantillaNotificacion` podrá utilizarse como definición reutilizable para generar Notificaciones.

Deberán mantenerse diferenciados:

**PlantillaNotificacion**

→ definición reutilizable;

y

**Notificacion**

→ comunicación concreta generada.

Una modificación posterior de `PlantillaNotificacion` no deberá alterar automáticamente el contenido histórico de Notificaciones ya generadas.

La plantilla de comunicación tampoco deberá confundirse con otras plantillas del dominio que respondan a finalidades diferentes.

---

### 2.8. Programación temporal

Una Notificacion podrá programarse para un momento futuro.

La programación podrá derivarse de:

* `Fecha`;
* `EventoCalendario`;
* Recordatorio;
* Configuracion;
* regla funcional;
* u otra condición temporal.

Podrán existir Fechas funcionales como:

* generación prevista;
* envío previsto;
* fecha límite;
* cancelación prevista;
* envío efectivo;
* entrega;
* lectura;
* confirmación;
* error;
* reintento;
* u otros momentos relevantes.

Las Fechas deberán representarse mediante `Fecha` y clasificarse mediante `Tipo`.

La programación no deberá confundirse con la ejecución efectiva.

---

### 2.9. Intentos y reintentos

La realización de una comunicación podrá requerir uno o varios intentos.

Cada intento deberá poder interpretarse individualmente cuando resulte necesario.

Cuando un intento falle podrán existir reintentos conforme a las reglas aplicables.

Deberá poder distinguirse:

* intento inicial;
* error producido;
* reintento;
* cambio de canal cuando corresponda;
* cambio de destino cuando corresponda;
* y Resultado final.

No deberá considerarse un intento fallido como entrega correcta.

---

### 2.10. Resultado individual

El Resultado deberá poder determinarse para cada `NotificacionDestinatario`.

Podrán resultar relevantes:

* Estado de entrega;
* Fechas;
* canal efectivo;
* destino utilizado;
* lectura;
* confirmación;
* errores;
* intentos;
* reintentos;
* y demás información necesaria.

El Resultado general de una Notificacion con múltiples destinatarios no deberá deducirse automáticamente del Resultado de uno solo de ellos.

---

### 2.11. Conservación histórica

`PRC-014` deberá conservar suficiente información para interpretar históricamente cada comunicación individual.

Deberá poder conocerse posteriormente:

* quién era el destinatario;
* qué canal efectivo se utilizó;
* qué destino concreto se empleó;
* qué Fechas resultaron aplicables;
* qué intentos se realizaron;
* qué errores se produjeron;
* qué reintentos existieron;
* qué Resultado se obtuvo;
* qué contenido fue generado cuando resulte necesario;
* y qué hecho funcional originó la comunicación.

Los cambios posteriores de:

* Email;
* Telefono;
* otros datos de contacto;
* `PreferenciaComunicacion`;
* `PlantillaNotificacion`;
* Configuracion;
* o reglas aplicables

no deberán reinterpretar automáticamente el envío histórico.

---

### 2.12. No incluye

`PRC-014` no incluye por sí mismo:

* crear o modificar el hecho funcional que origina la comunicación;
* planificar completamente una actividad;
* realizar una Practica;
* gestionar una convocatoria de Examen;
* determinar una situación académica;
* reconocer antecedentes;
* trasladar un Alumno entre Actas;
* gestionar un cambio de titulación;
* asignar recursos;
* gestionar un Desplazamiento;
* acreditar un requisito;
* gestionar una obligación económica o un Pago;
* gestionar Roles y Permisos;
* emitir un Titulo;
* cerrar un Acta;
* ni sustituir el proceso funcional responsable del hecho comunicado.

La comunicación deberá derivar de un hecho funcional.

No deberá convertirse en la fuente de dicho hecho.

---

### 2.13. Frontera entre hecho funcional y comunicación

Cuando otro proceso origine la necesidad de comunicación deberán mantenerse diferenciados:

**hecho funcional**

y

**Notificacion derivada**.

Por ejemplo:

* una cancelación podrá originar una Notificacion;
* una reprogramación podrá originar una Notificacion;
* una asignación podrá originar una Notificacion;
* una acreditación podrá originar una Notificacion;
* un Desplazamiento podrá originar una Notificacion;
* un hecho económico podrá originar una Notificacion.

En todos estos casos, la Notificacion deberá conservar su relación con el origen cuando resulte necesaria para interpretarla.

No deberá sustituirlo.

---

### 2.14. Frontera entre Notificacion y destinatario individual

`Notificacion` representa la comunicación generada.

`NotificacionDestinatario` representa la materialización individual para un destinatario.

Por tanto:

**Notificacion**

no equivale a

**NotificacionDestinatario**.

Una Notificacion con varios destinatarios deberá mantener contextos individuales separados.

Cada destinatario podrá disponer de:

* canal diferente;
* destino diferente;
* Fecha diferente;
* error diferente;
* número de intentos diferente;
* y Resultado diferente.

---

### 2.15. Frontera entre destinatario y destino efectivo

Deberán mantenerse diferenciados:

**destinatario**

→ sujeto o entidad a quien se dirige la comunicación;

y

**destino efectivo**

→ dirección, número, cuenta o referencia concreta utilizada para intentar realizarla.

Una Persona podrá disponer de distintos:

* Email;
* Telefonos;
* direcciones;
* cuentas;
* u otros destinos de contacto.

La selección de uno de ellos deberá quedar contextualizada dentro de la comunicación correspondiente.

---

### 2.16. Frontera entre disponibilidad técnica y autorización

Deberán mantenerse diferenciados:

* canal técnicamente disponible;
* dato de contacto existente;
* canal permitido;
* canal preferente;
* canal excluido;
* obligatoriedad;
* y canal efectivo.

La existencia técnica de un medio no deberá autorizar automáticamente su utilización.

---

### 2.17. Frontera entre programación y realización

La comunicación programada y la comunicación efectivamente realizada deberán mantenerse diferenciadas.

Una Notificacion podrá:

* estar prevista;
* quedar pendiente;
* reprogramarse;
* actualizarse;
* cancelarse;
* intentar enviarse;
* fallar;
* reintentarse;
* entregarse;
* o producir otro Resultado.

La programación no deberá considerarse prueba de envío.

---

### 2.18. Frontera entre intento y Resultado

La existencia de un intento no deberá implicar automáticamente entrega.

Deberán poder existir situaciones como:

* intento correcto;
* intento fallido;
* destino inválido;
* error;
* ausencia de canal;
* reintento;
* entrega;
* lectura;
* confirmación;
* u otro Resultado.

Un nuevo intento no deberá eliminar necesariamente la información del intento anterior cuando esta resulte relevante para interpretar el histórico.

---

### 2.19. Frontera con Auditoria

`Auditoria` podrá conservar quién o qué realizó una actuación relevante.

Sin embargo:

**Auditoria**

no equivale a

**NotificacionDestinatario**.

`NotificacionDestinatario` deberá conservar el resultado concreto de comunicar una Notificacion a un destinatario.

`Auditoria` no deberá utilizarse como sustituto del histórico funcional de:

* canal;
* destino;
* intento;
* error;
* reintento;
* entrega;
* lectura;
* confirmación;
* ni Resultado.

---

### 2.20. Principio de alcance

El alcance de `PRC-014` deberá interpretarse conforme al siguiente principio:

**gestionar una comunicación consiste en generar y conservar una Notificacion derivada de un hecho funcional y materializar individualmente su comunicación a cada destinatario, determinando canal, destino, programación, intentos, reintentos y Resultado sin confundir la comunicación con el hecho que la origina.**

Por tanto:

* hecho funcional no equivale a Notificacion;
* Notificacion no equivale a NotificacionDestinatario;
* destinatario no equivale a destino efectivo;
* existencia de Email o Telefono no implica autorización de uso;
* canal disponible no equivale a canal permitido;
* canal preferente no equivale necesariamente a canal efectivo;
* programación no equivale a envío;
* intento no equivale a entrega;
* un fallo de un destinatario no implica fallo de todos;
* modificación de Plantilla no debe reescribir Notificaciones anteriores;
* modificación de preferencias o datos de contacto no debe reinterpretar comunicaciones históricas;
* y `Auditoria` no sustituye el histórico funcional de la comunicación individual.

---

## 3. Objetivo del proceso

El objetivo de `PRC-014` es establecer un mecanismo funcional coherente para generar, dirigir, programar, realizar y conservar comunicaciones derivadas de hechos funcionales del dominio.

El proceso deberá permitir que toda comunicación pueda interpretarse mediante información suficiente sobre:

* origen funcional;
* Notificacion;
* clasificación;
* destinatarios;
* canal efectivo;
* destino utilizado;
* programación;
* Fechas;
* intentos;
* errores;
* reintentos;
* Resultado;
* y conservación histórica.

`PRC-014` deberá permitir responder, según el contexto, a cuestiones como:

* qué hecho generó la necesidad de comunicar;
* qué debía comunicarse;
* a quién debía comunicarse;
* cuántos destinatarios existían;
* qué condiciones correspondían a cada destinatario;
* qué canales estaban disponibles;
* qué canales estaban permitidos;
* qué canal resultaba preferente;
* qué canal estaba excluido;
* si existía una obligación superior;
* qué canal se seleccionó finalmente;
* qué destino concreto se utilizó;
* qué PlantillaNotificacion sirvió de base cuando correspondía;
* cuándo debía realizarse la comunicación;
* si una modificación del origen obligó a revisar una comunicación pendiente;
* cuándo se realizó cada intento;
* qué error se produjo cuando un intento falló;
* si fue necesario un reintento;
* si cambió el canal o destino entre intentos;
* qué Resultado obtuvo cada destinatario;
* y qué información debe conservarse para interpretar posteriormente la comunicación realizada.

El proceso deberá garantizar que:

* toda Notificacion derivada de un hecho pueda conservar su origen cuando resulte necesario;
* cada destinatario se gestione individualmente;
* cada `NotificacionDestinatario` identifique un único destinatario;
* el canal efectivo se determine antes de realizar la comunicación cuando corresponda;
* la existencia de datos de contacto no implique autorización automática;
* las preferencias y restricciones aplicables sean consideradas;
* la programación temporal se mantenga diferenciada del envío efectivo;
* las comunicaciones pendientes puedan revisarse cuando cambie su origen;
* los intentos fallidos no se consideren entregas correctas;
* los reintentos puedan conservarse históricamente;
* los Resultados se determinen individualmente;
* los cambios posteriores de Plantilla, preferencias o datos de contacto no modifiquen el significado histórico;
* y la trazabilidad funcional no dependa exclusivamente de `Auditoria`.

El objetivo final será disponer de una comunicación:

* vinculada a su origen cuando resulte necesario;
* correctamente dirigida;
* individualizada por destinatario;
* respetuosa con las condiciones de canal aplicables;
* temporalmente interpretable;
* capaz de conservar intentos y reintentos;
* capaz de expresar Resultados distintos para distintos destinatarios;
* históricamente trazable;
* y diferenciada del hecho funcional que la originó.

---

## 4. Inicio

### 4.1. Condición general de inicio

`PRC-014` se inicia cuando un hecho funcional genera una necesidad de comunicación.

La necesidad podrá surgir, entre otros casos, por:

* creación;
* modificación;
* confirmación;
* cancelación;
* reprogramación;
* asignación;
* acreditación;
* resultado;
* incidencia;
* vencimiento;
* obligación económica;
* cambio de situación;
* o cualquier otro hecho funcional que deba comunicarse.

La existencia de un hecho funcional no deberá implicar automáticamente que deba generarse una Notificacion.

Deberá determinarse si existe una necesidad real de comunicación conforme a:

* reglas aplicables;
* Configuracion;
* preferencias;
* obligatoriedad;
* contexto;
* y demás condiciones relevantes.

---

### 4.2. Inicio derivado de otro proceso

Cualquier proceso funcional podrá originar una necesidad de comunicación cuando uno de sus hechos deba ser comunicado.

Podrán actuar como procesos originadores, entre otros:

* `PRC-002`;
* `PRC-003`;
* `PRC-004`;
* `PRC-006`;
* `PRC-008`;
* `PRC-009`;
* `PRC-010`;
* `PRC-011`;
* `PRC-012`;
* `PRC-013`;
* `PRC-015`;
* `PRC-017`;
* u otros procesos que produzcan hechos comunicables.

El proceso originador deberá conservar la responsabilidad sobre el hecho funcional.

`PRC-014` deberá conservar la responsabilidad sobre la comunicación derivada.

---

### 4.3. Inicio derivado de planificación o reprogramación

Una planificación o reprogramación podrá generar una necesidad de comunicación.

Podrán comunicarse, entre otros hechos:

* creación de planificación;
* confirmación;
* cambio de Fecha;
* cambio de lugar;
* cambio organizativo;
* cancelación;
* nueva planificación;
* u otra modificación relevante.

Cuando cambie el hecho que originó una Notificacion pendiente o programada deberá revisarse si la comunicación:

* continúa siendo válida;
* necesita actualizarse;
* o debe cancelarse.

La reprogramación no deberá modificar retroactivamente comunicaciones ya realizadas.

---

### 4.4. Inicio derivado de un Desplazamiento

Un Desplazamiento podrá generar comunicaciones relativas a:

* creación;
* confirmación;
* salida prevista;
* cambio de Fecha;
* cambio de origen;
* cambio de destino;
* cambio de Persona;
* cambio de Recurso;
* sustitución;
* retraso;
* incidencia;
* interrupción;
* cancelación;
* llegada;
* finalización;
* u otro cambio relevante.

`PRC-012` deberá identificar el hecho que origina la necesidad.

`PRC-014` deberá gestionar la comunicación resultante.

---

### 4.5. Inicio derivado de una acreditación

`PRC-013` podrá generar necesidades de comunicación relativas a:

* solicitud de evidencia;
* aportación pendiente;
* subsanación;
* rechazo;
* acreditación positiva;
* pérdida de vigencia;
* caducidad;
* renovación;
* u otra circunstancia.

`PRC-014` deberá gestionar dicha comunicación sin alterar el Resultado funcional de la acreditación.

---

### 4.6. Inicio derivado de un hecho económico

Los hechos económicos podrán generar necesidades de comunicación.

Podrán comunicarse, cuando corresponda:

* creación de obligación;
* vencimiento;
* Pago;
* Pago parcial;
* deuda pendiente;
* devolución;
* compensación;
* modificación;
* u otros hechos.

`PRC-014` no deberá modificar el hecho económico comunicado.

---

### 4.7. Inicio derivado de una condición temporal

Una comunicación podrá generarse o quedar programada en función de una condición temporal.

Podrá depender de:

* `Fecha`;
* `EventoCalendario`;
* Recordatorio;
* Configuracion;
* regla funcional;
* u otra condición temporal aplicable.

La condición temporal podrá determinar:

* cuándo generar;
* cuándo enviar;
* cuándo revisar;
* cuándo cancelar;
* o cuándo dejar de intentar

la comunicación correspondiente.

---

### 4.8. Inicio derivado de un Recordatorio

Cuando un Recordatorio determine que debe producirse una comunicación, `PRC-014` deberá generar o programar la Notificacion correspondiente según las reglas aplicables.

Recordatorio y Notificacion deberán mantenerse diferenciados.

Por tanto:

**Recordatorio**

no equivale a

**Notificacion**.

El Recordatorio podrá constituir una condición u origen funcional de la comunicación.


Las reglas e indicaciones del Gestor delimitan los avisos automáticos de fechas, lugares y otros motivos de cursos, prácticas o exámenes. La activación del Recordatorio no elimina las comprobaciones de condiciones y habilitación aplicables ni convierte al destinatario en configurador del mensaje.

---

### 4.9. Inicio derivado de una comunicación obligatoria

Cuando una regla:

* normativa;
* administrativa;
* funcional;
* contractual;
* u otra condición aplicable

exija realizar una comunicación, deberá poder iniciarse `PRC-014`.

La obligatoriedad deberá considerarse al determinar:

* destinatario;
* canal;
* prioridad;
* programación;
* y demás condiciones.

La obligatoriedad no deberá inferirse únicamente de la existencia de una Plantilla o de un dato de contacto.

---

### 4.10. Inicio manual

Cuando las reglas del dominio permitan generar una comunicación manualmente, deberá existir igualmente un origen o contexto funcional suficiente para interpretar:

* por qué se genera;
* qué debe comunicarse;
* a quién;
* y bajo qué condiciones.

La creación manual no deberá eliminar la necesidad de trazabilidad funcional.

---

### 4.11. Información mínima para iniciar

Para iniciar `PRC-014` deberá existir información suficiente para determinar al menos:

* necesidad de comunicación;
* origen funcional cuando resulte necesario;
* contenido o finalidad;
* y destinatario o criterio para determinarlo.

Durante la preparación podrán determinarse posteriormente:

* canal;
* destino efectivo;
* Plantilla;
* Fechas;
* programación;
* restricciones;
* y demás condiciones.

No deberá inventarse un destinatario o destino para completar una comunicación incompleta.

---

### 4.12. Criterio de inicio

El inicio de `PRC-014` deberá interpretarse conforme al siguiente principio:

**un hecho funcional puede generar una necesidad de comunicación, pero la Notificacion solo deberá materializarse cuando exista contexto suficiente para determinar qué debe comunicarse y a quién debe dirigirse.**

Por tanto:

* hecho funcional no equivale automáticamente a Notificacion;
* necesidad de comunicación no equivale todavía a envío;
* programación no equivale a realización;
* existencia de destinatario no equivale a existencia de canal válido;
* y una comunicación manual deberá conservar igualmente su contexto funcional.

---

## 5. Resultado

### 5.1. Resultado general

`PRC-014` podrá producir como resultado:

* Notificacion generada;
* Notificacion programada;
* Notificacion pendiente;
* Notificacion actualizada;
* Notificacion cancelada;
* comunicación realizada;
* comunicación entregada;
* comunicación no entregada;
* comunicación parcialmente realizada;
* comunicación fallida;
* comunicación reintentada;
* comunicación leída;
* comunicación confirmada;
* ausencia de canal válido;
* ausencia de destino utilizable;
* imposibilidad de comunicar;
* o cualquier otro Resultado admitido por el dominio.

El Resultado deberá poder interpretarse individualmente para cada `NotificacionDestinatario`.

---

### 5.2. Resultado de generación

Cuando exista contexto suficiente deberá poder generarse una Notificacion.

La generación deberá permitir conservar, cuando corresponda:

* origen funcional;
* clasificación mediante `Tipo`;
* contenido;
* Plantilla utilizada;
* destinatarios;
* y demás contexto necesario.

La generación no deberá implicar que la comunicación haya sido enviada.

---

### 5.3. Resultado de materialización por destinatario

Cada destinatario deberá disponer de su propio `NotificacionDestinatario`.

Esta materialización deberá permitir conservar individualmente:

* destinatario;
* canal efectivo;
* destino utilizado;
* estado de comunicación clasificado mediante `Tipo`;
* Fechas;
* intentos;
* errores;
* reintentos;
* resultado de comunicación vigente o consolidado clasificado mediante `Tipo` cuando resulte aplicable;
* y demás información propia de la comunicación individual.

Una misma Notificacion podrá producir resultados distintos para cada destinatario.

El estado y el Resultado de la comunicación son nociones funcionales mantenidas en `NotificacionDestinatario`. Sus valores concretos deberán clasificarse mediante `Tipo`; no constituyen por sí mismos clases conceptuales independientes. El valor vigente o consolidado no deberá sobrescribir el histórico funcional de intentos, errores, reintentos y Resultados anteriores.

---

### 5.4. Resultado de programación

Cuando la comunicación deba producirse en el futuro deberá poder conservarse como programada.

La programación podrá depender de:

* Fecha;
* EventoCalendario;
* Recordatorio;
* Configuracion;
* u otra condición temporal.

Podrán conservarse Fechas como:

* generación prevista;
* envío previsto;
* fecha límite;
* cancelación prevista;
* u otros momentos relevantes.

La programación no deberá considerarse envío efectivo.

---

### 5.5. Resultado de revisión de una Notificacion pendiente

Cuando cambie el hecho de origen deberá poder revisarse la Notificacion pendiente.

La revisión podrá determinar que:

* continúa siendo válida;
* necesita actualizarse;
* debe reprogramarse;
* debe cancelarse;
* o requiere una nueva comunicación.

El cambio de origen no deberá modificar automáticamente comunicaciones ya realizadas.

---

### 5.6. Resultado de selección de canal

Antes de realizar una comunicación deberá determinarse el canal efectivo aplicable a cada destinatario.

La selección deberá considerar:

* disponibilidad técnica;
* datos de contacto;
* PreferenciaComunicacion;
* restricciones;
* Tipo de comunicación;
* obligatoriedad;
* Configuracion;
* y demás reglas aplicables.

La existencia de un dato de contacto no deberá implicar automáticamente autorización de uso.

---

### 5.7. Resultado de intento

Cada intento de comunicación deberá poder conservarse cuando resulte funcionalmente relevante.

Podrá producir:

* entrega;
* error;
* destino inválido;
* canal no disponible;
* rechazo;
* ausencia de respuesta;
* u otro Resultado.

Un intento fallido no deberá considerarse una entrega correcta.

---

### 5.8. Resultado de entrega

Cuando la comunicación alcance correctamente el destino correspondiente deberá poder conservarse la entrega.

Podrán resultar relevantes:

* Fecha de entrega;
* canal efectivo;
* destino utilizado;
* Resultado;
* confirmación técnica;
* y demás información.

La entrega no deberá implicar automáticamente lectura o comprensión.

---

### 5.9. Resultado de lectura

Cuando el canal permita conocer que una comunicación ha sido leída y dicha información resulte funcionalmente relevante deberá poder conservarse la lectura.

Lectura y entrega deberán mantenerse diferenciadas.

Por tanto:

**entrega**

no equivale necesariamente a

**lectura**.

---

### 5.10. Resultado de confirmación

Cuando una comunicación requiera confirmación y esta sea conocida deberá poder conservarse.

La confirmación deberá mantenerse diferenciada de:

* generación;
* envío;
* entrega;
* y lectura.

No toda comunicación deberá requerir confirmación.

---

### 5.11. Resultado de fallo

Cuando una comunicación no pueda completarse deberá poder conservarse dicha situación.

Podrán existir causas como:

* contacto inexistente;
* destino inválido;
* canal no disponible;
* error de envío;
* Plantilla no válida;
* u otra incidencia.

El fallo no deberá eliminar la Notificacion.

---

### 5.12. Resultado de reintento

Cuando resulte necesario podrá realizarse un nuevo intento de comunicación.

Deberá conservarse suficiente trazabilidad para diferenciar:

* intento inicial;
* errores;
* reintentos;
* cambios de canal;
* cambios de destino cuando correspondan;
* y Resultado final.

Cuando existan varios destinatarios los reintentos deberán gestionarse individualmente mediante `NotificacionDestinatario`.

---

### 5.13. Resultado parcial

Una Notificacion con varios destinatarios podrá producir un Resultado parcial.

Podrá ocurrir cuando:

* algunos destinatarios reciban correctamente la comunicación;
* otros fallen;
* otros permanezcan pendientes;
* otros necesiten reintento;
* o existan Resultados diferentes.

No deberá considerarse que la Notificacion completa ha fracasado únicamente porque falle uno de sus destinatarios.

---

### 5.14. Resultado de ausencia de canal permitido

Cuando ningún canal permitido resulte disponible deberá poder identificarse dicha situación.

No deberá utilizarse automáticamente un canal excluido únicamente porque no exista otra alternativa.

La situación deberá tratarse conforme a las reglas aplicables.

---

### 5.15. Resultado de cancelación

Una Notificacion pendiente o programada podrá cancelarse cuando deje de resultar válida.

La cancelación podrá derivarse de:

* modificación del hecho de origen;
* desaparición de la necesidad;
* cambio de planificación;
* decisión funcional;
* u otra causa.

La cancelación no deberá borrar el histórico previo cuando resulte relevante.

---

### 5.16. Resultado de actualización

Cuando una Notificacion pendiente siga siendo necesaria pero su contexto haya cambiado podrá actualizarse cuando las reglas lo permitan.

Podrán cambiar:

* contenido;
* Fecha;
* destinatario;
* canal previsto;
* prioridad;
* u otras condiciones.

La actualización deberá mantenerse diferenciada de comunicaciones ya realizadas.

---

### 5.17. Resultado histórico

Una vez realizada una comunicación deberá poder interpretarse posteriormente:

* qué se comunicó;
* por qué;
* a quién;
* por qué canal;
* a qué destino concreto;
* cuándo;
* cuántos intentos se realizaron;
* qué errores ocurrieron;
* qué reintentos fueron necesarios;
* y cuál fue el Resultado.

Los cambios posteriores en datos de contacto, preferencias, Plantilla o Configuracion no deberán modificar esta interpretación histórica.

---

### 5.18. Consecuencias sobre el proceso de origen

`PRC-014` podrá proporcionar al proceso originador información sobre el Resultado de la comunicación cuando resulte necesario.

Sin embargo, no deberá modificar automáticamente el hecho de origen.

Por ejemplo:

* fallo de comunicación no equivale a cancelación de actividad;
* falta de lectura no equivale a invalidez de una acreditación;
* ausencia de entrega no equivale a inexistencia de un Desplazamiento;
* y confirmación de comunicación no equivale a aceptación funcional del hecho comunicado salvo regla específica.

---

### 5.19. Criterio de resultado

El Resultado de `PRC-014` deberá interpretarse conforme al siguiente principio:

**la comunicación debe conservarse individualmente por destinatario, distinguiendo generación, programación, intento, entrega, lectura, confirmación, error, reintento y Resultado final.**

Por tanto:

* generación no equivale a envío;
* envío no equivale a entrega;
* entrega no equivale a lectura;
* lectura no equivale necesariamente a confirmación;
* intento fallido no equivale a entrega;
* Resultado de un destinatario no equivale a Resultado de todos;
* y el Resultado de la comunicación no sustituye el hecho funcional comunicado.

---

## 6. Participantes

### 6.1. Criterio general

Los participantes de `PRC-014` deberán interpretarse funcionalmente.

Un elemento podrá participar como:

* origen;
* destinatario;
* titular de un dato de contacto;
* emisor funcional;
* Usuario que realiza una actuación;
* organismo;
* Empresa;
* Centro;
* u otro papel admitido.

Cada participante deberá conservar su naturaleza propia.

La participación en una comunicación no deberá crear automáticamente una nueva identidad dentro del dominio.

---

### 6.2. Origen funcional

El origen funcional representa el hecho o elemento que genera la necesidad de comunicación.

Podrá corresponder, entre otros, a:

* Acta;
* AlumnoActa;
* ActaPractica;
* TituloConvocatoriaExamen;
* Desplazamiento;
* EventoCalendario;
* Fecha;
* acreditación;
* obligación económica;
* Pago;
* u otro concepto.

La Notificacion deberá poder conservar su relación con el origen cuando resulte necesaria para interpretarla. `RN-NOT-001` establece expresamente esta posibilidad.

---

### 6.3. Destinatario

El destinatario representa el sujeto o entidad a quien debe dirigirse la comunicación.

Podrá corresponder a:

* Persona;
* Usuario;
* Empresa;
* Centro;
* u otro concepto admitido.

Cada `NotificacionDestinatario` deberá identificar un único destinatario.

---

### 6.4. Persona

Una Persona podrá participar como destinatario de comunicaciones.

Sus datos personales y de contacto deberán mantenerse diferenciados de la Notificacion.

Una Persona podrá disponer de:

* múltiples Email;
* múltiples Telefonos;
* cero o una `PreferenciaComunicacion` materializada, capaz de contener las particularizaciones personales aplicables;
* distintos canales admitidos;
* y diferentes restricciones.

La existencia de Usuario asociado no deberá determinar automáticamente el canal de comunicación.

---

### 6.5. Usuario y participación del Gestor

Usuario podrá intervenir como destinatario cuando el dominio lo permita y como identidad de acceso de una actuación protegida. Como actor funcional conserva la revisión, actualización o cancelación autorizadas de Notificaciones pendientes y la determinación o consulta de resultados dentro de los límites establecidos por la gestión.

Gestor es el actor funcional responsable de generar y programar Notificaciones, realizar intentos, determinar la procedencia de reintentos y registrar información posterior. Mantiene las preferencias en el alcance actual; la autogestión de preferencias propias por Persona mediante Usuario podrá habilitarse por Empresa y requiere autorización específica. Delimita los mensajes y las indicaciones de ejecución automática. Ambos papeles conservan su autorización específica; no se establece permiso universal ni se identifica Persona con Usuario.

La autorización técnica para operar sobre Notificaciones permanece separada de las preferencias de comunicación de la Persona.

---

### 6.6. Empresa

Una Empresa podrá ser destinataria o contexto de una comunicación cuando resulte funcionalmente aplicable.

Cuando la Configuracion de la Empresa determine reglas de comunicación deberá aplicarse el mecanismo general de Configuracion correspondiente.

La condición de Empresa no deberá implicar por sí sola un canal concreto.

---

### 6.7. Centro

Un Centro podrá actuar como destinatario o contexto funcional de una Notificacion cuando resulte necesario.

El Centro deberá mantenerse como concepto propio.

No deberá utilizarse como sustituto genérico de Persona, Empresa o lugar.

---

### 6.8. Notificacion

`Notificacion` representa la comunicación funcional generada.

Podrá relacionarse con:

* origen;
* Tipo;
* PlantillaNotificacion;
* programación;
* Fechas;
* y uno o varios `NotificacionDestinatario`.

La Notificacion deberá mantenerse diferenciada de su ejecución individual.

---

### 6.9. NotificacionDestinatario

`NotificacionDestinatario` constituye el contexto individual de comunicación para un destinatario.

Deberá conservar suficiente información para interpretar:

* destinatario;
* canal efectivo;
* destino utilizado;
* Estado de entrega;
* Fechas;
* lectura;
* confirmación;
* errores;
* intentos;
* reintentos;
* Resultado;
* y demás información propia del envío.

`EventoCalendario` y `Auditoria` no deberán sustituir `NotificacionDestinatario`.

---

### 6.10. PlantillaNotificacion

`PlantillaNotificacion` podrá participar como definición reutilizable utilizada para generar el contenido de una Notificacion.

La Plantilla deberá conservar identidad propia.

Su modificación posterior no deberá alterar automáticamente las Notificaciones ya generadas.

---

### 6.11. PreferenciaComunicacion

`PreferenciaComunicacion` representa las preferencias, autorizaciones o restricciones de una Persona respecto de determinadas comunicaciones.

Podrá influir en:

* canal permitido;
* canal preferente;
* canal excluido;
* horario;
* prioridad;
* aceptación de comunicaciones opcionales;
* y demás condiciones.

La preferencia no deberá confundirse con el canal efectivo.

---

### 6.12. Email

Email podrá constituir un dato de contacto utilizable como destino para determinados canales.

La existencia de Email no deberá implicar automáticamente autorización para su uso.

Cuando sea utilizado efectivamente deberá poder conservarse el destino concreto correspondiente.

---

### 6.13. Telefono

Telefono podrá constituir un dato de contacto utilizable para:

* llamada;
* SMS;
* mensajería;
* u otros canales compatibles.

La existencia de Telefono no deberá implicar automáticamente autorización de uso.

---

### 6.14. Canal de comunicación

El canal representa el medio mediante el que puede realizarse la comunicación.

Podrán existir:

* correo electrónico;
* llamada telefónica;
* SMS;
* mensajería;
* comunicación interna;
* correo postal;
* u otros canales.

Deberán mantenerse diferenciados:

* canal disponible;
* canal permitido;
* canal preferente;
* canal excluido;
* canal obligatorio;
* y canal efectivo.

---

### 6.15. Canal efectivo

El canal efectivo representa el medio finalmente seleccionado para un destinatario concreto.

Deberá determinarse dentro del contexto de `NotificacionDestinatario`.

La selección deberá considerar las condiciones aplicables.

Un mismo destinatario podrá recibir distintas Notificaciones mediante canales diferentes.

---

### 6.16. Destino utilizado

El destino utilizado representa la dirección, número, cuenta o referencia concreta empleada en el intento de comunicación.

Deberá mantenerse diferenciado del destinatario y del canal.

Por ejemplo:

* Persona → destinatario;
* correo electrónico → canal;
* dirección concreta de Email → destino utilizado.

---

### 6.17. Participantes múltiples

Una misma Notificacion podrá involucrar múltiples destinatarios.

Cada destinatario deberá disponer de su propio contexto individual.

No deberán compartirse automáticamente entre destinatarios:

* canal efectivo;
* destino utilizado;
* intentos;
* errores;
* Fechas;
* ni Resultado.

---

### 6.18. Cambios de participantes

Antes de realizar una comunicación pendiente podrán producirse cambios en:

* destinatarios;
* datos de contacto;
* preferencias;
* canales;
* o contexto de origen.

Los cambios deberán revisarse antes del envío.

No deberán modificar retroactivamente las comunicaciones ya realizadas.

---

### 6.19. Participantes previstos y efectivos

Cuando resulte funcionalmente necesario deberá poder distinguirse:

* destinatario previsto;
* destinatario finalmente comunicado;
* canal previsto individual, cuando resulte necesario conservarlo;
* canal efectivo;
* destino previsto;
* y destino utilizado.

La previsión no deberá sustituir el hecho efectivo.

El canal previsto, cuando se conserve, pertenecerá al contexto individual de `NotificacionDestinatario`; `Notificacion` no impondrá un canal común a todos sus destinatarios. `PlantillaNotificacion` podrá aportar un canal sugerido, pero este no obligará a que coincida con el previsto ni con el efectivo. Los tres valores se clasificarán mediante `Tipo` cuando existan.

---

### 6.20. Principio de participación

La participación en `PRC-014` deberá interpretarse conforme al siguiente principio:

**cada participante conserva su identidad propia y `NotificacionDestinatario` concentra el contexto individual necesario para saber cómo se intentó comunicar una Notificacion a un destinatario concreto.**

Por tanto:

* Persona no equivale a Usuario;
* destinatario no equivale a destino utilizado;
* Notificacion no equivale a NotificacionDestinatario;
* canal disponible no equivale a canal efectivo;
* PreferenciaComunicacion no equivale a canal efectivo;
* Email o Telefono no implican autorización automática;
* y el Resultado deberá mantenerse individualizado por destinatario.

---

## 7. Información y conceptos implicados

### 7.1. Notificacion

`Notificacion` representa la comunicación funcional generada como consecuencia de un hecho o elemento del dominio.

Deberá poder conservar, cuando corresponda:

* origen funcional;
* clasificación mediante `Tipo`;
* Plantilla utilizada;
* contenido;
* programación;
* Fechas;
* destinatarios;
* y demás contexto necesario.

La Notificacion deberá mantenerse diferenciada de:

* hecho funcional de origen;
* `NotificacionDestinatario`;
* PlantillaNotificacion;
* PreferenciaComunicacion;
* EventoCalendario;
* Auditoria;
* y Resultado individual de comunicación.

---

### 7.2. Origen de Notificacion

El origen de Notificacion representa el hecho, elemento o contexto funcional que genera la necesidad de comunicación.

Podrá corresponder, entre otros, a:

* Acta;
* AlumnoActa;
* ActaPractica;
* TituloConvocatoriaExamen;
* Desplazamiento;
* EventoCalendario;
* Fecha;
* acreditación;
* obligación económica;
* Pago;
* cambio de situación;
* u otro hecho funcional.

Cuando resulte necesario para interpretar la comunicación deberá poder conservarse la relación entre Notificacion y su origen.

La relación no deberá implicar que la Notificacion sustituya al hecho comunicado.

`RN-NOT-001` establece expresamente que la Notificacion debe poder mantener su origen cuando dicha relación resulte necesaria para interpretar la comunicación.

---

### 7.3. NotificacionDestinatario

`NotificacionDestinatario` representa la materialización individual de una Notificacion para un destinatario concreto.

Cada `NotificacionDestinatario` deberá identificar un único destinatario.

Deberá permitir conservar, cuando corresponda:

* destinatario;
* canal efectivo;
* destino utilizado;
* Estado de entrega;
* Fechas;
* lectura;
* confirmación;
* errores;
* intentos;
* reintentos;
* Resultado;
* observaciones;
* y demás información propia del envío.

Una misma Notificacion podrá disponer de varios `NotificacionDestinatario`.

Cada uno podrá producir un Resultado distinto.

---

### 7.4. Destinatario

Destinatario representa el sujeto o entidad a quien se dirige la comunicación.

Podrá corresponder, según el contexto, a:

* Persona;
* Usuario;
* Empresa;
* Centro;
* u otro destinatario admitido.

El destinatario deberá mantenerse diferenciado de:

* dato de contacto;
* canal;
* destino utilizado;
* y `NotificacionDestinatario`.

---

### 7.5. Persona

Persona podrá ser destinataria de comunicaciones y disponer de información necesaria para determinar cómo comunicarse con ella.

Podrá relacionarse con:

* Email;
* Telefono;
* PreferenciaComunicacion;
* Usuario;
* y otros elementos de contacto.

La existencia de Usuario no deberá determinar automáticamente:

* canal;
* destino;
* preferencia;
* ni autorización para comunicar.

Las preferencias deberán mantenerse asociadas a la Persona o al contexto funcional correspondiente.

---

### 7.6. Usuario

Usuario representa la identidad de acceso utilizada para realizar operaciones autorizadas. Puede ser destinatario cuando corresponda y aportar la identidad técnica necesaria para la autorización y la Auditoria.

La identidad de acceso del Gestor no sustituye su papel funcional. Las actuaciones funcionales atribuidas a Usuario se limitan a revisión, actualización o cancelación de Notificaciones pendientes y determinación o consulta de resultados bajo autorización y condiciones de gestión. No habilitan acceso general a Persona ni delimitación libre de mensajes o destinatarios. Adicionalmente, la Empresa podrá habilitar la autogestión de preferencias propias mediante Usuario autorizado y vinculado a la Persona, según §2.5.

Usuario, Persona y Gestor se mantienen diferenciados.

---

### 7.7. Empresa

Empresa podrá actuar:

* como destinatario;
* como contexto funcional;
* o como contexto del que derive Configuracion aplicable.

La Configuracion asociada a Empresa podrá influir en la determinación del canal efectivo cuando corresponda.

La condición de Empresa no deberá determinar automáticamente un canal o destino.

---

### 7.8. Centro

Centro podrá actuar como destinatario o contexto funcional de una comunicación.

La relación con Centro deberá mantenerse diferenciada de:

* Empresa;
* Persona;
* Usuario;
* y lugar físico.

Centro no deberá utilizarse como concepto genérico para cualquier destinatario.

---

### 7.9. Canal de comunicación

Canal de comunicación representa el medio mediante el que puede realizarse una comunicación.

Podrán existir, entre otros:

* correo electrónico;
* llamada telefónica;
* SMS;
* mensajería;
* comunicación interna;
* correo postal;
* y otros canales admitidos.

Los canales deberán clasificarse mediante `Tipo` cuando corresponda.

---

### 7.10. Canal técnicamente disponible

Canal técnicamente disponible representa un medio que el sistema puede utilizar desde el punto de vista técnico.

La disponibilidad técnica no deberá implicar:

* autorización;
* preferencia;
* aplicabilidad;
* ni selección efectiva.

Por tanto:

**canal disponible**

no equivale a

**canal permitido**.

---

### 7.11. Canal permitido

Canal permitido representa un medio cuyo uso resulta admisible conforme a:

* preferencias;
* autorizaciones;
* restricciones;
* obligatoriedad;
* Configuracion;
* y demás reglas aplicables.

La existencia de un canal permitido no deberá implicar que sea el finalmente utilizado.

---

### 7.12. Canal preferente

Canal preferente representa el medio que debería priorizarse cuando:

* resulte disponible;
* resulte permitido;
* y no exista otra regla de mayor prioridad.

La preferencia no deberá considerarse obligación absoluta.

---

### 7.13. Canal excluido

Canal excluido representa un medio cuya utilización no se encuentra permitida dentro del contexto correspondiente.

Un canal excluido no deberá utilizarse únicamente porque:

* no exista otro canal;
* exista un dato de contacto;
* o resulte técnicamente disponible.

Solo podrá utilizarse cuando exista una obligación superior o regla aplicable que permita o exija expresamente otra actuación.

---

### 7.14. Canal obligatorio

Canal obligatorio representa un medio cuya utilización venga impuesta por una regla:

* normativa;
* administrativa;
* funcional;
* o de otro tipo.

La obligatoriedad deberá mantenerse diferenciada de la preferencia personal.

---

### 7.15. Canal efectivo

Canal efectivo representa el medio finalmente seleccionado para comunicar una Notificacion a un destinatario concreto.

Su selección deberá considerar, cuando corresponda:

* canales técnicamente disponibles;
* datos de contacto;
* PreferenciaComunicacion;
* restricciones;
* Tipo de comunicación;
* obligatoriedad;
* Configuracion;
* y demás reglas aplicables.

El canal efectivo deberá conservarse en `NotificacionDestinatario` cuando resulte necesario para la trazabilidad.

---

### 7.16. Destino utilizado

Destino utilizado representa el dato concreto empleado para realizar la comunicación.

Podrá corresponder a:

* dirección de Email;
* número de Telefono;
* dirección postal;
* identificador de mensajería;
* cuenta interna;
* u otro destino admitido.

Deberá mantenerse diferenciado de:

* destinatario;
* canal;
* y dato de contacto general.

---

### 7.17. Email

Email representa un dato de contacto que puede utilizarse como destino para determinados canales.

Una Persona podrá disponer de varios Email.

La existencia de Email no deberá implicar automáticamente:

* canal permitido;
* canal preferente;
* ni autorización de uso.

---

### 7.18. Telefono

Telefono representa un dato de contacto que puede utilizarse con canales compatibles.

Una Persona podrá disponer de varios Telefonos.

La existencia de Telefono no deberá implicar automáticamente que pueda utilizarse para:

* llamada;
* SMS;
* mensajería;
* u otro canal.

---

### 7.19. PreferenciaComunicacion

`PreferenciaComunicacion` representa el conjunto personal de preferencias, autorizaciones, restricciones y condiciones que determina cómo puede o prefiere una Persona recibir las distintas clases de comunicación.

Una Persona podrá disponer de cero o una PreferenciaComunicacion materializada. Su contenido podrá diferenciar por Tipo de comunicación los canales identificados mediante Tipo y conservar canales permitidos, preferentes o excluidos, horarios, prioridades, aceptación o rechazo de comunicaciones opcionales y demás condiciones personales.

Cuando no exista una particularización personal aplicable deberá utilizarse el valor efectivo correspondiente de Configuracion de la Empresa responsable. Cuando se materialice inicialmente, PreferenciaComunicacion podrá tomar como base los valores de dicha Configuracion y posteriormente ser modificada por la Persona o por un Usuario autorizado para crear o mantener su registro.

No será obligatorio conservar en la Persona valores idénticos a los valores por defecto de Empresa; podrán persistirse únicamente las particularizaciones personales necesarias. La decisión técnica de utilizar JSON u otra estructura compacta queda fuera de este proceso conceptual.

La preferencia personal no podrá habilitar por sí sola un canal o una comunicación automática deshabilitados por Configuracion ni contradecir una obligación superior.
---

### 7.20. PlantillaNotificacion

`PlantillaNotificacion` representa una definición reutilizable empleada como base para generar Notificaciones.

Podrá contener:

* estructura;
* contenido base;
* variables;
* clasificación;
* condiciones de utilización;
* u otros elementos.

Deberán mantenerse diferenciadas:

**PlantillaNotificacion**

y

**Notificacion concreta**.

La modificación posterior de la Plantilla no deberá alterar automáticamente el contenido histórico de Notificaciones ya generadas. `RN-NOT-007` establece expresamente esta frontera.

---

### 7.21. Tipo

`Tipo` podrá clasificar conceptos extensibles relacionados con la comunicación.

Podrá utilizarse, entre otros casos, para clasificar:

* Notificacion;
* canal;
* Fecha;
* Estado;
* preferencia;
* u otros conceptos admitidos.

La utilización de `Tipo` deberá respetar su papel central y jerárquico dentro del dominio.

---

### 7.22. Configuracion

Configuracion podrá establecer reglas generales aplicables a las comunicaciones.

Podrá influir en:

* canal;
* prioridad;
* obligatoriedad;
* programación;
* selección de Plantilla;
* comportamiento general;
* u otras condiciones admitidas.

La Configuracion deberá resolverse mediante el mecanismo general definido para Empresa y Configuracion general cuando corresponda.

Deberá mantenerse diferenciada de `PreferenciaComunicacion`, `PlantillaNotificacion` y Notificacion concreta.

---

### 7.23. Fecha

`Fecha` deberá representar los hechos temporales funcionales relacionados con la comunicación.

Podrán existir, entre otras:

* generación prevista;
* envío previsto;
* fecha límite;
* cancelación prevista;
* generación efectiva;
* intento;
* envío efectivo;
* entrega;
* lectura;
* confirmación;
* error;
* reintento;
* cancelación;
* u otros momentos relevantes.

Las Fechas deberán clasificarse mediante `Tipo`.

La programación temporal de Notificacion deberá utilizar Fechas funcionales cuando corresponda.

---

### 7.24. EventoCalendario

`EventoCalendario` podrá constituir una referencia temporal de la que derive la programación de una Notificacion.

También podrá representar coordinación operativa relacionada.

Sin embargo:

**EventoCalendario**

no equivale a

**Notificacion**.

Tampoco deberá sustituir `NotificacionDestinatario`.

---

### 7.25. Recordatorio

Recordatorio podrá actuar como condición temporal o funcional que origine una Notificacion.

Recordatorio deberá mantenerse diferenciado de:

* Notificacion;
* Fecha;
* EventoCalendario;
* y envío efectivo.

---

### 7.26. Programación

Programación representa la organización temporal prevista de la comunicación.

Podrá determinar:

* momento de generación;
* momento de envío;
* fecha límite;
* momento de revisión;
* o cancelación prevista.

Programación no deberá confundirse con la realización efectiva.

---

### 7.27. Intento

Intento representa una actuación concreta destinada a realizar la comunicación a un destinatario.

Podrá conservar:

* Fecha;
* canal efectivo;
* destino utilizado;
* Resultado;
* error;
* y demás contexto.

Un intento no deberá considerarse entrega automáticamente.

---

### 7.28. Reintento

Reintento representa un nuevo intento realizado después de otro anterior cuando resulte necesario.

Deberá poder distinguirse del intento inicial.

Podrá implicar:

* mismo canal;
* canal diferente;
* mismo destino;
* destino diferente;
* nueva Fecha;
* y Resultado distinto.

Los reintentos deberán gestionarse individualmente por `NotificacionDestinatario` cuando existan varios destinatarios.

---

### 7.29. Error

Error representa una circunstancia que impide o dificulta completar la comunicación.

Podrá corresponder a:

* contacto inexistente;
* destino inválido;
* canal no disponible;
* error técnico;
* Plantilla no válida;
* rechazo;
* u otra incidencia.

El error deberá poder relacionarse con el intento correspondiente cuando resulte necesario.

---

### 7.30. Estado de entrega

Estado podrá utilizarse para expresar la situación funcional de la comunicación individual.

Podrá representar, según el catálogo aplicable:

* pendiente;
* programada;
* enviada;
* entregada;
* fallida;
* cancelada;
* leída;
* confirmada;
* u otras situaciones.

Estado no deberá sustituir:

* Resultado;
* Fecha;
* intento;
* ni histórico.

---

### 7.31. Resultado

Resultado representa la consecuencia funcional obtenida en la comunicación a un destinatario.

Deberá mantenerse individualizado mediante `NotificacionDestinatario`.

Podrá depender de:

* entrega;
* fallo;
* lectura;
* confirmación;
* error;
* intentos;
* reintentos;
* y demás condiciones.

Una misma Notificacion podrá producir Resultados diferentes entre destinatarios.

---

### 7.32. Lectura

Lectura representa el conocimiento, cuando pueda determinarse, de que el destinatario ha accedido al contenido comunicado.

La lectura deberá mantenerse diferenciada de:

* envío;
* entrega;
* y confirmación.

No todos los canales permitirán conocerla.

---

### 7.33. Confirmación

Confirmación representa una constatación adicional de recepción, aceptación o respuesta cuando resulte aplicable.

No toda comunicación deberá disponer de confirmación.

La existencia de entrega no deberá implicar confirmación automática.

---

### 7.34. Auditoria

`Auditoria` podrá registrar quién o qué realizó una actuación relevante sobre la comunicación.

Podrá conservar acciones como:

* generación;
* modificación;
* cancelación;
* ejecución;
* u otras.

Sin embargo:

**Auditoria no sustituye NotificacionDestinatario**.

El histórico funcional de la comunicación deberá mantenerse mediante los conceptos propios del dominio.

---

### 7.35. Histórico funcional

El histórico funcional deberá permitir interpretar posteriormente:

* origen;
* contenido;
* Plantilla cuando corresponda;
* destinatario;
* canal efectivo;
* destino utilizado;
* Fechas;
* intentos;
* errores;
* reintentos;
* lectura;
* confirmación;
* y Resultado.

Los cambios posteriores de datos relacionados no deberán reinterpretar la comunicación ya realizada.

---

### 7.36. Principio conceptual

Los conceptos implicados en `PRC-014` deberán interpretarse conforme al siguiente principio:

**Notificacion representa la comunicación funcional generada y NotificacionDestinatario conserva el contexto individual necesario para interpretar cómo se intentó comunicarla a cada destinatario y qué Resultado se obtuvo.**

Por tanto:

* origen no equivale a Notificacion;
* Notificacion no equivale a NotificacionDestinatario;
* destinatario no equivale a destino utilizado;
* Email o Telefono no equivalen a autorización;
* canal disponible no equivale a canal permitido;
* canal preferente no equivale necesariamente a canal efectivo;
* programación no equivale a envío;
* intento no equivale a entrega;
* entrega no equivale a lectura;
* lectura no equivale a confirmación;
* Estado no equivale a Resultado;
* y Auditoria no sustituye el histórico funcional.

---

## 8. Actividades principales

La preparación y delimitación de mensajes corresponde al Gestor autorizado: generación y programación de Notificaciones, realización de intentos, valoración de reintentos y registro de información posterior. Las actuaciones de Usuario para revisar, actualizar o cancelar Notificaciones pendientes y determinar o consultar resultados conservan su autorización específica y los límites establecidos por la gestión. No conceden acceso general a Persona ni facultad libre para redefinir contenido o destinatarios.

El Sistema puede ejecutar automáticamente actuaciones previstas por PlantillaNotificacion, Recordatorio y reglas vigentes según las indicaciones del Gestor. La ejecución automática no exige una solicitud manual por cada aviso autorizado; mantiene las comprobaciones de habilitación, condiciones, canal, destino y trazabilidad aplicables. Sistema no constituye un Actor externo de sí mismo. La evaluación favorable de un reintento no equivale a realizarlo, y la incertidumbre del resultado previo no autoriza por sí sola a repetir.

### 8.1. Identificar la necesidad de comunicación

Deberá identificarse el hecho funcional que puede requerir comunicación.

Podrá tratarse de:

* creación;
* modificación;
* confirmación;
* reprogramación;
* cancelación;
* Resultado;
* incidencia;
* obligación;
* vencimiento;
* acreditación;
* Desplazamiento;
* u otro hecho.

No todo hecho deberá generar automáticamente una Notificacion.

---

### 8.2. Identificar el origen funcional

Cuando resulte necesario deberá relacionarse la comunicación con el hecho que la origina.

La relación deberá permitir interpretar posteriormente:

* por qué se generó;
* qué situación comunicaba;
* y qué contexto le correspondía.

La Notificacion no deberá modificar el origen.

---

### 8.3. Determinar si la comunicación resulta necesaria

Deberá comprobarse si el hecho necesita comunicación conforme a:

* reglas;
* obligatoriedad;
* Configuracion;
* contexto;
* preferencias;
* y demás condiciones aplicables.

La existencia de una Plantilla no deberá implicar automáticamente la necesidad de comunicar.

---

### 8.4. Determinar el Tipo de comunicación

Toda `Notificacion` deberá clasificarse mediante exactamente un `Tipo` como `tipoComunicacion`. Esta clasificación deberá conservarse en la propia Notificacion y no derivarse retrospectivamente de una PlantillaNotificacion que pueda modificarse después.

La clasificación podrá influir en:

* Plantilla;
* destinatarios;
* canales;
* preferencias;
* obligatoriedad;
* prioridad;
* y demás reglas.

---

### 8.5. Seleccionar la PlantillaNotificacion cuando corresponda

Cuando exista una Plantilla aplicable deberá determinarse cuál debe utilizarse.

La selección deberá considerar el contexto correspondiente.

La inexistencia de Plantilla no deberá impedir necesariamente toda comunicación salvo que una regla funcional exija expresamente su utilización.

---

### 8.6. Generar la Notificacion

Deberá generarse la Notificacion concreta conservando suficiente contexto sobre:

* origen;
* Tipo;
* contenido;
* Plantilla cuando corresponda;
* programación;
* y demás información necesaria.

La generación no deberá implicar envío.

---

### 8.7. Identificar los destinatarios

Deberá determinarse qué sujetos o entidades necesitan recibir la comunicación.

Podrán corresponder a:

* Persona;
* Usuario;
* Empresa;
* Centro;
* u otros destinatarios admitidos.

La selección deberá depender del hecho funcional y de las reglas aplicables.

---

### 8.8. Materializar cada NotificacionDestinatario

Por cada destinatario deberá existir un `NotificacionDestinatario`.

Cada uno deberá mantener contexto independiente.

Desde su materialización, cada `NotificacionDestinatario` deberá disponer de un estado de comunicación vigente clasificado mediante exactamente un `Tipo`. Podrá existir todavía sin canal efectivo y sin resultado de comunicación. Cuando se resuelva el canal efectivo deberá quedar clasificado mediante exactamente un `Tipo`, y cuando exista un resultado vigente o consolidado deberá quedar igualmente clasificado mediante exactamente un `Tipo`. El canal efectivo deberá quedar resuelto antes de realizar la comunicación.

No deberán agruparse varios destinatarios en una única participación individual.

---

### 8.9. Identificar los datos de contacto disponibles

Para cada destinatario deberán identificarse los datos de contacto potencialmente utilizables.

Podrán existir:

* Email;
* Telefono;
* dirección;
* cuenta interna;
* identificador externo;
* u otros.

La existencia del dato deberá mantenerse diferenciada de la autorización para utilizarlo.

---

### 8.10. Consultar PreferenciaComunicacion

Cuando el destinatario sea una Persona deberá determinarse si existe una particularización personal aplicable al Tipo de comunicación y a las condiciones evaluadas.

Si existe, deberán considerarse los canales permitidos, preferentes o excluidos, horarios, prioridades, aceptación de comunicaciones opcionales y demás condiciones personales correspondientes.

Si no existe PreferenciaComunicacion o no existe una particularización personal aplicable, deberá utilizarse el valor efectivo correspondiente de Configuracion de la Empresa responsable. La ausencia de preferencia personal no deberá interpretarse como ausencia automática de comunicación.
---

### 8.11. Determinar la obligatoriedad

Deberá determinarse si la comunicación se encuentra sujeta a una obligación superior.

La obligatoriedad podrá afectar a:

* canal;
* destinatario;
* plazo;
* contenido;
* o demás condiciones.

No deberá presumirse obligatoriedad sin regla aplicable.

---

### 8.12. Resolver la Configuracion aplicable

Cuando Configuracion afecte a la comunicación deberá determinarse el valor efectivo correspondiente mediante la Configuracion asignada a la Empresa y el fallback a la Configuracion general `1` cuando corresponda.

La Configuracion podrá determinar, entre otros aspectos:

* si la comunicación automática está habilitada o deshabilitada cuando sea configurable;
* qué canales están habilitados para cada Tipo de comunicación;
* si existe uno o varios canales utilizables;
* el canal o prioridad por defecto;
* programación;
* prioridad general;
* comportamiento general;
* y otras condiciones admitidas.

Cuando exista una particularización personal aplicable en PreferenciaComunicacion deberá prevalecer sobre el valor por defecto de Empresa dentro de los límites permitidos. Cuando no exista, deberá aplicarse el valor efectivo de Configuracion.

Una preferencia personal no podrá habilitar por sí sola una funcionalidad o canal deshabilitados por Configuracion, y Configuracion no podrá sustituir una obligación superior ni reinterpretar comunicaciones históricas.
---

### 8.13. Determinar los canales técnicamente disponibles

Deberá comprobarse qué canales pueden utilizarse técnicamente.

La disponibilidad técnica podrá depender de:

* infraestructura;
* servicio disponible;
* dato de contacto;
* soporte del sistema;
* u otras condiciones.

La disponibilidad técnica no deberá considerarse autorización.

---

### 8.14. Determinar los canales permitidos

Deberá evaluarse qué canales son admisibles conforme a:

* PreferenciaComunicacion;
* restricciones;
* obligatoriedad;
* Configuracion;
* Tipo;
* y demás reglas.

---

### 8.15. Determinar el canal preferente

Cuando existan varios canales permitidos podrá determinarse cuál resulta preferente.

El canal preferente deberá utilizarse únicamente si:

* se encuentra disponible;
* resulta permitido;
* y no existe otra regla de mayor prioridad.

---

### 8.16. Determinar el canal efectivo

Antes de realizar la comunicación deberá seleccionarse el canal efectivo aplicable a cada `NotificacionDestinatario`.

La selección deberá considerar todos los elementos anteriores.

La inexistencia de otro canal permitido no deberá autorizar automáticamente un canal excluido.

---

### 8.17. Determinar el destino concreto

Una vez seleccionado el canal deberá determinarse el destino específico que se utilizará.

Podrá ser:

* Email concreto;
* Telefono concreto;
* dirección postal;
* cuenta;
* identificador;
* u otro destino.

El destino utilizado deberá poder conservarse históricamente.

---

### 8.18. Determinar la programación

Cuando la comunicación no deba realizarse inmediatamente deberá establecerse su programación.

Podrá derivarse de:

* Fecha;
* EventoCalendario;
* Recordatorio;
* Configuracion;
* regla funcional;
* u otra condición temporal.

---

### 8.19. Conservar las Fechas previstas

Cuando existan momentos previstos deberán representarse mediante `Fecha`.

Podrán conservarse:

* generación prevista;
* envío previsto;
* fecha límite;
* cancelación prevista;
* u otros hechos.

La programación no deberá confundirse con el envío efectivo.

---

### 8.20. Revisar el origen antes de ejecutar una comunicación pendiente

Antes de realizar una Notificacion pendiente o programada deberá poder comprobarse si el hecho de origen ha cambiado.

Cuando haya cambiado deberá determinarse si la Notificacion:

* continúa siendo válida;
* necesita actualizarse;
* debe reprogramarse;
* o debe cancelarse.

Esta revisión está expresamente contemplada por `RN-NOT-006`.

---

### 8.21. Actualizar la comunicación pendiente cuando proceda

Cuando la comunicación continúe siendo necesaria pero su contexto haya cambiado podrá actualizarse conforme a las reglas aplicables.

Podrán actualizarse:

* contenido;
* Fecha;
* destinatarios;
* programación;
* canal previsto;
* u otras condiciones.

No deberán modificarse comunicaciones históricas ya realizadas.

---

### 8.22. Cancelar una comunicación pendiente cuando proceda

Cuando desaparezca la necesidad o el hecho de origen invalide la comunicación pendiente deberá poder cancelarse.

La cancelación deberá conservarse cuando resulte funcionalmente relevante.

---

### 8.23. Preparar el intento de comunicación

Antes de realizar un intento deberá encontrarse determinado, cuando corresponda:

* destinatario;
* canal efectivo;
* destino concreto;
* contenido;
* Fecha;
* y demás condiciones necesarias.

---

### 8.24. Realizar el intento

Deberá realizarse el intento mediante el canal y destino seleccionados.

La realización deberá poder producir información sobre:

* envío;
* error;
* entrega;
* rechazo;
* u otra situación.

---

### 8.25. Conservar la Fecha del intento

Cuando el momento del intento tenga significado funcional deberá conservarse mediante `Fecha`.

La marca técnica de ejecución no deberá sustituir necesariamente esta Fecha funcional cuando ambos conceptos difieran.

---

### 8.26. Determinar el Resultado del intento

Deberá determinarse el Resultado de cada intento.

Podrá ser:

* correcto;
* fallido;
* destino inválido;
* canal no disponible;
* error;
* rechazo;
* u otro Resultado.

Un intento fallido no deberá interpretarse como entrega correcta.

---

### 8.27. Registrar el error cuando corresponda

Cuando un intento falle deberá poder conservarse la causa cuando resulte conocida y relevante.

Podrán existir:

* contacto inexistente;
* destino inválido;
* canal no disponible;
* error técnico;
* Plantilla no válida;
* u otras causas.

El fallo no deberá eliminar la Notificacion.

---

### 8.28. Determinar si procede un reintento

Cuando un intento falle deberá evaluarse si corresponde realizar un nuevo intento.

La decisión podrá depender de:

* causa del fallo;
* obligatoriedad;
* número de intentos;
* canal alternativo;
* destino alternativo;
* Fecha límite;
* Configuracion;
* y demás reglas.

---

### 8.29. Seleccionar canal o destino alternativo cuando proceda

Un reintento podrá utilizar:

* mismo canal y mismo destino;
* mismo canal y otro destino;
* otro canal;
* u otra combinación válida.

Cualquier cambio deberá conservarse cuando resulte necesario para interpretar la trazabilidad.

---

### 8.30. Realizar el reintento

El nuevo intento deberá mantenerse diferenciado de los anteriores.

Deberá poder conservar:

* Fecha;
* canal;
* destino;
* error;
* y Resultado.

---

### 8.31. Registrar la entrega

Cuando la comunicación alcance correctamente el destino deberá poder conservarse la entrega.

La entrega deberá diferenciarse de:

* envío;
* lectura;
* y confirmación.

---

### 8.32. Registrar la lectura

Cuando resulte conocida y funcionalmente relevante deberá poder conservarse la Fecha o situación de lectura.

No todos los canales permitirán conocerla.

---

### 8.33. Registrar la confirmación

Cuando una comunicación requiera confirmación y esta se produzca deberá poder conservarse.

La confirmación no deberá inferirse únicamente de la entrega.

---

### 8.34. Determinar el Resultado final individual

Al finalizar el recorrido de comunicación de un destinatario deberá poder determinarse su Resultado final.

Deberán considerarse:

* intentos;
* errores;
* reintentos;
* entrega;
* lectura;
* confirmación;
* y demás hechos.

---

### 8.35. Determinar el Resultado agregado cuando resulte necesario

Cuando una Notificacion tenga varios destinatarios podrá resultar necesario obtener una visión general.

Sin embargo, cualquier Resultado agregado deberá derivarse de los Resultados individuales sin eliminarlos ni sustituirlos.

Un fallo individual no deberá convertirse automáticamente en fallo total.

---

### 8.36. Conservar la Plantilla históricamente utilizada

Cuando la Notificacion haya sido generada a partir de `PlantillaNotificacion` deberá conservarse suficiente información para interpretar el contenido histórico.

La modificación posterior de la Plantilla no deberá modificar Notificaciones ya generadas.

---

### 8.37. Conservar el canal y destino utilizados

La trazabilidad deberá permitir determinar:

* canal efectivo;
* destino concreto;
* y Fechas

de la comunicación realizada.

Los cambios posteriores de Email, Telefono u otros datos no deberán reescribir el envío histórico.

---

### 8.38. Conservar las preferencias aplicables cuando resulte necesario

Cuando el Resultado o selección de canal necesite ser interpretado históricamente deberá conservarse contexto suficiente para conocer qué preferencias o restricciones resultaban aplicables.

No será necesario duplicar íntegramente `PreferenciaComunicacion` si otra forma de conservación permite reconstruir correctamente el contexto.

---

### 8.39. Conservar la Configuracion efectiva cuando resulte necesario

Cuando Configuracion haya influido materialmente en:

* canal;
* programación;
* obligatoriedad;
* prioridad;
* u otro aspecto,

deberá conservarse contexto suficiente para interpretar qué valores resultaban aplicables.

---

### 8.40. Comunicar el Resultado al proceso originador cuando corresponda

Cuando el proceso originador necesite conocer el resultado deberá poder recibir información sobre:

* entrega;
* fallo;
* pendiente;
* reintentos;
* lectura;
* confirmación;
* u otra situación.

El resultado de comunicación no deberá modificar automáticamente el hecho originador.

---

### 8.41. Conservar el histórico funcional

Una vez realizada o cancelada la comunicación deberá conservarse información suficiente para reconstruir:

* origen;
* contenido;
* destinatario;
* canal;
* destino;
* programación;
* intentos;
* errores;
* reintentos;
* Fechas;
* lectura;
* confirmación;
* y Resultado.

`NotificacionDestinatario` deberá constituir la base del histórico individual de comunicación.

---

### 8.42. Registrar Auditoria cuando corresponda

Las actuaciones relevantes podrán registrarse mediante `Auditoria`.

Podrán resultar auditables:

* generación;
* modificación;
* cancelación;
* intento;
* cambio manual;
* u otras operaciones.

Sin embargo, Auditoria no deberá sustituir el histórico funcional propio de la comunicación.

---

### 8.43. Principio de ejecución

Las actividades de `PRC-014` deberán interpretarse conforme al siguiente principio:

**gestionar una comunicación significa identificar su origen, generar la Notificacion, materializar cada destinatario, determinar canal y destino válidos, programar cuando resulte necesario, ejecutar y conservar cada intento y mantener individualmente el Resultado y el histórico de cada destinatario.**

Por tanto:

* origen no equivale a Notificacion;
* Notificacion no equivale a NotificacionDestinatario;
* existencia de contacto no equivale a autorización;
* canal disponible no equivale a canal efectivo;
* programación no equivale a ejecución;
* intento no equivale a entrega;
* entrega no equivale a lectura;
* lectura no equivale a confirmación;
* reintento no deberá borrar intento anterior;
* Resultado individual no deberá sustituirse por un agregado;
* y Auditoria no deberá sustituir el histórico funcional.

---

## 9. Decisiones y condiciones

Antes de permitir una actuación debe comprobarse su responsabilidad funcional, autorización y ámbito: Gestor para preparación y actuación sobre comunicaciones; Usuario para las actuaciones acotadas de revisión y resultados y, si la Empresa lo habilita y autoriza, autogestión de preferencias propias según §2.5. Una ejecución automática debe corresponder a reglas e indicaciones vigentes del Gestor y cumplir sus condiciones, sin atribuir a un Usuario una intervención manual ficticia.

### 9.1. Determinar si existe una necesidad real de comunicación

Antes de generar una Notificacion deberá determinarse si el hecho funcional realmente necesita ser comunicado.

La necesidad podrá depender de:

* reglas del proceso originador;
* Normativa;
* Configuracion;
* obligatoriedad;
* Tipo de comunicación;
* situación funcional;
* preferencias;
* destinatarios afectados;
* y demás condiciones aplicables.

La existencia de un hecho funcional no deberá implicar automáticamente una comunicación.

---

### 9.2. Determinar el origen funcional

Cuando resulte necesario para interpretar la comunicación deberá identificarse el hecho o elemento que la origina.

Podrá corresponder, entre otros, a:

* Acta;
* AlumnoActa;
* ActaPractica;
* TituloConvocatoriaExamen;
* Desplazamiento;
* EventoCalendario;
* Fecha;
* acreditación;
* obligación económica;
* Pago;
* u otro hecho funcional.

La Notificacion deberá conservar la relación necesaria con dicho origen.

No deberá sustituirlo.

---

### 9.3. Determinar si debe existir una única Notificacion o varias

Cuando un hecho funcional afecte a varias comunicaciones diferenciadas deberá determinarse si corresponde:

* una única Notificacion con varios destinatarios;
* varias Notificaciones;
* o una combinación de ambas.

La decisión deberá considerar, cuando corresponda:

* contenido;
* Tipo;
* destinatarios;
* programación;
* obligatoriedad;
* Plantilla;
* contexto;
* y demás diferencias funcionales.

No deberán fusionarse comunicaciones funcionalmente distintas únicamente porque tengan el mismo origen.

---

### 9.4. Determinar el Tipo de comunicación

Cuando la comunicación necesite clasificación deberá determinarse el `Tipo` aplicable.

El Tipo podrá influir en:

* Plantilla;
* destinatarios;
* canal;
* preferencias;
* obligatoriedad;
* prioridad;
* programación;
* y demás reglas.

No deberá utilizarse un Tipo genérico cuando el dominio requiera una clasificación más específica para aplicar correctamente las condiciones de comunicación.

---

### 9.5. Determinar los destinatarios

Deberá decidirse qué sujetos o entidades deben recibir la comunicación.

La selección podrá depender de:

* hecho de origen;
* participación;
* responsabilidad;
* relación con la actividad;
* obligación;
* Normativa;
* Configuracion;
* o demás reglas aplicables.

No deberá incluirse automáticamente a toda Persona relacionada con el hecho si la comunicación no le resulta aplicable.

---

### 9.6. Determinar si cada destinatario debe materializarse individualmente

Toda comunicación materializada deberá mantener un `NotificacionDestinatario` por destinatario.

Cada `NotificacionDestinatario` deberá identificar un único destinatario.

No deberán agruparse varios destinatarios en una única materialización individual cuando sea necesario conservar:

* canal;
* destino;
* intentos;
* errores;
* reintentos;
* Fechas;
* o Resultado

de forma independiente.

Esta individualización está expresamente exigida por `RN-NOT-002`.

---

### 9.7. Determinar los datos de contacto disponibles

Para cada destinatario deberá identificarse qué datos de contacto existen.

Podrán corresponder a:

* Email;
* Telefono;
* dirección postal;
* cuenta interna;
* identificador de mensajería;
* u otro dato admitido.

La existencia del dato no deberá implicar automáticamente autorización para utilizarlo.

---

### 9.8. Determinar los canales técnicamente disponibles

Deberá determinarse qué canales pueden utilizarse técnicamente en el momento de realizar la comunicación.

La disponibilidad técnica podrá depender de:

* servicio;
* infraestructura;
* dato de contacto;
* soporte del sistema;
* integración externa;
* u otra condición.

La disponibilidad técnica no deberá implicar que el canal resulte funcionalmente permitido.

---

### 9.9. Determinar la PreferenciaComunicacion aplicable

Cuando el destinatario sea una Persona deberá determinarse si dispone de PreferenciaComunicacion y si contiene una particularización aplicable al contexto de la comunicación.

La particularización podrá depender de:

* Tipo de comunicación;
* canal;
* horario;
* prioridad;
* carácter opcional;
* u otras circunstancias.

Cuando exista una particularización personal aplicable deberá utilizarse con preferencia sobre el valor por defecto de Empresa dentro de los límites permitidos.

Cuando no exista PreferenciaComunicacion o no exista una particularización personal aplicable deberá utilizarse el valor efectivo correspondiente de Configuracion de la Empresa responsable.
---

### 9.10. Determinar los canales permitidos

Deberá evaluarse qué canales pueden utilizarse conforme a:

* habilitación y canales definidos por la Configuracion efectiva de Empresa;
* PreferenciaComunicacion cuando exista una particularización personal aplicable;
* restricciones;
* Tipo de comunicación;
* obligatoriedad;
* disponibilidad técnica;
* datos de contacto;
* y demás reglas aplicables.

Cuando no exista preferencia personal aplicable deberá utilizarse el valor de Configuracion. Una preferencia personal no podrá habilitar un canal deshabilitado por Configuracion ni contradecir una obligación superior.

La mera existencia de Email, Telefono u otro contacto no deberá considerarse autorización automática. `RN-NOT-003` establece expresamente esta separación.
---

### 9.11. Determinar el canal preferente

Cuando existan varios canales permitidos deberá determinarse si alguno debe priorizarse.

La preferencia deberá considerarse únicamente cuando el canal:

* resulte disponible;
* resulte permitido;
* y no contradiga una regla de mayor prioridad.

El canal preferente no deberá considerarse automáticamente canal efectivo.

---

### 9.12. Determinar si existe un canal excluido

Cuando `PreferenciaComunicacion` o una regla aplicable excluya un canal deberá respetarse dicha exclusión salvo que exista una obligación superior que permita o exija expresamente otra actuación.

La inexistencia de alternativas no deberá considerarse por sí sola autorización para utilizar un canal excluido.

---

### 9.13. Determinar si existe un canal obligatorio

Cuando una regla superior exija un canal determinado deberá identificarse dicha obligatoriedad.

Podrá derivar de:

* Normativa;
* obligación administrativa;
* regla funcional;
* condición contractual;
* u otra fuente válida.

La obligatoriedad deberá mantenerse diferenciada de las preferencias del destinatario.

---

### 9.14. Determinar el canal efectivo

Antes de realizar la comunicación deberá seleccionarse el canal efectivo de cada `NotificacionDestinatario`.

La decisión deberá considerar conjuntamente:

* Configuracion efectiva de la Empresa y habilitación de comunicación automática;
* canales habilitados para el Tipo de comunicación;
* PreferenciaComunicacion cuando exista una particularización personal aplicable;
* valores por defecto de Configuracion cuando no exista dicha particularización;
* canales técnicamente disponibles;
* datos de contacto;
* restricciones;
* obligatoriedad;
* y demás reglas aplicables.

La preferencia personal prevalecerá sobre el valor por defecto dentro de los límites permitidos, sin poder habilitar por sí sola canales o funcionalidades deshabilitados ni contradecir una obligación superior.

La selección deberá poder conservarse cuando resulte necesaria para la trazabilidad.
---

### 9.15. Determinar el destino concreto

Una vez seleccionado el canal efectivo deberá determinarse qué destino específico puede utilizarse.

Podrá corresponder a:

* dirección de Email;
* número de Telefono;
* dirección postal;
* cuenta interna;
* identificador de mensajería;
* u otro destino.

El destino deberá pertenecer al destinatario o contexto correspondiente.

No deberá utilizarse un destino ajeno únicamente porque sea técnicamente válido.

---

### 9.16. Determinar la PlantillaNotificacion aplicable

Cuando la comunicación utilice Plantilla deberá determinarse cuál corresponde.

La decisión podrá considerar:

* Tipo;
* contexto;
* destinatario;
* idioma cuando el dominio lo admita;
* contenido requerido;
* obligatoriedad;
* Configuracion;
* y demás condiciones.

La Plantilla utilizada deberá permitir generar una Notificacion concreta sin convertir la Plantilla en la propia comunicación.

---

### 9.17. Determinar si el contenido puede generarse correctamente

Antes de realizar la comunicación deberá comprobarse que el contenido puede interpretarse correctamente.

Cuando falten datos necesarios para materializar una Plantilla deberá determinarse si:

* puede completarse;
* debe utilizarse otra Plantilla;
* debe generarse contenido alternativo admitido;
* o la comunicación no puede realizarse.

No deberán generarse contenidos funcionalmente engañosos para completar información inexistente.

---

### 9.18. Determinar si la comunicación debe realizarse inmediatamente o programarse

Deberá decidirse si la Notificacion:

* debe ejecutarse inmediatamente;
* debe quedar pendiente;
* o debe programarse para un momento futuro.

La decisión podrá depender de:

* Fecha;
* EventoCalendario;
* Recordatorio;
* Configuracion;
* regla funcional;
* horario permitido;
* Fecha límite;
* y demás condiciones.

---

### 9.19. Determinar la Fecha prevista

Cuando exista programación deberá determinarse la Fecha funcional aplicable.

Podrán existir:

* generación prevista;
* envío previsto;
* fecha límite;
* cancelación prevista;
* u otros momentos.

Las Fechas deberán representarse mediante `Fecha` y `Tipo`.

---

### 9.20. Determinar si el hecho de origen ha cambiado

Antes de ejecutar una Notificacion pendiente o programada deberá comprobarse, cuando corresponda, si el hecho originador ha cambiado.

Podrán cambiar:

* Fecha;
* lugar;
* Estado;
* destinatarios afectados;
* recursos;
* actividad;
* Resultado;
* o cualquier otra circunstancia relevante.

---

### 9.21. Determinar el efecto del cambio del origen

Cuando el hecho de origen cambie deberá decidirse si la Notificacion pendiente:

* continúa siendo válida;
* necesita actualizarse;
* debe reprogramarse;
* debe cancelarse;
* o debe sustituirse por otra comunicación.

`RN-NOT-006` establece expresamente esta revisión.

---

### 9.22. Determinar si una actualización conserva la misma Notificacion

Cuando cambie una comunicación pendiente deberá determinarse si el cambio representa:

* actualización de la misma Notificacion;
* o generación de una nueva Notificacion.

La decisión deberá depender del significado funcional del cambio.

No deberán fusionarse acontecimientos distintos únicamente para reducir el número de Notificaciones.

---

### 9.23. Determinar si procede cancelar una Notificacion pendiente

Una Notificacion pendiente podrá cancelarse cuando:

* desaparezca la necesidad;
* cambie el hecho de origen;
* deje de ser aplicable;
* venza su utilidad;
* o exista otra causa válida.

La cancelación deberá conservarse cuando resulte relevante.

---

### 9.24. Determinar si puede realizarse el intento

Antes del intento deberá comprobarse que existe:

* destinatario válido;
* canal efectivo;
* destino concreto;
* contenido;
* y demás condiciones necesarias.

Cuando falte alguna condición obligatoria no deberá registrarse ficticiamente un intento realizado.

---

### 9.25. Determinar el Resultado del intento

Tras cada intento deberá determinarse su Resultado.

Podrá corresponder a:

* envío realizado;
* entrega;
* error;
* destino inválido;
* canal no disponible;
* rechazo;
* u otra situación.

Un intento fallido no deberá interpretarse como entrega.

---

### 9.26. Determinar si existe entrega

La entrega deberá considerarse únicamente cuando exista información suficiente para afirmar que la comunicación alcanzó correctamente el destino según el canal utilizado.

No deberá deducirse exclusivamente de:

* generación;
* programación;
* inicio de intento;
* ni ausencia de error conocido.

---

### 9.27. Determinar si existe lectura

Cuando el canal permita conocerla deberá decidirse si existe evidencia suficiente de lectura.

La entrega no deberá implicar lectura automática.

---

### 9.28. Determinar si existe confirmación

Cuando la comunicación requiera confirmación deberá determinarse si esta ha ocurrido.

La confirmación deberá mantenerse diferenciada de:

* entrega;
* lectura;
* y respuesta general.

No deberá inventarse confirmación cuando el canal no permita conocerla.

---

### 9.29. Determinar si procede un reintento

Después de un fallo deberá determinarse si resulta necesario o permitido un reintento.

La decisión podrá depender de:

* causa del error;
* obligatoriedad;
* Fecha límite;
* número de intentos;
* existencia de canal alternativo;
* existencia de destino alternativo;
* Configuracion;
* y demás reglas aplicables.

---

### 9.30. Determinar el canal del reintento

Cuando proceda un reintento deberá decidirse si se utiliza:

* mismo canal;
* otro canal permitido;
* canal preferente alternativo;
* o canal obligatorio.

La selección deberá volver a respetar todas las reglas aplicables.

Un fallo previo no deberá autorizar automáticamente un canal excluido.

---

### 9.31. Determinar el destino del reintento

El reintento podrá utilizar:

* mismo destino;
* u otro destino válido

cuando las reglas lo permitan.

El nuevo destino deberá poder conservarse sin borrar el utilizado anteriormente.

---

### 9.32. Determinar cuándo detener los reintentos

Deberá poder determinarse cuándo no procede realizar nuevos intentos.

Podrá depender de:

* entrega correcta;
* confirmación;
* Fecha límite;
* número máximo de intentos;
* cancelación;
* inexistencia de canales válidos;
* desaparición de la necesidad;
* u otra regla aplicable.

`PRC-014` no deberá inventar un número universal de reintentos si la documentación no establece uno.

---

### 9.33. Determinar el Resultado final individual

Deberá establecerse el Resultado final de cada `NotificacionDestinatario` cuando el recorrido correspondiente haya concluido.

El Resultado deberá considerar:

* canal;
* destino;
* intentos;
* errores;
* reintentos;
* entrega;
* lectura;
* confirmación;
* y demás hechos.

---

### 9.34. Determinar si existe un Resultado agregado

Cuando una Notificacion tenga varios destinatarios podrá resultar necesario expresar una situación general.

Cualquier Resultado agregado deberá derivarse de los resultados individuales.

No deberá sustituirlos.

No deberá considerarse automáticamente:

* éxito total porque uno recibió la comunicación;
* ni fallo total porque uno no la recibió.

---

### 9.35. Determinar qué información debe conservarse históricamente

Deberá conservarse suficiente información para interpretar cada comunicación individual.

Podrá incluir:

* destinatario;
* canal efectivo;
* destino utilizado;
* Fechas;
* Estado de entrega;
* lectura;
* confirmación;
* errores;
* intentos;
* reintentos;
* Resultado;
* y demás contexto necesario.

La información histórica deberá permanecer interpretable aunque posteriormente cambien datos de contacto, preferencias o reglas.

---

### 9.36. Determinar si debe conservarse el contenido generado

Cuando resulte necesario para interpretar qué se comunicó deberá conservarse suficiente información sobre el contenido efectivo de la Notificacion.

La modificación posterior de `PlantillaNotificacion` no deberá modificar automáticamente dicho contenido histórico.

`RN-NOT-007` establece expresamente esta separación.

---

### 9.37. Determinar si debe conservarse el contexto de PreferenciaComunicacion

Cuando la selección histórica del canal necesite ser justificable deberá conservarse información suficiente para interpretar qué preferencias o restricciones resultaban aplicables.

No deberá ser necesario duplicar íntegramente todas las preferencias cuando otro mecanismo permita reconstruir correctamente el contexto.

---

### 9.38. Determinar si debe conservarse Configuracion efectiva

Cuando Configuracion haya influido materialmente en:

* canal;
* prioridad;
* programación;
* obligatoriedad;
* u otra decisión,

deberá conservarse contexto suficiente para interpretar qué valor resultaba aplicable.

Los cambios posteriores no deberán reinterpretar automáticamente comunicaciones anteriores.

---

### 9.39. Determinar el efecto de una modificación posterior del dato de contacto

Cuando un Email, Telefono u otro dato cambie después de una comunicación:

* podrá afectar a futuras comunicaciones;
* pero no deberá modificar el destino histórico utilizado.

La comunicación realizada deberá continuar indicando dónde se intentó comunicar realmente.

---

### 9.40. Determinar el efecto de un cambio posterior de preferencias

Una modificación de `PreferenciaComunicacion` deberá afectar a comunicaciones futuras conforme a su contexto temporal.

No deberá reinterpretar comunicaciones históricas ya realizadas.

---

### 9.41. Determinar el efecto de un cambio posterior de Plantilla

Una modificación de `PlantillaNotificacion` podrá afectar a nuevas Notificaciones.

No deberá modificar el contenido de Notificaciones ya generadas.

---

### 9.42. Determinar el efecto sobre el proceso originador

El Resultado de comunicación podrá ponerse a disposición del proceso originador cuando corresponda.

Sin embargo:

* entrega;
* fallo;
* lectura;
* confirmación;
* o ausencia de canal

no deberán modificar automáticamente el hecho de origen salvo que exista una regla específica que así lo determine.

---

### 9.43. Principio de decisión

Las decisiones de `PRC-014` deberán interpretarse conforme al siguiente principio:

**cada comunicación deberá resolverse individualmente por destinatario, determinando el canal y destino realmente aplicables, revisando las comunicaciones pendientes cuando cambie su origen y conservando de forma diferenciada programación, intentos, errores, reintentos y Resultado.**

Por tanto:

* hecho funcional no equivale automáticamente a comunicación;
* destinatario no equivale a destino;
* contacto existente no equivale a autorización;
* canal disponible no equivale a canal permitido;
* canal preferente no equivale necesariamente a canal efectivo;
* canal excluido no debe utilizarse por ausencia de alternativas salvo regla superior;
* programación no equivale a intento;
* intento no equivale a entrega;
* entrega no equivale a lectura;
* lectura no equivale a confirmación;
* y Resultado individual no deberá sustituirse por un Resultado global simplificado.

---

## 10. Excepciones

### 10.1. Hecho funcional sin necesidad de comunicación

Cuando un hecho funcional no necesite ser comunicado no deberá generarse una Notificacion únicamente por existir técnicamente la posibilidad.

Esta situación no constituye error.

Representa simplemente un hecho fuera de la necesidad de comunicación.

---

### 10.2. Origen funcional no determinable

Cuando resulte necesario conservar el origen pero no pueda identificarse con suficiente precisión, la Notificacion no deberá vincularse artificialmente a un elemento incorrecto.

Podrá permanecer:

* pendiente;
* incompleta;
* o requerir decisión adicional

según las reglas aplicables.

---

### 10.3. Destinatario no determinado

Cuando no pueda determinarse el destinatario necesario no deberá realizarse la comunicación a un destinatario supuesto.

La Notificacion podrá permanecer pendiente mientras se resuelve el contexto.

---

### 10.4. Destinatario inválido o inexistente

Cuando el destinatario previsto deje de existir, no resulte aplicable o se haya determinado incorrectamente deberá revisarse la comunicación pendiente.

Podrá ser necesario:

* corregir destinatario;
* cancelar;
* generar otra Notificacion;
* o mantener la imposibilidad.

No deberá trasladarse automáticamente la comunicación a otra Persona o entidad sin regla funcional que lo justifique.

---

### 10.5. Destinatario sin datos de contacto

Cuando el destinatario no disponga de datos compatibles con ningún canal potencial deberá identificarse la situación.

No deberá inventarse un dato de contacto.

Podrá resultar:

* comunicación pendiente;
* imposibilidad temporal;
* necesidad de obtener información;
* utilización de otro canal válido;
* o cualquier otra consecuencia definida.

---

### 10.6. Existencia de contacto sin autorización

Cuando exista Email, Telefono u otro dato pero ninguna regla permita utilizar el canal correspondiente, no deberá utilizarse el contacto únicamente por estar disponible.

La existencia del dato no implica autorización.

---

### 10.7. Canal preferente no disponible

Cuando el canal preferente no se encuentre disponible deberá comprobarse si existe otro canal permitido.

La preferencia no deberá impedir automáticamente utilizar una alternativa válida cuando las reglas lo permitan.

---

### 10.8. Canal permitido pero técnicamente no disponible

Cuando un canal resulte funcionalmente permitido pero no pueda utilizarse técnicamente deberá determinarse si:

* existe alternativa;
* debe reintentarse posteriormente;
* debe mantenerse pendiente;
* o la comunicación resulta imposible.

No deberá registrarse envío ficticio.

---

### 10.9. Canal excluido como única alternativa

Cuando el único canal técnicamente disponible esté excluido no deberá utilizarse automáticamente.

La inexistencia de otro canal no constituye por sí sola autorización.

Solo podrá utilizarse cuando una obligación superior o regla aplicable permita o exija expresamente dicha actuación.

---

### 10.10. Conflicto entre preferencia y obligatoriedad

Cuando una preferencia personal entre en conflicto con una obligación superior deberá aplicarse la regla que corresponda conforme al dominio.

`PRC-014` no deberá asumir automáticamente que:

* siempre prevalece la preferencia;
* ni que siempre puede ignorarse.

Deberá existir una regla aplicable que resuelva el conflicto.

---

### 10.11. Ningún canal permitido disponible

Cuando ningún canal permitido resulte utilizable deberá poder conservarse dicha situación.

No deberá:

* inventarse canal;
* utilizarse uno excluido automáticamente;
* ni registrarse la comunicación como entregada.

El dominio exige poder identificar este caso para tratarlo conforme a las reglas aplicables.

---

### 10.12. Destino inválido

Cuando el canal resulte válido pero el destino concreto sea inválido deberá conservarse el error correspondiente.

Podrá requerirse:

* otro destino;
* otro canal;
* reintento;
* o imposibilidad.

No deberá modificarse el histórico del intento anterior.

---

### 10.13. Plantilla inexistente

Cuando una comunicación necesite Plantilla y no exista una aplicable deberá determinarse si:

* puede utilizarse otra Plantilla válida;
* puede generarse la comunicación sin Plantilla según las reglas;
* debe permanecer pendiente;
* o resulta imposible.

No deberá utilizarse una Plantilla ajena al contexto únicamente para completar técnicamente la comunicación.

---

### 10.14. Plantilla no válida

Cuando la Plantilla seleccionada no pueda producir correctamente el contenido necesario deberá conservarse la situación como incidencia cuando corresponda.

El dominio contempla expresamente la Plantilla no válida como posible causa de fallo de comunicación.

---

### 10.15. Plantilla modificada después de generar la Notificacion

Cuando una Plantilla cambie después de haberse generado una Notificacion, el nuevo contenido no deberá sustituir automáticamente el contenido histórico.

La Notificacion deberá continuar siendo interpretable conforme a la Plantilla o contenido utilizado cuando fue generada.

---

### 10.16. Datos insuficientes para generar contenido

Cuando falten datos necesarios para completar el contenido no deberán inventarse valores.

Podrá ser necesario:

* completar información;
* utilizar otra Plantilla;
* cancelar;
* o mantener la Notificacion pendiente.

---

### 10.17. Comunicación programada cuyo origen cambia

Cuando cambie el hecho que originó una comunicación programada deberá revisarse antes de ejecutarla.

Podrá:

* mantenerse;
* actualizarse;
* reprogramarse;
* cancelarse;
* o sustituirse.

No deberá enviarse automáticamente información desactualizada. `RN-NOT-006` exige esta revisión.

---

### 10.18. Comunicación programada cuyo origen desaparece

Cuando deje de existir la necesidad funcional antes del envío deberá determinarse si la Notificacion debe cancelarse.

No deberá realizarse únicamente porque estuviera previamente programada.

---

### 10.19. Reprogramación después de envío

Cuando el hecho de origen cambie después de haberse realizado ya una comunicación, la comunicación anterior no deberá modificarse.

Podrá ser necesario generar una nueva comunicación.

El histórico deberá conservar ambas situaciones.

---

### 10.20. Intento fallido

Cuando un intento falle deberá conservarse como tal.

No deberá considerarse:

* entrega;
* lectura;
* ni confirmación.

`RN-NOT-005` establece expresamente que un intento fallido no constituye entrega correcta.

---

### 10.21. Error técnico

Cuando exista un error técnico deberá conservarse su Resultado cuando resulte relevante.

El error técnico no deberá eliminar la Notificacion ni `NotificacionDestinatario`.

---

### 10.22. Canal no disponible durante el intento

Cuando un canal deje de encontrarse disponible en el momento del intento deberá determinarse si:

* procede reintentar;
* existe otro canal permitido;
* debe aplazarse;
* o resulta imposible.

La disponibilidad previa no deberá utilizarse como prueba de que el intento pudo completarse.

---

### 10.23. Destino modificado antes del intento

Cuando cambie el dato de contacto antes de realizar una comunicación pendiente deberá decidirse cuál es el destino aplicable en el momento del intento.

No deberá utilizarse automáticamente el destino anterior si ha dejado de ser válido.

---

### 10.24. Destino modificado después del intento

Cuando cambie el dato de contacto después del intento, el histórico deberá conservar el destino realmente utilizado.

No deberá reescribirse utilizando el valor actual.

---

### 10.25. Cambio de PreferenciaComunicacion antes del envío

Cuando las preferencias cambien antes de realizar una comunicación pendiente deberán revisarse los canales aplicables.

La modificación podrá afectar a comunicaciones futuras y pendientes según las reglas correspondientes.

---

### 10.26. Cambio de PreferenciaComunicacion después del envío

Una modificación posterior no deberá reinterpretar la comunicación ya realizada.

---

### 10.27. Reintento con el mismo canal

Cuando proceda reintentar mediante el mismo canal deberá conservarse como un intento diferente.

No deberá fusionarse con el intento anterior.

---

### 10.28. Reintento con otro canal

Cuando un reintento utilice un canal distinto deberá volver a comprobarse que:

* resulte disponible;
* resulte permitido;
* exista destino válido;
* y respete las reglas aplicables.

El fallo de un canal no deberá autorizar automáticamente cualquier otro.

---

### 10.29. Reintento con otro destino

Cuando se utilice otro destino deberá conservarse:

* destino anterior;
* Resultado anterior;
* nuevo destino;
* nuevo intento;
* y nuevo Resultado

cuando resulten relevantes.

---

### 10.30. Exceso de reintentos

Cuando las reglas establezcan un límite de intentos deberá respetarse.

Cuando la documentación no establezca un número fijo, `PRC-014` no deberá inventar uno universal.

La política de reintentos deberá proceder de las reglas funcionales o Configuracion aplicables.

---

### 10.31. Un destinatario falla y otro tiene éxito

Cuando una misma Notificacion tenga varios destinatarios y uno falle mientras otro reciba correctamente la comunicación, ambos Resultados deberán conservarse independientemente.

No deberá interpretarse automáticamente toda la Notificacion como:

* correcta;
* ni fallida.

El dominio exige gestión individual mediante `NotificacionDestinatario`.

---

### 10.32. Entrega sin lectura conocida

Cuando se conozca la entrega pero no la lectura deberá conservarse únicamente aquello que pueda afirmarse.

No deberá inferirse lectura.

---

### 10.33. Lectura sin confirmación

Cuando exista lectura pero la comunicación requiera confirmación adicional, la lectura no deberá considerarse automáticamente confirmación.

---

### 10.34. Canal que no permite conocer lectura

Cuando el canal utilizado no permita determinar lectura deberá mantenerse dicha información como no conocida.

No deberá considerarse:

* leída;
* ni no leída

sin evidencia suficiente.

---

### 10.35. Canal que no permite confirmación automática

Cuando el canal no permita determinar confirmación, esta deberá mantenerse como desconocida o pendiente según el contexto.

No deberá inferirse de la entrega.

---

### 10.36. Cancelación tras intentos previos

Cuando una Notificacion sea cancelada después de uno o varios intentos deberán conservarse los hechos anteriores.

La cancelación no deberá reescribir el recorrido como si nunca se hubiera intentado comunicar.

---

### 10.37. Comunicación duplicada

Cuando se detecten Notificaciones aparentemente duplicadas deberá determinarse si corresponden al mismo hecho funcional o a hechos distintos.

No deberán fusionarse automáticamente si representan:

* diferentes momentos;
* diferentes decisiones;
* diferentes destinatarios;
* diferentes contenidos;
* o diferentes Resultados.

---

### 10.38. Comunicación masiva con incidencias individuales

En comunicaciones a múltiples destinatarios podrán existir simultáneamente:

* entregas;
* errores;
* pendientes;
* reintentos;
* lecturas;
* confirmaciones;
* y otros Resultados.

Cada `NotificacionDestinatario` deberá conservar su información de forma independiente.

---

### 10.39. Cambio posterior de Configuracion

Cuando Configuracion cambie después de una comunicación, los nuevos valores podrán afectar a comunicaciones futuras.

No deberán reinterpretar automáticamente:

* canal histórico;
* programación histórica;
* prioridad histórica;
* ni Resultado anterior.

---

### 10.40. Cambio posterior de reglas aplicables

Cuando cambie una regla funcional o normativa deberá aplicarse su contexto temporal correspondiente.

No deberán reinterpretarse automáticamente comunicaciones ya realizadas salvo que exista una regla específica que exija otro tratamiento.

---

### 10.41. Fallo de comunicación obligatoria

Cuando una comunicación obligatoria falle deberá conservarse dicha situación.

El carácter obligatorio no deberá transformar artificialmente un fallo en entrega.

Podrá requerir:

* reintento;
* canal alternativo permitido;
* actuación adicional;
* o cualquier otra consecuencia definida por las reglas aplicables.

---

### 10.42. Imposibilidad de comunicar

Cuando no exista ninguna combinación válida de:

* destinatario;
* canal;
* destino;
* contenido;
* y condiciones aplicables

deberá poder determinarse la imposibilidad de comunicación.

La imposibilidad no deberá eliminar el hecho funcional de origen.

---

### 10.43. Usuario no autorizado

Cuando una operación de generación, modificación, cancelación o ejecución se encuentre protegida y el Usuario no disponga de autorización, dicha actuación no deberá permitirse.

La falta de autorización del Usuario deberá mantenerse diferenciada de:

* validez de la Notificacion;
* existencia del destinatario;
* canal;
* y Resultado de comunicación.

---

### 10.44. Auditoria incompleta

Cuando `Auditoria` no permita reconstruir:

* destinatario;
* canal;
* destino;
* Fechas;
* intentos;
* errores;
* reintentos;
* o Resultado,

no deberá considerarse suficiente como histórico funcional.

`NotificacionDestinatario` deberá conservar la información propia de la comunicación individual.

---

### 10.45. Eliminación o modificación técnica

La eliminación lógica o modificación técnica de elementos relacionados no deberá destruir la información necesaria para interpretar una comunicación histórica.

Especialmente deberán preservarse, cuando resulte necesario:

* origen;
* destinatario;
* canal efectivo;
* destino utilizado;
* contenido;
* Fechas;
* intentos;
* errores;
* reintentos;
* y Resultado.

---

### 10.46. Principio de tratamiento de excepciones

Las excepciones de `PRC-014` deberán resolverse conforme al siguiente principio:

**un fallo de dato, canal, destino, Plantilla, programación o intento deberá afectar únicamente a la comunicación y destinatario realmente implicados, preservando siempre el contexto funcional y el histórico de los intentos ya producidos.**

Por tanto:

* ausencia de canal no autoriza automáticamente uno excluido;
* dato de contacto existente no implica autorización;
* Plantilla inválida no debe generar contenido ficticio;
* cambio del origen obliga a revisar comunicaciones pendientes;
* fallo no equivale a entrega;
* reintento no debe borrar intento anterior;
* cambio de destino no debe reescribir el destino histórico;
* cambio de preferencias no debe reinterpretar comunicaciones anteriores;
* fallo de un destinatario no implica fallo de los demás;
* y `Auditoria` no sustituye el histórico funcional de `NotificacionDestinatario`.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-NOT-001 — Relacionar una Notificacion con su origen funcional

`RF-NOT-001` constituye un requisito funcional directo y estructural de `PRC-014`.

Cuando una Notificacion sea generada como consecuencia de un hecho o elemento del dominio y dicha relación resulte necesaria para interpretar la comunicación, deberá poder determinarse su origen funcional.

El origen podrá corresponder, entre otros, a:

* Acta;
* AlumnoActa;
* ActaPractica;
* TituloConvocatoriaExamen;
* Desplazamiento;
* EventoCalendario;
* Fecha;
* u otro hecho funcional admitido.

La Notificacion no deberá sustituir al hecho que la origina.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-NOT-002 — Representar individualmente los destinatarios mediante NotificacionDestinatario

`RF-NOT-002` constituye un requisito funcional directo y estructural de `PRC-014`.

Toda Notificacion materializada para comunicación deberá disponer de uno o varios `NotificacionDestinatario`.

Cada `NotificacionDestinatario` deberá:

* identificar un único destinatario;
* conservar la información individual necesaria para interpretar la comunicación;
* y permitir mantener diferenciados los Resultados de destinatarios distintos.

Podrán actuar como destinatarios, según el contexto:

* Persona;
* Usuario;
* Empresa;
* Centro;
* u otros conceptos admitidos por el dominio.

Una misma Notificacion podrá producir condiciones y Resultados diferentes para distintos destinatarios.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-NOT-003 — Determinar el canal efectivo respetando PreferenciaComunicacion

`RF-NOT-003` constituye un requisito funcional directo y estructural de `PRC-014`.

Antes de realizar una comunicación deberá poder determinarse el canal efectivo aplicable a cada `NotificacionDestinatario`.

La resolución deberá partir de la Configuracion efectiva de la Empresa responsable, incluyendo la habilitación de comunicación automática y los canales admitidos para el Tipo de comunicación correspondiente.

Cuando el destinatario sea una Persona, una particularización aplicable de PreferenciaComunicacion deberá prevalecer sobre el valor por defecto de Empresa dentro de los límites permitidos. Cuando no exista PreferenciaComunicacion o no exista una particularización personal aplicable, deberá utilizarse el valor efectivo correspondiente de Configuracion.

PreferenciaComunicacion podrá materializarse inicialmente tomando como base los valores de Configuracion y modificarse posteriormente por la Persona o por un Usuario autorizado para crear o mantener su registro. No será obligatorio conservar en la Persona valores idénticos a los valores por defecto de Empresa.

La selección deberá considerar además disponibilidad técnica, datos de contacto, restricciones, obligatoriedad y demás reglas aplicables. Una preferencia personal no podrá habilitar un canal o comunicación automática deshabilitados por Configuracion ni contradecir una obligación superior.

La existencia de Email, Telefono u otro dato de contacto no deberá implicar autorización automática para utilizar el canal asociado. La inexistencia de otro canal permitido tampoco deberá autorizar por sí sola un canal excluido.

**Clasificación:** requisito funcional directo y estructural.
---

#### RF-NOT-004 — Programar y revisar Notificaciones pendientes

`RF-NOT-004` constituye un requisito funcional directo condicionado de `PRC-014` cuando la comunicación deba producirse en un momento futuro o permanecer pendiente.

El sistema deberá permitir programar una Notificacion en función de:

* Fecha;
* EventoCalendario;
* u otra condición temporal aplicable.

Cuando cambie el hecho que originó una Notificacion pendiente o programada deberá poder determinarse si la comunicación:

* continúa siendo válida;
* necesita actualizarse;
* debe reprogramarse;
* o debe cancelarse.

La reprogramación del hecho de origen no deberá modificar automáticamente toda Notificacion relacionada.

Este requisito deberá mantenerse coordinado con la planificación temporal correspondiente.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOT-005 — Conservar el Resultado y el destino de cada comunicación individual

`RF-NOT-005` constituye un requisito funcional directo y estructural de `PRC-014`.

El sistema deberá permitir determinar y conservar el Resultado de la comunicación para cada `NotificacionDestinatario`.

Cuando corresponda deberá conservar:

* Estado de entrega;
* Fechas;
* canal efectivo;
* destino utilizado;
* lectura;
* confirmación;
* errores;
* intentos;
* reintentos;
* y demás información necesaria para interpretar dicho Resultado.

Un intento fallido no deberá considerarse entrega correcta.

Cuando resulte necesario para la trazabilidad deberá conservarse el destino efectivamente utilizado.

Los cambios posteriores de:

* Email;
* Telefono;
* PreferenciaComunicacion;
* Configuracion

no deberán reinterpretar la comunicación histórica ya realizada.

Una misma Notificacion podrá mantener Resultados distintos para destinatarios distintos.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-NOT-006 — Preservar las Notificaciones generadas frente a cambios de PlantillaNotificacion

`RF-NOT-006` constituye un requisito funcional directo y estructural de `PRC-014`.

La modificación posterior de una `PlantillaNotificacion` no deberá alterar automáticamente el contenido histórico de Notificaciones ya generadas a partir de ella.

Deberán poder evolucionar de forma independiente:

**Plantilla vigente**

y

**contenido de una Notificacion ya generada**.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo y estructural de `PRC-014`.

Las Fechas con significado funcional para una Notificacion o `NotificacionDestinatario` deberán representarse mediante `Fecha`.

Podrán existir, entre otras:

* generación prevista;
* envío previsto;
* fecha límite;
* cancelación prevista;
* intento;
* envío efectivo;
* entrega;
* lectura;
* confirmación;
* error;
* reintento;
* cancelación;
* y demás momentos relevantes.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas

`RF-CAL-006` constituye un requisito funcional directo y estructural de `PRC-014`.

Una Notificacion o `NotificacionDestinatario` deberá poder disponer de múltiples Fechas.

También podrán existir varias Fechas del mismo `Tipo` cuando correspondan a hechos históricos diferentes.

Esta capacidad resulta necesaria para conservar:

* múltiples intentos;
* reintentos;
* errores sucesivos;
* cambios de programación;
* sucesivas previsiones;
* y demás hechos temporales.

La incorporación de una nueva Fecha no deberá sobrescribir automáticamente una Fecha anterior que continúe representando un hecho histórico válido.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-CFG-001 — Resolver la Configuracion efectiva

`RF-CFG-001` constituye un requisito funcional directo condicionado de `PRC-014` cuando la selección del canal, programación, prioridad u otra condición de comunicación dependa de Configuracion.

Deberá utilizarse la Configuracion efectiva aplicable al contexto correspondiente.

La Configuracion podrá participar, cuando proceda, en:

* selección del canal;
* prioridad;
* programación;
* obligatoriedad;
* u otras reglas de comunicación.

`RF-NOT-003` relaciona expresamente la selección del canal efectivo con los valores procedentes de Configuracion.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CFG-002 — Conservar el efecto histórico de la Configuracion efectiva

`RF-CFG-002` constituye un requisito funcional directo condicionado de `PRC-014` cuando valores de Configuracion hayan influido materialmente en una comunicación.

Los cambios posteriores de Configuracion no deberán impedir interpretar:

* qué canal resultó aplicable;
* qué programación se utilizó;
* qué prioridad correspondía;
* o qué otras condiciones determinaron la comunicación histórica.

No deberá ser necesario duplicar toda la Configuracion cuando pueda reconstruirse correctamente el contexto mediante otra información suficiente.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y estructural de `PRC-014`.

La información necesaria para interpretar una comunicación anterior deberá conservarse aunque posteriormente cambien:

* datos de contacto;
* PreferenciaComunicacion;
* PlantillaNotificacion;
* Configuracion;
* reglas;
* destinatarios;
* u otros elementos relacionados.

El histórico funcional deberá permitir conocer qué ocurrió realmente.

`Auditoria` podrá complementar esta información, pero no deberá sustituir:

* Notificacion;
* `NotificacionDestinatario`;
* Resultado;
* destino utilizado;
* Fechas;
* intentos;
* reintentos;
* ni demás información funcional necesaria.

**Clasificación:** requisito funcional directo y estructural.

---

### 11.2. Requisitos funcionales contextuales

#### RF-CAL-005 — Reprogramar una actividad conservando su contexto

`RF-CAL-005` constituye un requisito funcional contextual para `PRC-014`.

Cuando una reprogramación afecte al hecho que originó una Notificacion pendiente, `PRC-014` deberá revisar la comunicación conforme a `RF-NOT-004`.

La gestión completa de la reprogramación deberá permanecer en `PRC-010`.

La coordinación entre ambos requisitos está establecida expresamente en `RF-NOT-004`.

**Clasificación:** requisito funcional contextual.

---

#### RF-CFG-003 — Gestionar clasificaciones extensibles mediante Tipo

`RF-CFG-003` constituye un requisito funcional contextual para `PRC-014`.

`Tipo` podrá utilizarse para clasificar, cuando corresponda:

* comunicación;
* canal;
* Fecha;
* Estado;
* u otros conceptos extensibles.

La clasificación no deberá sustituir conceptos que necesiten identidad, relaciones o comportamiento propios.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-014`.

Cuando generar, modificar, cancelar o ejecutar una comunicación constituya una operación protegida deberá comprobarse la autorización efectiva del Usuario.

Deberán mantenerse diferenciados:

* autorización técnica;
* PreferenciaComunicacion;
* autorización funcional para utilizar un canal;
* y Resultado de comunicación.

Un Usuario autorizado para gestionar Notificaciones no deberá implicar que cualquier canal resulte permitido para un destinatario.

**Clasificación:** requisito funcional transversal y contextual.

---

#### RF-AUD-002 — Registrar mediante Auditoria las actuaciones relevantes

`RF-AUD-002` constituye un requisito funcional transversal y contextual para `PRC-014`.

Cuando una actuación sobre una Notificacion requiera trazabilidad técnica podrá registrarse mediante Auditoria.

Podrán resultar auditables, según corresponda:

* generación;
* modificación;
* cancelación;
* actuación manual;
* ejecución;
* u otras acciones relevantes.

La Auditoria no deberá sustituir el histórico funcional conservado mediante `NotificacionDestinatario`.

**Clasificación:** requisito funcional transversal y contextual.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-014` aquellos cuyo objeto principal sea:

* crear o modificar el hecho funcional que origina la comunicación;
* gestionar completamente una actividad;
* reprogramar una actividad como proceso independiente;
* realizar una Practica;
* gestionar una convocatoria de Examen;
* gestionar una acreditación;
* asignar recursos;
* gestionar un Desplazamiento;
* gestionar obligaciones económicas;
* realizar un Pago;
* gestionar seguridad;
* emitir un Titulo;
* cerrar un Acta;
* ni ejecutar la consecuencia funcional derivada de una entrega o fallo.

`PRC-014` deberá comunicar dichos hechos cuando resulte necesario, sin asumir la responsabilidad funcional de sus procesos originadores.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión inicial de `RF-000` determina como requisitos funcionales directos de `PRC-014`:

| Requisito | Función dentro de `PRC-014` |
| -------------- | -------------------------------------------------------------------- |
| `RF-NOT-001` | Relacionar Notificacion con su origen funcional |
| `RF-NOT-002` | Representar individualmente los destinatarios |
| `RF-NOT-003` | Determinar el canal efectivo |
| `RF-NOT-004` | Programar y revisar Notificaciones pendientes |
| `RF-NOT-005` | Conservar Resultado y destino de cada comunicación |
| `RF-NOT-006` | Preservar Notificaciones frente a cambios de Plantilla |
| `RF-CAL-001` | Representar Fechas funcionales |
| `RF-CAL-006` | Conservar multiplicidad e histórico de Fechas |
| `RF-CFG-001` | Resolver Configuracion efectiva cuando corresponda |
| `RF-CFG-002` | Conservar contexto histórico de Configuracion cuando corresponda |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |

Se determinan:

**11 requisitos funcionales directos.**

Deberán distinguirse:

**Requisitos directos estructurales**

* `RF-NOT-001`;
* `RF-NOT-002`;
* `RF-NOT-003`;
* `RF-NOT-005`;
* `RF-NOT-006`;
* `RF-CAL-001`;
* `RF-CAL-006`;
* `RF-AUD-001`.

**Requisitos directos condicionados**

* `RF-NOT-004`;
* `RF-CFG-001`;
* `RF-CFG-002`.

---

### 11.5. Criterio de frontera funcional

La trazabilidad funcional de `PRC-014` deberá interpretarse conforme al siguiente principio:

**PRC-014 conserva el hecho de comunicar y su resultado individual por destinatario, utilizando planificación, Configuracion, preferencias, datos de contacto y seguridad sin absorber los procesos responsables de dichos contextos.**

Por tanto:

* origen funcional no equivale a Notificacion;
* Notificacion no equivale a NotificacionDestinatario;
* contacto existente no equivale a canal autorizado;
* PreferenciaComunicacion no equivale a canal efectivo;
* Configuracion no equivale a comunicación concreta;
* programación no equivale a envío;
* Auditoria no equivale a histórico funcional;
* y Resultado de comunicación no equivale a Resultado del hecho comunicado.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-NOT-001 — Notificacion vinculada a su origen

`RN-NOT-001` constituye una regla de negocio directa y estructural de `PRC-014`.

Cuando una Notificacion sea generada como consecuencia de un hecho o elemento del dominio deberá poder determinarse su origen cuando dicha relación resulte necesaria para interpretar la comunicación.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-NOT-002 — Destinatarios mediante NotificacionDestinatario

`RN-NOT-002` constituye una regla de negocio directa y estructural de `PRC-014`.

Toda Notificacion materializada para comunicación deberá disponer de uno o varios `NotificacionDestinatario`.

Cada uno deberá:

* identificar un único destinatario;
* y conservar la información individual necesaria para interpretar el envío.

Una misma Notificacion podrá producir Resultados diferentes para destinatarios distintos.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-NOT-003 — Selección del canal efectivo

`RN-NOT-003` constituye una regla de negocio directa y estructural de `PRC-014`.

Antes de realizar una comunicación deberá determinarse el canal efectivo aplicable a cada `NotificacionDestinatario`.

La selección deberá considerar, cuando corresponda:

* canales técnicamente disponibles;
* datos de contacto;
* PreferenciaComunicacion;
* restricciones;
* Tipo;
* obligatoriedad;
* Configuracion;
* y demás reglas.

La existencia de un dato de contacto no deberá implicar autorización automática.

La inexistencia de otro canal tampoco deberá autorizar automáticamente uno excluido.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-NOT-004 — Programación de notificaciones

`RN-NOT-004` constituye una regla de negocio directa condicionada de `PRC-014`.

Una Notificacion deberá poder programarse para un momento futuro cuando deba producirse en función de:

* Fecha;
* EventoCalendario;
* u otra condición temporal.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOT-005 — Resultado individual de la comunicación

`RN-NOT-005` constituye una regla de negocio directa y estructural de `PRC-014`.

Deberá poder determinarse el Resultado para cada `NotificacionDestinatario`.

Un intento fallido no deberá considerarse entrega correcta.

Deberán poder conservarse, cuando corresponda:

* estado de comunicación clasificado mediante `Tipo`;
* resultado vigente o consolidado clasificado mediante `Tipo` cuando resulte aplicable;
* Fechas;
* canal efectivo;
* destino utilizado;
* lectura;
* confirmación;
* errores;
* intentos;
* reintentos;
* y demás información necesaria.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-NOT-006 — Efectos de cambios sobre comunicaciones programadas

`RN-NOT-006` constituye una regla de negocio directa condicionada de `PRC-014`.

Cuando cambie un hecho que haya originado una Notificacion pendiente o programada deberá revisarse si la comunicación:

* continúa siendo válida;
* necesita actualizarse;
* o debe cancelarse.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOT-007 — Plantillas y notificaciones existentes

`RN-NOT-007` constituye una regla de negocio directa y estructural de `PRC-014`.

La modificación posterior de una `PlantillaNotificacion` no deberá alterar automáticamente el contenido histórico de las Notificaciones ya generadas a partir de ella.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-NOT-008 — PreferenciaComunicacion

`RN-NOT-008` constituye una regla de negocio directa y estructural de `PRC-014`.

Una Persona podrá disponer de cero o una `PreferenciaComunicacion` materializada que represente conjuntamente sus particularizaciones personales para las distintas clasificaciones y canales de comunicación.

`PreferenciaComunicacion` podrá organizar sus condiciones por clasificación de comunicación y canal identificados mediante `Tipo` y podrá establecer, entre otros aspectos:

* canales permitidos;
* canal o canales preferentes;
* canales excluidos;
* horario;
* prioridad;
* aceptación o rechazo de comunicaciones opcionales;
* restricciones;
* y demás condiciones admitidas.

Cuando no exista `PreferenciaComunicacion` o no exista una particularización personal aplicable al Tipo de comunicación, canal o condición evaluados, deberá utilizarse el valor efectivo correspondiente definido por `Configuracion` de la Empresa responsable.

Cuando `PreferenciaComunicacion` se materialice inicialmente para una Persona, podrá tomar como valores iniciales los definidos por la Configuracion efectiva de Empresa. Posteriormente podrá ser modificada por la propia Persona o por un Usuario autorizado para crear o mantener su registro.

No será obligatorio almacenar en la Persona valores idénticos a los valores por defecto de Empresa; podrán conservarse únicamente las particularizaciones personales necesarias y resolverse los valores ausentes mediante Configuracion.

La preferencia personal prevalecerá sobre el valor por defecto de Empresa cuando resulte aplicable, sin poder habilitar por sí sola un canal o funcionalidad deshabilitados por Configuracion ni contradecir una obligación superior.

La existencia de Email, Telefono u otro dato de contacto no deberá implicar autorización automática para utilizarlo.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-NOT-009 — Conservación del destino utilizado

`RN-NOT-009` constituye una regla de negocio directa y estructural de `PRC-014`.

Cuando resulte necesario para la trazabilidad, `NotificacionDestinatario` deberá conservar el destino efectivamente utilizado para realizar la comunicación.

Los cambios posteriores de:

* Email;
* Telefono;
* PreferenciaComunicacion;
* Configuracion;
* PlantillaNotificacion

no deberán reinterpretar la comunicación histórica realizada.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa y estructural de `PRC-014`.

Las Fechas con significado funcional para la comunicación deberán conservarse cuando resulten necesarias para interpretar correctamente:

* programación;
* intento;
* envío;
* entrega;
* lectura;
* confirmación;
* error;
* reintento;
* cancelación;
* y demás hechos temporales.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa y estructural de `PRC-014`.

Una marca temporal técnica no deberá utilizarse como sustituto de una Fecha funcional cuando ambas representen hechos distintos.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-009 — Representación funcional mediante Fecha

`RN-CAL-009` constituye una regla de negocio directa y estructural de `PRC-014`.

Los hechos temporales funcionales de Notificacion y `NotificacionDestinatario` deberán representarse mediante `Fecha`.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-010 — Clasificación de Fecha

`RN-CAL-010` constituye una regla de negocio directa y estructural de `PRC-014`.

Toda Fecha funcional deberá disponer de un `Tipo` que permita interpretar su significado.

Podrán distinguirse:

* envío previsto;
* envío efectivo;
* entrega;
* lectura;
* confirmación;
* error;
* reintento;
* u otros hechos.

El modelo de dominio establece expresamente estas Fechas para `NotificacionDestinatario`.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-011 — Multiplicidad histórica de Fecha

`RN-CAL-011` constituye una regla de negocio directa y estructural de `PRC-014`.

Una Notificacion o `NotificacionDestinatario` podrá disponer de múltiples Fechas y de varias Fechas del mismo `Tipo` cuando correspondan a hechos históricos distintos.

Esta multiplicidad deberá permitir conservar sucesivos intentos, errores y reintentos.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-012 — Conservación del histórico temporal

`RN-CAL-012` constituye una regla de negocio directa y estructural de `PRC-014`.

La incorporación de una nueva Fecha no deberá sobrescribir automáticamente una anterior cuando esta represente un hecho histórico válido.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-014 — Precisión temporal

`RN-CAL-014` constituye una regla de negocio directa y estructural de `PRC-014`.

Fecha deberá conservar la precisión necesaria para interpretar correctamente el momento funcional de:

* envío;
* intento;
* entrega;
* lectura;
* error;
* reintento;
* u otro hecho.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-015 — Fecha funcional frente a marca temporal técnica

`RN-CAL-015` constituye una regla de negocio directa y estructural de `PRC-014`.

Los valores utilizados únicamente para registrar operaciones técnicas no deberán sustituir ni generar automáticamente Fechas funcionales de comunicación.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CFG-001 — Configuracion dentro de límites permitidos

`RN-CFG-001` constituye una regla de negocio directa condicionada de `PRC-014` cuando Configuracion intervenga en la selección del canal, programación, prioridad, obligatoriedad u otra condición de comunicación.

Los valores procedentes de Configuracion únicamente podrán modificar aquellos aspectos cuya variación esté permitida por las reglas de negocio y la Normativa aplicable.

Configuracion no deberá:

* reducir una obligación mínima aplicable;
* eliminar una obligación;
* convertir en opcional una condición obligatoria;
* ni modificar aspectos cuya variación no esté permitida.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CFG-007 — Resolución mediante Configuracion asignada y fallback

`RN-CFG-007` constituye una regla de negocio directa condicionada de `PRC-014` cuando resulte necesario obtener valores de Configuracion para determinar una condición de comunicación.

Los valores configurables aplicables a una Empresa deberán resolverse a partir de su única Configuracion asignada.

Cuando dicha Configuracion sea específica:

* deberán utilizarse prioritariamente sus valores;
* y para los valores no definidos deberá utilizarse la Configuracion general `1` como fallback.

La utilización de la Configuracion general `1` como fallback:

* no deberá interpretarse como una segunda Configuracion asignada;
* ni deberá originar una nueva Configuracion independiente.

El resultado deberá constituir la configuración efectiva utilizada por `PRC-014`.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CFG-002 — Conservación histórica de valores procedentes de Configuracion

`RN-CFG-002` constituye una regla de negocio directa condicionada de `PRC-014` cuando valores de Configuracion hayan determinado condiciones relevantes de una comunicación.

Los cambios posteriores no deberán impedir interpretar qué valores resultaban aplicables cuando se produjo la comunicación.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y estructural de `PRC-014`.

La información necesaria para interpretar correctamente una comunicación histórica deberá conservarse aunque posteriormente cambien:

* datos de contacto;
* preferencias;
* Plantilla;
* Configuracion;
* relaciones;
* o demás condiciones.

Los cambios posteriores no deberán modificar automáticamente el significado funcional del hecho ya producido.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y estructural de `PRC-014`.

La reconstrucción funcional de una comunicación no deberá depender exclusivamente de Auditoria.

Deberá poder determinarse mediante los conceptos propios del dominio:

* destinatario;
* canal;
* destino;
* Fechas;
* intentos;
* errores;
* reintentos;
* y Resultado.

**Clasificación:** regla de negocio directa y estructural.

---

### 12.2. Reglas de negocio contextuales

#### RN-CAL-007 — Efectos de la reprogramación

`RN-CAL-007` constituye una regla de negocio contextual para `PRC-014`.

Cuando una reprogramación afecte a un hecho que haya originado una Notificacion pendiente deberán revisarse los elementos dependientes.

En el contexto de `PRC-014`, esta revisión se materializa mediante `RN-NOT-006`. La relación entre ambas está definida expresamente en el dominio.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Usuario autorizado mediante Rol

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-014`.

Las operaciones protegidas sobre Notificaciones deberán realizarse únicamente por Usuarios autorizados.

La autorización técnica no deberá confundirse con:

* preferencia del destinatario;
* autorización para utilizar un canal;
* ni Resultado de comunicación.

**Clasificación:** regla de negocio transversal y contextual.

---

#### RN-AUD-003 — Auditoría de actuaciones relevantes

`RN-AUD-003` constituye una regla de negocio transversal y contextual para `PRC-014`.

Las actuaciones deberán registrarse mediante Auditoria cuando su relevancia funcional o de seguridad así lo requiera.

La existencia de Auditoria no deberá sustituir el histórico de `NotificacionDestinatario`.

**Clasificación:** regla de negocio transversal y contextual.

---

### 12.3. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-014` aquellas cuyo objeto principal sea:

* gestionar completamente planificación y reprogramación;
* definir el hecho funcional comunicado;
* gestionar prácticas;
* gestionar Exámenes;
* gestionar asignaciones;
* gestionar Desplazamientos;
* acreditar requisitos;
* gestionar hechos económicos;
* gestionar Roles y Permisos;
* emitir Títulos;
* cerrar Actas;
* ni determinar las consecuencias funcionales del hecho originador.

`PRC-014` deberá aplicar las reglas necesarias para comunicar dichos hechos sin absorber sus responsabilidades especializadas.

---

### 12.4. Síntesis de reglas de negocio directas

La revisión inicial de `DOM-002` determina como reglas de negocio directas de `PRC-014`:

| Regla | Función dentro de `PRC-014` |
| -------------- | ------------------------------------------------------------------- |
| `RN-NOT-001` | Conservar el origen funcional de la Notificacion |
| `RN-NOT-002` | Individualizar destinatarios |
| `RN-NOT-003` | Determinar el canal efectivo |
| `RN-NOT-004` | Programar Notificaciones |
| `RN-NOT-005` | Conservar Resultado individual |
| `RN-NOT-006` | Revisar comunicaciones pendientes ante cambios |
| `RN-NOT-007` | Preservar Notificaciones frente a cambios de Plantilla |
| `RN-NOT-008` | Aplicar PreferenciaComunicacion |
| `RN-NOT-009` | Conservar el destino utilizado |
| `RN-CAL-001` | Conservar Fechas funcionales |
| `RN-CAL-002` | Diferenciar Fecha funcional y marca técnica |
| `RN-CAL-009` | Representar temporalidad funcional mediante Fecha |
| `RN-CAL-010` | Clasificar Fechas mediante Tipo |
| `RN-CAL-011` | Permitir multiplicidad histórica de Fechas |
| `RN-CAL-012` | Conservar histórico temporal |
| `RN-CAL-014` | Conservar precisión temporal |
| `RN-CAL-015` | Separar Fecha funcional y marca temporal técnica |
| `RN-CFG-001` | Respetar los límites permitidos de Configuracion |
| `RN-CFG-007` | Resolver la Configuracion efectiva mediante asignación y fallback |
| `RN-CFG-002` | Conservar contexto histórico de Configuracion |
| `RN-AUD-001` | Conservar histórico funcional |
| `RN-AUD-002` | Mantener histórico independiente de Auditoria |

Se determinan:

**21 reglas de negocio directas.**

Deberán distinguirse:

**Reglas directas estructurales**

* `RN-NOT-001`;
* `RN-NOT-002`;
* `RN-NOT-003`;
* `RN-NOT-005`;
* `RN-NOT-007`;
* `RN-NOT-008`;
* `RN-NOT-009`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-CAL-009`;
* `RN-CAL-010`;
* `RN-CAL-011`;
* `RN-CAL-012`;
* `RN-CAL-014`;
* `RN-CAL-015`;
* `RN-AUD-001`;
* `RN-AUD-002`.

**Reglas directas condicionadas**

* `RN-NOT-004`;
* `RN-NOT-006`;
* `RN-CFG-001`;
* `RN-CFG-007`;
* `RN-CFG-002`.

---

### 12.5. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-014` deberán interpretarse conforme al siguiente principio:

**la comunicación deberá conservar su origen, individualizar cada destinatario, determinar el canal y destino efectivos, conservar programación e intentos y mantener el Resultado histórico sin depender de los valores actuales de datos de contacto, preferencias, Plantilla o Configuracion.**

Por tanto:

* origen no equivale a Notificacion;
* Notificacion no equivale a NotificacionDestinatario;
* dato de contacto no equivale a autorización;
* PreferenciaComunicacion no equivale a canal efectivo;
* canal técnicamente disponible no equivale a canal permitido;
* programación no equivale a envío;
* intento fallido no equivale a entrega;
* Resultado de un destinatario no equivale a Resultado de todos;
* Plantilla actual no sustituye contenido histórico;
* destino actual no sustituye destino utilizado;
* Configuracion actual no sustituye contexto histórico;
* Fecha técnica no equivale a Fecha funcional;
* y Auditoria no sustituye el histórico funcional de la comunicación.

---

## 13. Procesos relacionados

### 13.1. PRC-002 — Preparar un Acta

La preparación de un Acta podrá generar necesidades de comunicación relacionadas con:

* creación;
* disponibilidad;
* organización;
* condiciones;
* documentación;
* participantes;
* o cualquier otra circunstancia que deba ponerse en conocimiento de los destinatarios correspondientes.

`PRC-002` deberá conservar la responsabilidad sobre la preparación funcional del Acta.

`PRC-014` deberá conservar la responsabilidad sobre la comunicación derivada.

Por tanto:

**preparación del Acta**

no equivale a

**Notificacion sobre la preparación**.

La existencia o fallo de una comunicación no deberá modificar automáticamente el contenido funcional del Acta.

---

### 13.2. PRC-003 — Incorporar un Alumno a un Acta

La incorporación de un Alumno podrá generar comunicaciones relativas a:

* incorporación;
* aceptación;
* condiciones;
* documentación pendiente;
* Fecha;
* instrucciones;
* o cualquier otra circunstancia.

`PRC-003` deberá conservar la responsabilidad sobre:

* incorporación;
* `AlumnoActa`;
* condiciones;
* y resultado funcional de la incorporación.

`PRC-014` deberá limitarse a comunicar los hechos que correspondan.

Una Notificacion de incorporación no deberá crear ni sustituir `AlumnoActa`.

---

### 13.3. PRC-004 — Gestionar la realización de una Practica

Una Practica podrá generar necesidades de comunicación sobre:

* planificación;
* lugar;
* horario;
* Instructor;
* Buque;
* cambios;
* cancelación;
* incidencias;
* Resultado;
* u otros hechos.

`PRC-004` deberá conservar la responsabilidad sobre la realización de la Practica.

`PRC-014` deberá gestionar únicamente la comunicación derivada.

La entrega de una Notificacion no deberá implicar que la Practica haya sido realizada.

---

### 13.4. PRC-006 — Gestionar la participación en una convocatoria de Examen

La gestión de una convocatoria de Examen podrá originar comunicaciones relativas a:

* convocatoria;
* Fecha;
* lugar;
* participación;
* documentación;
* cambios;
* cancelación;
* Resultado;
* u otras circunstancias.

`PRC-006` deberá conservar la responsabilidad sobre:

* convocatoria;
* participación;
* presentación;
* y hechos propios del Examen.

`PRC-014` deberá gestionar la comunicación correspondiente sin convertirla en prueba de participación o presentación.

---

### 13.5. PRC-008 — Trasladar un Alumno entre Actas

Un traslado entre Actas podrá producir comunicaciones relativas a:

* decisión de traslado;
* Acta de origen;
* Acta de destino;
* condiciones;
* consecuencias;
* Fechas;
* o cualquier otro hecho relevante.

`PRC-008` deberá conservar la responsabilidad sobre:

* `AlumnoActa` de origen;
* nuevo `AlumnoActa` de destino;
* `AlumnoActaTraslado`;
* y consecuencias del traslado.

`PRC-014` deberá conservar la responsabilidad sobre las comunicaciones derivadas.

La comunicación del traslado no deberá constituir por sí misma el traslado.

---

### 13.6. PRC-009 — Gestionar un cambio de titulación

Un cambio de titulación podrá generar necesidades de comunicación sobre:

* nueva titulación;
* condiciones;
* requisitos;
* antecedentes;
* acreditaciones;
* consecuencias económicas;
* Fechas;
* y demás circunstancias.

`PRC-009` deberá conservar la responsabilidad sobre el cambio funcional.

`PRC-014` deberá comunicar los hechos correspondientes.

La Notificacion no deberá sustituir el nuevo contexto académico creado por `PRC-009`.

---

### 13.7. PRC-010 — Planificar y reprogramar una actividad

`PRC-010` constituye uno de los procesos más estrechamente relacionados con `PRC-014`.

La planificación y reprogramación podrán originar comunicaciones relativas a:

* creación de actividad;
* Fecha;
* horario;
* lugar;
* participantes;
* recursos;
* cambios;
* reprogramación;
* cancelación;
* u otras modificaciones.

`PRC-010` deberá conservar la responsabilidad sobre:

* actividad;
* planificación;
* EventoCalendario;
* Fechas;
* y reprogramaciones.

`PRC-014` deberá conservar la responsabilidad sobre:

* generación de Notificacion;
* destinatarios;
* canal;
* destino;
* programación de la comunicación;
* intentos;
* reintentos;
* y Resultado.

Cuando cambie una planificación que haya originado una Notificacion pendiente, `PRC-014` deberá revisar si dicha comunicación:

* continúa siendo válida;
* necesita actualizarse;
* debe reprogramarse;
* o debe cancelarse.

No deberá modificarse automáticamente una comunicación ya realizada.

`RF-NOT-004` establece expresamente esta coordinación con la reprogramación.

---

### 13.8. PRC-011 — Asignar recursos a una actividad

Una asignación podrá producir necesidades de comunicación relativas a:

* Recurso asignado;
* Persona;
* función;
* Fecha;
* sustitución;
* disponibilidad;
* cambio;
* cancelación;
* u otras circunstancias.

`PRC-011` deberá conservar la responsabilidad sobre:

* adecuación;
* disponibilidad;
* asignación;
* sustitución;
* y periodo de compromiso.

`PRC-014` deberá gestionar únicamente la comunicación derivada.

Por tanto:

**Notificacion de asignación**

no equivale a

**asignación funcional**.

El fallo de comunicación no deberá eliminar ni modificar automáticamente una asignación ya producida.

---

### 13.9. PRC-012 — Gestionar un Desplazamiento

`PRC-012` podrá generar necesidades de comunicación relativas a:

* creación;
* confirmación;
* salida prevista;
* cambio de origen;
* cambio de destino;
* cambio de Fecha;
* cambio de Persona;
* cambio de Recurso;
* sustitución;
* retraso;
* incidencia;
* interrupción;
* cancelación;
* llegada;
* finalización;
* u otros hechos.

`PRC-012` deberá identificar el hecho que origina la necesidad de comunicación.

`PRC-014` deberá gestionar:

* destinatarios;
* canal;
* destino;
* programación;
* intentos;
* reintentos;
* Resultado;
* Fechas;
* e histórico.

Desplazamiento y comunicación deberán permanecer diferenciados.

El propio `PRC-012` ya establece `PRC-014` entre sus procesos relacionados.

---

### 13.10. PRC-013 — Acreditar un requisito mediante evidencia

`PRC-013` podrá generar necesidades de comunicación relativas a:

* solicitud de evidencia;
* aportación pendiente;
* subsanación;
* rechazo;
* acreditación positiva;
* pérdida de vigencia;
* caducidad;
* renovación;
* u otras circunstancias.

`PRC-013` deberá conservar la responsabilidad sobre:

* evidencia;
* validez;
* vigencia;
* acreditación;
* y Resultado.

`PRC-014` deberá conservar la responsabilidad sobre la comunicación.

Deberán mantenerse diferenciados:

**acreditación**

y

**comunicación sobre la acreditación**.

El fallo de una comunicación no deberá modificar automáticamente el Resultado funcional de `PRC-013`. Esta frontera ya se encuentra establecida expresamente en dicho proceso.

---

### 13.11. PRC-015 — Gestionar obligaciones económicas y Pagos

`PRC-015` gestiona los hechos económicos derivados de los recorridos funcionales.

Podrá comprender:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* situación económica;
* precio del curso;
* tasa oficial;
* ajustes;
* devoluciones;
* compensaciones;
* Pagos externos;
* ApunteContable;
* ApunteCausante;
* retribuciones;
* y demás hechos económicos aplicables.

Dichos hechos podrán generar comunicaciones relativas a:

* creación de obligación;
* vencimiento;
* Pago;
* Pago parcial;
* deuda pendiente;
* devolución;
* compensación;
* ajuste;
* u otra circunstancia económica.

`PRC-015` deberá conservar la responsabilidad sobre el hecho económico.

`PRC-014` deberá limitarse a comunicarlo.

Por tanto:

**Notificacion de Pago**

no equivale a

**Pago**;

y

**Notificacion de deuda**

no equivale a

**ObligacionEconomica**.

La comunicación tampoco deberá modificar automáticamente la situación económica.

---

### 13.12. PRC-016 — Gestionar asignaciones de seguridad

Cuando generar, modificar, cancelar, consultar o ejecutar una Notificacion constituya una operación protegida deberá utilizarse el contexto de seguridad correspondiente.

`PRC-016` deberá conservar la responsabilidad sobre:

* UsuarioRol;
* PermisoRol;
* asignación;
* modificación;
* baja;
* reactivación;
* vigencia;
* ámbito;
* Estado;
* origen;
* Usuario asignador;
* y trazabilidad.

`PRC-014` deberá conservar la responsabilidad sobre:

* Notificacion;
* `NotificacionDestinatario`;
* canal;
* destino;
* intentos;
* reintentos;
* y Resultado.

Deberán mantenerse diferenciados:

**autorización del Usuario para realizar una operación**

y

**autorización funcional para utilizar un canal de comunicación**.

Un Usuario autorizado para gestionar Notificaciones no deberá poder utilizar automáticamente cualquier Email, Telefono o canal para cualquier destinatario.

---

### 13.13. PRC-017 — Cerrar un Acta

El cierre de un Acta podrá generar comunicaciones relativas a:

* finalización;
* situación;
* resultados;
* documentación;
* obligaciones pendientes;
* instrucciones posteriores;
* u otras circunstancias.

`PRC-017` deberá conservar la responsabilidad sobre la finalización del recorrido general del Acta y sobre la conservación de su contexto histórico.

`PRC-014` deberá limitarse a las comunicaciones correspondientes.

Una Notificacion de cierre:

* no deberá cerrar el Acta;
* no deberá modificar la situación académica de los `AlumnoActa`;
* ni deberá reinterpretar el histórico.

---

### 13.14. Relación entre procesos

Las relaciones de `PRC-014` con los demás procesos deberán interpretarse conforme al siguiente principio:

**PRC-014 constituye un proceso transversal que comunica hechos producidos por otros procesos, conservando la identidad propia de la comunicación sin sustituir ni modificar automáticamente el hecho funcional de origen.**

Deberán mantenerse especialmente diferenciados:

* planificación y comunicación;
* asignación y comunicación;
* Desplazamiento y comunicación;
* acreditación y comunicación;
* hecho económico y comunicación;
* seguridad y comunicación;
* cierre y comunicación;
* programación del hecho de origen y programación de la Notificacion;
* Resultado del proceso originador y Resultado de comunicación.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

Toda comunicación funcionalmente relevante deberá conservar información suficiente para poder interpretar posteriormente:

* qué hecho la originó;
* qué Notificacion se generó;
* qué contenido se comunicó;
* qué destinatarios existían;
* qué canal correspondió a cada destinatario;
* qué destino concreto se utilizó;
* qué programación existía;
* qué intentos se realizaron;
* qué errores se produjeron;
* qué reintentos fueron necesarios;
* qué Fechas resultaron aplicables;
* qué Resultado obtuvo cada destinatario;
* y qué diferencias existieron entre previsión y ejecución.

La trazabilidad deberá pertenecer a los conceptos funcionales del dominio.

No deberá depender exclusivamente de `Auditoria`.

---

### 14.2. Origen funcional

Cuando una Notificacion derive de un hecho identificable deberá conservarse relación suficiente para interpretar su origen.

Deberá poder conocerse:

* qué hecho existía;
* qué proceso lo produjo cuando resulte relevante;
* y por qué generó la necesidad de comunicación.

Los cambios posteriores del hecho originador no deberán reescribir automáticamente el significado histórico de una comunicación ya realizada.

`RF-NOT-001` exige poder determinar este origen cuando resulte necesario para interpretar la comunicación.

---

### 14.3. Notificacion

La Notificacion deberá conservar identidad propia respecto de:

* origen;
* PlantillaNotificacion;
* destinatarios;
* programación;
* y ejecución.

Una modificación del origen o de la Plantilla no deberá transformar retroactivamente una Notificacion ya generada en otra diferente.

---

### 14.4. Contenido comunicado

Cuando resulte necesario para interpretar el histórico deberá poder determinarse qué contenido fue efectivamente generado.

Deberán mantenerse diferenciados:

**PlantillaNotificacion vigente**

y

**contenido histórico de la Notificacion**.

La modificación posterior de la Plantilla no deberá modificar automáticamente Notificaciones ya generadas.

---

### 14.5. Destinatarios

Deberá poder determinarse qué destinatarios correspondieron a la Notificacion.

Cada uno deberá conservarse mediante `NotificacionDestinatario`.

Los cambios posteriores de:

* Persona;
* Usuario;
* Empresa;
* Centro;
* relaciones;
* o participaciones

no deberán modificar automáticamente quién fue destinatario de una comunicación histórica.

---

### 14.6. Individualización mediante NotificacionDestinatario

`NotificacionDestinatario` deberá constituir la unidad funcional para conservar el recorrido individual de comunicación.

Deberá permitir conocer, por destinatario:

* canal efectivo;
* destino utilizado;
* Estado;
* Fechas;
* lectura;
* confirmación;
* errores;
* intentos;
* reintentos;
* Resultado;
* y demás información necesaria.

El modelo conceptual establece expresamente que una Notificacion puede disponer de varios `NotificacionDestinatario`, cada uno correspondiente a un único destinatario y con información propia de comunicación.

---

### 14.7. Canal efectivo

Deberá poder conocerse qué canal se utilizó realmente para cada destinatario.

Los cambios posteriores en:

* preferencias;
* Configuracion;
* disponibilidad técnica;
* o reglas

no deberán sustituir el canal histórico efectivo.

---

### 14.8. Destino utilizado

Deberá poder conocerse qué destino concreto se utilizó en la comunicación.

Podrá corresponder, entre otros, a:

* Email;
* Telefono;
* dirección;
* cuenta;
* identificador;
* u otro destino.

Los cambios posteriores del dato de contacto no deberán modificar el destino histórico.

`RN-NOT-009` exige expresamente conservar el destino efectivamente utilizado cuando sea necesario para la trazabilidad.

---

### 14.9. PreferenciaComunicacion

Cuando las preferencias hayan influido en la selección del canal deberá poder conservarse contexto suficiente para interpretar qué condiciones resultaban aplicables.

Los cambios posteriores de `PreferenciaComunicacion` no deberán reinterpretar automáticamente comunicaciones ya realizadas.

No será necesario duplicar íntegramente todas las preferencias si la trazabilidad puede conservarse correctamente mediante otro mecanismo suficiente.

---

### 14.10. Configuracion

Cuando Configuracion haya influido materialmente en:

* canal;
* programación;
* prioridad;
* obligatoriedad;
* u otra condición,

deberá conservarse contexto suficiente para interpretar qué valor efectivo resultaba aplicable.

Los cambios posteriores de Configuracion no deberán reinterpretar comunicaciones históricas.

---

### 14.11. Programación

Cuando una Notificacion haya sido programada deberá poder distinguirse:

* momento previsto;
* modificaciones;
* reprogramaciones;
* cancelación;
* y ejecución efectiva.

Una programación posterior no deberá eliminar una previsión anterior cuando esta resulte relevante para interpretar el histórico.

---

### 14.12. Cambio del hecho de origen

Cuando un hecho originador cambie mientras la Notificacion permanece pendiente deberá conservarse suficiente trazabilidad para conocer:

* contexto anterior;
* modificación;
* decisión adoptada;
* y situación posterior de la Notificacion.

Podrá haberse decidido:

* mantener;
* actualizar;
* reprogramar;
* cancelar;
* o generar una nueva Notificacion.

`RN-NOT-006` obliga a realizar esta revisión sobre comunicaciones pendientes o programadas.

---

### 14.13. Fechas funcionales

Los hechos temporales deberán conservarse mediante `Fecha`.

Podrán corresponder a:

* generación prevista;
* envío previsto;
* Fecha límite;
* intento;
* envío efectivo;
* entrega;
* lectura;
* confirmación;
* error;
* reintento;
* cancelación;
* u otros momentos.

El modelo conceptual exige expresamente Fecha y Tipo para los hechos temporales de `NotificacionDestinatario`.

Las marcas temporales técnicas no deberán sustituir estas Fechas funcionales.

---

### 14.14. Multiplicidad temporal

Un mismo `NotificacionDestinatario` podrá disponer de:

* múltiples intentos;
* varios errores;
* varios reintentos;
* distintas previsiones;
* y otros hechos temporales sucesivos.

Por tanto, deberá permitirse multiplicidad de Fechas, incluso del mismo `Tipo`, cuando correspondan a hechos históricos diferentes.

No deberá sobrescribirse el histórico temporal mediante el último valor disponible.

---

### 14.15. Intentos

Deberá poder determinarse qué intentos se realizaron.

Cada intento podrá disponer de:

* Fecha;
* canal;
* destino;
* error;
* y Resultado.

Un intento posterior no deberá borrar el anterior cuando este resulte relevante.

---

### 14.16. Errores

Cuando un intento produzca un error deberá poder conservarse, cuando corresponda:

* causa;
* Fecha;
* canal;
* destino;
* contexto;
* y consecuencia.

La corrección posterior de la causa no deberá hacer desaparecer el error histórico.

---

### 14.17. Reintentos

Los reintentos deberán poder diferenciarse de los intentos anteriores.

Deberá poder reconstruirse:

* por qué se produjo el reintento;
* cuándo;
* mediante qué canal;
* a qué destino;
* y qué Resultado produjo.

Un reintento correcto no deberá transformar el intento anterior fallido en un intento correcto.

---

### 14.18. Entrega

Cuando se conozca que una comunicación fue entregada deberá poder conservarse dicho hecho.

La entrega deberá mantenerse diferenciada de:

* intento;
* envío;
* lectura;
* y confirmación.

Un intento fallido no deberá considerarse entrega correcta.

---

### 14.19. Lectura

Cuando el canal permita conocerla deberá poder conservarse la lectura.

Cuando no permita determinarla deberá conservarse únicamente la información realmente conocida.

La ausencia de información no deberá convertirse automáticamente en:

* leído;
* ni no leído.

---

### 14.20. Confirmación

Cuando exista confirmación funcionalmente relevante deberá poder conservarse.

La confirmación no deberá deducirse automáticamente de:

* envío;
* entrega;
* ni lectura.

---

### 14.21. Resultado individual

Cada `NotificacionDestinatario` deberá conservar su Resultado propio.

Una misma Notificacion podrá contener simultáneamente destinatarios:

* entregados;
* fallidos;
* pendientes;
* reintentados;
* leídos;
* confirmados;
* u otras situaciones.

El Resultado de un destinatario no deberá reinterpretar los demás.

---

### 14.22. Resultado agregado y estado general

Toda `Notificacion` deberá mantener exactamente un `Tipo` como `estadoNotificacion` general vigente, diferenciado del `estadoComunicacion` y del `resultadoComunicacion` de cada `NotificacionDestinatario`.

Cuando exista un Resultado agregado para la Notificacion deberá poder reconstruirse a partir de los Resultados individuales.

El resultado agregado no deberá sustituirlos.

No deberá perderse información individual para simplificar el Estado general.

---

### 14.23. Cambios de datos de contacto

Los cambios posteriores de Email, Telefono u otros contactos:

* podrán afectar a comunicaciones futuras;
* pero no deberán modificar comunicaciones ya realizadas.

Deberá mantenerse el destino histórico realmente utilizado.

---

### 14.24. Cambios de preferencias

Una nueva `PreferenciaComunicacion` podrá afectar a comunicaciones futuras o pendientes cuando resulte aplicable.

No deberá utilizarse para reinterpretar si una comunicación histórica se realizó correctamente conforme al contexto que tenía entonces.

---

### 14.25. Cambios de PlantillaNotificacion

Los cambios posteriores de Plantilla podrán afectar a nuevas Notificaciones.

No deberán modificar automáticamente el contenido de las existentes.

Esta separación constituye una regla específica del dominio.

---

### 14.26. Cambios de Configuracion

Los cambios posteriores de Configuracion no deberán modificar:

* canal efectivo histórico;
* programación histórica;
* destino utilizado;
* Resultado;
* ni demás hechos ya producidos.

---

### 14.27. Proceso originador

Cuando resulte necesario deberá poder determinarse qué proceso funcional originó o necesitó la comunicación.

Sin embargo, `PRC-014` deberá mantener su identidad propia.

El cierre, modificación o evolución posterior del proceso originador no deberá destruir el histórico de comunicación.

---

### 14.28. Seguridad

Cuando una actuación haya sido realizada por un Usuario autorizado podrá conservarse la trazabilidad técnica correspondiente.

Los cambios posteriores en:

* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* vigencia;
* o ámbito

no deberán modificar automáticamente el Resultado histórico de la comunicación.

Deberán mantenerse diferenciados:

**autorización para realizar la operación**

y

**resultado de la comunicación realizada**.

---

### 14.29. Auditoria

Las actuaciones relevantes podrán registrarse mediante Auditoria.

Sin embargo:

**Auditoria no sustituye histórico funcional.**

En particular, no deberá sustituir:

* Notificacion;
* NotificacionDestinatario;
* destinatario;
* canal;
* destino;
* Fecha;
* intento;
* error;
* reintento;
* entrega;
* lectura;
* confirmación;
* ni Resultado.

El propio modelo conceptual establece que `EventoCalendario` y `Auditoria` no deben sustituir `NotificacionDestinatario`.

---

### 14.30. Principio de trazabilidad

La trazabilidad de `PRC-014` deberá interpretarse conforme al siguiente principio:

**cada comunicación deberá poder reconstruirse desde su origen hasta el Resultado individual de cada destinatario, conservando canal, destino, programación, intentos, reintentos y Fechas históricas sin depender de los valores actuales de Plantilla, preferencias, Configuracion o datos de contacto.**

Por tanto:

* origen actual no sustituye origen histórico;
* Plantilla actual no sustituye contenido generado;
* Email actual no sustituye destino utilizado;
* Preferencia actual no sustituye contexto anterior;
* Configuracion actual no sustituye Configuracion efectiva histórica;
* último intento no sustituye intentos anteriores;
* el último Resultado, clasificado mediante `Tipo`, no elimina Resultados históricos;
* el estado actual, clasificado mediante `Tipo`, no reconstruye por sí solo todo el recorrido;
* y Auditoria no sustituye el histórico funcional.

---

## 15. Resultado consolidado del proceso

### 15.1. Recorrido funcional consolidado

`PRC-014` puede representarse inicialmente mediante el siguiente recorrido:

`identificar hecho funcional`

→

`determinar necesidad de comunicación`

→

`identificar origen`

→

`clasificar la comunicación cuando corresponda`

→

`seleccionar PlantillaNotificacion cuando resulte aplicable`

→

`generar Notificacion`

→

`determinar destinatarios`

→

`crear NotificacionDestinatario para cada uno`

→

`identificar datos de contacto disponibles`

→

`consultar PreferenciaComunicacion`

→

`determinar restricciones y obligatoriedad`

→

`resolver Configuracion aplicable`

→

`determinar canales disponibles`

→

`determinar canales permitidos`

→

`seleccionar canal efectivo`

→

`determinar destino concreto`

→

`programar cuando corresponda`

→

`revisar el hecho de origen antes de ejecutar una comunicación pendiente`

→

`actualizar, reprogramar o cancelar cuando resulte necesario`

→

`realizar intento`

→

`conservar Fecha, canal y destino`

→

`determinar Resultado del intento`

→

`registrar error cuando corresponda`

→

`determinar si procede reintento`

→

`realizar sucesivos intentos cuando corresponda`

→

`registrar entrega`

→

`registrar lectura cuando sea conocida`

→

`registrar confirmación cuando corresponda`

→

`determinar Resultado final individual`

→

`conservar histórico funcional`.

---

### 15.2. Resultado funcional

El resultado de `PRC-014` constituye:

**una comunicación funcional derivada de un hecho del dominio, materializada individualmente para cada destinatario y conservada mediante su canal efectivo, destino utilizado, programación, Fechas, intentos, reintentos y Resultado.**

Deberá poder determinarse, según corresponda:

* qué se comunicó;
* por qué;
* a quién;
* mediante qué canal;
* a qué destino;
* cuándo;
* cuántos intentos se realizaron;
* qué errores ocurrieron;
* qué reintentos fueron necesarios;
* si existió entrega;
* si se conoció lectura;
* si existió confirmación;
* y cuál fue el Resultado individual.

---

### 15.3. Resultado previo a la ejecución

Antes del intento podrá existir una Notificacion:

* generada;
* pendiente;
* programada;
* actualizada;
* reprogramada;
* o preparada para envío.

Estos Estados no deberán interpretarse como comunicación realizada.

---

### 15.4. Resultado efectivo

Después de los intentos podrá determinarse, por destinatario:

* entregada;
* no entregada;
* fallida;
* pendiente de reintento;
* leída;
* confirmada;
* cancelada;
* imposible;
* u otro Resultado admitido.

Una Notificacion con múltiples destinatarios podrá disponer de varios de estos Resultados simultáneamente.

---

### 15.5. Resultado histórico

Cuando la comunicación haya sido realizada deberá poder determinarse qué contexto fue efectivo en aquel momento.

Especialmente:

* Plantilla o contenido;
* destinatario;
* canal;
* destino;
* Fecha;
* intentos;
* errores;
* reintentos;
* preferencias aplicables cuando resulten necesarias;
* Configuracion efectiva cuando resulte relevante;
* y Resultado.

Los valores actuales no deberán sustituir este contexto.

---

### 15.6. Posibles consecuencias

`PRC-014` podrá producir, según corresponda:

* Notificacion generada;
* destinatarios materializados;
* comunicación programada;
* comunicación actualizada;
* comunicación reprogramada;
* comunicación cancelada;
* intento realizado;
* error registrado;
* reintento programado;
* reintento realizado;
* entrega registrada;
* lectura registrada;
* confirmación registrada;
* Resultado individual;
* Resultado agregado;
* imposibilidad de comunicación;
* necesidad de otro canal;
* necesidad de otro destino;
* o cualquier otra consecuencia propia de la comunicación.

---

### 15.7. Hechos que no produce por sí mismo

`PRC-014` no constituye por sí mismo:

* creación o modificación del hecho funcional originador;
* incorporación de Alumno;
* realización de Practica;
* participación en Examen;
* reprogramación de actividad;
* asignación de Recurso;
* Desplazamiento;
* acreditación de requisito;
* ObligacionEconomica;
* Pago;
* asignación de Rol;
* asignación de Permiso;
* emisión de Titulo;
* ni cierre de Acta.

---

### 15.8. Principio de resultado consolidado

El resultado consolidado de `PRC-014` deberá interpretarse conforme al siguiente principio:

**el proceso conserva la comunicación como hecho funcional propio, individualizado por destinatario y diferenciando siempre entre generación, programación, ejecución, intento, entrega, lectura, confirmación y Resultado.**

Por tanto:

* origen no equivale a Notificacion;
* Notificacion no equivale a NotificacionDestinatario;
* generación no equivale a envío;
* programación no equivale a ejecución;
* intento no equivale a entrega;
* entrega no equivale a lectura;
* lectura no equivale a confirmación;
* fallo individual no equivale a fallo global;
* comunicación no equivale al hecho comunicado;
* y modificación posterior no deberá reescribir el histórico funcional.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-002 — Preparar un Acta`.
* `PRC-003 — Incorporar un Alumno a un Acta`.
* `PRC-004 — Gestionar la realización de una Practica`.
* `PRC-006 — Gestionar la participación en una convocatoria de Examen`.
* `PRC-008 — Trasladar un Alumno entre Actas`.
* `PRC-009 — Gestionar un cambio de titulación`.
* `PRC-010 — Planificar y reprogramar una actividad`.
* `PRC-011 — Asignar recursos a una actividad`.
* `PRC-012 — Gestionar un Desplazamiento`.
* `PRC-013 — Acreditar un requisito mediante evidencia`.
* `PRC-015 — Gestionar obligaciones económicas y Pagos`.
* `PRC-016 — Gestionar asignaciones de seguridad`.
* `PRC-017 — Cerrar un Acta`.

El catálogo de procesos confirma la denominación y orden de `PRC-014`, `PRC-015`, `PRC-016` y `PRC-017`.

---

### 16.2. Dominio

* `DOM-000 — Mapa del dominio`.
* `DOM-001 — Glosario del dominio`.
* `DOM-002 — Reglas de negocio del dominio`.
* `DOM-003 — Modelo conceptual del dominio`.

---

### 16.3. Requisitos funcionales

* `RF-000 — Marco y catálogo de requisitos funcionales`.
* `RF-NOT-001 — Relacionar una Notificacion con su origen funcional`.
* `RF-NOT-002 — Representar individualmente los destinatarios mediante NotificacionDestinatario`.
* `RF-NOT-003 — Determinar el canal efectivo respetando PreferenciaComunicacion`.
* `RF-NOT-004 — Programar y revisar Notificaciones pendientes`.
* `RF-NOT-005 — Conservar el Resultado y el destino de cada comunicación individual`.
* `RF-NOT-006 — Preservar las Notificaciones generadas frente a cambios de PlantillaNotificacion`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas`.
* `RF-CFG-001 — Resolver la Configuracion efectiva`.
* `RF-CFG-002 — Conservar el efecto histórico de la Configuracion efectiva`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.

`RF-000` mantiene el área NOT mediante una secuencia estable `RF-NOT-001` a `RF-NOT-006`.

La trazabilidad funcional directa de `PRC-014` queda establecida en la sección 11.

Los requisitos contextuales relacionados se encuentran igualmente documentados en dicha sección y no forman parte del recuento de requisitos funcionales directos.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-014` quedan establecidas en la sección 12.

---
