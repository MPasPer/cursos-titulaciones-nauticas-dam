# DC-012 — Convocatorias y participación en Examen

**Ajuste documental — 22/11/2026.** Las reglas de planificación y catálogo de lugares de esta revisión sustituyen las exigencias anteriores incompatibles. Los registros de revisión previos se conservan como evidencia histórica, no como verificación del ajuste actual. Se conserva el estado de la base; no se acredita una nueva ejecución SQL ni una revisión material del modelo.

| Campo | Valor |
|---|---|
| Descripción | Perfil de convocatoria y participación individual con ampliación del Resultado general de Examen; distingue condiciones oficiales, hechos administrativos, valoración e histórico. |
| Documento | DC-012 — Convocatorias y participación en Examen |
| Identificador | DC-012 |
| Versión | 1.4 |
| Estado | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-09-14 |
| Última revisión | 2026-11-22 |
| Documentos relacionados | DC-000/003/005/012/013/014/015/018/020/028/031, DOM-003/004, RF-000, DOM-002, PRC-006, CU-016/061/062/063, NOM-003/004, ARQ-000 |
| Ubicación lógica | documentacion/07-diseno/DC-diagramas-clases/DC-012-Convocatorias-y-Participacion-en-Examen.md |
| Ampliación Resultado general | Consolidada — contraste final y revisión formal/global en §14 |

**Alcance vigente:** base y ampliación del Resultado general **Consolidadas** (§§11/14). Tres clases propias, 66 atributos, diez asociaciones y 81 textos/HTML conformes; sin ajustes materiales pendientes.

## Índice


