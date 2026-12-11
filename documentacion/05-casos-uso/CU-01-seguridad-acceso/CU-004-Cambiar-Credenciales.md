# CU-004 — Cambiar credenciales

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Caso de uso — Cambiar credenciales |
| **Identificador** | `CU-004` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-02 |
| **Última revisión** | 2026-09-25 |
| **Descripción** | Describe cómo un `Usuario` sustituye sus propias credenciales o evidencias de autenticación mediante un procedimiento autorizado. |
| **Documentos relacionados** | `CU-000`, `CU-001`, `CU-003`, `RF-000`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `ARQ-000`, `NOM-001`, `NOM-002`, `NOM-004 — Implementación del modelo UML en Visual Paradigm`, `Plantilla-Caso-de-Uso.md`, `DA-000`, `DA-003`, `DS-000`, `DS-004` |
| **Dependencias** | Comportamiento funcional definido por `RF-SEG-006`, `RN-SEG-012` y reglas vigentes de autenticación, seguridad, trazabilidad e incidencias aplicables |
| **Palabras clave** | usuario, credenciales, cambio de credenciales, credenciales provisionales, autenticación, legitimidad, seguridad, trazabilidad |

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

Permitir que un `Usuario` sustituya sus propias credenciales o evidencias utilizadas para autenticarse mediante el mecanismo que resulte aplicable.

El cambio podrá responder:

* a la iniciativa voluntaria del propio `Usuario`;
* a una obligación derivada de las reglas de seguridad aplicables;
* o a la necesidad de sustituir credenciales provisionales establecidas previamente mediante un restablecimiento administrativo.

El caso de uso deberá permitir determinar de forma suficientemente fiable si el cambio se ha completado y conservar la trazabilidad exigible de la actuación.

El cambio de credenciales deberá mantenerse diferenciado de:

* recuperar credenciales;
* autenticarse;
* establecer un contexto autenticado;
* restablecer administrativamente las credenciales de otro `Usuario`;
* modificar el Estado funcional del `Usuario`;
* modificar Roles o Permisos;
* y determinar la autorización efectiva para realizar otras operaciones protegidas.

---

## 2. Identificación funcional

| Campo | Valor |
| --------------------------- | ------------------------------------------------------------------------------------------------------------- |
| **Grupo funcional** | Seguridad y acceso |
| **Actor principal** | `Usuario` |
| **Actores secundarios** | Ninguno universalmente exigido |
| **Prioridad** | Pendiente de priorización |
| **Proceso principal** | No se identifica actualmente un `PRC` principal específico |
| **Requisitos relacionados** | `RF-SEG-006`; relacionado además con `RF-SEG-003`, `RF-SEG-005` y `RF-SEG-007` |
| **Reglas relacionadas** | `RN-SEG-012`; relacionadas además las reglas vigentes de autenticación, seguridad, trazabilidad e incidencias |

El objetivo funcional pertenece al ámbito de:

**Seguridad y acceso**

y se centra exclusivamente en el cambio de las propias credenciales del `Usuario`.

La ausencia actual de un proceso `PRC` específico no impide definir el caso de uso cuando el objetivo del actor, el requisito funcional y las reglas responsables resultan suficientemente identificables.

---

## 3. Alcance

### 3.1. Incluye

`CU-004 — Cambiar credenciales` incluye funcionalmente:

* iniciar la solicitud de cambio de las propias credenciales o evidencias de autenticación;
* determinar el mecanismo de cambio aplicable;
* comprobar las condiciones necesarias para realizar el cambio;
* acreditar la legitimidad del `Usuario` conforme al mecanismo y contexto aplicables;
* solicitar las nuevas credenciales o evidencias cuando corresponda;
* recibir la propuesta de nuevas credenciales o evidencias;
* validar dicha propuesta conforme a las condiciones aplicables;
* permitir su corrección cuando resulte procedente;
* aplicar la sustitución de las credenciales o evidencias;
* determinar el Resultado efectivo del cambio;
* conservar la trazabilidad exigible;
* informar al `Usuario` del Resultado;
* tratar fallos e interrupciones;
* y, cuando el cambio derive de credenciales provisionales, dejar sin efecto dichas credenciales conforme al mecanismo aplicable una vez completado satisfactoriamente el cambio.

### 3.2. No incluye

`CU-004` no incluye por sí mismo:

* recuperar credenciales que el `Usuario` no puede utilizar;
* restablecer administrativamente las credenciales de otro `Usuario`;
* consultar, recuperar o revelar credenciales anteriores;
* iniciar sesión como objetivo propio del caso;
* establecer automáticamente un contexto autenticado;
* modificar el Estado funcional del `Usuario`;
* bloquear, desbloquear, habilitar, deshabilitar o rehabilitar un `Usuario`;
* modificar `Rol`;
* modificar `Permiso`;
* modificar `UsuarioRol`;
* modificar `PermisoRol`;
* conceder autorización para otras operaciones protegidas;
* determinar mecanismos criptográficos;
* determinar algoritmos de contraseña;
* determinar protocolos;
* determinar tokens;
* determinar códigos temporales;
* determinar canales concretos de comunicación;
* determinar mecanismos concretos de persistencia;
* ni anticipar otras decisiones técnicas de implementación.

### 3.3. Independencia respecto del mecanismo de credenciales

El caso de uso no presupone que las credenciales consistan en una contraseña.

Podrán existir distintos mecanismos de autenticación y distintas evidencias conforme al modelo que resulte aplicable.

Por ello, `CU-004` no deberá exigir universalmente:

* conocimiento de una contraseña anterior;
* correo electrónico;
* teléfono;
* SMS;
* código temporal;
* token;
* enlace;
* dispositivo concreto;
* ni otro mecanismo técnico específico.

### 3.4. Cambio voluntario

El `Usuario` podrá iniciar voluntariamente el cambio cuando las condiciones aplicables permitan sustituir sus credenciales o evidencias.

La existencia de unas credenciales actualmente válidas no deberá impedir por sí misma que el `Usuario` solicite su sustitución.

### 3.5. Cambio exigido por seguridad

El cambio podrá resultar obligatorio cuando una regla de seguridad determine que las credenciales vigentes deben sustituirse.

El caso de uso no determina por sí mismo qué situaciones concretas originan dicha obligación.

Estas condiciones deberán proceder de las fuentes responsables correspondientes.

### 3.6. Cambio de credenciales provisionales

Cuando el `Usuario` haya recibido credenciales provisionales como consecuencia de un restablecimiento administrativo, dichas credenciales deberán ser sustituidas mediante este caso de uso.

La utilización satisfactoria de unas credenciales provisionales no deberá convertirlas automáticamente en credenciales ordinarias o definitivas.

Después de completar satisfactoriamente el cambio, las credenciales provisionales anteriores deberán dejar de resultar utilizables conforme al mecanismo aplicable.

### 3.7. Diferencia respecto de la recuperación

`CU-004 — Cambiar credenciales`

y:

`CU-003 — Recuperar credenciales`

persiguen objetivos funcionales distintos.

`CU-003` permite recuperar la capacidad necesaria para autenticarse cuando las credenciales o evidencias normales no pueden utilizarse.

`CU-004` permite sustituir las propias credenciales cuando el `Usuario` se encuentra legitimado para realizar el cambio mediante el contexto o mecanismo aplicable.

El cambio no deberá incorporar implícitamente el flujo completo de recuperación.

### 3.8. Diferencia respecto del restablecimiento administrativo

El restablecimiento administrativo de las credenciales de otro `Usuario` queda fuera de `CU-004`.

Dicho comportamiento:

* tiene como actor principal al `Administrador del Sistema`;
* requiere autorización propia;
* no requiere conocer la credencial anterior;
* produce credenciales o evidencias sustitutorias provisionales;
* y constituye un objetivo funcional independiente.

`CU-004` interviene posteriormente únicamente porque el propio `Usuario` deberá sustituir esas credenciales provisionales por unas credenciales propias.

Esta relación temporal y funcional no establece por sí misma una relación UML `include` o `extend`.

### 3.9. Autenticación y autorización

Cambiar credenciales no equivale a autenticarse.

Un cambio satisfactorio no deberá implicar automáticamente:

* autenticación satisfactoria;
* creación de un nuevo contexto autenticado;
* mantenimiento de un contexto autenticado existente;
* ni autorización para realizar cualquier operación protegida.

Las consecuencias que un cambio de credenciales pueda producir sobre contextos autenticados existentes deberán determinarse conforme a las reglas de seguridad responsables.

---

## 4. Actores

### 4.1. Actor principal

El actor principal es:

`Usuario`

El `Usuario` persigue el objetivo de sustituir sus propias credenciales o evidencias de autenticación.

La utilización de este actor no presupone un mecanismo concreto para acreditar su legitimidad.

No deberá crearse un actor específico denominado:

* `Usuario autenticado`;
* `Usuario con credenciales provisionales`;
* `Usuario obligado a cambiar contraseña`;
* `Usuario con contraseña caducada`;
* ni equivalente

únicamente para representar una condición particular del cambio.

Dichas situaciones deberán expresarse mediante:

* precondiciones;
* disparadores;
* reglas;
* guardas;
* flujos alternativos;
* o condiciones funcionales

cuando corresponda.

### 4.2. Actores secundarios

No se identifica actualmente ningún actor secundario universalmente necesario.

Los mecanismos externos que eventualmente puedan intervenir para acreditar legitimidad o materializar determinadas evidencias no deberán incorporarse como actores mientras no estén definidos y justificados por las fuentes responsables.

El propio Sistema, sus componentes internos, servicios, repositorios, mecanismos de autenticación o mecanismos de persistencia no son actores UML.

