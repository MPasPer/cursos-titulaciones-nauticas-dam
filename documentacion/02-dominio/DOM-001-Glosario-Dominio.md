# DOM-001 — Glosario del dominio

| Campo                       | Valor                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |
|-----------------------------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Glosario del dominio                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| **Identificador**           | DOM-001                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| **Versión**                 | 1.6 |
| **Estado**                  | Consolidado                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| **Autor**                   | Miguel Ángel Pastora Pereila                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| **Fecha de creación**       | 2026-08-10                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
| **Última revisión**         | 2026-10-31 |
| **Descripción**             | Define el vocabulario canónico del dominio del sistema de gestión de formación y procesos asociados a titulaciones náuticas. FAVM es la implantación inicial de referencia. |
| **Documentos relacionados** | [DOM-000 — Mapa del dominio](DOM-000-Mapa-Dominio.md) · [DOM-002 — Reglas de negocio del dominio](DOM-002-Reglas-Negocio-Dominio.md) · [DOM-003 — Modelo conceptual del dominio](DOM-003-Modelo-Conceptual-Dominio.md) · [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md) · [NOM-000 — Nomenclatura general del proyecto](../01-nomenclatura/NOM-000-Nomenclatura-General.md) · [NOM-001 — Nomenclatura documental](../01-nomenclatura/NOM-001-Nomenclatura-Documental.md) · [NOM-002 — Nomenclatura de diseño y UML](../01-nomenclatura/NOM-002-Nomenclatura-de-Diseno-y-UML.md) · [NOM-003 — Nomenclatura de base de datos](../01-nomenclatura/NOM-003-Nomenclatura-de-Base-de-Datos.md) |
| **Dependencias**            | DOM-000, DOM-002, DOM-003, ARQ-000                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |
| **Palabras clave**          | dominio, glosario, vocabulario, terminología, conceptos, Acta, título, alumno, formación náutica                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |


**Actualización terminológica 2026-10-16:** se utiliza «por defecto» para los valores de Configuracion. El UsuarioRol del Rol por defecto se mantiene diferenciado de la referencia configurada; Configuracion puede aportar valores por defecto para sus distintos ámbitos responsables. La corrección conserva reglas, participantes, orden, tipos, extremos y estructura de los diagramas, y actualiza nombres, guardas y Documentation cuando contenían la denominación anterior. Los cierres materiales previos acreditan la redacción exportada en aquel momento; la nueva rotulación y Documentation de DA-066 requieren traslado al modelo y recontraste antes de afirmar coincidencia exacta actual. DS-018 sigue 0.1 En elaboración y su construcción continúa con la guía corregida. DA-067 sigue 0.1 En elaboración; su paso de valoración de efectos usa ya «Rol por defecto». No se añade un DS de CU-068 ni se inicia diseño técnico de Configuracion.

---

## Índice

