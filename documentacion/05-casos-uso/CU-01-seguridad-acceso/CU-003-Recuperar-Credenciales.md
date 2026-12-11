# CU-003 — Recuperar credenciales

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Caso de uso — Recuperar credenciales |
| **Identificador** | `CU-003` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-29 |
| **Última revisión** | 2026-09-25 |
| **Descripción** | Recuperación controlada de la capacidad de autenticación de un `Usuario` que no puede utilizar normalmente las credenciales o evidencias requeridas por el mecanismo de autenticación aplicable. |
| **Documentos relacionados** | `CU-000`, `CU-001`, `RF-000`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `ARQ-000`, `NOM-001`, `NOM-002`, `NOM-004 — Implementación del modelo UML en Visual Paradigm`, `DA-002`, `DS-003` |
| **Dependencias** | `RF-SEG-005`, `RN-SEG-011`, `RN-SEG-006`, `RN-SEG-007`, `RN-SEG-008`, `RN-SEG-009`, `RN-AUD-003` |
| **Palabras clave** | caso de uso, Usuario, recuperación de credenciales, credenciales, identidad de acceso, autenticación, seguridad, trazabilidad, Auditoria |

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

Permitir que un actor que no pueda utilizar normalmente las credenciales o evidencias necesarias para autenticarse recupere de forma controlada la capacidad de autenticación correspondiente a una identidad de acceso, siempre que pueda acreditarse de forma suficiente su legitimidad para realizar dicha recuperación.

`CU-003` representa la recuperación autónoma de credenciales del propio `Usuario`.

La recuperación deberá mantenerse diferenciada de:

- la autenticación;
- el cambio ordinario de credenciales;
- el restablecimiento administrativo de las credenciales de otro `Usuario`;
- el desbloqueo o rehabilitación de un `Usuario`;
- la modificación de su Estado funcional;
- y la autorización para ejecutar operaciones protegidas.

Una recuperación satisfactoria permitirá que el `Usuario` vuelva a disponer de las credenciales o evidencias necesarias para autenticarse mediante el mecanismo aplicable.

No establecerá automáticamente un contexto autenticado.

---

## 2. Identificación funcional

| Campo | Valor |
| ----------------------------- | -------------------------------------------------------------------------------------------- |
| **Grupo funcional** | Seguridad y acceso |
| **Actor principal** | `Usuario` |
| **Actores secundarios** | Ninguno establecido con carácter universal |
| **Prioridad** | Pendiente de priorización |
| **Proceso principal** | No existe actualmente un `PRC` específico consolidado para la recuperación de credenciales |
| **Requisitos relacionados** | `RF-SEG-005`, `RF-SEG-003` |
| **Reglas relacionadas** | `RN-SEG-011`, `RN-SEG-006`, `RN-SEG-007`, `RN-SEG-008`, `RN-SEG-009`, `RN-AUD-003` |

---

## 3. Alcance

### 3.1. Incluido

`CU-003` cubre funcionalmente:

- la solicitud de recuperación de la capacidad de autenticación;
- la identificación conceptual del acceso cuya capacidad de autenticación pretende recuperarse;
- la determinación del mecanismo de recuperación aplicable;
- la obtención de evidencia suficiente de legitimidad;
- la evaluación del Resultado de dicha acreditación;
- el establecimiento, sustitución o habilitación de las credenciales o evidencias necesarias cuando la recuperación resulte autorizada;
- la comunicación de un Resultado funcional adecuado al actor;
- la trazabilidad aplicable;
- y el tratamiento de situaciones que impidan completar de forma segura la recuperación.

El caso deberá mantenerse abierto a diferentes mecanismos de autenticación y recuperación.

### 3.2. Fuera de alcance

Quedan fuera de `CU-003`:

- iniciar sesión;
- establecer automáticamente un contexto autenticado;
- cerrar sesión;
- cambiar voluntariamente unas credenciales válidas por otras;
- restablecer administrativamente las credenciales de otro `Usuario`;
- conocer o revelar credenciales anteriores;
- desbloquear un `Usuario`;
- rehabilitar un `Usuario`;
- habilitar o deshabilitar un `Usuario`;
- modificar el Estado funcional de un `Usuario`;
- asignar o retirar Roles;
- asignar o retirar Permisos;
- modificar `UsuarioRol`;
- modificar `PermisoRol`;
- determinar la autorización efectiva para una operación protegida;
- y resolver decisiones técnicas sobre los mecanismos concretos de recuperación.

El restablecimiento administrativo de credenciales deberá tratarse mediante una responsabilidad funcional diferenciada cuyo actor autorizado será:

`Administrador del Sistema`

El actor `Gestor` no dispondrá de dicha capacidad mientras actúe únicamente bajo su contexto ordinario de autorización.

### 3.3. Independencia del mecanismo

`CU-003` no deberá presuponer que la recuperación se realiza necesariamente mediante:

- contraseña;
- correo electrónico;
- teléfono;
- SMS;
- código temporal;
- enlace;
- pregunta de seguridad;
- dispositivo concreto;
- servicio externo;
- ni otro mecanismo técnico específico.

Las decisiones concretas deberán corresponder a las fuentes responsables de seguridad, arquitectura y diseño.

### 3.4. Funcionamiento offline

El funcionamiento general del proyecto en escenarios offline no implica que todo mecanismo de recuperación pueda completarse necesariamente sin conectividad.

Cuando el mecanismo aplicable requiera condiciones que no se encuentren disponibles, la recuperación:

- no deberá declararse satisfactoria;
- no deberá reducir sus condiciones de seguridad;
- y podrá quedar pendiente o requerir otro procedimiento permitido por las reglas vigentes.

La decisión técnica sobre conservación local, sincronización o continuación posterior queda fuera del alcance de `CU-003`.

---

## 4. Actores

### 4.1. Actor principal

#### `Usuario`

Representa al actor que pretende recuperar la capacidad de autenticación correspondiente a su propia identidad de acceso.

En el inicio de `CU-003`, el actor no tiene por qué encontrarse autenticado.

La utilización del actor UML `Usuario` no implica que el Sistema haya acreditado todavía que quien inicia la recuperación sea realmente el titular de la identidad indicada.

Precisamente, una de las responsabilidades nucleares del caso consiste en obtener evidencia suficiente de dicha legitimidad antes de permitir completar la recuperación.

La asociación del `Usuario` con una `Persona` no constituye una condición universal de este caso de uso.

### 4.2. Actores secundarios

No se establece actualmente ningún actor secundario universal.

Los mecanismos concretos de recuperación podrán requerir en el futuro la participación de agentes externos.

Dichos agentes solo deberán incorporarse como actores cuando:

- una fuente responsable haya definido su participación;
- sean realmente externos al Sistema;
- y exista una interacción funcional relevante con ellos.

No deberán incorporarse como actores secundarios únicamente por constituir mecanismos internos:

- `Auditoria`;
- repositorios;
- servicios;
- componentes;
- bases de datos;
- mecanismos de autenticación;
- mecanismos de comunicación;
- ni otras responsabilidades internas del Sistema.

### 4.3. `Administrador del Sistema`

`Administrador del Sistema` no constituye actor secundario del flujo principal de `CU-003`.

El restablecimiento administrativo de credenciales de otro `Usuario` constituye un objetivo funcional independiente.

Cuando dicho comportamiento sea documentado mediante su correspondiente caso de uso:

`Administrador del Sistema`

será su actor principal.

### 4.4. `Gestor`

`Gestor` no participa como actor autorizado para restablecer administrativamente las credenciales de otro `Usuario`.

Cuando una misma persona disponga también de capacidad como:

`Administrador del Sistema`

deberá actuar bajo dicho contexto de autorización para realizar el restablecimiento administrativo.

Por tanto:

**misma persona física ≠ mismo actor funcional ≠ mismo contexto de autorización**

---

## 5. Disparador

El caso de uso comienza cuando un actor que no puede utilizar normalmente las credenciales o evidencias necesarias para autenticarse solicita recuperar la capacidad de autenticación correspondiente a una identidad de acceso.

