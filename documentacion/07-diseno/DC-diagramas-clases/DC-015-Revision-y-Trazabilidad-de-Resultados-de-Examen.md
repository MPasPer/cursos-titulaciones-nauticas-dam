# DC-015 — Revisión y trazabilidad de Resultados de Examen

**Descripción:** Define RevisionResultadoExamen y sus contratos, relaciones y límites de interpretación.

**Entrega provisional para revisión del tutor — no definitiva.**

## Índice

1. [Alcance](#1-alcance)
2. [Referencias del diseño](#2-referencias-del-diseño)
3. [Clases y atributos](#3-clases-y-atributos)
4. [Asociaciones](#4-asociaciones)
5. [Contratos y restricciones](#5-contratos-y-restricciones)
6. [Descripción del diagrama](#6-descripción-del-diagrama)
7. [Alcance de verificación](#7-alcance-de-verificación)

| Campo | Valor |
|---|---|
| Identificador | DC-015 |
| Versión | 1.3 |
| Estado | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-09-14 |
| Última revisión | 2026-11-19 |

## 1. Alcance

1 clases propias, 25 atributos y 4 asociaciones en el alcance de esta ficha. Las clases referenciadas mantienen su identidad y sus perfiles responsables. La definición documental distingue las condiciones funcionales de su implementación técnica.

## 2. Referencias del diseño

DOM-003 y DOM-004; CU-017, CU-018 y DA-017; PRC-006; RF-EVA-007/008 y RN-EVA-011/012/013; DC-012 y DC-014. Las referencias identifican dependencias del diseño; no implican que todas sus fichas formen parte de esta entrega.

## 3. Clases y atributos

### 3.1. RevisionResultadoExamen

**Paquete propietario:** Evaluacion.

> Representa una actuación funcional y trazable mediante la que se revisa, alega, corrige, rectifica o reinterpreta un Resultado o dato evaluativo de Examen ya producido cuando dicha actuación necesita identidad propia. Pertenece exactamente a una AlumnoActaConvocatoria y puede afectar, según corresponda, al Resultado general de dicha participación, a un AlumnoExamenModulo o a un AlumnoExamenMateria, sin constituir por sí misma una nueva participación, un nuevo intento, un Resultado ni Auditoria.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| referencia_actuacion | string | 0..1 | — | — |
| contexto_actuacion | string | 1 | — | — |
| dato_afectado | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| organo_responsable | string | 0..1 | — | — |
| motivo | string | 0..1 | — | — |
| dato_previo | string | 1 | — | — |
| dato_propuesto | string | 0..1 | — | — |
| dato_posterior | string | 0..1 | — | — |
| fundamento_decision | string | 0..1 | — | — |
| modifica_dato | boolean | 0..1 | — | — |
| contexto_efectos | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| limites_efectos | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_revision | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

#### 1. id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### 2. referencia_actuacion

> Referencia administrativa o funcional de la actuación cuando exista, según su fuente. No sustituye la identidad interna ni impone un número oficial universal. Una misma resolución puede sustentar varias actuaciones individuales sin convertirlas en una sola.

#### 3. contexto_actuacion

> Naturaleza, finalidad y alcance de esta actuación individual sobre información evaluativa ya producida en la participación identificada. Distingue solicitud, revisión, decisión y efectos efectivamente conocidos sin presuponer que la actuación esté resuelta, cambie una valoración o cree una evaluación nueva.

#### 4. dato_afectado

> Identificación suficiente del ámbito y datos evaluativos concretos a los que se refiere la actuación, dentro de la participación: Resultado general, módulo o materia según las relaciones conservadas. Puede comprender varios datos del mismo objetivo individual; no mezcla objetivos distintos o alumnos en una revisión ni deduce ámbito general de la mera ausencia de referencias.

#### 5. referencia_condiciones

> Referencia suficiente y recuperable a las condiciones, estructura y criterios aplicables al hecho revisado y a la actuación cuando corresponda, con fuente, ámbito y contexto temporal. No reconstruye el pasado desde los criterios actuales ni autoriza cambiar condiciones oficiales.

#### 6. referencia_fuente

> Procedencia suficiente y resoluble de la actuación y de los datos conservados, mediante referencia a resolución, comunicación, Documento o evidencia pertinente. Su alcance debe poder verificarse; una cadena o Enlace no prueba autenticidad, competencia o suficiencia ni permite modificar la fuente externa.

#### 7. organo_responsable

> Órgano, responsable o procedencia concreta de la decisión o actuación cuando corresponda, distinguidos de quien registra la información en el sistema. No se sustituye por una etiqueta genérica ni se presume competencia por el nombre; la atribución exigible debe quedar suficientemente determinada en la fuente y contexto.

#### 8. motivo

> Razón, pretensión o fundamento particular conocido de la actuación, con su procedencia. Debe conservarse cuando resulte exigible para interpretar el hecho; no se inventa una motivación oficial ausente ni se transforma la mera discrepancia interna en una resolución favorable.

#### 9. dato_previo

> Representación suficiente del dato evaluativo anterior sobre el que recae la actuación, o referencia inequívoca a su versión o instantánea recuperable, con significado, unidad y contexto pertinentes. No basta apuntar al valor mutable actual del Resultado ni inventar un antecedente desconocido. Su conservación debe permitir reconstruir lo que se revisó.

#### 10. dato_propuesto

> Cambio o valoración solicitados o propuestos cuando consten, con alcance y procedencia. Propuesta distinta de decisión y de dato válido posterior; no modifica el Resultado ni se copia automáticamente a dato_posterior.

#### 11. dato_posterior

> Dato evaluativo válido posterior determinado por la actuación cuando se conozca, mediante representación suficiente o referencia a versión o instantánea recuperable con contexto. Puede confirmar el dato previo sin cambiarlo. Ausencia significa no determinado en esta actuación, no anulación, cero o valor favorable; no sustituye la propuesta por una decisión inexistente.

#### 12. fundamento_decision

> Conclusión y fundamento conocidos de la actuación, con fuente, alcance y límites pertinentes. Necesario en contenido suficiente cuando se determine un dato posterior o se afirme confirmación o modificación; no equivale a autorización interna para aplicar efectos ni a una resolución emitida por el sistema.

#### 13. modifica_dato

> Hecho determinado de que la actuación modifica el dato evaluativo previo: true cuando el cambio está sustentado, false cuando consta su confirmación sin cambio y ausencia cuando no se ha determinado. Sin valor inicial; no se deduce de que exista revisión, propuesta, un Tipo seleccionado o una Fecha transcurrida.

#### 14. contexto_efectos

> Alcance y aplicación conocidos de los efectos de la actuación, distinguiendo decisión, efecto previsto y aplicación efectiva, con Fechas y referencias suficientes cuando correspondan. No presume aplicación inmediata o retroactividad universal, recalcula hechos anteriores o acredita por una cadena la ejecución del cambio.

#### 15. fundamento_registro

> Fundamento suficiente para conservar esta actuación individual y su relación con el dato previo y la participación identificada. El registro interno no emite una resolución oficial ni permite sobrescribir antecedentes; una repetición equivalente no crea automáticamente otra revisión.

#### 16. limites_conservacion

> Alcance y límites conocidos de la información y evolución conservadas. No sustituye el dato previo esencial, justifica pérdida de antecedentes o acredita que una referencia mutable conserve versiones recuperables.

#### 17. limites_efectos

> Reservas o límites conocidos de utilización académica del dato resultante y del efecto de la actuación. Una revisión favorable no satisface automáticamente otros requisitos, reconoce el antecedente en otra convocatoria u otorga el Titulo.

#### 18. incidencias

> Insuficiencias, contradicciones o dificultades pertinentes para interpretar la actuación, fuente, datos previos o posteriores y sus efectos. No las resuelve fabricando una valoración ni autoriza aplicar un conjunto incoherente.

#### 19. fechas_revision

> Colección derivada de Fechas cuyo elemento asociado es esta actuación. Uso inicial 222800: Fecha de revisión, presentación de alegación, resolución de la actuación, aplicación de efecto y finalización de la actuación, cuando correspondan. Cada Fecha conserva Tipo, fuente, precisión y contexto; no una Fecha obligatoria por opción, secuencia universal o sustituto de created_at y updated_at.

#### 20. enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### 21. observaciones

> Información complementaria pertinente de la actuación individual. No sustituye ámbito, datos previos o posteriores, fuente, motivo exigible, fundamento de decisión o conservación de la evolución.

#### 22. activo

> Disponibilidad operativa de la actuación, inicialmente verdadera. Desactivar no revoca una decisión, restaura un dato anterior, altera el Resultado, borra la revisión o elimina referencias e histórico.

#### 23. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### 24. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### 25. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


## 4. Asociaciones

Los roles y multiplicidades se indican junto a la clase del extremo.

### 4.1. revisionParticipacion

**Nombre de asociación:** `revisionParticipacion`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActaConvocatoria | participacion | 1 |
| RevisionResultadoExamen | revisiones_resultado | 0..* |

**Descripción:**

> Relaciona cada actuación de revisión o rectificación con la participación de Examen a la que pertenece. Cada RevisionResultadoExamen corresponde exactamente a una AlumnoActaConvocatoria y una AlumnoActaConvocatoria puede conservar cero o múltiples actuaciones de revisión, manteniendo la evolución funcional sin convertir cada revisión en una nueva participación.


### 4.2. revisionModulo

**Nombre de asociación:** `revisionModulo`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoExamenModulo | modulo_afectado | 0..1 |
| RevisionResultadoExamen | revisiones_resultado | 0..* |

**Descripción:**

> Relaciona opcionalmente una actuación de revisión con el Resultado parcial de módulo afectado. Una RevisionResultadoExamen puede afectar a cero o un AlumnoExamenModulo y un mismo AlumnoExamenModulo puede disponer de cero o múltiples revisiones a lo largo de su evolución. Cuando exista la relación, el Resultado de módulo afectado deberá pertenecer a la misma AlumnoActaConvocatoria que contextualiza la revisión.


### 4.3. revisionMateria

**Nombre de asociación:** `revisionMateria`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoExamenMateria | materia_afectada | 0..1 |
| RevisionResultadoExamen | revisiones_resultado | 0..* |

**Descripción:**

> Relaciona opcionalmente una actuación de revisión con el Resultado detallado de materia afectado. Una RevisionResultadoExamen puede afectar a cero o un AlumnoExamenMateria y un mismo AlumnoExamenMateria puede disponer de cero o múltiples revisiones a lo largo de su evolución. Cuando exista la relación, el Resultado de materia afectado deberá pertenecer a la misma AlumnoActaConvocatoria que contextualiza la revisión.


### 4.4. tipoRevision

**Nombre de asociación:** `tipoRevision`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| RevisionResultadoExamen | revisiones_resultado_por_tipo | 0..* |
| Tipo | tipo_revision | 0..1 |

**Descripción:**

> Clasifica opcionalmente la naturaleza de la actuación mediante el uso 230900 — Tipos de actuación sobre Resultados de Examen: revisión, alegación, corrección administrativa, anulación de pregunta u otra rectificación como opciones iniciales ampliables. La selección necesita contexto y fuente, sin valor inicial, profundidad fija o transición automática. Una etiqueta no acredita decisión favorable, competencia, modificación, aplicación de efectos o nueva evaluación.


## 5. Contratos y restricciones

1. RevisionResultadoExamen conserva identidad propia en Evaluacion y cuatro asociaciones, incluida su clasificación opcional hacia Tipo; no clases generales Resultado, Examen, IntentoExamen, Órgano o ResolucionComun por analogía.
2. Cada actuación pertenece exactamente a una AlumnoActaConvocatoria. Modulo_afectado y materia_afectada son 0..1, pero como máximo uno de ambos se informa por actuación. La unidad revisada debe pertenecer a la misma participación. Ninguna referencia parcial sólo es válida si dato_afectado determina suficientemente el ámbito general y el antecedente real; no basta que falten referencias.
3. Una actuación puede afectar a varios datos del mismo objetivo individual cuando el contexto lo requiera; no fusiona varios alumnos, participaciones, módulo y materia como objetivos distintos. Una resolución común puede sustentar varias revisiones individuales, conservando su misma fuente sin nueva clase común no justificada.
4. Existe un dato evaluativo previo identificable; la revisión no registra por primera vez otro módulo o materia ni crea una nueva participación. CU-017 mantiene el registro inicial por hecho/ámbito; otro hecho válido en otra convocatoria conserva su contexto. No se llama revisión a completar una valoración inexistente para eludir condiciones de alta.
5. Contexto_actuacion, dato_afectado, referencia_condiciones, referencia_fuente, dato_previo y fundamento_registro son obligatorios en contenido suficiente y no blanco. Pueden utilizar referencias recuperables cuando proceda, pero no cadenas opacas o etiquetas de desconocimiento para eludir información esencial. Datos parciales conocidos se distinguen de suficiencia para decidir.
6. Dato_previo representa lo que realmente se revisa, incluidos valor, significado, escala, recuentos o fuente pertinentes, o referencia estable a una versión recuperable. No equivale a consultar la fila actual mutable. El dato válido posterior debe ser reconstruible con contexto equivalente, sin exigir siempre calificación numérica o Resultado favorable.
7. Dato_propuesto no es dato_posterior. Una alegación puede registrar una pretensión todavía no decidida, y una revisión puede confirmar sin modificar. Dato_posterior y fundamento_decision sólo se informan con sustento suficiente; ausencia de dato posterior no prueba confirmación, rechazo, anulación o no apto.
8. Modifica_dato es Boolean opcional sin inicial: true cambio sustentado, false confirmación conocida sin cambio, ausencia no determinado. Una conclusión conocida exige fundamento_decision y dato_posterior suficientes, incluso si éste confirma el previo. No máquina de estados o decisión inferida por Tipo, Fecha, propuesta o disponibilidad.
9. Tipo_revision clasifica opcionalmente naturaleza, no Estado de tramitación, Resultado, permiso o competencia. 230900 admite repertorio inicial ampliable sin selección automática. Una misma actuación puede tener matices: contexto_actuacion conserva los necesarios sin forzar varias filas por cada etiqueta o una clasificación arbitraria.
10. Organo_responsable conserva atribución oficial o procedencia concreta cuando corresponda; no se presume que el Gestor registrador sea el órgano decisor. Referencia_fuente y contexto deben determinar la atribución suficiente. Motivo se conserva cuando se conoce o exige, sin inventar una motivación oficial; falta de fundamento esencial impide afirmar efectos válidos.
11. La decisión, su efecto previsto y aplicación real permanecen diferenciados en contexto_efectos y Fechas. No se impone eficacia inmediata, retroactividad universal o facultad de modificar condiciones oficiales. Registrar la actuación no ejecuta aplicación, reevalúa todas las unidades o confirma automáticamente coherencia general.
12. Revisiones sucesivas conservan el dato previo y posterior correspondiente a cada actuación y el encadenamiento funcional suficiente. Evitar duplicado equivalente por identidad, fuente, participación, ámbito y contexto; no UK universal por número de resolución, Tipo o Fecha. Una referencia documental común no identifica una actuación individual.
13. La evolución recuperable de valores, condiciones y decisiones deberá concretarse y verificarse antes de escrituras o uso real, incluida concurrencia y aplicación coherente cuando puedan alterar el antecedente usado. Este UML no elige tablas de versiones ni declara que strings, updated_at o Auditoria implementan versionado o una transacción.
14. El Resultado general tiene representación construida mediante AlumnoExamenGeneral en DC-012 §3.3. Si la actuación tiene ámbito general, dato_afectado, dato_previo y contexto deben identificar suficientemente ese hecho real de la misma AlumnoActaConvocatoria y su antecedente recuperable; modulo_afectado y materia_afectada permanecen ausentes. Su ausencia por sí sola no acredita el objetivo general. No se añade otra asociación ni se duplica el general: la revisión conserva la evolución del mismo hecho. Una valoración general inexistente no se fabrica para registrar una revisión. La decisión y su aplicación efectiva siguen diferenciadas; conservación histórica, concurrencia y aplicación verificable mantienen su realización pendiente antes de operaciones reales.
15. Fechas y Enlaces se consultan como colecciones derivadas por mecanismos transversales. 2228000005 y 2228000010–0013 distinguen revisión, alegación, resolución, aplicación y finalización. No una Fecha por cada opción obligatoria, unicidad universal por Tipo o orden temporal supuesto entre contextos distintos. No duplicación de Fecha de examen o timestamps.
16. Documento externo, Normativa, Acreditacion, Reconocimiento y Auditoria mantienen sus responsabilidades. Enlaces localizan evidencia sin probar autenticidad o suficiencia. No modificar documentos externos ni actuar por un cambio de contenido con el mismo enlace por ese solo hecho. Auditoria sólo consultable por Administrador del Sistema y no sustituye el histórico funcional.
17. Activo=true expresa disponibilidad. Desactivar no revoca decisión, restaura dato, anula Resultado, informa deleted_at o borra dependientes. Corregir información de la actuación conserva su evolución relevante; no reescribir como si siempre hubiese sido correcta ni cambiar el dato previo para ocultar una discrepancia.

### 5.1. Cobertura funcional de revisión y efectos

**Contraste documental — 2026-11-15.** CU-018 — Registrar una revisión de Resultado de Examen y DA-017, ambos 1.0 Consolidados, ya definen el registro de una actuación acreditada y su efecto. No corresponde crear otro caso equivalente ni considerar abierto todo el recorrido de revisión por faltar su realización técnica.

| Responsabilidad | Cobertura vigente y límite |
|---|---|
| Primer registro de un hecho general, módulo o materia | CU-017 §§2/4 y excepción E4: el alta inicial no sustituye un dato previo válido. |
| Registro de una revisión acreditada | CU-018 §§1–4 y DA-017: Gestor autorizado aporta actuación, procedencia y efecto sobre antecedente existente. La autoridad decisora puede ser fuente sin actuar directamente en el Sistema. |
| Confirmación o rectificación | CU-018 alternativas A1/A2 y flujo 6–9; DA-017 prepara ambos recorridos y conserva su evolución. No se inventa un cambio cuando existe confirmación. |
| Aplicación del efecto en ese registro | CU-018 §§2/4/6/7 exige efecto acreditado, coherente y reconstruible; DA-017 N11–N20 lo comprende en el recorrido de conservación. No supone aplicación automática por crear RevisionResultadoExamen, seleccionar Tipo o recibir tarde una resolución. |
| Sucesión, duplicado o discrepancia | CU-018 A4/A5 y E4/E5: actuación idéntica no se duplica; discrepancia no sobrescribe; recepción tardía no decide vigencia. |
| Alegación pendiente y decisión académica | Expresamente fuera de CU-018 §2. La capacidad conceptual de conservar una actuación sin conclusión en DC-015 no constituye un procedimiento de solicitud, tramitación o resolución. Requerirá necesidad, fuentes y competencia propias antes de ampliar o crear un caso; no se selecciona ahora ese objetivo. |
| Corrección de la propia revisión o aplicación diferida autónoma | No se absorben como otra alta inicial. Si fueran necesarias, delimitar identidad, transición autorizada y efectos antes de operarlas; no inferir un nuevo CU por la sola posibilidad estructural. |

**Comprobaciones de coherencia:** una revisión general usa el hecho real AlumnoExamenGeneral de la misma participación; la confirmación conserva el dato previo; una rectificación necesita dato posterior sustentado; una revisión tardía conserva la secuencia acreditada; una propuesta sin decisión no satisface el éxito de CU-018. Registro de resolución, competencia para decidir y ejecución técnica de efectos son responsabilidades distintas. La revisión documental no acredita datos, código, versionado, concurrencia o integración implementados.

## 6. Descripción del diagrama

> Vista detallada de RevisionResultadoExamen como actuación individual trazable perteneciente a una participación en convocatoria, con objetivo general, de módulo o de materia determinado y exclusivo. Conserva contexto, fuente, condiciones, dato previo, propuesta y dato posterior cuando correspondan, fundamento de decisión, efectos conocidos, Fechas y soporte documental. Mantiene separadas revisión, Resultado, nueva participación, reconocimiento posterior y Auditoria, sin ejecutar una modificación por seleccionar un Tipo o desactivar la actuación.

## 7. Alcance de verificación

Contraste con `cursos.xmi` del 19 de noviembre de 2026: 1 clases, 25 atributos propios y 4 asociaciones del alcance. Coinciden los nombres, tipos, multiplicidades y descripciones de los atributos; las asociaciones conservan roles, multiplicidades y descripciones, y se documentan con sus nombres actuales. Las propiedades UML del perfil se leen de la exportación contrastada. No se ha modificado el modelo durante esta revisión.

La consolidación corresponde al diseño documentado. No acredita generación correcta del ERD, tablas creadas, persistencia histórica, validadores ejecutados o pruebas funcionales. Los JPG mantienen su comprobación visual independiente.
