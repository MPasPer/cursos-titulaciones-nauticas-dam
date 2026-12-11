# DC-013 — Estructura del Examen por Título

**Descripción:** Define TituloExamenModulo, TituloExamenMateria y sus contratos, relaciones y límites de interpretación.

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
| Identificador | DC-013 |
| Versión | 1.1 |
| Estado | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-09-14 |
| Última revisión | 2026-11-19 |

## 1. Alcance

2 clases propias, 46 atributos y 7 asociaciones en el alcance de esta ficha. Las clases referenciadas mantienen su identidad y sus perfiles responsables. La definición documental distingue las condiciones funcionales de su implementación técnica.

## 2. Referencias del diseño

DOM-003 y DOM-004; CU-019 y PRC-001; DC-005, DC-012, DC-014 y DC-018. Las referencias identifican dependencias del diseño; no implican que todas sus fichas formen parte de esta entrega.

## 3. Clases y atributos

### 3.1. TituloExamenModulo

**Paquete propietario:** Evaluacion.

> Representa un módulo evaluable definido dentro de la estructura de Examen correspondiente a un Titulo. Conserva identidad y responsabilidad propias para expresar una unidad evaluable cuya superación puede mantener significado independiente cuando las condiciones aplicables lo permitan, sin representar por sí mismo un Resultado individual ni obligar a que todos los Títulos utilicen estructura modular.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| numero_preguntas | int | 0..1 | — | — |
| maximo_fallos | int | 0..1 | — | — |
| minimo_aciertos | int | 0..1 | — | — |
| puntuacion_minima | decimal | 0..1 | — | — |
| escala_puntuacion | string | 0..1 | — | — |
| duracion_minutos | int | 0..1 | — | — |
| criterios_superacion | string | 1 | — | — |
| contexto_aplicacion | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| version_fuente | string | 0..1 | — | — |
| definido_por_materias | boolean | 0..1 | — | — |
| tiene_materias_independientes | boolean | 0..1 | — | — |
| condiciones_conservacion | string | 0..1 | — | — |
| orden | int | 1 | 0 | — |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| fechas_condiciones | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

**TituloExamenModulo.id — Descripción exacta:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**TituloExamenModulo.codigo — Descripción exacta:**

> Referencia funcional opcional de la unidad evaluable, única entre valores informados de su clase dentro del Titulo y contexto de definición aplicable tras la normalización acordada. No es una hoja de Tipo, ruta o Resultado individual y no se reutiliza para otra identidad. Unique de colección UML no configura una UK SQL.

**TituloExamenModulo.nombre — Descripción exacta:**

> Denominación de la unidad evaluable dentro de la estructura del Titulo. No se exige nombre único global y su coincidencia con una etiqueta de Tipo o contenido docente no fusiona identidades ni determina criterios de evaluación.

**TituloExamenModulo.descripcion — Descripción exacta:**

> Descripción del alcance de la unidad evaluable. No sustituye criterios, contexto, fuentes o conservación histórica y no acredita que exista una convocatoria o que un Alumno haya realizado o superado la prueba.

**TituloExamenModulo.numero_preguntas — Descripción exacta:**

> Número conocido de preguntas de esta unidad en el contexto definido. Entero positivo cuando se informa; ausencia no es cero ni ausencia de evaluación. No se obtiene automáticamente sumando componentes que puedan solaparse.

**TituloExamenModulo.maximo_fallos — Descripción exacta:**

> Número máximo de respuestas erróneas admitidas cuando ese criterio exista. Entero no negativo; cero es un límite explícito y ausencia es criterio no expresado aquí. No se deduce del mínimo de aciertos porque omisiones, penalizaciones y denominadores pueden tener distinto tratamiento.

**TituloExamenModulo.minimo_aciertos — Descripción exacta:**

