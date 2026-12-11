# CU-005 — Restablecer administrativamente credenciales

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Restablecer administrativamente credenciales |
| **Identificador** | `CU-005` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-05 |
| **Última revisión** | 2026-09-24 |
| **Descripción** | Describe cómo un `Administrador del Sistema` restablece de forma controlada las credenciales de otro `Usuario` mediante credenciales o evidencias sustitutorias provisionales. |
| **Documentos relacionados** | `CU-000`, `CU-001`, `CU-003`, `CU-004`, `PRC-014`, `PRC-016`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `RF-000`, `DA-000`, `DS-000`, `ARQ-000`, `NOM-001`, `NOM-002`, `NOM-004 — Implementación del modelo UML en Visual Paradigm`, `Plantilla-Caso-de-Uso.md` |
| **Dependencias** | Comportamiento funcional definido por `RF-SEG-007`, `RN-SEG-013` y reglas vigentes de autorización, seguridad, trazabilidad y comunicación aplicables |
| **Palabras clave** | administrador del sistema, usuario, credenciales, restablecimiento administrativo, credenciales provisionales, autorización, seguridad, trazabilidad |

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

Permitir que un `Administrador del Sistema`, cuando disponga de autorización suficiente y exista una causa funcional que lo justifique, restablezca de forma controlada las credenciales o evidencias de autenticación de otro `Usuario`.

El restablecimiento deberá permitir que el `Usuario` afectado recupere posteriormente el uso ordinario de su identidad de acceso mediante unas credenciales o evidencias sustitutorias de carácter provisional.

El caso deberá garantizar funcionalmente que:

* no sea necesario conocer la credencial anterior;
* la credencial anterior no pueda ser consultada ni revelada como consecuencia del restablecimiento;
* las credenciales o evidencias sustitutorias tengan carácter provisional;
* el `Usuario` deba sustituir posteriormente dichas credenciales mediante el comportamiento correspondiente a `CU-004 — Cambiar credenciales`;
* pueda determinarse de forma suficientemente fiable el Resultado efectivo del restablecimiento;
* se conserve la trazabilidad exigible;
* y el `Usuario` pueda ser informado de forma suficientemente segura de las condiciones necesarias para recuperar el acceso.

---

## 2. Identificación funcional

| Campo | Valor |
| ----------------------------- | --------------------------------------------------------------------------------------------------- |
| **Grupo funcional** | `CU-01-seguridad-acceso` |
| **Actor principal** | `Administrador del Sistema` |
| **Actores secundarios** | `Usuario`, como afectado por el restablecimiento y destinatario de la comunicación cuando proceda |
| **Prioridad** | No establecida actualmente por la fuente responsable |
| **Proceso principal** | No se identifica actualmente un `PRC-NNN` específico |
| **Requisitos relacionados** | `RF-SEG-007`, `RF-SEG-006`, `RF-SEG-001` |
| **Reglas relacionadas** | `RN-SEG-013`, `RN-SEG-012`, `RN-SEG-001` |  |

### 2.1. Objetivo funcional

El objetivo del actor es restablecer administrativamente las credenciales de otro `Usuario` cuando exista una causa funcional que justifique la actuación y el actor disponga de autorización efectiva suficiente.

La actuación se realiza sobre:

`otro Usuario`

y no sobre las propias credenciales del `Administrador del Sistema`.

Esta característica forma parte esencial de la frontera funcional del caso.

### 2.2. Autonomía funcional

`CU-005` constituye un objetivo funcional independiente de:

* recuperar autónomamente las propias credenciales;
* cambiar las propias credenciales;
* autenticarse;
* autorizar una operación;
* modificar Roles o Permisos;
* bloquear o desbloquear un `Usuario`;
* habilitar, deshabilitar o rehabilitar un `Usuario`;
* y modificar cualquier otro aspecto del Estado funcional del `Usuario`.

La existencia de una relación temporal con otros comportamientos no deberá utilizarse para fusionarlos en un único caso de uso.

### 2.3. Resultado funcional

El caso deberá permitir determinar un Resultado funcional suficientemente fiable de la actuación.

Un restablecimiento satisfactorio deberá implicar que las credenciales o evidencias sustitutorias provisionales necesarias han quedado establecidas, sustituidas o habilitadas conforme a las condiciones funcionales aplicables.

La mera solicitud del restablecimiento:

**no equivale a restablecimiento realizado.**

Del mismo modo:

**autorización para intentar el restablecimiento**

no equivale necesariamente a:

**restablecimiento completado.**

Cuando el Sistema no pueda determinar de forma suficientemente fiable el estado efectivo de la actuación, no deberá declarar artificialmente un Resultado satisfactorio.

---

## 3. Alcance

### 3.1. Incluido en el caso de uso

`CU-005` comprende funcionalmente:

* iniciar una solicitud administrativa de restablecimiento;
* identificar al `Usuario` cuya identidad de acceso resultará afectada;
* comprobar que el actor actúa bajo el contexto correspondiente a `Administrador del Sistema`;
* comprobar que dispone de autorización efectiva suficiente;
* determinar si existe una causa funcional que permita realizar la actuación;
* determinar las condiciones funcionales aplicables al restablecimiento;
* establecer, sustituir o habilitar credenciales o evidencias sustitutorias;
* atribuirles carácter provisional;
* impedir que el procedimiento requiera consultar o conocer la credencial anterior;
* determinar el Resultado efectivo de la actuación;
* conservar la trazabilidad exigible;
* tratar las incidencias que impidan determinar o completar correctamente el restablecimiento;
* y permitir que el `Usuario` sea informado de forma suficientemente segura de las condiciones necesarias para recuperar el acceso.

### 3.2. Fuera del alcance

Quedan fuera de `CU-005`:

* recuperar autónomamente las credenciales propias;
* cambiar las propias credenciales del actor;
* realizar en nombre del `Usuario` el cambio posterior de sus credenciales provisionales;
* iniciar sesión como objetivo propio del caso;
* establecer automáticamente un contexto autenticado para el `Usuario`;
* consultar o revelar la credencial anterior;
* modificar automáticamente el Estado funcional del `Usuario`;
* bloquear o desbloquear al `Usuario`;
* habilitar, deshabilitar o rehabilitar al `Usuario`;
* modificar `Rol`;
* modificar `Permiso`;
* modificar `UsuarioRol`;
* modificar `PermisoRol`;
* conceder automáticamente autorización para otras operaciones protegidas;
* definir algoritmos criptográficos;
* definir formatos físicos de contraseña o credencial;
* definir tokens, códigos temporales o mecanismos equivalentes;
* determinar canales técnicos concretos de comunicación;
* determinar mecanismos concretos de persistencia;
* definir componentes de interfaz;
* definir servicios técnicos;
* definir endpoints;
* ni anticipar otras decisiones de arquitectura o implementación.

### 3.3. Diferencia respecto de la recuperación autónoma

`CU-003 — Recuperar credenciales`

representa el objetivo del propio `Usuario` que necesita recuperar la capacidad necesaria para autenticarse cuando no puede utilizar normalmente sus credenciales o evidencias.

`CU-005 — Restablecer administrativamente credenciales`

representa una actuación administrativa sobre las credenciales de:

`otro Usuario`

realizada por:

`Administrador del Sistema`.

Por tanto:

**recuperación autónoma**

no equivale a:

**restablecimiento administrativo**.

`Administrador del Sistema` no deberá incorporarse como actor secundario de `CU-003` únicamente para representar `CU-005`.

### 3.4. Diferencia respecto del cambio de credenciales

`CU-004 — Cambiar credenciales`

permite que un `Usuario` sustituya sus propias credenciales cuando se encuentre legitimado para realizar el cambio conforme al mecanismo aplicable.

`CU-005` permite que un `Administrador del Sistema` establezca administrativamente credenciales o evidencias sustitutorias provisionales para otro `Usuario`.

Después de un restablecimiento satisfactorio, el `Usuario` deberá sustituir las credenciales provisionales mediante:

`CU-004 — Cambiar credenciales`.

Por tanto:

**restablecer administrativamente credenciales**

no equivale a:

**cambiar las propias credenciales**.

La posible secuencia:

`CU-005 — Restablecer administrativamente credenciales`

→ utilización de las condiciones provisionales necesarias

→ `CU-004 — Cambiar credenciales`

no establece por sí misma una relación UML `<<include>>` o `<<extend>>`.

### 3.5. Independencia respecto de la gestión del Estado

El restablecimiento administrativo de credenciales no deberá utilizarse como mecanismo indirecto para modificar el Estado funcional del `Usuario`.

En particular, un restablecimiento satisfactorio no deberá implicar automáticamente que el `Usuario`:

* quede desbloqueado;
* quede habilitado;
* quede rehabilitado;
* cambie de Estado;
* adquiera Roles;
* pierda Roles;
* adquiera Permisos;
* ni pierda Permisos.

Cuando cualquiera de estos objetivos resulte necesario deberá corresponder al comportamiento funcional responsable.

### 3.6. Independencia tecnológica

`CU-005` no presupone que las credenciales consistan necesariamente en una contraseña.

Tampoco deberá presuponer universalmente:

* correo electrónico;
* teléfono;
* SMS;
* código temporal;
* enlace;
* token;
* dispositivo concreto;
* servicio externo;
* aplicación concreta;
* canal concreto;
* ni tecnología específica.

Las decisiones sobre mecanismos concretos deberán corresponder posteriormente a las fuentes responsables de arquitectura, diseño e implementación.

El caso de uso deberá mantenerse válido aunque cambien dichas decisiones técnicas.

---

## 4. Actores

### 4.1. Actor principal

El actor principal es:

`Administrador del Sistema`

El `Administrador del Sistema` persigue el objetivo de restablecer las credenciales o evidencias de autenticación de:

`otro Usuario`

cuando:

* exista una causa funcional que justifique la actuación;
* disponga de autorización efectiva suficiente;
* y actúe bajo el contexto de autorización correspondiente a `Administrador del Sistema`.

La condición de `Administrador del Sistema` no deberá interpretarse únicamente como una denominación de la persona física.

La actuación deberá realizarse bajo el contexto funcional y de autorización correspondiente a dicho actor.

Cuando una misma persona física disponga simultáneamente de capacidades de:

* `Gestor`;
* y `Administrador del Sistema`,

deberá actuar como:

`Administrador del Sistema`

para realizar este caso de uso.

Por tanto:

**misma persona física no equivale a mismo actor funcional ni a mismo contexto de autorización.**

### 4.2. Actores secundarios

Se identifica como actor secundario:

`Usuario`

cuando participa como destinatario de la comunicación derivada del restablecimiento de sus credenciales.

En este contexto deberán mantenerse diferenciadas sus funciones:

`Administrador del Sistema`