### 4.3. `Administrador del Sistema`

`Administrador del Sistema` no es actor de `CU-004`.

Cuando un `Administrador del Sistema` restablezca las credenciales de otro `Usuario`, estará realizando un objetivo funcional distinto.

Posteriormente, el `Usuario` afectado podrá participar en `CU-004` para sustituir las credenciales provisionales resultantes.

La misma persona física podría disponer de otras capacidades dentro del Sistema, pero en `CU-004` actúa funcionalmente como:

`Usuario`

respecto de sus propias credenciales.

### 4.4. `Gestor`

`Gestor` no dispone de una responsabilidad especial dentro de `CU-004`.

Si una persona que dispone de capacidades de `Gestor` cambia sus propias credenciales, participa en este caso como:

`Usuario`.

Su condición de `Gestor` no amplía ni modifica por sí misma las capacidades del cambio de credenciales.

---

## 5. Disparador

El caso de uso comienza cuando:

1. el `Usuario` solicita voluntariamente cambiar sus propias credenciales o evidencias de autenticación;

o:

2. el Sistema determina, conforme a una regla aplicable, que las credenciales vigentes deben ser sustituidas;

o:

3. el `Usuario` debe sustituir unas credenciales provisionales establecidas previamente mediante un restablecimiento administrativo.

El disparador no determina por sí mismo que el cambio pueda completarse.

Antes de aplicar la modificación deberán satisfacerse las condiciones funcionales y de seguridad correspondientes.

---

## 6. Precondiciones

### 6.1. Existencia del `Usuario`

Deberá existir una identidad `Usuario` sobre cuyas propias credenciales o evidencias se solicita realizar el cambio.

La existencia del `Usuario` no implica por sí misma que el cambio esté autorizado.

### 6.2. Legitimidad suficiente

El actor deberá poder acreditar de forma suficiente que se encuentra legitimado para cambiar las credenciales correspondientes.

La forma de acreditar dicha legitimidad dependerá:

* del mecanismo de autenticación;
* del contexto existente;
* de las credenciales o evidencias disponibles;
* de las reglas de seguridad;
* y de las condiciones aplicables.

No se establece como precondición universal conocer o aportar la credencial anterior.

### 6.3. Mecanismo de cambio aplicable

Deberá existir un mecanismo de cambio aplicable a las credenciales o evidencias que deban sustituirse.

La inexistencia o indisponibilidad del mecanismo necesario deberá recibir el tratamiento funcional correspondiente y no deberá resolverse degradando las condiciones de seguridad.

### 6.4. Condiciones de seguridad

Deberán poder aplicarse las condiciones de seguridad necesarias para:

* comprobar la legitimidad;
* validar las nuevas credenciales o evidencias;
* realizar la modificación;
* determinar suficientemente su Resultado;
* y conservar la trazabilidad obligatoria cuando corresponda.

### 6.5. Credenciales provisionales

Cuando el cambio sea obligatorio por existir credenciales provisionales, dichas credenciales deberán encontrarse identificadas funcionalmente como provisionales conforme al mecanismo aplicable.

Su utilización previa no deberá haber eliminado automáticamente dicha condición.

### 6.6. Contexto autenticado

No se establece como precondición universal la existencia de un contexto autenticado previo.

Algunos mecanismos de cambio podrán exigirlo y otros podrán acreditar la legitimidad mediante condiciones diferentes.

La necesidad concreta deberá proceder del mecanismo y de las reglas aplicables.

Por tanto:

**cambiar credenciales ≠ exigir universalmente una sesión previamente autenticada**

del mismo modo que:

**cambiar credenciales ≠ recuperar credenciales**.

---

## 7. Flujo principal

El flujo principal representa un cambio de credenciales completado satisfactoriamente.

No presupone:

* un tipo concreto de credencial;
* la existencia de una contraseña;
* el conocimiento de una credencial anterior;
* un canal determinado;
* ni un mecanismo técnico específico de autenticación.

### 7.1. Solicitud de cambio

1. El `Usuario` inicia el cambio de sus propias credenciales o evidencias de autenticación.

2. El Sistema identifica la identidad de acceso sobre la que se solicita realizar el cambio.

3. El Sistema determina el mecanismo de cambio aplicable.

4. El Sistema determina las condiciones funcionales y de seguridad necesarias para realizar el cambio.

### 7.2. Acreditación de legitimidad

5. El Sistema solicita al `Usuario` la actuación o evidencia necesaria para acreditar su legitimidad conforme al mecanismo y contexto aplicables.

6. El `Usuario` aporta o realiza la actuación requerida.

7. El Sistema evalúa si la legitimidad resulta suficientemente acreditada para permitir el cambio.

8. La legitimidad resulta suficientemente acreditada.

La acreditación podrá apoyarse, según corresponda, en:

* un contexto autenticado existente;
* credenciales o evidencias admitidas;
* credenciales provisionales;
* un mecanismo específico de confirmación;
* u otras condiciones válidas definidas por las fuentes responsables.

No deberá exigirse universalmente el conocimiento de la credencial anterior.

### 7.3. Propuesta de nuevas credenciales

9. El Sistema habilita la introducción o establecimiento de las nuevas credenciales o evidencias conforme al mecanismo aplicable.

10. El Sistema solicita al `Usuario` las nuevas credenciales o evidencias necesarias.

11. El `Usuario` aporta las nuevas credenciales o evidencias propuestas.

12. El Sistema valida la propuesta conforme a las condiciones funcionales y de seguridad aplicables.

13. Las nuevas credenciales o evidencias resultan válidas.

### 7.4. Aplicación del cambio

14. El Sistema aplica la sustitución de las credenciales o evidencias correspondientes.

15. El Sistema determina el estado efectivo resultante de las credenciales.

16. El Sistema determina que el cambio se ha completado satisfactoriamente.

Cuando las credenciales sustituidas tengan carácter provisional:

17. el Sistema deberá dejar sin efecto su utilización posterior conforme al mecanismo aplicable;

18. y las nuevas credenciales o evidencias pasarán a ocupar la condición que funcionalmente corresponda sin conservar automáticamente el carácter provisional anterior.

### 7.5. Trazabilidad

19. El Sistema conserva la trazabilidad exigible del cambio realizado.

La trazabilidad deberá permitir determinar suficientemente:

* el `Usuario` afectado;
* que la actuación corresponde a un cambio de sus propias credenciales;
* el Resultado;
* las circunstancias funcionalmente relevantes;
* y la información necesaria para interpretar posteriormente la actuación.

La trazabilidad no deberá conservar innecesariamente:

* credenciales en claro;
* secretos reutilizables;
* ni otra información sensible cuyo almacenamiento no resulte necesario para interpretar la actuación.

### 7.6. Resultado

20. El Sistema informa al `Usuario` de que el cambio se ha completado satisfactoriamente.

21. El caso de uso finaliza.

El Resultado satisfactorio significa que las credenciales o evidencias cuya sustitución debía realizarse han sido modificadas conforme al mecanismo aplicable.

No significa automáticamente:

* que se haya iniciado una nueva sesión;
* que se haya creado un nuevo contexto autenticado;
* que se mantengan necesariamente todos los contextos autenticados anteriores;
* que se invaliden necesariamente todos los contextos autenticados anteriores;
* que se haya modificado el Estado funcional del `Usuario`;
* ni que se haya concedido autorización adicional.

---

## 8. Flujos alternativos

### A1. Cambio obligatorio por credenciales provisionales

Este flujo se origina en el paso 1 cuando el cambio no responde a una decisión voluntaria ordinaria, sino a la obligación de sustituir unas credenciales provisionales establecidas mediante restablecimiento administrativo.

1. El Sistema determina que las credenciales utilizadas o asociadas al acceso tienen carácter provisional.

2. El Sistema informa al `Usuario` de que dichas credenciales deben ser sustituidas.

3. El Sistema impide considerar las credenciales provisionales como credenciales ordinarias definitivas por el mero hecho de haber sido utilizadas satisfactoriamente.

4. El flujo continúa en el paso 3 del flujo principal para determinar el mecanismo de cambio aplicable.

5. Cuando el cambio se completa satisfactoriamente, las credenciales provisionales dejan de resultar utilizables conforme al mecanismo aplicable.

6. El caso continúa hasta completar la trazabilidad y comunicar el Resultado.

Este flujo no incorpora dentro de `CU-004` el restablecimiento administrativo que originó las credenciales provisionales.

---

### A2. Cambio obligatorio por condición de seguridad

Este flujo se origina cuando una regla de seguridad aplicable exige sustituir las credenciales vigentes.

1. El Sistema determina que existe una obligación de cambio.

2. El Sistema informa al `Usuario` de la necesidad de sustituir sus credenciales sin revelar información sensible innecesaria.

3. El flujo continúa en el paso 3 del flujo principal para determinar el mecanismo de cambio aplicable.

La causa concreta que obliga al cambio deberá proceder de la fuente responsable correspondiente.

`CU-004` no deberá inventar por sí mismo:

* caducidades;
* periodicidades;
* número de usos;
* políticas de complejidad;
* causas de compromiso;
* ni otros criterios concretos

que no se encuentren definidos por una fuente responsable.

---

### A3. Legitimidad acreditada mediante un contexto existente

Este flujo se origina en el paso 5 cuando el mecanismo aplicable permite utilizar un contexto previamente establecido para acreditar suficientemente la legitimidad del `Usuario`.

1. El Sistema comprueba las condiciones necesarias del contexto aplicable.

2. El contexto resulta suficiente para permitir el cambio.

3. No se exige artificialmente una nueva acreditación equivalente cuando las reglas aplicables no la requieran.

4. El flujo continúa en el paso 9.

