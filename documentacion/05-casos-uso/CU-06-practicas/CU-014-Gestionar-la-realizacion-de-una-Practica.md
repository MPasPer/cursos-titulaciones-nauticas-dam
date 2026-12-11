# CU-014 — Gestionar la realización de una Practica

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-014 — Gestionar la realización de una Practica |
| **Identificador** | `CU-014` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-25 |
| **Última revisión** | 2026-09-27 |
| **Descripción** | Permite al Gestor gestionar una realización concreta de Practica dentro del contexto de un Acta, conservando sus condiciones, Instructor o Instructores cuando correspondan, ubicación, recursos, Fechas, participaciones individuales de los `AlumnoActa`, Resultados y efectos aplicables. |
| **Documentos relacionados** | `CU-000` · `PRC-004` · `PRC-005` · `PRC-010` · `PRC-011` · `PRC-012` · `PRC-013` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `CU-000` · `PRC-004` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Practica, ActaPractica, AlumnoActaPractica, AlumnoActa, Instructor, ActaPracticaInstructor, LugarPractica, Centro, Buque, recursos, Resultado, realización |

---

## Índice

1. [Propósito](#1-propósito)
2. [Identificación funcional](#2-identificación-funcional)
3. [Alcance](#3-alcance)
4. [Actores](#4-actores)
5. [Disparador](#5-disparador)
6. [Precondiciones](#6-precondiciones)
7. [Flujo principal](#7-flujo-principal)
8. [Flujos alternativos](#8-flujos-alternativos)
9. [Excepciones](#9-excepciones)
10. [Postcondiciones](#10-postcondiciones)
11. [Reglas de negocio relacionadas](#11-reglas-de-negocio-relacionadas)
12. [Requisitos funcionales relacionados](#12-requisitos-funcionales-relacionados)
13. [Procesos relacionados](#13-procesos-relacionados)
14. [Auditoría](#14-auditoría)
15. [Notificaciones y comunicaciones](#15-notificaciones-y-comunicaciones)
16. [Conceptos del dominio implicados](#16-conceptos-del-dominio-implicados)
17. [Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
18. [Correspondencia UML canónica](#18-correspondencia-uml-canónica)
19. [Criterios de aceptación](#19-criterios-de-aceptación)
20. [Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)

---

## 1. Propósito

El propósito de `CU-014` es permitir al `Gestor` gestionar en el Sistema una realización concreta de `Practica` dentro del contexto de un `Acta`, conservando suficientemente qué actividad se realiza, quién la imparte cuando corresponda, qué `AlumnoActa` participan, dónde y cuándo se produce, qué recursos intervienen y qué Resultado o efectos funcionales se derivan.

El caso deberá mantener diferenciados:

* `Practica`, como definición funcional reutilizable;
* `TituloPractica`, como exigencia de una Practica para un Titulo cuando corresponda;
* `ActaPractica`, como realización concreta;
* `ActaPracticaInstructor`, como participación contextual de uno o varios Instructores;
* `AlumnoActaPractica`, como participación y Resultado individual de cada `AlumnoActa`;
* planificación, asignación de recursos y realización efectiva;
* realización efectiva y reconocimiento de antecedentes;
* Resultado de la participación y satisfacción de `TituloPractica`;
* y hecho material ocurrido, validez funcional y efectos posteriores.

`CU-014` no convierte al Instructor ni al Alumno en actores UML por el mero hecho de impartir o recibir la Practica. En la arquitectura funcional actual ambos participan en el dominio, mientras el `Gestor` realiza la interacción con el Sistema.

---

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| **Grupo funcional** | `CU-06-practicas` |
| **Actor principal** | `Gestor` |
| **Actores secundarios** | Ninguno en el modelo de interacción actual |
| **Proceso principal** | `PRC-004 — Gestionar la realización de una Practica` |
| **Requisitos directos estructurales** | `RF-PRA-002` · `RF-PRA-003` · `RF-PRA-004` · `RF-PRA-005` · `RF-CAL-001` · `RF-AUD-001` |
| **Requisitos directos condicionados** | `RF-PRA-008` · `RF-PRA-009` · `RF-PRA-010` · `RF-INS-001` · `RF-INS-002` · `RF-EVA-003` · `RF-NOR-003` · `RF-AUD-004` |
| **Reglas relacionadas** | Se desarrollarán y contrastarán en §11 con `DOM-002` vigente |

`CU-014` constituye un objetivo funcional autónomo porque permite al `Gestor` gestionar y conservar una realización efectiva de Practica y sus participaciones, sin reducirse a una operación CRUD ni duplicar los procesos especializados que pueden intervenir alrededor de ella.

---

## 3. Alcance

### 3.1. Incluye

`CU-014` incluye, cuando resulte aplicable:

* identificar el `Acta` y la `Practica`;
* determinar el `TituloPractica` cuando la realización pretenda satisfacer una exigencia del Titulo;
* identificar o constituir el `ActaPractica` correspondiente sin duplicar una realización existente;
* determinar las condiciones aplicables y su momento de exigibilidad;
* identificar uno o varios Instructores cuando la Practica los requiera;
* comprobar la capacitación, vigencia y alcance aplicables al Instructor;
* conservar la participación contextual del Instructor mediante `ActaPracticaInstructor`;
* determinar la referencia de ubicación mediante el Centro aplicable al Acta o, cuando sea necesario, un `LugarPractica` específico;
* conservar, cuando exista diferencia funcional, lugar previsto, asignado o comunicado y lugar efectivamente utilizado sin reescribir el histórico;
* determinar Buque y otros recursos que intervienen;
* identificar necesidades logísticas relacionadas;
* determinar las Fechas funcionales;
* identificar los `AlumnoActa` participantes y reevaluar las condiciones individuales exigibles en el momento correspondiente;
* registrar las participaciones efectivas mediante `AlumnoActaPractica`;
* registrar Resultado cuando corresponda;
* determinar si una participación válida puede satisfacer un `TituloPractica`;
* conservar incidencias, diferencias y hechos materiales relevantes;
* consolidar la realización con los efectos que realmente correspondan;
* y conservar el histórico funcional necesario para su interpretación posterior.

### 3.2. No incluye

`CU-014` no asume como objetivo propio:

* definir las condiciones generales de un Titulo;
* crear o preparar completamente un Acta;
* incorporar inicialmente un Alumno al Acta;
* reconocer antecedentes académicos;
* trasladar un Alumno entre Actas;
* cambiar de titulación;
* planificar o reprogramar de forma general una actividad;
* gestionar de forma general la asignación de recursos;
* gestionar completamente un Desplazamiento;
* acreditar de forma especializada un requisito mediante evidencia;
* gestionar completamente comunicaciones;
* gestionar obligaciones económicas o Pagos;
* mantener Configuracion o seguridad;
* participar en una convocatoria de Examen;
* determinar la situación académica final completa;
* emitir un Titulo;
* ni cerrar el Acta.

Cuando alguno de estos ámbitos resulte necesario, `CU-014` utilizará o conservará su Resultado sin absorber su responsabilidad funcional.

### 3.3. Fronteras funcionales relevantes

La existencia de planificación, una Fecha prevista, una asignación de recursos o un `EventoCalendario` no demuestra que la Practica se haya realizado.

La existencia de `AlumnoActaPractica` demuestra una participación conservada en una realización concreta, pero no implica automáticamente Resultado favorable ni satisfacción de cualquier `TituloPractica`.

Una Practica realizada anteriormente y reutilizada como antecedente deberá tratarse mediante reconocimiento cuando corresponda; no se creará una realización ficticia.

La existencia de Instructor, Centro, LugarPractica, Buque, Vehiculo, Remolque u otros recursos no transfiere a `CU-014` la responsabilidad general de gestionar dichos conceptos.

---

## 4. Actores

### 4.1. Actor principal — Gestor

`Gestor` es el actor funcional externo que inicia y desarrolla la interacción necesaria para gestionar la realización de la Practica en el Sistema.

Podrá actuar a partir de información, instrucciones, comunicaciones o hechos procedentes de Instructor, Alumno, Centro, organización u otros participantes del dominio, sin que dichos participantes se conviertan por ello en actores UML.

La interacción del `Gestor` se realizará mediante la identidad `Usuario` que corresponda. La autorización efectiva para acceder o actuar sobre la funcionalidad protegida deberá derivarse de los `UsuarioRol` válidos y de los `Permiso` asociados a sus `Rol` mediante `PermisoRol`, dentro del ámbito, vigencia, Estado y demás condiciones de seguridad aplicables.

La Empresa constituye el contexto organizativo bajo cuyo paraguas se definen y administran los Roles y Permisos aplicables. Esta autorización deberá mantenerse diferenciada tanto de la identidad funcional del actor `Gestor` como de la validez funcional de la realización. Una misma Persona podrá actuar como `Gestor` y, mediante el UsuarioRol y los Permisos que correspondan, disponer también de capacidades propias del `Administrador del Sistema`, sin confundir ambos contextos funcionales.

### 4.2. Instructor

`Instructor` no constituye actor UML de `CU-014` en el modelo actual porque no interactúa directamente con el Sistema.

Cuando corresponda, constituye un participante funcional de la realización. Su intervención deberá poder conservarse mediante `ActaPracticaInstructor`, incluyendo la función, responsabilidad, duración, participación efectiva u otra información contextual aplicable.

Una misma `ActaPractica` podrá disponer de uno o varios Instructores cuando el contexto lo permita o exija.

### 4.3. Alumno y AlumnoActa

`Alumno` tampoco constituye actor UML de `CU-014` en el modelo actual.

La participación académica deberá contextualizarse mediante `AlumnoActa` y registrarse, cuando sea efectiva, mediante `AlumnoActaPractica`.

Un `AlumnoActa` podrá no participar en la realización inicialmente prevista y realizar posteriormente la misma Practica en otra `ActaPractica` cuando continúe siendo aplicable y esté permitido.

### 4.4. Evolución futura de actores

Una implantación futura podrá permitir interacción directa de Instructor, Alumno u otros participantes con el Sistema.

Esa evolución deberá revisarse cuando exista una necesidad real. No se anticiparán actores UML, asociaciones ni flujos que no existan en la arquitectura funcional actual.

---

## 5. Disparador

`CU-014` se inicia cuando el `Gestor` necesita gestionar en el Sistema una realización concreta de Practica dentro del contexto de un Acta.

La necesidad podrá proceder de una realización prevista, de la preparación inmediata de una actividad, de hechos producidos durante su ejecución o de la necesidad de conservar correctamente una realización ya producida.

La mera existencia de `TituloPractica`, de una planificación previa o de recursos asignados no constituye por sí sola una realización efectiva.

---

## 6. Precondiciones

Para iniciar `CU-014` deberá cumplirse suficientemente:

1. existe un `Gestor` que actúa mediante un `Usuario` autenticado y cuya autorización efectiva para la operación se deriva de los `UsuarioRol`, `Rol`, `PermisoRol` y `Permiso` válidamente aplicables en el contexto de la Empresa;
2. puede identificarse el `Acta` al que pertenece o con el que se relaciona la realización;
3. puede determinarse la `Practica` que se pretende gestionar;
4. existe información suficiente para comenzar a determinar las condiciones aplicables.

Cuando se gestione una participación individual deberá poder determinarse durante el recorrido el `AlumnoActa` correspondiente.

Cuando la realización pretenda satisfacer una exigencia académica deberá poder identificarse el `TituloPractica` aplicable antes de atribuir dicho efecto.

No se exige como precondición que estén ya determinados Instructor, LugarPractica específico, recursos, Fechas efectivas, participantes individuales, Resultado o Desplazamiento, porque su determinación puede formar parte del propio caso.

---

## 7. Flujo principal

1. El `Gestor` solicita gestionar una realización concreta de Practica.
2. El Sistema identifica el `Acta`, la `Practica` y el contexto funcional correspondiente.
3. Cuando la realización pretenda satisfacer una condición del Titulo, el Sistema determina el `TituloPractica` aplicable.
4. El Sistema comprueba si ya existe un `ActaPractica` que represente la misma realización y lo reutiliza cuando corresponda; en otro caso permite constituir la realización concreta.
5. El Sistema determina las condiciones aplicables a la preparación, participación, realización, validación y efectos posteriores, incluyendo su sujeto y momento de exigibilidad.
6. Cuando la Practica requiera Instructor, el `Gestor` identifica uno o varios Instructores participantes y el Sistema comprueba las condiciones y capacitaciones exigibles.
7. El Sistema conserva la intervención contextual de los Instructores que corresponda.
8. El Sistema determina la ubicación aplicable. Utiliza como referencia ordinaria el Centro del Acta cuando sea suficiente y gestiona un `LugarPractica` específico únicamente cuando la realización lo requiera.
9. Cuando proceda, el `Gestor` identifica Buque y demás recursos que intervienen y el Sistema comprueba las condiciones relevantes para la realización.
10. El Sistema identifica las necesidades logísticas relacionadas. Cuando sea necesario un Desplazamiento u otra gestión especializada, mantiene la relación funcional con el proceso correspondiente sin absorberlo.
11. El `Gestor` determina o confirma las Fechas funcionales necesarias, diferenciando previsión y realización efectiva.
12. Para cada participación individual, el `Gestor` identifica el `AlumnoActa` correspondiente.
13. El Sistema reevalúa las condiciones individuales que resulten exigibles en el momento de la realización.
14. Cuando exista participación efectiva, el Sistema registra `AlumnoActaPractica` relacionado con el `ActaPractica` correcto.
15. Cuando la Practica sea evaluable o el Resultado resulte necesario, el `Gestor` aporta o confirma la información correspondiente y el Sistema conserva el Resultado en la participación individual adecuada.
16. Cuando la realización pretenda satisfacer un `TituloPractica`, el Sistema determina si la participación y sus condiciones permiten atribuir dicho efecto.
17. El Sistema comprueba la coherencia global de la realización, participantes, Instructor, ubicación, recursos, Fechas, Resultados y demás condiciones aplicables.
18. El `Gestor` confirma la actuación que corresponda conforme al Resultado de las comprobaciones.
19. El Sistema consolida la realización y sus participaciones con el Estado y efectos que realmente correspondan.
20. El Sistema conserva el histórico funcional suficiente para reconstruir posteriormente qué ocurrió, bajo qué condiciones, quién participó y qué efectos se determinaron.
21. El Sistema informa al `Gestor` del Resultado de la gestión.

---

## 8. Flujos alternativos

### 8.1. ActaPractica ya existente

Si ya existe un `ActaPractica` que representa la misma realización, no se crea otro. Se continúa sobre la realización existente cuando resulte funcionalmente correcto.

### 8.2. Practica sin Instructor

Si la Practica no requiere Instructor, el flujo continúa sin imponer artificialmente `ActaPracticaInstructor`.

### 8.3. Varios Instructores

Cuando intervengan varios Instructores, se conserva separadamente la participación contextual de cada uno y las funciones o responsabilidades que correspondan.

### 8.4. Centro suficiente como referencia de ubicación

Cuando el Centro aplicable al Acta proporcione referencia suficiente, no se crea ni selecciona un `LugarPractica` específico únicamente para identificar un aula, sala o espacio interno.

### 8.5. LugarPractica específico

Cuando la realización requiera una ubicación funcional específica, se identifica el `LugarPractica` aplicable y se comprueban sus condiciones.

### 8.6. Lugar efectivo distinto del previsto, asignado o comunicado

Se conservan ambos hechos y sus efectos. El lugar efectivo no sobrescribe retrospectivamente la previsión, asignación o comunicación anterior.

### 8.7. Realización con varios lugares o partes

Cuando una misma realización necesite conservar partes espacial o temporalmente diferenciadas, podrá utilizarse `TramoActaPractica` cuando esa granularidad resulte funcionalmente necesaria.

### 8.8. Practica con Buque u otros recursos

Se identifican los recursos utilizados y se comprueba su adecuación. La asignación general continúa perteneciendo a su ámbito especializado.

### 8.9. Practica que requiere Desplazamiento

Cuando sea necesario transportar Personas o recursos, se utiliza el proceso/caso especializado de Desplazamiento y `CU-014` conserva únicamente su relación con la realización.

### 8.10. Alumno previsto que no participa

Si un `AlumnoActa` no participa efectivamente, no se crea un `AlumnoActaPractica` ficticio. Se conserva la ausencia, incidencia o causa cuando proceda y podrá realizar posteriormente la Practica en otra realización admisible.

### 8.11. Participación sin Resultado

Cuando la actividad no requiera Resultado, la participación puede conservarse sin imponer uno artificialmente.

### 8.12. Participación que no satisface TituloPractica

La realización y la participación se conservan, pero no se atribuye la satisfacción del `TituloPractica` si faltan las condiciones necesarias.

### 8.13. Condición pendiente no impeditiva

Si una condición pendiente no impide la realización pero sí su validación, certificación o efecto posterior, se conserva el hecho efectivamente producido y permanece pendiente o limitado únicamente el efecto afectado.

### 8.14. Actividad materialmente realizada con incumplimiento impeditivo

Si la actividad llega a producirse materialmente pese al incumplimiento de una condición impeditiva, no se elimina ni se transforma en inexistente. Se conserva con el Estado, incidencia, causa y efectos correspondientes, sin considerarla automáticamente válida para satisfacer la exigencia afectada.

### 8.15. Realización combinada

Cuando esté permitida una realización conjunta de varias prácticas, deberá conservarse la identidad de cada `ActaPractica` y de cada requisito afectado. La combinación no fusionará las Practica ni generará satisfacciones ficticias.

### 8.16. Antecedente o realización histórica

Si el hecho que se pretende utilizar corresponde realmente a una realización anterior o antecedente, no se crea una nueva participación ficticia. Se deriva al mecanismo de reconocimiento aplicable.

---

## 9. Excepciones

### 9.1. Practica no identificada

Si no puede determinarse suficientemente la `Practica`, no se consolida la realización.

### 9.2. Acta o contexto indeterminado

Si el contexto necesario del `Acta` no puede determinarse, no se consolida la realización como perteneciente a dicho contexto.

### 9.3. TituloPractica inexistente cuando se pretende satisfacer una exigencia

No se presume la obligatoriedad de una Practica por su mera existencia. La definición de la condición deberá resolverse en el ámbito responsable.

### 9.4. Duplicidad de ActaPractica

No se crea una nueva realización cuando otra ya representa el mismo hecho funcional.

### 9.5. Instructor no válido o capacitación insuficiente

Cuando la Practica requiera Instructor y este no cumpla capacitación, vigencia, alcance u otras condiciones obligatorias, no se considera válida la realización bajo dichas condiciones. Si el hecho material ya ocurrió, se conserva como tal con sus incidencias y efectos.

### 9.6. LugarPractica inválido

Cuando el lugar efectivo incumpla una condición obligatoria, la realización no se considera válida bajo dicha condición. Si la actividad ya ocurrió, se conserva el hecho histórico y la incidencia.

### 9.7. Recurso obligatorio no disponible, inadecuado o inválido

Cuando falte un recurso imprescindible o no satisfaga las condiciones aplicables, no se atribuye a la realización una validez que no corresponda. Los hechos materiales ya producidos se conservan.

### 9.8. AlumnoActa indeterminado

No se crea `AlumnoActaPractica` mientras no pueda determinarse el `AlumnoActa` al que corresponde la participación.

### 9.9. Duplicidad de AlumnoActaPractica

No se registra dos veces la misma participación individual en la misma realización.

### 9.10. Resultado incoherente o perteneciente a otra participación

No se utiliza un Resultado perteneciente a otro `AlumnoActa`, `ActaPractica` o contexto para interpretar la participación actual.

### 9.11. Participación confundida con satisfacción

La existencia de `AlumnoActaPractica` no permite marcar automáticamente como satisfecho un `TituloPractica`.

### 9.12. Antecedente tratado como nueva realización

No se crea un `AlumnoActaPractica` ficticio para representar una Practica anterior que debe tratarse mediante reconocimiento.

### 9.13. Fecha funcional incoherente

Cuando una Fecha determinante sea incompatible con planificación, vigencia de capacitación, Normativa, condiciones del Acta u otras condiciones aplicables, la incoherencia deberá resolverse antes de atribuir la validez afectada.

### 9.14. Planificación sin realización efectiva

Una Fecha prevista, planificación, asignación, `EventoCalendario` o convocatoria organizativa no se interpreta como prueba de realización.

### 9.15. No asistencia

La ausencia del `AlumnoActa` no se registra como participación efectiva ni implica automáticamente baja del Acta o imposibilidad definitiva de realizar posteriormente la Practica.

### 9.16. Cambio posterior de condiciones

Un cambio posterior no reinterpreta automáticamente realizaciones históricas correctamente conservadas.

### 9.17. Autorización insuficiente

Si el `Gestor` no dispone de autorización suficiente para la operación protegida, esta no se ejecuta. La falta de autorización se mantiene diferenciada de la validez funcional de la Practica.

### 9.18. Información histórica insuficiente

No se considera correctamente consolidada una realización cuya interpretación futura dependa exclusivamente de valores actuales susceptibles de modificación.

---

## 10. Postcondiciones

### 10.1. Finalización con realización consolidada

Cuando la gestión finaliza satisfactoriamente:

* existe o queda identificado el `ActaPractica` que representa la realización concreta;
* quedan conservados los Instructores participantes cuando corresponda;
* queda determinada suficientemente la ubicación funcional;
* quedan relacionados los recursos y necesidades logísticas relevantes;
* quedan conservadas las Fechas funcionales necesarias;
* cada participación efectiva gestionada queda representada mediante su `AlumnoActaPractica`;
* el Resultado queda conservado cuando corresponda;
* queda determinado, cuando proceda, si la participación puede satisfacer el `TituloPractica`;
* quedan diferenciados los hechos previstos de los efectivamente producidos;
* y existe histórico funcional suficiente para interpretar posteriormente la realización.

### 10.2. Finalización con efecto pendiente o limitado

Cuando la realización haya ocurrido pero permanezca pendiente una condición no impeditiva o un efecto posterior:

* el hecho material y sus participaciones no se eliminan;
* se conserva el Estado o situación aplicable;
* se mantiene pendiente o limitado únicamente el efecto afectado;
* y no se atribuye automáticamente satisfacción, certificación, reconocimiento ni otro efecto que todavía no corresponda.

### 10.3. Finalización con realización material no válida bajo una condición

Cuando la actividad haya ocurrido pese al incumplimiento de una condición impeditiva:

* se conserva la realización material;
* se conserva la incidencia, causa y contexto;
* no se considera automáticamente válida para la condición incumplida;
* y no se reescribe el histórico para aparentar que la actividad no ocurrió.

### 10.4. Finalización sin participación individual

Cuando un `AlumnoActa` previsto no participe efectivamente, no se crea `AlumnoActaPractica` ficticio. La ausencia o incidencia podrá conservarse por el mecanismo funcional correspondiente.

### 10.5. Invariantes posteriores

La finalización de `CU-014` no implica automáticamente:

* satisfacción de todas las prácticas del Titulo;
* Resultado favorable;
* reconocimiento de antecedentes;
* situación académica final favorable;
* emisión del Titulo;
* cierre del Acta;
* ni modificación retroactiva de realizaciones anteriores.

---

## 11. Reglas de negocio relacionadas

### 11.1. Reglas directas estructurales

Se consideran estructurales para `CU-014`:

* `RN-PRA-003` — la participación y Resultado individual se representan mediante `AlumnoActaPractica`;
* `RN-PRA-004` — una participación no implica automáticamente satisfacción de `TituloPractica`;
* `RN-PRA-005` — la realización debe respetar las condiciones aplicables y su momento de exigibilidad;
* `RN-PRA-014` — un Requisito pendiente no constituye por sí solo impedimento automático cuando pueda satisfacerse posteriormente;
* `RN-PRA-015` — cada condición debe resolverse en el ámbito funcional responsable, sin convertir artificialmente condiciones de Instructor, lugar, recursos u organización en `CumplimientoRequisito` del `AlumnoActa`;
* `RN-PRA-017` — las condiciones individuales pueden variar durante la vida del Acta y deben reevaluarse cuando afecten a la realización;
* `RN-CAL-009`, `RN-CAL-010`, `RN-CAL-014` y `RN-CAL-015` — los hechos temporales funcionales se conservan mediante `Fecha`, con `Tipo` y precisión suficiente, diferenciados de marcas temporales técnicas;
* `RN-AUD-001` — los cambios posteriores no reescriben automáticamente el significado de una realización ya producida;
* `RN-AUD-002` — el histórico funcional no depende exclusivamente de `Auditoria`.

Estas reglas obligan especialmente a diferenciar realización, participación, Resultado, satisfacción, condiciones aplicables e histórico.

### 11.2. Reglas directas condicionadas

Cuando concurra el supuesto regulado resultan directamente aplicables:

* `RN-INS-001`, `RN-INS-002`, `RN-INS-003`, `RN-INS-004` y `RN-INS-005`, para participación, capacitación, comprobación, vigencia y alcance contextual del Instructor;
* `RN-EVA-003`, `RN-EVA-004` y `RN-EVA-005`, cuando exista evaluación o Resultado;
* `RN-NOR-005`, cuando deba determinarse individualmente la satisfacción de un requisito;
* `RN-AUD-006`, cuando deba reconstruirse cómo se justificó la satisfacción;
* `RN-PRA-009` y `RN-PRA-010`, cuando la composición interna, sesiones, distribución, descansos, modalidad u otras condiciones internas resulten funcionalmente relevantes;
* `RN-PRA-011`, cuando varias actividades o requisitos compartan una realización;
* `RN-PRA-012`, cuando existan comunicaciones administrativas asociadas;
* `RN-PRA-013`, cuando exista certificación o visado;
* `RN-PRA-016`, cuando existan actuaciones preparatorias destinadas a obtener o disponer de una condición necesaria.

La activación de estas reglas no convierte todos sus supuestos en pasos obligatorios de toda Practica.

### 11.3. Reglas contextuales

Podrán resultar aplicables:

* `RN-PRA-001` y `RN-PRA-002`, para determinar qué Practica resulta exigida por un Titulo sin redefinir esa exigencia;
* `RN-PRA-006`, `RN-PRA-007` y `RN-PRA-008`, para antecedentes, reconocimiento, traslado o cambio de titulación;
* `RN-CAL-005`, `RN-CAL-006` y `RN-CAL-007`, cuando exista planificación o reprogramación;
* `RN-EVA-008`, para impedir que un Resultado favorable se interprete como obtención automática del Titulo;
* `RN-SEG-001`, cuando una operación se encuentre protegida.

### 11.4. Criterio de frontera

`CU-014` conserva el hecho concreto ocurrido, sus participantes, las condiciones bajo las que se produjo y el Resultado cuando corresponda.

Por tanto:

* exigencia académica no equivale a realización;
* planificación no equivale a realización efectiva;
* asignación no equivale a utilización efectiva;
* participación no equivale a Resultado favorable;
* Resultado favorable no equivale a obtención del Titulo;
* realización no equivale a reconocimiento;
* autorización técnica no equivale a validez funcional;
* y `Auditoria` no equivale a histórico funcional.

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisitos directos estructurales

Se consideran directos estructurales:

* `RF-PRA-002` — representar mediante `ActaPractica` una realización concreta que necesite identidad funcional;
* `RF-PRA-003` — registrar participación y Resultado individual mediante `AlumnoActaPractica`;
* `RF-PRA-004` — determinar si una realización permite satisfacer un `TituloPractica`;
* `RF-PRA-005` — validar las condiciones de preparación, participación, realización, validación y efectos posteriores;
* `RF-CAL-001` — representar mediante `Fecha` los hechos temporales funcionales;
* `RF-AUD-001` — conservar el significado histórico independientemente de `Auditoria`.

### 12.2. Requisitos directos condicionados

Resultan directos cuando concurra su supuesto:

* `RF-PRA-008` — conservar composición y distribución interna cuando sea relevante;
* `RF-PRA-009` — gestionar realizaciones combinadas sin perder la identidad de cada requisito;
* `RF-PRA-010` — conservar actuaciones administrativas o preparatorias asociadas;
* `RF-INS-001` — registrar la participación contextual de una Persona como Instructor;
* `RF-INS-002` — validar la capacitación del Instructor;
* `RF-EVA-003` — conservar Resultados académicos en su contexto;
* `RF-NOR-003` — determinar individual y temporalmente el cumplimiento;
* `RF-AUD-004` — conservar evidencia suficiente del cumplimiento cuando corresponda.

### 12.3. Requisitos contextuales

Podrán intervenir sin convertirse en responsabilidad principal de `CU-014`:

* `RF-PRA-001`, para utilizar la definición de las prácticas exigidas mediante `TituloPractica`;
* `RF-PRA-006`, para reconocer una realización anterior conservando trazabilidad;
* `RF-PRA-007`, para conservar y reevaluar antecedentes ante cambios de contexto;
* `RF-CAL-004`, cuando exista planificación mediante `EventoCalendario`;
* `RF-SEG-001`, cuando deba determinarse autorización efectiva.

### 12.4. Síntesis

La trazabilidad funcional directa queda alineada con `PRC-004`.

Los requisitos directos describen el núcleo de la realización y sus participaciones. Los condicionados intervienen únicamente cuando la Practica concreta necesite Instructor, evaluación, composición interna, realización combinada, actuaciones administrativas o conservación de evidencia. Los contextuales proporcionan condiciones o capacidades de otros ámbitos sin ser absorbidos por `CU-014`.

---

## 13. Procesos relacionados

### 13.1. PRC-004 — Gestionar la realización de una Practica

`PRC-004` es el proceso principal y fuente funcional de `CU-014`.

`CU-014` representa la interacción externa del `Gestor` con el Sistema para conducir ese objetivo; no transforma mecánicamente cada actividad interna del proceso en una acción manual.

### 13.2. PRC-001 — Gestionar las condiciones de un Titulo

Proporciona las condiciones generales y `TituloPractica` aplicables. `CU-014` las utiliza sin redefinirlas.

### 13.3. PRC-002 — Crear y preparar un Acta

Proporciona el contexto concreto del Acta y las prácticas previstas. `CU-014` gestiona posteriormente realizaciones efectivas.

### 13.4. PRC-003 — Incorporar un Alumno a un Acta

Constituye el `AlumnoActa` que puede participar en una Practica. Las condiciones comprobadas durante la incorporación no se consideran inmutables; `CU-014` reevalúa las que resulten relevantes para la realización concreta.

### 13.5. PRC-005 — Reconocer antecedentes académicos

Cuando una realización anterior deba utilizarse para satisfacer una exigencia en otro contexto, el reconocimiento corresponde a `PRC-005`. `CU-014` conserva la realización original sin duplicarla.

### 13.6. PRC-007 — Determinar la situación académica de un AlumnoActa

Puede consumir posteriormente `AlumnoActaPractica`, Resultados y satisfacción de `TituloPractica`. `CU-014` no determina por sí solo la situación académica final.

### 13.7. PRC-008 y PRC-009 — Traslado y cambio de titulación

Un traslado o cambio de titulación posterior no elimina las realizaciones históricas. Su posible aplicación al nuevo contexto se resuelve mediante las reglas y procesos correspondientes.

### 13.8. PRC-010 — Planificar y reprogramar una actividad

Cuando la Practica requiera planificación temporal se utiliza `PRC-010`. Planificación y realización efectiva permanecen diferenciadas.

### 13.9. PRC-011 — Asignar recursos a una actividad

Cuando la Practica requiera gestión específica de recursos se utiliza `PRC-011`. `CU-014` conserva qué recursos intervienen y comprueba las condiciones relevantes para la realización.

### 13.10. PRC-012 — Gestionar un Desplazamiento

Cuando sea necesario transportar Personas o recursos se utiliza `PRC-012`. El Desplazamiento permanece diferenciado de la Practica que lo origina.

### 13.11. PRC-013 — Acreditar un requisito mediante evidencia

Cuando una condición de la Practica necesite una acreditación funcional independiente se utiliza `PRC-013`. La acreditación no sustituye la decisión propia de `CU-014`.

### 13.12. PRC-014 — Gestionar una comunicación

Cuando organización, modificación, realización, incidencia o Resultado generen una necesidad de comunicación, se utiliza `PRC-014`.

### 13.13. PRC-017 — Cerrar un Acta

El cierre podrá considerar las realizaciones y participaciones prácticas conservadas. La finalización de `CU-014` no cierra por sí misma el Acta.

---

## 14. Auditoría

Las actuaciones relevantes de `CU-014` podrán quedar sujetas a `Auditoria`, especialmente cuando afecten a:

* constitución o modificación de una realización;
* Instructor y capacitación;
* lugar efectivo;
* recursos relevantes;
* participación de `AlumnoActa`;
* Resultado;
* satisfacción de `TituloPractica`;
* incidencias;
* y consolidación o modificación de efectos funcionales.

Cuando corresponda deberá poder conocerse qué `Usuario` realizó una operación protegida y en qué momento técnico.

Sin embargo, `Auditoria` no constituye la fuente canónica para reconstruir qué Practica se realizó, quién participó, qué Instructor intervino, qué lugar o recursos fueron utilizados, qué Fechas funcionales resultaron aplicables, qué Resultado se obtuvo o por qué se consideró satisfecho un `TituloPractica`.

El histórico funcional deberá permanecer en los conceptos y relaciones responsables aunque la auditoría técnica sea inexistente, incompleta o se conserve con otra política temporal.

---

## 15. Notificaciones y comunicaciones

`CU-014` podrá identificar necesidades de comunicación derivadas, entre otras, de:

* preparación o modificación de una realización;
* cambios de Fecha o lugar;
* asignación o sustitución de Instructor;
* cambios de recursos;
* necesidad de Desplazamiento;
* no asistencia;
* incidencias;
* condiciones pendientes;
* Resultado;
* certificación o visado;
* y cualquier actuación administrativa asociada.

La comunicación deberá conservar relación con el hecho que la origina cuando resulte necesaria para su interpretación.

`CU-014` no absorbe la gestión completa de canal, envío, reintentos, entrega o demás comportamiento especializado de comunicación; esa responsabilidad permanece en `PRC-014` y en los casos de uso que posteriormente se justifiquen para ese ámbito.

Una comunicación enviada, recibida o fallida no constituye por sí sola prueba de realización, participación, Resultado o satisfacción.

---

## 16. Conceptos del dominio implicados

Los conceptos principales que pueden intervenir son:

* `Practica`;
* `TituloPractica`;
* `Acta`;
* `ActaPractica`;
* `TramoActaPractica`;
* `Alumno`;
* `AlumnoActa`;
* `AlumnoActaPractica`;
* `Instructor`;
* `ActaPracticaInstructor`;
* capacitación del Instructor;
* `Centro`;
* `LugarPractica`;
* Buque;
* Vehiculo;
* Remolque;
* Recurso;
* Desplazamiento;
* `EventoCalendario`;
* `Fecha`;
* `Tipo`;
* Resultado;
* Estado;
* Normativa;
* Documento;
* Configuracion;
* Empresa;
* Usuario;
* Rol;
* Permiso;
* y `Auditoria`.

Su aparición en el caso no implica que todos deban convertirse en participantes UML ni que esta sección cree nuevas clases o tablas.

Especialmente:

* `Practica` no sustituye a `TituloPractica`;
* `ActaPractica` no sustituye a `Practica`;
* `AlumnoActaPractica` no sustituye a `AlumnoActa`;
* `ActaPracticaInstructor` conserva la participación contextual del Instructor sin convertirlo en actor del Sistema;
* Centro puede proporcionar la referencia habitual de ubicación sin exigir `LugarPractica` específico;
* `TramoActaPractica` solo se utiliza cuando una realización necesita conservar partes diferenciadas;
* Recurso expresa una función contextual y no elimina la identidad propia de Instructor, Buque, Vehiculo, Remolque u otros elementos;
* Resultado no sustituye a Estado;
* y `Auditoria` no sustituye el histórico funcional.

---

## 17. Relaciones con otros casos de uso

### 17.1. Casos existentes relacionados

| Caso de uso | Relación funcional con CU-014 | Relación UML actual |
| --- | --- | --- |
| `CU-008 — Incorporar un Alumno a un Acta` | Proporciona el `AlumnoActa` que posteriormente puede participar | Ninguna confirmada |
| `CU-009 — Crear y preparar un Acta` | Proporciona el contexto del Acta y sus condiciones concretas | Ninguna confirmada |
| `CU-010 — Planificar y reprogramar una actividad` | Puede planificar la Practica; CU-014 conserva la realización efectiva | Ninguna confirmada |
| `CU-011 — Asignar recursos a una actividad` | Puede asignar recursos requeridos; CU-014 conserva los utilizados y valida condiciones relevantes | Ninguna confirmada |
| `CU-012 — Gestionar un Desplazamiento` | Puede gestionar el traslado necesario de Personas o recursos | Ninguna confirmada |
| `CU-013 — Gestionar la acreditación de un requisito mediante evidencia` | Puede acreditar una condición necesaria de la Practica | Ninguna confirmada |

La secuencia, dependencia funcional o posible reutilización no establece automáticamente `<<include>>` ni `<<extend>>`.

### 17.2. Casos todavía no creados

Los futuros casos derivados de reconocimiento, situación académica, comunicaciones, cierre del Acta u otros procesos podrán relacionarse funcionalmente con `CU-014` cuando sean creados.

No se anticiparán relaciones UML con casos todavía inexistentes.

### 17.3. Actores del dominio y futuras interacciones

`Instructor` y `Alumno` no se asocian actualmente como actores de `CU-014` porque no existe interacción directa con el Sistema.

Si una implantación futura habilita a Instructor, Alumno u otro participante para perseguir directamente un objetivo mediante el Sistema, deberá reevaluarse conforme a `CU-000` si corresponde:

* asociarlo como actor a `CU-014`;
* crear otro caso de uso autónomo;
* o mantenerlo como participante del dominio.

### 17.4. Relaciones UML

En el estado documental actual:

* asociación `Gestor`—`CU-014`: **confirmada**;
* `<<include>>`: **ninguno confirmado**;
* `<<extend>>`: **ninguno confirmado**;
* generalización de casos de uso: **ninguna justificada**.

---

## 18. Correspondencia UML canónica

### 18.0. Criterio canónico–implementación

Esta sección conserva las decisiones UML propias del caso. La construcción material en Visual Paradigm 17 deberá mantenerse separada conforme a `NOM-004` y a la futura guía específica de implementación.

### 18.1. Use Case

Se establece como elemento UML canónico:

**`CU-014 — Gestionar la realización de una Practica`**

Nombre del elemento `Use Case`:

**`Gestionar la realización de una Practica`**

`Documentation` canónica:

**Permite al Gestor gestionar una realización concreta de Practica dentro del contexto de un Acta, conservando las condiciones aplicables, los Instructores cuando correspondan, la ubicación, los recursos, las Fechas, las participaciones individuales de los AlumnoActa, los Resultados y los efectos funcionales de la realización, sin confundir planificación, realización efectiva, participación, satisfacción ni reconocimiento.**

### 18.2. Actor principal

Se reutilizará el Actor UML canónico:

**`Gestor`**

No se creará un nuevo Actor específico para `CU-014`.

La asociación principal será:

`Gestor` — `Gestionar la realización de una Practica`

`Documentation` de la asociación:

**El Gestor inicia y participa en el objetivo funcional de gestionar y conservar una realización concreta de Practica y sus participaciones dentro del contexto y autorización aplicables.**

### 18.3. Actores no incorporados

No se incorporan actualmente como actores:

* `Instructor`;
* `Alumno`;
* `Usuario`;
* `Administrador del Sistema`;
* Centro;
* ni los elementos que intervengan como recursos.

Instructor y Alumno participan en el dominio, pero no interactúan directamente con el Sistema en la arquitectura funcional actual.

### 18.4. Relaciones UML

No se confirma actualmente ninguna relación `<<include>>`, `<<extend>>` ni generalización.

Las relaciones funcionales de §17 se conservarán como trazabilidad hasta que una revisión específica demuestre que alguna cumple las reglas de `CU-000`.

### 18.5. Use Case Diagram

No se requiere crear ahora un Use Case Diagram individual de `CU-014`.

El elemento deberá crearse o reutilizarse cuando se construya una vista UCD general o temática que aporte contexto suficiente. La futura vista podrá relacionar prácticas con otros objetivos y actores sin duplicar el elemento UML canónico.

### 18.6. Evaluación formal de diagramas derivados

La evaluación conforme a `DA-000` confirma que `CU-014` justifica un Activity Diagram. La representación gráfica aporta valor adicional por la combinación de decisiones y recorridos relativos a existencia o constitución de `ActaPractica`, Instructor y capacitación, ubicación, recursos, Desplazamiento, participación individual, Resultado, satisfacción, condiciones pendientes y conservación de hechos materiales cuya validez puede diferir de su mera ocurrencia.

Se reserva, tras comprobar que el inventario vigente finaliza en `DA-012`:

**`DA-013 — Gestionar la realización de una Practica`.**

La necesidad de Sequence Diagram se ha reevaluado independientemente conforme a `DS-000` después de estabilizar `DA-013`. La evaluación resulta **positiva** porque la perspectiva temporal aporta información adicional sobre la colaboración entre `Gestor`, la coordinación de la realización, las condiciones aplicables, Instructor y capacitación, contexto temporal/ubicación/recursos, participaciones individuales, Resultados y efectos e histórico funcional. El orden de solicitudes y respuestas, la iteración de participaciones y la separación temporal entre hecho material, Resultado y efecto académico no quedan expresados con la misma precisión por el CU ni por el DA.

Se crea por tanto:

**`DS-013 — Gestionar la realización de una Practica`.**

`DS-013` mantendrá nivel conceptual o de análisis y no transformará mecánicamente cada Action de `DA-013` en mensaje ni cada Decision Node en Combined Fragment.

Se mantiene expresamente:

**CU existente ≠ DA automático.**

**DA existente ≠ DS automático.**

Respecto a Use Case Diagram, no se requiere una vista individual de `CU-014`; el mismo elemento UML canónico se creará o reutilizará cuando una vista general o temática justifique su incorporación.
---

## 19. Criterios de aceptación

`CU-014` podrá considerarse funcionalmente satisfecho cuando, según el recorrido aplicable:

1. el `Acta` y la `Practica` están suficientemente identificados;
2. `TituloPractica` solo se utiliza cuando existe una exigencia aplicable;
3. una realización concreta queda representada mediante el `ActaPractica` correcto y no se duplica;
4. las condiciones aplicables se determinan según su sujeto, ámbito y momento de exigibilidad;
5. Instructor solo se exige cuando corresponde;
6. la participación de cada Instructor se conserva en el contexto concreto y su capacitación se valida cuando sea exigible;
7. Centro se utiliza como referencia ordinaria de ubicación cuando resulte suficiente;
8. `LugarPractica` específico se utiliza únicamente cuando la realización necesite esa identidad funcional;
9. los lugares previstos, comunicados y efectivos pueden diferenciarse sin sobrescribir el histórico;
10. los recursos necesarios se identifican y se comprueban conforme a las condiciones aplicables;
11. un Desplazamiento necesario permanece diferenciado de la realización de la Practica;
12. las Fechas previstas y efectivas permanecen diferenciadas;
13. cada participación efectiva se relaciona con el `AlumnoActa` y `ActaPractica` correctos mediante `AlumnoActaPractica`;
14. una no asistencia no se transforma ficticiamente en participación;
15. las condiciones individuales relevantes del `AlumnoActa` se reevaluan cuando corresponde;
16. Resultado se conserva en la participación correcta cuando sea necesario;
17. participación y Resultado favorable no se confunden con satisfacción automática de `TituloPractica`;
18. una realización anterior no se duplica para representar un reconocimiento;
19. una condición pendiente no impeditiva limita únicamente el efecto que corresponda;
20. una actividad materialmente producida no se elimina del histórico aunque una condición impida considerarla válida;
21. una realización combinada conserva la identidad de cada requisito;
22. planificación, asignación, comunicación y actuaciones preparatorias permanecen diferenciadas de la realización efectiva;
23. la autorización técnica permanece diferenciada de la validez funcional;
24. los cambios posteriores no reescriben automáticamente realizaciones históricas;
25. `Auditoria` complementa pero no sustituye el histórico funcional;
26. Instructor y Alumno no se convierten en actores UML sin interacción directa con el Sistema;
27. el caso mantiene un único objetivo funcional y no absorbe planificación, recursos, Desplazamiento, acreditación, reconocimiento, comunicaciones ni cierre del Acta.

---

## 20. Cuestiones abiertas y estado funcional

### 20.1. Decisiones funcionales cerradas en esta fase

Quedan establecidas:

* identificador `CU-014`;
* título `Gestionar la realización de una Practica`;
* grupo `CU-06-practicas`;
* `PRC-004` como proceso principal;
* `Gestor` como único actor UML actual;
* Instructor y Alumno como participantes del dominio sin interacción directa actual;
* posibilidad futura de reevaluar actores si otra implantación habilita acceso directo;
* granularidad inicial de un único CU para gestionar la realización;
* `ActaPractica` como realización concreta;
* `ActaPracticaInstructor` para conservar la participación contextual de Instructor cuando corresponda;
* `AlumnoActaPractica` para conservar participación y Resultado individual;
* Centro como referencia habitual de ubicación y `LugarPractica` específico solo cuando resulte necesario;
* `TramoActaPractica` únicamente cuando la granularidad interna resulte funcionalmente necesaria;
* separación entre planificación, asignación, Desplazamiento, realización, participación, Resultado, satisfacción y reconocimiento;
* ausencia actual de relaciones `<<include>>`, `<<extend>>` o generalización confirmadas;
* y ausencia de obligación de construir un UCD individual de un único actor.

### 20.2. Cierre de cuestiones previas a consolidación

Quedan cerradas las cuestiones que condicionaban la consolidación:

1. `DA-013 — Gestionar la realización de una Practica` se encuentra consolidado;
2. `DS-013 — Gestionar la realización de una Practica` ha completado materialización, revisión formal 36/36 y revisión global y transversal, y se encuentra consolidado;
3. la revisión transversal final contra `NOM`, `DOM`, RF/RN, `ARQ`, `PRC` y CU relacionados no ha detectado contradicciones bloqueantes;
4. no se requiere propagación correctiva a DOM, RF o RN por Instructor, ubicación, recursos, Resultado o satisfacción;
5. existe `CU-014-Implementacion-Visual-Paradigm.md` como guía específica separada conforme a `NOM-004`;
6. no se requiere crear ahora un UCD individual de un único actor: el Use Case y su Association se crearán o reutilizarán cuando una vista general o temática justifique su incorporación.

`Configuracion` permanece deliberadamente fuera del cierre estructural de este caso. Su carácter transversal —incluyendo criterios generales del proyecto y particularidades de Empresa— exige una revisión específica posterior cuando el conjunto de elementos afectados esté suficientemente avanzado. `CU-014` podrá referenciar configuraciones aplicables sin anticipar ahora su estructura, herencia, resolución de valores ni mecanismo de aplicación. Esta evolución no impide comprender ni consolidar el comportamiento actual de `CU-014`.

**Resultado del cierre:** no permanecen cuestiones abiertas bloqueantes para la consolidación de `CU-014`.

### 20.3. Revisión funcional por bloques

La revisión funcional completa de §§1–20 confirma:

* objetivo funcional único y reconocible;
* `Gestor` como actor principal actual;
* Instructor y Alumno como participantes del dominio sin interacción directa actual con el Sistema;
* separación entre actor funcional, `Usuario`, `Rol`, `Permiso` y autorización efectiva;
* autorización efectiva derivada de `UsuarioRol → Rol → PermisoRol → Permiso` dentro del contexto organizativo de la Empresa;
* separación entre autorización y validez funcional;
* fronteras correctas entre planificación, asignación, Desplazamiento, realización, participación, Resultado, satisfacción y reconocimiento;
* utilización diferenciada de `Practica`, `TituloPractica`, `ActaPractica`, `ActaPracticaInstructor` y `AlumnoActaPractica`;
* tratamiento de Centro como referencia ordinaria de ubicación y de `LugarPractica` cuando se necesita identidad funcional específica;
* utilización condicionada de `TramoActaPractica`;
* conservación diferenciada de recursos previstos/asignados y efectivamente utilizados;
* conservación del hecho material incluso cuando una condición impida atribuirle determinado efecto de validez;
* trazabilidad con RN, RF, procesos y dominio vigentes;
* ausencia de relaciones UML artificiales;
* y ausencia de cuestiones funcionales bloqueantes detectadas en esta fase.

No se identifica una modificación funcional necesaria en `PRC-004`, DOM, RF o RN como consecuencia de esta revisión.

### 20.4. Revisión formal conforme a CU-000

Se inicia la revisión formal de `CU-014` contra los **48 criterios de calidad** establecidos en §25 de `CU-000 — Marco General de Casos de Uso`.

#### 20.4.1. Identidad, actores y granularidad — criterios 1–10

1. objetivo funcional reconocible = **satisfecho**; el caso persigue gestionar una realización concreta de Practica y conservar sus participaciones y efectos;
2. actor externo justificable = **satisfecho**; existe intervención funcional real del `Gestor`;
3. actor principal correctamente identificado = **satisfecho**; `Gestor`;
4. actores secundarios solo con participación externa real = **satisfecho**; Instructor y Alumno no se incorporan artificialmente como actores mientras no interactúen directamente con el Sistema;
5. actores no confundidos con clases, servicios, componentes o permisos = **satisfecho**;
6. `Usuario`, funciones del dominio, Roles y Permisos diferenciados = **satisfecho**; el Gestor actúa mediante Usuario, la autorización deriva de `UsuarioRol → Rol → PermisoRol → Permiso` y las funciones de Instructor u otras responsabilidades contextuales no se convierten en Roles de seguridad;
7. ausencia de duplicados funcionales = **satisfecho**; planificación, asignación de recursos, Desplazamiento, acreditación y reconocimiento permanecen en sus ámbitos responsables;
8. ausencia de casos triviales artificiales = **satisfecho**; identificar realización, validar Instructor, registrar participación o Resultado no se separan mecánicamente en casos independientes;
9. ausencia de macrocaso con objetivos independientes = **satisfecho**; `CU-014` no absorbe planificación general, recursos, Desplazamiento, comunicaciones, reconocimiento, situación académica ni cierre del Acta;
10. alcance suficientemente delimitado = **satisfecho**; §§3.1–3.3 establecen inclusiones, exclusiones y fronteras funcionales.

**Resultado — criterios 1–10 = 10/10 satisfechos.**

#### 20.4.2. Comportamiento y Resultados — criterios 11–17

11. disparador coherente con el comienzo del comportamiento = **satisfecho**; comienza cuando el Gestor necesita gestionar una realización concreta de Practica en un Acta;
12. precondiciones diferenciadas de pasos del flujo = **satisfecho**; se exige contexto suficiente para iniciar, sin convertir Instructor, lugar, recursos, Fechas o Resultado todavía indeterminados en falsas precondiciones;
13. flujo principal representativo del recorrido ordinario = **satisfecho**; identifica contexto, determina condiciones, participantes, ubicación, recursos, Fechas, participaciones, Resultados, efectos y consolidación;
14. flujos alternativos funcionalmente válidos = **satisfecho**; contemplan reutilización de ActaPractica, ausencia o pluralidad de Instructor, ubicación, tramos, recursos, Desplazamiento, no participación, ausencia de Resultado, efectos pendientes, realización combinada y antecedentes;
15. excepciones diferenciadas de alternativas = **satisfecho**; las situaciones que impiden identificar, validar o atribuir el efecto correspondiente se documentan separadamente;
16. postcondiciones coherentes con los Resultados = **satisfecho**; distinguen realización consolidada, efecto pendiente o limitado, hecho material no válido bajo determinada condición y ausencia de participación individual;
17. Resultados comprensibles a partir de los recorridos = **satisfecho**; los efectos posteriores pueden reconstruirse a partir del flujo, alternativas, excepciones y postcondiciones.

**Resultado — criterios 11–17 = 7/7 satisfechos.**

#### 20.4.3. Trazabilidad y responsabilidad documental — criterios 18–24

18. reglas de negocio referenciadas desde su fuente responsable = **satisfecho**; §11 referencia y clasifica las RN vigentes sin redefinir su autoridad;
19. requisitos relacionados reflejan correctamente la naturaleza de su relación = **satisfecho**; §12 diferencia requisitos directos estructurales, directos condicionados y contextuales;
20. procesos relacionados no se confunden con el propio caso = **satisfecho**; `PRC-004` es proceso principal y los demás procesos conservan sus responsabilidades;
21. conceptos del dominio conservan significado canónico = **satisfecho**; especialmente `Practica`, `TituloPractica`, `ActaPractica`, `ActaPracticaInstructor`, `AlumnoActaPractica`, Centro, `LugarPractica`, `TramoActaPractica`, Recurso, Resultado y `Fecha`;
22. Auditoria no se convierte en actor ni sustituye al histórico funcional = **satisfecho**; §14 mantiene explícitamente ambas responsabilidades diferenciadas;
23. comunicaciones documentadas cuando son relevantes = **satisfecho**; §15 identifica los supuestos que pueden originarlas y mantiene su gestión especializada fuera de `CU-014`;
24. trazabilidad suficiente para comprender por qué existe el caso = **satisfecho**; el caso queda trazado a `PRC-004`, RN, RF, dominio y casos relacionados.

**Resultado — criterios 18–24 = 7/7 satisfechos.**

### 20.5. Revisión formal conforme a CU-000 — criterios 25–34

25. trazabilidad sin duplicación íntegra de otras fuentes = **satisfecho**; `CU-014` referencia RN, RF, procesos y dominio y reproduce únicamente el contexto necesario para comprender su comportamiento;
26. relaciones funcionales diferenciadas de relaciones UML = **satisfecho**; §17 conserva relaciones funcionales con `CU-008` a `CU-013` sin convertirlas automáticamente en `<<include>>` o `<<extend>>`;
27. toda relación `<<include>>` dispone de justificación suficiente = **satisfecho**; no se incorpora ninguna al no existir justificación funcional suficiente;
28. toda relación `<<extend>>` dispone de justificación suficiente = **satisfecho**; no se incorpora ninguna al no existir justificación funcional suficiente;
29. secuencia temporal entre casos no convertida automáticamente en relación UML = **satisfecho**;
30. ausencia de relaciones añadidas únicamente para conectar visualmente elementos = **satisfecho**;
31. independencia de frameworks, base de datos, endpoints, controladores y clases técnicas = **satisfecho**;
32. documentación anterior utilizada únicamente como apoyo y contraste = **satisfecho**; el caso se fundamenta en fuentes activas vigentes;
33. ausencia de incorporación automática de identificadores, actores, relaciones o comportamientos históricos = **satisfecho**;
34. comprensión autónoma respecto de documentación histórica = **satisfecho**.

**Resultado — criterios 25–34 = 10/10 satisfechos.**

### 20.6. Revisión UML y diagramas derivados — criterios 35–42

35. posible necesidad de Use Case Diagram evaluada = **satisfecho**; no se justifica un UCD individual de un único actor y el Use Case se incorporará o reutilizará cuando exista una vista general o temática que aporte contexto;
36. posible necesidad de Activity Diagram evaluada conforme a `DA-000` = **satisfecho**; la complejidad de decisiones, alternativas, convergencias, condiciones, excepciones y Resultados justifica `DA-013 — Gestionar la realización de una Practica`;
37. posible necesidad de Sequence Diagram evaluada conforme a `DS-000` = **satisfecho en esta fase**; existe candidatura real por la colaboración entre responsabilidades y el orden de comprobación/conservación, pero la decisión definitiva se realizará después de estabilizar `DA-013` como fuente complementaria;
38. ausencia de DA o DS permitida cuando no aporten valor suficiente = **satisfecho**; `DA-013` se justifica por valor documental y no se fuerza anticipadamente un DS;
39. ausencia de transformación automática de elementos textuales en UML = **satisfecho**;
40. reutilización de actores UML consolidados = **satisfecho**; deberá reutilizarse el Actor canónico `Gestor`;
41. reutilización del mismo Use Case UML en diferentes vistas = **satisfecho**; `Gestionar la realización de una Practica` será un único elemento canónico reutilizable;
42. Documentation UML correspondiente al documento funcional responsable = **satisfecho**; §18 conserva la `Documentation` exacta del Use Case y de su asociación principal.

La satisfacción del criterio 37 significa que la **posible necesidad** de DS ha sido evaluada; no constituye todavía una decisión de creación ni una reserva de identificador.

**Resultado — criterios 35–42 = 8/8 satisfechos.**

### 20.7. Evolución y coherencia documental — criterios 43–48

43. revisión de derivados únicamente ante impacto real = **satisfecho**;
44. índice general coherente con los casos consolidados = **satisfecho**; tras completar la revisión global y transversal, `CU-014` se incorpora al índice general como caso consolidado;
45. estado y versión coherentes con `NOM-001` = **satisfecho**; tras completar la revisión formal y la revisión global y transversal, el documento queda en **Versión 1.0 — Consolidado**;
46. terminología coherente con dominio y nomenclatura vigentes = **satisfecho**;
47. ausencia de cuestiones abiertas que impidan comprender el comportamiento = **satisfecho**; los pendientes restantes afectan a derivados, revisión final y evolución transversal de `Configuracion`, no a la comprensión funcional de `CU-014`;
48. evolución posterior posible conservando identidad, trazabilidad y responsabilidad documental = **satisfecho**; el caso permite incorporar futuras configuraciones, actores directos u otras variantes sin alterar retrospectivamente su significado actual.

**Resultado — criterios 43–48 = 6/6 satisfechos.**

### 20.8. Resultado formal de la revisión

Resultado conjunto:

**criterios evaluados = 48/48.**

**criterios satisfechos = 48.**

**criterios que requieren corrección = 0.**

### 20.5. Revisión global y transversal final

La revisión global y transversal final se completó el 2026-09-27 contra `PRC-004`, `DA-013`, `DS-013`, DOM, RF/RN, NOM, ARQ y los procesos fronterizos aplicables. No se detectaron contradicciones que exigieran modificar las fuentes responsables.

Se confirma la coherencia de las fronteras con planificación, recursos, Desplazamiento, acreditación, reconocimiento, comunicaciones y cierre; la separación entre realización, participación, Resultado y satisfacción; y la conservación del hecho material y del histórico funcional cuando sus efectos sean limitados o inválidos.

**Estado final = `1.0 — Consolidado`.**
