# DA-002 — Recuperar credenciales

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-002 — Recuperar credenciales.jpg>).

**Descripción:** Documenta el flujo funcional conceptual de recuperación de credenciales, incluyendo acreditación de legitimidad, validación, modificación efectiva, cancelación, condiciones no disponibles, interrupciones, determinación posterior del estado y trazabilidad.

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación del diagrama](#2-identificación-del-diagrama)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes y trazabilidad](#4-fuentes-y-trazabilidad)
5. [5. Nivel de representación](#5-nivel-de-representación)
6. [6. Particiones y responsabilidades](#6-particiones-y-responsabilidades)
7. [7. Flujo principal](#7-flujo-principal)
8. [8. Acreditación de legitimidad](#8-acreditación-de-legitimidad)
9. [9. Condiciones no disponibles y recuperación pendiente](#9-condiciones-no-disponibles-y-recuperación-pendiente)
10. [10. Cancelación](#10-cancelación)
11. [11. Modificación efectiva y consistencia](#11-modificación-efectiva-y-consistencia)
12. [12. Interrupciones y determinación posterior del estado](#12-interrupciones-y-determinación-posterior-del-estado)
13. [13. Trazabilidad e incidencias](#13-trazabilidad-e-incidencias)
14. [14. Decisiones de modelado](#14-decisiones-de-modelado)
15. [15. Correspondencia con la materialización UML](#15-correspondencia-con-la-materialización-uml)
16. [16. Correspondencia con el modelo](#16-correspondencia-con-el-modelo)
17. [17. Criterios de validación](#17-criterios-de-validación)
18. [18. Estado y alcance documental](#18-estado-y-alcance-documental)

**Versión:** 1.0 · **Estado:** Consolidado · **Edición de entrega:** 2026-11-19

**Entrega provisional para revisión del tutor — no definitiva.**

## 1. Propósito

Documentar mediante un diagrama de actividad UML el flujo funcional conceptual definido para:

`CU-003 — Recuperar credenciales`

El diagrama deberá permitir comprender:

- cómo comienza una solicitud de recuperación;
- cómo se determina la identidad de acceso sobre la que se solicita recuperar la capacidad de autenticación;
- cómo se determina el mecanismo de recuperación aplicable;
- cómo se comprueba la disponibilidad de las condiciones necesarias para continuar;
- cómo se obtiene y evalúa evidencia suficiente para acreditar la legitimidad del actor;
- cómo se diferencia una acreditación suficiente de una insuficiente;
- cómo se evita que la recuperación revele innecesariamente información sensible;
- cómo se validan las nuevas credenciales o evidencias cuando corresponda;
- cómo puede cancelarse la recuperación antes de la modificación efectiva;
- cómo se realiza de forma controlada la modificación efectiva;
- cómo se diferencia una recuperación satisfactoria de una recuperación no completada;
- cómo se representa una recuperación que deba quedar pendiente de forma segura;
- cómo se tratan los fallos durante la modificación;
- cómo se representan las interrupciones;
- cómo se determina posteriormente el estado efectivo cuando una actuación pudo quedar interrumpida;
- cómo se trata una situación cuyo estado efectivo no pueda determinarse de forma suficientemente fiable;
- cómo se conserva la trazabilidad exigida;
- cómo se originan las incidencias que correspondan;
- y cómo finalizan los diferentes recorridos funcionales.

El diagrama no sustituirá a `CU-003`.

Su responsabilidad será representar gráficamente las decisiones y recorridos cuyo significado resulte más claro mediante UML Activity Diagram.

---

## 2. Identificación del diagrama

| Campo                              | Valor                             |
|------------------------------------|-----------------------------------|
| **Identificador**                  | `DA-002`                          |
| **Nombre**                         | Recuperar credenciales            |
| **Tipo UML**                       | Activity Diagram                  |
| **Nivel**                          | Funcional o conceptual            |
| **Elemento principal relacionado** | `CU-003 — Recuperar credenciales` |
| **Actor principal relacionado**    | `Usuario`                         |
| **Estado documental**              | Consolidado                       |
| **Estado en Visual Paradigm 17**   | Creado y consolidado              |

El nombre del diagrama en Visual Paradigm 17 es:

`DA-002 — Recuperar credenciales`

La numeración `DA-002` pertenece a la familia `DA` y es independiente de la numeración utilizada por los casos de uso.

La coincidencia parcial entre:

`DA-002`

y el comportamiento relacionado con:

`CU-003`

no expresa dependencia entre ambas secuencias de numeración.

---

## 3. Alcance

### 3.1. Inicio de la recuperación

`DA-002` comenzará cuando un `Usuario` solicite recuperar su capacidad de autenticación porque no puede utilizar normalmente las credenciales o evidencias requeridas.

El inicio del diagrama no deberá presuponer:

- existencia de un contexto autenticado;
- autenticación previa;
- conocimiento de las credenciales anteriores;
- asociación obligatoria entre `Usuario` y `Persona`;
- ni utilización de un mecanismo concreto de autenticación.

La solicitud de recuperación tampoco constituye por sí misma prueba suficiente de legitimidad.

### 3.2. Identidad de acceso

El diagrama podrá representar la necesidad funcional de determinar la identidad de acceso afectada.

La expresión:

`identidad de acceso`

deberá utilizarse conforme a `DOM-001` y `DOM-003`.

No deberá representarse como:

- una clase `IdentidadAcceso`;
- una entidad persistente;
- una tabla;
- un objeto técnico;
- ni un participante independiente

únicamente por aparecer en el flujo.

La determinación de una identidad de acceso tampoco deberá representarse como autenticación satisfactoria.

### 3.3. Mecanismo de recuperación

El diagrama deberá representar conceptualmente la determinación del mecanismo de recuperación aplicable.

No deberá fijar como mecanismo obligatorio:

- contraseña;
- correo electrónico;
- teléfono;
- SMS;
- código;
- enlace;
- token;
- certificado;
- dispositivo;
- dato biométrico;
- pregunta de seguridad;
- ni otro mecanismo técnico concreto.

Cuando el mecanismo aplicable requiera determinadas condiciones para continuar, el diagrama podrá representar funcionalmente su disponibilidad o ausencia.

### 3.4. Acreditación de legitimidad

El alcance incluye la obtención y evaluación de evidencia suficiente para determinar si el actor se encuentra legitimado para recuperar la capacidad de autenticación correspondiente.

El diagrama deberá diferenciar:

- legitimidad suficientemente acreditada;
- legitimidad insuficientemente acreditada;
- y situaciones en las que no pueda realizarse de forma segura la comprobación necesaria.

La representación no deberá revelar qué información interna concreta:

- existe;
- coincide;
- no coincide;
- identifica al `Usuario`;
- o permitió adoptar una decisión

cuando dicha revelación pueda comprometer la seguridad.

### 3.5. Validación de nuevas credenciales o evidencias

Cuando el mecanismo de recuperación requiera que el `Usuario` aporte o establezca nuevas credenciales o evidencias, el diagrama deberá representar su validación funcional antes de aceptar la modificación.

La validación deberá permitir diferenciar:

- propuesta válida;
- propuesta no válida.

Cuando la propuesta no resulte válida, el recorrido permitirá corregirla mediante el retorno correspondiente antes de una nueva validación.

`DA-002` no incorpora desde:

`¿Propuesta válida?`

una rama adicional específica de imposibilidad definitiva de continuar, porque dicha diferencia no resulta necesaria para representar el comportamiento consolidado de `CU-003`.

El diagrama no deberá definir:

- formato técnico;
- algoritmo criptográfico;
- longitud concreta;
- almacenamiento;
- hash;
- cifrado;
- generación de secretos;
- ni otros detalles de implementación.

### 3.6. Modificación efectiva

El alcance incluye la modificación o sustitución efectiva de las credenciales o evidencias aplicables cuando se hayan satisfecho las condiciones necesarias.

El diagrama deberá permitir diferenciar:

- preparación de la modificación;
- modificación efectiva;
- fallo durante la modificación;
- y estado posterior que pueda determinarse de forma fiable.

La modificación deberá representarse como una actuación funcional controlada.

Los mecanismos técnicos utilizados para garantizar atomicidad, consistencia, reversión o recuperación corresponderán a las fuentes arquitectónicas y de diseño responsables.

### 3.7. Cancelación

El alcance incluye la cancelación voluntaria cuando el mecanismo permita realizarla de forma segura antes de que la modificación efectiva haya quedado completada.

La cancelación deberá mantenerse diferenciada de:

- legitimidad insuficiente;
- propuesta no válida;
- imposibilidad de continuar;
- fallo del Sistema;
- interrupción;
- y recuperación satisfactoria.

### 3.8. Condiciones temporalmente no disponibles

El diagrama podrá representar situaciones en las que una condición necesaria para continuar no se encuentre disponible.

Esto incluye, cuando corresponda, ausencia de conectividad u otra condición necesaria para el mecanismo aplicable.

La falta de disponibilidad no deberá representarse como autorización para reducir las condiciones de seguridad.

Cuando resulte permitido por las fuentes vigentes, la recuperación podrá quedar pendiente de forma segura hasta que puedan cumplirse las condiciones necesarias.

### 3.9. Interrupciones

El alcance incluye interrupciones que puedan producirse antes, durante o después de la modificación efectiva.

Cuando una interrupción pueda dejar incertidumbre sobre el Resultado real de la actuación, el diagrama deberá representar la necesidad de determinar posteriormente el estado efectivo.

No deberá suponerse automáticamente:

- que la modificación no ocurrió;
- que ocurrió correctamente;
- ni que la recuperación fue satisfactoria.

### 3.10. Estado no determinable

Cuando después de una interrupción o fallo no pueda determinarse de forma suficientemente fiable el estado efectivo de la recuperación, el diagrama deberá representar un recorrido diferenciado.

Dicho recorrido:

- no declarará recuperación satisfactoria;
- no comunicará un éxito no confirmado;
- y derivará al tratamiento de incidencia que corresponda.

### 3.11. Trazabilidad

El alcance incluye la conservación de la trazabilidad exigida por las reglas vigentes.

La representación deberá mantener diferenciados:

- Resultado funcional de la recuperación;
- estado efectivo de las credenciales o evidencias;
- y Resultado del registro de trazabilidad.

Un fallo de `Auditoria` no deberá utilizarse para redefinir automáticamente el estado efectivo de las credenciales.

### 3.12. Finalización

El diagrama deberá permitir distinguir, como mínimo, finales conceptualmente diferentes para:

- recuperación satisfactoria;
- recuperación no completada;
- cancelación;
- recuperación pendiente cuando resulte aplicable;
- y situación que requiera tratamiento de incidencia.

No todos estos Resultados obligan necesariamente a utilizar un Activity Final diferente.

La decisión UML concreta deberá buscar claridad sin multiplicar innecesariamente los nodos finales.

### 3.13. Fuera de alcance

Quedan fuera del alcance de `DA-002`:

- iniciar sesión después de una recuperación satisfactoria;
- establecer automáticamente un contexto autenticado;
- determinar autorización funcional;
- modificar `UsuarioRol`;
- modificar `Rol`;
- modificar `PermisoRol`;
- modificar `Permiso`;
- modificar automáticamente el Estado funcional de `Usuario`;
- desbloquear o rehabilitar automáticamente un `Usuario`;
- cambiar credenciales dentro de un contexto ordinario ya legitimado;
- restablecer administrativamente las credenciales de otro `Usuario`;
- definir las capacidades del futuro caso de uso `Cambiar credenciales`;
- definir el futuro caso de restablecimiento administrativo;
- seleccionar definitivamente los mecanismos concretos de recuperación;
- definir protocolos;
- definir canales;
- definir almacenamiento;
- definir cifrado;
- definir tokens;
- definir códigos;
- definir sincronización técnica;
- definir mecanismos de persistencia;
- definir transacciones concretas;
- definir mecanismos técnicos de recuperación tras interrupciones;
- y cualquier otra decisión propia de arquitectura técnica o implementación.

Cuando alguna responsabilidad externa sea necesaria para comprender el flujo, `DA-002` deberá representar únicamente la decisión o actuación funcional imprescindible, sin desarrollar internamente comportamientos pertenecientes a otros casos de uso o niveles documentales.

---

## 4. Fuentes y trazabilidad

### 4.1. Fuente funcional principal

La fuente funcional principal de `DA-002` es:

`CU-003 — Recuperar credenciales`

El diagrama deberá representar únicamente comportamiento compatible con dicho caso de uso.

Cuando exista discrepancia entre el documento `DA-002` y `CU-003`, deberá revisarse primero cuál de los dos contiene la desviación antes de modificar el diagrama UML.

### 4.2. Requisito funcional principal

El requisito funcional principal relacionado es:

`RF-SEG-005 — Recuperar credenciales`

`DA-002` deberá mantenerse dentro de la responsabilidad funcional definida por dicho requisito.

### 4.3. Regla de negocio principal

La regla principal relacionada es:

`RN-SEG-011 — Recuperación de credenciales`

Su contenido condiciona especialmente:

- acreditación suficiente de legitimidad;
- separación entre recuperación y autenticación;
- protección frente a revelación innecesaria de información;
- independencia respecto de mecanismos técnicos concretos;
- ausencia de modificación automática de autorización o Estado;
- trazabilidad;
- y separación respecto del restablecimiento administrativo.

### 4.4. Reglas de seguridad y trazabilidad relacionadas

También deberán respetarse las reglas vigentes relacionadas con:

- autenticación;
- trazabilidad;
- seguridad;
- tratamiento de incidencias;
- comunicación;
- consistencia;
- e interrupciones.

Entre las referencias ya identificadas por `CU-003` se encuentran:

- `RN-SEG-006`;
- `RN-SEG-007`;
- `RN-SEG-008`;
- `RN-SEG-009`;
- `RN-AUD-003`.

Su relación con `DA-002` no convierte automáticamente todas sus responsabilidades en actividades internas del diagrama.

### 4.5. Dominio

`DA-002` deberá mantenerse compatible con:

- `DOM-001 — Glosario del dominio`;
- `DOM-002 — Reglas de negocio del dominio`;
- `DOM-003 — Modelo conceptual del dominio`.

En particular, deberá respetar la diferenciación entre:

- `Usuario`;
- identidad de acceso;
- credenciales;
- contexto autenticado;
- `Rol`;
- `Permiso`;
- autorización;
- y `Auditoria`.

La aparición funcional de:

- identidad de acceso;
- credenciales;
- o contexto autenticado

no deberá interpretarse como existencia automática de clases UML independientes.

### 4.6. Arquitectura

`ARQ-000 — Marco de documentación y gobierno de la arquitectura`

actuará como fuente para los principios arquitectónicos transversales aplicables.

`DA-002` deberá ser compatible especialmente con los criterios relativos a:

- consistencia;
- atomicidad;
- recuperación tras interrupciones;
- funcionamiento local u offline;
- separación entre estado funcional y trazabilidad;
- y tratamiento de incidencias.

El diagrama no deberá definir los mecanismos técnicos utilizados para materializar dichos principios.

### 4.7. Marco de diagramas de actividad

`DA-000 — Marco de diagramas de actividad`

constituye la fuente responsable de:

- nivel del diagrama;
- granularidad;
- actividades;
- decisiones;
- guardas;
- convergencias;
- bifurcaciones;
- sincronización;
- particiones;
- excepciones;
- interrupciones;
- trazabilidad;
- relación con Visual Paradigm 17;
- y criterios de calidad aplicables a `DA-002`.

### 4.8. Casos de uso relacionados

Resultan especialmente relacionados:

- `CU-001 — Iniciar sesión`;
- `CU-002 — Cerrar sesión`.

`CU-001` constituye el comportamiento independiente mediante el que podrá intentarse posteriormente la autenticación después de una recuperación satisfactoria.

`CU-002` pertenece al mismo ámbito funcional de seguridad y acceso, pero no forma parte del flujo de recuperación.

`DA-002` no deberá introducir una relación UML de comportamiento con dichos casos que no se encuentre respaldada por las fuentes responsables.

### 4.9. Diagramas relacionados

`DA-001 — Cerrar sesión`

actúa únicamente como precedente documental y de aplicación de las reglas de la familia `DA`.

No constituye fuente funcional de `DA-002`.

`DS-003 — Recuperar credenciales`

ha sido elaborado y consolidado y utiliza `DA-002` como fuente complementaria para comprender el flujo global, las decisiones, alternativas, excepciones, incidencias y Resultados relevantes de la recuperación.

Esta relación no implica trasladar automáticamente las particiones de `DA-002` a lifelines de `DS-003`.

### 4.10. Trazabilidad resumida

La trazabilidad principal de `DA-002` es:

`RF-SEG-005`

→ `RN-SEG-011`

→ `CU-003 — Recuperar credenciales`

→ `DA-002 — Recuperar credenciales`

La trazabilidad continúa actualmente mediante:

`DA-002 — Recuperar credenciales`

→ `DS-003 — Recuperar credenciales`

Esta secuencia expresa trazabilidad documental.

No implica dependencia UML automática entre los elementos citados.

---

## 5. Nivel de representación

### 5.1. Nivel seleccionado

`DA-002 — Recuperar credenciales` se representa en nivel:

**Funcional o conceptual**

El diagrama representará:

- actividades funcionales;
- decisiones;
- guardas;
- recorridos alternativos;
- cancelaciones;
- interrupciones;
- excepciones;
- Resultados;
- y responsabilidades

sin comprometer una solución técnica concreta.

La representación deberá derivarse principalmente de:

`CU-003 — Recuperar credenciales`

y mantenerse compatible con:

- `RF-SEG-005`;
- `RN-SEG-011`;
- `DOM-001`;
- `DOM-002`;
- `DOM-003`;
- `ARQ-000`;
- y `DA-000`.

### 5.2. Consecuencias del nivel seleccionado

Las actividades deberán expresarse mediante formulaciones funcionales como:

- solicitar recuperación;
- determinar identidad de acceso;
- determinar mecanismo de recuperación aplicable;
- comprobar condiciones necesarias;
- solicitar evidencia de legitimidad;
- aportar evidencia;
- evaluar legitimidad;
- permitir establecer nuevas credenciales o evidencias;
- aportar nuevas credenciales o evidencias;
- validar propuesta;
- aplicar modificación;
- determinar Resultado;
- conservar trazabilidad;
- informar al `Usuario`;
- determinar estado efectivo cuando el Resultado no pueda conocerse de forma suficientemente fiable;
- y tratar incidencia.

No deberán incorporarse en esta versión acciones como:

- consultar tabla concreta;
- ejecutar una consulta SQL;
- generar token;
- generar código OTP;
- enviar SMS;
- enviar correo electrónico;
- crear enlace de recuperación;
- calcular hash;
- cifrar credencial;
- ejecutar `commit`;
- ejecutar `rollback`;
- guardar en una tabla concreta;
- sincronizar mediante una API;
- invocar un controlador;
- llamar a un endpoint;
- ni otras operaciones propias de diseño técnico o implementación.

### 5.3. Granularidad

Las actividades deberán mantener una granularidad funcional homogénea.

No deberán mezclarse:

- decisiones funcionales de recuperación;
- con pasos internos propios de un mecanismo técnico concreto.

Cuando una actividad pueda requerir internamente varias operaciones, pero dichas operaciones todavía no estén definidas por las fuentes responsables, deberá representarse mediante una acción conceptual única.

Por ejemplo:

`acreditar legitimidad`

no deberá descomponerse todavía necesariamente en:

- recibir código;
- validar código;
- consultar proveedor;
- comprobar dispositivo;
- ni otras actuaciones específicas.

Del mismo modo:

`aplicar modificación de credenciales`

no deberá convertirse todavía en una secuencia técnica de persistencia.

### 5.4. Decisiones visibles

El diagrama deberá representar únicamente decisiones que tengan consecuencias funcionales relevantes.

Entre ellas podrán encontrarse:

- ¿existe un mecanismo de recuperación aplicable?;
- ¿están disponibles las condiciones necesarias?;
- ¿la legitimidad ha quedado suficientemente acreditada?;
- ¿la propuesta de nuevas credenciales o evidencias es válida?;
- ¿el `Usuario` cancela?;
- ¿la modificación puede completarse?;
- ¿puede determinarse el estado efectivo después de una interrupción?;
- ¿la trazabilidad obligatoria puede conservarse?;
- y ¿la incidencia requiere tratamiento posterior?

Las guardas deberán expresar condiciones funcionales comprensibles.

No deberán utilizar formulaciones técnicas como:

- `[HTTP 200]`;
- `[token válido]`;
- `[UPDATE correcto]`;
- `[commit realizado]`;
- ni equivalentes

mientras el diagrama permanezca en nivel funcional o conceptual.

---

## 6. Particiones y responsabilidades

### 6.1. Criterio general

`DA-002` utiliza dos particiones funcionales:

- `Usuario`;
- `Sistema`.

Esta separación permite distinguir:

- actuaciones iniciadas o realizadas por el actor;
- y actuaciones funcionales realizadas internamente por el Sistema.

No se utilizan particiones adicionales para:

- `Administrador del Sistema`;
- `Gestor`;
- `Auditoria`;
- persistencia;
- servicios;
- comunicación;
- mecanismos de recuperación;
- ni otros componentes internos.

Las particiones representan responsabilidades funcionales y no componentes técnicos, clases, servicios o participantes de un Sequence Diagram.

### 6.2. Partición `Usuario`

La partición:

`Usuario`

representará las actuaciones realizadas directamente por el actor que solicita recuperar su propia capacidad de autenticación.

Podrá contener, entre otras, las acciones:

- solicitar recuperación;
- proporcionar la información necesaria para identificar funcionalmente el acceso afectado;
- aportar evidencia de legitimidad;
- decidir cancelar cuando resulte permitido;
- aportar nuevas credenciales o evidencias;
- corregir una propuesta no válida;
- y recibir o interpretar funcionalmente el Resultado comunicado.

La utilización de la partición `Usuario` no implica que el Sistema haya acreditado ya que quien actúa sea realmente el titular de la identidad de acceso indicada.

La legitimidad deberá determinarse durante el flujo.

### 6.3. Partición `Sistema`

La partición:

`Sistema`

representará las actuaciones conceptuales realizadas por el Sistema.

Podrá incluir:

- recibir la solicitud;
- determinar internamente la identidad de acceso aplicable cuando corresponda;
- determinar el mecanismo de recuperación permitido;
- comprobar las condiciones necesarias;
- solicitar evidencia de legitimidad;
- evaluar dicha evidencia;
- decidir si la legitimidad resulta suficiente;
- permitir el establecimiento de nuevas credenciales o evidencias;
- validar la propuesta;
- aplicar la modificación;
- determinar el estado efectivo;
- conservar trazabilidad;
- informar del Resultado;
- y tratar conceptualmente incidencias e interrupciones.

`Sistema` no representa:

- una clase;
- un servicio;
- un controlador;
- un componente;
- una API;
- ni una aplicación concreta.

### 6.4. Responsabilidades internas no convertidas en particiones

Durante la recuperación existirán responsabilidades funcionales diferenciables, entre ellas:

- identificación del acceso;
- acreditación de legitimidad;
- validación de credenciales;
- modificación de credenciales;
- trazabilidad;
- tratamiento de incidencias.

No se consideran inicialmente particiones independientes porque:

- todavía no existe una arquitectura interna suficientemente consolidada que las convierta en elementos autónomos;
- introducirlas podría anticipar futuros participantes del `DS-003`;
- y el objetivo de `DA-002` es representar el flujo, no la colaboración interna entre responsabilidades.

Estas responsabilidades podrán expresarse mediante acciones conceptuales dentro de:

`Sistema`

y desarrollarse posteriormente en `DS-003` cuando corresponda.

### 6.5. `Administrador del Sistema`

`Administrador del Sistema` no deberá utilizarse como partición de `DA-002`.

El restablecimiento administrativo de credenciales de otro `Usuario` constituye un comportamiento funcional independiente y queda fuera del alcance de este diagrama.

La existencia de un procedimiento alternativo administrativo podrá aparecer únicamente como:

- Resultado;
- referencia;
- o salida del flujo de recuperación autónoma

cuando las fuentes lo justifiquen.

No deberá desarrollarse internamente dentro de `DA-002`.

### 6.6. `Gestor`

`Gestor` tampoco deberá utilizarse como partición de `DA-002`.

El `Gestor` no participa en la recuperación autónoma por el mero hecho de poder recibir posteriormente una comunicación de incidencia.

La recepción de una comunicación transversal no convierte al destinatario en responsable de las actividades internas del flujo representado.

### 6.7. Cambio de responsabilidad

El paso entre las particiones deberá representar únicamente transferencia de control funcional.

Por ejemplo:

`Usuario`

→ `solicitar recuperación de credenciales`

→ `Sistema`

→ `solicitar evidencia de legitimidad`

→ `Usuario`

→ `aportar evidencia de legitimidad`

→ `Sistema`

No deberán representarse estos cambios como mensajes UML.

Los mensajes y su orden temporal detallado corresponderán posteriormente al:

`DS-003 — Recuperar credenciales`.

---

## 7. Flujo principal

### 7.1. Nodo inicial

El diagrama comenzará mediante un único:

`Initial Node`

ubicado conceptualmente al inicio del comportamiento.

No deberán representarse como actividades previas al nodo inicial:

- existencia de una aplicación;
- disponibilidad de una pantalla;
- carga del Sistema;
- presentación de un formulario;
- ni otras precondiciones técnicas.

### 7.2. Solicitar recuperación

**Partición:** `Usuario`

Primera acción:

`solicitar recuperación de credenciales`

Esta acción representa la decisión del actor de iniciar el procedimiento para recuperar su propia capacidad de autenticación.

Después de esta acción, el control pasa a:

`Sistema`.

### 7.3. Recibir y tratar la solicitud

**Partición:** `Sistema`

Acción:

`recibir solicitud de recuperación`

La recepción de la solicitud no implica que:

- la identidad indicada exista;
- el actor sea su titular;
- la recuperación sea posible;
- ni que pueda completarse.

### 7.4. Determinar acceso y condiciones aplicables

**Partición:** `Sistema`

Acción conceptual:

`determinar identidad de acceso y condiciones aplicables`

Esta acción representa la determinación interna necesaria para resolver:

- qué acceso pretende recuperarse;
- qué condiciones funcionales resultan aplicables;
- y qué mecanismo de recuperación puede utilizarse.

La actividad no deberá revelar al `Usuario` información interna sensible.

### 7.5. Determinar mecanismo aplicable

**Partición:** `Sistema`

Acción:

`determinar mecanismo de recuperación aplicable`

A continuación deberá existir una decisión:

`¿Existe un mecanismo aplicable?`

Guardas previstas:

- `[sí]`;
- `[no]`.

El recorrido:

`[no]`

derivará al tratamiento correspondiente definido posteriormente en:

`9. Condiciones no disponibles y recuperación pendiente`

o a una finalización no satisfactoria cuando no exista posibilidad de continuación.

El recorrido:

`[sí]`

continuará con la comprobación de condiciones necesarias.

### 7.6. Comprobar condiciones necesarias

**Partición:** `Sistema`

Acción:

`comprobar condiciones necesarias`

A continuación deberá representarse la decisión:

`¿Condiciones disponibles?`

Guardas:

- `[sí]`;
- `[no]`.

El recorrido:

`[no]`

deberá dirigirse al tratamiento definido en:

`9. Condiciones no disponibles y recuperación pendiente`.

El recorrido:

`[sí]`

continuará con la acreditación de legitimidad.

### 7.7. Solicitar evidencia de legitimidad

**Partición:** `Sistema`

Acción:

`solicitar evidencia de legitimidad`

La acción representa funcionalmente la petición de las actuaciones o evidencias necesarias conforme al mecanismo aplicable.

No deberá indicar qué evidencia concreta se utiliza.

### 7.8. Aportar evidencia

**Partición:** `Usuario`

Acción:

`aportar evidencia de legitimidad`

Después de esta acción, el control retorna a:

`Sistema`.

### 7.9. Evaluar legitimidad

**Partición:** `Sistema`

Acción:

`evaluar legitimidad`

A continuación se representará la decisión:

`¿Legitimidad suficientemente acreditada?`

Guardas:

- `[sí]`;
- `[no]`.

El recorrido:

`[no]`

se desarrollará en:

`8. Acreditación de legitimidad`

porque podrá existir:

- nuevo intento;
- evidencia adicional;
- o finalización sin recuperación.

El recorrido:

`[sí]`

continuará con la posibilidad de establecer las nuevas credenciales o evidencias.

### 7.10. Permitir establecer nuevas credenciales o evidencias

**Partición:** `Sistema`

Acción:

`permitir establecer nuevas credenciales o evidencias`

Esta acción no deberá interpretarse todavía como modificación efectiva.

Representa únicamente que las condiciones funcionales para continuar han sido satisfechas.

### 7.11. Aportar nuevas credenciales o evidencias

**Partición:** `Usuario`

Acción:

`aportar nuevas credenciales o evidencias`

El contenido concreto dependerá del mecanismo aplicable.

### 7.12. Validar propuesta

**Partición:** `Sistema`

Acción:

`validar nuevas credenciales o evidencias`

A continuación deberá existir una decisión:

`¿Propuesta válida?`

Guardas:

- `[sí]`;
- `[no]`.

El recorrido:

`[no]`

permitirá, cuando resulte aplicable, volver a:

`aportar nuevas credenciales o evidencias`

sin reiniciar necesariamente toda la recuperación.

El recorrido:

`[sí]`

continuará hacia la modificación efectiva.

### 7.13. Posibilidad de cancelación

Antes de realizar la modificación efectiva existe una posibilidad diferenciada de:

`cancelar recuperación`

representada mediante:

`¿Continuar con la recuperación?`

con las guardas:

- `[continuar]`;
- `[cancelar]`.

La rama:

`[continuar]`

permite avanzar hacia:

`aplicar modificación de credenciales o evidencias`.

La rama:

`[cancelar]`

conduce al tratamiento específico de cancelación desarrollado en:

`10. Cancelación`.

La cancelación no deberá confundirse con:

- propuesta no válida;
- legitimidad insuficiente;
- falta de condiciones;
- recuperación pendiente;
- ni fallo del Sistema.

### 7.14. Aplicar modificación

**Partición:** `Sistema`

Acción:

`aplicar modificación de credenciales o evidencias`

Esta acción representa el cambio funcional efectivo.

No deberá descomponerse en operaciones técnicas de persistencia.

Después de esta acción deberá determinarse si la actuación se ha completado de forma fiable.

### 7.15. Determinar Resultado de la modificación

**Partición:** `Sistema`

Decisión:

`¿Modificación completada de forma fiable?`

Guardas:

- `[sí]`;
- `[no]`.

El recorrido:

`[no]`

se desarrollará posteriormente en:

`11. Modificación efectiva y consistencia`

y:

`12. Interrupciones y determinación posterior del estado`

según la naturaleza del fallo.

El recorrido:

`[sí]`

continuará con la trazabilidad.

### 7.16. Conservar trazabilidad

**Partición:** `Sistema`

Acción:

`conservar trazabilidad de la recuperación`

A continuación deberá evaluarse, conforme a las reglas vigentes:

`¿Trazabilidad obligatoria conservada?`

La consecuencia de un Resultado no satisfactorio se desarrollará en:

`13. Trazabilidad e incidencias`.

El recorrido satisfactorio continuará hacia la comunicación final.

### 7.17. Informar recuperación completada

**Partición:** `Sistema`

Acción:

`informar recuperación completada`

La información comunicada deberá indicar la finalización satisfactoria del procedimiento sin afirmar que exista ya un contexto autenticado.

### 7.18. Final satisfactorio

Después de informar el Resultado satisfactorio se alcanzará un final correspondiente conceptualmente a:

`recuperación completada`

La finalización de `DA-002` no deberá enlazar automáticamente con:

`CU-001 — Iniciar sesión`.

La autenticación posterior constituye un comportamiento independiente.

### 7.19. Resumen conceptual del recorrido principal

El recorrido principal podrá resumirse como:

`Initial Node`

→ `Usuario: solicitar recuperación de credenciales`

→ `Sistema: recibir solicitud de recuperación`

→ `Sistema: determinar identidad de acceso y condiciones aplicables`

→ `Sistema: determinar mecanismo de recuperación aplicable`

→ `¿Existe un mecanismo aplicable?`

→ `[sí]`

→ `Sistema: comprobar condiciones necesarias`

→ `¿Condiciones disponibles?`

→ `[sí]`

→ `Sistema: solicitar evidencia de legitimidad`

→ `Usuario: aportar evidencia de legitimidad`

→ `Sistema: evaluar legitimidad`

→ `¿Legitimidad suficientemente acreditada?`

→ `[sí]`

→ `Sistema: permitir establecer nuevas credenciales o evidencias`

→ `Usuario: aportar nuevas credenciales o evidencias`

→ `Sistema: validar nuevas credenciales o evidencias`

→ `¿Propuesta válida?`

→ `[sí]`

→ `¿Continuar con la recuperación?`

→ `[continuar]`

→ `Sistema: aplicar modificación de credenciales o evidencias`

→ `¿Modificación completada de forma fiable?`

→ `[sí]`

→ `Sistema: conservar trazabilidad de la recuperación`

→ `¿Trazabilidad obligatoria conservada?`

→ `[sí]`

→ `Sistema: informar recuperación completada`

→ `Activity Final`

Los recorridos alternativos y excepcionales correspondientes a:

- ausencia de mecanismo aplicable;
- condiciones no disponibles;
- legitimidad insuficiente;
- propuesta no válida;
- cancelación;
- modificación no completada;
- estado no determinable;
- y fallo de trazabilidad

se desarrollan en los apartados siguientes sin alterar el significado del flujo principal.

---

## 8. Acreditación de legitimidad

### 8.1. Resultado insuficiente

Cuando, después de:

`evaluar legitimidad`

la decisión:

`¿Legitimidad suficientemente acreditada?`

produzca:

`[no]`

el diagrama deberá representar que:

- no se permite modificar las credenciales o evidencias;
- no se considera satisfactoria la recuperación;
- y debe determinarse si el mecanismo aplicable permite continuar mediante un nuevo intento o evidencia adicional.

### 8.2. Posibilidad de nuevo intento

Después del Resultado:

`[legitimidad insuficiente]`

se representará una decisión conceptual:

`¿Puede realizarse una nueva acreditación?`

Guardas previstas:

- `[sí]`;
- `[no]`.

El recorrido:

`[sí]`

deberá retornar mediante un:

`Merge Node`

al punto anterior a:

`solicitar evidencia de legitimidad`

de forma que el flujo pueda volver a ejecutar:

`Sistema: solicitar evidencia de legitimidad`

→ `Usuario: aportar evidencia de legitimidad`

→ `Sistema: evaluar legitimidad`

No deberá volver automáticamente al inicio completo de la recuperación salvo que una fuente futura establezca esa necesidad.

### 8.3. Finalización por legitimidad insuficiente

Cuando:

`¿Puede realizarse una nueva acreditación?`

produzca:

`[no]`

el Sistema deberá:

`informar que la recuperación no puede completarse`

sin revelar innecesariamente:

- qué información interna existe;
- qué elemento concreto no coincidió;
- si la identidad indicada existe;
- ni otra información que pueda reducir la seguridad.

El recorrido finalizará conceptualmente como:

`recuperación no completada`

### 8.4. Protección frente a revelación de información

La decisión:

`¿Legitimidad suficientemente acreditada?`

deberá representar únicamente el Resultado funcional.

No deberán incorporarse ramas como:

- `[correo incorrecto]`;
- `[teléfono incorrecto]`;
- `[código incorrecto]`;
- `[usuario inexistente]`;
- ni otras guardas que revelen el mecanismo concreto o información interna.

El diagrama deberá preservar la abstracción establecida por `CU-003`.

### 8.5. Merge de reintento

La convergencia de:

- primer intento;
- nuevo intento;
- evidencia adicional

deberá realizarse mediante un:

`Merge Node`

cuando sea necesario para que todos esos recorridos continúen hacia la misma acción:

`solicitar evidencia de legitimidad`

No deberá utilizarse un `Join Node`, porque los recorridos son alternativos y no concurrentes.

---

## 9. Condiciones no disponibles y recuperación pendiente

### 9.1. Origen del recorrido

Este recorrido podrá alcanzarse desde:

- `¿Existe un mecanismo aplicable?`;
- `¿Condiciones disponibles?`;
- u otra comprobación funcional posterior que determine que una condición necesaria para continuar no se encuentra disponible.

La fuente principal establece que una condición no disponible puede deberse, entre otras causas, a falta de conectividad, indisponibilidad temporal de una fuente necesaria o imposibilidad de completar una comprobación requerida.

### 9.2. Ausencia de mecanismo aplicable

Cuando:

`¿Existe un mecanismo aplicable?`

produzca:

`[no]`

el Sistema deberá:

`determinar Resultado de recuperación no disponible`

A continuación podrá:

`informar que la recuperación no puede completarse`

sin revelar innecesariamente:

- existencia de la identidad;
- situación interna del `Usuario`;
- ni causa sensible concreta.

El recorrido finalizará como:

`recuperación no completada`

Cuando exista otro procedimiento permitido, podrá indicarse conceptualmente su existencia sin desarrollar dicho procedimiento dentro de `DA-002`.

### 9.3. Condiciones temporalmente no disponibles

Cuando:

`¿Condiciones disponibles?`

produzca:

`[no]`

el Sistema deberá representar conceptualmente:

`determinar tratamiento por condiciones no disponibles`

A continuación deberá existir una decisión:

`¿Puede quedar pendiente de forma segura?`

Guardas:

- `[sí]`;
- `[no]`.

### 9.4. Recuperación pendiente

Cuando:

`¿Puede quedar pendiente de forma segura?`

produzca:

`[sí]`

el Sistema deberá:

`conservar estado pendiente permitido`

y posteriormente:

`informar recuperación pendiente`

El recorrido finalizará conceptualmente como:

`recuperación pendiente`

Este estado no equivale a:

- recuperación satisfactoria;
- recuperación rechazada;
- cancelación;
- ni fallo técnico.

### 9.5. No puede conservarse pendiente

Cuando:

`¿Puede quedar pendiente de forma segura?`

produzca:

`[no]`

el Sistema deberá:

`informar que la recuperación no puede completarse`

y finalizar como:

`recuperación no completada`

El Sistema no deberá reducir las condiciones de seguridad para evitar esta finalización.

### 9.6. Funcionamiento offline

El diagrama podrá incluir una nota funcional asociada a:

`¿Condiciones disponibles?`

con el texto:

`La ausencia de conectividad no obliga a reducir las condiciones de seguridad ni implica que todo mecanismo de recuperación pueda completarse offline.`

No deberá representarse:

- sincronización concreta;
- reintento técnico;
- almacenamiento local específico;
- cola;
- API;
- ni otro mecanismo de implementación.

### 9.7. Convergencias

Los recorridos correspondientes a:

- ausencia de mecanismo aplicable;
- condiciones no disponibles cuando la recuperación no puede quedar pendiente;
- y legitimidad insuficiente cuando no puede realizarse una nueva acreditación;

convergen mediante un:

`Merge Node`

antes de:

`informar que la recuperación no puede completarse`.

Estos recorridos comparten el mismo tratamiento funcional posterior y no requieren duplicar la acción de información.

El recorrido correspondiente a:

`recuperación pendiente`

se mantiene separado porque produce un Resultado funcional distinto.

El `Merge Node` representa convergencia de recorridos alternativos y no concurrencia.

---

## 10. Cancelación

### 10.1. Criterio general

La cancelación representa la decisión voluntaria del `Usuario` de abandonar la recuperación antes de que la modificación efectiva haya quedado completada.

`CU-003` permite dicha cancelación cuando el mecanismo aplicable pueda realizarla de forma segura.

### 10.2. Punto de cancelación

No se representará una decisión:

`¿Cancelar?`

después de cada actividad del diagrama.

Para evitar complejidad innecesaria, se utilizará una única decisión conceptual situada inmediatamente antes de:

`aplicar modificación de credenciales o evidencias`

con la formulación:

`¿Continuar con la recuperación?`

Guardas:

- `[continuar]`;
- `[cancelar]`.

Esta representación expresa el último punto funcional claramente seguro antes de la modificación efectiva.

No impide que, en una futura implementación, puedan existir otros puntos de cancelación cuando el mecanismo concreto lo permita.

### 10.3. Recorrido de cancelación

Cuando la guarda sea:

`[cancelar]`

el control pasará a la partición:

`Sistema`

mediante la acción:

`cancelar recuperación`

A continuación:

`conservar trazabilidad de la cancelación`

→ `informar recuperación cancelada`

El recorrido finalizará conceptualmente como:

`recuperación cancelada`.

### 10.4. Efectos de la cancelación

La cancelación no deberá representarse como:

- fallo;
- legitimidad insuficiente;
- recuperación rechazada;
- modificación del Estado del `Usuario`;
- bloqueo;
- cierre de sesión;
- ni modificación de Roles o Permisos.

Cuando todavía no se haya producido modificación efectiva, deberán preservarse las credenciales o evidencias anteriores conforme a las fuentes funcionales vigentes.

### 10.5. Cancelación después de modificación efectiva

`DA-002` no deberá representar una cancelación ordinaria después de:

`aplicar modificación de credenciales o evidencias`

Una vez iniciada o completada la modificación efectiva, cualquier fallo o interrupción deberá tratarse mediante los recorridos de consistencia y recuperación, no como cancelación voluntaria.

---

## 11. Modificación efectiva y consistencia

### 11.1. Inicio de la modificación

La acción:

`aplicar modificación de credenciales o evidencias`

marca el punto en el que la recuperación puede producir un cambio funcional efectivo.

A partir de este punto deberá mantenerse claramente diferenciada la situación anterior a la modificación de:

- modificación completada;
- modificación no completada;
- modificación interrumpida;
- y estado no determinable.

### 11.2. Resultado fiable

Después de:

`aplicar modificación de credenciales o evidencias`

el Sistema deberá determinar:

`¿Modificación completada de forma fiable?`

Guardas:

- `[sí]`;
- `[no]`.

El recorrido:

`[sí]`

continuará hacia:

`conservar trazabilidad de la recuperación`

El recorrido:

`[no]`

deberá dirigirse al tratamiento excepcional correspondiente.

### 11.3. Fallo durante la modificación

Cuando la modificación no pueda completarse correctamente, el diagrama deberá representar la acción conceptual:

`preservar consistencia de la actuación`

seguida de:

`determinar estado efectivo de la modificación`

No deberán representarse como acciones funcionales:

- `commit`;
- `rollback`;
- journaling;
- compensación;
- reintento técnico;
- escritura en base de datos;
- ni otros mecanismos concretos.

`CU-003` exige que una unidad funcional de actualización no quede aceptada en un estado parcial o incoherente y que el estado efectivo pueda determinarse cuando resulte posible.

### 11.4. Determinación del estado efectivo

Después de:

`determinar estado efectivo de la modificación`

se representará una decisión:

`¿Estado efectivo determinable?`

Guardas:

- `[sí]`;
- `[no]`.

### 11.5. Estado determinable

Cuando:

`¿Estado efectivo determinable?`

produzca:

`[sí]`

deberá representarse otra decisión:

`¿Modificación efectivamente completada?`

Guardas:

- `[modificación completada]`;
- `[modificación no completada]`.

#### `[modificación completada]`

El flujo reconocerá el estado efectivo y continuará con las actuaciones posteriores que correspondan:

`conservar trazabilidad de la recuperación`

#### `[modificación no completada]`

El flujo deberá:

`preservar estado coherente`

y posteriormente:

`informar recuperación no completada`

### 11.6. Estado no determinable

Cuando:

`¿Estado efectivo determinable?`

produzca:

`[no]`

el recorrido deberá dirigirse al `Merge Node` común de situaciones no determinables.

A partir de dicho `Merge Node`:

`tratar situación no determinable`

→ `originar incidencia`

→ `informar que la recuperación no puede confirmarse`

→ final correspondiente.

El `Merge Node` permite reutilizar el mismo tratamiento cuando tampoco resulte conocido el estado efectivo de las credenciales después de un fallo de trazabilidad no persistente ni impeditivo.

El Sistema no deberá:

- declarar recuperación satisfactoria;
- comunicar éxito no confirmado;
- asumir que la modificación no ocurrió;
- ni asumir que la modificación quedó completada.

El tratamiento interno posterior de la incidencia queda fuera del alcance de `DA-002`.

### 11.7. Interrupción durante la modificación

Cuando se produzca una interrupción cuya consecuencia no pueda evaluarse inmediatamente, el diagrama no deberá suponer:

* que la modificación se completó;
* ni que no llegó a producirse.

La interrupción no requerirá un recorrido ejecutable independiente cuando funcionalmente produzca la misma incertidumbre que un fallo cuya consecuencia no pueda determinarse directamente.

En estos casos quedará comprendida en el recorrido:

`¿Modificación completada de forma fiable?`

→ `[no]`

→ `preservar consistencia de la actuación`

→ `determinar estado efectivo de la modificación`

La existencia de una interrupción se documentará adicionalmente mediante una `Note` que deje constancia de que:

* una interrupción no implica por sí misma éxito;
* una interrupción no implica por sí misma fracaso;
* no deberá repetirse automáticamente la modificación;
* y deberá determinarse posteriormente el estado efectivo cuando el Resultado no pueda conocerse inmediatamente.

Esta representación permite reutilizar el tratamiento común de:

* estado determinable;
* modificación efectivamente completada;
* modificación no completada;
* estado no determinable;
* trazabilidad;
* e incidencia,

sin duplicar recorridos funcionalmente equivalentes.

### 11.8. Trazabilidad después de modificación efectiva

Cuando pueda determinarse de forma fiable que la modificación quedó completada, el flujo deberá reconocer ese estado antes de evaluar el Resultado de la trazabilidad.

Por tanto:

`estado efectivo de credenciales`

y:

`Resultado de trazabilidad`

deberán mantenerse como decisiones conceptualmente diferenciadas.

Un fallo posterior de `Auditoria` no deberá convertir automáticamente una modificación efectiva en una modificación inexistente.

### 11.9. Convergencia hacia trazabilidad

Podrán converger mediante un:

`Merge Node`

antes de:

`conservar trazabilidad de la recuperación`

los recorridos:

- modificación completada directamente;
- modificación que, tras una interrupción o fallo, pueda determinarse posteriormente como efectivamente completada.

No deberá utilizarse un `Join Node`, porque no existe concurrencia entre dichos recorridos.

### 11.10. Resumen de nodos UML previstos

Este bloque introduce conceptualmente los siguientes nodos relevantes:

- `Decision Node` — ¿Puede realizarse una nueva acreditación?;
- `Merge Node` — retorno a solicitud de evidencia;
- `Decision Node` — ¿Puede quedar pendiente de forma segura?;
- `Decision Node` — ¿Continuar con la recuperación?;
- `Decision Node` — ¿Modificación completada de forma fiable?;
- `Decision Node` — ¿Estado efectivo determinable?;
- `Decision Node` — ¿Modificación efectivamente completada?;
- `Merge Node` — convergencia hacia trazabilidad.

No se identifica en estos recorridos ninguna necesidad actual de:

- `Fork Node`;
- `Join Node`;
- ni concurrencia funcional.

Las alternativas son mutuamente excluyentes y deberán representarse mediante decisiones, guardas y convergencias.

---

## 12. Interrupciones y determinación posterior del estado

### 12.1. Criterio general

`DA-002` deberá contemplar las interrupciones que puedan producirse durante una recuperación cuando exista posibilidad de que el estado efectivo de las credenciales o evidencias haya quedado afectado.

La interrupción no deberá interpretarse automáticamente como:

* recuperación satisfactoria;
* recuperación no completada;
* cancelación;
* ni reversión.

Cuando el Resultado no pueda conocerse inmediatamente, el flujo deberá conducir a una determinación posterior del estado efectivo.

No será necesario representar una interrupción mediante acciones independientes cuando pueda integrarse sin pérdida de significado en un recorrido funcional ya existente.

### 12.2. Interrupción antes de la modificación efectiva

Cuando una interrupción se produzca antes de:

`aplicar modificación de credenciales o evidencias`

y pueda determinarse de forma fiable que la modificación efectiva no llegó a iniciarse, la interrupción no producirá incertidumbre sobre el estado de las credenciales o evidencias.

En ese supuesto:

* la recuperación no se considerará satisfactoria;
* las credenciales o evidencias no se considerarán modificadas;
* no deberá suponerse una actuación parcial inexistente;
* y el procedimiento podrá finalizar o volver a iniciarse conforme a las reglas funcionales aplicables.

No será necesario introducir en el Activity Diagram acciones específicas destinadas a representar:

* interrupciones de interfaz;
* pérdida de navegación;
* pérdida de sesión;
* reanudación técnica;
* ni recuperación de infraestructura.

Estas cuestiones pertenecen a niveles de diseño o implementación cuando corresponda.

### 12.3. Interrupción durante o después del inicio de la modificación efectiva

Cuando una interrupción pueda producirse mientras se ejecuta o después de haberse iniciado:

`aplicar modificación de credenciales o evidencias`

y no pueda conocerse inmediatamente el Resultado, deberá utilizarse el mismo tratamiento funcional previsto para cualquier situación en la que la modificación no pueda considerarse completada de forma fiable.

El recorrido será:

`¿Modificación completada de forma fiable?`

→ `[no]`

→ `preservar consistencia de la actuación`

→ `determinar estado efectivo de la modificación`

La interrupción quedará documentada mediante una `Note` asociada conceptualmente a este recorrido.

Esta representación no implica:

* repetir automáticamente la modificación;
* reanudar exactamente desde la última acción ejecutada;
* ejecutar un reintento técnico;
* suponer que la modificación se completó;
* ni suponer que la modificación no se produjo.

Representa únicamente que, cuando el Resultado inmediato no resulte fiable, el Sistema deberá determinar posteriormente cuál es el estado efectivo alcanzado.

### 12.4. Decisión sobre estado efectivo

Después de:

`determinar estado efectivo de la actuación`

se utilizará la decisión:

`¿Estado efectivo determinable?`

Guardas:

- `[sí]`;
- `[no]`.

El recorrido:

`[sí]`

continuará hacia:

`¿Modificación efectivamente completada?`

El recorrido:

`[no]`

continuará hacia:

`tratar situación no determinable`

### 12.5. Modificación efectivamente completada

Cuando:

`¿Modificación efectivamente completada?`

produzca:

`[sí]`

el Sistema deberá reconocer el estado real resultante.

El flujo podrá converger mediante un:

`Merge Node`

con el recorrido ordinario previo a:

`conservar trazabilidad de la recuperación`

cuando todavía existan actuaciones posteriores pendientes.

No deberá repetirse automáticamente la modificación.

### 12.6. Modificación no completada

Cuando:

`¿Modificación efectivamente completada?`

produzca:

`[no]`

el Sistema deberá representar:

`preservar estado coherente`

A continuación:

`informar recuperación no completada`

El recorrido finalizará conceptualmente como:

`recuperación no completada`

El diagrama no deberá indicar cómo se realiza técnicamente:

- reversión;
- restauración;
- reconciliación;
- ni recuperación transaccional.

### 12.7. Estado no determinable

Cuando:

`¿Estado efectivo determinable?`

produzca:

`[no]`

el recorrido deberá dirigirse al `Merge Node` común de situaciones no determinables.

A partir de dicho `Merge Node`, el Sistema deberá ejecutar:

`tratar situación no determinable`

→ `originar incidencia`

→ `informar que la recuperación no puede confirmarse`

→ final correspondiente.

Este tratamiento deberá implicar:

- no declarar recuperación satisfactoria;
- no asumir que las credenciales anteriores continúan necesariamente vigentes;
- no asumir que las nuevas credenciales quedaron establecidas;
- no comunicar un Resultado no confirmado;
- y aplicar el tratamiento de incidencia correspondiente.

El mismo tratamiento común puede recibir también la rama en la que, después de un fallo de trazabilidad no persistente ni impeditivo, el estado efectivo de las credenciales no resulte conocido.

No deberá incorporarse una decisión genérica:

`¿Incidencia requiere intervención?`

porque la diferenciación necesaria de incidencias queda resuelta mediante las decisiones funcionales concretas consolidadas en `DA-002`.

### 12.8. Información al `Usuario`

Cuando el estado no pueda determinarse de forma fiable, el Sistema deberá comunicar un mensaje funcional coherente con dicha incertidumbre.

La acción se representa como:

`informar que la recuperación no puede confirmarse`

No deberá representarse como:

- `informar recuperación fallida`

si no puede determinarse realmente que la modificación no se completó;

ni como:

- `informar recuperación completada`

si tampoco puede confirmarse el éxito.

### 12.9. Tratamiento posterior

Cuando el estado efectivo no pueda determinarse de forma suficientemente fiable:

`tratar situación no determinable`

→ `originar incidencia`

→ `informar que la recuperación no puede confirmarse`

→ final conceptual de incidencia.

Este recorrido representa:

`estado efectivo no determinable derivado a incidencia`

y no requiere una decisión adicional:

`¿Incidencia requiere intervención?`

El tratamiento interno posterior de la incidencia queda fuera del alcance de `DA-002`.

### 12.10. No utilización de `Activity Final` prematuro

Una interrupción no deberá dirigirse directamente a un:

`Activity Final`

cuando todavía sea necesario determinar el estado efectivo.

El final deberá producirse únicamente después de haber alcanzado una conclusión funcional suficiente, como:

- recuperación completada;
- recuperación no completada;
- recuperación pendiente;
- recuperación cancelada;
- estado efectivo no determinable derivado a incidencia;
- estado funcional conocido con incidencia de trazabilidad;
- o incidencia persistente.

### 12.11. Relación con la arquitectura

La representación de interrupciones deberá mantenerse compatible con los principios arquitectónicos vigentes relativos a:

- consistencia;
- atomicidad;
- recuperación tras interrupciones;
- identificación de trabajo pendiente;
- y diferenciación entre estado funcional y `Auditoria`.

`DA-002` no deberá incorporar:

- `commit`;
- `rollback`;
- journaling;
- idempotencia;
- colas;
- reintentos;
- mecanismos concretos de recuperación;
- ni otras soluciones técnicas.

---

## 13. Trazabilidad e incidencias

### 13.1. Trazabilidad de la recuperación satisfactoria

Cuando la modificación haya quedado completada de forma fiable, el flujo deberá representar:

`conservar trazabilidad de la recuperación`

La acción deberá conservar únicamente el significado funcional necesario.

No deberá mostrar:

- tabla;
- registro físico;
- fichero;
- repositorio;
- servicio;
- API;
- ni mecanismo concreto de `Auditoria`.

### 13.2. Decisión sobre trazabilidad obligatoria

Después de:

`conservar trazabilidad de la recuperación`

se representará la decisión:

`¿Trazabilidad obligatoria conservada?`

Guardas:

- `[sí]`;
- `[no]`.

El recorrido:

`[sí]`

continuará hacia:

`informar recuperación completada`

El recorrido:

`[no]`

deberá tratarse de forma diferenciada.

### 13.3. Fallo de trazabilidad antes de poder cerrar la recuperación

Cuando la trazabilidad obligatoria no haya podido conservarse adecuadamente, el diagrama deberá representar:

`tratar fallo de trazabilidad`

A continuación deberá determinar:

`¿Fallo persistente o impeditivo?`

Guardas:

- `[sí]`;
- `[no]`.

Cuando el fallo resulte persistente o impeditivo:

`[sí]`

deberá continuarse mediante el tratamiento específico de incidencia persistente.

Cuando el fallo no resulte persistente ni impeditivo:

`[no]`

deberá determinarse:

`¿Estado efectivo de credenciales conocido?`

Guardas:

- `[sí]`;
- `[no]`.

Esta secuencia permite mantener diferenciados:

- el carácter persistente o impeditivo del fallo de trazabilidad;
- la situación funcional efectiva de las credenciales o evidencias;
- y la situación del registro de trazabilidad.

El fallo de trazabilidad no deberá modificar automáticamente el estado funcional efectivo alcanzado.

### 13.4. Estado efectivo conocido

Cuando:

`¿Fallo persistente o impeditivo?`

produzca:

`[no]`

y posteriormente:

`¿Estado efectivo de credenciales conocido?`

produzca:

`[sí]`

el Sistema deberá conservar dicha realidad funcional.

Si las credenciales quedaron efectivamente modificadas:

- no deberá representarse que vuelven automáticamente al estado anterior;
- no deberá comunicarse que la modificación nunca ocurrió;
- y el fallo de trazabilidad deberá tratarse como una incidencia diferenciada.

El recorrido continuará mediante:

`originar incidencia de trazabilidad`

→ `informar Resultado coherente con el estado efectivo`

→ final correspondiente.

El mensaje exacto dependerá de las reglas vigentes y no deberá contradecir el estado real.

### 13.5. Estado efectivo no conocido

Cuando:

`¿Fallo persistente o impeditivo?`

produzca:

`[no]`

y posteriormente:

`¿Estado efectivo de credenciales conocido?`

produzca:

`[no]`

el recorrido deberá dirigirse al `Merge Node` común de situaciones no determinables.

Este `Merge Node` hace converger:

- la rama `[no]` de `¿Estado efectivo determinable?`;
- y la rama `[no]` de `¿Estado efectivo de credenciales conocido?`.

A continuación:

`Merge Node`

→ `tratar situación no determinable`

→ `originar incidencia`

→ `informar que la recuperación no puede confirmarse`

→ final correspondiente.

No deberá duplicarse un segundo tratamiento para el mismo significado funcional.

El recorrido mantiene diferenciado el origen de la incertidumbre, pero reutiliza el tratamiento común cuando el estado funcional efectivo no puede determinarse de forma suficientemente fiable.

### 13.6. Fallo de trazabilidad en cancelación o recuperación no completada

Cuando una cancelación, rechazo o recuperación no completada deba generar trazabilidad y el registro correspondiente falle, deberá mantenerse como criterio funcional que el fallo de trazabilidad no redefine el Resultado alcanzado.

El Sistema deberá:

- conservar el Resultado funcional real;
- diferenciarlo del fallo de trazabilidad;
- y aplicar el tratamiento transversal de incidencia que corresponda conforme a las fuentes responsables.

El fallo de `Auditoria` no deberá convertir:

- una cancelación en recuperación satisfactoria;
- una recuperación no completada en recuperación satisfactoria;
- ni un Resultado conocido en uno diferente.

`DA-002` no incorpora recorridos adicionales específicos para cada posible fallo de trazabilidad asociado a cancelación, rechazo o recuperación no completada.

Cuando estos supuestos requieran un tratamiento transversal adicional, este deberá mantenerse fuera del Activity Diagram salvo que una fuente funcional responsable exija posteriormente representar una diferencia de comportamiento relevante.

### 13.7. Incidencias persistentes

Cuando:

`¿Fallo persistente o impeditivo?`

produzca:

`[sí]`

deberá representarse:

`detectar incidencia persistente`

→ `impedir continuación insegura`

→ `informar error al Usuario`

→ `originar comunicación de incidencia`

→ final correspondiente.

Este recorrido representa una situación en la que el fallo de trazabilidad persiste, se repite o impide utilizar de forma suficientemente fiable el procedimiento de recuperación.

El flujo no deberá permitir sucesivos intentos que:

- reduzcan las garantías de seguridad;
- creen estados parciales;
- produzcan Resultados no fiables;
- o deterioren la consistencia.

### 13.8. Destinatarios de incidencia

`DA-002` no deberá incorporar particiones específicas para:

- `Gestor`;
- `Administrador del Sistema`;
- ni otros destinatarios

únicamente porque puedan recibir una comunicación de incidencia.

Cuando el fallo de trazabilidad resulte persistente o impeditivo, la representación utiliza la acción conceptual:

`originar comunicación de incidencia`

sin incorporar particiones adicionales para sus posibles destinatarios.

La determinación concreta de destinatarios corresponde a las reglas transversales y a las fuentes responsables, no a `DA-002`.

### 13.9. Comunicación al `Usuario`

Las acciones de comunicación podrán expresarse mediante formulaciones como:

- `informar recuperación completada`;
- `informar recuperación pendiente`;
- `informar recuperación cancelada`;
- `informar que la recuperación no puede completarse`;
- `informar que la recuperación no puede confirmarse`;
- `informar error al Usuario`.

No deberán utilizarse mensajes que revelen innecesariamente:

- existencia de una identidad concreta;
- Estado interno del `Usuario`;
- credenciales anteriores;
- coincidencias específicas de evidencias;
- ni mecanismos internos de validación.

### 13.10. Incidencia no equivale a resultado funcional

El diagrama deberá conservar expresamente la separación:

**Resultado funcional de recuperación ≠ Resultado de trazabilidad ≠ existencia de incidencia**

Una recuperación puede:

- quedar funcionalmente completada;
- y producir después una incidencia de trazabilidad;

o:

- quedar funcionalmente no completada;
- y producir igualmente una incidencia.

La existencia de una incidencia no deberá utilizarse para redefinir por sí sola el Resultado funcional.

### 13.11. Sin concurrencia obligatoria

Aunque determinadas actuaciones de trazabilidad o comunicación pudieran realizarse en la implementación de forma independiente o asíncrona, `DA-002` no deberá representar concurrencia mediante:

- `Fork Node`;
- `Join Node`;

salvo que una fuente funcional posterior establezca que dicha concurrencia forma parte del comportamiento relevante.

En el nivel actual se representará un orden conceptual suficiente para comprender las dependencias del Resultado.

### 13.12. Convergencia de incidencias

Los recorridos de:

- estado no determinable;
- fallo persistente;
- fallo relevante de trazabilidad;
- e imposibilidad de continuar de forma segura

podrán converger mediante un:

`Merge Node`

hacia:

`originar incidencia`

cuando el tratamiento posterior sea funcionalmente equivalente.

No deberán fusionarse antes de que haya quedado determinado el Resultado funcional que corresponde a cada recorrido.

### 13.13. Finales conceptuales consolidados

Tras incorporar los recorridos de trazabilidad e incidencias, `DA-002` permite distinguir conceptualmente:

* `recuperación completada`;
* `recuperación no completada`;
* `recuperación cancelada`;
* `recuperación pendiente`;
* `estado efectivo no determinable derivado a incidencia`;
* `estado funcional conocido con incidencia de trazabilidad`;
* `recuperación detenida por incidencia persistente`.

La representación UML podrá utilizar varios `Activity Final` cuando ello permita reconocer con mayor claridad el Resultado funcional inmediatamente anterior.

No será necesario hacer converger recorridos diferentes únicamente para reducir el número de finales.

Los finales deberán mantenerse separados cuando su convergencia produzca:

* pérdida de significado;
* conexiones innecesariamente largas;
* cruces adicionales;
* o menor legibilidad.

La existencia de varios `Activity Final` no implica por sí misma Resultados contradictorios.

La decisión gráfica deberá priorizar:

* claridad;
* ausencia de ambigüedad;
* legibilidad;
* y mínima complejidad innecesaria.

---

## 14. Decisiones de modelado

### 14.1. Nivel funcional o conceptual

`DA-002 — Recuperar credenciales` se mantendrá en nivel:

**Funcional o conceptual**

El diagrama deberá representar:

- comportamiento;
- decisiones;
- recorridos;
- Resultados;
- responsabilidades;
- excepciones;
- interrupciones;
- y tratamiento funcional de incidencias

sin introducir una solución técnica concreta.

### 14.2. Particiones confirmadas

Se consideran confirmadas las particiones:

* `Usuario`;
* `Sistema`.

No se crearán particiones independientes para:

* autenticación;
* recuperación;
* identidad de acceso;
* credenciales;
* contexto autenticado;
* `Auditoria`;
* persistencia;
* comunicación;
* sincronización;
* ni otros componentes internos.

Esta decisión mantiene el diagrama centrado en el flujo funcional y deja la colaboración entre responsabilidades para:

`DS-003 — Recuperar credenciales`

### 14.3. Identidad de acceso, credenciales y contexto autenticado

Los conceptos:

- identidad de acceso;
- credenciales;
- contexto autenticado

podrán aparecer en nombres de acciones, decisiones, notas o descripciones cuando resulte necesario.

No deberán representarse como:

- actores;
- particiones;
- clases;
- objetos;
- nodos estructurales;
- ni entidades UML independientes

únicamente por formar parte del vocabulario funcional.

Esta decisión mantiene la correspondencia con `DOM-001` y `DOM-003`.

### 14.4. Nodos iniciales y finales

El diagrama utiliza un único:

`Initial Node`

para representar el comienzo del comportamiento.

No se consideran necesarios varios nodos iniciales.

Los diferentes Resultados funcionales se representan mediante:

* acciones finales específicas;
* `Activity Final` próximos a los recorridos correspondientes;
* y convergencias únicamente cuando los recorridos comparten realmente el mismo tratamiento posterior.

La representación consolidada utiliza varios `Activity Final` cuando ello permite reconocer con mayor claridad el Resultado funcional inmediatamente anterior.

No será necesario hacer converger Resultados distintos únicamente para reducir el número de nodos finales.

La disposición definitiva prioriza:

* legibilidad;
* proximidad entre Resultado y final;
* reducción de conexiones largas;
* y ausencia de convergencias conceptualmente falsas.

### 14.5. Decisiones principales consolidadas

Se consideran justificadas y consolidadas las siguientes decisiones:

1. `¿Existe un mecanismo aplicable?`
2. `¿Condiciones disponibles?`
3. `¿Legitimidad suficientemente acreditada?`
4. `¿Puede realizarse una nueva acreditación?`
5. `¿Propuesta válida?`
6. `¿Continuar con la recuperación?`
7. `¿Modificación completada de forma fiable?`
8. `¿Estado efectivo determinable?`
9. `¿Modificación efectivamente completada?`
10. `¿Puede quedar pendiente de forma segura?`
11. `¿Trazabilidad obligatoria conservada?`
12. `¿Fallo persistente o impeditivo?`
13. `¿Estado efectivo de credenciales conocido?`

La decisión:

`¿Fallo persistente o impeditivo?`

permite distinguir específicamente si un fallo de trazabilidad persiste, se repite o impide utilizar de forma suficientemente fiable el procedimiento de recuperación.

La posible decisión genérica:

`¿Incidencia requiere intervención?`

ha sido descartada después de construir y revisar el Activity Diagram.

No deberá incorporarse porque las diferencias funcionales necesarias quedan expresadas mediante decisiones concretas, especialmente:

* `¿Fallo persistente o impeditivo?`;
* `¿Estado efectivo de credenciales conocido?`;
* `¿Estado efectivo determinable?`.

Añadir una decisión genérica adicional duplicaría parcialmente decisiones ya representadas sin aportar un Resultado funcional nuevo.

Las decisiones consolidadas no deberán simplificarse si ello elimina una diferencia funcional relevante.

### 14.6. Guardas

Las guardas utilizan formulaciones funcionales breves cuyo significado queda determinado por el `Decision Node` correspondiente.

En la representación consolidada se utilizan principalmente:

- `[sí]`;
- `[no]`;
- `[continuar]`;
- `[cancelar]`;
- `[modificación completada]`;
- `[modificación no completada]`.

Cuando una decisión utiliza:

`[sí]` / `[no]`

el significado funcional de ambas ramas queda determinado inequívocamente por el nombre del `Decision Node`.

Por ejemplo, expresiones conceptuales como:

- mecanismo aplicable o no aplicable;
- condiciones disponibles o no disponibles;
- posibilidad o imposibilidad de quedar pendiente;
- estado determinable o no determinable;

pueden representarse gráficamente mediante:

`[sí]` / `[no]`

cuando el nombre de la decisión hace inequívoca la condición evaluada.

No deberán utilizarse guardas técnicas como:

- `[HTTP 200]`;
- `[token válido]`;
- `[UPDATE correcto]`;
- `[commit realizado]`;
- ni equivalentes.

### 14.7. Merge Nodes

Se utilizarán:

`Merge Node`

cuando recorridos alternativos deban converger sin existir concurrencia.

Se utilizan especialmente para:

* retorno de nuevos intentos de acreditación;
* convergencia de propuesta inicial y propuesta corregida;
* convergencia de recorridos hacia recuperación no completada;
* convergencia de recorridos hacia trazabilidad;
* convergencia de situaciones cuyo estado efectivo no puede determinarse de forma suficientemente fiable.

Los `Merge Node` representan convergencia de alternativas.

No deberán interpretarse como sincronización y no deberá utilizarse un `Join Node` para estas convergencias.

### 14.8. Ausencia de concurrencia funcional

No se identifica ninguna necesidad funcional que justifique:

- `Fork Node`;
- `Join Node`;
- ni ejecución concurrente explícita.

Aunque en una futura implementación determinadas tareas puedan ejecutarse en paralelo, dicha decisión no pertenece al nivel actual.

### 14.9. Cancelación

La cancelación se representará mediante un único punto conceptual antes de la modificación efectiva:

`¿Continuar con la recuperación?`

Esta simplificación representa el último punto claramente seguro antes de la actuación que puede modificar efectivamente las credenciales o evidencias.

No deberá entenderse como prohibición funcional de otros puntos de cancelación cuando un mecanismo concreto futuro los permita.

### 14.10. Interrupciones

Las interrupciones relevantes deberán contemplarse cuando puedan producir incertidumbre sobre el Resultado efectivo de la recuperación.

No será necesario representarlas mediante acciones ejecutables independientes cuando produzcan la misma incertidumbre funcional ya tratada por:

`¿Modificación completada de forma fiable?`

→ `[no]`

→ `preservar consistencia de la actuación`

→ `determinar estado efectivo de la modificación`

En estos casos, la interrupción quedará documentada mediante una `Note` asociada conceptualmente al recorrido correspondiente.

No deberán crearse específicamente:

- `interrupción durante recuperación`;
- `interrupción de la recuperación`;
- `reanudar tratamiento cuando resulte posible`;

como acciones del Activity Diagram.

La representación deberá mantener el criterio de que una interrupción:

- no implica por sí misma recuperación completada;
- no implica por sí misma recuperación no completada;
- no autoriza a repetir automáticamente la modificación;
- y exige determinar posteriormente el estado efectivo cuando el Resultado no pueda conocerse de forma suficientemente fiable.

No deberán modelarse mediante:

- excepciones técnicas;
- eventos de sistema operativo;
- caída de red concreta;
- fallo de proceso;
- cierre de aplicación;
- ni otros detalles de implementación.

### 14.11. Recuperación pendiente

El Resultado:

`recuperación pendiente`

se mantiene diferenciado de:

- recuperación completada;
- recuperación no completada;
- cancelación;
- e incidencia.

La representación consolidada utiliza:

`informar recuperación pendiente`

seguido de un `Activity Final` correspondiente a dicho Resultado.

Este final diferenciado permite conservar explícitamente el significado funcional de una recuperación que no ha finalizado satisfactoriamente ni ha sido rechazada o cancelada, sino que puede continuar posteriormente cuando vuelvan a estar disponibles las condiciones necesarias.

La existencia de este `Activity Final` no implica que la recuperación pendiente constituya un éxito ni un fracaso.

### 14.12. Restablecimiento administrativo

El comportamiento de:

`restablecimiento administrativo de credenciales`

no deberá desarrollarse dentro de `DA-002`.

Cuando sea necesario representar que existe una alternativa externa al caso de uso, podrá incorporarse una nota conceptual como:

`El restablecimiento administrativo, cuando proceda, pertenece a un caso de uso independiente cuyo actor principal será Administrador del Sistema.`

No deberá aparecer un flujo hacia actividades internas de dicho comportamiento.

### 14.13. Autenticación posterior

`CU-001 — Iniciar sesión`

no deberá incorporarse como continuación interna del Activity Diagram.

Después de:

`recuperación completada`

el diagrama terminará.

Podrá añadirse una nota:

`Una autenticación posterior se realizará mediante CU-001 — Iniciar sesión.`

No deberá utilizarse un flujo de control que continúe hacia otro caso de uso.

### 14.14. Trazabilidad

La acción:

`conservar trazabilidad de la recuperación`

representará la responsabilidad funcional correspondiente.

No deberá modelarse:

- `Auditoria` como clase;
- escritura de log;
- escritura en tabla;
- llamada a servicio;
- repositorio;
- fichero;
- ni otro mecanismo técnico.

### 14.15. Incidencias

Las incidencias se representan cuando modifican el recorrido funcional.

La representación consolidada utiliza, según el recorrido correspondiente, acciones como:

- `originar incidencia`;
- `tratar fallo de trazabilidad`;
- `tratar situación no determinable`;
- `detectar incidencia persistente`;
- `impedir continuación insegura`;
- `originar incidencia de trazabilidad`;
- `originar comunicación de incidencia`.

Estas acciones no implican desarrollar dentro de `DA-002` el tratamiento interno completo de la incidencia.

El tratamiento posterior de la incidencia queda fuera del alcance del Activity Diagram.

---

## 15. Correspondencia con la materialización UML

### 15.1. Nombre del diagrama

La representación UML deberá crearse en Visual Paradigm 17 con el nombre:

`DA-002 — Recuperar credenciales`

### 15.2. Tipo de diagrama

Deberá utilizarse:

`Activity Diagram`

No deberán utilizarse diagramas equivalentes de proceso, BPMN u otros tipos para sustituir esta representación.

### 15.3. Particiones

La representación utiliza dos:

`Activity Partition`

con los nombres:

`Usuario`

y:

`Sistema`

La partición `Usuario` representa las actuaciones realizadas por el actor.

La partición `Sistema` representa las actuaciones funcionales internas del Sistema.

No se utilizan particiones adicionales para:

- componentes;
- servicios;
- persistencia;
- trazabilidad;
- comunicación;
- `Auditoria`;
- ni otras responsabilidades internas.

Esta organización representa responsabilidades funcionales y no componentes técnicos.

### 15.4. Disposición general

La disposición deberá permitir seguir el flujo preferentemente:

**de arriba hacia abajo**

manteniendo las particiones visualmente diferenciadas.

Los cruces de flujos deberán minimizarse.

Cuando un recorrido alternativo retorne a una actividad anterior, deberá utilizarse una disposición que permita identificar claramente:

- punto de origen;
- guarda;
- convergencia;
- y punto de retorno.

### 15.5. Acciones

Las acciones deberán utilizar:

`Action`

con nombres funcionales breves.

Como criterio general, se utilizará verbo en infinitivo seguido del objeto o Resultado principal.

Ejemplos:

- `solicitar recuperación de credenciales`;
- `recibir solicitud de recuperación`;
- `evaluar legitimidad`;
- `validar nuevas credenciales o evidencias`;
- `aplicar modificación de credenciales o evidencias`;
- `conservar trazabilidad de la recuperación`;
- `informar recuperación completada`.

### 15.6. Decision y Merge Nodes

Las alternativas se representarán mediante:

`Decision Node`

y las convergencias de alternativas mediante:

`Merge Node`.

Deberá comprobarse especialmente que:

- un rombo que divide alternativas no se utilice como sincronización;
- un Merge no espere simultáneamente varios recorridos;
- y un Join no se utilice en ausencia de concurrencia.

### 15.7. Guardas

Las guardas deberán incorporarse sobre los:

`Control Flow`

salientes del nodo de decisión.

Deberán utilizarse entre corchetes conforme a UML, por ejemplo:

`[sí]`

`[no]`

`[continuar]`

`[cancelar]`

No deberán incorporarse guardas como texto libre desligado del flujo correspondiente.

### 15.8. Notas

Podrán utilizarse:

`Note`

cuando sea necesario aclarar una decisión que no deba convertirse en actividad.

Se utilizan notas relativas a:

- independencia del mecanismo concreto de recuperación;
- ausencia de obligación de funcionamiento offline para todos los mecanismos;
- separación entre recuperación y autenticación;
- separación entre estado efectivo y trazabilidad;
- exclusión del restablecimiento administrativo;
- y tratamiento de las interrupciones que produzcan incertidumbre sobre el Resultado de la modificación.

Las notas no deberán sustituir decisiones o actividades que formen parte realmente del flujo.

### 15.9. Activity Final

La representación utiliza:

`Activity Final`

para finalizar los distintos Resultados funcionales consolidados.

No se utiliza:

`Flow Final`

porque no existe ningún recorrido que deba finalizar localmente manteniendo activa la ejecución de `DA-002`.

La utilización de varios `Activity Final` permite mantener próximos los finales a sus respectivos Resultados funcionales y evita convergencias artificiales destinadas únicamente a reducir el número de nodos finales.

### 15.10. Descripciones de elementos

Cuando resulte útil, las acciones y decisiones principales podrán incluir una descripción breve en la propiedad:

`Documentation`

de Visual Paradigm 17.

La descripción deberá explicar el significado funcional del elemento y no reproducir innecesariamente toda la documentación Markdown.

### 15.11. Descripción del diagrama

El propio Activity Diagram deberá disponer en Visual Paradigm 17 de una descripción equivalente a:

`Representa el flujo funcional conceptual de CU-003 — Recuperar credenciales, incluyendo determinación del mecanismo aplicable, acreditación de legitimidad, validación y modificación de credenciales o evidencias, cancelación, condiciones no disponibles, interrupciones, determinación posterior del estado efectivo, trazabilidad e incidencias, sin establecer automáticamente un contexto autenticado ni definir mecanismos técnicos concretos.`

Esta descripción permitirá identificar el propósito del diagrama directamente desde el modelo.

### 15.12. Elementos que no deberán crearse

En `DA-002` no se representan como elementos UML independientes:

- `IdentidadAcceso`;
- `Credencial`;
- `ContextoAutenticado`;
- `Auditoria`;
- `RecuperacionCredenciales`;
- `MecanismoRecuperacion`;
- `ServicioAutenticacion`;
- `ServicioCredenciales`;
- ni otros elementos equivalentes

salvo que una fuente de diseño posterior justifique expresamente su existencia.

### 15.13. Contraste mediante XMI

Una vez construida la primera representación en Visual Paradigm 17 podrá exportarse el modelo mediante XMI para contrastar:

- existencia de las particiones;
- acciones;
- decisiones;
- Merge Nodes;
- guardas;
- nodos iniciales y finales;
- notas;
- descripciones;
- y flujos de control.

El XMI se utilizará como mecanismo auxiliar.

No sustituirá la inspección visual del diagrama.

---

## 16. Correspondencia con el modelo

### 16.1. `Usuario`

La partición:

`Usuario`

corresponde al actor funcional ya existente.

No deberá crearse un nuevo actor específico como:

- `Usuario no autenticado`;
- `Solicitante`;
- `Usuario con credenciales olvidadas`;
- ni equivalente.

La ausencia de autenticación al inicio no modifica la identidad funcional del actor utilizado.

### 16.2. `Sistema`

`Sistema` constituye una responsabilidad funcional del diagrama.

No corresponde a una clase concreta del modelo conceptual.

No deberá buscarse una clase denominada:

`Sistema`

para justificar la partición.

### 16.3. Identidad de acceso

La expresión:

`identidad de acceso`

se utilizará conforme a `DOM-001` y `DOM-003`.

No se corresponde actualmente con una clase UML específica.

### 16.4. Credenciales

Las credenciales o evidencias utilizadas por la recuperación constituyen actualmente un concepto funcional.

No existe obligación de representar una clase:

`Credencial`

dentro del modelo conceptual.

La posible aparición futura de una entidad de credenciales dependerá de necesidades suficientemente consolidadas de:

- identidad propia;
- multiplicidad;
- ciclo de vida;
- Estado;
- histórico;
- relaciones;
- o comportamiento.

### 16.5. Contexto autenticado

`DA-002` no deberá representar un contexto autenticado como Resultado de una recuperación satisfactoria.

La creación o establecimiento de dicho contexto pertenece a:

`CU-001 — Iniciar sesión`

cuando la autenticación resulte satisfactoria.

### 16.6. `Auditoria`

La trazabilidad podrá relacionarse conceptualmente con:

`Auditoria`

pero el Activity Diagram no deberá representar `Auditoria` como actor o partición.

El dominio establece que la trazabilidad complementa el estado funcional y no debe sustituirlo.

### 16.7. `Rol` y `Permiso`

`Rol`, `UsuarioRol`, `Permiso` y `PermisoRol` no deberán aparecer en el flujo principal de `DA-002`.

La recuperación de credenciales no modifica automáticamente:

- asignaciones;
- autorización;
- ni permisos funcionales.

### 16.8. `Persona`

`Persona` no deberá aparecer como participante obligatorio.

La recuperación de credenciales no exige universalmente que el `Usuario` tenga una `Persona` asociada.

### 16.9. `Administrador del Sistema`

`Administrador del Sistema` existe como actor funcional válido del Sistema, pero no participa en el flujo ordinario de `DA-002`.

Su futura responsabilidad de restablecimiento administrativo pertenece a otro caso de uso.

### 16.10. `Gestor`

`Gestor` tampoco participa en el flujo ordinario.

Cuando una incidencia deba comunicarse posteriormente a dicho actor conforme a reglas transversales, esa consecuencia no implica que deba incorporarse como partición del Activity Diagram.

### 16.11. Correspondencia conceptual resumida

La correspondencia principal será:

`Usuario`

→ actor funcional

`Sistema`

→ responsabilidad funcional del comportamiento

`identidad de acceso`

→ concepto funcional

`credenciales`

→ concepto funcional

`contexto autenticado`

→ concepto funcional externo al Resultado de `DA-002`

`Auditoria`

→ responsabilidad transversal de trazabilidad

`Administrador del Sistema`

→ actor relacionado con un comportamiento administrativo independiente

`Gestor`

→ actor no participante en el flujo ordinario

Esta correspondencia deberá mantenerse en la representación consolidada y en cualquier revisión posterior del modelo.

---

## 17. Criterios de validación

`DA-002 — Recuperar credenciales` podrá considerarse correctamente representado cuando se cumplan los siguientes criterios:

1. el diagrama dispone de un único `Initial Node`;

2. el inicio del flujo no presupone un contexto autenticado;

3. el actor principal se representa mediante la partición `Usuario`;

4. las responsabilidades funcionales internas se representan mediante la partición `Sistema`;

5. no se crean particiones adicionales que no aporten una responsabilidad funcional necesaria;

6. `Administrador del Sistema` no se representa como participante del flujo ordinario;

7. `Gestor` no se representa como participante del flujo ordinario;

8. identidad de acceso, credenciales y contexto autenticado no se representan como clases, actores o particiones únicamente por intervenir como conceptos funcionales;

9. el flujo permite iniciar una solicitud de recuperación;

10. la solicitud no se representa como prueba suficiente de legitimidad;

11. el flujo contempla la determinación funcional de la identidad de acceso afectada;

12. la determinación de la identidad de acceso no se representa como autenticación satisfactoria;

13. el Sistema determina conceptualmente el mecanismo de recuperación aplicable;

14. el diagrama no presupone universalmente contraseña, correo electrónico, teléfono, SMS, código, enlace, token, certificado, dispositivo ni otro mecanismo técnico concreto;

15. existe un recorrido diferenciado cuando no existe un mecanismo aplicable;

16. se comprueba conceptualmente la disponibilidad de las condiciones necesarias;

17. una condición no disponible no provoca una reducción de las garantías de seguridad;

18. cuando resulte permitido, puede representarse una recuperación pendiente de forma segura;

19. recuperación pendiente se mantiene diferenciada de recuperación satisfactoria;

20. el Sistema solicita funcionalmente evidencia de legitimidad;

21. el `Usuario` puede aportar dicha evidencia;

22. el Sistema evalúa si la legitimidad se encuentra suficientemente acreditada;

23. una legitimidad insuficiente no permite modificar credenciales o evidencias;

24. cuando resulte aplicable, una acreditación insuficiente puede conducir a un nuevo intento;

25. el retorno a un nuevo intento utiliza una convergencia adecuada y no un mecanismo de concurrencia;

26. cuando no pueda realizarse una nueva acreditación, el flujo puede finalizar sin recuperación;

27. los recorridos de legitimidad insuficiente no revelan innecesariamente qué información interna existe o no coincide;

28. una legitimidad suficientemente acreditada permite continuar, pero no establece un contexto autenticado;

29. cuando corresponda, el `Usuario` puede aportar nuevas credenciales o evidencias;

30. el Sistema valida funcionalmente la propuesta antes de aceptar la modificación;

31. una propuesta no válida puede conducir a su corrección sin reiniciar necesariamente toda la recuperación;

32. la validación no incorpora reglas técnicas no consolidadas sobre contraseñas, cifrado, tokens u otros mecanismos;

33. existe una posibilidad conceptual de cancelación antes de la modificación efectiva;

34. la cancelación permanece diferenciada de fallo, rechazo, legitimidad insuficiente e interrupción;

35. una cancelación anterior a la modificación efectiva no se representa como recuperación satisfactoria;

36. después de iniciarse la modificación efectiva, los problemas se tratan mediante recorridos de consistencia, interrupción o incidencia y no como cancelación ordinaria;

37. la modificación efectiva se representa mediante una actividad funcional y no mediante operaciones concretas de persistencia;

38. después de la modificación puede determinarse si esta quedó completada de forma fiable;

39. un fallo durante la modificación no permite aceptar un estado parcial o incoherente como Resultado satisfactorio;

40. cuando resulte necesario, el flujo permite determinar posteriormente el estado efectivo;

41. una interrupción no se interpreta automáticamente como éxito ni como fracaso;

42. cuando pueda determinarse que la modificación quedó efectivamente completada, el flujo reconoce dicho estado;

43. cuando pueda determinarse que la modificación no quedó completada, el flujo mantiene o recupera conceptualmente un estado coherente;

44. cuando el estado efectivo no pueda determinarse de forma suficientemente fiable, no se declara recuperación satisfactoria;

45. una situación no determinable puede originar el tratamiento de incidencia correspondiente;

46. el flujo conserva la separación entre estado efectivo de las credenciales y Resultado de trazabilidad;

47. `Auditoria` no se utiliza como única fuente para determinar el estado funcional;

48. una modificación efectivamente completada no se representa automáticamente como inexistente por un fallo posterior de trazabilidad;

49. un fallo de trazabilidad puede originar una incidencia diferenciada;

50. los fallos persistentes pueden impedir la continuación cuando no sea posible garantizar un comportamiento seguro;

51. el `Usuario` recibe información funcional coherente con el Resultado que pueda determinarse;

52. los mensajes representados no revelan innecesariamente información sensible;

53. una recuperación satisfactoria no establece automáticamente un contexto autenticado;

54. `CU-001 — Iniciar sesión` no se incorpora como continuación interna del flujo;

55. la recuperación no modifica automáticamente `UsuarioRol`;

56. la recuperación no modifica automáticamente `Rol`;

57. la recuperación no modifica automáticamente `PermisoRol`;

58. la recuperación no modifica automáticamente `Permiso`;

59. la recuperación no modifica automáticamente el Estado funcional de `Usuario`;

60. el restablecimiento administrativo de credenciales queda fuera del diagrama;

61. no se desarrollan internamente comportamientos correspondientes al futuro caso de uso `Cambiar credenciales`;

62. las alternativas se representan mediante `Decision Node` y guardas adecuadas;

63. las convergencias de alternativas se representan mediante `Merge Node` cuando corresponda;

64. no se utilizan `Fork Node` o `Join Node` sin concurrencia funcional real;

65. las guardas están asociadas a los `Control Flow` correspondientes;

66. las actividades utilizan nombres funcionales comprensibles;

67. el diagrama mantiene una granularidad homogénea;

68. no se introducen controladores, servicios, endpoints, tablas, repositorios, APIs ni otras estructuras técnicas no consolidadas;

69. el funcionamiento offline no se representa como obligación de completar desconectado cualquier mecanismo de recuperación;

70. no se representan `commit`, `rollback`, journaling, idempotencia ni otros mecanismos técnicos de recuperación;

71. los diferentes Resultados funcionales permanecen visualmente distinguibles;

72. el diagrama puede comprenderse sin depender exclusivamente de las notas;

73. las notas complementan el flujo pero no sustituyen actividades o decisiones necesarias;

74. la representación permanece compatible con `CU-003`;

75. la representación permanece compatible con `RF-SEG-005`;

76. la representación permanece compatible con `RN-SEG-011`;

77. la representación permanece compatible con el modelo de dominio;

78. la representación permanece compatible con los principios arquitectónicos vigentes;

79. la representación cumple los criterios establecidos por `DA-000`;

80. y el nivel de detalle resulta suficiente para comprender el comportamiento sin anticipar decisiones correspondientes a `DS-003` o a implementación.

---

## 18. Estado y alcance documental

Estado: **Consolidado**. La ficha conserva la definición funcional y UML consolidada de su fuente. La selección entregada al tutor es provisional como conjunto.

Los criterios de validación expresan las condiciones del diseño; esta edición documental no acredita pruebas de aplicación ejecutadas. La presencia del diagrama se ha comprobado en `cursos(1).xmi`; no se ha repetido una revisión visual ni una validación exhaustiva de todos sus elementos.

La representación es conceptual. Los mecanismos técnicos de autenticación, persistencia, protección de credenciales, recuperación y comunicación se concretan en sus documentos responsables.

### 18.1. Decisiones técnicas de los documentos responsables

Permanecen abiertas para niveles documentales responsables:

- mecanismos concretos de recuperación;
- mecanismos concretos de acreditación de legitimidad;
- número de intentos permitidos;
- condiciones concretas para admitir nuevos intentos;
- mecanismos concretos que podrán completarse offline;
- condiciones concretas que permitan dejar una recuperación pendiente;
- representación técnica de las credenciales;
- persistencia;
- cifrado;
- protección de secretos;
- sincronización;
- mecanismos de recuperación tras interrupciones;
- tratamiento técnico de atomicidad;
- mecanismos concretos de trazabilidad;
- mecanismos concretos de comunicación de incidencias;
- y demás decisiones técnicas no consolidadas.

Estas cuestiones no deberán resolverse dentro de `DA-002`.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
