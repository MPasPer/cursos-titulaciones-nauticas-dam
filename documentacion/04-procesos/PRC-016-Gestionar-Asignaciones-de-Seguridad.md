# PRC-016 — Gestionar asignaciones de seguridad

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Gestionar asignaciones de seguridad |
| **Identificador** | `PRC-016` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-23 |
| **Última revisión** | 2026-10-16 |
| **Descripción** | Define el proceso funcional mediante el que se gestionan las asignaciones de Roles a Usuarios y de Permisos a Roles, sus ámbitos, vigencia, autorización efectiva, modificaciones, bajas e histórico. |
| **Documentos relacionados** | `PRC-000` · `PRC-011` · `PRC-012` · `PRC-013` · `PRC-014` · `PRC-015` · `PRC-017` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | seguridad, Usuario, Rol, Permiso, UsuarioRol, PermisoRol, ámbito, autorización, vigencia, baja |


**Actualización terminológica 2026-10-16:** se utiliza «por defecto» para los valores de Configuracion. El UsuarioRol del Rol por defecto se mantiene diferenciado de la referencia configurada; Configuracion puede aportar valores por defecto para sus distintos ámbitos responsables. La corrección conserva reglas, participantes, orden, tipos, extremos y estructura de los diagramas, y actualiza nombres, guardas y Documentation cuando contenían la denominación anterior. Los cierres materiales previos acreditan la redacción exportada en aquel momento; la nueva rotulación y Documentation de DA-066 requieren traslado al modelo y recontraste antes de afirmar coincidencia exacta actual. DS-018 sigue 0.1 En elaboración y su construcción continúa con la guía corregida. DA-067 sigue 0.1 En elaboración; su paso de valoración de efectos usa ya «Rol por defecto». No se añade un DS de CU-068 ni se inicia diseño técnico de Configuracion.

---

## Índice

