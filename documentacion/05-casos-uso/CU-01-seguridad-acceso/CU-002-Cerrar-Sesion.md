# CU-002 — Cerrar sesión

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ----------------------------------------------------------------------------------------------------- |
| **Documento** | Cerrar sesión |
| **Identificador** | `CU-002` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-25 |
| **Última revisión** | 2026-09-25 |
| **Descripción** | Describe cómo un Usuario finaliza de forma controlada su contexto de acceso autenticado al Sistema. |
| **Documentos relacionados** | `CU-000`, `CU-001`, `DOM-002`, `DOM-003`, `RF-000`, `Plantilla-Caso-de-Uso.md` |
| **Dependencias** | Existencia de un contexto de acceso autenticado correspondiente al `Usuario` |
| **Palabras clave** | usuario, cierre de sesión, acceso, contexto autenticado, seguridad, auditoría |

---

## Índice

1. [Propósito](#1-propósito)
2. [Identificación funcional](#2-identificación-funcional)
3. [Alcance](#3-alcance)
4. [Actores](#4-actores)
5. [Disparador](#5-disparador)
6. [Precondiciones](#6-precondiciones)
7. [Flujo principal](#7-flujo-principal)
8. [Flujos alternativos](#8-flujos-alternativos)
9. [Excepciones](#9-excepciones)
10. [Postcondiciones](#10-postcondiciones)
11. [Reglas de negocio relacionadas](#11-reglas-de-negocio-relacionadas)
12. [Requisitos funcionales relacionados](#12-requisitos-funcionales-relacionados)
13. [Procesos relacionados](#13-procesos-relacionados)
14. [Auditoría](#14-auditoría)
15. [Notificaciones y comunicaciones](#15-notificaciones-y-comunicaciones)
16. [Conceptos del dominio implicados](#16-conceptos-del-dominio-implicados)
17. [Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
18. [Correspondencia UML canónica](#18-correspondencia-uml-canónica)
19. [Criterios de aceptación](#19-criterios-de-aceptación)
20. [Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)

---

## 1. Propósito

Permitir que un `Usuario` autenticado finalice de forma controlada su contexto de acceso al Sistema.

El cierre de sesión deberá garantizar que el contexto autenticado finalizado no pueda continuar utilizándose como contexto válido de acceso.

Cuando existan operaciones en curso o cambios pendientes que puedan verse afectados por el cierre voluntario, el Sistema deberá evitar que la finalización de la sesión provoque automáticamente una decisión funcional sobre dichas operaciones.

Cerrar sesión no equivale por sí mismo a:

- guardar cambios;
- confirmar una operación;
- cancelar una actuación;
- revertir información;
- abandonar cambios;
- ni finalizar un proceso funcional.

---

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| **Grupo funcional** | `CU-01-seguridad-acceso` |
| **Actor principal** | `Usuario` |
| **Actores secundarios** | Ninguno identificado actualmente |
| **Prioridad** | Pendiente de priorización |
| **Proceso principal** | No identificado actualmente |
| **Requisitos relacionados** | `RF-SEG-004` como requisito directo |
| **Reglas relacionadas** | `RN-SEG-010` como regla directa; `RN-SEG-007`, `RN-SEG-008` y `RN-AUD-003` como reglas relacionadas |

`RF-SEG-004 — Cerrar sesión de Usuario` constituye el requisito funcional directo de `CU-002`.

`RN-SEG-010 — Cierre de sesión de Usuario` constituye su regla de negocio directa.

No se identifica actualmente un proceso `PRC-NNN` específico de cierre de sesión.

Esta ausencia no invalida el caso de uso, ya que la familia `CU` no requiere correspondencia obligatoria uno a uno entre procesos y casos de uso.

---

## 3. Alcance

### 3.1. Incluye

Este caso de uso comprende:

- la solicitud voluntaria de cierre de sesión por parte del `Usuario`;
- la identificación del contexto autenticado que debe finalizar;
- la detección, cuando resulte funcionalmente posible, de operaciones en curso o cambios pendientes que puedan verse afectados;
- la advertencia al `Usuario` cuando el cierre pueda producir pérdida de información, incoherencia o interrupción de una actuación pendiente;
- la coordinación con la operación funcional responsable para determinar qué tratamiento corresponde a dicha actuación pendiente;
- la finalización controlada del contexto autenticado;
- la imposibilidad de continuar utilizando dicho contexto como sesión válida;
- la confirmación del cierre al `Usuario` cuando resulte posible;
- y la trazabilidad de la actuación conforme a las reglas aplicables.

También contempla el tratamiento funcional de cierres no voluntarios cuando un fallo o causa de seguridad obligue a finalizar un contexto autenticado.

### 3.2. No incluye

Este caso de uso no define por sí mismo:

- cómo debe guardarse una operación pendiente;
- cómo debe cancelarse;
- cómo debe revertirse;
- cómo debe confirmarse;
- cómo debe resolverse una transacción funcional incompleta;
- ni qué consecuencias concretas tiene la interrupción sobre cada proceso del dominio.

Estas decisiones corresponden al caso de uso, proceso, regla o requisito responsable de la operación afectada.

Tampoco define:

- sesiones HTTP;
- cookies;
- tokens;
- invalidación técnica concreta;
- almacenamiento temporal;
- mecanismos de cliente o navegador;
- endpoints;
- controladores;
- middleware;
- ni otras decisiones de implementación.

---

## 4. Actores

### 4.1. Actor principal

**`Usuario`**

Representa la identidad de acceso autenticada que solicita finalizar su contexto de acceso.

Para iniciar voluntariamente `CU-002`, el actor deberá disponer de un contexto autenticado cuya finalización pueda solicitar.

### 4.2. Actores secundarios

No se identifican actualmente actores secundarios externos.

No deberán considerarse actores:

- el Sistema;
- `Auditoria`;
- mecanismos de sesión;
- servicios internos;
- procesos funcionales afectados;
- ni componentes técnicos encargados posteriormente de materializar la finalización del contexto autenticado.

Una operación funcional en curso podrá condicionar el cierre, pero no se convierte por ello en actor UML.

---

## 5. Disparador

El flujo voluntario comienza cuando un `Usuario` autenticado solicita cerrar su sesión.

También podrán producirse cierres no voluntarios derivados de:

- pérdida de las condiciones necesarias para mantener de forma segura el contexto autenticado;
- fallo del Sistema;
- decisión de seguridad;
- u otra causa que posteriormente establezcan las reglas aplicables.

Los cierres no voluntarios deberán distinguirse del cierre solicitado directamente por el actor.

---

## 6. Precondiciones

Para el cierre voluntario deberá existir:

1. un `Usuario` autenticado;
2. un contexto de acceso autenticado actualmente vigente para dicho Usuario;
3. y posibilidad funcional de solicitar su finalización.

No se establece como precondición que:

- no existan operaciones en curso;
- no existan cambios pendientes;
- todas las actuaciones hayan finalizado;
- ni todo el contenido haya sido guardado.

La existencia de operaciones o cambios pendientes deberá evaluarse durante el caso cuando pueda afectar al cierre.

---

## 7. Flujo principal

1. El `Usuario` solicita cerrar su sesión.
2. El Sistema identifica el contexto autenticado que debe finalizar.
3. El Sistema comprueba, cuando resulte funcionalmente posible, si existen operaciones en curso o cambios pendientes que puedan verse afectados por el cierre.
4. El Sistema determina que no existe ninguna actuación pendiente que requiera una decisión previa del `Usuario`.
5. El Sistema inicia la finalización controlada del contexto autenticado.
6. El Sistema finaliza dicho contexto.
7. El Sistema garantiza que el contexto finalizado no pueda continuar utilizándose como sesión válida.
8. El Sistema registra la actuación conforme a las reglas de trazabilidad aplicables.
9. El Sistema informa al `Usuario`, cuando resulte posible, de que la sesión ha finalizado.

---

## 8. Flujos alternativos

### A1. Existen operaciones en curso o cambios pendientes

Desde el paso 3 del flujo principal, el Sistema detecta una actuación que podría verse afectada por el cierre.

1. El Sistema informa al `Usuario` de que existen operaciones en curso o cambios pendientes.
2. El Sistema indica que el cierre puede interrumpir o afectar a dichas actuaciones.
3. La operación funcional responsable determina qué decisiones admite.

Según dicha operación podrá resultar posible, entre otras alternativas:

- regresar a la operación y continuarla;
- confirmar o finalizar la actuación cuando proceda;
- guardar los cambios cuando exista esa posibilidad funcional;
- abandonar los cambios cuando esté permitido;
- cancelar la operación;
- o aplicar otro tratamiento definido por sus propias reglas.

`CU-002` no deberá inventar cuál de estas posibilidades existe.

Si el `Usuario` decide no cerrar la sesión:

- `CU-002` finaliza sin cerrar el contexto autenticado.

Si las operaciones pendientes quedan resueltas de forma que el cierre pueda continuar:

- el caso retorna al paso 5 del flujo principal.

### A2. El Usuario cancela el cierre

Antes de que el contexto autenticado haya sido finalizado, el `Usuario` podrá cancelar la solicitud de cierre cuando el recorrido funcional lo permita.

Resultado:

- la sesión permanece autenticada;
- no se registra un cierre de sesión realizado;
- y las operaciones existentes conservan su situación previa.

La solicitud cancelada podrá hacerse trazable únicamente cuando exista una regla que así lo exija.

---

## 9. Excepciones

### E1. No puede determinarse de forma fiable la situación del contexto autenticado

Si durante el cierre el Sistema no puede determinar de forma fiable la situación del contexto autenticado, no deberá presentar al `Usuario` un resultado de cierre satisfactorio que no pueda garantizar.

Cuando la incidencia impida determinar si el contexto continúa siendo válido, deberá aplicarse el tratamiento seguro establecido por las reglas de seguridad correspondientes.

La incidencia deberá hacerse trazable cuando corresponda.

Si requiere intervención posterior, deberá originarse la comunicación adecuada conforme a las reglas aplicables.

---

### E2. Fallo durante la finalización del contexto autenticado

Si se produce un fallo mientras el Sistema está finalizando el contexto autenticado, no deberá suponerse automáticamente que:

- el cierre se completó correctamente;
- el contexto continúa siendo válido;
- ni las operaciones funcionales que estuvieran en curso han sido confirmadas, canceladas, guardadas o abandonadas.

Cuando el Sistema vuelva a encontrarse en condiciones de determinar la situación, deberá establecer de forma fiable el estado del contexto autenticado.

Si no puede garantizarse que dicho contexto continúa siendo seguro y válido, no deberá permitirse su utilización como sesión activa.

Las operaciones funcionales afectadas conservarán la situación que les corresponda conforme a sus propias reglas.

`CU-002` no deberá modificar su `Resultado` únicamente como consecuencia del fallo producido durante el cierre de sesión.

---

### E3. Interrupción no controlada

El contexto autenticado podrá verse afectado por una interrupción no controlada producida, entre otras causas, por:

- cierre inesperado de la aplicación;
- finalización del cliente por el sistema operativo;
- pérdida de alimentación;
- fallo del dispositivo;
- pérdida de conectividad;
- fallo del Sistema;
- o cualquier otra circunstancia que impida completar ordenadamente la ejecución.

En estos casos no podrá dependerse de una advertencia previa al `Usuario`.

Cuando posteriormente vuelva a estar disponible el Sistema o el cliente correspondiente, deberá poder determinarse la situación del contexto autenticado conforme a los mecanismos de recuperación aplicables.

La interrupción no deberá utilizarse por sí misma para reinterpretar el estado funcional de las operaciones que estuvieran en curso.

La recuperación general de operaciones interrumpidas no pertenece a `CU-002` y deberá resolverse conforme a los principios arquitectónicos y mecanismos funcionales o técnicos responsables.

---

### E4. Información local pendiente de sincronización

Cuando un cliente permita funcionamiento sin conexión y exista información local válida pendiente de sincronización, el cierre de sesión no deberá:

- eliminar automáticamente dicha información;
- considerarla automáticamente sincronizada;
- confundirla con cambios todavía no consolidados localmente;
- ni alterar su significado funcional.

Cuando un cierre voluntario pueda afectar a la conservación o recuperación posterior de dicha información, el Sistema deberá advertir al `Usuario` antes de completar el cierre siempre que resulte posible solicitar su decisión.

La información consolidada localmente y pendiente de sincronización deberá conservar la situación que corresponda conforme a la arquitectura de sincronización aplicable.

`CU-002` no determina:

- el mecanismo de almacenamiento local;
- la estrategia de sincronización;
- la resolución de conflictos;
- los mecanismos de reintento;
- ni la reconciliación posterior.

---

### E5. No puede comprobarse la existencia de operaciones pendientes

Cuando, debido a un fallo o limitación del contexto de ejecución, el Sistema no pueda comprobar de forma fiable si existen operaciones en curso o cambios pendientes, no deberá interpretar dicha imposibilidad como confirmación de que no existen.

El tratamiento deberá preservar la seguridad del cierre y evitar, en la medida funcionalmente posible, que una ausencia de información provoque:

- pérdida silenciosa de trabajo;
- confirmación involuntaria;
- cancelación involuntaria;
- abandono involuntario;
- o modificación incorrecta del `Resultado` de una operación.

La respuesta concreta dependerá de las capacidades disponibles y de las reglas de la operación afectada.

---

### E6. Fallo al registrar la trazabilidad del cierre

Cuando se produzca un fallo en el mecanismo de trazabilidad asociado al cierre deberá distinguirse entre:

- la situación efectiva del contexto autenticado;
- y la posibilidad de registrar correctamente la actuación.

Un fallo de `Auditoria` no deberá provocar que un contexto ya finalizado vuelva a considerarse activo.

Tampoco deberá registrarse como cierre satisfactorio un contexto cuya finalización no haya podido determinarse de forma fiable.

Cuando la ausencia de trazabilidad constituya una incidencia que requiera intervención deberá generarse la comunicación correspondiente conforme a las reglas aplicables.

---

## 10. Postcondiciones

### 10.1. En caso de éxito

Cuando `CU-002` finalice satisfactoriamente:

1. el contexto autenticado correspondiente habrá sido finalizado;
2. dicho contexto no podrá continuar utilizándose como sesión válida;
3. el cierre habrá quedado diferenciado de cualquier decisión funcional sobre operaciones que estuvieran en curso;
4. las actuaciones pendientes conservarán el estado determinado por sus propios procesos o casos de uso;
5. la actuación será trazable conforme a las reglas aplicables;
6. y el `Usuario` será informado del cierre cuando resulte posible.

El éxito de `CU-002` no implica que toda información local haya sido sincronizada.

Cuando exista información consolidada localmente pendiente de sincronización, esta deberá conservar su situación correspondiente.

### 10.2. Cuando el Usuario cancela el cierre

Cuando el `Usuario` cancele voluntariamente el cierre antes de que el contexto haya sido finalizado:

- el contexto autenticado continuará vigente;
- no se considerará realizado el cierre de sesión;
- y las operaciones existentes conservarán la situación que tuvieran.

### 10.3. En caso de fallo

Cuando `CU-002` no pueda completarse normalmente:

- no deberá declararse un cierre satisfactorio sin poder garantizarlo;
- no deberá reinterpretarse automáticamente el estado de las operaciones funcionales afectadas;
- deberá preservarse la información necesaria para determinar posteriormente la situación cuando corresponda;
- y la incidencia deberá hacerse trazable o comunicarse cuando las reglas aplicables así lo requieran.

Cuando no pueda garantizarse que un contexto autenticado continúa siendo seguro y válido, no deberá permitirse su utilización como sesión activa.

---

## 11. Reglas de negocio relacionadas

### 11.1. Regla directa

#### RN-SEG-010 — Cierre de sesión de Usuario

`RN-SEG-010` constituye la regla de negocio directa y nuclear de `CU-002`.

Establece que un `Usuario` autenticado deberá poder solicitar la finalización controlada de su contexto de acceso autenticado.

Determina además que:

- el contexto finalizado no podrá continuar utilizándose como sesión válida;
- deberá conservarse la trazabilidad correspondiente;
- el cierre deberá mantenerse diferenciado de la finalización, confirmación, cancelación o abandono de operaciones funcionales;
- cuando existan actuaciones pendientes que puedan resultar afectadas deberá advertirse al `Usuario` antes de completar un cierre voluntario siempre que todavía resulte posible solicitar su decisión;
- y los cierres no voluntarios deberán conservar el tratamiento funcional correspondiente a las operaciones afectadas.

**Clasificación:** regla de negocio directa y nuclear.

### 11.2. Reglas de seguridad relacionadas

#### RN-SEG-007 — Trazabilidad de acceso y cierre de sesión

`RN-SEG-007` resulta directamente relacionada con `CU-002` al establecer la trazabilidad necesaria para los resultados relevantes de acceso y cierre de sesión.

El cierre satisfactorio y las situaciones de fallo que deban conservarse deberán hacerse trazables conforme a esta regla.

**Clasificación:** regla de negocio transversal y contextual.

---

#### RN-SEG-008 — Tratamiento de fallos que impiden el acceso seguro

`RN-SEG-008` resulta aplicable cuando un fallo del Sistema impide determinar de forma fiable una situación necesaria para mantener un contexto de acceso seguro.

`CU-002` deberá respetar este principio especialmente cuando una interrupción o fallo impida conocer con certeza si el contexto autenticado continúa siendo válido.

**Clasificación:** regla de negocio transversal y contextual.

### 11.3. Regla de auditoría relacionada

#### RN-AUD-003 — Actuaciones auditables

`RN-AUD-003` establece el principio general de trazabilidad para las actuaciones relevantes.

Cuando el cierre de sesión, su causa o una incidencia asociada deban hacerse auditables, deberá poder conservarse la información necesaria conforme a esta regla.

`Auditoria` no deberá utilizarse como sustituto:

- del estado efectivo del contexto autenticado;
- del estado funcional de una operación pendiente;
- del histórico funcional;
- ni de los mecanismos de recuperación correspondientes.

**Clasificación:** regla de negocio transversal y contextual.

### 11.4. Reglas fuera de la trazabilidad directa

No deberán incorporarse como reglas internas de `CU-002` aquellas cuyo objeto principal sea:

- determinar la autorización efectiva para una operación protegida;
- gestionar `UsuarioRol`;
- gestionar `PermisoRol`;
- modificar credenciales;
- recuperar credenciales;
- resolver el contenido funcional de una operación pendiente;
- gestionar sincronización;
- resolver conflictos de datos;
- recuperar operaciones interrumpidas;
- ni determinar la persistencia técnica de información.

Estas responsabilidades podrán condicionar el contexto en el que se produce el cierre, pero no deberán convertirse por ello en reglas propias de `CU-002`.

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisito funcional directo

#### RF-SEG-004 — Cerrar sesión de Usuario

`RF-SEG-004` constituye el requisito funcional directo y nuclear de `CU-002`.

Establece la capacidad del Sistema para permitir que un `Usuario` autenticado finalice de forma controlada su contexto de acceso.

El requisito deberá garantizar que:

- el contexto autenticado correspondiente pueda finalizarse;
- no pueda continuar utilizándose como sesión válida después de su cierre;
- las operaciones funcionales pendientes no sean confirmadas, canceladas, guardadas, abandonadas o reinterpretadas automáticamente por el mero cierre de sesión;
- y las situaciones relevantes puedan hacerse trazables conforme a las reglas aplicables.

### 12.2. Requisitos transversales relacionados

Los requisitos generales de auditoría y comunicación podrán resultar aplicables cuando:

- el cierre deba hacerse trazable;
- se produzca una incidencia relevante;
- una interrupción requiera intervención;
- o resulte necesario informar a un responsable.

Su aplicación deberá mantenerse diferenciada de la responsabilidad principal de `RF-SEG-004`.

### 12.3. Funcionamiento sin conexión y recuperación

El funcionamiento sin conexión, la recuperación tras interrupciones y las propiedades de resiliencia del Sistema constituyen responsabilidades transversales que podrán originar requisitos no funcionales específicos.

`CU-002` únicamente deberá reflejar aquellas consecuencias que afecten directamente al comportamiento observable del cierre de sesión.

No deberá definir por sí mismo:

- atomicidad técnica;
- transacciones;
- `commit`;
- `rollback`;
- almacenamiento local;
- journaling;
- reintentos;
- idempotencia;
- reconciliación;
- ni otros mecanismos técnicos de recuperación.

---

## 13. Procesos relacionados

### 13.1. Proceso principal

Actualmente no se identifica un proceso `PRC-NNN` cuyo objetivo principal sea:

**Cerrar sesión de Usuario.**

Por tanto:

**Proceso principal:** No identificado actualmente.

La ausencia de un proceso específico no invalida `CU-002`.

El cierre de sesión representa una interacción funcional suficientemente identificable entre el `Usuario` y el Sistema sin necesidad de crear artificialmente un proceso independiente únicamente para mantener una correspondencia entre familias documentales.

### 13.2. Relación con PRC-016

`PRC-016 — Gestionar asignaciones de seguridad` se considera relacionado con el ámbito general de seguridad, pero no constituye el proceso principal de `CU-002`.

`PRC-016` gestiona las asignaciones que permiten determinar autorizaciones.

`CU-002` finaliza un contexto de acceso autenticado.

Por tanto:

**gestionar asignaciones de seguridad ≠ cerrar sesión**

El cierre de sesión tampoco deberá modificar automáticamente:

- `UsuarioRol`;
- `PermisoRol`;
- `Rol`;
- `Permiso`;
- ni las asignaciones de seguridad vigentes.

### 13.3. Procesos funcionales en curso

Cuando durante `CU-002` exista una operación perteneciente a otro proceso funcional, dicho proceso continuará siendo responsable de determinar:

- si puede guardarse;
- si puede confirmarse;
- si puede cancelarse;
- si puede abandonarse;
- si debe impedir temporalmente el cierre;
- qué información debe conservarse;
- y cómo debe recuperarse posteriormente cuando resulte necesario.

`CU-002` deberá coordinarse con esa responsabilidad sin absorberla.

---

## 14. Auditoría

### 14.1. Principio general

El cierre de sesión deberá poder hacerse trazable conforme a `RN-SEG-007`, `RN-SEG-010` y las reglas generales de `Auditoria` que resulten aplicables.

La trazabilidad deberá permitir diferenciar, cuando corresponda:

- cierre voluntario solicitado por el `Usuario`;
- cierre no voluntario;
- cierre producido por una causa de seguridad;
- fallo durante el cierre;
- e interrupción que impida determinar inicialmente el resultado.

### 14.2. Información relevante

Cuando corresponda auditar una actuación relacionada con `CU-002`, deberá poder conservarse la información necesaria para identificar, según resulte aplicable:

- qué ocurrió;
- cuándo ocurrió;
- qué `Usuario` estaba asociado al contexto;
- cuál fue el origen de la actuación;
- cuál fue el resultado conocido;
- y qué causa produjo un cierre no voluntario cuando pueda determinarse.

No deberán almacenarse innecesariamente en `Auditoria` datos técnicos o sensibles que no resulten necesarios para la trazabilidad.

### 14.3. Auditoría y operaciones pendientes

La existencia de una operación funcional pendiente no deberá provocar que `CU-002` registre como parte del cierre decisiones que pertenecen realmente a dicha operación.

Si una operación:

- se guarda;
- se confirma;
- se cancela;
- se abandona;
- se revierte;
- o queda pendiente,

la trazabilidad de esa decisión corresponderá al mecanismo responsable de dicha actuación.

El registro de cierre de sesión deberá mantenerse diferenciado.

### 14.4. Auditoría y recuperación

`Auditoria` podrá aportar información útil para analizar una interrupción o reconstruir qué actuaciones se produjeron.

No deberá utilizarse por sí sola para determinar:

- el estado funcional de una operación;
- si una modificación local está pendiente de sincronización;
- si una transacción técnica fue consolidada;
- si existe un conflicto;
- ni qué mecanismo de recuperación debe aplicarse.

Estas responsabilidades deberán resolverse mediante el estado funcional y los mecanismos arquitectónicos, de diseño o implementación correspondientes.

---

## 15. Notificaciones y comunicaciones

### 15.1. Cierre ordinario

El cierre voluntario satisfactorio no deberá generar por sí mismo una `Notificacion` del dominio.

La confirmación inmediata al `Usuario` de que su sesión ha finalizado forma parte de la interacción de `CU-002` y no deberá interpretarse automáticamente como una comunicación gestionada mediante `PRC-014`.

Del mismo modo, la advertencia previa sobre:

- operaciones en curso;
- cambios pendientes;
- información local pendiente;
- o cualquier circunstancia que pueda verse afectada por el cierre

forma parte de la interacción del propio caso de uso cuando se muestra directamente al `Usuario`.

---

### 15.2. Incidencias que requieren intervención

Cuando durante el cierre se produzca una incidencia que requiera intervención administrativa o técnica, deberá originarse la necesidad de comunicación correspondiente.

Podrán resultar relevantes, entre otras situaciones:

- imposibilidad persistente de determinar la situación del contexto autenticado;
- fallo que impida finalizar de forma segura el contexto;
- inconsistencia detectada tras una interrupción;
- imposibilidad de recuperar correctamente información cuya conservación resulte necesaria;
- fallo reiterado de un mecanismo necesario para el cierre;
- o cualquier otra incidencia cuya resolución no pueda realizarse automáticamente.

El destinatario funcional deberá ser el responsable, administrador o agente competente para tratar la incidencia según la organización y las reglas aplicables.

`CU-002` no deberá determinar:

- la Persona concreta;
- el Usuario concreto;
- la dirección de correo;
- el número de teléfono;
- el canal;
- la plantilla;
- ni el mecanismo técnico de envío.

Estas responsabilidades corresponden al proceso general de comunicación.

---

### 15.3. Contenido de la comunicación de incidencia

La comunicación deberá contener información funcional suficiente para comprender y tratar la incidencia sin exponer datos sensibles innecesarios.

Podrá incluir, cuando corresponda:

- naturaleza de la incidencia;
- momento en que se produjo;
- contexto afectado;
- Usuario relacionado cuando pueda determinarse legítimamente;
- Resultado conocido;
- situación pendiente de comprobación;
- y referencia suficiente para facilitar su diagnóstico.

Los detalles técnicos internos deberán conservarse mediante los mecanismos de diagnóstico correspondientes cuando resulte necesario, sin incorporarlos indiscriminadamente a una comunicación funcional.

---

### 15.4. Fallo de la propia comunicación

Un fallo al comunicar una incidencia no deberá:

- modificar el Resultado del cierre de sesión;
- reactivar una sesión ya finalizada;
- considerar resuelta la incidencia;
- ni eliminar la necesidad de tratamiento correspondiente.

La comunicación fallida deberá conservar su propio Resultado y podrá estar sujeta a reintento conforme a `PRC-014`.

Deberán mantenerse diferenciados:

**incidencia funcional o técnica**

y

**Resultado de su comunicación**.

---

## 16. Conceptos del dominio implicados

### 16.1. `Usuario`

Representa la identidad de acceso asociada al contexto autenticado cuya finalización se solicita o se produce.

En un cierre voluntario constituye el actor principal de `CU-002`.

La finalización de su sesión no deberá modificar por sí misma:

- la existencia del `Usuario`;
- sus Roles;
- sus Permisos;
- sus asignaciones de seguridad;
- ni su posible asociación con `Persona`.

---

### 16.2. Contexto autenticado

Representa funcionalmente la situación mediante la cual el Sistema reconoce una identidad `Usuario` como autenticada.

`CU-002` tiene como objetivo principal finalizar dicho contexto de forma controlada.

La representación técnica posterior del contexto autenticado queda fuera del alcance del caso de uso.

---

### 16.3. Operación en curso

Representa cualquier actuación funcional que todavía no haya alcanzado una situación que permita ignorarla de forma segura al cerrar la sesión.

No constituye necesariamente una entidad o clase del dominio.

Su tratamiento dependerá del caso de uso, proceso, regla o requisito responsable de la operación concreta.

---

### 16.4. Cambios pendientes

Representan información o decisiones todavía no resueltas cuya pérdida, confirmación, cancelación o abandono no deberá deducirse automáticamente del cierre de sesión.

Deberán mantenerse diferenciados de la información ya consolidada localmente pero pendiente de sincronización.

---

### 16.5. `Auditoria`

Permite conservar la trazabilidad correspondiente al cierre de sesión y a las incidencias relacionadas cuando proceda.

No constituye por sí sola:

- el estado del contexto autenticado;
- el estado funcional de las operaciones en curso;
- un mecanismo de sincronización;
- ni el mecanismo general de recuperación.

---

### 16.6. `Notificacion`

Podrá originarse cuando una incidencia asociada al cierre requiera una comunicación funcional a un responsable o administrador.

La `Notificacion` no constituye el fallo ni sustituye su tratamiento.

Representa la comunicación derivada de dicho hecho cuando corresponda.

---

### 16.7. `Resultado`

Podrá resultar necesario para diferenciar el desenlace conocido de:

- cierre voluntario;
- cierre no voluntario;
- fallo durante el cierre;
- comunicación;
- u otras actuaciones relacionadas.

El Resultado de una operación funcional en curso deberá mantenerse diferenciado del Resultado de `CU-002`.

---

### 16.8. Conceptos arquitectónicos relacionados

Podrán existir situaciones como:

- información pendiente de sincronización;
- operación interrumpida;
- conflicto;
- reconciliación;
- o recuperación posterior.

Estas situaciones resultan relevantes para comprender determinadas excepciones de `CU-002`, pero no deberán convertirse automáticamente en nuevas entidades del dominio.

Su representación definitiva corresponderá a las fuentes arquitectónicas, funcionales o de diseño que resulten responsables.

---

## 17. Relaciones con otros casos de uso

### 17.1. `CU-001 — Iniciar sesión`

`CU-001` y `CU-002` mantienen una relación funcional clara:

- `CU-001` establece un contexto autenticado;
- `CU-002` finaliza un contexto autenticado.

Sin embargo, esta relación funcional no implica una relación UML `<<include>>` ni `<<extend>>`.

Ambos casos constituyen objetivos independientes del actor.

| Caso de uso | Relación funcional | Relación UML candidata | Estado de decisión |
| --- | --- | --- | --- |
| `CU-001` | Establece el contexto autenticado que posteriormente puede finalizar `CU-002` | Ninguna | Confirmada |

---

### 17.2. `CU-003 — Recuperar credenciales`

`CU-003 — Recuperar credenciales` pertenece al mismo grupo funcional de seguridad y acceso, pero no forma parte del cierre de sesión.

`CU-003` permite que un `Usuario` recupere de forma controlada su capacidad de autenticación cuando no pueda utilizar normalmente las credenciales o evidencias requeridas.

Una recuperación satisfactoria no establece automáticamente un contexto autenticado.

Por tanto:

- `CU-002` finaliza un contexto autenticado existente;
- `CU-003` recupera la capacidad necesaria para autenticarse;
- y ambos constituyen objetivos funcionales independientes.

No se identifica relación UML `<<include>>` ni `<<extend>>` entre ambos casos de uso.

---

### 17.3. `CU-004 — Cambiar credenciales`

`CU-004 — Cambiar credenciales` constituye un objetivo funcional independiente y puede ejecutarse en los contextos admitidos por sus propias condiciones, pero cambiar credenciales no equivale a cerrar sesión.

Conforme a `CU-004` y `RN-SEG-012`, un cambio satisfactorio no cierra automáticamente otros contextos autenticados existentes. Cuando un contexto deba finalizar por una causa específica, su cierre deberá tratarse conforme a la fuente responsable correspondiente.

No se identifica por esta relación una asociación UML `<<include>>` ni `<<extend>>` entre `CU-002` y `CU-004`.

---

### 17.4. Casos de uso de operaciones pendientes

Una operación en curso podrá corresponder a cualquier otro caso de uso del Sistema.

La existencia de trabajo pendiente durante el cierre no implica que `CU-002` deba incorporar mediante `<<include>>` todos los casos potencialmente afectados.

Cada caso conservará su propia responsabilidad funcional.

---

## 18. Correspondencia UML canónica

### 18.0. Criterio de separación canónico–implementación

Esta sección conserva las decisiones UML propias de este caso de uso: elemento `Use Case`, actores, asociaciones, relaciones, `Documentation` canónica y evaluación de diagramas derivados. La materialización de estos elementos se rige por `NOM-004 — Implementación del modelo UML en Visual Paradigm` y por `CU-002-Implementacion-Visual-Paradigm.md`; este documento conserva únicamente su significado y decisiones UML canónicas.

Las referencias a Visual Paradigm, XMI o imágenes que documenten una revisión ya realizada se consideran evidencia de materialización y no una fuente funcional independiente.

### 18.0.1. Documentation canónica del Use Case

**Name:**

`Cerrar sesión`

**Documentation:**

`Permite que un Usuario autenticado finalice de forma controlada su contexto de acceso al Sistema, garantizando que el contexto finalizado no continúe utilizándose como acceso válido y sin resolver automáticamente las operaciones funcionales pendientes.`

### 18.0.2. Documentation canónica de la asociación principal

`El Usuario solicita y participa en la finalización controlada de su contexto de acceso autenticado.`

### 18.1. Elemento UML

`CU-002` deberá poder representarse posteriormente como:

`Use Case: Cerrar sesión`

---

### 18.2. Actor

Actor principal:

`Usuario`

La asociación UML principal prevista será:

`Usuario — Cerrar sesión`

No deberán representarse como actores por el mero hecho de intervenir internamente:

- Sistema;
- `Auditoria`;
- mecanismos de sesión;
- mecanismos de recuperación;
- almacenamiento local;
- sincronización;
- ni servicios internos.

Un administrador o responsable que reciba posteriormente una comunicación de incidencia tampoco deberá incorporarse automáticamente como actor secundario de `CU-002`, ya que la comunicación derivada pertenece al proceso responsable de comunicaciones.

---

### 18.3. Use Case Diagram

`CU-002` deberá formar parte del Use Case Diagram correspondiente al grupo:

`CU-01-seguridad-acceso`

Actualmente no se identifican relaciones UML:

- `<<include>>`;
- `<<extend>>`;
- ni generalización

necesarias para representar su comportamiento.

---

### 18.4. Activity Diagram

`CU-002` presenta mayor ramificación funcional que `CU-001`, especialmente por:

- existencia de operaciones pendientes;
- cancelación del cierre;
- cierres no voluntarios;
- interrupciones;
- y posibles situaciones de recuperación.

Por ello se considera **candidato a Activity Diagram**.

No obstante, su elaboración no resulta necesaria para consolidar funcionalmente el caso de uso y podrá aplazarse hasta la fase de modelado UML.

En ese momento deberá comprobarse si el diagrama aporta claridad suficiente respecto de la especificación textual.

---

### 18.5. Sequence Diagram

`CU-002` podrá disponer posteriormente de un Sequence Diagram cuando se aborde el diseño UML.

Dicho diagrama podrá resultar especialmente útil para delimitar responsabilidades entre:

- interacción con el Usuario;
- comprobación de trabajo pendiente;
- operación funcional responsable;
- finalización del contexto autenticado;
- trazabilidad;
- comunicación de incidencias;
- y mecanismos futuros relacionados con funcionamiento offline o recuperación.

No deberán anticiparse todavía:

- clases;
- servicios;
- componentes;
- bases de datos locales;
- gestores de sesión;
- gestores de sincronización;
- ni mecanismos técnicos concretos.

El Sequence Diagram deberá derivarse del diseño vigente en el momento de su elaboración.

---

## 19. Criterios de aceptación

`CU-002` podrá considerarse funcionalmente correcto cuando se cumplan, como mínimo, los siguientes criterios:

1. un `Usuario` autenticado puede solicitar cerrar su sesión;
2. el Sistema puede identificar el contexto autenticado que debe finalizar;
3. cuando no existan actuaciones pendientes que requieran decisión previa, el contexto puede finalizarse de forma controlada;
4. un contexto finalizado no puede continuar utilizándose como sesión válida;
5. el cierre de sesión no guarda, confirma, cancela, revierte, abandona ni finaliza automáticamente una operación funcional;
6. cuando existan operaciones en curso o cambios pendientes que puedan resultar afectados, el `Usuario` es advertido antes del cierre voluntario siempre que todavía sea posible solicitar su decisión;
7. las opciones mostradas al `Usuario` respecto de una operación pendiente proceden de la responsabilidad funcional de dicha operación y no son inventadas por `CU-002`;
8. el `Usuario` puede cancelar el cierre antes de su finalización cuando el recorrido funcional lo permita;
9. cancelar el cierre mantiene vigente el contexto autenticado;
10. una interrupción no controlada no se interpreta automáticamente como cierre correcto ni como continuidad válida de la sesión;
11. cuando tras una interrupción no pueda garantizarse que el contexto continúa siendo seguro y válido, este no puede utilizarse como sesión activa;
12. el cierre no modifica automáticamente el Resultado de operaciones funcionales pendientes;
13. la información consolidada localmente pendiente de sincronización no se considera perdida ni sincronizada por el mero hecho de cerrar sesión;
14. los cambios todavía no consolidados localmente se mantienen diferenciados de la información pendiente de sincronización;
15. la integridad funcional no depende exclusivamente de que el Usuario pueda recibir una advertencia antes del cierre;
16. el cierre voluntario y el cierre no voluntario pueden hacerse trazables de forma diferenciada cuando corresponda;
17. un fallo de `Auditoria` no reactiva una sesión ya finalizada ni sustituye el estado efectivo del contexto;
18. las incidencias que requieran intervención pueden originar una comunicación al responsable correspondiente;
19. un fallo de dicha comunicación no modifica automáticamente el Resultado del cierre ni considera resuelta la incidencia;
20. `Auditoria` no se utiliza como único mecanismo de recuperación;
21. `CU-002` permanece independiente de tecnologías concretas de sesión, persistencia, sincronización o recuperación;
22. y las decisiones técnicas sobre transacciones, `commit`, `rollback`, almacenamiento offline, idempotencia o reconciliación quedan aplazadas a las fuentes de arquitectura y diseño responsables.

---

## 20. Cuestiones abiertas y estado funcional

### 20.1. Decisiones funcionales consolidadas en esta revisión

Se consideran suficientemente definidas las siguientes decisiones:

- `CU-002` constituye un caso de uso independiente;
- su actor principal es `Usuario`;
- su objetivo consiste en finalizar de forma controlada el contexto autenticado;
- cerrar sesión no equivale a resolver las operaciones funcionales pendientes;
- las operaciones afectadas conservan la responsabilidad sobre sus propios Resultados y opciones;
- el cierre voluntario deberá advertir de actuaciones pendientes cuando todavía pueda solicitarse una decisión al actor;
- la integridad del Sistema no dependerá de que toda finalización sea voluntaria y ordenada;
- deberán contemplarse interrupciones no controladas;
- la información local pendiente de sincronización deberá mantenerse diferenciada de los cambios sin consolidar;
- `Auditoria` complementará la recuperación, pero no será su único mecanismo;
- las incidencias que requieran intervención podrán originar comunicaciones mediante el proceso general correspondiente;
- y el funcionamiento offline, sincronización, recuperación técnica y mecanismos transaccionales se mantendrán fuera del diseño funcional específico de `CU-002`.

---

### 20.2. Decisiones UML posteriores

Quedan aplazadas hasta la fase de modelado:

1. confirmar si el Activity Diagram aporta suficiente valor para representar las alternativas e interrupciones de `CU-002`;
2. confirmar la necesidad y alcance del Sequence Diagram;
3. y determinar los participantes concretos de dichos diagramas sin anticipar clases o servicios técnicos.

Estas decisiones no impiden consolidar funcionalmente el caso de uso.

---

### 20.3. Evoluciones futuras no bloqueantes

Podrán requerir una revisión posterior de `CU-002`, sin constituir actualmente cuestiones abiertas que impidan su consolidación:

- definición detallada de las causas de cierre forzado;
- políticas futuras de expiración de sesiones;
- existencia de varios contextos autenticados simultáneos para un mismo `Usuario`;
- consecuencias de cambios de credenciales sobre sesiones existentes;
- incorporación de proveedores externos de identidad;
- y evolución de la arquitectura offline y de sincronización.

Estas materias deberán incorporarse únicamente cuando exista una necesidad funcional o arquitectónica suficientemente definida.

---

### 20.4. Estado funcional

`CU-002 — Cerrar sesión` queda identificado como un caso de uso funcional válido y suficientemente diferenciado.

Su objetivo principal es:

**permitir que un `Usuario` autenticado finalice de forma controlada su contexto de acceso al Sistema, preservando correctamente las operaciones e información que pudieran resultar afectadas.**

Las decisiones funcionales necesarias para esta versión se consideran suficientemente desarrolladas.

Tras completar la revisión transversal del documento completo, el caso de uso alcanza su primera versión consolidada:

**Versión 1.0 — Consolidado**.

La elaboración posterior de Activity Diagram o Sequence Diagram no impedirá por sí misma su consolidación funcional, salvo que durante el diseño se detecte una inconsistencia o una nueva necesidad funcional.

---
