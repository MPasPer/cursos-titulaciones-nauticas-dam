# DC-014 — Resultados parciales y procedencia de Examen

**Descripción:** Define AlumnoExamenModulo, AlumnoExamenMateria y sus contratos, relaciones y límites de interpretación.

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
| Identificador | DC-014 |
| Versión | 1.2 |
| Estado | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-09-14 |
| Última revisión | 2026-11-19 |

## 1. Alcance

2 clases propias, 45 atributos y 8 asociaciones en el alcance de esta ficha. Las clases referenciadas mantienen su identidad y sus perfiles responsables. La definición documental distingue las condiciones funcionales de su implementación técnica.

## 2. Referencias del diseño

DOM-003 y DOM-004; CU-017 y PRC-006; RF-EVA-003/007/008/009 y RN-EVA-011–015; DC-003, DC-004, DC-012, DC-013 y DC-015. Las referencias identifican dependencias del diseño; no implican que todas sus fichas formen parte de esta entrega.

## 3. Clases y atributos

### 3.1. AlumnoExamenModulo

**Paquete propietario:** Evaluacion.

> Representa la situación o Resultado de un AlumnoActa respecto de un TituloExamenModulo aplicable. Permite conservar Resultados parciales cuando la estructura de evaluación admite superación independiente por módulos y, cuando el Resultado procede de una participación oficial, identifica la AlumnoActaConvocatoria de origen sin confundirse con la definición del módulo, con la participación ni con el Resultado general del Examen.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_evaluacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| puntuacion | decimal | 0..1 | — | — |
| escala_puntuacion | string | 0..1 | — | — |
| criterio_evaluacion | string | 0..1 | — | — |
| fundamento_resultado | string | 0..1 | — | — |
| condiciones_conservacion | string | 0..1 | — | — |
| fundamento_conservacion | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| limites_efectos | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_resultado | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

#### 1. id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### 2. contexto_evaluacion

> Hecho y ámbito evaluativo conservados para este AlumnoActa y esta unidad concreta, con naturaleza del origen, participación cuando corresponda y nivel de detalle necesario. Distingue evaluación realizada, seguimiento aún sin valoración y antecedentes admitidos; no inventa presentación, calificación o convocatoria para completar información desconocida.

#### 3. referencia_condiciones

> Referencia suficiente y recuperable a la estructura y condiciones de evaluación aplicables al hecho: versión o contexto temporal, Titulo, ámbito y criterios pertinentes. No reconstruye el pasado usando sólo los criterios actuales ni permite usar una unidad ajena al Examen aplicable.

#### 4. referencia_fuente

> Procedencia suficiente y resoluble del hecho y de la información evaluativa conservada, con referencia al Documento, publicación o evidencia pertinente y sus límites. No impone URL o fichero universales ni acredita autenticidad por guardar una cadena; una fuente esencial insuficiente impide registrar una valoración como acreditada.

#### 5. puntuacion

> Puntuación conocida de esta unidad y hecho evaluativo, cuando la escala aplicable la utilice. Su valor se interpreta con escala, criterio y fuente suficientes; ausencia no cero ni suspenso. No se copia del Resultado general o de otra convocatoria y no determina por sí sola un Resultado sin regla aplicable.

#### 6. escala_puntuacion

> Escala, unidad, rango y significado de la puntuación conservada según la fuente y condiciones aplicables. Debe quedar suficientemente determinada cuando exista puntuación, directamente o mediante referencia recuperable; no escala universal, máximo supuesto o redondeo implícito.

#### 7. criterio_evaluacion

> Criterio concreto necesario para interpretar puntuación, recuentos y valoración en el contexto conservado, incluidos límites o ponderaciones cuando correspondan. No configura desde aquí la definición de la unidad ni aplica retroactivamente criterios actuales.

#### 8. fundamento_resultado

> Fuente, significado y justificación de la valoración seleccionada o de su carácter provisional cuando corresponda. Obligatorio en contenido suficiente cuando se informe resultado; una discrepancia no se resuelve escogiendo automáticamente la valoración más favorable ni ocultando el antecedente.

#### 9. condiciones_conservacion

