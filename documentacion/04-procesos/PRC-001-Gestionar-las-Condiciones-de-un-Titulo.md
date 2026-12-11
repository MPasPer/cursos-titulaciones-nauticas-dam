# PRC-001 — Gestionar las condiciones de un Titulo

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Gestionar las condiciones de un Titulo |
| **Identificador** | `PRC-001` |
| **Versión** | 1.3 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-21 |
| **Última revisión** | 2026-10-20 |
| **Descripción** | Define el proceso mediante el que se establecen, revisan y conservan las condiciones generales aplicables a la obtención de un Titulo. |
| **Documentos relacionados** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Titulo, condiciones de obtención, Requisito, Prerrequisito, TituloPractica, Examen, Normativa, vigencia, histórico funcional |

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

El propósito de `PRC-001` es describir el recorrido funcional mediante el que se definen, revisan y conservan las condiciones generales necesarias para la obtención de un Titulo.

Las condiciones generales pertenecen al Titulo y deberán mantenerse independientes de las Actas concretas que posteriormente se organicen para dicho Titulo.

El proceso deberá permitir que dichas condiciones expresen, cuando resulten aplicables, requisitos:

* académicos;
* formativos;
* prácticos;
* médicos;
* documentales;
* administrativos;
* económicos;
* y de evaluación.

`PRC-001` no describe el mantenimiento técnico de un registro `Titulo`.

Su finalidad es establecer y conservar el significado funcional de las condiciones que regulan su obtención.

---

## 2. Alcance

### 2.1. Incluido en el proceso

El proceso comprende, cuando corresponda:

* definición de las condiciones generales de obtención;
* identificación de los requisitos aplicables;
* establecimiento de prerrequisitos;
* definición de prácticas exigidas;
* determinación de si existe Examen;
* definición de las condiciones generales de evaluación;
* consideración de requisitos médicos;
* consideración de requisitos documentales;
* consideración de requisitos administrativos;
* consideración de requisitos económicos;
* aplicación de Normativa;
* consideración de vigencia y ámbito;
* revisión de las condiciones;
* evolución temporal de dichas condiciones;
* y conservación del histórico funcional.

El catálogo consolidado establece precisamente que `PRC-001` debe considerar condiciones de obtención, prerrequisitos, prácticas, Examen, estructura aplicable, Normativa, evolución e histórico.

---

### 2.2. Fuera del proceso

No pertenece directamente a `PRC-001`:

* crear un Acta;
* concretar las condiciones de un Acta determinada;
* incorporar un Alumno a un Acta;
* comprobar el cumplimiento individual de requisitos por un Alumno;
* acreditar documentalmente un requisito individual;
* reconocer antecedentes académicos;
* realizar una Practica;
* gestionar la participación en una convocatoria concreta de Examen;
* determinar la situación académica de un AlumnoActa;
* ni cerrar un Acta.

Estas responsabilidades corresponden a otros procesos del catálogo.

La creación técnica del catálogo y la ejecución de su carga inicial quedan fuera de este proceso. Tampoco corresponde a PRC-001 otorgar títulos, tarjetas o habilitaciones, resolver una convalidación individual ni presentar solicitudes ante Administraciones por el mero mantenimiento de condiciones.

---

### 2.3. Condición general y condición concreta

Deberán mantenerse diferenciados dos niveles:

**Condiciones generales del Titulo**

Definen qué puede resultar necesario para obtener el Titulo.

**Condiciones concretas de un Acta**

Determinan qué condiciones resultan aplicables en el contexto de un Acta determinada.

un Acta deberá poder derivar sus condiciones de las condiciones generales del Titulo junto con otras fuentes funcionales aplicables y conservar posteriormente el contexto bajo el que fue organizada.

Por tanto:

`PRC-001`

no deberá absorber:

`PRC-002 — Crear y preparar un Acta`.

---

## 3. Objetivo del proceso

El objetivo de `PRC-001` es:

**establecer un conjunto interpretable, válido y trazable de condiciones generales que permita determinar qué deberá cumplirse para obtener un Titulo y cómo deberán evolucionar dichas condiciones cuando cambien las fuentes que las regulan.**

El resultado deberá ser independiente de cualquier Alumno o Acta concreta.

Las condiciones podrán diferir entre Títulos.

No deberá suponerse que todos los Títulos:

* exijan los mismos requisitos;
* tengan los mismos prerrequisitos;
* requieran las mismas prácticas;
* necesiten Examen;
* ni compartan idénticas condiciones de obtención.