La existencia de este flujo no establece que todo contexto autenticado sea universalmente suficiente para cambiar credenciales.

---

### A4. Acreditación adicional de legitimidad

Este flujo se origina en el paso 5 cuando el contexto disponible no resulta suficiente por sí solo y el mecanismo aplicable requiere una acreditación adicional.

1. El Sistema solicita la evidencia o actuación adicional correspondiente.

2. El `Usuario` aporta o realiza dicha actuación.

3. El Sistema evalúa el Resultado.

4. Si la legitimidad queda suficientemente acreditada, el flujo continúa en el paso 9.

5. Si no queda suficientemente acreditada, se aplica la excepción correspondiente.

Este flujo no presupone qué mecanismo concreto deberá utilizarse.

---

### A5. Propuesta de nuevas credenciales no válida

Este flujo se origina en el paso 12.

1. El Sistema determina que las nuevas credenciales o evidencias propuestas no satisfacen las condiciones aplicables.

2. El Sistema informa al `Usuario` de que la propuesta no puede aceptarse.

3. La información proporcionada deberá ser suficiente para permitir una nueva propuesta cuando resulte procedente, sin revelar información sensible innecesaria ni detalles internos de seguridad.

4. El Sistema permite al `Usuario` aportar una nueva propuesta cuando las reglas aplicables lo permitan.

5. El flujo retorna al paso 10.

La repetición no deberá ser ilimitada cuando una regla de seguridad establezca restricciones aplicables.

`CU-004` no determina por sí mismo un número máximo universal de intentos.

---

### A6. Solicitud de cancelación

Este flujo puede originarse cuando el `Usuario` solicita cancelar después de que exista una propuesta válida y antes de que pueda darse por finalizado el procedimiento de cambio.

1. El `Usuario` solicita cancelar la actuación.

2. El Sistema determina si el cambio todavía puede cancelarse sin producir un estado incoherente ni contradecir una modificación que pudiera encontrarse ya en curso o aplicada.

3. Si la cancelación todavía resulta posible:

   a. no se aplican las nuevas credenciales propuestas;

   b. las credenciales anteriores mantienen el estado efectivo que les corresponda;

   c. cualquier obligación previa de cambio continúa existiendo cuando siga siendo aplicable;

   d. las credenciales provisionales conservan su carácter provisional cuando todavía lo tengan;

   e. el Sistema conserva la trazabilidad de la cancelación cuando resulte exigible;

   f. el Sistema informa al `Usuario` de que el cambio ha sido cancelado;

   g. y el caso finaliza con el Resultado funcional:

   `Cambio cancelado`.

4. Si el cambio ya no resulta cancelable:

   a. la solicitud del `Usuario` no se considera una cancelación efectiva;

   b. no deberá comunicarse:

   `Cambio cancelado`;

   c. tampoco deberá suponerse automáticamente:

   `Cambio completado`;

   d. no deberá repetirse automáticamente la aplicación del cambio;

   e. el Sistema deberá determinar el estado efectivo realmente alcanzado;

   f. y el recorrido continuará conforme al Resultado determinado mediante el tratamiento ordinario de estado efectivo.

Por tanto:

**solicitud de cancelación ≠ cancelación efectiva**

y:

**cambio ya no cancelable ≠ cambio necesariamente realizado**.

Cuando las credenciales anteriores sean provisionales y la cancelación resulte efectiva, continuará existiendo la obligación de sustituirlas mientras siga siendo aplicable.

La solicitud de cancelación recibida cuando el cambio ya no resulte cancelable no deberá utilizarse para inferir el estado de las credenciales.

---

### A7. Estado efectivo inicialmente indeterminado

Este flujo se origina después de intentar aplicar el cambio cuando una interrupción o fallo impide conocer inmediatamente si la modificación llegó a producirse.

1. El Sistema no presume automáticamente que el cambio haya fallado.

2. Tampoco presume automáticamente que haya tenido éxito.

3. El Sistema intenta determinar el estado efectivo de las credenciales mediante los mecanismos permitidos.

4. Mientras el estado no pueda determinarse suficientemente, el Resultado se mantiene como no confirmado o pendiente conforme al modelo aplicable.

5. El Sistema evita repetir automáticamente la modificación cuando ello pueda producir un Resultado distinto o incoherente.

6. Cuando el estado efectivo pueda determinarse:

    * si el cambio se realizó, se continúa con la trazabilidad y comunicación del Resultado correspondiente;
    * si no se realizó, se conserva el estado anterior que resulte efectivo y se informa del Resultado correspondiente.

7. Si el estado no puede determinarse mediante el tratamiento ordinario, se aplica la excepción de incidencia correspondiente.

---

## 9. Excepciones

### E1. No puede identificarse suficientemente la identidad de acceso

El Sistema no puede determinar de forma suficientemente fiable sobre qué identidad de acceso pretende realizarse el cambio.

El cambio no deberá aplicarse.

El Sistema deberá finalizar o mantener pendiente la actuación conforme al mecanismo aplicable sin modificar credenciales de una identidad no suficientemente determinada.

---

### E2. Legitimidad insuficiente

El `Usuario` no consigue acreditar suficientemente su legitimidad para realizar el cambio.

El Sistema:

* no deberá aplicar las nuevas credenciales;
* no deberá degradar las condiciones de seguridad para completar artificialmente la actuación;
* deberá conservar la trazabilidad exigible;
* e informará del Resultado sin revelar información sensible innecesaria.

La falta de legitimidad para `CU-004` no deberá resolverse incorporando implícitamente el flujo completo de `CU-003 — Recuperar credenciales`.

Cuando corresponda, el `Usuario` podrá iniciar separadamente el caso de uso responsable de recuperación.

La finalización de `CU-004` por legitimidad insuficiente no impide que posteriormente pueda iniciarse `CU-003 — Recuperar credenciales` y, una vez recuperadas las condiciones necesarias, volver a iniciarse `CU-004`.

---

### E3. Mecanismo de cambio no disponible

El mecanismo necesario para realizar el cambio no se encuentra disponible.

El Sistema no deberá:

* omitir controles obligatorios;
* utilizar un mecanismo no autorizado;
* ni considerar completado el cambio sin disponer de garantías suficientes sobre su Resultado.

La actuación podrá:

* mantenerse pendiente;
* finalizar sin cambio;
* o requerir otro procedimiento permitido

conforme a las reglas aplicables.

---

### E4. Fallo al validar las nuevas credenciales

No resulta posible completar correctamente la validación de las nuevas credenciales o evidencias por una causa distinta de una propuesta ordinariamente no válida.

El Sistema no deberá aplicar el cambio mientras no pueda determinar que las condiciones necesarias se encuentran satisfechas.

Cuando el fallo represente una incidencia deberá aplicarse el tratamiento correspondiente.

---

### E5. Fallo durante la aplicación del cambio

Se produce un fallo o interrupción durante la sustitución de las credenciales.

El Sistema deberá intentar determinar el estado efectivo resultante antes de informar de un Resultado definitivo.

No deberá afirmar que:

* las credenciales anteriores siguen vigentes;
* las nuevas credenciales ya están vigentes;
* ni el cambio ha fallado o tenido éxito

mientras dicho estado no pueda determinarse suficientemente.

Se continuará mediante el tratamiento definido para el estado efectivo inicialmente indeterminado.

---

### E6. No puede conservarse la trazabilidad obligatoria

Cuando la actuación requiera trazabilidad obligatoria y esta no pueda conservarse con garantías suficientes, el Sistema no deberá considerar completado ordinariamente el procedimiento cuando todavía sea posible impedir su aplicación.

Si el cambio ya hubiera podido producirse antes de detectarse el fallo de trazabilidad:

1. no deberá revertirse automáticamente sin conocer el estado efectivo;
2. deberá determinarse, cuando resulte posible, el estado real de las credenciales;
3. deberá conservarse la información alternativa permitida para diagnóstico o recuperación de la trazabilidad;
4. y deberá originarse la incidencia correspondiente cuando proceda.

La trazabilidad y el estado efectivo de las credenciales deberán mantenerse conceptualmente diferenciados.

---

### E7. Incidencia que impide completar el cambio de forma segura

Se produce una incidencia técnica, funcional o de seguridad que impide continuar el cambio con garantías suficientes.

El Sistema deberá:

* impedir que la incidencia degrade las condiciones de seguridad;
* conservar la información necesaria para su diagnóstico sin exponer innecesariamente información sensible;
* informar al `Usuario` de que la actuación no puede completarse o no puede confirmarse;
* y originar la comunicación de incidencia correspondiente cuando las reglas aplicables lo exijan.

Cuando una incidencia se repita o persista hasta impedir el uso normal del Sistema, deberá aplicarse el tratamiento transversal de incidencias vigente.

---

### E8. Interrupción o pérdida de disponibilidad

La actuación se interrumpe antes de finalizar por pérdida de disponibilidad, conectividad u otra condición necesaria.

Si el cambio todavía no se había aplicado, no deberá considerarse completado.

Si pudiera haberse iniciado o completado la modificación, deberá determinarse posteriormente el estado efectivo antes de permitir una repetición que pueda producir incoherencia.

El comportamiento concreto offline o de sincronización no se define en este caso de uso y deberá respetar las decisiones arquitectónicas responsables.

---

## 10. Postcondiciones

### 10.1. En caso de éxito

Cuando `CU-004` finaliza satisfactoriamente:

* las nuevas credenciales o evidencias han sustituido a las anteriores conforme al mecanismo aplicable;
* el estado efectivo del cambio ha podido determinarse suficientemente;
* las credenciales sustituidas han dejado de resultar utilizables cuando así corresponda al mecanismo;
* las credenciales provisionales que originaron un cambio obligatorio han dejado de resultar utilizables conforme a las condiciones aplicables;
* se ha conservado la trazabilidad exigible;
* y el `Usuario` ha recibido información suficiente sobre el Resultado.