→ actor principal que inicia y realiza administrativamente la actuación.

`Usuario`

→ actor secundario cuyas credenciales resultan afectadas y que recibe, cuando proceda, la información necesaria para recuperar el acceso y sustituir posteriormente las credenciales provisionales.

La participación de `Usuario` como actor secundario no implica que:

* inicie el restablecimiento;
* autorice la actuación;
* determine su causa;
* determine el Resultado;
* ni realice dentro de `CU-005` el cambio posterior de las credenciales provisionales.

Dicho cambio posterior corresponde a:

`CU-004 — Cambiar credenciales`.

Deberá reutilizarse el actor UML existente:

`Usuario`

sin crear un actor independiente denominado:

* `Usuario afectado`;
* `Usuario restablecido`;
* `Usuario con credenciales provisionales`;
* ni equivalente.

La comunicación posterior podrá requerir además interacción con agentes o sistemas externos cuando el mecanismo concreto de comunicación así lo determine.

Dichos agentes solo deberán incorporarse como actores secundarios adicionales cuando:

* sean realmente externos a la frontera del Sistema;
* exista una interacción funcional relevante con ellos;
* y su participación haya sido suficientemente definida por las fuentes responsables.

No deberán incorporarse como actores UML:

* `Sistema`;
* `Auditoria`;
* `Notificacion`;
* mecanismos internos de autenticación;
* mecanismos internos de gestión de credenciales;
* repositorios;
* servicios;
* bases de datos;
* componentes internos;
* ni mecanismos internos de comunicación.

---

## 5. Disparador

El caso de uso comienza cuando un:

`Administrador del Sistema`

solicita restablecer administrativamente las credenciales o evidencias de autenticación de otro `Usuario`.

La solicitud deberá estar asociada a una causa funcional que justifique la actuación.

El inicio de la solicitud no implica por sí mismo que:

* el `Usuario` indicado exista;
* la identidad de acceso haya sido identificada correctamente;
* el actor disponga de autorización suficiente;
* la causa resulte válida o suficiente;
* el restablecimiento pueda completarse;
* las nuevas credenciales hayan sido establecidas;
* la comunicación al `Usuario` pueda realizarse de forma segura;
* ni el Resultado sea satisfactorio.

Por tanto:

**solicitud de restablecimiento**

no equivale a:

**restablecimiento realizado**.

---

## 6. Precondiciones

### 6.1. Existencia de una capacidad funcional de restablecimiento

Deberá encontrarse disponible una capacidad funcional que permita al `Administrador del Sistema` solicitar el restablecimiento administrativo de credenciales.

La existencia de dicha capacidad no presupone que cualquier solicitud concreta resulte autorizada o funcionalmente válida.

### 6.2. Contexto de autorización del actor

El actor deberá actuar bajo el contexto correspondiente a:

`Administrador del Sistema`.

No será suficiente que la misma persona física disponga también de otras capacidades dentro del Sistema.

En particular:

`Gestor`

no dispondrá de esta capacidad mientras actúe únicamente bajo su contexto ordinario de autorización.

### 6.3. Autorización efectiva suficiente

El `Administrador del Sistema` deberá disponer de autorización efectiva suficiente para actuar sobre el `Usuario` afectado.

La mera identificación del actor como `Administrador del Sistema` no deberá sustituir la comprobación de autorización aplicable a la actuación concreta.

### 6.4. Existencia de una causa funcional

Deberá existir una causa funcional que justifique el restablecimiento administrativo.

`CU-005` no establece un catálogo cerrado de causas.

La causa deberá proceder de:

* reglas vigentes;
* requisitos;
* condiciones funcionales;
* incidencias;
* decisiones administrativas permitidas;
* u otra fuente responsable aplicable.

Cuando la causa o justificación deba conservarse para interpretar posteriormente la actuación, deberá formar parte de la trazabilidad correspondiente.

### 6.5. Identificación del `Usuario` afectado

El Sistema deberá poder identificar inequívocamente al `Usuario` cuya identidad de acceso resulta afectada.

La identificación deberá ser suficiente para evitar que el restablecimiento pueda aplicarse accidentalmente a otro `Usuario`.

La identificación del `Usuario` no implica por sí sola:

* que el restablecimiento esté autorizado;
* que la causa sea suficiente;
* ni que la actuación pueda completarse.

### 6.6. Independencia respecto de la credencial anterior

No será precondición conocer:

* contraseña anterior;
* credencial anterior;
* secreto anterior;
* evidencia anterior;
* ni mecanismo equivalente utilizado previamente por el `Usuario`.

El procedimiento no deberá exigir consultar ni revelar la credencial anterior.

### 6.7. Condiciones funcionales aplicables

Antes de aplicar el restablecimiento deberán poder determinarse suficientemente:

* el mecanismo funcional de credenciales aplicable;
* las condiciones necesarias para establecer credenciales o evidencias sustitutorias;
* las condiciones que determinan su carácter provisional;
* y las condiciones mínimas necesarias para conservar la seguridad y trazabilidad de la actuación.

Estas condiciones no deberán anticipar necesariamente:

* algoritmos;
* formatos físicos;
* tecnologías;
* canales;
* protocolos;
* ni mecanismos concretos de persistencia.

### 6.8. Comunicación posterior

La disponibilidad previa de un canal concreto de comunicación no se establece como precondición universal para iniciar `CU-005`.

Sin embargo, cuando el restablecimiento requiera entregar al `Usuario` información sensible necesaria para utilizar las credenciales provisionales o recuperar el acceso:

* deberá existir un mecanismo suficientemente seguro para realizar dicha entrega;
* o la entrega deberá quedar pendiente, utilizar otro mecanismo permitido o recibir el tratamiento de incidencia correspondiente.

La existencia de:

* `Email`;
* `Telefono`;
* dirección;
* `PreferenciaComunicacion`;
* u otro dato de contacto

no implica por sí sola que dicho medio sea adecuado o esté autorizado para comunicar información sensible de acceso.

---

## 7. Flujo principal

1. El `Administrador del Sistema` solicita restablecer administrativamente las credenciales de otro `Usuario`.

2. El Sistema obtiene la identificación funcional necesaria del `Usuario` afectado.

3. El Sistema comprueba que el actor actúa bajo el contexto correspondiente a `Administrador del Sistema`.

4. El Sistema comprueba que el actor dispone de autorización efectiva suficiente para realizar el restablecimiento sobre el `Usuario` afectado.

5. El Sistema determina que existe una causa funcional que permite justificar la actuación.

6. El Sistema determina las condiciones funcionales aplicables al restablecimiento y al mecanismo de credenciales correspondiente.

7. El Sistema establece, sustituye o habilita las credenciales o evidencias sustitutorias necesarias sin requerir conocer ni revelar la credencial anterior.

8. El Sistema atribuye a las credenciales o evidencias resultantes carácter provisional.

9. El Sistema determina el estado efectivo del restablecimiento.

10. Cuando pueda confirmarse que el restablecimiento se ha realizado satisfactoriamente, el Sistema conserva el Resultado funcional correspondiente.

11. El Sistema conserva la trazabilidad exigible de la actuación, incluyendo cuando corresponda:
    * `Administrador del Sistema` actor;
    * `Usuario` afectado;
    * tipo de actuación;
    * Resultado;
    * momento;
    * origen;
    * causa o justificación;
    * y demás información necesaria para reconstruir posteriormente la actuación,

    sin conservar innecesariamente credenciales o secretos.

12. El Sistema determina las condiciones necesarias para informar al `Usuario` del restablecimiento y de la recuperación posterior del acceso.

13. Cuando la comunicación resulte procedente, el Sistema informa al `Usuario`, mediante un mecanismo funcionalmente adecuado, de:
    * que se ha producido el restablecimiento;
    * la forma necesaria para recuperar el acceso;
    * el carácter provisional de las nuevas credenciales o evidencias;
    * y la obligación de sustituirlas por credenciales propias.

14. El caso finaliza con un Resultado de restablecimiento suficientemente determinado y con la actuación sometida a la trazabilidad correspondiente.

---

## 8. Flujos alternativos

### A1. Actor sin contexto de `Administrador del Sistema`

Se origina en el paso 3 del flujo principal.

1. El Sistema determina que el actor no está actuando bajo el contexto correspondiente a `Administrador del Sistema`.
2. El Sistema no permite continuar hacia la aplicación del restablecimiento.
3. No deberán establecerse, sustituirse ni habilitarse nuevas credenciales como consecuencia de la solicitud.
4. El Sistema conserva la trazabilidad que resulte exigible para la actuación no realizada.
5. El caso finaliza con:

`Restablecimiento no realizado`.

La posible circunstancia de que la misma persona física disponga de otras capacidades, incluido `Gestor`, no modifica este Resultado.

---

### A2. Autorización insuficiente

Se origina en el paso 4 del flujo principal.

1. El Sistema determina que el `Administrador del Sistema` no dispone de autorización efectiva suficiente para realizar el restablecimiento sobre el `Usuario` afectado.
2. El Sistema rechaza la continuación de la actuación.
3. No deberán establecerse, sustituirse ni habilitarse nuevas credenciales como consecuencia de esta solicitud.
4. El Sistema conserva la trazabilidad que resulte exigible.
5. El caso finaliza con:

`Restablecimiento no realizado`.

La identificación funcional del actor como:

`Administrador del Sistema`

no sustituye la comprobación de autorización aplicable a la actuación concreta.

---

### A3. Causa funcional insuficiente o no aplicable

Se origina en el paso 5 del flujo principal.

1. El Sistema determina que no existe una causa funcional suficiente o aplicable que permita justificar el restablecimiento.
2. El Sistema no continúa hacia la modificación de las credenciales.
3. No deberán considerarse establecidas nuevas credenciales por el mero hecho de haberse iniciado la solicitud.
4. El Sistema conserva la trazabilidad que resulte exigible de la actuación.
5. El caso finaliza con:

`Restablecimiento no realizado`.

`CU-005` no establece un catálogo cerrado de causas.

La validez de la causa deberá depender de las fuentes responsables aplicables.

---

### A4. No puede identificarse inequívocamente al `Usuario`

Se origina en el paso 2 del flujo principal.

1. El Sistema no puede determinar de forma suficientemente fiable qué `Usuario` debe resultar afectado por la actuación.
2. El Sistema no deberá continuar hacia el establecimiento, sustitución o habilitación de credenciales.
3. No deberá aplicarse el restablecimiento sobre una identidad aproximada, alternativa o inferida únicamente para completar la solicitud.
4. El Sistema conserva la trazabilidad que resulte exigible.
5. El caso finaliza con:

`Restablecimiento no realizado`.

---

### A5. Las condiciones funcionales no permiten realizar el restablecimiento

Se origina en el paso 6 del flujo principal.

