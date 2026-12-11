# CU-001 — Iniciar sesión

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | -------------------------------------------------------------------------------------------- |
| **Documento** | Iniciar sesión |
| **Identificador** | `CU-001` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-25 |
| **Última revisión** | 2026-09-24 |
| **Descripción** | Describe cómo un Usuario acredita su identidad para obtener acceso autenticado al Sistema. |
| **Documentos relacionados** | `CU-000`, `DOM-001`, `DOM-002`, `DOM-003`, `RF-000`, `PRC-016`, `Plantilla-Caso-de-Uso.md` |
| **Dependencias** | Identidad de acceso mediante `Usuario` y condiciones de seguridad vigentes |
| **Palabras clave** | usuario, autenticación, acceso, credenciales, seguridad, inicio de sesión |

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
20. [Cuestiones abiertas y estado funcional](#20-estado-funcional)

---

## 1. Propósito

Permitir que un `Usuario` acredite su identidad ante el Sistema para establecer un contexto de acceso autenticado.

El caso de uso determina si la identidad presentada puede ser reconocida y autenticada conforme a las condiciones de acceso aplicables.

El inicio de sesión no concede por sí mismo autorización para ejecutar cualquier funcionalidad del sistema.

La autorización para una operación protegida deberá determinarse posteriormente a partir de las asignaciones de seguridad aplicables y mantenerse diferenciada de la validez funcional de dicha operación.

---

## 2. Identificación funcional

| Campo | Valor |
| ----------------------------- | --------------------------------------------------------------------------------------------------------------------------------- |
| **Grupo funcional** | `CU-01-seguridad-acceso` |
| **Actor principal** | `Usuario` |
| **Actores secundarios** | Ninguno identificado actualmente |
| **Prioridad** | Pendiente de priorización |
| **Proceso principal** | No identificado actualmente |
| **Procesos relacionados** | `PRC-016` — Gestionar asignaciones de seguridad |
| **Requisitos relacionados** | `RF-SEG-003` como requisito directo; `RF-SEG-001` como condicionamiento de autorización posterior |
| **Reglas relacionadas** | `RN-SEG-006` como regla directa; `RN-SEG-007`, `RN-SEG-008`, `RN-SEG-009`, `RN-SEG-001` y `RN-AUD-003` como reglas relacionadas |

`RF-SEG-003 — Autenticar Usuario` constituye el requisito funcional directo de `CU-001`.

`RN-SEG-006 — Autenticación de Usuario` constituye su regla de negocio directa.

La autenticación deberá mantenerse diferenciada de la autorización efectiva posterior definida mediante `RF-SEG-001` y las reglas de seguridad relacionadas.

---

## 3. Alcance

### 3.1. Incluye

Este caso de uso comprende:

- la solicitud de acceso por parte del actor;
- la aportación o presentación de las credenciales o evidencias de autenticación requeridas por el mecanismo utilizado;
- la identificación del `Usuario`;
- la comprobación de que la identidad puede utilizarse para el acceso;
- la validación de las credenciales aportadas;
- la resolución del resultado de autenticación;
- el establecimiento del contexto de acceso autenticado cuando el resultado sea satisfactorio;
- y la conservación de la trazabilidad de la actuación cuando corresponda conforme a las reglas vigentes.

### 3.2. No incluye

Este caso de uso no comprende por sí mismo:

- crear un `Usuario`;
- modificar los datos de un `Usuario`;
- asignar Roles a un `Usuario`;
- asignar Permisos a un Rol;
- administrar `UsuarioRol`;
- administrar `PermisoRol`;
- determinar la validez funcional de una operación posterior;
- habilitar funcionalidades mediante `Configuracion`;
- recuperar credenciales;
- cambiar credenciales;
- cerrar una sesión;
- ni definir mecanismos técnicos de autenticación.

Tampoco define:

- sesiones HTTP;
- cookies;
- tokens;
- middleware;
- cifrado;
- algoritmos de contraseña;
- protocolos de autenticación;
- pantallas concretas;
- endpoints;
- controladores;
- ni tecnologías de implementación.

---

## 4. Actores

### 4.1. Actor principal

**`Usuario`**

Representa la identidad de acceso que pretende autenticarse en el Sistema.

En este caso concreto la denominación `Usuario` se utiliza también como actor UML porque existe una correspondencia funcional entre:

- el agente externo que solicita acceso;
- y la identidad de acceso gestionada por el concepto de dominio `Usuario`.

Esta coincidencia de denominación no convierte automáticamente cualquier `Usuario` del dominio en actor de todos los casos de uso.

Tampoco implica que el `Usuario` deba estar asociado necesariamente a una `Persona`.

### 4.2. Actores secundarios

No se identifican actualmente actores secundarios externos.

No deberán considerarse actores:

- `Sistema`;
- `Auditoria`;
- servicios de autenticación internos;
- servicios de auditoría;
- `Tipo`;
- `Rol`;
- `Permiso`;
- `UsuarioRol`;
- `PermisoRol`;
- ni otros elementos internos del sistema.

Si en el futuro se incorpora un proveedor externo real de identidad o autenticación, deberá revisarse si constituye un actor secundario.

---

## 5. Disparador

El caso comienza cuando un `Usuario` solicita acceder al Sistema mediante un mecanismo de autenticación admitido y proporciona o presenta las credenciales o evidencias necesarias para acreditar su identidad.

---

## 6. Precondiciones

Antes de comenzar el caso deberá cumplirse:

1. debe existir un mecanismo de acceso disponible para el actor;
2. el actor debe poder aportar las credenciales requeridas por el mecanismo de autenticación utilizado.

No se establece como precondición que:

- el `Usuario` exista;
- sus credenciales sean correctas;
- se encuentre en situación válida para acceder;
- ni disponga de una autorización determinada.

Estas condiciones forman parte de la evaluación realizada durante el propio caso y pueden provocar un resultado de acceso denegado.

La asociación con `Persona` tampoco constituye una precondición, ya que el dominio permite que exista un `Usuario` sin `Persona` asociada.

---

## 7. Flujo principal

1. El `Usuario` solicita iniciar sesión en el Sistema.
2. El Sistema solicita las credenciales necesarias para acreditar la identidad.
3. El `Usuario` proporciona las credenciales requeridas.
4. El Sistema intenta identificar el `Usuario` correspondiente.
5. El Sistema aplica las condiciones funcionales de autenticación que se encuentren vigentes, cuando existan.
6. El Sistema valida las credenciales aportadas.
7. El Sistema determina que la autenticación es satisfactoria.
8. El Sistema establece provisionalmente las condiciones necesarias para constituir el contexto de acceso autenticado.
9. El Sistema conserva la trazabilidad obligatoria correspondiente al intento de autenticación conforme a `RN-SEG-007`.
10. El Sistema comprueba que dicha trazabilidad ha podido conservarse correctamente.
11. El Sistema considera válido el contexto de acceso autenticado.
12. El Sistema confirma al `Usuario` que el acceso autenticado ha sido establecido.

La finalización correcta de este flujo requiere conjuntamente:

- autenticación satisfactoria;
- contexto autenticado válido;
- y conservación de la trazabilidad obligatoria correspondiente.

Por tanto:

**autenticación satisfactoria ≠ acceso completado**

cuando no pueda garantizarse la trazabilidad obligatoria.

La finalización correcta acredita la identidad del `Usuario` y establece un contexto autenticado válido.

No implica que el `Usuario` quede autorizado automáticamente para ejecutar todas las operaciones protegidas.

La autorización efectiva de una operación posterior deberá resolverse en el contexto correspondiente mediante las asignaciones de seguridad vigentes.

---

## 8. Flujos alternativos

Actualmente no se identifica un recorrido alternativo de éxito suficientemente consolidado.

`CU-001` deberá permanecer independiente del mecanismo concreto utilizado para autenticar la identidad.

Podrán existir distintos mecanismos de autenticación admitidos siempre que permitan satisfacer `RF-SEG-003` y `RN-SEG-006`.

La existencia futura de mecanismos diferentes no implica automáticamente la creación de casos de uso independientes cuando todos persigan el mismo objetivo funcional:

**acreditar la identidad de un `Usuario` y establecer un contexto de acceso autenticado.**

Deberá diferenciarse entre:

- mecanismo de autenticación;
- canal o cliente de acceso;
- persistencia del contexto autenticado;
- y proveedor externo de identidad.

Por tanto, denominaciones históricas como:

- acceso normal;
- recordar sesión;
- SSO;
- API;
- o móvil

no deberán tratarse automáticamente como mecanismos equivalentes ni incorporarse como flujos activos mientras no exista una necesidad funcional vigente que los justifique.

Si posteriormente aparece un mecanismo con comportamiento funcional suficientemente diferenciado, deberá analizarse si:

- constituye un flujo alternativo de `CU-001`;
- requiere un caso de uso especializado;
- incorpora un actor externo;
- o pertenece únicamente a decisiones posteriores de diseño e implementación.

---

## 9. Excepciones

### E1. Identidad no reconocida

Desde el paso 4 del flujo principal, Sistema no identifica un `Usuario` correspondiente a las credenciales aportadas.

Resultado:

- no se establece acceso autenticado;
- se informa al actor de que el acceso no ha podido completarse;
- y se conserva la trazabilidad del intento cuando corresponda.

El Sistema informa al actor de que no ha sido posible completar el acceso mediante un mensaje genérico que no permita determinar la causa concreta del fallo.

### E2. Condición funcional de autenticación no satisfecha

Cuando exista una regla vigente que establezca condiciones funcionales adicionales para permitir la autenticación de un `Usuario` y alguna de ellas no se cumpla:

- no se establece acceso autenticado;
- se informa al actor de que el acceso no puede completarse;
- y se conserva la trazabilidad correspondiente cuando proceda.

`CU-001` no define por sí mismo cuáles son dichas condiciones.

El Sistema informa al actor de que no ha sido posible completar el acceso mediante un mensaje genérico que no permita determinar la causa concreta del fallo.

### E3. Credenciales no válidas

Desde el paso 6, las credenciales aportadas no permiten acreditar la identidad.

Resultado:

- no se establece acceso autenticado;
- se informa al actor de que el acceso no ha podido completarse;
- y se conserva la trazabilidad del intento cuando corresponda.

El Sistema informa al actor de que no ha sido posible completar el acceso mediante un mensaje genérico que no permita determinar la causa concreta del fallo.

### E4. No puede determinarse con seguridad el resultado de autenticación

Cuando Sistema no disponga de información suficiente para determinar de forma fiable si la identidad puede autenticarse, no deberá concederse el acceso por aproximación.

Resultado:

- no se establece contexto autenticado;
- la actuación finaliza sin conceder acceso;
- y deberá conservarse la información necesaria para su tratamiento conforme a las reglas aplicables.

### E5. Fallo de la trazabilidad obligatoria

Cuando el Sistema no pueda conservar la trazabilidad obligatoria correspondiente al intento de autenticación:

- el inicio de sesión no deberá considerarse completado;
- no deberá establecerse ni mantenerse como válido el contexto autenticado derivado de dicho intento;
- el `Usuario` deberá ser informado de que no ha sido posible completar el acceso;
- y la situación deberá tratarse como una incidencia del Sistema.

Esta excepción podrá producirse aunque:

- la identidad haya sido correctamente determinada;
- las credenciales sean válidas;
- y las demás condiciones funcionales de autenticación resulten satisfechas.

La imposibilidad de registrar la trazabilidad no deberá reinterpretarse como un fallo ordinario de identidad o credenciales.

La información mostrada al `Usuario` no deberá revelar innecesariamente:

- el mecanismo interno de trazabilidad;
- la ubicación del fallo;
- información de diagnóstico;
- ni otros detalles técnicos.

Cuando el fallo se repita o persista hasta impedir el uso normal del Sistema, deberá originarse una comunicación dirigida, como mínimo, a:

- `Gestor`;
- y `Administrador del Sistema`.

`CU-001` no determina:

- el número concreto de repeticiones;
- el intervalo temporal;
- el mecanismo técnico utilizado para detectar la persistencia;
- el canal;
- la prioridad;
- ni la forma técnica de distribución de la comunicación.

Cuando falle precisamente el mecanismo ordinario de `Auditoria`, el diagnóstico de la incidencia no deberá depender exclusivamente de que dicho mecanismo pueda registrar su propio fallo.

La arquitectura y el diseño deberán resolver posteriormente el mecanismo suficientemente independiente que permita detectar o conservar dicha incidencia cuando resulte posible.

---

## 10. Postcondiciones

### 10.1. En caso de éxito

Al finalizar correctamente:

- la identidad del `Usuario` ha sido autenticada;
- existe un contexto de acceso autenticado válido para continuar utilizando el Sistema;
- la trazabilidad obligatoria correspondiente al intento de acceso ha sido conservada;
- y no se ha concedido implícitamente autorización universal sobre las funcionalidades protegidas.

El caso no deberá considerarse finalizado satisfactoriamente mientras no se hayan cumplido conjuntamente:

- autenticación satisfactoria;
- establecimiento válido del contexto autenticado;
- y conservación de la trazabilidad obligatoria.

Cualquier operación posterior deberá resolver su autorización y validez funcional en el contexto que le corresponda.

### 10.2. En caso de fallo

Cuando el acceso no pueda completarse:

- no deberá establecerse ni mantenerse como válido un contexto autenticado derivado del intento;
- no deberán concederse capacidades de acceso como consecuencia del intento fallido;
- deberá mantenerse la integridad del estado de seguridad existente;
- el `Usuario` deberá ser informado conforme a la naturaleza del fallo;
- y la actuación deberá hacerse trazable cuando el mecanismo correspondiente se encuentre disponible.

Cuando el propio mecanismo obligatorio de trazabilidad sea la causa del fallo, deberá aplicarse el tratamiento previsto por `RN-SEG-007` y `RN-SEG-008`.

Un intento fallido no deberá modificar automáticamente:

- Roles;
- Permisos;
- `UsuarioRol`;
- `PermisoRol`;
- funciones del dominio;
- ni habilitación funcional mediante `Configuracion`.

---

## 11. Reglas de negocio relacionadas

### 11.1. Regla directa de autenticación

`RN-SEG-006 — Autenticación de Usuario` constituye la regla de negocio directa y nuclear de `CU-001`.

Determina las condiciones generales bajo las que una identidad `Usuario` puede considerarse autenticada y establece expresamente la separación entre autenticación y autorización.

### 11.2. Reglas de seguridad relacionadas

Las siguientes reglas resultan relacionadas con el contexto posterior de seguridad y complementan la regla directa `RN-SEG-006 — Autenticación de Usuario`:

| Regla | Relación con `CU-001` |
| -------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `RN-SEG-001` | Establece que la existencia de un `Usuario` no implica por sí sola autorización para ejecutar cualquier operación protegida. |
| `RN-SEG-002` | Establece que la asignación de Rol a Usuario se realiza mediante `UsuarioRol` y que las capacidades posteriores dependen de Roles y Permisos aplicables. |
| `RN-SEG-003` | Establece que la asignación de Permiso a Rol se representa mediante `PermisoRol`. |
| `RN-SEG-005` | Exige trazabilidad de los cambios de seguridad sobre `UsuarioRol` y `PermisoRol`. |

Estas reglas deberán utilizarse para evitar interpretar que una autenticación satisfactoria concede automáticamente autorización funcional general.

`RN-SEG-005` no se considera actualmente una regla directa del propio acto de autenticación, ya que su responsabilidad principal es la trazabilidad de cambios sobre asignaciones de seguridad.

### 11.3. Reglas de trazabilidad y tratamiento de errores

Resultan directamente relacionadas:

- `RN-SEG-007` — Trazabilidad de acceso y cierre de sesión;
- `RN-SEG-008` — Tratamiento de fallos que impiden el acceso seguro;
- `RN-SEG-009` — Mensaje genérico ante fallo de autenticación;
- `RN-AUD-003` — Auditoría de acciones relevantes.

`RN-SEG-007` establece la trazabilidad obligatoria de los resultados relevantes de autenticación, incluidos los accesos satisfactorios y los intentos no satisfactorios.

Asimismo, establece que la conservación de dicha trazabilidad constituye una condición necesaria para completar el inicio de sesión.

Cuando la trazabilidad obligatoria no pueda conservarse:

- el acceso no deberá considerarse completado;
- y no deberá establecerse ni mantenerse como válido el contexto autenticado correspondiente.

`RN-SEG-008` establece que un fallo del Sistema que impida:

- determinar de forma fiable el Resultado de autenticación;
- mantener las condiciones necesarias para un acceso seguro;
- o conservar la trazabilidad obligatoria

no deberá permitir completar el acceso.

El `Usuario` deberá ser informado y, cuando la incidencia requiera intervención, deberá originarse la comunicación correspondiente.

Cuando una incidencia se repita o persista hasta impedir el uso normal del Sistema, sus destinatarios mínimos serán:

- `Gestor`;
- y `Administrador del Sistema`.

`RN-SEG-009` establece que los fallos de autenticación relacionados con identidad, credenciales o condiciones funcionales de acceso deberán comunicarse al actor mediante un mensaje genérico que no revele innecesariamente información sobre cuentas válidas.

`RN-AUD-003` establece los principios generales de trazabilidad aplicables a las actuaciones relevantes.

### 11.4. Conocimiento histórico descartado o sustituido

La documentación histórica contemplaba reglas relacionadas con:

- Usuario activo como condición explícita de acceso;
- diferenciación de determinados Estados mediante códigos históricos;
- consulta de Roles y Permisos como parte del propio inicio de sesión;
- y otros detalles vinculados al diseño anterior.

Estas formulaciones no deberán trasladarse automáticamente al modelo activo.

La trazabilidad de accesos satisfactorios y fallidos y la utilización de un mensaje genérico ante fallos de autenticación ya no constituyen únicamente conocimiento histórico, puesto que se encuentran actualmente respaldadas por `RN-SEG-007`, `RN-SEG-008` y `RN-SEG-009`.

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisito funcional directo

`RF-SEG-003 — Autenticar Usuario` constituye el requisito funcional directo y nuclear de `CU-001`.

Define la capacidad del Sistema para:

- acreditar la identidad de un `Usuario` mediante un mecanismo de autenticación admitido;
- establecer un contexto autenticado únicamente cuando las condiciones aplicables resulten satisfechas;
- conservar la trazabilidad obligatoria del intento;
- y considerar completado el acceso únicamente cuando dicha trazabilidad haya podido garantizarse.

La autenticación podrá resultar satisfactoria desde el punto de vista de identidad y credenciales sin que ello resulte suficiente para considerar completado el inicio de sesión.

### 12.2. Requisito relacionado de autorización

`RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol` mantiene una relación de condicionamiento posterior con `CU-001`.

La autenticación satisfactoria permite conocer la identidad del Usuario, pero no concede autorización universal.

La autorización de cada operación protegida deberá resolverse posteriormente conforme a `RF-SEG-001`.

### 12.3. Trazabilidad y tratamiento de errores

`RF-SEG-003` establece además que:

- los resultados relevantes de autenticación deberán hacerse trazables;
- la trazabilidad obligatoria constituye una condición de éxito del inicio de sesión;
- un fallo de dicha trazabilidad impedirá completar el acceso;
- no deberá establecerse ni mantenerse como válido el contexto autenticado derivado del intento cuando dicha trazabilidad no pueda garantizarse;
- el `Usuario` deberá ser informado;
- un fallo del Sistema que impida determinar de forma fiable el Resultado tampoco deberá permitir establecer el contexto autenticado;
- las incidencias que requieran intervención deberán originar la comunicación correspondiente;
- una incidencia repetida o persistente que impida el uso normal deberá comunicarse, como mínimo, al `Gestor` y al `Administrador del Sistema`;
- y los fallos ordinarios de autenticación deberán comunicarse al actor mediante un mensaje genérico que no revele innecesariamente información sobre cuentas válidas.

---

## 13. Procesos relacionados

### 13.1. Proceso principal

Actualmente no se identifica un `PRC-NNN` cuyo objetivo principal sea:

`Iniciar sesión`

o:

`Autenticar Usuario`.

Por tanto:

**Proceso principal:** No identificado actualmente.

### 13.2. Relación con `PRC-016`

`PRC-016 — Gestionar asignaciones de seguridad` se considera un proceso relacionado, no el proceso principal de `CU-001`.

`PRC-016` determina y conserva:

- asignaciones `UsuarioRol`;
- asignaciones `PermisoRol`;
- ámbitos;
- vigencias;
- Estados;
- autorización efectiva;
- trazabilidad;
- e histórico funcional de seguridad.

Su responsabilidad no es autenticar al `Usuario`.

Un proceso protegido podrá utilizar posteriormente la autorización derivada de `PRC-016`, pero la autenticación previa y la autorización deberán mantenerse diferenciadas.

### 13.3. Ausencia de proceso específico

La ausencia actual de un proceso específico de autenticación no invalida `CU-001`.

`CU-000` permite que existan casos de uso funcionales sin correspondencia obligatoria uno a uno con un `PRC`.

---

## 14. Auditoría

### 14.1. Actuaciones auditables

Conforme a `RN-SEG-007`, deberán registrarse mediante `Auditoria`:

- autenticación satisfactoria;
- intento de autenticación no satisfactorio;
- y fallo del Sistema que impida completar correctamente la autenticación cuando resulte relevante.

El cierre de sesión deberá registrarse en su caso de uso específico.

### 14.2. Resultado del intento

La Auditoria deberá permitir diferenciar, cuando pueda determinarse:

- autenticación satisfactoria;
- identidad no reconocida;
- credencial o evidencia no válida;
- condición funcional de autenticación no satisfecha;
- fallo del Sistema;
- y otros resultados que posteriormente se definan.

### 14.3. Usuario actor

La identificación de una cuenta `Usuario` a partir de la información aportada no deberá implicar automáticamente que dicha cuenta sea el `Usuario actor`.

Cuando la autenticación resulte satisfactoria podrá identificarse al Usuario autenticado como actor cuando corresponda.

Cuando falle antes de acreditar la identidad, deberá conservarse el origen y la cuenta o identidad afectada cuando resulte posible, sin atribuir falsamente el intento a dicha cuenta.

### 14.4. Fallo de Auditoria o de otro mecanismo necesario

La conservación de la trazabilidad obligatoria constituye una condición necesaria para completar el inicio de sesión.

Cuando falle el mecanismo requerido para registrar dicha trazabilidad:

- no deberá considerarse completado el acceso;
- no deberá establecerse ni mantenerse como válido el contexto autenticado derivado del intento;
- deberá informarse al `Usuario` de que no ha sido posible completar el acceso;
- y deberá tratarse la situación como una incidencia del Sistema.

El fallo de `Auditoria` no deberá presentarse como:

- identidad inexistente;
- credencial incorrecta;
- condición funcional no satisfecha;
- ni otro rechazo ordinario de autenticación.

Cuando la incidencia se repita o persista hasta impedir el uso normal, deberá originarse comunicación, como mínimo, a:

- `Gestor`;
- y `Administrador del Sistema`.

Cuando falle precisamente el mecanismo ordinario de `Auditoria`, el diagnóstico de la incidencia no deberá depender exclusivamente de la capacidad de dicho mecanismo para registrar su propio fallo.

`CU-001` no determina el mecanismo técnico alternativo de diagnóstico ni el mecanismo técnico utilizado para realizar las comunicaciones.

---

## 15. Notificaciones y comunicaciones

### 15.1. Interacción ordinaria

No se identifica una `Notificacion` del dominio necesaria para completar un inicio de sesión ordinario.

La confirmación inmediata del Resultado de autenticación forma parte de la interacción del propio caso de uso.

Del mismo modo, el mensaje mostrado ante un rechazo ordinario de autenticación forma parte de la interacción con el actor y no deberá considerarse automáticamente una `Notificacion`.

### 15.2. Incidencia del Sistema

Cuando un fallo impida completar de forma segura el inicio de sesión, el `Usuario` deberá ser informado de que el acceso no puede completarse.

La comunicación no deberá revelar innecesariamente información técnica interna.

Cuando la incidencia requiera intervención administrativa o técnica deberá originarse la necesidad de comunicación correspondiente mediante el proceso general de comunicaciones.

### 15.3. Incidencia repetida o persistente

Cuando una incidencia se repita o persista hasta impedir el uso normal del Sistema, deberán considerarse destinatarios mínimos:

- `Gestor`;
- y `Administrador del Sistema`.

La finalidad de la comunicación será permitir:

- conocer la existencia de la incidencia;
- valorar su alcance;
- coordinar su tratamiento;
- y determinar si requiere escalado o intervención técnica adicional.

`CU-001` no determina:

- Persona concreta destinataria;
- cuenta concreta;
- dirección de correo;
- teléfono;
- canal;
- plantilla;
- prioridad;
- número concreto de repeticiones;
- ni mecanismo de envío.

Estas responsabilidades corresponden a las fuentes responsables de comunicación, arquitectura y diseño.

### 15.4. Situaciones históricas no activadas automáticamente

La documentación histórica planteaba también situaciones como:

- demasiados intentos fallidos;
- cuenta bloqueada;
- acceso sospechoso;
- cambio de contraseña.

Estas posibilidades no deberán considerarse activas únicamente por aparecer en documentación histórica.

Deberán incorporarse cuando exista una regla, requisito o caso de uso vigente que las justifique.

---

## 16. Conceptos del dominio implicados

### 16.1. `Usuario`

Concepto principal del caso.

`Usuario` representa la identidad utilizada para acceder al sistema.

Puede existir:

- con `Persona` asociada;
- o sin `Persona` asociada.

La autenticación se refiere a la identidad de acceso `Usuario`, no a la existencia de una `Persona`.

### 16.2. `Persona`

Concepto relacionado únicamente cuando el `Usuario` esté vinculado a una identidad personal.

`Persona` no constituye una precondición de `CU-001`.

No deberá utilizarse para inferir:

- autorización;
- Rol;
- Permiso;
- ni capacidad de acceso.

### 16.3. `Rol`

Concepto de seguridad utilizado exclusivamente para autorización.

No representa funciones académicas, profesionales, organizativas o contextuales.

No interviene como actor en `CU-001`.

### 16.4. `UsuarioRol`

Representa la asignación de un Rol a un Usuario.

Puede resultar relevante después de la autenticación para determinar capacidades de seguridad.

No constituye el mecanismo de autenticación.

### 16.5. `Permiso`

Representa una capacidad concreta de acceso o actuación.

No equivale a regla de negocio ni a autenticación.

### 16.6. `PermisoRol`

Representa la asignación de un Permiso a un Rol.

Participa en la resolución de autorización efectiva posterior.

No deberá utilizarse para definir por sí mismo si las credenciales son válidas.

### 16.7. `Estado`

Podrá intervenir cuando el dominio necesite determinar si la situación funcional de un `Usuario` permite o impide el acceso.

La definición concreta de qué Estados permiten autenticación deberá proceder de las reglas responsables y no fijarse por inferencia dentro de `CU-001`.

### 16.8. `Tipo`

Podrá participar cuando alguno de los conceptos implicados necesite clasificación mediante el mecanismo general `Tipo`.

`CU-001` no deberá depender de códigos históricos concretos de ramas de `Tipo` mientras dichos códigos no se encuentren confirmados por la documentación activa responsable.

### 16.9. `Auditoria`

Podrá intervenir como mecanismo transversal de trazabilidad.

No es actor UML y no constituye histórico funcional suficiente por sí sola.

---

## 17. Relaciones con otros casos de uso

### 17.1. Relaciones actualmente confirmadas

No se identifica todavía ninguna relación UML confirmada con otros casos de uso.

### 17.2. Casos relacionados confirmados conceptualmente

Se consideran confirmados como casos de uso independientes, pendientes todavía de asignación de identificador y redacción:

- cerrar sesión;
- recuperar credenciales;
- cambiar credenciales.

También podrán aparecer posteriormente otros casos relacionados, entre ellos:

- gestionar cuentas de Usuario;
- gestionar asignaciones de seguridad.

La existencia de relación funcional con `CU-001` no implica automáticamente una relación UML `<<include>>` o `<<extend>>`.

### 17.3. `<<include>>`

No se identifica actualmente ningún `<<include>>` confirmado.

En particular, `CU-001` no deberá incluir automáticamente un futuro caso de autorización.

La autenticación y la autorización son responsabilidades funcionales diferentes.

### 17.4. `<<extend>>`

No se identifica actualmente ningún `<<extend>>` confirmado.

Las excepciones de credenciales incorrectas, identidad inexistente o Usuario no habilitado deberán permanecer dentro de `CU-001` mientras no exista un comportamiento adicional suficientemente autónomo que justifique una extensión.

---

## 18. Correspondencia UML canónica

### 18.0. Criterio de separación canónico–implementación

Esta sección conserva las decisiones UML propias de este caso de uso: elemento `Use Case`, actores, asociaciones, relaciones, `Documentation` canónica y evaluación de diagramas derivados. La materialización de estos elementos se rige por `NOM-004 — Implementación del modelo UML en Visual Paradigm` y por `CU-001-Implementacion-Visual-Paradigm.md`; este documento conserva únicamente su significado y decisiones UML canónicas.

Las referencias a Visual Paradigm, XMI o imágenes que documenten una revisión ya realizada se consideran evidencia de materialización y no una fuente funcional independiente.

### 18.1. Elemento UML

`CU-001` deberá poder representarse posteriormente como elemento UML:

`Use Case: Iniciar sesión`

### 18.2. Actor

Actor principal:

`Usuario`

**Documentation canónica de `Usuario`:**

`Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación.`

Esta `Documentation` procede del criterio transversal de `CU-000`. En `CU-001`, el papel contextual concreto consiste en solicitar la autenticación de la propia identidad de acceso y se conserva en la Documentation del Use Case y de la asociación.

No deberán utilizarse como actores:

- `Sistema`;
- `Auditoria`;
- `AuthService`;
- `TipoService`;
- `UsuarioRol`;
- `Rol`;
- `Permiso`;
- `PermisoRol`.

### 18.3. Documentation canónica del Use Case

**Name:**

`Iniciar sesión`

**Documentation:**

`Permite que un Usuario acredite su identidad ante el Sistema mediante un mecanismo de autenticación admitido para establecer de forma segura y trazable un contexto de acceso autenticado, sin que la autenticación conceda por sí misma autorización universal para ejecutar operaciones protegidas.`

### 18.4. Use Case Diagram

`CU-001` es candidato natural a aparecer en el Use Case Diagram del grupo:

`CU-01-seguridad-acceso`

La asociación principal prevista es:

`Usuario — Iniciar sesión`

**Documentation canónica de la asociación:**

`El Usuario inicia y participa en el objetivo funcional de acreditar su identidad ante el Sistema para establecer un contexto de acceso autenticado seguro y trazable.`

Actualmente no se identifican relaciones `<<include>>` ni `<<extend>>`.

### 18.5. Activity Diagram

No se considera necesario elaborar un Activity Diagram específico para `CU-001`.

El flujo funcional actualmente consolidado es suficientemente lineal y sus excepciones quedan descritas de forma adecuada mediante la especificación textual del caso de uso.

Esta decisión podrá revisarse únicamente si una evolución funcional futura introduce bifurcaciones o comportamientos cuya comprensión justifique dicho diagrama.

### 18.6. Sequence Diagram

Se encuentra consolidado:

`DS-001 — Iniciar sesión`

como Sequence Diagram conceptual o de análisis asociado a este caso de uso.

Su materialización en Visual Paradigm 17 consta igualmente como creada en la documentación vigente de `DS-001`.

Su objetivo es representar:

- solicitud de autenticación;
- responsabilidades conceptuales implicadas;
- Resultado de autenticación;
- establecimiento del contexto autenticado;
- trazabilidad obligatoria;
- fallos de autenticación;
- fallos de trazabilidad;
- tratamiento de incidencias;
- y comunicación correspondiente.

El antiguo `DS-01` podrá utilizarse exclusivamente como fuente histórica de contraste y no deberá trasladarse directamente al modelo activo.

En particular, no deberán asumirse anticipadamente participantes técnicos como:

- `PantallaLogin`;
- `AuthService`;
- `TipoService`;
- `AuditoriaService`;
- ni otros servicios o componentes procedentes del diseño histórico.

`DS-001` deberá derivarse del modelo funcional y arquitectónico vigente y mantener diferenciadas, como mínimo:

- autenticación;
- autorización;
- contexto autenticado;
- trazabilidad;
- tratamiento de incidencias;
- y posible interacción futura con proveedores externos de identidad.

---

## 19. Criterios de aceptación

`CU-001` podrá considerarse funcionalmente correcto cuando se cumplan, como mínimo, los siguientes criterios:

1. un actor `Usuario` puede solicitar autenticarse;
2. el Sistema puede recibir las credenciales requeridas por el mecanismo vigente;
3. el Sistema puede determinar si existe una identidad `Usuario` correspondiente;
4. el Sistema puede aplicar las condiciones funcionales de autenticación que se encuentren vigentes, cuando existan;
5. el Sistema puede validar las credenciales;
6. cuando la autenticación resulte satisfactoria puede establecerse un contexto autenticado;
7. el acceso únicamente se considera completado cuando puede conservarse la trazabilidad obligatoria correspondiente;
8. cuando la autenticación falle no se establece un contexto autenticado válido;
9. cuando falle la trazabilidad obligatoria tampoco se establece ni mantiene como válido el contexto autenticado derivado del intento;
10. un fallo de trazabilidad se mantiene diferenciado de un rechazo ordinario de identidad o credenciales;
11. el `Usuario` es informado cuando el acceso no puede completarse por un fallo del Sistema;
12. la información mostrada no revela innecesariamente detalles técnicos o información sensible;
13. una incidencia repetida o persistente que impida el uso normal origina comunicación, como mínimo, al `Gestor` y al `Administrador del Sistema`;
14. la existencia de `Persona` no se exige como condición universal;
15. la autenticación satisfactoria no concede automáticamente autorización universal;
16. Roles y Permisos no se utilizan como sustituto del acto de autenticación;
17. los accesos satisfactorios y los intentos no satisfactorios se hacen trazables conforme a `RN-SEG-007`;
18. no se atribuye automáticamente un intento fallido al `Usuario` cuya cuenta se haya identificado cuando la identidad del actor no haya sido autenticada o determinada de forma fiable;
19. el diagnóstico de un fallo del propio mecanismo de `Auditoria` no depende conceptualmente de que ese mismo mecanismo pueda registrar su propio fallo;
20. no se introducen decisiones técnicas de implementación;
21. y las excepciones respetan las reglas de seguridad y comunicación vigentes.

---

## 20. Estado funcional

`CU-001 — Iniciar sesión` queda confirmado como caso de uso funcional válido y suficientemente diferenciado.

Su objetivo principal es:

**permitir que un `Usuario` acredite su identidad y establezca de forma segura y trazable un contexto de acceso autenticado al Sistema.**

Las decisiones funcionales necesarias para esta versión se consideran suficientemente consolidadas.

Quedan establecidas, entre otras, las siguientes decisiones:

- la autenticación constituye una capacidad funcional propia;
- autenticación y autorización son responsabilidades diferenciadas;
- la identidad de acceso permite determinar funcionalmente qué identidad de `Usuario` pretende autenticarse, sin implicar por sí misma que dicha identidad exista, que el actor sea su titular ni que se haya producido autenticación;
- `Usuario` no requiere universalmente una `Persona` asociada para participar en la autenticación;
- identidad de acceso y `Usuario` deberán mantenerse conceptualmente diferenciados conforme a `DOM-001` y `DOM-003`;
- el mecanismo concreto de autenticación permanece abierto y extensible;
- una autenticación satisfactoria permite establecer un contexto autenticado, pero no concede autorización universal;
- la trazabilidad obligatoria del intento constituye una condición necesaria para completar el inicio de sesión;
- una autenticación satisfactoria sin trazabilidad obligatoria correctamente conservada no constituye un acceso completado;
- los accesos satisfactorios y los intentos no satisfactorios deberán hacerse trazables conforme a las reglas aplicables;
- un fallo del mecanismo obligatorio de trazabilidad impedirá completar el acceso;
- dicho fallo deberá mantenerse diferenciado de un rechazo ordinario de autenticación;
- el `Usuario` deberá ser informado cuando un fallo del Sistema impida completar el acceso;
- los fallos ordinarios de autenticación deberán comunicarse mediante un mensaje genérico que no revele innecesariamente información sobre cuentas válidas;
- una incidencia repetida o persistente que impida el uso normal deberá comunicarse, como mínimo, al `Gestor` y al `Administrador del Sistema`;
- los mecanismos técnicos de detección, recuperación, trazabilidad alternativa y comunicación quedan aplazados a las fuentes responsables;
- `CU-002 — Cerrar sesión` y `CU-003 — Recuperar credenciales` constituyen casos de uso independientes ya definidos;
- `Cambiar credenciales` se mantiene como objetivo funcional diferenciado cuya especificación deberá realizarse mediante su correspondiente caso de uso;
- una recuperación satisfactoria mediante `CU-003` no establece automáticamente un contexto autenticado y podrá ser seguida posteriormente por una ejecución independiente de `CU-001`;
- se mantiene abierta la posibilidad futura de incorporar proveedores externos de identidad;
- no se considera necesario elaborar actualmente un Activity Diagram;
- y `DS-001 — Iniciar sesión` se encuentra consolidado como Sequence Diagram conceptual asociado a este caso de uso y consta como creado en Visual Paradigm 17.

La elaboración de `DS-001` no modifica por sí misma el comportamiento funcional de `CU-001`.

Cualquier nueva decisión funcional detectada durante el diseño deberá incorporarse primero a la fuente responsable antes de reflejarse definitivamente en el diagrama.

---