> Regla y alcance de conservación de un aprobado parcial cuando proceda: antecedente y participación de origen, estructura, Administración o ámbito, periodo o número de convocatorias y demás condiciones pertinentes. No duración universal ni validez indefinida por ausencia de caducidad; la regla puede depender de condiciones distintas de una Fecha.

#### 10. fundamento_conservacion

> Determinación sustentada sobre la conservación del antecedente en un contexto expresamente identificado, con fuente, momento, condiciones y límites conocidos. No indicador universal de validez ni reconocimiento efectivo en otra convocatoria. Si cambia la determinación se conserva su evolución recuperable.

#### 11. fundamento_registro

> Fundamento y procedencia suficientes del alta de este hecho evaluativo o seguimiento individual, con finalidad y alcance de la actuación. La repetición del mismo hecho no crea otro registro; una rectificación de una valoración ya conservada sigue su actuación trazable y no se disfraza de nueva evaluación.

#### 12. limites_conservacion

> Alcance y límites conocidos de la información y del histórico conservados. No sustituye datos esenciales exigibles, acredita completitud o autoriza perder antecedentes cuando cambian la valoración o sus condiciones.

#### 13. limites_efectos

> Límites conocidos de utilización académica del antecedente: nivel evaluativo, contexto de aplicación y reservas pertinentes. Conservar un Resultado no satisface automáticamente un requisito posterior, la situación académica global o la obtención del Titulo.

#### 14. incidencias

> Hechos, insuficiencias o discrepancias relevantes para interpretar esta evaluación, su procedencia o coherencia entre niveles. No convierte datos contradictorios en un conjunto válido, altera fuentes externas o activa por sí sola una revisión.

#### 15. fechas_resultado

> Colección derivada de Fechas cuyo elemento asociado es este registro evaluativo. Uso inicial 222800, restringido al nivel correspondiente: examen, aprobación, caducidad del aprobado, publicación de Resultado y determinación de conservación. Cada Fecha conserva Tipo, fuente, precisión y contexto; no una Fecha obligatoria por opción, caducidad universal, Fecha de inscripción o sustituto de los timestamps. La revisión conserva sus Fechas en su actuación responsable.

#### 16. enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### 17. observaciones

> Información complementaria pertinente sobre esta unidad y hecho individual. No sustituye la fuente, las condiciones, la valoración o su fundamento ni contiene por sí sola el histórico de revisiones.

#### 18. activo

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no suspende ni anula la valoración, extingue la validez de un aprobado, reconoce un antecedente en otra convocatoria o elimina el registro y sus referencias.

#### 19. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### 20. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### 21. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


### 3.2. AlumnoExamenMateria

**Paquete propietario:** Evaluacion.

> Representa la situación o Resultado de un AlumnoActa respecto de una TituloExamenMateria concreta cuando resulta necesario mantener seguimiento a nivel de materia. Cuando el Resultado procede de una participación oficial identifica la AlumnoActaConvocatoria de origen, manteniéndose diferenciada de la definición de la materia, de AlumnoExamenModulo, de la participación y del Resultado general del Examen.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_evaluacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| puntuacion | decimal | 0..1 | — | — |
| escala_puntuacion | string | 0..1 | — | — |
| criterio_evaluacion | string | 0..1 | — | — |
| numero_aciertos | int | 0..1 | — | — |
| numero_fallos | int | 0..1 | — | — |
| numero_blancos | int | 0..1 | — | — |
| fundamento_resultado | string | 0..1 | — | — |
| condiciones_conservacion | string | 0..1 | — | — |
| fundamento_conservacion | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| limites_efectos | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_resultado | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

#### 1. id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### 2. contexto_evaluacion

> Hecho y ámbito evaluativo conservados para este AlumnoActa y esta unidad concreta, con naturaleza del origen, participación cuando corresponda y nivel de detalle necesario. Distingue evaluación realizada, seguimiento aún sin valoración y antecedentes admitidos; no inventa presentación, calificación o convocatoria para completar información desconocida.

#### 3. referencia_condiciones

