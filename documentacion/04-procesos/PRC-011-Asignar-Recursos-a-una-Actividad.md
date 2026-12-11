# PRC-011 — Asignar recursos a una actividad

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Asignar recursos a una actividad |
| **Identificador** | `PRC-011` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-22 |
| **Última revisión** | 2026-08-24 |
| **Descripción** | Define el proceso mediante el que se identifican, validan y asignan los recursos necesarios para una actividad durante el periodo completo en que deban permanecer comprometidos. |
| **Documentos relacionados** | `PRC-000` · `PRC-010` · `PRC-012` · `PRC-015` · `PRC-016` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | recurso, asignación, actividad, disponibilidad, adecuación, compatibilidad, vigencia, periodo de compromiso |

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

El propósito de `PRC-011` es describir el recorrido funcional mediante el que se identifican, validan y asignan los recursos necesarios para desarrollar una actividad.

La asignación deberá garantizar que cada Recurso resulte adecuado para la función que deba desempeñar y pueda permanecer comprometido durante todo el periodo necesario.

Por tanto, el proceso deberá permitir:

* identificar la actividad que necesita recursos;
* determinar qué necesidades deben satisfacerse;
* identificar los recursos potencialmente utilizables;
* comprobar que cada Recurso resulta adecuado para la función prevista;
* comprobar su disponibilidad;
* comprobar su compatibilidad con la actividad y con los demás elementos implicados;
* comprobar las condiciones específicas que resulten aplicables;
* considerar la vigencia de autorizaciones, habilitaciones, inspecciones, documentación u otras condiciones necesarias;
* determinar el periodo completo durante el que el Recurso deberá permanecer comprometido;
* considerar los tiempos de preparación, utilización, Desplazamiento, retorno, descarga, reacondicionamiento u otras actuaciones relacionadas cuando afecten a su disponibilidad;
* detectar conflictos con otras asignaciones o compromisos;
* establecer la asignación cuando todas las condiciones necesarias se satisfagan;
* revisar una asignación cuando cambien las circunstancias;
* sustituir un Recurso cuando resulte necesario y esté permitido;
* conservar la trazabilidad de las asignaciones relevantes;
* diferenciar la asignación prevista de la utilización efectiva;
* y mantener separada la naturaleza propia del elemento respecto de su utilización contextual como Recurso.

La condición de Recurso deberá mantenerse contextual.

Por tanto, que un elemento actúe como Recurso en una actividad no deberá transformar su naturaleza conceptual.

Por ejemplo:

* un Instructor continuará siendo Instructor;
* un Buque continuará siendo Buque;
* un Vehiculo continuará siendo Vehiculo;
* un Remolque continuará siendo Remolque;
* un Centro continuará siendo Centro;
* una instalación continuará conservando su significado propio;
* y cualquier otro elemento utilizado como Recurso deberá conservar las condiciones específicas derivadas de su naturaleza.

`PRC-011` deberá mantener especialmente diferenciados:

**elemento del dominio**

→ qué es el elemento por su propia naturaleza;

**Recurso**

→ función contextual que dicho elemento desempeña respecto de una actividad;

**necesidad de Recurso**

→ condición que debe satisfacerse para desarrollar la actividad;

**disponibilidad**

→ posibilidad temporal de utilizar el Recurso;

**adecuación**

→ aptitud funcional del Recurso para satisfacer la necesidad concreta;

**asignación**

→ vinculación funcional del Recurso con la actividad para la finalidad correspondiente;

**utilización efectiva**

→ empleo real del Recurso durante el desarrollo de la actividad.

La existencia de un Recurso adecuado no deberá implicar que esté disponible.

La existencia de un Recurso disponible no deberá implicar que resulte adecuado.

La existencia de un Recurso adecuado y disponible no deberá implicar por sí misma que haya sido asignado.

La existencia de una asignación no deberá implicar que el Recurso haya sido utilizado efectivamente.

Por tanto:

**adecuación + disponibilidad + compatibilidad**

constituyen condiciones que podrán permitir una asignación, pero no deberán confundirse con la propia asignación.

---

## 2. Alcance

### 2.1. Incluye

`PRC-011` incluye funcionalmente:

* identificación de la actividad que necesita recursos;
* identificación del contexto funcional de dicha actividad;
* determinación de las necesidades de recursos;
* identificación de los tipos o características de recursos necesarios;
* localización de recursos candidatos;
* comprobación de la naturaleza y condiciones propias de cada candidato;
* comprobación de adecuación;
* comprobación de disponibilidad;
* comprobación de compatibilidad;
* comprobación de vigencia;
* comprobación de restricciones aplicables;
* determinación del periodo completo de compromiso;
* consideración de actividades previas o posteriores que afecten a la disponibilidad;
* consideración de Desplazamientos cuando condicionen el periodo de compromiso;
* detección de conflictos;
* selección del Recurso;
* establecimiento de la asignación;
* revisión de asignaciones existentes;
* sustitución de recursos cuando proceda;
* liberación funcional del Recurso cuando deje de resultar comprometido;
* diferenciación entre asignación y utilización efectiva;
* conservación de las relaciones funcionales necesarias;
* y mantenimiento de la trazabilidad e histórico funcional de las asignaciones cuando resulte necesario.

La asignación podrá aplicarse a actividades de distinta naturaleza.

Podrán requerir recursos, entre otras:

* prácticas;
* actividades relacionadas con Examen;
* Desplazamientos;
* actividades formativas;
* actividades logísticas;
* mantenimiento;
* inspecciones;
* actuaciones administrativas;
* reuniones;
* y otras actividades admitidas por el dominio.

La aplicación de `PRC-011` no deberá transferir al proceso de asignación las responsabilidades propias del proceso que gestiona la actividad.

---

### 2.2. No incluye

`PRC-011` no incluye por sí mismo:

* crear o preparar completamente un Acta;
* incorporar un Alumno a un Acta;
* realizar una Practica;
* gestionar la participación académica en una convocatoria de Examen;
* determinar la situación académica de un `AlumnoActa`;
* trasladar un Alumno entre Actas;
* gestionar un cambio de titulación;
* planificar temporalmente por completo una actividad;
* gestionar completamente un Desplazamiento;
* modificar las condiciones propias de Instructor, Buque, Vehiculo, Remolque, Centro u otros elementos para hacerlos artificialmente válidos;
* acreditar requisitos mediante evidencia;
* gestionar completamente las comunicaciones derivadas de una asignación;
* gestionar obligaciones económicas o Pagos;
* gestionar completamente las asignaciones especializadas de seguridad cuando correspondan a `PRC-016`;
* emitir un Titulo;
* cerrar un Acta;
* ni sustituir los procesos especializados correspondientes.

Cuando la asignación necesite información perteneciente a otros procesos, `PRC-011` deberá:

* identificar dicha necesidad;
* utilizar la información funcional disponible;
* comprobar las condiciones necesarias;
* conservar las relaciones que correspondan;
* y mantener la responsabilidad especializada en el proceso correspondiente.

---

### 2.3. Frontera con la planificación

`PRC-011` deberá mantenerse diferenciado de `PRC-010`.

`PRC-010` organiza temporalmente una actividad.

`PRC-011` determina qué recursos quedan funcionalmente asignados a ella.

Por tanto:

**planificar una actividad**

no equivale a

**asignar sus recursos**.

Una planificación podrá necesitar conocer:

* recursos requeridos;
* disponibilidad;
* periodos de compromiso;
* restricciones;
* incompatibilidades;
* y otras condiciones

para determinar si una previsión temporal resulta viable.

Sin embargo, la mera consideración de un Recurso durante la planificación no deberá constituir automáticamente su asignación.

De igual forma, una asignación podrá necesitar utilizar las Fechas y `EventoCalendario` establecidos por `PRC-010` para determinar el periodo durante el que el Recurso debe permanecer comprometido.

Ambos procesos deberán colaborar sin fusionar sus responsabilidades.

---

### 2.4. Frontera con la naturaleza propia del Recurso

La condición de Recurso deberá ser contextual.

Un elemento no deberá perder su naturaleza propia por ser utilizado dentro de una actividad.

Por tanto:

**Instructor como Recurso**

no deja de ser

**Instructor**;

**Buque como Recurso**

no deja de ser

**Buque**;

**Vehiculo como Recurso**

no deja de ser

**Vehiculo**;

**Remolque como Recurso**

no deja de ser

**Remolque**.

Las condiciones propias del concepto original deberán continuar siendo aplicables.

La asignación no deberá utilizarse para evitar dichas condiciones.

Un elemento que no resulte válido conforme a sus reglas propias no deberá considerarse asignable únicamente porque se encuentre disponible.

---

### 2.5. Frontera entre disponibilidad y adecuación

Disponibilidad y adecuación deberán mantenerse diferenciadas.

**Disponibilidad**

deberá responder principalmente a:

**¿puede utilizarse el Recurso durante el periodo necesario?**

**Adecuación**

deberá responder principalmente a:

**¿puede este Recurso desempeñar válidamente la función concreta requerida por la actividad?**

Un Recurso podrá:

* estar disponible y no ser adecuado;
* ser adecuado y no estar disponible;
* ser adecuado y disponible pero resultar incompatible con otra condición;
* o satisfacer todas las condiciones necesarias y poder ser asignado.

La asignación deberá producirse únicamente cuando las condiciones aplicables hayan sido comprobadas.

---

### 2.6. Frontera con Desplazamiento

Cuando un Recurso deba desplazarse para participar en una actividad, `PRC-011` deberá considerar las consecuencias que dicho Desplazamiento produzca sobre:

* disponibilidad;
* periodo de compromiso;
* compatibilidad;
* secuencia temporal;
* posibilidad de utilización;
* y demás condiciones relevantes.

Sin embargo:

**asignación de Recurso**

y

**Desplazamiento**

deberán mantenerse como hechos funcionales diferentes.

`PRC-011` no deberá gestionar completamente el Desplazamiento.

Cuando este constituya un hecho propio del dominio deberá intervenir `PRC-012`.

---

### 2.7. Frontera con la utilización efectiva

La asignación deberá mantenerse diferenciada de la utilización efectiva.

Que un Recurso haya sido asignado significa que queda funcionalmente vinculado o comprometido para una determinada finalidad.

No deberá deducirse únicamente de la asignación que:

* haya sido utilizado;
* haya llegado al lugar previsto;
* haya participado durante todo el periodo;
* haya funcionado correctamente;
* haya cumplido efectivamente la finalidad prevista;
* ni que la actividad se haya realizado.

La utilización efectiva deberá conservarse en el hecho funcional al que corresponda cuando dicha información tenga relevancia para el dominio.

---

### 2.8. Frontera con las asignaciones de seguridad

Cuando la asignación esté relacionada con responsabilidades, permisos o ámbitos de seguridad gestionados mediante un mecanismo especializado, deberá mantenerse la frontera con `PRC-016`.

`PRC-011` deberá gestionar la asignación funcional de recursos a actividades.

`PRC-016` deberá conservar la responsabilidad sobre las asignaciones de seguridad que le correspondan.

La existencia de una asignación de Recurso no deberá otorgar automáticamente:

* permisos;
* autorizaciones de seguridad;
* ámbitos de acceso;
* responsabilidades protegidas;
* ni capacidades técnicas de Usuario.

De igual forma, disponer de una asignación de seguridad no deberá implicar automáticamente que una Persona o elemento haya sido asignado como Recurso a una actividad concreta.

---

### 2.9. Principio de alcance

El alcance de `PRC-011` deberá interpretarse conforme al siguiente principio:

**asignar un Recurso significa vincular a una actividad un elemento adecuado, disponible y compatible durante el periodo en que resulte necesario, sin alterar la naturaleza propia del elemento ni sustituir los procesos especializados relacionados.**

Por tanto:

* Recurso deberá ser una condición contextual;
* disponibilidad no equivaldrá a adecuación;
* adecuación no equivaldrá a asignación;
* asignación no equivaldrá a utilización efectiva;
* planificación no equivaldrá a asignación;
* asignación no equivaldrá a Desplazamiento;
* y asignación funcional de Recurso no equivaldrá a asignación de seguridad.

---

## 3. Objetivo del proceso

El objetivo de `PRC-011` es establecer un mecanismo funcional coherente para identificar, validar y asignar los recursos necesarios para una actividad.

El proceso deberá garantizar que toda asignación:

* corresponda a una actividad identificable;
* responda a una necesidad funcional concreta;
* utilice un Recurso adecuado;
* utilice un Recurso disponible;
* utilice un Recurso compatible con el contexto;
* respete las condiciones específicas derivadas de la naturaleza del Recurso;
* tenga en cuenta la vigencia de las condiciones que resulten aplicables;
* considere el periodo completo durante el que el Recurso deba permanecer comprometido;
* considere las dependencias temporales y logísticas relevantes;
* pueda revisarse cuando cambien las circunstancias;
* conserve la trazabilidad necesaria;
* y no modifique retroactivamente asignaciones o utilizaciones históricas ya producidas.

El proceso deberá permitir responder, según el contexto, a cuestiones como:

* qué actividad necesita recursos;
* qué necesidad concreta debe satisfacerse;
* qué recursos pueden actuar como candidatos;
* qué condiciones debe cumplir cada candidato;
* si el Recurso resulta adecuado;
* si se encuentra disponible;
* si resulta compatible;
* durante qué periodo debe permanecer comprometido;
* si existe algún conflicto con otras actividades o asignaciones;
* si debe mantenerse una asignación existente;
* si debe sustituirse un Recurso;
* y qué información deberá conservarse para reconstruir posteriormente la decisión.

`PRC-011` deberá mantener diferenciados al menos los siguientes niveles:

**necesidad**

→ qué condición de la actividad debe satisfacerse;

**Recurso candidato**

→ elemento potencialmente utilizable para satisfacer dicha necesidad;

**adecuación**

→ aptitud funcional del Recurso para desempeñar la función requerida;

**disponibilidad**

→ posibilidad temporal de utilizarlo durante el periodo necesario;

**compatibilidad**

→ ausencia de incompatibilidades funcionales o temporales que impidan su utilización;

**asignación**

→ vinculación funcional del Recurso con la actividad;

**utilización efectiva**

→ empleo real del Recurso durante el desarrollo de la actividad.

El objetivo final será disponer de una asignación:

* válida;
* contextual;
* temporalmente coherente;
* compatible con las demás necesidades;
* trazable;
* y conservada sin alterar la identidad propia del elemento utilizado como Recurso.

---

## 4. Inicio

### 4.1. Inicio general

`PRC-011` se iniciará cuando una actividad necesite uno o más recursos para poder desarrollarse.

El inicio podrá producirse porque:

* se cree una actividad que necesite recursos;
* una actividad existente todavía no disponga de los recursos necesarios;
* una planificación identifique una necesidad de Recurso;
* cambien las condiciones de una actividad;
* cambie la disponibilidad de un Recurso;
* cambie la adecuación de un Recurso;
* cambie la compatibilidad entre Recurso y actividad;
* cambie la vigencia de una condición necesaria;
* una reprogramación afecte a una asignación existente;
* un Desplazamiento modifique el periodo de compromiso;
* una asignación anterior deje de resultar válida;
* se necesite sustituir un Recurso;
* o resulte necesaria una nueva asignación por otra causa funcional válida.

---

### 4.2. Identificación de la actividad

Antes de iniciar la asignación deberá poder identificarse la actividad a la que se pretende vincular el Recurso.

Deberá poder determinarse, cuando corresponda:

* naturaleza de la actividad;
* contexto;
* Fecha o periodo previsto;
* lugar;
* participantes;
* necesidades funcionales;
* planificación relacionada;
* Desplazamientos;
* y demás condiciones relevantes.

