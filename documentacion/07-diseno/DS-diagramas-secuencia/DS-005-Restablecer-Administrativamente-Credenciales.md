# DS-005 — Restablecer administrativamente credenciales

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-005 — Restablecer administrativamente credenciales.jpg>).

**Descripción:** Especifica conceptualmente la interacción entre el `Administrador del Sistema`, el `Usuario` afectado y las responsabilidades del Sistema necesarias para restablecer administrativamente credenciales de forma controlada.

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación del diagrama](#2-identificación-del-diagrama)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes y trazabilidad](#4-fuentes-y-trazabilidad)
5. [5. Nivel de representación](#5-nivel-de-representación)
6. [6. Participantes](#6-participantes)
7. [7. Interacción principal](#7-interacción-principal)
8. [8. Alternativas y excepciones](#8-alternativas-y-excepciones)
9. [9. Decisiones de modelado](#9-decisiones-de-modelado)
10. [10. Correspondencia con el modelo](#10-correspondencia-con-el-modelo)
11. [11. Criterios de validación](#11-criterios-de-validación)
12. [12. Estructura de la interacción](#12-estructura-de-la-interacción)
13. [13. Estado y alcance documental](#13-estado-y-alcance-documental)

**Versión:** 1.1 · **Estado:** Consolidado · **Edición de entrega:** 2026-11-19

**Entrega provisional para revisión del tutor — no definitiva.**

## 1. Propósito

Definir la representación mediante diagrama de secuencia de las interacciones conceptuales necesarias para materializar:

`CU-005 — Restablecer administrativamente credenciales`.

El diagrama deberá permitir comprender principalmente:

* cómo se inicia el restablecimiento administrativo de las credenciales de otro `Usuario`;
* cómo se identifica conceptualmente al `Usuario` afectado;
* cómo se comprueba el contexto administrativo aplicable;
* cómo se determina la autorización efectiva del `Administrador del Sistema`;
* cómo se comprueba la existencia de una causa funcional que justifique la actuación;
* cómo se determinan las condiciones aplicables al restablecimiento;
* cómo se solicita conceptualmente la aplicación del restablecimiento;
* cómo se evita identificar automáticamente el intento de aplicación con un restablecimiento realizado;
* cómo se determina posteriormente el estado efectivo;
* cómo se diferencia entre:
    * restablecimiento realizado;
    * restablecimiento no realizado;
    * y estado inicialmente indeterminado;
* cómo se trata un estado inicialmente indeterminado;
* cómo se intenta resolver posteriormente dicho estado;
* cómo se evita repetir automáticamente el restablecimiento cuando una actuación previa pueda haber modificado las credenciales;
* cómo se establece el carácter provisional cuando el restablecimiento se ha realizado;
* cómo se conserva la trazabilidad exigible;
* cómo se tratan las incidencias relevantes;
* cómo se determina si procede comunicar el restablecimiento al `Usuario`;
* cómo se determina conceptualmente un mecanismo de comunicación permitido y adecuado cuando resulte necesario;
* cómo puede utilizarse un mecanismo alternativo permitido;
* cómo participa el `Usuario` cuando recibe la información correspondiente;
* cómo se conserva el Resultado de comunicación;
* cómo se mantiene independiente el Resultado del restablecimiento respecto del Resultado de comunicación;
* y cómo se representan temporalmente las alternativas, interrupciones e incidencias suficientemente relevantes.

`DS-005` no sustituirá a:

* `CU-005`, como fuente funcional principal del comportamiento;
* `DA-004`, como representación principal del flujo global, sus decisiones, convergencias y Resultados;
* `RF-SEG-007`;
* `RN-SEG-013`;
* las demás reglas de negocio relacionadas;
* las definiciones y relaciones establecidas por el dominio;
* la arquitectura;
* ni el futuro diseño técnico.

Su finalidad será mostrar:

**qué participantes conceptuales colaboran para realizar el restablecimiento administrativo de credenciales y en qué orden temporal se producen sus interacciones**.

`DS-005` no deberá trasladar automáticamente:

* las particiones de `DA-004` a lifelines;
* cada actividad de `DA-004` a un mensaje;
* cada `Decision Node` a un Combined Fragment;
* cada `Merge Node` a un elemento explícito del Sequence Diagram;
* cada `Control Flow` a un mensaje;
* ni cada concepto funcional a un participante independiente.

---

## 2. Identificación del diagrama

| Campo                                  | Valor                                                   |
|----------------------------------------|---------------------------------------------------------|
| **Identificador**                      | `DS-005`                                                |
| **Nombre**                             | Restablecer administrativamente credenciales            |
| **Tipo UML**                           | Sequence Diagram                                        |
| **Caso de uso principal**              | `CU-005 — Restablecer administrativamente credenciales` |
| **Activity Diagram relacionado**       | `DA-004 — Restablecer administrativamente credenciales` |
| **Actor principal**                    | `Administrador del Sistema`                             |
| **Actor secundario**                   | `Usuario`                                               |
| **Nivel**                              | Conceptual o de análisis                                |
| **Representación UML**                 | Representación UML consolidada vigente                  |
| **XMI**                                | XMI consolidado vigente                                 |
| **Fuente funcional principal**         | `CU-005 — Restablecer administrativamente credenciales` |
| **Fuente gráfica funcional principal** | `DA-004 — Restablecer administrativamente credenciales` |

El diagrama conserva la trazabilidad:

`CU-005 — Restablecer administrativamente credenciales`

→ `DA-004 — Restablecer administrativamente credenciales`

→ `DS-005 — Restablecer administrativamente credenciales`.

La relación anterior expresa continuidad documental.

No implica que:

* cada paso del caso de uso deba convertirse en un mensaje;
* cada acción del Activity Diagram deba convertirse en una interacción;
* las particiones `Administrador del Sistema`, `Sistema` y `Usuario` deban reproducirse como lifelines;
* ni las responsabilidades conceptuales identificadas en `DS-005` deban convertirse posteriormente en clases, servicios o componentes con idéntico nombre.

---

## 3. Alcance

### 3.1. Comportamiento incluido

`DS-005` representará únicamente las interacciones temporalmente significativas necesarias para comprender:

`Restablecer administrativamente credenciales`.

El alcance comprenderá, cuando corresponda:

* inicio de la solicitud administrativa;
* identificación del `Usuario` afectado;
* comprobación del contexto administrativo;
* determinación de autorización efectiva;
* comprobación de causa funcional;
* determinación de condiciones aplicables;
* aplicación conceptual del restablecimiento;
* determinación del estado efectivo;
* tratamiento del restablecimiento realizado;
* tratamiento del restablecimiento no realizado;
* tratamiento del estado inicialmente indeterminado;
* resolución posterior del estado indeterminado;
* mantenimiento del estado indeterminado cuando todavía no pueda resolverse;
* prohibición de repetición automática cuando la actuación anterior pueda haber modificado las credenciales;
* establecimiento del carácter provisional cuando corresponda;
* trazabilidad;
* incidencias;
* determinación de la procedencia de la comunicación;
* determinación conceptual de mecanismos de comunicación permitidos;
* posible mecanismo alternativo;
* comunicación al `Usuario` cuando proceda;
* conservación del Resultado de comunicación;
* independencia entre Resultado del restablecimiento y Resultado de comunicación;
* y finalización de la interacción.

### 3.2. Comportamientos excluidos

`DS-005` no representará como parte de su comportamiento principal:

* inicio de sesión posterior;
* recuperación autónoma de credenciales;
* cambio posterior de las credenciales provisionales;
* gestión general de usuarios;
* gestión de roles o permisos;
* asignación o revocación general de autorizaciones;
* bloqueo o desbloqueo del `Usuario`;
* habilitación, deshabilitación o rehabilitación del `Usuario`;
* mecanismos criptográficos concretos;
* generación técnica de credenciales;
* almacenamiento físico de credenciales;
* persistencia concreta;
* transacciones técnicas;
* servicios;
* controladores;
* endpoints;
* componentes Laravel;
* componentes Android;
* componentes Java;
* proveedores concretos de comunicación;
* protocolos;
* ni canales técnicos cuya existencia no haya sido justificada por una fuente responsable.

El posterior cambio de las credenciales provisionales corresponde a:

`CU-004 — Cambiar credenciales`

y queda fuera de `DS-005`.

La existencia de una relación funcional posterior entre:

`CU-005`

→ `CU-004`

no incorpora el comportamiento de `CU-004` a este Sequence Diagram.

### 3.3. Frontera temporal

`DS-005` comenzará con la solicitud del:

`Administrador del Sistema`

para restablecer administrativamente las credenciales de otro:

`Usuario`.

Finalizará cuando el comportamiento haya alcanzado un Resultado funcional suficientemente determinado y se hayan representado, cuando correspondan:

* trazabilidad;
* incidencias;
* carácter provisional;
* comunicación;
* y Resultado de comunicación.

Los Resultados funcionales principales del restablecimiento serán:

* `Restablecimiento realizado`;
* `Restablecimiento no realizado`;
* o permanencia de un estado indeterminado cuando todavía no pueda resolverse.

Cuando el restablecimiento se haya realizado, el Resultado de comunicación deberá mantenerse diferenciado del Resultado del restablecimiento.

Por tanto:

`restablecimiento realizado ≠ comunicación satisfactoriamente entregada`.

Y:

`comunicación no realizada, pendiente, no confirmada, no completada o no procedente ≠ restablecimiento no realizado`.

---

## 4. Fuentes y trazabilidad

### 4.1. Fuente funcional principal

La fuente funcional principal será:

`CU-005 — Restablecer administrativamente credenciales`.

`DS-005` deberá representar temporalmente el comportamiento allí definido sin crear nuevas decisiones funcionales.

### 4.2. Representación funcional complementaria

La principal representación gráfica complementaria será:

`DA-004 — Restablecer administrativamente credenciales`.

`DA-004` resulta especialmente útil para comprender:

* decisiones;
* recorridos alternativos;
* estado indeterminado;
* convergencias;
* trazabilidad;
* incidencias;
* procedencia de la comunicación;
* mecanismos alternativos;
* y Resultados.

Su estructura no deberá transformarse mecánicamente en una estructura de Sequence Diagram.

### 4.3. Requisito funcional principal

El requisito principal será:

`RF-SEG-007 — Restablecer administrativamente credenciales`.

Deberá conservarse especialmente su significado respecto de:

* actuación administrativa sobre las credenciales de otro `Usuario`;
* autorización suficiente;
* causa funcional;
* credenciales o evidencias sustitutorias provisionales;
* determinación del Resultado efectivo;
* situaciones en las que el estado no pueda determinarse de forma fiable;
* trazabilidad;
* incidencias;
* y comunicación segura cuando corresponda.

### 4.4. Regla de negocio principal

La regla principal será:

`RN-SEG-013 — Restablecimiento administrativo de credenciales`.

Resultará especialmente relevante para mantener:

* separación entre solicitud e intervención efectiva;
* separación entre intento y restablecimiento realizado;
* diferenciación entre realizado, no realizado e indeterminado;
* tratamiento del estado inicialmente indeterminado;
* prohibición de repetición automática mientras una actuación anterior pueda haber modificado las credenciales;
* conservación del estado efectivo;
* carácter provisional;
* trazabilidad;
* tratamiento de incidencias;
* comunicación cuando corresponda;
* y separación entre Resultado del restablecimiento y Resultado de comunicación.

### 4.5. Fuentes relacionadas

Deberán utilizarse además, únicamente en aquello que corresponda a su responsabilidad:

* `DOM-001 — Glosario de dominio`;
* `DOM-002 — Reglas de negocio del dominio`;
* `DOM-003 — Modelo conceptual del dominio`;
* `DS-000 — Marco de diagramas de secuencia`;
* `CU-000 — Marco general de casos de uso`;
* `ARQ-000`;
* `NOM-001`;
* `NOM-002`.

Cuando la comunicación requiera comportamiento transversal ya definido, deberá mantenerse también la coherencia con:

`PRC-014 — Gestionar una comunicación`.

Cuando la autorización requiera comportamiento transversal ya definido, deberá mantenerse la coherencia con las fuentes vigentes responsables de la gestión y comprobación de seguridad, sin convertir por ello todo proceso transversal en un participante obligatorio de `DS-005`.

### 4.6. Casos de uso relacionados

Se relacionan especialmente:

* `CU-001 — Iniciar sesión`;
* `CU-003 — Recuperar credenciales`;
* `CU-004 — Cambiar credenciales`.

Estas relaciones no implican `include`, `extend` ni generalización.

`CU-001` podrá producirse posteriormente utilizando las credenciales resultantes.

`CU-003` representa recuperación autónoma y constituye un comportamiento distinto.

`CU-004` podrá producirse posteriormente para sustituir las credenciales provisionales.

Ninguno de estos casos deberá incorporarse automáticamente como subinteracción de `DS-005`.

### 4.7. Diagramas de secuencia precedentes

Podrán utilizarse como precedentes:

* `DS-001 — Iniciar sesión`;
* `DS-002 — Cerrar sesión`;
* `DS-003 — Recuperar credenciales`;
* `DS-004 — Cambiar credenciales`.

`DS-003` y `DS-004` resultan especialmente útiles como precedentes para estudiar:

* gestión conceptual de credenciales;
* estado efectivo;
* Resultado funcional;
* trazabilidad;
* incidencias;
* comunicación;
* Combined Fragments;
* guardas;
* retornos conceptuales;
* notas UML;
* documentación de elementos;
* revisión mediante XMI;
* y construcción progresiva en Visual Paradigm 17.

No deberán copiarse automáticamente sus:

* participantes;
* mensajes;
* guardas;
* Combined Fragments;
* jerarquías;
* Resultados;
* ni recorridos.

`DS-005` deberá utilizar exclusivamente la estructura dinámica justificada por sus propias fuentes.

### 4.8. Cadena principal de trazabilidad

La cadena principal será:

`RF-SEG-007 / RN-SEG-013`

→ `CU-005 — Restablecer administrativamente credenciales`

→ `DA-004 — Restablecer administrativamente credenciales`

→ `DS-005 — Restablecer administrativamente credenciales`.

---

## 5. Nivel de representación

### 5.1. Nivel seleccionado

`DS-005` se elaborará inicialmente a nivel:

**conceptual o de análisis**.

Este nivel es coherente con:

* el estado actual del proyecto;
* la madurez funcional de `CU-005`;
* la existencia de `DA-004`;
* la ausencia deliberada de diseño técnico definitivo;
* y la finalidad de comprender responsabilidades e interacciones antes de iniciar implementación.

### 5.2. Qué deberá representar

El diagrama podrá representar:

* actores;
* responsabilidades conceptuales del Sistema;
* solicitudes funcionales;
* comprobaciones;
* Resultados conceptuales;
* respuestas relevantes;
* alternativas;
* interrupciones;
* incidencias;
* repeticiones únicamente cuando estén funcionalmente justificadas;
* y comunicación externa cuando corresponda.

Los participantes deberán seleccionarse por:

**responsabilidad dinámica relevante**,

no por correspondencia automática con:

* clases;
* tablas;
* servicios;
* controladores;
* repositorios;
* endpoints;
* pantallas;
* actividades de `DA-004`;
* ni futuros componentes de implementación.

### 5.3. Qué no deberá representar todavía

No deberán incorporarse decisiones sobre:

* clases técnicas;
* interfaces;
* métodos;
* servicios concretos;
* controladores;
* repositorios;
* tablas;
* consultas;
* transacciones;
* endpoints;
* API;
* HTTP;
* Laravel;
* Android;
* Java;
* algoritmos criptográficos;
* proveedores de identidad;
* mecanismos concretos de generación de credenciales;
* correo electrónico;
* SMS;
* notificaciones push;
* ni otros canales técnicos concretos.

La existencia futura de alguno de estos elementos no justifica anticiparlo en `DS-005`.

### 5.4. Consecuencia para la selección de participantes

La selección de lifelines deberá responder a una pregunta funcional:

> ¿Existe una responsabilidad conceptual diferenciada cuya participación temporal sea necesaria para comprender correctamente la realización de `CU-005`?

Solo cuando la respuesta sea afirmativa deberá considerarse un participante independiente.

Por tanto, no deberán convertirse automáticamente en lifelines:

* `Resultado`;
* credenciales;
* credenciales provisionales;
* evidencia;
* autorización;
* incidencia;
* trazabilidad;
* comunicación;
* estado efectivo;
* causa funcional;
* ni otros conceptos únicamente porque aparezcan en las fuentes.

Tampoco deberá utilizarse una única lifeline genérica `Sistema` si ello oculta responsabilidades conceptuales cuya colaboración constituye precisamente el valor adicional de `DS-005`.

La selección definitiva de participantes deberá realizarse antes de diseñar:

* mensajes;
* Combined Fragments;
* operandos;
* guardas;
* activaciones;
* o distribución espacial en Visual Paradigm 17.

---

## 6. Participantes

### 6.1. Criterio general

`DS-005` utilizará siete lifelines:

1. `Administrador del Sistema`;
2. `Restablecimiento administrativo`;
3. `Autorización`;
4. `Gestión de credenciales`;
5. `Trazabilidad`;
6. `Comunicación`;
7. `Usuario`.

Esta distribución permite separar:

* la iniciativa del actor administrativo;
* la coordinación global del restablecimiento;
* la determinación del contexto y autorización efectiva necesarios para realizar la actuación;
* la gestión funcional de las credenciales y determinación de su estado efectivo;
* la conservación de trazabilidad;
* la gestión de la comunicación cuando esta resulte procedente;
* y la participación externa del `Usuario` afectado como destinatario de dicha comunicación.

La selección responde a responsabilidades dinámicas relevantes y no a una traducción de:

* particiones de `DA-004`;
* acciones;
* decisiones;
* conceptos del dominio;
* clases;
* servicios;
* ni componentes técnicos.

No se utilizará además una lifeline genérica:

`Sistema`

porque `DS-005` adopta deliberadamente una representación conceptual descompuesta de las responsabilidades internas necesarias para comprender la colaboración temporal.

La existencia de siete lifelines no implica que posteriormente deban existir siete:

* clases;
* servicios;
* componentes;
* módulos;
* interfaces;
* ni elementos de implementación

con los mismos nombres.

---

### 6.2. `Administrador del Sistema`

**Tipo UML:** Actor reutilizado del modelo vigente.

**Descripción:**

Actor principal que inicia el restablecimiento administrativo de las credenciales de otro `Usuario` y actúa bajo el contexto funcional correspondiente a `Administrador del Sistema`.

En `DS-005`, podrá:

* solicitar el restablecimiento administrativo;
* identificar funcionalmente al `Usuario` sobre el que solicita actuar, aportando la información necesaria cuando corresponda;
* actuar bajo el contexto administrativo exigible;
* aportar o vincular la causa funcional que justifique la actuación cuando corresponda;
* y recibir información sobre la imposibilidad de continuar cuando dicha comunicación resulte necesaria para comprender la interacción.

Su participación no implica por sí sola que:

* el `Usuario` afectado haya sido identificado inequívocamente;
* el contexto administrativo resulte válido;
* disponga de autorización efectiva suficiente;
* la causa funcional sea suficiente;
* el restablecimiento pueda realizarse;
* las credenciales hayan sido modificadas;
* ni el Resultado sea satisfactorio.

Por tanto:

`Administrador del Sistema identificado`

no equivale automáticamente a:

`Administrador del Sistema autorizado para la actuación concreta`.

Cuando una misma persona física disponga además de otras capacidades, como:

`Gestor`

la interacción representada en `DS-005` corresponde exclusivamente a su actuación bajo el contexto funcional de:

`Administrador del Sistema`.

No deberá crearse una lifeline específica denominada:

* `Administrador autorizado`;
* `Administrador autenticado`;
* `Administrador de credenciales`;
* ni equivalente.

---

### 6.3. `Restablecimiento administrativo`

**Tipo conceptual:** responsabilidad principal de coordinación.

**Descripción:**

Representa la responsabilidad conceptual encargada de coordinar temporalmente el restablecimiento administrativo de credenciales de otro `Usuario`, desde la recepción de la solicitud hasta la determinación y tratamiento del Resultado funcional correspondiente.

Será responsable de articular conceptualmente:

* recepción de la solicitud;
* coordinación de la identificación del `Usuario` afectado;
* coordinación de la comprobación del contexto administrativo;
* solicitud de determinación de autorización efectiva;
* consideración de la causa funcional;
* determinación de las condiciones aplicables;
* coordinación con `Gestión de credenciales`;
* recepción y conservación conceptual del estado efectivo obtenido;
* tratamiento del estado inicialmente indeterminado;
* coordinación de la resolución posterior de dicho estado;
* prohibición de repetición automática cuando una actuación anterior pueda haber modificado las credenciales;
* reconocimiento del carácter provisional cuando el restablecimiento se encuentre realizado;
* coordinación con `Trazabilidad`;
* determinación de la necesidad funcional de comunicación;
* coordinación con `Comunicación` cuando esta proceda;
* y mantenimiento diferenciado entre Resultado del restablecimiento y Resultado de comunicación.

No deberá interpretarse automáticamente como:

* controlador;
* caso de uso ejecutable;
* endpoint;
* servicio de aplicación;
* clase;
* componente;
* API;
* módulo;
* ni implementación técnica del restablecimiento.

`Restablecimiento administrativo` coordina la interacción, pero no deberá absorber aquellas responsabilidades cuya separación sea necesaria para comprender correctamente el orden temporal y los Resultados.

---

### 6.4. `Autorización`

**Tipo conceptual:** responsabilidad de determinación de contexto y autorización efectiva.

**Descripción:**

Representa la responsabilidad conceptual encargada de determinar si la actuación solicitada puede realizarse bajo el contexto administrativo correspondiente y si el `Administrador del Sistema` dispone de autorización efectiva suficiente para actuar sobre el `Usuario` afectado.

Podrá intervenir para:

* comprobar el contexto funcional bajo el que actúa el actor;
* determinar si dicho contexto corresponde a `Administrador del Sistema`;
* determinar la autorización efectiva aplicable a la actuación concreta;
* diferenciar entre identificación del actor y autorización suficiente;
* comunicar el Resultado de la comprobación a `Restablecimiento administrativo`;
* y permitir distinguir una autorización insuficiente de una autorización que no pueda determinarse de forma fiable.

La responsabilidad deberá conservar conceptualmente la diferencia entre:

`contexto administrativo válido`

y:

`autorización efectiva suficiente`.

Una condición no deberá sustituir automáticamente a la otra.

`Autorización` no deberá:

* modificar credenciales;
* determinar el estado efectivo del restablecimiento;
* conservar por sí misma toda la trazabilidad de la actuación;
* ni gestionar la comunicación posterior al `Usuario`.

No presupone una implementación mediante:

* `Rol`;
* `Permiso`;
* `UsuarioRol`;
* `PermisoRol`;
* middleware;
* políticas;
* servicio de autorización;
* ACL;
* ni mecanismo técnico equivalente.

La utilización de esta lifeline tampoco implica que dichos conceptos dejen de mantener la responsabilidad que les corresponda en las fuentes vigentes.

---

### 6.5. `Gestión de credenciales`

**Tipo conceptual:** responsabilidad de gestión funcional de credenciales.

**Descripción:**

Representa la responsabilidad conceptual encargada de intentar establecer, sustituir o habilitar las credenciales o evidencias sustitutorias correspondientes al `Usuario` afectado y de determinar posteriormente el estado efectivo alcanzado.

Podrá participar para:

* determinar o aplicar las condiciones funcionales necesarias para el mecanismo de credenciales correspondiente cuando la coordinación lo solicite;
* intentar realizar el restablecimiento;
* determinar el estado efectivo después del intento;
* distinguir entre:
    * realizado;
    * no realizado;
    * e inicialmente indeterminado;
* colaborar en la resolución posterior de un estado inicialmente indeterminado;
* informar del Resultado posteriormente determinado;
* mantener el estado como indeterminado cuando todavía no pueda establecerse de forma fiable;
* y permitir reconocer el carácter provisional de las credenciales o evidencias efectivamente establecidas.

La solicitud de:

`Aplicar restablecimiento`

no implica por sí misma:

`Restablecimiento realizado`.

`Gestión de credenciales` deberá permitir mantener diferenciados:

* solicitud;
* intento de modificación;
* estado efectivo;
* y Resultado funcional.

Mientras exista posibilidad de que un intento anterior haya producido una modificación efectiva, esta responsabilidad no deberá utilizarse para representar una repetición automática del restablecimiento.

No deberá interpretarse automáticamente como:

* tabla de credenciales;
* repositorio;
* gestor de secretos;
* generador de contraseñas;
* servicio criptográfico;
* transacción;
* base de datos;
* proveedor de identidad;
* ni componente técnico definitivo.

---

### 6.6. `Trazabilidad`

**Tipo conceptual:** responsabilidad transversal de trazabilidad.

**Descripción:**

Representa la responsabilidad conceptual encargada de conservar la trazabilidad exigible de la actuación administrativa y permitir conocer conceptualmente el Resultado de dicha conservación, sin modificar artificialmente el Resultado efectivo del restablecimiento.

Podrá recibir información relativa a:

* `Administrador del Sistema` actor;
* `Usuario` afectado;
* actuación solicitada;
* contexto relevante;
* causa o justificación;
* Resultado funcional;
* estado efectivo suficientemente conocido;
* evolución desde un estado inicialmente indeterminado;
* incidencias;
* momento;
* origen;
* Resultado de comunicación cuando corresponda;
* y demás información exigida por las fuentes responsables.

No deberá conservar innecesariamente:

* credenciales provisionales en claro;
* credenciales anteriores;
* secretos reutilizables;
* códigos reutilizables;
* evidencias sensibles completas;
* ni información cuya persistencia no resulte funcionalmente necesaria.

Un fallo de `Trazabilidad` no deberá transformar automáticamente:

`Restablecimiento realizado`

en:

`Restablecimiento no realizado`.

Tampoco deberá resolver artificialmente un estado efectivo:

`indeterminado`.

`Trazabilidad` no implica:

* tabla concreta;
* clase `Auditoria`;
* repositorio;
* fichero de log;
* sistema externo;
* servicio técnico;
* ni mecanismo físico de persistencia.

---

### 6.7. `Comunicación`

**Tipo conceptual:** responsabilidad transversal de comunicación.

**Descripción:**

Representa la responsabilidad conceptual encargada de gestionar la comunicación derivada de un restablecimiento administrativo cuando dicha comunicación resulte procedente.

Su intervención no será universal.

Solo participará en el recorrido cuando previamente se haya determinado:

`[comunicación procede]`.

Podrá intervenir para:

* determinar si existe un mecanismo de comunicación permitido y suficientemente adecuado;
* considerar un mecanismo alternativo permitido cuando el inicialmente considerado no resulte adecuado;
* realizar conceptualmente la comunicación al `Usuario`;
* determinar si la comunicación puede considerarse completada;
* conservar o devolver el Resultado funcional de la comunicación;
* y permitir el tratamiento de la incidencia correspondiente cuando una comunicación necesaria no pueda completarse.

La responsabilidad deberá permitir distinguir entre:

* comunicación realizada;
* comunicación no realizada;
* comunicación no completada;
* comunicación pendiente;
* comunicación no confirmada;
* comunicación no procedente;
* y otros Resultados admitidos por las fuentes responsables.

Sin embargo:

`[comunicación no procede]`

no deberá generar una interacción artificial con `Comunicación` únicamente para hacer aparecer esta lifeline en todos los recorridos.

Cuando la comunicación no proceda, `Restablecimiento administrativo` podrá conservar directamente dicho Resultado funcional sin solicitar una comunicación inexistente.

La responsabilidad no presupone:

* correo electrónico;
* SMS;
* llamada telefónica;
* notificación push;
* enlace;
* código temporal;
* entrega presencial;
* proveedor externo;
* protocolo;
* dispositivo;
* ni canal técnico concreto.

`Comunicación` deberá mantener siempre:

`Resultado de comunicación`

diferenciado de:

`Resultado del restablecimiento`.

Por tanto:

`comunicación fallida`

no equivale a:

`Restablecimiento no realizado`.

---

### 6.8. `Usuario`

**Tipo UML:** Actor reutilizado del modelo vigente.

**Descripción:**

Actor secundario cuyas credenciales resultan afectadas por el restablecimiento administrativo y que participa externamente en `DS-005` únicamente cuando corresponde recibir la información derivada del restablecimiento.

En este diagrama, el `Usuario` podrá:

* recibir la comunicación derivada del restablecimiento cuando esta resulte procedente y pueda completarse de forma suficientemente adecuada;
* recibir la información necesaria para recuperar posteriormente el acceso cuando corresponda;
* conocer el carácter provisional de las credenciales o evidencias sustitutorias cuando deba comunicársele;
* y quedar sujeto funcionalmente a la sustitución posterior de dichas credenciales mediante `CU-004`.

El `Usuario` no deberá representarse en `DS-005` como responsable de:

* iniciar el restablecimiento administrativo;
* autorizarlo;
* determinar la causa;
* seleccionar el contexto administrativo;
* aplicar el restablecimiento;
* determinar el estado efectivo;
* resolver un estado indeterminado;
* ni realizar dentro de este diagrama el posterior cambio de las credenciales provisionales.

Su ausencia de un recorrido concreto de comunicación no implica que deje de ser el `Usuario` afectado.

Cuando:

`[comunicación no procede]`

no deberá inventarse un mensaje dirigido al `Usuario`.

Cuando la comunicación resulte necesaria pero no pueda completarse:

`Usuario`

tampoco deberá recibir artificialmente un mensaje que represente una entrega que no se produjo.

Deberá reutilizarse el actor UML vigente:

`Usuario`

sin crear participantes específicos como:

* `Usuario afectado`;
* `Usuario restablecido`;
* `Usuario con credenciales provisionales`;
* ni equivalente.

---

### 6.9. Conceptos que no tendrán lifeline propia

En el nivel conceptual actual no se crearán participantes independientes para:

* `Sistema`;
* identidad de acceso;
* credenciales;
* credenciales provisionales;
* Resultado;
* estado efectivo;
* causa funcional;
* contexto administrativo;
* incidencia;
* `Auditoria`;
* `Notificacion`;
* `Email`;
* `Telefono`;
* `PreferenciaComunicacion`;
* Rol;
* Permiso;
* `UsuarioRol`;
* `PermisoRol`;
* mecanismos concretos de autenticación;
* mecanismos técnicos de generación de credenciales;
* repositorios;
* bases de datos;
* servicios;
* controladores;
* endpoints;
* ni canales técnicos de comunicación.

Estos conceptos podrán intervenir como:

* información de mensajes;
* condiciones;
* guardas;
* Resultados;
* estados;
* evidencias;
* datos conceptuales;
* o contenido de Documentation

sin convertirse en participantes UML.

Esta exclusión no significa que carezcan de importancia funcional o de dominio.

Significa únicamente:

**concepto relevante ≠ responsabilidad dinámica independiente ≠ lifeline obligatoria**.

---

### 6.10. Participantes externos adicionales

No se incorporará inicialmente ningún:

* proveedor de identidad;
* proveedor de correo;
* proveedor de SMS;
* servicio externo de comunicación;
* organización externa;
* ni otro sistema externo.

La documentación vigente no define todavía un mecanismo técnico concreto que justifique su participación.

Si una fuente responsable establece posteriormente una interacción funcional real con un sistema externo, deberá reevaluarse `DS-005` antes de incorporarlo.

No deberá anticiparse dicha integración únicamente para completar visualmente la comunicación.

---

### 6.11. Inventario de participantes

|  Nº | Participante                      | Tipo                       | Responsabilidad principal                                               | Estado      |
|----:|-----------------------------------|----------------------------|-------------------------------------------------------------------------|-------------|
| P01 | `Administrador del Sistema`       | Actor UML                  | Iniciar la actuación administrativa bajo su contexto funcional          | Confirmado  |
| P02 | `Restablecimiento administrativo` | Responsabilidad conceptual | Coordinar temporalmente el comportamiento completo                      | Confirmado  |
| P03 | `Autorización`                    | Responsabilidad conceptual | Determinar contexto y autorización efectiva suficiente                  | Confirmado  |
| P04 | `Gestión de credenciales`         | Responsabilidad conceptual | Aplicar el restablecimiento y determinar el estado efectivo             | Confirmado  |
| P05 | `Trazabilidad`                    | Responsabilidad conceptual | Conservar la trazabilidad exigible sin alterar el Resultado funcional   | Confirmado  |
| P06 | `Comunicación`                    | Responsabilidad conceptual | Gestionar la comunicación cuando proceda y conservar su Resultado       | Confirmado  |
| P07 | `Usuario`                         | Actor UML                  | Recibir la información derivada del restablecimiento cuando corresponda | Confirmado  |

Las siete lifelines están presentes en la interacción exportada en `cursos(1).xmi`.


## 7. Interacción principal

### 7.1. Criterio general

La interacción principal de:

`DS-005 — Restablecer administrativamente credenciales`

representará la colaboración temporal entre:

`Administrador del Sistema`

→ `Restablecimiento administrativo`

→ `Autorización`

→ `Gestión de credenciales`

→ `Trazabilidad`

→ `Comunicación`

→ `Usuario`

cuando cada responsabilidad resulte necesaria en el recorrido correspondiente.

La secuencia no deberá interpretarse como una cadena rígida en la que todos los participantes intervienen siempre.

En particular:

* `Autorización` solo interviene en las comprobaciones relacionadas con contexto y autorización efectiva;
* `Gestión de credenciales` interviene cuando el recorrido alcanza la gestión funcional del restablecimiento;
* `Trazabilidad` podrá intervenir en distintos Resultados y no únicamente al final;
* `Comunicación` solo interviene cuando la comunicación resulte procedente;
* y `Usuario` solo participa externamente cuando corresponda recibir información.

No deberá introducirse una interacción artificial únicamente para hacer participar a todas las lifelines.

---

### 7.2. Inicio de la interacción

El inicio conceptual será:

`Administrador del Sistema → Restablecimiento administrativo: Solicitar restablecimiento administrativo`

Este mensaje representa la solicitud funcional para actuar sobre las credenciales de otro:

`Usuario`.

No implica todavía:

* identificación inequívoca del `Usuario`;
* contexto administrativo válido;
* autorización efectiva suficiente;
* causa funcional suficiente;
* posibilidad de realizar el restablecimiento;
* modificación de credenciales;
* ni Resultado satisfactorio.

Por tanto:

`Solicitar restablecimiento administrativo`

no equivale a:

`Restablecimiento realizado`.

---

### 7.3. Identificación del `Usuario` afectado

Después de recibir la solicitud, `Restablecimiento administrativo` deberá disponer de información suficiente para determinar de forma inequívoca al `Usuario` afectado.

Cuando la identificación aportada inicialmente resulte suficiente, no será obligatorio representar mensajes adicionales con el actor.

Cuando sea necesaria información adicional, podrá utilizarse conceptualmente:

`Restablecimiento administrativo → Administrador del Sistema: Solicitar identificación del Usuario`

seguido de:

`Administrador del Sistema --→ Restablecimiento administrativo: Aportar identificación del Usuario`

`Aportar identificación del Usuario` podrá representarse como reply conceptual cuando constituya la respuesta directa a la solicitud anterior.

La interacción deberá permitir distinguir:

* `[Usuario identificado]`;
* `[Usuario no identificado]`.

La identificación no implica autorización.

---

### 7.4. Comprobación del contexto administrativo

Una vez identificado suficientemente el objetivo de la actuación, la coordinación deberá solicitar la comprobación del contexto funcional del actor.

Conceptualmente:

`Restablecimiento administrativo → Autorización: Comprobar contexto administrativo`

`Autorización` determinará si el actor está actuando bajo el contexto correspondiente a:

`Administrador del Sistema`.

El Resultado deberá permitir distinguir:

* `[contexto administrativo válido]`;
* `[contexto administrativo no válido]`.

La posible existencia de otras capacidades de la misma persona física no deberá utilizarse para sustituir esta comprobación.

En particular:

`Gestor`

no deberá interpretarse como equivalente funcional a:

`Administrador del Sistema`.

---

### 7.5. Comprobación de autorización efectiva

Cuando el contexto administrativo resulte válido, la coordinación deberá determinar si existe autorización efectiva suficiente para realizar la actuación concreta sobre el `Usuario` afectado.

Conceptualmente:

`Restablecimiento administrativo → Autorización: Comprobar autorización efectiva`

`Autorización --→ Restablecimiento administrativo: Informar resultado de autorización`

El segundo mensaje podrá representarse como reply conceptual de la comprobación cuando complete directamente dicha solicitud.

El Resultado deberá permitir distinguir al menos:

* `[autorizado]`;
* `[no autorizado]`;
* `[autorización no determinable]`.

La existencia de un contexto administrativo válido no deberá convertir automáticamente el Resultado en:

`[autorizado]`.

Por tanto:

`contexto administrativo válido ≠ autorización efectiva suficiente`.

---

### 7.6. Causa funcional

Cuando exista autorización suficiente, `Restablecimiento administrativo` deberá determinar que existe una causa funcional válida y aplicable.

Esta determinación podrá permanecer como responsabilidad interna de coordinación cuando no requiera una interacción diferenciada con otra lifeline.

No se incorporará un participante específico:

`Causa funcional`.

La representación deberá permitir distinguir:

* `[causa suficiente]`;
* `[causa insuficiente o no aplicable]`.

`CU-005` no define un catálogo cerrado de causas.

Por tanto, `DS-005` tampoco deberá introducir:

* tipos concretos de incidencia;
* motivos administrativos cerrados;
* códigos;
* categorías;
* ni enumeraciones

que no hayan sido definidas por las fuentes responsables.

---

### 7.7. Condiciones del restablecimiento

Cuando:

* el `Usuario` esté identificado;
* el contexto administrativo sea válido;
* exista autorización efectiva suficiente;
* y exista una causa funcional suficiente,

la coordinación deberá determinar las condiciones funcionales aplicables.

Conceptualmente podrá representarse mediante responsabilidad interna de:

`Restablecimiento administrativo`

sin necesidad de un self-message si ello mejora la legibilidad.

Las condiciones deberán permitir determinar si:

* `[restablecimiento permitido]`;
* o `[restablecimiento no permitido por las condiciones]`.

No deberán introducirse como condiciones universales:

* contraseña anterior;
* algoritmo;
* formato;
* canal;
* proveedor;
* tecnología;
* dispositivo;
* persistencia;
* ni protocolo.

---

### 7.8. Solicitud de aplicación del restablecimiento

Cuando las condiciones permitan continuar, la coordinación solicitará:

`Restablecimiento administrativo → Gestión de credenciales: Aplicar restablecimiento`

El mensaje representa el intento funcional de:

* establecer;
* sustituir;
* o habilitar

las credenciales o evidencias sustitutorias correspondientes.

No requiere:

* conocer la credencial anterior;
* consultar la credencial anterior;
* revelar la credencial anterior.

Y, especialmente:

`Aplicar restablecimiento`

no equivale a:

`Restablecimiento realizado`.

---

### 7.9. Determinación del estado efectivo

Después del intento, deberá determinarse el estado efectivo.

Conceptualmente:

`Restablecimiento administrativo → Gestión de credenciales: Determinar estado efectivo`

`Gestión de credenciales --→ Restablecimiento administrativo: Informar estado efectivo`

La respuesta deberá distinguir:

* `[realizado]`;
* `[no realizado]`;
* `[indeterminado]`.

Este punto constituye una separación central del modelo:

`intento de restablecimiento`

≠

`estado efectivo`

≠

`Resultado funcional`.

No deberá deducirse éxito únicamente porque la solicitud:

`Aplicar restablecimiento`

haya sido enviada.

---

### 7.10. Recorrido `[no realizado]`

Cuando:

`[no realizado]`

la coordinación deberá conservar el Resultado:

`Restablecimiento no realizado`.

Posteriormente solicitará la trazabilidad correspondiente.

Conceptualmente:

`Restablecimiento administrativo → Trazabilidad: Conservar trazabilidad de restablecimiento no realizado`

Cuando resulte útil para comprender el tratamiento posterior:

`Trazabilidad --→ Restablecimiento administrativo: Informar resultado de trazabilidad`

La finalización del recorrido no deberá generar:

* credenciales provisionales;
* comunicación de credenciales inexistentes;
* ni transición automática hacia un nuevo intento.

Una nueva solicitud posterior constituirá una nueva actuación.

---

### 7.11. Recorrido `[realizado]`

Cuando:

`[realizado]`

la coordinación deberá considerar el restablecimiento efectivamente realizado.

Las credenciales o evidencias resultantes tendrán:

`carácter provisional`.

No será necesario crear un mensaje independiente únicamente para “convertir” las credenciales en provisionales si el carácter provisional puede mantenerse como Resultado o condición funcional.

A continuación deberá conservarse la trazabilidad.

Conceptualmente:

`Restablecimiento administrativo → Trazabilidad: Conservar trazabilidad de restablecimiento realizado`

Después podrá iniciarse el tratamiento de comunicación.

---

### 7.12. Recorrido `[indeterminado]`

Cuando:

`[indeterminado]`

no deberá suponerse:

* éxito;
* fracaso;
* ni ausencia de modificación.

La coordinación deberá:

1. conservar la trazabilidad disponible;
2. tratar conceptualmente la incidencia;
3. evitar repetir automáticamente la modificación;
4. intentar determinar posteriormente el estado efectivo.

Conceptualmente podrán aparecer:

`Restablecimiento administrativo → Trazabilidad: Conservar trazabilidad de estado indeterminado`

y posteriormente:

`Restablecimiento administrativo → Gestión de credenciales: Intentar resolver estado indeterminado`

La segunda interacción no representa:

`Aplicar restablecimiento nuevamente`.

Representa únicamente intentar conocer el estado efectivo de una actuación anterior.

---

### 7.13. Resolución posterior del estado indeterminado

`Gestión de credenciales` deberá devolver el Resultado posteriormente determinable.

Conceptualmente:

`Gestión de credenciales --→ Restablecimiento administrativo: Informar estado posteriormente determinado`

El Resultado deberá permitir distinguir:

* `[realizado]`;
* `[no realizado]`;
* `[sigue indeterminado]`.

Cuando:

`[realizado]`

el recorrido convergerá conceptualmente con el tratamiento ordinario de:

`Restablecimiento realizado`.

Cuando:

`[no realizado]`

el recorrido convergerá conceptualmente con:

`Restablecimiento no realizado`.

Cuando:

`[sigue indeterminado]`

la interacción finalizará conservando dicho estado sin transformarlo artificialmente.

---

### 7.14. Prohibición de repetición automática

Mientras exista posibilidad de que el intento previo haya modificado efectivamente las credenciales:

**no se utilizará un `loop` para repetir automáticamente `Aplicar restablecimiento`.**

La estructura correcta deberá expresar:

`intentar determinar estado`

y no:

`reintentar modificación`.

Esta decisión resulta esencial para evitar representar una semántica funcional no permitida.

---

### 7.15. Trazabilidad del Resultado realizado

Cuando el estado efectivo pueda determinarse como realizado, ya sea:

* directamente;
* o después de resolver un estado inicialmente indeterminado,

la coordinación deberá asegurar la trazabilidad correspondiente.

Conceptualmente:

`Restablecimiento administrativo → Trazabilidad: Conservar trazabilidad de restablecimiento realizado`

La información representada podrá incluir conceptualmente:

* actor;
* `Usuario` afectado;
* actuación;
* Resultado;
* momento;
* origen;
* causa o justificación;
* incidencias relevantes;
* y demás información exigida.

No deberán representarse ni conservarse innecesariamente:

* credenciales en claro;
* secretos reutilizables;
* ni evidencias sensibles completas.

---

### 7.16. Determinación de procedencia de la comunicación

Después de un:

`Restablecimiento realizado`

la coordinación deberá determinar si corresponde informar al:

`Usuario`.

La decisión deberá distinguir:

* `[comunicación procede]`;
* `[comunicación no procede]`.

Cuando:

`[comunicación no procede]`

no deberá enviarse ningún mensaje artificial a:

`Comunicación`

ni a:

`Usuario`.

La coordinación conservará conceptualmente:

`Resultado de comunicación = no procedente`

y continuará hacia la finalización del recorrido realizado.

---

### 7.17. Comunicación procedente

Cuando:

`[comunicación procede]`

la coordinación solicitará:

`Restablecimiento administrativo → Comunicación: Gestionar comunicación de restablecimiento`

`Comunicación` deberá determinar si existe un mecanismo permitido y suficientemente adecuado.

El Resultado deberá distinguir:

* `[mecanismo permitido y adecuado]`;
* `[mecanismo no permitido o no adecuado]`.

No se especificará todavía el mecanismo técnico.

---

### 7.18. Mecanismo alternativo

Cuando:

`[mecanismo no permitido o no adecuado]`

`Comunicación` deberá determinar si existe otro mecanismo permitido.

Esta determinación podrá mantenerse internamente en la responsabilidad `Comunicación` cuando no sea necesario introducir una interacción adicional.

Deberán distinguirse:

* `[mecanismo alternativo disponible]`;
* `[sin mecanismo permitido]`.

Cuando exista mecanismo alternativo, el recorrido convergerá con el de:

`[mecanismo permitido y adecuado]`

antes del intento de comunicación.

---

### 7.19. Intento de comunicación

Cuando exista un mecanismo permitido y adecuado:

`Comunicación → Usuario: Comunicar restablecimiento`

El mensaje representa conceptualmente la entrega de la información que corresponda sobre:

* existencia del restablecimiento;
* recuperación posterior del acceso;
* carácter provisional;
* necesidad de sustituir posteriormente las credenciales

cuando dichas informaciones resulten aplicables.

No deberá mostrar en el diagrama:

* secretos;
* contraseñas;
* códigos;
* valores concretos;
* ni información sensible reutilizable.

---

### 7.20. Resultado de la comunicación

Después del intento deberá distinguirse:

* `[comunicación completada]`;
* `[comunicación no completada]`.

No deberá suponerse que:

`mensaje enviado`

equivale a:

`comunicación completada`.

Cuando resulte necesario representar la confirmación funcional, `Usuario` podrá responder conceptualmente:

`Usuario --→ Comunicación: Confirmar recepción`

únicamente cuando una fuente responsable permita interpretar dicha respuesta como confirmación funcional relevante.

No se incorporará automáticamente una confirmación si el mecanismo concreto no ha sido definido.

---

### 7.21. Comunicación no completada

Cuando:

`[comunicación no completada]`

o:

`[sin mecanismo permitido]`

la responsabilidad `Comunicación` conservará conceptualmente el Resultado correspondiente y permitirá aplicar el tratamiento de incidencia necesario.

El Resultado podrá permanecer como:

* no realizada;
* no completada;
* pendiente;
* no confirmada;
* o el que corresponda conforme a las fuentes responsables.

En todos los casos deberá mantenerse:

`Restablecimiento realizado`.

No deberá recalcularse el estado efectivo de las credenciales debido únicamente al fallo posterior de comunicación.

---

### 7.22. Resultado de comunicación

Después de cualquiera de los recorridos:

* comunicación completada;
* comunicación no completada;
* sin mecanismo permitido;
* comunicación no procedente,

deberá conservarse conceptualmente:

`Resultado de comunicación`.

Cuando `Comunicación` haya intervenido, podrá informar a la coordinación:

`Comunicación → Restablecimiento administrativo: Informar Resultado de comunicación`

Este mensaje será ordinario y no necesariamente reply de la solicitud inicial de gestión de comunicación si entre ambas interacciones se han producido otras colaboraciones relevantes.

Cuando:

`[comunicación no procede]`

la coordinación conservará directamente ese Resultado sin interacción artificial con `Comunicación`.

---

### 7.23. Independencia entre Resultados

La interacción deberá conservar permanentemente:

`Resultado del restablecimiento`

≠

`Resultado de comunicación`.

En particular:

`Restablecimiento realizado + comunicación no realizada`

es un estado funcional válido.

También pueden coexistir:

`Restablecimiento realizado + comunicación pendiente`

`Restablecimiento realizado + comunicación no confirmada`

`Restablecimiento realizado + comunicación no completada`

`Restablecimiento realizado + comunicación no procedente`

sin transformar por ello el Resultado del restablecimiento.

---

### 7.24. Finalización conceptual

`DS-005` deberá permitir finalizar conceptualmente en tres grandes situaciones respecto del restablecimiento:

1. `Restablecimiento no realizado`;
2. `Restablecimiento realizado`;
3. `Estado continúa indeterminado`.

Cuando el Resultado sea:

`Restablecimiento realizado`

la interacción conservará además el Resultado independiente de comunicación.

No será necesario crear un mensaje de:

`Finalizar`

ni un participante encargado de la finalización.

La terminación deberá resultar de la estructura de Combined Fragments y del final natural de la interacción.

---

## 8. Alternativas y excepciones

### 8.1. Criterio general

`DS-005` deberá representar únicamente aquellas alternativas y excepciones cuya dimensión temporal aporte información relevante.

No será necesario convertir automáticamente cada:

* flujo alternativo de `CU-005`;
* excepción;
* `Decision Node` de `DA-004`;
* ni recorrido de finalización

en un Combined Fragment independiente.

La estructura deberá priorizar:

* claridad;
* significado funcional;
* responsabilidad;
* orden temporal;
* y ausencia de duplicación.

---

### 8.2. Usuario no identificado

Cuando:

`[Usuario no identificado]`

no deberá continuarse hacia:

* autorización;
* modificación;
* estado efectivo posterior a una modificación inexistente;
* ni comunicación de credenciales.

El recorrido deberá conservar la trazabilidad exigible y finalizar como:

`Restablecimiento no realizado`.

Esta situación podrá representarse mediante un operando de un `alt` temprano.

---

### 8.3. Contexto administrativo no válido

Cuando:

`[contexto administrativo no válido]`

no deberá solicitarse una modificación de credenciales.

El recorrido deberá:

* conservar la trazabilidad aplicable;
* mantener `Restablecimiento no realizado`;
* y finalizar.

La posible existencia de otro Rol o capacidad de la misma persona física no deberá originar una alternativa para “cambiar de actor” dentro del mismo DS.

---

### 8.4. No autorizado

Cuando:

`[no autorizado]`

el recorrido no continuará hacia:

`Gestión de credenciales`.

Deberá mantenerse:

`Restablecimiento no realizado`.

La denegación no deberá confundirse con:

* fallo técnico;
* causa insuficiente;
* condiciones no satisfechas;
* ni modificación intentada y no realizada.

---

### 8.5. Autorización no determinable

Cuando:

`[autorización no determinable]`

no deberá presumirse:

`[autorizado]`.

No deberá continuarse hacia una modificación efectiva.

El recorrido deberá:

* conservar la trazabilidad disponible;
* tratar conceptualmente la incidencia;
* y finalizar sin restablecimiento realizado.

No deberá modelarse como equivalente semántico a:

`[no autorizado]`

aunque ambos recorridos puedan converger posteriormente en una finalización sin restablecimiento.

---

### 8.6. Causa insuficiente o no aplicable

Cuando:

`[causa insuficiente o no aplicable]`

no deberá realizarse el restablecimiento.

La secuencia deberá:

* evitar cualquier solicitud a `Gestión de credenciales` para aplicar la modificación;
* conservar la trazabilidad;
* y finalizar con:
  `Restablecimiento no realizado`.

No se representará un catálogo cerrado de causas.

---

### 8.7. Condiciones no satisfechas

Cuando:

`[restablecimiento no permitido por las condiciones]`

no deberá reducirse artificialmente la seguridad para permitir continuar.

No se realizará:

`Aplicar restablecimiento`.

La secuencia deberá conservar:

* Resultado;
* trazabilidad;
* e incidencia o comunicación adicional

únicamente cuando las fuentes responsables así lo requieran.

---

### 8.8. Restablecimiento intentado pero no realizado

Cuando la aplicación se haya intentado y posteriormente pueda determinarse de forma fiable:

`[no realizado]`

la secuencia deberá conservar la diferencia entre:

`intento realizado`

y:

`restablecimiento realizado`.

El recorrido continuará hacia:

* trazabilidad;
* Resultado `Restablecimiento no realizado`;
* y finalización.

No deberá considerarse que existen nuevas credenciales provisionales.

---

### 8.9. Resultado inicialmente indeterminado

Cuando no pueda determinarse de forma fiable el estado efectivo después de una posible modificación, deberá utilizarse un recorrido específico:

`[indeterminado]`.

Este recorrido deberá permitir comprender temporalmente:

1. que la modificación pudo haberse producido;
2. que no existe evidencia suficiente para declarar éxito;
3. que tampoco existe evidencia suficiente para declarar fracaso;
4. que no puede repetirse automáticamente la modificación;
5. que se conserva trazabilidad;
6. que se trata la incidencia;
7. y que se intenta determinar posteriormente el estado efectivo.

El estado indeterminado no deberá representarse como una excepción residual.

---

### 8.10. Resolución como realizado

Cuando un estado inicialmente indeterminado pueda resolverse posteriormente como:

`[realizado]`

el recorrido deberá converger con el tratamiento ordinario de:

`Restablecimiento realizado`.

No deberá ejecutarse nuevamente:

`Aplicar restablecimiento`.

La convergencia expresa que el Resultado ha podido conocerse posteriormente, no que se haya realizado una segunda modificación.

---

### 8.11. Resolución como no realizado

Cuando un estado inicialmente indeterminado pueda resolverse posteriormente como:

`[no realizado]`

el recorrido deberá:

* actualizar o completar la trazabilidad;
* establecer:
  `Restablecimiento no realizado`;
* y finalizar.

Una nueva actuación futura requerirá una nueva solicitud independiente.

---

### 8.12. Estado sigue indeterminado

Cuando:

`[sigue indeterminado]`

la interacción finalizará conservando:

`estado indeterminado`.

No deberá:

* declarar éxito;
* declarar fracaso;
* repetir la modificación;
* crear credenciales provisionales ficticias;
* ni comunicar al `Usuario` que el restablecimiento se realizó.

La necesidad futura de seguimiento o resolución no implica que `DS-005` deba mantenerse artificialmente abierto mediante un `loop`.

---

### 8.13. Fallo antes de posible modificación

Cuando una interrupción o fallo se produzca antes de cualquier interacción capaz de modificar efectivamente las credenciales:

* no existirá ambigüedad sobre el estado;
* el Resultado podrá mantenerse como:
  `Restablecimiento no realizado`;
* deberá conservarse la trazabilidad disponible;
* y el recorrido finalizará.

No deberá utilizarse el tratamiento de estado indeterminado cuando pueda garantizarse que la modificación no llegó a intentarse.

---

### 8.14. Fallo durante o después de posible modificación

Cuando una interrupción ocurra después de un punto en el que ya no pueda garantizarse que las credenciales no hayan sido modificadas, deberá aplicarse:

`Resultado inicialmente indeterminado`.

No deberá crearse un recorrido de excepción paralelo que concluya directamente:

`Restablecimiento no realizado`.

La excepción deberá converger semánticamente con el tratamiento ordinario del estado indeterminado.

---

### 8.15. Fallo de trazabilidad

Cuando `Trazabilidad` no pueda completar suficientemente su responsabilidad:

* deberá conservarse el estado real de las credenciales;
* deberá conservarse el Resultado funcional conocido;
* deberá tratarse la incidencia correspondiente;
* y no deberá reinterpretarse el Resultado del restablecimiento para hacerlo coincidir con el fallo de trazabilidad.

Por tanto:

`fallo de trazabilidad`

≠

`restablecimiento no realizado`.

---

### 8.16. Comunicación no procedente

Cuando:

`[comunicación no procede]`

no deberá utilizarse:

`Comunicación`

únicamente para producir un Resultado artificial.

El Resultado de comunicación será:

`no procedente`.

Este recorrido no constituye una incidencia.

Deberá converger con los demás Resultados de comunicación únicamente después de conservar su significado propio.

---

### 8.17. Mecanismo inicialmente no adecuado

Cuando:

`[mecanismo no permitido o no adecuado]`

deberá determinarse si existe:

`[mecanismo alternativo disponible]`.

La existencia de alternativa no modifica:

`Restablecimiento realizado`.

El recorrido únicamente modifica la forma conceptual en que se intenta realizar la comunicación.

---

### 8.18. Sin mecanismo permitido

Cuando:

`[sin mecanismo permitido]`

la comunicación necesaria no deberá intentarse mediante un medio inseguro.

Deberá conservarse un Resultado de comunicación compatible con las fuentes responsables y tratarse la incidencia correspondiente.

El Resultado principal continuará siendo:

`Restablecimiento realizado`.

---

### 8.19. Comunicación no completada

Cuando:

`[comunicación no completada]`

no deberá considerarse inexistente el restablecimiento.

La secuencia deberá conservar:

* Resultado del restablecimiento;
* Resultado de comunicación;
* incidencia o tratamiento pendiente;
* y ausencia de exposición insegura de información sensible.

---

### 8.20. Interrupción general

Cuando se produzca una interrupción no contemplada específicamente, deberá evaluarse temporalmente en qué punto se produjo.

Si puede garantizarse que no hubo modificación:

`Restablecimiento no realizado`.

Si existe posibilidad de modificación efectiva pero no puede conocerse el estado:

`Resultado inicialmente indeterminado`.

Nunca deberá utilizarse simplemente:

`interrupción`

→ `Restablecimiento no realizado`

sin comprobar primero si ya pudo producirse una modificación.

---

### 8.21. Ausencia de cancelación voluntaria

`CU-005` no define cancelación voluntaria como parte del comportamiento consolidado.

Por tanto, `DS-005` no incorporará:

* `alt — Cancelación`;
* `opt — Cancelación`;
* mensaje `Solicitar cancelación`;
* mensaje `Cancelar restablecimiento`;
* ni guardas equivalentes.

No deberá copiarse por analogía la cancelación existente en otros casos de credenciales.

---

### 8.22. Ausencia de reintento automático

No se utilizará un:

`loop — Reintentar restablecimiento`

para el tratamiento del estado indeterminado.

La nueva actuación solo podrá producirse posteriormente como una nueva solicitud sometida de nuevo a:

* identificación;
* contexto;
* autorización;
* causa;
* y condiciones aplicables.

El recorrido actual únicamente podrá intentar:

`resolver estado indeterminado`.

---

### 8.23. Resultado de las alternativas

Las alternativas deberán conservar correctamente al menos tres Resultados principales:

* `Restablecimiento realizado`;
* `Restablecimiento no realizado`;
* `Estado continúa indeterminado`.

Y, cuando exista restablecimiento realizado:

* Resultado de comunicación.

Los diferentes recorridos podrán converger estructuralmente cuando compartan tratamiento posterior, pero no deberán perder su significado funcional antes de dicha convergencia.

---

## 9. Decisiones de modelado

### 9.1. Representación conceptual descompuesta

`DS-005` utilizará responsabilidades conceptuales internas en lugar de una única lifeline:

`Sistema`.

La decisión se adopta porque el valor del Sequence Diagram consiste precisamente en mostrar la colaboración temporal entre:

* coordinación;
* autorización;
* gestión de credenciales;
* trazabilidad;
* comunicación;
* y actores externos.

No deberá combinarse esta descomposición con una lifeline adicional genérica:

`Sistema`.

---

### 9.2. Coordinación central

`Restablecimiento administrativo`

actuará como responsabilidad conceptual de coordinación.

Esta decisión permite mantener una referencia temporal estable para:

* recibir la solicitud;
* solicitar comprobaciones;
* obtener Resultados;
* coordinar el intento de restablecimiento;
* conservar el Resultado funcional;
* coordinar trazabilidad;
* y coordinar comunicación.

No implica que exista posteriormente un componente técnico con dicho nombre.

---

### 9.3. Autorización separada de coordinación

`Autorización`

se mantiene como participante independiente porque:

* dispone de una responsabilidad dinámica propia;
* recibe solicitudes de comprobación;
* determina contexto y autorización;
* devuelve Resultados relevantes para continuar;
* y su Resultado condiciona temporalmente la posibilidad de alcanzar `Gestión de credenciales`.

No deberá absorberse dentro de:

`Restablecimiento administrativo`

si ello elimina la colaboración cuya comprensión justifica el DS.

---

### 9.4. Contexto y autorización no son equivalentes

La representación deberá conservar:

`contexto administrativo válido`

≠

`autorización efectiva suficiente`.

No se creará, sin embargo, una lifeline independiente:

`Contexto administrativo`.

Ambas comprobaciones podrán ser responsabilidad de:

`Autorización`

porque forman parte de una misma responsabilidad conceptual de determinación de la capacidad efectiva del actor para la actuación concreta.

---

### 9.5. Causa funcional sin participante propio

No se creará una lifeline:

`Causa funcional`.

La causa constituye:

* condición;
* información;
* criterio de decisión;
* y elemento de trazabilidad

pero no presenta actualmente una responsabilidad dinámica propia suficientemente justificada.

---

### 9.6. Gestión de credenciales separada

`Gestión de credenciales`

se mantiene separada de la coordinación porque permite representar explícitamente:

* solicitud de modificación;
* intento de modificación;
* determinación posterior del estado;
* resolución del estado indeterminado;
* y devolución del estado efectivo.

Esta separación permite expresar correctamente:

`solicitud`

≠

`intento`

≠

`estado efectivo`

≠

`Resultado`.

---

### 9.7. Estado efectivo sin lifeline propia

No se creará una lifeline:

`Estado efectivo`.

El estado se expresará mediante:

* respuestas;
* guardas;
* Resultados;
* y Documentation.

La existencia de tres valores funcionalmente relevantes no convierte al estado en participante dinámico.

---

### 9.8. Trazabilidad como responsabilidad independiente

`Trazabilidad` se mantendrá como lifeline propia porque interviene dinámicamente en varios recorridos y su Resultado puede diferir del Resultado principal.

Permite representar:

* conservación de actuaciones no realizadas;
* conservación de estado indeterminado;
* actualización tras resolución posterior;
* conservación de restablecimiento realizado;
* y fallo propio de trazabilidad.

No deberá interpretarse como:

`Auditoria`

como clase técnica ni como tabla.

---

### 9.9. Comunicación como responsabilidad independiente

`Comunicación` se mantendrá separada porque:

* solo interviene condicionalmente;
* dispone de decisión propia sobre mecanismos permitidos;
* puede utilizar alternativa;
* realiza una interacción externa con `Usuario`;
* dispone de Resultado propio;
* y puede fallar sin modificar el Resultado del restablecimiento.

Su presencia permite representar explícitamente:

`Resultado de comunicación`

≠

`Resultado del restablecimiento`.

---

### 9.10. Comunicación no procedente sin mensaje artificial

Cuando:

`[comunicación no procede]`

no deberá enviarse un mensaje a:

`Comunicación`.

Tampoco deberá enviarse un mensaje al:

`Usuario`.

La ausencia de interacción es semánticamente significativa.

El Resultado:

`no procedente`

podrá conservarse documentalmente en la coordinación sin crear una interacción ficticia.

---

### 9.11. Usuario como actor secundario condicional

`Usuario` se mantendrá como actor UML porque participa externamente cuando recibe la información derivada del restablecimiento.

Su lifeline podrá permanecer sin mensajes en recorridos donde:

* la comunicación no proceda;
* no exista mecanismo permitido;
* o el intento de comunicación no alcance realmente al Usuario.

No deberá forzarse una interacción únicamente para justificar visualmente su existencia.

---

### 9.12. Combined Fragments

La estructura definitiva utilizará Combined Fragments únicamente cuando representen alternativas temporales reales.

La evaluación inicial identifica como candidatos probables:

* `alt — Identificación del Usuario`;
* `alt — Contexto administrativo`;
* `alt — Autorización efectiva`;
* `alt — Causa funcional`;
* `alt — Condiciones del restablecimiento`;
* `alt — Estado efectivo del restablecimiento`;
* un `alt` anidado para la resolución posterior del estado indeterminado;
* `alt — Procedencia de comunicación`;
* `alt — Mecanismo de comunicación`;
* `alt — Mecanismo alternativo`;
* y `alt — Resultado de comunicación`.

Las responsabilidades mantienen el alcance conceptual definido en esta ficha.

No deberá asumirse:

`Decision Node de DA-004 = Combined Fragment obligatorio`.

---

### 9.13. Posible utilización de `opt`

Podrá utilizarse `opt` cuando exista una interacción verdaderamente opcional dentro de un recorrido que por lo demás continúa igual.

Sin embargo, no deberá utilizarse `opt` para ocultar una alternativa que produzca:

* Resultado diferente;
* finalización diferente;
* incidencia;
* o cambio significativo de recorrido.

La comunicación no procedente probablemente deberá tratarse dentro de un:

`alt`

y no como simple `opt`, porque posee un Resultado funcional propio de comunicación.

---

### 9.14. Ausencia inicial de `loop`

No se identifica actualmente ningún `loop` obligatorio en `DS-005`.

Especialmente:

* el estado indeterminado no autoriza repetir el restablecimiento;
* el intento de resolución posterior no es una repetición de la modificación;
* y una nueva solicitud futura constituye otra ejecución del caso.

Por tanto, inicialmente:

`loop = no previsto`.

Solo deberá incorporarse si una fuente responsable justifica posteriormente una repetición funcional real dentro de la misma interacción.

---

### 9.15. Ausencia de `par`

No existe comportamiento funcional consolidado que exija representar concurrencia.

Las actuaciones se interpretan temporalmente mediante un orden lógico suficientemente definido.

Por tanto:

`par = no previsto`.

No deberá introducirse concurrencia únicamente porque algunas actividades pudieran ejecutarse técnicamente en paralelo.

---

### 9.16. Replies conceptuales

Podrán utilizarse replies cuando exista una respuesta directa e inequívoca a una solicitud anterior.

Son candidatos naturales:

* `Aportar identificación del Usuario`;
* `Informar resultado de autorización`;
* `Informar estado efectivo`;
* `Informar estado posteriormente determinado`;
* y determinados Resultados de trazabilidad

cuando completen directamente la solicitud correspondiente.

No todo mensaje de vuelta deberá representarse como reply.

Especialmente, una comunicación posterior producida después de otras interacciones deberá mantenerse como mensaje ordinario cuando ya no constituya respuesta directa a la solicitud inicial.

---

### 9.17. Self-messages

No se crearán self-messages únicamente para representar decisiones internas como:

* determinar causa;
* evaluar condiciones;
* determinar procedencia de comunicación;
* conservar Resultado;
* o seleccionar un recorrido

cuando dichas decisiones puedan expresarse suficientemente mediante:

* Combined Fragments;
* guardas;
* mensajes con otros participantes;
* y Documentation.

Un self-message solo deberá utilizarse si aporta información temporal real.

---

### 9.18. Resultado realizado y carácter provisional

El carácter provisional de las credenciales resultantes se mantendrá como condición funcional vinculada a:

`Restablecimiento realizado`.

No será necesario crear una lifeline:

`Credenciales provisionales`.

Tampoco será obligatorio crear un mensaje específico:

`Establecer carácter provisional`

si dicha semántica queda suficientemente representada mediante:

* Resultado;
* condición;
* Documentation;
* y comunicación al Usuario cuando proceda.

---

### 9.19. Finales no representados mediante mensaje

Un Sequence Diagram no necesita mensajes artificiales para representar los finales equivalentes a los Activity Final de `DA-004`.

Los recorridos finalizarán cuando dejen de existir interacciones temporalmente relevantes.

Se documentarán conceptualmente los estados finales:

* `Restablecimiento realizado`;
* `Restablecimiento no realizado`;
* `Estado continúa indeterminado`.

No se crearán mensajes como:

* `Finalizar como realizado`;
* `Finalizar como no realizado`;
* `Finalizar como indeterminado`.

---

### 9.20. Incidencias

No se creará inicialmente una lifeline:

`Incidencia`.

Las incidencias se representarán mediante:

* guardas;
* alternativas;
* Resultados;
* interacciones con las responsabilidades afectadas;
* y Documentation.

Solo deberá crearse un participante independiente si posteriormente se identifica una responsabilidad dinámica propia suficientemente definida.

---

### 9.21. Información sensible

Los mensajes relacionados con credenciales deberán permanecer conceptuales.

No deberán mostrar:

* valores de contraseña;
* PIN;
* secretos;
* códigos;
* tokens;
* hashes;
* claves;
* evidencias completas;
* ni otra información reutilizable.

Los mensajes deberán describir intención, no contenido sensible.

---

### 9.22. Independencia respecto de implementación

Ninguna lifeline definida en `DS-005` deberá convertirse automáticamente en:

* clase;
* controlador;
* servicio;
* repositorio;
* tabla;
* módulo;
* endpoint;
* interfaz;
* API;
* componente Laravel;
* componente Android;
* componente Java;
* ni servicio externo.

La futura arquitectura podrá:

* agrupar responsabilidades;
* dividirlas;
* asignarlas a elementos distintos;
* o adoptar denominaciones diferentes

sin invalidar el propósito conceptual de `DS-005`.

---

### 9.23. Relación con `DA-004`

`DA-004` se utilizará como fuente gráfica complementaria para mantener coherencia sobre:

* decisiones;
* alternativas;
* estado indeterminado;
* trazabilidad;
* comunicación;
* y Resultados.

No se trasladarán mecánicamente:

* particiones → lifelines;
* acciones → mensajes;
* Decision Node → Combined Fragment;
* Merge Node → mensaje;
* Control Flow → interacción;
* Activity Final → mensaje final.

La correspondencia deberá mantenerse por significado funcional.

---

### 9.24. Resultado de las decisiones de modelado

Las decisiones actuales permiten continuar con una estructura de secuencia basada en:

* 7 lifelines;
* nivel conceptual o de análisis;
* coordinación central;
* responsabilidades internas diferenciadas;
* Combined Fragments principalmente `alt`;
* ausencia inicial de `loop`;
* ausencia de `par`;
* replies conceptuales selectivos;
* ausencia de cancelación;
* ausencia de repetición automática;
* comunicación condicional;
* y separación permanente entre ambos Resultados.


---

## 10. Correspondencia con el modelo

### 10.1. Principio general

`DS-005` deberá mantener correspondencia suficiente con el modelo UML vigente sin convertir el Sequence Diagram en fuente independiente de:

* actores;
* dominio;
* arquitectura;
* requisitos;
* reglas;
* ni diseño técnico.

La aparición de un elemento dentro del Sequence Diagram no deberá otorgarle automáticamente una naturaleza que no haya sido definida por su fuente responsable.

---

### 10.2. Actores

El actor principal será:

`Administrador del Sistema`.

El actor secundario será:

`Usuario`.

Ambos deberán reutilizar los elementos UML vigentes cuando ya existan.

No deberán crearse actores específicos como:

* `Administrador que restablece`;
* `Administrador autorizado`;
* `Usuario afectado`;
* `Usuario restablecido`;
* `Usuario con credenciales provisionales`.

La diferencia funcional se expresará mediante:

* contexto;
* mensajes;
* guardas;
* Documentation;
* y comportamiento.

---

### 10.3. `Administrador del Sistema`

La representación deberá conservar que:

`Administrador del Sistema`

es el actor funcional bajo cuyo contexto se realiza la actuación.

No deberá deducirse de su mera presencia que:

* se encuentre autorizado para cualquier `Usuario`;
* toda causa sea válida;
* pueda eludir condiciones;
* ni el Resultado vaya a ser satisfactorio.

El Sequence Diagram deberá mantener visible la comprobación posterior de autorización efectiva.

---

### 10.4. `Usuario`

La representación deberá conservar que:

`Usuario`

es el afectado por el restablecimiento y destinatario de comunicación cuando corresponda.

No deberá representarse como:

* iniciador del restablecimiento administrativo;
* responsable de la autorización;
* responsable de aplicar las credenciales;
* ni ejecutor del cambio posterior dentro de `DS-005`.

El cambio posterior continuará perteneciendo a:

`CU-004 — Cambiar credenciales`.

---

### 10.5. Responsabilidades conceptuales

Las responsabilidades:

* `Restablecimiento administrativo`;
* `Autorización`;
* `Gestión de credenciales`;
* `Trazabilidad`;
* `Comunicación`

serán elementos conceptuales utilizados para analizar la colaboración temporal.

No implicarán por sí mismos que existan actualmente como:

* clases;
* componentes;
* servicios;
* módulos;
* paquetes;
* interfaces;
* controladores;
* repositorios;
* ni subsistemas.

La futura arquitectura podrá asignar estas responsabilidades de manera distinta.

---

### 10.6. Conceptos de dominio

Deberá mantenerse coherencia con los significados vigentes de:

* `Usuario`;
* identidad de acceso;
* credenciales;
* evidencias de autenticación;
* credenciales provisionales;
* autorización;
* contexto;
* causa funcional;
* estado efectivo;
* Resultado;
* trazabilidad;
* `Auditoria`;
* incidencia;
* comunicación.

La aparición de dichos conceptos no deberá convertirlos automáticamente en lifelines.

Especialmente:

`credenciales provisionales`

continuará siendo un concepto funcional, no un participante.

---

### 10.7. Requisitos

La representación deberá mantener la trazabilidad principal con:

`RF-SEG-007 — Restablecer administrativamente credenciales`.

`DS-005` no deberá:

* ampliar el requisito;
* introducir nuevas autorizaciones;
* imponer mecanismos concretos;
* ni eliminar condiciones

únicamente para simplificar el Sequence Diagram.

---

### 10.8. Reglas de negocio

La representación deberá mantener especialmente la coherencia con:

`RN-SEG-013 — Restablecimiento administrativo de credenciales`.

Deberán conservarse:

* distinción entre solicitud y restablecimiento;
* distinción entre intento y modificación efectiva;
* Resultado realizado/no realizado/indeterminado;
* tratamiento posterior del estado indeterminado;
* prohibición de repetición automática;
* carácter provisional;
* trazabilidad;
* comunicación;
* y separación entre Resultados.

---

### 10.9. Relación con `CU-005`

`CU-005 — Restablecer administrativamente credenciales`

continuará siendo la fuente funcional principal.

El Sequence Diagram podrá reorganizar visualmente la realización temporal pero no modificar:

* objetivo;
* actores;
* precondiciones;
* flujo;
* alternativas;
* excepciones;
* postcondiciones;
* requisitos;
* reglas;
* ni Resultados.

No deberá existir una correspondencia obligatoria:

`paso CU = mensaje`.

---

### 10.10. Relación con `DA-004`

`DA-004 — Restablecer administrativamente credenciales`

constituirá la principal representación gráfica funcional complementaria.

Resultará especialmente útil para contrastar:

* orden funcional;
* decisiones;
* recorridos negativos;
* estado indeterminado;
* convergencias;
* trazabilidad;
* comunicación;
* y Resultados.

Sin embargo:

`Action`

no equivale automáticamente a:

`Message`.

`Decision Node`

no equivale automáticamente a:

`Combined Fragment`.

`Activity Partition`

no equivale automáticamente a:

`Lifeline`.

`Activity Final`

no equivale automáticamente a:

`Message final`.

---

### 10.11. Relación con `DS-003`

`DS-003 — Recuperar credenciales`

podrá utilizarse como precedente metodológico para:

* gestión conceptual de credenciales;
* Resultados;
* estado efectivo;
* situaciones indeterminadas;
* trazabilidad;
* incidencias;
* replies;
* Combined Fragments;
* activaciones;
* notas;
* Documentation;
* y contraste mediante XMI.

No deberá copiarse automáticamente su comportamiento.

Recuperación autónoma y restablecimiento administrativo continúan siendo objetivos diferentes.

---

### 10.12. Relación con `DS-004`

`DS-004 — Cambiar credenciales`

constituye un precedente especialmente próximo para:

* separación de coordinación y gestión de credenciales;
* estado efectivo;
* trazabilidad;
* Combined Fragments;
* replies conceptuales;
* Documentation;
* y construcción progresiva.

Sin embargo, `DS-005` presenta diferencias esenciales:

* actor principal distinto;
* actuación sobre otro `Usuario`;
* autorización administrativa específica;
* ausencia de propuesta de nuevas credenciales por el Usuario dentro del caso;
* ausencia de acreditación de legitimidad equivalente a la utilizada para el cambio propio;
* ausencia de cancelación voluntaria;
* comunicación condicional posterior al Usuario;
* y Resultado de comunicación explícitamente independiente.

Por tanto, `DS-005` no deberá convertirse en una copia adaptada de `DS-004`.

---

### 10.13. Relación con `CU-004`

Cuando el restablecimiento resulte realizado, las credenciales o evidencias sustitutorias tendrán carácter provisional y deberán ser sustituidas posteriormente por el propio `Usuario` mediante:

`CU-004 — Cambiar credenciales`.

`DS-005` podrá:

* documentar esta consecuencia;
* comunicarla al `Usuario` cuando corresponda;
* y mantenerla como postcondición funcional.

No deberá representar dentro de su interacción:

* inicio de `CU-004`;
* propuesta de nuevas credenciales propias;
* validación de dicha propuesta;
* aplicación de cambio;
* cancelación del cambio;
* ni Resultado de `CU-004`.

---

### 10.14. Relación con `PRC-014`

Cuando la comunicación resulte procedente deberá mantenerse coherencia con:

`PRC-014 — Gestionar una comunicación`.

Esta relación no implica que:

`PRC-014`

deba aparecer como:

* lifeline;
* Combined Fragment;
* mensaje;
* ni subdiagrama

dentro de `DS-005`.

Solo deberán representarse las interacciones necesarias para comprender temporalmente el comportamiento de restablecimiento.

---

### 10.15. Seguridad y autorización

La comprobación de autorización deberá mantenerse coherente con las fuentes responsables de seguridad.

La lifeline:

`Autorización`

no convierte `DS-005` en la fuente responsable de definir:

* Roles;
* Permisos;
* asignaciones;
* jerarquías;
* condiciones de administración;
* ni mecanismos técnicos de autorización.

`DS-005` únicamente representa temporalmente la utilización de dichas decisiones cuando sean necesarias para realizar `CU-005`.

---

### 10.16. Trazabilidad y auditoría

`Trazabilidad` deberá mantenerse coherente con las reglas vigentes relativas a auditoría y registro de actuaciones relevantes.

La lifeline conceptual no deberá reinterpretarse automáticamente como:

* clase `Auditoria`;
* tabla;
* repositorio;
* log;
* fichero;
* servicio de auditoría;
* ni proveedor externo.

La representación deberá conservar especialmente que un fallo de trazabilidad no modifica por sí mismo el estado real de las credenciales.

---

### 10.17. Arquitectura

`DS-005` deberá mantenerse subordinado a:

`ARQ-000`.

No se utilizará el Sequence Diagram para decidir prematuramente:

* capas;
* componentes;
* servicios;
* interfaces;
* despliegue;
* persistencia;
* protocolos;
* ni tecnologías.

Las responsabilidades conceptuales podrán servir posteriormente como material de análisis, pero no constituyen decisiones arquitectónicas cerradas.

---

### 10.18. Nomenclatura

Deberá mantenerse coherencia con:

* `NOM-001`;
* `NOM-002`.

Especialmente deberán mantenerse:

* identificador documental;
* título;
* nombre del archivo;
* estado;
* versión;
* referencias;
* nombres UML;
* guardas;
* términos funcionales;
* y nivel de representación.

No deberán introducirse abreviaturas o nombres técnicos sin respaldo documental.

---

### 10.19. Cadena principal

La cadena principal de trazabilidad será:

`RF-SEG-007 / RN-SEG-013`

→ `CU-005 — Restablecer administrativamente credenciales`

→ `DA-004 — Restablecer administrativamente credenciales`

→ `DS-005 — Restablecer administrativamente credenciales`.

Esta cadena expresa continuidad documental.

No significa que:

`DA-004`

adquiera autoridad funcional superior a:

`CU-005`.

---

### 10.20. Correspondencia material

La cadena de correspondencia es: fuentes responsables → DS-005 como definición canónica → Sequence Diagram como representación → XMI como evidencia estructural. La presencia y el recuento actual de fragmentos están comprobados en `cursos(1).xmi`.


## 11. Criterios de validación

`DS-005 — Restablecer administrativamente credenciales`

podrá considerarse correctamente representado cuando se compruebe, como mínimo, que:

1. el diagrama se identifica inequívocamente como `DS-005 — Restablecer administrativamente credenciales`;

2. el tipo UML es `Sequence Diagram`;

3. el nivel permanece como **conceptual o de análisis**;

4. `CU-005 — Restablecer administrativamente credenciales` continúa siendo la fuente funcional principal;

5. `DA-004 — Restablecer administrativamente credenciales` se utiliza como representación complementaria sin copiarse mecánicamente;

6. se mantiene la trazabilidad con `RF-SEG-007`;

7. se mantiene la trazabilidad con `RN-SEG-013`;

8. `Administrador del Sistema` reutiliza el actor UML vigente;

9. `Usuario` reutiliza el actor UML vigente;

10. no se han creado actores especializados innecesarios;

11. `Administrador del Sistema` inicia la interacción;

12. `Usuario` no se representa como iniciador del restablecimiento administrativo;

13. la actuación se representa sobre otro `Usuario`;

14. `Restablecimiento administrativo` posee una responsabilidad conceptual de coordinación comprensible;

15. `Autorización` posee una responsabilidad dinámica diferenciada;

16. `Gestión de credenciales` posee una responsabilidad dinámica diferenciada;

17. `Trazabilidad` posee una responsabilidad dinámica diferenciada;

18. `Comunicación` posee una responsabilidad dinámica diferenciada;

19. no existe una lifeline genérica adicional `Sistema` mezclada con la descomposición conceptual completa;

20. las responsabilidades conceptuales no se presentan como clases o componentes técnicos definitivos;

21. la identidad de acceso no se convierte automáticamente en lifeline;

22. las credenciales no se convierten automáticamente en lifeline;

23. las credenciales provisionales no se convierten automáticamente en lifeline;

24. el Resultado no se convierte automáticamente en lifeline;

25. el estado efectivo no se convierte automáticamente en lifeline;

26. la causa funcional no se convierte automáticamente en lifeline;

27. la incidencia no se convierte automáticamente en lifeline;

28. `Auditoria` no se incorpora automáticamente como lifeline;

29. los mensajes expresan intención funcional;

30. los mensajes no contienen operaciones técnicas prematuras;

31. no se muestran valores sensibles de credenciales;

32. la solicitud inicial se distingue del restablecimiento realizado;

33. la identificación del `Usuario` se produce antes de una actuación efectiva sobre sus credenciales;

34. la imposibilidad de identificar inequívocamente al `Usuario` impide la modificación;

35. la comprobación del contexto administrativo se representa suficientemente;

36. contexto administrativo válido no equivale automáticamente a autorización suficiente;

37. la autorización efectiva de la actuación concreta se representa suficientemente;

38. `[no autorizado]` impide continuar hacia la modificación;

39. `[autorización no determinable]` no se interpreta como autorización suficiente;

40. `[autorización no determinable]` mantiene significado diferente de `[no autorizado]`;

41. la causa funcional se evalúa antes de una modificación efectiva;

42. una causa insuficiente impide la modificación;

43. no se introduce un catálogo cerrado de causas desde el DS;

44. las condiciones funcionales del restablecimiento se determinan antes de aplicar la modificación;

45. unas condiciones insuficientes no se rebajan artificialmente para obtener éxito;

46. el procedimiento no exige conocer la credencial anterior;

47. el procedimiento no representa consulta de la credencial anterior;

48. el procedimiento no representa revelación de la credencial anterior;

49. `Aplicar restablecimiento` representa un intento y no un Resultado satisfactorio;

50. después del intento se determina el estado efectivo;

51. el estado efectivo permite distinguir `[realizado]`;

52. el estado efectivo permite distinguir `[no realizado]`;

53. el estado efectivo permite distinguir `[indeterminado]`;

54. `[no realizado]` no genera credenciales provisionales ficticias;

55. `[no realizado]` conserva la trazabilidad correspondiente;

56. `[realizado]` conserva carácter provisional;

57. `[realizado]` conserva la trazabilidad correspondiente;

58. `[indeterminado]` no se interpreta como realizado;

59. `[indeterminado]` no se interpreta como no realizado;

60. `[indeterminado]` conserva trazabilidad;

61. el estado indeterminado recibe tratamiento de incidencia cuando corresponda;

62. el estado indeterminado permite intentar posteriormente determinar el estado efectivo;

63. intentar resolver el estado indeterminado no equivale a aplicar nuevamente el restablecimiento;

64. no existe `loop` de repetición automática del restablecimiento;

65. la resolución posterior permite `[realizado]`;

66. la resolución posterior permite `[no realizado]`;

67. la resolución posterior permite `[sigue indeterminado]`;

68. el recorrido posteriormente realizado converge funcionalmente con el tratamiento de restablecimiento realizado;

69. el recorrido posteriormente no realizado converge funcionalmente con el tratamiento de restablecimiento no realizado;

70. `[sigue indeterminado]` conserva el estado sin inventar éxito ni fracaso;

71. una interrupción anterior a cualquier posible modificación puede finalizar como no realizada;

72. una interrupción producida cuando ya puede existir modificación efectiva utiliza el tratamiento de estado indeterminado;

73. no existe cancelación voluntaria no respaldada por `CU-005`;

74. no se copia la cancelación existente en otros casos de credenciales;

75. `Trazabilidad` no modifica artificialmente el Resultado del restablecimiento;

76. un fallo de trazabilidad no equivale automáticamente a restablecimiento no realizado;

77. después de restablecimiento realizado se determina si la comunicación procede;

78. `[comunicación no procede]` no provoca un mensaje artificial a `Comunicación`;

79. `[comunicación no procede]` no provoca un mensaje artificial a `Usuario`;

80. `[comunicación no procede]` no se trata como incidencia;

81. cuando la comunicación procede se evalúa la existencia de un mecanismo permitido y adecuado;

82. un mecanismo no permitido o inadecuado no se utiliza para exponer información sensible;

83. puede considerarse un mecanismo alternativo permitido;

84. `[sin mecanismo permitido]` conserva el Resultado realizado del restablecimiento;

85. cuando existe mecanismo permitido puede representarse la comunicación al `Usuario`;

86. la comunicación no muestra información sensible reutilizable en el diagrama;

87. un intento de comunicación no equivale automáticamente a comunicación completada;

88. `[comunicación no completada]` mantiene el Resultado de comunicación correspondiente;

89. un fallo de comunicación no modifica automáticamente el Resultado del restablecimiento;

90. se conserva de forma diferenciada el Resultado de comunicación;

91. se mantiene:
    `Resultado del restablecimiento ≠ Resultado de comunicación`;

92. `Restablecimiento realizado + comunicación no realizada` puede representarse sin contradicción;

93. `Restablecimiento realizado + comunicación pendiente` puede representarse sin contradicción;

94. `Restablecimiento realizado + comunicación no confirmada` puede representarse sin contradicción;

95. `Restablecimiento realizado + comunicación no completada` puede representarse sin contradicción;

96. `Restablecimiento realizado + comunicación no procedente` puede representarse sin contradicción;

97. no se representa dentro de `DS-005` el cambio posterior mediante `CU-004`;

98. la obligación posterior de sustituir las credenciales provisionales puede documentarse sin ampliar el alcance del DS;

99. los Combined Fragments utilizados corresponden a alternativas temporales reales;

100. no se crea un Combined Fragment automáticamente por cada `Decision Node` de `DA-004`;

101. los operandos disponen de guardas funcionales comprensibles;

102. no se utilizan guardas genéricas `[sí]` y `[no]` cuando exista una condición semántica más clara;

103. los operandos que legítimamente carezcan de mensajes no contienen mensajes artificiales de relleno;

104. `opt` se utiliza únicamente cuando exista opcionalidad real;

105. `loop` no se utiliza sin repetición funcional justificada;

106. `par` no se utiliza sin concurrencia funcional justificada;

107. los replies conceptuales corresponden a respuestas directas;

108. un mensaje en dirección contraria no se convierte automáticamente en reply;

109. los self-messages, si existieran, tienen relevancia temporal real;

110. no se crean self-messages únicamente para representar decisiones internas;

111. las activaciones, cuando se utilicen, permanecen en nivel conceptual;

112. las notas UML no introducen reglas nuevas;

113. la nota relativa a intento y Resultado mantiene la separación semántica necesaria;

114. la nota relativa al estado indeterminado mantiene la prohibición de repetición automática;

115. la nota relativa a independencia de Resultados mantiene separadas comunicación y restablecimiento;

116. no se representan clases técnicas no definidas;

117. no se representan servicios Laravel;

118. no se representan controladores;

119. no se representan repositorios;

120. no se representan tablas;

121. no se representan endpoints;

122. no se representa API técnica;

123. no se representan componentes Android;

124. no se representan componentes Java;

125. no se representa proveedor de identidad sin fuente responsable;

126. no se representa proveedor concreto de comunicación sin fuente responsable;

127. no se especifica correo electrónico como mecanismo obligatorio;

128. no se especifica SMS como mecanismo obligatorio;

129. no se especifica protocolo técnico;

130. no se especifica algoritmo criptográfico;

131. no se especifica mecanismo físico de persistencia;

132. la Documentation de los participantes corresponde con sus responsabilidades;

133. la Documentation de los Combined Fragments corresponde con su semántica;

134. la Documentation de los elementos no contradice las guardas;

135. la nomenclatura es coherente con `NOM-001`;

136. la nomenclatura UML es coherente con `NOM-002`;

137. el diagrama permanece compatible con `ARQ-000`;

138. el diagrama permanece subordinado a `DS-000`;

139. la utilización de precedentes `DS-003` y `DS-004` no introduce comportamiento copiado sin respaldo;

140. la estructura mantiene coherencia funcional con `CU-005`;

141. la estructura mantiene coherencia gráfica-semántica con `DA-004`;

142. la estructura mantiene coherencia con `RF-SEG-007`;

143. la estructura mantiene coherencia con `RN-SEG-013`;

144. el orden temporal general puede comprenderse sin depender exclusivamente del documento textual;

145. las alternativas principales pueden interpretarse visualmente;

146. los anidamientos de Combined Fragments no producen ambigüedad semántica;

147. el diagrama no presenta una complejidad gráfica innecesaria producida por decisiones no justificadas;

148. las lifelines se encuentran ordenadas de forma coherente con la colaboración;

149. no existen mensajes cuya dirección contradiga la responsabilidad del participante;

150. no existen mensajes duplicados únicamente para reproducir acciones del Activity Diagram;

151. la representación visual no introduce cruces o solapamientos que impidan comprender la interacción;

152. las guardas son legibles;

153. los nombres de mensajes son legibles;

154. las notas no ocultan mensajes o Combined Fragments;

155. la estructura de Combined Fragments puede comprobarse suficientemente mediante XMI;

156. el orden y existencia de mensajes puede contrastarse mediante XMI;

157. la relación de contención de los Combined Fragments puede contrastarse mediante XMI;

158. la revisión mediante XMI se mantiene diferenciada de la revisión visual;

159. cualquier diferencia detectada entre la fuente canónica y su materialización Visual Paradigm/XMI se analiza antes de considerar consolidado el documento;

160. el diagrama puede reconstruirse razonablemente mediante la guía operativa sin tener que deducir decisiones esenciales no documentadas.

---


### 11.1. Criterios funcionales frente a criterios materiales

Algunos criterios pueden considerarse suficientemente definidos documentalmente antes de construir el diagrama.

Por ejemplo:

* fuente principal;
* nivel;
* actores;
* prohibición de cancelación;
* prohibición de repetición automática;
* Resultados funcionales;
* independencia de Resultados;
* exclusión de implementación.

Otros solo podrán comprobarse materialmente después de la construcción.

Por ejemplo:

* orden real de mensajes;
* anidamiento de Combined Fragments;
* guardas introducidas;
* tipo real de mensaje;
* Documentation;
* activaciones;
* disposición;
* legibilidad;
* y correspondencia XMI.

No deberán confundirse ambos niveles de validación.

---

## 12. Estructura de la interacción


### 12.1. Criterio estructural general

La estructura del Sequence Diagram deberá seguir el comportamiento temporal:

1. solicitud administrativa;
2. identificación del `Usuario`;
3. comprobación del contexto administrativo;
4. comprobación de autorización efectiva;
5. comprobación de causa funcional;
6. comprobación de condiciones;
7. aplicación del restablecimiento;
8. determinación del estado efectivo;
9. tratamiento diferenciado de:
    * realizado;
    * no realizado;
    * indeterminado;
10. resolución posterior del estado indeterminado cuando corresponda;
11. conservación de trazabilidad;
12. tratamiento de comunicación únicamente cuando el restablecimiento resulte realizado;
13. conservación del Resultado de comunicación;
14. finalización.

No deberá interpretarse este orden como equivalencia uno a uno con las acciones de:

`DA-004`.

El Sequence Diagram representará únicamente las interacciones y estructuras temporales necesarias.

---

### 12.2. Orden horizontal de participantes

El orden inicial de izquierda a derecha será:

`Administrador del Sistema`

→ `Restablecimiento administrativo`

→ `Autorización`

→ `Gestión de credenciales`

→ `Trazabilidad`

→ `Comunicación`

→ `Usuario`.

Por tanto:

| Posición | Participante |
|---------:|--------------|
| 1 | `Administrador del Sistema` |
| 2 | `Restablecimiento administrativo` |
| 3 | `Autorización` |
| 4 | `Gestión de credenciales` |
| 5 | `Trazabilidad` |
| 6 | `Comunicación` |
| 7 | `Usuario` |

Este orden deberá utilizarse inicialmente en Visual Paradigm 17.

Podrá realizarse un ajuste menor de separación horizontal durante la revisión visual, pero no deberá alterarse la lógica general sin una razón de legibilidad suficientemente clara.

---

### 12.3. Justificación del orden horizontal

`Administrador del Sistema`

se situará en el extremo izquierdo porque inicia la interacción.

`Restablecimiento administrativo`

se situará inmediatamente a su derecha porque constituye la responsabilidad central de coordinación y será origen o destino de una gran parte de los mensajes.

`Autorización`

se situará junto a la coordinación porque interviene principalmente en la fase inicial.

`Gestión de credenciales`

ocupará la zona central porque concentra:

* aplicación;
* estado efectivo;
* y resolución del estado indeterminado.

`Trazabilidad`

se situará después de `Gestión de credenciales` porque recibe interacciones procedentes de diferentes Resultados.

`Comunicación`

se situará a continuación porque interviene después de un restablecimiento realizado.

`Usuario`

se situará en el extremo derecho porque su participación dentro de `DS-005` se concentra en la comunicación final cuando esta resulte procedente.

El orden expresa:

**disposición de lectura**,

no:

**dependencia arquitectónica**.

---


### 12.4. Identificación de Combined Fragments

Los Combined Fragments se identificarán mediante:

* operador UML;
* nombre funcional;
* guardas de los operandos.

No se utilizarán identificadores auxiliares:

`F1`

`F2`

`Fn`

como mecanismo principal de referencia.

Se utilizarán denominaciones como:

`alt — Identificación del Usuario`

`alt — Estado efectivo del restablecimiento`

`alt — Procedencia de comunicación`.

---

### 12.5. Operadores que se utilizarán

La estructura utiliza:

* `alt`;
* `opt`.

No se utilizarán inicialmente:

* `loop`;
* `par`;
* `break`;
* `critical`;
* `neg`;
* `assert`;
* ni otros operadores.

La ausencia de:

`loop`

es deliberada.

En particular:

`Intentar resolver estado indeterminado`

no constituye repetición del restablecimiento.

La ausencia de:

`par`

también es deliberada porque no existe concurrencia funcional consolidada.

La ausencia de:

`break`

permite mantener la representación mediante alternativas funcionales explícitas sin introducir un operador adicional cuya utilización no ha resultado necesaria para comprender el comportamiento.

---

### 12.6. Inventario funcional definitivo de Combined Fragments

La estructura utiliza los siguientes **once tipos funcionales** de Combined Fragment:

1. `opt — Identificación adicional`;
2. `alt — Identificación del Usuario`;
3. `alt — Contexto administrativo`;
4. `alt — Autorización efectiva`;
5. `alt — Causa funcional`;
6. `alt — Condiciones del restablecimiento`;
7. `alt — Estado efectivo del restablecimiento`;
8. `alt — Resolución del estado indeterminado`;
9. `alt — Procedencia de comunicación`;
10. `alt — Mecanismo de comunicación`;
11. `alt — Resultado de comunicación`.

La estructura utiliza dieciséis instancias porque el tratamiento de comunicación aparece en dos recorridos diferentes:

* restablecimiento determinado directamente como realizado;
* restablecimiento determinado posteriormente como realizado después de un estado inicialmente indeterminado.

Por tanto, se utilizan:

**once tipos funcionales**

y:

**dieciséis instancias estructurales**.

La diferencia se debe a la repetición intencionada de:

* `alt — Procedencia de comunicación`, con dos instancias;
* `alt — Mecanismo de comunicación`, con dos instancias;
* `alt — Resultado de comunicación`, con cuatro instancias.

Esta repetición estructural es deliberada.

Evita permitir que recorridos:

* no realizados;
* o todavía indeterminados

alcancen artificialmente la comunicación común situada fuera de su Resultado correspondiente.

---

### 12.7. `opt — Identificación adicional`

Antes de decidir si el `Usuario` ha podido identificarse suficientemente podrá existir una interacción adicional con:

`Administrador del Sistema`.

Se utilizará:

**Operador:**

`opt`

**Nombre funcional:**

`Identificación adicional`

**Guarda:**

`[identificación adicional requerida]`

Su finalidad será contener, cuando resulte necesario:

`Restablecimiento administrativo → Administrador del Sistema: Solicitar identificación del Usuario`

`Administrador del Sistema --→ Restablecimiento administrativo: Aportar identificación del Usuario`

Este fragmento no implica que toda solicitud requiera una segunda interacción con el actor.

Cuando la solicitud inicial aporte información suficiente, el fragmento opcional no se ejecutará.

---

### 12.8. `alt — Identificación del Usuario`

Después de:

`opt — Identificación adicional`

se utilizará:

**Operador:**

`alt`

**Nombre funcional:**

`Identificación del Usuario`

**Operandos:**

* `[Usuario no identificado]`;
* `[Usuario identificado]`.

#### `[Usuario no identificado]`

Este operando contendrá únicamente el tratamiento necesario para:

* conservar la trazabilidad correspondiente;
* mantener:
  `Restablecimiento no realizado`;
* y finalizar este recorrido.

No deberá contener mensajes hacia:

* `Autorización`;
* `Gestión de credenciales`;
* `Comunicación`;
* ni `Usuario`.

#### `[Usuario identificado]`

Este operando contendrá:

`alt — Contexto administrativo`

y todo el comportamiento posterior que dependa de una identificación suficientemente determinada.

Por tanto:

`alt — Contexto administrativo`

será hijo estructural del operando:

`[Usuario identificado]`.

---

### 12.9. `alt — Contexto administrativo`

Dentro de:

`alt — Identificación del Usuario → [Usuario identificado]`

se creará:

**Operador:**

`alt`

**Nombre funcional:**

`Contexto administrativo`

Antes o al inicio de su tratamiento deberá producirse la interacción necesaria con:

`Autorización`

para comprobar el contexto administrativo.

**Operandos:**

* `[contexto administrativo no válido]`;
* `[contexto administrativo válido]`.

#### `[contexto administrativo no válido]`

Contendrá:

* trazabilidad de la actuación no realizada;
* Resultado:
  `Restablecimiento no realizado`.

No deberá continuar hacia comprobación de autorización efectiva.

#### `[contexto administrativo válido]`

Contendrá:

`alt — Autorización efectiva`.

Por tanto:

`alt — Autorización efectiva`

será hijo estructural de:

`[contexto administrativo válido]`.

---

### 12.10. `alt — Autorización efectiva`

Dentro de:

`alt — Contexto administrativo → [contexto administrativo válido]`

se creará:

**Operador:**

`alt`

**Nombre funcional:**

`Autorización efectiva`

La comprobación deberá permitir obtener previamente o dentro de esta estructura el Resultado correspondiente desde:

`Autorización`.

**Operandos:**

* `[no autorizado]`;
* `[autorización no determinable]`;
* `[autorizado]`.

#### `[no autorizado]`

Contendrá:

* conservación de trazabilidad;
* Resultado:
  `Restablecimiento no realizado`.

No deberá contener una solicitud de aplicación de credenciales.

#### `[autorización no determinable]`

Contendrá:

* conservación de trazabilidad disponible;
* tratamiento conceptual de la incidencia mediante Documentation y comportamiento disponible;
* Resultado sin restablecimiento realizado.

No deberá presumirse autorización.

Este operando conserva significado diferente de:

`[no autorizado]`.

Aunque ambos recorridos no alcancen la modificación, no representan la misma situación.

#### `[autorizado]`

Contendrá:

`alt — Causa funcional`.

---

### 12.11. `alt — Causa funcional`

Dentro de:

`alt — Autorización efectiva → [autorizado]`

se creará:

**Operador:**

`alt`

**Nombre funcional:**

`Causa funcional`

**Operandos:**

* `[causa insuficiente o no aplicable]`;
* `[causa suficiente]`.

No será necesario crear un mensaje artificial para:

`Determinar causa funcional`

cuando su evaluación permanezca como responsabilidad interna de:

`Restablecimiento administrativo`.

#### `[causa insuficiente o no aplicable]`

Contendrá:

* conservación de trazabilidad;
* Resultado:
  `Restablecimiento no realizado`.

#### `[causa suficiente]`

Contendrá:

`alt — Condiciones del restablecimiento`.

---

### 12.12. `alt — Condiciones del restablecimiento`

Dentro de:

`alt — Causa funcional → [causa suficiente]`

se creará:

**Operador:**

`alt`

**Nombre funcional:**

`Condiciones del restablecimiento`

**Operandos:**

* `[restablecimiento no permitido por las condiciones]`;
* `[restablecimiento permitido]`.

No será obligatorio crear un self-message:

`Determinar condiciones`.

#### `[restablecimiento no permitido por las condiciones]`

Contendrá:

* conservación del Resultado correspondiente;
* trazabilidad;
* y, únicamente cuando esté justificado, tratamiento de incidencia.

El Resultado será:

`Restablecimiento no realizado`.

#### `[restablecimiento permitido]`

Contendrá el inicio de la modificación efectiva:

`Restablecimiento administrativo → Gestión de credenciales: Aplicar restablecimiento`

seguido de:

`Restablecimiento administrativo → Gestión de credenciales: Determinar estado efectivo`

y el Resultado correspondiente desde:

`Gestión de credenciales`.

Después contendrá:

`alt — Estado efectivo del restablecimiento`.

---

### 12.13. `alt — Estado efectivo del restablecimiento`

Dentro de:

`alt — Condiciones del restablecimiento → [restablecimiento permitido]`

se creará:

**Operador:**

`alt`

**Nombre funcional:**

`Estado efectivo del restablecimiento`

**Operandos:**

* `[realizado]`;
* `[no realizado]`;
* `[indeterminado]`.

Este será uno de los principales Combined Fragments del diagrama.

---

### 12.14. Operando `[realizado]`

Dentro de:

`alt — Estado efectivo del restablecimiento → [realizado]`

se representará el tratamiento correspondiente a:

`Restablecimiento realizado`.

El recorrido deberá incluir:

1. conservación conceptual del carácter provisional;
2. interacción con:
   `Trazabilidad`;
3. tratamiento de comunicación.

No será necesario introducir un mensaje:

`Establecer carácter provisional`

si el significado queda suficientemente conservado mediante:

* Documentation;
* Resultados;
* notas;
* y comunicación posterior.

Después de la trazabilidad se incorporará la **primera instancia** de:

`alt — Procedencia de comunicación`.

---

### 12.15. Operando `[no realizado]`

Dentro de:

`alt — Estado efectivo del restablecimiento → [no realizado]`

se representará:

`Restablecimiento administrativo → Trazabilidad: Conservar trazabilidad de restablecimiento no realizado`

y, cuando resulte útil:

`Trazabilidad --→ Restablecimiento administrativo: Informar resultado de trazabilidad`.

El recorrido terminará dentro de este operando.

No deberá alcanzar:

* comunicación;
* `Usuario`;
* ni ningún tratamiento reservado a credenciales provisionales efectivamente establecidas.

---

### 12.16. Operando `[indeterminado]`

Dentro de:

`alt — Estado efectivo del restablecimiento → [indeterminado]`

se representará:

1. conservación de trazabilidad;
2. tratamiento conceptual de la incidencia;
3. intento posterior de resolución.

Conceptualmente:

`Restablecimiento administrativo → Trazabilidad: Conservar trazabilidad de estado indeterminado`

seguido posteriormente de:

`Restablecimiento administrativo → Gestión de credenciales: Intentar resolver estado indeterminado`.

No se repetirá:

`Aplicar restablecimiento`.

Después se obtendrá:

`Informar estado posteriormente determinado`

y se incorporará:

`alt — Resolución del estado indeterminado`.

---

### 12.17. `alt — Resolución del estado indeterminado`

Dentro de:

`alt — Estado efectivo del restablecimiento → [indeterminado]`

se creará:

**Operador:**

`alt`

**Nombre funcional:**

`Resolución del estado indeterminado`

**Operandos:**

* `[realizado]`;
* `[no realizado]`;
* `[sigue indeterminado]`.

Este Combined Fragment representa exclusivamente:

**determinación posterior del estado**,

no:

**repetición de la modificación**.

---

### 12.18. Resolución posterior `[realizado]`

Dentro de:

`alt — Resolución del estado indeterminado → [realizado]`

se deberá:

* conservar la evolución real del Resultado;
* reconocer el carácter provisional;
* actualizar o completar la trazabilidad correspondiente;
* y continuar hacia comunicación.

Este operando contendrá la **segunda instancia** de:

`alt — Procedencia de comunicación`.

La repetición de la estructura de comunicación es deliberada.

No deberá extraerse dicha comunicación fuera de:

`alt — Estado efectivo del restablecimiento`

porque ello permitiría que recorridos:

* `[no realizado]`;
* o `[sigue indeterminado]`

alcanzaran artificialmente mensajes que no les corresponden.

---

### 12.19. Resolución posterior `[no realizado]`

Dentro de:

`alt — Resolución del estado indeterminado → [no realizado]`

se representará:

`Restablecimiento administrativo → Trazabilidad: Actualizar trazabilidad como restablecimiento no realizado`

o una denominación funcional equivalente que se mantenga exactamente en la guía definitiva.

El Resultado será:

`Restablecimiento no realizado`.

El recorrido finalizará dentro del operando.

No alcanzará la comunicación.

---

### 12.20. Resolución posterior `[sigue indeterminado]`

Dentro de:

`alt — Resolución del estado indeterminado → [sigue indeterminado]`

deberá conservarse:

`Estado continúa indeterminado`.

Podrá incorporarse la trazabilidad adicional necesaria.

El recorrido finalizará sin:

* éxito artificial;
* fracaso artificial;
* repetición de modificación;
* comunicación de restablecimiento realizado;
* ni creación conceptual de nuevas credenciales provisionales confirmadas.

---

### 12.21. Nota estructural sobre repetición automática

Junto al recorrido:

`[indeterminado]`

deberá reservarse espacio para una nota UML con contenido equivalente a:

`Mientras exista posibilidad de que el intento previo haya modificado efectivamente las credenciales, el restablecimiento no deberá repetirse automáticamente.`

La nota deberá asociarse visualmente al tratamiento del estado indeterminado.

No deberá quedar situada de forma que parezca referirse únicamente a:

`Trazabilidad`

o únicamente al:

`Usuario`.

---

### 12.22. `alt — Procedencia de comunicación`

Se utilizarán dos instancias estructurales de:

**Operador:**

`alt`

**Nombre funcional:**

`Procedencia de comunicación`.

La primera aparecerá dentro de:

`alt — Estado efectivo del restablecimiento → [realizado]`.

La segunda aparecerá dentro de:

`alt — Resolución del estado indeterminado → [realizado]`.

Ambas utilizarán exactamente los mismos operandos:

* `[comunicación no procede]`;
* `[comunicación procede]`.

La duplicación deberá mantener:

* mismo operador;
* mismo nombre funcional;
* mismas guardas;
* misma Documentation;
* y mismo significado.

---

### 12.23. Operando `[comunicación no procede]`

Dentro de cada:

`alt — Procedencia de comunicación`

el operando:

`[comunicación no procede]`

no contendrá mensajes hacia:

* `Comunicación`;
* ni `Usuario`.

No contendrá:

`Tratar incidencia de comunicación`.

Su significado será conservar:

`Resultado de comunicación = no procedente`.

El operando podrá permanecer sin mensajes si la semántica queda suficientemente expresada mediante:

* guarda;
* Documentation;
* y nota o Resultado conceptual correspondiente.

No deberán añadirse mensajes de relleno.

---

### 12.24. Operando `[comunicación procede]`

Dentro de:

`alt — Procedencia de comunicación → [comunicación procede]`

se creará:

`alt — Mecanismo de comunicación`.

Este fragmento representará conjuntamente la determinación de:

* mecanismo inicialmente permitido y adecuado;
* mecanismo alternativo permitido;
* ausencia de cualquier mecanismo permitido.

No será necesario reproducir mediante dos Combined Fragments separados las dos decisiones existentes en:

`DA-004`.

La simplificación conserva el significado temporal relevante y evita un anidamiento innecesario.

---

### 12.25. `alt — Mecanismo de comunicación`

Dentro de cada:

`alt — Procedencia de comunicación → [comunicación procede]`

se creará:

**Operador:**

`alt`

**Nombre funcional:**

`Mecanismo de comunicación`

**Operandos:**

* `[mecanismo permitido y adecuado]`;
* `[mecanismo alternativo disponible]`;
* `[sin mecanismo permitido]`.

La existencia de tres operandos permite representar el Resultado funcional de la selección del mecanismo sin introducir:

`alt — Mecanismo inicial`

dentro de:

`alt — Mecanismo alternativo`.

La distinción funcional entre mecanismo inicial y alternativo se mantiene mediante las guardas.

---

### 12.26. Operando `[mecanismo permitido y adecuado]`

Dentro de:

`alt — Mecanismo de comunicación → [mecanismo permitido y adecuado]`

se representará:

`Comunicación → Usuario: Comunicar restablecimiento`

precedido cuando corresponda por una interacción de coordinación como:

`Restablecimiento administrativo → Comunicación: Gestionar comunicación de restablecimiento`.

Después se creará:

`alt — Resultado de comunicación`.

---

### 12.27. Operando `[mecanismo alternativo disponible]`

Dentro de:

`alt — Mecanismo de comunicación → [mecanismo alternativo disponible]`

se representará igualmente la comunicación mediante:

`Comunicación → Usuario: Comunicar restablecimiento`.

La utilización de un mecanismo alternativo:

* no modifica el Resultado del restablecimiento;
* no exige una lifeline distinta;
* no exige un proveedor externo;
* y no cambia el contenido funcional esencial del mensaje.

Después se creará otra instancia correspondiente de:

`alt — Resultado de comunicación`.

Dentro de cada instancia de:

`alt — Mecanismo de comunicación`

podrá ser necesario repetir estructuralmente:

`alt — Resultado de comunicación`

en los dos operandos capaces de intentar la comunicación.

Durante la construcción se preferirá esta repetición estructural correcta antes que extraer el Resultado de comunicación a un punto donde pudiera ser alcanzado por:

`[sin mecanismo permitido]`

como si hubiera existido un intento de entrega.

---

### 12.28. Operando `[sin mecanismo permitido]`

Dentro de:

`alt — Mecanismo de comunicación → [sin mecanismo permitido]`

no deberá enviarse:

`Comunicar restablecimiento`.

No deberá enviarse ningún mensaje artificial al:

`Usuario`.

El recorrido conservará:

* `Restablecimiento realizado`;
* Resultado de comunicación no satisfactorio o pendiente conforme a las fuentes;
* y tratamiento de incidencia cuando corresponda.

No deberá utilizarse un mecanismo inseguro únicamente para producir un recorrido visualmente satisfactorio.

---

### 12.29. `alt — Resultado de comunicación`

Después de un intento real de:

`Comunicar restablecimiento`

se utilizará:

**Operador:**

`alt`

**Nombre funcional:**

`Resultado de comunicación`

**Operandos:**

* `[comunicación completada]`;
* `[comunicación no completada]`.

Este Combined Fragment solo deberá existir donde realmente se haya producido un intento de comunicación.

No deberá aparecer en:

* `[comunicación no procede]`;
* `[sin mecanismo permitido]`

como si hubiera existido una entrega que nunca se intentó.

---

### 12.30. Operando `[comunicación completada]`

Dentro de:

`alt — Resultado de comunicación → [comunicación completada]`

la recepción por el:

`Usuario`

quedará representada mediante el mensaje:

`Comunicación → Usuario: Comunicar restablecimiento`

que precede al fragmento o queda estructuralmente asociado al intento correspondiente.

Solo se incorporará un reply como:

`Usuario --→ Comunicación: Confirmar recepción`

si durante la revisión de mensajes se determina que existe una confirmación funcional suficientemente respaldada.

No deberá inventarse una confirmación universal.

El Resultado de comunicación será compatible con:

`comunicación realizada`.

---

### 12.31. Operando `[comunicación no completada]`

Dentro de:

`alt — Resultado de comunicación → [comunicación no completada]`

se conservará:

* Resultado real de comunicación;
* tratamiento de incidencia correspondiente;
* y Resultado:
  `Restablecimiento realizado`.

No deberá existir un mensaje ficticio de recepción por parte del:

`Usuario`.

El Resultado de comunicación podrá quedar como:

* no realizada;
* no completada;
* pendiente;
* no confirmada;
* o el que corresponda conforme a las fuentes vigentes.

---

### 12.32. Número de instancias de `alt — Resultado de comunicación`

La estructura vigente contiene cuatro instancias de `alt — Resultado de comunicación`, comprobadas en `cursos(1).xmi`:

* mecanismo inicial permitido en realizado directo;
* mecanismo alternativo en realizado directo;
* mecanismo inicial permitido en realizado tras indeterminado;
* mecanismo alternativo en realizado tras indeterminado.

El inventario total es de once tipos funcionales y dieciséis instancias estructurales de Combined Fragment. La repetición mantiene separados los recorridos de comunicación y evita que los resultados no realizados o indeterminados alcancen mensajes propios del restablecimiento realizado.

---

### 12.33. Ajuste del inventario estructural

Se distingue entre:

**tipo funcional de Combined Fragment**

y:

**instancia estructural concreta**.

Un mismo tipo funcional podrá aparecer varias veces cuando distintas ramas no puedan converger correctamente antes de dicho fragmento.

Por tanto:

`mismo significado funcional`

no implica:

`misma instancia UML`.

La revisión XMI deberá utilizarse para confirmar el número y la pertenencia real de las instancias finalmente creadas.

---

### 12.34. Jerarquía estructural general

La jerarquía conceptual será:

    opt — Identificación adicional
        [identificación adicional requerida]
            Solicitar identificación del Usuario
            Aportar identificación del Usuario

    alt — Identificación del Usuario
        [Usuario no identificado]
            Trazabilidad
            Restablecimiento no realizado

        [Usuario identificado]

            alt — Contexto administrativo
                [contexto administrativo no válido]
                    Trazabilidad
                    Restablecimiento no realizado

                [contexto administrativo válido]

                    alt — Autorización efectiva
                        [no autorizado]
                            Trazabilidad
                            Restablecimiento no realizado

                        [autorización no determinable]
                            Trazabilidad
                            Incidencia conceptual
                            Sin restablecimiento realizado

                        [autorizado]

                            alt — Causa funcional
                                [causa insuficiente o no aplicable]
                                    Trazabilidad
                                    Restablecimiento no realizado

                                [causa suficiente]

                                    alt — Condiciones del restablecimiento
                                        [restablecimiento no permitido por las condiciones]
                                            Trazabilidad
                                            Restablecimiento no realizado

                                        [restablecimiento permitido]
                                            Aplicar restablecimiento
                                            Determinar estado efectivo

                                            alt — Estado efectivo del restablecimiento
                                                [no realizado]
                                                    Trazabilidad
                                                    Restablecimiento no realizado

                                                [realizado]
                                                    Carácter provisional
                                                    Trazabilidad

                                                    alt — Procedencia de comunicación
                                                        [comunicación no procede]
                                                            Resultado de comunicación no procedente

                                                        [comunicación procede]

                                                            alt — Mecanismo de comunicación
                                                                [mecanismo permitido y adecuado]
                                                                    Comunicar restablecimiento

                                                                    alt — Resultado de comunicación
                                                                        [comunicación completada]
                                                                        [comunicación no completada]

                                                                [mecanismo alternativo disponible]
                                                                    Comunicar restablecimiento

                                                                    alt — Resultado de comunicación
                                                                        [comunicación completada]
                                                                        [comunicación no completada]

                                                                [sin mecanismo permitido]
                                                                    Incidencia de comunicación
                                                                    Resultado de comunicación correspondiente

                                                [indeterminado]
                                                    Trazabilidad
                                                    Incidencia conceptual
                                                    Intentar resolver estado indeterminado

                                                    alt — Resolución del estado indeterminado
                                                        [no realizado]
                                                            Actualizar trazabilidad
                                                            Restablecimiento no realizado

                                                        [sigue indeterminado]
                                                            Conservar trazabilidad
                                                            Estado continúa indeterminado

                                                        [realizado]
                                                            Carácter provisional
                                                            Actualizar trazabilidad

                                                            alt — Procedencia de comunicación
                                                                [comunicación no procede]
                                                                    Resultado de comunicación no procedente

                                                                [comunicación procede]

                                                                    alt — Mecanismo de comunicación
                                                                        [mecanismo permitido y adecuado]
                                                                            Comunicar restablecimiento

                                                                            alt — Resultado de comunicación
                                                                                [comunicación completada]
                                                                                [comunicación no completada]

                                                                        [mecanismo alternativo disponible]
                                                                            Comunicar restablecimiento

                                                                            alt — Resultado de comunicación
                                                                                [comunicación completada]
                                                                                [comunicación no completada]

                                                                        [sin mecanismo permitido]
                                                                            Incidencia de comunicación
                                                                            Resultado de comunicación correspondiente

Esta estructura deberá interpretarse como:

**jerarquía UML prevista**,

no como código ni pseudocódigo ejecutable.

---

### 12.35. Profundidad de anidamiento

La parte de validaciones previas presenta un anidamiento deliberado:

`Identificación`

→ `Contexto`

→ `Autorización`

→ `Causa`

→ `Condiciones`

→ `Estado efectivo`.

La profundidad no procede de una traducción automática de `DA-004`.

Se conserva porque cada resultado negativo:

* impide acceder a determinadas interacciones posteriores;
* conduce a un Resultado propio de actuación no realizada;
* y no debe converger artificialmente con el recorrido positivo antes de tiempo.

Durante la revisión visual deberá comprobarse que esta profundidad sigue siendo legible.

No deberá eliminarse una condición funcional únicamente para reducir el número visual de marcos.

---

### 12.36. Alternativas con operandos sin mensajes

Algunos operandos podrán quedar legítimamente sin mensajes propios cuando la condición represente un Resultado o ausencia de interacción.

El caso más claro será:

`[comunicación no procede]`.

También podrán existir otros operandos donde la semántica quede suficientemente expresada mediante:

* guarda;
* Documentation;
* Resultado;
* y final natural del recorrido.

No deberán añadirse mensajes como:

* `No comunicar`;
* `Finalizar`;
* `No continuar`;
* `Mantener resultado`;
* `No hacer nada`

únicamente para evitar un operando visualmente vacío.

---

### 12.37. Trazabilidad repetida

`Trazabilidad` aparecerá en múltiples ramas.

Esto no constituye duplicación accidental.

La trazabilidad deberá conservar el significado específico de:

* actuación detenida antes de modificación;
* restablecimiento no realizado;
* estado indeterminado;
* resolución posterior;
* restablecimiento realizado.

Los mensajes podrán utilizar denominaciones diferentes cuando el significado lo requiera.

No se intentará obligatoriamente converger toda la trazabilidad en una única interacción común si ello permite que recorridos funcionalmente diferentes alcancen mensajes incorrectos.

---

### 12.38. Fallo de trazabilidad

No se creará inicialmente un Combined Fragment específico:

`alt — Resultado de trazabilidad`

después de cada interacción con:

`Trazabilidad`.

Esta decisión evita multiplicar artificialmente el número de fragmentos.

El hecho de que un fallo de trazabilidad no modifique automáticamente el estado de las credenciales deberá conservarse mediante:

* Documentation;
* notas cuando corresponda;
* y tratamiento de incidencia.

Si durante la construcción se demuestra que una alternativa temporal explícita resulta imprescindible para comprender un recorrido concreto, deberá revisarse primero esta planificación.

---

### 12.39. Incidencias

No existirá una lifeline:

`Incidencia`.

Tampoco se creará un Combined Fragment genérico:

`alt — Incidencia`

que envuelva todo el diagrama.

Las incidencias aparecerán asociadas al recorrido funcional que las origina, especialmente:

* autorización no determinable;
* estado indeterminado;
* fallo de trazabilidad;
* ausencia de mecanismo de comunicación;
* comunicación no completada;
* interrupción después de posible modificación.

Su representación se realizará mediante:

* guardas;
* Documentation;
* notas;
* mensajes existentes;
* y Resultados.

---

### 12.40. Interrupciones

Las interrupciones no se representarán inicialmente mediante un Combined Fragment universal:

`alt — Interrupción`.

El significado relevante se incorporará en función del punto temporal donde ocurra.

Si ocurre antes de cualquier posible modificación:

`Restablecimiento no realizado`.

Si ocurre después de un punto donde puede existir modificación:

`Resultado inicialmente indeterminado`.

La estructura principal de estado efectivo deberá permitir absorber semánticamente estas situaciones sin duplicar todo el diagrama.

---

### 12.41. Comunicación y repetición estructural

La comunicación aparece únicamente después de:

`Restablecimiento realizado`.

Existen dos formas de alcanzar ese Resultado:

* directamente;
* después de resolver un estado indeterminado.

Como el Sequence Diagram no dispone de un `Merge Node` equivalente al Activity Diagram, la representación podrá requerir repetir estructuralmente la rama de comunicación.

Esta repetición es preferible a permitir que:

* `Restablecimiento no realizado`;
* o `Estado continúa indeterminado`

alcancen mensajes de comunicación propios de un restablecimiento realizado.

Por tanto:

**repetición estructural correcta > convergencia temporal incorrecta**.

---

### 12.42. Ausencia de `Merge Node`

No deberán intentarse trasladar los:

`Merge Node`

de `DA-004` al Sequence Diagram.

Los Sequence Diagram expresarán la convergencia mediante:

* finalización del Combined Fragment;
* continuación común cuando todos los operandos puedan alcanzarla legítimamente;
* o repetición estructural cuando no exista una convergencia común válida.

No se crearán mensajes ni participantes artificiales para representar un Merge.

---

### 12.43. Zonas verticales del diagrama

La disposición vertical general deberá reservar las siguientes zonas funcionales.

#### Zona 1 — Inicio

Contendrá:

* cabeceras de lifeline;
* solicitud inicial;
* `opt — Identificación adicional`.

Deberá mantenerse relativamente compacta.

#### Zona 2 — Validaciones previas

Contendrá:

* `alt — Identificación del Usuario`;
* `alt — Contexto administrativo`;
* `alt — Autorización efectiva`;
* `alt — Causa funcional`;
* `alt — Condiciones del restablecimiento`.

Será una zona estructuralmente profunda.

Deberá reservarse suficiente altura para que:

* guardas;
* nombres de fragmentos;
* y mensajes de trazabilidad

no se solapen.

#### Zona 3 — Aplicación

Contendrá:

* `Aplicar restablecimiento`;
* `Determinar estado efectivo`;
* Resultado de estado;
* inicio de:
  `alt — Estado efectivo del restablecimiento`.

#### Zona 4 — Resultados del restablecimiento

Contendrá los operandos:

* `[no realizado]`;
* `[realizado]`;
* `[indeterminado]`.

Deberá ser una de las zonas de mayor altura.

#### Zona 5 — Resolución del estado indeterminado

Dentro del operando correspondiente contendrá:

* trazabilidad;
* incidencia;
* intento de resolución;
* `alt — Resolución del estado indeterminado`.

#### Zona 6 — Comunicación

Aparecerá dentro de cada recorrido realizado.

Contendrá:

* `alt — Procedencia de comunicación`;
* `alt — Mecanismo de comunicación`;
* `alt — Resultado de comunicación`;
* mensajes hacia `Usuario`.

#### Zona 7 — Finalización

La parte inferior deberá dejar suficiente espacio para:

* final natural de los operandos;
* notas;
* y cierre visual de Combined Fragments.

No deberá añadirse un mensaje artificial de finalización.

---

### 12.44. Distribución vertical de guardas

Las guardas deberán situarse de forma que pueda distinguirse inmediatamente qué operando representan.

Deberán evitarse:

* guardas superpuestas;
* guardas demasiado próximas a mensajes;
* guardas cortadas por límites de otros fragmentos;
* y texto colocado fuera del operando al que pertenece.

Cuando existan fragmentos profundamente anidados deberá priorizarse:

* altura adicional;
* separación vertical;
* y alineación

antes que comprimir artificialmente el diagrama.

---

### 12.45. Extensión horizontal de Combined Fragments

Cada Combined Fragment deberá abarcar únicamente las lifelines necesarias para comprender las interacciones contenidas.

No obstante, cuando Visual Paradigm 17 o la jerarquía de anidamiento requieran una cobertura más amplia para mantener legibilidad y pertenencia estructural, podrá extenderse el fragmento.

Como criterio inicial:

* `opt — Identificación adicional` deberá abarcar principalmente:
    * `Administrador del Sistema`;
    * `Restablecimiento administrativo`;

* `alt — Identificación del Usuario` deberá abarcar desde:
    * `Administrador del Sistema`
      hasta, cuando resulte necesario por los contenidos anidados:
    * `Usuario`;

* los fragmentos de validación deberán abarcar las lifelines necesarias para contener correctamente sus fragmentos hijos;

* `alt — Estado efectivo del restablecimiento` deberá abarcar al menos:
    * `Restablecimiento administrativo`;
    * `Gestión de credenciales`;
    * `Trazabilidad`;
    * `Comunicación`;
    * `Usuario`,
      cuando deba contener toda la estructura posterior;

* `alt — Resolución del estado indeterminado` deberá abarcar principalmente:
    * `Restablecimiento administrativo`;
    * `Gestión de credenciales`;
    * `Trazabilidad`;
    * `Comunicación`;
    * `Usuario`;

* `alt — Procedencia de comunicación` deberá abarcar:
    * `Restablecimiento administrativo`;
    * `Comunicación`;
    * `Usuario`;

* `alt — Mecanismo de comunicación` deberá abarcar:
    * `Restablecimiento administrativo`;
    * `Comunicación`;
    * `Usuario`;

* `alt — Resultado de comunicación` deberá abarcar principalmente:
    * `Comunicación`;
    * `Usuario`,
      y podrá incluir:
    * `Restablecimiento administrativo`
      cuando sea necesario para representar el Resultado comunicado a la coordinación.

La cobertura final deberá comprobarse visualmente.

---

### 12.46. Cobertura de fragmentos padre

Un Combined Fragment padre deberá abarcar horizontal y verticalmente a todos sus fragmentos hijos.

No deberá existir una situación en la que:

* visualmente un hijo parezca contenido;
* pero estructuralmente pertenezca al diagrama exterior.

Durante la construcción deberá comprobarse especialmente la pertenencia de:

`Contexto administrativo`

dentro de:

`Identificación del Usuario → [Usuario identificado]`;

`Autorización efectiva`

dentro de:

`Contexto administrativo → [contexto administrativo válido]`;

`Causa funcional`

dentro de:

`Autorización efectiva → [autorizado]`;

`Condiciones del restablecimiento`

dentro de:

`Causa funcional → [causa suficiente]`;

`Estado efectivo del restablecimiento`

dentro de:

`Condiciones del restablecimiento → [restablecimiento permitido]`;

`Resolución del estado indeterminado`

dentro de:

`Estado efectivo del restablecimiento → [indeterminado]`;

y todos los fragmentos de comunicación dentro de los recorridos:

`[realizado]`.

---


### 12.47. Activaciones

Las activaciones se incorporarán después de disponer de:

* Combined Fragments estables;
* mensajes estables;
* replies clasificados.

Inicialmente deberán priorizarse especialmente las lifelines:

* `Restablecimiento administrativo`;
* `Autorización`;
* `Gestión de credenciales`;
* `Trazabilidad`;
* `Comunicación`.

Los actores:

* `Administrador del Sistema`;
* `Usuario`

no deberán recibir activaciones artificiales únicamente para hacer simétrica la representación.

La longitud de una activación no deberá interpretarse como duración temporal real.

---

### 12.48. Notas UML previstas

Se reservará espacio para tres notas principales.

#### Nota 1 — Intento y Resultado

Contenido previsto:

`Solicitar o intentar aplicar un restablecimiento no implica que las credenciales hayan sido efectivamente modificadas.`

Ubicación prevista:

junto a la zona de:

`Aplicar restablecimiento`

y:

`Determinar estado efectivo`.

#### Nota 2 — Estado indeterminado

Contenido previsto:

`Mientras exista posibilidad de que el intento previo haya modificado efectivamente las credenciales, el restablecimiento no deberá repetirse automáticamente.`

Ubicación prevista:

junto al recorrido:

`[indeterminado]`.

#### Nota 3 — Independencia de Resultados

Contenido previsto:

`El Resultado de la comunicación es independiente del Resultado del restablecimiento. Una comunicación no realizada, pendiente, no confirmada o fallida no transforma un Restablecimiento realizado en Restablecimiento no realizado.`

Ubicación prevista:

junto a la zona final de comunicación.

Durante la revisión visual deberá comprobarse si alguna resulta redundante.

---


### 12.49. Recorrido visual principal

El recorrido visual principal deberá poder seguirse aproximadamente de arriba hacia abajo mediante:

`Administrador del Sistema`

→ `Restablecimiento administrativo`

→ validaciones

→ `Gestión de credenciales`

→ estado realizado

→ `Trazabilidad`

→ `Comunicación`

→ `Usuario`.

Los recorridos negativos deberán quedar visualmente contenidos dentro de sus operandos sin obligar al lector a seguir líneas hacia otras zonas del diagrama.

El estado indeterminado deberá disponer de suficiente espacio propio para que se perciba como:

**Resultado funcional relevante**

y no como una excepción marginal.

---

### 12.50. Resultado no realizado

Los diferentes recorridos que terminan como:

`Restablecimiento no realizado`

no necesitan converger visualmente en un mensaje común.

Cada operando podrá finalizar naturalmente después de su trazabilidad correspondiente.

Esto evita introducir:

* mensajes de convergencia;
* participantes artificiales;
* o un supuesto equivalente a un Merge Node.

La igualdad del Resultado se conservará mediante:

* guarda;
* Documentation;
* y significado documental.

---

### 12.51. Estado continúa indeterminado

El recorrido:

`[sigue indeterminado]`

también finalizará naturalmente dentro de su operando.

No deberá converger visualmente con:

* realizado;
* ni no realizado.

El final natural expresará que la interacción actual concluye sin poder determinar todavía el Resultado definitivo.

---

### 12.52. Restablecimiento realizado

Los recorridos realizados deberán conservar:

* carácter provisional;
* trazabilidad;
* tratamiento de comunicación;
* Resultado de comunicación.

La comunicación deberá quedar estructuralmente dentro del recorrido realizado correspondiente.

No deberá situarse como comportamiento común después de:

`alt — Estado efectivo del restablecimiento`.

---

### 12.53. Independencia del Resultado de comunicación

La representación permite comprender que:

`Resultado de comunicación`

es posterior y diferente de:

`Resultado del restablecimiento`.

No deberán utilizarse guardas que mezclen ambos Resultados, como:

`[restablecimiento y comunicación correctos]`.

Se mantendrán condiciones independientes.

---

### 12.54. Comunicación no procedente

El operando:

`[comunicación no procede]`

deberá resultar visualmente claro aunque no contenga mensajes.

La guarda y Documentation deberán permitir comprender:

* que el recorrido es válido;
* que no existe incidencia;
* que no se intenta comunicar;
* y que el restablecimiento continúa siendo realizado.

No deberá rellenarse el espacio mediante interacciones ficticias.

---

### 12.55. Ausencia de cancelación

No se reservará espacio para:

* `alt — Cancelación`;
* `opt — Cancelación`;
* mensajes de cancelación;
* ni guardas relacionadas.

La representación no incorpora dicho recorrido.

No se copiará la estructura de cancelación utilizada en:

`DS-004`.

---

### 12.56. Ausencia de repetición

No se reservará espacio para:

`loop — Reintentar restablecimiento`.

Tampoco se reservará espacio para:

`loop — Resolver estado`.

La resolución del estado indeterminado se realiza una vez dentro del recorrido representado.

Si una actuación futura vuelve a intentar el restablecimiento, constituirá una nueva ejecución de:

`CU-005`.

---

### 12.57. Ausencia de concurrencia

No se reservará espacio para:

`par`.

No existe necesidad de:

* fragmentos paralelos;
* bifurcación visual;
* sincronización;
* ni mensajes simultáneos.

La representación se mantendrá temporalmente secuencial.

---


### 12.58. Criterio para respuestas conceptuales

Las respuestas directas pueden representarse como replies conceptuales, por ejemplo:

* `Aportar identificación del Usuario`;
* `Informar resultado de autorización`;
* `Informar estado efectivo`;
* `Informar estado posteriormente determinado`;
* determinados Resultados de trazabilidad.

La clasificación de cada mensaje respeta su función de solicitud, respuesta directa o comunicación independiente.

No deberán utilizarse flechas de reply únicamente porque el mensaje circule de derecha a izquierda.

---

### 12.59. Tratamiento de comunicación en la disposición horizontal

La zona de comunicación deberá situarse principalmente entre:

`Restablecimiento administrativo`

`Comunicación`

`Usuario`.

`Trazabilidad` permanecerá inmediatamente antes de `Comunicación` en el orden horizontal, pero no será necesario que todos los mensajes de comunicación atraviesen visualmente su lifeline mediante interacciones.

Los mensajes podrán cruzar lifelines sin implicar relación con ellas.

Deberá evitarse interpretar:

**cruce gráfico de una lifeline**

como:

**interacción con dicha responsabilidad**.

---

### 12.60. Tratamiento de autorización en la disposición horizontal

La proximidad:

`Restablecimiento administrativo`

↔ `Autorización`

permitirá mantener compactos:

* `Comprobar contexto administrativo`;
* `Comprobar autorización efectiva`;
* Resultados correspondientes.

Una vez superada la autorización, la mayoría del comportamiento se desplazará visualmente hacia:

`Gestión de credenciales`.

Esta transición debe ser clara.

---

### 12.61. Trazabilidad como zona transversal

Aunque:

`Trazabilidad`

se encuentre en una posición horizontal concreta, su participación es transversal.

Aparecerá en:

* recorridos tempranos negativos;
* no realizado después de intento;
* estado indeterminado;
* resolución posterior;
* realizado.

La repetición de mensajes hacia esta lifeline es esperada.

No deberá recolocarse varias veces la lifeline ni duplicarse el participante.

---


## 13. Estado y alcance documental

Estado: **Consolidado**. La ficha conserva la definición funcional y UML consolidada de su fuente. La selección entregada al tutor es provisional como conjunto.

Los criterios de validación expresan las condiciones del diseño; esta edición documental no acredita pruebas de aplicación ejecutadas. La presencia del diagrama se ha comprobado en `cursos(1).xmi`; no se ha repetido una revisión visual ni una validación exhaustiva de todos sus elementos.

La representación es conceptual. Los mecanismos técnicos de autenticación, persistencia, protección de credenciales, recuperación y comunicación se concretan en sus documentos responsables.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