El cambio satisfactorio no deberá modificar automáticamente:

* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* autorización funcional;
* habilitación mediante `Configuracion`;
* ni Estado funcional del `Usuario`.

Tampoco deberá interpretarse automáticamente como:

* inicio de sesión;
* creación de un contexto autenticado;
* recuperación de credenciales;
* ni restablecimiento administrativo.

### 10.2. En caso de propuesta no válida

Cuando las nuevas credenciales propuestas no resulten válidas y no se haya aplicado ninguna modificación:

* las credenciales anteriores conservarán el estado efectivo que les corresponda;
* no se considerará completado el cambio;
* y el `Usuario` podrá realizar una nueva propuesta cuando las reglas aplicables lo permitan.

Si las credenciales anteriores son provisionales, conservarán dicha condición y la obligación de sustituirlas permanecerá vigente.

### 10.3. En caso de cancelación

Cuando el `Usuario` cancele antes de la aplicación efectiva:

* no deberán establecerse las nuevas credenciales propuestas;
* las credenciales anteriores conservarán el estado que les corresponda;
* y cualquier obligación previa de cambio continuará existiendo cuando siga siendo aplicable.

La cancelación no deberá convertir unas credenciales provisionales en definitivas.

### 10.4. En caso de fallo sin modificación

Cuando pueda determinarse suficientemente que el cambio no llegó a aplicarse:

* las credenciales anteriores conservarán el estado efectivo que corresponda;
* las nuevas credenciales propuestas no deberán considerarse vigentes;
* el cambio no se considerará satisfactorio;
* y deberá conservarse la trazabilidad exigible del intento cuando corresponda.

### 10.5. En caso de estado indeterminado

Cuando no pueda determinarse inmediatamente si la modificación llegó a aplicarse:

* no deberá comunicarse un éxito o fallo definitivo sin evidencia suficiente;
* no deberá repetirse automáticamente una modificación potencialmente ya aplicada;
* deberá intentarse determinar posteriormente el estado efectivo;
* y deberá conservarse la trazabilidad e incidencia correspondiente conforme a las reglas aplicables.

### 10.6. Contextos autenticados existentes

La existencia de otros contextos autenticados en el momento del cambio no deberá impedir por sí misma la sustitución de las credenciales.

Cuando existan dichos contextos, `CU-004` no provocará automáticamente su cierre como consecuencia ordinaria del cambio de credenciales.

Por tanto, un cambio satisfactorio:

* no finalizará automáticamente otros contextos autenticados existentes;
* no creará automáticamente un nuevo contexto autenticado;
* y no modificará por sí mismo el alcance o autorización de los contextos existentes.

El cierre de un contexto autenticado constituye un comportamiento funcional diferenciado y deberá realizarse conforme a las reglas y casos de uso responsables cuando corresponda.

Esta decisión no impide que una regla de seguridad posterior pueda establecer expresamente la finalización de uno o varios contextos ante una circunstancia específica que lo justifique.

### 10.7. Invariantes

Con independencia del Resultado:

* no deberán revelarse innecesariamente credenciales o secretos;
* no deberá exigirse universalmente conocer la credencial anterior;
* no deberá modificarse la identidad funcional del `Usuario`;
* no deberán modificarse automáticamente Roles o Permisos;
* no deberá concederse automáticamente autorización adicional;
* no deberá modificarse automáticamente el Estado funcional del `Usuario`;
* y no deberá reinterpretarse el cambio de credenciales como recuperación, autenticación o restablecimiento administrativo.


---

## 11. Reglas de negocio relacionadas

### 11.1. Regla principal

La regla de negocio principal de:

`CU-004 — Cambiar credenciales`

es:

`RN-SEG-012 — Cambio de credenciales`

Esta regla establece el marco funcional específico para la sustitución de las propias credenciales o evidencias de autenticación.

`CU-004` deberá respetarla durante todo su comportamiento.

### 11.2. `RN-SEG-006 — Autenticación de Usuario`

`RN-SEG-006` constituye una regla relacionada y contextual.

Deberán mantenerse diferenciados:

**cambio de credenciales**

y:

**autenticación de Usuario**.

Un cambio satisfactorio de credenciales no deberá interpretarse automáticamente como una autenticación satisfactoria ni deberá establecer por sí mismo un nuevo contexto autenticado.

Del mismo modo, la autenticación mediante unas credenciales determinadas no deberá interpretarse como cambio de dichas credenciales.

### 11.3. `RN-SEG-007 — Trazabilidad de acceso y cierre de sesión`

`RN-SEG-007` constituye una referencia transversal de trazabilidad dentro del ámbito de seguridad.

`CU-004` deberá conservar la trazabilidad que corresponda al cambio de credenciales conforme a las reglas responsables.

La información conservada deberá permitir interpretar suficientemente la actuación sin almacenar innecesariamente secretos o credenciales reutilizables.

### 11.4. `RN-SEG-008 — Tratamiento de fallos que impiden el acceso seguro`

`RN-SEG-008` resulta aplicable cuando una incidencia impida realizar o completar el cambio con garantías suficientes.

Los errores ordinarios del `Usuario` no deberán convertirse automáticamente en incidencias técnicas.

Cuando una incidencia:

* requiera intervención;
* se repita;
* persista;
* o llegue a impedir el uso normal del Sistema,

deberá recibir el tratamiento transversal correspondiente.

### 11.5. `RN-SEG-009 — Mensaje genérico ante fallo de autenticación`

`RN-SEG-009` resulta contextual cuando durante el cambio sea necesario tratar información cuya exposición pudiera revelar innecesariamente:

* existencia de una identidad;
* validez de credenciales;
* condiciones funcionales de acceso;
* u otra información sensible.

`CU-004` no deberá utilizar los mensajes dirigidos al actor para revelar detalles internos de seguridad.

Esta regla no obliga a utilizar el mismo mensaje para cualquier error de validación de unas nuevas credenciales cuando pueda informarse de forma segura sobre las condiciones que la nueva propuesta debe satisfacer.

### 11.6. `RN-SEG-010 — Cierre de sesión de Usuario`

`RN-SEG-010` constituye una regla relacionada únicamente para mantener diferenciados:

**cambio de credenciales**

y:

**cierre de sesión**.

`CU-004` no cerrará automáticamente otros contextos autenticados existentes como consecuencia ordinaria de un cambio satisfactorio.

Cuando un contexto deba finalizar por una causa específica, su cierre deberá tratarse conforme a la fuente responsable correspondiente.

### 11.7. `RN-SEG-011 — Recuperación de credenciales`

`RN-SEG-011` constituye una regla relacionada por frontera funcional.

Deberán mantenerse diferenciados:

**recuperar credenciales**

y:

**cambiar credenciales**.

Cuando el `Usuario` no pueda acreditar la legitimidad necesaria para realizar `CU-004` y necesite recuperar previamente su capacidad de acceso, deberá utilizarse el comportamiento funcional correspondiente a:

`CU-003 — Recuperar credenciales`.

`CU-004` no incorporará implícitamente el flujo completo de recuperación.

### 11.8. `RN-SEG-013 — Restablecimiento administrativo de credenciales`

`RN-SEG-013` resulta directamente relacionada cuando el cambio se produce después de un restablecimiento administrativo.

Las credenciales o evidencias establecidas administrativamente:

* tienen carácter provisional;
* no requieren que el `Administrador del Sistema` conozca la credencial anterior;
* deben permitir al `Usuario` recuperar el uso necesario de su identidad de acceso;
* y deben ser sustituidas posteriormente por el propio `Usuario`.

`CU-004` constituye el comportamiento funcional mediante el que el `Usuario` realiza dicha sustitución.

La relación no convierte el restablecimiento administrativo en parte de `CU-004`.

### 11.9. `RN-AUD-003 — Auditoría de acciones relevantes`

El cambio de credenciales constituye una actuación de seguridad cuya relevancia podrá requerir registro mediante `Auditoria`.

Cuando resulte auditable, deberá conservarse la información necesaria para interpretar la actuación sin convertir `Auditoria` en sustituto del estado funcional real de las credenciales.

### 11.10. Síntesis

Las reglas principales, directas o contextualmente relacionadas son:

| Regla | Función dentro de `CU-004` |
| ------------ | --------------------------------------------------------------------------- |
| `RN-SEG-012` | Regla específica y principal del cambio de credenciales |
| `RN-SEG-006` | Mantener diferenciado el cambio de la autenticación |
| `RN-SEG-007` | Trazabilidad transversal del ámbito de acceso |
| `RN-SEG-008` | Tratamiento de incidencias que impidan una actuación segura |
| `RN-SEG-009` | Protección frente a revelación innecesaria de información sensible |
| `RN-SEG-010` | Mantener diferenciado el cambio del cierre de sesión |
| `RN-SEG-011` | Mantener diferenciado el cambio de la recuperación |
| `RN-SEG-013` | Regular el origen provisional cuando exista restablecimiento administrativo |
| `RN-AUD-003` | Auditoría de la actuación cuando su relevancia lo requiera |

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisito principal

El requisito funcional principal es:

`RF-SEG-006 — Cambiar credenciales`

Este requisito justifica directamente la existencia de:

`CU-004 — Cambiar credenciales`.

El caso de uso desarrolla el objetivo funcional del actor sin sustituir al requisito como fuente responsable.

### 12.2. `RF-SEG-003 — Autenticar Usuario`

`RF-SEG-003` resulta relacionado para mantener diferenciados:

* acreditación de identidad para autenticarse;
* legitimidad suficiente para cambiar credenciales;
* y Resultado del cambio.

`CU-004` no deberá asumir que un cambio satisfactorio establece automáticamente un contexto autenticado.

### 12.3. `RF-SEG-005 — Recuperar credenciales`

`RF-SEG-005` delimita el objetivo funcional de recuperación.

Cuando el `Usuario` no pueda utilizar las condiciones ordinarias necesarias para cambiar sus credenciales y deba recuperar previamente su capacidad de acceso, la recuperación deberá realizarse mediante su comportamiento funcional propio.

La existencia de esta posible secuencia no establece por sí misma una relación UML `include` o `extend`.

### 12.4. `RF-SEG-007 — Restablecer administrativamente credenciales`

`RF-SEG-007` resulta directamente relacionado cuando el cambio deriva de credenciales provisionales establecidas por un:

`Administrador del Sistema`.

El restablecimiento administrativo:

* constituye otro objetivo funcional;
* tiene otro actor principal;
* dispone de autorización propia;
* y finaliza dejando unas credenciales provisionales que deberán ser sustituidas posteriormente.

`CU-004` comienza cuando corresponde al propio `Usuario` realizar esa sustitución.

### 12.5. Síntesis

| Requisito | Relación con `CU-004` |
| ------------ | -------------------------------------------------------------------------------------- |
| `RF-SEG-006` | Requisito funcional principal |
| `RF-SEG-003` | Separación respecto de autenticación |
| `RF-SEG-005` | Separación respecto de recuperación |
| `RF-SEG-007` | Relación con credenciales provisionales procedentes de restablecimiento administrativo |

---

## 13. Procesos relacionados

### 13.1. Ausencia de proceso principal específico

Actualmente no se identifica un `PRC` principal específico para:

`CU-004 — Cambiar credenciales`.

La existencia del caso de uso se encuentra suficientemente justificada mediante:

* el objetivo propio del `Usuario`;
* `RF-SEG-006`;
* `RN-SEG-012`;
* y las reglas transversales aplicables.

No deberá crearse un proceso únicamente para conseguir una correspondencia artificial:

`CU` ↔ `PRC`.

### 13.2. `PRC-014 — Gestionar una Comunicación`

`PRC-014` podrá resultar relacionado cuando el cambio origine una necesidad de comunicación independiente de la respuesta inmediata mostrada al `Usuario`.

Cuando exista una comunicación funcional que deba:

* generarse;
* dirigirse a uno o varios destinatarios;
* seleccionar un canal;
* conservar un destino;
* registrar intentos;
* reintentarse;
* o conservar su Resultado,

la responsabilidad sobre dicha comunicación corresponderá a:

`PRC-014 — Gestionar una Comunicación`.

El cambio de credenciales seguirá siendo responsabilidad de `CU-004`.

Por tanto:

**cambio de credenciales**

no equivale a:

**gestión de la comunicación derivada**.

### 13.3. Procesos de seguridad existentes

Los procesos de gestión de asignaciones de seguridad no deberán utilizarse para representar el cambio de credenciales.

En particular, la modificación de:

* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;

constituye un ámbito funcional diferente.

`CU-004` no deberá modificar automáticamente dichos elementos.

### 13.4. Necesidad futura de un proceso específico

Durante la elaboración de `CU-004` no se identifica actualmente una necesidad suficiente para crear un nuevo proceso:

`PRC-NNN — Gestionar credenciales`

o equivalente.

Si posteriormente aparecen múltiples casos de uso, decisiones, estados o coordinaciones que necesiten un proceso funcional común de gestión de credenciales, deberá evaluarse entonces su creación.

No se anticipará dicha necesidad en `CU-004`.

---

## 14. Auditoría

### 14.1. Actuación de seguridad

El cambio de credenciales constituye una actuación relevante del ámbito de seguridad.

Deberá conservarse la trazabilidad necesaria conforme a:

* `RN-SEG-012`;
* las reglas transversales de seguridad aplicables;
* y `RN-AUD-003` cuando corresponda tratar la actuación mediante `Auditoria`.

### 14.2. Información funcionalmente relevante

La trazabilidad deberá permitir determinar suficientemente, cuando corresponda:

* el `Usuario` cuyas credenciales fueron modificadas;
* que la actuación fue un cambio de las propias credenciales;
* el momento o contexto temporal necesario;
* el Resultado;
* si el cambio respondía a una condición funcional relevante, como el carácter provisional de las credenciales anteriores;
* y las incidencias relevantes producidas durante la actuación.

### 14.3. Usuario actor

En `CU-004`, el `Usuario` actor y el `Usuario` cuyas credenciales se modifican corresponden funcionalmente a la misma identidad.

Esta circunstancia diferencia `CU-004` del restablecimiento administrativo, donde deberán distinguirse:

* `Administrador del Sistema` actor;
* y `Usuario` afectado.

### 14.4. Información sensible

La trazabilidad no deberá exigir conservar:

* contraseña anterior en claro;
* contraseña nueva en claro;
* secretos reutilizables;
* códigos utilizables nuevamente;
* evidencias sensibles completas cuando no resulten necesarias;
* ni información cuya conservación aumente innecesariamente el riesgo de seguridad.

Deberá conservarse el hecho y significado de la actuación, no el secreto necesario para reproducirla.

### 14.5. Auditoría no sustituye estado funcional

Un registro de `Auditoria` que indique que se intentó o realizó un cambio no deberá utilizarse por sí solo para afirmar qué credenciales se encuentran efectivamente vigentes cuando exista incertidumbre sobre el Resultado.

Deberán mantenerse diferenciados:

**registro de la actuación**

y:

**estado efectivo de las credenciales**.

---

## 15. Notificaciones y comunicaciones

### 15.1. Información inmediata al `Usuario`

El Sistema deberá informar al `Usuario` del Resultado relevante de la actuación.

Como mínimo deberá poder diferenciar funcionalmente:

* cambio completado;
* propuesta no aceptada;
* cambio no completado;
* cancelación;
* imposibilidad temporal de completar la actuación;
* o Resultado todavía no confirmado cuando exista incertidumbre real.

La información mostrada no deberá revelar innecesariamente detalles internos de seguridad.

### 15.2. Credenciales provisionales

Cuando el `Usuario` se encuentre utilizando credenciales provisionales, deberá recibir información suficiente para comprender que:

* dichas credenciales no son definitivas;
* deben ser sustituidas;
* y el acceso ordinario requiere completar el cambio conforme a las condiciones aplicables.

La comunicación no deberá exponer innecesariamente las propias credenciales provisionales.

### 15.3. Confirmación del cambio

Cuando resulte funcionalmente necesario comunicar de forma independiente que las credenciales han sido modificadas, podrá originarse una comunicación mediante:

`PRC-014 — Gestionar una Comunicación`.

Dicha comunicación deberá informar del hecho relevante sin incluir:

* credenciales nuevas;
* credenciales anteriores;
* secretos reutilizables;
* ni información que permita sustituir la acreditación legítima del `Usuario`.

### 15.4. Incidencias

Cuando un fallo constituya una incidencia que requiera intervención técnica o administrativa, deberá poder originarse la comunicación correspondiente conforme al mecanismo vigente.

Los errores ordinarios de validación o una propuesta de nuevas credenciales no válida no deberán generar automáticamente una comunicación individual al:

* `Gestor`;
* o `Administrador del Sistema`.

Cuando una incidencia se repita o persista hasta impedir el uso normal del Sistema, se aplicarán las reglas transversales vigentes de escalado y comunicación.

### 15.5. Canal

`CU-004` no determina:

* correo electrónico;
* SMS;
* llamada;
* notificación interna;
* aplicación móvil;
* canal externo;
* ni otro medio concreto.

Cuando deba gestionarse una comunicación independiente, la selección del canal efectivo corresponderá a las fuentes responsables de comunicación.

### 15.6. Comunicación y hecho funcional

La comunicación de un cambio no constituye el cambio.

Por tanto:

**credenciales modificadas**

no equivale a:

**Notificacion enviada**.

Un fallo posterior en una comunicación no deberá revertir automáticamente un cambio de credenciales que ya se haya completado correctamente.

---

## 16. Conceptos del dominio implicados

### 16.1. `Usuario`

`Usuario` constituye el concepto central del caso de uso.

Representa la identidad de acceso cuyas propias credenciales o evidencias se modifican.

La asociación de `Usuario` con `Persona` no deberá constituir una condición universal para cambiar credenciales salvo que una regla responsable establezca lo contrario para un mecanismo concreto.

### 16.2. Identidad de acceso

La identidad de acceso permite determinar sobre qué cuenta o identidad se realiza la actuación.

Deberá mantenerse diferenciada de:

* `Persona`;
* Rol;
* función de dominio;
* y credenciales concretas.

Cambiar las credenciales no significa cambiar automáticamente la identidad de acceso.

### 16.3. Credenciales

Las credenciales o evidencias permiten acreditar la identidad conforme al mecanismo de autenticación aplicable.

`CU-004` no presupone una representación técnica concreta.

Por tanto, el término:

`credenciales`

no deberá traducirse automáticamente en:

* atributo `password`;
* tabla concreta;
* token;
* certificado;
* clave;
* código;
* ni otra estructura técnica

sin que la fuente responsable lo determine.

### 16.4. Credenciales provisionales

Las credenciales provisionales constituyen credenciales o evidencias sustitutorias establecidas mediante restablecimiento administrativo y destinadas a permitir al `Usuario` recuperar el uso necesario de su identidad de acceso y sustituirlas posteriormente.

Su utilización satisfactoria no elimina por sí misma su carácter provisional.

`CU-004` permite realizar la sustitución posterior.

### 16.5. Autenticación

