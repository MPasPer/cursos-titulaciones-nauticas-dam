# PRC-010 — Planificar y reprogramar una actividad

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------- |
| **Documento** | Planificar y reprogramar una actividad |
| **Identificador** | `PRC-010` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-22 |
| **Última revisión** | 2026-08-22 |
| **Descripción** | Define el proceso mediante el que una actividad que requiera organización temporal puede ser planificada y posteriormente reprogramada, conservando la evolución de su planificación, diferenciando las Fechas planificadas de los hechos efectivos y manteniendo la trazabilidad necesaria entre la actividad y sus distintas situaciones temporales. |
| **Documentos relacionados** | `PRC-000` · `PRC-002` · `PRC-004` · `PRC-006` · `PRC-011` · `PRC-012` · `PRC-014` · `PRC-017` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | actividad, planificación, reprogramación, Fecha, calendario, planificación temporal, actividad planificada, actividad efectiva, recursos, Desplazamiento, histórico, trazabilidad |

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

El propósito de `PRC-010` es describir el recorrido funcional mediante el que una actividad que requiera organización temporal puede ser planificada y, cuando resulte necesario, reprogramada.

La planificación deberá permitir establecer el contexto temporal previsto para la actividad sin confundirlo con su realización efectiva.

Por tanto, el proceso deberá permitir:

* identificar la actividad que necesita planificación;
* determinar si dicha actividad admite o requiere planificación temporal;
* establecer las Fechas y demás condiciones temporales previstas;
* conservar la relación entre la planificación y la actividad a la que corresponde;
* identificar las condiciones relevantes para determinar cuándo puede desarrollarse la actividad;
* considerar las dependencias temporales existentes respecto de otras actividades cuando corresponda;
* considerar la disponibilidad necesaria de recursos cuando resulte relevante para la planificación;
* considerar la necesidad de Desplazamiento cuando afecte a la viabilidad temporal de la actividad;
* modificar una planificación cuando resulte necesario;
* diferenciar una modificación de planificación de la creación de una actividad nueva;
* conservar las planificaciones y reprogramaciones necesarias para interpretar la evolución temporal de la actividad;
* diferenciar las Fechas previstas de las Fechas correspondientes a hechos efectivamente producidos;
* impedir que una reprogramación modifique retroactivamente hechos históricos;
* mantener la trazabilidad entre actividad, planificación y reprogramaciones;
* y permitir que otros procesos utilicen la planificación sin asumir sus responsabilidades propias.

La planificación deberá representar una previsión funcional.

La existencia de una planificación no deberá implicar por sí misma que la actividad:

* haya comenzado;
* haya sido realizada;
* haya finalizado;
* haya producido Resultado;
* haya generado una participación académica;
* ni haya satisfecho ninguna condición académica.

La reprogramación deberá representar una modificación de la planificación de una actividad existente cuando continúe tratándose de la misma actividad desde el punto de vista funcional.

No deberá utilizarse una reprogramación para:

* modificar hechos ya producidos;
* sustituir una realización histórica;
* reinterpretar una participación académica;
* modificar retroactivamente una convocatoria oficial;
* alterar un Resultado;
* ni transformar una actividad funcionalmente distinta en una nueva versión de la anterior.

`PRC-010` deberá mantener especialmente diferenciados:

**actividad**

→ qué actuación debe organizarse;

**planificación**

→ cuándo se prevé desarrollar dicha actuación;

**reprogramación**

→ modificación posterior de esa previsión;

**realización**

→ desarrollo efectivo de la actividad;

**hecho histórico**

→ acontecimiento funcional que ya se produjo y cuya Fecha no debe ser sustituida por una planificación posterior.

---

## 2. Alcance

### 2.1. Incluye

`PRC-010` incluye funcionalmente:

* identificación de la actividad que debe planificarse;
* identificación de su contexto funcional;
* determinación de la necesidad de planificación;
* determinación de las condiciones temporales aplicables;
* establecimiento de una planificación inicial;
* establecimiento de las Fechas previstas que correspondan;
* conservación de la relación entre la actividad y su planificación;
* consideración de dependencias temporales con otras actividades;
* consideración de restricciones temporales;
* consideración de disponibilidad cuando resulte necesaria para determinar la viabilidad temporal;
* identificación de conflictos de planificación;
* modificación de una planificación existente;
* reprogramación de la actividad;
* conservación de la evolución de la planificación;
* diferenciación entre planificación inicial y reprogramaciones posteriores;
* diferenciación entre Fecha prevista y Fecha efectiva;
* conservación de la causa o contexto funcional de una reprogramación cuando resulte necesaria para su interpretación;
* mantenimiento de la coherencia temporal;
* y conservación de la trazabilidad e histórico funcional.

Podrá aplicarse a actividades de distinta naturaleza siempre que dichas actividades necesiten una planificación temporal dentro del dominio.

Entre ellas podrán encontrarse, cuando corresponda:

* prácticas;
* convocatorias o actuaciones asociadas a Examen;
* actividades organizativas de un Acta;
* actividades que requieran asignación de recursos;
* actividades que impliquen Desplazamiento;
* y otras actuaciones cuya organización temporal deba conservarse funcionalmente.

La aplicación de `PRC-010` a una actividad no deberá transferir al proceso de planificación las responsabilidades funcionales propias del proceso que gestiona dicha actividad.

---

### 2.2. No incluye

`PRC-010` no incluye por sí mismo:

* definir las condiciones generales de un Titulo;
* crear o preparar completamente un Acta;
* incorporar un Alumno a un Acta;
* realizar una Practica;
* gestionar la participación académica de un Alumno en una convocatoria de Examen;
* generar Resultados;
* determinar la situación académica de un AlumnoActa;
* trasladar un Alumno entre Actas;
* gestionar un cambio de titulación;
* asignar funcionalmente los recursos necesarios a una actividad;
* gestionar completamente un Desplazamiento;
* acreditar requisitos mediante evidencia;
* gestionar completamente las comunicaciones derivadas de una planificación o reprogramación;
* gestionar obligaciones económicas o Pagos;
* emitir un Titulo;
* cerrar un Acta;
* ni sustituir los procesos especializados correspondientes.

Cuando una planificación requiera actuaciones pertenecientes a otros procesos, `PRC-010` deberá:

* identificar la necesidad;
* utilizar la información disponible;
* conservar las relaciones funcionales necesarias;
* y delegar la responsabilidad especializada en el proceso correspondiente.

---

### 2.3. Frontera con la realización de la actividad

La planificación y la realización efectiva deberán mantenerse diferenciadas.

`PRC-010` deberá responder principalmente a:

**¿cuándo está previsto que se desarrolle la actividad?**

El proceso especializado de la actividad deberá responder a:

**¿qué ocurrió realmente durante su desarrollo?**

Por tanto:

* Fecha prevista no equivale a Fecha efectiva;
* planificación no equivale a realización;
* actividad planificada no equivale a actividad realizada;
* reprogramación no equivale a nueva realización;
* y cancelación o modificación de una previsión no deberá eliminar un hecho efectivo ya producido.

Cuando una Practica sea planificada mediante `PRC-010`, su realización deberá continuar perteneciendo al proceso especializado de Practica.

---

### 2.4. Frontera con convocatorias y participación en Examen

Cuando una convocatoria o actuación relacionada con Examen necesite planificación operativa podrá intervenir `PRC-010`.

La planificación deberá mantenerse diferenciada de:

* la definición académica u oficial de la convocatoria;
* `TituloConvocatoriaExamen`;
* la participación individual;
* `AlumnoActaConvocatoria`;
* la presentación efectiva;
* y los Resultados obtenidos.

Una reprogramación organizativa no deberá modificar automáticamente:

* las Fechas oficiales ya consolidadas;
* las participaciones históricas;
* las presentaciones;
* los Resultados;
* ni demás hechos académicos ya producidos.

Cuando la modificación afecte realmente a una Fecha oficial deberá intervenir el proceso responsable de dicho hecho funcional conforme a las reglas aplicables.

---

### 2.5. Frontera con la asignación de recursos

`PRC-010` deberá mantenerse diferenciado del proceso de asignación de recursos.

La planificación podrá necesitar conocer:

* qué recursos son necesarios;
* cuándo deben encontrarse disponibles;
* qué restricciones temporales presentan;
* y si existe disponibilidad suficiente para hacer viable una planificación.

Sin embargo, la gestión funcional de la asignación de dichos recursos no deberá confundirse con la planificación temporal.

Por tanto:

**planificar una actividad**

no equivale a

**asignar sus recursos**.

La relación entre ambos procesos deberá permitir comprobar la viabilidad de la planificación sin fusionar sus responsabilidades.

---

### 2.6. Frontera con Desplazamiento

Cuando una actividad requiera transportar personas o recursos, la planificación podrá necesitar considerar el Desplazamiento correspondiente.

`PRC-010` podrá utilizar información temporal relacionada con dicho Desplazamiento para determinar la viabilidad de la planificación.

Sin embargo:

* actividad;
* planificación;
* y Desplazamiento

deberán mantenerse como conceptos funcionales diferenciados.

La gestión completa del Desplazamiento no pertenece a `PRC-010`.

---

### 2.7. Frontera con comunicaciones

Una planificación o reprogramación podrá originar la necesidad de comunicar:

* Fecha prevista;
* cambio de Fecha;
* modificación organizativa;
* cancelación;
* nueva planificación;
* u otra información relevante.

`PRC-010` deberá conservar el hecho funcional que origine la comunicación.

La generación, envío, recepción y demás gestión propia de la comunicación deberán pertenecer al proceso especializado correspondiente.

La existencia de una comunicación no deberá sustituir la planificación o reprogramación que la originó.

---

### 2.8. Frontera temporal

La planificación deberá utilizar Fechas conforme a su significado funcional.

Deberán diferenciarse, cuando correspondan:

* Fecha prevista;
* Fecha reprogramada;
* Fecha efectiva;
* Fecha de cancelación;
* Fecha de decisión;
* Fecha de comunicación;
* y demás Fechas funcionales relevantes.

Una reprogramación posterior no deberá sobrescribir una Fecha efectiva histórica.

Tampoco deberá utilizarse una marca temporal técnica como sustituto de una Fecha funcional.

---

### 2.9. Frontera histórica

`PRC-010` deberá conservar información suficiente para interpretar la evolución temporal de una actividad.

Cuando una actividad haya sido reprogramada deberá poder reconstruirse, cuando resulte funcionalmente necesario:

* planificación anterior;
* nueva planificación;
* secuencia temporal;
* motivo o contexto de la modificación;
* relación con la actividad;
* y efectos relevantes producidos.

La conservación histórica no deberá depender exclusivamente de `Auditoria`.

Los conceptos funcionales deberán conservar por sí mismos la información necesaria para interpretar la planificación y sus cambios.

---

### 2.10. Principio de frontera del proceso

La frontera general de `PRC-010` deberá interpretarse conforme al siguiente principio:

**PRC-010 organiza temporalmente una actividad y conserva la evolución de dicha organización; no ejecuta la actividad ni sustituye los procesos responsables de sus consecuencias funcionales.**

Por tanto:

* planificación no equivale a actividad;
* planificación no equivale a realización;
* planificación no equivale a participación;
* planificación no equivale a Resultado;
* planificación no equivale a asignación de recursos;
* planificación no equivale a Desplazamiento;
* planificación no equivale a comunicación;
* reprogramación no equivale a modificación retroactiva;
* Fecha prevista no equivale a Fecha efectiva;
* y `Auditoria` no sustituye el histórico funcional de la planificación.

---

## 3. Objetivo del proceso

El objetivo de `PRC-010` es establecer un mecanismo funcional coherente para planificar temporalmente una actividad y modificar posteriormente dicha planificación cuando resulte necesario.

El proceso deberá garantizar que la planificación:

* corresponda a una actividad identificable;
* represente una previsión temporal;
* utilice las Fechas funcionales que correspondan;
* considere las restricciones temporales aplicables;
* considere las dependencias con otras actividades cuando existan;
* pueda considerar la disponibilidad necesaria de recursos;
* pueda considerar las necesidades temporales derivadas de un Desplazamiento;
* pueda ser modificada cuando cambien las circunstancias;
* conserve la evolución necesaria entre planificación inicial y reprogramaciones;
* permanezca diferenciada de la realización efectiva;
* no modifique retroactivamente hechos ya producidos;
* y mantenga la trazabilidad necesaria para interpretar su evolución.

La planificación deberá permitir responder, según el contexto, a cuestiones como:

* qué actividad debe organizarse;
* cuándo está previsto que se desarrolle;
* qué restricciones temporales condicionan dicha previsión;
* qué otras actividades pueden afectarla;
* qué disponibilidad resulta necesaria;
* si la planificación continúa siendo viable;
* si debe modificarse;
* cuál es la nueva previsión después de una reprogramación;
* y qué relación existe entre las distintas situaciones temporales conservadas.

El proceso deberá mantener diferenciados al menos los siguientes niveles:

**actividad**

→ actuación funcional cuya organización temporal resulta necesaria;

**planificación**

→ previsión temporal establecida para dicha actividad;

**reprogramación**

→ modificación posterior de la previsión temporal de la misma actividad;

**realización efectiva**

→ desarrollo real de la actividad;

**consecuencia funcional**

→ hecho producido por la realización o por otros procesos relacionados.

La planificación no deberá utilizarse para anticipar hechos que todavía no se hayan producido.

Por tanto:

* una Practica planificada no deberá considerarse realizada;
* una convocatoria planificada no deberá implicar participación;
* una actividad prevista no deberá generar por sí misma Resultado;
* una planificación no deberá acreditar cumplimiento académico;
* una reprogramación no deberá modificar una realización anterior;
* y una Fecha prevista no deberá sustituir una Fecha efectiva.

El objetivo final será disponer de una planificación temporal:

* válida;
* coherente;
* modificable;
* históricamente interpretable;
* relacionada con la actividad correspondiente;
* y suficientemente trazable para que los demás procesos puedan utilizarla sin confundir previsión y realidad.

---

## 4. Inicio

### 4.1. Inicio general

`PRC-010` se iniciará cuando una actividad requiera establecer o modificar su organización temporal.

El inicio podrá producirse porque:

* se cree una actividad que necesite planificación;
* una actividad existente todavía no disponga de planificación;
* resulte necesario establecer una nueva previsión temporal;
* cambien las condiciones que sustentaban una planificación anterior;
* aparezca un conflicto temporal;
* cambie una dependencia con otra actividad;
* cambie la disponibilidad necesaria;
* cambien las condiciones relacionadas con recursos;
* un Desplazamiento afecte a la viabilidad temporal;
* una circunstancia organizativa obligue a modificar la previsión;
* se produzca una cancelación de la planificación existente;
* o resulte necesaria una reprogramación por otra causa funcional válida.

---

### 4.2. Inicio de una planificación inicial

La planificación inicial deberá comenzar cuando exista una actividad identificada cuya realización futura necesite una previsión temporal.

