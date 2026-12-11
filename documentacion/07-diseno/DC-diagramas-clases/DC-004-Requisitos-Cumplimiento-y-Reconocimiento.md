# DC-004 — Requisitos, cumplimiento y reconocimiento

**Entrega provisional para revisión del tutor — no definitiva.**

## Índice

1. [Alcance vigente](#1-alcance-vigente)
2. [Referencias del diseño](#2-referencias-del-diseño)
3. [Contratos](#3-contratos)
4. [Clases completas](#4-clases-completas)
5. [Generalización](#5-generalización)
6. [Asociaciones](#6-asociaciones)
7. [Diagrama y paquete](#7-diagrama-y-paquete)
8. [Alcance de verificación](#8-alcance-de-verificación)


**Descripción:** Define el perfil completo de atributos y contratos de Requisito, Prerrequisito, CumplimientoRequisito y Reconocimiento, con herencia y separación de condición, evidencia, satisfacción y decisión contextual.

| Campo | Valor |
|---|---|
| Documento | DC-004 — Requisitos, cumplimiento y reconocimiento |
| Identificador | DC-004 |
| Versión | 1.9 |
| Estado | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-09-14 |
| Última revisión | 2026-11-19 |
| Documentos relacionados | DC-000/003/004/012/014/015; DOM-002/003/004; RF-000; CU-015; PRC-005/013; NOM-004; ARQ-000 |
| Dependencias | Condición exigible, hecho de satisfacción, antecedente, evidencia y decisión de reconocimiento diferenciados |
| Palabras clave | requisitos, cumplimiento, reconocimiento, herencia, evidencia, Visual Paradigm |

## 1. Alcance vigente

Cuatro clases: Requisito, Prerrequisito, CumplimientoRequisito y Reconocimiento. El perfil contiene 62 atributos propios (19, 0, 20 y 23 respectivamente), cinco asociaciones y una generalización. Prerrequisito comparte identidad y atributos heredados con Requisito. Titulo y AlumnoActa participan como referencias de otros ámbitos.

## 2. Referencias del diseño

DC-003 aporta el contexto AlumnoActa; DOM-003 define condiciones, cumplimiento y reconocimiento. CU-013, CU-015 y CU-019 delimitan acreditación, reconocimiento y mantenimiento de condiciones generales. RN-ALU-008/009/010 y RN-DOC-015 sustentan sus fronteras. DC-005, DC-008, DC-012, DC-014, DC-015, DC-018 y DC-028 aportan dependencias de titulación, prácticas, resultados, temporalidad y evidencia. Su cita no implica que todas sus fichas estén incluidas en esta entrega.

## 3. Contratos

1. El perfil comprende cuatro clases, cinco asociaciones y una generalización, con los propietarios indicados en sus fichas. Prerrequisito hereda todos los atributos de Requisito: no duplicar id, activo, timestamps, colecciones o relaciones heredadas. No atributos propios nuevos sin diferencia semántica adicional; la especialización se justifica por anterioridad estable.
2. Requisito define una condición; CumplimientoRequisito sólo existe cuando queda establecida su satisfacción para exactamente un AlumnoActa y un Requisito. No crear cumplimiento pendiente, fallido o falso por existir evidencia, actividad, Resultado o intento de comprobación. La ausencia de registro no basta para declarar incumplimiento.
3. Momento de exigibilidad distinto de existencia de condición. Un requisito pendiente no bloquea toda actividad; sólo el efecto para el que una regla suficiente exija satisfacción previa. Prerrequisito debe estar satisfecho antes de ese momento. Registro técnico tardío no cambia Fecha del hecho ni acredita anterioridad por sí solo.
4. Definiciones y hechos conservan fuentes, criterios, ámbito y contexto histórico recuperables. Textos obligatorios no blancos: no etiquetas de desconocimiento para eludir datos esenciales. Criterios actuales, activo o última Fecha no reinterpretan automáticamente decisiones anteriores.
5. Cumplimiento puede fundarse en acreditación directa o en un reconocimiento cuando sea necesario. La opcionalidad del vínculo no elimina RN-ALU-008: reutilizar un antecedente para atribuirle un efecto en otra condición posterior requiere la decisión expresa aplicable, no una acreditación directa usada como atajo.
6. Reconocimiento es decisión favorable expresa sobre exactamente un antecedente principal y una condición de destino de un AlumnoActa existente. Comprobar titularidad, suficiencia de evidencia, validez, vigencia cuando exigible y aplicabilidad por separado. Solicitud, rechazo o interrupción no se guardan como reconocimiento realizado sin fuente que justifique otra actuación.
7. Antecedente, evidencia, decisión y cumplimiento son distintos. Un origen puede tener varias evidencias, y una fuente o resolución puede apoyar varias decisiones individuales sin fusionar alumnos o destinos. Coincidencia de nombre, Tipo o práctica no es equivalencia.
8. Alcance de reconocimiento total o parcial se interpreta para la condición concreta. Parcial no es siempre porcentaje ni satisfacción suficiente. Una decisión puede no generar cumplimiento por efecto parcial, destino TituloPractica u otro efecto admitido. No copiar el antecedente, recrear participación/Resultado o otorgar Titulo.
9. El vínculo reconocimiento_fundamento/cumplimiento_fundamentado es 0..1 bilateral, con igual AlumnoActa y Requisito de destino cuando exista. No crea ambos hechos automáticamente. Si un caso necesita combinar decisiones independientes para un cumplimiento o varios cumplimientos de una decisión, cerrar primero esa necesidad funcional sin fusionar antecedentes o ampliar multiplicidades por comodidad.
10. Referencia_antecedente, referencia_condicion_destino y referencia_evidencia son referencias funcionales suficientes y resolubles, no FK ni solución física de heterogeneidad. El contrato lógico de estas referencias se concreta en §3.1; la representación lógica se define en §3.2; su implementación, integridad y recuperación deben verificarse antes de operaciones que las requieran. No afirmar resuelto por cadenas, exigir Documento universal, fabricar superclases o crear una asociación universal Acreditacion–CumplimientoRequisito que D14 descarta.
11. La relación Titulo–Requisito se justifica en §3.3 como asociación simple 0..* bilateral, sin información propia confirmada para una clase intermedia. §6.5 define el vínculo; contexto_aplicacion conserva condiciones de uso y no sustituye la relación. El vínculo pertenece al modelo; §3.4 concreta el mantenimiento del conjunto, sin declarar implementada su selección histórica.
12. Fechas y Enlaces se obtienen por mecanismos transversales derivados. No fechas escalares duplicadas, una por opción obligatoria, caducidad universal o unicidad por Tipo. Inicio/fin deben corresponder al mismo ámbito/contexto; satisfacción, constatación, decisión e instante técnico no son intercambiables.
13. Reconocimiento previo no se aplica automáticamente a otro destino. Para la misma finalidad y contexto se informa del existente sin duplicarlo; distinta finalidad puede requerir nueva decisión conservando procedencia. No UK universal AlumnoActa+Requisito, referencia o nombre que elimine evolución histórica; equivalencia e identidad se concretan antes de datos.
14. Activo=true expresa disponibilidad, no vigencia académica, satisfacción o decisión favorable automática. Desactivar conserva identidad, referencias e historia; no revoca decisiones, borra dependientes, informa deleted_at o altera hechos anteriores. La especialización no tiene disponibilidad independiente de su mismo Requisito por duplicación de atributo.
15. Cambios de condiciones, revisiones de decisiones o pérdida posterior de efectos deben conservar interpretación histórica recuperable antes de uso real. No mecanismos ejecutados por strings, Auditoria o updated_at. Auditoria sólo consultable por Administrador del Sistema; no sustituye evidencia ni decisión funcional. Documentos externos no se modifican desde aquí.
16. El perfil define atributos y contratos; no incorpora operaciones UML. La definición documental no acredita la ejecución de mecanismos de persistencia, resolución de referencias o conservación histórica.

### 3.1. Contrato lógico de referencias de antecedente, evidencia y destino

**Alcance — 2026-11-16.** Desarrolla el punto 10 de §3 a partir de CU-015 §§3/7/19/20, CU-013 §§3/7, DOM-003 §§6.2.1–6.2.2, RN-ALU-008/009/010 y RN-DOC-015. Se concreta qué debe identificar y recuperar cada referencia, sin introducir atributos, relaciones o clases UML. Las denominaciones de los componentes siguientes son necesidades lógicas: no columnas, un formato serializado, una API o una clase persistente nueva.

#### 3.1.1. Referencias y número de elementos

| Uso vigente | Qué identifica | Límite |
|---|---|---|
| Reconocimiento.referencia_antecedente | El hecho o antecedente principal de origen, con titular y contexto originales | Exactamente uno por decisión. Varias evidencias de ese antecedente no lo convierten en varios antecedentes. No empaquetar hechos independientes como uno para eludir la frontera de CU-015. |
| Reconocimiento.referencia_condicion_destino | La condición concreta aplicable al AlumnoActa de destino ya relacionado | Exactamente una: Requisito —incluido Prerrequisito—, TituloPractica u otra condición previamente admitida por fuente responsable. |
| Reconocimiento.referencia_evidencia | La evidencia utilizada para comprobar el antecedente y su admisión en ese destino | Una o varias evidencias suficientes, individualmente identificables y recuperables. No sustituye la identidad del antecedente. |
| CumplimientoRequisito.referencia_evidencia | La evidencia o conjunto realmente utilizado para establecer satisfacción | Una o varias evidencias suficientes. AlumnoActa y Requisito se obtienen de las asociaciones existentes; no duplicar sus identidades mediante otro destino independiente. |

La multiplicidad string [1] del perfil obliga a disponer de una referencia suficiente, no determina por sí sola el número de evidencias que puede identificar. Cuando haya varias, deberán poder enumerarse las utilizadas y reconstruirse su contexto: no basta un resumen libre o una lista de nombres. La representación lógica JSON se define en §3.2; el mecanismo físico de conservación no se deduce de esta multiplicidad.

#### 3.1.2. Contenido necesario para resolver una referencia

| Componente lógico | Referencia interna | Referencia a antecedente o evidencia externos |
|---|---|---|
| Naturaleza y función | Concepto concreto admitido y papel en esta decisión: antecedente, evidencia o destino | Naturaleza del hecho/recurso y función concreta; distinguir hecho acreditado, documento y localización |
| Identidad estable | Identidad de la instancia real, con ámbito suficiente para evitar colisiones | Referencia propia de la fuente si existe; si no, identificación documental/contextual suficiente para distinguir el hecho sin inventar un número oficial |
| Contexto | Titular, participación o realización, ámbito académico y demás relaciones necesarias según el concepto | Titular o sujeto al que se refiere, procedencia y contexto original que permitan comprobar correspondencia |
| Estado histórico utilizado | Versión, estado histórico o representación recuperable realmente considerados, con criterios y momento pertinentes | Contenido/evidencia efectivamente utilizados y procedencia recuperable cuando resulten necesarios para justificar la decisión |
| Justificación del vínculo | Fundamento de por qué esa instancia cumple esta función y resulta aplicable al destino | Comprobación y acreditación suficientes conforme a CU-013; tener un enlace o una cadena no acredita autenticidad o suficiencia |

La identidad de una instancia interna no se sustituye por nombre, código visible, Tipo, URL o posición en una lista. Dos clases pueden tener el mismo id sin representar el mismo elemento; el concepto y su ámbito deben quedar determinados. Cuando una referencia reúna ambos soportes —por ejemplo un Documento interno que describe un hecho externo— se distinguen la identidad del Documento y la del antecedente que acredita.

Los componentes podrán obtenerse de relaciones y fuentes ya existentes; no hay que copiarlos todos como atributos de Reconocimiento. Deben poder resolverse y verificarse en el contexto autorizado. Una referencia a la fila actual mutable no basta cuando para reconstruir la decisión se necesita el estado anterior. Seleccionar versión, instantánea u otra conservación recuperable corresponde al diseño técnico posterior.

#### 3.1.3. Admisión por responsabilidad

| Función | Conceptos respaldados por las fuentes vigentes | Comprobación necesaria |
|---|---|---|
| Antecedente académico interno | AlumnoActaPractica, AlumnoExamenGeneral, AlumnoExamenModulo, AlumnoExamenMateria o CumplimientoRequisito histórico, según el hecho admitido | Instancia real y contexto original suficientes; titular del antecedente correspondiente al Alumno de destino, sin confundir autor de evidencia con sujeto académico |
| Antecedente documental o externo | Documento cuando sea el antecedente admitido por la regla; titulación previa u otro hecho externo acreditado | Distinguir posesión/hecho de su evidencia; no crear una participación o Resultado ficticio para disponer de una identidad interna |
| Condición de destino | Requisito/Prerrequisito o TituloPractica existentes y aplicables al AlumnoActa identificado | Condición concreta, definición y contexto de aplicación recuperables; compartir Titulo, nombre o Tipo no prueba aplicabilidad |
| Evidencia utilizada | Hecho interno, Documento, Acreditacion contextual o fuente externa que las reglas del uso admitan | Identificar qué demuestra y sus límites; si se utiliza una Acreditacion, recuperar su objeto, conclusión, contexto y las evidencias pertinentes según DC-028 |

Esta matriz no habilita indiscriminadamente todas las instancias de las clases citadas. Admisión de la naturaleza, existencia del elemento, titularidad, validez, vigencia, suficiencia y aplicabilidad son comprobaciones diferentes. Una nueva naturaleza necesita fuente funcional, responsabilidad de resolución y condiciones de integridad antes de utilizarse; agregar un Tipo no implementa su resolución. No se crea un catálogo editable de nombres de clases ni se utiliza Configuracion como depósito de referencias académicas arbitrarias.

El mecanismo de elemento asociado de Fecha/Enlace/PersonaContacto no se extiende automáticamente a estos papeles. Tampoco se introduce una superclase Antecedente, Evidencia o Condicion por compartir referencia. Documento y Enlace conservan sus funciones: un Enlace localiza, pero su mera existencia no identifica suficientemente el hecho acreditado ni demuestra su validez.

#### 3.1.4. Integridad y correspondencia

Antes de conservar una decisión favorable o un cumplimiento deberá poder comprobarse:

1. La referencia está informada, es inequívoca y resuelve un elemento de naturaleza admitida o un hecho externo suficientemente acreditado.
2. El antecedente corresponde al mismo Alumno que el AlumnoActa de destino, conservando su participación o contexto original. No se exige que origen y destino sean el mismo AlumnoActa, Acta o Empresa: precisamente puede reconocerse un antecedente anterior, bajo el ámbito y facultad aplicables.
3. La condición de destino existe, resulta aplicable y conserva la definición y el momento utilizados. La relación Titulo–Requisito está construida conforme a §3.3/§6.5; no se genera mediante esta referencia ni prueba por sí sola aplicabilidad temporal.
4. La evidencia se refiere al antecedente o satisfacción concretos y cumple las condiciones exigibles. El propietario o emisor de un Documento puede diferir del sujeto académico; no basta comparar propietarios ni basta que el fichero pertenezca al Alumno.
5. Si hay Reconocimiento–CumplimientoRequisito, coinciden AlumnoActa y Requisito de destino y la decisión es fundamento suficiente. La referencia no crea ese vínculo ni el cumplimiento por sí sola.
6. No hay dependencia circular que use como única prueba el mismo cumplimiento que se pretende establecer, la propia decisión aún no tomada u otra cadena sin antecedente recuperable. La reutilización de cumplimientos históricos válidos sigue admitida, sin convertirlos en prueba de sí mismos.
7. La actuación está autorizada para el destino y para el acceso o uso de la información necesaria. Resolver una identidad no concede acceso universal ni autoriza el reconocimiento.

Los resultados de comprobación deberán distinguir no localizado, no admitido, ambiguo, acceso no autorizado, insuficiente, inválido o incompatible según la información permitida. Una insuficiencia esencial impide afirmar la decisión o satisfacción; no se salva con un texto de incidencias, un enlace roto, un valor desconocido o un cumplimiento pendiente ficticio. Los recorridos responsables conservan la comunicación e histórico que les correspondan; este contrato no crea un caso nuevo de registro de intentos.

#### 3.1.5. Identidad, equivalencia y evolución

La repetición de la misma referencia no constituye una nueva evidencia o decisión. La equivalencia de la solicitud se determina por AlumnoActa, condición y contexto de destino, antecedente principal, finalidad, alcance y procedencia de la decisión, con las condiciones aplicables; no por igualdad de etiquetas o de una cadena completa. Distinta redacción no justifica duplicado. Coincidir en origen y destino tampoco autoriza a fusionar decisiones sucesivas legítimas: una revisión conserva su actuación y evolución responsables.

No reasignar una referencia ya utilizada a otro titular, antecedente, evidencia o condición como si siempre hubiera apuntado allí. Una corrección relevante conserva el vínculo anterior, motivo, fuente, efecto y contexto; el mantenimiento autorizado debe quedar definido antes de ejecutarlo. Desactivar o eliminar lógicamente un elemento no borra la evidencia de la decisión histórica ni autoriza sustitución en cascada. La disponibilidad para un nuevo uso se comprueba separadamente.

La conservación e integridad frente a cambios concurrentes deben realizarse y verificarse antes de operaciones reales. Aquí no se fija una UK universal AlumnoActa+condición, un algoritmo de bloqueo o una transacción implementada.

#### 3.1.6. Recuperación histórica y fuentes externas

Debe poder reconstruirse qué antecedente y condición se consideraron, qué evidencias se utilizaron y bajo qué condiciones se decidió. Las referencias no se resuelven retrospectivamente desde las reglas actuales de Empresa, Titulo o convocatoria. Cuando varias evidencias sostienen la decisión, su sustitución posterior no altera silenciosamente el conjunto utilizado.

No se impone conservar el binario íntegro de toda evidencia ni descargar todos los recursos externos. La forma de conservación debe satisfacer el contexto y sus obligaciones antes de tomar una decisión que dependa de ella. Si sólo existe una localización mutable y no puede recuperarse el contenido o información esencial utilizados, no se declara resuelto el requisito de reconstrucción histórica.

Se conserva la decisión vigente sobre documentos externos: el Sistema no los modifica y un cambio externo de contenido con el mismo enlace no exige por sí solo una actuación automática. Esa frontera no permite afirmar que la URL actual prueba lo que se utilizó antes. No se crean sondeos, alertas o revisiones automáticas por este contrato. Auditoria complementa la trazabilidad bajo su gobierno propio y no sustituye el fundamento académico recuperable.

#### 3.1.7. Comprobaciones documentales de aceptación

| Caso | Resultado exigido |
|---|---|
| Dos conceptos internos con el mismo id numérico | Distinguirlos por naturaleza e identidad contextual; no resolver por id aislado |
| Antecedente de otra convocatoria del mismo Alumno | Conservar origen; valorar su aplicabilidad sin copiar el Resultado al destino |
| Antecedente de otro Alumno | No atribuir reconocimiento o satisfacción al destinatario incorrecto |
| Dos documentos de un mismo hecho | Un antecedente principal con evidencias diferenciadas; no dos antecedentes ficticios |
| Una evidencia compartida por decisiones individuales | Conservar cada decisión y su destino; no fusionar sujetos o efectos |
| Sólo Resultado general como antecedente | Referir AlumnoExamenGeneral real cuando sea el hecho admitido; no fabricar módulos o materias |
| Condición identificada sólo por nombre o Tipo | Identidad insuficiente; no afirmar aplicabilidad o satisfacción |
| Fuente externa sin número oficial universal | Admitir identificación suficientemente fundada cuando las reglas lo permitan; no inventar número ni instancia académica |
| Misma localización externa con contenido posterior distinto | No actuar automáticamente por ese cambio ni tomar lo actual como prueba del contenido histórico |
| Acreditación directa suficiente | Puede fundamentar cumplimiento sin Reconocimiento artificial cuando el contexto lo permita |
| Reconocimiento parcial insuficiente para un Requisito | Conservar la decisión admisible sin crear cumplimiento ficticio |
| Referencia esencial ambigua, inaccesible o no recuperable | No afirmar decisión o cumplimiento válido sin resolver la insuficiencia |
| Elemento desactivado después de la decisión | Preservar significado histórico; comprobar por separado su admisibilidad para nuevos usos |
| Cambio concurrente del antecedente o condición | Garantizar comprobación y conservación coherentes antes de ejecutar; ningún mecanismo implementado se presume aquí |

#### 3.1.8. Decisión y pendientes delimitados

Queda definido el **contrato lógico documental** de estas referencias y sus criterios de aceptación, compatible con las cuatro clases y asociaciones existentes. El tipo string no implementa por sí solo el contrato de representación lógica de §3.2 ni su resolución técnica.

La representación lógica de los valores y las responsabilidades de resolución se concretan en §3.2. Sus puntos técnicos de resolución/recuperación y los mecanismos de admisión, integridad, autorización, versiones y concurrencia deberán implementarse y verificarse antes de operar. También se conserva independiente la relación Titulo–Requisito. No código, persistencia, claves físicas, registros de admisión cargados o pruebas ejecutadas por este apartado.

### 3.2. Representación lógica estructurada de las referencias

**Decisión — 2026-11-16.** Las cuatro referencias de §3.1 se representan mediante documentos JSON lógicos versionados en sus atributos string existentes. Se elige un contenido cerrado y validable, no texto libre, nombres de tablas o llamadas ejecutables. Es una decisión sobre el significado del valor; no fija columna JSON, tablas, ORM, biblioteca o mecanismo físico de versiones. La existencia de JSON correcto no acredita que una referencia exista, esté autorizada o pueda recuperarse históricamente.

#### 3.2.1. Alternativas contrastadas

| Alternativa | Evaluación para estos usos |
|---|---|
| Asociación independiente hacia cada clase de antecedente, destino o evidencia | No cubre por sí sola hechos externos; multiplica relaciones por naturaleza y exige controles de exclusividad/conjuntos. No se añaden asociaciones de este tipo sin necesidad propia. |
| Pareja de clase/id aplicada indistintamente a todas las referencias | Puede identificar una instancia interna, pero no expresa por sí sola contexto histórico, hechos externos sin identidad interna o varias evidencias utilizadas. No se copia universalmente el mecanismo de elemento asociado. |
| Documento estructurado por función, con identificación y resolución controladas | Elegida para el contenido lógico del perfil existente: distingue uno y varios, origen interno/externo y referencia al contexto conservado. Exige resolución, integridad y conservación explícitas antes de operar. |

No se crea una clase Referencia, Antecedente o Evidencia. Tampoco se da por realizada la representación física del vínculo: las referencias internas de este contrato son lógicas y las garantías de existencia y recuperación deben implementarse y comprobarse.

#### 3.2.2. Dos envolturas, una versión

| Atributo | Objeto raíz exacto | Restricción |
|---|---|---|
| Reconocimiento.referencia_antecedente | version y objetivo | version es entero 1; objetivo identifica exactamente un antecedente principal |
| Reconocimiento.referencia_condicion_destino | version y objetivo | version es entero 1; objetivo identifica una condición interna admitida del destino |
| Reconocimiento.referencia_evidencia | version y evidencias | version es entero 1; evidencias es array no vacío de referencias individualizadas |
| CumplimientoRequisito.referencia_evidencia | version y evidencias | Mismo contrato de conjunto; no sustituye sus asociaciones existentes con AlumnoActa y Requisito |

No hay contenido por defecto ni se introduce este JSON como Initial value en Visual Paradigm. Un solo elemento también se representa mediante array en las dos referencias de evidencia. Una lista vacía no satisface la evidencia obligatoria del reconocimiento favorable o del cumplimiento existente.

Los objetos son cerrados: rechazar claves desconocidas, miembros JSON duplicados, tipos incorrectos, null en campos exigidos o cadenas vacías/blancas. Rechazar versiones no soportadas, valores numéricos no JSON y documentos que excedan las capacidades de tamaño/profundidad que deberán definirse antes de implementar su entrada. El orden de claves y espacios no cambia identidad; el orden del array no otorga prioridad probatoria. No comparar documentos por igualdad textual.

#### 3.2.3. Objetivo interno

El objeto de referencia contiene exactamente:

| Clave | Tipo y condición | Significado |
|---|---|---|
| origen | string, literal interno | Referencia a instancia real del modelo |
| naturaleza | string no vacío del registro admitido para el atributo | Discriminador lógico estable; no nombre editable de clase o tabla |
| identificador | string no vacío | Representación sin pérdida de la identidad real de esa instancia; su formato se comprueba con el resolutor de la naturaleza, sin convertir todos los identificadores a un número común |
| referencia_contexto | string no vacío | Identidad de contexto/estado histórico suficiente y recuperable para este uso, bajo el resolutor responsable; no la fila actual mutable usada como sustituto del pasado |

El identificador de la instancia y referencia_contexto tienen responsabilidades diferentes: el primero determina qué elemento; la segunda permite recuperar qué contexto se utilizó. El formato técnico de esa referencia de contexto y la conservación que la respalda deben concretarse por responsabilidad antes de usarla. Una cadena sintácticamente correcta no satisface ese requisito.

Ejemplo exclusivamente ilustrativo, con valores ficticios que no son datos de arranque ni identificadores para cargar:

```json
{
  "version": 1,
  "objetivo": {
    "origen": "interno",
    "naturaleza": "alumno_examen_general",
    "identificador": "123",
    "referencia_contexto": "contexto-conservado-del-resultado"
  }
}
```

#### 3.2.4. Antecedente o evidencia externos

El objeto contiene exactamente origen, naturaleza, identificacion y referencia_contexto. origen es el literal externo; naturaleza y referencia_contexto son strings no vacíos con las mismas condiciones de admisión y recuperación. identificacion es un objeto cerrado con dos strings obligatorios no vacíos:

* fuente: identificación suficiente de la procedencia, emisor o ámbito de identificación;
* referencia: identificación estable del hecho o evidencia en esa fuente/contexto, sin presuponer número oficial universal.

Si no existe identificador oficial, referencia conserva la identificación documental/contextual suficiente realmente disponible. No se inventa un número oficial, un alumno, una participación o una calificación interna. Si esa información no distingue suficientemente el antecedente o recurso, no se admite la referencia como resuelta. La comprobación podrá ser documental por el recorrido autorizado: externo no significa consulta automática a un proveedor ni importación de datos.

Ejemplo ilustrativo de una evidencia externa:

```json
{
  "version": 1,
  "evidencias": [
    {
      "origen": "externo",
      "naturaleza": "evidencia_academica_externa",
      "identificacion": {
        "fuente": "procedencia-verificada-en-el-ejemplo",
        "referencia": "identificacion-contextual-de-la-evidencia"
      },
      "referencia_contexto": "contexto-probatorio-conservado"
    }
  ]
}
```

Una evidencia interna y otra externa pueden coexistir en el mismo array cuando las reglas lo permitan. Cada una conserva su propia referencia_contexto. No introducir un Documento artificial sólo para convertir una referencia externa en interna.

#### 3.2.5. Registro de admisión y responsabilidad de resolución

El registro siguiente es documental y controlado por el diseño, no filas cargadas, un catálogo de Tipo o una Configuracion editable de nombres de clases. Para cada par origen/naturaleza debe existir una responsabilidad capaz de resolver identidad, contexto histórico, acceso y uso; sólo se ofrece en los atributos admitidos. No ejecutar nombres de clases, rutas o código recibidos en naturaleza.

| Origen y token lógico | Concepto/responsabilidad | Función admitida inicialmente, siempre bajo las reglas del caso |
|---|---|---|
| interno / alumno_acta_practica | Hecho de práctica individual, ámbito de prácticas | Antecedente o evidencia |
| interno / alumno_examen_general | Resultado general, DC-012 | Antecedente o evidencia |
| interno / alumno_examen_modulo | Resultado de módulo, DC-014 | Antecedente o evidencia |
| interno / alumno_examen_materia | Resultado de materia, DC-014 | Antecedente o evidencia |
| interno / cumplimiento_requisito | Satisfacción histórica, DC-004 | Antecedente o evidencia; no prueba circular del hecho por constituir |
| interno / documento | Identidad documental y contenido/contexto utilizado, DC-028 | Evidencia; antecedente sólo cuando la regla lo admita como tal |
| interno / acreditacion | Comprobación contextual y sus fundamentos, DC-028 | Evidencia; no decisión de reconocimiento o cumplimiento automático |
| interno / requisito | Requisito y su definición/contexto, DC-004 | Condición de destino; incluye Prerrequisito sin segunda identidad heredada |
| interno / titulo_practica | Condición de práctica definida para Titulo, DC-008 | Condición de destino |
| externo / titulacion_previa | Hecho externo de posesión de titulación acreditada | Antecedente o evidencia según la regla de uso |
| externo / realizacion_formativa_externa | Hecho externo de formación/práctica suficientemente acreditado | Antecedente o evidencia según la condición de destino |
| externo / evidencia_academica_externa | Evidencia externa identificada y contextualizada | Evidencia de este contrato académico; no aceptación genérica de cualquier recurso |

La responsabilidad es funcional, no una nueva clase Servicio o Actor UML. Antes de operar se concretarán sus puntos técnicos y la evidencia de resolución para cada token que se ofrezca. Un token documentado sin soporte implementado no puede utilizarse como si estuviera resuelto. Agregar un token necesita ampliación compatible, fuente, funciones admitidas y validación; no basta que exista un Tipo o una clase de nombre parecido.

No se admiten objetivos externos como condición de destino: CU-015 exige un AlumnoActa existente y una condición aplicable identificable. Una necesidad futura distinta requiere su delimitación; no se incorpora como objeto arbitrario. El formato de referencia no crea la relación Titulo–Requisito; ésta se materializa y contrasta por su ficha de §6.5.

#### 3.2.6. Resolución, evidencia utilizada e integridad

El recorrido de validación del valor distingue cinco comprobaciones:

1. Lectura del JSON y contrato de versión/forma: objeto cerrado, envoltura y tipos correctos.
2. Admisión del origen/naturaleza para la función del atributo. Una referencia de requisito no es evidencia por encontrarse bien formada.
3. Resolución de la instancia o identificación externa y de referencia_contexto, bajo responsabilidad, fuente y acceso aplicables.
4. Correspondencia funcional de §3.1: titular, AlumnoActa, condición de destino, momento, validez, suficiencia, ausencia de circularidad y efecto permitido.
5. Conservación coherente del valor y de los contextos recuperables utilizados, con la actuación responsable y garantía frente a cambios concurrentes.

No se guarda como decisión favorable o cumplimiento íntegro una referencia que sólo supere la primera comprobación. Un error, ambigüedad o falta esencial de recuperación no se convierte en null, desconocido o referencia a la fila actual. Los recorridos CU-013/CU-015 conservan las respuestas permitidas y no se inventa un nuevo procedimiento universal de intentos fallidos.

Dentro del conjunto de evidencias no se repite el mismo elemento/contexto resuelto. La comparación considera identidad y contexto normalizados por su responsabilidad, no igualdad del JSON: dos representaciones distintas pueden ser el mismo elemento. Un mismo recurso en dos estados históricos materialmente diferentes no se fusiona por compartir identificador. Tampoco se suma fuerza probatoria por duplicar un fichero o dos localizaciones del mismo contenido.

Conservar una referencia no conserva automáticamente su destino. La vinculación al contexto histórico, su integridad, reconstrucción y evolución necesitan mecanismos técnicos verificables; texto, JSON, ReadOnly, Enlace, timestamps o Auditoria no los implementan. Si la resolución o conservación dejan de ser suficientes, no se afirma un resultado íntegro por disponer todavía del documento serializado.

#### 3.2.7. Compatibilidad y evolución del contrato

Los cuatro atributos conservan nombre, tipo string, multiplicidad [1] y Documentation actuales. No se añaden asociaciones, superclases ni cuatro nuevos tipos UML para estas envolturas. La representación estructurada permite concretar el contenido sin afirmar una relación técnica ya implementada. Las notas junto a cada atributo remiten a este apartado; no se copian los ejemplos a Initial value.

Los textos libres que pudiera contener una versión previa no se interpretan automáticamente como versión 1. Antes de reutilizar datos reales se necesitará identificación, correspondencia y contexto comprobables; no una conversión por expresión regular o carga de referencias ficticias. No se ha constatado ni ejecutado una migración de datos por este contrato.

Una versión posterior debe definir compatibilidad y tratamiento de documentos previos. No reinterpretar silenciosamente naturaleza, identificador o fuente de una referencia ya utilizada. Las decisiones históricas siguen ligadas a su contrato y contexto aplicados. Mantener la regla de documentos externos: cambio de contenido con el mismo enlace no dispara actuación automática ni acredita contenido histórico anterior.

#### 3.2.8. Verificación documental y pendientes de realización

Casos de forma revisados: objetivo único interno; evidencia externa; array con varias evidencias; lista vacía; destino externo; naturaleza usada en función incorrecta; id numérico en vez de string; clave desconocida; version distinta de 1; null esencial; falta de referencia_contexto; duplicado lógico de evidencia. Los dos ejemplos son JSON válidos; no son referencias reales resueltas o pruebas del futuro validador.

Queda elegida la representación lógica del contenido y la matriz inicial de resolución por responsabilidad. Permanecen por realizar y verificar el soporte de cada token, identificadores y referencia_contexto, conservación histórica, autorización, integridad, concurrencia y validación ejecutable. Las decisiones de datos y arquitectura técnica no se presumen tomadas. La relación Titulo–Requisito tiene cierre propio en §6.5; su selección contextual e historia ejecutables conservan pendientes técnicos. No nuevo cambio material para Visual Paradigm por este apartado.

### 3.3. Relación de Titulo con Requisito

**Fuentes contrastadas — 2026-11-16:** CU-019 1.0 completo, especialmente §§2/4/5/7; DOM-003 §§6.1/6.2 y perfil DC-004 de Requisito; DC-005, definición regulada de Titulo y frontera de condiciones oficiales. CU-019 conserva un conjunto general con fuentes, vigencia, ámbito y evolución; no lo confunde con las condiciones concretas de Acta ni con cumplimiento individual. DOM-003 permite que un mismo Prerrequisito sea válido para distintos Titulos; Requisito.contexto_aplicacion ya admite varios Titulos sin equivalencia universal.

| Decisión | Justificación |
|---|---|
| Asociación simple Titulo–Requisito, N:M | Un Titulo puede disponer de varias condiciones generales y una definición de Requisito puede servir a varios Titulos. No hay pertenencia exclusiva ni composición. |
| Multiplicidad 0..* en ambos extremos | Admite condiciones aún no vinculadas, requisitos de otros contextos y catálogo sin todas las definiciones completadas. No declara válido un conjunto incompleto: CU-019 y los usos consumidores siguen exigiendo suficiencia. No se fabrica una condición para cumplir una cardinalidad mínima universal. |
| Sin clase intermedia por ahora | Fuente, criterio, contexto, exigibilidad y Fechas ya pertenecen a Requisito y a la evolución de las condiciones. Las fuentes no requieren una propiedad independiente del vínculo. Si aparece alcance, prioridad, excepción o periodo propios no representables sin ambigüedad, deberá justificarse la ampliación antes de utilizarlos; no añadirlos preventivamente. |
| Definición reutilizada sólo cuando conserva significado | Coincidencia de nombre o Tipo no fusiona requisitos distintos. Si criterios o exigibilidad definen condiciones diferentes, distinguirlas en su definición/contexto responsable; no editar una definición compartida para alterar silenciosamente otro Titulo. |
| Propietario de asociación: Requisitos | La responsabilidad de la relación es situar la condición exigible en el conjunto general de Titulo. Se reutiliza Titulo desde Titulaciones, sin trasladar la clase o modificar su perfil. |

La asociación expresa pertenencia potencial contextual al conjunto general; no selecciona por sí sola la condición aplicable a una Fecha, Acta o AlumnoActa. La aplicabilidad utiliza fuente, definición y contexto recuperables. No se permite eliminar un vínculo históricamente utilizado y reconstruir el pasado a partir del conjunto actual: la conservación de pertenencia y condiciones utilizadas se debe diseñar y verificar antes de mantenimiento real. No se presume implementada por una línea N:M, activo o timestamps.

Requisito y Prerrequisito conservan una misma identidad por la generalización vigente. La relación se define en Requisito; no se duplica hacia Prerrequisito. No sustituye TituloPractica, formación, Examen o Normativa por requisitos genéricos ni conecta Titulo directamente con CumplimientoRequisito o Reconocimiento.

### 3.4. Contrato de mantenimiento del conjunto general de condiciones de Titulo

**Contrato de diseño — 2026-11-16.** Concreta CU-019 §§2–7 y RN-TIT-001/004, RN-NOR-004/006/008. Mantiene las condiciones generales de un Titulo; no modifica las condiciones concretas de Acta, no determina cumplimiento individual y no sustituye los contratos de DC-003 §§6.7/6.10. No se añade un método UML o una clase para representar el conjunto. La asociación de §6.5 continúa expresando pertenencia potencial; su lista actual no es una selección temporal ya resuelta.

#### 3.4.1. Información necesaria y resultado delimitado

| Información | Contrato |
|---|---|
| Identidad y ámbito | Titulo existente inequívoco, Gestor y actuación autorizados en el contexto responsable. Definir condiciones no da de alta técnicamente el catálogo regulado ni concede permisos. |
| Fuente y aplicación | Referencias recuperables a las fuentes y al contenido utilizado; ámbito funcional y momento o periodo de aplicación suficientes para interpretar la propuesta. Diferenciar vigencia de la fuente, aplicación de la condición y momento de comprobación. No inventar una Fecha inicial para completar la ficha. |
| Primera definición o revisión | En revisión, identificar y recuperar el conjunto anterior pertinente, su contenido y aplicación. En primera definición no fabricar antecedentes. El contexto puede contener varios conjuntos históricos o por ámbitos: no asumir una única lista vigente universal por Titulo. |
| Propuesta y diferencias | Identificar condiciones que se incorporan, permanecen o dejan de aplicarse en el alcance propuesto y, cuando cambien, su contenido, fundamento y momento de exigencia. Distinguir nueva pertenencia de modificación de una definición compartida. |
| Confirmación | Presentar el conjunto propuesto, cambios, aplicación y límites relevantes. La confirmación del Gestor se refiere a esa propuesta comprobada; no autoriza otra composición obtenida después mediante lectura de datos actuales. |
| Resultado | Conjunto conservado y recuperable con fuentes, aplicación, diferencias pertinentes y relación con el antecedente cuando exista; o impedimento según CU-019. Comunicar únicamente el alcance comprobado, sin afirmar otorgamiento del Titulo o cumplimiento individual. |

Se utilizan las Fechas y referencias funcionales existentes cuando corresponda. Estas necesidades no añaden atributos a Titulo, al vínculo o a Requisito por deducción. Si el alcance exige información propia de pertenencia que el diseño vigente no puede representar inequívocamente, debe resolverse esa representación antes de conservar datos operativos; no ocultarla en una descripción narrativa o seleccionar arbitrariamente un vínculo.

#### 3.4.2. Comprobaciones y conservación

1. **Delimitar el conjunto.** Resolver Titulo, fuente, ámbito y momento de aplicación. Una condición potencialmente vinculada sólo se incorpora al conjunto aplicable si satisface ese contexto. La falta de una definición o de fundamento suficiente no demuestra que la condición no sea exigible. Una lista vacía sólo es admisible si las fuentes sustentan su suficiencia; la cardinalidad 0..* no la acredita.
2. **Comprobar categorías y obligaciones.** Verificar suficiencia y coherencia de las condiciones realmente exigibles, incluidos el momento de los prerrequisitos y las categorías con conceptos propios —formación, TituloPractica, Examen, Normativa—. No duplicarlas como requisitos genéricos por rutina. Una categoría no aplicable no exige una condición ficticia. Configuracion puede determinar oferta y opciones permitidas, pero no reducir mínimos obligatorios aplicables.
3. **Resolver revisiones concurrentes o superpuestas.** Si fuentes, ámbitos o periodos producen condiciones incompatibles, resolver su aplicación mediante la fuente responsable. No escoger por mayor id, última modificación, mayor número de versión o preferencia empresarial. Si la interpretación esencial sigue siendo ambigua, impedir la conservación como conjunto válido. Una corrección de transcripción y un cambio oficial conservan su fundamento distinto; ninguno reescribe silenciosamente hechos anteriores.
4. **Proteger definiciones compartidas.** Incorporar o retirar la contribución de un Requisito a un Titulo no equivale a borrar el Requisito. Antes de cambiar su definición, identificar los otros contextos afectados. Sólo se reutiliza la definición si conserva su significado; si la condición es diferente, mantener definiciones distinguibles conforme a §3.3. No modificar el contenido compartido para cambiar sólo un Titulo ni duplicar por mera coincidencia de nombre.
5. **Conservar el pasado necesario.** Poder recuperar qué condiciones y pertenencias justificaron cada conjunto anterior y los usos que dependieron de él. Una retirada para usos posteriores no elimina referencias históricas, decisiones, evidencias o cumplimientos. La reconstrucción no puede depender exclusivamente de la lista actual o de una fila mutable. El conjunto concreto que utilizó un Acta mantiene el contrato de DC-003 §6.10; no se recalcula ni sustituye automáticamente desde la nueva definición general.
6. **Revalidar lo confirmado.** Antes de conservar, comprobar autorización y correspondencia entre la propuesta confirmada, las fuentes, el conjunto anterior y las definiciones compartidas relevantes. Un cambio esencial exige nueva valoración y confirmación; no sobrescritura silenciosa. La propuesta repetida no prueba por sí sola una nueva revisión o un segundo resultado: comprobar qué conjunto y resultado ya existen antes de repetir una conservación.
7. **Comprobar el resultado propio.** Verificar que la composición confirmada, el contenido necesario, la aplicación y los antecedentes pertinentes están conservados y vinculados con coherencia. No comunicar éxito sólo porque existe una nueva relación o una marca temporal. Si la conservación no es verificable, delimitar lo conocido sin afirmar que no hubo efectos ni ordenar un reintento automático. La implementación deberá garantizar que no se exponga como válido un conjunto parcialmente conservado.

El histórico funcional necesario permanece independiente de la habilitación de Auditoria y de su consulta exclusiva por el Administrador del Sistema. No se editan documentos externos. Un cambio externo bajo el mismo enlace no exige actuación por ese solo hecho; cuando un contenido sustenta una definición o revisión debe conservarse su significado utilizado conforme a las fuentes responsables.

#### 3.4.3. Casos de aceptación documental

| Caso | Resultado exigido |
|---|---|
| 1. Primera definición fundada | Conservar conjunto y aplicación sin antecedente ficticio. |
| 2. Primera definición sin fuente suficiente | Impedir su conservación como conjunto válido; no interpretar el vacío como ausencia de requisitos. |
| 3. Añadir un requisito ya definido con significado compatible | Relacionarlo en su contexto sin duplicar su definición ni acreditar cumplimiento individual. |
| 4. Retirar una condición para aplicación posterior | Conservar pertenencia y contenido anteriores necesarios; no borrar hechos de Actas. |
| 5. Cambiar una definición compartida sólo para un Titulo | Distinguir la condición nueva o resolver su definición responsable; no alterar silenciosamente los otros Titulos. |
| 6. Dos fuentes o periodos incompatibles | Resolver aplicación fundada o impedir la conservación válida; nunca elegir por orden técnico. |
| 7. Empresa deshabilita un detalle del proyecto | Excluir datos exclusivos inaplicables, manteniendo obligaciones independientes exigibles. |
| 8. Prerrequisito exigible antes de un momento concreto | Conservar ese momento y criterio; la definición no demuestra satisfacción por un Alumno. |
| 9. Fuente o conjunto anterior cambia tras confirmación | Revalorar y confirmar si el cambio es esencial; no guardar otra propuesta como si fuera la confirmada. |
| 10. Se repite la misma solicitud | Comprobar resultado y correspondencia existentes; no crear otra revisión por la repetición sola. |
| 11. Conjunto conservado pero sin contenido histórico recuperable | No acreditar la postcondición completa; delimitar el fallo de conservación sin reconstruir desde la fila actual. |
| 12. Consulta de Acta anterior tras revisión general | Recuperar su contexto utilizado; no sustituirlo automáticamente por el conjunto general nuevo. |

Los casos de aceptación anteriores expresan condiciones del diseño; no constituyen pruebas ejecutadas de la aplicación.

## 4. Clases completas

### Requisito

Propietario: **Clases::Academico::Requisitos**. **Descripción:**

> Representa una condición exigible con identidad propia dentro del dominio. Define qué debe satisfacerse y permanece conceptualmente separado del hecho contextual mediante el que un AlumnoActa demuestra o conserva su cumplimiento.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| condicion_exigible | string | 1 | — | — |
| criterio_satisfaccion | string | 1 | — | — |
| contexto_aplicacion | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| momento_exigibilidad | string | 1 | — | — |
| condiciones_acreditacion | string | 0..1 | — | — |
| condiciones_reutilizacion | string | 0..1 | — | — |
| limites_efectos | string | 0..1 | — | — |
| fechas_condiciones | Fecha | 0..* | — | Derived, ReadOnly, Unique de colección |
| enlaces | Enlace | 0..* | — | Derived, ReadOnly, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

#### 1. id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### 2. codigo

> Referencia funcional de la condición cuando exista. Su unicidad se interpreta en el ámbito y contexto de definición; no clave universal por Titulo, Tipo o nombre ni sustituto de identidad estable.

#### 3. nombre

> Denominación legible de la condición exigible. No identifica por sí sola su significado, ámbito, equivalencia o grado de obligatoriedad.

#### 4. descripcion

> Explicación complementaria de la condición. No sustituye los criterios de satisfacción, fuentes o contexto de aplicación.

#### 5. condicion_exigible

> Contenido suficiente de lo que debe satisfacerse, con naturaleza y alcance concretos. Distingue condición de su evidencia, acreditación, cumplimiento y reconocimiento; no convierte toda actividad o condición de recurso en un Requisito académico.

#### 6. criterio_satisfaccion

> Regla interpretable para determinar si la condición está satisfecha en su contexto: alcance, suficiencia y combinación de condiciones cuando correspondan. No es código ejecutable ni un aprobado automático por existir evidencia; antes de automatizar deberá formalizarse y verificarse la regla completa.

#### 7. contexto_aplicacion

> Ámbito académico, normativo, temporal y demás condiciones necesarios para determinar a quién y cuándo resulta exigible esta definición. Puede ser pertinente a varios Titulos sin equivalencia universal; no suple datos esenciales desconocidos ni se deduce de activo.

#### 8. referencia_fuente

> Referencia suficiente y recuperable a la disposición, regla o fuente que fundamenta la condición y sus criterios. No demuestra aplicabilidad por una cadena o Enlace ni permite modificar la autoridad externa; conservar el contexto utilizado históricamente.

#### 9. momento_exigibilidad

> Momento o condición funcional en que debe estar satisfecha la condición según la fuente aplicable. No exige una Fecha fija o cumplimiento antes de toda actividad. En Prerrequisito debe interpretarse obligatoriamente como satisfacción previa al efecto para el que resulte exigido.

#### 10. condiciones_acreditacion

> Evidencia admisible y condiciones de comprobación necesarias cuando procedan. No obliga a Documento externo si un hecho interno basta ni confunde acreditar evidencia con decidir cumplimiento o reconocimiento.

#### 11. condiciones_reutilizacion

> Condiciones conocidas de validez, equivalencia o reconocimiento de antecedentes cuando puedan satisfacer esta condición. No extiende automáticamente un reconocimiento a otros destinos, concede exención o impone repetición de un antecedente todavía válido.

#### 12. limites_efectos

> Límites o reservas conocidos de aplicación de la condición. Un requisito pendiente sólo impide un efecto cuando la regla aplicable exige satisfacción previa; cumplirlo no acredita por sí solo todas las condiciones del Titulo.

#### 13. fechas_condiciones

> Colección derivada de Fechas cuyo elemento asociado es esta definición de Requisito o su especialización. Uso inicial 222911: inicio y fin de aplicación de condiciones, cuando procedan, con Tipo, fuente, precisión y contexto. No Fecha universal de exigibilidad, calendario obligatorio por opción o sustitución de las Fechas del cumplimiento individual.

#### 14. enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### 15. observaciones

> Información complementaria pertinente del registro. No sustituye condición, contexto, fuentes, evidencia, fundamento o conservación de su evolución.

#### 16. activo

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no elimina su identidad o referencias, modifica hechos anteriores, revoca una decisión o acredita cumplimiento. No informa deleted_at ni desactiva dependientes en cascada.

#### 17. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### 18. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### 19. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### Prerrequisito

Propietario: **Clases::Academico::Requisitos**. **Descripción:**

> Especialización de Requisito que representa una condición exigible cuya característica estable consiste en que debe encontrarse satisfecha antes del momento funcional determinado por la normativa o las reglas aplicables.

**Sin atributos propios.** Hereda los 19 atributos de Requisito y su documentación, tipos, multiplicidades e iniciales. Momento_exigibilidad se aplica con anterioridad obligatoria al efecto exigido. No es otra identidad de Requisito ni una segunda identidad persistente.

### CumplimientoRequisito

Propietario: **Clases::Academico::Requisitos**. **Descripción:**

> Representa el hecho contextual e histórico mediante el que queda establecido que un AlumnoActa satisface un Requisito aplicable. Conserva identidad funcional propia y permite mantener la trazabilidad de por qué y bajo qué contexto la condición se consideró satisfecha.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_cumplimiento | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| fundamento_cumplimiento | string | 1 | — | — |
| referencia_evidencia | string | 1 | — | — |
| contexto_exigibilidad | string | 1 | — | — |
| alcance_cumplimiento | string | 1 | — | — |
| condiciones_efectos | string | 0..1 | — | — |
| fundamento_revision | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| limites_efectos | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_cumplimiento | Fecha | 0..* | — | Derived, ReadOnly, Unique de colección |
| enlaces | Enlace | 0..* | — | Derived, ReadOnly, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

#### 1. id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### 2. contexto_cumplimiento

> Hecho y contexto suficientes en que el AlumnoActa satisface el Requisito identificado. No representa solicitud, condición pendiente, comprobación fallida, mera evidencia o actuación técnica; el cumplimiento histórico válido mantiene su significado aunque después deje de producir efectos.

#### 3. referencia_condiciones

> Referencia recuperable a la definición, condiciones y criterios realmente aplicados al cumplimiento, con ámbito y contexto temporal pertinentes. No reconstruye la decisión histórica desde la condición actual mutable.

#### 4. referencia_fuente

> Procedencia suficiente y resoluble de la información y del hecho de satisfacción conservado. Debe permitir verificar el fundamento pertinente sin presumir autenticidad o suficiencia por disponer de una referencia.

#### 5. fundamento_cumplimiento

> Justificación suficiente de por qué la condición se considera satisfecha para este AlumnoActa, con criterio, evidencia y decisión pertinentes. Puede corresponder a acreditación directa o a reconocimiento expreso cuando exista; no genera reconocimiento artificial ni se deduce automáticamente del Resultado de una actividad.

#### 6. referencia_evidencia

> Identificación suficiente y resoluble de la evidencia o conjunto de evidencias que fundamentó el cumplimiento, distinguiendo hechos internos, documentos, acreditaciones y demás fuentes admitidas. Conserva contexto y contenido o versión relevantes; no exige Documento universal ni afirma resueltas mediante texto las referencias estructurales heterogéneas.

**Contenido lógico:** documento JSON version=1 con evidencias conforme a §3.2; comprobar origen/naturaleza, identidad y contexto recuperable para esta función. Los ejemplos no constituyen valores iniciales del atributo.

#### 7. contexto_exigibilidad

> Momento o condición funcional de exigencia y comprobación de que el cumplimiento era válido cuando correspondía. Para Prerrequisito debe permitir demostrar satisfacción previa al efecto exigido; la Fecha de registro técnico no acredita esa anterioridad.

#### 8. alcance_cumplimiento

> Alcance concreto en que ha quedado satisfecho el Requisito identificado dentro del AlumnoActa. Debe ser suficiente para esa condición: un reconocimiento parcial o evidencia insuficiente no se registra como cumplimiento ficticio.

#### 9. condiciones_efectos

> Condiciones de validez y utilización del cumplimiento cuando procedan, con ámbito y límites temporales o de otra naturaleza. No confunde validez actual con conservación del hecho histórico ni atribuye efecto universal en otro contexto.

#### 10. fundamento_revision

> Motivo, procedencia y alcance de una revisión posterior cuando exista. La evolución funcional relevante debe conservarse recuperable; no se sobrescribe el fundamento anterior como si siempre hubiera sido distinto.

#### 11. limites_conservacion

> Alcance y límites conocidos de la información y de la evidencia histórica conservadas. No subsana un fundamento esencial ausente ni acredita por un texto el mecanismo recuperable de conservación.

#### 12. limites_efectos

> Reservas conocidas de utilización de este cumplimiento fuera de su alcance determinado. No acredita la situación académica completa, el cierre del Acta o la obtención del Titulo.

#### 13. incidencias

> Hechos o discrepancias relevantes para interpretar el cumplimiento y su evolución. No convierte una comprobación fallida en cumplimiento ni autoriza a perder evidencia o antecedentes.

#### 14. fechas_cumplimiento

> Colección derivada de Fechas cuyo elemento asociado es este cumplimiento. Uso inicial 222912: satisfacción de la condición, constatación del cumplimiento y fin de efectos cuando correspondan. Cada Fecha conserva Tipo, fuente, precisión y contexto; no confundir satisfacción con registro o imponer caducidad a todo cumplimiento.

#### 15. enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### 16. observaciones

> Información complementaria pertinente del registro. No sustituye condición, contexto, fuentes, evidencia, fundamento o conservación de su evolución.

#### 17. activo

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no elimina su identidad o referencias, modifica hechos anteriores, revoca una decisión o acredita cumplimiento. No informa deleted_at ni desactiva dependientes en cascada.

#### 18. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### 19. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### 20. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### Reconocimiento

Propietario: **Clases::Academico::Requisitos**. **Descripción:**

> Representa una decisión funcional con identidad propia mediante la que un antecedente previamente existente, válido y aplicable se admite para producir efectos en una condición concreta de un contexto académico de destino. No modifica, copia ni recrea el antecedente original y no equivale por sí mismo a CumplimientoRequisito.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| referencia_decision | string | 0..1 | — | — |
| contexto_reconocimiento | string | 1 | — | — |
| referencia_antecedente | string | 1 | — | — |
| referencia_condicion_destino | string | 1 | — | — |
| referencia_evidencia | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| alcance_reconocimiento | string | 1 | — | — |
| fundamento_decision | string | 1 | — | — |
| organo_responsable | string | 0..1 | — | — |
| motivo | string | 0..1 | — | — |
| contexto_efectos | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| limites_efectos | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_reconocimiento | Fecha | 0..* | — | Derived, ReadOnly, Unique de colección |
| enlaces | Enlace | 0..* | — | Derived, ReadOnly, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

#### 1. id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### 2. referencia_decision

> Referencia funcional o administrativa de la decisión cuando exista. Una fuente común puede sustentar varias decisiones individuales; no número oficial universal o identidad suficiente por sí solo.

#### 3. contexto_reconocimiento

> Decisión favorable expresa de reutilizar un antecedente identificado para una condición concreta del AlumnoActa de destino existente, con finalidad y contexto suficientes. No representa una solicitud preliminar, rechazo o valoración todavía no decidida como si fueran reconocimiento realizado.

#### 4. referencia_antecedente

> Referencia suficiente, inequívoca y resoluble a exactamente un antecedente principal de origen, con su titular y contexto original. Lo distingue de las evidencias que lo justifican y del reconocimiento mismo. No copia ni recrea el antecedente o afirma resuelto por una cadena el mecanismo estructural heterogéneo pendiente.

**Contenido lógico:** documento JSON version=1 con objetivo conforme a §3.2; comprobar origen/naturaleza, identidad y contexto recuperable para esta función. Los ejemplos no constituyen valores iniciales del atributo.

#### 5. referencia_condicion_destino

> Referencia suficiente, inequívoca y resoluble a exactamente una condición concreta de destino aplicable al AlumnoActa identificado, sea Requisito, TituloPractica u otra admitida por las fuentes. No extiende efectos a condiciones distintas ni sustituye la representación estructural heterogénea pendiente.

**Contenido lógico:** documento JSON version=1 con objetivo conforme a §3.2; comprobar origen/naturaleza, identidad y contexto recuperable para esta función. Los ejemplos no constituyen valores iniciales del atributo.

#### 6. referencia_evidencia

> Identificación suficiente y resoluble de la evidencia utilizada para comprobar titularidad, validez y aplicabilidad del antecedente. Evidencia distinta del antecedente y de la decisión; puede ser interna o externa según las reglas, sin Documento obligatorio universal.

**Contenido lógico:** documento JSON version=1 con evidencias conforme a §3.2; comprobar origen/naturaleza, identidad y contexto recuperable para esta función. Los ejemplos no constituyen valores iniciales del atributo.

#### 7. referencia_condiciones

> Referencia recuperable a las condiciones, Normativa, criterios y momento exigibles para reconocer este antecedente en este destino. Conservar lo aplicado, sin reinterpretar la decisión desde condiciones actuales distintas.

#### 8. referencia_fuente

> Procedencia suficiente y verificable de la decisión y su fundamento, con referencia a la actuación, Documento u otra fuente pertinente. No prueba competencia o autorización por una cadena ni transforma al registrador en órgano oficial.

#### 9. alcance_reconocimiento

> Efecto total o parcial admitido para la condición concreta, con límites suficientes para interpretar qué satisface y qué sigue pendiente. Parcial no es automáticamente un porcentaje ni produce CumplimientoRequisito si no basta para satisfacer la condición.

#### 10. fundamento_decision

> Razón y fundamento suficientes de la admisión expresa del antecedente para el destino concreto, con comprobación de titularidad, evidencia, validez y aplicabilidad. No equivale a autorización universal por ser Gestor ni permite reconocer un antecedente desconocido o insuficientemente acreditado.

#### 11. organo_responsable

> Órgano, responsable o procedencia concreta de la decisión cuando corresponda, distinguidos de quien registra información. La atribución exigible debe quedar suficientemente determinada en fuente y contexto; no competencia presumida por nombre o categoría.

#### 12. motivo

> Motivo o justificación particular conocidos de la reutilización del antecedente, cuando procedan. No sustituye fundamento_decision ni inventa una motivación oficial ausente.

#### 13. contexto_efectos

> Aplicación y efectos conocidos de la decisión en su destino, separados de la satisfacción del Requisito, realización nueva o Resultado nuevo. No presupone eficacia inmediata o retroactiva, traslado del antecedente o situación académica final favorable.

#### 14. limites_conservacion

> Alcance y límites conocidos de la información y procedencia histórica conservadas. No sustituye un vínculo esencial de origen o destino ni demuestra por texto conservación recuperable.

#### 15. limites_efectos

> Reservas conocidas sobre vigencia y utilización de esta decisión. Un reconocimiento previo no se aplica automáticamente a otro AlumnoActa o condición; una nueva finalidad exige valoración contextual y conservación de procedencia.

#### 16. incidencias

> Hechos o discrepancias relevantes sobre origen, evidencia, destino, alcance o evolución de la decisión. No autoriza a consolidar un reconocimiento cuya procedencia no pueda reconstruirse.

#### 17. fechas_reconocimiento

> Colección derivada de Fechas cuyo elemento asociado es esta decisión. Uso inicial 222913: decisión de reconocimiento e inicio o fin de efectos cuando correspondan. Cada Fecha conserva Tipo, fuente, precisión y contexto; la Fecha de reconocimiento no altera la Fecha del antecedente ni demuestra satisfacción previa de un Prerrequisito.

#### 18. enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### 19. observaciones

> Información complementaria pertinente del registro. No sustituye condición, contexto, fuentes, evidencia, fundamento o conservación de su evolución.

#### 20. activo

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no elimina su identidad o referencias, modifica hechos anteriores, revoca una decisión o acredita cumplimiento. No informa deleted_at ni desactiva dependientes en cascada.

#### 21. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### 22. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### 23. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 5. Generalización

**Prerrequisito → Requisito**. La especialización hereda identidad y atributos. Descripción:

> Prerrequisito especializa Requisito porque todo Prerrequisito continúa siendo una condición exigible y añade una restricción temporal estable: debe encontrarse satisfecho antes del momento funcional en que resulte exigido. No todo Requisito es un Prerrequisito.

## 6. Asociaciones

Los roles y multiplicidades se indican junto a la clase del extremo. Las cinco asociaciones son simples, sin agregación ni composición.

### 6.1. Requisito — CumplimientoRequisito

**Nombre de asociación:** `requisitoCumplido`. **Propietario:** Requisitos.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Requisito | requisito | 1 |
| CumplimientoRequisito | cumplimientos | 0..* |

**Descripción:**

> Relaciona cada cumplimiento con la condición exigible que ha quedado satisfecha. Cada CumplimientoRequisito corresponde exactamente a un Requisito y un Requisito puede originar múltiples cumplimientos en distintos contextos AlumnoActa.

### 6.2. Reconocimiento — CumplimientoRequisito

**Nombre de asociación:** `fundamentoCumplimiento`. **Propietario:** Requisitos.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Reconocimiento | reconocimiento_fundamento | 0..1 |
| CumplimientoRequisito | cumplimiento_fundamentado | 0..1 |

**Descripción:**

> Relaciona opcionalmente una decisión de Reconocimiento con el CumplimientoRequisito que puede fundamentar cuando basta para satisfacer la condición de destino. Un Reconocimiento fundamenta como máximo un cumplimiento y puede no producir ninguno si es parcial o tiene otro efecto o destino. Un cumplimiento puede carecer de Reconocimiento cuando deriva de acreditación directa; si lo utiliza, corresponde como máximo a una decisión del mismo AlumnoActa y Requisito de destino. El vínculo no crea automáticamente ninguno de los dos hechos.

### 6.3. AlumnoActa — CumplimientoRequisito

**Nombre de asociación:** `cumplimientosAlumno`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActa | alumno_acta | 1 |
| CumplimientoRequisito | cumplimientos_requisito | 0..* |

**Descripción:**

> Relaciona cada cumplimiento con el contexto académico individual en el que la condición se considera satisfecha. Cada CumplimientoRequisito pertenece exactamente a un AlumnoActa y un AlumnoActa puede disponer de cero o múltiples cumplimientos.

### 6.4. AlumnoActa — Reconocimiento

**Nombre de asociación:** `reconocimientosAlumno`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActa | alumno_acta_destino | 1 |
| Reconocimiento | reconocimientos | 0..* |

**Descripción:**

> Relaciona cada Reconocimiento con el contexto académico de destino en el que produce efectos. Cada Reconocimiento pertenece exactamente a un AlumnoActa y un AlumnoActa puede disponer de cero o múltiples reconocimientos.

### 6.5. Titulo — Requisito

**Nombre de asociación:** `requisitosTitulo`. **Propietario:** Requisitos.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Titulo | titulos_con_requisito | 0..* |
| Requisito | requisitos_generales | 0..* |

**Descripción:**

> Relaciona un Titulo con las definiciones de Requisito que forman parte de sus condiciones generales en los ámbitos y contextos aplicables. Cada Titulo puede relacionarse con cero o múltiples Requisitos y una misma definición de Requisito puede relacionarse con cero o múltiples Titulos. El vínculo no acredita satisfacción individual, equivalencia entre Titulos ni exigibilidad universal de la condición. Fuente, contexto y evolución aplicados deben conservarse sin reinterpretar automáticamente Actas o decisiones anteriores.

## 7. Diagrama y paquete

Paquete: **Clases::Academico::Requisitos**. Nombre: **DC-004 — Requisitos, cumplimiento y reconocimiento**. Descripción del diagrama:

> Vista detallada de Requisito y su especialización temporal Prerrequisito, de su relación con las condiciones generales de Titulo, del cumplimiento contextual de un AlumnoActa y de la decisión expresa de reconocimiento de un antecedente para una condición concreta. Conserva definiciones, fuentes, exigibilidad, fundamento, evidencia, alcance, disponibilidad y Fechas funcionales, con herencia sin duplicación de atributos. Distingue condición general, aplicación concreta al Acta, acreditación directa y reconocimiento; mantiene opcional el vínculo entre reconocimiento y cumplimiento sin declarar implementadas las referencias heterogéneas, su integridad o persistencia.

## 8. Alcance de verificación

El perfil se ha contrastado con `cursos.xmi` el 19 de noviembre de 2026: cuatro clases, 62 atributos propios, sus tipos, multiplicidades, descripciones y propiedades indicadas; cinco asociaciones con nombres, extremos, roles, multiplicidades y descripciones; y la generalización Prerrequisito → Requisito. No se ha modificado el modelo durante esta comprobación.

La consolidación corresponde al diseño. No acredita generación correcta del ERD, tablas creadas, resolución ejecutable de referencias, persistencia histórica ni pruebas funcionales. El JPG conserva su revisión independiente; este contraste del XMI no verifica su actualización visual.