> Número mínimo de respuestas correctas exigidas cuando ese criterio exista. Entero no negativo; ausencia no es cero. Se aplica con el conjunto de reglas y universo de preguntas identificados, sin deducir por sí solo aprobado o equivalencia con máximo de fallos.

**TituloExamenModulo.puntuacion_minima — Descripción exacta:**

> Umbral de puntuación cuando la fuente utilice una escala cuantitativa conocida. Se conserva con escala_puntuacion y criterios suficientes, sin escala universal supuesta. Cero puede ser un umbral informado; ausencia no es cero. No convierte aciertos, errores o valoración cualitativa en una puntuación por analogía.

**TituloExamenModulo.escala_puntuacion — Descripción exacta:**

> Referencia interpretable a la escala, rango, unidades, ponderación y reglas de puntuación aplicables cuando se utilice ese criterio. Debe ser suficiente si se informa puntuacion_minima; no es una fórmula ejecutable ni se presume escala de cero a diez o de cero a cien.

**TituloExamenModulo.duracion_minutos — Descripción exacta:**

> Duración definida para esta unidad, expresada en minutos enteros positivos cuando se informe. No es tiempo realizado, fecha de convocatoria o duración global obtenida por sumar unidades simultáneas. Si la fuente necesita otra precisión o reglas de distribución deberá revisarse el perfil antes de cargarla, sin redondeo silencioso.

**TituloExamenModulo.criterios_superacion — Descripción exacta:**

> Conjunto interpretable de criterios aplicables, identificando qué umbrales se combinan, qué universo evalúan, tratamiento de omisiones/penalizaciones y reglas de conjunto cuando correspondan. No admite blanco y no se ejecuta como código. Los escalares son parámetros opcionales de este conjunto, no pruebas independientes de aprobado; antes de automatizar deberá formalizarse y verificarse la regla completa.

**TituloExamenModulo.contexto_aplicacion — Descripción exacta:**

> Ámbito y contexto suficientes de la definición evaluativa y de su edición cuando proceda. Se coordina con Titulo, pertenencia a módulo, fuentes y Fechas funcionales. La disponibilidad del registro o una relación normativa no bastan para afirmar aplicabilidad; datos esenciales inciertos impiden usar una definición como válida.

**TituloExamenModulo.referencia_fuente — Descripción exacta:**

> Referencia trazable suficiente a la disposición, apartado o fundamento de la definición y sus criterios. No admite blanco; se coordina con Normativa y versión cuando proceda. No prueba por sí sola vigencia o aplicabilidad ni permite modificar la autoridad externa.

**TituloExamenModulo.version_fuente — Descripción exacta:**

> Edición o redacción de las fuentes utilizada cuando sea conocida o necesaria para interpretar la definición. No se deduce de updated_at ni sustituye conservar el contexto de criterios utilizado por Resultados anteriores.

**TituloExamenModulo.definido_por_materias — Descripción exacta:**

> Indica, cuando se conoce, que la definición del módulo se estructura mediante materias. True exige al menos una materia del mismo Titulo y contexto compatible para usar esa definición; false corresponde a un módulo sin ese desglose. Ausencia no es false y no permite dar por suficiente una estructura esencial aún indeterminada.

**TituloExamenModulo.tiene_materias_independientes — Descripción exacta:**

> Indica si las condiciones aplicables admiten evaluación con significado independiente por materias del módulo. No equivale a definido_por_materias ni se deduce de tener filas de materias. True requiere materias y criterios suficientes; false no borra materias. Ausencia no es false o autorización para conservar aprobados parciales.

**TituloExamenModulo.condiciones_conservacion — Descripción exacta:**

> Condiciones bajo las que la superación de este módulo puede mantener significado independiente del resultado global, si las fuentes lo permiten. La ausencia no concede ni deniega automáticamente esa conservación. No es una decisión sobre un Alumno ni un plazo universal; los hechos y fechas individuales pertenecen a su ámbito responsable.

**TituloExamenModulo.orden — Descripción exacta:**