Antes de establecer dicha planificación deberá poder determinarse, cuando corresponda:

* qué actividad se pretende planificar;
* cuál es su contexto;
* qué condiciones temporales le resultan aplicables;
* qué restricciones existen;
* qué dependencias deben considerarse;
* y qué información adicional resulta necesaria para comprobar su viabilidad.

La planificación no deberá crearse como hecho aislado sin relación con la actividad correspondiente.

---

### 4.3. Inicio de una reprogramación

Una reprogramación deberá comenzar cuando exista una planificación anterior que deba modificarse y la actividad continúe siendo funcionalmente la misma.

Podrán originar una reprogramación, entre otras circunstancias:

* indisponibilidad sobrevenida;
* conflicto temporal;
* modificación de otra actividad dependiente;
* cambio organizativo;
* necesidad de ajustar la secuencia de actividades;
* cambio en la disponibilidad de recursos;
* modificación relacionada con un Desplazamiento;
* imposibilidad de mantener la previsión anterior;
* o decisión funcional válida de modificar la planificación.

Antes de considerar una modificación como reprogramación deberá comprobarse que continúa tratándose de la misma actividad.

Si la modificación implica realmente una actividad funcionalmente diferente, no deberá utilizarse una reprogramación para ocultar la creación del nuevo hecho.

---

### 4.4. Condiciones mínimas de inicio

Para iniciar `PRC-010` deberá existir, como mínimo:

* una actividad identificable;
* un contexto funcional suficiente;
* necesidad de establecer o modificar una previsión temporal;
* y posibilidad de determinar las condiciones temporales relevantes.

Cuando se trate de una reprogramación deberá existir además una planificación anterior identificable.

---

### 4.5. Información inicial

El proceso podrá recibir, según el caso:

* actividad;
* contexto académico u organizativo;
* planificación anterior;
* Fechas previstas;
* restricciones temporales;
* dependencias;
* disponibilidad;
* recursos relacionados;
* información sobre Desplazamiento;
* condiciones normativas;
* Configuracion;
* decisiones organizativas;
* causas de modificación;
* y demás información necesaria para determinar una planificación viable.

La existencia de dicha información no deberá implicar que toda ella pertenezca funcionalmente a `PRC-010`.

El proceso deberá utilizarla respetando la responsabilidad del concepto o proceso del que proceda.

---

### 4.6. Inicio provocado por otro proceso

`PRC-010` podrá ser requerido por otro proceso cuando este necesite organizar temporalmente una actividad.

El proceso solicitante deberá conservar su propia responsabilidad funcional.

Por tanto, la invocación de `PRC-010` no deberá transferirle responsabilidades como:

* realizar una Practica;
* gestionar una convocatoria;
* registrar una participación;
* asignar recursos;
* gestionar un Desplazamiento;
* generar una comunicación;
* producir un Resultado;
* ni determinar una situación académica.

`PRC-010` deberá limitarse a la responsabilidad de planificación y reprogramación que le corresponde.

---

## 5. Resultado

### 5.1. Resultado general

El resultado de `PRC-010` deberá ser una situación de planificación temporal válida e interpretable para la actividad correspondiente.

Según el caso, el resultado podrá consistir en:

* planificación inicial establecida;
* planificación mantenida sin cambios;
* planificación reprogramada;
* planificación cancelada;
* imposibilidad de establecer una planificación válida;
* o necesidad de actuación adicional antes de poder completar la planificación.

---

### 5.2. Resultado de una planificación inicial

Cuando el proceso finalice con una planificación inicial válida deberá quedar determinado, cuando corresponda:

* qué actividad ha sido planificada;
* cuál es su contexto;
* qué Fecha o Fechas previstas se han establecido;
* qué restricciones temporales se han considerado;
* qué dependencias resultan relevantes;
* qué condiciones afectan a su viabilidad;
* y qué relaciones funcionales deben conservarse.

La planificación deberá poder ser utilizada posteriormente por los procesos relacionados sin interpretarse como realización efectiva.

---

### 5.3. Resultado de una reprogramación

Cuando el proceso finalice con una reprogramación válida deberá quedar determinada una nueva previsión temporal para la actividad.

Deberá conservarse información suficiente para interpretar:

* qué actividad continúa siendo objeto de planificación;
* cuál era la planificación anterior;
* cuál es la nueva planificación;
* qué cambio se ha producido;
* cuándo resulte necesario, qué circunstancia justificó la modificación;
* y qué consecuencias organizativas deban ser tratadas por otros procesos.

La reprogramación no deberá alterar retroactivamente hechos efectivos anteriores.

---

### 5.4. Resultado sin modificación

El proceso podrá concluir sin modificar la planificación cuando, después de revisar las circunstancias, se determine que la previsión existente continúa siendo válida.

La mera solicitud o evaluación de una posible reprogramación no deberá implicar necesariamente que la planificación deba cambiar.

---

### 5.5. Resultado de cancelación

Cuando una planificación deje de ser válida y la actividad no deba mantenerse en la previsión existente podrá ser necesario representar su cancelación.

La cancelación de una planificación deberá mantenerse diferenciada de:

* eliminación de la actividad;
* realización de la actividad;
* anulación de un hecho histórico;
* cancelación de una convocatoria oficial cuando esta constituya otro hecho funcional;
* y eliminación de antecedentes.

Cuando la actividad deba continuar pero todavía no pueda establecerse una nueva previsión, deberá poder diferenciarse la cancelación de la planificación anterior de una futura reprogramación.

---

### 5.6. Imposibilidad de planificación

`PRC-010` podrá finalizar sin planificación válida cuando no resulte posible determinar una previsión temporal que satisfaga las condiciones necesarias.

Podrán producir esta situación, entre otras causas:

* conflicto temporal no resoluble;
* ausencia de disponibilidad necesaria;
* dependencia todavía no determinada;
* información insuficiente;
* restricción temporal incompatible;
* imposibilidad derivada de recursos;
* imposibilidad relacionada con Desplazamiento;
* o condición funcional pendiente.

La imposibilidad de planificación no deberá interpretarse automáticamente como cancelación definitiva de la actividad.

---

### 5.7. Consecuencias posteriores

Una planificación o reprogramación podrá originar actuaciones posteriores relacionadas con:

* asignación o revisión de recursos;
* Desplazamiento;
* comunicaciones;
* preparación de actividades;
* convocatorias;
* prácticas;
* participantes;
* u otros procesos relacionados.

Dichas consecuencias deberán gestionarse mediante sus procesos correspondientes.

`PRC-010` deberá conservar únicamente las relaciones necesarias para mantener la coherencia funcional y la trazabilidad.

---

### 5.8. Resultado histórico

Al finalizar el proceso deberá conservarse información suficiente para interpretar la situación temporal de la actividad.

Cuando existan varias planificaciones o reprogramaciones deberá poder determinarse, conforme al modelo funcional finalmente adoptado:

* cuál fue la planificación inicial;
* qué modificaciones se produjeron;
* cuál fue su secuencia;
* cuál resultó posteriormente aplicable;
* y qué relación mantuvieron con los hechos efectivos.

No deberá dependerse exclusivamente de `Auditoria` para reconstruir dicha evolución.

---

## 6. Participantes

### 6.1. Participante principal

El participante funcional principal de `PRC-010` será el `Gestor`, como responsable ordinario de organizar y coordinar la planificación y reprogramación de las actividades dentro del ámbito funcional actualmente documentado.

La actuación del `Gestor` continuará sujeta a la autorización efectiva y a las condiciones aplicables al contexto, la Empresa, la actividad y la Configuracion.

La posible intervención de un `Instructor` u otro participante en operaciones especializadas no deberá confundirse con la responsabilidad general de planificación y coordinación. Cuando una Empresa permita que un Instructor realice determinadas actuaciones académicas u operativas, dicha capacidad deberá documentarse en el caso de uso que corresponda y no convertirá automáticamente al Instructor en actor principal de `PRC-010`.

`Administrador del Sistema` no deberá utilizarse como actor de planificación ordinaria por el solo hecho de disponer de capacidades elevadas de administración.

---

### 6.2. Usuario

Un `Usuario` podrá intervenir cuando la planificación o reprogramación sea realizada mediante el sistema.

Cuando la operación esté protegida deberá comprobarse la autorización efectiva correspondiente.

Deberán mantenerse diferenciados:

* Usuario que ejecuta la operación;
* responsable funcional de la decisión;
* participante en la actividad;
* y entidad afectada por la planificación.

Una misma persona podrá asumir más de una de estas funciones cuando las reglas aplicables lo permitan, pero los significados funcionales deberán permanecer diferenciados.

---

### 6.3. Responsable de la actividad

La actividad planificada podrá disponer de una persona, entidad o contexto responsable.

Dicho responsable podrá aportar o condicionar información necesaria para determinar:

* disponibilidad;
* restricciones;
* necesidades temporales;
* dependencias;
* prioridad;
* o viabilidad.

La responsabilidad sobre la actividad no deberá confundirse automáticamente con la autorización para modificar su planificación.

---

### 6.4. Alumno

Un Alumno podrá resultar afectado por la planificación cuando la actividad forme parte de su recorrido académico.

La planificación no deberá modificar por sí misma:

* su participación;
* su situación académica;
* sus Resultados;
* sus antecedentes;
* ni el cumplimiento de requisitos.

Cuando sea necesario comunicarle una planificación o reprogramación deberá intervenir el proceso de comunicación correspondiente.

---

### 6.5. Instructor

Un Instructor podrá intervenir cuando una actividad requiera su participación o disponibilidad.

Su disponibilidad podrá constituir una condición relevante para determinar la viabilidad temporal.

La consideración de dicha disponibilidad dentro de `PRC-010` no deberá sustituir la asignación funcional del Instructor cuando esta pertenezca a otro proceso.

---

### 6.6. Personal y otros participantes

Podrán intervenir otros miembros de Personal u otros participantes cuando:

* sean necesarios para desarrollar la actividad;
* su disponibilidad afecte a la planificación;
* deban autorizar una actuación;
* sean responsables de una decisión;
* o deban conocer posteriormente la planificación.

La intervención concreta dependerá de la naturaleza de la actividad.

---

### 6.7. Empresa

La Empresa podrá actuar como contexto organizativo de la planificación.

Podrán depender de ella:

* Configuracion;
* disponibilidad;
* recursos;
* responsables;
* restricciones;
* criterios organizativos;
* y demás condiciones aplicables.

La pertenencia a una Empresa no deberá implicar automáticamente que toda planificación utilice las mismas condiciones.

---

### 6.8. Recursos relacionados

Los recursos necesarios para desarrollar una actividad podrán intervenir indirectamente en `PRC-010` mediante su disponibilidad y restricciones temporales.

Podrán resultar relevantes, según el contexto:

* instalaciones;
* espacios;
* Buque;
* medios materiales;
* equipos;
* Personal;
* y otros recursos necesarios.

`PRC-010` deberá utilizar la información necesaria para comprobar la viabilidad temporal.

La asignación funcional de dichos recursos deberá mantenerse fuera del proceso cuando corresponda a `PRC-011`.

---

### 6.9. Participantes relacionados con Desplazamiento

Cuando la actividad requiera Desplazamiento podrán resultar relevantes:

* personas desplazadas;
* recursos transportados;
* origen;
* destino;
* duración;
* disponibilidad temporal;
* y demás condiciones que afecten a la planificación.

`PRC-010` deberá considerar únicamente la información necesaria para determinar la viabilidad temporal.

La gestión del Desplazamiento deberá permanecer en su proceso especializado.

---

### 6.10. Sistema

El sistema deberá permitir:

* identificar la actividad;
* consultar la información temporal necesaria;
* establecer la planificación;
* comprobar restricciones conocidas;
* detectar incoherencias cuando sea posible;
* registrar una reprogramación;
* conservar las relaciones funcionales necesarias;
* diferenciar previsión y hecho efectivo;
* y mantener la trazabilidad histórica.

El sistema no deberá deducir automáticamente que una actividad ha sido realizada por el mero hecho de alcanzar o superar una Fecha planificada.

Tampoco deberá transformar automáticamente una reprogramación en modificación de hechos históricos.

---

### 6.11. Procesos relacionados como participantes funcionales

Otros procesos podrán proporcionar o consumir información relacionada con `PRC-010`.

Podrán intervenir especialmente procesos responsables de:

* preparación de Actas;
* prácticas;
* convocatorias de Examen;
* asignación de recursos;
* Desplazamientos;
* comunicaciones;
* y cierre de Actas.

La interacción deberá conservar la separación de responsabilidades.

`PRC-010` deberá ser responsable de:

**la organización temporal y su evolución.**

Cada proceso especializado deberá continuar siendo responsable de:

**su propio hecho funcional.**

---

### 6.12. Principio de participación

La participación en `PRC-010` deberá interpretarse conforme al siguiente principio:

**intervenir en la planificación de una actividad no equivale necesariamente a participar en la realización de dicha actividad.**

Por tanto:

* responsable de planificación no equivale necesariamente a responsable de ejecución;
* Usuario que registra no equivale necesariamente a responsable funcional;
* Alumno afectado no equivale a planificador;
* Instructor necesario no equivale automáticamente a Instructor asignado;
* recurso considerado no equivale a recurso asignado;
* y destinatario de una comunicación no equivale a participante en la decisión de reprogramación.

---

## 7. Información y conceptos implicados

### 7.1. Actividad

Actividad representa el hecho, actuación o contexto funcional cuya organización temporal necesita gestionarse.

La actividad deberá conservar su propia identidad independientemente de la planificación utilizada para coordinarla.

Podrán requerir planificación, entre otros contextos admitidos por el dominio:

* `ActaPractica`;
* Examen;
* `TituloConvocatoriaExamen`;
* Desplazamiento;
* sesiones formativas;
* mantenimiento;
* inspecciones;
* reuniones;
* citas;
* actividades administrativas;
* y otros hechos que necesiten organización temporal.

La actividad no deberá transformarse conceptualmente en `EventoCalendario`.

Por tanto:

* `ActaPractica` seguirá siendo `ActaPractica`;
* Desplazamiento seguirá siendo Desplazamiento;
* `TituloConvocatoriaExamen` seguirá conservando su significado propio;
* y cualquier otro hecho funcional deberá permanecer independiente de su representación operativa en calendario.

---

### 7.2. Planificación

Planificación representa la organización prevista de:

* actividades;
* participantes;
* lugares;
* recursos;
* tiempos;
* y demás condiciones necesarias

para desarrollar un hecho del dominio.

La planificación representa:

**lo que se espera que ocurra.**

Deberá mantenerse diferenciada de:

**lo que realmente ocurrió.**

Podrá considerar, según corresponda:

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
* tiempos de traslado;
* posibles incompatibilidades;
* y demás condiciones necesarias.

La planificación no deberá sustituir la realización efectiva de la actividad.

---

### 7.3. EventoCalendario

