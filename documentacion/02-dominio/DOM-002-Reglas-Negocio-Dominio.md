# DOM-002 — Reglas de negocio del dominio

| Campo                       | Valor                                                                                                                                                                                                                                                                                                                                           |
|-----------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Reglas de negocio del dominio                                                                                                                                                                                                                                                                                                                   |
| **Identificador**           | DOM-002                                                                                                                                                                                                                                                                                                                                         |
| **Versión** | 1.2 |
| **Estado** | En revisión |
| **Autor**                   | Miguel Ángel Pastora Pereila                                                                                                                                                                                                                                                                                                                    |
| **Fecha de creación**       | 2026-08-10                                                                                                                                                                                                                                                                                                                                      |
| **Última revisión** | 2026-11-19 |
| **Descripción**             | Define, organiza e identifica las reglas de negocio que gobiernan el dominio funcional del sistema de gestión de formación y titulaciones náuticas.                                                                                                                                                                                                                                        |
| **Documentos relacionados** | [DOM-000 — Mapa del dominio](DOM-000-Mapa-Dominio.md) · [DOM-001 — Glosario del dominio](DOM-001-Glosario-Dominio.md) · [DOM-003 — Modelo conceptual del dominio](DOM-003-Modelo-Conceptual-Dominio.md) · [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md) |
| **Dependencias**            | DOM-000, DOM-001, DOM-003, ARQ-000                                                                                                                                                                                                                                                                                                              |
| **Palabras clave**          | dominio, reglas de negocio, restricciones, requisitos, normativa, trazabilidad, Acta, Título, AlumnoActa                                                                                                                                                                                                                                        |




---

## Índice

