# DC-000 — Marco de diagramas de clases

**Versión:** 1.2 · **Estado:** Consolidado · **Edición documental:** 2026-11-19

**Descripción:** Criterios comunes para documentar clases, relaciones, multiplicidades e identidad del modelo.

**Autor:** Miguel Ángel Pastora Pereila

## Índice

- [1. Propósito](#1-propósito)
- [2. Responsabilidad de la familia DC](#2-responsabilidad-de-la-familia-dc)
- [3. Alcance](#3-alcance)
- [4. Fuentes de un diagrama de clases](#4-fuentes-de-un-diagrama-de-clases)
- [5. Criterios para crear un DC](#5-criterios-para-crear-un-dc)
- [6. Modelo único y vistas](#6-modelo-único-y-vistas)
- [7. Paquetes y propiedad de clases](#7-paquetes-y-propiedad-de-clases)
- [8. Clases y generalizaciones](#8-clases-y-generalizaciones)
- [9. Asociaciones y multiplicidades](#9-asociaciones-y-multiplicidades)
- [10. Relaciones con información propia](#10-relaciones-con-información-propia)
- [11. Elementos transversales](#11-elementos-transversales)
- [12. Nivel de detalle](#12-nivel-de-detalle)
- [13. Trazabilidad](#13-trazabilidad)
- [14. Relación con la implementación en Visual Paradigm 17](#14-relación-con-la-implementación-en-visual-paradigm-17)
- [15. Estructura de los documentos DC](#15-estructura-de-los-documentos-dc)
- [16. Documentación canónica y artefactos](#16-documentación-canónica-y-artefactos)
- [17. Inventario de diagramas](#17-inventario-de-diagramas)
- [18. Evolución y mantenimiento](#18-evolución-y-mantenimiento)
- [19. Criterios de calidad](#19-criterios-de-calidad)
- [20. Descripciones comunes de identidad y metadatos](#20-descripciones-comunes-de-identidad-y-metadatos)
- [21. Validación de datos](#21-validación-de-datos)
- [22. Nombres, documentación y alcance de la edición](#22-nombres-documentación-y-alcance-de-la-edición)

## 1. Propósito

Establecer el marco común aplicable a los documentos de la familia `DC — Diagramas de clases`.

`DC-000` determina cómo documentar, construir y revisar vistas estructurales del modelo UML sin convertir cada diagrama en una copia independiente del modelo ni anticipar decisiones de persistencia.

## 2. Responsabilidad de la familia DC

La familia `DC` documenta vistas UML estructurales destinadas a comprender y revisar clases, responsabilidades, relaciones, generalizaciones, multiplicidades, paquetes y restricciones relevantes del modelo.

Un documento `DC` no decide por sí solo qué conceptos existen. Esa responsabilidad procede principalmente de `DOM-*`, RF/RN, procesos, casos de uso, arquitectura y decisiones de diseño vigentes.

## 3. Alcance

La familia podrá representar:

* clases y clases abstractas cuando estén justificadas;
* asociaciones y roles;
* multiplicidades;
* generalizaciones;
* agregaciones o composiciones cuando su semántica esté consolidada;
* clases asociativas o clases relacionales;
* interfaces cuando exista una responsabilidad previamente justificada;
* restricciones y notas necesarias para interpretar la vista;
* paquetes y dependencias cuando aporten información estable.

No pertenece al alcance ordinario de un `DC` decidir tablas, FK, índices, constraints, servicios, endpoints, controladores o estructuras específicas de implementación.

## 4. Fuentes de un diagrama de clases

La fuente conceptual principal será `DOM-003`. Deberán contrastarse además, según el ámbito:

* `DOM-000`, `DOM-001` y `DOM-002`;
* requisitos funcionales y no funcionales;
* procesos;
* casos de uso y diagramas de comportamiento cuando revelen responsabilidades estructurales;
* arquitectura;
* decisiones `ADR`;
* normativa cuando determine estructura de dominio;
* documentación histórica únicamente como fuente de contraste.

Cuando exista contradicción deberá corregirse primero la fuente responsable y propagarse después al `DC`.

## 5. Criterios para crear un DC

Se creará un documento `DC` únicamente cuando una vista estructural aporte valor suficiente para comprender, revisar, comunicar o construir el modelo.

No existirá correspondencia obligatoria:

`1 paquete = 1 DC`

`1 clase = 1 DC`

`1 CU = 1 DC`.

Una vista podrá abarcar un paquete, parte de un paquete, varias responsabilidades relacionadas o una preocupación transversal.

## 6. Modelo único y vistas

Visual Paradigm mantendrá un único conjunto de elementos UML reutilizables. Los diagramas serán vistas de ese modelo.

Por tanto:

* una clase se creará una sola vez;
* la misma clase podrá aparecer en varios diagramas;
* su aparición en otra vista no autoriza duplicarla;
* ocultar atributos, operaciones o relaciones en una vista no modifica el elemento del modelo;
* cada clase conservará un único paquete propietario.

## 7. Paquetes y propiedad de clases

La organización inicial de paquetes se encuentra definida en `DOM-003` por D8. Los `DC` deberán respetarla mientras no exista una revisión por impacto suficientemente justificada.

En Visual Paradigm 17 podrá utilizarse el paquete técnico `Clases` como contenedor común de los paquetes conceptuales del modelo estructural, con el fin de mantenerlos separados en el Model Explorer de otros elementos del proyecto, como diagramas, actores u otros artefactos UML.

`Clases` no constituye un paquete conceptual del dominio, no asume la propiedad semántica de las clases y no modifica la estructura conceptual definida por D8. A efectos de responsabilidad conceptual, `Organizacion`, `Personas`, `Seguridad`, `Academico`, `RecursosLogistica`, `Comunicaciones`, `Economia` y `Transversales` continúan siendo los paquetes raíz del modelo de clases.

Por tanto, una ubicación física como `Clases::Personas::Persona` en el Model Explorer se interpretará conceptualmente como pertenencia de `Persona` al paquete `Personas`; el nivel `Clases` tendrá exclusivamente finalidad organizativa dentro del proyecto de Visual Paradigm.

Mostrar clases de paquetes distintos en una misma vista será válido cuando ayude a comprender una relación transversal.

## 8. Clases y generalizaciones

Las clases utilizarán las denominaciones canónicas normalizadas conforme a `NOM-002`.

Las generalizaciones solo se representarán cuando exista una relación conceptual estable «es un». Actualmente deberán preservarse especialmente:

`Persona <|-- Alumno`

`Persona <|-- Instructor`

`Requisito <|-- Prerrequisito`.

No deberán introducirse superclases artificiales únicamente para compartir atributos o simplificar técnicamente asociaciones.

## 9. Asociaciones y multiplicidades

Las asociaciones y multiplicidades deberán proceder de las relaciones conceptuales consolidadas.

Una relación N:M podrá representarse como asociación N:M mientras no necesite información propia. La futura necesidad de una tabla intermedia no obliga a crear anticipadamente una clase UML conceptual.

Las multiplicidades se documentarán desde el significado funcional, no desde la futura FK.

## 10. Relaciones con información propia

Cuando una participación o relación posea información, Estado, Fechas, función, Resultado, trazabilidad u otras propiedades propias, deberá representarse de forma que conserve esa responsabilidad.

La elección entre clase ordinaria conectada por asociaciones y `Association Class` UML se realizará caso por caso. No se impondrá una única solución por uniformidad visual.

## 11. Elementos transversales

`Tipo`, `Fecha`, `Documento`, `Auditoria`, `Configuracion`, `Notificacion`, `ApunteCausante` y otros conceptos transversales deberán representarse sin crear superclases artificiales de todos sus posibles elementos asociados.

Cuando la relación transversal no pueda mostrarse exhaustivamente sin degradar la legibilidad, el diagrama podrá utilizar una vista parcial y documentación complementaria, siempre que no falsee la semántica consolidada.

## 12. Nivel de detalle

Cada `DC` deberá elegir conscientemente su nivel de detalle. Podrá mostrar:

* solo clases y relaciones principales;
* multiplicidades y roles;
* restricciones;
* atributos;
* operaciones;
* o una combinación de estos elementos.

La inclusión de atributos u operaciones no será obligatoria en las primeras vistas estructurales. Se incorporarán cuando su responsabilidad haya sido revisada y aporten valor.

### 12.1. Registro transversal de datos directos, clasificaciones y hechos temporales

**Precisión del responsable, 2026-10-28:** durante el detalle de cada clase se indicará qué propiedades se conservan directamente, cuáles se relacionan con `Tipo` y cuáles se representan mediante `Fecha` clasificada por `Tipo`. Una misma clase puede tener varios usos diferentes de estas responsabilidades. El registro debe servir a UML, diseño de datos, generación, implementación, validación, catálogos iniciales e histórico, sin reconstruir su significado desde el nombre de una columna.

Este criterio aplica las decisiones ya vigentes de DOM-003 §§3.7/12.5, DC-016 y DC-018. No crea clases, ramas o asociaciones por sí solo. Las fichas de cada bloque concretan sus usos y restricciones.

| Clase de dato | Qué debe constar en el detalle de la clase |
| --- | --- |
| Dato directo | Propietario, significado, nombre, tipo de dominio, multiplicidad, mutabilidad, derivación, fuente y restricciones; ejemplos: nombre y apellidos de Persona |
| Propiedad clasificada por Tipo | Función concreta de la clasificación, elemento que recibe el valor, rol/nombre, subárbol o anclaje y reglas de admisión aplicables, uno o varios valores y obligatoriedad, contexto/Configuracion, disponibilidad e interpretación histórica |
| Hecho temporal mediante Fecha | Elemento asociado, significado funcional, Tipo que lo clasifica, precisión necesaria, repetición e histórico, obligatoriedad y coherencia temporal; distinguir el hecho de un timestamp técnico |
| Diseño pendiente | Decisión abierta identificada con fuente y fase responsable; no suplirla con un Boolean, texto libre, código fijo o FK inventados para completar una tabla |

**Varios usos de Tipo en la misma clase:** describir cada propiedad por separado; un Tipo de documento y una clasificación de sexo registrado no son un único dato genérico `tipo`. Reutilizar la clase `Tipo` y diferenciar roles/propiedades cuando se incorporen al modelo. La representación de una propiedad tipada por Tipo y la asociación que la materialice deben conservar una misma semántica, sin duplicar dos relaciones independientes para un mismo dato. No fijar profundidad, longitud o prefijo del código como regla universal de pertenencia; contrastar DOM-004 y las reglas aplicables al elemento asociado.

**Fecha y su Tipo:** cada Fecha funcional pertenece a un único elemento asociado y tiene exactamente un Tipo; el elemento puede conservar múltiples Fechas. Nacimiento, alta, baja, revisión o vencimiento son significados distintos cuando estén admitidos, no nombres que obliguen a añadir columnas Date/DateTime en todas las clases. Puede haber varias Fechas del mismo Tipo para hechos históricos diferentes; no declarar unicidad universal por elemento/Tipo ni sobrescribir automáticamente la anterior. La selección de fecha vigente, última o aplicable requiere regla del contexto. El dato derivado, como una edad calculada, se distingue del hecho temporal de origen.

**Decisión técnica conservada:** la persistencia transversal polimórfica de Fecha ya está cerrada en DOM-003 y DC-018. Este registro no vuelve a dejar esa elección abierta ni la sustituye por FK convencionales hacia múltiples tablas. Columnas, índices y restricciones concretos corresponden a NOM-003 y al diseño de datos. No añadir una superclase Fechable/ConceptoDominio ni una clase TipoFecha.

**Trazabilidad para las fases siguientes:** conservar por cada uso clase/propietario y dato funcional, representación UML prevista o existente, rol y multiplicidad, referencia de Tipo/Fecha y su catálogo/anclaje, fuente, necesidad/obligatoriedad, contexto, reglas/histórico, estado de definición y materialización, y mapeo pendiente o aprobado. Antes de generar datos, revisar que se preservan restricciones, referencias y datos iniciales aplicables; no afirmar que un atributo UML genera por sí solo las cargas de catálogo o todas las reglas SQL. La reutilización en varias vistas no duplica la propiedad del mismo elemento de modelo.

El ejemplo de sexo registrado reconoce el uso de Tipo cuando esté admitido por su finalidad; no impone una lista cerrada, un Boolean o su obligatoriedad universal en Persona. DOM-004 mantiene la delimitación funcional y sus opciones en reserva hasta el detalle responsable.

### 12.2. Recuperación de clases y conservación mediante disponibilidad operativa

El responsable confirma que debe recuperarse el tratamiento de las clases anteriores y su uso de **activo para evitar el borrado ordinario**, tanto en Persona como en las demás responsabilidades. La revisión histórica por clase (documentación de trabajo) documenta 47 fichas, 44 tablas de atributos y activo Boolean obligatorio en 41; conserva también diferencias de estados y borrado lógico. Se usa como base a adaptar, con procedencia y correspondencia, no como un copiado uniforme de campos físicos.

Al detallar cada clase, registrar responsabilidad/propietario, identidad y persistencia pendiente, datos/relaciones, usos Tipo/Fecha, ciclo de vida, histórico/auditoría y operaciones justificadas. Recuperar activo cuando represente su disponibilidad operativa; precisar significado de true/false, obligatoriedad, valor inicial si está definido, mutabilidad autorizada, efectos en selección/uso e interpretación de registros históricos. No crear una superclase común sólo para heredar ese campo.

Desactivar conserva identidad y relaciones; no provoca eliminación/cascadas funcionales ni reinterpreta hechos anteriores. No confundir activo con Estado de negocio, vigencia, permisos o deleted_at. Si otro dato representa la misma condición, decidir una única fuente o derivación y evitar estados contradictorios. Cuando existan estados funcionales específicos, anulación/rectificación o conservación inmutable, mantener sus reglas y excepciones. La ausencia histórica de activo también se revisa; no se rellena por uniformidad.

La política técnica de borrado lógico se decide por clase en su diseño responsable. El histórico muestra deleted_at en muchas tablas y deja SoftDeletes pendiente o incluso no recomendado en otros documentos; no se aprueba globalmente por esa repetición. En particular, no aplicar borrado ordinario/activo a Auditoria para sustituir su responsabilidad de conservación. Las clases técnicas históricas no se recrean sin necesidad arquitectónica actual.

La incorporación del atributo no habilita un procedimiento de baja/reactivación, un actor o un método genérico por sí sola. Cada actuación exige sus fuentes y facultades responsables. DC-001 concreta la disponibilidad independiente de Persona y sus especializaciones.

### 12.3. Criterios comunes del perfil

el estado normal de creación es activo; los registros inactivos quedan fuera de consultas, informes y documentación ordinarios, salvo los específicos de ese estado. Se desarrollan clases por bloques funcionales, recuperando el histórico y aislando sólo los casos que requieran estudio específico.

**Disponibilidad:** donde exista el indicador, activo es Boolean obligatorio con valor inicial **true**. La creación normal no admite un default false o desconocido. Una importación histórica conserva el estado real de origen mediante su procedimiento específico; no reactiva registros por aplicar el valor por defecto. Las selecciones y listados ordinarios filtran por activo; los usos expresos de inactivos/históricos deben identificarse y respetar autorización. Este filtro no borra referencias ni oculta hechos de un documento histórico porque después se desactive una Persona, Tipo, recurso u otro elemento referido. La condición se aplica al registro objeto de selección, sin filtrar indiscriminadamente todas sus referencias y perder información. En cada proceso, anulado y otros estados funcionales conservarán su significado; no se sustituye una anulación académica/contable por un cambio de Boolean. No se añade activo a Auditoria o responsabilidades inmutables por uniformidad.

| Elemento común | Criterio de diseño que se registra desde ahora | Materialización y límite |
| --- | --- | --- |
| Identificador interno | Identidad técnica única, estable, obligatoria y autogenerada de cada registro persistente; no editable por el usuario ni reutilizable tras desactivar | Nombre de referencia id. Se recupera Long como candidato histórico; motor, capacidad y mecanismo de generación se fijan en el mapeo. La unicidad se exige en su tabla, no se presupone global entre tablas. No inventar un segundo identificador para una especialización antes de decidir herencia |
| Clave funcional | Código, referencia u otra combinación que identifique funcionalmente el registro cuando exista esa necesidad | Es clave alternativa, no reemplazo automático de la identidad interna. Precisar campos, ámbito Empresa/año/Tipo, obligatoriedad, normalización y mutabilidad por clase. Nombre/apellidos no son clave única de Persona |
| Restricción única | Toda clave candidata acordada tendrá una restricción que garantice su unicidad en datos | Registrar combinación y ámbito completo antes de crear índices. La casilla Unique de una propiedad UML no configura por sí sola un índice SQL. La baja no libera por defecto códigos/identidades históricas; su reutilización requiere regla expresa |
| created_at | Instante técnico de creación persistida, obligatorio e inicializado automáticamente; estable después del alta | DateTime lógico, generado por el sistema; precisar zona/precisión y proveedor al mapear. No es Fecha de nacimiento, matrícula o alta funcional |
| updated_at | Instante técnico de la última modificación persistida, obligatorio; en el alta coincide con created_at y cambia al modificar el registro | Mismo criterio temporal técnico. No cambia por una lectura y no sustituye un historial de modificaciones ni Auditoria |
| deleted_at | Campo común técnico de tablas persistentes ordinarias según NOM-003 §§16–17; omisión sólo como excepción justificada | DateTime opcional, NULL al crear. No equivale a desactivación ni concede facultad de eliminación; procedimiento, filtros, restauración e integridad se fijan por responsabilidad |
| Relaciones y referencias | Las asociaciones y generalizaciones UML conservan su contrato | No duplicar ahora una asociación mediante columnas *_id independientes ni repetir datos de Persona en Alumno/Instructor/Usuario |

Los nombres técnicos de referencia son **created_at, updated_at y deleted_at**; no create_at, update_at o delete_at. Estas decisiones constituyen el contrato lógico de persistencia para las responsabilidades persistentes ordinarias. No equivalen a haber configurado columnas, PK, UK, FK o DDL en Visual Paradigm. Antes de generar se registrará la correspondencia clase/tabla: herencia de Persona, tablas asociativas, identidad y timestamps de cada registro. No crear una clase base artificial para repartir campos ni repetir propiedades heredadas. En registros inmutables, updated_at no habilita su modificación; la excepción o mantenimiento del instante inicial deberá constar en su mapeo.

Cada ficha reúne el conjunto funcional de clases, identidad, atributos, usos de Tipo/Fecha, relaciones, ciclo de vida y restricciones. El diseño lógico distingue atributos de dominio y campos físicos heredados o técnicos. Las decisiones esenciales abiertas impiden considerar completada la realización correspondiente.

## 13. Trazabilidad

Cada documento `DC` deberá identificar las fuentes que justifican sus elementos y decisiones relevantes.

Como patrón general:

`DOM / RN / RF / PRC / CU / ADR`
`-> decisión estructural`
`-> DC`
`-> modelo UML`.

La cadena podrá ser más corta cuando exista una fuente conceptual directa suficiente.

## 14. Relación con la implementación en Visual Paradigm 17

La semántica estructural de la familia `DC` pertenece a este marco, a las fuentes responsables y a `NOM-002`. El documento canónico `DC-*` conserva propósito, alcance, fuentes, trazabilidad, decisiones estructurales, paquetes, clases, relaciones, multiplicidades, restricciones y `Documentation` canónica. Visual Paradigm conserva una materialización UML editable de esas decisiones; XMI, imágenes y exportaciones son mecanismos de contraste, intercambio o evidencia y no fuentes semánticas independientes.

La organización técnica del Model Explorer puede incorporar contenedores destinados exclusivamente a ordenar los elementos del proyecto. En particular, `Clases` puede contener los paquetes conceptuales del modelo estructural sin convertirse por ello en un nuevo nivel del dominio ni alterar sus responsabilidades.

La herramienta no decide qué clases existen, qué significado tienen ni qué conceptos deben persistirse.

### 14.1. Ubicación de los JPG de diagramas de clase

Los JPG de los diagramas de clase se conservan en **documentacion/07-diseno/imagenes/diagramas-clase/**, ruta relativa al proyecto comunicada por el responsable el 2026-11-10. Se mantiene separada de la fuente Markdown y sus guías. Esta ubicación no desplaza la autoridad funcional a las imágenes ni cambia el XMI o el cierre de los diagramas.

Al enlazar una imagen concreta desde un documento, calcular la ruta relativa desde la carpeta de ese documento y utilizar el nombre físico real del JPG, sin suponer un archivo por número o renombrar por sufijos de carga. Los registros históricos pueden identificar las evidencias por su nombre original. No se infiere por esta decisión una ubicación nueva para DA, DS, XMI o el proyecto editable.

## 15. Estructura de los documentos DC

Todo `DC` ordinario deberá incluir, ajustando el detalle al caso:

1. cabecera documental;
2. propósito y alcance;
3. fuentes y trazabilidad;
4. identificación canónica de la vista;
5. paquetes y clases participantes;
6. relaciones, generalizaciones y multiplicidades;
7. restricciones o notas necesarias;
8. `Documentation` canónica de los elementos cuya definición corresponda a la vista;
9. localización de los artefactos UML y gráficos;
10. criterios de revisión;
11. estado y cuestiones abiertas.

## 16. Documentación canónica y artefactos

La ficha DC conserva las descripciones, relaciones, multiplicidades y restricciones del diseño. Visual Paradigm contiene su representación editable; los JPG facilitan su lectura. Las instrucciones de construcción y los registros de revisión se mantienen en el proyecto de trabajo, fuera de los anexos de entrega.

## 17. Inventario de diagramas

`DC-000` no actuará como inventario. El inventario navegable se mantendrá en `README.md` dentro de la carpeta de la familia.

## 18. Evolución y mantenimiento

Cuando cambie una fuente conceptual deberá revisarse únicamente el conjunto de vistas afectado.

No se actualizarán todos los `DC` por reflejo si el cambio no modifica los elementos que muestran.

La documentación histórica de diagramas de clases se utilizará como apoyo y contraste. Sus antiguos identificadores, paquetes, clases, relaciones, atributos o métodos no se recuperarán automáticamente.

## 19. Criterios de calidad

Antes de consolidar un `DC` deberá comprobarse al menos que:

* deriva de fuentes vigentes;
* no duplica elementos del modelo;
* respeta paquetes propietarios;
* nombres y representación cumplen `NOM-002`;
* asociaciones y multiplicidades son coherentes con `DOM-003`;
* generalizaciones están justificadas conceptualmente;
* no introduce persistencia prematura;
* las omisiones visuales no alteran la semántica;
* la `Documentation` de los elementos relevantes es suficiente;
* Markdown y Visual Paradigm representan la misma vista;
* el `README.md` de la familia refleja correctamente su existencia y estado.

## 20. Descripciones comunes de identidad y metadatos

**Descripciones reutilizables:** id, created_at, updated_at y deleted_at utilizan exactamente el mismo texto en todas las clases que los declaran con igual significado. Se pueden copiar entre clases y cambiar su propietario, conservando tipo, multiplicidad y modificadores. No añadir el nombre de la clase a estas cuatro descripciones. Sólo introducir una variante cuando exista una diferencia semántica real y documentar la excepción; la ubicación en otra clase no la justifica. Alumno/Instructor los heredan: no duplicarlos como atributos propios. La generación física de sus timestamps sigue la ficha de persistencia de cada fila. El nombre es **deleted_at**, no deleted_ad.

**Descripción de id:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Descripción de created_at:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Descripción de updated_at:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Descripción de deleted_at:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

Revisión documental 2026-10-29: textos comunes contrastados con las seis declaraciones propias de DC-001; tipos, multiplicidades, ID/readOnly y separación de Fecha funcional se conservan. Marco Consolidado; las variantes específicas futuras requieren justificación y no alteran automáticamente la descripción común.

## 21. Validación de datos

**Requisito confirmado por el responsable, 2026-10-29:** la programación comprobará la corrección y validez verificable de los datos, además de su presencia. Para el código identificativo de Persona se entiende la referencia documental introducida por el usuario (tipo_documento y numero_documento), distinta de id generado por el sistema.

| Dato | Validación exigida al implementar |
| --- | --- |
| Número documental y Tipo | Tipo admitido para ese uso; contenido no vacío; formato, longitud y caracteres según Tipo; normalización definida sin perder información; cálculo/comprobación de letra o dígito de control cuando ese esquema lo tenga; búsqueda de duplicados por la clave documental compuesta. DNI y NIE requieren sus comprobaciones correspondientes; no aplicar su algoritmo a Pasaporte u otros Tipos. |
| Pasaporte y futuros documentos | Reglas propias de su esquema y, cuando sea necesario, emisor/país. No afirmar verificación completa de cualquier pasaporte sólo por longitud o una expresión regular; incorporar la información/regla necesaria antes de ofrecer una comprobación que dependa de ella. Una opción nueva de Tipo no habilita por sí sola un algoritmo nuevo. |
| Fechas funcionales | Formato y precisión admitidos, fecha de calendario existente (incluidos días del mes y años bisiestos), límites y coherencia cronológica según significado y proceso. Nacimiento no posterior a la fecha de referencia; una fecha planificada puede ser futura. Inicio/fin deben respetar la relación establecida por su regla; no imponer la misma restricción a todas las Fechas. No inventar día/mes para una precisión no informada. |
| Timestamps técnicos | Generación/control por el sistema, formato y zona/precisión coherentes; orden y significado según la actuación. No permitir que un dato de formulario sustituya automáticamente created_at/updated_at ni que la desactivación informe deleted_at. |
| Otros datos verificables | Obligatoriedad, tipo, rango, formato, selección admisible de Tipo, referencias existentes y accesibles, unicidad y coherencia entre campos. Ejemplos: contador no negativo, exclusión de ámbito y correspondencia del valor con la rama aplicable; las reglas específicas se documentan con su clase/proceso. |

La interfaz facilitará la introducción y mostrará mensajes comprensibles junto al dato; **el servidor repetirá las comprobaciones responsables**, también en API, importaciones y otros canales, antes de aceptar/persistir la actuación. Las restricciones realizables de base de datos (FK, UK y checks aplicables) complementarán la validación y protegerán su coherencia bajo concurrencia. No se declara implementado ningún control por describirlo aquí.

Una comprobación estructural o de control correcta no acredita por sí sola que el documento exista, pertenezca a esa Persona o esté vigente. La verificación de evidencia y requisitos del organismo se mantiene en el proceso responsable. Si falta información para una validación exigible, el sistema no la anunciará como superada; indicará qué dato o revisión falta y seguirá la regla de admisión de la actuación.

La guía y pruebas de implementación deberán recoger valores válidos, formatos/caracteres o controles incorrectos, duplicados tras normalización, ausencias obligatorias, fechas imposibles y límites/relaciones temporales relevantes. No se añaden ahora métodos UML genéricos, nuevos CU o algoritmos concretos sin estudiar la responsabilidad y la fuente aplicable.

## 22. Nombres, documentación y alcance de la edición

Cada asociación tiene un nombre breve y significativo, roles que distinguen la función de cada extremo y una descripción de su significado, multiplicidades y restricciones. La descripción completa pertenece a la ficha; la vista gráfica puede ocultar etiquetas para mantener legibilidad sin borrar los nombres del modelo. No se sustituyen descripciones por nombres excesivamente largos.

Los atributos id que representan identidad propia se identifican como tales; el diseño físico establece sus PK. En una especialización con identidad heredada no se crea otro identificador conceptual: la tabla de extensión utiliza la clave compartida cuando corresponde al mapeo acordado. Las operaciones sólo se incorporan cuando tienen responsabilidad funcional justificada.

Esta edición contiene el marco y las fichas DC-001 a DC-003. Otros códigos del inventario identifican vistas del modelo, no fichas ya incorporadas al conjunto. Los documentos consolidados mantienen su versión principal 1; el conjunto de entrega es provisional para revisión del tutor.