1. El Sistema determina que las condiciones aplicables al mecanismo de credenciales no permiten completar de forma válida el restablecimiento solicitado.
2. No se realiza una modificación efectiva de las credenciales.
3. El Sistema conserva el Resultado y la trazabilidad que correspondan.
4. Cuando la causa requiera tratamiento adicional, se aplicarán las reglas de incidencia o comunicación correspondientes.
5. El caso finaliza con:

`Restablecimiento no realizado`.

La imposibilidad de completar el procedimiento no autoriza a reducir las condiciones de seguridad para obtener artificialmente un Resultado satisfactorio.

---

### A6. Restablecimiento intentado pero no realizado

Se origina después del paso 7 del flujo principal.

1. El Sistema intenta establecer, sustituir o habilitar las credenciales o evidencias sustitutorias.
2. Puede determinarse de forma suficientemente fiable que la modificación no se ha realizado.
3. Las credenciales anteriores no deberán considerarse sustituidas únicamente por haberse iniciado el procedimiento.
4. No deberán considerarse existentes unas nuevas credenciales provisionales que no llegaron a establecerse.
5. El Sistema conserva:

`Restablecimiento no realizado`

como Resultado funcional.
6. Se conserva la trazabilidad exigible.
7. Cuando corresponda, se informa de la imposibilidad de completar la actuación sin exponer información sensible.
8. El caso finaliza.

---

### A7. Resultado inicialmente indeterminado

Se origina después del intento de establecimiento de las credenciales cuando un fallo, interrupción o situación equivalente impide determinar de forma suficientemente fiable si la modificación llegó a producirse.

1. El Sistema no puede determinar inicialmente si las credenciales o evidencias sustitutorias fueron efectivamente establecidas, sustituidas o habilitadas.
2. El Resultado se considera:

`Resultado inicialmente indeterminado`.

3. El Sistema no comunica un Resultado satisfactorio sin evidencia suficiente.
4. El Sistema no repite automáticamente el restablecimiento mientras exista posibilidad de que la actuación anterior ya haya producido una modificación efectiva.
5. El Sistema intenta determinar, cuando resulte posible, el estado efectivo de las credenciales.
6. Se conserva la trazabilidad de la situación y se aplica el tratamiento de incidencia que corresponda.
7. Si posteriormente se determina:

`[restablecimiento realizado]`

se continúa por A7.1.

8. Si posteriormente se determina:

`[restablecimiento no realizado]`

se continúa por A7.2.

9. Si el estado continúa sin poder determinarse:

`[estado sigue indeterminado]`

se continúa por A7.3.

#### A7.1. Estado posteriormente determinado como realizado

1. El Sistema confirma que las credenciales o evidencias sustitutorias fueron efectivamente establecidas.
2. El Resultado funcional pasa a ser:

`Restablecimiento realizado`.

3. Las credenciales resultantes conservan su carácter provisional.
4. El Sistema no repite la aplicación del restablecimiento.
5. Se conserva la trazabilidad correspondiente.
6. Se continúa hacia el tratamiento de la comunicación previsto desde el paso 12 del flujo principal.

#### A7.2. Estado posteriormente determinado como no realizado

1. El Sistema confirma que las credenciales o evidencias sustitutorias no llegaron a establecerse.
2. El Resultado funcional pasa a ser:

`Restablecimiento no realizado`.

3. No deberán considerarse existentes nuevas credenciales provisionales como consecuencia de dicho intento.
4. Se conserva la trazabilidad correspondiente.
5. El caso finaliza.

La existencia de una nueva solicitud posterior deberá constituir una nueva actuación sometida nuevamente a las condiciones funcionales y de autorización correspondientes.

#### A7.3. Estado continúa indeterminado

1. El Sistema continúa sin disponer de evidencia suficiente para determinar si el restablecimiento se realizó.
2. No deberá declarar artificialmente:
    * `Restablecimiento realizado`;
    * ni `Restablecimiento no realizado`.
3. No deberá repetirse automáticamente la modificación.
4. Se conserva la trazabilidad disponible.
5. Se mantiene el tratamiento de incidencia o seguimiento que corresponda.
6. El caso finaliza sin un Resultado definitivo mientras el estado efectivo permanezca indeterminado.

---

### A8. Restablecimiento realizado pero comunicación no completada

Se origina después de haberse determinado:

`Restablecimiento realizado`

cuando la información necesaria para que el `Usuario` utilice las condiciones provisionales de acceso no puede entregarse de forma suficientemente segura.

1. El Sistema conserva:

`Restablecimiento realizado`

como Resultado efectivo de la actuación sobre las credenciales.

2. El Sistema determina que la comunicación sensible no puede completarse mediante un mecanismo suficientemente seguro.
3. La información sensible no deberá exponerse mediante un canal inadecuado únicamente para completar la comunicación.
4. El Resultado de la comunicación se conserva separadamente como:
    * no realizada;
    * pendiente;
    * no confirmada;
    * o el Resultado que corresponda conforme a las fuentes responsables.
5. La situación recibe el tratamiento alternativo, pendiente o de incidencia correspondiente.
6. Las credenciales provisionales ya establecidas no deberán considerarse inexistentes únicamente porque la comunicación no haya podido completarse.
7. La eventual actuación posterior sobre dichas credenciales deberá depender de las reglas responsables.
8. El caso finaliza conservando diferenciados:
    * el Resultado del restablecimiento;
    * y el Resultado de la comunicación.

---

### A9. Mecanismo alternativo de comunicación permitido

Se origina en el paso 12 o 13 del flujo principal cuando el mecanismo inicialmente considerado no resulta adecuado pero existe otro mecanismo permitido que satisface las condiciones aplicables.

1. El Sistema determina que el mecanismo inicialmente disponible no resulta adecuado para comunicar la información necesaria.
2. Se determina otro mecanismo funcionalmente permitido y suficientemente seguro.
3. El Sistema utiliza dicho mecanismo para realizar la comunicación.
4. Se conserva el Resultado efectivo de la comunicación.
5. El Resultado del restablecimiento no se recalcula ni modifica únicamente por haberse utilizado un mecanismo de comunicación alternativo.
6. El caso continúa hasta su finalización normal.

---

## 9. Excepciones

### E1. Fallo durante la comprobación de autorización

Cuando un fallo del Sistema impida determinar de forma fiable si el actor dispone de autorización suficiente:

* no deberá continuarse hacia una modificación efectiva de las credenciales;
* no deberá presumirse autorización;
* deberá conservarse la trazabilidad disponible;
* y deberá aplicarse el tratamiento de incidencia correspondiente.

Si no se ha producido ninguna modificación efectiva, el caso finalizará sin restablecimiento realizado.

---

### E2. Fallo antes de intentar modificar las credenciales

Cuando un fallo o interrupción se produzca antes de iniciar cualquier actuación capaz de establecer, sustituir o habilitar nuevas credenciales:

* no deberán considerarse modificadas las credenciales;
* no deberán considerarse existentes nuevas credenciales provisionales;
* se conservará la trazabilidad que resulte posible;
* y el caso finalizará como:

`Restablecimiento no realizado`.

---

### E3. Fallo durante o después de una posible modificación efectiva

Cuando un fallo o interrupción se produzca en un punto en el que ya no pueda garantizarse que las credenciales no hayan sido modificadas:

* no deberá suponerse que el restablecimiento se realizó;
* tampoco deberá suponerse que no se realizó;
* no deberá repetirse automáticamente la actuación;
* deberá intentarse determinar el estado efectivo;
* y deberá aplicarse el tratamiento definido para:

`Resultado inicialmente indeterminado`.

Esta excepción converge con:

`A7 — Resultado inicialmente indeterminado`.

---

### E4. Fallo de trazabilidad

Cuando la conservación de la trazabilidad exigible no pueda completarse normalmente:

* la incidencia deberá tratarse conforme a las reglas de auditoría, trazabilidad e incidencias aplicables;
* no deberá ocultarse la existencia de una posible modificación efectiva de credenciales;
* no deberá modificarse artificialmente el estado real de las credenciales para hacerlo coincidir con el estado de la trazabilidad;
* y el Resultado funcional deberá mantenerse diferenciado del Resultado del mecanismo de trazabilidad.

Cuando la imposibilidad de conservar la trazabilidad afecte a las condiciones necesarias para considerar válida o suficientemente controlada la actuación, deberá aplicarse la regla responsable correspondiente.

`CU-005` no determina por sí mismo una estrategia técnica de recuperación del mecanismo de trazabilidad.

---

### E5. Fallo de comunicación

Cuando un fallo impida completar la comunicación al `Usuario`:

* deberá conservarse separadamente el Resultado real de la comunicación;
* no deberá alterarse automáticamente el Resultado efectivo del restablecimiento;
* no deberá exponerse información sensible para sortear el fallo;
* y deberá aplicarse el tratamiento pendiente, alternativo o de incidencia correspondiente.

Por tanto:

**fallo de comunicación**

no equivale automáticamente a:

**fallo del restablecimiento**.

---

### E6. Interrupción general del procedimiento

Cuando el procedimiento sea interrumpido por una causa no contemplada específicamente:

1. deberá determinarse en qué punto funcional se produjo la interrupción;
2. deberá establecerse si todavía puede garantizarse que las credenciales no fueron modificadas;
3. cuando pueda garantizarse que no hubo modificación, el Resultado será:

`Restablecimiento no realizado`;

4. cuando exista posibilidad de modificación efectiva pero no pueda determinarse su estado, deberá utilizarse:

`Resultado inicialmente indeterminado`;

5. nunca deberá inferirse un Resultado satisfactorio únicamente porque el procedimiento hubiera alcanzado un paso avanzado;
6. deberá conservarse la trazabilidad disponible;
7. y deberá aplicarse el tratamiento de incidencia correspondiente.

---

## 10. Postcondiciones

### 10.1. En caso de éxito

Cuando el Resultado sea:

`Restablecimiento realizado`

deberá quedar garantizado funcionalmente que:

* las credenciales o evidencias sustitutorias correspondientes al `Usuario` afectado han sido efectivamente establecidas, sustituidas o habilitadas;
* dichas credenciales o evidencias tienen carácter provisional;
* la credencial anterior no ha tenido que ser consultada ni revelada para realizar la actuación;
* el `Usuario` deberá sustituir posteriormente las credenciales provisionales mediante `CU-004 — Cambiar credenciales`;
* las credenciales provisionales no deberán considerarse automáticamente credenciales ordinarias definitivas;
* el Resultado efectivo del restablecimiento deberá quedar suficientemente determinado;
* la actuación deberá disponer de la trazabilidad exigible;
* y el Resultado del restablecimiento deberá mantenerse diferenciado del Resultado de cualquier comunicación posterior.

Un restablecimiento satisfactorio no deberá implicar automáticamente:

* autenticación satisfactoria del `Usuario`;
* establecimiento de un contexto autenticado;
* modificación del Estado funcional del `Usuario`;
* desbloqueo;
* habilitación;
* rehabilitación;
* modificación de `UsuarioRol`;
* modificación de `Rol`;
* modificación de `PermisoRol`;
* modificación de `Permiso`;
* ni concesión de autorización para otras operaciones protegidas.

### 10.2. En caso de restablecimiento no realizado

Cuando el Resultado sea:

`Restablecimiento no realizado`

deberá quedar garantizado, cuando pueda determinarse de forma suficientemente fiable, que:

* no se consideran establecidas nuevas credenciales provisionales como consecuencia de la actuación;
* no deberá declararse que el `Usuario` dispone de unas nuevas credenciales derivadas de dicho intento;
* no deberá considerarse completado el restablecimiento por el mero hecho de haberse iniciado o autorizado;
* deberá conservarse la trazabilidad exigible de la actuación no realizada;
* y deberá preservarse cualquier estado funcional ajeno a las credenciales que `CU-005` no esté autorizado a modificar.

La finalización sin restablecimiento no deberá provocar automáticamente:

* bloqueo;
* desbloqueo;
* habilitación;
* deshabilitación;
* rehabilitación;
* modificación de Roles;
* modificación de Permisos;
* ni otra alteración del Estado funcional del `Usuario`.

### 10.3. En caso de Resultado inicialmente indeterminado

Cuando no pueda determinarse de forma suficientemente fiable si el restablecimiento se realizó:

* no deberá comunicarse un Resultado satisfactorio sin evidencia suficiente;
* tampoco deberá declararse definitivamente que el restablecimiento no se produjo mientras exista posibilidad de una modificación efectiva;
* no deberá repetirse automáticamente la actuación;
* deberá conservarse la trazabilidad disponible;
* deberá intentarse determinar posteriormente el estado efectivo cuando resulte posible;
* y deberá aplicarse el tratamiento de incidencia correspondiente.

Mientras continúe el estado indeterminado:

**credenciales posiblemente modificadas**

no equivale a:

**credenciales confirmadas como modificadas**.

Y tampoco equivale a:

**credenciales confirmadas como no modificadas**.

### 10.4. Estado de la comunicación

El Resultado de la comunicación al `Usuario` deberá mantenerse separado del Resultado del restablecimiento.

Podrá existir, entre otras situaciones funcionalmente válidas:

`Restablecimiento realizado`

con:

`comunicación satisfactoriamente entregada`

o con:

`comunicación no realizada, pendiente o no confirmada`.

La segunda situación no deberá transformar automáticamente el Resultado del restablecimiento en:

`Restablecimiento no realizado`.

Cuando la información sensible necesaria no haya podido entregarse de forma suficientemente segura:

* no deberá exponerse mediante un mecanismo inadecuado;
* deberá conservarse el Resultado real de la comunicación;
* deberá aplicarse el tratamiento pendiente, alternativo o de incidencia correspondiente;
* y cualquier actuación posterior sobre las credenciales provisionales deberá depender de las fuentes responsables.

### 10.5. Sustitución posterior de credenciales provisionales

La realización satisfactoria de `CU-005` no completa el ciclo ordinario de las credenciales del `Usuario`.

Las credenciales provisionales deberán ser sustituidas posteriormente por el propio `Usuario` mediante:

`CU-004 — Cambiar credenciales`.

Únicamente cuando dicho cambio posterior se complete satisfactoriamente podrán las credenciales provisionales anteriores dejar de resultar utilizables conforme al mecanismo aplicable.

Esta postcondición establece una consecuencia funcional posterior.

No implica por sí misma una relación UML:

* `<<include>>`;
* `<<extend>>`;
* ni generalización

entre `CU-005` y `CU-004`.

---

## 11. Reglas de negocio relacionadas

### 11.1. Regla principal

La regla de negocio principal de `CU-005` es:

`RN-SEG-013 — Restablecimiento administrativo de credenciales`.

Esta regla determina especialmente:

* que el restablecimiento de las credenciales de otro `Usuario` queda reservado al `Administrador del Sistema`;
* que el actor debe actuar bajo el contexto de autorización correspondiente;
* que debe disponer de autorización efectiva suficiente;
* que no deberá ser necesario conocer ni revelar la credencial anterior;
* que las credenciales o evidencias sustitutorias resultantes tendrán carácter provisional;
* que deberán ser sustituidas posteriormente por el propio `Usuario`;
* que deberá conservarse trazabilidad reforzada;
* que deberá poder determinarse el estado efectivo del restablecimiento;
* que deberá diferenciarse entre:
    * restablecimiento realizado;
    * restablecimiento no realizado;
    * y Resultado inicialmente indeterminado;
* que una actuación potencialmente ya aplicada no deberá repetirse automáticamente cuando su estado efectivo continúe indeterminado;
* y que el Resultado del restablecimiento deberá mantenerse diferenciado del Resultado de la comunicación al `Usuario`.

`CU-005` aplica estas condiciones sin sustituir a `RN-SEG-013` como fuente canónica.

### 11.2. `RN-SEG-001 — Usuario autorizado mediante Rol`

`RN-SEG-001` resulta aplicable porque el restablecimiento administrativo constituye una operación protegida.

La capacidad del:

`Administrador del Sistema`

para realizar la actuación deberá depender de los Roles y Permisos aplicables.

La mera existencia de un `Usuario` o la denominación funcional del actor no deberá interpretarse por sí sola como autorización suficiente.

Por tanto:

**actor identificado como Administrador del Sistema**

no equivale automáticamente a:

**actor autorizado para realizar el restablecimiento concreto**.

### 11.3. Reglas de seguridad relacionadas

También resultan relacionadas, cuando correspondan:

* `RN-SEG-006`;
* `RN-SEG-007`;
* `RN-SEG-008`;
* `RN-SEG-011`;
* `RN-SEG-012`.

Estas reglas deberán intervenir únicamente en aquello que pertenezca realmente a su responsabilidad.

En particular:

* las reglas de autenticación no convierten `CU-005` en un inicio de sesión;
* las reglas de recuperación no convierten `CU-005` en `CU-003`;
* y las reglas de cambio de credenciales no incorporan `CU-004` dentro del flujo propio de `CU-005`.

`RN-SEG-012` resulta especialmente relevante para la obligación posterior del `Usuario` de sustituir las credenciales provisionales establecidas mediante el restablecimiento.

### 11.4. Reglas de comunicación

Cuando deba comunicarse al `Usuario` información derivada del restablecimiento serán especialmente aplicables:

* `RN-NOT-001 — Notificacion vinculada a su origen`;
* `RN-NOT-002 — Destinatarios mediante NotificacionDestinatario`;
* `RN-NOT-003 — Selección del canal efectivo`;
* `RN-NOT-005 — Resultado individual de la comunicación`;
* y las demás reglas de comunicación que resulten aplicables.

Deberán mantenerse diferenciados:

* hecho que origina la comunicación;
* destinatario;
* canal técnicamente disponible;
* dato de contacto existente;
* canal autorizado;
* canal adecuado para información sensible;
* canal efectivo;
* intento de comunicación;
* y Resultado de comunicación.

La mera existencia de:

* `Email`;
* `Telefono`;
* `PreferenciaComunicacion`;
* dirección;
* u otro dato de contacto

no implica por sí sola autorización ni adecuación para transmitir información sensible relacionada con las credenciales.

### 11.5. Regla de auditoría

Resulta especialmente aplicable:

`RN-AUD-003 — Auditoría de acciones relevantes`.

El restablecimiento administrativo de credenciales constituye una actuación funcional y de seguridad cuya relevancia justifica su registro mediante `Auditoria` conforme a las condiciones aplicables.

La existencia de un registro de `Auditoria` no deberá sustituir:

* el estado efectivo de las credenciales;
* el Resultado funcional;
* la trazabilidad propia de la actuación;
* ni la información funcional necesaria para interpretar posteriormente el restablecimiento.

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisito principal

El requisito funcional principal es:

`RF-SEG-007 — Restablecer administrativamente credenciales`.

`CU-005` desarrolla funcionalmente este requisito al representar la interacción mediante la que un:

`Administrador del Sistema`

puede restablecer las credenciales de otro `Usuario` cuando:

* disponga de autorización suficiente;
* exista una causa funcional que lo justifique;
* y se satisfagan las condiciones aplicables.

El caso cubre especialmente las capacidades relativas a:

* identificación inequívoca del `Usuario` afectado;
* comprobación del contexto de autorización;
* independencia respecto del conocimiento de la credencial anterior;
* establecimiento de credenciales o evidencias sustitutorias;
* carácter provisional;
* determinación del Resultado efectivo;
* tratamiento del estado inicialmente indeterminado;
* prohibición de repetir automáticamente una actuación potencialmente ya aplicada;
* trazabilidad;
* y comunicación segura posterior.

### 12.2. `RF-SEG-006 — Cambiar credenciales`

`RF-SEG-006` constituye un requisito relacionado, no el requisito principal de `CU-005`.

Su relación se produce porque las credenciales provisionales establecidas mediante un restablecimiento administrativo deberán ser sustituidas posteriormente por el propio `Usuario`.

Dicha sustitución corresponde a:

`CU-004 — Cambiar credenciales`.

Por tanto:

`RF-SEG-007`

→ establece administrativamente credenciales provisionales.

`RF-SEG-006`

→ permite al propio `Usuario` sustituir posteriormente dichas credenciales.

La existencia de esta relación no fusiona ambos requisitos ni ambos casos de uso.

### 12.3. Requisitos transversales

También deberán considerarse, cuando resulten aplicables, los requisitos funcionales vigentes relativos a:

* autorización;
* trazabilidad;
* Auditoria;
* comunicación;
* incidencias;
* y seguridad.

Su aplicación deberá conservar siempre la frontera funcional de `CU-005`.

---

## 13. Procesos relacionados

### 13.1. Proceso principal

Actualmente no se identifica un `PRC-NNN` cuyo objetivo principal sea:

`Restablecer administrativamente credenciales`.

Por tanto:

**Proceso principal: No identificado actualmente.**

La ausencia de un proceso específico no invalida `CU-005`.

Los procesos y los casos de uso representan perspectivas documentales distintas y no existe una obligación de correspondencia:

`1 PRC = 1 CU`.

### 13.2. `PRC-016 — Gestionar asignaciones de seguridad`

`PRC-016` constituye un proceso transversal relacionado con `CU-005`.

Su responsabilidad comprende la gestión de las asignaciones de seguridad y la determinación de la autorización efectiva derivada de:

* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones de seguridad aplicables.

En `CU-005`, dicha responsabilidad resulta relevante para determinar si el:

`Administrador del Sistema`

