# DA-001 — Cerrar sesión

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-001 — Cerrar sesión.jpg>).

**Descripción:** Documenta el flujo funcional conceptual del cierre de sesión, incluyendo decisiones sobre operaciones pendientes, cancelación del cierre, finalización del contexto autenticado, trazabilidad, interrupciones e incidencias.

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación del diagrama](#2-identificación-del-diagrama)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes y trazabilidad](#4-fuentes-y-trazabilidad)
5. [5. Nivel de representación](#5-nivel-de-representación)
6. [6. Particiones y responsabilidades](#6-particiones-y-responsabilidades)
7. [7. Flujo principal](#7-flujo-principal)
8. [8. Operaciones en curso y cambios pendientes](#8-operaciones-en-curso-y-cambios-pendientes)
9. [9. Cancelación del cierre](#9-cancelación-del-cierre)
10. [10. Cierres no voluntarios e interrupciones](#10-cierres-no-voluntarios-e-interrupciones)
11. [11. Información local pendiente de sincronización](#11-información-local-pendiente-de-sincronización)
12. [12. Trazabilidad e incidencias](#12-trazabilidad-e-incidencias)
13. [13. Decisiones de modelado](#13-decisiones-de-modelado)
14. [14. Definición UML canónica](#14-definición-uml-canónica)
15. [15. Correspondencia con el modelo](#15-correspondencia-con-el-modelo)
16. [16. Criterios de validación](#16-criterios-de-validación)
17. [17. Estado y alcance documental](#17-estado-y-alcance-documental)

**Versión:** 1.0 · **Estado:** Consolidado · **Edición de entrega:** 2026-11-19

**Entrega provisional para revisión del tutor — no definitiva.**

## 1. Propósito

Documentar mediante un diagrama de actividad UML el flujo funcional conceptual definido para:

`CU-002 — Cerrar sesión`

El diagrama deberá permitir comprender:

- cómo comienza un cierre voluntario de sesión;
- cómo se identifica el contexto autenticado que debe finalizar;
- cómo se comprueba, cuando resulte funcionalmente posible, la existencia de operaciones en curso o cambios pendientes;
- cómo se diferencia un cierre directo de un cierre que requiere una decisión previa;
- cómo puede cancelarse el cierre antes de finalizar el contexto autenticado;
- cómo continúa el flujo cuando las operaciones pendientes han sido resueltas;
- cómo se finaliza de forma controlada el contexto autenticado;
- cómo se garantiza que el contexto finalizado no continúe utilizándose como sesión válida;
- cómo se conserva la trazabilidad correspondiente;
- cómo se informa al `Usuario`;
- cómo se representan cierres no voluntarios;
- cómo se tratan interrupciones no controladas;
- cómo se mantiene diferenciada la información local pendiente de sincronización;
- y cómo se representan las incidencias que impidan determinar o completar correctamente el cierre.

El objetivo del documento no es definir la implementación técnica del cierre de sesión.

No deberá decidir por sí mismo:

- mecanismo concreto de sesión;
- token;
- cookie;
- almacenamiento local;
- transacción;
- `commit`;
- `rollback`;
- endpoint;
- controlador;
- servicio;
- sincronización técnica;
- mecanismo de recuperación;
- ni tecnología concreta de implementación.

---

## 2. Identificación del diagrama

| Campo                                     | Valor                                                                                                                   |
|-------------------------------------------|-------------------------------------------------------------------------------------------------------------------------|
| **Identificador**                         | `DA-001`                                                                                                                |
| **Nombre**                                | Cerrar sesión                                                                                                           |
| **Tipo UML**                              | Diagrama de actividad                                                                                                   |
| **Nivel**                                 | Funcional o conceptual                                                                                                  |
| **Fuente principal**                      | `CU-002 — Cerrar sesión`                                                                                                |
| **Comportamiento principal**              | Finalización controlada del contexto autenticado y tratamiento de recorridos que puedan impedir o condicionar el cierre |
| **Actor principal**                       | `Usuario`                                                                                                               |
| **Representación en Visual Paradigm 17**  | Creada                                                                                                                  |
| **Nombre previsto en Visual Paradigm 17** | `DA-001 — Cerrar sesión`                                                                                                |

---

## 3. Alcance

### 3.1. Inicio del flujo voluntario

El flujo voluntario comienza cuando un `Usuario` autenticado solicita cerrar su sesión.

El diagrama presupone que existe un contexto autenticado cuya finalización puede solicitarse.

Las precondiciones no deberán representarse automáticamente como actividades anteriores al nodo inicial.

### 3.2. Resultado satisfactorio

El cierre podrá considerarse satisfactorio cuando:

- el contexto autenticado correspondiente haya sido finalizado;
- dicho contexto no pueda continuar utilizándose como sesión válida;
- no se haya reinterpretado automáticamente ninguna operación funcional en curso;
- la trazabilidad aplicable haya sido tratada conforme a las reglas vigentes;
- y el `Usuario` haya sido informado cuando resulte posible.

El éxito del cierre no implica que:

- toda información haya sido sincronizada;
- todas las operaciones previas hayan terminado;
- se hayan guardado cambios;
- se hayan confirmado actuaciones;
- ni se hayan cancelado automáticamente operaciones pendientes.

### 3.3. Cancelación del cierre

El flujo podrá finalizar sin cerrar la sesión cuando el `Usuario` cancele voluntariamente el cierre antes de que el contexto autenticado haya sido finalizado.

En dicho caso:

- el contexto autenticado continuará vigente;
- no se considerará realizado el cierre;
- y las operaciones existentes conservarán la situación que les corresponda.

### 3.4. Cierre condicionado por operaciones pendientes

Cuando existan operaciones en curso o cambios pendientes que puedan resultar afectados, el cierre no deberá decidir automáticamente qué hacer con ellos.

El flujo deberá derivar hacia la responsabilidad funcional correspondiente para determinar las alternativas permitidas.

Solo cuando dicha operación quede en una situación que permita continuar deberá retomarse el cierre del contexto autenticado.

### 3.5. Cierre no voluntario

El diagrama también podrá representar recorridos conceptuales en los que la finalización del contexto autenticado no sea solicitada voluntariamente por el `Usuario`.

Podrán originarse, entre otras causas, por:

- pérdida de las condiciones necesarias para mantener el contexto de forma segura;
- fallo del Sistema;
- decisión de seguridad;
- interrupción no controlada;
- u otra causa definida por las reglas vigentes.

Estos recorridos deberán mantenerse diferenciados del cierre voluntario.

### 3.6. Fuera de alcance

Quedan fuera del alcance de `DA-001`:

- definir cómo se guarda una operación pendiente;
- definir cómo se confirma;
- definir cómo se cancela;
- definir cómo se revierte;
- definir cómo se abandona;
- determinar el Resultado funcional de una operación interrumpida;
- resolver conflictos de sincronización;
- definir mecanismos de reintento;
- definir almacenamiento local;
- definir sesiones HTTP;
- definir tokens;
- definir cookies;
- definir mecanismos de recuperación técnica;
- y cualquier otra decisión propia de implementación.

Cuando una de estas actuaciones sea necesaria, el diagrama deberá representar únicamente la responsabilidad o decisión funcional necesaria para continuar, sin desarrollar internamente el comportamiento ajeno a `CU-002`.

---

## 4. Fuentes y trazabilidad

### 4.1. Fuente principal

La fuente funcional principal es:

`CU-002 — Cerrar sesión`

`DA-001` deberá respetar:

- propósito;
- actor;
- disparador;
- precondiciones;
- flujo principal;
- alternativas;
- excepciones;
- postcondiciones;
- reglas relacionadas;
- y requisitos relacionados

definidos por dicho caso de uso.

El diagrama no deberá modificar silenciosamente el comportamiento de `CU-002`.

### 4.2. Fuentes directas

Se consideran fuentes directas:

- `CU-002 — Cerrar sesión`;
- `RF-SEG-004 — Cerrar sesión de Usuario`;
- `RN-SEG-010 — Cierre de sesión de Usuario`;
- `RN-SEG-007 — Trazabilidad de acceso y cierre de sesión`;
- `RN-SEG-008 — Tratamiento de fallos que impiden el acceso seguro`;
- y las reglas generales de `Auditoria` y comunicación expresamente relacionadas.

Estas fuentes deberán utilizarse únicamente dentro de su responsabilidad correspondiente.

### 4.3. Marco documental del diagrama

`DA-001` deberá aplicar:

`DA-000 — Marco de diagramas de actividad`

especialmente en lo relativo a:

- selección del nivel de representación;
- acciones;
- decisiones;
- guardas;
- convergencias;
- bifurcaciones;
- particiones;
- interrupciones;
- excepciones;
- trazabilidad;
- y relación con Visual Paradigm 17.

### 4.4. Arquitectura y funcionamiento offline

Las decisiones arquitectónicas vigentes relativas a:

- funcionamiento offline;
- conservación de información local;
- sincronización;
- recuperación posterior;
- integridad ante interrupciones;
- y tratamiento seguro de contextos de acceso

podrán condicionar determinados recorridos de `DA-001`.

El diagrama deberá representar únicamente sus consecuencias funcionales consolidadas.

No deberá inventar mecanismos técnicos concretos de recuperación o sincronización.

### 4.5. Trazabilidad

El cierre deberá conservar la trazabilidad aplicable conforme a `RN-SEG-007`.

Deberá mantenerse diferenciada:

- la situación efectiva del contexto autenticado;
- de la posibilidad de registrar correctamente dicha situación.

Un fallo de trazabilidad no deberá reactivar un contexto ya finalizado.

Tampoco deberá permitir declarar como satisfactorio un cierre cuya finalización real no pueda determinarse de forma fiable.

---

## 5. Nivel de representación

### 5.1. Nivel seleccionado

`DA-001` se elaborará inicialmente en nivel:

**funcional o conceptual**

Su objetivo será representar:

- actividades;
- decisiones;
- alternativas;
- recorridos;
- responsabilidades;
- interrupciones;
- y Resultados funcionales

sin comprometer una implementación técnica concreta.

### 5.2. Consecuencias del nivel seleccionado

Las actividades deberán expresarse mediante formulaciones funcionales como:

- solicitar cierre de sesión;
- identificar contexto autenticado;
- comprobar operaciones pendientes;
- advertir al `Usuario`;
- determinar tratamiento de la operación pendiente;
- cancelar cierre;
- finalizar contexto autenticado;
- comprobar que el contexto ya no es válido;
- registrar trazabilidad;
- informar cierre completado;
- determinar situación tras una interrupción.

No deberán incorporarse en esta versión acciones como:

- eliminar token;
- borrar cookie;
- cerrar sesión HTTP;
- ejecutar `commit`;
- ejecutar `rollback`;
- cerrar conexión;
- sincronizar mediante API;
- escribir en base de datos;
- ni otras operaciones técnicas.

### 5.3. Granularidad

Las actividades deberán mantener una granularidad funcional homogénea.

No deberán mezclarse en el mismo nivel:

- decisiones funcionales de alto nivel;
- con operaciones internas de implementación.

Cuando una actividad dependa de otro comportamiento complejo, deberá representarse como una acción conceptual de nivel superior en lugar de desarrollar dentro de `DA-001` todos sus detalles.

---

## 6. Particiones y responsabilidades

### 6.1. Criterio general

Para `DA-001` se consideran útiles inicialmente dos particiones funcionales:

- `Usuario`;
- `Sistema`.

Esta separación es suficiente para representar el flujo principal sin anticipar componentes internos todavía no definidos.

### 6.2. Partición `Usuario`

La partición `Usuario` representará las acciones realizadas directamente por el actor.

Podrá incluir, entre otras:

- solicitar cerrar sesión;
- decidir cancelar el cierre;
- elegir una actuación permitida por la operación funcional pendiente;
- continuar o finalizar dicha actuación cuando corresponda.

No deberá atribuirse al `Usuario` una decisión que pertenezca realmente a las reglas de la operación funcional responsable.

### 6.3. Partición `Sistema`

La partición `Sistema` representará las actividades conceptuales realizadas por el Sistema.

Podrá incluir:

- identificar el contexto autenticado;
- comprobar operaciones en curso o cambios pendientes;
- advertir al `Usuario`;
- coordinar el tratamiento de la operación afectada;
- finalizar el contexto autenticado;
- comprobar que ya no puede utilizarse como sesión válida;
- conservar la trazabilidad;
- informar del Resultado;
- y tratar conceptualmente incidencias o interrupciones.

`Sistema` no representa una clase, servicio, controlador ni componente concreto.

### 6.4. Operación funcional responsable

Cuando exista una operación pendiente, el diagrama deberá representar que el tratamiento permitido depende de la operación funcional responsable.

No considero necesario crear inicialmente una tercera partición denominada:

`Operación funcional`

salvo que durante la construcción visual resulte que mejora claramente la comprensión.

Como primera opción, se representará dentro de `Sistema` una acción conceptual:

`determinar tratamiento permitido de la operación pendiente`

con una nota o referencia que indique que las alternativas proceden del caso de uso, proceso o regla responsable de dicha operación.

Si durante la creación de Visual Paradigm esta solución resulta ambigua, podrá revisarse y utilizar una partición funcional diferenciada.

### 6.5. Ausencia de particiones técnicas

No deberán crearse todavía particiones como:

- cliente;
- servidor;
- base de datos;
- aplicación móvil;
- API;
- servicio de sesión;
- servicio de sincronización;
- `Auditoria`;
- ni otros componentes técnicos.

Estas particiones corresponderían, en su caso, a un nivel posterior de diseño o implementación.

---

## 7. Flujo principal

### 7.1. Inicio

El flujo principal comienza cuando el `Usuario` solicita cerrar su sesión.

En la partición `Usuario` se representará la acción:

`solicitar cierre de sesión`

A continuación, en la partición `Sistema`:

`identificar contexto autenticado`

El Sistema deberá determinar qué contexto autenticado corresponde al cierre solicitado.

### 7.2. Comprobación de operaciones pendientes

Una vez identificado el contexto autenticado, el Sistema deberá comprobar, cuando resulte funcionalmente posible, si existen:

- operaciones en curso;
- cambios pendientes;
- actuaciones no finalizadas;
- o cualquier otra situación cuya interrupción pueda producir pérdida de información, incoherencia o modificación involuntaria de un Resultado funcional.

Se representará la acción:

`comprobar operaciones en curso o cambios pendientes`

Después deberá incorporarse un nodo de decisión con las guardas:

- `[no existen actuaciones pendientes que requieran decisión]`;
- `[existen actuaciones pendientes que requieren decisión]`.

### 7.3. Recorrido sin actuaciones pendientes

Cuando no exista ninguna actuación pendiente que requiera una decisión previa, el flujo continuará directamente hacia:

`finalizar contexto autenticado`

Después:

`comprobar que el contexto ya no puede utilizarse como sesión válida`

Cuando esta comprobación resulte satisfactoria:

`registrar trazabilidad del cierre`

y posteriormente:

`informar cierre de sesión completado`

El flujo finalizará mediante un nodo final de actividad correspondiente al cierre satisfactorio.

### 7.4. Condición de éxito

El cierre satisfactorio deberá representar conjuntamente:

- contexto autenticado finalizado;
- imposibilidad de utilizarlo posteriormente como sesión válida;
- trazabilidad tratada conforme a las reglas aplicables;
- y comunicación al `Usuario` cuando resulte posible.

El diagrama no deberá representar como parte del éxito del cierre:

- guardar automáticamente cambios;
- confirmar operaciones;
- cancelar actuaciones;
- sincronizar información pendiente;
- ni modificar el Resultado funcional de procesos distintos de `CU-002`.

---

## 8. Operaciones en curso y cambios pendientes

### 8.1. Detección

Cuando el Sistema detecte que existen operaciones en curso o cambios pendientes que puedan resultar afectados por el cierre, deberá advertir al `Usuario`.

Se representará:

`advertir sobre operaciones o cambios pendientes`

La advertencia deberá producirse antes de finalizar voluntariamente el contexto autenticado siempre que todavía sea posible solicitar una decisión al actor.

### 8.2. Determinación de alternativas permitidas

El tratamiento aplicable no deberá ser decidido por `CU-002`.

Deberá existir una acción conceptual:

`determinar tratamiento permitido de la operación pendiente`

Esta acción representa que el comportamiento responsable de la operación afectada establece qué alternativas pueden ofrecerse.

Entre las posibilidades podrían encontrarse, cuando la fuente responsable las permita:

- continuar la operación;
- finalizarla;
- confirmar;
- guardar;
- abandonar cambios;
- cancelar;
- o cualquier otro tratamiento definido por dicha operación.

La mera aparición de estas posibilidades en `DA-001` no implica que todas estén disponibles en todos los casos.

### 8.3. Decisión del Usuario

Una vez conocidas las alternativas permitidas, el `Usuario` podrá realizar la decisión correspondiente.

Podrá representarse mediante una acción genérica:

`seleccionar tratamiento permitido`

El diagrama no deberá enumerar todos los posibles tratamientos como ramas independientes si ello convierte `DA-001` en una duplicación de otros casos de uso o procesos.

### 8.4. Resultado del tratamiento

Tras aplicar el tratamiento permitido deberá comprobarse si el cierre puede continuar.

Se utilizará un nodo de decisión con guardas como:

- `[puede continuar el cierre]`;
- `[no puede continuar el cierre]`.

Cuando pueda continuar:

- el flujo convergerá con el recorrido principal antes de `finalizar contexto autenticado`.

Cuando no pueda continuar:

- el cierre no deberá completarse;
- el contexto autenticado permanecerá vigente cuando siga siendo seguro;
- y el flujo finalizará sin cierre de sesión.

### 8.5. Separación de responsabilidades

`DA-001` no deberá representar internamente:

- cómo se guarda;
- cómo se confirma;
- cómo se cancela;
- cómo se revierte;
- cómo se abandona;
- ni cómo se completa

la operación funcional pendiente.

Estas actividades pertenecen a su comportamiento responsable.

`DA-001` únicamente deberá representar que dicha situación debe resolverse antes de continuar el cierre cuando así lo exijan sus reglas.

La trazabilidad de la decisión adoptada sobre una operación pendiente corresponderá a la responsabilidad funcional de dicha operación.

`DA-001` únicamente deberá representar como propia la trazabilidad correspondiente al cierre de sesión y a las incidencias relacionadas con dicho cierre.

---

## 9. Cancelación del cierre

### 9.1. Cancelación voluntaria

El `Usuario` podrá cancelar el cierre mientras el contexto autenticado todavía no haya sido finalizado y el recorrido funcional permita hacerlo.

Se representará mediante:

`cancelar cierre de sesión`

### 9.2. Resultado

Tras la cancelación:

- el contexto autenticado continuará vigente;
- el cierre no deberá registrarse como realizado;
- las operaciones funcionales conservarán su situación;
- y el flujo deberá finalizar mediante un recorrido diferente del cierre satisfactorio.

Podrá utilizarse un nodo final diferenciado o una acción previa al nodo final:

`finalizar sin cerrar sesión`

### 9.3. Trazabilidad de la cancelación

No deberá incorporarse como obligación que toda solicitud de cierre cancelada deba hacerse trazable.

Solo deberá representarse dicha trazabilidad si una regla vigente la establece expresamente.

---

## 10. Cierres no voluntarios e interrupciones

### 10.1. Principio general

`DA-001` deberá diferenciar:

- cierre voluntario;
- cierre no voluntario;
- e interrupción no controlada.

Los tres pueden afectar al contexto autenticado, pero no tienen el mismo origen ni permiten las mismas decisiones previas.

### 10.2. Cierre no voluntario

Un cierre no voluntario podrá iniciarse cuando exista una causa que obligue a finalizar el contexto autenticado sin solicitud directa del `Usuario`.

Podrán constituir causas funcionales, entre otras:

- pérdida de condiciones de seguridad;
- decisión de seguridad;
- fallo que haga inseguro mantener el contexto;
- u otra causa establecida por las reglas vigentes.

El recorrido podrá comenzar mediante una acción conceptual:

`detectar necesidad de cierre no voluntario`

### 10.3. Tratamiento de operaciones pendientes

En un cierre no voluntario no deberá asumirse que siempre sea posible preguntar al `Usuario` qué hacer con las operaciones pendientes.

Cuando resulte posible solicitar una decisión, podrá reutilizarse el tratamiento funcional correspondiente.

Cuando no resulte posible:

- el cierre no deberá confirmar automáticamente;
- no deberá guardar automáticamente;
- no deberá cancelar automáticamente;
- no deberá modificar el Resultado de la operación afectada;
- y deberá conservarse la situación funcional que corresponda para su tratamiento posterior.

### 10.4. Interrupción no controlada

Una interrupción no controlada podrá impedir que el cierre o la utilización del contexto autenticado finalicen de forma ordenada.

Podrá producirse, entre otras causas, por:

- cierre inesperado de la aplicación;
- finalización del cliente;
- pérdida de alimentación;
- fallo del dispositivo;
- pérdida de conectividad;
- fallo del Sistema;
- u otra circunstancia equivalente.

En este recorrido no podrá dependerse de una advertencia previa al `Usuario`.

`DA-001` deberá representar únicamente la consecuencia funcional relevante para el cierre de sesión.

### 10.5. Determinación posterior de la situación

Cuando vuelva a existir capacidad funcional para analizar el contexto autenticado deberá representarse la acción:

`determinar situación del contexto autenticado`

A continuación deberá distinguirse conceptualmente entre:

- `[contexto finalizado de forma fiable]`;
- `[contexto todavía válido y seguro]`;
- `[situación no determinable de forma fiable]`.

Cuando el contexto pueda considerarse finalizado de forma fiable deberá mantenerse como no utilizable.

Cuando continúe siendo válido y seguro podrá conservar la situación que le corresponda conforme a las reglas vigentes.

Cuando su situación no pueda determinarse de forma fiable deberá aplicarse el tratamiento seguro establecido por las reglas correspondientes.

### 10.6. Límite de la recuperación

`DA-001` no deberá desarrollar el proceso técnico o funcional completo de recuperación posterior a una interrupción.

En particular, no deberá determinar:

- recuperación de operaciones funcionales;
- reconstrucción de transacciones;
- restauración de información;
- reconciliación;
- sincronización;
- reintentos;
- ni mecanismos técnicos de diagnóstico.

Estas responsabilidades deberán permanecer en las fuentes arquitectónicas, funcionales o de diseño correspondientes.

El Activity Diagram deberá finalizar este recorrido una vez representada:

- la necesidad de determinar la situación real del contexto;
- la decisión funcional resultante;
- y, cuando corresponda, la necesidad de tratar o comunicar la incidencia.

---

## 11. Información local pendiente de sincronización

### 11.1. Diferenciación conceptual

La información local consolidada y pendiente de sincronización deberá mantenerse diferenciada de:

- cambios todavía no guardados;
- operaciones incompletas;
- modificaciones pendientes de confirmación;
- y contexto autenticado.

Cerrar sesión no deberá significar automáticamente:

- eliminar información local;
- sincronizarla;
- descartarla;
- ni considerarla confirmada remotamente.

### 11.2. Comprobación de impacto

Cuando el cierre voluntario pueda afectar a la conservación o recuperación posterior de información local pendiente de sincronización, deberá representarse conceptualmente una comprobación:

`comprobar impacto sobre información local pendiente`

Si existe riesgo funcional:

`advertir al Usuario`

siempre que todavía sea posible solicitar una decisión.

### 11.3. Información consolidada localmente

La información que ya haya sido consolidada correctamente en el almacenamiento local conforme a la arquitectura aplicable deberá conservar su significado funcional aunque todavía no haya sido sincronizada.

El cierre de sesión no deberá reinterpretar dicha información como:

- perdida;
- cancelada;
- sincronizada;
- o descartada.

### 11.4. Fuera del alcance

`DA-001` no deberá representar:

- sincronización mediante API;
- cola de sincronización;
- reintentos;
- reconciliación;
- resolución de conflictos;
- almacenamiento físico;
- ni mecanismos concretos de cifrado o conservación.

Estas responsabilidades pertenecen a la arquitectura y al diseño posterior.

---

## 12. Trazabilidad e incidencias

### 12.1. Trazabilidad del cierre satisfactorio

Cuando el contexto autenticado haya sido finalizado correctamente deberá hacerse trazable la actuación conforme a las reglas vigentes.

Se representará conceptualmente:

`registrar trazabilidad del cierre`

### 12.2. Fallo de trazabilidad

Si falla el mecanismo de trazabilidad después de que el contexto haya sido finalizado:

- el contexto no deberá reactivarse;
- el cierre efectivo deberá mantenerse diferenciado del fallo de trazabilidad;
- y deberá originarse una incidencia cuando corresponda.

Por tanto:

**fallo de trazabilidad ≠ sesión reactivada**

### 12.3. Cierre no determinable

Cuando no pueda establecerse de forma fiable si el contexto se ha cerrado:

- no deberá registrarse como cierre satisfactorio;
- deberá mantenerse explícita la incertidumbre funcional;
- y deberá aplicarse el tratamiento seguro correspondiente.

### 12.4. Incidencia que requiere intervención

Cuando una incidencia no pueda resolverse automáticamente y requiera actuación administrativa o técnica deberá originarse la comunicación correspondiente.

Podrá representarse mediante una decisión:

`[incidencia requiere intervención]`

seguida de:

`originar comunicación de incidencia`

### 12.5. Comunicación y Resultado del cierre

La comunicación de la incidencia deberá mantenerse diferenciada del Resultado del cierre.

Un fallo al enviar la comunicación:

- no deberá reactivar una sesión finalizada;
- no deberá convertir un cierre fallido en satisfactorio;
- no deberá considerar resuelta la incidencia;
- ni deberá alterar el estado funcional real del contexto autenticado.

---

## 13. Decisiones de modelado

### 13.1. Dos particiones iniciales

Se mantiene inicialmente la utilización de:

- `Usuario`;
- `Sistema`.

Esta decisión busca conservar el nivel funcional del diagrama y evitar introducir responsabilidades internas no consolidadas.

### 13.2. Operación funcional responsable

La responsabilidad que determina qué puede hacerse con una operación pendiente se representará mediante una acción conceptual dentro de la partición `Sistema`:

`determinar tratamiento permitido de la operación pendiente`

Esta acción no deberá interpretarse como atribución al Sistema de la decisión funcional.

Representa la coordinación con el caso de uso, proceso, regla o requisito responsable de la operación afectada.

Deberá incorporarse una nota UML asociada a dicha acción con el contenido:

`Las alternativas permitidas proceden de la fuente funcional responsable de la operación afectada.`

No se considera necesario crear una tercera partición específica para la operación funcional responsable.

La utilización de dos particiones:

- `Usuario`;
- `Sistema`

se considera suficiente para mantener la claridad del flujo sin introducir una responsabilidad abstracta como partición independiente.

### 13.3. Cierre de sesión no equivale a resolver operaciones pendientes

El diagrama deberá mantener expresamente:

**cerrar sesión ≠ guardar**

**cerrar sesión ≠ confirmar**

**cerrar sesión ≠ cancelar**

**cerrar sesión ≠ revertir**

**cerrar sesión ≠ abandonar**

Las operaciones pendientes deberán conservar su propia responsabilidad funcional.

### 13.4. Contexto autenticado y operaciones funcionales

La finalización del contexto autenticado deberá mantenerse conceptualmente separada del Resultado de las operaciones que estuvieran en curso.

Un fallo durante el cierre no deberá reinterpretar automáticamente dichas operaciones.

### 13.5. Cierre voluntario y cierre no voluntario

Ambos recorridos podrán converger posteriormente en actividades comunes relacionadas con la finalización del contexto, pero deberán conservar un origen diferenciado.

La posibilidad de advertir o solicitar decisiones al `Usuario` dependerá del tipo de recorrido y de la disponibilidad real del actor.

### 13.6. Interrupción no controlada

La interrupción no controlada no deberá representarse como si fuese una solicitud ordinaria de cierre.

Su tratamiento principal será:

- reconocer la interrupción;
- determinar posteriormente la situación real;
- preservar la seguridad;
- y no reinterpretar operaciones funcionales sin fundamento.

### 13.7. Funcionamiento offline

La presencia de funcionamiento offline no deberá convertir `DA-001` en un diagrama técnico de sincronización.

Solo deberán representarse las consecuencias funcionales necesarias:

- información local pendiente;
- necesidad de advertencia;
- conservación de significado;
- y tratamiento posterior independiente.

### 13.8. Trazabilidad

La trazabilidad del cierre no tendrá exactamente la misma semántica que en `DS-001 — Iniciar sesión`.

En el inicio de sesión, la trazabilidad obligatoria constituye una condición necesaria antes de permitir el acceso.

En el cierre de sesión, un fallo posterior de trazabilidad no deberá reactivar un contexto que ya haya sido finalizado correctamente.

Por tanto, deberá mantenerse diferenciada:

- situación efectiva del contexto;
- y situación del registro de trazabilidad.

### 13.9. Ausencia de decisiones técnicas

`DA-001` no deberá representar todavía:

- transacciones;
- `commit`;
- `rollback`;
- tokens;
- cookies;
- almacenamiento local concreto;
- base de datos;
- API;
- servicios de sesión;
- procesos de recuperación;
- ni mecanismos de sincronización.

Estas decisiones podrán incorporarse posteriormente en diagramas de diseño o técnicos cuando exista una fuente que las justifique.

---

## 14. Definición UML canónica

### 14.1. Identificación canónica

El Activity Diagram se identifica mediante el nombre:

`DA-001 — Cerrar sesión`

El identificador forma parte del nombre para facilitar:

- ordenación;
- búsqueda;
- trazabilidad;
- mantenimiento;
- y correspondencia con la documentación Markdown.

### 14.2. Tipo de diagrama

La representación canónica utiliza:

**UML Activity Diagram**

El diagrama corresponderá inicialmente al nivel:

**funcional o conceptual**

No deberá transformarse durante esta fase en un diagrama técnico de implementación.

### 14.3. Particiones canónicas

Se utilizan las siguientes particiones:

1. `Usuario`;
2. `Sistema`.

La partición `Usuario` contendrá las acciones que requieran una actuación o decisión directa del actor.

La partición `Sistema` contendrá las acciones conceptuales realizadas por el Sistema y la coordinación de responsabilidades funcionales necesarias para el cierre.

No forman parte de la definición canónica particiones para:

- base de datos;
- cliente;
- servidor;
- aplicación móvil;
- API;
- servicio de sesión;
- `Auditoria`;
- sincronización;
- ni otros componentes técnicos.

### 14.4. Nodo inicial

El recorrido voluntario deberá comenzar mediante un nodo inicial seguido de:

`solicitar cierre de sesión`

en la partición `Usuario`.

A continuación, el flujo pasará a la partición `Sistema` para:

`identificar contexto autenticado`

La existencia de un nodo inicial no deberá interpretarse como creación técnica de un proceso o transacción.

### 14.5. Recorrido voluntario principal

El recorrido voluntario principal representa conceptualmente:

1. `solicitar cierre de sesión`;
2. `identificar contexto autenticado`;
3. `comprobar operaciones en curso o cambios pendientes`;
4. decidir si existen actuaciones pendientes que requieran tratamiento;
5. cuando no existan, `finalizar contexto autenticado`;
6. `comprobar que el contexto ya no puede utilizarse como sesión válida`;
7. `registrar trazabilidad del cierre`;
8. `informar cierre de sesión completado`;
9. y alcanzar el nodo final correspondiente.

La denominación de las acciones conserva su significado funcional.

### 14.6. Decisión sobre actuaciones pendientes

Después de:

`comprobar operaciones en curso o cambios pendientes`

deberá incorporarse un nodo de decisión con guardas equivalentes a:

- `[no existen actuaciones pendientes que requieran decisión]`;
- `[existen actuaciones pendientes que requieren decisión]`.

La primera rama continuará hacia la finalización del contexto autenticado.

La segunda deberá conducir al tratamiento previo de la operación afectada.

### 14.7. Tratamiento de una operación pendiente

En el recorrido con actuaciones pendientes deberán representarse conceptualmente:

1. `advertir sobre operaciones o cambios pendientes`;
2. `determinar tratamiento permitido de la operación pendiente`;
3. `seleccionar tratamiento permitido`;
4. aplicar o delegar el tratamiento correspondiente;
5. y determinar si el cierre puede continuar.

Después deberá utilizarse una decisión con guardas equivalentes a:

- `[puede continuar el cierre]`;
- `[no puede continuar el cierre]`.

La primera convergerá con el recorrido principal antes de:

`finalizar contexto autenticado`

La segunda deberá finalizar sin cerrar la sesión cuando el contexto pueda mantenerse válidamente.

### 14.8. Cancelación voluntaria

La posibilidad de cancelar el cierre deberá aparecer antes de la finalización efectiva del contexto autenticado.

Podrá representarse mediante una rama que conduzca a:

`cancelar cierre de sesión`

y posteriormente:

`finalizar sin cerrar sesión`

No deberá hacerse converger esta rama con el nodo final que representa un cierre satisfactorio de sesión si dicha convergencia pudiera ocultar la diferencia de Resultado.

### 14.9. Finalización del contexto

La acción:

`finalizar contexto autenticado`

representa conceptualmente la finalización del contexto de acceso correspondiente.

No deberá interpretarse automáticamente como:

- eliminar token;
- borrar cookie;
- destruir una sesión HTTP;
- eliminar datos locales;
- cerrar una conexión;
- ni ejecutar una operación técnica concreta.

Después deberá representarse:

`comprobar que el contexto ya no puede utilizarse como sesión válida`

para hacer explícita la postcondición de seguridad del cierre.

### 14.10. Trazabilidad del cierre

Una vez determinada de forma fiable la finalización del contexto deberá representarse:

`registrar trazabilidad del cierre`

El Resultado de esta actividad deberá permitir distinguir al menos:

- `[trazabilidad registrada]`;
- `[fallo de trazabilidad]`.

Cuando la trazabilidad se registre correctamente podrá continuarse hacia:

`informar cierre de sesión completado`

Cuando falle la trazabilidad después de haberse finalizado correctamente el contexto:

- el contexto no deberá reactivarse;
- deberá conservarse conceptualmente la incidencia;
- y deberá originarse comunicación cuando corresponda.

### 14.11. Representación del fallo de trazabilidad

El recorrido deberá hacer visualmente comprensible:

**contexto finalizado + fallo de trazabilidad ≠ contexto reactivado**

Por tanto, una rama de fallo de trazabilidad posterior a la finalización del contexto no deberá volver a ninguna actividad que represente una sesión vigente.

Podrá conducir a:

`tratar incidencia de trazabilidad`

y, cuando proceda:

`originar comunicación de incidencia`

antes de alcanzar el Resultado correspondiente.

### 14.12. Cierre no voluntario

El cierre no voluntario deberá mantener un origen visualmente diferenciado del cierre solicitado por el `Usuario`.

Podrá utilizarse un segundo nodo inicial cuando resulte conveniente representar que el comportamiento puede comenzar por un evento independiente:

`detectar necesidad de cierre no voluntario`

Desde dicho punto deberá evaluarse si todavía resulta posible y necesario tratar actuaciones pendientes antes de finalizar el contexto.

No deberá forzarse la participación del `Usuario` cuando la situación no permita solicitarle una decisión.

### 14.13. Interrupción no controlada

La interrupción no controlada deberá representarse como un recorrido excepcional diferenciado.

Podrá utilizarse una acción:

`producirse interrupción no controlada`

seguida, cuando vuelva a existir capacidad funcional, por:

`determinar situación del contexto autenticado`

No deberá desarrollarse dentro de `DA-001` el mecanismo completo de recuperación posterior.

### 14.14. Resultado tras una interrupción

Después de determinar la situación del contexto deberá utilizarse una decisión con guardas equivalentes a:

- `[contexto finalizado de forma fiable]`;
- `[contexto todavía válido y seguro]`;
- `[situación no determinable de forma fiable]`.

El recorrido deberá representar únicamente la consecuencia funcional correspondiente.

Cuando exista una situación no determinable que requiera intervención podrá utilizarse:

`originar comunicación de incidencia`

El mecanismo concreto de recuperación queda fuera del diagrama.

### 14.15. Información local pendiente

Cuando resulte necesario representar la existencia de información local pendiente de sincronización deberá hacerse mediante acciones y decisiones funcionales.

Podrán utilizarse:

`comprobar impacto sobre información local pendiente`

y:

`advertir al Usuario`

cuando exista riesgo funcional y todavía sea posible solicitar una decisión.

No deberán incorporarse acciones técnicas de sincronización dentro de `DA-001`.

### 14.16. Nodos de decisión y guardas

Las guardas deberán expresar condiciones mutuamente comprensibles y funcionalmente relevantes.

Entre las inicialmente previstas se encuentran:

- `[no existen actuaciones pendientes que requieran decisión]`;
- `[existen actuaciones pendientes que requieren decisión]`;
- `[puede continuar el cierre]`;
- `[no puede continuar el cierre]`;
- `[trazabilidad registrada]`;
- `[fallo de trazabilidad]`;
- `[contexto finalizado de forma fiable]`;
- `[contexto todavía válido y seguro]`;
- `[situación no determinable de forma fiable]`;
- `[incidencia requiere intervención]`.

No deberá utilizarse una única guarda genérica:

`[error]`

para situaciones con significado funcional diferente.

### 14.17. Nodos de convergencia

Los recorridos que alcancen una situación funcional equivalente podrán converger antes de continuar.

En particular, podrán converger antes de:

`finalizar contexto autenticado`

los recorridos en los que:

- no existían actuaciones pendientes;
- o las actuaciones pendientes ya han quedado en una situación que permite continuar el cierre.

No deberán converger prematuramente recorridos cuyo Resultado funcional todavía sea diferente.

### 14.18. Nodos finales

Podrá ser conveniente utilizar Resultados finales diferenciados para hacer visible, como mínimo:

- sesión cerrada;
- cierre cancelado o no realizado;
- y situación excepcional que no permite determinar un cierre satisfactorio.

No es obligatorio multiplicar los nodos finales si la representación mediante acciones y guardas permite distinguir inequívocamente los Resultados.

La decisión deberá priorizar la legibilidad.

### 14.19. Notas UML

Podrán utilizarse notas breves para aclarar reglas especialmente importantes.

Se consideran candidatas:

**Nota sobre operaciones pendientes:**

`Las alternativas permitidas dependen de la fuente funcional responsable de la operación afectada.`

**Nota sobre cierre y operaciones:**

`Cerrar sesión no implica guardar, confirmar, cancelar, revertir ni abandonar automáticamente una operación pendiente.`

**Nota sobre trazabilidad:**

`Un fallo de trazabilidad posterior a la finalización efectiva del contexto no reactiva la sesión.`

**Nota sobre funcionamiento offline:**

`La información consolidada localmente y pendiente de sincronización mantiene su significado funcional tras el cierre.`

No deberán trasladarse al diagrama párrafos extensos que pertenezcan a la documentación Markdown.

---

## 15. Correspondencia con el modelo

### 15.1. Actor `Usuario`

La partición `Usuario` deberá corresponder conceptualmente al actor UML `Usuario` ya existente.

No deberá crearse un actor independiente denominado:

- Usuario de cierre;
- Usuario autenticado;
- Usuario móvil;
- Usuario offline;
- ni equivalente

únicamente para `DA-001`.

### 15.2. `Sistema`

La partición `Sistema` representa una responsabilidad funcional global.

Su presencia en el diagrama no implica la existencia de una clase denominada `Sistema`.

### 15.3. Contexto autenticado

`Contexto autenticado` deberá mantenerse inicialmente como concepto funcional utilizado para describir la situación de acceso.

Su utilización en las acciones de `DA-001` no determina:

- clase;
- tabla;
- token;
- sesión;
- entidad persistente;
- ni estructura técnica concreta.

### 15.4. Operaciones pendientes

Las operaciones en curso o cambios pendientes pertenecen a sus respectivos comportamientos funcionales.

`DA-001` no deberá crear una entidad genérica denominada `OperacionPendiente` únicamente porque necesite referirse conceptualmente a esta situación.

Si posteriormente el dominio identifica un concepto real con identidad y reglas propias, deberá modelarse desde su fuente responsable.

### 15.5. Información local pendiente

La referencia a información local pendiente de sincronización no implica la creación automática de una clase o entidad denominada:

`InformacionPendiente`

o equivalente.

Su modelado deberá proceder de las decisiones arquitectónicas y funcionales responsables.

### 15.6. Trazabilidad

La acción:

`registrar trazabilidad del cierre`

no determina una clase técnica responsable.

La correspondencia con `Auditoria`, registros, servicios o mecanismos concretos deberá resolverse en el nivel documental correspondiente.

### 15.7. Comunicación de incidencias

La acción:

`originar comunicación de incidencia`

representa una necesidad funcional.

No implica:

- canal;
- destinatario técnico;
- servicio;
- plantilla;
- cola;
- ni implementación concreta.

Los destinatarios y reglas aplicables deberán proceder de las fuentes responsables.

---

## 16. Criterios de validación

`DA-001` podrá considerarse correctamente definido cuando se cumplan, como mínimo, los siguientes criterios:

1. representa `CU-002 — Cerrar sesión` sin modificar su objetivo funcional;
2. mantiene un nivel funcional o conceptual;
3. utiliza inicialmente las particiones `Usuario` y `Sistema`;
4. representa claramente el inicio voluntario del cierre;
5. identifica el contexto autenticado que debe finalizarse;
6. comprueba la existencia de operaciones en curso o cambios pendientes cuando resulte posible;
7. diferencia el recorrido sin actuaciones pendientes del recorrido que requiere una decisión previa;
8. advierte al `Usuario` antes de un cierre voluntario que pueda afectar a una operación pendiente;
9. no decide dentro de `DA-001` qué alternativas admite cada operación funcional;
10. representa que las alternativas proceden de la fuente responsable de la operación afectada;
11. permite cancelar el cierre antes de finalizar el contexto autenticado cuando el recorrido lo permita;
12. mantiene vigente el contexto cuando el cierre haya sido cancelado y resulte seguro hacerlo;
13. no interpreta la cancelación como cierre satisfactorio;
14. no guarda automáticamente cambios por el hecho de cerrar sesión;
15. no confirma automáticamente operaciones;
16. no cancela automáticamente operaciones;
17. no revierte automáticamente operaciones;
18. no abandona automáticamente operaciones;
19. representa la finalización del contexto autenticado;
20. representa que el contexto finalizado no puede seguir utilizándose como sesión válida;
21. mantiene diferenciada la situación del contexto de la situación de las operaciones funcionales;
22. representa la trazabilidad aplicable al cierre;
23. diferencia el cierre efectivo del Resultado del registro de trazabilidad;
24. no reactiva un contexto finalizado cuando falla posteriormente la trazabilidad;
25. diferencia un fallo de trazabilidad de un fallo en la propia finalización del contexto;
26. no declara cierre satisfactorio cuando no pueda determinarse de forma fiable la situación del contexto;
27. contempla cierres no voluntarios;
28. mantiene diferenciados los cierres no voluntarios de la solicitud ordinaria del `Usuario`;
29. contempla interrupciones no controladas;
30. no exige una advertencia previa imposible ante una interrupción inesperada;
31. permite determinar posteriormente la situación del contexto cuando vuelva a existir capacidad funcional;
32. contempla la situación en la que el contexto todavía resulte válido y seguro;
33. contempla la situación en la que el contexto pueda considerarse finalizado de forma fiable;
34. contempla la situación en la que no pueda determinarse de forma fiable;
35. aplica un tratamiento seguro cuando exista incertidumbre sobre el contexto;
36. diferencia información local consolidada pendiente de sincronización de cambios todavía no consolidados;
37. no elimina automáticamente información local por cerrar sesión;
38. no considera automáticamente sincronizada la información local;
39. no introduce mecanismos técnicos de sincronización;
40. permite originar comunicación cuando una incidencia requiera intervención;
41. mantiene la comunicación de incidencias separada del estado funcional real del contexto;
42. no introduce clases, servicios, controladores, tablas ni componentes técnicos no consolidados;
43. no introduce `commit` ni `rollback` como actividades funcionales;
44. no introduce mecanismos concretos de sesión;
45. mantiene trazabilidad con `CU-002`, `RF-SEG-004`, `RN-SEG-010`, `RN-SEG-007`, `RN-SEG-008` y las fuentes transversales aplicables;
46. aplica el marco establecido por `DA-000`;
47. utiliza el nombre `DA-001 — Cerrar sesión` en Visual Paradigm 17;
48. y el documento Markdown y el futuro diagrama UML representan el mismo comportamiento.

---

## 17. Estado y alcance documental

Estado: **Consolidado**. La ficha conserva la definición funcional y UML consolidada de su fuente. La selección entregada al tutor es provisional como conjunto.

Los criterios de validación expresan las condiciones del diseño; esta edición documental no acredita pruebas de aplicación ejecutadas. La presencia del diagrama se ha comprobado en `cursos(1).xmi`; no se ha repetido una revisión visual ni una validación exhaustiva de todos sus elementos.

La representación es conceptual. Los mecanismos técnicos de autenticación, persistencia, protección de credenciales, recuperación y comunicación se concretan en sus documentos responsables.

### 17.1. Frontera técnica

Permanecen deliberadamente fuera de `DA-001`:

- tecnología de sesión;
- tokens;
- cookies;
- almacenamiento del contexto;
- mecanismos concretos de invalidación;
- transacciones;
- `commit`;
- `rollback`;
- persistencia local;
- mecanismo concreto de sincronización;
- mecanismo de reintento;
- resolución de conflictos;
- recuperación técnica tras caída;
- detección técnica de interrupciones;
- mecanismo concreto de `Auditoria`;
- canal de comunicación de incidencias;
- y cualquier otro elemento propio del diseño o implementación.

La ausencia de estas decisiones no constituye una carencia de `DA-001`.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
