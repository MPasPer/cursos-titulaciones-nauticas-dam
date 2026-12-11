# DS-003 — Recuperar credenciales

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-003 — Recuperar credenciales.jpg>).

**Descripción:** Especifica conceptualmente la interacción entre el `Usuario` y las responsabilidades del Sistema necesarias para recuperar de forma controlada su capacidad de autenticación.

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación del diagrama](#2-identificación-del-diagrama)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes](#4-fuentes)
5. [5. Nivel de representación](#5-nivel-de-representación)
6. [6. Participantes](#6-participantes)
7. [7. Interacción principal](#7-interacción-principal)
8. [8. Determinación del mecanismo de recuperación](#8-determinación-del-mecanismo-de-recuperación)
9. [9. Acreditación de legitimidad](#9-acreditación-de-legitimidad)
10. [10. Modificación efectiva de credenciales](#10-modificación-efectiva-de-credenciales)
11. [11. Cancelación](#11-cancelación)
12. [12. Modificación efectiva y determinación del estado](#12-modificación-efectiva-y-determinación-del-estado)
13. [13. Interrupciones](#13-interrupciones)
14. [14. Trazabilidad](#14-trazabilidad)
15. [15. Comunicación de incidencias](#15-comunicación-de-incidencias)
16. [16. Fragmentos de interacción](#16-fragmentos-de-interacción)
17. [17. Inventario conceptual de mensajes](#17-inventario-conceptual-de-mensajes)
18. [18. Participantes y fronteras de la interacción](#18-participantes-y-fronteras-de-la-interacción)
19. [19. Consideraciones UML para la materialización](#19-consideraciones-uml-para-la-materialización)
20. [20. Criterios de validación](#20-criterios-de-validación)
21. [21. Estado y alcance documental](#21-estado-y-alcance-documental)

**Versión:** 1.0 · **Estado:** Consolidado · **Edición de entrega:** 2026-11-19

**Entrega provisional para revisión del tutor — no definitiva.**

## 1. Propósito

Definir la representación mediante diagrama de secuencia de las interacciones conceptuales necesarias para materializar:

`CU-003 — Recuperar credenciales`

El diagrama deberá permitir comprender principalmente:

* cómo inicia el `Usuario` una solicitud de recuperación de su capacidad de autenticación;
* cómo se identifica conceptualmente el acceso cuya capacidad de autenticación pretende recuperarse;
* cómo se determina el mecanismo de recuperación aplicable;
* cómo se solicita y obtiene la evidencia necesaria para acreditar legitimidad;
* cómo se evalúa el Resultado de dicha acreditación;
* cómo se establece, sustituye o habilita la información necesaria para recuperar la capacidad de autenticación cuando la recuperación resulte autorizada;
* cómo se mantiene diferenciada la modificación efectiva de las credenciales del Resultado de las actuaciones posteriores;
* cómo se solicita la trazabilidad correspondiente;
* cómo se comunica al `Usuario` un Resultado funcional adecuado;
* y cómo se representan las alternativas, cancelaciones, interrupciones e incidencias suficientemente relevantes.

`DS-003` no sustituirá a:

* `CU-003`, como fuente funcional principal del comportamiento;
* `DA-002`, como representación principal del flujo global, sus decisiones y recorridos;
* `RF-SEG-005`;
* las reglas de negocio relacionadas;
* las definiciones y relaciones establecidas por el dominio;
* la arquitectura;
* ni el futuro diseño técnico.

Su finalidad será mostrar la colaboración temporal entre el actor y las responsabilidades conceptuales necesarias para realizar la recuperación de credenciales.

---

## 2. Identificación del diagrama

| Campo                                 | Valor                                       |
| ------------------------------------- |---------------------------------------------|
| **Identificador**                     | `DS-003`                                    |
| **Nombre**                            | Recuperar credenciales                      |
| **Tipo UML**                          | Sequence Diagram                            |
| **Nivel**                             | Conceptual o de análisis                    |
| **Elemento funcional principal**      | `CU-003 — Recuperar credenciales`           |
| **Actor principal**                   | `Usuario`                                   |
| **Diagrama de actividad relacionado** | `DA-002 — Recuperar credenciales`           |
| **Requisito funcional principal**     | `RF-SEG-005 — Recuperar credenciales`       |
| **Regla de negocio principal**        | `RN-SEG-011 — Recuperación de credenciales` |
| **Estado en Visual Paradigm 17**      | Creado y consolidado                        |

El nombre de la representación gráfica vigente en Visual Paradigm 17 es:

`DS-003 — Recuperar credenciales`

El identificador documental y el nombre visible del diagrama deberán mantenerse coordinados, sin interpretar el identificador `DS-003` como nombre de una clase, operación o componente del modelo.

---

## 3. Alcance

### 3.1. Recuperación de la capacidad de autenticación

`DS-003` representa la colaboración conceptual necesaria para que un `Usuario` que no puede utilizar normalmente las credenciales o evidencias requeridas por el mecanismo de autenticación aplicable pueda intentar recuperar su capacidad de autenticación.

El alcance de DS-003 comprende conceptualmente:

- solicitud de recuperación;
- determinación de las condiciones de recuperación aplicables;
- tratamiento de recuperación no aplicable;
- tratamiento de condiciones temporalmente no disponibles;
- posibilidad de conservar una recuperación pendiente cuando resulte seguro;
- acreditación de legitimidad;
- nuevos intentos de acreditación cuando resulten permitidos;
- establecimiento de nuevas credenciales o evidencias;
- validación y corrección de propuestas;
- cancelación voluntaria antes de la modificación efectiva;
- modificación efectiva de credenciales o evidencias;
- determinación del estado efectivo resultante;
- tratamiento de modificación completada, no completada o no determinable;
- conservación y Resultado de trazabilidad;
- tratamiento funcional de la trazabilidad obligatoria no conservada;
- y comunicación conceptual de incidencias que requieran intervención.

La recuperación deberá mantenerse diferenciada de:

* autenticarse;
* iniciar automáticamente un contexto autenticado;
* cambiar voluntariamente unas credenciales válidas por otras;
* restablecer administrativamente las credenciales de otro `Usuario`;
* desbloquear un `Usuario`;
* rehabilitar un `Usuario`;
* habilitar o deshabilitar un `Usuario`;
* modificar el Estado funcional de un `Usuario`;
* asignar o retirar Roles;
* asignar o retirar Permisos;
* y determinar la autorización efectiva para una operación protegida.

La finalización satisfactoria de la recuperación no implicará por sí misma que el `Usuario` haya iniciado sesión.

### 3.2. Identidad de acceso

El diagrama podrá representar la utilización de una identidad de acceso para determinar sobre qué acceso se pretende realizar la recuperación.

La identidad de acceso deberá mantenerse como concepto funcional.

No deberá introducirse una lifeline independiente denominada:

`Identidad de acceso`

únicamente por existir dicho concepto en el flujo.

Su representación en los mensajes no implicará:

* una clase `IdentidadAcceso`;
* una tabla;
* un atributo concreto;
* un nombre de usuario;
* un correo electrónico;
* un teléfono;
* ni otro identificador técnico determinado.

La presentación de una identidad de acceso tampoco implicará por sí misma:

* que dicha identidad exista;
* que el actor sea su titular;
* que se haya acreditado legitimidad;
* que se haya producido autenticación;
* ni que exista un contexto autenticado.

### 3.3. Mecanismo de recuperación

`DS-003` deberá permitir representar que la recuperación depende de un mecanismo aplicable al acceso cuya capacidad de autenticación pretende recuperarse.

El diagrama no deberá fijar universalmente dicho mecanismo como:

* correo electrónico;
* SMS;
* código temporal;
* enlace;
* pregunta de seguridad;
* dispositivo;
* certificado;
* dato biométrico;
* token;
* intervención administrativa;
* ni cualquier otra solución técnica concreta.

La determinación del mecanismo deberá representarse como una responsabilidad conceptual de la recuperación.

### 3.4. Acreditación de legitimidad

La recuperación no deberá permitir modificar las credenciales únicamente porque un actor haya presentado una identidad de acceso.

Antes de autorizar la modificación efectiva deberá existir evidencia suficiente de legitimidad conforme al mecanismo de recuperación aplicable.

`DS-003` representará la colaboración con una responsabilidad específica de:

`Acreditación de legitimidad`

para mantener separadas:

* la coordinación global de la recuperación;
* la obtención de evidencias;
* la evaluación de dichas evidencias;
* y la modificación efectiva de las credenciales.

La acreditación de legitimidad no deberá confundirse con una autenticación ordinaria ni implicará por sí misma la creación de un contexto autenticado.

### 3.5. Modificación efectiva de credenciales

Cuando la legitimidad resulte suficientemente acreditada y la recuperación pueda continuar, `DS-003` representará la interacción necesaria para establecer, sustituir o habilitar las credenciales o evidencias requeridas.

La responsabilidad encargada de coordinar la recuperación no deberá interpretarse automáticamente como responsable directa del almacenamiento o modificación técnica de las credenciales.

Por este motivo se mantendrá una responsabilidad conceptual diferenciada:

`Gestión de credenciales`

La representación no determinará:

* formato de credenciales;
* algoritmo criptográfico;
* hash;
* cifrado;
* almacenamiento;
* tabla;
* repositorio;
* proveedor;
* protocolo;
* dispositivo;
* ni mecanismo técnico concreto.

### 3.6. Estado efectivo y Resultado

`DS-003` deberá mantener diferenciados:

* el estado efectivo de las credenciales o de la capacidad de autenticación;
* el Resultado funcional comunicado al `Usuario`;
* el Resultado del registro de trazabilidad;
* y el Resultado de una posible comunicación de incidencia.

Por tanto:

**estado efectivo de las credenciales ≠ Resultado de la trazabilidad**

y:

**fallo posterior de trazabilidad ≠ reversión automática de unas credenciales ya modificadas de forma fiable**

Del mismo modo:

**fallo de comunicación ≠ modificación automática del estado efectivo de las credenciales**

Cuando no pueda determinarse de forma fiable si la modificación llegó a producirse, el diagrama deberá mantener dicha situación diferenciada de un fallo confirmado y de un éxito confirmado.

### 3.7. Cancelación

Cuando el `Usuario` pueda cancelar voluntariamente la recuperación antes de que se produzca una modificación efectiva irreversible o consolidada, el diagrama deberá representar dicha decisión como una actuación del actor.

La cancelación voluntaria deberá mantenerse diferenciada de:

* acreditación insuficiente;
* mecanismo de recuperación no disponible;
* recuperación no autorizada;
* fallo funcional;
* fallo técnico;
* interrupción no controlada;
* y estado posterior no determinable.

La imposibilidad de continuar no deberá reinterpretarse como una cancelación realizada por el `Usuario`.

### 3.8. Interrupción y determinación posterior del estado

Cuando la interacción resulte interrumpida en un punto en el que pueda existir duda sobre la modificación efectiva de las credenciales, `DS-003` podrá representar:

* la interrupción del recorrido normal;
* la necesidad de determinar posteriormente el estado efectivo;
* la continuación coherente a partir del estado conocido;
* y la posible generación de una incidencia cuando el estado no pueda determinarse de forma fiable.

El diagrama no deberá desarrollar el mecanismo técnico completo de recuperación ante fallos.

### 3.9. Trazabilidad e incidencias

La recuperación deberá permitir conservar la trazabilidad exigida por las reglas vigentes.

La trazabilidad deberá mantenerse como responsabilidad diferenciada de la modificación efectiva de las credenciales.

Una incidencia que requiera intervención podrá originar una comunicación mediante la responsabilidad conceptual correspondiente.

La comunicación de una incidencia no deberá incorporarse al recorrido ordinario cuando no exista una condición que la justifique.

### 3.10. Fuera de alcance

Quedan fuera del alcance de `DS-003`:

* implementación concreta de autenticación;
* algoritmos criptográficos;
* hashes;
* cifrado;
* contraseñas como mecanismo universal;
* tokens como mecanismo universal;
* códigos temporales concretos;
* enlaces de recuperación concretos;
* correo electrónico como canal obligatorio;
* SMS como canal obligatorio;
* notificaciones push;
* proveedores externos no definidos por las fuentes;
* endpoints;
* controladores;
* servicios técnicos todavía no definidos;
* repositorios;
* persistencia;
* tablas;
* base de datos;
* almacenamiento local concreto;
* sesiones HTTP;
* cookies;
* creación automática de contexto autenticado;
* transacciones;
* `commit`;
* `rollback`;
* reintentos técnicos;
* mecanismos concretos de recuperación ante fallos;
* frameworks;
* y tecnologías de implementación.

### 3.11. Nota sobre la identificación de Combined Fragments

> Los identificadores auxiliares `F1`, `F2` y equivalentes permiten localizar los fragmentos citados en esta ficha. Sus nombres visibles expresan la función y el operador UML.

---

## 4. Fuentes

### 4.1. Fuente principal

La fuente funcional principal es:

`CU-003 — Recuperar credenciales`

`DS-003` deberá representar sus interacciones sin modificar:

* propósito;
* actor principal;
* precondiciones;
* postcondiciones;
* responsabilidades;
* alternativas;
* excepciones;
* ni Resultados.

### 4.2. Diagrama de actividad relacionado

`DA-002 — Recuperar credenciales`

constituye la representación complementaria del flujo global.

`DS-003` no deberá reproducir literalmente todas sus actividades, decisiones, fusiones y recorridos.

La relación será:

* `DA-002` explica principalmente **qué recorrido funcional se sigue**;
* `DS-003` explica principalmente **qué participantes colaboran y en qué orden**.

Las actividades de `DA-002` deberán trasladarse al diagrama de secuencia únicamente cuando impliquen una interacción significativa entre participantes o resulten necesarias para comprender una decisión representada.

### 4.3. Marco de diagramas de secuencia

`DS-000 — Marco de diagramas de secuencia`

establece las reglas documentales y conceptuales aplicables a `DS-003`.

En particular, `DS-003` deberá:

* declarar expresamente su nivel de representación;
* justificar sus participantes;
* utilizar mensajes adecuados a dicho nivel;
* representar alternativas y excepciones únicamente cuando resulten significativas;
* mantener la trazabilidad con sus fuentes;
* y evitar introducir componentes técnicos todavía no justificados.

### 4.4. Diagramas precedentes

`DS-001 — Iniciar sesión`

y:

`DS-002 — Cerrar sesión`

constituyen precedentes de la familia y podrán utilizarse como referencia para:

* nivel de representación;
* granularidad;
* documentación de participantes;
* documentación de mensajes;
* tratamiento de trazabilidad;
* tratamiento de incidencias;
* correspondencia entre la fuente canónica y su materialización UML;
* y proceso de revisión de la materialización.

No deberán copiarse automáticamente sus participantes ni sus mensajes.

La recuperación de credenciales constituye un comportamiento diferente de iniciar o cerrar sesión y deberá disponer únicamente de las responsabilidades justificadas por sus propias fuentes.

### 4.5. Requisitos y reglas

Deberán respetarse especialmente:

* `RF-SEG-005 — Recuperar credenciales`;
* `RF-SEG-003 — Autenticar Usuario`, únicamente en cuanto sea necesario mantener diferenciada la recuperación de la autenticación;
* `RN-SEG-011 — Recuperación de credenciales`;
* `RN-SEG-006 — Autenticación de Usuario`;
* `RN-SEG-007`;
* `RN-SEG-008`;
* `RN-SEG-009`;
* `RN-AUD-003`;
* y las demás reglas vigentes de seguridad, trazabilidad, incidencias y comunicación que resulten aplicables.

### 4.6. Dominio

Deberán respetarse especialmente:

* `DOM-001 — Glosario de dominio`;
* `DOM-002 — Reglas de negocio del dominio`;
* `DOM-003 — Modelo conceptual del dominio`.

Los términos:

* `Usuario`;
* identidad de acceso;
* credenciales;
* autenticación;
* contexto autenticado;
* legitimidad;
* `Auditoria`;
* Resultado;
* incidencia;
* y comunicación

deberán conservar el significado establecido por las fuentes responsables.

La representación en `DS-003` no deberá convertir automáticamente un concepto funcional en una clase, tabla, atributo, servicio o componente.

### 4.7. Arquitectura y nomenclatura

También deberán respetarse:

* `ARQ-000 — Marco de documentación y gobierno de la arquitectura`;
* `NOM-001 — Nomenclatura documental`;
* `NOM-002 — Nomenclatura de diseño y UML`.

`ARQ-000` determina la responsabilidad documental de la familia `DS`.

`NOM-001` gobierna la identificación, nombre físico, estado y versionado documental.

`NOM-002` gobierna la nomenclatura y representación de los elementos UML.

---

## 5. Nivel de representación

`DS-003` se elaborará inicialmente en nivel:

**conceptual o de análisis**

Los participantes deberán representar:

* actores;
* responsabilidades conceptuales;
* o elementos suficientemente justificados por las fuentes vigentes.

No deberán interpretarse automáticamente como:

* clases;
* servicios;
* controladores;
* componentes;
* interfaces;
* repositorios;
* tablas;
* módulos;
* procesos técnicos;
* ni elementos definitivos de implementación.

Los mensajes deberán expresar intención funcional o conceptual.

Se evitarán denominaciones que anticipen:

* tecnologías;
* protocolos;
* almacenamiento;
* frameworks;
* APIs;
* mecanismos criptográficos;
* canales concretos;
* o estructuras de persistencia

que todavía no hayan sido definidos por una fuente responsable.

El nivel conceptual permitirá determinar si la distribución de responsabilidades resulta coherente antes de adoptar posteriormente decisiones de diseño técnico.

---

## 6. Participantes

### 6.1. Criterio general

`DS-003` utilizará inicialmente seis lifelines:

1. `Usuario`;
2. `Recuperación de credenciales`;
3. `Acreditación de legitimidad`;
4. `Gestión de credenciales`;
5. `Trazabilidad`;
6. `Comunicación`.

Esta distribución permite separar:

* la iniciativa del actor;
* la coordinación global de la recuperación;
* la acreditación necesaria para autorizarla;
* la modificación efectiva de las credenciales;
* el registro de trazabilidad;
* y las comunicaciones excepcionales que puedan resultar necesarias.

La existencia de estas lifelines no implicará que deban existir posteriormente seis clases, servicios o componentes con los mismos nombres.

---

### 6.2. `Usuario`

**Tipo UML:** Actor reutilizado del modelo vigente.

**Descripción:**

Representa la identidad de acceso que solicita recuperar su capacidad de autenticación.

En `DS-003`, el `Usuario` podrá:

* iniciar la solicitud de recuperación;
* aportar la identidad de acceso o información funcionalmente equivalente requerida por el mecanismo aplicable;
* aportar las evidencias de legitimidad que correspondan;
* realizar las actuaciones necesarias para establecer las nuevas credenciales o evidencias cuando proceda;
* cancelar voluntariamente la recuperación cuando todavía resulte posible;
* y recibir el Resultado funcional correspondiente.

La participación del `Usuario` no implica que:

* se encuentre autenticado;
* exista un contexto autenticado;
* la identidad presentada haya sido validada;
* la legitimidad haya sido acreditada;
* ni la recuperación vaya a resultar satisfactoria.

`Usuario` deberá reutilizar el actor UML vigente y no crearse como una copia específica para `DS-003`.

---

### 6.3. `Recuperación de credenciales`

**Tipo conceptual:** responsabilidad principal de coordinación.

**Descripción:**

Representa la responsabilidad conceptual encargada de coordinar el proceso de recuperación de la capacidad de autenticación.

Será responsable de articular conceptualmente:

* recepción de la solicitud;
* identificación del acceso sobre el que se pretende actuar;
* determinación del mecanismo de recuperación aplicable;
* coordinación con la acreditación de legitimidad;
* decisión de continuar o no conforme al Resultado obtenido;
* coordinación con la gestión de credenciales cuando la recuperación pueda realizarse;
* solicitud de trazabilidad;
* tratamiento conceptual de Resultados;
* y comunicación final adecuada al `Usuario`.

No deberá interpretarse automáticamente como:

* controlador;
* endpoint;
* servicio de aplicación;
* caso de uso implementado;
* clase;
* componente;
* API;
* ni módulo técnico definitivo.

No deberá asumir internamente responsabilidades que se han mantenido expresamente diferenciadas mediante otras lifelines.

---

### 6.4. `Acreditación de legitimidad`

**Tipo conceptual:** responsabilidad de evaluación.

**Descripción:**

Representa la responsabilidad conceptual encargada de determinar si existe evidencia suficiente para considerar legítima la recuperación solicitada.

Podrá intervenir para:

* determinar qué evidencia resulta necesaria conforme al mecanismo aplicable;
* recibir o evaluar la evidencia aportada;
* determinar si resulta suficiente;
* y devolver un Resultado conceptual a la responsabilidad de recuperación.

Su participación no implica un mecanismo universal de acreditación.

No deberá interpretarse automáticamente como:

* contraseña;
* código;
* token;
* correo electrónico;
* SMS;
* certificado;
* biometría;
* proveedor de identidad;
* servicio externo;
* clase;
* ni componente técnico determinado.

La acreditación satisfactoria de legitimidad no equivale por sí misma a:

* autenticación ordinaria;
* creación de contexto autenticado;
* modificación efectiva de credenciales;
* ni autorización general del `Usuario`.

---

### 6.5. `Gestión de credenciales`

**Tipo conceptual:** responsabilidad de modificación efectiva.

**Descripción:**

Representa la responsabilidad conceptual encargada de establecer, sustituir o habilitar las credenciales o evidencias necesarias cuando la recuperación haya sido autorizada.

Su participación permite mantener diferenciados:

* el proceso que decide si la recuperación puede continuar;
* y la actuación que modifica efectivamente el estado relacionado con las credenciales.

Podrá:

* recibir una solicitud autorizada de modificación;
* realizar conceptualmente la modificación necesaria;
* determinar el Resultado efectivo de dicha actuación;
* y devolver dicho Resultado a `Recuperación de credenciales`.

No deberá interpretarse automáticamente como:

* repositorio;
* tabla;
* base de datos;
* gestor de contraseñas;
* proveedor de identidad;
* almacén de secretos;
* servicio criptográfico;
* algoritmo de hash;
* controlador;
* endpoint;
* ni servicio técnico definitivo.

Cuando la modificación se haya producido de forma fiable, un fallo posterior de trazabilidad o comunicación no deberá reinterpretarla automáticamente como no realizada.

---

### 6.6. `Trazabilidad`

**Tipo conceptual:** responsabilidad transversal.

**Descripción:**

Representa la responsabilidad conceptual encargada de conservar la trazabilidad exigida para las actuaciones relevantes de recuperación de credenciales.

Podrá recibir solicitudes de registro relativas, según corresponda, a:

* inicio o intento de recuperación;
* Resultado de la acreditación;
* modificación efectiva de credenciales;
* cancelación;
* imposibilidad de completar la recuperación;
* interrupción;
* determinación posterior del estado;
* incidencia;
* u otros acontecimientos cuya trazabilidad resulte exigida por las reglas vigentes.

La responsabilidad de trazabilidad deberá mantenerse diferenciada del estado efectivo de las credenciales.

Por tanto:

**Resultado de trazabilidad ≠ estado efectivo de credenciales**

Un fallo de trazabilidad deberá tratarse conforme a las reglas aplicables, pero no deberá modificar retrospectivamente por sí mismo el estado efectivo ya alcanzado de forma fiable.

`Trazabilidad` no implica:

* una tabla concreta;
* una clase `Auditoria`;
* un repositorio;
* un fichero de log;
* un sistema externo;
* un servicio técnico;
* ni un mecanismo de persistencia determinado.

---

### 6.7. `Comunicación`

**Tipo conceptual:** responsabilidad transversal de comunicación.

**Descripción:**

Representa la responsabilidad conceptual encargada de originar o gestionar una comunicación cuando una incidencia relacionada con la recuperación requiera intervención posterior.

Podrá participar cuando se produzcan situaciones como:

* fallo de trazabilidad que requiera intervención;
* imposibilidad de determinar de forma fiable si las credenciales fueron modificadas;
* fallo que impida completar de forma segura la recuperación;
* interrupción que origine una incidencia;
* u otra situación funcionalmente equivalente prevista por las fuentes vigentes.

Su participación será excepcional cuando se utilice para comunicar incidencias.

No deberá incorporarse al recorrido ordinario únicamente porque el Sistema disponga de capacidades generales de comunicación.

No implica:

* correo electrónico;
* SMS;
* notificación push;
* llamada;
* cola de mensajes;
* servicio externo;
* destinatario técnico concreto;
* plantilla;
* prioridad;
* ni canal determinado.

La existencia de esta responsabilidad conceptual tampoco implica la creación posterior de una clase o servicio denominado `Comunicación`.

---

### 6.8. Responsabilidades que no constituyen lifelines independientes

No se crearán inicialmente lifelines independientes para:

* identidad de acceso;
* credenciales;
* mecanismo de recuperación;
* Resultado;
* Estado;
* incidencia;
* evidencia;
* autenticación;
* contexto autenticado;
* `Persona`;
* `Rol`;
* `Permiso`;
* `UsuarioRol`;
* `PermisoRol`;
* ni `Tipo`.

Estos conceptos podrán formar parte del significado de mensajes, condiciones, guardas o Resultados cuando corresponda, pero su existencia conceptual no justifica por sí sola convertirlos en participantes de la interacción.

En particular:

`Identidad de acceso`

se utilizará como información funcional necesaria para localizar conceptualmente el acceso afectado, no como participante autónomo.

Del mismo modo:

`credenciales`

representará el objeto funcional sobre el que actúa la recuperación, sin presuponer una entidad, clase o almacén independiente dentro del diagrama.

---

### 6.9. Participantes técnicos que no deberán incorporarse

No se consideran participantes necesarios de `DS-003`, en su nivel actual:

* pantalla de recuperación;
* formulario;
* cliente;
* servidor;
* API;
* controlador;
* endpoint;
* middleware;
* repositorio;
* base de datos;
* tabla de usuarios;
* tabla de credenciales;
* servicio de correo;
* servidor SMTP;
* servicio SMS;
* proveedor push;
* cola de mensajes;
* proveedor de identidad;
* gestor de secretos;
* servicio criptográfico;
* almacenamiento local;
* gestor de transacciones;
* framework;
* ni otros elementos técnicos todavía no definidos.

Su incorporación únicamente estará justificada si una fuente posterior consolidada exige representar una interacción concreta con alguno de ellos y el diagrama evoluciona hacia un nivel de diseño o técnico.

---

### 6.10. Orden previsto de las lifelines

La disposición inicial prevista de izquierda a derecha será:

1. `Usuario`;
2. `Recuperación de credenciales`;
3. `Acreditación de legitimidad`;
4. `Gestión de credenciales`;
5. `Trazabilidad`;
6. `Comunicación`.

Esta disposición pretende facilitar la lectura desde:

**actor → coordinación → acreditación → modificación efectiva → responsabilidades transversales**

La posición visual no deberá interpretarse como una dependencia estructural ni como una arquitectura técnica.

Podrá ajustarse durante la construcción en Visual Paradigm 17 cuando resulte necesario para mejorar la legibilidad, siempre que se conserve la semántica de las interacciones.

---

## 7. Interacción principal

### 7.1. Objetivo

La interacción principal representará el recorrido satisfactorio de recuperación de credenciales en el que:

* el `Usuario` solicita recuperar su capacidad de autenticación;
* puede determinarse un mecanismo de recuperación aplicable;
* se encuentran disponibles las condiciones necesarias para continuar;
* la legitimidad resulta suficientemente acreditada;
* las nuevas credenciales o evidencias propuestas resultan válidas;
* la modificación puede completarse de forma fiable;
* puede conservarse la trazabilidad exigida;
* y puede comunicarse un Resultado adecuado al `Usuario`.

Los recorridos alternativos y excepcionales deberán incorporarse mediante fragmentos de interacción únicamente cuando resulten necesarios para comprender la colaboración.

La secuencia principal no deberá ocultarse mediante una representación exhaustiva de todas las situaciones excepcionales definidas por `CU-003` y `DA-002`.

---

### 7.2. Inicio de la recuperación

El primer mensaje será:

`solicitar recuperación de credenciales`

**Origen:** `Usuario`
**Destino:** `Recuperación de credenciales`

**Significado:**

El actor solicita recuperar la capacidad de autenticación correspondiente a una identidad de acceso.

La solicitud no implica todavía:

* existencia confirmada de la identidad indicada;
* legitimidad acreditada;
* autenticación;
* contexto autenticado;
* ni autorización funcional.

La información necesaria para identificar funcionalmente el acceso podrá formar parte del mensaje sin determinar su representación técnica concreta.

---

### 7.3. Determinación de condiciones aplicables

`Recuperación de credenciales` deberá determinar conceptualmente:

* si existe una identidad de acceso susceptible de participar en el procedimiento;
* qué condiciones resultan aplicables;
* qué mecanismo de recuperación puede utilizarse;
* y si dicho mecanismo puede continuar de forma suficientemente segura.

Esta actuación podrá representarse mediante una ejecución conceptual de la propia responsabilidad:

`determinar condiciones de recuperación`

No será necesario crear una lifeline independiente únicamente para representar:

* identidad de acceso;
* mecanismo de recuperación;
* configuración;
* Estado;
* o reglas aplicables.

La determinación deberá producirse sin revelar innecesariamente al actor información sobre:

* existencia de la identidad;
* `Usuario` asociado;
* Estado funcional;
* credenciales;
* ni condiciones internas de seguridad.

---

### 7.4. Continuación hacia la acreditación

Cuando exista un mecanismo aplicable y las condiciones necesarias permitan continuar, `Recuperación de credenciales` solicitará:

`solicitar acreditación de legitimidad`

**Origen:** `Recuperación de credenciales`
**Destino:** `Acreditación de legitimidad`

La solicitud deberá expresar que es necesario determinar si el actor se encuentra suficientemente legitimado para recuperar la capacidad de autenticación correspondiente.

La interacción no deberá interpretarse como autenticación ordinaria.

---

### 7.5. Solicitud de evidencias

`Acreditación de legitimidad` solicitará al actor las evidencias o actuaciones necesarias:

`solicitar evidencia de legitimidad`

**Origen:** `Acreditación de legitimidad`
**Destino:** `Usuario`

El mensaje no deberá especificar universalmente:

* contraseña;
* código;
* token;
* correo electrónico;
* SMS;
* certificado;
* dato biométrico;
* dispositivo;
* ni cualquier mecanismo concreto.

La naturaleza de la evidencia dependerá del mecanismo aplicable.

---

### 7.6. Aportación de evidencias

El `Usuario` responderá mediante:

`aportar evidencia de legitimidad`

**Origen:** `Usuario`
**Destino:** `Acreditación de legitimidad`

La recepción de evidencia no implicará que esta resulte correcta o suficiente.

---

### 7.7. Evaluación de legitimidad

`Acreditación de legitimidad` evaluará conceptualmente las evidencias disponibles.

Podrá representarse mediante una ejecución interna:

`evaluar legitimidad`

El Resultado relevante se devolverá a:

`Recuperación de credenciales`

mediante:

`comunicar Resultado de acreditación`

La respuesta deberá permitir diferenciar al menos:

* legitimidad suficientemente acreditada;
* legitimidad insuficiente;
* imposibilidad de determinarla de forma suficientemente fiable cuando corresponda.

No será necesario representar internamente cada comprobación utilizada por el mecanismo de acreditación.

---

### 7.8. Solicitud de modificación de credenciales

Cuando la legitimidad resulte suficientemente acreditada, `Recuperación de credenciales` solicitará a:

`Gestión de credenciales`

la continuación del procedimiento mediante:

`habilitar establecimiento de nuevas credenciales`

**Origen:** `Recuperación de credenciales`
**Destino:** `Gestión de credenciales`

El mensaje significa que el procedimiento puede pasar a la fase en la que el actor aporte o establezca las credenciales o evidencias necesarias.

No significa que las credenciales hayan sido modificadas todavía.

---

### 7.9. Solicitud de nuevas credenciales o evidencias

`Gestión de credenciales` solicitará al `Usuario`:

`solicitar nuevas credenciales o evidencias`

**Origen:** `Gestión de credenciales`
**Destino:** `Usuario`

El mensaje permanecerá abierto a diferentes mecanismos de autenticación.

---

### 7.10. Aportación de nuevas credenciales o evidencias

El `Usuario` proporcionará:

`aportar nuevas credenciales o evidencias`

**Origen:** `Usuario`
**Destino:** `Gestión de credenciales`

La propuesta deberá validarse antes de producir una modificación efectiva.

---

### 7.11. Validación de la propuesta

`Gestión de credenciales` realizará conceptualmente:

`validar nuevas credenciales o evidencias`

La validación deberá determinar si la propuesta cumple las reglas correspondientes al mecanismo aplicable.

No deberá presuponer universalmente:

* política de contraseña;
* longitud concreta;
* composición concreta;
* formato técnico;
* algoritmo;
* cifrado;
* ni mecanismo de almacenamiento.

---

### 7.12. Aplicación de la modificación

Cuando la propuesta resulte válida y el procedimiento pueda continuar de forma segura, `Gestión de credenciales` realizará:

`aplicar modificación de credenciales`

Esta interacción representa la modificación funcional efectiva.

No representa el mecanismo técnico mediante el que se garantizan:

* atomicidad;
* consistencia;
* persistencia;
* reversión;
* recuperación;
* cifrado;
* ni almacenamiento.

---

### 7.13. Determinación del estado efectivo

Después de la actuación, `Gestión de credenciales` deberá determinar conceptualmente si la modificación ha quedado completada de forma suficientemente fiable.

Podrá representarse mediante:

`determinar estado efectivo de credenciales`

y devolver a `Recuperación de credenciales`:

`comunicar estado efectivo de la recuperación`

El Resultado deberá mantenerse diferenciado de la mera ejecución del mensaje anterior.

Por tanto:

**solicitar o ejecutar una modificación ≠ modificación confirmada de forma fiable**

---

### 7.14. Solicitud de trazabilidad

Cuando corresponda continuar el recorrido, `Recuperación de credenciales` solicitará:

`conservar trazabilidad de la recuperación`

**Origen:** `Recuperación de credenciales`
**Destino:** `Trazabilidad`

La trazabilidad deberá reflejar el Resultado efectivo que corresponda y no un Resultado supuesto.

---

### 7.15. Resultado de trazabilidad

Cuando resulte relevante para determinar si el procedimiento puede considerarse finalizado normalmente, `Trazabilidad` devolverá:

`comunicar Resultado de trazabilidad`

**Origen:** `Trazabilidad`
**Destino:** `Recuperación de credenciales`

El retorno podrá omitirse gráficamente cuando no aporte claridad en un determinado recorrido, salvo en aquellos fragmentos donde sea necesario diferenciar:

* trazabilidad conservada;
* fallo de trazabilidad;
* y efecto funcional de dicho fallo.

---

### 7.16. Comunicación del Resultado

Cuando la recuperación haya alcanzado un Resultado suficientemente fiable, `Recuperación de credenciales` informará al actor mediante:

`informar Resultado de recuperación`

**Origen:** `Recuperación de credenciales`
**Destino:** `Usuario`

En el recorrido satisfactorio, el mensaje indicará que el procedimiento de recuperación ha finalizado.

No deberá representarse a continuación:

* inicio de sesión;
* establecimiento de contexto autenticado;
* comprobación de Roles;
* comprobación de Permisos;
* ni autorización de una operación.

`CU-003` finaliza en ese punto.

---

## 8. Determinación del mecanismo de recuperación

### 8.1. Responsabilidad

La determinación del mecanismo aplicable corresponde conceptualmente a:

`Recuperación de credenciales`

No se creará inicialmente una lifeline:

`Mecanismo de recuperación`

porque las fuentes vigentes no justifican todavía un participante autónomo con dicha responsabilidad.

---

### 8.2. Fragmento de disponibilidad

La decisión sobre la posibilidad de continuar deberá representarse mediante un fragmento:

`alt`

con guardas conceptuales equivalentes a:

`[recuperación aplicable]`

y:

`[recuperación no aplicable]`

En la rama:

`[recuperación aplicable]`

la interacción continuará hacia:

`F2 — Disponibilidad de condiciones`

Solo dentro de:

`F2 → [condiciones disponibles]`

se continuará hacia:

`Acreditación de legitimidad`

La rama:

`[condiciones temporalmente no disponibles]`

recibirá el tratamiento definido mediante F2.1.

En la segunda rama no se modificarán credenciales y se comunicará un Resultado funcional adecuado.

---

### 8.3. Recuperación no aplicable

Cuando no exista un mecanismo de recuperación que pueda utilizarse de forma suficientemente segura:

`Recuperación de credenciales`

informará al `Usuario` mediante:

`informar recuperación no disponible`

La comunicación no deberá revelar innecesariamente:

* que la identidad existe;
* cuál es su Estado;
* qué información interna falta;
* ni cuál es la causa concreta cuando ello pueda comprometer la seguridad.

Cuando exista otro procedimiento permitido podrá informarse conceptualmente de su disponibilidad sin desarrollar dicho procedimiento dentro de `DS-003`.

---

### 8.4. Condiciones temporalmente no disponibles

Cuando exista un mecanismo aplicable pero una condición necesaria no se encuentre temporalmente disponible, deberá distinguirse esta situación de una inexistencia definitiva de recuperación.

Se utilizará un fragmento `alt` con guardas:

`[condiciones disponibles]`

`[condiciones temporalmente no disponibles]`

La rama:

`[condiciones disponibles]`

permitirá continuar hacia la acreditación de legitimidad.

La rama:

`[condiciones temporalmente no disponibles]`

no deberá conducir automáticamente a una recuperación pendiente.

Dentro de dicha rama deberá determinarse si el estado de recuperación puede conservarse de forma suficientemente segura.

Se utilizará una decisión auxiliar con:

`[puede quedar pendiente de forma segura]`

`[no puede quedar pendiente de forma segura]`

En ningún caso deberán reducirse las condiciones de seguridad para completar artificialmente la recuperación.

---

### 8.5. Recuperación pendiente o no completada

Cuando pueda conservarse de forma segura un estado pendiente:

`Recuperación de credenciales`

podrá realizar conceptualmente:

`mantener recuperación pendiente`

y posteriormente comunicar al `Usuario`:

`informar recuperación pendiente`

La situación:

`recuperación pendiente`

deberá mantenerse diferenciada de:

- recuperación satisfactoria;
- recuperación no autorizada;
- cancelación;
- fallo;
- e interrupción con estado no determinable.

Cuando no pueda conservarse de forma segura dicho estado pendiente, el procedimiento no deberá permanecer artificialmente abierto.

En dicho recorrido se utilizará:

`informar recuperación no completada`

y deberá iniciarse posteriormente un nuevo procedimiento cuando corresponda.

No se representará en `DS-003` el mecanismo técnico mediante el que pudiera conservarse una recuperación pendiente.

---

## 9. Acreditación de legitimidad

### 9.1. Fragmento principal de acreditación

El Resultado de:

`evaluar legitimidad`

deberá representarse mediante un fragmento:

`alt`

con guardas conceptuales:

`[legitimidad suficientemente acreditada]`

y:

`[legitimidad insuficiente]`

La rama satisfactoria continuará hacia `Gestión de credenciales`.

La rama insuficiente no deberá permitir modificación efectiva.

---

### 9.2. Legitimidad insuficiente

Cuando la evidencia resulte insuficiente:

`Acreditación de legitimidad`

devolverá a:

`Recuperación de credenciales`

un Resultado no satisfactorio.

`Recuperación de credenciales` deberá impedir que la interacción continúe hacia la modificación efectiva mientras no se obtenga legitimidad suficiente.

La información comunicada al `Usuario` no deberá revelar de forma insegura qué elementos concretos:

* coinciden;
* no coinciden;
* existen;
* o no existen

dentro de la información interna.

---

### 9.3. Nuevo intento de acreditación

Cuando las reglas del mecanismo aplicable permitan aportar nueva evidencia o realizar actuaciones adicionales después de un Resultado insuficiente, podrá repetirse la acreditación.

Se utilizará:

`F9 — loop`

con la guarda:

`[legitimidad insuficiente y pueda intentarse nuevamente de forma segura]`

F9 se situará:

- después de la primera evaluación de legitimidad;
- después de `comunicar Resultado de acreditación`;
- y antes de F3, que determinará el Resultado definitivo de acreditación.

Dentro de F9 se representará, en este orden:

`solicitar evidencia de legitimidad`

`aportar evidencia de legitimidad`

`evaluar legitimidad`

`comunicar Resultado de acreditación`

F9 no establecerá:

- número máximo de intentos;
- tiempo de espera;
- bloqueo;
- contador;
- ni política técnica de reintentos

si dichas condiciones no proceden de una fuente responsable.

Al finalizar F9, F3 deberá evaluar el Resultado de acreditación vigente.

Por tanto:

**F9 precede a F3**

y no deberá colocarse después de la decisión definitiva de acreditación.

---

### 9.4. Finalización por legitimidad insuficiente

Cuando no resulte posible continuar de forma segura, `Recuperación de credenciales` comunicará:

`informar recuperación no autorizada`

al `Usuario`.

El mensaje no deberá utilizar una formulación que revele innecesariamente información interna sensible.

La recuperación finalizará sin modificar las credenciales.

---

## 10. Modificación efectiva de credenciales

### 10.1. Validación previa

La modificación efectiva únicamente podrá producirse después de:

* legitimidad suficientemente acreditada;
* disponibilidad de las condiciones necesarias;
* aportación de las nuevas credenciales o evidencias requeridas;
* y validación satisfactoria de la propuesta.

---

### 10.2. Propuesta no válida

La primera detección de una propuesta no válida podrá originar una corrección mediante F10 cuando resulte posible continuar de forma segura.

Durante cada corrección se utilizará:

`informar propuesta no válida`

desde:

`Gestión de credenciales`

hacia:

`Usuario`

La información comunicada deberá limitarse a las condiciones que puedan mostrarse de forma segura y resulten necesarias para corregir la propuesta.

Después de finalizar los intentos permitidos, F4 determinará el Resultado definitivo.

Si la propuesta continúa siendo no válida, la rama:

`[propuesta no válida]`

deberá representar:

1. `informar propuesta no válida`;
2. `informar recuperación no completada`.

No deberá ejecutarse ninguna modificación efectiva desde dicha rama.

La propuesta no válida deberá mantenerse diferenciada de:

- cancelación voluntaria;
- legitimidad insuficiente;
- fallo durante la modificación;
- y estado efectivo no determinable.

---

### 10.3. Corrección de la propuesta

Cuando una propuesta no resulte válida y las reglas aplicables permitan presentar una nueva, podrá repetirse la interacción de corrección.

Se utilizará:

`F10 — loop`

con la guarda:

`[propuesta no válida y pueda presentarse una nueva propuesta de forma segura]`

F10 se situará:

- después de la primera validación de nuevas credenciales o evidencias;
- y antes de F4, que determinará el Resultado definitivo de validación.

Dentro de F10 se representará, en este orden:

`informar propuesta no válida`

`solicitar nuevas credenciales o evidencias`

`aportar nuevas credenciales o evidencias`

`validar nuevas credenciales o evidencias`

No se fijará un número máximo de correcciones sin una regla responsable que lo establezca.

Al finalizar F10, F4 deberá evaluar el Resultado vigente de validación.

Por tanto:

**F10 precede a F4**

y no deberá colocarse después de la decisión definitiva de validación.

---

### 10.4. Modificación efectiva y determinación del estado

Cuando la propuesta resulte válida:

`Gestión de credenciales`

realizará:

`aplicar modificación de credenciales`

y posteriormente:

`determinar estado efectivo de credenciales`

Cuando pueda confirmarse de forma fiable que la modificación quedó completada, comunicará:

`comunicar estado efectivo de la recuperación`

a:

`Recuperación de credenciales`.

---

### 10.5. Fallo antes de la modificación efectiva

Cuando se produzca un fallo antes de modificar las credenciales y la interacción no pueda continuar de forma fiable:

* no deberá producirse una modificación parcial;
* deberá conservarse un estado funcionalmente coherente;
* se comunicará un Resultado no satisfactorio;
* y se conservará la trazabilidad de la incidencia cuando resulte posible y seguro.

No es necesario representar en el Sequence Diagram el mecanismo transaccional utilizado para preservar dicha consistencia.

---

### 10.6. Fallo durante la modificación efectiva

Cuando se produzca un fallo durante:

`aplicar modificación de credenciales`

el diagrama deberá evitar representar automáticamente el Resultado como:

`recuperación fallida`

sin determinar antes el estado efectivo cuando exista incertidumbre.

La interacción deberá conducir conceptualmente a:

`determinar estado efectivo de credenciales`

---

## 11. Cancelación

### 11.1. Condición

La cancelación voluntaria podrá producirse cuando el `Usuario` decida no continuar antes de que la modificación efectiva haya quedado completada y mientras resulte seguro abandonar el procedimiento.

La cancelación deberá mantenerse diferenciada de:

- legitimidad insuficiente;
- propuesta no válida;
- mecanismo de recuperación no disponible;
- condiciones temporalmente no disponibles;
- fallo funcional;
- interrupción;
- y estado efectivo no determinable.

---

### 11.2. Fragmento F7

La cancelación se representará mediante:

`F7 — alt continuación o cancelación`

y no mediante `opt`.

F7 se situará dentro de:

`F4 → [propuesta válida]`

y antes de cualquier modificación efectiva.

Tendrá dos operandos:

`[Usuario cancela y la cancelación resulta segura]`

`[Usuario continúa]`

Esta representación garantiza que cancelación y continuación sean recorridos mutuamente excluyentes.

---

### 11.3. Rama de cancelación

Dentro de:

`[Usuario cancela y la cancelación resulta segura]`

se representará:

`cancelar recuperación`

**Origen:** `Usuario`

**Destino:** `Recuperación de credenciales`

y posteriormente:

`informar recuperación cancelada`

**Origen:** `Recuperación de credenciales`

**Destino:** `Usuario`

Esta rama finalizará sin ejecutar:

`aplicar modificación de credenciales`

Cuando corresponda, la cancelación podrá conservar la trazabilidad exigida conforme a las reglas vigentes.

---

### 11.4. Rama de continuación

Dentro de:

`[Usuario continúa]`

se iniciará la actuación que puede producir la modificación efectiva.

Se representará posteriormente:

`aplicar modificación de credenciales`

seguido de:

`determinar estado efectivo de credenciales`

y:

`comunicar estado efectivo de la recuperación`

La modificación efectiva no deberá aparecer fuera de esta rama.

---

### 11.5. Alcance temporal de la cancelación

F7 constituye una representación resumida del último punto conceptual en el que resulta necesario distinguir:

- abandono voluntario;
- y continuación hacia la modificación efectiva.

Su ubicación no significa que el `Usuario` únicamente pueda cancelar exactamente en ese instante.

Funcionalmente podrá cancelar en cualquier punto anterior en el que las reglas aplicables permitan abandonar de forma segura.

Sin embargo, el Sequence Diagram no repetirá múltiples fragmentos de cancelación a lo largo de todo el recorrido.

---

### 11.6. Límites

La cancelación no deberá representar:

- fallo del Sistema;
- legitimidad insuficiente;
- propuesta no válida;
- imposibilidad de continuar;
- ausencia de mecanismo aplicable;
- interrupción;
- ni estado no determinable.

Tampoco implicará:

- bloquear el `Usuario`;
- deshabilitarlo;
- modificar Roles o Permisos;
- cerrar un contexto autenticado existente;
- ni modificar credenciales que todavía no hayan sido sustituidas de forma efectiva.

---

## 12. Modificación efectiva y determinación del estado

### 12.1. Condición previa

La modificación efectiva de credenciales o evidencias únicamente podrá iniciarse cuando:

* exista un mecanismo de recuperación aplicable;
* las condiciones necesarias permitan continuar;
* la legitimidad haya quedado suficientemente acreditada;
* exista una propuesta válida;
* y el `Usuario` continúe el procedimiento sin haberlo cancelado de forma segura.

En el Sequence Diagram, la modificación efectiva pertenecerá exclusivamente a:

`F7 → [Usuario continúa]`

No deberá aparecer en:

* `[recuperación no aplicable]`;
* `[condiciones temporalmente no disponibles]`;
* `[legitimidad insuficiente]`;
* `[propuesta no válida]`;
* ni `[Usuario cancela y la cancelación resulta segura]`.

---

### 12.2. Aplicación de la modificación

Se representará mediante:

`aplicar modificación de credenciales`

como self-message de:

`Gestión de credenciales`

Este mensaje representa conceptualmente la actuación que puede producir el establecimiento, sustitución o habilitación efectiva de las credenciales o evidencias necesarias.

No determina:

* mecanismo de persistencia;
* algoritmo criptográfico;
* hash;
* cifrado;
* transacción;
* `commit`;
* `rollback`;
* repositorio;
* tabla;
* API;
* ni estrategia técnica de atomicidad.

La ejecución del mensaje no deberá interpretarse por sí sola como confirmación de recuperación satisfactoria.

---

### 12.3. Determinación del estado efectivo

Después de:

`aplicar modificación de credenciales`

se representará:

`determinar estado efectivo de credenciales`

como self-message de:

`Gestión de credenciales`

La responsabilidad deberá determinar, cuando resulte posible, cuál es el estado efectivo alcanzado después de la actuación.

El Sequence Diagram deberá diferenciar:

* que una modificación haya sido solicitada;
* que una modificación haya sido ejecutada;
* y que su estado efectivo pueda determinarse de forma suficientemente fiable.

No deberá inferirse automáticamente el Resultado a partir del último mensaje ejecutado.

---

### 12.4. Comunicación del estado efectivo

Después de determinar el estado se utilizará:

`comunicar estado efectivo de la recuperación`

desde:

`Gestión de credenciales`

hacia:

`Recuperación de credenciales`

Este retorno conceptual proporcionará la información necesaria para seleccionar posteriormente el recorrido correspondiente de F5.

No representa:

* un código técnico;
* una respuesta HTTP;
* una excepción;
* un objeto;
* un DTO;
* ni una estructura concreta de implementación.

---

### 12.5. Resultados relevantes

El estado efectivo deberá permitir diferenciar conceptualmente:

* `[modificación completada de forma fiable]`;
* `[modificación no completada de forma fiable]`;
* `[estado efectivo no determinable]`.

Estas alternativas se representarán mediante F5.

La distinción deberá conservarse incluso cuando una implementación futura utilice mecanismos técnicos diferentes para determinar cada Resultado.

---

### 12.6. Modificación completada de forma fiable

Cuando pueda determinarse suficientemente que la modificación efectiva ha quedado completada, el procedimiento podrá continuar hacia la trazabilidad correspondiente.

Esto no significa todavía que:

* la trazabilidad obligatoria haya quedado conservada;
* el procedimiento completo haya finalizado normalmente;
* el `Usuario` esté autenticado;
* ni exista un contexto autenticado.

El estado efectivo y el Resultado de trazabilidad deberán evaluarse separadamente.

---

### 12.7. Modificación no completada de forma fiable

Cuando pueda determinarse suficientemente que la modificación no ha quedado completada, deberá utilizarse:

`[modificación no completada de forma fiable]`

La recuperación no deberá declararse satisfactoria.

Cuando corresponda se conservará la trazabilidad asociada a la recuperación no completada y se comunicará:

`informar recuperación no completada`

Esta situación no equivale a cancelación voluntaria.

---

### 12.8. Estado efectivo no determinable

Cuando no pueda determinarse con suficiente fiabilidad cuál es el estado efectivo de las credenciales después de una actuación o interrupción relevante, deberá utilizarse:

`[estado efectivo no determinable]`

En este recorrido no deberá comunicarse recuperación satisfactoria.

Se utilizará:

`informar recuperación no completada`

sin afirmar que las credenciales:

* permanecen necesariamente sin modificar;
* hayan sido modificadas;
* deban revertirse;
* ni deban volver a modificarse automáticamente.

Cuando esta situación requiera intervención podrá aplicarse F8.

---

### 12.9. Regla de seguridad

Deberá conservarse:

**estado solicitado ≠ estado ejecutado ≠ estado efectivo determinado**

y el Resultado comunicado deberá basarse en el estado efectivo que pueda determinarse de forma suficientemente fiable.

La representación no deberá inventar mecanismos técnicos para resolver estados inciertos.

---

## 13. Interrupciones

### 13.1. Principio general

Una recuperación podrá verse interrumpida durante su ejecución.

La interrupción no constituye por sí misma un Resultado funcional suficiente.

Después de una interrupción relevante deberá determinarse, cuando corresponda, el estado efectivo alcanzado.

El Sequence Diagram no deberá asumir automáticamente que:

`interrupción = modificación no realizada`

ni que:

`interrupción = modificación realizada`.

---

### 13.2. Interrupción anterior a la modificación efectiva

Cuando la interrupción se produzca antes de que pueda haberse iniciado la modificación efectiva, no deberá suponerse que las credenciales han cambiado.

El recorrido podrá finalizar o continuar posteriormente conforme a las reglas responsables.

`DS-003` no deberá definir mecanismos técnicos de reanudación que no estén establecidos por una fuente responsable.

---

### 13.3. Interrupción durante o después de una actuación potencialmente efectiva

Cuando una interrupción pueda haberse producido después de iniciarse una actuación capaz de modificar efectivamente las credenciales, el comportamiento deberá basarse en:

`determinar estado efectivo de credenciales`

El Resultado podrá ser:

* `[modificación completada de forma fiable]`;
* `[modificación no completada de forma fiable]`;
* `[estado efectivo no determinable]`.

Por tanto, la interrupción no necesitará un Combined Fragment principal independiente cuando F5 represente suficientemente sus posibles consecuencias.

---

### 13.4. Estado no determinable

Si después de la interrupción no puede determinarse con suficiente fiabilidad el estado efectivo, deberá utilizarse:

`[estado efectivo no determinable]`

No deberá comunicarse éxito.

Tampoco deberá afirmarse sin fundamento que la modificación:

* se completó;
* no se completó;
* fue revertida;
* o debe repetirse.

Cuando la situación requiera intervención podrá originarse posteriormente una comunicación mediante F8.

---

### 13.5. Reanudación

Cuando las reglas responsables permitan reanudar una recuperación, la reanudación deberá partir del estado efectivo que pueda determinarse de forma fiable.

No deberá asumirse automáticamente:

* repetir el último mensaje;
* repetir toda la recuperación;
* restaurar credenciales anteriores;
* ejecutar un `rollback`;
* ni continuar desde un punto técnico concreto.

Estas decisiones permanecen fuera de `DS-003` mientras no estén definidas por una fuente responsable.

---

### 13.6. Alcance del Sequence Diagram

`DS-003` representa las consecuencias funcionales relevantes de una interrupción, pero no pretende modelar exhaustivamente:

* caída de procesos;
* pérdida de conexión;
* reinicio de aplicaciones;
* persistencia parcial;
* transacciones;
* recuperación de procesos;
* colas;
* reintentos técnicos;
* ni mecanismos de reconciliación.

La representación deberá permanecer en nivel conceptual o de análisis.

---

## 14. Trazabilidad

### 14.1. Principio general

Los acontecimientos relevantes de la recuperación deberán conservar la trazabilidad exigida por las reglas aplicables.

La responsabilidad conceptual se representará mediante la lifeline:

`Trazabilidad`

La trazabilidad deberá mantenerse diferenciada del estado efectivo de las credenciales.

Se establece expresamente:

**estado efectivo de las credenciales ≠ Resultado de trazabilidad**

### Representación de la trazabilidad en el Sequence Diagram

La obligación funcional de conservar trazabilidad no implica que cada acontecimiento trazable deba representarse mediante un mensaje explícito hacia:

`Trazabilidad`

dentro de `DS-003`.

La representación explícita se concentrará especialmente en los recorridos en los que el Resultado de la trazabilidad interviene en una decisión funcional posterior, como ocurre en F5, F6 y F6.1.

Otros acontecimientos relevantes podrán requerir igualmente trazabilidad conforme a `CU-003` y a las reglas transversales vigentes, aunque dicha interacción no se represente individualmente en el Sequence Diagram.

Esto podrá aplicarse, cuando corresponda, a acontecimientos como:

* recuperación no disponible;
* recuperación pendiente;
* legitimidad insuficiente;
* propuesta definitivamente no válida;
* cancelación voluntaria;
* y otros intentos no satisfactorios relevantes.

La omisión gráfica de un mensaje específico de trazabilidad no deberá interpretarse como ausencia de obligación de trazabilidad.

---

### 14.2. Recuperación completada de forma fiable

Dentro de:

`F5 → [modificación completada de forma fiable]`

se representará:

`conservar trazabilidad de la recuperación`

desde:

`Recuperación de credenciales`

hacia:

`Trazabilidad`

Después se utilizará:

`comunicar Resultado de trazabilidad`

desde:

`Trazabilidad`

hacia:

`Recuperación de credenciales`

Este Resultado permitirá evaluar F6.

---

### 14.3. Recuperación no completada de forma fiable

Dentro de:

`F5 → [modificación no completada de forma fiable]`

se representará:

`conservar trazabilidad de recuperación no completada`

seguido de:

`comunicar Resultado de trazabilidad`

y:

`informar recuperación no completada`

La trazabilidad de un procedimiento no satisfactorio no deberá confundirse con una recuperación satisfactoria.

---

### 14.4. F6 — Resultado de trazabilidad

F6 se utilizará únicamente dentro de:

`F5 → [modificación completada de forma fiable]`

y después de recibir:

`comunicar Resultado de trazabilidad`

Se utilizará:

`alt`

con:

* `[trazabilidad conservada]`;
* `[trazabilidad obligatoria no conservada]`.

En:

`[trazabilidad conservada]`

podrá comunicarse:

`informar Resultado de recuperación`

conforme al estado efectivo determinado.

---

### 14.5. Trazabilidad obligatoria no conservada

La ausencia de trazabilidad obligatoria no deberá interpretarse automáticamente como prueba de que la modificación efectiva no se produjo.

Dentro de:

`[trazabilidad obligatoria no conservada]`

deberá evaluarse F6.1.

F6.1 utilizará:

`alt`

con:

* `[la finalización normal todavía depende de la trazabilidad]`;
* `[modificación ya efectiva de forma fiable]`.

---

### 14.6. Actuación todavía dependiente de la trazabilidad

Cuando la actuación todavía dependa funcionalmente de que la trazabilidad obligatoria pueda conservarse, se utilizará:

`informar recuperación no completada`

No se representará el mecanismo técnico mediante el que una implementación futura pudiera impedir, revertir o recuperar la actuación.

---

### 14.7. Modificación ya efectiva de forma fiable

Cuando la modificación ya pueda determinarse como efectiva de forma fiable antes de detectarse el fallo posterior de trazabilidad, el estado real de las credenciales no deberá falsearse.

Se utilizará:

`informar Resultado de recuperación`

conforme al estado efectivo determinado.

La incidencia de trazabilidad podrá requerir intervención posterior mediante F8.

No deberá comunicarse que las credenciales permanecen anteriores únicamente porque la trazabilidad haya fallado.

---

### 14.8. Límites

`Trazabilidad` no deberá interpretarse automáticamente como:

* clase `Auditoria`;
* tabla;
* repositorio;
* log;
* fichero;
* evento;
* cola;
* servicio;
* ni mecanismo concreto de persistencia.

La decisión sobre cómo conservar técnicamente la trazabilidad pertenece a fuentes posteriores.

---

## 15. Comunicación de incidencias

### 15.1. Principio general

Determinadas situaciones producidas durante la recuperación podrán requerir intervención posterior.

Cuando resulte necesario representar dicha necesidad se utilizará la responsabilidad conceptual:

`Comunicación`

La comunicación de una incidencia deberá mantenerse diferenciada de:

* el estado efectivo de las credenciales;
* el Resultado de recuperación;
* el Resultado de trazabilidad;
* y la resolución posterior de la propia incidencia.

Se establece expresamente:

**comunicación de incidencia ≠ modificación del estado efectivo**

y:

**comunicación de incidencia ≠ resolución de la incidencia**

---

### 15.2. F8 — Comunicación de incidencia

Se utilizará:

`F8 — opt`

con la guarda:

`[incidencia requiere intervención]`

Dentro se representará:

`originar comunicación de incidencia`

desde:

`Recuperación de credenciales`

hacia:

`Comunicación`

F8 podrá utilizarse como tratamiento común posterior cuando diferentes recorridos excepcionales converjan conceptualmente en la necesidad de intervención.

No será necesario duplicar F8 dentro de cada rama si una representación común mantiene correctamente el significado y mejora la legibilidad.

---

### 15.3. Situaciones potencialmente relacionadas

Sin convertirlas automáticamente en incidencias, podrán conducir a F8 cuando las reglas aplicables determinen que requieren intervención situaciones como:

* un estado efectivo no determinable;
* un fallo de trazabilidad obligatoria;
* una situación excepcional producida durante la recuperación;
* u otro Resultado que no pueda resolverse únicamente mediante el recorrido ordinario.

La existencia de una de estas situaciones no implica por sí sola que deba originarse siempre una comunicación.

La condición continuará siendo:

`[incidencia requiere intervención]`

---

### 15.4. Estado efectivo no determinable

Cuando F5 produzca:

`[estado efectivo no determinable]`

no deberá comunicarse recuperación satisfactoria.

Si dicha situación requiere intervención, podrá aplicarse posteriormente F8.

La comunicación no deberá afirmar cuál es el estado concreto de las credenciales cuando dicho estado no puede determinarse de forma suficientemente fiable.

---

### 15.5. Fallo de trazabilidad

Cuando:

`[trazabilidad obligatoria no conservada]`

origine una incidencia que requiera intervención, podrá aplicarse F8 independientemente del efecto funcional determinado mediante F6.1.

Por tanto, podrán coexistir conceptualmente:

* un estado efectivo de credenciales determinado;
* un Resultado de trazabilidad no satisfactorio;
* y una incidencia que requiera intervención.

La comunicación de dicha incidencia no deberá modificar retrospectivamente el estado efectivo ya determinado.

---

### 15.6. Canal y destinatario

`DS-003` no determinará:

* correo electrónico;
* SMS;
* notificación push;
* llamada;
* mensajería;
* cola;
* evento técnico;
* servicio externo;
* ni otro canal concreto.

Tampoco determinará necesariamente el destinatario final.

En particular, no deberán añadirse automáticamente como lifelines:

* `Administrador del Sistema`;
* `Gestor`;
* operador;
* soporte;
* ni otro actor

únicamente porque una incidencia pueda requerir intervención humana.

---

### 15.7. Límites

La lifeline:

`Comunicación`

no representa:

* resolución automática;
* corrección de credenciales;
* modificación de Roles o Permisos;
* autenticación;
* autorización;
* ni trazabilidad.

Su responsabilidad en `DS-003` se limita a representar conceptualmente el origen de una comunicación asociada a una incidencia cuando dicha comunicación resulte necesaria.

---

## 16. Fragmentos de interacción

### 16.1. Criterio general

Los fragmentos deberán utilizarse para representar decisiones o comportamientos relevantes sin trasladar literalmente todos los Decision Nodes y Merge Nodes de `DA-002`.

La elección se realizará conforme al significado de la interacción.

---

### 16.2. Fragmentos `alt`

Los fragmentos `alt` deberán representar decisiones funcionales mutuamente excluyentes.

Se establecen los siguientes fragmentos principales.

#### F1 — Disponibilidad de recuperación

`alt`

* `[recuperación aplicable]`;
* `[recuperación no aplicable]`.

F1 constituirá la decisión exterior principal posterior a:

`determinar condiciones de recuperación`

La rama:

`[recuperación aplicable]`

contendrá las decisiones y actuaciones necesarias para continuar el procedimiento.

La rama:

`[recuperación no aplicable]`

finalizará el recorrido ordinario mediante:

`informar recuperación no disponible`

sin iniciar acreditación de legitimidad ni modificación de credenciales.

---

#### F2 — Disponibilidad de condiciones

F2 se anidará exclusivamente dentro de:

`F1 → [recuperación aplicable]`

y utilizará:

`alt`

con:

* `[condiciones disponibles]`;
* `[condiciones temporalmente no disponibles]`.

La rama:

`[condiciones disponibles]`

contendrá el procedimiento de acreditación de legitimidad.

La rama:

`[condiciones temporalmente no disponibles]`

no reducirá las condiciones necesarias de seguridad y deberá determinar si la recuperación puede conservarse de forma segura como pendiente.

---

#### F2.1 — Posibilidad de mantener recuperación pendiente

Dentro de:

`F2 → [condiciones temporalmente no disponibles]`

se utilizará un `alt` auxiliar con:

* `[puede quedar pendiente de forma segura]`;
* `[no puede quedar pendiente de forma segura]`.

En:

`[puede quedar pendiente de forma segura]`

se representará:

1. `mantener recuperación pendiente`;
2. `informar recuperación pendiente`.

En:

`[no puede quedar pendiente de forma segura]`

se representará:

`informar recuperación no completada`

La existencia de F2.1 no implica un nuevo identificador independiente dentro de la familia documental de diagramas. Constituye una decisión auxiliar interna de F2.

---

#### F3 — Resultado definitivo de acreditación

F3 se anidará exclusivamente dentro de:

`F2 → [condiciones disponibles]`

y aparecerá después de:

* la primera evaluación de legitimidad;
* y los nuevos intentos permitidos representados mediante F9 cuando hayan resultado necesarios.

Se utilizará:

`alt`

con:

* `[legitimidad suficientemente acreditada]`;
* `[legitimidad insuficiente]`.

La rama:

`[legitimidad suficientemente acreditada]`

contendrá la continuación hacia el establecimiento de nuevas credenciales o evidencias.

La rama:

`[legitimidad insuficiente]`

finalizará este recorrido mediante:

`informar recuperación no autorizada`

No deberá iniciarse la modificación efectiva desde esta segunda rama.

---

#### F4 — Resultado definitivo de validación

F4 se anidará exclusivamente dentro de:

`F3 → [legitimidad suficientemente acreditada]`

y aparecerá después de:

* la primera validación de las nuevas credenciales o evidencias;
* y las correcciones permitidas mediante F10 cuando hayan resultado necesarias.

Se utilizará:

`alt`

con:

* `[propuesta válida]`;
* `[propuesta no válida]`.

La rama:

`[propuesta válida]`

continuará hacia F7.

La rama:

`[propuesta no válida]`

representará que, después de los intentos permitidos, no existe una propuesta que pueda aceptarse.

En esta rama se utilizará, en este orden:

1. `informar propuesta no válida`;
2. `informar recuperación no completada`.

El primer mensaje comunica el Resultado definitivo de la validación de la propuesta.

El segundo comunica que, una vez agotadas las correcciones permitidas, el procedimiento de recuperación no puede completarse satisfactoriamente.

No deberá ejecutarse la modificación efectiva desde:

`[propuesta no válida]`.

---

#### F5 — Resultado de la modificación

F5 se anidará dentro del recorrido de continuación de F7 y únicamente después de:

1. `aplicar modificación de credenciales`;
2. `determinar estado efectivo de credenciales`;
3. `comunicar estado efectivo de la recuperación`.

Se utilizará:

`alt`

con:

* `[modificación completada de forma fiable]`;
* `[modificación no completada de forma fiable]`;
* `[estado efectivo no determinable]`.

##### `[modificación completada de forma fiable]`

La recuperación podrá continuar hacia la trazabilidad asociada al Resultado efectivo.

##### `[modificación no completada de forma fiable]`

Se representará:

1. `conservar trazabilidad de recuperación no completada`;
2. `comunicar Resultado de trazabilidad`;
3. `informar recuperación no completada`.

Esta rama no deberá interpretarse como cancelación voluntaria.

##### `[estado efectivo no determinable]`

No deberá comunicarse recuperación satisfactoria.

Se utilizará:

`informar recuperación no completada`

con documentación que deje claro que el mensaje no afirma que las credenciales permanezcan necesariamente sin modificar, sino que no puede confirmarse de forma suficientemente fiable una finalización satisfactoria.

Cuando la situación requiera intervención podrá aplicarse posteriormente F8.

---

#### F6 — Resultado de trazabilidad

F6 se anidará exclusivamente dentro de:

`F5 → [modificación completada de forma fiable]`

después de:

1. `conservar trazabilidad de la recuperación`;
2. `comunicar Resultado de trazabilidad`.

Se utilizará:

`alt`

con:

* `[trazabilidad conservada]`;
* `[trazabilidad obligatoria no conservada]`.

En:

`[trazabilidad conservada]`

se representará:

`informar Resultado de recuperación`

En:

`[trazabilidad obligatoria no conservada]`

deberá determinarse el efecto funcional del fallo de trazabilidad mediante un `alt` auxiliar.

---

#### F6.1 — Efecto del fallo de trazabilidad

Dentro de:

`F6 → [trazabilidad obligatoria no conservada]`

se utilizará:

`alt`

con:

* `[la finalización normal todavía depende de la trazabilidad]`;
* `[modificación ya efectiva de forma fiable]`.

En:

`[la finalización normal todavía depende de la trazabilidad]`

se utilizará:

`informar recuperación no completada`

En:

`[modificación ya efectiva de forma fiable]`

se utilizará:

`informar Resultado de recuperación`

El segundo recorrido deberá reconocer el estado efectivo de las credenciales aunque exista una incidencia posterior de trazabilidad.

Deberá mantenerse en todo momento:

**estado efectivo de las credenciales ≠ Resultado de trazabilidad**

---

#### F7 — Continuación o cancelación voluntaria

F7 dejará de representarse mediante `opt`.

Se utilizará:

`alt`

con:

* `[Usuario cancela y la cancelación resulta segura]`;
* `[Usuario continúa]`.

F7 se anidará exclusivamente dentro de:

`F4 → [propuesta válida]`

y deberá aparecer antes de cualquier modificación efectiva.

##### `[Usuario cancela y la cancelación resulta segura]`

Se representará:

1. `cancelar recuperación`;
2. `informar recuperación cancelada`.

Esta rama finalizará el recorrido sin ejecutar:

`aplicar modificación de credenciales`

##### `[Usuario continúa]`

Esta rama contendrá:

1. `aplicar modificación de credenciales`;
2. `determinar estado efectivo de credenciales`;
3. `comunicar estado efectivo de la recuperación`;
4. F5;
5. y los tratamientos posteriores que correspondan.

La utilización de `alt` garantiza que cancelación y continuación sean recorridos mutuamente excluyentes.

No deberá utilizarse una nota UML para compensar una posición ambigua de la cancelación respecto de la modificación efectiva.

---

### 16.3. Fragmentos `opt`

Se prevé como fragmento `opt` principal:

#### F8 — Comunicación de incidencia

`opt`

`[incidencia requiere intervención]`

F8 representará la comunicación conceptual de una incidencia cuando resulte necesaria.

Dentro se utilizará:

`originar comunicación de incidencia`

desde:

`Recuperación de credenciales`

hacia:

`Comunicación`

F8 podrá utilizarse como tratamiento común posterior cuando varias ramas excepcionales converjan conceptualmente en la misma necesidad de intervención.

No deberá duplicarse dentro de cada alternativa si una representación común mantiene correctamente el significado y mejora la legibilidad.

La comunicación de una incidencia no deberá modificar ni reinterpretar el estado efectivo de las credenciales.

---

### 16.4. Fragmentos `loop`

Los fragmentos `loop` se utilizarán únicamente para representar repeticiones funcionalmente permitidas.

Su posición deberá establecerse antes de construir las decisiones definitivas F3 y F4.

---

#### F9 — Nueva acreditación

F9 se anidará dentro de:

`F2 → [condiciones disponibles]`

después de la primera:

`comunicar Resultado de acreditación`

y antes de F3.

Se utilizará:

`loop`

con guarda:

`[legitimidad insuficiente y pueda intentarse nuevamente de forma segura]`

Dentro del `loop` se representará, en este orden:

1. `solicitar evidencia de legitimidad`;
2. `aportar evidencia de legitimidad`;
3. `evaluar legitimidad`;
4. `comunicar Resultado de acreditación`.

F9 no representa un número fijo de intentos.

Tampoco implica:

* contador;
* límite técnico;
* temporizador;
* bloqueo;
* ni política de reintentos de implementación.

Al finalizar F9, F3 evaluará el Resultado de acreditación vigente.

Por tanto, F9 no deberá colocarse después de F3.

---

#### F10 — Corrección de nuevas credenciales

F10 se anidará dentro de:

`F3 → [legitimidad suficientemente acreditada]`

después de la primera:

`validar nuevas credenciales o evidencias`

y antes de F4.

Se utilizará:

`loop`

con guarda:

`[propuesta no válida y pueda presentarse una nueva propuesta de forma segura]`

Dentro del `loop` se representará, en este orden:

1. `informar propuesta no válida`;
2. `solicitar nuevas credenciales o evidencias`;
3. `aportar nuevas credenciales o evidencias`;
4. `validar nuevas credenciales o evidencias`.

F10 no establecerá un número fijo de correcciones.

Al finalizar F10, F4 evaluará el Resultado vigente de validación.

Por tanto, F10 no deberá colocarse después de F4.

---

### 16.5. Jerarquía obligatoria de fragmentos

La jerarquía de los fragmentos determina su pertenencia y significado.

La estructura principal será:

```text
F1 — alt recuperación aplicable
│
├── [recuperación no aplicable]
│   └── informar recuperación no disponible
│
└── [recuperación aplicable]
    │
    └── F2 — alt condiciones disponibles
        │
        ├── [condiciones temporalmente no disponibles]
        │   │
        │   └── F2.1 — alt posibilidad de mantener pendiente
        │       │
        │       ├── [puede quedar pendiente de forma segura]
        │       │   ├── mantener recuperación pendiente
        │       │   └── informar recuperación pendiente
        │       │
        │       └── [no puede quedar pendiente de forma segura]
        │           └── informar recuperación no completada
        │
        └── [condiciones disponibles]
            │
            ├── acreditación inicial
            │
            ├── F9 — loop nueva acreditación
            │
            └── F3 — alt Resultado definitivo de acreditación
                │
                ├── [legitimidad insuficiente]
                │   └── informar recuperación no autorizada
                │
                └── [legitimidad suficientemente acreditada]
                    │
                    ├── establecimiento y validación inicial
                    │
                    ├── F10 — loop corrección de propuesta
                    │
                    └── F4 — alt Resultado definitivo de validación
                        │
                        ├── [propuesta no válida]
                        │   ├── informar propuesta no válida
                        │   └── informar recuperación no completada
                        │
                        └── [propuesta válida]
                            │
                            └── F7 — alt continuación o cancelación
                                │
                                ├── [Usuario cancela y la cancelación resulta segura]
                                │   ├── cancelar recuperación
                                │   └── informar recuperación cancelada
                                │
                                └── [Usuario continúa]
                                    │
                                    ├── aplicar modificación
                                    ├── determinar estado efectivo
                                    ├── comunicar estado efectivo
                                    │
                                    └── F5 — alt Resultado de modificación
                                        │
                                        ├── [modificación no completada de forma fiable]
                                        │   └── tratamiento no satisfactorio
                                        │
                                        ├── [estado efectivo no determinable]
                                        │   └── tratamiento no satisfactorio
                                        │
                                        └── [modificación completada de forma fiable]
                                            │
                                            ├── conservar trazabilidad
                                            ├── comunicar Resultado de trazabilidad
                                            │
                                            └── F6 — alt Resultado de trazabilidad
                                                │
                                                ├── [trazabilidad conservada]
                                                │   └── informar Resultado de recuperación
                                                │
                                                └── [trazabilidad obligatoria no conservada]
                                                    │
                                                    └── F6.1 — alt efecto del fallo
                                                        ├── [la finalización normal todavía depende de la trazabilidad]
                                                        │   └── informar recuperación no completada
                                                        │
                                                        └── [modificación ya efectiva de forma fiable]
                                                            └── informar Resultado de recuperación
```

F8 quedará fuera de esta jerarquía principal cuando pueda utilizarse como tratamiento común de incidencias:

```text
F8 — opt [incidencia requiere intervención]
└── originar comunicación de incidencia
```

Su posición deberá permitir entender que únicamente se ejecuta cuando alguno de los Resultados anteriores haya originado una incidencia que requiera intervención.

La pertenencia de un fragmento a otro deberá establecerse correctamente desde el momento de su creación.

No deberá intentarse corregir posteriormente la jerarquía mediante simples desplazamientos gráficos.

---

### 16.6. Fragmento `break`

No se considera inicialmente necesario utilizar:

`break`

La terminación de recorridos alternativos deberá quedar expresada principalmente mediante la propia exclusión entre operandos de los fragmentos `alt`.

Podrá reconsiderarse únicamente si durante la reconstrucción se demuestra que una terminación no puede representarse con suficiente claridad mediante la estructura establecida.

---

### 16.7. Ausencia de `par`

No se prevé inicialmente ningún fragmento:

`par`

Las fuentes vigentes no requieren representar concurrencia entre las responsabilidades de `DS-003`.

No deberá introducirse paralelismo únicamente por una posible implementación futura asíncrona.

---

### 16.8. Pertenencia de fragmentos anidados

Los Combined Fragments deberán crearse **de fuera hacia dentro**.

Para cada fragmento se seguirá obligatoriamente este orden:

1. crear el fragmento padre;
2. crear todos sus operandos;
3. identificar el operando que contendrá el siguiente nivel;
4. crear dentro de ese operando el fragmento hijo;
5. completar el contenido del hijo;
6. continuar descendiendo hasta alcanzar el recorrido más interno;
7. incorporar después los mensajes propios de cada rama.

No deberá crearse primero el recorrido completo para envolver posteriormente grupos de mensajes con fragmentos anidados.

Tampoco deberán crearse F9, F10 o F7 fuera de su fragmento padre con intención de moverlos posteriormente.

La pertenencia estructural deberá quedar decidida desde su creación.

---

### 16.9. Guardas

Las guardas deberán mantenerse en lenguaje conceptual y expresar exactamente la condición que gobierna el operando.

Se utilizarán como referencia:

* `[recuperación aplicable]`;
* `[recuperación no aplicable]`;
* `[condiciones disponibles]`;
* `[condiciones temporalmente no disponibles]`;
* `[puede quedar pendiente de forma segura]`;
* `[no puede quedar pendiente de forma segura]`;
* `[legitimidad insuficiente y pueda intentarse nuevamente de forma segura]`;
* `[legitimidad suficientemente acreditada]`;
* `[legitimidad insuficiente]`;
* `[propuesta no válida y pueda presentarse una nueva propuesta de forma segura]`;
* `[propuesta válida]`;
* `[propuesta no válida]`;
* `[Usuario cancela y la cancelación resulta segura]`;
* `[Usuario continúa]`;
* `[modificación completada de forma fiable]`;
* `[modificación no completada de forma fiable]`;
* `[estado efectivo no determinable]`;
* `[trazabilidad conservada]`;
* `[trazabilidad obligatoria no conservada]`;
* `[la finalización normal todavía depende de la trazabilidad]`;
* `[modificación ya efectiva de forma fiable]`;
* `[incidencia requiere intervención]`.

No deberán utilizarse como guardas:

* códigos técnicos;
* excepciones de framework;
* estados HTTP;
* `commit`;
* `rollback`;
* valores de base de datos;
* ni expresiones de implementación.

---

## 17. Inventario conceptual de mensajes

### 17.1. Finalidad

El presente inventario establece los nombres conceptuales de los mensajes utilizados por `DS-003`.

Su finalidad es:

* mantener nomenclatura uniforme;
* evitar variantes innecesarias;
* facilitar la construcción en Visual Paradigm 17;
* permitir el contraste posterior mediante XMI;
* y mantener correspondencia entre el documento y la representación UML.

La aparición de un mensaje en este inventario no significa que deba existir una única ocurrencia en el Sequence Diagram.

Un mismo mensaje podrá aparecer en diferentes operandos o iteraciones cuando represente la misma intención conceptual.

---

### 17.2. Inicio y determinación de condiciones

#### `solicitar recuperación de credenciales`

**Origen:**

`Usuario`

**Destino:**

`Recuperación de credenciales`

**Finalidad:**

Iniciar el procedimiento de recuperación sin acreditar por sí mismo existencia, titularidad ni legitimidad.

---

#### `determinar condiciones de recuperación`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Recuperación de credenciales`

**Tipo:**

Self-message.

**Finalidad:**

Determinar conceptualmente las condiciones y el mecanismo aplicables antes de permitir continuar.

---

#### `informar recuperación no disponible`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Usuario`

**Finalidad:**

Comunicar que no puede continuarse mediante una recuperación aplicable en las condiciones actuales.

---

### 17.3. Recuperación pendiente

#### `mantener recuperación pendiente`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Recuperación de credenciales`

**Tipo:**

Self-message.

**Finalidad:**

Representar conceptualmente la conservación segura de una recuperación que puede continuar posteriormente.

---

#### `informar recuperación pendiente`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Usuario`

**Finalidad:**

Comunicar que la recuperación permanece pendiente y no ha finalizado satisfactoriamente.

---

### 17.4. Acreditación de legitimidad

#### `solicitar acreditación de legitimidad`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Acreditación de legitimidad`

**Finalidad:**

Solicitar la determinación de si existe legitimidad suficiente para permitir continuar la recuperación.

---

#### `solicitar evidencia de legitimidad`

**Origen:**

`Acreditación de legitimidad`

**Destino:**

`Usuario`

**Finalidad:**

Solicitar la evidencia necesaria conforme al mecanismo aplicable.

---

#### `aportar evidencia de legitimidad`

**Origen:**

`Usuario`

**Destino:**

`Acreditación de legitimidad`

**Finalidad:**

Aportar las evidencias disponibles para la acreditación.

---

#### `evaluar legitimidad`

**Origen:**

`Acreditación de legitimidad`

**Destino:**

`Acreditación de legitimidad`

**Tipo:**

Self-message.

**Finalidad:**

Evaluar conceptualmente las evidencias aportadas.

---

#### `comunicar Resultado de acreditación`

**Origen:**

`Acreditación de legitimidad`

**Destino:**

`Recuperación de credenciales`

**Tipo:**

Retorno conceptual.

**Finalidad:**

Comunicar el Resultado necesario para decidir si procede continuar, repetir la acreditación o finalizar sin autorización.

---

#### `informar recuperación no autorizada`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Usuario`

**Finalidad:**

Comunicar que la recuperación no puede continuar por no haberse acreditado suficientemente la legitimidad.

---

### 17.5. Establecimiento y validación de nuevas credenciales o evidencias

#### `habilitar establecimiento de nuevas credenciales`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Gestión de credenciales`

**Finalidad:**

Autorizar conceptualmente el inicio del establecimiento de nuevas credenciales o evidencias después de acreditar suficientemente la legitimidad.

---

#### `solicitar nuevas credenciales o evidencias`

**Origen:**

`Gestión de credenciales`

**Destino:**

`Usuario`

**Finalidad:**

Solicitar la nueva propuesta necesaria para recuperar la capacidad de autenticación.

---

#### `aportar nuevas credenciales o evidencias`

**Origen:**

`Usuario`

**Destino:**

`Gestión de credenciales`

**Finalidad:**

Proporcionar la nueva propuesta de credenciales o evidencias.

---

#### `validar nuevas credenciales o evidencias`

**Origen:**

`Gestión de credenciales`

**Destino:**

`Gestión de credenciales`

**Tipo:**

Self-message.

**Finalidad:**

Validar conceptualmente la propuesta conforme a las reglas aplicables.

---

#### `informar propuesta no válida`

**Origen:**

`Gestión de credenciales`

**Destino:**

`Usuario`

**Finalidad:**

Comunicar de forma segura que la propuesta no puede aceptarse y, cuando corresponda, permitir su corrección.

---

### 17.6. Cancelación

#### `cancelar recuperación`

**Origen:**

`Usuario`

**Destino:**

`Recuperación de credenciales`

**Finalidad:**

Representar la decisión voluntaria de abandonar el procedimiento mientras todavía resulte seguro hacerlo.

---

#### `informar recuperación cancelada`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Usuario`

**Finalidad:**

Comunicar que la recuperación ha finalizado por cancelación voluntaria sin declarar una recuperación satisfactoria.

---

### 17.7. Modificación y determinación del estado efectivo

#### `aplicar modificación de credenciales`

**Origen:**

`Gestión de credenciales`

**Destino:**

`Gestión de credenciales`

**Tipo:**

Self-message.

**Finalidad:**

Representar conceptualmente la actuación que puede producir la modificación efectiva de las credenciales o evidencias.

---

#### `determinar estado efectivo de credenciales`

**Origen:**

`Gestión de credenciales`

**Destino:**

`Gestión de credenciales`

**Tipo:**

Self-message.

**Finalidad:**

Determinar, cuando resulte posible, el estado efectivo alcanzado después de la actuación.

---

#### `comunicar estado efectivo de la recuperación`

**Origen:**

`Gestión de credenciales`

**Destino:**

`Recuperación de credenciales`

**Tipo:**

Retorno conceptual.

**Finalidad:**

Comunicar el estado efectivo necesario para seleccionar el recorrido correspondiente de F5.

---

### 17.8. Trazabilidad

#### `conservar trazabilidad de la recuperación`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Trazabilidad`

**Finalidad:**

Solicitar la conservación de la trazabilidad correspondiente a una modificación completada de forma fiable.

---

#### `conservar trazabilidad de recuperación no completada`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Trazabilidad`

**Finalidad:**

Solicitar la conservación de la trazabilidad correspondiente a una recuperación cuya modificación puede determinarse de forma fiable como no completada.

---

#### `comunicar Resultado de trazabilidad`

**Origen:**

`Trazabilidad`

**Destino:**

`Recuperación de credenciales`

**Tipo:**

Retorno conceptual.

**Finalidad:**

Comunicar el Resultado de la actuación de trazabilidad sin reinterpretar por ello el estado efectivo de las credenciales.

---

### 17.9. Resultados comunicados al Usuario

#### `informar recuperación no completada`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Usuario`

**Finalidad:**

Comunicar que el procedimiento no puede considerarse completado satisfactoriamente.

Este mensaje podrá utilizarse en diferentes recorridos.

Su significado concreto deberá interpretarse conforme al operando en el que aparezca.

En particular, cuando se utilice dentro de:

`[estado efectivo no determinable]`

no deberá interpretarse como afirmación de que las credenciales permanecen necesariamente sin modificar.

---

#### `informar Resultado de recuperación`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Usuario`

**Finalidad:**

Comunicar el Resultado funcional de la recuperación conforme al estado efectivo determinado y a las condiciones aplicables.

Una recuperación satisfactoria no deberá interpretarse como:

* autenticación satisfactoria;
* creación de sesión;
* creación de contexto autenticado;
* ni autorización funcional.

---

### 17.10. Comunicación de incidencias

#### `originar comunicación de incidencia`

**Origen:**

`Recuperación de credenciales`

**Destino:**

`Comunicación`

**Finalidad:**

Originar conceptualmente una comunicación asociada a una incidencia que requiera intervención posterior.

No determina:

* canal;
* destinatario;
* mecanismo técnico;
* ni resolución de la incidencia.

---

### 17.11. Mensajes que pueden repetirse

Los siguientes mensajes podrán aparecer en más de una posición sin que ello implique conceptos diferentes:

* `solicitar evidencia de legitimidad`;
* `aportar evidencia de legitimidad`;
* `evaluar legitimidad`;
* `comunicar Resultado de acreditación`;
* `solicitar nuevas credenciales o evidencias`;
* `aportar nuevas credenciales o evidencias`;
* `validar nuevas credenciales o evidencias`;
* `informar propuesta no válida`;
* `comunicar Resultado de trazabilidad`;
* `informar recuperación no completada`;
* `informar Resultado de recuperación`.

Las repeticiones deberán conservar exactamente el mismo nombre cuando mantengan la misma intención conceptual.

No deberán crearse variantes como:

* `Informar propuesta no válida`;
* `informar Propuesta no válida`;
* `informar resultado de recuperación`;
* u otras diferencias puramente ortográficas.

---

### 17.12. Mensajes excluidos

No deberán añadirse únicamente para completar visualmente la interacción mensajes técnicos como:

* `buscarUsuario()`;
* `findById()`;
* `validateToken()`;
* `updatePassword()`;
* `save()`;
* `commit()`;
* `rollback()`;
* `sendEmail()`;
* `sendSms()`;
* `insertAudit()`;
* ni equivalentes.

Tampoco deberán utilizarse mensajes conceptualmente incorrectos como:

* `autenticar Usuario`;
* `crear sesión`;
* `autorizar acceso`;
* `asignar Rol`;
* `asignar Permiso`

porque dichas actuaciones no forman parte del Resultado propio de `DS-003`.

---

### 17.13. Regla de nomenclatura

Los mensajes deberán expresarse como acciones conceptuales y mantener la escritura establecida en el documento.

Cuando se utilice la palabra conceptual:

`Resultado`

se conservará dicha forma de manera uniforme en los mensajes definidos así:

* `comunicar Resultado de acreditación`;
* `comunicar Resultado de trazabilidad`;
* `informar Resultado de recuperación`.

No deberán modificarse posteriormente los nombres únicamente por preferencias gráficas dentro de Visual Paradigm.

La materialización UML deberá conservar la denominación definida por la fuente canónica.

---

## 18. Participantes y fronteras de la interacción

### 18.1. Finalidad

Los participantes de `DS-003` deberán representar únicamente:

* al actor que inicia y participa en la recuperación;
* y las responsabilidades conceptuales necesarias para comprender la interacción.

La selección de lifelines no deberá anticipar:

* arquitectura técnica;
* clases de implementación;
* servicios;
* controladores;
* repositorios;
* persistencia;
* protocolos;
* ni mecanismos concretos de recuperación.

La representación deberá mantenerse en nivel:

**conceptual o de análisis**

---

### 18.2. Participantes previstos

`DS-003` utilizará las siguientes seis lifelines:

1. `Usuario`;
2. `Recuperación de credenciales`;
3. `Acreditación de legitimidad`;
4. `Gestión de credenciales`;
5. `Trazabilidad`;
6. `Comunicación`.

La disposición recomendada de izquierda a derecha será:

`Usuario`

→ `Recuperación de credenciales`

→ `Acreditación de legitimidad`

→ `Gestión de credenciales`

→ `Trazabilidad`

→ `Comunicación`

Esta disposición expresa una organización conceptual de responsabilidades y no una arquitectura física o lógica de componentes.

---

### 18.3. `Usuario`

`Usuario` será el único actor externo necesario para representar el recorrido ordinario de `DS-003`.

Deberá reutilizarse el actor UML vigente:

`Usuario`

No deberá crearse:

* `Usuario no autenticado`;
* `Usuario bloqueado`;
* `Usuario recuperación`;
* `Solicitante`;
* ni otro actor especializado

únicamente para este Sequence Diagram.

El hecho de que el actor participe en la recuperación no implica que se encuentre autenticado.

Tampoco demuestra inicialmente que sea titular de la identidad de acceso indicada.

---

### 18.4. `Recuperación de credenciales`

`Recuperación de credenciales` representará la responsabilidad conceptual de coordinación del procedimiento.

Entre sus responsabilidades representadas se encuentran:

* recibir la solicitud;
* determinar las condiciones aplicables;
* coordinar la acreditación;
* habilitar la actuación sobre las credenciales cuando proceda;
* recibir el estado efectivo;
* coordinar la trazabilidad;
* informar el Resultado funcional;
* y originar una comunicación de incidencia cuando corresponda.

No deberá interpretarse como:

* controlador;
* servicio de aplicación;
* caso de uso implementado;
* endpoint;
* clase;
* componente;
* ni API.

---

### 18.5. `Acreditación de legitimidad`

`Acreditación de legitimidad` representará la responsabilidad conceptual encargada de evaluar si las evidencias disponibles permiten acreditar suficientemente la legitimidad necesaria para continuar.

No deberá interpretarse como un mecanismo técnico concreto.

Por tanto, su existencia no implica:

* contraseña;
* correo electrónico;
* teléfono;
* SMS;
* código;
* token;
* enlace;
* certificado;
* biometría;
* dispositivo;
* proveedor externo;
* ni pregunta de seguridad.

La acreditación de legitimidad deberá mantenerse diferenciada de la autenticación ordinaria.

---

### 18.6. `Gestión de credenciales`

`Gestión de credenciales` representará la responsabilidad conceptual relacionada con:

* solicitar nuevas credenciales o evidencias;
* validarlas;
* aplicar su modificación cuando proceda;
* y determinar posteriormente su estado efectivo.

No deberá interpretarse como:

* repositorio de credenciales;
* base de datos;
* tabla;
* gestor de secretos;
* servicio criptográfico;
* proveedor de identidad;
* almacenamiento;
* ni implementación concreta.

La utilización del término:

`credenciales`

no deberá reducirse automáticamente a:

`contraseña`.

---

### 18.7. `Trazabilidad`

`Trazabilidad` representará una responsabilidad conceptual transversal.

Su función será permitir representar la conservación y el Resultado de la trazabilidad exigida para acontecimientos relevantes de la recuperación.

No deberá equipararse automáticamente a:

`Auditoria`

como clase de dominio o elemento técnico.

Tampoco implica:

* tabla;
* log;
* fichero;
* repositorio;
* evento;
* cola;
* ni mecanismo concreto de persistencia.

Deberá mantenerse:

**estado efectivo de las credenciales ≠ Resultado de trazabilidad**

---

### 18.8. `Comunicación`

`Comunicación` representará la responsabilidad conceptual transversal necesaria para originar comunicaciones asociadas a incidencias que requieran intervención.

Su participación será excepcional mediante F8.

No deberá interpretarse como:

* correo electrónico;
* SMS;
* notificación push;
* servicio de mensajería;
* cola;
* webhook;
* ni canal concreto.

La comunicación de una incidencia no implica que la incidencia quede resuelta.

---

### 18.9. Ausencia de lifeline `Sistema`

No se utilizará una lifeline genérica:

`Sistema`

junto a las responsabilidades conceptuales anteriores.

Una representación del tipo:

`Usuario → Sistema → responsabilidades internas`

mezclaría dos niveles de abstracción dentro del mismo Sequence Diagram.

En `DS-003`, el Sistema se expresa mediante las responsabilidades conceptuales necesarias para comprender la interacción.

---

### 18.10. Identidad de acceso

La identidad de acceso constituye un concepto funcional esencial para la recuperación, pero no necesita representarse como lifeline independiente.

El procedimiento actúa respecto de una identidad de acceso determinada conceptualmente, pero dicha identidad no constituye por ello un participante activo de la interacción.

No deberá crearse una lifeline:

`Identidad de acceso`

únicamente para transportar datos entre participantes.

---

### 18.11. `Persona`

No deberá introducirse:

`Persona`

como lifeline de `DS-003`.

La recuperación se refiere a una identidad de acceso y no deberá establecerse artificialmente una dependencia universal respecto de `Persona` cuando las fuentes responsables no la exijan para todos los casos.

Esto no modifica el modelo de dominio vigente.

Únicamente establece que `Persona` no constituye un participante necesario de esta interacción.

---

### 18.12. Roles y Permisos

No deberán incorporarse como lifelines:

* `Rol`;
* `Roles`;
* `Permiso`;
* `Permisos`;
* asociaciones de autorización;
* ni responsabilidades equivalentes.

`DS-003` recupera la capacidad de autenticación.

No concede por sí mismo autorización funcional.

Deberá mantenerse:

**recuperación satisfactoria ≠ autenticación satisfactoria ≠ autorización funcional**

---

### 18.13. `Gestor`

`Gestor` no participará como lifeline en el recorrido ordinario.

Aunque determinadas incidencias puedan requerir intervención posterior, ello no convierte al `Gestor` en participante del procedimiento ordinario de recuperación.

Cuando una incidencia requiera intervención se representará conceptualmente mediante:

`Comunicación`

sin anticipar quién será finalmente su destinatario.

---

### 18.14. `Administrador del Sistema`

`Administrador del Sistema` tampoco deberá aparecer como lifeline de `DS-003`.

El restablecimiento administrativo de credenciales de otro Usuario constituye un comportamiento funcional diferente y deberá representarse mediante su fuente y diagrama correspondientes cuando proceda.

No deberá mezclarse:

* recuperación iniciada por el propio Usuario;
* y restablecimiento administrativo realizado sobre otro Usuario.

---

### 18.15. `Auditoria`

No deberá añadirse automáticamente una lifeline:

`Auditoria`

además de:

`Trazabilidad`

La clase o concepto de dominio `Auditoria`, cuando resulte aplicable conforme a las fuentes responsables, no deberá confundirse con la responsabilidad dinámica conceptual que `DS-003` necesita representar.

La correspondencia futura entre ambas perspectivas deberá decidirse en la fuente responsable y no mediante este Sequence Diagram.

---

### 18.16. Mecanismos externos

No deberán añadirse participantes como:

* proveedor de correo;
* proveedor SMS;
* proveedor de identidad;
* servicio biométrico;
* servidor de tokens;
* dispositivo;
* aplicación móvil;
* navegador;
* servidor;
* API externa;
* ni equivalentes

mientras las fuentes responsables no establezcan que forman parte obligatoria del comportamiento conceptual.

La posibilidad futura de utilizar uno de estos mecanismos no justifica incorporarlo anticipadamente.

---

### 18.17. Persistencia

No deberán representarse como lifelines:

* base de datos;
* tablas;
* repositorios;
* almacenamiento local;
* almacenamiento remoto;
* caché;
* gestor de secretos;
* ni mecanismos de persistencia.

`DS-003` no determina dónde ni cómo se almacenan:

* identidades;
* credenciales;
* evidencias;
* recuperaciones pendientes;
* trazabilidad;
* ni comunicaciones.

---

### 18.18. Frontera con autenticación

El Resultado satisfactorio de `DS-003` restablece conceptualmente la capacidad necesaria para que posteriormente pueda realizarse una autenticación conforme al mecanismo aplicable.

No deberá incluirse dentro de `DS-003`:

* inicio de sesión;
* autenticación posterior;
* creación de sesión;
* creación de contexto autenticado;
* carga de Roles;
* evaluación de Permisos;
* ni acceso a funcionalidades protegidas.

Estos comportamientos pertenecen a otras fuentes y diagramas.

---

### 18.19. Frontera con autorización

La recuperación no concede ni modifica por sí misma:

* Roles;
* Permisos;
* privilegios;
* ámbito funcional;
* ni autorización.

Aunque una identidad recuperada pueda utilizarse posteriormente para autenticarse, la autorización continuará dependiendo de las reglas responsables correspondientes.

---

### 18.20. Frontera con arquitectura e implementación

El Sequence Diagram no deberá decidir:

* componentes;
* módulos;
* capas;
* interfaces técnicas;
* clases;
* controladores;
* servicios;
* repositorios;
* endpoints;
* protocolos;
* formatos;
* transacciones;
* colas;
* eventos;
* almacenamiento;
* frameworks;
* ni despliegue.

Cuando una decisión pertenezca a arquitectura o implementación deberá permanecer en la fuente documental correspondiente.

---

### 18.21. Regla final de participantes

Cada lifeline de `DS-003` deberá poder justificarse mediante una responsabilidad funcional necesaria para comprender la recuperación.

No deberá añadirse un participante únicamente porque:

* probablemente exista en una implementación futura;
* facilite imaginar el código;
* aparezca en una tecnología conocida;
* o pueda intervenir en un escenario técnico concreto.

La pregunta de validación será:

> ¿Es necesaria esta responsabilidad para comprender conceptualmente la interacción de recuperación definida por las fuentes vigentes?

Si la respuesta es negativa, el participante no deberá incorporarse a `DS-003`.

---

## 19. Consideraciones UML para la materialización

La materialización deberá conservar la definición canónica de `DS-003`: nivel conceptual o de análisis, participantes, responsabilidades, mensajes y replies, Combined Fragments, operandos, guardas, orden lógico, notas y `Documentation` canónica.

La definición de fragmentos anidados deberá respetar la jerarquía establecida en §16.

La materialización Visual Paradigm/XMI deberá permanecer trazable y coherente con la fuente canónica.

## 20. Criterios de validación

`DS-003 — Recuperar credenciales` podrá considerarse correctamente representado cuando se compruebe, como mínimo, que:

1. el diagrama corresponde inequívocamente a `DS-003 — Recuperar credenciales`;

2. el nivel se mantiene como **conceptual o de análisis**;

3. `CU-003 — Recuperar credenciales` continúa siendo la fuente funcional principal;

4. `DA-002 — Recuperar credenciales` se utiliza como fuente complementaria sin copiar literalmente su estructura;

5. el actor `Usuario` reutiliza el elemento UML vigente;

6. no se ha creado un actor especializado innecesario para la recuperación;

7. aparecen las responsabilidades conceptuales:

    * `Recuperación de credenciales`;
    * `Acreditación de legitimidad`;
    * `Gestión de credenciales`;
    * `Trazabilidad`;
    * `Comunicación`;

8. dichas responsabilidades no se presentan como clases o servicios técnicos ya decididos;

9. no aparece una lifeline genérica `Sistema` mezclada con la descomposición interna;

10. la solicitud inicial no implica que la identidad exista ni que el actor sea su titular;

11. la identidad de acceso no se convierte artificialmente en una lifeline independiente;

12. no se presupone universalmente un mecanismo técnico concreto de recuperación;

13. F1 constituye la decisión exterior posterior a la determinación de condiciones de recuperación;

14. F1 dispone de:

    * `[recuperación aplicable]`;
    * `[recuperación no aplicable]`;

15. F2 pertenece estructuralmente a:
    `F1 → [recuperación aplicable]`;

16. F2 dispone de:

    * `[condiciones disponibles]`;
    * `[condiciones temporalmente no disponibles]`;

17. la acreditación solamente se inicia dentro de:
    `F2 → [condiciones disponibles]`;

18. la rama de condiciones temporalmente no disponibles no conduce automáticamente a recuperación pendiente;
    
19. F2.1 pertenece estructuralmente a:
    `F2 → [condiciones temporalmente no disponibles]`;

20. dentro de dicha rama se diferencia:

    * `[puede quedar pendiente de forma segura]`;
    * `[no puede quedar pendiente de forma segura]`;

21. una condición no disponible no reduce las condiciones de seguridad;

22. F9 pertenece a:
    `F2 → [condiciones disponibles]`;

23. F9 aparece después de la primera evaluación de legitimidad y antes de F3;

24. la guarda de F9 expresa:
    `[legitimidad insuficiente y pueda intentarse nuevamente de forma segura]`;

25. F9 no introduce un número fijo de intentos;

26. F3 aparece después de F9;

27. F3 representa el Resultado definitivo de acreditación;

28. la rama `[legitimidad insuficiente]` no permite modificar credenciales;

29. F10 pertenece a:
    `F3 → [legitimidad suficientemente acreditada]`;

30. F10 aparece después de la primera validación y antes de F4;

31. la guarda de F10 expresa:
    `[propuesta no válida y pueda presentarse una nueva propuesta de forma segura]`;

32. F10 no fija un número máximo de propuestas;

33. F4 aparece después de F10;

34. F4 representa el Resultado definitivo de validación;

35. `[propuesta no válida]` no permite modificación efectiva;

36. F7 pertenece a:
    `F4 → [propuesta válida]`;

37. F7 utiliza `alt` y no `opt`;

38. F7 dispone de:

    * `[Usuario cancela y la cancelación resulta segura]`;
    * `[Usuario continúa]`;

39. la rama de cancelación no ejecuta posteriormente la modificación efectiva;

40. `aplicar modificación de credenciales` pertenece exclusivamente a:
    `F7 → [Usuario continúa]`;

41. la cancelación voluntaria permanece diferenciada de fallo, interrupción, legitimidad insuficiente y propuesta no válida;

42. F5 aparece únicamente después de determinar el estado efectivo de la modificación;

43. F5 diferencia:

    * modificación completada de forma fiable;
    * modificación no completada de forma fiable;
    * estado efectivo no determinable;

44. un estado no determinable no permite declarar recuperación satisfactoria;

45. F6 pertenece exclusivamente a:
    `F5 → [modificación completada de forma fiable]`;

46. F6 diferencia trazabilidad conservada y trazabilidad obligatoria no conservada;

47. F6.1 pertenece a:
    `F6 → [trazabilidad obligatoria no conservada]`;

48. F6.1 diferencia:

    * `[la finalización normal todavía depende de la trazabilidad]`;
    * `[modificación ya efectiva de forma fiable]`;

49. un fallo de trazabilidad no falsea el estado efectivo de las credenciales;

50. un fallo posterior de trazabilidad no revierte automáticamente una modificación ya efectiva de forma fiable;

51. F8 únicamente origina comunicación cuando:
    `[incidencia requiere intervención]`;

52. la comunicación de incidencia no equivale a resolución de la incidencia;

53. `Gestor` y `Administrador del Sistema` no aparecen como lifelines del flujo ordinario;

54. `Persona`, Roles, Permisos y asociaciones de autorización no aparecen como participantes innecesarios;

55. una recuperación satisfactoria no crea automáticamente un contexto autenticado;

56. el inicio de sesión posterior permanece fuera del diagrama;

57. los mensajes expresan intención conceptual y no operaciones técnicas;

58. los retornos explícitos aportan información necesaria para decisiones posteriores;

59. las guardas están expresadas en lenguaje funcional;

60. no se utilizan guardas técnicas como códigos HTTP, `commit`, `rollback` o equivalentes;

61. no se introduce concurrencia no justificada;

62. las notas UML complementan una estructura ya correcta y no intentan corregir errores de jerarquía;

63. no se incorporan controladores, endpoints, repositorios, tablas, frameworks ni tecnologías no decididas;

64. los Combined Fragments han sido construidos dentro de sus operandos padres correspondientes;

65. la estructura obtenida en XMI coincide con la jerarquía prevista en el apartado 16.5;

66. la materialización mediante Sequence Diagram no contradice la fuente canónica;

67. los nombres y elementos cumplen `NOM-001` y `NOM-002`;

68. la representación respeta `DOM-001`, `DOM-002` y `DOM-003`;

69. la representación mantiene las fronteras documentales establecidas por `ARQ-000`;

70. el diagrama aporta una perspectiva dinámica complementaria a `CU-003` y `DA-002`;

71. y el estado del inventario correspondiente se actualiza cuando `DS-003` alcance el estado documental que proceda.

---

## 21. Estado y alcance documental

Estado: **Consolidado**. La ficha conserva la definición funcional y UML consolidada de su fuente. La selección entregada al tutor es provisional como conjunto.

Los criterios de validación expresan las condiciones del diseño; esta edición documental no acredita pruebas de aplicación ejecutadas. La presencia del diagrama se ha comprobado en `cursos(1).xmi`; no se ha repetido una revisión visual ni una validación exhaustiva de todos sus elementos.

La representación es conceptual. Los mecanismos técnicos de autenticación, persistencia, protección de credenciales, recuperación y comunicación se concretan en sus documentos responsables.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