No deberá realizarse una asignación sin poder determinar suficientemente el contexto en el que el Recurso será utilizado.

---

### 4.3. Identificación de la necesidad

Deberá determinarse qué necesidad de la actividad pretende satisfacerse mediante la asignación.

La necesidad podrá estar relacionada, según corresponda, con:

* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* instalación;
* equipamiento;
* Personal;
* u otro elemento admitido por el dominio.

La identificación de una necesidad no deberá implicar automáticamente que cualquier elemento de la misma categoría resulte válido.

---

### 4.4. Inicio a partir de planificación

`PRC-011` podrá iniciarse como consecuencia de `PRC-010` cuando la planificación detecte que una actividad necesita recursos.

En este caso, `PRC-010` podrá proporcionar:

* actividad;
* Fechas;
* duración;
* periodo previsto;
* lugar;
* participantes;
* dependencias;
* y demás información temporal necesaria.

`PRC-011` deberá conservar la responsabilidad sobre:

* validación;
* adecuación;
* disponibilidad;
* compatibilidad;
* y asignación.

La existencia de una planificación no deberá implicar automáticamente una asignación.

---

### 4.5. Inicio por cambio de condiciones

Una asignación existente deberá poder revisarse cuando cambie alguna condición relevante.

Podrán provocar dicha revisión:

* reprogramación;
* cambio de Fecha;
* cambio de duración;
* cambio de lugar;
* cambio de actividad;
* cambio de participantes;
* indisponibilidad sobrevenida;
* pérdida de vigencia;
* avería;
* mantenimiento;
* inspección;
* cambio de capacitación;
* cambio de autorización;
* nuevo conflicto;
* modificación de Desplazamiento;
* o cualquier otra circunstancia que afecte a la validez de la asignación.

La aparición de un cambio no deberá implicar automáticamente que la asignación deba sustituirse.

Deberá comprobarse el efecto real de dicho cambio.

---

### 4.6. Condiciones mínimas de inicio

Para iniciar `PRC-011` deberá existir, como mínimo:

* una actividad identificable;
* una necesidad funcional concreta;
* un contexto suficiente;
* y posibilidad de identificar candidatos o determinar que todavía no existen.

Cuando se revise una asignación existente deberá poder identificarse además:

* la asignación anterior;
* el Recurso relacionado;
* y la condición que provoca la revisión.

---

### 4.7. Información inicial

El proceso podrá recibir, según corresponda:

* actividad;
* necesidad de Recurso;
* planificación;
* `EventoCalendario`;
* Fechas;
* periodo de compromiso;
* lugar;
* participantes;
* recursos candidatos;
* condiciones técnicas;
* condiciones administrativas;
* vigencia;
* disponibilidad;
* Desplazamiento;
* Configuracion;
* autorizaciones;
* Documentos;
* y demás información necesaria para evaluar la asignación.

La existencia de esta información no deberá implicar que toda ella pertenezca funcionalmente a `PRC-011`.

Cada concepto deberá conservar la responsabilidad propia de su ámbito.

---

## 5. Resultado

### 5.1. Resultado general

El resultado de `PRC-011` deberá ser una situación de asignación funcional válida e interpretable respecto de la actividad.

Según el caso, el resultado podrá consistir en:

* Recurso asignado;
* asignación existente mantenida;
* Recurso sustituido;
* asignación cancelada o finalizada cuando corresponda;
* imposibilidad temporal de asignación;
* ausencia de Recurso adecuado;
* ausencia de Recurso disponible;
* existencia de conflicto no resuelto;
* o necesidad de actuación adicional antes de poder completar la asignación.

---

### 5.2. Resultado de asignación válida

Cuando exista un Recurso válido para la necesidad correspondiente deberá poder quedar determinada la asignación.

Deberá poder determinarse, cuando corresponda:

* actividad;
* necesidad satisfecha;
* Recurso asignado;
* función que desempeña;
* periodo de compromiso;
* Fecha o Fechas relevantes;
* condiciones comprobadas;
* compatibilidad;
* disponibilidad;
* y contexto funcional.

La asignación deberá conservar la naturaleza propia del Recurso.

---

### 5.3. Resultado de mantenimiento de asignación

Cuando una asignación existente continúe siendo válida después de revisar las condiciones correspondientes deberá poder mantenerse sin cambios.

La mera revisión no deberá implicar una nueva asignación.

Deberá evitarse duplicar una asignación funcionalmente idéntica cuando no exista un nuevo hecho que lo justifique.

---

### 5.4. Resultado de sustitución

Cuando un Recurso asignado deje de resultar válido o disponible y exista otro Recurso adecuado podrá producirse una sustitución.

La sustitución deberá:

* identificar la asignación anterior;
* identificar el nuevo Recurso;
* comprobar nuevamente todas las condiciones necesarias;
* conservar las Fechas relevantes;
* y mantener el histórico cuando resulte funcionalmente necesario.

La sustitución no deberá modificar retroactivamente qué Recurso estuvo asignado o fue utilizado anteriormente.

---

### 5.5. Resultado de imposibilidad de asignación

`PRC-011` podrá finalizar sin una asignación válida cuando no exista ningún Recurso que satisfaga las condiciones necesarias.

Podrán producir esta situación:

* inexistencia de candidatos;
* falta de adecuación;
* indisponibilidad;
* incompatibilidad;
* pérdida de vigencia;
* restricción administrativa;
* conflicto temporal;
* imposibilidad de Desplazamiento;
* insuficiencia del periodo disponible;
* o cualquier otra condición relevante.

La imposibilidad de asignación no deberá interpretarse automáticamente como cancelación definitiva de la actividad.

Podrá requerir:

* reprogramación;
* búsqueda de nuevos recursos;
* modificación logística;
* actuación administrativa;
* o decisión funcional adicional.

---

### 5.6. Resultado de liberación

Cuando el Recurso deje de estar comprometido deberá poder determinarse el fin de la asignación o del periodo de compromiso cuando dicha información tenga relevancia funcional.

La liberación no deberá eliminar:

* la asignación histórica;
* la utilización efectiva;
* ni demás hechos necesarios para reconstruir la actividad.

---

### 5.7. Consecuencias sobre planificación

Una asignación podrá afectar a la viabilidad de una planificación.

Cuando no pueda asignarse un Recurso durante el periodo previsto deberá poder provocar la revisión de `PRC-010`.

De igual forma, una nueva asignación o sustitución podrá requerir revisar:

* Fechas;
* duración;
* lugar;
* Desplazamiento;
* participantes;
* y otras dependencias.

La asignación no deberá modificar automáticamente la planificación.

---

### 5.8. Consecuencias sobre Desplazamiento

Cuando el Recurso asignado necesite Desplazamiento deberá poder determinarse si existe o debe gestionarse el contexto correspondiente.

La sustitución de un Recurso podrá requerir revisar:

* origen;
* destino;
* Vehiculo;
* Remolque;
* Buque transportado;
* Personas;
* Fechas;
* duración;
* y periodo de compromiso.

`PRC-011` deberá identificar la necesidad de revisión.

`PRC-012` deberá gestionar el Desplazamiento.

---

### 5.9. Resultado histórico

Al finalizar el proceso deberá conservarse información suficiente para interpretar, cuando resulte necesario:

* qué Recurso fue asignado;
* a qué actividad;
* para qué función;
* durante qué periodo;
* qué condiciones justificaron la asignación;
* qué sustituciones se produjeron;
* y qué Recurso resultó finalmente utilizado.

El histórico funcional no deberá depender exclusivamente de `Auditoria`.

---

## 6. Participantes

### 6.1. Participante principal

El participante funcional principal de `PRC-011` será el responsable autorizado para determinar o aprobar la asignación de recursos a la actividad.

La identidad concreta del responsable podrá depender de:

* tipo de actividad;
* naturaleza del Recurso;
* Empresa;
* contexto organizativo;
* autorización;
* Configuracion;
* y demás reglas aplicables.

`PRC-011` no deberá fijar de forma rígida un único rol cuando dicha responsabilidad pueda variar según el contexto.

---

### 6.2. Usuario

Un `Usuario` podrá intervenir cuando la asignación sea registrada o gestionada mediante el sistema.

Cuando la operación esté protegida deberá comprobarse la autorización efectiva correspondiente.

Deberán mantenerse diferenciados:

* Usuario que registra;
* responsable funcional de la decisión;
* Persona asignada cuando el Recurso sea una Persona;
* y responsable de la actividad.

---

### 6.3. Responsable de la actividad

La actividad podrá disponer de un responsable funcional.

Dicho participante podrá proporcionar información necesaria sobre:

* necesidades;
* condiciones de utilización;
* prioridad;
* lugar;
* periodo;
* características requeridas;
* y demás condiciones relevantes.

La responsabilidad sobre la actividad no deberá implicar automáticamente autorización para asignar cualquier Recurso.

---

### 6.4. Instructor

Instructor podrá actuar como Recurso cuando su participación resulte necesaria para una actividad.

Antes de su asignación deberán respetarse las condiciones propias de Instructor.

Podrán resultar relevantes, según corresponda:

* capacitación;
* habilitación;
* disponibilidad;
* compatibilidad temporal;
* vigencia;
* ámbito;
* y demás condiciones aplicables.

La asignación de Instructor no deberá reducirse a comprobar únicamente su disponibilidad.

---

### 6.5. Buque

Buque podrá actuar como Recurso cuando resulte necesario para una actividad.

Deberá comprobarse su adecuación conforme a la función concreta.

Podrán resultar relevantes:

* características técnicas;
* disponibilidad;
* Estado;
* mantenimiento;
* inspecciones;
* documentación;
* lugar;
* Desplazamiento;
* y demás condiciones aplicables.

La existencia de un Buque disponible no deberá implicar que resulte adecuado para cualquier actividad.

---

### 6.6. Vehiculo

Vehiculo podrá actuar como Recurso directamente o como elemento necesario para un Desplazamiento.

Su utilización deberá respetar:

* disponibilidad;
* adecuación;
* vigencia;
* condiciones administrativas;
* compatibilidad;
* capacidad;
* y demás restricciones aplicables.

Cuando forme parte de un Desplazamiento deberá mantenerse la frontera funcional con `PRC-012`.

---

### 6.7. Remolque

Remolque podrá actuar como Recurso cuando resulte necesario para transporte u otra actividad admitida.

Su asignación deberá considerar:

* compatibilidad con el Vehiculo;
* compatibilidad con la carga o Buque;
* disponibilidad;
* condiciones técnicas;
* vigencia;
* y periodo de compromiso.

La disponibilidad independiente de Vehiculo y Remolque no deberá implicar que ambos sean compatibles entre sí.

---

### 6.8. Centro, instalación o lugar utilizado como Recurso

Un Centro, instalación u otro lugar podrá actuar como Recurso cuando su utilización deba gestionarse funcionalmente dentro de una actividad.

Deberán mantenerse diferenciados:

* naturaleza del lugar;
* validez para la actividad;
* disponibilidad;
* y asignación.

La disponibilidad temporal no deberá convertir automáticamente el lugar en adecuado.

---

### 6.9. Personal

Personal podrá actuar como Recurso cuando resulte necesario para desarrollar una función dentro de la actividad.

Deberán comprobarse las condiciones específicas que correspondan a la función asignada.

La pertenencia al Personal no deberá implicar capacidad universal para cualquier actividad.

---

### 6.10. Empresa

Empresa podrá constituir el contexto organizativo dentro del que se determinan:

* recursos disponibles;
* Configuracion;
* responsables;
* restricciones;
* condiciones administrativas;
* y demás reglas aplicables.

La pertenencia de un Recurso a una Empresa no deberá implicar automáticamente que pueda ser utilizado en cualquier actividad de dicha Empresa.

---

### 6.11. Sistema

El sistema deberá permitir:

* identificar la actividad;
* identificar las necesidades de recursos;
* localizar candidatos;
* consultar las condiciones relevantes;
* comprobar disponibilidad;
* comprobar incompatibilidades conocidas;
* relacionar la asignación con su contexto;
* conservar Fechas y periodos relevantes;
* registrar sustituciones;
* y mantener la trazabilidad histórica.

El sistema no deberá deducir automáticamente:

* adecuación por disponibilidad;
* disponibilidad por existencia;
* asignación por planificación;
* utilización efectiva por asignación;
* ni autorización funcional por capacidad técnica del Usuario.

---

### 6.12. Procesos relacionados como participantes funcionales

Otros procesos podrán proporcionar o consumir información necesaria para `PRC-011`.

Podrán intervenir especialmente procesos responsables de:

* planificación y reprogramación;
* prácticas;
* convocatorias de Examen;
* Desplazamientos;
* comunicaciones;
* seguridad;
* mantenimiento;
* y otras actividades que necesiten recursos.

La interacción deberá mantener la separación de responsabilidades.

`PRC-011` deberá ser responsable de:

**validar y establecer la asignación funcional del Recurso.**

Cada proceso especializado deberá continuar siendo responsable de:

**su propio hecho funcional.**

---

### 6.13. Principio de participación

La participación de un elemento en `PRC-011` deberá interpretarse conforme al siguiente principio:

**actuar como Recurso dentro de una actividad constituye una función contextual y no modifica la naturaleza propia del elemento.**

Por tanto:

* Instructor asignado continúa siendo Instructor;
* Buque asignado continúa siendo Buque;
* Vehiculo asignado continúa siendo Vehiculo;
* Remolque asignado continúa siendo Remolque;
* Personal asignado continúa siendo Personal;
* lugar asignado continúa conservando su naturaleza propia;
* y la asignación deberá añadir contexto funcional sin sustituir la identidad del elemento.

---

## 7. Información y conceptos implicados

### 7.1. Recurso

Recurso representa la utilización contextual de un elemento del dominio dentro de una actividad.

La condición de Recurso no deberá sustituir la naturaleza propia del elemento.

Podrán actuar como recursos, según corresponda:

* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* `LugarPractica`;
* instalaciones;
* equipamiento;
* Personal;
* y otros elementos admitidos por el dominio.

El hecho de utilizar un elemento como Recurso deberá depender:

* del contexto;
* de la actividad;
* de la función que deba desempeñar;
* y de las condiciones aplicables.

No deberá interpretarse Recurso como una categoría que elimine o sustituya las reglas específicas del concepto participante.

---

### 7.2. Naturaleza propia del Recurso

Todo elemento utilizado como Recurso deberá conservar las reglas derivadas de su naturaleza.

Por tanto:

* Instructor deberá continuar cumpliendo las condiciones propias de Instructor;
* Buque deberá continuar cumpliendo las condiciones propias de Buque;
* Vehiculo deberá continuar cumpliendo las condiciones propias de Vehiculo;
* Remolque deberá continuar cumpliendo las condiciones propias de Remolque;
* Centro deberá conservar sus propias responsabilidades;
* y cualquier otro elemento deberá continuar sometido a las reglas que le correspondan.

La condición genérica de Recurso no deberá utilizarse para evitar una comprobación específica.

---

### 7.3. Actividad

Actividad representa el hecho funcional para el que resulta necesario utilizar uno o más recursos.

La asignación deberá mantener relación con la actividad concreta.

Una asignación válida en una actividad no deberá extenderse automáticamente a:

* otra actividad;
* otra Acta;
* otra Practica;
* otro Desplazamiento;
* otra Fecha;
* ni otro contexto.

La actividad deberá proporcionar el contexto necesario para interpretar la finalidad del Recurso.

---

### 7.4. Necesidad de Recurso

Necesidad de Recurso representa la función o condición de la actividad que debe satisfacerse mediante un elemento adecuado.

La necesidad deberá poder diferenciarse del Recurso finalmente seleccionado.

Por tanto:

**necesidad**

no equivale a

**Recurso asignado**.

Una misma necesidad podrá disponer de varios candidatos potenciales.