> Referencia suficiente y recuperable a la estructura y condiciones de evaluación aplicables al hecho: versión o contexto temporal, Titulo, ámbito y criterios pertinentes. No reconstruye el pasado usando sólo los criterios actuales ni permite usar una unidad ajena al Examen aplicable.

#### 4. referencia_fuente

> Procedencia suficiente y resoluble del hecho y de la información evaluativa conservada, con referencia al Documento, publicación o evidencia pertinente y sus límites. No impone URL o fichero universales ni acredita autenticidad por guardar una cadena; una fuente esencial insuficiente impide registrar una valoración como acreditada.

#### 5. puntuacion

> Puntuación conocida de esta unidad y hecho evaluativo, cuando la escala aplicable la utilice. Su valor se interpreta con escala, criterio y fuente suficientes; ausencia no cero ni suspenso. No se copia del Resultado general o de otra convocatoria y no determina por sí sola un Resultado sin regla aplicable.

#### 6. escala_puntuacion

> Escala, unidad, rango y significado de la puntuación conservada según la fuente y condiciones aplicables. Debe quedar suficientemente determinada cuando exista puntuación, directamente o mediante referencia recuperable; no escala universal, máximo supuesto o redondeo implícito.

#### 7. criterio_evaluacion

> Criterio concreto necesario para interpretar puntuación, recuentos y valoración en el contexto conservado, incluidos límites o ponderaciones cuando correspondan. No configura desde aquí la definición de la unidad ni aplica retroactivamente criterios actuales.

#### 8. numero_aciertos

> Número de respuestas correctas conocido para esta materia y hecho evaluativo. Entero no negativo cuando conste; ausencia no cero. Se interpreta con fuente, modelo de preguntas y criterio aplicables, sin deducirlo de la puntuación.

#### 9. numero_fallos

> Número de respuestas incorrectas conocido para esta materia y hecho evaluativo. Entero no negativo cuando conste; ausencia no cero. No implica una penalización universal ni sustituye el Resultado académico.

#### 10. numero_blancos

> Número de respuestas en blanco conocido para esta materia y hecho evaluativo. Entero no negativo cuando conste; ausencia no cero. El total sólo puede calcularse si están determinados los recuentos necesarios y se conoce el universo compatible de preguntas.

#### 11. fundamento_resultado

> Fuente, significado y justificación de la valoración seleccionada o de su carácter provisional cuando corresponda. Obligatorio en contenido suficiente cuando se informe resultado; una discrepancia no se resuelve escogiendo automáticamente la valoración más favorable ni ocultando el antecedente.

#### 12. condiciones_conservacion

> Regla y alcance de conservación de un aprobado parcial cuando proceda: antecedente y participación de origen, estructura, Administración o ámbito, periodo o número de convocatorias y demás condiciones pertinentes. No duración universal ni validez indefinida por ausencia de caducidad; la regla puede depender de condiciones distintas de una Fecha.

#### 13. fundamento_conservacion

> Determinación sustentada sobre la conservación del antecedente en un contexto expresamente identificado, con fuente, momento, condiciones y límites conocidos. No indicador universal de validez ni reconocimiento efectivo en otra convocatoria. Si cambia la determinación se conserva su evolución recuperable.

#### 14. fundamento_registro

> Fundamento y procedencia suficientes del alta de este hecho evaluativo o seguimiento individual, con finalidad y alcance de la actuación. La repetición del mismo hecho no crea otro registro; una rectificación de una valoración ya conservada sigue su actuación trazable y no se disfraza de nueva evaluación.

#### 15. limites_conservacion

> Alcance y límites conocidos de la información y del histórico conservados. No sustituye datos esenciales exigibles, acredita completitud o autoriza perder antecedentes cuando cambian la valoración o sus condiciones.

#### 16. limites_efectos

> Límites conocidos de utilización académica del antecedente: nivel evaluativo, contexto de aplicación y reservas pertinentes. Conservar un Resultado no satisface automáticamente un requisito posterior, la situación académica global o la obtención del Titulo.

#### 17. incidencias

> Hechos, insuficiencias o discrepancias relevantes para interpretar esta evaluación, su procedencia o coherencia entre niveles. No convierte datos contradictorios en un conjunto válido, altera fuentes externas o activa por sí sola una revisión.

