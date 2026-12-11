# CU-013 — Gestionar la acreditación de un requisito mediante evidencia

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------- |
| **Documento** | Gestionar la acreditación de un requisito mediante evidencia |
| **Identificador** | `CU-013` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-24 |
| **Última revisión** | 2026-10-28 |
| **Descripción** | Permite al Gestor determinar, obtener, comprobar y conservar la evidencia necesaria para acreditar un requisito o hecho dentro de un contexto funcional, manteniendo diferenciados requisito, evidencia, Documento, validez, vigencia, suficiencia, acreditación y la decisión del proceso asociado. |
| **Documentos relacionados** | `CU-000`, `PRC-013`, `PRC-014`, `PRC-016`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `RF-000`, `DA-000`, `DA-012`, `DS-000`, `DS-012`, `NOM-001`, `NOM-002`, `ARQ-000`, `Plantilla-Caso-de-Uso.md` |
| **Dependencias** | `PRC-013`, requisitos y reglas vigentes de documentación, evidencia, Fecha, Normativa, histórico funcional y autorización efectiva; procesos asociados de la acreditación cuando existan |
| **Palabras clave** | acreditación, requisito, evidencia, Documento, Gestor, Alumno, Instructor, Centro, organismo competente, evaluación, validez, vigencia, suficiencia, Fecha, Normativa, histórico funcional |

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
- [21. Compleción documental de la Association](#21-compleción-documental-de-la-association)

---

## 1. Propósito

Permitir al `Gestor` gestionar la acreditación de un requisito o hecho mediante evidencia dentro de un contexto funcional determinado, de forma que pueda conocerse si dicho requisito se encuentra acreditado, no acreditado, pendiente o indeterminado y conservarse la evidencia y el contexto que justifican el Resultado alcanzado.

El caso de uso debe permitir responder principalmente a:

**¿qué requisito debe acreditarse, mediante qué evidencia puede demostrarse, resulta dicha evidencia aplicable, válida, vigente y suficiente en el contexto correspondiente y qué Resultado de acreditación puede conservarse?**

La acreditación constituye una responsabilidad funcional propia y transversal.

No representa por sí misma:

* la definición del requisito;
* la mera aportación de un Documento;
* la existencia de una evidencia;
* la autorización técnica para realizar una operación;
* el reconocimiento completo de un antecedente;
* la satisfacción automática de todas las condiciones de un proceso asociado;
* ni la decisión funcional completa que otro caso o proceso adopte utilizando la acreditación.

El mismo objetivo funcional puede requerir buscar evidencia interna, solicitar o incorporar evidencia externa, relacionarla con el requisito, comprobar su correspondencia, aplicabilidad, validez, vigencia y suficiencia, resolver discrepancias, mantener la acreditación pendiente, registrar un Resultado positivo o negativo y conservar el histórico funcional correspondiente.

Estas actuaciones no constituyen automáticamente casos de uso independientes: forman parte del objetivo del `Gestor` de gestionar una acreditación interpretable y trazable.

---

## 2. Identificación funcional

| Campo | Valor |
| ----------------------------- | ------- |
| **Grupo funcional** | `CU-06-practicas` |
| **Actor principal** | `Gestor` |
| **Actores secundarios** | Contextuales y no universales: `Alumno`, `Instructor`, `Centro`, `Empresa`, organismo oficial o administración competente, profesional evaluador y otros agentes externos cuando interactúen realmente con el Sistema aportando, confirmando o validando evidencia |
| **Proceso principal** | `PRC-013 — Acreditar un Requisito Mediante Evidencia` |
| **Requisitos relacionados** | Directos estructurales: `RF-DOC-003`, `RF-DOC-006`, `RF-DOC-010`, `RF-DOC-011`, `RF-DOC-012`, `RF-CAL-001`, `RF-CAL-006`, `RF-AUD-001`, `RF-AUD-004`; directos condicionados: `RF-DOC-001`, `RF-DOC-002`, `RF-DOC-004`, `RF-DOC-005`, `RF-DOC-007`, `RF-DOC-008`, `RF-DOC-009`, `RF-NOR-001`, `RF-NOR-002` |
| **Reglas relacionadas** | Estructurales: `RN-DOC-003`, `RN-DOC-008`, `RN-DOC-009`, `RN-DOC-012`, `RN-DOC-013`, `RN-DOC-014`, `RN-DOC-015` y reglas CAL/AUD directas; condicionadas: `RN-DOC-001`, `RN-DOC-002`, `RN-DOC-004` a `RN-DOC-007`, `RN-DOC-010`, `RN-DOC-011`, `RN-DOC-016` y reglas NOR directas cuando concurra su supuesto |

La evaluación conforme a `CU-000` confirma que existe un objetivo funcional suficientemente autónomo:

* existe un actor externo identificable: `Gestor`;
* el actor persigue un Resultado funcional observable sobre la acreditación de un requisito;
* existe interacción relevante con el Sistema;
* el objetivo puede describirse sin tecnología concreta;
* puede ser utilizado desde múltiples contextos funcionales sin perder identidad propia;
* no queda absorbido por los casos de uso elementos asociados que necesitan conocer el Resultado de acreditación;
* y su separación conserva la responsabilidad de cada proceso asociado sobre la decisión que le corresponde.

Por tanto se reserva:

**`CU-013 — Gestionar la acreditación de un requisito mediante evidencia`.**

### 2.1. Decisión de granularidad

Se mantiene inicialmente **un único caso de uso** para la gestión funcional de la acreditación.

No se crean casos independientes para:

* buscar evidencia;
* aportar o incorporar un Documento;
* incorporar otra evidencia;
* relacionar evidencia y requisito;
* comprobar correspondencia;
* comprobar validez;
* comprobar vigencia;
* comprobar aplicabilidad;
* determinar suficiencia;
* solicitar evidencia complementaria;
* resolver discrepancias;
* registrar una acreditación positiva;
* registrar una no acreditación;
* mantener una acreditación pendiente;
* renovar o sustituir evidencia;
* ni reutilizar evidencia o acreditaciones previas.

Estas actuaciones forman parte del mismo objetivo mientras se realicen para determinar y conservar el Resultado de acreditación de un requisito concreto.

La decisión no impide que una evolución futura revele un objetivo autónomo de otro actor, por ejemplo una interacción directa mediante la que un `Alumno`, `Instructor`, profesional, organismo u otro agente gestione de forma independiente la aportación o subsanación de su propia evidencia. Tal objetivo deberá evaluarse separadamente conforme a `CU-000` antes de crear otro caso de uso.

### 2.2. Decisión de grupo funcional

`CU-013` se ubica principalmente en:

**`CU-06-practicas`**

porque el ámbito vigente de dicho grupo comprende **Prácticas, requisitos y participación** y el núcleo del caso es la acreditación de requisitos.

Su carácter transversal no justifica duplicarlo en los grupos de Actas, Exámenes, recursos, administración u otros ámbitos. Las relaciones con dichos contextos se expresarán mediante trazabilidad y relaciones funcionales cuando correspondan.

---

## 3. Alcance

### 3.1. Incluye

`CU-013` incluye, cuando corresponda:

* identificar el requisito o hecho que necesita acreditación;
* identificar el sujeto, objeto o contexto al que corresponde;
* identificar el proceso o caso de uso asociado cuando exista;
* determinar la Fecha funcional en la que el requisito debe resultar satisfecho;
* determinar si resulta necesaria acreditación formal;
* determinar qué evidencias resultan admisibles;
* buscar evidencia interna ya conservada;
* determinar si se necesita evidencia externa;
* solicitar o incorporar evidencia cuando no se encuentre disponible;
* recibir evidencia aportada por actores externos cuando exista interacción directa;
* identificar la procedencia de la evidencia cuando resulte relevante;
* identificar el Documento cuando la evidencia se materialice documentalmente;
* relacionar la evidencia con el requisito y su contexto;
* comprobar que corresponde al sujeto u objeto correcto;
* determinar la Normativa aplicable cuando corresponda;
* comprobar validez, vigencia y ámbito de la evidencia;
* comprobar el organismo competente cuando resulte exigible;
* identificar la necesidad de reconocimiento cuando una evidencia no pueda utilizarse directamente;
* comprobar aplicabilidad y suficiencia;
* identificar evidencia complementaria necesaria;
* gestionar discrepancias entre evidencias;
* determinar el Resultado de acreditación;
* conservar acreditación positiva, no acreditación, situación pendiente o Resultado indeterminado según corresponda;
* conservar las Fechas funcionales relevantes;
* conservar qué evidencia justificó el Resultado;
* diferenciar evidencia actual de evidencia históricamente utilizada;
* gestionar los efectos funcionales de renovación, sustitución, pérdida de vigencia o invalidación posterior cuando corresponda;
* reutilizar evidencia o acreditaciones previas únicamente tras comprobar su aplicabilidad al nuevo contexto;
* conservar el contexto normativo y de Configuracion cuando resulte materialmente necesario;
* conservar el histórico funcional de la acreditación;
* proporcionar el Resultado al proceso asociado;
* e identificar necesidades de comunicación derivadas de la acreditación.

### 3.2. No incluye

`CU-013` no incluye por sí mismo:

* crear o redefinir el requisito que debe acreditarse;
* definir las condiciones generales de un Titulo;
* preparar completamente un Acta;
* incorporar un Alumno a un Acta;
* realizar una Practica;
* gestionar una convocatoria de Examen;
* generar un Resultado académico;
* reconocer antecedentes académicos como proceso completo;
* determinar completamente la situación académica de un `AlumnoActa`;
* trasladar un Alumno entre Actas;
* gestionar un cambio de titulación;
* planificar una actividad;
* asignar recursos;
* gestionar un Desplazamiento;
* gestionar completamente una comunicación;
* gestionar Roles, Permisos o asignaciones de seguridad;
* emitir un Titulo;
* cerrar un Acta;
* ni ejecutar la decisión completa del proceso asociado.

Cuando otro caso de uso necesite conocer si un requisito está acreditado, `CU-013` conserva la responsabilidad sobre la acreditación y el caso elemento asociado conserva la responsabilidad sobre la consecuencia funcional de su propio objetivo.

### 3.3. Fronteras funcionales

Se mantendrán expresamente diferenciados:

* requisito ≠ evidencia;
* evidencia ≠ Documento;
* Documento aportado ≠ Documento válido;
* información declarada ≠ acreditación formal cuando esta resulte exigible;
* evidencia disponible ≠ evidencia aplicable;
* aplicabilidad ≠ validez;
* validez ≠ vigencia;
* vigencia ≠ suficiencia;
* evidencia suficiente ≠ decisión completa del proceso asociado;
* acreditación ≠ autorización técnica;
* reconocimiento ≠ acreditación;
* evidencia actual ≠ evidencia históricamente utilizada;
* Fecha funcional ≠ marca temporal técnica;
* Estado ≠ Resultado;
* y `Auditoria` ≠ histórico funcional de la acreditación.

Una evidencia válida para un requisito, sujeto, Fecha o ámbito no deberá considerarse automáticamente válida para otro.

La pérdida posterior de vigencia, sustitución o actualización de una evidencia no deberá reescribir automáticamente una acreditación histórica que fue válida en su contexto original.

---

## 4. Actores

### 4.1. Actor principal — Gestor

`Gestor` es el actor principal.

Representa la función externa que ordinariamente conduce mediante el Sistema la gestión de una acreditación dentro del ámbito autorizado.

El `Gestor` puede, según el contexto:

* iniciar o asumir una necesidad de acreditación;
* identificar o confirmar el requisito y su contexto;
* consultar evidencia existente;
* solicitar o incorporar evidencia;
* relacionarla con el requisito;
* promover o realizar las comprobaciones funcionales que le correspondan;
* solicitar subsanación o evidencia complementaria;
* resolver entre alternativas admitidas cuando la decisión le corresponda;
* registrar o confirmar el Resultado de acreditación;
* mantener una acreditación pendiente cuando no pueda concluirse válidamente;
* y poner el Resultado a disposición del contexto asociado.

La condición de `Gestor` no implica autorización universal.

Cuando la operación esté protegida, la autorización efectiva deberá determinarse mediante el `Usuario`, Roles y Permisos aplicables, manteniéndose diferenciada de la validez funcional de la evidencia y del Resultado de acreditación.

### 4.2. Usuario

`Usuario` no se incorpora como segundo actor únicamente porque el `Gestor` utilice una identidad de acceso.

`Usuario` representa la identidad de acceso y participa en la determinación de la autorización efectiva cuando corresponda; `Gestor` representa la función externa que persigue el objetivo funcional del caso.

### 4.3. Actores secundarios contextuales

No se establece un actor secundario universalmente necesario.

Podrán intervenir como actores secundarios, cuando exista interacción externa real con el Sistema dentro de la ejecución concreta:

* `Alumno`;
* `Instructor`;
* `Centro`;
* `Empresa`;
* organismo oficial o administración competente;
* profesional que realice una evaluación o emita una evidencia, incluido un médico cuando corresponda a un requisito médico;
* entidad formativa;
* organismo certificador;
* sistema externo;
* u otro agente externo funcionalmente justificado.

La lista es abierta y extensible porque la naturaleza del aportante o validador depende del requisito y del contexto.

### 4.4. Aportante de evidencia y actor UML

La procedencia o autoría de una evidencia no convierte automáticamente a su emisor en actor UML de `CU-013`.

Un agente externo será actor secundario únicamente cuando exista interacción real con el Sistema durante la ejecución considerada, por ejemplo cuando:

* aporte directamente evidencia;
* responda a una solicitud mediante el Sistema;
* confirme información;
* valide una evidencia;
* proporcione una respuesta externa necesaria;
* o participe de otra forma interactiva relevante.

Si el `Gestor` incorpora un certificado que recibió previamente por otra vía, el organismo, profesional o entidad que lo emitió deberá conservarse como procedencia cuando resulte relevante, pero no será por ese único hecho actor secundario de esa ejecución.

### 4.5. Sujeto del requisito, aportante, comprobador y Usuario

Deberán mantenerse diferenciadas las siguientes funciones:

* sujeto u objeto que debe satisfacer el requisito;
* Persona o entidad que aporta la evidencia;
* agente que la emite;
* participante que realiza o confirma la comprobación cuando corresponda;
* `Gestor` que conduce la acreditación;
* y `Usuario` mediante el que se realiza una operación protegida.

Estas funciones podrán coincidir en una misma Persona o entidad en determinados contextos, pero no deberán fusionarse conceptualmente.

Un `Alumno` podrá ser sujeto del requisito y aportar evidencia.

Un `Instructor` podrá ser sujeto de una habilitación y aportar evidencia.

Un médico u otro profesional podrá emitir o aportar el resultado de una evaluación.

Un organismo oficial podrá emitir, confirmar o validar documentación.

Un `Centro` o `Empresa` podrá aportar evidencia relacionada con hechos bajo su responsabilidad.

La intervención concreta deberá determinarse por el contexto y no mediante una lista cerrada de participantes.

### 4.6. Proceso asociado

El proceso o caso que necesita la acreditación no constituye por ello un actor UML.

Representa el contexto funcional que necesita conocer el Resultado y conserva la responsabilidad sobre la decisión que corresponda a su propio objetivo.

---

## 5. Disparador

El caso comienza cuando el `Gestor` identifica, recibe o asume una necesidad funcional de determinar si un requisito o hecho se encuentra acreditado mediante evidencia.

La necesidad podrá originarse, entre otras causas, por:

* una solicitud o necesidad de un proceso asociado;
* información declarada que necesite acreditación formal;
* existencia o aportación de un Documento;
* existencia de evidencia interna potencialmente reutilizable;
* recepción de evidencia externa;
* necesidad de comprobar una habilitación, autorización, certificación, titulación, antecedente, requisito médico u otra condición;
* necesidad de comprobar vigencia respecto de una Fecha funcional;
* renovación, sustitución, actualización, corrección, anulación o pérdida de vigencia de una evidencia;
* cambio normativo que afecte a una acreditación pendiente o futura;
* o cualquier otra necesidad de acreditación admitida por el dominio.

La procedencia de la iniciativa no convierte automáticamente a quien la origine en actor secundario.

Solo deberá modelarse como actor secundario cuando participe realmente en la interacción del caso.

---

## 6. Precondiciones

Para iniciar `CU-013` deberá existir al menos:

* un requisito o hecho identificable que necesite acreditación;
* un sujeto, objeto o contexto suficientemente determinable;
* y contexto funcional suficiente para interpretar qué debe demostrarse.

Cuando exista un proceso asociado deberá poder conocerse suficientemente el contexto en el que necesita la acreditación.

Cuando el `Gestor` actúe mediante una operación protegida deberá existir un `Usuario` identificable y deberá poder comprobarse la autorización efectiva aplicable.

No constituyen precondiciones universales:

* disponer ya de evidencia;
* disponer ya de Documento;
* conocer desde el inicio toda la evidencia admisible;
* disponer de evidencia externa;
* conocer ya la vigencia;
* disponer ya de validación;
* conocer ya el Resultado;
* ni que el requisito vaya finalmente a quedar acreditado.

Estas circunstancias pueden precisamente determinarse durante el caso.

La autorización técnica para realizar la operación no constituye por sí sola prueba de que la evidencia sea válida ni de que el requisito esté acreditado.

---

## 7. Flujo principal

El flujo principal representa el recorrido ordinario en el que el `Gestor` puede determinar una acreditación utilizando evidencia disponible o incorporable sin que exista una discrepancia impeditiva.

1. El `Gestor` inicia o asume la gestión de una necesidad de acreditación.
2. El Sistema permite identificar el requisito o hecho que debe acreditarse y el contexto funcional correspondiente.
3. El `Gestor` identifica o confirma el sujeto u objeto sobre el que recae el requisito.
4. Cuando exista un proceso asociado, el Sistema conserva la relación necesaria con el contexto que solicita o utilizará la acreditación.
5. El Sistema y el `Gestor` determinan si el requisito necesita acreditación formal y qué evidencias resultan admisibles conforme a las reglas aplicables.
6. El Sistema permite localizar evidencia interna existente que pueda resultar útil para el requisito.
7. Si la evidencia interna no resulta suficiente o se exige evidencia externa, el `Gestor` identifica la evidencia adicional necesaria.
8. La evidencia necesaria se incorpora o queda disponible para su evaluación, ya sea mediante actuación del `Gestor` o mediante participación contextual de un actor secundario.
9. El Sistema conserva la procedencia de la evidencia cuando resulte funcionalmente relevante.
10. Cuando la evidencia se materialice mediante Documento, se identifica suficientemente el Documento y su relación con el contexto.
11. El `Gestor` relaciona o confirma la relación entre la evidencia y el requisito que pretende acreditar.
12. El Sistema y el `Gestor` comprueban que la evidencia corresponde al sujeto u objeto correcto.
13. Cuando resulte necesario, se determina la Normativa aplicable y la Fecha funcional respecto de la que debe evaluarse el requisito.
14. Se comprueba la validez de la evidencia conforme a sus condiciones aplicables.
15. Cuando exista limitación temporal, se comprueba la vigencia respecto de la Fecha funcional exigible.
16. Cuando corresponda, se comprueban el ámbito de validez y la competencia del organismo, entidad o profesional emisor o validador.
17. Cuando una evidencia necesite reconocimiento previo, se identifica dicha necesidad y se utiliza el reconocimiento válido disponible sin sustituir el proceso especializado correspondiente.
18. Se determina si la evidencia resulta aplicable al requisito y al contexto concretos.
19. Se determina si la evidencia disponible resulta suficiente para justificar la acreditación.
20. Cuando la evidencia sea válida, aplicable y suficiente, el `Gestor` confirma o registra el Resultado de acreditación positiva dentro de su ámbito autorizado.
21. El Sistema conserva el requisito, sujeto u objeto, contexto, evidencia utilizada, Fecha funcional, vigencia, Normativa cuando corresponda, Resultado y demás información necesaria para interpretar la acreditación.
22. El Sistema conserva la relación histórica con la evidencia efectivamente utilizada sin sustituirla por evidencias posteriores.
23. El Resultado queda disponible para el proceso asociado cuando exista.
24. Cuando proceda una comunicación, queda identificada la necesidad correspondiente sin que `CU-013` absorba la gestión completa de la comunicación.
25. El caso finaliza con una acreditación funcionalmente interpretable y trazable.

---

## 8. Flujos alternativos

### A1. Evidencia interna suficiente

Se origina en los pasos 6–7 del flujo principal.

1. El Sistema localiza un hecho interno potencialmente válido como evidencia.
2. Se comprueban correspondencia, aplicabilidad, validez, vigencia y suficiencia según corresponda.
3. Si resulta suficiente, no se exige artificialmente evidencia externa adicional salvo regla expresa.
4. El recorrido continúa en el paso 20 del flujo principal.

### A2. Necesidad de evidencia externa

Se origina en el paso 7.

1. Se determina qué evidencia externa resulta necesaria.
2. El `Gestor` la solicita o promueve su obtención.
3. La evidencia puede ser incorporada por el propio `Gestor` o aportada mediante interacción de un actor secundario contextual.
4. Una vez disponible, el recorrido continúa en el paso 9.

### A3. Aportación directa por actor secundario

Se origina en el paso 8.

1. Un actor externo contextualmente justificado aporta, confirma o valida evidencia mediante interacción con el Sistema.
2. El Sistema conserva la relación con el requisito y la procedencia necesaria.
3. La aportación no se considera todavía acreditación.
4. El recorrido continúa con las comprobaciones del paso 9 en adelante.

### A4. Información declarada sin evidencia formal suficiente

Se origina al identificar el contexto o la evidencia disponible.

1. Existe información declarada sobre el posible cumplimiento del requisito.
2. Las reglas aplicables exigen acreditación formal.
3. La declaración se conserva como información pertinente cuando corresponda, pero no se utiliza como acreditación suficiente.
4. Se determina qué evidencia debe aportarse.
5. El recorrido continúa mediante A2 o queda pendiente conforme a A8.

### A5. Evidencia válida pero no aplicable

Se origina en los pasos 17–18.

1. La evidencia puede ser válida en términos generales.
2. Se determina que no corresponde al requisito, sujeto, Fecha, ámbito o contexto evaluados.
3. No se utiliza para acreditar el requisito actual.
4. Se busca otra evidencia o se determina el Resultado correspondiente.

### A6. Evidencia no vigente en la Fecha exigible

Se origina en el paso 15.

1. Se determina que la evidencia está fuera de su periodo válido para la Fecha funcional relevante.
2. Se comprueba si existe renovación, sustitución u otra evidencia aplicable.
3. Si existe, se evalúa la nueva evidencia sin reescribir la histórica.
4. Si no existe evidencia suficiente, la acreditación queda pendiente o se determina la no acreditación según lo que permitan concluir las reglas y la información disponible.

### A7. Evidencia insuficiente o necesidad de evidencia complementaria

Se origina en el paso 19.

1. La evidencia disponible es pertinente pero no suficiente.
2. Se identifica qué evidencia complementaria, confirmación, subsanación o reconocimiento resulta necesario.
3. Se solicita o incorpora la información adicional cuando sea posible.
4. Si se completa suficientemente la evidencia, se retoma el paso 19.
5. Si todavía no puede concluirse, se continúa mediante A8.

### A8. Acreditación pendiente

Puede originarse en cualquier comprobación que no pueda completarse todavía.

1. Falta Documento, evidencia, validación, reconocimiento, respuesta externa, Fecha, Normativa, comprobación u otra condición necesaria.
2. El `Gestor` no fuerza una conclusión positiva ni negativa.
3. El Sistema conserva la situación pendiente y la causa funcional conocida.
4. Cuando cambien las condiciones podrá retomarse la acreditación desde la comprobación correspondiente.
5. El caso finaliza por el momento con Resultado pendiente.

### A9. Requisito no acreditado

Se origina cuando la evidencia disponible permite concluir válidamente que el requisito no se encuentra acreditado.

1. Se determina la causa funcional: invalidez, falta de vigencia, no aplicabilidad, insuficiencia, incumplimiento u otra causa admitida.
2. El `Gestor` confirma o registra el Resultado dentro de su ámbito autorizado.
3. El Sistema conserva el motivo cuando resulte funcionalmente necesario.
4. El Resultado queda disponible para el proceso asociado.
5. El caso finaliza sin ejecutar la consecuencia propia del proceso asociado.

### A10. Discrepancia entre evidencias

Se origina cuando varias evidencias presentan información contradictoria.

1. Se determina qué evidencia resulta aplicable y qué reglas de prioridad o sustitución corresponden.
2. Se comprueba vigencia, contexto y posible existencia de error o necesidad de subsanación.
3. No se selecciona automáticamente la evidencia más reciente únicamente por su Fecha.
4. Si la discrepancia puede resolverse, se continúa con la evidencia aplicable.
5. Si no puede resolverse, se continúa mediante A8 o se determina un Resultado indeterminado según corresponda.

### A11. Reutilización de evidencia existente

Se origina cuando una evidencia ya conservada podría utilizarse en una nueva acreditación.

1. Se recupera la evidencia existente.
2. Se comprueban nuevamente requisito, sujeto u objeto, aplicabilidad, vigencia, ámbito, Fecha y demás condiciones necesarias.
3. Su utilización anterior no determina automáticamente su validez para el nuevo contexto.
4. Si resulta suficiente, se continúa en el paso 20 del flujo principal.

### A12. Reutilización de acreditación previa

Se origina cuando las reglas permiten utilizar una acreditación anterior.

1. Se identifica la acreditación previa.
2. Se comprueba que continúa siendo aplicable, mantiene vigencia cuando corresponda y el contexto resulta compatible.
3. Si puede reutilizarse, se conserva la referencia necesaria sin convertirla en acreditación universal permanente.
4. El Resultado se proporciona al contexto asociado correspondiente.

### A13. Renovación o sustitución de evidencia

Se origina cuando una evidencia es renovada o sustituida.

1. Se identifica la evidencia anterior y la nueva.
2. Se determina la Fecha desde la que la nueva evidencia resulta aplicable y su ámbito.
3. Las acreditaciones futuras o pendientes utilizan la evidencia que corresponda.
4. Las acreditaciones históricas conservan la evidencia que las justificó originalmente.

### A14. Pérdida de vigencia o invalidación posterior

Se origina cuando una evidencia previamente utilizada pierde vigencia o es posteriormente declarada inválida.

1. Se determina el alcance temporal y funcional del cambio.
2. Se identifican acreditaciones futuras o pendientes que puedan resultar afectadas.
3. No se modifican automáticamente decisiones históricas que fueron válidas en su contexto salvo que una regla o Normativa aplicable establezca el efecto correspondiente.
4. Cuando el efecto histórico no pueda determinarse, no se inventa una consecuencia.

### A15. Requisito que no necesita acreditación formal

Se origina en el paso 5.

1. Se determina que la condición puede comprobarse mediante hechos internos, información estructurada ya validada, Resultado u otro mecanismo admitido sin una acreditación documental adicional.
2. Se utiliza el mecanismo válido correspondiente.
3. No se exige artificialmente un Documento externo.
4. Se conserva el Resultado y el contexto necesarios cuando exista una acreditación funcionalmente relevante.

---

## 9. Excepciones

### E1. Requisito o contexto insuficientemente identificados

No puede determinarse qué debe acreditarse o respecto de quién, qué o qué contexto debe evaluarse.

El Sistema no deberá permitir consolidar una acreditación genérica o ambigua. El caso deberá permanecer sin conclusión hasta disponer de contexto suficiente o finalizar con imposibilidad de determinar cuando corresponda.

### E2. Falta de autorización para una operación protegida

El `Usuario` mediante el que actúa el `Gestor` no dispone de autorización efectiva para realizar la operación protegida solicitada.

La actuación no deberá ejecutarse. Esta falta de autorización no deberá interpretarse como evidencia inválida ni como requisito no acreditado.

### E3. Evidencia asociada al sujeto u objeto incorrecto

Se detecta que la evidencia pertenece a otra Persona, Recurso, Documento, Acta, `AlumnoActa` u otro contexto diferente.

La evidencia no deberá utilizarse para acreditar el requisito evaluado. Deberá preservarse la integridad de la información existente y solicitarse o localizarse evidencia correcta cuando proceda.

### E4. Imposibilidad de interpretar la evidencia

La evidencia está dañada, incompleta, carece del contexto mínimo necesario o no puede interpretarse funcionalmente con la información disponible.

No deberá forzarse una validación. Podrá requerirse subsanación, nueva evidencia o una comprobación adicional.

### E5. Organismo o fuente no competente cuando la competencia sea exigible

Se determina que la evidencia debía proceder de un organismo, entidad o profesional competente y la fuente disponible no satisface esa condición.

La evidencia no deberá considerarse suficiente para la acreditación por ese motivo. Se conservará el Resultado o situación pendiente que corresponda.

### E6. Contradicción irresoluble con la información disponible

Existen evidencias contradictorias y las reglas vigentes no permiten determinar cuál debe prevalecer ni resolver la discrepancia.

No se adoptará arbitrariamente una acreditación positiva o negativa. El Resultado deberá ser indeterminado o pendiente según corresponda.

### E7. Imposibilidad de determinar la Normativa o Fecha exigible cuando sean necesarias

La validez de la acreditación depende de una Normativa o Fecha funcional que no puede determinarse suficientemente.

No deberá utilizarse por defecto la Normativa actual ni la Fecha de consulta para completar artificialmente la evaluación. La acreditación permanecerá pendiente o indeterminada según corresponda.

### E8. Error de persistencia o pérdida de la relación histórica necesaria

Si el Sistema no puede conservar de forma íntegra el Resultado, la evidencia utilizada o la relación histórica necesaria para interpretar la acreditación, no deberá presentar la operación como consolidada correctamente.

La información previamente válida deberá preservarse y la actuación deberá quedar pendiente de resolución técnica sin inventar un Resultado funcional.

---

## 10. Postcondiciones

### 10.1. En caso de acreditación positiva

Deberá quedar determinado y conservado, cuando resulte aplicable:

* el requisito acreditado;
* el sujeto u objeto al que corresponde;
* el contexto funcional;
* la evidencia utilizada;
* la procedencia relevante;
* el Documento cuando corresponda;
* la Fecha funcional considerada;
* la vigencia evaluada;
* la Normativa aplicable cuando corresponda;
* el Resultado de acreditación;
* y la relación histórica necesaria para interpretar posteriormente por qué se consideró acreditado.

El Resultado podrá quedar disponible para el proceso asociado, que conservará la responsabilidad sobre su propia decisión funcional.

### 10.2. En caso de no acreditación

Deberá quedar determinado que el requisito no se encuentra acreditado dentro del contexto evaluado cuando la información disponible permita concluirlo válidamente.

Cuando resulte funcionalmente necesario deberá conservarse la causa correspondiente, sin confundir no acreditación con falta de autorización técnica ni con una evaluación todavía pendiente.

### 10.3. En caso de acreditación pendiente

Deberá conservarse la situación pendiente sin forzar una conclusión.

Podrá conservarse, según corresponda:

* evidencia faltante;
* validación pendiente;
* reconocimiento necesario;
* respuesta externa pendiente;
* evidencia complementaria requerida;
* Fecha o Normativa todavía no determinable;
* discrepancia pendiente de resolución;
* o cualquier otra causa funcionalmente relevante.

La situación pendiente deberá poder revisarse posteriormente cuando cambien las condiciones.

### 10.4. En caso de Resultado indeterminado

No deberá registrarse artificialmente una acreditación positiva ni negativa.

Deberá preservarse la información válida disponible y, cuando resulte funcionalmente relevante, el motivo por el que no fue posible alcanzar una conclusión.

### 10.5. Invariantes

Con independencia del Resultado:

* una evidencia posterior no deberá sustituir retroactivamente la evidencia históricamente utilizada;
* una renovación no deberá convertirse en soporte ficticio de una acreditación anterior;
* una evidencia válida en un contexto no deberá propagarse automáticamente a otros;
* la acreditación no deberá ejecutar la decisión completa del proceso asociado;
* la autorización técnica deberá permanecer diferenciada de la validez funcional;
* y `Auditoria` no deberá ser la única fuente para reconstruir el significado funcional de la acreditación.

---

## 11. Reglas de negocio relacionadas

### 11.1. Reglas directas estructurales

`CU-013` queda directamente condicionado por las reglas que preservan el significado de la acreditación y su histórico: `RN-DOC-003`, `RN-DOC-008`, `RN-DOC-009`, `RN-DOC-012`, `RN-DOC-013`, `RN-DOC-014`, `RN-DOC-015`, además de `RN-CAL-001`, `RN-CAL-002`, `RN-CAL-009`, `RN-CAL-010`, `RN-CAL-011`, `RN-CAL-012`, `RN-CAL-014`, `RN-CAL-015`, `RN-AUD-001`, `RN-AUD-002`, `RN-AUD-006` y `RN-AUD-008`.

En el caso de uso estas reglas obligan especialmente a que:

* la información declarada no sustituya la evidencia formal cuando esta sea exigible;
* pueda utilizarse evidencia interna válida sin exigir artificialmente documentación externa;
* se conserve qué evidencia justificó históricamente el Resultado;
* las Fechas funcionales mantengan significado, Tipo, precisión y multiplicidad histórica propios;
* los cambios posteriores no reescriban automáticamente acreditaciones anteriores;
* y `Auditoria` no sustituya la evidencia ni el histórico funcional.

### 11.2. Reglas directas condicionadas

Cuando el contexto correspondiente las active resultan directamente aplicables: `RN-DOC-001`, `RN-DOC-002`, `RN-DOC-004`, `RN-DOC-005`, `RN-DOC-006`, `RN-DOC-007`, `RN-DOC-010`, `RN-DOC-011`, `RN-DOC-016`, `RN-NOR-001`, `RN-NOR-002`, `RN-NOR-003` y `RN-NOR-004`.

Estas reglas se aplicarán únicamente cuando exista el supuesto que regulan: soporte documental, titulación externa, requisito médico, vigencia limitada, Documento oficial o dependencia material de Normativa. Su presencia en la trazabilidad no convierte esos supuestos en pasos obligatorios de toda ejecución.

### 11.3. Reglas contextuales

Podrán resultar aplicables, sin convertirse por ello en reglas directas universales del caso, `RN-NOR-005`, `RN-AUD-007`, `RN-AUD-003`, `RN-SEG-001` y `RN-CFG-002`, además de las reglas propias del proceso asociado que determinen qué requisito existe, cuándo resulta exigible, qué evidencia admite o qué consecuencia produce su acreditación.

### 11.4. Criterio de frontera

`CU-013` aplica las reglas necesarias para determinar y conservar la acreditación, pero no redefine el requisito ni absorbe la decisión del ámbito elemento asociado. Se mantienen diferenciados Documento, evidencia, reconocimiento, Normativa, autorización, acreditación y cumplimiento funcional.

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisitos directos estructurales

Se consideran directos estructurales:

* `RF-DOC-003`;
* `RF-DOC-006`;
* `RF-DOC-010`;
* `RF-DOC-011`;
* `RF-DOC-012`;
* `RF-CAL-001`;
* `RF-CAL-006`;
* `RF-AUD-001`;
* `RF-AUD-004`.

En conjunto exigen determinar la evidencia necesaria, registrar la `Acreditacion`, conservar mediante `AcreditacionEvidencia` las evidencias utilizadas, preservar los cuatro Resultados históricos, representar correctamente las Fechas funcionales y mantener el significado histórico independientemente de `Auditoria`.

### 12.2. Requisitos directos condicionados

Resultan directos cuando concurra su supuesto:

* `RF-DOC-001`;
* `RF-DOC-002`;
* `RF-DOC-004`;
* `RF-DOC-005`;
* `RF-DOC-007`;
* `RF-DOC-008`;
* `RF-DOC-009`;
* `RF-NOR-001`;
* `RF-NOR-002`.

`RF-DOC-007` a `RF-DOC-009` se activan cuando el recorrido utiliza `Documento` o `Enlace`; no convierten esos conceptos en obligatorios para toda acreditación.

### 12.3. Requisitos contextuales

Podrán intervenir `RF-NOR-003`, `RF-AUD-002`, `RF-AUD-003`, `RF-CFG-002`, `RF-CFG-003`, `RF-SEG-001` y `RF-NOT-001`, además de los requisitos del proceso asociado. Su aplicación no deberá desplazar la responsabilidad principal de `CU-013` ni convertir seguridad, comunicación, configuración o reconocimiento en parte indiscriminada de toda acreditación.

### 12.4. Síntesis

La trazabilidad de `CU-013` queda alineada con `PRC-013` y con la ampliación D14 de `RF-000`.

D14 se integra según su significado funcional: `RF-DOC-010` a `RF-DOC-012` son estructurales de la propia acreditación y su histórico; `RF-DOC-007` a `RF-DOC-009` son directos condicionados por la intervención de `Documento` o `Enlace`.

Los requisitos contextuales se aplicarán únicamente cuando el recorrido concreto los necesite.
---

## 13. Procesos relacionados

### 13.1. Proceso principal

`PRC-013 — Acreditar un Requisito Mediante Evidencia` es el proceso principal y fuente funcional del caso. `CU-013` materializa la interacción externa del `Gestor` con el Sistema para conducir esa acreditación; no convierte automáticamente todas las actividades internas del proceso en pasos visibles ni en operaciones manuales.

### 13.2. Procesos asociados

Podrán consumir el Resultado de acreditación, entre otros, `PRC-001`, `PRC-002`, `PRC-003`, `PRC-004`, `PRC-005`, `PRC-006`, `PRC-007`, `PRC-008`, `PRC-009`, `PRC-011`, `PRC-012` y `PRC-017` cuando su propio recorrido necesite comprobar un requisito.

El proceso asociado conserva siempre la decisión de su ámbito. Por tanto, una acreditación positiva no incorpora por sí sola un Alumno, no reconoce por sí sola un antecedente, no determina la situación académica completa, no asigna un Recurso, no autoriza un Desplazamiento y no cierra un Acta.

### 13.3. PRC-014 — Gestionar una comunicación

Cuando la acreditación origine solicitud de evidencia, subsanación, rechazo, aviso de vigencia, Resultado u otra necesidad de comunicación, `CU-013` identifica la necesidad y su contexto. La gestión completa de la comunicación corresponde a `PRC-014`.

### 13.4. PRC-016 — Gestionar asignaciones de seguridad

Cuando una actuación esté protegida, la autorización efectiva se determina en el ámbito de `PRC-016`. Que el `Usuario` esté autorizado no convierte la evidencia en válida ni determina el Resultado de acreditación.

### 13.5. Reconocimiento

Cuando una evidencia requiera reconocimiento previo, `CU-013` identifica o utiliza dicha necesidad, pero no sustituye `PRC-005`. Reconocimiento y acreditación permanecen funcionalmente diferenciados.

---

## 14. Auditoría

Las actuaciones sobre evidencia y acreditación podrán ser auditables cuando su relevancia funcional o de seguridad lo requiera, incluyendo aportación, modificación, validación, rechazo, sustitución y consolidación de un Resultado.

Cuando corresponda deberá poder conocerse qué `Usuario` realizó una actuación protegida, sobre qué elemento y en qué momento técnico. Sin embargo, `Auditoria` no constituye la fuente canónica para determinar qué requisito se evaluó, qué evidencia justificó el Resultado, qué Fecha funcional resultó relevante o qué Normativa se aplicó.

El histórico funcional deberá conservarse mediante los conceptos y relaciones de dominio correspondientes aunque no exista un registro técnico de auditoría suficiente para reconstruirlo.

---

## 15. Notificaciones y comunicaciones

`CU-013` podrá identificar necesidades de comunicación derivadas de:

* solicitud de evidencia;
* solicitud de evidencia complementaria o subsanación;
* acreditación pendiente;
* rechazo o no acreditación;
* acreditación positiva cuando deba comunicarse;
* próxima caducidad o pérdida de vigencia;
* renovación o sustitución;
* y otras circunstancias funcionalmente justificadas.

La necesidad deberá relacionarse con el requisito, evidencia o Resultado que la origina cuando resulte necesario. `CU-013` no decide por sí mismo canal, envío, reintentos ni demás recorrido completo de la comunicación; esas responsabilidades permanecen en `PRC-014` y en los casos de uso que posteriormente se justifiquen para dicho ámbito.

El fallo de una comunicación no modifica automáticamente un Resultado de acreditación ya determinado.

---

## 16. Conceptos del dominio implicados

Los conceptos principales son `Requisito`, `Acreditacion`, `AcreditacionEvidencia`, `Documento`, `Fecha`, `Tipo`, `Normativa`, `Resultado`, `Persona`, `Alumno`, `Instructor`, `Usuario`, `Empresa`, `Centro` y los conceptos que actúen como sujeto u objeto acreditado en cada contexto, entre ellos `AlumnoActa` y distintos `Recurso` cuando corresponda.

`Acreditacion` conserva la conclusión contextual e histórica de la comprobación. `AcreditacionEvidencia` conserva la participación de una evidencia concreta en dicha acreditación y la función desempeñada por ella. Una `Acreditacion` puede disponer de cero o múltiples `AcreditacionEvidencia`; la ausencia de evidencias es válida mientras la comprobación permanezca pendiente, indeterminada o no pueda concluir positivamente por falta de soporte suficiente.

La evidencia utilizada puede proceder de conceptos heterogéneos —por ejemplo `Documento`, Resultado, participación, antecedente interno, reconocimiento o cumplimiento histórico— y **no existe una superclase genérica `Evidencia`**.

También podrán intervenir antecedente, reconocimiento, Configuracion, organismo competente y otros conceptos vigentes cuando sean necesarios para interpretar procedencia, validez, vigencia, ámbito o suficiencia.

Esta sección no establece nuevas clases ni una estructura de persistencia. En particular:

* evidencia no se equipara automáticamente a `Documento` ni constituye una clase genérica propia;
* `Acreditacion` no se equipara automáticamente a `CumplimientoRequisito`;
* `AcreditacionEvidencia` conserva la evidencia efectivamente utilizada sin sustituir el concepto de origen;
* el aportante no se equipara automáticamente al sujeto del requisito;
* el emisor no se equipara automáticamente a actor UML;
* `Usuario` no sustituye a `Gestor`;
* `Resultado` no sustituye a Estado;
* y `Auditoria` no sustituye el histórico funcional.

---

## 17. Relaciones con otros casos de uso

### 17.1. Criterio general

La existencia de un caso elemento asociado que necesite una acreditación no establece automáticamente `<<include>>`. Conforme a `CU-000`, deberá demostrarse que la ejecución de `CU-013` constituye comportamiento obligatorio del caso base en el punto correspondiente y que su separación representa reutilización funcional real.

| Caso de uso | Relación funcional | Relación UML candidata | Estado de decisión |
| --- | --- | --- | --- |
| `CU-006 — Trasladar un Alumno entre Actas` | Puede necesitar acreditar evidencia para utilizar antecedentes en destino | Ninguna confirmada | Relación funcional; revisar solo si llega a ser obligatoria |
| `CU-008 — Incorporar un Alumno a un Acta` | Puede necesitar acreditación de requisitos exigibles para la incorporación | Ninguna confirmada | La documentación vigente excluye inferir `<<include>>` por la mera dependencia |
| `CU-009 — Crear y preparar un Acta` | Puede consumir acreditaciones de condiciones cuando su contexto lo requiera | Ninguna confirmada | Contextual |
| `CU-010 — Planificar y reprogramar una actividad` | Puede utilizar condiciones acreditadas de participantes o recursos | Ninguna confirmada | Contextual |
| `CU-011 — Asignar recursos a una actividad` | Puede necesitar acreditación de habilitación, certificación, inspección u otras condiciones | Ninguna confirmada | Contextual; RF/RN documentados como contextuales en CU-011 |
| `CU-012 — Gestionar un Desplazamiento` | Puede requerir condiciones acreditadas sobre Personas o recursos | Ninguna confirmada | CU-012 mantiene expresamente la acreditación fuera de su responsabilidad propia |

Otros casos existentes podrán relacionarse funcionalmente con `CU-013` cuando necesiten acreditaciones, pero no se añadirá una relación UML sin revisión específica del caso elemento asociado.

### 17.2. Actores secundarios y relaciones futuras

La participación directa de `Alumno`, `Instructor`, `Centro`, `Empresa`, organismo oficial, profesional evaluador u otro agente en `CU-013` se representará mediante asociación actor–caso únicamente cuando dicha interacción resulte real y útil en la vista correspondiente.

No se crea en el estado actual un CU separado de «Aportar evidencia». Si en el futuro uno de esos actores persigue autónomamente ese objetivo mediante el Sistema, deberá evaluarse como caso independiente conforme a `CU-000`.

---

## 18. Correspondencia UML canónica

### 18.1. Use Case

Se establece como elemento UML canónico:

**`CU-013 — Gestionar la acreditación de un requisito mediante evidencia`**

`Documentation` canónica:

**Permite al Gestor determinar, obtener, comprobar y conservar la evidencia necesaria para acreditar un requisito o hecho dentro de un contexto funcional, manteniendo diferenciados requisito, evidencia, Documento, validez, vigencia, suficiencia, acreditación y la decisión del proceso asociado.**

### 18.2. Actor principal

El Actor canónico principal es:

**`Gestor`**

Deberá reutilizarse el Actor existente; no deberá crearse una copia específica para `CU-013`.

### 18.3. Actores secundarios

Los actores secundarios son contextuales. Podrán asociarse al caso en aquellas vistas donde exista interacción directa y su presencia aporte información útil: `Alumno`, `Instructor`, `Centro`, `Empresa`, organismo oficial o administración competente, profesional evaluador, entidad formativa, organismo certificador, sistema externo u otro agente justificado.

No deberán añadirse todos simultáneamente como si fueran obligatorios. El emisor o procedencia de una evidencia sin interacción con el Sistema no deberá representarse por ese único hecho como Actor asociado.

### 18.4. Usuario y proceso asociado

`Usuario` no se añade como Actor paralelo al `Gestor` por representar la identidad de acceso. El proceso asociado tampoco constituye Actor UML del caso.

### 18.5. Relaciones UML

En el estado documental actual:

* asociación `Gestor`—`CU-013`: **confirmada**;
* asociaciones con actores secundarios: **contextuales**, a materializar solo donde exista interacción real;
* `<<include>>`: **ninguno confirmado**;
* `<<extend>>`: **ninguno confirmado**;
* generalización de casos de uso: **ninguna justificada**.

Las relaciones funcionales con casos elementos asociados permanecerán documentadas sin transformarse mecánicamente en relaciones UML.

**Documentation exacta de la Association Gestor — Gestionar la acreditación de un requisito mediante evidencia:**

> Representa la participación funcional del Gestor que inicia o conduce la acreditación de un requisito mediante evidencia dentro del contexto y autorización aplicables, sin que la asociación implique autorización universal ni transfiera al Gestor la responsabilidad propia del proceso asociado.

### 18.6. Diagramas derivados

La necesidad de Activity Diagram y Sequence Diagram fue evaluada de forma independiente conforme a `DA-000` y `DS-000`.

Se encuentran construidos, revisados transversalmente y consolidados:

* `DA-012 — Gestionar la acreditación de un requisito mediante evidencia`;
* `DS-012 — Gestionar la acreditación de un requisito mediante evidencia`.

`DA-012` representa decisiones, retornos y convergencias del flujo funcional. `DS-012` aporta la colaboración y el orden temporal entre `Gestor`, la responsabilidad conceptual de gestión, la participación externa contextual cuando exista y la conservación histórica.

Ninguno sustituye este caso de uso como fuente canónica del objetivo externo. Las guías de construcción en Visual Paradigm 17 permanecen separadas conforme a `NOM-004`.
---

## 19. Criterios de aceptación

`CU-013` podrá considerarse funcionalmente satisfecho cuando se cumplan, según el recorrido aplicable, los siguientes criterios:

1. existe un requisito o hecho identificable y un contexto suficiente para interpretarlo;
2. el sujeto u objeto del requisito queda correctamente determinado;
3. las evidencias admisibles se determinan conforme a las reglas aplicables y no por una preferencia técnica arbitraria;
4. se reutiliza evidencia interna válida cuando sea suficiente y no se exige artificialmente Documento externo;
5. la evidencia externa o documental no se considera válida por su mera existencia o procedencia;
6. puede conservarse la procedencia relevante sin convertir automáticamente al emisor en actor UML;
7. la evidencia se relaciona con el requisito y con el sujeto u objeto correcto;
8. se comprueban aplicabilidad, validez, vigencia, ámbito y suficiencia cuando correspondan;
9. la Fecha funcional relevante se diferencia de marcas temporales técnicas;
10. la Normativa aplicable se considera cuando resulte necesaria y no se aplica retroactivamente de forma automática;
11. una evidencia insuficiente o una comprobación pendiente no fuerza una acreditación positiva ni negativa;
12. las discrepancias entre evidencias impiden una selección arbitraria;
13. el Resultado diferencia al menos acreditación positiva, no acreditación, pendiente e indeterminado cuando correspondan;
14. una acreditación positiva conserva mediante `Acreditacion` y, cuando exista evidencia utilizada, `AcreditacionEvidencia`, la evidencia y el contexto suficientes para justificarla;
15. la sustitución, renovación o pérdida de vigencia posterior no reescribe automáticamente el significado histórico;
16. el proceso asociado recibe un Resultado interpretable sin que `CU-013` ejecute su decisión propia;
17. la autorización técnica del `Usuario` permanece diferenciada de la validez funcional;
18. `Auditoria` puede complementar la trazabilidad, pero no sustituye el histórico funcional;
19. los actores secundarios solo se consideran actores cuando existe interacción externa real;
20. el caso conserva un único objetivo funcional y no fragmenta aportación, validación, vigencia, subsanación o Resultado en CU triviales.

---

## 20. Cuestiones abiertas y estado funcional

### 20.1. Decisiones funcionales cerradas

Quedan establecidas para la revisión del caso:

* identificador `CU-013`;
* título `Gestionar la acreditación de un requisito mediante evidencia`;
* grupo principal `CU-06-practicas`;
* actor principal `Gestor`;
* `Usuario` como identidad de acceso y no actor sustituto;
* actores secundarios contextuales, múltiples y extensibles;
* ausencia de actor secundario universalmente obligatorio;
* diferencia entre sujeto, aportante, emisor, comprobador, Gestor y Usuario;
* adopción de `Acreditacion` y `AcreditacionEvidencia` conforme al cierre D14, sin crear una superclase `Evidencia`;
* granularidad inicial de un único CU;
* `PRC-013` como proceso principal;
* conservación de la responsabilidad del proceso asociado;
* ausencia actual de `<<include>>` y `<<extend>>` confirmados;
* y necesidad de evaluar DA y DS únicamente después de estabilizar el caso.

### 20.2. Resolución de las cuestiones abiertas

Las cuestiones identificadas durante la primera revisión quedan resueltas o clasificadas del siguiente modo.

#### 20.2.1. Relaciones `<<include>>` con casos elementos asociados

Se han contrastado los casos elementos asociados existentes identificados en §17.

En el estado documental vigente, ninguno exige la ejecución de `CU-013` como comportamiento obligatorio en todos los recorridos relevantes del caso base. La necesidad de acreditación permanece condicionada por requisito, contexto, evidencia disponible, Normativa y demás reglas aplicables.

Por tanto:

**`<<include>>` confirmado hacia `CU-013` = ninguno.**

La relación funcional se conservará sin convertirla mecánicamente en relación UML. Cualquier cambio futuro deberá revisarse desde el caso elemento asociado afectado.

#### 20.2.2. Actores secundarios en Use Case Diagrams

No se establece una lista fija de actores secundarios que deba aparecer junto a `CU-013` en todas las vistas.

`Alumno`, `Instructor`, `Centro`, `Empresa`, organismo oficial, administración competente, profesional evaluador, entidad formativa, organismo certificador, sistema externo u otro agente solo se mostrará cuando:

* exista interacción externa real con el Sistema;
* dicha interacción forme parte del contexto representado por la vista;
* y su presencia aporte información útil sin degradar la legibilidad.

No se justifica actualmente un Use Case Diagram exclusivo de `CU-013` destinado a reunir todos los actores posibles.

Por tanto:

**actores secundarios obligatorios = ninguno.**

**actores secundarios contextuales = únicamente los justificados por cada vista.**

#### 20.2.3. Posible caso de uso autónomo de aportación o subsanación

La aportación, confirmación, validación o subsanación directa por `Alumno`, `Instructor` u otro agente externo se mantiene actualmente como recorrido contextual de `CU-013`.

No se identifica en la documentación vigente un objetivo externo autónomo suficientemente estable que justifique crear ahora un caso independiente `Aportar evidencia`, `Subsanar evidencia` u otro equivalente.

Si en el futuro uno de esos agentes dispone de una interacción autónoma con objetivo propio mediante el Sistema, deberá reevaluarse conforme a `CU-000`.

Por tanto:

**nuevo CU de aportación/subsanación = no justificado actualmente.**

**reevaluación futura = posible y no bloqueante.**

#### 20.2.4. Necesidad de Activity Diagram

La evaluación conforme a `DA-000` resulta positiva.

`CU-013` contiene decisiones y recorridos cuya representación gráfica aporta valor adicional, entre ellos:

* utilización de evidencia interna o necesidad de evidencia externa;
* aportación contextual por distintos agentes;
* aplicabilidad al requisito y al sujeto u objeto correcto;
* validez y vigencia respecto de la Fecha funcional;
* suficiencia individual o conjunta;
* evidencia pendiente o insuficiente;
* necesidad de subsanación o evidencia adicional;
* discrepancias entre evidencias;
* reutilización de acreditaciones o evidencias previas cuando proceda;
* acreditación positiva;
* no acreditación;
* situación pendiente;
* y Resultado indeterminado.

Por tanto:

**necesidad de Activity Diagram = justificada.**

Se reserva:

**`DA-012 — Gestionar la acreditación de un requisito mediante evidencia`.**

La reserva no predetermina partitions, Actions, Decisions, Merges ni estructura material. Su diseño deberá realizarse conforme a `DA-000` y su implementación conforme a `NOM-004`.

La necesidad de Sequence Diagram se ha evaluado de forma independiente después de estabilizar y consolidar `DA-012`, conforme a `DS-000`.

La evaluación resulta **positiva** porque existe colaboración temporal relevante que `DA-012` no expresa con el mismo detalle: solicitud y obtención de evidencia, posible aportación o validación por un actor secundario contextual, comprobaciones coordinadas por el Sistema, situaciones pendientes por respuesta o validación externa y devolución del Resultado al `Gestor`.

Por tanto:

**necesidad de Sequence Diagram = justificada.**

Se reserva:

**`DS-012 — Gestionar la acreditación de un requisito mediante evidencia`.**

`DS-012` se mantendrá en nivel conceptual o de análisis y no reproducirá mecánicamente las decisiones de `DA-012`. Su aportación específica será la colaboración y el orden temporal entre participantes.

### 20.3. Estado actual

`CU-013` queda en:

**Versión 1.0 — Consolidado.**

Las cuestiones abiertas de §20.2 se encuentran resueltas o clasificadas como futuras/no bloqueantes.

La revisión global y transversal final confirma la coherencia de la unidad con `PRC-013`, DOM, RF/RN, arquitectura, `DA-012` y `DS-012`. Durante esta revisión se integró completamente la normalización D14 en la trazabilidad responsable y se normalizó el cuarto Resultado como `indeterminado`, manteniendo “imposibilidad de…” únicamente cuando describe una causa o condición y no el nombre del Resultado.

`DA-012` y `DS-012` se encuentran construidos, revisados transversalmente y consolidados. No permanecen relaciones `<<include>>` o `<<extend>>` pendientes, actores secundarios obligatorios no resueltos, decisiones UML abiertas ni bloqueadores funcionales para la primera consolidación de `CU-013`.

Cualquier evolución futura deberá propagarse desde el documento responsable correspondiente sin reabrir automáticamente esta versión consolidada.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.

## 21. Compleción documental de la Association

**Corrección 2026-10-28 (§26.450): CU-013 1.2 — Consolidado.** Se completa la Documentation exacta de la Association ya definida en la guía, resolviendo la omisión registrada en §26.449. Actor, Name, tipo y extremos conservados.

**Revisión compatible del cambio:** comprobados Gestor, facultad específica, objetivo y alcance de la participación frente a la fuente, Actor general de CU-000 §9.5 bis y guía existente. La nueva cita reproduce literalmente la guía; no introduce otra relación, extremo, permiso, regla o comportamiento. CU-000 §§17/25 (correspondencia documental del criterio 42), NOM-001 §14.5 y ARQ-000 §21.18 aplicados al cambio: propósito/alcance conservados; estructura, coherencia interna y transversal, referencias, rutas, dependencias, terminología, ejemplos, pendientes, estado/versión, fecha, trazabilidad y ubicación activa revisados. La matriz funcional de la consolidación anterior se conserva con su alcance; no se afirma una nueva reevaluación integral de los 48 criterios.

No se modifican DA/DS o sus guías: la omisión está en el texto canónico de la Association del caso. La asociación sólo se materializará cuando una vista justificada lo necesite, reutilizando identidades; no se exige Use Case Diagram individual ni convertir todo CU ausente del XMI en trabajo obligatorio.