La solicitud no deberá interpretarse como prueba de que:

- la identidad indicada exista;
- el actor sea su titular;
- el `Usuario` se encuentre habilitado funcionalmente;
- la recuperación pueda completarse;
- ni el actor se encuentre autenticado.

---

## 6. Precondiciones

### 6.1. Condiciones generales

Para iniciar `CU-003`:

- deberá encontrarse disponible alguna capacidad funcional que permita solicitar una recuperación;
- deberá existir al menos un mecanismo de recuperación aplicable o la posibilidad de determinar si existe;
- y el Sistema deberá poder procesar la solicitud sin exigir previamente un contexto autenticado obtenido mediante las mismas credenciales cuya utilización se pretende recuperar.

No constituye precondición universal:

- conocer la credencial anterior;
- disponer de una contraseña;
- encontrarse autenticado;
- disponer de correo electrónico;
- disponer de teléfono;
- tener una `Persona` asociada;
- disponer de Roles;
- disponer de Permisos;
- ni encontrarse conectado a un servicio remoto cuando el mecanismo aplicable pueda funcionar de forma segura sin dicha conectividad.

### 6.2. Identidad de acceso

La existencia efectiva de la identidad de acceso no deberá expresarse como precondición observable por el actor.

El Sistema deberá tratar la solicitud de forma que no revele innecesariamente:

- si la identidad existe;
- si pertenece a un `Usuario`;
- si se encuentra habilitada;
- ni cuál es su situación funcional.

La determinación interna necesaria para resolver la recuperación forma parte del comportamiento del caso de uso.

### 6.3. Legitimidad

La legitimidad del actor para recuperar la capacidad de autenticación tampoco constituye una precondición ya satisfecha.

Su acreditación forma parte del propio flujo.

La recuperación solo podrá completarse cuando dicha legitimidad pueda determinarse de forma suficientemente fiable.

### 6.4. Autorización

`CU-003` no requiere que el actor disponga previamente de Roles o Permisos para solicitar la recuperación de su propia capacidad de autenticación.

Esto no implica que una recuperación satisfactoria conceda autorización funcional.

La autorización de operaciones protegidas continuará resolviéndose posteriormente conforme al modelo vigente de:

- `UsuarioRol`;
- `Rol`;
- `PermisoRol`;
- y `Permiso`.

### 6.5. Seguridad e integridad

Cuando el Sistema no pueda mantener las condiciones necesarias para resolver de forma fiable y segura la recuperación:

- no deberá declarar un Resultado satisfactorio;
- no deberá establecer un contexto autenticado;
- no deberá degradar las condiciones de seguridad;
- y deberá aplicar el tratamiento de fallo o incidencia correspondiente.

---

## 7. Flujo principal

### 7.1. Recuperación satisfactoria

1. El `Usuario` solicita recuperar la capacidad de autenticación correspondiente a una identidad de acceso.

2. El Sistema recibe la solicitud sin considerar acreditada todavía:
    - la existencia de la identidad indicada;
    - la identidad real del actor;
    - ni su legitimidad para realizar la recuperación.

3. El Sistema determina internamente si existe una identidad de acceso susceptible de participar en un procedimiento de recuperación y qué condiciones resultan aplicables.

4. El Sistema determina un mecanismo de recuperación permitido que pueda utilizarse sin revelar innecesariamente información sobre:
    - la existencia de la identidad;
    - el `Usuario` asociado;
    - su Estado funcional;
    - sus credenciales;
    - ni otras condiciones internas de seguridad.

5. El Sistema solicita al `Usuario` las actuaciones o evidencias necesarias para acreditar suficientemente su legitimidad conforme al mecanismo de recuperación aplicable.

6. El `Usuario` proporciona las actuaciones o evidencias requeridas.

7. El Sistema comprueba las evidencias disponibles y determina que resultan suficientes para autorizar la recuperación.

8. El Sistema permite establecer, sustituir o habilitar las credenciales o evidencias de autenticación que correspondan al mecanismo aplicable.

9. El `Usuario` realiza las actuaciones requeridas para completar la recuperación.

10. El Sistema valida que las nuevas credenciales, evidencias o condiciones de autenticación cumplen las reglas aplicables.

11. El Sistema aplica de forma controlada la modificación necesaria para recuperar la capacidad de autenticación.

12. El Sistema determina que la recuperación ha quedado completada de forma fiable.

13. El Sistema conserva la trazabilidad correspondiente al Resultado de la recuperación.

14. El Sistema informa al `Usuario` de que el procedimiento ha finalizado.

15. El caso de uso finaliza sin establecer automáticamente un contexto autenticado.

El `Usuario` podrá utilizar posteriormente:

`CU-001 — Iniciar sesión`

para intentar establecer un nuevo contexto autenticado mediante el mecanismo de autenticación aplicable.

---

## 8. Flujos alternativos

### A1. No existe una recuperación aplicable

**Origen:** paso 4 del flujo principal.

1. El Sistema determina que no dispone de un mecanismo de recuperación aplicable que pueda completarse de forma suficientemente segura en las condiciones actuales.

2. El Sistema no modifica las credenciales o evidencias de autenticación.

3. El Sistema comunica un Resultado adecuado sin revelar innecesariamente:
    - si la identidad indicada existe;
    - cuál es su situación;
    - ni la causa interna concreta que impide continuar cuando dicha información pueda comprometer la seguridad.

4. Cuando exista otro procedimiento permitido, el Sistema podrá informar de su disponibilidad sin afirmar innecesariamente la existencia de la identidad indicada.

5. El caso de uso finaliza sin recuperación satisfactoria.

La existencia de un procedimiento de restablecimiento administrativo no implica que el Sistema deba revelar al solicitante información interna sobre el `Usuario`.

---

### A2. Evidencia de legitimidad insuficiente

**Origen:** paso 7 del flujo principal.

1. El Sistema determina que las actuaciones o evidencias aportadas no permiten acreditar suficientemente la legitimidad del actor.

2. El Sistema no permite modificar las credenciales o evidencias de autenticación.

3. Cuando las reglas del mecanismo aplicable lo permitan, podrá ofrecerse un nuevo intento o una actuación adicional de acreditación.

4. La información comunicada no deberá revelar qué parte concreta de la información aportada coincide o no coincide con información interna cuando dicha revelación pueda reducir la seguridad.

5. Si no resulta posible continuar de forma segura, el caso de uso finaliza sin recuperación satisfactoria.

---

### A3. El `Usuario` abandona la recuperación

**Origen:** cualquier punto anterior a la modificación efectiva de las credenciales o evidencias de autenticación en el que el mecanismo permita abandonar de forma segura.

1. El `Usuario` decide no continuar el procedimiento.

2. El Sistema cancela la recuperación en curso.

3. El Sistema preserva las credenciales o evidencias anteriores cuando todavía no hayan sido sustituidas de forma efectiva.

4. Cuando se haya producido una actuación relevante para la seguridad, se conservará la trazabilidad que corresponda.

5. El caso de uso finaliza sin declarar una recuperación satisfactoria.

El abandono del procedimiento no equivale a:

- deshabilitar el `Usuario`;
- bloquearlo;
- cerrar un contexto autenticado existente;
- ni modificar sus Roles o Permisos.

---

### A4. Credenciales o evidencias propuestas no válidas

**Origen:** paso 10 del flujo principal.

1. El Sistema determina que las credenciales, evidencias o condiciones propuestas no cumplen las reglas aplicables.

2. El Sistema rechaza la propuesta sin completar la sustitución.

3. El Sistema informa al `Usuario` de las condiciones que pueda comunicar de forma segura y que resulten necesarias para corregir la propuesta.

4. El `Usuario` podrá proporcionar una nueva propuesta.

5. El flujo retorna al paso 10.

La validación deberá depender del mecanismo de autenticación aplicable y no deberá presuponer universalmente una política de contraseñas.

---

### A5. Condiciones temporalmente no disponibles

**Origen:** pasos 3 a 12 del flujo principal.