`EventoCalendario` representa una actividad, acontecimiento o planificación que necesita ser gestionada operativamente dentro del calendario.

Constituye el principal concepto de coordinación temporal utilizado por `PRC-010` cuando la complejidad de la planificación requiera gestionar conjuntamente:

* Fechas;
* duración;
* participantes;
* recursos;
* lugares;
* Estado;
* disponibilidad;
* incompatibilidades;
* Recordatorios;
* Notificaciones;
* y demás información operativa necesaria.

`EventoCalendario` no deberá sustituir:

* la actividad funcional que lo origina;
* sus Fechas funcionales;
* la realización efectiva;
* ni los demás hechos del dominio relacionados.

Una misma actividad podrá originar más de un `EventoCalendario` cuando resulte necesario coordinar:

* momentos distintos;
* recursos diferentes;
* participantes con planificaciones no coincidentes;
* actividades auxiliares;
* o contextos temporales diferentes.

La existencia de varios `EventoCalendario` relacionados con una misma actividad no deberá duplicar el hecho funcional de origen.

---

### 7.4. Relación entre actividad y EventoCalendario

Deberá conservarse la relación funcional entre `EventoCalendario` y el concepto que origina la planificación.

Esta relación deberá permitir determinar:

* qué actividad está siendo planificada;
* qué evento corresponde a dicha planificación;
* si existen varios eventos relacionados;
* qué finalidad de coordinación tiene cada uno;
* y cómo se relacionan las Fechas operativas con el hecho funcional correspondiente.

La representación técnica de dicha relación no pertenece a `PRC-010`.

El proceso deberá establecer únicamente su necesidad funcional.

---

### 7.5. Reprogramación

Reprogramación representa la modificación de una planificación temporal previamente establecida.

Podrá afectar:

* a un `EventoCalendario`;
* o a otro concepto planificable del dominio cuando corresponda.

La reprogramación deberá conservar suficiente trazabilidad para determinar, cuando resulte necesario:

* planificación anterior;
* nueva planificación;
* Fechas funcionales correspondientes;
* motivo;
* Usuario o proceso que realizó la modificación cuando proceda;
* participantes afectados;
* recursos afectados;
* lugares afectados;
* y comunicaciones derivadas.

La reprogramación no deberá borrar ni reinterpretar automáticamente:

* Fechas históricas;
* asignaciones que ya hayan tenido efecto;
* realizaciones efectivas;
* Resultados;
* participaciones históricas;
* ni demás información funcional consolidada.

---

### 7.6. Fecha

`Fecha` constituye el mecanismo conceptual común para representar los hechos temporales funcionales del dominio.

`PRC-010` deberá utilizar `Fecha` para representar los momentos relevantes de planificación y reprogramación.

Un `EventoCalendario` podrá disponer, según corresponda, de Fechas como:

* inicio previsto;
* fin previsto;
* inicio confirmado;
* fin confirmado;
* inicio efectivo;
* fin efectivo;
* cancelación;
* y otros momentos funcionales relevantes.

La existencia de estos ejemplos no deberá interpretarse como un catálogo técnico cerrado.

Las Fechas aplicables deberán determinarse mediante las clasificaciones y reglas del dominio.

---

### 7.7. Tipo de Fecha

Toda Fecha funcional deberá disponer del `Tipo` necesario para determinar su significado dentro del contexto correspondiente.

`Tipo` deberá permitir diferenciar funcionalmente, entre otros significados que resulten aplicables:

* previsión;
* confirmación;
* efectividad;
* cancelación;
* inicio;
* fin;
* u otros hechos temporales.

La clasificación deberá mantenerse extensible.

No deberá introducirse un atributo temporal específico para cada posible significado cuando el hecho pueda representarse correctamente mediante `Fecha` y `Tipo`, salvo que exista una decisión conceptual expresamente documentada que determine lo contrario.

---

### 7.8. Multiplicidad histórica de Fechas

Una actividad o `EventoCalendario` podrá disponer de múltiples Fechas.

También podrán conservarse varias Fechas del mismo `Tipo` cuando correspondan a hechos históricos diferentes.

Por ejemplo, una sucesión de reprogramaciones podrá requerir conservar distintas Fechas previstas correspondientes a momentos diferentes de la evolución de la planificación.

No deberá establecerse desde `PRC-010` una unicidad general:

`concepto + Tipo de Fecha`

cuando dicha unicidad impida conservar el histórico funcional necesario.

---

### 7.9. Fecha prevista

Fecha prevista representa un momento temporal correspondiente a la planificación.

Deberá mantenerse diferenciada de:

* Fecha confirmada;
* Fecha efectiva;
* Fecha oficial;
* y cualquier otro significado temporal aplicable.

Una Fecha prevista podrá modificarse mediante reprogramación.

Su modificación no deberá alterar automáticamente una Fecha efectiva ya consolidada.

---

### 7.10. Fecha confirmada

Cuando el dominio necesite diferenciar una previsión todavía provisional de una planificación ya confirmada deberá conservarse dicha diferencia mediante las Fechas y clasificaciones aplicables.

La confirmación de una planificación no deberá implicar que la actividad haya sido realizada.

**confirmado**

no equivale a

**efectivo**.

---

### 7.11. Fecha efectiva

Fecha efectiva representa el momento correspondiente a un hecho realmente producido.

La Fecha efectiva deberá conservarse dentro del concepto funcional al que pertenezca.

Una reprogramación posterior no deberá:

* sobrescribirla;
* reinterpretarla;
* ni sustituirla

por una nueva Fecha prevista.

La existencia de una planificación posterior no deberá modificar la realidad histórica ya consolidada.

---

### 7.12. Fecha oficial

Cuando una Fecha haya sido determinada por:

* una administración;
* un organismo competente;
* `TituloConvocatoriaExamen`;
* u otra fuente con carácter oficial

deberá poder diferenciarse de una Fecha establecida únicamente por necesidades organizativas.

Una reprogramación operativa de `PRC-010` no deberá modificar automáticamente una Fecha oficial.

Cuando una Fecha oficial deba cambiar realmente deberá intervenir el proceso responsable del hecho funcional correspondiente.

---

### 7.13. Fecha individual

Cuando la planificación específica de un `AlumnoActa` pueda diferir de la planificación general de la Acta deberá poder conservarse dicha variación de forma individual.

La planificación individual no deberá modificar automáticamente:

* la planificación general;
* las Fechas de otros `AlumnoActa`;
* ni la situación de los demás participantes.

Deberán mantenerse diferenciados:

**contexto general**

y

**contexto individual**.

---

### 7.14. Plazo

Plazo representa un periodo o límite temporal dentro del cual debe realizarse una actuación determinada.

Un Plazo deberá conservar relación con el hecho, requisito o proceso que lo origina.

Podrá derivarse, entre otros contextos, de:

* Normativa;
* `TituloConvocatoriaExamen`;
* Acta;
* Documento;
* `AlumnoActa`;
* Pago;
* `ObligacionEconomica`;
* Practica;
* evaluación;
* vigencia;
* o procedimiento administrativo.

`PRC-010` podrá necesitar considerar un Plazo para determinar una planificación viable.

La planificación no deberá modificar el Plazo cuando este proceda de otro hecho funcional.

---

### 7.15. Participante de la planificación

Un `EventoCalendario` podrá relacionarse con las Personas necesarias para la actividad.

Podrán participar, según el contexto:

* Persona;
* Alumno;
* Instructor;
* Personal;
* y otros participantes admitidos.

La relación con la planificación deberá permitir conocer cuándo una Persona queda comprometida temporalmente con una actividad.

La participación prevista deberá mantenerse diferenciada de la participación efectiva cuando ambos hechos tengan significado diferente.

---

### 7.16. Lugar

La planificación podrá necesitar determinar o considerar el lugar relacionado con la actividad.

Podrán intervenir, según corresponda:

* Centro;
* `LugarPractica`;
* `LugarExamen`;
* instalaciones;
* u otros lugares admitidos por el dominio.

La planificación deberá permitir comprobar la compatibilidad temporal y funcional del lugar cuando resulte necesaria.

La relación de un lugar con `EventoCalendario` no deberá sustituir su relación funcional con el hecho del dominio cuando esta deba existir independientemente.

---

### 7.17. Recurso

Un Recurso representa un elemento utilizado dentro del contexto de una actividad sin perder su naturaleza propia.

Podrán actuar como recursos, según corresponda:

* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* instalaciones;
* equipamiento;
* y otros elementos admitidos.

La consideración de un elemento como Recurso dentro de una planificación no deberá sustituir las condiciones propias del concepto original.

Por ejemplo:

* un Instructor deberá continuar cumpliendo sus condiciones propias;
* un Buque deberá continuar siendo adecuado para la función prevista;
* un Vehiculo deberá continuar satisfaciendo sus requisitos aplicables;
* y cualquier otro recurso deberá conservar su significado específico.

---

### 7.18. Disponibilidad

Disponibilidad representa la posibilidad de utilizar un participante, lugar o Recurso dentro de un periodo y contexto determinados.

La existencia de un Recurso no deberá implicar disponibilidad permanente.

La disponibilidad deberá considerarse:

* contextual;
* temporal;
* y dependiente de la actividad.

Podrá verse afectada, entre otros aspectos, por:

* Fechas funcionales;
* `EventoCalendario`;
* planificación previa;
* participación en otras actividades;
* Desplazamiento;
* mantenimiento;
* inspecciones;
* averías;
* reservas;
* Estado;
* capacitación;
* condiciones administrativas;
* ámbito territorial;
* características técnicas;
* compatibilidad;
* tiempos de preparación;
* tiempos de traslado;
* retorno;
* descarga;
* y demás restricciones específicas.

---

### 7.19. Periodo de ocupación de un Recurso

La disponibilidad deberá considerar el periodo completo durante el que el Recurso permanezca comprometido.

No deberá limitarse necesariamente a la duración principal de la actividad.

Podrán resultar relevantes:

* preparación;
* carga;
* Desplazamiento de ida;
* utilización;
* Desplazamiento de regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* y otras operaciones necesarias.

Por tanto, un Recurso no deberá considerarse disponible únicamente porque la actividad principal todavía no haya comenzado o ya haya finalizado.

---

### 7.20. Compatibilidad

Compatibilidad representa la capacidad de combinar dentro de una planificación:

* actividad;
* participantes;
* recursos;
* lugares;
* Fechas;
* dependencias;
* y demás condiciones necesarias

sin producir una incompatibilidad funcional o temporal.

La disponibilidad por sí sola no deberá implicar compatibilidad.

Un Recurso podrá encontrarse temporalmente libre y, aun así, no resultar adecuado para la actividad prevista.

---

### 7.21. Conflicto temporal

Un conflicto temporal existirá cuando dos o más necesidades de planificación resulten incompatibles dentro del mismo periodo o contexto.

Podrá afectar a:

* Persona;
* Instructor;
* Alumno;
* Recurso;
* lugar;
* Desplazamiento;
* actividad dependiente;
* o cualquier otro elemento temporalmente comprometido.

La detección del conflicto deberá provocar la revisión de la planificación correspondiente.

No deberá modificarse automáticamente una planificación sin conservar la decisión funcional que determine cómo resolver el conflicto.

---

### 7.22. Dependencia entre actividades

Una actividad podrá depender temporalmente de otra cuando su planificación necesite considerar:

* finalización previa;
* inicio previo;
* disponibilidad posterior;
* preparación;
* secuencia;
* Desplazamiento;
* utilización compartida de recursos;
* u otra relación temporal relevante.

La modificación de una actividad podrá requerir revisar las actividades dependientes.

Una dependencia temporal no deberá implicar necesariamente que ambas actividades sean el mismo hecho funcional.

---

### 7.23. Desplazamiento

Desplazamiento representa el movimiento funcional de Personas o recursos cuando dicho movimiento deba conservarse como hecho propio del dominio.

Un Desplazamiento podrá disponer de planificación propia mediante `EventoCalendario`.

Su planificación podrá ser diferente de la planificación de la actividad que lo origina.

Por ejemplo:

`ActaPractica`

y

`Desplazamiento`

podrán disponer de EventosCalendario distintos cuando sus periodos no coincidan.

`PRC-010` deberá considerar los tiempos de Desplazamiento cuando afecten a:

* disponibilidad;
* secuencia;
* compatibilidad;
* o viabilidad temporal.

La planificación del Desplazamiento no deberá sustituir su gestión funcional mediante el proceso correspondiente.

---

### 7.24. Estado de EventoCalendario

`EventoCalendario` podrá disponer de Estado cuando resulte necesario representar su situación funcional.

El dominio admite que un EventoCalendario pueda evolucionar mediante actuaciones como:

* creación;
* modificación;
* confirmación;
* reprogramación;
* cancelación;
* finalización;
* o archivo.

Estas actuaciones no deberán presuponer desde `PRC-010` una enumeración técnica cerrada de valores de Estado.

La clasificación concreta deberá mantenerse conforme al modelo de dominio y a los mecanismos generales aplicables.

Estado no deberá sustituir:

* Fecha;
* planificación;
* realización;
* motivo;
* ni histórico funcional.

---

### 7.25. Motivo de reprogramación

Cuando resulte necesario comprender por qué una planificación fue modificada deberá poder conservarse el motivo o contexto funcional de la reprogramación.

El dominio no deberá presuponer un catálogo cerrado de motivos salvo que posteriormente sea definido por la fuente documental responsable.

El motivo deberá mantenerse diferenciado de:

* Estado;
* Fecha;
* Usuario;
* planificación anterior;
* y nueva planificación.

---

### 7.26. Recordatorio

Recordatorio representa una actuación destinada a recordar un hecho, actividad o condición temporal.

Una planificación podrá generar la necesidad de uno o más Recordatorios.

La existencia de `EventoCalendario` no deberá implicar automáticamente que deba existir un Recordatorio.

Cuando una reprogramación afecte a un Recordatorio pendiente deberá comprobarse si este:

* continúa siendo válido;
* debe modificarse;
* o debe cancelarse.

Recordatorio no deberá convertirse en fuente principal de la Fecha o planificación que lo origina.

---

### 7.27. Notificacion

Notificacion representa el hecho comunicativo generado cuando resulte necesario informar sobre una situación del dominio.

Una planificación o reprogramación podrá originar Notificaciones relacionadas con cambios relevantes.

La Notificacion deberá mantenerse diferenciada de:

* actividad;
* `EventoCalendario`;
* Fecha;
* planificación;
* y reprogramación.

La Notificacion no deberá constituir la fuente funcional de la planificación.

Cuando una reprogramación afecte a una Notificacion pendiente deberá revisarse si continúa siendo válida o necesita una nueva actuación comunicativa.

---

### 7.28. Planificación general e individual

Deberá poder diferenciarse, cuando corresponda, entre:

* planificación general de la Acta;
* planificación de un grupo;
* planificación asociada a un Recurso;
* planificación logística;
* y planificación individual de un `AlumnoActa`.

Una planificación individual podrá diferir de la general cuando dicha variación esté permitida.