> Orden de presentación dentro del contexto responsable, inicialmente 0. Para módulo, entre módulos del Titulo; para materia, entre materias del módulo o entre materias directas del Titulo. Admite empates con desempate estable; no es código, jerarquía legal o secuencia obligatoria.

**TituloExamenModulo.observaciones — Descripción exacta:**

> Anotaciones complementarias del registro; no sustituyen criterios, fuentes, aplicación o autorización ni acreditan Resultado individual.

**TituloExamenModulo.activo — Descripción exacta:**

> Disponibilidad operativa del registro, inicialmente true. False retira nuevos usos ordinarios salvo actuaciones específicas autorizadas y conserva identidad, relaciones e histórico. No expresa aprobado, vigencia o exención, no desactiva otros registros en cascada y no informa deleted_at.

**TituloExamenModulo.created_at — Descripción exacta:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**TituloExamenModulo.updated_at — Descripción exacta:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**TituloExamenModulo.deleted_at — Descripción exacta:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**TituloExamenModulo.fechas_condiciones — Descripción exacta:**

> Colección derivada de las Fechas funcionales cuyo elemento asociado es esta definición de módulo. Grupo inicial 222908 — Fechas de condiciones de módulo de examen; valores 2229080001 Inicio de aplicación de las condiciones y 2229080002 Fin de aplicación de las condiciones. Cada hecho conserva precisión, fuente y contexto/versión suficientes; no una Fecha obligatoria por Tipo, emparejamiento de versiones distintas o selección automática de la última. No contiene fechas de examen realizado o conservación individual del aprobado.


### 3.2. TituloExamenMateria

**Paquete propietario:** Evaluacion.

> Representa una materia evaluable definida dentro de la estructura de Examen correspondiente a un Titulo. Puede pertenecer opcionalmente a un TituloExamenModulo o existir directamente dentro de la estructura evaluativa del Titulo cuando no exista organización modular, manteniéndose diferenciada de los Resultados individuales conservados mediante AlumnoExamenMateria.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| numero_preguntas | int | 0..1 | — | — |
| maximo_fallos | int | 0..1 | — | — |
| minimo_aciertos | int | 0..1 | — | — |
| puntuacion_minima | decimal | 0..1 | — | — |
| escala_puntuacion | string | 0..1 | — | — |
| duracion_minutos | int | 0..1 | — | — |
| criterios_superacion | string | 1 | — | — |
| contexto_aplicacion | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| version_fuente | string | 0..1 | — | — |
| obligatoria | boolean | 0..1 | — | — |
| orden | int | 1 | 0 | — |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| fechas_condiciones | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

**TituloExamenMateria.id — Descripción exacta:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**TituloExamenMateria.codigo — Descripción exacta:**

> Referencia funcional opcional de la unidad evaluable, única entre valores informados de su clase dentro del Titulo y contexto de definición aplicable tras la normalización acordada. No es una hoja de Tipo, ruta o Resultado individual y no se reutiliza para otra identidad. Unique de colección UML no configura una UK SQL.

**TituloExamenMateria.nombre — Descripción exacta:**

> Denominación de la unidad evaluable dentro de la estructura del Titulo. No se exige nombre único global y su coincidencia con una etiqueta de Tipo o contenido docente no fusiona identidades ni determina criterios de evaluación.

**TituloExamenMateria.descripcion — Descripción exacta:**

> Descripción del alcance de la unidad evaluable. No sustituye criterios, contexto, fuentes o conservación histórica y no acredita que exista una convocatoria o que un Alumno haya realizado o superado la prueba.

**TituloExamenMateria.numero_preguntas — Descripción exacta:**

> Número conocido de preguntas de esta unidad en el contexto definido. Entero positivo cuando se informa; ausencia no es cero ni ausencia de evaluación. No se obtiene automáticamente sumando componentes que puedan solaparse.

**TituloExamenMateria.maximo_fallos — Descripción exacta:**