1. [Propósito](#1-propósito)
2. [Alcance](#2-alcance)
3. [Inicio](#3-inicio)
4. [Resultado](#4-resultado)
5. [Entradas y salidas](#5-entradas-y-salidas)
6. [Participantes](#6-participantes)
7. [Información y conceptos implicados](#7-información-y-conceptos-implicados)
8. [Actividades principales](#8-actividades-principales)
9. [Decisiones y condiciones](#9-decisiones-y-condiciones)
10. [Excepciones](#10-excepciones)
11. [Requisitos funcionales relacionados](#11-requisitos-funcionales-relacionados)
12. [Reglas de negocio relacionadas](#12-reglas-de-negocio-relacionadas)
13. [Procesos relacionados](#13-procesos-relacionados)
14. [Trazabilidad e histórico funcional](#14-trazabilidad-e-histórico-funcional)
15. [Resultado consolidado del proceso](#15-resultado-consolidado-del-proceso)
16. [Referencias](#16-referencias)

---

## 1. Propósito

### 1.1. Objetivo general

El propósito de `PRC-016 — Gestionar asignaciones de seguridad` es gestionar las relaciones mediante las que los Usuarios adquieren Roles y los Roles disponen de Permisos dentro de los ámbitos funcionales en los que dichas asignaciones resulten válidas.

El proceso deberá permitir representar y conservar, cuando corresponda:

* Usuario;
* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* ámbito;
* vigencia;
* activación;
* desactivación;
* baja;
* autorización efectiva;
* Fechas funcionales;
* histórico de asignaciones;
* y demás información necesaria para interpretar la seguridad funcional.

`PRC-016` deberá mantener diferenciados:

**Usuario**

**Rol**

**Permiso**

**asignación de Rol a Usuario**

**asignación de Permiso a Rol**

**ámbito de aplicación**

**vigencia de la asignación**

**autorización efectiva**

e

**histórico de seguridad**.

---

### 1.2. Principio general de seguridad

La existencia de un Usuario no deberá implicar automáticamente:

* existencia de Rol;
* existencia de Permiso;
* autorización para realizar cualquier operación;
* ni acceso a cualquier ámbito funcional.

Del mismo modo, la existencia de un Rol no deberá implicar automáticamente que:

* se encuentre asignado a un Usuario determinado;
* todos sus Permisos estén activos;
* resulte válido en cualquier ámbito;
* ni pueda utilizarse fuera de las condiciones aplicables.

La existencia de un Permiso tampoco deberá implicar por sí sola que un Usuario se encuentre autorizado para ejercerlo.

La autorización efectiva deberá derivarse de las relaciones y condiciones de seguridad aplicables.

---

### 1.3. Usuario y Persona

Usuario deberá representar la identidad mediante la que se realizan operaciones protegidas en el sistema.

Persona deberá conservar su identidad propia dentro del dominio.

Por tanto:

**Persona**

no equivale a

**Usuario**.

La existencia de una Persona no deberá implicar automáticamente la existencia de Usuario.

La existencia de Usuario tampoco deberá modificar la identidad funcional de Persona.

Cuando exista relación entre ambos conceptos deberá conservarse de forma explícita conforme al modelo de dominio.

---

### 1.4. Rol

Rol deberá representar una agrupación funcional de capacidades de seguridad que pueda asignarse a uno o varios Usuarios cuando corresponda.

Un Rol podrá:

* encontrarse activo o inactivo;
* ser asignable o no asignable según sus condiciones;
* disponer de uno o varios Permisos;
* encontrarse sujeto a ámbito;
* disponer de características protegidas por el sistema;
* y participar en las relaciones de seguridad admitidas.

La mera existencia de Rol no deberá conceder autorización a ningún Usuario mientras no exista la asignación correspondiente.

---

### 1.5. Permiso

Permiso deberá representar una capacidad de seguridad identificable.

Podrá corresponder a la posibilidad de realizar una operación protegida dentro de un determinado contexto funcional.

Un Permiso podrá:

* encontrarse activo o inactivo;
* pertenecer a un bloque funcional cuando corresponda;
* estar protegido por el sistema;
* relacionarse con uno o varios Roles;
* y estar sujeto a las condiciones de seguridad aplicables.

Permiso deberá mantener identidad propia.

No deberá confundirse con:

* Rol;
* UsuarioRol;
* PermisoRol;
* ni autorización efectiva.

---

### 1.6. UsuarioRol

`UsuarioRol` deberá representar la asignación de un Rol a un Usuario.

Deberá permitir determinar, cuando corresponda:

* qué Usuario recibe el Rol;
* qué Rol se asigna;
* ámbito de la asignación;
* inicio de vigencia;
* fin de vigencia;
* Estado;
* origen o causa;
* y demás información funcional necesaria.

La existencia de `UsuarioRol` no deberá eliminar la identidad propia de:

* Usuario;
* ni Rol.

Un Usuario podrá disponer de varios Roles cuando las reglas aplicables lo permitan.

Un Rol podrá encontrarse asignado a varios Usuarios.

---

### 1.7. PermisoRol

`PermisoRol` deberá representar la asignación de un Permiso a un Rol.

Deberá permitir determinar:

* qué Rol recibe el Permiso;
* qué Permiso se asigna;
* Estado de la asignación;
* vigencia cuando corresponda;
* ámbito cuando resulte aplicable;
* y demás condiciones necesarias.

La existencia de `PermisoRol` no deberá sustituir:

* Rol;
* Permiso;
* ni la comprobación de autorización efectiva.

---

### 1.8. Ámbito

El ámbito deberá permitir limitar una asignación o capacidad de seguridad al contexto en el que resulte válida cuando dicha limitación sea necesaria.

Un ámbito podrá depender, según el modelo de dominio y las reglas aplicables, de contextos como:

* Empresa;
* Centro;
* actividad;
* proceso;
* función;
* u otro elemento funcional admitido.

Disponer de un Rol o Permiso en un ámbito no deberá implicar disponer de él en cualquier otro ámbito.

La interpretación del ámbito deberá realizarse a partir de la asignación concreta y no únicamente de la identidad del Usuario.

---

### 1.9. Vigencia

Las asignaciones de seguridad deberán poder estar sujetas a vigencia.

Cuando corresponda deberá poder determinarse:

* Fecha de inicio;
* Fecha de finalización;
* activación;
* desactivación;
* baja;
* y demás hechos temporales relevantes.

Una asignación histórica que haya dejado de estar vigente deberá poder conservarse sin continuar concediendo autorización efectiva.

La finalización de la vigencia no deberá provocar la eliminación del hecho histórico.

---

### 1.10. Autorización efectiva

La autorización efectiva representa el resultado de comprobar las condiciones de seguridad aplicables a una operación protegida.

No deberá deducirse únicamente de:

* existencia de Usuario;
* existencia de Rol;
* existencia de Permiso;
* una asignación histórica;
* ni una relación fuera de su ámbito o vigencia.

Cuando corresponda deberán considerarse conjuntamente:

* Usuario;
* UsuarioRol;
* Rol;
* PermisoRol;
* Permiso;
* Estado;
* ámbito;
* vigencia;
* y demás restricciones aplicables.

Por tanto:

**tener un Rol**

no equivale necesariamente a

**estar autorizado para cualquier operación**.

---

### 1.11. Baja y modificación

Cuando una asignación de seguridad deje de resultar válida deberá poder:

* finalizarse;
* desactivarse;
* darse de baja;
* sustituirse;
* o modificarse mediante el mecanismo funcional correspondiente.

Las actuaciones posteriores no deberán reescribir retroactivamente las asignaciones históricas cuya conservación resulte necesaria.

Cuando una modificación represente un nuevo hecho funcional deberá conservarse de forma que pueda reconstruirse:

* situación anterior;
* cambio realizado;
* Fecha;
* nueva situación;
* y demás contexto relevante.

---

### 1.12. Separación entre autorización y validez funcional

`PRC-016` deberá determinar si un Usuario dispone de autorización de seguridad para realizar una operación protegida.

Sin embargo, disponer de autorización no deberá implicar que la operación sea funcionalmente válida.

Por ejemplo, un Usuario podrá disponer del Permiso necesario para realizar una asignación de Recurso, pero `PRC-011` deberá continuar determinando si el Recurso:

* es adecuado;
* está disponible;
* resulta compatible;
* y puede asignarse funcionalmente.

Por tanto:

**autorización técnica**

no equivale a

**validez funcional de la operación**.

La autorización de seguridad tampoco deberá interpretarse como habilitación funcional de una capacidad configurable.

Cuando una operación pertenezca a una funcionalidad cuya disponibilidad dependa de la Configuracion efectiva de la Empresa deberán satisfacerse de forma independiente:

* la habilitación funcional de la capacidad;
* la autorización de seguridad del Usuario;
* y las condiciones funcionales propias del proceso protegido.

Por tanto:

**Usuario autorizado**

no equivale a

**funcionalidad habilitada**;

y

**funcionalidad habilitada**

no equivale a

**Usuario autorizado**.

`PRC-016` deberá determinar la autorización de seguridad.

El proceso funcional correspondiente deberá continuar siendo responsable de aplicar sus propias condiciones, incluida la habilitación funcional cuando resulte aplicable.

---

### 1.13. Principio de trazabilidad

Las asignaciones de seguridad deberán conservar información suficiente para interpretar posteriormente:

* qué Usuario disponía de un Rol;
* qué Rol estaba asignado;
* qué Permisos estaban asociados al Rol;
* qué ámbito resultaba aplicable;
* durante qué periodo existía la asignación;
* qué cambios se produjeron;
* qué asignaciones fueron dadas de baja;
* y cuál era la configuración funcional de seguridad relevante en cada momento.

La reconstrucción histórica no deberá depender exclusivamente de `Auditoria`.

---

## 2. Alcance

### 2.1. Incluido en el proceso

`PRC-016` comprende, cuando corresponda:

* identificar necesidades de asignación de seguridad;
* comprobar Usuario;
* comprobar Rol;
* comprobar Permiso;
* asignar Rol a Usuario mediante `UsuarioRol`;
* modificar una asignación Usuario-Rol;
* finalizar una asignación Usuario-Rol;
* dar de baja una asignación Usuario-Rol;
* asignar Permiso a Rol mediante `PermisoRol`;
* modificar una asignación Rol-Permiso;
* retirar o desactivar una asignación Rol-Permiso;
* determinar ámbito;
* determinar vigencia;
* comprobar Estado;
* determinar autorización efectiva;
* conservar Fechas funcionales;
* conservar histórico;
* y mantener trazabilidad de las asignaciones de seguridad.

---

### 2.2. Fuera del alcance

`PRC-016` no deberá absorber:

* creación funcional de Persona;
* gestión general de Usuario;
* autenticación;
* recuperación de credenciales;
* gestión de contraseñas;
* asignación funcional de recursos a actividades;
* planificación;
* gestión de Desplazamientos;
* gestión de Documentos;
* gestión económica;
* comunicaciones;
* cierre de Acta;
* ni los procesos funcionales sobre los que se aplican los controles de seguridad.

Tampoco deberá convertir en procesos propios:

* autorización técnica de infraestructura;
* Auditoria;
* histórico general;
* clasificación mediante `Tipo`;
* determinación contextual de Fecha;
* consultas;
* informes;
* exportaciones;
* ni mantenimiento CRUD.

Estos elementos podrán intervenir como mecanismos transversales o contextuales sin constituir el objeto principal de `PRC-016`.

---

### 2.3. Frontera con Usuario

`PRC-016` deberá utilizar Usuario como sujeto de las asignaciones de seguridad.

No deberá asumir por ello la responsabilidad completa sobre:

* creación;
* autenticación;
* credenciales;
* contraseña;
* sesión;
* recuperación de acceso;
* ni demás aspectos técnicos de identidad de Usuario.

Su responsabilidad comenzará cuando deba determinarse o modificarse la relación de seguridad del Usuario mediante Roles y sus condiciones aplicables.

---

### 2.4. Frontera con Rol y Permiso

Rol y Permiso deberán conservar identidad propia.

`PRC-016` deberá gestionar sus asignaciones:

* Usuario ↔ Rol;
* Rol ↔ Permiso.

No deberá confundir la definición de un Rol o Permiso con su asignación.

Por tanto:

**Rol existente**

no equivale a

**Rol asignado a Usuario**;

y

**Permiso existente**

no equivale a

**Permiso concedido mediante Rol**.

---

### 2.5. Frontera con PRC-011

`PRC-016` deberá mantenerse expresamente diferenciado de `PRC-011 — Asignar Recursos a una actividad`.

`PRC-011`

→ gestiona la asignación funcional de un Recurso a una actividad.

`PRC-016`

→ gestiona las asignaciones de Roles a Usuarios y de Permisos a Roles.

La asignación de una Persona como Recurso no deberá otorgar automáticamente:

* UsuarioRol;
* PermisoRol;
* Rol;
* Permiso;
* ámbito;
* ni autorización técnica.

Del mismo modo, disponer de Rol o Permiso no deberá implicar que la Persona haya sido asignada como Recurso a una actividad.

Cuando una operación de `PRC-011` esté protegida deberá comprobarse la autorización efectiva mediante los mecanismos de seguridad correspondientes.

La autorización y la validez funcional deberán mantenerse diferenciadas.

---

### 2.6. Frontera con los procesos protegidos

Los procesos funcionales deberán continuar siendo responsables de determinar la validez de las operaciones pertenecientes a su ámbito.

`PRC-016` deberá proporcionar el mecanismo necesario para determinar si el Usuario dispone de autorización de seguridad.

Por tanto:

**PRC-016**

→ determina autorización;

mientras que

**proceso funcional protegido**

→ determina validez funcional.

Una operación podrá:

* estar autorizada y resultar funcionalmente inválida;
* ser funcionalmente posible pero no estar autorizada para el Usuario;
* o satisfacer ambas condiciones.

Solo deberá ejecutarse cuando se cumplan todas las condiciones necesarias.

---

### 2.7. Frontera con Auditoria

`Auditoria` podrá registrar actuaciones realizadas sobre las asignaciones de seguridad y sobre las comprobaciones de autorización cuando corresponda.

Sin embargo:

**Auditoria no deberá sustituir el histórico funcional de seguridad.**

La reconstrucción de:

* UsuarioRol;
* PermisoRol;
* vigencias;
* ámbitos;
* activaciones;
* desactivaciones;
* bajas;
* y demás cambios funcionales

deberá depender de los conceptos propios del dominio.

---

### 2.8. Frontera con la seguridad técnica

`PRC-016` deberá describir la seguridad desde el punto de vista funcional del dominio.

No deberá definir mecanismos técnicos concretos como:

* sesiones;
* tokens;
* cookies;
* middleware;
* cifrado;
* algoritmos de contraseña;
* protocolos de autenticación;
* implementación de autorización;
* ni mecanismos específicos de Laravel, Android, Java u otra plataforma.

Estas decisiones corresponderán posteriormente a la arquitectura e implementación.

---

### 2.9. Frontera con Configuracion y habilitación funcional

`PRC-016` deberá mantenerse diferenciado de la habilitación funcional de capacidades configurables para una Empresa.

La existencia de:

* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* o autorización efectiva

no deberá habilitar por sí sola una funcionalidad que se encuentre deshabilitada conforme a la Configuracion efectiva de la Empresa.

Del mismo modo, que una funcionalidad se encuentre habilitada no deberá conceder automáticamente:

* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* ni autorización efectiva.

Deberán mantenerse diferenciados:

**habilitación funcional**

→ determina si una capacidad configurable se encuentra disponible para la Empresa;

**autorización de seguridad**

→ determina si el Usuario dispone de capacidad de seguridad para realizar una operación protegida;

**validez funcional**

→ determina si la operación concreta satisface las reglas del proceso al que pertenece.

Cuando una operación requiera las tres condiciones, únicamente podrá realizarse cuando todas resulten satisfechas.

`PRC-016` no deberá sustituir la resolución de habilitación funcional correspondiente al proceso protegido.

La habilitación funcional deberá resolverse conforme a `RF-CFG-004` y `RN-CFG-008` cuando resulten aplicables.

---

Configuracion también identifica el Rol por defecto previsto por RN-SEG-002. Este valor orienta la asignación inicial y su garantía en las bajas (§8.17), pero no se inserta como eslabón adicional de autorización ni sustituye UsuarioRol o PermisoRol. Este uso como valor de referencia se distingue de la habilitación de funcionalidades.

### 2.10. Principio de alcance

El alcance de `PRC-016` deberá interpretarse conforme al siguiente principio:

**gestionar una asignación de seguridad significa determinar y conservar qué Roles corresponden a un Usuario y qué Permisos corresponden a cada Rol, dentro del ámbito y vigencia aplicables, sin confundir dicha autorización con la validez funcional de las operaciones protegidas.**

Por tanto:

* Usuario no equivale a Persona;
* Usuario no equivale a Rol;
* Rol no equivale a Permiso;
* Rol existente no equivale a Rol asignado;
* Permiso existente no equivale a Permiso asignado;
* UsuarioRol no equivale a PermisoRol;
* asignación histórica no equivale a autorización vigente;
* autorización no equivale a validez funcional;
* asignación funcional de Recurso no equivale a asignación de seguridad;
* y Auditoria no sustituye el histórico funcional de seguridad;
* autorización no equivale a habilitación funcional;
* habilitación funcional no equivale a autorización;
* y un Permiso perteneciente a una funcionalidad deshabilitada no habilita dicha funcionalidad.

---

## 3. Inicio

### 3.1. Inicio general

`PRC-016` podrá iniciarse cuando resulte necesario:

* asignar un Rol a un Usuario;
* modificar una asignación existente;
* finalizar o dar de baja una asignación;
* asignar un Permiso a un Rol;
* modificar una asignación Rol-Permiso;
* retirar un Permiso de un Rol;
* determinar o modificar un ámbito;
* determinar o modificar una vigencia;
* o comprobar la autorización efectiva de un Usuario para una operación protegida.

---

### 3.2. Inicio por asignación de Rol

El proceso podrá iniciarse cuando se determine que un Usuario necesita disponer de un Rol.

Deberá identificarse:

* Usuario;
* Rol;
* ámbito cuando corresponda;
* Fecha de inicio;
* Fecha de finalización cuando exista;
* causa o contexto;
* y demás condiciones necesarias.

La necesidad funcional de un Rol no deberá implicar que la asignación pueda realizarse sin comprobar sus condiciones.

---

### 3.3. Inicio por modificación de UsuarioRol

El proceso podrá iniciarse cuando una asignación existente de Rol a Usuario necesite modificarse.

Podrán cambiar, cuando las reglas lo permitan:

* vigencia;
* ámbito;
* Estado;
* condiciones;
* u otra información funcional.

La modificación no deberá destruir la información histórica necesaria para interpretar la asignación anterior.

---

### 3.4. Inicio por baja de UsuarioRol

El proceso podrá iniciarse cuando un Usuario deba dejar de disponer de un Rol.

La baja deberá permitir determinar:

* asignación afectada;
* Fecha;
* causa cuando corresponda;
* Usuario;
* Rol;
* ámbito;
* y demás contexto necesario.

La baja no deberá eliminar la existencia histórica de la asignación.

---

### 3.5. Inicio por asignación de Permiso a Rol

El proceso podrá iniciarse cuando un Rol necesite disponer de un Permiso.

Deberán identificarse:

* Rol;
* Permiso;
* ámbito cuando corresponda;
* vigencia cuando resulte aplicable;
* Estado;
* y demás condiciones necesarias.

La existencia del Permiso no deberá implicar automáticamente su asignación al Rol.

---

### 3.6. Inicio por retirada de PermisoRol

El proceso podrá iniciarse cuando un Permiso deba dejar de formar parte de un Rol.

La retirada deberá conservar suficiente información para interpretar:

* qué relación existía;
* durante qué periodo;
* cuándo dejó de resultar válida;
* y por qué motivo cuando dicha información sea funcionalmente necesaria.

---

### 3.7. Inicio por cambio de ámbito

El proceso podrá iniciarse cuando cambie el ámbito dentro del que una asignación de seguridad resulta válida.

No deberá suponerse que una asignación válida en un ámbito continúe siendo válida en otro.

Cuando el cambio represente una nueva relación funcional deberá conservarse la situación anterior y materializarse la nueva conforme a las reglas aplicables.

---

### 3.8. Inicio por cambio de vigencia

El proceso podrá iniciarse cuando sea necesario:

* iniciar;
* prolongar;
* reducir;
* finalizar;
* suspender;
* reactivar;
* o dar de baja

la vigencia de una asignación.

Las modificaciones deberán conservar trazabilidad temporal suficiente.

---

### 3.9. Inicio por comprobación de autorización

El proceso podrá intervenir cuando otro proceso necesite determinar si un Usuario está autorizado para realizar una operación protegida.

La comprobación deberá considerar las condiciones de seguridad aplicables en el momento y ámbito correspondientes.

La autorización obtenida no deberá sustituir las validaciones funcionales propias del proceso solicitante.

La solicitud de autorización deberá mantenerse diferenciada de la habilitación funcional de la operación protegida.

Cuando la operación pertenezca a una funcionalidad configurable, el proceso solicitante deberá conservar la responsabilidad de determinar si dicha funcionalidad se encuentra habilitada conforme a la Configuracion efectiva.

`PRC-016` no deberá interpretar una autorización positiva como habilitación de la funcionalidad.

---

## 4. Resultado

### 4.1. Resultado general

El resultado de `PRC-016` deberá ser una situación de seguridad interpretable y trazable a partir de las asignaciones existentes.

Según el recorrido podrán existir:

* UsuarioRol creado;
* UsuarioRol modificado;
* UsuarioRol finalizado;
* UsuarioRol dado de baja;
* PermisoRol creado;
* PermisoRol modificado;
* PermisoRol finalizado;
* ámbito establecido;
* vigencia establecida;
* autorización efectiva determinada;
* denegación de autorización;
* y trazabilidad histórica.

---

### 4.2. Resultado de asignación UsuarioRol

Cuando un Rol sea asignado válidamente a un Usuario deberá conservarse `UsuarioRol`.

Deberá poder determinarse:

* Usuario;
* Rol;
* ámbito;
* vigencia;
* Estado;
* Fechas;
* y demás información funcional necesaria.

La asignación deberá conservar identidad propia respecto de Usuario y Rol.

---

### 4.3. Resultado de asignación PermisoRol

Cuando un Permiso sea asignado válidamente a un Rol deberá conservarse `PermisoRol`.

Deberá poder determinarse:

* Rol;
* Permiso;
* ámbito cuando corresponda;
* vigencia cuando resulte aplicable;
* Estado;
* y demás condiciones necesarias.

La asignación deberá mantenerse diferenciada de los dos conceptos relacionados.

---

### 4.4. Resultado de modificación

Cuando una asignación sea modificada deberá conservarse una situación coherente con las nuevas condiciones.

Cuando la modificación tenga relevancia histórica deberá poder reconstruirse:

* situación anterior;
* modificación;
* Fecha;
* situación posterior;
* y contexto.

No deberá reescribirse el pasado de forma que una asignación parezca haber tenido siempre sus condiciones actuales.

---

### 4.5. Resultado de finalización o baja

Cuando una asignación deje de resultar válida deberá impedirse que continúe concediendo capacidades fuera de las condiciones admitidas.

La asignación histórica deberá conservarse cuando sea necesaria para interpretar:

* quién disponía de la capacidad;
* cuál era;
* en qué ámbito;
* durante qué periodo;
* y cuándo dejó de resultar válida.

---

### 4.6. Resultado de autorización efectiva

Cuando se compruebe una operación protegida deberá poder determinarse si el Usuario dispone de autorización efectiva en el contexto correspondiente.

La autorización deberá derivarse de las relaciones de seguridad aplicables.

No deberá deducirse únicamente de un Rol o Permiso aislado.

Una autorización efectiva positiva deberá expresar únicamente que las condiciones de seguridad resultan satisfechas.

No deberá implicar por sí sola:

* que la funcionalidad correspondiente se encuentre habilitada para la Empresa;
* que la operación resulte funcionalmente válida;
* ni que pueda ejecutarse sin las demás comprobaciones aplicables.

---

### 4.7. Resultado de denegación

Cuando las condiciones necesarias no se cumplan, la operación deberá considerarse no autorizada desde el punto de vista de seguridad.

Podrán constituir causas, entre otras:

* Usuario no válido para la operación;
* inexistencia de UsuarioRol aplicable;
* Rol inactivo;
* asignación no vigente;
* ámbito incompatible;
* inexistencia de PermisoRol;
* Permiso inactivo;
* o cualquier otra condición de seguridad incumplida.

La denegación de seguridad deberá mantenerse diferenciada de un rechazo por invalidez funcional.

---

### 4.8. Resultado histórico

El resultado de `PRC-016` deberá permitir reconstruir, cuando resulte necesario:

* Usuarios;
* Roles;
* Permisos;
* UsuarioRol;
* PermisoRol;
* ámbitos;
* vigencias;
* activaciones;
* desactivaciones;
* bajas;
* modificaciones;
* y demás hechos de seguridad funcionalmente relevantes.

La situación actual no deberá borrar las asignaciones anteriores.

---

### 4.9. Principio de resultado

Los resultados de `PRC-016` deberán interpretarse conforme al siguiente principio:

**la autorización efectiva se deriva de las asignaciones de seguridad válidas para el Usuario, Rol, Permiso, ámbito y momento correspondientes, mientras que la validez de la operación continúa perteneciendo al proceso funcional protegido.**

Por tanto:

* disponer de Usuario no equivale a estar autorizado;
* disponer de Rol no equivale a disponer de cualquier Permiso;
* disponer de Permiso en un Rol no equivale a tenerlo fuera del ámbito aplicable;
* una asignación histórica no equivale a una asignación vigente;
* dar de baja no equivale a eliminar el histórico;
* autorización no equivale a validez funcional;
* y seguridad funcional no equivale a su implementación técnica;
* autorización positiva no equivale a funcionalidad habilitada;
* funcionalidad habilitada no equivale a autorización positiva;
* y autorización y habilitación funcional no sustituyen la validez funcional.

---

## 5. Entradas y salidas

### 5.1. Entradas generales

`PRC-016` podrá recibir como entrada una necesidad funcional relacionada con:

* asignación de Rol a Usuario;
* modificación de una asignación UsuarioRol;
* baja de una asignación UsuarioRol;
* reactivación de una asignación UsuarioRol;
* asignación de Permiso a Rol;
* modificación de una asignación PermisoRol;
* baja de una asignación PermisoRol;
* reactivación de una asignación PermisoRol;
* determinación del ámbito de autorización;
* determinación de vigencia;
* o comprobación de autorización efectiva.

La entrada deberá conservar suficiente contexto para determinar:

* Usuario afectado cuando corresponda;
* Rol;
* Permiso;
* ámbito;
* Estado;
* Fechas funcionales;
* origen de la asignación;
* Usuario asignador cuando exista;
* y demás condiciones necesarias.

---

### 5.2. Entrada de Usuario

Cuando el proceso gestione una asignación UsuarioRol deberá existir un Usuario identificable.

La existencia de Usuario no deberá implicar automáticamente:

* Rol;
* Permiso;
* UsuarioRol concreto;
* ni autorización suficiente para cualquier operación.

Todo Usuario deberá disponer de al menos un Rol aplicable conforme a las reglas del dominio.

Un Usuario podrá disponer de varios Roles cuando resulte necesario combinar distintos conjuntos de capacidades.

---

### 5.3. Entrada de Rol

Cuando deba asignarse un Rol a un Usuario deberá identificarse el Rol correspondiente.

Deberá comprobarse que dicho Rol puede intervenir válidamente en la asignación conforme a las condiciones aplicables.

Rol deberá utilizarse exclusivamente para:

* autorización;
* y seguridad.

No deberá utilizarse para representar funciones:

* académicas;
* profesionales;
* organizativas;
* operativas;
* ni contextuales

que pertenezcan al dominio funcional.

---

### 5.4. Entrada de Permiso

Cuando deba modificarse la composición de seguridad de un Rol deberá identificarse el Permiso correspondiente.

Permiso deberá representar una capacidad concreta de acceso o actuación.

La existencia de Permiso deberá mantenerse diferenciada de:

* su asignación a Rol;
* su ejercicio por Usuario;
* y la validez funcional de la operación correspondiente.

---

### 5.5. Entrada de UsuarioRol

Una asignación UsuarioRol existente podrá actuar como entrada cuando deba:

* revisarse;
* modificarse;
* darse de baja;
* reactivarse;
* o utilizarse para calcular autorización efectiva.

Deberá poder conocerse, cuando corresponda:

* Usuario;
* Rol;
* Estado;
* Fechas funcionales;
* ámbito;
* origen;
* Usuario asignador;
* y demás información propia de la asignación.

---

### 5.6. Entrada de PermisoRol

Una asignación PermisoRol existente podrá actuar como entrada cuando deba:

* revisarse;
* modificarse;
* darse de baja;
* reactivarse;
* o utilizarse para determinar las capacidades derivadas de un Rol.

Deberá poder conocerse:

* Rol;
* Permiso;
* Estado;
* Fechas funcionales;
* ámbito;
* origen;
* Usuario asignador;
* y demás información necesaria.

---

### 5.7. Entrada de ámbito de autorización

Cuando una asignación no sea global deberá poder determinarse el ámbito en el que resulta aplicable.

El ámbito podrá limitar una autorización, según el contexto, a:

* Empresa;
* Centro;
* Acta;
* función administrativa;
* periodo;
* proceso;
* módulo funcional;
* u otro contexto permitido.

La existencia de un Rol fuera del ámbito aplicable no deberá conceder automáticamente autorización dentro de dicho contexto.

La representación técnica concreta del ámbito no deberá definirse en `PRC-016`.

---

### 5.8. Entrada temporal

Cuando la vigencia de una asignación dependa del tiempo deberán recibirse o determinarse las Fechas funcionales necesarias.

Podrán resultar relevantes:

* inicio;
* finalización;
* baja;
* reactivación;
* modificación;
* u otros hechos temporales con significado funcional.

Las Fechas deberán conservarse mediante `Fecha` y clasificarse mediante `Tipo`.

Las marcas temporales técnicas no deberán sustituir a las Fechas funcionales.

---

### 5.9. Entrada de Estado

UsuarioRol y PermisoRol podrán disponer de Estado cuando resulte necesario interpretar su situación operativa.

Estado deberá mantenerse diferenciado de:

* vigencia;
* Fecha;
* ámbito;
* origen;
* y existencia histórica de la asignación.

Un Estado actual no deberá sustituir el recorrido histórico de cambios.

---

### 5.10. Entrada de origen de asignación

Las asignaciones de seguridad podrán conservar su origen cuando resulte necesario para interpretar por qué fueron creadas o modificadas.

El origen podrá proceder de:

* una actuación de Usuario;
* un proceso funcional;
* una asignación automática;
* u otro mecanismo admitido.

Cuando la asignación sea automática o proceda de un proceso sin Usuario identificable no deberá exigirse artificialmente un Usuario asignador.

---

### 5.11. Entrada de Usuario asignador

Cuando una asignación o modificación sea realizada mediante una cuenta identificable deberá poder conocerse el Usuario que realizó o autorizó la actuación.

Usuario asignador deberá mantenerse diferenciado de:

* Usuario destinatario de UsuarioRol;
* Rol;
* Permiso;
* y Usuario actor de otras actuaciones no relacionadas.

La existencia de Usuario asignador no deberá sustituir la conservación del origen funcional de la asignación cuando ambos conceptos resulten necesarios.

---

### 5.12. Entrada desde un proceso protegido

Cualquier proceso funcional podrá solicitar la comprobación de autorización efectiva antes de realizar una operación protegida.

La entrada deberá proporcionar suficiente contexto para determinar:

* Usuario;
* operación o Permiso requerido;
* ámbito;
* momento funcional;
* y demás condiciones necesarias.

`PRC-016` deberá determinar únicamente la autorización de seguridad.

El proceso solicitante deberá conservar la responsabilidad sobre la validez funcional de la operación.

Cuando la operación pertenezca a una funcionalidad configurable, el proceso solicitante deberá conservar la responsabilidad de resolver su habilitación funcional.

No deberá exigirse a `PRC-016` que determine dicha habilitación como condición propia de la autorización de seguridad.

La solicitud deberá permitir identificar correctamente la operación protegida y su contexto sin convertir Configuracion en una asignación de seguridad.

---

### 5.13. Entrada derivada de cambios funcionales

Los cambios producidos en otros procesos podrán originar la necesidad de revisar asignaciones de seguridad.

Por ejemplo, una modificación funcional podrá provocar que:

* un Usuario necesite un Rol diferente;
* una asignación deba cambiar de ámbito;
* una asignación deje de resultar necesaria;
* o deba revisarse una capacidad previamente concedida.

El proceso originador deberá identificar la necesidad.

`PRC-016` deberá gestionar la modificación de seguridad correspondiente.

No deberá existir una modificación automática de UsuarioRol o PermisoRol únicamente porque haya cambiado otro hecho funcional.

---

### 5.14. Salidas generales

`PRC-016` podrá producir como salida:

* UsuarioRol creado;
* UsuarioRol modificado;
* UsuarioRol dado de baja;
* UsuarioRol reactivado;
* PermisoRol creado;
* PermisoRol modificado;
* PermisoRol dado de baja;
* PermisoRol reactivado;
* ámbito de autorización determinado;
* vigencia determinada;
* autorización efectiva positiva;
* autorización efectiva negativa;
* necesidad de revisión;
* Fechas funcionales;
* trazabilidad;
* e histórico de seguridad.

---

### 5.15. Salida de autorización efectiva

Cuando otro proceso solicite comprobar una operación protegida, `PRC-016` deberá poder determinar si el Usuario dispone de las capacidades necesarias en el momento y contexto correspondientes.

La autorización efectiva deberá derivarse de:

* UsuarioRol válidos;
* Roles correspondientes;
* PermisoRol válidos;
* Permisos correspondientes;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones de seguridad aplicables.

La respuesta de seguridad no deberá determinar si la operación cumple las reglas funcionales del proceso solicitante.

La respuesta deberá limitarse al resultado de seguridad.

Una autorización efectiva positiva no deberá interpretarse como:

* habilitación de la funcionalidad;
* cumplimiento de las reglas de negocio del proceso protegido;
* ni autorización para omitir otras condiciones funcionales aplicables.

---

### 5.16. Salida de denegación

Cuando no se cumplan las condiciones de seguridad deberá poder determinarse que el Usuario no dispone de autorización efectiva.

La denegación deberá mantenerse diferenciada de:

* error funcional;
* incumplimiento de una regla de negocio;
* falta de datos del proceso protegido;
* o imposibilidad técnica.

---

### 5.17. Salida hacia Auditoria

Cuando una asignación, modificación, baja o reactivación afecte a la seguridad del sistema deberá poder conservarse la trazabilidad necesaria.

Cuando la operación sea realizada mediante una cuenta de Usuario deberá poder identificarse al Usuario actor.

Auditoria podrá recibir la información necesaria para registrar la actuación.

No deberá convertirse en la única fuente del histórico de seguridad.

---

### 5.18. Salida histórica

La salida de `PRC-016` no deberá limitarse a la situación actual de:

* UsuarioRol;
* PermisoRol;
* Rol;
* o Permiso.

Deberá poder reconstruirse, cuando resulte necesario:

* qué asignaciones existieron;
* durante qué periodo;
* con qué Estado;
* en qué ámbito;
* qué origen tuvieron;
* quién realizó la actuación cuando existió Usuario asignador;
* qué modificaciones se produjeron;
* qué bajas existieron;
* qué reactivaciones se realizaron;
* y qué situación resultaba aplicable en cada momento.

---

### 5.19. Principio de entradas y salidas

Las entradas y salidas de `PRC-016` deberán interpretarse conforme al siguiente principio:

**las entradas proporcionan el Usuario, Rol, Permiso y contexto necesarios para gestionar o comprobar una asignación de seguridad, mientras que las salidas representan asignaciones e información de autorización sin sustituir las decisiones funcionales de los procesos protegidos.**

Por tanto:

* Usuario no equivale a UsuarioRol;
* Rol no equivale a UsuarioRol;
* Permiso no equivale a PermisoRol;
* asignación existente no equivale a asignación aplicable;
* ámbito no equivale a autorización;
* autorización positiva no equivale a validez funcional;
* y Auditoria no equivale al histórico de seguridad;
* autorización positiva no equivale a habilitación funcional;
* y habilitación funcional no equivale a autorización de seguridad.

---

## 6. Participantes

### 6.1. Criterio general

Los participantes de `PRC-016` deberán interpretarse conforme a su función dentro de la seguridad.

Podrán intervenir:

* Usuario;
* Usuario destinatario de una asignación;
* Usuario asignador;
* Usuario actor;
* Rol;
* Permiso;
* proceso protegido;
* Empresa;
* Centro;
* Acta;
* u otros contextos admitidos como ámbito.

La participación en seguridad no deberá alterar la identidad funcional propia de cada concepto.

---

### 6.2. Usuario

Usuario constituye el sujeto al que pueden asignarse Roles mediante UsuarioRol.

Un Usuario podrá disponer de varios UsuarioRol cuando tenga asignados varios Roles.

Conceptualmente:

`Usuario 1 — 1..* UsuarioRol`.

Todo Usuario deberá disponer de al menos un Rol aplicable.

La existencia de varios Roles no deberá fusionarlos ni modificar su significado individual.

---

### 6.3. Persona

Persona deberá mantenerse diferenciada de Usuario.

Persona representa a la persona física.

Usuario representa la identidad utilizada en el contexto de acceso y seguridad del sistema.

Cuando exista asociación entre ambos conceptos, dicha relación no deberá utilizarse para:

* convertir una función de Persona en Rol;
* inferir autorización;
* ni sustituir UsuarioRol.

---

### 6.4. Usuario destinatario

Usuario destinatario representa el Usuario al que se está asignando un Rol mediante UsuarioRol.

Deberá mantenerse diferenciado del Usuario asignador.

Un Usuario podrá ser simultáneamente:

* destinatario en una asignación;
* asignador en otra;

cuando las reglas de seguridad permitan dicha situación.

Las funciones deberán conservarse de forma independiente.

---

### 6.5. Usuario asignador

Usuario asignador representa el Usuario que realiza o autoriza una asignación de seguridad cuando la operación se efectúe mediante una cuenta identificable.

Podrá intervenir en:

* UsuarioRol;
* PermisoRol;
* modificaciones;
* bajas;
* reactivaciones;
* u otras actuaciones de seguridad.

No deberá exigirse Usuario asignador cuando la actuación:

* sea automática;
* proceda de un proceso sin Usuario;
* o disponga de otro origen válido.

En dichos casos deberá poder conservarse el origen correspondiente.

---

### 6.6. Usuario actor

Usuario actor representa el Usuario identificable que realiza una actuación auditable.

En determinados casos podrá coincidir con Usuario asignador.

Sin embargo, ambos conceptos deberán mantenerse semánticamente diferenciados cuando representen responsabilidades distintas:

* Usuario asignador → contexto funcional de la asignación;
* Usuario actor → identidad de quien realiza una actuación cuya trazabilidad se conserva.

---

### 6.7. Rol

Rol representa un conjunto de capacidades utilizado exclusivamente para autorización y seguridad.

Un Rol podrá:

* no estar asignado todavía a ningún Usuario;
* estar asignado a uno o varios Usuarios;
* disponer de múltiples Permisos mediante PermisoRol;
* y participar en distintos contextos de autorización.

Conceptualmente:

`Rol 1 — 0..* UsuarioRol`.

La existencia del Rol deberá mantenerse diferenciada de sus asignaciones.

---

### 6.8. Permiso

Permiso representa una capacidad concreta de acceso o actuación.

Expresa qué operación puede intentar realizar un Usuario cuando dicho Permiso resulte válidamente derivado de sus Roles.

Un Permiso podrá:

* formar parte de varios Roles;
* no estar asignado todavía a ningún Rol;
* o intervenir en distintas asignaciones mediante PermisoRol.

No deberá confundirse con una regla de negocio.

---

### 6.9. UsuarioRol

UsuarioRol representa la relación con información propia mediante la que un Rol se asigna a un Usuario.

Cada UsuarioRol deberá relacionar exactamente:

* un Usuario;
* y un Rol.

Podrá conservar, cuando corresponda:

* Fechas funcionales;
* ámbito;
* Estado;
* origen;
* Usuario asignador;
* observaciones;
* y demás información necesaria.

UsuarioRol deberá constituir uno de los elementos centrales para determinar la autorización efectiva.

---

### 6.10. PermisoRol

PermisoRol representa la relación con información propia mediante la que un Permiso se asigna a un Rol.

Conceptualmente:

`Rol 1 — 0..* PermisoRol`

`Permiso 1 — 0..* PermisoRol`.

Cada PermisoRol deberá relacionar exactamente:

* un Rol;
* y un Permiso.

Podrá conservar:

* Estado;
* vigencia;
* Fechas funcionales;
* Usuario asignador;
* origen;
* ámbito;
* observaciones;
* y demás información propia.

---

### 6.11. Proceso protegido

Proceso protegido representa cualquier proceso que necesite comprobar la autorización de un Usuario antes de permitir una operación.

El proceso protegido deberá aportar el contexto necesario y conservar la responsabilidad sobre la validez funcional.

`PRC-016` deberá limitarse a determinar la autorización efectiva.

Cuando la operación pertenezca a una funcionalidad configurable, el proceso protegido deberá conservar además la responsabilidad de determinar su habilitación funcional conforme a las reglas aplicables.

`PRC-016` no deberá asumir dicha responsabilidad por el hecho de intervenir en la autorización.

---

### 6.12. Empresa como ámbito

Empresa podrá participar como ámbito de autorización cuando una asignación resulte válida únicamente dentro del contexto de una Empresa determinada.

Disponer de un Rol en una Empresa no deberá implicar automáticamente disponer de las mismas capacidades en otra Empresa.

---

### 6.13. Centro como ámbito

Centro podrá participar como ámbito cuando una asignación de seguridad se encuentre limitada a un Centro determinado.

La existencia de un Rol en un Centro no deberá otorgar automáticamente autorización fuera del ámbito aplicable.

---

### 6.14. Acta como ámbito

Acta podrá participar como ámbito de autorización cuando una asignación se limite a un Acta concreta.

La asignación no deberá extenderse automáticamente a otras Actas.

---

### 6.15. Otros ámbitos

El ámbito de autorización podrá incluir otros contextos admitidos, como:

* función administrativa;
* periodo;
* proceso;
* módulo funcional;
* u otro contexto permitido.

`PRC-016` deberá describir su significado funcional.

No deberá imponer en esta fase una representación técnica concreta para todos los posibles ámbitos.

---

### 6.16. Rol frente a funciones del dominio

Rol no deberá utilizarse para representar una función simplemente porque dicha función exprese responsabilidad o participación.

No deberán representarse mediante Rol, por ese motivo, funciones como:

* Instructor principal;
* Instructor auxiliar;
* Centro principal;
* conductor;
* responsable de transporte;
* causante principal.

Estas funciones deberán conservarse mediante:

* conceptos del dominio;
* relaciones;
* o clasificación mediante `Tipo`

cuando corresponda.

---

### 6.17. Principio de participación

Los participantes de `PRC-016` deberán interpretarse conforme al siguiente principio:

**Usuario, Rol y Permiso conservan identidad propia; UsuarioRol y PermisoRol materializan sus respectivas asignaciones; y los demás participantes únicamente aportan el contexto necesario para determinar ámbito, origen o validez de seguridad.**

Por tanto:

* Persona no equivale a Usuario;
* Usuario no equivale a Usuario asignador;
* Rol no equivale a función del dominio;
* Rol no equivale a UsuarioRol;
* Permiso no equivale a PermisoRol;
* proceso protegido no equivale a mecanismo de autorización;
* ámbito no equivale a participante asignado;
* y Auditoria no sustituye las relaciones de seguridad.

---

## 7. Información y conceptos implicados

### 7.1. Usuario

Usuario representa la identidad del sistema sobre la que se determinan capacidades de seguridad.

La existencia de Usuario no deberá implicar autorización universal.

Sus capacidades deberán derivarse de las asignaciones de seguridad válidamente aplicables.

Todo Usuario deberá disponer de al menos un Rol aplicable.

Un Usuario podrá disponer de varios Roles cuando necesite combinar diferentes conjuntos de capacidades.

---

### 7.2. Persona

Persona representa a la persona física y deberá mantenerse diferenciada de Usuario.

La asociación entre Persona y Usuario no deberá utilizarse para inferir:

* Rol;
* Permiso;
* ámbito;
* vigencia;
* ni autorización efectiva.

La seguridad deberá derivarse de las relaciones específicas definidas para Usuario.

---

### 7.3. Rol

Rol representa una agrupación utilizada exclusivamente para autorización y seguridad.

Los Roles asignados, junto con sus Permisos aplicables, determinarán las capacidades que un Usuario puede ejercer.

Rol no deberá representar funciones académicas, profesionales, organizativas o contextuales.

Cuando una función del dominio necesite clasificación y `Tipo` resulte adecuado, deberá utilizarse `Tipo` en la relación funcional correspondiente.

---

### 7.4. Permiso

Permiso representa una capacidad concreta de acceso o actuación que puede concederse a un Rol.

Permiso expresa qué operación puede realizarse desde el punto de vista de autorización.

No determina si la operación es funcionalmente válida en cualquier circunstancia.

Por tanto:

**Permiso**

→ determina si existe capacidad de seguridad;

**regla de negocio**

→ determina si la actuación resulta válida dentro del dominio.

---

### 7.5. UsuarioRol

UsuarioRol representa la relación con información propia mediante la que se asigna un Rol a un Usuario.

Conceptualmente:

`Usuario 1 — 1..* UsuarioRol`

`Rol 1 — 0..* UsuarioRol`.

Cada UsuarioRol deberá relacionar exactamente:

* un Usuario;
* y un Rol.

Podrá conservar, cuando corresponda:

* Rol asignado;
* ámbito;
* Estado;
* vigencia;
* origen de la asignación;
* Usuario asignador;
* Fechas funcionales;
* observaciones;
* y demás información propia.

La existencia de varios UsuarioRol no deberá fusionar los Roles ni modificar su significado individual.

---

### 7.6. PermisoRol

PermisoRol representa la relación con información propia mediante la que un Permiso se asigna a un Rol.

Conceptualmente:

`Rol 1 — 0..* PermisoRol`

`Permiso 1 — 0..* PermisoRol`.

Cada PermisoRol deberá relacionar exactamente:

* un Rol;
* y un Permiso.

Podrá conservar:

* Estado operativo;
* vigencia;
* Fechas funcionales;
* Usuario asignador;
* origen de la asignación;
* ámbito;
* observaciones;
* y demás información propia.

La existencia de PermisoRol no deberá confundirse con la existencia del Permiso.

---

### 7.7. Duplicidad de PermisoRol

No deberá existir más de una asignación funcionalmente equivalente del mismo Permiso al mismo Rol dentro del mismo ámbito y contexto aplicable.

PermisoRol deberá permitir:

* evitar duplicidades;
* conocer qué Permisos forman parte del Rol;
* registrar quién realizó o modificó la asignación cuando corresponda;
* conservar vigencia;
* conservar histórico;
* y facilitar la administración funcional de seguridad.

---

### 7.8. Autorización efectiva

Autorización efectiva representa el conjunto de capacidades que un Usuario puede ejercer en un momento y contexto determinados.

Deberá derivarse de:

* UsuarioRol válidos;
* Roles correspondientes;
* PermisoRol válidos;
* Permisos correspondientes;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones de seguridad aplicables.

La autorización efectiva no deberá almacenarse o interpretarse como sustituto de las relaciones que la justifican cuando dichas relaciones constituyan la fuente funcional.

---

### 7.9. Autorización efectiva y regla de negocio

Autorización efectiva y regla de negocio deberán mantenerse diferenciadas.

Por ejemplo, un Usuario podrá disponer de Permiso para modificar un AlumnoActa.

Sin embargo, una regla de negocio podrá impedir dicha modificación cuando el AlumnoActa se encuentre en una situación que no permita modificarlo.

Por tanto:

**Usuario autorizado**

no equivale necesariamente a

**operación funcionalmente válida**.

---

### 7.10. Ámbito de autorización

Ámbito de autorización representa el contexto dentro del que una asignación de Rol o Permiso resulta válida cuando la autorización no sea global.

Podrá limitar la autorización, por ejemplo, a:

* Empresa;
* Centro;
* Acta;
* función administrativa;
* periodo;
* proceso;
* módulo funcional;
* u otro contexto permitido.

La existencia de un Rol no deberá implicar que todas sus capacidades sean aplicables en todos los contextos.

---

### 7.11. Representación del ámbito

Cuando resulte necesario, el ámbito podrá mantenerse:

* en UsuarioRol;
* en PermisoRol;
* o mediante el mecanismo que posteriormente establezca el diseño.

`PRC-016` no deberá determinar la representación técnica concreta.

Deberá limitarse a establecer el significado funcional y la necesidad de respetar el ámbito correspondiente.

---

### 7.12. Vigencia

Vigencia representa el periodo durante el que una asignación puede resultar aplicable.

Podrá depender de:

* Fechas funcionales;
* Estado;
* baja;
* reactivación;
* u otras condiciones de seguridad.

La vigencia deberá considerarse al determinar autorización efectiva.

Una asignación histórica no vigente deberá conservarse sin conceder capacidades actuales.

---

### 7.13. Estado

Estado podrá expresar la situación operativa de UsuarioRol o PermisoRol cuando resulte necesario.

Deberá mantenerse diferenciado de:

* Fecha;
* vigencia;
* ámbito;
* origen;
* y autorización efectiva.

El Estado actual no deberá sustituir el histórico de cambios.

---

### 7.14. Fecha

Fecha deberá utilizarse para representar hechos temporales con significado funcional relacionados con seguridad.

Podrá intervenir en:

* inicio de asignación;
* finalización;
* baja;
* reactivación;
* modificación;
* vigencia;
* u otros hechos relevantes.

Las Fechas funcionales deberán clasificarse mediante `Tipo`.

---

### 7.15. Tipo

`Tipo` podrá intervenir cuando resulte necesario clasificar conceptos extensibles relacionados con la seguridad o con sus Fechas.

Sin embargo, `Tipo` no deberá utilizarse para sustituir:

* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* ni ámbito

cuando dichos conceptos necesiten identidad, relaciones o histórico propios.

---

### 7.16. Origen de asignación

Origen de asignación representa el contexto que explica por qué existe o se modifica una asignación de seguridad.

Podrá corresponder a:

* actuación manual;
* proceso funcional;
* mecanismo automático;
* u otro origen admitido.

La conservación del origen deberá permitir interpretar históricamente la asignación cuando resulte necesario.

---

### 7.17. Usuario asignador

Usuario asignador representa el Usuario que realiza o autoriza una asignación cuando la actuación procede de una cuenta identificable.

Podrá conservarse en:

* UsuarioRol;
* PermisoRol;
* u otras asignaciones de seguridad cuando corresponda.

Usuario asignador deberá mantenerse diferenciado del Usuario destinatario del Rol.

Cuando no exista Usuario asignador porque el origen sea automático o proceda de un proceso sin Usuario, deberá conservarse el origen correspondiente sin crear artificialmente un Usuario.

---

### 7.18. Baja

Baja representa el hecho de que una asignación UsuarioRol o PermisoRol deja de resultar aplicable conforme a las condiciones correspondientes.

La baja deberá poder conservarse de forma trazable cuando afecte a la seguridad del sistema.

No deberá eliminar automáticamente el histórico de la asignación.

---

### 7.19. Reactivación

Reactivación representa el hecho mediante el que una asignación previamente no aplicable vuelve a resultar activa cuando las reglas lo permitan.

La reactivación deberá conservar suficiente trazabilidad para interpretar:

* asignación afectada;
* situación anterior;
* Fecha;
* Usuario actor cuando exista;
* origen;
* y nueva situación.

La reactivación no deberá hacer desaparecer la baja anterior.

---

### 7.20. Modificación

Modificación representa un cambio funcional en UsuarioRol o PermisoRol.

Podrá afectar, cuando las reglas lo permitan, a:

* Estado;
* ámbito;
* vigencia;
* origen;
* u otra información propia.

Las modificaciones que afecten a seguridad deberán conservar la trazabilidad necesaria.

No deberán reescribir retrospectivamente la asignación como si siempre hubiera tenido sus valores actuales.

---

### 7.21. Asignación equivalente

Una asignación equivalente representa una relación que, dentro del mismo contexto funcional, produciría una duplicidad sin aportar una asignación distinta.

Especialmente en PermisoRol no deberá existir duplicidad funcional del mismo Permiso dentro del mismo Rol cuando represente:

* la misma asignación;
* el mismo ámbito;
* y el mismo contexto aplicable.

---

### 7.22. Función de dominio

Función de dominio representa una responsabilidad académica, profesional, organizativa u operativa que no constituye por sí misma un Rol de seguridad.

Podrán existir, entre otras:

* Instructor principal;
* Instructor auxiliar;
* Centro principal;
* conductor;
* responsable de transporte;
* causante principal.

Estas funciones no deberán representarse mediante Rol únicamente porque expresen una responsabilidad.

---

### 7.23. Operación protegida

Operación protegida representa una actuación cuya ejecución requiere autorización de seguridad.

Podrá corresponder a:

* acceso;
* consulta;
* creación;
* modificación;
* eliminación;
* ejecución;
* u otra capacidad protegida.

La autorización para realizarla deberá derivarse de los Roles y Permisos aplicables.

La validez funcional deberá determinarla el proceso responsable de la operación.

---

### 7.24. Proceso protegido

Proceso protegido representa el proceso funcional responsable de una operación sobre la que se aplica seguridad.

Deberá mantenerse diferenciado de `PRC-016`.

`PRC-016`

→ determina autorización.

Proceso protegido

→ determina reglas y validez funcional.

---

### 7.25. Auditoria

Auditoria representa el registro de actuaciones relevantes realizadas sobre elementos del sistema o del dominio.

Podrá conservar, cuando corresponda:

* acción realizada;
* elemento afectado;
* Usuario actor;
* origen;
* consecuencia;
* y demás información relevante.

Las modificaciones de seguridad podrán resultar auditables.

Sin embargo:

**Auditoria no sustituye UsuarioRol ni PermisoRol.**

---

### 7.26. Histórico funcional de seguridad

El histórico funcional deberá conservar suficiente información para reconstruir:

* qué Usuario disponía de qué Rol;
* qué Permisos componían cada Rol;
* qué UsuarioRol existían;
* qué PermisoRol existían;
* qué ámbito resultaba aplicable;
* qué vigencia existía;
* qué Estado correspondía;
* qué origen tenía cada asignación;
* quién la realizó cuando existía Usuario asignador;
* qué modificaciones se produjeron;
* qué bajas existieron;
* qué reactivaciones se realizaron;
* y qué autorización podía derivarse en cada contexto relevante.

Auditoria deberá complementar este histórico, no sustituirlo.

---

### 7.27. Configuracion y habilitación funcional

Configuracion podrá intervenir en el contexto de una operación protegida cuando la funcionalidad correspondiente sea configurable para la Empresa.

Deberá mantenerse diferenciada de:

* Usuario;
* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* ámbito de autorización;
* autorización efectiva;
* y regla de negocio.

La Configuracion efectiva podrá determinar si una funcionalidad se encuentra habilitada para la Empresa conforme al proceso funcional correspondiente.

`PRC-016` deberá determinar de forma independiente si el Usuario dispone de autorización de seguridad.

Por tanto:

**funcionalidad habilitada**

no equivale a

**Usuario autorizado**;

y

**Usuario autorizado**

no equivale a

**funcionalidad habilitada**.

Un Permiso podrá existir y formar parte de un Rol aunque la funcionalidad sobre la que actúa se encuentre deshabilitada para una Empresa determinada.

La existencia de dicho Permiso no deberá habilitar la funcionalidad.

Del mismo modo, la habilitación de una funcionalidad no deberá crear, conceder ni inferir:

* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* ni autorización efectiva.

La resolución de la habilitación funcional corresponderá al proceso protegido conforme a `RF-CFG-004` y `RN-CFG-008` cuando resulten aplicables.

---

### 7.28. Principio conceptual

Los conceptos implicados en `PRC-016` deberán interpretarse conforme al siguiente principio:

**UsuarioRol materializa la asignación de Rol a Usuario, PermisoRol materializa la asignación de Permiso a Rol y la autorización efectiva se deriva únicamente de las asignaciones válidas conforme a Estado, vigencia, ámbito y demás condiciones de seguridad.**

Por tanto:

* Persona no equivale a Usuario;
* Usuario no equivale a UsuarioRol;
* Rol no equivale a función de dominio;
* Rol no equivale a UsuarioRol;
* Permiso no equivale a PermisoRol;
* Permiso no equivale a regla de negocio;
* existencia histórica no equivale a vigencia;
* Estado no equivale a histórico;
* ámbito no equivale a autorización por sí solo;
* Usuario asignador no equivale necesariamente al Usuario destinatario;
* autorización efectiva no equivale a validez funcional;
* y Auditoria no sustituye el histórico funcional de seguridad;
* Configuracion no equivale a Permiso;
* habilitación funcional no equivale a autorización efectiva;
* autorización efectiva no equivale a habilitación funcional;
* y un Permiso asociado a una funcionalidad deshabilitada no habilita dicha funcionalidad.

---

## 8. Actividades principales

### 8.1. Identificar la necesidad de seguridad

Deberá identificarse la necesidad funcional que requiere una actuación sobre las asignaciones de seguridad.

Podrá corresponder, entre otros casos, a:

* asignar un Rol a un Usuario;
* modificar una asignación UsuarioRol;
* dar de baja una asignación UsuarioRol;
* reactivar una asignación UsuarioRol;
* asignar un Permiso a un Rol;
* modificar una asignación PermisoRol;
* dar de baja una asignación PermisoRol;
* reactivar una asignación PermisoRol;
* modificar un ámbito;
* modificar una vigencia;
* o comprobar una autorización efectiva.

La existencia de una necesidad funcional no deberá implicar automáticamente que la actuación de seguridad resulte válida.

---

### 8.2. Determinar el tipo de actuación

Deberá determinarse qué actuación necesita realizarse.

Podrá tratarse de:

* alta de UsuarioRol;
* modificación de UsuarioRol;
* baja de UsuarioRol;
* reactivación de UsuarioRol;
* alta de PermisoRol;
* modificación de PermisoRol;
* baja de PermisoRol;
* reactivación de PermisoRol;
* o comprobación de autorización efectiva.

Las distintas actuaciones deberán mantenerse diferenciadas cuando produzcan hechos funcionales distintos.

---

### 8.3. Identificar el Usuario afectado

Cuando la actuación corresponda a UsuarioRol deberá identificarse el Usuario destinatario de la asignación.

La existencia de Usuario no deberá implicar por sí sola autorización para realizar cualquier operación.

Deberá mantenerse diferenciado:

* Usuario destinatario;
* Usuario asignador;
* y Usuario actor

cuando estos conceptos correspondan a sujetos distintos.

---

### 8.4. Identificar el Rol

Cuando se gestione UsuarioRol deberá determinarse el Rol que se pretende:

* asignar;
* modificar;
* dar de baja;
* o reactivar.

Rol deberá utilizarse exclusivamente para autorización y seguridad.

No deberá utilizarse para representar funciones académicas, profesionales, organizativas u operativas del dominio.

---

### 8.5. Comprobar que la función corresponde realmente a un Rol

Antes de utilizar Rol deberá comprobarse que el concepto que se desea representar constituye realmente una capacidad de seguridad.

No deberán representarse mediante Rol, únicamente por expresar una función:

* Instructor principal;
* Instructor auxiliar;
* Centro principal;
* conductor;
* responsable de transporte;
* causante principal;
* ni otras funciones contextuales equivalentes.

Cuando una función pertenezca al dominio deberá utilizarse:

* el concepto correspondiente;
* la relación funcional correspondiente;
* o `Tipo`

cuando dicha clasificación resulte adecuada.

---

### 8.6. Identificar el Permiso

Cuando se gestione PermisoRol deberá determinarse el Permiso que se pretende:

* asignar;
* modificar;
* dar de baja;
* o reactivar.

Permiso deberá representar una capacidad concreta de acceso o actuación.

La existencia del Permiso no deberá implicar automáticamente:

* que forme parte de un Rol;
* que esté vigente;
* que resulte aplicable en cualquier ámbito;
* ni que una operación sea funcionalmente válida.

---

### 8.7. Determinar el ámbito de autorización

Cuando la asignación no sea necesariamente global deberá determinarse su ámbito.

Podrá corresponder, según el contexto, a:

* Empresa;
* Centro;
* Acta;
* función administrativa;
* periodo;
* proceso;
* módulo funcional;
* u otro ámbito permitido.

La asignación deberá resultar aplicable únicamente dentro del contexto correspondiente.

`PRC-016` deberá determinar la necesidad funcional del ámbito sin fijar todavía su representación técnica.

---

### 8.8. Determinar si el ámbito se aplica a UsuarioRol o PermisoRol

Cuando resulte necesario limitar una asignación deberá determinarse dónde tiene significado funcional dicha restricción.

El ámbito podrá afectar:

* a UsuarioRol;
* a PermisoRol;
* o al mecanismo que posteriormente determine el diseño.

No deberá duplicarse artificialmente información de ámbito cuando una única representación permita expresar correctamente la autorización.

---

### 8.9. Determinar la vigencia

Cuando una asignación tenga límites temporales deberá determinarse su vigencia.

Podrán existir:

* inicio;
* finalización;
* baja;
* reactivación;
* u otros hechos temporales relevantes.

La vigencia deberá formar parte de las condiciones utilizadas para determinar la autorización efectiva.

Una asignación fuera de vigencia no deberá conceder capacidades actuales.

---

### 8.10. Determinar las Fechas funcionales

Los hechos temporales relevantes deberán conservarse mediante `Fecha`.

Podrán existir Fechas correspondientes a:

* asignación;
* inicio;
* finalización;
* modificación;
* baja;
* reactivación;
* u otros hechos funcionales de seguridad.

Cada Fecha deberá mantener su significado mediante `Tipo`.

Las marcas temporales técnicas no deberán sustituir automáticamente las Fechas funcionales.

---

### 8.11. Determinar el Estado aplicable

Cuando UsuarioRol o PermisoRol utilicen Estado deberá determinarse la situación operativa correspondiente.

Estado deberá mantenerse diferenciado de:

* vigencia;
* Fecha;
* ámbito;
* origen;
* y existencia histórica.

Un Estado activo no deberá conceder autorización cuando otra condición necesaria no resulte válida.

---

### 8.12. Determinar el origen de la asignación

Cuando resulte necesario deberá identificarse el origen funcional de la asignación.

Podrá corresponder a:

* actuación manual;
* necesidad derivada de otro proceso;
* mecanismo automático;
* u otro origen permitido.

El origen deberá poder conservarse para interpretar posteriormente por qué se produjo la asignación.

---

### 8.13. Identificar el Usuario asignador

Cuando la actuación sea realizada mediante una cuenta identificable deberá determinarse el Usuario que realiza o autoriza la asignación.

Usuario asignador podrá conservarse en:

* UsuarioRol;
* PermisoRol;
* modificación;
* baja;
* reactivación;
* u otra actuación de seguridad

cuando corresponda.

Usuario asignador deberá mantenerse diferenciado del Usuario destinatario.

---

### 8.14. Gestionar actuaciones sin Usuario asignador

Cuando una asignación proceda de:

* mecanismo automático;
* proceso sin Usuario;
* u otro origen válido no asociado a una cuenta identificable,

no deberá crearse artificialmente un Usuario asignador.

Deberá conservarse el origen correspondiente cuando resulte necesario para la trazabilidad.

---

### 8.15. Comprobar la existencia de una asignación UsuarioRol equivalente

Antes de crear un UsuarioRol deberá comprobarse si ya existe una asignación aplicable que represente funcionalmente la misma relación.

La existencia de una asignación previa deberá analizarse considerando, cuando corresponda:

* Usuario;
* Rol;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones.

No deberá crearse una asignación redundante cuando la existente ya represente correctamente la relación necesaria.

---

### 8.16. Crear UsuarioRol

Cuando la asignación resulte válida deberá crearse UsuarioRol.

Cada UsuarioRol deberá relacionar exactamente:

* un Usuario;
* y un Rol.

Podrá conservar:

* ámbito;
* Estado;
* vigencia;
* origen;
* Usuario asignador;
* Fechas funcionales;
* observaciones;
* y demás información propia.

---

### 8.17. Garantizar que el Usuario dispone de al menos un Rol aplicable

La gestión de UsuarioRol deberá respetar que todo Usuario disponga de al menos un Rol aplicable.

Antes de una baja o modificación que pueda dejar al Usuario sin ningún Rol aplicable deberá comprobarse esta condición.

No deberá consolidarse una situación que contradiga dicha regla.

---

**Aplicación del Rol por defecto configurado — precisión 2026-10-16:**

Configuracion deberá indicar un Rol por defecto, existente y apto para proporcionar el acceso previsto para ese Rol. Al crear un Usuario se le asignará efectivamente ese Rol mediante UsuarioRol, con Estado activo y ámbito y vigencia aplicables; no habrá una fase funcional estable de Usuario creado sin Rol. Posteriormente, el Administrador del Sistema podrá conceder otros Roles bajo autorización específica. Conceder otro Rol no suprime automáticamente la asignación por defecto.

Al dar de baja una asignación deberá quedar garantizado el Rol por defecto activo y aplicable indicado en Configuracion. Se conservará su asignación válida existente o se establecerá efectivamente cuando sea necesario antes de que la baja pudiera dejar al Usuario sin esa cobertura. Si la asignación que se pretende retirar es precisamente la asignación por defecto y no queda otra asignación por defecto válida conforme a la Configuracion aplicable, la baja no podrá completarse dejando al Usuario sin dicha cobertura. No basta con conocer el valor configurado, contar una relación histórica o futura, ni presumir una asignación que no se haya conservado.

El valor de Configuracion identifica el Rol por defecto; las capacidades efectivas siguen derivándose de UsuarioRol → Rol → PermisoRol → Permiso, con Estado, ámbito y vigencia aplicables. Configuracion no concede permisos directamente. Si falta el valor, es ambiguo, el Rol no es válido o no puede garantizarse la asignación por defecto efectiva, no se comunicará alta de Usuario o baja completa dejando incumplida la regla. No se inventará un Rol ni un conjunto universal de Permisos para resolverlo. La asignación del Rol por defecto no garantiza por sí sola autenticación ni acceso irrestricto: siguen siendo exigibles credenciales, Estado del Usuario, autorización, habilitación y reglas de cada operación.

La configuración aplicable se resolverá conforme a las reglas generales vigentes de Configuracion, incluida su precedencia cuando corresponda, sin presumir ámbitos globales o pertenencia a todas las Empresas. Cambiar el Rol por defecto configurado no reescribe automáticamente asignaciones o autorizaciones históricas ni ejecuta una migración masiva de Usuarios. Su mantenimiento deberá preservar la garantía de la asignación por defecto; la forma técnica de representación y de aplicación coordinada queda para su fase responsable.

### 8.18. Permitir varios Roles para un Usuario

Cuando resulte necesario combinar diferentes conjuntos de capacidades, un Usuario podrá disponer de varios UsuarioRol.

Cada asignación deberá conservarse de forma independiente.

La existencia de varios Roles no deberá:

* fusionarlos;
* modificar su significado;
* ni producir un nuevo Rol compuesto de forma implícita.

---

### 8.19. Modificar UsuarioRol

Cuando una asignación UsuarioRol necesite modificarse deberá determinarse qué información puede cambiar.

Podrá afectar, cuando corresponda, a:

* ámbito;
* Estado;
* vigencia;
* origen;
* observaciones;
* u otras condiciones propias.

La modificación deberá preservar la trazabilidad necesaria cuando afecte a la seguridad.

---

### 8.20. Dar de baja UsuarioRol

Cuando un Rol deba dejar de resultar aplicable a un Usuario deberá poder darse de baja la asignación correspondiente.

La baja deberá:

* dejar de conceder la capacidad correspondiente;
* conservar la asignación histórica;
* conservar las Fechas necesarias;
* permitir identificar al Usuario actor cuando exista;
* y mantener el contexto funcional necesario.

No deberá eliminarse físicamente la relación únicamente para representar que dejó de resultar aplicable.

---

La baja manual incluirá la comprobación y garantía efectiva del Rol por defecto configurado conforme a §8.17. Si es necesario establecer su asignación, se identificará el Rol existente indicado en Configuracion, se comprobarán su validez y las condiciones admitidas y se conservará el UsuarioRol y su trazabilidad antes de completar la baja. Es una garantía de continuidad sustentada en RN-SEG-002, no una concesión discrecional de otro Rol ni la creación de un Rol nuevo. La falta de facultad o de garantía suficiente impide comunicar la baja como completa. No se presupone una transacción, reversión o mecanismo técnico concreto.

### 8.21. Reactivar UsuarioRol

Cuando una asignación previamente dada de baja vuelva a resultar válida y las reglas lo permitan deberá poder reactivarse.

La reactivación deberá conservar:

* asignación afectada;
* Fecha;
* origen;
* Usuario actor cuando exista;
* Estado resultante;
* y demás contexto.

La reactivación no deberá eliminar ni ocultar la baja anterior.

---

### 8.22. Comprobar la existencia de PermisoRol equivalente

Antes de asignar un Permiso a un Rol deberá comprobarse que no existe otra asignación funcionalmente equivalente dentro del mismo contexto aplicable.

Deberán considerarse, cuando corresponda:

* Rol;
* Permiso;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones.

No deberá existir duplicidad funcional del mismo Permiso dentro del mismo Rol cuando represente la misma asignación y ámbito.

---

### 8.23. Crear PermisoRol

Cuando la asignación resulte válida deberá crearse PermisoRol.

Cada PermisoRol deberá relacionar exactamente:

* un Rol;
* y un Permiso.

Podrá conservar:

* Estado;
* vigencia;
* Fechas funcionales;
* ámbito;
* origen;
* Usuario asignador;
* observaciones;
* y demás información propia.

---

### 8.24. Permitir un Permiso en varios Roles

Un mismo Permiso podrá formar parte de distintos Roles.

Cada asignación deberá representarse mediante un PermisoRol independiente.

La existencia del mismo Permiso en varios Roles no deberá:

* fusionar dichos Roles;
* duplicar el Permiso como concepto;
* ni modificar el significado del Permiso.

---

### 8.25. Permitir varios Permisos para un Rol

Un Rol podrá disponer de múltiples Permisos.

Las capacidades del Rol deberán derivarse de los PermisoRol válidamente aplicables.

La existencia de un Rol no deberá implicar capacidades que no se encuentren justificadas por los Permisos correspondientes.

---

### 8.26. Modificar PermisoRol

Cuando una asignación PermisoRol necesite modificarse deberá determinarse qué condiciones cambian.

Podrá afectar a:

* Estado;
* vigencia;
* ámbito;
* origen;
* observaciones;
* u otra información propia.

La modificación deberá conservar la trazabilidad necesaria.

---

### 8.27. Dar de baja PermisoRol

Cuando un Permiso deba dejar de formar parte de un Rol dentro de un contexto determinado deberá darse de baja la asignación correspondiente.

La baja deberá impedir que PermisoRol continúe contribuyendo a la autorización efectiva fuera de las condiciones válidas.

La relación histórica deberá conservarse cuando resulte necesaria para interpretar la seguridad anterior.

---

### 8.28. Reactivar PermisoRol

Cuando una asignación PermisoRol previamente dada de baja vuelva a resultar aplicable deberá poder reactivarse cuando las reglas lo permitan.

La reactivación deberá conservar:

* relación afectada;
* Fecha;
* Estado;
* ámbito;
* origen;
* Usuario actor cuando exista;
* y demás trazabilidad necesaria.

La baja anterior no deberá desaparecer.

---

### 8.29. Recibir una solicitud de autorización

Cuando un proceso protegido necesite comprobar la capacidad de un Usuario deberá proporcionar el contexto necesario.

Deberán identificarse, cuando corresponda:

* Usuario;
* operación protegida;
* Permiso requerido;
* ámbito;
* momento funcional;
* y demás condiciones necesarias.

---

### 8.30. Obtener los UsuarioRol aplicables

Para determinar la autorización efectiva deberán identificarse únicamente los UsuarioRol que resulten aplicables.

Deberán considerarse:

* Usuario;
* Estado;
* vigencia;
* ámbito;
* y demás condiciones.

Los UsuarioRol históricos o no aplicables no deberán conceder autorización actual.

Cuando la operación pertenezca a una funcionalidad configurable, la solicitud de autorización no deberá transferir a `PRC-016` la responsabilidad de determinar su habilitación funcional.

El proceso protegido deberá conservar dicha responsabilidad conforme a las reglas aplicables.

---

### 8.31. Obtener los Roles aplicables

A partir de los UsuarioRol válidos deberán identificarse los Roles correspondientes.

La existencia de otros Roles no asignados al Usuario no deberá influir en su autorización efectiva.

Un Rol podrá existir sin estar asignado a ningún Usuario.

---

### 8.32. Obtener los PermisoRol aplicables

Para cada Rol aplicable deberán identificarse los PermisoRol válidos.

Deberán considerarse:

* Rol;
* Permiso;
* Estado;
* vigencia;
* ámbito;
* y demás condiciones correspondientes.

Los PermisoRol históricos, no vigentes o fuera de ámbito no deberán conceder capacidades actuales.

---

### 8.33. Obtener los Permisos aplicables

A partir de los PermisoRol válidos deberán determinarse los Permisos que forman parte de la autorización efectiva del Usuario.

La existencia de un Permiso en el catálogo no deberá influir en la autorización si no se encuentra válidamente relacionado con uno de los Roles aplicables al Usuario.

---

### 8.34. Comprobar compatibilidad de ámbito

Antes de considerar una capacidad como efectiva deberá comprobarse que el ámbito de la asignación permite ejercerla en el contexto solicitado.

La existencia de:

* Rol;
* UsuarioRol;
* PermisoRol;
* o Permiso

fuera del ámbito aplicable no deberá conceder autorización para la operación solicitada.

---

### 8.35. Comprobar vigencia

Deberá comprobarse que las asignaciones necesarias se encuentran vigentes en el momento funcional correspondiente.

Una asignación:

* futura;
* finalizada;
* dada de baja;
* no reactivada;
* o fuera del periodo aplicable

no deberá conceder autorización actual.

---

### 8.36. Comprobar Estado

Cuando Estado forme parte de las condiciones de seguridad deberá comprobarse que permite utilizar la asignación.

La vigencia temporal y el Estado deberán evaluarse conjuntamente cuando ambos resulten aplicables.

---

### 8.37. Determinar la autorización efectiva

La autorización efectiva deberá determinarse únicamente a partir de:

* UsuarioRol aplicables;
* Roles correspondientes;
* PermisoRol aplicables;
* Permisos correspondientes;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones de seguridad aplicables.

La existencia aislada de cualquiera de estos elementos no deberá resultar suficiente cuando falten las demás condiciones necesarias.

---

### 8.38. Determinar autorización positiva

Cuando las condiciones necesarias se cumplan deberá poder determinarse que el Usuario dispone de autorización efectiva para intentar la operación protegida.

La autorización positiva deberá limitarse:

* a la operación;
* al ámbito;
* al momento;
* y al contexto

para los que resulte aplicable.

No deberá interpretarse como autorización universal.

La autorización positiva deberá expresar exclusivamente el resultado de seguridad.

No deberá interpretarse como:

* habilitación funcional de la capacidad para la Empresa;
* validez funcional de la operación;
* ni cumplimiento de las demás condiciones propias del proceso protegido.

---

### 8.39. Determinar autorización negativa

Cuando alguna condición necesaria no se cumpla deberá determinarse que el Usuario no dispone de autorización efectiva para la operación solicitada.

Podrá deberse, entre otras causas, a:

* inexistencia de UsuarioRol aplicable;
* inexistencia de Rol aplicable;
* inexistencia de PermisoRol aplicable;
* inexistencia del Permiso requerido;
* Estado incompatible;
* asignación fuera de vigencia;
* ámbito incompatible;
* baja;
* u otra condición de seguridad.

---

### 8.40. Devolver el Resultado al proceso protegido

Una vez determinada la autorización deberá proporcionarse el Resultado de seguridad al proceso solicitante.

`PRC-016` deberá indicar si existe autorización efectiva.

El proceso protegido deberá continuar evaluando:

* reglas de negocio;
* Estado funcional;
* compatibilidad;
* disponibilidad;
* requisitos;
* y demás condiciones propias.

Una autorización positiva no deberá omitir dichas comprobaciones.

El proceso protegido deberá continuar evaluando:

* habilitación funcional cuando resulte aplicable;
* reglas de negocio;
* Estado funcional;
* compatibilidad;
* disponibilidad;
* requisitos;
* y demás condiciones propias.

---

### 8.41. Mantener separadas autorización y validez funcional

Cuando el Usuario esté autorizado pero la operación resulte inválida conforme a las reglas del dominio, deberá rechazarse desde el proceso funcional correspondiente.

Cuando la operación resulte funcionalmente válida pero el Usuario no disponga de autorización, no deberá permitirse su ejecución.

Cuando la operación pertenezca a una funcionalidad configurable que se encuentre deshabilitada, la autorización de seguridad no deberá habilitarla.

Por tanto, una operación protegida deberá satisfacer, cuando resulten aplicables:

**habilitación funcional**

y

**autorización de seguridad**

y

**validez funcional**.

Cada condición deberá resolverse conforme a la responsabilidad del proceso correspondiente.

---

### 8.42. Revisar asignaciones ante cambios funcionales

Cuando otro proceso identifique que un cambio puede afectar a las asignaciones de seguridad deberá revisarse el contexto correspondiente.

Podrá ser necesario:

* mantener la asignación;
* modificarla;
* darla de baja;
* reactivarla;
* cambiar su ámbito;
* o realizar otra actuación válida.

El cambio funcional no deberá modificar automáticamente UsuarioRol o PermisoRol.

---

### 8.43. Conservar la trazabilidad de UsuarioRol

Las asignaciones, modificaciones, bajas y reactivaciones de UsuarioRol deberán conservar la trazabilidad necesaria cuando afecten a la seguridad.

Deberá poder determinarse, cuando corresponda:

* qué asignación cambió;
* qué situación existía;
* qué actuación se produjo;
* qué Fecha correspondió;
* cuál fue el origen;
* qué Usuario realizó la actuación;
* y cuál fue la situación posterior.

---

### 8.44. Conservar la trazabilidad de PermisoRol

Las asignaciones, modificaciones, bajas y reactivaciones de PermisoRol deberán conservar igualmente la trazabilidad necesaria.

La situación actual del Rol no deberá eliminar la posibilidad de interpretar qué Permisos formaban parte de él en un momento anterior cuando resulte funcionalmente relevante.

---

### 8.45. Registrar Auditoria cuando corresponda

Las actuaciones relevantes de seguridad podrán registrarse mediante Auditoria.

Cuando una operación sea realizada mediante una cuenta identificable deberá poder conservarse el Usuario actor.

Podrán resultar auditables:

* alta;
* modificación;
* baja;
* reactivación;
* comprobaciones relevantes;
* u otras actuaciones.

Auditoria no deberá sustituir UsuarioRol, PermisoRol ni su histórico funcional.

---

### 8.46. Conservar el histórico funcional de seguridad

El proceso deberá permitir reconstruir:

* Roles asignados a cada Usuario;
* Permisos asociados a cada Rol;
* ámbitos;
* vigencias;
* Estados;
* orígenes;
* Usuarios asignadores;
* Fechas;
* modificaciones;
* bajas;
* reactivaciones;
* y demás hechos necesarios.

La situación actual no deberá sustituir la configuración histórica de seguridad.

---

### 8.47. Evitar la reconstrucción histórica a partir del Estado actual

No deberá suponerse que:

* los Roles actuales de un Usuario;
* los Permisos actuales de un Rol;
* los ámbitos actuales;
* o los Estados actuales

representaban necesariamente la situación existente en un momento anterior.

Cuando la interpretación histórica resulte necesaria deberá utilizarse el histórico conservado.

---

### 8.48. Conservar el origen de actuaciones automáticas

Cuando una asignación, baja, reactivación o modificación proceda de un mecanismo automático o proceso sin Usuario deberá conservarse el origen correspondiente.

No deberá atribuirse artificialmente la actuación a un Usuario inexistente.

---

### 8.49. Mantener la independencia entre varias asignaciones

La modificación de un UsuarioRol no deberá modificar automáticamente otros UsuarioRol del mismo Usuario.

La modificación de un PermisoRol no deberá modificar automáticamente otros PermisoRol del mismo Rol.

Cualquier efecto sobre otras asignaciones deberá derivarse de una regla o actuación funcional específica.

---

### 8.50. Mantener la independencia de los conceptos de seguridad

Las actividades de `PRC-016` deberán conservar diferenciados:

* Usuario;
* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* Estado;
* ámbito;
* vigencia;
* Fecha;
* Usuario asignador;
* autorización efectiva;
* y Auditoria.

La modificación de uno no deberá reinterpretar automáticamente los demás cuando representen hechos funcionales distintos.

---

### 8.51. Principio de ejecución

Las actividades de `PRC-016` deberán interpretarse conforme al siguiente principio:

**gestionar seguridad significa conservar explícitamente las asignaciones de Rol a Usuario y de Permiso a Rol, mantener sus condiciones de ámbito, Estado y vigencia, preservar los cambios históricos y derivar la autorización efectiva únicamente de las asignaciones que resulten válidas en el momento y contexto correspondientes.**

Por tanto:

* Usuario no implica autorización;
* Rol no implica asignación;
* Permiso no implica asignación;
* UsuarioRol histórico no implica UsuarioRol aplicable;
* PermisoRol histórico no implica PermisoRol aplicable;
* varios Roles no deberán fusionarse;
* un Permiso podrá formar parte de varios Roles sin duplicarse como concepto;
* no deberá existir PermisoRol equivalente duplicado dentro del mismo contexto;
* baja no equivale a eliminación histórica;
* reactivación no elimina la baja anterior;
* ámbito deberá limitar la autorización cuando corresponda;
* vigencia deberá formar parte de la autorización efectiva;
* autorización positiva no equivale a validez funcional;
* una función del dominio no deberá convertirse artificialmente en Rol;
* y Auditoria no sustituye el histórico funcional de seguridad;
* autorización positiva no equivale a habilitación funcional;
* funcionalidad habilitada no equivale a autorización;
* y `PRC-016` no deberá utilizar Configuracion como sustituto de las asignaciones de seguridad.

---

## 9. Decisiones y condiciones

### 9.1. Determinar si la actuación corresponde realmente a seguridad

Antes de gestionar una asignación deberá determinarse si la necesidad pertenece al ámbito de seguridad.

No deberán resolverse mediante Rol o Permiso funciones:

* académicas;
* profesionales;
* organizativas;
* operativas;
* ni contextuales

cuando dichas funciones pertenezcan al dominio funcional.

Rol deberá utilizarse exclusivamente para autorización y seguridad.

---

### 9.2. Determinar si debe existir UsuarioRol

Cuando un Usuario necesite disponer de un Rol deberá determinarse si corresponde crear un UsuarioRol.

La decisión deberá considerar, cuando corresponda:

* Usuario;
* Rol;
* ámbito;
* Estado;
* vigencia;
* origen;
* Usuario asignador;
* y demás condiciones.

La existencia de Usuario no deberá implicar automáticamente la existencia de un UsuarioRol concreto.

---

### 9.3. Determinar si el Usuario dispone ya de una asignación equivalente

Antes de crear un nuevo UsuarioRol deberá comprobarse si ya existe una asignación funcionalmente aplicable que represente correctamente la relación necesaria.

Deberán considerarse:

* Usuario;
* Rol;
* ámbito;
* vigencia;
* Estado;
* y contexto.

No deberá generarse una asignación redundante cuando otra ya cubra correctamente la misma necesidad funcional.

---

### 9.4. Determinar si un Usuario puede disponer de varios Roles

Un Usuario podrá disponer de varios Roles cuando necesite combinar diferentes conjuntos de capacidades.

Cada Rol deberá conservar su identidad propia.

No deberán fusionarse varios Roles en un Rol implícito únicamente porque se encuentren asignados al mismo Usuario.

---

### 9.5. Determinar si una baja dejaría al Usuario sin Rol aplicable

Antes de dar de baja un UsuarioRol deberá comprobarse si el Usuario conservará al menos un Rol aplicable.

Todo Usuario deberá disponer de al menos un Rol aplicable.

No deberá consolidarse una baja que contradiga dicha condición.

---

Debe comprobarse además que permanece activo y aplicable el Rol por defecto indicado en Configuracion. El resultado favorable requiere su UsuarioRol efectivo ya conservado o establecido conforme a §8.17 antes de completar la baja; el valor configurado no es una asignación implícita. Si se pretende retirar precisamente la cobertura de la asignación por defecto sin otra cobertura de la asignación por defecto válida, no procede completar la baja. Conservar otros Roles no autoriza a suprimir automáticamente esta garantía.

### 9.6. Determinar si debe existir PermisoRol

Cuando un Rol necesite disponer de un Permiso deberá determinarse si corresponde crear PermisoRol.

La decisión deberá considerar:

* Rol;
* Permiso;
* ámbito;
* Estado;
* vigencia;
* origen;
* Usuario asignador;
* y demás condiciones.

La existencia del Permiso no deberá implicar automáticamente su asignación al Rol.

---

### 9.7. Determinar si existe duplicidad funcional de PermisoRol

Antes de crear un PermisoRol deberá comprobarse si existe ya una asignación funcionalmente equivalente.

No deberá existir más de una asignación equivalente del mismo Permiso al mismo Rol dentro del mismo contexto aplicable.

La equivalencia deberá considerar, cuando corresponda:

* Rol;
* Permiso;
* ámbito;
* vigencia;
* Estado;
* y contexto.

---

### 9.8. Determinar si un Permiso puede formar parte de varios Roles

Un mismo Permiso podrá formar parte de distintos Roles.

Cada relación deberá representarse mediante un PermisoRol independiente.

No deberá duplicarse Permiso como concepto únicamente por estar asociado a varios Roles.

---

### 9.9. Determinar si un Rol puede disponer de varios Permisos

Un Rol podrá disponer de múltiples Permisos.

Las capacidades derivadas deberán resultar únicamente de los PermisoRol válidamente aplicables.

No deberá atribuirse al Rol un Permiso que no esté respaldado por la relación correspondiente.

---

### 9.10. Determinar el ámbito aplicable

Cuando una asignación no sea global deberá determinarse el ámbito en que resulta válida.

Podrá corresponder a:

* Empresa;
* Centro;
* Acta;
* función administrativa;
* periodo;
* proceso;
* módulo funcional;
* u otro contexto permitido.

La existencia de una asignación en un ámbito no deberá extenderse automáticamente a otros ámbitos.

---

### 9.11. Determinar dónde se expresa el ámbito

Cuando el ámbito resulte necesario deberá determinarse si afecta funcionalmente a:

* UsuarioRol;
* PermisoRol;
* o al mecanismo que posteriormente establezca el diseño.

`PRC-016` no deberá imponer una representación técnica concreta.

Deberá limitarse a establecer qué restricciones funcionales deben respetarse.

---

### 9.12. Determinar la vigencia aplicable

Cuando una asignación tenga condiciones temporales deberá determinarse si se encuentra vigente.

La decisión podrá depender de:

* Fecha de inicio;
* Fecha de finalización;
* baja;
* reactivación;
* Estado;
* u otras condiciones.

Una asignación histórica fuera de vigencia no deberá conceder autorización actual.

---

### 9.13. Determinar el Estado operativo

Cuando Estado forme parte del modelo de la asignación deberá determinarse si permite considerar UsuarioRol o PermisoRol como aplicable.

Estado deberá evaluarse junto con:

* vigencia;
* ámbito;
* y demás condiciones.

La existencia de Estado activo no deberá resultar suficiente cuando otras condiciones necesarias no se cumplan.

---

### 9.14. Determinar si una modificación debe conservar histórico

Cuando cambie:

* ámbito;
* Estado;
* vigencia;
* origen;
* u otra condición

deberá determinarse si la modificación puede actualizar la asignación existente o si necesita conservar explícitamente la situación anterior.

La decisión deberá preservar la trazabilidad suficiente para interpretar la seguridad histórica.

No deberá reescribirse retrospectivamente la asignación como si siempre hubiera tenido los valores actuales.

---

### 9.15. Determinar si procede baja

Cuando una asignación deba dejar de resultar aplicable deberá determinarse si corresponde una baja.

La baja deberá:

* impedir su utilización actual;
* conservar su existencia histórica;
* conservar las Fechas necesarias;
* y permitir reconstruir la actuación.

La baja no deberá confundirse con eliminación histórica.

---

### 9.16. Determinar si procede reactivación

Cuando una asignación previamente dada de baja vuelva a resultar necesaria deberá determinarse si puede reactivarse.

La reactivación deberá respetar nuevamente:

* Usuario;
* Rol o Permiso;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones.

No deberá eliminar la baja anterior.

---

### 9.17. Determinar el origen de la actuación

Toda actuación de seguridad que necesite trazabilidad deberá poder conservar su origen.

Podrá proceder de:

* Usuario;
* proceso;
* mecanismo automático;
* u otro origen válido.

La inexistencia de Usuario actor no deberá impedir conservar correctamente una actuación automática.

---

### 9.18. Determinar si existe Usuario asignador

Cuando la actuación sea realizada o autorizada mediante una cuenta identificable deberá conservarse el Usuario asignador cuando resulte funcionalmente relevante.

Usuario asignador deberá mantenerse diferenciado del Usuario destinatario de la asignación.

---

### 9.19. Determinar la operación protegida

Cuando `PRC-016` intervenga para comprobar autorización deberá identificarse qué operación necesita realizarse.

La operación podrá corresponder a:

* acceso;
* consulta;
* creación;
* modificación;
* eliminación;
* ejecución;
* u otra capacidad protegida.

Deberá existir un Permiso suficiente para representar la capacidad de seguridad correspondiente.

---

### 9.20. Determinar el Permiso requerido

El proceso protegido deberá aportar o permitir determinar qué Permiso resulta necesario para intentar realizar la operación.

No deberá deducirse autorización únicamente a partir del nombre del Rol.

La comprobación deberá basarse en las relaciones efectivamente existentes.

---

### 9.21. Determinar los UsuarioRol aplicables

Deberán considerarse únicamente los UsuarioRol que:

* correspondan al Usuario;
* se encuentren en Estado aplicable;
* estén vigentes;
* resulten válidos en el ámbito solicitado;
* y cumplan las demás condiciones.

Las asignaciones históricas no aplicables deberán excluirse de la autorización efectiva.

---

### 9.22. Determinar los Roles aplicables

A partir de los UsuarioRol válidos deberán identificarse los Roles correspondientes.

Un Rol existente pero no asignado al Usuario no deberá contribuir a su autorización.

---

### 9.23. Determinar los PermisoRol aplicables

Para cada Rol aplicable deberán identificarse únicamente los PermisoRol que:

* correspondan al Rol;
* se encuentren en Estado válido;
* estén vigentes;
* resulten compatibles con el ámbito;
* y satisfagan las demás condiciones.

---

### 9.24. Determinar los Permisos efectivos

Los Permisos efectivos deberán derivarse exclusivamente de los PermisoRol aplicables asociados a los Roles válidamente asignados al Usuario.

La existencia de un Permiso en el catálogo no deberá otorgar capacidad por sí sola.

---

### 9.25. Determinar la autorización efectiva

La autorización efectiva deberá derivarse de:

* UsuarioRol válidos;
* Rol;
* PermisoRol válidos;
* Permiso;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones de seguridad aplicables.

No deberá almacenarse o inferirse como una propiedad independiente desligada de las relaciones que la justifican.

---

### 9.26. Determinar autorización positiva

La autorización deberá considerarse positiva únicamente cuando el Usuario disponga del Permiso necesario a través de asignaciones válidas en:

* el ámbito;
* el momento;
* y el contexto

correspondientes.

La autorización deberá limitarse a la operación solicitada.

---

### 9.27. Determinar autorización negativa

La autorización deberá considerarse negativa cuando falte cualquier condición necesaria.

Podrá ocurrir, entre otros casos, por:

* inexistencia de UsuarioRol aplicable;
* Rol no asignado;
* UsuarioRol no vigente;
* UsuarioRol fuera de ámbito;
* inexistencia de PermisoRol aplicable;
* PermisoRol no vigente;
* PermisoRol fuera de ámbito;
* inexistencia de Permiso necesario;
* Estado incompatible;
* o cualquier otra condición de seguridad.

---

### 9.28. Determinar las condiciones funcionales adicionales

Una vez obtenida autorización positiva, el proceso protegido deberá determinar si la operación satisface las condiciones funcionales que le correspondan.

Podrán incluir, cuando resulten aplicables:

* habilitación funcional conforme a la Configuracion efectiva;
* reglas de negocio;
* Estado funcional;
* requisitos;
* compatibilidad;
* disponibilidad;
* y demás condiciones propias.

`PRC-016` no deberá sustituir estas decisiones.

La documentación de dominio establece expresamente que disponer de Permiso no implica que la operación sea funcionalmente válida.

Cuando la habilitación funcional resulte configurable deberá resolverse conforme a `RF-CFG-004` y `RN-CFG-008`.

---

### 9.29. Determinar si una función debe modelarse mediante Tipo y no mediante Rol

Cuando una responsabilidad del dominio necesite clasificación deberá comprobarse si corresponde utilizar `Tipo`.

No deberán crearse Roles de seguridad artificiales para representar funciones como:

* Instructor principal;
* conductor;
* Centro principal;
* u otras funciones contextuales.

Esta frontera está establecida expresamente por `RN-SEG-004`.

---

### 9.30. Determinar si un cambio funcional exige revisar seguridad

Cuando otro proceso modifique un contexto relacionado con una asignación deberá decidirse si resulta necesario revisar UsuarioRol o PermisoRol.

La revisión podrá producir:

* mantenimiento;
* modificación;
* baja;
* reactivación;
* cambio de ámbito;
* u otra actuación válida.

El cambio funcional no deberá producir automáticamente el cambio de seguridad.

---

### 9.31. Determinar la trazabilidad necesaria

Las asignaciones, modificaciones, bajas y reactivaciones deberán conservar trazabilidad cuando afecten a la seguridad.

Cuando la operación sea realizada mediante una cuenta de Usuario deberá poder identificarse al Usuario actor.

La trazabilidad no deberá depender únicamente de Auditoria.

---

### 9.32. Principio de decisión

Las decisiones de `PRC-016` deberán interpretarse conforme al siguiente principio:

**una capacidad solo deberá considerarse efectiva cuando exista una cadena válida Usuario → UsuarioRol → Rol → PermisoRol → Permiso dentro del ámbito, vigencia, Estado y contexto aplicables.**

Por tanto:

* Usuario no implica autorización;
* Rol existente no implica Rol asignado;
* Permiso existente no implica Permiso concedido;
* asignación histórica no implica asignación vigente;
* Estado activo no basta si el ámbito o vigencia no son válidos;
* varios Roles no deben fusionarse;
* un Permiso puede pertenecer a varios Roles;
* PermisoRol equivalente no debe duplicarse;
* baja no equivale a eliminación;
* reactivación no elimina la baja previa;
* autorización no equivale a validez funcional;
* y función de dominio no equivale a Rol de seguridad;
* autorización no equivale a habilitación funcional;
* habilitación funcional no equivale a autorización;
* una funcionalidad deshabilitada no convierte en inválidas las asignaciones de seguridad que pudieran existir sobre ella;
* y Configuracion no deberá incorporarse artificialmente a la cadena Usuario → UsuarioRol → Rol → PermisoRol → Permiso.

---

## 10. Excepciones

### 10.1. Usuario sin Rol aplicable

Todo Usuario deberá disponer de al menos un Rol aplicable.

Cuando una actuación de baja, modificación o finalización vaya a dejar al Usuario sin ningún Rol aplicable no deberá consolidarse sin resolver dicha condición.

No deberá considerarse válida una situación estable en la que exista Usuario pero carezca de todo Rol aplicable.

---

La resolución funcional prevista es la asignación del Rol por defecto indicado en Configuracion, conforme a §8.17. Si la referencia o su asignación efectiva no pueden garantizarse, se mantiene el impedimento; no se presume el Rol ni se declara la baja completa. El alta de Usuario también deberá establecer esa asignación por defecto, aunque su procedimiento autónomo permanezca fuera de la baja manual.

### 10.2. Usuario con varios Roles

La existencia de varios Roles no constituye una excepción inválida.

Está permitida cuando el Usuario necesite combinar diferentes conjuntos de capacidades.

Cada UsuarioRol deberá mantenerse independiente.

---

### 10.3. Rol sin Usuarios asignados

Un Rol podrá existir sin encontrarse todavía asignado a ningún Usuario.

Esta situación no constituye error.

El modelo conceptual admite:

`Rol 1 — 0..* UsuarioRol`.

---

### 10.4. Permiso sin Roles asociados

Un Permiso podrá existir sin encontrarse actualmente asignado a ningún Rol.

La existencia del concepto no deberá obligar a crear PermisoRol artificiales.

---

### 10.5. Rol sin Permisos aplicables

Cuando un Rol no disponga de ningún Permiso aplicable deberá poder conservarse si el dominio permite su existencia.

Sin embargo, dicho Rol no deberá conceder capacidades inexistentes.

La autorización deberá derivarse únicamente de los PermisoRol válidos.

---

### 10.6. UsuarioRol duplicado

Cuando se intente crear una asignación funcionalmente redundante del mismo Usuario y Rol dentro del mismo contexto aplicable deberá evitarse la duplicación.

Deberá determinarse si corresponde:

* mantener la asignación existente;
* modificarla;
* reactivarla;
* o realizar otra actuación válida.

No deberá crearse una nueva asignación sin significado funcional diferente.

---

### 10.7. PermisoRol duplicado

No deberá existir duplicidad funcional del mismo Permiso dentro del mismo Rol cuando represente la misma asignación y ámbito.

Cuando se detecte una asignación equivalente deberá utilizarse o modificar la existente conforme a las reglas aplicables.

---

### 10.8. Mismo Permiso en distintos Roles

La presencia de un mismo Permiso en varios Roles no constituye duplicidad.

Cada relación representa un PermisoRol diferente porque corresponde a Roles distintos.

No deberá duplicarse el Permiso como concepto.

---

### 10.9. Mismo Rol en distintos Usuarios

La asignación del mismo Rol a varios Usuarios no constituye duplicidad.

Cada UsuarioRol representa una asignación independiente.

---

### 10.10. Rol utilizado como función académica o profesional

Cuando se intente utilizar Rol para representar una función del dominio deberá rechazarse dicha utilización.

No deberán convertirse en Roles, únicamente por expresar responsabilidad:

* Instructor principal;
* Instructor auxiliar;
* conductor;
* responsable de transporte;
* Centro principal;
* causante principal;
* u otras funciones equivalentes.

---

### 10.11. Ámbito inexistente cuando es obligatorio

Cuando una asignación requiera ámbito y este no pueda determinarse no deberá considerarse aplicable globalmente por defecto.

La situación deberá quedar incompleta hasta disponer del contexto suficiente o resolverse conforme a las reglas aplicables.

---

### 10.12. Ámbito incompatible

Cuando una asignación sea válida en un ámbito pero la operación se solicite en otro, dicha asignación no deberá conceder autorización.

Por ejemplo, un Rol aplicable a una Empresa no deberá extenderse automáticamente a otra Empresa.

---

### 10.13. Ámbito más amplio de lo permitido

Cuando una asignación haya sido definida para un ámbito concreto no deberá ampliarse automáticamente a:

* Empresa completa;
* todos los Centros;
* todas las Actas;
* todos los procesos;
* ni todo el sistema.

La ampliación deberá constituir una decisión de seguridad explícita cuando las reglas lo permitan.

---

### 10.14. Asignación futura

Cuando la Fecha de inicio todavía no haya llegado, la asignación podrá conservarse históricamente o como prevista, pero no deberá conceder autorización actual.

---

### 10.15. Asignación finalizada

Cuando la vigencia haya finalizado, la asignación no deberá contribuir a la autorización actual.

Deberá conservarse como histórico.

---

### 10.16. Asignación dada de baja

Una asignación dada de baja no deberá conceder autorización mientras permanezca en dicha situación.

La baja no deberá eliminar la relación histórica.

---

### 10.17. Reactivación inválida

No deberá reactivarse una asignación cuando:

* Usuario;
* Rol;
* Permiso;
* ámbito;
* vigencia;
* o demás condiciones

no permitan nuevamente su aplicación.

La existencia histórica previa no deberá justificar por sí sola la reactivación.

---

### 10.18. Reactivación después de baja

Cuando una asignación sea reactivada deberán conservarse:

* baja anterior;
* Fecha de reactivación;
* origen;
* Usuario actor cuando exista;
* y nueva situación.

La reactivación no deberá reescribir el histórico como si la baja nunca hubiera ocurrido.

---

### 10.19. Estado activo fuera de vigencia

Cuando una asignación figure operativamente activa pero se encuentre fuera de vigencia no deberá conceder autorización.

Estado y vigencia deberán evaluarse conjuntamente.

---

### 10.20. Vigencia válida con Estado incompatible

Cuando el periodo temporal sea válido pero Estado no permita utilizar la asignación, no deberá existir autorización efectiva mediante dicha relación.

---

### 10.21. Usuario asignador igual al Usuario destinatario

Cuando las reglas permitan que un Usuario realice una asignación sobre sí mismo, ambos papeles podrán corresponder al mismo Usuario.

Sin embargo, deberán conservarse semánticamente diferenciados:

* Usuario destinatario;
* Usuario asignador.

No deberá inferirse que toda autoasignación es válida.

La autorización para realizarla deberá comprobarse igualmente.

---

### 10.22. Asignación automática sin Usuario asignador

Cuando una asignación sea automática o proceda de un proceso sin Usuario no deberá exigirse artificialmente un Usuario asignador.

Deberá conservarse su origen funcional cuando corresponda.

---

### 10.23. Origen desconocido

Cuando el origen de una asignación resulte necesario para la trazabilidad pero no pueda determinarse no deberá inventarse.

La asignación podrá requerir revisión o quedar incompleta conforme a las reglas aplicables.

---

### 10.24. Permiso requerido inexistente

Cuando una operación protegida requiera una capacidad que no esté representada mediante Permiso no deberá concederse autorización inventando una equivalencia.

Deberá revisarse la definición funcional de seguridad correspondiente.

---

### 10.25. Rol asignado pero sin Permiso requerido

Cuando el Usuario disponga de Rol pero dicho Rol no tenga el Permiso requerido mediante un PermisoRol aplicable, la operación no deberá considerarse autorizada.

---

### 10.26. Permiso existente pero no asignado a ningún Rol del Usuario

La existencia de Permiso en el catálogo no deberá conceder autorización.

Debe existir la cadena válida de asignaciones correspondiente.

---

### 10.27. PermisoRol válido en otro ámbito

Cuando el Rol disponga del Permiso pero el PermisoRol sea válido únicamente en un ámbito diferente al de la operación, no deberá utilizarse para conceder autorización.

---

### 10.28. UsuarioRol válido y PermisoRol no válido

Cuando UsuarioRol resulte aplicable pero PermisoRol:

* no esté vigente;
* se encuentre de baja;
* tenga Estado incompatible;
* o esté fuera del ámbito,

el Usuario no deberá obtener dicho Permiso efectivo.

---

### 10.29. PermisoRol válido y UsuarioRol no válido

Cuando PermisoRol resulte válido para un Rol pero el Usuario no disponga de UsuarioRol aplicable para dicho Rol, el Permiso no deberá formar parte de su autorización efectiva.

---

### 10.30. Autorización positiva con operación funcionalmente inválida

Cuando el Usuario disponga de autorización pero el proceso protegido determine que la operación incumple una regla de negocio, la operación no deberá realizarse.

La denegación deberá atribuirse al ámbito funcional correspondiente, no a seguridad.

---

### 10.31. Autorización positiva con funcionalidad deshabilitada

Cuando el Usuario disponga de autorización efectiva para una operación perteneciente a una funcionalidad configurable que se encuentre deshabilitada para la Empresa, la operación no deberá realizarse por dicha causa funcional.

Esta situación:

* no constituye ausencia de Permiso;
* no constituye inexistencia de UsuarioRol;
* no constituye inexistencia de PermisoRol;
* no constituye incompatibilidad de ámbito;
* no constituye falta de vigencia;
* y no constituye denegación de seguridad.

La decisión deberá atribuirse a la habilitación funcional correspondiente al proceso protegido.

Las asignaciones de seguridad existentes no deberán modificarse, darse de baja ni reinterpretarse automáticamente únicamente porque la funcionalidad se encuentre deshabilitada.

Una habilitación posterior de la funcionalidad tampoco deberá conceder autorización si las asignaciones de seguridad aplicables no la proporcionan.

---

### 10.32. Operación funcionalmente válida sin autorización

Cuando una operación sea funcionalmente válida pero el Usuario carezca de autorización efectiva, no deberá realizarse.

La validez funcional no sustituye la seguridad.

---

### 10.33. Cambio funcional sin cambio de seguridad

Cuando cambie una participación, actividad, Recurso u otro hecho funcional pero las asignaciones de seguridad continúen siendo válidas no deberá modificarse UsuarioRol o PermisoRol únicamente por existir dicho cambio.

La deshabilitación de una funcionalidad configurable no deberá producir por sí sola:

* baja de UsuarioRol;
* baja de PermisoRol;
* eliminación de Rol;
* eliminación de Permiso;
* ni modificación retroactiva de las asignaciones.

Cuando exista además una razón de seguridad para modificar dichas relaciones, deberá tratarse como una actuación de seguridad independiente.

---

### 10.34. Cambio funcional que exige revisión de seguridad

Cuando otro proceso identifique que un cambio puede afectar a la seguridad deberá revisarse la asignación.

La revisión no deberá equivaler automáticamente a:

* baja;
* modificación;
* ni nueva asignación.

Deberá determinarse la consecuencia concreta.

---

### 10.35. Modificación retroactiva de una asignación histórica

Cuando una asignación ya haya producido efectos históricos no deberá modificarse retrospectivamente de manera que resulte imposible conocer sus condiciones anteriores.

Deberá conservarse suficiente trazabilidad para reconstruir:

* Estado;
* ámbito;
* vigencia;
* origen;
* y demás condiciones históricas.

---

### 10.36. Eliminación de UsuarioRol histórico

Una asignación histórica no deberá eliminarse únicamente porque ya no resulte activa.

La baja o finalización deberá representarse mediante los mecanismos funcionales correspondientes.

---

### 10.37. Eliminación de PermisoRol histórico

Un PermisoRol histórico no deberá eliminarse únicamente porque el Permiso haya dejado de formar parte del Rol.

Deberá poder conservarse el periodo y contexto en los que resultó aplicable cuando sea necesario para la trazabilidad.

---

### 10.38. Cambio de Rol posterior

La modificación posterior de la definición o composición actual de un Rol no deberá impedir interpretar qué capacidades resultaban aplicables históricamente cuando dicha interpretación resulte necesaria.

Deberá conservarse suficiente trazabilidad mediante PermisoRol y demás conceptos correspondientes.

---

### 10.39. Cambio de Permiso posterior

Cuando un Permiso cambie posteriormente no deberá reinterpretarse automáticamente el significado histórico de actuaciones anteriores cuando resulte necesario conservarlo.

La evolución deberá respetar el mecanismo de histórico definido por el dominio.

---

### 10.40. Auditoria inexistente

La ausencia de un registro de Auditoria no deberá utilizarse para concluir que UsuarioRol o PermisoRol nunca existieron cuando el histórico funcional los conserva.

Auditoria y asignación funcional deberán mantenerse diferenciadas.

---

### 10.41. Auditoria sin histórico funcional suficiente

Cuando Auditoria registre que se realizó una actuación pero no exista información funcional suficiente en UsuarioRol o PermisoRol para interpretar la seguridad, Auditoria no deberá utilizarse como sustituto de dicha información.

El dominio establece que Auditoria conserva acciones, mientras el histórico funcional conserva significado del dominio.

---

### 10.42. Usuario actor no identificable

Cuando una actuación proceda de un contexto en el que no exista Usuario actor identificable no deberá inventarse uno.

Deberá conservarse el origen disponible.

---

### 10.43. Conflicto entre asignaciones

Cuando distintas asignaciones parezcan producir resultados incompatibles deberá resolverse la autorización conforme a:

* ámbito;
* vigencia;
* Estado;
* UsuarioRol;
* PermisoRol;
* y demás reglas de seguridad aplicables.

`PRC-016` no deberá inventar una regla universal de precedencia no establecida en el dominio.

---

### 10.44. Falta de información suficiente para determinar autorización

Cuando no pueda determinarse correctamente:

* Usuario;
* Permiso requerido;
* ámbito;
* vigencia;
* Estado;
* o relación aplicable,

no deberá concederse autorización por aproximación.

La situación deberá resolverse conforme a las reglas de seguridad correspondientes.

---

### 10.45. Asignación funcional de Recurso confundida con seguridad

Cuando una Persona haya sido asignada como Recurso a una actividad no deberá inferirse automáticamente:

* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* ámbito;
* ni autorización.

La asignación funcional y la asignación de seguridad deberán mantenerse separadas.

---

### 10.46. Función contextual confundida con Rol

Cuando una relación del dominio utilice una función contextual clasificada mediante Tipo no deberá transformarse en Rol de seguridad.

Rol deberá conservarse exclusivamente para autorización y seguridad.

---

### 10.47. Uso de una marca temporal técnica como vigencia

Las marcas técnicas de creación o modificación no deberán utilizarse automáticamente como:

* Fecha de inicio;
* Fecha de baja;
* Fecha de reactivación;
* ni vigencia funcional.

Cuando exista significado temporal de dominio deberá utilizarse Fecha.

---

### 10.48. Principio de tratamiento de excepciones

Las excepciones de `PRC-016` deberán resolverse conforme al siguiente principio:

**la autorización solo deberá concederse cuando exista una cadena completa y aplicable de asignaciones de seguridad, y cualquier ausencia, duplicidad, baja, incompatibilidad de ámbito, falta de vigencia o inconsistencia deberá resolverse sin inventar capacidades ni destruir el histórico.**

Por tanto:

* Usuario sin Rol aplicable constituye una situación incompatible con las reglas actuales;
* Rol sin Usuario no constituye error;
* Permiso sin Rol no constituye necesariamente error;
* UsuarioRol duplicado no debe crearse;
* PermisoRol equivalente no debe duplicarse;
* mismo Permiso en distintos Roles no constituye duplicidad;
* ámbito incompatible impide la autorización;
* vigencia inválida impide la autorización;
* baja impide aplicación actual pero no elimina histórico;
* reactivación no borra la baja;
* asignación automática no exige Usuario artificial;
* Rol no debe sustituir funciones del dominio;
* autorización positiva no garantiza validez funcional;
* operación funcionalmente válida no evita la necesidad de autorización;
* y Auditoria no sustituye UsuarioRol ni PermisoRol;
* funcionalidad deshabilitada no equivale a denegación de seguridad;
* una autorización positiva no habilita una funcionalidad deshabilitada;
* una funcionalidad habilitada no concede autorización;
* y los cambios de habilitación funcional no deberán reescribir automáticamente el histórico de seguridad.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol

`RF-SEG-001` constituye un requisito funcional directo y nuclear de `PRC-016`.

El sistema deberá permitir determinar la autorización efectiva de un Usuario para realizar una operación protegida a partir de los Roles y Permisos que resulten válidamente aplicables.

La autorización deberá derivarse de:

* Usuario;
* UsuarioRol;
* Rol;
* PermisoRol;
* Permiso;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones de seguridad aplicables.

La existencia de Usuario no deberá implicar por sí sola autorización para realizar cualquier operación.

La asignación de Rol a Usuario deberá representarse mediante UsuarioRol.

La asignación de Permiso a Rol deberá representarse mediante PermisoRol.

La autorización deberá mantenerse expresamente diferenciada de la validez funcional de la operación.

También deberá mantenerse diferenciada de la habilitación funcional de capacidades configurables para la Empresa.

Una autorización positiva deberá indicar únicamente que el Usuario dispone de capacidad de seguridad para intentar realizar la operación protegida.

No deberá implicar que la funcionalidad se encuentre habilitada ni que la operación resulte funcionalmente válida.

Un Permiso deberá indicar que el Usuario está autorizado para intentar realizar una operación.

Las reglas de negocio del proceso protegido deberán continuar determinando si dicha operación resulta válida en el contexto funcional concreto.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-SEG-002 — Conservar la trazabilidad de cambios de seguridad

`RF-SEG-002` constituye un requisito funcional directo y nuclear de `PRC-016`.

El sistema deberá permitir conservar la trazabilidad necesaria cuando se produzcan cambios sobre las asignaciones de seguridad que puedan afectar a la autorización.

La trazabilidad deberá aplicarse, cuando corresponda, a:

* asignación de UsuarioRol;
* modificación de UsuarioRol;
* baja de UsuarioRol;
* reactivación de UsuarioRol;
* asignación de PermisoRol;
* modificación de PermisoRol;
* baja de PermisoRol;
* reactivación de PermisoRol.

Cuando la actuación sea realizada mediante una cuenta de Usuario deberá poder identificarse al Usuario actor.

Cuando proceda, la trazabilidad podrá apoyarse en los mecanismos generales de Auditoria.

Auditoria deberá complementar la información funcional de UsuarioRol y PermisoRol, no sustituirla.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo y estructural de `PRC-016`.

Los hechos temporales de seguridad con significado funcional deberán representarse mediante Fecha.

Podrán corresponder, entre otros, a:

* inicio de UsuarioRol;
* finalización de UsuarioRol;
* baja;
* reactivación;
* modificación;
* inicio de PermisoRol;
* finalización de PermisoRol;
* cambio de vigencia;
* y demás hechos temporales relevantes.

Cada Fecha deberá:

* relacionarse con el concepto correspondiente;
* disponer de Tipo;
* y conservar la precisión temporal necesaria.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas

`RF-CAL-006` constituye un requisito funcional directo y estructural de `PRC-016`.

UsuarioRol y PermisoRol deberán poder disponer de múltiples Fechas cuando representen hechos temporales diferentes.

También deberán poder conservarse varias Fechas del mismo Tipo cuando correspondan a hechos históricos distintos.

La incorporación de una nueva Fecha no deberá:

* sobrescribir;
* eliminar;
* ni invalidar automáticamente

una Fecha anterior que continúe representando un hecho histórico válido.

Esta capacidad resultará especialmente necesaria para conservar:

* sucesivos periodos de vigencia;
* bajas;
* reactivaciones;
* modificaciones;
* y demás cambios temporales de seguridad.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y estructural de `PRC-016`.

El sistema deberá conservar la información funcional necesaria para interpretar correctamente las asignaciones de seguridad anteriores aunque posteriormente cambien:

* UsuarioRol;
* PermisoRol;
* Roles;
* Permisos;
* ámbito;
* Estado;
* vigencia;
* relaciones;
* u otras condiciones.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de hechos de seguridad ya producidos.

La reconstrucción histórica no deberá depender exclusivamente de Auditoria.

Deberá poder determinarse mediante los conceptos funcionales del dominio qué asignaciones resultaban aplicables en el momento correspondiente.

**Clasificación:** requisito funcional directo y estructural.

---

### 11.2. Requisitos funcionales contextuales

#### RF-AUD-002 — Registrar mediante Auditoria las acciones relevantes

`RF-AUD-002` constituye un requisito funcional transversal y contextual para `PRC-016`.

Cuando una actuación de seguridad requiera registro auditable deberá poder utilizarse Auditoria.

Podrán resultar auditables, según corresponda:

* asignación;
* modificación;
* baja;
* reactivación;
* u otras actuaciones relevantes.

`RF-SEG-002` determina qué cambios de seguridad necesitan trazabilidad.

`RF-AUD-002` deberá proporcionar el mecanismo general para registrar acciones auditables cuando proceda.

**Clasificación:** requisito funcional transversal y contextual.

---

#### RF-CFG-003 — Gestionar clasificaciones extensibles mediante Tipo

`RF-CFG-003` constituye un requisito funcional contextual para `PRC-016`.

`Tipo` podrá utilizarse cuando una diferencia corresponda realmente a una clasificación extensible.

Podrá intervenir, entre otros casos, en:

* clasificación de Fechas;
* Estados cuando el modelo correspondiente lo utilice;
* funciones contextuales del dominio;
* u otras clasificaciones admitidas.

`Tipo` no deberá utilizarse para sustituir:

* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* ni otros conceptos que necesiten identidad, relaciones, histórico o comportamiento propios.

El requisito general establece precisamente que `Tipo` no debe utilizarse únicamente porque un valor pueda variar o porque resulte conveniente evitar otro concepto de dominio.

**Clasificación:** requisito funcional contextual.

---

#### RF-CFG-004 — Resolver la disponibilidad de funcionalidades configurables para una Empresa

`RF-CFG-004` constituye un requisito funcional contextual condicionado para `PRC-016`.

Cuando una operación protegida pertenezca a una funcionalidad cuya disponibilidad sea configurable para la Empresa, el proceso funcional correspondiente deberá poder determinar si dicha funcionalidad se encuentra habilitada conforme a la Configuracion efectiva.

`PRC-016` deberá mantener dicha resolución diferenciada de la autorización de seguridad.

Por tanto:

* una funcionalidad habilitada no deberá implicar autorización del Usuario;
* una autorización positiva no deberá habilitar una funcionalidad deshabilitada;
* la habilitación funcional no deberá crear UsuarioRol ni PermisoRol;
* y la deshabilitación funcional no deberá dar de baja automáticamente asignaciones de seguridad.

`PRC-016` deberá continuar determinando la autorización exclusivamente mediante las condiciones de seguridad aplicables.

**Clasificación:** requisito funcional contextual condicionado.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-016` aquellos cuyo objeto principal sea:

* crear Persona;
* crear o autenticar Usuario;
* gestionar credenciales;
* asignar Recursos a actividades;
* gestionar planificación;
* gestionar Desplazamientos;
* gestionar acreditaciones;
* gestionar comunicaciones;
* gestionar obligaciones económicas y Pagos;
* determinar situaciones académicas;
* emitir Títulos;
* cerrar Actas;
* resolver la habilitación funcional de capacidades configurables para una Empresa;
* ni realizar las operaciones funcionales protegidas.

Los procesos correspondientes podrán solicitar autorización a `PRC-016`.

`PRC-016` deberá determinar la seguridad aplicable sin absorber la responsabilidad funcional de dichos procesos ni la resolución de su habilitación funcional.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión inicial de `RF-000` determina como requisitos funcionales directos de `PRC-016`:

| Requisito | Función dentro de `PRC-016` |
| -------------- | ---------------------------------------------------------------------- |
| `RF-SEG-001` | Determinar la autorización efectiva mediante UsuarioRol y PermisoRol |
| `RF-SEG-002` | Conservar la trazabilidad de cambios de seguridad |
| `RF-CAL-001` | Representar las Fechas funcionales de seguridad |
| `RF-CAL-006` | Conservar multiplicidad e histórico temporal |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |

Se determinan:

**5 requisitos funcionales directos.**

Deberán distinguirse:

**Requisitos directos nucleares**

* `RF-SEG-001`;
* `RF-SEG-002`.

**Requisitos directos estructurales**

* `RF-CAL-001`;
* `RF-CAL-006`;
* `RF-AUD-001`.

`RF-000` mantiene actualmente el área `SEG` mediante estos requisitos:

- `RF-SEG-001` — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol;
- `RF-SEG-002` — Conservar la trazabilidad de cambios de seguridad;
- `RF-SEG-003` — Autenticar Usuario;
- `RF-SEG-004` — Cerrar sesión de Usuario;
- `RF-SEG-005` — Recuperar credenciales.

`RF-SEG-003`, `RF-SEG-004` y `RF-SEG-005` no constituyen requisitos funcionales directos de `PRC-016`.

Sus responsabilidades corresponden respectivamente a:

- autenticar al `Usuario`;
- finalizar de forma controlada el contexto autenticado;
- y recuperar la capacidad de autenticación.

Estas responsabilidades deberán mantenerse diferenciadas de la gestión de asignaciones de seguridad y de la determinación de la autorización efectiva desarrolladas por este proceso.

---

### 11.5. Criterio de frontera funcional

La trazabilidad funcional de `PRC-016` deberá interpretarse conforme al siguiente principio:

**PRC-016 determina y conserva las asignaciones que permiten derivar autorización de seguridad; no sustituye la identidad de Usuario, las funciones del dominio ni las reglas que determinan la validez funcional de la operación protegida.**

Por tanto:

* Persona no equivale a Usuario;
* Usuario no equivale a UsuarioRol;
* Rol no equivale a función del dominio;
* Rol no equivale a UsuarioRol;
* Permiso no equivale a PermisoRol;
* Permiso no equivale a regla de negocio;
* asignación histórica no equivale a asignación aplicable;
* autorización no equivale a validez funcional;
* Auditoria no equivale a histórico funcional;
* y seguridad funcional no equivale a implementación técnica;
* autorización no equivale a habilitación funcional;
* habilitación funcional no equivale a autorización;
* Configuracion no equivale a asignación de seguridad;
* y Permiso sobre una funcionalidad deshabilitada no habilita dicha funcionalidad.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas de seguridad

#### RN-SEG-001 — Usuario autorizado mediante Rol

`RN-SEG-001` constituye una regla de negocio directa y nuclear de `PRC-016`.

La capacidad de un Usuario para realizar una operación protegida deberá depender de los Roles y Permisos que resulten aplicables.

La existencia de Usuario no deberá implicar por sí sola autorización para realizar cualquier operación.

La autorización obtenida mediante Roles y Permisos deberá mantenerse diferenciada de la habilitación funcional de la operación protegida.

Una autorización positiva no deberá sustituir las condiciones funcionales que correspondan al proceso protegido.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-SEG-002 — Asignación mediante UsuarioRol

`RN-SEG-002` constituye una regla de negocio directa y nuclear de `PRC-016`.

La asignación de Rol a Usuario deberá representarse mediante UsuarioRol.

Todo Usuario deberá disponer de al menos un Rol aplicable.

Los Roles asignados, junto con los Permisos que les correspondan, deberán determinar las capacidades del Usuario para:

* acceder;
* consultar;
* crear;
* modificar;
* eliminar;
* ejecutar;
* u otras operaciones protegidas aplicables.

Un Usuario podrá disponer de varios Roles cuando necesite combinar diferentes conjuntos de capacidades.

UsuarioRol podrá conservar:

* Estado;
* Fechas funcionales;
* ámbito;
* origen;
* Usuario asignador;
* y demás información necesaria para interpretar la asignación.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-SEG-003 — Asignación de Permiso mediante PermisoRol

`RN-SEG-003` constituye una regla de negocio directa y nuclear de `PRC-016`.

La asignación de un Permiso a un Rol deberá representarse mediante PermisoRol.

No deberá existir duplicidad funcional del mismo Permiso dentro del mismo Rol cuando represente:

* la misma asignación;
* y el mismo ámbito.

PermisoRol podrá conservar:

* Usuario asignador;
* Fechas funcionales;
* Estado;
* ámbito;
* y demás información necesaria.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-SEG-004 — Rol no sustituye función de dominio

`RN-SEG-004` constituye una regla de negocio directa y nuclear de `PRC-016`.

Rol deberá utilizarse exclusivamente para autorización y seguridad.

Las funciones:

* académicas;
* profesionales;
* organizativas;
* operativas;
* o contextuales

deberán representarse mediante los conceptos, relaciones y clasificaciones correspondientes.

No deberán representarse mediante Rol únicamente por expresar una función, entre otras:

* Instructor principal;
* Instructor auxiliar;
* Centro principal;
* conductor;
* responsable de transporte;
* causante principal.

Cuando una función contextual necesite clasificación y Tipo resulte el mecanismo adecuado deberá utilizarse Tipo en la relación correspondiente.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-SEG-005 — Cambios de seguridad trazables

`RN-SEG-005` constituye una regla de negocio directa y nuclear de `PRC-016`.

Las:

* asignaciones;
* modificaciones;
* bajas;
* y reactivaciones

de UsuarioRol y PermisoRol deberán poder conservar la trazabilidad necesaria cuando afecten a la seguridad del sistema.

Cuando la operación sea realizada mediante una cuenta de Usuario deberá poder identificarse al Usuario actor.

**Clasificación:** regla de negocio directa y nuclear.

---

### 12.2. Reglas temporales directas

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa y estructural de `PRC-016`.

Las Fechas necesarias para interpretar:

* asignaciones;
* vigencias;
* bajas;
* reactivaciones;
* modificaciones;
* y demás hechos de seguridad

deberán conservarse como Fechas funcionales.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa y estructural de `PRC-016`.

Las marcas temporales técnicas no deberán utilizarse como sustituto de:

* Fecha de inicio de asignación;
* Fecha de finalización;
* Fecha de baja;
* Fecha de reactivación;
* ni demás Fechas funcionales de seguridad.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-009 — Representación funcional mediante Fecha

`RN-CAL-009` constituye una regla de negocio directa y estructural de `PRC-016`.

Todo hecho temporal de seguridad con significado funcional propio deberá poder representarse mediante Fecha.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-010 — Clasificación de Fecha

`RN-CAL-010` constituye una regla de negocio directa y estructural de `PRC-016`.

Toda Fecha funcional deberá disponer de Tipo suficiente para interpretar su significado.

Deberán poder diferenciarse, cuando corresponda:

* inicio;
* finalización;
* baja;
* reactivación;
* modificación;
* u otros hechos temporales.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-011 — Multiplicidad histórica de Fecha

`RN-CAL-011` constituye una regla de negocio directa y estructural de `PRC-016`.

UsuarioRol y PermisoRol podrán disponer de múltiples Fechas.

También podrán existir varias Fechas del mismo Tipo cuando correspondan a hechos históricos diferentes.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-012 — Conservación del histórico temporal

`RN-CAL-012` constituye una regla de negocio directa y estructural de `PRC-016`.

La incorporación de una nueva Fecha no deberá sobrescribir automáticamente otra anterior que represente un hecho histórico válido.

Especialmente:

* una reactivación no deberá eliminar la Fecha de baja anterior;
* una nueva vigencia no deberá borrar periodos anteriores;
* y una modificación no deberá hacer desaparecer Fechas necesarias para reconstruir el recorrido.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-014 — Precisión temporal

`RN-CAL-014` constituye una regla de negocio directa y estructural de `PRC-016`.

Fecha deberá conservar la precisión temporal necesaria para interpretar correctamente la asignación o actuación de seguridad.

Cuando el contexto lo requiera deberá poder conservarse:

* fecha;
* y hora.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-015 — Fecha funcional frente a marca temporal técnica

`RN-CAL-015` constituye una regla de negocio directa y estructural de `PRC-016`.

Los valores técnicos utilizados exclusivamente para registrar:

* creación;
* modificación;
* eliminación lógica;
* u otras actuaciones técnicas

no deberán sustituir ni generar automáticamente una Fecha funcional de seguridad.

**Clasificación:** regla de negocio directa y estructural.

---

### 12.3. Reglas directas de histórico funcional

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y estructural de `PRC-016`.

La información necesaria para interpretar correctamente hechos anteriores de seguridad deberá conservarse aunque posteriormente cambien:

* UsuarioRol;
* PermisoRol;
* ámbito;
* vigencia;
* Estado;
* relaciones;
* o demás condiciones.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de las asignaciones ya producidas.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y estructural de `PRC-016`.

La información necesaria para reconstruir:

* UsuarioRol;
* PermisoRol;
* Roles aplicables;
* Permisos aplicables;
* ámbito;
* vigencia;
* Estado;
* bajas;
* reactivaciones;
* y demás hechos funcionales de seguridad

no deberá depender exclusivamente de Auditoria.

Auditoria podrá complementar dicha información.

No deberá sustituir los conceptos funcionales de seguridad. El mismo principio general ya se aplica en los demás procesos consolidados: el histórico funcional debe poder reconstruirse independientemente de Auditoria.

**Clasificación:** regla de negocio directa y estructural.

---

### 12.4. Reglas de negocio contextuales

#### RN-AUD-003 — Actuaciones auditables

`RN-AUD-003` constituye una regla de negocio transversal y contextual para `PRC-016`.

Las actuaciones de seguridad cuya relevancia requiera registro deberán poder tratarse como acciones auditables.

`RN-SEG-005` deberá determinar la necesidad funcional de trazabilidad.

Auditoria deberá conservar la actuación técnica correspondiente cuando proceda.

**Clasificación:** regla de negocio transversal y contextual.

---

#### RN-AUD-004 — Usuario actor

`RN-AUD-004` constituye una regla de negocio transversal y contextual para `PRC-016`.

Cuando una actuación de seguridad auditable sea realizada mediante una cuenta identificable deberá poder conservarse el Usuario actor conforme al mecanismo general de Auditoria.

Usuario actor deberá mantenerse diferenciado de:

* Usuario destinatario;
* Usuario asignador;
* y demás participantes funcionales

cuando representen papeles distintos.

**Clasificación:** regla de negocio transversal y contextual.

---

#### RN-CFG-003 — Utilización de Tipo para clasificación

`RN-CFG-003` constituye una regla de negocio contextual para `PRC-016`.

Tipo deberá utilizarse cuando una diferencia corresponda realmente a una clasificación extensible y los valores no necesiten identidad, relaciones, histórico o comportamiento funcional propios.

**Clasificación:** regla de negocio contextual.

---

#### RN-CFG-006 — Tipo no sustituye conceptos de dominio

`RN-CFG-006` constituye una regla de negocio contextual para `PRC-016`.

Tipo no deberá utilizarse para sustituir conceptos que necesiten responsabilidades propias.

En particular, no deberá sustituir:

* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* ni ámbito de autorización

cuando estos conceptos requieran identidad, relaciones o histórico propios.

**Clasificación:** regla de negocio contextual.

---

#### RN-CFG-008 — Habilitación de funcionalidades opcionales mediante Configuracion

`RN-CFG-008` constituye una regla de negocio contextual condicionada para `PRC-016`.

Cuando una operación protegida pertenezca a una funcionalidad configurable, su disponibilidad para la Empresa deberá resolverse mediante la Configuracion efectiva conforme al proceso funcional correspondiente.

La habilitación funcional deberá mantenerse diferenciada de la autorización de seguridad.

Por tanto:

* la existencia de Rol no deberá habilitar una funcionalidad;
* la existencia de Permiso no deberá habilitar una funcionalidad;
* UsuarioRol no deberá habilitar una funcionalidad;
* PermisoRol no deberá habilitar una funcionalidad;
* una autorización efectiva positiva no deberá habilitar una funcionalidad deshabilitada;
* y una funcionalidad habilitada no deberá conceder autorización a un Usuario.

La deshabilitación funcional no deberá modificar automáticamente las asignaciones de seguridad existentes.

**Clasificación:** regla de negocio contextual condicionada.

---

### 12.5. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-016` aquellas cuyo objeto principal sea:

* creación y gestión general de Persona;
* autenticación de Usuario;
* credenciales;
* asignación funcional de Recursos;
* planificación;
* Desplazamiento;
* acreditación;
* comunicación;
* economía;
* situación académica;
* emisión de Titulo;
* cierre de Acta;
* habilitación de funcionalidades configurables para una Empresa;
* ni las reglas específicas de las operaciones protegidas.

Las reglas de dichos ámbitos deberán seguir determinando la habilitación y validez funcional de sus propias operaciones cuando corresponda.

`PRC-016` deberá determinar únicamente la autorización de seguridad correspondiente.

---

### 12.6. Síntesis de reglas de negocio directas

La revisión inicial de `DOM-002` determina como reglas de negocio directas de `PRC-016`:

| Regla | Función dentro de `PRC-016` |
| --- | --- |
| `RN-SEG-001` | Determinar capacidades mediante Roles y Permisos |
| `RN-SEG-002` | Materializar la asignación de Rol mediante UsuarioRol |
| `RN-SEG-003` | Materializar la asignación de Permiso mediante PermisoRol |
| `RN-SEG-004` | Reservar Rol exclusivamente para autorización y seguridad |
| `RN-SEG-005` | Conservar trazabilidad de cambios de seguridad |
| `RN-CAL-001` | Conservar Fechas funcionales |
| `RN-CAL-002` | Diferenciar Fecha funcional y marca técnica |
| `RN-CAL-009` | Representar temporalidad funcional mediante Fecha |
| `RN-CAL-010` | Clasificar Fecha mediante Tipo |
| `RN-CAL-011` | Permitir multiplicidad histórica de Fechas |
| `RN-CAL-012` | Conservar histórico temporal |
| `RN-CAL-014` | Conservar precisión temporal |
| `RN-CAL-015` | Separar Fecha funcional y marca técnica |
| `RN-AUD-001` | Conservar histórico funcional |
| `RN-AUD-002` | Mantener histórico independiente de Auditoria |

Se determinan:

**15 reglas de negocio directas.**

Deberán distinguirse:

**Reglas directas nucleares**

* `RN-SEG-001`;
* `RN-SEG-002`;
* `RN-SEG-003`;
* `RN-SEG-004`;
* `RN-SEG-005`.

**Reglas directas estructurales**

* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-CAL-009`;
* `RN-CAL-010`;
* `RN-CAL-011`;
* `RN-CAL-012`;
* `RN-CAL-014`;
* `RN-CAL-015`;
* `RN-AUD-001`;
* `RN-AUD-002`.

---

### 12.7. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-016` deberán interpretarse conforme al siguiente principio:

**la autorización de seguridad deberá derivarse de UsuarioRol y PermisoRol aplicables, conservar sus condiciones temporales y contextuales y mantener trazabilidad suficiente de sus cambios sin utilizar Rol para sustituir funciones del dominio ni Auditoria para sustituir las asignaciones funcionales.**

Por tanto:

* Usuario no implica autorización;
* todo Usuario deberá disponer de al menos un Rol aplicable;
* un Usuario podrá disponer de varios Roles;
* Rol podrá existir sin Usuario asignado;
* Rol no sustituye función de dominio;
* Permiso deberá asignarse mediante PermisoRol;
* PermisoRol equivalente no deberá duplicarse;
* un Permiso podrá pertenecer a varios Roles;
* ámbito deberá limitar la autorización cuando corresponda;
* vigencia y Estado deberán participar en la determinación de autorización;
* baja no equivale a eliminación;
* reactivación no elimina el histórico anterior;
* Fecha funcional no equivale a marca temporal técnica;
* autorización no equivale a validez funcional;
* Auditoria complementa la trazabilidad pero no sustituye UsuarioRol ni PermisoRol;
* y la seguridad funcional no determina su futura implementación técnica;
* autorización de seguridad no equivale a habilitación funcional;
* habilitación funcional no equivale a autorización de seguridad;
* Configuracion no sustituye UsuarioRol ni PermisoRol;
* un Permiso existente sobre una funcionalidad deshabilitada no habilita dicha funcionalidad;
* y la deshabilitación de una funcionalidad no deberá reinterpretar automáticamente el histórico de seguridad.

---

## 13. Procesos relacionados

### 13.1. PRC-011 — Asignar recursos a una actividad

`PRC-011` y `PRC-016` deberán mantenerse expresamente diferenciados.

`PRC-011`

→ gestiona la asignación funcional de un Recurso a una actividad.

`PRC-016`

→ gestiona las asignaciones de Roles a Usuarios y de Permisos a Roles.

La asignación de una Persona como Recurso no deberá otorgar automáticamente:

* UsuarioRol;
* PermisoRol;
* Rol;
* Permiso;
* ámbito;
* ni autorización.

Del mismo modo, disponer de un Rol o Permiso no deberá implicar que la Persona haya sido asignada funcionalmente como Recurso.

Cuando una operación de `PRC-011` se encuentre protegida deberá comprobarse la autorización efectiva mediante `PRC-016`.

`PRC-011` deberá conservar la responsabilidad sobre:

* adecuación;
* disponibilidad;
* compatibilidad;
* periodo de compromiso;
* y validez funcional de la asignación.

Por tanto:

**Usuario autorizado para asignar un Recurso**

no equivale a

**Recurso funcionalmente asignable**.

Esta frontera ya se encuentra establecida en `PRC-011`.

---

### 13.2. PRC-012 — Gestionar un Desplazamiento

Cuando:

* crear;
* modificar;
* consultar;
* confirmar;
* cancelar;
* o registrar

un Desplazamiento constituya una operación protegida deberá comprobarse la autorización correspondiente mediante `PRC-016`.

`PRC-016` deberá conservar la responsabilidad sobre:

* UsuarioRol;
* PermisoRol;
* Roles;
* Permisos;
* ámbito;
* vigencia;
* Estado;
* y autorización efectiva.

`PRC-012` deberá conservar la responsabilidad sobre:

* Desplazamiento;
* origen;
* destino;
* Personas;
* recursos;
* funciones;
* Fechas;
* incidencias;
* y Resultado operativo.

Las funciones propias del Desplazamiento, entre ellas:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* personal de apoyo;

no deberán representarse mediante Rol por el mero hecho de constituir una responsabilidad funcional.

Cuando necesiten clasificación deberá utilizarse el mecanismo de dominio correspondiente, incluido `Tipo` cuando resulte adecuado.

La autorización de un Usuario para gestionar un Desplazamiento no deberá implicar que dicho Desplazamiento resulte funcionalmente válido.

---

### 13.3. PRC-013 — Acreditar un requisito mediante evidencia

Cuando:

* aportar;
* validar;
* rechazar;
* modificar;
* o consultar

evidencia constituya una operación protegida deberá intervenir `PRC-016`.

`PRC-016` deberá conservar la responsabilidad sobre:

* UsuarioRol;
* PermisoRol;
* Roles;
* Permisos;
* ámbito;
* vigencia;
* Estado;
* y autorización efectiva.

`PRC-013` deberá conservar la responsabilidad sobre:

* evidencia;
* validez;
* vigencia funcional;
* acreditación;
* y Resultado.

Por tanto:

**Usuario autorizado para validar**

no equivale a

**evidencia válida**.

La autorización de seguridad y la validez funcional de la evidencia deberán mantenerse diferenciadas.

---

### 13.4. PRC-014 — Gestionar una comunicación

Cuando:

* generar;
* modificar;
* programar;
* cancelar;
* ejecutar;
* o consultar

una comunicación constituya una operación protegida deberá aplicarse la autorización correspondiente.

`PRC-016` deberá determinar si el Usuario dispone de las capacidades de seguridad necesarias.

`PRC-014` deberá conservar la responsabilidad sobre:

* Notificacion;
* NotificacionDestinatario;
* canal;
* destino;
* programación;
* intentos;
* reintentos;
* Resultado;
* y trazabilidad de la comunicación.

Deberán mantenerse diferenciados:

**autorización para gestionar una comunicación**

y

**validez funcional de la comunicación**.

Un Usuario autorizado para gestionar Notificaciones no deberá implicar que cualquier:

* destinatario;
* canal;
* destino;
* programación;
* o contenido

resulte funcionalmente válido.

---

### 13.5. PRC-015 — Gestionar obligaciones económicas y Pagos

Cuando una actuación económica protegida requiera autorización deberá intervenir `PRC-016`.

Podrán encontrarse protegidas, entre otras:

* creación o modificación de ObligacionEconomica;
* registro o validación de Pago;
* aplicación mediante PagoObligacion;
* creación de ApunteContable;
* creación o modificación de ApunteCausante;
* ajuste;
* devolución;
* compensación;
* y otras actuaciones económicas.

`PRC-016` deberá determinar la autorización efectiva.

`PRC-015` deberá conservar la responsabilidad sobre:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* ApunteCausante;
* ajustes;
* devoluciones;
* compensaciones;
* y situación económica.

Por tanto:

**Usuario autorizado para registrar un Pago**

no equivale a

**Pago válido**;

y

**Usuario autorizado para realizar un ajuste**

no equivale a

**ajuste económicamente procedente**.

---

### 13.6. PRC-017 — Cerrar un Acta

Cuando cerrar, revisar o modificar el cierre de un Acta constituya una operación protegida deberá comprobarse la autorización efectiva correspondiente.

`PRC-016` deberá determinar si el Usuario está autorizado.

`PRC-017` deberá conservar la responsabilidad sobre:

* condiciones de cierre;
* comprobaciones funcionales;
* Resultado;
* y cierre efectivo del Acta.

Por tanto:

**Usuario autorizado para cerrar un Acta**

no equivale a

**Acta funcionalmente cerrable**.

La autorización no deberá sustituir las condiciones funcionales exigidas para el cierre.

---

### 13.7. Otros procesos protegidos

Cualquier otro proceso del catálogo podrá relacionarse con `PRC-016` cuando alguna de sus operaciones se encuentre protegida.

Podrán incluirse, según corresponda:

* creación;
* consulta;
* modificación;
* eliminación;
* validación;
* ejecución;
* confirmación;
* cierre;
* u otras operaciones.

La relación deberá seguir siempre el mismo patrón:

**proceso protegido**

→ determina la operación, su habilitación funcional cuando resulte aplicable y su validez funcional;

**PRC-016**

→ determina si el Usuario dispone de autorización efectiva.

Cuando la operación pertenezca a una funcionalidad configurable, su habilitación deberá resolverse por el proceso protegido conforme a `RF-CFG-004` y `RN-CFG-008`.

La existencia de esta relación transversal no deberá convertir cada proceso protegido en parte interna de `PRC-016`.

---

### 13.8. Cambios funcionales que afectan a seguridad

Un cambio producido en otro proceso podrá originar la necesidad de revisar una asignación de seguridad.

La habilitación o deshabilitación de una funcionalidad configurable tampoco deberá implicar automáticamente:

* creación de UsuarioRol;
* baja de UsuarioRol;
* creación de PermisoRol;
* baja de PermisoRol;
* creación o eliminación de Rol;
* ni creación o eliminación de Permiso.

Cuando el cambio funcional requiera además una modificación de seguridad, esta deberá tratarse como una actuación diferenciada de `PRC-016`.

Podrá resultar necesario revisar:

* UsuarioRol;
* PermisoRol;
* ámbito;
* vigencia;
* Estado;
* o capacidad efectiva.

Sin embargo:

**cambio funcional**

no equivale automáticamente a

**cambio de seguridad**.

El proceso originador deberá identificar la necesidad de revisión cuando corresponda.

`PRC-016` deberá determinar la consecuencia concreta sobre las asignaciones.

---

### 13.9. Relación entre procesos

Las relaciones de `PRC-016` con los demás procesos deberán interpretarse conforme al siguiente principio:

**PRC-016 constituye el proceso transversal responsable de gestionar las asignaciones de seguridad y determinar autorización efectiva, mientras cada proceso protegido conserva íntegramente la responsabilidad sobre la validez funcional de sus propias operaciones.**

Deberán mantenerse especialmente diferenciados:

* asignación de Recurso y asignación de Rol;
* función del dominio y Rol;
* evidencia válida y autorización para validarla;
* comunicación válida y autorización para gestionarla;
* hecho económico válido y autorización para registrarlo;
* Desplazamiento válido y autorización para gestionarlo;
* cierre posible y autorización para realizarlo;
* y autorización de seguridad e implementación técnica;
* funcionalidad habilitada y autorización para utilizarla;
* funcionalidad deshabilitada y denegación de seguridad;
* y Configuracion funcional y asignación de seguridad.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

Toda asignación de seguridad funcionalmente relevante deberá conservar información suficiente para reconstruir posteriormente:

* qué Usuario estaba afectado;
* qué Rol estaba asignado;
* qué Permisos correspondían al Rol;
* qué UsuarioRol existía;
* qué PermisoRol existía;
* qué ámbito resultaba aplicable;
* qué vigencia existía;
* qué Estado correspondía;
* qué Fechas resultaban relevantes;
* cuál era el origen de la asignación;
* quién fue el Usuario asignador cuando existió;
* qué cambios se produjeron;
* qué bajas existieron;
* qué reactivaciones se realizaron;
* y qué autorización podía derivarse en un momento y contexto determinados.

La trazabilidad funcional deberá pertenecer a UsuarioRol, PermisoRol y demás conceptos propios de seguridad.

No deberá depender exclusivamente de Auditoria.

---

### 14.2. UsuarioRol

Todo UsuarioRol deberá poder conservarse con suficiente contexto para reconstruir:

* Usuario;
* Rol;
* ámbito;
* Estado;
* vigencia;
* origen;
* Usuario asignador cuando exista;
* Fechas;
* y demás condiciones propias.

La situación actual del Usuario no deberá modificar retroactivamente el significado de una asignación anterior.

---

### 14.3. PermisoRol

Todo PermisoRol deberá permitir reconstruir:

* Rol;
* Permiso;
* ámbito;
* Estado;
* vigencia;
* origen;
* Usuario asignador cuando exista;
* Fechas;
* y demás condiciones.

Un cambio posterior en la composición del Rol no deberá hacer aparecer retrospectivamente que un Permiso siempre formó parte de dicho Rol.

---

### 14.4. Rol histórico

Cuando un Rol cambie posteriormente deberán conservarse los elementos necesarios para interpretar qué capacidades resultaban aplicables en el momento histórico correspondiente.

No deberá reconstruirse la autorización histórica utilizando únicamente la composición actual del Rol.

---

### 14.5. Permiso histórico

Cuando un Permiso cambie posteriormente deberá poder interpretarse correctamente su utilización histórica cuando esta información resulte necesaria.

La evolución posterior no deberá modificar automáticamente el significado de actuaciones anteriores.

---

### 14.6. Ámbito histórico

Cuando una asignación estuviera limitada a un ámbito deberá poder reconstruirse dicho ámbito.

Podrá resultar necesario conocer, según el caso:

* Empresa;
* Centro;
* Acta;
* proceso;
* función administrativa;
* módulo;
* periodo;
* u otro contexto.

Un cambio posterior de ámbito no deberá extender retroactivamente una autorización anterior.

---

### 14.7. Vigencia histórica

Deberá poder determinarse durante qué periodo una asignación resultaba aplicable.

La vigencia podrá estar determinada mediante:

* inicio;
* finalización;
* baja;
* reactivación;
* Estado;
* y demás hechos correspondientes.

La situación vigente actual no deberá utilizarse para reinterpretar periodos históricos.

---

### 14.8. Fechas funcionales

Las Fechas con significado funcional deberán conservarse mediante Fecha.

Podrán representar:

* alta;
* inicio;
* finalización;
* modificación;
* baja;
* reactivación;
* o cualquier otro hecho temporal relevante.

Cada Fecha deberá disponer de Tipo.

Las marcas temporales técnicas no deberán sustituir estos hechos.

---

### 14.9. Baja

Cuando una asignación sea dada de baja deberá conservarse:

* asignación afectada;
* Fecha;
* Estado anterior cuando resulte necesario;
* origen;
* Usuario actor cuando exista;
* y demás contexto.

La baja deberá impedir la utilización actual de la asignación.

No deberá borrar el periodo en que fue válida.

---

### 14.10. Reactivación

Cuando una asignación sea reactivada deberá poder reconstruirse:

* baja anterior;
* Fecha de reactivación;
* origen;
* Usuario actor cuando exista;
* nuevo Estado;
* nueva vigencia cuando corresponda;
* y demás condiciones.

La reactivación no deberá eliminar ni ocultar la baja anterior.

---

### 14.11. Modificaciones

Cuando una asignación sea modificada deberá conservarse suficiente información para interpretar:

* situación anterior;
* modificación;
* Fecha;
* situación posterior;
* origen;
* y Usuario actor cuando exista.

No deberá reescribirse retrospectivamente la asignación como si sus condiciones actuales hubieran sido siempre las mismas.

---

### 14.12. Usuario asignador

Cuando una asignación haya sido realizada o autorizada mediante una cuenta identificable deberá poder conservarse el Usuario asignador cuando resulte necesario.

El cambio posterior:

* de Persona;
* de Usuario;
* de Rol;
* o de cualquier otra relación

no deberá modificar quién realizó originalmente la actuación.

---

### 14.13. Origen automático

Cuando una actuación haya sido producida automáticamente o por un proceso sin Usuario deberá poder conservarse dicho origen.

No deberá inventarse un Usuario asignador para completar artificialmente el histórico.

---

### 14.14. Autorización histórica

Cuando resulte necesario conocer si un Usuario estaba autorizado en un momento anterior deberá reconstruirse la situación utilizando:

* UsuarioRol aplicables en ese momento;
* Roles correspondientes;
* PermisoRol aplicables;
* Permisos correspondientes;
* ámbito histórico;
* vigencia histórica;
* Estado histórico;
* y demás condiciones aplicables.

No deberá utilizarse únicamente la configuración actual de seguridad.

---

### 14.15. Función del dominio

Las funciones funcionales del dominio deberán conservarse mediante sus propios conceptos, relaciones o Tipo cuando corresponda.

El histórico de seguridad no deberá reinterpretar como Roles funciones tales como:

* Instructor principal;
* conductor;
* responsable del transporte;
* Centro principal;
* causante principal;
* u otras responsabilidades contextuales.

Rol deberá mantenerse exclusivamente dentro de la seguridad y autorización.

---

### 14.16. Procesos protegidos

Cuando una operación protegida haya utilizado `PRC-016` deberá mantenerse diferenciada:

**autorización de la operación**

de

**Resultado funcional de la operación**.

La reconstrucción de seguridad podrá explicar si el Usuario tenía capacidad para intentarla.

No deberá utilizarse para reconstruir por sí sola:

* qué ocurrió funcionalmente;
* si la operación tuvo éxito;
* si cumplía las reglas de negocio;
* ni cuál fue su Resultado.

---

### 14.17. Habilitación funcional histórica

Cuando una operación protegida pertenezca a una funcionalidad configurable deberá mantenerse diferenciada:

**autorización histórica de seguridad**

de

**habilitación funcional histórica**.

`PRC-016` deberá permitir reconstruir si el Usuario disponía de autorización conforme a las asignaciones de seguridad aplicables en aquel momento.

El proceso funcional correspondiente deberá conservar la información necesaria para determinar si la funcionalidad se encontraba habilitada cuando resulte necesario interpretar históricamente la operación.

Un cambio posterior de Configuracion no deberá:

* convertir retrospectivamente una autorización positiva en negativa;
* convertir retrospectivamente una autorización negativa en positiva;
* modificar UsuarioRol históricos;
* modificar PermisoRol históricos;
* ni reinterpretar el histórico propio de seguridad.

Del mismo modo, el histórico de seguridad no deberá utilizarse para inferir por sí solo que una funcionalidad se encontraba habilitada.

---

### 14.18. Auditoria

Auditoria podrá conservar actuaciones relevantes realizadas sobre las asignaciones de seguridad.

Podrá aportar información sobre:

* acción;
* Usuario actor;
* momento técnico;
* elemento afectado;
* y demás contexto auditable.

Sin embargo:

**Auditoria no deberá sustituir el histórico funcional de seguridad.**

`RF-SEG-002` determina expresamente la trazabilidad necesaria para altas, modificaciones, bajas y reactivaciones de UsuarioRol y PermisoRol, mientras Auditoria actúa como mecanismo general de apoyo cuando corresponda.

---

### 14.19. Principio de trazabilidad

La trazabilidad de `PRC-016` deberá interpretarse conforme al siguiente principio:

**la autorización existente en un momento determinado deberá poder reconstruirse mediante las asignaciones de seguridad y las condiciones que realmente resultaban aplicables entonces, sin utilizar el Estado actual ni Auditoria como sustitutos del histórico funcional.**

Por tanto:

* Rol actual no sustituye Rol histórico;
* PermisoRol actual no sustituye PermisoRol histórico;
* ámbito actual no sustituye ámbito anterior;
* vigencia actual no sustituye periodos anteriores;
* reactivación no elimina la baja;
* modificación no reescribe la situación anterior;
* Usuario actor no sustituye UsuarioRol;
* Auditoria no sustituye el histórico funcional;
* y autorización histórica no deberá reconstruirse mediante la seguridad actual;
* autorización histórica no equivale a habilitación funcional histórica;
* Configuracion actual no reinterpreta las asignaciones históricas;
* y seguridad histórica no sustituye el histórico funcional del proceso protegido.

---

## 15. Resultado consolidado del proceso

### 15.1. Recorrido funcional consolidado

`PRC-016` puede representarse inicialmente mediante el siguiente recorrido:

`identificar necesidad de seguridad`

→

`determinar si corresponde a seguridad o a una función del dominio`

→

`identificar Usuario, Rol o Permiso afectados`

→

`determinar ámbito`

→

`determinar vigencia`

→

`determinar Estado`

→

`identificar origen`

→

`identificar Usuario asignador cuando exista`

→

`comprobar asignaciones equivalentes`

→

`crear, modificar, dar de baja o reactivar UsuarioRol`

→

`garantizar que todo Usuario mantiene al menos un Rol aplicable`

→

`crear, modificar, dar de baja o reactivar PermisoRol`

→

`evitar duplicidades funcionales de PermisoRol`

→

`conservar Fechas funcionales`

→

`conservar trazabilidad e histórico`

→

`recibir una solicitud de autorización cuando corresponda`

→

`determinar UsuarioRol aplicables`

→

`determinar Roles aplicables`

→

`determinar PermisoRol aplicables`

→

`determinar Permisos efectivos`

→

`comprobar ámbito`

→

`comprobar vigencia`

→

`comprobar Estado`

→

`determinar autorización efectiva`

→

`devolver el Resultado de seguridad al proceso protegido`

→

`mantener separada la autorización de la validez funcional`.

---

### 15.2. Resultado funcional

El resultado de `PRC-016` constituye:

**un conjunto explícito, contextualizado y trazable de asignaciones UsuarioRol y PermisoRol mediante el que puede determinarse qué capacidades de seguridad dispone un Usuario en un momento y ámbito determinados, sin convertir dichas capacidades en funciones del dominio ni sustituir las reglas funcionales de los procesos protegidos.**

---

### 15.3. Resultado de UsuarioRol

Cuando un Rol sea asignado válidamente a un Usuario deberá existir UsuarioRol.

Deberá poder conocerse:

* Usuario;
* Rol;
* ámbito;
* vigencia;
* Estado;
* origen;
* Usuario asignador cuando exista;
* Fechas;
* y demás contexto.

Todo Usuario deberá mantener al menos un Rol aplicable conforme a las reglas actuales del dominio.

---

### 15.4. Resultado de PermisoRol

Cuando un Permiso forme parte de un Rol deberá existir PermisoRol.

Deberá poder conocerse:

* Rol;
* Permiso;
* ámbito;
* Estado;
* vigencia;
* origen;
* Usuario asignador cuando exista;
* y Fechas.

No deberá existir duplicidad funcional equivalente del mismo Permiso dentro del mismo Rol y ámbito.

---

### 15.5. Resultado de autorización efectiva

Cuando se solicite autorización deberá poder determinarse:

**autorizado**

o

**no autorizado**

para la operación, ámbito, momento y contexto correspondientes.

El Resultado deberá derivarse de la cadena:

`Usuario`

→

`UsuarioRol`

→

`Rol`

→

`PermisoRol`

→

`Permiso`

junto con:

* ámbito;
* vigencia;
* Estado;
* y demás condiciones aplicables.

El Resultado deberá expresar exclusivamente la autorización de seguridad.

No deberá implicar:

* que la funcionalidad se encuentre habilitada;
* que la operación resulte funcionalmente válida;
* ni que puedan omitirse las demás comprobaciones del proceso protegido.

---

### 15.6. Resultado negativo

La ausencia de autorización podrá deberse a:

* Usuario sin asignación aplicable;
* Rol no aplicable;
* falta del Permiso requerido;
* PermisoRol no aplicable;
* ámbito incompatible;
* vigencia inválida;
* Estado incompatible;
* baja;
* u otra condición de seguridad.

La denegación no deberá confundirse con una operación funcionalmente inválida.

Tampoco deberá confundirse con una funcionalidad deshabilitada.

La deshabilitación funcional no constituye por sí sola una causa de autorización negativa de `PRC-016`.

---

### 15.7. Resultado de baja o reactivación

Cuando una asignación sea dada de baja deberá dejar de resultar aplicable sin eliminarse como histórico.

Cuando sea reactivada deberá volver a resultar aplicable únicamente si cumple nuevamente las condiciones necesarias.

La reactivación deberá conservar la baja anterior.

---

### 15.8. Resultado sobre funciones del dominio

`PRC-016` no deberá producir Roles para representar automáticamente:

* funciones académicas;
* funciones profesionales;
* funciones organizativas;
* funciones de transporte;
* funciones económicas;
* ni otras responsabilidades contextuales.

Estas funciones deberán continuar perteneciendo a sus conceptos y relaciones del dominio.

---

### 15.9. Resultado para otros procesos

Los demás procesos podrán recibir de `PRC-016` información sobre autorización efectiva.

Dicha información podrá utilizarse para decidir si un Usuario puede intentar una operación protegida.

No deberá sustituir:

* habilitación funcional;
* requisitos;
* validaciones;
* disponibilidad;
* adecuación;
* compatibilidad;
* acreditación;
* situación económica;
* situación académica;
* ni otras reglas funcionales.

---

### 15.10. Hechos que no produce por sí mismo

`PRC-016` no constituye por sí mismo:

* autenticación;
* creación de Usuario;
* creación de Persona;
* asignación de Recurso;
* Desplazamiento;
* acreditación;
* comunicación;
* Pago;
* obligación económica;
* situación académica;
* emisión de Titulo;
* cierre de Acta;
* ni ejecución de la operación protegida.

---

### 15.11. Granularidad

La definición detallada de `PRC-016` confirma que:

* UsuarioRol;
* PermisoRol;
* ámbito;
* vigencia;
* Estado;
* autorización efectiva;
* bajas;
* reactivaciones;
* y trazabilidad

forman un único núcleo funcional coherente de seguridad.

La asignación de Roles y Permisos y la determinación posterior de autorización utilizan las mismas estructuras centrales.

Por tanto, en esta fase:

**no se identifica una frontera funcional que justifique dividir `PRC-016` en varios procesos independientes.**

La autenticación y demás mecanismos técnicos de identidad permanecen fuera del alcance y no justifican ampliar o dividir el proceso funcional actual.

---

### 15.12. Principio de resultado consolidado

El resultado consolidado de `PRC-016` deberá interpretarse conforme al siguiente principio:

**el proceso conserva explícitamente las asignaciones de Roles y Permisos, mantiene su ámbito, vigencia e histórico y deriva de ellas la autorización efectiva, sin convertir Rol en una función del dominio ni autorización en sustituto de la validez funcional.**

Por tanto:

* Persona no equivale a Usuario;
* Usuario no equivale a UsuarioRol;
* Rol no equivale a función del dominio;
* Rol no equivale a UsuarioRol;
* Permiso no equivale a PermisoRol;
* Usuario existente no equivale a Usuario autorizado;
* asignación histórica no equivale a asignación vigente;
* mismo Permiso en varios Roles no equivale a duplicidad;
* PermisoRol equivalente sí deberá evitarse;
* baja no equivale a eliminación;
* reactivación no elimina la baja;
* ámbito limita autorización cuando corresponda;
* autorización no equivale a validez funcional;
* Auditoria no sustituye el histórico funcional;
* autorización no equivale a habilitación funcional;
* habilitación funcional no equivale a autorización;
* funcionalidad deshabilitada no equivale a denegación de seguridad;
* Configuracion no sustituye UsuarioRol ni PermisoRol;
* y seguridad funcional no equivale a implementación técnica.

---

## 16. Referencias

### 16.1. Documentos de procesos

* [PRC-000 — Marco y Catálogo de Procesos](PRC-000-Marco-y-Catalogo-de-Procesos.md).
* [PRC-011 — Asignar recursos a una actividad](PRC-011-Asignar-Recursos-a-una-Actividad.md).
* [PRC-012 — Gestionar un Desplazamiento](PRC-012-Gestionar-un-Desplazamiento.md).
* [PRC-013 — Acreditar un requisito mediante evidencia](PRC-013-Acreditar-un-Requisito-Mediante-Evidencia.md).
* [PRC-014 — Gestionar una comunicación](PRC-014-Gestionar-una-Comunicacion.md).
* [PRC-015 — Gestionar obligaciones económicas y Pagos](PRC-015-Gestionar-Obligaciones-Economicas-y-Pagos.md).
* [PRC-017 — Cerrar un Acta](PRC-017-Cerrar-un-Acta.md).

---

### 16.2. Dominio

* [DOM-000 — Mapa del dominio](../02-dominio/DOM-000-Mapa-Dominio.md).
* [DOM-001 — Glosario del dominio](../02-dominio/DOM-001-Glosario-Dominio.md).
* [DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md).
* [DOM-003 — Modelo conceptual del dominio](../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md).

---

### 16.3. Requisitos funcionales

* [RF-000 — Marco y Catálogo de Requisitos Funcionales](../03-requisitos/RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md).

Requisitos funcionales directos de `PRC-016` definidos en `RF-000`:

* `RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol`;
* `RF-SEG-002 — Conservar la trazabilidad de cambios de seguridad`;
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`;
* `RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas`;
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.

La trazabilidad funcional directa de `PRC-016` queda desarrollada en la sección 11.

Entre los requisitos contextuales condicionados podrá resultar aplicable `RF-CFG-004` cuando la operación protegida pertenezca a una funcionalidad configurable para la Empresa.

Los requisitos contextuales relacionados se encuentran documentados en la sección 11 y no forman parte del recuento de requisitos funcionales directos.

El área `SEG` incluye además:

- `RF-SEG-003 — Autenticar Usuario`.

`RF-SEG-003` no forma parte de los requisitos directos de `PRC-016`, ya que la autenticación queda fuera de la responsabilidad de este proceso.

Podrá existir una relación contextual entre autenticación y autorización, pero no deberá interpretarse como una incorporación de la autenticación al proceso de gestión de asignaciones de seguridad.

---

### 16.4. Reglas de negocio

* [DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md).

Reglas de negocio directas de `PRC-016` definidas en `DOM-002`:

* `RN-SEG-001`;
* `RN-SEG-002`;
* `RN-SEG-003`;
* `RN-SEG-004`;
* `RN-SEG-005`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-CAL-009`;
* `RN-CAL-010`;
* `RN-CAL-011`;
* `RN-CAL-012`;
* `RN-CAL-014`;
* `RN-CAL-015`;
* `RN-AUD-001`;
* `RN-AUD-002`.

Entre las reglas contextuales condicionadas podrá resultar aplicable `RN-CFG-008` cuando la operación protegida pertenezca a una funcionalidad configurable para la Empresa.

La trazabilidad de las reglas directas y contextuales aplicables a `PRC-016` queda desarrollada en la sección 12.

El área de seguridad incluye además:

- `RN-SEG-006 — Autenticación de Usuario`
- `RN-SEG-010 — Cierre de sesión de Usuario`;
- `RN-SEG-011 — Recuperación de credenciales`.

`RN-SEG-006`, `RN-SEG-010` y `RN-SEG-011` no constituyen reglas directas de `PRC-016`.

La autenticación, el cierre de sesión y la recuperación de credenciales deberán mantenerse diferenciados de la gestión de `UsuarioRol`, `Rol`, `PermisoRol` y `Permiso`, así como de las asignaciones de seguridad gestionadas por este proceso.

---