1. [Propósito](#1-propósito)
2. [Alcance](#2-alcance)
3. [Concepto de regla de negocio](#3-concepto-de-regla-de-negocio)
    - [3.1. Definición](#31-definición)
    - [3.2. Qué debe considerarse regla de negocio](#32-qué-debe-considerarse-regla-de-negocio)
    - [3.3. Qué no debe considerarse regla de negocio](#33-qué-no-debe-considerarse-regla-de-negocio)
    - [3.4. Relación con normativa, Configuracion y diseño](#34-relación-con-normativa-configuracion-y-diseño)
4. [Clasificación e identificación](#4-clasificación-e-identificación)
    - [4.1. Identificación de las reglas](#41-identificación-de-las-reglas)
    - [4.2. Áreas del dominio](#42-áreas-del-dominio)
    - [4.3. Estructura de una regla](#43-estructura-de-una-regla)
    - [4.4. Situación documental de una regla](#44-situación-documental-de-una-regla)
    - [4.5. Dependencias entre reglas](#45-dependencias-entre-reglas)
5. [Reglas de negocio](#5-reglas-de-negocio)
    - [5.1. Títulos y condiciones de obtención](#51-títulos-y-condiciones-de-obtención)
    - [5.2. Actas](#52-actas)
    - [5.3. Alumnos y AlumnoActa](#53-alumnos-y-alumnoacta)
    - [5.4. Instructores](#54-instructores)
    - [5.5. Prácticas](#55-prácticas)
    - [5.6. Evaluación y exámenes](#56-evaluación-y-exámenes)
    - [5.7. Normativa y requisitos](#57-normativa-y-requisitos)
    - [5.8. Empresa y organización](#58-empresa-y-organización)
    - [5.9. Centros y lugares](#59-centros-y-lugares)
    - [5.10. Recursos, Buques y logística](#510-recursos-buques-y-logística)
    - [5.11. Calendario y planificación](#511-calendario-y-planificación)
    - [5.12. Documento y documentación](#512-documento-y-documentación)
    - [5.13. Notificaciones y comunicaciones](#513-notificaciones-y-comunicaciones)
    - [5.14. Economía](#514-economía)
    - [5.15. Configuracion y clasificación](#515-configuracion-y-clasificación)
    - [5.16. Seguridad y autorización](#516-seguridad-y-autorización)
    - [5.17. Auditoría, histórico funcional y trazabilidad](#517-auditoría-histórico-funcional-y-trazabilidad)
    - [5.18. Formación teórica](#518-formación-teórica)
    - [5.19. Datos de contacto](#519-datos-de-contacto)
    - [5.20. Personas e identidad personal](#520-personas-e-identidad-personal)
6. [Excepciones y variaciones](#6-excepciones-y-variaciones)
7. [Trazabilidad](#7-trazabilidad)
8. [Incorporación y modificación de reglas](#8-incorporación-y-modificación-de-reglas)
9. [Identificadores retirados](#9-identificadores-retirados)

---

## 1. Propósito

Este documento define y organiza las reglas de negocio que gobiernan el dominio FAVM.

Su finalidad es expresar de forma explícita las condiciones, restricciones, obligaciones, decisiones y comportamientos que deben respetarse en los procesos del dominio, con independencia de la solución técnica utilizada para implementarlos.

`DOM-002` deberá servir como referencia para:

* requisitos;
* casos de uso;
* procesos;
* diseño UML;
* modelos de datos;
* validaciones;
* implementación futura;
* pruebas;
* y mantenimiento del sistema.

Las reglas aquí recogidas deberán interpretarse utilizando:

* la visión funcional de `DOM-000 — Mapa del dominio`;
* los términos canónicos establecidos en `DOM-001 — Glosario del dominio`;
* y las relaciones, responsabilidades y cardinalidades conceptuales consolidadas en `[DOM-003 — Modelo conceptual del dominio](DOM-003-Modelo-Conceptual-Dominio.md)`.

`DOM-002` deberá expresar las reglas funcionales sin redefinir innecesariamente el significado de los conceptos, las relaciones ni las cardinalidades cuya responsabilidad documental corresponda a `DOM-001` o `DOM-003`.

Cuando una regla necesite mencionar una relación o cardinalidad para expresar una restricción funcional, deberá hacerlo únicamente con el detalle necesario y mantenerse coherente con la fuente documental responsable.

Este documento no sustituye a la normativa oficial aplicable ni pretende reproducirla íntegramente.

Su función es expresar las reglas que el dominio FAVM necesita conocer, aplicar o conservar para desarrollar correctamente su actividad.

---

## 2. Alcance

`DOM-002` recoge reglas de negocio relacionadas con los conceptos y procesos pertenecientes al dominio FAVM.

Podrá contener reglas relativas, entre otros ámbitos, a:

* Títulos;
* Actas;
* Alumnos y AlumnoActa;
* AlumnoActaTraslado;
* titulaciones previas;
* requisito y prerrequisito;
* Practica;
* TituloPractica;
* ActaPractica;
* AlumnoActaPractica;
* formación;
* exámenes y evaluaciones;
* TituloExamenModulo;
* TituloExamenMateria;
* TituloConvocatoriaExamen;
* AlumnoActaConvocatoria;
* Resultado;
* Normativa;
* Empresa y Centro;
* Instructor;
* recursos;
* Buque;
* BuqueBase;
* Vehiculo;
* Remolque;
* Desplazamiento;
* LugarPractica;
* LugarExamen;
* Fecha;
* EventoCalendario;
* Documento;
* PreferenciaComunicacion;
* Notificacion;
* NotificacionDestinatario;
* PlantillaNotificacion;
* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* ApunteCausante;
* Configuracion;
* Tipo;
* Usuario;
* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* Auditoria;
* histórico funcional;
* y trazabilidad.

Las reglas deberán expresar el comportamiento funcional necesario sin imponer, salvo que resulte imprescindible para comprender la propia regla:

* clases;
* tablas;
* columnas;
* claves;
* índices;
* servicios;
* controladores;
* interfaces;
* algoritmos;
* tecnologías;
* frameworks;
* ni otros mecanismos concretos de implementación.

Una regla de negocio podrá influir sobre uno o varios de esos elementos técnicos, pero su representación técnica no forma parte de la regla.

---

## 3. Concepto de regla de negocio

### 3.1. Definición

Una **regla de negocio** es una condición, restricción, obligación, decisión o principio funcional que debe cumplirse para que un hecho, proceso o estado del dominio sea considerado válido.

Las reglas de negocio podrán proceder de:

* normativa oficial;
* características propias de una titulación;
* decisiones organizativas permitidas;
* necesidades funcionales del dominio;
* relaciones entre conceptos;
* condiciones temporales;
* requisitos académicos;
* condiciones administrativas;
* o decisiones consolidadas del proyecto.

Una regla deberá expresar, siempre que sea posible, **qué debe cumplirse**, evitando determinar anticipadamente **cómo deberá implementarse**.

### 3.2. Qué debe considerarse regla de negocio

Podrá considerarse regla de negocio una afirmación que determine, entre otros aspectos:

* qué condiciones deben cumplirse;
* qué acciones están permitidas o prohibidas;
* cuándo puede realizarse una operación;
* qué información debe conservarse;
* qué relación debe existir entre determinados conceptos;
* qué condiciones deben comprobarse;
* qué consecuencias funcionales produce un hecho;
* qué información histórica no puede perderse;
* qué mínimos deben respetarse;
* qué excepciones son admisibles;
* o qué comportamiento debe mantenerse ante determinados cambios.

Una regla podrá afectar a un único concepto o relacionar varios elementos del dominio.

### 3.3. Qué no debe considerarse regla de negocio

No deberán registrarse como reglas de negocio aquellas decisiones que pertenezcan exclusivamente a:

* nomenclatura;
* estructura de código;
* lenguaje de programación;
* framework;
* persistencia;
* interfaz gráfica;
* protocolo de comunicación;
* arquitectura técnica;
* optimización;
* despliegue;
* o cualquier otra decisión puramente tecnológica.

Por ejemplo, que un requisito deba comprobarse antes de completar una determinada operación puede constituir una regla de negocio.

En cambio, decidir si dicha comprobación se implementará mediante un método, servicio, restricción de base de datos o cualquier otro mecanismo técnico pertenece al diseño o implementación.

### 3.4. Relación con normativa, Configuracion y diseño

Las reglas de negocio podrán tener distintos orígenes y grados de variabilidad.

Una regla derivada de Normativa deberá respetar:

* su ámbito de aplicación;
* su vigencia;
* las condiciones establecidas por la disposición correspondiente;
* y las variaciones territoriales o administrativas que resulten aplicables.

Las decisiones organizativas podrán establecer condiciones adicionales cuando estén permitidas, pero no deberán rebajar requisitos mínimos obligatorios establecidos por la Normativa.

`Configuracion` podrá determinar valores u opciones funcionales variables únicamente en aquellos aspectos cuya variación esté permitida por las reglas de negocio y la Normativa aplicable.

La existencia de `Configuracion` no convierte una regla obligatoria en opcional ni permite modificar condiciones que el dominio o la Normativa establezcan como invariables.

La existencia de una regla de negocio no determina por sí misma su representación técnica.

Una misma regla podrá afectar a requisitos, casos de uso, clases, datos, validaciones, procesos y pruebas sin que ninguno de esos elementos constituya por sí solo la definición de la regla.

Las decisiones sobre clases, relaciones técnicas, persistencia, restricciones físicas, servicios o mecanismos de implementación deberán documentarse en las fuentes responsables correspondientes.

---

## 4. Clasificación e identificación

### 4.1. Identificación de las reglas

Cada regla de negocio dispondrá de un identificador estable con la siguiente estructura:

`RN-<AREA>-<NNN>`

donde:

* `RN` identifica una regla de negocio;
* `<AREA>` identifica el área principal del dominio a la que pertenece;
* `<NNN>` es un número secuencial de tres cifras dentro del área.

Ejemplos:

`RN-ACT-001`  
`RN-TIT-003`  
`RN-PRA-008`

La inserción ya existente RN-ECO-002A conserva su identificador estable y no provoca renumeración de reglas posteriores. Es una excepción documentada de la serie existente, no una pauta para asignar sufijos nuevos de forma automática.

El identificador deberá permanecer estable durante la vida de la regla.

La modificación del texto de una regla no deberá provocar automáticamente un cambio de identificador.

Un identificador retirado no deberá reutilizarse posteriormente para una regla diferente.

### 4.2. Áreas del dominio

Inicialmente se utilizarán las siguientes áreas:

| Código | Área                                          |
|--------|-----------------------------------------------|
| `TIT`  | Títulos y condiciones de obtención            |
| `ACT`  | Actas                                         |
| `ALU`  | Alumnos y AlumnoActa                          |
| `INS`  | Instructores                                  |
| `FOR` | Formación teórica |
| `PRA`  | Prácticas                                     |
| `EVA`  | Evaluación y exámenes                         |
| `NOR`  | Normativa y requisitos                        |
| `ORG`  | Empresa y organización                        |
| `CEN`  | Centros y lugares                             |
| `REC`  | Recursos, Buques y logística                  |
| `CAL`  | Calendario y planificación                    |
| `DOC`  | Documento y documentación                     |
| `NOT`  | Notificaciones y comunicaciones               |
| `ECO`  | Economía                                      |
| `CFG`  | Configuracion y clasificación                 |
| `SEG`  | Seguridad y autorización                      |
| `AUD`  | Auditoría, histórico funcional y trazabilidad |
| `CON`  | Datos de contacto                              |
| `PER` | Personas e identidad personal |

Los códigos de área utilizados dentro de los identificadores `RN-*` constituyen únicamente una clasificación interna de las reglas de negocio.

No constituyen familias documentales independientes ni determinan por sí mismos la estructura física de carpetas del proyecto.

Por tanto, identificadores como `RN-CFG-*`, `RN-SEG-*` o `RN-AUD-*` pertenecen todos a la familia documental `RN`.

La pertenencia de una regla a un área no impide que afecte a conceptos pertenecientes a otras áreas.

Cada regla deberá ubicarse en el área que mejor represente su finalidad principal.

No deberán duplicarse reglas únicamente porque afecten a varias áreas.

### 4.3. Estructura de una regla

Cada regla se documentará, como mínimo, mediante:

* identificador;
* nombre;
* enunciado;
* y conceptos relacionados.

Cuando resulte necesario podrán añadirse:

* origen;
* justificación;
* ámbito de aplicación;
* condiciones;
* excepciones;
* reglas relacionadas;
* referencias normativas;
* observaciones;
* o información de trazabilidad.

La estructura base será:

#### RN-<AREA>-<NNN> — Nombre de la regla

**Enunciado:** descripción precisa de la condición, restricción u obligación.

**Conceptos relacionados:** términos canónicos o conceptos del dominio afectados por la regla.

Cuando proceda:

**Origen:** procedencia funcional, normativa u organizativa de la regla.

**Justificación:** motivo funcional por el que la regla resulta necesaria cuando requiera explicación adicional.

**Condiciones:** circunstancias necesarias para su aplicación.

**Excepciones:** situaciones en las que la regla no resulta aplicable o admite un comportamiento diferente.

**Relacionada con:** identificadores de otras reglas relacionadas.

**Referencia normativa:** disposición o referencia que justifica la regla cuando corresponda.

**Observaciones:** información adicional necesaria para interpretarla correctamente.

No deberán añadirse campos vacíos únicamente para mantener una plantilla rígida.

### 4.4. Situación documental de una regla

Las reglas podrán encontrarse, según su evolución documental, en situaciones como:

* propuesta;
* vigente;
* en revisión;
* sustituida;
* o retirada.

La situación documental de una regla no constituye el concepto funcional `Estado` definido por `DOM-001` y no deberá confundirse con la versión o estado general de `DOM-002`.

Una regla sustituida o retirada podrá conservarse cuando resulte necesaria para interpretar documentación o comportamiento histórico.

La ausencia de una situación documental individual explícita indicará que la regla forma parte del conjunto activo de la versión documental correspondiente.

Las situaciones individuales se indicarán expresamente cuando una regla se encuentre propuesta, en revisión específica, sustituida o retirada.

### 4.5. Dependencias entre reglas

Una regla podrá depender de otra o complementar su significado.

Cuando una regla necesite otra para poder interpretarse correctamente deberá indicarse mediante su identificador.

Las dependencias no deberán utilizarse para fragmentar artificialmente una regla que pueda expresarse de forma clara por sí misma.

Cuando dos reglas regulen aspectos distintos pero relacionados deberán mantenerse separadas y relacionarse mediante sus identificadores.

La modificación de una regla deberá provocar la revisión de aquellas reglas que dependan directamente de ella.

---

## 5. Reglas de negocio

Las reglas de negocio se organizan por áreas funcionales del dominio.

Cada regla dispone de un identificador estable con formato:

`RN-<AREA>-<NNN>`

La numeración es independiente dentro de cada área y no expresa prioridad, importancia ni orden de ejecución.

---

### 5.1. Títulos y condiciones de obtención

**Índice del área**

* [`RN-TIT-001` — Definición del Título independiente de las Actas](#rn-tit-001--definición-del-título-independiente-de-las-actas)
* [`RN-TIT-002` — Condiciones de obtención asociadas al Título](#rn-tit-002--condiciones-de-obtención-asociadas-al-título)
* [`RN-TIT-003` — Prerrequisitos entre Títulos](#rn-tit-003--prerrequisitos-entre-títulos)
* [`RN-TIT-004` — Evolución de las condiciones de un Título](#rn-tit-004--evolución-de-las-condiciones-de-un-título)

#### RN-TIT-001 — Definición del Título independiente de las Actas

**Enunciado:** un Título deberá definir las condiciones generales necesarias para su obtención con independencia de las Actas concretas que se organicen para dicho Título.

**Catálogo oficial inicial de titulaciones:** los títulos existentes dentro del ámbito del proyecto deberán estar previstos para su incorporación al crear la base de datos, junto con sus atribuciones, documentación de referencia y condiciones oficiales de obtención. Su identidad y exigencias proceden de las autoridades competentes, no de una creación discrecional por Empresa o por Acta. Esta regla define el resultado funcional esperado del catálogo inicial; no declara ejecutada su carga.

Se diferenciarán la definición oficial del catálogo, el título obtenido por una Persona, la tarjeta acreditativa y la Licencia de Navegación según su naturaleza. Una entrada del catálogo no concede ninguna de esas acreditaciones individuales. Los antecedentes históricos se conservarán con su régimen y vías de reconocimiento/canje aplicables.

La selección de la oferta de una Empresa mediante Configuracion y las decisiones organizativas permitidas no alteran las atribuciones ni las obligaciones oficiales. La fuente de contraste se inventaría en IFNT-FAVM; la presente regla conserva la responsabilidad normativa interna.

**Conceptos relacionados:** Título, condiciones de obtención, Acta.

---

#### RN-TIT-002 — Condiciones de obtención asociadas al Título

**Enunciado:** las condiciones de obtención de un Título deberán poder definir los requisitos académicos, formativos, prácticos, médicos, documentales, administrativos, económicos o de evaluación que resulten aplicables.

**Conceptos relacionados:** Título, condiciones de obtención, Requisito, Prerrequisito, formación, TituloPractica, Examen, requisito médico, Documento, tasa oficial.

---

#### RN-TIT-003 — Prerrequisitos entre Títulos

**Enunciado:** un Título podrá exigir como prerrequisito la posesión previa de otro Título cuando así lo establezcan sus condiciones de obtención.

La existencia del prerrequisito deberá formar parte de las condiciones generales asociadas al Título.

**Conceptos relacionados:** Título, prerrequisito, titulación previa, condiciones de obtención.

**Aplicación relacionada:** RF-TIT-002, RN-NOR-008 y CU-008 A2 distinguen definición del prerrequisito, acreditación de acceso y cumplimiento contextual. La comprobación previa no constituye por sí sola una participación o reconocimiento de destino inexistente, conforme a DOM-003 §§6.2.1/6.2.2.

---

#### RN-TIT-004 — Evolución de las condiciones de un Título

**Enunciado:** las características oficiales y condiciones generales de un Título deberán mantenerse conforme a los cambios establecidos por la autoridad competente, identificando la fuente, vigencia y ámbito que justifican cada modificación.

Los cambios deberán aplicarse conforme a su vigencia y ámbito de aplicación y no deberán modificar automáticamente las condiciones históricas ya fijadas para Actas anteriores.

La revisión inicial o corrección de una transcripción errónea deberá restablecer la fidelidad a la fuente oficial, sin presentarse como una decisión de la Empresa que modifica la exigencia legal. Una nueva titulación oficialmente establecida podrá incorporarse por su fundamento autorizado; no se convierte el catálogo inicial en una lista inmutable.

Las particularidades de procedimiento, convocatoria o ámbito se conservarán en su contexto, sin convertir toda modificación territorial en un cambio universal del Título. Una adaptación comercial, precio de academia o elección de oferta no modifica por sí misma las características oficiales. Las decisiones organizativas de Acta mantienen su margen permitido y sus reglas propias.

**Conceptos relacionados:** Título, Normativa, normativa aplicable, vigencia, ámbito de aplicación, Acta, histórico funcional.

**Conservación relacionada:** RF-TIT-003, RF-NOR-002 y DC-003 §6.10 mantienen fuente, ámbito y momento necesarios para reconstruir las condiciones usadas. Consultar la definición actual no reescribe la que justificó una actuación anterior.

---

### 5.2. Actas

**Índice del área**

* [`RN-ACT-001` — Acta asociada a un Título](#rn-act-001--acta-asociada-a-un-título)
* [`RN-ACT-002` — Condiciones concretas de un Acta](#rn-act-002--condiciones-concretas-de-un-acta)
* [`RN-ACT-003` — Conservación de las condiciones aplicables al Acta](#rn-act-003--conservación-de-las-condiciones-aplicables-al-acta)
* [`RN-ACT-004` — Organización responsable de un Acta](#rn-act-004--organización-responsable-de-un-acta)
* [`RN-ACT-005` — Participación de Centros en un Acta](#rn-act-005--participación-de-centros-en-un-acta)
* [`RN-ACT-006` — Utilización de una Plantilla de Acta](#rn-act-006--utilización-de-una-plantilla-de-acta)
* [`RN-ACT-007` — Adaptación permitida de un Acta](#rn-act-007--adaptación-permitida-de-un-acta)
* [`RN-ACT-008` — Cierre funcional de un Acta](#rn-act-008--cierre-funcional-de-un-acta)
* [`RN-ACT-009` — Preparación y decisión de realización de un Acta](#rn-act-009--preparación-y-decisión-de-realización-de-un-acta)
* [`RN-ACT-010` — Diferencia entre impedimento obligatorio y circunstancia de valoración](#rn-act-010--diferencia-entre-impedimento-obligatorio-y-circunstancia-de-valoración)

#### RN-ACT-001 — Acta asociada a un Título

**Enunciado:** toda Acta deberá estar asociada a un único Título determinado.

**Conceptos relacionados:** Acta, Título.

---

#### RN-ACT-002 — Condiciones concretas de un Acta

**Enunciado:** un Acta deberá definir y conservar las condiciones concretas que resulten aplicables a su desarrollo y a la obtención del Título correspondiente.

Estas condiciones podrán derivarse de:

* las condiciones de obtención definidas para el Título;
* la Normativa aplicable;
* el ámbito territorial o administrativo;
* la Empresa como organización responsable;
* los Centros que participen cuando corresponda;
* la Configuracion aplicable;
* y las decisiones organizativas permitidas.

Las condiciones del Acta deberán respetar siempre los mínimos y restricciones superiores que resulten aplicables.

**Conceptos relacionados:** Acta, Título, condiciones de obtención, Normativa, normativa aplicable, Empresa, organización responsable, Centro, Configuracion.

---

#### RN-ACT-003 — Conservación de las condiciones aplicables al Acta

**Enunciado:** un Acta deberá conservar las condiciones y referencias necesarias para determinar bajo qué Normativa, requisitos, valores procedentes de Configuracion y demás condiciones aplicables fue organizada.

Los cambios posteriores producidos en el Título, la Normativa, la Configuracion o cualquier otra fuente de condiciones no deberán modificar automáticamente el significado histórico del Acta.

**Conceptos relacionados:** Acta, Título, normativa aplicable, requisito, Configuracion, vigencia, histórico funcional.

**Relacionada con:** RN-TIT-004, RN-NOR-004, RN-CFG-002.

**Desarrollo relacionado:** RF-ACT-002 y DC-003 §6.10 precisan el conjunto recuperable; la referencia a una fuente actual mutable no acredita por sí sola las condiciones realmente utilizadas. No se exige aquí duplicar íntegramente cada fuente.

---

#### RN-ACT-004 — Organización responsable de un Acta

**Enunciado:** toda Acta deberá desarrollarse dentro del contexto de una organización responsable identificable.

**Conceptos relacionados:** Acta, organización responsable, Empresa.

---

#### RN-ACT-005 — Participación de Centros en un Acta

**Enunciado:** cuando un Centro participe en la organización o desarrollo de un Acta y resulte necesario conservar la función que desempeña, dicha participación deberá representarse mediante ActaCentro.

La utilización de un Centro en un Acta no deberá modificar automáticamente su posible relación organizativa con una Empresa.

**Conceptos relacionados:** Acta, Centro, ActaCentro, Empresa, Tipo.

**Relacionada con:** RN-CEN-001, RN-CEN-002, RN-CEN-003.

---

#### RN-ACT-006 — Utilización de una Plantilla de Acta

**Enunciado:** una Plantilla de Acta podrá utilizarse como base para crear nuevas Actas y reutilizar condiciones, valores, previsiones y referencias habituales.

Los valores procedentes de la Plantilla de Acta deberán considerarse una propuesta de partida y no sustituirán las condiciones obligatorias aplicables al Acta creada.

La modificación posterior de la Plantilla de Acta no deberá modificar automáticamente las Actas ya creadas a partir de ella.

**Conceptos relacionados:** Plantilla de Acta, Acta, histórico funcional.

**Relacionada con:** RN-ACT-002, RN-NOR-006.

---

#### RN-ACT-007 — Adaptación permitida de un Acta

**Enunciado:** un Acta podrá concretar condiciones organizativas o establecer condiciones adicionales respecto de las condiciones generales del Título cuando dicha adaptación esté permitida por la Normativa y las reglas aplicables.

Cuando intervenga Configuracion, sus valores únicamente podrán afectar a aquellos aspectos cuya variación esté permitida.

En ningún caso la adaptación de un Acta podrá reducir, eliminar o convertir en opcionales requisitos mínimos obligatorios.

**Conceptos relacionados:** Acta, Título, condiciones de obtención, Normativa, Configuracion, requisito mínimo.

**Relacionada con:** RN-NOR-006, RN-NOR-007, RN-CFG-001.

---

#### RN-ACT-008 — Cierre funcional de un Acta

**Enunciado:** cuando un Acta finalice deberá poder determinarse qué actividades fueron desarrolladas y qué condiciones resultaron aplicadas durante su recorrido.

El cierre de un Acta no implicará por sí mismo que todos sus AlumnoActa hayan satisfecho las condiciones necesarias para obtener el Título.

Cada AlumnoActa deberá conservar su propia situación académica final con independencia del cierre general del Acta.

**Conceptos relacionados:** Acta, AlumnoActa, actividad, condiciones de Acta, situación académica final, histórico funcional.

**Relacionada con:** RN-ACT-003, RN-ALU-012, RN-AUD-001.

**Desarrollo relacionado:** RF-ACT-006, CU-021 y DC-003 §§6.4/6.6/6.10 conservan la independencia entre cierre general, situación individual e histórico. Estado cerrado y disponibilidad no sustituyen el hecho y su fundamento.

---

#### RN-ACT-009 — Preparación y decisión de realización de un Acta

**Enunciado:** la preparación de un Acta deberá proporcionar información suficiente para que el Gestor pueda valorar su posible realización y adoptar la decisión funcional correspondiente.

La valoración podrá considerar, cuando resulte pertinente, condiciones académicas, normativas, temporales, organizativas, logísticas, económicas, de recursos, de participación prevista y de contexto de Examen.

La valoración favorable de dichas circunstancias no obligará al Gestor a realizar el Acta. Del mismo modo, una circunstancia desfavorable que no constituya un impedimento obligatorio no determinará automáticamente que el Acta no pueda realizarse.

La decisión del Gestor podrá responder a cualquier motivo funcional pertinente, incluido el interés, necesidad, propuesta o instrucción procedente de otros estamentos actuales o futuros, sin establecer una relación cerrada de causas admisibles.

Cuando el Gestor decida realizarla y se satisfagan las condiciones obligatorias, el Acta podrá consolidarse como suficientemente preparada. Cuando decida no realizarla, no deberá consolidarse como preparada ni habilitar procesos que presupongan dicha condición.

**Conceptos relacionados:** Acta, Gestor, preparación, decisión funcional, viabilidad, previsión, Título, Normativa, Configuracion, Examen, Practica, Recurso, participación prevista, condiciones económicas.

**Relacionada con:** RN-ACT-002, RN-ACT-003, RN-ACT-007, RN-ACT-010, RN-NOR-006, RN-CFG-001.

**Desarrollo relacionado:** RF-ACT-007, CU-009 y DC-003 §§6.1/6.3/6.7. La Empresa puede valorar objetivos económicos o formativos/institucionales conforme a su política; no se convierte una valoración desfavorable en impedimento universal ni se impone beneficio positivo por esta regla.

---

#### RN-ACT-010 — Diferencia entre impedimento obligatorio y circunstancia de valoración

**Enunciado:** durante la preparación de un Acta deberá distinguirse una condición obligatoria cuyo incumplimiento impida considerar preparada el Acta de una circunstancia desfavorable que únicamente forme parte de la valoración organizativa del Gestor.

Una decisión del Gestor no podrá dejar sin efecto la Normativa, los requisitos mínimos ni otras condiciones obligatorias que constituyan verdaderos impedimentos.

Las circunstancias económicas, organizativas, logísticas, temporales o de conveniencia no deberán transformarse automáticamente en impedimentos cuando las reglas aplicables no les atribuyan dicho carácter.

**Conceptos relacionados:** Acta, Gestor, condición obligatoria, impedimento, valoración, Normativa, requisito mínimo, Configuracion, economía, planificación, logística.

**Relacionada con:** RN-ACT-007, RN-ACT-009, RN-NOR-006, RN-NOR-007, RN-CFG-001.

**Aplicación contextual:** determinar primero la aplicabilidad conforme a RN-CFG-001/008 y DC-003 §6.7. Dato exclusivo de un ámbito opcional efectivamente deshabilitado no constituye por sí solo incumplimiento; la ausencia o invalidez de una opción esencial tampoco equivale a deshabilitación. Las condiciones independientes que sigan siendo obligatorias conservan su exigencia.

---

### 5.3. Alumnos y AlumnoActa

**Índice del área**

* [`RN-ALU-001` — Participación mediante AlumnoActa](#rn-alu-001--participación-mediante-alumnoacta)
* [`RN-ALU-002` — Independencia de las participaciones](#rn-alu-002--independencia-de-las-participaciones)
* [`RN-ALU-003` — Conservación del historial académico](#rn-alu-003--conservación-del-historial-académico)
* [`RN-ALU-004` — Traslado mediante AlumnoActaTraslado](#rn-alu-004--traslado-mediante-alumnoactatraslado)
* [`RN-ALU-005` — Trazabilidad de AlumnoActaTraslado](#rn-alu-005--trazabilidad-de-alumnoactatraslado)
* [`RN-ALU-006` — Cambio de titulación](#rn-alu-006--cambio-de-titulación)
* [`RN-ALU-007` — Revisión de condiciones ante cambio de titulación](#rn-alu-007--revisión-de-condiciones-ante-cambio-de-titulación)
* [`RN-ALU-008` — Reconocimiento de antecedentes del Alumno](#rn-alu-008--reconocimiento-de-antecedentes-del-alumno)
* [`RN-ALU-009` — Conservación de la procedencia del reconocimiento](#rn-alu-009--conservación-de-la-procedencia-del-reconocimiento)
* [`RN-ALU-010` — Acreditación de titulación previa](#rn-alu-010--acreditación-de-titulación-previa)
* [`RN-ALU-011` — Información académica declarada no equivale a acreditación](#rn-alu-011--información-académica-declarada-no-equivale-a-acreditación)
* [`RN-ALU-012` — Determinación de la situación académica final](#rn-alu-012--determinación-de-la-situación-académica-final)
* [RN-ALU-013 — Constitución de Alumno durante la incorporación](#rn-alu-013--constitución-de-alumno-durante-la-incorporación)

#### RN-ALU-001 — Participación mediante AlumnoActa

**Enunciado:** la participación de un Alumno en un Acta deberá quedar representada mediante un AlumnoActa propio.

**Conceptos relacionados:** Alumno, Acta, AlumnoActa.

**Desarrollo relacionado:** RF-ALU-001/007, CU-008 y DC-003 §§6.2/6.8 concretan identidad y equivalencia sin duplicar la misma participación. Un cambio de Estado, activo, codigo_expediente o eliminación lógica no autoriza otra incorporación; reincorporación y UK física conservan su contrato previo.

---

#### RN-ALU-002 — Independencia de las participaciones

**Enunciado:** las diferentes participaciones de un mismo Alumno en distintas Actas deberán conservarse de forma independiente.

Una participación posterior no deberá sustituir ni modificar automáticamente las participaciones anteriores.

**Conceptos relacionados:** Alumno, AlumnoActa, Acta, historial académico, histórico funcional.

---

#### RN-ALU-003 — Conservación del historial académico

**Enunciado:** la evolución académica de un Alumno deberá poder reconstruirse a partir de sus participaciones AlumnoActa y de los hechos académicos conservados por el sistema.

**Conceptos relacionados:** Alumno, AlumnoActa, historial académico, histórico funcional.

**Desarrollo relacionado:** RF-ALU-001 y DC-003 §6.10 concretan la recuperación del contexto y fuentes utilizados, con acceso autorizado e independencia de Auditoria. Un hecho posterior no reescribe automáticamente el significado del anterior.

---

#### RN-ALU-004 — Traslado mediante AlumnoActaTraslado

**Enunciado:** cuando un Alumno deba pasar desde un Acta de origen a otra Acta de destino, deberá conservarse el AlumnoActa de origen, crearse el AlumnoActa correspondiente al destino y representar la relación histórica mediante AlumnoActaTraslado.

El traslado no deberá eliminar, sustituir ni modificar retroactivamente el AlumnoActa de origen.

Ambos AlumnoActa deberán corresponder al mismo Alumno.

**Conceptos relacionados:** Alumno, AlumnoActa, Acta, AlumnoActaTraslado, histórico funcional.

---

#### RN-ALU-005 — Trazabilidad de AlumnoActaTraslado

**Enunciado:** todo AlumnoActaTraslado deberá permitir identificar el AlumnoActa de origen y el AlumnoActa de destino.

Cuando resulte necesario deberá poder conservarse también la información que explique motivo, Fechas, Estado, reconocimientos, Documento y demás circunstancias relevantes del traslado.

**Conceptos relacionados:** AlumnoActaTraslado, AlumnoActa, Fecha, Estado, Documento, trazabilidad, histórico funcional.

---

#### RN-ALU-006 — Cambio de titulación

**Enunciado:** un Alumno podrá cambiar a una titulación diferente cuando reúna las condiciones necesarias para acceder al nuevo Título.

El cambio de titulación deberá diferenciarse de un traslado entre Actas correspondientes al mismo Título.

**Conceptos relacionados:** Alumno, AlumnoActa, Título, cambio de titulación, AlumnoActaTraslado, requisito, prerrequisito.

---

#### RN-ALU-007 — Revisión de condiciones ante cambio de titulación

**Enunciado:** cuando un Alumno cambie de titulación deberán comprobarse las condiciones de acceso y obtención correspondientes al nuevo Título.

No deberá asumirse que los requisitos satisfechos para la titulación anterior satisfacen automáticamente los requisitos del nuevo Título.

**Conceptos relacionados:** Alumno, AlumnoActa, Título, cambio de titulación, requisito, prerrequisito, reconocimiento.

---

#### RN-ALU-008 — Reconocimiento de antecedentes del Alumno

**Enunciado:** un hecho, actividad, Documento o antecedente previamente satisfecho por un Alumno solo podrá utilizarse para cumplir una condición posterior cuando resulte válido y sea reconocido expresamente para dicha finalidad.

El reconocimiento no deberá presumirse únicamente por coincidencia de denominación, categoría o clasificación mediante Tipo.

Esta regla se refiere a atribuir a un antecedente un efecto de cumplimiento en una condición académica posterior. La comprobación y acreditación de una titulación previa como condición directa de acceso o Prerrequisito exigible, conforme a `RN-ALU-010`, acredita la posesión de esa titulación y no crea por sí sola un `Reconocimiento` ni dispensa del cumplimiento de otra condición del recorrido académico. Cuando se pretenda atribuir a esa titulación u otro antecedente un efecto de cumplimiento en una condición posterior de un `AlumnoActa`, se requerirá el reconocimiento expreso para ese destino y esa condición conforme a esta regla y a `DOM-003 §6.2.2`.

**Conceptos relacionados:** Alumno, AlumnoActa, reconocimiento, requisito, antecedente académico, Tipo, trazabilidad.

---

#### RN-ALU-009 — Conservación de la procedencia del reconocimiento

**Enunciado:** cuando una condición se considere satisfecha mediante reconocimiento deberá poder determinarse el hecho, actividad, documento o antecedente del que procede dicho reconocimiento.

**Conceptos relacionados:** AlumnoActa, reconocimiento, trazabilidad, histórico funcional.

**Relacionada con:** RN-ALU-008, RN-AUD-007.

---

#### RN-ALU-010 — Acreditación de titulación previa

**Enunciado:** cuando una titulación previa sea necesaria para satisfacer un prerrequisito deberá comprobarse individualmente para el Alumno correspondiente.

Cuando la titulación pueda acreditarse mediante el historial académico conservado por el sistema podrá utilizarse dicha información.

Cuando la titulación haya sido obtenida fuera del sistema deberá utilizarse el Documento u otra evidencia externa válida exigible.

**Conceptos relacionados:** Alumno, AlumnoActa, titulación previa, Prerrequisito, historial académico, Documento, evidencia externa.

**Relacionada con:** RN-DOC-004, RN-NOR-008.

---

#### RN-ALU-011 — Información académica declarada no equivale a acreditación

**Enunciado:** la información académica declarada por un Alumno no deberá considerarse automáticamente acreditada cuando sea necesario demostrar formalmente el cumplimiento de un requisito o prerrequisito.

**Conceptos relacionados:** Alumno, información académica declarada, titulación previa, Requisito, Prerrequisito, Documento, evidencia.

**Relacionada con:** RN-DOC-003, RN-ALU-010.

---

#### RN-ALU-012 — Determinación de la situación académica final

**Enunciado:** la situación académica final de un AlumnoActa deberá determinarse considerando el conjunto de condiciones que le resulten aplicables y no únicamente el resultado de una actividad concreta.

**Conceptos relacionados:** AlumnoActa, situación académica final, condiciones de obtención, Resultado, requisito.

**Relacionada con:** RN-EVA-008.

**Desarrollo relacionado:** RF-ALU-006, CU-020 y DC-003 §§6.5/6.7/6.10 precisan aplicabilidad, hechos, síntesis, carácter final/no final y límites. No confundir cierre del Acta o resultado aislado con esta determinación; no fabricar detalle de modalidad inaplicable ni conclusión final a partir de información esencial desconocida.

---

#### RN-ALU-013 — Constitución de Alumno durante la incorporación

**Enunciado:** en el recorrido de incorporación definido, una Persona que todavía no tenga condición de Alumno deberá poder adquirirla al incorporarse válidamente a un Acta mediante AlumnoActa. Se completará entonces la información académica propia que resulte necesaria. Si la Persona ya es Alumno, se reutilizará su identidad académica sin crear otro Alumno por cada participación.

Persona conserva información personal común; Alumno conserva identidad y datos académicos propios; AlumnoActa conserva participación y contexto específicos. La condición inicial no se dará por completada sólo por una propuesta o intento que no haya constituido válidamente la incorporación. No se impone orden físico de escrituras, transacción o rollback; conservar hechos conocidos y límites cuando no pueda garantizarse el resultado conjunto.

Si falta Persona, podrá iniciarse su alta complementaria admitida conforme a RN-PER-001/002, con facultad específica y retorno de identidad realmente conservada. Una Persona válidamente registrada no se convierte por eso solo en Alumno ni se elimina automáticamente por no completar incorporación. Un Alumno ya existente conserva su identidad e histórico aunque una nueva incorporación no se realice.

Este recorrido no prohíbe una futura alta académica previa según necesidades de Empresa. El posible autoservicio por Usuario autorizado y sus reglas permanecen pendientes de delimitación; no se conceden facultades por tener cuenta, estar autenticado o disponer de Rol por defecto. En el alcance actual, la constitución inicial se realiza bajo actuación de Gestor con facultad específica; el Actor Usuario de la incorporación puede representar a quien reúna esa responsabilidad, sin convertir a todo Usuario en Gestor o habilitar autoservicio académico por inferencia.

**Conceptos relacionados:** Persona, Alumno, AlumnoActa, Acta, Usuario, Gestor, información académica e histórico.

**Relacionada con:** RN-ALU-001/002/003, RN-PER-001/002, RN-SEG-004, RN-AUD-001/002/003/004.

**Origen:** decisión del responsable funcional. La definición concreta de alta previa/autoservicio, su validación y eventual Configuracion no se considera decidida.

---

### 5.4. Instructores

**Índice del área**

* [`RN-INS-001` — Participación como Instructor](#rn-ins-001--participación-como-instructor)
* [`RN-INS-002` — Capacitación necesaria del Instructor](#rn-ins-002--capacitación-necesaria-del-instructor)
* [`RN-INS-003` — Comprobación de la capacitación](#rn-ins-003--comprobación-de-la-capacitación)
* [`RN-INS-004` — Vigencia de la capacitación](#rn-ins-004--vigencia-de-la-capacitación)
* [`RN-INS-005` — Alcance contextual de la capacitación](#rn-ins-005--alcance-contextual-de-la-capacitación)

#### RN-INS-001 — Participación como Instructor

**Enunciado:** la participación de una Persona como Instructor deberá quedar vinculada al contexto o actividad concreta en la que ejerce dicha función.

La participación como Instructor en un contexto no deberá extenderse automáticamente a otros contextos o actividades.

**Conceptos relacionados:** Persona, Instructor, Acta, formación, Practica.

---

#### RN-INS-002 — Capacitación necesaria del Instructor

**Enunciado:** un Instructor deberá disponer de la capacitación exigible para desarrollar las actividades que le sean asignadas.

La condición de Instructor no implicará por sí sola capacidad para impartir cualquier formación, práctica o actividad.

**Conceptos relacionados:** Instructor, capacitación del Instructor, Título, formación, Practica, Normativa.

---

#### RN-INS-003 — Comprobación de la capacitación

**Enunciado:** antes de asignar a un Instructor una actividad que requiera una capacitación determinada deberá poder comprobarse que cumple las condiciones exigibles para desarrollarla.

**Conceptos relacionados:** Instructor, capacitación del Instructor, ActaInstructor, AlumnoActaInstructor, ActaPracticaInstructor, ActividadTeoricaInstructor, Practica, formación.

**Relacionada con:** RN-INS-002, RN-INS-004, RN-REC-002.

---

#### RN-INS-004 — Vigencia de la capacitación

**Enunciado:** cuando una titulación, habilitación, certificación o autorización necesaria para actuar como Instructor esté sometida a vigencia, deberá encontrarse vigente en el momento en que resulte exigible.

**Conceptos relacionados:** Instructor, capacitación del Instructor, vigencia, Fecha.

---

#### RN-INS-005 — Alcance contextual de la capacitación

**Enunciado:** la validez de la capacitación de un Instructor podrá depender del Título, la Practica o su clasificación mediante Tipo, la actividad, el ámbito de aplicación, la Normativa u otras condiciones aplicables.

Una capacitación válida para una actividad o contexto no deberá considerarse automáticamente válida para cualquier otro.

**Conceptos relacionados:** Instructor, capacitación del Instructor, Título, Practica, Tipo, Normativa, ámbito de aplicación.

---

### 5.5. Prácticas

**Índice del área**

* [`RN-PRA-001` — Prácticas exigidas mediante TituloPractica](#rn-pra-001--prácticas-exigidas-mediante-titulopractica)
* [`RN-PRA-002` — Practica no implica exigencia para todos los Títulos](#rn-pra-002--practica-no-implica-exigencia-para-todos-los-títulos)
* [`RN-PRA-003` — Realización individual mediante AlumnoActaPractica](#rn-pra-003--realización-individual-mediante-alumnoactapractica)
* [`RN-PRA-004` — Satisfacción de TituloPractica](#rn-pra-004--satisfacción-de-titulopractica)
* [`RN-PRA-005` — Condiciones de realización de una práctica](#rn-pra-005--condiciones-de-realización-de-una-práctica)
* [`RN-PRA-006` — Reconocimiento de una realización anterior](#rn-pra-006--reconocimiento-de-una-realización-anterior)
* [`RN-PRA-007` — Trazabilidad del reconocimiento de Practica](#rn-pra-007--trazabilidad-del-reconocimiento-de-practica)
* [`RN-PRA-008` — Prácticas ante traslado o cambio de titulación](#rn-pra-008--prácticas-ante-traslado-o-cambio-de-titulación)
* [`RN-PRA-009` — Composición interna de una Practica reglamentaria](#rn-pra-009--composición-interna-de-una-practica-reglamentaria)
* [`RN-PRA-010` — Distribución interna, sesiones y régimen de impartición](#rn-pra-010--distribución-interna-sesiones-y-régimen-de-impartición)
* [`RN-PRA-011` — Realización combinada sin pérdida de identidad](#rn-pra-011--realización-combinada-sin-pérdida-de-identidad)
* [`RN-PRA-012` — Comunicación administrativa y realización son hechos distintos](#rn-pra-012--comunicación-administrativa-y-realización-son-hechos-distintos)
* [`RN-PRA-013` — Certificación y visado no sustituyen la realización](#rn-pra-013--certificación-y-visado-no-sustituyen-la-realización)
* [`RN-PRA-014` — Requisito pendiente no implica impedimento automático de realización](#rn-pra-014--requisito-pendiente-no-implica-impedimento-automático-de-realización)
* [`RN-PRA-015` — Condiciones de realización según su ámbito responsable](#rn-pra-015--condiciones-de-realización-según-su-ámbito-responsable)
* [`RN-PRA-016` — Actuación preparatoria y condición resultante son hechos distintos](#rn-pra-016--actuación-preparatoria-y-condición-resultante-son-hechos-distintos)
* [`RN-PRA-017` — Las condiciones individuales pueden variar durante la vida del Acta](#rn-pra-017--las-condiciones-individuales-pueden-variar-durante-la-vida-del-acta)
* [`RN-PRA-018` — LugarPractica previsto, comunicado y efectivo](#rn-pra-018--lugarpractica-previsto-comunicado-y-efectivo)


#### RN-PRA-001 — Prácticas exigidas mediante TituloPractica

**Enunciado:** cuando un Título exija una Practica para su obtención deberá existir una TituloPractica que permita determinar la Practica exigida y las condiciones aplicables a dicha exigencia.

**Conceptos relacionados:** Título, Practica, TituloPractica, condiciones de obtención, Normativa.

---

#### RN-PRA-002 — Practica no implica exigencia para todos los Títulos

**Enunciado:** la existencia de una Practica o de una clasificación mediante Tipo no implicará que dicha Practica sea obligatoria para todos los Títulos.

La exigencia deberá determinarse mediante TituloPractica para el Título correspondiente.

**Conceptos relacionados:** Practica, TituloPractica, Tipo, Título.

---

#### RN-PRA-003 — Realización individual mediante AlumnoActaPractica

**Enunciado:** la participación y Resultado individual de un AlumnoActa en una realización concreta de Practica deberá representarse mediante AlumnoActaPractica relacionada con el ActaPractica correspondiente.

**Conceptos relacionados:** AlumnoActa, Practica, ActaPractica, AlumnoActaPractica, Resultado.

---

#### RN-PRA-004 — Satisfacción de TituloPractica

**Enunciado:** una TituloPractica solo deberá considerarse satisfecha para un AlumnoActa cuando exista un AlumnoActaPractica válido o un antecedente reconocido que permita acreditar dicha satisfacción.

**Conceptos relacionados:** AlumnoActa, TituloPractica, AlumnoActaPractica, reconocimiento, antecedente académico.

**Relacionada con:** RN-PRA-003, RN-PRA-006.

---

#### RN-PRA-005 — Condiciones de realización de una práctica

**Enunciado:** una Practica deberá realizarse respetando las condiciones que le resulten aplicables en el momento funcional correspondiente.

Cuando corresponda, dichas condiciones podrán afectar a:

* AlumnoActa;
* Instructor;
* capacitación, habilitación o autorización del Instructor;
* LugarPractica;
* Buque;
* Vehiculo;
* Remolque;
* duración;
* régimen de impartición, sesiones y descansos cuando resulten exigibles;
* límites de grupo o capacidad efectiva;
* instalaciones;
* recursos, equipos, materiales o simuladores exigibles;
* disponibilidad;
* documentación;
* seguros;
* autorizaciones;
* comunicaciones con administraciones u organismos competentes;
* obligaciones económicas o Pagos cuando formen parte de las condiciones aplicables;
* planificación;
* Desplazamiento cuando sea necesario transportar Personas o recursos;
* Empresa, Centro u organización responsable;
* Normativa aplicable;
* y demás condiciones exigibles.

No toda condición necesaria para una ActaPractica constituirá un Requisito académico del AlumnoActa. Cada condición deberá comprobarse y satisfacerse mediante el mecanismo funcional correspondiente al sujeto y ámbito al que afecte.

Para cada condición deberá poder determinarse, cuando resulte relevante:

* qué se exige;
* a qué sujeto o contexto se aplica;
* quién es responsable de garantizarla;
* quién realiza materialmente la actuación necesaria cuando sea distinto del responsable;
* en qué momento resulta exigible;
* si admite satisfacción, regularización o comprobación posterior;
* qué efecto produce su incumplimiento;
* y mediante qué hecho, Documento, evidencia o información puede comprobarse.

La existencia de una condición pendiente no implicará automáticamente que la práctica no pueda realizarse. Su carácter impeditivo deberá derivarse de la Normativa, de una exigencia administrativa, de una condición obligatoria de seguridad o de otra regla funcional aplicable.

**Conceptos relacionados:** Practica, ActaPractica, AlumnoActa, Requisito, Prerrequisito, condición de realización, momento de exigibilidad, Instructor, capacitación del Instructor, ActaPracticaInstructor, LugarPractica, Buque, Vehiculo, Remolque, Desplazamiento, Recurso, Empresa, Centro, Documento, ObligacionEconomica, Pago, Fecha, EventoCalendario, Normativa.

**Relacionada con:** RN-PRA-014, RN-PRA-015, RN-PRA-016, RN-CEN-005, RN-REC-002, RN-NOR-008.

---

#### RN-PRA-006 — Reconocimiento de una realización anterior

**Enunciado:** un AlumnoActaPractica anterior o cualquier otro antecedente válido solo podrá satisfacer una TituloPractica posterior cuando siga siendo válido y sea reconocido expresamente para dicha finalidad.

La coincidencia de Practica o de clasificación mediante Tipo no implicará reconocimiento automático.

**Conceptos relacionados:** AlumnoActaPractica, TituloPractica, Practica, reconocimiento, Tipo, AlumnoActa, antecedente académico.

**Relacionada con:** RN-ALU-008.

---

#### RN-PRA-007 — Trazabilidad del reconocimiento de Practica

**Enunciado:** cuando una TituloPractica se considere satisfecha mediante reconocimiento deberá conservarse la relación con el AlumnoActaPractica, Documento u otro antecedente que justifique dicho reconocimiento.

**Conceptos relacionados:** TituloPractica, AlumnoActaPractica, Documento, reconocimiento, trazabilidad, histórico funcional.

**Relacionada con:** RN-PRA-006, RN-ALU-009, RN-AUD-007.

---

#### RN-PRA-008 — Prácticas ante traslado o cambio de titulación

**Enunciado:** un AlumnoActaTraslado o cambio de titulación no deberá eliminar los registros AlumnoActaPractica ni demás antecedentes académicos obtenidos anteriormente.

La posible utilización de dichos antecedentes para satisfacer nuevas TituloPractica deberá determinarse mediante las reglas de reconocimiento aplicables.

**Conceptos relacionados:** AlumnoActaTraslado, cambio de titulación, AlumnoActa, AlumnoActaPractica, TituloPractica, reconocimiento, histórico funcional.

**Relacionada con:** RN-ALU-004, RN-ALU-006, RN-PRA-006.

---

#### RN-PRA-009 — Composición interna de una Practica reglamentaria

**Enunciado:** cuando una Practica o curso reglamentario disponga de una composición interna exigible, el sistema deberá poder diferenciar la actividad reglamentaria global de sus bloques, ámbitos, contenidos, objetivos, ejercicios o actuaciones cuando dicha granularidad sea necesaria para planificar, realizar, evaluar, certificar o demostrar su cumplimiento.

La existencia de un bloque temático o contenido interno no deberá convertirlo automáticamente en una Practica independiente.

**Conceptos relacionados:** Practica, TituloPractica, ActaPractica, contenido formativo, objetivo, ejercicio, actuación, Normativa.

**Relacionada con:** RN-PRA-005, RN-FOR-002.

---

#### RN-PRA-010 — Distribución interna, sesiones y régimen de impartición

**Enunciado:** cuando las condiciones aplicables distribuyan una Practica o curso reglamentario entre sesiones, tramos teóricos o prácticos, simulación, singladura, travesía, guardias, descansos u otros regímenes de impartición, deberá conservarse información suficiente para comprobar dicha distribución sin reducirla a una única magnitud temporal agregada.

La duración total de la actividad, la duración de sus sesiones o tramos, las horas certificables, los descansos y la participación individual deberán mantenerse diferenciados cuando representen hechos distintos.

**Conceptos relacionados:** Practica, ActaPractica, TramoActaPractica, AlumnoActaPractica, LugarPractica, Fecha, EventoCalendario, duración, sesión, modalidad, régimen de impartición, descanso, Normativa.

Cuando una realización necesite conservar varios lugares o partes espacialmente diferenciadas, la distribución interna podrá identificar el LugarPractica correspondiente a cada TramoActaPractica. Cada TramoActaPractica pertenecerá exactamente a una ActaPractica y podrá disponer de `0..1` LugarPractica específico. Si no dispone de lugar específico, se aplicará el LugarPractica específico de la ActaPractica cuando exista y, en su defecto, la referencia de ubicación proporcionada por el Centro aplicable al Acta. Esta posibilidad no convertirá automáticamente toda ActaPractica en una realización por tramos ni obligará a modelar como N:M la relación ordinaria con LugarPractica.

Cuando una sesión, tramo, singladura, guardia, simulación u otra parte necesite conservar identidad o histórico propios —por ejemplo Fecha, duración, modalidad, lugar, Instructor, recursos, participantes, Estado, incidencias o evidencia diferenciada— deberá utilizarse TramoActaPractica como clase conceptual de realización interna. Su utilización seguirá siendo opcional y condicionada por la granularidad funcional necesaria.

**Relacionada con:** RN-PRA-005, RN-FOR-005, RN-CAL-001, RN-CAL-005.

---

#### RN-PRA-011 — Realización combinada sin pérdida de identidad

**Enunciado:** cuando la Normativa permita realizar conjuntamente dos o más prácticas o actividades reglamentarias, la realización combinada no deberá impedir determinar qué requisitos formativos se estaban realizando, qué condiciones correspondían a cada uno y qué cumplimiento o Resultado individual obtuvo cada AlumnoActa respecto de ellos.

La combinación organizativa no deberá fusionar automáticamente las identidades funcionales de los requisitos ni generar realizaciones ficticias adicionales.

**Conceptos relacionados:** Practica, TituloPractica, ActaPractica, AlumnoActaPractica, realización combinada, Resultado, Normativa.

**Relacionada con:** RN-PRA-003, RN-PRA-004, RN-PRA-005.

---

#### RN-PRA-012 — Comunicación administrativa y realización son hechos distintos

**Enunciado:** cuando una Practica o curso reglamentario esté sujeto a comunicación previa o posterior ante una Administración competente, deberán mantenerse diferenciados al menos la planificación de la actividad, la comunicación administrativa efectuada y la realización material de la actividad.

La existencia de una comunicación previa no demostrará por sí sola que la actividad se haya realizado, y la comunicación posterior deberá referirse a la realización y a los participantes o resultados que correspondan conforme a las reglas aplicables.

**Conceptos relacionados:** Practica, ActaPractica, AlumnoActaPractica, comunicación administrativa, Administración competente, Fecha, Documento, Notificacion, histórico funcional.

**Relacionada con:** RN-PRA-005, RN-CAL-005, RN-DOC-007, RN-AUD-001.

---

#### RN-PRA-013 — Certificación y visado no sustituyen la realización

**Enunciado:** la realización y superación de una Practica o curso reglamentario, su certificación y el visado administrativo cuando resulte exigible deberán mantenerse como hechos funcionalmente diferenciados.

La fecha de emisión o visado de un certificado no deberá sustituir automáticamente la fecha efectiva de realización o superación de la actividad. La certificación deberá conservar suficiente relación con la realización y con los participantes a los que acredita.

**Conceptos relacionados:** Practica, ActaPractica, AlumnoActaPractica, Documento, certificado, visado, Fecha, Administración competente, cumplimiento, histórico funcional.

**Relacionada con:** RN-PRA-003, RN-PRA-004, RN-DOC-007, RN-DOC-008, RN-AUD-006.

---

#### RN-PRA-014 — Requisito pendiente no implica impedimento automático de realización

**Enunciado:** la existencia de un Requisito pendiente de un AlumnoActa no impedirá por sí sola su participación en una ActaPractica cuando dicho Requisito pueda satisfacerse válidamente en un momento posterior.

Un Requisito solo deberá considerarse previo e impeditivo para una determinada realización cuando exista una regla aplicable que exija expresamente su satisfacción antes de dicha actividad. Entre dichas reglas podrán encontrarse:

* su naturaleza como Prerrequisito;
* una exigencia establecida por Normativa;
* una condición impuesta por la Administración u organismo competente;
* una condición obligatoria de seguridad;
* o cualquier otra regla funcional que determine válidamente su carácter previo.

Por tanto:

`Requisito pendiente ≠ impedimento automático de realización`

La realización de una práctica con un Requisito pendiente tampoco implicará que dicho Requisito quede satisfecho por la mera participación. Cuando pueda satisfacerse posteriormente, deberá conservarse la realización efectuada y mantenerse pendiente la condición hasta el momento en que resulte realmente exigible.

La satisfacción posterior del Requisito no deberá reinterpretar ni modificar retroactivamente una realización correctamente conservada.

**Conceptos relacionados:** AlumnoActa, Requisito, Prerrequisito, CumplimientoRequisito, ActaPractica, AlumnoActaPractica, momento de exigibilidad, Normativa, Administración competente, seguridad.

**Relacionada con:** RN-PRA-003, RN-PRA-004, RN-PRA-005, RN-NOR-008.

---

#### RN-PRA-015 — Condiciones de realización según su ámbito responsable

**Enunciado:** cada condición necesaria para preparar, iniciar, desarrollar, validar o producir los efectos de una ActaPractica deberá resolverse mediante el mecanismo funcional correspondiente al sujeto y ámbito al que afecte.

No deberán transformarse artificialmente todas las condiciones de realización en Requisitos ni en CumplimientoRequisito de un AlumnoActa.

En particular:

* las condiciones académicas individuales del AlumnoActa podrán utilizar Requisito y CumplimientoRequisito cuando corresponda;
* las condiciones del Instructor deberán resolverse mediante su capacitación, habilitación, autorización, disponibilidad o participación contextual;
* las condiciones del LugarPractica deberán comprobarse respecto del propio lugar y de la actividad concreta;
* las condiciones de Buque, Vehiculo, Remolque u otros recursos deberán resolverse mediante sus mecanismos de aptitud, disponibilidad, documentación, seguro, mantenimiento, inspección, compatibilidad u otros que correspondan;
* las condiciones organizativas que correspondan a Empresa, Centro u otra organización responsable deberán conservarse como responsabilidad propia;
* y las condiciones impuestas por una Administración u organismo competente deberán conservar su origen, vigencia y trazabilidad normativa o administrativa cuando corresponda.

Deberán mantenerse diferenciados el sujeto al que afecta una condición, el responsable de garantizarla, la Persona u organización que ejecuta materialmente una actuación relacionada y quien posteriormente verifica o acredita su satisfacción cuando estas responsabilidades no coincidan.

**Conceptos relacionados:** condición de realización, AlumnoActa, Requisito, CumplimientoRequisito, Instructor, ActaPracticaInstructor, LugarPractica, Buque, Vehiculo, Remolque, Recurso, Empresa, Centro, Persona, Administración competente, Normativa, responsabilidad.

**Relacionada con:** RN-PRA-005, RN-PRA-014, RN-PRA-016, RN-CEN-005, RN-REC-002.

---

#### RN-PRA-016 — Actuación preparatoria y condición resultante son hechos distintos

**Enunciado:** cuando la preparación de una Practica requiera realizar actuaciones destinadas a obtener, producir, presentar, contratar, pagar, comprobar o disponer de una condición necesaria, deberán mantenerse diferenciadas la actuación preparatoria, la condición perseguida y el resultado o evidencia producido.

Podrán existir, entre otras, actuaciones preparatorias relativas a:

* redacción o cumplimentación de documentación;
* preparación de formularios o documentación oficial;
* presentación de solicitudes, declaraciones o comunicaciones;
* obtención o gestión de autorizaciones;
* contratación, renovación o comprobación de seguros;
* generación o satisfacción de ObligacionEconomica;
* realización de Pago;
* comprobación de capacitación o habilitación;
* reserva, asignación o comprobación de disponibilidad de LugarPractica;
* asignación o preparación de Buque u otros recursos;
* preparación de materiales o equipamiento;
* organización de Desplazamiento;
* y demás actuaciones necesarias para disponer válidamente de las condiciones de realización.

En consecuencia:

* redactar o cumplimentar un Documento no equivaldrá al Documento como elemento documental;
* presentar una solicitud no equivaldrá a haber obtenido autorización;
* efectuar un Pago no equivaldrá por sí solo a disponer de cobertura de seguro válida;
* contratar o disponer de una póliza no implicará automáticamente que su cobertura esté vigente y resulte aplicable a la realización concreta;
* comunicar administrativamente una práctica no equivaldrá a haberla realizado;
* y preparar o asignar un recurso no demostrará su utilización efectiva.

La responsabilidad de garantizar una condición podrá ser distinta de la Persona u organización que ejecute materialmente la actuación preparatoria. Cuando resulte necesario deberán poder conservarse también el momento de exigibilidad, el Resultado de la actuación, su Estado, las Fechas funcionales y la evidencia obtenida.

Esta regla no determina por sí misma la existencia de una clase UML universal `ActuacionPreparatoria`. La necesidad de una representación estructural propia deberá justificarse posteriormente conforme a la identidad, histórico y relaciones que deban conservarse.

**Conceptos relacionados:** actuación preparatoria, condición de realización, ActaPractica, Documento, Documento oficial, autorización, comunicación administrativa, seguro, ObligacionEconomica, Pago, LugarPractica, Buque, Recurso, Desplazamiento, Persona, Empresa, Centro, Fecha, Estado, Normativa.

**Relacionada con:** RN-PRA-005, RN-PRA-012, RN-PRA-014, RN-PRA-015, RN-DOC-007, RN-ECO-001, RN-CAL-005.

---

#### RN-PRA-017 — Las condiciones individuales pueden variar durante la vida del Acta

**Enunciado:** las condiciones y circunstancias individuales de un AlumnoActa podrán cambiar en cualquier momento durante la vida del Acta y deberán evaluarse en el momento funcional en que afecten a una actividad concreta, sin limitar su comprobación al momento inicial de incorporación del Alumno.

En particular, un AlumnoActa podrá no participar en una ActaPractica inicialmente prevista por una circunstancia sobrevenida, indisponibilidad, decisión personal u otra causa admitida y realizar posteriormente la misma Practica en otra ActaPractica, con otra fecha, grupo, lugar o condiciones, cuando continúe siendo aplicable y resulte permitido.

La no asistencia a una realización prevista no deberá generar ficticiamente una realización individual efectiva. Cuando sea necesario conservar la previsión, ausencia, incidencia, causa o decisión correspondiente deberá utilizarse el mecanismo funcional adecuado sin confundirlo con AlumnoActaPractica efectivamente realizada.

Los cambios posteriores en las condiciones individuales del AlumnoActa no deberán borrar ni reinterpretar automáticamente participaciones, ausencias, incidencias o realizaciones históricas ya producidas.

**Conceptos relacionados:** AlumnoActa, ActaPractica, AlumnoActaPractica, asistencia, participación, planificación, incidencia, Estado, Fecha, observaciones, histórico funcional.

**Relacionada con:** RN-PRA-003, RN-PRA-005, RN-PRA-014, RN-PRA-015, RN-CAL-005, RN-AUD-001.

---

#### RN-PRA-018 — LugarPractica previsto, comunicado y efectivo

**Enunciado:** el Centro aplicable al Acta constituye la referencia habitual de ubicación del curso. No deberán modelarse aulas, salas u otros espacios internos del Centro únicamente para reflejar la decisión puntual de dónde se desarrolla una actividad dentro de sus instalaciones.

Cuando una ActaPractica requiera identificar una ubicación funcional específica, podrá relacionarse con `0..1` LugarPractica. Si no existe LugarPractica específico, se tomará como referencia el Centro aplicable al Acta; la ausencia de LugarPractica específico no implicará ausencia de ubicación.

La naturaleza de LugarPractica podrá clasificarse mediante `Tipo` de forma jerárquica y extensible, sin convertir las categorías de lugar en subclases ni recuperar jerarquías históricas fijas.

Deberán mantenerse diferenciados el LugarPractica compatible o disponible para una Practica, el lugar previsto o asignado para una realización, el lugar comunicado previamente cuando exista obligación administrativa y el LugarPractica efectivamente utilizado.

La previsión, asignación, reserva o comunicación de un lugar no demostrará por sí sola que la práctica se haya realizado allí. Si el lugar efectivo difiere del previsto o comunicado, deberá conservarse la diferencia sin sobrescribir el hecho histórico anterior.

Una Acta podrá contener varias ActaPractica desarrolladas en diferentes LugarPractica y un mismo LugarPractica podrá servir a múltiples prácticas o realizaciones. Cuando una única ActaPractica necesite conservar varios lugares, sesiones o partes diferenciadas, dicha granularidad podrá representarse mediante TramoActaPractica, vinculando cada tramo con el LugarPractica correspondiente, sin transformar la relación ordinaria ActaPractica—LugarPractica en N:M ni imponer esta estructura a todas las realizaciones.

**Conceptos relacionados:** Acta, ActaCentro, Centro, Practica, ActaPractica, TramoActaPractica, LugarPractica, Tipo, planificación, comunicación administrativa, Fecha, histórico funcional.

**Relacionada con:** RN-PRA-005, RN-PRA-010, RN-PRA-012, RN-CEN-005, RN-CAL-005.


### 5.6. Evaluación y exámenes

**Índice del área**

* [`RN-EVA-001` — Examen exigido únicamente cuando corresponda](#rn-eva-001--examen-exigido-únicamente-cuando-corresponda)
* [`RN-EVA-002` — Estructura del Examen](#rn-eva-002--estructura-del-examen)
* [`RN-EVA-003` — Evaluación individual](#rn-eva-003--evaluación-individual)
* [`RN-EVA-004` — Resultado de una actividad evaluable](#rn-eva-004--resultado-de-una-actividad-evaluable)
* [`RN-EVA-005` — Diferencia entre Estado y Resultado](#rn-eva-005--diferencia-entre-estado-y-resultado)
* [`RN-EVA-006` — Participación mediante AlumnoActaConvocatoria](#rn-eva-006--participación-mediante-alumnoactaconvocatoria)
* [`RN-EVA-007` — Condiciones de TituloConvocatoriaExamen](#rn-eva-007--condiciones-de-tituloconvocatoriaexamen)
* [`RN-EVA-008` — Un Resultado favorable no implica la obtención automática del Título](#rn-eva-008--un-resultado-favorable-no-implica-la-obtención-automática-del-título)
* [`RN-EVA-009` — Convocatoria prevista de un Acta](#rn-eva-009--convocatoria-prevista-de-un-acta)
* [`RN-EVA-010` — LugarExamen efectivo de AlumnoActaConvocatoria](#rn-eva-010--lugarexamen-efectivo-de-alumnoactaconvocatoria)
* [`RN-EVA-011` — Vincular el Resultado de Examen con la participación que lo origina](#rn-eva-011--vincular-el-resultado-de-examen-con-la-participación-que-lo-origina)
* [`RN-EVA-012` — Conservar intentos y Resultados sucesivos sin sobrescritura](#rn-eva-012--conservar-intentos-y-resultados-sucesivos-sin-sobrescritura)
* [`RN-EVA-013` — Trazabilidad de revisión y rectificación de Resultados](#rn-eva-013--trazabilidad-de-revisión-y-rectificación-de-resultados)
* [`RN-EVA-014` — Conservación contextual de aprobados parciales](#rn-eva-014--conservación-contextual-de-aprobados-parciales)
* [`RN-EVA-015` — Conservación y reconocimiento posterior son hechos diferentes](#rn-eva-015--conservación-y-reconocimiento-posterior-son-hechos-diferentes)

#### RN-EVA-001 — Examen exigido únicamente cuando corresponda

**Enunciado:** un Examen solo deberá exigirse cuando forme parte de las condiciones de obtención aplicables al Título correspondiente.

No deberá presumirse que todo Título requiera Examen.

**Conceptos relacionados:** Título, Examen, condiciones de obtención, Normativa.

---

#### RN-EVA-002 — Estructura del Examen

**Enunciado:** la estructura de un Examen deberá corresponder a las condiciones aplicables al Título y a la Normativa correspondiente.

Cuando el Examen disponga de estructura detallada podrá utilizar:

* TituloExamenModulo;
* TituloExamenMateria;
* o ambos conceptos cuando exista estructura modular.

Un TituloExamenMateria podrá pertenecer a un TituloExamenModulo o existir directamente dentro de la estructura del Examen del Título cuando esta no utilice módulos.

No deberá imponerse estructura modular a un Examen que funcionalmente no la requiera.

El nivel de seguimiento utilizado se resuelve conforme a la Configuracion aplicable y a las condiciones del hecho evaluativo: Resultado general, módulos o materias según corresponda (DOM-003 §§8.19–8.22). Utilizar sólo el nivel general no elimina la estructura ni las exigencias oficiales aplicables; tampoco obliga a fabricar Resultados detallados o permite interpretar su ausencia como no superación. Cuando resulte necesario comprobar aprobados parciales o condiciones específicas deberá existir el detalle suficiente, con coherencia entre los niveles conservados.

**Conceptos relacionados:** Examen, Título, TituloExamenModulo, TituloExamenMateria, Normativa.

---

#### RN-EVA-003 — Evaluación individual

**Enunciado:** todo Resultado académico correspondiente a la participación de un Alumno en un Acta deberá quedar asociado al AlumnoActa al que pertenezca.

Un Resultado correspondiente a una participación concreta no deberá mantenerse únicamente en Alumno.

**Conceptos relacionados:** Alumno, AlumnoActa, evaluación, Resultado.

---

#### RN-EVA-004 — Resultado de una actividad evaluable

**Enunciado:** toda actividad evaluable deberá poder conservar el Resultado correspondiente cuando dicho Resultado sea necesario para determinar el cumplimiento de las condiciones académicas aplicables.

**Conceptos relacionados:** evaluación, Resultado, AlumnoActa, condiciones de obtención.

---

#### RN-EVA-005 — Diferencia entre Estado y Resultado

**Enunciado:** el Estado de una actividad o proceso no deberá utilizarse como sustituto de su Resultado cuando ambos conceptos representen información diferente.

**Conceptos relacionados:** Estado, Resultado, evaluación.

---

#### RN-EVA-006 — Participación mediante AlumnoActaConvocatoria

**Enunciado:** cuando un AlumnoActa participe en una convocatoria oficial de Examen, dicha participación deberá quedar representada mediante AlumnoActaConvocatoria respecto del TituloConvocatoriaExamen correspondiente.

La convocatoria utilizada por un AlumnoActa podrá diferir de la prevista inicialmente para el Acta.

La participación administrativa en una convocatoria no deberá confundirse con el Resultado académico obtenido en el Examen.

**Conceptos relacionados:** AlumnoActa, AlumnoActaConvocatoria, TituloConvocatoriaExamen, Examen, Resultado.

---

#### RN-EVA-007 — Condiciones de TituloConvocatoriaExamen

**Enunciado:** TituloConvocatoriaExamen deberá respetar las condiciones temporales, territoriales, administrativas, normativas y de lugar que resulten aplicables.

Deberán poder conservarse las Fechas, Plazos, Documento oficial, ámbito territorial y LugarExamen que resulten necesarios para interpretar correctamente la convocatoria.

Cuando una convocatoria admita varios lugares de examen deberá poder determinarse el LugarExamen válido o efectivo correspondiente a cada AlumnoActaConvocatoria cuando sea necesario.

**Conceptos relacionados:** TituloConvocatoriaExamen, AlumnoActaConvocatoria, Examen, Fecha, Plazo, Documento, LugarExamen, Normativa.

---

#### RN-EVA-008 — Un Resultado favorable no implica la obtención automática del Título

**Enunciado:** un Resultado favorable en un Examen, TituloExamenModulo, TituloExamenMateria, AlumnoActaPractica u otra actividad evaluable no deberá interpretarse automáticamente como cumplimiento de todas las condiciones necesarias para obtener el Título.

Deberán comprobarse las demás condiciones de obtención aplicables.

**Conceptos relacionados:** Resultado, Examen, TituloExamenModulo, TituloExamenMateria, AlumnoActaPractica, Título, condiciones de obtención, situación académica final.

**Relacionada con:** RN-ALU-012.

---

#### RN-EVA-009 — Convocatoria prevista de un Acta

**Enunciado:** un Acta podrá disponer de cero o una referencia prevista a TituloConvocatoriaExamen como apoyo inicial para su organización.

La convocatoria prevista no obligará a todos los AlumnoActa a participar en ella.

La modificación posterior de la convocatoria prevista del Acta no deberá alterar las convocatorias históricamente utilizadas por sus AlumnoActa mediante AlumnoActaConvocatoria.

**Conceptos relacionados:** Acta, TituloConvocatoriaExamen, AlumnoActa, AlumnoActaConvocatoria, histórico funcional.

**Relacionada con:** RN-EVA-006.

---

#### RN-EVA-010 — LugarExamen efectivo de AlumnoActaConvocatoria

**Enunciado:** cuando TituloConvocatoriaExamen permita varios lugares de examen, deberá poder conservarse en AlumnoActaConvocatoria el LugarExamen asignado o efectivamente utilizado.

El LugarExamen previsto por el Acta no deberá sustituir al LugarExamen efectivo conservado para AlumnoActaConvocatoria.

**Conceptos relacionados:** AlumnoActaConvocatoria, AlumnoActa, TituloConvocatoriaExamen, LugarExamen, Acta.

---

#### RN-EVA-011 — Vincular el Resultado de Examen con la participación que lo origina

**Enunciado:** cuando un Resultado general, de módulo o de materia proceda de la participación de un `AlumnoActa` en una convocatoria oficial de Examen, deberá poder determinarse inequívocamente la `AlumnoActaConvocatoria` que constituye su contexto de origen.

La relación deberá conservarse con la granularidad necesaria para distinguir Resultados producidos en participaciones sucesivas. No se exige por esta regla la creación de un concepto independiente `IntentoExamen` cuando `AlumnoActaConvocatoria` identifique suficientemente el hecho evaluativo.

**Conceptos relacionados:** AlumnoActa, AlumnoActaConvocatoria, TituloConvocatoriaExamen, Resultado, AlumnoExamenModulo, AlumnoExamenMateria, Examen.

**Relacionada con:** RN-EVA-003, RN-EVA-004, RN-EVA-006, RN-AUD-001.

---

#### RN-EVA-012 — Conservar intentos y Resultados sucesivos sin sobrescritura

**Enunciado:** cuando un `AlumnoActa` participe en sucesivas convocatorias o produzca sucesivos hechos evaluativos válidos, cada participación y los Resultados que le correspondan deberán conservarse sin que el Resultado posterior sustituya al anterior.

La situación académica vigente podrá derivarse de la secuencia histórica y de las reglas aplicables, pero no deberá obtenerse destruyendo los antecedentes evaluativos previos.

**Conceptos relacionados:** AlumnoActa, AlumnoActaConvocatoria, Resultado, Examen, histórico funcional, situación académica.

**Relacionada con:** RN-EVA-006, RN-EVA-011, RN-AUD-001, RN-AUD-002.

---

#### RN-EVA-013 — Trazabilidad de revisión y rectificación de Resultados

**Enunciado:** una revisión, alegación, corrección administrativa, anulación de pregunta u otra rectificación que afecte a un Resultado no deberá tratarse como un nuevo intento ni sobrescribir sin trazabilidad el dato académico anterior cuando la evolución resulte funcionalmente relevante.

Deberá poder conocerse suficientemente, según el caso:

* el Resultado o dato previo;
* la actuación de revisión o rectificación;
* la Fecha;
* el órgano, responsable o procedencia;
* el motivo o Documento justificativo cuando corresponda;
* y el Resultado o dato válido posterior.

La actuación está representada por RevisionResultadoExamen en DC-015, con participación y objetivo determinados y conservación recuperable de dato previo, propuesta y dato posterior cuando correspondan. CU-018 y DA-017, 1.0 Consolidados, ya cubren el registro de una revisión acreditada, su confirmación o rectificación y conservación del efecto. La tramitación de alegaciones pendientes y la generación de decisiones académicas quedan fuera de ese caso. Conservación recuperable, concurrencia y aplicación verificable mantienen su realización técnica pendiente antes de operar, sin presentar como inexistente el recorrido documentado; cobertura delimitada en DC-015 §3.1. Documento, evidencia y Auditoria conservan sus responsabilidades; Auditoria no sustituye el histórico funcional. ApunteCausante pertenece a la trazabilidad económica y no representa esta evolución académica; las consecuencias económicas que procedan se gestionan en su ámbito responsable.

**Conceptos relacionados:** Resultado, RevisionResultadoExamen, AlumnoActaConvocatoria, revisión, rectificación, alegación, Fecha, Documento, evidencia, Auditoria, histórico funcional.

**Relacionada con:** RN-EVA-011, RN-EVA-012, RN-AUD-001, RN-AUD-005, RN-AUD-008.

---

#### RN-EVA-014 — Conservación contextual de aprobados parciales

**Enunciado:** cuando la Normativa permita conservar un aprobado de módulo, materia u otro Resultado parcial para convocatorias posteriores, su validez deberá determinarse conservando el antecedente original y aplicando las condiciones normativas, temporales, territoriales y administrativas correspondientes.

Cuando resulte necesario deberán poder determinarse:

* el Resultado parcial de origen;
* la participación y convocatoria en que se obtuvo;
* la estructura de Examen aplicable;
* la Administración o ámbito competente;
* la regla de conservación;
* el periodo, número de convocatorias o condición temporal de validez;
* y la convocatoria o contexto posterior en el que se pretende utilizar.

La conservación no deberá reducirse a un indicador booleano aislado cuando la regla aplicable dependa de estas condiciones.

**Conceptos relacionados:** Resultado, TituloExamenModulo, TituloExamenMateria, AlumnoActaConvocatoria, TituloConvocatoriaExamen, Normativa, Fecha, Administración competente, antecedente académico.

**Relacionada con:** RN-EVA-002, RN-EVA-011, RN-NOR-001, RN-NOR-002, RN-AUD-006.

---

#### RN-EVA-015 — Conservación y reconocimiento posterior son hechos diferentes

**Enunciado:** que un Resultado parcial conserve validez no implicará que se haya producido una nueva evaluación ni autorizará a copiarlo como un nuevo Resultado.

Cuando un antecedente evaluativo válido deba satisfacer una condición posterior, deberá conservarse el Resultado original y la relación de reconocimiento, equivalencia o aplicación que justifique su efecto en el nuevo contexto.

**Conceptos relacionados:** Resultado, antecedente académico, reconocimiento, equivalencia, AlumnoActaConvocatoria, TituloConvocatoriaExamen, trazabilidad.

**Relacionada con:** RN-EVA-014, RN-AUD-005, RN-AUD-006, RN-AUD-007.

---

### 5.7. Normativa y requisitos

**Índice del área**

* [`RN-NOR-001` — Identificación de la Normativa aplicable](#rn-nor-001--identificación-de-la-normativa-aplicable)
* [`RN-NOR-002` — Aplicación de Normativa según vigencia y ámbito](#rn-nor-002--aplicación-de-normativa-según-vigencia-y-ámbito)
* [`RN-NOR-003` — Conservación de la referencia normativa](#rn-nor-003--conservación-de-la-referencia-normativa)
* [`RN-NOR-004` — No retroactividad automática de cambios normativos](#rn-nor-004--no-retroactividad-automática-de-cambios-normativos)
* [`RN-NOR-005` — Cumplimiento individual de requisitos](#rn-nor-005--cumplimiento-individual-de-requisitos)
* [`RN-NOR-006` — Respeto de requisitos mínimos obligatorios](#rn-nor-006--respeto-de-requisitos-mínimos-obligatorios)
* [`RN-NOR-007` — Condiciones adicionales permitidas](#rn-nor-007--condiciones-adicionales-permitidas)
* [`RN-NOR-008` — Cumplimiento temporal de prerrequisitos](#rn-nor-008--cumplimiento-temporal-de-prerrequisitos)

#### RN-NOR-001 — Identificación de la Normativa aplicable

**Enunciado:** deberá poder determinarse la Normativa aplicable a aquellos hechos, procesos o condiciones del dominio cuya interpretación dependa de disposiciones normativas.

**Conceptos relacionados:** Normativa, normativa aplicable, ámbito de aplicación, vigencia, Fecha.

---

#### RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito

**Enunciado:** una disposición normativa deberá aplicarse únicamente cuando resulte vigente y dentro del ámbito territorial, administrativo, material o funcional que le corresponda.

**Conceptos relacionados:** Normativa, normativa aplicable, vigencia, ámbito de aplicación, Fecha.

**Interpretación contextual:** la vigencia se refiere al momento funcional del hecho o condición que se interpreta. No sustituirla automáticamente por la fecha de consulta ni aplicar una fuente anterior a cualquier actuación futura. Cuando la aplicabilidad esencial no pueda determinarse, conservar y tratar la insuficiencia según el proceso responsable, sin elegir la primera referencia disponible.

---

#### RN-NOR-003 — Conservación de la referencia normativa

**Enunciado:** cuando una condición relevante del dominio dependa de Normativa deberá conservarse la referencia necesaria para determinar qué Normativa justificaba dicha condición.

**Conceptos relacionados:** Normativa, Acta, Título, requisito, histórico funcional, trazabilidad.

**Conservación relacionada:** RF-NOR-002, RN-AUD-001/002 y DC-003 §6.10 requieren referencia y contenido contextual suficientes para reconstruir lo utilizado; una fuente mutable o URL actual no prueba por sí sola el fundamento histórico. La estrategia física permanece pendiente.

---

#### RN-NOR-004 — No retroactividad automática de cambios normativos

**Enunciado:** la modificación posterior de una disposición normativa no deberá alterar automáticamente hechos históricos ni condiciones que deban interpretarse conforme a la normativa aplicable en un momento anterior.

**Conceptos relacionados:** Normativa, normativa aplicable, vigencia, Fecha, histórico funcional, Acta.

**Relacionada con:** RN-ACT-003, RN-TIT-004, RN-AUD-001.

---

#### RN-NOR-005 — Cumplimiento individual de requisitos

**Enunciado:** cuando un requisito deba ser satisfecho individualmente por un Alumno, su cumplimiento deberá determinarse en el contexto del AlumnoActa al que resulte aplicable.

**Conceptos relacionados:** requisito, cumplimiento de requisito, Alumno, AlumnoActa, Resultado.

**Precisión de comprobación previa:** La comprobación de una condición de acceso anterior a la incorporación, conforme a CU-008 A2 y RN-ALU-010/013, no exige fingir que ya existe el AlumnoActa de destino. Identificar sujeto, Acta propuesta, condición, momento exigible y evidencia suficiente dentro del recorrido responsable. La acreditación previa no crea por sí sola CumplimientoRequisito o Reconocimiento formal para una participación inexistente; esos hechos mantienen su contexto de destino conforme a DOM-003 §§6.2.1/6.2.2. No se dispensa reconocimiento expreso cuando otra fuente lo exige ni se satisfacen automáticamente condiciones posteriores.

---

#### RN-NOR-006 — Respeto de requisitos mínimos obligatorios

**Enunciado:** los requisitos mínimos obligatorios establecidos por la Normativa o por las condiciones aplicables al Título no podrán reducirse, eliminarse ni convertirse en opcionales mediante mecanismos que únicamente permitan adaptar aspectos variables del dominio.

Esto incluye, cuando corresponda:

* valores procedentes de Configuracion;
* decisiones permitidas de una Empresa o Centro;
* valores procedentes de una Plantilla de Acta;
* adaptación de un Acta;
* y otros mecanismos equivalentes.

Ningún mecanismo de adaptación funcional podrá utilizarse para eludir una obligación superior aplicable.

**Conceptos relacionados:** requisito mínimo, Normativa, Título, Configuracion, Empresa, Centro, Plantilla de Acta, Acta.

**Aplicación contextual:** RN-CFG-001/008 y DC-003 §6.7 permiten no exigir información exclusiva de un ámbito efectivamente inaplicable sin eliminar condiciones independientes que sigan siendo obligatorias. Deshabilitación no demuestra cumplimiento ni habilita excepciones normativas por preferencia; la aplicabilidad conserva su fuente y fundamento.

---

#### RN-NOR-007 — Condiciones adicionales permitidas

**Enunciado:** una Empresa o, cuando funcionalmente corresponda, un Centro podrá establecer o requerir condiciones adicionales o más exigentes que los requisitos mínimos cuando dicha posibilidad esté permitida por la Normativa aplicable.

Las condiciones adicionales no podrán:

* contradecir obligaciones superiores;
* reducir requisitos mínimos;
* ni implicar por sí mismas la existencia de una Configuracion asignada al Centro.

**Conceptos relacionados:** requisito mínimo, Normativa, Empresa, Centro, Configuracion, Acta.

**Relacionada con:** RN-NOR-006, RN-ACT-007, RN-CFG-001.

---

#### RN-NOR-008 — Cumplimiento temporal de prerrequisitos

**Enunciado:** cuando un prerrequisito deba estar satisfecho antes de un momento determinado del proceso, deberá comprobarse su cumplimiento conforme al momento exigido por la normativa o reglas aplicables.

**Conceptos relacionados:** Prerrequisito, titulación previa, Título, AlumnoActa, Normativa, Fecha.

**Relacionada con:** RN-TIT-003, RN-ALU-010.

**Precisión temporal:** distinguir momento de cumplimiento exigido, momento de comprobación, fecha de la evidencia y marca técnica de registro. Una evidencia posterior sólo podrá fundamentar cumplimiento anterior cuando pruebe el hecho/momento requeridos y sea válida/admisible según la fuente aplicable. No presumirlo por la fecha del Documento, ni tratar toda evidencia tardía como incumplimiento automático; cumplir después no satisface retroactivamente un prerrequisito exigido antes.

---

### 5.8. Empresa y organización

**Índice del área**

* [`RN-ORG-001` — Contexto organizativo de la actividad](#rn-org-001--contexto-organizativo-de-la-actividad)
* [`RN-ORG-002` — Organización responsable identificable](#rn-org-002--organización-responsable-identificable)
* [`RN-ORG-003` — Configuracion asignada a la Empresa](#rn-org-003--configuracion-asignada-a-la-empresa)
* [`RN-ORG-004` — Conservación de valores organizativos materializados](#rn-org-004--conservación-de-valores-organizativos-materializados)

#### RN-ORG-001 — Contexto organizativo de la actividad

**Enunciado:** las actividades gestionadas por el sistema deberán poder situarse dentro del contexto de la Empresa responsable cuando dicho contexto resulte necesario para determinar su organización, responsabilidad, valores procedentes de Configuracion o funcionamiento.

**Conceptos relacionados:** Empresa, organización responsable, Configuracion.

---

#### RN-ORG-002 — Organización responsable identificable

**Enunciado:** cuando una actividad, Acta o proceso requiera una organización responsable, deberá poder determinarse qué Empresa asume dicha responsabilidad.

**Conceptos relacionados:** Empresa, organización responsable, Acta.

---

#### RN-ORG-003 — Configuracion asignada a la Empresa

**Enunciado:** toda Empresa deberá disponer de exactamente una Configuracion asignada.

La Configuracion asignada podrá ser:

* la Configuracion general `1`;
* o una Configuracion específica.

Cuando la Configuracion asignada sea específica:

* los valores definidos en ella deberán aplicarse;
* y los valores no definidos deberán resolverse mediante la Configuracion general `1`.

La consulta de la Configuracion general `1` como fallback no constituirá una segunda Configuracion asignada a la Empresa.

Una misma Configuracion podrá estar asignada a múltiples Empresas.

**Conceptos relacionados:** Empresa, Configuracion, Configuracion general, Configuracion específica, Configuracion asignada, configuración efectiva, precedencia de Configuracion.

**Relacionada con:** RN-CFG-001, RN-CFG-002, RN-CFG-007.

---

#### RN-ORG-004 — Conservación de valores organizativos materializados

**Enunciado:** cuando valores procedentes de Configuracion o decisiones organizativas permitidas hayan influido en las condiciones de un hecho que deba conservarse históricamente, los cambios posteriores no deberán alterar retroactivamente su significado.

Deberá poder interpretarse el hecho conforme a las condiciones que resultaban aplicables cuando se produjo.

**Conceptos relacionados:** Empresa, Configuracion, Acta, histórico funcional, trazabilidad.

**Relacionada con:** RN-CFG-002, RN-AUD-001, RN-ACT-003.

---

### 5.9. Centros y lugares

**Índice del área**

* [`RN-CEN-001` — Adscripción opcional de Centro a Empresa](#rn-cen-001--adscripción-opcional-de-centro-a-empresa)
* [`RN-CEN-002` — Participación contextual del Centro](#rn-cen-002--participación-contextual-del-centro)
* [`RN-CEN-003` — Centro principal de un Acta](#rn-cen-003--centro-principal-de-un-acta)
* [`RN-CEN-004` — Diferencia funcional entre Centro y lugar](#rn-cen-004--diferencia-funcional-entre-centro-y-lugar)
* [`RN-CEN-005` — Validez funcional de los lugares](#rn-cen-005--validez-funcional-de-los-lugares)
* [`RN-CEN-006` — Coincidencia física de funciones](#rn-cen-006--coincidencia-física-de-funciones)

#### RN-CEN-001 — Adscripción opcional de Centro a Empresa

**Enunciado:** un Centro podrá estar adscrito a una Empresa cuando exista dicha relación organizativa.

Una Empresa podrá disponer de múltiples Centros.

Un Centro podrá no estar adscrito a ninguna Empresa cuando represente un Centro externo, independiente o colaborador que no pertenezca organizativamente a una Empresa del sistema.

La utilización de un Centro en un Acta no deberá implicar por sí sola su adscripción a la Empresa responsable de dicha Acta.

**Conceptos relacionados:** Centro, Empresa, Acta, ActaCentro.

---

#### RN-CEN-002 — Participación contextual del Centro

**Enunciado:** la participación de un Centro dentro de un Acta deberá representarse mediante ActaCentro cuando sea necesario conservar su función dentro de dicha Acta.

La función desempeñada podrá clasificarse mediante Tipo.

Un Centro podrá participar en distintas Actas con funciones diferentes sin que dicha participación modifique su posible adscripción organizativa a una Empresa.

**Conceptos relacionados:** Centro, Acta, ActaCentro, Tipo, Empresa.

**Relacionada con:** RN-ACT-005, RN-CEN-003.

---

#### RN-CEN-003 — Centro principal de un Acta

**Enunciado:** toda Acta deberá disponer de exactamente un Centro principal. Dicha condición deberá representarse mediante `ActaCentro` y la clasificación `Tipo` correspondiente.

Por tanto, deberá existir exactamente un `ActaCentro` clasificado como Centro principal para cada Acta. La obligatoriedad constituye una restricción sobre la clasificación de las participaciones `ActaCentro` y no una asociación adicional directa entre Acta y Centro.

No deberá mantenerse una segunda referencia independiente desde Acta para representar el mismo Centro principal.

**Conceptos relacionados:** Acta, Centro, ActaCentro, Tipo, centro principal.

**Relacionada con:** RN-ACT-005, RN-CEN-002.

---

#### RN-CEN-004 — Diferencia funcional entre Centro y lugar

**Enunciado:** la utilización de un espacio como LugarPractica, LugarExamen o BuqueBase no deberá convertirlo automáticamente en Centro ni implicar que todos los Centros puedan utilizarse para cualquier práctica, Examen o función física.

La coincidencia física entre conceptos no deberá eliminar su diferente responsabilidad funcional.

**Conceptos relacionados:** Centro, LugarPractica, LugarExamen, BuqueBase.

---

#### RN-CEN-005 — Validez funcional de los lugares

**Enunciado:** un LugarPractica o LugarExamen deberá satisfacer las condiciones aplicables a la actividad para la que vaya a utilizarse.

**Conceptos relacionados:** LugarPractica, LugarExamen, Practica, Examen, TituloConvocatoriaExamen, Normativa.

**Relacionada con:** RN-PRA-005, RN-EVA-007.

---

#### RN-CEN-006 — Coincidencia física de funciones

**Enunciado:** un mismo espacio físico podrá desempeñar distintas funciones dentro del dominio cuando reúna las condiciones correspondientes a cada una de ellas.

La coincidencia física no deberá eliminar la diferenciación funcional entre:

* Centro;
* LugarPractica;
* LugarExamen;
* BuqueBase;
* u otros conceptos funcionalmente diferentes que puedan compartir una misma ubicación física.

**Conceptos relacionados:** Centro, LugarPractica, LugarExamen, BuqueBase.

---

### 5.10. Recursos, Buques y logística

**Índice del área**

* [`RN-REC-001` — Utilización contextual de recursos](#rn-rec-001--utilización-contextual-de-recursos)
* [`RN-REC-002` — Adecuación del recurso](#rn-rec-002--adecuación-del-recurso)
* [`RN-REC-003` — Disponibilidad y compatibilidad de recursos](#rn-rec-003--disponibilidad-y-compatibilidad-de-recursos)
* [`RN-REC-004` — Temporalidad de las asignaciones](#rn-rec-004--temporalidad-de-las-asignaciones)
* [`RN-REC-005` — Conservación histórica de asignaciones](#rn-rec-005--conservación-histórica-de-asignaciones)
* [`RN-REC-006` — Adecuación del Buque](#rn-rec-006--adecuación-del-buque)
* [`RN-REC-007` — Base de un Buque mediante BuqueBase](#rn-rec-007--base-de-un-buque-mediante-buquebase)
* [`RN-REC-008` — Compatibilidad entre Buque, Remolque y Vehiculo](#rn-rec-008--compatibilidad-entre-buque-remolque-y-vehiculo)
* [`RN-REC-009` — Conservación del Desplazamiento](#rn-rec-009--conservación-del-desplazamiento)
* [`RN-REC-010` — Participación de Personas en Desplazamiento](#rn-rec-010--participación-de-personas-en-desplazamiento)
* [`RN-REC-011` — Registro e identidad independiente de Buque](#rn-rec-011--registro-e-identidad-independiente-de-buque)
* [`RN-REC-012` — Registro e identidad independiente de Vehiculo](#rn-rec-012--registro-e-identidad-independiente-de-vehiculo)
* [`RN-REC-013` — Registro e identidad independiente de Remolque](#rn-rec-013--registro-e-identidad-independiente-de-remolque)
* [`RN-REC-014` — Disponibilidad contextual y temporal de un Recurso](#rn-rec-014--disponibilidad-contextual-y-temporal-de-un-recurso)

#### RN-REC-001 — Utilización contextual de recursos

**Enunciado:** un elemento del dominio podrá actuar como recurso de una actividad sin perder su naturaleza propia.

Su utilización como recurso deberá depender del contexto y de las condiciones de la actividad correspondiente.

**Conceptos relacionados:** Recurso, Acta, ActaPractica, Instructor, Buque, Vehiculo, Remolque, Centro, LugarPractica.

---

#### RN-REC-002 — Adecuación del recurso

**Enunciado:** un Recurso asignado a una actividad deberá satisfacer las condiciones necesarias para desempeñar la función para la que haya sido asignado.

La adecuación deberá comprobarse conforme a:

* la naturaleza del Recurso;
* la función concreta que vaya a desempeñar;
* su clasificación mediante Tipo cuando corresponda;
* las condiciones de la actividad;
* y las reglas específicas aplicables al concepto participante.

La condición genérica de Recurso no deberá utilizarse para sustituir las condiciones propias de Instructor, Buque, Vehiculo, Remolque, Centro u otros conceptos.

**Conceptos relacionados:** Recurso, asignación de recurso, Tipo, Acta, ActaPractica, Instructor, Buque, Vehiculo, Remolque, Centro.

**Relacionada con:** RN-INS-003, RN-REC-003.

---

#### RN-REC-003 — Disponibilidad y compatibilidad de recursos

**Enunciado:** un Recurso no deberá asignarse o utilizarse cuando no se encuentre disponible o cuando exista incompatibilidad con las condiciones previstas de la actividad.

La disponibilidad deberá considerar el periodo completo durante el que el Recurso permanezca comprometido, incluyendo cuando corresponda:

* preparación;
* Desplazamiento de ida;
* utilización;
* Desplazamiento de regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* u otras operaciones necesarias.

Antes de confirmar una asignación deberá poder comprobarse que el Recurso se encuentra disponible y resulta adecuado para las condiciones previstas.

**Conceptos relacionados:** Recurso, disponibilidad, Fecha, EventoCalendario, Desplazamiento, mantenimiento, planificación.

**Relacionada con:** RN-CAL-005.

---

#### RN-REC-004 — Temporalidad de las asignaciones

**Enunciado:** cuando la validez de una asignación dependa del tiempo, deberá poder determinarse el periodo durante el que el recurso permanece asignado a la actividad correspondiente.

**Conceptos relacionados:** Recurso, asignación de recurso, Fecha, EventoCalendario.

---

#### RN-REC-005 — Conservación histórica de asignaciones

**Enunciado:** las modificaciones posteriores de la planificación o asignación de recursos no deberán eliminar la información necesaria para determinar las asignaciones que resultaron efectivas en hechos históricos relevantes.

**Conceptos relacionados:** recurso, asignación de recurso, planificación, histórico funcional.

**Relacionada con:** RN-AUD-001.

---

#### RN-REC-006 — Adecuación del Buque

**Enunciado:** un Buque utilizado como Recurso para una Practica o actividad deberá reunir las condiciones necesarias para dicha utilización.

Antes de su utilización efectiva deberá poder comprobarse que el Buque se encuentra activo, disponible y reúne los requisitos exigibles para el uso concreto.

**Conceptos relacionados:** Buque, Recurso, Practica, Normativa aplicable, disponibilidad.

**Relacionada con:** RN-REC-002, RN-PRA-005.

---

#### RN-REC-007 — Base de un Buque mediante BuqueBase

**Enunciado:** cuando sea necesario conocer la base física de un Buque, dicha información deberá representarse mediante BuqueBase.

Un Buque podrá disponer de diferentes BuqueBase a lo largo del tiempo.

La base podrá corresponder físicamente a un puerto, marina, instalación, almacén, ubicación terrestre, Centro u otro lugar adecuado.

BuqueBase deberá conservar la temporalidad necesaria para determinar qué base resultaba aplicable en cada periodo.

La relación organizativa entre Centro y Buque no deberá utilizarse como sustituto de BuqueBase.

**Conceptos relacionados:** Buque, BuqueBase, Centro, Fecha, Tipo, histórico funcional.

---

#### RN-REC-008 — Compatibilidad entre Buque, Remolque y Vehiculo

**Enunciado:** cuando un Buque deba transportarse mediante Remolque y Vehiculo, deberá comprobarse que los elementos utilizados sean compatibles con las condiciones técnicas y funcionales aplicables.

La compatibilidad podrá depender, entre otros aspectos, de:

* dimensiones;
* pesos;
* capacidades;
* características técnicas;
* autorizaciones;
* Documento;
* mantenimiento;
* y demás condiciones exigibles.

La existencia de compatibilidad no implicará que dicha combinación haya sido utilizada efectivamente.

**Conceptos relacionados:** Buque, Remolque, Vehiculo, compatibilidad, Documento.

**Relacionada con:** RN-REC-002, RN-REC-003.

---

#### RN-REC-009 — Conservación del Desplazamiento

**Enunciado:** cuando una Persona o Recurso deba trasladarse entre un origen y un destino por necesidades de un Acta, ActaPractica u otra actividad gestionada, deberá poder conservarse el Desplazamiento correspondiente cuando resulte funcionalmente relevante.

El Desplazamiento deberá permitir identificar, según corresponda:

* localizaciones funcionales mediante `Direccion`, clasificadas con `Tipo` para identificar origen, destino u otras funciones admitidas;
* la distinción entre localizaciones previstas y efectivas cuando resulte funcionalmente relevante;
* Fechas funcionales;
* Acta o ActaPractica que lo motiva;
* Buque previsto y Buque efectivamente transportado;
* Vehiculo previsto y Vehiculo efectivamente utilizado;
* Remolque previsto y Remolque efectivamente utilizado;
* Personas previstas y Personas participantes efectivas;
* Estado;
* y demás circunstancias necesarias.

Cuando resulte funcionalmente relevante distinguir previsión y realización, ambas deberán conservarse sin que la información efectiva sobrescriba retroactivamente la prevista.

Los cambios de Personas, recursos o elementos transportados deberán conservar el significado histórico de las participaciones anteriores cuando corresponda.

La compatibilidad, disponibilidad o asignación de un Recurso no implicará por sí sola su utilización efectiva en el Desplazamiento.

Vehiculo, Remolque y Buque podrán participar de forma independiente o combinada según resulte funcionalmente válido. La existencia de un Desplazamiento no exigirá la presencia simultánea de los tres.

Cada Desplazamiento deberá conservar los elementos que realmente intervengan en ese trayecto. Un Desplazamiento de regreso podrá utilizar una composición distinta de la ida, y podrá no existir para alguno de los elementos trasladados, por ejemplo cuando un Buque permanezca temporalmente o sin retorno determinado en el destino.

**Conceptos relacionados:** Desplazamiento, Acta, ActaPractica, Buque, Vehiculo, Remolque, Persona, Fecha, Estado.
---

#### RN-REC-010 — Participación de Personas en Desplazamiento

**Enunciado:** cuando una Persona participe en un Desplazamiento deberá poder determinarse su función o funciones cuando dicha información resulte relevante.

Cada función podrá clasificarse mediante Tipo y podrá representar, entre otras posibilidades:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* personal de apoyo;
* u otra función admitida.

Una Persona podrá participar en múltiples Desplazamientos y un Desplazamiento podrá contar con múltiples Personas participantes.

Una misma Persona podrá desempeñar cero, una o múltiples funciones contextuales dentro de un mismo Desplazamiento cuando resulte válido y funcionalmente relevante. Las funciones relevantes deberán poder determinarse explícitamente y no se inferirán automáticamente de la condición de Instructor ni de otra identidad de la Persona.

Cuando resulte necesario distinguir la función prevista de la efectivamente desempeñada, ambas deberán poder conservarse. Un cambio posterior de función no deberá reescribir retroactivamente una función anterior con significado histórico.

**Conceptos relacionados:** Desplazamiento, Persona, Instructor, Tipo.

**Relacionada con:** RN-SEG-004.
---

#### RN-REC-011 — Registro e identidad independiente de Buque

**Enunciado:** el Buque deberá poder registrarse como identidad funcional reutilizable de una embarcación, independientemente de Acta, Practica, Instructor, Centro, base física, asignación, Desplazamiento o Plantilla concretos. Registrar su existencia en el Sistema no constituirá inscripción oficial, propiedad, homologación, disponibilidad o aptitud para una actividad.

El Gestor con facultad específica deberá poder proponer su registro con información suficiente para identificar la embarcación y describir sus características pertinentes según las fuentes responsables. Se comprobarán identidad, correspondencia con registros existentes, admisibilidad, clasificación y ámbito de actuación sin imponer matrícula, documento, propietario, Centro o base universales no establecidos por fuente responsable. Coincidencia de nombre, categoría, propietario declarado o ubicación no acreditará por sí sola identidad. Una identidad ambigua o contradictoria impedirá el alta, sin duplicar, fusionar, sustituir o modificar otro Buque silenciosamente.

Un Buque existente inequívocamente reconocido y admisible podrá reutilizarse sin alta duplicada o modificación implícita. Para identidad nueva deberán presentarse propuesta, información y alcance pertinentes, obtener confirmación y revalidar facultad, identidad y condiciones antes de registrar. La no confirmación o un impedimento previo no crearán el Buque por esa propuesta.

Las clasificaciones y características mediante Tipo se interpretarán conforme a sus apartados, reglas y Configuracion aplicables. El catálogo inicial será adaptable; un código, etiqueta o categoría disponible no impondrá atributos universales, inventario físico, obligaciones de equipamiento o capacidades. Cuando se conserve una situación operativa o característica declarada, deberá mantenerse distinta de la validación para el uso concreto. No se asignará disponibilidad o aptitud universales por el alta o por seleccionar una categoría.

Se conservarán identidad, información admitida, fundamento, contexto, actor/origen y Fechas e histórico exigibles antes de comunicar alta completa. Conservación parcial, fallida o indeterminada se comunicará con hechos y límites conocidos, sin éxito íntegro, repetición automática o reversión supuestos. El histórico funcional permanecerá independiente de Auditoria.

El alta no establecerá automáticamente Centro de referencia, BuqueBase, propiedad, contactos, Documentos, asignaciones, reservas o uso efectivo. Esas relaciones conservarán sus objetivos y reglas responsables. No se creará una superclase Recurso, registro técnico, atributos o tablas por esta delimitación funcional.

**Conceptos relacionados:** Buque, identidad de embarcación, Tipo, características, contexto, Fecha, histórico funcional.

**Relacionada con:** RN-REC-001/002/003/006/007, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009.

**Origen:** DOM-003 §§9.1–9.4 y delimitación de CU-059/CU-060. No se imponen campos técnicos ni niveles fijos, y Centro de amarre no sustituye a la base física.

---

#### RN-REC-012 — Registro e identidad independiente de Vehiculo

**Enunciado:** el Vehiculo deberá poder registrarse como identidad funcional reutilizable de un vehículo terrestre, independientemente de Buque, Remolque, Acta, ActaPractica o Desplazamiento concretos. Su registro no implicará disponibilidad, compatibilidad con cualquier Remolque, asignación o utilización efectiva.

El Gestor con facultad específica deberá poder proponer el registro con información suficiente para identificar el vehículo y describir las características pertinentes según fuentes responsables. Se comprobarán identidad, antecedentes permitidos, admisibilidad y ámbito real; nombre, matrícula declarada, categoría, ubicación o titular coincidentes no demostrarán por sí solos identidad. Conflicto o indeterminación esenciales impedirán el alta sin duplicar, fusionar, sustituir o modificar otro Vehiculo silenciosamente. No se impondrá matrícula, propietario, documento, conductor, Centro, Buque o Remolque universales sin fuente responsable.

Un Vehiculo existente inequívoco admisible podrá reconocerse sin repetir alta o modificar sus datos. Una identidad nueva requerirá propuesta explícita, confirmación y revalidación de facultad, identidad y condiciones antes de registrar. No confirmación e impedimento previo no crearán el Vehiculo por esa propuesta. Deberán conservarse identidad, información admitida, fundamento, alcance, actor/origen y Fechas e histórico exigibles antes de comunicar alta completa. Parcialidad, fallo o indeterminación se comunicarán con hechos y límites, sin éxito íntegro, repetición automática o reversión supuestos; histórico funcional independiente de Auditoria.

Características, clasificaciones y situación declaradas se interpretarán según sus fuentes y Tipo cuando corresponda, sin inventar atributos, catálogos específicos o valores por defecto para completar el registro. El catálogo de Buque no se trasladará automáticamente a Vehiculo. Conservar documentación, mantenimiento o inspecciones pertinentes no equivaldrá por sí solo a verificar vigencia, adecuación o cumplimiento para cualquier utilización.

La compatibilidad Remolque–Vehiculo mantendrá su significado propio y no se inferirá de compatibilidad Buque–Remolque o del mero registro del vehículo. No se creará una relación directa Buque–Vehiculo para sustituir las comprobaciones responsables. La combinación efectivamente utilizada pertenece a Desplazamiento.

El alta no creará conductor o habilitación personal, propiedad, contacto, Documento, asignación, reserva, compatibilidad, mantenimiento realizado o transporte efectivo. Esas actuaciones conservarán sus objetivos y reglas. El registro funcional no será una inscripción oficial o una validación externa obligatoria, ni creará una superclase Recurso, atributos o tablas.

**Conceptos relacionados:** Vehiculo, identidad terrestre, características, Tipo, contexto, Fecha, histórico funcional, compatibilidad y Desplazamiento.

**Relacionada con:** RN-REC-001/002/003/008/009, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009.

**Origen:** DOM-003 §§9.7–9.9 y delimitación funcional de CU-012.

---

#### RN-REC-013 — Registro e identidad independiente de Remolque

**Enunciado:** el Remolque deberá poder registrarse como identidad funcional reutilizable de un medio de transporte de elementos compatibles, especialmente Buques transportables, independientemente de un Buque, Vehiculo o Desplazamiento concretos. Su registro no acreditará disponibilidad, capacidad o compatibilidad para cualquier utilización ni constituirá una combinación efectivamente utilizada.

El Gestor con facultad específica deberá poder proponer el registro con información suficiente para identificar el Remolque y describir sus características y alcance según fuentes responsables. Se comprobarán identidad, antecedentes permitidos, admisibilidad y ámbito real. Coincidencias parciales de denominación, referencia declarada, ubicación o titular no demostrarán por sí solas identidad. Conflicto o indeterminación esenciales impedirán alta sin duplicar, fusionar, sustituir o modificar otra identidad silenciosamente. No se impondrá matrícula, propietario, documentación, Buque, Vehiculo o conductor universales sin fuente responsable.

Un Remolque existente inequívoco admisible podrá reconocerse sin nueva alta, modificación o reactivación implícitas. Una identidad nueva requerirá propuesta explícita, confirmación y revalidación de identidad, facultad y condiciones antes de registrar. No confirmación e impedimento previo no crearán el Remolque por esa propuesta. Deberán conservarse identidad, información admitida, fundamento, alcance, actor/origen y Fechas e histórico exigibles antes de comunicar alta completa. Parcialidad, fallo o indeterminación se comunicarán con hechos y límites, sin éxito íntegro, ausencia de efectos, repetición automática o reversión supuestos. Histórico funcional independiente de Auditoria.

Características, capacidad, clasificaciones, documentación, mantenimiento o inspecciones se interpretarán según sus fuentes responsables. Conservar información declarada no acreditará vigencia, cumplimiento o aptitud para cualquier transporte. Tipo se aplicará cuando corresponda, sin inventar repertorio específico, campos o valores por defecto ni trasladar catálogos de Buque o Vehiculo por analogía.

Compatibilidad Buque–Remolque y compatibilidad Remolque–Vehiculo mantendrán significados independientes; una no se inferirá de la otra ni del registro del Remolque. No se creará relación directa Buque–Vehiculo. Las comprobaciones de compatibilidad y condiciones de utilización permanecerán en su actuación responsable; la combinación prevista y efectivamente utilizada se conservará en Desplazamiento.

Registrar no creará automáticamente Buque, Vehiculo, conductor o habilitación personal, propiedad, contacto, Documento, relación de compatibilidad, asignación, reserva, mantenimiento realizado o transporte efectivo. Registro funcional distinto de inscripción oficial o validación externa obligatoria; sin nueva superclase Recurso, atributos o tablas definidos por esta regla.

**Conceptos relacionados:** Remolque, identidad, características, capacidad, Tipo, contexto, Fecha, histórico funcional, Buque, Vehiculo, compatibilidad y Desplazamiento.

**Relacionada con:** RN-REC-001/002/003/008/009, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009.

**Origen:** DOM-003 §§9.8–9.9 y delimitación de CU-012 §3 / PRC-012 §2.

---

#### RN-REC-014 — Disponibilidad contextual y temporal de un Recurso

**Enunciado:** la disponibilidad de un elemento que actúe como Recurso deberá poder determinarse para una Fecha o intervalo y contexto interpretables, conservando su naturaleza propia. Su existencia, activación, categoría operativa o ausencia de coincidencias en el calendario no demostrarán por sí solas disponibilidad.

El Gestor autorizado deberá poder solicitar esta determinación sin establecer una asignación. Se identificarán recurso, ámbito, finalidad y alcance temporal, con precisión suficiente según fuentes responsables. Cuando se valore una utilización concreta se considerará el periodo completo de compromiso que corresponda, incluyendo preparación, desplazamientos, utilización, regreso, descarga, reacondicionamiento u otras operaciones necesarias. Una consulta limitada a otra Fecha o intervalo se interpretará sólo en ese alcance y no acreditará el compromiso completo de una actividad.

Se valorarán conjuntamente situación funcional, ocupaciones y asignaciones, reservas, mantenimiento, revisiones, bloqueos y demás hechos pertinentes cuando existan y sean aplicables. Previsión de Plantilla, evento de calendario, cancelación o anotación de mantenimiento no tendrán efecto automático: se interpretará su significado y vigencia según la fuente responsable. Se distinguirán hechos previstos y efectivos y se atenderán precisión temporal, solapamientos y reglas propias del elemento; una ocupación no convierte al recurso en indisponible fuera de su alcance ni para todo uso de forma universal. No se impondrá exclusividad total, capacidad o tolerancia temporal universales sin fuente.

El resultado distinguirá disponibilidad sustentada para el alcance consultado, indisponibilidad sustentada y determinación limitada o indeterminada. Causas conocidas y límites se explicarán sólo en la medida autorizada. Una afectación parcial no se comunicará como disponibilidad de todo el intervalo. Si existe causa suficiente de indisponibilidad podrá comunicarse esa conclusión autorizada sin afirmar que se conocen todas las demás circunstancias. Para afirmar disponibilidad deberán ser suficientes y coherentes las fuentes relevantes; recuperación parcial, antecedentes desconocidos, precisión insuficiente o acceso insuficiente para sostener la conclusión no se interpretarán como ausencia de conflictos.

La respuesta deberá conservar su referencia temporal, fundamento y límites exigibles. Cambios posteriores no alterarán automáticamente el significado de una determinación históricamente relevante. Se atenderán histórico y trazabilidad realmente exigibles sin crear una copia íntegra, instantánea persistente o Auditoria universal por cada consulta. Auditoria no sustituirá el fundamento funcional.

Determinar disponibilidad no reservará o bloqueará el recurso, no creará o modificará asignación, planificación, mantenimiento, Fecha, EventoCalendario o Desplazamiento, ni resolverá conflictos automáticamente. No acreditará adecuación, capacitación, compatibilidad o autorización para cualquier actividad. La disponibilidad observada no garantizará la futura: al asignar o utilizar se comprobarán de nuevo las condiciones vigentes conforme a sus procesos responsables. No se crea una superclase Recurso, estado Boolean universal, catálogo de resultados Tipo, campo o tabla por esta regla.

**Conceptos relacionados:** Recurso contextual, elemento identificado, Fecha, intervalo, situación funcional, ocupación, asignación, reserva, mantenimiento, revisión, bloqueo, EventoCalendario, Desplazamiento, fundamento e histórico.

**Relacionada con:** RN-REC-001/002/003/004/005, RN-CAL-001/002/005, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009 cuando proceda.

**Origen:** DOM-003 §§9.1–9.2, RN-REC-003 y delimitación de CU-011 §3 / PRC-011 §2 y CU-085 §3.

---

### 5.11. Calendario y planificación

**Índice del área**

* [`RN-CAL-001` — Conservación de Fechas funcionales](#rn-cal-001--conservación-de-fechas-funcionales)
* [`RN-CAL-002` — Diferencia entre Fecha funcional y marca temporal técnica](#rn-cal-002--diferencia-entre-fecha-funcional-y-marca-temporal-técnica)
* [`RN-CAL-003` — Fechas oficiales](#rn-cal-003--fechas-oficiales)
* [`RN-CAL-004` — Fechas individuales](#rn-cal-004--fechas-individuales)
* [`RN-CAL-005` — Planificación mediante EventoCalendario](#rn-cal-005--planificación-mediante-eventocalendario)
* [`RN-CAL-006` — Reprogramación sin pérdida histórica](#rn-cal-006--reprogramación-sin-pérdida-histórica)
* [`RN-CAL-007` — Efectos de la reprogramación](#rn-cal-007--efectos-de-la-reprogramación)
* [`RN-CAL-008` — Planificación individual](#rn-cal-008--planificación-individual)
* [`RN-CAL-009` — Representación funcional mediante Fecha](#rn-cal-009--representación-funcional-mediante-fecha)
* [`RN-CAL-010` — Clasificación de Fecha](#rn-cal-010--clasificación-de-fecha)
* [`RN-CAL-011` — Multiplicidad histórica de Fecha](#rn-cal-011--multiplicidad-histórica-de-fecha)
* [`RN-CAL-012` — Conservación del histórico temporal](#rn-cal-012--conservación-del-histórico-temporal)
* [`RN-CAL-013` — Estado de Fecha](#rn-cal-013--estado-de-fecha)
* [`RN-CAL-014` — Precisión temporal](#rn-cal-014--precisión-temporal)
* [`RN-CAL-015` — Fecha funcional frente a marca temporal técnica](#rn-cal-015--fecha-funcional-frente-a-marca-temporal-técnica)
* [`RN-CAL-016` — Consulta temporal transversal y significado de los hechos](#rn-cal-016--consulta-temporal-transversal-y-significado-de-los-hechos)

#### RN-CAL-001 — Conservación de Fechas funcionales

**Enunciado:** las fechas que tengan significado funcional para el dominio deberán conservarse cuando sean necesarias para interpretar correctamente un hecho, condición, obligación o proceso.

**Conceptos relacionados:** Fecha, fecha funcional, histórico funcional.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

**Enunciado:** una marca temporal técnica de creación, modificación o eliminación lógica no deberá utilizarse como sustituto de una Fecha funcional cuando ambas representen hechos diferentes.

Las marcas temporales técnicas deberán permanecer diferenciadas de los hechos temporales que pertenezcan al dominio.

**Conceptos relacionados:** Fecha, fecha funcional, marca temporal técnica, trazabilidad.

**Relacionada con:** RN-CAL-015.

---

#### RN-CAL-003 — Fechas oficiales

**Enunciado:** cuando una Fecha haya sido determinada por una administración, organismo competente o TituloConvocatoriaExamen y produzca efectos sobre el proceso, deberá poder identificarse su carácter oficial y diferenciarse de las Fechas determinadas únicamente por la organización.

**Conceptos relacionados:** Fecha, fecha funcional, trazabilidad.

---

#### RN-CAL-004 — Fechas individuales

**Enunciado:** cuando una fecha aplicable a un AlumnoActa difiera de la fecha general correspondiente del Acta, deberá poder conservarse dicha fecha individual sin modificar la fecha general para los demás participantes.

**Conceptos relacionados:** Fecha, fecha individual, AlumnoActa, Acta.

---

#### RN-CAL-005 — Planificación mediante EventoCalendario

**Enunciado:** las actividades que requieran planificación temporal deberán poder representarse mediante EventoCalendario cuando sea necesario coordinar Fechas, duración, participantes, recursos, lugares, Recordatorios, Notificaciones u otra información operativa.

EventoCalendario no deberá sustituir el hecho funcional que origina la planificación.

**Conceptos relacionados:** EventoCalendario, Fecha, planificación, Recurso, Recordatorio, Notificacion.

---

#### RN-CAL-006 — Reprogramación sin pérdida histórica

**Enunciado:** la reprogramación de una actividad no deberá eliminar la información necesaria para conocer la planificación anterior cuando dicha información tenga relevancia funcional o histórica.

**Conceptos relacionados:** reprogramación, EventoCalendario, planificación, histórico funcional.

**Relacionada con:** RN-AUD-001.

---

#### RN-CAL-007 — Efectos de la reprogramación

**Enunciado:** cuando una reprogramación afecte a participantes, recursos, lugares, comunicaciones u otras condiciones relacionadas, deberán revisarse los elementos dependientes que resulten afectados.

**Conceptos relacionados:** reprogramación, EventoCalendario, Recurso, LugarPractica, LugarExamen, Notificacion.

**Relacionada con:** RN-REC-003, RN-NOT-006.

---

#### RN-CAL-008 — Planificación individual

**Enunciado:** la planificación específica de un AlumnoActa podrá diferir de la planificación general del Acta cuando dicha variación esté permitida.

La planificación individual no deberá modificar automáticamente la planificación de los demás participantes.

**Conceptos relacionados:** AlumnoActa, Acta, EventoCalendario, Fecha, fecha individual, planificación.

**Relacionada con:** RN-CAL-004.

---

#### RN-CAL-009 — Representación funcional mediante Fecha

**Enunciado:** los hechos temporales funcionales del dominio deberán representarse mediante Fecha y relacionarse con el concepto al que correspondan.

No deberán introducirse hechos temporales funcionalmente equivalentes mediante atributos específicos de cada concepto cuando puedan representarse correctamente mediante Fecha y su clasificación mediante Tipo, salvo que una regla de negocio o necesidad conceptual expresamente documentada determine lo contrario.

Esta regla establece el mecanismo funcional común de Fecha y no determina su representación física.

**Conceptos relacionados:** Fecha, fecha funcional, Tipo.

---

#### RN-CAL-010 — Clasificación de Fecha

**Enunciado:** toda Fecha funcional deberá disponer de un Tipo que determine su significado dentro del contexto al que se encuentra asociada.

**Conceptos relacionados:** Fecha, Tipo, fecha funcional.

---

#### RN-CAL-011 — Multiplicidad histórica de Fecha

**Enunciado:** un concepto podrá disponer de múltiples Fechas y podrá conservar varias Fechas del mismo Tipo cuando correspondan a hechos históricos diferentes.

No deberá establecerse una unicidad funcional general entre el concepto relacionado y la clasificación de Fecha mediante Tipo.

Las restricciones particulares deberán definirse mediante las reglas aplicables al contexto correspondiente.

**Conceptos relacionados:** Fecha, Tipo, histórico funcional.

---

#### RN-CAL-012 — Conservación del histórico temporal

**Enunciado:** la incorporación de una nueva Fecha del mismo Tipo no deberá sobrescribir, eliminar ni invalidar automáticamente una Fecha anterior cuando esta represente un hecho histórico válido.

**Conceptos relacionados:** Fecha, Tipo, histórico funcional.

**Relacionada con:** RN-CAL-001, RN-CAL-006, RN-AUD-001.

---

#### RN-CAL-013 — Estado de Fecha

**Enunciado:** el Estado de una Fecha deberá expresar su situación funcional y no deberá utilizarse por sí solo para determinar que dicha Fecha es la última existente de su Tipo.

La Fecha última, próxima, vigente o aplicable deberá determinarse conforme a:

* su Tipo;
* su valor temporal;
* su Estado;
* y las reglas funcionales correspondientes.

En el perfil vigente de DC-018 (§13.2), la situación funcional se interpreta mediante el Tipo del hecho y la actuación/contexto responsable conservados. No se define un Estado universal de Fecha ni se deduce su situación sólo de activo. Si un uso necesita una clasificación adicional persistente de situación, deberá justificarla y definir su catálogo y reglas en su ámbito antes de implementarla. La selección aplicable conserva contexto e histórico; no se resuelve únicamente por mayor id, última modificación o disponibilidad del registro.

**Conceptos relacionados:** Fecha, Tipo, situación funcional, Estado cuando esté definido para el uso, histórico funcional.

---

#### RN-CAL-014 — Precisión temporal

**Enunciado:** Fecha deberá permitir conservar la precisión temporal necesaria para representar correctamente el hecho funcional, incluida fecha y hora cuando el contexto lo requiera.

**Conceptos relacionados:** Fecha, planificación, EventoCalendario.

---

#### RN-CAL-015 — Fecha funcional frente a marca temporal técnica

**Enunciado:** los valores técnicos utilizados exclusivamente para registrar creación, modificación o eliminación lógica de registros no deberán sustituir ni generar automáticamente una Fecha funcional.

**Conceptos relacionados:** Fecha, fecha funcional, marca temporal técnica, trazabilidad.

**Relacionada con:** RN-CAL-002.

---

#### RN-CAL-016 — Consulta temporal transversal y significado de los hechos

**Enunciado:** la consulta del calendario deberá representar una visión temporal de los hechos y planificaciones pertinentes y autorizados, manteniendo la identidad, procedencia, significado y alcance temporal de sus fuentes. No deberá convertir toda Fecha en EventoCalendario ni duplicar el hecho funcional porque posea varias Fechas o eventos de coordinación.

La información presentada deberá distinguir previsión, confirmación, reprogramación, cancelación de planificación y realización efectiva cuando esos significados estén conservados y sean relevantes para el alcance solicitado. No se deducirá realización de la planificación ni disponibilidad, aptitud, asignación o ausencia de actividad de la mera presencia o ausencia de entradas. La cancelación de una planificación no eliminará por la consulta la actividad o su histórico.

La interpretación temporal respetará Tipo, precisión y contexto de cada Fecha y relación pertinente. Una fecha sin hora, hora desconocida o dato incompleto no se completarán ficticiamente para situarlos en una franja precisa. Criterios, intervalos, contextos o relaciones no ampliarán la autorización de los hechos, participantes, lugares, recursos o detalles presentados.

Un resultado sin coincidencias se referirá únicamente a criterios y alcance efectivamente consultados con fundamento suficiente. Recuperación parcial, información insuficiente o cobertura desconocida deberán comunicarse como límites y no como calendario vacío, disponibilidad confirmada o ausencia universal de planificación. Las limitaciones se comunicarán sin revelar existencia o contenido fuera de autorización.

Consultar no modificará Fechas, EventoCalendario, asignaciones, actividades, comunicaciones, Recordatorios, Notificaciones o hechos efectivos. Tampoco resolverá automáticamente incompatibilidades, reprogramará o reinterpretará usos históricos. Una vista actual o histórica deberá mantener el contexto con el que pueda sustentarse, sin reconstruir el pasado desde la última planificación ni imponer un historial o versión física universal.

**Conceptos relacionados:** calendario, Fecha, Tipo, EventoCalendario, planificación, actividad, participante, recurso, lugar e histórico temporal.

**Relacionada con:** RN-CAL-001/002/003/004/005/006/008/010/011/012/013/014/015, RN-SEG-001 y RN-AUD-001/002.

---

### 5.12. Documento y documentación

**Índice del área**

* [`RN-DOC-001` — Conservación de Documento necesario](#rn-doc-001--conservación-de-documento-necesario)
* [`RN-DOC-002` — Documento asociado a su contexto](#rn-doc-002--documento-asociado-a-su-contexto)
* [`RN-DOC-003` — Acreditación documental de requisito](#rn-doc-003--acreditación-documental-de-requisito)
* [`RN-DOC-004` — Titulación previa externa](#rn-doc-004--titulación-previa-externa)
* [`RN-DOC-005` — Acreditación del requisito médico](#rn-doc-005--acreditación-del-requisito-médico)
* [`RN-DOC-006` — Vigencia documental](#rn-doc-006--vigencia-documental)
* [`RN-DOC-007` — Documento oficial](#rn-doc-007--documento-oficial)
* [`RN-DOC-008` — Conservación de la evidencia utilizada](#rn-doc-008--conservación-de-la-evidencia-utilizada)
* [`RN-DOC-009` — Evidencia interna frente a Documento externo](#rn-doc-009--evidencia-interna-frente-a-documento-externo)
* [`RN-DOC-010` — Identidad funcional de Documento](#rn-doc-010--identidad-funcional-de-documento)
* [`RN-DOC-011` — Separación entre Documento y decisión funcional](#rn-doc-011--separación-entre-documento-y-decisión-funcional)
* [`RN-DOC-012` — Acreditación mediante varias evidencias](#rn-doc-012--acreditación-mediante-varias-evidencias)
* [`RN-DOC-013` — Resultado histórico de la acreditación](#rn-doc-013--resultado-histórico-de-la-acreditación)
* [`RN-DOC-014` — Conservación de la evidencia utilizada](#rn-doc-014--conservación-de-la-evidencia-utilizada)
* [`RN-DOC-015` — Separación entre Acreditacion, Reconocimiento y CumplimientoRequisito](#rn-doc-015--separación-entre-acreditacion-reconocimiento-y-cumplimientorequisito)
* [`RN-DOC-016` — Enlace como mecanismo de localización](#rn-doc-016--enlace-como-mecanismo-de-localización)
* [`RN-DOC-017` — Modificación de la localización y preservación de su significado](#rn-doc-017--modificación-de-la-localización-y-preservación-de-su-significado)
* [`RN-DOC-018` — Retirada: Modificación de datos registrados e identidad de Documento](#9-identificadores-retirados)

#### RN-DOC-001 — Conservación de Documento necesario

**Enunciado:** deberá conservarse el Documento necesario para acreditar, justificar o reconstruir aquellos hechos, condiciones o actuaciones del dominio que requieran soporte documental.

La conservación podrá corresponder a fichero digital, copia escaneada, imagen, referencia a archivo físico, referencia externa u otra modalidad admitida.

**Conceptos relacionados:** Documento, documentación acreditativa, trazabilidad, histórico funcional.

---

#### RN-DOC-002 — Documento asociado a su contexto

**Enunciado:** un Documento deberá poder relacionarse con el elemento o contexto del dominio al que corresponda cuando dicha relación sea necesaria para interpretar su finalidad.

La existencia de Documento no deberá implicar automáticamente aceptación, vigencia, reconocimiento ni satisfacción de un Requisito.

**Conceptos relacionados:** Documento, Alumno, AlumnoActa, Acta, requisito, cumplimiento de requisito.

---

#### RN-DOC-003 — Acreditación documental de requisito

**Enunciado:** cuando el cumplimiento de un requisito exija evidencia documental, no deberá considerarse satisfecho únicamente por la existencia de información declarada.

Deberá disponerse del Documento exigible o de otra evidencia válida admitida por las reglas aplicables.

**Conceptos relacionados:** requisito, cumplimiento de requisito, Documento, documentación acreditativa, información académica declarada.

**Relacionada con:** RN-ALU-011, RN-AUD-006.

---

#### RN-DOC-004 — Titulación previa externa

**Enunciado:** Cuando la titulación haya sido obtenida fuera del sistema deberá utilizarse el Documento u otra evidencia externa válida exigible.

**Conceptos relacionados:** titulación previa, Prerrequisito, Documento, Alumno.

**Relacionada con:** RN-ALU-010, RN-NOR-008.

---

#### RN-DOC-005 — Acreditación del requisito médico

**Enunciado:** cuando un Título o proceso exija un requisito médico, deberá poder comprobarse y, cuando proceda, acreditarse mediante reconocimiento, certificado, Documento u otra evidencia válida correspondiente.

**Conceptos relacionados:** requisito médico, Título, AlumnoActa, Normativa, Documento, evidencia, vigencia, Fecha.

---

#### RN-DOC-006 — Vigencia documental

**Enunciado:** cuando la validez de un Documento o acreditación esté limitada temporalmente, deberá comprobarse su vigencia en el momento en que resulte exigible.

**Conceptos relacionados:** Documento, vigencia, Fecha, Tipo.

---

#### RN-DOC-007 — Documento oficial

**Enunciado:** cuando un proceso dependa de un Documento emitido, reconocido o validado por un organismo competente, deberá conservarse la información necesaria para identificarlo y relacionarlo con el proceso correspondiente.

**Conceptos relacionados:** Documento, organismo competente, AlumnoActa, Acta, TituloConvocatoriaExamen, Normativa.

---

#### RN-DOC-008 — Conservación de la evidencia utilizada

**Enunciado:** cuando un Documento o antecedente haya sido utilizado para considerar satisfecho un Requisito, su sustitución posterior no deberá impedir determinar qué evidencia justificó el cumplimiento histórico cuando dicha información resulte relevante.

**Conceptos relacionados:** Documento, antecedente académico, cumplimiento de requisito, histórico funcional, trazabilidad.

**Relacionada con:** RN-AUD-001, RN-AUD-006.

---

#### RN-DOC-009 — Evidencia interna frente a Documento externo

**Enunciado:** cuando un hecho válido ya se encuentre registrado dentro de FAVM, no deberá exigirse artificialmente un Documento externo para acreditar el mismo hecho salvo que una regla aplicable lo exija expresamente.

Cuando el antecedente proceda de fuera de FAVM, podrá requerirse Documento u otra evidencia externa conforme a las condiciones aplicables.

**Conceptos relacionados:** Documento, evidencia interna, documentación externa, requisito, reconocimiento, histórico funcional.

---

#### RN-DOC-010 — Identidad funcional de Documento

**Enunciado:** `Documento` deberá conservar identidad funcional independiente de la ubicación física o lógica de su soporte. La pérdida, cambio o inaccesibilidad de un fichero, ruta o recurso enlazado no deberá eliminar ni reinterpretar automáticamente el Documento ni sus utilizaciones históricas.

**Conceptos relacionados:** Documento, soporte, Enlace, identidad documental e histórico funcional.

---

#### RN-DOC-011 — Separación entre Documento y decisión funcional

**Enunciado:** La existencia de un `Documento` no implicará por sí sola validez, vigencia, suficiencia, aceptación, reconocimiento ni cumplimiento. Estas consecuencias deberán determinarse por el concepto o proceso funcional responsable.

**Conceptos relacionados:** Documento, validez, vigencia, suficiencia, Acreditacion, Reconocimiento y CumplimientoRequisito.

---

#### RN-DOC-012 — Acreditación mediante varias evidencias

**Enunciado:** Una `Acreditacion` podrá utilizar cero o múltiples evidencias. Cuando intervengan varias evidencias deberá conservarse el conjunto efectivamente evaluado y la función desempeñada por cada una mediante `AcreditacionEvidencia`.

La ausencia de evidencias podrá conservarse cuando la acreditación termine pendiente, indeterminada o en otra situación que no permita concluir positivamente. Una acreditación positiva deberá respetar las reglas de suficiencia aplicables.

**Conceptos relacionados:** Acreditacion, AcreditacionEvidencia, evidencia, suficiencia y función probatoria.

---

#### RN-DOC-013 — Resultado histórico de la acreditación

**Enunciado:** Cada `Acreditacion` deberá conservar un resultado funcional clasificado mediante `Tipo` y las `Fecha` funcionales necesarias. Una acreditación negativa, pendiente o indeterminada no deberá transformarse retroactivamente en positiva por la aportación posterior de nuevas evidencias; la nueva comprobación deberá conservar su propia trazabilidad.

**Conceptos relacionados:** Acreditacion, resultado, Tipo, Fecha e histórico funcional.

---

#### RN-DOC-014 — Conservación de la evidencia utilizada

**Enunciado:** La renovación, sustitución o pérdida posterior de vigencia de un `Documento` u otra evidencia no deberá modificar la identidad de la evidencia que participó originalmente en una `Acreditacion`. La trazabilidad histórica deberá permitir reconstruir qué evidencia se utilizó y con qué función.

**Conceptos relacionados:** Documento, Acreditacion, AcreditacionEvidencia, evidencia e histórico funcional.

---

#### RN-DOC-015 — Separación entre Acreditacion, Reconocimiento y CumplimientoRequisito

**Enunciado:** `Acreditacion`, `Reconocimiento` y `CumplimientoRequisito` representan hechos funcionales distintos. Una acreditación podrá ser utilizada por un proceso asociado como fundamento de una decisión, pero no generará automáticamente un reconocimiento ni un cumplimiento de requisito.

La relación de fundamento vigente es `Reconocimiento 0..1 — 0..1 CumplimientoRequisito`, conforme a DC-004. Un cumplimiento puede proceder de acreditación directa sin Reconocimiento, y un Reconocimiento puede no producir cumplimiento. Cuando el contexto exija una decisión expresa de reconocimiento, ésta seguirá siendo necesaria; no se genera un Reconocimiento artificial ni se interpreta la acreditación como cumplimiento automático.

**Conceptos relacionados:** Acreditacion, Reconocimiento, CumplimientoRequisito, evidencia y decisión funcional.

---

#### RN-DOC-016 — Enlace como mecanismo de localización

**Enunciado:** `Enlace` deberá representar la localización o referencia de acceso a un recurso sin sustituir la identidad funcional del elemento relacionado. Cada Enlace corresponderá funcionalmente a un elemento asociado y se clasificará mediante `Tipo`. No será obligatorio conservar `Fecha` propias del Enlace salvo que una necesidad funcional posterior lo justifique.

**Conceptos relacionados:** Enlace, recurso referido, elemento asociado, Tipo, Fecha y localización.

**Documento externo y enlace estable:** el proyecto no modifica el contenido de un documento externo. Si ese contenido cambia fuera del Sistema y su enlace no cambia, no es necesario realizar acción alguna en el proyecto por ese motivo. No se exige detectar el cambio, actualizar datos internos, registrar una nueva versión o evidencia, copiar el recurso, modificar Enlace, generar Auditoria o reabrir/revisar acreditaciones o decisiones por el mero cambio externo. La referencia puede seguir utilizándose sin una actuación de mantenimiento causada únicamente por ese cambio.

---

#### RN-DOC-017 — Modificación de la localización y preservación de su significado

**Enunciado:** la modificación de un Enlace existente deberá conservar su identidad, su único elemento asociado y la identidad funcional del recurso referido en el alcance que resulte identificable según su modalidad y finalidad. La localización y, cuando proceda, su clasificación funcional principal mediante Tipo podrán ajustarse si la propuesta sigue siendo compatible con ese mismo Enlace y se preserva la interpretación de usos anteriores.

La actualización de una ruta o referencia de acceso no deberá sustituir silenciosamente el recurso, reasignar el Enlace a otro elemento asociado, fusionar identidades ni reinterpretar qué evidencia o localización se utilizó en una actuación anterior. La mera coincidencia de URL, ruta, etiqueta o nombre no acreditará identidad ni equivalencia funcional. Si la correspondencia del recurso o el significado de la propuesta son esencialmente ambiguos, no podrá aplicarse como mantenimiento de la misma referencia; un recurso o elemento asociado distinto requerirá su objetivo responsable.

La actuación requerirá autorización efectiva sobre modificación, Enlace y elemento asociado. Conservará el contenido anterior y el fundamento histórico necesarios para interpretar usos, independientemente de Auditoria y sin imponer copia íntegra de recursos, VersionEnlace, Fecha propia universal o mecanismo de versionado físico. Una localización nueva no reescribirá Documento, AcreditacionEvidencia, Acreditacion, Reconocimiento, CumplimientoRequisito o Resultados anteriores ni alterará automáticamente otras referencias.

Modificar el Enlace no acreditará por sí mismo existencia, accesibilidad, validez, vigencia, oficialidad, permiso de acceso, aceptación probatoria o cumplimiento. Los datos y comprobaciones exigibles dependerán de modalidad, función y contexto; no se impone comprobación remota, descarga o almacenamiento universal.

**Conceptos relacionados:** Enlace, elemento asociado, recurso referido, Tipo, Documento, histórico funcional.

**Relacionada con:** RN-DOC-010/011/014/016, RN-SEG-001, RN-AUD-001/002/003, RN-CFG-009.

---

### 5.13. Notificaciones y comunicaciones

**Índice del área**

* [`RN-NOT-001` — Notificacion vinculada a su origen](#rn-not-001--notificacion-vinculada-a-su-origen)
* [`RN-NOT-002` — Destinatarios mediante NotificacionDestinatario](#rn-not-002--destinatarios-mediante-notificaciondestinatario)
* [`RN-NOT-003` — Selección del canal efectivo](#rn-not-003--selección-del-canal-efectivo)
* [`RN-NOT-004` — Programación de notificaciones](#rn-not-004--programación-de-notificaciones)
* [`RN-NOT-005` — Resultado individual de la comunicación](#rn-not-005--resultado-individual-de-la-comunicación)
* [`RN-NOT-006` — Efectos de cambios sobre comunicaciones programadas](#rn-not-006--efectos-de-cambios-sobre-comunicaciones-programadas)
* [`RN-NOT-007` — Plantillas y notificaciones existentes](#rn-not-007--plantillas-y-notificaciones-existentes)
* [`RN-NOT-008` — PreferenciaComunicacion](#rn-not-008--preferenciacomunicacion)
* [`RN-NOT-009` — Conservación del destino utilizado](#rn-not-009--conservación-del-destino-utilizado)
* [`RN-NOT-010` — Diferenciación entre canal sugerido, previsto y efectivo](#rn-not-010--diferenciación-entre-canal-sugerido-previsto-y-efectivo)
* [`RN-NOT-011` — Clasificación y estado general de Notificacion](#rn-not-011--clasificación-y-estado-general-de-notificacion)
* [`RN-NOT-012` — Consulta autorizada de comunicaciones y su histórico](#rn-not-012--consulta-autorizada-de-comunicaciones-y-su-histórico)

#### RN-NOT-001 — Notificacion vinculada a su origen

**Enunciado:** cuando una Notificacion sea generada como consecuencia de un hecho o elemento del dominio, deberá poder determinarse su origen cuando dicha relación resulte necesaria para interpretar la comunicación.

**Conceptos relacionados:** Notificacion, origen de Notificacion, Acta, AlumnoActa, ActaPractica, TituloConvocatoriaExamen, Desplazamiento, EventoCalendario, Fecha.

---

#### RN-NOT-002 — Destinatarios mediante NotificacionDestinatario

**Enunciado:** toda Notificacion materializada para comunicación deberá disponer de uno o varios NotificacionDestinatario.

Cada NotificacionDestinatario deberá identificar un único destinatario y conservar la información individual necesaria para interpretar el envío.

Una misma Notificacion podrá producir resultados diferentes para distintos destinatarios.

**Conceptos relacionados:** Notificacion, NotificacionDestinatario, Persona, Usuario, Empresa, Centro.

---

#### RN-NOT-003 — Selección del canal efectivo

**Enunciado:** antes de realizar una comunicación deberá determinarse el canal efectivo aplicable a cada NotificacionDestinatario.

La selección deberá considerar, cuando corresponda:

* la Configuracion efectiva de la Empresa responsable;
* la habilitación o deshabilitación de la comunicación automática;
* los canales habilitados para la clasificación de comunicación correspondiente;
* PreferenciaComunicacion de la Persona cuando exista una particularización aplicable;
* los valores de Configuracion cuando no exista preferencia personal aplicable;
* los canales técnicamente disponibles;
* los datos de contacto existentes;
* las restricciones aplicables;
* la clasificación de la comunicación mediante Tipo;
* la obligatoriedad de la comunicación;
* y las demás reglas correspondientes.

Una preferencia personal aplicable deberá prevalecer sobre el valor por defecto de Empresa dentro de los límites permitidos, pero no podrá habilitar por sí sola un canal o una funcionalidad deshabilitados por Configuracion ni contradecir una obligación superior.

La inexistencia de una PreferenciaComunicacion o de una particularización personal aplicable deberá provocar la utilización del valor efectivo correspondiente de Configuracion, no la ausencia automática de comunicación.

La inexistencia de un canal permitido no deberá considerarse por sí sola autorización para utilizar un canal excluido. La existencia de un dato de contacto tampoco implicará automáticamente autorización para utilizar el canal asociado.

Un `NotificacionDestinatario` podrá existir sin canal efectivo mientras este todavía no haya sido resuelto o cuando no exista un canal válido aplicable. Cuando exista canal efectivo, deberá estar clasificado mediante exactamente un `Tipo`; antes de realizar la comunicación deberá haberse resuelto el canal aplicable.

**Conceptos relacionados:** NotificacionDestinatario, Persona, Empresa, PreferenciaComunicacion, Tipo, Configuracion, Email, Telefono, canal de comunicación, canal efectivo.

**Relacionada con:** RN-NOT-008, RN-CFG-001, RN-CFG-007, RN-CFG-008.
---

#### RN-NOT-004 — Programación de notificaciones

**Enunciado:** una Notificacion deberá poder programarse para un momento futuro cuando la comunicación deba producirse en función de una Fecha, EventoCalendario u otra condición temporal.

**Conceptos relacionados:** Notificacion, Fecha, EventoCalendario, Recordatorio, planificación.

---

#### RN-NOT-005 — Resultado individual de la comunicación

**Enunciado:** deberá poder determinarse el Resultado de la comunicación para cada NotificacionDestinatario.

Un intento fallido no deberá considerarse una entrega correcta.

Deberán poder conservarse, cuando corresponda:

* estado de comunicación, clasificado mediante `Tipo`;
* resultado vigente o consolidado, clasificado mediante `Tipo` cuando resulte aplicable;
* Fechas;
* canal efectivo;
* destino utilizado;
* lectura;
* confirmación;
* errores;
* intentos;
* reintentos;
* y demás información necesaria para interpretar el Resultado de la comunicación.

Estado y Resultado son nociones funcionales cuyos valores concretos deberán clasificarse mediante `Tipo`; no constituyen por sí mismos clases conceptuales independientes. Todo `NotificacionDestinatario` deberá disponer de exactamente un `Tipo` que determine su estado de comunicación vigente. El resultado de comunicación vigente o consolidado será opcional y, cuando exista, deberá estar determinado mediante exactamente un `Tipo`. El valor vigente o consolidado no deberá sobrescribir los hechos históricos necesarios para reconstruir intentos y Resultados anteriores.

**Conceptos relacionados:** NotificacionDestinatario, Tipo, estado de comunicación, resultado de comunicación, Fecha, canal efectivo, destino utilizado, trazabilidad.

---

#### RN-NOT-006 — Efectos de cambios sobre comunicaciones programadas

**Enunciado:** cuando cambie un hecho que haya originado una Notificacion pendiente o programada, deberá revisarse si la comunicación continúa siendo válida, necesita actualizarse o debe cancelarse.

**Conceptos relacionados:** Notificacion, origen de Notificacion, reprogramación, EventoCalendario.

**Relacionada con:** RN-CAL-007.

---

#### RN-NOT-007 — Plantillas y notificaciones existentes

**Enunciado:** la modificación posterior de una PlantillaNotificacion no deberá alterar automáticamente el contenido histórico de las Notificaciones ya generadas a partir de ella.

**Conceptos relacionados:** PlantillaNotificacion, Notificacion, histórico funcional.

**Relacionada con:** RN-AUD-001.

---

#### RN-NOT-008 — PreferenciaComunicacion

**Enunciado:** una Persona podrá disponer de cero o una PreferenciaComunicacion materializada que represente conjuntamente sus particularizaciones personales para las distintas clasificaciones y canales de comunicación.

PreferenciaComunicacion podrá organizar sus condiciones por clasificación de comunicación y canal identificados mediante Tipo y podrá establecer, entre otros aspectos:

* canales permitidos;
* canal o canales preferentes;
* canales excluidos;
* horario;
* prioridad;
* aceptación o rechazo de comunicaciones opcionales;
* restricciones;
* y demás condiciones admitidas.

Cuando no exista PreferenciaComunicacion o no exista una particularización personal aplicable al Tipo de comunicación, canal o condición evaluados, deberá utilizarse el valor efectivo correspondiente definido por Configuracion de la Empresa responsable.

Cuando PreferenciaComunicacion se materialice inicialmente para una Persona, podrá tomar como valores iniciales los definidos por la Configuracion efectiva de Empresa. Posteriormente podrá ser modificada por el Gestor autorizado o por la propia Persona mediante su Usuario autorizado cuando la Configuracion de Empresa habilite la autogestión y se cumplan las condiciones de autorización y ámbito.

El mantenimiento de PreferenciaComunicacion se resuelve según la Configuracion efectiva de la Empresa responsable y la autorización específica. En el alcance actual, la gestión corresponde al Gestor autorizado. Una Empresa podrá habilitar que una Persona mantenga sus propias preferencias mediante un Usuario autorizado y vinculado a ella; esa habilitación no concede permiso por sí sola. El Sistema comprobará por separado habilitación, identidad, vinculación con la Persona y ámbito permitido. Si la autogestión no está habilitada, la actuación corresponde al Gestor. La autogestión se limita a las preferencias propias y condiciones admitidas: no concede acceso a otras Personas, configuración general de Empresa ni delimitación de mensajes o destinatarios. Tampoco permite habilitar canales deshabilitados o contradecir obligaciones superiores. Los permisos de datos de contacto definidos en otros objetivos conservan su alcance.

No será obligatorio almacenar en la Persona valores idénticos a los valores por defecto de Empresa; podrán conservarse únicamente las particularizaciones personales necesarias y resolverse los valores ausentes mediante Configuracion.

La preferencia personal prevalecerá sobre el valor por defecto de Empresa cuando resulte aplicable, sin poder habilitar por sí sola un canal o funcionalidad deshabilitados por Configuracion ni contradecir una obligación superior.

La existencia de Email, Telefono u otro dato de contacto no implicará autorización automática para utilizarlo.

El contrato lógico vigente de reglas personales está definido en DC-026 §13.8, mediante contenido JSON lógico serializado en string. Su estructura, referencias Tipo y coherencia deben validarse conforme a ese contrato. No se eligen por ello columna JSON, motor o persistencia física, ni se declara implementado un validador. La ausencia de una particularización aplicable se resuelve mediante Configuracion; un contenido inválido o contradictorio no se trata como ausente para ignorar sus restricciones o autorizar una comunicación. Antes de aplicar una selección dependiente deberá resolverse esa insuficiencia.

**Conceptos relacionados:** Persona, Empresa, PreferenciaComunicacion, Tipo, Configuracion, Email, Telefono, canal de comunicación.

**Relacionada con:** RN-NOT-003, RN-CFG-001, RN-CFG-007, RN-CFG-008.
---

#### RN-NOT-009 — Conservación del destino utilizado

**Enunciado:** cuando resulte necesario para la trazabilidad, NotificacionDestinatario deberá conservar el destino efectivamente utilizado para realizar la comunicación.

Los cambios posteriores de Email, Telefono, preferencias, Configuracion o PlantillaNotificacion no deberán reinterpretar la comunicación histórica realizada.

**Conceptos relacionados:** NotificacionDestinatario, Email, Telefono, PreferenciaComunicacion, PlantillaNotificacion, destino utilizado, histórico funcional.


#### RN-NOT-010 — Diferenciación entre canal sugerido, previsto y efectivo

**Enunciado:** el canal sugerido por una `PlantillaNotificacion`, el canal previsto para un destinatario y el canal efectivo finalmente resuelto deberán mantenerse diferenciados cuando resulten aplicables.

`Notificacion` no deberá imponer un canal común a todos sus destinatarios. Cuando resulte funcionalmente necesario conservar una previsión individual, `NotificacionDestinatario` podrá disponer de cero o un canal previsto clasificado mediante `Tipo`. El canal sugerido de `PlantillaNotificacion` será opcional y, cuando exista, deberá estar clasificado mediante exactamente un `Tipo`. El canal efectivo de `NotificacionDestinatario` continuará siendo opcional hasta su resolución y, cuando exista, estará clasificado mediante exactamente un `Tipo`.

La sugerencia de la Plantilla no constituye una obligación: la resolución deberá seguir considerando Configuracion, PreferenciaComunicacion, restricciones, disponibilidad técnica, datos de contacto y reglas superiores.

**Conceptos relacionados:** PlantillaNotificacion, Notificacion, NotificacionDestinatario, Tipo, canal sugerido, canal previsto, canal efectivo, Configuracion, PreferenciaComunicacion.

---

#### RN-NOT-011 — Clasificación y estado general de Notificacion

**Enunciado:** toda `Notificacion` deberá disponer de exactamente un `Tipo` como `tipoComunicacion` y de exactamente un `Tipo` como `estadoNotificacion` vigente.

`tipoComunicacion` determinará la naturaleza funcional de la comunicación y deberá conservarse en la Notificacion aunque esta se haya generado a partir de una PlantillaNotificacion. Cuando exista PlantillaNotificacion de origen, su clasificación deberá ser compatible con la de la Notificacion y normalmente coincidir con ella, sin derivar retrospectivamente la clasificación histórica desde una plantilla que pueda modificarse posteriormente.

`estadoNotificacion` determinará la situación general vigente de la Notificacion y deberá mantenerse diferenciado del `estadoComunicacion` y del `resultadoComunicacion` de cada NotificacionDestinatario. La existencia de destinatarios con estados o resultados distintos no deberá provocar pérdida de su información individual.

Cada `PlantillaNotificacion` deberá disponer de exactamente un `Tipo` como `tipoComunicacion` y podrá disponer de cero o un `Tipo` como `canalSugerido`.

**Conceptos relacionados:** Notificacion, PlantillaNotificacion, NotificacionDestinatario, Tipo, tipoComunicacion, estadoNotificacion, estadoComunicacion, resultadoComunicacion.

---

#### RN-NOT-012 — Consulta autorizada de comunicaciones y su histórico

**Enunciado:** la consulta de comunicaciones deberá limitarse a la información funcional conservada y autorizada para el Usuario, la actuación y el ámbito solicitado. Deberá permitir interpretar Notificacion y NotificacionDestinatario sin confundir el estado general, el estado individual, los intentos y el Resultado vigente o consolidado.

La condición de destinatario, titular de una cuenta, Gestor u otro papel funcional no otorgará por sí sola acceso universal a contenido, destinos, otros destinatarios o histórico. Los criterios y relaciones de búsqueda no ampliarán la autorización. Las restricciones se comunicarán sin revelar información protegida; un ámbito solicitado que no pueda consultarse íntegramente no se presentará silenciosamente como completo.

La información histórica conservará su significado, procedencia, Fechas con su precisión, canal y destino efectivamente utilizados, y lectura o confirmación sólo cuando estén sustentadas. Los cambios posteriores de contactos, preferencias, Configuracion o plantillas no reinterpretarán lo comunicado. La ausencia de Resultado no equivaldrá a fallo, y la existencia de Notificacion, programación o intento no acreditará entrega, lectura o confirmación.

La consulta sin coincidencias requerirá recuperación suficiente para los criterios y el alcance efectivamente consultados. Fallo, parcialidad o cobertura desconocida deberán comunicarse como límites y no como ausencia de comunicaciones. No se reconstruirán hechos o versiones anteriores sin sustento disponible.

Consultar no enviará ni reintentará comunicaciones, no alterará estados, Resultados, destinos o preferencias, ni registrará automáticamente lectura o confirmación del destinatario. La trazabilidad exigible de la consulta no constituirá un nuevo hecho de entrega. El histórico funcional no se sustituirá por Auditoria, cuya consulta continuará reservada al Administrador del Sistema.

**Conceptos relacionados:** Usuario, Notificacion, NotificacionDestinatario, Tipo, Fecha, canal, destino, intento, Resultado, histórico funcional.

**Relacionada con:** RN-NOT-001/002/005/007/009/010/011, RN-SEG-001 y RN-AUD-001/002/003.

---

### 5.14. Economía

**Índice del área**

* [`RN-ECO-001` — Registro contable interno mediante ApunteContable](#rn-eco-001--registro-contable-interno-mediante-apuntecontable)
* [`RN-ECO-002` — Identificación mediante ApunteCausante](#rn-eco-002--identificación-mediante-apuntecausante)
* [`RN-ECO-002A` — Clasificación y trazabilidad económica directa](#rn-eco-002a--clasificación-y-trazabilidad-económica-directa)
* [`RN-ECO-003` — Diferencia entre precio del curso y tasa oficial](#rn-eco-003--diferencia-entre-precio-del-curso-y-tasa-oficial)
* [`RN-ECO-004` — Destino de la tasa oficial](#rn-eco-004--destino-de-la-tasa-oficial)
* [`RN-ECO-005` — Pago y ObligacionEconomica](#rn-eco-005--pago-y-obligacioneconomica)
* [`RN-ECO-006` — Pagos parciales](#rn-eco-006--pagos-parciales)
* [`RN-ECO-007` — Separación entre situación económica y situación académica final](#rn-eco-007--separación-entre-situación-económica-y-situación-académica-final)
* [`RN-ECO-008` — Ajustes sin modificación retroactiva](#rn-eco-008--ajustes-sin-modificación-retroactiva)
* [`RN-ECO-009` — Efectos económicos de AlumnoActaTraslado](#rn-eco-009--efectos-económicos-de-alumnoactatraslado)
* [`RN-ECO-010` — Efectos económicos del cambio de titulación](#rn-eco-010--efectos-económicos-del-cambio-de-titulación)
* [`RN-ECO-011` — Pago externo](#rn-eco-011--pago-externo)
* [`RN-ECO-012` — Consecuencias económicas de recursos y logística](#rn-eco-012--consecuencias-económicas-de-recursos-y-logística)
* [`RN-ECO-013` — Retribución vinculada a participación](#rn-eco-013--retribución-vinculada-a-participación)


#### RN-ECO-001 — Registro contable interno mediante ApunteContable

**Enunciado:** los hechos económicos que requieran registro dentro del ámbito contable interno de FAVM deberán poder representarse mediante ApunteContable.

La existencia de un hecho económico o de un Pago no implicará automáticamente la existencia de ApunteContable cuando la transacción se produzca completamente fuera del circuito económico interno.

**Conceptos relacionados:** ApunteContable, Pago, ObligacionEconomica, AlumnoActa, Acta, Empresa.

**Desarrollo relacionado:** RF-ECO-001 y CU-102 — Registrar un movimiento económico interno. El registro manual inicial y el derivado usan la misma clase conforme a DC-027 §7.4; no equivalen por sí solos a registrar un Pago o una obligación. El flujo responsable permanece en CU-102, sin reproducir aquí su procedimiento.

---

#### RN-ECO-002 — Identificación mediante ApunteCausante

**Enunciado:** todo ApunteContable deberá disponer de al menos un ApunteCausante que permita explicar su origen o finalidad.

Cuando un ApunteContable disponga de varios ApunteCausante, exactamente uno deberá identificarse como principal.

Los restantes podrán mantenerse como secundarios, imputaciones, recursos, contextos organizativos u otras funciones económicamente significativas. La función de cada ApunteCausante deberá clasificarse mediante Tipo y podrá conservarse además un motivo clasificado mediante Tipo cuando resulte necesario.

La existencia de varios causantes no deberá provocar la duplicación artificial del ApunteContable.

**Conceptos relacionados:** ApunteContable, ApunteCausante, causante principal, trazabilidad económica.

**Desarrollo relacionado:** RF-ECO-002 y CU-102 aplican esta principalidad también al registro manual. La cuantía atribuible no se obtiene sumando el importe íntegro por cada causante; alcance y reparto conservan su contrato en DC-027.

---

#### RN-ECO-002A — Clasificación y trazabilidad económica directa

**Enunciado:** las dimensiones variables de los hechos económicos deberán clasificarse mediante el mecanismo común `Tipo` sin transformarse en clases independientes. Deberán mantenerse diferenciadas la naturaleza y el concepto económico de ApunteContable, la función y el motivo de ApunteCausante, la forma de pago y el estado de validación de Pago, y los Estados aplicables a ObligacionEconomica y PagoObligacion cuando correspondan.

La existencia de navegación indirecta hacia un elemento del dominio no impedirá conservarlo directamente mediante ApunteCausante cuando la relación resulte necesaria para trazabilidad, imputación, consulta, agregación o análisis económico.

**Conceptos relacionados:** Tipo, ApunteContable, ApunteCausante, Pago, ObligacionEconomica, PagoObligacion.

**Desarrollo relacionado:** RF-ECO-002A y CU-102; las clasificaciones y referencias económicas conservan dimensiones distintas. DOM-004 mantiene los valores de Tipo y DC-027 el contrato de atribución directa, sin duplicar sus catálogos en esta regla.

#### RN-ECO-003 — Diferencia entre precio del curso y tasa oficial

**Enunciado:** el precio establecido para participar en un Acta deberá diferenciarse de las tasas oficiales exigidas por una administración u organismo competente.

**Conceptos relacionados:** precio del curso, tasa oficial, Acta, AlumnoActa, Empresa.

---

#### RN-ECO-004 — Destino de la tasa oficial

**Enunciado:** una tasa oficial no deberá considerarse automáticamente ingreso de la Empresa o Centro cuando corresponda económicamente a una administración u organismo externo.

**Conceptos relacionados:** tasa oficial, Empresa, Centro, Pago.

---

#### RN-ECO-005 — Pago y ObligacionEconomica

**Enunciado:** la aplicación total o parcial de un Pago a una ObligacionEconomica deberá representarse mediante PagoObligacion.

Un Pago podrá existir sin PagoObligacion cuando no exista una ObligacionEconomica previa aplicable o cuando el recorrido económico real admitido permita registrarlo de forma independiente. Cuando un Pago se aplique total o parcialmente a una ObligacionEconomica, la aplicación deberá representarse mediante PagoObligacion, conservando cuando corresponda el importe aplicado.

Una ObligacionEconomica podrá ser satisfecha mediante uno o varios Pagos.

La existencia de un Pago no deberá implicar automáticamente la satisfacción completa de una ObligacionEconomica.

**Conceptos relacionados:** Pago, PagoObligacion, ObligacionEconomica, AlumnoActa, tasa oficial, precio del curso.

---

#### RN-ECO-006 — Pagos parciales

**Enunciado:** cuando una ObligacionEconomica admita Pagos parciales, la existencia de un Pago no deberá interpretarse automáticamente como satisfacción completa de dicha ObligacionEconomica.

El Estado económico correspondiente deberá derivarse del conjunto de hechos económicos aplicables y no únicamente de la existencia de un Pago.

**Conceptos relacionados:** Pago, PagoObligacion, ObligacionEconomica, Estado, estado económico, AlumnoActa.

---

#### RN-ECO-007 — Separación entre situación económica y situación académica final

**Enunciado:** la situación o Estado económico de un AlumnoActa deberá mantenerse diferenciado de su situación académica final.

La modificación de una dimensión no deberá implicar automáticamente la modificación de la otra salvo que una regla específica establezca una dependencia funcional.

La situación económica deberá derivarse de los hechos económicos correspondientes y no sustituir dichos hechos como histórico.

**Conceptos relacionados:** AlumnoActa, Estado, estado económico, situación académica final, ObligacionEconomica, Pago.

---

#### RN-ECO-008 — Ajustes sin modificación retroactiva

**Enunciado:** las devoluciones, compensaciones, correcciones o ajustes económicos deberán registrarse sin modificar retroactivamente ApuntesContables y demás hechos económicos históricos cuando sea necesario conservar la trazabilidad económica.

**Conceptos relacionados:** ApunteContable, Pago, ObligacionEconomica, histórico funcional, trazabilidad.

**Relacionada con:** RN-AUD-001.

---

#### RN-ECO-009 — Efectos económicos de AlumnoActaTraslado

**Enunciado:** cuando un AlumnoActaTraslado produzca consecuencias económicas deberán determinarse y conservarse los nuevos hechos económicos necesarios sin eliminar ni modificar la información económica correspondiente al AlumnoActa de origen.

Las compensaciones, devoluciones, diferencias o ajustes deberán mantenerse de forma trazable.

**Conceptos relacionados:** AlumnoActaTraslado, AlumnoActa, ObligacionEconomica, Pago, ApunteContable, ApunteCausante, histórico funcional.

**Relacionada con:** RN-ALU-004, RN-ALU-005.

---

#### RN-ECO-010 — Efectos económicos del cambio de titulación

**Enunciado:** cuando un cambio de titulación modifique las obligaciones económicas aplicables al AlumnoActa o al nuevo contexto formativo, deberán reflejarse las diferencias correspondientes sin alterar retroactivamente los hechos económicos anteriores.

**Conceptos relacionados:** cambio de titulación, AlumnoActa, Título, ObligacionEconomica, Pago, ApunteContable, ApunteCausante, histórico funcional.

**Relacionada con:** RN-ALU-006, RN-ALU-007.

---

#### RN-ECO-011 — Pago externo

**Enunciado:** un Pago podrá producirse completamente fuera de FAVM cuando corresponda a una obligación satisfecha directamente ante una administración, organismo u otro tercero.

En estos casos FAVM podrá conservar el Pago, su referencia o Documento acreditativo sin generar artificialmente un ApunteContable cuando el hecho no afecte al circuito económico interno de FAVM.

**Conceptos relacionados:** Pago, Documento, ObligacionEconomica, tasa oficial, ApunteContable.

---

#### RN-ECO-012 — Consecuencias económicas de recursos y logística

**Enunciado:** la utilización, mantenimiento o Desplazamiento de recursos podrá producir consecuencias económicas que deberán poder relacionarse con los elementos funcionales que las originan.

Podrán actuar como causantes, entre otros:

* Acta;
* ActaPractica;
* ActaInstructor;
* AlumnoActaInstructor;
* ActaPracticaInstructor;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Documento;
* u otros conceptos relevantes.

La existencia de varios conceptos relacionados con un mismo hecho económico no deberá generar ApuntesContables duplicados cuando representen el mismo hecho económico.

La relación con los distintos contextos deberá conservarse mediante ApunteCausante cuando corresponda.

**Conceptos relacionados:** ApunteContable, ApunteCausante, Buque, Vehiculo, Remolque, Desplazamiento, Instructor.

**Relacionada con:** RN-ECO-002.

**Aplicación al combustible:** sólo se recoge el gasto realizado que el Gestor decida indicar, conforme a CU-012 §3.4 y al procedimiento económico pertinente; CU-102 cubre el movimiento interno manual. No se controla consumo ni se exige gasto por cada traslado. La ausencia de ese registro no demuestra gasto cero ni cobertura completa. Conservar el gasto no genera por sí solo Pago u obligación. Habilitación y autorización siguen DC-002 y los recorridos responsables. No se crea una clase o requisito de combustible por este ejemplo.

---

#### RN-ECO-013 — Retribución vinculada a participación

**Enunciado:** una retribución a Instructor deberá poder relacionarse con la participación o trabajo concreto que la justifica.

La existencia de Instructor o su relación general con una Empresa no implicará por sí sola derecho a una retribución concreta.

La consecuencia económica deberá mantenerse diferenciada de la participación funcional que la origina.

**Conceptos relacionados:** Instructor, ActaInstructor, AlumnoActaInstructor, ActaPracticaInstructor, ApunteContable, ApunteCausante.

---

### 5.15. Configuracion y clasificación

**Índice del área**

* [`RN-CFG-001` — Configuracion dentro de límites permitidos](#rn-cfg-001--configuracion-dentro-de-límites-permitidos)
* [`RN-CFG-002` — Conservación histórica de valores procedentes de Configuracion](#rn-cfg-002--conservación-histórica-de-valores-procedentes-de-configuracion)
* [`RN-CFG-003` — Utilización de Tipo para clasificación](#rn-cfg-003--utilización-de-tipo-para-clasificación)
* [`RN-CFG-004` — Jerarquía de Tipo](#rn-cfg-004--jerarquía-de-tipo)
* [`RN-CFG-005` — Extensión de clasificaciones](#rn-cfg-005--extensión-de-clasificaciones)
* [`RN-CFG-006` — Tipo no sustituye conceptos de dominio](#rn-cfg-006--tipo-no-sustituye-conceptos-de-dominio)
* [`RN-CFG-007` — Resolución mediante Configuracion asignada y fallback](#rn-cfg-007--resolución-mediante-configuracion-asignada-y-fallback)
* [`RN-CFG-008` — Habilitación de funcionalidades opcionales mediante Configuracion](#rn-cfg-008--habilitación-de-funcionalidades-opcionales-mediante-configuracion)
* [`RN-CFG-009` — Validez contextual de un Tipo para su elemento asociado](#rn-cfg-009--validez-contextual-de-un-tipo-para-su-elemento-asociado)
* [`RN-CFG-010` — Política de extensión de las ramas de Tipo](#rn-cfg-010--política-de-extensión-de-las-ramas-de-tipo)
* [`RN-CFG-011` — Catálogo base reproducible de Tipo](#rn-cfg-011--catálogo-base-reproducible-de-tipo)
* [`RN-CFG-012` — Actualización segura del catálogo base](#rn-cfg-012--actualización-segura-del-catálogo-base)
* [`RN-CFG-013` — Administración diferenciada de Tipo](#rn-cfg-013--administración-diferenciada-de-tipo)
* [`RN-CFG-014` — Origen, protección y editabilidad de los nodos de Tipo](#rn-cfg-014--origen-protección-y-editabilidad-de-los-nodos-de-tipo)
* [`RN-CFG-015` — Particularización de opciones de Tipo por Empresa](#rn-cfg-015--particularización-de-opciones-de-tipo-por-empresa)

#### RN-CFG-001 — Configuracion dentro de límites permitidos

**Enunciado:** la Configuracion solo podrá modificar aquellos aspectos del dominio cuya variación esté permitida por las reglas de negocio y la Normativa aplicable.

La Configuracion no podrá reducir, eliminar ni convertir en opcional un requisito mínimo obligatorio.

Los valores fijos, por defecto o variables cuya definición corresponda a un ajuste configurable del proyecto se coordinan desde Configuracion, con definición, clase de contenido, ámbito y condiciones de variación conocidos. Los ámbitos responsables no mantienen copias editables independientes o literales de negocio contradictorios con el valor efectivo. Esto incluye las elecciones configurables de precisión y cálculo; los hechos e importes propios de cada actuación conservan sus fuentes y no se convierten por ello en parámetros generales.

Un valor fijo no admite modificación ordinaria; un valor variable sólo puede modificarse dentro del contrato y autorización correspondientes. La posibilidad de particularizarlo y su necesidad en general o para un uso se determinan expresamente. El acceso común a la configuración no concede facultad universal para editarla ni para alterar la definición de un parámetro.

Configuracion también centraliza las modalidades funcionales, factores e importes configurables y opciones soportadas de presentación de cada Empresa: colores, formas, disposición, detalle, idiomas y formatos. Los ajustes específicos se definen con contrato y ámbito, sin sustituir los hechos de negocio ni las concesiones de Roles/Permisos. La adaptación visual no altera identidad, significado de resultados o validaciones funcionales.

**Conceptos relacionados:** Configuracion, Normativa, requisito mínimo.

**Relacionada con:** RN-NOR-006, RN-NOR-007.

---

#### RN-CFG-002 — Conservación histórica de valores procedentes de Configuracion

**Enunciado:** cuando valores procedentes de Configuracion hayan determinado las condiciones de un hecho histórico, los cambios posteriores de Configuracion no deberán impedir conocer o interpretar las condiciones que resultaban aplicables cuando dicho hecho se produjo.

La conservación histórica no implica necesariamente duplicar o versionar íntegramente la Configuracion cuando el mismo resultado pueda garantizarse mediante la materialización de los valores o referencias necesarias.

Cuando influyan en el resultado, deberán conservarse los valores efectivamente aplicados, su procedencia y condiciones pertinentes, incluidas las elecciones configurables de cálculo. Una operación deberá utilizar condiciones relacionadas coherentes; consultar el hecho anterior no volverá a resolverlas desde la configuración actual. Un cambio posterior rige actuaciones futuras o reevaluaciones expresas, sin reescribir automáticamente resultados anteriores.

**Conceptos relacionados:** Configuracion, configuración efectiva, histórico funcional, trazabilidad.

**Relacionada con:** RN-AUD-001, RN-ORG-004, RN-ACT-003.

---

#### RN-CFG-003 — Utilización de Tipo para clasificación

**Enunciado:** `Tipo` deberá utilizarse cuando una diferencia entre valores o funciones corresponda realmente a una clasificación extensible y los valores clasificados no necesiten identidad, relaciones, histórico o comportamiento funcional propios que justifiquen un concepto independiente.

La utilización de Tipo deberá responder a una necesidad de clasificación y no al mero hecho de que un valor pueda variar o configurarse.

**Conceptos relacionados:** Tipo, clasificación, extensibilidad.

**Relacionada con:** RN-CFG-004, RN-CFG-005, RN-CFG-006.

---

#### RN-CFG-004 — Jerarquía de Tipo

**Enunciado:** las clasificaciones que necesiten organización jerárquica deberán utilizar la jerarquía autorreferenciada de `Tipo` cuando este sea el mecanismo de clasificación aplicable.

No deberán reintroducirse `Grupo` ni `Subgrupo` como conceptos generales para representar niveles de dicha jerarquía.

La jerarquía no deberá imponer un número fijo de niveles.

**Conceptos relacionados:** Tipo, jerarquía de Tipo, clasificación.

---

#### RN-CFG-005 — Extensión de clasificaciones

**Enunciado:** la incorporación de nuevos valores de clasificación no deberá requerir modificar la estructura conceptual del dominio cuando dichos valores pertenezcan legítimamente a una clasificación extensible existente.

Las nuevas hojas o distinciones legítimas de una clasificación existente deberán poder incorporarse mediante datos de catálogo, sin cambios de código de aplicación para añadir cada opción. Los elementos asociados deberán reconocerlas en las selecciones futuras cuando cumplan la política de extensión y las reglas de selección aplicables; sus opciones no deberán depender de una enumeración cerrada programada para cada campo.

La aparición de un concepto que necesite identidad o responsabilidades propias no deberá resolverse artificialmente incorporándolo como nuevo valor de Tipo. Un comportamiento funcional nuevo requiere su definición correspondiente y no se obtiene automáticamente al crear una hoja.

**Conceptos relacionados:** Tipo, clasificación, extensibilidad.

---

#### RN-CFG-006 — Tipo no sustituye conceptos de dominio

**Enunciado:** `Tipo` no deberá utilizarse para sustituir un concepto que necesite identidad, relaciones o comportamiento funcional propios.

**Conceptos relacionados:** Tipo, clasificación, extensibilidad.

---

#### RN-CFG-007 — Resolución mediante Configuracion asignada y fallback

**Enunciado:** los valores configurables aplicables a una Empresa deberán resolverse a partir de su única Configuracion asignada.

Cuando la Configuracion asignada sea la Configuracion general `1`, se utilizarán los valores definidos en ella.

Cuando la Configuracion asignada sea específica:

* se utilizarán prioritariamente los valores definidos en dicha Configuracion;
* y, para los valores no definidos, se consultará la Configuracion general `1`.

La consulta de la Configuracion general `1` como fallback no deberá interpretarse como una segunda Configuracion asignada a la Empresa.

La resolución resultante constituye la configuración efectiva y no una nueva Configuracion independiente.

Un valor propio válido false o cero está definido y conserva su precedencia; no se interpreta como ausencia. Un valor propio presente pero inválido o no permitido no se omite para aplicar el fallback: impide acreditar esa resolución hasta su tratamiento responsable. La ausencia sólo es admisible cuando el contrato del parámetro y el uso lo permiten; no se sustituye un dato imprescindible por un valor supuesto.

Cada resultado deberá mantener el origen propio o general pertinente. Una Configuracion específica puede ser compartida: cambiar su contenido afecta a las Empresas que resuelvan ese contenido desde ella y no se considera una particularización exclusiva por haberse solicitado desde una sola Empresa.

**Conceptos relacionados:** Empresa, Configuracion, Configuracion general, Configuracion específica, Configuracion asignada, configuración efectiva, precedencia de Configuracion.

**Relacionada con:** RN-ORG-003, RN-CFG-001, RN-CFG-002.

---

#### RN-CFG-008 — Habilitación de funcionalidades opcionales mediante Configuracion

**Enunciado:** cuando una funcionalidad del sistema haya sido definida expresamente como configurable, su disponibilidad para una Empresa deberá poder determinarse mediante la configuración efectiva de dicha Empresa.

Una funcionalidad configurable podrá resultar:

* habilitada;
* o deshabilitada

conforme al valor efectivo resuelto mediante la Configuracion asignada y, cuando corresponda, el fallback hacia la Configuracion general `1`.

La deshabilitación de una funcionalidad deberá afectar únicamente al ámbito funcional expresamente definido como opcional.

No deberá interpretarse como:

* satisfacción automática de obligaciones;
* inexistencia de hechos reales producidos fuera de FAVM;
* eliminación de información histórica;
* modificación de hechos ya consolidados;
* autorización para incumplir requisitos obligatorios;
* ni desactivación implícita de otras funcionalidades relacionadas.

Una Configuracion no podrá deshabilitar una funcionalidad cuando su utilización resulte obligatoria por:

* Normativa;
* requisito mínimo;
* regla de negocio no configurable;
* o cualquier otra obligación superior aplicable.

La posibilidad de habilitar o deshabilitar una funcionalidad deberá estar expresamente definida para dicho ámbito.

En el ámbito de comunicaciones, la Configuracion de Empresa podrá definir expresamente si la comunicación automática está habilitada o deshabilitada y qué canales se encuentran habilitados para cada clasificación de comunicación, siempre dentro de los límites funcionales y obligaciones superiores aplicables.

La mera existencia de un valor en Configuracion no deberá permitir desactivar arbitrariamente cualquier comportamiento del sistema.

Los cambios posteriores en la habilitación de una funcionalidad deberán afectar a las actuaciones futuras conforme a las reglas aplicables y no deberán reinterpretar automáticamente los hechos históricos producidos bajo una configuración anterior.

La disponibilidad efectiva deberá respetarse al ofrecer y ejecutar actuaciones, tareas o integraciones del ámbito; ocultar una opción no basta. Un valor efectivo false es una decisión definida, no ausencia que deba heredar true. Habilitar una función no concede Roles o Permisos ni incorpora una capacidad inexistente. Cambiar un perfil compartido exige considerar a las Empresas afectadas; deshabilitar no cancela por sí solo actuaciones en curso ni resuelve sus dependencias sin reglas propias.

Auditoria constituye una aplicación expresa: una Empresa puede no utilizar su operativa opcional desde el inicio, bajo determinación del Administrador del Sistema y dentro de las obligaciones aplicables. No se generan Auditorias ficticias de ese periodo. Si ya había auditabilidad efectiva, su retirada queda sometida a RN-AUD-018/019/020, aunque se solicite mediante valores generales, específicos o un cambio de perfil. El histórico funcional exigible y la consulta autorizada de Auditorias anteriores conservan su responsabilidad.

La aplicabilidad y obligatoriedad de campos, relaciones y registros dependientes de un ámbito se resolverá según Empresa, configuración efectiva, modalidad y contexto. No se exigirá la información que corresponda exclusivamente a un ámbito deshabilitado o a una modalidad no utilizada, ni se suplirá con datos ficticios. Si resulta aplicable, se cumplirán los datos y condiciones exigibles. Las garantías comunes de identidad e integridad conservan su alcance. La obligación de un valor en la configuración general no implica obligatoriedad universal de un dato de negocio.

Esta condición rige pantallas, componentes, acciones, archivos y salidas generadas, consultas ordinarias, validaciones, altas y modificaciones. La estructura de datos deberá admitir las ausencias legítimas y exigir lo aplicable; cambiar Configuracion no crea otra base de datos por Empresa ni elimina registros históricos. Activar después no convierte en inválido un registro anterior válido bajo sus condiciones.

Los ámbitos confirmados incluyen control de Buques, contabilidad/control económico, modalidad de resultados por materias/módulos o sólo final, atención individual AlumnoActaInstructor, IVA, gastos fijos y porcentajes de imputación, y registro voluntario del gasto de combustible de Desplazamientos, sin control de consumo. Las opciones específicas y de presentación se coordinan mediante Configuracion conforme a RN-CFG-001; su alcance y dependencias se desarrollan una sola vez en DC-002 §14.2.2.

La habilitación por Empresa, la modalidad y la autorización del Usuario son condiciones distintas y acumulativas para las actuaciones ordinarias. La configuración de presentación no concede acceso. Los mecanismos propios de desactivación protegida de Auditoria no se trasladan automáticamente a los demás ámbitos.

**Conceptos relacionados:** Configuracion, configuración efectiva, Empresa, funcionalidad configurable, habilitación funcional, histórico funcional.

**Relacionada con:** RN-CFG-001, RN-CFG-002, RN-CFG-007, RN-ORG-003, RN-ORG-004.

---

#### RN-CFG-009 — Validez contextual de un Tipo para su elemento asociado

**Enunciado:** la existencia y actividad de un nodo `Tipo` no implicarán por sí solas que dicho nodo sea válido para cualquier concepto, relación u operación que utilice la infraestructura de clasificación.

Cuando un elemento asociado requiera restricciones propias deberá poder determinarse, con el detalle necesario:

* la rama o ancestro admitido;
* la profundidad o conjunto de profundidades admisibles cuando resulte relevante;
* el subconjunto permitido;
* si pueden seleccionarse nodos que dispongan de descendientes;
* la disponibilidad aplicable;
* y las demás reglas específicas del contexto.

Cada elemento asociado deberá tener documentados la clasificación general, su significado, la rama o anclaje de uso y las opciones iniciales, distinguiendo agrupadores y hojas seleccionables. Las denominaciones y descripciones deberán permitir comprender el ámbito de uso sin conocer códigos auxiliares.

Para elementos asociados de valores finales se ofrecerán las hojas admitidas y disponibles, sin imponer una profundidad universal. La selección de nodos con descendientes deberá estar expresamente prevista por el elemento asociado. Si una ampliación convierte una hoja utilizada en nodo con descendientes, se comprobará su efecto sobre nuevas selecciones y se conservará la interpretación de las referencias anteriores.

La seleccionabilidad no deberá resolverse mediante una regla universal que obligue a que un nodo sea siempre seleccionable o siempre agrupador para todos los elementos asociados. Los anclajes, agrupadores y grupos superiores documentados constituyen referencias iniciales adaptables. Cuando sean configurables, Configuracion efectiva determinará los utilizados para cada Empresa y contexto, conservando responsabilidad del uso y referencias previas; no se impone una ruta física fija para toda instalación.

La función agrupador/valor se determina para el uso por reglas de rama y excepciones, no por longitud/prefijo del codigo o profundidad. Un agrupador vacío sigue fuera de selección final aunque sea hoja. Para valores finales se requieren conjuntamente función de valor, terminación admitida, pertenencia y disponibilidad; nodos con descendientes solo cuando se admitan expresamente. Anclaje, grupos superiores y modo de selección se resuelven por definición/configuración del uso, sin seleccionabilidad global ni representación física impuestas.

La jerarquía deberá ser acíclica y mantener cero o un padre por nodo, sin autopadre; se admiten varias raíces. En modo agrupaciones o mixto únicamente se admiten los grupos/nodos previstos para ese uso, incluido el anclaje solo cuando corresponda. Un grupo vacío podrá seleccionarse como grupo si está expresamente admitido; no como valor final por carecer de hijos. Si falta información esencial de anclaje, función o modo, no se considerará admisible todo el catálogo ni se reparará una contradicción mediante un fallback supuesto.

**Conceptos relacionados:** Tipo, elemento que utiliza Tipo, rama, jerarquía, clasificación, selección contextual.

**Relacionada con:** RN-CFG-003, RN-CFG-004, RN-CFG-005.

---

#### RN-CFG-010 — Política de extensión de las ramas de Tipo

**Enunciado:** cada rama de `Tipo` que pueda evolucionar deberá disponer de una política de extensión coherente con su responsabilidad funcional.

La política deberá permitir distinguir, cuando corresponda, ramas o nodos:

* estructurales o troncales;
* estándar ampliables;
* extensibles por instalación;
* particularizables por Empresa;
* alimentados por fuente externa o normativa;
* o restringidos por el elemento asociado.

La extensibilidad general de `Tipo` no deberá interpretarse como autorización para modificar de la misma forma todas las ramas ni todos sus nodos.

**Conceptos relacionados:** Tipo, rama, extensibilidad, catálogo, Empresa, fuente externa, Normativa.

**Relacionada con:** RN-CFG-005, RN-CFG-009.

---

#### RN-CFG-011 — Catálogo base reproducible de Tipo

**Enunciado:** el sistema deberá disponer de una definición vigente del catálogo base de `Tipo` necesaria para que una instalación pueda comenzar a operar con las ramas y nodos estándar requeridos por los elementos asociados activos.

El catálogo base deberá:

* derivarse de necesidades y elementos asociados vigentes;
* disponer de identidad funcional estable suficiente para sus nodos de referencia;
* poder provisionarse de forma reproducible;
* y no construirse mediante copia automática del catálogo histórico de versiones anteriores.

La definición documental deberá diferenciar, para cada clasificación, su descripción general, anclaje, elementos asociados y campos de uso, agrupadores, opciones iniciales con significado, reglas de selección, política de ampliación y conservación histórica. Las opciones iniciales no constituyen un conjunto cerrado que obligue a modificar código al ampliarlo legítimamente.

La existencia del catálogo base no impedirá las extensiones admitidas por las reglas de cada rama. El catálogo deberá aportar opciones y agrupaciones iniciales suficientes para comenzar a utilizar el proyecto prácticamente desde el primer día; no obliga a la Empresa a definir todos los tipos desde cero ni a utilizar todas las funcionalidades. Los códigos iniciales, hojas y agrupaciones son adaptables conforme a RN-CFG-013/014/015. Configuracion determinará las funcionalidades utilizadas y los valores/ramas aplicables por contexto; disponer del catálogo no habilita por sí solo funcionalidades.

La creación de la futura tabla Tipo no cerrará el catálogo. Durante el desarrollo y después de su utilización podrán cambiar opciones, códigos, nombres, agrupadores y anclajes mediante las actuaciones responsables, conservando la correspondencia y la interpretación de referencias anteriores. La definición documental inicial de DOM-004 es un punto de partida modificable, no una enumeración física inmutable.

**Conceptos relacionados:** Tipo, catálogo base, rama, nodo estándar, identidad estable, instalación.

**Relacionada con:** RN-CFG-005, RN-CFG-010.

---

#### RN-CFG-012 — Actualización segura del catálogo base

**Enunciado:** las actualizaciones del catálogo base de `Tipo` deberán poder aplicarse de forma repetible sin duplicar nodos estándar ya existentes, destruir extensiones válidas ni reinterpretar silenciosamente hechos históricos.

Una actualización podrá incorporar nuevos nodos estándar o ajustar elementos existentes únicamente cuando preserve:

* la identidad necesaria de los nodos ya referenciados;
* las extensiones admitidas de la instalación o Empresa;
* las referencias históricas;
* y las reglas de protección y administración aplicables.

La solución técnica concreta de provisión o migración se definirá en diseño e implementación.

**Conceptos relacionados:** Tipo, catálogo base, actualización, identidad estable, extensiones, histórico funcional.

**Relacionada con:** RN-CFG-011, RN-AUD-001.

---

#### RN-CFG-013 — Administración diferenciada de Tipo

**Enunciado:** las operaciones administrativas sobre `Tipo` deberán aplicar precondiciones acordes con el impacto funcional de cada actuación.

No deberán tratarse como operaciones equivalentes:

`crear != renombrar != reordenar != activar/desactivar != mover de rama/padre != cambiar código != eliminar`.

Las actuaciones capaces de alterar identidad, pertenencia de rama, validez contextual o interpretación histórica deberán someterse a controles más estrictos que los cambios puramente organizativos o de presentación.

Un nodo referenciado por hechos históricos no deberá eliminarse o reutilizarse de forma que cambie el significado de dichas referencias.

**Conceptos relacionados:** Tipo, administración de catálogo, rama, código, activación, histórico funcional.

**Relacionada con:** RN-CFG-009, RN-CFG-012, RN-AUD-001, RN-AUD-002.

---

#### RN-CFG-014 — Origen, protección y editabilidad de los nodos de Tipo

**Enunciado:** cuando resulte necesario gobernar una rama de `Tipo`, deberán poder diferenciarse suficientemente el origen del nodo, su protección estructural, su editabilidad, su disponibilidad operativa y su validez contextual.

Estas responsabilidades no deberán confundirse entre sí. En particular:

* un nodo protegido podrá ser seleccionable cuando el elemento asociado lo permita;
* un nodo editable podrá actuar únicamente como agrupador en determinados elementos asociados;
* y la desactivación de un nodo no deberá borrar su existencia histórica ni modificar referencias anteriores.

Esta regla no impone banderas universales como es_sistema o seleccionable en Tipo. La representación lógica vigente de procedencia y políticas está definida mediante ProcedenciaTipo, PoliticaTipo y ReglaPoliticaTipo en DC-031, manteniendo el perfil propio de Tipo de DC-016. La selección contextual tiene su mecanismo por uso y Configuracion en ese mismo diseño. El mapeo físico y los controles de autorización, integridad e histórico no se consideran implementados por esta definición.

**Conceptos relacionados:** Tipo, origen, protección, editabilidad, disponibilidad, selección contextual, histórico funcional.

**Relacionada con:** RN-CFG-009, RN-CFG-010, RN-CFG-013.

---

#### RN-CFG-015 — Particularización de opciones de Tipo por Empresa

**Enunciado:** la Empresa deberá poder adaptar el catálogo inicial de Tipo a las opciones y agrupaciones que utilice o precise. La configuración efectiva podrá habilitar, restringir, priorizar o proponer opciones y determinar la rama, agrupador o grupo superior aplicables a un elemento asociado cuando ese uso sea configurable. La definición documental precisará valores iniciales y condiciones de adaptación, sin convertir la propuesta histórica en una taxonomía universal fija.

La particularización por Empresa no deberá duplicar innecesariamente el árbol maestro ni cambiar silenciosamente la identidad de los nodos comunes, incumplir obligaciones aplicables o reinterpretar hechos históricos. Las restricciones deberán justificarse por uso y obligación concretos; no se presume inmutable toda una familia por su denominación. Modificar nodos comunes, mover o recodificar son actuaciones de administración con sus propios controles y alcance compartido, distintas de resolver opciones o anclajes efectivos mediante Configuracion.

La habilitación de una funcionalidad en Configuracion, la disponibilidad de Tipo y la autorización de Usuario son responsabilidades distintas. Un valor de catálogo no crea una funcionalidad ni obliga a utilizarla. Los cambios se aplicarán al alcance definido, conservando referencias y significado de hechos anteriores.

**Conceptos relacionados:** Tipo, Empresa, Configuracion, configuración efectiva, rama, agrupador, anclaje, particularización.

**Relacionada con:** RN-CFG-001, RN-CFG-002, RN-CFG-007, RN-CFG-009, RN-CFG-010, RN-CFG-011, RN-CFG-013.

**Origen de la precisión:** decisión del responsable funcional de 2026-10-19, Inventario §26.252. RF-000/DOM-002 mantienen 0.9 En revisión.

---

### 5.16. Seguridad y autorización

**Índice del área**

* [`RN-SEG-001` — Usuario autorizado mediante Rol](#rn-seg-001--usuario-autorizado-mediante-rol)
* [`RN-SEG-002` — Asignación mediante UsuarioRol](#rn-seg-002--asignación-mediante-usuariorol)
* [`RN-SEG-003` — Asignación de Permiso mediante PermisoRol](#rn-seg-003--asignación-de-permiso-mediante-permisorol)
* [`RN-SEG-004` — Rol no sustituye función de dominio](#rn-seg-004--rol-no-sustituye-función-de-dominio)
* [`RN-SEG-005` — Cambios de seguridad trazables](#rn-seg-005--cambios-de-seguridad-trazables)
* [`RN-SEG-006` — Autenticación de Usuario](#rn-seg-006--autenticación-de-usuario)
* [`RN-SEG-007` — Trazabilidad de acceso y cierre de sesión](#rn-seg-007--trazabilidad-de-acceso-y-cierre-de-sesión)
* [`RN-SEG-008` — Tratamiento de fallos que impiden el acceso seguro](#rn-seg-008--tratamiento-de-fallos-que-impiden-el-acceso-seguro)
* [`RN-SEG-009` — Mensaje genérico ante fallo de autenticación](#rn-seg-009--mensaje-genérico-ante-fallo-de-autenticación)
* [`RN-SEG-010` — Cierre de sesión de Usuario](#rn-seg-010--cierre-de-sesión-de-usuario)
* [`RN-SEG-011` — Recuperación de credenciales](#rn-seg-011--recuperación-de-credenciales)
* [`RN-SEG-012` — Cambio de credenciales](#rn-seg-012--cambio-de-credenciales)
* [`RN-SEG-013` — Restablecimiento administrativo de credenciales](#rn-seg-013--restablecimiento-administrativo-de-credenciales)

#### RN-SEG-001 — Usuario autorizado mediante Rol

**Enunciado:** la capacidad de un Usuario para realizar una operación protegida deberá depender de los Roles y Permisos que resulten aplicables.

La existencia de un Usuario no implicará por sí sola autorización para realizar cualquier operación.

**Conceptos relacionados:** Usuario, Rol, Permiso, UsuarioRol, PermisoRol.

---

#### RN-SEG-002 — Asignación mediante UsuarioRol

**Enunciado:** la asignación de un Rol a un Usuario deberá representarse mediante UsuarioRol.

Todo Usuario deberá disponer de al menos un Rol aplicable.

Configuracion deberá indicar un Rol por defecto, existente y apto para proporcionar el acceso previsto para ese Rol. Al crear un Usuario se le asignará efectivamente ese Rol mediante UsuarioRol, con Estado activo y ámbito y vigencia aplicables; no habrá una fase funcional estable de Usuario creado sin Rol. Posteriormente, el Administrador del Sistema podrá conceder otros Roles bajo autorización específica. Conceder otro Rol no suprime automáticamente la asignación por defecto.

Al dar de baja una asignación deberá quedar garantizado el Rol por defecto activo y aplicable indicado en Configuracion. Se conservará su asignación válida existente o se establecerá efectivamente cuando sea necesario antes de que la baja pudiera dejar al Usuario sin esa cobertura. Si la asignación que se pretende retirar es precisamente la asignación por defecto y no queda otra asignación por defecto válida conforme a la Configuracion aplicable, la baja no podrá completarse dejando al Usuario sin dicha cobertura. No basta con conocer el valor configurado, contar una relación histórica o futura, ni presumir una asignación que no se haya conservado.

El valor de Configuracion identifica el Rol por defecto; las capacidades efectivas siguen derivándose de UsuarioRol → Rol → PermisoRol → Permiso, con Estado, ámbito y vigencia aplicables. Configuracion no concede permisos directamente. Si falta el valor, es ambiguo, el Rol no es válido o no puede garantizarse la asignación por defecto efectiva, no se comunicará alta de Usuario o baja completa dejando incumplida la regla. No se inventará un Rol ni un conjunto universal de Permisos para resolverlo. La asignación del Rol por defecto no garantiza por sí sola autenticación ni acceso irrestricto: siguen siendo exigibles credenciales, Estado del Usuario, autorización, habilitación y reglas de cada operación.

La configuración aplicable se resolverá conforme a las reglas generales vigentes de Configuracion, incluida su precedencia cuando corresponda, sin presumir ámbitos globales o pertenencia a todas las Empresas. Cambiar el Rol por defecto configurado no reescribe automáticamente asignaciones o autorizaciones históricas ni ejecuta una migración masiva de Usuarios. Su mantenimiento deberá preservar la garantía de la asignación por defecto; la forma técnica de representación y de aplicación coordinada queda para su fase responsable.

Los Roles asignados, junto con los Permisos que les correspondan, determinarán las capacidades del Usuario para acceder, consultar, crear, modificar, eliminar o ejecutar las operaciones protegidas que resulten aplicables.

Un Usuario podrá disponer de varios Roles cuando necesite combinar diferentes conjuntos de capacidades.

UsuarioRol podrá conservar información propia de la asignación, incluyendo:

* Estado;
* Fechas funcionales;
* ámbito;
* origen;
* Usuario asignador;
* y demás información necesaria para interpretar la asignación.

**Conceptos relacionados:** Usuario, Rol, UsuarioRol, Permiso, PermisoRol, Estado, Fecha, ámbito de autorización, Usuario asignador, Configuracion.

**Relacionada con:** RN-SEG-001, RN-SEG-003, RN-SEG-005.

---

#### RN-SEG-003 — Asignación de Permiso mediante PermisoRol

**Enunciado:** la asignación de un Permiso a un Rol deberá representarse mediante PermisoRol.

No deberá existir duplicidad funcional del mismo Permiso dentro del mismo Rol cuando represente la misma asignación y ámbito.

PermisoRol podrá conservar información propia de la asignación, incluyendo:

* Usuario asignador;
* Fechas funcionales;
* Estado;
* ámbito;
* y demás información necesaria.

**Conceptos relacionados:** Rol, Permiso, PermisoRol, Usuario, Usuario asignador, Fecha, Estado, ámbito de autorización.

**Relacionada con:** RN-SEG-001, RN-SEG-005.

---

#### RN-SEG-004 — Rol no sustituye función de dominio

**Enunciado:** Rol deberá utilizarse exclusivamente para autorización y seguridad.

Las funciones académicas, profesionales, organizativas o contextuales del dominio deberán representarse mediante los conceptos, relaciones y clasificaciones correspondientes y no mediante Rol.

Por tanto, funciones como:

* Instructor principal;
* Instructor auxiliar;
* Centro principal;
* conductor;
* responsable de transporte;
* causante principal;

no deberán representarse mediante Rol por el mero hecho de expresar una función.

Cuando una función contextual necesite clasificación y `Tipo` resulte el mecanismo adecuado, deberá utilizarse la clasificación mediante Tipo en la relación correspondiente.

**Conceptos relacionados:** Rol, Tipo, Instructor, ActaInstructor, ActaPracticaInstructor, ActaCentro, Desplazamiento, ApunteCausante, seguridad.

**Relacionada con:** RN-REC-010.

---

#### RN-SEG-005 — Cambios de seguridad trazables

**Enunciado:** las asignaciones, modificaciones, bajas o reactivaciones de UsuarioRol y PermisoRol deberán poder conservar la trazabilidad necesaria cuando afecten a la seguridad del sistema.

Cuando la operación sea realizada mediante una cuenta de Usuario deberá poder identificarse al Usuario actor.

**Conceptos relacionados:** UsuarioRol, PermisoRol, Auditoria, Usuario, Usuario actor, acción auditable.

**Relacionada con:** RN-AUD-003, RN-AUD-004.

---

#### RN-SEG-006 — Autenticación de Usuario

**Enunciado:** un Usuario deberá poder establecer un contexto de acceso autenticado únicamente cuando el Sistema pueda acreditar de forma suficiente su identidad mediante un mecanismo de autenticación admitido.

La autenticación deberá comprobar, como mínimo:

* la existencia de la identidad de acceso correspondiente;
* la validez de las credenciales o evidencias de autenticación requeridas por el mecanismo utilizado;
* y las condiciones funcionales de la cuenta que resulten aplicables al acceso.

Cuando alguna de estas condiciones no pueda determinarse de forma suficiente, no deberá establecerse un contexto de acceso autenticado.

La autenticación deberá mantenerse diferenciada de la autorización.

Por tanto, una autenticación satisfactoria:

* acredita la identidad de acceso del Usuario;
* permite establecer un contexto autenticado;
* pero no concede por sí sola autorización para realizar cualquier operación protegida.

La autorización efectiva de las operaciones protegidas deberá determinarse posteriormente mediante `UsuarioRol`, `Rol`, `PermisoRol` y `Permiso` conforme a las reglas de seguridad aplicables.

Del mismo modo, la ausencia de autorización para una operación concreta no deberá reinterpretarse automáticamente como fallo de autenticación.

La asociación del Usuario con Persona no constituirá una condición universal de autenticación.

**Conceptos relacionados:** Usuario, autenticación, identidad de acceso, credenciales, contexto autenticado, Estado, UsuarioRol, Rol, PermisoRol, Permiso.

**Relacionada con:** RN-SEG-001, RN-SEG-002, RN-AUD-003, RN-AUD-009.

---

#### RN-SEG-007 — Trazabilidad de acceso y cierre de sesión

**Enunciado:** deberán registrarse mediante `Auditoria` las actuaciones relevantes que modifiquen o pretendan modificar el contexto de acceso de un Usuario.

Deberán registrarse, como mínimo:

* autenticación satisfactoria;
* intento de autenticación no satisfactorio;
* cierre voluntario de sesión;
* cierre forzado de sesión cuando exista;
* y fallo del Sistema que impida completar correctamente el acceso o el cierre cuando resulte relevante para su diagnóstico.

La información registrada deberá permitir diferenciar:

* tipo de actuación;
* Resultado;
* momento;
* origen disponible;
* Usuario actor cuando pueda determinarse de forma fiable;
* cuenta o identidad afectada cuando corresponda;
* y causa funcional o técnica disponible cuando resulte necesaria para interpretar el hecho.

Cuando una autenticación falle antes de que pueda acreditarse la identidad del actor, no deberá atribuirse automáticamente la actuación al Usuario cuya cuenta se haya intentado utilizar.

La trazabilidad obligatoria del intento de autenticación constituye una condición necesaria para completar el inicio de sesión.

Cuando no pueda conservarse la trazabilidad obligatoria correspondiente:

* el inicio de sesión no deberá considerarse completado;
* no deberá establecerse o mantenerse como válido el contexto autenticado derivado de dicho intento;
* y la situación deberá tratarse conforme a `RN-SEG-008`.

La imposibilidad de registrar la trazabilidad no deberá reinterpretarse como un fallo ordinario de credenciales.

Cuando falle el propio mecanismo ordinario de `Auditoria`, el diagnóstico de la incidencia no deberá depender exclusivamente de que ese mismo mecanismo pueda registrar su propio fallo.

La arquitectura y el diseño deberán permitir posteriormente establecer un mecanismo suficientemente independiente para detectar o conservar, cuando resulte posible, la incidencia producida.

Esta regla no determina el mecanismo técnico mediante el que deberá conseguirse dicha independencia.

**Conceptos relacionados:** Usuario, autenticación, cierre de sesión, contexto autenticado, Auditoria, Usuario actor, Resultado, origen, incidencia.

**Relacionada con:** RN-SEG-006, RN-SEG-008, RN-AUD-003, RN-AUD-009.

---

#### RN-SEG-008 — Tratamiento de fallos que impiden el acceso seguro

**Enunciado:** cuando un fallo del Sistema impida determinar de forma fiable el Resultado de autenticación, conservar la trazabilidad obligatoria del intento o mantener las condiciones necesarias para establecer un acceso seguro, no deberá establecerse ni mantenerse como válido un contexto autenticado derivado de dicho intento.

El Usuario deberá ser informado de que el acceso no puede completarse.

La información proporcionada al Usuario no deberá exponer innecesariamente:

* información técnica interna;
* estructura del mecanismo de trazabilidad;
* ubicación del fallo;
* datos de diagnóstico;
* ni información sensible del Sistema.

Los errores ordinarios derivados de credenciales no válidas no deberán considerarse automáticamente incidencias técnicas que requieran comunicación individual al administrador.

Cuando el fallo represente una incidencia aislada que requiera intervención técnica o administrativa deberá poder originarse la comunicación correspondiente conforme al mecanismo de comunicaciones vigente.

Cuando una incidencia se repita o persista hasta impedir el uso normal del Sistema, deberá originarse una comunicación dirigida, como mínimo, a:

* `Gestor`;
* y `Administrador del Sistema`.

La finalidad de dicha comunicación será permitir:

* conocer que existe una incidencia que está impidiendo o puede impedir el funcionamiento normal del Sistema;
* valorar su alcance;
* coordinar su tratamiento;
* y determinar si requiere intervención técnica adicional.

La regla no establece todavía:

* número concreto de repeticiones;
* intervalo temporal;
* mecanismo de detección;
* agrupación de incidencias;
* prioridad;
* canal;
* ni estrategia técnica de comunicación.

Estos aspectos deberán definirse por las fuentes responsables cuando resulte necesario.

La incidencia deberá conservar suficiente información para permitir su diagnóstico sin exponer innecesariamente información sensible al Usuario.

**Conceptos relacionados:** Usuario, autenticación, contexto autenticado, incidencia, Auditoria, Notificacion, Gestor, Administrador del Sistema, Resultado.

**Relacionada con:** RN-SEG-006, RN-SEG-007, RN-AUD-003, PRC-014.

---

#### RN-SEG-009 — Mensaje genérico ante fallo de autenticación

**Enunciado:** cuando un intento de autenticación no resulte satisfactorio por una causa relacionada con la identidad, las credenciales o las condiciones funcionales de acceso, el Sistema deberá informar al actor mediante un mensaje genérico que no permita deducir innecesariamente la existencia o validez de una cuenta concreta.

La información mostrada al actor no deberá diferenciar, salvo que una regla posterior expresamente lo justifique, entre:

* identidad o nombre de Usuario inexistente;
* credencial no válida;
* contraseña incorrecta;
* condición funcional de autenticación no satisfecha;
* u otras causas equivalentes cuyo detalle pueda revelar información sensible.

El motivo real del fallo deberá poder conservarse internamente cuando resulte necesario para:

* `Auditoria`;
* trazabilidad;
* seguridad;
* diagnóstico;
* análisis de incidencias;
* o detección de comportamientos anómalos.

Los fallos técnicos o internos del Sistema podrán comunicarse mediante un mensaje diferente que indique que el acceso no puede completarse, pero sin mostrar detalles técnicos internos.

**Conceptos relacionados:** Usuario, autenticación, credenciales, Auditoria, Resultado, seguridad.

**Relacionada con:** RN-SEG-006, RN-SEG-007, RN-SEG-008, RN-AUD-003.

---

#### RN-SEG-010 — Cierre de sesión de Usuario

**Enunciado:** un `Usuario` autenticado deberá poder solicitar la finalización controlada de su contexto de acceso autenticado.

El cierre de sesión deberá:

* finalizar el contexto autenticado correspondiente;
* impedir que dicho contexto pueda seguir utilizándose como sesión válida después de su cierre;
* conservar la trazabilidad de la actuación conforme a `RN-SEG-007`;
* y mantener diferenciada la finalización de la sesión de la finalización, confirmación, cancelación o abandono de las operaciones funcionales que pudieran encontrarse en curso.

Cuando existan operaciones en curso o cambios pendientes cuya interrupción pueda producir pérdida de información, incoherencia o una actuación funcional incompleta, el Sistema deberá advertir al Usuario antes de completar un cierre voluntario siempre que todavía resulte posible solicitar una decisión al actor.

El cierre de sesión no deberá utilizarse por sí mismo para:

* confirmar automáticamente una operación pendiente;
* cancelar automáticamente una operación que requiera decisión funcional;
* guardar automáticamente cambios cuya persistencia requiera confirmación;
* ni reinterpretar el Resultado de un proceso funcional en curso.

Cuando el contexto autenticado deba finalizar por una causa no voluntaria, deberá conservarse el tratamiento funcional que corresponda a las operaciones afectadas y hacerse trazable la causa del cierre cuando resulte posible.

**Conceptos relacionados:** Usuario, contexto autenticado, cierre de sesión, operación en curso, cambios pendientes, Auditoria, Resultado.

**Relacionada con:** `RN-SEG-006`, `RN-SEG-007`, `RN-SEG-008`, `RN-AUD-003`.

---

#### RN-SEG-011 — Recuperación de credenciales

**Enunciado:** un `Usuario` que no pueda utilizar normalmente las credenciales o evidencias necesarias para autenticarse deberá poder recuperar su capacidad de autenticación mediante un procedimiento controlado cuando pueda acreditarse de forma suficiente su legitimidad sobre la identidad de acceso correspondiente.

La recuperación deberá mantenerse diferenciada de la autenticación.

Por tanto, una recuperación satisfactoria:

* permitirá recuperar la capacidad necesaria para autenticarse mediante el mecanismo aplicable;
* pero no deberá establecer automáticamente un contexto autenticado.

Después de completar la recuperación, el `Usuario` deberá autenticarse conforme a `RN-SEG-006` para establecer un nuevo contexto autenticado.

El procedimiento de recuperación deberá determinar de forma suficientemente fiable que el actor se encuentra legitimado para recuperar la capacidad de autenticación correspondiente.

Cuando dicha legitimidad:

* no pueda acreditarse;
* resulte insuficiente;
* no pueda comprobarse de forma fiable;
* o requiera condiciones que no se encuentren disponibles,

la recuperación no deberá considerarse satisfactoria.

La ausencia temporal de las condiciones necesarias para completar la recuperación, incluida la conectividad cuando resulte necesaria para el mecanismo aplicable, no deberá permitir reducir las condiciones de seguridad exigidas para completar artificialmente el procedimiento.

El Sistema no deberá revelar innecesariamente, durante la recuperación:

* si una identidad de acceso concreta existe;
* si corresponde a un `Usuario` determinado;
* el Estado funcional de la cuenta;
* la validez de credenciales anteriores;
* las credenciales anteriores;
* ni otra información que facilite la identificación indebida de cuentas válidas o información sensible de seguridad.

La información comunicada al actor deberá permitir comprender que la solicitud:

* ha podido continuar;
* no puede completarse;
* requiere una actuación posterior;
* o no puede resolverse en ese momento,

sin revelar innecesariamente la causa interna cuando dicha revelación pueda comprometer la seguridad.

La recuperación no deberá requerir universalmente:

* contraseña;
* correo electrónico;
* teléfono;
* SMS;
* código temporal;
* enlace;
* dispositivo concreto;
* una `Persona` asociada;
* ni otro mecanismo técnico específico.

El mecanismo aplicable deberá depender de las condiciones de autenticación y recuperación vigentes.

La recuperación de credenciales no deberá modificar automáticamente:

* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* autorización funcional;
* habilitación mediante `Configuracion`;
* ni el Estado funcional del `Usuario`.

En particular:

**recuperar credenciales no equivale a desbloquear, rehabilitar, habilitar o modificar administrativamente un `Usuario`.**

Cuando la recuperación produzca una modificación efectiva de las credenciales o evidencias utilizadas para autenticarse, la actuación deberá conservar trazabilidad suficiente para determinar, cuando resulte aplicable:

* tipo de actuación;
* Resultado;
* momento;
* origen disponible;
* identidad de acceso afectada;
* actor cuando pueda determinarse de forma fiable;
* y causa o modalidad de recuperación cuando resulte necesaria para interpretar posteriormente la actuación.

La trazabilidad no deberá conservar innecesariamente:

* credenciales en claro;
* secretos utilizados para acreditar la recuperación;
* códigos de seguridad reutilizables;
* ni otra información cuyo almacenamiento incremente innecesariamente el riesgo de seguridad.

Cuando un fallo del Sistema impida determinar de forma fiable si la recuperación puede completarse de manera segura, no deberá declararse un Resultado satisfactorio.

Cuando la incidencia requiera intervención deberá originarse la comunicación correspondiente conforme a las reglas transversales vigentes.

El restablecimiento administrativo de las credenciales de otro `Usuario` constituye una actuación diferenciada de la recuperación autónoma.

Dicho restablecimiento administrativo:

* estará reservado al `Administrador del Sistema`;
* no constituirá una capacidad ordinaria del `Gestor`;
* no requerirá conocer la credencial anterior;
* no deberá permitir revelar la credencial anterior;
* deberá quedar sometido a las condiciones de autorización y trazabilidad correspondientes;
* y podrá permitir establecer o habilitar unas credenciales sustitutorias para que el `Usuario` recupere posteriormente el uso ordinario de su identidad de acceso.

Cuando una misma persona disponga tanto de capacidades de `Gestor` como de `Administrador del Sistema`, deberá actuar bajo el contexto de autorización correspondiente a `Administrador del Sistema` para realizar el restablecimiento administrativo.

Por tanto:

**misma persona física no equivale a mismo actor ni a mismo contexto de autorización.**

El carácter provisional de las credenciales establecidas mediante restablecimiento administrativo y su sustitución posterior por el Usuario se rigen por RN-SEG-013, que ya exige ambas condiciones. Esta remisión no convierte la recuperación autónoma en restablecimiento administrativo ni impone credenciales provisionales a todo mecanismo de recuperación.

**Conceptos relacionados:** Usuario, recuperación de credenciales, credenciales, identidad de acceso, autenticación, contexto autenticado, Administrador del Sistema, Gestor, autorización, Auditoria, Resultado, incidencia.

**Relacionada con:** `RN-SEG-001`, `RN-SEG-006`, `RN-SEG-007`, `RN-SEG-008`, `RN-SEG-009`, `RN-SEG-013`, `RN-AUD-003`.

---

#### RN-SEG-012 — Cambio de credenciales

**Enunciado:** un `Usuario` deberá poder sustituir las credenciales o evidencias utilizadas para su propia autenticación cuando disponga de legitimidad suficiente para realizar dicha actuación y se satisfagan las condiciones aplicables al mecanismo utilizado.

El cambio de credenciales deberá mantenerse diferenciado de:

* autenticación;
* recuperación de credenciales;
* restablecimiento administrativo de credenciales;
* autorización;
* y modificación del Estado funcional del `Usuario`.

Por tanto:

**cambiar credenciales no equivale a autenticarse, recuperar credenciales, obtener autorización ni modificar el Estado funcional del Usuario.**

El cambio podrá producirse:

* voluntariamente por iniciativa del propio `Usuario`;
* porque una condición de seguridad exija sustituir las credenciales vigentes;
* o porque el `Usuario` esté utilizando credenciales provisionales que deban ser sustituidas.

El mecanismo aplicable deberá permitir acreditar suficientemente la legitimidad del actor antes de realizar una modificación efectiva.

Dicha acreditación no deberá requerir universalmente el conocimiento o presentación de la credencial anterior.

La necesidad de utilizar:

* una credencial vigente;
* una autenticación previa;
* una evidencia adicional;
* un código;
* un dispositivo;
* un canal determinado;
* u otro mecanismo

dependerá de las condiciones de seguridad aplicables al mecanismo concreto.

Las nuevas credenciales o evidencias deberán cumplir las condiciones de validez que correspondan antes de sustituir de forma efectiva a las anteriores.

Cuando el cambio se origine por la utilización de credenciales provisionales establecidas mediante un restablecimiento administrativo:

* el carácter provisional deberá poder determinarse;
* el `Usuario` deberá sustituirlas por credenciales propias antes de que puedan considerarse credenciales ordinarias definitivas;
* el cambio satisfactorio deberá dejar sin efecto las credenciales provisionales conforme al mecanismo aplicable;
* y no deberá mantenerse simultáneamente la utilización ordinaria de las credenciales provisionales una vez completada correctamente su sustitución.

Cuando el Sistema no pueda determinar de forma fiable si el cambio se ha completado:

* no deberá comunicar un Resultado satisfactorio sin evidencia suficiente;
* deberá determinar, cuando resulte posible, el estado efectivo de las credenciales;
* y deberá tratar la situación conforme a las reglas de incidencias y trazabilidad aplicables.

Los cambios efectivos de credenciales deberán conservar trazabilidad suficiente para determinar, cuando corresponda:

* tipo de actuación;
* Resultado;
* momento;
* identidad de acceso afectada;
* actor cuando pueda determinarse de forma fiable;
* origen;
* y causa o modalidad cuando resulte necesaria para interpretar posteriormente la actuación.

La trazabilidad no deberá conservar innecesariamente:

* credenciales en claro;
* secretos reutilizables;
* códigos de seguridad reutilizables;
* ni otra información sensible cuyo almacenamiento incremente innecesariamente el riesgo de seguridad.

El cambio de credenciales no deberá modificar automáticamente:

* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* autorización funcional;
* habilitación mediante `Configuracion`;
* ni Estado funcional del `Usuario`.

**Conceptos relacionados:** Usuario, cambio de credenciales, credenciales, identidad de acceso, autenticación, legitimidad, credenciales provisionales, Resultado, Auditoria, trazabilidad, incidencia.

**Relacionada con:** `RN-SEG-006`, `RN-SEG-007`, `RN-SEG-008`, `RN-SEG-011`, `RN-SEG-013`, `RN-AUD-003`.

---

#### RN-SEG-013 — Restablecimiento administrativo de credenciales

**Enunciado:** el restablecimiento administrativo de las credenciales de otro `Usuario` deberá estar reservado a un `Administrador del Sistema` que actúe bajo el contexto de autorización correspondiente y deberá producir credenciales o evidencias sustitutorias de carácter provisional.

El restablecimiento administrativo deberá mantenerse diferenciado de:

* la recuperación autónoma de credenciales;
* el cambio de las propias credenciales;
* la autenticación;
* la autorización;
* y la gestión del Estado funcional del `Usuario`.

Por tanto:

**restablecer administrativamente credenciales no equivale a recuperar credenciales, cambiar las propias credenciales, autenticarse, autorizar ni modificar el Estado funcional del Usuario.**

El `Administrador del Sistema` deberá disponer de autorización efectiva suficiente para realizar la actuación sobre el `Usuario` afectado.

El restablecimiento:

* no requerirá conocer la credencial anterior;
* no deberá permitir consultar ni revelar la credencial anterior;
* deberá permitir establecer, sustituir o habilitar las credenciales o evidencias sustitutorias necesarias;
* deberá atribuir a dichas credenciales o evidencias carácter provisional;
* deberá obligar a su sustitución posterior por el propio `Usuario`;
* y deberá conservar la trazabilidad reforzada correspondiente.

Cuando el Sistema pueda determinar de forma suficientemente fiable el estado efectivo del restablecimiento, deberá distinguir al menos entre:

* restablecimiento realizado;
* y restablecimiento no realizado.

Cuando un fallo, interrupción o situación equivalente impida determinar de forma fiable si las credenciales o evidencias sustitutorias llegaron a establecerse, sustituirse o habilitarse:

* el Resultado deberá considerarse inicialmente indeterminado;
* no deberá comunicarse un Resultado satisfactorio sin evidencia suficiente;
* deberá intentarse determinar, cuando resulte posible, el estado efectivo de las credenciales;
* no deberá repetirse automáticamente el restablecimiento mientras exista posibilidad de que la modificación anterior ya se haya producido;
* y la situación deberá tratarse conforme a las reglas de incidencias y trazabilidad aplicables.

Si posteriormente puede determinarse de forma suficientemente fiable que el restablecimiento:

* se realizó, deberá continuarse conforme al estado efectivo de las credenciales provisionales resultantes;
* no se realizó, no deberán considerarse establecidas las nuevas credenciales únicamente por haberse iniciado el procedimiento;
* o continúa sin poder determinarse, deberá mantenerse el tratamiento correspondiente a estado indeterminado sin declarar artificialmente éxito o fracaso definitivo.

Por tanto:

**solicitud de restablecimiento**

no equivale a:

**restablecimiento realizado**.

Y:

**intento de establecimiento de credenciales**

no equivale necesariamente a:

**credenciales efectivamente restablecidas**.

El `Gestor` no dispondrá de esta capacidad mientras actúe únicamente bajo su contexto ordinario de autorización.

Cuando una misma persona física disponga simultáneamente de capacidades de:

* `Gestor`;
* y `Administrador del Sistema`,

deberá actuar bajo el contexto de autorización correspondiente a:

`Administrador del Sistema`

para realizar el restablecimiento.

Por tanto:

**misma persona física no equivale a mismo actor ni a mismo contexto de autorización.**

Las credenciales provisionales establecidas mediante el restablecimiento administrativo deberán utilizarse únicamente con la finalidad y durante las condiciones necesarias para que el `Usuario` pueda recuperar el uso ordinario de su identidad de acceso y sustituirlas mediante el cambio de credenciales correspondiente.

El carácter provisional deberá impedir que dichas credenciales sean consideradas automáticamente credenciales ordinarias definitivas por el mero hecho de haber sido utilizadas satisfactoriamente.

El `Usuario` deberá ser informado de:

* que se ha producido el restablecimiento cuando dicha comunicación resulte procedente;
* la forma necesaria para recuperar el acceso;
* el carácter provisional de las nuevas credenciales o evidencias;
* y la obligación de sustituirlas por credenciales propias.

Cuando la comunicación incluya información sensible que permita utilizar directamente las credenciales provisionales o iniciar el procedimiento necesario para recuperar el acceso, deberá emplearse un mecanismo de comunicación que proporcione garantías suficientes de que dicha información se dirige al `Usuario` previsto.

La existencia de:

* un `Email`;
* un `Telefono`;
* una dirección;
* una PreferenciaComunicacion;
* u otro dato de contacto

no deberá implicar por sí sola que dicho medio resulte adecuado o autorizado para comunicar información sensible de acceso.

Deberán mantenerse diferenciados:

* existencia del dato de contacto;
* disponibilidad técnica del canal;
* autorización para utilizarlo;
* adecuación del canal para información sensible;
* canal efectivo;
* y Resultado de la comunicación.

Cuando no pueda disponerse de un mecanismo suficientemente seguro para entregar al `Usuario` la información sensible necesaria:

* no deberá exponerse dicha información mediante un canal inadecuado únicamente para completar la comunicación;
* no deberá considerarse satisfactoriamente entregada;
* y la situación deberá recibir el tratamiento pendiente, alternativo o de incidencia que corresponda.

El Resultado del restablecimiento de credenciales y el Resultado de la comunicación al `Usuario` deberán mantenerse diferenciados.

Por tanto:

**restablecimiento realizado**

no equivale necesariamente a:

**comunicación satisfactoriamente entregada**.

Y:

**comunicación no realizada, pendiente o no confirmada**

no deberá interpretarse automáticamente como:

**restablecimiento no realizado**.

Cuando las credenciales provisionales hayan sido establecidas de forma efectiva pero la información necesaria para utilizarlas no pueda entregarse de forma suficientemente segura:

* deberá conservarse el estado efectivo del restablecimiento;
* no deberá exponerse información sensible mediante un canal inadecuado únicamente para completar la comunicación;
* deberá conservarse el Resultado real de la comunicación;
* y deberá aplicarse el tratamiento pendiente, alternativo o de incidencia que corresponda.

La eventual necesidad de una actuación posterior sobre unas credenciales provisionales ya establecidas deberá derivarse de las reglas responsables y no de asumir artificialmente que el restablecimiento no ocurrió.

La comunicación deberá evitar conservar innecesariamente:

* credenciales provisionales en claro;
* secretos reutilizables;
* códigos reutilizables;
* contenido sensible innecesario;
* ni otra información que permita a un tercero utilizar posteriormente el mecanismo de acceso.

La determinación del mecanismo técnico concreto de entrega segura queda fuera de esta regla.

La regla no impone universalmente:

* correo electrónico;
* SMS;
* llamada telefónica;
* enlace;
* código temporal;
* entrega presencial;
* dispositivo;
* servicio externo;
* ni otro mecanismo concreto.

El mecanismo aplicable deberá ser definido por las fuentes responsables manteniendo las garantías funcionales establecidas por esta regla.

Una vez que el `Usuario` sustituya satisfactoriamente las credenciales provisionales conforme a `RN-SEG-012`, estas deberán dejar de resultar utilizables conforme al mecanismo aplicable.

El restablecimiento administrativo no deberá modificar automáticamente:

* Estado funcional del `Usuario`;
* bloqueo o desbloqueo;
* habilitación o deshabilitación;
* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* autorización funcional;
* ni un contexto autenticado existente o futuro salvo que otra regla determine expresamente una consecuencia necesaria sobre dicho contexto.

La actuación deberá conservar trazabilidad suficiente para determinar, cuando corresponda:

* `Administrador del Sistema` actor;
* `Usuario` afectado;
* tipo de actuación;
* Resultado;
* momento;
* origen;
* causa o justificación;
* y demás información necesaria para reconstruir posteriormente la actuación,

sin conservar innecesariamente las propias credenciales o secretos utilizados.

**Conceptos relacionados:** Usuario, Administrador del Sistema, Gestor, restablecimiento administrativo de credenciales, credenciales provisionales, cambio de credenciales, identidad de acceso, autenticación, autorización, comunicación, Notificacion, canal efectivo, PreferenciaComunicacion, Email, Telefono, Resultado, Auditoria, trazabilidad, incidencia.

**Relacionada con:** `RN-SEG-001`, `RN-SEG-006`, `RN-SEG-007`, `RN-SEG-008`, `RN-SEG-011`, `RN-SEG-012`, `RN-NOT-002`, `RN-NOT-003`, `RN-NOT-005`, `RN-AUD-003`.

---

### 5.17. Auditoría, histórico funcional y trazabilidad

**Índice del área**

* [`RN-AUD-001` — Conservación del histórico funcional](#rn-aud-001--conservación-del-histórico-funcional)
* [`RN-AUD-002` — Histórico funcional independiente de Auditoria](#rn-aud-002--histórico-funcional-independiente-de-auditoria)
* [`RN-AUD-003` — Auditoría de acciones relevantes](#rn-aud-003--auditoría-de-acciones-relevantes)
* [`RN-AUD-004` — Diferenciación de acciones automáticas](#rn-aud-004--diferenciación-de-acciones-automáticas)
* [`RN-AUD-005` — Conservación de origen y destino funcional](#rn-aud-005--conservación-de-origen-y-destino-funcional)
* [`RN-AUD-006` — Trazabilidad de requisitos satisfechos](#rn-aud-006--trazabilidad-de-requisitos-satisfechos)
* [`RN-AUD-007` — Trazabilidad de reconocimientos](#rn-aud-007--trazabilidad-de-reconocimientos)
* [`RN-AUD-008` — Auditoría no sustituye evidencia funcional](#rn-aud-008--auditoría-no-sustituye-evidencia-funcional)
* [`RN-AUD-009` — Usuario actor opcional](#rn-aud-009--usuario-actor-opcional)
* [`RN-AUD-010` — Conservación del cambio auditado](#rn-aud-010--conservación-del-cambio-auditado)
* [`RN-AUD-011` — Inmutabilidad de Auditoria](#rn-aud-011--inmutabilidad-de-auditoria)
* [`RN-AUD-012` — Determinación administrativa de la auditabilidad](#rn-aud-012--determinación-administrativa-de-la-auditabilidad)
* [`RN-AUD-013` — Trazabilidad de los cambios de auditabilidad](#rn-aud-013--trazabilidad-de-los-cambios-de-auditabilidad)
* [`RN-AUD-014` — Conservación de Auditorias ante cambios de auditabilidad](#rn-aud-014--conservación-de-auditorias-ante-cambios-de-auditabilidad)
* [`RN-AUD-015` — Correlación de actuaciones auditadas](#rn-aud-015--correlación-de-actuaciones-auditadas)
* [`RN-AUD-016` — Auditoria no recursiva](#rn-aud-016--auditoria-no-recursiva)
* [`RN-AUD-017` — Auditabilidad independiente del histórico funcional](#rn-aud-017--auditabilidad-independiente-del-histórico-funcional)
* [`RN-AUD-018` — Desactivación diferida de la auditabilidad](#rn-aud-018--desactivación-diferida-de-la-auditabilidad)
* [`RN-AUD-019` — Refrendo de la desactivación de auditabilidad](#rn-aud-019--refrendo-de-la-desactivación-de-auditabilidad)
* [`RN-AUD-020` — Mantenimiento de la auditabilidad durante una desactivación pendiente](#rn-aud-020--mantenimiento-de-la-auditabilidad-durante-una-desactivación-pendiente)
* [`RN-AUD-021` — Consulta de Auditoria bajo autorización específica](#rn-aud-021--consulta-de-auditoria-bajo-autorización-específica)

#### RN-AUD-001 — Conservación del histórico funcional

**Enunciado:** la información necesaria para interpretar correctamente hechos anteriores del dominio deberá conservarse aunque posteriormente cambien las condiciones, relaciones, Normativa, reglas generales, Configuracion o los valores procedentes de ella.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de los hechos ya producidos.

**Conceptos relacionados:** histórico funcional, trazabilidad, Normativa, Configuracion.

**Relacionada con:** RN-CFG-002, RN-ORG-004.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

**Enunciado:** la información funcional necesaria para reconstruir el significado de un hecho histórico no deberá depender exclusivamente de los registros de Auditoria.

**Conceptos relacionados:** histórico funcional, Auditoria, trazabilidad.

---

#### RN-AUD-003 — Auditoría de acciones relevantes

**Enunciado:** las acciones cuya trazabilidad resulte necesaria deberán poder registrarse mediante Auditoria de forma que pueda determinarse:

* qué ocurrió;
* cuándo ocurrió;
* sobre qué elemento se actuó;
* cuál fue su origen;
* y, cuando corresponda, qué Usuario intervino.

**Conceptos relacionados:** Auditoria, acción auditable, entidad auditada, Usuario actor, origen de Auditoria, trazabilidad.

---

#### RN-AUD-004 — Diferenciación de acciones automáticas

**Enunciado:** las acciones realizadas automáticamente por el sistema deberán poder distinguirse de aquellas realizadas mediante una cuenta de Usuario cuando dicha diferencia resulte relevante para la Auditoria.

**Conceptos relacionados:** Auditoria, Usuario, Usuario actor, origen de Auditoria, acción auditable.

---

#### RN-AUD-005 — Conservación de origen y destino funcional

**Enunciado:** cuando una operación traslade, reconozca, sustituya o derive funcionalmente un elemento a partir de otro, deberá conservarse la relación necesaria para identificar el antecedente de origen y el elemento o situación resultante cuando dicha información sea relevante para el histórico funcional.

**Conceptos relacionados:** histórico funcional, trazabilidad, AlumnoActaTraslado, reconocimiento.

---

#### RN-AUD-006 — Trazabilidad de requisitos satisfechos

**Enunciado:** cuando el cumplimiento de un requisito sea relevante para justificar una decisión posterior, deberá poder determinarse cómo y mediante qué evidencia se consideró satisfecho.

La evidencia podrá corresponder, según el caso, a:

* Resultado;
* Documento;
* evidencia interna;
* reconocimiento;
* antecedente válido;
* u otro mecanismo admitido por las reglas aplicables.

**Conceptos relacionados:** requisito, cumplimiento de requisito, Resultado, Documento, evidencia interna, reconocimiento, trazabilidad.

---

#### RN-AUD-007 — Trazabilidad de reconocimientos

**Enunciado:** todo reconocimiento que permita utilizar un hecho anterior para satisfacer una condición posterior deberá conservar la relación con el antecedente que lo justifica.

**Conceptos relacionados:** reconocimiento, TituloPractica, AlumnoActaPractica, Documento, trazabilidad, histórico funcional.

**Relacionada con:** RN-ALU-009, RN-PRA-007.

---

#### RN-AUD-008 — Auditoría no sustituye evidencia funcional

**Enunciado:** la existencia de un registro de Auditoria que indique que una acción fue realizada no deberá utilizarse por sí sola como sustituto de la información funcional o documental necesaria para justificar el Resultado o consecuencia de dicha acción.

**Conceptos relacionados:** Auditoria, Documento, Resultado, evidencia interna, histórico funcional, trazabilidad.

**Relacionada con:** RN-AUD-002, RN-AUD-006.

---

#### RN-AUD-009 — Usuario actor opcional

**Enunciado:** un registro de Auditoria podrá identificar al Usuario actor cuando la acción haya sido realizada mediante una cuenta.

La ausencia de Usuario actor deberá permitirse cuando la acción proceda de un proceso automático, tarea programada, integración u otro origen que no corresponda a una cuenta de Usuario.

**Conceptos relacionados:** Auditoria, Usuario, Usuario actor, origen de Auditoria, acción auditable.

**Relacionada con:** RN-AUD-003, RN-AUD-004.

---

#### RN-AUD-010 — Conservación del cambio auditado

**Enunciado:** cuando una actuación auditable produzca una modificación cuya reconstrucción resulte relevante, Auditoria deberá conservar información suficiente para determinar la situación o los valores anteriores y posteriores afectados.

Una misma Auditoria podrá comprender varios cambios relacionados cuando formen parte de una única actuación sobre el mismo elemento principal. Esta regla no obliga a conservar una copia completa del elemento cuando baste con los cambios relevantes. El contrato lógico de representación de Auditoria.cambios ya está concretado en DC-029, junto al atributo, sin fijar almacenamiento físico ni acreditar validación ejecutada. Se mantiene la distinción entre información conocida y las ausencias o límites admitidos por ese contrato; los secretos y datos excluidos por protección no se copian por rutina a un registro inmutable.

**Conceptos relacionados:** Auditoria, acción auditable, entidad auditada, trazabilidad, valores anteriores, valores posteriores.

**Relacionada con:** RN-AUD-003, RN-AUD-008.

---

#### RN-AUD-011 — Inmutabilidad de Auditoria

**Enunciado:** un registro de Auditoria, una vez creado, no podrá modificarse ni eliminarse.

Una actuación posterior que corrija, revierta o rectifique un hecho deberá conservar su propia trazabilidad sin reescribir la Auditoria anterior. La inmutabilidad del registro no sustituye la obligación de conservar el histórico funcional en los conceptos responsables.

**Conceptos relacionados:** Auditoria, inmutabilidad, trazabilidad, histórico funcional, corrección.

**Relacionada con:** RN-AUD-001, RN-AUD-002, RN-AUD-010.

---

#### RN-AUD-012 — Determinación administrativa de la auditabilidad

**Enunciado:** la determinación de qué elementos o ámbitos configurables quedan sometidos al mecanismo de Auditoria estará reservada al `Administrador del Sistema`.

La existencia de esta capacidad no implica que cualquier comportamiento pueda dejar de auditarse cuando una obligación superior exija trazabilidad. La granularidad y representación concreta de la política se resolverán en el diseño de `Configuracion`.

El Administrador del Sistema puede determinar que una Empresa no utilice la Auditoria opcional desde el inicio, sin simular una desactivación de auditabilidad que nunca estuvo efectiva. La configuración de esa opción no autoriza a otros Usuarios a modificar la política ni convierte en opcional una trazabilidad exigida por obligaciones superiores. Una retirada posterior de auditabilidad efectiva mantiene las garantías de solicitud, periodo y refrendo.

**Conceptos relacionados:** auditabilidad, Auditoria, Administrador del Sistema, Configuracion, seguridad.

**Relacionada con:** RN-CFG-001, RN-CFG-008, RN-AUD-003.

---

#### RN-AUD-013 — Trazabilidad de los cambios de auditabilidad

**Enunciado:** toda solicitud, activación, desactivación, refrendo, cancelación o cambio efectivo de la política de auditabilidad deberá conservar trazabilidad suficiente para determinar qué se solicitó o aplicó, cuándo, sobre qué elemento o ámbito y qué `Administrador del Sistema` intervino.

La propia política de auditabilidad no podrá utilizarse para impedir la trazabilidad de los cambios realizados sobre ella.

La trazabilidad de la propia política conserva su fundamento e histórico funcional incluso cuando Auditoria no se utilice. Esta garantía no exige generar de forma oculta Auditorias de la operativa deshabilitada ni reconstruir como auditado un periodo en que no lo estuvo.

**Conceptos relacionados:** auditabilidad, Auditoria, Administrador del Sistema, Configuracion, trazabilidad.

**Relacionada con:** RN-AUD-003, RN-AUD-011, RN-AUD-012.

---

#### RN-AUD-014 — Conservación de Auditorias ante cambios de auditabilidad

**Enunciado:** la activación, desactivación o modificación posterior de la auditabilidad de un elemento no podrá modificar, eliminar, ocultar ni reinterpretar las Auditorias ya registradas sobre él.

Los cambios de auditabilidad producirán únicamente los efectos futuros permitidos por las reglas aplicables.

**Conceptos relacionados:** Auditoria, auditabilidad, histórico de Auditoria, trazabilidad.

**Relacionada con:** RN-AUD-011, RN-AUD-012, RN-AUD-013, RN-CFG-002.

---

#### RN-AUD-015 — Correlación de actuaciones auditadas

**Enunciado:** cuando una misma operación funcional, administrativa o técnica relevante origine varias Auditorias sobre distintos elementos principales, deberá poder conservarse información suficiente para correlacionarlas cuando ello resulte necesario para reconstruir conjuntamente la actuación.

La correlación no sustituirá las relaciones funcionales existentes entre los conceptos del dominio ni obliga en este nivel a introducir una clase `OperacionAuditoria`.

**Conceptos relacionados:** Auditoria, correlación, actuación, entidad auditada, trazabilidad.

**Relacionada con:** RN-AUD-002, RN-AUD-003.

---

#### RN-AUD-016 — Auditoria no recursiva

**Enunciado:** Auditoria no se someterá a Auditoria recursiva como regla general.

La protección y trazabilidad excepcional de operaciones administrativas sobre la infraestructura de Auditoria deberán resolverse mediante mecanismos que no generen una cadena recursiva indefinida de registros de Auditoria.

**Conceptos relacionados:** Auditoria, recursividad, trazabilidad, seguridad.

**Relacionada con:** RN-AUD-011, RN-AUD-013.

---

#### RN-AUD-017 — Auditabilidad independiente del histórico funcional

**Enunciado:** que un elemento sea o deje de ser auditable no modificará su responsabilidad de conservar los hechos, relaciones, estados, resultados, Fechas, documentos u otra información funcional necesaria para interpretar su histórico.

Auditoria complementará dicha información sin convertirse en su sustituto.

**Conceptos relacionados:** auditabilidad, Auditoria, histórico funcional, trazabilidad.

**Relacionada con:** RN-AUD-001, RN-AUD-002, RN-AUD-008, RN-AUD-014.

---

#### RN-AUD-018 — Desactivación diferida de la auditabilidad

**Enunciado:** la desactivación de la auditabilidad de un elemento o ámbito previamente auditable no producirá efectos inmediatos.

Deberá registrarse inicialmente como solicitud de desactivación y deberá transcurrir un periodo de seguridad prudencial antes de que pueda ser refrendada. La duración y representación concreta de dicho periodo se resolverán en el diseño de `Configuracion`.

La garantía también se aplica si la retirada se pretende obtener indirectamente mediante cambios de valores o de Configuracion asignada. Mientras no se complete la transición válida, un valor solicitado de deshabilitación no se publica como efectivo para el ámbito previamente auditable.

**Conceptos relacionados:** auditabilidad, desactivación, periodo de seguridad, Configuracion, Administrador del Sistema.

**Relacionada con:** RN-AUD-012, RN-AUD-013, RN-CFG-008.

---

#### RN-AUD-019 — Refrendo de la desactivación de auditabilidad

**Enunciado:** una solicitud de desactivación de auditabilidad solo podrá producir efectos después del periodo de seguridad aplicable y mediante un refrendo posterior válido del `Administrador del Sistema`.

Solicitud y refrendo constituyen actuaciones diferenciadas. Esta regla no exige en este nivel que intervengan dos administradores distintos ni fija el mecanismo técnico del refrendo.

**Conceptos relacionados:** auditabilidad, refrendo, Administrador del Sistema, periodo de seguridad, Configuracion.

**Relacionada con:** RN-AUD-012, RN-AUD-013, RN-AUD-018.

---

#### RN-AUD-020 — Mantenimiento de la auditabilidad durante una desactivación pendiente

**Enunciado:** mientras una solicitud de desactivación no haya sido válidamente refrendada y hecha efectiva conforme a las reglas aplicables, el elemento o ámbito continuará siendo auditable.

La cancelación, falta de refrendo o cualquier situación que impida completar válidamente la desactivación no deberá reducir silenciosamente la trazabilidad. Una desactivación posterior no reinterpretará retroactivamente las actuaciones producidas durante el periodo pendiente.

**Conceptos relacionados:** auditabilidad, desactivación pendiente, Auditoria, trazabilidad, refrendo.

**Relacionada con:** RN-AUD-013, RN-AUD-014, RN-AUD-018, RN-AUD-019.

---

#### RN-AUD-021 — Consulta de Auditoria bajo autorización específica

**Enunciado:** la consulta de Auditoria estará reservada exclusivamente al `Administrador del Sistema`. Además de comprobar que actúa bajo ese contexto administrativo, el acceso deberá limitarse a los registros, ámbitos, elementos e información que su autorización efectiva permita conocer.

Un Gestor, Instructor, Alumno u otro Usuario que no actúe como Administrador del Sistema no podrá consultar Auditoria por el mero hecho de disponer de una cuenta, intervenir en la actuación o conocer el elemento auditado. Una misma persona con varias funciones deberá utilizar su contexto de Administrador del Sistema para esta consulta.

La capacidad de realizar o gestionar una actuación, administrar la política de auditabilidad o conocer un elemento del dominio no concederá por sí sola acceso universal a sus Auditorias. Los criterios de búsqueda y las relaciones de correlación tampoco ampliarán el ámbito autorizado ni permitirán conocer información protegida de otros contextos.

La consulta no modificará o eliminará registros, no cambiará la política de auditabilidad y no reconstruirá como existentes Auditorias que no estén conservadas. Un resultado vacío significará únicamente que no se han obtenido coincidencias dentro del alcance autorizado y efectivamente consultado; no demostrará ausencia histórica de actuaciones. La ausencia de Auditoria no sustituirá la comprobación del histórico funcional o de las evidencias responsables.

Una limitación o imposibilidad de consulta deberá distinguirse de una consulta completada sin coincidencias. El resultado y las limitaciones se comunicarán sin revelar registros o detalles fuera de autorización.

**Conceptos relacionados:** Auditoria, Administrador del Sistema, Usuario, Rol, Permiso, ámbito de autorización, elemento auditado, correlación, histórico funcional.

**Relacionada con:** RN-SEG-001, RN-AUD-002, RN-AUD-008, RN-AUD-011, RN-AUD-014, RN-AUD-015.

---

### 5.18. Formación teórica

**Índice del área**

* [`RN-FOR-001` — Diferenciar temario, formación impartida y Examen](#rn-for-001--diferenciar-temario-formación-impartida-y-examen)
* [`RN-FOR-002` — Determinar la naturaleza de la exigencia teórica según el contexto](#rn-for-002--determinar-la-naturaleza-de-la-exigencia-teórica-según-el-contexto)
* [`RN-FOR-003` — Diferenciar planificación y realización docente](#rn-for-003--diferenciar-planificación-y-realización-docente)
* [`RN-FOR-004` — Diferenciar matrícula, asistencia, participación y cumplimiento](#rn-for-004--diferenciar-matrícula-asistencia-participación-y-cumplimiento)
* [`RN-FOR-005` — Diferenciar las magnitudes temporales de la formación](#rn-for-005--diferenciar-las-magnitudes-temporales-de-la-formación)
* [`RN-FOR-006` — Separar contenido docente y estructura de Examen](#rn-for-006--separar-contenido-docente-y-estructura-de-examen)

#### RN-FOR-001 — Diferenciar temario, formación impartida y Examen

**Enunciado:** deberán mantenerse diferenciados el temario o conjunto de conocimientos teóricos aplicable, la formación teórica efectivamente impartida y el Examen mediante el que se evalúen conocimientos cuando corresponda.

La existencia de un temario teórico no implicará por sí sola que exista una obligación normativa de recibir un curso teórico organizado por una Empresa o Centro.

**Conceptos relacionados:** formación teórica, temario, contenido, Examen, Título, Acta, Normativa.

---

#### RN-FOR-002 — Determinar la naturaleza de la exigencia teórica según el contexto

**Enunciado:** la formación de naturaleza teórica deberá interpretarse conforme al `Titulo`, la Normativa, la vigencia, el ámbito y la actividad concreta a la que pertenezca.

Cuando corresponda deberá distinguirse entre:

* formación teórica obligatoria cuya impartición o realización sea requisito;
* conocimientos teóricos cuya superación se acredite mediante Examen;
* componentes teóricos integrados en una Practica o curso reglamentario;
* y preparación académica adicional organizada dentro del margen permitido.

No deberá imponerse a todos los Títulos una única estructura o régimen de formación teórica.

**Conceptos relacionados:** Título, formación teórica, Practica, Examen, Normativa, Acta.

**Relacionada con:** RN-TIT-002, RN-NOR-001, RN-NOR-002, RN-NOR-006.

---

#### RN-FOR-003 — Diferenciar planificación y realización docente

**Enunciado:** una actividad o unidad de formación teórica planificada, reprogramada o incluida en calendario no deberá considerarse efectivamente impartida únicamente por existir dicha planificación.

Cuando la realización tenga relevancia funcional deberá conservarse información suficiente para conocer qué ocurrió realmente y bajo qué condiciones.

`EventoCalendario` organiza temporalmente el hecho, pero no sustituye al hecho docente realizado.

**Conceptos relacionados:** formación teórica, Acta, EventoCalendario, Fecha, Instructor, realización, histórico funcional.

**Relacionada con:** RN-CAL-005, RN-AUD-001.

---

#### RN-FOR-004 — Diferenciar matrícula, asistencia, participación y cumplimiento

**Enunciado:** la matrícula de un `AlumnoActa`, su previsión de participación, su asistencia o participación efectiva, la finalización de una actividad y la satisfacción de una condición formativa deberán mantenerse diferenciadas cuando representen hechos distintos.

La asistencia o participación no implicará automáticamente cumplimiento salvo que las condiciones aplicables establezcan que sea suficiente.

Cuando el cumplimiento deba determinarse individualmente se realizará en el contexto del `AlumnoActa` correspondiente.

**Conceptos relacionados:** AlumnoActa, formación teórica, asistencia, participación, cumplimiento, Requisito, evidencia.

**Relacionada con:** RN-NOR-005, RN-DOC-009, RN-AUD-006.

---

#### RN-FOR-005 — Diferenciar las magnitudes temporales de la formación

**Enunciado:** las magnitudes temporales utilizadas para definir, planificar, impartir o acreditar formación deberán conservar su significado propio y no sustituirse automáticamente entre sí.

Cuando existan deberán poder distinguirse, entre otras:

* carga formativa de referencia;
* mínimo normativo;
* previsión de Plantilla;
* horas programadas;
* duración de actividades o unidades formativas;
* horas efectivamente impartidas;
* horas-persona de intervención de Instructor;
* y duración o participación individual acreditable.

La suma de horas de varios Instructores que intervengan simultáneamente no deberá utilizarse como duración de la formación recibida por los Alumnos.

**Conceptos relacionados:** Título, Plantilla de Acta, Acta, Instructor, AlumnoActa, duración, formación.

**Relacionada con:** RN-NOR-006, RN-AUD-001.

---

#### RN-FOR-006 — Separar contenido docente y estructura de Examen

**Enunciado:** los contenidos, bloques, materias u otras unidades utilizadas para organizar la docencia no deberán identificarse automáticamente con `TituloExamenModulo` ni `TituloExamenMateria`.

Cuando exista correspondencia entre lo enseñado y lo evaluado podrá conservarse la relación necesaria, pero formación y evaluación deberán mantener identidad y responsabilidades diferenciadas.

**Conceptos relacionados:** formación teórica, contenido, TituloExamenModulo, TituloExamenMateria, Examen, Título.

**Relacionada con:** RN-EVA-002.

---

### 5.19. Datos de contacto

**Índice del área**

* [`RN-CON-001` — Pertenencia funcional del dato de contacto](#rn-con-001--pertenencia-funcional-del-dato-de-contacto)
* [`RN-CON-002` — Clasificación funcional obligatoria mediante Tipo](#rn-con-002--clasificación-funcional-obligatoria-mediante-tipo)
* [`RN-CON-003` — Elementos asociados de contacto extensibles](#rn-con-003--elementos-asociados-de-contacto-extensibles)
* [`RN-CON-004` — Modificación de contacto y preservación de usos anteriores](#rn-con-004--modificación-de-contacto-y-preservación-de-usos-anteriores)

#### RN-CON-001 — Pertenencia funcional del dato de contacto

**Enunciado:** cada `Direccion`, `Email` y `Telefono` deberá corresponder funcionalmente a un único elemento asociado. Un elemento asociado admitido podrá disponer de cero o múltiples instancias del mecanismo de contacto aplicable.

La transversalidad no deberá resolverse conceptualmente mediante una superclase artificial `Contactable` ni mediante clases intermedias específicas por cada elemento asociado salvo que una necesidad funcional futura aporte información o responsabilidad propia que lo justifique.

Conforme a DC-032, PersonaContacto conserva una Persona y un único elemento asociado admitido, inicialmente Empresa o Centro. Sus funciones conocidas son opcionales y múltiples mediante Tipo en el vínculo; no un cargo global de Persona o Rol de seguridad. Los medios personales pertenecen a Persona, pueden ser múltiples incluso del mismo Tipo y no se copian al vínculo. Las colecciones personas_contacto de Empresa y Centro son derivadas; los medios generales de esas organizaciones conservan sus propietarios. No se exige prever duración laboral: los cambios comunicados conservan el histórico pertinente.

**Conceptos relacionados:** Direccion, Email, Telefono, Persona, PersonaContacto, Empresa, Centro, elemento asociado, contacto transversal.

---

#### RN-CON-002 — Clasificación funcional obligatoria mediante Tipo

**Enunciado:** cada `Direccion`, `Email` y `Telefono` deberá disponer de exactamente una clasificación funcional principal mediante `Tipo`. Un mismo `Tipo` podrá clasificar cero o múltiples instancias de cada mecanismo de contacto.

Los valores concretos y la profundidad de la jerarquía de `Tipo` permanecerán abiertos y extensibles. Las posibles clasificaciones no deberán convertirse por defecto en clases independientes.

La clasificación adicional de la denominación de vía ya está definida en DC-025 mediante tipo_via, opcional e independiente de la clasificación funcional principal obligatoria. No se exige un tipo de vía para toda localización ni se utiliza para sustituir la función principal.

**Conceptos relacionados:** Tipo, Direccion, Email, Telefono, clasificación funcional.

---

#### RN-CON-003 — Elementos asociados de contacto extensibles

**Enunciado:** el conjunto de elementos asociados de `Direccion`, `Email` y `Telefono` deberá permanecer extensible. Conforme al registro inicial de DC-025 §16.2, `Direccion` admite `Persona`, `Empresa`, `Centro`, `LugarExamen`, `LugarPractica`, `BuqueBase`, `Vehiculo`, `Remolque`, `Desplazamiento` y `EventoCalendario`; `Email` admite `Persona`, `Empresa`, `Centro`, `LugarExamen` y `LugarPractica`; y `Telefono` admite esos mismos elementos asociados y además `Buque`.

La lista documenta la admisión inicial vigente y no constituye una enumeración estructural cerrada. Instalaciones u otros conceptos podrán incorporarse cuando exista clase y finalidad justificadas y se defina expresamente su admisión, pertenencia, ámbito e histórico conforme a DC-025 §16. No se resuelven referencias a una clase indeterminada por figurar como posibilidad de ampliación. La admisión de un elemento asociado para un mecanismo no implicará automáticamente que el mismo elemento asociado admita los otros mecanismos de contacto.

**Conceptos relacionados:** Direccion, Email, Telefono, Persona, Empresa, Centro, LugarExamen, LugarPractica, Buque, BuqueBase, Vehiculo, Remolque, Desplazamiento, EventoCalendario.

---

#### RN-CON-004 — Modificación de contacto y preservación de usos anteriores

**Enunciado:** la modificación de una Direccion, un Email o un Telefono existente deberá conservar su identidad y pertenencia a un único elemento asociado admitido, la naturaleza del mecanismo y exactamente una clasificación funcional principal compatible mediante Tipo.

La modificación se realizará por un Usuario bajo autorización efectiva para la actuación, el contacto y el elemento asociado. Podrán intervenir Gestor, Alumno e Instructor mediante su identidad de acceso cuando dispongan de dicha autorización; ni el papel desempeñado ni ser titular del contacto la conceden automáticamente. No podrá utilizarse para reasignar silenciosamente el contacto a otro elemento, transformar una modalidad en otra, fusionar identidades o sustituir la gestión de una instancia distinta. La clasificación funcional podrá revisarse cuando la propuesta y el contexto lo permitan, conservando su significado anterior cuando resulte necesario para interpretar usos históricos.

El contenido anterior que haya determinado destinos, canales, actuaciones o decisiones deberá seguir siendo interpretable conforme al momento en que fue utilizado, independientemente de Auditoria. Actualizar el contacto no modificará automáticamente comunicaciones, Resultados, preferencias o hechos anteriores ni repetirá envíos. El nuevo contenido podrá utilizarse posteriormente sólo conforme a las reglas del contexto correspondiente.

Modificar un dato no acreditará por sí mismo titularidad real, accesibilidad, consentimiento, verificación externa, residencia o disponibilidad, ni autorizará el uso de un canal. La información necesaria y su admisibilidad dependerán del mecanismo, la función y el contexto, sin imponer una estructura postal o comprobación externa universal.

**Conceptos relacionados:** Direccion, Email, Telefono, elemento asociado, Tipo, Usuario, histórico funcional, Notificacion, canal, preferencias.

**Relacionada con:** RN-CON-001/002/003, RN-SEG-001, RN-AUD-001/002, RN-CFG-009.

---

### 5.20. Personas e identidad personal

**Índice del área**

* [RN-PER-001 — Alta e identidad común de Persona](#rn-per-001--alta-e-identidad-común-de-persona)
* [RN-PER-002 — Alta de Persona independiente o desde contexto](#rn-per-002--alta-de-persona-independiente-o-desde-contexto)
* [RN-PER-003 — Modificación de datos comunes de la misma Persona](#rn-per-003--modificación-de-datos-comunes-de-la-misma-persona)

#### RN-PER-001 — Alta e identidad común de Persona

**Enunciado:** el Gestor autorizado deberá poder registrar una Persona física como identidad personal común reutilizable, aunque todavía no sea Alumno, Instructor ni disponga de Usuario. Deberá conservarse información suficiente para identificarla conforme a las reglas responsables y contrastarse una posible identidad existente antes de crear otra. La identidad común no deberá duplicarse al adquirir funciones o participar en documentos.

El Gestor determinará la función o participación que corresponda en el contexto responsable. Persona, especialización y participación conservarán sus identidades y reglas propias. El alta personal no deberá constituir por sí sola todas esas funciones ni conceder acceso. Rol de seguridad corresponde a Usuario y sus asignaciones, conforme a RN-SEG-004; no se asignará directamente a Persona por desempeñar una función.

La autorización, suficiencia y correspondencia deberán comprobarse sin imponer un documento de identidad, contacto o cuenta universales que no estén establecidos por las fuentes responsables. Una identidad ambigua no autoriza alta duplicada, fusión o corrección silenciosa. Deberán conservarse fundamento, actor/origen e histórico exigibles.

**Conceptos relacionados:** Persona, Alumno, Instructor, Usuario, función, participación, identidad e histórico.

**Relacionada con:** RN-SEG-004, RN-AUD-001, RN-AUD-002, RN-AUD-003, RN-AUD-004.

**Origen:** decisión del responsable funcional; definición de Persona en DOM-001 y DOM-003 §§4.4/4.5/5.1/5.2. No se imponen validaciones técnicas históricas por esta regla.

---

#### RN-PER-002 — Alta de Persona independiente o desde contexto

**Enunciado:** el alta de Persona deberá poder iniciarse de forma independiente o como complemento durante la creación de Usuario y la creación o mantenimiento de los documentos donde vaya a participar. Los distintos puntos de entrada reutilizarán la misma identidad y capacidad de alta, con autorización específica para dicha alta y para la actuación de origen.

Cuando exista un contexto de origen deberá mantenerse identificable el trabajo pertinente y comunicarse el resultado real para continuar con una Persona registrada o existente inequívocamente reconocida. El proceso de origen deberá revalidar su propia continuación: disponer de Persona no acredita vínculo, participación, función o documento completados.

No confirmación, impedimento o resultado incierto no deberán convertirse en alta completa ficticia ni continuación con identidad inexistente. Un alta válida no deberá eliminarse automáticamente por cancelación posterior del documento de origen. No se impone transacción, rollback, interfaz o mecanismo técnico concreto.

**Conceptos relacionados:** Persona, Usuario, documento de origen, función, participación, contexto e histórico.

**Relacionada con:** RN-PER-001, RN-SEG-004, RN-AUD-001, RN-AUD-003.

**Origen:** decisión del responsable funcional. La posibilidad general de alta desde contexto se aplica a elementos realmente participantes y según sus propias fuentes; no concede facultad indiscriminada para crear cualquier concepto desde cualquier documento.

---

#### RN-PER-003 — Modificación de datos comunes de la misma Persona

**Enunciado:** la modificación de datos personales comunes deberá actuar sobre una Persona física existente e inequívocamente identificada, conservando su identidad y la de sus relaciones. Corregir o actualizar sus datos no deberá sustituir a la persona física, fusionar identidades, crear otra Persona o reasignar participaciones de forma implícita.

El Gestor con facultad específica deberá poder proponer la corrección o actualización de información personal común admitida por sus fuentes responsables. La condición de Gestor, la cuenta o un contexto de trabajo no otorgarán autorización universal; deberán comprobarse actuación, Persona, ámbito, datos y fundamento pertinentes. No se impondrán DNI, contacto, cuenta u otros datos obligatorios universales sin fuente responsable.

La propuesta deberá contrastarse con la información conservada y los antecedentes permitidos para mantener la correspondencia con la misma persona física. Una semejanza de nombre, documento o contacto no resolverá por sí sola la identidad. Conflicto o indeterminación esenciales impedirán aplicar la propuesta; no habilitarán fusión, sustitución o corrección silenciosa de otra Persona. Una propuesta ya conservada de forma equivalente no producirá modificación ficticia.

Antes de aplicar un cambio efectivo deberán precisarse y presentarse la propuesta, fundamento y efectos pertinentes, obtener confirmación y revalidar autorización, identidad, datos y condiciones. La no confirmación o un impedimento previo no aplicarán esa propuesta. Se conservarán información resultante, alcance, fundamento e histórico exigibles; parcialidad, fallo o indeterminación se comunicarán como hechos y límites, sin modificación completa o reversión supuestas.

El cambio de información común no deberá reinterpretar hechos anteriores o documentación ya emitida desde los valores actuales. La identidad personal reutilizada permanecerá, sin duplicar sus datos en Alumno, Instructor o Usuario. No se impone congelar todas las consultas actuales, copiar toda la Persona en cada participación ni crear versionado físico universal; cada hecho conservará el contexto histórico realmente exigible. Rectificar un hecho anterior requiere su propia actuación responsable, no se ejecuta silenciosamente por modificar Persona.

Este objetivo no modificará por sí mismo contactos, Documentos o Enlaces, datos específicos de Alumno o Instructor, participaciones, vínculo con Usuario, credenciales, Roles, Permisos o estado de acceso. La titularidad de una Persona no habilitará automáticamente autoservicio sobre todos sus datos; una eventual ampliación precisará facultad y alcance responsables.

**Conceptos relacionados:** Persona, identidad física, información común, fundamento, histórico funcional, Alumno, Instructor, Usuario.

**Relacionada con:** RN-PER-001/002, RN-SEG-001/004, RN-AUD-001/002/003 y RN-CAL-001/002 cuando proceda.

**Origen:** DOM-003 §5.1, RN-PER-001/002 y delimitación de CU-075. La identidad común y la ausencia de duplicación no imponen validaciones o procedimientos heredados.

---

## 6. Excepciones y variaciones

Las reglas de negocio representan el comportamiento general que debe respetarse dentro del dominio FAVM.

Determinadas reglas podrán admitir excepciones o variaciones únicamente cuando la propia regla, la Normativa aplicable u otra condición válida del dominio permita dicha variación.

Una excepción no constituye autorización genérica para incumplir una regla.

Las excepciones o variaciones podrán estar justificadas, según corresponda, por:

* Normativa;
* ámbito territorial;
* administración u organismo competente;
* Título;
* TituloConvocatoriaExamen;
* condiciones organizativas permitidas;
* condiciones individuales;
* situaciones excepcionales expresamente admitidas;
* u otra circunstancia válida establecida por el dominio.

Las excepciones no deberán interpretarse como eliminación de la regla general.

Cuando una excepción resulte aplicable deberá poder determinarse:

* qué regla afecta;
* cuál es su fundamento;
* a qué contexto corresponde;
* durante qué periodo resulta válida cuando exista limitación temporal;
* y qué consecuencia funcional produce.

La aplicación de una excepción deberá respetar siempre las obligaciones superiores que no admitan excepción.

### 6.1. Excepciones normativas

Cuando la Normativa aplicable establezca o permita una excepción a una regla general, dicha excepción deberá aplicarse únicamente dentro del ámbito y vigencia correspondientes.

La existencia de una excepción normativa en un territorio, TituloConvocatoriaExamen, periodo u otro contexto aplicable no deberá extenderse automáticamente a otros contextos.

### 6.2. Variaciones territoriales o administrativas

Un mismo Título podrá estar sometido a diferencias de aplicación derivadas de:

* comunidad autónoma;
* administración competente;
* organismo;
* TituloConvocatoriaExamen;
* LugarExamen;
* u otras condiciones territoriales o administrativas.

Estas variaciones deberán mantenerse dentro de los límites establecidos por la Normativa aplicable y no deberán extrapolarse automáticamente fuera de su ámbito.

### 6.3. Variaciones organizativas

Una Empresa o, cuando funcionalmente corresponda, un Centro podrá adaptar determinados aspectos organizativos de un Acta cuando dicha adaptación esté permitida por las reglas de negocio y la Normativa aplicable.

Las variaciones organizativas no podrán:

* reducir requisitos mínimos obligatorios;
* contradecir la Normativa aplicable;
* alterar condiciones que no admitan variación;
* ni implicar por sí mismas la existencia de una Configuracion asignada al Centro.

Cuando la variación proceda de valores configurables de Empresa deberá aplicarse mediante la Configuracion asignada y las reglas de precedencia correspondientes.

### 6.4. Excepciones individuales

Determinadas condiciones podrán variar para un AlumnoActa concreto cuando exista una causa válida que justifique un tratamiento individual y dicha variación esté permitida.

Estas variaciones podrán afectar, entre otros aspectos, a:

* Fechas;
* TituloConvocatoriaExamen o AlumnoActaConvocatoria;
* planificación mediante EventoCalendario;
* reconocimientos;
* Documento;
* requisitos o prerrequisitos;
* TituloPractica, ActaPractica o AlumnoActaPractica;
* condiciones económicas;
* Notificaciones;
* recursos o Desplazamientos;
* u otras condiciones individuales permitidas.

La excepción individual no deberá modificar automáticamente las condiciones generales aplicables a los demás participantes.

La existencia de una circunstancia individual no permitirá ignorar requisitos que no admitan excepción.

### 6.5. Registro de excepciones relevantes

Cuando una excepción tenga efectos sobre el cumplimiento de una regla de negocio deberá conservarse la información necesaria para interpretar posteriormente:

* la regla general afectada;
* la excepción aplicada;
* su fundamento o justificación;
* el contexto al que se aplicó;
* las Fechas funcionales o condiciones temporales de aplicación cuando correspondan;
* la evidencia necesaria cuando resulte exigible;
* y la consecuencia funcional producida.

La conservación de esta información deberá formar parte del histórico funcional cuando sea necesaria para interpretar correctamente el hecho resultante.

### 6.6. Excepciones no implícitas

La ausencia de una prohibición explícita no deberá interpretarse automáticamente como existencia de una excepción.

Toda excepción deberá estar respaldada por una regla, Normativa, condición del dominio o decisión organizativa permitida.

---

## 7. Trazabilidad

Catálogo funcional relacionado: [RF-000](../03-requisitos/RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md). La trazabilidad no acredita implementación o prueba por sí sola.


### 7.1. Trazabilidad con el dominio

Cada regla de negocio deberá ser coherente con:

* los conceptos y la visión funcional definidos en `DOM-000 — Mapa del dominio`;
* los términos canónicos establecidos en `DOM-001 — Glosario del dominio`;
* y las relaciones, responsabilidades y cardinalidades conceptuales consolidadas en `[DOM-003 — Modelo conceptual del dominio](DOM-003-Modelo-Conceptual-Dominio.md)`.

Cuando una regla utilice un concepto cuyo significado o relación conceptual cambie, deberá revisarse si dicho cambio afecta a su interpretación.

`DOM-002` no deberá redefinir innecesariamente conceptos cuya responsabilidad corresponda a `DOM-001` ni relaciones o cardinalidades cuya responsabilidad corresponda a `DOM-003`.

### 7.2. Trazabilidad con normativa

Las reglas derivadas total o parcialmente de normativa deberán poder relacionarse con la disposición, referencia o fuente correspondiente cuando dicha información esté disponible.

La trazabilidad normativa deberá permitir determinar, cuando resulte necesario:

* origen;
* ámbito;
* vigencia y Fechas funcionales cuando corresponda;
* y relación con la regla de negocio.

La ausencia de una referencia normativa detallada no deberá impedir documentar una regla funcional conocida cuando exista base suficiente para establecerla.

Cuando dicha referencia resulte necesaria para justificar, interpretar o mantener la regla, deberá quedar identificada como información pendiente de completar.

### 7.3. Trazabilidad con requisitos

Los requisitos funcionales y demás requisitos deberán poder relacionarse con las reglas de negocio que justifiquen su existencia cuando dicha relación resulte aplicable.

Una regla podrá originar o condicionar uno o varios requisitos.

Un requisito podrá depender de una o varias reglas.

### 7.4. Trazabilidad con casos de uso

Los casos de uso deberán identificar las reglas de negocio relevantes para:

* precondiciones;
* validaciones;
* flujos;
* restricciones;
* Resultados;
* excepciones;
* y postcondiciones;

cuando dichas reglas afecten a su comportamiento.

### 7.5. Trazabilidad con diseño

Las reglas podrán afectar a:

* clases;
* relaciones;
* atributos;
* Estados;
* operaciones;
* servicios;
* persistencia;
* validaciones;
* restricciones;
* y otros elementos de diseño.

La trazabilidad con el diseño deberá expresar qué elementos permiten cumplir una regla sin convertir la solución técnica en parte de la definición funcional de dicha regla.

Una regla de negocio no deberá modificarse únicamente para acomodarse a una limitación técnica de implementación.

### 7.6. Trazabilidad con pruebas

Las reglas que puedan comprobarse funcionalmente deberán servir como referencia para definir pruebas que permitan verificar su cumplimiento.

Una misma regla podrá requerir varias pruebas para cubrir:

* comportamiento normal;
* límites;
* excepciones;
* condiciones temporales;
* cambios de estado;
* y situaciones históricas.

### 7.7. Relaciones entre reglas

Cuando una regla dependa, complemente o limite a otra deberá indicarse mediante sus identificadores cuando dicha relación resulte relevante.

Las relaciones podrán documentarse mediante el campo:

`**Relacionada con:**`

cuando sea necesario.

### 7.8. Matriz de trazabilidad

No será obligatorio incorporar en `DOM-002` una matriz completa de trazabilidad.

Cuando el volumen y madurez de:

* requisitos;
* procesos;
* casos de uso;
* elementos de diseño;
* y pruebas

hagan útil una visión consolidada de sus relaciones, podrá mantenerse una matriz de trazabilidad en un documento especializado o mediante otro mecanismo documental adecuado.

La ausencia de una matriz centralizada no exime de mantener las referencias de trazabilidad necesarias entre los documentos afectados.

---

## 8. Incorporación y modificación de reglas

### 8.1. Incorporación de una nueva regla

Una nueva regla deberá incorporarse cuando se identifique una condición, restricción, obligación o comportamiento funcional que:

* pertenezca al dominio;
* deba cumplirse;
* no esté suficientemente cubierto por una regla existente;
* y resulte relevante para interpretar o validar el funcionamiento del sistema.

Antes de crearla deberá comprobarse que no se trata únicamente de:

* una definición conceptual;
* una decisión de diseño;
* una regla ya existente expresada de otra forma;
* una excepción de otra regla;
* o una consecuencia que pueda derivarse directamente de una regla existente.

### 8.2. Selección del área

Toda nueva regla deberá asignarse al área que represente mejor su finalidad principal.

Cuando una regla afecte a varias áreas no deberá duplicarse.

Deberá ubicarse en una sola área y relacionarse con las reglas de otras áreas cuando resulte necesario.

### 8.3. Asignación del identificador

Las nuevas reglas utilizarán el siguiente número disponible dentro de su área.

Ejemplo:

Si la última regla existente del área `PRA` es:

`RN-PRA-008`

la siguiente regla incorporada será:

`RN-PRA-009`

Los identificadores no deberán renumerarse para rellenar huecos producidos por reglas retiradas.

### 8.4. Modificación de una regla

Una regla podrá modificarse cuando:

* cambie el conocimiento del dominio;
* cambie la Normativa aplicable;
* se detecte una ambigüedad;
* se identifique una condición no contemplada;
* cambien las decisiones funcionales;
* o resulte necesario mejorar su precisión.

Una modificación que conserve esencialmente el mismo significado deberá mantener el identificador de la regla.

### 8.5. Cambio sustancial de significado

Cuando una modificación transforme una regla hasta representar una obligación funcional diferente deberá evaluarse si corresponde:

* sustituir la regla existente;
* retirar la regla anterior;
* o crear una nueva regla con identificador diferente.

No deberá mantenerse el mismo identificador para dos significados funcionalmente incompatibles.

### 8.6. División de una regla

Cuando una regla contenga varias obligaciones independientes podrá dividirse en varias reglas.

La regla original deberá:

* mantenerse si conserva significado propio;
* o marcarse como sustituida cuando quede completamente reemplazada.

Las nuevas reglas recibirán identificadores nuevos.

### 8.7. Fusión de reglas

Cuando dos o más reglas representen realmente la misma obligación podrán fusionarse.

Deberá seleccionarse una regla principal o crearse una nueva cuando resulte necesario.

Los identificadores retirados no deberán reutilizarse.

### 8.8. Regla sustituida

Cuando una regla sea reemplazada por otra deberá conservarse la referencia necesaria para conocer:

* qué regla la sustituyó;
* por qué fue sustituida;
* y, cuando corresponda, desde qué momento.

Una regla sustituida no deberá eliminarse cuando resulte necesaria para interpretar hechos históricos o documentación anterior.

### 8.9. Regla retirada

Una regla podrá retirarse cuando deje de formar parte del dominio y no exista una regla que la sustituya directamente.

Su identificador quedará reservado y no podrá reutilizarse.

### 8.10. Impacto de los cambios

La modificación, sustitución o retirada de una regla deberá provocar la revisión de los elementos que dependan de ella cuando corresponda.

Podrán verse afectados:

* otras reglas;
* requisitos;
* casos de uso;
* procesos;
* Normativa documentada;
* modelo conceptual;
* diseño;
* datos;
* pruebas;
* documentación;
* e histórico funcional.

Cuando el cambio afecte a conceptos, terminología, relaciones, cardinalidades o responsabilidades conceptuales deberá revisarse específicamente su impacto sobre:

* `DOM-000`, cuando afecte al mapa o contexto general;
* `DOM-001`, cuando afecte al vocabulario o significado canónico;
* `DOM-003`, cuando afecte a relaciones, responsabilidades o cardinalidades;
* y los demás documentos dependientes que utilicen la regla modificada.

### 8.11. Conservación histórica

Los cambios realizados sobre las reglas de negocio no deberán provocar una reinterpretación automática de hechos históricos que deban entenderse conforme a reglas anteriores.

Cuando resulte necesario deberá poder determinarse qué reglas o condiciones eran aplicables en el momento en que se produjo el hecho.



---

## 9. Identificadores retirados

| Identificador | Situación |
|---|---|
| RN-DOC-018 | Retirado. No constituye regla vigente ni justifica un caso de uso de modificación de datos de Documento. Su identificador no se reutiliza. |

El contenido de un documento externo no se modifica desde el Sistema. Si cambia fuera del Sistema sin cambiar su enlace, ese hecho no exige por sí solo detectar el cambio, actualizar datos, versionar o copiar el recurso, modificar Enlace, generar Auditoria o revisar acreditaciones y decisiones anteriores. Esta delimitación vigente no rehabilita la regla retirada.