`RF-TIT-001` establece expresamente que no todos los Títulos deberán necesitar las mismas condiciones.

---

## 4. Inicio

`PRC-001` podrá iniciarse cuando resulte necesario:

* establecer por primera vez las condiciones de obtención de un Titulo;
* completar condiciones todavía no definidas;
* incorporar una nueva condición;
* revisar condiciones existentes;
* modificar una condición cuya evolución esté permitida;
* adaptar las condiciones a una modificación de la Normativa;
* adaptar las condiciones a cambios de vigencia o ámbito;
* o revisar otras fuentes funcionales que regulen la obtención del Titulo.

El inicio del proceso no implica que las condiciones anteriores deban eliminarse o sustituirse retroactivamente.

Cuando exista evolución temporal deberá conservarse información suficiente para interpretar correctamente los distintos contextos históricos.

---

## 5. Resultado

El resultado normal del proceso será:

**un conjunto de condiciones generales de obtención asociado al Titulo, suficientemente definido para poder utilizarse posteriormente al crear y preparar Actas y para determinar los requisitos aplicables a los recorridos académicos correspondientes.**

El resultado podrá incluir, según el Titulo:

* Requisitos;
* Prerrequisitos;
* TituloPractica;
* exigencia y estructura de Examen;
* requisitos médicos;
* requisitos documentales;
* condiciones administrativas;
* condiciones económicas;
* Normativa relacionada;
* vigencia;
* ámbito;
* y demás condiciones admitidas por el dominio.

El resultado deberá conservarse de forma que la evolución futura de las condiciones no modifique automáticamente las condiciones históricas ya fijadas para Actas anteriores. Esta separación temporal está establecida tanto por `RF-TIT-003` como por `RN-TIT-004`.

---

## 6. Participantes

### 6.1. Participante responsable

El proceso deberá ser iniciado o desarrollado por un participante con responsabilidad suficiente para definir o revisar las condiciones generales de un Titulo.

`PRC-001` no fija todavía un Rol técnico o un nombre concreto de Usuario responsable, ya que las fuentes activas utilizadas para este proceso no establecen en este punto un actor único obligatorio.

La autorización efectiva deberá determinarse mediante las reglas de seguridad aplicables.

---

### 6.2. Normativa como fuente de condiciones

La Normativa no constituye un participante humano del proceso.

Constituye una fuente funcional que puede determinar:

* condiciones;
* requisitos;
* mínimos;
* vigencia;
* ámbito;
* y evolución.

Las reglas derivadas de Normativa deberán respetar su ámbito y vigencia, y las decisiones organizativas no podrán rebajar requisitos mínimos obligatorios.

---

### 6.3. Procesos posteriores asociados

Aunque no sean participantes en sentido estricto, el resultado de `PRC-001` será utilizado posteriormente por otros recorridos, especialmente:

* creación y preparación de Actas;
* incorporación de Alumnos;
* reconocimiento de antecedentes;
* gestión de prácticas;
* gestión de Examen;
* determinación de situación académica;
* cambio de titulación;
* y acreditación de requisitos.

---

## 7. Información y conceptos implicados

### 7.1. Titulo

`Titulo` constituye el contexto principal del proceso.

Las condiciones generales deberán asociarse al Titulo con independencia de las Actas que posteriormente se organicen.

---

### 7.2. Requisito

Las condiciones de obtención podrán expresar diferentes requisitos.

Un Requisito describe qué condición debe resultar satisfecha cuando corresponda.

Su definición general no deberá confundirse con su cumplimiento individual por un Alumno.

---

### 7.3. Prerrequisito

Un Titulo podrá exigir la posesión previa de otro Titulo cuando sus condiciones así lo establezcan.

La existencia de dicho prerrequisito pertenece a las condiciones generales del Titulo.

Su cumplimiento por una Persona concreta deberá determinarse posteriormente dentro del contexto de su `AlumnoActa`; definición y acreditación individual constituyen responsabilidades distintas.

---

### 7.4. TituloPractica

`TituloPractica` representa la exigencia general de una Practica para un Titulo.

Deberá mantenerse diferenciada de:

* Practica como definición reutilizable;
* PlantillaPractica como previsión;
* ActaPractica como realización contextual;
* AlumnoActaPractica como participación y Resultado individual;
* y reconocimiento de antecedentes.