> Número máximo de respuestas erróneas admitidas cuando ese criterio exista. Entero no negativo; cero es un límite explícito y ausencia es criterio no expresado aquí. No se deduce del mínimo de aciertos porque omisiones, penalizaciones y denominadores pueden tener distinto tratamiento.

**TituloExamenMateria.minimo_aciertos — Descripción exacta:**

> Número mínimo de respuestas correctas exigidas cuando ese criterio exista. Entero no negativo; ausencia no es cero. Se aplica con el conjunto de reglas y universo de preguntas identificados, sin deducir por sí solo aprobado o equivalencia con máximo de fallos.

**TituloExamenMateria.puntuacion_minima — Descripción exacta:**

> Umbral de puntuación cuando la fuente utilice una escala cuantitativa conocida. Se conserva con escala_puntuacion y criterios suficientes, sin escala universal supuesta. Cero puede ser un umbral informado; ausencia no es cero. No convierte aciertos, errores o valoración cualitativa en una puntuación por analogía.

**TituloExamenMateria.escala_puntuacion — Descripción exacta:**

> Referencia interpretable a la escala, rango, unidades, ponderación y reglas de puntuación aplicables cuando se utilice ese criterio. Debe ser suficiente si se informa puntuacion_minima; no es una fórmula ejecutable ni se presume escala de cero a diez o de cero a cien.

**TituloExamenMateria.duracion_minutos — Descripción exacta:**

> Duración definida para esta unidad, expresada en minutos enteros positivos cuando se informe. No es tiempo realizado, fecha de convocatoria o duración global obtenida por sumar unidades simultáneas. Si la fuente necesita otra precisión o reglas de distribución deberá revisarse el perfil antes de cargarla, sin redondeo silencioso.

**TituloExamenMateria.criterios_superacion — Descripción exacta:**

> Conjunto interpretable de criterios aplicables, identificando qué umbrales se combinan, qué universo evalúan, tratamiento de omisiones/penalizaciones y reglas de conjunto cuando correspondan. No admite blanco y no se ejecuta como código. Los escalares son parámetros opcionales de este conjunto, no pruebas independientes de aprobado; antes de automatizar deberá formalizarse y verificarse la regla completa.

**TituloExamenMateria.contexto_aplicacion — Descripción exacta:**

> Ámbito y contexto suficientes de la definición evaluativa y de su edición cuando proceda. Se coordina con Titulo, pertenencia a módulo, fuentes y Fechas funcionales. La disponibilidad del registro o una relación normativa no bastan para afirmar aplicabilidad; datos esenciales inciertos impiden usar una definición como válida.

**TituloExamenMateria.referencia_fuente — Descripción exacta:**

> Referencia trazable suficiente a la disposición, apartado o fundamento de la definición y sus criterios. No admite blanco; se coordina con Normativa y versión cuando proceda. No prueba por sí sola vigencia o aplicabilidad ni permite modificar la autoridad externa.

**TituloExamenMateria.version_fuente — Descripción exacta:**

> Edición o redacción de las fuentes utilizada cuando sea conocida o necesaria para interpretar la definición. No se deduce de updated_at ni sustituye conservar el contexto de criterios utilizado por Resultados anteriores.

**TituloExamenMateria.obligatoria — Descripción exacta:**

> Carácter obligatorio conocido de esta materia en el contexto evaluativo definido. Puede ser directa del Titulo o pertenecer a un módulo. Ausencia no equivale a false; false no reduce una obligación oficial aplicable ni convierte automáticamente la materia en exenta para un Alumno.

**TituloExamenMateria.orden — Descripción exacta:**

> Orden de presentación dentro del contexto responsable, inicialmente 0. Para módulo, entre módulos del Titulo; para materia, entre materias del módulo o entre materias directas del Titulo. Admite empates con desempate estable; no es código, jerarquía legal o secuencia obligatoria.

**TituloExamenMateria.observaciones — Descripción exacta:**