La modificación de una planificación individual no deberá afectar automáticamente a la planificación de los demás participantes.

---

### 7.29. Planificación de recursos

Un Recurso podrá disponer de planificación específica cuando resulte necesario coordinar su utilización.

La planificación asociada al Recurso deberá permitir determinar:

* periodos comprometidos;
* actividades relacionadas;
* incompatibilidades;
* preparación;
* Desplazamientos;
* y demás condiciones temporales relevantes.

La existencia de un `EventoCalendario` asociado a un Recurso no deberá sustituir la asignación funcional del Recurso a la actividad cuando dicha asignación corresponda a otro concepto o proceso.

---

### 7.30. Planificación logística

Las actividades logísticas podrán requerir planificación diferenciada de la actividad principal.

Podrán existir EventosCalendario asociados específicamente a:

* Desplazamiento;
* preparación;
* utilización de Vehiculo;
* utilización de Remolque;
* transporte de Buque;
* mantenimiento;
* inspección;
* carga;
* descarga;
* u otras operaciones necesarias.

La planificación logística deberá contribuir a determinar la disponibilidad real de Personas y recursos durante todo el periodo comprometido.

---

### 7.31. Planificación anterior

Planificación anterior representa la previsión que resultaba vigente o aplicable antes de una reprogramación.

Cuando tenga relevancia funcional o histórica deberá conservarse información suficiente para conocerla.

No deberá eliminarse únicamente porque exista una planificación posterior.

---

### 7.32. Nueva planificación

Nueva planificación representa la previsión resultante después de una reprogramación.

Deberá conservar su relación con:

* actividad;
* planificación anterior cuando corresponda;
* Fechas;
* participantes;
* recursos;
* lugares;
* y demás elementos afectados.

La nueva planificación no deberá modificar retroactivamente el significado de la anterior.

---

### 7.33. Secuencia de reprogramaciones

Una actividad podrá ser reprogramada más de una vez.

Cuando resulte necesario deberá poder reconstruirse la secuencia entre:

`planificación inicial`

→

`primera reprogramación`

→

`segunda reprogramación`

→

`...`

→

`planificación posterior`

La existencia de una nueva planificación no deberá borrar automáticamente las anteriores.

La estrategia concreta mediante la que se represente dicha secuencia deberá mantenerse como decisión del modelo conceptual y de persistencia correspondiente.

---

### 7.34. Configuracion

`Configuracion` podrá proporcionar valores o criterios propuestos cuando el contexto correspondiente admita valores configurables.

Un valor procedente de Configuracion deberá considerarse una propuesta o valor aplicable según las reglas correspondientes.

Su existencia no deberá sustituir automáticamente una decisión funcional concreta.

Cuando un valor configurado sea aceptado para una planificación deberá generarse o conservarse el hecho funcional efectivo correspondiente.

`PRC-010` no deberá utilizar Configuracion como sustituto de:

* Fecha;
* `EventoCalendario`;
* asignación;
* disponibilidad;
* ni decisión de reprogramación.

---

### 7.35. Realización efectiva

Realización efectiva representa lo que realmente ocurrió.

Deberá mantenerse separada de la planificación aunque ambas puedan coincidir temporalmente.

La comparación entre:

* previsto;
* confirmado;
* modificado;
* y efectivo

podrá resultar necesaria para interpretar posteriormente la evolución de la actividad.

Una diferencia entre previsión y realización no deberá corregirse modificando retrospectivamente la planificación histórica.

---

### 7.36. Histórico funcional

El histórico funcional de la planificación deberá permitir reconstruir, cuando resulte necesario:

* actividad de origen;
* EventosCalendario relacionados;
* Fechas previstas;
* Fechas confirmadas;
* Fechas efectivas;
* planificación anterior;
* nuevas planificaciones;
* reprogramaciones;
* participantes afectados;
* recursos afectados;
* lugares afectados;
* disponibilidad;
* dependencias;
* motivos;
* y consecuencias comunicativas u organizativas relevantes.

La reconstrucción no deberá depender exclusivamente de `Auditoria`.

---

### 7.37. Auditoria

`Auditoria` podrá registrar las actuaciones técnicas o funcionales que correspondan conforme a las reglas generales del dominio.

Sin embargo:

**Auditoria no sustituye la información funcional de planificación.**

No deberá dependerse exclusivamente de Auditoria para reconstruir:

* qué se planificó;
* para qué actividad;
* qué Fecha estaba prevista;
* qué reprogramación se produjo;
* cuál fue la planificación posterior;
* qué recursos resultaron afectados;
* ni qué ocurrió finalmente.

---

### 7.38. Principio conceptual de planificación

Los conceptos implicados en `PRC-010` deberán interpretarse conforme al siguiente principio:

**la planificación organiza lo que se espera que ocurra; el hecho funcional conserva lo que realmente existe o ocurrió.**

Por tanto:

* `EventoCalendario` no sustituye a la actividad;
* Fecha no sustituye a `EventoCalendario`;
* planificación no sustituye a realización;
* reprogramación no sustituye al histórico;
* Estado no sustituye a Fecha;
* Recordatorio no sustituye a planificación;
* Notificacion no sustituye al hecho comunicado;
* disponibilidad no equivale a asignación;
* Recurso no pierde su naturaleza propia;
* Desplazamiento no se confunde con la actividad que lo origina;
* Configuracion no sustituye la decisión funcional;
* y `Auditoria` no sustituye la trazabilidad del dominio.

---

## 8. Actividades principales

### 8.1. Identificar la actividad

Deberá identificarse la actividad cuyo contexto temporal necesita ser planificado o reprogramado.

La actividad deberá conservar su identidad funcional propia.

No deberá crearse un `EventoCalendario` sin poder determinar el hecho o contexto funcional que origina la planificación.

---

### 8.2. Identificar el contexto funcional

Deberá determinarse el contexto en el que se desarrolla la actividad.

Podrán resultar relevantes, según corresponda:

* Acta;
* `AlumnoActa`;
* `ActaPractica`;
* `TituloConvocatoriaExamen`;
* Examen;
* Desplazamiento;
* Recurso;
* lugar;
* Empresa;
* Configuracion;
* u otros conceptos relacionados.

El contexto deberá utilizarse para interpretar correctamente las condiciones temporales aplicables.

---

### 8.3. Determinar si la actividad requiere planificación

Deberá comprobarse si la actividad necesita planificación temporal mediante `EventoCalendario`.

La mera existencia de una Fecha no deberá implicar automáticamente la necesidad de crear un `EventoCalendario`.

Deberá utilizarse cuando resulte necesario coordinar información operativa como:

* Fechas;
* duración;
* participantes;
* recursos;
* lugares;
* disponibilidad;
* Recordatorios;
* Notificaciones;
* u otras condiciones de planificación.

---

### 8.4. Identificar la planificación existente

Cuando se trate de una modificación deberá identificarse la planificación anterior.

Deberá poder determinarse, cuando corresponda:

* qué `EventoCalendario` representa la planificación;
* qué Fechas se encontraban previstas;
* qué participantes estaban relacionados;
* qué recursos estaban comprometidos;
* qué lugares estaban previstos;
* y qué otras condiciones operativas resultaban aplicables.

No deberá iniciarse una reprogramación sin poder identificar suficientemente la planificación que pretende modificarse.

---

### 8.5. Determinar las Fechas necesarias

Deberán identificarse las Fechas funcionales necesarias para representar la planificación.

Podrán corresponder, cuando resulte aplicable, a:

* inicio previsto;
* fin previsto;
* inicio confirmado;
* fin confirmado;
* cancelación;
* u otros momentos funcionales relevantes.

La clasificación deberá realizarse mediante `Tipo`.

No deberá presuponerse un catálogo técnico cerrado desde `PRC-010`.

---

### 8.6. Determinar la duración prevista

Cuando resulte necesario deberá determinarse el periodo durante el que se prevé desarrollar la actividad.

La duración deberá ser coherente con:

* Fechas previstas;
* naturaleza de la actividad;
* tiempos de preparación;
* tiempos de utilización;
* Desplazamientos;
* y demás condiciones temporales aplicables.

---

### 8.7. Identificar participantes afectados

Cuando la planificación dependa de Personas deberán identificarse los participantes relevantes.

Podrán intervenir:

* Alumno;
* Instructor;
* Personal;
* otras Personas;
* u otros participantes admitidos por el dominio.

Deberá comprobarse la información necesaria para interpretar su disponibilidad y compatibilidad temporal.

La planificación prevista no deberá confundirse con participación efectiva.

---

### 8.8. Identificar lugares necesarios

Cuando la actividad necesite un lugar deberá identificarse el contexto espacial relevante.

Podrán intervenir, según corresponda:

* Centro;
* `LugarPractica`;
* `LugarExamen`;
* instalaciones;
* u otros lugares admitidos.

Deberá comprobarse su compatibilidad temporal cuando resulte necesario.

---

### 8.9. Identificar recursos necesarios

Cuando la actividad requiera recursos deberá identificarse qué elementos resultan necesarios para evaluar la viabilidad de la planificación.

Podrán actuar como recursos, según corresponda:

* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* instalaciones;
* equipamiento;
* y otros conceptos admitidos.

La consideración del recurso dentro de la planificación no deberá sustituir su asignación funcional.

---

### 8.10. Determinar el periodo completo de disponibilidad

La disponibilidad de los recursos deberá evaluarse durante todo el periodo en el que permanezcan comprometidos.

Deberán considerarse, cuando corresponda:

* preparación;
* carga;
* Desplazamiento de ida;
* utilización;
* Desplazamiento de regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* y demás operaciones necesarias.

No deberá considerarse disponible un recurso únicamente porque la actividad principal todavía no haya comenzado o ya haya finalizado.

---

### 8.11. Comprobar disponibilidad

Deberá comprobarse si los participantes, recursos y lugares necesarios se encuentran disponibles durante el periodo correspondiente.

La disponibilidad deberá evaluarse conforme al contexto.

Podrá depender de:

* planificación previa;
* otras actividades;
* mantenimiento;
* inspecciones;
* averías;
* reservas;
* Estado;
* capacitación;
* condiciones administrativas;
* características técnicas;
* compatibilidad;
* y demás restricciones aplicables.

---

### 8.12. Comprobar compatibilidad

Además de la disponibilidad deberá comprobarse la compatibilidad de los elementos necesarios con las condiciones previstas de la actividad.

Un recurso temporalmente disponible podrá no resultar adecuado.

Deberán mantenerse diferenciadas:

**disponibilidad**

y

**adecuación o compatibilidad funcional**.

---

### 8.13. Identificar dependencias temporales

Deberán identificarse las actividades o hechos de los que dependa temporalmente la planificación.

Podrán existir dependencias relacionadas con:

* inicio;
* finalización;
* preparación;
* utilización previa de recursos;
* Desplazamiento;
* secuencia organizativa;
* disponibilidad posterior;
* u otras relaciones temporales.

La planificación deberá respetar dichas dependencias cuando resulten aplicables.

---

### 8.14. Comprobar planificación general e individual

Cuando exista una planificación general deberá comprobarse si la actividad requiere además una planificación:

* individual;
* de grupo;
* de Recurso;
* logística;
* o de otro contexto específico.

Una planificación individual de `AlumnoActa` podrá diferir de la general cuando dicha variación esté permitida.

La modificación individual no deberá alterar automáticamente la planificación de los demás participantes.

---

### 8.15. Comprobar Fechas oficiales

Cuando la actividad esté relacionada con una Fecha oficial deberá identificarse dicha naturaleza.

La Fecha oficial deberá mantenerse diferenciada de la planificación organizativa.

`PRC-010` no deberá modificar automáticamente una Fecha oficial mediante una reprogramación interna.

---

### 8.16. Detectar conflictos temporales

Deberán identificarse las incompatibilidades conocidas entre:

* participantes;
* recursos;
* lugares;
* actividades;
* Desplazamientos;
* Fechas;
* y demás elementos temporalmente comprometidos.

Cuando exista un conflicto deberá determinarse si:

* puede resolverse manteniendo la planificación;
* requiere modificación;
* impide temporalmente planificar;
* o debe derivarse a otro proceso.

---

### 8.17. Establecer la planificación inicial

Cuando la planificación resulte viable deberá establecerse el `EventoCalendario` o mecanismo de planificación correspondiente.

Deberán conservarse las relaciones necesarias con:

* actividad;
* Fechas;
* participantes;
* recursos;
* lugares;
* y demás elementos operativos aplicables.

La creación de `EventoCalendario` no deberá duplicar el hecho funcional que lo origina.

---

### 8.18. Confirmar la planificación cuando corresponda

Cuando resulte necesario diferenciar entre previsión y confirmación deberá poder consolidarse dicha evolución sin confundirla con realización efectiva.

La confirmación deberá conservarse mediante los conceptos funcionales correspondientes.

Una planificación confirmada no deberá considerarse automáticamente realizada.

---

### 8.19. Determinar la necesidad de reprogramación

Cuando cambie alguna condición relevante deberá determinarse si la planificación continúa siendo válida.

Podrán requerir revisión:

* Fechas;
* participantes;
* recursos;
* lugares;
* disponibilidad;
* Desplazamiento;
* dependencias;
* Recordatorios;
* Notificaciones;
* y demás condiciones relacionadas.

La aparición de un cambio no deberá implicar automáticamente una reprogramación si la planificación existente continúa siendo válida.

---

### 8.20. Comprobar que continúa siendo la misma actividad

Antes de reprogramar deberá determinarse que la modificación afecta a la planificación de la misma actividad.

Si el cambio representa realmente un hecho funcional diferente deberá crearse o gestionar el nuevo contexto mediante el proceso correspondiente.

No deberá utilizarse una reprogramación para ocultar la creación de una actividad distinta.

---

### 8.21. Conservar la planificación anterior

Antes de establecer una nueva planificación deberá conservarse la información anterior cuando resulte necesaria para interpretar el histórico.

Podrá ser necesario conservar:

* Fechas anteriores;
* participantes;
* recursos;
* lugares;
* Estado;
* motivo;
* y demás información relevante.

La nueva planificación no deberá eliminar automáticamente la anterior.

---

### 8.22. Determinar la nueva planificación

Deberán establecerse las nuevas condiciones temporales aplicables.

La nueva planificación deberá comprobar nuevamente:

* Fechas;
* duración;
* disponibilidad;
* compatibilidad;
* dependencias;
* participantes;
* recursos;
* lugares;
* y demás elementos afectados.

No deberá asumirse que únicamente cambia una Fecha cuando la modificación pueda afectar a otras condiciones relacionadas.

---

### 8.23. Registrar la reprogramación

Cuando la nueva planificación resulte válida deberá conservarse la reprogramación.

Deberá poder determinarse, cuando resulte necesario:

* planificación anterior;
* nueva planificación;
* Fechas relacionadas;
* motivo;
* Usuario o proceso responsable;
* y elementos afectados.

---