Una `TituloPractica` podrá conservar, cuando corresponda:

* obligatoriedad;
* condiciones;
* duración exigida;
* orden;
* Normativa relacionada;
* Fechas funcionales;
* condiciones de reconocimiento;
* equivalencias;
* observaciones;
* y demás información propia de la exigencia.

La existencia de `TituloPractica` no implica que la Practica haya sido realizada.

---

### 7.5. Examen

Un Examen solo deberá exigirse cuando forme parte de las condiciones aplicables al Titulo.

No deberá suponerse que todos los Títulos necesiten Examen.

Cuando exista Examen, su estructura deberá corresponder a las condiciones del Titulo y a la Normativa aplicable.

La estructura podrá utilizar:

* TituloExamenModulo;
* TituloExamenMateria;
* o ambos

cuando corresponda, sin imponer una estructura modular a un Examen que funcionalmente no la necesite.

---

### 7.6. Normativa

La Normativa podrá constituir una fuente de las condiciones generales del Titulo.

Deberán considerarse:

* disposición aplicable;
* vigencia;
* ámbito;
* condiciones obligatorias;
* y modificaciones posteriores.

Una modificación normativa no deberá reinterpretar automáticamente hechos históricos sometidos a una regulación anterior.

---

### 7.7. Fecha

Las Fechas podrán intervenir cuando sea necesario expresar:

* vigencia;
* comienzo de aplicación;
* finalización;
* transición;
* o cualquier otra temporalidad funcional relevante.

La temporalidad deberá utilizar el modelo general de Fecha cuando corresponda.

---

### 7.8. Histórico funcional

La evolución de las condiciones deberá conservarse sin reinterpretar automáticamente:

* Actas anteriores;
* participaciones anteriores;
* Resultados;
* ni otros hechos que deban continuar interpretándose conforme a las condiciones que resultaban aplicables en su momento.

---

## 8. Actividades principales

### 8.1. Identificar el Titulo

El proceso deberá comenzar sobre un Titulo determinado.

El Titulo deberá pertenecer al catálogo oficial de referencia. La preparación de sus condiciones iniciales se fundamenta en la autoridad competente y se prevé junto con el catálogo para la futura creación de la base de datos. Esta actividad no es el alta técnica ni la ejecución de una carga inicial, y no exige que cada Empresa cree manualmente los títulos oficiales.

Deberá conocerse qué Titulo constituye el objeto de definición o revisión.

---

### 8.2. Determinar las fuentes aplicables

Deberán identificarse las fuentes oficiales responsables de la identidad, atribuciones y condiciones de obtención del Titulo, junto con su vigencia y ámbito. IFNT-FAVM sirve de inventario y evidencia de contraste; no sustituye a la autoridad ni permite dar por cerrado un formulario o supuesto todavía pendiente. Las condiciones de convocatoria/procedimiento se conservan en su contexto; la elección de oferta y condiciones comerciales de Empresa no altera la definición oficial.

Los mecanismos de adaptación funcional que puedan intervenir posteriormente no deberán permitir modificar condiciones que sean obligatorias o invariables.

En particular, ninguna Configuracion ni decisión organizativa posterior podrá:

* reducir requisitos mínimos obligatorios;
* eliminar obligaciones;
* convertir requisitos obligatorios en opcionales;
* ni modificar aspectos cuya variación no esté permitida por las reglas de negocio o por la Normativa aplicable.

---

### 8.3. Determinar las categorías de condiciones necesarias

Para el Titulo deberán determinarse las categorías de condiciones que realmente resulten aplicables.

Podrán ser:

* académicas;
* formativas;
* prácticas;
* médicas;
* documentales;
* administrativas;
* económicas;
* de evaluación.

No deberán crearse condiciones artificiales para categorías que no sean necesarias.

---

### 8.4. Definir los requisitos generales

Deberán establecerse los requisitos generales necesarios para obtener el Titulo.

Cada requisito deberá expresar suficientemente:

* qué se exige;
* cuándo resulta aplicable;
* y las condiciones necesarias para poder interpretarlo posteriormente.

No corresponde a este proceso determinar si un Alumno concreto ya lo cumple.

---

### 8.5. Definir los prerrequisitos

Cuando corresponda, deberán establecerse los prerrequisitos exigidos por el Titulo.

Podrá incluirse como prerrequisito la posesión previa de otro Titulo cuando así lo determinen las condiciones aplicables.

---

### 8.6. Definir las prácticas exigidas