1. [Propósito](#1-propósito)
2. [Alcance](#2-alcance)
3. [Reglas de uso del glosario](#3-reglas-de-uso-del-glosario)
4. [Glosario](#4-glosario)
5. [Relaciones y términos que no deben confundirse](#5-relaciones-y-términos-que-no-deben-confundirse)
6. [Términos históricos o no canónicos](#6-términos-históricos-o-no-canónicos)
7. [Incorporación y modificación de términos](#7-incorporación-y-modificación-de-términos)
8. [Trazabilidad](#8-trazabilidad)

---

## 1. Propósito

El presente documento define el vocabulario canónico del dominio utilizado por el sistema de gestión de formación y titulaciones náuticas.

Su finalidad es proporcionar una referencia común para interpretar de forma coherente los términos utilizados en:

* documentación de dominio;
* requisitos;
* reglas de negocio;
* normativa;
* procesos;
* casos de uso;
* documentación de diseño;
* modelos UML;
* modelos de datos;
* implementación;
* pruebas;
* y demás documentación relacionada con el proyecto.

Este documento no sustituye a `DOM-000 — Mapa del dominio`.

`DOM-000` define la estructura conceptual general, las relaciones y los límites del dominio.

`DOM-001` proporciona una definición breve y normalizada de los términos utilizados para describir dicho dominio.

Cuando un término necesite una explicación más amplia, deberá utilizarse como referencia el documento especializado correspondiente.

`DOM-001` constituye la fuente responsable del término canónico y del significado básico de cada concepto incluido en el glosario.

No deberá utilizarse para duplicar de forma exhaustiva:

* reglas de negocio;
* cardinalidades;
* restricciones de integridad;
* estructuras UML;
* estructuras de persistencia;
* ni detalles de implementación.

Cuando una definición necesite mencionar alguno de estos elementos para evitar una ambigüedad, deberá hacerlo únicamente con el detalle necesario para fijar el significado del término.

---

## 2. Alcance

El glosario recogerá los términos que tengan significado propio dentro del dominio del Sistema y cuya interpretación uniforme resulte necesaria para comprender el sistema.

Podrán incluirse:

* conceptos principales;
* participantes;
* conceptos organizativos;
* conceptos académicos;
* conceptos normativos;
* conceptos temporales;
* recursos;
* conceptos económicos;
* conceptos documentales;
* conceptos de comunicación;
* conceptos de clasificación mediante `Tipo`;
* conceptos funcionales de `Configuracion`;
* y otros términos funcionales relevantes.

No será necesario incluir palabras de uso general cuyo significado no presente ninguna particularidad dentro del dominio.

Tampoco se utilizará este documento como inventario de:

* clases UML;
* atributos;
* métodos;
* tablas;
* claves;
* índices;
* endpoints;
* componentes de interfaz;
* servicios técnicos;
* o elementos específicos de una tecnología.

La existencia de un término en este glosario no implica que deba existir una clase, tabla o componente técnico con el mismo nombre.

---

## 3. Reglas de uso del glosario

### 3.1. Término canónico

Cada concepto deberá disponer, cuando resulte necesario, de un término canónico utilizado como denominación preferente dentro de la documentación del proyecto.

Cuando existan varias denominaciones posibles para un mismo concepto, el glosario deberá indicar cuál debe utilizarse como término principal.

### 3.2. Sinónimos y denominaciones alternativas

Podrán documentarse sinónimos, abreviaturas o denominaciones habituales cuando ayuden a interpretar documentación normativa, histórica o externa.

Una denominación alternativa no deberá utilizarse como término canónico cuando el glosario establezca expresamente otra denominación.

### 3.3. Significado funcional

Las definiciones deberán expresar el significado del término dentro del dominio del Sistema.

No deberán limitarse a describir su representación técnica.

### 3.4. Términos relacionados

Cuando resulte útil, una definición podrá indicar otros términos con los que mantenga una relación especialmente relevante.

La existencia de esta referencia no sustituirá la descripción completa de las relaciones realizada en `DOM-000`.

### 3.5. Términos que pueden confundirse

Cuando dos conceptos tengan significados próximos pero diferentes, el glosario deberá señalar expresamente la distinción.

Este criterio será especialmente importante para conceptos como:

* Acta y plantilla de Acta;
* Título y titulación previa;
* requisito y prerrequisito;
* Persona, Alumno, Instructor y Usuario;
* Empresa y Centro;
* Centro y LugarPractica;
* Centro y LugarExamen;
* Practica, TituloPractica, ActaPractica y AlumnoActaPractica;
* Fecha y EventoCalendario;
* AlumnoActa y AlumnoActaTraslado;
* Centro y BuqueBase;
* ObligacionEconomica, Pago y ApunteContable;
* Notificacion y NotificacionDestinatario;
* dato de contacto y PreferenciaComunicacion;
* estado y resultado;
* `Configuracion` y Normativa;
* Plantilla de Acta y `Configuracion`;
* Alumno y AlumnoActa;
* Practica y Tipo de práctica;
* Centro de referencia de Buque y BuqueBase;
* Fecha funcional y marca temporal técnica;
* Resultado y situación académica final;
* dato de contacto, canal de comunicación y PreferenciaComunicacion;
* o precio del curso y tasa oficial.

### 3.6. Evolución

La modificación de una definición deberá realizarse teniendo en cuenta los documentos que utilicen el término.

Cuando un cambio altere significativamente su significado deberá revisarse su impacto sobre la documentación dependiente.

Las modificaciones de términos deberán contrastarse con DOM-000, DOM-002 y DOM-003 cuando afecten a conceptos, relaciones o reglas ya documentadas.

Cuando exista discrepancia entre documentos deberá identificarse si se trata de:

* una diferencia terminológica;
* una decisión conceptual más reciente;
* una regla de negocio;
* una precisión del modelo conceptual;
* una decisión técnica ya consolidada;
* o una contradicción pendiente de corregir.

No deberá modificarse un término canónico únicamente para adaptarlo a una representación técnica.

---

## 4. Glosario

### 4.1. Núcleo formativo y académico

#### Acta

**Definición:** curso concreto organizado para la obtención de un Título determinado, desarrollado bajo unas condiciones normativas, organizativas, temporales y formativas concretas.

El Acta conserva las condiciones efectivamente aplicables al curso en el momento de su organización, de forma que los cambios posteriores producidos en el Título, la normativa, los requisitos, las plantillas, la `Configuracion` aplicable o las decisiones organizativas no alteren retroactivamente las condiciones bajo las que fue organizada.

**Término canónico:** Acta.

**Denominaciones relacionadas:** curso.

**No confundir con:** plantilla de Acta.

**Relacionado con:** Título, AlumnoActa, Empresa, Centro, normativa, requisitos, prácticas, formación, examen, recursos, Fecha, calendario y economía.

---

#### Título

**Definición:** titulación náutica deportiva para cuya obtención se establecen determinadas condiciones, requisitos, prerrequisitos, formación, prácticas, evaluaciones, tasas, acreditaciones u otras exigencias conforme a la normativa aplicable.

El Título define el marco general de las condiciones necesarias para su obtención, sin representar por sí mismo un curso concreto ni acreditar que una persona haya obtenido dicha titulación.

**Término canónico:** Título.

**No confundir con:** Acta ni titulación previa.

**Relacionado con:** normativa, requisitos, prerrequisitos, prácticas, formación, examen, plantilla de Acta y Acta.

---

#### Plantilla de Acta

**Definición:** definición reutilizable destinada a facilitar la creación de nuevas Actas mediante la propuesta de condiciones, recursos, participantes, lugares, Fechas u otros valores habituales dentro del contexto de una organización.

Una Plantilla de Acta no constituye un curso real ni sustituye las condiciones exigidas por el Título y la Normativa aplicable.

Sus valores podrán utilizarse como punto de partida y deberán poder adaptarse al crear el Acta dentro de los límites permitidos.

La Plantilla de Acta no constituye una instancia ni una especialización de `Configuracion`.

**Término canónico:** plantilla de Acta.

**No confundir con:** Acta.

**Relacionado con:** Título, Empresa, Centro, Instructor, recursos, Buque, lugares, prácticas, fechas y Acta.


#### PlantillaActividadTeorica

**Definición:** previsión reutilizable de una futura `ActividadTeorica` dentro de una Plantilla de Acta cuando la organización docente teórica necesite repetirse como patrón.

Conceptualmente:

`Plantilla de Acta 1 — 0..* PlantillaActividadTeorica`

Cada PlantillaActividadTeorica pertenece a una única Plantilla de Acta y podrá proponer, cuando corresponda, ProgramaTeorico, ContenidoTeorico, duración, planificación relativa, modalidad, Instructor o perfil previsto, Centro, lugar, medio, recursos, condiciones y observaciones.

Al crear o preparar un Acta podrá materializarse como una `ActividadTeorica` con identidad y condiciones propias. La previsión no constituye realización docente y los cambios posteriores de la Plantilla no deberán reinterpretar las ActividadTeorica ya materializadas.

**Término canónico:** PlantillaActividadTeorica.

**No confundir con:** ActividadTeorica, ProgramaTeorico ni PlantillaPractica.

**Relacionado con:** Plantilla de Acta, ActividadTeorica, ProgramaTeorico, ContenidoTeorico, Instructor, Centro y recursos.

---

#### AlumnoActa

**Definición:** participación concreta de un Alumno en un Acta.

Representa la situación individual del Alumno dentro del curso y permite conocer y conservar las condiciones, requisitos, actividades, prácticas, evaluaciones, documentación y situación económica que le correspondan en dicho contexto.

La participación podrá evolucionar durante el desarrollo del curso y podrá finalizar por diferentes causas, incluido el traslado a otra Acta cuando resulte permitido.

**Término canónico:** AlumnoActa.

**Denominaciones relacionadas:** matrícula, inscripción del alumno en el Acta.

**No confundir con:** Alumno ni Acta.

**Relacionado con:** Alumno, Acta, requisitos, prácticas, examen, documentación, economía, Fecha, Notificacion y AlumnoActaTraslado.

---

#### Titulación previa

**Definición:** titulación obtenida con anterioridad por un Alumno que puede formar parte de sus antecedentes académicos y que, cuando corresponda, puede constituir un prerrequisito para acceder a otra titulación.

La existencia de una titulación previa podrá conocerse por diferentes vías.

Cuando haya sido obtenida mediante un Acta gestionada por el propio sistema, deberá poder comprobarse a partir del historial académico conservado, sin necesidad de volver a registrar como información externa aquello que ya pueda acreditarse internamente.

Cuando haya sido obtenida fuera del sistema, podrá constar inicialmente como información académica proporcionada por el alumno.

Si dicha titulación resulta necesaria para cumplir un prerrequisito de un Acta o Título, el alumno deberá aportar la documentación acreditativa correspondiente cuando esta sea requerida.

Por tanto, deberá distinguirse entre:

* titulación previa acreditable mediante el historial académico del sistema;
* titulación previa obtenida externamente y acreditada mediante documentación aportada;
* e información académica declarada que todavía no haya sido acreditada cuando dicha acreditación resulte necesaria.

**Término canónico:** titulación previa.

**Denominaciones relacionadas:** título previo, titulación obtenida anteriormente.

**No confundir con:** Título, requisito, documentación acreditativa ni simple información académica declarada.

**Relacionado con:** Alumno, AlumnoActa, Acta, Título, prerrequisito, historial académico y documentación.

---

#### Acreditación de titulación previa

**Definición:** comprobación de que un Alumno posee realmente una titulación previa necesaria para satisfacer un prerrequisito.

La acreditación podrá realizarse:

* mediante información histórica ya existente en el sistema, cuando la titulación se haya obtenido a través de un Acta gestionada por este;
* o mediante documentación aportada por el alumno, cuando la titulación haya sido obtenida externamente.

La existencia de información declarada sobre una titulación no implicará por sí sola que esta se encuentre acreditada cuando sea necesaria su comprobación.

**Término canónico:** acreditación de titulación previa.

**Relacionado con:** titulación previa, Alumno, AlumnoActa, Acta, Título, prerrequisito y documentación.

---

#### Obtención de un Título

**Definición:** proceso mediante el cual un Alumno satisface las condiciones exigibles para obtener una determinada titulación náutica deportiva.

Dependiendo del Título y de la normativa aplicable, podrá requerir una combinación de formación, prácticas, examen, requisito médico, documentación, tasas, prerrequisitos u otras condiciones.

No todos los Títulos deberán seguir necesariamente el mismo procedimiento de obtención.

Una titulación obtenida podrá pasar a formar parte de los antecedentes académicos del Alumno y actuar como titulación previa cuando sea necesaria para acreditar un prerrequisito posterior.

**Término canónico:** obtención de un Título.

**Relacionado con:** Título, Acta, AlumnoActa, normativa, requisitos, prerrequisitos, prácticas, examen, requisito médico, documentación y tasas.

---

#### Matrícula

**Definición:** denominación funcional utilizada en determinados procesos o comunicaciones para referirse a la incorporación y participación de un Alumno en un Acta.

Dentro del dominio del Sistema, la participación correspondiente se representa conceptualmente mediante:

`AlumnoActa`

`Matricula` no constituye un concepto independiente del modelo cuando se utiliza con este significado.

**Término canónico relacionado:** AlumnoActa.

**Denominación funcional:** matrícula.

**No confundir con:** Alumno ni con otros usos administrativos del término «matrícula», como la matrícula de un Vehiculo o Remolque.

**Relacionado con:** Alumno, AlumnoActa y Acta.

---

#### AlumnoActaTraslado

**Definición:** concepto que representa el traslado histórico de un AlumnoActa desde un Acta de origen hacia un Acta de destino.

AlumnoActaTraslado permite conservar de forma explícita:

* el AlumnoActa de origen;
* el AlumnoActa de destino;
* el motivo del traslado;
* las Fechas funcionales relevantes;
* la situación de origen;
* la situación de destino;
* los elementos susceptibles de reconocimiento, compensación o nueva validación;
* y las consecuencias académicas, documentales o económicas derivadas del traslado.

El traslado no deberá realizarse modificando simplemente la referencia a Acta de un AlumnoActa existente.

El AlumnoActa de origen deberá conservar su identidad e histórico.

El AlumnoActa de destino deberá constituir una participación propia dentro de la nueva Acta.

**Término canónico:** AlumnoActaTraslado.

**Denominaciones relacionadas:** traslado de Acta, traslado de matrícula.

**No confundir con:** cambio de titulación ni modificación de una misma Acta.

**Relacionado con:** Alumno, AlumnoActa, Acta, Fecha, requisitos, prácticas, evaluación, documentación, ObligacionEconomica, Pago y ApunteContable.

---

#### Cambio de titulación

**Definición:** situación en la que un Alumno pasa de un proceso orientado a la obtención de un Título a otro correspondiente a una titulación diferente.

El cambio deberá respetar los requisitos y prerrequisitos del nuevo Título y no implicará automáticamente que todos los elementos realizados anteriormente resulten válidos para la nueva titulación.

Cuando corresponda, podrán reconocerse elementos previamente satisfechos conforme a las reglas aplicables.

**Término canónico:** cambio de titulación.

**No confundir con:** AlumnoActaTraslado entre Actas del mismo Título.

**Relacionado con:** Alumno, Título, Acta, AlumnoActa, AlumnoActaTraslado, requisitos, prerrequisitos y reconocimiento.

---

#### Reconocimiento

**Definición:** decisión funcional mediante la que un antecedente previamente existente, válido y aplicable se acepta para una finalidad determinada dentro de un contexto académico de destino, pudiendo permitir el cumplimiento total o parcial de una condición posterior.

El reconocimiento deberá producirse conforme a las reglas aplicables y no deberá presumirse automáticamente por la mera existencia, denominación, clasificación o semejanza del antecedente.

El reconocimiento posee identidad funcional propia respecto del antecedente original. Deberá permitir conservar, cuando corresponda:

* el Alumno y AlumnoActa de destino;
* el antecedente de origen;
* la condición concreta respecto de la que se reconoce;
* la evidencia utilizada;
* la decisión y su alcance;
* Fechas funcionales;
* procedencia o responsable funcional cuando resulte necesario;
* y trazabilidad suficiente.

El reconocimiento no modifica ni recrea el antecedente histórico original.

**Término canónico de dominio:** reconocimiento.

**Representación conceptual canónica:** `Reconocimiento`.

**Denominaciones relacionadas:** equivalencia, convalidación, cuando correspondan según el contexto.

**Relacionado con:** Alumno, AlumnoActa, Requisito, Prerrequisito, TituloPractica, antecedente académico, titulación previa, Practica, Resultado, Documento, Fecha, cumplimiento de requisito, evaluación y cambio de titulación.

---

#### Condiciones de obtención

**Definición:** conjunto de condiciones que deben satisfacerse para obtener un Título determinado conforme a la Normativa y demás reglas aplicables.

Podrán comprender, entre otras:

* requisitos;
* prerrequisitos;
* formación;
* prácticas;
* evaluaciones;
* examen;
* requisito médico;
* documentación;
* tasas;
* y otras exigencias aplicables.

Las condiciones generales pertenecen al marco del Título, mientras que el Acta deberá conservar las condiciones concretamente aplicadas al curso correspondiente.

**Término canónico:** condiciones de obtención.

**Relacionado con:** Título, normativa, requisitos, prerrequisitos, Acta y AlumnoActa.

---

#### Habilitación funcional

**Definición:** condición configurable mediante la que una funcionalidad expresamente definida como opcional se encuentra disponible o no para una Empresa conforme a su configuración efectiva.

La habilitación funcional deberá resolverse mediante Configuracion.

No deberá confundirse con:

* autorización de Usuario;
* Permiso;
* Estado;
* cumplimiento de requisito;
* ni existencia histórica de hechos pertenecientes a la funcionalidad.

Una funcionalidad deshabilitada no se considera ejecutable dentro del ámbito correspondiente para actuaciones futuras, pero dicha deshabilitación no elimina ni reinterpreta automáticamente hechos históricos.

**Relacionado con:** Empresa, Configuracion, configuración efectiva.

### 4.2. Personas y participación

#### Persona

**Definición:** persona física identificada dentro del dominio y concepto general en el que se mantiene la información personal común.

Persona constituye la referencia común para evitar duplicar identidad, datos personales, contactos, documentación y demás información propia del individuo cuando este desempeñe diferentes funciones o especializaciones dentro del dominio.

Una Persona podrá:

* ser Alumno;
* ser Instructor;
* ser simultáneamente Alumno e Instructor;
* desempeñar funciones contextuales como responsable;
* estar vinculada a un Usuario;
* o no desempeñar ninguna de dichas funciones en un momento determinado.

La existencia de Persona no implicará por sí sola la existencia de Alumno, Instructor ni Usuario.

Una Persona podrá estar vinculada como máximo a un Usuario.

**Término canónico:** Persona.

**No confundir con:** Alumno, Instructor ni Usuario.

**Relacionado con:** Alumno, Instructor, Usuario, Direccion, Email, Telefono, PreferenciaComunicacion, Documento, Fecha y Auditoria.

---

#### Alumno

**Definición:** especialización de Persona utilizada para representar su identidad y trayectoria dentro del ámbito académico.

Alumno conserva únicamente la información específicamente académica que no pertenece a la identidad personal común ni a una participación concreta en un Acta.

Su ámbito podrá comprender, entre otros:

* historial académico;
* antecedentes académicos;
* titulaciones previas;
* Actas en las que ha participado;
* prácticas realizadas;
* exámenes;
* resultados;
* documentación académica;
* requisitos satisfechos;
* reconocimientos;
* y demás información propia de su trayectoria formativa.

La información correspondiente a la participación de un Alumno en un Acta concreta deberá mantenerse mediante AlumnoActa.

Por tanto, deberán diferenciarse:

* Persona → identidad personal;
* Alumno → identidad y trayectoria académica;
* AlumnoActa → participación concreta en un Acta.

La existencia de Alumno no implicará disponer de Usuario.

**Término canónico:** Alumno.

**No confundir con:** Persona ni AlumnoActa.

**Relacionado con:** Persona, AlumnoActa, Acta, Título, titulación previa, historial académico, antecedente académico, Documento, Practica, examen, evaluación y reconocimiento.

---

#### Historial académico

**Definición:** conjunto de antecedentes y hechos formativos conocidos sobre un Alumno a lo largo del tiempo.

El historial académico podrá incorporar información procedente de:

* la actividad desarrollada por el alumno dentro del sistema;
* información académica externa declarada;
* y documentación externa acreditativa cuando corresponda.

La parte generada dentro del propio sistema deberá poder reconstruirse a partir de los AlumnoActa correspondientes a las Actas en las que haya participado el Alumno, junto con sus prácticas, evaluaciones, resultados, reconocimientos y demás información funcional conservada.

La información externa declarada deberá distinguirse de aquella que haya sido acreditada cuando dicha acreditación resulte necesaria.

**Término canónico:** historial académico.

**Relacionado con:** Alumno, AlumnoActa, Acta, Título, titulación previa, antecedente académico, Practica, examen, evaluación, resultado, reconocimiento y Documento.

---

#### Antecedente académico

**Definición:** información académica previa o complementaria relevante para conocer la trayectoria formativa de un Alumno.

Un antecedente académico podrá proceder:

* del histórico generado dentro del sistema;
* de información declarada por el alumno;
* de documentación externa;
* o de otras fuentes válidas.

No todo antecedente académico constituye necesariamente un requisito ni deberá ser acreditado en todo momento.

La acreditación será necesaria cuando el antecedente deba utilizarse para satisfacer un requisito o prerrequisito cuya comprobación sea obligatoria.

**Término canónico:** antecedente académico.

**Relacionado con:** Alumno, historial académico, titulación previa, Documento, requisito, prerrequisito y acreditación.

---

#### Instructor

**Definición:** especialización de Persona utilizada para representar la información correspondiente a su función profesional dentro del dominio formativo.

Instructor permite conservar la información específica necesaria para determinar su capacitación y su posible participación en actividades del dominio, sin duplicar la identidad personal mantenida mediante Persona.

Un Instructor podrá intervenir, cuando reúna las condiciones necesarias, en:

* Actas;
* formación;
* ActaPractica;
* evaluación;
* planificación;
* seguimiento individual de AlumnoActa;
* Plantilla de Acta;
* certificación;
* actividades administrativas;
* y otras actividades permitidas.

La condición general de Instructor no implicará que pueda desarrollar cualquier actividad.

Su capacidad dependerá de la capacitación aplicable.

La condición de Instructor tampoco implicará participación automática en ninguna Acta, práctica o AlumnoActa concreto.

Las participaciones efectivas deberán conservarse mediante las relaciones correspondientes, como:

* ActaInstructor;
* AlumnoActaInstructor;
* ActaPracticaInstructor;
* u otras relaciones funcionales que resulten necesarias.

La existencia de Instructor no implicará disponer de Usuario.

**Término canónico:** Instructor.

**No confundir con:** Persona, Usuario ni participación concreta del Instructor.

**Relacionado con:** Persona, capacitación del Instructor, ActaInstructor, AlumnoActaInstructor, ActaPracticaInstructor, Acta, ActaPractica, AlumnoActa, formación, evaluación, planificación y Usuario.

---

#### Capacitación del Instructor

**Definición:** conjunto de condiciones que permiten determinar qué actividades puede realizar un Instructor dentro del dominio.

Podrá depender, entre otros aspectos, de:

* titulaciones;
* habilitaciones;
* certificaciones;
* experiencia;
* vigencia;
* ámbito;
* Practica;
* clasificación de la Practica mediante Tipo;
* Título o actividad concreta;
* normativa aplicable;
* y autorizaciones organizativas permitidas.

Una autorización interna de la organización no podrá sustituir una habilitación, titulación o requisito obligatorio exigido externamente.

**Término canónico:** capacitación del Instructor.

**Relacionado con:** Instructor, Título, Acta, Practica, Tipo, Normativa y autorización.

---

#### Usuario

**Definición:** identidad utilizada para acceder o actuar dentro del sistema conforme a las capacidades y permisos que tenga válidamente asignados.

Usuario y Persona representan conceptos diferentes.

Usuario representa la identidad de acceso.

Persona representa la identidad de una persona física.

Conceptualmente:

`Usuario → 0..1 Persona`

`Persona → 0..1 Usuario`

Por tanto:

* un Usuario podrá existir sin Persona asociada;
* una Persona podrá existir sin Usuario;
* una Persona podrá adquirir posteriormente un Usuario sin modificar su identidad;
* y la existencia de Usuario no determinará que la Persona sea Alumno, Instructor u otra especialización.

Cuando exista vinculación con Persona, el Usuario permitirá relacionar la identidad de acceso con la persona física correspondiente.

Usuario podrá actuar como actor de Auditoria cuando una actuación haya sido realizada mediante dicha cuenta.

Las capacidades de actuación del Usuario deberán determinarse mediante UsuarioRol, Rol, Permiso y PermisoRol conforme al modelo de seguridad.

**Término canónico:** Usuario.

**No confundir con:** Persona, Alumno, Instructor, Rol ni Permiso.

**Relacionado con:** Persona, UsuarioRol, Rol, Permiso, PermisoRol y Auditoria.

---

#### Responsable

**Definición:** Persona que asume una responsabilidad funcional concreta dentro de un determinado contexto del dominio.

La responsabilidad podrá corresponder, por ejemplo, a:

* organización de un Acta;
* seguimiento académico;
* coordinación;
* gestión administrativa;
* supervisión de una actividad;
* o cualquier otra función contextual admitida por el dominio.

`Responsable` describe una función contextual desempeñada por una Persona, Instructor u otro concepto adecuado según el contexto y no implica por sí sola la existencia de una entidad independiente denominada Responsable.

La función responsable deberá mantenerse diferenciada del concepto de Rol utilizado para la seguridad y autorización de Usuario.

**Término canónico:** responsable.

**Relacionado con:** Persona, Instructor, Usuario, Empresa, Centro, Acta y función contextual.

---

#### Información académica declarada

**Definición:** información sobre antecedentes, titulaciones u otras circunstancias académicas comunicada por el Alumno y que no procede directamente del histórico generado por el sistema.

La información académica declarada podrá mantenerse como referencia aunque no resulte necesario acreditarla inmediatamente.

Cuando deba utilizarse para satisfacer un requisito o prerrequisito, deberá ser objeto de la comprobación que corresponda.

**Término canónico:** información académica declarada.

**No confundir con:** historial académico interno ni acreditación documental.

**Relacionado con:** Alumno, antecedente académico, titulación previa, requisito, prerrequisito y documentación.

---

### 4.3. Organización

#### Empresa

**Definición:** organización que proporciona el contexto principal de gestión y responsabilidad para las Actas y demás elementos organizativos que le correspondan dentro del dominio.

Una Empresa podrá representar una academia, entidad formativa, federación, organización colaboradora u otra organización gestionada por FAVM.

Toda Empresa deberá utilizar exactamente una Configuracion.

La Configuracion asignada podrá ser:

* la Configuracion general de código `1`;
* o una Configuracion específica.

Una misma Configuracion podrá ser utilizada por varias Empresas.

Cuando una Empresa utilice una Configuracion específica, los valores no definidos específicamente deberán resolverse mediante la Configuracion general de código `1`.

El uso de la Configuracion general `1` como fallback de una Configuracion específica no implica que la Empresa tenga asignadas dos Configuraciones.

La relación directa continúa siendo exactamente una Configuracion por Empresa.

Una Empresa podrá estar relacionada con múltiples:

* Actas;
* Centros;
* plantillas;
* recursos;
* documentos;
* hechos económicos;
* y otros elementos organizativos.

La relación de una Empresa con un Centro, recurso o Instructor no deberá interpretarse automáticamente como propiedad jurídica o relación laboral.

**Término canónico:** Empresa.

**No confundir con:** Centro ni Configuracion.

**Relacionado con:** Centro, Acta, Plantilla de Acta, Configuracion, recursos, Documento y economía.

---

#### Centro

**Definición:** sede, centro formativo, academia, centro colaborador, instalación o unidad organizativa que puede intervenir dentro del dominio.

Un Centro podrá:

* estar asociado a una Empresa gestionada por el Sistema;
* o existir independientemente de las Empresas del dominio.

Conceptualmente:

`Centro → 0..1 Empresa`

Una Empresa podrá disponer de cero o múltiples Centros asociados.

La asociación entre Empresa y Centro tendrá significado organizativo y no implicará automáticamente propiedad jurídica.

Un Centro podrá actuar, entre otras posibilidades, como:

* sede administrativa;
* centro formativo;
* academia;
* centro colaborador;
* centro externo;
* instalación de terceros;
* centro temporal;
* centro principal de un Acta;
* Centro previsto en una Plantilla de Acta;
* o referencia organizativa de determinados recursos.

Centro tiene significado principalmente organizativo.

No deberá confundirse con el lugar físico funcional en el que necesariamente se realiza una práctica, examen o donde tiene su base un Buque.

Centro no conserva por esta definición un principal estable propio de Empresa ni un aforo general. La responsabilidad contextual y la capacidad pertenecen a sus fuentes responsables.

**Término canónico:** Centro.

**No confundir con:** Empresa, LugarPractica, LugarExamen ni BuqueBase.

**Relacionado con:** Empresa, Acta, ActaCentro, Plantilla de Acta, Buque, BuqueBase, recursos, Direccion, Email y Telefono.

---

#### Centro principal

**Definición:** función desempeñada por un Centro como referencia organizativa principal dentro de un Acta.

Centro principal no constituye un concepto independiente ni una relación adicional directa entre Acta y Centro.

La condición deberá representarse mediante ActaCentro clasificado con el Tipo correspondiente.

Conceptualmente:

`Acta → ActaCentro → Centro`

donde ActaCentro se encuentra clasificado como Centro principal.

Toda Acta deberá disponer exactamente de un Centro principal, representado por un único `ActaCentro` clasificado con el `Tipo` correspondiente.

La existencia de un Centro principal no impedirá:

* la participación de otros Centros;
* la utilización de otros LugarPractica;
* la utilización de otro LugarExamen;
* el empleo de recursos asociados a otros Centros;
* ni la realización de actividades en ubicaciones diferentes.

Centro principal constituye una referencia organizativa y no deberá interpretarse automáticamente como ubicación física de todas las actividades del Acta.

**Término canónico:** centro principal.

**No confundir con:** Centro, LugarPractica, LugarExamen ni BuqueBase.

**Relacionado con:** Acta, ActaCentro, Centro y Tipo.

---

#### ActaCentro

**Definición:** relación con información propia que representa la participación contextual de un Centro dentro de un Acta.

Cada ActaCentro relaciona:

* una única Acta;
* con un único Centro.

Un Acta podrá disponer de múltiples ActaCentro y un Centro podrá participar mediante múltiples ActaCentro correspondientes a distintas Actas.

ActaCentro permite conservar la función desempeñada por el Centro dentro del Acta y demás información propia de dicha participación.

La función podrá clasificarse mediante Tipo.

Entre las posibles funciones podrán encontrarse:

* Centro principal;
* Centro organizador;
* Centro de impartición;
* Centro administrativo;
* Centro colaborador;
* Centro de apoyo;
* u otras clasificaciones admitidas.

La existencia de varias funciones no deberá provocar la creación de relaciones diferentes mientras el significado funcional continúe siendo la participación de un Centro en un Acta.

**Término canónico:** ActaCentro.

**No confundir con:** relación Empresa–Centro ni Centro principal como función.

**Relacionado con:** Acta, Centro, Tipo y Fecha.

---

#### Organización responsable

**Definición:** función organizativa mediante la que una Empresa asume la responsabilidad de gestión de un Acta o de otro contexto cuando resulte aplicable.

En el modelo actual, la organización responsable de un Acta deberá poder identificarse mediante Empresa.

La condición de organización responsable no implicará automáticamente:

* propiedad de los Centros utilizados;
* propiedad de los recursos;
* relación laboral con los Instructores;
* ni titularidad jurídica sobre lugares o instalaciones.

La organización responsable podrá adaptar aspectos organizativos dentro de los límites permitidos por la Normativa, el Título y las reglas aplicables.

**Término canónico:** organización responsable.

**Relacionado con:** Empresa, Acta, Título, Normativa, Configuracion y recursos.

---

### 4.4. Formación, prácticas y evaluación

#### Formación

**Definición:** conjunto de actividades destinadas a proporcionar al alumno los conocimientos y competencias necesarios para satisfacer las condiciones de una titulación.

La formación podrá comprender actividades teóricas, prácticas o complementarias según el Título y la normativa aplicable.

**Término canónico:** formación.

**Relacionado con:** Título, Acta, AlumnoActa, Instructor, Practica, formación teórica y evaluación.

---

#### Formación teórica

**Definición:** formación destinada a proporcionar los conocimientos teóricos exigidos, previstos o académicamente organizados para una determinada titulación o contexto formativo.

La formación teórica deberá diferenciar su definición académica, la realización docente concreta y la participación individual.

**Término canónico:** formación teórica.

**Relacionado con:** Título, ProgramaTeorico, ContenidoTeorico, Acta, ActividadTeorica, Instructor, AlumnoActa y AlumnoActaActividadTeorica.

---

#### ProgramaTeorico

**Definición:** definición académica estructurada de la formación teórica aplicable a un Titulo en un contexto determinado.

ProgramaTeorico expresa qué contenidos teóricos deben o pueden desarrollarse y permite conservar el contexto académico general correspondiente sin representar por sí mismo una realización docente.

Conceptualmente:

`Titulo 1 — 0..* ProgramaTeorico`

Cada ProgramaTeorico pertenece a un único Titulo.

**Término canónico:** ProgramaTeorico.

**No confundir con:** Examen, TituloExamenModulo, TituloExamenMateria ni ActividadTeorica.

**Relacionado con:** Titulo, Normativa, Fecha, ContenidoTeorico y ActividadTeorica.

---

#### ContenidoTeorico

**Definición:** elemento estructurado del ProgramaTeorico que representa un bloque, unidad, tema, contenido u otra subdivisión docente que necesite identidad conceptual.

ContenidoTeorico podrá organizarse jerárquicamente:

`ContenidoTeorico -> 0..1 ContenidoTeorico padre`

La profundidad de esta jerarquía será variable.

ContenidoTeorico no deberá identificarse automáticamente con una materia o módulo de Examen. Podrá existir correspondencia opcional N:M con `TituloExamenMateria` y, cuando resulte necesario por la estructura evaluable, con `TituloExamenModulo`; dicha correspondencia expresa cobertura o preparación y no identidad compartida.

**Término canónico:** ContenidoTeorico.

**No confundir con:** TituloExamenMateria ni TituloExamenModulo.

**Relacionado con:** ProgramaTeorico, Tipo, ActividadTeorica y estructura de Examen cuando exista correspondencia explícita.

---

#### ActividadTeorica

**Definición:** unidad concreta de realización docente teórica dentro de un Acta.

ActividadTeorica representa el hecho docente planificado y, cuando corresponda, efectivamente impartido. Podrá abarcar una sesión presencial, una actividad a distancia, una unidad híbrida u otra forma de realización admitida.

Conceptualmente:

`Acta 1 — 0..* ActividadTeorica`

Podrá relacionarse con uno o varios ContenidoTeorico, Instructores, Fechas, recursos, modalidad, lugar o medio y EventoCalendario.

EventoCalendario no sustituye la identidad funcional de ActividadTeorica.

**Término canónico:** ActividadTeorica.

**No confundir con:** EventoCalendario, ProgramaTeorico ni Practica.

**Relacionado con:** Acta, ProgramaTeorico, ContenidoTeorico, Instructor, ActividadTeoricaInstructor, AlumnoActaActividadTeorica, Fecha, EventoCalendario, Centro y recursos.

---

#### AlumnoActaActividadTeorica

**Definición:** participación individual de un AlumnoActa en una ActividadTeorica concreta.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoActaActividadTeorica`

`ActividadTeorica 1 — 0..* AlumnoActaActividadTeorica`

Podrá conservar asistencia, participación efectiva, duración individual acreditable, finalización, incidencias, observaciones y evidencia interna cuando resulte necesario.

Su existencia no implica automáticamente cumplimiento de la condición formativa.

**Término canónico:** AlumnoActaActividadTeorica.

**No confundir con:** AlumnoActa, ActividadTeorica ni cumplimiento académico.

**Relacionado con:** AlumnoActa, ActividadTeorica, Fecha, evidencia, Requisito y situación académica.

---

#### ActividadTeoricaInstructor

**Definición:** relación contextual con información propia que representa la intervención de un Instructor en una ActividadTeorica concreta.

Conceptualmente:

`ActividadTeorica 1 — 0..* ActividadTeoricaInstructor`

`Instructor 1 — 0..* ActividadTeoricaInstructor`

Podrá conservar función, duración de intervención u observaciones cuando resulten necesarias.

**Término canónico:** ActividadTeoricaInstructor.

**No confundir con:** ActaInstructor ni AlumnoActaInstructor.

**Relacionado con:** ActividadTeorica, Instructor, Tipo y duración de intervención.

---

#### ProgramaPractica

**Definición:** definición estructurada de la composición interna de una Practica cuando dicha granularidad sea necesaria para planificar, realizar, demostrar, evaluar o certificar la actividad.

Conceptualmente:

`Practica 1 — 0..* ProgramaPractica`

Podrá evolucionar según Normativa o contexto sin reinterpretar automáticamente realizaciones históricas anteriores.

**Término canónico:** ProgramaPractica.

**No confundir con:** Practica, ActaPractica ni ProgramaTeorico.

**Relacionado con:** Practica, ContenidoPractica, Normativa, Fecha y ActaPractica.

---

#### ContenidoPractica

**Definición:** nodo de contenido interno perteneciente a un ProgramaPractica.

Podrá organizarse jerárquicamente con profundidad variable y representar, según el contexto, bloques, ámbitos, contenidos, objetivos, ejercicios, actuaciones u otras unidades internas que necesiten identidad funcional.

Conceptualmente:

`ProgramaPractica 1 — 0..* ContenidoPractica`

`ContenidoPractica -> 0..1 ContenidoPractica padre`

No todo punto descriptivo de una norma o manual deberá convertirse en ContenidoPractica.

**Término canónico:** ContenidoPractica.

**No confundir con:** Practica, ContenidoTeorico ni Tipo.

**Relacionado con:** ProgramaPractica, Practica, ActaPractica, Tipo y Normativa.

---

#### TramoActaPractica

**Definición:** responsabilidad contextual opcional que representa una parte diferenciable de la realización de un ActaPractica cuando una sesión, tramo, componente, singladura, guardia, simulación u otra división necesite identidad funcional propia.

Conceptualmente, cuando resulte necesario:

`ActaPractica 1 — 0..* TramoActaPractica`

No constituye una subdivisión obligatoria de toda ActaPractica.

**Término canónico:** TramoActaPractica.

**No confundir con:** EventoCalendario ni ActaPractica completa.

**Relacionado con:** ActaPractica, LugarPractica, Fecha, EventoCalendario, Instructor, recursos, duración y modalidad.

Cada TramoActaPractica pertenecerá exactamente a una ActaPractica y podrá conservar `0..1` LugarPractica específico. Si el tramo no dispone de lugar específico, se aplicará primero el LugarPractica específico de su ActaPractica, cuando exista, y en su defecto la referencia de ubicación proporcionada por el Centro aplicable al Acta.

Cuando una misma realización necesite conservar varios lugares, sesiones o partes espacial o temporalmente diferenciadas, TramoActaPractica podrá identificar el LugarPractica correspondiente a cada parte sin convertir toda relación ActaPractica—LugarPractica en una asociación N:M obligatoria.

TramoActaPractica se adopta como clase conceptual UML opcional porque puede necesitar identidad e histórico propios para conservar Fecha, duración, modalidad, LugarPractica, Instructor, recursos, participantes, Estado, incidencias o evidencia diferenciada. Su adopción conceptual no obliga a crear tramos en todas las ActaPractica ni decide todavía su representación física en base de datos.

---

#### RealizacionPracticaCombinada

**Definición:** unidad contextual que representa la ejecución conjunta de dos o más ActaPractica cuando la combinación esté permitida y necesite conservar identidad o información común propia.

Conceptualmente:

`RealizacionPracticaCombinada 1 — 2..* ActaPractica`

`ActaPractica -> 0..1 RealizacionPracticaCombinada`

No fusiona las Practica ni los TituloPractica implicados y no genera realizaciones ficticias.

**Término canónico:** RealizacionPracticaCombinada.

**No confundir con:** ActaPractica ni mera coincidencia temporal entre actividades.

**Relacionado con:** ActaPractica, Practica, TituloPractica, AlumnoActaPractica, Fecha, recursos y Normativa.

---

#### Practica

**Definición:** definición funcional reutilizable de una actividad formativa práctica o de un curso tratado por el dominio mediante el mecanismo común de prácticas.

Practica representa qué actividad puede realizarse, exigirse, planificarse o reconocerse, pero no representa por sí sola una realización concreta.

Podrá comprender, entre otras posibilidades:

* prácticas de navegación;
* prácticas de seguridad;
* prácticas de motor;
* prácticas de radio;
* cursos obligatorios tratados como práctica dentro del dominio;
* actividades complementarias;
* y otras actividades admitidas por el dominio.

La clasificación y naturaleza concreta de la Practica deberán determinarse mediante Tipo cuando corresponda.

Una misma Practica podrá:

* ser exigida por uno o varios Títulos mediante TituloPractica;
* incorporarse a una Plantilla de Acta mediante PlantillaPractica;
* realizarse una o varias veces dentro de un Acta mediante ActaPractica;
* y formar parte del historial de un Alumno mediante AlumnoActaPractica o reconocimiento de antecedentes.

Practica no deberá confundirse con su exigencia, previsión o realización concreta.

**Término canónico:** Practica.

**No confundir con:** TituloPractica, PlantillaPractica, ActaPractica ni AlumnoActaPractica.

**Relacionado con:** Tipo, Título, TituloPractica, PlantillaPractica, ActaPractica, AlumnoActaPractica, Instructor, LugarPractica, Buque y reconocimiento.

---

#### Tipo de práctica

**Definición:** clasificación aplicada a Practica mediante el mecanismo general Tipo.

No constituye un concepto independiente distinto de Tipo.

Permite distinguir diferentes clases, naturalezas o finalidades de Practica según las necesidades del dominio.

**Término canónico relacionado:** Tipo.

**Denominación funcional:** tipo de práctica.

**Relacionado con:** Tipo y Practica.

---

#### TituloPractica

**Definición:** relación con información propia que expresa que una determinada Practica forma parte de las condiciones de obtención de un Título.

Conceptualmente:

`Título 1 — 0..* TituloPractica`

`Practica 1 — 0..* TituloPractica`

TituloPractica representa la exigencia general y no una realización concreta.

Podrá conservar, según corresponda:

* obligatoriedad;
* duración exigida;
* condiciones;
* vigencia;
* orden;
* observaciones;
* Tipo;
* y demás información propia de la exigencia.

Una misma Practica podrá ser exigida por varios Títulos con condiciones diferentes.

**Término canónico:** TituloPractica.

**No confundir con:** Practica, PlantillaPractica, ActaPractica ni AlumnoActaPractica.

**Relacionado con:** Título, Practica, requisito, Normativa, Fecha y reconocimiento.

---

#### PlantillaPractica

**Definición:** relación entre una Plantilla de Acta y una Practica que representa una previsión reutilizable para la creación u organización de Actas.

PlantillaPractica podrá conservar información prevista como:

* Practica;
* orden;
* duración prevista;
* momento relativo dentro del Acta;
* Instructor previsto;
* LugarPractica previsto;
* recursos previstos;
* observaciones;
* y demás condiciones reutilizables.

PlantillaPractica no representa una práctica realizada.

Su información podrá servir como base para crear un ActaPractica, pero el ActaPractica deberá conservar los valores efectivos aplicables a la realización concreta.

La modificación posterior de PlantillaPractica no deberá reinterpretar ActaPractica ya materializadas.

**Término canónico:** PlantillaPractica.

**No confundir con:** TituloPractica ni ActaPractica.

**Relacionado con:** Plantilla de Acta, Practica, PlantillaRecurso, Instructor, LugarPractica y recursos.

---

#### ActaPractica

**Definición:** realización concreta de una Practica dentro del contexto de un Acta.

Conceptualmente:

`Acta 1 — 0..* ActaPractica`

`Practica 1 — 0..* ActaPractica`

ActaPractica conserva la información común correspondiente a una realización concreta.

Podrá incluir, según corresponda:

* Fechas;
* duración;
* Estado;
* obligatoriedad dentro del contexto;
* LugarPractica;
* Instructores mediante ActaPracticaInstructor;
* Buque;
* recursos;
* observaciones;
* incidencias generales;
* y demás información propia de la realización.

Una misma Practica podrá realizarse varias veces dentro de una misma Acta cuando resulte necesario.

ActaPractica deberá mantenerse separada de la participación individual de cada Alumno.

**Término canónico:** ActaPractica.

**No confundir con:** Practica, TituloPractica, PlantillaPractica ni AlumnoActaPractica.

**Relacionado con:** Acta, Practica, AlumnoActaPractica, ActaPracticaInstructor, Fecha, LugarPractica, Buque, recursos y EventoCalendario.

---

#### AlumnoActaPractica

**Definición:** participación y resultado individual de un AlumnoActa respecto de un ActaPractica concreta.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoActaPractica`

`ActaPractica 1 — 0..* AlumnoActaPractica`

AlumnoActaPractica podrá conservar, cuando corresponda:

* asistencia;
* participación;
* resultado;
* estado;
* duración reconocida;
* incidencias;
* observaciones;
* validación;
* y demás información individual.

La información común de la realización, como Fecha, LugarPractica, Instructor o recursos, deberá conservarse en ActaPractica cuando corresponda y no duplicarse innecesariamente en AlumnoActaPractica.

Un AlumnoActa podrá realizar una determinada Practica en un ActaPractica diferente a la inicialmente prevista para el resto del grupo.

**Término canónico:** AlumnoActaPractica.

**No confundir con:** ActaPractica ni AlumnoActa.

**Relacionado con:** AlumnoActa, ActaPractica, Practica, Resultado, reconocimiento y Fecha.

---

#### ActaPracticaInstructor

**Definición:** relación con información propia que representa la participación de un Instructor en un ActaPractica concreta.

Conceptualmente:

`ActaPractica 1 — 0..* ActaPracticaInstructor`

`Instructor 1 — 0..* ActaPracticaInstructor`

La relación podrá conservar:

* clasificación de la función mediante Tipo;
* responsabilidad;
* duración;
* participación efectiva;
* observaciones;
* y demás información propia de la intervención.

La existencia de ActaPracticaInstructor no requerirá que el Instructor disponga también de ActaInstructor.

Un Instructor podrá participar únicamente en una práctica concreta.

Cuando dicha participación produzca consecuencias económicas, ActaPracticaInstructor podrá actuar como ApunteCausante.

**Término canónico:** ActaPracticaInstructor.

**No confundir con:** ActaInstructor ni AlumnoActaInstructor.

**Relacionado con:** ActaPractica, Instructor, Tipo, ApunteContable y ApunteCausante.

---

#### Reconocimiento de práctica

**Definición:** decisión contextual mediante la que una Practica requerida se considera satisfecha utilizando una realización o antecedente válido previamente obtenido por el Alumno.

El reconocimiento deberá permitir distinguir:

* la Practica requerida;
* el antecedente utilizado;
* el Alumno al que pertenece;
* el AlumnoActa o contexto en el que se reconoce;
* la decisión de reconocimiento;
* y su trazabilidad cuando corresponda.

El reconocimiento no deberá duplicar ni modificar la práctica histórica originalmente realizada.

Una TituloPractica podrá satisfacerse mediante:

* un AlumnoActaPractica correspondiente al Acta actual;
* una práctica histórica válida;
* una práctica reconocida;
* documentación o acreditación externa válida;
* u otro antecedente permitido.

**Término canónico:** reconocimiento de práctica.

**Relacionado con:** Alumno, AlumnoActa, TituloPractica, AlumnoActaPractica, antecedente académico, Documento y Fecha.

---

#### Estado

**Definición:** situación en la que se encuentra un elemento del dominio durante su ciclo funcional.

Por ejemplo, una Practica o participación podrá encontrarse en situaciones como pendiente, programada, realizada, cancelada u otras admitidas por su contexto.

Los valores concretos de Estado deberán clasificarse mediante `Tipo`. Estado es una noción funcional aplicada al hecho o relación correspondiente y no constituye por sí mismo una clase conceptual independiente.

Estado describe la situación del elemento y no deberá confundirse con su Resultado.

**Término canónico:** Estado.

**No confundir con:** Resultado.

**Relacionado con:** Tipo y conceptos del dominio que dispongan de ciclo funcional.

---

#### Resultado

**Definición:** valoración obtenida como consecuencia de una evaluación o de la finalización de una actividad evaluable.

Podrá expresar, según el contexto:

* apto;
* no apto;
* aprobado;
* no aprobado;
* presentado;
* no presentado;
* pendiente;
* u otras valoraciones admitidas.

Resultado deberá mantenerse diferenciado de Estado.

El resultado podrá existir a diferentes niveles de detalle, entre ellos:

* resultado general de un Examen;
* resultado de AlumnoExamenModulo;
* resultado de AlumnoExamenMateria;
* resultado de AlumnoActaPractica;
* u otros contextos evaluables.

Los valores concretos de Resultado deberán clasificarse mediante `Tipo`. Resultado es una noción funcional aplicada al hecho o relación correspondiente y no constituye por sí mismo una clase conceptual independiente.

**Término canónico:** Resultado.

**No confundir con:** Estado ni situación académica final.

**Relacionado con:** evaluación, AlumnoActa, AlumnoActaPractica, Examen, AlumnoExamenModulo, AlumnoExamenMateria y Tipo.

---

#### Examen

**Definición:** mecanismo de evaluación exigido para determinados Títulos conforme a las condiciones y Normativa aplicables.

No todos los Títulos deberán requerir Examen.

La estructura del Examen podrá variar según el Título y podrá estar organizada:

* mediante módulos y materias;
* directamente mediante materias;
* únicamente mediante un resultado general;
* o mediante otra estructura admitida por las condiciones aplicables.

El Examen deberá mantenerse diferenciado de:

* la estructura general definida para el Título;
* la convocatoria oficial en la que se realiza;
* la participación administrativa de un AlumnoActa;
* el LugarExamen;
* y los resultados obtenidos.

Cuando resulte necesario, el resultado de un AlumnoActa podrá mantenerse:

1. a nivel general;
2. mediante AlumnoExamenModulo;
3. mediante AlumnoExamenMateria.

No será obligatorio utilizar todos los niveles simultáneamente.

**Término canónico:** Examen.

**Relacionado con:** Título, AlumnoActa, TituloExamenModulo, TituloExamenMateria, AlumnoExamenModulo, AlumnoExamenMateria, TituloConvocatoriaExamen, AlumnoActaConvocatoria, LugarExamen y Resultado.

---

#### TituloExamenModulo

**Definición:** módulo evaluable definido dentro de la estructura de Examen correspondiente a un Título.

Conceptualmente:

`Título 1 — 0..* TituloExamenModulo`

TituloExamenModulo permite representar módulos cuya superación pueda conservar significado independiente cuando las condiciones de evaluación lo permitan.

Podrá disponer, entre otros elementos, de:

* identificación;
* denominación;
* orden;
* duración;
* criterios de superación;
* condiciones de conservación del aprobado;
* vigencia;
* TituloExamenMateria;
* y demás reglas aplicables.

Un módulo podrá estar compuesto por una o varias TituloExamenMateria.

La superación de un TituloExamenModulo podrá conservarse independientemente del resultado global del Examen cuando las condiciones aplicables lo permitan.

**Término canónico:** TituloExamenModulo.

**Denominación funcional:** módulo de examen.

**No confundir con:** TituloExamenMateria ni AlumnoExamenModulo.

**Relacionado con:** Título, Examen, TituloExamenMateria, AlumnoExamenModulo, Normativa, Fecha y Resultado.

---

#### TituloExamenMateria

**Definición:** materia evaluable definida dentro de la estructura de Examen correspondiente a un Título.

Conceptualmente:

`Título 1 — 0..* TituloExamenMateria`

Una TituloExamenMateria podrá:

* pertenecer a un TituloExamenModulo;
* o existir directamente dentro de la estructura de Examen del Título cuando no exista organización modular.

Conceptualmente, desde la materia:

`TituloExamenMateria → 0..1 TituloExamenModulo`

Cuando exista TituloExamenModulo, este podrá agrupar una o varias TituloExamenMateria.

TituloExamenMateria podrá conservar, entre otros aspectos:

* identificación;
* denominación;
* orden;
* número de preguntas;
* número máximo de errores;
* número mínimo de respuestas correctas;
* criterios de superación;
* y demás condiciones aplicables.

Los criterios podrán variar según Título, Normativa y vigencia sin reinterpretar los resultados históricos ya obtenidos.

**Término canónico:** TituloExamenMateria.

**Denominación funcional:** materia de examen.

**No confundir con:** TituloExamenModulo ni AlumnoExamenMateria.

**Relacionado con:** Título, Examen, TituloExamenModulo, AlumnoExamenMateria, Normativa, Fecha y Resultado.

---

#### AlumnoExamenModulo

**Definición:** relación que conserva la situación o Resultado de un AlumnoActa respecto de un TituloExamenModulo aplicable.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoExamenModulo`

`TituloExamenModulo 1 — 0..* AlumnoExamenModulo`

`AlumnoActaConvocatoria 1 — 0..* AlumnoExamenModulo` cuando el Resultado proceda de una participación oficial.

Su finalidad es permitir conservar resultados parciales cuando la estructura de evaluación permita superar módulos independientemente.

Cuando represente un Resultado obtenido en Examen oficial, cada AlumnoExamenModulo deberá identificar exactamente una `AlumnoActaConvocatoria` de origen y el AlumnoActa de ambas relaciones deberá coincidir.

Podrá conservar, según corresponda:

* Estado;
* Resultado;
* Fechas funcionales;
* `AlumnoActaConvocatoria` en la que se obtuvo el Resultado;
* vigencia del aprobado;
* condiciones o límite de conservación;
* observaciones;
* y demás información necesaria.

AlumnoExamenModulo permitirá conocer qué módulos permanecen pendientes sin considerar necesariamente no superado todo el Examen.

Un módulo previamente aprobado podrá conservarse como antecedente válido mientras mantenga las condiciones de validez aplicables.

**Término canónico:** AlumnoExamenModulo.

**No confundir con:** TituloExamenModulo ni resultado general del Examen.

**Relacionado con:** AlumnoActa, TituloExamenModulo, TituloConvocatoriaExamen, Resultado, Estado, Fecha y Normativa.

---

#### AlumnoExamenMateria

**Definición:** relación que conserva la situación o Resultado de un AlumnoActa respecto de una TituloExamenMateria concreta cuando resulte necesario disponer de seguimiento a dicho nivel.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoExamenMateria`

`TituloExamenMateria 1 — 0..* AlumnoExamenMateria`

`AlumnoActaConvocatoria 1 — 0..* AlumnoExamenMateria` cuando el Resultado proceda de una participación oficial.

Cuando represente un Resultado obtenido en Examen oficial, cada AlumnoExamenMateria deberá identificar exactamente una `AlumnoActaConvocatoria` de origen y el AlumnoActa de ambas relaciones deberá coincidir.

Podrá conservar, entre otros aspectos:

* Estado;
* Resultado;
* respuestas correctas;
* errores;
* Fechas funcionales;
* `AlumnoActaConvocatoria` en la que se obtuvo el Resultado;
* observaciones;
* y demás información necesaria para interpretar la evaluación.

AlumnoExamenMateria no deberá existir obligatoriamente cuando el seguimiento pueda realizarse suficientemente mediante:

* el Resultado general del Examen;
* o AlumnoExamenModulo.

Su utilización dependerá del nivel de detalle requerido y de las condiciones aplicables.

**Término canónico:** AlumnoExamenMateria.

**No confundir con:** TituloExamenMateria ni AlumnoExamenModulo.

**Relacionado con:** AlumnoActa, TituloExamenMateria, TituloConvocatoriaExamen, Resultado, Estado y Fecha.

---

#### Resultado general de Examen

**Definición:** Resultado global de un AlumnoActa respecto del Examen correspondiente dentro del contexto evaluativo aplicable.

Cuando proceda de una convocatoria oficial deberá quedar referido inequívocamente a la `AlumnoActaConvocatoria` en la que se obtuvo. Conceptualmente, una `AlumnoActaConvocatoria` podrá disponer de cero o un Resultado general vigente de Examen, sin que la participación se confunda con dicho Resultado.

Podrá utilizarse cuando resulte suficiente conocer la valoración global sin registrar individualmente módulos o materias.

Podrá expresar, según corresponda:

* pendiente;
* presentado;
* aprobado;
* no aprobado;
* no presentado;
* u otras situaciones permitidas.

La existencia del Resultado general de Examen no obligará a disponer de AlumnoExamenModulo ni AlumnoExamenMateria.

Cuando existan simultáneamente distintos niveles de evaluación, estos deberán mantener coherencia entre sí.

**Término canónico:** resultado general de Examen.

**No confundir con:** AlumnoExamenModulo, AlumnoExamenMateria ni situación académica final.

**Relacionado con:** AlumnoActa, AlumnoActaConvocatoria, Examen, Resultado, AlumnoExamenModulo, AlumnoExamenMateria y RevisionResultadoExamen.

---

#### TituloConvocatoriaExamen

**Definición:** convocatoria oficial de Examen correspondiente al contexto de un Título.

Cada TituloConvocatoriaExamen pertenece a un único Título.

Conceptualmente:

`Título 1 — 0..* TituloConvocatoriaExamen`

Podrá conservar, según corresponda:

* referencia oficial;
* organismo competente;
* ámbito territorial o administrativo;
* Fechas y periodos oficiales;
* plazo de matriculación;
* condiciones;
* LugarExamen disponibles;
* tasas;
* documentación;
* observaciones;
* y demás información publicada oficialmente.

Un Acta podrá utilizar cero o una TituloConvocatoriaExamen como convocatoria prevista para su planificación.

La convocatoria prevista por el Acta no obligará a todos sus AlumnoActa a participar en ella.

**Término canónico:** TituloConvocatoriaExamen.

**Denominación funcional:** convocatoria, convocatoria de examen.

**No confundir con:** AlumnoActaConvocatoria ni Resultado de Examen.

**Relacionado con:** Título, Examen, Acta, AlumnoActaConvocatoria, LugarExamen, Fecha, Normativa y tasa oficial.

---

#### AlumnoActaConvocatoria

**Definición:** relación que representa la participación administrativa y académica de un AlumnoActa en una TituloConvocatoriaExamen determinada.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoActaConvocatoria`

`TituloConvocatoriaExamen 1 — 0..* AlumnoActaConvocatoria`

Un AlumnoActa podrá:

* utilizar la convocatoria prevista inicialmente por el Acta;
* elegir otra convocatoria válida para el mismo Título;
* no disponer todavía de convocatoria;
* o participar en varias convocatorias a lo largo de su trayectoria cuando resulte necesario.

AlumnoActaConvocatoria podrá conservar, según corresponda:

* intención de presentación;
* inscripción o matriculación en la convocatoria;
* tasa;
* admisión provisional;
* admisión definitiva;
* no admisión;
* presentación;
* no presentación;
* incidencias;
* Documento;
* Estado;
* LugarExamen efectivo;
* observaciones;
* y demás información propia de dicha participación.

La participación en una convocatoria deberá mantenerse diferenciada del Resultado académico obtenido en el Examen.

**Término canónico:** AlumnoActaConvocatoria.

**No confundir con:** TituloConvocatoriaExamen ni Resultado de Examen.

**Relacionado con:** AlumnoActa, TituloConvocatoriaExamen, LugarExamen, Fecha, Documento, tasa oficial, ObligacionEconomica, Pago y Resultado.

---

#### RevisionResultadoExamen

**Definición:** actuación trazable mediante la que se revisa, alega, corrige, rectifica o reinterpreta un Resultado o dato evaluativo de Examen ya producido, cuando dicha actuación necesita identidad funcional propia.

Toda RevisionResultadoExamen deberá pertenecer al contexto de una única `AlumnoActaConvocatoria`. Podrá afectar:

* al Resultado general de Examen de dicha participación;
* a un `AlumnoExamenModulo`;
* o a un `AlumnoExamenMateria`.

Cuando afecte a módulo o materia, el elemento revisado deberá pertenecer a la misma `AlumnoActaConvocatoria`.

Podrá conservar, según corresponda:

* Resultado o dato previo;
* Resultado o dato posterior;
* Fecha;
* órgano, responsable o procedencia;
* motivo;
* Documento o evidencia justificativa;
* clasificación de la actuación mediante Tipo cuando resulte útil;
* observaciones;
* y demás información necesaria para reconstruir la evolución.

Una revisión podrá no modificar el Resultado. La existencia de RevisionResultadoExamen no implicará un nuevo intento ni una nueva `AlumnoActaConvocatoria`.

**Término canónico:** RevisionResultadoExamen.

**Denominación funcional:** revisión o rectificación de Resultado de Examen.

**No confundir con:** nueva participación en convocatoria, nuevo intento, Resultado ni Auditoria.

**Relacionado con:** AlumnoActaConvocatoria, Resultado, AlumnoExamenModulo, AlumnoExamenMateria, Fecha, Documento, Tipo y Auditoria.

---

#### Situación académica final

**Definición:** situación académica de un AlumnoActa una vez consideradas las condiciones que resulten aplicables para completar el proceso correspondiente.

La situación académica final podrá depender, según el Título y las condiciones aplicables, de la combinación de:

* formación;
* TituloPractica y su cumplimiento;
* AlumnoActaPractica;
* Resultado general de Examen;
* AlumnoExamenModulo;
* AlumnoExamenMateria;
* requisitos;
* prerrequisitos;
* requisito médico;
* Documento y demás evidencias;
* tasas;
* y cualquier otra condición exigible.

La superación de un Examen no implicará necesariamente por sí sola el cumplimiento de todas las condiciones necesarias para la obtención del Título.

Del mismo modo, la satisfacción académica de las condiciones no deberá implicar automáticamente que todas las obligaciones económicas estén satisfechas.

La situación académica final deberá derivarse de los hechos funcionales correspondientes y no sustituirlos como histórico.

**Término canónico:** situación académica final.

**No confundir con:** Resultado de una evaluación ni estado económico de AlumnoActa.

**Relacionado con:** AlumnoActa, Título, condiciones de obtención, requisito, prerrequisito, TituloPractica, AlumnoActaPractica, Examen y Resultado.

---

### 4.5. Normativa y requisitos

#### Normativa

**Definición:** conjunto de disposiciones oficiales que establecen, regulan o condicionan los requisitos y demás circunstancias necesarias para obtener una titulación o desarrollar actividades relacionadas con ella.

Podrá proceder de legislación, reglamentos, órdenes, resoluciones, convocatorias, administraciones u organismos competentes.

Normativa representa la disposición o referencia normativa dentro del dominio y no deberá confundirse con las condiciones concretas que dicha normativa origina.

Una misma Normativa podrá afectar a distintos Títulos.

Un Título podrá estar relacionado con múltiples Normativa cuando resulte necesario para interpretar sus condiciones de obtención y su evolución.

**Término canónico:** Normativa.

**Relacionado con:** Título, requisito, prerrequisito, TituloPractica, Examen, TituloConvocatoriaExamen, tasa oficial, ámbito de aplicación, vigencia y Fecha.

---

#### Normativa aplicable

**Definición:** Normativa que resulta relevante para un Título, Acta, ámbito, condición o situación concreta atendiendo a su vigencia y demás circunstancias aplicables.

La determinación de normativa aplicable podrá depender, entre otros aspectos, de:

* Título;
* ámbito territorial o administrativo;
* Fecha;
* vigencia;
* administración competente;
* condiciones afectadas;
* Acta;
* y demás circunstancias necesarias.

La existencia de una nueva Normativa no deberá modificar automáticamente las condiciones históricas de Actas o hechos realizados conforme a una situación anterior.

Cuando una condición relevante derive de Normativa deberá poder conservarse referencia suficiente para identificar su fundamento.

**Término canónico:** normativa aplicable.

**No confundir con:** Normativa como disposición general.

**Relacionado con:** Normativa, Título, Acta, requisito, ámbito de aplicación, vigencia y Fecha.

---

#### Requisito

**Definición:** condición que debe satisfacerse, en el momento funcional que corresponda, para acceder, participar, continuar, completar o alcanzar un determinado resultado dentro del dominio.

Un Requisito podrá proceder de:

* Normativa;
* condiciones aplicables a un Título;
* condiciones concretas de un Acta;
* o reglas adicionales permitidas.

La existencia de un Requisito no implicará por sí sola que deba encontrarse satisfecho antes de cualquier actividad relacionada con el recorrido del Alumno.

Cada Requisito deberá interpretarse conforme al momento funcional en el que resulte exigible.

Por tanto, un Requisito pendiente de un AlumnoActa no impedirá automáticamente su participación en una ActaPractica cuando pueda satisfacerse válidamente con posterioridad.

Solo deberá encontrarse satisfecho previamente cuando:

* constituya un Prerrequisito aplicable a dicha participación;
* la Normativa o el organismo competente exijan expresamente su satisfacción previa;
* una condición obligatoria de seguridad determine que la actividad no pueda iniciarse válidamente sin ella;
* o exista otra regla funcional expresa que establezca su carácter previo e impeditivo.

Cuando un requisito derive de una condición normativa obligatoria no podrá reducirse, eliminarse ni convertirse en opcional mediante Configuracion, Plantilla de Acta, Empresa, Centro u otra decisión organizativa.

La definición del Requisito deberá mantenerse diferenciada de su cumplimiento por un Alumno concreto.

Por tanto:

`Requisito → qué se exige y en qué contexto resulta exigible`

`Cumplimiento de requisito → hecho mediante el que queda establecido que un AlumnoActa lo satisface`

La realización de una actividad no implicará por sí misma el cumplimiento de otros Requisitos pendientes, del mismo modo que la existencia de un Requisito pendiente no invalidará retroactivamente una actividad correctamente realizada cuando dicho Requisito no fuera exigible con carácter previo.

**Término canónico:** requisito.

**No confundir con:** prerrequisito, cumplimiento de requisito ni condición de realización.

**Relacionado con:** Título, Acta, AlumnoActa, Normativa, requisito mínimo, Prerrequisito, cumplimiento de requisito, momento de exigibilidad y condiciones de obtención.

---

#### Prerrequisito

**Definición:** Requisito cuya satisfacción debe haberse producido antes del momento funcional en que resulte exigido para acceder, participar, continuar o completar otra actividad, condición o Título.

Conceptualmente, `Prerrequisito` constituye una especialización de `Requisito`. Mantiene la identidad y significado general de una condición exigible y añade una semántica temporal previa estable: no basta con que la condición llegue a satisfacerse, sino que deberá estar satisfecha antes o en el momento funcional expresamente exigido.

Un Prerrequisito podrá consistir, entre otras posibilidades, en:

* posesión de una titulación previa;
* realización o superación de una Practica;
* curso obligatorio gestionado mediante el mecanismo de prácticas;
* acreditación de una condición previamente obtenida;
* reconocimiento de un antecedente;
* documentación válida;
* u otro antecedente exigido.

Dentro del dominio del Sistema, determinados cursos obligatorios podrán tratarse como Practica cuando funcionalmente se gestionen junto con las restantes prácticas exigibles.

La definición del Prerrequisito no deberá confundirse con la evidencia concreta mediante la que un Alumno demuestra su cumplimiento.

Tampoco deberá utilizarse Prerrequisito únicamente porque un Requisito se encuentre pendiente antes de una actividad. Deberá existir una regla funcional, normativa, administrativa, de seguridad o de otra naturaleza aplicable que determine realmente su carácter previo.

Un Prerrequisito previamente satisfecho no deberá exigirse nuevamente mientras siga siendo válido, salvo que las condiciones aplicables establezcan lo contrario.

**Término canónico:** prerrequisito.

**No confundir con:** requisito ordinario pendiente ni cumplimiento de requisito. `Prerrequisito` sí es conceptualmente un `Requisito`, pero incorpora una condición temporal previa estable.

**Relacionado con:** Requisito, Título, Alumno, AlumnoActa, titulación previa, Practica, TituloPractica, reconocimiento, Normativa, Fecha, vigencia y momento de exigibilidad.

---

#### Requisito mínimo

**Definición:** condición obligatoria que establece el nivel mínimo de cumplimiento exigido por la Normativa o por las condiciones obligatorias aplicables al Título.

Una Empresa, Centro, Configuracion, Plantilla de Acta o Acta podrá establecer condiciones adicionales o más exigentes cuando resulte permitido.

Dichas decisiones no podrán:

* reducir el Requisito mínimo;
* eliminarlo;
* convertirlo en opcional;
* ni sustituirlo por una condición incompatible.

La condición de mínimo obligatorio no determinará por sí sola el momento temporal en que deba encontrarse satisfecho. Su exigibilidad previa, posterior o asociada a otro hito deberá derivarse de las condiciones aplicables.

**Término canónico:** requisito mínimo.

**Relacionado con:** requisito, Título, Normativa, Empresa, Centro, Configuracion, Plantilla de Acta, Acta y momento de exigibilidad.

---

#### Cumplimiento de requisito

**Definición:** hecho contextual mediante el que queda establecido que un AlumnoActa satisface un Requisito aplicable, incluido un Prerrequisito cuando corresponda.

El cumplimiento posee identidad funcional propia cuando deba conservarse históricamente como fundamento de decisiones académicas posteriores. Deberá mantenerse diferenciado tanto del Requisito que se exige como de la evidencia utilizada para demostrarlo, de la comprobación técnica realizada y del reconocimiento que pueda haber servido de fundamento.

Podrá acreditarse, según la naturaleza de la condición, mediante:

* histórico funcional existente en FAVM;
* AlumnoActaPractica;
* reconocimiento de una práctica anterior;
* Resultado;
* AlumnoExamenModulo;
* AlumnoExamenMateria;
* titulación previa;
* Documento o acreditación externa;
* requisito médico satisfecho;
* Pago o justificante de una tasa oficial;
* u otro antecedente válido.

Cuando exista un antecedente concreto dentro del sistema deberá conservarse su relación con el cumplimiento cuando resulte necesaria para la trazabilidad.

La existencia de un Documento no implicará automáticamente que el Requisito esté satisfecho.

Del mismo modo, un hecho histórico interno válido podrá servir como evidencia sin exigir duplicarlo artificialmente mediante documentación externa.

Cumplimiento de requisito se refiere al cumplimiento de una condición por un AlumnoActa.

No deberá utilizarse para representar:

* que un Instructor dispone de la capacitación o habilitación necesaria;
* que un LugarPractica reúne las condiciones exigibles;
* que un Buque, Vehiculo, Remolque u otro recurso resulta apto o disponible;
* que una Empresa, Centro u organización ha realizado una actuación de su responsabilidad;
* que se ha preparado, presentado o emitido determinada documentación necesaria para organizar una actividad;
* ni que se ha satisfecho cualquier otra condición cuyo sujeto funcional no sea el AlumnoActa.

Dichas condiciones deberán conservarse mediante los conceptos responsables de su propio ámbito.

**Término canónico de dominio:** cumplimiento de requisito.

**Representación conceptual canónica:** `CumplimientoRequisito`.

**No confundir con:** Requisito, Prerrequisito, evidencia, Reconocimiento, Documento ni condición de realización.

**Relacionado con:** AlumnoActa, Requisito, Prerrequisito, AlumnoActaPractica, Resultado, titulación previa, Documento, requisito médico, reconocimiento, Fecha y momento de exigibilidad.

---

#### Momento de exigibilidad

**Definición:** momento funcional en el que una condición debe encontrarse satisfecha para producir válidamente el efecto al que se encuentra asociada.

El momento de exigibilidad deberá derivarse de la naturaleza de la condición y de las reglas, Normativa, decisiones administrativas o condiciones funcionales que resulten aplicables.

Podrá determinar, entre otras posibilidades, que una condición deba encontrarse satisfecha:

* antes de acceder a una actividad;
* antes de confirmar o iniciar una realización;
* durante la actividad;
* antes de considerar válida o superada una participación;
* antes de emitir una certificación o comunicación oficial;
* antes del cierre de un contexto académico;
* antes de obtener un Título;
* o en otro momento funcional expresamente definido.

La existencia de una condición pendiente con anterioridad a una actividad no permitirá deducir por sí sola que su momento de exigibilidad sea anterior a dicha actividad.

Cuando una condición pueda satisfacerse posteriormente sin invalidar una realización ya efectuada, deberá poder conservarse la realización y mantenerse pendiente la condición hasta el momento en que realmente resulte exigible.

Cuando una condición deba estar satisfecha antes de una actividad por mandato normativo, administrativo, de seguridad o por otra regla aplicable, deberá poder impedirse o condicionarse dicha actividad conforme a la responsabilidad funcional competente.

Momento de exigibilidad no constituye por sí mismo una nueva clase del modelo.

**Término canónico:** momento de exigibilidad.

**Relacionado con:** Requisito, Prerrequisito, Normativa, Fecha, ActaPractica, AlumnoActa y condiciones de realización.

---

#### Condición de realización

**Definición:** condición que debe cumplirse para que una actividad concreta, especialmente una ActaPractica, pueda prepararse, iniciarse, desarrollarse o considerarse realizada válidamente conforme a su contexto.

Una condición de realización podrá afectar, según corresponda, a:

* AlumnoActa;
* Instructor;
* ActaPracticaInstructor;
* LugarPractica;
* Buque;
* Vehiculo;
* Remolque;
* instalaciones;
* materiales;
* equipamiento;
* Empresa;
* Centro;
* organización responsable;
* documentación;
* seguros;
* autorizaciones;
* comunicaciones;
* disponibilidad;
* planificación;
* Desplazamiento;
* Normativa;
* u otros conceptos del dominio.

No toda condición de realización constituye un Requisito académico de un AlumnoActa.

Cada condición deberá resolverse mediante el mecanismo funcional responsable de su ámbito.

Cuando una condición afecte específicamente al recorrido académico individual del AlumnoActa podrá expresarse mediante Requisito y, cuando corresponda, mediante CumplimientoRequisito.

Cuando afecte a Instructor, LugarPractica, recursos, Empresa, Centro, organización o a la propia realización, no deberá convertirse artificialmente en un CumplimientoRequisito del AlumnoActa.

Una condición de realización podrá ser previa e impeditiva o podrá admitir su satisfacción, regularización o comprobación en otro momento, según las reglas aplicables.

Deberán mantenerse diferenciados:

* la condición exigida;
* su sujeto funcional;
* el responsable de satisfacerla o garantizarla;
* su momento de exigibilidad;
* el efecto de su incumplimiento;
* la evidencia o información mediante la que se comprueba;
* y el hecho histórico de que se encontraba satisfecha o no en una realización concreta.

**Término canónico:** condición de realización.

**No confundir con:** Requisito académico, Prerrequisito ni CumplimientoRequisito.

**Relacionado con:** Practica, ActaPractica, AlumnoActa, Instructor, LugarPractica, recursos, Empresa, Centro, Documento, Pago, Normativa, Fecha, planificación y actuación preparatoria.

---

#### Actuación preparatoria

**Definición:** actuación realizada para preparar, obtener, producir, contratar, presentar, comunicar, pagar, comprobar o disponer de un elemento o condición necesaria para una actividad antes del momento en que dicha condición resulte exigible.

Podrán constituir actuaciones preparatorias, entre otras:

* redactar o cumplimentar documentación;
* generar documentación necesaria para una práctica;
* preparar documentación oficial;
* presentar solicitudes, declaraciones o comunicaciones;
* obtener o gestionar autorizaciones;
* contratar, renovar o comprobar seguros;
* satisfacer obligaciones económicas o realizar Pagos;
* comprobar habilitaciones o capacitaciones;
* reservar o disponer de LugarPractica;
* asignar o preparar recursos;
* preparar materiales o equipamiento;
* organizar un Desplazamiento;
* y realizar otras actuaciones necesarias para disponer válidamente de las condiciones de realización.

Una actuación preparatoria podrá ser responsabilidad de:

* Alumno;
* Instructor;
* otra Persona;
* Empresa;
* Centro;
* organización responsable;
* proveedor o tercero;
* administración u organismo competente;
* u otro responsable admitido por el dominio.

La responsabilidad sobre una actuación y su ejecución material deberán poder diferenciarse cuando no correspondan al mismo sujeto.

La actuación preparatoria deberá mantenerse diferenciada de:

* la condición cuya satisfacción persigue;
* el responsable de garantizarla;
* el Documento, Pago, autorización, comunicación, póliza u otro resultado obtenido;
* la evidencia utilizada para comprobarla;
* y la posterior realización efectiva de la actividad.

Por ejemplo, redactar o presentar un Documento no equivale al Documento como elemento documental; pagar una prima no equivale por sí solo a disponer de cobertura de seguro válida; y solicitar una autorización no equivale a haberla obtenido.

La actuación preparatoria no constituye todavía, por esta definición, una clase UML obligatoria. Su representación estructural deberá decidirse únicamente cuando el modelo conceptual determine que necesita identidad, histórico o relaciones propias suficientes.

**Término canónico:** actuación preparatoria.

**Relacionado con:** condición de realización, ActaPractica, Documento, Documento oficial, ObligacionEconomica, Pago, seguro, autorización, Notificacion, Empresa, Persona, Fecha y Normativa.

---

#### Ámbito de aplicación

**Definición:** contexto territorial, administrativo, organizativo o funcional en el que una determinada norma, condición o convocatoria resulta aplicable.

El ámbito podrá depender de:

* territorio;
* comunidad autónoma;
* administración;
* organismo;
* TituloConvocatoriaExamen;
* Fecha;
* centro autorizado;
* o Título.

**Término canónico:** ámbito de aplicación.

**Relacionado con:** Normativa, TituloConvocatoriaExamen, Título, Acta, Centro, Fecha y vigencia.

---

#### Vigencia

**Definición:** periodo durante el cual una condición, documento, norma, autorización u otro elemento produce efectos válidos dentro del dominio.

La vigencia resulta especialmente relevante para interpretar correctamente hechos históricos y determinar si una condición era aplicable en un momento concreto.

La vigencia constituye una condición temporal.

Cuando necesite conservarse mediante hechos temporales concretos, dichos momentos deberán representarse mediante Fecha y Tipo conforme al mecanismo temporal general del dominio.

**Término canónico:** vigencia.

**Relacionado con:** Normativa, requisito, Documento, habilitación, Fecha, Título y Acta.

---

### 4.6. Recursos y lugares

#### Recurso

**Definición:** denominación funcional utilizada para referirse a un elemento que puede resultar necesario, disponible, previsto, asignado o utilizado en una actividad del dominio.

Podrán actuar como recursos, según el contexto:

* Centro;
* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* LugarPractica;
* LugarExamen;
* instalaciones;
* equipamiento;
* materiales;
* y otros elementos admitidos por el dominio..

La consideración de un elemento como Recurso dependerá del contexto en el que participe.

Recurso no deberá interpretarse necesariamente como una entidad general de la que deban heredar todos los conceptos anteriores.

Cada concepto deberá conservar su propia identidad y responsabilidades.

Deberán mantenerse diferenciadas, al menos:

* disponibilidad;
* previsión;
* asignación;
* utilización efectiva;
* y utilización histórica.

La existencia o disponibilidad de un Recurso no implicará automáticamente su utilización.

**Término canónico:** recurso.

**No confundir con:** una clase general obligatoria denominada Recurso.

**Relacionado con:** Acta, ActaPractica, Plantilla de Acta, PlantillaRecurso, EventoCalendario, disponibilidad, asignación de recurso y utilización efectiva.

---

#### Buque

**Definición:** embarcación identificada dentro del dominio que puede participar como Recurso en prácticas, Actas, desplazamientos u otras actividades permitidas.

Un Buque existe independientemente de:

* un Acta concreta;
* una Practica concreta;
* un Instructor;
* un Centro;
* una Plantilla de Acta;
* o un Desplazamiento concreto.

Podrá utilizarse en diferentes Actas y actividades a lo largo del tiempo cuando reúna las condiciones necesarias.

Su utilización podrá depender, entre otros aspectos, de:

* Tipo;
* características técnicas;
* capacidad;
* equipamiento;
* documentación;
* seguro;
* inspecciones;
* mantenimiento;
* disponibilidad;
* adecuación a la actividad;
* ubicación o base;
* y demás condiciones aplicables.

La existencia de un Buque no implicará que se encuentre disponible ni que resulte adecuado para cualquier actividad.

La asociación de un Buque con un Centro deberá interpretarse únicamente como referencia organizativa cuando corresponda.

La base física del Buque deberá mantenerse mediante BuqueBase.

**Término canónico:** Buque.

**No confundir con:** Centro, BuqueBase ni ActaBuque.

**Relacionado con:** ActaBuque, BuqueBase, ActaPractica, Centro, Vehiculo, Remolque, Desplazamiento, Documento, Fecha, disponibilidad y EventoCalendario.

---

#### ActaBuque

**Definición:** relación con información propia que representa la asignación de un Buque a un Acta durante un periodo y para una finalidad determinada.

Conceptualmente:

`Acta 1 — 0..* ActaBuque`

`Buque 1 — 0..* ActaBuque`

ActaBuque podrá conservar, cuando corresponda:

* finalidad;
* periodo de asignación;
* función prevista;
* condiciones;
* comprobaciones previas;
* disponibilidad;
* observaciones;
* y demás información propia de la asignación.

La existencia de ActaBuque no implicará que el Buque haya sido utilizado efectivamente en todas las ActaPractica del Acta.

La utilización concreta deberá conservarse en el contexto funcional correspondiente.

**Término canónico:** ActaBuque.

**No confundir con:** utilización efectiva del Buque en ActaPractica.

**Relacionado con:** Acta, Buque, ActaPractica, Fecha, disponibilidad y EventoCalendario.

---

#### BuqueBase

**Definición:** relación histórica que representa la base física o ubicación habitual de referencia de un Buque durante un periodo determinado.

BuqueBase permite conservar la evolución de las ubicaciones desde las que el Buque se encuentra normalmente disponible o almacenado.

La base podrá corresponder, según el caso, a:

* puerto;
* marina;
* instalación;
* almacén;
* ubicación terrestre;
* Centro cuando coincida físicamente;
* u otro lugar adecuado.

BuqueBase deberá mantenerse diferenciada de la relación organizativa entre Buque y Centro.

También deberá diferenciarse de:

* LugarPractica;
* lugar de botadura;
* punto de inicio de navegación;
* y lugar efectivo de utilización.

Un Buque podrá disponer históricamente de múltiples BuqueBase.

**Término canónico:** BuqueBase.

**No confundir con:** Centro, LugarPractica ni puerto base entendido como atributo fijo del Buque.

**Relacionado con:** Buque, Centro, Direccion, Fecha, Desplazamiento y disponibilidad.

---

#### Vehiculo

**Definición:** vehículo terrestre identificado dentro del dominio que puede utilizarse para desplazamientos y necesidades logísticas.

Podrá utilizarse, entre otras finalidades, para:

* transportar un Remolque;
* desplazar Instructores u otras Personas;
* transportar materiales;
* trasladar equipamiento;
* prestar apoyo logístico;
* y otras necesidades permitidas.

Vehiculo podrá disponer de información relativa a:

* identificación;
* matrícula;
* Tipo;
* características;
* estado;
* Documento;
* seguro;
* inspecciones;
* mantenimiento;
* disponibilidad;
* titularidad o referencia organizativa;
* y demás condiciones necesarias.

La disponibilidad de un Vehiculo no implicará que sea compatible con cualquier Remolque.

La compatibilidad deberá mantenerse diferenciada de la utilización efectiva.

**Término canónico:** Vehiculo.

**No confundir con:** Remolque ni Desplazamiento.

**Relacionado con:** Remolque, Desplazamiento, Buque, Persona, Documento, Fecha, mantenimiento, disponibilidad y EventoCalendario.

---

#### Remolque

**Definición:** recurso de transporte utilizado para trasladar uno o varios elementos compatibles, especialmente Buques transportables.

Remolque podrá disponer de información relativa a:

* identificación;
* matrícula cuando corresponda;
* Tipo;
* capacidad;
* características;
* condiciones técnicas relevantes para determinar su compatibilidad con otros recursos;
* estado;
* Documento;
* seguro;
* inspecciones;
* mantenimiento;
* disponibilidad;
* titularidad o referencia organizativa;
* y demás condiciones necesarias.

Un Remolque no deberá considerarse ligado permanentemente a un único Buque.

Un mismo Remolque podrá resultar compatible con diferentes Buques y un Buque podrá utilizar diferentes Remolques cuando las condiciones lo permitan.

Asimismo, un Remolque podrá resultar compatible con diferentes Vehiculos y un Vehiculo podrá resultar compatible con diferentes Remolques cuando las condiciones lo permitan.

La compatibilidad representa una posibilidad de utilización y no un hecho histórico.

Deberán mantenerse diferenciadas:

* compatibilidad Buque–Remolque;
* compatibilidad Remolque–Vehiculo;
* disponibilidad;
* asignación;
* y utilización efectiva.

La combinación efectivamente utilizada deberá conservarse mediante Desplazamiento.

**Término canónico:** Remolque.

**No confundir con:** Vehiculo ni Desplazamiento.

**Relacionado con:** Vehiculo, Buque, Desplazamiento, Documento, Fecha, disponibilidad y EventoCalendario.

---

#### Desplazamiento

**Definición:** hecho operativo que representa un traslado concreto previsto o realizado entre un origen y un destino.

Desplazamiento no constituye un Recurso.

Representa la operación logística mediante la que Personas, Buques, materiales u otros elementos pueden trasladarse utilizando los medios necesarios.

Podrá conservar, cuando corresponda:

* origen;
* destino;
* Fechas previstas;
* Fechas efectivas;
* motivo;
* Tipo;
* Estado;
* observaciones;
* y demás información propia del traslado.

Un Desplazamiento podrá relacionarse con:

* Acta;
* ActaPractica;
* Buque;
* Vehiculo;
* Remolque;
* Personas participantes;
* recursos transportados;
* y otros conceptos que justifiquen o intervengan en el traslado.

Entre las funciones desempeñadas por Personas podrán encontrarse:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* personal de apoyo;
* u otras funciones clasificadas mediante Tipo.

La utilización efectiva de Vehiculo, Remolque y Buque deberá conservarse en el Desplazamiento correspondiente.

Vehiculo, Remolque y Buque podrán intervenir de manera independiente o combinada según resulte funcionalmente válido. No será obligatorio que un Desplazamiento incluya simultáneamente los tres. La composición efectiva podrá variar entre trayectos: por ejemplo, un Vehiculo podrá viajar sin Remolque, con Remolque sin Buque o conjuntamente con Remolque y Buque.

La ida y el regreso, cuando ambos deban conservarse funcionalmente, podrán constituir Desplazamientos distintos con composiciones diferentes. Un Buque podrá permanecer en el destino temporalmente o sin retorno determinado sin obligar a que Vehiculo y Remolque permanezcan con él ni a que el regreso reproduzca la composición de la ida.

Desplazamiento podrá producir consecuencias sobre:

* disponibilidad;
* planificación;
* mantenimiento;
* economía;
* calendario;
* y Notificacion.

**Término canónico:** Desplazamiento.

**No confundir con:** Recurso, asignación de recurso ni utilización principal que motiva el traslado.

**Relacionado con:** Acta, ActaPractica, Buque, Vehiculo, Remolque, Persona, DesplazamientoPersona, Fecha, EventoCalendario, ApunteContable y ApunteCausante.

---

#### DesplazamientoPersona

**Definición:** participación contextual de una Persona dentro de un Desplazamiento cuando resulte necesario conservar información propia de dicha intervención.

Cada DesplazamientoPersona deberá relacionar exactamente una Persona con exactamente un Desplazamiento.

Podrá conservar, cuando corresponda:

* función contextual clasificada mediante Tipo;
* periodo;
* Fechas;
* Estado;
* condiciones;
* carácter previsto o efectivo cuando resulte necesario distinguirlo;
* observaciones;
* y demás circunstancias necesarias para interpretar la participación.

Una misma Persona podrá participar en múltiples Desplazamientos. Un mismo Desplazamiento podrá disponer de múltiples participaciones de Personas.

Una misma Persona podrá desempeñar cero, una o múltiples funciones dentro de un mismo Desplazamiento cuando resulte funcionalmente válido. Cuando varias funciones deban conservarse de forma independiente, podrán existir varias participaciones DesplazamientoPersona para la misma pareja Persona–Desplazamiento, siempre que representen funciones, periodos o circunstancias contextuales diferenciables.

La función prevista y la efectivamente desempeñada deberán poder diferenciarse cuando exista relevancia funcional. Los cambios posteriores no deberán reescribir participaciones anteriores que deban conservar significado histórico.

Conductor, responsable del transporte, Instructor desplazado, acompañante o personal de apoyo constituyen funciones contextuales y no nuevas identidades de Persona ni Roles de seguridad.

No se establece una clase separada DesplazamientoPersonaFuncion mientras la función pueda formar parte del significado propio de cada DesplazamientoPersona.

**Término canónico:** DesplazamientoPersona.

**No confundir con:** Persona, Instructor, Rol, asignación de Recurso ni Desplazamiento.

**Relacionado con:** Desplazamiento, Persona, Instructor, Tipo, Fecha y Estado.

---

#### LugarPractica

**Definición:** ubicación funcional específica en la que puede desarrollarse una Practica o ActaPractica cuando la referencia de ubicación proporcionada por el Centro aplicable al Acta no resulte suficiente.

La naturaleza de LugarPractica podrá clasificarse mediante `Tipo` de forma jerárquica y extensible. Las categorías concretas no constituyen subclases de LugarPractica ni quedan limitadas a una jerarquía histórica fija. Podrán contemplarse, cuando resulten necesarias, naturalezas marítimas, portuarias, terrestres, temporales, externas u otras adecuadas.

Su utilización podrá depender de:

* clasificación de la actividad mediante Tipo cuando corresponda;
* capacidad;
* disponibilidad;
* restricciones;
* autorización;
* instalaciones;
* condiciones de seguridad;
* y demás requisitos aplicables.

LugarPractica deberá mantenerse diferenciado de Centro y BuqueBase aunque puedan coincidir físicamente. El Centro aplicable al Acta constituye la referencia habitual de ubicación del curso y no deberá descomponerse en aulas, salas u otros espacios internos únicamente para identificar dónde se desarrolla una actividad concreta.

Deberán distinguirse, cuando corresponda, el LugarPractica compatible o disponible, el previsto o comunicado, el asignado y el efectivamente utilizado. La previsión, asignación o comunicación de un lugar no demostrará por sí sola su utilización efectiva.

Una Acta podrá contener varias ActaPractica realizadas en distintos LugarPractica, y un mismo LugarPractica podrá utilizarse para múltiples prácticas o realizaciones.

En una realización ordinaria, ActaPractica podrá conservar `0..1` LugarPractica específico. Si no existe, se tomará como referencia de ubicación el Centro aplicable al Acta. La ausencia de LugarPractica específico no implica ausencia de ubicación.

Cuando una misma realización necesite conservar varios lugares o partes diferenciadas, dicha granularidad podrá resolverse mediante TramoActaPractica, vinculando cada tramo con el LugarPractica que corresponda, sin imponer tramos a todas las realizaciones.

**Término canónico:** LugarPractica.

**Denominación natural:** lugar de práctica.

**No confundir con:** Centro, LugarExamen ni BuqueBase.

**Relacionado con:** Practica, ActaPractica, PlantillaPractica, Buque, Fecha, disponibilidad y EventoCalendario.

---

#### LugarExamen

**Definición:** ubicación funcional utilizada para la realización de un Examen o actividad evaluable cuando resulte necesario disponer de un lugar concreto.

Su utilización podrá depender de:

* TituloConvocatoriaExamen;
* organismo competente;
* clasificación del Examen mediante Tipo cuando corresponda;
* capacidad;
* ámbito;
* disponibilidad;
* autorización;
* y demás condiciones aplicables.

Una TituloConvocatoriaExamen podrá disponer de varios LugarExamen oficiales.

AlumnoActaConvocatoria podrá conservar el LugarExamen asignado o efectivamente utilizado por el Alumno.

LugarExamen deberá mantenerse diferenciado de Centro aunque ambos puedan coincidir físicamente.

**Término canónico:** LugarExamen.

**Denominación natural:** lugar de examen.

**No confundir con:** Centro ni LugarPractica.

**Relacionado con:** Examen, TituloConvocatoriaExamen, AlumnoActaConvocatoria, Fecha, disponibilidad y EventoCalendario.

---

#### Disponibilidad

**Definición:** condición que permite determinar si una Persona, lugar o Recurso puede participar válidamente en una actividad durante el periodo necesario.

La disponibilidad podrá depender, entre otros aspectos, de:

* asignaciones;
* EventoCalendario;
* ActaPractica;
* Desplazamiento;
* mantenimiento;
* inspecciones;
* averías;
* reservas;
* estado operativo;
* autorizaciones;
* capacidad;
* compatibilidad;
* tiempos de preparación;
* tiempos de traslado;
* y demás limitaciones aplicables.

La disponibilidad deberá considerar el periodo completo durante el que el elemento permanezca comprometido.

Por ejemplo, un Buque transportado no deberá considerarse disponible únicamente porque la práctica todavía no haya comenzado si se encuentra comprometido por preparación o Desplazamiento.

**Término canónico:** disponibilidad.

**Relacionado con:** Recurso, Persona, Buque, Vehiculo, Remolque, Centro, LugarPractica, LugarExamen, Desplazamiento, Fecha y EventoCalendario.

---

#### Asignación de recurso

**Definición:** vinculación funcional de un Recurso a un Acta, ActaPractica, actividad o planificación para desempeñar una determinada función.

Una asignación podrá conservar, según el contexto:

* función;
* periodo;
* finalidad;
* prioridad;
* condiciones;
* Estado;
* y demás información necesaria.

La asignación deberá mantenerse diferenciada de:

* disponibilidad;
* previsión en una plantilla;
* compatibilidad;
* utilización efectiva;
* y utilización histórica.

Una asignación no implicará automáticamente que el Recurso haya sido utilizado.

La modificación o sustitución posterior de una asignación no deberá destruir la información histórica cuando esta haya tenido efecto.

**Término canónico:** asignación de recurso.

**Relacionado con:** Recurso, Acta, ActaPractica, ActaBuque, PlantillaRecurso, Fecha, EventoCalendario e histórico funcional.

---

#### PlantillaRecurso

**Definición:** relación que representa la previsión reutilizable de un Recurso dentro de una Plantilla de Acta.

PlantillaRecurso podrá representar recursos previstos como:

* Instructor;
* Centro;
* Buque;
* Vehiculo;
* Remolque;
* LugarPractica;
* LugarExamen;
* equipamiento;
* instalaciones;
* u otros recursos admitidos.

Podrá conservar información propia como:

* función;
* prioridad;
* obligatoriedad;
* cantidad;
* condiciones;
* observaciones;
* y demás valores reutilizables.

Un PlantillaRecurso podrá:

* tener carácter general dentro de la Plantilla de Acta;
* o relacionarse con una única PlantillaPractica cuando se prevea específicamente para ella.

PlantillaRecurso representa previsión.

No representa asignación ni utilización efectiva.

Al materializar una Plantilla de Acta deberá generarse o proponerse la relación funcional que corresponda según la naturaleza del Recurso.

**Término canónico:** PlantillaRecurso.

**No confundir con:** Recurso efectivo ni asignación de recurso.

**Relacionado con:** Plantilla de Acta, PlantillaPractica, Recurso y Acta.

---

### 4.7. Tiempo y planificación

#### Fecha

**Definición:** concepto transversal utilizado para representar un hecho temporal funcional relevante del dominio.

Conceptualmente:

`concepto del dominio → 0..* Fecha`

Cada Fecha deberá:

* corresponder a un único concepto del dominio;
* clasificarse mediante Tipo;
* conservar el significado funcional del hecho temporal;
* permitir la precisión temporal necesaria, incluida fecha y hora cuando corresponda;
* y conservar histórico cuando existan múltiples hechos temporales relevantes.

Una misma entidad o relación podrá disponer de varias Fechas.

También podrá disponer de varias Fechas clasificadas mediante el mismo Tipo cuando representen hechos históricos distintos.

Por ejemplo, un Buque podrá disponer de múltiples Fechas de mantenimiento o revisión a lo largo de su vida.

Las restricciones particulares sobre:

* obligatoriedad;
* unicidad;
* coexistencia;
* vigencia;
* número máximo;
* o cualquier otra condición

deberán establecerse mediante reglas de negocio para el contexto correspondiente y no mediante una restricción general de Fecha.

Fecha podrá relacionarse, entre otros, con:

* Título;
* Acta;
* Plantilla de Acta;
* Persona;
* Alumno;
* Instructor;
* AlumnoActa;
* AlumnoActaTraslado;
* Practica;
* ActaPractica;
* AlumnoActaPractica;
* TituloConvocatoriaExamen;
* AlumnoActaConvocatoria;
* Empresa;
* Centro;
* Buque;
* BuqueBase;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Documento;
* ObligacionEconomica;
* Pago;
* ApunteContable;
* Notificacion;
* EventoCalendario;
* y otros conceptos que necesiten hechos temporales funcionales.

Las marcas temporales exclusivamente técnicas utilizadas para creación, modificación, eliminación lógica u otras necesidades de persistencia no forman parte de este mecanismo funcional.

La asociación transversal de Fecha constituye una decisión conceptual cerrada.

La persistencia transversal de Fecha utiliza el mecanismo polimórfico establecido por el diseño de datos y regulado nominal y físicamente por `NOM-003`.

Esta decisión técnica no modifica el significado funcional de Fecha establecido por los documentos `DOM-*`.

`DOM-001` no determina las columnas, índices ni demás detalles físicos de dicha representación.

**Término canónico:** Fecha.

**No confundir con:** EventoCalendario ni marcas temporales técnicas del sistema.

**Relacionado con:** Tipo, EventoCalendario y conceptos fechables del dominio.

---

#### Fecha funcional

**Definición:** denominación utilizada para identificar una Fecha cuyo significado pertenece al dominio y expresa cuándo sucede, sucedió o resulta aplicable un hecho funcional.

Fecha funcional no constituye un concepto independiente distinto de Fecha.

Su finalidad es diferenciar las Fechas del dominio de las marcas temporales exclusivamente técnicas utilizadas por el sistema.

Por ejemplo, podrán existir Fechas funcionales correspondientes a:

* nacimiento;
* inicio;
* fin;
* alta;
* baja;
* examen;
* práctica;
* pago;
* revisión;
* mantenimiento;
* inspección;
* vencimiento;
* expedición;
* renovación;
* salida;
* llegada;
* u otros hechos del dominio.

El significado concreto deberá determinarse mediante Tipo.

**Término canónico relacionado:** Fecha.

**Denominación funcional:** fecha funcional.

**No confundir con:** marca temporal técnica.

**Relacionado con:** Fecha y Tipo.

---

#### Fecha oficial

**Definición:** denominación funcional aplicada a una Fecha cuyo origen o determinación procede de una administración, organismo competente, publicación oficial, Normativa o TituloConvocatoriaExamen.

Fecha oficial no constituye un concepto independiente distinto de Fecha.

Podrán ser consideradas Fechas oficiales, según corresponda:

* publicación de una convocatoria;
* apertura de matriculación;
* cierre de matriculación;
* celebración de Examen;
* publicación de resultados;
* límite de pago;
* expedición;
* entrada en vigor;
* fin de vigencia;
* u otros hitos oficiales.

La condición de oficial describe el origen o contexto de la Fecha.

El significado funcional concreto continuará clasificándose mediante Tipo.

**Término canónico relacionado:** Fecha.

**Denominación funcional:** fecha oficial.

**Relacionado con:** Fecha, Tipo, Normativa, TituloConvocatoriaExamen, Examen y organismo competente.

---

#### Fecha individual

**Definición:** denominación funcional utilizada cuando una Fecha corresponde específicamente a un AlumnoActa u otro contexto individual y puede diferir de una Fecha general de Acta, convocatoria o grupo.

Fecha individual no constituye un concepto independiente distinto de Fecha.

Podrá existir, por ejemplo, como consecuencia de:

* AlumnoActaTraslado;
* recuperación;
* realización individual de un ActaPractica;
* cambio de TituloConvocatoriaExamen;
* asignación específica de LugarExamen;
* exención;
* reconocimiento;
* ámbito territorial;
* o cualquier otra circunstancia válida.

La Fecha deberá relacionarse con el concepto individual al que realmente corresponda.

Por ejemplo, si el hecho corresponde a una realización concreta de práctica de un Alumno, deberá relacionarse con el contexto funcional adecuado y no copiarse simplemente como una excepción genérica sobre Acta.

**Término canónico relacionado:** Fecha.

**Denominación funcional:** fecha individual.

**Relacionado con:** Fecha, AlumnoActa, AlumnoActaTraslado, AlumnoActaPractica y AlumnoActaConvocatoria.

---

#### Tipo de Fecha

**Definición:** clasificación funcional aplicada a Fecha mediante el mecanismo general Tipo para determinar el significado temporal del hecho representado.

Tipo de Fecha no constituye un concepto independiente distinto de Tipo.

Entre las clasificaciones posibles podrán encontrarse:

* nacimiento;
* inicio;
* fin;
* alta;
* baja;
* examen;
* convocatoria;
* cierre;
* reapertura;
* cancelación;
* vencimiento;
* expedición;
* renovación;
* práctica;
* pago;
* revisión;
* mantenimiento;
* inspección;
* seguro;
* salida prevista;
* llegada prevista;
* salida efectiva;
* llegada efectiva;
* y otras clasificaciones admitidas por el dominio.

La clasificación deberá poder ampliarse sin modificar estructuralmente los conceptos que utilizan Fecha.

Un mismo concepto podrá disponer de varias Fechas del mismo Tipo cuando representen hechos históricos diferentes, salvo que una regla específica establezca otra limitación.

**Término canónico relacionado:** Tipo.

**Denominación funcional:** tipo de Fecha.

**Relacionado con:** Fecha y Tipo.

---

#### EventoCalendario

**Definición:** actividad, acontecimiento o planificación que necesita ser gestionada operativamente dentro del calendario.

EventoCalendario aporta contexto de planificación y coordinación.

Podrá incluir, entre otros aspectos:

* participantes;
* recursos;
* lugares;
* Estado;
* planificación;
* disponibilidad;
* incompatibilidades;
* Recordatorios;
* Notificaciones;
* y demás información operativa necesaria.

Podrá utilizarse, entre otros casos, para:

* sesiones formativas;
* ActaPractica;
* Examen;
* TituloConvocatoriaExamen;
* Desplazamiento;
* citas;
* reuniones;
* vencimientos;
* mantenimiento;
* inspecciones;
* actividades administrativas;
* y otros hechos que necesiten planificación.

EventoCalendario no sustituye a Fecha.

Las Fechas funcionales relacionadas con el evento deberán mantenerse mediante Fecha y clasificarse mediante Tipo.

Por ejemplo, un EventoCalendario podrá disponer de Fechas de:

* inicio previsto;
* fin previsto;
* inicio confirmado;
* fin confirmado;
* inicio efectivo;
* fin efectivo;
* cancelación;
* u otros momentos relevantes.

La existencia de una Fecha no obligará automáticamente a crear un EventoCalendario.

Del mismo modo, el concepto que origine la planificación conservará su identidad.

Un ActaPractica seguirá siendo ActaPractica y un Desplazamiento seguirá siendo Desplazamiento aunque se encuentren representados o coordinados mediante EventoCalendario.

**Término canónico:** EventoCalendario.

**Denominación natural:** evento de calendario.

**No confundir con:** Fecha ni concepto funcional que origina el evento.

**Relacionado con:** Fecha, Tipo, Acta, ActaPractica, TituloConvocatoriaExamen, Desplazamiento, recursos, lugares, Recordatorio y Notificacion.

---

#### Planificación

**Definición:** organización prevista de actividades, participantes, lugares, recursos y tiempos necesarios para desarrollar un hecho del dominio.

La planificación representa lo que se espera que ocurra.

Deberá mantenerse diferenciada de la realización efectiva.

Podrá considerar:

* Fechas previstas;
* horarios;
* duración;
* participantes;
* recursos;
* lugares;
* disponibilidad;
* compatibilidad;
* dependencias;
* Desplazamiento;
* tiempos de preparación;
* posibles incompatibilidades;
* y demás condiciones necesarias.

Cuando corresponda deberá diferenciarse entre:

* previsto;
* confirmado;
* modificado;
* y efectivo.

Una modificación de planificación no deberá alterar retrospectivamente lo que realmente ocurrió.

EventoCalendario podrá utilizarse para materializar operativamente parte de la planificación cuando resulte necesario.

**Término canónico:** planificación.

**No confundir con:** realización efectiva.

**Relacionado con:** EventoCalendario, Fecha, Acta, ActaPractica, Desplazamiento, Recurso y disponibilidad.

---

#### Reprogramación

**Definición:** modificación de una planificación temporal previamente establecida.

La Reprogramación podrá afectar a un EventoCalendario o a otro concepto planificable del dominio.

Cuando resulte necesario deberá conservarse trazabilidad suficiente para conocer:

* planificación anterior;
* nueva planificación;
* Fechas funcionales correspondientes;
* motivo;
* Usuario o proceso que realizó la modificación cuando proceda;
* participantes o recursos afectados;
* y comunicaciones derivadas.

La Reprogramación no deberá borrar ni reinterpretar automáticamente:

* Fechas históricas;
* asignaciones que ya hayan tenido efecto;
* realizaciones efectivas;
* ni demás información funcional histórica.

Cuando la modificación afecte a Recordatorios o Notificaciones pendientes deberá revisarse si continúan siendo válidos, deben modificarse o deben cancelarse.

**Término canónico:** reprogramación.

**Relacionado con:** planificación, EventoCalendario, Fecha, Auditoria, Recordatorio y Notificacion.

---

#### Plazo

**Definición:** periodo o límite temporal dentro del cual debe realizarse una actuación determinada.

Un Plazo deberá mantener relación con el hecho, requisito o proceso que lo origina.

Podrá derivarse, entre otros, de:

* Normativa;
* TituloConvocatoriaExamen;
* Acta;
* Documento;
* AlumnoActa;
* Pago;
* ObligacionEconomica;
* Practica;
* evaluación;
* vigencia;
* o procedimiento administrativo.

Plazo no deberá reducirse únicamente a una Fecha aislada cuando resulte necesario conocer qué actuación debe realizarse y por qué.

Cuando un Plazo derive de una regla general deberán diferenciarse:

* la regla que determina el Plazo;
* y las Fechas concretas resultantes de su aplicación.

**Término canónico:** plazo.

**No confundir con:** Fecha.

**Relacionado con:** Fecha, Normativa, TituloConvocatoriaExamen, Documento, ObligacionEconomica y EventoCalendario.

---

### 4.8. Comunicación

#### Notificacion

**Definición:** comunicación concreta generada, programada o registrada por el sistema para informar a uno o varios destinatarios sobre un hecho, situación o necesidad relevante del dominio.

Una Notificacion deberá conservar su identidad independientemente del hecho que la origine.

Podrá utilizarse, entre otros casos, para comunicar:

* Acta;
* AlumnoActa;
* AlumnoActaTraslado;
* ActaPractica;
* AlumnoActaPractica;
* TituloConvocatoriaExamen;
* AlumnoActaConvocatoria;
* Fecha;
* EventoCalendario;
* Recordatorio;
* Desplazamiento;
* Documento;
* ObligacionEconomica;
* Pago;
* ApunteContable;
* cambio de Recurso;
* incidencia;
* resultado;
* mantenimiento;
* inspección;
* y otros hechos notificables.

Una Notificacion podrá:

* generarse desde PlantillaNotificacion;
* generarse manualmente cuando resulte permitido;
* programarse;
* modificarse antes de su envío cuando proceda;
* cancelarse;
* y producir resultados distintos para cada destinatario.

La Notificacion deberá mantenerse diferenciada de:

* el hecho que la origina;
* la PlantillaNotificacion utilizada;
* el destinatario concreto;
* y el resultado de cada comunicación individual.

La comunicación a cada destinatario deberá representarse mediante NotificacionDestinatario.

Toda `Notificacion` deberá disponer de exactamente un `Tipo` como `tipoComunicacion` y de exactamente un `Tipo` como `estadoNotificacion`. El primero determina la clasificación funcional de la comunicación y el segundo su estado general vigente; ambas responsabilidades permanecen diferenciadas y sus valores no constituyen clases independientes.

Las Fechas funcionales de generación, programación, cancelación u otros hitos propios de Notificacion deberán representarse mediante Fecha y Tipo.

**Término canónico:** Notificacion.

**Denominación natural:** notificación.

**No confundir con:** PlantillaNotificacion, NotificacionDestinatario ni EventoCalendario.

**Relacionado con:** origen de Notificacion, NotificacionDestinatario, PlantillaNotificacion, PreferenciaComunicacion, Fecha, EventoCalendario, Recordatorio y Tipo.

---

#### Origen de Notificacion

**Definición:** hecho, concepto, regla o contexto del dominio que provoca, justifica o desencadena una Notificacion.

Podrán actuar como origen, entre otros:

* Acta;
* AlumnoActa;
* AlumnoActaTraslado;
* ActaPractica;
* AlumnoActaPractica;
* TituloConvocatoriaExamen;
* AlumnoActaConvocatoria;
* Fecha;
* EventoCalendario;
* Recordatorio;
* Desplazamiento;
* Documento;
* ObligacionEconomica;
* Pago;
* ApunteContable;
* cambio de Recurso;
* incidencia;
* acción manual;
* regla automática;
* proceso programado;
* u otro hecho funcional.

Notificacion no deberá sustituir el concepto que constituye su origen.

Cuando exista un origen identificable deberá poder conservarse su relación con la Notificacion cuando sea necesaria para interpretar la comunicación.

La asociación transversal del origen constituye una decisión conceptual admitida.

La representación técnica de su relación con conceptos heterogéneos corresponderá al diseño de datos y persistencia.

`DOM-001` no establece por sí mismo que dicha referencia deba utilizar una asociación polimórfica, relaciones específicas u otro mecanismo concreto.

**Término canónico:** origen de Notificacion.

**Relacionado con:** Notificacion y conceptos notificables del dominio.

---

#### Destinatario

**Definición:** concepto del dominio al que se pretende dirigir una comunicación.

Podrá actuar como destinatario, según el contexto:

* Persona;
* Usuario para comunicaciones internas;
* Empresa;
* Centro;
* u otro concepto capaz de recibir comunicaciones cuando resulte necesario.

Cuando el destinatario sea una Persona, su condición simultánea de Alumno, Instructor u otra función no deberá provocar duplicación de la identidad ni de sus datos de contacto.

Destinatario describe quién debe recibir la comunicación.

La comunicación concreta dirigida a dicho destinatario deberá representarse mediante NotificacionDestinatario.

**Término canónico:** destinatario.

**No confundir con:** NotificacionDestinatario.

**Relacionado con:** Persona, Usuario, Empresa, Centro, Notificacion y NotificacionDestinatario.

---

#### NotificacionDestinatario

**Definición:** relación con información propia que representa la comunicación concreta de una Notificacion dirigida a un destinatario determinado.

Conceptualmente:

`Notificacion 1 — 0..* NotificacionDestinatario`

Cada NotificacionDestinatario deberá corresponder a:

* una única Notificacion;
* y un único destinatario.

Podrá conservar, cuando corresponda:

* destinatario;
* canal previsto, clasificado mediante `Tipo` cuando resulte funcionalmente necesario conservarlo;
* canal efectivo;
* destino concreto utilizado;
* estado de comunicación, clasificado mediante `Tipo`;
* resultado de comunicación vigente o consolidado, clasificado mediante `Tipo` cuando resulte aplicable;
* lectura;
* confirmación;
* errores;
* número de intentos;
* reintentos;
* observaciones;
* y demás información propia del envío.

El estado y el resultado de la comunicación son nociones funcionales cuyos valores se centralizan mediante `Tipo`; no constituyen clases independientes. Todo `NotificacionDestinatario` deberá disponer de exactamente un `Tipo` como estado de comunicación vigente. Podrá disponer de cero o un `Tipo` como canal efectivo y de cero o un `Tipo` como resultado de comunicación vigente o consolidado. La ausencia temporal de canal efectivo o resultado no impedirá la existencia de `NotificacionDestinatario`: el canal deberá quedar resuelto antes de realizar la comunicación y el resultado solo existirá cuando resulte aplicable. El valor vigente o consolidado no deberá sustituir el histórico funcional de intentos, errores, reintentos y demás hechos producidos.

Las Fechas funcionales asociadas a la comunicación individual deberán representarse mediante Fecha y Tipo.

Entre ellas podrán encontrarse:

* envío previsto;
* envío efectivo;
* entrega;
* lectura;
* confirmación;
* error;
* reintento;
* u otros momentos relevantes.

Una misma Notificacion podrá obtener resultados diferentes para diferentes destinatarios.

NotificacionDestinatario deberá conservar suficiente información histórica para interpretar dónde y cómo se intentó realizar la comunicación aunque posteriormente cambien los datos de contacto o las preferencias del destinatario.

EventoCalendario y Auditoria no deberán sustituir NotificacionDestinatario.

**Término canónico:** NotificacionDestinatario.

**No confundir con:** Notificacion ni destinatario.

**Relacionado con:** Notificacion, destinatario, canal de comunicación, PreferenciaComunicacion, Email, Telefono, Fecha, Tipo, estado de comunicación y resultado de comunicación.

---

#### Canal de comunicación

**Definición:** medio mediante el que puede realizarse una comunicación.

Podrán existir, entre otros:

* correo electrónico;
* llamada telefónica;
* SMS;
* mensajería;
* comunicación interna;
* correo postal;
* y otros canales admitidos por el dominio.

Los canales deberán clasificarse mediante Tipo cuando corresponda.

Deberán mantenerse diferenciados:

* canal técnicamente disponible;
* canal permitido;
* canal preferente;
* canal excluido;
* canal obligatorio cuando una regla superior así lo determine;
* y canal efectivo finalmente utilizado.

La existencia de Email, Telefono u otro dato de contacto no implicará por sí sola autorización para utilizar el canal asociado.

La selección del canal efectivo deberá considerar PreferenciaComunicacion, datos de contacto disponibles, clasificación o naturaleza de la comunicación, obligatoriedad y reglas de Configuracion aplicables.

**Término canónico:** canal de comunicación.

**Relacionado con:** Tipo, Notificacion, NotificacionDestinatario, PreferenciaComunicacion, Email y Telefono.

---

#### PreferenciaComunicacion

**Definición:** conjunto personal de preferencias, autorizaciones, restricciones y condiciones que determina cómo puede o prefiere una Persona recibir las distintas clases de comunicación.

Conceptualmente, una Persona podrá disponer de cero o una PreferenciaComunicacion materializada. Su contenido podrá expresar, para cada clasificación de comunicación identificada mediante Tipo, los canales de comunicación también identificados mediante Tipo y las condiciones personales aplicables.

PreferenciaComunicacion podrá conservar, según corresponda:

* canales permitidos;
* canal o canales preferentes;
* canales excluidos;
* horario permitido;
* prioridad;
* aceptación o rechazo de comunicaciones opcionales;
* condiciones;
* observaciones;
* y demás preferencias personales.

La ausencia de PreferenciaComunicacion, o la ausencia de una preferencia personal para una clasificación o condición concreta, no deberá impedir resolver la comunicación. En tal caso deberán aplicarse los valores efectivos definidos por la Configuracion de la Empresa responsable, incluyendo el fallback a la Configuracion general `1` cuando corresponda.

Cuando se materialice inicialmente una PreferenciaComunicacion para una Persona, sus valores iniciales podrán obtenerse de la Configuracion efectiva de la Empresa. La posterior personalización realizada por la Persona, por un Gestor autorizado o por quien esté autorizado para crear o mantener su registro deberá prevalecer sobre esos valores por defecto dentro de los límites permitidos.

No será obligatorio materializar en la Persona valores que coincidan íntegramente con los valores por defecto de la Empresa. La representación podrá conservar únicamente las particularizaciones personales necesarias, permitiendo resolver el resto mediante Configuracion y evitando duplicación innecesaria de información.

La Configuracion de Empresa deberá poder determinar qué canales de comunicación están habilitados para cada clasificación, si existe uno o varios canales disponibles y si la comunicación automática se encuentra habilitada o deshabilitada cuando dicha funcionalidad sea configurable. Una preferencia personal no podrá habilitar por sí sola un canal o una comunicación automática deshabilitados por la Configuracion efectiva ni contradecir una obligación superior aplicable.

La existencia de un dato de contacto no deberá interpretarse automáticamente como autorización para utilizarlo.

Cuando una Persona haya excluido un canal, este no deberá utilizarse salvo que una obligación normativa, administrativa o funcional superior permita o exija expresamente otra actuación.

La modificación de PreferenciaComunicacion deberá afectar a comunicaciones futuras y no reinterpretar las comunicaciones históricas ya realizadas.

PreferenciaComunicacion deberá mantenerse diferenciada de:

* Email, Telefono y demás datos de contacto;
* Configuracion;
* PlantillaNotificacion;
* Notificacion;
* y NotificacionDestinatario.

La decisión de persistir técnicamente estas preferencias mediante JSON u otra estructura compacta corresponde al diseño lógico y físico y no convierte cada combinación Tipo de comunicación–canal en una entidad conceptual independiente.

**Término canónico:** PreferenciaComunicacion.

**Denominación natural:** preferencia de comunicación.

**Relacionado con:** Persona, Empresa, canal de comunicación, Tipo, Configuracion, Notificacion y NotificacionDestinatario.
---

#### Canal efectivo

**Definición:** canal de comunicación finalmente seleccionado para intentar o realizar una comunicación concreta a un destinatario.

Canal efectivo no constituye un concepto independiente distinto del canal de comunicación.

Su selección deberá considerar, cuando corresponda:

* canales técnicamente disponibles;
* datos de contacto existentes;
* PreferenciaComunicacion;
* restricciones;
* clasificación de la comunicación;
* obligatoriedad;
* Configuracion aplicable;
* y demás reglas correspondientes.

Cuando ningún canal permitido se encuentre disponible, deberá poder identificarse dicha situación sin utilizar automáticamente un canal excluido.

El canal efectivo utilizado deberá poder conservarse en NotificacionDestinatario cuando resulte necesario para la trazabilidad.

La previsión individual de canal, cuando resulte funcionalmente necesario conservarla, pertenecerá a `NotificacionDestinatario` y podrá clasificarse mediante `Tipo`. No deberá almacenarse como canal común de `Notificacion`, ya que distintos destinatarios pueden requerir previsiones diferentes. El canal sugerido por `PlantillaNotificacion`, cuando exista, constituye una entrada para la resolución y no obliga a que coincida con el canal previsto o efectivo.

**Término canónico relacionado:** canal de comunicación.

**Denominación funcional:** canal efectivo.

**Relacionado con:** NotificacionDestinatario, PreferenciaComunicacion y Configuracion.

---

#### Destino utilizado

**Definición:** valor concreto al que se dirige un intento de comunicación mediante un determinado canal.

Podrá consistir, por ejemplo, en:

* dirección de Email;
* número de Telefono;
* dirección postal;
* identificador de mensajería;
* cuenta interna;
* u otro destino utilizable.

El destino utilizado deberá poder conservarse en NotificacionDestinatario cuando resulte necesario para interpretar históricamente la comunicación.

Su conservación permitirá conocer dónde se intentó enviar una comunicación aunque posteriormente el destinatario modifique sus datos de contacto.

Cuando distintos intentos utilicen canales o destinos diferentes deberá poder mantenerse la trazabilidad necesaria de la secuencia.

**Término canónico:** destino utilizado.

**No confundir con:** dato de contacto actual.

**Relacionado con:** NotificacionDestinatario, Email, Telefono y canal de comunicación.

---

#### PlantillaNotificacion

**Definición:** definición reutilizable utilizada como base para generar una o varias Notificaciones. Cada PlantillaNotificacion deberá disponer de exactamente un `Tipo` como `tipoComunicacion` y podrá disponer de cero o un `Tipo` como `canalSugerido`.

Podrá definir, entre otros elementos:

* clasificación de la comunicación mediante Tipo;
* finalidad;
* asunto;
* contenido base;
* formato;
* variables;
* canal sugerido mediante `Tipo` cuando corresponda;
* prioridad;
* clasificación;
* y otras condiciones reutilizables.

La selección de una PlantillaNotificacion podrá depender de:

* clasificación de la comunicación mediante Tipo;
* hecho origen;
* Configuracion aplicable;
* canal;
* contexto de Acta;
* destinatario;
* y demás reglas correspondientes.

Una Notificacion podrá generarse:

* desde PlantillaNotificacion;
* o sin plantilla cuando el caso funcional lo permita.

Cuando se utilice una plantilla deberá encontrarse activa y ser adecuada al contexto correspondiente.

PlantillaNotificacion representa únicamente una base reutilizable.

No representa una Notificacion ya generada ni una comunicación enviada.

Las modificaciones posteriores de la plantilla no deberán reinterpretar las Notificaciones históricas que ya hayan sido materializadas a partir de ella.

**Término canónico:** PlantillaNotificacion.

**Denominación natural:** plantilla de notificación.

**No confundir con:** Notificacion ni Plantilla de Acta.

**Relacionado con:** Notificacion, Configuracion, Tipo, canal de comunicación y PreferenciaComunicacion.

---

#### Horario de comunicación

**Definición:** condición temporal que determina los periodos en los que una determinada comunicación puede o debe intentarse mediante un canal concreto.

El horario podrá proceder de:

* PreferenciaComunicacion;
* Configuracion;
* clasificación de la comunicación;
* canal;
* reglas organizativas;
* obligación administrativa;
* o cualquier otra condición aplicable.

Podrá variar según:

* Persona;
* clasificación de la comunicación mediante Tipo;
* canal;
* Empresa;
* contexto;
* prioridad;
* y obligatoriedad.

Un horario permitido no implica por sí solo que exista una Notificacion pendiente.

Del mismo modo, la existencia de una Notificacion no autoriza necesariamente su envío inmediato si las condiciones temporales aplicables no lo permiten.

La representación concreta del horario corresponderá al diseño y a las reglas responsables.

`DOM-001` establece únicamente su significado funcional y las fuentes que pueden condicionarlo.

**Término canónico:** horario de comunicación.

**Relacionado con:** PreferenciaComunicacion, Configuracion, Notificacion, canal de comunicación, Fecha y Tipo.

---

### 4.9. Documentación y contacto

#### Datos de contacto

**Definición:** conjunto de datos utilizados para localizar, identificar un destino de comunicación o contactar con un concepto del dominio cuando corresponda.

Los datos de contacto podrán comprender, entre otros:

* Direccion;
* Email;
* Telefono;
* y otros medios admitidos por el dominio.

Un mismo concepto podrá disponer de múltiples datos de contacto.

Cada dato podrá conservar, según corresponda:

* Tipo;
* finalidad;
* prioridad;
* vigencia;
* condición de principal;
* observaciones;
* y demás información necesaria.

La existencia de un dato de contacto no implicará automáticamente que pueda utilizarse para cualquier comunicación.

Su utilización efectiva deberá respetar:

* PreferenciaComunicacion;
* clasificación de la comunicación;
* canal;
* Configuracion aplicable;
* y demás reglas correspondientes.

Los datos de contacto deberán mantenerse diferenciados de PreferenciaComunicacion.

Cada instancia de `Direccion`, `Email` o `Telefono` corresponde funcionalmente a un único elemento asociado. Los elementos asociados actualmente identificados se diferencian por mecanismo: `Direccion` contempla `Persona`, `Empresa`, `Centro`, `LugarExamen`, `LugarPractica`, `BuqueBase`, `Vehiculo`, `Remolque`, `Desplazamiento`, instalaciones y otros conceptos que necesiten localización propia; `Email` contempla `Persona`, `Empresa`, `Centro`, `LugarExamen` y `LugarPractica`; y `Telefono` contempla esos mismos elementos asociados y además `Buque`. El inventario es extensible, no constituye una enumeración cerrada y no implica que todo elemento asociado admita necesariamente los tres mecanismos.

La transversalidad no crea una superclase `Contactable`, clases intermedias específicas por elemento asociado ni obliga a representar asociaciones rígidas independientes hacia cada elemento asociado.

**Término canónico:** datos de contacto.

**Relacionado con:** Direccion, Email, Telefono, Tipo, PreferenciaComunicacion y NotificacionDestinatario.

---

#### Direccion

**Definición:** dato transversal utilizado para representar una dirección postal, ubicación de contacto o dirección funcional asociada a un concepto del dominio.

Conceptualmente:

`concepto del dominio → 0..* Direccion`

Una Direccion podrá relacionarse, cuando corresponda, con conceptos como:

* Persona;
* Empresa;
* Centro;
* LugarPractica;
* LugarExamen;
* BuqueBase;
* `Desplazamiento`;
* y otros conceptos que necesiten localización o contacto.

Direccion deberá disponer de exactamente un Tipo como clasificación funcional principal y podrá conservar además:
* finalidad;
* prioridad;
* vigencia;
* condición de principal;
* observaciones;
* y demás información necesaria.

Cuando `Direccion` sea utilizada por `Desplazamiento`, su clasificación mediante `Tipo` podrá expresar la función contextual de la localización, incluyendo origen, destino u otras funciones futuras. Estas denominaciones constituyen valores clasificatorios extensibles y no clases ni asociaciones estructurales independientes. La clasificación deberá permitir conservar, cuando resulte necesario, la diferencia entre la localización prevista y la efectivamente aplicable sin que una sobrescriba retrospectivamente a la otra.

La utilización transversal de Direccion constituye una decisión conceptual cerrada.

La representación técnica de su asociación con conceptos heterogéneos corresponderá al diseño de datos y persistencia.

La solución adoptada deberá preservar su identidad, multiplicidad, clasificación, finalidad, prioridad, vigencia e histórico.

**Término canónico:** Direccion.

**Denominación natural:** dirección.

**Relacionado con:** datos de contacto, Tipo, Persona, Empresa, Centro, LugarPractica, LugarExamen y BuqueBase.

---

#### Email

**Definición:** dato transversal que representa una dirección de correo electrónico asociada a un concepto del dominio.

Conceptualmente:

`concepto del dominio → 0..* Email`

Un concepto podrá disponer de múltiples Email para diferentes finalidades.

Podrán clasificarse, por ejemplo, como:

* principal;
* administración;
* facturación;
* formación;
* notificaciones;
* personal;
* profesional;
* u otros usos.

Cada Email deberá disponer de exactamente un Tipo como clasificación funcional principal. La clasificación concreta permanecerá abierta y extensible.

La existencia de Email no implicará automáticamente autorización para utilizarlo en cualquier comunicación.

La utilización deberá respetar PreferenciaComunicacion y las reglas correspondientes.

Cuando un Email se utilice para una comunicación histórica, NotificacionDestinatario deberá poder conservar el destino efectivamente utilizado cuando sea necesario para la trazabilidad.

**Término canónico:** Email.

**Denominación natural:** correo electrónico.

**Relacionado con:** datos de contacto, Tipo, PreferenciaComunicacion, NotificacionDestinatario, Persona, Empresa y Centro.

---

#### Telefono

**Definición:** dato transversal que representa un número o destino de contacto telefónico asociado a un concepto del dominio.

Un concepto podrá disponer de múltiples Telefono para diferentes finalidades.

Podrá utilizarse, cuando resulte permitido y técnicamente posible, para:

* llamada;
* SMS;
* mensajería;
* u otros canales asociados.

Cada Telefono deberá disponer de exactamente un Tipo como clasificación funcional principal y podrá conservar finalidad, prioridad, vigencia o condición de principal.

La existencia de Telefono no implicará automáticamente autorización para utilizarlo en cualquier comunicación.

Su utilización deberá respetar PreferenciaComunicacion y las reglas correspondientes.

Cuando un Telefono se utilice para una comunicación histórica, NotificacionDestinatario deberá poder conservar el destino efectivamente utilizado cuando resulte necesario para la trazabilidad.

**Término canónico:** Telefono.

**Denominación natural:** teléfono.

**Relacionado con:** datos de contacto, Tipo, PreferenciaComunicacion, NotificacionDestinatario, Persona, Empresa y Centro.

---

#### Contacto principal

**Definición:** condición funcional mediante la que un determinado dato de contacto se considera preferente para una finalidad concreta.

Contacto principal no constituye necesariamente un concepto independiente.

La condición podrá aplicarse a:

* Direccion;
* Email;
* Telefono;
* u otro dato de contacto.

Un mismo dato podrá ser principal para una finalidad y no para otra.

La existencia de un contacto principal no impedirá disponer de otros datos adicionales.

La condición de principal tampoco deberá interpretarse automáticamente como autorización para utilizar dicho dato en cualquier Notificacion.

**Término canónico:** contacto principal.

**Relacionado con:** datos de contacto, Direccion, Email, Telefono y PreferenciaComunicacion.

---

#### Documento

**Definición:** unidad documental con identidad funcional propia que puede conservarse como soporte, justificante, acreditación documental o referencia dentro de uno o varios contextos del dominio. Su identidad no depende de una ubicación física concreta ni implica por sí sola validez, vigencia, aceptación, reconocimiento o cumplimiento.

Podrá clasificarse mediante `Tipo`, conservar sus `Fecha` funcionales, referencia documental, procedencia o emisor cuando correspondan y relacionarse con los elementos del dominio necesarios para interpretar su finalidad. La renovación, sustitución, pérdida de vigencia o pérdida de acceso al soporte no deberá reescribir automáticamente su utilización histórica.

**No confundir con:** evidencia utilizada, `Acreditacion`, `AcreditacionEvidencia`, `Reconocimiento`, `CumplimientoRequisito` ni `Enlace`.


Documento podrá representar información conservada mediante:

* PDF;
* imagen;
* fichero digital;
* copia escaneada;
* referencia a documentación física;
* referencia externa;
* u otro formato admitido.

Documento podrá relacionarse, entre otros, con:

* Persona;
* Alumno;
* AlumnoActa;
* AlumnoActaTraslado;
* Instructor;
* Acta;
* ActaPractica;
* Título;
* Normativa;
* Empresa;
* Centro;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* ObligacionEconomica;
* Pago;
* y otros conceptos que necesiten documentación.

Un mismo Documento podrá ser reutilizado en distintos contextos cuando las reglas lo permitan.

La existencia de un Documento no implicará automáticamente que:

* satisfaga un Requisito;
* haya sido aceptado;
* continúe vigente;
* ni resulte válido para cualquier finalidad posterior.

Documento deberá mantenerse diferenciado de:

* requisito documental;
* documentación acreditativa;
* decisión de aceptación;
* reconocimiento;
* y contexto en el que se utiliza como evidencia.

La utilización transversal de Documento constituye una decisión conceptual cerrada.

La representación técnica de su asociación con conceptos heterogéneos corresponderá al diseño de datos y persistencia.

La solución adoptada deberá permitir conservar:

* el Documento;
* sus contextos de utilización;
* su clasificación;
* sus Fechas;
* vigencia;
* trazabilidad;
* y su posible reutilización cuando las reglas lo permitan.

**Término canónico:** Documento.

**No confundir con:** requisito documental ni documentación como conjunto.

**Relacionado con:** Tipo, Fecha, requisito documental, documentación acreditativa, cumplimiento de requisito y Auditoria.

---

#### Documentación

**Definición:** conjunto de Documento y referencias documentales generadas, recibidas, aportadas o conservadas en relación con los procesos del dominio.

Podrá comprender, entre otros:

* documentos identificativos;
* certificados;
* justificantes;
* documentación médica;
* documentación académica;
* documentación de prácticas;
* documentación de examen;
* justificantes de Pago;
* autorizaciones;
* documentación oficial;
* documentación de recursos;
* y demás documentos necesarios.

Documentación constituye una denominación colectiva.

El concepto individual utilizado para representar cada elemento documental será Documento.

La documentación podrá estar relacionada con múltiples ámbitos del dominio.

No toda documentación deberá interpretarse automáticamente como evidencia de un requisito.

**Término canónico:** documentación.

**Relacionado con:** Documento y conceptos documentables del dominio.

---

#### Documentación acreditativa

**Definición:** utilización de uno o varios Documento como evidencia para demostrar una condición, antecedente o Requisito.

Podrá utilizarse, entre otros casos, para acreditar:

* identidad;
* titulación previa;
* requisito médico;
* práctica o formación previa;
* Pago de tasa oficial;
* autorización;
* certificación;
* habilitación;
* u otra condición que requiera prueba documental.

La documentación acreditativa no deberá confundirse con el Documento físico o digital utilizado.

Un mismo Documento podrá actuar como documentación acreditativa en diferentes contextos cuando resulte válido.

La existencia del Documento no determinará automáticamente su aceptación.

Deberá poder conservarse, cuando corresponda:

* contexto de utilización;
* Requisito acreditado;
* aceptación;
* rechazo;
* reconocimiento;
* vigencia;
* observaciones;
* y trazabilidad.

**Término canónico:** documentación acreditativa.

**No confundir con:** Documento ni cumplimiento de requisito.

**Relacionado con:** Documento, Requisito, Prerrequisito, AlumnoActa, titulación previa, requisito médico, reconocimiento y cumplimiento de requisito.

---

#### Requisito documental

**Definición:** condición que exige aportar, disponer o acreditar determinada información mediante documentación.

Requisito documental expresa:

`qué documentación o evidencia se exige`

No representa:

`el Documento efectivamente aportado`

La existencia de un Requisito documental no implicará que exista todavía un Documento recibido.

Podrá determinar, según corresponda:

* clasificación del Documento requerida mediante Tipo;
* finalidad;
* obligatoriedad;
* vigencia necesaria;
* condiciones de aceptación;
* momento de exigencia;
* entidad emisora admitida;
* observaciones;
* y demás restricciones aplicables.

Un Documento existente podrá utilizarse para satisfacer un nuevo Requisito documental cuando las reglas lo permitan y continúe siendo válido.

**Término canónico:** requisito documental.

**No confundir con:** Documento ni documentación acreditativa.

**Relacionado con:** Requisito, Documento, cumplimiento de requisito, Tipo y Fecha.

---

#### Documento aportado

**Definición:** denominación funcional utilizada cuando un Documento ha sido presentado, recibido o puesto a disposición dentro de un contexto concreto.

Documento aportado no constituye necesariamente un concepto independiente distinto de Documento.

Representa el papel desempeñado por Documento dentro de un proceso de acreditación, revisión o cumplimiento.

Un Documento aportado podrá encontrarse, según el contexto, en situaciones como:

* recibido;
* en revisión;
* aceptado;
* rechazado;
* pendiente de subsanación;
* caducado;
* sustituido;
* u otras situaciones admitidas.

La clasificación de estados deberá realizarse mediante Tipo cuando resulte adecuado.

La existencia de Documento aportado no implicará automáticamente que el Requisito documental se encuentre satisfecho.

**Término canónico relacionado:** Documento.

**Denominación funcional:** documento aportado.

**Relacionado con:** Documento, requisito documental, Tipo y cumplimiento de requisito.

---

#### Evidencia interna

**Definición:** información histórica ya conservada dentro de FAVM que puede utilizarse para acreditar una condición sin necesidad de aportar documentación externa adicional.

Podrán actuar como evidencia interna, según corresponda:

* titulación obtenida;
* AlumnoActa histórico;
* AlumnoActaPractica;
* reconocimiento previo;
* AlumnoExamenModulo;
* AlumnoExamenMateria;
* Resultado;
* Pago;
* Documento previamente validado;
* u otro hecho funcional conservado.

Cuando el hecho ya se encuentre representado internamente y continúe siendo válido, no deberá exigirse duplicarlo artificialmente mediante un nuevo Documento externo únicamente para acreditarlo.

Evidencia interna deberá mantenerse diferenciada de documentación externa.

**Término canónico:** evidencia interna.

**Relacionado con:** cumplimiento de requisito, Alumno, AlumnoActa, historial académico, Documento y reconocimiento.

---

#### Documentación externa

**Definición:** Documento o conjunto documental procedente de una fuente externa a FAVM utilizado para acreditar un hecho, antecedente o condición.

Podrá proceder, entre otros, de:

* Alumno;
* administración;
* organismo competente;
* Centro externo;
* entidad certificadora;
* profesional autorizado;
* u otra fuente admitida.

La documentación externa deberá poder ser revisada, aceptada, rechazada o reconocida conforme a las reglas aplicables.

Su existencia no deberá sustituir hechos históricos internos que ya estén correctamente representados dentro del dominio.

**Término canónico:** documentación externa.

**No confundir con:** evidencia interna.

**Relacionado con:** Documento, documentación acreditativa, cumplimiento de requisito, organismo competente y reconocimiento.

---

#### Documento oficial

**Definición:** Documento emitido, publicado, reconocido o validado por una administración u organismo competente.

Documento oficial no constituye necesariamente un concepto independiente distinto de Documento.

Cuando resulte relevante deberá poder conocerse:

* organismo emisor;
* referencia;
* Tipo;
* Fechas funcionales;
* ámbito;
* vigencia;
* relación con Normativa;
* y contexto en el que se utiliza.

La condición de oficial no implicará automáticamente que el Documento sea válido indefinidamente ni para cualquier finalidad.

**Término canónico relacionado:** Documento.

**Denominación funcional:** documento oficial.

**Relacionado con:** Documento, Normativa, organismo competente, Fecha, Tipo y vigencia.

---

#### Requisito médico

**Definición:** condición relacionada con la aptitud médica que debe satisfacerse cuando resulte exigida para acceder, participar o completar el proceso de obtención de un Título.

Su cumplimiento podrá acreditarse mediante evidencia interna válida, Documento médico, certificado, reconocimiento u otra acreditación admitida por la Normativa aplicable.

La exigencia, vigencia y forma concreta de acreditación dependerán del Título y de la normativa correspondiente.

**Término canónico:** requisito médico.

**Relacionado con:** Título, AlumnoActa, Requisito, Documento, documentación acreditativa, evidencia interna, vigencia, Fecha y Normativa.

---

#### Enlace

**Definición:** referencia localizable hacia un recurso accesible o identificable desde el Sistema, con independencia de que el recurso constituya o no un `Documento`. Puede localizar ficheros, carpetas, recursos externos, recursos web u otras ubicaciones admitidas.

Cada `Enlace` corresponde funcionalmente a un elemento asociado; un elemento asociado podrá disponer de cero o múltiples Enlaces. Su clasificación funcional se realiza mediante `Tipo`. La inaccesibilidad posterior del destino no elimina por sí sola la identidad funcional del concepto al que servía de localizador.

**No confundir con:** referencia documental, identificador oficial, `Documento` ni evidencia.

#### Acreditacion

**Definición:** resultado contextual e histórico de comprobar si las evidencias disponibles resultan válidas, aplicables, vigentes cuando corresponda y suficientes para justificar una condición o hecho dentro de un contexto funcional determinado.

Una `Acreditacion` podrá existir con resultado positivo, negativo, pendiente o indeterminado y podrá disponer de cero o múltiples `AcreditacionEvidencia`. Su resultado funcional se clasifica mediante `Tipo`. La acreditación no ejecuta ni sustituye la decisión funcional del proceso asociado y no genera automáticamente `CumplimientoRequisito` ni `Reconocimiento`.

**No confundir con:** evidencia, `AcreditacionEvidencia`, `Reconocimiento`, `CumplimientoRequisito` ni comprobación técnica aislada.

#### AcreditacionEvidencia

**Definición:** participación contextual de una evidencia concreta en una `Acreditacion`. Conserva qué evidencia fue efectivamente utilizada y la función que desempeñó dentro del conjunto evaluado.

Cada `AcreditacionEvidencia` pertenece exactamente a una `Acreditacion` y referencia exactamente una evidencia cuando dicha participación existe. La evidencia puede proceder de conceptos heterogéneos del dominio y su función se clasifica mediante `Tipo`; no se crea por ello una superclase genérica `Evidencia`.

**No confundir con:** la evidencia original, `Documento`, `Acreditacion` ni `CumplimientoRequisito`.

---

### 4.10. Economía

#### Movimiento económico

**Definición:** denominación funcional genérica utilizada para referirse a un hecho o registro de naturaleza económica dentro del dominio.

Movimiento económico no constituye un concepto independiente adicional cuando el hecho correspondiente se encuentre representado mediante:

* ObligacionEconomica;
* Pago;
* ApunteContable;
* devolución;
* ajuste;
* retribución;
* coste;
* u otro concepto económico concreto.

Cuando se trate de un registro económico interno realizado por FAVM deberá utilizarse ApunteContable.

Cuando se trate de una deuda o importe pendiente deberá utilizarse ObligacionEconomica.

Cuando se trate de la satisfacción total o parcial de una obligación deberá utilizarse Pago.

**Denominación funcional:** movimiento económico.

**No constituye un concepto independiente.**

**Relacionado con:** ObligacionEconomica, Pago, ApunteContable y ApunteCausante.

---

#### ObligacionEconomica

**Definición:** obligación de contenido económico que representa un importe que debe ser satisfecho por una Persona, AlumnoActa u otro obligado respecto de un beneficiario o finalidad determinada.

Una ObligacionEconomica podrá originarse, entre otros conceptos, por:

* precio del curso;
* Practica;
* actividad adicional;
* material;
* servicio;
* TituloConvocatoriaExamen;
* tasa oficial;
* documentación;
* u otro concepto económico aplicable.

La ObligacionEconomica deberá mantenerse diferenciada del Pago que pueda satisfacerla.

Una ObligacionEconomica podrá:

* estar pendiente;
* satisfacerse mediante un único Pago;
* satisfacerse mediante varios Pagos;
* quedar parcialmente satisfecha;
* quedar totalmente satisfecha;
* ser ajustada;
* reducirse;
* compensarse;
* anularse conforme a las reglas aplicables;
* o encontrarse en otra situación permitida.

Conceptualmente deberá admitirse una relación N:M entre ObligacionEconomica y Pago cuando resulte necesario distribuir uno o varios Pagos entre diferentes obligaciones.

La existencia de una ObligacionEconomica no implicará que exista todavía un Pago.

Los estados y clasificaciones aplicables deberán gestionarse mediante Tipo cuando corresponda.

Las Fechas funcionales deberán representarse mediante Fecha y Tipo.

**Término canónico:** ObligacionEconomica.

**Denominación natural:** obligación económica.

**No confundir con:** Pago ni ApunteContable.

**Relacionado con:** AlumnoActa, Pago, ApunteContable, ApunteCausante, Tipo, Fecha, Documento y tasa oficial.

---

#### ApunteContable

**Definición:** registro económico interno realizado por FAVM para conservar la naturaleza, importe, origen y trazabilidad económica de un hecho.

Podrá representar, entre otros:

* ingreso;
* gasto;
* cobro;
* devolución;
* ajuste;
* traspaso;
* reparto;
* retribución;
* coste;
* y otros conceptos económicos permitidos.

ApunteContable deberá mantenerse diferenciado de:

* ObligacionEconomica;
* Pago;
* y el hecho funcional que origina el registro.

Un mismo hecho funcional podrá producir:

* una ObligacionEconomica;
* uno o varios Pagos;
* uno o varios registros `ApunteContable`;
* o únicamente alguno de estos conceptos según corresponda.

Todo ApunteContable deberá disponer de al menos un ApunteCausante.

Las Fechas funcionales relacionadas con ApunteContable deberán representarse mediante Fecha y Tipo.

Los conceptos, estados y clasificaciones contables deberán mantenerse extensibles mediante Tipo cuando corresponda.

**Término canónico:** ApunteContable.

**No confundir con:** ObligacionEconomica, Pago ni ApunteCausante.

**Relacionado con:** ApunteCausante, ObligacionEconomica, Pago, Fecha, Tipo, Empresa y conceptos con consecuencias económicas.

---

#### ApunteCausante

**Definición:** relación con información propia entre un ApunteContable y el concepto del dominio que explica su origen, finalidad o contexto económico.

Conceptualmente:

`ApunteContable 1 — 1..* ApunteCausante`

Todo ApunteContable deberá disponer de al menos un ApunteCausante.

Cada ApunteCausante deberá identificar un único concepto causante.

Podrán actuar como causantes, entre otros:

* Empresa;
* Centro;
* Persona;
* Alumno;
* AlumnoActa;
* AlumnoActaTraslado;
* Instructor;
* Acta;
* ActaPractica;
* AlumnoActaPractica;
* ActaPracticaInstructor;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* LugarPractica;
* LugarExamen;
* Documento;
* ObligacionEconomica;
* Pago;
* mantenimiento;
* reparación;
* alquiler;
* y otros conceptos capaces de producir consecuencias económicas.

Un mismo ApunteContable podrá disponer de múltiples ApunteCausante.

Cuando existan varios:

* exactamente uno deberá identificarse como causante principal;
* los demás podrán actuar como causantes secundarios o relacionados.

La existencia de varios causantes no deberá provocar la duplicación artificial del ApunteContable.

ApunteCausante constituye el mecanismo transversal para mantener la trazabilidad entre registros económicos y conceptos heterogéneos.

La utilización transversal de ApunteCausante constituye una decisión conceptual cerrada.

La representación técnica de su referencia hacia conceptos causantes heterogéneos corresponderá al diseño de datos y persistencia.

`DOM-001` no determina por sí mismo el mecanismo físico utilizado para dicha referencia.

**Término canónico:** ApunteCausante.

**Denominación funcional:** causante económico, causante del apunte.

**No confundir con:** ApunteContable.

**Relacionado con:** ApunteContable y conceptos con consecuencias económicas.

---

#### Función y motivo del ApunteCausante

**Definición:** clasificaciones funcionales independientes que permiten interpretar por qué un elemento se relaciona directamente con un `ApunteContable` y qué papel desempeña en dicha relación.

Cada `ApunteCausante` deberá disponer de una función principal clasificada mediante `Tipo`, pudiendo representar, entre otras posibilidades abiertas, causante principal, secundario, imputación, recurso o contexto organizativo. Cuando resulte necesario podrá conservar además un motivo clasificado mediante `Tipo`.

La función no deberá confundirse con la naturaleza concreta del elemento causante. La referencia al causante determina si se trata de Acta, ActaPractica, Vehiculo, Desplazamiento u otro concepto; `Tipo` clasifica la función o el motivo de esa relación.

**Relacionado con:** ApunteCausante, ApunteContable, Tipo.

#### Causante principal

**Definición:** función desempeñada por exactamente un ApunteCausante dentro de un ApunteContable para identificar el concepto que mejor explica el origen económico principal del registro.

Causante principal no constituye un concepto independiente distinto de ApunteCausante.

Cuando un ApunteContable disponga de varios ApunteCausante:

* exactamente uno deberá ser principal;
* los restantes podrán ser secundarios o relacionados.

Por ejemplo, un gasto de combustible ocasionado por transportar un Buque podrá conservar:

* Desplazamiento como causante principal;
* Vehiculo como causante relacionado;
* Remolque como causante relacionado;
* Buque como causante relacionado;
* ActaPractica como contexto relacionado.

**Término canónico relacionado:** ApunteCausante.

**Denominación funcional:** causante principal.

**Relacionado con:** ApunteContable y ApunteCausante.

---

#### Precio del curso

**Definición:** importe económico establecido para la participación de un Alumno en un Acta y que, cuando se materializa para una participación concreta, se aplica al AlumnoActa correspondiente.

El precio podrá determinarse a partir de:

* Título;
* Acta;
* Empresa;
* Configuracion;
* condiciones comerciales;
* descuentos;
* bonificaciones;
* financiación;
* servicios incluidos;
* y demás reglas económicas permitidas.

El precio deberá mantenerse diferenciado de:

* tasa oficial;
* ObligacionEconomica;
* Pago;
* y ApunteContable.

El precio constituye una referencia económica.

Cuando exista una deuda concreta del AlumnoActa, el importe aplicable deberá materializarse mediante una o varias ObligacionEconomica.

La existencia de un precio definido no implicará que haya sido abonado.

**Término canónico:** precio del curso.

**No confundir con:** tasa oficial, ObligacionEconomica ni Pago.

**Relacionado con:** Acta, AlumnoActa, Empresa, Configuracion, ObligacionEconomica y tasa oficial.

---

#### Pago

**Definición:** hecho funcional económico mediante el que se entrega, recibe o acredita un importe en un contexto económico determinado. Podrá satisfacer total o parcialmente una o varias ObligacionEconomica cuando exista dicha aplicación.

Un Pago podrá realizarse, según el contexto:

* dentro de FAVM;
* directamente por el Alumno;
* mediante un Centro;
* mediante un Instructor;
* ante un organismo competente;
* o mediante otra vía permitida.

Conceptualmente, un Pago podrá existir sin PagoObligacion cuando no exista una ObligacionEconomica previa aplicable o cuando el recorrido económico real admitido permita registrarlo de forma independiente. Cuando el Pago se aplique a una o varias ObligacionEconomica, dicha aplicación deberá representarse mediante PagoObligacion.

Un Pago podrá satisfacer:

* una obligación completa;
* parte de una obligación;
* varias obligaciones;
* o formar parte, junto con otros Pagos, de la satisfacción de una misma obligación.

La existencia de un Pago no implicará automáticamente que una ObligacionEconomica se encuentre totalmente satisfecha.

Pago podrá conservar, según corresponda:

* importe;
* forma de pago;
* referencia;
* Estado;
* Fechas funcionales;
* observaciones;
* Documento o justificante;
* y demás información necesaria.

La forma de pago y los Estados aplicables deberán clasificarse mediante Tipo. La forma de pago y el estado de validación son dimensiones diferentes y no deberán confundirse con el Estado económico agregado.

Pago deberá mantenerse diferenciado de ApunteContable.

Un Pago constituye el hecho funcional.

ApunteContable representa, cuando proceda, su registro económico interno.

**Término canónico:** Pago.

**No confundir con:** ObligacionEconomica ni ApunteContable.

**Relacionado con:** ObligacionEconomica, ApunteContable, Documento, Fecha, Tipo, forma de pago y tasa oficial.

---

#### PagoObligacion

**Definición:** relación con información propia que representa la aplicación total o parcial de un Pago a una ObligacionEconomica determinada.

Conceptualmente:

`Pago 1 — 0..* PagoObligacion`

`ObligacionEconomica 1 — 0..* PagoObligacion`

Cada PagoObligacion deberá relacionar exactamente un Pago con exactamente una ObligacionEconomica.

PagoObligacion podrá conservar, cuando corresponda:

* importe aplicado;
* Fechas funcionales;
* Estado;
* observaciones;
* y demás información necesaria para interpretar la aplicación económica.

Un mismo Pago podrá aplicarse a varias ObligacionEconomica.

Una misma ObligacionEconomica podrá satisfacerse mediante varios Pagos.

PagoObligacion deberá mantenerse diferenciado tanto de Pago como de ObligacionEconomica.

**Término canónico:** PagoObligacion.

**No confundir con:** Pago ni ObligacionEconomica.

**Relacionado con:** Pago, ObligacionEconomica, Fecha, Estado y trazabilidad económica.

---

#### Tasa oficial

**Definición:** importe exigido por una administración u organismo competente para realizar un trámite, Examen, expedición, certificación u otra actuación oficial.

Una tasa oficial podrá constituir una ObligacionEconomica cuyo beneficiario económico sea un organismo externo.

La tasa oficial no deberá considerarse automáticamente:

* ingreso de Empresa;
* ingreso de Centro;
* ingreso de Instructor;
* Pago realizado mediante FAVM;
* ni ApunteContable interno.

El Alumno podrá satisfacerla:

* directamente ante el organismo competente;
* mediante Centro o Instructor cuando el procedimiento lo permita;
* o mediante otro mecanismo autorizado.

Cuando el Pago se realice completamente fuera de FAVM no deberá generarse obligatoriamente un ApunteContable interno.

Cuando resulte necesario acreditar su satisfacción podrá conservarse:

* Pago;
* Documento justificativo;
* referencia;
* Fecha;
* organismo;
* Estado;
* y demás información necesaria

relacionada con la ObligacionEconomica correspondiente.

**Término canónico:** tasa oficial.

**No confundir con:** precio del curso ni ingreso propio de FAVM.

**Relacionado con:** ObligacionEconomica, Pago, Documento, AlumnoActa, TituloConvocatoriaExamen, organismo competente y Fecha.

---

#### Forma de pago

**Definición:** clasificación que expresa el mecanismo utilizado para realizar un Pago.

Podrán existir, entre otras:

* efectivo;
* transferencia;
* tarjeta;
* domiciliación;
* pago externo;
* compensación;
* u otras modalidades admitidas.

Las formas de pago deberán mantenerse extensibles mediante Tipo.

Forma de pago no deberá confundirse con quién realiza materialmente el Pago ni con quién recibe económicamente el importe.

**Término canónico:** forma de pago.

**Relacionado con:** Pago y Tipo.

---

#### Estado económico

**Definición:** denominación funcional utilizada para describir el Estado de un concepto dentro de su dimensión económica.

Estado económico no constituye un concepto independiente distinto de Estado.

Su significado dependerá del concepto al que corresponda.

Por ejemplo, una ObligacionEconomica podrá encontrarse:

* pendiente;
* parcialmente satisfecha;
* satisfecha;
* anulada;
* compensada;
* u otra situación admitida.

Un Pago podrá encontrarse:

* pendiente;
* confirmado;
* rechazado;
* devuelto;
* anulado;
* u otro Estado aplicable.

Los valores concretos deberán clasificarse mediante Tipo cuando corresponda.

La situación económica global de un AlumnoActa deberá derivarse de sus hechos económicos y mantenerse diferenciada de su situación académica final.

**Término canónico relacionado:** Estado.

**Denominación funcional:** estado económico.

**Relacionado con:** AlumnoActa, ObligacionEconomica, Pago, ApunteContable, Estado y Tipo.

---

#### Pago externo

**Definición:** Pago realizado fuera de los mecanismos económicos internos de FAVM directamente ante un organismo o tercero autorizado.

Pago externo no constituye necesariamente un concepto independiente distinto de Pago.

Podrá utilizarse, por ejemplo, para satisfacer una tasa oficial directamente ante el organismo competente.

Cuando resulte necesario controlar su realización deberá poder conservarse:

* ObligacionEconomica satisfecha;
* importe;
* organismo receptor;
* referencia;
* Fecha;
* Documento justificativo;
* Estado;
* y demás información necesaria.

Un Pago externo no deberá generar obligatoriamente un ApunteContable interno cuando no exista movimiento económico gestionado por FAVM.

**Término canónico relacionado:** Pago.

**Denominación funcional:** pago externo.

**Relacionado con:** Pago, tasa oficial, ObligacionEconomica, Documento y organismo competente.

---

#### Consecuencia económica

**Definición:** efecto económico que puede derivarse de una participación, utilización, actividad o hecho funcional del dominio.

Podrán producir consecuencias económicas, entre otros:

* AlumnoActa;
* AlumnoActaTraslado;
* ActaPractica;
* ActaPracticaInstructor;
* AlumnoActaInstructor;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* mantenimiento;
* reparación;
* alquiler;
* uso de instalaciones;
* y otras actividades o recursos.

La existencia de una participación funcional no implicará automáticamente que deba existir una consecuencia económica.

Cuando dicha consecuencia requiera registro interno podrá producir uno o varios ApunteContable.

El concepto funcional que justifique el registro deberá relacionarse mediante ApunteCausante.

**Término canónico:** consecuencia económica.

**Relacionado con:** ApunteContable y ApunteCausante.

---

### 4.11. Clasificación y configuración

#### Tipo

**Definición:** mecanismo común y jerárquico utilizado para clasificar conceptos, relaciones o valores del dominio cuando la variación corresponda a una clasificación extensible y no requiera identidad funcional propia.

Tipo podrá utilizarse, entre otros contextos, para clasificar:

* Estado;
* Resultado;
* funciones de ActaInstructor;
* funciones de AlumnoActaInstructor;
* funciones de ActaPracticaInstructor;
* funciones de ActaCentro;
* Practica;
* Fecha;
* Documento;
* Direccion;
* Email;
* Telefono;
* canales de comunicación;
* prioridades;
* recursos;
* conceptos económicos;
* formas de Pago;
* estados económicos;
* funciones de ApunteCausante;
* y demás clasificaciones extensibles admitidas por el dominio.

Tipo deberá utilizarse cuando la diferencia entre valores corresponda realmente a clasificación.

No deberá utilizarse para sustituir conceptos que necesiten:

* identidad propia;
* relaciones propias;
* histórico propio;
* comportamiento;
* Estado independiente;
* información funcional relevante;
* o reglas propias.

Tipo podrá organizarse jerárquicamente mediante una relación autorreferenciada.

Los antiguos conceptos generales Grupo y Subgrupo no deberán reintroducirse como clases o mecanismos generales de clasificación.

La administración de Tipo deberá respetar la política de cada rama, el origen y protección del nodo, su `codigo` estable, su utilización histórica y la autorización efectiva del Usuario. Crear, renombrar, reordenar, activar/desactivar, mover, recodificar y eliminar no son operaciones equivalentes.

La particularización por Empresa solo será admisible en ramas expresamente declaradas como particularizables. Podrá restringir, priorizar, proponer o habilitar opciones sin duplicar innecesariamente el catálogo maestro ni modificar la identidad de sus nodos.

Sus necesidades de agrupación deberán resolverse mediante la jerarquía de Tipo.

**Término canónico:** Tipo.

**No confundir con:** concepto del dominio con identidad propia.

**Relacionado con:** jerarquía de Tipo, clasificación y conceptos clasificables.

---

#### Rama de Tipo

**Definición:** subárbol de la jerarquía de Tipo que agrupa nodos pertenecientes a una responsabilidad clasificatoria suficientemente homogénea.

Una rama podrá disponer de un nodo de anclaje estable y de una política propia de extensión, protección, administración y consumo contextual.

La existencia de una rama no implica una profundidad fija ni que todos sus nodos sean seleccionables por todos los elementos asociados.

**Término canónico:** rama de Tipo.

**No confundir con:** Grupo o Subgrupo como clases independientes.

**Relacionado con:** Tipo, jerarquía de Tipo, nodo de anclaje y elemento que utiliza Tipo.

---

#### Nodo de anclaje de Tipo

**Definición:** nodo Tipo utilizado como referencia estable de entrada a una rama o subárbol cuando elementos asociados, reglas, configuración o actualización del catálogo necesitan identificar dicho ámbito sin depender de una profundidad concreta.

El nodo de anclaje podrá ser seleccionable en algunos contextos y actuar únicamente como agrupador en otros.

**Término canónico:** nodo de anclaje de Tipo.

**Relacionado con:** Tipo, rama de Tipo, codigo, elemento que utiliza Tipo y política de extensión.

---

#### Codigo de Tipo

**Definición:** identificador funcional estable utilizado para reconocer un nodo Tipo con independencia de su identidad técnica de persistencia y de su posición concreta dentro de la jerarquía.

El codigo no deberá utilizar su longitud como definición de nivel ni requerirá que el codigo de un hijo contenga físicamente el de su padre.

Cambios de orden o presentación no deberán modificarlo automáticamente. Un cambio de codigo deberá tratarse como una actuación de especial impacto cuando existan referencias funcionales, configuración, documentación o actualizaciones que dependan de él.

El formato concreto del codigo se definirá al construir el catálogo base; los códigos numéricos históricos no se consideran formato obligatorio vigente.

**Término canónico:** codigo de Tipo.

**Relacionado con:** Tipo, identidad funcional, rama de Tipo y catálogo base.

---

#### Metadatos de Tipo

**Definición:** información conceptual necesaria para interpretar, gobernar y presentar un nodo Tipo sin confundir dicha información con las reglas contextuales de cada elemento asociado.

Comprenden, cuando corresponda:

* codigo;
* nombre;
* descripcion;
* Tipo padre;
* orden entre hermanos;
* disponibilidad operativa;
* origen;
* protección/editabilidad;
* y política de extensión cuando proceda.

No forman parte de esta definición como propiedades universales obligatorias `seleccionable`, un nivel fijo, `valor`, `es_sistema` ni una marca técnica de borrado lógico.

**Término canónico:** metadatos de Tipo.

**Relacionado con:** Tipo, rama de Tipo, elemento que utiliza Tipo y catálogo base.

---

#### Jerarquía de Tipo

**Definición:** asignación de una categoría o valor de Tipo a un elemento del dominio para expresar una característica clasificable.

Conceptualmente:

`Tipo → 0..1 Tipo padre`

`Tipo padre → 0..* Tipos hijos`

La jerarquía permitirá representar clasificaciones generales y especializadas sin introducir mecanismos independientes como Grupo o Subgrupo.

Podrá utilizarse para:

* organizar familias de valores;
* limitar valores admitidos por contexto;
* mantener clasificaciones ampliables;
* reutilizar ramas comunes;
* y facilitar la evolución de catálogos.

La profundidad concreta de la jerarquía no deberá quedar fijada conceptualmente a un número determinado de niveles.

**Término canónico:** jerarquía de Tipo.

**No confundir con:** Grupo ni Subgrupo como conceptos independientes.

**Relacionado con:** Tipo.

---

#### Clasificación

**Definición:** asignación de una categoría o valor de Tipo a un elemento del dominio para expresar una característica configurable.

La clasificación no deberá sustituir el concepto principal que está siendo clasificado.

Una clasificación podrá corresponder a:

* una entidad;
* una relación;
* una función contextual;
* un Estado;
* un Resultado;
* una Fecha;
* un Documento;
* u otro concepto clasificable.

La existencia de varias clasificaciones no deberá provocar automáticamente la creación de clases distintas.

**Término canónico:** clasificación.

**Relacionado con:** Tipo y jerarquía de Tipo.

---

#### Configuracion

**Definición:** conjunto reutilizable de valores, referencias, parámetros y opciones funcionales configurables utilizado para adaptar determinados comportamientos permitidos del sistema.

Toda Empresa deberá tener exactamente una Configuracion asignada.

Conceptualmente:

`Empresa → 1 Configuracion`

`Configuracion → 0..* Empresa`

La Configuracion asignada podrá ser:

* la Configuracion general de código `1`;
* o una Configuracion específica.

Una misma Configuracion específica podrá ser compartida por múltiples Empresas.

Cuando una Empresa utilice una Configuracion específica:

* los valores definidos expresamente en ella deberán prevalecer;
* para cualquier aspecto no definido deberá consultarse el valor correspondiente en la Configuracion general de código `1`.

Por tanto, una Empresa no deberá considerarse simultáneamente asociada a una Configuracion general y a una específica como dos configuraciones efectivas.

La relación efectiva es siempre:

`Empresa → una única Configuracion asignada`

La consulta a la Configuracion `1` cuando la asignada es específica constituye una regla de resolución de valores y no una segunda asignación de Configuracion a la Empresa.

Configuracion podrá contener, entre otros:

* Instructor previsto;
* Centro previsto;
* recursos habituales;
* parámetros económicos;
* reglas de comunicación;
* horarios;
* PlantillaNotificacion;
* opciones de planificación;
* prioridades;
* valores predeterminados;
* y demás aspectos configurables.

Configuracion no deberá sustituir:

* Normativa;
* Requisito;
* hechos históricos;
* relaciones funcionales materializadas;
* ni información que pertenezca realmente a otro concepto del dominio.

**Término canónico:** Configuracion.

**Denominación natural:** configuración.

**No confundir con:** Normativa ni información funcional efectiva.

**Relacionado con:** Empresa, Configuracion general, Configuracion específica, precedencia de Configuracion y Tipo.

---

El Rol por defecto para Usuarios es un valor de Configuracion. Su aplicación exige una asignación efectiva UsuarioRol; conservar la referencia no crea por sí solo el hecho de asignación ni una autorización. El alta de Usuario y las bajas de asignaciones deben respetar RN-SEG-002.

**Valores por defecto de Configuracion:** Configuracion conserva los valores por defecto definidos para los distintos ámbitos de la Empresa, apartados, procesos y acceso al Sistema. Según la responsabilidad funcional podrán referirse a Rol, Permiso u otras opciones admitidas; no se denominan por su supuesta posición en una escala de privilegios. Cada valor conserva su significado, alcance y reglas de aplicación. Una referencia configurada no sustituye las relaciones efectivas responsables: las asignaciones de Roles y Permisos siguen representándose mediante UsuarioRol y PermisoRol. La mención de estos valores no crea un catálogo de Permisos, una concesión universal ni un automatismo distinto de los definidos en cada proceso. El Rol por defecto del alta de Usuario es una aplicación de esta política de valores por defecto, no la definición completa de Configuracion.

#### Configuracion general

**Definición:** Configuracion de referencia general del sistema identificada mediante el código `1`.

La Configuracion general deberá existir mientras el sistema dependa de este mecanismo.

Su finalidad es mantener una única definición de los valores generales para evitar su duplicación entre Configuraciones específicas.

Podrá contener, entre otros:

* valores predeterminados;
* Instructor principal general;
* Centro habitual;
* recursos habituales;
* parámetros económicos;
* reglas de comunicación;
* opciones de planificación;
* documentación;
* y demás valores u opciones generales configurables.

Una Empresa podrá utilizar directamente la Configuracion general como su única Configuracion asignada.

Cuando una Empresa utilice una Configuracion específica, los valores no definidos en esta deberán obtenerse de la Configuracion general.

La Configuracion general no representa hechos funcionales ya materializados.

**Término canónico:** Configuracion general.

**Código reservado:** `1`.

**No confundir con:** Configuracion efectiva materializada en un hecho del dominio.

**Relacionado con:** Configuracion, Configuracion específica, Empresa y precedencia de Configuracion.

---

#### Configuracion específica

**Definición:** Configuracion distinta de la Configuracion general que contiene particularizaciones o excepciones permitidas respecto de los valores generales.

Una Configuracion específica podrá incluir únicamente aquellos valores que resulte necesario particularizar.

No deberá ser una copia completa obligatoria de la Configuracion general.

Podrá utilizarse, entre otros casos, para:

* seleccionar un Instructor principal diferente;
* establecer un Centro habitual distinto;
* aplicar parámetros económicos específicos;
* modificar determinadas opciones de Notificacion;
* utilizar recursos habituales diferentes;
* establecer opciones organizativas particulares;
* u otras necesidades permitidas.

Una misma Configuracion específica podrá ser utilizada por múltiples Empresas.

No deberá ser necesario crear una Configuracion distinta para cada Empresa cuando varias compartan exactamente las mismas particularidades.

Cuando una Empresa tenga asignada una Configuracion específica:

* esta será su única Configuracion asignada;
* sus valores definidos prevalecerán;
* los valores ausentes deberán resolverse en la Configuracion general `1`.

Una Configuracion específica no podrá:

* eliminar requisitos obligatorios;
* reducir condiciones mínimas normativas;
* autorizar actuaciones prohibidas;
* ni modificar retrospectivamente hechos históricos.

**Término canónico:** Configuracion específica.

**Relacionado con:** Configuracion, Configuracion general, Empresa y precedencia de Configuracion.

---

#### Precedencia de Configuracion

**Definición:** regla utilizada para resolver un valor configurable cuando una Empresa tiene asignada una Configuracion específica.

La resolución deberá realizarse por cada valor configurable.

Conceptualmente:

`valor específico definido → utilizar valor específico`

`valor específico no definido → utilizar valor de Configuracion general 1`

Por tanto:

1. se consulta la Configuracion asignada a la Empresa;
2. si esta es la Configuracion general `1`, se utiliza directamente su valor;
3. si es específica y contiene el valor buscado, dicho valor prevalece;
4. si es específica y no contiene el valor, deberá consultarse la Configuracion general `1`.

La precedencia no implica que la Empresa disponga simultáneamente de dos Configuraciones asignadas.

Representa únicamente el mecanismo de resolución de valores ausentes en una Configuracion específica.

La precedencia solo podrá aplicarse sobre aspectos configurables.

Una Configuracion no podrá prevalecer frente a una condición normativa obligatoria incompatible.

**Término canónico:** precedencia de Configuracion.

**Relacionado con:** Configuracion, Configuracion general, Configuracion específica y Empresa.

---

#### Configuracion asignada

**Definición:** única Configuracion relacionada directamente con una Empresa como configuración seleccionada para dicha organización.

Toda Empresa deberá disponer de exactamente una Configuracion asignada.

La Configuracion asignada podrá ser:

* la Configuracion general de código `1`;
* o una Configuracion específica.

Cuando sea específica, los valores ausentes deberán resolverse mediante la Configuracion general `1`.

Configuracion asignada describe la relación directa:

`Empresa → 1 Configuracion`

No representa la totalidad de valores resultantes después de aplicar la regla de precedencia.

**Término canónico:** Configuracion asignada.

**No confundir con:** configuración efectiva.

**Relacionado con:** Empresa, Configuracion y precedencia de Configuracion.

---

#### Configuración efectiva

**Definición:** denominación funcional del conjunto de valores resultante de aplicar las reglas de resolución correspondientes a la Configuracion asignada a una Empresa.

Si la Empresa tiene asignada la Configuracion general `1`, la configuración efectiva coincide con los valores definidos en dicha Configuracion.

Si la Empresa tiene asignada una Configuracion específica, la configuración efectiva se obtiene utilizando:

* los valores definidos en la Configuracion específica;
* y los valores de la Configuracion general `1` para los aspectos no definidos.

La configuración efectiva constituye un resultado conceptual de resolución.

No constituye una segunda Configuracion asignada a la Empresa.

No implica necesariamente la existencia de una entidad, clase o registro persistente independiente.

**Término canónico relacionado:** Configuracion.

**Denominación funcional:** configuración efectiva.

**No confundir con:** Configuracion asignada ni con una segunda Configuracion asociada a Empresa.

**Relacionado con:** Empresa, Configuracion, Configuracion general, Configuracion específica y precedencia de Configuracion.

---

#### Extensibilidad

**Definición:** capacidad del dominio para incorporar nuevos valores, clasificaciones, reglas o variantes sin destruir la coherencia conceptual ni reinterpretar el histórico existente.

La extensibilidad podrá apoyarse, según corresponda, en:

* Tipo;
* Configuracion;
* relaciones transversales;
* nuevas reglas de negocio;
* nuevos valores configurables;
* y nuevos conceptos cuando exista una responsabilidad funcional propia que lo justifique.

La extensibilidad no deberá utilizarse como justificación para:

* convertir indiscriminadamente conceptos en Tipo;
* utilizar Configuracion como contenedor universal;
* eliminar reglas obligatorias;
* debilitar Normativa;
* o introducir abstracciones genéricas sin significado funcional.

**Término canónico:** extensibilidad.

**Relacionado con:** Tipo, Configuracion, Normativa e histórico funcional.

---

#### Elemento asociado

Elemento del dominio al que pertenece o con el que se vincula un dato, clasificación o referencia según la relación funcional aplicable. Se utilizará su nombre concreto, como Persona, Empresa o Centro, cuando el contexto lo identifique. La expresión describe una relación y no crea una clase, Actor, propietario jurídico o permiso universal. Las cardinalidades y reglas continúan definidas por sus fuentes responsables.

Cuando se describa el proceso que utiliza información o un Resultado, se empleará **proceso asociado** o su nombre funcional concreto, manteniendo su responsabilidad sobre las decisiones que le correspondan. Para Tipo, las **reglas aplicables al elemento asociado** determinan rama, función, agrupadores y opciones admitidas; no son una clase o mecanismo técnico nuevos.

#### ParametroConfiguracion

Definición identificable de un ajuste configurable: clave estable, significado, clase de contenido y condiciones de variación/admisión. Se reutiliza en distintos perfiles; no contiene por sí sola el valor general o específico ni concede autorización. Se desarrolla en DOM-003 §12.24 y DC-002 §14.

#### ValorConfiguracion

Valor propio de un único ParametroConfiguracion en una única Configuracion, con contenido escalar o referencia tipada coherentes con su contrato. La pareja perfil–parámetro es única; ausencia de particularización admisible puede resolverse desde general, sin tratar false/0 como ausencia o ignorar valores inválidos. No es una nueva Configuracion efectiva ni una asignación de recursos.

#### ProcedenciaTipo

Conserva una evidencia identificada de incorporación o respaldo de un nodo de Tipo, con su fuente, fundamento y contexto conocido. Distingue procedencia de disponibilidad, protección y autorización; una referencia externa no acredita por sí sola autenticidad o vigencia.

#### PoliticaTipo

Identifica un conjunto explícito y reutilizable de límites para actuaciones sobre nodos de Tipo o particularizaciones de un uso. Sus reglas condicionan operaciones concretas sin conceder permisos al Usuario ni sustituir obligaciones, impacto o conservación histórica.

#### ReglaPoliticaTipo

Determina para una política y una operación si ésta es admisible bajo su fundamento y demás condiciones. Los permisos asociados son requisitos de autorización, no asignaciones. La falta de una regla o de información esencial no habilita la actuación.

#### UsoTipo

Identifica una clasificación utilizada por un concepto, relación, campo u operación con contrato responsable propio. Permite resolver entrada, función y opciones por contexto sin crear otra clase Tipo ni deducir el comportamiento desde el nombre del campo o de una hoja.

#### SeleccionTipoConfiguracion

Conserva contenido propio de selección de Tipo para un único uso en una única Configuracion. Distingue componentes informados de los heredados desde la general y permite combinar reglas contextuales sin duplicar el catálogo o convertir la resolución efectiva en otra entidad.

#### ReglaSeleccionTipo

Conserva propiedades de selección para un nodo o su descendencia dentro de un uso y perfil determinados. Su función, inclusión, disponibilidad, prioridad y propuesta se resuelven por contexto y presencia, sin alterar la identidad o disponibilidad maestra del Tipo.

Una política no es un Rol o Permiso; un uso no es un Tipo y una selección no es otra Configuracion asignada. Las definiciones y cardinalidades detalladas corresponden a DOM-003, DC-002 y DC-031.


---

### 4.12. Auditoría y trazabilidad

#### Auditoria

**Definición:** registro transversal, histórico e inmutable de una actuación relevante realizada sobre un elemento principal del sistema o del dominio con finalidad de trazabilidad.

Conceptualmente:

`concepto auditable → 0..* Auditoria`

Cada Auditoria deberá identificar exactamente un elemento principal auditado y deberá poder conservar, cuando corresponda:

* acción realizada;
* concepto o elemento principal afectado;
* origen de la actuación;
* Usuario actor cuando exista;
* Resultado relevante cuando corresponda;
* situación o valores anteriores y posteriores cuando la actuación haya producido un cambio cuya reconstrucción resulte necesaria;
* observaciones o contexto complementario;
* y demás información necesaria para interpretar la actuación.

Una misma Auditoria podrá comprender varios cambios relacionados cuando pertenezcan a una única actuación sobre el mismo elemento principal. Una operación más amplia podrá originar varias Auditorias y estas deberán poder correlacionarse cuando resulte necesario reconstruir conjuntamente dicha operación.

Auditoria podrá registrar actuaciones originadas por Usuario, proceso automático, tarea programada, integración externa, proceso interno, importación, sincronización, tarea administrativa u otro origen relevante. La existencia de una Auditoria no implicará necesariamente la existencia de un Usuario actor.

Una Auditoria registrada no podrá modificarse ni eliminarse. Una rectificación posterior deberá conservar su propia trazabilidad sin reescribir la actuación registrada anteriormente.

Auditoria deberá mantenerse diferenciada del histórico funcional. El histórico funcional conserva qué ocurrió realmente dentro del dominio; Auditoria conserva la actuación realizada sobre dicho dominio y la información necesaria para reconstruirla. Por tanto, Auditoria no deberá utilizarse como única fuente para reconstruir hechos funcionales relevantes.

Las marcas temporales exclusivamente técnicas del registro de Auditoria no deberán confundirse con `Fecha` funcional. La asociación transversal de Auditoria constituye una decisión conceptual cerrada, mientras su representación técnica con conceptos heterogéneos, la representación física de los cambios y el particionamiento futuro corresponderán al diseño de datos y persistencia.

**Término canónico:** Auditoria.

**Denominación natural:** auditoría.

**No confundir con:** histórico funcional, log técnico ni hecho funcional auditado.

**Relacionado con:** Usuario actor, entidad auditada, acción auditable, origen de Auditoria, auditabilidad, Tipo, Resultado y trazabilidad.

---

#### Usuario actor
#### Usuario actor

**Definición:** Usuario que ejecuta una actuación registrada mediante Auditoria cuando dicha actuación se realiza mediante una cuenta de acceso identificable.

Conceptualmente:

`Auditoria → 0..1 Usuario actor`

La relación es opcional porque una Auditoria podrá corresponder a:

* actuación automática;
* proceso programado;
* integración externa;
* proceso interno;
* u otro origen sin Usuario asociado.

Cuando exista Usuario actor, este deberá mantenerse diferenciado del concepto auditado.

Por ejemplo:

`Usuario → modifica → AlumnoActa`

En dicho caso:

* Usuario es el actor;
* AlumnoActa es el concepto auditado.

La identidad del actor no deberá deducirse de la entidad auditada.

**Término canónico:** Usuario actor.

**No confundir con:** entidad auditada.

**Relacionado con:** Usuario, Auditoria y acción auditable.

---

#### Entidad auditada

**Definición:** concepto, entidad, relación o elemento del dominio sobre el que se realiza una actuación registrada mediante Auditoria.

La entidad auditada podrá pertenecer a distintos ámbitos.

Entre otros podrán auditarse:

* Empresa;
* Centro;
* Persona;
* Usuario;
* Alumno;
* Instructor;
* AlumnoActa;
* AlumnoActaTraslado;
* Acta;
* ActaPractica;
* AlumnoActaPractica;
* Practica;
* Título;
* TituloConvocatoriaExamen;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Configuracion;
* Documento;
* Notificacion;
* ObligacionEconomica;
* Pago;
* ApunteContable;
* ApunteCausante;
* y otros conceptos relevantes.

Entidad auditada constituye una denominación funcional y podrá representar conceptualmente una entidad, relación u otro elemento auditable del dominio.

Su denominación no implica que el elemento auditado deba corresponder necesariamente a una entidad persistente independiente.

Entidad auditada describe el objeto de la actuación.

No representa quién realizó la acción.

**Término canónico:** entidad auditada.

**No confundir con:** Usuario actor.

**Relacionado con:** Auditoria, Usuario actor y acción auditable.

---

#### Acción auditable

**Definición:** actuación cuya trazabilidad resulta suficientemente relevante como para justificar su registro mediante Auditoria.

Podrán ser auditables, entre otras:

* creación;
* modificación;
* eliminación lógica;
* cambio de Estado;
* asignación;
* desasignación;
* validación;
* aceptación;
* rechazo;
* autorización;
* reconocimiento;
* modificación de Configuracion;
* modificación de permisos;
* operación económica relevante;
* modificación de documentación;
* cambio de planificación;
* acción de seguridad;
* u otras actuaciones relevantes.

No toda operación técnica interna deberá convertirse obligatoriamente en Auditoria.

La necesidad concreta deberá determinarse según:

* relevancia funcional;
* seguridad;
* trazabilidad;
* impacto económico;
* impacto académico;
* impacto administrativo;
* obligación normativa;
* y demás reglas aplicables.

**Término canónico:** acción auditable.

**Relacionado con:** Auditoria, Usuario actor, entidad auditada y Tipo.

---

#### Origen de Auditoria

**Definición:** fuente o mecanismo que provoca la actuación registrada mediante Auditoria.

Podrá corresponder, entre otros, a:

* Usuario;
* proceso automático;
* proceso programado;
* integración externa;
* tarea administrativa;
* proceso interno;
* importación;
* sincronización;
* u otro origen identificable.

El origen deberá permitir interpretar adecuadamente una actuación incluso cuando no exista Usuario actor.

El origen podrá clasificarse mediante Tipo cuando resulte adecuado.

**Término canónico:** origen de Auditoria.

**Relacionado con:** Auditoria, Usuario actor y Tipo.

---

#### Auditabilidad

**Definición:** condición administrativa que determina si las actuaciones relevantes realizadas sobre un elemento o ámbito configurable deben quedar sometidas al mecanismo de Auditoria conforme a las reglas aplicables.

La determinación de qué elementos o ámbitos configurables son auditables estará reservada al `Administrador del Sistema`.

La desactivación de la auditabilidad de un elemento previamente auditable no producirá efectos inmediatos. Deberá existir una solicitud inicial, mantenerse la auditabilidad durante un periodo de seguridad prudencial y requerirse un refrendo posterior antes de que la desactivación pueda resultar efectiva. Mientras no exista refrendo válido, el elemento continuará siendo auditable.

La solicitud, el refrendo y la efectividad o ausencia de efectividad del cambio deberán conservar trazabilidad suficiente. La modificación de la política de auditabilidad no podrá utilizarse para eliminar, modificar o reinterpretar Auditorias anteriores ni para crear deliberadamente una ventana de operaciones sin trazabilidad.

La activación de la auditabilidad será igualmente una actuación protegida y trazable, sin que este glosario imponga el mismo periodo de seguridad exigido para la desactivación.

La representación concreta de la auditabilidad, su granularidad, el periodo de seguridad y el mecanismo de refrendo se resolverán al diseñar `Configuracion`; este término no introduce una clase `Auditable` ni `ConfiguracionAuditoria`.

**Término canónico:** auditabilidad.

**No confundir con:** autorización de seguridad, habilitación funcional general, histórico funcional ni existencia de Auditoria previa.

**Relacionado con:** Auditoria, Configuracion, Administrador del Sistema, trazabilidad y seguridad.

---

#### Histórico funcional

**Definición:** información del dominio necesaria para conservar e interpretar correctamente los hechos que realmente ocurrieron a lo largo del tiempo.

El histórico funcional deberá mantenerse en los conceptos y relaciones que representan dichos hechos.

Por ejemplo, deberá conservarse funcionalmente:

* qué Acta realizó un AlumnoActa;
* qué ActaPractica realizó;
* qué Resultado obtuvo;
* qué TituloExamenModulo tenía aprobado;
* qué Centro participó mediante ActaCentro;
* qué Instructor intervino;
* qué Buque fue utilizado;
* qué Pago satisfizo una ObligacionEconomica;
* qué valores procedentes de Configuracion quedaron materializados en el hecho correspondiente;
* qué Documento fue aceptado;
* y demás hechos cuyo significado histórico resulte necesario.

Auditoria no deberá sustituir el histórico funcional.

Auditoria podrá complementar dicho histórico indicando:

* quién realizó una actuación;
* cuándo;
* mediante qué proceso;
* qué acción se ejecutó;
* y cuál fue su Resultado.

Los cambios posteriores de:

* Configuracion;
* Normativa;
* Tipo;
* plantillas;
* datos de contacto;
* preferencias;
* recursos;
* reglas;
* u otros valores generales

no deberán reinterpretar automáticamente hechos históricos ya consolidados.

**Término canónico:** histórico funcional.

**No confundir con:** Auditoria.

**Relacionado con:** Auditoria, Fecha, trazabilidad y conceptos históricos del dominio.

---

#### Trazabilidad

**Definición:** capacidad de reconstruir razonablemente el origen, evolución, relaciones y actuaciones relevantes asociadas a un hecho o concepto del dominio.

La trazabilidad podrá apoyarse en:

* histórico funcional;
* Auditoria;
* Fecha;
* Documento;
* relaciones funcionales;
* Usuario actor;
* Estado;
* Resultado;
* origen;
* referencias normativas;
* y demás información necesaria.

La trazabilidad no deberá depender exclusivamente de Auditoria.

Deberá distinguirse entre:

* trazabilidad funcional;
* trazabilidad de acciones;
* trazabilidad documental;
* trazabilidad económica;
* trazabilidad académica;
* y otras formas específicas cuando resulte útil.

**Término canónico:** trazabilidad.

**Relacionado con:** Auditoria, histórico funcional, Fecha, Documento y Usuario.

---

#### Trazabilidad económica

**Definición:** capacidad de reconstruir razonablemente las obligaciones, pagos, registros internos y causantes que explican un hecho económico.

Deberá permitir relacionar, cuando corresponda:

* ObligacionEconomica;
* Pago;
* ApunteContable;
* ApunteCausante;
* Documento;
* Fecha;
* Usuario actor;
* y conceptos funcionales que originaron la consecuencia económica.

La trazabilidad económica no deberá depender únicamente de Auditoria.

Las relaciones funcionales entre ObligacionEconomica, Pago, ApunteContable y ApunteCausante deberán conservarse por sí mismas.

**Término canónico:** trazabilidad económica.

**Relacionado con:** ObligacionEconomica, Pago, ApunteContable, ApunteCausante, Auditoria y Documento.

---

#### Trazabilidad académica

**Definición:** capacidad de reconstruir la trayectoria y situación académica de un Alumno a partir de hechos funcionales conservados.

Podrá comprender, entre otros:

* AlumnoActa;
* AlumnoActaTraslado;
* AlumnoActaPractica;
* AlumnoExamenModulo;
* AlumnoExamenMateria;
* Resultado;
* reconocimiento;
* cumplimiento de Requisito;
* titulación previa;
* Documento;
* Fecha;
* y demás antecedentes académicos.

La trazabilidad académica deberá mantenerse mediante los conceptos funcionales correspondientes y no depender exclusivamente de Auditoria.

**Término canónico:** trazabilidad académica.

**Relacionado con:** Alumno, AlumnoActa, Historial académico, Auditoria y Fecha.

---

### 4.13. Seguridad y autorización

#### Rol

**Definición:** conjunto de capacidades de autorización asignable a uno o varios Usuarios para determinar qué acciones pueden realizar dentro del sistema.

Rol pertenece exclusivamente al ámbito de seguridad y autorización.

No deberá utilizarse como sinónimo de:

* función desempeñada en un Acta;
* responsabilidad;
* participación;
* finalidad;
* modalidad;
* Tipo;
* clasificación funcional;
* ni papel contextual dentro del dominio.

Por ejemplo:

* Instructor principal;
* Instructor auxiliar;
* Centro principal;
* conductor;
* responsable de transporte;
* causante principal;

no deberán representarse mediante Rol cuando correspondan a funciones contextuales del dominio.

Un Rol podrá estar asignado a múltiples Usuarios mediante UsuarioRol.

Un Rol podrá disponer de múltiples Permisos mediante PermisoRol.

**Término canónico:** Rol.

**No confundir con:** función contextual ni Tipo.

**Relacionado con:** UsuarioRol, PermisoRol, Usuario y Permiso.

---

#### UsuarioRol

**Definición:** relación con información propia que representa la asignación de un Rol a un Usuario.

Un Usuario podrá disponer de uno o varios UsuarioRol para mantener las asignaciones de Rol que le correspondan.

Todo Usuario deberá disponer de al menos un Rol aplicable.

El Rol por defecto estará indicado en Configuracion. Se asignará efectivamente mediante UsuarioRol al crear el Usuario y se garantizará activo y aplicable al retirar otras asignaciones. El Administrador del Sistema podrá conceder otros Roles; ello no elimina automáticamente la asignación por defecto. La referencia configurada no sustituye a UsuarioRol ni concede Permisos por sí misma. Véase RN-SEG-002 y PRC-016 §8.17.

En el funcionamiento habitual, un Usuario podrá disponer normalmente de un único Rol.

Cuando resulte necesario, podrá disponer de varios Roles para actuar con diferentes conjuntos de capacidades.

La autorización efectiva del Usuario dependerá únicamente de los UsuarioRol válidos y de los Permisos derivados de sus Roles.

Las cardinalidades conceptuales precisas de UsuarioRol deberán mantenerse en `DOM-003`.

UsuarioRol podrá conservar, cuando corresponda:

* Rol asignado;
* ámbito;
* Estado;
* vigencia;
* origen de la asignación;
* Usuario que realizó la asignación;
* Fechas funcionales;
* observaciones;
* y demás información propia.

La existencia de varios UsuarioRol no deberá fusionar los Roles ni modificar su significado individual.

La autorización efectiva del Usuario deberá derivarse únicamente de los UsuarioRol válidos y de los Permisos asociados a esos Roles.

**Término canónico:** UsuarioRol.

**No confundir con:** Usuario ni Rol.

**Relacionado con:** Usuario, Rol, PermisoRol, Fecha, Estado y Auditoria.

---

#### Permiso

**Definición:** capacidad concreta de acceso o actuación que puede concederse a un Rol.

Permiso expresa qué operación puede realizarse.

No determina si dicha operación resulta funcionalmente válida en cualquier circunstancia.

Por tanto, deberá distinguirse:

* Permiso → si el Usuario está autorizado para intentar realizar una operación;
* regla de negocio → si la operación es válida dentro del dominio.

Un Rol podrá disponer de múltiples Permisos.

Un mismo Permiso podrá estar asociado a múltiples Roles.

La relación deberá materializarse mediante PermisoRol.

**Término canónico:** Permiso.

**No confundir con:** Regla de negocio.

**Relacionado con:** Rol, PermisoRol, UsuarioRol y autorización efectiva.

---

#### PermisoRol

**Definición:** relación con información propia que representa la asignación de un Permiso a un Rol.

Conceptualmente:

`Rol 1 — 0..* PermisoRol`

`Permiso 1 — 0..* PermisoRol`

PermisoRol deberá permitir conservar, cuando corresponda:

* Rol;
* Permiso;
* Estado operativo;
* vigencia;
* Fechas funcionales;
* Usuario asignador;
* origen de la asignación;
* observaciones;
* y demás información propia.

No deberá existir más de una asignación equivalente del mismo Permiso al mismo Rol dentro del mismo contexto aplicable.

PermisoRol permite:

* evitar duplicidades;
* conocer qué Permisos forman parte de cada Rol;
* registrar quién realizó o modificó la asignación cuando corresponda;
* conservar vigencia e histórico;
* y facilitar la administración de seguridad.

La existencia de PermisoRol no deberá confundirse con la existencia del Permiso en sí mismo.

**Término canónico:** PermisoRol.

**No confundir con:** Rol ni Permiso.

**Relacionado con:** Rol, Permiso, Usuario asignador, Fecha, Estado y Auditoria.

---

#### Autorización efectiva

**Definición:** conjunto de capacidades que un Usuario puede ejercer en un momento y contexto determinados a partir de los Roles y Permisos válidamente asignados.

La autorización efectiva deberá derivarse de:

* UsuarioRol válidos;
* Rol;
* PermisoRol válidos;
* Permiso;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones de seguridad aplicables.

La autorización efectiva no deberá confundirse con una regla de negocio.

Que un Usuario disponga de Permiso para realizar una operación no implica que la operación sea funcionalmente válida.

Por ejemplo:

* un Usuario puede tener Permiso para modificar un AlumnoActa;
* pero una regla de negocio puede impedir la modificación cuando dicho AlumnoActa se encuentre cerrado.

**Término canónico:** autorización efectiva.

**Relacionado con:** Usuario, UsuarioRol, Rol, PermisoRol y Permiso.

---

#### Ámbito de autorización

**Definición:** contexto dentro del que una asignación de Rol o Permiso resulta válida cuando la autorización no sea necesariamente global.

El ámbito podrá limitar una autorización, por ejemplo, a:

* Empresa;
* Centro;
* Acta;
* función administrativa;
* periodo;
* proceso;
* módulo funcional;
* u otro contexto permitido.

La existencia de un Rol no implicará necesariamente que todas sus capacidades sean aplicables en todos los contextos.

Cuando resulte necesario, el ámbito podrá mantenerse en UsuarioRol, PermisoRol o mediante el mecanismo establecido por el diseño correspondiente.

`DOM-001` no determina la representación técnica concreta del ámbito de autorización.

**Término canónico:** ámbito de autorización.

**Relacionado con:** UsuarioRol, PermisoRol, Rol, Permiso y Fecha.

---

#### Usuario asignador

**Definición:** Usuario que realiza o autoriza una asignación de seguridad cuando dicha operación es realizada mediante una cuenta identificable.

Podrá intervenir, según corresponda, en:

* UsuarioRol;
* PermisoRol;
* u otras asignaciones de seguridad.

Usuario asignador deberá mantenerse diferenciado del Usuario al que se está asignando el Rol.

Cuando la asignación sea automática o proceda de un proceso sin Usuario, deberá poder conservarse el origen correspondiente sin exigir artificialmente un Usuario asignador.

**Término canónico:** Usuario asignador.

**Relacionado con:** Usuario, UsuarioRol, PermisoRol y Auditoria.

---

#### Identidad de acceso

**Definición:** referencia funcional mediante la que el Sistema puede reconocer qué identidad de `Usuario` pretende autenticarse o recuperar su capacidad de autenticación.

La identidad de acceso permite determinar el contexto sobre el que deberán evaluarse:

* las credenciales o evidencias de autenticación aplicables;
* las condiciones funcionales de acceso;
* y, cuando corresponda, los mecanismos de recuperación admitidos.

La presentación de una identidad de acceso no implica por sí misma:

* que dicha identidad exista;
* que el actor que la presenta sea su titular;
* que se haya producido autenticación;
* que exista un contexto autenticado;
* ni que el `Usuario` disponga de autorización para realizar una operación protegida.

La identidad de acceso deberá mantenerse diferenciada de `Persona`.

Un `Usuario` podrá existir sin que la autenticación dependa universalmente de una asociación con `Persona`.

La expresión identidad de acceso constituye un concepto funcional.

No implica por sí misma la existencia de:

* una clase `IdentidadAcceso`;
* una tabla específica;
* un atributo concreto;
* un nombre de usuario;
* un correo electrónico;
* ni otro identificador técnico determinado.

Su representación concreta corresponderá al diseño responsable de autenticación y seguridad.

**Término canónico:** identidad de acceso.

**No confundir con:** Usuario, Persona, credenciales, contexto autenticado o autorización.

**Relacionado con:** Usuario, credenciales, autenticación, recuperación de credenciales y contexto autenticado.

---

#### Credenciales

**Definición:** información, evidencia o mecanismo admitido que permite acreditar, total o parcialmente, la legitimidad necesaria para autenticar una identidad de acceso.

Las credenciales deberán interpretarse conforme al mecanismo de autenticación aplicable.

No deberán identificarse universalmente con:

* contraseña;
* código;
* certificado;
* dispositivo;
* dato biométrico;
* token;
* correo electrónico;
* teléfono;
* ni otro mecanismo técnico concreto.

La mera presentación de credenciales no implica autenticación satisfactoria.

La autenticación deberá determinar además las condiciones que resulten aplicables conforme a las reglas de seguridad vigentes.

Las credenciales deberán mantenerse diferenciadas de:

* identidad de acceso;
* contexto autenticado;
* Rol;
* Permiso;
* y autorización.

La recuperación de credenciales no deberá requerir universalmente conocer o revelar las credenciales anteriores.

La representación, almacenamiento, cifrado, protección y mecanismos técnicos de las credenciales corresponden a niveles posteriores de arquitectura, diseño e implementación.

**Término canónico:** credenciales.

**No confundir con:** identidad de acceso, autenticación, contexto autenticado o autorización.

**Relacionado con:** Usuario, identidad de acceso, autenticación, recuperación de credenciales y seguridad.

---

#### Contexto autenticado

**Definición:** situación de acceso establecida después de que el Sistema haya acreditado suficientemente la identidad de un `Usuario` mediante un mecanismo de autenticación admitido.

Un contexto autenticado permite reconocer funcionalmente qué `Usuario` ha sido autenticado durante las actuaciones que correspondan.

Su existencia no implica por sí misma autorización universal.

Por tanto:

**contexto autenticado ≠ autorización**

La autorización para cada operación protegida deberá determinarse conforme a:

* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* y demás condiciones aplicables.

La recuperación satisfactoria de credenciales no deberá establecer automáticamente un contexto autenticado.

El contexto autenticado deberá mantenerse diferenciado de:

* identidad de acceso;
* credenciales;
* sesión técnica;
* Rol;
* Permiso;
* y autorización.

La expresión contexto autenticado constituye un concepto funcional.

No determina por sí misma:

* tecnología de sesión;
* token;
* cookie;
* almacenamiento;
* duración;
* protocolo;
* ni mecanismo técnico de conservación.

**Término canónico:** contexto autenticado.

**No confundir con:** identidad de acceso, credenciales, sesión técnica o autorización.

**Relacionado con:** Usuario, autenticación, identidad de acceso, credenciales, Rol, Permiso y autorización.

---

## 5. Relaciones y términos que no deben confundirse

Determinados conceptos del dominio mantienen relaciones estrechas, pero no representan el mismo significado.

Las siguientes distinciones deberán respetarse en toda la documentación del proyecto.

### 5.1. Acta y plantilla de Acta

**Acta** representa un curso concreto y conserva las condiciones realmente aplicables a dicho curso.

**Plantilla de Acta** representa una definición reutilizable utilizada como punto de partida para crear Actas.

Una plantilla no constituye un Acta ni modifica automáticamente Actas ya creadas.

### 5.2. Título y titulación previa

**Título** representa la definición general de una titulación y sus condiciones de obtención.

**Titulación previa** representa el hecho de que un Alumno haya obtenido anteriormente una determinada titulación.

La titulación previa podrá acreditarse mediante el historial académico generado dentro del sistema o mediante documentación externa cuando haya sido obtenida fuera de él.

### 5.3. Alumno y AlumnoActa

**Alumno** representa la identidad y trayectoria académica de una Persona dentro del dominio.

**AlumnoActa** representa la participación concreta de ese Alumno en un Acta determinada.

El historial académico de un Alumno podrá comprender múltiples participaciones AlumnoActa a lo largo del tiempo.

### 5.4. Persona y Usuario

**Persona** representa a la persona física.

**Usuario** representa una identidad utilizada para acceder al sistema.

Una Persona puede no disponer de Usuario y un Usuario puede no estar vinculado a una Persona cuando el contexto lo permita.

### 5.5. Empresa y Centro

**Empresa** representa el contexto organizativo principal.

**Centro** representa una sede, unidad organizativa, instalación o centro que puede estar asociado a una Empresa o existir independientemente de ella.

La relación con Empresa no implica necesariamente propiedad jurídica del Centro.

### 5.6. Centro, LugarPractica y LugarExamen

**Centro** posee significado principalmente organizativo.

**LugarPractica** representa una ubicación funcional para prácticas.

**LugarExamen** representa una ubicación funcional para exámenes.

Un mismo espacio físico podrá coincidir con más de uno de estos conceptos sin eliminar sus diferencias funcionales.

### 5.7. Practica, TituloPractica, ActaPractica y AlumnoActaPractica

**Practica** representa la definición reutilizable de la actividad.

**TituloPractica** representa la exigencia de dicha Practica dentro de las condiciones de obtención de un Título.

**ActaPractica** representa una realización concreta de la Practica dentro de un Acta.

**AlumnoActaPractica** representa la participación y Resultado individual de un AlumnoActa respecto de esa realización.

Por tanto:

`Practica ≠ TituloPractica ≠ ActaPractica ≠ AlumnoActaPractica`

La expresión funcional “práctica requerida” podrá utilizarse para referirse a una Practica exigida mediante TituloPractica.

La expresión funcional “práctica realizada” podrá utilizarse según el contexto para referirse a ActaPractica o AlumnoActaPractica, pero no constituye un concepto canónico independiente.

### 5.8. Requisito y prerrequisito

**Requisito** representa una condición que debe satisfacerse.

**Prerrequisito** representa una condición que debe cumplirse previamente antes de acceder a otra situación o titulación.

### 5.9. Estado y resultado

**Estado** describe la situación de un elemento dentro de su ciclo funcional.

**Resultado** expresa la valoración obtenida como consecuencia de una evaluación.

No deberán utilizarse ambos conceptos indistintamente.

### 5.10. Fecha y EventoCalendario

**Fecha** representa un hecho temporal funcional del dominio.

**EventoCalendario** representa una actividad, acontecimiento o planificación que necesita gestión operativa dentro del calendario.

Una Fecha no obliga automáticamente a crear un EventoCalendario.

Un EventoCalendario no sustituye las Fechas funcionales ni el concepto del dominio que origina la planificación.

### 5.11. Notificacion y PlantillaNotificacion

**Notificacion** representa una comunicación concreta.

**PlantillaNotificacion** representa una definición reutilizable utilizada como base para generar Notificaciones.

Una PlantillaNotificacion no constituye una comunicación generada ni enviada.

### 5.12. Precio del curso y tasa oficial

**Precio del curso** corresponde a la relación económica con la organización responsable.

**Tasa oficial** corresponde a un importe exigido por una administración u organismo competente.

### 5.13. Normativa y Configuracion

**Normativa** establece obligaciones, límites y condiciones aplicables.

**Configuracion** adapta el comportamiento permitido dentro de esos límites.

Una Configuracion no podrá convertir en opcional un requisito normativo obligatorio.

### 5.14. Auditoria e histórico funcional

**Auditoria** registra acciones y cambios.

**Histórico funcional** conserva la información necesaria para interpretar el significado de hechos anteriores.

La Auditoria complementa al histórico funcional, pero no lo sustituye.

### 5.15. Resultado y situación académica final

**Resultado** expresa la valoración obtenida en una actividad evaluable concreta.

**Situación académica final** expresa la situación global de un AlumnoActa una vez consideradas las condiciones que le resulten aplicables.

La existencia de un resultado favorable en una actividad concreta no implica necesariamente que se hayan satisfecho todas las condiciones necesarias para la obtención del Título.

### 5.16. Titulación previa e información académica declarada

**Titulación previa** representa una titulación que el Alumno ha obtenido anteriormente.

**Información académica declarada** representa información comunicada por el Alumno que no procede directamente del historial generado por el sistema.

Una titulación previa obtenida fuera del sistema podrá formar parte inicialmente de la información académica declarada, pero deberá acreditarse cuando sea necesaria para satisfacer un prerrequisito.

### 5.17. Configuracion asignada y configuración efectiva

**Configuracion asignada** representa la única Configuracion relacionada directamente con una Empresa.

**Configuración efectiva** representa el conjunto de valores obtenido después de aplicar la regla de precedencia y, cuando corresponda, el fallback hacia la Configuracion general `1`.

La configuración efectiva no constituye una segunda Configuracion asignada.

### 5.18. Rol y función contextual

**Rol** pertenece exclusivamente al ámbito de seguridad y autorización.

Las funciones desempeñadas dentro del dominio deberán representarse mediante las relaciones y clasificaciones correspondientes.

Por tanto:

* Instructor principal;
* Instructor auxiliar;
* Centro principal;
* conductor;
* responsable de transporte;
* causante principal;

no constituyen Roles de seguridad por el mero hecho de describir una función.

### 5.19. ObligacionEconomica, Pago y ApunteContable

**ObligacionEconomica** representa qué importe debe satisfacerse.

**Pago** representa la satisfacción total o parcial de una o varias ObligacionEconomica.

**ApunteContable** representa, cuando corresponda, el registro económico interno realizado por FAVM.

Por tanto:

`ObligacionEconomica ≠ Pago ≠ ApunteContable`

### 5.20. Documento, documentación y requisito documental

**Documento** representa el elemento documental individual.

**Documentación** constituye una denominación colectiva.

**Requisito documental** expresa qué documentación o evidencia se exige.

La existencia de un Documento no implica automáticamente que un Requisito documental se encuentre satisfecho.

### 5.21. Dato de contacto y PreferenciaComunicacion

**Direccion**, **Email** y **Telefono** representan datos de contacto.

**PreferenciaComunicacion** determina preferencias, autorizaciones o restricciones sobre cómo puede o prefiere una Persona recibir comunicaciones.

La existencia de un dato de contacto no implica autorización automática para utilizar el canal correspondiente.

### 5.22. Centro de referencia y BuqueBase

La relación de un Buque con un Centro expresa un contexto organizativo.

**BuqueBase** representa su base física o ubicación habitual dentro de un periodo.

Ambos conceptos podrán coincidir físicamente sin representar la misma responsabilidad.

---

## 6. Términos históricos o no canónicos

La documentación histórica del proyecto contiene términos que pueden aparecer en versiones anteriores, notas, diagramas o documentos de referencia.

Su aparición en documentación histórica no implica que formen parte del vocabulario canónico vigente.

Deberá distinguirse entre:

* denominaciones alternativas todavía válidas para explicar un concepto;
* términos históricos sustituidos por una denominación canónica;
* y conceptos pertenecientes a modelos anteriores que ya no forman parte del dominio o diseño activo.

### 6.1. Curso

**Situación:** denominación funcional válida.

**Término canónico:** Acta.

Dentro del dominio del Sistema, `Acta` y curso hacen referencia al mismo concepto funcional.

La palabra curso podrá utilizarse en explicaciones dirigidas a personas externas al proyecto o cuando facilite la comprensión natural del dominio.

En documentación formal del modelo deberá preferirse `Acta` cuando se haga referencia al concepto canónico.

### 6.2. Matrícula

**Situación:** denominación funcional válida.

**Término canónico relacionado:** AlumnoActa.

La palabra matrícula podrá utilizarse para describir la incorporación y participación de un Alumno en un Acta.

`AlumnoActa` representa el concepto completo utilizado por el dominio para conservar dicha participación y su evolución.

No deberá crearse un segundo concepto paralelo denominado Matrícula únicamente por existir esta denominación funcional.

Esta regla no afecta a otros significados legítimos de la palabra «matrícula», como la matrícula administrativa de un Vehiculo o Remolque.

### 6.3. Título previo

**Situación:** denominación alternativa válida.

**Término canónico:** titulación previa.

Podrá aparecer en normativa, comunicaciones o lenguaje habitual.

Cuando se documente conceptualmente el antecedente académico del alumno deberá preferirse `titulación previa`.

### 6.4. Título obtenido

**Situación:** expresión descriptiva válida.

**Término canónico según el contexto:** titulación previa, obtención de un Título o historial académico.

No deberá asumirse automáticamente la existencia de un concepto independiente denominado `TituloObtenido`.

Cuando el título haya sido obtenido mediante un Acta gestionada por el sistema, la información podrá derivarse del historial académico existente.

Cuando haya sido obtenido externamente, podrá constar como información académica declarada y acreditarse documentalmente cuando sea necesario.

### 6.5. Puerto base

**Situación:** denominación histórica o funcional no canónica.

La expresión `puerto base` se utilizó en versiones anteriores para describir la ubicación habitual desde la que operaba un Buque.

No deberá utilizarse para identificar una relación organizativa entre Centro y Buque.

El concepto canónico para conservar la base física o ubicación habitual histórica de un Buque será `BuqueBase`.

Una relación BuqueBase podrá corresponder físicamente a un puerto, marina, instalación, ubicación terrestre, Centro u otro lugar adecuado según el caso.

**Concepto canónico relacionado:** BuqueBase.

**No confundir con:** Centro ni LugarPractica.

### 6.6. Grupo

**Situación:** término histórico no canónico.

`Grupo` formó parte de modelos anteriores utilizados para organizar determinadas clasificaciones.

No forma parte del modelo activo.

Las clasificaciones jerárquicas vigentes deberán resolverse mediante `Tipo` cuando corresponda.

### 6.7. Subgrupo

**Situación:** término histórico no canónico.

`Subgrupo` formó parte de modelos anteriores de clasificación.

No forma parte del modelo activo.

La estructura jerárquica vigente utiliza `Tipo`.

### 6.8. TituloExamenParte

**Situación:** concepto de diseño histórico obsoleto.

Representaba una parte de examen dentro de modelos anteriores.

No deberá utilizarse en el modelo activo.

Los resultados vigentes se organizan mediante módulos de examen y materias de examen cuando corresponda.

### 6.9. AlumnoExamenParte

**Situación:** concepto de diseño histórico obsoleto.

Representaba resultados de alumno asociados al antiguo modelo de partes de examen.

No deberá utilizarse en el modelo activo.

Los resultados vigentes se organizan mediante módulos de examen y materias de examen cuando corresponda.

### 6.10. NotificacionEnviada

**Situación:** concepto de diseño histórico obsoleto.

Representaba separadamente una notificación ya enviada.

No deberá utilizarse en el modelo activo.

`Notificacion` representa la comunicación general y su ciclo funcional.

La materialización individual de la comunicación, incluido el canal, destino utilizado, Estado de entrega, intentos, errores y demás información propia de cada destinatario, deberá representarse mediante:

`NotificacionDestinatario`

No deberá reintroducirse `NotificacionEnviada` como concepto paralelo.

**Conceptos canónicos relacionados:** Notificacion y NotificacionDestinatario.

### 6.11. Uso de términos históricos

Los términos históricos podrán mantenerse:

* en documentación archivada;
* en referencias de migración;
* en decisiones que expliquen la evolución del modelo;
* o cuando resulte necesario interpretar versiones anteriores.

No deberán reintroducirse en documentación activa como conceptos vigentes salvo que exista una decisión formal que modifique nuevamente el dominio.

---

## 7. Incorporación y modificación de términos

### 7.1. Incorporación de nuevos términos

Un término podrá incorporarse al glosario cuando:

* tenga significado propio dentro del dominio;
* su utilización sea recurrente;
* exista riesgo de interpretación ambigua;
* resulte necesario diferenciarlo de otros conceptos;
* sea utilizado por requisitos, reglas, normativa o casos de uso;
* o su definición contribuya a mantener coherencia documental.

No será necesario incorporar términos puramente técnicos cuando no tengan significado funcional dentro del dominio.

### 7.2. Información mínima de una entrada

Cuando resulte aplicable, una entrada podrá contener:

* definición;
* término canónico;
* denominaciones relacionadas;
* términos con los que no debe confundirse;
* conceptos relacionados;
* y observaciones necesarias para interpretar su uso.

No todos los campos serán obligatorios cuando no aporten información útil.

Las definiciones deberán mantenerse tan breves como resulte posible sin perder la información necesaria para diferenciar correctamente el concepto.

### 7.3. Modificación de una definición

Una definición podrá modificarse cuando:

* cambie el conocimiento del dominio;
* se detecte una ambigüedad;
* cambie la normativa;
* se incorpore una decisión funcional;
* se detecte una contradicción;
* o sea necesario mejorar su precisión.

Los cambios deberán conservar coherencia con `DOM-000`, `DOM-002` y `DOM-003`, atendiendo a la responsabilidad documental propia de cada uno.

### 7.4. Cambio de término canónico

El cambio de un término canónico deberá considerarse una modificación relevante.

Antes de realizarlo deberá revisarse su impacto sobre:

* documentación de dominio;
* requisitos;
* reglas de negocio;
* casos de uso;
* diseño UML;
* modelos de datos;
* documentación técnica;
* pruebas;
* y demás documentos que puedan utilizarlo.

El término sustituido podrá conservarse en el apartado de términos históricos o no canónicos mientras resulte útil para interpretar documentación anterior.

### 7.5. Nuevos conceptos frente a nuevos nombres

La aparición de una nueva denominación no implica necesariamente la existencia de un nuevo concepto.

Antes de crear una nueva entrada deberá comprobarse si se trata de:

* un concepto realmente diferente;
* un sinónimo;
* una denominación funcional;
* una especialización contextual;
* o un término histórico.

Del mismo modo, una especialización, estado, función o modalidad de un concepto existente no necesitará necesariamente una entrada independiente cuando pueda explicarse adecuadamente dentro del término principal.

### 7.6. Relación con las normas de nomenclatura

Las reglas de escritura aplicables a:

* clases;
* atributos;
* métodos;
* documentos;
* tablas;
* columnas;
* índices;
* restricciones;
* y demás elementos técnicos

no se definirán en este glosario.

Deberán consultarse en los documentos `NOM-*` correspondientes.

`DOM-001` define significado funcional; los documentos `NOM-*` definen cómo deben nombrarse los elementos de cada ámbito.

---

## 8. Trazabilidad

### 8.1. Relación con DOM-000

`DOM-001` depende conceptualmente de `DOM-000 — Mapa del dominio`.

Las definiciones de este glosario deberán ser compatibles con:

* los conceptos;
* las relaciones;
* los límites;
* y los principios

establecidos en `DOM-000`.

Cuando una entrada necesite una explicación funcional más amplia deberá consultarse `DOM-000` o el documento especializado correspondiente.

`DOM-002` deberá consultarse cuando la definición afecte a reglas de negocio.

`DOM-003` deberá consultarse cuando la definición afecte a relaciones, cardinalidades o precisión del modelo conceptual.

### 8.2. Relación con requisitos y reglas

Los términos definidos en este documento deberán utilizarse, cuando corresponda, en:

* requisitos funcionales;
* requisitos no funcionales;
* reglas de negocio;
* actores;
* procesos;
* casos de uso;
* normativa;
* y demás documentación funcional.

Esto permitirá reducir la aparición de distintas denominaciones para un mismo concepto.

### 8.3. Relación con diseño

La existencia de un término en el glosario no determina automáticamente:

* una clase UML;
* una interfaz;
* una asociación;
* una tabla;
* una columna;
* un servicio;
* o cualquier otro elemento técnico.

La existencia de un término en el glosario no determina automáticamente su representación técnica.

El diseño deberá establecer la representación adecuada respetando:

* el significado funcional definido por `DOM-001`;
* las relaciones y cardinalidades definidas por `DOM-003`;
* las reglas de negocio de `DOM-002`;
* y las decisiones técnicas ya consolidadas en las fuentes responsables.

Cuando una representación técnica ya se encuentre adoptada expresamente por el proyecto, como ocurre con la persistencia polimórfica de `Fecha`, el diseño deberá respetar dicha decisión mientras permanezca vigente.

### 8.4. Relación con implementación

La implementación podrá utilizar identificadores técnicos diferentes cuando las convenciones del proyecto lo exijan.

Por ejemplo, una denominación funcional con espacios o tildes podrá transformarse conforme a las reglas aplicables al elemento técnico correspondiente.

Dicha transformación no deberá alterar el significado del término del dominio.

### 8.5. Impacto de los cambios

Cuando una definición cambie significativamente deberá revisarse el impacto sobre los documentos que la utilicen.

La trazabilidad documental deberá mantenerse actualizada cuando una modificación afecte a conceptos utilizados por otras fuentes del proyecto.

Cuando el cambio afecte a un término canónico deberá revisarse también el apartado 5 de este documento y, cuando proceda, el apartado 6 de términos históricos o no canónicos.

### 8.6. Fuente principal de definición

Cuando un término esté definido en `DOM-001`, este documento constituye la fuente principal para:

* su término canónico;
* su significado básico;
* sus denominaciones funcionales o alternativas;
* y las principales distinciones terminológicas necesarias.

`DOM-000` constituye la fuente principal para comprender:

* el mapa general;
* el contexto;
* los ámbitos;
* y la organización funcional del dominio.

`DOM-002` constituye la fuente principal de las reglas de negocio `RN-*`.

`DOM-003` constituye la fuente principal para:

* relaciones;
* responsabilidades conceptuales;
* multiplicidades;
* y cardinalidades.

Los documentos posteriores podrán ampliar un concepto dentro de su responsabilidad sin redefinirlo de forma contradictoria.

---