> Anotaciones complementarias del registro; no sustituyen criterios, fuentes, aplicación o autorización ni acreditan Resultado individual.

**TituloExamenMateria.activo — Descripción exacta:**

> Disponibilidad operativa del registro, inicialmente true. False retira nuevos usos ordinarios salvo actuaciones específicas autorizadas y conserva identidad, relaciones e histórico. No expresa aprobado, vigencia o exención, no desactiva otros registros en cascada y no informa deleted_at.

**TituloExamenMateria.created_at — Descripción exacta:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**TituloExamenMateria.updated_at — Descripción exacta:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**TituloExamenMateria.deleted_at — Descripción exacta:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**TituloExamenMateria.fechas_condiciones — Descripción exacta:**

> Colección derivada de las Fechas funcionales cuyo elemento asociado es esta definición de materia. Grupo inicial 222909 — Fechas de condiciones de materia de examen; valores 2229090001 Inicio de aplicación de las condiciones y 2229090002 Fin de aplicación de las condiciones. Cada hecho conserva precisión, fuente y contexto/versión suficientes; no una Fecha obligatoria por Tipo, emparejamiento de versiones distintas o selección automática de la última. No contiene fechas de examen realizado o conservación individual del aprobado.


## 4. Asociaciones

Los roles y multiplicidades se indican junto a la clase del extremo.

### 4.1. tituloModulo

**Nombre de asociación:** `tituloModulo`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Titulo | titulo | 1 |
| TituloExamenModulo | modulos_examen | 0..* |

**Descripción:**

> Relaciona un Titulo con los módulos evaluables definidos para su estructura de Examen. Cada TituloExamenModulo corresponde exactamente a un Titulo y un Titulo puede disponer de cero o múltiples módulos según las condiciones académicas y normativas aplicables.


### 4.2. tituloMateria

**Nombre de asociación:** `tituloMateria`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Titulo | titulo | 1 |
| TituloExamenMateria | materias_examen | 0..* |

**Descripción:**

> Relaciona un Titulo con las materias evaluables definidas para su estructura de Examen. Cada TituloExamenMateria corresponde exactamente a un Titulo y un Titulo puede disponer de cero o múltiples materias, tanto directamente como dentro de una organización modular cuando corresponda.


### 4.3. materiasModulo

**Nombre de asociación:** `materiasModulo`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| TituloExamenModulo | modulo | 0..1 |
| TituloExamenMateria | materias | 0..* |

**Descripción:**

> Relaciona opcionalmente una materia evaluable con el módulo al que pertenece cuando la estructura de Examen esté organizada mediante módulos. Una TituloExamenMateria puede pertenecer a cero o un TituloExamenModulo y un TituloExamenModulo puede agrupar cero o múltiples materias en la cardinalidad conceptual general, sin impedir módulos sin desglose por materias ni materias directamente vinculadas al Titulo.


### 4.4. naturalezaModulo

**Nombre de asociación:** `naturalezaModulo`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | naturaleza_modulo | 0..1 |
| TituloExamenModulo | modulos_por_naturaleza | 0..* |

**Descripción:**

> Clasifica opcionalmente la naturaleza del módulo, sin sustituir su identidad. Grupo inicial 211203 — Naturaleza del módulo de examen; valores 2112030001 Común o general, 2112030002 Específico y 2112030003 Complementario. Concreta el repertorio naturaleza-modulo de DOM-004; las referencias históricas de módulos concretos 211200/211201/211202 no se copian como clasificación. La etiqueta no crea una prueba, permite conservar un aprobado o determina todos sus criterios.


### 4.5. tipoMateria

**Nombre de asociación:** `tipoMateria`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_materia | 1 |
| TituloExamenMateria | materias_por_tipo | 0..* |

**Descripción:**