dispone de autorización efectiva suficiente para realizar el restablecimiento.

Sin embargo:

`PRC-016`

no deberá determinar por sí mismo:

* si existe una causa funcional suficiente;
* si el `Usuario` afectado es el correcto;
* si el restablecimiento resulta funcionalmente válido;
* qué Resultado obtiene la actuación;
* ni si las credenciales fueron efectivamente restablecidas.

Por tanto:

**autorización positiva**

no equivale a:

**restablecimiento funcionalmente válido**.

`CU-005` conserva la responsabilidad sobre la actuación funcional de restablecimiento.

### 13.3. `PRC-014 — Gestionar una comunicación`

`PRC-014` constituye un proceso transversal relacionado cuando `CU-005` origine una necesidad de comunicación hacia el `Usuario`.

`CU-005` deberá conservar la responsabilidad sobre:

* el restablecimiento;
* el estado efectivo de las credenciales;
* el carácter provisional;
* y el Resultado funcional de la actuación.

`PRC-014` deberá conservar la responsabilidad sobre:

* `Notificacion`;
* `NotificacionDestinatario`;
* canal;
* destino;
* programación cuando corresponda;
* intentos;
* reintentos;
* y Resultado de comunicación.

Por tanto:

**restablecimiento realizado**

no equivale a:

**comunicación realizada**.

Y:

**fallo de comunicación**

no equivale automáticamente a:

**restablecimiento no realizado**.

### 13.4. Ausencia de necesidad actual de un nuevo proceso

La revisión de las fuentes vigentes no demuestra actualmente la necesidad de crear un proceso específico:

`PRC — Restablecer administrativamente credenciales`.

El comportamiento dispone ya de:

* requisito funcional propio;
* regla de negocio propia;
* actor principal propio;
* objetivo funcional autónomo;
* y caso de uso independiente.

Un proceso específico deberá crearse únicamente si posteriormente resulta necesario representar una coordinación transversal o de negocio que aporte información distinta de la contenida en `CU-005`.

No deberá crearse únicamente para mantener una correspondencia artificial entre documentos.

---

## 14. Auditoría

### 14.1. Principio general

El restablecimiento administrativo de credenciales deberá constituir una actuación auditable cuando su relevancia funcional o de seguridad así lo exija.

La auditoría deberá complementar:

* el estado efectivo de las credenciales;
* el Resultado funcional;
* y la trazabilidad propia de la actuación.

No deberá sustituirlos.

### 14.2. Información funcional trazable

La actuación deberá permitir determinar, cuando corresponda:

* el `Administrador del Sistema` actor;
* el `Usuario` afectado;
* el tipo de actuación;
* el Resultado;
* el momento;
* el origen;
* la causa o justificación;
* y demás información necesaria para reconstruir posteriormente la actuación.

No deberán conservarse innecesariamente mediante trazabilidad o Auditoria:

* credenciales en claro;
* secretos reutilizables;
* códigos reutilizables;
* ni otra información sensible que incremente innecesariamente el riesgo de seguridad.

### 14.3. Estados y hechos auditables

Deberá poder conservarse, cuando resulte aplicable, la diferencia entre:

* `Restablecimiento realizado`;
* `Restablecimiento no realizado`;
* `Resultado inicialmente indeterminado`;
* resolución posterior del estado indeterminado;
* fallos o interrupciones relevantes;
* e incidencias relacionadas con la actuación.

La `Auditoria` deberá conservar el hecho y el Resultado real que puedan determinarse sin convertir automáticamente:

* una interrupción;
* una incidencia;
* o la existencia del propio registro de Auditoria

en un Resultado funcional distinto del que corresponda al estado efectivo del restablecimiento.

La auditoría no deberá transformar un estado indeterminado en un Resultado definitivo por el mero hecho de registrar la actuación.

### 14.4. Actor y Usuario afectado

Deberán mantenerse diferenciados:

`Administrador del Sistema`

→ actor de la actuación.

`Usuario`

→ identidad de acceso cuyas credenciales resultan afectadas.

No deberá interpretarse automáticamente al `Usuario` afectado como autor de la actuación.

### 14.5. Auditoría y comunicación

Cuando el restablecimiento origine una comunicación, deberán mantenerse diferenciadas:

* la trazabilidad del restablecimiento;
* la trazabilidad de la comunicación;
* y la `Auditoria` que corresponda a cada actuación.

Un fallo de comunicación no deberá modificar retrospectivamente el Resultado real del restablecimiento.

---

## 15. Notificaciones y comunicaciones

### 15.1. Necesidad de comunicación

Después de un restablecimiento realizado, el `Usuario` deberá poder ser informado, cuando proceda, de:

* que se ha producido el restablecimiento;
* la forma necesaria para recuperar el acceso;
* el carácter provisional de las nuevas credenciales o evidencias;
* y la obligación de sustituirlas por credenciales propias.

La comunicación deberá realizarse sin exponer innecesariamente información sensible.

### 15.2. Relación con `PRC-014`

La gestión completa de la comunicación corresponde transversalmente a:

`PRC-014 — Gestionar una comunicación`.

`CU-005` únicamente determina:

* qué hecho funcional origina la necesidad de comunicación;
* qué información funcional debe poder llegar al `Usuario`;
* y qué condiciones de seguridad deberán respetarse.

La gestión de:

* `Notificacion`;
* destinatario;
* canal;
* destino;
* intento;
* reintento;
* programación;
* y Resultado de comunicación

deberá permanecer bajo la responsabilidad de las fuentes correspondientes de comunicación.

### 15.3. Destinatario

El destinatario funcional principal de la comunicación derivada será:

`Usuario afectado`.

Cuando la comunicación se materialice mediante `Notificacion`, deberán aplicarse las reglas vigentes de:

`NotificacionDestinatario`.

La identidad del destinatario deberá conservarse de forma suficiente para interpretar posteriormente la comunicación.

### 15.4. Selección del canal

Antes de comunicar información sensible deberá determinarse un canal efectivo adecuado y autorizado.

La selección deberá mantener diferenciados:

* dato de contacto existente;
* canal técnicamente disponible;
* preferencia;
* autorización de uso;
* adecuación para información sensible;
* y canal efectivo.

La inexistencia de un canal permitido no deberá utilizarse como justificación para utilizar un canal inadecuado.

### 15.5. Información sensible

Cuando la comunicación permita utilizar directamente las credenciales provisionales o iniciar el procedimiento necesario para recuperar el acceso:

* deberá dirigirse al `Usuario` previsto mediante garantías suficientes;
* no deberá exponerse innecesariamente a terceros;
* y no deberá conservarse innecesariamente información reutilizable que permita posteriormente utilizar el acceso.

`CU-005` no determina el mecanismo técnico concreto.

No establece universalmente:

* correo electrónico;
* SMS;
* llamada;
* enlace;
* código temporal;
* entrega presencial;
* dispositivo;
* ni servicio externo.

### 15.6. Resultado de comunicación

El Resultado de la comunicación deberá poder determinarse separadamente para el destinatario correspondiente.

Un intento fallido:

no deberá considerarse:

`comunicación satisfactoriamente entregada`.

El Resultado de comunicación podrá conservar, conforme a las fuentes responsables:

* Estado de entrega;
* canal efectivo;
* destino utilizado;
* intentos;
* errores;
* reintentos;
* confirmación;
* y demás información necesaria para interpretar el Resultado.

### 15.7. Independencia respecto del Resultado del restablecimiento

Deberá conservarse siempre la separación:

**Resultado del restablecimiento**

≠

**Resultado de comunicación**.

Por tanto, podrá existir:

`Restablecimiento realizado`

con una comunicación:

* realizada satisfactoriamente;
* pendiente;
* no realizada;
* no confirmada;
* o fallida.

La situación concreta deberá recibir el tratamiento correspondiente sin reinterpretar artificialmente el estado efectivo de las credenciales.

---

## 16. Conceptos del dominio implicados

### 16.1. `Usuario`

`Usuario` representa la identidad de acceso cuyas credenciales o evidencias de autenticación pueden resultar afectadas por el restablecimiento.

En `CU-005` deberán mantenerse diferenciados:

`Administrador del Sistema`

→ actor principal que realiza administrativamente el restablecimiento.

`Usuario`

→ sujeto funcional afectado por la actuación y actor secundario cuando participa como destinatario de la comunicación derivada.

La condición de `Usuario` afectado no implica que sea autor de la actuación.

Tampoco deberá crearse una especialización conceptual o UML denominada:

`Usuario afectado`

únicamente para representar el papel que desempeña dentro de este caso de uso.

### 16.2. `Administrador del Sistema`

`Administrador del Sistema` representa el actor funcional autorizado para perseguir el objetivo principal de `CU-005`.

Su utilización no deberá sustituirse por:

* `Gestor`;
* usuario genérico con cualquier Rol;
* personal administrativo;
* ni otra denominación funcional

mientras no exista una fuente responsable que lo justifique.

### 16.3. `Gestor`

`Gestor` constituye un concepto relacionado por delimitación funcional.

No dispone de capacidad ordinaria para realizar el restablecimiento administrativo.

Cuando una misma persona física disponga de capacidades de:

* `Gestor`;
* y `Administrador del Sistema`,

deberá actuar bajo el contexto de:

`Administrador del Sistema`

para realizar `CU-005`.

### 16.4. Identidad de acceso

La identidad de acceso representa el objeto funcional cuya capacidad de autenticación resulta afectada.

No deberá suponerse todavía una clase independiente únicamente por aparecer en este caso de uso.

### 16.5. Credenciales

Las credenciales o evidencias de autenticación constituyen un concepto funcional.

`CU-005` no presupone:

* contraseña;
* token;
* código;
* certificado;
* dispositivo;
* ni otro mecanismo concreto.

La aparición del concepto no obliga actualmente a crear una clase:

`Credencial`.

### 16.6. Credenciales provisionales

Las credenciales o evidencias establecidas mediante un restablecimiento administrativo satisfactorio deberán tener carácter provisional.

Dicho carácter implica que:

* no deberán considerarse credenciales ordinarias definitivas;
* deberán ser sustituidas posteriormente por el propio `Usuario`;
* y su utilización satisfactoria no elimina por sí sola su provisionalidad.

La sustitución posterior corresponde a:

`CU-004 — Cambiar credenciales`.

### 16.7. `Rol`, `Permiso`, `UsuarioRol` y `PermisoRol`

Estos conceptos intervienen en la determinación de autorización efectiva.

No forman parte del objetivo funcional propio de `CU-005`.

El restablecimiento no deberá modificar automáticamente:

* `Rol`;
* `Permiso`;
* `UsuarioRol`;
* ni `PermisoRol`.

### 16.8. Resultado

`Resultado` deberá permitir interpretar el estado funcional de la actuación.