Cuando un Titulo requiera prácticas, deberá determinarse qué Practica se exige mediante `TituloPractica`.

Una misma Practica podrá ser exigida por distintos Títulos con condiciones diferentes.

Deberán poder determinarse las características propias de la exigencia sin confundirlas con una realización concreta.

---

### 8.7. Determinar la exigencia de Examen

Deberá determinarse si el Titulo exige Examen.

Si no lo exige, no deberá introducirse artificialmente un recorrido de evaluación mediante Examen.

Si lo exige, deberán definirse las condiciones generales necesarias para interpretar posteriormente su estructura y evaluación.

---

### 8.8. Definir la estructura general del Examen

Cuando resulte necesaria una estructura detallada, podrán determinarse:

* módulos;
* materias;
* o materias directamente relacionadas con el Examen del Titulo.

No deberá imponerse una estructura modular cuando no resulte funcionalmente necesaria.

---

### 8.9. Incorporar las demás condiciones aplicables

Deberán incorporarse, cuando correspondan:

* requisitos médicos;
* requisitos documentales;
* condiciones administrativas;
* condiciones económicas;
* tasas oficiales;
* u otras condiciones admitidas.

---

### 8.10. Comprobar coherencia del conjunto

Antes de considerar definidas las condiciones deberá comprobarse que:

* no existan contradicciones internas;
* los prerrequisitos pertenezcan al Titulo correspondiente;
* las prácticas exigidas estén correctamente contextualizadas;
* la exigencia de Examen sea coherente;
* las condiciones respeten la Normativa;
* y no se rebajen requisitos mínimos obligatorios.

---

### 8.11. Determinar vigencia y ámbito

Cuando las condiciones dependan temporalmente o de un ámbito concreto deberán poder determinarse, cuando corresponda:

* comienzo de vigencia;
* finalización;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y demás circunstancias necesarias para determinar cuándo y dónde resultan aplicables.

Los hechos temporales con significado funcional deberán representarse mediante `Fecha` conforme al mecanismo temporal general del dominio.

---

### 8.12. Consolidar las condiciones

Una vez comprobado el conjunto, las condiciones deberán quedar disponibles como condiciones generales del Titulo.

Este resultado podrá utilizarse posteriormente al crear y preparar un Acta.

---

### 8.13. Revisar condiciones existentes

Cuando se produzca un cambio relevante deberán revisarse las condiciones existentes.

El cambio de las características oficiales deberá estar establecido por la autoridad competente y justificado por su fuente. La corrección de una omisión o transcripción se realiza para ajustar el catálogo a esa fuente, sin presentarla como una nueva obligación decidida por la Empresa. Cambiar oferta o preparación comercial no constituye por sí mismo modificación oficial del Titulo.

La revisión deberá determinar:

* qué cambia;
* por qué cambia;
* desde cuándo;
* en qué ámbito;
* y qué contextos deben continuar interpretándose conforme a las condiciones anteriores.

---

### 8.14. Conservar la evolución

Los cambios deberán conservar la trazabilidad necesaria para conocer:

* condiciones anteriores;
* condiciones posteriores;
* fuente del cambio;
* vigencia;
* ámbito;
* y relación con contextos históricos.

Las condiciones históricas ya fijadas para Actas anteriores no deberán modificarse automáticamente.

---

## 9. Decisiones y condiciones

### 9.1. ¿Qué condiciones necesita el Titulo?

El proceso deberá determinar qué categorías de condiciones resultan realmente aplicables.

No existe un conjunto obligatorio idéntico para todos los Títulos.

---

### 9.2. ¿Existe algún prerrequisito?

Cuando exista deberá formar parte de las condiciones generales.

Cuando no exista, el proceso continuará sin crear un prerrequisito artificial.

---

### 9.3. ¿Se exige alguna Practica?

Si se exige, deberá definirse mediante `TituloPractica`.

La exigencia no implica realización.

---

### 9.4. ¿Se exige Examen?

Solo deberá existir como exigencia cuando forme parte de las condiciones de obtención del Titulo.

---

### 9.5. ¿El Examen necesita estructura detallada?

Cuando corresponda podrá utilizar módulos, materias o ambos.

La estructura deberá responder a las condiciones reales y no a una imposición del modelo.

---

### 9.6. ¿La condición procede de Normativa?

Cuando proceda de Normativa deberán respetarse:

* vigencia;
* ámbito;
* mínimos;
* y demás condiciones establecidas por la disposición aplicable.