### 8.24. Revisar participantes afectados

Cuando una reprogramación afecte a participantes deberá comprobarse si continúan siendo compatibles con la nueva planificación.

Cuando la modificación requiera nuevas decisiones de participación o asignación deberán intervenir los procesos correspondientes.

---

### 8.25. Revisar recursos afectados

Cuando cambie la planificación deberán revisarse los recursos cuyo compromiso temporal resulte afectado.

Podrá resultar necesario comprobar nuevamente:

* disponibilidad;
* adecuación;
* periodo de asignación;
* Desplazamiento;
* mantenimiento;
* y demás condiciones aplicables.

La modificación de la planificación no deberá modificar automáticamente una asignación histórica ya efectiva.

---

### 8.26. Revisar lugares afectados

Cuando la reprogramación modifique el periodo de utilización deberá comprobarse nuevamente la disponibilidad y compatibilidad de los lugares correspondientes.

Una nueva planificación no deberá presuponer que el lugar anteriormente válido continúa disponible.

---

### 8.27. Revisar Desplazamientos afectados

Cuando la planificación afecte a un Desplazamiento deberá comprobarse si:

* continúa siendo viable;
* cambian sus Fechas;
* cambian recursos;
* cambian participantes;
* cambia el periodo de compromiso;
* o resulta necesario gestionarlo nuevamente.

La reprogramación de la actividad principal no deberá modificar automáticamente el Desplazamiento sin aplicar las reglas de su proceso correspondiente.

---

### 8.28. Revisar Recordatorios

Cuando existan Recordatorios pendientes deberá comprobarse si:

* continúan siendo válidos;
* necesitan modificar su momento;
* deben cancelarse;
* o deben generarse otros nuevos.

El Recordatorio deberá continuar relacionado con la planificación que lo justifica.

---

### 8.29. Revisar Notificaciones

Cuando una reprogramación afecte a información previamente comunicada deberá determinarse si resulta necesaria una nueva comunicación.

Podrán necesitar revisión:

* destinatarios;
* contenido;
* Fechas;
* planificación anterior;
* y nueva planificación.

La gestión de la comunicación deberá mantenerse en el proceso especializado correspondiente.

---

### 8.30. Revisar actividades dependientes

Cuando existan otras actividades cuya planificación dependa de la modificada deberán identificarse los efectos correspondientes.

La reprogramación podrá requerir:

* revisar otras Fechas;
* comprobar nuevos conflictos;
* reevaluar disponibilidad;
* revisar recursos;
* revisar Desplazamientos;
* o iniciar nuevas reprogramaciones.

No deberá modificarse automáticamente una actividad dependiente sin conservar su propia decisión funcional.

---

### 8.31. Comprobar hechos efectivos existentes

Antes de consolidar una reprogramación deberá comprobarse si existen hechos ya producidos relacionados con la actividad.

No deberán modificarse mediante la reprogramación:

* realizaciones efectivas;
* participaciones históricas;
* Resultados;
* Fechas efectivas;
* asignaciones ya consumadas;
* ni demás hechos funcionales consolidados.

---

### 8.32. Consolidar la nueva planificación

Una vez comprobadas las condiciones correspondientes deberá poder consolidarse la nueva planificación.

La consolidación deberá mantener:

* actividad original;
* relación con `EventoCalendario`;
* nuevas Fechas;
* histórico anterior;
* elementos dependientes revisados;
* y trazabilidad necesaria.

---

### 8.33. Conservar la trazabilidad

Deberá conservarse suficiente información para reconstruir posteriormente:

* actividad;
* planificación inicial;
* reprogramaciones;
* Fechas;
* participantes;
* recursos;
* lugares;
* dependencias;
* motivo;
* y consecuencias relevantes.

La reconstrucción no deberá depender exclusivamente de `Auditoria`.

---

## 9. Decisiones y condiciones

### 9.1. ¿Existe una actividad identificable?

No deberá establecerse una planificación sin poder determinar el hecho funcional que la origina.

---

### 9.2. ¿La actividad necesita EventoCalendario?

La existencia de una Fecha no deberá obligar automáticamente a crear `EventoCalendario`.

Deberá utilizarse cuando resulte necesaria coordinación operativa adicional.

---

### 9.3. ¿Existe ya una planificación?

Cuando exista deberá determinarse si procede:

* mantenerla;
* modificarla;
* reprogramarla;
* cancelarla;
* o crear una planificación adicional diferenciada.

---

### 9.4. ¿Se trata de una planificación general o específica?

Deberá determinarse si la planificación corresponde a:

* Acta;
* grupo;
* AlumnoActa;
* Recurso;
* actividad logística;
* u otro contexto.

La modificación de una planificación específica no deberá propagarse automáticamente a las demás.

---

### 9.5. ¿Las Fechas son previstas, confirmadas, efectivas u oficiales?

Deberá determinarse el significado funcional de cada Fecha.

No deberán tratarse como equivalentes.

---

### 9.6. ¿Existe una Fecha oficial?

Cuando exista deberá diferenciarse de la planificación organizativa.

Una reprogramación interna no deberá modificarla automáticamente.

---

### 9.7. ¿La duración prevista es suficiente?

Deberá comprobarse que el periodo considerado permite:

* preparación;
* actividad;
* Desplazamientos;
* regreso;
* descarga;
* y demás actuaciones necesarias

cuando correspondan.

---

### 9.8. ¿Los participantes están disponibles?

La planificación deberá considerar la disponibilidad temporal de los participantes necesarios.

---

### 9.9. ¿Los recursos están disponibles?

La disponibilidad deberá comprobarse durante todo el periodo de compromiso.

---

### 9.10. ¿Los recursos son compatibles con la actividad?

La disponibilidad no deberá sustituir la comprobación de adecuación.

---

### 9.11. ¿El lugar está disponible y resulta aplicable?

Deberá comprobarse conforme al contexto y al periodo previsto.

---

### 9.12. ¿Existen conflictos temporales?

Cuando existan deberán resolverse o impedir la consolidación de la planificación mientras continúen siendo incompatibles.

---

### 9.13. ¿Existen dependencias temporales?

Cuando una actividad dependa de otra deberá respetarse la secuencia necesaria.

---

### 9.14. ¿Existe un Desplazamiento relevante?

Cuando exista deberá considerarse su duración y el periodo completo de compromiso de Personas y recursos.

---

### 9.15. ¿Puede mantenerse la planificación existente?

Cuando continúe siendo válida no deberá reprogramarse innecesariamente.

---

### 9.16. ¿La modificación continúa correspondiendo a la misma actividad?

Solo deberá utilizarse reprogramación cuando continúe tratándose del mismo hecho funcional.

---

### 9.17. ¿La planificación anterior tiene relevancia histórica?

Cuando resulte necesaria para interpretar la evolución deberá conservarse.

---

### 9.18. ¿La nueva planificación afecta a participantes?

Cuando los afecte deberán revisarse las condiciones correspondientes.

---

### 9.19. ¿La nueva planificación afecta a recursos?

Cuando los afecte deberá comprobarse nuevamente disponibilidad, compatibilidad y asignaciones relacionadas.

---

### 9.20. ¿La nueva planificación afecta a lugares?

Cuando los afecte deberá revisarse su disponibilidad.

---

### 9.21. ¿La nueva planificación afecta a Recordatorios?

Deberá determinarse si continúan siendo válidos.

---

### 9.22. ¿La nueva planificación afecta a Notificaciones?

Deberá determinarse si resulta necesaria una nueva comunicación.

---

### 9.23. ¿La nueva planificación afecta a otras actividades?

Deberán revisarse las dependencias afectadas.

---

### 9.24. ¿Existen hechos efectivos ya consolidados?

Cuando existan no deberán modificarse mediante reprogramación.

---

### 9.25. ¿Puede consolidarse la nueva planificación?

Solo deberá consolidarse cuando:

* las Fechas sean coherentes;
* las restricciones aplicables se encuentren satisfechas;
* la disponibilidad necesaria sea suficiente;
* no existan incompatibilidades no resueltas;
* y las dependencias relevantes hayan sido consideradas.

---

## 10. Excepciones

### 10.1. Actividad inexistente o no identificable

No deberá crearse una planificación cuando no pueda determinarse el hecho funcional que la origina.

---

### 10.2. EventoCalendario utilizado como sustituto de la actividad

No deberá utilizarse `EventoCalendario` para reemplazar el concepto funcional correspondiente.

---

### 10.3. Creación innecesaria de EventoCalendario

No deberá crearse un `EventoCalendario` únicamente porque exista una Fecha cuando no exista una necesidad real de coordinación operativa.

---

### 10.4. Fecha sin significado funcional determinado

No deberá utilizarse una Fecha cuya función dentro del contexto no pueda interpretarse.

---

### 10.5. Marca temporal técnica utilizada como Fecha funcional

Las marcas técnicas de creación o modificación no deberán sustituir los hechos temporales del dominio.

---

### 10.6. Fecha oficial modificada por reprogramación organizativa

No deberá modificarse automáticamente una Fecha oficial mediante `PRC-010`.

---

### 10.7. Planificación individual que modifica la general

Una planificación específica de `AlumnoActa` no deberá alterar automáticamente la planificación general ni la de otros participantes.

---

### 10.8. Duración insuficiente

No deberá consolidarse una planificación que ignore tiempos necesarios de:

* preparación;
* Desplazamiento;
* utilización;
* regreso;
* descarga;
* u otras operaciones obligatorias.

---

### 10.9. Recurso no disponible

No deberá considerarse viable una planificación que requiera un Recurso indisponible durante el periodo necesario.

---

### 10.10. Recurso disponible pero incompatible

No deberá considerarse suficiente la disponibilidad temporal cuando el Recurso no resulte adecuado para la función prevista.

---

### 10.11. Conflicto de participantes

No deberá consolidarse una planificación incompatible con otros compromisos funcionales relevantes de los participantes.

---

### 10.12. Conflicto de lugar

No deberá consolidarse una planificación cuando el lugar necesario no se encuentre disponible o resulte incompatible.

---

### 10.13. Conflicto entre actividades dependientes

No deberá ignorarse una dependencia temporal cuya incompatibilidad impida desarrollar correctamente la actividad.

---

### 10.14. Desplazamiento no considerado

No deberá considerarse disponible un Recurso o Persona cuando el periodo necesario de Desplazamiento produzca una incompatibilidad.

---

### 10.15. Reprogramación sin planificación anterior identificable

No deberá registrarse una reprogramación cuando no pueda determinarse suficientemente qué planificación está siendo modificada.

---

### 10.16. Reprogramación utilizada para otra actividad

No deberá utilizarse una reprogramación para representar un hecho funcionalmente diferente del inicialmente planificado.

---

### 10.17. Pérdida de la planificación anterior

Una reprogramación no deberá eliminar la información anterior cuando esta resulte necesaria para interpretar el histórico.

---

### 10.18. Sobrescritura de Fecha histórica

No deberá reemplazarse una Fecha anterior cuando corresponda conservarla como parte de la evolución funcional.

---

### 10.19. Modificación de Fecha efectiva

Una reprogramación no deberá modificar retroactivamente una Fecha correspondiente a un hecho realmente producido.

---

### 10.20. Modificación de realización efectiva

La modificación de `EventoCalendario` no deberá cambiar automáticamente una realización histórica.

---

### 10.21. Modificación de Resultado

La reprogramación no deberá alterar un Resultado académico ya producido.

---

### 10.22. Modificación de participación histórica

La reprogramación no deberá reinterpretar o eliminar una participación efectiva ya consolidada.

---

### 10.23. Modificación automática de asignaciones efectivas

Las asignaciones de recursos que hayan tenido efecto no deberán eliminarse o reescribirse únicamente porque la planificación posterior sea diferente.

---

### 10.24. Participantes no revisados tras reprogramación

Cuando cambien las Fechas deberán revisarse los participantes afectados cuando resulte necesario.

---

### 10.25. Recursos no revisados tras reprogramación

Cuando una modificación afecte al periodo de utilización deberán comprobarse nuevamente los recursos relacionados.

---

### 10.26. Lugares no revisados tras reprogramación

Cuando cambie la planificación deberá revisarse la disponibilidad de los lugares afectados.

---

### 10.27. Desplazamiento no revisado tras reprogramación

Cuando la modificación afecte a logística o transporte deberá revisarse el Desplazamiento correspondiente.

---

### 10.28. Recordatorio obsoleto

No deberá mantenerse sin revisión un Recordatorio cuya Fecha o finalidad haya quedado invalidada por una reprogramación.

---

### 10.29. Notificacion obsoleta

Cuando cambie la planificación deberá revisarse si las comunicaciones pendientes continúan siendo válidas.

---

### 10.30. Actividad dependiente no revisada

No deberá ignorarse el efecto de una reprogramación sobre otra actividad cuando exista una dependencia temporal funcionalmente relevante.

---

### 10.31. Estado utilizado como sustituto de Fecha

Estado no deberá utilizarse para representar un momento temporal que deba conservarse mediante `Fecha`.

---

### 10.32. Motivo utilizado como sustituto del histórico

La causa de una reprogramación no deberá sustituir la conservación de:

* planificación anterior;
* nueva planificación;
* Fechas;
* ni demás hechos funcionales relevantes.

---

### 10.33. Configuracion utilizada como hecho efectivo

Un valor procedente de Configuracion no deberá considerarse automáticamente una planificación concreta hasta que haya sido aceptado conforme al proceso correspondiente.

---

### 10.34. Cancelación de planificación interpretada como eliminación de actividad

La cancelación de un `EventoCalendario` o planificación no deberá eliminar automáticamente el hecho funcional que lo originó.

---

### 10.35. Cancelación de planificación interpretada como cancelación oficial

Cuando exista una convocatoria, Fecha oficial u otro hecho funcional independiente, la cancelación de la planificación organizativa no deberá cancelar automáticamente dicho hecho.

---

### 10.36. Reprogramaciones sucesivas sin trazabilidad

Cuando existan varias modificaciones deberá poder reconstruirse la evolución necesaria entre ellas.

No deberá conservarse únicamente la última planificación si ello impide interpretar el histórico funcional.

---

### 10.37. Dependencia exclusiva de Auditoria

No deberá dependerse exclusivamente de `Auditoria` para reconstruir:

* actividad;
* planificación;
* `EventoCalendario`;
* Fechas anteriores;
* reprogramaciones;
* participantes;
* recursos;
* lugares;
* motivo;
* ni demás hechos funcionales relevantes.

El histórico deberá conservarse mediante los conceptos propios del dominio.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-CAL-004 — Planificar actividades mediante EventoCalendario

`RF-CAL-004` constituye el requisito funcional directo y nuclear de `PRC-010`.

El sistema deberá permitir representar mediante `EventoCalendario` aquellas actividades que necesiten planificación temporal.

Cuando corresponda, la planificación deberá poder coordinar:

* Fechas;
* duración;
* participantes;
* recursos;
* lugares;
* Recordatorios;
* Notificaciones;
* y demás información operativa necesaria.