En `CU-005` deberán mantenerse especialmente diferenciados:

* el Resultado del restablecimiento;
* y, cuando exista comunicación, el Resultado de la comunicación.

Las incidencias y los problemas relativos a la trazabilidad deberán conservar su tratamiento propio conforme a las fuentes responsables y no deberán convertirse automáticamente en un Resultado diferente del restablecimiento.

Por tanto:

**incidencia existente**

no equivale automáticamente a:

**restablecimiento no realizado**.

Y:

**problema de trazabilidad**

no deberá utilizarse por sí mismo para reinterpretar artificialmente el estado efectivo de las credenciales.

La coincidencia temporal entre estos hechos no implica identidad funcional.

### 16.9. `Auditoria`

`Auditoria` constituye un concepto transversal relacionado con el registro de actuaciones relevantes.

No deberá utilizarse como sustituto de:

* estado efectivo;
* histórico funcional;
* trazabilidad propia;
* Resultado;
* ni información de seguridad.

### 16.10. `Notificacion` y `NotificacionDestinatario`

Cuando el restablecimiento origine una comunicación materializada, podrán intervenir:

* `Notificacion`;
* `NotificacionDestinatario`.

Estos conceptos pertenecen a la gestión funcional de comunicaciones.

Su existencia no convierte automáticamente la comunicación en parte del Resultado del restablecimiento.

### 16.11. `PreferenciaComunicacion`, `Email` y `Telefono`

Estos conceptos podrán intervenir en la determinación del canal aplicable.

La mera existencia de un dato de contacto no deberá interpretarse como:

* autorización para utilizarlo;
* adecuación para información sensible;
* ni garantía de entrega.

### 16.12. Incidencia

Una incidencia podrá aparecer cuando un fallo, interrupción o condición anómala impida:

* completar el restablecimiento;
* determinar su estado efectivo;
* conservar la trazabilidad exigible;
* o realizar de forma segura una comunicación necesaria.

La existencia de una incidencia no determina automáticamente el Resultado del restablecimiento.

El Resultado deberá derivarse del estado efectivo que pueda determinarse conforme a las reglas responsables.

---

## 17. Relaciones con otros casos de uso

| Caso de uso | Relación funcional | Relación UML candidata | Estado de decisión |
| ----------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------ | -------------------- |
| `CU-001 — Iniciar sesión` | El `Usuario` podrá necesitar autenticarse posteriormente utilizando las condiciones de acceso resultantes del restablecimiento. | Ninguna | Confirmada |
| `CU-003 — Recuperar credenciales` | Ambos casos intervienen ante dificultades relacionadas con credenciales, pero representan objetivos, actores y mecanismos funcionales distintos. | Ninguna | Confirmada |
| `CU-004 — Cambiar credenciales` | Las credenciales provisionales establecidas mediante `CU-005` deberán ser sustituidas posteriormente por el propio `Usuario` mediante `CU-004`. | Ninguna | Confirmada |

> Una relación funcional entre casos de uso no implica por sí sola `<<include>>` ni `<<extend>>`. La relación UML se confirmará únicamente cuando cumpla los criterios definidos por el marco de casos de uso.

### 17.1. `CU-001 — Iniciar sesión`

`CU-005` no autentica al `Usuario`.

Un restablecimiento satisfactorio podrá proporcionar al `Usuario` las condiciones necesarias para recuperar posteriormente el acceso.

Cuando necesite establecer un contexto autenticado deberá utilizar el comportamiento funcional correspondiente a:

`CU-001 — Iniciar sesión`.

Por tanto:

**restablecimiento administrativo realizado**

no equivale a:

**Usuario autenticado**.

Tampoco implica:

* inicio automático de sesión;
* creación automática de un contexto autenticado;
* ni autorización automática para otras operaciones.

La posible secuencia temporal:

`CU-005`

→ recuperación de las condiciones necesarias de acceso

→ `CU-001`

no justifica una relación UML:

* `<<include>>`;
* `<<extend>>`;
* ni generalización.

---

### 17.2. `CU-003 — Recuperar credenciales`

`CU-003 — Recuperar credenciales`

y:

`CU-005 — Restablecer administrativamente credenciales`

deberán mantenerse expresamente diferenciados.

`CU-003` representa el objetivo del propio:

`Usuario`

que necesita recuperar la capacidad necesaria para autenticarse.

`CU-005` representa el objetivo de:

`Administrador del Sistema`

que actúa administrativamente sobre las credenciales de:

`otro Usuario`.

Por tanto:

**recuperación autónoma**

no equivale a:

**restablecimiento administrativo**.

Las coincidencias conceptuales relativas a:

* identidad de acceso;
* credenciales;
* seguridad;
* incidencias;
* Resultado;
* trazabilidad;
* y comunicación

no convierten ambos comportamientos en el mismo caso de uso.

No se establece entre ellos una relación UML:

* `<<include>>`;
* `<<extend>>`;
* ni generalización.

---

### 17.3. `CU-004 — Cambiar credenciales`

`CU-004 — Cambiar credenciales`

mantiene la relación funcional más próxima con `CU-005`.

Un restablecimiento administrativo satisfactorio produce:

`credenciales o evidencias sustitutorias provisionales`.

El propio `Usuario` deberá sustituir posteriormente dichas credenciales mediante:

`CU-004 — Cambiar credenciales`.

Puede existir, por tanto, la secuencia funcional:

`CU-005 — Restablecer administrativamente credenciales`

→ utilización de las condiciones provisionales necesarias

→ `CU-004 — Cambiar credenciales`.

Sin embargo:

**restablecer administrativamente las credenciales de otro Usuario**

no equivale a:

**cambiar las propias credenciales**.

Los casos disponen de:

* actor principal diferente;
* objetivo diferente;
* legitimidad o autorización diferente;
* disparador diferente;
* y comportamiento funcional propio.

`CU-005` no incorpora el flujo completo de `CU-004`.

`CU-004` tampoco incorpora el flujo completo de `CU-005`.

No se establece entre ambos una relación UML:

* `<<include>>`;
* `<<extend>>`;
* ni generalización.

---

### 17.4. Gestión del Estado del `Usuario`

Los futuros casos de uso responsables de:

* bloquear;
* desbloquear;
* habilitar;
* deshabilitar;
* rehabilitar;
* o modificar administrativamente el Estado funcional de un `Usuario`

deberán permanecer diferenciados de `CU-005`.

El restablecimiento administrativo de credenciales no deberá utilizarse como sustituto de dichas actuaciones.

Del mismo modo, el Resultado de `CU-005` no deberá provocar por sí mismo una relación UML con esos futuros casos.

---

### 17.5. Gestión de Roles y Permisos

La gestión de:

* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* ámbito;
* vigencia;
* y demás asignaciones de seguridad

no constituye el objetivo de `CU-005`.

Estas estructuras podrán determinar si el:

`Administrador del Sistema`

dispone de autorización efectiva para realizar la actuación.

Sin embargo:

**comprobar autorización**

no equivale a:

**gestionar las asignaciones que originan dicha autorización**.

No deberá crearse un caso incluido o extendido únicamente para representar internamente esa comprobación.

---

### 17.6. Relación UML global

No se establece actualmente ninguna relación UML obligatoria:

* `<<include>>`;
* `<<extend>>`;
* ni generalización

entre `CU-005` y los demás casos de uso identificados.

Las relaciones existentes son de:

* trazabilidad;
* delimitación funcional;
* posible precedencia temporal;
* consecuencia funcional;
* o utilización posterior de un Resultado.

Ninguna de ellas justifica actualmente una relación UML adicional.

---

## 18. Correspondencia UML canónica

### 18.0. Criterio de separación canónico–implementación

Esta sección conserva las decisiones UML propias de este caso de uso: elemento `Use Case`, actores, asociaciones, relaciones, `Documentation` canónica y evaluación de diagramas derivados. La materialización de estos elementos se rige por `NOM-004 — Implementación del modelo UML en Visual Paradigm` y por `CU-005-Implementacion-Visual-Paradigm.md`; este documento conserva únicamente su significado y decisiones UML canónicas.

Las referencias a Visual Paradigm, XMI o imágenes que documenten una revisión ya realizada se consideran evidencia de materialización y no una fuente funcional independiente.

### 18.0.1. Documentation canónica del Use Case

**Name:**

`Restablecer administrativamente credenciales`

**Documentation:**

`Permite que un Administrador del Sistema autorizado restablezca de forma controlada las credenciales de otro Usuario mediante credenciales o evidencias sustitutorias provisionales, conservando la trazabilidad y permitiendo comunicar de forma segura las condiciones necesarias para recuperar el acceso.`

### 18.0.2. Documentation canónica de la asociación principal

`El Administrador del Sistema inicia y participa en el restablecimiento administrativo autorizado de las credenciales de otro Usuario cuando existe una causa funcional justificativa.`

**Documentation canónica de la asociación secundaria `Usuario — Restablecer administrativamente credenciales`:**

`El Usuario participa como afectado por el restablecimiento y, cuando proceda, como destinatario externo de la comunicación necesaria para recuperar el acceso, sin iniciar ni autorizar la actuación administrativa.`

### 18.1. Caso de uso UML

El elemento UML correspondiente deberá representarse como:

`Restablecer administrativamente credenciales`

con identificador documental asociado:

`CU-005`.

Su documentación UML deberá mantener correspondencia con el comportamiento definido en este documento.

La representación gráfica no deberá convertirse en una segunda fuente funcional independiente.

### 18.2. Actor principal

El actor UML principal será:

`Administrador del Sistema`.

**Documentation canónica de `Administrador del Sistema`:**

`Actor funcional externo que actúa bajo el contexto administrativo correspondiente para iniciar y realizar actuaciones de administración del Sistema que requieran dicha responsabilidad, sin que su condición implique por sí misma autorización universal ni equivalencia con otros papeles funcionales que pueda desempeñar la misma persona.`

Deberá reutilizarse el mismo actor UML cuando dicho concepto ya exista en el modelo activo de Visual Paradigm 17.

No deberá crearse un actor duplicado específico como:

* `Administrador que restablece credenciales`;
* `Administrador de contraseñas`;
* `Administrador autenticado`;
* `Administrador autorizado`;
* ni denominaciones equivalentes

únicamente para representar condiciones de `CU-005`.

La autorización suficiente y el contexto aplicable deberán representarse mediante:

* precondiciones;
* reglas;
* guardas;
* decisiones;
* o documentación UML correspondiente,

no mediante la creación artificial de actores distintos.

### 18.3. `Usuario` afectado

El actor UML:

`Usuario`

participará como actor secundario de `CU-005` en su condición de destinatario de la comunicación derivada del restablecimiento cuando dicha comunicación resulte aplicable.