---

### 9.7. ¿La condición puede variar?

Solo podrán modificarse los aspectos cuya variación esté permitida.

Los requisitos mínimos obligatorios no deberán rebajarse mediante:

* Configuracion;
* decisiones organizativas;
* Plantillas;
* u otros mecanismos de adaptación.

---

### 9.8. ¿El cambio afecta a contextos históricos?

Un cambio posterior no deberá modificar automáticamente las condiciones históricas ya fijadas para Actas anteriores.

Deberá conservarse la interpretación correspondiente al momento aplicable.

---

## 10. Excepciones

### 10.1. Condiciones insuficientemente determinadas

Si no puede determinarse de forma suficiente qué condiciones regulan la obtención del Titulo, el proceso no deberá considerar consolidado el conjunto.

---

### 10.2. Contradicción con Normativa

Una condición que contradiga una obligación normativa aplicable no deberá consolidarse como condición válida.

---

### 10.3. Reducción de un mínimo obligatorio

No deberá admitirse una modificación que:

* reduzca;
* elimine;
* o convierta en opcional

un requisito mínimo obligatorio.

---

### 10.4. Vigencia o ámbito indeterminados

Cuando la aplicación de una condición dependa de vigencia o ámbito y estos no puedan determinarse suficientemente, no deberá aplicarse la condición fuera del contexto que pueda justificarse.

---

### 10.5. Modificación retroactiva improcedente

Una nueva versión de las condiciones no deberá modificar automáticamente:

* Actas anteriores;
* condiciones históricas;
* ni hechos que deban continuar interpretándose conforme a un contexto anterior.

---

### 10.6. Prerrequisito no aplicable

No deberá exigirse un Titulo previo únicamente porque exista una relación posible entre titulaciones.

El prerrequisito deberá estar expresamente establecido como parte de las condiciones de obtención.

---

### 10.7. Examen no exigido

No deberá exigirse Examen cuando no forme parte de las condiciones aplicables al Titulo.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos principales

`PRC-001` se apoya principalmente en:

| Requisito | Función dentro del proceso |
| -------------- | ------------------------------------------------------------- |
| `RF-TIT-001` | Definir las condiciones generales de obtención de un Titulo |
| `RF-TIT-002` | Definir prerrequisitos para la obtención de un Titulo |
| `RF-TIT-003` | Mantener la evolución de las condiciones de un Titulo |

`RF-TIT-001` establece la independencia entre las condiciones generales del Titulo y las Actas concretas, así como las categorías de requisitos que podrán expresarse.

`RF-TIT-002` establece la capacidad de definir prerrequisitos, incluida la posible posesión previa de otro Titulo.

`RF-TIT-003` establece la evolución de las condiciones conforme a Normativa, vigencia y ámbito, preservando las condiciones históricas.

---

### 11.2. Requisitos complementarios directos

Además de los requisitos principales del área `TIT`, `PRC-001` se relaciona directamente con requisitos pertenecientes a otras áreas funcionales:

| Requisito | Función dentro del proceso |
| -------------- | ------------------------------------------------------------------------------------------------- |
| `RF-PRA-001` | Determinar las prácticas exigidas para el Titulo mediante `TituloPractica` |
| `RF-PRA-008` | Conservar la composición interna exigible de una Practica cuando resulte relevante |
| `RF-FOR-001` | Determinar la formación teórica aplicable al Titulo sin confundirla con el Examen |
| `RF-EVA-001` | Determinar si la obtención del Titulo exige Examen |
| `RF-EVA-002` | Definir la estructura aplicable al Examen cuando corresponda |
| `RF-NOR-001` | Determinar la Normativa aplicable conforme a su vigencia y ámbito |
| `RF-NOR-002` | Conservar el contexto normativo histórico de las condiciones |
| `RF-NOR-004` | Impedir que los mecanismos de adaptación rebajen obligaciones o mínimos normativos |
| `RF-CAL-001` | Representar mediante `Fecha` los hechos temporales funcionales relacionados con las condiciones |
| `RF-AUD-001` | Conservar el significado histórico de las condiciones independientemente de Auditoria |

Estos requisitos desarrollan responsabilidades especializadas que intervienen directamente en la definición, interpretación y evolución de las condiciones generales del Titulo.

No sustituyen a los requisitos `RF-TIT-*`, sino que completan su aplicación en ámbitos especializados.

---

