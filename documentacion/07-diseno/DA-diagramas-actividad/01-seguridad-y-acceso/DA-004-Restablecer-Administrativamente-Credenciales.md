# DA-004 — Restablecer administrativamente credenciales

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-004 — Restablecer administrativamente credenciales.jpg>).

**Descripción:** Representa mediante UML Activity Diagram el flujo funcional del restablecimiento administrativo de credenciales de otro `Usuario`, incluyendo autorización, causa funcional, determinación del estado efectivo, resolución del estado indeterminado, trazabilidad, incidencias y comunicación.

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación del diagrama](#2-identificación-del-diagrama)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes y trazabilidad](#4-fuentes-y-trazabilidad)
5. [5. Nivel de representación](#5-nivel-de-representación)
6. [6. Actividades principales](#6-actividades-principales)
7. [7. Decisiones y recorridos](#7-decisiones-y-recorridos)
8. [8. Particiones y responsabilidades](#8-particiones-y-responsabilidades)
9. [9. Excepciones e interrupciones](#9-excepciones-e-interrupciones)
10. [10. Decisiones de modelado](#10-decisiones-de-modelado)
11. [11. Correspondencia con la materialización UML](#11-correspondencia-con-la-materialización-uml)
12. [12. Correspondencia con el modelo](#12-correspondencia-con-el-modelo)
13. [13. Criterios de validación](#13-criterios-de-validación)
14. [14. Criterios canónicos de estructura y legibilidad](#14-criterios-canónicos-de-estructura-y-legibilidad)
15. [15. Estado y alcance documental](#15-estado-y-alcance-documental)

**Versión:** 1.1 · **Estado:** Consolidado · **Edición de entrega:** 2026-11-19

**Entrega provisional para revisión del tutor — no definitiva.**

## 1. Propósito

Representar mediante un UML Activity Diagram el recorrido funcional principal y los recorridos relevantes de:

`CU-005 — Restablecer administrativamente credenciales`.

El diagrama deberá facilitar especialmente la comprensión de:

* la solicitud administrativa de restablecimiento;
* la identificación inequívoca del `Usuario` afectado;
* la comprobación del contexto de `Administrador del Sistema`;
* la comprobación de autorización efectiva suficiente;
* la existencia de una causa funcional válida;
* las condiciones funcionales que permiten realizar el restablecimiento;
* la aplicación de las credenciales o evidencias sustitutorias;
* el carácter provisional de dichas credenciales;
* la determinación del estado efectivo del restablecimiento;
* la diferenciación entre:
    * `Restablecimiento realizado`;
    * `Restablecimiento no realizado`;
    * y `Resultado inicialmente indeterminado`;
* la resolución posterior del estado inicialmente indeterminado;
* la prohibición de repetir automáticamente una actuación potencialmente ya aplicada;
* la trazabilidad;
* el tratamiento de incidencias;
* la comunicación posterior al `Usuario`;
* y la independencia entre el Resultado del restablecimiento y el Resultado de la comunicación.

`DA-004` deberá representar gráficamente este comportamiento sin sustituir a `CU-005` como fuente funcional responsable.

---

## 2. Identificación del diagrama

| Campo                                    | Valor                                                            |
|------------------------------------------|------------------------------------------------------------------|
| **Identificador**                        | `DA-004`                                                         |
| **Nombre**                               | Restablecer administrativamente credenciales                     |
| **Tipo UML**                             | Activity Diagram                                                 |
| **Nivel**                                | Funcional o conceptual                                           |
| **Elemento principal relacionado**       | `CU-005 — Restablecer administrativamente credenciales`          |
| **Actor principal relacionado**          | `Administrador del Sistema`                                      |
| **Actor secundario relacionado**         | `Usuario`, cuando participa como destinatario de la comunicación |
| **Requisito principal**                  | `RF-SEG-007 — Restablecer administrativamente credenciales`      |
| **Regla principal**                      | `RN-SEG-013 — Restablecimiento administrativo de credenciales`   |
| **Representación en Visual Paradigm 17** | Creada                                                           |

### 2.1. Justificación de creación

La creación de `DA-004` se considera justificada porque el comportamiento presenta una complejidad de flujo cuya representación gráfica aporta valor adicional respecto de la especificación exclusivamente textual.

Se identifican especialmente:

* varias decisiones consecutivas antes de modificar las credenciales;
* recorridos que finalizan sin realizar el restablecimiento;
* una actuación cuyo Resultado puede determinarse inmediatamente;
* una actuación cuyo estado puede quedar inicialmente indeterminado;
* resolución posterior de dicho estado;
* varios posibles Resultados funcionales;
* interrupciones antes, durante y después de una posible modificación efectiva;
* tratamiento diferenciado de trazabilidad;
* tratamiento de incidencias;
* alternativas de comunicación;
* y separación entre el Resultado del restablecimiento y el Resultado de la comunicación.

Por tanto, la creación del diagrama responde al criterio de:

**aportar claridad funcional sobre decisiones y recorridos**

y no a una correspondencia automática entre:

`CU`

y:

`DA`.

### 2.2. Independencia de numeración

El identificador:

`DA-004`

corresponde al siguiente identificador disponible de la familia `DA`.

No deriva del identificador:

`CU-005`.

La relación entre ambos elementos se mantiene mediante trazabilidad explícita y no mediante coincidencia numérica.

---

## 3. Alcance

### 3.1. Incluido

`DA-004` representará funcionalmente:

* inicio de la solicitud administrativa;
* identificación del `Usuario`;
* comprobación del contexto de actuación;
* comprobación de autorización;
* comprobación de causa funcional;
* determinación de condiciones aplicables;
* intento de establecimiento, sustitución o habilitación de credenciales;
* atribución del carácter provisional;
* determinación del estado efectivo;
* restablecimiento realizado;
* restablecimiento no realizado;
* Resultado inicialmente indeterminado;
* resolución posterior del estado indeterminado;
* mantenimiento del estado indeterminado cuando todavía no pueda resolverse;
* trazabilidad;
* incidencias relevantes;
* determinación de condiciones de comunicación;
* utilización de mecanismo alternativo permitido cuando corresponda;
* comunicación no completada;
* comunicación realizada;
* y finales funcionales correspondientes.

### 3.2. Fuera del alcance

No deberá representar como objetivo propio:

* recuperación autónoma de credenciales mediante `CU-003`;
* cambio posterior de credenciales mediante `CU-004`;
* inicio de sesión mediante `CU-001`;
* gestión de Roles o Permisos;
* gestión de `UsuarioRol` o `PermisoRol`;
* modificación del Estado funcional del `Usuario`;
* bloqueo o desbloqueo;
* habilitación, deshabilitación o rehabilitación;
* diseño técnico de credenciales;
* generación criptográfica;
* almacenamiento;
* persistencia;
* servicios técnicos;
* endpoints;
* controladores;
* componentes Laravel;
* componentes Android;
* componentes Java;
* ni canales técnicos concretos de comunicación.

### 3.3. Frontera funcional

El diagrama comenzará con la solicitud del:

`Administrador del Sistema`

para restablecer administrativamente las credenciales de otro `Usuario`.

Finalizará cuando la actuación haya alcanzado uno de sus estados funcionales finales suficientemente representables, incluyendo cuando corresponda:

* restablecimiento realizado;
* restablecimiento no realizado;
* permanencia de un estado indeterminado;
* y Resultado de comunicación diferenciado.

La sustitución posterior de las credenciales provisionales mediante:

`CU-004 — Cambiar credenciales`

queda fuera del recorrido de `DA-004`.

---

## 4. Fuentes y trazabilidad

### 4.1. Fuente principal

La fuente funcional principal de `DA-004` es:

`CU-005 — Restablecer administrativamente credenciales`.

El diagrama deberá representar el comportamiento consolidado allí definido sin introducir nuevas decisiones funcionales.

### 4.2. Requisito principal

El requisito principal relacionado es:

`RF-SEG-007 — Restablecer administrativamente credenciales`.

Resulta especialmente relevante para:

* capacidad administrativa de restablecimiento;
* actuación sobre otro `Usuario`;
* autorización suficiente;
* causa funcional;
* credenciales provisionales;
* determinación del Resultado efectivo;
* tratamiento de situaciones indeterminadas;
* trazabilidad;
* y comunicación segura.

### 4.3. Regla principal

La regla principal relacionada es:

`RN-SEG-013 — Restablecimiento administrativo de credenciales`.

Deberá utilizarse especialmente para conservar en la representación:

* actor autorizado;
* independencia respecto de la credencial anterior;
* carácter provisional;
* diferenciación de Resultados;
* tratamiento del estado indeterminado;
* prohibición de repetición automática cuando una modificación previa pueda haberse producido;
* trazabilidad;
* y separación entre restablecimiento y comunicación.

### 4.4. Fuentes transversales

También resultan relacionadas, cuando corresponda:

* reglas vigentes de autorización y seguridad;
* `RN-SEG-012`, para la consecuencia funcional posterior de sustitución de credenciales provisionales;
* `RN-AUD-003`, para Auditoría;
* reglas vigentes de notificaciones y comunicaciones;
* `PRC-014 — Gestionar una comunicación`;
* `PRC-016 — Gestionar asignaciones de seguridad`;
* `DOM-000–003`;
* `NOM-002`;
* y `DA-000`.

Estas fuentes deberán utilizarse únicamente dentro de su responsabilidad documental.

### 4.5. Casos de uso relacionados

Se mantienen como referencias funcionales:

* `CU-001 — Iniciar sesión`;
* `CU-003 — Recuperar credenciales`;
* `CU-004 — Cambiar credenciales`.

Sus comportamientos no deberán incorporarse al recorrido propio de `DA-004`.

En particular, la continuación funcional posterior:

`CU-005`

→ `CU-004`

no deberá representarse como parte interna del Activity Diagram.

### 4.6. Documentación histórica

La documentación histórica podrá utilizarse únicamente como:

* apoyo;
* contraste;
* comprobación de cobertura;
* o ayuda para detectar posibles omisiones.

No deberá introducirse en `DA-004` ninguna actividad, decisión, guarda, actor, Resultado o recorrido histórico que no esté respaldado por las fuentes activas vigentes.

---

## 5. Nivel de representación

`DA-004` se mantiene en nivel:

**funcional o conceptual**.

El diagrama representa:

* acciones funcionales;
* decisiones;
* guardas;
* convergencias;
* recorridos alternativos;
* Resultados;
* interrupciones;
* incidencias;
* responsabilidades;
* y finales funcionales.

No compromete una solución técnica concreta.

Las denominaciones de las acciones expresan significado funcional, por ejemplo:

* identificar Usuario afectado;
* comprobar contexto administrativo;
* comprobar autorización efectiva;
* comprobar causa funcional;
* determinar condiciones del restablecimiento;
* aplicar restablecimiento;
* determinar estado efectivo;
* intentar resolver estado indeterminado;
* conservar trazabilidad;
* determinar condiciones de comunicación;
* comunicar restablecimiento.

No se utilizan denominaciones técnicas como:

* invocar controlador;
* llamar endpoint;
* actualizar tabla;
* ejecutar transacción;
* persistir credencial;
* realizar `commit`;
* ejecutar servicio;
* publicar evento;
* ni enviar mediante un proveedor técnico concreto.

El nivel funcional o conceptual se mantiene en toda la representación vigente construida en Visual Paradigm 17.

---

## 6. Actividades principales

### 6.1. Criterio general

Las actividades de `DA-004` deberán representar acciones con significado funcional suficiente para comprender el recorrido de:

`CU-005 — Restablecer administrativamente credenciales`.

No deberá existir una correspondencia mecánica entre:

* cada paso textual de `CU-005`;
* y una `Action` UML.

Varias comprobaciones o consecuencias textuales podrán representarse mediante una única acción cuando constituyan una misma responsabilidad funcional.

Del mismo modo, una actividad podrá necesitar varias decisiones posteriores cuando su Resultado funcional permita recorridos diferentes.

---

### 6.2. Secuencia funcional principal

El recorrido funcional de referencia representado es:

1. solicitar restablecimiento administrativo;
2. identificar `Usuario` afectado;
3. comprobar contexto de `Administrador del Sistema`;
4. comprobar autorización efectiva;
5. comprobar causa funcional;
6. determinar condiciones del restablecimiento;
7. aplicar restablecimiento;
8. determinar estado efectivo;
9. cuando el restablecimiento se haya realizado, establecer carácter provisional;
10. conservar la trazabilidad que corresponda;
11. determinar necesidad y condiciones de comunicación;
12. comunicar al `Usuario` cuando corresponda;
13. conservar el Resultado de comunicación;
14. finalizar con el Resultado funcional correspondiente.

Esta secuencia constituye un recorrido de referencia.

Los recorridos que terminan antes de:

`Aplicar restablecimiento`

no representan una modificación de las credenciales.

Los recorridos alternativos, incidencias y estados indeterminados completan esta secuencia sin convertirla en una correspondencia uno a uno entre pasos textuales y acciones UML.

---

### 6.3. Actividades representadas

Las siguientes acciones constituyen el inventario funcional de acciones de la representación UML vigente.

|  Nº | Acción                                                      | Responsabilidad principal   | Significado funcional                                                                                               |
|----:|-------------------------------------------------------------|-----------------------------|---------------------------------------------------------------------------------------------------------------------|
| A01 | Solicitar restablecimiento administrativo                   | `Administrador del Sistema` | Inicia la actuación administrativa sobre las credenciales de otro `Usuario`.                                        |
| A02 | Identificar Usuario afectado                                | `Sistema`                   | Determina inequívocamente la identidad de acceso sobre la que se solicita actuar.                                   |
| A03 | Comprobar contexto administrativo                           | `Sistema`                   | Determina si el actor actúa bajo el contexto de `Administrador del Sistema`.                                        |
| A04 | Comprobar autorización efectiva                             | `Sistema`                   | Determina si el actor dispone de autorización efectiva suficiente para la actuación concreta.                       |
| A05 | Comprobar causa funcional                                   | `Sistema`                   | Determina si existe una causa funcional suficiente que justifique el restablecimiento.                              |
| A06 | Determinar condiciones del restablecimiento                 | `Sistema`                   | Comprueba que las condiciones funcionales aplicables permiten realizar la actuación.                                |
| A07 | Aplicar restablecimiento                                    | `Sistema`                   | Intenta establecer, sustituir o habilitar las credenciales o evidencias sustitutorias.                              |
| A08 | Determinar estado efectivo                                  | `Sistema`                   | Determina si la modificación se realizó, no se realizó o no puede determinarse suficientemente.                     |
| A09 | Establecer carácter provisional                             | `Sistema`                   | Reconoce como provisionales las credenciales o evidencias efectivamente establecidas.                               |
| A10 | Intentar resolver estado indeterminado                      | `Sistema`                   | Intenta determinar posteriormente el estado efectivo de una actuación inicialmente indeterminada.                   |
| A11 | Tratar incidencia de autorización                           | `Sistema`                   | Trata la incidencia producida cuando la autorización efectiva no puede determinarse de forma fiable.                |
| A12 | Conservar trazabilidad de finalización sin restablecimiento | `Sistema`                   | Conserva la trazabilidad de actuaciones finalizadas antes de producirse un restablecimiento efectivo.               |
| A13 | Conservar trazabilidad del restablecimiento no realizado    | `Sistema`                   | Conserva la trazabilidad de un intento cuyo estado efectivo se determina como no realizado.                         |
| A14 | Conservar trazabilidad del estado indeterminado             | `Sistema`                   | Conserva la trazabilidad cuando no puede determinarse inicialmente el estado efectivo.                              |
| A15 | Tratar incidencia de estado indeterminado                   | `Sistema`                   | Trata la incidencia derivada de no poder determinar el estado efectivo del restablecimiento.                        |
| A16 | Actualizar trazabilidad como restablecimiento no realizado  | `Sistema`                   | Actualiza la trazabilidad cuando un estado inicialmente indeterminado se resuelve posteriormente como no realizado. |
| A17 | Conservar estado indeterminado                              | `Sistema`                   | Mantiene el Resultado indeterminado cuando todavía no puede establecerse el estado efectivo.                        |
| A18 | Conservar trazabilidad del restablecimiento realizado       | `Sistema`                   | Conserva la trazabilidad correspondiente a un restablecimiento cuyo estado efectivo se determina como realizado.    |
| A19 | Determinar condiciones de comunicación                      | `Sistema`                   | Determina si corresponde informar al `Usuario` y las condiciones funcionales y de seguridad aplicables.             |
| A20 | Determinar mecanismo de comunicación permitido              | `Sistema`                   | Determina si existe un mecanismo permitido, adecuado y suficientemente seguro para realizar la comunicación.        |
| A21 | Determinar mecanismo alternativo permitido                  | `Sistema`                   | Determina si existe otro mecanismo permitido cuando el inicialmente considerado no resulta adecuado.                |
| A22 | Comunicar restablecimiento                                  | `Sistema`                   | Realiza la comunicación al `Usuario` mediante un mecanismo permitido y suficientemente seguro.                      |
| A23 | Recibir información de restablecimiento                     | `Usuario`                   | Representa la recepción de la información cuando la comunicación se completa.                                       |
| A24 | Tratar incidencia de comunicación                           | `Sistema`                   | Trata la situación en la que una comunicación necesaria no puede completarse adecuadamente.                         |
| A25 | Conservar Resultado de comunicación                         | `Sistema`                   | Conserva el Resultado real de la comunicación separado del Resultado del restablecimiento.                          |

La numeración `A01–A25` se utiliza únicamente como referencia documental dentro de `DA-004`.

No forma parte de los nombres visibles de las acciones UML.

Los identificadores `A01–A10` conservan las referencias ya utilizadas en los recorridos funcionales del documento. Los identificadores posteriores permiten distinguir las acciones específicas de trazabilidad, incidencia y comunicación que la construcción definitiva ha materializado separadamente.

---

### 6.4. Actividades que no deberán modelarse como acciones independientes

No se considera necesario crear una `Action` específica únicamente para expresar:

* que la credencial anterior no debe conocerse;
* que la credencial anterior no debe revelarse;
* que una solicitud no equivale a restablecimiento realizado;
* que autorización no equivale a restablecimiento;
* que una incidencia no equivale a fallo del restablecimiento;
* que comunicación fallida no equivale a restablecimiento no realizado;
* ni que `CU-005` no modifica Roles, Permisos o Estado del `Usuario`.

Estas condiciones deberán materializarse mediante:

* significado de las acciones;
* decisiones;
* guardas;
* recorridos;
* documentación de elementos;
* o ausencia deliberada de comportamientos no permitidos.

No deberán convertirse artificialmente en acciones del tipo:

`No modificar Roles`

o:

`No revelar credencial anterior`.

---

### 6.5. Resultado funcional y acciones

No deberá utilizarse una acción denominada simplemente:

`Restablecimiento realizado`

o:

`Restablecimiento no realizado`

cuando lo que se pretende representar sea una condición o Resultado del recorrido.

Estos conceptos deberán expresarse preferentemente mediante:

* guardas;
* recorrido alcanzado;
* documentación;
* y nodo final correspondiente cuando resulte útil.

Una acción deberá representar algo que ocurre.

Un Resultado deberá representar el estado funcional alcanzado.

---

## 7. Decisiones y recorridos

### 7.1. Criterio general

Los `Decision Node` de `DA-004` deberán representar únicamente condiciones que modifican realmente el recorrido.

Las guardas deberán ser:

* funcionales;
* comprensibles;
* mutuamente coherentes;
* suficientemente breves;
* y trazables con `CU-005` y sus fuentes responsables.

No deberán utilizarse decisiones únicamente para mejorar la distribución visual del diagrama.

---

### 7.2. Decisiones principales previstas

Se identifican las siguientes decisiones funcionales en la representación vigente.

| Nº | Decisión | Guardas principales |
|---:|---|---|
| D01 | ¿Usuario identificado inequívocamente? | `[Usuario identificado]` / `[Usuario no identificado]` |
| D02 | ¿Actúa como Administrador del Sistema? | `[contexto administrativo]` / `[contexto no administrativo]` |
| D03 | ¿Autorización efectiva? | `[autorizado]` / `[no autorizado]` / `[autorización no determinable]` |
| D04 | ¿Causa funcional suficiente? | `[causa suficiente]` / `[causa insuficiente]` |
| D05 | ¿Condiciones permiten restablecimiento? | `[condiciones permiten restablecimiento]` / `[condiciones no permiten restablecimiento]` |
| D06 | ¿Estado efectivo del restablecimiento? | `[realizado]` / `[no realizado]` / `[indeterminado]` |
| D07 | ¿Estado posteriormente determinado? | `[realizado]` / `[no realizado]` / `[sigue indeterminado]` |
| D08 | ¿Procede comunicación al Usuario? | `[comunicación procede]` / `[comunicación no procede]` |
| D09 | ¿Mecanismo permitido y adecuado? | `[mecanismo permitido y adecuado]` / `[mecanismo no permitido o no adecuado]` |
| D10 | ¿Existe mecanismo alternativo permitido? | `[mecanismo alternativo disponible]` / `[sin mecanismo permitido]` |
| D11 | ¿Comunicación completada? | `[comunicación completada]` / `[comunicación no completada]` |

La numeración `D01–D11` se utiliza únicamente como referencia documental dentro de `DA-004`.

No deberá trasladarse necesariamente como nombre visible de los `Decision Node`.

Las decisiones representan condiciones reales del comportamiento y no deberán introducirse únicamente para facilitar la disposición gráfica.

---

### 7.3. Recorrido de validaciones previas

El recorrido inicial sigue:

`A01 Solicitar restablecimiento administrativo`

→ `A02 Identificar Usuario afectado`

→ `D01 ¿Usuario identificado inequívocamente?`.

Cuando:

`[Usuario no identificado]`

el flujo continúa hacia el recorrido que finaliza como:

`Restablecimiento no realizado`

sin intentar modificar las credenciales.

Cuando:

`[Usuario identificado]`

continúa hacia:

`A03 Comprobar contexto administrativo`.

La misma lógica de validación previa se aplica sucesivamente a:

* D02 — contexto administrativo;
* D03 — autorización efectiva;
* D04 — causa funcional;
* D05 — condiciones del restablecimiento.

Cada Resultado negativo previo a la modificación conduce a un recorrido de finalización sin restablecimiento.

No resulta necesario crear una cadena de acciones redundantes como:

* rechazar por contexto;
* rechazar por autorización;
* rechazar por causa;
* rechazar por condiciones.

Los recorridos negativos convergen cuando comparten legítimamente:

`Restablecimiento no realizado`

manteniendo previamente la trazabilidad necesaria para interpretar el motivo funcional correspondiente.

---

### 7.4. Decisión sobre el estado efectivo

Después de:

`A07 Aplicar restablecimiento`

deberá ejecutarse:

`A08 Determinar estado efectivo`.

A continuación, `D06` deberá distinguir al menos:

`[realizado]`

`[no realizado]`

`[indeterminado]`.

#### Recorrido `[realizado]`

El flujo deberá continuar hacia:

`A09 Establecer carácter provisional`

y posteriormente hacia la trazabilidad y comunicación aplicables.

#### Recorrido `[no realizado]`

El flujo deberá conservar el Resultado correspondiente y finalizar sin considerar existentes nuevas credenciales provisionales.

#### Recorrido `[indeterminado]`

El flujo deberá:

* evitar declarar éxito;
* evitar declarar fracaso definitivo;
* evitar repetir automáticamente el restablecimiento;
* conservar trazabilidad;
* tratar la incidencia;
* e intentar determinar posteriormente el estado efectivo cuando resulte posible.

---

### 7.5. Resolución del estado inicialmente indeterminado

Después de:

`A10 Intentar resolver estado indeterminado`

la decisión `D07` deberá distinguir:

`[realizado]`

→ continuar por el recorrido equivalente a restablecimiento realizado.

`[no realizado]`

→ continuar hacia finalización como restablecimiento no realizado.

`[sigue indeterminado]`

→ conservar el estado indeterminado, la trazabilidad y el tratamiento de incidencia y finalizar sin inventar un Resultado definitivo.

La convergencia con el recorrido normal deberá producirse únicamente cuando el estado haya sido realmente determinado.

No deberá utilizarse un `Merge Node` que haga desaparecer semánticamente la diferencia entre:

* realizado;
* no realizado;
* e indeterminado.

---

### 7.6. Recorrido de comunicación

Una vez confirmado:

`Restablecimiento realizado`

y establecido el carácter provisional de las credenciales o evidencias correspondientes, el flujo deberá conservar la trazabilidad aplicable y determinar las condiciones de comunicación al `Usuario`.

El recorrido será:

`Establecer carácter provisional`

→ `Conservar trazabilidad del restablecimiento realizado`

→ `Determinar condiciones de comunicación`

→ `¿Procede comunicación al Usuario?`.

Cuando:

`[comunicación no procede]`

el recorrido continuará hacia la conservación del Resultado de comunicación sin tratar esta situación como incidencia.

Cuando:

`[comunicación procede]`

deberá determinarse si existe un mecanismo permitido y suficientemente adecuado mediante:

`Determinar mecanismo de comunicación permitido`

→ `¿Mecanismo permitido y adecuado?`.

Cuando:

`[mecanismo permitido y adecuado]`

el recorrido continuará hacia la convergencia previa a:

`Comunicar restablecimiento`.

Cuando:

`[mecanismo no permitido o no adecuado]`

deberá ejecutarse:

`Determinar mecanismo alternativo permitido`

y posteriormente evaluarse:

`¿Existe mecanismo alternativo permitido?`.

Cuando:

`[mecanismo alternativo disponible]`

el recorrido convergerá con el mecanismo inicialmente válido antes de:

`Comunicar restablecimiento`.

Cuando:

`[sin mecanismo permitido]`

el flujo deberá dirigirse al tratamiento de incidencia de comunicación sin exponer información sensible mediante un mecanismo inadecuado.

Después de:

`Comunicar restablecimiento`

se evaluará:

`¿Comunicación completada?`.

Cuando:

`[comunicación completada]`

el recorrido alcanzará:

`Recibir información de restablecimiento`

en la partición:

`Usuario`.

Cuando:

`[comunicación no completada]`

el recorrido deberá dirigirse al tratamiento de incidencia de comunicación.

Los recorridos derivados de:

* ausencia de mecanismo permitido;
* y comunicación no completada

podrán converger antes de:

`Tratar incidencia de comunicación`.

Finalmente deberán converger antes de:

`Conservar Resultado de comunicación`

los recorridos correspondientes a:

* comunicación completada;
* comunicación necesaria pero no completada;
* y comunicación no procedente.

Esta convergencia no deberá alterar el Resultado previamente determinado del restablecimiento.

---

### 7.7. Separación de Resultados

El recorrido de comunicación no deberá converger de forma que parezca que:

`comunicación satisfactoria`

es condición necesaria para:

`Restablecimiento realizado`.

Por tanto, podrán existir recorridos finales diferentes con:

`Restablecimiento realizado + comunicación realizada`

y:

`Restablecimiento realizado + comunicación no realizada / pendiente / no confirmada`.

Ambos deberán conservar:

`Restablecimiento realizado`

como Resultado de las credenciales.

---

### 7.8. Convergencias previstas

Podrán utilizarse `Merge Node` cuando varios recorridos alternativos vuelvan legítimamente a una misma continuidad funcional.

Se prevén especialmente como candidatos:

* convergencia de causas previas que finalizan como `Restablecimiento no realizado`, únicamente cuando la trazabilidad mantenga el motivo;
* convergencia del estado inicialmente indeterminado posteriormente resuelto como realizado con el recorrido normal de restablecimiento realizado;
* convergencia de mecanismos de comunicación permitidos antes de ejecutar la comunicación;
* y convergencia de Resultados de comunicación antes de la finalización global cuando la separación semántica continúe siendo visible.

No deberán utilizarse convergencias para ocultar diferencias funcionales relevantes.

---

### 7.9. Ausencia de concurrencia justificada

Las fuentes actuales no establecen que:

* trazabilidad;
* tratamiento de incidencia;
* comunicación;
* o determinación del estado

deban ejecutarse concurrentemente como parte del significado funcional de `CU-005`.

Por tanto, `DA-004` no requerirá inicialmente:

* `Fork Node`;
* ni `Join Node`.

Si una futura fuente responsable establece concurrencia funcional real, deberá reevaluarse esta decisión.

---

## 8. Particiones y responsabilidades

### 8.1. Uso de particiones

`DA-004` utiliza tres `Activity Partition`:

1. `Administrador del Sistema`;
2. `Sistema`;
3. `Usuario`.

Las particiones expresan distribución funcional de responsabilidades.

No representan:

* clases;
* componentes;
* servicios;
* capas;
* módulos;
* ni arquitectura técnica.

---

### 8.2. Partición `Administrador del Sistema`

Esta partición contendrá la acción:

`Solicitar restablecimiento administrativo`.

Representa al actor principal que inicia el comportamiento y persigue su objetivo funcional.

No deberá contener acciones internas como:

* comprobar autorización;
* modificar credenciales;
* determinar Resultado;
* registrar trazabilidad;

porque dichas responsabilidades corresponden al Sistema.

---

### 8.3. Partición `Sistema`

La mayor parte del recorrido corresponderá a esta partición.

Incluirá principalmente:

* identificar `Usuario`;
* comprobar contexto;
* comprobar autorización;
* comprobar causa;
* determinar condiciones;
* aplicar restablecimiento;
* determinar estado efectivo;
* establecer carácter provisional;
* intentar resolver estado indeterminado;
* conservar trazabilidad;
* tratar incidencias;
* determinar condiciones de comunicación;
* determinar mecanismos permitidos;
* realizar la comunicación;
* y conservar su Resultado.

La utilización de una única partición `Sistema` evita anticipar:

* servicios;
* componentes;
* gestores;
* controladores;
* repositorios;
* subsistemas;
* o cualquier otra división técnica todavía no definida.

---

### 8.4. Partición `Usuario`

La partición:

`Usuario`

representará únicamente la participación externa derivada de la comunicación.

Podrá contener:

`Recibir información de restablecimiento`.

No deberá representar dentro de `DA-004`:

* iniciar sesión;
* cambiar credenciales provisionales;
* validar administrativamente el restablecimiento;
* autorizarlo;
* ni confirmar su causa.

El cambio posterior de credenciales pertenece a:

`CU-004 — Cambiar credenciales`

y queda fuera de este diagrama.

---

### 8.5. Orden espacial recomendado de particiones

Para facilitar la lectura posterior en Visual Paradigm 17 se recomienda, inicialmente, disponer las particiones de izquierda a derecha como:

`Administrador del Sistema`

→ `Sistema`

→ `Usuario`.

Esta organización refleja:

* inicio externo;
* procesamiento funcional principal;
* y eventual comunicación externa final.

La disposición es una decisión de presentación y podrá ajustarse si durante la planificación espacial completa se obtiene mayor claridad con otra orientación.

---

### 8.6. Ausencia de particiones adicionales

No deberán crearse inicialmente particiones denominadas:

* `Auditoria`;
* `Notificacion`;
* `Credenciales`;
* `Autorizacion`;
* `PRC-014`;
* `PRC-016`;
* `Gestor`;
* `Repositorio`;
* `Servicio de autenticación`;
* ni equivalentes.

Estos elementos:

* no son actores universales del caso;
* constituyen conceptos, mecanismos o responsabilidades internas;
* o pertenecen a otras fuentes documentales.

Solo deberán convertirse en particiones si una futura decisión funcional o de diseño suficientemente consolidada demuestra que su separación aporta significado real.

---

## 9. Excepciones e interrupciones

### 9.1. Criterio general

`DA-004` deberá representar únicamente aquellas excepciones e interrupciones que cambien de forma relevante:

* la continuidad;
* el Resultado;
* el estado efectivo;
* o la seguridad funcional de la actuación.

No será necesario convertir cada excepción textual de `CU-005` en un recorrido gráfico independiente.

La representación deberá priorizar comprensión sobre exhaustividad mecánica.

---

### 9.2. Fallo durante la comprobación de autorización

Cuando no pueda determinarse de forma fiable la autorización:

* no deberá avanzarse hacia la modificación de credenciales;
* no deberá presumirse autorización;
* deberá conservarse la trazabilidad disponible;
* y deberá tratarse la incidencia.

El recorrido termina sin restablecimiento realizado.

Esta situación se representa desde:

`A04 Comprobar autorización efectiva`

mediante un recorrido diferenciado de:

`[no autorizado]`.

Debe mantenerse la diferencia entre:

* autorización comprobada como insuficiente, representada mediante `[no autorizado]`;
* y autorización imposible de determinar de forma fiable, representada mediante `[autorización no determinable]`.

La segunda situación pasa previamente por:

`Tratar incidencia de autorización`

antes de converger con los recorridos cuya finalización puede determinarse como:

`Restablecimiento no realizado`.

---

### 9.3. Fallo antes de una posible modificación

Cuando una interrupción ocurra antes de:

`A07 Aplicar restablecimiento`

y pueda garantizarse que ninguna modificación efectiva se produjo:

el recorrido deberá finalizar como:

`Restablecimiento no realizado`.

No deberá desviarse hacia el tratamiento de estado indeterminado.

---

### 9.4. Fallo durante o después de una posible modificación

Cuando una interrupción ocurra en un punto en el que ya no pueda garantizarse si las credenciales fueron modificadas:

el recorrido deberá dirigirse hacia:

`Resultado inicialmente indeterminado`.

Desde ahí deberá aplicarse el mismo comportamiento previsto para:

* conservación de trazabilidad;
* incidencia;
* ausencia de repetición automática;
* e intento posterior de determinar estado efectivo.

No deberá existir un recorrido de excepción independiente que termine directamente como:

`Restablecimiento no realizado`

si todavía existe posibilidad de modificación efectiva.

---

### 9.5. Fallo de trazabilidad

El fallo de trazabilidad deberá mantenerse separado del estado efectivo de las credenciales.

El diagrama deberá evitar representar:

`fallo de trazabilidad`

→ `Restablecimiento no realizado`

como regla universal.

Cuando el restablecimiento ya pueda haberse producido, deberá preservarse el estado real que pueda determinarse y tratar separadamente la incidencia de trazabilidad.

La estrategia técnica para recuperar el mecanismo de trazabilidad queda fuera de `DA-004`.

---

### 9.6. Fallo de comunicación

El fallo de comunicación deberá afectar al:

`Resultado de comunicación`

y no modificar automáticamente:

`Resultado del restablecimiento`.

Cuando las credenciales provisionales hayan sido efectivamente establecidas:

`comunicación fallida`

deberá conservar:

`Restablecimiento realizado`.

La actuación podrá finalizar con:

* comunicación fallida;
* pendiente;
* no realizada;
* no confirmada;
* o cualquier otro Resultado admitido por las fuentes responsables,

sin fingir que las credenciales no fueron restablecidas.

---

### 9.7. Interrupción general

Cuando se produzca una interrupción no representada específicamente deberá determinarse funcionalmente si ocurre:

#### Antes de cualquier posible modificación

→ `Restablecimiento no realizado`.

#### Después de que una modificación pueda haberse producido

→ `Resultado inicialmente indeterminado`.

Esta distinción deberá ser visible en la estructura del diagrama.

No se creará un único recorrido genérico:

`Error`

que pierda la información sobre el punto funcional en que ocurre la interrupción.

---

### 9.8. Ausencia de cancelación voluntaria

No se representará inicialmente una decisión:

`¿Cancelar restablecimiento?`

ni un recorrido de cancelación voluntaria del `Administrador del Sistema`.

Las fuentes activas de `CU-005` no establecen actualmente dicho comportamiento.

La existencia de cancelación en otros casos de uso o diagramas no constituye justificación para incorporarla aquí.

Si posteriormente una fuente responsable define dicha capacidad, deberá actualizarse primero esa fuente y después reevaluarse `DA-004`.

---

## 10. Decisiones de modelado

### 10.1. Un único Activity Diagram inicial

`CU-005` justificará inicialmente un único Activity Diagram:

`DA-004 — Restablecer administrativamente credenciales`.

Aunque el comportamiento contiene numerosos recorridos, todos forman parte de una misma unidad funcional suficientemente cohesionada:

* validaciones previas;
* intento de restablecimiento;
* determinación de estado;
* resolución del estado indeterminado;
* trazabilidad;
* incidencias;
* y comunicación.

No se considera necesario dividir inicialmente:

* restablecimiento;
* resolución del estado indeterminado;
* y comunicación

en diagramas separados.

La división podrá reevaluarse únicamente si la representación completa resulta posteriormente ilegible o pierde valor analítico.

---

### 10.2. Nodo inicial único

El diagrama utiliza un único `Initial Node`.

Representa el comienzo de:

`Solicitar restablecimiento administrativo`.

No se utilizan nodos iniciales independientes para:

* incidencias;
* comunicación;
* resolución del estado indeterminado;
* ni reintentos.

Estos comportamientos se originan dentro del recorrido iniciado por la solicitud.

---

### 10.3. Finales funcionales

La representación vigente utiliza finales diferenciados que permiten interpretar los principales Resultados funcionales:

* `Restablecimiento realizado`;
* `Restablecimiento no realizado`;
* `Estado continúa indeterminado`.

Dentro del recorrido de:

`Restablecimiento realizado`

pueden existir diferentes Resultados de comunicación sin modificar el Resultado principal.

Por tanto, no se crea un `Activity Final` independiente para cada combinación entre:

* Resultado del restablecimiento;
* y Resultado de comunicación.

La estructura conserva la diferencia semántica entre los tres estados principales y permite que los distintos Resultados de comunicación converjan antes del final correspondiente a:

`Restablecimiento realizado`.

---

### 10.4. No modelar Resultado como acción innecesaria

Los Resultados se expresan mediante:

* el recorrido alcanzado;
* las guardas;
* la trazabilidad correspondiente;
* y los finales funcionales.

No se utilizan acciones artificiales como:

* `Marcar restablecimiento realizado`;
* `Marcar restablecimiento no realizado`;
* `Marcar Resultado indeterminado`.

Las acciones de conservación de trazabilidad o Resultado representan actuaciones funcionales diferenciadas y no simples etiquetas utilizadas para sustituir un estado final.

De este modo se mantiene la diferencia entre:

**acción realizada**

y:

**Resultado funcional alcanzado**.

---

### 10.5. Estado indeterminado como recorrido de primer nivel

El:

`Resultado inicialmente indeterminado`

dispone de un recorrido funcional propio y visible.

No se representa como un simple error lateral.

El recorrido incorpora:

* ausencia inicial de Resultado definitivo;
* conservación de trazabilidad;
* tratamiento de incidencia;
* prohibición de repetición automática mientras una modificación previa pueda haberse producido;
* intento posterior de determinar el estado efectivo;
* y tres posibles evoluciones:
  * `[realizado]`;
  * `[no realizado]`;
  * `[sigue indeterminado]`.

Cuando posteriormente se determina:

`[realizado]`

el recorrido converge con el restablecimiento realizado antes de:

`Establecer carácter provisional`.

Cuando se determina:

`[no realizado]`

se actualiza la trazabilidad y el recorrido converge hacia:

`Restablecimiento no realizado`.

Cuando:

`[sigue indeterminado]`

se conserva expresamente dicho estado y se alcanza su final funcional propio.

---

### 10.6. Ausencia de concurrencia

La representación vigente no utiliza:

* `Fork Node`;
* `Join Node`;
* ni recorridos paralelos.

No existe una fuente funcional que establezca concurrencia necesaria entre:

* trazabilidad;
* tratamiento de incidencias;
* comunicación;
* comprobaciones;
* ni determinación del estado.

La posibilidad de que una futura implementación ejecute técnicamente determinadas operaciones de forma paralela o asíncrona no modifica esta decisión funcional.

---

### 10.7. Uso de `Merge Node`

Los `Merge Node` de la representación se utilizan únicamente para converger recorridos alternativos mutuamente excluyentes que vuelven legítimamente a una misma continuidad funcional.

Se utilizan para representar, entre otros casos:

* convergencia de recorridos que terminan antes de una posible modificación;
* convergencia final de recorridos cuyo estado puede determinarse como `Restablecimiento no realizado`;
* convergencia entre restablecimiento realizado inmediatamente y realizado tras resolver un estado indeterminado;
* convergencia de mecanismos de comunicación permitidos;
* convergencia de incidencias de comunicación;
* y convergencia de los distintos Resultados de comunicación antes de conservar su Resultado.

Los `Merge Node` no:

* convierten Resultados diferentes en equivalentes;
* hacen desaparecer el estado indeterminado;
* transforman una incidencia de comunicación en fallo del restablecimiento;
* ni sustituyen una sincronización concurrente.

---

### 10.8. Guardas funcionales

Las guardas deberán utilizar expresiones semánticas breves y coherentes con la representación vigente.

Se utilizarán, según corresponda:

* `[Usuario identificado]`;
* `[Usuario no identificado]`;
* `[contexto administrativo]`;
* `[contexto no administrativo]`;
* `[autorizado]`;
* `[no autorizado]`;
* `[autorización no determinable]`;
* `[causa suficiente]`;
* `[causa insuficiente]`;
* `[condiciones permiten restablecimiento]`;
* `[condiciones no permiten restablecimiento]`;
* `[realizado]`;
* `[no realizado]`;
* `[indeterminado]`;
* `[sigue indeterminado]`;
* `[comunicación procede]`;
* `[comunicación no procede]`;
* `[mecanismo permitido y adecuado]`;
* `[mecanismo no permitido o no adecuado]`;
* `[mecanismo alternativo disponible]`;
* `[sin mecanismo permitido]`;
* `[comunicación completada]`;
* `[comunicación no completada]`.

No se utilizarán guardas técnicas como:

* `[HTTP 200]`;
* `[token != null]`;
* `[commit ok]`;
* `[exception]`;
* ni equivalentes.

---

### 10.9. Credenciales provisionales

El carácter provisional resulta visible en el recorrido correspondiente a:

`Restablecimiento realizado`

mediante la acción:

`Establecer carácter provisional`.

Esta acción solo puede alcanzarse cuando el estado efectivo ha sido determinado como:

`[realizado]`.

También puede alcanzarse cuando un estado inicialmente indeterminado se resuelve posteriormente como:

`[realizado]`.

No se representa dentro de `DA-004` el cambio posterior de dichas credenciales.

La sustitución posterior permanece como consecuencia funcional trazable hacia:

`CU-004 — Cambiar credenciales`.

---

### 10.10. Comunicación como subrecorrido del mismo diagrama

La comunicación permanecerá dentro de `DA-004` porque constituye una consecuencia funcional relevante del restablecimiento y su Resultado debe mantenerse separado del Resultado principal.

Sin embargo, no deberá reproducirse internamente todo:

`PRC-014 — Gestionar una comunicación`.

`DA-004` representará únicamente lo necesario para comprender:

* qué condiciones funcionales y de seguridad debe cumplir la comunicación;
* si existe un mecanismo permitido y suficientemente adecuado;
* si puede utilizarse un mecanismo alternativo;
* si la comunicación se completa;
* cómo se trata su incidencia cuando no puede completarse;
* y que su Resultado permanece separado del Resultado del restablecimiento.

La gestión detallada de:

* programación;
* intentos;
* reintentos;
* destinatarios;
* canales;
* y demás comportamiento transversal

continuará bajo responsabilidad de `PRC-014` y sus fuentes asociadas.

---

### 10.11. Autorización como comprobación, no como gestión

`DA-004` representará:

`Comprobar autorización efectiva`

pero no desarrollará internamente el comportamiento de:

`PRC-016 — Gestionar asignaciones de seguridad`.

No deberán aparecer acciones como:

* asignar Rol;
* consultar PermisoRol como detalle técnico;
* modificar UsuarioRol;
* crear Permiso;
* ni gestionar vigencias

únicamente para explicar cómo se obtiene la autorización.

El diagrama necesita conocer el Resultado funcional de la comprobación, no reproducir la gestión de seguridad que la hace posible.

---

### 10.12. Granularidad

La granularidad del diagrama diferencia cuatro grandes zonas:

1. **solicitud y validaciones previas**;
2. **aplicación y determinación del estado efectivo**;
3. **tratamiento del estado indeterminado**;
4. **trazabilidad, comunicación y finalización**.

No deberá fragmentarse cada operación en acciones demasiado pequeñas.

Tampoco deberá comprimirse el comportamiento hasta ocultar las decisiones que justifican la existencia de `DA-004`.

---

### 10.13. Criterio canónico de legibilidad

La representación deberá permitir distinguir con claridad:

* la cadena inicial de validaciones;
* los recorridos negativos asociados;
* el bloque central de aplicación del restablecimiento;
* la decisión de tres Resultados;
* el recorrido de estado indeterminado y su resolución;
* el recorrido de comunicación;
* y los finales.

El recorrido de estado indeterminado deberá conservar entidad visual suficiente para no aparecer como una rama residual que oculte su importancia funcional.

---

### 10.14. Ausencia de nuevas decisiones funcionales

La definición de actividades, decisiones, guardas y recorridos realizada en `DA-004` no introduce actualmente ninguna nueva:

* regla de negocio;
* requisito funcional;
* proceso;
* actor;
* Resultado;
* ni concepto del dominio.

Todo el comportamiento representado deriva de las fuentes activas vigentes.

Si durante la planificación o construcción posterior aparece una necesidad funcional no respaldada, deberá detenerse esa parte del diagrama y revisarse primero la fuente responsable.

---

## 11. Correspondencia con la materialización UML

### 11.1. Representación UML

`DA-004` se encuentra materializado en Visual Paradigm 17 mediante un:

`Activity Diagram`.

El nombre visible del diagrama es:

`DA-004 — Restablecer administrativamente credenciales`.

El documento Markdown conserva:

* propósito;
* alcance;
* fuentes;
* trazabilidad;
* nivel de representación;
* decisiones de modelado;
* planificación;
* criterios de validación;
* representación reproducible;
* y estado documental.

Visual Paradigm 17 conserva:

* la representación UML;
* acciones;
* particiones;
* nodos;
* decisiones;
* guardas;
* convergencias;
* flujos de control;
* finales;
* notas UML;
* y Documentation de los elementos relevantes.

El XMI se utiliza como mecanismo auxiliar para contrastar la estructura material del modelo.

La materialización en Visual Paradigm 17 y el XMI deberán mantenerse trazables y coherentes con esta fuente canónica; no constituyen fuentes funcionales o UML independientes.

---

### 11.2. Paquete y ubicación dentro del modelo

`DA-004` se integra dentro de la organización vigente de diagramas de actividad del modelo de Visual Paradigm 17.

No se ha creado una estructura de paquetes específica únicamente para este diagrama.

La ubicación material del diagrama no sustituye:

* su identificador;
* su nombre;
* ni su trazabilidad documental.

La identificación estable continúa siendo:

`DA-004 — Restablecer administrativamente credenciales`.

---

### 11.3. Particiones

La representación vigente utiliza las siguientes `Activity Partition`:

1. `Administrador del Sistema`;
2. `Sistema`;
3. `Usuario`.

Las particiones corresponden a responsabilidades funcionales justificadas por el comportamiento.

En particular:

* `Administrador del Sistema` representa al actor principal que inicia la actuación;
* `Sistema` concentra las responsabilidades funcionales internas;
* `Usuario` participa cuando actúa como destinatario externo de la comunicación.

La partición `Sistema` no representa un actor UML ni una clase o componente técnico.

No se incorporan particiones adicionales sin una fuente funcional o de diseño que justifique su responsabilidad diferenciada.

---

### 11.4. Acciones

Las acciones deberán crearse con denominaciones funcionales suficientemente claras.

No será necesario mostrar en el nombre visible los identificadores auxiliares:

`A01`, `A02`, ..., `A25`.

Dichos identificadores existen únicamente para facilitar:

* planificación;
* revisión;
* trazabilidad interna del documento;
* y construcción progresiva.

Por ejemplo, deberá utilizarse:

`Comprobar autorización efectiva`

y no:

`A04 — Comprobar autorización efectiva`

como nombre visible de la `Action`, salvo que durante la construcción se demuestre una necesidad documental real de conservar el identificador.

---

### 11.5. Decisiones

Los `Decision Node` no deberán recibir nombres artificiales cuando su significado pueda comprenderse mediante:

* acción precedente;
* guardas de salida;
* disposición;
* y Documentation.

La guía de construcción podrá utilizar identificadores auxiliares `D01–D11` para localizar las decisiones.

Dichos identificadores no deberán convertirse necesariamente en texto visible dentro del diagrama.

Las guardas deberán corresponderse con las condiciones funcionales vigentes, incluyendo:

* identificación;
* contexto administrativo;
* autorización efectiva;
* causa funcional;
* condiciones del restablecimiento;
* estado efectivo;
* resolución del estado indeterminado;
* procedencia de la comunicación;
* adecuación del mecanismo;
* disponibilidad de mecanismo alternativo;
* y Resultado del intento de comunicación.

Las denominaciones definitivas deberán evitar:

* guardas excesivamente largas;
* guardas ambiguas;
* negaciones difíciles de seguir;
* y expresiones técnicamente orientadas.

---

### 11.6. Merge Node

La representación vigente utiliza `Merge Node` únicamente cuando recorridos alternativos mutuamente excluyentes vuelven legítimamente a una misma continuidad funcional.

Se comprueba especialmente que:

* no se confundan con `Join Node`;
* no oculten Resultados funcionalmente distintos;
* no eliminen el significado del estado indeterminado;
* no transformen una incidencia en un Resultado diferente;
* y no provoquen que un recorrido negativo continúe como si el restablecimiento hubiera sido satisfactorio.

Los `Merge Node` utilizados corresponden a convergencias funcionales identificadas durante la planificación y verificadas posteriormente mediante revisión visual y XMI.

---

### 11.7. Fork y Join

La representación vigente no utiliza:

* `Fork Node`;
* ni `Join Node`.

Las fuentes responsables no establecen concurrencia funcional necesaria para:

* comprobaciones;
* trazabilidad;
* tratamiento de incidencias;
* determinación del estado;
* ni comunicación.

La ausencia de estos nodos es deliberada.

No deberá interpretarse una posible ejecución técnica asíncrona futura como justificación retrospectiva para introducir concurrencia en este diagrama funcional.

---

### 11.8. Nodos finales

La representación vigente utiliza finales funcionales diferenciados que permiten reconocer:

* `Restablecimiento realizado`;
* `Restablecimiento no realizado`;
* y permanencia de un estado indeterminado.

El Resultado de comunicación permanece diferenciado sin crear un `Activity Final` independiente para cada combinación posible.

Los distintos recorridos de comunicación convergen, cuando corresponde, antes del final de:

`Restablecimiento realizado`

sin alterar dicho Resultado principal.

La solución gráfica conserva:

* significado;
* legibilidad;
* trazabilidad;
* y ausencia de ambigüedad relevante entre los Resultados principales.

---

### 11.9. Notas UML

La representación vigente utiliza notas UML únicamente cuando aportan una aclaración funcional relevante que no resulta suficientemente visible mediante la estructura del flujo.

Se incorporan dos notas principales:

1. prohibición de repetir automáticamente el restablecimiento mientras exista posibilidad de que el intento anterior haya modificado efectivamente las credenciales;
2. independencia entre el Resultado del restablecimiento y el Resultado de la comunicación.

Las notas:

* complementan la estructura;
* no sustituyen decisiones UML;
* no introducen nuevas reglas;
* y no reproducen innecesariamente requisitos o reglas completas.

El carácter provisional de las credenciales se representa mediante:

`Establecer carácter provisional`

por lo que no necesita una nota UML independiente.

La exclusión del cambio posterior mediante:

`CU-004 — Cambiar credenciales`

permanece documentada en el Markdown y en la trazabilidad del diagrama sin requerir una nota adicional.

---

### 11.10. Documentation de los elementos

La documentación de los elementos conserva su significado, responsabilidad, entradas, salidas y guardas. Las acciones, decisiones y flujos se interpretan según las definiciones de esta ficha.


## 12. Correspondencia con el modelo

### 12.1. Correspondencia documental

La trazabilidad principal de `DA-004` es:

`RF-SEG-007 — Restablecer administrativamente credenciales`

→ `RN-SEG-013 — Restablecimiento administrativo de credenciales`

→ `CU-005 — Restablecer administrativamente credenciales`

→ `DA-004 — Restablecer administrativamente credenciales`.

Esta cadena expresa trazabilidad documental.

No implica una transformación uno a uno entre los elementos de cada fuente.

---

### 12.2. Fuentes transversales

Además de la cadena principal, se conservan las relaciones relevantes con:

* reglas vigentes de autorización y seguridad;
* `RN-SEG-012`;
* `RN-AUD-003 — Auditoría de acciones relevantes`;
* reglas vigentes de notificaciones y comunicaciones;
* `PRC-014 — Gestionar una comunicación`;
* `PRC-016 — Gestionar asignaciones de seguridad`;
* `CU-001`;
* `CU-003`;
* `CU-004`;
* `DOM-000–003`;
* `ARQ-000`;
* `NOM-002`;
* y `DA-000`.

Estas relaciones se interpretan únicamente dentro de la responsabilidad concreta de cada fuente.

No convierten a dichas fuentes en partes internas del Activity Diagram.

---

### 12.3. Correspondencia con actores

La representación reutiliza conceptualmente:

`Administrador del Sistema`

como actor principal.

También reutiliza:

`Usuario`

cuando participa como destinatario externo de la comunicación.

No aparecen como actores UML:

* `Sistema`;
* `Auditoria`;
* `Notificacion`;
* `Credencial`;
* `PRC-014`;
* `PRC-016`;
* ni mecanismos internos.

La utilización de:

`Sistema`

como `Activity Partition`

representa responsabilidad funcional del Sistema y no lo convierte en actor UML.

---

### 12.4. Correspondencia con conceptos del dominio

El diagrama utiliza funcionalmente conceptos como:

* `Usuario`;
* credenciales;
* credenciales provisionales;
* identidad de acceso;
* autorización;
* Resultado;
* incidencia;
* trazabilidad;
* `Auditoria`;
* `Notificacion`;
* canal;
* y comunicación.

Su aparición en el Activity Diagram no implica automáticamente:

* clase UML;
* entidad persistente;
* tabla;
* componente;
* servicio;
* ni agregado.

La correspondencia estructural futura continuará bajo responsabilidad de las fases correspondientes al modelo conceptual, clases y datos.

---

### 12.5. Correspondencia con `CU-005`

`CU-005` mantiene la responsabilidad sobre:

* objetivo;
* actores;
* disparador;
* precondiciones;
* flujo;
* alternativas;
* excepciones;
* postcondiciones;
* Resultados;
* reglas;
* requisitos;
* criterios de aceptación;
* y relaciones funcionales.

`DA-004` aporta la representación gráfica complementaria de sus recorridos funcionalmente relevantes.

Durante la construcción y revisión se han contrastado las posibles discrepancias primero con:

`CU-005`

y, cuando ha correspondido, con:

`RF-SEG-007`

y:

`RN-SEG-013`.

Las discrepancias detectadas no se han resuelto introduciendo silenciosamente nuevas decisiones únicamente dentro del Activity Diagram.

---

### 12.6. Correspondencia con `PRC-016`

`PRC-016 — Gestionar asignaciones de seguridad`

constituye una referencia transversal para la gestión de las condiciones de seguridad que permiten determinar la autorización efectiva.

`DA-004` representa únicamente:

`Comprobar autorización efectiva`.

No reproduce el flujo interno mediante el que se gestionan:

* Roles;
* Permisos;
* asignaciones;
* ámbitos;
* vigencias;
* o Estados.

La representación necesita el Resultado funcional de la comprobación, no desarrollar el proceso completo de gestión de asignaciones de seguridad.

---

### 12.7. Correspondencia con `PRC-014`

`PRC-014 — Gestionar una comunicación`

constituye la referencia transversal para la gestión de una comunicación.

`DA-004` representa únicamente la parte necesaria para comprender la comunicación originada por el restablecimiento administrativo.

No reproduce mecánicamente toda la estructura de `PRC-014`.

Se conserva especialmente:

**Resultado del restablecimiento**

≠

**Resultado de comunicación**.

Una incidencia o Resultado no satisfactorio de comunicación no modifica automáticamente el estado efectivo previamente determinado del restablecimiento.

---

### 12.8. Correspondencia con `CU-004`

El recorrido satisfactorio de `DA-004` puede producir credenciales provisionales que deberán ser sustituidas posteriormente mediante:

`CU-004 — Cambiar credenciales`.

Ese comportamiento posterior no forma parte del Activity Diagram.

La relación se mantiene exclusivamente como:

* consecuencia funcional;
* referencia documental;
* y trazabilidad.

`DA-004` no representa acciones propias de `CU-004`.

---

### 12.9. Correspondencia con Sequence Diagram

La creación de `DA-004` no determinó automáticamente la creación de un Sequence Diagram.

La necesidad de dicho Sequence Diagram fue evaluada posteriormente e independientemente conforme a:

`DS-000 — Marco de diagramas de secuencia`.

La evaluación justificó la creación de:

`DS-005 — Restablecer administrativamente credenciales`.

Por tanto:

`DA-004 existente`

no implicaba:

`DS obligatorio`.

La creación posterior de `DS-005` confirma únicamente que, después de realizar la evaluación independiente, se determinó que la perspectiva temporal de interacción aportaba valor adicional suficiente.

`DA-004`

y:

`DS-005`

representan perspectivas complementarias del mismo comportamiento.

No deberá transformarse mecánicamente:

* cada partición en lifeline;
* cada acción en mensaje;
* cada decisión en Combined Fragment;
* ni cada `Control Flow` en interacción temporal.

La correspondencia deberá derivarse del:

**significado funcional**.

---

### 12.10. Correspondencia material

La fuente consolidada define el comportamiento del Activity Diagram. La presencia de su representación está comprobada en `cursos(1).xmi`; los antecedentes de revisión permanecen en la documentación de trabajo.


## 13. Criterios de validación

Los siguientes criterios definen las condiciones de validación funcional, documental y UML del diagrama.

### 13.1. Justificación y fuentes

1. La existencia del diagrama aporta claridad adicional respecto del texto de `CU-005`.
2. `CU-005` permanece identificado como fuente funcional principal.
3. `RF-SEG-007` y `RN-SEG-013` resultan correctamente trazables.
4. Las fuentes transversales se utilizan únicamente dentro de su responsabilidad.
5. La documentación histórica no introduce comportamiento no respaldado por fuentes vigentes.

**Resultado de revisión:** satisfecho.

---

### 13.2. Nivel

6. El diagrama permanece en nivel funcional o conceptual.
7. No aparecen controladores, endpoints, servicios técnicos, repositorios, tablas ni componentes de implementación.
8. Las acciones expresan comportamiento funcional.
9. Las responsabilidades conceptuales no se interpretan automáticamente como clases o componentes.

**Resultado de revisión:** satisfecho.

---

### 13.3. Particiones

10. Se utilizan únicamente las particiones que aportan claridad.
11. `Administrador del Sistema` representa al actor principal.
12. `Usuario` representa su participación externa cuando recibe la comunicación.
13. `Sistema` representa responsabilidad funcional y no actor UML.
14. No se crean particiones artificiales para `Auditoria`, `Notificacion`, credenciales, PRC o mecanismos internos.

**Resultado de revisión:** satisfecho.

---

### 13.4. Validaciones previas

15. El flujo comienza con la solicitud del `Administrador del Sistema`.
16. El `Usuario` debe identificarse inequívocamente antes de cualquier modificación posible.
17. Se comprueba el contexto de `Administrador del Sistema`.
18. Se comprueba autorización efectiva suficiente.
19. Se comprueba causa funcional suficiente.
20. Se comprueban las condiciones funcionales aplicables.
21. Los recorridos negativos anteriores al intento de modificación terminan sin considerar restablecidas las credenciales.

**Resultado de revisión:** satisfecho.

---

### 13.5. Estado efectivo

22. El intento de restablecimiento permanece diferenciado de su Resultado.
23. Después del intento puede distinguirse:
  * realizado;
  * no realizado;
  * indeterminado.
24. `Restablecimiento realizado` implica credenciales o evidencias sustitutorias efectivamente establecidas.
25. Dichas credenciales quedan representadas funcionalmente como provisionales.
26. `Restablecimiento no realizado` no produce credenciales provisionales ficticias.
27. Un estado indeterminado no se representa automáticamente como éxito.
28. Tampoco se representa automáticamente como fracaso.
29. El diagrama impide interpretar una repetición automática como comportamiento permitido mientras exista posibilidad de modificación previa.

**Resultado de revisión:** satisfecho.

---

### 13.6. Resolución del estado indeterminado

30. El estado inicialmente indeterminado dispone de un recorrido visible.
31. El recorrido permite intentar determinar posteriormente el estado efectivo.
32. Puede evolucionar hacia:
  * realizado;
  * no realizado;
  * sigue indeterminado.
33. La convergencia hacia realizado solo ocurre cuando dicho estado ha sido determinado.
34. La convergencia hacia no realizado solo ocurre cuando puede determinarse que no hubo modificación.
35. Si continúa indeterminado, el diagrama no inventa un Resultado definitivo.

**Resultado de revisión:** satisfecho.

---

### 13.7. Excepciones e interrupciones

36. Las interrupciones anteriores a cualquier posible modificación se distinguen de las posteriores.
37. Un fallo posterior a una posible modificación puede conducir a estado indeterminado.
38. Un fallo de trazabilidad no reinterpreta automáticamente el estado efectivo.
39. Un fallo de comunicación no reinterpreta automáticamente el Resultado del restablecimiento.
40. No existe un recorrido genérico de `Error` que elimine estas diferencias.
41. No se representa cancelación voluntaria porque las fuentes actuales no la establecen.

**Resultado de revisión:** satisfecho.

---

### 13.8. Comunicación

42. Después de un `Restablecimiento realizado`, el Sistema determina las condiciones necesarias para informar al `Usuario`.
43. El diagrama distingue si la comunicación resulta procedente conforme a las condiciones funcionales aplicables.
44. Cuando la comunicación no resulta procedente, dicha situación no se trata artificialmente como incidencia.
45. Cuando la comunicación resulta procedente, se distingue si existe un mecanismo permitido y suficientemente adecuado.
46. Cuando el mecanismo inicialmente considerado no resulta permitido o adecuado, puede contemplarse un mecanismo alternativo permitido.
47. No se utiliza un mecanismo inadecuado únicamente para completar el flujo.
48. Cuando no existe mecanismo permitido, se trata la incidencia sin exponer información sensible.
49. Un intento de comunicación no completado no se considera entrega satisfactoria.
50. Cuando la comunicación se completa, el `Usuario` aparece como destinatario mediante `Recibir información de restablecimiento`.
51. El Resultado de comunicación se mantiene diferenciado del Resultado del restablecimiento.
52. Puede existir:
    `Restablecimiento realizado`
    con comunicación no realizada, pendiente, no confirmada o fallida.
53. Un problema de comunicación no transforma:
    `Restablecimiento realizado`
    en:
    `Restablecimiento no realizado`.

**Resultado de revisión:** satisfecho.

---

### 13.9. UML

54. Los `Decision Node` representan condiciones funcionales reales.
55. Las guardas son comprensibles y mutuamente coherentes.
56. Los `Merge Node` se utilizan solo para convergencias reales.
57. No se utilizan `Fork Node` ni `Join Node` sin concurrencia funcional justificada.
58. Las convergencias no eliminan diferencias entre Resultados.
59. Los finales permiten interpretar el Resultado alcanzado.
60. Los identificadores auxiliares `Axx` y `Dxx` no generan ruido visual innecesario.
61. Las notas UML complementan y no sustituyen comportamiento estructural.

**Resultado de revisión:** satisfecho.

---

### 13.10. Correspondencia documental

62. El documento Markdown y el diagrama representan el mismo comportamiento.
63. Cada elemento UML relevante dispone de documentación suficiente.
64. La documentación de los elementos se introdujo durante la construcción.
65. Los actores existentes se reutilizan cuando representan el mismo concepto.
66. No se crean clases, actores, servicios o componentes nuevos sin fuente responsable.
67. `CU-004` permanece fuera del flujo de `DA-004`.
68. `PRC-014` y `PRC-016` no son reproducidos íntegramente dentro del diagrama.
69. La trazabilidad principal puede seguirse como:
    `RF-SEG-007 → RN-SEG-013 → CU-005 → DA-004`.

**Resultado de revisión:** satisfecho.

---

### 13.11. Revisión visual y XMI

70. El recorrido principal puede seguirse visualmente sin ambigüedad relevante.
71. Los recorridos negativos no generan cruces que impidan interpretar su destino.
72. La zona de estado indeterminado dispone de espacio suficiente.
73. La comunicación no oculta ni mezcla el Resultado principal.
74. No existen solapamientos que impidan leer acciones, guardas o flujos.
75. La estructura del XMI revisado corresponde suficientemente con el diagrama.
76. La revisión mediante XMI se mantiene diferenciada de la revisión visual.
77. Las diferencias detectadas entre la fuente canónica y su materialización Visual Paradigm/XMI han sido analizadas y corregidas antes de considerar satisfecho el criterio correspondiente.

**Resultado de revisión:** satisfecho.

---


## 14. Criterios canónicos de estructura y legibilidad

### 14.1. Criterio general

La representación de:

`DA-004 — Restablecer administrativamente credenciales`

mantiene los siguientes criterios de legibilidad:

* legibilidad del recorrido principal;
* separación entre responsabilidades;
* visibilidad de los recorridos negativos;
* tratamiento destacado del estado indeterminado;
* separación entre Resultado del restablecimiento y Resultado de comunicación;
* espacio suficiente para alternativas y convergencias;
* y ausencia de cruces innecesarios que dificulten la interpretación.

La planificación espacial no constituye una fuente funcional independiente.

Su finalidad es materializar de forma comprensible el comportamiento definido por las fuentes vigentes.

---

### 14.2. Orientación general

El diagrama utiliza:

* tres particiones verticales;
* recorrido general de arriba hacia abajo;
* eje funcional principal situado en la partición `Sistema`;
* recorridos de finalización sin restablecimiento hacia la zona izquierda de `Sistema`;
* tratamiento del estado indeterminado hacia la zona derecha del eje principal;
* y participación de `Usuario` en la zona final de comunicación.

La disposición general es:

`Administrador del Sistema | Sistema | Usuario`.

---

### 14.3. Partición `Administrador del Sistema`

La partición:

`Administrador del Sistema`

se sitúa a la izquierda.

Contiene:

* `Initial Node`;
* `Solicitar restablecimiento administrativo`.

Su anchura se mantiene reducida respecto de `Sistema` porque la intervención directa del actor principal se concentra en el inicio del comportamiento.

---

### 14.4. Partición `Sistema`

La partición:

`Sistema`

ocupa la mayor parte del diagrama.

Contiene:

* validaciones previas;
* comprobación de autorización;
* comprobación de causa;
* condiciones del restablecimiento;
* intento de restablecimiento;
* determinación del estado efectivo;
* trazabilidad;
* incidencias;
* resolución del estado indeterminado;
* establecimiento del carácter provisional;
* condiciones y mecanismos de comunicación;
* intento de comunicación;
* conservación de su Resultado;
* convergencias;
* decisiones;
* y finales funcionales correspondientes.

Su mayor anchura permite representar recorridos alternativos sin convertirlos artificialmente en comportamiento concurrente.

---

### 14.5. Partición `Usuario`

La partición:

`Usuario`

se sitúa a la derecha.

Su participación queda limitada a:

`Recibir información de restablecimiento`.

Esta disposición hace visible que el Usuario:

* no inicia el restablecimiento administrativo;
* no autoriza la actuación;
* no determina su Resultado;
* y participa como destinatario externo cuando la comunicación puede completarse.

---

### 14.6. Zona de validaciones previas

La zona superior de `Sistema` contiene secuencialmente:

1. `Identificar Usuario afectado`;
2. comprobación de identificación inequívoca;
3. `Comprobar contexto administrativo`;
4. comprobación del contexto;
5. `Comprobar autorización efectiva`;
6. comprobación de autorización;
7. `Comprobar causa funcional`;
8. comprobación de causa;
9. `Determinar condiciones del restablecimiento`;
10. comprobación de las condiciones aplicables.

Los recorridos que pueden determinarse como negativos antes de cualquier posible modificación se desplazan hacia un corredor común situado a la izquierda.

---

### 14.7. Corredor de finalización sin restablecimiento

Los recorridos negativos previos convergen funcionalmente hacia:

`Conservar trazabilidad de finalización sin restablecimiento`.

La imposibilidad de determinar la autorización recibe previamente un tratamiento específico mediante:

`Tratar incidencia de autorización`.

El corredor permite terminar como:

`Restablecimiento no realizado`

sin confundir:

* rechazo funcional;
* falta de autorización;
* incidencia al determinar autorización;
* causa insuficiente;
* condiciones que impiden continuar;
* ni ausencia de identificación suficiente.

La convergencia expresa un Resultado común, no igualdad entre sus causas.

---

### 14.8. Zona de aplicación y determinación del estado efectivo

Cuando las condiciones permiten continuar se representa:

`Aplicar restablecimiento`

→ `Determinar estado efectivo`.

A continuación se distinguen:

* `[realizado]`;
* `[no realizado]`;
* `[indeterminado]`.

Esta decisión constituye uno de los puntos estructurales principales del diagrama.

---

### 14.9. Recorrido `Restablecimiento no realizado`

Cuando el intento puede determinarse como no realizado se conserva:

`Conservar trazabilidad del restablecimiento no realizado`.

Cuando una actuación inicialmente indeterminada se determina posteriormente como no realizada se utiliza:

`Actualizar trazabilidad como restablecimiento no realizado`.

Ambos recorridos pueden terminar en el mismo `Activity Final` de:

`Restablecimiento no realizado`

porque comparten Resultado funcional, aunque preservan trazabilidad diferente.

---

### 14.10. Zona del estado indeterminado

La zona situada a la derecha del eje central se reserva expresamente para el estado inicialmente indeterminado.

Su recorrido comprende:

`Conservar trazabilidad del estado indeterminado`

→ `Tratar incidencia de estado indeterminado`

→ `Intentar resolver estado indeterminado`

→ decisión sobre el estado posteriormente determinado.

Se distinguen:

* `[realizado]`;
* `[no realizado]`;
* `[sigue indeterminado]`.

Cuando sigue indeterminado se ejecuta:

`Conservar estado indeterminado`

y se alcanza un `Activity Final` propio.

Este final permanece visual y semánticamente separado de:

`Restablecimiento no realizado`.

---

### 14.11. Prohibición de repetición automática

La zona del estado indeterminado incorpora una nota UML con el contenido:

`Mientras exista posibilidad de que el intento previo haya modificado efectivamente las credenciales, el restablecimiento no deberá repetirse automáticamente.`

La nota refuerza una condición funcional relevante sin introducir una acción artificial.

---

### 14.12. Convergencia de restablecimiento realizado

Los recorridos:

* realizado inmediatamente;
* realizado después de resolver un estado inicialmente indeterminado;

convergen antes de:

`Establecer carácter provisional`.

De esta forma, ambos comparten posteriormente:

* carácter provisional;
* trazabilidad del restablecimiento realizado;
* y recorrido de comunicación.

La convergencia no elimina la trazabilidad previa de cada recorrido.

---

### 14.13. Zona de comunicación

Después de:

`Establecer carácter provisional`

el recorrido continúa mediante:

`Conservar trazabilidad del restablecimiento realizado`

→ `Determinar condiciones de comunicación`

→ `¿Procede comunicación al Usuario?`.

Cuando:

`[comunicación no procede]`

el recorrido continúa hacia la conservación del Resultado de comunicación sin generar una incidencia artificial.

Cuando:

`[comunicación procede]`

el recorrido continúa hacia:

`Determinar mecanismo de comunicación permitido`.

Esta decisión mantiene la representación alineada con `CU-005`, que condiciona la comunicación posterior a que corresponda funcionalmente.

---

### 14.14. Mecanismo de comunicación

Después de:

`Determinar mecanismo de comunicación permitido`

se evalúa:

`¿Mecanismo permitido y adecuado?`.

Las guardas son:

* `[mecanismo permitido y adecuado]`;
* `[mecanismo no permitido o no adecuado]`.

Cuando el mecanismo considerado no resulta permitido o suficientemente adecuado se ejecuta:

`Determinar mecanismo alternativo permitido`.

Posteriormente se evalúa:

`¿Existe mecanismo alternativo permitido?`.

Las alternativas permiten distinguir:

* existencia de mecanismo alternativo disponible;
* ausencia de mecanismo permitido.

---

### 14.15. Convergencia hacia la comunicación

Los recorridos:

* mecanismo inicialmente permitido y adecuado;
* mecanismo alternativo disponible;

convergen antes de:

`Comunicar restablecimiento`.

La convergencia expresa que ambos permiten realizar funcionalmente el mismo intento de comunicación.

No representa sincronización ni concurrencia.

---

### 14.16. Resultado del intento de comunicación

Después de:

`Comunicar restablecimiento`

se evalúa:

`¿Comunicación completada?`.

Cuando la comunicación se completa, el flujo alcanza:

`Recibir información de restablecimiento`

en la partición `Usuario`.

Cuando no se completa, el recorrido converge con la ausencia de mecanismo permitido antes de:

`Tratar incidencia de comunicación`.

---

### 14.17. Participación final del `Usuario`

La acción:

`Recibir información de restablecimiento`

representa la participación externa del Usuario cuando la comunicación se completa.

Después de esta acción, el flujo retorna a `Sistema` para conservar el Resultado de comunicación.

No se representa:

`Cambiar credenciales`

porque dicho comportamiento corresponde a:

`CU-004 — Cambiar credenciales`.

---

### 14.18. Separación entre Resultados

Los recorridos correspondientes a:

* comunicación completada;
* comunicación necesaria pero no completada;
* ausencia de mecanismo permitido;
* y comunicación no procedente

convergen finalmente antes de:

`Conservar Resultado de comunicación`.

La convergencia no significa que sus Resultados de comunicación sean equivalentes.

Permite continuar hacia un mismo tratamiento de conservación manteniendo el Resultado real alcanzado.

En particular:

`[comunicación no procede]`

no constituye una incidencia y alcanza directamente la convergencia de Resultados de comunicación.

Los recorridos derivados de:

* `[sin mecanismo permitido]`;
* y `[comunicación no completada]`

pasan previamente por:

`Tratar incidencia de comunicación`.

El diagrama incorpora además una nota UML que establece:

`El Resultado de la comunicación es independiente del Resultado del restablecimiento. Una comunicación no realizada, pendiente, no confirmada o fallida no transforma un Restablecimiento realizado en Restablecimiento no realizado.`

Esta estructura permite conservar simultáneamente:

**Restablecimiento realizado**

y el:

**Resultado real de comunicación**

sin convertir uno en condición artificial del otro.

---

### 14.19. Final de restablecimiento realizado

Después de:

`Conservar Resultado de comunicación`

se alcanza el `Activity Final` correspondiente a:

`Restablecimiento realizado`.

No se crean finales diferentes para cada Resultado de comunicación porque:

* el Resultado principal del restablecimiento ya ha sido determinado;
* la comunicación constituye un Resultado diferenciado;
* y una incidencia posterior de comunicación no revierte el restablecimiento efectivo.

---

### 14.20. Ausencia de concurrencia

La representación no utiliza:

* `Fork Node`;
* `Join Node`.

Todos los recorridos alternativos se modelan mediante:

* `Decision Node`;
* guardas;
* `Merge Node`;
* y `Control Flow`.

No se ha identificado concurrencia funcional que justifique bifurcación o sincronización.

---

### 14.21. Resultado de la estructura canónica

La estructura canónica permite identificar en el Activity Diagram:

1. inicio administrativo;
2. validaciones previas;
3. finalización sin restablecimiento;
4. intento de restablecimiento;
5. determinación del estado efectivo;
6. tratamiento del estado indeterminado;
7. convergencia del Resultado realizado;
8. carácter provisional;
9. trazabilidad;
10. gestión de comunicación;
11. participación del Usuario;
12. separación de Resultados;
13. y tres terminaciones funcionales principales.


---

## 15. Estado y alcance documental

Estado: **Consolidado**. La ficha conserva la definición funcional y UML consolidada de su fuente. La selección entregada al tutor es provisional como conjunto.

Los criterios de validación expresan las condiciones del diseño; esta edición documental no acredita pruebas de aplicación ejecutadas. La presencia del diagrama se ha comprobado en `cursos(1).xmi`; no se ha repetido una revisión visual ni una validación exhaustiva de todos sus elementos.

La representación es conceptual. Los mecanismos técnicos de autenticación, persistencia, protección de credenciales, recuperación y comunicación se concretan en sus documentos responsables.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