Deberá reutilizarse el mismo actor UML `Usuario` ya existente en el modelo.

No deberá crearse un actor independiente denominado:

* `Usuario afectado`;
* `Usuario restablecido`;
* `Usuario con credenciales provisionales`;
* ni equivalente.

La asociación con `CU-005` representa su participación externa en el caso y no implica que:

* inicie el restablecimiento;
* disponga de capacidad administrativa;
* autorice la actuación;
* ni realice dentro de `CU-005` el posterior cambio de credenciales.

El cambio posterior continuará correspondiendo a:

`CU-004 — Cambiar credenciales`.

### 18.4. `Gestor`

`Gestor` no deberá asociarse como actor autorizado a:

`Restablecer administrativamente credenciales`.

Cuando una misma persona física pueda actuar como:

* `Gestor`;
* y `Administrador del Sistema`,

la capacidad para ejecutar `CU-005` procederá únicamente de su actuación bajo el contexto de:

`Administrador del Sistema`.

No deberá representarse esta circunstancia mediante actores duplicados ni mediante relaciones UML artificiales creadas únicamente para reflejar que una misma persona física puede actuar bajo contextos funcionales diferentes.

### 18.5. Relaciones con otros casos de uso

No deberán dibujarse actualmente relaciones:

* `<<include>>`;
* `<<extend>>`;
* ni generalización

entre `CU-005` y:

* `CU-001`;
* `CU-003`;
* `CU-004`;
* ni otros casos

únicamente para representar:

* precedencia;
* posible continuación;
* reutilización temporal de una condición;
* o relación documental.

En particular:

`CU-005`

→ `CU-004`

constituye una relación funcional posterior relativa a las credenciales provisionales, no una relación UML obligatoria.

### 18.6. Use Case Diagram

`CU-005` deberá incorporarse al modelo de casos de uso cuando se actualice la vista UML correspondiente al grupo:

`CU-01-seguridad-acceso`.

En dicha representación deberán utilizarse los elementos UML ya existentes cuando representen los mismos conceptos.

La incorporación de `CU-005` no exige crear un Use Case Diagram independiente dedicado exclusivamente a este caso.

Podrá aparecer en una o varias vistas del modelo sin duplicar conceptualmente el elemento UML.

### 18.7. Activity Diagram

La necesidad de un Activity Diagram fue evaluada conforme a:

`DA-000 — Marco de diagramas de actividad`.

La evaluación determinó que el comportamiento de `CU-005` presenta suficiente complejidad funcional para justificar una representación gráfica complementaria, especialmente por:

* comprobación del contexto administrativo;
* autorización efectiva;
* causa funcional;
* identificación del `Usuario`;
* condiciones aplicables;
* aplicación del restablecimiento;
* diferenciación entre:
    * realizado;
    * no realizado;
    * inicialmente indeterminado;
* resolución posterior del estado indeterminado;
* trazabilidad;
* incidencias;
* carácter provisional;
* comunicación;
* y separación entre Resultado del restablecimiento y Resultado de comunicación.

Como consecuencia de dicha evaluación se creó:

`DA-004 — Restablecer administrativamente credenciales`.

`DA-004` se encuentra:

**Versión 1.0 — Consolidado**.

El Activity Diagram mantiene nivel:

**funcional o conceptual**.

La relación es:

`CU-005`

→ representación gráfica complementaria mediante:

`DA-004`.

La existencia de `DA-004` no convierte el Activity Diagram en parte normativa interna del caso de uso ni sustituye a `CU-005` como fuente funcional responsable.

### 18.8. Sequence Diagram

La necesidad de un Sequence Diagram fue evaluada independientemente conforme a:

`DS-000 — Marco de diagramas de secuencia`.

La evaluación confirmó que `CU-005` contiene interacciones conceptualmente relevantes relativas a:

* solicitud del actor;
* identificación del `Usuario`;
* contexto administrativo;
* autorización;
* aplicación del restablecimiento;
* determinación del estado efectivo;
* tratamiento del Resultado inicialmente indeterminado;
* posible resolución posterior;
* trazabilidad;
* incidencias;
* comunicación;
* y diferenciación entre Resultado del restablecimiento y Resultado de comunicación.

La existencia de:

`DA-004 — Restablecer administrativamente credenciales`

aportó una perspectiva funcional de flujo consolidada que fue utilizada como fuente gráfica complementaria durante dicha evaluación.

La evaluación independiente concluyó que la perspectiva temporal de interacción aporta valor suficiente para justificar la creación de:

`DS-005 — Restablecer administrativamente credenciales`.

La creación de `DS-005` se realizó conforme a:

`DS-000 — Marco de diagramas de secuencia`.

La asignación del identificador:

`DS-005`

corresponde al Sequence Diagram resultante de dicha evaluación.

La existencia de `DS-005` no modifica la responsabilidad funcional principal de `CU-005`.

### 18.9. Independencia entre DA y DS

La creación de:

`DA-004 — Restablecer administrativamente credenciales`

no determinó automáticamente la creación de un Sequence Diagram.

La evaluación de la necesidad de:

`DS-005 — Restablecer administrativamente credenciales`

se realizó posteriormente y de forma independiente conforme a:

`DS-000 — Marco de diagramas de secuencia`.

La creación del Sequence Diagram quedó justificada por el valor adicional de representar:

* participantes;
* interacciones;
* orden temporal;
* responsabilidades conceptuales;
* alternativas;
* incidencias;
* y Resultados

que no quedaban expresados con el mismo detalle temporal mediante:

* `CU-005`;
* `DA-004`;
* y las restantes fuentes responsables.

Por tanto, se mantiene el principio:

`DA existente ≠ DS automático`.

La existencia actual de ambos diagramas no convierte uno en derivación mecánica del otro.

`DA-004`

y:

`DS-005`

representan perspectivas complementarias del mismo comportamiento funcional.

No deberá transformarse automáticamente:

* cada partición de `DA-004` en lifeline;
* cada acción en mensaje;
* cada decisión en Combined Fragment;
* ni cada `Control Flow` en interacción temporal.

La correspondencia entre ambos deberá mantenerse por:

**significado funcional**.

La evaluación independiente del Sequence Diagram se considera completada.

### 18.10. Nivel de representación

Las representaciones UML actualmente relacionadas con `CU-005` mantienen los niveles correspondientes a su finalidad:

* `DA-004 — Restablecer administrativamente credenciales`
  → nivel funcional o conceptual;

* `DS-005 — Restablecer administrativamente credenciales`
  → nivel conceptual o de análisis.

Estas representaciones no deberán introducir prematuramente:

* controladores;
* endpoints;
* servicios Laravel;
* repositorios;
* tablas;
* componentes Android;
* componentes Java;
* protocolos concretos;
* servicios externos concretos;
* ni mecanismos técnicos de credenciales

mientras dichas decisiones no hayan sido establecidas por las fuentes responsables.

Cualquier evolución posterior deberá mantener la separación entre:

* comportamiento funcional;
* representación UML;
* diseño técnico;
* e implementación.

---

### 18.11. Resultado y estado efectivo

Las representaciones UML relacionadas con `CU-005` deberán mantener diferenciados:

* intento de restablecimiento;
* estado efectivo;
* Resultado;
* resolución del estado indeterminado;
* Resultado de comunicación;
* e incidencia.

En particular:

`intento realizado`

no equivale automáticamente a:

`Restablecimiento realizado`.

Del mismo modo:

`comunicación fallida`

no equivale automáticamente a:

`Restablecimiento no realizado`.

Esta separación deberá conservarse tanto en:

`DA-004 — Restablecer administrativamente credenciales`

como en:

`DS-005 — Restablecer administrativamente credenciales`

y en cualquier representación posterior que desarrolle el mismo comportamiento.

---

### 18.12. Documentación de los elementos UML

Los elementos relevantes existentes en Visual Paradigm 17 deberán mantener la documentación correspondiente conforme a:

* `NOM-002`;
* `CU-000`;
* `DA-000`, cuando proceda;
* y `DS-000`, cuando proceda.

Las descripciones deberán mantenerse junto con los elementos UML correspondientes y no depender exclusivamente de notas externas al modelo.

Las evoluciones posteriores deberán preservar esta correspondencia documental cuando modifiquen:

* elementos;
* relaciones;
* mensajes;
* guardas;
* responsabilidades;
* o cualquier otra construcción UML relevante.

---

## 19. Criterios de aceptación

`CU-005` podrá considerarse funcionalmente satisfecho cuando puedan verificarse los siguientes criterios.

### 19.1. Actor y autorización

1. El restablecimiento administrativo únicamente puede ser iniciado por un actor que actúe bajo el contexto de:
   `Administrador del Sistema`.

2. La existencia de dicho contexto no sustituye la comprobación de autorización efectiva suficiente para la actuación concreta.

3. `Gestor` no puede realizar la actuación cuando actúa únicamente bajo su contexto ordinario.

### 19.2. Usuario afectado

4. El `Usuario` cuyas credenciales serán afectadas debe poder identificarse inequívocamente antes de realizar una modificación efectiva.

5. Si no puede identificarse suficientemente al `Usuario`, el restablecimiento no debe aplicarse.

### 19.3. Causa funcional

6. Debe existir una causa funcional que justifique la actuación.

7. La inexistencia o insuficiencia de la causa debe impedir realizar el restablecimiento.

8. `CU-005` no deberá exigir un catálogo cerrado de causas cuando las fuentes responsables no lo hayan establecido.

### 19.4. Credencial anterior

9. El procedimiento no debe requerir conocer la credencial anterior.

10. La credencial anterior no debe poder consultarse ni revelarse como consecuencia del restablecimiento.

### 19.5. Restablecimiento

11. Cuando el restablecimiento se complete satisfactoriamente deberán quedar establecidas, sustituidas o habilitadas las credenciales o evidencias sustitutorias correspondientes.

12. Dichas credenciales deberán quedar identificadas funcionalmente como provisionales.

13. Las credenciales provisionales no deberán convertirse automáticamente en credenciales ordinarias definitivas por el mero hecho de haber sido utilizadas.

### 19.6. Resultado efectivo

14. Debe poder distinguirse, cuando el estado sea suficientemente determinable, entre:
    * `Restablecimiento realizado`;
    * y `Restablecimiento no realizado`.

15. Cuando una interrupción impida determinar el estado efectivo, el Resultado debe quedar inicialmente indeterminado.

16. Un estado inicialmente indeterminado no debe comunicarse artificialmente como satisfactorio.

17. Tampoco debe transformarse artificialmente en `Restablecimiento no realizado` mientras exista posibilidad de que la modificación haya ocurrido.

18. Una actuación potencialmente aplicada cuyo estado continúe indeterminado no debe repetirse automáticamente.

19. Cuando posteriormente pueda resolverse el estado indeterminado, deberá conservarse el Resultado efectivo finalmente determinado.