1. El Sistema determina que una condición necesaria para continuar de forma segura no se encuentra disponible.

2. La situación podrá deberse, entre otras causas, a:
    - falta de conectividad cuando el mecanismo aplicable la requiera;
    - indisponibilidad temporal de una fuente necesaria para acreditar legitimidad;
    - imposibilidad temporal de completar una comprobación requerida;
    - o situación funcional equivalente.

3. El Sistema no reduce las condiciones de seguridad para completar artificialmente la recuperación.

4. El Sistema no declara un Resultado satisfactorio.

5. Cuando el diseño funcional aplicable permita conservar de forma segura un estado pendiente, la recuperación podrá quedar pendiente para su continuación posterior.

6. Cuando no pueda conservarse de forma segura dicho estado, el intento finalizará sin recuperación satisfactoria y deberá iniciarse posteriormente un nuevo procedimiento.

7. El Sistema comunica un Resultado adecuado al `Usuario`.

El hecho de que el proyecto permita funcionamiento offline no obliga a que todos los mecanismos de recuperación puedan completarse offline.

---

### A6. Recuperación completada, pero el `Usuario` no puede autenticarse

**Origen:** después de finalizar satisfactoriamente `CU-003`.

1. La recuperación permanece considerada satisfactoria si se completó de forma fiable.

2. Un intento posterior de autenticación deberá tratarse mediante:

`CU-001 — Iniciar sesión`

3. Si el acceso es rechazado por:
    - Estado funcional del `Usuario`;
    - falta de autorización;
    - bloqueo;
    - configuración;
    - u otra condición ajena a las credenciales recuperadas,

dicha situación no deberá reinterpretarse automáticamente como fallo de `CU-003`.

Por tanto:

**recuperación satisfactoria ≠ autenticación satisfactoria ≠ autorización funcional**

---

### A7. Se requiere restablecimiento administrativo

**Origen:** cuando la recuperación autónoma no puede completarse y las reglas vigentes permiten recurrir a una actuación administrativa.

1. `CU-003` no realiza el restablecimiento administrativo.

2. El Sistema podrá informar de que existe un procedimiento alternativo cuando resulte apropiado y pueda hacerlo sin revelar información de seguridad indebida.

3. El procedimiento administrativo deberá ejecutarse mediante su caso de uso específico.

4. Su actor principal será:

`Administrador del Sistema`

5. `Gestor` no podrá realizar el restablecimiento utilizando únicamente su contexto ordinario de autorización.

6. `CU-003` finaliza sin considerar completada la recuperación autónoma.

---

## 9. Excepciones

### E1. Fallo antes de modificar las credenciales

**Origen:** cualquier actuación anterior a la modificación efectiva.

1. Se produce un fallo del Sistema que impide continuar de forma fiable.

2. El Sistema no deberá modificar parcialmente las credenciales o evidencias de autenticación.

3. La unidad de actualización correspondiente deberá preservar la consistencia de la información conforme a las reglas transaccionales y de recuperación vigentes.

4. El Sistema informa de que la operación no puede completarse.

5. Se conserva la trazabilidad de la incidencia cuando resulte posible y seguro.

6. El caso finaliza sin recuperación satisfactoria.

---

### E2. Fallo durante la modificación efectiva

**Origen:** paso 11 del flujo principal.

1. Se produce un fallo durante la actualización de las credenciales o evidencias de autenticación.

2. El Sistema deberá preservar la consistencia de la actuación conforme a las reglas transaccionales y arquitectónicas vigentes.

3. La unidad funcional de actualización no deberá quedar aceptada en un estado parcial o incoherente.

4. Cuando la actuación no pueda completarse correctamente, deberá aplicarse el mecanismo de reversión o recuperación que corresponda conforme a la arquitectura vigente.

5. Después del fallo, el Sistema deberá poder determinar de forma fiable, cuando resulte posible, cuál es el estado efectivo de las credenciales o evidencias afectadas.

6. Mientras no pueda determinarse de forma suficientemente fiable que la recuperación ha finalizado correctamente, el Sistema no deberá declarar un Resultado satisfactorio.

7. Cuando la incidencia requiera intervención, deberá originarse la comunicación correspondiente conforme a las reglas transversales vigentes.

Este tratamiento deberá ser compatible con los principios arquitectónicos aplicables a:

- atomicidad;
- consistencia;
- recuperación tras interrupciones;
- funcionamiento local u offline;
- y tratamiento de incidencias.

`CU-003` no determina el mecanismo técnico concreto mediante el que deberán garantizarse dichas propiedades.

---

### E3. Situación de credenciales no determinable después de una interrupción

**Origen:** recuperación de una actuación interrumpida.

1. Al reanudarse el Sistema se detecta que existía un procedimiento de recuperación cuya modificación pudo quedar interrumpida.

2. El Sistema deberá determinar, cuando resulte posible, el estado efectivo de la actuación conforme a los mecanismos de recuperación previstos por la arquitectura.

3. Si puede determinarse de forma fiable que la modificación no llegó a completarse:
   - la recuperación no se considerará satisfactoria;
   - y deberá mantenerse o recuperarse un estado funcionalmente coherente.

4. Si puede determinarse de forma fiable que la modificación quedó completada correctamente:
   - se reconocerá el estado efectivo resultante;
   - y se realizarán las actuaciones posteriores pendientes que correspondan.

5. Si no puede determinarse de forma suficientemente fiable el estado efectivo:
   - no deberá asumirse que la recuperación tuvo éxito;
   - no deberá comunicarse un Resultado satisfactorio no confirmado;
   - y deberá aplicarse el tratamiento de incidencia correspondiente.

6. Cuando la incidencia requiera intervención, se originará la comunicación correspondiente conforme a las reglas transversales vigentes.

La recuperación posterior a una interrupción deberá basarse en el estado efectivo que pueda determinarse de forma fiable y no únicamente en el último paso que la interacción recuerde haber alcanzado.

`CU-003` no determina el mecanismo técnico utilizado para detectar, conservar o recuperar una actuación interrumpida.

---

### E4. Fallo de trazabilidad antes de poder considerar completada la recuperación

**Origen:** paso 13 del flujo principal cuando la trazabilidad exigida forma parte de las condiciones necesarias para cerrar de forma segura la actuación.

1. El Sistema intenta conservar la trazabilidad obligatoria.

2. El registro falla.

3. El Sistema determina si, conforme a las reglas responsables, el fallo permite o impide considerar completada la actuación funcional.

4. Cuando la trazabilidad sea obligatoria para aceptar la actuación y no pueda garantizarse:
    - el Sistema no deberá continuar como si el procedimiento hubiera finalizado normalmente;
    - deberá aplicar el tratamiento transaccional o de recuperación correspondiente;
    - y deberá informar de la incidencia.

5. Cuando la incidencia requiera intervención, deberá originarse la comunicación correspondiente.

---

### E5. Fallo de trazabilidad después de una modificación efectiva e irreversible dentro del contexto disponible

**Origen:** situación excepcional en la que pueda determinarse de forma fiable que las credenciales ya han quedado modificadas, pero falle posteriormente la conservación de trazabilidad.

1. El Sistema no deberá falsear el estado efectivo de las credenciales.

2. No deberá restaurar automáticamente unas credenciales anteriores únicamente para hacer coincidir el estado funcional con el fallo de auditoría, salvo que formen parte de la misma unidad transaccional y la reversión sea todavía segura y esté prevista.

3. El fallo de trazabilidad deberá tratarse como una incidencia diferenciada.

4. El Sistema deberá impedir que el `Usuario` reciba información contradictoria sobre el Resultado.

5. Cuando la incidencia requiera intervención, deberá originarse la comunicación correspondiente.

Por tanto:

**estado efectivo de las credenciales ≠ Resultado del registro de trazabilidad**

---

### E6. Fallo persistente del procedimiento de recuperación

1. El Sistema detecta que una incidencia impide utilizar de forma fiable el procedimiento de recuperación.

