# DS-002 — Cerrar sesión

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-002 — Cerrar sesión.jpg>).

**Descripción:** Especifica conceptualmente la interacción entre el `Usuario` y las responsabilidades del Sistema necesarias para finalizar de forma controlada un contexto autenticado.

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación del diagrama](#2-identificación-del-diagrama)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes](#4-fuentes)
5. [5. Nivel de representación](#5-nivel-de-representación)
6. [6. Participantes](#6-participantes)
7. [7. Interacción principal](#7-interacción-principal)
8. [8. Operaciones pendientes](#8-operaciones-pendientes)
9. [9. Cancelación del cierre](#9-cancelación-del-cierre)
10. [10. Finalización del contexto autenticado](#10-finalización-del-contexto-autenticado)
11. [11. Trazabilidad](#11-trazabilidad)
12. [12. Cierre no voluntario](#12-cierre-no-voluntario)
13. [13. Interrupción no controlada](#13-interrupción-no-controlada)
14. [14. Incidencias](#14-incidencias)
15. [15. Fragmentos de interacción](#15-fragmentos-de-interacción)
16. [16. Mensajes previstos](#16-mensajes-previstos)
17. [17. Trazabilidad documental](#17-trazabilidad-documental)
18. [18. Consideraciones UML para la materialización](#18-consideraciones-uml-para-la-materialización)
19. [19. Criterios de validación](#19-criterios-de-validación)
20. [20. Estado y alcance documental](#20-estado-y-alcance-documental)

**Versión:** 1.0 · **Estado:** Consolidado · **Edición de entrega:** 2026-11-19

**Entrega provisional para revisión del tutor — no definitiva.**

## 1. Propósito

Definir la representación mediante diagrama de secuencia de las interacciones conceptuales necesarias para materializar:

`CU-002 — Cerrar sesión`

El diagrama deberá permitir comprender principalmente:

- cómo inicia el `Usuario` un cierre voluntario;
- qué responsabilidad recibe la solicitud;
- cómo se determina si existen actuaciones que condicionan el cierre;
- cómo se coordina el cierre con la responsabilidad funcional de una operación pendiente sin absorberla;
- cómo se finaliza el contexto autenticado;
- cómo se comprueba que el contexto finalizado ya no puede utilizarse válidamente;
- cómo se solicita la trazabilidad correspondiente al cierre;
- cómo se informa del Resultado;
- y cómo se representan las interacciones excepcionales suficientemente relevantes.

`DS-002` no sustituirá a:

- `CU-002`, como fuente funcional del comportamiento;
- `DA-001`, como representación principal de decisiones y recorridos;
- las reglas de negocio relacionadas;
- la arquitectura;
- ni el futuro diseño técnico.

Su finalidad será mostrar la colaboración temporal entre participantes y responsabilidades conceptuales.

---

## 2. Identificación del diagrama

| Campo                                    | Valor                                                                                                                                     |
|------------------------------------------|-------------------------------------------------------------------------------------------------------------------------------------------|
| **Nombre**                               | Cerrar sesión                                                                                                                             |
| **Tipo UML**                             | Diagrama de secuencia                                                                                                                     |
| **Nivel**                                | Conceptual o de análisis                                                                                                                  |
| **Fuente principal**                     | `CU-002 — Cerrar sesión`                                                                                                                  |
| **Diagrama complementario**              | `DA-001 — Cerrar sesión`                                                                                                                  |
| **Comportamiento principal**             | Finalización controlada del contexto autenticado mediante la colaboración entre el `Usuario` y responsabilidades conceptuales del Sistema |
| **Actor principal**                      | `Usuario`                                                                                                                                 |
| **Representación en Visual Paradigm 17** | Creada                                                                                                                                    |
| **Nombre en Visual Paradigm 17**         | `DS-002 — Cerrar sesión`                                                                                                                  |

---

## 3. Alcance

### 3.1. Inicio

El recorrido principal comienza cuando un `Usuario` autenticado solicita cerrar su sesión.

El diagrama presupone la existencia de un contexto autenticado válido correspondiente al `Usuario`.

Las precondiciones establecidas por `CU-002` no deberán convertirse automáticamente en mensajes anteriores al inicio de la interacción.

### 3.2. Finalización

El estado funcional principal del cierre podrá considerarse alcanzado cuando:

- el contexto autenticado haya sido finalizado;
- pueda determinarse de forma fiable que ya no constituye un contexto válido de acceso;
- y el cierre haya entrado en el tratamiento de trazabilidad que corresponda conforme a las reglas vigentes.

Cuando la trazabilidad se registre correctamente podrá completarse el recorrido ordinario e informarse al `Usuario` del cierre realizado.

Cuando falle la trazabilidad después de haberse determinado de forma fiable la finalización del contexto:

- el contexto permanecerá finalizado;
- no deberá reactivarse;
- el fallo deberá tratarse como una incidencia diferenciada;
- y deberá originarse la comunicación correspondiente cuando requiera intervención.

Por tanto:

**estado efectivo del contexto autenticado ≠ Resultado de la trazabilidad**

y:

**fallo posterior de trazabilidad ≠ sesión reactivada**

### 3.3. Operaciones pendientes

Cuando existan operaciones en curso o cambios pendientes, `DS-002` deberá representar únicamente la coordinación necesaria para determinar si el cierre puede continuar.

La responsabilidad conceptual encargada del cierre no deberá decidir por sí misma:

- guardar;
- confirmar;
- cancelar;
- abandonar;
- revertir;
- sincronizar;
- ni recuperar

la operación afectada.

Estas decisiones deberán proceder de la fuente funcional responsable de dicha operación.

`CU-002` establece expresamente esta separación de responsabilidades.

### 3.4. Cierre no voluntario

`DS-002` podrá representar el cierre no voluntario cuando resulte necesario para comprender las diferencias de interacción respecto del cierre solicitado por el `Usuario`.

No deberá interpretarse un cierre no voluntario como una solicitud ficticia del actor.

### 3.5. Interrupción no controlada

La interrupción no controlada deberá mantenerse diferenciada del cierre voluntario y del cierre no voluntario.

El diagrama podrá representar:

- la imposibilidad de completar ordenadamente determinadas interacciones;
- la determinación posterior de la situación del contexto;
- y la posible necesidad de tratamiento de una incidencia.

No deberá desarrollar el mecanismo técnico completo de recuperación.

### 3.6. Información local pendiente

La existencia de información consolidada localmente y pendiente de sincronización podrá condicionar la interacción de cierre cuando exista riesgo funcional.

El cierre de sesión no deberá interpretarse automáticamente como:

- sincronización;
- eliminación;
- descarte;
- confirmación;
- ni reversión

de dicha información.

### 3.7. Fuera de alcance

Quedan fuera del alcance de `DS-002`:

- implementación concreta de sesiones;
- tokens;
- cookies;
- sesiones HTTP;
- endpoints;
- controladores;
- servicios técnicos todavía no definidos;
- mecanismos concretos de persistencia;
- almacenamiento local concreto;
- transacciones;
- `commit`;
- `rollback`;
- mecanismos concretos de sincronización;
- reconciliación;
- reintentos;
- recuperación técnica;
- frameworks;
- y tecnologías de implementación.

---

## 4. Fuentes

### 4.1. Fuente principal

La fuente funcional principal es:

`CU-002 — Cerrar sesión`

`DS-002` deberá representar sus interacciones sin modificar:

- propósito;
- actores;
- precondiciones;
- postcondiciones;
- responsabilidades;
- alternativas;
- excepciones;
- ni Resultados.

### 4.2. Diagrama de actividad relacionado

`DA-001 — Cerrar sesión`

constituye la representación complementaria del flujo global.

`DS-002` no deberá reproducir literalmente sus decisiones y recorridos.

La relación será:

- `DA-001` explica principalmente **qué recorrido se sigue**;
- `DS-002` explica principalmente **qué participantes colaboran y en qué orden**.

### 4.3. Marco de diagramas de secuencia

`DS-000 — Marco de diagramas de secuencia`

establece las reglas documentales y conceptuales aplicables a `DS-002`.

### 4.4. Diagrama precedente

`DS-001 — Iniciar sesión`

constituye el precedente inmediato de la familia y deberá utilizarse como referencia de:

- nivel de representación;
- granularidad;
- documentación de participantes;
- documentación de mensajes;
- relación entre la fuente canónica y su materialización UML;
- y proceso de revisión.

No deberá copiarse automáticamente su conjunto de participantes, puesto que las responsabilidades necesarias para iniciar sesión y cerrar sesión no tienen por qué coincidir.

### 4.5. Otras fuentes

También deberán respetarse las fuentes relacionadas que resulten aplicables, especialmente:

- `RF-SEG-004`;
- `DOM-002`;
- `DOM-003`;
- `ARQ-000`;
- `NOM-001`;
- `NOM-002`;
- y las reglas de negocio relacionadas con seguridad, trazabilidad e incidencias.

---

## 5. Nivel de representación

`DS-002` se elaborará inicialmente en nivel:

**conceptual o de análisis**

Los participantes deberán representar:

- actores;
- responsabilidades conceptuales;
- o elementos suficientemente justificados por las fuentes vigentes.

No deberán interpretarse automáticamente como:

- clases;
- servicios;
- controladores;
- componentes;
- interfaces;
- repositorios;
- tablas;
- ni elementos definitivos de implementación.

Los mensajes deberán expresar intención funcional o conceptual.

Se evitarán denominaciones técnicas que anticipen decisiones todavía abiertas.

---

## 6. Participantes

### 6.1. Criterio general

Los participantes de `DS-002` deberán representar únicamente actores o responsabilidades conceptuales necesarias para comprender la colaboración temporal correspondiente al cierre de sesión.

Su incorporación al diagrama no implicará automáticamente la existencia futura de:

- una clase;
- un servicio;
- un controlador;
- un componente;
- una interfaz;
- un repositorio;
- una tabla;
- ni otro elemento técnico concreto.

Los participantes deberán interpretarse conforme al nivel:

**conceptual o de análisis**

Se utilizarán los siguientes participantes:

1. `Usuario`;
2. `Gestión del cierre`;
3. `Operación funcional afectada`;
4. `Contexto autenticado`;
5. `Trazabilidad`;
6. `Comunicación de incidencias`.

`Comunicación de incidencias` se incorpora porque existen recorridos excepcionales en los que `Gestión del cierre` debe originar una comunicación para permitir el tratamiento posterior de una incidencia.

Su presencia no implica que participe en el cierre ordinario ni que deba existir como clase o servicio técnico.

---

### 6.2. `Usuario`

**Tipo conceptual:** actor UML.

**Descripción:**

Representa al actor autenticado que solicita voluntariamente finalizar su contexto de acceso.

Durante el recorrido voluntario podrá:

- solicitar el cierre;
- recibir advertencias sobre operaciones o información que puedan verse afectadas;
- decidir si desea continuar o cancelar el cierre cuando todavía resulte posible;
- seleccionar una alternativa permitida por la responsabilidad funcional de una operación pendiente;
- y recibir información sobre el Resultado.

`Usuario` no deberá interpretarse como un Rol concreto.

La existencia de Roles, Permisos o asignaciones de seguridad no modifica su significado como actor de `DS-002`.

En los cierres no voluntarios o interrupciones no controladas no deberá inventarse una solicitud del `Usuario` cuando esta no haya existido realmente.

---

### 6.3. `Gestión del cierre`

**Tipo conceptual:** responsabilidad coordinadora.

**Descripción:**

Representa la responsabilidad conceptual encargada de coordinar la finalización del contexto autenticado.

Recibe la solicitud voluntaria de cierre o la necesidad de cierre originada por otras causas y coordina las actuaciones necesarias para determinar si la finalización puede realizarse de forma controlada.

Podrá conceptualmente:

- recibir una solicitud de cierre;
- identificar el contexto autenticado afectado;
- determinar si existen actuaciones que condicionan el cierre;
- solicitar a la responsabilidad funcional correspondiente las alternativas aplicables;
- coordinar la decisión del `Usuario` cuando proceda;
- solicitar la finalización del contexto autenticado;
- comprobar el Resultado de dicha finalización;
- solicitar la trazabilidad del cierre;
- y coordinar el tratamiento de incidencias relacionadas.

`Gestión del cierre` no deberá:

- guardar automáticamente una operación pendiente;
- confirmarla;
- cancelarla;
- revertirla;
- abandonarla;
- sincronizarla;
- ni decidir qué alternativas funcionales admite.

Tampoco deberá interpretarse todavía como:

- clase;
- controlador;
- servicio de sesión;
- gestor técnico;
- endpoint;
- ni componente concreto.

Su denominación expresa exclusivamente una responsabilidad conceptual necesaria para comprender la interacción.

---

### 6.4. `Contexto autenticado`

**Tipo conceptual:** participante responsable del estado de acceso autenticado.

**Descripción:**

Representa conceptualmente el contexto de acceso cuya validez debe finalizarse.

Permite mantener diferenciadas:

- la coordinación del caso de uso;
- y la responsabilidad sobre el estado efectivo del contexto autenticado.

Podrá recibir conceptualmente solicitudes destinadas a:

- determinar su situación;
- finalizarlo;
- comprobar si continúa siendo válido;
- o determinar posteriormente su estado después de una interrupción.

`Contexto autenticado` no implica una representación técnica concreta.

No deberá interpretarse automáticamente como:

- sesión HTTP;
- token;
- cookie;
- registro persistido;
- objeto de sesión;
- credencial;
- ni mecanismo específico de autenticación.

Su finalidad dentro de `DS-002` consiste en hacer visible que:

**solicitar un cierre ≠ haber finalizado realmente el contexto autenticado**

y que el Resultado funcional deberá depender de la situación efectiva de dicho contexto.

---

### 6.5. `Operación funcional afectada`

**Tipo conceptual:** responsabilidad funcional externa al cierre.

**Descripción:**

Representa la responsabilidad correspondiente a una operación en curso o actuación pendiente que pueda verse afectada por el cierre voluntario.

Su presencia permite representar explícitamente que `CU-002` se coordina con otras responsabilidades funcionales sin absorberlas.

Será responsable conceptualmente de determinar, según la operación concreta:

- qué alternativas están permitidas;
- si puede guardarse;
- si puede confirmarse;
- si puede cancelarse;
- si puede abandonarse;
- si debe impedir temporalmente el cierre;
- qué información debe conservarse;
- y qué tratamiento posterior puede resultar necesario.

No todas estas alternativas deberán existir en todas las operaciones.

`DS-002` no deberá enviar mensajes que presupongan que toda operación permite:

- `guardar`;
- `confirmar`;
- `cancelar`;
- `abandonar`;
- o `revertir`.

La interacción deberá expresar primero la consulta o determinación de las alternativas realmente permitidas.

La lifeline:

`Operación funcional afectada`

no representa una única clase común obligatoria para todas las operaciones.

Es una abstracción conceptual utilizada por el diagrama para representar la responsabilidad que corresponda en cada situación concreta.

La trazabilidad de la decisión adoptada sobre dicha operación permanecerá también bajo la responsabilidad funcional que corresponda y no deberá confundirse con la trazabilidad propia del cierre de sesión.

---

### 6.6. `Trazabilidad`

**Tipo conceptual:** responsabilidad transversal.

**Descripción:**

Representa la responsabilidad conceptual encargada de conservar la trazabilidad aplicable al cierre de sesión.

Podrá recibir la información necesaria para registrar, cuando corresponda:

- que se produjo un cierre;
- su origen;
- el `Usuario` relacionado;
- el momento aplicable;
- el Resultado conocido;
- y la causa de un cierre no voluntario cuando pueda determinarse.

La lifeline no deberá interpretarse automáticamente como la clase de dominio `Auditoria`, una tabla, un repositorio o un servicio técnico concreto.

La relación exacta con `Auditoria` deberá mantenerse en las fuentes responsables del dominio, arquitectura y diseño.

`DS-002` deberá conservar una distinción esencial:

**estado efectivo del contexto autenticado ≠ Resultado del registro de trazabilidad**

Por tanto, si el contexto ha sido finalizado de forma fiable y posteriormente falla la trazabilidad:

- el contexto no deberá reactivarse;
- no deberá reinterpretarse como todavía válido;
- y el fallo deberá tratarse como una incidencia diferenciada.

---

### 6.7. `Comunicación de incidencias`

**Tipo conceptual:** responsabilidad transversal.

**Descripción:**

Representa la responsabilidad conceptual encargada de originar o gestionar una comunicación cuando una incidencia relacionada con el cierre requiera intervención posterior.

Podrá participar cuando se produzca, entre otras situaciones previstas por las fuentes vigentes:

- un fallo de trazabilidad que requiera intervención;
- una imposibilidad de determinar de forma fiable el estado del contexto;
- un fallo que impida completar de forma segura el cierre;
- u otra incidencia funcionalmente equivalente.

Su participación será excepcional.

No deberá intervenir en el recorrido ordinario únicamente porque el Sistema disponga de capacidades generales de comunicación.

No implica:

- correo electrónico;
- notificación push;
- SMS;
- cola de mensajes;
- servicio externo;
- destinatario técnico concreto;
- plantilla;
- prioridad;
- ni canal de comunicación determinado.

La existencia de esta responsabilidad conceptual no implica la creación posterior de una clase o servicio con dicho nombre.

---

### 6.8. Participantes que no deberán incorporarse inicialmente

No se consideran participantes necesarios de `DS-002`, en su nivel actual:

- `Rol`;
- `Permiso`;
- `UsuarioRol`;
- `PermisoRol`;
- `Empresa`;
- `Dispositivo`;
- base de datos;
- almacenamiento local;
- servidor;
- cliente;
- API;
- controlador;
- repositorio;
- servicio de sincronización;
- gestor de transacciones;
- ni otros elementos técnicos todavía no definidos.

Su incorporación únicamente estaría justificada si una fuente posterior consolidada exigiera representar una interacción concreta con alguno de ellos.

---

## 7. Interacción principal

### 7.1. Objetivo

La interacción principal deberá representar el cierre voluntario satisfactorio en el supuesto más sencillo:

- existe un `Usuario` autenticado;
- solicita cerrar sesión;
- no existen operaciones pendientes que requieran tratamiento previo;
- el contexto puede finalizarse de forma fiable;
- la trazabilidad puede registrarse;
- y el Resultado puede comunicarse al `Usuario`.

Los recorridos alternativos deberán añadirse posteriormente mediante fragmentos de interacción sin ocultar la secuencia principal.

### 7.2. Inicio de la interacción

El primer mensaje será:

`solicitar cierre de sesión`

**Origen:** `Usuario`  
**Destino:** `Gestión del cierre`

**Significado:**

El `Usuario` solicita voluntariamente finalizar su contexto autenticado.

El mensaje no implica todavía que el contexto haya sido finalizado.

---

### 7.3. Identificación del contexto

`Gestión del cierre` deberá interactuar con:

`Contexto autenticado`

mediante un mensaje conceptual:

`determinar contexto autenticado`

**Origen:** `Gestión del cierre`  
**Destino:** `Contexto autenticado`

**Significado:**

Solicita determinar el contexto autenticado al que afecta la petición de cierre.

No especifica:

- identificador técnico;
- token;
- cookie;
- sesión HTTP;
- clave;
- consulta;
- ni mecanismo concreto de localización.

Podrá existir conceptualmente un retorno:

`contexto determinado`

cuando resulte útil para hacer explícito el Resultado.

---

### 7.4. Comprobación de operaciones pendientes

Una vez determinado el contexto, `Gestión del cierre` deberá determinar si existen actuaciones que condicionen la finalización.

Se utilizará conceptualmente:

`comprobar operaciones pendientes`

Este mensaje no deberá dirigirse automáticamente a `Operación funcional afectada`, porque dicha lifeline representa una operación que ya ha sido identificada como relevante.

La comprobación general podrá representarse inicialmente como una responsabilidad interna de `Gestión del cierre`.

No se introducirá una nueva lifeline únicamente para materializar esta comprobación mientras no exista una responsabilidad documental suficientemente definida que la justifique.

El Resultado conceptual permitirá distinguir:

- `[sin operaciones pendientes]`;
- `[con operaciones pendientes]`.

Esta distinción se representará posteriormente mediante un fragmento `alt`.

---

### 7.5. Finalización del contexto

En el recorrido:

`[sin operaciones pendientes]`

`Gestión del cierre` enviará:

`finalizar contexto autenticado`

a:

`Contexto autenticado`

**Significado:**

Solicita finalizar el contexto autenticado correspondiente.

El mensaje no determina cómo se realiza técnicamente la invalidación.

No implica automáticamente:

- eliminar información local;
- cancelar operaciones;
- sincronizar;
- borrar credenciales;
- destruir un token;
- ni cerrar una sesión HTTP concreta.

---

### 7.6. Comprobación de la finalización

Después de solicitar la finalización deberá determinarse si el contexto ha quedado realmente no utilizable.

Se utilizará conceptualmente:

`comprobar contexto no utilizable`

**Origen:** `Gestión del cierre`  
**Destino:** `Contexto autenticado`

El Resultado deberá permitir distinguir al menos:

- `[contexto finalizado de forma fiable]`;
- `[finalización no determinable de forma fiable]`.

No deberá declararse un cierre satisfactorio únicamente porque se haya enviado previamente:

`finalizar contexto autenticado`

La situación efectiva del contexto es la que determina el Resultado funcional.

---

### 7.7. Registro de trazabilidad

Cuando:

`[contexto finalizado de forma fiable]`

`Gestión del cierre` solicitará a:

`Trazabilidad`

el registro correspondiente mediante:

`registrar cierre`

**Significado:**

Solicita conservar la trazabilidad funcional aplicable al cierre de sesión.

El mensaje no especifica:

- tabla;
- inserción;
- transacción;
- repositorio;
- servicio;
- formato de registro;
- ni tecnología concreta.

El Resultado deberá permitir diferenciar:

- `[trazabilidad registrada]`;
- `[fallo de trazabilidad]`.

---

### 7.8. Información del Resultado

Cuando el contexto haya sido finalizado de forma fiable y el recorrido permita informar normalmente al actor, `Gestión del cierre` enviará al `Usuario`:

`informar cierre completado`

**Significado:**

Comunica al `Usuario` que su contexto autenticado ha sido finalizado.

No representa necesariamente una `Notificacion` del dominio.

Puede corresponder simplemente a la respuesta funcional de la interacción.

---

### 7.9. Secuencia principal resumida

El recorrido principal podrá representarse inicialmente como:

`Usuario → Gestión del cierre`

`solicitar cierre de sesión`

`Gestión del cierre → Contexto autenticado`

`determinar contexto autenticado`

`Gestión del cierre`

`comprobar operaciones pendientes`

`[sin operaciones pendientes]`

`Gestión del cierre → Contexto autenticado`

`finalizar contexto autenticado`

`Gestión del cierre → Contexto autenticado`

`comprobar contexto no utilizable`

`[contexto finalizado de forma fiable]`

`Gestión del cierre → Trazabilidad`

`registrar cierre`

`[trazabilidad registrada]`

`Gestión del cierre → Usuario`

`informar cierre completado`

Este recorrido constituye únicamente el **esqueleto principal** de `DS-002`.

Los fragmentos necesarios para operaciones pendientes, cancelación, cierre no voluntario, interrupción, fallo de finalización y fallo de trazabilidad se incorporarán en los apartados siguientes.

---

## 8. Operaciones pendientes

### 8.1. Propósito del fragmento

La existencia de operaciones en curso o cambios pendientes deberá representarse mediante un fragmento combinado:

`alt`

que permita diferenciar:

- `[sin operaciones pendientes]`;
- `[con operaciones pendientes]`.

El fragmento no deberá convertir `DS-002` en el diagrama de secuencia de la operación afectada.

Su finalidad será representar únicamente la coordinación necesaria para determinar si el cierre puede continuar.

---

### 8.2. Operando `[sin operaciones pendientes]`

Cuando:

`[sin operaciones pendientes]`

no será necesaria ninguna interacción con:

`Operación funcional afectada`

El recorrido podrá continuar directamente hacia:

`finalizar contexto autenticado`

enviado por:

`Gestión del cierre`

a:

`Contexto autenticado`.

---

### 8.3. Operando `[con operaciones pendientes]`

Cuando:

`[con operaciones pendientes]`

`Gestión del cierre` deberá informar al `Usuario` antes de continuar voluntariamente.

Se utilizará:

`advertir operaciones pendientes`

**Origen:** `Gestión del cierre`  
**Destino:** `Usuario`

**Significado:**

Informa al actor de que existen operaciones o cambios pendientes cuya situación debe tratarse antes de continuar el cierre.

El mensaje no determina todavía qué alternativas están disponibles.

---

### 8.4. Decisión sobre continuar el cierre

Después de recibir la advertencia deberá distinguirse entre:

- `[Usuario cancela el cierre]`;
- `[Usuario continúa el cierre]`.

Esta decisión corresponde al actor y deberá mantenerse diferenciada de la condición posterior:

`[no puede continuar el cierre]`

La primera expresa voluntad del `Usuario`.

La segunda expresa el Resultado funcional del tratamiento de la operación pendiente.

---

## 9. Cancelación del cierre

### 9.1. Operando `[Usuario cancela el cierre]`

Cuando el `Usuario` decida no continuar deberá enviar conceptualmente:

`cancelar cierre de sesión`

**Origen:** `Usuario`  
**Destino:** `Gestión del cierre`

**Significado:**

El actor cancela voluntariamente la solicitud de cierre antes de que el contexto autenticado haya sido finalizado.

### 9.2. Resultado

`Gestión del cierre` deberá conservar el contexto autenticado sin solicitar:

`finalizar contexto autenticado`

Podrá responder mediante:

`informar cierre cancelado`

**Origen:** `Gestión del cierre`  
**Destino:** `Usuario`

**Significado:**

Confirma que la solicitud de cierre no ha sido completada y que el contexto autenticado continúa vigente cuando resulte seguro mantenerlo.

No deberá enviarse en este recorrido:

`registrar cierre`

puesto que no se ha producido un cierre efectivo.

La posible trazabilidad de una solicitud cancelada solo deberá incorporarse si una regla vigente la exige expresamente.

---

### 9.3. Operando `[Usuario continúa el cierre]`

Cuando el `Usuario` decida continuar, `Gestión del cierre` deberá consultar a:

`Operación funcional afectada`

para conocer las alternativas realmente permitidas.

Se utilizará:

`determinar tratamientos permitidos`

**Origen:** `Gestión del cierre`  
**Destino:** `Operación funcional afectada`

**Significado:**

Solicita determinar qué actuaciones están funcionalmente permitidas sobre la operación pendiente antes de continuar el cierre.

No deberá sustituirse este mensaje por:

- `guardar()`;
- `cancelar()`;
- `confirmar()`;
- `revertir()`;
- `abandonar()`;

porque `DS-002` no puede presuponer qué alternativas admite cada operación.

---

### 9.4. Resultado de las alternativas permitidas

`Operación funcional afectada` devolverá conceptualmente:

`tratamientos permitidos`

a:

`Gestión del cierre`

El retorno representa el conjunto de alternativas válidas conforme a la fuente responsable de la operación.

No deberá interpretarse necesariamente como una colección, estructura de datos o tipo técnico concreto.

---

### 9.5. Presentación de alternativas

`Gestión del cierre` deberá comunicar al `Usuario` las alternativas que realmente puedan aplicarse.

Se utilizará:

`mostrar tratamientos permitidos`

**Origen:** `Gestión del cierre`  
**Destino:** `Usuario`

**Significado:**

Presenta las actuaciones que la operación funcional afectada permite realizar en esa situación.

No crea nuevas alternativas ni modifica las determinadas por la responsabilidad funcional correspondiente.

---

### 9.6. Selección del tratamiento

El `Usuario` responderá mediante:

`seleccionar tratamiento`

**Origen:** `Usuario`  
**Destino:** `Gestión del cierre`

**Significado:**

Selecciona una de las alternativas funcionalmente permitidas.

El mensaje representa una intención conceptual.

No determina:

- interfaz;
- botón;
- formulario;
- comando;
- ni mecanismo concreto de selección.

---

### 9.7. Aplicación del tratamiento

`Gestión del cierre` deberá trasladar la actuación seleccionada a:

`Operación funcional afectada`

mediante:

`aplicar tratamiento`

**Origen:** `Gestión del cierre`  
**Destino:** `Operación funcional afectada`

**Significado:**

Solicita a la responsabilidad funcional correspondiente que aplique el tratamiento previamente seleccionado y permitido.

`Gestión del cierre` coordina esta interacción, pero no absorbe la responsabilidad funcional de la operación.

---

### 9.8. Resultado del tratamiento

`Operación funcional afectada` deberá devolver conceptualmente un Resultado que permita determinar si el cierre puede continuar.

Podrá representarse mediante:

`resultado del tratamiento`

El Resultado deberá permitir distinguir:

- `[puede continuar el cierre]`;
- `[no puede continuar el cierre]`.

Estas guardas representan una condición funcional resultante y no una nueva decisión voluntaria del `Usuario`.

---

### 9.9. Operando `[puede continuar el cierre]`

Cuando:

`[puede continuar el cierre]`

la interacción deberá volver al recorrido que conduce a:

`finalizar contexto autenticado`

No será necesario repetir las interacciones ya realizadas.

La secuencia deberá dejar claro que la operación afectada ha alcanzado una situación compatible con la continuación del cierre.

---

### 9.10. Operando `[no puede continuar el cierre]`

Cuando:

`[no puede continuar el cierre]`

`Gestión del cierre` no deberá enviar:

`finalizar contexto autenticado`

El contexto autenticado continuará vigente cuando resulte seguro mantenerlo.

`Gestión del cierre` podrá informar al actor mediante:

`informar cierre no realizado`

**Origen:** `Gestión del cierre`  
**Destino:** `Usuario`

**Significado:**

Informa de que el cierre no ha podido continuar debido al Resultado funcional de la operación afectada.

Este mensaje deberá mantenerse diferenciado de:

`informar cierre cancelado`

porque:

- `informar cierre cancelado` corresponde a una decisión voluntaria del `Usuario`;
- `informar cierre no realizado` corresponde a una condición funcional que impide continuar.

---

### 9.11. Trazabilidad de la operación pendiente

La trazabilidad del tratamiento aplicado a:

`Operación funcional afectada`

no deberá representarse como:

`registrar cierre`

La operación funcional conservará la responsabilidad sobre la trazabilidad que le corresponda.

`DS-002` no desarrollará dicha interacción salvo que resulte imprescindible para comprender la coordinación del cierre.

---

## 10. Finalización del contexto autenticado

### 10.1. Condición previa

La solicitud:

`finalizar contexto autenticado`

solo deberá producirse cuando el recorrido haya determinado que el cierre puede continuar.

Podrá alcanzarse esta situación:

- directamente, cuando no existan operaciones pendientes;
- o después de tratar correctamente una operación pendiente.

### 10.2. Solicitud de finalización

`Gestión del cierre` enviará:

`finalizar contexto autenticado`

a:

`Contexto autenticado`

**Significado:**

Solicita la finalización efectiva del contexto autenticado.

El envío del mensaje no constituye por sí mismo prueba de que el contexto haya quedado correctamente finalizado.

---

### 10.3. Resultado de la finalización

`Contexto autenticado` deberá devolver conceptualmente un Resultado.

Podrá representarse mediante:

`resultado de finalización`

El Resultado deberá permitir distinguir:

- `[contexto finalizado de forma fiable]`;
- `[finalización no determinable de forma fiable]`.

No deberá utilizarse simplemente:

`[éxito]`

y:

`[error]`

si con ello se pierde el significado funcional de la situación.

---

### 10.4. Comprobación de no utilización

Cuando resulte necesario hacer explícita la postcondición de seguridad, `Gestión del cierre` podrá enviar:

`comprobar contexto no utilizable`

a:

`Contexto autenticado`

La respuesta conceptual podrá ser:

`estado del contexto`

La finalidad será comprobar que un contexto considerado finalizado no continúa siendo utilizable como sesión válida.

No deberá interpretarse como una segunda finalización técnica.

---

### 10.5. Fragmento `alt` de Resultado

Después de determinar el estado deberán diferenciarse:

`[contexto finalizado de forma fiable]`

y:

`[finalización no determinable de forma fiable]`.

La primera rama continuará hacia la trazabilidad del cierre.

La segunda deberá dirigirse al tratamiento de incidencia correspondiente sin declarar un cierre satisfactorio.

---

## 11. Trazabilidad

### 11.1. Solicitud de trazabilidad

Cuando:

`[contexto finalizado de forma fiable]`

`Gestión del cierre` enviará:

`registrar cierre`

a:

`Trazabilidad`

**Significado:**

Solicita conservar la trazabilidad correspondiente al cierre efectivo del contexto autenticado.

### 11.2. Información conceptual

El mensaje deberá representar conceptualmente la información necesaria para identificar el hecho trazable.

No será necesario incorporar parámetros técnicos al mensaje mientras estos no hayan sido definidos por una fuente responsable.

La descripción podrá indicar que la trazabilidad deberá conservar, cuando corresponda:

- Usuario relacionado;
- momento del cierre;
- Resultado;
- origen voluntario o no voluntario;
- y causa conocida cuando resulte aplicable.

### 11.3. Resultado

`Trazabilidad` deberá devolver conceptualmente:

`resultado de trazabilidad`

permitiendo distinguir:

- `[trazabilidad registrada]`;
- `[fallo de trazabilidad]`.

---

### 11.4. Operando `[trazabilidad registrada]`

Cuando la trazabilidad se haya registrado correctamente, `Gestión del cierre` podrá informar al `Usuario` mediante:

`informar cierre completado`

La interacción ordinaria finalizará después de este mensaje.

---

### 11.5. Operando `[fallo de trazabilidad]`

Cuando falle la trazabilidad después de haberse determinado de forma fiable que el contexto está finalizado:

- no deberá solicitarse la reactivación del contexto;
- no deberá enviarse nuevamente `finalizar contexto autenticado`;
- no deberá reinterpretarse el contexto como válido;
- y deberá tratarse la incidencia de trazabilidad de forma independiente.

Podrá representarse una responsabilidad interna conceptual de:

`Gestión del cierre`

para:

`tratar incidencia de trazabilidad`

sin necesidad de crear una nueva lifeline únicamente para dicha actuación.

### 11.6. Necesidad de intervención

Cuando el fallo requiera intervención administrativa o técnica deberá originarse la comunicación correspondiente.

En este punto sí existe una interacción externa conceptualmente significativa.

Por tanto, se confirma la incorporación de una sexta lifeline:

`Comunicación de incidencias`

Se utilizará la responsabilidad ya definida en 6.7.

---

### 11.7. Comunicación de una incidencia

Cuando:

`[incidencia requiere intervención]`

`Gestión del cierre` enviará:

`originar comunicación de incidencia`

a:

`Comunicación de incidencias`

**Significado:**

Solicita originar la comunicación necesaria para que la incidencia pueda recibir tratamiento posterior.

La respuesta podrá representarse únicamente cuando aporte información relevante al comportamiento de `DS-002`.

### 11.8. Separación de Resultados

El Resultado de:

`originar comunicación de incidencia`

no deberá modificar el estado real del contexto autenticado.

Por tanto:

**fallo de comunicación ≠ contexto reactivado**

y:

**comunicación correcta ≠ incidencia resuelta**

La comunicación constituye una responsabilidad transversal distinta del cierre y de su trazabilidad.

---

## 12. Cierre no voluntario

### 12.1. Inicio independiente

El cierre no voluntario deberá representarse como un origen de interacción independiente del mensaje:

`Usuario → Gestión del cierre: solicitar cierre de sesión`

No deberá inventarse una solicitud del `Usuario`.

Conceptualmente, `Gestión del cierre` recibe o detecta:

`necesidad de cierre no voluntario`

La fuente concreta de dicha necesidad no deberá representarse mediante una lifeline adicional mientras no exista una responsabilidad suficientemente consolidada que la justifique.

---

### 12.2. Causa

La necesidad podrá proceder, entre otras situaciones definidas por las fuentes vigentes, de:

- pérdida de condiciones de seguridad;
- decisión de seguridad;
- fallo que haga inseguro mantener el contexto;
- u otra causa equivalente.

`DS-002` no deberá inventar el componente técnico que detecta dicha situación.

---

### 12.3. Operaciones pendientes

Cuando exista una operación pendiente deberá determinarse si resulta posible solicitar una decisión al `Usuario`.

Se utilizará conceptualmente un fragmento `alt` con:

- `[puede intervenir el Usuario]`;
- `[no puede intervenir el Usuario]`.

### 12.4. Operando `[puede intervenir el Usuario]`

Cuando todavía sea posible solicitar una decisión al actor, podrá reutilizarse conceptualmente la interacción con:

`Operación funcional afectada`

para determinar los tratamientos permitidos.

No será necesario duplicar completamente en el diagrama todos los mensajes ya documentados si una referencia o fragmento `ref` mantiene suficiente claridad.

### 12.5. Operando `[no puede intervenir el Usuario]`

Cuando no sea posible solicitar una decisión:

`Gestión del cierre`

no deberá inventar un tratamiento sobre la operación pendiente.

No deberá enviar automáticamente a:

`Operación funcional afectada`

mensajes equivalentes a:

- guardar;
- confirmar;
- cancelar;
- revertir;
- o abandonar.

El cierre continuará únicamente conforme a las reglas que permitan actuar sin dicha decisión.

### 12.6. Finalización

Cuando proceda continuar el cierre no voluntario se reutilizará la interacción conceptual con:

`Contexto autenticado`

mediante:

`finalizar contexto autenticado`

y la comprobación posterior de su situación.

La trazabilidad deberá poder conservar la causa conocida del cierre no voluntario cuando corresponda.

---

## 13. Interrupción no controlada

### 13.1. Tratamiento general

La interrupción no controlada deberá mantenerse diferenciada de:

- cierre voluntario;
- cierre no voluntario;
- cancelación voluntaria;
- y fallo ordinario de una responsabilidad transversal.

`DS-002` no deberá representar una interrupción no controlada como si fuese:

`Usuario → Gestión del cierre: solicitar cierre de sesión`

cuando dicha solicitud no haya existido.

### 13.2. Origen independiente

La interrupción deberá representarse mediante un origen independiente del recorrido voluntario y del cierre no voluntario.

Conceptualmente:

`producirse interrupción no controlada`

La causa concreta podrá corresponder, entre otras posibilidades previstas por las fuentes vigentes, a:

- cierre inesperado de la aplicación;
- pérdida de alimentación;
- fallo del dispositivo;
- pérdida de conectividad;
- fallo del Sistema;
- u otra situación equivalente.

`DS-002` no deberá inventar la responsabilidad técnica concreta que detecta o produce dicha interrupción.

### 13.3. Determinación posterior del contexto

Cuando vuelva a existir capacidad funcional para analizar la situación, `Gestión del cierre` deberá interactuar con:

`Contexto autenticado`

mediante:

`determinar situación del contexto`

**Origen:** `Gestión del cierre`  
**Destino:** `Contexto autenticado`

**Significado:**

Solicita determinar conceptualmente la situación real del contexto autenticado después de una interrupción no controlada.

No representa:

- recuperación de una sesión técnica;
- reconstrucción de tokens;
- lectura de logs;
- consulta concreta;
- reconciliación;
- ni mecanismo técnico de recuperación.

### 13.4. Resultado posterior

`Contexto autenticado` devolverá conceptualmente:

`estado del contexto`

El Resultado deberá permitir distinguir:

- `[contexto finalizado de forma fiable]`;
- `[contexto todavía válido y seguro]`;
- `[situación no determinable de forma fiable]`.

### 13.5. Operando `[contexto finalizado de forma fiable]`

Cuando pueda determinarse que el contexto está finalizado:

- no deberá reactivarse;
- podrá continuar el tratamiento de trazabilidad que corresponda;
- y la interrupción no deberá reinterpretarse como cierre voluntario.

La trazabilidad deberá permitir conservar el origen conocido cuando corresponda.

### 13.6. Operando `[contexto todavía válido y seguro]`

Cuando pueda determinarse que el contexto continúa siendo válido y seguro:

- no deberá declararse un cierre satisfactorio;
- no deberá enviarse `informar cierre completado`;
- y el contexto podrá conservar la situación funcional que le corresponda.

Cuando sea necesario informar al `Usuario`, podrá utilizarse un mensaje conceptual:

`informar cierre no realizado`

sin atribuirle una cancelación voluntaria que no se haya producido.

### 13.7. Operando `[situación no determinable de forma fiable]`

Cuando no pueda determinarse suficientemente la situación del contexto:

- no deberá declararse cierre satisfactorio;
- no deberá suponerse que el contexto sigue siendo seguro;
- deberá aplicarse el tratamiento funcional seguro definido por las fuentes vigentes;
- y deberá originarse una incidencia cuando corresponda.

`Gestión del cierre` podrá solicitar conceptualmente:

`impedir uso no seguro del contexto`

a:

`Contexto autenticado`

**Significado:**

Representa que un contexto cuya seguridad o validez no pueda garantizarse no deberá continuar siendo utilizado como acceso válido.

No determina el mecanismo técnico utilizado para conseguirlo.

### 13.8. Comunicación de incidencia

Cuando la situación no determinable requiera intervención:

`Gestión del cierre → Comunicación de incidencias`

`originar comunicación de incidencia`

La comunicación no deberá interpretarse como recuperación automática del contexto.

---

## 14. Incidencias

### 14.1. Principio general

`DS-002` deberá mantener diferenciadas las incidencias según afecten principalmente a:

- finalización del contexto;
- trazabilidad;
- comunicación;
- o determinación posterior del estado tras una interrupción.

No deberá utilizarse una única rama genérica:

`[error]`

si con ello se pierde la diferencia funcional entre situaciones distintas.

### 14.2. Finalización no determinable

Cuando:

`Contexto autenticado → Gestión del cierre`

devuelva un Resultado equivalente a:

`finalización no determinable`

no deberá enviarse:

`registrar cierre`

como si existiera certeza de que el contexto ha quedado finalizado.

Tampoco deberá enviarse:

`informar cierre completado`

al `Usuario`.

La interacción deberá dirigirse al tratamiento seguro de la incidencia.

### 14.3. Fallo de trazabilidad

Cuando el contexto ya esté finalizado de forma fiable pero falle:

`registrar cierre`

deberán mantenerse dos hechos conceptualmente distintos:

- el contexto está finalizado;
- existe una incidencia de trazabilidad.

El segundo hecho no modifica automáticamente el primero.

### 14.4. Fallo de comunicación

Cuando se origine una comunicación de incidencia y dicha responsabilidad no pueda completar su actuación:

- el contexto no deberá reactivarse;
- la incidencia original no deberá considerarse resuelta;
- y el fallo de comunicación deberá permanecer conceptualmente diferenciado.

`DS-002` no deberá desarrollar el mecanismo técnico de reintento mientras no exista una fuente que lo defina.

### 14.5. Recuperación

`DS-002` no deberá atribuir automáticamente a:

- `Trazabilidad`;
- `Comunicación de incidencias`;
- `Contexto autenticado`;
- ni `Gestión del cierre`

una capacidad general de recuperación técnica.

Cuando la recuperación posterior constituya un comportamiento independiente o suficientemente complejo deberá permanecer en la fuente responsable.

---

## 15. Fragmentos de interacción

### 15.1. Principio general

`DS-002` utilizará fragmentos combinados únicamente cuando ayuden a representar diferencias funcionales relevantes.

No deberán incorporarse fragmentos únicamente para reproducir cada nodo de decisión de `DA-001`.

El diagrama de secuencia deberá mantener como prioridad:

- participantes;
- mensajes;
- colaboración;
- y orden temporal.

### 15.2. Primer `alt` — Operaciones pendientes

Después de la comprobación conceptual de operaciones pendientes se utilizará:

`alt`

con los operandos:

- `[sin operaciones pendientes]`;
- `[con operaciones pendientes]`.

#### `[sin operaciones pendientes]`

Continúa directamente hacia:

`finalizar contexto autenticado`

#### `[con operaciones pendientes]`

Incluye:

- `advertir operaciones pendientes`;
- decisión del `Usuario`;
- coordinación con `Operación funcional afectada`;
- y determinación de si el cierre puede continuar.

### 15.3. Segundo `alt` — Decisión del Usuario

Dentro del recorrido con operaciones pendientes se utilizará:

`alt`

con:

- `[Usuario cancela el cierre]`;
- `[Usuario continúa el cierre]`.

La primera rama deberá terminar sin solicitar finalización del contexto.

La segunda continuará hacia la interacción con:

`Operación funcional afectada`.

### 15.4. Tercer `alt` — Resultado del tratamiento

Después de:

`aplicar tratamiento`

se utilizará:

`alt`

con:

- `[puede continuar el cierre]`;
- `[no puede continuar el cierre]`.

La primera rama continuará hacia:

`finalizar contexto autenticado`

La segunda finalizará sin cierre efectivo.

No deberá hacer pasar:

`[no puede continuar el cierre]`

por:

`cancelar cierre de sesión`

porque no representa necesariamente una decisión del `Usuario`.

### 15.5. Cuarto `alt` — Estado del contexto

Después de la finalización y comprobación correspondiente deberá utilizarse:

`alt`

con:

- `[contexto finalizado de forma fiable]`;
- `[finalización no determinable de forma fiable]`.

La primera rama continuará hacia trazabilidad.

La segunda continuará hacia tratamiento de incidencia.

### 15.6. Quinto `alt` — Resultado de trazabilidad

Después de:

`registrar cierre`

se utilizará:

`alt`

con:

- `[trazabilidad registrada]`;
- `[fallo de trazabilidad]`.

La primera rama permitirá completar el recorrido ordinario.

La segunda deberá mantener el contexto finalizado y tratar la incidencia.

### 15.7. `opt` — Comunicación de incidencia

Cuando una incidencia requiera intervención podrá utilizarse:

`opt [incidencia requiere intervención]`

incluyendo:

`Gestión del cierre → Comunicación de incidencias`

`originar comunicación de incidencia`

No será necesario incorporar este `opt` en todas las ramas si ello perjudica sustancialmente la legibilidad.

Podrá utilizarse una referencia común cuando resulte más claro.

### 15.8. Cierre no voluntario

El cierre no voluntario se representará de forma resumida mediante una nota UML.

La nota deberá dejar claro que:

- no requiere una solicitud previa del `Usuario`;
- reutiliza conceptualmente, cuando corresponda, las responsabilidades de finalización del contexto, trazabilidad y tratamiento de incidencias representadas en `DS-002`;
- la coordinación con operaciones pendientes dependerá de si resulta posible solicitar una decisión al `Usuario`;
- y el flujo completo del cierre no voluntario se encuentra representado en `DA-001 — Cerrar sesión`.

Esta representación evita duplicar en el Sequence Diagram recorridos cuya comprensión principal corresponde al Activity Diagram.

### 15.9. Interrupción no controlada

La interrupción no controlada se representará de forma resumida mediante una nota UML.

La nota deberá establecer que, después de una interrupción, deberá determinarse posteriormente la situación real del contexto autenticado.

Los Resultados conceptuales relevantes podrán ser:

- `[contexto finalizado de forma fiable]`;
- `[contexto todavía válido y seguro]`;
- `[situación no determinable de forma fiable]`.

Una situación no determinable podrá requerir:

- impedir conceptualmente el uso no seguro del contexto;
- y originar una comunicación de incidencia cuando resulte necesaria intervención.

El flujo completo correspondiente a interrupciones y recuperación funcional se representa en:

`DA-001 — Cerrar sesión`

### 15.10. Decisión de representación

Se considera adecuado no desarrollar completamente dentro del cuerpo principal de `DS-002`:

- el cierre no voluntario;
- ni la interrupción no controlada.

Ambos comportamientos se mantienen documentados mediante notas UML y trazabilidad explícita hacia:

`DA-001 — Cerrar sesión`

Esta decisión permite que:

- `DA-001` conserve la responsabilidad principal sobre recorridos y decisiones;
- `DS-002` conserve la responsabilidad principal sobre participantes, mensajes y colaboración temporal;
- no se duplique innecesariamente el mismo comportamiento;
- y el Sequence Diagram mantenga una legibilidad adecuada.

---

## 16. Mensajes previstos

### 16.1. Mensajes del recorrido voluntario

Se consideran inicialmente necesarios:

| Mensaje                              | Origen               | Destino                        | Significado conceptual                                                   |
|--------------------------------------|----------------------|--------------------------------|--------------------------------------------------------------------------|
| `solicitar cierre de sesión`                  | `Usuario`            | `Gestión del cierre`           | Solicitar voluntariamente la finalización del contexto autenticado.      |
| `determinar contexto autenticado`               | `Gestión del cierre` | `Contexto autenticado`         | Determinar el contexto afectado por la solicitud.                        |
| `advertir operaciones pendientes`    | `Gestión del cierre` | `Usuario`                      | Informar de actuaciones que requieren tratamiento previo.                |
| `cancelar cierre de sesión`                   | `Usuario`            | `Gestión del cierre`           | Cancelar voluntariamente la solicitud de cierre.                         |
| `informar cierre cancelado`          | `Gestión del cierre` | `Usuario`                      | Informar que la solicitud ha quedado cancelada sin finalizar la sesión.  |
| `determinar tratamientos permitidos` | `Gestión del cierre` | `Operación funcional afectada` | Determinar qué tratamientos admite la operación pendiente.               |
| `mostrar tratamientos permitidos`    | `Gestión del cierre` | `Usuario`                      | Presentar las alternativas funcionalmente válidas.                       |
| `seleccionar tratamiento`           | `Usuario`            | `Gestión del cierre`           | Seleccionar una alternativa permitida.                                   |
| `aplicar tratamiento`               | `Gestión del cierre` | `Operación funcional afectada` | Solicitar la ejecución del tratamiento seleccionado.                     |
| `informar cierre no realizado`        | `Gestión del cierre` | `Usuario`                      | Informar que el cierre no ha podido realizarse.                          |
| `finalizar contexto autenticado`                | `Gestión del cierre` | `Contexto autenticado`         | Solicitar la finalización efectiva del contexto autenticado.             |
| `comprobar contexto no utilizable`    | `Gestión del cierre` | `Contexto autenticado`         | Comprobar que el contexto finalizado ya no puede utilizarse válidamente. |
| `registrar cierre`                  | `Gestión del cierre` | `Trazabilidad`                 | Solicitar la conservación de la trazabilidad del cierre.                 |
| `informar cierre completado`         | `Gestión del cierre` | `Usuario`                      | Informar que el contexto ha sido finalizado correctamente.               |

### 16.2. Mensajes de interrupción e incidencia

Se consideran inicialmente necesarios:

| Mensaje                            | Origen               | Destino                       | Significado conceptual                                                             |
|------------------------------------|----------------------|-------------------------------|------------------------------------------------------------------------------------|
| `determinar situación del contexto`    | `Gestión del cierre` | `Contexto autenticado`        | Determinar el estado real del contexto después de una interrupción.                |
| `impedir uso no seguro del contexto`             | `Gestión del cierre` | `Contexto autenticado`        | Evitar conceptualmente el uso de un contexto cuya seguridad no pueda garantizarse. |
| `originar comunicación de incidencia` | `Gestión del cierre` | `Comunicación de incidencias` | Originar una comunicación para tratamiento posterior de una incidencia.            |

### 16.3. Retornos conceptuales

Podrán representarse explícitamente cuando ayuden a comprender las decisiones posteriores:

- `contexto determinado`;
- `tratamientos permitidos`;
- `resultado del tratamiento`;
- `resultado de finalización`;
- `estado del contexto`;
- `resultado de trazabilidad`.

Los retornos no deberán convertirse en:

- clases;
- DTO;
- objetos de respuesta;
- códigos;
- ni estructuras técnicas

mientras dichas decisiones no hayan sido definidas.

### 16.4. Descripción de mensajes

No será necesario incorporar una descripción extensa a todos los mensajes en Visual Paradigm.

Se aplicará el mismo criterio utilizado en `DS-001`:

- el nombre deberá ser suficientemente autosuficiente;
- se añadirá descripción cuando exista significado adicional relevante;
- y se evitará trasladar al diagrama grandes cantidades de documentación textual.

Se considera especialmente recomendable documentar:

- `solicitar cierre de sesión`;
- `cancelar cierre de sesión`;
- `determinar tratamientos permitidos`;
- `aplicar tratamiento`;
- `finalizar contexto autenticado`;
- `comprobar contexto no utilizable`;
- `registrar cierre`;
- `determinar situación del contexto`;
- `impedir uso no seguro del contexto`;
- `originar comunicación de incidencia`.

---

## 17. Trazabilidad documental

### 17.1. Relación principal

`DS-002` deberá mantener trazabilidad directa con:

`CU-002 — Cerrar sesión`

como fuente funcional principal.

### 17.2. Relación con `DA-001`

`DA-001 — Cerrar sesión`

deberá utilizarse como representación complementaria del flujo y sus decisiones.

No deberá convertirse en fuente normativa independiente.

Cuando exista una discrepancia entre:

- `CU-002`;
- `DA-001`;
- y `DS-002`

deberá determinarse primero qué fuente tiene la responsabilidad sobre la decisión afectada.

### 17.3. Reglas y requisitos

Las guardas y Resultados significativos deberán poder relacionarse con:

- `RF-SEG-004`;
- `RN-SEG-010`;
- `RN-SEG-007`;
- reglas aplicables de seguridad;
- reglas de trazabilidad;
- y decisiones arquitectónicas vigentes.

### 17.4. Operaciones pendientes

La interacción con:

`Operación funcional afectada`

no constituye una nueva regla funcional.

Representa dinámicamente la separación de responsabilidades ya establecida por `CU-002`.

### 17.5. Trazabilidad del cierre

La interacción con:

`Trazabilidad`

deberá permanecer separada de la trazabilidad propia de:

`Operación funcional afectada`.

### 17.6. Incidencias

La interacción con:

`Comunicación de incidencias`

representará únicamente la consecuencia dinámica de una necesidad de comunicación previamente justificada por las fuentes responsables.

---

## 18. Consideraciones UML para la materialización

`DS-002` conserva en este apartado únicamente los criterios UML que deben sobrevivir a un cambio de herramienta: identificación estable del Sequence Diagram, nivel conceptual o de análisis, reutilización de participantes cuando representen el mismo concepto, conservación de nombres funcionales, semántica de mensajes y replies, Combined Fragments, guardas, activaciones conceptuales y `Documentation` canónica.

La materialización deberá ser trazable y coherente con esta definición canónica sin introducir decisiones funcionales o técnicas nuevas.

## 19. Criterios de validación

`DS-002 — Cerrar sesión` podrá considerarse correctamente definido cuando se cumplan, como mínimo, los siguientes criterios:

1. representa `CU-002 — Cerrar sesión` sin modificar su objetivo funcional;
2. mantiene un nivel conceptual o de análisis;
3. utiliza `Usuario` como actor principal;
4. representa `Gestión del cierre` como responsabilidad conceptual coordinadora;
5. mantiene `Contexto autenticado` separado de la coordinación del cierre;
6. representa `Operación funcional afectada` como responsabilidad externa al cierre cuando existan actuaciones pendientes;
7. no atribuye a `Gestión del cierre` la responsabilidad de guardar, confirmar, cancelar, revertir, abandonar o sincronizar operaciones ajenas;
8. representa `Trazabilidad` como responsabilidad transversal diferenciada;
9. incorpora `Comunicación de incidencias` únicamente cuando existe una interacción significativa que la justifique;
10. diferencia cierre voluntario, cierre no voluntario e interrupción no controlada;
11. no inventa una solicitud del `Usuario` en un cierre no voluntario;
12. no representa una interrupción no controlada como si fuese una cancelación;
13. representa la solicitud voluntaria de cierre mediante una interacción clara entre `Usuario` y `Gestión del cierre`;
14. determina conceptualmente el contexto autenticado afectado;
15. contempla la existencia de operaciones pendientes;
16. diferencia `[sin operaciones pendientes]` de `[con operaciones pendientes]`;
17. advierte al `Usuario` cuando existan actuaciones que requieran tratamiento previo;
18. diferencia `[Usuario cancela el cierre]` de `[Usuario continúa el cierre]`;
19. representa `cancelar cierre de sesión` únicamente como decisión voluntaria del actor;
20. no hace pasar `[no puede continuar el cierre]` por una cancelación voluntaria;
21. solicita a `Operación funcional afectada` las alternativas realmente permitidas;
22. no presupone que todas las operaciones permiten guardar, confirmar, cancelar, revertir o abandonar;
23. representa la selección del tratamiento por parte del `Usuario` cuando proceda;
24. devuelve la responsabilidad de aplicar el tratamiento a `Operación funcional afectada`;
25. diferencia `[puede continuar el cierre]` de `[no puede continuar el cierre]`;
26. solo solicita `finalizar contexto autenticado` cuando el recorrido permite continuar;
27. no interpreta `finalizar contexto autenticado` como prueba suficiente de cierre satisfactorio;
28. comprueba o determina posteriormente la situación efectiva del contexto;
29. diferencia `[contexto finalizado de forma fiable]` de `[finalización no determinable de forma fiable]`;
30. no declara cierre satisfactorio cuando la situación del contexto no puede determinarse de forma fiable;
31. representa que un contexto finalizado no puede continuar utilizándose como sesión válida;
32. solicita la trazabilidad del cierre únicamente cuando el estado funcional correspondiente puede determinarse;
33. diferencia `[trazabilidad registrada]` de `[fallo de trazabilidad]`;
34. no reactiva un contexto ya finalizado cuando posteriormente falla la trazabilidad;
35. mantiene separado el estado real del contexto del Resultado de la responsabilidad `Trazabilidad`;
36. informa al `Usuario` del cierre completado cuando corresponda;
37. diferencia `informar cierre cancelado` de `informar cierre no realizado`;
38. permite originar una comunicación cuando una incidencia requiere intervención;
39. no interpreta la comunicación correcta como resolución automática de la incidencia;
40. no interpreta el fallo de comunicación como reactivación del contexto;
41. contempla el cierre no voluntario sin duplicar innecesariamente todo el recorrido ordinario;
42. representa de forma resumida mediante notas UML el cierre no voluntario y la interrupción no controlada, manteniendo trazabilidad hacia `DA-001`;
43. representa de forma resumida la determinación posterior del contexto tras una interrupción;
44. contempla `[contexto todavía válido y seguro]` tras una interrupción;
45. contempla `[situación no determinable de forma fiable]`;
46. permite representar `impedir uso no seguro del contexto` como consecuencia conceptual cuando no pueda garantizarse la seguridad del contexto;
47. no desarrolla dentro de `DS-002` el mecanismo técnico completo de recuperación;
48. no convierte la existencia de información local pendiente en una interacción técnica de sincronización;
49. no introduce tokens, cookies, sesiones HTTP, controladores, endpoints, repositorios, servicios técnicos o mecanismos de persistencia no consolidados;
50. no introduce `commit`, `rollback` ni otras operaciones transaccionales técnicas;
51. mantiene coherencia con `DA-001` sin duplicarlo literalmente;
52. aplica las reglas de `DS-000`;
53. mantiene trazabilidad con `CU-002`, `RF-SEG-004`, `RN-SEG-010`, `RN-SEG-007` y las fuentes transversales aplicables;
54. reutiliza el actor UML `Usuario` existente;
55. no presenta las demás lifelines como clases definitivas;
56. utiliza el nombre `DS-002 — Cerrar sesión` en Visual Paradigm 17;
57. mantiene documentadas las notas necesarias para interpretar correctamente las responsabilidades;
58. y la materialización UML deberá describir el mismo comportamiento definido por la fuente canónica.

---

## 20. Estado y alcance documental

Estado: **Consolidado**. La ficha conserva la definición funcional y UML consolidada de su fuente. La selección entregada al tutor es provisional como conjunto.

Los criterios de validación expresan las condiciones del diseño; esta edición documental no acredita pruebas de aplicación ejecutadas. La presencia del diagrama se ha comprobado en `cursos(1).xmi`; no se ha repetido una revisión visual ni una validación exhaustiva de todos sus elementos.

La representación es conceptual. Los mecanismos técnicos de autenticación, persistencia, protección de credenciales, recuperación y comunicación se concretan en sus documentos responsables.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