#### 18. fechas_resultado

> Colección derivada de Fechas cuyo elemento asociado es este registro evaluativo. Uso inicial 222800, restringido al nivel correspondiente: examen, aprobación, caducidad del aprobado, publicación de Resultado y determinación de conservación. Cada Fecha conserva Tipo, fuente, precisión y contexto; no una Fecha obligatoria por opción, caducidad universal, Fecha de inscripción o sustituto de los timestamps. La revisión conserva sus Fechas en su actuación responsable.

#### 19. enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### 20. observaciones

> Información complementaria pertinente sobre esta unidad y hecho individual. No sustituye la fuente, las condiciones, la valoración o su fundamento ni contiene por sí sola el histórico de revisiones.

#### 21. activo

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no suspende ni anula la valoración, extingue la validez de un aprobado, reconoce un antecedente en otra convocatoria o elimina el registro y sus referencias.

#### 22. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### 23. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### 24. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


## 4. Asociaciones

Los roles y multiplicidades se indican junto a la clase del extremo.

### 4.1. resultadosModulo

**Nombre de asociación:** `resultadosModulo`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActa | alumno_acta | 1 |
| AlumnoExamenModulo | resultados_modulo | 0..* |

**Descripción:**

> Relaciona cada Resultado parcial por módulo con el AlumnoActa al que pertenece. Cada AlumnoExamenModulo corresponde exactamente a un AlumnoActa y un AlumnoActa puede disponer de cero o múltiples Resultados de módulo a lo largo de su trayectoria académica.


### 4.2. resultadosMateria

**Nombre de asociación:** `resultadosMateria`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActa | alumno_acta | 1 |
| AlumnoExamenMateria | resultados_materia | 0..* |

**Descripción:**

> Relaciona cada Resultado detallado por materia con el AlumnoActa al que pertenece. Cada AlumnoExamenMateria corresponde exactamente a un AlumnoActa y un AlumnoActa puede disponer de cero o múltiples Resultados de materia cuando el nivel de detalle resulte necesario.


### 4.3. origenResultadoModulo

**Nombre de asociación:** `origenResultadoModulo`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActaConvocatoria | participacion_origen | 0..1 |
| AlumnoExamenModulo | resultados_modulo | 0..* |

**Descripción:**

> Relaciona un Resultado parcial por módulo con la participación oficial en la que se obtuvo cuando corresponda. Un AlumnoExamenModulo puede no disponer de AlumnoActaConvocatoria de origen en el modelo general o disponer como máximo de una; cuando representa un Resultado producido en Examen oficial dicha relación es obligatoria. Una AlumnoActaConvocatoria puede originar cero o múltiples Resultados de módulo y el AlumnoActa de ambos contextos debe coincidir.
>
> Restricción funcional: cuando represente Resultado oficial, la multiplicidad efectiva desde AlumnoExamenModulo hacia AlumnoActaConvocatoria será exactamente 1.


### 4.4. origenResultadoMateria

**Nombre de asociación:** `origenResultadoMateria`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActaConvocatoria | participacion_origen | 0..1 |
| AlumnoExamenMateria | resultados_materia | 0..* |

**Descripción:**

> Relaciona un Resultado individual por materia con la participación oficial en la que se obtuvo cuando corresponda. Un AlumnoExamenMateria puede no disponer de AlumnoActaConvocatoria de origen en el modelo general o disponer como máximo de una; cuando representa un Resultado producido en Examen oficial dicha relación es obligatoria. Una AlumnoActaConvocatoria puede originar cero o múltiples Resultados de materia y el AlumnoActa de ambos contextos debe coincidir.
>
> Restricción funcional: cuando represente Resultado oficial, la multiplicidad efectiva desde AlumnoExamenMateria hacia AlumnoActaConvocatoria será exactamente 1.


### 4.5. moduloEvaluado

**Nombre de asociación:** `moduloEvaluado`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| TituloExamenModulo | modulo | 1 |
| AlumnoExamenModulo | resultados_individuales | 0..* |

**Descripción:**