### 11.3. Requisitos relacionados indirectamente

Otros requisitos podrán intervenir posteriormente cuando las condiciones definidas mediante `PRC-001` sean utilizadas en contextos concretos.

Entre ellos podrán encontrarse requisitos relacionados con:

* cumplimiento individual;
* acreditación documental;
* reconocimiento de antecedentes;
* realización de prácticas;
* Resultados académicos;
* convocatorias;
* economía;
* Configuracion;
* seguridad;
* planificación;
* Auditoria;
* y demás capacidades transversales.

No deberán incorporarse como requisitos directos de `PRC-001` aquellos que correspondan principalmente a:

* cumplimiento individual de un requisito por un `AlumnoActa`;
* acreditación de dicho cumplimiento;
* realización concreta de una Practica;
* satisfacción individual de una `TituloPractica`;
* reconocimiento de antecedentes;
* participación en convocatorias;
* Resultados académicos;
* materialización de obligaciones económicas;
* resolución de Configuracion de una Empresa;
* comprobación de autorización;
* ni registro técnico de Auditoria.

Estas responsabilidades pertenecen a procesos o mecanismos posteriores que utilizan las condiciones generales definidas mediante `PRC-001`.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas principales

Las reglas principales de `PRC-001` son:

| Regla | Función dentro del proceso |
| -------------- | -------------------------------------------------------------------------- |
| `RN-TIT-001` | Mantener la definición del Titulo independiente de las Actas |
| `RN-TIT-002` | Determinar qué clases de condiciones pueden formar parte de su obtención |
| `RN-TIT-003` | Permitir prerrequisitos entre Títulos |
| `RN-TIT-004` | Regular la evolución temporal de las condiciones |

`RN-TIT-001` y `RN-TIT-002` establecen el núcleo conceptual del proceso.

`RN-TIT-003` establece el tratamiento de prerrequisitos entre Títulos.

`RN-TIT-004` obliga a respetar vigencia, ámbito e histórico durante la evolución.

---

### 12.2. Reglas complementarias directas

Además de las reglas principales del área `TIT`, intervienen directamente las siguientes reglas pertenecientes a otras áreas del dominio:

| Regla | Función dentro del proceso |
| -------------- | --------------------------------------------------------------------------------------------- |
| `RN-PRA-001` | Exigir una Practica mediante `TituloPractica` cuando corresponda |
| `RN-PRA-002` | Impedir que la mera existencia de una Practica implique su exigencia para todos los Títulos |
| `RN-PRA-009` | Diferenciar una Practica reglamentaria de su composición interna cuando proceda |
| `RN-FOR-001` | Diferenciar temario, formación impartida y Examen |
| `RN-FOR-002` | Determinar la naturaleza de la exigencia teórica según el contexto |
| `RN-FOR-006` | Mantener separado el contenido docente de la estructura evaluable del Examen |
| `RN-EVA-001` | Exigir Examen únicamente cuando forme parte de las condiciones del Titulo |
| `RN-EVA-002` | Determinar la estructura del Examen conforme al Titulo y la Normativa |
| `RN-NOR-001` | Identificar la Normativa aplicable |
| `RN-NOR-002` | Aplicar la Normativa conforme a su vigencia y ámbito |
| `RN-NOR-003` | Conservar la referencia normativa que justifica una condición |
| `RN-NOR-004` | Impedir la reinterpretación retroactiva automática por cambios normativos |
| `RN-NOR-006` | Impedir la reducción o eliminación de requisitos mínimos obligatorios |
| `RN-CAL-001` | Conservar las Fechas con significado funcional |
| `RN-CAL-002` | Diferenciar las Fechas funcionales de las marcas temporales técnicas |
| `RN-AUD-001` | Conservar el significado histórico de las condiciones |
| `RN-AUD-002` | Mantener el histórico funcional independientemente de Auditoria |

Estas reglas desarrollan restricciones especializadas que intervienen directamente en la definición, interpretación, vigencia y evolución de las condiciones generales del Titulo.

No sustituyen a `RN-TIT-*`.

Complementan dichas reglas cuando el proceso utiliza prácticas, Examen, Normativa, Fechas o histórico funcional.

---

### 12.3. Reglas relacionadas indirectamente

Otras reglas de negocio podrán resultar aplicables cuando las condiciones generales definidas mediante `PRC-001` sean utilizadas posteriormente en contextos concretos.