`EventoCalendario` no deberá sustituir el hecho funcional que origina la planificación.

No toda actividad deberá disponer necesariamente de `EventoCalendario`.

Su utilización deberá depender de una necesidad real de planificación temporal.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-CAL-005 — Reprogramar una actividad conservando su contexto

`RF-CAL-005` constituye el requisito funcional directo y nuclear de `PRC-010`.

El sistema deberá permitir reprogramar una actividad sin eliminar la información necesaria para conocer la planificación anterior cuando esta tenga relevancia funcional o histórica.

Cuando la reprogramación afecte a elementos dependientes deberán revisarse, según corresponda:

* participantes;
* recursos;
* lugares;
* comunicaciones;
* actividades relacionadas;
* Desplazamientos;
* y demás condiciones afectadas.

La revisión de un elemento dependiente no deberá implicar automáticamente su modificación.

Deberá determinarse el efecto real de la reprogramación sobre cada dependencia.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo y nuclear de `PRC-010`.

Los hechos temporales funcionales necesarios para representar la planificación deberán conservarse mediante `Fecha`.

Cada Fecha funcional deberá:

* relacionarse con el concepto al que corresponda;
* disponer de un `Tipo` que determine su significado;
* y conservar la precisión temporal necesaria.

Cuando el contexto lo requiera deberá poder conservarse:

* fecha;
* hora;
* o la precisión temporal necesaria.

Las marcas temporales técnicas de creación, modificación o eliminación lógica no deberán sustituir las Fechas funcionales.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-CAL-002 — Diferenciar las Fechas oficiales de las organizativas

`RF-CAL-002` constituye un requisito funcional directo condicionado de `PRC-010` cuando la actividad se encuentre relacionada con una Fecha oficial.

Deberá poder identificarse el carácter oficial de una Fecha cuando haya sido determinada por:

* una administración;
* un organismo competente;
* `TituloConvocatoriaExamen`;
* u otra fuente funcional con autoridad suficiente

y produzca efectos sobre el proceso.

La Fecha oficial deberá diferenciarse de las Fechas determinadas únicamente por necesidades de organización.

Una reprogramación operativa no deberá modificar automáticamente una Fecha oficial.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-003 — Mantener Fechas y planificación individuales de un AlumnoActa

`RF-CAL-003` constituye un requisito funcional directo condicionado de `PRC-010` cuando exista una planificación individual diferente de la planificación general.

El sistema deberá permitir que una Fecha o planificación específica de un `AlumnoActa` difiera de la Fecha o planificación general del Acta cuando dicha variación esté permitida.

La variación individual no deberá modificar automáticamente:

* la Fecha general del Acta;
* la planificación general;
* ni las Fechas o planificación de los demás participantes.

La planificación individual deberá conservar su propio contexto y trazabilidad.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas

`RF-CAL-006` constituye un requisito funcional directo y nuclear de `PRC-010`.

El sistema deberá permitir que una actividad o `EventoCalendario` disponga de múltiples Fechas cuando representen hechos temporales funcionales diferentes.

También deberá permitir conservar varias Fechas del mismo `Tipo` cuando correspondan a hechos históricos distintos.

No deberá establecerse una unicidad funcional general entre:

* concepto relacionado;
* y `Tipo` de Fecha.

La incorporación de una nueva Fecha del mismo `Tipo` no deberá:

* sobrescribir;
* eliminar;
* ni invalidar automáticamente

una Fecha anterior cuando esta continúe representando un hecho histórico válido.

Este requisito resulta especialmente relevante para conservar sucesivas planificaciones y reprogramaciones.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-CAL-007 — Determinar la Fecha aplicable según su contexto funcional

`RF-CAL-007` constituye un requisito funcional directo condicionado de `PRC-010` cuando exista más de una Fecha cuya situación deba interpretarse dentro del contexto.

El sistema deberá permitir conservar el Estado de una Fecha cuando resulte necesario para expresar su situación funcional.

La determinación de qué Fecha resulta:

* última;
* próxima;
* vigente;
* o aplicable

deberá considerar conjuntamente:

* su `Tipo`;
* su valor temporal;
* su Estado;
* y las reglas funcionales correspondientes.

El Estado no deberá utilizarse por sí solo para determinar qué Fecha es la aplicable.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y nuclear de `PRC-010`.

La planificación y sus reprogramaciones deberán conservar suficiente información funcional para poder interpretarse aunque posteriormente cambien:

* Fechas;
* participantes;
* recursos;
* lugares;
* disponibilidad;
* dependencias;
* Configuracion;
* Estado;
* Recordatorios;
* Notificaciones;
* o demás elementos relacionados.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de planificaciones anteriores ni de hechos ya producidos.

La reconstrucción del histórico no deberá depender exclusivamente de `Auditoria`.

**Clasificación:** requisito funcional directo y nuclear.

---

### 11.2. Requisitos funcionales contextuales

#### RF-REC-001 — Utilizar elementos del dominio como recursos conservando su naturaleza y contexto

`RF-REC-001` constituye un requisito funcional contextual para `PRC-010`.

La planificación podrá utilizar información sobre los recursos necesarios para una actividad.

Un elemento que actúe como Recurso deberá conservar su naturaleza propia.

`PRC-010` podrá considerar:

* necesidad del Recurso;
* periodo de utilización;
* disponibilidad;
* y compatibilidad temporal,

pero no deberá convertir la planificación en el mecanismo de asignación funcional del Recurso.

**Clasificación:** requisito funcional contextual.

---

#### RF-REC-002 — Validar y conservar la asignación de un Recurso

`RF-REC-002` constituye un requisito funcional contextual para `PRC-010`.

Cuando una planificación o reprogramación dependa de recursos deberá poder utilizarse la información necesaria para determinar si estos:

* son adecuados;
* están disponibles;
* son compatibles;
* y permanecen disponibles durante todo el periodo de compromiso.

El periodo podrá incluir, cuando corresponda:

* preparación;
* Desplazamiento de ida;
* utilización;
* Desplazamiento de regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* y demás operaciones necesarias.

La validación y asignación funcional completa del Recurso corresponde al proceso especializado.

`PRC-010` deberá revisar el impacto de sus cambios sobre dicha asignación sin sustituirla.

**Clasificación:** requisito funcional contextual.

---

#### RF-CEN-005 — Validar un lugar para la actividad en la que vaya a utilizarse

`RF-CEN-005` constituye un requisito funcional contextual para `PRC-010`.

Cuando la planificación requiera `LugarPractica` o `LugarExamen` deberá utilizarse información suficiente para determinar que el lugar resulta válido para la actividad correspondiente.

La disponibilidad temporal no deberá implicar automáticamente validez funcional.

`PRC-010` podrá comprobar la viabilidad temporal del lugar, pero su validación específica deberá respetar las reglas del proceso o actividad correspondiente.

**Clasificación:** requisito funcional contextual.

---

#### RF-REC-006 — Conservar un Desplazamiento y su contexto funcional

`RF-REC-006` constituye un requisito funcional contextual para `PRC-010`.

Cuando una actividad requiera Desplazamiento, la planificación podrá necesitar considerar:

* origen;
* destino;
* Fechas;
* recursos utilizados;
* Personas participantes;
* duración;
* y demás circunstancias temporales relevantes.

Un Desplazamiento podrá disponer de planificación propia.

`PRC-010` deberá coordinar temporalmente ambos contextos cuando sea necesario, pero la gestión funcional del Desplazamiento corresponderá a su proceso específico.

**Clasificación:** requisito funcional contextual.

---

#### RF-NOT-001 — Relacionar una Notificacion con su origen funcional

`RF-NOT-001` constituye un requisito funcional contextual para `PRC-010`.

Cuando una planificación o reprogramación produzca una Notificacion deberá poder conservarse la relación con el hecho funcional que la origina.

La Notificacion no deberá sustituir:

* `EventoCalendario`;
* Fecha;
* planificación;
* ni reprogramación.

`PRC-010` deberá conservar el origen funcional necesario y delegar la gestión comunicativa en el proceso correspondiente.

**Clasificación:** requisito funcional contextual.

---

#### RF-NOT-004 — Programar y revisar Notificaciones pendientes

`RF-NOT-004` constituye un requisito funcional contextual especialmente relacionado con `PRC-010`.

Cuando una comunicación deba producirse en función de:

* una `Fecha`;
* un `EventoCalendario`;
* u otra condición temporal aplicable,

podrá existir una Notificacion pendiente o programada relacionada con la planificación.

Cuando una reprogramación modifique el hecho que originó dicha Notificacion deberá poder determinarse si la comunicación:

* continúa siendo válida;
* necesita actualizarse;
* o debe cancelarse.

`PRC-010` deberá identificar el impacto de la reprogramación y conservar el origen funcional necesario.

La programación y gestión completa de la Notificacion deberán mantenerse en el proceso de comunicación correspondiente.

La reprogramación no deberá implicar automáticamente que toda Notificacion relacionada deba modificarse o cancelarse.

**Clasificación:** requisito funcional contextual.

---

#### RN-NOT-006 — Efectos de cambios sobre comunicaciones programadas

---

#### RF-SEG-001 — Determinar la autorización efectiva

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-010`.

Cuando crear, confirmar, reprogramar o cancelar una planificación constituya una operación protegida deberá comprobarse la autorización efectiva del Usuario correspondiente.

La autorización técnica deberá mantenerse diferenciada de:

* responsabilidad funcional;
* validez de la planificación;
* y viabilidad temporal.

**Clasificación:** requisito funcional transversal y contextual.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-010` aquellos cuyo objeto principal sea:

* definir las condiciones de un Titulo;
* preparar completamente un Acta;
* incorporar un Alumno;
* realizar una Practica;
* gestionar completamente una convocatoria de Examen;
* registrar una participación académica;
* producir un Resultado;
* determinar una situación académica;
* gestionar un traslado;
* gestionar un cambio de titulación;
* asignar completamente recursos;
* gestionar un Desplazamiento;
* validar completamente un lugar;
* acreditar requisitos;
* gestionar comunicaciones;
* gestionar obligaciones económicas;
* emitir un Titulo;
* ni cerrar un Acta.

`PRC-010` podrá utilizar información procedente de estos ámbitos o provocar su revisión cuando una planificación cambie, pero no deberá asumir sus procesos especializados.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión inicial de `RF-000` determina como requisitos funcionales directos de `PRC-010`:

| Requisito | Función dentro de `PRC-010` |
| -------------- | -------------------------------------------------------------------- |
| `RF-CAL-004` | Planificar actividades mediante `EventoCalendario` |
| `RF-CAL-005` | Reprogramar actividades conservando su contexto |
| `RF-CAL-001` | Representar los hechos temporales mediante `Fecha` |
| `RF-CAL-002` | Diferenciar Fechas oficiales y organizativas cuando corresponda |
| `RF-CAL-003` | Mantener planificación individual cuando resulte aplicable |
| `RF-CAL-006` | Conservar multiplicidad e histórico de Fechas |
| `RF-CAL-007` | Determinar la Fecha aplicable según su contexto |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |

Se determinan:

**8 requisitos funcionales directos.**

Deberán distinguirse:

**Requisitos directos estructurales**

* `RF-CAL-004`;
* `RF-CAL-005`;
* `RF-CAL-001`;
* `RF-CAL-006`;
* `RF-AUD-001`.

**Requisitos directos condicionados**

* `RF-CAL-002`;
* `RF-CAL-003`;
* `RF-CAL-007`.

---

### 11.5. Criterio de frontera funcional

La trazabilidad de `PRC-010` deberá interpretarse conforme al siguiente principio:

**PRC-010 establece y modifica la organización temporal de una actividad; no ejecuta el hecho funcional que origina la planificación ni sustituye las decisiones especializadas que puedan verse afectadas por una reprogramación.**

Por tanto:

* actividad no equivale a `EventoCalendario`;
* Fecha no equivale a `EventoCalendario`;
* Fecha prevista no equivale a Fecha efectiva;
* planificación no equivale a realización;
* planificación confirmada no equivale a actividad realizada;
* reprogramación no equivale a nueva actividad;
* disponibilidad no equivale a asignación;
* disponibilidad no equivale a adecuación;
* lugar disponible no equivale automáticamente a lugar válido;
* `EventoCalendario` de Desplazamiento no equivale a Desplazamiento;
* Notificacion no equivale a planificación;
* Recordatorio no equivale a Fecha;
* Estado no determina por sí solo la Fecha aplicable;
* y `Auditoria` no sustituye el histórico funcional.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-CAL-005 — Planificación mediante EventoCalendario

`RN-CAL-005` constituye la regla de negocio directa y nuclear de `PRC-010`.

Las actividades que requieran planificación temporal deberán poder representarse mediante `EventoCalendario` cuando sea necesario coordinar:

* Fechas;
* duración;
* participantes;
* recursos;
* lugares;
* Recordatorios;
* Notificaciones;
* u otra información operativa.

`EventoCalendario` no deberá sustituir el hecho funcional que origina la planificación.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-CAL-006 — Reprogramación sin pérdida histórica

`RN-CAL-006` constituye una regla de negocio directa y nuclear de `PRC-010`.

La reprogramación de una actividad no deberá eliminar la información necesaria para conocer la planificación anterior cuando dicha información tenga relevancia funcional o histórica.

La nueva planificación no deberá borrar automáticamente:

* Fechas anteriores;
* contexto anterior;
* participantes;
* recursos;
* lugares;
* ni demás elementos necesarios para reconstruir la evolución.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-CAL-007 — Efectos de la reprogramación

`RN-CAL-007` constituye una regla de negocio directa y nuclear de `PRC-010`.

Cuando una reprogramación afecte a:

* participantes;
* recursos;
* lugares;
* comunicaciones;
* Desplazamientos;
* actividades dependientes;
* u otras condiciones relacionadas,

deberán revisarse los elementos dependientes que resulten afectados.

La obligación de revisión no deberá implicar automáticamente la modificación del elemento dependiente.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa de `PRC-010`.

Las Fechas necesarias para interpretar correctamente una planificación o reprogramación deberán conservarse como hechos funcionales.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa de `PRC-010`.

Las marcas temporales técnicas de:

* creación;
* modificación;
* eliminación lógica;
* u otras operaciones técnicas

no deberán utilizarse como sustituto de una Fecha funcional.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-003 — Fechas oficiales

`RN-CAL-003` constituye una regla de negocio directa condicionada de `PRC-010`.

Cuando una Fecha oficial produzca efectos sobre la actividad deberá poder identificarse su carácter y diferenciarse de las Fechas determinadas únicamente por la organización.

Una reprogramación organizativa no deberá modificarla automáticamente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-004 — Fechas individuales

`RN-CAL-004` constituye una regla de negocio directa condicionada de `PRC-010`.

Cuando una Fecha aplicable a un `AlumnoActa` difiera válidamente de la Fecha general del Acta deberá conservarse dicha diferencia sin modificar la Fecha general para los demás participantes.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-008 — Planificación individual