> Clasifica el área temática de la materia mediante exactamente un Tipo. Grupo inicial 211210 — Materias disponibles; valores 2112100001 balizamiento, 2112100002 ripa, 2112100003 carta_navegacion, 2112100004 seguridad_mar, 2112100005 meteorologia, 2112100006 teoria_navegacion, 2112100007 astronomia, 2112100008 calculos_navegacion, 2112100009 ingles_maritimo, 2112100010 motor, 2112100011 maniobra y 2112100012 radio. Compartir clasificación no fusiona materias de distintos contextos ni les impone criterios iguales; las opciones se amplían por el mecanismo contextual cuando sea necesario.


### 4.6. normativasModulo

**Nombre de asociación:** `normativasModulo`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Normativa | normativas_referenciadas | 0..* |
| TituloExamenModulo | modulos_examen_referenciados | 0..* |

**Descripción:**

> Relaciona TituloExamenModulo con disposiciones que fundamentan sus condiciones cuando proceda. Ambas partes pueden referenciar cero o múltiples registros; el vínculo no prueba aplicabilidad, no copia automáticamente las Normativas de Titulo y no guarda información propia de combinación. Fuente, edición y alcance usados deben conservarse en su contexto; si la combinación precisa datos propios se revisará el concepto antes de añadir intermediarios.


### 4.7. normativasMateria

**Nombre de asociación:** `normativasMateria`. **Propietario:** Evaluacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Normativa | normativas_referenciadas | 0..* |
| TituloExamenMateria | materias_examen_referenciadas | 0..* |

**Descripción:**

> Relaciona TituloExamenMateria con disposiciones que fundamentan sus condiciones cuando proceda. Ambas partes pueden referenciar cero o múltiples registros; el vínculo no prueba aplicabilidad, no copia automáticamente las Normativas de Titulo y no guarda información propia de combinación. Fuente, edición y alcance usados deben conservarse en su contexto; si la combinación precisa datos propios se revisará el concepto antes de añadir intermediarios.


## 5. Contratos y restricciones