No deberán incorporarse como reglas directas de este proceso aquellas cuyo objeto principal sea:

* realización individual de una Practica;
* satisfacción individual de una `TituloPractica`;
* reconocimiento de antecedentes;
* cumplimiento individual de requisitos;
* Resultado académico;
* participación en una convocatoria;
* condiciones concretas de un Acta;
* establecimiento posterior de condiciones adicionales por Empresa o Centro;
* materialización de obligaciones económicas;
* acreditación documental individual;
* resolución de Configuracion;
* autorización;
* ni registro técnico de Auditoria.

Estas reglas podrán condicionar procesos posteriores sin formar parte del núcleo funcional de `PRC-001`.

---

## 13. Procesos relacionados

### 13.1. PRC-002 — Crear y preparar un Acta

Es el principal elemento asociado de las condiciones generales establecidas por `PRC-001`.

`PRC-002` deberá determinar posteriormente las condiciones concretas aplicables a un Acta sin redefinir independientemente el significado general del Titulo.

---

### 13.2. PRC-003 — Incorporar un Alumno a un Acta

La incorporación deberá poder comprobar las condiciones que resulten aplicables al nuevo `AlumnoActa`.

---

### 13.3. PRC-004 — Gestionar la realización de una Practica

Utilizará las exigencias generales representadas mediante `TituloPractica`.

`PRC-001` determina qué Practica se exige.

`PRC-004` gestiona su realización concreta.

---

### 13.4. PRC-005 — Reconocer antecedentes académicos

Podrá determinar si un antecedente previo satisface una condición definida para el Titulo.

La existencia de una `TituloPractica` y el antecedente utilizado para satisfacerla son hechos conceptualmente diferentes.

---

### 13.5. PRC-006 — Gestionar la participación en una convocatoria de Examen

Dependerá de que el Examen forme parte de las condiciones aplicables al Titulo.

---

### 13.6. PRC-007 — Determinar la situación académica de un AlumnoActa

Utilizará las condiciones aplicables para determinar la situación académica individual.

---

### 13.7. PRC-009 — Gestionar un cambio de titulación

Un cambio de Titulo obligará a considerar las condiciones del nuevo Titulo y a reevaluar qué antecedentes pueden satisfacerlas.

---

### 13.8. PRC-013 — Acreditar un requisito mediante evidencia

Podrá utilizarse cuando una condición requiera evidencia para acreditar su cumplimiento individual.

La definición general del requisito pertenece a `PRC-001`.

Su acreditación individual pertenece a `PRC-013`.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio de conservación

La evolución de las condiciones generales deberá conservar suficiente información para conocer:

* qué condición existía;
* durante qué periodo resultaba aplicable;
* en qué ámbito;
* qué fuente la justificaba;
* qué cambio se produjo;
* y qué contextos continuaron sujetos a la condición anterior.

La información funcional necesaria para reconstruir dicho significado deberá conservarse independientemente de la existencia de registros de Auditoria.

---

### 14.2. Actas históricas

Una modificación posterior del Titulo o de sus condiciones no deberá modificar automáticamente el significado histórico de un Acta anterior.

`RF-TIT-003` exige expresamente preservar las condiciones históricas ya fijadas para Actas anteriores.

---

### 14.3. Normativa histórica

Una modificación posterior de una disposición normativa no deberá alterar automáticamente hechos históricos ni condiciones que deban interpretarse conforme a una normativa anterior.

---

### 14.4. Auditoria

Las actuaciones relevantes sobre las condiciones podrán quedar sujetas a los mecanismos generales de Auditoria cuando así lo determinen las reglas aplicables.

La Auditoria podrá permitir conocer:

* qué actuación se realizó;
* cuándo;
* sobre qué elemento;
* su origen;
* y el Usuario actor cuando exista.

Sin embargo:

**Auditoria no sustituye histórico funcional.**

La información necesaria para interpretar qué condiciones eran aplicables en un momento determinado deberá conservarse mediante los propios hechos, valores o referencias funcionales necesarios, con independencia de los registros de Auditoria.

`PRC-001` no determina:

* tablas;
* registros técnicos;
* servicios;
* eventos;
* ni mecanismos de persistencia

mediante los que dicha Auditoria será implementada.

---

## 15. Resultado consolidado del proceso

`PRC-001` puede representarse funcionalmente mediante el siguiente recorrido:

`identificar Titulo`

→

`determinar fuentes aplicables`

→

`identificar condiciones necesarias`

→

