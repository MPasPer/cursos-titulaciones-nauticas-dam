# DS-001 — Iniciar sesión

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-001 — Iniciar sesión.jpg>).

**Descripción:** Documenta la realización dinámica conceptual del inicio de sesión, desde la solicitud de acceso del `Usuario` hasta el establecimiento válido y trazable del contexto autenticado o la finalización del intento sin acceso.

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación del diagrama](#2-identificación-del-diagrama)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes y trazabilidad](#4-fuentes-y-trazabilidad)
5. [5. Nivel de representación](#5-nivel-de-representación)
6. [6. Participantes](#6-participantes)
7. [7. Interacción principal](#7-interacción-principal)
8. [8. Alternativas y excepciones](#8-alternativas-y-excepciones)
9. [9. Trazabilidad y comunicación de incidencias](#9-trazabilidad-y-comunicación-de-incidencias)
10. [10. Decisiones de modelado](#10-decisiones-de-modelado)
11. [11. Correspondencia con el modelo](#11-correspondencia-con-el-modelo)
12. [12. Criterios de validación](#12-criterios-de-validación)
13. [13. Estado y alcance documental](#13-estado-y-alcance-documental)

**Versión:** 1.0 · **Estado:** Consolidado · **Edición de entrega:** 2026-11-19

**Entrega provisional para revisión del tutor — no definitiva.**

## 1. Propósito

Documentar mediante un diagrama de secuencia UML la realización dinámica conceptual del comportamiento definido para:

`CU-001 — Iniciar sesión`

El diagrama deberá permitir comprender:

- cómo el `Usuario` solicita el acceso;
- cómo se inicia la responsabilidad de autenticación;
- cómo se comprueban las credenciales y condiciones funcionales de autenticación aplicables;
- cómo se diferencia internamente una autenticación satisfactoria de una no satisfactoria;
- cómo se prepara y establece válidamente el contexto autenticado;
- cómo se conserva la trazabilidad obligatoria del intento de acceso;
- cómo dicha trazabilidad condiciona la finalización satisfactoria del inicio de sesión;
- cómo se comunica al `Usuario` el Resultado correspondiente;
- cómo se trata el fallo de la propia trazabilidad;
- y cómo se tratan conceptualmente las incidencias que impidan completar el inicio de sesión.

El objetivo del documento no es definir todavía la implementación técnica de la autenticación.

No deberá decidir por sí mismo:

- framework;
- protocolo;
- endpoint;
- controlador;
- servicio técnico;
- mecanismo de persistencia;
- formato de credenciales;
- mecanismo criptográfico;
- almacenamiento local;
- proveedor concreto de identidad;
- ni tecnología de comunicación.

Estas decisiones deberán permanecer en las fuentes responsables y reflejarse en diagramas posteriores cuando exista un nivel de diseño o técnico suficientemente consolidado.

---

## 2. Identificación del diagrama

| Campo                                    | Valor                                                                                                                        |
|------------------------------------------|------------------------------------------------------------------------------------------------------------------------------|
| **Identificador**                        | `DS-001`                                                                                                                     |
| **Nombre**                               | Iniciar sesión                                                                                                               |
| **Tipo UML**                             | Diagrama de secuencia                                                                                                        |
| **Nivel**                                | Conceptual o de análisis                                                                                                     |
| **Fuente principal**                     | `CU-001 — Iniciar sesión`                                                                                                    |
| **Comportamiento principal**             | Autenticación de un `Usuario`, establecimiento válido del contexto autenticado y conservación de la trazabilidad obligatoria |
| **Actor principal**                      | `Usuario`                                                                                                                    |
| **Representación en Visual Paradigm 17** | `Creada`                                                                                                                     |
| **Nombre en Visual Paradigm 17**         | `DS-001 — Iniciar sesión`                                                                                                    |

---

## 3. Alcance

### 3.1. Inicio

El comportamiento representado comienza cuando un `Usuario` solicita iniciar sesión mediante las credenciales o mecanismo de identidad aplicable.

El diagrama presupone que se cumplen las precondiciones establecidas por `CU-001`.

Las precondiciones no deberán convertirse automáticamente en mensajes anteriores al inicio de la interacción.

### 3.2. Finalización satisfactoria

El recorrido satisfactorio finaliza únicamente cuando:

- la identidad del `Usuario` ha sido autenticada conforme a las reglas vigentes;
- se cumplen las condiciones funcionales de autenticación aplicables;
- puede establecerse válidamente el contexto autenticado;
- se ha conservado la trazabilidad obligatoria correspondiente;
- y el Sistema puede confirmar al `Usuario` que el acceso se ha completado.

La autenticación satisfactoria no deberá interpretarse por sí sola como finalización satisfactoria del inicio de sesión.

Por tanto:

**autenticación satisfactoria + contexto autenticado válido + trazabilidad obligatoria conservada = acceso completado**

La autorización efectiva de las operaciones protegidas que el `Usuario` pretenda realizar posteriormente queda fuera de este recorrido.

El diagrama no deberá desarrollar las operaciones funcionales posteriores que el `Usuario` pueda realizar una vez autenticado.

### 3.3. Finalización no satisfactoria

El comportamiento podrá finalizar sin acceso cuando:

- la autenticación no resulte satisfactoria;
- no se cumplan las condiciones funcionales de autenticación aplicables;
- no pueda determinarse de forma fiable el Resultado de autenticación;
- no pueda establecerse de forma válida el contexto autenticado;
- no pueda conservarse la trazabilidad obligatoria;
- o exista otra incidencia del Sistema que impida completar de forma segura el inicio de sesión.

La finalización no satisfactoria no deberá dejar al `Usuario` en un contexto que pueda interpretarse como autenticado.

Cuando se hubiera preparado o establecido provisionalmente algún contexto antes de detectarse el fallo, dicho contexto no deberá mantenerse como válido.

### 3.4. Fuera de alcance

Quedan fuera del alcance de `DS-001`:

- recuperación de credenciales;
- cambio de credenciales;
- cierre de sesión;
- gestión de Roles;
- gestión de Permisos;
- administración de Usuarios;
- implementación técnica de autenticación;
- mecanismos concretos de persistencia;
- diseño de interfaz;
- navegación posterior al acceso;
- y desarrollo detallado de las operaciones funcionales disponibles después de la autenticación.

La recuperación y el cambio de credenciales deberán mantenerse como comportamientos independientes.

El cierre de sesión se desarrollará igualmente de forma independiente.

### 3.5. Acceso mediante identidad externa

El diseño deberá permanecer abierto a la posibilidad de que en el futuro existan mecanismos externos de identidad.

`DS-001` no deberá incorporar un proveedor externo concreto mientras dicho mecanismo no forme parte del comportamiento vigente que deba representarse.

La posible extensión futura no deberá condicionar innecesariamente el recorrido conceptual actual.

---

## 4. Fuentes y trazabilidad

### 4.1. Fuente principal

La fuente funcional principal es:

`CU-001 — Iniciar sesión`

`DS-001` deberá respetar:

- objetivo;
- actor;
- precondiciones;
- flujo principal;
- alternativas;
- excepciones;
- Resultados;
- reglas relacionadas;
- y postcondiciones

definidos por dicho caso de uso.

El diagrama no deberá modificar silenciosamente el comportamiento consolidado en `CU-001`.

### 4.2. Fuentes directas

Se consideran fuentes directas aquellas que establecen comportamiento o restricciones aplicables al inicio de sesión.

Deberán considerarse directamente:

- `CU-001 — Iniciar sesión`;
- `RF-SEG-003 — Autenticar Usuario`;
- `RN-SEG-006 — Autenticación de Usuario`;
- `RN-SEG-007 — Trazabilidad de acceso y cierre de sesión`;
- `RN-SEG-008 — Tratamiento de fallos que impiden el acceso seguro`;
- `RN-SEG-009 — Mensaje genérico ante fallo de autenticación`;
- y las reglas generales de `Auditoria` expresamente relacionadas por dichas fuentes.

`ARQ-000`, `RM-000` y otras fuentes transversales deberán aplicarse dentro de sus respectivas responsabilidades cuando afecten a la representación.

`PRC-016 — Gestionar asignaciones de seguridad` no constituye una fuente funcional directa de `DS-001`.

Su responsabilidad se refiere a la gestión de asignaciones y autorización de seguridad, no a la autenticación del `Usuario`.

La existencia de una relación contextual entre autenticación y autorización no deberá utilizarse para introducir en `DS-001` comportamiento propio de `PRC-016`.

### 4.3. Marco documental del diagrama

`DS-001` deberá aplicar:

`DS-000 — Marco de diagramas de secuencia`

especialmente en lo relativo a:

- necesidad del diagrama;
- nivel de representación;
- selección de participantes;
- mensajes;
- alternativas;
- errores y excepciones;
- trazabilidad;
- y relación con Visual Paradigm 17.

También deberán respetarse las normas documentales y UML vigentes definidas por las familias responsables.

### 4.4. Trazabilidad de seguridad

El comportamiento deberá respetar la decisión de no revelar al `Usuario` información que facilite determinar la causa interna concreta de un fallo de autenticación cuando ello pueda comprometer la seguridad.

Por tanto, causas internas diferentes podrán converger en una comunicación genérica de acceso no satisfactorio.

Esta convergencia no deberá impedir que internamente se mantenga la trazabilidad necesaria para distinguir las causas cuando corresponda.

### 4.5. Trazabilidad de accesos

El comportamiento deberá contemplar como obligatoria la trazabilidad de:

- accesos satisfactorios;
- intentos de acceso no satisfactorios;
- fallos del Sistema que impidan completar correctamente el acceso cuando resulte relevante;
- y demás situaciones establecidas por las reglas responsables.

La conservación de la trazabilidad obligatoria constituye una condición necesaria para completar el inicio de sesión.

Por tanto, el diagrama deberá permitir distinguir:

- `[trazabilidad registrada]`;
- y `[fallo de trazabilidad]`.

Un Resultado satisfactorio de autenticación no deberá conducir directamente a la confirmación del acceso sin haber representado previamente la conservación satisfactoria de la trazabilidad obligatoria.

La representación conceptual no deberá anticipar:

- tabla de auditoría;
- formato de registro;
- fichero de log;
- servicio técnico;
- repositorio;
- mecanismo alternativo de diagnóstico;
- ni mecanismo concreto de persistencia.

### 4.6. Comunicación de incidencias

Cuando se produzca una incidencia del Sistema que impida completar el inicio de sesión, el `Usuario` deberá recibir una comunicación adecuada sin exposición innecesaria de información técnica.

La comunicación al `Usuario` deberá mantenerse diferenciada de la comunicación administrativa derivada de la incidencia.

Cuando una incidencia requiera intervención técnica o administrativa deberá originarse la necesidad de comunicación correspondiente conforme a los mecanismos transversales vigentes.

Cuando una incidencia se repita o persista hasta impedir el uso normal del Sistema, sus destinatarios mínimos serán:

- `Gestor`;
- y `Administrador del Sistema`.

`DS-001` no deberá decidir todavía:

- canal técnico;
- prioridad;
- número concreto de repeticiones;
- intervalo temporal;
- mecanismo de agrupación;
- ni mecanismo técnico de detección.

`Gestor` y `Administrador del Sistema` no deberán convertirse por esta razón en participantes ordinarios del flujo de autenticación.

---

## 5. Nivel de representación

### 5.1. Nivel seleccionado

`DS-001` se elaborará inicialmente en nivel:

**conceptual o de análisis**

El objetivo será representar responsabilidades e interacciones sin comprometer una implementación técnica concreta.

### 5.2. Consecuencias del nivel seleccionado

El diagrama podrá utilizar participantes conceptuales como:

- `Usuario`;
- `Sistema`;
- responsabilidad de autenticación;
- responsabilidad de trazabilidad;
- contexto autenticado;
- y responsabilidad de comunicación cuando resulte necesaria.

Estas denominaciones no implicarán automáticamente la existencia futura de:

- `AuthService`;
- `LoginController`;
- `SessionManager`;
- `AuditService`;
- `AuditRepository`;
- `NotificationService`;
- ni clases o componentes equivalentes.

### 5.3. Elementos excluidos del nivel conceptual

No deberán representarse en esta versión:

- endpoints;
- peticiones HTTP;
- controladores;
- ORM;
- consultas SQL;
- tablas;
- tokens concretos;
- sesiones de framework;
- llamadas a APIs;
- mecanismos criptográficos;
- almacenamiento local;
- procesos técnicos de sincronización;
- ni clases de implementación.

La aparición posterior de alguno de estos elementos deberá estar justificada por el nivel de diseño o técnico correspondiente.

---

## 6. Participantes

### 6.1. Criterio de selección

Los participantes deberán limitarse a las responsabilidades necesarias para comprender la interacción.

No deberá crearse una línea de vida independiente para cada concepto relacionado con la autenticación.

La selección deberá evitar tanto:

- una representación excesivamente genérica que no permita analizar responsabilidades;
- como una descomposición prematura en elementos técnicos todavía inexistentes.

### 6.2. `Usuario`

`Usuario` será el actor principal del diagrama.

Representa a la persona o actor funcional que solicita autenticarse para acceder al Sistema.

La utilización de `Usuario` permite abstraer los diferentes Roles o capacidades que puedan existir posteriormente.

No deberán aparecer como actores independientes en este diagrama únicamente por disponer de responsabilidades diferentes:

- `Gestor`;
- `Administrador del Sistema`;
- `Alumno`;
- `Instructor`;
- u otros actores especializados.

Cuando cualquiera de ellos inicia sesión, participa en este comportamiento bajo la responsabilidad común de `Usuario`.

### 6.3. `Sistema`

`Sistema` representa la frontera conceptual mediante la que el `Usuario` inicia la interacción y recibe los Resultados visibles del proceso.

Su utilización no deberá interpretarse como una clase o componente implementable.

El `Sistema` actúa como frontera conceptual entre el actor y las responsabilidades internas representadas.

### 6.4. Responsabilidad de autenticación

La responsabilidad de autenticación representa conceptualmente la capacidad encargada de:

- tratar la solicitud de acceso;
- identificar la identidad de acceso cuando proceda;
- comprobar las credenciales o evidencias aplicables;
- evaluar las condiciones funcionales de autenticación vigentes;
- y producir un Resultado de autenticación.

No constituye todavía una clase, servicio, controlador ni componente definitivo.

La responsabilidad de autenticación no deberá resolver la autorización efectiva de las operaciones protegidas que el `Usuario` pueda intentar realizar posteriormente.

### 6.5. Contexto autenticado

El contexto autenticado representa conceptualmente la situación que permitirá reconocer al `Usuario` como autenticado una vez cumplidas todas las condiciones necesarias para completar correctamente el acceso.

Su participación deberá permitir comprender:

- su preparación o establecimiento;
- su ausencia cuando la autenticación no resulte satisfactoria;
- su invalidez cuando no pueda conservarse la trazabilidad obligatoria;
- y su relación con la finalización satisfactoria del inicio de sesión.

No deberá interpretarse automáticamente como:

- sesión HTTP;
- token;
- objeto de sesión;
- registro persistente;
- almacenamiento local;
- ni mecanismo técnico concreto.

La existencia provisional de un contexto durante la interacción no deberá interpretarse como acceso completado mientras no se haya garantizado la trazabilidad obligatoria.

### 6.6. Responsabilidad de trazabilidad

La responsabilidad de trazabilidad representa conceptualmente la capacidad necesaria para conservar constancia de los hechos relevantes asociados al intento de acceso.

Deberá permitir conceptualmente registrar:

- autenticación satisfactoria;
- intento de autenticación no satisfactorio;
- fallo relevante del Sistema;
- y demás hechos exigidos por las reglas vigentes.

La conservación de la trazabilidad obligatoria constituye una condición necesaria para completar correctamente el inicio de sesión.

No deberá interpretarse automáticamente como una clase o servicio denominado `Auditoria`.

La trazabilidad documenta el hecho ocurrido.

No deberá atribuirse a esta responsabilidad la corrección automática de la incidencia salvo que otra fuente establezca expresamente dicho comportamiento.

### 6.7. Responsabilidad de comunicación

La responsabilidad de comunicación podrá intervenir cuando una incidencia requiera originar una comunicación adicional conforme a las reglas vigentes.

Su finalidad conceptual será representar que existe una necesidad de informar a quienes correspondan.

Cuando una incidencia se repita o persista hasta impedir el uso normal del Sistema, deberá poder originarse comunicación, como mínimo, a:

- `Gestor`;
- y `Administrador del Sistema`.

No deberá decidir:

- correo electrónico;
- notificación push;
- SMS;
- mensajería interna;
- cola;
- servicio externo;
- ni cualquier otro canal técnico.

### 6.8. Participantes de la interacción

La interacción utiliza los siguientes participantes:

| Participante | Tipo conceptual | Responsabilidad |
|---|---|---|
| `Usuario` | Actor UML | Solicitar el inicio de sesión y recibir el Resultado visible. |
| `Sistema` | Frontera conceptual | Recibir la solicitud, coordinar la interacción y presentar el Resultado. |
| Autenticación | Responsabilidad conceptual | Determinar si la identidad puede autenticarse conforme a las reglas vigentes. |
| Contexto autenticado | Responsabilidad conceptual | Preparar o establecer la situación autenticada que solo será válida si el acceso puede completarse correctamente. |
| Trazabilidad | Responsabilidad conceptual | Conservar la trazabilidad obligatoria del intento de acceso. |
| Comunicación | Responsabilidad conceptual opcional | Originar la comunicación administrativa cuando una incidencia lo requiera. |

Las seis lifelines están presentes en la interacción exportada en `cursos(1).xmi`.

Si alguna responsabilidad no participa dinámicamente de forma suficientemente significativa, no deberá mantenerse como línea de vida únicamente porque figure en esta tabla.

---

## 7. Interacción principal

### 7.1. Objetivo del recorrido principal

El recorrido principal deberá representar el inicio de sesión cuando la solicitud puede completarse satisfactoriamente.

La interacción deberá mostrar únicamente las colaboraciones conceptuales necesarias para comprender:

- la solicitud de acceso;
- la autenticación;
- el establecimiento o preparación del contexto autenticado;
- la conservación de la trazabilidad obligatoria;
- la validación final del contexto;
- y la comunicación del Resultado al `Usuario`.

El recorrido no deberá incorporar todavía operaciones técnicas derivadas de una futura implementación.

### 7.2. Inicio de la interacción

La interacción comienza cuando el `Usuario` solicita iniciar sesión y proporciona la información necesaria conforme al mecanismo de autenticación vigente.

Conceptualmente:

`Usuario → Sistema: solicitar inicio de sesión`

La información intercambiada podrá denominarse de forma general como credenciales o datos de autenticación cuando sea necesario.

El diagrama no deberá determinar todavía:

- estructura concreta de las credenciales;
- campos de una interfaz;
- formato de transporte;
- cifrado;
- protocolo;
- ni mecanismo de almacenamiento.

### 7.3. Solicitud de autenticación

El `Sistema` deberá trasladar conceptualmente la solicitud a la responsabilidad encargada de determinar si la identidad puede autenticarse.

Conceptualmente:

`Sistema → Autenticación: solicitar autenticación`

Esta interacción expresa una delegación de responsabilidad.

No deberá interpretarse como una llamada obligatoria entre dos clases futuras.

### 7.4. Comprobación de autenticación

La responsabilidad de autenticación deberá determinar si la solicitud satisface las condiciones necesarias para considerar autenticada la identidad.

Esta responsabilidad comprende conceptualmente:

- identificar al `Usuario` cuando proceda;
- comprobar las credenciales o evidencias aplicables;
- comprobar las condiciones funcionales de autenticación vigentes;
- y determinar el Resultado de autenticación.

No deberán descomponerse estas comprobaciones en mensajes técnicos independientes mientras no exista un diseño que justifique dicha descomposición.

### 7.5. Resultado satisfactorio de autenticación

Cuando la autenticación resulte satisfactoria, la responsabilidad de autenticación deberá devolver conceptualmente un Resultado que permita continuar el inicio de sesión.

Conceptualmente:

`Autenticación → Sistema: autenticación satisfactoria`

Este Resultado acredita conceptualmente la identidad de acceso.

No deberá interpretarse todavía como acceso completado.

### 7.6. Preparación del contexto autenticado

Tras una autenticación satisfactoria, el Sistema podrá preparar o establecer conceptualmente el contexto autenticado necesario para continuar la interacción.

Conceptualmente:

`Sistema → Contexto autenticado: preparar contexto autenticado`

El contexto deberá quedar asociado conceptualmente a la identidad autenticada.

Sin embargo, no deberá considerarse todavía válido de forma definitiva hasta haber podido conservar la trazabilidad obligatoria correspondiente al intento de acceso.

El diagrama no deberá representar todavía:

- creación de token;
- creación de sesión HTTP;
- persistencia de sesión;
- almacenamiento en dispositivo;
- cookies;
- claves;
- ni mecanismos equivalentes.

### 7.7. Resultado de preparación del contexto

La responsabilidad `Contexto autenticado` deberá devolver conceptualmente si puede prepararse correctamente la situación autenticada necesaria.

Conceptualmente:

`Contexto autenticado → Sistema: contexto preparado`

Si el contexto no puede prepararse de forma válida deberá seguirse el recorrido excepcional correspondiente.

### 7.8. Registro de la trazabilidad obligatoria

Cuando la autenticación resulte satisfactoria y el contexto pueda prepararse, el Sistema deberá solicitar la conservación de la trazabilidad obligatoria del intento.

Conceptualmente:

`Sistema → Trazabilidad: registrar autenticación satisfactoria`

La trazabilidad deberá reflejar el hecho relevante conforme a las reglas vigentes.

No deberán determinarse todavía:

- estructura del registro;
- tabla;
- fichero;
- repositorio;
- servicio;
- ni mecanismo técnico concreto.

### 7.9. Resultado de trazabilidad

La responsabilidad de trazabilidad deberá devolver conceptualmente si la conservación obligatoria ha podido completarse correctamente.

Conceptualmente:

`Trazabilidad → Sistema: trazabilidad registrada`

Solo cuando este Resultado sea satisfactorio podrá completarse el inicio de sesión.

### 7.10. Validación definitiva del contexto autenticado

Una vez garantizada la trazabilidad obligatoria, el Sistema podrá considerar válido el contexto autenticado.

Conceptualmente:

`Sistema → Contexto autenticado: validar contexto autenticado`

Esta interacción representa conceptualmente el paso desde un contexto preparado a un contexto utilizable como acceso autenticado válido.

No implica que la implementación futura deba realizar necesariamente dos operaciones técnicas independientes.

### 7.11. Confirmación del contexto válido

La responsabilidad de contexto deberá confirmar conceptualmente que el contexto puede utilizarse como acceso autenticado válido.

Conceptualmente:

`Contexto autenticado → Sistema: contexto autenticado válido`

### 7.12. Comunicación del Resultado

Una vez completadas satisfactoriamente:

- autenticación;
- preparación del contexto;
- trazabilidad obligatoria;
- y validación definitiva del contexto,

el Sistema deberá comunicar al `Usuario` el Resultado correspondiente.

Conceptualmente:

`Sistema → Usuario: acceso completado`

Esta comunicación representa que el caso de uso ha alcanzado su Resultado satisfactorio.

No deberá interpretarse como una pantalla, mensaje textual, navegación o respuesta técnica concreta.

### 7.13. Secuencia conceptual principal

El recorrido principal podrá representarse inicialmente mediante la siguiente secuencia conceptual:

1. `Usuario → Sistema`: solicitar inicio de sesión.
2. `Sistema → Autenticación`: solicitar autenticación.
3. `Autenticación`: comprobar identidad, credenciales y condiciones funcionales.
4. `Autenticación → Sistema`: autenticación satisfactoria.
5. `Sistema → Contexto autenticado`: preparar contexto autenticado.
6. `Contexto autenticado → Sistema`: contexto preparado.
7. `Sistema → Trazabilidad`: registrar autenticación satisfactoria.
8. `Trazabilidad → Sistema`: trazabilidad registrada.
9. `Sistema → Contexto autenticado`: validar contexto autenticado.
10. `Contexto autenticado → Sistema`: contexto autenticado válido.
11. `Sistema → Usuario`: acceso completado.

Esta secuencia constituye una guía para construir el diagrama UML.

No sustituye la representación gráfica definitiva en Visual Paradigm 17.

---

## 8. Alternativas y excepciones

### 8.1. Principio general

`DS-001` deberá distinguir al menos entre:

- autenticación satisfactoria;
- autenticación no satisfactoria;
- imposibilidad de preparar o mantener un contexto autenticado válido;
- fallo de trazabilidad obligatoria;
- y fallo del Sistema que impida completar de forma segura el acceso.

Estas situaciones podrán producir todas ausencia de acceso, pero no deberán confundirse cuando su significado funcional sea diferente.

### 8.2. Autenticación no satisfactoria

Cuando la responsabilidad de autenticación determine que la identidad no puede considerarse autenticada deberá devolver conceptualmente un Resultado no satisfactorio.

Conceptualmente:

`Autenticación → Sistema: autenticación no satisfactoria`

Las causas internas podrán incluir:

- identidad no reconocida;
- credencial o evidencia no válida;
- condición funcional de autenticación no satisfecha;
- u otras causas equivalentes definidas por las fuentes vigentes.

### 8.3. Trazabilidad del intento no satisfactorio

El intento no satisfactorio deberá hacerse trazable conforme a las reglas vigentes.

Conceptualmente:

`Sistema → Trazabilidad: registrar intento no satisfactorio`

Cuando la trazabilidad pueda conservarse correctamente:

`Trazabilidad → Sistema: trazabilidad registrada`

El Sistema podrá entonces finalizar el intento sin acceso e informar al `Usuario`.

### 8.4. Comunicación genérica del rechazo

Las causas ordinarias de autenticación no satisfactoria deberán converger en una comunicación genérica al `Usuario`.

Conceptualmente:

`Sistema → Usuario: informar acceso no completado`

La comunicación no deberá permitir deducir innecesariamente:

- existencia de una cuenta concreta;
- nombre de Usuario válido;
- credencial correcta o incorrecta;
- ni otra información sensible.

La denominación exacta del mensaje visible pertenece al diseño de comunicación o interfaz correspondiente.

### 8.5. Fallo al preparar el contexto autenticado

Puede producirse una situación en la que la autenticación sea satisfactoria pero no resulte posible preparar correctamente el contexto necesario.

Conceptualmente:

1. `Autenticación → Sistema`: autenticación satisfactoria.
2. `Sistema → Contexto autenticado`: preparar contexto autenticado.
3. `Contexto autenticado → Sistema`: contexto no preparado.

En este caso:

- el acceso no deberá considerarse completado;
- no deberá existir un contexto autenticado válido;
- deberá conservarse la trazabilidad correspondiente cuando resulte posible;
- y el `Usuario` deberá ser informado de que no ha sido posible completar el acceso.

### 8.6. Fallo de trazabilidad obligatoria

Cuando el Sistema no pueda conservar la trazabilidad obligatoria correspondiente al intento de autenticación:

`Trazabilidad → Sistema: fallo de trazabilidad`

el inicio de sesión no deberá considerarse completado.

Esta situación podrá producirse incluso después de:

- autenticación satisfactoria;
- y preparación correcta del contexto.

El Sistema deberá garantizar conceptualmente que el contexto preparado no quede utilizable como acceso válido.

Conceptualmente podrá representarse:

`Sistema → Contexto autenticado: invalidar contexto preparado`

o una denominación equivalente coherente con el nivel conceptual.

Posteriormente:

`Sistema → Usuario: informar imposibilidad de completar acceso`

El fallo de trazabilidad no deberá comunicarse como un rechazo ordinario de credenciales.

### 8.7. Fallo de trazabilidad durante un intento no satisfactorio

También puede producirse un fallo al intentar registrar la trazabilidad de una autenticación no satisfactoria.

En tal situación:

- el actor continuará sin acceso;
- deberá informarse del Resultado visible conforme a las reglas aplicables;
- la incidencia del mecanismo de trazabilidad deberá tratarse de forma diferenciada;
- y deberá originarse el tratamiento administrativo correspondiente cuando proceda.

El hecho de que el acceso ya fuese no satisfactorio no convierte el fallo de trazabilidad en irrelevante.

### 8.8. Incidencia persistente o repetida

Cuando un fallo del Sistema, incluido un fallo de trazabilidad, se repita o persista hasta impedir el uso normal, deberá originarse la necesidad de comunicación, como mínimo, a:

- `Gestor`;
- y `Administrador del Sistema`.

Conceptualmente podrá representarse mediante una condición:

`[incidencia persistente o repetida]`

y la interacción:

`Sistema → Comunicación: originar comunicación de incidencia`

No será necesario incorporar `Gestor` y `Administrador del Sistema` como líneas de vida ordinarias si el detalle de distribución pertenece al proceso general de comunicaciones.

### 8.9. Fallo general del Sistema

Cuando un fallo impida:

- determinar de forma fiable el Resultado de autenticación;
- preparar o mantener el contexto autenticado;
- conservar la trazabilidad obligatoria;
- o completar de forma segura el acceso,

el comportamiento deberá finalizar sin acceso válido.

Deberá garantizarse conceptualmente:

- ausencia de contexto autenticado válido;
- información adecuada al `Usuario`;
- conservación de la incidencia cuando resulte posible;
- y comunicación administrativa cuando proceda.

### 8.10. Fragmentos combinados previstos

La representación UML podrá utilizar un fragmento `alt` principal para distinguir:

- `[autenticación satisfactoria]`;
- `[autenticación no satisfactoria]`.

Dentro del recorrido satisfactorio podrá utilizarse otro `alt` para:

- `[contexto preparado]`;
- `[contexto no preparado]`.

Posteriormente deberá existir una distinción entre:

- `[trazabilidad registrada]`;
- `[fallo de trazabilidad]`.

Cuando resulte necesario podrá incorporarse adicionalmente una condición:

- `[incidencia persistente o repetida]`

para originar la comunicación administrativa correspondiente.

No deberá utilizarse una única guarda genérica `[error]` para representar situaciones funcionalmente diferentes.

---

## 9. Trazabilidad y comunicación de incidencias

### 9.1. Principio general

La trazabilidad constituye una condición funcional obligatoria del inicio de sesión.

No representa únicamente una actuación posterior de auditoría.

Su conservación satisfactoria forma parte de las condiciones necesarias para considerar completado el acceso.

### 9.2. Hechos trazables

Como mínimo deberán contemplarse conceptualmente:

- autenticación satisfactoria;
- intento de autenticación no satisfactorio;
- fallo relevante que impida completar el acceso;
- fallo del mecanismo de trazabilidad;
- y demás situaciones exigidas por las reglas vigentes.

### 9.3. Trazabilidad y Resultado de acceso

La interacción deberá mantener expresamente:

**autenticación satisfactoria ≠ acceso completado**

cuando todavía no se haya podido conservar la trazabilidad obligatoria.

El acceso únicamente podrá considerarse completado cuando:

- la autenticación sea satisfactoria;
- exista un contexto autenticado utilizable;
- y la trazabilidad obligatoria haya sido conservada.

### 9.4. Fallo de la propia trazabilidad

Cuando falle el mecanismo necesario para conservar la trazabilidad obligatoria:

- el acceso no deberá completarse;
- un contexto preparado no deberá mantenerse como válido;
- el `Usuario` deberá ser informado;
- y deberá originarse una incidencia del Sistema.

Cuando falle precisamente el mecanismo ordinario de `Auditoria`, el diagnóstico no deberá depender exclusivamente de que dicho mecanismo pueda registrar su propio fallo.

El mecanismo alternativo que permita detectar o conservar esta incidencia queda fuera del nivel conceptual de `DS-001`.

### 9.5. Repetición o persistencia

Cuando una incidencia se repita o persista hasta impedir el uso normal del Sistema deberá originarse una comunicación dirigida, como mínimo, a:

- `Gestor`;
- y `Administrador del Sistema`.

`DS-001` no determina:

- umbral;
- intervalo temporal;
- agrupación;
- prioridad;
- canal;
- ni mecanismo de detección.

### 9.6. Comunicación al `Usuario`

El `Usuario` deberá poder distinguir conceptualmente entre:

- acceso completado;
- acceso no completado por autenticación no satisfactoria;
- y acceso no completado por una incidencia del Sistema.

La información visible no deberá revelar detalles técnicos innecesarios ni información sensible.

### 9.7. Comunicación administrativa

La comunicación administrativa tendrá por finalidad permitir:

- conocer la existencia de la incidencia;
- valorar su alcance;
- coordinar su tratamiento;
- y determinar si requiere intervención técnica adicional.

La comunicación al `Usuario` y la comunicación administrativa deberán mantenerse diferenciadas.

---

## 10. Decisiones de modelado

### 10.1. Separación entre `Sistema` y autenticación

Se mantiene `Sistema` como frontera conceptual y `Autenticación` como responsabilidad interna diferenciada.

Esta separación permite representar que:

- el `Usuario` interactúa con el Sistema;
- el Sistema delega la autenticación;
- y la responsabilidad de autenticación no constituye directamente la frontera del actor.

Esta decisión no implica una futura arquitectura concreta.

### 10.2. Autenticación no equivale a autorización

La responsabilidad `Autenticación` determina si la identidad puede considerarse autenticada.

No deberá determinar:

- Roles aplicables;
- Permisos efectivos;
- autorización para una operación concreta;
- ni validez funcional de operaciones posteriores.

Estas responsabilidades quedan fuera de `DS-001`.

### 10.3. Contexto autenticado en dos momentos conceptuales

Se diferencia conceptualmente entre:

- contexto preparado;
- y contexto autenticado válido.

Esta separación se utiliza exclusivamente para representar que la trazabilidad obligatoria debe completarse antes de considerar finalizado el acceso.

No implica que la implementación futura deba disponer de dos objetos, dos sesiones o dos operaciones técnicas diferentes.

### 10.4. Trazabilidad como condición de éxito

La responsabilidad `Trazabilidad` no aparece únicamente como registro posterior al acceso.

Conforme a las reglas vigentes, su Resultado condiciona la finalización del inicio de sesión.

Por tanto, no deberá representarse:

`Sistema → Usuario: acceso completado`

antes de obtener:

`Trazabilidad → Sistema: trazabilidad registrada`

### 10.5. Fallo de trazabilidad como incidencia propia

El fallo de trazabilidad deberá mantenerse diferenciado de:

- identidad no reconocida;
- credencial no válida;
- condición funcional de autenticación no satisfecha.

Su efecto es impedir completar el acceso, pero su significado es una incidencia del Sistema.

### 10.6. Comunicación como participante opcional

`Comunicación` deberá aparecer únicamente cuando exista una incidencia que requiera originar comunicación administrativa.

No deberá participar en el recorrido ordinario de autenticación únicamente porque el Sistema disponga de capacidades generales de comunicación.

### 10.7. `Gestor` y `Administrador del Sistema`

`Gestor` y `Administrador del Sistema` no deberán convertirse en participantes ordinarios de `DS-001`.

Su relación con el diagrama aparece únicamente como destinatarios mínimos de una incidencia persistente o repetida que impida el uso normal del Sistema.

Cuando el detalle de distribución pertenezca al comportamiento general de comunicaciones, podrá representarse mediante una nota o referencia documental en lugar de añadir ambas líneas de vida.

### 10.8. Ausencia de Roles y Permisos

`DS-001` no deberá representar:

- carga de Roles;
- selección de Rol;
- evaluación de Permisos;
- ni determinación de autorización efectiva.

Estas responsabilidades pertenecen al contexto posterior de seguridad.

### 10.9. Ausencia de mecanismos offline específicos

El diseño deberá permanecer abierto a escenarios offline.

Sin embargo, `DS-001` no deberá inventar todavía:

- autenticación offline concreta;
- caché de credenciales;
- tokens persistentes;
- sincronización posterior;
- almacenamiento local de secretos;
- ni mecanismos equivalentes.

Si posteriormente se define un comportamiento de autenticación offline suficientemente diferente, deberá evaluarse si requiere otro `DS`.

### 10.10. Ausencia de recuperación técnica

Ante un fallo, `DS-001` representa únicamente las consecuencias conceptuales necesarias:

- no conceder acceso inválido;
- invalidar el contexto cuando corresponda;
- informar al `Usuario`;
- conservar la incidencia cuando sea posible;
- y originar comunicación administrativa cuando proceda.

No deberá atribuirse a:

- Trazabilidad;
- Comunicación;
- Auditoria;
- ni cualquier otro participante conceptual

la capacidad de reparar automáticamente la causa técnica del fallo.

---

## 11. Correspondencia con el modelo

### 11.1. Actor `Usuario`

El participante `Usuario` deberá reutilizar el actor UML correspondiente cuando esté disponible en el modelo activo.

No deberá crearse un actor independiente denominado:

- Usuario de login;
- Usuario autenticado;
- Usuario externo;
- ni equivalente

únicamente para este diagrama.

### 11.2. Responsabilidades conceptuales

Los participantes:

- `Autenticación`;
- `Contexto autenticado`;
- `Trazabilidad`;
- `Comunicación`

se incorporan inicialmente como responsabilidades conceptuales.

Su presencia en `DS-001` no constituye decisión de incorporarlos al modelo conceptual del dominio como clases.

Tampoco determina que exista una correspondencia uno a uno entre estas responsabilidades y futuros componentes técnicos.

### 11.3. `Sistema`

`Sistema` representa una frontera conceptual dentro de este diagrama.

No deberá incorporarse al modelo de clases como consecuencia de su aparición en `DS-001`.

Su utilización permite diferenciar:

- interacción externa del `Usuario`;
- y responsabilidades internas conceptuales.

### 11.4. Evolución posterior

Cuando el modelo de diseño determine los elementos responsables de estas capacidades deberá evaluarse si:

- `DS-001` continúa siendo válido como diagrama conceptual;
- necesita una actualización;
- o resulta adecuado crear otro `DS` de nivel de diseño.

No deberá eliminarse automáticamente el diagrama conceptual únicamente porque posteriormente exista una representación técnica más detallada.

### 11.5. `Gestor` y `Administrador del Sistema`

`Gestor` y `Administrador del Sistema` representan responsabilidades funcionales diferenciadas.

Su condición de destinatarios de determinadas incidencias no implica automáticamente que deban incorporarse como actores ordinarios de `DS-001`.

Deberán incorporarse como actores a aquellos casos de uso en los que participen directamente para alcanzar un objetivo funcional propio.

### 11.6. `Desarrollador`

`Desarrollador` no deberá aparecer como actor de `DS-001`.

Una incidencia podrá requerir posteriormente intervención técnica, pero dicha actuación no forma parte del objetivo funcional:

`Iniciar sesión`

La relación con mantenimiento técnico deberá documentarse mediante las fuentes específicas que correspondan.

### 11.7. Ausencia de `PRC-016` como fuente directa

`PRC-016 — Gestionar asignaciones de seguridad` no deberá utilizarse para justificar participantes ni interacciones propias de `DS-001`.

Su responsabilidad corresponde a:

- `UsuarioRol`;
- `PermisoRol`;
- autorización;
- y gestión de asignaciones de seguridad.

La autenticación y la autorización posterior deberán mantenerse diferenciadas.

---

## 12. Criterios de validación

`DS-001` podrá considerarse correctamente definido cuando se cumplan, como mínimo, los siguientes criterios:

1. representa `CU-001 — Iniciar sesión` sin modificar su objetivo funcional;
2. utiliza `Usuario` como actor principal;
3. mantiene un nivel conceptual o de análisis;
4. no introduce tecnologías todavía no decididas;
5. diferencia `Sistema` de la responsabilidad conceptual de autenticación;
6. diferencia autenticación de autorización posterior;
7. diferencia autenticación de preparación del contexto autenticado;
8. diferencia contexto preparado de contexto autenticado válido;
9. representa un recorrido satisfactorio;
10. representa un recorrido de autenticación no satisfactoria;
11. representa un recorrido de contexto no preparado;
12. representa un recorrido de fallo de trazabilidad obligatoria;
13. no revela al `Usuario` la causa interna concreta de un rechazo cuando deba utilizarse un mensaje genérico;
14. permite conservar internamente la trazabilidad necesaria del Resultado cuando el mecanismo correspondiente esté disponible;
15. representa la trazabilidad obligatoria del acceso;
16. no permite completar el acceso cuando falla el registro obligatorio de trazabilidad;
17. representa la invalidación o no utilización del contexto preparado cuando falla dicha trazabilidad;
18. informa al `Usuario` cuando un fallo del Sistema impide completar el acceso;
19. diferencia un fallo de trazabilidad de un rechazo ordinario de identidad o credenciales;
20. diferencia el fallo de trazabilidad durante una autenticación satisfactoria del fallo de trazabilidad durante un intento no satisfactorio;
21. contempla la comunicación de una incidencia persistente o repetida;
22. identifica como destinatarios mínimos de dicha incidencia al `Gestor` y al `Administrador del Sistema`;
23. no convierte por ello a dichos destinatarios en actores ordinarios del inicio de sesión;
24. mantiene diferenciada la comunicación al `Usuario` de la comunicación administrativa;
25. no utiliza `Auditoria` como mecanismo automático de reparación;
26. no representa Roles y Permisos como parte necesaria de la autenticación;
27. no introduce comportamiento propio de `PRC-016`;
28. no introduce un proveedor externo de identidad mientras no sea necesario;
29. reutiliza los actores UML existentes cuando corresponda;
30. sus participantes conceptuales no se presentan como clases definitivas;
31. mantiene trazabilidad con `CU-001`, `RF-SEG-003`, `RN-SEG-006`, `RN-SEG-007`, `RN-SEG-008`, `RN-SEG-009` y las fuentes transversales aplicables;
32. su representación en Visual Paradigm utiliza el nombre `DS-001 — Iniciar sesión`;
33. y la materialización UML representa el mismo comportamiento definido por la fuente canónica.

---

## 13. Estado y alcance documental

Estado: **Consolidado**. La ficha conserva la definición funcional y UML consolidada de su fuente. La selección entregada al tutor es provisional como conjunto.

Los criterios de validación expresan las condiciones del diseño; esta edición documental no acredita pruebas de aplicación ejecutadas. La presencia del diagrama se ha comprobado en `cursos(1).xmi`; no se ha repetido una revisión visual ni una validación exhaustiva de todos sus elementos.

La representación es conceptual. Los mecanismos técnicos de autenticación, persistencia, protección de credenciales, recuperación y comunicación se concretan en sus documentos responsables.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
