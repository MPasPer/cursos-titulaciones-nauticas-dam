# PRC-013 — Acreditar un requisito mediante evidencia

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Acreditar un requisito mediante evidencia |
| **Identificador** | `PRC-013` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-23 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Define el proceso mediante el que se determina, aporta, relaciona, valida y conserva la evidencia necesaria para acreditar el cumplimiento de un requisito dentro de un contexto funcional determinado. |
| **Documentos relacionados** | `PRC-000` · `PRC-001` · `PRC-002` · `PRC-003` · `PRC-004` · `PRC-005` · `PRC-006` · `PRC-007` · `PRC-008` · `PRC-009` · `PRC-011` · `PRC-012` · `PRC-014` · `PRC-016` · `PRC-017` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | acreditación, evidencia, requisito, Documento, vigencia, cumplimiento, validación, trazabilidad, Fecha, Normativa |

---

## Índice

1. [Propósito](#1-propósito)
2. [Alcance](#2-alcance)
3. [Objetivo del proceso](#3-objetivo-del-proceso)
4. [Inicio](#4-inicio)
5. [Resultado](#5-resultado)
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

El propósito de `PRC-013` es describir el recorrido funcional mediante el que se acredita el cumplimiento de un requisito cuando resulte necesario disponer de evidencia suficiente para demostrar que una condición se encuentra satisfecha dentro de un contexto determinado.

`PRC-013` deberá permitir mantener diferenciados:

**requisito**

→ condición cuyo cumplimiento debe determinarse;

**evidencia**

→ hecho, información o elemento utilizado para demostrar dicho cumplimiento;

**acreditación**

→ relación funcional mediante la que una evidencia válida permite justificar el cumplimiento del requisito dentro de un contexto determinado;

**cumplimiento**

→ conclusión funcional resultante respecto de la condición evaluada.

Por tanto:

**existencia de evidencia**

no equivale automáticamente a

**cumplimiento de un requisito**.

Del mismo modo:

**existencia de un Documento**

no equivale automáticamente a

**acreditación válida**.

La evidencia deberá interpretarse siempre dentro del contexto en el que pretenda utilizarse.

Dicho contexto podrá determinar, entre otras cuestiones:

* qué requisito debe acreditarse;
* quién o qué debe satisfacerlo;
* para qué actividad, relación u operación resulta necesario;
* qué evidencia resulta admisible;
* qué condiciones debe cumplir dicha evidencia;
* qué Fecha resulta relevante;
* si existe un periodo de vigencia;
* qué Normativa resulta aplicable;
* qué ámbito debe considerarse;
* y qué consecuencia produce la acreditación.

La evidencia podrá consistir, según corresponda, en:

* Documento;
* certificado;
* autorización;
* habilitación;
* licencia;
* reconocimiento;
* Resultado;
* antecedente;
* evidencia interna;
* evidencia externa;
* hecho ya conservado dentro del Sistema;
* referencia válida a información externa;
* u otro mecanismo admitido por las reglas aplicables.

No deberá exigirse artificialmente un Documento cuando el requisito pueda acreditarse válidamente mediante otra evidencia admitida.

Del mismo modo, la mera declaración de una Persona no deberá considerarse automáticamente acreditación cuando resulte necesaria evidencia formal.

Cuando un hecho válido ya se encuentre conservado dentro del Sistema y constituya evidencia suficiente, `PRC-013` deberá poder utilizarlo sin exigir artificialmente la generación o aportación de documentación externa adicional, salvo que una regla aplicable establezca expresamente dicha necesidad.

La acreditación deberá permitir responder, cuando corresponda, a cuestiones como:

* qué requisito debía satisfacerse;
* qué evidencia se utilizó;
* a quién o a qué correspondía;
* en qué contexto se utilizó;
* cuándo resultaba válida;
* qué Normativa o regla determinaba su validez;
* quién realizó o confirmó la comprobación cuando resulte funcionalmente relevante;
* qué decisión se adoptó;
* y qué evidencia justificó históricamente dicha decisión.

`PRC-013` deberá conservar especialmente la diferencia entre:

**evidencia disponible**

→ elemento que existe y potencialmente puede utilizarse;

**evidencia aplicable**

→ evidencia que corresponde al requisito y al contexto evaluado;

**evidencia válida**

→ evidencia aplicable que satisface las condiciones exigibles;

**acreditación**

→ utilización funcional de dicha evidencia para justificar un cumplimiento;

**cumplimiento**

→ conclusión correspondiente al requisito dentro del contexto evaluado.

La pérdida posterior de vigencia, sustitución, actualización o desaparición de una evidencia no deberá modificar automáticamente el significado histórico de una acreditación ya utilizada válidamente.

Deberá poder conocerse qué evidencia justificó originalmente una decisión cuando dicha información tenga relevancia funcional.

`Auditoria` podrá complementar la trazabilidad técnica de las operaciones realizadas, pero no deberá sustituir la conservación del significado funcional de la acreditación.

---

## 2. Alcance

### 2.1. Incluye

`PRC-013` incluye funcionalmente:

* identificar el requisito que necesita acreditación;
* identificar el sujeto, objeto o contexto al que corresponde dicho requisito;
* determinar si el requisito necesita evidencia formal;
* determinar qué tipos de evidencia resultan admisibles;
* identificar evidencia ya existente;
* recibir o incorporar nueva evidencia cuando corresponda;
* relacionar la evidencia con su contexto funcional;
* determinar si la evidencia corresponde al requisito evaluado;
* comprobar su aplicabilidad;
* comprobar su validez;
* comprobar su vigencia cuando resulte exigible;
* considerar la Fecha funcional relevante;
* considerar la Normativa aplicable;
* considerar el ámbito funcional, temporal, territorial o administrativo cuando corresponda;
* determinar si la evidencia resulta suficiente;
* conservar la relación entre requisito y evidencia cuando tenga relevancia funcional;
* permitir que otros procesos utilicen la acreditación resultante;
* conservar la evidencia utilizada para justificar una decisión histórica;
* revisar una acreditación cuando cambien las condiciones que todavía puedan afectar a una decisión pendiente;
* diferenciar evidencia actual de evidencia histórica;
* y conservar la trazabilidad necesaria para interpretar posteriormente por qué un requisito fue considerado acreditado o no acreditado.

La acreditación podrá resultar necesaria en distintos ámbitos del dominio.

Podrá utilizarse, entre otros casos, para acreditar:

* identidad;
* titulación;
* formación previa;
* Prerrequisito;
* requisito académico;
* realización o superación de una condición;
* reconocimiento de antecedentes;
* requisito médico;
* habilitación;
* autorización;
* capacidad para realizar una función;
* documentación de un Recurso;
* inspección;
* mantenimiento;
* seguro;
* certificación;
* vigencia de una condición;
* cumplimiento administrativo;
* o cualquier otro requisito admitido por el dominio.

Una misma evidencia podrá resultar potencialmente útil para más de un requisito cuando las reglas aplicables lo permitan.

Sin embargo, la validez de una evidencia para un requisito no deberá implicar automáticamente su validez para otro.

De igual forma, una misma evidencia podrá resultar válida en un contexto y no resultar aplicable en otro.

---

### 2.2. No incluye

`PRC-013` no incluye por sí mismo:

* definir las condiciones generales de un Titulo;
* crear un requisito;
* crear un Prerrequisito;
* determinar arbitrariamente qué requisitos resultan exigibles;
* preparar completamente un Acta;
* incorporar un Alumno a un Acta;
* realizar una Practica;
* gestionar una convocatoria de Examen;
* generar un Resultado académico;
* reconocer antecedentes académicos como proceso completo;
* determinar completamente la situación académica de un `AlumnoActa`;
* trasladar un Alumno entre Actas;
* gestionar un cambio de titulación;
* asignar recursos;
* gestionar un Desplazamiento;
* emitir un Titulo;
* cerrar un Acta;
* gestionar completamente una comunicación;
* sustituir las responsabilidades de los procesos que consumen la acreditación;
* ni considerar satisfecho un requisito únicamente porque exista evidencia relacionada.

`PRC-013` deberá determinar y conservar la acreditación necesaria.

El proceso que necesite dicha acreditación deberá continuar siendo responsable de decidir las consecuencias funcionales que correspondan dentro de su propio ámbito.

Por tanto:

**acreditar un requisito**

no equivale necesariamente a

**autorizar una operación**;

**acreditar un requisito**

no equivale necesariamente a

**incorporar un Alumno**;

**acreditar un requisito**

no equivale necesariamente a

**asignar un Recurso**;

**acreditar un requisito**

no equivale necesariamente a

**determinar una situación académica**;

y

**acreditar un requisito**

no equivale necesariamente a

**emitir un Titulo**.

---

### 2.3. Frontera entre requisito y evidencia

El requisito y la evidencia deberán mantenerse como conceptos funcionalmente diferenciados.

El requisito expresa una condición que debe satisfacerse.

La evidencia permite demostrar hechos relevantes para determinar si dicha condición se encuentra satisfecha.

Por tanto:

**requisito**

no equivale a

**evidencia**.

Una evidencia no deberá convertirse en definición del requisito.

Del mismo modo, modificar o sustituir una evidencia no deberá modificar automáticamente la definición de la condición que pretendía acreditar.

La determinación de qué evidencia resulta válida deberá realizarse conforme a las reglas aplicables al requisito y al contexto correspondiente.

---

### 2.4. Frontera entre evidencia y Documento

`PRC-013` deberá mantener diferenciados:

**evidencia**

y

**Documento**.

Un Documento podrá constituir evidencia.

Sin embargo, no toda evidencia deberá ser necesariamente un Documento.

Podrán existir hechos internos del sistema que constituyan evidencia suficiente sin necesidad de generar artificialmente un Documento adicional.

También podrán existir evidencias externas cuya conservación se realice mediante:

* Documento;
* referencia;
* identificación de fuente;
* información estructurada;
* o cualquier otro mecanismo admitido.

Por tanto:

**Documento**

es una posible forma de evidencia,

pero

**evidencia**

no equivale necesariamente a

**Documento**.

---

### 2.5. Frontera entre existencia y validez

La mera existencia de una evidencia no deberá implicar que pueda utilizarse para acreditar un requisito.

Deberán poder diferenciarse:

**existencia**

→ la evidencia se encuentra disponible;

**aplicabilidad**

→ la evidencia corresponde al requisito y al contexto;

**validez**

→ la evidencia satisface las condiciones exigibles;

**vigencia**

→ la evidencia resulta temporalmente válida en el momento relevante;

**suficiencia**

→ la evidencia permite justificar el cumplimiento requerido.

Una evidencia podrá existir y no resultar aplicable.

Podrá resultar aplicable y no encontrarse vigente.

Podrá encontrarse vigente y no ser suficiente por sí sola.

Podrá ser válida para una condición y no para otra.

La acreditación deberá producirse únicamente cuando se satisfagan las condiciones que realmente resulten exigibles.

---

### 2.6. Frontera entre acreditación y cumplimiento

La acreditación proporciona evidencia suficiente para justificar el cumplimiento de un requisito.

Sin embargo, deberá mantenerse diferenciada de la decisión funcional completa que pueda depender de dicho requisito.

Cuando un proceso necesite comprobar varias condiciones, `PRC-013` podrá acreditar una de ellas sin determinar por sí mismo el resultado completo del proceso asociado.

Por ejemplo, acreditar una habilitación necesaria para utilizar un Recurso no deberá implicar automáticamente que dicho Recurso:

* esté disponible;
* sea compatible;
* haya sido asignado;
* ni vaya a ser utilizado.

Del mismo modo, acreditar un Prerrequisito académico no deberá implicar automáticamente:

* incorporación;
* superación;
* obtención del Titulo;
* ni cierre del Acta.

Por tanto, `PRC-013` deberá proporcionar una acreditación funcionalmente interpretable sin absorber las decisiones pertenecientes a otros procesos.

---

### 2.7. Frontera entre información declarada y evidencia acreditada

La información declarada deberá mantenerse diferenciada de la evidencia acreditada.

Una Persona podrá aportar información sobre:

* identidad;
* formación;
* titulaciones;
* experiencia;
* antecedentes;
* habilitaciones;
* autorizaciones;
* u otras circunstancias.

La existencia de dicha declaración podrá iniciar la búsqueda o aportación de evidencia.

Sin embargo, cuando las reglas aplicables exijan acreditación formal:

**información declarada**

no equivaldrá a

**evidencia acreditada**.

La declaración podrá convertirse en información funcionalmente útil, pero no deberá sustituir la evidencia exigible.

---

### 2.8. Frontera entre evidencia interna y evidencia externa

`PRC-013` deberá poder utilizar tanto evidencia interna como externa cuando las reglas aplicables lo permitan.

La evidencia interna podrá proceder de hechos ya conservados dentro del Sistema.

Podrá corresponder, entre otros, a:

* Resultado;
* Practica realizada;
* antecedente reconocido;
* Titulo emitido;
* relación funcional ya validada;
* cumplimiento previamente conservado;
* u otro hecho interno válido.

La evidencia externa podrá proceder de fuentes ajenas al Sistema.

Podrá conservarse mediante:

* Documento;
* certificado;
* referencia;
* identificación de fuente;
* reconocimiento;
* validación;
* u otro mecanismo admitido.

La procedencia interna o externa no deberá determinar por sí sola la validez.

Deberán aplicarse las condiciones correspondientes al requisito y al contexto.

---

### 2.9. Frontera con la vigencia

Cuando la evidencia esté sometida a vigencia deberá comprobarse su validez temporal respecto de la Fecha funcional en la que el requisito deba encontrarse satisfecho.

Por tanto:

**existencia histórica de evidencia**

no equivale a

**vigencia actual**.

Tampoco deberá utilizarse automáticamente la Fecha de consulta como momento de validación.

Deberá determinarse la Fecha funcional relevante para el requisito.

Una evidencia actualmente caducada podrá haber sido válida para justificar una decisión histórica adoptada cuando se encontraba vigente.

De igual forma, una evidencia actualmente vigente no deberá utilizarse para reinterpretar automáticamente una decisión histórica correspondiente a un momento en el que todavía no resultaba válida.

---

### 2.10. Frontera con Normativa

Cuando la acreditación dependa de Normativa deberá utilizarse la disposición aplicable al contexto correspondiente.

Deberán considerarse, cuando proceda:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* Fecha relevante;
* y demás condiciones necesarias.

La Normativa vigente en el momento de consulta no deberá utilizarse automáticamente para reinterpretar acreditaciones históricas.

Cuando una acreditación haya justificado una decisión deberá conservarse información suficiente para determinar qué contexto normativo resultaba aplicable cuando dicha información tenga relevancia funcional.

---

### 2.11. Frontera con la conservación histórica

La sustitución o actualización de una evidencia no deberá eliminar automáticamente el significado de la evidencia utilizada anteriormente.

Cuando una evidencia haya servido para justificar una acreditación deberá poder determinarse posteriormente cuál fue utilizada.

Esto podrá resultar necesario aunque posteriormente:

* se aporte un Documento nuevo;
* se renueve una autorización;
* cambie una habilitación;
* caduque un certificado;
* se sustituya una referencia externa;
* cambie la Normativa;
* se modifique el requisito;
* o cambie cualquier otra condición relacionada.

La conservación histórica deberá responder a la necesidad de interpretar las decisiones producidas.

No deberá implicar duplicación indiscriminada de todos los elementos relacionados.

`Auditoria` podrá registrar operaciones técnicas, pero no deberá constituir la única fuente para reconstruir qué evidencia justificó funcionalmente una acreditación.

---

### 2.12. Frontera con los procesos asociados

Otros procesos podrán solicitar o utilizar una acreditación.

Entre ellos podrán encontrarse procesos relativos a:

* condiciones de Titulo;
* preparación de Acta;
* incorporación de Alumno;
* Practica;
* antecedentes académicos;
* Examen;
* situación académica;
* traslado entre Actas;
* cambio de titulación;
* asignación de recursos;
* Desplazamiento;
* emisión de Titulo;
* cierre de Acta;
* u otros procesos que necesiten comprobar requisitos.

El proceso asociado deberá indicar el contexto funcional en el que necesita la acreditación.

`PRC-013` deberá proporcionar información suficiente para que dicho proceso pueda determinar:

* qué requisito se ha evaluado;
* qué evidencia se ha utilizado;
* si resulta válida;
* qué Fecha se ha considerado;
* y qué resultado de acreditación se ha obtenido.

El proceso asociado conservará la responsabilidad sobre la decisión que pertenezca a su ámbito.

---

### 2.13. Principio de alcance

El alcance de `PRC-013` deberá interpretarse conforme al siguiente principio:

**acreditar un requisito consiste en determinar y conservar que una evidencia válida, aplicable y suficiente justifica el cumplimiento de una condición dentro de un contexto funcional determinado, sin confundir la evidencia con el requisito ni absorber la decisión completa del proceso que necesita dicha acreditación.**

Por tanto:

* requisito no equivale a evidencia;
* Documento no equivale necesariamente a evidencia;
* evidencia no equivale necesariamente a Documento;
* existencia de evidencia no implica aplicabilidad;
* aplicabilidad no implica vigencia;
* vigencia no implica necesariamente suficiencia;
* información declarada no equivale a acreditación formal;
* evidencia interna podrá ser suficiente cuando las reglas lo permitan;
* evidencia externa no deberá considerarse automáticamente superior a la interna;
* acreditación no equivale a autorización técnica;
* acreditación no equivale a la decisión completa del proceso asociado;
* una evidencia posterior no deberá reescribir automáticamente la utilizada históricamente;
* y `Auditoria` no deberá sustituir el histórico funcional de la acreditación.

---

## 3. Objetivo del proceso

El objetivo de `PRC-013` es establecer un mecanismo funcional coherente para determinar, obtener, comprobar y conservar la evidencia necesaria para acreditar un requisito o hecho dentro de un contexto determinado.

Este objetivo deriva directamente del marco general de procesos, que define `PRC-013` como responsable de:

* determinar;
* obtener;
* comprobar;
* y conservar

la evidencia necesaria para acreditar un requisito o hecho, manteniendo diferenciados Documento, evidencia, validez, vigencia, acreditación, reconocimiento y satisfacción del requisito.

`PRC-013` deberá permitir que toda acreditación funcionalmente relevante pueda interpretarse mediante información suficiente sobre:

* requisito evaluado;
* sujeto, objeto o contexto al que corresponde;
* evidencia utilizada;
* procedencia de la evidencia;
* aplicabilidad;
* validez;
* vigencia;
* Fecha funcional relevante;
* Normativa aplicable;
* suficiencia;
* resultado de la comprobación;
* relación con el proceso asociado;
* y conservación histórica.

El proceso deberá garantizar que la acreditación:

* responda a un requisito identificable;
* se produzca dentro de un contexto funcional determinado;
* utilice únicamente evidencia admitida por las reglas aplicables;
* diferencie evidencia interna y externa cuando resulte necesario;
* diferencie Documento y evidencia;
* diferencie información declarada y acreditación formal;
* determine la aplicabilidad de la evidencia;
* compruebe su validez;
* compruebe su vigencia cuando corresponda;
* considere la Fecha funcional exigible;
* considere la Normativa aplicable cuando resulte necesaria;
* determine si la evidencia resulta suficiente;
* conserve la relación entre evidencia y requisito;
* permita conocer posteriormente qué evidencia justificó una decisión;
* y mantenga su significado histórico aunque la evidencia cambie posteriormente.

`PRC-013` deberá permitir responder, según el contexto, a cuestiones como:

* qué requisito debe acreditarse;
* por qué resulta necesaria la acreditación;
* quién o qué debe satisfacer el requisito;
* qué evidencias son admisibles;
* si ya existe evidencia válida dentro del Sistema;
* si debe aportarse evidencia externa;
* qué Documento se ha utilizado cuando corresponda;
* si la evidencia corresponde realmente al requisito;
* si se encuentra vigente;
* en qué Fecha debe resultar válida;
* qué Normativa determina sus condiciones;
* si una única evidencia resulta suficiente;
* si se necesitan varias evidencias;
* si existe información declarada pero todavía no acreditada;
* si el requisito puede considerarse acreditado;
* qué proceso utilizará dicha acreditación;
* y qué evidencia justificó históricamente la decisión.

El sistema deberá permitir determinar y utilizar la evidencia válida necesaria cuando la acreditación resulte exigible. La evidencia podrá corresponder a Documento, evidencia interna, evidencia externa, reconocimiento, antecedente válido u otro mecanismo admitido. Cuando un hecho válido ya se encuentre registrado dentro del Sistema no deberá exigirse artificialmente documentación externa adicional, salvo exigencia expresa de una regla aplicable.

El objetivo final será disponer de una acreditación:

* identificable;
* contextualizada;
* vinculada a un requisito;
* sustentada por evidencia suficiente;
* temporalmente interpretable;
* normativamente interpretable cuando corresponda;
* diferenciada del Documento que pueda servirle de soporte;
* diferenciada de la información meramente declarada;
* diferenciada de la decisión completa del proceso asociado;
* trazable;
* y conservada históricamente.

---

## 4. Inicio

### 4.1. Condición general de inicio

`PRC-013` se inicia cuando un proceso, regla o decisión funcional identifica que el cumplimiento de un requisito o hecho necesita ser acreditado mediante evidencia.

La necesidad podrá surgir porque:

* una condición deba demostrarse formalmente;
* exista información declarada que necesite verificación;
* deba comprobarse un Documento;
* deba utilizarse una evidencia interna;
* deba utilizarse una evidencia externa;
* deba comprobarse un antecedente;
* deba comprobarse un reconocimiento;
* deba verificarse una habilitación;
* deba verificarse una autorización;
* deba verificarse una certificación;
* deba comprobarse la vigencia;
* o exista cualquier otra necesidad de acreditación admitida.

La identificación del requisito no deberá implicar automáticamente que exista evidencia suficiente.

Del mismo modo, la existencia de evidencia no deberá implicar automáticamente que el requisito esté acreditado.

---

### 4.2. Inicio derivado de un proceso asociado

Un proceso funcional podrá iniciar `PRC-013` cuando necesite conocer si una condición se encuentra acreditada.

Podrán actuar como procesos asociados, entre otros, aquellos relacionados con:

* Titulo;
* Acta;
* incorporación de Alumno;
* Practica;
* antecedentes académicos;
* Examen;
* situación académica;
* traslado entre Actas;
* cambio de titulación;
* asignación de recursos;
* Desplazamiento;
* emisión;
* cierre;
* u otros ámbitos.

El proceso asociado deberá proporcionar el contexto funcional suficiente para identificar:

* requisito;
* sujeto u objeto;
* actividad o relación;
* Fecha relevante;
* y demás circunstancias necesarias.

`PRC-013` no deberá inferir arbitrariamente el requisito que otro proceso necesita comprobar.

---

### 4.3. Inicio derivado de información declarada

Una Persona podrá aportar información que sugiera el posible cumplimiento de una condición.

Dicha información podrá referirse a:

* identidad;
* titulación;
* formación;
* antecedente;
* habilitación;
* autorización;
* experiencia;
* situación administrativa;
* u otra circunstancia.

Cuando las reglas aplicables exijan acreditación formal, la información declarada deberá provocar la búsqueda, aportación o comprobación de evidencia.

La información declarada no deberá considerarse automáticamente acreditada.

Esta separación está expresamente establecida por las reglas del dominio: cuando un requisito exija evidencia documental, la información declarada por sí sola no permite considerarlo satisfecho.

---

### 4.4. Inicio derivado de evidencia interna

`PRC-013` podrá iniciarse utilizando un hecho ya conservado dentro del Sistema como posible evidencia.

Podrá tratarse, según corresponda, de:

* Resultado;
* Practica realizada;
* Titulo emitido;
* antecedente reconocido;
* reconocimiento previo;
* relación ya validada;
* cumplimiento histórico;
* u otro hecho interno.

Antes de utilizarlo deberá comprobarse:

* que corresponde al requisito;
* que resulta aplicable;
* que conserva validez;
* que se encuentra vigente cuando resulte necesario;
* y que resulta suficiente.

Cuando dicho hecho interno constituya evidencia válida no deberá exigirse artificialmente un Documento externo adicional salvo exigencia expresa.

---

### 4.5. Inicio derivado de evidencia externa

Cuando el requisito dependa de un hecho producido fuera del Sistema podrá resultar necesaria evidencia externa.

Podrá consistir en:

* Documento;
* certificado;
* titulación;
* autorización;
* licencia;
* reconocimiento;
* referencia externa;
* validación de organismo competente;
* u otra evidencia admitida.

Cuando el antecedente proceda de fuera del Sistema deberá poder exigirse la evidencia externa que corresponda.

La procedencia externa no deberá implicar automáticamente:

* validez;
* vigencia;
* autenticidad funcional;
* aplicabilidad;
* ni suficiencia.

---

### 4.6. Inicio derivado de Documento

La existencia o aportación de un Documento podrá iniciar la evaluación de una posible acreditación.

Deberá determinarse:

* a quién o a qué corresponde;
* qué requisito pretende acreditar;
* qué tipo de Documento es;
* qué organismo o fuente lo emite cuando resulte relevante;
* qué Fecha o periodo le corresponde;
* si se encuentra vigente;
* y qué contexto permite interpretarlo.

La existencia del Documento no deberá implicar automáticamente cumplimiento.

Esta frontera forma parte expresamente de la definición de `PRC-013` en `PRC-000`.

---

### 4.7. Inicio derivado de una exigencia de vigencia

`PRC-013` podrá iniciarse o revisarse cuando una acreditación existente deba comprobarse respecto de una Fecha funcional concreta.

Podrá ocurrir cuando:

* un Documento tenga fecha de caducidad;
* una autorización esté limitada temporalmente;
* una habilitación deba encontrarse vigente;
* una certificación tenga periodo de validez;
* una inspección deba estar vigente;
* o cualquier otra evidencia esté sometida a límites temporales.

La comprobación deberá realizarse respecto del momento en el que el requisito deba resultar satisfecho.

La regla general establece que una acreditación limitada temporalmente debe encontrarse vigente en el momento exigible.

---

### 4.8. Inicio derivado de un cambio de evidencia

Cuando una evidencia previamente utilizada sea:

* sustituida;
* renovada;
* actualizada;
* corregida;
* anulada;
* declarada inválida;
* o pierda vigencia,

podrá resultar necesario revisar acreditaciones todavía pendientes o futuras.

La nueva evidencia no deberá modificar automáticamente acreditaciones históricas ya producidas.

Deberá determinarse:

* qué decisiones siguen pendientes;
* qué contexto temporal resulta aplicable;
* qué evidencia debe utilizarse en cada caso;
* y si resulta necesaria una nueva acreditación.

---

### 4.9. Inicio derivado de un cambio normativo

Cuando cambie la Normativa y dicha modificación pueda afectar a una acreditación todavía pendiente o futura deberá revisarse:

* qué requisito resulta aplicable;
* qué evidencia se exige;
* qué condiciones debe cumplir;
* desde qué Fecha resulta aplicable el cambio;
* y qué ámbito se encuentra afectado.

La modificación normativa no deberá reinterpretar automáticamente acreditaciones históricas ya producidas bajo un contexto diferente.

---

### 4.10. Información mínima para iniciar

Para iniciar `PRC-013` deberá existir al menos:

* un requisito o hecho que necesite acreditación;
* y un contexto funcional suficiente para interpretar qué debe demostrarse.

La gestión podrá comenzar aunque todavía:

* no exista evidencia;
* no se conozca el Documento concreto;
* falte una comprobación;
* deba solicitarse información adicional;
* o esté pendiente determinar la vigencia.

No deberá inventarse evidencia para completar una acreditación incompleta.

---

### 4.11. Criterio de inicio

El inicio de `PRC-013` deberá interpretarse conforme al siguiente principio:

**la necesidad de demostrar formalmente un requisito inicia la búsqueda o evaluación de evidencia, pero la acreditación solo podrá consolidarse cuando exista evidencia válida, aplicable y suficiente dentro del contexto correspondiente.**

Por tanto:

* requisito identificado no equivale a requisito acreditado;
* información declarada no equivale a evidencia formal;
* Documento aportado no equivale a Documento válido;
* evidencia existente no equivale a evidencia aplicable;
* evidencia aplicable no equivale necesariamente a evidencia suficiente;
* y una acreditación histórica no deberá revisarse automáticamente por la aparición posterior de nueva evidencia.

---

## 5. Resultado

### 5.1. Resultado general

`PRC-013` podrá producir como resultado:

* requisito acreditado;
* requisito no acreditado;
* acreditación pendiente;
* evidencia insuficiente;
* evidencia no aplicable;
* evidencia no válida;
* evidencia no vigente;
* evidencia pendiente de comprobación;
* necesidad de aportar evidencia adicional;
* necesidad de obtener evidencia externa;
* utilización válida de evidencia interna;
* conservación de acreditación histórica;
* revisión de una acreditación todavía pendiente;
* o imposibilidad de determinar la acreditación con la información disponible.

El resultado deberá expresar únicamente aquello que se haya podido determinar funcionalmente.

No deberán inferirse cumplimientos no demostrados.

---

### 5.2. Resultado de acreditación positiva

Un requisito podrá considerarse acreditado cuando exista evidencia que:

* corresponda al requisito;
* resulte aplicable al contexto;
* cumpla las condiciones exigibles;
* se encuentre vigente cuando corresponda;
* resulte suficiente;
* y pueda utilizarse conforme a las reglas aplicables.

La acreditación deberá poder conservar:

* requisito;
* contexto;
* evidencia utilizada;
* Fecha funcional relevante;
* vigencia considerada;
* Normativa aplicable cuando corresponda;
* y demás información necesaria para interpretar la decisión.

La acreditación positiva no deberá implicar automáticamente el resultado completo del proceso asociado.

---

### 5.3. Resultado de acreditación negativa

Cuando la evidencia disponible permita determinar que el requisito no se encuentra acreditado deberá poder conservarse dicho resultado cuando tenga relevancia funcional.

Podrá ocurrir porque:

* la evidencia no corresponde al requisito;
* no resulta aplicable;
* es inválida;
* ha perdido vigencia;
* no resulta suficiente;
* contradice las condiciones exigibles;
* o existe cualquier otra causa funcionalmente válida.

La acreditación negativa deberá mantenerse diferenciada de la simple ausencia de información.

---

### 5.4. Resultado pendiente

Cuando todavía no exista información suficiente para adoptar una conclusión, la acreditación podrá permanecer pendiente.

Podrán estar pendientes:

* Documento;
* evidencia;
* verificación;
* confirmación externa;
* vigencia;
* Normativa;
* Fecha funcional;
* información del contexto;
* o cualquier otra condición necesaria.

Pendiente no deberá interpretarse como:

* acreditado;
* ni no acreditado.

---

### 5.5. Evidencia insuficiente

Podrá determinarse que existe evidencia relacionada con el requisito pero que no resulta suficiente para justificarlo.

En dicho caso podrá ser necesario:

* aportar evidencia adicional;
* complementar un Documento;
* acreditar otra condición;
* obtener confirmación;
* utilizar varias evidencias conjuntamente;
* o realizar una comprobación adicional.

La existencia parcial de evidencia no deberá convertir automáticamente el requisito en acreditado.

---

### 5.6. Evidencia no aplicable

Una evidencia podrá ser válida en sí misma pero no resultar aplicable al requisito o contexto evaluado.

Podrá suceder porque:

* corresponde a otro requisito;
* pertenece a otra Persona;
* pertenece a otro ámbito;
* corresponde a otra Fecha;
* corresponde a otra titulación;
* corresponde a otro Recurso;
* o no satisface las condiciones contextuales necesarias.

La no aplicabilidad deberá mantenerse diferenciada de la invalidez intrínseca de la evidencia.

---

### 5.7. Evidencia no válida

Una evidencia podrá resultar no válida cuando no cumpla las condiciones necesarias para ser utilizada.

Podrán existir causas como:

* Documento no reconocido;
* emisor no competente;
* información inconsistente;
* evidencia incompleta;
* incumplimiento de requisitos formales;
* imposibilidad de verificarla;
* o cualquier otra condición establecida.

La evidencia no válida no deberá utilizarse para justificar cumplimiento.

---

### 5.8. Evidencia no vigente

Cuando una evidencia se encuentre fuera de su periodo válido respecto de la Fecha funcional exigible deberá considerarse no vigente para dicho contexto.

La regla general de vigencia exige comprobar que Documento o acreditación se encuentre vigente en el momento requerido.

Una evidencia no vigente actualmente podrá conservar significado histórico si fue utilizada legítimamente cuando todavía era válida.

---

### 5.9. Resultado mediante evidencia interna

Cuando un hecho interno del Sistema constituya evidencia válida y suficiente deberá poder utilizarse directamente para acreditar el requisito.

No deberá exigirse artificialmente una copia documental externa adicional cuando las reglas no la exijan.

El resultado deberá conservar la procedencia interna de la evidencia cuando dicha información sea necesaria para interpretar la acreditación.

---

### 5.10. Resultado mediante evidencia externa

Cuando la acreditación dependa de evidencia externa deberá poder conservarse la información necesaria para identificar:

* evidencia;
* fuente;
* Documento cuando corresponda;
* emisor;
* referencia;
* Fecha;
* vigencia;
* validación;
* y contexto de utilización.

Cuando el proceso dependa de un Documento oficial emitido, reconocido o validado por un organismo competente deberá conservarse información suficiente para identificarlo y relacionarlo con el proceso correspondiente.

---

### 5.11. Resultado mediante varias evidencias

Un requisito podrá necesitar más de una evidencia cuando ninguna resulte suficiente de forma aislada.

En ese caso deberá poder conservarse:

* conjunto de evidencias;
* función de cada una;
* contexto;
* y resultado conjunto de acreditación.

No deberá suponerse que todos los requisitos pueden satisfacerse mediante una única evidencia.

Del mismo modo, varias evidencias existentes no deberán considerarse suficientes únicamente por su cantidad.

---

### 5.12. Conservación de la evidencia utilizada

Cuando una evidencia haya sido utilizada para considerar satisfecho un requisito deberá poder determinarse posteriormente cuál fue.

`RF-DOC-006` exige conservar qué Documento, antecedente u otra evidencia justificó originalmente un cumplimiento cuando ello resulte relevante, incluso si posteriormente dicha evidencia es sustituida.

La regla equivalente del dominio establece igualmente que la sustitución posterior no deberá impedir conocer qué evidencia justificó el cumplimiento histórico.

Por tanto, deberán mantenerse diferenciados:

**evidencia actualmente disponible**

y

**evidencia históricamente utilizada**.

---

### 5.13. Resultado de sustitución o renovación

Cuando una evidencia sea sustituida o renovada deberá poder determinarse qué efecto produce sobre acreditaciones futuras o pendientes.

La sustitución podrá:

* mantener la acreditación;
* exigir nueva comprobación;
* ampliar vigencia;
* modificar condiciones;
* sustituir la evidencia aplicable a decisiones futuras;
* o producir otra consecuencia.

No deberá modificar automáticamente las acreditaciones históricas que utilizaron válidamente la evidencia anterior.

---

### 5.14. Resultado sobre el proceso asociado

`PRC-013` deberá devolver al proceso asociado información suficiente para interpretar la acreditación.

Podrá incluir:

* requisito evaluado;
* resultado;
* evidencia utilizada;
* Fecha relevante;
* vigencia;
* causa de no acreditación;
* necesidad de evidencia adicional;
* o cualquier otro elemento necesario.

El proceso asociado deberá decidir las consecuencias dentro de su propio ámbito.

Por ejemplo, una acreditación positiva podrá ser utilizada para:

* permitir una incorporación;
* reconocer una condición;
* considerar un antecedente;
* validar una asignación;
* validar una condición de Desplazamiento;
* permitir continuar una operación;
* u otra consecuencia.

Sin embargo, `PRC-013` no deberá ejecutar automáticamente dichas decisiones.

---

### 5.15. Resultado histórico

Cuando una acreditación haya sido utilizada para adoptar una decisión relevante deberá conservarse suficiente información para reconstruir posteriormente:

* requisito;
* evidencia;
* validez;
* vigencia;
* Fecha;
* Normativa cuando corresponda;
* contexto;
* resultado;
* y relación con la decisión producida.

Los cambios posteriores no deberán reescribir automáticamente esta información.

---

### 5.16. Resultado de imposibilidad de acreditación

Cuando no pueda determinarse válidamente si el requisito se encuentra acreditado deberá poder mantenerse dicha imposibilidad.

Podrá deberse a:

* falta de evidencia;
* evidencia inaccesible;
* evidencia contradictoria;
* imposibilidad de validar su origen;
* ausencia de contexto;
* falta de información temporal;
* imposibilidad de determinar la Normativa aplicable;
* o cualquier otra causa relevante.

La imposibilidad de acreditar deberá mantenerse diferenciada de una determinación expresa de incumplimiento.

---

### 5.17. Consecuencias sobre comunicaciones

Una acreditación podrá generar necesidades de comunicación.

Podrán requerir comunicación:

* solicitud de evidencia;
* petición de subsanación;
* resultado positivo;
* resultado negativo;
* caducidad;
* necesidad de renovación;
* rechazo;
* o cualquier otra circunstancia.

`PRC-013` deberá identificar la necesidad cuando corresponda.

La gestión completa de la comunicación deberá permanecer en `PRC-014`.

---

### 5.18. Consecuencias sobre otros procesos

El resultado de `PRC-013` podrá provocar la continuación, revisión o bloqueo de otro proceso.

Podrá afectar, entre otros, a procesos de:

* incorporación;
* reconocimiento;
* planificación;
* asignación;
* Desplazamiento;
* situación académica;
* emisión;
* cierre;
* u otros.

La consecuencia deberá ser aplicada por el proceso responsable del ámbito afectado.

---

### 5.19. Criterio de resultado

El resultado de `PRC-013` deberá interpretarse conforme al siguiente principio:

**una acreditación expresa si la evidencia disponible permite justificar un requisito dentro de un contexto determinado y deberá conservar suficiente trazabilidad para explicar qué evidencia produjo dicha conclusión.**

Por tanto:

* Documento no equivale a acreditación;
* información declarada no equivale a acreditación;
* evidencia existente no equivale a evidencia válida;
* evidencia válida no equivale necesariamente a evidencia vigente;
* evidencia vigente no equivale necesariamente a evidencia suficiente;
* acreditación positiva no equivale a decisión completa del proceso asociado;
* acreditación negativa no equivale a ausencia de información;
* pendiente no equivale a incumplido;
* evidencia actual no sustituye automáticamente evidencia histórica;
* y `Auditoria` no sustituye la trazabilidad funcional de la acreditación.

---

## 6. Participantes

### 6.1. Criterio general

Los participantes de `PRC-013` deberán interpretarse funcionalmente.

Una Persona, proceso, Documento, evidencia o elemento del dominio podrá intervenir en la acreditación sin adquirir por ello una nueva identidad permanente.

La participación deberá conservar únicamente el contexto necesario para determinar:

* quién solicita o necesita la acreditación;
* quién o qué debe satisfacer el requisito;
* qué evidencia se aporta;
* qué evidencia se valida;
* qué requisito se evalúa;
* quién realiza una comprobación cuando dicha información resulte funcionalmente relevante;
* qué proceso consume el resultado;
* y qué relación existe entre todos estos elementos.

---

### 6.2. Proceso asociado

El proceso asociado representa el contexto funcional que necesita conocer si un requisito se encuentra acreditado.

Podrá corresponder, entre otros, a procesos relacionados con:

* Titulo;
* Acta;
* incorporación;
* Practica;
* antecedentes académicos;
* Examen;
* situación académica;
* traslado;
* cambio de titulación;
* asignación de recursos;
* Desplazamiento;
* emisión;
* cierre;
* u otros ámbitos.

El proceso asociado deberá aportar contexto suficiente para interpretar correctamente la acreditación.

Podrá resultar necesario conocer:

* requisito;
* sujeto u objeto;
* actividad;
* relación funcional;
* Fecha relevante;
* Normativa;
* ámbito;
* y demás condiciones.

`PRC-013` deberá proporcionar el resultado de acreditación.

El proceso asociado deberá conservar la responsabilidad sobre la decisión funcional que le corresponda.

---

### 6.3. Persona

Una Persona podrá participar en `PRC-013` en distintos contextos.

Podrá ser:

* sujeto del requisito;
* aportante de evidencia;
* titular de un Documento;
* Persona cuya habilitación se acredita;
* Alumno;
* Instructor;
* Personal;
* Usuario que realiza una actuación;
* u otra participación funcional válida.

La participación en una acreditación no deberá modificar automáticamente:

* identidad;
* condición académica;
* condición profesional;
* Roles;
* Permisos;
* ni relaciones organizativas.

---

### 6.4. Sujeto del requisito

Cuando un requisito recaiga sobre una Persona deberá poder identificarse quién debe satisfacerlo.

Podrá tratarse, entre otros, de:

* Alumno;
* Instructor;
* Personal;
* conductor;
* Persona responsable;
* u otra Persona.

La identidad del sujeto deberá mantenerse diferenciada de:

* la evidencia utilizada;
* la Persona que aporta dicha evidencia;
* la Persona que realiza la comprobación;
* y el Usuario que registra la operación.

Estas funciones podrán coincidir en algunos contextos, pero no deberán confundirse automáticamente.

---

### 6.5. Objeto del requisito

Un requisito también podrá recaer sobre un elemento distinto de Persona.

Podrá corresponder a:

* Buque;
* Vehiculo;
* Remolque;
* Documento;
* Recurso;
* actividad;
* relación funcional;
* antecedente;
* Resultado;
* u otro concepto del dominio.

La acreditación deberá conservar el contexto suficiente para determinar sobre qué elemento se realiza la comprobación.

---

### 6.6. Aportante de evidencia

Cuando la evidencia sea aportada explícitamente deberá poder identificarse su procedencia cuando resulte relevante.

El aportante podrá ser:

* la propia Persona interesada;
* otra Persona;
* una Empresa;
* un Centro;
* un organismo externo;
* una administración;
* un proceso interno;
* o cualquier otra fuente válida.

La identidad del aportante no deberá implicar por sí sola:

* autenticidad;
* validez;
* vigencia;
* ni suficiencia.

---

### 6.7. Organismo o fuente externa

Cuando la evidencia proceda de fuera del Sistema podrá resultar necesario identificar:

* organismo emisor;
* entidad;
* administración;
* Centro;
* Empresa;
* sistema externo;
* fuente documental;
* u otra procedencia.

Cuando el proceso dependa de un Documento oficial emitido, reconocido o validado por un organismo competente deberá conservarse información suficiente para identificarlo y relacionarlo con el proceso correspondiente.

---

### 6.8. Usuario

Un Usuario podrá intervenir realizando operaciones sobre la acreditación.

Podrá:

* registrar evidencia;
* asociarla a un requisito;
* realizar una comprobación;
* confirmar una validación;
* rechazar una evidencia;
* registrar un Resultado;
* o realizar otra actuación autorizada.

La capacidad técnica del Usuario para realizar dichas operaciones deberá mantenerse diferenciada de:

* validez de la evidencia;
* satisfacción del requisito;
* función de dominio de la Persona;
* y decisión funcional del proceso asociado.

La autorización deberá resolverse mediante los mecanismos de seguridad correspondientes.

---

### 6.9. Persona que comprueba o valida

Cuando resulte necesario conservar quién realizó una comprobación funcional podrá identificarse la Persona o Usuario correspondiente.

Dicha identificación podrá resultar relevante cuando:

* la validación requiera intervención humana;
* exista responsabilidad funcional;
* una evidencia necesite revisión;
* se produzca una decisión excepcional;
* o exista una necesidad histórica o de trazabilidad.

La identificación de quien realiza la comprobación no deberá convertirse automáticamente en prueba de que la acreditación es correcta.

---

### 6.10. Documento

Documento podrá participar como soporte de evidencia.

Podrá acreditar, entre otras posibilidades:

* identidad;
* titulación;
* habilitación;
* autorización;
* inspección;
* seguro;
* requisito médico;
* antecedente;
* certificación;
* o cualquier otra condición admitida.

Documento deberá conservar su identidad propia.

No deberá confundirse con:

* requisito;
* cumplimiento;
* acreditación;
* reconocimiento;
* ni Resultado.

---

### 6.11. Evidencia interna

Evidencia interna representa un hecho, relación o información ya conservada dentro del Sistema que puede utilizarse para justificar un requisito.

Podrá corresponder, según el contexto, a:

* Resultado;
* Practica realizada;
* Titulo emitido;
* antecedente reconocido;
* cumplimiento histórico;
* reconocimiento previo;
* relación funcional válida;
* u otro hecho interno admitido.

La existencia interna de un hecho no deberá implicar automáticamente que resulte aplicable al nuevo requisito.

---

### 6.12. Evidencia externa

Evidencia externa representa información o soporte procedente de fuera del Sistema.

Podrá consistir en:

* Documento;
* certificado;
* licencia;
* autorización;
* referencia externa;
* titulación;
* reconocimiento;
* validación externa;
* u otro elemento.

Deberán poder conservarse, cuando resulten necesarios:

* procedencia;
* identificación;
* emisor;
* Fecha;
* vigencia;
* ámbito;
* referencia;
* y demás datos necesarios para interpretar su validez.

---

### 6.13. Requisito

Requisito representa la condición que debe ser acreditada.

Podrá proceder de:

* Titulo;
* Normativa;
* Prerrequisito;
* actividad;
* condición de Recurso;
* condición administrativa;
* requisito técnico;
* Configuracion cuando corresponda;
* u otra fuente válida.

`PRC-013` deberá evaluar el requisito dentro del contexto que corresponda.

No deberá redefinirlo arbitrariamente.

---

### 6.14. Reconocimiento

Reconocimiento podrá intervenir cuando una evidencia o antecedente necesite una decisión funcional que determine su utilización en un contexto distinto.

Deberá mantenerse diferenciado de:

* evidencia;
* acreditación;
* validez;
* y cumplimiento.

Un antecedente reconocido podrá posteriormente constituir evidencia para otro requisito cuando las reglas aplicables lo permitan.

`PRC-013` no deberá sustituir el proceso específico de reconocimiento cuando este sea necesario.

---

### 6.15. Participación múltiple

Una misma acreditación podrá involucrar:

* varios Documentos;
* varias evidencias;
* varias fuentes;
* distintas Personas;
* distintos momentos de comprobación;
* y un proceso asociado.

Una misma evidencia podrá utilizarse en distintas acreditaciones cuando resulte válida y aplicable para cada contexto.

No deberá presumirse que una evidencia válida una vez lo será necesariamente en todos los demás contextos.

---

### 6.16. Cambio de participantes

Los participantes relacionados con una acreditación podrán cambiar.

Podrán producirse:

* aportación de nueva evidencia;
* sustitución de Documento;
* cambio de organismo emisor;
* cambio de Persona que realiza la comprobación;
* cambio de proceso asociado;
* o modificación del contexto evaluado.

Dichos cambios no deberán reescribir automáticamente las acreditaciones históricas anteriores.

---

### 6.17. Principio de participación

La participación en `PRC-013` deberá interpretarse conforme al siguiente principio:

**cada participante conserva su naturaleza propia y desempeña únicamente la función que le corresponde dentro del contexto de acreditación.**

Por tanto:

* Persona no equivale a Usuario;
* Usuario no equivale a sujeto del requisito;
* aportante no equivale a titular;
* Documento no equivale a evidencia completa en todos los casos;
* organismo emisor no determina automáticamente validez;
* evidencia no equivale a acreditación;
* reconocimiento no equivale a cumplimiento;
* y proceso asociado no deberá quedar absorbido por `PRC-013`.

---

## 7. Información y conceptos implicados

### 7.1. Requisito

Requisito representa la condición cuyo cumplimiento debe demostrarse.

Deberá poder interpretarse dentro de un contexto funcional determinado.

Podrá depender, según corresponda, de:

* Titulo;
* Prerrequisito;
* Normativa;
* actividad;
* Recurso;
* Persona;
* Documento;
* situación académica;
* condición administrativa;
* condición técnica;
* u otro ámbito del dominio.

La definición del requisito deberá mantenerse diferenciada de la evidencia utilizada para acreditarlo.

---

### 7.2. Hecho acreditable

Además de un requisito formal, `PRC-013` podrá acreditar un hecho cuando otro proceso necesite demostrar que dicho hecho se produjo o resulta válido.

Podrá tratarse, entre otros, de:

* realización;
* superación;
* emisión;
* participación;
* habilitación;
* autorización;
* reconocimiento;
* vigencia;
* antecedente;
* u otra circunstancia.

El marco general de procesos define `PRC-013` precisamente como responsable de acreditar un requisito **o hecho** mediante evidencia.

---

### 7.3. Evidencia

Evidencia representa el elemento funcional utilizado para demostrar un requisito o hecho.

Podrá ser:

* documental;
* interna;
* externa;
* estructurada;
* derivada de un Resultado;
* derivada de un antecedente;
* derivada de un reconocimiento;
* o de cualquier otra naturaleza admitida.

La evidencia deberá permitir interpretar:

* procedencia;
* contenido relevante;
* relación con el requisito;
* Fecha;
* vigencia;
* contexto;
* y demás condiciones necesarias.

---

### 7.4. Documento

Documento representa un soporte documental que puede constituir evidencia.

Podrá conservarse mediante:

* fichero digital;
* imagen;
* copia escaneada;
* referencia física;
* referencia externa;
* identificación documental;
* u otro mecanismo admitido.

La mera existencia del Documento no deberá implicar:

* aceptación;
* aplicabilidad;
* validez;
* vigencia;
* reconocimiento;
* acreditación;
* ni satisfacción del requisito.

---

### 7.5. Evidencia documental

Evidencia documental representa la utilización funcional de un Documento para acreditar una condición.

La misma pieza documental podrá existir sin estar siendo utilizada como evidencia para un requisito concreto.

Deberán poder mantenerse diferenciados:

**Documento existente**

y

**Documento utilizado como evidencia**.

La relación con el requisito y contexto deberá permitir interpretar por qué dicho Documento resulta relevante.

---

### 7.6. Evidencia interna

Evidencia interna representa un hecho válido ya conservado dentro del Sistema.

Cuando resulte suficiente no deberá exigirse artificialmente documentación externa adicional, salvo que una regla aplicable lo exija.

La evidencia interna deberá conservar la relación con el hecho que la origina.

No deberá duplicarse innecesariamente información ya existente.

---

### 7.7. Evidencia externa

Evidencia externa representa un elemento procedente de fuera del Sistema.

Deberá poder conservarse suficiente información para interpretar:

* fuente;
* emisor;
* referencia;
* titular;
* contenido relevante;
* Fecha;
* periodo de vigencia;
* ámbito;
* y demás condiciones.

Cuando la naturaleza del requisito exija evidencia externa, la evidencia interna no deberá sustituirla artificialmente.

---

### 7.8. Procedencia

Procedencia representa el origen funcional de una evidencia.

Podrá ser:

* interna;
* externa;
* documental;
* administrativa;
* académica;
* profesional;
* técnica;
* u otra clasificación admitida.

La procedencia podrá influir en las comprobaciones necesarias.

No deberá determinar por sí sola la validez.

---

### 7.9. Aplicabilidad

Aplicabilidad representa la relación entre una evidencia y el requisito concreto que pretende acreditar.

Una evidencia será aplicable cuando corresponda al:

* requisito;
* sujeto u objeto;
* contexto;
* ámbito;
* Fecha;
* y demás condiciones necesarias.

Una evidencia válida en términos generales podrá no resultar aplicable a un contexto determinado.

---

### 7.10. Validez

Validez representa la condición por la que una evidencia puede ser aceptada funcionalmente dentro del contexto correspondiente.

La validez podrá depender de:

* integridad;
* emisor;
* autenticidad funcional;
* contenido;
* reconocimiento;
* Normativa;
* requisitos formales;
* relación con el sujeto;
* y demás condiciones.

Validez y vigencia deberán mantenerse diferenciadas.

---

### 7.11. Vigencia

Vigencia representa la validez temporal de una evidencia o acreditación.

Cuando la validez esté limitada en el tiempo deberá comprobarse respecto de la Fecha funcional exigible.

Podrán existir:

* Fecha de inicio de vigencia;
* Fecha de finalización;
* Fecha de emisión;
* Fecha de renovación;
* Fecha de caducidad;
* u otros hechos temporales.

La existencia histórica de una evidencia no deberá implicar que continúe vigente.

---

### 7.12. Suficiencia

Suficiencia representa la capacidad de la evidencia disponible para justificar completamente el requisito evaluado.

Una evidencia podrá ser:

* válida;
* aplicable;
* vigente;

y aun así resultar insuficiente por sí sola.

Podrá requerirse:

* evidencia complementaria;
* varias evidencias;
* una comprobación adicional;
* reconocimiento;
* validación externa;
* u otra condición.

---

### 7.13. Acreditación

Acreditación representa la conclusión funcional mediante la que una evidencia válida, aplicable y suficiente justifica el requisito dentro del contexto evaluado.

La acreditación deberá poder relacionar:

* requisito;
* evidencia;
* sujeto u objeto;
* contexto;
* Fecha;
* vigencia;
* Normativa;
* Resultado;
* y demás elementos necesarios.

Acreditación no deberá confundirse con Documento.

---

### 7.14. Cumplimiento de requisito

Cumplimiento representa la conclusión de que una condición se encuentra satisfecha dentro del contexto correspondiente.

La acreditación podrá constituir la base para considerar dicho cumplimiento.

Sin embargo, el proceso asociado podrá necesitar combinar varias acreditaciones o condiciones antes de adoptar su decisión final.

Por tanto:

**acreditación de una condición**

no equivale necesariamente a

**cumplimiento completo del proceso asociado**.

---

### 7.15. Resultado de acreditación

El Resultado de acreditación deberá permitir representar, según corresponda:

* acreditado;
* no acreditado;
* pendiente;
* evidencia insuficiente;
* evidencia no válida;
* evidencia no aplicable;
* evidencia no vigente;
* imposibilidad de determinar;
* u otra situación funcional admitida.

No deberá confundirse con Estado técnico.

---

### 7.16. Fecha

`Fecha` deberá utilizarse para representar los hechos temporales funcionales relacionados con la acreditación.

Podrán existir, entre otros:

* Fecha de emisión;
* Fecha de inicio de vigencia;
* Fecha de caducidad;
* Fecha de aportación;
* Fecha de comprobación;
* Fecha de acreditación;
* Fecha de renovación;
* Fecha de rechazo;
* u otros hechos.

Cada Fecha deberá conservar su significado mediante `Tipo`.

Las marcas temporales técnicas no deberán sustituir Fechas funcionales.

---

### 7.17. Tipo

`Tipo` podrá utilizarse para clasificar conceptos extensibles relacionados con `PRC-013`.

Podrá intervenir en:

* Tipo de Documento;
* Tipo de evidencia;
* Tipo de Fecha;
* motivo;
* Resultado cuando corresponda;
* procedencia;
* clasificación de acreditación;
* u otros elementos extensibles.

La utilización de `Tipo` deberá respetar su carácter central y jerárquico dentro del dominio.

---

### 7.18. Normativa

Normativa podrá determinar:

* requisito;
* evidencia exigible;
* condiciones de validez;
* vigencia;
* ámbito;
* organismo competente;
* excepciones;
* y demás condiciones.

La Normativa aplicable deberá determinarse respecto del contexto funcional y temporal correspondiente.

Los cambios posteriores no deberán reinterpretar automáticamente acreditaciones históricas.

---

### 7.19. Ámbito

Cuando la validez dependa del contexto deberá poder considerarse el ámbito correspondiente.

Podrá ser:

* territorial;
* administrativo;
* material;
* funcional;
* académico;
* técnico;
* organizativo;
* u otro.

La validez en un ámbito no deberá extenderse automáticamente a otro.

---

### 7.20. Organismo competente

Cuando la evidencia dependa de emisión, reconocimiento o validación por una autoridad determinada deberá poder identificarse el organismo competente.

La competencia del organismo podrá formar parte de la comprobación de validez.

No deberá presumirse que cualquier emisor resulta válido para cualquier evidencia.

---

### 7.21. Reconocimiento

Reconocimiento representa una decisión funcional mediante la que un hecho o antecedente puede ser aceptado para producir efectos en otro contexto.

Podrá convertirse posteriormente en evidencia.

Deberán mantenerse diferenciados:

* antecedente;
* evidencia;
* reconocimiento;
* acreditación;
* y cumplimiento.

---

### 7.22. Antecedente

Antecedente representa un hecho previo que puede resultar relevante para acreditar un requisito posterior.

Podrá ser:

* académico;
* profesional;
* administrativo;
* técnico;
* u otro.

Un antecedente no deberá considerarse automáticamente aplicable.

Cuando sea necesario deberá existir reconocimiento o comprobación adicional.

---

### 7.23. Evidencia utilizada históricamente

Cuando una evidencia haya sido utilizada para justificar un cumplimiento deberá poder conservarse dicha relación.

La sustitución posterior no deberá impedir conocer:

* qué evidencia se utilizó;
* para qué requisito;
* en qué Fecha;
* dentro de qué contexto;
* y qué Resultado produjo.

Esta necesidad se encuentra expresamente establecida en `RF-DOC-006` y `RN-DOC-008`.

---

### 7.24. Evidencia actual

Evidencia actual representa aquella que se encuentra disponible o vigente en el momento presente.

No deberá confundirse con la evidencia utilizada históricamente.

Una evidencia actual podrá:

* sustituir otra anterior;
* ampliar vigencia;
* corregir información;
* o servir para nuevas acreditaciones.

No deberá reescribir automáticamente decisiones anteriores.

---

### 7.25. Evidencia sustituida

Una evidencia sustituida podrá conservar relevancia histórica.

La sustitución podrá deberse a:

* renovación;
* corrección;
* actualización;
* nueva emisión;
* cambio de Documento;
* cambio normativo;
* o cualquier otra causa.

La evidencia sustituida no deberá eliminarse conceptualmente cuando sea necesaria para interpretar un cumplimiento anterior.

---

### 7.26. Evidencia compuesta

Cuando un requisito necesite varias evidencias deberá poder representarse el conjunto utilizado.

Cada evidencia deberá conservar su identidad.

La acreditación deberá permitir interpretar la función conjunta de las distintas evidencias.

La pluralidad de evidencias no deberá obligar a fusionarlas artificialmente en un único Documento.

---

### 7.27. Configuracion

Configuracion podrá influir en aspectos operativos o clasificatorios relacionados con la acreditación cuando corresponda.

Sin embargo, no deberá utilizarse para sustituir:

* Normativa;
* definición de requisito;
* evidencia;
* ni Resultado.

Cuando valores de Configuracion hayan influido en una acreditación y resulten históricamente relevantes deberá conservarse contexto suficiente para interpretar qué valores resultaban aplicables.

---

### 7.28. Estado

Estado podrá utilizarse cuando resulte necesario representar la situación operativa de una acreditación o evidencia.

Podrá expresar, por ejemplo:

* pendiente;
* en revisión;
* válida;
* rechazada;
* caducada;
* sustituida;
* u otras situaciones.

Estado no deberá sustituir:

* Resultado;
* Fecha;
* vigencia;
* validez;
* ni histórico.

---

### 7.29. Auditoria

`Auditoria` podrá registrar actuaciones realizadas sobre evidencia y acreditaciones.

Podrá conservar:

* creación;
* modificación;
* validación;
* rechazo;
* sustitución;
* u otras operaciones.

Sin embargo:

**Auditoria no sustituye el histórico funcional.**

La acreditación deberá poder interpretarse mediante los conceptos propios del dominio.

---

### 7.30. Principio conceptual

Los conceptos implicados en `PRC-013` deberán interpretarse conforme al siguiente principio:

**la acreditación constituye una relación funcional entre un requisito y una o varias evidencias válidas, aplicables y suficientes dentro de un contexto determinado, conservando tanto el significado actual como el histórico cuando resulte necesario.**

Por tanto:

* requisito no equivale a Documento;
* Documento no equivale a evidencia válida;
* evidencia no equivale a acreditación;
* validez no equivale a vigencia;
* vigencia no equivale a suficiencia;
* reconocimiento no equivale a acreditación;
* antecedente no equivale automáticamente a cumplimiento;
* evidencia actual no sustituye automáticamente evidencia histórica;
* Estado no equivale a Resultado;
* y `Auditoria` no sustituye la trazabilidad funcional.

---

## 8. Actividades principales

### 8.1. Identificar el requisito o hecho que necesita acreditación

Deberá identificarse con precisión qué requisito o hecho necesita ser acreditado.

La identificación deberá permitir determinar, cuando corresponda:

* qué condición debe satisfacerse;
* quién o qué debe satisfacerla;
* en qué contexto resulta exigible;
* qué proceso necesita la acreditación;
* qué Fecha resulta relevante;
* y qué reglas determinan su cumplimiento.

`PRC-013` no deberá acreditar una condición genérica sin contexto suficiente para interpretar qué debe demostrarse.

---

### 8.2. Identificar el proceso asociado

Deberá determinarse qué proceso necesita utilizar la acreditación.

Podrá tratarse, entre otros, de procesos relativos a:

* incorporación;
* reconocimiento de antecedentes;
* situación académica;
* Examen;
* asignación de recursos;
* Desplazamiento;
* emisión;
* cierre;
* u otra operación funcional.

El proceso asociado deberá conservar la responsabilidad sobre la consecuencia funcional que derive de la acreditación.

`PRC-013` deberá limitarse a determinar y conservar el resultado de la acreditación.

---

### 8.3. Determinar el sujeto u objeto del requisito

Deberá identificarse sobre quién o qué recae el requisito.

Podrá corresponder a:

* Persona;
* Alumno;
* Instructor;
* Personal;
* Buque;
* Vehiculo;
* Remolque;
* Recurso;
* Acta;
* `AlumnoActa`;
* antecedente;
* actividad;
* Documento;
* u otro concepto del dominio.

La evidencia deberá corresponder al sujeto u objeto correcto.

No deberá utilizarse una evidencia válida perteneciente a otro contexto sin comprobar previamente su aplicabilidad.

---

### 8.4. Determinar si el requisito necesita acreditación formal

Deberá determinarse si para considerar satisfecha la condición resulta necesaria evidencia formal.

Podrán existir requisitos cuya comprobación pueda realizarse mediante:

* hechos internos;
* información estructurada ya validada;
* Resultado;
* relaciones del dominio;
* o cualquier otro mecanismo admitido.

Cuando las reglas aplicables exijan evidencia formal, la información meramente declarada no deberá considerarse suficiente.

El sistema deberá permitir determinar la evidencia válida necesaria cuando la acreditación resulte exigible.

---

### 8.5. Determinar las evidencias admisibles

Deberá determinarse qué evidencias pueden utilizarse para acreditar el requisito.

Podrán admitirse, según corresponda:

* Documento;
* evidencia interna;
* evidencia externa;
* reconocimiento;
* antecedente válido;
* Resultado;
* certificación;
* habilitación;
* autorización;
* inspección;
* referencia válida;
* u otro mecanismo admitido.

La lista de evidencias admisibles deberá depender de las reglas aplicables al requisito y no de una preferencia técnica arbitraria.

---

### 8.6. Buscar evidencia interna existente

Antes de exigir nueva documentación deberá comprobarse si Sistema ya conserva un hecho válido que pueda utilizarse como evidencia.

Podrá buscarse, según corresponda:

* Resultado;
* Practica realizada;
* Titulo emitido;
* reconocimiento anterior;
* antecedente;
* acreditación previa;
* relación funcional;
* cumplimiento histórico;
* u otro hecho válido.

Cuando un hecho válido ya se encuentre registrado dentro del Sistema no deberá exigirse artificialmente un Documento externo para acreditar nuevamente el mismo hecho, salvo que una regla aplicable lo exija expresamente.

---

### 8.7. Determinar si se necesita evidencia externa

Cuando no exista evidencia interna suficiente o las reglas exijan expresamente evidencia externa deberá determinarse qué debe aportarse.

Podrá ser necesario:

* Documento;
* certificado;
* titulación;
* licencia;
* autorización;
* reconocimiento externo;
* informe;
* validación de organismo competente;
* u otro elemento.

Cuando el antecedente proceda de fuera del Sistema deberá poder requerirse la evidencia externa exigible.

---

### 8.8. Solicitar o incorporar la evidencia

Cuando la evidencia necesaria no se encuentre disponible deberá poder solicitarse o incorporarse.

Podrá aportarse mediante:

* fichero digital;
* copia escaneada;
* imagen;
* referencia;
* dato estructurado;
* identificación de Documento físico;
* referencia externa;
* o cualquier otro mecanismo admitido.

La incorporación técnica de la evidencia no deberá interpretarse todavía como acreditación.

---

### 8.9. Identificar la procedencia

Deberá determinarse la procedencia de la evidencia cuando resulte funcionalmente relevante.

Podrá corresponder a:

* Sistema;
* Persona;
* Empresa;
* Centro;
* organismo público;
* administración;
* entidad formativa;
* organismo certificador;
* sistema externo;
* u otra fuente.

La procedencia deberá permitir interpretar el contexto de validación.

No deberá determinar automáticamente la validez.

---

### 8.10. Identificar el Documento cuando corresponda

Cuando la evidencia se materialice mediante Documento deberá poder identificarse suficientemente dicho Documento.

Podrá resultar necesario conservar:

* Tipo;
* titular;
* emisor;
* número o referencia;
* Fecha de emisión;
* periodo de vigencia;
* organismo competente;
* relación con el requisito;
* y demás información necesaria.

La identificación documental sin contexto podrá resultar insuficiente para interpretar su finalidad.

---

### 8.11. Relacionar la evidencia con el requisito

Toda evidencia utilizada deberá poder relacionarse con el requisito que pretende acreditar.

La relación deberá permitir interpretar:

* qué se pretende demostrar;
* quién o qué debe cumplirlo;
* en qué contexto;
* y para qué proceso.

Una misma evidencia podrá relacionarse con varios requisitos únicamente cuando resulte aplicable a cada uno de ellos.

---

### 8.12. Comprobar correspondencia con el sujeto u objeto

Deberá comprobarse que la evidencia corresponde realmente al sujeto u objeto del requisito.

Podrán resultar necesarias comprobaciones sobre:

* identidad;
* titularidad;
* matrícula;
* referencia;
* Recurso;
* Buque;
* Vehiculo;
* Remolque;
* Alumno;
* Instructor;
* u otro elemento.

Una evidencia válida perteneciente a otra Persona o elemento no deberá utilizarse para acreditar el requisito evaluado.

---

### 8.13. Determinar la Normativa aplicable

Cuando la validez o exigencia de la evidencia dependa de Normativa deberá determinarse la disposición aplicable.

La comprobación podrá considerar:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* Fecha relevante;
* y demás condiciones.

No deberá utilizarse automáticamente la Normativa actualmente vigente para reinterpretar una acreditación histórica correspondiente a otro momento.

---

### 8.14. Determinar la Fecha funcional relevante

Deberá determinarse en qué momento necesita estar satisfecho el requisito.

La Fecha funcional podrá corresponder, según el contexto, a:

* incorporación;
* inicio de actividad;
* asignación;
* Desplazamiento;
* Examen;
* cierre;
* emisión;
* realización;
* o cualquier otro momento relevante.

La Fecha de consulta no deberá utilizarse automáticamente como Fecha funcional exigible.

---

### 8.15. Comprobar la validez de la evidencia

Deberá comprobarse si la evidencia satisface las condiciones necesarias para poder ser utilizada.

La comprobación podrá considerar:

* emisor;
* integridad;
* reconocimiento;
* autenticidad funcional;
* contenido;
* correspondencia;
* ámbito;
* Normativa;
* requisitos formales;
* y demás condiciones aplicables.

La existencia de un Documento no deberá implicar automáticamente cumplimiento. Esta separación está definida expresamente en el marco de `PRC-013`.

---

### 8.16. Comprobar la vigencia

Cuando la evidencia o acreditación esté limitada temporalmente deberá comprobarse su vigencia respecto de la Fecha funcional exigible.

Deberán considerarse, cuando corresponda:

* inicio de vigencia;
* finalización;
* caducidad;
* renovación;
* suspensión;
* y demás hechos temporales.

La regla general del dominio establece que cuando la validez de un Documento o acreditación esté limitada temporalmente debe comprobarse su vigencia en el momento exigible.

---

### 8.17. Determinar el ámbito de validez

Cuando la evidencia solo resulte válida dentro de determinados ámbitos deberá comprobarse que el contexto evaluado se encuentra incluido.

Podrán considerarse ámbitos:

* territoriales;
* administrativos;
* académicos;
* profesionales;
* técnicos;
* organizativos;
* funcionales;
* u otros.

La validez en un ámbito no deberá extenderse automáticamente a otro.

---

### 8.18. Comprobar el organismo competente

Cuando la evidencia deba proceder de un organismo competente deberá comprobarse que el emisor o validador corresponde al requerido.

La competencia podrá depender de:

* Tipo de Documento;
* ámbito;
* actividad;
* Normativa;
* territorio;
* o naturaleza del requisito.

Cuando un proceso dependa de un Documento emitido, reconocido o validado por un organismo competente deberá conservarse información suficiente para identificarlo y relacionarlo con el proceso correspondiente.

---

### 8.19. Determinar si se requiere reconocimiento

Cuando una evidencia o antecedente no pueda utilizarse directamente deberá determinarse si requiere reconocimiento previo.

Podrá resultar necesario cuando:

* proceda de otro contexto;
* proceda de fuera del Sistema;
* corresponda a otra titulación;
* represente un antecedente académico;
* o exista una regla específica de reconocimiento.

`PRC-013` deberá utilizar el reconocimiento cuando ya exista o identificar su necesidad.

No deberá sustituir el proceso especializado de reconocimiento.

---

### 8.20. Comprobar la aplicabilidad

Una vez validada la evidencia deberá determinarse si resulta aplicable al requisito concreto.

La aplicabilidad deberá considerar:

* sujeto u objeto;
* requisito;
* contexto;
* Fecha;
* ámbito;
* Normativa;
* reconocimiento;
* y demás condiciones necesarias.

Una evidencia podrá ser válida pero no resultar aplicable.

---

### 8.21. Determinar la suficiencia

Deberá determinarse si la evidencia disponible resulta suficiente para justificar el requisito.

La suficiencia podrá depender de:

* una única evidencia;
* varias evidencias conjuntamente;
* evidencia complementaria;
* reconocimiento adicional;
* validación externa;
* o cualquier otra condición.

No deberá considerarse acreditado un requisito únicamente porque exista alguna evidencia relacionada.

---

### 8.22. Identificar evidencia complementaria necesaria

Cuando la evidencia disponible no resulte suficiente deberá determinarse qué elemento adicional se necesita.

Podrá requerirse:

* otro Documento;
* otra certificación;
* evidencia interna adicional;
* evidencia externa;
* reconocimiento;
* confirmación;
* subsanación;
* o nueva comprobación.

La acreditación deberá permanecer pendiente mientras falten condiciones necesarias.

---

### 8.23. Gestionar discrepancias entre evidencias

Cuando existan varias evidencias y presenten información contradictoria deberá evitarse una acreditación automática.

Deberá determinarse:

* qué evidencia resulta aplicable;
* cuál tiene prioridad conforme a las reglas;
* si alguna se encuentra sustituida;
* si alguna ha perdido vigencia;
* si existe error;
* si debe solicitarse subsanación;
* o si resulta imposible adoptar una conclusión.

No deberá elegirse arbitrariamente la evidencia más reciente sin considerar su significado funcional.

---

### 8.24. Determinar el Resultado de acreditación

Una vez realizadas las comprobaciones deberá determinarse el Resultado.

Podrá ser:

* acreditado;
* no acreditado;
* pendiente;
* evidencia insuficiente;
* evidencia no válida;
* evidencia no aplicable;
* evidencia no vigente;
* imposibilidad de determinar;
* u otro Resultado admitido.

El Resultado deberá corresponder al contexto evaluado.

---

### 8.25. Registrar la acreditación positiva

Cuando el requisito resulte acreditado deberá poder conservarse:

* requisito;
* sujeto u objeto;
* contexto;
* evidencia utilizada;
* Fecha relevante;
* vigencia;
* Normativa cuando corresponda;
* Resultado;
* y demás información necesaria.

La acreditación positiva deberá quedar disponible para el proceso asociado.

---

### 8.26. Registrar la no acreditación

Cuando se determine que el requisito no se encuentra acreditado deberá poder conservarse el motivo cuando resulte funcionalmente necesario.

Podrá deberse a:

* ausencia de evidencia;
* invalidez;
* falta de vigencia;
* no aplicabilidad;
* insuficiencia;
* incumplimiento;
* o cualquier otra causa.

La no acreditación deberá mantenerse diferenciada de una evaluación todavía pendiente.

---

### 8.27. Mantener una acreditación pendiente

Cuando no exista información suficiente deberá conservarse la situación pendiente sin forzar una conclusión.

Podrán quedar pendientes:

* Documento;
* validación;
* reconocimiento;
* respuesta externa;
* Fecha;
* Normativa;
* evidencia complementaria;
* o cualquier otra condición.

Pendiente no deberá interpretarse como acreditación negativa.

---

### 8.28. Conservar las Fechas funcionales

Los hechos temporales relevantes del proceso deberán representarse mediante `Fecha`.

Podrán incluir:

* aportación;
* emisión;
* comprobación;
* inicio de vigencia;
* caducidad;
* acreditación;
* rechazo;
* renovación;
* sustitución;
* u otros hechos.

Cada Fecha deberá mantener su significado mediante `Tipo`.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

---

### 8.29. Conservar la evidencia utilizada

Cuando una evidencia haya sido utilizada para justificar el cumplimiento deberá poder determinarse posteriormente cuál fue.

El sistema debe permitir conocer qué Documento, antecedente u otra evidencia justificó originalmente el cumplimiento cuando dicha información resulte relevante para interpretar decisiones posteriores.

Esta relación deberá conservarse aunque posteriormente la evidencia sea:

* sustituida;
* renovada;
* actualizada;
* anulada;
* o pierda vigencia.

---

### 8.30. Diferenciar evidencia actual e histórica

Deberá mantenerse diferenciada:

**evidencia actualmente aplicable**

de

**evidencia históricamente utilizada**.

La actualización de una evidencia no deberá reescribir automáticamente la acreditación anterior.

La regla de negocio correspondiente exige que la sustitución de un Documento o antecedente no impida determinar qué evidencia justificó el cumplimiento histórico.

---

### 8.31. Gestionar una renovación

Cuando una evidencia sea renovada deberá determinarse:

* qué nueva evidencia la sustituye;
* desde qué Fecha;
* para qué contextos;
* qué nueva vigencia posee;
* y qué acreditaciones futuras pueden utilizarla.

La renovación no deberá convertir retrospectivamente la evidencia nueva en soporte de una acreditación anterior.

---

### 8.32. Gestionar una sustitución

Cuando una evidencia sea sustituida deberá conservarse, cuando resulte relevante:

* evidencia anterior;
* evidencia nueva;
* Fecha de sustitución;
* causa;
* y contexto.

La sustitución podrá afectar a decisiones futuras o pendientes.

No deberá modificar automáticamente las ya consolidadas.

---

### 8.33. Gestionar la pérdida de vigencia

Cuando una evidencia pierda vigencia deberá determinarse qué acreditaciones siguen siendo interpretables históricamente y qué nuevas decisiones ya no pueden basarse en ella.

La pérdida de vigencia deberá afectar al contexto temporal correspondiente.

No deberá invalidar automáticamente una decisión histórica que fue adoptada cuando la evidencia era válida.

---

### 8.34. Gestionar una invalidación posterior

Cuando una evidencia sea posteriormente declarada inválida deberá determinarse el alcance funcional de dicha invalidación.

No deberá presumirse automáticamente que todas las decisiones históricas deban modificarse.

Deberán considerarse:

* causa;
* Fecha de efecto;
* Normativa;
* ámbito;
* decisiones afectadas;
* y reglas aplicables.

Cuando el efecto sobre decisiones históricas no esté definido por la documentación o Normativa aplicable, `PRC-013` no deberá inventarlo.

---

### 8.35. Comunicar el Resultado al proceso asociado

Una vez determinada la acreditación deberá proporcionarse al proceso asociado información suficiente para continuar su recorrido.

Podrá incluir:

* Resultado;
* requisito;
* evidencia utilizada;
* vigencia;
* Fecha;
* causa de no acreditación;
* evidencia pendiente;
* o necesidad de actuación adicional.

`PRC-013` no deberá ejecutar la decisión propia del proceso asociado.

---

### 8.36. Identificar necesidades de comunicación

Cuando sea necesario comunicar:

* solicitud de evidencia;
* subsanación;
* rechazo;
* Resultado;
* renovación;
* caducidad;
* o cualquier otra circunstancia,

`PRC-013` deberá identificar la necesidad correspondiente.

La comunicación completa deberá gestionarse mediante `PRC-014`.

---

### 8.37. Revisar acreditaciones pendientes

Cuando cambien las condiciones de una acreditación todavía no consolidada deberá poder revisarse.

Podrán cambiar:

* evidencia;
* Normativa;
* Fecha;
* reconocimiento;
* vigencia;
* requisito;
* sujeto;
* o contexto.

La revisión deberá determinar si:

* puede acreditarse;
* continúa pendiente;
* deja de ser aplicable;
* necesita nueva evidencia;
* o produce otro Resultado.

---

### 8.38. Reutilizar una evidencia existente

Una evidencia ya conservada podrá utilizarse para otra acreditación cuando resulte válida para el nuevo contexto.

Antes de reutilizarla deberá comprobarse nuevamente:

* aplicabilidad;
* vigencia;
* ámbito;
* requisito;
* sujeto u objeto;
* y demás condiciones.

La utilización anterior no deberá implicar validez automática para el nuevo caso.

---

### 8.39. Reutilizar una acreditación previa cuando proceda

Cuando el dominio permita utilizar una acreditación previa sin repetir íntegramente la comprobación deberá poder mantenerse la referencia necesaria.

Sin embargo, deberá determinarse que:

* sigue siendo aplicable;
* mantiene vigencia cuando corresponda;
* el contexto es compatible;
* y las reglas permiten dicha reutilización.

No deberá convertirse toda acreditación histórica en una acreditación universal permanente.

---

### 8.40. Conservar el contexto normativo histórico

Cuando la Normativa haya determinado la evidencia exigible o su validez deberá conservarse información suficiente para interpretar qué disposición resultaba aplicable cuando se realizó la acreditación, cuando dicha trazabilidad resulte necesaria.

Los cambios normativos posteriores no deberán reescribir automáticamente el contexto histórico.

---

### 8.41. Conservar el contexto de Configuracion cuando resulte necesario

Cuando valores de Configuracion hayan influido materialmente en una acreditación deberá conservarse contexto suficiente para reconstruir qué valores resultaban aplicables.

No deberá ser necesario duplicar íntegramente toda la Configuracion cuando una referencia o materialización selectiva resulte suficiente.

---

### 8.42. Conservar el histórico funcional

El histórico deberá permitir determinar posteriormente:

* qué requisito se evaluó;
* quién o qué debía satisfacerlo;
* qué evidencia existía;
* qué evidencia se utilizó;
* qué evidencias fueron descartadas cuando ello resulte relevante;
* qué Fecha se consideró;
* qué vigencia resultaba aplicable;
* qué Normativa se utilizó cuando corresponda;
* qué Resultado se obtuvo;
* y qué proceso consumió la acreditación.

El histórico funcional no deberá depender exclusivamente de `Auditoria`.

---

### 8.43. Registrar Auditoria cuando corresponda

Las operaciones relevantes podrán estar sujetas a `Auditoria`.

Podrán resultar auditables:

* incorporación de evidencia;
* modificación;
* validación;
* rechazo;
* sustitución;
* Resultado;
* y otras actuaciones.

`Auditoria` deberá complementar la trazabilidad funcional.

No deberá sustituir la conservación de los hechos propios de la acreditación.

---

### 8.44. Principio de ejecución

Las actividades de `PRC-013` deberán interpretarse conforme al siguiente principio:

**acreditar un requisito implica identificar qué debe demostrarse, determinar qué evidencia resulta admisible, comprobar su aplicabilidad, validez, vigencia y suficiencia, conservar el resultado y mantener qué evidencia justificó históricamente la decisión.**

Por tanto:

* identificar un requisito no equivale a acreditarlo;
* aportar evidencia no equivale a validarla;
* validar evidencia no equivale necesariamente a considerarla aplicable;
* aplicabilidad no equivale a suficiencia;
* Documento no equivale automáticamente a cumplimiento;
* información declarada no equivale a evidencia formal cuando esta resulte exigible;
* evidencia interna válida podrá evitar documentación externa innecesaria;
* evidencia externa deberá validarse conforme al contexto;
* evidencia actual no deberá sustituir automáticamente evidencia histórica;
* y `Auditoria` no deberá sustituir la trazabilidad funcional de la acreditación.

---

## 9. Decisiones y condiciones

### 9.1. Determinar si existe un requisito o hecho acreditable

Antes de iniciar la acreditación deberá determinarse si existe realmente:

* un requisito;
* una condición;
* o un hecho

cuyo cumplimiento o existencia necesite ser demostrado mediante evidencia.

No deberá iniciarse una acreditación sin un objeto funcional identificable.

La mera existencia de un Documento o de información declarada no deberá crear artificialmente un requisito que no exista en el contexto funcional correspondiente.

---

### 9.2. Determinar si la acreditación resulta necesaria

Deberá decidirse si el requisito puede considerarse satisfecho mediante información ya válida dentro del dominio o si requiere una acreditación formal específica.

Cuando las reglas aplicables permitan utilizar un hecho interno ya conservado como evidencia suficiente no deberá exigirse artificialmente documentación externa adicional. `RF-DOC-003` establece expresamente esta posibilidad.

Cuando una regla exija evidencia formal, la información meramente declarada no deberá considerarse suficiente.

---

### 9.3. Determinar la naturaleza de la evidencia exigible

Deberá determinarse qué clase de evidencia resulta admisible para el requisito.

Podrá requerirse:

* Documento;
* evidencia interna;
* evidencia externa;
* reconocimiento;
* antecedente válido;
* Resultado;
* certificación;
* autorización;
* habilitación;
* inspección;
* o cualquier otro mecanismo admitido.

La selección deberá derivarse de las reglas aplicables.

No deberá imponerse un único formato de evidencia cuando el dominio permita varias alternativas.

---

### 9.4. Determinar si la evidencia disponible corresponde al requisito

Toda evidencia deberá evaluarse respecto del requisito concreto.

Deberá comprobarse que:

* pretende demostrar el hecho correcto;
* corresponde al sujeto u objeto correcto;
* pertenece al contexto adecuado;
* y resulta relevante para la condición evaluada.

Una evidencia válida para otro requisito no deberá utilizarse automáticamente.

---

### 9.5. Determinar si la evidencia corresponde al sujeto u objeto correcto

Deberá comprobarse la relación entre la evidencia y:

* Persona;
* Alumno;
* Instructor;
* Recurso;
* Buque;
* Vehiculo;
* Remolque;
* Acta;
* `AlumnoActa`;
* antecedente;
* u otro concepto correspondiente.

No deberá utilizarse evidencia perteneciente a otro sujeto u objeto únicamente porque sea formalmente válida.

---

### 9.6. Determinar la procedencia

Cuando la procedencia tenga relevancia deberá identificarse si la evidencia es:

* interna;
* externa;
* emitida por organismo competente;
* aportada por Persona;
* derivada de otro proceso;
* o procedente de cualquier otra fuente válida.

La procedencia deberá permitir seleccionar las comprobaciones necesarias.

No deberá determinar automáticamente la aceptación o rechazo.

---

### 9.7. Determinar si la fuente o emisor resulta competente

Cuando una evidencia deba proceder de un organismo o entidad competente deberá comprobarse dicha condición.

Podrán resultar relevantes:

* naturaleza del Documento;
* ámbito;
* Normativa;
* territorio;
* actividad;
* titulación;
* autorización;
* o tipo de requisito.

Cuando un proceso dependa de un Documento emitido, reconocido o validado por un organismo competente deberá conservarse información suficiente para identificarlo.

---

### 9.8. Determinar la Normativa aplicable

Cuando la acreditación dependa de Normativa deberá determinarse qué disposición resulta aplicable.

Deberán considerarse, cuando correspondan:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* Fecha relevante;
* y demás condiciones.

No deberá utilizarse automáticamente la Normativa vigente en el momento actual para interpretar una acreditación histórica.

---

### 9.9. Determinar la Fecha funcional relevante

Deberá decidirse en qué momento debe encontrarse satisfecho el requisito.

La Fecha relevante podrá corresponder a:

* incorporación;
* asignación;
* inicio de actividad;
* Examen;
* Desplazamiento;
* emisión;
* cierre;
* o cualquier otro momento.

La Fecha de consulta no deberá utilizarse como sustituto automático.

---

### 9.10. Determinar la validez

Deberá comprobarse si la evidencia puede considerarse funcionalmente válida.

La validez podrá depender de:

* integridad;
* autenticidad funcional;
* emisor;
* reconocimiento;
* contenido;
* relación con el sujeto;
* Normativa;
* requisitos formales;
* y demás condiciones.

La existencia material de la evidencia no deberá implicar validez.

---

### 9.11. Determinar la vigencia

Cuando la evidencia esté sometida a límites temporales deberá comprobarse si se encuentra vigente en la Fecha funcional exigible.

La regla general establece que un Documento o acreditación limitado temporalmente deberá encontrarse vigente en el momento exigible.

Deberán mantenerse diferenciadas:

**validez**

y

**vigencia**.

Una evidencia podrá ser válida en cuanto a su naturaleza y encontrarse caducada.

---

### 9.12. Determinar el ámbito de validez

Cuando una evidencia sea válida únicamente dentro de un ámbito concreto deberá comprobarse que dicho ámbito coincide con el contexto del requisito.

Podrán existir ámbitos:

* territoriales;
* administrativos;
* académicos;
* profesionales;
* técnicos;
* funcionales;
* u otros.

La validez en un ámbito no deberá extenderse automáticamente a otro.

---

### 9.13. Determinar si se requiere reconocimiento

Cuando un antecedente o evidencia no sea directamente utilizable deberá decidirse si requiere reconocimiento.

Podrá ser necesario cuando:

* proceda de otro sistema;
* proceda de otra titulación;
* proceda del exterior del Sistema;
* corresponda a otro contexto;
* o una regla lo exija.

`PRC-013` deberá utilizar el reconocimiento correspondiente cuando exista.

No deberá sustituir el proceso funcional especializado que produzca dicho reconocimiento.

---

### 9.14. Determinar la aplicabilidad

Deberá decidirse si la evidencia, aunque sea válida, resulta aplicable al caso concreto.

La decisión deberá considerar:

* requisito;
* sujeto u objeto;
* Fecha;
* ámbito;
* Normativa;
* contexto;
* reconocimiento;
* y demás condiciones.

Una evidencia válida podrá no resultar aplicable.

---

### 9.15. Determinar la suficiencia

Deberá determinarse si la evidencia disponible permite justificar por completo el requisito.

Podrán existir situaciones en las que:

* una evidencia sea suficiente;
* varias evidencias deban utilizarse conjuntamente;
* se necesite evidencia complementaria;
* o no exista todavía información suficiente.

La mera cantidad de evidencias no deberá implicar suficiencia.

---

### 9.16. Determinar si varias evidencias deben evaluarse conjuntamente

Cuando un requisito dependa de varias evidencias deberá decidirse si deben interpretarse como un conjunto.

Deberá conservarse:

* identidad de cada evidencia;
* función de cada una;
* relación con el requisito;
* y resultado conjunto.

No deberán fusionarse artificialmente en un único Documento o hecho.

---

### 9.17. Determinar la prioridad entre evidencias contradictorias

Cuando existan evidencias contradictorias deberá decidirse qué tratamiento corresponde.

Podrán considerarse:

* Fecha;
* vigencia;
* emisor;
* autoridad;
* reconocimiento;
* Normativa;
* sustitución;
* integridad;
* y contexto.

No deberá elegirse automáticamente:

* la evidencia más reciente;
* la más antigua;
* la emitida externamente;
* ni la almacenada internamente

sin aplicar las reglas correspondientes.

---

### 9.18. Determinar si una evidencia sustituye a otra

Cuando exista una evidencia nueva deberá decidirse si:

* complementa la anterior;
* la sustituye;
* la corrige;
* la renueva;
* o constituye una evidencia independiente.

La sustitución deberá mantener la trazabilidad histórica cuando la evidencia anterior hubiera sido utilizada.

---

### 9.19. Determinar el efecto de una renovación

Cuando una evidencia sea renovada deberá determinarse:

* desde qué Fecha produce efectos;
* cuál es su nuevo periodo de vigencia;
* si sustituye a la anterior;
* y qué acreditaciones futuras pueden utilizarla.

La renovación no deberá modificar automáticamente las acreditaciones históricas.

---

### 9.20. Determinar el efecto de una pérdida de vigencia

Cuando una evidencia deje de estar vigente deberá decidirse qué consecuencias produce.

Podrá afectar a:

* acreditaciones futuras;
* decisiones pendientes;
* renovaciones;
* nuevas solicitudes;
* u otros contextos.

No deberá invalidar automáticamente un cumplimiento histórico justificado cuando la evidencia era válida.

---

### 9.21. Determinar el efecto de una invalidación posterior

Cuando una evidencia sea posteriormente declarada inválida deberá determinarse el alcance de dicha decisión.

La documentación actual permite conservar la evidencia histórica utilizada, pero no establece una regla universal que obligue a revocar automáticamente todas las decisiones anteriores.

Por tanto, el efecto deberá depender de:

* Normativa;
* Fecha de efecto;
* ámbito;
* causa;
* y reglas específicas del proceso asociado.

`PRC-013` no deberá inventar consecuencias retroactivas no documentadas.

---

### 9.22. Determinar si el resultado es positivo

El requisito podrá considerarse acreditado cuando:

* exista evidencia admisible;
* corresponda al sujeto u objeto;
* resulte aplicable;
* sea válida;
* esté vigente cuando corresponda;
* y resulte suficiente.

La acreditación positiva deberá limitarse al requisito y contexto evaluados.

---

### 9.23. Determinar si el resultado es negativo

Podrá determinarse que el requisito no se encuentra acreditado cuando exista información suficiente para concluirlo.

Podrá deberse a:

* invalidez;
* falta de aplicabilidad;
* falta de vigencia;
* insuficiencia;
* evidencia incompatible;
* incumplimiento;
* o cualquier otra causa.

No deberá confundirse con una situación todavía pendiente.

---

### 9.24. Determinar si el resultado debe permanecer pendiente

Cuando falte información necesaria deberá mantenerse la acreditación como pendiente.

Podrán faltar:

* Documento;
* comprobación;
* reconocimiento;
* confirmación;
* Normativa;
* Fecha;
* evidencia complementaria;
* o contexto.

Pendiente no deberá interpretarse como:

* acreditado;
* ni incumplido.

---

### 9.25. Determinar si existe imposibilidad de acreditar

Cuando no sea posible obtener una conclusión válida deberá poder determinarse dicha imposibilidad.

Podrá ocurrir por:

* evidencia inaccesible;
* contradicción irresoluble;
* imposibilidad de verificar la fuente;
* ausencia de contexto;
* falta de Normativa aplicable;
* o cualquier otra causa.

La imposibilidad deberá mantenerse diferenciada de la acreditación negativa.

---

### 9.26. Determinar qué evidencia debe conservarse históricamente

Cuando un requisito haya sido considerado satisfecho deberá decidirse qué información es necesaria para interpretar posteriormente la acreditación.

Deberá poder conocerse qué Documento, antecedente u otra evidencia justificó originalmente el cumplimiento cuando ello resulte relevante.

La conservación deberá responder a una necesidad funcional.

No deberá implicar duplicación indiscriminada.

---

### 9.27. Determinar el efecto sobre el proceso asociado

Una vez obtenido el Resultado deberá determinarse qué información necesita recibir el proceso asociado.

Podrá incluir:

* acreditado;
* no acreditado;
* pendiente;
* evidencia utilizada;
* vigencia;
* Fecha;
* causa;
* o necesidad adicional.

`PRC-013` no deberá decidir automáticamente la consecuencia propia del otro proceso.

---

### 9.28. Determinar si procede comunicación

Cuando el resultado o situación requiera informar a Personas o sistemas deberá identificarse la necesidad de comunicación.

Podrá ocurrir por:

* solicitud;
* subsanación;
* rechazo;
* acreditación;
* caducidad;
* renovación;
* u otro hecho.

La comunicación completa corresponderá a `PRC-014`.

---

### 9.29. Determinar si debe conservarse el contexto normativo

Cuando la Normativa haya sido decisiva para interpretar la acreditación deberá conservarse información suficiente para reconstruir qué disposición resultaba aplicable.

Los cambios posteriores no deberán modificar automáticamente el significado histórico.

---

### 9.30. Determinar si debe conservarse el contexto de Configuracion

Cuando valores procedentes de Configuracion hayan influido funcionalmente en la acreditación deberá decidirse si resulta necesario conservar:

* referencia;
* valor materializado;
* o contexto equivalente.

No deberá duplicarse Configuracion sin necesidad.

---

### 9.31. Determinar el nivel de trazabilidad necesario

La trazabilidad deberá ser suficiente para reconstruir, cuando corresponda:

* requisito;
* evidencia;
* procedencia;
* validez;
* vigencia;
* Fecha;
* Normativa;
* Resultado;
* y relación con el proceso asociado.

No deberá depender exclusivamente de `Auditoria`.

---

### 9.32. Principio de decisión

Las decisiones de `PRC-013` deberán interpretarse conforme al siguiente principio:

**un requisito solo podrá considerarse acreditado cuando la evidencia utilizada sea admisible, corresponda al sujeto u objeto correcto, resulte aplicable, sea válida, se encuentre vigente cuando corresponda y sea suficiente para el contexto evaluado.**

Por tanto:

* existencia no equivale a validez;
* validez no equivale a vigencia;
* vigencia no equivale a aplicabilidad;
* aplicabilidad no equivale a suficiencia;
* Documento no equivale automáticamente a cumplimiento;
* información declarada no equivale automáticamente a acreditación;
* renovación no debe reescribir el histórico;
* sustitución no debe borrar la evidencia anterior utilizada;
* y el resultado de `PRC-013` no deberá sustituir la decisión completa del proceso asociado.

---

## 10. Excepciones

### 10.1. Requisito no identificado

Cuando no pueda determinarse qué requisito o hecho debe acreditarse no deberá crearse una acreditación genérica.

Deberá solicitarse o determinarse contexto suficiente.

La falta de identificación del requisito deberá impedir una conclusión válida.

---

### 10.2. Contexto insuficiente

Cuando exista un requisito pero no pueda determinarse:

* sujeto;
* objeto;
* Fecha;
* ámbito;
* proceso asociado;
* o demás contexto necesario,

la acreditación deberá permanecer pendiente.

No deberán completarse datos mediante suposiciones.

---

### 10.3. Ausencia de evidencia

Cuando no exista evidencia disponible deberá poder determinarse la necesidad de aportarla u obtenerla.

La ausencia de evidencia no deberá interpretarse automáticamente como incumplimiento cuando todavía exista posibilidad de aportación.

---

### 10.4. Información meramente declarada

Cuando solo exista información declarada y las reglas exijan evidencia formal no deberá considerarse el requisito acreditado.

La declaración podrá conservarse como información aportada.

No deberá sustituir el Documento o evidencia válida exigible.

---

### 10.5. Documento sin relación con el requisito

Cuando exista un Documento pero no pueda determinarse qué requisito pretende acreditar deberá evitarse utilizarlo automáticamente.

El Documento podrá conservarse, pero la acreditación requerirá contexto funcional suficiente.

---

### 10.6. Documento correspondiente a otro sujeto

Cuando el Documento pertenezca a otra Persona u objeto no deberá utilizarse para acreditar el requisito evaluado.

Deberá comprobarse:

* identidad;
* titularidad;
* referencia;
* o relación correspondiente.

---

### 10.7. Documento no emitido por organismo competente

Cuando la validez dependa de un organismo competente y el Documento no proceda de una fuente admitida deberá considerarse no válido para dicho requisito.

Podrá mantenerse como información aportada, pero no deberá producir acreditación.

---

### 10.8. Evidencia interna inexistente

Cuando se espere encontrar un hecho interno y este no exista deberá determinarse si:

* debe aportarse evidencia externa;
* debe producirse previamente otro hecho;
* debe utilizarse otro mecanismo;
* o no puede acreditarse todavía.

No deberá generar artificialmente un hecho interno para satisfacer el requisito.

---

### 10.9. Evidencia externa no verificable

Cuando una evidencia externa no pueda verificarse y dicha comprobación resulte necesaria deberá mantenerse la acreditación pendiente o no válida, según las reglas aplicables.

No deberá suponerse autenticidad por defecto.

---

### 10.10. Evidencia válida pero no aplicable

Cuando una evidencia sea válida en sí misma pero no corresponda al contexto evaluado deberá clasificarse como no aplicable.

No deberá rechazarse necesariamente como evidencia inválida.

Esta distinción deberá conservarse cuando tenga significado funcional.

---

### 10.11. Evidencia aplicable pero insuficiente

Cuando la evidencia corresponda al requisito pero no permita justificarlo completamente deberá determinarse la necesidad de evidencia complementaria.

No deberá producirse acreditación positiva.

---

### 10.12. Documento caducado

Cuando un Documento o acreditación se encuentre fuera de vigencia respecto de la Fecha exigible no deberá utilizarse como evidencia vigente.

La regla general de dominio exige comprobar la vigencia en el momento correspondiente.

El Documento podrá conservar valor histórico si fue válido anteriormente.

---

### 10.13. Evidencia con vigencia futura

Cuando una evidencia todavía no haya entrado en vigor no deberá utilizarse para acreditar una condición exigible antes de dicha Fecha.

Su existencia no deberá anticipar efectos.

---

### 10.14. Evidencia válida actualmente pero no en la Fecha histórica

Cuando una evidencia sea actualmente válida pero no lo fuera en el momento histórico evaluado no deberá utilizarse para reinterpretar retroactivamente el requisito.

Deberá aplicarse el contexto temporal correspondiente.

---

### 10.15. Evidencia histórica actualmente caducada

Una evidencia actualmente caducada podrá seguir siendo la evidencia correcta que justificó una acreditación histórica.

La pérdida de vigencia posterior no deberá borrar dicha relación.

`RF-DOC-006` exige conservar qué evidencia justificó originalmente el cumplimiento.

---

### 10.16. Evidencias contradictorias

Cuando varias evidencias proporcionen información incompatible deberá suspenderse una conclusión automática.

Deberá determinarse:

* cuál resulta aplicable;
* cuál resulta vigente;
* cuál procede de la fuente competente;
* cuál ha sido sustituida;
* o si se necesita una resolución adicional.

---

### 10.17. Evidencia duplicada

Cuando la misma evidencia sea incorporada más de una vez deberá evitarse interpretar la duplicación como existencia de varias evidencias independientes.

La duplicidad técnica no deberá aumentar artificialmente la suficiencia.

---

### 10.18. Evidencia sustituida

Cuando una evidencia haya sido sustituida deberá mantenerse la relación histórica con acreditaciones anteriores cuando resulte necesaria.

La evidencia nueva podrá utilizarse para decisiones posteriores.

No deberá sustituirse retroactivamente la utilizada originalmente.

La regla `RN-DOC-008` establece expresamente esta conservación histórica.

---

### 10.19. Evidencia renovada

Cuando exista una renovación deberán mantenerse diferenciados:

* evidencia anterior;
* evidencia renovada;
* periodos de vigencia;
* y acreditaciones asociadas.

La renovación no deberá fusionar ambos periodos como si fueran una única evidencia invariable.

---

### 10.20. Evidencia anulada

Cuando una evidencia sea anulada deberá determinarse:

* Fecha de efecto;
* causa;
* ámbito;
* acreditaciones pendientes;
* y posibles consecuencias históricas conforme a las reglas aplicables.

No deberá presumirse retroactividad general.

---

### 10.21. Cambio normativo

Cuando cambie la Normativa deberá revisarse únicamente aquello que el cambio afecte funcionalmente.

Podrán verse afectadas acreditaciones:

* futuras;
* pendientes;
* o históricas únicamente cuando una regla aplicable establezca expresamente efectos retroactivos.

No deberá reinterpretarse automáticamente todo el histórico conforme a la Normativa actual.

---

### 10.22. Normativa no determinable

Cuando resulte necesaria Normativa pero no pueda determinarse cuál es aplicable no deberá consolidarse una conclusión normativa inventada.

La acreditación podrá permanecer pendiente o resultar indeterminada hasta disponer de contexto suficiente.

---

### 10.23. Reconocimiento necesario pero inexistente

Cuando una evidencia necesite reconocimiento previo y este no exista no deberá considerarse directamente aplicable.

Deberá identificarse la necesidad del proceso especializado correspondiente.

---

### 10.24. Reconocimiento posterior

Cuando un antecedente sea reconocido después de una decisión previa no deberá modificar automáticamente el significado de aquella decisión histórica.

Podrá permitir nuevas acreditaciones desde el contexto temporal que corresponda.

---

### 10.25. Evidencia perteneciente a otro ámbito

Cuando una evidencia resulte válida únicamente en otro ámbito deberá considerarse no aplicable al contexto actual salvo que exista una regla que permita su utilización.

No deberá extenderse su efecto automáticamente.

---

### 10.26. Cambio de sujeto u objeto

Cuando cambie la Persona, Recurso, Acta u otro elemento sobre el que recae el requisito deberá evaluarse nuevamente la aplicabilidad.

La evidencia del contexto anterior no deberá trasladarse automáticamente.

---

### 10.27. Cambio de proceso asociado

Cuando una acreditación pretenda reutilizarse en otro proceso deberá comprobarse si:

* el requisito es equivalente;
* el contexto es compatible;
* la evidencia continúa vigente;
* y las reglas permiten dicha reutilización.

La existencia de una acreditación previa no deberá implicar universalidad.

---

### 10.28. Proceso asociado cancelado

Cuando el proceso que solicitó la acreditación sea cancelado deberá determinarse si la acreditación:

* deja de ser necesaria;
* conserva interés histórico;
* puede utilizarse en otro contexto;
* o debe quedar sin efecto futuro.

No deberá eliminarse automáticamente si ya existe un hecho funcional relevante.

---

### 10.29. Resultado positivo con otras condiciones pendientes

Cuando `PRC-013` acredite correctamente un requisito pero el proceso asociado dependa de otras condiciones, el resultado positivo no deberá implicar aprobación completa de dicho proceso.

Deberá mantenerse la frontera de responsabilidad.

---

### 10.30. Resultado negativo reversible

Un requisito no acreditado podrá ser acreditado posteriormente si se aporta nueva evidencia válida.

El resultado anterior deberá mantenerse históricamente cuando sea relevante.

No deberá reescribirse como si nunca hubiera existido una evaluación negativa.

---

### 10.31. Pendiente prolongado

Una acreditación podrá permanecer pendiente mientras falten elementos necesarios.

No deberá considerarse automáticamente rechazada por el mero transcurso del tiempo salvo que exista una regla específica que así lo establezca.

---

### 10.32. Imposibilidad de comprobación

Cuando no pueda verificarse una condición necesaria deberá evitarse una acreditación ficticia.

Podrá resultar:

* pendiente;
* no determinable;
* o no acreditada

según la información disponible y las reglas aplicables.

---

### 10.33. Pérdida del fichero documental

Cuando el soporte físico o digital de un Documento deje de estar accesible pero exista información funcional suficiente para conocer qué evidencia fue utilizada históricamente, deberá conservarse dicha trazabilidad en la medida permitida por el dominio.

La pérdida del fichero no deberá reescribir automáticamente la decisión histórica.

---

### 10.34. Eliminación lógica

La eliminación lógica de un Documento, evidencia o relación no deberá destruir la información histórica necesaria para interpretar una acreditación ya utilizada.

Deberán aplicarse las reglas generales de histórico funcional.

---

### 10.35. Cambio de Configuracion

Cuando Configuracion haya influido en una acreditación, sus cambios posteriores no deberán alterar automáticamente el significado de acreditaciones históricas.

Cuando sea necesario deberá conservarse contexto suficiente para reconstruir los valores aplicables.

---

### 10.36. Fallo de comunicación

Cuando falle una comunicación relacionada con:

* solicitud;
* subsanación;
* Resultado;
* renovación;
* rechazo;
* o cualquier otra circunstancia,

el fallo no deberá modificar automáticamente el Resultado funcional de la acreditación.

La comunicación y la acreditación deberán mantenerse diferenciadas.

---

### 10.37. Usuario no autorizado

Cuando un Usuario no disponga de autorización suficiente para realizar una operación protegida no deberá permitirse dicha actuación.

La falta de autorización técnica no deberá interpretarse como invalidez intrínseca de la evidencia.

Deberán mantenerse diferenciadas:

* seguridad;
* evidencia;
* acreditación;
* y validez funcional.

---

### 10.38. Auditoria incompleta

Cuando `Auditoria` no permita reconstruir por sí sola:

* requisito;
* evidencia utilizada;
* Fecha;
* vigencia;
* Resultado;
* o contexto,

no deberá considerarse suficiente como histórico funcional.

La acreditación deberá conservar sus propios hechos funcionales.

---

### 10.39. Corrección de datos

Cuando se corrija información errónea en una evidencia deberá determinarse si:

* se corrige la evidencia actual;
* se crea una nueva versión;
* se sustituye;
* o debe conservarse la anterior por razones históricas.

La corrección técnica no deberá ocultar una decisión funcional anterior cuando esta deba seguir siendo interpretable.

---

### 10.40. Evidencia fraudulenta o manipulada

Cuando una evidencia sea determinada como fraudulenta, manipulada o no auténtica conforme a un proceso válido, no deberá utilizarse para acreditar requisitos.

El efecto sobre decisiones históricas deberá depender de las reglas y Normativa aplicables.

`PRC-013` deberá conservar información suficiente para identificar la situación cuando resulte funcionalmente necesario.

---

### 10.41. Falta de regla aplicable

Cuando no exista una regla que determine qué evidencia resulta suficiente para un requisito, `PRC-013` no deberá inventar criterios materiales.

Deberá:

* mantener la acreditación pendiente;
* identificar la necesidad de decisión funcional;
* o utilizar el criterio que establezca el proceso responsable cuando esté documentado.

---

### 10.42. Principio de tratamiento de excepciones

Las excepciones de `PRC-013` deberán resolverse conforme al siguiente principio:

**la ausencia, invalidez, falta de vigencia, contradicción, sustitución o insuficiencia de una evidencia deberá afectar únicamente a las acreditaciones y contextos que realmente dependan de ella, conservando siempre el significado histórico de las decisiones ya producidas cuando corresponda.**

Por tanto:

* falta de evidencia no equivale automáticamente a incumplimiento definitivo;
* declaración no sustituye evidencia formal;
* Documento existente no equivale a Documento válido;
* Documento válido no equivale a Documento vigente;
* evidencia vigente no equivale necesariamente a evidencia suficiente;
* evidencia contradictoria no debe resolverse arbitrariamente;
* sustitución no debe borrar la evidencia histórica utilizada;
* cambio normativo no debe provocar retroactividad automática;
* acreditación positiva no equivale a decisión completa del proceso asociado;
* y `Auditoria` no sustituye el histórico funcional.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito

`RF-DOC-003` constituye el requisito funcional directo y nuclear principal de `PRC-013`.

El sistema deberá permitir determinar y utilizar la evidencia válida necesaria para acreditar el cumplimiento de un requisito cuando dicha acreditación resulte exigible.

La evidencia podrá corresponder, según las reglas aplicables, a:

* Documento;
* evidencia interna;
* evidencia externa;
* reconocimiento;
* antecedente válido;
* u otro mecanismo admitido.

Cuando un hecho válido ya se encuentre conservado dentro del Sistema no deberá exigirse artificialmente un Documento externo para acreditar nuevamente el mismo hecho salvo que una regla aplicable lo exija expresamente.

Cuando el antecedente proceda de fuera del Sistema deberá poder requerirse la evidencia externa exigible.

La información meramente declarada no deberá considerarse automáticamente acreditada cuando resulte necesaria evidencia formal.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-DOC-006 — Conservar la evidencia utilizada para justificar un cumplimiento histórico

`RF-DOC-006` constituye un requisito funcional directo y nuclear de `PRC-013`.

Cuando un Documento, antecedente u otra evidencia haya sido utilizada para considerar satisfecho un requisito deberá poder determinarse posteriormente qué elemento justificó originalmente dicho cumplimiento cuando esa información resulte funcionalmente relevante.

La sustitución posterior de la evidencia no deberá impedir reconstruir la decisión histórica.

Deberán poder mantenerse diferenciadas:

* evidencia actualmente vigente;
* evidencia actualmente disponible;
* y evidencia históricamente utilizada.

La conservación deberá responder a una necesidad funcional de trazabilidad.

No deberá implicar duplicación indiscriminada de información.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-DOC-001 — Conservar el Documento necesario y su soporte

`RF-DOC-001` constituye un requisito funcional directo condicionado de `PRC-013` cuando la evidencia necesite soporte documental.

El sistema deberá permitir conservar el Documento necesario para acreditar, justificar o reconstruir aquellos hechos, condiciones o actuaciones que requieran dicho soporte.

La conservación podrá realizarse mediante:

* fichero digital;
* copia escaneada;
* imagen;
* referencia a archivo físico;
* referencia externa;
* u otra modalidad admitida.

Documento no deberá identificarse necesariamente con un único fichero digital.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-DOC-002 — Relacionar y validar un Documento en su contexto funcional

`RF-DOC-002` constituye un requisito funcional directo condicionado de `PRC-013` cuando la evidencia utilizada corresponda a Documento.

El Documento deberá poder relacionarse con el elemento o contexto del dominio necesario para interpretar su finalidad.

La mera existencia de Documento no deberá implicar automáticamente:

* aceptación;
* vigencia;
* reconocimiento;
* ni satisfacción del requisito.

La validez deberá determinarse conforme al contexto y a las reglas aplicables.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-DOC-004 — Validar la vigencia de una acreditación documental

`RF-DOC-004` constituye un requisito funcional directo condicionado de `PRC-013` cuando la evidencia o acreditación esté sometida a vigencia temporal.

Deberá comprobarse que el Documento o acreditación resulta vigente en el momento en que deba producir efectos.

La comprobación deberá considerar:

* evidencia correspondiente;
* periodo de vigencia;
* Fecha funcional exigible;
* y reglas o Normativa aplicables.

No todo Documento deberá disponer necesariamente de vigencia limitada.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-DOC-005 — Identificar y relacionar un Documento oficial

`RF-DOC-005` constituye un requisito funcional directo condicionado de `PRC-013` cuando la acreditación dependa de un Documento emitido, reconocido o validado por un organismo competente.

Deberá poder conservarse la información necesaria para identificar:

* Documento;
* organismo competente;
* referencia;
* contexto funcional;
* y demás información necesaria.

La identificación documental sin su contexto podrá resultar insuficiente para interpretar su finalidad.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo y estructural de `PRC-013`.

Los hechos temporales necesarios para interpretar la evidencia y la acreditación deberán representarse mediante `Fecha`.

Podrán corresponder, según el contexto, a:

* emisión;
* aportación;
* inicio de vigencia;
* finalización de vigencia;
* caducidad;
* comprobación;
* acreditación;
* rechazo;
* renovación;
* sustitución;
* u otro hecho temporal relevante.

Cada Fecha deberá:

* relacionarse con el concepto correspondiente;
* disponer de `Tipo`;
* y conservar la precisión temporal necesaria.

Las marcas temporales técnicas no deberán utilizarse como sustituto de las Fechas funcionales.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas

`RF-CAL-006` constituye un requisito funcional directo y estructural de `PRC-013`.

Una evidencia, Documento, acreditación u otro concepto relacionado podrá disponer de múltiples Fechas cuando representen hechos temporales diferentes.

También deberán poder conservarse varias Fechas del mismo `Tipo` cuando correspondan a hechos históricos distintos.

La incorporación de una nueva Fecha no deberá:

* sobrescribir;
* eliminar;
* ni invalidar automáticamente

una Fecha anterior cuando esta continúe representando un hecho histórico válido.

Esta capacidad resulta especialmente relevante para:

* renovaciones;
* sustituciones;
* sucesivos periodos de vigencia;
* comprobaciones;
* y demás cambios temporales.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-NOR-001 — Determinar la Normativa aplicable

`RF-NOR-001` constituye un requisito funcional directo condicionado de `PRC-013` cuando la exigencia, validez o interpretación de la evidencia dependa de Normativa.

Deberá poder determinarse la disposición aplicable considerando, cuando corresponda:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y Fecha relevante.

La existencia de una disposición registrada no deberá implicar automáticamente que resulte aplicable a cualquier acreditación.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-002 — Conservar el contexto normativo histórico

`RF-NOR-002` constituye un requisito funcional directo condicionado de `PRC-013` cuando la Normativa resulte necesaria para interpretar históricamente una acreditación.

Deberá conservarse información suficiente para determinar qué Normativa justificaba:

* evidencia exigible;
* validez;
* vigencia;
* decisión;
* o condición relacionada

cuando dicha referencia resulte necesaria.

Los cambios posteriores de Normativa no deberán modificar automáticamente acreditaciones o decisiones históricas ya producidas.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y nuclear de `PRC-013`.

La información funcional necesaria para interpretar una acreditación anterior deberá conservarse aunque posteriormente cambien:

* evidencia;
* Documento;
* vigencia;
* Normativa;
* requisito;
* reconocimiento;
* Configuracion;
* relaciones;
* u otras condiciones.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de la acreditación ya producida.

`Auditoria` podrá complementar dicha información.

No deberá sustituirla.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos

`RF-AUD-004` constituye un requisito funcional directo y nuclear de `PRC-013`.

Cuando el cumplimiento de un requisito resulte relevante para justificar una decisión posterior deberá poder determinarse cómo y mediante qué evidencia se consideró satisfecho.

La evidencia podrá corresponder a:

* Resultado;
* Documento;
* evidencia interna;
* reconocimiento;
* antecedente válido;
* u otro mecanismo admitido.

Un registro de `Auditoria` que indique que una operación fue realizada no deberá utilizarse por sí solo como sustituto de la evidencia funcional o documental necesaria para justificar su Resultado o consecuencia.

**Clasificación:** requisito funcional directo y nuclear.

---

### 11.2. Requisitos funcionales contextuales

#### RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos

`RF-NOR-003` constituye un requisito funcional contextual para `PRC-013` cuando la acreditación afecte al cumplimiento individual de requisitos académicos de un `AlumnoActa`.

La definición general del requisito y su cumplimiento individual deberán mantenerse diferenciados.

`PRC-013` podrá aportar o validar la evidencia necesaria.

La determinación académica completa deberá permanecer en el proceso especializado correspondiente.

**Clasificación:** requisito funcional contextual.

---

#### RF-AUD-002 — Registrar mediante Auditoria las acciones relevantes

`RF-AUD-002` constituye un requisito funcional transversal y contextual para `PRC-013`.

Cuando una actuación relacionada con evidencia o acreditación requiera trazabilidad técnica podrá registrarse mediante `Auditoria`.

Podrán resultar auditables, cuando corresponda:

* aportación;
* modificación;
* validación;
* rechazo;
* sustitución;
* acreditación;
* u otras actuaciones relevantes.

No toda actuación deberá generar necesariamente Auditoria.

**Clasificación:** requisito funcional transversal y contextual.

---

#### RF-AUD-003 — Conservar la relación entre antecedente y resultado funcional

`RF-AUD-003` constituye un requisito funcional contextual para `PRC-013` cuando una acreditación utilice un antecedente o reconocimiento del que resulte necesario conservar la procedencia.

Deberá poder conservarse la relación necesaria entre:

* antecedente de origen;
* reconocimiento cuando corresponda;
* y resultado funcional derivado.

La capacidad especializada de reconocimiento deberá permanecer en su proceso correspondiente.

**Clasificación:** requisito funcional contextual.

---

#### RF-CFG-002 — Conservar el efecto histórico de la configuración efectiva

`RF-CFG-002` constituye un requisito funcional contextual para `PRC-013` cuando valores procedentes de Configuracion hayan influido en una acreditación.

Cuando dichos valores resulten relevantes históricamente deberá poder reconstruirse qué Configuracion efectiva resultaba aplicable.

Los cambios posteriores no deberán modificar automáticamente el significado de acreditaciones anteriores.

**Clasificación:** requisito funcional contextual.

---

#### RF-CFG-003 — Gestionar clasificaciones extensibles mediante Tipo

`RF-CFG-003` constituye un requisito funcional contextual para `PRC-013`.

Cuando una diferencia entre valores corresponda realmente a una clasificación extensible podrá utilizarse `Tipo`.

Podrá resultar aplicable, entre otros casos, a:

* Tipo de Documento;
* Tipo de evidencia;
* Tipo de Fecha;
* procedencia;
* o demás clasificaciones admitidas.

`Tipo` no deberá utilizarse para sustituir un concepto que necesite identidad, relaciones, histórico o comportamiento propios.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-013`.

Cuando una operación sobre evidencia o acreditación esté protegida deberá comprobarse la autorización efectiva del Usuario.

Deberán mantenerse diferenciadas:

* autorización técnica para realizar la operación;
* validez de la evidencia;
* resultado de acreditación;
* y decisión funcional del proceso asociado.

La capacidad de un Usuario para registrar una acreditación no deberá implicar que la evidencia resulte válida.

**Clasificación:** requisito funcional transversal y contextual.

---

#### RF-NOT-001 — Relacionar una Notificacion con su origen funcional

`RF-NOT-001` constituye un requisito funcional contextual para `PRC-013` cuando una situación de acreditación origine una necesidad de comunicación.

La Notificacion deberá poder relacionarse con el hecho que la origina cuando resulte necesario para interpretar la comunicación.

`PRC-013` deberá identificar la necesidad.

La gestión completa deberá permanecer en `PRC-014`.

**Clasificación:** requisito funcional contextual.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-013` aquellos cuyo objeto principal sea:

* definir los requisitos de un Titulo;
* determinar completamente la situación académica;
* reconocer antecedentes como proceso independiente;
* incorporar un Alumno;
* realizar una Practica;
* gestionar una convocatoria de Examen;
* asignar recursos;
* gestionar un Desplazamiento;
* gestionar completamente las comunicaciones;
* gestionar Roles y Permisos;
* emitir un Titulo;
* cerrar un Acta;
* ni aplicar la decisión completa del proceso asociado.

`PRC-013` podrá:

* consumir información;
* proporcionar acreditaciones;
* identificar necesidades;
* y conservar evidencia

relacionadas con dichos ámbitos.

No deberá absorber sus procesos especializados.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión transversal de `RF-000`, incluida la ampliación D14, determina como requisitos funcionales directos de `PRC-013`:

**Requisitos directos estructurales**

* `RF-DOC-003` — determinar la evidencia necesaria para acreditar un requisito;
* `RF-DOC-006` — conservar la evidencia utilizada históricamente;
* `RF-DOC-010` — registrar `Acreditacion` como comprobación contextual e histórica;
* `RF-DOC-011` — conservar mediante `AcreditacionEvidencia` las evidencias efectivamente utilizadas;
* `RF-DOC-012` — preservar acreditaciones positivas, negativas, pendientes e indeterminadas como hechos históricos diferenciados;
* `RF-CAL-001`;
* `RF-CAL-006`;
* `RF-AUD-001`;
* `RF-AUD-004`.

**Requisitos directos condicionados**

* `RF-DOC-001`;
* `RF-DOC-002`;
* `RF-DOC-004`;
* `RF-DOC-005`;
* `RF-DOC-007` — cuando intervenga la identidad funcional de un `Documento`;
* `RF-DOC-008` — cuando un `Documento` se relacione con contextos heterogéneos;
* `RF-DOC-009` — cuando resulte necesario conservar un `Enlace` de localización;
* `RF-NOR-001`;
* `RF-NOR-002`.

Por tanto, D14 no se añade como un bloque homogéneo: `RF-DOC-010` a `RF-DOC-012` concretan directamente la propia acreditación y su trazabilidad, mientras `RF-DOC-007` a `RF-DOC-009` se activan únicamente cuando intervienen Documento o Enlace en el recorrido concreto.

Esta síntesis sustituye el recuento anterior de 12 RF, que era previo a la incorporación de D14.
---

### 11.5. Criterio de frontera funcional

La trazabilidad funcional de `PRC-013` deberá interpretarse conforme al siguiente principio:

**PRC-013 determina, comprueba y conserva la evidencia necesaria para acreditar un requisito o hecho, pero no redefine el requisito ni sustituye la decisión completa del proceso que utiliza la acreditación.**

Por tanto:

* Documento no equivale a evidencia válida;
* evidencia no equivale a acreditación;
* acreditación no equivale a decisión completa;
* validez no equivale a vigencia;
* vigencia no equivale a suficiencia;
* información declarada no equivale a acreditación formal cuando esta resulte necesaria;
* reconocimiento no equivale a acreditación;
* evidencia actual no sustituye evidencia histórica;
* autorización técnica no equivale a validez funcional;
* y `Auditoria` no sustituye la evidencia necesaria para justificar un cumplimiento.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-DOC-003 — Acreditación documental de requisito

`RN-DOC-003` constituye una regla de negocio directa y nuclear de `PRC-013`.

Cuando el cumplimiento de un requisito exija evidencia documental no deberá considerarse satisfecho únicamente por la existencia de información declarada.

Deberá disponerse:

* del Documento exigible;
* o de otra evidencia válida admitida por las reglas aplicables.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-DOC-008 — Conservación de la evidencia utilizada

`RN-DOC-008` constituye una regla de negocio directa y nuclear de `PRC-013`.

Cuando un Documento o antecedente haya sido utilizado para considerar satisfecho un Requisito, su sustitución posterior no deberá impedir determinar qué evidencia justificó el cumplimiento histórico cuando dicha información resulte relevante.

Deberán mantenerse diferenciadas:

* evidencia actual;
* evidencia sustituida;
* y evidencia históricamente utilizada.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-DOC-009 — Evidencia interna frente a Documento externo

`RN-DOC-009` constituye una regla de negocio directa y nuclear de `PRC-013`.

Cuando un hecho válido ya se encuentre registrado dentro del Sistema no deberá exigirse artificialmente un Documento externo para acreditar el mismo hecho salvo que una regla aplicable lo exija expresamente.

Cuando el antecedente proceda de fuera del Sistema podrá requerirse Documento u otra evidencia externa conforme a las condiciones aplicables.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-DOC-001 — Conservación de Documento necesario

`RN-DOC-001` constituye una regla de negocio directa condicionada de `PRC-013` cuando la acreditación necesite soporte documental.

Deberá conservarse el Documento necesario para:

* acreditar;
* justificar;
* o reconstruir

los hechos, condiciones o actuaciones que requieran dicho soporte.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-002 — Documento asociado a su contexto

`RN-DOC-002` constituye una regla de negocio directa condicionada de `PRC-013` cuando intervenga Documento.

El Documento deberá poder relacionarse con el contexto al que corresponda cuando dicha relación resulte necesaria para interpretar su finalidad.

La existencia de Documento no deberá implicar automáticamente:

* aceptación;
* vigencia;
* reconocimiento;
* ni satisfacción del Requisito.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-004 — Titulación previa externa

`RN-DOC-004` constituye una regla de negocio directa condicionada de `PRC-013` cuando la acreditación corresponda a una titulación obtenida fuera del Sistema.

Deberá utilizarse:

* Documento;
* u otra evidencia externa válida exigible.

La declaración del interesado no deberá sustituir la evidencia externa cuando resulte necesaria.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-005 — Acreditación del requisito médico

`RN-DOC-005` constituye una regla de negocio directa condicionada de `PRC-013` cuando un Titulo o proceso exija acreditar un requisito médico.

Deberá poder comprobarse y, cuando corresponda, acreditarse mediante:

* reconocimiento;
* certificado;
* Documento;
* u otra evidencia válida.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-006 — Vigencia documental

`RN-DOC-006` constituye una regla de negocio directa condicionada de `PRC-013` cuando la evidencia o acreditación esté limitada temporalmente.

Deberá comprobarse su vigencia en el momento en que resulte exigible.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-007 — Documento oficial

`RN-DOC-007` constituye una regla de negocio directa condicionada de `PRC-013` cuando un proceso dependa de un Documento emitido, reconocido o validado por organismo competente.

Deberá conservarse información suficiente para:

* identificar el Documento;
* identificar su procedencia cuando corresponda;
* y relacionarlo con el contexto funcional correspondiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa y estructural de `PRC-013`.

Las Fechas con significado funcional deberán conservarse cuando sean necesarias para interpretar correctamente:

* evidencia;
* vigencia;
* acreditación;
* renovación;
* sustitución;
* o cualquier otro hecho relacionado.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa y estructural de `PRC-013`.

Una marca temporal técnica de creación, modificación o eliminación lógica no deberá utilizarse como sustituto de una Fecha funcional cuando ambas representen hechos distintos.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-009 — Representación funcional mediante Fecha

`RN-CAL-009` constituye una regla de negocio directa y estructural de `PRC-013`.

Los hechos temporales funcionales relacionados con evidencia y acreditación deberán representarse mediante `Fecha` y relacionarse con el concepto correspondiente.

No deberán introducirse mecanismos equivalentes mediante atributos específicos cuando puedan representarse correctamente mediante `Fecha` y `Tipo`, salvo decisión conceptual expresamente documentada.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-010 — Clasificación de Fecha

`RN-CAL-010` constituye una regla de negocio directa y estructural de `PRC-013`.

Toda Fecha funcional deberá disponer de un `Tipo` que determine su significado.

Podrán clasificarse, según corresponda:

* emisión;
* vigencia;
* caducidad;
* aportación;
* comprobación;
* acreditación;
* renovación;
* sustitución;
* u otros hechos temporales.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-011 — Multiplicidad histórica de Fecha

`RN-CAL-011` constituye una regla de negocio directa y estructural de `PRC-013`.

Un concepto relacionado con la acreditación podrá disponer de:

* múltiples Fechas;
* y varias Fechas del mismo `Tipo`

cuando correspondan a hechos históricos diferentes.

No deberá establecerse una unicidad funcional general entre el concepto relacionado y el `Tipo` de Fecha.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-012 — Conservación del histórico temporal

`RN-CAL-012` constituye una regla de negocio directa y estructural de `PRC-013`.

La incorporación de una nueva Fecha del mismo `Tipo` no deberá sobrescribir, eliminar ni invalidar automáticamente una Fecha anterior cuando esta represente un hecho histórico válido.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-014 — Precisión temporal

`RN-CAL-014` constituye una regla de negocio directa y estructural de `PRC-013`.

`Fecha` deberá permitir conservar la precisión temporal necesaria para representar correctamente el hecho funcional, incluida fecha y hora cuando resulte necesario.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-015 — Fecha funcional frente a marca temporal técnica

`RN-CAL-015` constituye una regla de negocio directa y estructural de `PRC-013`.

Los valores técnicos utilizados exclusivamente para registrar:

* creación;
* modificación;
* eliminación lógica;
* u otras operaciones técnicas

no deberán sustituir ni generar automáticamente una Fecha funcional.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-NOR-001 — Identificación de la Normativa aplicable

`RN-NOR-001` constituye una regla de negocio directa condicionada de `PRC-013` cuando la acreditación dependa de Normativa.

Deberá poder determinarse la Normativa aplicable al hecho, requisito o condición correspondiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito

`RN-NOR-002` constituye una regla de negocio directa condicionada de `PRC-013`.

Una disposición normativa únicamente deberá utilizarse cuando resulte:

* vigente;
* y aplicable dentro del ámbito correspondiente.

Deberán considerarse, cuando procedan:

* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y Fecha.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-003 — Conservación de la referencia normativa

`RN-NOR-003` constituye una regla de negocio directa condicionada de `PRC-013` cuando una acreditación dependa materialmente de Normativa.

Deberá conservarse la referencia necesaria para determinar qué Normativa justificaba:

* requisito;
* evidencia exigible;
* validez;
* vigencia;
* o decisión correspondiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-004 — No retroactividad automática de cambios normativos

`RN-NOR-004` constituye una regla de negocio directa condicionada de `PRC-013` cuando una acreditación histórica deba interpretarse conforme al contexto normativo de otro momento.

La modificación posterior de una disposición no deberá alterar automáticamente:

* hechos históricos;
* condiciones anteriores;
* acreditaciones ya producidas;
* ni decisiones que deban interpretarse conforme a la Normativa aplicable en un momento anterior.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y estructural de `PRC-013`.

La información necesaria para interpretar correctamente acreditaciones anteriores deberá conservarse aunque posteriormente cambien:

* evidencia;
* condiciones;
* relaciones;
* Normativa;
* Configuracion;
* o reglas generales.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de los hechos ya producidos.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y estructural de `PRC-013`.

La información funcional necesaria para reconstruir una acreditación histórica no deberá depender exclusivamente de los registros de `Auditoria`.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-AUD-006 — Trazabilidad de requisitos satisfechos

`RN-AUD-006` constituye una regla de negocio directa y nuclear de `PRC-013`.

Cuando el cumplimiento de un requisito resulte relevante para justificar una decisión posterior deberá poder determinarse:

* cómo se consideró satisfecho;
* y mediante qué evidencia.

La evidencia podrá corresponder a:

* Resultado;
* Documento;
* evidencia interna;
* reconocimiento;
* antecedente válido;
* u otro mecanismo admitido.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-008 — Auditoria no sustituye evidencia funcional

`RN-AUD-008` constituye una regla de negocio directa y nuclear de `PRC-013`.

La existencia de un registro de `Auditoria` que indique que una acción fue realizada no deberá utilizarse por sí sola como sustituto de la información funcional o documental necesaria para justificar el Resultado o consecuencia de dicha acción.

**Clasificación:** regla de negocio directa y nuclear.

---

### 12.2. Reglas de negocio contextuales

#### RN-NOR-005 — Cumplimiento individual de requisitos

`RN-NOR-005` constituye una regla de negocio contextual para `PRC-013` cuando el requisito deba satisfacerse individualmente por un Alumno.

`PRC-013` podrá proporcionar la evidencia necesaria.

La determinación académica individual deberá realizarse en el contexto de `AlumnoActa` mediante el proceso correspondiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-AUD-007 — Trazabilidad de reconocimientos

`RN-AUD-007` constituye una regla de negocio contextual para `PRC-013` cuando un reconocimiento permita utilizar un hecho anterior como evidencia de una condición posterior.

Deberá conservarse la relación con el antecedente que justifica dicho reconocimiento.

La gestión completa del reconocimiento deberá permanecer en el proceso especializado correspondiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-AUD-003 — Auditoría de acciones relevantes

`RN-AUD-003` constituye una regla de negocio transversal y contextual para `PRC-013`.

Las acciones relacionadas con evidencia o acreditación deberán registrarse mediante `Auditoria` cuando su relevancia funcional o de seguridad así lo requiera.

La existencia de Auditoria no deberá sustituir el histórico funcional.

**Clasificación:** regla de negocio transversal y contextual.

---

#### RN-SEG-001 — Usuario autorizado mediante Rol

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-013`.

Cuando una actuación sobre evidencia o acreditación sea una operación protegida deberá comprobarse la autorización efectiva del Usuario.

La autorización técnica no deberá sustituir:

* validez;
* vigencia;
* suficiencia;
* ni resultado de acreditación.

**Clasificación:** regla de negocio transversal y contextual.

---

#### RN-CFG-002 — Conservación histórica de valores procedentes de Configuracion

`RN-CFG-002` constituye una regla de negocio contextual para `PRC-013` cuando Configuracion haya determinado condiciones relevantes de una acreditación.

Los cambios posteriores no deberán impedir interpretar qué valores eran aplicables cuando se produjo el hecho correspondiente.

**Clasificación:** regla de negocio contextual.

---

### 12.3. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-013` aquellas cuyo objeto principal sea:

* definir condiciones de Titulo;
* determinar la situación académica completa;
* gestionar reconocimientos como proceso independiente;
* incorporar Alumnos;
* gestionar Practicas;
* gestionar Exámenes;
* asignar recursos;
* gestionar Desplazamientos;
* gestionar comunicaciones;
* gestionar seguridad;
* emitir Títulos;
* cerrar Actas;
* ni decidir la consecuencia completa del proceso asociado.

Las reglas particulares de dichos ámbitos podrán determinar:

* qué requisito existe;
* cuándo resulta exigible;
* qué evidencia se admite;
* o qué consecuencia produce la acreditación.

`PRC-013` deberá aplicarlas sin absorber la responsabilidad funcional del ámbito correspondiente.

---

### 12.4. Síntesis de reglas de negocio directas

La revisión transversal de `DOM-002`, incluida la ampliación D14, determina:

**Reglas directas estructurales**

* `RN-DOC-003`;
* `RN-DOC-008`;
* `RN-DOC-009`;
* `RN-DOC-012` — una `Acreditacion` puede utilizar cero o múltiples evidencias y debe conservar las efectivamente evaluadas;
* `RN-DOC-013` — el Resultado histórico de una acreditación no se reescribe retroactivamente;
* `RN-DOC-014` — debe conservarse la identidad de la evidencia efectivamente utilizada;
* `RN-DOC-015` — `Acreditacion`, `Reconocimiento` y `CumplimientoRequisito` son hechos funcionales distintos;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-CAL-009`;
* `RN-CAL-010`;
* `RN-CAL-011`;
* `RN-CAL-012`;
* `RN-CAL-014`;
* `RN-CAL-015`;
* `RN-AUD-001`;
* `RN-AUD-002`;
* `RN-AUD-006`;
* `RN-AUD-008`.

**Reglas directas condicionadas**

* `RN-DOC-001`;
* `RN-DOC-002`;
* `RN-DOC-004`;
* `RN-DOC-005`;
* `RN-DOC-006`;
* `RN-DOC-007`;
* `RN-DOC-010` — cuando intervenga un `Documento` cuya identidad deba preservarse independientemente del soporte;
* `RN-DOC-011` — cuando exista `Documento`, evitando convertirlo por sí solo en decisión funcional;
* `RN-DOC-016` — cuando exista `Enlace` como mecanismo de localización;
* `RN-NOR-001`;
* `RN-NOR-002`;
* `RN-NOR-003`;
* `RN-NOR-004`.

La ampliación D14 queda así integrada en la trazabilidad ordinaria de `PRC-013` y no únicamente como apéndice posterior.
---

### 12.5. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-013` deberán interpretarse conforme al siguiente principio:

**la acreditación deberá conservar qué requisito se evaluó, qué evidencia se consideró válida y qué contexto justificó la conclusión, sin convertir Documento, Auditoria, reconocimiento o Normativa en sustitutos del cumplimiento funcional.**

Por tanto:

* Documento no equivale a cumplimiento;
* evidencia no equivale automáticamente a acreditación;
* declaración no sustituye evidencia formal;
* evidencia interna válida no debe provocar documentación externa artificial;
* evidencia externa no implica validez automática;
* validez no equivale a vigencia;
* vigencia no equivale a suficiencia;
* reconocimiento no equivale automáticamente a acreditación;
* Normativa actual no deberá reinterpretar automáticamente hechos históricos;
* evidencia actual no sustituye evidencia utilizada anteriormente;
* Fecha técnica no equivale a Fecha funcional;
* autorización de Usuario no equivale a validez de evidencia;
* y `Auditoria` no sustituye la evidencia funcional necesaria para justificar un requisito satisfecho.

---

## 13. Procesos relacionados

### 13.1. PRC-001 — Gestionar las condiciones de un Titulo

`PRC-001` define, revisa y conserva las condiciones generales aplicables a la obtención de un Titulo.

Dichas condiciones podrán establecer:

* requisitos;
* Prerrequisitos;
* prácticas exigidas;
* Examen;
* requisitos médicos;
* acreditaciones;
* condiciones documentales;
* y demás obligaciones.

Cuando una condición definida por `PRC-001` necesite ser acreditada, `PRC-013` deberá determinar y conservar la evidencia correspondiente.

Deberán mantenerse diferenciados:

**definición del requisito**

→ responsabilidad de `PRC-001`;

**acreditación del requisito**

→ responsabilidad de `PRC-013`;

**cumplimiento individual dentro de un AlumnoActa**

→ responsabilidad del proceso que evalúe dicho contexto.

`PRC-013` no deberá modificar las condiciones generales del Titulo para hacer coincidir un requisito con la evidencia disponible.

---

### 13.2. PRC-002 — Preparar un Acta

Durante la preparación de un Acta podrá resultar necesario comprobar que determinadas condiciones o elementos se encuentran acreditados.

`PRC-002` deberá conservar la responsabilidad sobre:

* preparación del Acta;
* configuración funcional aplicable;
* condiciones del Titulo;
* estructura necesaria;
* y demás decisiones propias de la preparación.

Cuando una de dichas decisiones dependa de evidencia, `PRC-013` podrá proporcionar la acreditación correspondiente.

La existencia de evidencia no deberá crear ni modificar automáticamente la estructura del Acta.

---

### 13.3. PRC-003 — Incorporar un Alumno a un Acta

`PRC-003` podrá necesitar acreditar requisitos antes de permitir una incorporación.

Podrán resultar relevantes:

* identidad;
* Prerrequisitos;
* titulación previa;
* requisito médico;
* antecedentes;
* acreditaciones;
* y demás condiciones.

`PRC-003` deberá determinar qué requisitos son exigibles para la incorporación.

`PRC-013` deberá proporcionar, cuando corresponda:

* evidencia válida;
* vigencia;
* Fecha relevante;
* procedencia;
* y trazabilidad histórica.

Deberán mantenerse diferenciados:

**requisito exigible para la incorporación**

y

**evidencia utilizada para acreditarlo**.

Una acreditación positiva no deberá incorporar automáticamente al Alumno.

---

### 13.4. PRC-004 — Gestionar la realización de una Practica

La realización de una Practica podrá producir hechos internos que posteriormente constituyan evidencia.

Podrán resultar relevantes:

* participación;
* realización;
* Resultado;
* Fechas;
* Instructor;
* Buque;
* u otros hechos.

`PRC-004` deberá conservar la responsabilidad sobre la realización de la Practica.

`PRC-013` podrá utilizar posteriormente dichos hechos como evidencia cuando una regla permita acreditar con ellos otra condición.

No deberá generarse artificialmente un Documento externo cuando el hecho interno válido ya constituya evidencia suficiente, salvo exigencia expresa.

---

### 13.5. PRC-005 — Reconocer antecedentes académicos

`PRC-005` gestiona el reconocimiento funcional de antecedentes académicos.

Un antecedente podrá necesitar evidencia para ser reconocido.

También podrá ocurrir que un antecedente ya reconocido constituya posteriormente evidencia para otro requisito.

Deberán mantenerse diferenciados:

**antecedente**

→ hecho previo;

**evidencia del antecedente**

→ soporte que permite demostrarlo;

**reconocimiento**

→ decisión funcional que permite utilizarlo en otro contexto;

**acreditación posterior**

→ utilización de dicho antecedente o reconocimiento como evidencia de otro requisito.

`PRC-013` no deberá sustituir el proceso de reconocimiento.

Cuando utilice un reconocimiento previo deberá conservarse la trazabilidad suficiente hacia el antecedente correspondiente.

---

### 13.6. PRC-006 — Gestionar la participación en una convocatoria de Examen

La participación en una convocatoria podrá requerir que determinadas condiciones se encuentren previamente acreditadas.

`PRC-006` deberá conservar la responsabilidad sobre:

* convocatoria;
* participación;
* `AlumnoActaConvocatoria`;
* presentación;
* y demás hechos propios del Examen.

Cuando alguna condición necesite evidencia, `PRC-013` deberá proporcionar la acreditación necesaria.

Una acreditación positiva no deberá implicar:

* participación efectiva;
* presentación;
* Resultado;
* ni superación del Examen.

---

### 13.7. PRC-007 — Determinar la situación académica de un AlumnoActa

`PRC-007` podrá necesitar conocer qué requisitos se encuentran satisfechos.

Para ello podrá consumir acreditaciones producidas mediante `PRC-013`.

Deberán mantenerse diferenciados:

**acreditación de un requisito individual**

y

**situación académica final del AlumnoActa**.

`PRC-007` deberá considerar el conjunto de condiciones aplicables.

`PRC-013` no deberá determinar por sí solo la situación académica final.

---

### 13.8. PRC-008 — Trasladar un Alumno entre Actas

Durante un traslado entre Actas podrá resultar necesario determinar si determinadas evidencias o antecedentes pueden utilizarse en el contexto de destino.

`PRC-008` deberá conservar la responsabilidad sobre:

* operación de traslado;
* contexto de origen;
* contexto de destino;
* y consecuencias funcionales del traslado.

`PRC-013` podrá intervenir cuando sea necesario:

* acreditar una condición;
* validar evidencia procedente del origen;
* comprobar vigencia;
* o conservar qué evidencia justificó una decisión.

La existencia de evidencia válida en el origen no deberá implicar automáticamente su aplicabilidad en el destino.

---

### 13.9. PRC-009 — Gestionar un cambio de titulación

Un cambio de titulación podrá obligar a evaluar requisitos distintos de los existentes en el contexto anterior.

`PRC-009` deberá determinar las consecuencias del cambio.

`PRC-013` podrá acreditar requisitos del nuevo contexto mediante:

* evidencia ya existente;
* reconocimiento;
* antecedente;
* Documento;
* evidencia externa;
* u otro mecanismo válido.

Una acreditación utilizada en la titulación anterior no deberá reutilizarse automáticamente cuando el nuevo requisito o contexto sea diferente.

---

### 13.10. PRC-011 — Asignar recursos a una actividad

`PRC-011` puede necesitar acreditación de condiciones necesarias para asignar un Recurso.

Podrán requerir evidencia:

* capacitación;
* habilitación;
* autorización;
* certificación;
* inspección;
* Documento;
* mantenimiento;
* u otras condiciones.

`PRC-011` deberá conservar la responsabilidad sobre:

* adecuación;
* disponibilidad;
* compatibilidad;
* periodo de compromiso;
* y asignación.

`PRC-013` deberá limitarse a acreditar la condición que necesite evidencia.

Por tanto:

**acreditación válida**

no equivale a

**Recurso asignable**.

Un Recurso podrá disponer de una acreditación válida y no resultar disponible, adecuado o compatible.

---

### 13.11. PRC-012 — Gestionar un Desplazamiento

`PRC-012` podrá necesitar comprobar condiciones acreditables relativas a:

* conductor;
* Vehiculo;
* Remolque;
* Buque;
* autorización;
* seguro;
* inspección;
* certificación;
* documentación;
* u otras condiciones.

`PRC-013` deberá proporcionar la acreditación correspondiente cuando resulte necesaria.

`PRC-012` deberá conservar la responsabilidad sobre:

* origen;
* destino;
* traslado;
* Personas;
* funciones;
* recursos;
* combinación utilizada;
* Fechas;
* incidencias;
* y resultado efectivo.

Una acreditación válida no deberá implicar que el Desplazamiento resulte completamente realizable.

---

### 13.12. PRC-014 — Gestionar una comunicación

`PRC-013` podrá generar necesidades de comunicación relacionadas con:

* solicitud de evidencia;
* aportación pendiente;
* subsanación;
* rechazo;
* acreditación positiva;
* pérdida de vigencia;
* caducidad;
* renovación;
* o cualquier otro cambio relevante.

`PRC-013` deberá identificar:

* hecho que origina la necesidad;
* evidencia o requisito afectado;
* y contexto funcional.

`PRC-014` deberá gestionar:

* Notificacion;
* destinatarios;
* canal;
* programación;
* envío;
* Resultado;
* reintentos;
* y trazabilidad de la comunicación.

Deberán mantenerse diferenciados:

**acreditación**

y

**comunicación sobre la acreditación**.

El fallo de una comunicación no deberá modificar automáticamente el Resultado funcional de `PRC-013`.

---

### 13.13. PRC-016 — Gestionar asignaciones de seguridad

Cuando aportar, validar, rechazar, modificar o consultar evidencia constituya una operación protegida deberá aplicarse el contexto de seguridad correspondiente.

`PRC-016` deberá conservar la responsabilidad sobre:

* `UsuarioRol`;
* `PermisoRol`;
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

La autorización técnica y la validez funcional deberán mantenerse diferenciadas.

---

### 13.14. PRC-017 — Cerrar un Acta

El cierre de un Acta podrá depender de que determinadas condiciones se encuentren satisfechas y correctamente acreditadas.

`PRC-017` podrá utilizar información procedente de `PRC-013` para determinar:

* requisitos acreditados;
* evidencias pendientes;
* condiciones no acreditadas;
* vigencias;
* y demás información relevante.

`PRC-017` deberá conservar la responsabilidad sobre la decisión de cierre.

`PRC-013` no deberá cerrar el Acta.

Una acreditación positiva de un requisito individual tampoco deberá implicar automáticamente que el Acta pueda cerrarse.

---

### 13.15. Relación entre procesos

Las relaciones de `PRC-013` con los demás procesos deberán interpretarse conforme al siguiente principio:

**PRC-013 constituye un proceso transversal que proporciona acreditaciones basadas en evidencia a otros procesos, sin absorber la definición del requisito ni la consecuencia funcional que cada proceso asociado deba adoptar.**

Deberán mantenerse especialmente diferenciados:

* definición del requisito y acreditación;
* antecedente y evidencia;
* reconocimiento y acreditación;
* evidencia y cumplimiento;
* acreditación individual y situación académica;
* acreditación y asignación de Recurso;
* acreditación y Desplazamiento;
* acreditación y comunicación;
* validación funcional y autorización de seguridad;
* acreditación y cierre de Acta.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

Toda acreditación funcionalmente relevante deberá conservar información suficiente para poder interpretar posteriormente:

* qué requisito se evaluó;
* qué sujeto u objeto debía satisfacerlo;
* qué evidencia estaba disponible;
* qué evidencia fue utilizada;
* qué comprobaciones resultaron necesarias;
* qué Fecha se consideró;
* qué Normativa resultaba aplicable cuando correspondiera;
* qué Resultado se obtuvo;
* y qué decisión posterior utilizó dicha acreditación cuando resulte relevante.

La trazabilidad deberá pertenecer a los conceptos funcionales del dominio.

No deberá depender exclusivamente de `Auditoria`.

---

### 14.2. Identidad del requisito

Deberá poder determinarse qué requisito o hecho fue objeto de acreditación.

Los cambios posteriores en:

* Titulo;
* Normativa;
* Configuracion;
* Prerrequisitos;
* reglas generales;
* o demás fuentes

no deberán modificar automáticamente qué condición se evaluó históricamente.

Cuando resulte necesario deberá conservarse contexto suficiente para interpretar dicha condición.

---

### 14.3. Sujeto u objeto acreditado

Deberá poder determinarse sobre quién o qué recayó la acreditación.

Podrá corresponder a:

* Persona;
* Alumno;
* Instructor;
* `AlumnoActa`;
* Recurso;
* Buque;
* Vehiculo;
* Remolque;
* antecedente;
* actividad;
* u otro concepto.

Los cambios posteriores sobre dicho elemento no deberán modificar automáticamente el sujeto u objeto histórico de la acreditación.

---

### 14.4. Evidencia disponible y evidencia utilizada

Deberán mantenerse diferenciadas:

**evidencias existentes en el momento de la evaluación**

y

**evidencia efectivamente utilizada para justificar el Resultado**.

Una evidencia disponible podrá no utilizarse.

La existencia de varias evidencias no deberá impedir determinar cuál o cuáles sustentaron realmente la acreditación.

---

### 14.5. Evidencia interna

Cuando se utilice un hecho interno como evidencia deberá conservarse la relación suficiente con el hecho de origen.

Podrá resultar necesario conocer:

* Resultado;
* Practica;
* Titulo;
* antecedente;
* reconocimiento;
* u otro hecho

que justificó la acreditación.

No deberá generarse una copia documental artificial únicamente para conservar trazabilidad si la relación con el hecho interno resulta suficiente.

---

### 14.6. Evidencia externa

Cuando se utilice evidencia externa deberá poder reconstruirse, cuando sea necesario:

* Documento;
* fuente;
* organismo;
* referencia;
* titular;
* Fecha;
* vigencia;
* y demás contexto.

La modificación posterior de la fuente externa no deberá impedir interpretar qué evidencia fue utilizada originalmente.

---

### 14.7. Documento

Cuando un Documento haya sido utilizado como evidencia deberá poder determinarse:

* qué Documento era;
* a quién o a qué correspondía;
* qué requisito pretendía acreditar;
* qué versión o soporte resultaba aplicable cuando ello sea necesario;
* qué vigencia poseía;
* y por qué fue considerado válido.

La sustitución posterior no deberá ocultar el Documento utilizado históricamente.

---

### 14.8. Evidencia sustituida o renovada

Cuando una evidencia sea:

* renovada;
* sustituida;
* corregida;
* actualizada;
* o reemplazada,

deberán poder mantenerse diferenciados los hechos anteriores y posteriores.

La nueva evidencia podrá utilizarse en nuevas acreditaciones.

No deberá convertirse retroactivamente en la evidencia que justificó una decisión anterior.

---

### 14.9. Vigencia

Cuando la acreditación dependa de vigencia deberá poder determinarse:

* periodo aplicable;
* Fecha funcional exigible;
* y conclusión obtenida respecto de dicho momento.

Una evidencia actualmente caducada podrá haber sido válida históricamente.

Una evidencia actualmente vigente podrá no haber sido válida todavía en una Fecha anterior.

---

### 14.10. Fechas funcionales

Las Fechas relevantes deberán conservarse mediante `Fecha`.

Podrán incluir:

* emisión;
* aportación;
* inicio de vigencia;
* caducidad;
* comprobación;
* acreditación;
* rechazo;
* renovación;
* sustitución;
* invalidación;
* u otros hechos.

Deberá poder existir multiplicidad histórica, incluso varias Fechas del mismo `Tipo`, cuando correspondan a hechos distintos.

La incorporación de una nueva Fecha no deberá sobrescribir automáticamente las anteriores.

---

### 14.11. Normativa

Cuando la acreditación dependa de Normativa deberá poder determinarse qué disposición resultaba aplicable en el contexto correspondiente.

La modificación posterior de Normativa no deberá reinterpretar automáticamente:

* evidencia utilizada;
* validez;
* vigencia;
* acreditación;
* ni decisiones ya producidas.

La Normativa actual no deberá utilizarse como única fuente para reconstruir una acreditación histórica cuando el contexto anterior fuera diferente.

---

### 14.12. Reconocimiento

Cuando una acreditación utilice un reconocimiento previo deberá conservarse la relación necesaria con:

* reconocimiento;
* antecedente;
* y evidencia que justificó dicho reconocimiento cuando corresponda.

No deberá quedar únicamente la conclusión derivada sin poder interpretar su procedencia cuando esta resulte funcionalmente relevante.

---

### 14.13. Resultado de acreditación

Deberá poder conocerse qué Resultado se obtuvo.

Podrá corresponder a:

* acreditado;
* no acreditado;
* pendiente;
* evidencia insuficiente;
* evidencia no aplicable;
* evidencia no válida;
* evidencia no vigente;
* imposibilidad de determinar;
* u otro Resultado admitido.

El Estado actual de una evidencia o expediente no deberá utilizarse como sustituto del Resultado histórico.

---

### 14.14. Resultados sucesivos

Un mismo requisito y contexto podrán ser evaluados más de una vez cuando cambie la evidencia o las condiciones.

Podrá existir, por ejemplo:

* primera evaluación pendiente;
* segunda evaluación negativa;
* aportación de nueva evidencia;
* acreditación positiva posterior.

Estas conclusiones no deberán sobrescribirse automáticamente cuando resulten relevantes para el histórico.

---

### 14.15. Acreditación negativa

Cuando exista una conclusión expresa de no acreditación deberá poder distinguirse de:

* ausencia de evaluación;
* falta de evidencia;
* situación pendiente;
* e imposibilidad de determinar.

Si posteriormente se aporta nueva evidencia y el requisito queda acreditado, la conclusión anterior podrá conservar relevancia histórica.

---

### 14.16. Proceso asociado

Cuando resulte necesario deberá poder determinarse qué proceso utilizó o solicitó la acreditación.

La evolución posterior de dicho proceso no deberá modificar automáticamente:

* requisito evaluado;
* evidencia utilizada;
* ni Resultado producido por `PRC-013`.

---

### 14.17. Decisión posterior

Cuando una acreditación haya justificado una decisión posterior y dicha relación resulte relevante deberá poder conservarse suficiente información para interpretarla.

Por ejemplo:

**evidencia**

→

**acreditación**

→

**cumplimiento de requisito**

→

**decisión del proceso asociado**.

La relación no deberá implicar que `PRC-013` sea responsable de la decisión final.

---

### 14.18. Configuracion

Cuando valores de Configuracion hayan influido materialmente en la evaluación deberá conservarse, cuando resulte necesario, contexto suficiente para interpretar qué valores resultaban efectivos.

Los cambios posteriores no deberán modificar automáticamente acreditaciones históricas.

No será necesario duplicar íntegramente toda la Configuracion cuando una referencia o materialización suficiente permita reconstruir el contexto.

---

### 14.19. Seguridad

Los cambios posteriores de:

* Usuario;
* Rol;
* Permiso;
* `UsuarioRol`;
* `PermisoRol`;
* ámbito;
* o autorización

no deberán modificar automáticamente la validez funcional de una acreditación histórica.

Deberán mantenerse diferenciados:

**quién podía realizar la operación**

y

**por qué el requisito fue considerado acreditado**.

---

### 14.20. Comunicaciones

Las comunicaciones relacionadas con una acreditación deberán conservar su propio histórico cuando corresponda.

Una comunicación de:

* solicitud;
* rechazo;
* subsanación;
* caducidad;
* o acreditación

no deberá convertirse en sustituto del Resultado funcional.

De igual forma, un fallo de comunicación no deberá alterar automáticamente la acreditación.

---

### 14.21. Auditoria

Las acciones relevantes podrán registrarse mediante `Auditoria`.

Podrá resultar necesario conocer:

* qué acción se realizó;
* cuándo;
* sobre qué elemento;
* cuál fue su origen;
* y qué Usuario intervino cuando exista.

Sin embargo:

**Auditoria no sustituye evidencia funcional.**

La existencia de un registro técnico indicando que una acción se realizó no deberá utilizarse por sí sola para justificar que un requisito se encontraba satisfecho.

---

### 14.22. Principio de trazabilidad

La trazabilidad de `PRC-013` deberá interpretarse conforme al siguiente principio:

**toda acreditación deberá permitir reconstruir el vínculo entre requisito, contexto, evidencia utilizada y Resultado, conservando el significado histórico aunque posteriormente cambien la evidencia, su vigencia, la Normativa, Configuracion o cualquier otra condición relacionada.**

Por tanto:

* evidencia actual no equivale necesariamente a evidencia histórica;
* Documento actual no sustituye Documento utilizado anteriormente;
* vigencia actual no sustituye vigencia en la Fecha exigible;
* Normativa actual no sustituye contexto normativo histórico;
* Resultado actual no elimina Resultados anteriores;
* autorización actual no demuestra autorización histórica;
* y `Auditoria` no sustituye la evidencia funcional.

---

## 15. Resultado consolidado del proceso

### 15.1. Recorrido funcional consolidado

`PRC-013` puede representarse inicialmente mediante el siguiente recorrido:

`identificar requisito o hecho acreditable`

→

`identificar proceso asociado`

→

`identificar sujeto u objeto`

→

`determinar si necesita acreditación formal`

→

`determinar evidencias admisibles`

→

`buscar evidencia interna existente`

→

`determinar si se necesita evidencia externa`

→

`obtener o incorporar evidencia cuando corresponda`

→

`identificar procedencia`

→

`relacionar evidencia con requisito y contexto`

→

`determinar Fecha funcional relevante`

→

`determinar Normativa aplicable cuando corresponda`

→

`comprobar validez`

→

`comprobar vigencia`

→

`comprobar aplicabilidad`

→

`comprobar suficiencia`

→

`resolver evidencias complementarias o contradictorias cuando sea necesario`

→

`determinar Resultado de acreditación`

→

`conservar evidencia utilizada`

→

`proporcionar Resultado al proceso asociado`

→

`conservar histórico funcional`.

---

### 15.2. Resultado funcional

El resultado de `PRC-013` constituye:

**una conclusión funcional respecto de si un requisito o hecho se encuentra acreditado mediante evidencia válida, aplicable, vigente cuando corresponda y suficiente dentro de un contexto determinado.**

Dicho Resultado deberá permitir conocer, cuando sea relevante:

* qué requisito se evaluó;
* quién o qué debía satisfacerlo;
* qué evidencia se utilizó;
* qué procedencia tenía;
* qué Fecha se consideró;
* qué vigencia resultaba aplicable;
* qué Normativa se utilizó cuando correspondía;
* y qué conclusión se obtuvo.

---

### 15.3. Resultado positivo

Cuando el requisito quede acreditado deberá poder conservarse la relación entre:

* requisito;
* evidencia;
* contexto;
* y Resultado.

La acreditación positiva deberá quedar disponible para el proceso asociado.

No deberá ejecutar automáticamente la consecuencia correspondiente a dicho proceso.

---

### 15.4. Resultado negativo

Cuando exista información suficiente para determinar que la evidencia no acredita el requisito deberá poder conservarse la conclusión negativa.

Deberá mantenerse diferenciada de:

* pendiente;
* falta de evaluación;
* falta de evidencia;
* e imposibilidad de determinar.

---

### 15.5. Resultado pendiente

Cuando todavía falte información necesaria deberá poder conservarse la situación pendiente.

Podrán encontrarse pendientes:

* Documento;
* evidencia;
* validación;
* vigencia;
* reconocimiento;
* Normativa;
* Fecha;
* o cualquier otra condición.

Pendiente no deberá interpretarse automáticamente como no acreditado.

---

### 15.6. Posibles consecuencias

`PRC-013` podrá producir:

* requisito acreditado;
* requisito no acreditado;
* acreditación pendiente;
* evidencia insuficiente;
* evidencia no válida;
* evidencia no aplicable;
* evidencia no vigente;
* necesidad de evidencia complementaria;
* necesidad de evidencia externa;
* necesidad de reconocimiento;
* necesidad de subsanación;
* necesidad de renovación;
* necesidad de comunicación;
* o imposibilidad de determinar.

---

### 15.7. Hechos que no produce por sí mismo

`PRC-013` no constituye por sí mismo:

* definición de requisito;
* modificación de Titulo;
* incorporación de Alumno;
* reconocimiento de antecedente;
* situación académica final;
* realización de Practica;
* participación en Examen;
* asignación de Recurso;
* realización de Desplazamiento;
* autorización de seguridad;
* comunicación realizada;
* emisión de Titulo;
* ni cierre de Acta.

---

### 15.8. Principio de resultado consolidado

El resultado consolidado de `PRC-013` deberá interpretarse conforme al siguiente principio:

**el proceso determina y conserva si una evidencia permite acreditar un requisito dentro de un contexto concreto, preservando qué evidencia justificó la conclusión y dejando al proceso asociado la responsabilidad sobre la consecuencia funcional posterior.**

Por tanto:

* evidencia no equivale a Resultado;
* Documento no equivale a cumplimiento;
* información declarada no equivale a acreditación;
* validez no equivale a vigencia;
* vigencia no equivale a suficiencia;
* acreditación no equivale a decisión final;
* evidencia nueva no sustituye automáticamente evidencia histórica;
* y `Auditoria` no sustituye la evidencia funcional.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-001 — Gestionar las condiciones de un Titulo`.
* `PRC-002 — Preparar un Acta`.
* `PRC-003 — Incorporar un Alumno a un Acta`.
* `PRC-004 — Gestionar la realización de una Practica`.
* `PRC-005 — Reconocer antecedentes académicos`.
* `PRC-006 — Gestionar la participación en una convocatoria de Examen`.
* `PRC-007 — Determinar la situación académica de un AlumnoActa`.
* `PRC-008 — Trasladar un Alumno entre Actas`.
* `PRC-009 — Gestionar un cambio de titulación`.
* `PRC-011 — Asignar recursos a una actividad`.
* `PRC-012 — Gestionar un Desplazamiento`.
* `PRC-014 — Gestionar una comunicación`.
* `PRC-016 — Gestionar asignaciones de seguridad`.
* `PRC-017 — Cerrar un Acta`.

---

### 16.2. Dominio

* `DOM-000 — Mapa del dominio`.
* `DOM-001 — Glosario del dominio`.
* `DOM-002 — Reglas de negocio del dominio`.
* `DOM-003 — Modelo conceptual del dominio`.

---

### 16.3. Requisitos funcionales

* `RF-000 — Marco y catálogo de requisitos funcionales`.
* `RF-DOC-001 — Conservar el Documento necesario y su soporte`.
* `RF-DOC-002 — Relacionar y validar un Documento en su contexto funcional`.
* `RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito`.
* `RF-DOC-004 — Validar la vigencia de una acreditación documental`.
* `RF-DOC-005 — Identificar y relacionar un Documento oficial`.
* `RF-DOC-006 — Conservar la evidencia utilizada para justificar un cumplimiento histórico`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas`.
* `RF-NOR-001 — Determinar la Normativa aplicable`.
* `RF-NOR-002 — Conservar el contexto normativo histórico`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.
* `RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos`.

La trazabilidad funcional directa de `PRC-013` queda establecida en la sección 11.

Los requisitos contextuales relacionados se encuentran igualmente documentados en dicha sección y no forman parte del recuento de requisitos funcionales directos.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-013` quedan establecidas en la sección 12.

---

## 17. Normalización conceptual D14 — Acreditacion y evidencia utilizada

Las referencias de este proceso a la acreditación funcional deberán interpretarse mediante el concepto canónico `Acreditacion` definido en el dominio.

`Acreditacion` representa la comprobación contextual e histórica mediante la que se determina si las evidencias disponibles resultan válidas, aplicables, vigentes cuando corresponda y suficientes para justificar la condición evaluada. Su resultado se clasifica mediante `Tipo` y sus momentos funcionales se conservan mediante `Fecha` cuando corresponda.

Cuando una acreditación utilice evidencias concretas, cada participación deberá conservarse mediante `AcreditacionEvidencia`. Una `Acreditacion` podrá disponer de cero o múltiples `AcreditacionEvidencia`; la ausencia de evidencias será válida cuando la comprobación permanezca pendiente, indeterminada o no pueda concluir positivamente por falta de soporte suficiente.

Cada `AcreditacionEvidencia` conservará exactamente la evidencia utilizada y la función desempeñada dentro de esa acreditación. La evidencia podrá proceder de conceptos heterogéneos del dominio; este proceso no crea una superclase genérica `Evidencia`.

La existencia de una `Acreditacion` no generará automáticamente `CumplimientoRequisito`. Cuando el proceso asociado utilice una acreditación como fundamento deberá conservar la trazabilidad necesaria sin confundir la comprobación con la decisión funcional resultante.

`Reconocimiento` continuará siendo una decisión funcional diferente de `Acreditacion`. La acreditación de un antecedente, su reconocimiento en un contexto de destino y el eventual `CumplimientoRequisito` derivado deberán permanecer reconstruibles como hechos distintos.

Cuando la evidencia utilizada sea un `Documento`, su renovación, sustitución, pérdida de vigencia o pérdida posterior de acceso al soporte no deberá reescribir la `Acreditacion` histórica. La relación mediante `AcreditacionEvidencia` deberá permitir determinar qué identidad documental fue efectivamente utilizada.

Los `Enlace` que permitan localizar soportes documentales o recursos externos no sustituyen al `Documento` ni a la evidencia funcional. La pérdida o modificación técnica de una ruta o URL no deberá alterar por sí sola el resultado histórico de una acreditación correctamente conservada.

**Reglas relacionadas:** `RN-DOC-003`, `RN-DOC-006`, `RN-DOC-008`, `RN-DOC-010`, `RN-DOC-011`, `RN-DOC-012`, `RN-DOC-013`, `RN-DOC-014`, `RN-DOC-015`, `RN-DOC-016`.

**Requisitos relacionados:** `RF-DOC-003`, `RF-DOC-004`, `RF-DOC-006`, `RF-DOC-007`, `RF-DOC-008`, `RF-DOC-009`, `RF-DOC-010`, `RF-DOC-011`, `RF-DOC-012`.

---


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.
