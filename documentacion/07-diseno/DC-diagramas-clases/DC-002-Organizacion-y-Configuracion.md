# DC-002 — Organización y configuración

**Versión:** 1.20 · **Estado:** Consolidado · **Edición documental:** 2026-11-19

**Autor:** Miguel Ángel Pastora Pereila

## Índice

- [1. Propósito](#1-propósito)
- [2. Alcance](#2-alcance)
- [3. Estructura y relaciones organizativas](#3-estructura-y-relaciones-organizativas)
- [4. Decisiones del perfil](#4-decisiones-del-perfil)
- [5. Resolución de valores y aplicabilidad](#5-resolución-de-valores-y-aplicabilidad)
- [6. Catálogo de parámetros y consumo funcional](#6-catálogo-de-parámetros-y-consumo-funcional)
- [7. Clases y atributos](#7-clases-y-atributos)
- [8. Asociaciones de responsabilidad, clasificación y valores](#8-asociaciones-de-responsabilidad-clasificación-y-valores)
- [9. Persistencia lógica y conservación](#9-persistencia-lógica-y-conservación)
- [10. Contactos y límites de la vista](#10-contactos-y-límites-de-la-vista)

## 1. Propósito

`DC-002 — Organización y configuración` representa la estructura organizativa básica formada por `Empresa`, `Centro` y `Configuracion`.

La vista deberá permitir comprender de forma directa:

* que una `Empresa` proporciona contexto organizativo a la actividad gestionada por el Sistema;
* que un `Centro` puede estar adscrito opcionalmente a una `Empresa` o existir sin adscripción;
* que toda `Empresa` utiliza exactamente una `Configuracion` asignada;
* que una misma `Configuracion` puede ser compartida por varias Empresas;
* y que el mecanismo de fallback hacia la Configuracion general `1` no crea una segunda asociación de Configuracion para la Empresa.

La vista no pretende representar todavía todos los elementos asociados posibles de `Configuracion` ni las relaciones contextuales de `Centro` con Actas, lugares, recursos u otros elementos del dominio.

## 2. Alcance

### 2.1. Incluido

La vista utilizará el contenedor técnico `Clases` de Visual Paradigm 17.

Dentro de `Clases` utilizará el paquete conceptual:

**`Organizacion`**

con las clases:

* `Empresa`;
* `Centro`;
* `Configuracion`.

La vista mostrará:

* la asociación organizativa `Empresa` — `Centro`;
* la asociación de configuración `Empresa` — `Configuracion`;
* y las multiplicidades conceptuales correspondientes.

### 2.2. Fuera de alcance

No se incorporarán en esta vista inicial:

* atributos;
* operaciones;
* tablas, PK, FK, índices o constraints;
* `Tipo`;
* `Auditoria`;
* `Acta`;
* `ActaCentro`;
* `Instructor`;
* recursos habituales;
* lugares;
* parámetros económicos;
* notificaciones;
* valores internos concretos de Configuracion;
* representación física del código reservado `1`;
* ni mecanismos técnicos de fallback.

La omisión de estos elementos no elimina sus responsabilidades del modelo global.

## 3. Estructura y relaciones organizativas

Empresa, Centro, Configuracion, ParametroConfiguracion y ValorConfiguracion pertenecen a Organizacion. La asignación de perfil y la adscripción de Centro se representan mediante las asociaciones siguientes.

### Empresa — `Centro`

**Nombre de asociación:** `centrosEmpresa`. **Extremos:** Empresa: `empresa` [0..1]; Centro: `centros` [0..*].


Asociación organizativa ordinaria.

Conceptualmente:

`Empresa 0..1 — 0..* Centro`

Lectura:

* una Empresa puede disponer de cero o múltiples Centros asociados;
* cada Centro puede estar asociado a cero o una Empresa;
* un Centro puede existir sin Empresa asociada;
* la relación no implica propiedad jurídica del Centro.

En la representación UML:

* multiplicidad junto a `Empresa`: `0..1`;
* multiplicidad junto a `Centro`: `0..*`.

### Empresa — `Configuracion`

**Nombre de asociación:** `configuracionEmpresa`. **Extremos:** Empresa: `empresas` [0..*]; Configuracion: `configuracion` [1].


Asociación ordinaria de configuración.

Conceptualmente:

* toda Empresa dispone exactamente de una Configuracion asignada;
* una Configuracion puede estar asignada a cero o múltiples Empresas.

En la representación UML:

* multiplicidad junto a `Empresa`: `0..*`;
* multiplicidad junto a `Configuracion`: `1`.

La Configuracion asignada podrá ser la general `1` o una específica.

Cuando sea específica, la consulta de la Configuracion general `1` para resolver valores ausentes constituye una regla de fallback y **no** una segunda asociación `Empresa` — `Configuracion`.

## 4. Decisiones del perfil

No se necesita un Centro principal estable propio de Empresa y no se necesita un aforo general de Centro. La ubicación se adecua en cada actuación al número de alumnos y a las instalaciones disponibles. Se excluyen los atributos históricos es_principal y capacidad de Centro; no se trasladan automáticamente a otra clase o a un nuevo catálogo. No se añade una asociación Empresa–Centro principal. Las funciones de Centro principal previsto por Configuracion/Plantilla y principal efectivo de cada Acta conservan su significado y sus fuentes; no se mezclan con una sede principal de Empresa.

El bloque comprende las tres clases existentes y dos clases de detalle de la responsabilidad de Configuracion: **ParametroConfiguracion** define el ajuste y **ValorConfiguracion** conserva su contenido propio por perfil. Se desarrollan dentro de Organizacion y de DC-002, sin otro código DC o vista complementaria obligatoria. Es una decisión de diseño para adaptar el histórico clave–valor al perfil vigente compartible, no una afirmación de que los CU ya prescribían estas clases ni una modificación de la configuración única/fallback.

No se alteran Empresa–Centro (0..1 Empresa por Centro) y Empresa–Configuracion (exactamente una Configuracion por Empresa, compartible). No se crean ConfiguracionGeneral, ConfiguracionEspecifica o ConfiguracionEfectiva. El resultado efectivo se resuelve para el uso; no es otra fila que se asigna a Empresa. Los responsables se representan por referencias opcionales a Persona, diferenciadas de Usuario/actor/autor. Web se recupera mediante Enlace existente, sin otra columna URL.

**Comunes:** todas las clases del bloque tienen id, activo=true y tres timestamps. Las cuatro descripciones técnicas se repiten exactamente desde DC-001, sin nombre de clase, para copiarlas. ID es interno/autogenerado/no reutilizable; el código de general es el texto 1 en codigo, no id=1 ni literal por defecto de todos los perfiles. id/created_at son readOnly y sólo id lleva Identificación. Configuracion.codigo y ParametroConfiguracion.clave son estables/readOnly; sus UK de datos no se simulan con Unique de UML. Los demás datos son privados/de instancia; los campos opcionales no reciben NULL como valor inicial literal. Empresa.enlaces es consulta derived/readOnly/Unique de colección, no columna ni nueva asociación física polimórfica.

## 5. Resolución de valores y aplicabilidad

ParametroConfiguracion tiene una clave única, nombre, tipo de contenido obligatorio, condiciones de editabilidad/admisión específica/obligatoriedad general informadas expresamente, anotaciones y campos comunes. Los tres Boolean de contrato **no tienen Initial value literal**: al crear cada definición se informan según el catálogo inicial. editable expresa admisibilidad de la variación, no autorización del Usuario o facultad de crear nuevos parámetros.

ValorConfiguracion vincula exactamente una Configuracion y un ParametroConfiguracion. Existe una única ficha por pareja **(configuracion_id,parametro_id)**, incluidos estados inactivos/eliminados lógicamente. No se generan filas vacías para todas las claves. Cada valor conservado contiene **exactamente una** de diez representaciones: valor_texto, valor_booleano, valor_entero, valor_decimal, valor_fecha, valor_instante, valor_rol, valor_centro, valor_instructor o valor_tipo. Las seis primeras son atributos opcionales; las cuatro últimas son relaciones opcionales tipadas. No añadir sus FK Long además de las relaciones en UML.

La definición tipo_valor determina cuál se permite. No se usa cadena vacía, false o 0 como ausencia genérica: false y 0 válidos están presentes; un texto vacío sólo es valor si el contrato de su clave lo permite. Una fila sin contenido es inválida, no una forma de pedir herencia. La retirada autorizada puede conservar la misma ficha inactiva y su valor histórico; recuperar una particularización no crea otra identidad para la pareja. deleted_at mantiene su propósito técnico y no introduce permiso de restauración o eliminación.

| Paso de resolución por parámetro/uso | Regla |
| --- | --- |
| Verificar perfil/definición/contexto | Empresa tiene una Configuracion válida asignada; general1 localizable/disponible; definición activa, conocida y admisible para el uso. Datos esenciales inválidos impiden acreditar resolución |
| Perfil asignado es general1 | Resolver su valor propio admisible; no hay otro fallback superior |
| Perfil específico con valor propio válido y permitido | Usar ese valor y conservar su origen; false/0 no heredan |
| Perfil específico sin valor propio vigente tras ausencia/retirada autorizada | Resolver desde general para ese parámetro, conservando origen general; no copiar el resultado como propio |
| Valor propio presente pero inválido o particularización prohibida | Informar impedimento; no ignorarlo para simular ausencia y reparar por fallback |
| Falta general para un parámetro obligatorio o para un uso que la exige | Impedimento; no inventar valor, elegir primer Tipo o fabricar una referencia |
| Ausencia admisible por contrato y por el uso | Resultado opcional ausente, explícito; no un dato ficticio |

La necesidad de resolución de un uso puede exigir datos aunque obligatorio_en_general sea falso: ese Boolean no elimina condiciones del proceso. La general debe preservar, al menos, un Rol por defecto apto conforme a las garantías de seguridad. No se da de baja un perfil asignado/dependencia esencial sin la actuación responsable y una resolución válida; no se reasignan Empresas automáticamente ni se configura fallback a un perfil inactivo.

**Referencias:** un Rol por defecto no asigna Roles; Centro e Instructor propuestos no crean ActaCentro/ActaInstructor ni son principales estables de Empresa. Se comprueban existencia, disponibilidad y reglas de ámbito en la actuación que aplica la referencia. Cambiar Configuracion no modifica retroactivamente valores o participaciones ya materializados.

**Selección de Tipo:** para tipo_valor=0114000009, ParametroConfiguracion.grupo_valores_tipo debe estar informado y señalar un anclaje admitido para ese uso; para otros tipos queda ausente. La selección efectiva aplica jerarquía, función de valor, disponibilidad y reglas/particularización de CU-052. El anclaje general no sustituye la particularización de un perfil. Este bloque modela valores funcionales individuales y el enlace con su anclaje; las estructuras de reglas, excepciones o colecciones de selección de Tipo conservan su detalle responsable, no se guardan como un JSON/texto arbitrario ni se declaran implementadas aquí. No se transforma CU-077/078 en el mantenimiento de CU-052.

**Tipos temporales/numéricos:** Decimal significa decimal exacto, no float/double; Date significa fecha de calendario de una opción y DateTime un instante interpretable del ajuste, no registros de hechos de Fecha ni sus timestamps técnicos. Una opción de fecha debe validar calendario/precisión/contexto. El mapeo SQL y precisión/escala se fijan en ERD con motor/versiones, sin deducirlos por el nombre de un DataType.

### 5.1. Configuración central de valores y disponibilidad funcional

Configuracion es el punto común para coordinar, consultar y modificar los valores fijos, por defecto o variables que sean configurables en cualquier ámbito del proyecto. Incluye la precisión de cálculo y la elección de las funcionalidades que utiliza cada Empresa. No se limita a propuestas iniciales ni a seguridad. ParametroConfiguracion define cada ajuste y ValorConfiguracion conserva su valor por perfil; no se añaden columnas en Empresa o Configuracion por cada nueva opción.

**Centralización y acceso.** Los procesos, interfaces, tareas e integraciones resuelven el valor efectivo desde la Configuracion de la Empresa y la general conforme a §5. No mantienen una segunda copia editable ni un literal de negocio que contradiga la configuración central. La lectura común comprueba definición, tipo, contexto, revisión y disponibilidad antes de utilizar el valor. Una caché futura deberá reconocer cambios de revisión y no presentar valores obsoletos como actuales; su mecanismo queda para implementación. El acceso desde todo el proyecto no concede permiso general de modificación: se conserva la autorización del ámbito responsable.

**Fijos y variables.** Los valores que deben permanecer fijos también tienen definición y procedencia; editable=false impide su modificación ordinaria. Los variables admiten modificación cuando editable=true y se cumplen permisos y contrato. admite_especifica determina si pueden particularizarse por perfil y obligatorio_en_general si deben tener contenido general. Estos tres indicadores se informan para cada definición. «Fijo» no significa un literal de negocio repetido en el código, ni «variable» una clave, fórmula o tipo inventados por quien edita un valor. Cambiar la definición de una constante exige una revisión autorizada de su contrato. Los hechos propios de Acta, Persona, Pago u otro elemento conservan su responsabilidad; centralizar sus parámetros no traslada todos sus datos a Configuracion.

**Precisión y política de cálculo.** Los decimales de resultados intermedios y las demás elecciones configurables de cálculo se obtienen de Configuracion; no quedan a elección independiente del algoritmo, del dispositivo o de cada pantalla. La precisión intermedia se define como número de posiciones decimales fraccionarias, distinta del número de cifras significativas y de la capacidad máxima de la biblioteca o almacenamiento. Sumas y productos exactos no pierden decimales por almacenarse temporalmente: se cuantiza sólo en la etapa expresamente definida para el uso. Cuando una división requiera representación decimal intermedia, se aplican las posiciones configuradas y el operador resuelto; una relación racional exacta puede mantenerse para algoritmos que comparan cuotas/restos exactos, sin aproximarlos antes del reparto. No se infiere una etapa de cuantización sólo por existir un valor de precisión.

Quantum de resultado, operador de redondeo, método de reparto, desempate, tolerancia, factores, porcentajes o importes de referencia que el proyecto admita variar se seleccionan o definen centralmente mediante parámetros con contrato suficiente. Los cuatro ajustes incorporados en §6 son un inicio concreto, no una lista cerrada de los valores configurables de todo el proyecto. Los demás se incorporarán cuando su uso se defina, con unidad, límites, ámbito, dependencias y lectura responsable; no se improvisan mientras se ejecuta un cálculo. No se guardan reglas o colecciones arbitrarias como texto/JSON para eludir el perfil tipado. La norma aplicable y el contrato de la operación delimitan las elecciones válidas; se conserva la política efectivamente aplicada conforme a DC-027 §§13.21/13.23.

**Disponibilidad por Empresa.** Cada funcionalidad soportada y opcional dispone de un ajuste conocido de habilitación, con sus dependencias y alcance definidos. El valor efectivo false significa que esa Empresa no utiliza la función; no equivale a ausencia ni hereda true desde general. true permite ofrecerla cuando las restantes condiciones y permisos se cumplen. No concede Roles o Permisos, ni habilita una capacidad aún no implementada. La decisión se comprueba tanto al ofrecer las acciones como al ejecutar procesos, tareas o integraciones del ámbito; ocultar una pantalla no basta.

La elección usa la única Configuracion asignada a Empresa. Como un perfil puede compartirse, cambiar un valor afecta a todas las Empresas que lo resuelvan desde ese perfil. Antes de aplicarlo debe conocerse ese alcance; si se quiere una decisión exclusiva se asigna un perfil específico apropiado, sin cambiar silenciosamente a otras Empresas o asignar dos perfiles simultáneos. Una deshabilitación no borra datos previos, no cancela por sí sola actuaciones en curso y debe disponer de tratamiento expreso de sus dependencias. El histórico funcional y las revisiones de configuración necesarios para interpretar hechos siguen conservándose aunque una función opcional no se utilice.

**Auditoría como primera aplicación explícita.** Una Empresa puede elegir no utilizar Auditoria desde el inicio mediante el ajuste de §6, establecido por el Administrador del Sistema. En ese contexto no se generan registros de Auditoria por la operativa opcional deshabilitada. El servicio de configuración sigue disponible y los hechos/historiales funcionales conservan sus mecanismos propios; no se simula una Auditoria ni se afirma que se auditó el periodo deshabilitado.

Si ya existe auditabilidad efectiva, la petición de pasar a false sigue la solicitud, periodo de seguridad y refrendo posterior acordados en DC-029 §§7.10–7.12 y DOM-003 §12.15. Durante la petición se mantiene el valor efectivo anterior; no se publica false como efectivo antes de cumplir la transición. Se aplica también a cambios de perfil, valores generales o específicos que retirarían auditabilidad. No se elimina o esconde la Auditoria anterior; su consulta autorizada permanece diferenciada de la generación de nuevas Auditorias. Reactivar sólo afecta al alcance futuro y no fabrica registros del intervalo anterior. La granularidad por elemento y el periodo/refrendo requieren su contrato particular antes de ejecución; un Boolean no representa todo ese procedimiento.

**Cambios e histórico.** Cada revisión conserva qué valor cambió, origen, ámbito y fundamento pertinentes. Una operación utiliza una revisión coherente de las opciones relacionadas y conserva la que aplicó cuando sea necesaria su reconstrucción. Una modificación posterior se utiliza en actuaciones futuras o reevaluaciones expresas, sin reescribir automáticamente cálculos, saldos, actuaciones o decisiones consolidadas. El mecanismo técnico de revisión, consistencia y propagación de cambios se concretará antes de implementación; no se declara ejecutado por esta documentación.

### 5.2. Ámbitos opcionales, obligatoriedad contextual y presentación

Configuracion gobierna los ámbitos que utiliza cada Empresa, sus modalidades de funcionamiento, parámetros de cálculo y preferencias de presentación. Auditoria es una aplicación concreta, no el límite del mecanismo. La habilitación de una función, la modalidad elegida, sus valores de cálculo y su presentación son ajustes distintos; no se resuelven todos mediante un único Boolean ni mediante los Roles del Usuario.

**Aplicabilidad y obligatoriedad.** Cada campo, relación, requisito de información u operación condicionado por un ámbito declara cuándo resulta aplicable. La actuación resuelve Empresa, configuración efectiva, modalidad y contexto antes de exigir esos datos. Cuando el ámbito esté deshabilitado o una modalidad no utilice el dato, su falta no impide una actuación ajena a ese ámbito: no se solicita, no se valida como obligatorio ni se completa con cero, texto vacío, relación o registro ficticios. Cuando resulte aplicable, se comprueban las condiciones y datos exigibles de ese uso. Una regla de identidad o integridad común conserva su alcance propio, sin convertirse en una obligación del módulo deshabilitado.

La obligatoriedad de un dato en un uso activo no se convierte en obligatoriedad universal para todas las Empresas. **obligatorio_en_general** expresa la exigencia de un valor del parámetro en la configuración general; no determina por sí solo si una columna, campo de pantalla o relación de negocio es obligatorio en cualquier contexto. Un ajuste ausente o inválido tampoco equivale a una deshabilitación elegida.

**Pantallas, archivos y datos.** Menús, pantallas, componentes, campos, acciones, búsquedas, plantillas de entrada, archivos generados, informes, exportaciones y conjuntos de datos ordinarios se componen según los ámbitos y modalidades efectivos de la Empresa. Las partes inaplicables quedan fuera de esa operativa. La comprobación alcanza los accesos directos, procesos, tareas e integraciones; no consiste sólo en ocultar controles. Un campo oculto por inaplicabilidad no se utiliza para introducir cambios de ese ámbito ni para eludir autorización. La conservación histórica y su consulta permitida se distinguen de la operativa corriente: deshabilitar no borra los datos o archivos anteriores.

**Validación y base de datos.** Las altas y modificaciones aplican la misma regla contextual al validar y conservar. Un dato requerido sólo por un ámbito opcional podrá faltar legítimamente para una Empresa que no lo utilice. El diseño de datos deberá admitir esa ausencia y garantizar la obligatoriedad cuando el dato sea aplicable, sin imponer un NOT NULL global que contradiga los usos admitidos. La ausencia puede corresponder a un campo, relación o registro que no procede crear; no obliga a volver opcionales los atributos esenciales de una entidad que sí se registra. La configuración de una Empresa no ejecuta por sí sola una migración ni crea otro esquema de tablas: se utiliza una estructura común con condiciones contextuales y las garantías de integridad que correspondan. El mecanismo físico se concretará en el diseño de datos, no mediante la relajación indiscriminada de todas las restricciones.

**Permisos y contexto.** Una actuación ordinaria se ofrece y admite cuando su ámbito está habilitado, la modalidad la utiliza, el Usuario tiene la autorización efectiva de Roles/Permisos y se cumplen las condiciones del contexto. Tener permiso no activa una función deshabilitada y activarla no concede permisos. Los Roles y Permisos conservan su gestión responsable; Configuracion no mantiene una copia paralela de sus concesiones. Las preferencias visuales o de idioma tampoco modifican facultades o reglas de validación.

**Ámbitos confirmados que debe cubrir el catálogo.** Los siguientes usos quedan incorporados al alcance de Configuracion. Esta matriz define qué debe configurarse y su efecto; las claves, contenidos, anclajes y dependencias de partida se concretan en §6.1 y DOM-004 §54. Los valores efectivos se seleccionan antes de operar. No se suponen porcentajes, importes o elecciones para todas las Empresas.

| Ámbito o ajuste | Decisión configurable | Efecto sobre información y validación |
| --- | --- | --- |
| Control de Buques | Utilización del control y sus usos en actividades o recursos | Sin ese control no se exigen fichas o relaciones de Buque por requisitos exclusivos del ámbito. No elimina las condiciones de una actividad que permanezcan aplicables por su propia fuente. |
| Contabilidad y control económico | Utilización del ámbito económico y de sus capacidades diferenciadas | Las pantallas, registros y validaciones exclusivos quedan condicionados. No se fabrica cobro, deuda o resultado cero cuando no se utiliza el control; el histórico y hechos existentes conservan significado. |
| Resultados de Examen | Modalidad de control por materias, por módulos o sólo resultado final, conforme al contexto admitido | En modo sólo final no se exigen desgloses por materia/módulo que ese modo no utilice. Un cambio de modalidad no inventa desgloses históricos ni reglas de agregación o equivalencia. |
| Atención individual de Instructor | Utilización de AlumnoActaInstructor y condiciones de su uso | Si no se utiliza, no se exige esa relación individual. La participación general del Instructor y su capacitación mantienen sus condiciones propias cuando correspondan. |
| IVA | Utilización del tratamiento de IVA en los cálculos y datos del ámbito económico; porcentajes y condiciones aplicables | La exigencia de base, porcentaje e importe depende del uso configurado. No usar el cálculo no transforma los hechos conservados en exentos ni reinterpreta sus impuestos. No se presupone un porcentaje universal. |
| Gastos fijos e imputación al Acta | Utilización, importes o factores y, cuando proceda, porcentaje de imputación | Se declaran moneda/unidad, base del porcentaje, ámbito y periodo pertinentes. Ausencia de control no se interpreta como gasto real cero ni como resultado completo. |
| Gasto de combustible en Desplazamientos | Registro voluntario del gasto realizado que indique el Gestor | No control de consumo, litros, repostajes o rendimiento. Omitir este gasto opcional no impide gestionar el traslado ni equivale a gasto cero; reutilizar la representación económica existente. |
| Particularidades funcionales de Empresa | Ajustes específicos con finalidad, contenido y dependencias definidos | Se incorporan al catálogo común y a un perfil específico cuando proceda, sin campos arbitrarios ni lógica de negocio editable sin contrato. |
| Colores | Paleta, colores semánticos y opciones visuales soportadas | Se aplican a la presentación ordinaria de la Empresa. No ocultan información exigible o cambian el significado de estados, resultados o permisos. |
| Formas y detalles de pantallas | Apariencia de componentes, disposición y detalle soportados | Ajustan la presentación dentro de las capacidades de la interfaz. No incorporan campos ajenos al contexto ni alteran la obligatoriedad funcional mediante un cambio de estilo. |
| Idiomas y formatos | Idioma de presentación, formatos y opciones soportadas | Reutilizar presentacion.idioma y presentacion.formato_fecha cuando correspondan; los demás usos se definen expresamente. La traducción/formato no modifica identidades, valores o precisión de los datos conservados. |

Los ajustes de habilitación utilizan valores booleanos cuando hay dos posibilidades. Las modalidades y opciones extensibles emplean Tipo cuando corresponda a una clasificación; los importes y porcentajes utilizan contenido decimal exacto con unidad y base declaradas; los valores visuales se validan conforme a su representación soportada. Un nuevo parámetro no exige otra columna en Empresa o Configuracion. El catálogo inicial de §6 se amplía por usos definidos, no mediante textos o JSON arbitrarios que eludan el modelo tipado.

**Dependencias y cambios.** Cada ámbito declara sus dependencias y el tratamiento de actuaciones en curso. Si una combinación las contradice, se informa antes de aplicar; no se activan otras funciones silenciosamente. Las condiciones confirmadas se revalidan al conservar si cambiaron durante la actuación. Activar posteriormente permite exigir datos para las actuaciones en que pasen a ser aplicables, sin convertir registros anteriores válidos en inválidos ni completarlos ficticiamente. Desactivar preserva el histórico y distingue datos no aplicables de datos desconocidos. El periodo y refrendo de Auditoria son propios de ese ámbito; no se imponen automáticamente a todos los ajustes.

## 6. Catálogo de parámetros y consumo funcional

Grupo de metadatos **011400 — Clases de valor configurable**, familia 010; padre explícito, sin inferir niveles/prefijos. Se activa el uso de este grupo reservado anteriormente. Códigos iniciales:

| Código Tipo | Clase de valor | Representación exclusiva | Procedencia |
| --- | --- | --- | --- |
| 0114000001 | Texto | valor_texto | Histórico conservado |
| 0114000003 | Booleano | valor_booleano | Histórico conservado |
| 0114000006 | Referencia a Rol | valor_rol | Nuevo |
| 0114000007 | Referencia a Centro | valor_centro | Nuevo |
| 0114000008 | Referencia a Instructor | valor_instructor | Nuevo |
| 0114000009 | Referencia a Tipo | valor_tipo | Nuevo |
| 0114000010 | Entero | valor_entero | Nuevo |
| 0114000011 | Decimal exacto | valor_decimal | Nuevo |
| 0114000012 | Fecha de calendario | valor_fecha | Nuevo |
| 0114000013 | Instante | valor_instante | Nuevo |

Las referencias agregadas históricas 0114000002 (numero),0004 (fecha) y 0005 (json) conservan su significado, fuera de la selección inicial de este perfil tipado. No se reinterpretan esos códigos para una de las representaciones excluyentes. Los ocho códigos nuevos se han contrastado sin colisión en DOM-004 y los Markdown históricos disponibles. Agregar un tipo de contenido o clase de referencia futura requiere extensión explícita de su contrato/representación/validación; una hoja no habilita automáticamente esa capacidad.

Grupo de Centro **311000**, familia 310: 3110000001 Propio,0002 Colaborador,0003 Externo,0004 Temporal,0005 Administrativo y 0006 Operativo, con las seis referencias completas de DOM-004; un valor principal [1], sin defecto. Modalidad descriptiva no acredita propiedad jurídica, capacidad o participación de un Acta.

**Definiciones iniciales, no filas de datos ya cargadas:**

| Clave de parámetro | Tipo de valor | Obligatorio general | Anclaje Tipo si procede | Propuesta inicial del contenido |
| --- | --- | --- | --- | --- |
| seguridad.rol_por_defecto | 0114000006 | true | no procede | referencia real por establecer, sin ID ficticio |
| organizacion.centro_principal_previsto | 0114000007 | false | no procede | referencia real por establecer, sin ID ficticio |
| docencia.instructor_principal | 0114000008 | false | no procede | referencia real por establecer, sin ID ficticio |
| presentacion.idioma | 0114000009 | false | 012100 | 0112100001 |
| presentacion.formato_fecha | 0114000009 | false | 011220 | 0112200001 |
| comunicacion.prioridad_por_defecto | 0114000009 | false | 511200 | 5112000002 |
| calendario.recurrencia_por_defecto | 0114000009 | false | 510100 | 5101000001 |

Para las siete definiciones: nombre/descripcion según su significado, editable=true, admite_especifica=true y activo=true; obligatorio_en_general se informa según la tabla, sin derivarlo de un default. Las cuatro propuestas de Tipo se materializarán sólo si el uso y su capacidad están soportados, con condiciones conocidas. Las referencias Rol/Centro/Instructor requieren instancias reales admitidas; la ausencia opcional no fabrica recursos. La general reservada usa codigo 1; los valores reales se elegirán al preparar el arranque, no como Initial value de un atributo de clase.

**seguridad.rol_por_defecto:** Referencia al Rol configurado para garantizar la asignación inicial y la continuidad exigible por los procedimientos de seguridad; no crea la asignación.

**organizacion.centro_principal_previsto:** Referencia propositiva para el contexto que la utilice; no Centro principal permanente de Empresa ni principal efectivo de Acta.

**docencia.instructor_principal:** Referencia por defecto al Instructor cuando el proceso la admita; su participación requiere la relación funcional correspondiente.

**presentacion.idioma:** Español como propuesta inicial sólo si está soportado. Las hojas históricas 0112100001..0006 tienen padre explícito012100; no se recodifican por el prefijo.

**presentacion.formato_fecha:** Día/mes/año como propuesta de presentación; sólo hojas de formato de fecha0001/0002/0003 para este uso, no hora 0004/0005, sin cambiar el valor temporal.

**comunicacion.prioridad_por_defecto:** Normal como propuesta para comunicación ordinaria cuando no haya regla específica; no garantiza plazo o entrega.

**calendario.recurrencia_por_defecto:** Único como propuesta cuando no se haya solicitado repetición y el proceso esté soportado; no crea eventos ni repeticiones automáticamente.

La clave es dato de ParametroConfiguracion, no un código de Tipo. Los contratos iniciales de idioma admiten las seis hojas históricas 0112100001..0006 de 012100 sólo si están soportadas; formato de fecha admite 0112200001/0002/0003, no hojas de hora 0004/0005; prioridad5112000001..0005 según su uso; recurrencia5101000001..0006 sólo según modalidad soportada y condiciones de calendario. El padre 012100 de códigos 011210... es explícito y se conserva: no hay recodificación por prefijo.

La definición de un parámetro nuevo exige su clave, contrato, tipo, condiciones, lectura por el proceso responsable y validación probadas en implementación; la editabilidad de valores no crea una facultad para inventar definiciones en ejecución. La habilitación de funcionalidades opcionales se centraliza mediante parámetros conocidos y soportados conforme a §5.1; no se sustituye por una lista de permisos en texto. El catálogo puede crecer con el proyecto sin ampliar la ficha del perfil para cada clave; tipos de contenido/relaciones nuevos se incorporan conscientemente.

**Alcance confirmado del catálogo.** Los ámbitos, modalidades, controles económicos y preferencias visuales o de idioma enumerados en §5.2 deben tener sus ajustes en este catálogo común. Las cuatro definiciones siguientes conservan el primer conjunto; §6.1 añade 21 definiciones para los usos confirmados, con contenido, opciones y dependencias. Las particularidades futuras se incorporan por contrato, sin crear una segunda configuración editable.

**Precisión y disponibilidad funcional.** Las cuatro definiciones siguientes se incorporan al mismo catálogo de parámetros; no son nuevos elementos de Tipo ni atributos UML. Para todas: editable=true, admite_especifica=true, activo=true; grupo_valores_tipo ausente, por ser contenidos escalares. No tienen literal de valor por defecto: los contenidos reales se decidirán y validarán al preparar cada implantación/perfil. La columna de obligatoriedad exige contenido general, no crea ese contenido por sí sola.

| Clave de parámetro | Nombre | Tipo de valor / representación | Obligatorio general | Contrato del contenido |
| --- | --- | --- | --- | --- |
| calculo.decimales_intermedios | Posiciones decimales de cálculo intermedio | Entero, 0114000010 / valor_entero | true | Entero mayor o igual que cero, dentro de capacidad soportada. Número de posiciones fraccionarias en la etapa intermedia admitida por el uso, no cifras significativas ni escala SQL. Cero es válido y explícito. |
| calculo.quantum_resultado | Incremento de cuantización del resultado | Decimal exacto, 0114000011 / valor_decimal | false | Incremento decimal estrictamente positivo de resultado, expresado en la unidad que define el uso. No se aplica indiscriminadamente entre monedas, magnitudes o etapas. Si el uso no puede admitir este incremento general necesita su parámetro contextual propio previamente definido; sin valor compatible no se cuantiza. |
| calculo.modo_redondeo | Operador de redondeo de cálculo | Texto, 0114000001 / valor_texto | true | Uno de los identificadores soportados: exacto (sin pérdida), proximo_empate_par o proximo_empate_alejando_cero, con definición de DC-027 §13.23.3. Texto no vacío y selección cerrada de algoritmos, no fórmula o código ejecutable. Exacto impide representar una división periódica como decimal finito sin pérdida; no se sustituye de oficio. |
| funcionalidad.auditoria_habilitada | Utilización de Auditoría por la Empresa | Booleano, 0114000003 / valor_booleano | true | true o false efectivos conforme a §5.1. false inicial admitido; la retirada de auditabilidad efectiva requiere el procedimiento propio antes de cambiar el valor efectivo. No exige activar Auditoria para utilizar otros ámbitos funcionales. |

La autorización de escritura de los parámetros de cálculo corresponde a quien tenga la facultad de configuración del ámbito y contexto; la de Auditoria queda reservada al Administrador del Sistema. editable=true no sustituye esta comprobación. La definición de otros parámetros de habilitación exige identificar la funcionalidad soportada, si es opcional, sus dependencias y tratamiento de actuaciones en curso/histórico. No se crean interruptores para capacidades desconocidas ni una lista de permisos en texto.

### 6.1. Parámetros de los ámbitos confirmados por Empresa

**Definiciones documentales — 2026-11-14.** Se concretan 21 parámetros adicionales. Para todos: editable=true, admite_especifica=true y activo=true. Son definiciones de ParametroConfiguracion y contenidos de ValorConfiguracion, no nuevos atributos UML. Booleano usa valor_booleano; Decimal exacto, valor_decimal; Texto, valor_texto; Tipo, valor_tipo y su anclaje declarado. Para contenidos no Tipo, grupo_valores_tipo queda ausente. Las siete clasificaciones de este bloque se definen una sola vez en [DOM-004 §54](../../02-dominio/DOM-004-Catalogo-Funcional-Tipo-y-Elementos-Asociados.md#54-opciones-de-configuracion-por-empresa).

**Correspondencias de selección contextual:** DC-031 §11.1 fija la clave de UsoTipo y el anclaje general para cada uno de los siete parámetros RefTipo siguientes. La vinculación utiliza uso_valores_tipo, con coincidencia de grupo_valores_tipo y el contrato general; no modifica las opciones ni los contenidos condicionales de este catálogo. Sin datos cargados o cambios UML.

Las siete habilitaciones requieren una decisión general expresa; no tienen true/false de arranque impuestos. En cada instalación sólo pueden habilitarse capacidades realmente soportadas. Los valores reales y la elección del perfil por Empresa se preparan antes de operar; documentar una definición no los carga. Los demás contenidos son condicionales: obligatorio_en_general=false no los hace prescindibles cuando una actuación los necesita. Ausencia admitida, valor inválido y función deshabilitada son resultados diferentes.

**Habilitación de ámbitos.**

| Nombre | Clave estable | Contenido | Obligatorio en general | Aplicabilidad y contrato |
| --- | --- | --- | --- | --- |
| Control de Buques | funcionalidad.buques_habilitada | Booleano | true | Control de fichas y usos de Buque. false excluye el control y sus datos exclusivos, sin cambiar exigencias propias de actividades aplicables. |
| Control económico | funcionalidad.control_economico_habilitado | Booleano | true | Registro/interpretación económica. Control de obligaciones, Pagos, aplicaciones y valoraciones según sus procedimientos. false no equivale a situación saldada o resultado económico cero. |
| Representación contable | funcionalidad.contabilidad_habilitada | Booleano | true | Representación por ApunteContable y causantes. Requiere control económico. Su deshabilitación no autoriza una operación cuyo contrato exija una consecuencia contable; distinguirla de las capacidades económicas que puedan operar sin ella. |
| Atención individual de Instructor | funcionalidad.atencion_individual_instructor_habilitada | Booleano | true | Uso de AlumnoActaInstructor. false no exige la relación individual ni sus datos; participación general y capacitación conservan sus reglas. |
| Tratamiento de IVA | funcionalidad.iva_habilitado | Booleano | true | Cálculo/entrada económica con tratamiento de IVA. Requiere control económico. Aplicar los parámetros de IVA sólo en sus usos admitidos; no modifica impuestos históricos o convierte hechos en exentos. |
| Imputación de gastos fijos | funcionalidad.gastos_fijos_habilitados | Booleano | true | Valoración económica del Acta. Requiere control económico. Distingue propuesta/configuración de gasto realmente registrado; false no prueba ausencia real de gastos. |
| Registro opcional del gasto de combustible | funcionalidad.combustible_desplazamiento_habilitado | Booleano | true | Ofrece el registro voluntario del gasto realizado que el Gestor decida indicar; requiere control económico y permisos. No obliga a informar cada traslado ni habilita consumo, litros, precios unitarios o depósitos. No crea Pago o apunte automáticamente. |

**Modalidades y valores de cálculo.**

| Nombre | Clave estable | Contenido | Obligatorio en general | Aplicabilidad y contrato |
| --- | --- | --- | --- | --- |
| Modalidad de registro de resultados | evaluacion.modalidad_registro_resultados | Tipo — Modalidad de registro de resultados | false | Al registrar resultados de Examen. Exige una modalidad admitida por el contexto. Final no exige módulos/materias; las otras opciones conservan sus condiciones de definición y Resultado. No inferir aptitud conjunta por seleccionar modalidad. |
| Porcentaje de IVA por defecto | economia.iva.porcentaje_por_defecto | Decimal exacto | false | IVA habilitado y uso que admita una propuesta por defecto. Porcentaje expresado por cien, entre 0 y 100 en este contrato inicial. Cero explícito distinto de ausencia; aplicabilidad, base y tratamiento del hecho deben estar fundados. No reemplaza un porcentaje específico procedente del hecho. |
| Modalidad de importes para IVA | economia.iva.modalidad_importes | Tipo — Presentación de importes para IVA | false | IVA habilitado y entrada que utilice este modo. Distingue importe sin IVA o con IVA antes de calcular. Requiere base y operador de cálculo suficientes; no aplicar el porcentaje dos veces. |
| Modalidad de gastos fijos | economia.gastos_fijos.modalidad | Tipo — Modalidad de imputación de gastos fijos | false | Gastos fijos habilitados. Elegir importe por Acta o porcentaje sobre base. La selección no registra un gasto ni sustituye el criterio/corte de la valoración. |
| Importe de gastos fijos por Acta | economia.gastos_fijos.importe_por_acta | Decimal exacto | false | Modo importe por Acta. Importe de referencia mayor o igual a cero, con moneda resuelta. Se limita al Acta/valoración; no es una bolsa mensual que deba cargarse completa a cada Acta. |
| Moneda del importe de gastos fijos | economia.gastos_fijos.moneda | Texto | false | Cuando se utilice el importe por Acta. Código de moneda válido/admitido conforme a DC-027 §13.23; no símbolo ambiguo, moneda por defecto impuesta o conversión implícita. |
| Porcentaje de imputación de gastos fijos | economia.gastos_fijos.porcentaje | Decimal exacto | false | Modo porcentaje sobre base. Porcentaje por cien entre 0 y 100, aplicado una vez a la base seleccionada. Cero explícito no es ausencia. Precisión/cuanto y regla de cálculo siguen los contratos de cálculo central. |
| Base de imputación de gastos fijos | economia.gastos_fijos.base_porcentaje | Tipo — Base de porcentaje de gastos fijos | false | Modo porcentaje sobre base. Base conocida del mismo criterio, moneda, horizonte y cobertura; separar grupos incompatibles. Ingresos o gastos directos excluyendo esta imputación. Información insuficiente limita la valoración; no base cero supuesta. |

**Presentación.**

| Nombre | Clave estable | Contenido | Obligatorio en general | Aplicabilidad y contrato |
| --- | --- | --- | --- | --- |
| Color principal | presentacion.color_principal | Texto | false | Personalización de la interfaz de Empresa. Color opaco en formato #RRGGBB; valor validado y compatible con el conjunto de presentación. No cambia la semántica de estados. |
| Color de fondo | presentacion.color_fondo | Texto | false | Personalización de la interfaz de Empresa. Color opaco #RRGGBB; comprobar legibilidad del conjunto con texto y componentes antes de aplicar. |
| Color de texto | presentacion.color_texto | Texto | false | Personalización de la interfaz de Empresa. Color opaco #RRGGBB; comprobar legibilidad sobre fondos admitidos. No oculta contenido exigible. |
| Forma de componentes | presentacion.forma_componentes | Tipo — Forma de componentes de interfaz | false | Componentes con formas alternativas soportadas. Elegir una opción disponible para la interfaz; no incorpora componentes o comportamientos inexistentes. |
| Disposición del contenido | presentacion.disposicion | Tipo — Disposición de contenido de interfaz | false | Pantallas con distribución configurable. Apilada o en columnas según capacidad/contexto. La adaptación al espacio conserva acciones y datos exigibles, sin cambiar autorizaciones. |
| Nivel de detalle | presentacion.nivel_detalle | Tipo — Nivel de detalle de presentación | false | Pantallas con variantes de detalle. Resumido, normal o ampliado, limitado a contenido autorizado. Los datos necesarios para confirmar o interpretar una actuación siguen presentes o accesibles en su paso. |

**Reutilización de idioma y formatos.** Se conservan presentacion.idioma y presentacion.formato_fecha del catálogo inicial, con sus anclajes y opciones ya definidos. Idioma disponible y soportado; no se crea una clave distinta para cada lengua ni se traduce automáticamente información oficial o nombres propios. Una interfaz que necesite idioma/formato debe resolver un valor suficiente conforme al uso; no toma una ausencia por permiso para escoger una opción incompatible. Las nuevas claves visuales son opcionales: si no se particularizan, la interfaz puede usar su presentación base soportada y documentada, sin fabricar un ValorConfiguracion propio. La presentación base deberá concretarse al diseñar la interfaz; no permite omitir requisitos o cambiar permisos.

**Dependencias y exigibilidad por uso.**

| Situación efectiva | Datos/comprobaciones exigibles |
| --- | --- |
| Ámbito deshabilitado | No exigir sus datos exclusivos. No interpretar configuración ausente o inválida como false. Conservar registros/condiciones históricos. |
| Contabilidad, IVA, gastos fijos o registro de gasto de combustible habilitados con control económico deshabilitado | Combinación incompatible; rechazar esa propuesta de configuración, sin activar economía silenciosamente. |
| Control económico activo y contabilidad deshabilitada | Admitir sólo los usos cuyo contrato no exija representación contable; no omitir una pieza imprescindible de un registro económico. |
| Sólo resultado final | Resultado del conjunto en su contexto; no exigir módulos/materias por un control no utilizado. |
| Por módulos / por materias / combinado compatible | Definiciones y relaciones que la modalidad utilice; no fabricar un resultado conjunto o cambiar requisitos académicos por la opción elegida. |
| Gastos fijos por importe | Modalidad, importe y moneda suficientes. Porcentaje/base no se exigen por ese uso. |
| Gastos fijos por porcentaje | Modalidad, porcentaje, base seleccionada y magnitud base interpretable. No exigir importe fijo o moneda propia del modo importe; se conserva la moneda de la base. |
| Gasto de combustible indicado voluntariamente | Control económico, habilitación y permisos aplicables; importe/moneda y datos propios del hecho según su procedimiento. No litros, cantidad consumida, precio por unidad o consumo obligatorio por traslado. |
| IVA utilizado | Modalidad de importe y porcentaje procedentes del hecho o de una propuesta por defecto expresamente admitida. Base/regla suficientes; aplicar impuestos de un hecho no se resuelve sólo con el interruptor. |
| Atención individual deshabilitada | No exigir AlumnoActaInstructor; mantener condiciones de Instructor general/capacitación que sigan aplicando. |
| Presentación particularizada | Valores soportados y conjunto legible; configuración de Empresa más autorización efectiva, sin visibilidad habilitada por un estilo. |

**Alcance de los valores económicos.** Los parámetros de IVA y gastos fijos proponen condiciones para usos que los admitan, no sustituyen fuentes específicas del hecho ni crean un motor fiscal. Los modos y bases iniciales de gastos fijos son opciones de diseño de imputación; otras bases/periodos necesitan su contrato antes de incorporarse. Calcular un coste propuesto no crea hechos contables. El proceso evita duplicar una contribución ya cubierta por hechos conocidos, conforme a DC-027 §§13.22–13.24; mantiene criterio, horizonte, moneda, cobertura y valores aplicados. No se introduce una fórmula universal de margen o viabilidad ni un porcentaje efectivo común a todas las Empresas.

**Particularidades futuras de Empresa.** Se amplía el catálogo con una definición identificada por cada uso justificado: nombre/clave, contenido, unidad/base, aplicabilidad, dependencias, permisos y condiciones de cambio. No se habilita un parámetro contenedor para pares arbitrarios, código o JSON; las particularidades se resuelven por el mismo perfil tipado, con su herencia y alcance compartido. Tipo aporta clasificación, no implementa por sí solo el comportamiento de una opción nueva.

**Cambio y conservación.** CU-076/077/078 mantienen propuesta completa, alcance compartido, confirmación, revalidación y conservación; CU-052 conserva selección contextual de Tipo. La aplicación de combinaciones debe comprobar dependencias antes de hacerlas efectivas; no publicar ajustes incompatibles por escrituras aisladas. Auditoria conserva su transición protegida propia. Los hechos anteriores retienen configuración aplicada y validez de entonces; activar una modalidad no inventa datos históricos ni exige completarlos por rutina. No se ejecutan carga, migraciones, cálculos o validadores por este catálogo.

### 6.2. Consumo funcional e impacto en recorridos existentes

| Ámbito | Fuente contrastada y punto de consumo | Resultado de revisión |
| --- | --- | --- |
| Alta de Buque | CU-088 §§3/6/7: contexto inicial, admisibilidad y revalidación | El control deshabilitado impide nuevas actuaciones ordinarias de ese ámbito; no identifica un Buque existente como inexistente.|
| Asignación de recursos | CU-011 §7, determinación de necesidad/candidatos/condiciones y revalidación | Excluir el control de Buques no exige Buque ficticio ni deshabilita Instructor, Vehiculo u otro recurso. Una exigencia propia de actividad no se satisface ocultándola. No cierre global por una parte no aplicable ni cancelación automática del histórico. |
| Resultados de Examen | CU-017 §§2/4/5/6 y DA-016: recuperación, correspondencia y detalle | Coordinación funcional confirmada: modalidad efectiva compatible, final sin desglose no aplicable y detalle sólo según su nivel. Se conserva la combinación compatible que el flujo ya admite; DOM-004 §54 incorpora esa cuarta opción. Cuatro Documentation DA corregidas y contrastadas; 29 textos/HTML conformes. |
| Revisión acreditada de Resultado | CU-018 §§2/4/6/7 y DA-017 N03/N12/N17/N20 | Configuracion del registro actual distinta de modalidad y condiciones históricas del antecedente. Final actual no elimina parciales legítimos ni exige otros ficticios; detalle posterior no reconstruye el pasado. Condiciones esenciales inválidas/no resolubles impiden por el recorrido existente.|
| Atención individual | CU-047 §§2/4/5 y DA-046: contexto previo a aportar función | Comprobar habilitación sin sustituir autorización. Deshabilitado impide este registro, sin exigir AlumnoActaInstructor en otros objetivos ni borrar antecedentes.|
| Aplicación de Pago | CU-024 §§2/4/5: acceso, suficiencia y validez de la aplicación | Control económico y condiciones del circuito se comprueban por uso. Contabilidad deshabilitada no vuelve inexistente un Pago externo ni exige crear un apunte cuando su contrato no lo requiere.|
| Registro de Pago | CU-025 §§2/4: registro y consecuencia contable condicionada | La opción contable no permite omitir una pieza imprescindible del propio registro. Mantener representación del mismo hecho y evitar duplicidad. Configuración incompatible genera impedimento; no una escritura parcial anunciada completa.|
| Rentabilidad del Acta | CU-100 §§3/7/8/9: fuentes, correspondencias, valoración y límites | IVA y gastos fijos intervienen sólo cuando proceden; parámetros no crean un gasto real. Control deshabilitado, datos desconocidos y cero económico son distintos. Preservar criterio/moneda/cobertura y deduplicación.|
| Estimación del Acta | CU-101 §§3/7/9: disponibilidad, resolución de Configuracion, admisibilidad y conservación | Comprobar disponibilidad y resolución de valores. Aplicar los parámetros pertinentes de IVA/gastos fijos y gastos conocidos al componer partidas; no modificar hechos reales o duplicar costes.|
| Gasto voluntario de combustible del Desplazamiento | CU-012 §3.4, DC-024 §13.9 y representación económica existente | Sólo gasto realizado que indique el Gestor. No control de consumo ni clase nueva; no requiere unidad o precio por consumo. Reutilizar concepto económico Combustible y causantes; entrada manual en CU-102/DA-101, con habilitación económica/contable; CU-025 para Pago y CU-026 para obligación fundada. Sin duplicar el hecho o exigir gasto en todos los traslados. |
| Presentación, idiomas y formatos | Contratos DC-002 §§5.2/6.1 y opciones DOM-004 §54 | Condiciones de composición definidas; aún no hay interfaz implementada que acredite su aplicación. Su diseño comprobará ámbito/modalidad/permisos antes de presentar campos, archivos o datos. Cambiar estilo no modifica obligatoriedad. |

## 7. Clases y atributos

Las cinco clases reúnen 63 atributos propios, incluidas las colecciones de contacto de Empresa y Centro. Las referencias a Rol, Centro, Instructor y Tipo se representan como asociaciones, no como atributos Long duplicados.

### Empresa

> Representa una organización responsable de operar total o parcialmente una implantación del Sistema y proporciona el contexto organizativo para los datos, actividades, responsabilidades y valores configurables que le correspondan.

| Atributo | Tipo | Multiplicidad |
| --- | --- | --- |
| id | long | 1 |
| codigo | string | 0..1 |
| razon_social | string | 1 |
| nombre_comercial | string | 0..1 |
| identificacion_fiscal | string | 0..1 |
| descripcion | string | 0..1 |
| enlaces | Enlace | 0..* |
| direcciones | Direccion | 0..* |
| emails | Email | 0..* |
| telefonos | Telefono | 0..* |
| observaciones | string | 0..1 |
| activo | boolean | 1 |
| created_at | datetime | 1 |
| updated_at | datetime | 1 |
| deleted_at | datetime | 0..1 |
| personas_contacto | PersonaContacto | 0..* |

**Empresa.id**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

- **ReadOnly:** marcado.
- **Identificación:** marcado.

**Empresa.codigo**

> Referencia interna opcional de Empresa. Cuando se informa es única dentro del Sistema, incluidos registros inactivos o eliminados lógicamente. No sustituye id ni se obtiene de la razón social o de una posición del catálogo.

**Empresa.razon_social**

> Denominación legal o administrativa de Empresa, informada y conservada como referencia de la organización. No se sustituye obligatoriamente por el nombre comercial ni identifica por sí sola de forma única a la entidad.

**Empresa.nombre_comercial**

> Denominación comercial o de presentación de Empresa cuando exista y aporte información distinta de su razón social. Su ausencia no se completa copiando automáticamente otro nombre.

**Empresa.identificacion_fiscal**

> Identificación fiscal de Empresa cuando proceda, conservada como texto con letras y ceros significativos. Su formato, comprobaciones y comparación corresponden al esquema y emisor aplicables; no se valida mediante reglas de un documento personal por analogía ni acredita autenticidad por estar informada.

**Empresa.descripcion**

> Descripción funcional de Empresa, su finalidad o contexto organizativo. No sustituye datos identificativos, relaciones, autorizaciones o hechos conservados.

**Empresa.enlaces**

> Colección derivada de los Enlaces cuyo elemento asociado es esta Empresa. Permite localizar recursos como su sitio web mediante el mecanismo documental existente, conservando en cada Enlace su clasificación y reglas. No es una columna URL, una lista de textos o una segunda copia de esos registros; no se modifica como un atributo escalar.

- **Único:** marcado.
- **Derivado:** marcado.
- **ReadOnly:** marcado.

**Empresa.direcciones**

> Colección derivada de Direcciones cuyo único elemento asociado es esta Empresa. Cada Direccion conserva exactamente un Tipo funcional principal según el uso 140000, padre explícito 100. Opciones iniciales: 1400000001 Principal; 1400000002 Fiscal; 1400000003 Comercial; 1400000004 Envío; 1400000005 Residencia; 1400000006 Centro de formación; 1400000007 Puerto de amarre. La selección depende del contexto admitido para Empresa; la pertenencia al grupo no hace aplicables indiscriminadamente todas las opciones. Conserva los datos postales o referencias funcionales de localización pertinentes, sin imponer una dirección única, un dato obligatorio por Tipo o una estructura postal universal. Varias Direcciones de la misma función son admisibles según contexto. No copia las direcciones de responsables o personas de contacto, ni convierte automáticamente una dirección en Centro. La misma localización física en otras entidades no autoriza a compartir una instancia o fusionar propietarios. Principal no impone unicidad, preferencia efectiva, residencia probada o suficiencia documental por sí solo.

- **Único:** marcado.
- **Derivado:** marcado.
- **ReadOnly:** marcado.

**Empresa.emails**

> Colección derivada de Email cuyo único elemento asociado es esta Empresa. Cada Email tiene exactamente un Tipo funcional principal según el uso 130000, padre explícito 100. Opciones iniciales: 1300000001 Principal; 1300000002 Personal; 1300000003 Profesional; 1300000004 Académico; 1300000005 Notificaciones; 1300000006 Facturación, sujetas a la admisión contextual para Empresa. Representa correos generales o funcionales de la organización, separados de los medios personales de su responsable y de las Personas que actúan como contacto. Pueden coexistir varios correos de la misma función; no se impone uno único por Tipo o una preferencia efectiva por la categoría Principal. No copia o hereda automáticamente los correos de otra entidad ni sincroniza Usuario.email. Un valor registrado o su clasificación no acredita titularidad, verificación, autorización para comunicarse, destino efectivo o éxito de envío.

- **Único:** marcado.
- **Derivado:** marcado.
- **ReadOnly:** marcado.

**Empresa.telefonos**

> Colección derivada de Telefono cuyo único elemento asociado es esta Empresa. Cada Telefono conserva número, extensión cuando corresponda y exactamente un Tipo funcional principal según el uso 130100, padre explícito 100. Opciones iniciales: 1301000001 Principal; 1301000002 Móvil; 1301000003 Fijo; 1301000004 Oficina; 1301000005 Emergencia; 1301000006 Fax, sujetas a la admisión contextual para Empresa. Permite varios números o destinos generales de la organización, incluso del mismo Tipo; no los convierte en teléfonos personales ni sustituye los medios de las Personas que actúan como contacto. No copia o hereda automáticamente los teléfonos de otra entidad o de Persona. Principal no obliga a un número único o preferido por defecto. La existencia del dato no acredita titularidad, capacidad de canal, disponibilidad, autorización para contactar o comunicación realizada.

- **Único:** marcado.
- **Derivado:** marcado.
- **ReadOnly:** marcado.

**Empresa.observaciones**

> Anotaciones internas propias de Empresa cuando sean pertinentes. No sustituyen datos estructurados, documentos, fundamento de una actuación o histórico de cambios.

**Empresa.activo**

> Indica la disponibilidad operativa del registro de Empresa y se inicializa a verdadero. Las consultas ordinarias lo aplican al registro correspondiente; el histórico y sus referencias se conservan. No sustituye autorización, vigencia o validez funcional ni desactiva en cascada otros registros.

- **Initial value:** true.

**Empresa.created_at**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

- **ReadOnly:** marcado.

**Empresa.updated_at**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Empresa.deleted_at**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**Empresa.personas_contacto**

- **Nombre:** personas_contacto.
- **Multiplicidad:** 0..*.
- **Único:** marcar.
- **Tipo:** PersonaContacto.
- **Descripción:**

> Colección derivada de vínculos PersonaContacto cuyo único elemento asociado es esta Empresa, identificados por entidad_type=empresa y entidad_id correspondiente a su identidad. Cada vínculo referencia exactamente una Persona y conserva sus funciones conocidas en ese contexto; puede haber varios vínculos de Personas diferentes. No devuelve copias de Persona ni incluye automáticamente contactos de otros elementos, aunque coincidan nombres o exista adscripción organizativa. Los medios personales se consultan en la Persona de cada vínculo y los medios generales del elemento asociado permanecen en sus colecciones propias. No sustituye responsable, acredita representación legal o concede autorización de comunicación.

- **Derivado:** marcar.
- **ReadOnly:** marcar.
### Centro

> Representa una sede, centro formativo, centro colaborador, instalación o unidad organizativa que puede intervenir dentro del dominio. Puede estar asociado a una Empresa o existir sin adscripción y no debe confundirse con un lugar específico de práctica o examen.

| Atributo | Tipo | Multiplicidad |
| --- | --- | --- |
| id | long | 1 |
| codigo | string | 0..1 |
| nombre | string | 1 |
| nombre_comercial | string | 0..1 |
| descripcion | string | 0..1 |
| direcciones | Direccion | 0..* |
| emails | Email | 0..* |
| telefonos | Telefono | 0..* |
| observaciones | string | 0..1 |
| activo | boolean | 1 |
| created_at | datetime | 1 |
| updated_at | datetime | 1 |
| deleted_at | datetime | 0..1 |
| personas_contacto | PersonaContacto | 0..* |

**Centro.id**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

- **ReadOnly:** marcado.
- **Identificación:** marcado.

**Centro.codigo**

> Referencia interna opcional de Centro, única cuando está informada dentro del Sistema, incluidos registros inactivos o eliminados lógicamente. No exige una Empresa asociada ni sustituye su identificador interno.

**Centro.nombre**

> Denominación informada del Centro como sede, unidad o referencia organizativa. No implica personalidad jurídica o identidad fiscal propias ni determina su aptitud para una actividad concreta.

**Centro.nombre_comercial**

> Denominación comercial o alternativa de Centro cuando exista y tenga significado propio. No se rellena automáticamente con su nombre.

**Centro.descripcion**

> Descripción de Centro y de su contexto organizativo. No establece un aforo general, una ubicación obligatoria de actividades o la condición de principal de una Empresa o Acta.

**Centro.direcciones**

> Colección derivada de Direcciones cuyo único elemento asociado es este Centro. Cada Direccion conserva exactamente un Tipo funcional principal según el uso 140000, padre explícito 100. Opciones iniciales: 1400000001 Principal; 1400000002 Fiscal; 1400000003 Comercial; 1400000004 Envío; 1400000005 Residencia; 1400000006 Centro de formación; 1400000007 Puerto de amarre. La selección depende del contexto admitido para Centro; la pertenencia al grupo no hace aplicables indiscriminadamente todas las opciones. Conserva los datos postales o referencias funcionales de localización pertinentes, sin imponer una dirección única, un dato obligatorio por Tipo o una estructura postal universal. Varias Direcciones de la misma función son admisibles según contexto. No comparte la misma instancia por coincidir físicamente con Empresa, LugarPractica o LugarExamen, ni fusiona sus funciones. No hereda o copia automáticamente las direcciones de Empresa o de las Personas vinculadas. Principal no impone unicidad, preferencia efectiva, residencia probada o suficiencia documental por sí solo.

- **Único:** marcado.
- **Derivado:** marcado.
- **ReadOnly:** marcado.

**Centro.emails**

> Colección derivada de Email cuyo único elemento asociado es este Centro. Cada Email tiene exactamente un Tipo funcional principal según el uso 130000, padre explícito 100. Opciones iniciales: 1300000001 Principal; 1300000002 Personal; 1300000003 Profesional; 1300000004 Académico; 1300000005 Notificaciones; 1300000006 Facturación, sujetas a la admisión contextual para Centro. Representa correos generales o funcionales de la organización, separados de los medios personales de su responsable y de las Personas que actúan como contacto. Pueden coexistir varios correos de la misma función; no se impone uno único por Tipo o una preferencia efectiva por la categoría Principal. No copia o hereda automáticamente los correos de otra entidad ni sincroniza Usuario.email. Un valor registrado o su clasificación no acredita titularidad, verificación, autorización para comunicarse, destino efectivo o éxito de envío.

- **Único:** marcado.
- **Derivado:** marcado.
- **ReadOnly:** marcado.

**Centro.telefonos**

> Colección derivada de Telefono cuyo único elemento asociado es este Centro. Cada Telefono conserva número, extensión cuando corresponda y exactamente un Tipo funcional principal según el uso 130100, padre explícito 100. Opciones iniciales: 1301000001 Principal; 1301000002 Móvil; 1301000003 Fijo; 1301000004 Oficina; 1301000005 Emergencia; 1301000006 Fax, sujetas a la admisión contextual para Centro. Permite varios números o destinos generales de la organización, incluso del mismo Tipo; no los convierte en teléfonos personales ni sustituye los medios de las Personas que actúan como contacto. No copia o hereda automáticamente los teléfonos de otra entidad o de Persona. Principal no obliga a un número único o preferido por defecto. La existencia del dato no acredita titularidad, capacidad de canal, disponibilidad, autorización para contactar o comunicación realizada.

- **Único:** marcado.
- **Derivado:** marcado.
- **ReadOnly:** marcado.

**Centro.observaciones**

> Anotaciones propias de Centro pertinentes para su gestión. No sustituyen instalaciones, localizaciones, condiciones de una actividad, contactos o referencias históricas estructuradas.

**Centro.activo**

> Indica la disponibilidad operativa del registro de Centro y se inicializa a verdadero. Las consultas ordinarias lo aplican al registro correspondiente; el histórico y sus referencias se conservan. No sustituye autorización, vigencia o validez funcional ni desactiva en cascada otros registros.

- **Initial value:** true.

**Centro.created_at**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

- **ReadOnly:** marcado.

**Centro.updated_at**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Centro.deleted_at**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**Centro.personas_contacto**

- **Nombre:** personas_contacto.
- **Multiplicidad:** 0..*.
- **Único:** marcar.
- **Tipo:** PersonaContacto.
- **Descripción:**

> Colección derivada de vínculos PersonaContacto cuyo único elemento asociado es este Centro, identificados por entidad_type=centro y entidad_id correspondiente a su identidad. Cada vínculo referencia exactamente una Persona y conserva sus funciones conocidas en ese contexto; puede haber varios vínculos de Personas diferentes. No devuelve copias de Persona ni incluye automáticamente contactos de otros elementos, aunque coincidan nombres o exista adscripción organizativa. Los medios personales se consultan en la Persona de cada vínculo y los medios generales del elemento asociado permanecen en sus colecciones propias. No sustituye responsable, acredita representación legal o concede autorización de comunicación.

- **Derivado:** marcar.
- **ReadOnly:** marcar.
### Configuracion

**Descripción de la clase:**

> Representa un conjunto identificable de valores y opciones configurables que puede asignarse a una o varias Empresas. Puede corresponder a la Configuracion general o a una Configuracion específica; el fallback hacia la Configuracion general para valores no definidos no constituye una segunda Configuracion asignada a la Empresa.

| Atributo | Tipo | Multiplicidad | Initial literal | Modificadores adicionales |
| --- | --- | --- | --- | --- |
| id | Long | 1 | sin valor | readOnly, Identificación |
| codigo | String | 1 | sin valor | readOnly |
| nombre | String | 1 | sin valor | ninguno |
| descripcion | String | 0..1 | sin valor | ninguno |
| observaciones | String | 0..1 | sin valor | ninguno |
| activo | Boolean | 1 | true | ninguno |
| created_at | DateTime | 1 | sin valor | readOnly |
| updated_at | DateTime | 1 | sin valor | ninguno |
| deleted_at | DateTime | 0..1 | sin valor | ninguno |

**Descripción de Configuracion.id:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Descripción de Configuracion.codigo:**

> Código funcional estable y único que identifica el perfil Configuracion, distinto de su id interno. El texto 1 identifica la general y queda reservado a ella; los perfiles específicos utilizan otros códigos. No se modifica por cambiar valores o Empresas asignadas y no identifica un parámetro ni un nodo de Tipo.

**Descripción de Configuracion.nombre:**

> Denominación de presentación del perfil Configuracion. Debe estar informada, pero coincidencia de nombre o de valores actuales no demuestra igualdad de identidad ni autoriza fusionar perfiles.

**Descripción de Configuracion.descripcion:**

> Finalidad y contexto interpretables del perfil Configuracion cuando sean necesarios. No expresa propiedad exclusiva de una Empresa ni sustituye las reglas de cada parámetro.

**Descripción de Configuracion.observaciones:**

> Anotaciones propias del perfil Configuracion. No sustituyen valores, condiciones, fundamento de cambios o conservación del origen general y específico.

**Descripción de Configuracion.activo:**

> Indica la disponibilidad operativa del registro de Configuracion y se inicializa a verdadero. Las consultas ordinarias lo aplican al registro correspondiente; el histórico y sus referencias se conservan. No sustituye autorización, vigencia o validez funcional ni desactiva en cascada otros registros. La general debe permanecer disponible y no se admite dejar Empresas o usos esenciales sin resolución válida.

**Descripción de Configuracion.created_at:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Descripción de Configuracion.updated_at:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Descripción de Configuracion.deleted_at:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.
### ParametroConfiguracion

**Descripción de la clase:**

> Define una clave estable de ajuste configurable, su significado, clase de valor admitido y condiciones de variación. Se reutiliza en distintos perfiles sin guardar en esta definición el valor propio de ninguno de ellos. Su existencia no habilita una funcionalidad ni concede autorización para modificarla.

| Atributo | Tipo | Multiplicidad | Initial literal | Modificadores adicionales |
| --- | --- | --- | --- | --- |
| id | Long | 1 | sin valor | readOnly, Identificación |
| clave | String | 1 | sin valor | readOnly |
| nombre | String | 1 | sin valor | ninguno |
| descripcion | String | 0..1 | sin valor | ninguno |
| editable | Boolean | 1 | sin valor | ninguno |
| admite_especifica | Boolean | 1 | sin valor | ninguno |
| obligatorio_en_general | Boolean | 1 | sin valor | ninguno |
| observaciones | String | 0..1 | sin valor | ninguno |
| activo | Boolean | 1 | true | ninguno |
| created_at | DateTime | 1 | sin valor | readOnly |
| updated_at | DateTime | 1 | sin valor | ninguno |
| deleted_at | DateTime | 0..1 | sin valor | ninguno |

**Descripción de ParametroConfiguracion.id:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Descripción de ParametroConfiguracion.clave:**

> Clave funcional estable y única del parámetro configurable, compartida por sus valores en distintos perfiles. Identifica su significado y contrato; no se reutiliza para otro ajuste ni cambia al modificar un valor. No es el código del perfil, una referencia arbitraria de Empresa o un permiso.

**Descripción de ParametroConfiguracion.nombre:**

> Denominación informada que permite reconocer el parámetro configurable. La clave estable conserva su identidad y dos nombres coincidentes no autorizan a mezclar significados.

**Descripción de ParametroConfiguracion.descripcion:**

> Explicación del significado, usos y condiciones del parámetro. Complementa su contrato tipado; no se ejecuta como código, consulta o expresión libre introducida por un usuario.

**Descripción de ParametroConfiguracion.editable:**

> Indica si el contrato permite mantener valores de este parámetro mediante las actuaciones responsables. No concede autorización, no habilita modificar su definición y no evita comprobar contexto, dependencias o garantías. Su valor se establece expresamente al definir el parámetro.

**Descripción de ParametroConfiguracion.admite_especifica:**

> Indica si el parámetro admite un valor propio en perfiles específicos. Debe establecerse expresamente en su definición. Cuando no lo admita, no se acepta una particularización para reparar o ignorar el valor general; el origen aplicable se conserva.

**Descripción de ParametroConfiguracion.obligatorio_en_general:**

> Indica si la definición exige un valor propio admisible del parámetro en la Configuracion general. Se informa expresamente; la general no tiene otro fallback superior. Su valor falso no elimina requisitos de suficiencia de un uso concreto.

**Descripción de ParametroConfiguracion.observaciones:**

> Anotaciones de la definición del parámetro, sin sustituir tipo, reglas de admisión, clave estable o histórico de sus valores.

**Descripción de ParametroConfiguracion.activo:**

> Indica la disponibilidad operativa del registro de ParametroConfiguracion y se inicializa a verdadero. Las consultas ordinarias lo aplican al registro correspondiente; el histórico y sus referencias se conservan. No sustituye autorización, vigencia o validez funcional ni desactiva en cascada otros registros. Un parámetro necesario no se retira sin valorar sus usos y valores; no se ignora una definición esencial inválida para resolver por fallback.

**Descripción de ParametroConfiguracion.created_at:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Descripción de ParametroConfiguracion.updated_at:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Descripción de ParametroConfiguracion.deleted_at:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.
### ValorConfiguracion

**Descripción de la clase:**

> Conserva un valor propio expresamente definido para un único parámetro en una única Configuracion. Su contenido utiliza una representación escalar o una referencia tipada coherente con la definición del parámetro. La ausencia de un valor propio admisible se resuelve según las reglas del perfil y la general pertinente; falso y cero válidos siguen siendo valores informados.

| Atributo | Tipo | Multiplicidad | Initial literal | Modificadores adicionales |
| --- | --- | --- | --- | --- |
| id | Long | 1 | sin valor | readOnly, Identificación |
| valor_texto | String | 0..1 | sin valor | ninguno |
| valor_booleano | Boolean | 0..1 | sin valor | ninguno |
| valor_entero | Long | 0..1 | sin valor | ninguno |
| valor_decimal | Decimal | 0..1 | sin valor | ninguno |
| valor_fecha | Date | 0..1 | sin valor | ninguno |
| valor_instante | DateTime | 0..1 | sin valor | ninguno |
| observaciones | String | 0..1 | sin valor | ninguno |
| activo | Boolean | 1 | true | ninguno |
| created_at | DateTime | 1 | sin valor | readOnly |
| updated_at | DateTime | 1 | sin valor | ninguno |
| deleted_at | DateTime | 0..1 | sin valor | ninguno |

**Descripción de ValorConfiguracion.id:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Descripción de ValorConfiguracion.valor_texto:**

> Contenido de texto del valor propio cuando esa sea la clase de valor admitida por su parámetro. Se utiliza exclusivamente esta representación escalar o una de las referencias tipadas admitidas, nunca varias a la vez. Su ausencia aislada no significa ausencia del valor si otra representación válida está informada.

**Descripción de ValorConfiguracion.valor_booleano:**

> Contenido de booleano del valor propio cuando esa sea la clase de valor admitida por su parámetro. Se utiliza exclusivamente esta representación escalar o una de las referencias tipadas admitidas, nunca varias a la vez. Su ausencia aislada no significa ausencia del valor si otra representación válida está informada. Falso es un valor presente y no activa fallback.

**Descripción de ValorConfiguracion.valor_entero:**

> Contenido de entero del valor propio cuando esa sea la clase de valor admitida por su parámetro. Se utiliza exclusivamente esta representación escalar o una de las referencias tipadas admitidas, nunca varias a la vez. Su ausencia aislada no significa ausencia del valor si otra representación válida está informada. Cero es un valor presente y no activa fallback.

**Descripción de ValorConfiguracion.valor_decimal:**

> Contenido de decimal exacto del valor propio cuando esa sea la clase de valor admitida por su parámetro. Se utiliza exclusivamente esta representación escalar o una de las referencias tipadas admitidas, nunca varias a la vez. Su ausencia aislada no significa ausencia del valor si otra representación válida está informada. Cero es un valor presente y no activa fallback.

**Descripción de ValorConfiguracion.valor_fecha:**

> Contenido de fecha de calendario sin hora del valor propio cuando esa sea la clase de valor admitida por su parámetro. Se utiliza exclusivamente esta representación escalar o una de las referencias tipadas admitidas, nunca varias a la vez. Su ausencia aislada no significa ausencia del valor si otra representación válida está informada. Representa una opción temporal configurada, no un registro de hecho funcional de Fecha; no se inventan componentes de calendario.

**Descripción de ValorConfiguracion.valor_instante:**

> Contenido de instante con fecha y hora del valor propio cuando esa sea la clase de valor admitida por su parámetro. Se utiliza exclusivamente esta representación escalar o una de las referencias tipadas admitidas, nunca varias a la vez. Su ausencia aislada no significa ausencia del valor si otra representación válida está informada. Representa un valor temporal del ajuste, distinto de sus timestamps técnicos y del registro de un hecho funcional; su zona y precisión deben ser interpretables.

**Descripción de ValorConfiguracion.observaciones:**

> Anotaciones del valor propio configurado. No sustituyen su contenido tipado, referencia, origen, reglas o fundamento histórico de una actuación.

**Descripción de ValorConfiguracion.activo:**

> Indica la disponibilidad operativa del registro de ValorConfiguracion y se inicializa a verdadero. Las consultas ordinarias lo aplican al registro correspondiente; el histórico y sus referencias se conservan. No sustituye autorización, vigencia o validez funcional ni desactiva en cascada otros registros. La retirada autorizada de un valor específico puede dejar de particularizar ese parámetro; se conserva su contenido histórico y se resuelve el origen aplicable. Un valor propio inválido no se ignora como si estuviera ausente.

**Descripción de ValorConfiguracion.created_at:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Descripción de ValorConfiguracion.updated_at:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Descripción de ValorConfiguracion.deleted_at:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 8. Asociaciones de responsabilidad, clasificación y valores

Asociación ordinaria, sin agregación/composición ni flecha explícita; paquete Organizacion. Reutilizar extremos existentes. Las dos asociaciones base se conservan sin alterar roles, multiplicidades o identidades.

**Empresa — Persona, uso responsable:** junto a Persona, rol responsable [0..1]; junto a Empresa, rol empresas_bajo_responsabilidad [0..*].

**Nombre de asociación:** `responsableEmpresa`. **Extremos:** Empresa: `empresas_bajo_responsabilidad` [0..*]; Persona: `responsable` [0..1].


> Relaciona Empresa con una Persona de referencia responsable de su gestión organizativa cuando esté identificada. No duplica sus datos personales ni la convierte en Usuario, autor de cambios o Administrador del Sistema. La ausencia no se suple con una identidad ficticia; la referencia no concede facultades.

**Centro — Persona, uso responsable:** junto a Persona, rol responsable [0..1]; junto a Centro, rol centros_bajo_responsabilidad [0..*].

**Nombre de asociación:** `responsableCentro`. **Extremos:** Centro: `centros_bajo_responsabilidad` [0..*]; Persona: `responsable` [0..1].


> Relaciona Centro con una Persona responsable de referencia cuando exista. No obliga a que sea la misma que la responsable de Empresa ni expresa autoría, permisos o una participación efectiva en un Acta.

**Centro — Tipo, uso tipo_centro:** junto a Tipo, rol tipo_centro [1]; junto a Centro, rol centros_por_tipo [0..*].

**Nombre de asociación:** `tipoCentro`. **Extremos:** Centro: `centros_por_tipo` [0..*]; Tipo: `tipo_centro` [1].


> Clasifica la modalidad principal de Centro según el uso y la Configuracion efectiva. Grupo Tipo inicial 311000 — Modalidades de centro; valores iniciales 3110000001, 3110000002, 3110000003, 3110000004, 3110000005 y 3110000006. Pertenencia y disponibilidad se comprueban mediante la jerarquía explícita y reglas del uso, no por prefijo o nivel. La clasificación no demuestra propiedad jurídica, aptitud o función principal de un Acta.

**ParametroConfiguracion — Tipo, uso tipo_valor:** junto a Tipo, rol tipo_valor [1]; junto a ParametroConfiguracion, rol parametros_por_tipo_valor [0..*].

**Nombre de asociación:** `tipoValor`. **Extremos:** ParametroConfiguracion: `parametros_por_tipo_valor` [0..*]; Tipo: `tipo_valor` [1].


> Determina la clase de contenido admitida por el parámetro, como texto, booleano, entero, decimal, fecha, instante o referencia tipada. Grupo Tipo inicial 011400 — Clases de valor configurable; valores iniciales 0114000001, 0114000003, 0114000006, 0114000007, 0114000008, 0114000009, 0114000010, 0114000011, 0114000012 y 0114000013. Son metadatos funcionales del ajuste, no tipos UML o SQL ni algoritmos habilitados por una etiqueta. Cambiar el tipo de un parámetro utilizado requiere preservar la interpretación de sus valores e histórico.

**ParametroConfiguracion — Tipo, uso grupo_valores_tipo:** junto a Tipo, rol grupo_valores_tipo [0..1]; junto a ParametroConfiguracion, rol parametros_con_grupo_tipo [0..*].

**Nombre de asociación:** `grupoValoresTipo`. **Extremos:** ParametroConfiguracion: `parametros_con_grupo_tipo` [0..*]; Tipo: `grupo_valores_tipo` [0..1].


> Referencia el anclaje general de clasificación cuando el parámetro guarda un valor de Tipo. Para ese caso debe estar informado; en los demás queda ausente. Anclajes iniciales según la clave: 012100 para idioma, 011220 para formato de fecha, 511200 para prioridad y 510100 para recurrencia. Es referencia a un agrupador admitido como anclaje, no un valor elegido ni una autorización para ofrecer todo el catálogo; la selección efectiva respeta particularizaciones y reglas del uso.

**Configuracion — ValorConfiguracion, uso valores_propios:** junto a ValorConfiguracion, rol valores_propios [0..*]; junto a Configuracion, rol configuracion [1].

**Nombre de asociación:** `valoresConfiguracion`. **Extremos:** Configuracion: `configuracion` [1]; ValorConfiguracion: `valores_propios` [0..*].


> Relaciona cada Configuracion con los valores propios que conserva para sus parámetros. Cada valor pertenece a un único perfil y la pareja perfil y parámetro identifica una única ficha de valor. No se copia la general completa al crear una específica ni se almacena como propio un valor meramente heredado.

**ParametroConfiguracion — ValorConfiguracion, uso valores_configurados:** junto a ValorConfiguracion, rol valores_configurados [0..*]; junto a ParametroConfiguracion, rol parametro [1].

**Nombre de asociación:** `parametroValor`. **Extremos:** ParametroConfiguracion: `parametro` [1]; ValorConfiguracion: `valores_configurados` [0..*].


> Relaciona la definición de un parámetro con sus valores propios en distintos perfiles. Cada valor interpreta su contenido mediante una única definición; no puede haber dos fichas para la misma pareja perfil y parámetro. La definición no contiene el valor general ni concede facultades de mantenimiento.

**ValorConfiguracion — Rol, uso valor_rol:** junto a Rol, rol valor_rol [0..1]; junto a ValorConfiguracion, rol valores_configuracion_por_rol [0..*].

**Nombre de asociación:** `valorRol`. **Extremos:** ValorConfiguracion: `valores_configuracion_por_rol` [0..*]; Rol: `valor_rol` [0..1].


> Referencia el Rol elegido como contenido propio cuando el parámetro admite esa clase de referencia. Se informa esta relación o una sola representación admitida del valor, nunca varias. La referencia debe existir y satisfacer las condiciones de disponibilidad, contexto y uso; no se sustituye por un identificador en un texto libre. El Rol por defecto se materializa en UsuarioRol sólo mediante el proceso responsable; configurar la referencia no asigna Roles ni concede Permisos.

**ValorConfiguracion — Centro, uso valor_centro:** junto a Centro, rol valor_centro [0..1]; junto a ValorConfiguracion, rol valores_configuracion_por_centro [0..*].

**Nombre de asociación:** `valorCentro`. **Extremos:** ValorConfiguracion: `valores_configuracion_por_centro` [0..*]; Centro: `valor_centro` [0..1].


> Referencia el Centro elegido como contenido propio cuando el parámetro admite esa clase de referencia. Se informa esta relación o una sola representación admitida del valor, nunca varias. La referencia debe existir y satisfacer las condiciones de disponibilidad, contexto y uso; no se sustituye por un identificador en un texto libre. Es propuesta por defecto, no participación o asignación efectiva en un Acta, ni principal estable de Empresa.

**ValorConfiguracion — Instructor, uso valor_instructor:** junto a Instructor, rol valor_instructor [0..1]; junto a ValorConfiguracion, rol valores_configuracion_por_instructor [0..*].

**Nombre de asociación:** `valorInstructor`. **Extremos:** ValorConfiguracion: `valores_configuracion_por_instructor` [0..*]; Instructor: `valor_instructor` [0..1].


> Referencia el Instructor elegido como contenido propio cuando el parámetro admite esa clase de referencia. Se informa esta relación o una sola representación admitida del valor, nunca varias. La referencia debe existir y satisfacer las condiciones de disponibilidad, contexto y uso; no se sustituye por un identificador en un texto libre. Es propuesta por defecto, no participación o asignación efectiva en un Acta, ni principal estable de Empresa.

**ValorConfiguracion — Tipo, uso valor_tipo:** junto a Tipo, rol valor_tipo [0..1]; junto a ValorConfiguracion, rol valores_configuracion_por_tipo [0..*].

**Nombre de asociación:** `valorTipo`. **Extremos:** ValorConfiguracion: `valores_configuracion_por_tipo` [0..*]; Tipo: `valor_tipo` [0..1].


> Referencia el Tipo elegido como contenido propio cuando el parámetro admite esa clase de referencia. Se informa esta relación o una sola representación admitida del valor, nunca varias. La referencia debe existir y satisfacer las condiciones de disponibilidad, contexto y uso; no se sustituye por un identificador en un texto libre. Los valores se seleccionan en la rama efectiva definida para el parámetro. Usos iniciales: 012100 idioma, 011220 formato, 511200 prioridad y 510100 recurrencia; no se acepta cualquier Tipo ni un agrupador como valor por su mera existencia.

## 9. Persistencia lógica y conservación

| Clase / tabla prevista | Identidad y campos | Relaciones/restricciones |
| --- | --- | --- |
| Empresa / empresas | id propio; razon_social obligatoria; codigo opcional único; nombre comercial, identificación fiscal y anotaciones opcionales; comunes | configuracion_id obligatorio y no único; responsable_id opcional a Persona. Identificación fiscal: validar duplicidad y alcance conforme al esquema/emisor conocido; no UK universal por un texto de emisor desconocido. Enlaces derivados no son columna |
| Centro / centros | id propio; nombre obligatorio, codigo opcional único, denominaciones/anotaciones; comunes | empresa_id opcional; tipo_centro_id obligatorio; responsable_id opcional. Sin es_principal o capacidad. No cascadas de borrado de relaciones históricas |
| Configuracion / configuraciones | id propio generado; codigo único/estable, nombre; anotaciones/comunes | codigo textual1 reservado y disponible para general, distinto de PK. Sin empresa_id exclusivo, valor único, editable universal o padre de fallback |
| ParametroConfiguracion / parametros_configuracion | id propio; clave única/estable, nombre, contrato explícito y comunes | tipo_valor_id obligatorio; grupo_valores_tipo_id opcional bajo condición de referenciaTipo. No valor general dentro de esta tabla |
| ValorConfiguracion / valores_configuracion | id propio; seis contenidos escalares opcionales, anotaciones/comunes | configuracion_id/parametro_id obligatorios; valor_rol_id/valor_centro_id/valor_instructor_id/valor_tipo_id opcionales. UK por pareja en todos los estados; exactamente una representación y coherencia con tipo del parámetro |

Campos comunes de las cinco tablas conforme a NOM-003, con conservación de referencias y FK restrictivas de eliminaciones que rompan el histórico. UK de codigo/clave incluyen inactivos/eliminados lógicamente, sin convertir Unique de una colección UML en índice. En valor, la condición local de una sola representación puede realizarse con CHECK adecuado al motor; coherencia del tipo referenciado y sus condiciones requiere validación del servicio/transacción o garantía de datos equivalente, no un CHECK local que suponga consultar otra tabla sin soporte.

Antes de generar se fijarán motor/versiones, longitudes/cotejamientos, Decimal precisión/escala, Date/DateTime zona y precisión, generación de id, índices por accesos/FK y restricciones concretas. No se toma una equivalencia automática del generador como diseño verificado. Esta ficha no acredita ERD, DDL o migraciones ejecutados.

**Historia de configuración:** conservar revisiones/actuaciones de perfil y valores con referencia estable a la misma identidad, versión, actor/origen/fundamento pertinentes y contenido/estado/referencias interpretables. Se prevén estructuras auxiliares de historial de configuración y valor al realizar datos, sin clases de dominio añadidas por rutina. Una lectura de general/específica actual o Auditoria aislada no reconstruye el origen aplicado a un Acta o UsuarioRol anterior; el proceso que materializa el hecho conserva sus valores/referencias suficientes. La configuración no reescribe esos hechos. Excepciones a mutabilidad de campos comunes de filas históricas inmutables se documentarán en el diseño de datos.

Las bajas o retiradas siguen sus actuaciones responsables. activo/deleted_at no crean CU, facultades o restauraciones; la existencia de una clase de valor no convierte su mantenimiento en CRUD abierto. El detalle de selección de Tipo, contactos, Enlace y Fecha conserva sus mecanismos propietarios, sin nuevas superclases ni FK polimórficas universales creadas aquí.

## 10. Contactos y límites de la vista

Empresa y Centro conservan medios generales propios y colecciones derivadas de vínculos PersonaContacto. Cada vínculo referencia una Persona y un único elemento asociado admitido; sus medios personales se consultan desde Persona. No se duplican los medios ni se atribuyen permisos mediante los puestos o funciones del contacto. El contrato completo del vínculo pertenece a DC-032.

La resolución de Configuracion es común al proyecto. Una función deshabilitada no exige datos exclusivos de ella ni fabrica valores ficticios. No elimina hechos anteriores, suple permisos o altera retroactivamente decisiones. Esta ficha no acredita catálogo cargado, interfaz construida ni esquema físico ejecutado.