2. No deberá permitir sucesivos intentos que puedan:
    - deteriorar la consistencia;
    - eludir controles de seguridad;
    - generar estados parciales;
    - o producir Resultados no fiables.

3. El `Usuario` deberá recibir un mensaje de error adecuado.

4. Cuando la incidencia persista o requiera intervención, deberá originarse una comunicación dirigida a las responsabilidades establecidas por las reglas transversales vigentes.

5. La existencia de la incidencia no autoriza a reducir las condiciones de acreditación necesarias para recuperar las credenciales.

---

## 10. Postcondiciones

### 10.1. Recuperación satisfactoria

Cuando `CU-003` finalice satisfactoriamente:

- el `Usuario` habrá recuperado la capacidad de autenticación correspondiente al mecanismo aplicable;
- las credenciales o evidencias resultantes deberán encontrarse en un estado funcionalmente válido y coherente;
- las credenciales o evidencias anteriores dejarán de producir los efectos que correspondan cuando hayan sido sustituidas;
- la actuación deberá haber alcanzado un estado cuya situación efectiva pueda determinarse de forma fiable;
- deberá conservarse la trazabilidad exigida;
- y el `Usuario` deberá recibir información adecuada sobre la finalización del procedimiento.

Una recuperación satisfactoria no implica:

- que exista un contexto autenticado;
- que `CU-001 — Iniciar sesión` haya sido ejecutado;
- que una autenticación posterior vaya a resultar satisfactoria;
- que el `Usuario` se encuentre habilitado funcionalmente;
- que disponga de Roles o Permisos determinados;
- ni que pueda ejecutar una operación protegida concreta.

Por tanto:

**recuperación satisfactoria ≠ autenticación satisfactoria ≠ autorización funcional**

### 10.2. Recuperación no completada

Cuando `CU-003` finalice sin recuperación satisfactoria:

- no deberá declararse recuperada la capacidad de autenticación;
- no deberá establecerse automáticamente un contexto autenticado;
- no deberán quedar modificaciones parciales cuya situación no pueda determinarse de forma fiable;
- y deberá preservarse un estado seguro y coherente conforme a las reglas vigentes.

Cuando la recuperación haya quedado pendiente de forma segura, dicha situación deberá mantenerse diferenciada de:

- recuperación satisfactoria;
- recuperación rechazada;
- cancelación voluntaria;
- y fallo del Sistema.

### 10.3. Estado no determinable

Cuando después de una interrupción o fallo no pueda determinarse de forma suficientemente fiable el estado efectivo de las credenciales o evidencias afectadas:

- no deberá suponerse que la recuperación ha finalizado correctamente;
- no deberá comunicarse un éxito no confirmado;
- deberán impedirse actuaciones que dependan de una conclusión no fiable cuando puedan comprometer la seguridad;
- y deberá aplicarse el tratamiento de incidencia correspondiente.

### 10.4. Ausencia de efectos colaterales

La ejecución de `CU-003` no deberá modificar automáticamente:

- el Estado funcional del `Usuario`;
- `UsuarioRol`;
- `Rol`;
- `PermisoRol`;
- `Permiso`;
- habilitaciones mediante `Configuracion`;
- datos de `Persona`;
- ni otras relaciones funcionales ajenas a la recuperación.

---

## 11. Reglas de negocio relacionadas

### 11.1. Regla principal

La regla principal de `CU-003` es:

`RN-SEG-011 — Recuperación de credenciales`

Esta regla determina, entre otros aspectos:

- la necesidad de acreditar suficientemente la legitimidad;
- la separación entre recuperación y autenticación;
- la protección frente a revelación innecesaria de información;
- la independencia respecto de un mecanismo técnico concreto;
- la ausencia de modificación automática de autorización o Estado;
- la necesidad de trazabilidad;
- y la separación respecto del restablecimiento administrativo.

### 11.2. Autenticación

Resulta relacionada:

`RN-SEG-006`

porque una recuperación satisfactoria no establece por sí misma un contexto autenticado.

El `Usuario` deberá autenticarse posteriormente mediante el comportamiento correspondiente.

### 11.3. Trazabilidad y seguridad

Resultan relacionadas las reglas vigentes:

- `RN-SEG-007`;
- `RN-SEG-008`;
- `RN-SEG-009`;
- `RN-AUD-003`.

Su aplicación deberá realizarse conforme al alcance definido por cada fuente.

`CU-003` no deberá ampliar silenciosamente dichas reglas más allá de lo establecido en ellas.

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisito principal

El requisito funcional principal es:

`RF-SEG-005 — Recuperar credenciales`

`CU-003` constituye la especificación dinámica principal de dicho objetivo funcional.

### 12.2. Autenticación posterior

Resulta relacionado:

`RF-SEG-003 — Autenticar Usuario`

porque la capacidad recuperada podrá utilizarse posteriormente para intentar establecer un contexto autenticado.

`RF-SEG-003` no forma parte del flujo interno de recuperación.

La relación conceptual será:

`CU-003 — Recuperar credenciales`

→ recuperación satisfactoria

→ finalización de `CU-003`

→ posterior ejecución independiente de `CU-001 — Iniciar sesión`

---

## 13. Procesos relacionados

### 13.1. Proceso principal

Actualmente no existe un documento `PRC` específico consolidado que defina un proceso general de recuperación de credenciales.

`CU-003` no deberá inventar dicho proceso ni atribuirlo a un `PRC` existente cuya responsabilidad sea diferente.

### 13.2. Procesos transversales

Cuando durante la recuperación intervengan responsabilidades transversales ya documentadas, deberán aplicarse conforme a sus propias fuentes.

En particular, la recuperación podrá relacionarse con:

- trazabilidad;
- comunicación de incidencias;
- tratamiento de interrupciones;
- recuperación posterior de una actuación;
- y funcionamiento local u offline.

La existencia de dichas relaciones no convierte necesariamente a sus procesos responsables en partes internas de `CU-003`.

### 13.3. Necesidad futura de proceso

La elaboración de `CU-003` podrá poner de manifiesto la conveniencia de crear posteriormente un proceso específico de gestión o recuperación de credenciales.

Dicha creación deberá decidirse en la familia `PRC`.

No deberá generarse automáticamente un nuevo `PRC` únicamente porque exista este caso de uso.

---

## 14. Auditoría

### 14.1. Principio general

La recuperación de credenciales constituye una actuación relevante para la seguridad y deberá conservar la trazabilidad exigida por las fuentes vigentes.

La trazabilidad deberá permitir interpretar posteriormente:

- que se produjo un intento de recuperación;
- su Resultado;
- el momento correspondiente;
- la identidad de acceso afectada cuando pueda conservarse de forma segura;
- el actor cuando pueda determinarse de forma fiable;
- el origen disponible;
- y la modalidad o causa de recuperación cuando resulte necesaria para interpretar la actuación.

### 14.2. Información sensible

La trazabilidad no deberá conservar innecesariamente:

- credenciales en claro;
- credenciales anteriores;
- secretos utilizados durante la recuperación;
- códigos reutilizables;
- evidencias sensibles cuyo almacenamiento no resulte necesario;
- ni información cuya conservación incremente injustificadamente el riesgo de seguridad.

La necesidad de trazabilidad no deberá convertirse en una vía indirecta para conservar secretos de autenticación.

### 14.3. Intentos no satisfactorios

Los intentos no satisfactorios deberán conservar la trazabilidad que corresponda conforme a las reglas vigentes.

El registro deberá permitir diferenciar conceptualmente, cuando resulte aplicable:

- recuperación satisfactoria;
- legitimidad insuficiente;
- recuperación cancelada;
- recuperación pendiente;
- imposibilidad de continuar;
- y fallo del Sistema.

No deberán utilizarse los registros para revelar al actor información interna que el propio procedimiento de recuperación deba mantener protegida.

### 14.4. Fallo de trazabilidad

Cuando falle la trazabilidad:

- deberá determinarse el estado efectivo de la recuperación;
- no deberá suponerse automáticamente que las credenciales permanecen sin modificar;
- tampoco deberá suponerse automáticamente que la recuperación se completó;
- y deberá aplicarse el tratamiento transversal correspondiente.

Cuando pueda determinarse de forma fiable que las credenciales ya han sido modificadas, dicho estado efectivo deberá mantenerse diferenciado del fallo de `Auditoria`.

---

## 15. Notificaciones y comunicaciones

### 15.1. Comunicación al `Usuario`

El Sistema deberá proporcionar al `Usuario` información suficiente para comprender el Resultado funcional de su actuación sin revelar innecesariamente información de seguridad.

Las comunicaciones deberán evitar confirmar de forma indebida:

- que una identidad de acceso existe;
- que corresponde a una persona determinada;
- su Estado;
- sus Roles;
- sus Permisos;
- las credenciales anteriores;
- el mecanismo interno de validación;
- o qué evidencia concreta permitió o impidió acreditar la legitimidad cuando dicha información pueda facilitar ataques posteriores.

### 15.2. Resultado satisfactorio

Cuando la recuperación haya finalizado de forma fiable, el Sistema podrá informar de que el procedimiento se ha completado.

La comunicación no deberá afirmar que:

- el `Usuario` se encuentra autenticado;
- dispone de un contexto autenticado;
- o podrá acceder necesariamente a una funcionalidad determinada.

### 15.3. Resultado no satisfactorio

Cuando la recuperación no pueda completarse, el mensaje deberá ser suficientemente genérico cuando la causa concreta pueda revelar información sensible.

La comunicación podrá indicar, según corresponda, que:

- el procedimiento no puede completarse;
- deben realizarse actuaciones adicionales;
- las condiciones necesarias no se encuentran disponibles;
- o existe un procedimiento alternativo permitido.

### 15.4. Comunicación de incidencias

Cuando un fallo:

- persista;
- impida utilizar de forma fiable el procedimiento;
- produzca una situación no determinable;
- o requiera intervención,

deberá originarse la comunicación correspondiente conforme a las reglas transversales vigentes.

La comunicación de incidencia no implica por sí misma:

- recuperación satisfactoria;
- resolución de la incidencia;
- modificación de credenciales;
- ni autorización para reducir las condiciones de seguridad.

### 15.5. Destinatarios de incidencias

`CU-003` no establecerá por sí mismo destinatarios concretos distintos de los definidos por las fuentes responsables de comunicación e incidencias.

Cuando las reglas transversales vigentes determinen que una incidencia de esta naturaleza debe ponerse en conocimiento de:

- `Gestor`;
- `Administrador del Sistema`;
- u otra responsabilidad,

se aplicará dicha regla sin convertirlos por ello en actores secundarios del flujo ordinario de `CU-003`.

---

## 16. Conceptos del dominio implicados

### 16.1. `Usuario`

Constituye el concepto principal cuya capacidad de autenticación se pretende recuperar.

`Usuario` deberá mantenerse diferenciado de:

- `Persona`;
- `Rol`;
- `Permiso`;
- y contexto autenticado.

La recuperación no deberá exigir universalmente una asociación con `Persona`.

### 16.2. Credenciales o evidencias de autenticación

`CU-003` utiliza conceptualmente la noción de credenciales o evidencias necesarias para autenticarse.

No deberá convertir automáticamente dicha noción en una nueva clase del dominio.

Su representación concreta dependerá del modelo de autenticación que se consolide posteriormente.

### 16.3. Identidad de acceso

La expresión:

`identidad de acceso`

se utiliza funcionalmente para referirse a aquello sobre lo que el actor solicita recuperar la capacidad de autenticación.

Su utilización en `CU-003` no implica automáticamente la existencia de una clase denominada:

`IdentidadAcceso`

ni de una tabla específica.

### 16.4. `Rol` y `Permiso`

Permanecen relacionados únicamente para dejar claro que:

**recuperar capacidad de autenticación ≠ obtener autorización**

`CU-003` no deberá modificar sus asignaciones.

### 16.5. `Auditoria`

Representa la responsabilidad transversal sobre la trazabilidad exigida.

Su participación no implica que deba modelarse como actor UML externo.

### 16.6. `Resultado`

Los diferentes Resultados funcionales del procedimiento deberán mantenerse conceptualmente diferenciados cuando produzcan consecuencias distintas.

La utilización del término `Resultado` no obliga a definir una clase, enumeración o estructura técnica concreta.

---

## 17. Relaciones con otros casos de uso

### 17.1. `CU-001 — Iniciar sesión`

`CU-003` mantiene una relación funcional directa con:

`CU-001 — Iniciar sesión`

pero ambos casos son independientes.

`CU-003` permite recuperar la capacidad necesaria para autenticarse.

`CU-001` permite intentar posteriormente establecer un contexto autenticado.

No deberá representarse la autenticación posterior como una continuación obligatoria dentro de `CU-003`.

### 17.2. `CU-002 — Cerrar sesión`

`CU-002 — Cerrar sesión` no forma parte del comportamiento ordinario de `CU-003`.

La recuperación autónoma puede iniciarse sin disponer de un contexto autenticado.

La existencia de otros contextos autenticados, cuando el modelo futuro lo permita, deberá tratarse conforme a las reglas de seguridad responsables y no se resolverá implícitamente dentro de este caso.

### 17.3. `CU-004 — Cambiar credenciales`

La recuperación deberá mantenerse diferenciada del caso de uso consolidado:

`CU-004 — Cambiar credenciales`

Conceptualmente:

`CU-003 — Recuperar credenciales`

responde a la necesidad de recuperar la capacidad de autenticación cuando las credenciales o evidencias normales no pueden utilizarse.

`CU-004 — Cambiar credenciales`

responderá al objetivo de sustituir las propias credenciales mediante un procedimiento autorizado cuando el actor se encuentre legitimado para realizar el cambio.

Su comportamiento funcional deberá derivarse principalmente de:

* `RF-SEG-006 — Cambiar credenciales`;
* `RN-SEG-012 — Cambio de credenciales`;
* y las reglas transversales de seguridad, trazabilidad e incidencias aplicables.

Cuando el cambio se produzca como consecuencia de unas credenciales provisionales establecidas mediante restablecimiento administrativo, deberá respetarse además:

* `RF-SEG-007`;
* y `RN-SEG-013`.

La revisión de `CU-004` confirma que la relación funcional entre ambos casos no justifica actualmente `include`, `extend` ni generalización.

### 17.4. `CU-005 — Restablecer administrativamente credenciales`

El restablecimiento de las credenciales de otro `Usuario` se encuentra documentado mediante el caso de uso independiente `CU-005 — Restablecer administrativamente credenciales`.

Su actor principal será:

`Administrador del Sistema`

No deberá utilizarse:

`Gestor`

como actor autorizado para dicha actuación.

Cuando una misma persona física disponga de ambos contextos funcionales, deberá actuar como:

`Administrador del Sistema`

para realizar el restablecimiento.

Su identidad documental corresponde a `CU-005`; `CU-003` no absorbe ni redefine ese objetivo.

Su comportamiento funcional se encuentra ya respaldado por:

* `RF-SEG-007 — Restablecer administrativamente credenciales`;
* `RN-SEG-013 — Restablecimiento administrativo de credenciales`;
* y, para el cambio posterior obligatorio de las credenciales provisionales:
   * `RF-SEG-006`;
   * `RN-SEG-012`.

La existencia de estas fuentes no implica que el caso de uso deba crearse dentro de `CU-003`.

### 17.5. Gestión del Estado del `Usuario`

Bloquear, desbloquear, habilitar, deshabilitar, rehabilitar o modificar administrativamente el Estado de un `Usuario` no forma parte de `CU-003`.

Cuando dichos objetivos requieran interacción propia deberán corresponder a los casos de uso responsables de la gestión de `Usuario`.

### 17.6. Relación UML

No se establece por ahora una relación UML obligatoria:

- `include`;
- `extend`;
- ni generalización

entre `CU-003` y los demás casos citados.