Un mismo elemento podrá satisfacer necesidades diferentes cuando reúna las condiciones correspondientes.

---

### 7.5. Recurso candidato

Recurso candidato representa un elemento susceptible de ser evaluado para una necesidad concreta.

La consideración como candidato no deberá implicar:

* adecuación;
* disponibilidad;
* compatibilidad;
* asignación;
* ni utilización efectiva.

Cada candidato deberá evaluarse conforme a las condiciones aplicables.

---

### 7.6. Adecuación

Adecuación representa la capacidad funcional de un Recurso para desempeñar correctamente la función concreta para la que pretende asignarse.

Deberá comprobarse conforme a:

* naturaleza del Recurso;
* función concreta;
* clasificación mediante `Tipo` cuando corresponda;
* condiciones de la actividad;
* Normativa aplicable;
* y reglas específicas del concepto participante.

La adecuación deberá mantenerse contextual.

Un Recurso adecuado para una actividad no deberá considerarse automáticamente adecuado para cualquier otra.

---

### 7.7. Disponibilidad

Disponibilidad representa la posibilidad de utilizar un Recurso durante el periodo necesario.

La existencia del Recurso no deberá implicar disponibilidad permanente.

La disponibilidad deberá ser:

* temporal;
* contextual;
* y dependiente del periodo de compromiso.

Podrá verse afectada por:

* otras asignaciones;
* planificación;
* `EventoCalendario`;
* Desplazamiento;
* mantenimiento;
* inspecciones;
* averías;
* reservas;
* utilización previa;
* utilización posterior;
* y demás circunstancias aplicables.

---

### 7.8. Compatibilidad

Compatibilidad representa la ausencia de condiciones que impidan combinar válidamente:

* Recurso;
* actividad;
* periodo;
* lugar;
* otros recursos;
* participantes;
* y demás elementos relacionados.

Disponibilidad y compatibilidad deberán mantenerse diferenciadas.

Un Recurso podrá estar disponible pero resultar incompatible con:

* la actividad;
* otro Recurso;
* el periodo previsto;
* el lugar;
* una condición técnica;
* una condición administrativa;
* o cualquier otra restricción aplicable.

---

### 7.9. Asignación de Recurso

Asignación representa la vinculación funcional entre un Recurso y una actividad para una finalidad determinada.

Antes de confirmar una asignación deberá comprobarse, cuando corresponda:

* adecuación;
* disponibilidad;
* compatibilidad;
* vigencia;
* periodo de compromiso;
* condiciones específicas del Recurso;
* y contexto de utilización.

La asignación deberá permitir determinar:

* qué Recurso se asigna;
* a qué actividad;
* para qué función;
* y durante qué contexto o periodo cuando resulte necesario.

---

### 7.10. Asignación prevista

Una asignación podrá estar relacionada con una actividad todavía no realizada.

La existencia de la asignación deberá interpretarse como vinculación funcional del Recurso con la actividad.

No deberá implicar automáticamente:

* utilización efectiva;
* realización de la actividad;
* cumplimiento del objetivo;
* ni Resultado.

La asignación prevista y la utilización efectiva deberán mantenerse diferenciadas cuando ambas tengan relevancia funcional.

---

### 7.11. Utilización efectiva

Utilización efectiva representa el empleo real del Recurso dentro de una actividad.

Podrá coincidir con la asignación prevista o diferir de ella.

Cuando dicha diferencia resulte funcionalmente relevante deberá poder conservarse.

No deberá modificarse retrospectivamente una asignación histórica para hacerla coincidir artificialmente con la utilización efectiva.

---

### 7.12. Periodo de compromiso

Periodo de compromiso representa el intervalo durante el que el Recurso no puede considerarse libre para otra utilización incompatible.

Cuando la asignación dependa del tiempo deberá poder determinarse dicho periodo.

No deberá limitarse necesariamente a la duración principal de la actividad.

Podrá comprender, según corresponda:

* preparación;
* carga;
* Desplazamiento de ida;
* utilización;
* Desplazamiento de regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* y otras operaciones necesarias.

---

### 7.13. Inicio del periodo de compromiso

Cuando resulte necesario deberá poder determinarse desde qué momento el Recurso queda funcionalmente comprometido.

El inicio podrá depender de hechos como:

* preparación;
* recogida;
* carga;
* inicio de Desplazamiento;
* inicio de disponibilidad reservada;
* u otra actuación necesaria.

No deberá presuponerse que el compromiso comienza necesariamente en el instante de inicio de la actividad principal.

---

### 7.14. Fin del periodo de compromiso

Cuando resulte necesario deberá poder determinarse hasta qué momento el Recurso continúa comprometido.

El compromiso podrá prolongarse después de finalizar la actividad principal por:

* retorno;
* descarga;
* devolución;
* reacondicionamiento;
* mantenimiento;
* inspección;
* u otras actuaciones necesarias.

La finalización de la actividad principal no deberá implicar automáticamente disponibilidad inmediata.

---

### 7.15. Temporalidad de la asignación

Cuando la validez de una asignación dependa del tiempo deberá poder determinarse el periodo durante el que permanece vinculada a la actividad.

Podrán intervenir:

* `Fecha`;
* `EventoCalendario`;
* planificación;
* periodo de compromiso;
* y otros hechos temporales aplicables.

La asignación no deberá considerarse temporalmente ilimitada cuando exista un contexto temporal definido.

---

### 7.16. Fecha

`Fecha` deberá representar los hechos temporales funcionales relevantes para la asignación cuando corresponda.

Podrá utilizarse para conservar:

* inicio del compromiso;
* fin del compromiso;
* asignación;
* sustitución;
* finalización;
* vigencia;
* u otros momentos relevantes.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

---

### 7.17. EventoCalendario

`EventoCalendario` podrá proporcionar el contexto temporal de la actividad cuando esta se encuentre planificada mediante `PRC-010`.

Podrá resultar relevante para determinar:

* periodo previsto;
* participantes;
* lugares;
* recursos;
* disponibilidad;
* incompatibilidades;
* y demás condiciones operativas.

La relación con `EventoCalendario` no deberá convertir automáticamente un Recurso planificado en Recurso asignado.

---

### 7.18. Vigencia

Vigencia representa la condición temporal por la que una autorización, habilitación, Documento, inspección, capacitación u otro requisito continúa siendo válido en el momento en que resulta exigible.

La vigencia deberá comprobarse cuando afecte a la adecuación del Recurso.

Un requisito que fue válido anteriormente no deberá considerarse automáticamente vigente durante el periodo de asignación.

---

### 7.19. Condición técnica

Una condición técnica representa una exigencia derivada de las características físicas, funcionales o técnicas del Recurso.

Podrán resultar relevantes, según el elemento:

* dimensiones;
* peso;
* capacidad;
* potencia;
* características constructivas;
* compatibilidad;
* equipamiento;
* mantenimiento;
* inspecciones;
* y demás condiciones aplicables.

Las condiciones concretas deberán proceder del concepto especializado correspondiente.

---

### 7.20. Condición administrativa

Una condición administrativa representa una exigencia necesaria para que el Recurso pueda utilizarse válidamente.

Podrá corresponder, según el contexto, a:

* autorización;
* habilitación;
* Documento;
* inscripción;
* inspección;
* vigencia;
* ámbito territorial;
* o cualquier otra condición aplicable.

La disponibilidad física del Recurso no deberá sustituir el cumplimiento de dichas condiciones.

---

### 7.21. Instructor como Recurso

Instructor podrá actuar como Recurso cuando una actividad requiera su intervención.

Su asignación deberá respetar las condiciones específicas de Instructor.

Cuando la actividad exija una capacitación determinada deberá comprobarse dicha capacitación antes de confirmar la asignación.

Podrán resultar relevantes:

* actividad;
* Practica;
* Titulo;
* `Tipo`;
* capacitación;
* vigencia;
* Normativa;
* disponibilidad;
* y periodo de compromiso.

La condición general de Instructor no deberá implicar capacidad para cualquier actividad.

---

### 7.22. Capacitación del Instructor

La capacitación deberá mantenerse diferenciada de la disponibilidad.

Un Instructor podrá estar disponible temporalmente pero no disponer de la capacitación exigible.

También podrá disponer de capacitación válida pero no encontrarse disponible.

Cuando la capacitación esté sometida a vigencia deberá comprobarse en el momento en que resulte exigible.

La validez de una capacitación podrá depender del contexto.

---

### 7.23. Buque como Recurso

Buque podrá actuar como Recurso para una Practica u otra actividad cuando resulte adecuado.

Antes de su utilización efectiva deberá poder comprobarse, según corresponda, que:

* se encuentra activo;
* se encuentra disponible;
* reúne las condiciones necesarias;
* dispone de la documentación exigible;
* cumple las condiciones aplicables;
* y resulta adecuado para la función concreta.

La existencia de un Buque no deberá implicar que resulte adecuado para cualquier Practica o actividad.

---

### 7.24. BuqueBase

Cuando la base física de un Buque resulte relevante para determinar:

* disponibilidad;
* Desplazamiento;
* tiempo de preparación;
* logística;
* o periodo de compromiso,

deberá utilizarse `BuqueBase` conforme a las reglas del dominio.

La relación organizativa entre Centro y Buque no deberá utilizarse como sustituto de `BuqueBase`.

Cuando existan diferentes bases históricas deberá respetarse su temporalidad.

---

### 7.25. Vehiculo como Recurso

Vehiculo podrá actuar como Recurso cuando resulte necesario para una actividad o Desplazamiento.

Su asignación deberá comprobarse conforme a:

* función prevista;
* disponibilidad;
* periodo de compromiso;
* características técnicas;
* capacidad;
* autorizaciones;
* Documentos;
* compatibilidad;
* y demás condiciones aplicables.

---

### 7.26. Remolque como Recurso

Remolque podrá actuar como Recurso cuando resulte necesario para transportar un Buque u otro elemento admitido.

La asignación deberá considerar:

* disponibilidad;
* capacidad;
* características;
* compatibilidad con Vehiculo;
* compatibilidad con la carga;
* autorizaciones;
* Documentos;
* y demás condiciones técnicas y funcionales aplicables.

---

### 7.27. Compatibilidad entre Buque, Remolque y Vehiculo

Cuando un Buque deba transportarse mediante Remolque y Vehiculo deberá comprobarse la compatibilidad del conjunto.

La compatibilidad podrá depender de:

* dimensiones;
* pesos;
* capacidades;
* características técnicas;
* autorizaciones;
* Documento;
* mantenimiento;
* y demás condiciones exigibles.

La compatibilidad no deberá implicar:

* asignación;
* utilización efectiva;
* ni realización del Desplazamiento.

---

### 7.28. Centro y lugar como Recurso

Centro, `LugarPractica`, `LugarExamen` u otro espacio podrán intervenir en actividades que necesiten disponibilidad o asignación.

La coincidencia física entre conceptos no deberá eliminar sus responsabilidades funcionales diferentes.

La disponibilidad de un espacio no deberá implicar automáticamente que resulte válido para cualquier:

* Practica;
* Examen;
* actividad;
* o función.

Cuando el lugar requiera validación especializada deberán aplicarse las reglas correspondientes.

---

### 7.29. Desplazamiento

Cuando el Recurso deba trasladarse entre un origen y un destino podrá existir un Desplazamiento funcionalmente relevante.

La asignación deberá considerar su efecto sobre:

* disponibilidad;
* Fechas;
* periodo de compromiso;
* compatibilidad;
* utilización de Vehiculo;
* utilización de Remolque;
* transporte de Buque;
* y demás condiciones logísticas.

`PRC-011` no deberá sustituir el Desplazamiento por la asignación.

---

### 7.30. Planificación

La planificación podrá proporcionar las condiciones temporales previstas necesarias para comprobar una asignación.

Podrán utilizarse:

* Fechas;
* duración;
* `EventoCalendario`;
* participantes;
* lugares;
* dependencias;
* y otros elementos de planificación.

La asignación deberá mantenerse como un hecho funcional distinto.

Una modificación de planificación deberá provocar la revisión de las asignaciones afectadas cuando corresponda.

---

### 7.31. Conflicto de asignación

Existirá un conflicto cuando un Recurso no pueda satisfacer simultáneamente las condiciones de dos o más compromisos.

Podrá producirse, entre otros motivos, por:

* solapamiento temporal;
* incompatibilidad de actividades;
* imposibilidad logística;
* Desplazamiento;
* mantenimiento;
* periodo insuficiente entre actividades;
* o cualquier otra restricción aplicable.

No deberá confirmarse una nueva asignación mientras exista un conflicto incompatible con su utilización.

---

### 7.32. Sustitución de Recurso

Sustitución representa el cambio de un Recurso previamente asignado por otro.

La sustitución deberá comprobar las mismas condiciones necesarias que una nueva asignación.

Deberán mantenerse diferenciados:

* Recurso anterior;
* nuevo Recurso;
* periodo anterior;
* nuevo periodo cuando corresponda;
* y utilización efectiva.

La sustitución no deberá borrar automáticamente la asignación anterior cuando esta tenga relevancia histórica.

---

### 7.33. Finalización de la asignación

Una asignación podrá dejar de resultar aplicable cuando finalice:

* la actividad;
* el periodo de compromiso;
* la necesidad funcional;
* o cualquier otra condición que determine su vigencia.

La finalización no deberá eliminar el histórico de la asignación.

---

### 7.34. Asignación histórica

Una asignación histórica representa una vinculación de Recurso que tuvo significado funcional en un momento anterior.

Deberá poder conservarse cuando resulte necesario para determinar:

* qué Recurso estaba asignado;
* para qué actividad;
* durante qué periodo;
* y qué relación tuvo con el hecho finalmente realizado.

Las modificaciones posteriores no deberán reescribir su significado histórico.

---

### 7.35. Asignación efectiva

Cuando resulte relevante deberá poder determinarse qué asignación fue efectivamente utilizada durante un hecho histórico.

La asignación efectiva podrá coincidir o no con la inicialmente prevista.

La diferencia deberá conservarse sin modificar artificialmente el histórico previo.

---

### 7.36. Multiplicidad de recursos

Una actividad podrá necesitar más de un Recurso.

También podrá necesitar:

* varios recursos de la misma naturaleza;
* recursos de naturalezas distintas;
* recursos para funciones diferentes;
* o combinaciones de recursos dependientes entre sí.

La asignación de un Recurso no deberá implicar que todas las necesidades de la actividad hayan quedado satisfechas.

---

### 7.37. Función del Recurso

Cuando un mismo elemento pueda desempeñar funciones diferentes deberá poder determinarse la función concreta para la que se encuentra asignado.

La función podrá depender del contexto y, cuando corresponda, clasificarse mediante `Tipo`.

La función contextual no deberá modificar la naturaleza propia del elemento.

---

### 7.38. Tipo

`Tipo` podrá intervenir cuando resulte necesario clasificar:

* función del Recurso;
* modalidad de utilización;
* condición;
* Estado;
* u otro significado extensible admitido por el dominio.

La clasificación mediante `Tipo` no deberá sustituir las relaciones funcionales necesarias para interpretar una asignación.

---

### 7.39. Estado

Cuando una asignación o concepto relacionado necesite expresar una situación funcional podrá utilizar Estado conforme al modelo de dominio.

Estado no deberá utilizarse como sustituto de:

* Fecha;
* periodo;
* adecuación;
* disponibilidad;
* asignación;
* utilización efectiva;
* ni histórico.

`PRC-011` no deberá establecer por sí mismo un catálogo técnico cerrado de Estados.

---

### 7.40. Documento

Documento podrá intervenir cuando resulte necesario acreditar una condición del Recurso.

Podrá corresponder, según el contexto, a:

* autorización;
* inspección;
* certificación;
* habilitación;
* documentación técnica;
* documentación administrativa;
* u otra evidencia necesaria.

La existencia de Documento no deberá implicar automáticamente:

* vigencia;
* adecuación;
* compatibilidad;
* disponibilidad;
* ni asignación.

---

### 7.41. Normativa

Normativa podrá determinar condiciones necesarias para utilizar un Recurso.

Podrá afectar, entre otros aspectos, a:

* capacitación;
* autorizaciones;
* características técnicas;
* ámbito de utilización;
* mantenimiento;
* inspecciones;
* Documentos;
* vigencia;
* y compatibilidad.

Cuando resulte aplicable deberá utilizarse la disposición correspondiente al contexto y momento funcional.

---

### 7.42. Configuracion

Configuracion podrá proporcionar criterios o valores propuestos relacionados con la selección o utilización de recursos.

Dichos valores no deberán sustituir la comprobación funcional de:

* adecuación;
* disponibilidad;
* compatibilidad;
* vigencia;
* ni asignación.

Cuando una Configuracion haya determinado una condición materializada y dicha información resulte históricamente relevante deberá conservarse suficiente contexto para interpretar la decisión.

---

### 7.43. Asignación de seguridad

Una asignación funcional de Recurso deberá mantenerse diferenciada de las asignaciones de seguridad.

La relación de un Usuario, Persona u otro elemento con una actividad como Recurso no deberá otorgar automáticamente:

* Rol;
* Permiso;
* ámbito de acceso;
* autorización técnica;
* ni responsabilidad de seguridad.

Las responsabilidades de seguridad deberán mantenerse en su ámbito especializado.

---

### 7.44. Histórico funcional

El histórico funcional de las asignaciones deberá permitir reconstruir, cuando resulte necesario:

* actividad;
* necesidad;
* Recurso;
* función;
* adecuación;
* disponibilidad;
* compatibilidad;
* periodo de compromiso;
* Fechas;
* asignaciones anteriores;
* sustituciones;
* utilización efectiva;
* planificación relacionada;
* Desplazamientos;
* y demás condiciones relevantes.

La reconstrucción no deberá depender exclusivamente de `Auditoria`.

---

### 7.45. Auditoria

`Auditoria` podrá conservar las acciones realizadas sobre la gestión de recursos conforme a las reglas generales.

Sin embargo:

**Auditoria no sustituye el histórico funcional de la asignación.**

No deberá dependerse exclusivamente de Auditoria para determinar:

* qué Recurso fue asignado;
* a qué actividad;
* para qué función;
* durante qué periodo;
* qué sustituciones se produjeron;
* ni qué Recurso fue utilizado efectivamente.

---

### 7.46. Principio conceptual de asignación

Los conceptos implicados en `PRC-011` deberán interpretarse conforme al siguiente principio:

**un Recurso es un elemento del dominio utilizado contextualmente dentro de una actividad y solo podrá asignarse cuando resulte adecuado, disponible y compatible durante el periodo completo en que deba permanecer comprometido.**

Por tanto:

* Recurso no sustituye la naturaleza propia del elemento;
* candidato no equivale a Recurso asignado;
* adecuación no equivale a disponibilidad;
* disponibilidad no equivale a compatibilidad;
* compatibilidad no equivale a asignación;
* asignación no equivale a utilización efectiva;
* planificación no equivale a asignación;
* `EventoCalendario` no equivale a asignación;
* Desplazamiento no equivale a asignación;
* Documento no equivale a vigencia;
* Configuracion no equivale a decisión efectiva;
* asignación funcional no equivale a asignación de seguridad;
* y `Auditoria` no sustituye la trazabilidad funcional.

---

## 8. Actividades principales

### 8.1. Identificar la actividad

Deberá identificarse la actividad que necesita uno o más recursos.

La actividad deberá conservar su identidad funcional propia.

No deberá realizarse una asignación sin poder determinar suficientemente:

* qué actividad se pretende desarrollar;
* qué necesidad debe satisfacerse;
* y en qué contexto será utilizado el Recurso.

---

### 8.2. Identificar las necesidades de recursos

Deberán identificarse las necesidades concretas de la actividad.

Cada necesidad deberá expresar la función que debe ser satisfecha.

Podrán existir:

* una única necesidad;
* varias necesidades diferentes;
* varias necesidades de la misma naturaleza;
* o necesidades relacionadas entre sí.

La identificación de una necesidad no deberá implicar que exista todavía un Recurso válido para satisfacerla.

---

### 8.3. Determinar las condiciones de cada necesidad

Para cada necesidad deberán identificarse las condiciones que debe cumplir el Recurso.

Podrán incluir, según corresponda:

* naturaleza del Recurso;
* función;
* clasificación mediante `Tipo`;
* características técnicas;
* capacitación;
* autorizaciones;
* Documentos;
* vigencia;
* disponibilidad;
* compatibilidad;
* lugar;
* periodo;
* Normativa;
* y demás reglas específicas aplicables.

---

### 8.4. Identificar recursos candidatos

Deberán identificarse los elementos del dominio que potencialmente puedan satisfacer cada necesidad.

La consideración de un elemento como candidato no deberá implicar automáticamente que:

* sea adecuado;
* esté disponible;
* sea compatible;
* pueda ser asignado;
* ni llegue a utilizarse efectivamente.

---

### 8.5. Comprobar la naturaleza propia del candidato

Antes de evaluar la asignación deberá comprobarse la naturaleza funcional del candidato.

Deberán aplicarse las reglas propias del concepto correspondiente.

No deberá utilizarse la condición genérica de Recurso para evitar la comprobación de las reglas específicas de:

* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* lugar;
* Personal;
* u otros conceptos.

---

### 8.6. Comprobar la adecuación

Deberá comprobarse si cada candidato puede desempeñar válidamente la función concreta requerida.

La adecuación deberá determinarse conforme a:

* naturaleza del Recurso;
* función prevista;
* condiciones de la actividad;
* `Tipo` cuando corresponda;
* condiciones técnicas;
* condiciones administrativas;
* Normativa;
* y reglas especializadas aplicables.

Un candidato no deberá considerarse adecuado únicamente por pertenecer a la categoría esperada.

---

### 8.7. Comprobar condiciones especializadas

Cuando el Recurso pertenezca a un concepto con reglas específicas deberán comprobarse dichas condiciones.

Podrán resultar relevantes, según el caso:

* capacitación del Instructor;
* vigencia de habilitaciones;
* adecuación del Buque;
* compatibilidad entre Buque, Remolque y Vehiculo;
* validez funcional de lugares;
* capacidad;
* mantenimiento;
* inspecciones;
* Documentos;
* autorizaciones;
* y demás condiciones especializadas.

---

### 8.8. Determinar el periodo de compromiso

Deberá determinarse el periodo completo durante el que el Recurso necesita permanecer comprometido.

No deberá utilizarse automáticamente la duración principal de la actividad como único periodo relevante.

Podrán incluirse:

* preparación;
* carga;
* Desplazamiento de ida;
* utilización;
* Desplazamiento de regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* y otras operaciones necesarias.

---

### 8.9. Determinar Fechas relevantes

Cuando la temporalidad de la asignación requiera Fechas funcionales deberán identificarse las correspondientes.

Podrán intervenir, según el contexto:

* inicio del compromiso;
* fin del compromiso;
* Fecha de asignación;
* Fecha de sustitución;
* Fecha de liberación;
* Fechas de vigencia;
* y demás momentos relevantes.

Las marcas temporales técnicas no deberán sustituir dichas Fechas.

---

### 8.10. Consultar la planificación relacionada

Cuando la actividad disponga de planificación deberá utilizarse la información necesaria procedente de `PRC-010`.

Podrán resultar relevantes:

* `EventoCalendario`;
* Fecha prevista;
* duración;
* participantes;
* lugar;
* dependencias;
* Desplazamientos;
* y demás condiciones operativas.

La planificación deberá utilizarse para evaluar la asignación.

No deberá convertirse automáticamente en asignación.

---

### 8.11. Comprobar disponibilidad

Deberá comprobarse la disponibilidad del candidato durante todo el periodo de compromiso.

La comprobación deberá considerar, cuando corresponda:

* otras asignaciones;
* otras actividades;
* planificación;
* `EventoCalendario`;
* Desplazamientos;
* mantenimiento;
* inspecciones;
* averías;
* reservas;
* periodos de preparación;
* periodos de retorno;
* y demás compromisos relevantes.

No deberá asignarse un Recurso que no se encuentre disponible durante el periodo necesario.

---

### 8.12. Comprobar compatibilidad

Deberá comprobarse que el candidato no presenta incompatibilidades con las condiciones previstas de la actividad.

La compatibilidad podrá depender de:

* actividad;
* lugar;
* periodo;
* otros recursos;
* participantes;
* condiciones técnicas;
* condiciones administrativas;
* Desplazamiento;
* y demás restricciones aplicables.

---

### 8.13. Comprobar vigencia

Cuando alguna condición necesaria esté sometida a vigencia deberá comprobarse que continúa siendo válida durante el momento o periodo en que resulte exigible.

Podrán estar sometidos a vigencia:

* habilitaciones;
* titulaciones;
* certificaciones;
* autorizaciones;
* inspecciones;
* Documentos;
* mantenimiento;
* y otras condiciones.

La validez histórica anterior no deberá implicar vigencia actual.

---

### 8.14. Comprobar Documentos

Cuando la asignación dependa de documentación deberá comprobarse:

* existencia;
* correspondencia;
* validez;
* vigencia;
* finalidad;
* y aplicabilidad.

La existencia de un Documento no deberá implicar automáticamente que el Recurso resulte asignable.

---

### 8.15. Comprobar Normativa aplicable

Cuando la utilización del Recurso dependa de Normativa deberá determinarse la disposición aplicable conforme al contexto.

Podrán resultar relevantes:

* vigencia;
* ámbito;
* Fecha;
* actividad;
* naturaleza del Recurso;
* y función que vaya a desempeñar.

---

### 8.16. Comprobar conflictos de asignación

Deberán identificarse los conflictos conocidos con otros compromisos del Recurso.

Podrán existir conflictos por:

* solapamiento temporal;
* incompatibilidad funcional;
* imposibilidad logística;
* Desplazamiento;
* mantenimiento;
* tiempos insuficientes entre actividades;
* o cualquier otra restricción aplicable.

---

### 8.17. Comprobar combinaciones de recursos

Cuando una necesidad dependa de varios recursos relacionados deberá comprobarse la compatibilidad del conjunto.

Deberá evitarse validar cada Recurso de forma aislada cuando la utilización correcta dependa de la combinación entre ellos.

Podrá resultar especialmente relevante para:

* Buque;
* Remolque;
* Vehiculo;
* participantes;
* lugar;
* y demás elementos dependientes.

---

### 8.18. Determinar recursos válidos

Después de las comprobaciones anteriores deberán identificarse los candidatos que satisfacen las condiciones necesarias.

Deberán mantenerse diferenciados:

* candidatos descartados;
* candidatos válidos;
* Recurso seleccionado;
* y Recurso finalmente utilizado.

La existencia de varios candidatos válidos no deberá implicar que todos sean asignados.

---

### 8.19. Seleccionar el Recurso

Cuando exista más de un candidato válido deberá seleccionarse el Recurso conforme a los criterios funcionales aplicables.

`PRC-011` no deberá establecer por sí mismo un criterio universal de selección cuando dicho criterio dependa del contexto, Configuracion, responsable o reglas especializadas.

La selección deberá conservar suficiente contexto cuando resulte necesario interpretar posteriormente la decisión.

---

### 8.20. Confirmar nuevamente las condiciones antes de asignar

Antes de consolidar la asignación deberá comprobarse que las condiciones relevantes continúan siendo válidas.

Deberá verificarse especialmente:

* adecuación;
* disponibilidad;
* compatibilidad;
* vigencia;
* periodo de compromiso;
* y ausencia de conflictos incompatibles.

La evaluación previa no deberá impedir una nueva comprobación cuando las condiciones puedan haber cambiado.

---

### 8.21. Establecer la asignación

Cuando todas las condiciones necesarias estén satisfechas deberá poder establecerse la asignación del Recurso a la actividad.

La asignación deberá permitir determinar, cuando corresponda:

* actividad;
* necesidad;
* Recurso;
* función;
* periodo;
* Fechas;
* y contexto funcional.

---

### 8.22. Comprobar la satisfacción de todas las necesidades

Cuando la actividad requiera varios recursos deberá comprobarse si todas las necesidades se encuentran cubiertas.

La asignación de un Recurso no deberá implicar que la actividad disponga automáticamente de todos los recursos necesarios.

---

### 8.23. Revisar una asignación existente

Cuando cambie alguna condición relevante deberá revisarse la asignación afectada.

Podrán requerir revisión:

* planificación;
* Fechas;
* periodo de compromiso;
* actividad;
* lugar;
* disponibilidad;
* compatibilidad;
* vigencia;
* mantenimiento;
* Documentos;
* capacitación;
* Desplazamiento;
* o demás condiciones aplicables.

---

### 8.24. Determinar si la asignación continúa siendo válida

Después de la revisión deberá determinarse si la asignación existente puede mantenerse.

Cuando continúe satisfaciendo todas las condiciones necesarias no deberá sustituirse únicamente por haberse producido una revisión.

---

### 8.25. Identificar la necesidad de sustitución

Cuando el Recurso deje de resultar válido para la actividad deberá determinarse si resulta necesaria una sustitución.

Podrán motivarla, entre otras causas:

* indisponibilidad;
* pérdida de adecuación;
* pérdida de vigencia;
* avería;
* incompatibilidad sobrevenida;
* cambio de planificación;
* cambio de actividad;
* cambio de lugar;
* modificación del Desplazamiento;
* o cualquier otra condición aplicable.

---

### 8.26. Seleccionar un Recurso sustituto

Cuando sea necesaria una sustitución deberá identificarse y validar el nuevo Recurso mediante las mismas comprobaciones exigibles para una asignación inicial.

El hecho de sustituir un Recurso no deberá reducir los criterios de validación.

---

### 8.27. Conservar la asignación anterior

Antes de consolidar una sustitución deberá conservarse la información de la asignación anterior cuando resulte necesaria para interpretar el histórico.

No deberá modificarse retroactivamente:

* qué Recurso estaba asignado;
* durante qué periodo;
* ni cuál fue su contexto.

---

### 8.28. Consolidar la sustitución

Cuando el nuevo Recurso resulte válido deberá consolidarse la sustitución.

Deberá poder determinarse:

* Recurso anterior;
* nuevo Recurso;
* actividad;
* función;
* Fecha o periodo del cambio;
* y demás información necesaria.

---

### 8.29. Revisar planificación tras cambios de recursos

Cuando una asignación o sustitución afecte a la planificación deberá determinarse si `PRC-010` necesita revisar:

* Fechas;
* duración;
* lugar;
* participantes;
* otras asignaciones;
* dependencias;
* o Desplazamientos.

`PRC-011` no deberá modificar automáticamente la planificación.

---

### 8.30. Revisar Desplazamiento

Cuando el Recurso asignado forme parte de un Desplazamiento deberá comprobarse si la asignación o sustitución obliga a revisar dicho hecho.

Podrán verse afectados:

* origen;
* destino;
* Vehiculo;
* Remolque;
* Buque;
* Personas;
* Fechas;
* duración;
* y periodo de compromiso.

La gestión completa deberá mantenerse en `PRC-012`.

---

### 8.31. Revisar asignaciones de seguridad cuando corresponda

Cuando una modificación de Recurso afecte a responsabilidades o ámbitos de seguridad deberá identificarse la necesidad de revisar el proceso correspondiente.

La asignación funcional no deberá modificar automáticamente:

* Rol;
* Permiso;
* ámbito;
* autorización;
* ni otra asignación de seguridad.

---

### 8.32. Determinar la finalización del compromiso

Cuando el Recurso deje de ser necesario deberá poder determinarse el final del periodo de compromiso.

La liberación deberá considerar, cuando corresponda:

* retorno;
* descarga;
* reacondicionamiento;
* mantenimiento;
* devolución;
* y demás actuaciones pendientes.

No deberá considerarse disponible antes de finalizar las obligaciones necesarias.

---

### 8.33. Conservar la utilización efectiva cuando corresponda

Cuando resulte necesario deberá poder diferenciarse entre:

* Recurso inicialmente asignado;
* Recurso posteriormente sustituido;
* y Recurso realmente utilizado.

La utilización efectiva deberá conservarse en el contexto funcional correspondiente.

No deberá reescribirse la asignación previa para aparentar que siempre coincidió con la utilización efectiva.

---

### 8.34. Conservar la trazabilidad

Deberá conservarse suficiente información para reconstruir posteriormente:

* actividad;
* necesidad;
* candidatos;
* Recurso asignado;
* función;
* condiciones comprobadas;
* periodo de compromiso;
* Fechas;
* sustituciones;
* utilización efectiva;
* planificación;
* Desplazamientos;
* y demás hechos funcionales relevantes.

La reconstrucción no deberá depender exclusivamente de `Auditoria`.

---

## 9. Decisiones y condiciones

### 9.1. ¿Existe una actividad identificable?

No deberá realizarse una asignación cuando no pueda determinarse suficientemente la actividad que necesita el Recurso.

---

### 9.2. ¿Existe una necesidad de Recurso?

Toda asignación deberá responder a una necesidad funcional concreta.

No deberá asignarse un Recurso sin poder determinar la función que pretende satisfacer.

---

### 9.3. ¿Existe algún candidato?

Cuando no existan candidatos deberá mantenerse la situación como necesidad no cubierta.

No deberá crearse artificialmente una asignación.

---

### 9.4. ¿El candidato conserva una naturaleza válida?

Deberán aplicarse las reglas propias del concepto que actúa como Recurso.

---

### 9.5. ¿El candidato resulta adecuado?

Solo deberá continuar como candidato válido cuando pueda desempeñar correctamente la función prevista.

---

### 9.6. ¿Existen condiciones especializadas?

Cuando existan deberán comprobarse antes de asignar.

---

### 9.7. ¿La capacitación del Instructor es suficiente?

Cuando el candidato sea Instructor deberá comprobarse la capacitación exigible para la actividad concreta.

---

### 9.8. ¿La capacitación continúa vigente?

Cuando la capacitación, habilitación, certificación o autorización esté sometida a vigencia deberá encontrarse vigente en el momento correspondiente.

---

### 9.9. ¿El Buque resulta adecuado?

Cuando el candidato sea Buque deberá comprobarse su adecuación específica a la actividad.

---

### 9.10. ¿Existe compatibilidad entre Buque, Remolque y Vehiculo?

Cuando deban utilizarse conjuntamente deberá comprobarse la compatibilidad técnica y funcional de la combinación.

---

### 9.11. ¿Cuál es el periodo completo de compromiso?

Deberá determinarse antes de evaluar definitivamente la disponibilidad.

---

### 9.12. ¿El Recurso está disponible durante todo el periodo?

No deberá asignarse cuando exista indisponibilidad dentro de una parte relevante del periodo de compromiso.

---

### 9.13. ¿Existe compatibilidad con la actividad?

La disponibilidad temporal no deberá considerarse suficiente.

---

### 9.14. ¿Existen conflictos con otras asignaciones?

Cuando exista un conflicto incompatible no deberá confirmarse la asignación.

---

### 9.15. ¿Las condiciones sometidas a vigencia continúan siendo válidas?

Cuando la respuesta sea negativa deberá impedirse la asignación mientras la condición resulte exigible.

---

### 9.16. ¿Existe Documento suficiente cuando resulta necesario?

Deberá comprobarse su validez y aplicabilidad.

---

### 9.17. ¿La Normativa permite la utilización?

Cuando la actividad o Recurso estén sometidos a Normativa deberá utilizarse la disposición aplicable.

---

### 9.18. ¿El lugar resulta compatible?

Cuando el Recurso dependa del lugar deberá comprobarse dicha compatibilidad.

---

### 9.19. ¿El Desplazamiento es viable?

Cuando forme parte necesaria del compromiso deberá comprobarse su efecto sobre disponibilidad y compatibilidad.

---

### 9.20. ¿Existen varios candidatos válidos?

Cuando existan deberá aplicarse el criterio de selección correspondiente.

No deberán asignarse automáticamente todos los candidatos.

---

### 9.21. ¿Puede confirmarse la asignación?

Solo deberá confirmarse cuando se encuentren satisfechas todas las condiciones aplicables.

---

### 9.22. ¿Todas las necesidades de la actividad se encuentran cubiertas?

Cuando falte alguna necesidad deberá mantenerse diferenciada de aquellas que sí dispongan de Recurso asignado.

---

### 9.23. ¿Ha cambiado alguna condición relevante?

Cuando cambie deberá revisarse la asignación afectada.

---

### 9.24. ¿La asignación existente continúa siendo válida?

Cuando continúe siendo válida deberá poder mantenerse.

---

### 9.25. ¿Es necesaria una sustitución?

Solo deberá sustituirse el Recurso cuando exista una causa funcional que invalide o haga inaplicable la asignación anterior.

---

### 9.26. ¿El Recurso sustituto cumple todas las condiciones?

La sustitución deberá someterse a las mismas comprobaciones que una nueva asignación.

---

### 9.27. ¿La sustitución afecta a la planificación?

Cuando la afecte deberá revisarse `PRC-010`.

---

### 9.28. ¿La sustitución afecta al Desplazamiento?

Cuando la afecte deberá revisarse `PRC-012`.

---

### 9.29. ¿La sustitución afecta a seguridad?

Cuando la afecte deberá revisarse el proceso especializado correspondiente.

---

### 9.30. ¿Ha finalizado realmente el periodo de compromiso?

Un Recurso no deberá considerarse liberado mientras permanezcan actuaciones necesarias relacionadas con su utilización.

---

### 9.31. ¿La utilización efectiva coincide con la asignación?

Cuando exista una diferencia funcionalmente relevante deberá conservarse sin reescribir la asignación histórica.

---

## 10. Excepciones

### 10.1. Actividad inexistente o no identificable

No deberá establecerse una asignación cuando no pueda determinarse la actividad correspondiente.

---

### 10.2. Necesidad no identificada

No deberá asignarse un Recurso sin poder determinar la función concreta que debe satisfacer.

---

### 10.3. Utilización genérica de Recurso para evitar reglas específicas

No deberá utilizarse la condición de Recurso como sustituto de las reglas propias del concepto participante.

---

### 10.4. Candidato considerado automáticamente adecuado

No deberá inferirse adecuación únicamente por:

* pertenecer a una categoría;
* compartir `Tipo`;
* haber sido utilizado anteriormente;
* pertenecer a la Empresa;
* ni encontrarse disponible.

---

### 10.5. Recurso disponible pero no adecuado

No deberá asignarse un Recurso únicamente porque se encuentre libre durante el periodo correspondiente.

---

### 10.6. Recurso adecuado pero no disponible

No deberá asignarse un Recurso que se encuentre comprometido o indisponible durante el periodo necesario.

---

### 10.7. Recurso adecuado y disponible pero incompatible

No deberá confirmarse la asignación cuando exista una incompatibilidad funcional, técnica, administrativa, espacial, temporal o logística.

---

### 10.8. Instructor sin capacitación suficiente

No deberá asignarse un Instructor a una actividad para la que no disponga de la capacitación exigible.

---

### 10.9. Capacitación no vigente

No deberá utilizarse una capacitación, habilitación, certificación o autorización cuya vigencia haya finalizado cuando resulte necesaria para la actividad.

---

### 10.10. Buque no adecuado

No deberá asignarse un Buque que no reúna las condiciones exigibles para la actividad concreta.

---

### 10.11. Compatibilidad de transporte no comprobada

No deberá asignarse una combinación de Buque, Remolque y Vehiculo sin comprobar la compatibilidad técnica y funcional cuando resulte necesaria.

---

### 10.12. Documento inexistente o inválido

No deberá considerarse satisfecha una condición documental cuando no exista evidencia suficiente o el Documento no resulte válido.

---

### 10.13. Condición administrativa incumplida

No deberá asignarse el Recurso cuando carezca de una autorización, habilitación, inscripción o condición administrativa exigible.

---

### 10.14. Periodo de compromiso incompleto

No deberá evaluarse la disponibilidad considerando únicamente la duración principal de la actividad cuando existan tiempos adicionales necesarios.

---

### 10.15. Desplazamiento ignorado

No deberá considerarse disponible un Recurso cuando el Desplazamiento necesario produzca un conflicto temporal o funcional.

---

### 10.16. Retorno ignorado

No deberá considerarse liberado un Recurso mientras continúe comprometido por el regreso u otras actuaciones posteriores.

---

### 10.17. Conflicto de asignaciones

No deberá confirmarse una asignación incompatible con otro compromiso funcional vigente del mismo Recurso.

---

### 10.18. Varias necesidades tratadas como una única asignación

La asignación de un Recurso no deberá interpretarse automáticamente como satisfacción de todas las necesidades de la actividad.

---

### 10.19. Varios candidatos válidos asignados automáticamente

La existencia de varios candidatos adecuados no deberá implicar la asignación simultánea de todos ellos salvo que la actividad realmente necesite varios recursos.

---

### 10.20. Asignación inferida desde la planificación

La aparición de un Recurso dentro de una planificación o `EventoCalendario` no deberá considerarse automáticamente una asignación funcional confirmada.

---

### 10.21. Planificación modificada sin revisión de la asignación

Cuando una reprogramación afecte a las condiciones de utilización del Recurso deberá revisarse la asignación correspondiente.

---

### 10.22. Asignación modificada automáticamente por reprogramación

La modificación de la planificación no deberá sustituir o cancelar automáticamente una asignación sin determinar el efecto real del cambio.

---

### 10.23. Sustitución sin nueva validación

No deberá sustituirse un Recurso por otro sin comprobar nuevamente:

* adecuación;
* disponibilidad;
* compatibilidad;
* vigencia;
* y demás condiciones exigibles.

---

### 10.24. Pérdida de la asignación anterior

Una sustitución no deberá eliminar la información anterior cuando resulte necesaria para reconstruir el histórico.

---

### 10.25. Asignación histórica modificada

No deberá reescribirse una asignación anterior para reflejar condiciones posteriores.

---

### 10.26. Utilización efectiva inferida desde la asignación

No deberá considerarse que un Recurso fue utilizado únicamente porque hubiera sido asignado.

---

### 10.27. Asignación modificada para coincidir con la utilización efectiva

Cuando el Recurso finalmente utilizado sea diferente del inicialmente asignado deberá conservarse la diferencia histórica correspondiente.

---

### 10.28. Recurso liberado prematuramente

No deberá considerarse disponible mientras continúe comprometido por:

* Desplazamiento;
* descarga;
* devolución;
* reacondicionamiento;
* mantenimiento;
* u otra actuación necesaria.

---

### 10.29. Configuracion utilizada como asignación efectiva

Un valor o criterio procedente de Configuracion no deberá convertirse automáticamente en una asignación sin realizar las comprobaciones funcionales correspondientes.

---

### 10.30. Asignación funcional utilizada como autorización de seguridad

La asignación de un Recurso no deberá otorgar automáticamente Rol, Permiso, ámbito ni otra capacidad de seguridad.

---

### 10.31. Autorización de seguridad utilizada como asignación funcional

La existencia de Rol, Permiso o asignación de seguridad no deberá implicar automáticamente que la Persona o elemento haya sido asignado como Recurso a una actividad.

---

### 10.32. Normativa no aplicable

No deberá utilizarse una disposición normativa que no corresponda al contexto funcional y temporal de la asignación.

---

### 10.33. Aplicación retroactiva automática de nuevas condiciones

Los cambios posteriores en:

* Normativa;
* Configuracion;
* condiciones técnicas;
* reglas administrativas;
* capacitación;
* Documentos;
* o demás criterios

no deberán modificar automáticamente el significado histórico de una asignación ya producida.

---

### 10.34. Pérdida del periodo histórico

Las modificaciones posteriores no deberán impedir determinar durante qué periodo permaneció asignado el Recurso cuando dicha información tenga relevancia funcional.

---

### 10.35. Pérdida de trazabilidad en sustituciones sucesivas

Cuando existan varias sustituciones deberá poder reconstruirse la evolución necesaria entre:

* Recurso inicialmente asignado;
* sustituciones posteriores;
* y Recurso finalmente utilizado.

---

### 10.36. Dependencia exclusiva de Auditoria

No deberá dependerse exclusivamente de `Auditoria` para reconstruir:

* actividad;
* necesidad;
* Recurso;
* asignación;
* función;
* periodo;
* Fechas;
* sustituciones;
* utilización efectiva;
* planificación;
* ni demás hechos funcionales relevantes.

El histórico deberá conservarse mediante los conceptos propios del dominio.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-REC-001 — Utilizar elementos del dominio como recursos conservando su naturaleza y contexto

`RF-REC-001` constituye un requisito funcional directo y nuclear de `PRC-011`.

El sistema deberá permitir que un elemento del dominio actúe como Recurso de una actividad cuando dicha utilización resulte aplicable.

La utilización como Recurso deberá:

* depender del contexto;
* responder a las condiciones de la actividad;
* permitir determinar la función desempeñada cuando resulte necesario;
* y conservar la naturaleza propia del elemento.

La condición de Recurso deberá mantenerse contextual.

No deberá sustituir:

* la identidad;
* las relaciones;
* ni las reglas específicas

del concepto participante.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-REC-002 — Validar y conservar la asignación de un Recurso

`RF-REC-002` constituye el requisito funcional directo y nuclear principal de `PRC-011`.

Antes de confirmar la asignación o utilización de un Recurso deberá comprobarse que resulta válido para:

* la función concreta;
* y las condiciones previstas de la actividad.

La validación deberá considerar, cuando corresponda:

* naturaleza del Recurso;
* función concreta;
* clasificación mediante `Tipo`;
* condiciones de la actividad;
* reglas específicas del concepto participante;
* disponibilidad;
* compatibilidad;
* periodo de asignación;
* y periodo completo durante el que permanezca comprometido.

El periodo completo podrá incluir:

* preparación;
* Desplazamiento de ida;
* utilización;
* Desplazamiento de regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* y demás operaciones necesarias.

No deberá confirmarse una asignación cuando el Recurso:

* no resulte adecuado;
* no se encuentre disponible;
* o sea incompatible con las condiciones previstas.

Cuando la validez dependa del tiempo deberá poder determinarse el periodo durante el que permanece asignado.

Las modificaciones posteriores de planificación o asignación no deberán eliminar la información necesaria para determinar las asignaciones que resultaron efectivas en hechos históricos relevantes.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-REC-003 — Validar un Buque antes de su utilización como Recurso

`RF-REC-003` constituye un requisito funcional directo condicionado de `PRC-011` cuando el Recurso candidato sea un Buque.

Antes de utilizar un Buque como Recurso para una Practica u otra actividad deberá poder comprobarse que:

* se encuentra activo;
* está disponible;
* reúne las condiciones exigibles;
* y resulta adecuado para el uso concreto.

La validación específica del Buque deberá mantenerse como especialización de la validación general de Recurso.

La existencia de un Buque no deberá implicar que pueda ser asignado a cualquier actividad.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-REC-005 — Validar la compatibilidad de Buque, Remolque y Vehiculo