> Relaciona un Resultado parcial por módulo con la unidad evaluable definida por TituloExamenModulo. Cada AlumnoExamenModulo corresponde exactamente a un TituloExamenModulo y un módulo puede disponer de cero o múltiples Resultados individuales.


### 4.6. materiaEvaluada

**Nombre de asociación:** `materiaEvaluada`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| TituloExamenMateria | materia | 1 |
| AlumnoExamenMateria | resultados_individuales | 0..* |

**Descripción:**

> Relaciona un Resultado individual por materia con la unidad evaluable definida por TituloExamenMateria. Cada AlumnoExamenMateria corresponde exactamente a una TituloExamenMateria y una materia puede disponer de cero o múltiples Resultados individuales.


### 4.7. resultado

**Nombre de asociación:** `resultado`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoExamenModulo | resultados_modulo_por_resultado | 0..* |
| Tipo | resultado | 0..1 |

**Descripción:**

> Relaciona opcionalmente el registro evaluativo con una valoración admisible del uso 200010 — Resultados de Examen. Selección inicial para este nivel: apto o no_apto cuando la fuente y escala los sustenten; pendiente sólo como valoración expresamente provisional, nunca por ausencia de datos. No presentado pertenece a participación y exento exige una actuación de exención o reconocimiento con alcance propio: no se seleccionan aquí para fabricar una evaluación. Sin valor inicial, equivalencia automática aprobado/apto o regla por profundidad del código. Conservar fundamento_resultado y condiciones suficientes; cambiar el Tipo no ejecuta una revisión trazable ni reconoce el antecedente en otra convocatoria.


### 4.8. resultado

**Nombre de asociación:** `resultado`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoExamenMateria | resultados_materia_por_resultado | 0..* |
| Tipo | resultado | 0..1 |

**Descripción:**

> Relaciona opcionalmente el registro evaluativo con una valoración admisible del uso 200010 — Resultados de Examen. Selección inicial para este nivel: apto o no_apto cuando la fuente y escala los sustenten; pendiente sólo como valoración expresamente provisional, nunca por ausencia de datos. No presentado pertenece a participación y exento exige una actuación de exención o reconocimiento con alcance propio: no se seleccionan aquí para fabricar una evaluación. Sin valor inicial, equivalencia automática aprobado/apto o regla por profundidad del código. Conservar fundamento_resultado y condiciones suficientes; cambiar el Tipo no ejecuta una revisión trazable ni reconoce el antecedente en otra convocatoria.


## 5. Contratos y restricciones