La existencia de una relación funcional o de una secuencia temporal posible no constituye por sí misma justificación suficiente para introducir una relación UML de caso de uso.

Las relaciones UML deberán incorporarse únicamente cuando su semántica esté suficientemente justificada.

---

## 18. Correspondencia UML canónica

### 18.0. Criterio de separación canónico–implementación

Esta sección conserva las decisiones UML propias de este caso de uso: elemento `Use Case`, actores, asociaciones, relaciones, `Documentation` canónica y evaluación de diagramas derivados. La materialización de estos elementos se rige por `NOM-004 — Implementación del modelo UML en Visual Paradigm` y por `CU-003-Implementacion-Visual-Paradigm.md`; este documento conserva únicamente su significado y decisiones UML canónicas.

Las referencias a Visual Paradigm, XMI o imágenes que documenten una revisión ya realizada se consideran evidencia de materialización y no una fuente funcional independiente.

### 18.0.1. Documentation canónica del Use Case

**Name:**

`Recuperar credenciales`

**Documentation:**

`Permite que un Usuario que no puede utilizar normalmente sus credenciales o evidencias de autenticación recupere de forma controlada su capacidad de autenticación, previa acreditación suficiente de su legitimidad y sin establecer automáticamente un contexto autenticado.`

### 18.0.2. Documentation canónica de la asociación principal

`El Usuario inicia y participa en la recuperación controlada de su propia capacidad de autenticación cuando no puede utilizar normalmente las credenciales o evidencias aplicables.`

### 18.1. Actor principal

El actor principal de `CU-003` será:

`Usuario`

No deberá crearse un actor adicional denominado:

- `Usuario no autenticado`;
- `Usuario sin credenciales`;
- `Solicitante`;
- `Titular`;
- ni equivalente

únicamente para representar que, al comienzo del caso, todavía no se ha acreditado suficientemente la legitimidad del actor.

La utilización de `Usuario` como actor expresa el objetivo funcional perseguido y no presupone que exista ya un contexto autenticado.

### 18.2. Actores secundarios

No se establece actualmente ningún actor secundario universal.

No deberán representarse como actores UML:

- `Auditoria`;
- mecanismos de autenticación;
- mecanismos de recuperación;
- repositorios;
- bases de datos;
- servicios internos;
- componentes;
- mecanismos de persistencia;
- ni mecanismos internos de comunicación.

Si posteriormente se consolida la participación de un sistema externo en un mecanismo concreto de recuperación, deberá evaluarse entonces si corresponde representarlo como actor secundario.

### 18.3. `Administrador del Sistema`

`Administrador del Sistema` no deberá representarse como actor participante en `CU-003` únicamente porque exista la posibilidad de un restablecimiento administrativo.

Dicho restablecimiento constituye un objetivo funcional independiente.

Cuando se documente su caso de uso específico:

- `Administrador del Sistema` será su actor principal;
- `Gestor` no sustituirá a `Administrador del Sistema`;
- y una persona que disponga de ambos contextos deberá actuar bajo el correspondiente a `Administrador del Sistema`.

### 18.4. Relaciones UML con otros casos de uso

No se establece inicialmente una relación UML obligatoria entre:

`CU-003 — Recuperar credenciales`

y:

`CU-001 — Iniciar sesión`

La autenticación posterior constituye una actuación independiente.

Tampoco se establece inicialmente una relación `include` o `extend` con:

- `CU-004 — Cambiar credenciales`;
- `CU-005 — Restablecer administrativamente credenciales`;
- ni casos de gestión del Estado de `Usuario`.

La conveniencia de introducir dichas relaciones deberá evaluarse cuando los casos relacionados estén suficientemente definidos.

### 18.5. Activity Diagram

El comportamiento condicional de:

`CU-003 — Recuperar credenciales`

ha justificado la creación de un Activity Diagram conforme a los criterios establecidos por:

`DA-000 — Marco de diagramas de actividad`

La representación correspondiente se ha creado como:

`DA-002 — Recuperar credenciales`

y se encuentra consolidada.

El Activity Diagram permite representar gráficamente, entre otros aspectos:

- la solicitud de recuperación;
- la determinación del mecanismo aplicable;
- la acreditación de legitimidad;
- la evidencia suficiente o insuficiente;
- las condiciones disponibles o no disponibles;
- la propuesta no válida;
- la cancelación;
- la modificación efectiva;
- la recuperación satisfactoria;
- el fallo durante la modificación;
- las interrupciones;
- la determinación posterior del estado efectivo;
- la recuperación pendiente;
- la trazabilidad;
- y el tratamiento de incidencias.

La existencia de `DA-002` responde a la utilidad real de representar gráficamente este comportamiento y no establece una regla general de correspondencia obligatoria entre casos de uso y Activity Diagrams.

### 18.6. Relación con `DS-003`

`DS-003 — Recuperar credenciales`

ha sido elaborado y consolidado como Sequence Diagram conceptual o de análisis asociado a este caso de uso.

La relación documental principal será:

`CU-003 — Recuperar credenciales`

→ `DS-003 — Recuperar credenciales`

`DS-003` representa la colaboración temporal entre:

* `Usuario`;
* coordinación de la recuperación;
* acreditación de legitimidad;
* gestión de credenciales;
* trazabilidad;
* y comunicación de incidencias

conforme al comportamiento definido por `CU-003` y complementado por `DA-002`.

`DS-003` no sustituye la especificación funcional de `CU-003`.

Cuando se detecte una discrepancia entre ambos deberá revisarse primero la fuente responsable antes de modificar el comportamiento representado.

### 18.7. Sequence Diagram

La revisión de `CU-003` conforme a `DS-000` determinó la utilidad de disponer del Sequence Diagram:

`DS-003 — Recuperar credenciales`

El diagrama ha sido creado, revisado y consolidado en Visual Paradigm 17.

Representa conceptualmente:

* la solicitud de recuperación;
* la determinación de las condiciones aplicables;
* la acreditación de legitimidad;
* la gestión de las nuevas credenciales o evidencias;
* la modificación efectiva;
* la determinación del estado efectivo;
* la trazabilidad;
* los recorridos alternativos;
* las interrupciones;
* las incidencias;
* y las comunicaciones correspondientes.

`DA-002 — Recuperar credenciales`

actúa como fuente complementaria para comprender el flujo global, las decisiones y los Resultados.

La existencia de `DA-002` no implica que sus particiones deban corresponder directamente a lifelines de `DS-003`.

### 18.8. Nivel de abstracción

Cualquier representación UML derivada de `CU-003` deberá mantenerse inicialmente en nivel:

**conceptual o de análisis**

No deberá fijar prematuramente:

- controladores;
- servicios;
- endpoints;
- API;
- clases de implementación;
- tablas;
- transacciones concretas;
- mecanismos criptográficos;
- tokens;
- códigos;
- protocolos;
- canales;
- almacenamiento local;
- sincronización;
- ni tecnologías específicas.

---

## 19. Criterios de aceptación

`CU-003 — Recuperar credenciales` podrá considerarse funcionalmente satisfecho cuando se cumplan los siguientes criterios:

1. un actor puede solicitar recuperar su propia capacidad de autenticación sin requerir universalmente un contexto autenticado previo;

2. la solicitud no se considera por sí misma prueba de la identidad o legitimidad del actor;

3. el Sistema puede determinar el mecanismo de recuperación aplicable sin revelar innecesariamente información sensible;

4. la recuperación permanece abierta a diferentes mecanismos de autenticación y recuperación;

5. no se presupone universalmente el uso de contraseña;

6. no se presupone universalmente correo electrónico, teléfono, SMS, código, enlace, dispositivo u otro canal concreto;

7. no se exige universalmente una `Persona` asociada al `Usuario`;

8. antes de permitir una modificación efectiva, el Sistema obtiene evidencia suficiente de que el actor se encuentra legitimado para recuperar la capacidad de autenticación correspondiente;

9. cuando la legitimidad no pueda determinarse de forma suficientemente fiable, la recuperación no se completa;