`RF-REC-005` constituye un requisito funcional directo condicionado de `PRC-011` cuando un Buque deba transportarse utilizando Remolque y Vehiculo.

Deberá poder comprobarse la compatibilidad técnica y funcional entre los elementos utilizados.

La compatibilidad podrá depender, cuando corresponda, de:

* dimensiones;
* pesos;
* capacidades;
* características técnicas;
* autorizaciones;
* Documento;
* mantenimiento;
* y demás condiciones exigibles.

La existencia de compatibilidad no deberá interpretarse como:

* asignación;
* utilización efectiva;
* ni realización del Desplazamiento.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-INS-002 — Validar la capacitación de un Instructor para una actividad

`RF-INS-002` constituye un requisito funcional directo condicionado de `PRC-011` cuando el Recurso candidato sea un Instructor.

Antes de asignar un Instructor a una actividad deberá comprobarse que dispone de la capacitación exigible para desarrollarla.

La comprobación deberá considerar, cuando corresponda:

* Titulo;
* Practica;
* actividad;
* clasificación mediante `Tipo`;
* habilitación;
* certificación;
* autorización;
* vigencia;
* ámbito de aplicación;
* Normativa;
* y demás condiciones aplicables.

La condición general de Instructor no deberá implicar capacidad para cualquier formación, Practica o actividad.

Cuando la capacitación esté sometida a vigencia deberá encontrarse vigente en el momento en que resulte exigible.

Una capacitación válida en un contexto no deberá considerarse automáticamente válida en cualquier otro.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo condicionado de `PRC-011` cuando la asignación necesite conservar temporalidad funcional.

Las Fechas necesarias para interpretar:

* inicio de asignación;
* fin de asignación;
* periodo de compromiso;
* sustitución;
* liberación;
* vigencia;
* u otros hechos temporales relevantes

deberán representarse mediante `Fecha`.

Las marcas temporales técnicas no deberán utilizarse como sustituto de dichas Fechas funcionales.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-001 — Determinar la Normativa aplicable

`RF-NOR-001` constituye un requisito funcional directo condicionado de `PRC-011` cuando la validez del Recurso o de su utilización dependa de Normativa.

Deberá determinarse la disposición aplicable conforme al contexto funcional y temporal correspondiente.

La existencia de Normativa no deberá implicar automáticamente que una disposición concreta resulte aplicable.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-002 — Conservar el contexto normativo histórico

`RF-NOR-002` constituye un requisito funcional directo condicionado de `PRC-011` cuando la validez, adecuación o utilización de un Recurso dependa de Normativa.

Deberá conservarse o poder reconstruirse qué contexto normativo justificaba, cuando corresponda:

* una condición del Recurso;
* su adecuación;
* una autorización;
* una restricción;
* una compatibilidad;
* la validez de una asignación;
* o cualquier otra decisión relevante.

Los cambios posteriores de Normativa no deberán modificar automáticamente:

* asignaciones anteriores;
* condiciones históricas;
* decisiones ya producidas;
* ni el significado funcional de una utilización ya consolidada.

No deberá utilizarse únicamente la Normativa vigente en el momento de consulta para reinterpretar una asignación histórica.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y nuclear de `PRC-011`.

La información funcional necesaria para interpretar asignaciones anteriores deberá conservarse aunque posteriormente cambien:

* condiciones;
* relaciones;
* Normativa;
* planificación;
* Configuracion;
* disponibilidad;
* recursos;
* o demás elementos relacionados.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de las asignaciones ya producidas.

La reconstrucción histórica no deberá depender exclusivamente de `Auditoria`.

**Clasificación:** requisito funcional directo y nuclear.

---

### 11.2. Requisitos funcionales contextuales

#### RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito

`RF-DOC-003` constituye un requisito funcional contextual para `PRC-011`.

Cuando la asignación de un Recurso dependa de una condición que necesite acreditación formal deberá utilizarse la evidencia válida exigible.

La evidencia podrá corresponder, según las reglas aplicables, a:

* Documento;
* certificación;
* habilitación;
* autorización;
* inspección;
* evidencia interna;
* evidencia externa;
* u otro mecanismo admitido.

`PRC-011` deberá utilizar la acreditación necesaria para validar la asignación, pero no deberá sustituir `PRC-013`.

**Clasificación:** requisito funcional contextual.

---

#### RF-DOC-004 — Validar la vigencia de una acreditación documental

`RF-DOC-004` constituye un requisito funcional contextual para `PRC-011`.

Cuando un Documento, certificado, habilitación, autorización u otra acreditación necesaria para utilizar un Recurso esté sometida a vigencia deberá comprobarse que continúa siendo válida en el momento en que resulte exigible.

La existencia histórica de la acreditación no deberá implicar automáticamente vigencia actual.

**Clasificación:** requisito funcional contextual.

---

#### RF-CFG-002 — Conservar el efecto histórico de la configuración efectiva

`RF-CFG-002` constituye un requisito funcional contextual para `PRC-011` cuando valores procedentes de Configuracion hayan determinado condiciones relevantes de una asignación.

Cuando dichos valores tengan relevancia histórica deberá conservarse información suficiente para reconstruir qué configuración efectiva resultaba aplicable.

Los cambios posteriores de Configuracion no deberán modificar automáticamente el significado de una asignación anterior.

La conservación podrá realizarse mediante:

* valores materializados;
* o referencias suficientes.

No deberá requerirse necesariamente duplicar o versionar íntegramente la Configuracion.

**Clasificación:** requisito funcional contextual.

---

#### RF-REC-004 — Mantener la base física de un Buque mediante BuqueBase

`RF-REC-004` constituye un requisito funcional contextual para `PRC-011`.

Cuando la base física de un Buque resulte necesaria para determinar:

* disponibilidad;
* logística;
* Desplazamiento;
* tiempo de preparación;
* o periodo de compromiso,

deberá utilizarse `BuqueBase`.

`PRC-011` podrá utilizar dicha información para validar una asignación.

La gestión del histórico de bases del Buque deberá mantenerse en su responsabilidad funcional propia.

**Clasificación:** requisito funcional contextual.

---

#### RF-REC-006 — Conservar un Desplazamiento y su contexto funcional

`RF-REC-006` constituye un requisito funcional contextual para `PRC-011`.

Cuando una Persona o Recurso deba trasladarse por necesidades de la actividad y dicha información resulte funcionalmente relevante deberá poder conservarse el `Desplazamiento`.

`PRC-011` deberá considerar sus efectos sobre:

* disponibilidad;
* compatibilidad;
* periodo de compromiso;
* y viabilidad de la asignación.

La gestión completa del Desplazamiento deberá mantenerse en `PRC-012`.

**Clasificación:** requisito funcional contextual.

---

#### RF-CAL-004 — Planificar actividades mediante EventoCalendario

`RF-CAL-004` constituye un requisito funcional contextual para `PRC-011`.

Cuando la actividad disponga de planificación mediante `EventoCalendario`, `PRC-011` podrá utilizar:

* Fechas;
* duración;
* participantes;
* lugares;
* recursos;
* y demás información operativa

para determinar el periodo de compromiso y comprobar la disponibilidad.

La aparición de un Recurso en `EventoCalendario` no deberá implicar automáticamente su asignación funcional.

**Clasificación:** requisito funcional contextual.

---

#### RF-CAL-005 — Reprogramar una actividad conservando su contexto

`RF-CAL-005` constituye un requisito funcional contextual especialmente relacionado con `PRC-011`.

Cuando una reprogramación afecte a un Recurso deberá revisarse la asignación correspondiente.

La revisión deberá determinar el efecto real sobre:

* disponibilidad;
* compatibilidad;
* periodo;
* Desplazamiento;
* y demás condiciones aplicables.

La reprogramación no deberá modificar automáticamente la asignación.

**Clasificación:** requisito funcional contextual.

---

#### RF-CEN-005 — Validar un lugar para la actividad en la que vaya a utilizarse

`RF-CEN-005` constituye un requisito funcional contextual para `PRC-011`.

Cuando un lugar intervenga como elemento necesario para la actividad deberá comprobarse que resulta válido para la función concreta.

La disponibilidad temporal no deberá implicar automáticamente validez funcional.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-011`.

Cuando asignar, modificar, sustituir o finalizar una asignación constituya una operación protegida deberá comprobarse la autorización efectiva del Usuario correspondiente.

Deberán mantenerse diferenciadas:

* autorización para realizar la operación;
* y validez funcional de la asignación.

Disponer de Permiso no deberá hacer válida una asignación que incumpla las reglas del Recurso.

**Clasificación:** requisito funcional transversal y contextual.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-011` aquellos cuyo objeto principal sea:

* planificar completamente una actividad;
* realizar una Practica;
* gestionar completamente una convocatoria de Examen;
* gestionar un Desplazamiento;
* mantener la base física de un Buque como responsabilidad independiente;
* gestionar las condiciones generales de Instructor;
* validar completamente un lugar fuera del contexto de asignación;
* gestionar comunicaciones;
* gestionar obligaciones económicas;
* gestionar asignaciones de seguridad;
* emitir un Titulo;
* ni cerrar una Acta.

`PRC-011` podrá utilizar hechos de dichos ámbitos cuando resulten necesarios para validar una asignación, pero no deberá asumir sus procesos completos.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión inicial de `RF-000` determina como requisitos funcionales directos de `PRC-011`:

| Requisito | Función dentro de `PRC-011` |
| -------------- | ----------------------------------------------------------------------- |
| `RF-REC-001` | Utilizar elementos como recursos conservando su naturaleza y contexto |
| `RF-REC-002` | Validar y conservar la asignación de un Recurso |
| `RF-REC-003` | Validar específicamente un Buque cuando actúe como Recurso |
| `RF-REC-005` | Validar la compatibilidad entre Buque, Remolque y Vehiculo |
| `RF-CAL-001` | Representar las Fechas funcionales de la asignación |
| `RF-NOR-001` | Determinar la Normativa aplicable cuando resulte necesaria |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |
| `RF-INS-002` | Validar la capacitación del Instructor cuando actúe como Recurso |
| `RF-NOR-002` | Conservar el contexto normativo histórico cuando corresponda |

Se determinan:

**9 requisitos funcionales directos.**

Deberán distinguirse:

**Requisitos directos estructurales**

* `RF-REC-001`;
* `RF-REC-002`;
* `RF-AUD-001`.

**Requisitos directos condicionados**

* `RF-REC-003`;
* `RF-REC-005`;
* `RF-INS-002`;
* `RF-CAL-001`;
* `RF-NOR-001`;
* `RF-NOR-002`.

---

### 11.5. Criterio de frontera funcional

La trazabilidad de `PRC-011` deberá interpretarse conforme al siguiente principio:

**PRC-011 identifica, valida y asigna recursos a una actividad; no convierte la condición contextual de Recurso en identidad propia ni sustituye los procesos especializados de los elementos participantes.**

Por tanto:

* elemento del dominio no equivale a Recurso en todos los contextos;
* candidato no equivale a Recurso válido;
* Recurso válido no equivale a Recurso disponible;
* disponibilidad no equivale a adecuación;
* adecuación no equivale a compatibilidad;
* compatibilidad no equivale a asignación;
* planificación no equivale a asignación;
* asignación no equivale a utilización efectiva;
* asignación no equivale a Desplazamiento;
* compatibilidad de transporte no equivale a utilización efectiva;
* Permiso no equivale a validez funcional de la asignación;
* y `Auditoria` no sustituye el histórico funcional.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-REC-001 — Utilización contextual de recursos

`RN-REC-001` constituye una regla de negocio directa y nuclear de `PRC-011`.

Un elemento del dominio podrá actuar como Recurso de una actividad sin perder su naturaleza propia.

Su utilización como Recurso deberá depender:

* del contexto;
* y de las condiciones de la actividad correspondiente.

La función contextual de Recurso no deberá sustituir las reglas específicas del elemento.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-REC-002 — Adecuación del recurso

`RN-REC-002` constituye una regla de negocio directa y nuclear de `PRC-011`.

Un Recurso asignado deberá satisfacer las condiciones necesarias para desempeñar la función para la que haya sido asignado.

La adecuación deberá comprobarse conforme a:

* naturaleza del Recurso;
* función concreta;
* clasificación mediante `Tipo` cuando corresponda;
* condiciones de la actividad;
* y reglas específicas del concepto participante.

La condición genérica de Recurso no deberá utilizarse para sustituir las condiciones propias de:

* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* ni demás conceptos participantes.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-REC-003 — Disponibilidad y compatibilidad de recursos

`RN-REC-003` constituye una regla de negocio directa y nuclear de `PRC-011`.

Un Recurso no deberá asignarse o utilizarse cuando:

* no se encuentre disponible;
* o exista incompatibilidad con las condiciones previstas de la actividad.

La disponibilidad deberá considerar el periodo completo durante el que permanezca comprometido.

Podrá incluir, cuando corresponda:

* preparación;
* Desplazamiento de ida;
* utilización;
* Desplazamiento de regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* y demás operaciones necesarias.

Antes de confirmar la asignación deberá comprobarse que el Recurso se encuentra disponible y resulta adecuado.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-REC-004 — Temporalidad de las asignaciones

`RN-REC-004` constituye una regla de negocio directa de `PRC-011`.

Cuando la validez de una asignación dependa del tiempo deberá poder determinarse el periodo durante el que el Recurso permanece asignado a la actividad.

La asignación no deberá considerarse temporalmente indefinida cuando exista un periodo funcional determinado.

**Clasificación:** regla de negocio directa.

---

#### RN-REC-005 — Conservación histórica de asignaciones

`RN-REC-005` constituye una regla de negocio directa y nuclear de `PRC-011`.

Las modificaciones posteriores de:

* planificación;
* asignación;
* sustitución;
* o disponibilidad

no deberán eliminar la información necesaria para determinar las asignaciones que resultaron efectivas en hechos históricos relevantes.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-REC-006 — Adecuación del Buque

`RN-REC-006` constituye una regla de negocio directa condicionada de `PRC-011` cuando el Recurso sea un Buque.

Un Buque utilizado como Recurso para una Practica o actividad deberá reunir las condiciones necesarias para dicha utilización.

Antes de su utilización efectiva deberá poder comprobarse que:

* se encuentra activo;
* está disponible;
* y reúne los requisitos exigibles para el uso concreto.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-REC-008 — Compatibilidad entre Buque, Remolque y Vehiculo

`RN-REC-008` constituye una regla de negocio directa condicionada de `PRC-011`.

Cuando un Buque deba transportarse mediante Remolque y Vehiculo deberá comprobarse que los elementos utilizados resultan compatibles con las condiciones técnicas y funcionales aplicables.

La compatibilidad podrá depender de:

* dimensiones;
* pesos;
* capacidades;
* características técnicas;
* autorizaciones;
* Documento;
* mantenimiento;
* y demás condiciones exigibles.

La existencia de compatibilidad no deberá implicar que dicha combinación haya sido utilizada efectivamente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-INS-002 — Capacitación necesaria del Instructor

`RN-INS-002` constituye una regla de negocio directa condicionada de `PRC-011` cuando el Recurso sea un Instructor.

Cuando un Instructor actúe como Recurso deberá disponer de la capacitación exigible para desarrollar la actividad correspondiente.

La condición de Instructor no deberá implicar capacidad para cualquier actividad.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-INS-003 — Comprobación de la capacitación

`RN-INS-003` constituye una regla de negocio directa condicionada de `PRC-011` cuando el Recurso sea un Instructor y la actividad requiera una capacitación determinada.

Antes de asignar a un Instructor una actividad que requiera determinada capacitación deberá comprobarse que cumple las condiciones exigibles.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-INS-004 — Vigencia de la capacitación