1. El perfil comprende dos clases concretas de Evaluacion y ocho asociaciones. No nuevas copias, generalizaciones, agregación o composición. El paquete y las clases referenciadas conservan Documentation; las clases propias conservan la ya consolidada.
2. Cada registro pertenece a exactamente un AlumnoActa y una unidad evaluable aplicable. La procedencia general hacia AlumnoActaConvocatoria permanece 0..1, pero todo Resultado producido en Examen oficial exige exactamente una participación de origen del mismo AlumnoActa, Titulo y ámbito evaluativo compatible.
3. Dentro de una participación no hay más de un registro para la misma unidad salvo necesidad funcional futura justificada. Otra convocatoria conserva un registro distinto. No UK universal alumno–unidad que suprima participaciones sucesivas, contador numero_intento como identidad ni nueva clase IntentoExamen.
4. El alta inicial se determina por hecho y ámbito, conforme a CU-017. Registrar otra unidad evaluada es válido; repetir el mismo hecho se trata como duplicado. Rectificar una valoración existente conserva el antecedente y su evolución mediante la actuación responsable; no cambia de convocatoria ni fabrica una evaluación nueva.
5. Sólo se registra el nivel de detalle necesario. Ausencia de materia, módulo, puntuación, recuento o valoración no significa pendiente, cero, no apto ni no presentado. Si coexisten niveles que deban guardar coherencia, se aplica la regla de evaluación vigente para ese hecho; no suma, promedio o aprobado universal.
6. Resultado utiliza opcionalmente Tipo 200010: apto/no_apto cuando los sustente la fuente; pendiente únicamente si se conserva explícitamente una valoración provisional. Ausencia se deja ausente. No_presentado y exento permanecen en el catálogo histórico, pero se excluyen de estos dos usos como calificaciones obtenidas; participación, exención y reconocimiento mantienen su propia responsabilidad.
7. El contexto puede conservar un seguimiento aún sin valoración cuando esté justificado; no se inventa Resultado oficial, presentación o evidencia. Los cuatro textos obligatorios de contexto_evaluacion, referencia_condiciones, referencia_fuente y fundamento_registro deben ser suficientes y no blancos, no etiquetas de desconocimiento para eludir información esencial.
8. Puntuación y recuentos son opcionales y no tienen inicial. La escala y los criterios deben ser interpretables cuando exista puntuación; no se traslada la antigua regla no negativa a toda escala sin fuente. Los recuentos sí son enteros no negativos. La suma sólo se contrasta con un universo de preguntas conocido y compatible: anuladas, exclusiones o recuentos parciales no se resuelven inventando blancos.
9. No se restaura asociación directa AlumnoExamenModulo–AlumnoExamenMateria. Su coherencia se comprueba a través de unidad, estructura, participación y condiciones aplicables. No se exige resultado de módulo para conservar el de materia ni se agrupan hechos de convocatorias diferentes para recalcular el pasado.
10. Conservar un aprobado requiere regla, ámbito y antecedentes suficientes; puede depender de fechas, convocatorias u otras condiciones. No Boolean aislado modulo_conservado, validez indefinida por falta de caducidad o aprobación inmutable por activo. La pérdida de efecto posterior conserva el Resultado original.
11. Conservación y reconocimiento posterior son hechos distintos (RN-EVA-014/015). Aplicar un antecedente a otra condición conserva su procedencia y actuación responsable; no copia el Resultado a la nueva participación, crea una nueva evaluación o declara automáticamente satisfecho un Requisito o el Titulo. DC-004 mantiene su detalle propio.
12. Fechas funcionales se consultan mediante la colección derivada y el mecanismo transversal Fecha/Tipo; Enlaces mediante la gestión documental. No FK, URL o fecha escalar duplicadas, relaciones polimórficas copiadas a cada clase ni unicidad universal por Tipo. No se fabrican periodos o fechas de todas las opciones.
13. Las dos asociaciones con RevisionResultadoExamen permanecen externas e intactas, incluida coincidencia de participación. DC-015 conserva la actuación detallada y su delimitación del objetivo general o parcial exclusivo (§3). No se afirma que un campo de texto, updated_at, Enlace o Auditoria conserve por sí mismo valores previos recuperables.
14. Antes de datos, escrituras o decisiones reales deben concretarse y verificarse identidad/equivalencia, validadores, selección contextual de Tipo, conservación recuperable de condiciones y evolución del Resultado y aplicación de conservación/reconocimiento. Este perfil UML no acredita código, carga de datos, autorización ejecutada, integración oficial o nueva regla legal.


## 6. Descripción del diagrama

> Vista detallada de los Resultados o seguimientos individuales por módulo y materia mediante AlumnoExamenModulo y AlumnoExamenMateria, vinculados a AlumnoActa y a su unidad evaluable. Mantiene procedencia obligatoria en AlumnoActaConvocatoria cuando el Resultado es oficial, fuente y condiciones históricas, puntuación y recuentos cuando procedan y conservación contextual del antecedente. Separa definición, participación, valoración, revisión y reconocimiento posterior; no exige desglose innecesario ni vincula directamente los dos niveles de Resultado.

## 7. Alcance de verificación

Contraste con `cursos.xmi` del 19 de noviembre de 2026: 2 clases, 45 atributos propios y 8 asociaciones del alcance. Coinciden los nombres, tipos, multiplicidades y descripciones de los atributos; las asociaciones conservan roles, multiplicidades y descripciones, y se documentan con sus nombres actuales. Las propiedades UML del perfil se leen de la exportación contrastada. No se ha modificado el modelo durante esta revisión.

La consolidación corresponde al diseño documentado. No acredita generación correcta del ERD, tablas creadas, persistencia histórica, validadores ejecutados o pruebas funcionales. Los JPG mantienen su comprobación visual independiente.