10. una evidencia insuficiente no permite identificar innecesariamente qué información interna coincide o no coincide con la aportada;

11. el comportamiento evita revelar innecesariamente si una identidad de acceso existe;

12. el comportamiento evita revelar innecesariamente el Estado funcional del `Usuario`;

13. no se revelan las credenciales anteriores;

14. la recuperación no requiere conocer las credenciales anteriores;

15. cuando las credenciales o evidencias propuestas deban cumplir condiciones, el Sistema las valida antes de aceptar la modificación;

16. una propuesta no válida puede rechazarse sin dejar una modificación parcial;

17. la modificación efectiva se realiza de forma controlada;

18. los bloques de actualización que deban constituir una unidad funcional preservan su atomicidad conforme a las reglas transaccionales vigentes;

19. un fallo durante la actualización no debe dejar de forma aceptada un estado parcial o incoherente;

20. cuando corresponda, una unidad de actualización fallida puede revertirse mediante el mecanismo transaccional aplicable;

21. después de una interrupción puede determinarse posteriormente el estado efectivo de la actuación cuando exista información suficiente para ello;

22. el Sistema no declara una recuperación satisfactoria cuando el estado efectivo no pueda determinarse de forma suficientemente fiable;

23. una situación no determinable recibe tratamiento de incidencia cuando corresponda;

24. la falta de conectividad no reduce las condiciones de seguridad exigidas;

25. un mecanismo que necesite conectividad puede quedar pendiente o no completarse mientras dicha condición no se encuentre disponible;

26. el funcionamiento offline general del proyecto no obliga a completar offline todos los mecanismos de recuperación;

27. una recuperación satisfactoria permite recuperar la capacidad necesaria para autenticarse;

28. una recuperación satisfactoria no establece automáticamente un contexto autenticado;

29. después de la recuperación, la autenticación se realiza mediante `CU-001 — Iniciar sesión`;

30. la recuperación no garantiza que una autenticación posterior resulte satisfactoria;

31. la recuperación no modifica automáticamente el Estado funcional del `Usuario`;

32. la recuperación no desbloquea o rehabilita automáticamente al `Usuario`;

33. la recuperación no modifica automáticamente `UsuarioRol`;

34. la recuperación no modifica automáticamente `Rol`;

35. la recuperación no modifica automáticamente `PermisoRol`;

36. la recuperación no modifica automáticamente `Permiso`;

37. la recuperación no concede automáticamente autorización funcional;

38. los intentos y Resultados relevantes conservan la trazabilidad exigida;

39. la trazabilidad no conserva innecesariamente credenciales en claro ni secretos de recuperación;

40. un fallo de trazabilidad se mantiene diferenciado del estado efectivo de las credenciales;

41. el Sistema no informa de un Resultado que contradiga el estado efectivo que pueda determinarse de forma fiable;

42. los fallos persistentes o relevantes pueden originar una comunicación de incidencia conforme a las reglas transversales;

43. la comunicación de incidencia no equivale a resolución de la incidencia;

44. el `Usuario` puede cancelar la recuperación cuando el mecanismo permita hacerlo de forma segura;

45. una cancelación anterior a la modificación efectiva no se considera recuperación satisfactoria;

46. el restablecimiento administrativo de las credenciales de otro `Usuario` no forma parte del flujo principal de `CU-003`;

47. el restablecimiento administrativo queda reservado al `Administrador del Sistema`;

48. `Gestor` no puede realizar dicha actuación utilizando únicamente su contexto ordinario de autorización;

49. una misma persona que disponga de ambos contextos deberá actuar como `Administrador del Sistema` para realizar el restablecimiento;

50. `CU-003` permanece diferenciado de `CU-004 — Cambiar credenciales`;

51. `CU-003` permanece diferenciado de la gestión administrativa del Estado de `Usuario`;

52. no se introduce automáticamente una relación UML `include` o `extend` con otros casos únicamente por existir una relación funcional;

53. y el caso permanece independiente de decisiones técnicas no consolidadas sobre implementación, persistencia, cifrado, canales o sincronización.

---

## 20. Cuestiones abiertas y estado funcional

### 20.1. Decisiones consolidadas durante la elaboración

Para `CU-003` se consideran establecidas las siguientes decisiones funcionales:

- la recuperación de credenciales constituye un caso de uso independiente;
- su actor principal es `Usuario`;
- no requiere universalmente autenticación previa;
- la legitimidad del actor deberá acreditarse durante el procedimiento;
- una recuperación satisfactoria no establece automáticamente un contexto autenticado;
- la autenticación posterior corresponde a `CU-001`;
- la recuperación deberá mantenerse independiente del mecanismo técnico concreto;
- no se presupone universalmente una contraseña;
- no se presupone universalmente un canal de recuperación;
- no se requiere universalmente una `Persona` asociada;
- el procedimiento no deberá facilitar innecesariamente la enumeración de identidades de acceso;
- la recuperación no modifica automáticamente autorización ni Estado funcional;
- las actualizaciones deberán preservar consistencia y atomicidad conforme a las reglas transaccionales vigentes;
- una interrupción deberá poder recibir tratamiento posterior sin asumir un Resultado no confirmado;
- el funcionamiento offline no autoriza a degradar las condiciones de seguridad;
- la trazabilidad deberá mantenerse diferenciada del estado efectivo de las credenciales;
- el cambio ordinario de credenciales constituye otro objetivo funcional;
- y el restablecimiento administrativo de las credenciales de otro `Usuario` queda reservado al `Administrador del Sistema`.

### 20.2. Restablecimiento administrativo

Queda establecida como decisión funcional la existencia de una responsabilidad diferenciada que permita al:

`Administrador del Sistema`

restablecer las credenciales de otro `Usuario` cuando resulte necesario.

Dicha responsabilidad:

- no forma parte del flujo principal de `CU-003`;
- dispone actualmente de requisito funcional propio mediante `RF-SEG-007`;
- dispone actualmente de regla específica mediante `RN-SEG-013`;
- se relaciona con `RF-SEG-006` y `RN-SEG-012` para la sustitución posterior obligatoria de las credenciales provisionales;
- deberá documentarse mediante un caso de uso independiente cuando corresponda;
- no requerirá conocer ni revelar la credencial anterior;
- y deberá quedar sometida a autorización y trazabilidad reforzadas conforme a las fuentes responsables.

El identificador de dicho caso de uso permanece sin asignar.

### 20.3. `Gestor` y `Administrador del Sistema`

Se considera establecida la siguiente separación:

`Gestor`

no dispone, bajo su contexto ordinario, de capacidad para restablecer administrativamente las credenciales de otros `Usuario`.

Cuando una misma persona física pueda actuar tanto como:

`Gestor`

como:

`Administrador del Sistema`

deberá utilizar el contexto correspondiente a:

`Administrador del Sistema`

para ejecutar dicha actuación.

Esta separación deberá mantenerse posteriormente en:

- requisitos;
- reglas;
- casos de uso;
- permisos;
- diagramas;
- y futura implementación.

### 20.4. Credenciales administrativas provisionales

La cuestión relativa al carácter de las credenciales establecidas mediante restablecimiento administrativo ha sido resuelta posteriormente por las fuentes responsables.

Conforme a:

* `RF-SEG-006 — Cambiar credenciales`;
* `RF-SEG-007 — Restablecer administrativamente credenciales`;
* `RN-SEG-012 — Cambio de credenciales`;
* y `RN-SEG-013 — Restablecimiento administrativo de credenciales`,

el restablecimiento realizado por el:

`Administrador del Sistema`

deberá establecer credenciales o evidencias sustitutorias de carácter provisional.

Dichas credenciales:

* no deberán considerarse credenciales ordinarias definitivas por el mero hecho de haber sido utilizadas satisfactoriamente;
* deberán permitir al `Usuario` recuperar el uso necesario de su identidad de acceso;
* deberán ser sustituidas posteriormente por el propio `Usuario`;
* y deberán dejar de resultar utilizables conforme al mecanismo aplicable una vez completado satisfactoriamente el cambio.