`RN-INS-004` constituye una regla de negocio directa condicionada de `PRC-011` cuando la capacitación necesaria del Instructor esté sometida a vigencia.

Cuando una titulación, habilitación, certificación o autorización necesaria para actuar como Instructor esté sometida a vigencia deberá encontrarse vigente en el momento exigible.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-INS-005 — Alcance contextual de la capacitación

`RN-INS-005` constituye una regla de negocio directa condicionada de `PRC-011` cuando la validez de la capacitación del Instructor dependa del contexto de la actividad.

La validez de la capacitación de un Instructor podrá depender de:

* Titulo;
* Practica;
* `Tipo`;
* actividad;
* ámbito;
* Normativa;
* y demás condiciones aplicables.

Una capacitación válida en un contexto no deberá considerarse automáticamente válida en cualquier otro.

**Clasificación:** regla de negocio directa condicionada.


---

#### RN-NOR-001 — Identificación de la Normativa aplicable

`RN-NOR-001` constituye una regla de negocio directa condicionada de `PRC-011`.

Cuando la validez, adecuación, compatibilidad o utilización de un Recurso dependa de Normativa deberá determinarse la disposición aplicable al contexto correspondiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito

`RN-NOR-002` constituye una regla de negocio directa condicionada de `PRC-011`.

Una disposición normativa solo deberá utilizarse cuando:

* se encuentre vigente;
* y corresponda al ámbito territorial, administrativo, material o funcional aplicable a la asignación.

La mera existencia de una disposición no deberá implicar su aplicabilidad.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-003 — Conservación de la referencia normativa

`RN-NOR-003` constituye una regla de negocio directa condicionada de `PRC-011`.

Cuando una condición relevante de la asignación dependa de Normativa deberá conservarse la referencia necesaria para determinar qué disposición justificaba dicha condición.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-004 — No retroactividad automática de cambios normativos

`RN-NOR-004` constituye una regla de negocio directa condicionada de `PRC-011`.

La modificación posterior de una disposición normativa no deberá alterar automáticamente:

* una asignación histórica;
* una condición ya comprobada;
* una utilización efectiva;
* ni otro hecho que deba interpretarse conforme a la Normativa aplicable en un momento anterior.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa condicionada de `PRC-011`.

Las Fechas que tengan significado funcional para una asignación deberán conservarse cuando resulten necesarias para interpretar correctamente:

* periodo;
* sustitución;
* vigencia;
* finalización;
* o cualquier otro hecho temporal relevante.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa condicionada de `PRC-011`.

Una marca temporal técnica de creación, modificación o eliminación lógica no deberá utilizarse como sustituto de una Fecha funcional de la asignación.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y nuclear de `PRC-011`.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de las asignaciones históricas.

Deberá conservarse la información necesaria para interpretar qué Recurso se encontraba asignado y bajo qué contexto.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y nuclear de `PRC-011`.

El histórico funcional deberá permitir interpretar las asignaciones anteriores mediante los conceptos del dominio.

No deberá depender exclusivamente de los registros de `Auditoria`.

**Clasificación:** regla de negocio directa y nuclear.

---

### 12.2. Reglas de negocio contextuales

#### RN-DOC-003 — Acreditación documental de requisito

`RN-DOC-003` constituye una regla de negocio contextual para `PRC-011`.

Cuando una condición necesaria para asignar un Recurso requiera evidencia documental deberá disponerse del Documento exigible o de otra evidencia válida admitida por las reglas aplicables.

La mera existencia de información declarada no deberá sustituir la evidencia cuando resulte necesaria acreditación formal.

**Clasificación:** regla de negocio contextual.

---

#### RN-DOC-006 — Vigencia documental

`RN-DOC-006` constituye una regla de negocio contextual para `PRC-011`.

Cuando la validez de un Documento o acreditación necesaria para utilizar un Recurso esté limitada temporalmente deberá comprobarse su vigencia en el momento en que resulte exigible.

**Clasificación:** regla de negocio contextual.

---

#### RN-CFG-002 — Conservación histórica de valores procedentes de Configuracion

`RN-CFG-002` constituye una regla de negocio contextual para `PRC-011` cuando Configuracion haya determinado condiciones de una asignación.

Los cambios posteriores de Configuracion no deberán impedir conocer o interpretar qué valores resultaban aplicables cuando se materializó la asignación correspondiente.

Configuracion y asignación efectiva deberán mantenerse diferenciadas.

**Clasificación:** regla de negocio contextual.

---

#### RN-REC-007 — Base de un Buque mediante BuqueBase

`RN-REC-007` constituye una regla de negocio contextual para `PRC-011`.

Cuando la base física del Buque afecte a la disponibilidad, logística o periodo de compromiso deberá utilizarse `BuqueBase`.

La relación organizativa entre Centro y Buque no deberá utilizarse como sustituto de `BuqueBase`.

**Clasificación:** regla de negocio contextual.

---

#### RN-REC-009 — Conservación del Desplazamiento

`RN-REC-009` constituye una regla de negocio contextual para `PRC-011`.

Cuando una Persona o Recurso deba trasladarse entre origen y destino y dicha información sea funcionalmente relevante deberá conservarse el Desplazamiento correspondiente.

La asignación deberá considerar sus efectos temporales y logísticos sin sustituirlo.

**Clasificación:** regla de negocio contextual.

---

#### RN-CAL-005 — Planificación mediante EventoCalendario

`RN-CAL-005` constituye una regla de negocio contextual para `PRC-011`.

La planificación mediante `EventoCalendario` podrá proporcionar el contexto necesario para comprobar:

* disponibilidad;
* periodo;
* participantes;
* lugares;
* y recursos.

`EventoCalendario` no deberá sustituir la asignación funcional del Recurso.

**Clasificación:** regla de negocio contextual.

---

#### RN-CAL-007 — Efectos de la reprogramación

`RN-CAL-007` constituye una regla de negocio contextual especialmente relacionada con `PRC-011`.

Cuando una reprogramación afecte a un Recurso deberá revisarse la asignación dependiente.

La obligación de revisión no deberá implicar automáticamente:

* sustitución;
* cancelación;
* ni modificación

de la asignación.

**Clasificación:** regla de negocio contextual.

---

#### RN-CEN-005 — Validez funcional de los lugares

`RN-CEN-005` constituye una regla de negocio contextual para `PRC-011`.

Cuando un lugar resulte necesario para la actividad deberá satisfacer las condiciones aplicables a la función concreta.

La disponibilidad temporal no deberá implicar automáticamente validez.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Autorización efectiva

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-011`.

Cuando la gestión de una asignación constituya una operación protegida deberá comprobarse la autorización efectiva del Usuario.

La autorización deberá mantenerse diferenciada de la validez funcional del Recurso y de la asignación.

**Clasificación:** regla de negocio transversal y contextual.

---

### 12.3. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-011` aquellas cuyo objeto principal sea:

* definir la planificación de la actividad;
* gestionar la realización efectiva;
* mantener la capacitación general de Instructor;
* mantener la base física de Buque;
* gestionar completamente Desplazamientos;
* gestionar lugares;
* gestionar comunicaciones;
* gestionar seguridad;
* gestionar obligaciones económicas;
* emitir Títulos;
* ni cerrar Actas.

`PRC-011` deberá utilizar dichas reglas únicamente cuando sean necesarias para validar una asignación concreta.

---

### 12.4. Síntesis de reglas de negocio directas

La revisión inicial de `DOM-002` determina como reglas de negocio directas de `PRC-011`:

| Regla | Función dentro de `PRC-011` |
| -------------- | --------------------------------------------------------- |
| `RN-REC-001` | Mantener contextual la condición de Recurso |
| `RN-REC-002` | Comprobar la adecuación del Recurso |
| `RN-REC-003` | Comprobar disponibilidad y compatibilidad |
| `RN-REC-004` | Conservar la temporalidad de la asignación |
| `RN-REC-005` | Conservar históricamente las asignaciones |
| `RN-REC-006` | Validar específicamente un Buque |
| `RN-REC-008` | Validar compatibilidad entre Buque, Remolque y Vehiculo |
| `RN-CAL-001` | Conservar Fechas funcionales cuando correspondan |
| `RN-CAL-002` | Diferenciar Fecha funcional y marca temporal técnica |
| `RN-AUD-001` | Conservar el significado histórico |
| `RN-AUD-002` | Mantener el histórico independiente de Auditoria |
| `RN-INS-002` | Exigir la capacitación necesaria del Instructor |
| `RN-INS-003` | Comprobar la capacitación antes de asignarlo |
| `RN-INS-004` | Comprobar la vigencia de la capacitación |
| `RN-INS-005` | Aplicar el alcance contextual de la capacitación |
| `RN-NOR-001` | Identificar la Normativa aplicable |
| `RN-NOR-002` | Aplicar Normativa según vigencia y ámbito |
| `RN-NOR-003` | Conservar la referencia normativa |
| `RN-NOR-004` | Evitar retroactividad automática de cambios normativos |

Se determinan:

**19 reglas de negocio directas.**

Deberán distinguirse:

**Reglas directas estructurales**

* `RN-REC-001`;
* `RN-REC-002`;
* `RN-REC-003`;
* `RN-REC-004`;
* `RN-REC-005`;
* `RN-AUD-001`;
* `RN-AUD-002`.

**Reglas directas condicionadas**

* `RN-REC-006`;
* `RN-REC-008`;
* `RN-INS-002`;
* `RN-INS-003`;
* `RN-INS-004`;
* `RN-INS-005`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-NOR-001`;
* `RN-NOR-002`;
* `RN-NOR-003`;
* `RN-NOR-004`.

---

### 12.5. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-011` deberán interpretarse conforme al siguiente principio:

**una asignación válida exige que el elemento utilizado como Recurso conserve su naturaleza propia y resulte adecuado, disponible y compatible durante todo el periodo necesario.**

Por tanto:

* ser Recurso constituye una función contextual;
* la naturaleza del elemento no desaparece;
* disponibilidad no equivale a adecuación;
* adecuación no equivale a compatibilidad;
* Recurso candidato no equivale a Recurso asignado;
* Recurso asignado no equivale a Recurso utilizado;
* planificación no equivale a asignación;
* Fecha técnica no equivale a Fecha funcional;
* capacitación de Instructor debe comprobarse cuando corresponda;
* Buque debe satisfacer sus condiciones específicas;
* compatibilidad Buque–Remolque–Vehiculo no equivale a utilización efectiva;
* Desplazamiento no equivale a asignación;
* autorización de Usuario no equivale a validez funcional;
* las sustituciones posteriores no deberán reescribir asignaciones históricas;
* y `Auditoria` no sustituye el histórico funcional.

---

## 13. Procesos relacionados

### 13.1. PRC-010 — Planificar y reprogramar una actividad

`PRC-010` establece y modifica la planificación temporal de una actividad.

`PRC-011` utiliza dicha planificación cuando resulte necesario para determinar:

* Fechas;
* duración;
* periodo de compromiso;
* disponibilidad;
* compatibilidad temporal;
* lugar;
* participantes;
* Desplazamientos;
* y demás condiciones relevantes para la asignación.

Deberán mantenerse diferenciados:

**planificación**

y

**asignación de recursos**.

La aparición de un Recurso dentro de un `EventoCalendario` no deberá constituir automáticamente una asignación funcional.

Cuando `PRC-010` reprogramme una actividad y la modificación afecte a un Recurso, `PRC-011` deberá revisar la asignación correspondiente.

La revisión no deberá implicar automáticamente:

* sustitución;
* cancelación;
* ni nueva asignación.

Deberá determinarse el efecto real de la reprogramación sobre:

* adecuación;
* disponibilidad;
* compatibilidad;
* periodo de compromiso;
* y demás condiciones aplicables.

---

### 13.2. PRC-004 — Gestionar la realización de una Practica

Una Practica podrá necesitar recursos previamente validados y asignados mediante `PRC-011`.

Podrán intervenir, según corresponda:

* Instructor;
* Buque;
* lugar;
* equipamiento;
* Vehiculo;
* Remolque;
* Personal;
* y otros recursos necesarios.

`PRC-011` deberá determinar la validez de la asignación.

`PRC-004` deberá continuar siendo responsable de:

* realización efectiva;
* participación;
* resultado práctico;
* y demás hechos académicos derivados de la Practica.

La asignación de un Recurso no deberá implicar que la Practica haya sido realizada.

---

### 13.3. PRC-006 — Gestionar la participación en una convocatoria de Examen

Las actividades relacionadas con una convocatoria de Examen podrán necesitar recursos.

`PRC-011` podrá intervenir cuando resulte necesario asignar:

* lugares;
* Personal;
* medios;
* equipamiento;
* u otros elementos necesarios.

La asignación deberá mantenerse diferenciada de:

* convocatoria;
* `AlumnoActaConvocatoria`;
* presentación;
* evaluación;
* y Resultado.

`PRC-011` no deberá gestionar la participación académica del Alumno.

---

### 13.4. PRC-012 — Gestionar un Desplazamiento

Cuando un Recurso deba trasladarse entre un origen y un destino y dicho movimiento resulte funcionalmente relevante deberá intervenir `PRC-012`.

`PRC-011` deberá considerar el Desplazamiento cuando afecte a:

* disponibilidad;
* periodo de compromiso;
* compatibilidad;
* secuencia temporal;
* Vehiculo;
* Remolque;
* Buque;
* Personas;
* o demás condiciones de la asignación.

Deberán mantenerse diferenciados:

**asignación**

y

**Desplazamiento**.

Una asignación no deberá crear artificialmente un Desplazamiento.

Un Desplazamiento tampoco deberá constituir automáticamente una asignación.

Cuando una sustitución de Recurso afecte al Desplazamiento deberá revisarse el proceso correspondiente.

---

### 13.5. PRC-013 — Acreditar un requisito mediante evidencia

Cuando la validez de un Recurso dependa de evidencia deberá poder intervenir `PRC-013`.

Podrá resultar necesario acreditar:

* capacitación;
* habilitación;
* autorización;
* certificación;
* inspección;
* Documento;
* condición técnica;
* condición administrativa;
* u otro requisito aplicable.

`PRC-011` deberá utilizar la evidencia válida para determinar si la condición necesaria se encuentra satisfecha.

Deberán mantenerse diferenciados:

* Documento;
* evidencia;
* acreditación;
* vigencia;
* adecuación;
* y asignación.

La existencia de un Documento no deberá implicar automáticamente que el Recurso resulte válido o asignable.

---

### 13.6. PRC-014 — Gestionar una comunicación

Una asignación, sustitución, cancelación o cambio relevante de Recurso podrá originar una necesidad de comunicación.

`PRC-011` deberá poder identificar:

* el hecho funcional que origina la comunicación;
* los participantes afectados;
* y la información relevante que deba comunicarse.

`PRC-014` deberá gestionar la comunicación correspondiente.

La comunicación no deberá constituir la fuente funcional de:

* asignación;
* sustitución;
* disponibilidad;
* ni periodo de compromiso.

Una comunicación realizada tampoco deberá modificar retrospectivamente la asignación que la originó.

---

### 13.7. PRC-015 — Gestionar obligaciones económicas y Pagos

La asignación, utilización, sustitución o cancelación de un Recurso podrá originar una consecuencia económica cuando así resulte de las condiciones aplicables.

`PRC-011` deberá conservar el hecho funcional relacionado con el Recurso que pueda actuar como origen de dicha consecuencia.

Cuando exista una consecuencia económica que deba gestionarse, deberá intervenir `PRC-015`.

Deberán mantenerse diferenciados:

**asignación o utilización del Recurso**

y

**consecuencia económica derivada**.

`PRC-011` no deberá:

* crear ObligacionEconomica por el mero hecho de asignar un Recurso;
* registrar Pagos;
* aplicar Pagos mediante PagoObligacion;
* determinar por sí mismo una situación económica;
* generar ApuntesContables;
* ni asumir el circuito económico correspondiente.

La existencia o inexistencia de gestión económica interna para la Empresa no deberá modificar el significado funcional de la asignación del Recurso.

Cuando la funcionalidad económica correspondiente se encuentre habilitada, `PRC-015` gestionará la consecuencia económica conforme a sus reglas.

Cuando se encuentre deshabilitada, `PRC-011` deberá conservar igualmente la asignación y los hechos funcionales propios del Recurso, sin generar artificialmente hechos económicos internos.

La responsabilidad sobre la habilitación funcional y sobre el tratamiento económico deberá permanecer fuera de `PRC-011`.

---

### 13.8. PRC-016 — Gestionar asignaciones de seguridad

`PRC-016` deberá mantenerse expresamente diferenciado de `PRC-011`.

`PRC-011`

→ gestiona la asignación funcional de un Recurso a una actividad.

`PRC-016`

→ gestiona las asignaciones de Roles a Usuarios y de Permisos a Roles.

La asignación de una Persona como Recurso no deberá otorgar automáticamente:

* `UsuarioRol`;
* `PermisoRol`;
* Permiso;
* ámbito;
* ni autorización técnica.

De igual forma, disponer de Rol o Permiso no deberá implicar que dicha Persona haya sido asignada como Recurso a una actividad.

Cuando una operación de `PRC-011` se encuentre protegida deberá comprobarse la autorización efectiva mediante los mecanismos de seguridad correspondientes.

Autorización y validez funcional deberán mantenerse diferenciadas.

---

### 13.9. PRC-017 — Cerrar un Acta

Cuando las asignaciones de recursos formen parte de actividades desarrolladas dentro de una Acta, su histórico podrá resultar relevante para `PRC-017`.

`PRC-011` deberá conservar información suficiente para determinar:

* qué recursos fueron asignados;
* en qué actividades;
* durante qué periodos;
* qué sustituciones existieron;
* y qué asignaciones resultaron efectivamente utilizadas cuando dicha información tenga relevancia funcional.

`PRC-017` deberá continuar siendo responsable del cierre funcional de la Acta.

La finalización de una asignación no deberá equivaler al cierre de la Acta.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

Las asignaciones deberán conservar suficiente información funcional para poder reconstruir posteriormente:

* qué actividad necesitaba el Recurso;
* qué necesidad debía satisfacerse;
* qué Recurso fue seleccionado;
* qué función desempeñaba;
* qué condiciones fueron comprobadas;
* durante qué periodo permanecía comprometido;
* qué Fechas resultaban relevantes;
* qué planificación existía;
* qué Desplazamientos estaban relacionados;
* qué sustituciones se produjeron;
* y qué Recurso resultó efectivamente utilizado cuando corresponda.

La reconstrucción no deberá depender exclusivamente de `Auditoria`.

---

### 14.2. Actividad

Toda asignación deberá conservar relación con la actividad para la que fue realizada.

No deberá interpretarse una asignación fuera de su contexto original únicamente porque el mismo Recurso participe posteriormente en otra actividad.

---

### 14.3. Necesidad de Recurso

Cuando resulte necesario deberá poder determinarse qué necesidad justificó la asignación.

La conservación de la necesidad deberá permitir interpretar:

* por qué se seleccionó el Recurso;
* qué función debía desempeñar;
* y qué condiciones resultaban aplicables.

---

### 14.4. Naturaleza del Recurso

El histórico deberá conservar la identidad propia del elemento utilizado como Recurso.

La asignación no deberá impedir determinar posteriormente si el elemento era:

* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* lugar;
* Personal;
* u otro concepto.

La función contextual de Recurso no deberá sustituir dicha identidad.

---

### 14.5. Función desempeñada

Cuando un mismo elemento pueda actuar de formas diferentes deberá poder determinarse la función para la que fue asignado.

La función podrá resultar necesaria para interpretar posteriormente:

* adecuación;
* capacitación;
* compatibilidad;
* responsabilidad;
* o condiciones aplicadas.

---

### 14.6. Adecuación

Cuando la adecuación dependa de circunstancias que puedan cambiar deberá conservarse suficiente contexto para interpretar por qué el Recurso resultaba válido cuando se produjo la asignación.

Los cambios posteriores de:

* características;
* capacitación;
* Normativa;
* clasificación;
* o condiciones de actividad

no deberán modificar automáticamente el significado histórico de una asignación anterior.

---

### 14.7. Disponibilidad

La disponibilidad deberá interpretarse respecto del periodo y contexto en el que fue comprobada.

Un cambio posterior de calendario o nuevas asignaciones no deberá provocar que una asignación histórica aparezca retrospectivamente como inválida si resultaba válida en el momento correspondiente.

---

### 14.8. Compatibilidad

Cuando la compatibilidad sea relevante deberá poder conservarse o reconstruirse el contexto necesario para interpretar la asignación.

Podrán resultar relevantes:

* actividad;
* lugar;
* periodo;
* recursos relacionados;
* condiciones técnicas;
* condiciones administrativas;
* Desplazamiento;
* y demás elementos aplicables.

---

### 14.9. Periodo de compromiso

Cuando la asignación tenga temporalidad deberá poder determinarse el periodo durante el que el Recurso permaneció comprometido.

Dicho periodo podrá incluir:

* preparación;
* carga;
* Desplazamiento de ida;
* utilización;
* Desplazamiento de regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* y otras operaciones necesarias.

No deberá reconstruirse automáticamente el periodo histórico utilizando únicamente la duración principal de la actividad.

---

### 14.10. Fechas

Las Fechas funcionales relevantes deberán conservarse mediante `Fecha`.

Podrán permitir determinar:

* inicio del compromiso;
* finalización;
* sustitución;
* liberación;
* vigencia;
* y demás hechos temporales aplicables.

Las marcas temporales técnicas no deberán sustituir dichos hechos.

---

### 14.11. Planificación relacionada

Cuando una asignación dependa de una planificación deberá poder conservarse suficiente relación para interpretar el contexto temporal utilizado.

Una reprogramación posterior no deberá modificar retroactivamente:

* la planificación aplicable a una asignación histórica;
* el periodo realmente utilizado;
* ni el Recurso que resultó efectivo.

---

### 14.12. Instructor

Cuando un Instructor haya sido asignado deberá poder determinarse, cuando resulte necesario:

* qué actividad debía desarrollar;
* qué capacitación resultaba exigible;
* si dicha capacitación se encontraba vigente;
* y en qué contexto resultaba válida.

Los cambios posteriores de capacitación no deberán modificar retrospectivamente asignaciones anteriores.

---

### 14.13. Buque

Cuando un Buque haya actuado como Recurso deberá poder determinarse:

* actividad;
* función;
* condiciones aplicables;
* disponibilidad;
* y contexto de utilización.

Cuando resulte relevante también deberá poder determinarse qué `BuqueBase` correspondía al periodo histórico.

---

### 14.14. BuqueBase

Cuando la base física del Buque resulte necesaria para interpretar:

* disponibilidad;
* preparación;
* logística;
* Desplazamiento;
* o periodo de compromiso,

deberá utilizarse la `BuqueBase` aplicable al periodo correspondiente.

Los cambios posteriores de base no deberán reinterpretar automáticamente asignaciones anteriores.

---

### 14.15. Vehiculo y Remolque

Cuando Vehiculo o Remolque participen como recursos deberá poder conservarse su utilización dentro del contexto correspondiente.

Cuando se utilicen conjuntamente con un Buque deberá poder determinarse la compatibilidad necesaria sin confundir dicha comprobación con la utilización efectiva.

---

### 14.16. Compatibilidad de transporte

Cuando un Buque deba ser transportado mediante Remolque y Vehiculo deberá poder determinarse qué combinación fue considerada válida.

La existencia de compatibilidad histórica no deberá implicar que:

* la combinación fuera finalmente utilizada;
* el Desplazamiento se produjera;
* ni que los mismos elementos sean compatibles posteriormente en cualquier contexto.

---

### 14.17. Desplazamiento

Cuando exista un Desplazamiento relacionado deberá conservarse como hecho independiente.

Deberá poder reconstruirse la relación entre:

* actividad;
* Recurso;
* asignación;
* Desplazamiento;
* Fechas;
* origen;
* destino;
* y demás elementos relevantes.

La modificación posterior de una asignación no deberá reescribir un Desplazamiento histórico ya producido.

---

### 14.18. Sustituciones

Cuando un Recurso sea sustituido deberá poder determinarse:

* Recurso anterior;
* nuevo Recurso;
* momento o periodo del cambio;
* actividad;
* función;
* y contexto aplicable.

Una sustitución no deberá borrar la asignación anterior cuando esta tenga relevancia histórica.

---

### 14.19. Sustituciones sucesivas

Una misma necesidad podrá experimentar varias sustituciones.

Cuando resulte necesario deberá poder reconstruirse la secuencia:

`Recurso inicialmente asignado`

→

`primer Recurso sustituto`

→

`segundo Recurso sustituto`

→

`...`

→

`Recurso finalmente utilizado`.

La última asignación no deberá convertirse automáticamente en la única información conservada.

---

### 14.20. Utilización efectiva

Cuando resulte funcionalmente relevante deberá poder determinarse qué Recurso fue utilizado realmente.

Deberán poder coexistir históricamente:

* asignación inicialmente prevista;
* sustituciones;
* y utilización efectiva.

La utilización efectiva no deberá provocar la reescritura retrospectiva de las asignaciones anteriores.

---

### 14.21. Finalización y liberación

Cuando una asignación finalice deberá poder conservarse, cuando resulte necesario, el momento en que el Recurso dejó de permanecer comprometido.

No deberá considerarse liberado retrospectivamente antes de completar:

* retorno;
* descarga;
* reacondicionamiento;
* mantenimiento;
* devolución;
* u otras actuaciones necesarias.

---

### 14.22. Documentación y evidencia

Cuando una asignación haya dependido de Documento o evidencia deberá poder conservarse suficiente información para interpretar qué condición se consideró satisfecha.

Los cambios posteriores del Documento no deberán modificar automáticamente el significado histórico de la asignación cuando esta fue válida conforme a las condiciones entonces aplicables.

---

### 14.23. Normativa

Cuando la asignación dependa de Normativa deberá poder determinarse qué contexto normativo resultaba aplicable cuando se tomó la decisión.

Los cambios normativos posteriores no deberán modificar automáticamente:

* adecuación histórica;
* validez histórica;
* ni significado de la asignación anterior.

---

### 14.24. Configuracion

Cuando valores procedentes de Configuracion hayan influido en una asignación y dicha información resulte históricamente relevante deberá poder reconstruirse el valor efectivo utilizado.

Los cambios posteriores de Configuracion no deberán reinterpretar automáticamente la asignación.

---

### 14.25. Seguridad

Cuando la operación haya dependido de autorización deberá mantenerse diferenciada la trazabilidad de seguridad de la trazabilidad funcional del Recurso.

Deberá poder distinguirse:

* quién estaba autorizado para realizar la operación;
* y por qué la asignación resultaba funcionalmente válida.

Una cosa no deberá sustituir la otra.

---

### 14.26. Cambios posteriores

Los cambios posteriores en:

* actividad;
* planificación;
* Recurso;
* capacitación;
* BuqueBase;
* Normativa;
* Configuracion;
* Documento;
* disponibilidad;
* o demás condiciones relacionadas

no deberán modificar automáticamente el significado histórico de asignaciones ya producidas.

---

### 14.27. Auditoria

Las actuaciones relevantes podrán registrarse mediante `Auditoria` conforme a las reglas generales.

Sin embargo:

**Auditoria no sustituye el histórico funcional de las asignaciones.**

La reconstrucción de:

* actividad;
* necesidad;
* Recurso;
* función;
* periodo;
* Fechas;
* adecuación;
* disponibilidad;
* compatibilidad;
* sustituciones;
* utilización efectiva;
* Desplazamientos;
* ni demás hechos funcionales

deberá poder realizarse mediante los conceptos propios del dominio.

---

## 15. Resultado consolidado del proceso

`PRC-011` puede representarse mediante el siguiente recorrido general:

`identificar actividad`

→

`identificar necesidades de recursos`

→

`determinar condiciones de cada necesidad`

→

`identificar candidatos`

→

`comprobar naturaleza propia`

→

`comprobar adecuación`

→

`comprobar condiciones especializadas`

→

`determinar periodo completo de compromiso`

→

`determinar Fechas relevantes`

→

`consultar planificación cuando corresponda`

→

`comprobar disponibilidad`

→

`comprobar compatibilidad`

→

`comprobar vigencia`

→

`comprobar Documentos cuando resulten necesarios`

→

`determinar Normativa aplicable cuando corresponda`

→

`comprobar conflictos`

→

`comprobar combinaciones de recursos`

→

`identificar candidatos válidos`

→

`seleccionar Recurso`

→

`confirmar nuevamente las condiciones`

→

`establecer asignación`

→

`comprobar que todas las necesidades estén cubiertas`

→

`revisar la asignación cuando cambien las condiciones`

→

`determinar si puede mantenerse`

→

`identificar necesidad de sustitución cuando corresponda`

→

`validar Recurso sustituto`

→

`conservar asignación anterior`

→

`consolidar sustitución`

→

`revisar planificación y Desplazamiento cuando resulten afectados`

→

`determinar finalización del periodo de compromiso`

→

`conservar utilización efectiva cuando corresponda`

→

`conservar trazabilidad e histórico funcional`

El resultado constituye:

**una asignación funcional válida y trazable mediante la que un elemento del dominio actúa contextualmente como Recurso de una actividad después de comprobar su adecuación, disponibilidad, compatibilidad y demás condiciones aplicables durante el periodo completo en el que deba permanecer comprometido.**

El proceso podrá producir, según corresponda:

* asignación inicial;
* mantenimiento de asignación existente;
* sustitución de Recurso;
* finalización de asignación;
* necesidad no cubierta;
* imposibilidad de asignación;
* revisión de planificación;
* revisión de Desplazamiento;
* necesidad de acreditación;
* revisión de seguridad;
* y demás consecuencias funcionales derivadas.

No constituye por sí mismo:

* planificación completa de la actividad;
* `EventoCalendario`;
* realización efectiva de la actividad;
* realización de Practica;
* participación académica;
* Resultado;
* Desplazamiento;
* acreditación documental;
* comunicación realizada;
* asignación de seguridad;
* autorización de Usuario;
* cierre de Acta;
* ni utilización efectiva del Recurso.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-004 — Gestionar la realización de una Practica`.
* `PRC-006 — Gestionar la participación en una convocatoria de Examen`.
* `PRC-010 — Planificar y reprogramar una actividad`.
* `PRC-012 — Gestionar un Desplazamiento`.
* `PRC-013 — Acreditar un requisito mediante evidencia`.
* `PRC-014 — Gestionar una comunicación`.
* `PRC-015 — Gestionar obligaciones económicas y Pagos`.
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
* `RF-REC-001 — Utilizar elementos del dominio como recursos conservando su naturaleza y contexto`.
* `RF-REC-002 — Validar y conservar la asignación de un Recurso`.
* `RF-REC-003 — Validar un Buque antes de su utilización como Recurso`.
* `RF-REC-005 — Validar la compatibilidad de Buque, Remolque y Vehiculo`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-NOR-001 — Determinar la Normativa aplicable`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.
* `RF-INS-002 — Validar la capacitación de un Instructor para una actividad`.
* `RF-NOR-002 — Conservar el contexto normativo histórico`.

La trazabilidad funcional directa de `PRC-011` queda establecida en la sección 11.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-011` quedan establecidas en la sección 12.

---
