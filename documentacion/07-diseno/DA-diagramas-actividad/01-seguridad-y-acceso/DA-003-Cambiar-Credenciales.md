# DA-003 — Cambiar credenciales

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-003 — Cambiar credenciales.jpg>).

**Descripción:** Representación funcional del cambio de credenciales de un `Usuario`, incluyendo acreditación de legitimidad, validación, credenciales provisionales, cambio obligatorio, cancelación, determinación del estado efectivo, trazabilidad e incidencias.

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación del diagrama](#2-identificación-del-diagrama)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes](#4-fuentes)
5. [5. Nivel de representación](#5-nivel-de-representación)
6. [6. Particiones y responsabilidades](#6-particiones-y-responsabilidades)
7. [7. Inicio del flujo](#7-inicio-del-flujo)
8. [8. Estructura general del recorrido](#8-estructura-general-del-recorrido)
9. [9. Actividades](#9-actividades)
10. [10. Decisiones, guardas y convergencias](#10-decisiones-guardas-y-convergencias)
11. [11. Cambio voluntario y cambio obligatorio](#11-cambio-voluntario-y-cambio-obligatorio)
12. [12. Acreditación de legitimidad](#12-acreditación-de-legitimidad)
13. [13. Propuesta y validación de nuevas credenciales](#13-propuesta-y-validación-de-nuevas-credenciales)
14. [14. Aplicación del cambio y determinación del estado efectivo](#14-aplicación-del-cambio-y-determinación-del-estado-efectivo)
15. [15. Cancelación](#15-cancelación)
16. [16. Trazabilidad](#16-trazabilidad)
17. [17. Incidencias y excepciones](#17-incidencias-y-excepciones)
18. [18. Finales del diagrama](#18-finales-del-diagrama)
19. [19. Trazabilidad funcional](#19-trazabilidad-funcional)
20. [20. Criterios de calidad](#20-criterios-de-calidad)
21. [21. Estado y alcance documental](#21-estado-y-alcance-documental)

**Versión:** 1.1 · **Estado:** Consolidado · **Edición de entrega:** 2026-11-19

**Entrega provisional para revisión del tutor — no definitiva.**

## 1. Propósito

Representar mediante UML Activity Diagram el recorrido funcional correspondiente a:

`CU-004 — Cambiar credenciales`

de manera que puedan comprenderse visualmente:

* el inicio voluntario u obligatorio del cambio;
* la posible existencia de credenciales provisionales;
* la determinación del mecanismo aplicable;
* la acreditación suficiente de legitimidad;
* la propuesta de nuevas credenciales o evidencias;
* su validación;
* la repetición de la propuesta cuando resulte procedente;
* la cancelación antes de la aplicación efectiva;
* la aplicación del cambio;
* la determinación del estado efectivo resultante;
* el tratamiento de un Resultado inicialmente indeterminado;
* la trazabilidad;
* las incidencias;
* y los diferentes finales funcionales.

`DA-003` deberá facilitar la comprensión gráfica del comportamiento definido por `CU-004` sin sustituirlo como fuente funcional.

El diagrama no deberá introducir reglas, requisitos, excepciones, mecanismos de seguridad ni decisiones técnicas que no se encuentren suficientemente respaldados por las fuentes responsables.

---

## 2. Identificación del diagrama

| Elemento                               | Valor                                                                                          |
| -------------------------------------- |------------------------------------------------------------------------------------------------|
| **Identificador**                      | `DA-003`                                                                                       |
| **Nombre**                             | Cambiar credenciales                                                                           |
| **Tipo UML**                           | Activity Diagram                                                                               |
| **Fuente principal**                   | `CU-004 — Cambiar credenciales`                                                                |
| **Comportamiento principal**           | Sustitución controlada de las propias credenciales o evidencias de autenticación del `Usuario` |
| **Actor principal**                    | `Usuario`                                                                                      |
| **Nivel**                              | Funcional o conceptual                                                                         |
| **Representación en Visual Paradigm**  | Creada y contrastada estructuralmente mediante XMI                                             |
| **Nombre en Visual Paradigm**          | `DA-003 — Cambiar credenciales`                                                                |

`DA-003` no existe por una correspondencia automática entre:

`CU-004`

y:

`DA-003`.

Su creación se justifica porque el comportamiento presenta suficientes:

* decisiones;
* recorridos alternativos;
* repeticiones;
* interrupciones;
* excepciones;
* condiciones de seguridad;
* y Resultados diferentes

como para que su representación gráfica aporte información adicional respecto de la especificación textual.

---

## 3. Alcance

### 3.1. Inicio del cambio

El diagrama deberá permitir representar que el comportamiento puede iniciarse en diferentes circunstancias funcionales.

El cambio podrá originarse porque:

* el `Usuario` solicita voluntariamente cambiar sus propias credenciales;
* una condición de seguridad aplicable exige su sustitución;
* o el `Usuario` debe sustituir unas credenciales provisionales establecidas previamente mediante un restablecimiento administrativo.

Estas circunstancias constituyen condiciones de inicio del comportamiento.

No deberán convertirse en casos de uso internos del diagrama ni implicar que el restablecimiento administrativo forme parte de `CU-004`.

### 3.2. Identidad de acceso

El recorrido deberá permitir determinar la identidad de acceso sobre la que se pretende realizar el cambio.

Si dicha identidad no puede determinarse suficientemente, el cambio no deberá aplicarse.

La representación no deberá introducir mecanismos técnicos concretos para localizar o identificar dicha identidad.

### 3.3. Mecanismo aplicable

El Sistema deberá determinar el mecanismo de cambio aplicable.

El diagrama podrá representar esta responsabilidad como una actividad funcional sin especificar:

* contraseña;
* token;
* enlace;
* correo electrónico;
* SMS;
* dispositivo;
* protocolo;
* algoritmo;
* interfaz concreta;
* ni tecnología de autenticación.

### 3.4. Legitimidad

El diagrama deberá representar que el cambio solo puede continuar cuando la legitimidad del `Usuario` resulte suficientemente acreditada conforme al mecanismo y contexto aplicables.

La acreditación podrá apoyarse, cuando las fuentes responsables lo permitan, en:

* un contexto autenticado existente;
* credenciales o evidencias admitidas;
* credenciales provisionales;
* una acreditación adicional;
* u otras condiciones válidas.

No deberá representarse como condición universal:

**conocer la credencial anterior**.

Tampoco deberá representarse como condición universal:

**disponer previamente de una sesión autenticada**.

### 3.5. Nuevas credenciales

Una vez acreditada suficientemente la legitimidad, el recorrido deberá permitir:

* solicitar las nuevas credenciales o evidencias;
* recibir la propuesta del `Usuario`;
* validarla;
* aceptarla cuando resulte válida;
* o permitir una nueva propuesta cuando resulte inválida y las reglas aplicables permitan continuar.

El diagrama no deberá definir por sí mismo:

* reglas concretas de composición;
* longitud;
* complejidad;
* caducidad;
* número máximo de intentos;
* ni demás políticas específicas

que no procedan de las fuentes responsables.

### 3.6. Aplicación del cambio

El diagrama deberá representar la aplicación funcional de la sustitución.

Después del intento de modificación deberá poder determinarse suficientemente el estado efectivo de las credenciales.

No deberá confundirse:

**intentar aplicar el cambio**

con:

**cambio confirmado como satisfactorio**.

### 3.7. Credenciales provisionales

Cuando las credenciales anteriores tengan carácter provisional, el recorrido deberá conservar dicha condición hasta que el cambio se complete satisfactoriamente.

La utilización satisfactoria de unas credenciales provisionales no deberá convertirlas por sí misma en credenciales ordinarias definitivas.

Cuando el cambio se complete satisfactoriamente:

* las credenciales provisionales sustituidas deberán dejar de resultar utilizables conforme al mecanismo aplicable;
* y las nuevas credenciales ocuparán la condición funcional que corresponda.

### 3.8. Resultado inicialmente indeterminado

El diagrama deberá representar expresamente la posibilidad de que, después de intentar aplicar el cambio, no pueda determinarse inmediatamente si la modificación se realizó.

En esta situación:

* no deberá presumirse éxito;
* no deberá presumirse fracaso;
* no deberá repetirse automáticamente una modificación potencialmente ya aplicada cuando ello pueda producir incoherencia;
* y deberá intentarse determinar el estado efectivo mediante los mecanismos permitidos.

El recorrido continuará cuando el estado pueda determinarse suficientemente o derivará al tratamiento de incidencia cuando ello no resulte posible mediante el tratamiento ordinario.

### 3.9. Cancelación

El `Usuario` podrá cancelar la actuación mientras el cambio todavía no haya sido aplicado y la cancelación resulte funcionalmente posible.

La cancelación no deberá:

* aplicar las nuevas credenciales propuestas;
* modificar artificialmente el estado efectivo de las credenciales anteriores;
* ni eliminar una obligación de cambio que continúe vigente.

En particular, cuando las credenciales sean provisionales, cancelar `CU-004` no las convierte en credenciales ordinarias definitivas.

### 3.10. Trazabilidad

El diagrama deberá representar la conservación de la trazabilidad cuando resulte exigible.

La trazabilidad deberá mantenerse diferenciada del propio estado efectivo de las credenciales.

Un registro que indique que se intentó realizar un cambio no demuestra por sí solo que dicho cambio haya quedado efectivamente aplicado.

### 3.11. Contextos autenticados

`DA-003` no deberá representar como consecuencia ordinaria del cambio:

* el cierre automático de otros contextos autenticados;
* la creación automática de un nuevo contexto autenticado;
* ni una modificación automática de su alcance.

Cuando una regla de seguridad específica establezca posteriormente una consecuencia diferente para una circunstancia concreta, deberá incorporarse únicamente después de quedar suficientemente definida en la fuente responsable.

### 3.12. Autorización y Estado del `Usuario`

El diagrama no deberá representar el cambio de credenciales como una modificación automática de:

* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* autorización efectiva;
* ni Estado funcional del `Usuario`.

Estas responsabilidades permanecen fuera del objetivo de `DA-003`.

### 3.13. Elementos excluidos

`DA-003` no deberá representar como parte propia:

* el flujo completo de `CU-003 — Recuperar credenciales`;
* el restablecimiento administrativo realizado por `Administrador del Sistema`;
* la gestión de Roles y Permisos;
* la gestión del Estado del `Usuario`;
* el inicio de sesión posterior;
* el cierre de sesión;
* la implementación técnica de las credenciales;
* la persistencia física;
* la interfaz concreta;
* ni los mecanismos técnicos de comunicación.

---

## 4. Fuentes

### 4.1. Fuente principal

La fuente funcional principal de `DA-003` es:

`CU-004 — Cambiar credenciales`.

El diagrama deberá representar su comportamiento sin modificar silenciosamente:

* propósito;
* actor;
* disparadores;
* precondiciones;
* flujo principal;
* alternativas;
* excepciones;
* postcondiciones;
* ni Resultados.

Si durante la elaboración gráfica aparece una contradicción funcional, deberá revisarse primero `CU-004` o la fuente responsable correspondiente.

### 4.2. Requisito funcional principal

El requisito funcional principal relacionado es:

`RF-SEG-006 — Cambiar credenciales`.

Su contenido justifica funcionalmente la capacidad del `Usuario` para sustituir sus propias credenciales o evidencias de autenticación conforme a las condiciones aplicables.

`DA-003` deberá representar dinámicamente dicho comportamiento sin convertirse en la fuente normativa del requisito.

### 4.3. Regla de negocio principal

La regla principal relacionada es:

`RN-SEG-012 — Cambio de credenciales`.

Condiciona especialmente:

* legitimidad suficiente;
* independencia respecto del conocimiento universal de la credencial anterior;
* credenciales provisionales;
* validación;
* determinación del estado efectivo;
* Resultado inicialmente indeterminado;
* trazabilidad;
* protección de información sensible;
* y separación respecto de Estado, Roles y Permisos.

### 4.4. Restablecimiento administrativo

También resulta relacionada:

`RN-SEG-013 — Restablecimiento administrativo de credenciales`

junto con:

`RF-SEG-007 — Restablecer administrativamente credenciales`.

Estas fuentes son relevantes únicamente para interpretar correctamente el origen y carácter provisional de determinadas credenciales.

`DA-003` no deberá incorporar el flujo de restablecimiento administrativo.

Su efecto sobre este diagrama se limita a que unas credenciales provisionales resultantes deberán ser posteriormente sustituidas por el propio `Usuario`.

### 4.5. Reglas transversales

También deberán respetarse las reglas vigentes relacionadas con:

* autenticación;
* seguridad;
* trazabilidad;
* auditoría;
* incidencias;
* comunicación;
* consistencia;
* e interrupciones

cuando afecten realmente al recorrido representado.

La relación de una regla transversal con `DA-003` no implica que deba convertirse automáticamente en una actividad independiente.

### 4.6. Dominio

`DA-003` deberá mantenerse compatible con:

* `DOM-001 — Glosario del dominio`;
* `DOM-002 — Reglas de negocio del dominio`;
* `DOM-003 — Modelo conceptual del dominio`.

En particular, deberá respetar la diferenciación entre:

* `Usuario`;
* identidad de acceso;
* credenciales;
* contexto autenticado;
* `Rol`;
* `Permiso`;
* autorización;
* Estado funcional;
* y `Auditoria`.

La aparición funcional de:

* identidad de acceso;
* credenciales;
* contexto autenticado;
* legitimidad;
* o Resultado

no deberá interpretarse automáticamente como existencia de clases UML independientes con dichos nombres.

### 4.7. Arquitectura

`ARQ-000 — Marco de documentación y gobierno de la arquitectura`

actuará como fuente de los principios arquitectónicos transversales aplicables.

`DA-003` deberá mantenerse compatible especialmente con los criterios relativos a:

* consistencia;
* atomicidad;
* determinación del estado efectivo;
* recuperación tras interrupciones;
* separación entre estado funcional y trazabilidad;
* tratamiento de incidencias;
* y funcionamiento local u offline cuando resulte aplicable.

El diagrama no deberá definir los mecanismos técnicos utilizados para materializar estos principios.

### 4.8. Marco de diagramas de actividad

`DA-000 — Marco de diagramas de actividad`

constituye la fuente responsable de:

* nivel de representación;
* granularidad;
* actividades;
* decisiones;
* guardas;
* convergencias;
* bifurcaciones;
* sincronización;
* particiones;
* excepciones;
* interrupciones;
* trazabilidad;
* relación con Visual Paradigm 17;
* y criterios de calidad

aplicables a `DA-003`.

### 4.9. Diagrama precedente

`DA-002 — Recuperar credenciales`

constituye el precedente inmediato de la familia.

Podrá utilizarse como referencia de:

* estructura documental;
* nivel de representación;
* granularidad;
* tratamiento de decisiones;
* tratamiento del Resultado;
* representación de trazabilidad;
* documentación para Visual Paradigm 17;
* y proceso de revisión.

No deberá copiarse automáticamente su flujo.

`DA-002` representa:

**recuperar credenciales**.

`DA-003` representa:

**cambiar credenciales**.

La proximidad funcional entre ambos comportamientos no elimina su independencia.

### 4.10. Casos de uso relacionados

Resultan especialmente relacionados:

* `CU-001 — Iniciar sesión`;
* `CU-002 — Cerrar sesión`;
* `CU-003 — Recuperar credenciales`.

`CU-001` representa el comportamiento mediante el que podrá intentarse una autenticación cuando corresponda.

`CU-002` representa la finalización controlada de un contexto autenticado.

`CU-003` representa la recuperación de la capacidad necesaria para autenticarse cuando las credenciales o evidencias normales no pueden utilizarse.

Ninguno de estos comportamientos deberá incorporarse automáticamente dentro de `DA-003`.

Tampoco se establecerá una relación UML entre ellos únicamente por la posible existencia de una secuencia temporal.

---

## 5. Nivel de representación

`DA-003` se elaborará inicialmente en nivel:

**funcional o conceptual**.

Las actividades deberán expresar comportamiento comprensible desde el análisis funcional.

Podrán utilizarse formulaciones como:

* `Iniciar cambio de credenciales`;
* `Determinar identidad de acceso`;
* `Determinar mecanismo de cambio aplicable`;
* `Determinar condiciones necesarias`;
* `Acreditar legitimidad`;
* `Evaluar legitimidad`;
* `Proponer nuevas credenciales`;
* `Validar propuesta`;
* `Aplicar cambio`;
* `Determinar estado efectivo`;
* `Conservar trazabilidad`;
* `Tratar incidencia de mecanismo`;
* `Tratar incidencia de estado indeterminado`;
* `Tratar incidencia de trazabilidad`;
* `Informar cambio completado`;
* `Informar cambio no realizado`;
* `Informar cambio cancelado`;
* `Informar resultado no confirmado`.

Estas denominaciones no implican automáticamente:

* métodos;
* operaciones de clase;
* servicios;
* controladores;
* endpoints;
* componentes;
* casos de uso adicionales;
* ni elementos definitivos de implementación.

### 5.1. Elementos técnicos excluidos

No deberán introducirse prematuramente actividades como:

* actualizar una tabla concreta;
* ejecutar `UPDATE`;
* guardar mediante ORM;
* invocar un controlador;
* llamar a un endpoint;
* generar un hash mediante un algoritmo concreto;
* invalidar una cookie;
* modificar una sesión HTTP;
* ejecutar `commit`;
* ejecutar `rollback`;
* sincronizar una base de datos concreta;
* enviar un SMS;
* enviar un correo electrónico;
* ni otras operaciones técnicas todavía no definidas.

### 5.2. Independencia tecnológica

El diagrama deberá seguir siendo válido aunque posteriormente cambien:

* tecnologías;
* frameworks;
* mecanismos de autenticación;
* almacenamiento;
* interfaces;
* canales;
* o arquitectura física.

El objetivo del diagrama es representar:

**qué recorrido funcional debe producirse**

y no:

**cómo deberá programarse dicho recorrido**.

---

## 6. Particiones y responsabilidades

### 6.1. Utilización de particiones

Se considera útil utilizar particiones de actividad porque el recorrido alterna claramente actuaciones realizadas por:

* `Usuario`;
* y `Sistema`.

Las particiones deberán utilizarse para facilitar la lectura del flujo y no para representar arquitectura interna.

### 6.2. Partición `Usuario`

La partición:

`Usuario`

podrá contener las actuaciones funcionales que correspondan directamente al actor, especialmente:

* iniciar voluntariamente el cambio;
* aportar o realizar la actuación necesaria para acreditar legitimidad;
* proponer nuevas credenciales o evidencias;
* realizar una nueva propuesta cuando corresponda;
* solicitar la cancelación cuando todavía resulte posible;
* y recibir conceptualmente la información necesaria para continuar.

La partición no deberá denominarse:

* `Usuario autenticado`;
* `Usuario con credenciales provisionales`;
* `Usuario obligado a cambiar credenciales`;
* ni equivalente.

Estas circunstancias deberán representarse mediante condiciones y guardas.

### 6.3. Partición `Sistema`

La partición:

`Sistema`

podrá contener las responsabilidades funcionales internas necesarias para representar el recorrido, especialmente:

* identificar la identidad de acceso;
* determinar el mecanismo aplicable;
* determinar las condiciones necesarias;
* solicitar acreditación;
* evaluar legitimidad;
* habilitar la propuesta de nuevas credenciales;
* validar la propuesta;
* aplicar el cambio;
* determinar el estado efectivo;
* conservar trazabilidad;
* informar del Resultado;
* y tratar o derivar incidencias cuando corresponda.

La utilización de la partición `Sistema` en un Activity Diagram no convierte al Sistema en actor UML.

### 6.4. Particiones no justificadas actualmente

No se crearán inicialmente particiones independientes para:

* `Administrador del Sistema`;
* `Gestor`;
* `Auditoria`;
* `Servicio de autenticación`;
* `Gestor de credenciales`;
* `Repositorio`;
* `Base de datos`;
* `Servicio de comunicaciones`;
* ni componentes técnicos equivalentes.

`Administrador del Sistema` pertenece al objetivo funcional independiente de restablecimiento administrativo y no participa en `CU-004`.

`Auditoria` representa un concepto de dominio y trazabilidad, no un actor externo.

Las responsabilidades internas que justifiquen participantes diferenciados pertenecen principalmente al análisis mediante Sequence Diagram o a fases posteriores de diseño.

En el comportamiento actual, dicha perspectiva temporal se encuentra desarrollada mediante:

`DS-004 — Cambiar credenciales`.

---

## 7. Inicio del flujo

### 7.1. Nodo inicial

El diagrama utilizará un único nodo inicial UML.

El nodo inicial representa el comienzo del comportamiento:

`Cambiar credenciales`.

No será necesario crear varios nodos iniciales para distinguir:

* cambio voluntario;
* cambio obligatorio por seguridad;
* y cambio obligatorio por credenciales provisionales.

Las diferencias deberán resolverse posteriormente mediante decisiones y guardas cuando aporten información necesaria al recorrido.

### 7.2. Primera actividad

La primera actividad funcional común deberá permitir representar el inicio del cambio sin presuponer todavía cuál de las circunstancias lo ha originado.

Nombre recomendado:

`Iniciar cambio de credenciales`

Esta actividad representa el comienzo funcional de `CU-004`.

### 7.3. Origen del cambio

Después del inicio podrá determinarse, cuando resulte necesario para el recorrido, si el cambio se produce:

* voluntariamente;
* por una obligación de seguridad;
* o por la existencia de credenciales provisionales.

La determinación del origen solo deberá mantenerse en el diagrama cuando afecte realmente al recorrido posterior.

En particular, la existencia de credenciales provisionales sí tiene consecuencias posteriores porque:

* deberá conservarse su carácter provisional mientras el cambio no se complete;
* la cancelación no eliminará la obligación de sustituirlas;
* y deberán dejar de resultar utilizables después de un cambio satisfactorio.

### 7.4. Cambio obligatorio

Cuando el cambio sea obligatorio, el Sistema deberá informar al `Usuario` de dicha necesidad antes de continuar con el recorrido correspondiente.

La información no deberá revelar detalles sensibles innecesarios.

El diagrama no deberá representar la causa técnica concreta de la obligación cuando dicha causa no esté definida por las fuentes responsables.

### 7.5. Convergencia inicial

Los diferentes orígenes deberán converger antes de continuar con las actividades comunes:

`Determinar identidad de acceso`

y:

`Determinar mecanismo de cambio aplicable`.

Esto permitirá evitar la duplicación innecesaria del recorrido principal.

---

## 8. Estructura general del recorrido

El recorrido principal previsto para `DA-003` se organizará conceptualmente en los siguientes bloques:

1. inicio del cambio;
2. determinación del origen cuando resulte relevante;
3. identificación de la identidad de acceso;
4. determinación del mecanismo aplicable;
5. determinación de las condiciones funcionales y de seguridad;
6. acreditación de legitimidad;
7. evaluación de legitimidad;
8. propuesta de nuevas credenciales;
9. validación;
10. posible repetición de la propuesta;
11. posible cancelación antes de la aplicación;
12. aplicación del cambio;
13. determinación del estado efectivo;
14. tratamiento del Resultado inicialmente indeterminado cuando corresponda;
15. tratamiento específico de credenciales provisionales después del éxito;
16. conservación de trazabilidad;
17. información del Resultado;
18. y finalización.

La estructura gráfica deberá evitar convertir cada frase de `CU-004` en una actividad independiente.

El objetivo será conservar únicamente los nodos necesarios para comprender:

* recorrido;
* decisiones;
* responsabilidades;
* alternativas;
* excepciones;
* y Resultado.

### 8.1. Recorrido satisfactorio simplificado

Como síntesis de la representación UML vigente, el recorrido satisfactorio puede interpretarse conceptualmente como:

`Inicio`

→ `Iniciar cambio de credenciales`

→ tratamiento del origen cuando corresponda

→ `Determinar identidad de acceso`

→ `[identidad determinada]`

→ `Determinar mecanismo de cambio aplicable`

→ `[mecanismo disponible]`

→ `Determinar condiciones necesarias`

→ tratamiento de la acreditación cuando resulte necesaria

→ `Evaluar legitimidad`

→ `[legitimidad suficiente]`

→ `Solicitar nuevas credenciales`

→ `Proponer nuevas credenciales`

→ `Validar propuesta`

→ `[propuesta válida]`

→ tratamiento de la cancelación cuando corresponda

→ `Aplicar cambio`

→ `Determinar estado efectivo`

→ `[estado determinado]`

→ `[cambio realizado]`

→ comprobación del carácter provisional de las credenciales sustituidas

→ `Dejar sin efecto credenciales provisionales sustituidas`, cuando corresponda

→ convergencia del Resultado funcional

→ `Conservar trazabilidad`

→ tratamiento de la trazabilidad

→ `[cambio completado]`

→ `Informar cambio completado`

→ `Activity Final`.

El recorrido anterior constituye una síntesis conceptual.

No pretende reproducir todos los `Decision Node`, `Merge Node`, guardas ni recorridos alternativos de la representación UML.

La aplicación del cambio no determina por sí misma su éxito.

El Resultado:

**cambio completado**

solo podrá alcanzarse cuando el estado efectivo permita determinar suficientemente que el cambio se realizó.

Cuando las credenciales sustituidas sean provisionales, su tratamiento específico deberá producirse después de confirmar el cambio y antes de completar el tratamiento común de trazabilidad y Resultado.

### 8.2. Recorridos no satisfactorios

El diagrama deberá permitir representar, al menos, los siguientes grupos de recorridos no satisfactorios:

* identidad de acceso no suficientemente determinada;
* mecanismo necesario no disponible o no aplicable;
* legitimidad insuficiente;
* propuesta no válida;
* cancelación;
* fallo antes de aplicar el cambio;
* estado efectivo inicialmente indeterminado;
* estado efectivo que confirma que el cambio no se realizó;
* imposibilidad de determinar suficientemente el estado;
* fallo de trazabilidad con consecuencias relevantes;
* e incidencia que impida completar el tratamiento ordinario.

No todos estos recorridos deberán terminar necesariamente en un nodo final diferente.

Los finales deberán agruparse por significado funcional cuando resulte posible.

### 8.3. Repetición de propuesta

La propuesta no válida no deberá representarse automáticamente como excepción final.

Cuando las reglas permitan continuar:

`Validar propuesta`

→ `[propuesta no válida]`

→ `Informar propuesta no aceptada`

→ `Proponer nuevas credenciales`

deberá formar un ciclo.

El diagrama no deberá fijar por sí mismo un número máximo de repeticiones.

Si una regla aplicable impide continuar, el recorrido deberá abandonar el ciclo conforme al Resultado correspondiente.

### 8.4. Estado indeterminado

El estado indeterminado deberá representarse como un recorrido funcional real y no como una simple nota.

Después de:

`Aplicar cambio`

si no puede conocerse suficientemente el Resultado, deberá existir un recorrido equivalente a:

`Determinar estado efectivo`

→ `[estado no determinado]`

→ `Intentar determinar estado efectivo`

→ decisión sobre el estado resultante.

La representación definitiva deberá evitar ciclos artificialmente infinitos.

Si el tratamiento ordinario no permite determinar el estado, el flujo deberá derivar al tratamiento de incidencia correspondiente.

### 8.5. Trazabilidad y Resultado

La trazabilidad deberá representarse en los recorridos en los que resulte exigible.

No deberá interpretarse que:

`Conservar trazabilidad`

produce por sí misma:

`Cambio satisfactorio`.

El estado funcional deberá haber sido determinado previamente.

Del mismo modo, un fallo de trazabilidad deberá recibir el tratamiento definido por las fuentes responsables sin alterar retrospectivamente el estado real de unas credenciales que ya hubieran sido modificadas.

---

## 9. Actividades

La representación UML vigente de:

`DA-003 — Cambiar credenciales`

utiliza las siguientes acciones funcionales.

|  Nº | Actividad                                                 | Partición | Finalidad                                                                                                                             |
|----:|-----------------------------------------------------------|-----------|---------------------------------------------------------------------------------------------------------------------------------------|
|   1 | `Iniciar cambio de credenciales`                          | `Usuario` | Representar el comienzo funcional del cambio.                                                                                         |
|   2 | `Determinar origen del cambio`                            | `Sistema` | Distinguir entre cambio voluntario, obligación de seguridad y credenciales provisionales cuando dicha diferencia afecta al recorrido. |
|   3 | `Informar obligación de cambio`                           | `Sistema` | Informar al `Usuario` cuando el cambio resulta obligatorio.                                                                           |
|   4 | `Determinar identidad de acceso`                          | `Sistema` | Identificar suficientemente la identidad cuyas credenciales se pretenden cambiar.                                                     |
|   5 | `Determinar mecanismo de cambio aplicable`                | `Sistema` | Determinar el mecanismo funcional aplicable sin concretar tecnología.                                                                 |
|   6 | `Tratar incidencia de mecanismo`                          | `Sistema` | Tratar la incidencia que impide disponer de un mecanismo de cambio aplicable cuando la situación requiere tratamiento adicional.      |
|   7 | `Determinar condiciones necesarias`                       | `Sistema` | Determinar las condiciones funcionales y de seguridad aplicables.                                                                     |
|   8 | `Solicitar acreditación de legitimidad`                   | `Sistema` | Solicitar la actuación o evidencia adicional necesaria cuando corresponda.                                                            |
|   9 | `Aportar acreditación`                                    | `Usuario` | Realizar o aportar la actuación necesaria para acreditar legitimidad.                                                                 |
|  10 | `Evaluar legitimidad`                                     | `Sistema` | Determinar si existe legitimidad suficiente para continuar.                                                                           |
|  11 | `Solicitar nuevas credenciales`                           | `Sistema` | Solicitar una nueva propuesta conforme al mecanismo aplicable.                                                                        |
|  12 | `Proponer nuevas credenciales`                            | `Usuario` | Aportar las nuevas credenciales o evidencias propuestas.                                                                              |
|  13 | `Validar propuesta`                                       | `Sistema` | Comprobar que la propuesta satisface las condiciones aplicables.                                                                      |
|  14 | `Informar propuesta no aceptada`                          | `Sistema` | Informar de una propuesta no válida sin revelar información sensible innecesaria.                                                     |
|  15 | `Solicitar cancelación`                                   | `Usuario` | Representar la decisión voluntaria del actor de cancelar antes de la aplicación efectiva.                                             |
|  16 | `Determinar posibilidad de cancelación`                   | `Sistema` | Determinar si la cancelación todavía puede realizarse sin producir incoherencia.                                                      |
|  17 | `Aplicar cambio`                                          | `Sistema` | Intentar sustituir las credenciales o evidencias correspondientes.                                                                    |
|  18 | `Determinar estado efectivo`                              | `Sistema` | Determinar si el cambio quedó efectivamente aplicado.                                                                                 |
|  19 | `Tratar estado indeterminado`                             | `Sistema` | Intentar resolver la incertidumbre sobre el estado efectivo sin repetir inseguramente la modificación.                                |
|  20 | `Tratar incidencia de estado indeterminado`               | `Sistema` | Tratar la incidencia producida cuando el estado efectivo continúa sin poder determinarse mediante el tratamiento ordinario.           |
|  21 | `Dejar sin efecto credenciales provisionales sustituidas` | `Sistema` | Impedir la utilización posterior de las credenciales provisionales sustituidas cuando el cambio se ha confirmado.                     |
|  22 | `Conservar trazabilidad`                                  | `Sistema` | Conservar la información exigible sin almacenar innecesariamente secretos reutilizables.                                              |
|  23 | `Tratar incidencia de trazabilidad`                       | `Sistema` | Tratar el fallo de trazabilidad manteniéndolo diferenciado del estado efectivo de las credenciales.                                   |
|  24 | `Informar cambio completado`                              | `Sistema` | Comunicar el Resultado satisfactorio.                                                                                                 |
|  25 | `Informar cambio no realizado`                            | `Sistema` | Comunicar que el cambio no quedó aplicado cuando dicho estado puede determinarse suficientemente.                                     |
|  26 | `Informar cambio cancelado`                               | `Sistema` | Comunicar la cancelación voluntaria.                                                                                                  |
|  27 | `Informar resultado no confirmado`                        | `Sistema` | Comunicar que no existe evidencia suficiente para afirmar éxito o fracaso definitivo.                                                 |

Las acciones anteriores corresponden a la representación UML actualmente construida.

La diferenciación entre:

- `Tratar incidencia de mecanismo`;
- `Tratar incidencia de estado indeterminado`;
- y `Tratar incidencia de trazabilidad`

evita utilizar una única acción ambigua para incidencias funcionalmente diferentes.

Del mismo modo, se utilizan acciones distintas para comunicar los cuatro Resultados finales porque ello mejora la lectura del recorrido y conserva explícitamente su significado.

Las denominaciones anteriores siguen manteniéndose en nivel:

**funcional o conceptual**

y no deberán interpretarse automáticamente como métodos, servicios, controladores, componentes o elementos de implementación.

---

## 10. Decisiones, guardas y convergencias

### 10.1. Principio general

Las decisiones de `DA-003` deberán representar únicamente condiciones que modifiquen realmente el recorrido funcional.

No deberá crearse un nodo de decisión para:

* repetir literalmente una regla ya explicada;
* representar una condición que no altere el flujo;
* separar actividades únicamente por motivos visuales;
* ni anticipar decisiones técnicas.

Las guardas deberán expresarse mediante condiciones funcionales comprensibles.

Se evitarán identificadores abstractos como:

* `[F1]`;
* `[F2]`;
* `[A1]`;
* `[E3]`;
* o equivalentes

cuando el propio texto de la guarda pueda expresar directamente su significado.

### 10.2. Origen del cambio

Cuando resulte necesario diferenciar el origen del cambio, podrá utilizarse una decisión posterior a:

`Determinar origen del cambio`.

Guardas previstas:

* `[cambio voluntario]`
* `[cambio obligatorio por seguridad]`
* `[credenciales provisionales]`

El recorrido:

`[cambio voluntario]`

podrá continuar directamente hacia la parte común del flujo.

Los recorridos:

`[cambio obligatorio por seguridad]`

y:

`[credenciales provisionales]`

deberán permitir informar previamente al `Usuario` de la obligación de realizar el cambio.

Después deberán converger con el recorrido común.

La convergencia no representa sincronización.

No será necesario utilizar `Join`, porque los recorridos son alternativos y no concurrentes.

### 10.3. Identidad de acceso suficientemente determinada

Después de:

`Determinar identidad de acceso`

deberá existir una decisión funcional equivalente a:

**¿Identidad de acceso suficientemente determinada?**

Guardas:

* `[identidad determinada]`
* `[identidad no determinada]`

El recorrido:

`[identidad determinada]`

continuará hacia:

`Determinar mecanismo de cambio aplicable`.

El recorrido:

`[identidad no determinada]`

no deberá permitir aplicar el cambio.

Deberá conducir al tratamiento del Resultado correspondiente y a la finalización sin cambio.

### 10.4. Mecanismo de cambio disponible

Después de:

`Determinar mecanismo de cambio aplicable`

se utiliza la decisión:

**¿Mecanismo aplicable disponible?**

Guardas:

* `[mecanismo disponible]`
* `[mecanismo no disponible]`

El recorrido:

`[mecanismo disponible]`

continúa hacia:

`Determinar condiciones necesarias`.

El recorrido:

`[mecanismo no disponible]`

conduce a una nueva decisión:

**¿Requiere tratamiento de incidencia?**

con las guardas:

* `[tratamiento ordinario]`
* `[requiere tratamiento de incidencia]`

Cuando:

`[tratamiento ordinario]`

el recorrido continúa hacia el tratamiento común del Resultado:

**cambio no realizado**.

Cuando:

`[requiere tratamiento de incidencia]`

se ejecuta:

`Tratar incidencia de mecanismo`

antes de continuar igualmente hacia el tratamiento común correspondiente.

La disponibilidad del mecanismo podrá depender de las condiciones funcionales y arquitectónicas aplicables en el contexto concreto.

La existencia de capacidades locales u offline en el Sistema no implica que todo mecanismo de cambio de credenciales deba poder completarse sin conectividad.

Del mismo modo, `DA-003` no establece una prohibición universal de funcionamiento offline.

Cuando la conectividad, sincronización u otra condición resulte necesaria para el mecanismo aplicable, su ausencia podrá hacer que dicho mecanismo no se encuentre disponible.

La determinación concreta de qué mecanismos pueden operar localmente, cuáles requieren conectividad y cómo se sincronizan posteriormente queda fuera del alcance de este diagrama.

La indisponibilidad de un mecanismo no se convierte automáticamente en incidencia.

Tampoco deberá degradarse una condición de seguridad ni inventarse un mecanismo alternativo no respaldado por las fuentes.

### 10.5. Necesidad de acreditación adicional

Después de determinar las condiciones necesarias podrá aparecer una decisión equivalente a:

**¿El contexto disponible acredita suficientemente la legitimidad?**

Guardas previstas:

* `[contexto suficiente]`
* `[requiere acreditación adicional]`

Cuando:

`[contexto suficiente]`

el flujo podrá continuar hacia la propuesta de nuevas credenciales sin solicitar artificialmente una nueva evidencia equivalente.

Cuando:

`[requiere acreditación adicional]`

el recorrido deberá pasar por:

`Solicitar acreditación de legitimidad`

→ `Aportar acreditación`

→ `Evaluar legitimidad`.

La existencia de esta decisión no significa que todo contexto autenticado sea suficiente.

La suficiencia dependerá de las condiciones aplicables.

### 10.6. Legitimidad suficiente

Después de:

`Evaluar legitimidad`

deberá existir una decisión equivalente a:

**¿Legitimidad suficiente?**

Guardas:

* `[legitimidad suficiente]`
* `[legitimidad insuficiente]`

El recorrido:

`[legitimidad suficiente]`

continuará hacia la solicitud de nuevas credenciales.

El recorrido:

`[legitimidad insuficiente]`

no deberá aplicar ningún cambio.

Podrá conservar la trazabilidad exigible, informar del Resultado y finalizar.

Cuando posteriormente resulte necesario recuperar la capacidad de acceso, deberá iniciarse separadamente:

`CU-003 — Recuperar credenciales`.

`DA-003` no deberá representar internamente el flujo completo de `CU-003`.

### 10.7. Propuesta válida

Después de:

`Validar propuesta`

deberá existir una decisión equivalente a:

**¿Propuesta válida?**

Guardas:

* `[propuesta válida]`
* `[propuesta no válida]`

Cuando:

`[propuesta válida]`

el flujo podrá continuar hacia la posible cancelación previa a la aplicación o directamente hacia la aplicación cuando no exista una cancelación solicitada.

Cuando:

`[propuesta no válida]`

el Sistema deberá informar al `Usuario`.

Después deberá determinarse si puede realizarse una nueva propuesta conforme a las reglas aplicables.

### 10.8. Nueva propuesta permitida

Después de:

`Informar propuesta no aceptada`

podrá existir una decisión equivalente a:

**¿Puede realizarse una nueva propuesta?**

Guardas:

* `[nueva propuesta permitida]`
* `[no puede continuarse]`

El recorrido:

`[nueva propuesta permitida]`

volverá a:

`Solicitar nuevas credenciales`

o directamente a:

`Proponer nuevas credenciales`

según la representación que resulte más legible.

El recorrido:

`[no puede continuarse]`

deberá abandonar el ciclo y finalizar con el Resultado correspondiente.

El número máximo de repeticiones no deberá fijarse en `DA-003` mientras no exista una regla responsable que lo determine.

### 10.9. Cancelación solicitada

Antes de:

`Aplicar cambio`

deberá poder representarse la posibilidad de cancelación.

Podrá utilizarse una decisión equivalente a:

**¿Se solicita cancelar?**

Guardas:

* `[cancelación solicitada]`
* `[continuar cambio]`

El recorrido:

`[continuar cambio]`

seguirá hacia:

`Aplicar cambio`.

El recorrido:

`[cancelación solicitada]`

pasará por:

`Determinar posibilidad de cancelación`.

### 10.10. Cancelación posible

Después de:

`Determinar posibilidad de cancelación`

deberá utilizarse una decisión equivalente a:

**¿Cancelación todavía posible?**

Guardas:

* `[cancelación posible]`
* `[cambio ya no cancelable]`

Cuando:

`[cancelación posible]`

no deberán aplicarse las nuevas credenciales.

El recorrido deberá:

* conservar el estado efectivo anterior;
* mantener cualquier obligación de cambio que continúe vigente;
* conservar trazabilidad cuando corresponda;
* informar del Resultado de cancelación;
* y finalizar.

Cuando:

`[cambio ya no cancelable]`

el recorrido deberá continuar conforme al estado real alcanzado.

No deberá suponerse automáticamente que el cambio ya se completó.

### 10.11. Estado efectivo después de aplicar el cambio

Después de:

`Aplicar cambio`

deberá ejecutarse:

`Determinar estado efectivo`.

A continuación deberá existir una decisión equivalente a:

**¿Estado efectivo determinado?**

Guardas:

* `[estado determinado]`
* `[estado no determinado]`

El recorrido:

`[estado determinado]`

continuará hacia una segunda decisión sobre el Resultado real.

El recorrido:

`[estado no determinado]`

pasará hacia:

`Tratar estado indeterminado`.

### 10.12. Resultado efectivo del cambio

Cuando el estado pueda determinarse, deberá distinguirse al menos:

* `[cambio realizado]`
* `[cambio no realizado]`

Si:

`[cambio realizado]`

el recorrido continuará hacia el tratamiento de credenciales provisionales cuando corresponda y posteriormente hacia trazabilidad y Resultado satisfactorio.

Si:

`[cambio no realizado]`

las nuevas credenciales no deberán considerarse vigentes.

El recorrido deberá conservar, cuando corresponda:

* el estado anterior;
* la trazabilidad del intento;
* y la información necesaria para comunicar el Resultado.

### 10.13. Resolución del estado indeterminado

Después de:

`Tratar estado indeterminado`

se utiliza la decisión:

**¿Estado resuelto?**

con las guardas:

* `[cambio realizado]`
* `[cambio no realizado]`
* `[estado sigue indeterminado]`

El recorrido:

`[cambio realizado]`

converge con el recorrido equivalente procedente de:

`¿Cambio realizado?`

antes de comprobar si las credenciales anteriores eran provisionales.

El recorrido:

`[cambio no realizado]`

converge con los demás recorridos cuyo Resultado funcional es:

**cambio no realizado**.

Cuando:

`[estado sigue indeterminado]`

se ejecuta:

`Tratar incidencia de estado indeterminado`.

Esta acción representa una incidencia en la que el estado efectivo continúa sin poder determinarse mediante el tratamiento ordinario.

Después, el recorrido continúa conservando como Resultado funcional:

**resultado no confirmado**.

No existe ningún ciclo de vuelta a:

`Aplicar cambio`.

La modificación no deberá repetirse automáticamente mientras exista incertidumbre sobre si ya fue aplicada.

### 10.14. Credenciales provisionales

Cuando se haya determinado:

`[cambio realizado]`

deberá comprobarse si las credenciales sustituidas tenían carácter provisional.

Podrá utilizarse una decisión equivalente a:

**¿Credenciales anteriores provisionales?**

Guardas:

* `[credenciales provisionales]`
* `[credenciales ordinarias]`

Cuando:

`[credenciales provisionales]`

deberá ejecutarse:

`Dejar sin efecto credenciales provisionales sustituidas`.

Después el recorrido convergerá con:

`[credenciales ordinarias]`

antes de completar la trazabilidad y comunicar el Resultado satisfactorio.

### 10.15. Convergencias

Las convergencias deberán utilizarse cuando dos o más recorridos alternativos vuelvan a compartir el mismo comportamiento posterior.

Las principales convergencias previstas son:

* convergencia entre los diferentes orígenes del cambio;
* convergencia después de acreditar legitimidad mediante contexto suficiente o acreditación adicional;
* convergencia tras resolver un estado inicialmente indeterminado;
* convergencia entre credenciales ordinarias y credenciales provisionales ya tratadas;
* y convergencia de diferentes recorridos que deban conservar trazabilidad antes de informar del Resultado.

Las convergencias deberán representarse mediante `Merge Node` cuando correspondan a recorridos alternativos.

No deberá utilizarse `Join Node` salvo que exista concurrencia real, circunstancia que actualmente no se identifica como necesaria en `DA-003`.

---

## 11. Cambio voluntario y cambio obligatorio

### 11.1. Cambio voluntario

Cuando el `Usuario` inicie voluntariamente el cambio:

`Iniciar cambio de credenciales`

→ `Determinar origen del cambio`

→ `[cambio voluntario]`

el recorrido podrá continuar directamente hacia la determinación de la identidad y del mecanismo aplicable.

No será necesario representar una actividad:

`Autorizar cambio voluntario`

si la legitimidad será evaluada posteriormente dentro del flujo común.

### 11.2. Cambio obligatorio por seguridad

Cuando una regla de seguridad exija sustituir las credenciales:

`Determinar origen del cambio`

→ `[cambio obligatorio por seguridad]`

→ `Informar obligación de cambio`

→ convergencia con el recorrido común.

`DA-003` no deberá identificar dentro del diagrama la causa concreta mediante etiquetas como:

* contraseña caducada;
* contraseña comprometida;
* número máximo de usos;
* antigüedad;
* complejidad insuficiente;
* ni otras

salvo que una fuente responsable las defina posteriormente.

### 11.3. Cambio obligatorio por credenciales provisionales

Cuando el cambio derive de credenciales provisionales:

`Determinar origen del cambio`

→ `[credenciales provisionales]`

→ `Informar obligación de cambio`

→ convergencia con el recorrido común.

Además deberá conservarse funcionalmente que las credenciales siguen siendo provisionales hasta que se determine que el cambio se completó satisfactoriamente.

### 11.4. No duplicación del flujo

Los tres orígenes no deberán generar tres copias del flujo completo.

Después de las actuaciones particulares necesarias deberán converger hacia:

`Determinar identidad de acceso`

o hacia el primer punto común que resulte más claro en la representación definitiva.

---

## 12. Acreditación de legitimidad

### 12.1. Determinación de condiciones

Después de identificar la identidad y el mecanismo aplicable:

`Determinar condiciones necesarias`

deberá permitir conocer funcionalmente qué tipo de acreditación resulta suficiente.

No deberá detallar técnicamente cómo se comprueba dicha condición.

La actividad:

`Aplicar cambio`

representa el intento funcional de efectuar la sustitución.

No implica por sí misma:

- confirmación de persistencia;
- confirmación de transacción;
- éxito técnico;
- éxito funcional;
- ni certeza suficiente sobre el estado final.

La atomicidad y consistencia necesarias deberán garantizarse por los mecanismos arquitectónicos o técnicos responsables.

`DA-003` únicamente exige que el recorrido no comunique un Resultado definitivo incompatible con el estado efectivo que pueda determinarse.

### 12.2. Contexto suficiente

Cuando el contexto disponible ya sea suficiente:

`[contexto suficiente]`

el diagrama podrá omitir:

* `Solicitar acreditación de legitimidad`;
* `Aportar acreditación`;
* y `Evaluar legitimidad`

si la suficiencia ya ha quedado funcionalmente determinada.

En ese caso el recorrido convergerá directamente antes de solicitar las nuevas credenciales.

### 12.3. Acreditación adicional

Cuando resulte necesaria:

`[requiere acreditación adicional]`

→ `Solicitar acreditación de legitimidad`

→ `Aportar acreditación`

→ `Evaluar legitimidad`

→ decisión `¿Legitimidad suficiente?`

### 12.4. Legitimidad insuficiente

Cuando:

`[legitimidad insuficiente]`

el flujo deberá finalizar sin aplicar nuevas credenciales.

Podrá representarse:

`Conservar trazabilidad`

cuando resulte exigible,

seguido de:

`Informar Resultado`

y un final correspondiente a:

**Cambio no realizado**.

No deberá incorporarse automáticamente:

`Recuperar credenciales`.

La recuperación podrá iniciarse posteriormente mediante `CU-003`.

---

## 13. Propuesta y validación de nuevas credenciales

### 13.1. Solicitud de propuesta

Después de acreditar suficientemente la legitimidad:

`Solicitar nuevas credenciales`

deberá situarse en la partición:

`Sistema`.

Después:

`Proponer nuevas credenciales`

se situará en:

`Usuario`.

### 13.2. Validación

La actividad:

`Validar propuesta`

pertenecerá a:

`Sistema`.

La validación deberá representar únicamente que se comprueban las condiciones aplicables.

No deberá mostrar en esta fase:

* políticas concretas;
* expresiones regulares;
* algoritmos;
* hashes;
* cifrado;
* consultas técnicas;
* ni almacenamiento.

Una interrupción producida durante una actuación que pueda afectar a la aplicación del cambio no deberá interpretarse automáticamente como:

- cambio realizado;
- cambio no realizado;
- ni cancelación.

Cuando la interrupción impida conocer suficientemente el estado alcanzado, el recorrido deberá utilizar el tratamiento de estado indeterminado ya representado.

`DA-003` no determina:

- mecanismos de recuperación técnica;
- reanudación;
- rollback;
- compensación;
- persistencia intermedia;
- ni sincronización posterior.

Estas decisiones pertenecen a las fuentes arquitectónicas y técnicas responsables.

### 13.3. Propuesta válida

Cuando:

`[propuesta válida]`

el flujo avanzará hacia la posible cancelación previa a la aplicación.

### 13.4. Propuesta no válida

Cuando:

`[propuesta no válida]`

deberá ejecutarse:

`Informar propuesta no aceptada`.

Posteriormente:

* si `[nueva propuesta permitida]`, el flujo vuelve a la propuesta;
* si `[no puede continuarse]`, el recorrido finaliza sin cambio.

### 13.5. Ciclo

El único ciclo funcional claramente necesario en esta fase será el correspondiente a la nueva propuesta.

Conceptualmente:

`Proponer nuevas credenciales`

→ `Validar propuesta`

→ `[propuesta no válida]`

→ `Informar propuesta no aceptada`

→ `[nueva propuesta permitida]`

→ `Proponer nuevas credenciales`

La representación definitiva podrá volver a:

`Solicitar nuevas credenciales`

si ello facilita la lectura.

No deberá añadirse una contador gráfico de intentos mientras no exista una regla responsable que lo justifique.

---

## 14. Aplicación del cambio y determinación del estado efectivo

### 14.1. Aplicación

La actividad:

`Aplicar cambio`

representa el intento funcional de sustituir las credenciales o evidencias.

No representa todavía por sí misma un Resultado satisfactorio.

Por tanto:

**Aplicar cambio**

no equivale a:

**Cambio realizado**.

### 14.2. Determinación posterior

Después de:

`Aplicar cambio`

deberá ejecutarse obligatoriamente en la representación funcional:

`Determinar estado efectivo`.

Esta separación resulta especialmente importante porque `CU-004` contempla fallos o interrupciones que pueden impedir conocer inmediatamente si la modificación llegó a producirse.

### 14.3. Cambio realizado

Cuando:

`[cambio realizado]`

el Sistema podrá continuar hacia la comprobación:

**¿Credenciales anteriores provisionales?**

Si no lo eran:

`[credenciales ordinarias]`

el flujo continuará hacia trazabilidad.

Si lo eran:

`[credenciales provisionales]`

deberá ejecutarse:

`Dejar sin efecto credenciales provisionales sustituidas`

antes de continuar.

### 14.4. Cambio no realizado

Cuando:

`[cambio no realizado]`

el recorrido deberá mantener conceptualmente:

* las credenciales anteriores en el estado efectivo que corresponda;
* las nuevas credenciales como no vigentes;
* y el Resultado de cambio no satisfactorio.

El diagrama no necesita representar una actividad:

`Restaurar credenciales anteriores`

si puede determinarse que el cambio nunca llegó a aplicarse.

Hacerlo podría introducir una operación inexistente y confundir:

**no modificar**

con:

**modificar y revertir**.

### 14.5. Estado no determinado

Cuando:

`[estado no determinado]`

deberá ejecutarse:

`Tratar estado indeterminado`.

Dicha actividad deberá expresar:

* investigación funcional del estado;
* recuperación de información suficiente;
* o determinación posterior del Resultado

sin especificar mecanismo técnico.

### 14.6. Prohibición de repetición automática

Desde el recorrido de estado indeterminado no deberá volver directamente a:

`Aplicar cambio`.

La repetición automática de una modificación potencialmente ya realizada podría producir:

* incoherencia;
* sustitución adicional;
* pérdida del estado real;
* o un Resultado distinto del solicitado.

Por ello, primero deberá resolverse el estado efectivo.

### 14.7. Estado sigue indeterminado

Cuando el tratamiento ordinario no pueda resolver el estado:

`[estado sigue indeterminado]`

→ `Tratar incidencia`.

El recorrido deberá permitir posteriormente:

* conservar la trazabilidad disponible;
* informar de que el Resultado no puede confirmarse;
* y finalizar sin afirmar éxito o fracaso definitivo cuando no exista evidencia suficiente.

---

## 15. Cancelación

### 15.1. Momento funcional

La cancelación podrá producirse únicamente antes de que resulte funcionalmente demasiado tarde para detener la aplicación.

El punto gráfico recomendado se sitúa después de validar satisfactoriamente la propuesta y antes de:

`Aplicar cambio`.

### 15.2. Solicitud del Usuario

La actividad:

`Solicitar cancelación`

pertenecerá a:

`Usuario`.

No deberá utilizarse para representar:

* error;
* fallo;
* interrupción;
* ni imposibilidad técnica.

La cancelación representa una decisión voluntaria del actor.

### 15.3. Determinación de posibilidad

El Sistema deberá ejecutar:

`Determinar posibilidad de cancelación`.

Si:

`[cancelación posible]`

el cambio no se aplicará.

Si:

`[cambio ya no cancelable]`

deberá continuarse con la determinación del estado efectivo correspondiente.

### 15.4. Credenciales provisionales

Cuando la cancelación se produzca mientras las credenciales anteriores sean provisionales:

* seguirán siendo provisionales;
* no se convertirán en definitivas;
* y la obligación de sustituirlas continuará vigente cuando siga siendo aplicable.

No será necesario repetir gráficamente toda esta regla si una nota UML permite expresarla de forma más clara.

### 15.5. Final de cancelación

Cuando la cancelación resulte posible, el recorrido deberá conservar el Resultado funcional:

**cambio cancelado**

hasta alcanzar el tratamiento común de trazabilidad.

Conceptualmente:

`Solicitar cancelación`

→ `Determinar posibilidad de cancelación`

→ `[cancelación posible]`

→ convergencia previa a trazabilidad

→ `Conservar trazabilidad`

→ tratamiento del Resultado de trazabilidad

→ `¿Resultado funcional?`

→ `[cambio cancelado]`

→ `Informar cambio cancelado`

→ `Activity Final`.

La convergencia con otros recorridos antes de:

`Conservar trazabilidad`

no deberá provocar la pérdida ni el recalculado del Resultado:

**cambio cancelado**.

Cuando las credenciales anteriores sean provisionales, la cancelación no modificará su carácter provisional ni eliminará la obligación de sustituirlas posteriormente cuando dicha obligación continúe siendo aplicable.

---

## 16. Trazabilidad

### 16.1. Actividad de trazabilidad

La actividad recomendada será:

`Conservar trazabilidad`.

No deberá denominarse:

* `Guardar Auditoria`;
* `Insertar Auditoria`;
* `Registrar en base de datos`;
* ni equivalente técnico.

### 16.2. Recorridos satisfactorios

Cuando el estado efectivo permita determinar suficientemente que el cambio se ha realizado, el recorrido deberá continuar con el tratamiento que corresponda antes de alcanzar el Resultado final.

Conceptualmente:

`[cambio realizado]`

→ tratamiento del carácter provisional de las credenciales sustituidas cuando corresponda

→ convergencia previa a trazabilidad

→ `Conservar trazabilidad`

→ tratamiento del Resultado de trazabilidad

→ `[cambio completado]`

→ `Informar cambio completado`.

La existencia de un:

`[cambio realizado]`

no implica por sí sola que el recorrido pueda finalizar inmediatamente.

Cuando las credenciales sustituidas sean provisionales deberá ejecutarse previamente:

`Dejar sin efecto credenciales provisionales sustituidas`.

Asimismo, la trazabilidad exigible deberá recibir su tratamiento correspondiente antes de informar el Resultado final.

Un eventual fallo de trazabilidad no deberá reinterpretar automáticamente el estado efectivo de las credenciales ni convertir un cambio realizado en cambio no realizado.

### 16.3. Recorridos no satisfactorios

También podrán requerir trazabilidad:

* legitimidad insuficiente;
* cancelación;
* cambio no realizado;
* fallo;
* incidencia;
* y estado no confirmado.

No será necesario duplicar visualmente una actividad de trazabilidad en cada rama si puede utilizarse una convergencia común sin perder el significado del Resultado.

### 16.4. Estado funcional y trazabilidad

La representación deberá conservar claramente:

**estado efectivo de las credenciales**

≠

**Resultado de la trazabilidad**.

Un fallo de trazabilidad producido después de que el cambio ya se haya realizado no deberá representar automáticamente que las credenciales vuelven a su estado anterior.

### 16.5. Fallo de trazabilidad

La representación UML utiliza después de:

`Conservar trazabilidad`

la decisión:

**¿Trazabilidad conservada suficientemente?**

con las guardas:

* `[trazabilidad conservada]`
* `[fallo de trazabilidad]`

Cuando:

`[trazabilidad conservada]`

el recorrido continúa directamente hacia la convergencia previa a la determinación del Resultado funcional.

Cuando:

`[fallo de trazabilidad]`

se ejecuta:

`Tratar incidencia de trazabilidad`.

Esta acción:

- trata la incidencia correspondiente;
- no modifica el estado efectivo previamente determinado;
- no convierte automáticamente un cambio realizado en cambio no realizado;
- y no sustituye el Resultado funcional alcanzado por el recorrido anterior.

Después de tratar la incidencia, ambos recorridos convergen nuevamente.

Por tanto:

**Resultado funcional**

y:

**Resultado de trazabilidad**

permanecen conceptualmente diferenciados.

---

## 17. Incidencias y excepciones

### 17.1. Principio general

`DA-003` deberá diferenciar:

* error ordinario;
* propuesta no válida;
* legitimidad insuficiente;
* cancelación;
* fallo;
* interrupción;
* Resultado indeterminado;
* e incidencia.

No todo recorrido no satisfactorio deberá pasar por:

`Tratar incidencia`.

### 17.2. Propuesta no válida

La propuesta no válida pertenece al flujo alternativo ordinario.

No deberá representarse como incidencia mientras pueda resolverse mediante una nueva propuesta o finalizar ordinariamente.

### 17.3. Legitimidad insuficiente

La legitimidad insuficiente constituye un Resultado funcional del intento.

No representa por sí misma una incidencia técnica.

### 17.4. Mecanismo no disponible

La indisponibilidad del mecanismo podrá:

* finalizar ordinariamente sin cambio;
* mantenerse pendiente;
* o derivar a incidencia

según la naturaleza de la situación.

`DA-003` no deberá convertir automáticamente toda indisponibilidad en incidencia.

### 17.5. Fallo durante la aplicación

Un fallo durante:

`Aplicar cambio`

deberá conducir primero a:

`Determinar estado efectivo`.

No deberá ir directamente a:

`Tratar incidencia`

si todavía puede determinarse de forma ordinaria si el cambio se produjo.

### 17.6. Estado persistentemente indeterminado

Cuando el estado siga sin poder determinarse después del tratamiento ordinario:

`[estado sigue indeterminado]`

→ `Tratar incidencia de estado indeterminado`.

Esta acción representa específicamente la incidencia producida cuando el estado efectivo del cambio continúa sin poder determinarse suficientemente.

Después del tratamiento de la incidencia, el recorrido conservará como Resultado funcional:

**resultado no confirmado**.

No deberá:

* repetirse automáticamente `Aplicar cambio`;
* suponerse que el cambio se realizó;
* suponerse que el cambio no se realizó;
* ni comunicarse un Resultado definitivo sin evidencia suficiente.

---

### 17.7. Tratamientos de incidencia representados

`DA-003` diferencia tres tratamientos de incidencia según el punto funcional en el que se produzca la situación:

* `Tratar incidencia de mecanismo`;
* `Tratar incidencia de estado indeterminado`;
* `Tratar incidencia de trazabilidad`.

`Tratar incidencia de mecanismo` se utiliza cuando la indisponibilidad del mecanismo aplicable requiere un tratamiento adicional y no puede resolverse únicamente mediante el recorrido ordinario.

`Tratar incidencia de estado indeterminado` se utiliza cuando, después del tratamiento ordinario, continúa sin poder determinarse suficientemente si el cambio llegó a realizarse.

`Tratar incidencia de trazabilidad` se utiliza cuando no ha podido conservarse suficientemente la trazabilidad exigible.

Estos tratamientos no deberán confundirse entre sí.

Tampoco deberá suponerse que toda incidencia produce el mismo Resultado funcional.

En particular:

* una incidencia de mecanismo anterior a la modificación puede mantener el Resultado `cambio no realizado`;
* una incidencia por estado persistentemente indeterminado conduce a `resultado no confirmado`;
* y una incidencia de trazabilidad no modifica por sí misma el Resultado funcional que ya hubiera quedado determinado.

Ninguno de estos tratamientos deberá degradar las condiciones de seguridad con el único objetivo de alcanzar un final satisfactorio.

### 17.8. Comunicación de incidencia

Cuando la incidencia requiera una comunicación independiente, esta podrá gestionarse posteriormente conforme a:

`PRC-014 — Gestionar una Comunicación`.

`DA-003` no deberá desarrollar internamente:

* selección de destinatario;
* selección de canal;
* intentos;
* reintentos;
* entrega;
* ni demás comportamiento propio de `PRC-014`.

Podrá utilizarse una nota o actividad resumida únicamente cuando resulte necesario para comprender el Resultado.

---

## 18. Finales del diagrama

### 18.1. Principio general

`DA-003` utiliza varios finales funcionales para diferenciar Resultados significativamente distintos.

No deberá crearse un nodo final distinto para cada excepción textual si varios recorridos tienen el mismo significado funcional.

### 18.2. Final satisfactorio

Nombre conceptual:

**Cambio completado**

Representa que:

* las nuevas credenciales han sustituido efectivamente a las anteriores;
* el estado efectivo se encuentra suficientemente determinado;
* las credenciales provisionales anteriores han dejado de resultar utilizables cuando correspondía;
* la trazabilidad exigible se ha tratado;
* y el `Usuario` ha sido informado del Resultado.

### 18.3. Final sin cambio

Nombre conceptual:

**Cambio no realizado**

Podrá recibir recorridos como:

* identidad no suficientemente determinada;
* legitimidad insuficiente;
* mecanismo no disponible cuando el tratamiento ordinario finalice;
* propuesta que no puede continuar;
* fallo confirmado sin modificación;
* u otros recorridos equivalentes.

El diagrama deberá conservar las diferencias relevantes mediante las actividades y guardas previas aunque compartan el mismo final.

### 18.4. Final de cancelación

Nombre conceptual:

**Cambio cancelado**

Podrá mantenerse separado de:

**Cambio no realizado**

porque expresa una decisión voluntaria del `Usuario` y no un fallo o imposibilidad funcional.

Esta separación facilita especialmente la lectura y la futura trazabilidad hacia el Sequence Diagram.

### 18.5. Final con Resultado no confirmado

Nombre conceptual:

**Resultado no confirmado**

Podrá utilizarse cuando:

* el estado efectivo no haya podido determinarse suficientemente;
* exista una incidencia que impida resolverlo;
* y no pueda afirmarse correctamente ni éxito ni fallo.

Este final deberá utilizarse únicamente cuando la incertidumbre real sobre el estado persista.

### 18.6. Final por incidencia sin cambio

Cuando una incidencia impida continuar antes de la aplicación y pueda determinarse que no hubo modificación, podrá finalizar en:

**Cambio no realizado**

sin necesidad de crear:

**Incidencia**

como final independiente.

La incidencia constituye la causa o tratamiento del recorrido, no necesariamente el Resultado funcional final.

### 18.7. Finales funcionales utilizados

La representación UML vigente utiliza los siguientes cuatro Resultados finales:

1. **Cambio completado**
2. **Cambio no realizado**
3. **Cambio cancelado**
4. **Resultado no confirmado**

Estos cuatro Resultados se mantienen diferenciados porque representan estados funcionalmente distintos.

No deberá aumentarse el número de finales únicamente para reproducir individualmente cada excepción o causa de terminación.

Tampoco deberán fusionarse estos cuatro Resultados mientras dicha fusión implique perder la diferencia entre:

- éxito confirmado;
- ausencia confirmada de modificación;
- cancelación voluntaria;
- e incertidumbre persistente sobre el estado efectivo.

### 18.8. Representación consolidada de los finales

La representación UML vigente utiliza cuatro recorridos finales diferenciados:

1. `Informar cambio completado` → `Activity Final`;
2. `Informar cambio no realizado` → `Activity Final`;
3. `Informar cambio cancelado` → `Activity Final`;
4. `Informar resultado no confirmado` → `Activity Final`.

La utilización de cuatro `Activity Final` independientes evita hacer converger Resultados funcionalmente diferentes únicamente para reducir el número de nodos finales.

La diferenciación gráfica conserva:

- éxito;
- ausencia confirmada de cambio;
- cancelación voluntaria;
- e incertidumbre persistente

como Resultados reconocibles.

---

## 19. Trazabilidad funcional

### 19.1. Cadena principal

La trazabilidad principal de:

`DA-003 — Cambiar credenciales`

queda establecida como:

`RF-SEG-006 — Cambiar credenciales`

→ `RN-SEG-012 — Cambio de credenciales`

→ `CU-004 — Cambiar credenciales`

→ `DA-003 — Cambiar credenciales`

→ `DS-004 — Cambiar credenciales`.

`DS-004` constituye el Sequence Diagram relacionado vigente y utiliza `DA-003` como fuente gráfica funcional complementaria para interpretar temporalmente el recorrido consolidado.

La relación expresa trazabilidad documental y funcional.

No implica una dependencia UML automática entre los elementos citados ni una transformación uno a uno entre acciones, decisiones y elementos del Sequence Diagram.

### 19.2. Fuentes directas

Las fuentes directas principales son:

- `CU-004 — Cambiar credenciales`;
- `RF-SEG-006 — Cambiar credenciales`;
- `RN-SEG-012 — Cambio de credenciales`.

Estas fuentes justifican principalmente:

- inicio del cambio;
- legitimidad;
- validación;
- aplicación;
- credenciales provisionales;
- Resultado;
- trazabilidad;
- fallos;
- y estado efectivo.

### 19.3. Fuentes contextuales

Actúan como fuentes contextuales, cuando corresponda:

- `RF-SEG-003`;
- `RF-SEG-005`;
- `RF-SEG-007`;
- `RN-SEG-006`;
- `RN-SEG-007`;
- `RN-SEG-008`;
- `RN-SEG-009`;
- `RN-SEG-010`;
- `RN-SEG-011`;
- `RN-SEG-013`;
- `RN-AUD-003`;
- `DOM-001`;
- `DOM-002`;
- `DOM-003`;
- `ARQ-000`;
- `NOM-001`;
- `NOM-002`;
- `DA-000`;
- y `DA-002`.

Su relación con `DA-003` no implica que cada una de ellas deba producir una actividad, decisión o partición independiente.

### 19.4. Trazabilidad de decisiones

Las decisiones principales deberán poder justificarse mediante las fuentes responsables.

En particular:

| Decisión | Fuente principal |
|---|---|
| origen voluntario u obligatorio | `CU-004`, `RF-SEG-006`, `RN-SEG-012` |
| identidad suficientemente determinada | `CU-004`, `RF-SEG-006` |
| existencia de mecanismo aplicable | `CU-004` |
| necesidad de acreditación adicional | `CU-004`, `RF-SEG-006`, `RN-SEG-012` |
| legitimidad suficiente | `CU-004`, `RF-SEG-006`, `RN-SEG-012` |
| propuesta válida | `CU-004`, `RF-SEG-006`, `RN-SEG-012` |
| posibilidad de nueva propuesta | `CU-004` |
| cancelación solicitada | `CU-004` |
| cancelación todavía posible | `CU-004` |
| estado efectivo determinado | `CU-004`, `RN-SEG-012` |
| cambio realizado o no realizado | `CU-004`, `RN-SEG-012` |
| credenciales anteriores provisionales | `CU-004`, `RF-SEG-007`, `RN-SEG-013` |
| trazabilidad conservada suficientemente | `CU-004`, `RN-SEG-012`, `RN-AUD-003` |

### 19.5. Trazabilidad de Resultados

Los Resultados conceptuales principales serán:

- cambio completado;
- cambio no realizado;
- cambio cancelado;
- Resultado no confirmado.

Estos Resultados deberán poder derivarse del recorrido seguido y no únicamente del nodo final utilizado.

### 19.6. Relación con el Sequence Diagram

`DA-003` constituye una fuente gráfica funcional complementaria de:

`DS-004 — Cambiar credenciales`.

El Activity Diagram explica principalmente:

**qué recorrido se sigue y qué decisiones modifican dicho recorrido**.

El Sequence Diagram explica principalmente:

**qué participantes colaboran y en qué orden temporal se producen sus interacciones**.

La relación entre ambas representaciones no implica correspondencia uno a uno.

En particular:

* una acción de `DA-003` no implica automáticamente un mensaje;
* un `Decision Node` no implica automáticamente un Combined Fragment;
* un `Merge Node` no implica necesariamente un elemento explícito en `DS-004`;
* y las particiones:
    - `Usuario`;
    - `Sistema`

  no deberán trasladarse automáticamente como lifelines.

`DS-004` ha sido elaborado y consolidado conforme a `DS-000`, manteniendo `DA-003` como fuente complementaria sin sustituir a `CU-004` como fuente funcional principal.

---

## 20. Criterios de calidad

`DA-003` deberá considerarse preparado para revisión cuando se cumplan, según corresponda, los siguientes criterios:

1. existe una fuente principal identificada;
2. el nivel funcional o conceptual se mantiene;
3. las particiones son únicamente `Usuario` y `Sistema`;
4. cada acción tiene nombre comprensible;
5. cada acción relevante dispone de descripción incorporada durante su creación;
6. las decisiones representan condiciones funcionales reales;
7. las guardas son semánticas y comprensibles;
8. no se utilizan referencias artificiales tipo `F1`, `F2` cuando puede expresarse directamente la condición;
9. las convergencias alternativas utilizan `Merge Node`;
10. no se utilizan `Fork/Join` sin concurrencia real;
11. el cambio voluntario y obligatorio quedan diferenciados sin duplicar el flujo completo;
12. las credenciales provisionales conservan correctamente su carácter hasta un cambio satisfactorio;
13. la legitimidad no exige universalmente la credencial anterior;
14. la legitimidad no exige universalmente una sesión autenticada previa;
15. la propuesta inválida puede formar un ciclo cuando corresponda;
16. la cancelación está diferenciada del fallo;
17. `Aplicar cambio` no equivale a `Cambio completado`;
18. existe una determinación explícita del estado efectivo;
19. el estado indeterminado no vuelve directamente a aplicar el cambio;
20. el estado persistentemente indeterminado puede derivar a incidencia;
21. la trazabilidad permanece diferenciada del estado efectivo;
22. un fallo de trazabilidad no revierte automáticamente un cambio ya realizado;
23. el cambio no modifica Roles, Permisos ni Estado funcional del `Usuario`;
24. el cambio no cierra automáticamente otros contextos autenticados;
25. el cambio no crea automáticamente un nuevo contexto autenticado;
26. `Administrador del Sistema` no aparece como partición;
27. `Auditoria` no aparece como actor ni partición;
28. no se representa el flujo completo de recuperación;
29. no se representa el flujo completo de restablecimiento administrativo;
30. no se introducen mecanismos técnicos de autenticación;
31. los cuatro Resultados finales son comprensibles;
32. la disposición gráfica evita cruces innecesarios;
33. el documento Markdown y el diagrama UML representan el mismo comportamiento;
34. la representación aporta claridad adicional respecto de `CU-004`;
35. y el XMI permite contrastar posteriormente la estructura cuando resulte necesario.

La revisión visual, el contraste estructural mediante XMI y la revisión documental y transversal realizadas permiten considerar satisfechos los criterios anteriores.

La superación de estos criterios constituyó la base utilizada para la consolidación de `DA-003`.

La actualización posterior de referencias documentales y trazabilidad no modifica la representación UML consolidada ni sus decisiones funcionales.

---

## 21. Estado y alcance documental

Estado: **Consolidado**. La ficha conserva la definición funcional y UML consolidada de su fuente. La selección entregada al tutor es provisional como conjunto.

Los criterios de validación expresan las condiciones del diseño; esta edición documental no acredita pruebas de aplicación ejecutadas. La presencia del diagrama se ha comprobado en `cursos(1).xmi`; no se ha repetido una revisión visual ni una validación exhaustiva de todos sus elementos.

La representación es conceptual. Los mecanismos técnicos de autenticación, persistencia, protección de credenciales, recuperación y comunicación se concretan en sus documentos responsables.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