- [15. Coordinación con lugares de examen — 2026-11-22](#15-coordinación-con-lugares-de-examen--2026-11-22)
- [1. Propósito y alcance](#1-propósito-y-alcance)
- [2. Fuentes y contraste histórico](#2-fuentes-y-contraste-histórico)
- [3. Modelo existente y propiedad](#3-modelo-existente-y-propiedad)
- [4. Perfiles completos](#4-perfiles-completos)
- [5. Asociaciones del alcance y Documentation](#5-asociaciones-del-alcance-y-documentation)
- [6. Contratos de integridad, evolución y límites](#6-contratos-de-integridad-evolución-y-límites)
- [7. Relaciones compartidas fuera del alcance](#7-relaciones-compartidas-fuera-del-alcance)
- [8. Construcción y comprobación](#8-construcción-y-comprobación)
- [9. Antecedentes y estado](#9-antecedentes-y-estado)
- [10. Primer contraste y ajuste localizado](#10-primer-contraste-y-ajuste-localizado)
- [11. Contraste final y revisión formal/global](#11-contraste-final-y-revisión-formalglobal)
- [12. Estudio previo del Resultado general de Examen](#12-estudio-previo-del-resultado-general-de-examen)
- [13. Perfil completo de AlumnoExamenGeneral](#13-perfil-completo-de-alumnoexamengeneral)
- [14. Contraste final y cierre de AlumnoExamenGeneral](#14-contraste-final-y-cierre-de-alumnoexamengeneral)

## 1. Propósito y alcance

Detallar las dos clases existentes del contexto oficial de convocatoria y la participación individual. Reutilizar Titulo/Acta/AlumnoActa y Tipo/Fecha/Enlace; no trasladar atributos de referencias ni confundir previsión, inscripción, admisión, presentación y Resultado. El Resultado general se detalla en la ampliación de §13; lugares, economía, Resultados parciales y revisión conservan sus fuentes propias.

## 2. Fuentes y contraste histórico

Fuentes leídas: **DC-012 0.1/guía 1.0**, **DOM-003 1.24 §§8.24–8.29**, **DOM-004 1.15**, **PRC-006 1.2 §§2.3–2.18/7–10**, **CU-016 1.0 §§2–11**, **CU-061 1.0 §§2–7**, **CU-062 1.0 §§2–7** y **CU-063 1.0 §§2–7**. RF-000 **0.9**, RF-EVA-004/005/006/007 y DOM-002 **0.9**, RN-EVA-005/006/007/009/010/011–015, conservan En revisión y su alcance responsable. DC-020 0.1 leído para el lugar efectivo y el límite de la relación oficial convocatoria–lugar. DC-014/DC-015 se preservan como dependencias del XMI, no perfiles detallados por este bloque.

Histórico recorrido: **03-INVENTARIO-CLASES.md**, **Diagramas-Clase-Unificadas.md**, **Atributos_Unificados.md**, **Relaciones_Unificadas.md**, **Documentacion-Unificada.md** y **Metodos-Unificado.md**. No fichas propias de TituloConvocatoriaExamen o AlumnoActaConvocatoria localizadas por sus nombres actuales en esas seis fuentes; la información se encuentra repartida entre Acta, TituloPlantillaFecha y evaluación. Esto no demuestra ausencia en toda versión posible. El estudio registra las 21 entradas de contraste y cuatro intenciones de método sin convertir una plantilla en convocatoria oficial.

Estudio de contraste y correspondencias (referencia de trabajo conservada en federacion-vela; no incluida en esta entrega).

## 3. Modelo existente y propiedad

Base material inspeccionada: **fav(6).xmi**, libfile_a78ff901573081918b3937e03612c713, SHA-256 **37006640fc7908b30b47a9570ed80a2c76ffda2378254eb8724481b8aa93db3e**. Dos clases concretas existentes, sin atributos u operaciones, y cuatro asociaciones troncales con roles vacíos. Cuatro relaciones externas existentes y presentaciones DC-014/DC-015/DC-020 conservadas. No se modifica el XMI al preparar documentación; no nueva construcción, imagen o contraste final acreditados. Los sufijos de archivo no son defectos de nomenclatura. El límite del XMI anterior inaccesible de DC-003 se conserva.

| Clase | ID vigente | Propietario | Atributos previstos |
|---|---|---|---|
| TituloConvocatoriaExamen | WScfBQWGAqAkAyqk | Evaluacion | 26 |
| AlumnoActaConvocatoria | WeGfBQWGAqAkAyqs | Evaluacion | 21 |

El paquete Evaluacion mantiene su identidad yudm.QWGAqAkAwlD. Conservar propietarios actuales de las cuatro relaciones; completar sus roles sin invertir o recrear por orden de lectura. Las cuatro nuevas clasificaciones pertenecen a Evaluacion; Tipo permanece en Transversales/Clasificacion.

**Paquete — Descripción exacta, conservar:**

> Agrupa los clasificadores responsables de la estructura evaluativa, las convocatorias oficiales, la participación del AlumnoActa en dichas convocatorias, los Resultados académicos y las actuaciones de revisión cuando corresponda. Mantiene diferenciadas definición evaluativa, convocatoria, participación, Estado, Resultado y revisión, sin introducir una clase general Examen cuando no exista una responsabilidad adicional que la justifique.

## 4. Perfiles completos

### 4.1. TituloConvocatoriaExamen

**Clase — Descripción exacta, conservar:**

> Representa una convocatoria oficial de Examen correspondiente al contexto de un Titulo. Conserva identidad propia para poder interpretar las condiciones oficiales de cada convocatoria a lo largo del tiempo, incluidas cuando corresponda Fechas, periodos, ámbito, organismo competente, Documento oficial, lugares disponibles, tasa, Estado y demás condiciones aplicables, sin reducirse a una Fecha ni implicar por sí sola participación de un AlumnoActa.

| Atributo | Tipo | Multiplicidad | Inicial | Marcas |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| codigo | string | 0..1 | vacío | ninguna |
| nombre | string | 1 | vacío | ninguna |
| descripcion | string | 0..1 | vacío | ninguna |
| referencia_oficial | string | 0..1 | vacío | ninguna |
| periodo_referencia | string | 0..1 | vacío | ninguna |
| organismo_competente | string | 1 | vacío | ninguna |
| ambito_aplicacion | string | 1 | vacío | ninguna |
| contexto_condiciones | string | 1 | vacío | ninguna |
| referencia_fuente_oficial | string | 1 | vacío | ninguna |
| contexto_plazos | string | 0..1 | vacío | ninguna |
| contexto_lugares_oficiales | string | 0..1 | vacío | ninguna |
| tasa_oficial | decimal | 0..1 | vacío | ninguna |
| moneda_tasa | string | 0..1 | vacío | ninguna |
| condiciones_tasa | string | 0..1 | vacío | ninguna |
| fundamento_registro | string | 1 | vacío | ninguna |
| fundamento_actualizacion | string | 0..1 | vacío | ninguna |
| limites_conservacion | string | 0..1 | vacío | ninguna |
| incidencias | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_convocatoria | Fecha | 0..* | vacío | Derived, ReadOnly, Unique de colección |
| enlaces | Enlace | 0..* | vacío | Derived, ReadOnly, Unique de colección |

**TituloConvocatoriaExamen.id — Descripción exacta:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**TituloConvocatoriaExamen.codigo — Descripción exacta:**

> Código interno opcional de la convocatoria. Distingue valores informados en su contexto tras normalización; no equivale a referencia oficial ni impone unicidad universal por año o por nombre.

**TituloConvocatoriaExamen.nombre — Descripción exacta:**

> Denominación legible de la convocatoria identificada. No demuestra por sí sola identidad oficial, admisibilidad o equivalencia con otra convocatoria del mismo Titulo.

**TituloConvocatoriaExamen.descripcion — Descripción exacta:**

> Explicación complementaria de la convocatoria concreta, conservando la distinción entre información publicada e interpretación interna.

**TituloConvocatoriaExamen.referencia_oficial — Descripción exacta:**

> Identificador o referencia oficial de la convocatoria cuando la fuente lo proporciona. No se inventa un número universal obligatorio ni se convierte una URL o el año en identidad suficiente.

**TituloConvocatoriaExamen.periodo_referencia — Descripción exacta:**

> Año, edición o periodo de referencia cuando tenga significado en la convocatoria publicada. Se conserva su naturaleza; no sustituye las Fechas ni limita a una sola convocatoria por Titulo y año.

**TituloConvocatoriaExamen.organismo_competente — Descripción exacta:**

> Identificación contextual suficiente del organismo o Administración responsable según la fuente oficial. Su denominación no acredita competencia o delegación por sí sola ni se confunde con la Empresa o el Gestor que incorpora el registro.

**TituloConvocatoriaExamen.ambito_aplicacion — Descripción exacta:**

> Ámbito territorial, administrativo y de aplicación necesario para interpretar esta convocatoria. Conserva precisión y fuente suficientes sin imponer una región única o universalizar condiciones de un ámbito a todos los Titulos.

**TituloConvocatoriaExamen.contexto_condiciones — Descripción exacta:**

> Condiciones publicadas pertinentes y significado del conjunto conservado, distinguiendo lo aplicable, la ausencia conocida y los límites de información. No completa una condición esencial desconocida ni modifica las exigencias oficiales.

**TituloConvocatoriaExamen.referencia_fuente_oficial — Descripción exacta:**

> Referencia suficiente y resoluble a la publicación, Documento o procedencia oficial que sustenta identidad y condiciones. No exige URL, fichero o firma digital universales; el texto o Enlace no demuestra por sí solo autenticidad, aceptación o vigencia.

**TituloConvocatoriaExamen.contexto_plazos — Descripción exacta:**

> Reglas y contexto de los periodos o Plazos publicados, incluidas ampliaciones cuando correspondan. Sus Fechas se conservan en fechas_convocatoria; no resta universal de extremos, plazo único obligatorio ni inscripción automática.

**TituloConvocatoriaExamen.contexto_lugares_oficiales — Descripción exacta:**

> Referencias suficientes a los lugares oficialmente disponibles y al alcance de sus condiciones cuando sean pertinentes. No sustituye el LugarExamen individual ni resuelve mediante una cadena la representación estructural pendiente de convocatoria y lugares con información propia.

**TituloConvocatoriaExamen.tasa_oficial — Descripción exacta:**

> Importe oficial publicado cuando exista una cuantía única representable para el contexto conservado. Decimal no negativo, con moneda y condiciones suficientes; ausencia no cero ni exención. No precio de curso, deuda individual, Pago interno o suma universal de tarifas.

**TituloConvocatoriaExamen.moneda_tasa — Descripción exacta:**

> Moneda de la cuantía informada en tasa_oficial, identificada inequívocamente según la fuente. Debe constar cuando haya importe; no valor por defecto supuesto ni conversión automática.

**TituloConvocatoriaExamen.condiciones_tasa — Descripción exacta:**

> Fuente y alcance de la tasa publicada, con modalidades, reducciones, exenciones o cuantías alternativas cuando procedan. Una cifra general no determina el importe individual ni activa el circuito económico interno.

**TituloConvocatoriaExamen.fundamento_registro — Descripción exacta:**

> Procedencia y fundamento suficientes para conservar esta convocatoria identificada de su Titulo, con finalidad y alcance del registro. Registro interno distinto de emitir la publicación o acreditar participación de alumnos.

**TituloConvocatoriaExamen.fundamento_actualizacion — Descripción exacta:**

> Naturaleza, procedencia y aplicación de una actualización posterior cuando exista. Distingue cambio oficial de rectificación de transcripción interna; no afirma que la información corregida siempre estuviera conservada así.

**TituloConvocatoriaExamen.limites_conservacion — Descripción exacta:**

> Alcance y límites conocidos de la información e histórico conservados. Informar un límite no satisface una obligación esencial ausente ni acredita completitud o reversión de una actualización parcial.

**TituloConvocatoriaExamen.incidencias — Descripción exacta:**

> Hechos o contradicciones relevantes para interpretar el registro o sus condiciones, con contexto y procedencia. No autoriza registrar como oficial un conjunto esencial desconocido ni anula automáticamente participaciones previas.

**TituloConvocatoriaExamen.observaciones — Descripción exacta:**

> Información complementaria pertinente para interpretar el registro. No sustituye identidad, condiciones, fuente, fundamento, Fechas o hechos administrativos que deban conservarse de forma diferenciada.

**TituloConvocatoriaExamen.activo — Descripción exacta:**

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no anula una convocatoria, retira una participación, modifica hechos anteriores ni elimina el registro o sus dependientes.

**TituloConvocatoriaExamen.created_at — Descripción exacta:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**TituloConvocatoriaExamen.updated_at — Descripción exacta:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**TituloConvocatoriaExamen.deleted_at — Descripción exacta:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**TituloConvocatoriaExamen.fechas_convocatoria — Descripción exacta:**

> Colección derivada de Fechas cuyo elemento asociado es esta convocatoria. Uso inicial 230400: Fecha oficial de examen, convocatoria ordinaria o extraordinaria, límite de inscripción, límite de pago de tasa, publicación oficial, apertura de inscripción, ampliación de plazo, publicación de modificación e inicio o fin de aplicación de condiciones. Cada Fecha conserva Tipo, precisión, fuente y contexto de publicación, periodo o aplicación; sin extremos ficticios, una Fecha obligatoria por opción o emparejamiento entre contextos distintos.

**TituloConvocatoriaExamen.enlaces — Descripción exacta:**

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

### 4.2. AlumnoActaConvocatoria

**Clase — Descripción exacta, conservar:**

> Representa la participación administrativa y académica de un AlumnoActa en una TituloConvocatoriaExamen determinada. Conserva el contexto individual de la participación, pudiendo incluir inscripción, admisión, presentación, Estado, incidencias, Documento, tasa, LugarExamen efectivo y demás información aplicable, sin confundirse con la definición general de la convocatoria ni con el Resultado académico obtenido.

| Atributo | Tipo | Multiplicidad | Inicial | Marcas |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| referencia_inscripcion | string | 0..1 | vacío | ninguna |
| contexto_participacion | string | 1 | vacío | ninguna |
| referencia_condiciones | string | 1 | vacío | ninguna |
| intencion_presentacion | boolean | 0..1 | vacío | ninguna |
| inscrita | boolean | 0..1 | vacío | ninguna |
| presentada | boolean | 0..1 | vacío | ninguna |
| contexto_inscripcion | string | 0..1 | vacío | ninguna |
| contexto_admision | string | 0..1 | vacío | ninguna |
| contexto_presentacion | string | 0..1 | vacío | ninguna |
| referencia_situacion_tasa | string | 0..1 | vacío | ninguna |
| fundamento_registro | string | 1 | vacío | ninguna |
| limites_conservacion | string | 0..1 | vacío | ninguna |
| incidencias | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_participacion | Fecha | 0..* | vacío | Derived, ReadOnly, Unique de colección |
| enlaces | Enlace | 0..* | vacío | Derived, ReadOnly, Unique de colección |

**AlumnoActaConvocatoria.id — Descripción exacta:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**AlumnoActaConvocatoria.referencia_inscripcion — Descripción exacta:**

> Referencia administrativa individual de inscripción cuando exista. No sustituye el vínculo a la convocatoria ni impone una referencia oficial universal a toda intención o participación.

**AlumnoActaConvocatoria.contexto_participacion — Descripción exacta:**

> Finalidad, hechos y alcance de esta participación administrativa o académica en la convocatoria identificada. Puede comenzar con intención o inscripción; no requiere presentación efectiva para existir ni equivale a Resultado.

**AlumnoActaConvocatoria.referencia_condiciones — Descripción exacta:**

> Referencia suficiente a las condiciones oficiales e individuales aplicables al hecho conservado, con fuente, ámbito, momento y límites pertinentes. No reconstruye el pasado consultando sólo las condiciones actuales de la convocatoria.

**AlumnoActaConvocatoria.intencion_presentacion — Descripción exacta:**

> Intención de presentación expresamente conocida en el contexto conservado. True indica intención afirmada; false intención negativa sustentada; ausencia significa no determinada. No inscripción, admisión o presentación efectiva automática.

**AlumnoActaConvocatoria.inscrita — Descripción exacta:**

> Hecho de inscripción administrativa determinado para esta participación: true inscripción sustentada, false ausencia de inscripción expresamente conocida y ausencia de valor no determinada. No se informa por intención, admisión, pago o mera creación del registro; las modificaciones conservan los hechos previos.

**AlumnoActaConvocatoria.presentada — Descripción exacta:**

> Hecho individual determinado de presentación al Examen: true presentación sustentada, false no presentación sustentada y ausencia de valor no determinada. No se deduce de inscripción, admisión, Fecha transcurrida o Estado, ni crea un Resultado académico ficticio.

**AlumnoActaConvocatoria.contexto_inscripcion — Descripción exacta:**

> Procedencia, significado y alcance de la inscripción o de su situación conocida cuando corresponda. Conserva justificante y condiciones pertinentes sin acreditar por sí solo el hecho o la admisión.

**AlumnoActaConvocatoria.contexto_admision — Descripción exacta:**

> Fuente, fundamento, alcance y momento de la situación de admisión cuando exista, incluidas provisional, definitiva o no admisión. Conservar evolución anterior; la no admisión válida es un hecho administrativo registrable, no una autorización para presentarse.

**AlumnoActaConvocatoria.contexto_presentacion — Descripción exacta:**

> Fuente, fundamento y alcance de presentación o no presentación cuando se determine. Permite interpretar incidencias o discrepancias sin inferir Resultado favorable ni borrar una presentación anterior.

**AlumnoActaConvocatoria.referencia_situacion_tasa — Descripción exacta:**

> Referencia suficiente al importe, condición, destinatario y situación de la tasa individual cuando afecte a esta participación. Utiliza ObligacionEconomica/Pago si corresponde o acreditación externa pertinente si el circuito interno no es aplicable; no crea contabilidad artificial ni copia la tasa general como deuda.

**AlumnoActaConvocatoria.fundamento_registro — Descripción exacta:**

> Fundamento y procedencia suficientes del hecho administrativo o académico conservado para este AlumnoActa y esta convocatoria, con alcance de la actuación. No permite crear una participación ficticia por la previsión del Acta ni afirma condiciones futuras.

**AlumnoActaConvocatoria.limites_conservacion — Descripción exacta:**

> Límites conocidos del contexto e histórico individual conservados. No sustituye información esencial, su reconstrucción o las verificaciones exigibles antes de una actuación real.

**AlumnoActaConvocatoria.incidencias — Descripción exacta:**

> Incidencias individuales de inscripción, admisión, documentación, tasa, Fecha, lugar o presentación cuando existan, con contexto y procedencia suficientes. No eliminan hechos anteriores ni equivalen automáticamente a Resultado.

**AlumnoActaConvocatoria.observaciones — Descripción exacta:**

> Información complementaria pertinente para interpretar el registro. No sustituye identidad, condiciones, fuente, fundamento, Fechas o hechos administrativos que deban conservarse de forma diferenciada.

**AlumnoActaConvocatoria.activo — Descripción exacta:**

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no anula una convocatoria, retira una participación, modifica hechos anteriores ni elimina el registro o sus dependientes.

**AlumnoActaConvocatoria.created_at — Descripción exacta:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**AlumnoActaConvocatoria.updated_at — Descripción exacta:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**AlumnoActaConvocatoria.deleted_at — Descripción exacta:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**AlumnoActaConvocatoria.fechas_participacion — Descripción exacta:**

> Colección derivada de Fechas cuyo elemento asociado es esta participación en convocatoria. Grupo inicial 222023: intención de presentación, inscripción, admisión provisional, admisión definitiva, no admisión, examen asignado, presentación, no presentación, resolución de incidencia y retirada de participación. Cada Fecha conserva Tipo, precisión y contexto; sin crear hechos ausentes, sustituir la Fecha oficial colectiva o imponer una Fecha de cada opción.

**AlumnoActaConvocatoria.enlaces — Descripción exacta:**

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

## 5. Asociaciones del alcance y Documentation

No agregar claves escalares paralelas a estas relaciones. El orden de presentación no ordena invertir el elemento existente. Aggregation=None, sin composición o navegabilidad nueva impuesta por el orden.

### 5.1. TituloConvocatoriaExamen — Titulo: titulo

**Reutilizar:** ZwDAhQWGAqAkAyuz. **Propietario:** Titulaciones.

**Nombre de asociación:** `convocatoriasTitulo`.

| Extremo junto a | Nombre del rol | Multiplicidad |
|---|---|---|
| Titulo | titulo | 1 |
| TituloConvocatoriaExamen | convocatorias_examen | 0..* |

**Descripción exacta, conservar:**

> Relaciona cada convocatoria oficial con el Titulo cuyo contexto evaluativo regula. Cada TituloConvocatoriaExamen corresponde exactamente a un Titulo y un Titulo puede disponer de cero o múltiples convocatorias oficiales a lo largo del tiempo.

### 5.2. Acta — TituloConvocatoriaExamen: convocatoria_prevista

**Reutilizar:** 7HEghQWGAqAkAyvR. **Propietario:** Actas.

**Nombre de asociación:** `convocatoriaPrevista`.

| Extremo junto a | Nombre del rol | Multiplicidad |
|---|---|---|
| TituloConvocatoriaExamen | convocatoria_prevista | 0..1 |
| Acta | actas_con_prevision | 0..* |

**Descripción exacta, conservar:**

> Relaciona un Acta con la convocatoria oficial que puede utilizar como referencia inicial de planificación. Un Acta puede no disponer de convocatoria prevista o disponer como máximo de una, mientras una TituloConvocatoriaExamen puede servir como referencia prevista para cero o múltiples Actas. La previsión no crea participaciones individuales ni obliga a los AlumnoActa a utilizarla.

### 5.3. AlumnoActaConvocatoria — AlumnoActa: alumno_acta

**Reutilizar:** K9mghQWGAqAkAyv7. **Propietario:** Actas.

**Nombre de asociación:** `convocatoriasAlumno`.

| Extremo junto a | Nombre del rol | Multiplicidad |
|---|---|---|
| AlumnoActa | alumno_acta | 1 |
| AlumnoActaConvocatoria | participaciones_convocatoria | 0..* |

**Descripción exacta, conservar:**

> Relaciona un AlumnoActa con sus participaciones en convocatorias oficiales de Examen. Cada AlumnoActaConvocatoria pertenece exactamente a un AlumnoActa y un AlumnoActa puede disponer de cero o múltiples participaciones a lo largo de su trayectoria.

### 5.4. AlumnoActaConvocatoria — TituloConvocatoriaExamen: convocatoria

**Reutilizar:** rEzghQWGAqAkAywp. **Propietario:** Evaluacion.

**Nombre de asociación:** `participacionesConvocatoria`.

| Extremo junto a | Nombre del rol | Multiplicidad |
|---|---|---|
| TituloConvocatoriaExamen | convocatoria | 1 |
| AlumnoActaConvocatoria | participaciones_individuales | 0..* |

**Descripción exacta, conservar:**

> Relaciona una convocatoria oficial con las participaciones individuales producidas en su contexto. Cada AlumnoActaConvocatoria corresponde exactamente a una TituloConvocatoriaExamen y una convocatoria puede disponer de cero o múltiples participaciones.

### 5.5. TituloConvocatoriaExamen — Tipo: tipo_convocatoria

**Reutilizar:** 2bINFYWGAqAkAxc8. **Propietario:** Evaluacion; construcción recibida e identidad vigente registrada en §10.

**Nombre de asociación:** `tipoConvocatoria`.

| Extremo junto a | Nombre del rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_convocatoria | 0..1 |
| TituloConvocatoriaExamen | convocatorias_por_tipo | 0..* |

**Descripción exacta:**

> Clasifica opcionalmente la convocatoria mediante un Tipo admisible del uso 230500 — Tipo de convocatoria oficial. La selección requiere fuente y contexto; sus opciones mezclan naturaleza y ámbito, por lo que una etiqueta no expresa todas las dimensiones, identifica la convocatoria ni acredita competencia o exención. Sin valor inicial o selección por profundidad fija.

### 5.6. TituloConvocatoriaExamen — Tipo: estado_convocatoria

**Reutilizar:** IUjNFYWGAqAkAxdw. **Propietario:** Evaluacion; construcción recibida e identidad vigente registrada en §10.

**Nombre de asociación:** `estadoConvocatoria`.

| Extremo junto a | Nombre del rol | Multiplicidad |
|---|---|---|
| Tipo | estado_convocatoria | 0..1 |
| TituloConvocatoriaExamen | convocatorias_por_estado | 0..* |

**Descripción exacta:**

> Relaciona opcionalmente la convocatoria con su situación oficial sustentada mediante el uso 200008 — Estados de convocatoria oficial: Publicada, Modificada o Anulada como opciones iniciales ampliables. No expresa disponibilidad interna, apertura actual de inscripción, validez universal o hechos individuales; conservar fuente, aplicación e histórico, sin anularla por desactivar el registro.

### 5.7. AlumnoActaConvocatoria — Tipo: estado_participacion

**Reutilizar:** IUxtFYWGAqAkAxe6. **Propietario:** Evaluacion; construcción recibida e identidad vigente registrada en §10.

**Nombre de asociación:** `estadoParticipacion`.

| Extremo junto a | Nombre del rol | Multiplicidad |
|---|---|---|
| Tipo | estado_participacion | 0..1 |
| AlumnoActaConvocatoria | participaciones_convocatoria_por_estado | 0..* |

**Descripción exacta:**

> Clasifica opcionalmente la situación administrativa de la participación mediante el uso 200009 — Estados administrativos de participación en convocatoria: En tramitación, Tramitación completada o Retirada como opciones iniciales ampliables. No sustituye inscripción, admisión, presentación, Pago o Resultado; cada valor determinado necesita fuente y contexto, sin transición automática o valor inicial.

### 5.8. AlumnoActaConvocatoria — Tipo: situacion_admision

**Reutilizar:** 0JCdFYWGAqAkAxf.. **Propietario:** Evaluacion; construcción recibida e identidad vigente registrada en §10.

**Nombre de asociación:** `situacionAdmision`.

| Extremo junto a | Nombre del rol | Multiplicidad |
|---|---|---|
| Tipo | situacion_admision | 0..1 |
| AlumnoActaConvocatoria | participaciones_por_admision | 0..* |

**Descripción exacta:**

> Relaciona opcionalmente la participación con su situación de admisión mediante el uso 200012 — Situaciones de admisión en convocatoria: Provisional, Definitiva o No admitida como opciones iniciales ampliables. Requiere contexto_admision suficiente y Fechas pertinentes; no admisión es un hecho conservable, no Resultado académico ni autorización de presentación. Sin seleccionar pendiente por ausencia de información.

## 6. Contratos de integridad, evolución y límites

1. TituloConvocatoriaExamen pertenece a exactamente un Titulo. Su identidad combina convocatoria y contexto oficial suficientes; nombre, año, fecha, URL o publicación compartida no prueban equivalencia. Una publicación puede abarcar varios Titulos sin fusionar sus convocatorias. Referencia_oficial es opcional: no se inventa un número oficial universal. Organismo, ámbito, fuente y contexto obligatorios exigen contenido suficiente y no blanco, no una etiqueta de desconocimiento para eludir información esencial.
2. Organismo_competente identifica el responsable concreto en contexto; no se reduce a la hoja genérica Comunidad autónoma competente ni crea otra Persona/Empresa u Organismo por analogía. Ambito_aplicacion conserva el alcance pertinente, sin región única o geografía legal fija. Cuando un dato conceptual no aplique o su ausencia sea conocida, conservar su significado en contexto; no exigir todos los campos opcionales a todas las convocatorias ni aceptar desconocimiento esencial.
3. Fechas y periodos se conservan mediante Fecha clasificada: publicación, examen, inscripción, ampliación y aplicación mantienen naturaleza, fuente, precisión y contexto propios. Puede haber varios periodos; no una Fecha de cada Tipo obligatoria, unicidad universal por Tipo o extremos ficticios. La clasificación ordinaria/extraordinaria no sustituye identidad ni determina cómputos normativos por prefijo de código.
4. Una convocatoria pasada puede registrarse legítimamente por finalidad histórica; un plazo cerrado no invalida su existencia ni acredita que esté abierta hoy. Aplicación de condiciones se determina desde la fuente y regla responsables, no desde created_at, updated_at o mera fecha de publicación. No retroactividad universal ni futura exclusivamente por costumbre.
5. CU-062 conserva registro inicial; CU-063 actualiza representación interna de condiciones con misma identidad y Titulo. Una rectificación o publicación posterior no crea automáticamente otra convocatoria. Distinguir cambio oficial de corrección de transcripción; conservar qué información sustentó actuaciones previas sin fingir que el error siempre estuvo corregido. Confirmación y revalidación de CU-063 no facultan al Gestor a cambiar condiciones oficiales.
6. Acta conserva como máximo una convocatoria prevista y puede tener un lugar previsto opcional mediante su relación propia con LugarExamen. El Gestor puede establecer, cambiar o retirar cada previsión sin obligación de conservar sus valores anteriores. No crea ni traslada participaciones, lugares individuales o Resultados. No se crea una clase ActaConvocatoriaPrevista.
7. AlumnoActaConvocatoria pertenece exactamente a un AlumnoActa y a una convocatoria identificada compatible con el Titulo/Examen aplicable. Puede comenzar con intención o inscripción: a diferencia de AlumnoActaPractica, no exige presentación efectiva para existir. Si no existe todavía convocatoria identificada, el AlumnoActa puede carecer de esta fila; no convocatoria ficticia para guardar una intención genérica.
8. Solicitud repetida o nuevo hecho en la misma participación equivalente no crea otra identidad. Otra convocatoria real produce otra participación y conserva íntegra la anterior. No se impone ahora UK física universal del par o de referencia_inscripcion: concretar equivalencia, normalización y casos legítimos antes del modelo de datos. No clase IntentoExamen mientras no exista necesidad funcional adicional.
9. Intencion_presentacion, inscrita y presentada son Boolean opcionales sin inicial. True/false requieren hecho sustentado y contexto; ausencia no determinada. Intención negativa no es anulación automática, false de inscripción no implica retirada universal y presentada=false exige no presentación conocida, no fecha transcurrida o falta de Resultado. No recalcular estos hechos por cambiar un Tipo.
10. Inscripción, admisión y presentación tienen fuente, fechas y efectos propios. Situacion_admision determinada exige contexto_admision suficiente y no blanco. Inscrita o presentada determinadas requieren sus respectivos contextos suficientes. Una no admisión válida se conserva como hecho administrativo; no autoriza presentación ni obliga a rechazar el registro de ese hecho. No inferir admisión por inscripción, Pago o disponibilidad.
11. Estado_convocatoria es situación oficial sustentada; estado_participacion es seguimiento administrativo individual; situacion_admision es una dimensión administrativa distinta. Ninguno equivale a activo, autorización, Resultado o validez universal. Los grupos iniciales no forman una máquina universal de transiciones ni un catálogo legal cerrado. Toda selección necesita contexto y las opciones compatibles podrán ampliarse por catálogo/reglas.
12. Tipo_convocatoria reutiliza 230500 de forma opcional y contextual. Sus hojas históricas mezclan naturaleza, ámbito y régimen: un valor no expresa todas esas dimensiones ni acredita competencia o exención. No copiar la antigua convocatoria_id de Acta como clasificación equivalente a la nueva identidad ni interpretar niveles o longitud del código como algoritmo.
13. Tasa_oficial es una cuantía general publicada opcional, no negativa, con moneda y condiciones suficientes cuando exista. Ausencia no cero ni exención; cero sólo si la fuente lo sustenta. Tarifas alternativas, reducciones o exenciones conservan significado en condiciones_tasa sin sumar o escoger una universal. El detalle estructural de múltiples tarifas se resolverá si exige identidad propia antes de generar datos; no se afirma modelado por un texto.
14. La tasa individual se conserva con su contexto en referencia_situacion_tasa: ObligacionEconomica/Pago cuando corresponda o referencia/acreditación externa si la Configuracion no activa circuito interno. No crear deuda o Pago internos por existir una tasa oficial, copiar cuantía general a cada alumno, confundirla con precio de curso o declarar satisfecha una condición por una cadena.
15. Conservar las relaciones externas de Resultados de módulo/materia y revisiones con su identidad y restricciones. Un Resultado oficial exige procedencia en una participación de igual AlumnoActa; los 0..1 del modelo general no eliminan esa obligatoriedad contextual. No incorporar puntuación, resultado 200010, apta o superada a estas dos clases. No presentado/Exento históricos no se eliminan del catálogo ni se usan aquí para fabricar Resultado.
16. Lugar oficial, lugar previsto del Acta, lugar asignado individual y lugar efectivamente utilizado mantienen significado propio. El lugar individual puede diferir de la previsión. Otra convocatoria real produce otra participación, conservando la anterior y sus Resultados. Si asignación y utilización difieren dentro de una misma participación, preservar ambos hechos mediante una representación verificable antes de permitir esa operación; el único vínculo no acredita esa conservación.
17. No se exige precargar todas las sedes ni completar una relación exhaustiva convocatoria–lugares. Los lugares se registran según necesidad y se reutilizan. La validez para la convocatoria requiere información oficial o evidencia suficiente. La representación de un catálogo completo sólo se reconsiderará ante una necesidad funcional concreta; no bloquea este alcance.
18. Enlaces localizan fuentes y evidencia sin demostrar autenticidad, vigencia, aceptación o suficiencia. Documento, Acreditacion, CumplimientoRequisito, Reconocimiento y Normativa mantienen responsabilidades; no copia integral universal de documentos, URL escalar o edición de fuentes externas. Una fuente externa que cambia sin cambiar el enlace no exige actuación por ese solo hecho.
19. Activo=true expresa disponibilidad; false no cancela publicación, retira participación, invalida antecedentes, informa deleted_at o borra dependientes en cascada. Antes de escrituras/decisiones reales diseñar y verificar conservación recuperable de condiciones anteriores, aplicación, inscripciones, admisiones, presentaciones, lugares y decisiones. Strings de contexto, updated_at, colecciones derivadas y Auditoria no ejecutan ese mecanismo; Auditoria sólo consultable por Administrador del Sistema.
20. Este bloque prepara 47 atributos, ocho asociaciones visibles y 59 definiciones/HTML, sin operaciones nuevas. No código, base de datos, claves físicas, validadores ejecutados, cargas, comunicación automática, registro oficial externo o regla legal nueva acreditados. No consolidar ampliación sin XMI/imagen final, contraste y revisión formal/global. Mantener límites esenciales antes de datos/uso real, cierres anteriores y revisión propia de RF-000/DOM-002.

## 7. Relaciones compartidas fuera del alcance

| Relación externa | ID | Responsabilidad |
|---|---|---|
| AlumnoActaConvocatoria — AlumnoExamenModulo | 988ShQWGAqAkAy6q | DC-014 |
| AlumnoActaConvocatoria — AlumnoExamenMateria | zHpyhQWGAqAkAy8y | DC-014 |
| AlumnoActaConvocatoria — RevisionResultadoExamen | 2MgJhQWGAqAkAzBS | DC-015 |
| AlumnoActaConvocatoria — LugarExamen | 6yc3hQWGAqAkAzaq | DC-020 |

Conservar propietarios, identidad, extremos, multiplicidades, roles y Documentation de estas cuatro relaciones. No forman parte de las ocho visibles. Los Resultados oficiales exigen procedencia contextual conforme a su Documentation, aunque el modelo general admita 0..1. No retocar DC-014/DC-015/DC-020 ni sus referencias por ampliar un perfil compartido.

## 8. Construcción y comprobación

Guía conjunta VP (referencia de trabajo conservada en federacion-vela; no incluida en esta entrega). Dos clases completas en una entrega, con todas sus propiedades y la descripción enriquecida junto al elemento. Referencias pueden ocultar atributos sin alterar su perfil. Fecha/Enlace como tipos de cuatro colecciones; no cajas o asociaciones físicas obligatorias para dibujarlas.

**Diagrama — Descripción exacta, sustituir por el detalle actual:**

> Vista de convocatoria oficial y participación individual de Examen, ampliada con el hecho académico general opcional de cada participación mediante AlumnoExamenGeneral. Conserva condiciones publicadas, contexto administrativo y valoración general como responsabilidades diferenciadas. Admite seguimiento sólo general sin parciales ficticios; mantiene procedencia, fuente, condiciones, Fechas e histórico, sin inferir superación, situación académica final o efectos de una revisión.

**Perfil previsto:** dos clases completas, **47 atributos** (26/21), **ocho asociaciones** (cuatro existentes y cuatro nuevas) y **59 definiciones/HTML**: paquete, dos clases, atributos, ocho asociaciones y diagrama. Cuatro colecciones Derived/ReadOnly/Unique, dos id ReadOnly/Identification, dos created_at ReadOnly y dos activo=true. Booleanos opcionales sin inicial; sin operaciones nuevas.

Comprobar XMI/imagen actuales frente a la base: nombres, tipos, multiplicidades, flags, iniciales, roles/propietarios, Documentation textual y HTML y perfiles de referencias/vistas compartidas. Imagen para disposición y legibilidad; XMI para propiedades/documentación oculta sin pedir capturas adicionales. Diferencias concretas antes de pedir correcciones; después once criterios DC-000 §19 y diecisiete aspectos ARQ-000 §21.18.

## 9. Antecedentes y estado

La versión 0.1 Consolidada cerró dos clases sin atributos, cuatro asociaciones y la separación convocatoria/previsión/participación. Su referencia a seleccionar DC-013 era el siguiente paso estructural de septiembre, ya superado por su cierre integral actual. La ampliación 0.2 conserva esas clases, relaciones y definiciones; cambia el alcance de detalle de forma explícita, no declara reabierta su base. Corregido el enlace fuente–guía con nivel relativo adecuado; no cambio material por corregir la ruta.

DOM-003 1.25/DOM-004 1.16 coordinan seis usos documentales y los nuevos códigos; sin cargas. Estudio 0.1 En elaboración. Índice, inventario §26.522 y plan 0.46 §52 coordinados. No consolidar ampliación por preparar documentos, sin construcción/contraste final y revisión formal/global. Cierres anteriores y límite histórico de DC-003 conservados.


## 10. Primer contraste y ajuste localizado

**Antecedente cerrado:** el ajuste de nombre está corregido en la entrega final (§11). Las seis descripciones técnicas ya eran válidas y se conservan.

| Elemento existente | Valor actual | Corrección única |
|---|---|---|
| TituloConvocatoriaExamen.limites_conservacion | Nombre: limites_conversacion | Cambiar únicamente Nombre a limites_conservacion; conservar tipo string, multiplicidad 0..1 y descripción conforme |

Evidencia inspeccionada: **fav(7).xmi**, libfile_a973b48f7fc48191bf417b40ee70c10a, SHA-256 **da6a737aa55c87a3ac20e08a442e92b7c5c05e542c4a3a35e3d387ab533b148f**; imagen **DC-012 — Convocatorias y participación en Examen.jpg**, libfile_a9b9677dd11c81918fbf684ff1d7953e. Base de preparación fav(6).xmi, libfile_a78ff901573081918b3937e03612c713. No XMI modificado. La coincidencia del sufijo fav(7) con una exportación antigua no identifica el mismo archivo ni resuelve el límite histórico del XMI anterior inaccesible de DC-003.

**47 atributos** presentes (TituloConvocatoriaExamen 26, AlumnoActaConvocatoria 21), **ocho asociaciones** y **59 definiciones conformes en texto y HTML**, una vez armonizadas las seis descripciones técnicas con el patrón reutilizable vigente. Tipos, multiplicidades, visibilidad, iniciales y flags conformes: cuatro colecciones Derived/ReadOnly/Unique, dos id ReadOnly/Identification, dos created_at ReadOnly y dos activo=true; tres Boolean opcionales sin inicial. Sin operaciones añadidas.

Las seis Documentation de created_at/updated_at/deleted_at de ambas clases coinciden exactamente con las reutilizables de **DC-002 guía 1.4 §6.2** leídas y verificadas. La guía DC-012 1.1 había introducido otras redacciones compatibles; se normalizan ahora fuente/guía a las reutilizables que ya contiene el modelo. No son seis correcciones del usuario, no se ordena volver a pegarlas y no se alteran tipos, mutabilidad o contrato de conservación. Las otras 53 definiciones mantienen texto exacto. El atributo mal nombrado ya tiene descripción correcta.

Las ocho asociaciones conservan propietarios y extremos conformes; cuatro troncales con sus IDs previos y cuatro clasificaciones nuevas correctamente en Evaluacion. Roles, multiplicidades y Documentation conformes. Las **otras 83 clases y 250 asociaciones** conservan sus perfiles serializados completos normalizados frente a fav(6). Diez referencias verificadas (Acta, AlumnoActa, Titulo, Tipo, Fecha, Enlace, LugarExamen, AlumnoExamenModulo, AlumnoExamenMateria y RevisionResultadoExamen). Las cuatro relaciones externas de Resultados, revisión y lugar se conservan íntegras; no relación inesperada del alcance.

DC-014, DC-015 y DC-020 conservan la serialización normalizada completa de sus presentaciones, sin atribuir nuevas imágenes de esas vistas. La imagen de DC-012 permite leer perfiles, roles y multiplicidades y muestra el único error de nombre. No diferencia que justifique invertir, recrear o redistribuir asociaciones.

### 10.1. Identidades actuales

| Función | ID vigente | Propietario |
|---|---|---|
| titulo | ZwDAhQWGAqAkAyuz | Titulaciones |
| convocatoria_prevista | 7HEghQWGAqAkAyvR | Actas |
| alumno_acta | K9mghQWGAqAkAyv7 | Actas |
| convocatoria | rEzghQWGAqAkAywp | Evaluacion |
| tipo_convocatoria | 2bINFYWGAqAkAxc8 | Evaluacion |
| estado_convocatoria | IUjNFYWGAqAkAxdw | Evaluacion |
| estado_participacion | IUxtFYWGAqAkAxe6 | Evaluacion |
| situacion_admision | 0JCdFYWGAqAkAxf. | Evaluacion |

### 10.2. Formato de la guía y continuación

**Formato operativo restablecido por indicación expresa del responsable, 2026-11-04.** La guía anterior repetía propiedades por defecto y cambiaba el orden habitual, aumentando el trabajo de transferencia. Se restablece el patrón de DC-002 guía 1.4 §6.1–6.2 y NOM-004 §9.1: partir de la ventana conocida y enumerar sólo datos que introducir o cambiar, en orden **Nombre → Initial value si procede → Multiplicidad si difiere de 1 → Único de colección si corresponde → Tipo → Descripción → Derivado → ReadOnly → Identificación**. Casillas sólo cuando deban marcarse; no fila Marcas=ninguna, valor inicial vacío, multiplicidad 1 o listas de desmarcado por cada atributo. Descripción enriquecida junto al elemento y descripción documental inicial. Campos no citados conservan su valor por defecto; una corrección real de un elemento existente se indicará expresamente como excepción, sin repetir por rutina todos los defaults. Esta regla rige las próximas guías; no declara revisada o cambiada toda la familia.

Aplicar únicamente el cambio de nombre de la guía §7 y aportar XMI/imagen actualizados. No volver a pegar las 59 descripciones conformes. Fuente 0.3/guía 1.2 y estudio 0.2 coordinados; ampliación En elaboración hasta contraste y revisión formal/global. DOM-003 1.25/DOM-004 1.16 sin cambios.


## 11. Contraste final y revisión formal/global

**Evidencia final leída:** fav(8).xmi, libfile_e1bbf63766988191b9a18c481e2b5e48, SHA-256 **b883d08de380b7a896725c539018b8718d32f4c1777111753dc55d119ee079b2**; imagen DC-012 — Convocatorias y participación en Examen(1).jpg, libfile_b2f8635d27048191b20b6acd40ff8a8a. La primera entrega fav(7) y su observación quedan conservadas en §10. No se modifica XMI o imagen recibidos.

Dos clases completas, **47 atributos** (26/21), **ocho asociaciones** y **59 descripciones conformes en texto y HTML**. Nombre **TituloConvocatoriaExamen.limites_conservacion** corregido, con tipo, multiplicidad y descripción conservados. Frente a la primera entrega sólo cambia el perfil de TituloConvocatoriaExamen por ese nombre. Los seis textos técnicos reutilizables de DC-002 permanecen correctos y se conservan; fuente/guía normalizadas sin pedir volver a pegarlos.

Tipos, multiplicidades, flags e iniciales de los 47 atributos conformes; cuatro colecciones Derived/ReadOnly/Unique, dos id ReadOnly/Identification, dos created_at ReadOnly y dos activo=true. Tres Boolean opcionales sin inicial; sin operaciones añadidas. Ocho asociaciones con identidad, propietario, extremos, roles, multiplicidades y Documentation conformes; ninguna inversión o recreación requerida.

Las otras **83 clases y 250 asociaciones** conservan serialización completa normalizada respecto a fav(6).xmi. Diez referencias verificadas íntegramente y cuatro relaciones externas de Resultados/revisión/lugar preservadas. DC-014/DC-015/DC-020 mantienen serialización normalizada completa de presentaciones. Esta comprobación no atribuye nuevas imágenes de esas vistas. La imagen final de DC-012 muestra perfiles, referencias y relaciones con nombres y multiplicidades legibles.

La guía conserva las 59 definiciones exactas de la fuente, pero sus pasos se han reordenado según **Nombre → Initial value si procede → Multiplicidad distinta de 1 → Único de colección cuando corresponda → Tipo → Descripción → Derivado → ReadOnly → Identificación**. Sólo se enumeran campos a introducir/cambiar y casillas a marcar. Ninguna ficha repite Valor inicial vacío, Multiplicidad 1, Marcas ninguna o listas de desmarcado. Descripción enriquecida junto a cada elemento y descripción documental al principio. Criterio explícito para las próximas guías, acorde a DC-002 y NOM-004 §9.1.

### 11.1. Revisión formal DC-000 §19

| Criterio | Resultado y evidencia |
|---|---|
| Fuentes vigentes | Conforme: responsabilidades de §§1–7, CU-016/061/062/063, PRC-006 y fuentes RF/RN/DOM trazadas; histórico contrastado sin traslado automático. |
| Sin duplicados | Conforme: dos clases existentes, 47 propiedades y ocho asociaciones, sin copias de referencias. |
| Paquetes propietarios | Conforme: clases y cuatro clasificaciones nuevas en Evaluacion; cuatro troncales conservan sus propietarios; Tipo no se mueve. |
| Nombres y representación | Conforme: typo corregido; PascalCase/snake_case y tipos existentes, roles/multiplicidades legibles. |
| Asociaciones y multiplicidades | Conforme: ocho asociaciones de §5 y cuatro externas de §7 con semántica y restricciones contextuales conservadas. |
| Generalizaciones justificadas | No aplicable: el bloque no introduce generalizaciones. |
| Sin persistencia prematura | Conforme: no FK escalares duplicadas, DDL, índices, claves físicas o unicidad universal impuestos. |
| Omisiones visuales | Conforme: referencias reutilizadas, tipos de colección y responsabilidades externas delimitadas; sin representación oficial de lugares inventada. |
| Documentation suficiente | Conforme: 59 textos/HTML; hechos administrativos, condiciones, tasa, Resultado e histórico diferenciados; seis técnicos reutilizables normalizados. |
| Markdown y Visual Paradigm | Conforme: perfiles y relaciones comparados con XMI/imagen final; 59 descripciones coinciden entre fuente/guía y modelo. |
| Índice de familia | Conforme: fila DC-012 y continuidad reflejan ampliación integral Consolidada y siguiente bloque seleccionado. |

### 11.2. Revisión global ARQ-000 §21.18

| Criterio | Resultado y evidencia |
|---|---|
| Propósito | Conforme: convocatoria oficial y participación administrativa/académica individual. |
| Alcance | Conforme: dos perfiles, ocho relaciones; no cierre global de evaluación, economía o lugares. |
| Estructura | Conforme: descripción inicial, índice, clases completas, relaciones, contratos, contraste y revisión. |
| Coherencia interna | Conforme: previsión, inscripción, admisión, presentación, tasa y Resultado mantienen significado propio. |
| Coherencia con documentos | Conforme: DC-003/005/013/014/015/020 y DOM-003 1.25/DOM-004 1.16 conservados sin cambio funcional. |
| Referencias | Conforme: fuentes y límites históricos identificados; primer contraste queda antecedente cerrado. |
| Enlaces y rutas | Conforme: enlaces fuente–guía/estudio y anclas de revisión coordinados en ubicaciones activas. |
| Dependencias | Conforme: Titulo, Acta, AlumnoActa y mecanismos transversales reutilizados; responsabilidades externas conservadas. |
| Terminología | Conforme: nombres del dominio y de VP; tipo de convocatoria distinto de identidad oficial, sin Examen o IntentoExamen artificiales. |
| Pendientes | Conforme: ningún ajuste material pendiente del alcance; detalle logístico, selección, validación e histórico recuperable siguen sus fases. |
| Ejemplos | Conforme: no escala, plazo, tasa, transición o obligatoriedad universal inventados por costumbre. |
| Estado | Conforme: fuente/guía previamente Consolidadas conservan estado con ampliación revisada; estudio En elaboración. |
| Versión | Conforme: fuente 0.4/guía 1.3, estudio 0.3 y plan 0.50 coordinados. |
| Fecha de revisión | Conforme: 2026-11-04. |
| Trazabilidad | Conforme: evidencias con IDs/hash, ajuste cerrado y normalización técnica de fuente/guía registrados. |
| Normas aplicables | Conforme: DC-000 §19, ARQ-000 §21.18 y patrón operativo NOM-004 §9.1/DC-002 reevaluados. |
| Estructura del repositorio | Conforme: fuente en documentacion/07-diseno/DC-diagramas-clases/, guía en documentacion/implementacion/visual-paradigm/diagramas-clases/ y estudio en documentacion/00-gobierno/. |

### 11.3. Cierre y límites

**Cierre 2026-11-04:** diez criterios DC conformes y uno no aplicable; diecisiete aspectos globales revisados. Ampliación integral **Consolidada**, fuente **0.4** y guía **1.3**. Sin ajustes materiales pendientes; no nueva imagen/XMI exigidos por este cierre documental. Se conserva el criterio de formato para próximas guías y se acepta el modelo construido sin repetir Documentation o invertir asociaciones.

Estudio **0.3 En elaboración**, sin consolidación por arrastre. DOM-003 **1.25**/DOM-004 **1.16** conservados sin cambios funcionales o cargas. RF-000/DOM-002 mantienen revisión propia. Normalización/equivalencia, validadores, selección contextual de Tipo, tarifas si requieren identidad, representación oficial de lugares y distinción recuperable asignado/efectivo mantienen los pendientes de §§6–7 antes de datos/uso real. Los textos o Auditoria no ejecutan conservación recuperable. No código, datos, integración, nueva regla legal o despliegue acreditados por este cierre.

Permanece el límite del XMI anterior inaccesible de DC-003. Los nuevos fav(7)/fav(8) son evidencias identificadas por contenido e ID; no sustituyen aquel archivo ni acreditan comparación histórica que no se pudo realizar.



## 12. Estudio previo del Resultado general de Examen

**Estado del estudio: preparación concluida — 2026-11-15; perfil construible en §13 y guía §9.** Este apartado estudia una ampliación; no sustituye los perfiles construidos de DC-012/DC-014/DC-015 ni constituye todavía una guía de construcción. La base de convocatoria y participación conserva su cierre. No hay instrucción para modificar Visual Paradigm en esta fase.

### 12.1. Necesidad funcional y fuentes

DOM-003 §8.19 ya exige conservar un Resultado general vigente perteneciente a una participación concreta: conceptualmente AlumnoActaConvocatoria 1 — 0..1 Resultado general de Examen. RF-EVA-003/007/008 y RN-EVA-003/005/011/012/013, ahora en catálogos 1.0 Consolidados, distinguen participación, Resultado, sucesión de convocatorias y revisión. CU-017 1.2 §§2/4/5 admite recibir y registrar únicamente el general, detalle parcial o combinación compatible según Configuracion y fuente. PRC-006 §2.6 separa expresamente participación y valoración. DC-014 §1 y DC-015 §3.14 conservan el pendiente de representación o derivación del general.

Por tanto, debe poder conservarse una valoración general acreditada aun sin módulos o materias registrados. La falta de detalle no permite concluir no apto ni fabricar unidades evaluadas. Si no existe valoración suficiente, la participación puede permanecer sin Resultado: inscripción, admisión, presentación o no presentación no lo crean por sí solas.

### 12.2. Contraste material e histórico

Base leída, sin editar: upload/fav(6).xmi, SHA-256 b545043e456244fcc81db5d1e2123c8d1b7acea2b99f683dd642eb3079cfa2c6. Se identifican 88 clases en esta entrega; el sufijo del archivo no es una incidencia. AlumnoActaConvocatoria conserva 21 atributos, AlumnoExamenModulo 21, AlumnoExamenMateria 24 y RevisionResultadoExamen 25. No aparece una clase denominada AlumnoExamenGeneral o ResultadoGeneral y la participación no contiene un atributo de valoración general. Esta observación material se interpreta con las reservas expresas de las fuentes, sin deducir responsabilidades sólo de nombres.

| Antecedente contrastado | Intención recuperada y decisión del estudio |
|---|---|
| Atributos_Unificados, clase 08 AlumnoActa, §12.2 | resultado_final_id enlazaba Tipo 200010 en la matrícula. Recuperar la intención de conocer una valoración; no restaurar una única calificación mutable para todas sus convocatorias ni sus FK/UK físicas. |
| Relaciones_Unificadas, ficha AlumnoActa | El vínculo de resultado_final_id con Tipo no identifica por sí solo la participación que produjo la valoración. No importarlo como solución suficiente al contexto vigente. |
| Documentacion-Unificada, ficha AlumnoActa | Resultado final académico del alumno en el Acta no equivale necesariamente al general de un Examen concreto. Mantener separada la situación académica global. |
| Metodos-Unificado, AlumnoActa puedeAnularse/puedeFinalizarse/estaApto | Recuperar la necesidad de consultar antecedentes y condiciones. No copiar operaciones, reglas de cierre o aptitud global basadas sólo en resultado_final_id. |
| Fichas históricas de AlumnoExamenModulo/Materia | La puntuación global de una unidad parcial no es el Resultado general del Examen. No crear un módulo ficticio que lo represente. |

El histórico aporta estas intenciones; no acredita una antigua clase equivalente al concepto concreto propuesto ni obliga a recuperar un esquema de datos.

### 12.3. Alternativas comparadas

| Alternativa | Valoración |
|---|---|
| Conservar un único resultado_final en AlumnoActa | Insuficiente para distinguir participaciones sucesivas; además mezcla Resultado de Examen y situación final de la matrícula. Descartada como solución del general de una convocatoria. |
| Derivar siempre el general de los parciales | Insuficiente para CU-017 A1 y la modalidad sólo final. Una derivación concreta puede existir si su regla, datos y procedencia la justifican, pero no sustituye el general recibido sin desglose ni constituye promedio/aprobado universal. |
| Añadir valoración y todo su contexto a AlumnoActaConvocatoria | Técnicamente posible, pero agrupa el hecho administrativo con un hecho académico opcional que requiere fuente, condiciones, Fechas y evolución propios. Un único Tipo sin ese contexto no resuelve el pendiente. No se elige esta ampliación de responsabilidad de la participación. |
| Representar AlumnoExamenGeneral como clase concreta de Evaluacion | Recomendada: conserva el hecho académico general y su procedencia, aun sin parciales, sin convertirlo en estado administrativo o en superclase de todos los Resultados. Permite un perfil completo con límites propios. |

### 12.4. Recomendación y contrato que deberá detallar el perfil

Se recomienda AlumnoExamenGeneral como responsabilidad concreta de la valoración general de Examen correspondiente a exactamente una AlumnoActaConvocatoria. Cada participación podrá tener cero o un hecho general conservado con su evolución; esto no autoriza múltiples generales vigentes para la misma participación ni elimina la historia de revisiones. Una participación posterior puede conservar su propio general sin sustituir el anterior.

La clase se justifica por su fuente académica, condiciones, valoración, contexto temporal y evolución propios. No se propone por simetría de nombres con módulos/materias. No es una clase general Resultado, Examen o IntentoExamen, ni herencia nueva, Requisito satisfecho o situación académica final. La pertenencia a AlumnoActa y convocatoria se obtiene del contexto de participación; no se añaden referencias redundantes por rutina.

La valoración se clasificará mediante el uso de Tipo responsable de Resultados de Examen, previa comprobación de admisión contextual; sus códigos/opciones no se redefinen aquí. Puntuación sólo si consta y tiene escala/criterio suficientes, sin inventar nota numérica para una calificación publicada. La ausencia no significa cero, no apto, pendiente o no presentado. El perfil deberá separar Resultado conocido de seguimiento aún sin valoración cuando éste esté justificado.

Fuente, condiciones históricamente recuperables, fundamento de la valoración y límites deberán ser suficientes para interpretar lo conservado. Las Fechas propias del hecho utilizarán Fecha/Tipo; las referencias documentales utilizarán Enlace. No copiar automáticamente la Fecha de examen, publicación o presentación a una Fecha de valoración sin interpretar su significado. No son timestamps técnicos ni duplicaciones de todas las Fechas administrativas.

La modalidad efectiva de Empresa se resuelve antes de exigir el nivel de detalle, conservando las condiciones aplicadas cuando proceda. La Configuracion no cambia las reglas de evaluación ni convierte un agregado interno en un Resultado oficial. La coexistencia de general y parciales exige coherencia según fuente y criterios del hecho; no suma, media o regla universal de aprobación. Un aprobado parcial reconocido posteriormente conserva origen y decisión responsables, sin copiarlo como una nueva evaluación para completar el general.

RevisionResultadoExamen conserva la actuación responsable de revisión. Su asociación actual a la participación permite identificar el ámbito general mediante dato_afectado suficientemente determinado; no se añade por anticipado una relación directa a la clase propuesta ni se presupone que el registro aplica efectos. El perfil deberá verificar identificación inequívoca del antecedente general y su evolución recuperable antes de decidir si hace falta otra referencia. Datos previo/propuesto/posterior y confirmación sin cambio siguen diferenciados. No reescribir el general inicial como si siempre hubiese tenido la última valoración.

Identidad/equivalencia, selección de Tipo, restricciones del general por participación, revalidación, concurrencia, integridad y conservación histórica deberán concretarse antes de operaciones reales. Desactivar un registro no revoca un Resultado oficial, restaura el anterior o habilita otro general para eludir duplicación. No se elige ahora una tabla de versiones, FK/UK, ORM o transacción.

### 12.5. Casos de aceptación del futuro perfil

1. General acreditado sin parciales: conservarlo sin módulos o materias ficticios.
2. Participación sin valoración: no fabricar Resultado por inscripción, presentación o ausencia de desglose.
3. Otra convocatoria: Resultado independiente con su propia procedencia, sin sobrescribir el anterior.
4. Mismo hecho general ya conservado: reconocer equivalencia sin duplicación; contradicción exige tratamiento responsable.
5. General y detalle compatibles: conservar ambos sin cálculo universal ni duplicación del hecho.
6. Incompatibilidad entre niveles o fuente esencial insuficiente: no afirmar una combinación académica válida.
7. Revisión que confirma o cambia: conservar antecedente, decisión, dato posterior y efectos conocidos sin nueva participación ficticia.
8. Cambio posterior de Configuracion, fuente o estructura: recuperar condiciones del hecho; no recalcular silenciosamente el pasado.
9. Registro inactivo o acceso insuficiente: no deducir inexistencia, permiso de duplicación o revocación oficial.

Son casos para contrastar el perfil y su futura realización, no pruebas ejecutadas sobre código.

### 12.6. Documentos afectados y siguiente actuación

DC-012 es el punto de entrada de este estudio por la procedencia de participación; todavía no cambia sus 47 atributos, ocho asociaciones o guía 1.3. La vista definitiva que muestre la nueva responsabilidad se decidirá al preparar el perfil, sin asignar ahora otro número DC. DC-014 conserva los Resultados parciales y DC-015 las revisiones; se revisarán únicamente sus referencias y apariciones que resulten afectadas por el diseño final. No reconstruir lo conforme.

Antes de construir: coordinar la denominación y responsabilidad en DOM-003, comprobar el uso de Tipo en DOM-004 y preparar la clase completa y sus relaciones, con multiplicidades, atributos, defaults, restricciones y Documentation junto a cada elemento conforme a NOM-004. Después se dispondrá de una guía construible y se realizará contraste XMI/JPG y revisión formal/global. No se modifica ahora el catálogo funcional 1.0 o CU-017/DA-016 por esta propuesta de representación.


## 13. Perfil completo de AlumnoExamenGeneral

**Situación vigente — 2026-11-15:** perfil de AlumnoExamenGeneral preparado para DC-012: una clase nueva, 19 atributos, dos asociaciones y 23 descripciones propias coincidentes en fuente/guía, incluida la actualización del diagrama. Fuente DC-012 1.2/guía 1.4: base Consolidada; ampliación del Resultado general En elaboración hasta construcción, contraste XMI/JPG y revisión formal/global. DOM-003 1.54/DOM-004 1.42 coordinados. RF-000/DOM-002 conservan 1.0 Consolidado. Inventario §26.688; plan §214.

### 13.1. Alcance, clase y atributos completos

Añadir una Class concreta AlumnoExamenGeneral en Clases::Academico::Evaluacion; sin operaciones. La decisión desarrolla el estudio de §12 y DOM-003 §8.19 sin modificar las dos clases ya construidas.

**Descripción de la clase — introducir:**

> Conserva el hecho evaluativo general de Examen de una única AlumnoActaConvocatoria, con valoración conocida o seguimiento justificado, fuente, condiciones, Fechas e histórico suficientes para interpretarlo. Puede existir sin Resultados de módulos o materias y no sustituye el Estado de participación, la situación académica final, el reconocimiento posterior o la obtención del Titulo. Las revisiones conservan la evolución del mismo hecho sin crear otra participación.

| Atributo | Tipo | Multiplicidad | Inicial | Casillas a marcar |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_evaluacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| puntuacion | decimal | 0..1 | — | — |
| escala_puntuacion | string | 0..1 | — | — |
| criterio_evaluacion | string | 0..1 | — | — |
| fundamento_resultado | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| limites_efectos | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_resultado | Fecha | 0..* | — | Derived, ReadOnly, Único de colección |
| enlaces | Enlace | 0..* | — | Derived, ReadOnly, Único de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

#### 1. id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### 2. contexto_evaluacion

> Hecho general de Examen y alcance conservados para la participación de origen. Distingue valoración recibida, determinación sustentada y seguimiento aún sin valoración cuando esté justificado; no confunde el general con un módulo, materia, presentación o situación académica final.

#### 3. referencia_condiciones

> Referencia suficiente y recuperable a estructura, modalidad efectiva de Empresa, ámbito, criterios y demás condiciones aplicadas al hecho. Conserva el contexto temporal relevante y no reconstruye el pasado desde la configuración o estructura actuales.

#### 4. referencia_fuente

> Procedencia identificable y recuperable de la valoración o información conservada, mediante publicación, Documento u otra evidencia admitida. Una referencia textual o Enlace no acredita autenticidad o suficiencia; una fuente esencial indeterminada impide afirmar un Resultado acreditado.

#### 5. puntuacion

> Puntuación general conocida cuando la fuente y escala aplicables la utilicen. Ausencia no equivale a cero, no apto o pendiente. No se obtiene mediante suma o promedio de parciales sin regla suficiente ni se copia de otra participación.

#### 6. escala_puntuacion

> Escala, unidad, rango y significado necesarios para interpretar la puntuación general, directamente o mediante referencia recuperable. Debe ser suficiente cuando se conserve puntuacion; no escala numérica, máximo o redondeo universales.

#### 7. criterio_evaluacion

> Criterios aplicados para interpretar o determinar la valoración general cuando sean necesarios, con fuente y contexto suficientes. Distingue valoración publicada de cálculo interno sustentado; no introduce reglas académicas, ponderaciones o equivalencias por decisión del registrador.

#### 8. fundamento_resultado

> Significado y justificación de la valoración general conocida, incluida su provisionalidad cuando corresponda. Necesario en contenido suficiente cuando se informe una calificación mediante Tipo o se afirme una valoración numérica interpretable; no convierte ausencia, exención o no presentación en una calificación obtenida.

#### 9. fundamento_registro

> Fundamento suficiente del alta de este hecho general o del seguimiento expresamente justificado. Registrar el mismo hecho otra vez no crea otra identidad; la rectificación de una valoración ya conservada sigue la actuación de revisión responsable.

#### 10. limites_conservacion

> Alcance y límites conocidos de la información y evolución recuperables. No sustituye fuente o condiciones esenciales ni justifica sobrescribir antecedentes; una referencia al dato mutable actual no conserva por sí sola el pasado.

#### 11. limites_efectos

> Reservas conocidas para utilizar esta valoración en decisiones posteriores. Conservar un general favorable no acredita automáticamente requisitos restantes, reconocimiento en otro contexto, situación académica final u obtención del Titulo.

#### 12. incidencias

> Insuficiencias, contradicciones o dificultades pertinentes sobre la fuente, valoración, niveles de detalle o evolución del hecho. No las resuelve fabricando una calificación o escogiendo automáticamente el dato más favorable.

#### 13. fechas_resultado

> Colección derivada de Fechas cuyo único elemento asociado es este hecho general. Distingue publicación de Resultado y determinación de valoración general cuando correspondan, con Tipo, fuente, precisión y contexto. No copia automáticamente las Fechas de participación o revisión ni exige una Fecha de cada función.

**Fechas — junto a fechas_resultado.** Uso 222800, padre explícito 220. Publicación reutiliza 2228000008; se añade 2228000014 — Determinación de valoración general de Examen, con padre explícito 222800. Distingue el momento sustentado de la valoración de su publicación y del momento técnico de registro. Cero o múltiples Fechas conocidas, no una de cada hoja obligatoria, unicidad universal por Tipo o secuencia deducida de códigos. La Fecha de realización del examen se consulta en la participación/fuente responsable; no se copia automáticamente al general. Las Fechas de RevisionResultadoExamen pertenecen a la actuación de revisión, no se reasignan aquí.

#### 14. enlaces

> Colección derivada de Enlaces cuyo único elemento asociado es este registro, para localizar sus fuentes y soportes pertinentes. No duplica Documento, crea URL escalar o acredita autenticidad, suficiencia o evolución histórica por la mera referencia.

#### 15. observaciones

> Información complementaria pertinente del hecho general. No sustituye participación, fuente, condiciones, fundamento de la valoración, actuación de revisión o histórico exigible.

#### 16. activo

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no anula la valoración, restaura un dato anterior, habilita otro general para eludir su identidad o elimina referencias e histórico.

#### 17. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### 18. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### 19. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 13.2. Asociaciones completas

Añadir las dos Association ordinarias siguientes, propietario **Evaluacion**. Los roles se escriben junto al extremo indicado; dibujar desde un lado u otro no invierte su significado.

#### 1. AlumnoActaConvocatoria — AlumnoExamenGeneral

**Nombre de asociación:** `resultadoGeneral`.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActaConvocatoria | participacion | 1 |
| AlumnoExamenGeneral | resultado_general | 0..1 |

**Descripción exacta — introducir:**

> Relaciona el hecho general de Examen con exactamente una participación de origen. Cada AlumnoActaConvocatoria puede conservar cero o un AlumnoExamenGeneral, independiente de sus Resultados parciales. La restricción conserva la identidad del mismo hecho general, incluidos registros no disponibles; una revisión evoluciona ese hecho con sus antecedentes, sin duplicarlo o crear una nueva participación.

#### 2. AlumnoExamenGeneral — Tipo

**Nombre de asociación:** `resultado`.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoExamenGeneral | resultados_generales_por_resultado | 0..* |
| Tipo | resultado | 0..1 |

**Descripción exacta — introducir:**

> Clasifica opcionalmente la valoración académica general mediante un Tipo admitido para Resultados de Examen. Cuando exista calificación categórica, se conserva exactamente una valoración sustentada y sin valor inicial. Ausencia no significa pendiente, no apto, no presentado o exento; la selección contextual no concede autorización ni acredita por sí sola una evaluación.

**Tipo de Resultado — junto a la asociación resultado.** Uso 200010, padre explícito 200. Admisión inicial: 2000100001 apto y 2000100002 no_apto cuando la fuente los sustente; 2000100003 pendiente sólo como valoración expresamente provisional, no por ausencia. 2000100004 no_presentado y 2000100005 exento permanecen en el catálogo pero no son calificaciones obtenidas de este uso. Sin Initial value, profundidad fija o nueva hoja. Selección contextual según DC-031; una categoría no acredita una evaluación.


### 13.3. Contratos y restricciones

1. Clase nueva concreta en Clases::Academico::Evaluacion, sin herencia, agregación/composición u operaciones UML. Reutilizar los clasificadores actuales. No crear Resultado, Examen o IntentoExamen generales ni un módulo ficticio.
2. Exactamente una participación por general y como máximo un hecho general por participación, incluso si existe un registro inactivo o eliminado lógicamente. La aplicación debe garantizar identidad/equivalencia; no declarar implementada una UK por la multiplicidad UML. AlumnoActa y convocatoria se obtienen de la participación, sin relaciones directas redundantes.
3. Para CU-017 se requiere una valoración inicial suficientemente acreditada: calificación categórica mediante resultado o puntuación interpretable con escala/criterios/fundamento suficientes. Una puntuación no produce apto automáticamente. Un seguimiento justificado sin valoración puede conservarse con contexto suficiente, pero no se comunica como Resultado académico ya registrado por CU-017.
4. contexto_evaluacion, referencia_condiciones, referencia_fuente y fundamento_registro requieren contenido suficiente, no blanco ni etiquetas opacas que eludan información esencial. Fundamento_resultado se exige por contenido cuando se afirma valoración, aunque el atributo admita ausencia en seguimiento sin valoración.
5. Resolver modalidad efectiva de Empresa y compatibilidad con fuente/estructura antes de exigir general o detalle. No habilitar una modalidad por existir la clase. Sólo final no fabrica parciales; combinado compatible no combina Resultados de convocatorias distintas ni impone media, suma o aprobado universales.
6. Tipo del general y puntuación son dimensiones distintas; usar hojas admitidas de 200010 sin copiar opciones en columnas o Boolean. No presentado, exención, condición pendiente de un trámite, restricción de acceso y activo no sustituyen la valoración académica.
7. Una participación posterior conserva otro general. Un duplicado equivalente no crea nuevo registro; conflicto o contexto esencial incierto impide afirmar un registro válido. Una calificación posterior para el mismo hecho requiere evolución trazable, no alta ficticia para eludir revisión.
8. RevisionResultadoExamen mantiene exactamente su participación y objetivo general o parcial exclusivo. El ámbito general debe identificar este hecho/antecedente suficientemente mediante su contexto recuperable; no se añade una relación nueva por rutina. Ante ausencia de general real no fabricar revisión del Resultado inexistente. Registrar la actuación no aplica efectos por sí solo.
9. Conservar datos previos/posteriores, condiciones y aplicación conocida mediante el mecanismo responsable antes de modificar valoraciones reales. Strings, Fechas, Enlace, timestamps y Auditoria no implementan versiones o atomicidad. No reconstruir el pasado leyendo sólo la fila actual ni reescribir participaciones anteriores.
10. Fecha y Enlace son colecciones derivadas con único propietario AlumnoExamenGeneral; se admite el discriminador lógico alumno_examen_general para sus referencias conjuntas. Su registro controlado, existencia, pertenencia, autorización e histórico deben implementarse/verificarse antes de operaciones. No añadir entidad_type/entidad_id a esta clase ni asociaciones directas a Fecha/Enlace.
11. Puntuación no tiene inicial, escala o máximo universales. Las elecciones de cálculo que procedan se resuelven desde Configuracion con su contrato y condiciones; no transforman la fuente oficial o importan política monetaria. No pruebas ejecutables o algoritmo académico acreditados por estos atributos.
12. activo y deleted_at no revocan una decisión oficial, borran antecedentes, reactivan otro registro o autorizan otro general. El Resultado no satisface automáticamente todos los Requisitos, el Acta o Titulo. Reconocimiento y situación académica permanecen en sus actuaciones responsables.

### 13.4. Diagrama y Documentation actualizada

Conservar nombre DC-012 — Convocatorias y participación en Examen. Añadir la clase y sus dos asociaciones; conservar cajas y referencias existentes. Sustituir únicamente la descripción del diagrama por:

> Vista de convocatoria oficial y participación individual de Examen, ampliada con el hecho académico general opcional de cada participación mediante AlumnoExamenGeneral. Conserva condiciones publicadas, contexto administrativo y valoración general como responsabilidades diferenciadas. Admite seguimiento sólo general sin parciales ficticios; mantiene procedencia, fuente, condiciones, Fechas e histórico, sin inferir superación, situación académica final o efectos de una revisión.

### 13.5. Preparación, verificación y alcance

Perfil nuevo: 19 atributos, dos asociaciones, cero operaciones y **23 textos propios** (clase, atributos, asociaciones y diagrama actualizado), idénticos en fuente y guía §9. Conjunto visible esperado: tres clases propias, 66 atributos, diez asociaciones y 81 textos contando el paquete reutilizado; no volver a pegar los textos conservados. Sólo nuevas colecciones fechas_resultado/enlaces Derived/ReadOnly/Unique; id ReadOnly/Identification, created_at ReadOnly y activo=true.

DOM-003 1.54 y DOM-004 1.42 coordinan concepto y dos usos de Tipo, con un nuevo código temporal explícito. Preparación documental contrastada con el estudio vigente/histórico, fuente de los parciales, CU-017 1.2 y NOM-004. No se declara construcción, HTML del modelo, carga de Tipo o mecanismo ejecutable conformes. Después de construir, contrastar XMI/JPG, relaciones incidentes y perfiles externos; registrar revisión formal/global antes de cerrar esta ampliación. Mantener intactos los IDs existentes, DC-014/DC-015/DC-020 y otras vistas salvo apariciones realmente afectadas.


## 14. Contraste final y cierre de AlumnoExamenGeneral

**Situación vigente — 2026-11-15:** ampliación de AlumnoExamenGeneral en DC-012 **Consolidada**, fuente 1.3/guía 1.5 tras contraste final y revisión formal/global. Tres clases propias, 66 atributos, diez asociaciones y **81 descripciones/HTML conformes**. Corregida la única descripción pendiente del diagrama; 88 clases y 311 asociaciones anteriores conservadas. DOM-003 1.55/DOM-004 1.43 y RF-000 1.1 coordinan la referencia al perfil ya construido; DOM-002 mantiene 1.0. Pendientes ejecutables conservan sus fuentes. Inventario §26.689; plan §215.

**Evidencias:** JPG DC-012 — Convocatorias y participación en Examen(2).jpg, libfile_6c83c06133108191b5c33ea8a8469243; primer XMI fav(7).xmi, libfile_cf82115f1ef881918a937c89647ec849, SHA-256 b45e3014cb962474d5a182c50067c3ea23255ee99f1a6c1e4d37de681b441c43; XMI final fav(8).xmi, libfile_5fa7460d46808191b392dedffd0bffb4, SHA-256 d1d33388708907ac70a5c2db54be2955b1acdc261e54d88aaecd985fcfaece87. Los sufijos son identificadores de entrega, no incidencias de nomenclatura. No se ha editado el XMI.

El primer contraste encontró únicamente la descripción antigua del diagrama: 80/81 textos/HTML conformes. La última entrega la corrige y alcanza 81/81. Entre fav(7) y fav(8) no cambia ningún perfil de clase o asociación. El JPG previo sigue siendo evidencia de la estructura visible: la corrección de Documentation no requiere regenerarlo para mostrar la misma disposición.

La clase nueva pnL3B4WGAqAkA4eq contiene exactamente 19 atributos, cero operaciones y las propiedades previstas; las asociaciones Wi3fB4WGAqAkA4hF y k0y_B4WGAqAkA4hl tienen roles/extremos/propietarios conformes. Se conservan 88 clases y 311 asociaciones completas respecto de fav(6), sin líneas incidentes inesperadas. Modelo completo final: 89 clases y 313 asociaciones.

Las vistas ajenas no presentan cambios semánticos por este bloque: una marca apmLastModified en «Incorporar un Alumno a un Acta Detalles», 21 captionBounds en DC-000 y el estado de ventana amaximized de DA-101 son diferencias de presentación/metadatos observadas frente a la base; no cambios de nodos, flujos, clases o asociaciones. No se pide corregirlas.

### 14.1. Revisión formal DC-000 §19

| Criterio | Resultado y evidencia |
|---|---|
| Fuentes vigentes | DOM-003 §8.19, RF/RN consolidados, CU-017 y estudio vigente/histórico sustentan la clase. |
| Sin duplicación | Una clase concreta nueva con identidad propia; no módulo ficticio o superclase Resultado. |
| Paquetes propietarios | Clase y dos asociaciones en Evaluacion; Tipo permanece en Clasificacion. |
| Nombres y representación | PascalCase/snake_case y tipos/multiplicidades/flags conformes; defaults únicamente prescritos. |
| Asociaciones y multiplicidades | Participación 1/general 0..1 y resultado Tipo 0..1; roles, propietarios y agregación conformes. |
| Generalizaciones | No aplicable: no se añaden generalizaciones. |
| Sin persistencia prematura | No FK/UK físicas, tablas, ORM o motor añadidos; restricciones e integridad son contratos por realizar. |
| Omisiones visuales | JPG muestra clase completa y relaciones; Fecha/Enlace son colecciones transversales, sin líneas directas omitidas ficticiamente. |
| Documentation suficiente | 81/81 textos/HTML conformes, incluidos 23 nuevos/actualizados; sin secreto, resultado o permiso inventados. |
| Fuente y Visual Paradigm | XMI final verifica 19 atributos nuevos, dos asociaciones y descripción corregida; base anterior conserva perfiles completos. |
| Índice de familia | README refleja fuente 1.3/guía 1.5 y ampliación cerrada con pendientes de realización diferenciados. |

### 14.2. Revisión global ARQ-000 §21.18

| Criterio | Resultado y evidencia |
|---|---|
| Propósito | General académico concreto separado de participación, parciales y situación final. |
| Alcance | Perfil completo construido; no gestión ejecutable o integración oficial acreditadas. |
| Estructura | Fuente/guía e índices coordinados; modificaciones en sus apartados responsables. |
| Coherencia interna | Cero o un general por participación; valoración y puntuación opcionales interpretables; revisión no crea intento ficticio. |
| Coherencia externa | DOM-003/004 y RF actualizados compatible; CU-017/DA-016 conservan su comportamiento y cierre. |
| Referencias | Fuentes, estudio, evidencias y perfiles anteriores identificados; no pendiente de representación UML presentado como abierto. |
| Enlaces/rutas | Rutas de DC, guía, dominio y gobierno conservadas; anclas de cierre añadidas y comprobadas. |
| Dependencias | Fecha/Enlace/Tipo y participación reutilizados; revisión mantiene relación y ámbito; sin asociación directa redundante. |
| Terminología | Participación, general, calificación, fuente, revisión, efecto y aptitud final diferenciados. |
| Pendientes | Sólo realización futura delimitada: identidad/equivalencia, validadores, integridad, concurrencia, historia recuperable y aplicación de efectos. |
| Ejemplos | Sólo general sin parciales ficticios y casos de revisión/coherencia conservan reglas; ninguna fórmula universal nueva. |
| Estado | Base y ampliación Consolidadas tras contraste y revisión; el estudio conserva su naturaleza de antecedente. |
| Versión | Fuente 1.3/guía 1.5; DOM-003 1.55, DOM-004 1.43, RF-000 1.1 Consolidados, sin segunda primera versión. |
| Fecha | Revisión final 2026-11-15, antecedentes y evidencias anteriores conservados. |
| Trazabilidad | Primer contraste identifica único ajuste; última exportación lo cierra. Registro funcional y Auditoria siguen distintos. |
| Normas | DC-000 §19, ARQ-000 §21.18 y NOM-004 aplicados a perfil/guía/Documentation y contraste; no norma legal nueva. |
| Estructura activa | Mismos documentos responsables, sin diagrama o archivo principal nuevo por el cierre; sin código/ERD/publicación. |

### 14.3. Decisión y límites

Se consolida el perfil UML delimitado de AlumnoExamenGeneral, no el registro ejecutable de Resultados. Antes de operaciones reales deben concretarse y verificarse identidad/equivalencia y unicidad contextual, admisión e integridad de referencias Fecha/Enlace/Tipo, validadores de valoración y coherencia, concurrencia, conservación histórica recuperable y aplicación de efectos de revisión. El Resultado general ya tiene representación construida; su persistencia e historia no quedan implementadas por strings, colecciones o ReadOnly. No se acredita carga de 2228000014, código, integración oficial, fórmulas, autorización ejecutada o nueva regla legal.

La revisión compatible cierra esta ampliación de una fuente ya Consolidada; no reabre perfiles ajenos o requiere una nueva primera consolidación. Fuente y guía tienen constancia de cierre y el índice queda coordinado. Los apartados de preparación anteriores conservan su procedencia; este apartado y el alcance inicial expresan el estado vigente.

## 15. Coordinación con lugares de examen — 2026-11-22

El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio.

| Persistencia | Elemento de origen | Fuente responsable |
|---|---|---|
| lugares_examen | Clase LugarExamen; perfil vigente de 25 atributos, con cinco colecciones derivadas | DC-020 §16 |
| lugares_examen_equipamientos | Asociación equipamientoDeclarado entre LugarExamen y Tipo, N:M | DC-020; no clase nueva |
| alumnos_acta_convocatorias.lugar_examen_id | Asociación lugarExamen entre AlumnoActaConvocatoria y LugarExamen | DC-020/DC-012 |
| actas.lugar_examen_previsto_id | Asociación lugarExamenPrevisto entre Acta y LugarExamen | Decisión funcional de 22/11/2026; ampliación DC-020 |

Las referencias de navegación clase–ERD y ERD–clase representan la misma correspondencia. No duplican asociaciones UML ni claves externas. CU-064 y DA-063 justifican el registro y la reutilización; CU-009 la previsión inicial; CU-061/DA-060 su mantenimiento; CU-016/PRC-006 la participación individual.

La asociación convocatoriaPrevista conserva identidad, roles y multiplicidades. Su referencia actual no obliga a guardar cambios anteriores. DC-020 define la nueva relación de lugar previsto; no duplicarla en distintas vistas.