`definir requisitos generales`

→

`definir prerrequisitos cuando correspondan`

→

`definir TituloPractica cuando corresponda`

→

`determinar exigencia y estructura de Examen cuando corresponda`

→

`incorporar demás condiciones aplicables`

→

`comprobar coherencia y mínimos obligatorios`

→

`determinar vigencia y ámbito`

→

`consolidar condiciones generales`

→

`conservar evolución e histórico funcional`

El resultado constituye:

**las condiciones generales del Titulo.**

No constituye todavía:

* las condiciones concretas de un Acta;
* el cumplimiento individual de un Alumno;
* una realización de Practica;
* una participación en Examen;
* una acreditación;
* ni un Resultado académico.

---

## 16. Referencias

**Contraste del catálogo oficial:** IFNT-FAVM §§7.1–7.27 (fuente referenciada: `../00-gobierno/Inventario-Fuentes-Normativas-Territoriales-FAVM.md`), como inventario de evidencia y pendientes. La responsabilidad funcional permanece en DOM/RN/RF y en el proceso; las fichas normativas no generan por sí solas una realización, acreditación o expedición individual.

### 16.1. Documento marco

* `PRC-000 — Procesos del dominio`.

---

### 16.2. Dominio

* `DOM-001 — Glosario del dominio`.
* `DOM-002 — Reglas de negocio del dominio`.
* `DOM-003 — Modelo conceptual del dominio`.

---

### 16.3. Requisitos funcionales

* `RF-000 — Marco y catálogo de requisitos funcionales`.
* `RF-TIT-001 — Definir las condiciones generales de obtención de un Titulo`.
* `RF-TIT-002 — Definir prerrequisitos para la obtención de un Titulo`.
* `RF-TIT-003 — Mantener la evolución de las condiciones de un Titulo`.
* `RF-PRA-001 — Definir las prácticas exigidas para un Titulo mediante TituloPractica`.
* `RF-EVA-001 — Determinar si un Titulo exige Examen`.
* `RF-EVA-002 — Definir la estructura aplicable a un Examen`.
* `RF-NOR-001 — Determinar la Normativa aplicable`.
* `RF-NOR-002 — Conservar el contexto normativo histórico`.
* `RF-NOR-004 — Respetar los límites normativos de adaptación`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.

---

### 16.4. Reglas de negocio

#### 16.4.1. Reglas principales

* `RN-TIT-001 — Definición del Título independiente de las Actas`.
* `RN-TIT-002 — Condiciones de obtención asociadas al Título`.
* `RN-TIT-003 — Prerrequisitos entre Títulos`.
* `RN-TIT-004 — Evolución de las condiciones de un Título`.

#### 16.4.2. Reglas complementarias directas

* `RN-PRA-001 — Prácticas exigidas mediante TituloPractica`.
* `RN-PRA-002 — Practica no implica exigencia para todos los Títulos`.
* `RN-EVA-001 — Examen exigido únicamente cuando corresponda`.
* `RN-EVA-002 — Estructura del Examen`.
* `RN-NOR-001 — Identificación de la Normativa aplicable`.
* `RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito`.
* `RN-NOR-003 — Conservación de la referencia normativa`.
* `RN-NOR-004 — No retroactividad automática de cambios normativos`.
* `RN-NOR-006 — Respeto de requisitos mínimos obligatorios`.
* `RN-CAL-001 — Conservación de Fechas funcionales`.
* `RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica`.
* `RN-AUD-001 — Conservación del histórico funcional`.
* `RN-AUD-002 — Histórico funcional independiente de Auditoria`.

---


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.

**Revisión compatible 2026-10-20 (§26.289):** PRC-001 **1.3 — Consolidado**, tras revisión global del alcance modificado en §§2.2/8.1/8.2/8.13/16. Conserva objetivo, participantes, categorías, decisiones, resultados e histórico; distingue definición inicial de condiciones frente a alta/carga técnica. Contrastados PRC-000 §§5/8/9.2, DOM-003 §6.1, RN-TIT-001/004 y RF-TIT-001/003, fronteras de CU-019 §§2–4 y fuentes IFNT. Revisados propósito, fronteras, trazabilidad, referencias nuevas, terminología y estado. Ampliación menor compatible conforme a NOM-001 §14.5 y ARQ-000 §21.18, sin descenso automático de estado ni nueva primera consolidación. No se requiere modificar el flujo UML por esta precisión de fuentes.