1. Cada módulo y cada materia tienen exactamente un Titulo. La materia puede tener cero o un módulo del mismo Titulo y contexto de definición compatible, manteniendo siempre su relación directa al Titulo. No módulo artificial, clase Examen o Resultado general por analogía.
2. Definido_por_materias distingue estructura; tiene_materias_independientes distingue evaluación. No inferir uno del otro. True en el primer campo exige al menos una materia válida en ese contexto; false no es un permiso para ignorar estructura oficial. Independencia verdadera requiere materias y reglas suficientes; desconocido no equivale a false. La cardinalidad general del vínculo sigue 0..* para módulos sin desglose, no se cambia a 1..* universal.
3. Los umbrales son parámetros opcionales, no una lista de criterios universales. Numero_preguntas positivo si se informa; maximo_fallos/minimo_aciertos no negativos y no mayores que numero_preguntas cuando representen el mismo universo conocido. Cero como umbral informado distinto de ausencia. No deducir mínimo de aciertos de máximo de fallos, por omisiones, penalizaciones o diferentes denominadores.
4. Puntuacion_minima requiere escala y reglas interpretables: rango, ponderación y tratamiento aplicables. No escala universal o conversión de nota cualitativa. Varios umbrales pueden coexistir sólo con combinación explícita en criterios_superacion; no OR/AND automático, suma o criterio más favorable por defecto. Antes de evaluar automáticamente, formalizar y verificar regla completa, componentes y coherencia; texto libre no es código ejecutable.
5. Duracion_minutos es intervalo definido en minutos positivos cuando se informe, no Fecha ni duración realizada. No sumar unidades simultáneas o copiar duración del módulo a todas sus materias; otra precisión exige revisar antes de cargar, no redondear. Contexto y fuente esenciales ausentes impiden aplicar criterios indeterminados como válidos.
6. Codigo opcional distingue la unidad dentro de Titulo y contexto de definición de su clase. No UK universal Titulo+Tipo ni Modulo+Tipo: compartir área no implica misma identidad y existen materias sin módulo o variantes de contexto. Evitar duplicados efectivos con identidad, alcance y fuente suficientes; no índice que elimine evolución histórica. Orden es presentación, admite empates y no crea prelación académica.
7. Naturaleza_modulo usa el repertorio genérico concretado de DOM-004 §13.3, no referencias PNB/PER/PY/CY como sustituto de la unidad. Tipo_materia usa área 211210 vigente, no 212100 histórico. Clasificación no fija reglas o presume una estructura legal vigente. Nuevas opciones no crean capacidad de evaluación o autorización por etiqueta.
8. Criterios_superacion, contexto_aplicacion y referencia_fuente son obligatorios y no blancos. Norma N:M potencial no acredita aplicabilidad y no copia la del Titulo. Version_fuente no es updated_at. No modificar documento externo por cambiar metadatos; fuente normativa completa y condiciones aplicables se verifican en su fase, no por este UML.
9. Fechas_condiciones reutiliza Fecha con un único elemento asociado, clasificación y contexto/versión. Grupos 222908 y 222909 separados. No columnas de calendario duplicadas, una fecha obligatoria por Tipo o UK universal. No emparejar versiones distintas o asumir última Fecha como válida; fecha de participación y conservación individual del aprobado permanecen en otro ámbito.
10. Condiciones_conservacion documenta la posibilidad y requisitos de conservar la superación de módulo cuando las fuentes lo permitan. No aprobado individual, exención o reconocimiento automático por true/activo/texto. Obligatoriedad de materia es contextual y desconocida no es false; materia directa no se convierte en opcional por no tener módulo.
11. Activo=true al crear, disponibilidad independiente; no vigencia, Resultado, eliminación o cascadas a materias, módulos o Resultados. Hija disponible bajo módulo no disponible exige contexto explícito para nuevos usos, no pasa automáticamente a materia directa. Deleted_at sólo actuación autorizada y no se informa al desactivar.
12. Antes de escrituras/decisiones se construirán/verificarán versiones o instantáneas recuperables de estructura, criterios, clasificaciones, pertenencias y fuentes aplicadas, con referencia estable desde convocatorias/Resultados responsables. No reinterpretar hechos anteriores con filas actuales, updated_at o Auditoria. Revisión de condiciones autorizada conforme CU-019/PRC-001; no facultad de cambiar obligaciones oficiales por preferencia de Empresa.
13. No datos legales, corrección automática, calificación individual, operaciones CRUD o FK escalares duplicadas por preparar este perfil. Correspondencias con ContenidoTeorico siguen su responsabilidad y no se inventan por clasificación común. Índices/contextos, escala decimal, longitudes y reglas ejecutables se concretan antes de generación. Escenarios de umbral cero, preguntas desconocidas, materia directa, módulo sin desglose y fuente cambiante son verificaciones futuras, no pruebas ejecutadas.

## 6. Descripción del diagrama

> Vista detallada de la definición evaluativa del Titulo mediante módulos y materias, con parámetros y criterios contextualizados, fuentes, disponibilidad y Fechas derivadas. Permite materias directas sin módulo y distingue desglose por materias de evaluación independiente. Conserva la separación de convocatorias, participación y Resultados individuales y no recalcula hechos históricos con criterios actuales.

## 7. Alcance de verificación

Contraste con `cursos.xmi` del 19 de noviembre de 2026: 2 clases, 46 atributos propios y 7 asociaciones del alcance. Coinciden los nombres, tipos, multiplicidades y descripciones de los atributos; las asociaciones conservan roles, multiplicidades y descripciones, y se documentan con sus nombres actuales. Las propiedades UML del perfil se leen de la exportación contrastada. No se ha modificado el modelo durante esta revisión.

La consolidación corresponde al diseño documentado. No acredita generación correcta del ERD, tablas creadas, persistencia histórica, validadores ejecutados o pruebas funcionales. Los JPG mantienen su comprobación visual independiente.