La autenticación constituye el proceso mediante el que se acredita suficientemente una identidad para establecer un contexto autenticado.

Deberá mantenerse diferenciada del cambio de credenciales.

### 16.6. Contexto autenticado

Un contexto autenticado representa el contexto de acceso establecido después de una autenticación satisfactoria.

Puede resultar relevante para acreditar legitimidad en determinados mecanismos de cambio.

Su existencia no constituye una precondición universal de `CU-004`.

El cambio de credenciales no cerrará automáticamente otros contextos autenticados existentes.

### 16.7. Legitimidad

La legitimidad representa la suficiencia funcional necesaria para permitir que el actor cambie las credenciales correspondientes.

No deberá identificarse automáticamente con:

* conocimiento de una contraseña anterior;
* existencia de sesión;
* autorización general;
* Rol concreto;
* ni mecanismo técnico determinado.

### 16.8. Resultado

`Resultado` permite expresar la consecuencia funcional de la actuación.

Deberá poder diferenciar suficientemente:

* cambio satisfactorio;
* cambio no realizado;
* cancelación;
* propuesta no aceptada;
* fallo;
* incidencia;
* o situación no confirmada

cuando dichas diferencias resulten necesarias para interpretar el comportamiento.

### 16.9. `Auditoria`

`Auditoria` podrá conservar las actuaciones relevantes del cambio cuando corresponda.

No sustituirá:

* el estado efectivo de las credenciales;
* la identidad de acceso;
* el Resultado funcional;
* ni la información necesaria para interpretar la situación real del `Usuario`.

### 16.10. `Notificacion`

`Notificacion` podrá utilizarse cuando el cambio origine una comunicación que deba gestionarse independientemente.

No constituye la modificación de las credenciales.

### 16.11. Incidencia

Una incidencia representa una situación que requiere tratamiento adicional porque impide o compromete el comportamiento ordinario.

No todo error del `Usuario` constituye una incidencia.

Deberán mantenerse diferenciados:

* propuesta no válida;
* legitimidad insuficiente;
* cancelación;
* fallo ordinario;
* incidencia aislada;
* e incidencia persistente.

### 16.12. Conceptos que no se modifican automáticamente

La ejecución de `CU-004` no deberá modificar automáticamente:

* `Persona`;
* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* `Configuracion`;
* Estado funcional del `Usuario`;
* ni demás conceptos de autorización o dominio no responsables de las credenciales.

La coincidencia temporal entre un cambio de credenciales y otra modificación funcional no deberá convertir ambas actuaciones en un único hecho.

---

## 17. Relaciones con otros casos de uso

### 17.1. `CU-001 — Iniciar sesión`

`CU-004` mantiene una relación funcional con:

`CU-001 — Iniciar sesión`

pero ambos casos persiguen objetivos independientes.

`CU-001` permite intentar establecer un contexto autenticado.

`CU-004` permite sustituir las propias credenciales o evidencias de autenticación.

Un cambio satisfactorio no deberá interpretarse automáticamente como:

* autenticación satisfactoria;
* creación de un nuevo contexto autenticado;
* ni inicio de una nueva sesión.

Cuando el `Usuario` necesite autenticarse posteriormente con las nuevas credenciales, deberá hacerlo mediante el comportamiento funcional responsable de:

`CU-001 — Iniciar sesión`.

No se establece una relación UML `include` o `extend` entre ambos casos.

### 17.2. `CU-002 — Cerrar sesión`

`CU-002 — Cerrar sesión`

deberá mantenerse diferenciado de `CU-004`.

El cambio de credenciales no cerrará automáticamente otros contextos autenticados que pudieran existir.

Cuando el `Usuario` desee finalizar voluntariamente un contexto autenticado deberá utilizar el comportamiento correspondiente a:

`CU-002 — Cerrar sesión`.

Del mismo modo, cuando un contexto deba finalizar por una causa específica de seguridad, deberá aplicarse la regla responsable correspondiente.

La posible coexistencia temporal entre ambos comportamientos no justifica una relación UML obligatoria.

### 17.3. `CU-003 — Recuperar credenciales`

`CU-004` mantiene una relación funcional especialmente próxima con:

`CU-003 — Recuperar credenciales`

pero ambos casos tienen objetivos distintos.

Conceptualmente:

`CU-003 — Recuperar credenciales`

responde a la necesidad de recuperar la capacidad necesaria para autenticarse cuando las credenciales o evidencias normales no pueden utilizarse.

`CU-004 — Cambiar credenciales`

responde a la necesidad de sustituir las propias credenciales cuando el `Usuario` se encuentra legitimado para realizar el cambio conforme al mecanismo aplicable.

Una recuperación podrá permitir posteriormente un cambio cuando las condiciones resultantes así lo requieran.

Sin embargo:

**recuperar credenciales**

no equivale a:

**cambiar credenciales**.

`CU-004` no incluye el flujo completo de `CU-003`.

`CU-003` tampoco incluye obligatoriamente `CU-004`.

No se establece entre ambos una relación UML:

* `include`;
* `extend`;
* ni generalización.

### 17.4. `CU-005 — Restablecer administrativamente credenciales`

El restablecimiento administrativo de las credenciales de otro `Usuario` constituye un objetivo funcional independiente.

Su actor principal será:

`Administrador del Sistema`.

Su comportamiento se encuentra respaldado actualmente por:

* `RF-SEG-007 — Restablecer administrativamente credenciales`;
* `RN-SEG-013 — Restablecimiento administrativo de credenciales`.

El restablecimiento deberá producir credenciales o evidencias sustitutorias de carácter provisional.

Posteriormente, el propio `Usuario` deberá sustituirlas mediante:

`CU-004 — Cambiar credenciales`.

Por tanto, podrá existir la secuencia funcional:

**restablecimiento administrativo**

→ **utilización de las condiciones provisionales necesarias**

→ **cambio de credenciales por el Usuario**

pero esta secuencia no implica que ambos objetivos deban formar un único caso de uso.

Tampoco justifica por sí misma una relación UML `include` o `extend`.

El objetivo se encuentra documentado como `CU-005 — Restablecer administrativamente credenciales`; `CU-004` no absorbe ni redefine su identidad.

### 17.5. Gestión del Estado del `Usuario`

Bloquear, desbloquear, habilitar, deshabilitar, rehabilitar o modificar administrativamente el Estado funcional de un `Usuario` no forma parte de `CU-004`.

El cambio de credenciales no deberá utilizarse para modificar indirectamente dicho Estado.

Cuando resulte necesario gestionar el Estado del `Usuario`, deberá utilizarse el comportamiento funcional responsable correspondiente.

### 17.6. Gestión de Roles y Permisos

`CU-004` no deberá modificar:

* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* ni demás elementos responsables de autorización.

Cambiar las credenciales de un `Usuario` no modifica por sí mismo qué operaciones se encuentra autorizado a realizar.

### 17.7. Relación UML

No se establece actualmente ninguna relación UML obligatoria:

* `include`;
* `extend`;
* ni generalización

entre `CU-004` y los demás casos citados.

Las relaciones existentes son de:

* trazabilidad;
* delimitación funcional;
* posible precedencia temporal;
* o consecuencia funcional.

Ninguna de ellas justifica actualmente una relación UML adicional entre casos de uso.

---

## 18. Correspondencia UML canónica

### 18.0. Criterio de separación canónico–implementación

Esta sección conserva las decisiones UML propias de este caso de uso: elemento `Use Case`, actores, asociaciones, relaciones, `Documentation` canónica y evaluación de diagramas derivados. La materialización de estos elementos se rige por `NOM-004 — Implementación del modelo UML en Visual Paradigm` y por `CU-004-Implementacion-Visual-Paradigm.md`; este documento conserva únicamente su significado y decisiones UML canónicas.

Las referencias a Visual Paradigm, XMI o imágenes que documenten una revisión ya realizada se consideran evidencia de materialización y no una fuente funcional independiente.

### 18.0.1. Documentation canónica del Use Case

**Name:**

`Cambiar credenciales`

**Documentation:**

`Permite que un Usuario sustituya sus propias credenciales o evidencias de autenticación mediante un procedimiento autorizado, conservando la trazabilidad exigible y diferenciando el cambio de la autenticación, la recuperación y el restablecimiento administrativo.`

### 18.0.2. Documentation canónica de la asociación principal

`El Usuario inicia o atiende la obligación de sustituir sus propias credenciales o evidencias de autenticación dentro de las condiciones aplicables.`

### 18.1. Actor principal

El actor principal de:

`CU-004 — Cambiar credenciales`

será:

`Usuario`.

No deberán crearse actores adicionales como:

* `Usuario autenticado`;
* `Usuario con credenciales provisionales`;
* `Usuario obligado a cambiar credenciales`;
* `Usuario con contraseña caducada`;
* ni equivalentes

únicamente para representar condiciones particulares del flujo.

Estas circunstancias deberán representarse mediante:

* precondiciones;
* disparadores;
* guardas;
* alternativas;
* decisiones;
* o reglas aplicables.

### 18.2. Actores secundarios

No se identifica actualmente ningún actor secundario universalmente necesario.

La eventual participación futura de sistemas externos deberá incorporarse únicamente cuando un mecanismo concreto se encuentre suficientemente definido y dicha participación represente realmente una interacción con una entidad externa al Sistema.

Los componentes internos del Sistema no deberán representarse como actores UML.

### 18.3. `Administrador del Sistema`

`Administrador del Sistema` no deberá representarse como actor participante en `CU-004` únicamente porque unas credenciales provisionales puedan proceder de un restablecimiento administrativo anterior.

El restablecimiento constituye otro objetivo funcional.

En `CU-004`, el cambio posterior lo realiza:

`Usuario`.

### 18.4. Relaciones UML con otros casos

No se representarán inicialmente relaciones:

* `include`;
* `extend`;
* ni generalización

entre `CU-004` y:

* `CU-001 — Iniciar sesión`;
* `CU-002 — Cerrar sesión`;
* `CU-003 — Recuperar credenciales`;
* `CU-005 — Restablecer administrativamente credenciales`;
* ni casos responsables del Estado, Roles o Permisos del `Usuario`.

La secuencia temporal posible entre dos casos no deberá convertirse automáticamente en relación UML.

### 18.5. Activity Diagram relacionado

La complejidad funcional de:

`CU-004 — Cambiar credenciales`

ha justificado la creación de:

`DA-003 — Cambiar credenciales`

conforme a los criterios establecidos por:

`DA-000 — Marco de diagramas de actividad`.

`DA-003` se encuentra:

**Versión 1.1 — Consolidado**.

El Activity Diagram representa especialmente:

- inicio voluntario u obligatorio;
- credenciales ordinarias o provisionales;
- determinación del mecanismo aplicable;
- acreditación de legitimidad;
- legitimidad suficiente o insuficiente;
- propuesta de nuevas credenciales;
- validación;
- nueva propuesta cuando corresponda;
- cancelación;
- aplicación del cambio;
- determinación del estado efectivo;
- Resultado inicialmente indeterminado;
- tratamiento del estado indeterminado;
- tratamiento específico de credenciales provisionales sustituidas;
- trazabilidad;
- incidencias;
- diferenciación de Resultados funcionales;
- y finalización.

La existencia de:

`DA-003`

deriva de la complejidad real del flujo y no de una correspondencia obligatoria:

`1 CU = 1 DA`.

`CU-004`

continúa siendo la fuente funcional principal del comportamiento.

`DA-003`

constituye su representación complementaria mediante Activity Diagram y no sustituye la especificación textual del caso de uso.

### 18.6. Sequence Diagram relacionado

La revisión funcional de:

`CU-004 — Cambiar credenciales`

justificó la creación de:

`DS-004 — Cambiar credenciales`

conforme a:

`DS-000 — Marco de diagramas de secuencia`.

`DS-004` ha sido elaborado utilizando como fuentes principales y complementarias:

* `CU-004 — Cambiar credenciales`;
* `DA-003 — Cambiar credenciales`.

`DA-003` aporta especialmente el recorrido funcional, las decisiones, convergencias, alternativas, incidencias y Resultados que `DS-004` interpreta desde la perspectiva temporal de colaboración entre participantes.

`DS-004` se mantiene en nivel:

**conceptual o de análisis**

y ha sido consolidado después de completar su construcción en Visual Paradigm 17, revisión mediante XMI y contraste documental y transversal.

La existencia de `DS-004` no modifica la responsabilidad de `CU-004` como fuente funcional principal.

### 18.7. Estado de los diagramas derivados

Los diagramas derivados actualmente relacionados con:

`CU-004 — Cambiar credenciales`

son:

* `DA-003 — Cambiar credenciales` — **Consolidado**;
* `DS-004 — Cambiar credenciales` — **Consolidado**.

Ambos utilizan perspectivas complementarias:

`DA-003`

→ recorrido funcional, decisiones, repeticiones, convergencias y Resultados;

`DS-004`

→ participantes, responsabilidades, mensajes, replies, Combined Fragments y orden temporal.

La relación entre ellos no implica transformación uno a uno.

La existencia de `DA-003` y `DS-004` no traslada automáticamente:

* particiones a lifelines;
* acciones a mensajes;
* decisiones a fragmentos combinados;
* conceptos funcionales a participantes;
* ni responsabilidades conceptuales a componentes técnicos.

Cualquier modificación posterior de `CU-004` deberá evaluar el posible impacto sobre ambos diagramas.

### 18.8. Nivel de representación

Los diagramas derivados deberán comenzar en nivel:

**funcional o conceptual / análisis**

según corresponda a la familia documental.

No deberán introducir prematuramente:

* pantallas;
* formularios concretos;
* endpoints;
* controladores;
* ORM;
* tablas;
* transacciones técnicas;
* algoritmos criptográficos;
* mecanismos concretos de almacenamiento de credenciales;
* servicios definitivos;
* ni tecnologías de implementación.

### 18.9. Restricciones de materialización
Cuando se represente `CU-004` en Visual Paradigm 17 deberá conservarse:

* actor `Usuario`;
* denominación exacta `CU-004 — Cambiar credenciales`;
* separación respecto de los demás casos;
* ausencia de relaciones `include` o `extend` no justificadas;
* trazabilidad con las fuentes responsables;
* y coherencia con `NOM-002`.

Los diagramas derivados deberán utilizar igualmente las convenciones UML vigentes.

---

## 19. Criterios de aceptación

`CU-004 — Cambiar credenciales` podrá considerarse funcionalmente satisfecho cuando se cumplan los siguientes criterios.

### CA-01. Solicitud de cambio

El `Usuario` puede iniciar la sustitución de sus propias credenciales cuando las condiciones aplicables lo permitan.

### CA-02. Cambio voluntario

El Sistema permite realizar un cambio voluntario cuando el `Usuario` se encuentra legitimado y las condiciones aplicables se satisfacen.

### CA-03. Cambio obligatorio

El Sistema puede exigir el cambio cuando una regla de seguridad responsable determine dicha obligación.

### CA-04. Credenciales provisionales

Cuando las credenciales procedan de un restablecimiento administrativo y tengan carácter provisional, el Sistema exige su sustitución conforme a las condiciones aplicables antes de que puedan considerarse credenciales ordinarias definitivas.

### CA-05. Legitimidad

El Sistema no aplica el cambio mientras no pueda determinar suficientemente que el actor se encuentra legitimado para modificar las credenciales correspondientes.

### CA-06. Independencia de la credencial anterior

El caso de uso no exige universalmente conocer o aportar la credencial anterior.

La necesidad concreta dependerá del mecanismo aplicable.

### CA-07. Independencia de mecanismo técnico

El caso de uso puede interpretarse sin asumir:

* contraseña;
* correo electrónico;
* SMS;
* token;
* código;
* enlace;
* dispositivo;
* protocolo;
* ni tecnología concreta.

### CA-08. Validación

Las nuevas credenciales o evidencias deben satisfacer las condiciones aplicables antes de ser aceptadas.

### CA-09. Nueva propuesta

Cuando una propuesta no resulte válida y las reglas permitan continuar, el `Usuario` puede realizar una nueva propuesta.

### CA-10. Cancelación

El `Usuario` puede solicitar cancelar el cambio mientras el procedimiento permita realizar dicha solicitud.

Cuando la cancelación todavía sea posible:

* no se aplican las nuevas credenciales propuestas;
* se conserva el estado efectivo anterior que corresponda;
* la actuación finaliza como `Cambio cancelado`;
* y unas credenciales provisionales no se convierten por ello en definitivas.

Cuando el cambio ya no sea cancelable:

* la solicitud no se considera una cancelación efectiva;
* no se comunica `Cambio cancelado`;
* no se presume que el cambio se haya completado;
* no se repite automáticamente la modificación;
* y se determina el estado efectivo realmente alcanzado.

### CA-11. Sustitución efectiva

Un Resultado satisfactorio implica que las nuevas credenciales o evidencias han sustituido a las anteriores conforme al mecanismo aplicable.

### CA-12. Credenciales provisionales anteriores

Después de completar satisfactoriamente el cambio, las credenciales provisionales sustituidas dejan de resultar utilizables conforme al mecanismo aplicable.

### CA-13. Estado efectivo

Ante un fallo durante la modificación, el Sistema no informa de éxito o fracaso definitivo mientras no pueda determinar suficientemente el estado efectivo.

### CA-14. Repetición segura

El Sistema no repite automáticamente una modificación potencialmente ya aplicada cuando dicha repetición pueda producir incoherencia.

### CA-15. Trazabilidad

El cambio conserva la trazabilidad exigible sin almacenar innecesariamente secretos reutilizables.

### CA-16. Resultado comunicado

El `Usuario` recibe información suficiente sobre el Resultado sin exposición innecesaria de información sensible.

### CA-17. Sesiones existentes

Un cambio satisfactorio no cierra automáticamente otros contextos autenticados existentes.

### CA-18. Nueva sesión

Un cambio satisfactorio no crea automáticamente un nuevo contexto autenticado.

### CA-19. Autorización

El cambio no modifica automáticamente:

* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* ni la autorización efectiva del `Usuario`.

### CA-20. Estado funcional

El cambio no modifica automáticamente el Estado funcional del `Usuario`.

### CA-21. Separación respecto de recuperación

El flujo puede distinguirse funcionalmente de:

`CU-003 — Recuperar credenciales`.

### CA-22. Separación respecto del restablecimiento administrativo

El flujo no incorpora como parte propia la actuación mediante la que un `Administrador del Sistema` restablece las credenciales de otro `Usuario`.

### CA-23. Incidencias

Una incidencia no degrada las condiciones de seguridad para conseguir artificialmente completar el cambio.

### CA-24. Comunicaciones

Una comunicación derivada se mantiene diferenciada del hecho funcional de cambiar las credenciales.

### CA-25. Independencia de implementación

La especificación puede implementarse mediante diferentes soluciones técnicas sin alterar su significado funcional.

---

## 20. Cuestiones abiertas y estado funcional

### 20.1. Decisiones consolidadas

Durante la elaboración de `CU-004` se consideran suficientemente consolidadas las siguientes decisiones:

* el actor principal es `Usuario`;
* el objetivo es sustituir las propias credenciales o evidencias de autenticación;
* el cambio puede ser voluntario u obligatorio;
* unas credenciales provisionales deberán sustituirse posteriormente;
* no se exige universalmente conocer la credencial anterior;
* no se presupone contraseña ni mecanismo técnico concreto;
* autenticación y cambio de credenciales son comportamientos diferentes;
* recuperación y cambio de credenciales son comportamientos diferentes;
* restablecimiento administrativo y cambio de credenciales son comportamientos diferentes;
* `Administrador del Sistema` no es actor de `CU-004`;
* el cambio no modifica automáticamente Roles o Permisos;
* el cambio no modifica automáticamente el Estado funcional del `Usuario`;
* el cambio no crea automáticamente un contexto autenticado;
* el cambio no cierra automáticamente otros contextos autenticados existentes;
* no se establece actualmente relación UML `include`, `extend` ni generalización con otros casos;
* no se justifica actualmente crear un `PRC` específico únicamente para este comportamiento;
* se considera útil mantener `DA-003 — Cambiar credenciales` como Activity Diagram consolidado relacionado;
* y se considera útil mantener `DS-004 — Cambiar credenciales` como Sequence Diagram consolidado relacionado.

### 20.2. Cuestiones que permanecen en sus fuentes responsables

`CU-004` no deberá resolver por sí mismo:

* tipos concretos de credenciales;
* mecanismos concretos de autenticación;
* algoritmos criptográficos;
* reglas concretas de composición de contraseñas;
* caducidades concretas;
* número máximo de intentos;
* mecanismos concretos de acreditación adicional;
* mecanismos de almacenamiento;
* mecanismos de sincronización;
* funcionamiento offline específico;
* canales concretos de comunicación;
* ni detalles técnicos de invalidación de una credencial sustituida.

Cuando alguno de estos aspectos resulte necesario deberá definirse en la fuente responsable correspondiente.

### 20.3. Contextos autenticados

Se considera resuelta para este caso la consecuencia ordinaria sobre otros contextos autenticados existentes.

`CU-004`:

* no los cerrará automáticamente;
* no modificará automáticamente su alcance;
* y no creará automáticamente un nuevo contexto autenticado.

Una regla de seguridad posterior podrá establecer un comportamiento diferente para una circunstancia concreta suficientemente justificada sin modificar este principio general mientras dicha excepción permanezca expresamente delimitada.

### 20.4. Restablecimiento administrativo

`CU-005 — Restablecer administrativamente credenciales` se encuentra elaborado y consolidado como objetivo funcional independiente.

La relación con `CU-004` permanece delimitada: unas credenciales provisionales establecidas mediante `CU-005` deberán ser sustituidas posteriormente por el propio `Usuario` mediante `CU-004`, sin que esta secuencia temporal convierta ambos objetivos en un único caso de uso ni justifique por sí misma `include` o `extend`.

Sus fuentes funcionales principales son `RF-SEG-007` y `RN-SEG-013`.

`CU-004` no deberá asumir la responsabilidad de documentar dicho objetivo.

### 20.5. Activity Diagram

La revisión funcional de:

`CU-004 — Cambiar credenciales`

determinó la conveniencia de crear un Activity Diagram.

Dicho diagrama ha sido elaborado como:

`DA-003 — Cambiar credenciales`

y se encuentra:

**Versión 1.1 — Consolidado**.

Su finalidad es representar gráficamente el recorrido funcional del cambio de credenciales, especialmente:

- decisiones;
- alternativas;
- ciclos;
- cancelación;
- aplicación del cambio;
- determinación del estado efectivo;
- estado indeterminado;
- credenciales provisionales;
- trazabilidad;
- incidencias;
- convergencias;
- Resultados;
- y finalización.

`DA-003` constituye una representación complementaria de `CU-004`.

No sustituye este caso de uso como fuente funcional.

### 20.6. Sequence Diagram

La revisión funcional de `CU-004` determinó la conveniencia de disponer de un Sequence Diagram para representar la colaboración temporal entre las responsabilidades conceptuales necesarias para realizar el cambio.

Dicho diagrama ha sido elaborado como:

`DS-004 — Cambiar credenciales`

y se encuentra:

**Versión 1.0 — Consolidado**.

`DS-004` utiliza:

* `CU-004 — Cambiar credenciales` como fuente funcional principal;
* `DA-003 — Cambiar credenciales` como fuente gráfica funcional complementaria.

El Sequence Diagram representa especialmente:

* participantes;
* responsabilidades dinámicas;
* mensajes;
* replies conceptuales;
* alternativas;
* repeticiones;
* cancelación;
* estado efectivo;
* trazabilidad;
* incidencias;
* y comunicación del Resultado.

`DS-004` no sustituye a `CU-004` como especificación funcional ni a `DA-003` como representación principal del recorrido global.

### 20.7. Estado funcional actual

La revisión global de:

`CU-004 — Cambiar credenciales`

se considera completada.

Durante dicha revisión se han comprobado:

* propósito;
* identificación funcional;
* alcance;
* actor principal;
* ausencia de actores secundarios universales no justificados;
* disparadores voluntario y obligatorio;
* tratamiento de credenciales provisionales;
* precondiciones;
* legitimidad;
* independencia respecto del conocimiento universal de la credencial anterior;
* independencia respecto de un mecanismo técnico concreto;
* flujo principal;
* acreditación de legitimidad;
* propuesta y validación de nuevas credenciales;
* nueva propuesta cuando resulte permitida;
* aplicación del cambio;
* diferenciación entre intento de aplicación y Resultado efectivo;
* determinación del estado efectivo;
* tratamiento del estado inicialmente indeterminado;
* ausencia de repetición automática de una modificación potencialmente ya aplicada;
* solicitud de cancelación;
* diferenciación entre solicitud de cancelación y cancelación efectiva;
* cancelación todavía posible;
* cambio ya no cancelable;
* continuidad hacia la determinación del estado efectivo cuando la cancelación ya no pueda hacerse efectiva;
* tratamiento de las credenciales provisionales después de un cambio confirmado;
* excepciones;
* incidencias;
* interrupciones;
* postcondiciones;
* Resultados funcionales;
* trazabilidad;
* auditoría;
* comunicación;
* independencia entre comunicación y hecho funcional;
* relación con reglas de negocio;
* relación con requisitos funcionales;
* relación con procesos;
* relación con conceptos del dominio;
* relación con otros casos de uso;
* ausencia de relaciones `include`, `extend` o generalización no justificadas;
* separación respecto de autenticación;
* separación respecto de cierre de sesión;
* separación respecto de recuperación de credenciales;
* separación respecto del restablecimiento administrativo;
* separación respecto de Estado, Roles y Permisos;
* criterios UML;
* Activity Diagram relacionado;
* Sequence Diagram relacionado;
* criterios de aceptación;
* independencia de implementación;
* contraste con `CU-000`;
* contraste con `RF-000`;
* contraste con `DOM-002`;
* contraste con `DOM-003`;
* contraste con `ARQ-000`;
* contraste con `NOM-001`;
* contraste con `NOM-002`;
* contraste con `DA-000`;
* contraste con `DA-003`;
* contraste con `DS-000`;
* contraste con `DS-004`;
* y coherencia con los casos de uso relacionados.

La elaboración y revisión de:

* `DA-003 — Cambiar credenciales`;
* y `DS-004 — Cambiar credenciales`

ha permitido contrastar gráficamente y temporalmente el comportamiento de `CU-004`.

Durante dicha revisión se detectó y resolvió expresamente la necesidad de distinguir:

**solicitud de cancelación**

de:

**cancelación efectiva**

y de conservar el recorrido:

`[cambio ya no cancelable]`

→ determinación del estado efectivo

sin repetir automáticamente la aplicación del cambio.

Esta precisión se encuentra actualmente alineada entre:

* `CU-004`;
* `DA-003`;
* y `DS-004`.

No permanecen discrepancias funcionales o documentales conocidas que impidan utilizar:

`CU-004 — Cambiar credenciales`

como caso de uso vigente.

Por tratarse de la primera versión consolidada del documento:

`CU-004 — Cambiar credenciales`

queda establecido como:

**Versión 1.0 — Consolidado**.

### 20.8. Continuidad documental

La continuidad documental vigente de:

`CU-004 — Cambiar credenciales`

queda establecida como:

`RF-SEG-006 / RN-SEG-012`

→ `CU-004 — Cambiar credenciales`

→ `DA-003 — Cambiar credenciales`

→ `DS-004 — Cambiar credenciales`.

Cuando intervengan credenciales provisionales deberá mantenerse además la relación con:

`RF-SEG-007 / RN-SEG-013`.

Actualmente:

* `CU-004 — Cambiar credenciales` se encuentra en **Versión 1.0 — Consolidado**;
* `DA-003 — Cambiar credenciales` se encuentra consolidado;
* `DS-004 — Cambiar credenciales` se encuentra consolidado.

Los tres documentos mantienen responsabilidades diferenciadas:

* `CU-004` conserva la especificación funcional principal;
* `DA-003` representa complementariamente el recorrido funcional mediante Activity Diagram;
* `DS-004` representa complementariamente la colaboración temporal mediante Sequence Diagram.

La relación entre ellos no implica correspondencia uno a uno entre sus elementos.

Cualquier modificación posterior de:

* requisitos;
* reglas;
* dominio;
* `CU-004`;
* `DA-003`;
* o `DS-004`

deberá evaluarse para determinar qué documentos o representaciones resultan realmente afectados.

La consolidación no convierte ninguno de estos documentos en inmutable.

Su evolución posterior deberá realizarse conforme a `NOM-001`, conservando trazabilidad, responsabilidad documental y coherencia entre las fuentes afectadas.

---