`RN-CAL-008` constituye una regla de negocio directa condicionada de `PRC-010`.

La planificación específica de un `AlumnoActa` podrá diferir de la planificación general del Acta cuando dicha variación esté permitida.

La planificación individual no deberá modificar automáticamente la planificación de los demás participantes.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-009 — Representación funcional mediante Fecha

`RN-CAL-009` constituye una regla de negocio directa y nuclear de `PRC-010`.

Los hechos temporales funcionales deberán representarse mediante `Fecha` y relacionarse con el concepto al que correspondan.

No deberán introducirse mecanismos temporales funcionalmente equivalentes mediante atributos específicos cuando puedan representarse correctamente mediante `Fecha` y `Tipo`, salvo decisión conceptual expresamente documentada.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-CAL-010 — Clasificación de Fecha

`RN-CAL-010` constituye una regla de negocio directa y nuclear de `PRC-010`.

Toda Fecha funcional deberá disponer de un `Tipo` que determine su significado dentro del contexto al que se encuentre asociada.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-CAL-011 — Multiplicidad histórica de Fecha

`RN-CAL-011` constituye una regla de negocio directa y nuclear de `PRC-010`.

Un concepto podrá disponer de:

* múltiples Fechas;
* y varias Fechas del mismo `Tipo`

cuando correspondan a hechos históricos diferentes.

No deberá establecerse una unicidad funcional general entre concepto y `Tipo` de Fecha.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-CAL-012 — Conservación del histórico temporal

`RN-CAL-012` constituye una regla de negocio directa y nuclear de `PRC-010`.

La incorporación de una nueva Fecha del mismo `Tipo` no deberá:

* sobrescribir;
* eliminar;
* ni invalidar automáticamente

una Fecha anterior cuando esta represente un hecho histórico válido.

Esta regla deberá aplicarse especialmente a las Fechas modificadas mediante reprogramación.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-CAL-013 — Estado de Fecha

`RN-CAL-013` constituye una regla de negocio directa condicionada de `PRC-010`.

El Estado de una Fecha deberá expresar su situación funcional.

No deberá utilizarse por sí solo para determinar que dicha Fecha es la última existente de su `Tipo`.

La Fecha:

* última;
* próxima;
* vigente;
* o aplicable

deberá determinarse conforme a:

* `Tipo`;
* valor temporal;
* Estado;
* y reglas funcionales correspondientes.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-014 — Precisión temporal

`RN-CAL-014` constituye una regla de negocio directa de `PRC-010`.

Fecha deberá permitir conservar la precisión temporal necesaria para representar correctamente la planificación.

Cuando el contexto lo requiera deberá poder conservarse fecha y hora.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-015 — Fecha funcional frente a marca temporal técnica

`RN-CAL-015` constituye una regla de negocio directa de `PRC-010`.

Los valores técnicos utilizados exclusivamente para registrar:

* creación;
* modificación;
* eliminación lógica;
* u otras actuaciones técnicas

no deberán sustituir ni generar automáticamente una Fecha funcional.

**Clasificación:** regla de negocio directa.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y nuclear de `PRC-010`.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de:

* planificaciones anteriores;
* reprogramaciones;
* Fechas históricas;
* asignaciones efectivas;
* realizaciones;
* ni demás hechos ya producidos.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y nuclear de `PRC-010`.

La información necesaria para reconstruir:

* actividad;
* planificación;
* `EventoCalendario`;
* Fechas;
* reprogramaciones;
* contexto anterior;
* contexto posterior;
* y demás elementos funcionales relevantes

no deberá depender exclusivamente de los registros de `Auditoria`.

**Clasificación:** regla de negocio directa y nuclear.

---

### 12.2. Reglas de negocio contextuales

#### RN-REC-001 — Utilización contextual de recursos

`RN-REC-001` constituye una regla de negocio contextual para `PRC-010`.

Un elemento podrá actuar como Recurso de una actividad sin perder su naturaleza propia.

La planificación podrá considerar dicha utilización, pero no deberá redefinir la identidad ni las reglas específicas del concepto participante.

**Clasificación:** regla de negocio contextual.

---

#### RN-REC-002 — Adecuación del recurso

`RN-REC-002` constituye una regla de negocio contextual para `PRC-010`.

Un Recurso asignado deberá satisfacer las condiciones necesarias para la función que desempeñe.

`PRC-010` podrá utilizar dicha información para determinar la viabilidad de una planificación, pero la validación especializada deberá corresponder al ámbito de recursos.

**Clasificación:** regla de negocio contextual.

---

#### RN-REC-003 — Disponibilidad y compatibilidad de recursos

`RN-REC-003` constituye una regla de negocio contextual especialmente relacionada con `PRC-010`.

Cuando una planificación o reprogramación afecte a un Recurso deberá comprobarse que continúa:

* disponible;
* compatible;
* y adecuado

durante el periodo completo en que permanezca comprometido.

Podrán formar parte de dicho periodo:

* preparación;
* Desplazamiento de ida;
* utilización;
* Desplazamiento de regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* y otras operaciones necesarias.

`PRC-010` deberá provocar la revisión correspondiente, pero no deberá sustituir el proceso de asignación de recursos.

**Clasificación:** regla de negocio contextual.

---

#### RN-REC-004 — Temporalidad de las asignaciones

`RN-REC-004` constituye una regla de negocio contextual para `PRC-010`.

Cuando una asignación dependa del tiempo deberá poder determinarse el periodo durante el que permanece vinculada a la actividad.

Una reprogramación deberá considerar dicha temporalidad cuando afecte a la asignación.

**Clasificación:** regla de negocio contextual.

---

#### RN-REC-005 — Conservación histórica de asignaciones

`RN-REC-005` constituye una regla de negocio contextual para `PRC-010`.

Las modificaciones posteriores de planificación no deberán eliminar la información necesaria para determinar qué asignaciones fueron efectivamente utilizadas en hechos históricos relevantes.

**Clasificación:** regla de negocio contextual.

---

#### RN-CEN-005 — Validez funcional de un lugar

`RN-CEN-005` constituye una regla de negocio contextual para `PRC-010`.

Cuando una actividad requiera un lugar deberá comprobarse su validez conforme a la función concreta para la que vaya a utilizarse.

La disponibilidad temporal no deberá convertir automáticamente un lugar en válido para cualquier actividad.

**Clasificación:** regla de negocio contextual.

---

#### RN-REC-009 — Conservación del Desplazamiento

`RN-REC-009` constituye una regla de negocio contextual para `PRC-010`.

Cuando exista un Desplazamiento funcionalmente relevante deberá conservarse como hecho propio.

Su planificación podrá coordinarse mediante `EventoCalendario`, pero no deberá sustituirse el Desplazamiento por el evento de calendario.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOT-001 — Notificacion relacionada con su origen funcional

`RN-NOT-001` constituye una regla de negocio contextual para `PRC-010`.

Toda Notificacion generada como consecuencia de una planificación o reprogramación deberá mantener, cuando resulte necesario, la relación con el hecho que la origina.

La Notificacion no deberá sustituir la planificación.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOT-006 — Efectos de cambios sobre comunicaciones programadas

`RN-NOT-004` constituye una regla de negocio contextual para `PRC-010`.

Una Notificacion podrá programarse para un momento futuro cuando la comunicación deba producirse en función de:

* una `Fecha`;
* un `EventoCalendario`;
* u otra condición temporal aplicable.

La programación de la Notificacion deberá mantenerse diferenciada de la planificación que la origina.

`PRC-010` podrá proporcionar el hecho temporal necesario, pero la gestión de la Notificacion deberá permanecer en el proceso especializado correspondiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOT-006 — Revisión de comunicaciones afectadas

`RN-NOT-006` constituye una regla de negocio contextual especialmente relacionada con `PRC-010`.

Cuando una reprogramación afecte a Recordatorios, Notificaciones o comunicaciones pendientes deberá revisarse si estos:

* continúan siendo válidos;
* deben modificarse;
* deben cancelarse;
* o requieren una nueva actuación.

`PRC-010` deberá identificar la necesidad de revisión sin asumir la gestión comunicativa completa.

**Clasificación:** regla de negocio contextual.

---

#### RN-CFG-002 — Conservación histórica de valores procedentes de Configuracion

`RN-CFG-002` constituye una regla de negocio contextual para `PRC-010` cuando Configuracion haya determinado condiciones de una planificación.

Los cambios posteriores de Configuracion no deberán impedir conocer o interpretar qué valores resultaban aplicables cuando se materializó la planificación correspondiente.

Configuracion y hecho funcional materializado deberán mantenerse diferenciados.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Autorización efectiva

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-010`.

Cuando crear, confirmar, reprogramar o cancelar una planificación sea una operación protegida deberá comprobarse la autorización efectiva del Usuario correspondiente.

**Clasificación:** regla de negocio transversal y contextual.

---

### 12.3. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-010` aquellas cuyo objeto principal sea:

* realizar la actividad;
* determinar Resultados;
* registrar participaciones académicas;
* asignar definitivamente recursos;
* determinar completamente la adecuación específica de Instructor, Buque, Vehiculo o Remolque;
* gestionar completamente lugares;
* gestionar un Desplazamiento;
* generar y enviar comunicaciones;
* acreditar requisitos;
* gestionar obligaciones económicas;
* emitir el Titulo;
* ni cerrar el Acta.

La relación de `PRC-010` con estos ámbitos deberá limitarse a:

* consultar la información necesaria;
* comprobar la viabilidad temporal;
* detectar impactos de la reprogramación;
* provocar las revisiones correspondientes;
* y conservar la trazabilidad entre los hechos relacionados.

---

### 12.4. Síntesis de reglas de negocio directas

La revisión inicial de `DOM-002` determina como reglas de negocio directas de `PRC-010`:

| Regla | Función dentro de `PRC-010` |
| -------------- | -------------------------------------------------------- |
| `RN-CAL-005` | Planificar mediante `EventoCalendario` |
| `RN-CAL-006` | Reprogramar sin perder la planificación anterior |
| `RN-CAL-007` | Revisar los elementos afectados por una reprogramación |
| `RN-CAL-001` | Conservar Fechas funcionales |
| `RN-CAL-002` | Diferenciar Fecha funcional y marca temporal técnica |
| `RN-CAL-003` | Diferenciar Fechas oficiales cuando corresponda |
| `RN-CAL-004` | Conservar Fechas individuales |
| `RN-CAL-008` | Mantener planificación individual |
| `RN-CAL-009` | Representar los hechos temporales mediante Fecha |
| `RN-CAL-010` | Clasificar las Fechas mediante Tipo |
| `RN-CAL-011` | Permitir multiplicidad histórica de Fechas |
| `RN-CAL-012` | Conservar el histórico temporal |
| `RN-CAL-013` | Interpretar el Estado de Fecha |
| `RN-CAL-014` | Conservar la precisión temporal necesaria |
| `RN-CAL-015` | Separar Fecha funcional y marca temporal técnica |
| `RN-AUD-001` | Conservar el significado histórico |
| `RN-AUD-002` | Mantener el histórico independiente de Auditoria |

Se determinan:

**17 reglas de negocio directas.**

Deberán distinguirse:

**Reglas directas estructurales**

* `RN-CAL-005`;
* `RN-CAL-006`;
* `RN-CAL-007`;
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

**Reglas directas condicionadas**

* `RN-CAL-003`;
* `RN-CAL-004`;
* `RN-CAL-008`;
* `RN-CAL-013`.

---

### 12.5. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-010` deberán interpretarse conforme al siguiente principio:

**planificar y reprogramar significa gestionar la previsión temporal y conservar su evolución, revisando las dependencias afectadas sin sustituir los hechos funcionales ni los procesos responsables de dichas dependencias.**

Por tanto:

* actividad y `EventoCalendario` deberán conservar identidades diferentes;
* no toda Fecha requerirá `EventoCalendario`;
* no toda actividad deberá planificarse mediante EventoCalendario;
* Fecha prevista no equivale a Fecha efectiva;
* Fecha organizativa no equivale a Fecha oficial;
* Fecha general no equivale necesariamente a Fecha individual;
* nueva Fecha no deberá eliminar automáticamente la Fecha anterior;
* Estado no deberá determinar por sí solo qué Fecha resulta aplicable;
* reprogramación deberá conservar el histórico necesario;
* reprogramar no equivale a modificar el hecho ya realizado;
* revisar un Recurso no equivale a reasignarlo automáticamente;
* revisar un lugar no equivale a sustituirlo automáticamente;
* revisar un Desplazamiento no equivale a modificarlo automáticamente;
* revisar una Notificacion no equivale a generar automáticamente otra;
* y `Auditoria` no sustituye el histórico funcional de la planificación.

---

## 13. Procesos relacionados

### 13.1. PRC-002 — Crear y preparar un Acta

La preparación de un Acta podrá requerir planificación temporal de:

* actividades;
* prácticas;
* convocatorias;
* sesiones;
* recursos;
* lugares;
* y demás actuaciones organizativas.

Cuando dicha coordinación temporal requiera `EventoCalendario` deberá utilizarse `PRC-010`.

`PRC-002` deberá conservar la responsabilidad sobre la preparación funcional del Acta.

`PRC-010` deberá limitarse a:

* establecer la planificación;
* modificarla cuando corresponda;
* conservar su evolución;
* y revisar los elementos temporales afectados.

La planificación no deberá sustituir la preparación del Acta.

---

### 13.2. PRC-004 — Gestionar la realización de una Practica

Una Practica podrá requerir planificación previa mediante `PRC-010`.

Deberán mantenerse diferenciados:

**planificación de la Practica**

y

**realización efectiva de la Practica**.

`PRC-010` deberá poder coordinar, cuando resulte necesario:

* Fecha;
* duración;
* Instructor;
* Alumnos;
* lugar;
* recursos;
* Desplazamiento;
* y demás condiciones temporales.

`PRC-004` deberá continuar siendo responsable de la realización efectiva y de los hechos académicos derivados de ella.

Una reprogramación no deberá:

* modificar una realización histórica;
* modificar un `AlumnoActaPractica`;
* modificar un Resultado;
* ni crear artificialmente una nueva realización.

---

### 13.3. PRC-006 — Gestionar la participación en una convocatoria de Examen

Las actuaciones relacionadas con una convocatoria de Examen podrán requerir planificación operativa.

`PRC-010` podrá intervenir cuando resulte necesario coordinar:

* Fecha;
* duración;
* lugar;
* participantes;
* recursos;
* y demás información operativa.

Deberá mantenerse diferenciada la planificación de:

* `TituloConvocatoriaExamen`;
* participación mediante `AlumnoActaConvocatoria`;
* presentación efectiva;
* y Resultado.

Una reprogramación organizativa no deberá modificar automáticamente una Fecha oficial establecida por la convocatoria o por el organismo competente.

---

### 13.4. PRC-011 — Asignar recursos a una actividad