### 19.7. Trazabilidad

20. La actuación deberá conservar trazabilidad suficiente para determinar, cuando corresponda:
    * actor;
    * `Usuario` afectado;
    * actuación;
    * Resultado;
    * momento;
    * origen;
    * causa o justificación;
    * y demás información funcional necesaria.

21. La trazabilidad no deberá conservar innecesariamente:
    * credenciales en claro;
    * secretos reutilizables;
    * códigos reutilizables;
    * ni información sensible equivalente.

### 19.8. Comunicación

22. Cuando corresponda informar al `Usuario`, deberán poder comunicarse:
    * la existencia del restablecimiento;
    * las condiciones necesarias para recuperar el acceso;
    * el carácter provisional de las credenciales;
    * y la obligación de sustituirlas.

23. Cuando la comunicación contenga información sensible, deberá utilizarse un mecanismo suficientemente seguro para dirigirse al `Usuario` previsto.

24. La existencia de un dato de contacto no deberá implicar automáticamente que el canal asociado sea adecuado o esté autorizado.

25. Un intento de comunicación fallido no deberá considerarse entrega satisfactoria.

26. El Resultado de la comunicación deberá mantenerse diferenciado del Resultado del restablecimiento.

27. Un fallo de comunicación no deberá transformar automáticamente:
    `Restablecimiento realizado`
    en:
    `Restablecimiento no realizado`.

### 19.9. Consecuencias no permitidas

28. `CU-005` no deberá modificar automáticamente:
    * Estado funcional del `Usuario`;
    * bloqueo;
    * desbloqueo;
    * habilitación;
    * deshabilitación;
    * rehabilitación;
    * `UsuarioRol`;
    * `Rol`;
    * `PermisoRol`;
    * `Permiso`;
    * ni autorización funcional.

29. Un restablecimiento satisfactorio no deberá establecer automáticamente un contexto autenticado.

30. Tampoco deberá conceder automáticamente autorización para otras operaciones protegidas.

### 19.10. Sustitución posterior

31. Las credenciales provisionales deberán requerir sustitución posterior por el propio `Usuario`.

32. Dicha sustitución corresponde funcionalmente a:
    `CU-004 — Cambiar credenciales`.

33. La relación funcional entre ambos casos no deberá representarse automáticamente mediante:
    * `<<include>>`;
    * `<<extend>>`;
    * ni generalización.

### 19.11. Independencia tecnológica

34. El comportamiento deberá mantenerse válido sin depender de:
    * contraseña como mecanismo universal;
    * correo electrónico;
    * SMS;
    * token;
    * código temporal;
    * enlace;
    * dispositivo;
    * framework;
    * servicio externo;
    * ni canal técnico concreto.

35. Las decisiones técnicas posteriores deberán conservar las garantías funcionales establecidas por `CU-005` y sus fuentes responsables.

---

## 20. Cuestiones abiertas y estado funcional

### 20.1. Cuestiones funcionales abiertas

No se identifica actualmente ninguna cuestión funcional abierta que impida comprender:

* objetivo;
* actor principal;
* alcance;
* disparador;
* precondiciones;
* flujo principal;
* alternativas;
* excepciones;
* postcondiciones;
* Resultados;
* trazabilidad;
* comunicación;
* ni relaciones funcionales de `CU-005`.

En particular, han quedado suficientemente definidos:

* actor `Administrador del Sistema`;
* diferenciación respecto de `Gestor`;
* autorización efectiva;
* actuación sobre otro `Usuario`;
* causa funcional;
* ausencia de necesidad de conocer la credencial anterior;
* carácter provisional de las credenciales resultantes;
* `Restablecimiento realizado`;
* `Restablecimiento no realizado`;
* `Resultado inicialmente indeterminado`;
* resolución posterior del estado indeterminado;
* separación entre Resultado del restablecimiento y Resultado de comunicación;
* trazabilidad;
* y sustitución posterior mediante `CU-004`.

### 20.2. Catálogo de causas

No se define actualmente un catálogo cerrado de causas que permitan realizar un restablecimiento administrativo.

Esta ausencia no constituye una carencia de `CU-005`.

Las causas deberán proceder de las reglas, requisitos, incidencias, condiciones administrativas u otras fuentes responsables que resulten aplicables.

Si posteriormente el proyecto necesita:

* clasificar;
* parametrizar;
* limitar;
* registrar;
* o administrar

un conjunto concreto de causas, dicha necesidad deberá definirse primero en la fuente documental responsable.

### 20.3. Mecanismo técnico de credenciales

Permanece deliberadamente pendiente para fases posteriores determinar:

* mecanismo concreto de credenciales;
* generación técnica;
* almacenamiento;
* protección criptográfica;
* caducidad técnica;
* códigos;
* tokens;
* enlaces;
* o mecanismos equivalentes.

Estas decisiones no son necesarias para consolidar funcionalmente `CU-005`.

### 20.4. Mecanismo técnico de comunicación

Permanece igualmente pendiente determinar los mecanismos técnicos concretos mediante los que se comunicará información sensible al `Usuario`.

`CU-005` establece únicamente las garantías funcionales que dichos mecanismos deberán respetar.

La decisión técnica deberá adoptarse posteriormente por las fuentes responsables.

### 20.5. Proceso específico

No se considera necesario actualmente crear un:

`PRC-NNN — Restablecer administrativamente credenciales`.

La ausencia de dicho proceso no constituye una cuestión abierta que impida consolidar el caso de uso.

La necesidad podrá reevaluarse posteriormente si aparece una coordinación funcional transversal que no quede suficientemente representada mediante:

* `CU-005`;
* `PRC-014`;
* `PRC-016`;
* y las restantes fuentes responsables.

### 20.6. Activity Diagram

La evaluación del Activity Diagram se considera completada.

La complejidad funcional de:

* decisiones;
* alternativas;
* estado indeterminado;
* resolución posterior;
* incidencias;
* trazabilidad;
* comunicación;
* y separación entre Resultados

justificó la creación de:

`DA-004 — Restablecer administrativamente credenciales`.

El documento y su representación UML se encuentran:

**Versión 1.0 — Consolidado**.

La creación de `DA-004` se realizó conforme a:

`DA-000 — Marco de diagramas de actividad`.

No se identifica actualmente ninguna necesidad de crear un segundo Activity Diagram específico derivado de `CU-005`.

### 20.7. Sequence Diagram

La evaluación independiente de la necesidad de un Sequence Diagram ha sido completada conforme a:

`DS-000 — Marco de diagramas de secuencia`.

La interacción entre:

* actor;
* autorización;
* identidad de acceso;
* modificación de credenciales;
* determinación de estado efectivo;
* resolución;
* trazabilidad;
* incidencias;
* y comunicación

justificó la creación de:

`DS-005 — Restablecer administrativamente credenciales`.

Para dicha evaluación se utilizaron como fuentes:

* `CU-005`;
* `RF-SEG-007`;
* `RN-SEG-013`;
* `DA-004`;
* `DS-000`;
* y las restantes fuentes responsables aplicables.

El Sequence Diagram mantiene nivel:

**conceptual o de análisis**.

Su creación no transforma automáticamente:

* particiones de `DA-004` en lifelines;
* acciones en mensajes;
* decisiones en Combined Fragments;
* ni relaciones funcionales en relaciones UML adicionales.

El identificador asignado es:

`DS-005`.

La relación documental vigente queda establecida como:

`CU-005`

→ `DA-004`

→ `DS-005`.

Esta cadena expresa continuidad y trazabilidad documental.

No implica una transformación uno a uno entre los distintos tipos de representación UML.

### 20.8. Relaciones UML

Las relaciones UML con otros casos han sido evaluadas.

No se identifica actualmente justificación suficiente para:

* `<<include>>`;
* `<<extend>>`;
* ni generalización.

Las relaciones funcionales existentes se consideran suficientemente representadas mediante documentación y trazabilidad.

### 20.9. Estado funcional

La revisión global de:

`CU-005 — Restablecer administrativamente credenciales`

se considera completada.

Durante dicha revisión se han comprobado conjuntamente:

* cabecera documental;
* propósito;
* identificación funcional;
* alcance;
* actores;
* disparador;
* precondiciones;
* flujo principal;
* alternativas;
* excepciones;
* postcondiciones;
* reglas de negocio;
* requisitos funcionales;
* procesos relacionados;
* Auditoría;
* notificaciones y comunicaciones;
* conceptos del dominio;
* relaciones con otros casos de uso;
* consideraciones UML;
* criterios de aceptación;
* cuestiones abiertas;
* terminología;
* trazabilidad;
* coherencia con `CU-000`;
* coherencia con `RF-SEG-007`;
* coherencia con `RN-SEG-013`;
* coherencia con las reglas transversales aplicables;
* relación con `PRC-014`;
* relación con `PRC-016`;
* y coherencia con los casos de uso relacionados.

La revisión confirma especialmente que:

* `Administrador del Sistema` constituye el actor principal;
* `Usuario` participa como actor secundario cuando interviene como destinatario de la comunicación;
* `Gestor` no dispone de esta capacidad bajo su contexto ordinario;
* la autorización efectiva y la causa funcional son condiciones independientes;
* el restablecimiento no requiere conocer ni revelar la credencial anterior;
* las credenciales resultantes tienen carácter provisional;
* se mantienen diferenciados `Restablecimiento realizado`, `Restablecimiento no realizado` y `Resultado inicialmente indeterminado`;
* una actuación cuyo estado efectivo permanezca indeterminado no deberá repetirse automáticamente;
* el Resultado del restablecimiento permanece diferenciado del Resultado de comunicación;
* un fallo de comunicación no reinterpreta automáticamente el estado efectivo de las credenciales;
* la trazabilidad y la `Auditoria` no sustituyen el estado funcional real;
* el restablecimiento no modifica automáticamente Estado, Roles ni Permisos;
* las credenciales provisionales deberán ser sustituidas posteriormente mediante `CU-004 — Cambiar credenciales`;
* no se justifican actualmente relaciones UML `<<include>>`, `<<extend>>` ni generalización con otros casos;
* no resulta necesario crear actualmente un proceso `PRC` específico;
* y las decisiones técnicas permanecen correctamente fuera del caso de uso.

No se han detectado cuestiones funcionales, documentales o de trazabilidad pendientes que impidan la primera consolidación.

Por tratarse de la primera versión consolidada de:

`CU-005 — Restablecer administrativamente credenciales`

el documento queda establecido como:

**Versión 1.0 — Consolidado**.

La consolidación no convierte el documento en inmutable.

Cualquier evolución posterior deberá realizarse conforme a la normativa documental vigente y deberá provocar únicamente la revisión de los documentos o representaciones derivados cuando exista impacto real.

---