La sustitución posterior se realizará mediante el comportamiento funcional correspondiente a:

`Cambiar credenciales`

cuya regulación se encuentra actualmente definida por:

* `RF-SEG-006`;
* y `RN-SEG-012`.

Esta decisión no modifica el flujo interno de:

`CU-003 — Recuperar credenciales`

porque el restablecimiento administrativo de las credenciales de otro `Usuario` continúa constituyendo un objetivo funcional independiente.

### 20.5. Mecanismos concretos de recuperación

Los mecanismos concretos mediante los que podrá acreditarse la legitimidad durante una recuperación permanecen deliberadamente fuera de la definición de `CU-003`.

`CU-003` establece el comportamiento funcional común que dichos mecanismos deberán respetar, sin imponer universalmente:

- contraseña;
- correo electrónico;
- teléfono;
- SMS;
- código temporal;
- enlace;
- dispositivo;
- servicio externo;
- ni otro mecanismo técnico específico.

La selección, definición y configuración de mecanismos concretos deberá realizarse en las fuentes responsables antes de trasladarse a implementación.

La ausencia actual de un mecanismo concreto obligatorio no constituye una cuestión pendiente de `CU-003` ni condiciona su cierre funcional.

### 20.6. Recuperación offline

Se considera establecido que el proyecto deberá poder operar en escenarios locales u offline conforme a su arquitectura general.

`CU-003` establece que:

- la ausencia de conectividad no deberá reducir las condiciones de seguridad;
- un mecanismo que requiera conectividad podrá quedar pendiente cuando pueda conservarse de forma segura;
- cuando no pueda conservarse de forma segura dicho estado, la recuperación no deberá considerarse completada;
- y el funcionamiento offline general del proyecto no obliga a que todos los mecanismos de recuperación puedan completarse sin conectividad.

La determinación de qué mecanismos concretos podrán operar offline corresponde a las fuentes responsables de cada mecanismo y de la arquitectura aplicable.

Cada mecanismo podrá necesitar determinar:

- qué información requiere;
- qué comprobaciones exige;
- qué autoridad valida la actuación;
- qué información puede conservarse localmente;
- y cuándo resulta imprescindible disponer de conectividad.

Estas decisiones no condicionan el cierre funcional de `CU-003`, porque el comportamiento del caso ante la ausencia de las condiciones necesarias ya se encuentra definido.

### 20.7. Diagramas derivados

La revisión de `CU-003` conforme a los criterios establecidos en `DA-000` y `DS-000` ha determinado la utilidad de disponer de:

- un Activity Diagram;
- y un Sequence Diagram.

El Activity Diagram ha sido creado como:

`DA-002 — Recuperar credenciales`

y se encuentra consolidado.

`DA-002` representa principalmente:

- el inicio de la recuperación;
- la determinación del mecanismo aplicable;
- la acreditación de legitimidad;
- las decisiones sobre evidencia suficiente o insuficiente;
- la disponibilidad o ausencia de condiciones necesarias;
- la cancelación;
- la validación de las nuevas credenciales o evidencias;
- la modificación efectiva;
- los recorridos de fallo;
- las interrupciones;
- la determinación posterior del estado efectivo;
- la recuperación pendiente;
- la trazabilidad;
- las incidencias;
- y los diferentes Resultados finales.

El Sequence Diagram ha sido creado como:

`DS-003 — Recuperar credenciales`

y se encuentra consolidado.

`DS-003` representa la colaboración temporal entre las responsabilidades conceptuales necesarias para realizar la recuperación y mantiene correspondencia con:

* `CU-003`;
* `DA-002`;
* `RF-SEG-005`;
* `RN-SEG-011`;
* y las reglas transversales aplicables.

Los diagramas derivados deberán mantenerse en el nivel funcional, conceptual o de análisis correspondiente y no deberán introducir decisiones técnicas no consolidadas.

### 20.8. Proceso relacionado

Actualmente no se asigna a `CU-003` un `PRC` principal específico.

La familia `PRC` podrá evaluar posteriormente si la recuperación y el cambio de credenciales justifican:

- un proceso propio;
- un proceso común de gestión de credenciales;
- o su tratamiento mediante procesos de seguridad más amplios.

La decisión corresponde a la familia `PRC` y no deberá anticiparse desde este caso de uso.

La ausencia actual de un `PRC` principal específico no condiciona el cierre funcional de `CU-003`.

### 20.9. Estado documental

`CU-003 — Recuperar credenciales` se encuentra actualmente en:

**Versión 1.0 — Consolidado**

La especificación funcional ha sido sometida a revisión transversal y se ha comprobado su correspondencia con:

- `RF-SEG-005`;
- `RN-SEG-011`;
- las reglas vigentes de autenticación;
- las reglas vigentes de trazabilidad;
- las reglas transversales de incidencias y comunicaciones;
- el modelo de dominio;
- la arquitectura offline;
- `CU-001 — Iniciar sesión`;
- `CU-002 — Cerrar sesión`;
- el marco documental de casos de uso;
- `DA-002 — Recuperar credenciales`, incluida la correspondencia entre la especificación funcional y su Activity Diagram consolidado;
- y las normas de nomenclatura aplicables.

Como resultado de dichas revisiones se consideran suficientemente definidas dentro de la responsabilidad de `CU-003`:

- la distinción entre `Usuario` e identidad de acceso;
- los conceptos funcionales de identidad de acceso, credenciales y contexto autenticado;
- la separación entre recuperación, autenticación y autorización;
- la acreditación de legitimidad;
- la independencia respecto de mecanismos concretos de recuperación;
- el comportamiento ante ausencia temporal de condiciones necesarias;
- el tratamiento funcional de escenarios offline;
- la validación y modificación de credenciales o evidencias;
- la cancelación;
- los fallos e interrupciones;
- la determinación posterior del estado efectivo;
- la trazabilidad;
- las incidencias;
- la separación entre recuperación autónoma y restablecimiento administrativo;
- la exclusividad del `Administrador del Sistema` para `CU-005 — Restablecer administrativamente credenciales`;
- la ausencia de dicha capacidad en el contexto ordinario de `Gestor`;
- y la separación entre estado efectivo de las credenciales y Resultado de `Auditoria`.

Permanecen pendientes decisiones o trabajos posteriores relativos a:

- mecanismos concretos de recuperación;
- capacidad offline de cada mecanismo concreto;
- evolución posterior de `CU-004 — Cambiar credenciales` o `CU-005 — Restablecer administrativamente credenciales` cuando sus fuentes responsables cambien;
- y posible proceso específico de gestión o recuperación de credenciales.

Estas cuestiones pertenecen a otras fuentes o trabajos derivados y no constituyen cuestiones abiertas dentro de la responsabilidad funcional de `CU-003`.

Por tanto, no se identifica actualmente una cuestión funcional interna pendiente que impida la primera consolidación de `CU-003`.

La revisión global previa a consolidación ha comprobado de forma conjunta:

- la coherencia interna de la especificación;
- la claridad y suficiencia de sus recorridos funcionales;
- la correspondencia con requisitos y reglas de negocio;
- la compatibilidad con el modelo de dominio y la arquitectura vigente;
- la trazabilidad con los documentos relacionados;
- la coherencia con `DA-002 — Recuperar credenciales`;
- la adecuación al marco documental de casos de uso;
- la nomenclatura, referencias y dependencias;
- y la ausencia de contradicciones relevantes conocidas.

Como resultado de dicha revisión:

`CU-003 — Recuperar credenciales`

alcanza el estado:

**Versión 1.0 — Consolidado**

La consolidación establece `CU-003` como fuente funcional vigente para el comportamiento de recuperación de credenciales dentro de su responsabilidad documental.

Las decisiones expresamente asignadas a otras fuentes o trabajos derivados permanecerán pendientes en dichas fuentes sin invalidar la consolidación de `CU-003`.

Cualquier modificación posterior que altere contenido funcional consolidado deberá gestionarse conforme a las reglas vigentes de gobierno documental y versionado.

---