`PRC-011` identifica, valida y asigna los recursos necesarios para una actividad durante el periodo completo en el que deban permanecer comprometidos.

La planificación realizada por `PRC-010` podrá necesitar conocer:

* qué recursos son necesarios;
* su disponibilidad;
* su compatibilidad;
* su periodo de compromiso;
* y las restricciones temporales aplicables.

Sin embargo, deberán mantenerse diferenciados:

**planificar una actividad**

y

**asignar sus recursos**.

`PRC-010` podrá detectar que una planificación o reprogramación obliga a revisar un Recurso.

`PRC-011` deberá resolver la validación y asignación funcional correspondiente.

Una reprogramación no deberá reasignar automáticamente recursos.

---

### 13.5. PRC-012 — Gestionar un Desplazamiento

Cuando una actividad requiera trasladar Personas o recursos entre un origen y un destino deberá utilizarse `PRC-012` para gestionar el Desplazamiento funcionalmente relevante.

El Desplazamiento podrá disponer de planificación propia mediante `EventoCalendario`.

`PRC-010` deberá poder coordinar:

* actividad principal;
* Desplazamiento;
* Fechas;
* duración;
* participantes;
* recursos;
* y periodos de compromiso

cuando dicha coordinación sea necesaria.

La reprogramación de la actividad principal deberá provocar la revisión del Desplazamiento cuando resulte afectado.

No deberá modificarlo automáticamente.

Actividad y Desplazamiento deberán conservar identidades funcionales diferentes.

---

### 13.6. PRC-014 — Gestionar una comunicación

Una planificación o reprogramación podrá generar necesidades de comunicación.

Podrán comunicarse, entre otros hechos:

* creación de planificación;
* confirmación;
* cambio de Fecha;
* cambio de lugar;
* cambio organizativo;
* cancelación;
* nueva planificación;
* u otra modificación relevante.

`PRC-010` deberá identificar:

* el hecho que origina la necesidad;
* los elementos afectados;
* y cuándo una comunicación previa puede haber quedado obsoleta.

`PRC-014` deberá gestionar:

* origen;
* destinatarios;
* canal;
* destino efectivo;
* programación;
* intentos;
* reintentos;
* Resultado;
* Fechas;
* y conservación histórica

de la comunicación.

La Notificacion no deberá convertirse en fuente de la planificación.

---

### 13.7. PRC-017 — Cerrar un Acta

El cierre de un Acta podrá necesitar considerar las actividades planificadas y desarrolladas dentro de su recorrido.

`PRC-010` podrá proporcionar información sobre:

* planificaciones;
* reprogramaciones;
* cancelaciones;
* Fechas;
* y evolución temporal de las actividades.

`PRC-017` deberá determinar el cierre funcional del Acta.

La existencia de una planificación pendiente o modificada deberá interpretarse conforme a las reglas del cierre y al estado real de las actividades correspondientes.

`PRC-010` no deberá cerrar el Acta.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

La planificación deberá conservar suficiente información funcional para reconstruir posteriormente su significado y evolución.

Deberá poder determinarse, cuando resulte necesario:

* qué actividad fue planificada;
* qué `EventoCalendario` se utilizó;
* qué Fechas fueron establecidas;
* cuál era la planificación inicial;
* qué reprogramaciones se produjeron;
* qué participantes estaban afectados;
* qué recursos estaban implicados;
* qué lugares se utilizaron;
* qué dependencias existían;
* qué Recordatorios o Notificaciones resultaron afectados;
* qué Desplazamientos se relacionaron;
* y qué ocurrió finalmente.

La reconstrucción no deberá depender exclusivamente de `Auditoria`.

---

### 14.2. Actividad de origen

Toda planificación deberá mantener relación con el hecho funcional que la origina.

Deberá poder determinarse posteriormente qué actividad estaba siendo organizada.

Los cambios posteriores en la planificación no deberán transformar la identidad funcional de dicha actividad.

---

### 14.3. EventoCalendario

Cuando se utilice `EventoCalendario` deberá conservarse información suficiente para interpretar su función dentro de la planificación.

Deberá poder determinarse:

* actividad relacionada;
* Fechas;
* participantes;
* recursos;
* lugares;
* Estado cuando resulte necesario;
* y demás información operativa relevante.

`EventoCalendario` no deberá utilizarse como sustituto histórico de la actividad.

---

### 14.4. Planificación inicial

Cuando tenga relevancia funcional deberá poder reconstruirse cuál fue la planificación inicial.

La existencia de una planificación posterior no deberá eliminar automáticamente:

* las Fechas inicialmente previstas;
* el contexto;
* ni los demás elementos necesarios para interpretar dicha previsión.

---

### 14.5. Reprogramaciones

Cada reprogramación relevante deberá conservar información suficiente para interpretar:

* qué planificación se modificó;
* cuál fue la nueva previsión;
* qué Fechas cambiaron;
* qué elementos resultaron afectados;
* y, cuando sea necesario, qué motivo justificó la modificación.

Cuando existan varias reprogramaciones deberá poder reconstruirse su secuencia.

---

### 14.6. Fechas

Las Fechas deberán conservarse mediante `Fecha` y `Tipo`.

Deberán poder diferenciarse, cuando correspondan:

* previsión;
* confirmación;
* efectividad;
* cancelación;
* inicio;
* fin;
* Fecha oficial;
* Fecha organizativa;
* Fecha general;
* Fecha individual;
* y demás significados funcionales aplicables.

Una Fecha nueva no deberá eliminar automáticamente una Fecha anterior cuando esta conserve significado histórico.

---

### 14.7. Multiplicidad temporal

La existencia de varias Fechas del mismo `Tipo` deberá poder interpretarse cuando correspondan a hechos históricos distintos.

No deberá deducirse que únicamente puede existir una Fecha por:

`concepto + Tipo`.

Las restricciones específicas deberán proceder de las reglas aplicables al contexto correspondiente.

---

### 14.8. Estado de Fecha

Cuando una Fecha disponga de Estado deberá conservarse suficiente información para interpretar correctamente su situación funcional.

El Estado no deberá utilizarse por sí solo para determinar qué Fecha resulta:

* última;
* próxima;
* vigente;
* o aplicable.

Deberán considerarse conjuntamente:

* `Tipo`;
* valor temporal;
* Estado;
* y reglas funcionales aplicables.

---

### 14.9. Participantes

Cuando los participantes formen parte relevante de la planificación deberá poder determinarse:

* quién estaba previsto que participara;
* en qué periodo;
* y en qué contexto.

La participación prevista deberá mantenerse diferenciada de la participación efectiva cuando ambos hechos tengan significado funcional diferente.

Una reprogramación no deberá modificar retroactivamente una participación histórica ya producida.

---

### 14.10. Recursos

Cuando un Recurso forme parte de la planificación deberá poder determinarse:

* qué Recurso resultaba necesario;
* durante qué periodo;
* qué planificación lo comprometía;
* y qué asignación resultó finalmente efectiva cuando dicha información sea relevante.

Las modificaciones posteriores no deberán eliminar la información necesaria para reconstruir las asignaciones efectivamente utilizadas.

---

### 14.11. Periodo de compromiso

Cuando la disponibilidad dependa del periodo completo de compromiso deberá conservarse o poder reconstruirse la información necesaria para determinarlo.

Podrán resultar relevantes:

* preparación;
* Desplazamiento de ida;
* actividad;
* regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* y otras operaciones necesarias.

La duración principal de la actividad no deberá utilizarse automáticamente como único periodo de ocupación.

---

### 14.12. Lugares

Cuando un lugar forme parte de la planificación deberá poder determinarse:

* qué lugar estaba previsto;
* para qué actividad;
* durante qué periodo;
* y cuál resultó finalmente utilizado cuando dicha diferencia sea funcionalmente relevante.

La reprogramación no deberá modificar retroactivamente un lugar histórico ya utilizado.

---

### 14.13. Planificación individual

Cuando exista una planificación individual de `AlumnoActa` diferente de la general deberá conservarse dicha diferencia.

Deberá poder determinarse:

* planificación general;
* planificación individual;
* AlumnoActa afectado;
* Fechas correspondientes;
* y relación entre ambos contextos.

Los cambios individuales no deberán reinterpretar automáticamente la planificación de los demás participantes.

---

### 14.14. Desplazamiento

Cuando exista un Desplazamiento relacionado con la actividad deberá conservarse independientemente.

Deberá poder reconstruirse:

* qué Desplazamiento existió;
* qué actividad lo motivó;
* sus Fechas;
* recursos;
* Personas;
* y relación temporal con la actividad principal.

La modificación posterior de la planificación de la actividad no deberá reescribir un Desplazamiento histórico ya producido.

---

### 14.15. Recordatorios

Cuando un Recordatorio se derive de una planificación deberá conservarse la relación necesaria para comprender qué hecho temporal lo originó.

Una reprogramación podrá provocar:

* modificación;
* cancelación;
* o sustitución funcional

de un Recordatorio pendiente.

El Recordatorio no deberá sustituir la Fecha que lo origina.

---

### 14.16. Notificaciones y comunicaciones

Cuando una planificación o reprogramación produzca una comunicación deberá poder determinarse su origen funcional cuando resulte necesario.

Deberán mantenerse diferenciados:

* planificación;
* cambio funcional;
* Notificacion;
* destinatario;
* comunicación realizada;
* y Resultado de la comunicación.

Los cambios posteriores de planificación no deberán reinterpretar comunicaciones que ya fueron realizadas.

---

### 14.17. Realización efectiva

Cuando la actividad llegue a realizarse deberá conservarse la diferencia entre:

* lo planificado;
* lo reprogramado;
* lo confirmado;
* y lo efectivamente ocurrido.

La existencia de diferencias entre previsión y realidad no deberá corregirse alterando retrospectivamente las planificaciones históricas.

---

### 14.18. Cancelación

Cuando una planificación sea cancelada deberá poder distinguirse entre:

* cancelación de la planificación;
* cancelación de un `EventoCalendario`;
* cancelación de la actividad;
* cancelación oficial cuando corresponda;
* y actividad finalmente no realizada.

No deberán considerarse hechos equivalentes salvo que las reglas del contexto lo determinen expresamente.

---

### 14.19. Dependencias

Cuando una planificación dependa de otras actividades deberá poder conservarse suficiente información para interpretar las relaciones temporales relevantes.

Una reprogramación deberá permitir determinar qué dependencias fueron revisadas.

No deberá asumirse que todas las dependencias tuvieron que modificarse.

---

### 14.20. Configuracion

Cuando la planificación utilice valores procedentes de Configuracion deberá poder determinarse, cuando resulte históricamente relevante, qué valor efectivo fue utilizado.

Los cambios posteriores de Configuracion no deberán reinterpretar automáticamente una planificación histórica.

El valor configurado y el hecho funcional finalmente materializado deberán mantenerse diferenciados.

---

### 14.21. Cambios sucesivos

Una misma actividad podrá experimentar múltiples modificaciones de planificación.

Cada modificación relevante deberá poder interpretarse dentro de su contexto temporal.

La última planificación no deberá convertirse automáticamente en la única información conservada si ello impide reconstruir la evolución funcional.

---

### 14.22. Auditoria

Las actuaciones relevantes podrán registrarse mediante `Auditoria` conforme a las reglas generales.

Sin embargo:

**Auditoria no sustituye el histórico funcional de la planificación.**

La reconstrucción de:

* actividad;
* `EventoCalendario`;
* Fechas;
* planificación inicial;
* reprogramaciones;
* participantes;
* recursos;
* lugares;
* Desplazamientos;
* Recordatorios;
* Notificaciones;
* ni demás elementos funcionales

deberá poder realizarse mediante los conceptos propios del dominio.

---

## 15. Resultado consolidado del proceso

`PRC-010` puede representarse mediante el siguiente recorrido general:

`identificar actividad`

→

`determinar necesidad de planificación`

→

`identificar contexto funcional`

→

`identificar planificación existente cuando corresponda`

→

`determinar Fechas y duración`

→

`identificar participantes`

→

`identificar lugares`

→

`identificar recursos`

→

`determinar periodo completo de compromiso`

→

`comprobar disponibilidad`

→

`comprobar compatibilidad`

→

`identificar dependencias`

→

`considerar planificación general e individual`

→

`diferenciar Fechas oficiales y organizativas`

→

`detectar conflictos`

→

`establecer planificación mediante EventoCalendario cuando corresponda`

→

`confirmar planificación cuando resulte necesario`

→

`detectar cambios posteriores`

→

`determinar necesidad de reprogramación`

→

`comprobar que continúa siendo la misma actividad`

→

`conservar planificación anterior`

→

`establecer nueva planificación`

→

`revisar participantes afectados`

→

`revisar recursos afectados`

→

`revisar lugares afectados`

→

`revisar Desplazamientos afectados`

→

`revisar Recordatorios y Notificaciones`

→

`revisar actividades dependientes`

→

`comprobar hechos efectivos existentes`

→

`consolidar la nueva planificación`

→

`conservar trazabilidad e histórico funcional`

El resultado constituye:

**una planificación temporal válida y trazable de una actividad, susceptible de ser reprogramada sin perder su contexto histórico, manteniendo diferenciados el hecho funcional, su previsión temporal y su realización efectiva.**

El proceso podrá producir, según corresponda:

* `EventoCalendario`;
* Fechas previstas;
* Fechas confirmadas;
* reprogramaciones;
* cancelación de planificación;
* revisión de participantes;
* revisión de recursos;
* revisión de lugares;
* revisión de Desplazamientos;
* necesidad de nuevas comunicaciones;
* revisión de actividades dependientes;
* y demás consecuencias organizativas.

No constituye por sí mismo:

* realización de la actividad;
* realización de Practica;
* participación académica;
* Resultado;
* asignación definitiva de Recurso;
* Desplazamiento efectivo;
* comunicación realizada;
* modificación de Fecha oficial;
* modificación retroactiva de una Fecha efectiva;
* cancelación automática del hecho funcional;
* cierre de Acta;
* ni modificación de hechos históricos ya producidos.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-002 — Crear y preparar un Acta`.
* `PRC-004 — Gestionar la realización de una Practica`.
* `PRC-006 — Gestionar la participación en una convocatoria de Examen`.
* `PRC-011 — Asignar recursos a una actividad`.
* `PRC-012 — Gestionar un Desplazamiento`.
* `PRC-014 — Gestionar una comunicación`.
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
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-CAL-002 — Diferenciar las Fechas oficiales de las organizativas`.
* `RF-CAL-003 — Mantener Fechas y planificación individuales de un AlumnoActa`.
* `RF-CAL-004 — Planificar actividades mediante EventoCalendario`.
* `RF-CAL-005 — Reprogramar una actividad conservando su contexto`.
* `RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas`.
* `RF-CAL-007 — Determinar la Fecha aplicable según su contexto funcional`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.

La trazabilidad funcional directa de `PRC-010` queda establecida en la sección 11.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-010` quedan establecidas en la sección 12.

---
