# DOM-004 — Catálogo funcional de Tipo y elementos asociados

| Campo | Valor |
|---|---|
| Proyecto | Cursos y titulaciones náuticas |
| Identificador | DOM-004 |
| Versión | 1.49 |
| Estado | Consolidado |
| Fecha de creación | 2026-10-19 |
| Última revisión | 2026-11-16 |
| Autor | Miguel Ángel Pastora Pereila |
| Descripción | Define el catálogo funcional inicial y adaptable de Tipo, sus agrupadores, usos y configuración, con códigos, padres explícitos, condiciones de selección, reservas y adaptación por Empresa. |
| Documento principal | documentacion/02-dominio/DOM-004-Catalogo-Funcional-Tipo-y-Elementos-Asociados.md |
| Dependencia conceptual | DOM-003 §12.5; RF-CFG-003/005/006/007; RN-CFG-005/009/010/011/012 |

## Índice

- [1. Propósito y alcance](#1-propósito-y-alcance)
- [2. Autoridad y procedencia](#2-autoridad-y-procedencia)
- [3. Reglas del catálogo vigente](#3-reglas-del-catálogo-vigente)
- [4. Ficha de definición funcional](#4-ficha-de-definición-funcional)
- [10. Definición del catálogo inicial completo](#10-definición-del-catálogo-inicial-completo)
- [11. Familias y grupos superiores de partida](#11-familias-y-grupos-superiores-de-partida)
- [12. Fichas de uso y destino de las clasificaciones](#12-fichas-de-uso-y-destino-de-las-clasificaciones)
- [13. Adaptaciones y repertorios iniciales complementarios](#13-adaptaciones-y-repertorios-iniciales-complementarios)
- [14. Configuracion y valores de partida](#14-configuracion-y-valores-de-partida)
- [15. Modificación durante el desarrollo y después de crear la tabla](#15-modificación-durante-el-desarrollo-y-después-de-crear-la-tabla)
- [16. Cobertura, fuentes y límites del catálogo inicial](#16-cobertura-fuentes-y-límites-del-catálogo-inicial)
- [20. Usos de clasificación del perfil integral de Personas y Seguridad](#20-usos-de-clasificación-del-perfil-integral-de-personas-y-seguridad)
- [21. Usos de Persona: documento identificativo y sexo registrado](#21-usos-de-persona-documento-identificativo-y-sexo-registrado)
- [22. Códigos iniciales estables para Personas y Seguridad](#22-códigos-iniciales-estables-para-personas-y-seguridad)
- [23. Tipos de valor y parámetros iniciales de Organización y Configuracion](#23-tipos-de-valor-y-parámetros-iniciales-de-organización-y-configuracion)
- [24. Usos y operadores del perfil estructural de selección](#24-usos-y-operadores-del-perfil-estructural-de-selección)
- [25. Catálogo y usos del contacto detallado](#25-catálogo-y-usos-del-contacto-detallado)
- [26. Catálogo y usos del perfil de Titulaciones y normativa](#26-catálogo-y-usos-del-perfil-de-titulaciones-y-normativa)
- [27. Usos iniciales de definición teórica — DC-006](#27-usos-iniciales-de-definición-teórica--dc-006)
- [28. Usos iniciales de definición y exigencia de prácticas — DC-008](#28-usos-iniciales-de-definición-y-exigencia-de-prácticas--dc-008)
- [29. Usos iniciales de definición evaluativa — DC-013](#29-usos-iniciales-de-definición-evaluativa--dc-013)
- [30. Usos iniciales del núcleo académico — DC-003](#30-usos-iniciales-del-núcleo-académico--dc-003)
- [31. Usos iniciales de realización y participación teórica — DC-007](#31-usos-iniciales-de-realización-y-participación-teórica--dc-007)
- [32. Usos iniciales de realización y participación de prácticas — DC-009](#32-usos-iniciales-de-realización-y-participación-de-prácticas--dc-009)
- [33. Usos iniciales de convocatoria y participación en Examen — DC-012](#33-usos-iniciales-de-convocatoria-y-participación-en-examen--dc-012)
- [34. Usos iniciales de Resultados parciales — DC-014](#34-usos-iniciales-de-resultados-parciales--dc-014)
- [35. Usos iniciales de revisión de Resultados — DC-015](#35-usos-iniciales-de-revisión-de-resultados--dc-015)
- [36. Usos temporales de requisitos y decisiones académicas — DC-004](#36-usos-temporales-de-requisitos-y-decisiones-académicas--dc-004)
- [37. Usos de gestión documental y acreditación — DC-028](#37-usos-de-gestión-documental-y-acreditación--dc-028)
- [38. Fechas comunes de realización combinada — DC-017](#38-fechas-comunes-de-realización-combinada--dc-017)
- [39. Correspondencias de recursos previstos — DC-010](#39-correspondencias-de-recursos-previstos--dc-010)
- [40. Participaciones contextuales y Buque — DC-011](#40-participaciones-contextuales-y-buque--dc-011)
- [41. Clasificación y Fechas de base física — DC-021](#41-clasificación-y-fechas-de-base-física--dc-021)
- [42. Lugares de práctica y tramos de realización — DC-022](#42-lugares-de-práctica-y-tramos-de-realización--dc-022)
- [43. Clasificación y Fechas de condiciones de LugarExamen — DC-020](#43-clasificación-y-fechas-de-condiciones-de-lugarexamen--dc-020)
- [44. Recursos de transporte terrestre y Fechas técnicas — DC-023](#44-recursos-de-transporte-terrestre-y-fechas-técnicas--dc-023)
- [45. Localizaciones, funciones y Fechas de desplazamientos — DC-024](#45-localizaciones-funciones-y-fechas-de-desplazamientos--dc-024)
- [46. Clasificaciones, localización y Fechas de EventoCalendario — DC-019](#46-clasificaciones-localización-y-fechas-de-eventocalendario--dc-019)
- [47. Clasificación y Fechas de comunicaciones — DC-026](#47-clasificación-y-fechas-de-comunicaciones--dc-026)
- [48. Catálogo coordinado del núcleo económico — DC-027](#48-catálogo-coordinado-del-núcleo-económico--dc-027)
- [49. Catálogo coordinado de Auditoria — DC-029](#49-catálogo-coordinado-de-auditoria--dc-029)
- [50. Fechas propias de AlumnoActaTraslado — DC-030](#50-fechas-propias-de-alumnoactatraslado--dc-030)
- [51. Funciones y puestos de PersonaContacto](#51-funciones-y-puestos-de-personacontacto)
- [52. Rectificaciones económicas y efectos por destino — DC-027](#52-rectificaciones-económicas-y-efectos-por-destino--dc-027)
- [53. Papel de participante en conjuntos de rectificación](#53-papel-de-participante-en-conjuntos-de-rectificación)
- [54. Opciones de Configuracion por Empresa](#54-opciones-de-configuracion-por-empresa)
- [55. Resultado general de Examen — DC-012](#55-resultado-general-de-examen--dc-012)

---

## 1. Propósito y alcance

Definir el catálogo funcional inicial y adaptable de Tipo: agrupadores, repertorios, usos, reservas y condiciones de selección. El catálogo es una definición documental; su consolidación no acredita carga de datos, capacidades implementadas o habilitación de una Empresa concreta.

Los códigos y los padres se declaran explícitamente. Una etiqueta no determina el comportamiento y la forma o longitud del código no establece jerarquía. Las precisiones de los perfiles prevalecen para sus usos sobre los repertorios generales de partida, sin borrar ni reinterpretar referencias históricas.

## 2. Autoridad y procedencia

El catálogo aplica el [modelo conceptual DOM-003](DOM-003-Modelo-Conceptual-Dominio.md) y las [reglas de negocio DOM-002](DOM-002-Reglas-Negocio-Dominio.md). Los repertorios incorporados proceden de la selección funcional vigente; los contrastes, originales y matrices de preparación permanecen en el proyecto de trabajo. Esta entrega conserva las opciones adoptadas y sus condiciones, no la recuperación literal íntegra del archivo histórico.

La identificación de una opción no certifica por sí sola vigencia legal, disponibilidad técnica, autorización o adecuación para un uso. La fuente responsable de cada actuación determina las condiciones que deban comprobarse.

## 3. Reglas del catálogo vigente

1. Mantener denominación, significado, opciones, agrupación y procedencia de cada clasificación. Un código de procedencia no adquiere vigencia por copiarse: su adopción y correspondencia deben estar definidas para el uso.
2. Relacionar cada clasificación con conceptos, relaciones u operaciones actuales. La falta de respaldo suficiente limita su utilización. La ausencia de un CU específico no demuestra por sí sola que una clasificación sea inútil.
3. Usar una única infraestructura Tipo autorreferenciada, de profundidad abierta. No trasladar la obligación histórica de cinco niveles, agrupadores de relleno ni códigos que codifiquen posición.
4. Definir la selección por elemento asociado: rama, hojas admitidas, otros nodos expresamente seleccionables, disponibilidad y restricciones. No imponer un atributo o una regla universal de seleccionabilidad.
5. Mantener abiertas las opciones legítimas de cada clasificación. Añadir una opción no requiere modificar código para incorporarla a selecciones futuras; tampoco crea por sí mismo un comportamiento nuevo.
6. Conservar la interpretación de valores utilizados aunque se desactiven o reciban descendientes. No fusionar dos valores por tener el mismo nombre: pendiente puede pertenecer a clasificaciones diferentes con significado propio.
7. Distinguir clasificación de conceptos con identidad, relaciones, vigencia, histórico o comportamiento propios. Rol y Permiso conservan su identidad en seguridad; recuperar su antigua presencia en el árbol no implica representarlos ahora como Tipo.
8. Decidir por rama y elemento asociado la extensión, protección y eventual particularización por Empresa. Usar por defecto para datos configurados; no denominarlos mínimo por ser su asignación inicial.

### 3.1. Catálogo prefijado y adaptación por Empresa

**Catálogo de partida:** los códigos y agrupaciones históricos son una preparación inicial de los tipos que se consideraron necesarios. No constituyen una regla fija de composición, código o utilización para todas las Empresas. El catálogo debe ofrecer un conjunto inicial suficiente para que el proyecto pueda funcionar prácticamente desde el primer día y para que la Empresa decida qué necesita utilizar, sin tener que diseñarlo todo desde cero.

La Empresa podrá adaptar las opciones, agrupadores y grupos superiores a sus necesidades. Configuracion determinará las funcionalidades utilizadas o deshabilitadas y, según cada caso, los Tipos, ramas o grupos superiores que utiliza el elemento asociado. Grupo y grupo superior son funciones de nodos Tipo; no se recuperan clases Grupo/Subgrupo ni niveles obligatorios.

El repertorio inicial se adapta a la función y contexto de cada uso. Las opciones, ramas y valores por defecto deben conservar significado suficiente; una ambigüedad esencial no se resuelve mediante una selección ficticia.

La adaptación puede incluir cambiar códigos y reorganizar grupos mediante la actuación responsable. Identidad estable significa conservar la correspondencia y el significado, no congelar literalmente todo código inicial. Los cambios no borrarán ni reinterpretarán automáticamente referencias anteriores; el alcance compartido debe ser conocido cuando varias Empresas utilizan los mismos nodos o Configuracion.

No se presume una familia entera inmutable. Las restricciones se justificarán por una obligación concreta, por la función que debe seguir cumpliendo el elemento asociado o por el histórico que deba interpretarse. La habilitación de funcionalidades, la disponibilidad de opciones y la autorización de Usuarios seguirán diferenciadas. No se definen todavía indicadores técnicos ni datos de carga.

## 4. Ficha de definición funcional

Cada clasificación vigente deberá completar la siguiente ficha. La situación de cada clasificación se determina por su destino y condiciones en §12 y por el perfil específico aplicable.

| Aspecto | Contenido que debe quedar definido |
|---|---|
| Denominación y significado | Nombre comprensible, descripción y diferencias respecto de clasificaciones próximas |
| Procedencia | Fuente histórica, apartado y referencias originales; evolución o equivalencias comprobadas |
| Respaldo actual | DOM, RN, RF, PRC y CU aplicables; decisión del responsable cuando complete o cambie el alcance |
| Rama de uso | Anclaje funcional y ámbito admitido; sin anticipar un árbol físico por mera copia |
| Elementos asociados | Conceptos, relaciones, campos ya documentados u operaciones que la utilizan; sin crear atributos por recuperación |
| Agrupadores | Función y diferencia respecto de opciones seleccionables |
| Opciones iniciales | Nombre y descripción, procedencia y justificación actual de cada opción; conjunto abierto |
| Selección efectiva | Pertenencia, disponibilidad, subconjuntos y selección de nodos con descendientes cuando se autorice |
| Extensión y protección | Facultad y límites por rama; origen, protección y conservación |
| Particularización | Valores iniciales y adaptación por Empresa mediante Configuracion: opciones, agrupadores/anclajes y límites concretos justificados |
| Identidad e histórico | Identidad estable y tratamiento de cambios sin reinterpretar referencias anteriores |
| Resultado de contraste | Conservación, adaptación, traslado a concepto propio, propuesta pendiente o descarte motivado |

## 10. Definición del catálogo inicial completo

### 10.1. Naturaleza de esta edición

Esta edición define organización, destinos, opciones de partida, selección, configuración y evolución. Los repertorios adoptados se incorporan junto a sus usos en §12 y las adaptaciones vigentes se desarrollan en §13 y en los perfiles de §§20–55.

El catálogo se consolida como referencia inicial desarrollada y adaptable, con propuestas de partida identificadas como tales. Completo no significa cerrado para el futuro, ni que todas las ramas deban cargarse o estar habilitadas en toda Empresa. Se distingue una clasificación utilizable de una reserva de contenido para funcionalidades que aún no existen y de referencias que pertenecen a conceptos propios. Una reserva es una decisión explícita de alcance inicial; no una opción inventada o descartada sin explicación.

Los nombres de títulos, módulos, entidades, Roles o Permisos no sustituyen sus identidades funcionales. Sus clasificaciones se distinguen de sus identidades y se les asigna su destino funcional. No se crea una tabla, una columna, una relación UML ni un procedimiento por cada ficha.

### 10.2. Códigos, nombres, padres y orden iniciales

Se reutilizan como códigos iniciales propuestos los códigos de las hojas históricas admitidas por §12, con las adaptaciones explícitas de §13. Son modificables; no se valida su longitud ni se deduce el padre desde sus dígitos. Para ramas nuevas de §13 se proponen referencias textuales descriptivas, igualmente modificables; no se impone un formato común definitivo.

La organización inicial será grupo de familia → clasificación de uso → opciones. Se omiten niveles intermedios de relleno. El grupo de familia es el de §11; el agrupador inmediato es el descriptor nombrado en §12; las opciones y descripciones están en el repertorio del uso en §12 o en §13 y los perfiles específicos cuando se adaptan o añaden. Este recorrido proporciona padre inicial sin exigir que todas las ramas tengan igual profundidad. La Empresa podrá introducir agrupadores o trasladar ramas con correspondencia e histórico preservados.

Como propuesta de presentación, familias en orden de §11, clasificaciones en orden de §12 y hojas en el orden de sus tablas de origen o de §13. Ese orden no es rango de privilegio, escala de aprobado ni prioridad de comunicación. Sistema usa el código de grupo inicial 010 para distinguirlo de sus clasificaciones; se registra la alternativa histórica 011 sin modificar el original. El padre lo determina la relación documentada, nunca ese prefijo.

Se conserva la denominación histórica como alias de procedencia. Para mostrarla se pueden utilizar nombres legibles —por ejemplo, No presentado o Correo electrónico— sin exigir al usuario conocer códigos o identificadores con guiones bajos. La descripción funcional conserva el significado; una corrección editorial no cambia silenciosamente una función.

### 10.3. Disponibilidad y selección iniciales

| Destino | Significado para el arranque |
|---|---|
| Inicial contextual | Opciones de partida disponibles en el catálogo documental; se ofrecen cuando funcionalidad, Empresa y uso estén habilitados y sus condiciones se satisfagan |
| Reserva | Contenido preparado y conservado, inicialmente no ofrecido como selección operativa; puede activarse/adaptarse cuando exista la capacidad y su uso concreto |
| Concepto propio | Referencias conservadas fuera de selecciones de Tipo para ese significado; no se cargan para sustituir Titulo, Rol, Permiso, una entidad o una relación real |
| Reutilización/adaptación | No se crea otra lista paralela: se utiliza el catálogo indicado y la correspondencia de §13 |

La disponibilidad de catálogo no acredita soporte técnico, autorización, vigencia normativa o hecho realizado. En el arranque no se asigna una hoja a todos los registros por su mera posición. Los valores por defecto aplicables se especifican en §14, sin fabricar estados, Fechas, resultados o cuentas.

Para un uso de valores finales se ofrecen las hojas declaradas como valores y disponibles de su rama efectiva; agrupadores y familias se usan para navegar. Un uso que deba seleccionar un agrupador lo declarará en su configuración funcional; el ajuste se evalúa por ese uso y no impone seleccionabilidad global. Las clasificaciones de características o repertorios no añaden multiplicidades al modelo por sí solas: la selección respeta la estructura responsable ya definida.

### 10.4. Extensión, origen, protección y conservación

El contenido histórico admitido tiene origen base del proyecto; los nuevos repertorios de §13 proceden de las fuentes actuales y de la presente propuesta inicial, con esa procedencia expresada. Las ampliaciones de Empresa se distinguirán de modificaciones comunes cuando afecten a su alcance. No se afirma que haya un árbol completo independiente por Empresa.

La Empresa puede añadir, renombrar, reordenar, reagrupar, recodificar o retirar opciones y anclajes mediante las actuaciones autorizadas correspondientes. Configuracion resuelve el uso efectivo; no ejecuta implícitamente movimiento o recodificación. La protección se aplica a referencias, funciones y obligaciones concretas, no a declarar familias inmutables. Un valor usado se conserva interpretable; retirarlo de nuevas selecciones no elimina el hecho histórico. Crear descendientes no reclasifica automáticamente sus usos previos.

### 10.5. Mecanismo elegido para grupos y valores

**Decisión de diseño funcional:** se adopta jerarquía explícita padre–hijo y función contextual del nodo. La longitud o agrupación de los dígitos no distinguirá grupo superior, agrupación intermedia y valor. Se mantiene una sola clase Tipo, sin Grupo/Subgrupo.

| Responsabilidad | Mecanismo elegido | Consecuencia |
|---|---|---|
| Identificar | Identidad funcional y codigo de referencia, interpretado como texto | Conservar ceros iniciales; recodificar con correspondencia, sin inferir posición |
| Organizar | Relación de cada Tipo con su Tipo padre; raíces sin padre | Profundidad abierta y agrupaciones modificables |
| Definir entrada de un uso | Configuracion efectiva referencia su anclaje y ámbito | Cambiar rama/grupo superior sin programar códigos de árbol para cada opción |
| Distinguir función | Agrupador, valor o ambas funciones expresamente admitidas para ese uso | No seleccionabilidad global por nodo |
| Ofrecer opciones | Función contextual, pertenencia, disponibilidad y condiciones | Ser hoja o estar activo no basta |
| Mostrar | Nombre, descripción y ruta de nombres cuando aporte contexto | No exigir conocer la estructura numérica |

Grupo superior es un antecesor relevante para un uso, no un nivel universal. Anclaje es el Tipo que define la entrada de ese uso y puede coincidir con un grupo superior o estar dentro de él. Valor funcional es un nodo admitido como opción del uso.

La definición/configuración del uso conservará su entrada, función de los nodos según regla de rama y excepciones y modo de selección. La función no se deduce del código, nombre o profundidad. Un grupo vacío sigue siendo agrupador: no tener hijos no lo convierte en opción.

En el catálogo inicial, familias y descriptores de §§11–12 son agrupadores; las opciones admitidas del repertorio de procedencia/§13 son valores para sus usos. Las reservas y referencias de conceptos propios quedan fuera de la oferta operativa. Una nueva agrupación se declara como tal aunque esté vacía; una nueva opción legítima se incorpora como valor según la regla de rama, sin listas de códigos de hojas programadas en la aplicación.

Se conservan los códigos numéricos preparados como referencias iniciales, salvo correspondencias/adaptaciones expresas. No es necesario recodificar las 632 filas históricas para adoptar este mecanismo. El código puede ser numérico o textual y no tendrá longitud jerárquica obligatoria; cualquier futura regla de escritura no podrá reconstruir padres, profundidad o seleccionabilidad por prefijos. El orden visual tampoco determina función.

### 10.6. Resolución y ejemplo funcional

Para cada uso y ámbito se identifica un punto de entrada principal y sus reglas. Reunir varias ramas requiere definir el agrupador y alcance que las reúne; no se agrupan por compartir prefijo. Esta decisión no fija cardinalidad o almacenamiento físico de Configuracion.

1. Identificar qué se clasifica y el uso concreto.
2. Resolver Configuracion efectiva y obtener anclaje, función de los nodos y reglas, con fallback general cuando corresponda.
3. Recorrer relaciones padre–hijo para conocer pertenencia, antecesores y descendientes, sin interpretar partes del código.
4. Aplicar modo de selección, función agrupador/valor, disponibilidad y condiciones.
5. Mostrar nombre, descripción y contexto; conservar la referencia elegida y el significado histórico necesario.

Modos funcionales: valores finales, agrupaciones o mixto expresamente definido. Para clasificación final, el modo inicial es valores finales: se ofrecen nodos terminales que además tengan función de valor y sean admisibles. Un agrupador vacío queda fuera. Un nodo con descendientes solo se ofrece cuando el uso lo admite expresamente; puede ser valor para otro uso. Los modos no son clases ni atributos físicos ya decididos.

**Precisiones de los modos de selección:** en valores finales se excluye todo nodo con función exclusivamente agrupadora, incluso sin hijos. En agrupaciones se ofrecen únicamente los grupos admitidos para ese uso; el anclaje solo se selecciona si se declara admisible, y un grupo vacío puede seleccionarse como grupo cuando el uso lo permita. En mixto se distinguen visual y funcionalmente agrupación y valor, pudiendo seleccionar nodos con descendientes solo si el uso lo admite. Admitirlos en un contexto no cambia su función en otros.

**Suficiencia y coherencia:** si el anclaje, función o modo esenciales no pueden determinarse, no se sustituye la rama por todo el catálogo ni se deduce la respuesta del código. Se mantiene identificable la falta de información para que la actuación responsable la trate, sin elección ficticia. Un anclaje retirado o inválido no autoriza cambio automático a otro grupo; el fallback general solo se aplica conforme a su regla, no como reparación de una contradicción.

La jerarquía padre–hijo conserva cero o un padre por nodo y ausencia de ciclos: ningún Tipo podrá ser su propio padre ni antecesor de sí mismo. Puede haber varias raíces. Mover una rama deberá mantener esta coherencia, además de referencias, usos e histórico. Son condiciones conceptuales de un árbol, no constraints físicos o algoritmos ya elegidos.

Ejemplo de organización posible:

| Nodo Tipo | Tipo padre | Función en el uso Función principal de Telefono |
|---|---|---|
| Personas y contacto | Sin padre en esta organización inicial | Grupo superior |
| Contacto | Personas y contacto | Agrupador de navegación |
| Categorías de teléfono | Contacto | Anclaje y agrupador del uso |
| Oficina | Categorías de teléfono | Valor: contacto profesional o de oficina |
| Emergencia | Categorías de teléfono | Valor: contacto para emergencias |
| Otras categorías | Categorías de teléfono | Agrupador reservado, aunque no tenga hijos |

Configuracion del uso referencia Categorías de teléfono. Oficina y Emergencia se ofrecen si son disponibles y admisibles; Otras categorías no se ofrece por estar vacío. Sus códigos pueden conservarse aunque tengan longitudes distintas. La tabla ilustra el mecanismo: no sustituye las demás opciones iniciales, recodifica el histórico o declara creados esos nodos/Configuracion.

Mover el grupo o cambiar un anclaje exige valorar alcance y selección futura, sin recalcular códigos por profundidad o reclasificar referencias anteriores. Cambiar anclaje no mueve por sí mismo nodos.

La selección y el mantenimiento de esta configuración son actuaciones distintas. CU-022 administra nodos; CU-052 1.3 y DA-051 1.3 desarrollan expresamente la particularización de selección para un uso en una Configuracion específica existente, incluidos anclaje, modo y reglas/excepciones contextuales (Inventario §§26.257–26.260). No incluye edición general de Configuracion ni administración implícita de nodos. La cobertura se define en esos documentos funcionales, no se infiere automáticamente de este mecanismo.

## 11. Familias y grupos superiores de partida

Son agrupadores iniciales de navegación y configuración, todos adaptables. No son clases, tablas ni una obligación de mantener esta estructura en cada Empresa.

| Grupo inicial | Denominación funcional | Ámbito de partida |
|---|---|---|
| 010 | Sistema | Auditoria, presentación, parámetros y repertorios técnicos disponibles o reservados |
| 100 | Personas y contacto | Identificación contextual, clasificaciones personales reservadas y contacto transversal |
| 200 | Estado y Resultado | Recorridos, participación, evaluación y referencias económicas, con dimensiones diferenciadas |
| 210 | Formación | Naturaleza de formación, áreas, modalidades y funciones de Instructor y recursos previstos |
| 220 | Uso de recursos y temporalidad | Funciones de recursos y hechos temporales por elemento asociado |
| 230 | Contexto oficial y administrativo | Clasificaciones territoriales, de fuente, convocatoria, tasa y adaptación; no datos oficiales certificados |
| 300 | Buques | Naturaleza, uso, propulsión, equipamiento y situación descriptiva |
| 310 | Centros y lugares | Clasificaciones de Centro, instalaciones y lugares de Examen/Practica |
| 320 | Recursos de transporte terrestre | Naturaleza descriptiva de Vehiculo y Remolque; incorporación de diseño DC-023, sin clases normativas o aptitud por categoría |
| 400 | Economía | Naturaleza/concepto del apunte, forma de pago, función/motivo de causantes y reservas |
| 500 | Calendario y comunicación | Eventos, recurrencia, clasificación de comunicación, canal, prioridad, seguimiento y recordatorios |
| 600 | Acceso y referencias de seguridad | Situación descriptiva de cuenta/sesión; Roles y Permisos mantienen identidad fuera de Tipo |
| 700 | Documentos, salidas e informes | Formatos y reservas de contenido de informes, sin crear exportadores por etiqueta |

Los grupos superiores aplicables a cada uso se resuelven por Configuracion efectiva. Un mismo catálogo puede servir a varios usos con restricciones distintas; no se duplican hojas por Empresa o por posición. Las agrupaciones oficiales y territoriales describen un contexto inicial del proyecto; no certifican que una autoridad, tasa o título esté vigente.

## 12. Fichas de uso y destino de las clasificaciones

Cada fila define el destino y las condiciones de una clasificación, junto a las reglas de §10, el grupo de §11 y el repertorio del uso. Las opciones incorporadas como repertorio inicial mantienen código, nombre y significado; su padre se declara explícitamente, sin utilizar el antiguo nivel numérico. Las definiciones específicas de §§20–55 delimitan los códigos y valores seleccionables de cada perfil cuando desarrollan o restringen este repertorio general.

Las reservas no son opciones operativas; los conceptos propios conservan su identidad fuera de Tipo. Una reutilización o adaptación se interpreta por la correspondencia definida, sin duplicar árboles ni habilitar automáticamente las opciones de otro uso. Las filas de destino conservan la trazabilidad necesaria sin incorporar el archivo histórico completo.

### 12.1. 010 - Sistema

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `011000` | [`011000` - Acciones de auditoría](#repertorio-inicial-011000) | Inicial contextual | Auditoria: acción realizada. DOM-003 §12.13; conservar acción y origen separados. |
| `011100` | [`011100` - Resultados de validación](#repertorio-inicial-011100) | Inicial contextual | Auditoria: desenlace cuando corresponda. DOM-003 §12.13; resultado opcional, sin confundir con Resultado académico. |
| `011200` | `011200` - Niveles de log | Reserva | Registro técnico de aplicación. No activa un mecanismo de logs ni un nivel técnico obligatorio. |
| `012100` | [`012100` - Idiomas soportados](#repertorio-inicial-012100) | Inicial contextual | Configuracion: idioma de presentación. Idioma soportado y disponible; no traducir automáticamente contenido normativo. |
| `011220` | [`011220` - Formatos de fecha y hora](#repertorio-inicial-011220) | Inicial contextual | Configuracion: presentación temporal. Formato visual; no altera Fecha, precisión o significado. |
| `013200` | `013200` - Métodos de autenticación disponibles | Reserva | Acceso: modalidades de autenticación. Disponibilidad depende de mecanismos realmente construidos; una hoja no los implementa. |
| `011400` | [`011400` - Tipo de dato](#repertorio-inicial-011400) | Inicial contextual | Clases de valor de ParametroConfiguracion según §23; diez hojas admitidas y agregados/JSON preservados fuera del perfil inicial. No tipos UML/SQL. |
| `011500` | `011500` - Ámbito de configuración | Reserva | Organización de parámetros configurables. No cambia Configuracion única asignada y fallback general. |

#### Repertorio inicial 011000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `0110000001` | created | Alta de entidad o registro. | `011000` |
| `0110000002` | updated | Cambio de datos. | `011000` |
| `0110000003` | deleted | Baja, borrado o desactivación. | `011000` |
| `0110000004` | restored | Registro restaurado. | `011000` |
| `0110000005` | login | Inicio de sesión. | `011000` |
| `0110000006` | logout | Cierre de sesión. | `011000` |
| `0110000007` | failed_login | Intento fallido de acceso. | `011000` |
| `0110000008` | password_change | Cambio de contraseña. | `011000` |
| `0110000009` | export | Exportación de datos. | `011000` |
| `0110000010` | import | Importación de datos. | `011000` |

#### Repertorio inicial 011100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `0111000001` | success | Acción completada correctamente. | `011100` |
| `0111000002` | invalid | Acción rechazada por datos inválidos. | `011100` |
| `0111000003` | unauthorized | Acción rechazada por autorización. | `011100` |
| `0111000004` | warning | Acción no completada por error interno. | `011100` |
| `0111000005` | info | Acción completada con advertencias o efectos parciales. | `011100` |

#### Repertorio inicial 012100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `0112100001` | es_ES | Español (España). | `012100` |
| `0112100002` | ca_ES | Catalán. | `012100` |
| `0112100003` | gl_ES | Gallego. | `012100` |
| `0112100004` | eu_ES | Euskera. | `012100` |
| `0112100005` | en_US | Inglés. | `012100` |
| `0112100006` | fr_FR | Francés. | `012100` |

#### Repertorio inicial 011220

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `0112200001` | fecha_dmy | Formato dd/mm/yyyy. | `011220` |
| `0112200002` | fecha_mdy | Formato mm/dd/yyyy. | `011220` |
| `0112200003` | fecha_ymd | Formato yyyy-mm-dd. | `011220` |
| `0112200004` | hora_24h | Hora en 24 horas. | `011220` |
| `0112200005` | hora_12h | Hora en 12 horas. | `011220` |

#### Repertorio inicial 011400

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `0114000001` | texto | Valor expresado como cadena. | `011400` |
| `0114000002` | numero | Valor numérico entero o decimal. | `011400` |
| `0114000003` | booleano | Valor verdadero/falso. | `011400` |
| `0114000004` | fecha | Valor de fecha o fecha/hora. | `011400` |
| `0114000005` | json | Valor estructurado o compuesto. | `011400` |

### 12.2. 100 - Personas

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `110000` | `110000` - Naturaleza jurídica | Concepto propio | Naturaleza de sujetos organizativos. Persona actual es física; no habilita Persona jurídica ni se reasigna automáticamente a Empresa. |
| `110100` | [`110100` - Sexo registrado](#repertorio-inicial-110100) | Inicial contextual | Persona.sexo según §21–22; Hombre/Mujer, códigos históricos conservados. 0003 no_especificado fuera de la selección inicial. |
| `110200` | `110200` - Estado civil registrado | Reserva | Dato personal cuando una finalidad lo necesite. No se exige ni se incorpora automáticamente al alta. |
| `120000` | [`120000` - Documentos aceptados](#repertorio-inicial-120000) | Inicial contextual | Identificación personal/documental contextual. No imponer documento universal; valores fiscales no se ofrecen indiscriminadamente a Persona. |
| `120100` | [`120100` - Estado del documento](#repertorio-inicial-120100) | Inicial contextual | Seguimiento documental contextual. Vigencia, trámite y pérdida deben seguir diferenciados por su significado. |
| `130000` | [`130000` - Uso del email](#repertorio-inicial-130000) | Inicial contextual | Email: clasificación funcional principal. Un Tipo por instancia; principal no impone unicidad o preferencia de envío. |
| `130100` | [`130100` - Uso del teléfono](#repertorio-inicial-130100) | Inicial contextual | Telefono: clasificación principal de contacto. Una categoría principal; móvil/fijo/fax no habilitan canales ni requieren otra asociación. |
| `130200` | `130200` - Canales aceptados | Reutilización/adaptación | Canal de comunicación y preferencias. Reutilizar catálogo de canales de 511100; mantener correspondencias históricas. |
| `140000` | [`140000` - Uso de la dirección](#repertorio-inicial-140000) | Inicial contextual | Direccion: clasificación funcional principal. Una categoría por instancia; principal no prueba residencia o exclusividad. |
| `140100` | [`140100` - Denominación de vía](#repertorio-inicial-140100) | Inicial contextual | Direccion.tipo_via opcional, detallado en §25; distinto de la clasificación funcional principal. Sin obligación de vía o formato postal universal. |

#### Repertorio inicial 110100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `1101000001` | masculino | Sexo masculino. | `110100` |
| `1101000002` | femenino | Sexo femenino. | `110100` |
| `1101000003` | no_especificado | No especificado. | `110100` |

#### Repertorio inicial 120000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `1200000001` | dni | Documento Nacional de Identidad. | `120000` |
| `1200000002` | nie | Número de Identificación de Extranjero. | `120000` |
| `1200000003` | pasaporte | Documento internacional de identificación. | `120000` |
| `1200000004` | cif | Código de dentificación fiscal de entidad. | `120000` |
| `1200000005` | nif | Número de dentificación fiscal de entidad. | `120000` |
| `1200000006` | otro | Otro documento oficial admitido excepcionalmente. | `120000` |

#### Repertorio inicial 120100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `1201000001` | vigente | Documento vigente. | `120100` |
| `1201000002` | caducado | Documento caducado. | `120100` |
| `1201000003` | en_tramite | Documento en trámite. | `120100` |
| `1201000004` | perdido | Documento extraviado. | `120100` |
| `1201000005` | robado | Documento sustraído. | `120100` |

#### Repertorio inicial 130000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `1300000001` | principal | Email principal de contacto. | `130000` |
| `1300000002` | personal | Email personal. | `130000` |
| `1300000003` | profesional | Email profesional o corporativo. | `130000` |
| `1300000004` | academico | Email académico. | `130000` |
| `1300000005` | notificaciones | Email preferente para avisos. | `130000` |
| `1300000006` | facturacion | Email para comunicaciones económicas. | `130000` |

#### Repertorio inicial 130100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `1301000001` | principal | Teléfono principal. | `130100` |
| `1301000002` | movil | Teléfono móvil. | `130100` |
| `1301000003` | fijo | Teléfono fijo. | `130100` |
| `1301000004` | oficina | Teléfono profesional o de oficina. | `130100` |
| `1301000005` | emergencia | Teléfono de emergencia. | `130100` |
| `1301000006` | fax | Número de fax si se conserva. | `130100` |

#### Repertorio inicial 140000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `1400000001` | principal | Dirección principal de la entidad. | `140000` |
| `1400000002` | fiscal | Dirección fiscal o administrativa. | `140000` |
| `1400000003` | comercial | Dirección comercial. | `140000` |
| `1400000004` | envio | Dirección de envío. | `140000` |
| `1400000005` | residencia | Dirección de residencia. | `140000` |
| `1400000006` | centro_formacion | Dirección de centro de formación. | `140000` |
| `1400000007` | puerto_amarre | Dirección de puerto de amarre. | `140000` |

#### Repertorio inicial 140100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `1401000001` | calle | Calle. | `140100` |
| `1401000002` | avenida | Avenida. | `140100` |
| `1401000003` | plaza | Plaza. | `140100` |
| `1401000004` | carretera | Carretera. | `140100` |
| `1401000005` | camino | Camino. | `140100` |
| `1401000006` | paseo | Paseo. | `140100` |
| `1401000007` | travesia | Travesía. | `140100` |
| `1401000008` | urbanizacion | Urbanización. | `140100` |

### 12.3. 200 - Formación, Estados y Resultados

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `200000` | [`200000` - Estados de Acta](#repertorio-inicial-200000) | Inicial contextual | Acta: seguimiento de su recorrido. No deriva situación académica ni estado inicial automático. |
| `200001` | `200001` - Estados de Inscripción / Matrícula | Reserva | Preinscripción y matrícula. Se conserva para procedimientos previos; inscritos/finalizados no duplican AlumnoActa. |
| `200002` | `200002` - Estados de Pago | Reutilización/adaptación | Situación económica contextual. Distribuir por obligación, validación/aplicación y agregado según §13, sin Pago ficticio. |
| `200003` | [`200003` - Estados de Alumno en un Acta](#repertorio-inicial-200003) | Inicial contextual | AlumnoActa: situación de participación. Suspenso es referencia académica; usar evaluación sin convertirlo en estado administrativo universal. |
| `200004` | `200004` - Estados de Factura | Reserva | Seguimiento de facturación. No confirma procedimiento Factura; rectificativa se trata como naturaleza documental. |
| `200005` | [`200005` - Estados de Práctica](#repertorio-inicial-200005) | Inicial contextual | ActaPractica: situación de planificación/realización. No implica participación individual, valoración favorable ni satisfacción de condición. |
| `200010` | [`200010` - Resultados de Examen](#repertorio-inicial-200010) | Inicial contextual | Examen: valoración académica contextual. Apto/no apto evaluativos; no presentado y exento conservan condición/procedencia propias. |
| `200011` | [`200011` - Resultados de Práctica](#repertorio-inicial-200011) | Inicial contextual | AlumnoActaPractica: valoración contextual. Sin realización ficticia por reconocimiento o exención. |
| `200020` | [`200020` - Escala de Notas](#repertorio-inicial-200020) | Inicial contextual | Evaluación: escala cualitativa disponible. Escala opcional según condiciones; no presentado no es grado ni se calculan umbrales desde orden. |

#### Repertorio inicial 200000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2000000001` | borrador | Acta creada pendiente de activar. | `200000` |
| `2000000002` | abierta | Acta activa con matrícula abierta. | `200000` |
| `2000000003` | cerrada | Acta finalizada. | `200000` |
| `2000000004` | cancelada | Acta cancelada. | `200000` |
| `2000000005` | suspendida | Acta suspendida temporalmente. | `200000` |

#### Repertorio inicial 200003

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2000030001` | matriculado | Alumno matriculado. | `200003` |
| `2000030002` | activo | Alumno activo. | `200003` |
| `2000030003` | finalizado | Alumno finalizado. | `200003` |
| `2000030004` | baja | Alumno de baja. | `200003` |
| `2000030005` | suspenso | Alumno suspenso. | `200003` |

#### Repertorio inicial 200005

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2000050001` | planificada | Práctica prevista. | `200005` |
| `2000050002` | realizada | Práctica ejecutada. | `200005` |
| `2000050003` | pendiente | Práctica pendiente. | `200005` |
| `2000050004` | anulada | Práctica anulada. | `200005` |
| `2000050005` | revisada | Práctica revisada o validada. | `200005` |

#### Repertorio inicial 200010

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2000100001` | apto | Alumno supera el proceso. | `200010` |
| `2000100002` | no_apto | Examen no apto. | `200010` |
| `2000100003` | pendiente | Resultado pendiente de consolidar. | `200010` |
| `2000100004` | no_presentado | Alumno no se presenta. | `200010` |
| `2000100005` | exento | Alumno exento según regla aplicable. | `200010` |

#### Repertorio inicial 200011

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2000110001` | apto | Práctica superada. | `200011` |
| `2000110002` | no_apto | Práctica no superada. | `200011` |
| `2000110003` | pendiente | Práctica pendiente de completar o validar. | `200011` |
| `2000110004` | no_presentado | Alumno no realizó la práctica. | `200011` |
| `2000110005` | exento | Práctica exenta por condición reconocida. | `200011` |

#### Repertorio inicial 200020

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2000200001` | sobresaliente | Calificación sobresaliente. | `200020` |
| `2000200002` | notable | Calificación notable. | `200020` |
| `2000200003` | bien | Calificación bien. | `200020` |
| `2000200004` | suficiente | Calificación suficiente. | `200020` |
| `2000200005` | insuficiente | Calificación insuficiente. | `200020` |
| `2000200006` | no_presentado | Alumno no presentado. | `200020` |

### 12.4. 210 - Formación, Títulos, Exámenes, Prácticas e Instructores

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `211100` | `211100` - Náuticos de recreo | Concepto propio | Titulo: denominaciones de títulos de recreo. PNB/PER y demás títulos mantienen identidad/condiciones en Titulo; no sustituirlos por una hoja. |
| `211101` | `211101` - Náuticos profesionales | Concepto propio | Titulo: denominaciones profesionales históricas. Referencias orientativas, no acreditan títulos oficiales existentes ni crean sus condiciones. |
| `211102` | [`211102` - Especialidades y habilitaciones](#repertorio-inicial-211102) | Inicial contextual | Naturaleza de complementos y exigencias formativas. Clasifica finalidad; reconocimiento psicofísico no se convierte por etiqueta en habilitación. |
| `211110` | [`211110` - Niveles disponibles](#repertorio-inicial-211110) | Inicial contextual | Titulo/programa: nivel descriptivo cuando se use. No sustituye criterios normativos, duración o dificultad calculada. |
| `211200` | `211200` - Módulo común o general | Concepto propio | TituloExamenModulo: referencias de módulos generales. Módulos concretos mantienen identidad; clasificación de naturaleza en §13. |
| `211201` | `211201` - Módulo específico | Concepto propio | TituloExamenModulo: referencias de módulos específicos. No convertir PY/CY o carta náutica en módulos comunes obligatorios. |
| `211202` | `211202` - Módulo complementario | Concepto propio | TituloExamenModulo: referencias de módulos complementarios. Recuperación/ampliación describe contexto; no crea nueva prueba por sí sola. |
| `211210` | [`211210` - Materias disponibles](#repertorio-inicial-211210) | Inicial contextual | TituloExamenMateria y contenido: área temática. La materia concreta y sus reglas mantienen identidad; compartir etiqueta no fusiona objetos. |
| `211220` | [`211220` - Modalidades de corrección](#repertorio-inicial-211220) | Inicial contextual | Evaluación: modalidad de corrección. Etiqueta no fija algoritmos, umbrales ni equivalencias. |
| `211230` | [`211230` - Formatos de pregunta](#repertorio-inicial-211230) | Inicial contextual | Evaluación: formato de pregunta. Solo se ofrece el formato soportado por el proceso que lo utiliza. |
| `211300` | [`211300` - Tipos disponibles de práctica](#repertorio-inicial-211300) | Inicial contextual | Practica: naturaleza de actividad. Motor/vela/radio etc. no sustituyen Practica ni su programa o exigencia TituloPractica. |
| `211310` | [`211310` - Modalidades disponibles de práctica](#repertorio-inicial-211310) | Inicial contextual | Practica: modalidad organizativa contextual. Contexto permite combinar dimensiones mediante organización del catálogo, sin combinaciones automáticas. |
| `211400` | [`211400` - Instructor por materia](#repertorio-inicial-211400) | Inicial contextual | Instructor: área de actividad/capacitación declarada. No acredita habilitación ni capacidad efectiva por sí sola. |
| `211401` | [`211401` - Instructor por rol](#repertorio-inicial-211401) | Inicial contextual | ActaInstructor/AlumnoActaInstructor/ActaPracticaInstructor: función. Función contextual, distinta del Rol de seguridad y de la condición general de Instructor. |
| `211410` | [`211410` - Especialidades disponibles](#repertorio-inicial-211410) | Inicial contextual | Instructor: especialidad descriptiva. Comprobar capacitación por sus reglas, no por simple etiqueta. |
| `211500` | [`211500` - Tipos de recurso predefinido](#repertorio-inicial-211500) | Inicial contextual | PlantillaRecurso: clase funcional de recurso previsto. No crea superclase Recurso ni instancia de Instructor/Centro/Buque. |
| `211501` | [`211501` - Uso previsto del recurso](#repertorio-inicial-211501) | Inicial contextual | PlantillaRecurso: función y carácter de previsión. Obligatorio/principal/práctica no se convierten en hechos de asignación o uso. |
| `211510` | [`211510` - Uso de centro en acta](#repertorio-inicial-211510) | Inicial contextual | ActaCentro/Plantilla: función contextual del Centro. Puerto base no sustituye BuqueBase; la principalidad se determina por su relación responsable. |

#### Repertorio inicial 211102

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2111020001` | radio_operador | Radio operador de corto alcance. | `211102` |
| `2111020002` | vela | Habilitación de navegación a vela. | `211102` |
| `2111020003` | reconocimiento | Reconocimiento psicofísico o requisito asociado. | `211102` |
| `2111020004` | ampliacion_atribuciones | Ampliación de atribuciones del título. | `211102` |

#### Repertorio inicial 211110

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2111100001` | basico | Nivel básico. | `211110` |
| `2111100002` | intermedio | Nivel intermedio. | `211110` |
| `2111100003` | avanzado | Nivel avanzado. | `211110` |
| `2111100004` | profesional | Nivel profesional. | `211110` |
| `2111100005` | especializado | Nivel especializado. | `211110` |

#### Repertorio inicial 211210

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2112100001` | balizamiento | Materia de balizamiento. | `211210` |
| `2112100002` | ripa | Reglamento internacional para prevenir abordajes. | `211210` |
| `2112100003` | carta_navegacion | Materia de carta de navegación. | `211210` |
| `2112100004` | seguridad_mar | Materia de seguridad en el mar. | `211210` |
| `2112100005` | meteorologia | Materia de meteorología. | `211210` |
| `2112100006` | teoria_navegacion | Materia de teoría de navegación. | `211210` |
| `2112100007` | astronomia | Materia de astronomía náutica. | `211210` |
| `2112100008` | calculos_navegacion | Materia de cálculos de navegación. | `211210` |
| `2112100009` | ingles_maritimo | Materia de inglés marítimo. | `211210` |
| `2112100010` | motor | Materia de motor. | `211210` |
| `2112100011` | maniobra | Materia de maniobra. | `211210` |
| `2112100012` | radio | Materia de radio. | `211210` |

#### Repertorio inicial 211220

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2112200001` | global | Corrección global. | `211220` |
| `2112200002` | por_materia | Corrección por materia. | `211220` |
| `2112200003` | por_modulo | Corrección por módulo. | `211220` |
| `2112200004` | mixto | Corrección mixta. | `211220` |
| `2112200005` | automatica | Corrección automática. | `211220` |
| `2112200006` | manual | Corrección manual. | `211220` |

#### Repertorio inicial 211230

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2112300001` | test_simple | Test de opción simple. | `211230` |
| `2112300002` | test_multiple | Test de opción múltiple. | `211230` |
| `2112300003` | test_imagenes | Test con imágenes. | `211230` |
| `2112300004` | caso_practico | Caso práctico. | `211230` |
| `2112300005` | desarrollo | Pregunta de desarrollo. | `211230` |
| `2112300006` | calculo | Pregunta de cálculo. | `211230` |

#### Repertorio inicial 211300

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2113000001` | radio | Práctica de radio. | `211300` |
| `2113000002` | motor | Práctica de motor. | `211300` |
| `2113000003` | vela | Práctica de vela. | `211300` |
| `2113000004` | navegacion | Práctica de navegación. | `211300` |
| `2113000005` | seguridad | Práctica de seguridad. | `211300` |
| `2113000006` | maniobra | Práctica de maniobra. | `211300` |
| `2113000007` | carta | Práctica de carta. | `211300` |

#### Repertorio inicial 211310

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2113100001` | presencial | Práctica realizada presencialmente. | `211310` |
| `2113100002` | semipresencial | Práctica semipresencial. | `211310` |
| `2113100003` | intensiva | Práctica concentrada en una jornada o periodo reducido. | `211310` |
| `2113100004` | ordinaria | Práctica en formato habitual. | `211310` |
| `2113100005` | complementaria | Práctica adicional o de refuerzo. | `211310` |
| `2113100006` | recuperacion | Práctica destinada a recuperación o repetición. | `211310` |

#### Repertorio inicial 211400

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2114000001` | teorico | Instructor de formación teórica. | `211400` |
| `2114000002` | practicas | Instructor de prácticas. | `211400` |
| `2114000003` | radio | Instructor de radio. | `211400` |
| `2114000004` | motor | Instructor de motor. | `211400` |
| `2114000005` | vela | Instructor de vela. | `211400` |
| `2114000006` | seguridad | Instructor de seguridad. | `211400` |

#### Repertorio inicial 211401

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2114010001` | principal | Instructor principal o responsable. | `211401` |
| `2114010002` | coordinador | Instructor con función de coordinación. | `211401` |
| `2114010003` | evaluador | Instructor con función evaluadora. | `211401` |
| `2114010004` | auxiliar | Instructor auxiliar o de apoyo. | `211401` |
| `2114010005` | tutor | Instructor con función de tutoría. | `211401` |

#### Repertorio inicial 211410

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2114100001` | navegacion_costera | Especialidad de navegación costera. | `211410` |
| `2114100002` | navegacion_altura | Especialidad de navegación de altura. | `211410` |
| `2114100003` | regatas | Especialidad de regatas. | `211410` |
| `2114100004` | formacion_formadores | Especialidad de formación de formadores. | `211410` |
| `2114100005` | comunicaciones | Especialidad de comunicaciones. | `211410` |
| `2114100006` | seguridad_emergencias | Especialidad de seguridad y emergencias. | `211410` |

#### Repertorio inicial 211500

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2115000001` | centro | Centro previsto para el acta. | `211500` |
| `2115000002` | instructor | Instructor previsto o sugerido. | `211500` |
| `2115000003` | buque | Buque previsto para actividad práctica. | `211500` |
| `2115000004` | lugar_practica | Lugar previsto para prácticas. | `211500` |
| `2115000005` | lugar_examen | Lugar previsto para evaluación. | `211500` |

#### Repertorio inicial 211501

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2115010001` | obligatorio | Recurso obligatorio. | `211501` |
| `2115010002` | opcional | Recurso opcional. | `211501` |
| `2115010003` | recomendado | Recurso recomendado. | `211501` |
| `2115010004` | principal | Recurso principal. | `211501` |
| `2115010005` | secundario | Recurso secundario. | `211501` |
| `2115010006` | alternativo | Recurso alternativo o de reserva. | `211501` |
| `2115010007` | examen | Recurso destinado a examen. | `211501` |
| `2115010008` | practica | Recurso destinado a práctica. | `211501` |

#### Repertorio inicial 211510

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2115100001` | organizador | Centro organizador del acta. | `211510` |
| `2115100002` | impartidor | Centro de impartición del acta. | `211510` |
| `2115100003` | administrativo | Centro administrativo. | `211510` |
| `2115100004` | colaborador | Centro colaborador. | `211510` |
| `2115100005` | puerto_base | Puerto base de buque. | `211510` |
| `2115100006` | referencia | Centro de referencia. | `211510` |

### 12.5. 220 - Formación, Actas, Matrículas y Fechas

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `221000` | [`221000` - Modalidades de uso de buque](#repertorio-inicial-221000) | Inicial contextual | ActaBuque y utilización contextual de Buque. Uso no altera la naturaleza del Buque ni acredita disponibilidad real. |
| `221100` | [`221100` - Modalidades de examen en lugar](#repertorio-inicial-221100) | Inicial contextual | Relación de LugarExamen con actividad/convocatoria. No reemplaza lugar oficial/efectivo o condiciones publicadas. |
| `222000` | [`222000` - Fechas del ciclo de vida del acta](#repertorio-inicial-222000) | Inicial contextual | Fecha de Acta. Distinguir prevista, confirmada y efectiva por significado, sin fechas universales obligatorias. |
| `222100` | [`222100` - Fechas del ciclo de vida del título](#repertorio-inicial-222100) | Inicial contextual | Fecha de Titulo. Definición/vigencia y expedición individual no se confunden. |
| `222200` | [`222200` - Fechas relevantes de la persona](#repertorio-inicial-222200) | Inicial contextual | Fecha de Persona. Fecha personal funcional, no marcas técnicas ni obligación universal de nacimiento. |
| `222300` | [`222300` - Fechas del alumno en el acta](#repertorio-inicial-222300) | Inicial contextual | Fecha de AlumnoActa. Hechos de participación, sin reescribir tras traslado o cambio de titulación. |
| `222400` | [`222400` - Fechas del ciclo de vida de la práctica](#repertorio-inicial-222400) | Inicial contextual | Fecha de Practica/ActaPractica/participación. Elegir subrama según hecho y elemento asociado, no copiar fechas del grupo a todos. |
| `222500` | [`222500` - Fechas contables](#repertorio-inicial-222500) | Inicial contextual | Fecha de hecho económico. Cada obligación, Pago, aplicación y apunte conserva sus hechos propios. |
| `222600` | [`222600` - Fechas técnicas del buque](#repertorio-inicial-222600) | Inicial contextual | Fecha técnica con significado funcional de Buque. Mantenimiento/revisión de dominio, no fecha técnica de persistencia. |
| `222700` | [`222700` - Fechas del ciclo de vida del instructor](#repertorio-inicial-222700) | Inicial contextual | Fecha de Instructor y su participación. Identificar sujeto/participación; no propagar automáticamente a todas las relaciones. |
| `222800` | [`222800` - Fechas del examen del alumno](#repertorio-inicial-222800) | Inicial contextual | Fecha de participación o Resultado de Examen. Mantener convocatoria y hechos evaluativos identificables. |
| `222900` | [`222900` - Fechas de relaciones de acta](#repertorio-inicial-222900) | Inicial contextual | Fecha de relaciones de Acta. Ámbito específico de relación, no sustituye Fecha general del Acta. |
| `222901` | [`222901` - Fechas de notificación](#repertorio-inicial-222901) | Inicial contextual | Fecha de comunicación y destinatario. Separar programación, intento y resultado; no obligatorio en toda definición de plantilla. |
| `222902` | [`222902` - Fechas de permisos](#repertorio-inicial-222902) | Inicial contextual | Fecha de asignaciones de seguridad. UsuarioRol/PermisoRol y actuación correspondientes, no conceder permiso por Fecha. |

#### Repertorio inicial 221000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2210000001` | principal | Buque principal de la actividad. | `221000` |
| `2210000002` | apoyo | Buque auxiliar o de apoyo. | `221000` |
| `2210000003` | practica | Buque usado para prácticas. | `221000` |
| `2210000004` | seguridad | Buque destinado a seguridad. | `221000` |
| `2210000005` | reserva | Buque alternativo o de sustitución. | `221000` |

#### Repertorio inicial 221100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2211000001` | teorico | Examen teórico. | `221100` |
| `2211000002` | practico | Examen práctico. | `221100` |
| `2211000003` | ordinario | Convocatoria ordinaria. | `221100` |
| `2211000004` | extraordinario | Examen extraordinario. | `221100` |
| `2211000005` | recuperacion | Examen de recyoeración. | `221100` |

#### Repertorio inicial 222000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2220000001` | inicio | Fecha de inicio del acta. | `222000` |
| `2220000002` | fin | Fecha de fin del acta. | `222000` |
| `2220000003` | examen | Fecha de examen del acta. | `222000` |
| `2220000004` | caducidad | Fecha de caducidad del acta. | `222000` |
| `2220000005` | convocatoria | Fecha de convocatoria. | `222000` |
| `2220000006` | modulo_aprobado | Fecha de módulo aprobado. | `222000` |
| `2220000007` | cierre | Fecha de cierre. | `222000` |
| `2220000008` | reapertura | Fecha de reapertura. | `222000` |
| `2220000009` | cancelacion | Fecha de cancelación. | `222000` |
| `2220000010` | limite_matricula | Fecha límite de matrícula. | `222000` |

#### Repertorio inicial 222100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2221000001` | real_decreto | Fecha del real decreto. | `222100` |
| `2221000002` | expedicion | Fecha de expedición. | `222100` |
| `2221000003` | caducidad | Fecha de caducidad. | `222100` |
| `2221000004` | renovacion | Fecha de renovación. | `222100` |

#### Repertorio inicial 222200

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2222000001` | nacimiento | Fecha de nacimiento. | `222200` |
| `2222000002` | alta | Fecha de alta. | `222200` |
| `2222000003` | baja | Fecha de baja. | `222200` |
| `2222000004` | ultima_actualizacion | Fecha de última actualización. | `222200` |

#### Repertorio inicial 222300

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2223000001` | examen | Fecha de examen individual. | `222300` |
| `2223000002` | caducidad | Fecha de caducidad individual. | `222300` |
| `2223000003` | practica | Fecha de práctica individual. | `222300` |
| `2223000004` | alta_inscripcion | Fecha de alta de inscripción. | `222300` |
| `2223000005` | baja_inscripcion | Fecha de baja de inscripción. | `222300` |
| `2223000006` | expedicion_titulo | Fecha de expedición del título. | `222300` |
| `2223000007` | entrega_titulo | Fecha de entrega del título. | `222300` |
| `2223000008` | cambio_examen | Fecha de cambio de examen. | `222300` |

#### Repertorio inicial 222400

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2224000001` | inicio_practica | Fecha de inicio de la práctica. | `222400` |
| `2224000002` | fin_practica | Fecha de fin de la práctica. | `222400` |
| `2224000003` | realizacion | Fecha de realización. | `222400` |
| `2224000004` | evaluacion | Fecha de evaluación. | `222400` |
| `2224000005` | caducidad_practica | Fecha de caducidad de la práctica. | `222400` |

#### Repertorio inicial 222500

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2225000001` | fecha_apunte | Fecha del apunte. | `222500` |
| `2225000002` | fecha_pago | Fecha de pago. | `222500` |
| `2225000003` | fecha_vencimiento | Fecha de vencimiento. | `222500` |
| `2225000004` | fecha_devolucion | Fecha de devolución. | `222500` |
| `2225000005` | fecha_factura | Fecha de factura. | `222500` |
| `2225000006` | fecha_cobro | Fecha de cobro. | `222500` |

#### Repertorio inicial 222600

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2226000001` | ultima_revision | Fecha de última revisión. | `222600` |
| `2226000002` | proxima_revision | Fecha de próxima revisión. | `222600` |
| `2226000003` | mantenimiento | Fecha de mantenimiento. | `222600` |
| `2226000004` | varada | Fecha de varada. | `222600` |
| `2226000005` | seguro | Fecha del seguro. | `222600` |
| `2226000006` | itb | Fecha de ITB. | `222600` |

#### Repertorio inicial 222700

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2227000001` | alta | Fecha de alta. | `222700` |
| `2227000002` | baja | Fecha de baja. | `222700` |
| `2227000003` | renovacion_certificacion | Fecha de renovación de certificación. | `222700` |
| `2227000004` | caducidad_certificacion | Fecha de caducidad de certificación. | `222700` |
| `2227000005` | asignacion | Fecha de asignación. | `222700` |
| `2227000006` | fin | Fecha de fin. | `222700` |

#### Repertorio inicial 222800

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2228000001` | fecha_examen_modulo | Fecha de examen de módulo. | `222800` |
| `2228000002` | fecha_examen_materia | Fecha de examen de materia. | `222800` |
| `2228000003` | fecha_aprobacion_modulo | Fecha de aprobación de módulo. | `222800` |
| `2228000004` | fecha_caducidad_modulo | Fecha de caducidad de módulo aprobado. | `222800` |
| `2228000005` | fecha_revision_examen | Fecha de revisión del examen. | `222800` |

#### Repertorio inicial 222900

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2229000001` | inicio | Fecha de inicio. | `222900` |
| `2229000002` | fin | Fecha de fin. | `222900` |

#### Repertorio inicial 222901

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2229010001` | programada | Fecha programada. | `222901` |
| `2229010002` | envio | Fecha de envío. | `222901` |

#### Repertorio inicial 222902

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2229020001` | asignacion | Fecha de asignación. | `222902` |

### 12.6. 230 - Formación, Fechas oficiales de examen

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `230100` | [`230100` - Región aplicable](#repertorio-inicial-230100) | Inicial contextual | Contexto territorial de condiciones/convocatoria. Lista inicial orientativa; no fija jurisdicción vigente ni crea atributos por sí sola. |
| `230200` | `230200` - Organismo competente | Concepto propio | Referencias de organismos/entidades responsables. Nombres concretos no sustituyen identidad de Empresa/organismo o procedencia documental. |
| `230300` | [`230300` - Ámbito de centro](#repertorio-inicial-230300) | Inicial contextual | Función contextual de Centro en gestión oficial. No acredita autorización oficial por seleccionar una categoría. |
| `230400` | `230400` - Tipo de fecha oficial | Reutilización/adaptación | Fecha oficial: significado temporal. Anclar bajo temporalidad contextual; sin duplicar Fecha o valor de calendario. |
| `230500` | [`230500` - Tipo de convocatoria oficial](#repertorio-inicial-230500) | Inicial contextual | TituloConvocatoriaExamen: naturaleza de convocatoria. Ordinaria/extraordinaria y alcance no sustituyen una convocatoria concreta. |
| `230600` | [`230600` - Tipo de referencia normativa](#repertorio-inicial-230600) | Inicial contextual | Documento/Normativa/Enlace: clase de referencia de fuente. BOE o fuente informativa clasifica procedencia, no sustituye Documento ni acredita validez. |
| `230700` | [`230700` - Tipo de tasa oficial](#repertorio-inicial-230700) | Inicial contextual | ObligacionEconomica: concepto de tasa contextual. No fija importe, destinatario, normativa o derecho a bonificación/exención. |
| `230800` | [`230800` - Motivo de adaptación individual](#repertorio-inicial-230800) | Inicial contextual | Adaptación individual: motivo clasificado. La decisión responsable y su fundamento deben existir además de la etiqueta. |

#### Repertorio inicial 230100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2301000001` | Andalucía | Región aplicable Andalucía. | `230100` |
| `2301000002` | Cataluña | Región aplicable Cataluña. | `230100` |
| `2301000003` | Comunidad Valenciana | Región aplicable Comunidad Valenciana. | `230100` |
| `2301000004` | Región de Murcia | Región aplicable Murcia. | `230100` |
| `2301000005` | Islas Baleares | Región aplicable Islas Baleares. | `230100` |
| `2301000006` | Islas Canarias | Región aplicable Islas Canarias. | `230100` |
| `2301000007` | Galicia | Región aplicable Galicia. | `230100` |
| `2301000008` | Pais Vasco | Región aplicable Pais Vasco. | `230100` |
| `2301000009` | Cantabria | Región aplicable Cantabria. | `230100` |
| `2301000010` | Asturias | Región aplicable Asturias. | `230100` |
| `2301000011` | Ceuta | Región aplicable Ceuta. | `230100` |
| `2301000012` | Melilla | Región aplicable Melilla. | `230100` |

#### Repertorio inicial 230300

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2303000001` | Centro de formación principal | Centro usado como referencia principal del acta o plantilla. | `230300` |
| `2303000002` | Centro autorizado externo | Centro autorizado distinto del centro principal. | `230300` |
| `2303000003` | Centro examinador | Centro usado específicamente para examen oficial. | `230300` |
| `2303000004` | Centro administrativo | Centro usado para tramitación o gestión administrativa. | `230300` |

#### Repertorio inicial 230500

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2305000001` | Convocatoria ordinaria | Convocatoria oficial ordinaria. | `230500` |
| `2305000002` | Convocatoria extraordinaria | Convocatoria oficial extraordinaria. | `230500` |
| `2305000003` | Convocatoria estatal | Convocatoria publicada por organismo estatal. | `230500` |
| `2305000004` | Convocatoria autonómica | Convocatoria publicada o gestionada por ámbito autonómico. | `230500` |
| `2305000005` | Convocatoria por centro autorizado | Convocatoria dependiente de centro autorizado. | `230500` |
| `2305000006` | Convocatoria específica de eximente | Convocatoria vinculada a eximentes o exenciones. | `230500` |

#### Repertorio inicial 230600

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2306000001` | BOE | Boletín Oficial del Estado. | `230600` |
| `2306000002` | Resolución oficial | Resolución administrativa oficial. | `230600` |
| `2306000003` | Página oficial de Marina Mercante | Publicación informativa oficial de Marina Mercante. | `230600` |
| `2306000004` | Boletín autonómico | Boletín oficial autonómico. | `230600` |
| `2306000005` | Comunicación oficial de entidad competente | Comunicación formal emitida por entidad competente. | `230600` |

#### Repertorio inicial 230700

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2307000001` | Tasa de examen oficial | Tasa aplicable a examen oficial. | `230700` |
| `2307000002` | Tasa de expedición | Tasa aplicable a expedición de título o documento. | `230700` |
| `2307000003` | Tasa de renovación | Tasa aplicable a renovación si procede. | `230700` |
| `2307000004` | Tasa de duplicado | Tasa aplicable a duplicado documental. | `230700` |
| `2307000005` | Tasa bonificada | Tasa reducida por bonificación. | `230700` |
| `2307000006` | Tasa exenta | Tasa no exigible por exención reconocida. | `230700` |

#### Repertorio inicial 230800

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `2308000001` | Preferencia regional del alumno | El alumno solicita o tiene asignada una región distinta. | `230800` |
| `2308000002` | Adscripción administrativa distinta | El alumno pertenece administrativamente a otro ámbito. | `230800` |
| `2308000003` | Cambio de centro de referencia | El alumno se vincula a otro centro aplicable. | `230800` |
| `2308000004` | Exención reconocida | Existe exención oficial aplicable al alumno. | `230800` |
| `2308000005` | Bonificación reconocida | Existe bonificación oficial aplicable al alumno. | `230800` |
| `2308000006` | Corrección administrativa | Ajuste realizado por corrección documental. | `230800` |

### 12.7. 300 - Recursos, Buques

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `301000` | [`301000` - Por estructura](#repertorio-inicial-301000) | Inicial contextual | Buque: naturaleza estructural. No fija capacidades o compatibilidad legal por categoría. |
| `301001` | [`301001` - Por uso](#repertorio-inicial-301001) | Inicial contextual | Buque: finalidad de uso. Uso descriptivo propio distinto de utilización en ActaBuque. |
| `301100` | [`301100` - Sistemas de propulsión](#repertorio-inicial-301100) | Inicial contextual | Buque: propulsión. No crea motor/equipamiento como entidades ni deduce capacidad. |
| `302000` | [`302000` - Equipamiento obligatorio de seguridad](#repertorio-inicial-302000) | Inicial contextual | Buque: equipamiento de seguridad. El título histórico obligatorio no impone obligación; se determina por condiciones responsables. |
| `302001` | [`302001` - Equipamiento obligatorio de navegación](#repertorio-inicial-302001) | Inicial contextual | Buque: equipamiento de navegación. Presencia declarada no acredita disponibilidad, cumplimiento o revisión. |
| `302002` | [`302002` - Equipamiento obligatorio de fondeo](#repertorio-inicial-302002) | Inicial contextual | Buque: equipamiento de fondeo. Clasificación de elemento funcional; no inventario físico generado por hoja. |
| `302100` | [`302100` - Equipamiento adicional](#repertorio-inicial-302100) | Inicial contextual | Buque: equipamiento adicional. No implica que todo Buque lo incorpore. |
| `303000` | `303000` - Modalidades de mantenimiento | Reserva | Mantenimiento de Buque: modalidad. Disponible como reserva inicial para el mantenimiento cuando se defina su procedimiento. |
| `303100` | [`303100` - Áreas técnicas](#repertorio-inicial-303100) | Inicial contextual | Buque: área técnica de referencia. No inicia procedimientos ni añade atributos universales. |
| `304000` | [`304000` - Situación operativa](#repertorio-inicial-304000) | Inicial contextual | Buque: situación operativa. Disponibilidad contextual debe comprobarse además de consultar categoría. |

#### Repertorio inicial 301000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3010000001` | velero | Buque o embarcación de vela. | `301000` |
| `3010000002` | lancha_motora | Lancha motora. | `301000` |
| `3010000003` | catamaran | Catamarán. | `301000` |
| `3010000004` | yate | Yate. | `301000` |
| `3010000005` | neumatica | Embarcación neumática. | `301000` |
| `3010000006` | auxiliar | Embarcación auxiliar o de apoyo. | `301000` |

#### Repertorio inicial 301001

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3010010001` | escuela | Buque escuela. | `301001` |
| `3010010002` | competicion | Buque de competición. | `301001` |
| `3010010003` | recreo | Buque de recreo. | `301001` |
| `3010010004` | profesional | Buque profesional. | `301001` |

#### Repertorio inicial 301100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3011000001` | vela | Propulsión a vela. | `301100` |
| `3011000002` | motor_diesel | Motor diésel. | `301100` |
| `3011000003` | motor_gasolina | Motor gasolina. | `301100` |
| `3011000004` | electrico | Motor eléctrico. | `301100` |
| `3011000005` | hibrido | Sistema híbrido. | `301100` |
| `3011000006` | mixto_vela_motor | Sistema mixto vela y motor. | `301100` |

#### Repertorio inicial 302000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3020000001` | chalecos_salvavidas | Chalecos salvavidas. | `302000` |
| `3020000002` | aros_salvavidas | Aros salvavidas. | `302000` |
| `3020000003` | bengalas | Bengalas. | `302000` |
| `3020000004` | extintor | Extintor. | `302000` |
| `3020000005` | botiquin | Botiquín. | `302000` |
| `3020000006` | balsa_salvavidas | Balsa salvavidas. | `302000` |
| `3020000007` | reflector_radar | Reflector de radar. | `302000` |

#### Repertorio inicial 302001

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3020010001` | gps | GPS. | `302001` |
| `3020010002` | vhf | Radio VHF. | `302001` |
| `3020010003` | radar | Radar. | `302001` |
| `3020010004` | ais | Sistema AIS. | `302001` |
| `3020010005` | sonda | Sonda. | `302001` |
| `3020010006` | compas | Compás. | `302001` |
| `3020010007` | cartas_nauticas | Cartas náuticas. | `302001` |

#### Repertorio inicial 302002

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3020020001` | ancla_principal | Ancla principal. | `302002` |
| `3020020002` | ancla_auxiliar | Ancla auxiliar. | `302002` |
| `3020020003` | cabo_fondeo | Cabo de fondeo. | `302002` |
| `3020020004` | cadena_fondeo | Cadena de fondeo. | `302002` |

#### Repertorio inicial 302100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3021000001` | piloto_automatico | Piloto automático. | `302100` |
| `3021000002` | molinete_electrico | Molinete eléctrico. | `302100` |
| `3021000003` | furling_velas | Enrolladores de velas. | `302100` |
| `3021000004` | winches_electricos | Winches eléctricos. | `302100` |
| `3021000005` | generador | Generador. | `302100` |

#### Repertorio inicial 303100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3031000001` | casco | Casco. | `303100` |
| `3031000002` | motor | Motor. | `303100` |
| `3031000003` | velas | Velas. | `303100` |
| `3031000004` | aparejo | Aparejo. | `303100` |
| `3031000005` | electrica | Instalación eléctrica. | `303100` |
| `3031000006` | electronica | Electrónica. | `303100` |
| `3031000007` | fontaneria | Fontanería. | `303100` |
| `3031000008` | gobierno_timon | Sistema de gobierno / timón. | `303100` |

#### Repertorio inicial 304000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3040000001` | operativo | Buque operativo. | `304000` |
| `3040000002` | mantenimiento | Buque temporalmente no utilizable en mantenimiento. | `304000` |
| `3040000003` | averiado | Buque temporalmente no utilizable.. | `304000` |
| `3040000004` | baja_temporal | Buque de baja temporal. | `304000` |
| `3040000005` | retirado | Buque retirado o fuera de servicio. | `304000` |

### 12.8. 310 - Recursos, Lugares

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `311000` | [`311000` - Modalidades de centro](#repertorio-inicial-311000) | Inicial contextual | Centro: modalidad descriptiva. Centro organizativo no equivale a lugar físico ni Empresa. |
| `311100` | [`311100` - Instalaciones disponibles](#repertorio-inicial-311100) | Inicial contextual | Centro: clase de instalación. No crea una instalación física ni su dirección al seleccionar Tipo. |
| `312000` | [`312000` - Modalidades de lugar de examen](#repertorio-inicial-312000) | Inicial contextual | LugarExamen: modalidad descriptiva. No acredita sede oficial ni uso efectivo. |
| `312100` | [`312100` - Equipamiento disponible](#repertorio-inicial-312100) | Inicial contextual | LugarExamen: clase de equipamiento. Disponibilidad real independiente de catálogo. |
| `313000` | [`313000` - Por ubicación](#repertorio-inicial-313000) | Inicial contextual | LugarPractica: categoría de ubicación. No sustituye Direccion, BuqueBase o lugar efectivo. |
| `313001` | [`313001` - Por infraestructura](#repertorio-inicial-313001) | Inicial contextual | LugarPractica: infraestructura. No permite impartir cualquier Practica por etiqueta. |
| `313100` | [`313100` - Servicios disponibles](#repertorio-inicial-313100) | Inicial contextual | LugarPractica: servicio disponible. Oferta/uso real y condiciones deben comprobarse en su contexto. |

#### Repertorio inicial 311000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3110000001` | propio | Centro propio. | `311000` |
| `3110000002` | colaborador | Centro colaborador o asociado. | `311000` |
| `3110000003` | externo | Centro externo. | `311000` |
| `3110000004` | temporal | Centro temporal. | `311000` |
| `3110000005` | administrativo | Centro administrativo. | `311000` |
| `3110000006` | operativo | Centro de apoyo operativo. | `311000` |

#### Repertorio inicial 311100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3111000001` | aula_teoria | Aula de teoría. | `311100` |
| `3111000002` | aula_practica | Aula de práctica. | `311100` |
| `3111000003` | taller | Taller. | `311100` |
| `3111000004` | puerto | Puerto asociado. | `311100` |
| `3111000005` | despacho | Despacho. | `311100` |
| `3111000006` | almacen | Almacén. | `311100` |

#### Repertorio inicial 312000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3120000001` | aula | Aula para examen teórico.. | `312000` |
| `3120000002` | sede | Sede oficial o administrativa. | `312000` |
| `3120000003` | centro colaborador | Centro autorizado para evaluación. | `312000` |
| `3120000004` | instalación externa | Ubicación externa habilitada. | `312000` |

#### Repertorio inicial 312100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3121000001` | ordenadores | Ordenadores. | `312100` |
| `3121000002` | proyector | Proyector. | `312100` |
| `3121000003` | pizarra | Pizarra. | `312100` |
| `3121000004` | material_nautico | Material náutico. | `312100` |

#### Repertorio inicial 313000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3130000001` | puerto | Puerto o instalación portuaria. | `313000` |
| `3130000002` | darsena | Dársena o zona de abrigo. | `313000` |
| `3130000003` | playa | Playa. | `313000` |
| `3130000004` | mar_abierto | Mar abierto. | `313000` |
| `3130000005` | ria | Ría. | `313000` |
| `3130000006` | embalse | Embalse o pantano. | `313000` |
| `3130000007` | canal | Canal. | `313000` |

#### Repertorio inicial 313001

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3130010001` | puerto_deportivo | Puerto deportivo. | `313001` |
| `3130010002` | club_nautico | Club náutico. | `313001` |
| `3130010003` | rampa | Rampa. | `313001` |
| `3130010004` | playa_varada | Playa de varada. | `313001` |
| `3130010005` | fondeadero | Fondeadero. | `313001` |

#### Repertorio inicial 313100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `3131000001` | amarre | Amarre. | `313100` |
| `3131000002` | agua | Suministro de agua. | `313100` |
| `3131000003` | electricidad | Suministro eléctrico. | `313100` |
| `3131000004` | combustible | Suministro de combustible. | `313100` |
| `3131000005` | grua | Grúa. | `313100` |
| `3131000006` | varadero | Varadero. | `313100` |

### 12.9. 400 - Contabilidad

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `410000` | [`410000` - Modalidades de movimiento](#repertorio-inicial-410000) | Inicial contextual | ApunteContable: naturaleza del movimiento. Hecho contable interno; no deducirlo de todo Pago externo. |
| `410100` | [`410100` - Ingresos](#repertorio-inicial-410100) | Inicial contextual | ApunteContable: concepto de ingreso. No genera obligación o cobro por seleccionar concepto. |
| `410101` | [`410101` - Gastos](#repertorio-inicial-410101) | Inicial contextual | ApunteContable: concepto de gasto. No remunera automáticamente Instructor ni duplica participaciones. |
| `410102` | [`410102` - Devolución](#repertorio-inicial-410102) | Inicial contextual | ApunteContable: concepto de devolución. Conservar Pago/obligación/hecho de origen; no borrado automático. |
| `410103` | `410103` - Traspaso | Reserva | Operaciones entre cuentas: concepto histórico. Reserva hasta que exista circuito de cuentas definido. |
| `410104` | [`410104` - Ajuste](#repertorio-inicial-410104) | Inicial contextual | ApunteContable: concepto de ajuste. Ajuste nuevo trazable, sin reescritura del anterior. |
| `410105` | [`410105` - Anulación](#repertorio-inicial-410105) | Inicial contextual | ApunteContable: concepto de anulación/rectificación. No eliminación de histórico por etiqueta. |
| `410200` | [`410200` - Modalidades de pago](#repertorio-inicial-410200) | Inicial contextual | Pago: forma de pago. Pertenece a Pago; no trasladarla automáticamente al apunte o a toda participación. |
| `410300` | [`410300` - Situación del apunte](#repertorio-inicial-410300) | Inicial contextual | ApunteContable: situación vigente. No sustituye movimiento ni hechos anteriores. |
| `411000` | `411000` - Situación de la cuenta | Reserva | Cuenta: situación descriptiva. No confirma clase/circuito Cuenta por existir rama. |
| `411100` | `411100` - Modalidades de factura | Reserva | Documento de facturación: modalidad. Reserva; no convierte Tipo en Factura ni activa emisión. |
| `413000` | `413000` - Entidades causantes | Concepto propio | Referencia histórica a clases de causante. El causante se identifica por la relación real con el elemento; no reemplazarla por etiqueta de clase. |
| `413100` | [`413100` - Motivos de la relación contable](#repertorio-inicial-413100) | Inicial contextual | ApunteCausante: motivo. Motivo distinto de función y de concepto del ApunteContable. |
| `413200` | [`413200` - Rol del causante en el apunte](#repertorio-inicial-413200) | Inicial contextual | ApunteCausante: función. Pagador/beneficiario/origen etc.; principalidad se determina conforme al modelo de causantes. |

#### Repertorio inicial 410000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `4100000001` | ingreso | Movimiento de ingreso. | `410000` |
| `4100000002` | gasto | Movimiento de gasto. | `410000` |
| `4100000003` | devolucion | Devolución. | `410000` |
| `4100000004` | traspaso | Traspaso entre cuentas. | `410000` |
| `4100000005` | ajuste | Ajuste contable. | `410000` |
| `4100000006` | anulacion | Movimiento de anulación. | `410000` |

#### Repertorio inicial 410100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `4101000001` | matricula | Ingreso por matrícula. | `410100` |
| `4101000002` | material | Ingreso por material. | `410100` |
| `4101000003` | examen | Ingreso por examen. | `410100` |
| `4101000004` | titulo | Ingreso por título. | `410100` |
| `4101000005` | renovacion | Ingreso por renovación. | `410100` |
| `4101000006` | practicas_extra | Ingreso por prácticas extra. | `410100` |
| `4101000007` | otros_ingresos | Otros ingresos. | `410100` |

#### Repertorio inicial 410101

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `4101010001` | pago_instructor | Pago a instructor. | `410101` |
| `4101010002` | mantenimiento_buque | Mantenimiento de buque. | `410101` |
| `4101010003` | combustible | Combustible. | `410101` |
| `4101010004` | seguro | Seguro. | `410101` |
| `4101010005` | material_didactico | Material didáctico. | `410101` |
| `4101010006` | alquiler | Alquiler. | `410101` |
| `4101010007` | servicios_luz_agua | Suministros (luz, agua). | `410101` |
| `4101010008` | impuestos | Impuestos. | `410101` |
| `4101010009` | otros_gastos | Otros gastos. | `410101` |

#### Repertorio inicial 410102

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `4101020001` | error | Devolución por error. | `410102` |

#### Repertorio inicial 410104

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `4101040001` | error | Ajuste por error. | `410104` |

#### Repertorio inicial 410105

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `4101050001` | error | Anulación por error. | `410105` |

#### Repertorio inicial 410200

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `4102000001` | efectivo | Pago en efectivo. | `410200` |
| `4102000002` | transferencia | Pago por transferencia. | `410200` |
| `4102000003` | tarjeta | Pago con tarjeta. | `410200` |
| `4102000004` | bizum | Pago mediante bizum. | `410200` |
| `4102000005` | domiciliacion | Pago domiciliado. | `410200` |
| `4102000006` | exento | Sin pago requerido. | `410200` |

#### Repertorio inicial 410300

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `4103000001` | pendiente | Apunte pendiente de confirmar. | `410300` |
| `4103000002` | confirmado | Apunte validado. | `410300` |
| `4103000003` | conciliado | Apunte conciliado. | `410300` |
| `4103000004` | anulado | Apunte dejado sin efecto. | `410300` |

#### Repertorio inicial 413100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `4131000001` | pago_matricula | Pago de matrícula. | `413100` |
| `4131000002` | pago_practicas | Pago de prácticas. | `413100` |
| `4131000003` | pago_examen | Pago de examen. | `413100` |
| `4131000004` | expedicion_titulo | Expedición de título. | `413100` |
| `4131000005` | devolucion | Devolución. | `413100` |
| `4131000006` | reparto_docencia | Reparto docente. | `413100` |
| `4131000007` | mantenimiento_buque | Mantenimiento de buque. | `413100` |
| `4131000008` | alquiler_instalacion | Alquiler de instalación. | `413100` |
| `4131000009` | ajuste_contable | Ajuste contable. | `413100` |

#### Repertorio inicial 413200

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `4132000001` | pagador | Pagador. | `413200` |
| `4132000002` | beneficiario | Beneficiario. | `413200` |
| `4132000003` | origen | Origen. | `413200` |
| `4132000004` | destino | Destino. | `413200` |
| `4132000005` | responsable | Responsable. | `413200` |
| `4132000006` | relacionado | Relacionado. | `413200` |

### 12.10. 500 - Calendario y Notificaciones

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `510000` | [`510000` - Eventos de formación](#repertorio-inicial-510000) | Inicial contextual | EventoCalendario: naturaleza de actividad. No sustituye hecho académico/económico; recordatorio se separa del evento. |
| `510001` | [`510001` - Eventos administrativos](#repertorio-inicial-510001) | Inicial contextual | EventoCalendario: naturaleza administrativa. Evento planificado no acredita ejecución del mantenimiento o reunión. |
| `510100` | [`510100` - Modalidades de recurrencia](#repertorio-inicial-510100) | Inicial contextual | EventoCalendario/Recordatorio: recurrencia. Seleccionar frecuencia no implementa un planificador ni autoriza envíos. |
| `510200` | [`510200` Situación del evento](#repertorio-inicial-510200) | Inicial contextual | EventoCalendario: situación. No reinterpreta automáticamente el hecho del dominio originario. |
| `511100` | [`511100` - Canales disponibles](#repertorio-inicial-511100) | Inicial contextual | Canal de comunicación. Catálogo común para preferencias/configuración/destinatario; disponibilidad técnica se verifica aparte. |
| `511200` | [`511200` - Niveles de prioridad](#repertorio-inicial-511200) | Inicial contextual | Comunicación: prioridad. Orden de presentación/propuesta; no convierte urgencia en autorización o entrega garantizada. |
| `511300` | `511300` - Situación de la notificación | Reutilización/adaptación | Comunicación: estado y desenlace. Separar Notificacion y NotificacionDestinatario; equivalencias concretas en §13. |
| `512000` | [`512000` a `512003` - Recordatorios](#repertorio-inicial-512000) | Inicial contextual | Recordatorio: finalidad de aviso. Desarrollar valores explícitos del resumen; no buscar automáticamente V1. |

#### Repertorio inicial 510000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `5100000001` | administrativo | Evento administrativo o interno. | `510000` |
| `5100000002` | formativo | Evento de formación o curso. | `510000` |
| `5100000003` | evaluación | Evento de examen o evaluación. | `510000` |
| `5100000004` | práctica | Evento de práctica. | `510000` |
| `5100000005` | recordatorio | Hito planificado o aviso interno. | `510000` |

#### Repertorio inicial 510001

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `5100010001` | reunion | Reunión. | `510001` |
| `5100010002` | mantenimiento | Mantenimiento. | `510001` |
| `5100010003` | festivo | Día festivo. | `510001` |
| `5100010004` | cierre | Cierre administrativo. | `510001` |
| `5100010005` | asamblea | Asamblea. | `510001` |

#### Repertorio inicial 510100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `5101000001` | unico | Evento único. | `510100` |
| `5101000002` | diario | Recurrencia diaria. | `510100` |
| `5101000003` | semanal | Recurrencia semanal. | `510100` |
| `5101000004` | mensual | Recurrencia mensual. | `510100` |
| `5101000005` | anual | Recurrencia anual. | `510100` |
| `5101000006` | personalizado | Recurrencia personalizada. | `510100` |

#### Repertorio inicial 510200

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `5102000001` | programado | Evento previsto. | `510200` |
| `5102000002` | en curso | Evento actualmente activo. | `510200` |
| `5102000003` | finalizado | Evento completado. | `510200` |
| `5102000004` | cancelado | Evento anulado. | `510200` |
| `5102000005` | aplazado | Evento pospuesto. | `510200` |

#### Repertorio inicial 511100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `5111000001` | email | Envío por correo electrónico. | `511100` |
| `5111000002` | telefono | Comunicación telefónica. | `511100` |
| `5111000003` | whatsapp | Mensaje de WhatsApp. | `511100` |
| `5111000004` | sms | Envío por mensaje corto. | `511100` |
| `5111000005` | push | Notificación push. | `511100` |
| `5111000006` | correo_postal | Correo postal o documental. | `511100` |
| `5111000007` | presencial | Comunicación presencial. | `511100` |

#### Repertorio inicial 511200

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `5112000001` | baja | Comunicación no urgente. | `511200` |
| `5112000002` | normal | Prioridad ordinaria. | `511200` |
| `5112000003` | alta | Comunicación importante. | `511200` |
| `5112000004` | urgente | Requiere atención inmediata. | `511200` |
| `5112000005` | critica | Prioridad crítica. | `511200` |

#### Repertorio inicial 512000

No se fija una lista de opciones en el repertorio base. Se aplica la definición específica del uso y sus condiciones, sin fabricar valores.

### 12.11. 600 - Usuarios y Permisos

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `610000` | `610000` - Por rol principal | Concepto propio | Referencia histórica a roles de Usuario. La función se resuelve por UsuarioRol/Rol, no por Tipo usuario paralelo. |
| `610001` | [`610001` - Por estado](#repertorio-inicial-610001) | Inicial contextual | Usuario: situación de acceso. No crea deshabilitación, bloqueo o validación automática por editar etiqueta. |
| `610100` | `610100` - Roles disponibles | Concepto propio | Rol: denominaciones históricas. Rol mantiene identidad propia; no cargar privilegios ni roles como hojas de Tipo. |
| `611000` | `611000` - Bloques de permisos por módulo | Reserva | Agrupación temática de facultades. Solo navegación descriptiva si se usa; no concede Permiso ni sustituye su identidad. |
| `611100` | `611100` a `611800` - Permisos concretos por módulo | Concepto propio | Permiso: rangos históricos por módulo. No inventar permisos ausentes ni convertir rangos en Tipo; conservar remisión. |
| `612000` | [`612000` - Situación de la sesión](#repertorio-inicial-612000) | Inicial contextual | Sesión/contexto de acceso: situación descriptiva. Catálogo no determina por sí mismo que una sesión sea válida o esté cerrada. |
| `612100` | `612100` - Modalidades de acceso | Reserva | Acceso: modalidad descriptiva. Solo mecanismos implementados; no capacidad nueva por hoja. |

#### Repertorio inicial 610001

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `6100010001` | activo | Cuenta operativa. | `610001` |
| `6100010002` | inactivo | Cuenta deshabilitada para uso ordinario. | `610001` |
| `6100010003` | bloqueado | Cuenta bloqueada temporal o funcionalmente. | `610001` |
| `6100010004` | pendiente | Cuenta pendiente de activación, verificación o revisión. | `610001` |
| `6100010005` | suspendido | Cuenta suspendida por decisión administrativa o funcional. | `610001` |

#### Repertorio inicial 612000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `6120000001` | activa | Sesión activa. | `612000` |
| `6120000002` | expirada | Sesión expirada. | `612000` |
| `6120000003` | cerrada | Sesión cerrada por el usuario. | `612000` |
| `6120000004` | forzada_cierre | Sesión cerrada de forma forzosa. | `612000` |

### 12.12. 700 - Reportes y Exportaciones

| Descriptor inicial o referencia | Clasificación y opciones | Destino | Elemento/uso asociado y condición específica |
|---|---|---|---|
| `710000` | `710000` - Reportes de actas | Reserva | Informes: finalidad y contenido. No confirma procesos generales de reportes ni crea informes al clasificar. |
| `711000` | [`711000` - Formatos digitales](#repertorio-inicial-711000) | Inicial contextual | Documento/salida: formato digital. Solo formatos soportados por la actuación; no obliga a construir exportador para cada hoja. |
| `711100` | [`711100` - Formatos de papel](#repertorio-inicial-711100) | Inicial contextual | Documento/salida: formato de presentación impresa. No todas las salidas deben caber en A4; no confundir formato con modalidad de soporte. |

#### Repertorio inicial 711000

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `7110000001` | pdf | Documento PDF. | `711000` |
| `7110000002` | excel | Hoja Excel. | `711000` |
| `7110000003` | csv | Archivo CSV. | `711000` |
| `7110000004` | word | Documento Word. | `711000` |
| `7110000005` | html | Documento HTML. | `711000` |
| `7110000006` | json | Archivo JSON. | `711000` |
| `7110000007` | xml | Archivo XML. | `711000` |

#### Repertorio inicial 711100

La selección concreta se limita por el uso, Configuracion y las precisiones de sus perfiles; la presencia en este repertorio no convierte una opción reservada o inaplicable en seleccionable.

| Código inicial | Nombre | Significado de partida | Padre explícito inicial |
|---|---|---|---|
| `7111000001` | a4_vertical | A4 vertical. | `711100` |
| `7111000002` | a4_horizontal | A4 horizontal. | `711100` |
| `7111000003` | a3 | A3. | `711100` |
| `7111000004` | carta | Formato carta. | `711100` |

## 13. Adaptaciones y repertorios iniciales complementarios

### 13.1. Contacto y dimensiones personales

Las hojas de Email, Telefono y Direccion se conservan como categorías principales iniciales utilizables según su contexto. Principal será una denominación de categoría o referencia declarada, sin imponer preferencia única, verificación o destino efectivo. Personal/profesional, móvil/fijo o residencia/envío mantienen su significado descriptivo; no se generan tipos combinados automáticamente ni una segunda asociación por cada dimensión. La Empresa puede reorganizar las categorías si necesita distinguir mejor esas dimensiones, con las reglas del modelo responsable. La descripción principal de cada contacto sigue siendo su función contextual; si una hoja descriptiva no permite determinar esa función en un caso, no se utilizará por sí sola para simular una clasificación suficiente.

En el perfil actual de Persona, sexo registrado es obligatorio, con Hombre y Mujer como opciones iniciales ampliables y sin valor por defecto, conforme a §§21–22. Estado civil permanece en reserva y no se exige por analogía. Naturaleza jurídica no abre una Persona jurídica dentro de Persona actual. Identificación documental conserva DNI, NIE y pasaporte como repertorio inicial contextual; CIF/NIF se mantienen como referencias de identificación fiscal para el uso que realmente corresponda, sin oferta indiscriminada ni validación legal universal. Otro requiere descripción del documento admitido y no elude una exigencia concreta. Las grafías históricas se conservan como procedencia, sin certificar su vigencia administrativa.

### 13.2. Estado, Resultado y economía

Las opciones iniciales de Estado y Resultado se organizan como sigue para el arranque. Los códigos textuales de estas ramas son referencias iniciales nuevas y adaptables; las hojas reciben una referencia descriptiva dentro de la rama, sin imponer formato físico.

| Rama inicial | Opciones iniciales con significado | Uso |
|---|---|---|
| examen-participacion | pendiente: todavía falta concretar participación; previsto: intención registrada; inscrito: inscripción efectiva; presentado: comparecencia efectiva; no presentado: ausencia registrada | Estado de participación, basado en ejemplos DOM-003 §8.19; no calificación |
| examen-valoracion | apto/no apto: valoración en esa escala; aprobado/no aprobado: valoración en escala que use esas denominaciones | El contexto selecciona escala; no se convierten automáticamente entre sí |
| practica-valoracion | apto: valoración favorable; no apto: valoración desfavorable; pendiente: valoración aún no concluida cuando el proceso admita conservarla | Participación individual evaluable, sin realización ficticia |
| condicion-academica | exento: no exigencia fundada; reconocido: antecedente reconocido en contexto | Propuesta de clasificación de la condición/decisión responsable; no Resultado de un examen realizado ni sustitución de Reconocimiento |
| pago-validacion | pendiente de validar: comprobación inconclusa; validado: acreditación suficiente; no validado: comprobación desfavorable | Propuesta inicial para la responsabilidad prevista en DOM-003 §11.7.1; no demuestra aplicación a obligación |
| obligacion-situacion | pendiente: importe exigible no satisfecho; parcialmente satisfecha: satisfacción incompleta; satisfecha: exigencia cubierta según hechos; ajustada: modificada por hecho trazable | Situación de obligación, no Pago ficticio |
| pago-aplicacion | aplicada: aplicación conservada; rectificada: efecto corregido mediante actuación trazable | Propuesta inicial contextual de seguimiento de PagoObligacion, sin eliminar aplicaciones históricas |
| situacion-economica | sin obligaciones pendientes; pendiente de pago; parcialmente pagado; pagado; con devolución pendiente; con saldo a favor; con ajuste pendiente | Ejemplos actuales de DOM-003 §11.15; se determinan desde los hechos, sin lista mutuamente excluyente universal |

Pendiente de evaluación o no presentado no se carga como nota de una escala cualitativa. Exento/devuelto no crean o eliminan un Pago: se identifican el fundamento y hecho económicos. Suspenso de la lista de participación es referencia a valoración académica y queda fuera de los estados administrativos de AlumnoActa. Anulada de matrícula conserva la descripción contradictoria en evidencia; inicialmente no se ofrece como sinónimo de finalizado. La reserva de preinscripción y facturación permite avanzar sin inventar esos procedimientos. Rectificativa se conserva como modalidad documental de facturación, no como estado de cobro.

### 13.3. Formación y funciones contextuales

| Rama inicial complementaria | Opciones y descripción | Uso |
|---|---|---|
| naturaleza-titulo | recreo: finalidad recreativa; profesional: finalidad profesional; otra formación: ámbito formativo distinto expresamente descrito | Clasificación propuesta, sin sustituir Titulo ni afirmar reconocimiento oficial |
| naturaleza-modulo | común/general: bloque común del contexto; específico: bloque temático o particular; complementario: bloque adicional | Clasifica TituloExamenModulo; los módulos concretos conservan identidad y criterios |
| funcion-contenido | bloque: agrupación; tema: unidad temática; contenido: unidad desarrollada; objetivo: finalidad formativa; ejercicio: actuación de aprendizaje | Propuesta de función de ContenidoTeorico/ContenidoPractica cuando se necesite; no reemplaza sus árboles propios |
| funcion-instructor-general | principal: responsabilidad principal; coordinador: coordinación; colaborador: colaboración; apoyo: asistencia | ActaInstructor, desde DOM-003 §5.6.1; sin Rol de seguridad ni principalidad universal |
| funcion-instructor-individual | seguimiento, tutoría, apoyo, evaluación, supervisión, responsabilidad individual | AlumnoActaInstructor, desde §5.6.2; cada nombre describe el cometido, no concede facultad de acceso |
| funcion-instructor-practica | principal, auxiliar, apoyo, responsable | ActaPracticaInstructor, desde §5.6.3; relación distinta de la participación general |
| funcion-centro-acta | organizador, impartidor, administrativo, colaborador, referencia | ActaCentro/Plantilla cuando corresponda; no representa por sí misma el Centro principal |

Las opciones radio/motor/vela y las áreas de materias/especialidades históricas forman el repertorio de clasificación inicial. No se obliga a crear una Practica por cada hoja ni se considera que una habilidad, modalidad de corrección o formato de pregunta implante su comportamiento. Las denominaciones de Titulo y de módulos concretos de §§7.4.1–7.4.3/7.4.5–7.4.7 quedan como referencias para poblar los catálogos de esos conceptos cuando corresponda, sin crear objetos en esta fase.

### 13.4. Temporalidad y usos de recursos

Las trece fichas de Fecha de §12.5 se ofrecen por ámbito del hecho, sin exigir todas sus opciones para cada sujeto. Se conserva el significado de cada opción del repertorio de procedencia.5. Las Fechas reales se relacionan con el elemento asociado correspondiente; una hoja no contiene una fecha concreta ni genera eventos o recordatorios.

Se añade la rama inicial `fecha-uso-buque-acta`, procedente del agrupador histórico 222010, con inicio de uso y fin de uso como propuesta descriptiva para el periodo del uso contextual. Se mantiene separada de fecha del Acta y de base actual de Buque. Las funciones principal/secundario/alternativo/obligatorio de previsión se interpretan en PlantillaRecurso; no son disponibilidad real, reserva técnica o uso efectivo.

Las dimensiones territoriales, de fuente, tasa y adaptación de §12.6 son repertorios orientativos preparados. Su selección conserva la fuente concreta y las condiciones aplicables de la actuación. Las denominaciones de organismos históricos son referencias de entidades responsables, no sustitutos universales de su identidad. No se cargan importes de tasas, plazos actuales ni reglas de competencia basándose solo en este documento.

### 13.5. Buques, centros y lugares

Los repertorios históricos de naturaleza, propulsión, equipamiento, ubicación, infraestructura y servicios se conservan como punto de partida adaptable. Equipamiento de seguridad/navegación/fondeo es la denominación de uso inicial; el adjetivo histórico obligatorio no hace obligatoria cada hoja para todos los Buques. Una categoría no acredita homologación, estado, capacidad, compatibilidad o disponibilidad para una actividad.

BuqueBase dispone como propuesta de clasificación de base de puerto, marina, instalación, almacén, ubicación terrestre, Centro coincidente y otro lugar descrito, desde DOM-003 §9.4. Se propone la rama `clase-base-buque`; cada hoja describe la clase de ubicación y no constituye la base efectiva. Centro de referencia organizativa, base física y lugar de actividad son responsabilidades distintas. La categoría puerto_base de la función del Centro se conserva en evidencia y se deriva a esta clasificación de ubicación cuando ese sea su significado.

### 13.6. Economía y causantes

Las hojas de naturaleza y concepto económico de §12.9 se aplican al hecho correspondiente; no se mezclan con la forma de pago, el motivo del causante o su función. Se añade a `funcion-causante` la distinción principal: hecho o referencia principal exigida para interpretar el apunte, y secundario: referencia complementaria. Es clasificación propuesta a partir de DOM-003 §11.7; la existencia de varios causantes sigue sin duplicar el ApunteContable. Pagador, beneficiario, origen, destino, responsable y relacionado conservan sus significados iniciales contextuales del repertorio de procedencia.9.

La antigua lista de clases causantes se utiliza para identificar conceptos posibles del recorrido histórico, nunca como reemplazo de la relación real con su elemento asociado. Traspasos, cuentas y facturación quedan en reserva de su ámbito; conservar sus valores no activa un circuito nuevo. No se fijan importes, precios, salarios, tasas o cálculos de rentabilidad en Tipo.

### 13.7. Comunicación, calendario y recordatorios

Los canales email, teléfono, WhatsApp, SMS, push, correo postal y presencial forman un repertorio único inicial de Canal. Se toma 511100 como anclaje inicial común; 130200 conserva correspondencia histórica por nombre/significado, sin crear otra copia. El catálogo no promete que todos estén implementados o habilitados. Las preferencias, Configuracion y cada destinatario aplican sus propias reglas.

| Rama inicial complementaria | Opciones y significado |
|---|---|
| clase-comunicacion | matrícula: información de participación; pagos: información económica; exámenes: convocatoria/evaluación; prácticas: organización/realización; actas: recorrido del expediente; títulos: condiciones o documentación; sistema: avisos de funcionamiento. Proceden de agrupadores 511000–511006 |
| evento-personalizado | otro evento descrito por la Empresa; reservado para planificaciones con contexto, desde 510002 |
| comunicacion-estado | pendiente: sin intento concluyente; programada: ejecución futura prevista; en curso: actuación iniciada; cancelada: actuación futura retirada; finalizada: recorrido concluido según su proceso |
| comunicacion-resultado | realizado: actuación acreditada en su alcance; no realizado: actuación no completada; indeterminado: no se puede concluir con la información conservada |
| origen-auditoria | usuario: actuación por cuenta identificada; automático: ejecución del sistema; programado: tarea planificada; integración: actuación de otro sistema; importación: incorporación desde fuente; sincronización: actualización coordinada; administración: actuación administrativa identificable |

Estado y Resultado se usan en el ámbito de NotificacionDestinatario cuando corresponda conforme al dominio; no se asignan por defecto ambos al crear toda Notificacion. Enviada, fallida o leída del histórico requieren evidencia y alcance interpretables: no se convierten automáticamente en estado global de todos los destinatarios. Leída es un hecho que necesita información suficiente, no garantía de recepción por escoger canal. Las etiquetas propuestas de Resultado no sustituyen los resultados concretos de cada proceso ni afirman equivalencia automática entre envío técnico y comunicación funcional.

Se desarrollan los cuatro resúmenes de recordatorios como repertorios iniciales, sin recuperar automáticamente V1: formación — aviso de caducidad de Acta, aviso de convocatoria de Examen, aviso de módulo aprobado; títulos — aviso de expedición y de caducidad; prácticas — aviso de práctica programada y de examen práctico; personales — cumpleaños, aniversario y recordatorio descrito. Cada nombre identifica una finalidad de aviso; no crea la Fecha, determina plazo, activa una regla automática ni autoriza envío. Cada uso debe tener hecho/contexto aplicable. Para recordatorios personales no pertinentes a la Empresa basta mantener la rama sin habilitar.

### 13.8. Seguridad, sistema y formatos

Rol y Permiso continúan como conceptos propios: las listas de roles, tipos de usuario por rol y rangos de permisos no se cargan en Tipo para conceder acceso. El Rol por defecto procede de Configuracion y se materializa mediante UsuarioRol según sus reglas. Los bloques temáticos de permisos pueden conservarse como navegación en reserva, sin permisos inventados desde rangos históricos.

Las situaciones descriptivas de cuenta o sesión son referencias iniciales para los mecanismos de acceso existentes; la validez del contexto autenticado y los cambios efectivos dependen del proceso. Los métodos de autenticación y niveles de log quedan preparados en reserva hasta disponer de capacidad responsable. Seleccionar una hoja no activa autenticación adicional, logging o bloqueo de cuentas.

Idiomas y formatos de presentación son opciones disponibles para lo que el producto soporte; el repertorio no obliga a implementar traducciones. Formatos de salida digitales y de papel pueden ofrecerse por actuación soportada. Los reportes de Actas, alumnos, Exámenes, economía o recursos —incluidos agrupadores 710001/710002/710100/710200— quedan en reserva de contenido; no se crea un CU general ni un exportador por cada formato. Los códigos alternativos de idiomas/métodos presentes solo en el árbol histórico se tratan como referencias a las fichas 012100/013200, sin crear duplicados por diferencia de código.

## 14. Configuracion y valores de partida

El combustible se limita al gasto efectivamente realizado que el Gestor decida registrar. Se utilizan los conceptos económicos y causantes existentes; no se controla consumo, cantidades físicas, repostajes, depósitos o precios unitarios. Configuracion puede habilitar el registro voluntario del gasto, sin imponerlo a toda Empresa.

### 14.1. Resolución por Empresa y uso

Se utiliza la única Configuracion asignada a la Empresa; si es específica y falta un valor aplicable, se resuelve desde la general conforme a DOM-003. Este documento define responsabilidades de configuración, no sus atributos ni estructura física.

| Decisión configurable | Propuesta inicial del catálogo |
|---|---|
| Funcionalidad utilizada | Se habilita para el contexto que la Empresa decida usar y que esté construido; ramas preparadas no implican todas las funcionalidades activas |
| Grupo/ramas de un uso | Grupos de §11 y clasificación de §12 como punto de entrada; posibilidad de cambiar anclaje y grupos superiores manteniendo significado |
| Opciones ofrecidas | Hojas del repertorio inicial contextual; reservas y conceptos propios fuera de selección operativa de Tipo |
| Agrupadores seleccionables | Inicialmente navegación; habilitación por uso cuando se necesite seleccionar un grupo y el proceso lo admita |
| Prioridad/orden de presentación | Orden documental; la Empresa puede reordenar sin convertirlo en regla de evaluación o privilegio |
| Valor por defecto | Solo propuesta si su significado corresponde al caso; no elegir automáticamente la primera hoja |
| Ampliaciones de Empresa | Nuevas opciones/agrupadores coherentes con la función, con alcance y procedencia identificables |
| Protección concreta | Referencias utilizadas, significado de hechos y obligaciones que resulten aplicables; sin congelar una familia completa |

### 14.2. Propuestas de valores por defecto

| Uso | Punto de partida propuesto |
|---|---|
| Idioma de presentación | Español, si está soportado, como propuesta inicial modificable; no altera idioma de fuentes o Documentos |
| Presentación de fecha | Formato día/mes/año y hora cuando el contexto lo requiera, modificable sin alterar valor temporal |
| Canal de comunicación | Ningún canal universal seleccionado solo por existir Email/Telefono; configuración y preferencias resuelven según capacidades/destino/obligaciones |
| Prioridad de comunicación | Normal como propuesta para comunicación ordinaria, si no existe regla específica; no garantiza plazo o entrega |
| Recurrencia de un evento nuevo | Único como propuesta cuando no se haya pedido repetición; no repetir hechos del dominio automáticamente |
| Roles, Permisos y acceso | Conservar Rol por defecto definido por Configuracion; no elegir una hoja de Tipo como privilegio inicial |
| Estados, Resultados y Fechas | El hecho/proceso determina el valor; no asignar aprobado, pagado, realizada, exento, caducado o una Fecha por mera provisión del catálogo |
| Recursos, características y contacto | Selección contextual; no inventar Centro, Instructor, Buque, contacto principal o equipamiento por defecto para completar una propuesta |
| Importes, tasas, horas y criterios evaluativos | No se suministran como valores Tipo universales; proceden de sus condiciones/configuración responsables |

Estas son propuestas funcionales iniciales del documento, no hechos persistidos ni Configuracion ya creada. La Empresa puede cambiarlas; si falta una condición esencial, el proceso responsable no fabrica un valor para simular completitud.

## 15. Modificación durante el desarrollo y después de crear la tabla

Crear la tabla Tipo no cierra ni congela este catálogo. Se podrá modificar durante todo el desarrollo y después de utilizarlo: añadir opciones, renombrar, cambiar códigos, reorganizar grupos, cambiar anclajes configurados y retirar disponibilidad. La tabla futura será una representación del catálogo, no su autoridad funcional.

| Momento o cambio | Tratamiento funcional |
|---|---|
| Propuesta aún no utilizada | Ajustar códigos/nombres/agrupación y actualizar este documento y referencias antes de usarla |
| Tabla creada sin referencias funcionales | Adaptar el catálogo manteniendo correspondencia documental; no se prescribe migración ni tecnología en esta fase |
| Tipo ya utilizado | Identificar alcance, usos/configuraciones afectados y equivalencia; conservar referencias y significado antes/después |
| Recodificación o movimiento | Código anterior y nuevo/grupo anterior y nuevo se mantienen trazables cuando sean necesarios; no deducir identidad desde prefijo |
| Retirada | Dejar de ofrecer para nuevas actuaciones sin borrar datos o reinterpretar los anteriores |
| Cambio de significado | No reutilizar silenciosamente una identidad utilizada para otra función; separar la nueva distinción o conservar equivalencia explícita según necesidad |
| Nueva hoja bajo una hoja utilizada | Reevaluar selección futura del uso; mantener lo que significaban las referencias anteriores |
| Nueva funcionalidad | Definir su comportamiento responsable y clasificaciones; una hoja por sí sola no la construye |
| Configuracion compartida o nodo común | Conocer Empresas/usos afectados; no presentar un cambio común como particularización aislada |

Cada cambio documental actualizará el catálogo y la trazabilidad que corresponda. Cuando afecte al significado de requisitos/reglas/procesos o al modelo, se revisarán esas fuentes; una corrección de nombre sin efecto semántico no exige reconstruir diagramas. Las operaciones efectivas seguirán autorización y controles de impacto; aquí no se ejecutan cambios en una base de datos inexistente ni se fijan scripts de migración.

## 16. Cobertura, fuentes y límites del catálogo inicial

Se mantienen las 116 decisiones de destino de §12: 88 clasificaciones iniciales contextuales, trece reservas, once referencias a conceptos propios y cuatro reutilizaciones o adaptaciones. Los repertorios adoptados están incorporados junto a sus usos; los perfiles específicos delimitan o desarrollan sus opciones. Los agrupadores sin tabla individual —canales/recordatorios, tipos de Notificacion, fechas de uso de Buque e informes— tienen tratamiento explícito. No se da por completo un rango de permisos sin nombres; su destino es fuera de Tipo, sin inventar facultades.

DOM-003 establece las responsabilidades de participantes, definiciones docentes, estructura de Examen, recursos, Fecha, comunicaciones, economía, Auditoria y seguridad. Las propuestas complementarias de §13 conservan su naturaleza inicial y no se atribuyen retrospectivamente a una norma que no las enumere.

No se certifican nombres oficiales vigentes, tasas, competencias, exigencias de equipamiento, escalas normativas, capacidades técnicas implementadas ni funcionalidades habilitadas de una Empresa concreta. Este catálogo inicial documental puede desarrollarse sin hacer pasar la evidencia histórica por una validación externa de actualidad. La fuente responsable de cada actuación determina esas condiciones cuando sean necesarias.

## 20. Usos de clasificación del perfil integral de Personas y Seguridad

**Definición del uso:** Tipo sigue único y jerárquico, sin profundidad/prefijos fijos. Estas fichas definen usos y repertorios iniciales del perfil; construir asociaciones no carga registros. Las referencias se resuelven por identidad del catálogo y contexto, no por parsear los códigos o seleccionar cualquier hoja.

| Uso | Elemento asociado | Cardinalidad del valor | Repertorio admitido del perfil inicial y condiciones |
|---|---|---|---|
| Restricción administrativa adicional de acceso | Usuario.situacion_acceso | 0..1 | pendiente o suspendido con significado procedente del proceso; ausencia no acredita autenticación. Las hojas históricas activo/inactivo no se copian como otro estado independiente de activo; bloqueado no duplica bloqueado_hasta |
| Clase de ámbito de asignación | UsuarioRol.tipo_ambito / PermisoRol.tipo_ambito | 1 | general, Empresa, Centro, Acta. Selección explícita; no default general. La entidad debe conservarse en su asociación correspondiente, bajo exclusión y coherencia |
| Origen inicial de asignación | UsuarioRol.origen / PermisoRol.origen | 1 | manual y automática del Rol por defecto como usos actuales; el segundo sólo en UsuarioRol bajo su actuación responsable. Otros procesos/automatismos/importaciones quedan en reserva hasta procedimiento definido |

Los anclajes de clase de ámbito y origen son los definidos en §22, con padres explícitos. Ámbitos iniciales: general, Empresa, Centro y Acta. Orígenes iniciales: manual y automática del Rol por defecto, este último sólo cuando corresponda al recorrido de UsuarioRol. La existencia de estas definiciones no acredita carga o ejecución.

Para el uso de situación de acceso se conserva la procedencia del repertorio 610001, limitando los valores seleccionables a la restricción adicional que corresponda; no se borran sus hojas históricas por adaptar un uso. La etiqueta pendiente no impone por sí sola verificación de email, aprobación o mecanismo de alta no confirmado. Suspensión exige la actuación y facultad responsables.

El Tipo de ámbito clasifica una responsabilidad de contexto y no sustituye Empresa, Centro o Acta. No se crean Roles/Permisos desde tipos, rangos o etiquetas. Otros ámbitos de PRC-016 §6.15 permanecen como ampliaciones futuras explícitas. Las Fechas mantienen un Tipo por hecho y multiplicidad histórica, sin convertirse en timestamps técnicos o en una clase TipoFecha.

## 21. Usos de Persona: documento identificativo y sexo registrado

Se activa en el perfil DC-001 el uso tipo_documento de Persona: DNI, NIE y Pasaporte como valores iniciales, ampliables mediante catálogo y reglas. Se activa el uso sexo registrado: Hombre y Mujer como valores iniciales, también ampliable para las necesidades documentales aplicables. Sexo deja de estar en reserva para este perfil; estado civil conserva su decisión independiente. Cada relación Persona–Tipo es [1], sin valor por defecto. Los anclajes/selección se resuelven mediante Configuracion efectiva y reglas vigentes, no por el prefijo o una lista fija en código.

El histórico de Atributos_Unificados.md relacionaba documento con 120000 y sexo con 110100; se conservan como antecedentes de correspondencia, no se imponen sus números como una jerarquía fija ni se declara una carga realizada. No se confunde Tipo documental con la evidencia Documento ni sexo registrado con autorizaciones o funciones personales. Ver DOM-003 §12.20 y DC-001 §26.4 para obligatoriedad, identidad alternativa y relaciones/FK.

## 22. Códigos iniciales estables para Personas y Seguridad

**Códigos del perfil:** fijar códigos completos y estables para los grupos y valores iniciales que necesita DC-001 y citarlos directamente en sus relaciones/propiedades. El catálogo puede crecer durante la construcción de clases y después. Esta sección completa los usos de §§20–21 y tiene prioridad sobre sus ejemplos o reservas anteriores para estos usos. No altera los 632 antecedentes históricos del repertorio de procedencia ni adopta automáticamente todas sus opciones.

Los códigos se conservan como texto, son únicos en el catálogo y no se reutilizan para otro significado. Su identidad de registro se mantiene por su clave interna; los dígitos no determinan el padre, nivel o admisión. Se pueden añadir valores y grupos sin recodificar los existentes. Una recodificación excepcional exige correspondencia e histórico, revisión de referencias/Configuracion y documentación; no se realiza silenciosamente ni por mover un nodo. La ampliación debe contrastar colisiones con el registro completo, incluidos códigos retirados o reservados con significado previo.

Los tres grupos de familia y diez grupos de uso son agrupadores **no seleccionables** en estos usos de valores finales. Todas las hojas de las tablas siguientes son valores iniciales admitidos, sujetos a sus condiciones y Configuracion efectiva; su disponibilidad no ejecuta actuaciones ni concede autorizaciones. No hay valor por defecto en las relaciones de DC-001. Los Tipos retirados de selección se conservan interpretables en referencias anteriores.

### 22.1. Familias y grupos iniciales con padre explícito

| Código | Padre inicial | Denominación | Función |
|---|---|---|---|
| 100 | sin padre | Personas y contacto | agrupador de familia |
| 220 | sin padre | Uso de recursos y temporalidad | agrupador de familia |
| 600 | sin padre | Acceso y referencias de seguridad | agrupador de familia |
| 120000 | 100 | Documentos aceptados para identificación | agrupador de uso |
| 110100 | 100 | Sexo registrado | agrupador de uso |
| 610001 | 600 | Situación adicional de acceso | agrupador de uso |
| 613000 | 600 | Clases de ámbito de asignación | agrupador de uso |
| 613100 | 600 | Orígenes de asignación | agrupador de uso |
| 222200 | 220 | Fechas personales | agrupador de uso |
| 222201 | 220 | Fechas de la ficha de Alumno | agrupador de uso |
| 222700 | 220 | Fechas de la ficha de Instructor | agrupador de uso |
| 222903 | 220 | Fechas funcionales de Usuario | agrupador de uso |
| 222902 | 220 | Fechas de asignaciones de seguridad | agrupador de uso |

Los padres se consignan expresamente conforme a la organización vigente de DOM-004 §10.2/§11; no se agregan niveles de relleno del árbol histórico. Un mismo grupo puede servir a varios usos con filtros distintos sin duplicar hojas.

### 22.2. Valores iniciales completos del alcance DC-001

#### 22.2.1. 120000 — Documentos aceptados para identificación

**Procedencia:** Histórico conservado. **Usos:** Persona.tipo_documento.

| Código | Padre inicial | Denominación | Significado y condiciones | Procedencia |
|---|---|---|---|---|
| 1200000001 | 120000 | DNI | Documento Nacional de Identidad; validación de formato y control correspondiente. | Histórico conservado |
| 1200000002 | 120000 | NIE | Número de Identificación de Extranjero; validación de formato y control correspondiente. | Histórico conservado |
| 1200000003 | 120000 | Pasaporte | Identificación mediante pasaporte; reglas según esquema y emisor cuando sean necesarios. | Histórico conservado |

#### 22.2.2. 110100 — Sexo registrado

**Procedencia:** Histórico conservado. **Usos:** Persona.sexo.

| Código | Padre inicial | Denominación | Significado y condiciones | Procedencia |
|---|---|---|---|---|
| 1101000001 | 110100 | Hombre | Valor registrado para el uso documental de sexo; alias histórico masculino. | Código/significado conservados; presentación adaptada |
| 1101000002 | 110100 | Mujer | Valor registrado para el uso documental de sexo; alias histórico femenino. | Código/significado conservados; presentación adaptada |

#### 22.2.3. 610001 — Situación adicional de acceso

**Procedencia:** Histórico adaptado sin duplicar activo o bloqueo temporal. **Usos:** Usuario.situacion_acceso.

| Código | Padre inicial | Denominación | Significado y condiciones | Procedencia |
|---|---|---|---|---|
| 6100010004 | 610001 | Pendiente | Restricción pendiente de la actuación indicada por el proceso; no impone por sí sola verificación de email. | Histórico conservado |
| 6100010005 | 610001 | Suspendido | Restricción administrativa de acceso que requiere actuación y facultad responsables. | Histórico conservado |

#### 22.2.4. 613000 — Clases de ámbito de asignación

**Procedencia:** Alta nueva; sin colisión en las fuentes contrastadas. **Usos:** UsuarioRol.tipo_ambito, PermisoRol.tipo_ambito.

| Código | Padre inicial | Denominación | Significado y condiciones | Procedencia |
|---|---|---|---|---|
| 6130000001 | 613000 | General | Ámbito general expresamente declarado y autorizado; no se infiere de referencias ausentes. | Nuevo |
| 6130000002 | 613000 | Empresa | La asignación queda delimitada por la Empresa referida. | Nuevo |
| 6130000003 | 613000 | Centro | La asignación queda delimitada por el Centro referido. | Nuevo |
| 6130000004 | 613000 | Acta | La asignación queda delimitada por el Acta referida. | Nuevo |

#### 22.2.5. 613100 — Orígenes de asignación

**Procedencia:** Alta nueva; sin colisión en las fuentes contrastadas. **Usos:** UsuarioRol.origen, PermisoRol.origen.

| Código | Padre inicial | Denominación | Significado y condiciones | Procedencia |
|---|---|---|---|---|
| 6131000001 | 613100 | Manual | Asignación constituida mediante actuación autorizada con Usuario asignador real identificado. | Nuevo |
| 6131000002 | 613100 | Automática del Rol por defecto | Asignación UsuarioRol por el procedimiento de alta y la Configuracion efectiva, con origen/solicitante trazables; no aplicable inicialmente a PermisoRol. | Nuevo |

#### 22.2.6. 222200 — Fechas personales

**Procedencia:** Histórico conservado con significado funcional. **Usos:** Persona.fechas_personales.

| Código | Padre inicial | Denominación | Significado y condiciones | Procedencia |
|---|---|---|---|---|
| 2222000001 | 222200 | Nacimiento | Hecho de nacimiento de Persona con precisión y validación exigibles al contexto. | Histórico conservado |
| 2222000002 | 222200 | Alta personal | Hecho funcional de alta personal cuando el proceso deba conservarlo; distinto de created_at. | Histórico precisado |
| 2222000003 | 222200 | Baja personal | Hecho funcional de baja de Persona, sin borrar identidad ni participaciones. | Histórico precisado |

#### 22.2.7. 222201 — Fechas de la ficha de Alumno

**Procedencia:** Alta nueva; distinta de 222300, fechas de AlumnoActa. **Usos:** Alumno.fechas_academicas.

| Código | Padre inicial | Denominación | Significado y condiciones | Procedencia |
|---|---|---|---|---|
| 2222010001 | 222201 | Constitución de la condición de Alumno | Hecho de constitución válida de la ficha académica; inicialmente procede de incorporación a AlumnoActa. | Nuevo |
| 2222010002 | 222201 | Baja de la condición de Alumno | Hecho funcional de desactivación de la ficha académica, independiente de Persona y de participaciones históricas. | Nuevo |
| 2222010003 | 222201 | Reactivación de la condición de Alumno | Hecho funcional de reactivación académica mediante actuación autorizada; no nueva identidad. | Nuevo |

#### 22.2.8. 222700 — Fechas de la ficha de Instructor

**Procedencia:** Histórico precisado y ampliado. **Usos:** Instructor.fechas_docentes.

| Código | Padre inicial | Denominación | Significado y condiciones | Procedencia |
|---|---|---|---|---|
| 2227000001 | 222700 | Alta de Instructor | Hecho funcional de constitución de la condición docente. | Histórico conservado |
| 2227000002 | 222700 | Baja de Instructor | Hecho funcional de desactivación docente, independiente de Persona y de intervenciones históricas. | Histórico conservado |
| 2227000007 | 222700 | Reactivación de Instructor | Hecho funcional de reactivación docente mediante actuación autorizada, sin nueva identidad. | Nuevo; 0003–0006 conservan su significado histórico |

#### 22.2.9. 222903 — Fechas funcionales de Usuario

**Procedencia:** Alta nueva; distinta de timestamps de acceso y de asignación. **Usos:** Usuario.fechas_acceso.

| Código | Padre inicial | Denominación | Significado y condiciones | Procedencia |
|---|---|---|---|---|
| 2229030001 | 222903 | Alta de Usuario | Hecho funcional de constitución de la identidad de acceso cuando deba conservarse; distinto de created_at. | Nuevo |
| 2229030002 | 222903 | Baja de Usuario | Hecho funcional de desactivación de la cuenta, distinto de bloqueo temporal o simple fallo de autenticación. | Nuevo |
| 2229030003 | 222903 | Reactivación de Usuario | Hecho funcional de recuperación autorizada de la disponibilidad de la misma cuenta. | Nuevo |

#### 22.2.10. 222902 — Fechas de asignaciones de seguridad

**Procedencia:** Código histórico conservado y descripción errónea precisada. **Usos:** UsuarioRol.fechas_asignacion, PermisoRol.fechas_asignacion.

| Código | Padre inicial | Denominación | Significado y condiciones | Procedencia |
|---|---|---|---|---|
| 2229020001 | 222902 | Constitución de la asignación | Hecho de asignación inicial; distinto del instante técnico de persistencia y del comienzo de vigencia. | Histórico asignacion precisado |
| 2229020002 | 222902 | Inicio de vigencia | Inicio funcional del periodo/condiciones de una versión de la asignación. | Nuevo |
| 2229020003 | 222902 | Fin de vigencia | Fin funcional del periodo/condiciones de una versión de la asignación. | Nuevo |
| 2229020004 | 222902 | Modificación de condiciones | Hecho funcional de modificación que conserva versión, actor y condiciones anteriores. | Nuevo |
| 2229020005 | 222902 | Baja de la asignación | Hecho funcional de desactivación autorizado, conservando la misma relación y la cobertura por defecto exigible. | Nuevo |
| 2229020006 | 222902 | Reactivación de la asignación | Hecho funcional de reactivación autorizado de la misma asignación, con condiciones y versión conservadas. | Nuevo |

### 22.3. Vinculación de cada relación y colección funcional

| Elemento / uso | Grupo Tipo inicial | Valores iniciales admitidos |
|---|---|---|
| Persona.tipo_documento | 120000 — Documentos aceptados para identificación | 1200000001 DNI; 1200000002 NIE; 1200000003 Pasaporte |
| Persona.sexo | 110100 — Sexo registrado | 1101000001 Hombre; 1101000002 Mujer |
| Usuario.situacion_acceso | 610001 — Situación adicional de acceso | 6100010004 Pendiente; 6100010005 Suspendido |
| UsuarioRol.tipo_ambito | 613000 — Clases de ámbito de asignación | 6130000001 General; 6130000002 Empresa; 6130000003 Centro; 6130000004 Acta |
| PermisoRol.tipo_ambito | 613000 — Clases de ámbito de asignación | 6130000001 General; 6130000002 Empresa; 6130000003 Centro; 6130000004 Acta |
| UsuarioRol.origen | 613100 — Orígenes de asignación | 6131000001 Manual; 6131000002 Automática del Rol por defecto |
| PermisoRol.origen | 613100 — Orígenes de asignación | 6131000001 Manual |
| Persona.fechas_personales | 222200 — Fechas personales | 2222000001 Nacimiento; 2222000002 Alta personal; 2222000003 Baja personal |
| Alumno.fechas_academicas | 222201 — Fechas de la ficha de Alumno | 2222010001 Constitución de la condición de Alumno; 2222010002 Baja de la condición de Alumno; 2222010003 Reactivación de la condición de Alumno |
| Instructor.fechas_docentes | 222700 — Fechas de la ficha de Instructor | 2227000001 Alta de Instructor; 2227000002 Baja de Instructor; 2227000007 Reactivación de Instructor |
| Usuario.fechas_acceso | 222903 — Fechas funcionales de Usuario | 2229030001 Alta de Usuario; 2229030002 Baja de Usuario; 2229030003 Reactivación de Usuario |
| UsuarioRol.fechas_asignacion | 222902 — Fechas de asignaciones de seguridad | 2229020001 Constitución de la asignación; 2229020002 Inicio de vigencia; 2229020003 Fin de vigencia; 2229020004 Modificación de condiciones; 2229020005 Baja de la asignación; 2229020006 Reactivación de la asignación |
| PermisoRol.fechas_asignacion | 222902 — Fechas de asignaciones de seguridad | 2229020001 Constitución de la asignación; 2229020002 Inicio de vigencia; 2229020003 Fin de vigencia; 2229020004 Modificación de condiciones; 2229020005 Baja de la asignación; 2229020006 Reactivación de la asignación |

Las seis colecciones de Fecha son consultas de los hechos asociados por el mecanismo polimórfico vigente. No se crean seis nuevas asociaciones físicas Persona/Alumno/Instructor/Usuario/asignación–Fecha ni se inventa una Fecha por cada hoja. Cada Fecha tiene un Tipo admitido para su uso y conserva propietario y contexto/versión correctos. Las Fechas heredadas de Persona no se mezclan con las propias de la condición académica/docente.

### 22.4. Correspondencias, exclusiones y crecimiento

- 1101000001/0002 mantienen la correspondencia masculino/femenino con la presentación inicial Hombre/Mujer. 1101000003 no_especificado queda conservado fuera de la selección inicial de Persona; no se asigna automáticamente como ausencia ni se reasigna a otro significado.
- En 120000, las opciones históricas 0004 CIF, 0005 NIF y 0006 otro no se ofrecen inicialmente como alternativas adicionales de Persona. No se borran ni se recodifican como nuevos documentos; su posible uso posterior exige delimitar significado y validación. Los Documentos de evidencia mantienen su clasificación/proceso propio.
- En 610001, 0001 activo/0002 inactivo no duplican activo y 0003 bloqueado no duplica bloqueado_hasta. Se conservan sus antecedentes fuera de esta selección de restricción adicional.
- 2222000004 ultima_actualizacion no se usa para duplicar updated_at. Los instantes técnicos de credenciales y persistencia no se convierten en Fechas funcionales.
- 2227000003/0004 (renovación/caducidad de certificación) y 0005/0006 (asignación/fin) conservan sus significados, fuera del uso de ficha general de Instructor de DC-001. Sus evidencias/participaciones se precisan en sus bloques responsables.
- 222300 y sus ocho opciones siguen referidas a AlumnoActa; no se trasladan a Alumno. La nueva rama 222201 distingue la condición académica de una matrícula concreta.
- 222902 conserva la correspondencia asignacion para 0001. Su descripción histórica de relaciones de Acta era un arrastre: aquí se precisa como asignaciones de seguridad, sin reinterpretar otros hechos existentes. Las demás hojas son adiciones explícitas.
- PermisoRol.origen sólo admite inicialmente 6131000001 Manual. 6131000002 se reserva al procedimiento de Rol por defecto de UsuarioRol, con actor/solicitante y Configuracion aplicados conservables. No significa que cualquier automatismo esté autorizado.

Añadir una opción exige código libre, padre, significado, usos que la admiten, disponibilidad y validaciones pertinentes. No basta con insertar un nodo para habilitar un algoritmo documental, un canal, un permiso o un proceso. Se conservan las reglas de selección de §10.5: pertenencia real a la rama efectiva, función de valor, disponibilidad y condiciones; no búsqueda por prefijo ni aceptación de todo descendiente sin contrato. La Configuracion efectiva puede particularizar la selección; esta tabla fija el arranque general y no reemplaza su ámbito o trazabilidad.

### 22.5. Registro en Visual Paradigm y realización posterior

El código de grupo y su denominación se incluyen en la Documentation de cada asociación directa con Tipo y en las propiedades derivadas de Fecha de DC-001. Los nombres de rol siguen siendo tipo_documento, sexo, situacion_acceso, tipo_ambito y origen; no se concatena el código al nombre de la propiedad. No se requieren notas separadas en el diagrama ni una Class por grupo, ni instancias/datos de catálogo dentro del diagrama de clases.

Los códigos son referencias funcionales de datos de Tipo solicitadas por el responsable, no códigos internos CU/DC o IDs de Visual Paradigm en la descripción. Al copiar el texto enriquecido se conservan junto al elemento conforme al patrón HTML vigente. El comentario canónico no depende de una nota visual. Si posteriormente se usa un metadato estructurado equivalente, deberá definirse y contrastarse su exportación sin duplicar autoridades.

Este documento define 44 nodos del alcance: tres familias, diez agrupadores de uso y 31 hojas. De las hojas, 13 conservan códigos históricos y 18 son nuevas. Se han contrastado las nuevas referencias numéricas con DOM-004 y los Markdown del histórico de migración V2 sin colisiones en esas fuentes. No se atribuye inspección de una base de datos inexistente o de fuentes no aportadas. Los otros grupos del catálogo general siguen su tratamiento en §§10–15; esta sección cierra todos los usos de Tipo de DC-001, no declara desarrollados los bloques de clases posteriores.

### 22.6. Revisión documental compatible 1.4 — 2026-10-30

## 23. Tipos de valor y parámetros iniciales de Organización y Configuracion

**Confirmación del responsable,:** no se necesita un Centro principal estable propio de Empresa y no se necesita un aforo general de Centro. La ubicación se adecua en cada actuación al número de alumnos y a las instalaciones disponibles. Se excluyen los atributos históricos es_principal y capacidad de Centro; no se trasladan automáticamente a otra clase o a un nuevo catálogo. No se añade una asociación Empresa–Centro principal. Las funciones de Centro principal previsto por Configuracion/Plantilla y principal efectivo de cada Acta conservan su significado y sus fuentes; no se mezclan con una sede principal de Empresa.

### 23.1. Uso de Centro

Centro.tipo_centro selecciona un valor principal de 311000 — Modalidades de centro, familia 310:3110000001 Propio,3110000002 Colaborador,3110000003 Externo,3110000004 Temporal,3110000005 Administrativo y3110000006 Operativo. Código/denominación no prueban propiedad jurídica, disponibilidad, aforo o función en un Acta. Sin valor por defecto; agrupadores no seleccionables como valor por mera pertenencia.

### 23.2. Clases de valor configurable

Se activa 011400, agrupador de la familia 010, como anclaje de ParametroConfiguracion.tipo_valor. Códigos estables del perfil inicial:

| Código Tipo | Clase de valor | Representación exclusiva | Procedencia |
|---|---|---|---|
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

Padre explícito011400 para las diez hojas. Se preservan 0114000002 numero,0004 fecha y 0005 json como antecedentes de significado agregado/estructurado, fuera de la selección inicial de estas representaciones excluyentes. Ocho hojas nuevas contrastadas sin colisión con las fuentes disponibles; no se recodifican otras ramas. Son datos de metadatos, no tipos UML/SQL o mecanismos ejecutados por etiqueta. El campo editable se define por parámetro y no otorga permisos.

### 23.3. Definiciones y anclajes de parámetros iniciales

| Clave de parámetro | Tipo de valor | Obligatorio general | Anclaje Tipo si procede | Propuesta inicial del contenido |
|---|---|---|---|---|
| seguridad.rol_por_defecto | 0114000006 | true | no procede | referencia real por establecer, sin ID ficticio |
| organizacion.centro_principal_previsto | 0114000007 | false | no procede | referencia real por establecer, sin ID ficticio |
| docencia.instructor_principal | 0114000008 | false | no procede | referencia real por establecer, sin ID ficticio |
| presentacion.idioma | 0114000009 | false | 012100 | 0112100001 |
| presentacion.formato_fecha | 0114000009 | false | 011220 | 0112200001 |
| comunicacion.prioridad_por_defecto | 0114000009 | false | 511200 | 5112000002 |
| calendario.recurrencia_por_defecto | 0114000009 | false | 510100 | 5101000001 |

Las siete claves son referencias de ParametroConfiguracion, no códigos de Tipo. Sus condiciones están en DC-002 §14.3: editable/admite_especifica/activo=true para sus registros iniciales, obligatorio_en_general según la tabla. Las referencias reales no tienen IDs ficticios y las cuatro propuestas Tipo sólo se adoptan si el uso/capacidad está soportado. No se fija una asignación de Rol, participación de Centro/Instructor o habilitación de módulo por registrar una clave.

Los anclajes de referenciaTipo son 012100,011220,511200 y510100, con sus padres/opciones de §12. Hojas de idioma 0112100001..0006 conservan padre 012100; no se interpreta el prefijo como jerarquía. Formato de fecha admite 0001/0002/0003 de 011220, no hora 0004/0005; idioma/prioridad/recurrencia respetan soporte y condiciones. CU-052 puede particularizar selección efectiva por uso/perfil sin que CU-077/078 absorban su mantenimiento.

### 23.4. Estado y evolución

## 24. Usos y operadores del perfil estructural de selección

Se adopta como diseño estructural inicial la separación de seis registros: ProcedenciaTipo, PoliticaTipo, ReglaPoliticaTipo, UsoTipo, SeleccionTipoConfiguracion y ReglaSeleccionTipo, detallada en DC-031 0.1. Identifican evidencias, límites reutilizables, reglas de operación y contenido contextual con identidad/relaciones propias; no se crean clases por niveles, grupos, función agrupador/valor o cada condición. Tipo sigue siendo el único nodo del árbol, con sus nueve atributos y padre opcional; Configuracion conserva su asignación compartible. La extensión no modifica los cierres de DC-001/DC-002/DC-016 ni acredita la construcción nueva.

Propietario estructural: Clases::Transversales::ConfiguracionTipo, distinto del núcleo Clasificacion y de Organizacion. No se trasladan las clases de referencia. Política explícita de nodo/uso y permiso efectivo son condiciones distintas; la ausencia no habilita mantenimiento. La procedencia empresarial no crea catálogo privado. Función, inclusión, disponibilidad local, prioridad y propuesta pertenecen al uso/perfil, no a una bandera global de Tipo.

Contenido propio válido prevalece por propiedad sobre general; ausencia admite fallback y false/0 informados no son ausencia. La general no tiene una superior. Se combinan reglas por la misma clave (Tipo, alcance) antes de aplicar especificidad desde antecesores al nodo dentro del anclaje. Son decisiones de diseño controladas por el contrato responsable, no modificación implícita de los CU. Una excepción concreta no desaparece por una regla específica más amplia. Datos esenciales inválidos o indeterminados impiden afirmar una selección válida.

Un UsoTipo puede vincular parámetros RefTipo; general del uso y grupo_valores_tipo deben coincidir funcionalmente. La particularización válida resuelve la entrada efectiva sin reescribir el parámetro o crear dos autoridades editables. Se registra la condición antes de ofrecer valores; para otros tipos de contenido el vínculo queda ausente. No se crea Configuracion efectiva como entidad ni se serializan reglas en un valor ordinario.

CU-052 mantiene selección específica; políticas y selección general no reciben mantenimiento libre por esta estructura. Definición inicial y futuros cambios requieren fuente responsable suficiente antes de implementar escrituras. Las reservas de código e históricos técnicos deben realizarse antes de ejecutar movimientos, recodificaciones o aplicación de selecciones a hechos; Auditoria no los sustituye. No clases construidas, base, carga o código acreditados.

### 24.1. Correspondencia inicial de usos

| Clave estable de UsoTipo | Elemento asociado | Anclaje general inicial | Opciones/condiciones |
|---|---|---|---|
| persona.tipo_documento | Persona.tipo_documento | 120000 — Documentos aceptados para identificación | 1200000001 DNI; 1200000002 NIE; 1200000003 Pasaporte |
| persona.sexo | Persona.sexo | 110100 — Sexo registrado | 1101000001 Hombre; 1101000002 Mujer |
| usuario.situacion_acceso | Usuario.situacion_acceso | 610001 — Situación adicional de acceso | 6100010004 Pendiente; 6100010005 Suspendido |
| usuario_rol.tipo_ambito | UsuarioRol.tipo_ambito | 613000 — Clases de ámbito de asignación | 6130000001 General; 6130000002 Empresa; 6130000003 Centro; 6130000004 Acta |
| permiso_rol.tipo_ambito | PermisoRol.tipo_ambito | 613000 — Clases de ámbito de asignación | 6130000001 General; 6130000002 Empresa; 6130000003 Centro; 6130000004 Acta |
| usuario_rol.origen | UsuarioRol.origen | 613100 — Orígenes de asignación | 6131000001 Manual; 6131000002 Automática del Rol por defecto |
| permiso_rol.origen | PermisoRol.origen | 613100 — Orígenes de asignación | 6131000001 Manual |
| persona.fechas_personales | Persona.fechas_personales | 222200 — Fechas personales | 2222000001 Nacimiento; 2222000002 Alta personal; 2222000003 Baja personal |
| alumno.fechas_academicas | Alumno.fechas_academicas | 222201 — Fechas de la ficha de Alumno | 2222010001 Constitución de la condición de Alumno; 2222010002 Baja de la condición de Alumno; 2222010003 Reactivación de la condición de Alumno |
| instructor.fechas_docentes | Instructor.fechas_docentes | 222700 — Fechas de la ficha de Instructor | 2227000001 Alta de Instructor; 2227000002 Baja de Instructor; 2227000007 Reactivación de Instructor |
| usuario.fechas_acceso | Usuario.fechas_acceso | 222903 — Fechas funcionales de Usuario | 2229030001 Alta de Usuario; 2229030002 Baja de Usuario; 2229030003 Reactivación de Usuario |
| usuario_rol.fechas_asignacion | UsuarioRol.fechas_asignacion | 222902 — Fechas de asignaciones de seguridad | 2229020001 Constitución de la asignación; 2229020002 Inicio de vigencia; 2229020003 Fin de vigencia; 2229020004 Modificación de condiciones; 2229020005 Baja de la asignación; 2229020006 Reactivación de la asignación |
| permiso_rol.fechas_asignacion | PermisoRol.fechas_asignacion | 222902 — Fechas de asignaciones de seguridad | 2229020001 Constitución de la asignación; 2229020002 Inicio de vigencia; 2229020003 Fin de vigencia; 2229020004 Modificación de condiciones; 2229020005 Baja de la asignación; 2229020006 Reactivación de la asignación |
| centro.tipo_centro | Centro.tipo_centro | 311000 — Modalidades de centro | 3110000001–0006, con significado y condiciones de DOM-004 §23.1 |
| parametro_configuracion.tipo_valor | ParametroConfiguracion.tipo_valor | 011400 — Clases de valor configurable | Las diez clases de DOM-004 §23.2; no numero/fecha/json agregados históricos |
| parametro.presentacion.idioma.valor_tipo | ValorConfiguracion.valor_tipo para presentacion.idioma | 012100 — Idiomas | Según DOM-004 §23.3 y el contrato del parámetro; sin referencias ficticias |
| parametro.presentacion.formato_fecha.valor_tipo | ValorConfiguracion.valor_tipo para presentacion.formato_fecha | 011220 — Formatos de fecha | Según DOM-004 §23.3 y el contrato del parámetro; sin referencias ficticias |
| parametro.comunicacion.prioridad_por_defecto.valor_tipo | ValorConfiguracion.valor_tipo para comunicacion.prioridad_por_defecto | 511200 — Prioridad | Según DOM-004 §23.3 y el contrato del parámetro; sin referencias ficticias |
| parametro.calendario.recurrencia_por_defecto.valor_tipo | ValorConfiguracion.valor_tipo para calendario.recurrencia_por_defecto | 510100 — Recurrencia | Según DOM-004 §23.3 y el contrato del parámetro; sin referencias ficticias |

### 24.2. Operadores de control y conservación del catálogo

Los siete campos de vocabulario de DC-031 se representan inicialmente como String controlados, no como códigos Tipo o listas funcionales que se amplían sin implementación. Las 19 claves de uso se distinguen de los nodos/grupos existentes. No nuevos códigos, cambio de padres, recodificación o carga por esta revisión. El mecanismo mantiene incorporación de hojas legítimas por datos, con declaración de función, disponibilidad y contrato, sin programar cada opción. Lista explícita no incluye hojas por mera creación; cambiar sus inclusiones generales exige valorar perfiles dependientes.

**Condiciones del catálogo:** correspondencias, códigos existentes, función contextual, política/autorización, anclaje general/efectivo y límites de mantenimiento comprobados. Catálogo Consolidado preservado; datos nuevos y modelo DC-031 sin materializar.

## 25. Catálogo y usos del contacto detallado

**Definición del uso:** Se recuperan los códigos existentes de contacto, sin recodificar opciones o deducir pertenencia por longitud/prefijo. La Empresa puede ampliar/reorganizar opciones conforme a sus contratos y al mecanismo de DC-031. La clasificación funcional principal es obligatoria por instancia; tipo_via es adicional, opcional y de función diferente. No se cargan nodos, permisos o selecciones al documentarlos.

### 25.1. Agrupación y opciones iniciales

| Código de grupo | Padre inicial | Función |
|---|---|---|
| 130000 | 100 — Personas y contacto | Clasificación funcional de Email |
| 130100 | 100 — Personas y contacto | Clasificación funcional de Telefono |
| 140000 | 100 — Personas y contacto | Clasificación funcional de Direccion |
| 140100 | 100 — Personas y contacto | Denominación de vía, función interna opcional de Direccion |

Los cuatro grupos se sitúan en la organización inicial de Personas y contacto; no se crea un nivel obligatorio ni se cambia el significado de los códigos. Padre explícito para el catálogo inicial de estos usos, con estructura ampliable.

| Código | Padre | Denominación inicial | Significado y límite |
|---|---|---|---|
| 1300000001 | 130000 | Principal | Categoría declarada de referencia; no destino efectivo por defecto. |
| 1300000002 | 130000 | Personal | Correo para el ámbito personal admitido. |
| 1300000003 | 130000 | Profesional | Correo profesional o corporativo. |
| 1300000004 | 130000 | Académico | Correo para función académica. |
| 1300000005 | 130000 | Notificaciones | Categoría de avisos; no autorización automática de envío. |
| 1300000006 | 130000 | Facturación | Correo para comunicaciones económicas admitidas. |
| 1301000001 | 130100 | Principal | Categoría declarada de referencia; no preferencia automática. |
| 1301000002 | 130100 | Móvil | Categoría descriptiva; no prueba capacidades de canal. |
| 1301000003 | 130100 | Fijo | Categoría descriptiva del destino. |
| 1301000004 | 130100 | Oficina | Contacto profesional o de oficina. |
| 1301000005 | 130100 | Emergencia | Uso de emergencia sujeto a reglas y facultades. |
| 1301000006 | 130100 | Fax | Destino de fax cuando se conserve; no capacidad habilitada por la etiqueta. |
| 1400000001 | 140000 | Principal | Categoría de dirección de referencia; no unicidad o residencia probada. |
| 1400000002 | 140000 | Fiscal | Dirección fiscal o administrativa. |
| 1400000003 | 140000 | Comercial | Dirección comercial. |
| 1400000004 | 140000 | Envío | Destino postal para usos admitidos. |
| 1400000005 | 140000 | Residencia | Dirección declarada de residencia, sin acreditación automática. |
| 1400000006 | 140000 | Centro de formación | Localización de un centro de formación. |
| 1400000007 | 140000 | Puerto de amarre | Localización vinculada al amarre cuando sea admisible. |
| 1401000001 | 140100 | Calle | Denominación de vía cuando sea conocida y aplicable. |
| 1401000002 | 140100 | Avenida | Denominación de vía cuando sea conocida y aplicable. |
| 1401000003 | 140100 | Plaza | Denominación de vía cuando sea conocida y aplicable. |
| 1401000004 | 140100 | Carretera | Denominación de vía cuando sea conocida y aplicable. |
| 1401000005 | 140100 | Camino | Denominación de vía cuando sea conocida y aplicable. |
| 1401000006 | 140100 | Paseo | Denominación de vía cuando sea conocida y aplicable. |
| 1401000007 | 140100 | Travesía | Denominación de vía cuando sea conocida y aplicable. |
| 1401000008 | 140100 | Urbanización | Denominación de vía cuando sea conocida y aplicable. |

Las 27 hojas conservan los códigos y significados recuperados del histórico; las precisiones actuales evitan convertir categorías en permisos, pruebas o preferencias. Los repertorios de partida de §12 se distinguen de su selección efectiva por uso. Una categoría descriptiva debe ser suficiente para la función del contexto; no crear combinaciones de etiquetas o dimensiones adicionales automáticamente.

### 25.2. Cuatro usos de Tipo

| Clave de uso | Propiedad | Grupo inicial | Multiplicidad del valor |
|---|---|---|---|
| direccion.tipo_direccion | Direccion.tipo_direccion | 140000 | 1 |
| direccion.tipo_via | Direccion.tipo_via | 140100 | 0..1 |
| email.tipo_email | Email.tipo_email | 130000 | 1 |
| telefono.tipo_telefono | Telefono.tipo_telefono | 130100 | 1 |

Estas cuatro correspondencias amplían el registro de usos de §24, cuyos 19 usos documentaban los perfiles ya cerrados de DC-001/DC-002. No cambian las clases/atributos de DC-031 ni acreditan cuatro registros cargados o selección general mantenida. La función de cada uso, política suficiente y elementos admitidos se resolverán antes de escrituras; no fabricar permisos o una selección permisiva por existir el grupo.

En las asociaciones del modelo, el código del grupo y valores iniciales se incluye en Documentation junto al elemento. No se concatena al nombre del rol, crea Class por grupo o añade una nota separada por código. Cada uso conserva su admisión contextual/Configuracion y las limitaciones del contrato. No seleccionar por prefijo o nivel fijo.

### 25.3. Datos directos y límites de catálogo

Via, número, componentes postales, país conocido, correo y número/extensión telefónicos son datos directos en el perfil de detalle. No se inventan catálogos territoriales, verificación, consentimiento o Estado universal para completarlos. Una futura codificación territorial requiere catálogo y migración expresos.

No se recuperan automáticamente las banderas históricas es_principal, verificado y permite_notificaciones: CU-058/CU-082 separan principal/preferencia, verificación externa y comunicación del mantenimiento del contacto. La etiqueta principal no elige destino ni impone exclusividad. Las preferencias y capacidades se gobiernan por sus fuentes responsables; no hay canal habilitado por omitir una bandera.

Las categorías de los medios conservan sus códigos y significados. Tipo de vía es opcional conforme a la definición de Direccion; sus cuatro usos no equivalen a cuatro nuevos propietarios o mecanismos de contacto.

**Ayuda postal de España:** el responsable indica consulta del código antes de población/provincia, con propuesta editable. Los resultados postales son datos de localización, no nuevos nodos Tipo o capacidades de permiso. Se mantienen los cuatro usos y 27 hojas de este apartado; proveedor, correspondencia exacta y estados de consulta pertenecen a DC-025 §13.6 y a implementación. No cambian categorías, padres o códigos por la ayuda.

## 26. Catálogo y usos del perfil de Titulaciones y normativa

**Definición del uso:** Las denominaciones de 211100/211101 conservan su destino de concepto propio: no se usa una hoja de esos grupos como identidad de Titulo. Se mantiene la evidencia histórica, incluidos sus códigos contradictorios 211000/211100 para tipo/nivel; no se corrige el original para aparentar correspondencia. Naturaleza distingue título/licencia y nivel descriptivo utiliza el grupo 211110 ya existente.

### 26.1. Catálogo inicial de naturaleza y Fechas

| Código de grupo | Padre | Denominación | Procedencia |
|---|---|---|---|
| 211120 | 210 | Naturaleza de la entrada académica | Nuevo para distinguir naturaleza, no denominaciones concretas |
| 211110 | 210 | Niveles disponibles | Reutilizado; descripción sin efectos de habilitación |
| 222100 | 220 | Fechas del ciclo de vida del título | Reutilizado; dos adiciones para aplicación de la definición |
| 222904 | 220 | Fechas de Normativa | Nuevo para el elemento asociado Normativa |

| Código | Padre | Denominación inicial | Alcance |
|---|---|---|---|
| 2111200001 | 211120 | Título | Naturaleza de la entrada, no titulación obtenida por una Persona |
| 2111200002 | 211120 | Licencia | Naturaleza diferenciada; no se convierte en Título por el nombre técnico de la clase |
| 2221000005 | 222100 | Inicio de aplicación de la definición | Hecho de aplicación de una versión/alcance del catálogo, no expedición individual |
| 2221000006 | 222100 | Fin de aplicación de la definición | Fin de esa versión/alcance, no caducidad de una titulación individual |
| 2229040001 | 222904 | Publicación | Fecha de publicación de la disposición o redacción con contexto conocido |
| 2229040002 | 222904 | Inicio de vigencia | Inicio temporal según alcance; no aplicabilidad automática de todos los artículos |
| 2229040003 | 222904 | Fin de vigencia | Fin temporal según alcance; no borrar las aplicaciones históricas |

Los siete valores y dos grupos nuevos no colisionan con códigos encontrados en el catálogo y las fichas históricas contrastadas. Se documentan como adiciones iniciales, no recuperaciones de hojas que no existían. No valores por defecto de naturaleza, nivel o Fecha. Nivel mantiene 2111100001 Básico, 0002 Intermedio, 0003 Avanzado, 0004 Profesional y 0005 Especializado; la categoría Profesional no acredita un título profesional.

Se preservan 2221000001 real_decreto y 0002–0004 expedición/caducidad/renovación como antecedentes con su significado, sin asignarlos indiscriminadamente a la definición general. Para DC-005.fechas_definicion se admiten sólo 0005/0006. La publicación de la norma se conserva sobre Normativa mediante su grupo, evitando fabricar otra Fecha de decreto en Titulo. Expedición individual/documento y obtención no se trasladan a la clase de catálogo.

### 26.2. Usos que se incorporan al registro documental

| Clave | Propiedad o función | Grupo inicial | Valor |
|---|---|---|---|
| titulo.naturaleza | Titulo.naturaleza | 211120 | Exactamente uno |
| titulo.nivel_descriptivo | Titulo.nivel_descriptivo | 211110 | Cero o uno |
| titulo.fechas_definicion | Clasificación de las Fechas de la definición | 222100, sólo 0005/0006 | Cada Fecha tiene un Tipo |
| normativa.fechas_normativas | Clasificación de las Fechas de Normativa | 222904 | Cada Fecha tiene un Tipo |
| enlace.normativa.tipo_enlace | Clasificación de fuente de los Enlaces asociados a Normativa | 230600 | Cada Enlace tiene un Tipo según su contrato |

Estos cinco usos amplían los 19 de §24 y cuatro de §25; el registro documental pasa a 28 correspondencias. No cambia por ello el modelo de clases de DC-031 ni se acredita carga de registros UsoTipo, permisos, políticas o selección general. La función, anclaje, condiciones y autorización suficientes se resolverán antes de escrituras. No libre habilitación por crear una hoja, clasificarla o documentar una clave.

Para los Enlaces de Normativa se reutilizan las cinco opciones iniciales de referencia del repertorio de procedencia.6.6: 2306000001 BOE, 0002 Resolución oficial, 0003 Página oficial de Marina Mercante, 0004 Boletín autonómico y 0005 Comunicación oficial de entidad competente. Son clasificaciones de fuente en ese contexto, no prueba de autenticidad ni sustituto del Enlace o de la disposición. No se crean enlaces por hoja ni se afirma que un portal informativo determine por sí solo exigencias legales.

Los códigos de grupo/opciones se incluyen en Documentation de asociaciones y colecciones derivadas, sin concatenerlos a los roles o crear notas/Clases por código. Toda Fecha conserva su propietario, precisión y contexto/versión; las restricciones por uso no se deducen de nivel o prefijo. No se exige una Fecha de cada Tipo.

### 26.3. Procedencia y revisión del alcance

IFNT-FAVM §7.1 exige preparar el catálogo regulado completo desde fuentes de autoridad, distinguiendo naturaleza y condiciones; no impone esta estructura de clases. DC-005 adopta explícitamente el perfil de entrada técnica Titulo con naturaleza clasificada y las referencias a Normativa. Las atribuciones, precios y requisitos reales no se crean por las nuevas etiquetas; programas/condiciones conservan sus clases responsables.

**Condiciones del catálogo:** códigos/adiciones, padres, cinco correspondencias y no duplicación de identidades o Fechas revisados; contraste histórico y fuentes vigentes separados de una revisión legal de actualidad. Sin datos ejecutados o catálogo oficial declarado completo. DOM-003 1.18 coordinado;

## 27. Usos iniciales de definición teórica — DC-006

**Definición del uso:** Concreción de tres usos documentales para DC-006, sin datos o políticas cargados. Grupos/códigos nuevos contrastados sin colisión en el catálogo y los Markdown históricos recuperados. No se deducen jerarquía o profundidad de su forma numérica. La Empresa puede ampliar valores conforme al mecanismo de selección; una etiqueta nueva no demuestra oficialidad, capacidad implementada o una nueva obligación.

### 27.1. Grupos y valores iniciales

| Código | Padre explícito | Nombre | Función |
|---|---|---|---|
| 211600 | 210 | Función del nodo de contenido teórico | Agrupador de uso |
| 2116000001 | 211600 | Bloque | Función estructural, sin nivel fijo |
| 2116000002 | 211600 | Unidad | Función estructural, sin nivel fijo |
| 2116000003 | 211600 | Tema | Función estructural, sin nivel fijo |
| 2116000004 | 211600 | Apartado | Función estructural, sin nivel fijo |
| 2116000005 | 211600 | Otra función | Función identificada distinta de las anteriores, no ausencia de información |
| 211610 | 210 | Naturaleza del contenido teórico | Agrupador de uso |
| 2116100001 | 211610 | Contenido oficial | Respaldo identificable de autoridad exigible; la etiqueta no lo acredita |
| 2116100002 | 211610 | Organización docente | Organización de la enseñanza diferenciada de obligación oficial |
| 2116100003 | 211610 | Preparación adicional | Contenido adicional identificado como tal, sin modificar obligaciones oficiales |
| 2116100004 | 211610 | Agrupación mixta | Nodo sólo organizador de componentes diferenciados, nunca contenido indivisible incierto |
| 222905 | 220 | Fechas de definición del programa teórico | Agrupador de uso |
| 2229050001 | 222905 | Inicio de aplicación de la definición | Hecho temporal ligado a contexto o versión suficiente |
| 2229050002 | 222905 | Fin de aplicación de la definición | Fin del mismo contexto, sin emparejar versiones distintas |

Tres grupos y once valores nuevos. No crear clases por nivel, programa de Examen por coincidencia de etiquetas o un estado de publicación por activo. La clasificación de naturaleza no concede facultad de modificar contenido oficial y no se hereda desde un padre. La modalidad de agrupación mixta exige componentes distinguibles, no una selección por defecto para incertidumbre.

### 27.2. Correspondencias de uso

| Clave documental UsoTipo | Elemento / uso | Grupo inicial | Selección y ausencia |
|---|---|---|---|
| contenido_teorico.funcion_nodo | Rol funcion_nodo hacia Tipo | 211600 | 0..1; ausencia permitida sin forzar jerarquía |
| contenido_teorico.naturaleza_contenido | Rol naturaleza_contenido hacia Tipo | 211610 | Exactamente 1; sin opción por defecto ni inferencia por posición |
| programa_teorico.fechas_definicion | Tipo de cada Fecha del programa | 222905 | Cada Fecha tiene un Tipo; colección 0..*, no una fecha obligatoria de cada opción |

Tres claves nuevas amplían las 28 de §§24–26 a **31 correspondencias documentales**. No son altas realizadas de UsoTipo, SeleccionTipoConfiguracion, permisos, reglas o políticas. La falta de configuración/autorización esencial no permite usar una selección arbitraria. Grupo no es valor; no se selecciona un agrupador vacío. Los códigos pueden figurar en Documentation de asociación/colección sin formar parte del nombre de rol.

### 27.3. Contexto y conservación

Las decisiones de Empresa se identifican dentro del programa y no se presentan como fuente oficial. Para afirmar oficialidad se exige respaldo, referencia y versión/contexto suficientes; Normativa relacionada no prueba aplicabilidad. El cambio de clasificación, padre, orden o fuente conserva interpretación del estado usado por actividades anteriores mediante el mecanismo que se deberá construir/verificar antes de escrituras. No se reinterpreta el histórico con el catálogo actual. Valores temporales se conservan por Fecha, no mediante columnas duplicadas o UK universal por Tipo.

## 28. Usos iniciales de definición y exigencia de prácticas — DC-008

**Definición del uso:** Se concretan seis correspondencias documentales de DC-008. Reutiliza 211300 y 211310 de §12.4; añade cuatro grupos y quince valores para función/naturaleza de contenido y Fechas. Códigos nuevos sin colisión en catálogo y Markdown históricos recuperados; no se deduce nivel o parentesco por dígitos. No datos, permisos, políticas o selecciones cargados.

### 28.1. Reutilización y discrepancias históricas

Practica.tipo_practica utiliza 211300 y sus siete valores: 2113000001 radio, 0002 motor, 0003 vela, 0004 navegacion, 0005 seguridad, 0006 maniobra y 0007 carta, con el prefijo 211300 completo en cada código. No sustituye la identidad de Practica por una hoja. TituloPractica.modalidad utiliza 211310 y sus seis valores: 2113100001 presencial, 0002 semipresencial, 0003 intensiva, 0004 ordinaria, 0005 complementaria y 0006 recuperacion, con prefijo 211310 completo.

Las fichas históricas discrepan: Atributos_Unificados emplea 211300 para PracticaTipo, pero Relaciones/Documentacion/Metodos usan 213000; para modalidad aparece 213100. Se conserva esa evidencia y se adopta el catálogo vigente 211300/211310, sin nivel 5 universal. Modalidad mezcla dimensiones históricas; sólo se selecciona la opción pertinente y admisible, sin afirmar que una sola etiqueta describa todas las condiciones o admitir combinaciones no justificadas. Ausencia de modalidad no elige una por defecto. Valores pueden ampliarse conforme al mecanismo contextual, sin alterar identidades históricas o crear capacidades por etiqueta.

### 28.2. Nuevos grupos y valores

| Código | Padre explícito | Nombre | Función |
|---|---|---|---|
| 211620 | 210 | Función del nodo de contenido de práctica | Agrupador de uso |
| 2116200001 | 211620 | Bloque | Función, sin nivel o profundidad fijos |
| 2116200002 | 211620 | Ámbito | Función, sin nivel o profundidad fijos |
| 2116200003 | 211620 | Contenido | Función, sin nivel o profundidad fijos |
| 2116200004 | 211620 | Objetivo | Función, sin nivel o profundidad fijos |
| 2116200005 | 211620 | Ejercicio | Función, sin nivel o profundidad fijos |
| 2116200006 | 211620 | Actuación | Función, sin nivel o profundidad fijos |
| 2116200007 | 211620 | Otra función | Función, sin nivel o profundidad fijos |
| 211630 | 210 | Naturaleza del contenido de práctica | Agrupador de uso |
| 2116300001 | 211630 | Contenido oficial | Naturaleza que exige respaldo contextual; no prueba de oficialidad |
| 2116300002 | 211630 | Organización de la actividad | Naturaleza que exige respaldo contextual; no prueba de oficialidad |
| 2116300003 | 211630 | Preparación adicional | Naturaleza que exige respaldo contextual; no prueba de oficialidad |
| 2116300004 | 211630 | Agrupación mixta | Naturaleza que exige respaldo contextual; no prueba de oficialidad |
| 222906 | 220 | Fechas de exigencia de práctica | Agrupador de uso |
| 2229060001 | 222906 | Inicio de aplicación de la exigencia | Hecho temporal con fuente, precisión y contexto/versión suficientes |
| 2229060002 | 222906 | Fin de aplicación de la exigencia | Hecho temporal con fuente, precisión y contexto/versión suficientes |
| 222907 | 220 | Fechas de definición del programa de práctica | Agrupador de uso |
| 2229070001 | 222907 | Inicio de aplicación de la definición | Hecho temporal con fuente, precisión y contexto/versión suficientes |
| 2229070002 | 222907 | Fin de aplicación de la definición | Hecho temporal con fuente, precisión y contexto/versión suficientes |

Función de nodo no equivale a ContenidoTeorico o a unidad evaluable. Naturaleza Oficial requiere fuente suficiente; Organización/Preparación adicional no cambian obligaciones oficiales. Agrupación mixta sólo para un nodo organizador con componentes diferenciados, no una salida por defecto para incertidumbre. No herencia de oficialidad por el padre ni una clase por valor. Las Fechas distinguen exigencia y composición; no son horarios o hechos de realización.

### 28.3. Correspondencias documentales

| Clave documental UsoTipo | Elemento / uso | Grupo inicial | Selección y ausencia |
|---|---|---|---|
| practica.tipo_practica | Rol tipo_practica hacia Tipo | 211300 | Exactamente 1; no identifica por sí solo la actividad |
| titulo_practica.modalidad | Rol modalidad hacia Tipo | 211310 | 0..1; sólo alternativa pertinente y admisible |
| contenido_practica.funcion_nodo | Rol funcion_nodo hacia Tipo | 211620 | 0..1; no obliga a estructurar por niveles |
| contenido_practica.naturaleza_contenido | Rol naturaleza_contenido hacia Tipo | 211630 | Exactamente 1; sin oficialidad por etiqueta |
| titulo_practica.fechas_exigencia | Tipo de cada Fecha de la exigencia | 222906 | Cada Fecha tiene un Tipo; colección 0..* |
| programa_practica.fechas_definicion | Tipo de cada Fecha de la composición | 222907 | Cada Fecha tiene un Tipo; colección 0..* |

Seis usos añadidos a los 31 de §§24–27: **37 correspondencias documentales**. No registros de UsoTipo o configuración ejecutados. Grupos no son valores, incluso vacíos. Selección/mantenimiento mantienen autorización y política efectiva; datos esenciales ausentes no permiten aplicar una opción arbitraria. Códigos en Documentation, no en roles ni notas aisladas.

### 28.4. Límites y coordinación

Duración, necesidad de recursos y obligatoriedad desconocidas no se rellenan con cero/false ni se deducen de Tipo. Una etiqueta no rebaja mínimos o reconoce un antecedente. contexto/versión y fuentes deben conservarse independientemente de Auditoria. El histórico no se reconstruye con opciones actuales. Sin carga de catálogo, políticas, condiciones normativas completas, SQL/ORM o validadores ejecutados.

## 29. Usos iniciales de definición evaluativa — DC-013

**Definición del uso:** Cuatro correspondencias documentales para los perfiles de módulos y materias. Se concreta el repertorio naturaleza-modulo de §13.3 con códigos, se reutiliza 211210 como área temática y se separan Fechas de aplicación de ambas definiciones. Sin datos, permisos, selección o políticas cargados. Tres grupos/siete valores nuevos sin colisión en catálogo y Markdown históricos recuperados; no parentesco o nivel deducidos de dígitos.

### 29.1. Grupos y valores

| Código | Padre explícito | Nombre | Función |
|---|---|---|---|
| 211203 | 210 | Naturaleza del módulo de examen | Agrupador de uso |
| 2112030001 | 211203 | Común o general | Clasificación descriptiva, no unidad evaluable o regla de aprobado |
| 2112030002 | 211203 | Específico | Clasificación descriptiva, no unidad evaluable o regla de aprobado |
| 2112030003 | 211203 | Complementario | Clasificación descriptiva, no unidad evaluable o regla de aprobado |
| 222908 | 220 | Fechas de condiciones de módulo de examen | Agrupador de uso |
| 2229080001 | 222908 | Inicio de aplicación de las condiciones | Hecho temporal con precisión, fuente y contexto/versión suficientes |
| 2229080002 | 222908 | Fin de aplicación de las condiciones | Hecho temporal con precisión, fuente y contexto/versión suficientes |
| 222909 | 220 | Fechas de condiciones de materia de examen | Agrupador de uso |
| 2229090001 | 222909 | Inicio de aplicación de las condiciones | Hecho temporal con precisión, fuente y contexto/versión suficientes |
| 2229090002 | 222909 | Fin de aplicación de las condiciones | Hecho temporal con precisión, fuente y contexto/versión suficientes |

Naturaleza de módulo se concreta desde común/general, específico y complementario ya previstos en §13.3. Las hojas históricas 211200/211201/211202 contienen referencias a módulos concretos (PNB/PER/PY/CY y otros), clasificadas como concepto propio en §12.4; no se activan como catálogo de tipos para reemplazar identidad de TituloExamenModulo. Ausencia de naturaleza no obliga a inventarla o elegir general por defecto.

211210 mantiene las doce áreas del repertorio de procedencia.4.8: 2112100001 balizamiento, 2112100002 ripa, 2112100003 carta_navegacion, 2112100004 seguridad_mar, 2112100005 meteorologia, 2112100006 teoria_navegacion, 2112100007 astronomia, 2112100008 calculos_navegacion, 2112100009 ingles_maritimo, 2112100010 motor, 2112100011 maniobra y 2112100012 radio. La materia concreta conserva identidad y criterios; compartir área no fusiona registros. Valores ampliables según uso, sin nueva capacidad o regla legal por etiqueta.

Histórico: módulo utiliza 211200/211201/211202 en ficha de atributos y 212000/212001/212002 en relaciones; materia utiliza 212100. Se conserva contradicción como procedencia y se aplica el catálogo vigente: naturaleza genérica 211203 y área 211210. No nivel 5 universal, pregunta o Resultado creado por una clasificación. La rama histórica de fechas de materia 222900 tampoco se reutiliza fuera de su ámbito vigente de relaciones de Acta.

### 29.2. Correspondencias

| Clave documental UsoTipo | Elemento / uso | Grupo inicial | Selección y ausencia |
|---|---|---|---|
| titulo_examen_modulo.naturaleza_modulo | Rol naturaleza_modulo hacia Tipo | 211203 | 0..1; clasificación descriptiva opcional |
| titulo_examen_materia.tipo_materia | Rol tipo_materia hacia Tipo | 211210 | Exactamente 1; área no equivale a identidad o regla |
| titulo_examen_modulo.fechas_condiciones | Tipo de cada Fecha de las condiciones de módulo | 222908 | Cada Fecha tiene un Tipo; colección 0..* |
| titulo_examen_materia.fechas_condiciones | Tipo de cada Fecha de las condiciones de materia | 222909 | Cada Fecha tiene un Tipo; colección 0..* |

Cuatro usos añadidos a las 37 correspondencias previas: **41 correspondencias documentales**. No altas ejecutadas de UsoTipo, reglas, permisos o selección. Grupos no son valores, incluso vacíos. Datos esenciales o autorización indeterminados no permiten usar opciones arbitrarias. Los códigos se indican en Documentation de asociaciones/colecciones, no dentro de roles o notas separadas.

### 29.3. Límites

Fechas de condiciones no representan fecha de examen, participación o conservación individual de aprobado. No una Fecha obligatoria por Tipo, emparejamiento de contextos distintos o criterio vigente por escoger la última. Clasificar no impone módulos a toda materia o atribuye Resultado de alumno. Cambiar criterios, clase temática o pertenencia conserva fundamento histórico; no recalcula Resultados desde el catálogo actual.

Regla cuantitativa completa, escala, ponderaciones, condiciones legales y su aplicación se formalizarán/verificarán antes de automatizar. Sin corrección/calificación, SQL/ORM, catálogo jurídico exhaustivo o datos cargados acreditados.

## 30. Usos iniciales del núcleo académico — DC-003

**Definición del uso:** Se concretan cuatro usos documentales de grupos existentes y dos nuevas hojas temporales. Las filas históricas de el archivo de trabajo conservan su procedencia y nombres; esta sección fija la interpretación actual de estos usos, sin cargar datos o modificar otras selecciones por analogía.

### 30.1. Seguimiento administrativo

Acta.estado_acta usa 200000: 2000000001 Borrador, 2000000002 Abierta, 2000000003 Cerrada, 2000000004 Cancelada y 2000000005 Suspendida. Abierta no acredita matrícula abierta, preparación suficiente o decisión positiva; Borrador no significa inactivo. Las descripciones históricas se interpretan con estos límites. Ninguna etiqueta autoriza una transición o sustituye el proceso responsable.

AlumnoActa.estado_participacion usa 200003: 2000030001 Incorporado (histórico matriculado), 2000030002 En curso (histórico activo), 2000030003 Finalizado y 2000030004 Baja. Las denominaciones actuales evitan confundir incorporación con preinscripción o recorrido con activo. 2000030005 Suspenso conserva procedencia académica y queda excluido de este uso administrativo; no se elimina su evidencia histórica. Grupo 200001 sigue reservado a inscripción/preinscripción previa y no se reutiliza para la participación válida. No selección automática de un estado por esta documentación.

### 30.2. Fechas admitidas y dos hojas nuevas

| Código | Padre explícito | Nombre | Función |
|---|---|---|---|
| 2220000011 | 222000 | Decisión de realización | Momento de la decisión conservada de Acta, con contexto y precisión |
| 2220000012 | 222000 | Consolidación de preparación | Momento de preparación consolidada, sin sustituir versión o validación |

Comprobadas sin colisión en catálogo y Markdown históricos recuperados antes de incorporarlas. No nuevos grupos, nivel universal o parentesco deducido de longitud de código.

Acta.fechas_acta admite 2220000001 Inicio, 2220000002 Fin, 2220000007 Cierre, 2220000008 Reapertura, 2220000009 Cancelación, 2220000010 Límite de matrícula y las dos hojas nuevas. No todas son obligatorias, únicas por Tipo o automáticamente informadas. Las antiguas hojas Examen, Convocatoria y Módulo aprobado se interpretan en los elementos evaluativos responsables; Caducidad requiere su contexto, sin asignación universal a esta colección.

AlumnoActa.fechas_participacion admite 2223000002 Caducidad sólo de condiciones de participación, 2223000004 Alta de inscripción y 2223000005 Baja de inscripción. Examen/práctica/expedición/entrega/cambio de examen se conservan en sus elementos responsables; no se copian al núcleo para imponer precedencia universal. Fechas de titulación no se confunden con caducidad de participación. Toda Fecha conserva elemento asociado único, Tipo, precisión y contexto; sin emparejamiento de contextos distintos o elección arbitraria de última Fecha.

### 30.3. Correspondencias documentales

**Coordinación vigente:** DC-031 §11.3 incorpora estas cuatro claves a su inventario delimitado y fija selección inicial por nodos explícitos, valores finales y exclusión del anclaje. Se conservan los veinte valores admitidos de §§30.1–30.2 y las multiplicidades de DC-003. Sin estados por defecto, transiciones autorizadas por etiqueta o cambios de códigos. Los recuentos fechados siguientes conservan el alcance de su revisión original.

| Clave documental UsoTipo | Elemento / uso | Grupo inicial | Selección y ausencia |
|---|---|---|---|
| acta.estado_acta | Rol estado_acta hacia Tipo | 200000 | Exactamente 1; selección según actuación, sin valor numérico inicial |
| alumno_acta.estado_participacion | Rol estado_participacion hacia Tipo | 200003 | Exactamente 1; sólo hojas 0001–0004 de §30.1 |
| acta.fechas_acta | Tipo de cada Fecha del Acta | 222000 | Colección 0..*; subconjunto de §30.2 |
| alumno_acta.fechas_participacion | Tipo de cada Fecha de participación | 222300 | Colección 0..*; subconjunto de §30.2 |

Cuatro usos añadidos a las 41 correspondencias anteriores: **45 correspondencias documentales**. No registros, permisos, políticas o selección ejecutados. Enlaces derivados reutilizan el mecanismo documental y no crean un UsoTipo por simple existencia de una colección. Grupos no son valores; disponibilidad, autorización y condiciones esenciales se comprueban independientemente. Códigos en Documentation de relaciones/colecciones, no nombres de roles o notas aisladas.

### 30.4. Coordinación y límites

Estado administrativo, preparación, decisión, disponibilidad y situación académica no se sustituyen entre sí. No se activa una regla legal, carga, versión histórica, transición o integración por añadir estas correspondencias. El pasado no se reconstruye desde etiquetas o fuentes actuales. Aplicación y preservación histórica deberán implementarse y verificarse antes de uso.

### 30.5. Coordinación del cierre de DC-003 — 2026-11-03

**Actualización compatible 1.13, Consolidado.** Fuente DC-003 0.4 y guía 1.3 cierran la ampliación integral tras contraste material y revisión formal/global, registrada en fuente §10. La referencia 0.2/1.1 de §30.4 identifica la preparación de 2026-11-02 y queda superada en estado por este cierre. DOM-003 conserva 1.22.

Sin modificación de grupos, códigos, opciones, descripciones de uso, multiplicidades o admisión: siguen cuatro usos del núcleo y **45 correspondencias documentales**. No carga, selección técnica o reglas ejecutadas. Revisados propósito y alcance de esta nota, referencias, coherencia con §30.1–30.4, estado, versión, fecha y trazabilidad a fuente/inventario §§26.512–513; los restantes alcances conservan sus revisiones y fases. No nuevo contenido UML o HTML que trasladar a VP.

## 31. Usos iniciales de realización y participación teórica — DC-007

**Definición del uso:** Se concretan siete usos documentales con cinco grupos y dieciocho valores nuevos, y se reutilizan cinco valores funcionales de 211401. Sin cargas, selección técnica, permisos o políticas ejecutados. Códigos comprobados sin colisión exacta en el catálogo vigente y seis familias históricas recuperadas. No jerarquía, profundidad o admisión deducidas por prefijo.

### 31.1. Grupos, padres y opciones

| Código | Padre explícito | Nombre | Función |
|---|---|---|---|
| 200006 | 200 | Estados de actividad teórica | Agrupador de uso, no valor final por defecto |
| 2000060001 | 200006 | Prevista | Organización prevista, no impartición |
| 2000060002 | 200006 | Reprogramada | Previsión modificada, conservando la anterior pertinente |
| 2000060003 | 200006 | En curso | Seguimiento del desarrollo, no prueba de hechos |
| 2000060004 | 200006 | Finalizada | Fin organizativo sin cumplimiento académico automático |
| 2000060005 | 200006 | Cancelada | Cancelación sin borrar hechos parciales anteriores |
| 211640 | 210 | Modalidades de impartición teórica | Agrupador de uso, no valor final por defecto |
| 2116400001 | 211640 | Presencial | Medio presencial; distinguir previsión y utilización real |
| 2116400002 | 211640 | A distancia | Medio no presencial sin plataforma obligatoria |
| 2116400003 | 211640 | Mixta | Combinación sustentada y contextual, no valor por incertidumbre |
| 222020 | 220 | Fechas de actividad teórica | Agrupador de uso, no valor final por defecto |
| 2220200001 | 222020 | Inicio previsto | Previsión temporal del contexto identificado |
| 2220200002 | 222020 | Fin previsto | Fin previsto del mismo contexto |
| 2220200003 | 222020 | Inicio efectivo | Inicio realmente sustentado |
| 2220200004 | 222020 | Fin efectivo | Fin realmente sustentado del periodo correspondiente |
| 2220200005 | 222020 | Cancelación | Hecho funcional de cancelación |
| 2220200006 | 222020 | Reprogramación | Cambio de previsión, con contexto anterior preservado |
| 222021 | 220 | Fechas de participación teórica | Agrupador de uso, no valor final por defecto |
| 2220210001 | 222021 | Inicio efectivo | Inicio individual sustentado |
| 2220210002 | 222021 | Fin efectivo | Fin individual del periodo identificado |
| 222022 | 220 | Fechas de intervención docente teórica | Agrupador de uso, no valor final por defecto |
| 2220220001 | 222022 | Inicio efectivo | Inicio de la intervención sustentada |
| 2220220002 | 222022 | Fin efectivo | Fin de la intervención del periodo identificado |

211401 — Instructor por rol funcional conserva 2114010001 Principal, 2114010002 Coordinador, 2114010003 Evaluador, 2114010004 Auxiliar y 2114010005 Tutor. Su nuevo uso en ActividadTeoricaInstructor concreta función docente sustentada; no Rol de seguridad, capacitación, relación laboral, función general del Acta o evaluación de Examen automática. No se crea otro catálogo equivalente para esa función ni se impone un principal universal.

211640 es una adición docente actual, no una copia del histórico 211220 — Modalidades de corrección de Examen. Presencial, a distancia y mixta son opciones iniciales ampliables, no capacidades tecnológicas ejecutadas ni regímenes jurídicos universales. Contexto previsto/efectivo conserva las dimensiones y cambios necesarios; mixta no sustituye desconocimiento.

### 31.2. Correspondencias de uso

**Coordinación vigente:** DC-031 §11.4 incorpora las siete claves de esta tabla a su inventario delimitado y fija su selección general inicial por nodos explícitos, valores finales y exclusión del anclaje. Se conservan opciones, significados y multiplicidades de esta sección; sin valores por defecto, nuevas capacidades, códigos o datos cargados. Las referencias fechadas de preparación y recuentos siguientes conservan su alcance original.

| Clave documental UsoTipo | Elemento / uso | Grupo inicial | Selección y ausencia |
|---|---|---|---|
| actividad_teorica.estado_actividad | Rol estado_actividad hacia Tipo | 200006 | 0..1; estado organizativo, no prueba de impartición |
| actividad_teorica.modalidad_prevista | Rol modalidad_prevista hacia Tipo | 211640 | 0..1; previsión identificada, sin inicial |
| actividad_teorica.modalidad_efectiva | Rol modalidad_efectiva hacia Tipo | 211640 | 0..1; utilización sustentada, no copia de previsión |
| actividad_teorica_instructor.funcion_docente | Rol funcion_docente hacia Tipo | 211401 | 0..1; sólo función pertinente y sustentada |
| actividad_teorica.fechas_actividad | Tipo de cada Fecha de actividad | 222020 | Colección 0..*, hechos/periodos/contextos distinguibles |
| alumno_acta_actividad_teorica.fechas_participacion | Tipo de cada Fecha individual | 222021 | Colección 0..*, sin fechas ficticias o una por Tipo universal |
| actividad_teorica_instructor.fechas_intervencion | Tipo de cada Fecha de intervención | 222022 | Colección 0..*, sin sustituir fechas de función general |

Siete usos nuevos amplían los 45 anteriores a **52 correspondencias documentales**. Las colecciones Enlace reutilizan el mecanismo documental, sin otro UsoTipo por su mera existencia. No se usa 200003 de participación en Acta como estado de asistencia individual ni el Estado de Acta para actividad teórica.

### 31.3. Límites y conservación

Estado, modalidad y función no acreditan impartición, asistencia, validez académica o cumplimiento. Cancelación/finalización preservan hechos parciales y no se confunden con activo. Ninguna selección tiene valor inicial ni hoja inferida por ausencia, posición o prefijo. Autorización y admisión contextual independientes de la disponibilidad de Tipo; no fallback arbitrario si faltan condiciones esenciales.

Cada Fecha tiene único elemento asociado, Tipo, precisión y contexto; varias del mismo Tipo son admisibles sin elegir la última o emparejar contextos diferentes. Las Fechas previstas no se convierten automáticamente en efectivas; horarios no ejecutan una fórmula universal de horas lectivas. No se exige una Fecha de cada opción ni se rellenan componentes desconocidos.

### 31.4. Coordinación y revisión compatible

no se consolidan por arrastre RF-000/DOM-002 o estudio. Descripción inicial de documentos conforme a la indicación del responsable.

Los códigos no se presentan como obligación legal o confirmación verbal previa. No datos, capacidades, algoritmos, SQL o conservación recuperable ejecutados. restantes ámbitos y reservas conservados. Cambio compatible del catálogo ya Consolidado, sin nueva primera consolidación.

## 32. Usos iniciales de realización y participación de prácticas — DC-009

**Definición del uso:** Nueve usos nuevos sobre responsabilidades definidas, sin cargas o selección ejecutadas. Tres grupos nuevos, diez valores en ellos y seis hojas nuevas en 222400: dieciséis valores nuevos. Comprobación exacta sin colisión en catálogo e histórico recuperados. Padres explícitos y profundidad abierta; códigos no son ruta o algoritmo de admisión.

### 32.1. Nuevos grupos y valores

| Código | Padre explícito | Nombre | Función |
|---|---|---|---|
| 200007 | 200 | Estados de participación práctica | Agrupador de uso, sin selección final por defecto |
| 2000070001 | 200007 | En curso | Participación efectiva todavía en desarrollo |
| 2000070002 | 200007 | Finalizada | Recorrido individual finalizado, no aprobación |
| 2000070003 | 200007 | Interrumpida | Participación efectiva interrumpida, no ausencia total |
| 222401 | 220 | Fechas de participación individual en práctica | Agrupador de uso, sin selección final por defecto |
| 2224010001 | 222401 | Inicio efectivo | Inicio individual del alcance conservado |
| 2224010002 | 222401 | Fin efectivo | Fin individual del mismo contexto |
| 2224010003 | 222401 | Evaluación | Actuación evaluativa identificada |
| 2224010004 | 222401 | Validación | Comprobación de validez con alcance y contexto |
| 2224010005 | 222401 | Caducidad de efectos | Sólo cuando proceda y deba conservarse individualmente |
| 222402 | 220 | Fechas de intervención docente en práctica | Agrupador de uso, sin selección final por defecto |
| 2224020001 | 222402 | Inicio efectivo | Inicio sustentado de la intervención |
| 2224020002 | 222402 | Fin efectivo | Fin del periodo de intervención identificado |

### 32.2. Seis hojas temporales nuevas y uso de 222400

| Código | Padre explícito | Nombre | Función |
|---|---|---|---|
| 2224000006 | 222400 | Inicio previsto | Previsión de inicio |
| 2224000007 | 222400 | Fin previsto | Previsión de fin |
| 2224000008 | 222400 | Inicio confirmado | Confirmación, no prueba de inicio efectivo |
| 2224000009 | 222400 | Fin confirmado | Confirmación, no prueba de final efectivo |
| 2224000010 | 222400 | Cancelación | Hecho funcional de cancelación sin borrado |
| 2224000011 | 222400 | Reprogramación | Cambio de previsión con contexto anterior preservado |

222400 conserva sus hojas históricas 0001 Inicio de práctica, 0002 Fin de práctica, 0003 Realización, 0004 Evaluación y 0005 Caducidad, sin reinterpretar registros históricos automáticamente. Para el uso de ActaPractica, 2224000001/0002 identifican **Inicio efectivo/Fin efectivo** del contexto conservado y 0003 el hecho Realización; se añaden las hojas 0006–0011 de previsión, confirmación y cambios. Confirmado no es efectivo ni Fecha técnica. Evaluación/validación y caducidad de efectos individuales usan el nuevo grupo 222401 cuando correspondan; no obligación de caducidad o duplicación de una Fecha colectiva en cada participante.

No se reutiliza 222900 — Fechas de relaciones de Acta para AlumnoActaPractica por una referencia antigua de Documentacion-Unificada. Esa contradicción histórica queda en el estudio, sin imponer una fecha de cada Tipo, unicidad universal o elección automática de la última.

### 32.3. Grupos existentes y opciones por uso

| Grupo | Opciones iniciales admitidas en este bloque | Alcance |
|---|---|---|
| 200005 — Estados de Práctica | 2000050001 Planificada; 2000050002 Realizada; 2000050003 Pendiente; 2000050004 Anulada; 2000050005 Revisada | Seguimiento de ActaPractica; no participación, validez o ejecución probadas por etiqueta |
| 211310 — Modalidades disponibles de práctica | 2113100001 Presencial; 2113100002 Semipresencial; 2113100003 Intensiva; 2113100004 Ordinaria; 2113100005 Complementaria; 2113100006 Recuperación | Previsión y uso efectivo distintos; sólo opción pertinente y admisible, no dimensiones ni régimen universal completos |
| 200011 — Resultados de Práctica | 2000110001 Apto; 2000110002 No apto; 2000110003 Pendiente | Valoración individual sustentada; opcional según necesidad |
| 211401 — Instructor por rol funcional | 2114010001 Principal; 2114010002 Coordinador; 2114010003 Evaluador; 2114010004 Auxiliar; 2114010005 Tutor | Función pertinente, no capacitación, seguridad o responsabilidad general en todo el Acta |

2000110004 No presentado y 2000110005 Exento conservan su procedencia histórica y posibles usos responsables, pero **quedan excluidos del uso resultado de una participación efectiva AlumnoActaPractica**. No se crean participaciones ficticias para ausencia, previsión, exención o reconocimiento. No borrar esa necesidad funcional: requiere el mecanismo correspondiente antes de gestionar tales supuestos. Pendiente se informa sólo como situación evaluativa conocida; la ausencia de Resultado no se convierte en esa hoja automáticamente.

200007 sólo clasifica participación efectiva En curso/Finalizada/Interrumpida y no sustituye disponibilidad, Resultado o validada. No se copia 200005 del hecho colectivo al individuo ni 200003 del recorrido general en Acta. Finalizada no es aprobación; Interrumpida presupone alcance de participación material, no ausencia total.

### 32.4. Correspondencias documentales

**Coordinación vigente:** DC-031 §11.4 incorpora las nueve claves de esta tabla a su inventario delimitado y fija su selección general inicial por nodos explícitos, valores finales y exclusión del anclaje. Se conservan opciones, significados y multiplicidades de esta sección; sin valores por defecto, nuevas capacidades, códigos o datos cargados. Las referencias fechadas de preparación y recuentos siguientes conservan su alcance original.

| Clave documental UsoTipo | Elemento / uso | Grupo inicial | Selección y ausencia |
|---|---|---|---|
| acta_practica.estado_realizacion | Rol estado_realizacion hacia Tipo | 200005 | 0..1; sin inicial o realización acreditada por etiqueta |
| acta_practica.modalidad_prevista | Rol modalidad_prevista hacia Tipo | 211310 | 0..1; opción pertinente, dimensión y contexto conservados |
| acta_practica.modalidad_efectiva | Rol modalidad_efectiva hacia Tipo | 211310 | 0..1; hechos reales, no copia de prevista |
| alumno_acta_practica.estado_participacion | Rol estado_participacion hacia Tipo | 200007 | 0..1; sólo participación efectiva |
| alumno_acta_practica.resultado | Rol resultado hacia Tipo | 200011 | 0..1; únicamente 0001–0003, con fundamento cuando exista |
| acta_practica_instructor.funcion_docente | Rol funcion_docente hacia Tipo | 211401 | 0..1; función concreta pertinente, sin principal universal |
| acta_practica.fechas_realizacion | Tipo de cada Fecha colectiva | 222400 | 0..*; 0001–0003 y 0006–0011 del mismo contexto |
| alumno_acta_practica.fechas_participacion | Tipo de cada Fecha individual | 222401 | 0..*; contextos y revisiones diferenciados |
| acta_practica_instructor.fechas_intervencion | Tipo de cada Fecha docente | 222402 | 0..*; periodos de intervención sustentados |

Nueve claves nuevas amplían las 52 anteriores a **61 correspondencias documentales**. Enlace reutiliza su mecanismo y no añade un UsoTipo por existir una colección. Boolean validada no se convierte en FK a Tipo; puntuacion y escala propia no se infieren de 200020 ni de un orden de hojas.

### 32.5. Coordinación, revisión y pendientes

No consolida por arrastre RF-000/DOM-002 o estudio. DC-007 integral conserva su cierre y las identidades aceptadas.

Revisión compatible: propósito/alcance de estos usos, estructura, coherencia con CU-014/PRC-004 y reglas de prácticas, referencias/rutas, dependencias, terminología, pendientes, ejemplos, estados, versiones, fecha, trazabilidad, normas y ubicación activa comprobados para el cambio. Padres/códigos/opciones y admisión contextual sin colisión; ninguna opción se presenta como norma legal nueva o confirmación verbal del responsable. Ningún dato o algoritmo cargado/ejecutado. Conservación recuperable, recursos/logística y mecanismos de ausencia/previsión sin participación efectiva mantienen sus fases responsables antes de uso real.

## 33. Usos iniciales de convocatoria y participación en Examen — DC-012

**Definición del uso:** Seis usos nuevos sobre responsabilidades vigentes. de 61 a **67 correspondencias documentales**. Cuatro grupos nuevos, diecinueve valores en ellos y cinco hojas de 230400: **24 valores nuevos**. Códigos comprobados sin colisión exacta en catálogo previo y seis familias históricas recuperadas. No cargas, políticas, selección o transiciones ejecutadas.

### 33.1. Grupos y hojas nuevas

| Código | Padre explícito | Nombre | Significado y límite |
|---|---|---|---|
| 200008 | 200 | Estados de convocatoria oficial | Agrupador de situación oficial, no disponibilidad interna |
| 2000080001 | 200008 | Publicada | Publicación sustentada; no inscripción abierta inferida |
| 2000080002 | 200008 | Modificada | Cambio oficial sustentado, sin nueva identidad automática |
| 2000080003 | 200008 | Anulada | Anulación oficial sustentada; no borrado ni cascada |
| 200009 | 200 | Estados administrativos de participación en convocatoria | Agrupador individual, no Resultado ni admisión |
| 2000090001 | 200009 | En tramitación | Seguimiento administrativo conocido |
| 2000090002 | 200009 | Tramitación completada | Tramitación del alcance conocido, sin presentación o superación inferidas |
| 2000090003 | 200009 | Retirada | Retirada sustentada sin borrado de antecedentes |
| 200012 | 200 | Situaciones de admisión en convocatoria | Agrupador de admisión, no Estado general o Resultado |
| 2000120001 | 200012 | Provisional | Admisión provisional sustentada |
| 2000120002 | 200012 | Definitiva | Admisión definitiva sustentada, sin presentación automática |
| 2000120003 | 200012 | No admitida | No admisión sustentada y conservable |
| 222023 | 220 | Fechas de participación en convocatoria | Agrupador temporal individual |
| 2220230001 | 222023 | Intención de presentación | Hecho individual con fuente, precisión y contexto suficientes |
| 2220230002 | 222023 | Inscripción | Hecho individual con fuente, precisión y contexto suficientes |
| 2220230003 | 222023 | Admisión provisional | Hecho individual con fuente, precisión y contexto suficientes |
| 2220230004 | 222023 | Admisión definitiva | Hecho individual con fuente, precisión y contexto suficientes |
| 2220230005 | 222023 | No admisión | Hecho individual con fuente, precisión y contexto suficientes |
| 2220230006 | 222023 | Examen asignado | Hecho individual con fuente, precisión y contexto suficientes |
| 2220230007 | 222023 | Presentación | Hecho individual con fuente, precisión y contexto suficientes |
| 2220230008 | 222023 | No presentación | Hecho individual con fuente, precisión y contexto suficientes |
| 2220230009 | 222023 | Resolución de incidencia | Hecho individual con fuente, precisión y contexto suficientes |
| 2220230010 | 222023 | Retirada de participación | Hecho individual con fuente, precisión y contexto suficientes |
| 2304000008 | 230400 | Apertura de inscripción | Hecho publicado o aplicación con significado, fuente y contexto suficientes |
| 2304000009 | 230400 | Ampliación de plazo | Hecho publicado o aplicación con significado, fuente y contexto suficientes |
| 2304000010 | 230400 | Publicación de modificación | Hecho publicado o aplicación con significado, fuente y contexto suficientes |
| 2304000011 | 230400 | Inicio de aplicación de condiciones | Hecho publicado o aplicación con significado, fuente y contexto suficientes |
| 2304000012 | 230400 | Fin de aplicación de condiciones | Hecho publicado o aplicación con significado, fuente y contexto suficientes |

### 33.2. Reutilización y selección contextual

230500 mantiene sus seis hojas 0001 Ordinaria, 0002 Extraordinaria, 0003 Estatal, 0004 Autonómica, 0005 Por centro autorizado y 0006 Específica de eximente como catálogo inicial histórico, admisible sólo con fuente y contexto suficientes. No se convierte la etiqueta de centro/federación en competencia jurídica o la de eximente en una dispensa acreditada. Mezcla dimensiones: no un valor obligatorio que exprese todo el régimen/ámbito.

230400 mantiene las hojas históricas. El uso fechas_convocatoria admite 0001 Examen, 0003 Ordinaria, 0004 Extraordinaria, 0005 Límite inscripción, 0006 Límite tasa, 0007 Publicación y las cinco nuevas 0008–0012. La 0002 Eximente no se elimina del catálogo y conserva su uso responsable; no se copia automáticamente a una convocatoria de examen. Varias Fechas/periodos del mismo Tipo son posibles con contexto distinguible. Inicio/fin de aplicación requiere fundamento; no caducidad, precisión o emparejamiento universales.

222023 separa las Fechas individuales de los hechos colectivos. No fecha ficticia por una clasificación, una por opción obligatoria, unicidad universal por Tipo o última Fecha elegida por defecto. Preservar precisión, fuente, contexto y evolución.

200008 no es disponibilidad interna ni apertura actual de matrícula. 200009 no sustituye inscripción, admisión o presentación y 200012 no es Resultado. Tres Boolean opcionales del participante conservan hechos conocidos; Tipo no los calcula. Catálogo inicial ampliable, sin transiciones universales cerradas ni profundidad fija. Pendiente o desconocimiento no se seleccionan automáticamente. Las hojas históricas No presentado/Exento de Resultados siguen sus fuentes y no se usan para inventar Resultado en DC-012.

### 33.3. Seis correspondencias de uso

**Coordinación vigente:** DC-031 §11.5 incorpora las claves de esta tabla a su inventario delimitado, con selección inicial por nodos explícitos, valores finales y exclusión del anclaje. Se conservan opciones, significados y multiplicidades; compartir agrupador no une subconjuntos de distintos usos o propietarios. Sin nuevos códigos, valores iniciales o datos cargados. Las fases y recuentos fechados siguientes conservan su contexto histórico; no reabren perfiles o cobertura funcional ya cerrados.

| Uso documental | Representación | Anclaje | Admisión inicial |
|---|---|---|---|
| titulo_convocatoria_examen.tipo_convocatoria | Rol hacia Tipo | 230500 | 0..1; seis hojas históricas sólo si son admisibles en contexto |
| titulo_convocatoria_examen.estado_convocatoria | Rol hacia Tipo | 200008 | 0..1, situación oficial sustentada |
| alumno_acta_convocatoria.estado_participacion | Rol hacia Tipo | 200009 | 0..1, seguimiento administrativo |
| alumno_acta_convocatoria.situacion_admision | Rol hacia Tipo | 200012 | 0..1, contexto_admision suficiente |
| titulo_convocatoria_examen.fechas_convocatoria | Tipo de cada Fecha | 230400 | 0..*; 0001 y 0003–0012; 0002 conserva otro uso |
| alumno_acta_convocatoria.fechas_participacion | Tipo de cada Fecha | 222023 | 0..*, hechos individuales sin fechas ficticias |

Cada uso deberá materializar su selección/configuración contextual conforme a DC-031 antes de operaciones reales. Las hojas disponibles no acreditan admisibilidad universal, autorización, cumplimiento o capacidades nuevas. No organismo o región tipados obligatorios: organismo_competente y ambito_aplicacion conservan identidad/contexto suficiente, sin sustituirlo por las hojas genéricas 230200/230100. 230600 clasifica referencias, no identidad documental; no se asigna automáticamente al identificador de convocatoria.

### 33.4. Revisión compatible y pendientes

Las nuevas ramas tienen padre explícito, significado y subconjuntos. no colisión exacta, renumeración histórica o carga. El cambio no reabre jerarquía, profundidad abierta o reglas de uso de Tipo ni declara construida la ampliación UML. Pendientes implementación de selección, conservación recuperable y validación contextual antes de datos/decisiones reales.

## 34. Usos iniciales de Resultados parciales — DC-014

**Definición del uso:** Cuatro correspondencias documentales añadidas a las 67 previas: **71 usos**. Dos valoraciones opcionales y dos colecciones de Fechas. No nuevas ramas ni datos, permisos o políticas cargados. Se amplía 222800 con cuatro valores nuevos sin colisión exacta en catálogo vigente e histórico recorrido; padre explícito 222800, sin inferir jerarquía o nivel por longitud.

### 34.1. Selección de Resultado

200010 mantiene sus cinco opciones históricas. Para alumno_examen_modulo.resultado y alumno_examen_materia.resultado se admiten inicialmente **2000100001 apto** y **2000100002 no_apto** sólo si la fuente y escala sostienen esa valoración, sin equivalencia automática entre aprobado/apto. **2000100003 pendiente** sólo representa una valoración expresamente provisional con significado/fundamento suficientes; nunca se selecciona por ausencia de datos. No valor inicial.

**2000100004 no_presentado** pertenece al hecho de participación y no se elige aquí como calificación; **2000100005 exento** requiere actuación o reconocimiento con alcance propio y tampoco se usa aquí para inventar evaluación. No se eliminan del catálogo ni se redefine globalmente su tratamiento por restringir estos dos usos. Una exención no es no apto ni evaluación efectivamente obtenida. Selección/configuración contextual conforme a DC-031, sin profundidad fija ni autorización derivada de la hoja.

### 34.2. Fechas funcionales de Resultado

| Código nuevo | Padre explícito | Nombre | Interpretación |
|---|---|---|---|
| 2228000006 | 222800 | Aprobación de materia | Momento funcional de aprobación cuando se conozca y proceda |
| 2228000007 | 222800 | Caducidad de aprobado de materia | Límite temporal sustentado, sin caducidad universal |
| 2228000008 | 222800 | Publicación de Resultado | Publicación del Resultado de la unidad y contexto conservados |
| 2228000009 | 222800 | Determinación de conservación de aprobado | Momento de la determinación contextual, distinto de aplicación posterior |

Módulo utiliza inicialmente 2228000001 examen de módulo, 0003 aprobación de módulo, 0004 caducidad de aprobado de módulo y 0008/0009. Materia utiliza 0002 examen de materia y 0006/0007/0008/0009. **0005 revisión de examen** conserva responsabilidad de la actuación de revisión, fuera de estas colecciones como atajo para guardar un historial de valores. No se usa la referencia V2 222900 para Fechas de Resultado de materia: su ámbito vigente son relaciones de Acta.

Cada Fecha conserva fuente, precisión, Tipo y contexto del hecho/periodo. Colección 0..*: no Fecha ficticia, una de cada opción obligatoria, unicidad por Tipo, caducidad indefinida por ausencia de límite o emparejamiento de contextos distintos. Una regla por número de convocatorias no se transforma artificialmente en Fecha. Fechas de condiciones de definición, convocatoria y participación mantienen sus usos distintos.

### 34.3. Correspondencias

**Coordinación vigente:** DC-031 §11.5 incorpora las claves de esta tabla a su inventario delimitado, con selección inicial por nodos explícitos, valores finales y exclusión del anclaje. Se conservan opciones, significados y multiplicidades; compartir agrupador no une subconjuntos de distintos usos o propietarios. Sin nuevos códigos, valores iniciales o datos cargados. Las fases y recuentos fechados siguientes conservan su contexto histórico; no reabren perfiles o cobertura funcional ya cerrados.

| Uso documental | Representación | Grupo | Admisión inicial |
|---|---|---|---|
| alumno_examen_modulo.resultado | Rol resultado hacia Tipo | 200010 | 0..1; 0001/0002 y 0003 sólo provisional sustentado |
| alumno_examen_materia.resultado | Rol resultado hacia Tipo | 200010 | 0..1; 0001/0002 y 0003 sólo provisional sustentado |
| alumno_examen_modulo.fechas_resultado | Tipo de cada Fecha del registro | 222800 | 0..*; 0001/0003/0004/0008/0009 |
| alumno_examen_materia.fechas_resultado | Tipo de cada Fecha del registro | 222800 | 0..*; 0002/0006/0007/0008/0009 |

### 34.4. Revisión y límites

Revisados los diecisiete aspectos ARQ-000 §21.18: propósito, alcance, estructura, coherencia interna/transversal, referencias, rutas, dependencias, terminología, pendientes, ejemplos, estado, versión, fecha, trazabilidad, normas y ubicación activa. Cuatro códigos nuevos con padre/significado explícitos y subconjuntos por nivel. sin colisión exacta, renumeración o carga. Preserva 200010 histórico y precisa únicamente admisión para estos usos. Compatible con DOM-003 §§8.20–8.23 y revisión 1.26, RF/RN-EVA y CU-017. No clasificaciones de nuevo Estado independiente sin necesidad cerrada. selección efectiva, validadores, evolución recuperable y aplicación de conservación/reconocimiento pendientes antes de datos o uso real. No reglas legales, escalas, calificaciones o aprobados ejecutados por definir el catálogo.

## 35. Usos iniciales de revisión de Resultados — DC-015

**Definición del uso:** Dos usos añadidos a los 71 anteriores: **73 correspondencias documentales**. Un grupo nuevo con cinco opciones de actuación y cuatro valores de Fecha en 222800 (nueve hojas nuevas en total). Códigos sin colisión exacta en catálogo vigente y seis fuentes históricas de clases recorridas; padres explícitos, sin inferir nivel o jerarquía por dígitos. No datos, reglas de selección o permisos cargados.

### 35.1. Naturaleza de la actuación

| Código | Padre explícito | Nombre | Función |
|---|---|---|---|
| 230900 | 230 | Tipos de actuación sobre Resultados de Examen | Agrupador de uso, no valor final |
| 2309000001 | 230900 | Revisión | Naturaleza de actuación sustentada |
| 2309000002 | 230900 | Alegación | Pretensión o alegación conservada, no decisión favorable |
| 2309000003 | 230900 | Corrección administrativa | Actuación correctora con fuente y alcance |
| 2309000004 | 230900 | Anulación de pregunta | Naturaleza de actuación que puede afectar datos evaluativos, sin cálculo automático |
| 2309000005 | 230900 | Otra rectificación | Rectificación contextual suficientemente identificada |

Son ejemplos de DOM-003 §8.30 concretados como repertorio inicial ampliable, no norma legal nueva o máquina universal de tramitación. Selección opcional sin inicial; no usar Otra rectificación para ocultar naturaleza esencial desconocida. La actuación puede tener matices conservados en contexto_actuacion; no requiere una fila por cada etiqueta ni una clasificación arbitraria. La hoja no expresa Resultado, autorización, órgano competente, decisión o efectos aplicados. No se reutilizan 011000/011100 (acciones/resultados de Auditoria), 200010 (valoración de Examen) o 230700 (tasa oficial) como clasificación de revisión.

### 35.2. Fechas de la actuación

Se reutiliza **2228000005 Fecha de revisión del examen** y se añaden:

| Código | Padre explícito | Nombre | Significado |
|---|---|---|---|
| 2228000010 | 222800 | Presentación de alegación | Hecho de presentación cuando conste |
| 2228000011 | 222800 | Resolución de la actuación | Momento de la decisión o resolución conocida |
| 2228000012 | 222800 | Aplicación de efecto de la actuación | Aplicación efectivamente conocida, distinta de propuesta/decisión |
| 2228000013 | 222800 | Finalización de la actuación | Finalización sustentada cuando corresponda, sin presumir cambio favorable |

Uso limitado a Fechas cuyo elemento asociado es RevisionResultadoExamen. Cada una conserva Tipo, precisión, fuente y contexto propios. Colección 0..*, sin una de cada opción obligatoria, unicidad universal por Tipo, duplicación de Fecha de examen del Resultado o secuencia rígida por código. Resolución y aplicación pueden tener momentos distintos; no eficacia inmediata, retroactividad universal o fin deducido del calendario. Las Fechas de módulo/materia mantienen los subconjuntos de §34, sin trasladarles la historia de la revisión.

### 35.3. Correspondencias

**Coordinación vigente:** DC-031 §11.5 incorpora las claves de esta tabla a su inventario delimitado, con selección inicial por nodos explícitos, valores finales y exclusión del anclaje. Se conservan opciones, significados y multiplicidades; compartir agrupador no une subconjuntos de distintos usos o propietarios. Sin nuevos códigos, valores iniciales o datos cargados. Las fases y recuentos fechados siguientes conservan su contexto histórico; no reabren perfiles o cobertura funcional ya cerrados.

| Uso documental | Representación | Grupo | Admisión inicial |
|---|---|---|---|
| revision_resultado_examen.tipo_revision | Rol tipo_revision hacia Tipo | 230900 | 0..1; cinco hojas iniciales contextuales, sin inicial |
| revision_resultado_examen.fechas_revision | Tipo de cada Fecha de actuación | 222800 | 0..*; 0005 y 0010–0013, hechos diferenciados |

Clasificación de naturaleza y temporal son usos distintos. No se crea un Estado de revisión tipado o una clasificación de ámbito sin necesidad funcional cerrada. Selección efectiva/configuración contextual conforme a DC-031 antes de operaciones reales, sin profundidad fija o facultad derivada de una hoja.

### 35.4. Revisión compatible y límites

Compatible con DOM-003 1.27 §8.30, RF-EVA-008/RN-EVA-013 y DC-015. Sin colisión exacta, renumeración histórica, carga o algoritmo ejecutado. recorrido responsable, conservación recuperable de datos/condiciones, selección contextual y validadores pendientes antes de datos/uso real. La disponibilidad no anula la actuación. Tipo y Fecha no deciden ni aplican un cambio.

## 36. Usos temporales de requisitos y decisiones académicas — DC-004

**Definición del uso:** Tres usos añadidos a los 73 anteriores: **76 correspondencias documentales**. Tres agrupadores con padre explícito 220 y ocho hojas nuevas, sin colisión exacta en catálogo vigente y seis fuentes históricas de clases recorridas. Sin datos, permisos, reglas o selección cargados. No clasificación nueva de Estado, reconocimiento favorable o tipo_requisito por analogía histórica.

### 36.1. Grupos y valores

| Código | Padre explícito | Nombre | Significado |
|---|---|---|---|
| 222911 | 220 | Fechas de condiciones de Requisito | Agrupador temporal de definición |
| 2229110001 | 222911 | Inicio de aplicación de condiciones | Inicio sustentado del contexto de definición |
| 2229110002 | 222911 | Fin de aplicación de condiciones | Fin sustentado del mismo contexto |
| 222912 | 220 | Fechas de cumplimiento de Requisito | Agrupador del hecho de satisfacción |
| 2229120001 | 222912 | Satisfacción de la condición | Momento funcional en que se satisfizo, cuando se conozca |
| 2229120002 | 222912 | Constatación del cumplimiento | Comprobación/conservación funcional del cumplimiento, no timestamp |
| 2229120003 | 222912 | Fin de efectos del cumplimiento | Límite sustentado de efectos, sin borrar hecho histórico |
| 222913 | 220 | Fechas de reconocimiento académico | Agrupador de decisión contextual |
| 2229130001 | 222913 | Decisión de reconocimiento | Momento de la decisión expresa conocida |
| 2229130002 | 222913 | Inicio de efectos del reconocimiento | Inicio conocido de efecto en destino |
| 2229130003 | 222913 | Fin de efectos del reconocimiento | Fin conocido de efecto en destino |

Cada Fecha conserva precisión, fuente, Tipo y contexto. No una Fecha de cada opción obligatoria, caducidad universal, unicidad por Tipo o emparejamiento de contextos distintos. La regla de exigibilidad puede ser funcional y no Fecha fija. No se usa Fecha de reconocimiento o created_at para cambiar retroactivamente la del antecedente o demostrar anterioridad inexistente.

### 36.2. Correspondencias

| Uso documental | Representación | Grupo | Alcance |
|---|---|---|---|
| requisito.fechas_condiciones | Tipo de cada Fecha de definición | 222911 | 0..*, heredada por Prerrequisito sin nueva colección |
| cumplimiento_requisito.fechas_cumplimiento | Tipo de cada Fecha del hecho | 222912 | 0..*, satisfacción y constatación diferenciadas |
| reconocimiento.fechas_reconocimiento | Tipo de cada Fecha de decisión | 222913 | 0..*, sin alterar origen o crear cumplimiento |

Tipo conserva clasificación y selección contextual conforme a DC-031 antes de operaciones reales; no determina satisfacción, validez, decisión o autorización. El prefijo no ejecuta reglas ni fija profundidad. La referencia histórica TituloPractica.tipo_requisito_id/211310 no clasifica automáticamente la clase Requisito: su tratamiento corresponde al ámbito de prácticas, ya detallado.

### 36.3. Revisión y límites

Revisados los 17 aspectos ARQ-000 §21.18: propósito/alcance, estructura, coherencia interna/transversal, referencias/rutas, dependencias, terminología, pendientes, ejemplos, estado/versión/fecha, trazabilidad, normas y ubicación activa. Compatible con DOM-003 1.28, RN-ALU-008/010 y PRC-005/013. Sin colisión exacta, renumeración o carga.  Referencias heterogéneas, aplicación de condiciones, reglas/validadores y conservación recuperable mantienen fases antes de uso real. No datos legales o capacidades creadas por añadir opciones temporales.

## 37. Usos de gestión documental y acreditación — DC-028

**Definición del uso:** Seis usos añadidos a los 76 anteriores: **82 correspondencias documentales**. Seis grupos y 22 hojas nuevas, con padres explícitos; sin colisión exacta en el catálogo vigente y las seis fuentes históricas de clases recorridas. Sin renumerar lo histórico, inferir parentesco por dígitos, cargar datos o habilitar actuaciones.

### 37.1. Grupos y hojas iniciales

El padre 700 (Documentos, salidas e informes) ya existe; se amplía su repertorio documental conservando los formatos/reservas anteriores. El padre 220 ya existe para usos y temporalidad. Son anclajes de uso distintos, sin sustituir identificación principal de Persona 120000 o estados documentales históricos 120100. Un formato PDF o extensión no determina naturaleza documental, función de Enlace o suficiencia.

| Código | Padre explícito | Nombre | Significado |
|---|---|---|---|
| 712100 | 700 | Clases funcionales de Documento | Agrupador de uso, no valor final |
| 7121000001 | 712100 | Identificativo | Documento utilizado para identificación en un ámbito admitido, no el dato principal de Persona. |
| 7121000002 | 712100 | Certificado | Unidad documental que expresa una certificación, sin oficialidad o aceptación automáticas. |
| 7121000003 | 712100 | Justificante | Unidad documental justificativa cuyo alcance se determina en su contexto. |
| 7121000004 | 712100 | Referencia documental | Unidad documental de consulta o referencia, distinta de la localización Enlace. |
| 712200 | 700 | Funciones principales de Enlace | Agrupador de uso, no valor final |
| 7122000001 | 712200 | Consulta documental | Localización destinada a consultar el soporte de una unidad documental. |
| 7122000002 | 712200 | Consulta de fuente | Localización destinada a consultar una fuente informativa o de condiciones. |
| 7122000003 | 712200 | Acceso a recurso | Localización de otro recurso identificado en el contexto admitido, sin permiso de acceso otorgado. |
| 712300 | 700 | Resultados de Acreditacion | Agrupador de uso, no valor final |
| 7123000001 | 712300 | Favorable | Comprobación favorable con alcance y fundamento suficientes en su contexto. |
| 7123000002 | 712300 | Desfavorable | Comprobación concluida desfavorablemente en el alcance determinado. |
| 7123000003 | 712300 | Pendiente | Comprobación aún no concluida por actuaciones o evidencias pendientes. |
| 7123000004 | 712300 | Indeterminado | No puede sostenerse una conclusión con la información o comprobaciones conservadas. |
| 712400 | 700 | Funciones de evidencia utilizada | Agrupador de uso, no valor final |
| 7124000001 | 712400 | Fundamentación | Evidencia utilizada para fundamentar la comprobación en el alcance admitido. |
| 7124000002 | 712400 | Complemento | Evidencia utilizada para completar o apoyar otras evidencias. |
| 7124000003 | 712400 | Contraste | Evidencia utilizada para comparar o comprobar hechos, incluidas discrepancias. |
| 222914 | 220 | Fechas funcionales de Documento | Agrupador de uso, no valor final |
| 2229140001 | 222914 | Emisión documental | Hecho de emisión cuando conste y sea pertinente. |
| 2229140002 | 222914 | Aportación documental | Hecho de aportación conocido, con su contexto. |
| 2229140003 | 222914 | Inicio de vigencia documental | Inicio sustentado de vigencia cuando corresponda. |
| 2229140004 | 222914 | Fin de vigencia documental | Fin sustentado de vigencia cuando corresponda, no caducidad universal. |
| 2229140005 | 222914 | Sustitución documental | Hecho conocido de sustitución, sin borrar identidad o usos históricos. |
| 222915 | 220 | Fechas de Acreditacion | Agrupador de uso, no valor final |
| 2229150001 | 222915 | Inicio de comprobación | Inicio funcional de la comprobación cuando conste. |
| 2229150002 | 222915 | Conclusión de comprobación | Momento conocido de una conclusión, favorable o desfavorable según el resultado. |
| 2229150003 | 222915 | Revisión de acreditación | Hecho conocido de revisión, sin reescribir la comprobación anterior. |

Las hojas de Documento, Enlace y función de evidencia concretan un repertorio inicial de las responsabilidades expresas de D14/RF-DOC-007/009/011 y CU-055/057/013, no categorías legales o catálogo universal exhaustivo. Se admite ampliación contextual cuando resulte necesaria. Certificado, justificante y referencia describen la naturaleza principal de una unidad en su uso: no jerarquía de oficialidad o prueba suficiente. Si se requieren matices, conservarlos en contexto; no añadir simultáneamente varios Tipos al rol obligatorio para eludir la clasificación principal.

Consulta documental/consulta de fuente/acceso a recurso expresan función principal según elemento asociado y finalidad. No se deducen de URL, protocolo, extensión, fichero o carpeta. Las modalidades de localización siguen admitidas sin nuevas clases por soporte; otra función sustentada se puede incorporar antes de seleccionarla, sin forzar una hoja incompatible.

Fundamentación/complemento/contraste expresan cómo participó la evidencia, no si fue aceptada o si produjo decisión favorable. Contraste admite información discrepante; el resultado se conserva en Acreditacion. No sustituir esta función por la naturaleza del Documento o el Tipo de Enlace.

Los cuatro resultados proceden expresamente de D14/RF-DOC-012: sin valor por defecto. Pendiente e indeterminado se distinguen por el fundamento conocido; no se usa uno para ocultar el otro ni se sobreentiende favorable por existir evidencia. No nuevo Resultado como clase, estado de Requisito pendiente o valoración de Examen. El mismo nombre de hoja en otras ramas conserva su identidad y ámbito distintos.

### 37.2. Correspondencias y selección

| Uso | Representación | Grupo | Admisión inicial |
|---|---|---|---|
| documento.tipo_documento | Rol hacia Tipo | 712100 | 1; cuatro hojas contextuales, sin inicial |
| enlace.tipo_enlace | Rol hacia Tipo | 712200 | 1; tres funciones contextuales, sin inicial |
| acreditacion.resultado_acreditacion | Rol hacia Tipo | 712300 | 1; favorable/desfavorable/pendiente/indeterminado, sin inicial |
| acreditacion_evidencia.funcion_evidencia | Rol hacia Tipo | 712400 | 1; tres funciones iniciales, sin inicial |
| documento.fechas_documento | Tipo de cada Fecha del Documento | 222914 | 0..*, cinco hechos temporales independientes |
| acreditacion.fechas_acreditacion | Tipo de cada Fecha de Acreditacion | 222915 | 0..*, inicio, conclusión y revisión conocidos |

Seleccionar hojas disponibles y admitidas por función, elemento asociado y contrato efectivo de Configuracion/DC-031; no agrupadores, opción por defecto, nivel fijo o permiso por existir un nodo. Si falta una opción necesaria, definirla con significado y ámbito antes de usarla; no escoger la más parecida como sustituto de la información esencial. Los códigos son identificadores estables de partida y no literales de atributo UML o algoritmo de selección.

Las Fechas conservan Tipo, precisión, fuente y contexto propios; no una por cada opción obligatoria, unicidad por Tipo o pareja inicio/fin automática. No toda unidad documental tiene caducidad, ni toda comprobación ha concluido. Una revisión puede tener varias conclusiones históricas conservadas; no reconstruirlas desde el único resultado actual. No herencia temporal entre Documento, evidencia y Acreditacion. Una renovación u otro hecho posterior suficientemente justificado puede ampliar el catálogo sin asumirlo construido aquí. Enlace y AcreditacionEvidencia no reciben colecciones Fecha por analogía.

### 37.3. Revisión compatible y límites

Códigos/padres y correspondencias comprobados. sin carga, norma legal, permisos, transiciones o capacidades técnicas nuevas por las etiquetas. Catálogo documental compatible Consolidado. selección efectiva, validadores y conservación recuperable pendientes antes de uso real. Perfil UML requiere construcción y revisión material/formal/global propias. RF-DOC-014/RN-DOC-018 siguen retirados. no edición de documentos externos ni vigilancia de contenido con enlace estable.

## 38. Fechas comunes de realización combinada — DC-017

**Definición del uso:** Un uso añadido a los 82 anteriores: **83 correspondencias documentales**. Un agrupador con padre explícito 220 y cuatro hojas nuevas, sin colisión exacta en el catálogo vigente y las seis fuentes históricas de clases recorridas. Sin renumeración, carga de datos, calendario ejecutado o permiso nuevo por la etiqueta.

### 38.1. Grupo y valores

| Código | Padre explícito | Nombre | Función |
|---|---|---|---|
| 222916 | 220 | Fechas comunes de realización combinada de prácticas | Agrupador de uso, no valor final |
| 2229160001 | 222916 | Inicio previsto de ejecución conjunta | Hecho temporal propio de la organización conjunta, con fuente, precisión y contexto |
| 2229160002 | 222916 | Fin previsto de ejecución conjunta | Hecho temporal propio de la organización conjunta, con fuente, precisión y contexto |
| 2229160003 | 222916 | Inicio efectivo de ejecución conjunta | Hecho temporal propio de la organización conjunta, con fuente, precisión y contexto |
| 2229160004 | 222916 | Fin efectivo de ejecución conjunta | Hecho temporal propio de la organización conjunta, con fuente, precisión y contexto |

Procedencia: DOM-003 §8.8 admite Fechas comunes y planificación coordinada; RF-PRA-009, RN-PRA-011 y PRC-004 1.1 mantienen realizaciones, condiciones y efectos individuales separados. Las cuatro hojas concretan previsión y ejecución, sin afirmar que todo encuentro de actividades constituya una combinación admisible. No requisito legal de horario, duración, descanso o simultaneidad deducido del código.

### 38.2. Correspondencia y selección

| Uso | Representación | Grupo | Admisión inicial |
|---|---|---|---|
| realizacion_practica_combinada.fechas_comunes | Tipo de cada Fecha cuyo elemento asociado es la combinación | 222916 | 0..*, cuatro hechos previstos/efectivos, sin inicial de colección |

Los cuatro valores son opciones contextuales, no una Fecha obligatoria de cada opción ni una transición temporal. No unicidad por Tipo, pareja inicio/fin universal o emparejamiento de hechos de episodios diferentes. Antes de comparar límites, comprobar significado, contexto y precisión compatibles; un dato sólo conocido por día/mes no inventa hora exacta o duración lectiva. Previsión no equivale a ejecución y un fin común no acredita finalización satisfactoria de cada práctica.

Las Fechas de cada ActaPractica, participación e intervención docente conservan sus usos y fuentes. No copia automática, herencia desde la combinación, suma de horas o multiplicación por número de prácticas/participantes. El uso de un único agrupador no fusiona esas responsabilidades. Configuracion/DC-031 deberá resolver selección efectiva conforme al contrato y disponibilidad, sin nivel fijo por longitud del código. La ficha de fechas_comunes muestra aquí el grupo y todas sus hojas para transferir la descripción sin búsquedas cruzadas.

No clasificador nuevo de Estado de combinación, modalidad, resultado académico o recursos por analogía. Si posteriormente se justifica otro hecho temporal común, ampliar su repertorio con fuente y significado propios, sin forzar una hoja incompatible.

### 38.3. Revisión compatible y límites

Revisados los 17 aspectos ARQ-000 §21.18: propósito, alcance, estructura, coherencia interna/transversal, referencias/rutas, dependencias, terminología, pendientes, ejemplos, estado, versión, fecha, trazabilidad, normas y ubicación activa. Códigos, padre y uso coherentes, sin colisión o carga. Catálogo documental compatible Consolidado. selección efectiva, validadores y conservación recuperable pendientes antes de uso real. No se consolida por arrastre la ampliación del perfil todavía no construida. RF-000/DOM-002 mantienen revisión propia y los cierres anteriores conservan su alcance.

## 39. Correspondencias de recursos previstos — DC-010

**Definición del uso:** Se precisan dos usos existentes en §12.4, 211500 y 211501.

| Uso | Representación | Grupo vigente | Selección inicial |
|---|---|---|---|
| PlantillaRecurso.tipo_recurso | Rol de asociación hacia Tipo | 211500 | 0..1; centro, instructor, buque, lugar_practica o lugar_examen pertinentes |
| PlantillaRecurso.uso_previsto | Rol de asociación hacia Tipo | 211501 | 0..1; obligatorio, opcional, recomendado, principal, secundario, alternativo, examen o practica pertinentes |

Códigos completos y opciones se muestran junto a las asociaciones en fuente/guía. No selección por nivel 5 universal, por longitud del código o del agrupador como valor final. Ausencia no elige opción por defecto. La etiqueta de uso combina dimensiones históricas y representa únicamente el carácter principal pertinente; condiciones, finalidad, prioridad y obligatoria_prevista conservan el significado no expresado por una única etiqueta, sin contradicción. Seleccionar obligatorio/opcional ha de ser coherente con la obligatoriedad determinada y no modifica reglas por sí solo.

Las cinco clases iniciales de recurso no agotan Vehiculo, Remolque y otros recursos de DOM-003. Su selección concreta requiere ampliación contextual justificada cuando corresponda, sin clasificarlos ficticiamente como buque/centro ni crear una superclase Recurso. Una previsión sin clasificación puede conservarse, pero no operar con información que dependa de ella sin resolverla.

Relaciones/Documentacion/Metodos históricos usan 210300/210400; Atributos_Unificados y el catálogo vigente confirman 211500/211501. No sustitución global de códigos ajenos ni identidad del recurso resuelta mediante Tipo. Finalidad de inclusión de PlantillaPractica no utiliza 211300 o 211310 por analogía: no hay uso propio con opciones concretadas; su selección, si una operación la requiere, permanece pendiente de definición. Ningún código temporal asignado a dias_desde_inicio: es int, no Fecha.

## 40. Participaciones contextuales y Buque — DC-011

**Definición del uso:** Se concretan usos existentes de funciones y Buque y se añaden cinco correspondencias de uso: cuatro grupos temporales de relaciones y estado de asignación. **88 correspondencias documentales**: 83 anteriores más esos cinco usos. Sin datos cargados, comportamientos ejecutados, profundidad universal o permiso por etiqueta. Los códigos nuevos no colisionan exactamente con el catálogo vigente ni las seis fuentes históricas de clases recorridas.

### 40.1. Funciones y estado de asignación

| Código | Padre explícito | Nombre | Significado |
|---|---|---|---|
| 2114010006 | 211401 | colaborador | Colaboración general del Instructor cuando corresponda |
| 2114010007 | 211401 | seguimiento | Atención individual de seguimiento |
| 2114010008 | 211401 | supervision | Atención individual de supervisión |
| 2114010009 | 211401 | responsabilidad_individual | Responsabilidad respecto de AlumnoActa, sin principalidad general automática |
| 2115100007 | 211510 | principal | Único Centro principal del Acta por la participación responsable |
| 200021 | 200 | Estado de asignación contextual de Buque | Agrupador de uso, distinto de situación operativa del Buque |
| 2000210001 | 200021 | asignada | Asignación establecida, sin disponibilidad o utilización demostrada |
| 2000210002 | 200021 | finalizada | Terminación conservada, sin borrado o finalización del Acta |
| 2000210003 | 200021 | sustituida | Asignación reemplazada con procedencia/contexto recuperables |

211401 sirve a funciones contextuales con admisión diferenciada: general principal/coordinador/colaborador/apoyo y las que justifique el contexto; individual seguimiento/tutoría/apoyo/evaluación/supervisión/responsabilidad individual. Compartir grupo no ofrece indiscriminadamente todas sus hojas en cada papel. Especialidad o habilitación no se sustituyen por función; función no Rol de seguridad.

2115100007 concreta DOM-003 §7.6/RF-CEN-003: exactamente un ActaCentro principal por Acta, sin booleano redundante. 2115100005 puerto_base sigue como evidencia/opción histórica en el catálogo, pero no se admite en el selector académico de función de ActaCentro; no sustituye BuqueBase o referencia organizativa. Organizador, impartidor o referencia no significan principal automáticamente. Otros usos propios requieren contexto admisible.

200021 no es estado de Buque, actividad, Resultado o validez técnica. Sin Initial value o transición ejecutada. Una propuesta no confirmada no se declara asignación establecida. Antes de finalizar o sustituir se requiere actuación contextual autorizada e historia suficiente, no actualización masiva por etiqueta.

### 40.2. Nuevos usos temporales

| Código | Padre explícito | Nombre / significado |
|---|---|---|
| 222917 | 220 | Fechas propias de ActaInstructor; agrupador de uso |
| 2229170001 | 222917 | Asignación de la participación |
| 2229170002 | 222917 | Inicio previsto de participación |
| 2229170003 | 222917 | Fin previsto de participación |
| 2229170004 | 222917 | Inicio efectivo de participación |
| 2229170005 | 222917 | Fin efectivo de participación |
| 222918 | 220 | Fechas propias de AlumnoActaInstructor; agrupador de uso |
| 2229180001 | 222918 | Asignación de atención individual |
| 2229180002 | 222918 | Inicio previsto de atención |
| 2229180003 | 222918 | Fin previsto de atención |
| 2229180004 | 222918 | Inicio efectivo de atención |
| 2229180005 | 222918 | Fin efectivo de atención |
| 222919 | 220 | Fechas propias de ActaCentro; agrupador de uso |
| 2229190001 | 222919 | Asignación de la participación |
| 2229190002 | 222919 | Inicio previsto de participación |
| 2229190003 | 222919 | Fin previsto de participación |
| 2229190004 | 222919 | Inicio efectivo de participación |
| 2229190005 | 222919 | Fin efectivo de participación |
| 222920 | 220 | Fechas propias de ActaBuque; agrupador de uso |
| 2229200001 | 222920 | Asignación del Buque |
| 2229200002 | 222920 | Inicio del periodo asignado |
| 2229200003 | 222920 | Fin del periodo asignado |
| 2229200004 | 222920 | Finalización de la asignación |

222917/222918/222919 distinguen asignación, previsión y participación/atención efectiva del elemento asociado; no horas impartidas o recibidas por analogía. 222920 distingue asignación, periodo asignado y finalización, sin representar uso físico del Buque. No Fecha obligatoria por cada hoja, agrupador como valor final, unicidad por Tipo o emparejamiento de episodios distintos. Fuentes, precisión y contexto de Fecha/DC-018 se conservan; desconocido no instante fabricado.

Buque.fechas_tecnicas reutiliza **222600**, padre explícito **220**, y 2226000001 ultima_revision, 2226000002 proxima_revision, 2226000003 mantenimiento, 2226000004 varada, 2226000005 seguro y 2226000006 itb. Son antecedentes temporales propios, no cobertura, resultado favorable o requisito de revisión universal. No nuevas hojas técnicas por analogía. Los cinco usos temporales completos aparecen junto a las fichas de fuente/guía para copiar sin búsquedas cruzadas.

### 40.3. Correspondencias del perfil y límites

| Clase y uso | Grupo | Multiplicidad de selección |
|---|---|---|
| ActaInstructor.funcion | 211401 | 0..1 |
| AlumnoActaInstructor.funcion_individual | 211401 | 0..1 |
| ActaCentro.funcion | 211510 | 1 |
| ActaBuque.uso_previsto | 221000 | 0..1 |
| ActaBuque.estado_asignacion | 200021 | 0..1 |
| Buque.tipo_buque | 301000 | 0..1 |
| Buque.uso_descriptivo | 301001 | 0..1 |
| Buque.propulsion | 301100 | 0..1 |
| Buque.estado_operativo | 304000 | 0..1 |
| Buque.equipamiento_seguridad | 302000 | 0..* |
| Buque.equipamiento_navegacion | 302001 | 0..* |
| Buque.equipamiento_fondeo | 302002 | 0..* |
| Buque.equipamiento_adicional | 302100 | 0..* |
| Buque.areas_tecnicas | 303100 | 0..* |
| ActaInstructor.fechas_participacion | 222917 | 0..* Fechas propias |
| AlumnoActaInstructor.fechas_atencion | 222918 | 0..* Fechas propias |
| ActaCentro.fechas_participacion | 222919 | 0..* Fechas propias |
| ActaBuque.fechas_asignacion | 222920 | 0..* Fechas propias |
| Buque.fechas_tecnicas | 222600 | 0..* Fechas propias |

301000/301001/301100/304000 conservan naturaleza, uso descriptivo, propulsión y situación operativa contextual, sin obligatoriedad universal de alta o capacidad deducida. Las categorías estructurales históricas mezclan dimensiones: sólo opción pertinente, no descripción exhaustiva o equivalencias automáticas. 221000 describe uso previsto de la asignación, no naturaleza ni utilización efectiva.

302000/302001/302002/302100 y 303100 conservan categorías descriptivas de equipamiento/áreas técnicas en conjuntos opcionales de Tipo, no inventario físico, cantidades, estado de unidades, inspecciones o mantenimiento ejecutado. El nombre obligatorio histórico no crea una norma exigible para todo Buque. Si una operación necesita evidencia concreta deberá diseñar y conservar esa información antes de declarar aptitud; no basta seleccionar una hoja. 303000 sigue reservado al procedimiento responsable de mantenimiento.

No recodificación de los usos de otras vistas ya cerradas. Repertorio inicial ampliable conforme a Configuracion/DC-031. seleccionar opción disponible no acredita admisibilidad o permiso. RF-000/DOM-002 conservan su revisión global independiente.

## 41. Clasificación y Fechas de base física — DC-021

**Definición del uso:** Concreta la propuesta existente clase-base-buque de §13.5 mediante 313200 y añade uso temporal 222921. No recodifica otros repertorios ni crea puertos, datos, permisos o comportamiento por etiqueta. Códigos nuevos sin colisión exacta con catálogo vigente y seis fuentes históricas de clases recorridas.

### 41.1. Clasificación de base

| Código | Padre explícito | Nombre / significado |
|---|---|---|
| 313200 | 310 | Clase de base física de Buque; agrupador de uso |
| 3132000001 | 313200 | puerto |
| 3132000002 | 313200 | marina |
| 3132000003 | 313200 | instalacion |
| 3132000004 | 313200 | almacen |
| 3132000005 | 313200 | ubicacion_terrestre |
| 3132000006 | 313200 | centro_coincidente |
| 3132000007 | 313200 | otro_lugar_descrito |

Procedencia: DOM-003 §9.4, RF-REC-004/RN-REC-007, CU-059 y propuesta clase-base-buque de §13.5. BuqueBase.clase_base se representa por asociación hacia Tipo **0..1**, sin clasificación obligatoria o inicial por defecto. Concreción numérica de la propuesta, no un segundo grupo paralelo. No usar 313100 de servicios disponibles o 211510 de función académica de Centro como equivalentes.

Las opciones son descriptivas del contexto, no categorías físicas exhaustivas o necesariamente excluyentes en todos sus significados. Elegir la pertinente al papel singular; otro_lugar_descrito requiere ubicación suficiente, no elude condición exigible o desconocimiento esencial. centro_coincidente sólo expresa coincidencia física y no identifica un Centro, define cardinalidades o cambia referencia organizativa. No capacidad, validez o disponibilidad por categoría.

### 41.2. Fechas de aplicabilidad

| Código | Padre explícito | Nombre / significado |
|---|---|---|
| 222921 | 220 | Fechas de aplicabilidad de BuqueBase; agrupador de uso |
| 2229210001 | 222921 | Inicio de aplicabilidad de la base |
| 2229210002 | 222921 | Fin de aplicabilidad de la base |

BuqueBase.fechas_aplicacion es 0..* de Fecha, cada una de un único elemento asociado. Grupo, padre y dos opciones figuran junto a su ficha en fuente/guía, con código de uso dentro de su descripción. Agrupadores no se seleccionan como valores finales ni Initial value. No obligación de una Fecha de cada opción, unicidad por Tipo, emparejamiento de episodios distintos o precisión inventada.

Tipo de Fecha, naturaleza/precisión/fuente y clase de base son dimensiones diferentes. Un límite futuro puede corresponder a aplicabilidad sustentada, sin demostrar cambio físico o crear EventoCalendario. Periodo abierto sólo cuando esté sustentado: ausencia de fin no distingue final abierto conocido de desconocimiento. fin_abierto/contexto_temporal expresan esa distinción del episodio, sin reglas ejecutadas. Cuando falte información temporal esencial no se declara conservación íntegra o admisibilidad.

### 41.3. Selección y fronteras

| Uso | Representación | Grupo / contexto | Multiplicidad |
|---|---|---|---|
| BuqueBase.clase_base | Asociación hacia Tipo | 313200, clase descriptiva de ubicación | 0..1 |
| BuqueBase.fechas_aplicacion | Tipo de cada Fecha asociada | 222921, inicio/fin del episodio | 0..* |
| BuqueBase.direcciones | Colección derivada de Direccion | Clasificación propia de Direccion en DC-025, sin nueva rama por este perfil | 0..* |

Selección contextual según Configuracion/DC-031 y reglas responsables, sin nivel fijo por dígitos o lista cerrada. No renumerar identidad de hojas existentes ni crear capacidad por una opción admitida en catálogo. Direccion conserva su único elemento asociado, sin herencia de Contacto o instancia compartida con Centro. Simultaneidad y relación específica Base–Centro conservan límites del dominio; el catálogo no decide cardinalidad, reglas de concurrencia o localización efectiva. No se modifican RF-000/DOM-002 o funciones de ActaCentro por esta concreción.

## 42. Lugares de práctica y tramos de realización — DC-022

**Definición del uso:** Concreta los usos existentes de LugarPractica y los usos contextuales de modalidad/seguimiento de realización. añade naturaleza descriptiva de tramo, dos grupos de Fecha y una opción terrestre explícita. Códigos nuevos sin colisión exacta con catálogo vigente y seis fuentes históricas de clases recorridas. Sin datos cargados, nivel fijo, permiso o comportamiento por opción.

### 42.1. Clasificaciones de lugar y tramo

| Código | Padre explícito | Significado |
|---|---|---|
| 3130000008 | 313000 | ubicacion_terrestre: localización terrestre admitida por su contexto, sin forzar una categoría marítima |
| 211320 | 210 | Naturaleza descriptiva de TramoActaPractica; agrupador de uso |
| 2113200001 | 211320 | sesion |
| 2113200002 | 211320 | singladura |
| 2113200003 | 211320 | guardia |
| 2113200004 | 211320 | componente_teorico |
| 2113200005 | 211320 | componente_practico |
| 2113200006 | 211320 | simulacion |
| 2113200007 | 211320 | otro_componente |

Procedencia: DOM-003 §8.7 enumera sesión, singladura, guardia, componentes teóricos/prácticos y simulación como partes que pueden necesitar identidad; CU-065/DOM-003 §9.11 admiten lugares terrestres y otros contextos, sin restricción marítima universal. Otro componente exige identidad/fundamento suficiente. Las categorías pueden expresar dimensiones solapadas: elegir la pertinente, sin pretender exhaustividad o exclusión universal, ni crear tramo por cada hoja.

LugarPractica.tipo_ubicacion usa 313000 (siete opciones previas y terrestre); infraestructura usa 313001 (cinco iniciales) y servicios_declarados usa 313100 (seis iniciales). Clasificación de servicios no es inventario físico, reserva o disponibilidad suficiente. Función/lugar concreto no se deduce de etiqueta; los repertorios pueden ampliarse conforme al contexto.

TramoActaPractica.modalidad_prevista y modalidad_efectiva usan 211310 cuando la opción sea pertinente para la parte, preservando sus seis opciones iniciales y dimensiones históricas diferentes. No valor automático desde el padre, previsión convertida en hecho o descripción exhaustiva mediante una sola hoja. Estado usa 200005 como seguimiento contextual de realización de esa parte; planificada, realizada, pendiente, anulada y revisada no son Resultado de alumno, autorización, completitud del conjunto o validación universal. No transiciones ejecutadas por el catálogo.

### 42.2. Fechas de condiciones y hechos del tramo

| Código | Padre explícito | Significado |
|---|---|---|
| 222922 | 220 | Fechas propias de LugarPractica: fechas_condiciones; agrupador de uso |
| 2229220001 | 222922 | Inicio de aplicabilidad de condiciones del lugar |
| 2229220002 | 222922 | Fin de aplicabilidad de condiciones del lugar |
| 222923 | 220 | Fechas propias de TramoActaPractica: fechas_tramo; agrupador de uso |
| 2229230001 | 222923 | Inicio previsto del tramo |
| 2229230002 | 222923 | Fin previsto del tramo |
| 2229230003 | 222923 | Inicio efectivo del tramo |
| 2229230004 | 222923 | Fin efectivo del tramo |

222922 delimita aplicabilidad de condiciones generales conocidas del lugar cuando necesiten temporalidad, no fechas de práctica, reserva o comunicación. Cada Fecha debe conservar contexto suficiente para interpretar a qué condición se refiere. Un fin ausente no prueba vigencia indefinida o disponibilidad. 222923 distingue previsión y ejecución propias del tramo, sin Fechas heredadas, horas individuales o evento automático.

Ambos usos muestran código, padre y opciones junto a su ficha. No agrupador como valor final, Initial value, nivel fijo, una Fecha de cada opción obligatoria, unicidad por Tipo o comparación de episodios/precisiones incompatibles. Fecha conserva naturaleza/fuente/precisión/contexto de DC-018; el código no resuelve emparejamiento, cómputo o historia.

### 42.3. Correspondencias y admisión contextual

| Uso | Grupo | Selección |
|---|---|---|
| LugarPractica.tipo_ubicacion | 313000 | 0..1 |
| LugarPractica.infraestructura | 313001 | 0..1 |
| LugarPractica.servicios_declarados | 313100 | 0..* |
| TramoActaPractica.naturaleza_tramo | 211320 | 0..1 |
| TramoActaPractica.modalidad_prevista | 211310 | 0..1 |
| TramoActaPractica.modalidad_efectiva | 211310 | 0..1 |
| TramoActaPractica.estado | 200005 | 0..1 |
| LugarPractica.fechas_condiciones | 222922 | 0..* Fechas propias |
| TramoActaPractica.fechas_tramo | 222923 | 0..* Fechas propias |

Configuracion/DC-031 y reglas responsables determinan admisibilidad; opción disponible no facultad universal. Contactos del lugar conservan sus propios usos en DC-025, sin ramas nuevas por cada elemento asociado o copia al tramo. No recodificación de perfiles anteriores ni importación de 222900 de ActaLugarPractica histórico. Identidad/equivalencia, reserva, adecuación, validación de horas, recursos/participantes y recuperación de ubicación histórica conservan fase previa a operaciones dependientes. El catálogo no implanta esos mecanismos.

## 43. Clasificación y Fechas de condiciones de LugarExamen — DC-020

**Definición del uso:** Vincula dos usos iniciales existentes a LugarExamen y añade un uso de Fecha justificado para aplicabilidad de condiciones generales conocidas. Sin recodificación de ramas existentes, carga de datos, permisos o comportamiento por etiqueta.

### 43.1. Clasificaciones existentes

| Uso de LugarExamen | Agrupador existente | Multiplicidad |
|---|---|---|
| tipo_lugar | 312000 | 0..1 Tipo |
| equipamiento_declarado | 312100 | 0..* Tipo |

**Opciones iniciales de 312000, conservadas:**

| Código | Significado |
|---|---|
| 3120000001 | aula |
| 3120000002 | sede |
| 3120000003 | centro colaborador |
| 3120000004 | instalación externa |

**Opciones iniciales de 312100, conservadas:**

| Código | Significado |
|---|---|
| 3121000001 | ordenadores |
| 3121000002 | proyector |
| 3121000003 | pizarra |
| 3121000004 | material_nautico |

Estas categorías descriptivas no identifican Centro, certifican habilitación/oficialidad o acreditan disponibilidad/uso. Equipamiento declarado no es inventario físico, cantidad, propiedad, estado o reserva. Admisión contextual conforme a Configuracion y reglas responsables, sin nivel fijo, una categoría universal obligatoria o agrupador como valor final. No nueva rama por cada lugar.

### 43.2. Temporalidad de condiciones generales

| Código | Padre explícito | Significado |
|---|---|---|
| 222924 | 220 | Fechas propias de LugarExamen: aplicabilidad de condiciones generales conocidas; agrupador de uso |
| 2229240001 | 222924 | Inicio de aplicabilidad de condiciones del lugar de examen |
| 2229240002 | 222924 | Fin de aplicabilidad de condiciones del lugar de examen |

Códigos nuevos comprobados sin colisión exacta con el catálogo vigente y seis fuentes históricas de clases recorridas. No Fechas de Examen, convocatoria, asignación individual, reserva o designación oficial en la ficha general del lugar. Cada Fecha debe permitir identificar condición/episodio, fuente, naturaleza, precisión y contexto. Fin desconocido no es vigencia indefinida; no una Fecha de cada opción obligatoria, unicidad por Tipo o emparejamiento de episodios diferentes. Código, padre y opciones se muestran junto a la ficha de LugarExamen.fechas_condiciones.

No se importa el uso histórico 222900 de ActaLugarExamen. La N:M oficial convocatoria–lugar y la distinción individual asignado/efectivo conservan sus diseños responsables pendientes antes de operaciones dependientes. El catálogo no implanta historia o integridad mediante texto y no acredita capacidad, oficialidad, presentación o Resultado. Las cifras acumuladas antiguas que se conservan en este documento son antecedentes de sus revisiones, no nuevos recuentos recalculados por este añadido.

## 44. Recursos de transporte terrestre y Fechas técnicas — DC-023

**Definición del uso:** Nuevos usos iniciales de diseño actual, sin antecedente de Remolque/Vehiculo en las seis fuentes históricas de clases recorridas. Se añaden agrupaciones/hojas, sin cargas de datos, permisos, fórmulas o validadores ejecutados.

### 44.1. Familia y clasificación descriptiva

| Código | Padre explícito | Significado |
|---|---|---|
| 320 | Sin padre — raíz inicial | Recursos de transporte terrestre; agrupador de navegación/configuración, no clase UML |
| 320000 | 320 | Tipo descriptivo de Vehiculo; agrupador de uso |
| 320100 | 320 | Tipo descriptivo de Remolque; agrupador de uso |
| 3200000001 | 320000 | turismo |
| 3200000002 | 320000 | furgoneta |
| 3200000003 | 320000 | camion |
| 3200000004 | 320000 | todoterreno |
| 3200000005 | 320000 | otro_vehiculo |
| 3201000001 | 320100 | nautico |
| 3201000002 | 320100 | plataforma |
| 3201000003 | 320100 | carga_general |
| 3201000004 | 320100 | otro_remolque |

Vehiculo.tipo_vehiculo y Remolque.tipo_remolque admiten 0..1 Tipo, sin Initial value. Estas categorías iniciales pueden solaparse en dimensiones y no son un catálogo legal/exhaustivo. Elegir la pertinente al uso; otro requiere contexto suficiente. No límites técnicos o permisos por turismo, camión, náutico o plataforma. Clasificación ampliable mediante catálogo/reglas responsables, sin código por etiqueta, rama bajo Buques/Centros por analogía o padre deducido de dígitos.

### 44.2. Fechas técnicas propias

| Código | Padre explícito | Significado |
|---|---|---|
| 222925 | 220 | Remolque.fechas_tecnicas; agrupador de uso |
| 2229250001 | 222925 | Fabricación conocida del recurso |
| 2229250002 | 222925 | Matriculación conocida del recurso |
| 2229250003 | 222925 | Actuación de inspección conocida |
| 2229250004 | 222925 | Límite conocido para inspección |
| 2229250005 | 222925 | Fin conocido de cobertura de seguro |
| 2229250006 | 222925 | Actuación de mantenimiento conocida |
| 222926 | 220 | Vehiculo.fechas_tecnicas; agrupador de uso |
| 2229260001 | 222926 | Fabricación conocida del recurso |
| 2229260002 | 222926 | Matriculación conocida del recurso |
| 2229260003 | 222926 | Actuación de inspección conocida |
| 2229260004 | 222926 | Límite conocido para inspección |
| 2229260005 | 222926 | Fin conocido de cobertura de seguro |
| 2229260006 | 222926 | Actuación de mantenimiento conocida |

Justificación: características, mantenimiento, inspecciones, documentación y vigencia en DOM-003 §§9.7–9.9 y PRC-011/012. Cada Fecha debe identificar hecho/límite y episodio con fuente, naturaleza, precisión y contexto. No una de cada opción obligatoria, unicidad por Tipo, resultado favorable por inspección, ejecución por límite futuro o cobertura suficiente por fin de seguro. No próximos vencimientos calculados por defecto, Fecha de reserva o Desplazamiento en la ficha del recurso. Padre y opciones junto a cada atributo en la fuente/guía.

### 44.3. Contactos y comprobación de códigos

Ambas clases reutilizan el uso existente Direccion.tipo_direccion 140000, sólo con opciones pertinentes y admisibles al contexto. No una rama por propietario; una función no contemplada exige extensión responsable, sin seleccionar etiqueta falsa. No se amplía por analogía la admisión de Email/Telefono ni se crea un cargo personal o una fecha de puesto por este perfil.

Los 26 códigos nuevos —familia, agrupadores y hojas— se han comprobado sin colisión exacta contra este catálogo vigente y las seis fuentes históricas de clases. Las magnitudes de recurso y parejas no se calculan o verifican por código; la conservación de evidencia, integridad e historia mantienen sus diseños responsables antes de operaciones dependientes. Los recuentos acumulados antiguos conservan su carácter de antecedente, sin afirmar otro total global por añadir esta sección.

## 45. Localizaciones, funciones y Fechas de desplazamientos — DC-024

Ampliación compatible del catálogo inicial para la fuente/guía DC-024 1.2 y DOM-003 1.38 §24. **34 códigos nuevos** (seis agrupadores y 28 hojas) sin colisión exacta en el catálogo vigente leído y seis fuentes históricas identificadas. No datos cargados ni capacidades ejecutadas. Nuevos códigos de diseño, sin atribución al histórico. Raíces existentes 100/200/220 conservadas: no inferir parentesco de dígitos.

**Uso/agrupador 200022 — Estados de Desplazamiento. Padre explícito: 200.**

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2000220001 | en_preparacion | Preparación del traslado, sin validación o asignación implícita. |
| 2000220002 | previsto | Previsión conservada, sin realización demostrada. |
| 2000220003 | en_curso | Inicio efectivo sustentado, sin finalización inferida. |
| 2000220004 | realizado_parcial | Realización parcial conocida y sustentada. |
| 2000220005 | realizado_completo | Realización completa sustentada en su alcance. |
| 2000220006 | cancelado | Cancelación conservada sin borrar hechos efectivos anteriores. |
| 2000220007 | no_realizado | No realización conocida con fundamento; no simple ausencia de evidencia. |

Agrupador no seleccionable como valor final ni valor inicial. Catálogo ampliable bajo su política de selección; no una instancia obligatoria de cada opción ni unicidad por Tipo.

**Uso/agrupador 200023 — Estados de DesplazamientoPersona. Padre explícito: 200.**

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2000230001 | pendiente | Tratamiento de la participación pendiente, sin ausencia efectiva inferida. |
| 2000230002 | en_curso | Participación iniciada con hechos suficientes. |
| 2000230003 | finalizada | Participación concluida en su alcance; no finalización del traslado. |
| 2000230004 | retirada | Retirada de la participación conservando previsión y hechos anteriores. |

Agrupador no seleccionable como valor final ni valor inicial. Catálogo ampliable bajo su política de selección; no una instancia obligatoria de cada opción ni unicidad por Tipo.

**Uso/agrupador 220100 — Funciones contextuales de DesplazamientoPersona. Padre explícito: 220.**

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2201000001 | conductor | Función contextual; no habilitación, capacidad o autorización acreditada. |
| 2201000002 | responsable_transporte | Responsabilidad contextual del traslado; no Rol de seguridad. |
| 2201000003 | instructor_desplazado | Función de Instructor desplazado cuando corresponda; la etiqueta no crea Instructor. |
| 2201000004 | acompanante | Acompañamiento contextual conocido. |
| 2201000005 | apoyo | Apoyo contextual al traslado. |

Agrupador no seleccionable como valor final ni valor inicial. Catálogo ampliable bajo su política de selección; no una instancia obligatoria de cada opción ni unicidad por Tipo.

**Uso/agrupador 140200 — Funciones de Direccion de Desplazamiento. Padre explícito: 100.**

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 1402000001 | origen_previsto | Localización funcional prevista de salida. |
| 1402000002 | destino_previsto | Localización funcional prevista de llegada. |
| 1402000003 | origen_efectivo | Localización funcional de salida efectiva conocida. |
| 1402000004 | destino_efectivo | Localización funcional de llegada efectiva conocida. |

Agrupador no seleccionable como valor final ni valor inicial. Catálogo ampliable bajo su política de selección; no una instancia obligatoria de cada opción ni unicidad por Tipo.

**Uso/agrupador 222927 — Desplazamiento.fechas_traslado. Padre explícito: 220.**

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2229270001 | Salida prevista | Momento previsto de salida. |
| 2229270002 | Llegada prevista | Momento previsto de llegada. |
| 2229270003 | Salida efectiva | Hecho temporal de salida conocido. |
| 2229270004 | Llegada efectiva | Hecho temporal de llegada conocido. |

Agrupador no seleccionable como valor final ni valor inicial. Catálogo ampliable bajo su política de selección; no una instancia obligatoria de cada opción ni unicidad por Tipo.

**Uso/agrupador 222928 — DesplazamientoPersona.fechas_participacion. Padre explícito: 220.**

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2229280001 | Inicio previsto de participación | Inicio del periodo propio previsto. |
| 2229280002 | Fin previsto de participación | Fin del periodo propio previsto. |
| 2229280003 | Inicio efectivo de participación | Inicio de intervención conocido. |
| 2229280004 | Fin efectivo de participación | Fin de intervención conocido. |

Agrupador no seleccionable como valor final ni valor inicial. Catálogo ampliable bajo su política de selección; no una instancia obligatoria de cada opción ni unicidad por Tipo.

### 45.1. Correspondencia exacta de usos

| Elemento / función | Uso | Padre |
|---|---|---|
| Desplazamiento.estado | 200022 | 200 |
| DesplazamientoPersona.estado_participacion | 200023 | 200 |
| DesplazamientoPersona.funcion_prevista | 220100 | 220 |
| DesplazamientoPersona.funcion_efectiva | 220100 | 220 |
| Tipo funcional de cada Direccion de Desplazamiento | 140200 | 100 |
| Desplazamiento.fechas_traslado | 222927 | 220 |
| DesplazamientoPersona.fechas_participacion | 222928 | 220 |

### 45.2. Admisión, extensibilidad y conservación

200022/200023 describen conocimiento sustentado, sin transición ejecutada o realización inferida por etiqueta. Un Estado opcional no obliga a inventar uno; su ausencia no demuestra falta de hechos. Las funciones previstas y efectivas comparten repertorio, no valor asignado por defecto. Su selección depende del contexto y no acredita habilitación ni crea Instructor, Rol o puesto organizativo. Una función no prevista puede ser efectiva y las anteriores conservan su significado.

140200 es un repertorio contextual para la **única clasificación funcional principal de Direccion** cuando su elemento asociado sea Desplazamiento, sin segunda asociación funcional o atributo origen/destino paralelo. No ofrece 140000 por defecto cuando la función requerida sea origen/destino previsto/efectivo. Los usos generales y la clasificación opcional de vía se conservan para sus ámbitos. Varias Direcciones del mismo Tipo pueden existir; resolver aplicabilidad y ambigüedad antes del uso, sin UK propietario/Tipo o ruta ordenada por selección.

222927/222928 representan hechos temporales propios, no cuatro Fechas obligatorias ni una única Fecha de cada Tipo. Distinguir episodio, previsión/efectividad, naturaleza, precisión, fuente y contexto. No completar ausencias con timestamps, fecha actual, duración supuesta o periodo laboral de un contacto.

Los agrupadores no son valores finales; selección contextual, visibilidad, extensión y Configuracion efectiva deben concretarse conforme a DOM-004/DC-031 antes de escrituras. Ampliar hojas no implementa nueva capacidad operativa. Renombrar o desactivar hojas no reinterpreta antecedentes. No cargar simultáneamente una opción de cada grupo ni usar un código como campo libre de recursos o personas.

**Condiciones del catálogo:** los 17 aspectos de ARQ-000 §21.18 revisados para propósito, alcance, estructura, coherencia interna/externa, referencias, enlaces, dependencias, terminología, pendientes, ejemplos, estado, versión, fecha, trazabilidad, normas y rutas. Conforme dentro del alcance documental; códigos únicos frente a fuentes contrastadas, padres explícitos y usos diferenciados. Construcción/contraste de DC-024 y selección efectiva antes de escrituras pendientes.

## 46. Clasificaciones, localización y Fechas de EventoCalendario — DC-019

Coordinación de DC-019 0.3/guía 1.2 y DOM-003 1.39 §25. Se conservan 510000/510001/510100/510200 y sus 21 hojas existentes con significado contextual, fijando su padre explícito **500** para estos usos, sin deducir jerarquía de dígitos. **Doce códigos nuevos:** dos agrupadores y diez hojas para Fechas/localizaciones propias, sin colisión exacta detectada en catálogo vigente y seis fuentes históricas. No nuevos códigos de Estado/naturaleza/recurrencia ni datos cargados.

**Uso/agrupador 510000 — Eventos de formación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5100000001 | administrativo |
| 5100000002 | formativo |
| 5100000003 | evaluación |
| 5100000004 | práctica |
| 5100000005 | recordatorio |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; no una instancia obligatoria por opción.

**Uso/agrupador 510001 — Eventos administrativos. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5100010001 | reunion |
| 5100010002 | mantenimiento |
| 5100010003 | festivo |
| 5100010004 | cierre |
| 5100010005 | asamblea |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; no una instancia obligatoria por opción.

**Uso/agrupador 510100 — Modalidades de recurrencia. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5101000001 | unico |
| 5101000002 | diario |
| 5101000003 | semanal |
| 5101000004 | mensual |
| 5101000005 | anual |
| 5101000006 | personalizado |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; no una instancia obligatoria por opción.

**Uso/agrupador 510200 — Situación del evento. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5102000001 | programado |
| 5102000002 | en curso |
| 5102000003 | finalizado |
| 5102000004 | cancelado |
| 5102000005 | aplazado |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; no una instancia obligatoria por opción.

**Uso/agrupador 222929 — EventoCalendario.fechas_planificacion. Padre explícito: 220.**

| Código funcional | Opción inicial |
|---|---|
| 2229290001 | Inicio previsto |
| 2229290002 | Fin previsto |
| 2229290003 | Inicio confirmado |
| 2229290004 | Fin confirmado |
| 2229290005 | Inicio efectivo del contexto del evento |
| 2229290006 | Fin efectivo del contexto del evento |
| 2229290007 | Cancelación |
| 2229290008 | Reprogramación |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; no una instancia obligatoria por opción.

**Uso/agrupador 140300 — Funciones de Direccion de EventoCalendario. Padre explícito: 100.**

| Código funcional | Opción inicial |
|---|---|
| 1403000001 | localizacion_planificada |
| 1403000002 | localizacion_confirmada |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; no una instancia obligatoria por opción.

### 46.1. Correspondencia de uso y política de selección

| Elemento / función | Uso | Padre | Cardinalidad del uso |
|---|---|---|---|
| EventoCalendario.tipo_evento | 510000 o 510001 | 500 | Exactamente un Tipo final admitido |
| EventoCalendario.recurrencia | 510100 | 500 | 0..1 Tipo |
| EventoCalendario.estado | 510200 | 500 | 0..1 Tipo |
| EventoCalendario.fechas_planificacion | 222929 | 220 | 0..* Fecha, cada una con Tipo propio |
| Tipo funcional de Direccion de EventoCalendario | 140300 | 100 | Exactamente un Tipo principal por Direccion |

510002 sigue reservado; no hojas inventadas desde su mención histórica. 511300 conserva las responsabilidades de comunicación y no clasifica Estado de EventoCalendario. Las dos ramas de naturaleza admitidas se resuelven por significado; no seleccionar dos valores simultáneos por solapamiento nominal. La hoja recordatorio no crea la clase Recordatorio y mantenimiento no acredita ejecución.

Recurrencia no ejecuta planificador ni genera automáticamente ocurrencias/avisos; la Configuracion efectiva se resuelve según DC-031 y la política del parámetro correspondiente. No Initial value fijo o unico deducido de una ausencia sin resolución. Estado describe conocimiento sustentado del evento sin reinterpretar el hecho originario o ejecutar transiciones y comunicaciones.

140300 se utiliza dentro de la única clasificación funcional principal de Direccion para su propietario EventoCalendario, sin segunda asociación funcional. Múltiples Direcciones del mismo Tipo son admisibles con contexto suficiente; no principalidad o selección automática, UK propietario/Tipo o copia del lugar efectivo de otra actividad. Los tipos generales y los demás propietarios conservan sus usos.

222929 conserva hechos propios del evento con naturaleza, precisión, fuente y episodio, sin una Fecha por hoja obligatoria o unicidad por Tipo. No reemplaza Fechas de ActaPractica, convocatoria, Desplazamiento u otro hecho planificado. Reprogramaciones y versiones necesitan contexto/secuencia recuperables; no se implementan por acumular Fechas sin relación interpretable.

Agrupadores no son valores finales. Selección, visibilidad, extensión y Configuracion efectiva deben concretarse conforme a DOM-004/DC-031 antes de escrituras; ampliar hojas no implementa una capacidad operativa. Desactivar/renombrar opciones no reinterpreta antecedentes. Las nuevas hojas son diseño actual, no recuperación de códigos históricos de calendario o actas.

## 47. Clasificación y Fechas de comunicaciones — DC-026

Coordinación de DC-026 0.3/guía 1.1 y DOM-003 1.40 §26. **55 códigos nuevos, siete agrupadores y 48 hojas**, sin colisión exacta en el catálogo vigente y seis fuentes históricas contrastadas. Diez hojas concretan los resúmenes ya admitidos de Recordatorio; no se atribuyen a una tabla histórica inexistente. 511100/511200/510100 y las ramas 512000–512003 se conservan, con padre explícito 500 en estos usos; no jerarquía inferida de dígitos. Nuevos usos de Fecha con padre 220. Sin carga de datos o capacidades ejecutadas.

**Uso/agrupador 511400 — Clases funcionales de comunicación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5114000001 | matricula |
| 5114000002 | pagos |
| 5114000003 | examenes |
| 5114000004 | practicas |
| 5114000005 | actas |
| 5114000006 | titulos |
| 5114000007 | sistema |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 511500 — Estado general de Notificacion. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5115000001 | borrador |
| 5115000002 | pendiente |
| 5115000003 | programada |
| 5115000004 | en_curso |
| 5115000005 | finalizada |
| 5115000006 | cancelada |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 511600 — Estado individual de comunicación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5116000001 | pendiente |
| 5116000002 | programada |
| 5116000003 | en_curso |
| 5116000004 | cancelada |
| 5116000005 | finalizada |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 511700 — Resultado individual de comunicación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5117000001 | realizado |
| 5117000002 | no_realizado |
| 5117000003 | indeterminado |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 511100 — Canales de comunicación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5111000001 | email |
| 5111000002 | telefono |
| 5111000003 | whatsapp |
| 5111000004 | sms |
| 5111000005 | push |
| 5111000006 | correo_postal |
| 5111000007 | presencial |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 511200 — Prioridad de comunicación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5112000001 | baja |
| 5112000002 | normal |
| 5112000003 | alta |
| 5112000004 | urgente |
| 5112000005 | critica |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 510100 — Modalidad de recurrencia. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5101000001 | unico |
| 5101000002 | diario |
| 5101000003 | semanal |
| 5101000004 | mensual |
| 5101000005 | anual |
| 5101000006 | personalizado |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 512000 — Finalidad contextual de Recordatorio. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5120000001 | aviso_caducidad_acta |
| 5120000002 | aviso_convocatoria_examen |
| 5120000003 | aviso_modulo_aprobado |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 512001 — Finalidad contextual de Recordatorio. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5120010001 | aviso_expedicion_titulo |
| 5120010002 | aviso_caducidad_titulo |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 512002 — Finalidad contextual de Recordatorio. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5120020001 | aviso_practica_programada |
| 5120020002 | aviso_examen_practico |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 512003 — Finalidad contextual de Recordatorio. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5120030001 | cumpleanos |
| 5120030002 | aniversario |
| 5120030003 | recordatorio |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 222930 — Fechas propias de Notificacion. Padre explícito: 220.**

| Código funcional | Opción inicial |
|---|---|
| 2229300001 | Generación conocida |
| 2229300002 | Programación general |
| 2229300003 | Cancelación general |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 222931 — Fechas propias de NotificacionDestinatario. Padre explícito: 220.**

| Código funcional | Opción inicial |
|---|---|
| 2229310001 | Materialización |
| 2229310002 | Programación individual |
| 2229310003 | Intento de comunicación |
| 2229310004 | Envío conocido |
| 2229310005 | Entrega conocida |
| 2229310006 | Lectura conocida |
| 2229310007 | Confirmación conocida |
| 2229310008 | Resultado conocido |
| 2229310009 | Cancelación individual |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 222932 — Fechas propias de Recordatorio. Padre explícito: 220.**

| Código funcional | Opción inicial |
|---|---|
| 2229320001 | Planificación de actuación |
| 2229320002 | Activación conocida |
| 2229320003 | Generación conocida de aviso |
| 2229320004 | Cancelación |
| 2229320005 | Fin de aplicabilidad |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

### 47.1. Correspondencia exacta de usos

| Elemento / función | Uso | Padre |
|---|---|---|
| PlantillaNotificacion.tipo_comunicacion y Notificacion.tipo_comunicacion | 511400 | 500 |
| Notificacion.estado_notificacion | 511500 | 500 |
| NotificacionDestinatario.estado_comunicacion | 511600 | 500 |
| NotificacionDestinatario.resultado_comunicacion | 511700 | 500 |
| Canal sugerido de plantilla, previsto/efectivo individual y canales de reglas personales | 511100 | 500 |
| Notificacion.prioridad y prioridad personal admitida | 511200 | 500 |
| Recordatorio.finalidad | 512000, 512001, 512002 o 512003 | 500 |
| Recordatorio.recurrencia | 510100 | 500 |
| Notificacion.fechas_comunicacion | 222930 | 220 |
| NotificacionDestinatario.fechas_destinatario | 222931 | 220 |
| Recordatorio.fechas_recordatorio | 222932 | 220 |

### 47.2. Adaptación de referencias anteriores

511000–511006 conservan procedencia de las categorías resumidas; para estas fichas se concreta la clasificación funcional común bajo 511400, sin escoger agrupadores como hojas o inventar una tabla antigua. No se ofrecen simultáneamente dos códigos para el mismo significado del uso.

| Hoja histórica de 511300 | Tratamiento actual, con contexto y hechos suficientes |
|---|---|
| borrador | Estado general borrador 5115000001; no estado individual fabricado |
| pendiente | General 5115000002 o individual 5116000001 según responsabilidad, sin equivalencia automática |
| programada | General 5115000003 o individual 5116000002 según hecho conservado |
| enviada | Hecho individual de envío, Fecha 2229310004 cuando corresponda; no resultado de entrega o estado general común a todos |
| fallida | Error/resultado individual según conocimiento y alcance; no no_realizado por simple incertidumbre |
| cancelada | General 5115000006 o individual 5116000004 según contexto; conserva hechos anteriores |
| leida | Hecho individual con evidencia y Fecha 2229310006; no Estado general o resultado universal |

222901 conserva evidencia histórica de programación/envío y su sentido de §12.5. Para el perfil concreto actual se seleccionan 222930/222931/222932 según propietario/hecho; no copiar el envío individual a la Notificacion general o escoger dos códigos para un mismo hecho por coexistir ramas. Los demás usos previos de catálogo no cambian por arrastre.

### 47.3. Selección y extensión

Agrupadores no son valores finales, prioridad de envío o Initial value. Opciones contextuales ampliables conforme a sus fuentes y Configuracion; ampliar un canal no implementa un proveedor. Padre explícito de cada hoja es el agrupador de su tabla; no se deduce de longitud/prefijo. Las listas de canales describen capacidades candidatas, no disponibilidad técnica o autorización acreditadas.

Estados generales e individuales permanecen obligatorios desde las instancias que los requieren; resultado y canal efectivo opcionales hasta ser aplicables. La preferencia de Persona no altera el maestro Tipo, Configuracion superior o una comunicación anterior. Sus códigos contenidos en reglas se validan con el contrato lógico de DC-026, sin nuevas asociaciones estructurales por cada entrada.

Fechas funcionales con fuente, precisión, naturaleza y episodio, sin una por hoja obligatoria ni unicidad por Tipo. Varias Fechas de intento no sustituyen historia de canal/destino/contenido/resultado. Resolver representación histórica suficiente y validador/selección antes de operaciones; este documento no acredita su ejecución.

## 48. Catálogo coordinado del núcleo económico — DC-027

Se concretan los usos operativos de esta preparación; las propuestas y referencias económicas anteriores conservan su procedencia, con este apartado como precisión vigente para DC-027. Padres explícitos por uso, sin derivar jerarquía de longitud numérica o agrupador elegido como hoja. No se crean instancias de Tipo en el sistema por redactar tablas.

**Uso/agrupador 410000 — Naturaleza de ApunteContable. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4100000001 | ingreso |
| 4100000002 | gasto |
| 4100000003 | devolucion |
| 4100000004 | traspaso |
| 4100000005 | ajuste |
| 4100000006 | anulacion |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 410100 — Concepto económico de ApunteContable. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4101000001 | matricula |
| 4101000002 | material |
| 4101000003 | examen |
| 4101000004 | titulo |
| 4101000005 | renovacion |
| 4101000006 | practicas_extra |
| 4101000007 | otros_ingresos |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 410101 — Concepto económico de ApunteContable. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4101010001 | pago_instructor |
| 4101010002 | mantenimiento_buque |
| 4101010003 | combustible |
| 4101010004 | seguro |
| 4101010005 | material_didactico |
| 4101010006 | alquiler |
| 4101010007 | servicios_luz_agua |
| 4101010008 | impuestos |
| 4101010009 | otros_gastos |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 410102 — Concepto económico de ApunteContable. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4101020001 | error |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 410103 — Concepto económico de ApunteContable. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4101030001 | normal |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 410104 — Concepto económico de ApunteContable. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4101040001 | error |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 410105 — Concepto económico de ApunteContable. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4101050001 | error |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 410200 — Forma de Pago. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4102000001 | efectivo |
| 4102000002 | transferencia |
| 4102000003 | tarjeta |
| 4102000004 | bizum |
| 4102000005 | domiciliacion |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 410300 — Estado de ApunteContable. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4103000001 | pendiente |
| 4103000002 | confirmado |
| 4103000003 | conciliado |
| 4103000004 | anulado |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 413100 — Motivo de ApunteCausante. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4131000001 | pago_matricula |
| 4131000002 | pago_practicas |
| 4131000003 | pago_examen |
| 4131000004 | expedicion_titulo |
| 4131000005 | devolucion |
| 4131000006 | reparto_docencia |
| 4131000007 | mantenimiento_buque |
| 4131000008 | alquiler_instalacion |
| 4131000009 | ajuste_contable |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 413200 — Función de ApunteCausante. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4132000001 | pagador |
| 4132000002 | beneficiario |
| 4132000003 | origen |
| 4132000004 | destino |
| 4132000005 | responsable |
| 4132000006 | relacionado |
| 4132000007 | principal |
| 4132000008 | secundario |
| 4132000009 | imputacion |
| 4132000010 | recurso |
| 4132000011 | contexto |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 414000 — Concepto de ObligacionEconomica. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4140000001 | precio_curso |
| 4140000002 | practicas |
| 4140000003 | actividad_adicional |
| 4140000004 | documentacion |
| 4140000005 | material |
| 4140000006 | servicios |
| 4140000007 | tasa_oficial |
| 4140000008 | examen |
| 4140000009 | otro_concepto_justificado |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 200024 — Estado de ObligacionEconomica. Padre explícito: 200.**

| Código funcional | Opción inicial |
|---|---|
| 2000240001 | pendiente |
| 2000240002 | parcialmente_satisfecha |
| 2000240003 | satisfecha |
| 2000240004 | ajustada |
| 2000240005 | anulada |
| 2000240006 | no_exigible |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 200025 — Validación de Pago. Padre explícito: 200.**

| Código funcional | Opción inicial |
|---|---|
| 2000250001 | pendiente |
| 2000250002 | validado |
| 2000250003 | no_validado |
| 2000250004 | indeterminado |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 200026 — Estado de PagoObligacion. Padre explícito: 200.**

| Código funcional | Opción inicial |
|---|---|
| 2000260001 | aplicada |
| 2000260002 | rectificada |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 222933 — Fechas propias de ObligacionEconomica. Padre explícito: 220.**

| Código funcional | Opción inicial |
|---|---|
| 2229330001 | Generación de obligación |
| 2229330002 | Exigibilidad |
| 2229330003 | Vencimiento |
| 2229330004 | Ajuste de obligación |
| 2229330005 | Anulación de obligación |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 222934 — Fechas propias de Pago. Padre explícito: 220.**

| Código funcional | Opción inicial |
|---|---|
| 2229340001 | Realización conocida del Pago |
| 2229340002 | Acreditación conocida |
| 2229340003 | Validación del Pago |
| 2229340004 | Devolución conocida |
| 2229340005 | Regularización conocida |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 222935 — Fechas propias de PagoObligacion. Padre explícito: 220.**

| Código funcional | Opción inicial |
|---|---|
| 2229350001 | Aplicación del importe |
| 2229350002 | Rectificación de aplicación |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

**Uso/agrupador 222936 — Fechas propias de ApunteContable. Padre explícito: 220.**

| Código funcional | Opción inicial |
|---|---|
| 2229360001 | Hecho económico interno |
| 2229360002 | Registro contable funcional |
| 2229360003 | Rectificación contable |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables conforme al significado del uso; no estados automáticos o capacidades ejecutadas por elegir una hoja.

### 48.1. Correspondencias y excepciones

200002 permanece como evidencia de una mezcla histórica; no alimenta simultáneamente obligación, Pago y aplicación. Los tres usos preparados 200024/200025/200026 conservan responsabilidades independientes. El estado económico agregado de AlumnoActa/Acta se determina desde hechos y no se ofrece como selector autoritativo universal.

410200 conserva cinco medios iniciales para Pago. **4102000006 exento** queda fuera de este uso; su referencia histórica no se borra y exige fundamento de no exigencia en obligación, no Pago ficticio. 410300 se aplica opcionalmente al apunte, sin sustituir hechos de anulación/rectificación. 411000 y 200004 mantienen sus responsabilidades de cuenta/factura y no se copian como estado del apunte.

Naturaleza 410000 y concepto 410100–410105 deben ser compatibles; no escoger agrupadores como valores ni ofrecer automáticamente cualquier concepto bajo cualquier naturaleza. 414000 concreta concepto de obligación con independencia del eventual ingreso/gasto interno. Las extensiones de cargo, anticipo, compensación, retribución u otros significados necesitan definir su alcance antes de ofrecerlas como nuevas hojas; las menciones funcionales no son valores iniciales inventados.

413000 no se recupera como tipoCausante redundante. 413100 conserva motivo, 413200 función; sus seis opciones históricas se mantienen y se añaden cinco hojas contextualizadas: principal, secundario, imputacion, recurso, contexto. Con varios causantes exactamente uno es principal; no booleano paralelo, principal por orden del dibujo o reparto 100% implícito.

Las seis referencias históricas 222500 se redistribuyen por dueño del hecho: fecha_apunte a 222936 según hecho/registro, fecha_pago/fecha_cobro al Pago pertinente 222934, vencimiento a obligación 222933, devolución al hecho nuevo y sus antecedentes, fecha_factura al Documento cuando proceda. No migración mecánica ni doble oferta del mismo hecho con códigos históricos y nuevos. Aplicación tiene sus Fechas propias 222935. ApunteCausante no recibe una colección de Fecha por analogía.

### 48.2. Condiciones de uso e interpretación

#### Importe, moneda y aplicación

ObligacionEconomica conserva la exigencia; Pago el hecho de entrega/recepción o acreditación; PagoObligacion su distribución; ApunteContable el movimiento interno. Ni una etiqueta pagado, ni un justificante, ni la existencia de apunte demuestran satisfacción total. La exención o no exigencia necesita fundamento: **4102000006 exento no es una forma admisible de Pago en este perfil** y no genera Pago ficticio. Su procedencia histórica se conserva.

Los importes son decimales exactos conceptuales, sin fijar precisión/escala SQL. Pago e importe aplicado son magnitudes positivas cuando determinados; una obligación conocida puede tener importe cero si se fundamenta; los componentes de apunte son magnitudes no negativas con dirección/efecto expresos en contexto_importes y contexto_rectificacion. No usar signo negativo improvisado para devoluciones, gastos o correcciones ni inferir signo universal desde una hoja. No Initial value cero o EUR. Moneda obligatoria para interpretar cantidades; ausencia de importe en obligación/Pago expresa desconocimiento permitido y exige condiciones/acreditación suficientes, sin ejecutar aplicaciones hasta conocer el importe disponible y exigible.

Antes de operaciones de cálculo o aplicación: cerrar representación canónica de moneda, escala y redondeo, dirección/efectos por naturaleza, componentes e impuestos admitidos, validación y política de importes cero, compatibilidad entre concepto y naturaleza y reglas de límites. El UML no implementa cálculos, tributación, facturación, doble partida, conciliación bancaria o transferencia de fondos. Una conversión entre monedas exige representación de origen/destino, criterio, tasa y precisión con hechos recuperables antes de admitirla; esta preparación no crea un subsistema de cambio ni suma monedas distintas.

Para aplicaciones ordinarias de misma moneda, positivas y efectivas, la suma de aplicaciones vigentes del Pago no excede su importe disponible y la suma destinada a una obligación respeta su exigencia conforme a hechos aplicables. No sobreaplicar por guardar filas por separado; determinar conjunto y concurrencia antes de escribir. Devoluciones, ajustes y compensaciones exigen interpretar sus efectos y antecedentes antes de recalcular: no restar automáticamente toda aplicación marcada rectificada ni sumar dos veces el efecto nuevo y el anterior. No se fija unicidad universal Pago–obligación: varios episodios pueden relacionar la misma pareja sin duplicado accidental. Datos preliminares corregibles sólo mientras las reglas lo admitan y no constituyan hecho consolidado.

Importe base, impuestos y total de apunte se conservan como datos conocidos, no tres saldos independientes. contexto_importes explica su base/componentes y coherencia. Un impuesto ausente no equivale a cero; si la operación necesita un total calculado y faltan sus componentes o reglas, debe resolverlos primero. El total conocido no se reconstruye desde configuración fiscal actual. Retribución se vincula a la participación concreta que la justifica mediante causante, no únicamente al Instructor global.

#### Causantes, principalidad y reparto sin doble cómputo

Un apunte tiene uno o más causantes; con varios, exactamente uno tiene funcion_causante principal **4132000007**. Los restantes usan secundario, imputación, recurso, contexto u otras funciones admitidas. Con uno, se interpreta como único causante sin exigir booleano; principal puede utilizarse cuando corresponda. La naturaleza del elemento se conoce desde la referencia controlada pendiente, sin recuperar tipoCausante o es_principal por rutina. Función y motivo son diferentes, y un sujeto puede desempeñar más de una función mediante relaciones contextuales justificadas, sin sumar por ello dinero adicional.

Conservar directamente Acta, ActaPractica, Desplazamiento, Buque, Vehiculo, Remolque, participación, Pago, obligación, Documento, Empresa/Centro u otros causantes admitidos cuando sea necesario, aunque exista ruta indirecta. Un gasto de combustible puede vincular Desplazamiento como principal, Vehiculo como recurso y Acta como imputación; sigue siendo un apunte. No sumar el importe completo por cada enlace ni mezclar unión de contextos con reparto cuantitativo.

porcentaje_distribucion e importe_asociado sólo tienen sentido con base_reparto, contexto_reparto y fundamento suficientes. Cada conjunto identifica una dimensión y base monetaria; distinguir reparto parcial de completo. Porcentaje entre 0 y 100; en un reparto cuantitativo ordinario no superpuesto la suma no supera 100 ni la base, y si se declara completo la cubre según redondeo definido. Cuando se conocen ambos, importe y porcentaje son coherentes con la base. Dos repartos alternativos —p. ej. por Acta y por Centro— no se suman entre sí. Las referencias meramente contextuales no consumen porcentaje. Si se necesita reparto superpuesto o reglas distintas, cerrar su contrato antes del uso. No elegir primer causante por orden de dibujo, principalidad implícita por creación o 100% por defecto.

#### Sujetos, referencias e histórico

Origen, obligado, beneficiario, pagador efectivo, destinatario y causante se distinguen. AlumnoActa es un contexto posible, no sujeto universal; la asociación conserva 0..1 en su extremo. Registrar Pago sin obligación previa es admisible; Pago puede tener cero aplicaciones. Un Pago externo de tasa ante organismo competente no genera ingreso de Empresa ni ApunteContable por defecto. Apunte manual y derivado comparten clase e idénticas exigencias de autorización y trazabilidad.

Una referencia debe poder identificar exactamente el elemento pertinente y su contexto. **Los strings no implementan vínculos heterogéneos controlados.** Antes de operaciones dependientes, cerrar representación, existencia, equivalencia, integridad, ámbito y recuperación suficientes. No usar texto libre como sustituto de una relación que la operación deba validar. Sin superclases SujetoEconomico/CausanteEconomico ni FK polimórfica decidida aquí. Enlace y referencia_documental no duplican Documento ni acreditan autenticidad por sí solos. Un documento externo no se modifica desde el sistema; cambios en su contenido con el mismo enlace no exigen actuación por defecto.

Los estados económicos tienen responsabilidades diferentes: obligación 200024, validación del Pago 200025, aplicación 200026, apunte 410300. La ausencia de validación opcional no equivale a pendiente; no_validado exige resultado negativo conocido, indeterminado expresa incertidumbre y pendiente actuación aún no resuelta. ajustada conserva conocimiento de ajuste sin afirmar saldo; no_exigible requiere fundamento de no exigencia, anulación conserva el hecho anterior. El agregado se determina desde hechos y efectos recuperables, nunca sólo desde etiquetas. No duplicar estado_economico autoritativo en AlumnoActa o Acta.

Las correcciones de hechos consolidados son hechos nuevos con antecedentes, causa, importes y fechas suficientes. Devolución no elimina el Pago original; compensación no crea entrega de dinero ficticia. referencia_antecedente y referencia_historico declaran necesidad de enlace/recuperación, **no implementan por sí solas una cadena de rectificaciones ni todo el histórico**. Fechas, Estado, activo, Enlace y Auditoria tampoco lo sustituyen. Antes de escrituras que rectifiquen o recalculen saldos, cerrar la representación de efectos, antecedentes y episodios —incluido caso externo sin apunte— e integridad/concurrencia suficientes. No es necesario crear preventivamente clases Ajuste/Devolucion/Compensacion, pero no se ejecutan esas operaciones sin contrato y representación completos.

La situación de cobro y la rentabilidad son análisis distintos. Un Acta cobrada puede no ser rentable. Las consultas deben delimitar alcance, periodo y dimensión, evitar repetir apuntes por sus causantes múltiples, distinguir magnitud total de imputada y no mezclar monedas o hechos externos con tesorería interna. Auditoria complementa y su consulta conserva la responsabilidad del Administrador del Sistema, sin concederla por un rol económico contextual.

#### Temporalidad propia, contactos y condiciones superiores

Cuatro colecciones justificadas por DOM-003 §11.7.1 y PRC-015 §§7.24/14.23: ObligacionEconomica 222933, Pago 222934, PagoObligacion 222935, ApunteContable 222936, todas bajo 220. Fechas de vencimiento de obligación, Pago, acreditación, validación, aplicación y registro contable no se heredan. La devolución temporal se asocia al hecho que corresponda; una Fecha de devolución no conserva por sí sola importe, destinatario y vínculo al Pago original. No Fecha nueva en ApunteCausante por analogía; su trazabilidad contextual no exige periodo laboral.

Cada Fecha conserva propietario único, Tipo, naturaleza, precisión, fuente y episodio. No una por hoja obligatoria, unicidad propietario/Tipo, hora inventada o vencimiento deducido de created_at. Distinguir fecha del hecho económico de registro funcional y timestamp técnico; si sólo se conoce la primera no fabricar las otras. Las hojas históricas 222500 se redistribuyen según dueño del hecho y no se ofrecen junto a las nuevas para duplicar el mismo evento.

La información económica no justifica nuevas colecciones Direccion/Email/Telefono o PersonaContacto por analogía. Los medios maestros siguen en Persona u otro propietario admitido, múltiples y clasificados por Tipo; un sujeto económico no se convierte en persona de contacto. Si una operación requiere contacto organizativo, preparar su vínculo completo con puesto/función contextual y referencia a medios de la misma Persona, sin temporalidad laboral obligatoria. Las nueve colecciones antiguas y adaptación de DC-020 permanecen diferidas, al igual que los restantes ajustes del lote.

Conservar Configuracion y Normativa efectivamente aplicadas cuando influyeron en la decisión; cambios posteriores no recalculan automáticamente el pasado. Permisos efectivos, circuito interno aplicable, identidad/equivalencia y validaciones deben resolverse antes de escribir. Esta preparación no implementa operaciones, código, proveedores, tablas, índices, impuestos, motor de cálculo ni nuevos procesos por cada hoja del catálogo.

**Control de códigos:** 49 códigos nuevos: ocho agrupadores, sus 36 hojas y cinco hojas adicionales en 413200. Sin colisiones en el catálogo vigente ni las seis fuentes históricas contrastadas; no códigos de VP/XMI o Initial value de atributos UML.

## 49. Catálogo coordinado de Auditoria — DC-029

**Uso/agrupador 011000 — Acciones de Auditoria. Padre explícito: 010.**

| Código funcional | Opción inicial |
|---|---|
| 0110000001 | created |
| 0110000002 | updated |
| 0110000003 | deleted |
| 0110000004 | restored |
| 0110000005 | login |
| 0110000006 | logout |
| 0110000007 | failed_login |
| 0110000008 | password_change |
| 0110000009 | export |
| 0110000010 | import |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables con significado explícito; no permisos o comportamientos ejecutados por seleccionar una hoja.

**Uso/agrupador 011300 — Origen de actuación auditada. Padre explícito: 010.**

| Código funcional | Opción inicial |
|---|---|
| 0113000001 | usuario |
| 0113000002 | automatico |
| 0113000003 | programado |
| 0113000004 | integracion |
| 0113000005 | importacion |
| 0113000006 | sincronizacion |
| 0113000007 | administracion |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables con significado explícito; no permisos o comportamientos ejecutados por seleccionar una hoja.

**Uso/agrupador 011800 — Resultado de actuación auditada. Padre explícito: 010.**

| Código funcional | Opción inicial |
|---|---|
| 0118000001 | realizado |
| 0118000002 | no_realizado |
| 0118000003 | parcial |
| 0118000004 | indeterminado |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables con significado explícito; no permisos o comportamientos ejecutados por seleccionar una hoja.

### 49.1. Correspondencias y límites

Acciones 011000 conservan las diez hojas históricas como opciones iniciales contextualizadas, sin crear capacidades por etiqueta o autorizar edición de Auditoria. Origen 011300 y Resultado 011800 concretan dos responsabilidades actuales separadas. Son **13 códigos nuevos**: dos agrupadores y once hojas. Se ha comprobado ausencia de colisiones en catálogo vigente y seis fuentes históricas. Padre explícito 010; códigos string con ceros iniciales, sin deducir jerarquía de longitud o usar agrupadores como valores finales.

011100 queda como evidencia de desenlaces de validación técnicos, sin alimentar simultáneamente resultado_auditoria junto a 011800. success/invalid/unauthorized/warning/info exigen interpretación contextual, especialmente warning asociado históricamente a error e info a efectos parciales. No recodificación automática o cambio retroactivo de registros. 01100/01110 no son nuevos nodos abreviados admisibles. No se añaden usos Fecha para marcas exclusivamente técnicas o por simetría con otros perfiles.

### 49.2. Contratos de registro, consulta y gobierno

**Identidad y referencias.** Cada Auditoria identifica exactamente un elemento principal, con clase/naturaleza y registro concretos interpretables. No confundirlo con Usuario actor, origen o solicitante de consulta. Una operación con varios elementos puede producir varias Auditorias; la correlación relaciona la actuación, no crea permiso de consulta ni sustituye relaciones del dominio. referencia_elemento/actor/origen/correlacion/antecedente no implementan vínculos heterogéneos controlados por ser strings. Antes de operaciones dependientes: cerrar identificación, admisibilidad, equivalencia, integridad, ámbito, recuperación histórica y correlación suficientes. Un Usuario conocido se conserva en actor; no hacerlo desaparecer por baja, SET NULL histórico o lectura desde una cuenta actualmente cambiada. Actuación automática no obliga a crear Usuario Sistema.

**Inmutabilidad.** Las dieciocho propiedades se declaran ReadOnly y no se introducen flags activo o marcas updated_at/deleted_at que sugieran modificación/borrado. La restricción también protege clasificaciones y relaciones: no reasignar actor, origen, elemento, Resultado o cambios de una Auditoria ya registrada. ReadOnly en UML no demuestra almacenamiento protegido, permisos de escritura, integridad o transacciones ejecutadas. Antes de registro real concretar inicialización completa, validaciones, atomicidad y garantías de inmutabilidad. Si una actuación evoluciona o se rectifica, conservar el nuevo hecho/registro correspondiente, sin completar retroactivamente una Auditoria pendiente. No mezclar ciclo mutable de la actuación con registro inmutable.

**Cambio e histórico funcional.** Auditoria complementa, no sustituye, los hechos de Pago, AlumnoActaTraslado, reconocimiento, participación, seguridad u otros. No capturar un cambio por cada modificación física sin relevancia funcional. Cambios anteriores/posteriores se expresan por el contrato lógico junto al atributo; no copia indiscriminada del elemento o datos de credenciales. contexto_autorizacion no concede acceso; referencia_politica conserva procedencia cuando sea relevante sin aplicar una política actual al pasado. Antecedentes y correlación necesitan diseño suficiente antes de poder reconstruir operaciones.

**Acción, origen y Resultado.** Acciones iniciales 011000 se reutilizan de forma contextual: created/updated describen acciones sobre el elemento auditado, no modificación de la Auditoria; deleted conserva el significado de baja/desactivación o hecho observado según contexto, sin autorizar borrado físico; restored no crea capacidad de restaurar no definida por el dominio. failed_login identifica el intento fallido de acceso específico, sin exigir registrar secretos o un Usuario ficticio. export/import no crean capacidades de exportación/importación universales. Clasificar un hecho no lo ejecuta.

Origen 011300 concreto y obligatorio, sin deducirlo únicamente de tener o no actor. programado, integración, importación, sincronización o administración pueden tener procedencia humana o cuentas conocidas que deben conservarse cuando correspondan. Elegir la clasificación principal según el hecho observado y conservar matices en referencia_origen/contexto_actuacion. Resultado 011800 opcional: realizado, no_realizado, parcial, indeterminado con hechos suficientes. No ausencia como no_realizado, ni error como ausencia de efectos, ni realizado como requisito académico satisfecho. El Resultado de Auditoria no reemplaza desenlaces del dominio.

La rama histórica 011100 mezcla etiquetas y descripciones técnicas —warning asociado a error interno e info a advertencias/efectos parciales—. Se preserva como evidencia, sin ofrecerla indistintamente con 011800 en resultado_auditoria. success puede orientar realizado sólo si se confirma alcance; invalid/unauthorized orientan rechazo conforme al hecho, sin negar efectos anteriores; warning requiere determinar si hubo efectos o incertidumbre; info no equivale universalmente a parcial. Sin conversión automática entre etiquetas.

**Consulta protegida.** RF-AUD-009/RN-AUD-021 reservan exclusivamente la consulta al Administrador del Sistema en su contexto y con autorización efectiva específica de ámbito/contenido. Gestor, Instructor, Alumno u otro Usuario no obtiene acceso por ser actor, conocer el elemento, administrar otra actuación o disponer de permiso genérico. La condición administrativa tampoco da acceso universal. Comprobar alcance antes de recuperar/presentar; correlación y búsquedas no amplían permisos. Distinguir coincidencias, ausencia de coincidencias dentro de lo consultado, impedimento y resultado limitado/indeterminado. Consulta vacía no demuestra ausencia histórica de actuaciones; no modificar Auditorias al consultar. No se crea una nueva clase o permiso genérico desde este diagrama.

**Auditabilidad y Configuracion.** Sólo el Administrador del Sistema determina ámbitos configurables dentro de límites superiores. Desactivación diferida: solicitud, periodo de seguridad prudencial y refrendo válido posterior; mientras no se perfeccione continúa auditándose. Solicitud, refrendo, cancelación/inefectividad y cambio efectivo conservan trazabilidad. No duración inventada, desactivación inmediata, hueco de auditoría u ocultación de registros previos por configuración. DC-031/Configuracion mantienen su contrato y pendientes de la política; referencia_politica no añade una clase ConfiguracionAuditoria ni una asociación nueva de configuración por registro. Antes de administrar cambios efectivos cerrar representación, granularidad, periodo y refrendo conforme a sus fuentes. Activación protegida no recibe automáticamente el mismo periodo.

**Tiempo, evidencias y medios.** El vigente diferencia marcas técnicas del registro y Fecha funcional. No se ha concretado aquí un hecho funcional propio que justifique una colección Fecha: no se crean usos/hojas Fecha por analogía. Los antiguos fecha_hora/created_at se tratan como necesidad de determinar cuándo se produjo y registró la actuación, pero no se recuperan timestamps técnicos en esta fase ni se esconden dentro de una Fecha funcional. contexto_temporal no implementa ese reloj u orden causal. Antes de registro/consulta temporal resolver instante de actuación y de registro cuando difieran, procedencia, precisión/zona y correlación necesarios; no inventar hora o cronología desde orden de ID.

Sin colección Enlace o contacto por rutina. Auditoria no es un nuevo propietario maestro de Direccion/Email/Telefono ni PersonaContacto. Los medios siguen en Persona u otro propietario admitido y la baja no destruye identidad/histórico. Si una actuación futura necesita contenido documental, conservar referencia/representación autorizada y recuperable sin modificar Documento externo o copiar datos completos innecesarios. La inmutabilidad del registro no demuestra que un enlace externo mutable conserve la misma evidencia. El lote anterior de contactos/localización permanece diferido.

**Diseño posterior.** No se restauran Auditable/AuditObserver/AuditService, estereotipo particionable, IP/user_agent, SQL/JSON físico, motor, librería o índices. Se mantiene la necesidad de dimensionar particionamiento/archivado/protección antes del diseño técnico, sin declarar borrado/ocultación permitido por alto volumen. Auditoria no se audita recursivamente por defecto; resolver protección de infraestructura sin cadena infinita. Este perfil no implementa registro, validación, consultas o gobierno de auditabilidad; los pendientes esenciales se resuelven antes de operaciones dependientes, no se rellenan con datos ficticios.

## 50. Fechas propias de AlumnoActaTraslado — DC-030

**Uso/agrupador 222937 — Fechas propias de AlumnoActaTraslado. Padre explícito: 220.**

| Código funcional | Opción inicial |
|---|---|
| 2229370001 | Solicitud de traslado |
| 2229370002 | Autorización del traslado |
| 2229370003 | Resolución del traslado |
| 2229370004 | Efectividad del traslado |

Agrupador no seleccionable como valor final ni Initial value. Opciones iniciales ampliables por significado; no una Fecha de cada opción obligatoria ni actos de autorización/resolución producidos por elegir una hoja.

### 50.1. Justificación y correspondencias

Uso preparado desde DOM-003 §4.3 y PRC-008 §§2.14/7.6: solicitud, autorización, resolución y efectividad del traslado. Cada hecho conserva fuente, precisión y contexto. Son cinco códigos nuevos —agrupador y cuatro hojas— con padre 220 explícito; sin colisiones en catálogo vigente ni seis fuentes históricas. No carga de datos, actualización del árbol ejecutada o fechas creadas por preparar estas tablas.

No se reutilizan indiscriminadamente Fechas de AlumnoActa, actividades, exámenes, pagos o documentos, ni 222927 de Desplazamiento por compartir la palabra traslado. Un traslado académico no es un movimiento físico y conserva dueño/episodio propios. No opciones obligatorias de las cuatro hojas, unicidad por Tipo, fecha técnica igual a efectividad o secuencia universal inferida de códigos. Resolución/autorización/efectividad distintas y no necesariamente cuatro actuaciones separadas en todo caso.

No nuevo grupo de motivos o Estado del traslado sin contrato suficientemente definido; no tomar Estados de participación o Desplazamiento como sustituto. El perfil representa el traslado efectivo y no añade Estado de solicitud/fallo narrativo, Resultado indeterminado o relación Tipo nueva. Se mantiene motivo contextual opcional y condiciones exigibles cuando correspondan.

### 50.2. Contratos e invariantes del traslado

**Dos participaciones, mismo Alumno y Actas diferentes.** Las asociaciones identifican un origen y un destino exactos. Deben corresponder al mismo Alumno, a Actas diferentes y a un traslado admitido por las condiciones funcionales. No hace falta guardar Alumno/Acta como FK escalares o asociaciones adicionales: se determinan desde los dos AlumnoActa. El origen conserva su Acta, identidad, participación e histórico; el destino es independiente y no sustituye al origen. Comprobar el contexto permitido de titulación: si corresponde a un cambio de Titulo, seguir su responsabilidad específica, sin ocultarlo como traslado ordinario.

**Participación previa en destino.** CU-006 §8.9 exige analizar equivalencia y significado: hecho equivalente, participación diferente legítima, traslado previo, histórico distinto o incoherencia. No imponer una unicidad universal Alumno–Acta o un traslado por origen desde este perfil ni reutilizar una participación previa arbitrariamente. Sólo impedir duplicidad funcional injustificada. Antes de escrituras dependientes, cerrar identidad/equivalencia y protección frente a concurrencia; un doble envío no debe crear un segundo traslado del mismo hecho por defecto.

**Efectividad y coherencia.** AlumnoActaTraslado consolidado expresa un traslado efectivo. Se respeta el orden funcional de CU-006/DA-005/DS-006: preparar contexto y participaciones, determinar efectividad, comprobar coherencia global, conservar trazabilidad y comunicar Resultado. Las actuaciones preparatorias no acreditan realizado; mientras el caso no termine correctamente no deben aparecer traslado consolidado o destino definitivo injustificados. Un recorrido no realizado conserva los hechos previos pertinentes mediante sus mecanismos responsables; no se representa con una fila de traslado fallido ni se introduce un tercer Resultado final Traslado indeterminado. Los dos Resultados del CU siguen realizado/no realizado. El UML no implementa transacciones, recuperación o reversión: cerrar materialización/atomicidad y tratamiento de fallos antes de ejecutar escrituras.

**Condiciones y motivo.** Fundamento, condiciones y fuentes deben ser suficientes antes de considerar el hecho válido. La causa se conserva cuando corresponda y debe resolverse si es exigible; no motivos enumerados inventados desde otros grupos. No introducir Estado de AlumnoActaTraslado o motivos mediante Tipo sin fuente/contrato suficientemente definidos. La fase narrativa de solicitud o evaluación no es estado automático del traslado ni del AlumnoActa. No fabricar un flag efectivo, booleano aprobado o Resultado calculado sólo de activo.

**Antecedentes y reconocimiento.** Distinguir potencialmente aprovechable, válido, vigente, aplicable al destino, reconocido cuando corresponda y efectivamente utilizado. Examinar cada antecedente pertinente; no copiar automáticamente prácticas, formación, requisitos, calificaciones, cumplimiento, pagos, documentos o situación académica del origen. Cuando haga falta, Reconocimiento y CumplimientoRequisito conservan su identidad, decisión y procedencia. El nuevo contexto académico se determina desde condiciones reales y hechos admitidos, sin falso estado académico copiado del origen. La ausencia de antecedentes aprovechables puede permitir un traslado válido: no crear un reconocimiento vacío.

**Consecuencias económicas/documentales.** ObligacionEconomica, Pago, PagoObligacion, ApunteContable y ApunteCausante conservan sus hechos y antecedentes, incluido el vínculo pertinente al traslado como causante cuando proceda. No copiar dinero, satisfacer deudas o producir devolución/compensación por existir el traslado. DC-027 conserva sus contratos previos a operaciones y el criterio de viabilidad por Empresa/CU-009. Documento externo no se modifica; Enlace relaciona evidencia propia con su único elemento asociado. Utilizar un documento del origen en destino requiere la relación o reconocimiento correspondiente, no duplicar su identidad ni demostrar validez por URL. Un cambio de contenido externo con el mismo enlace no exige actuación por defecto.

**Referencias e histórico.** referencia_gestion/solicitud/autorizacion/antecedentes/consecuencias/historico expresan procedencia recuperable, no vínculos controlados implementados por string. Antes de operaciones que dependan de ellos, concretar identificación, existencia, equivalencia, integridad, ámbito y recuperación suficientes, incluidos antecedentes examinados, decisión y efectos. No sustituir relaciones del dominio por un texto libre o un resumen de contexto; no declarar el histórico completo implementado por esas referencias. Usuario actor/proceso de gestión no se confunde con el Alumno; Auditoria complementa, con su consulta exclusiva del Administrador del Sistema, y no reemplaza el hecho funcional.

Los traslados sucesivos conservan identidades independientes; no reasignar los extremos de un traslado anterior para simular uno posterior. La corrección de un hecho consolidado debe conservar antecedente y actuación nueva cuando sea admisible. No nueva autorrelación de reversión/continuación sin necesidad y contrato suficientes. Antes de operaciones de corrección resolver representación y efectos recuperables sin sobrescribir el histórico. activo/updated_at/deleted_at son metadatos técnicos del registro conforme al patrón común: no autorización para borrar el hecho histórico, deshacer traslado o alterar origen/destino. No aplicar automáticamente cambios de disponibilidad a las participaciones por el mero traslado.

**Temporalidad propia.** DOM-003 §4.3 y PRC-008 §§2.14/7.6 justifican solicitud, autorización, resolución y efectividad; se concretan en 222937 bajo 220. Cada Fecha pertenece funcionalmente al traslado y conserva Tipo, naturaleza, precisión, fuente y episodio. No una Fecha por hoja obligatoria ni unicidad propietario/Tipo. No inferir efectividad de solicitud/autorización o usar created_at como fecha funcional. La Fecha de actividad, examen, reconocimiento o Pago sigue en su propio hecho; no se traslada al vínculo histórico. No duplicar Fecha de incorporación o salida de los AlumnoActa por confundir propietarios.

Si sólo se conoce precisión parcial, conservarla sin inventar hora o afirmar orden temporal absoluto. Las condiciones de eficacia/retroactividad se resuelven según fuentes aplicables antes de operar, no por una secuencia universal de códigos. Una resolución conocida no equivale a autorización ni a efectividad; las cuatro opciones describen hechos distintos y no un procedimiento obligatorio de cuatro pasos. No código de inicio/fin laboral o periodo de contactos.

**Contactos y restantes fases.** Ningún contacto nuevo por analogía: medios múltiples de Direccion/Email/Telefono en Persona o propietario admitido, con Tipo funcional; vínculo organizativo contextual PersonaContacto cuando se prepare su clase completa, sin periodo laboral obligatorio. Las nueve colecciones antiguas y adaptación DC-020/restantes diferencias se mantienen en el lote diferido hasta terminar las vistas pendientes y revisar su aplicación coordinada. No reabrir los diagramas ya conformes durante la construcción de este perfil.

No operaciones UML, SQL/ORM, FK/índices, código, motores o persistencia decididos. Esta documentación prepara el perfil para construcción; no acredita transferencia ejecutable, validadores, reconocimiento, escrituras económicas o consultas históricas implementados. Los pendientes esenciales se cierran antes de ejecutar comportamientos dependientes, sin completar datos desconocidos con valores ficticios.

## 51. Funciones y puestos de PersonaContacto

**Uso 130300 — Funciones y puestos de persona de contacto. Padre explícito: 100 — Personas y contacto.**

| Código funcional | Opción inicial |
|---|---|
| 1303000001 | Dirección |
| 1303000002 | Administración |
| 1303000003 | Secretaría |
| 1303000004 | Coordinación formativa |
| 1303000005 | Gestión académica |
| 1303000006 | Gestión documental |
| 1303000007 | Gestión económica |
| 1303000008 | Atención general |

Agrupador no seleccionable como valor final. Ocho opciones iniciales ampliables por el catálogo; no cargos contractuales obligatorios o permisos de acceso. Pueden seleccionarse varias opciones admitidas; cero si el puesto o función no se conoce. No crear una etiqueta desconocido para cubrir ausencia, ni elegir Atención general como valor por defecto.

## 52. Rectificaciones económicas y efectos por destino — DC-027

**Catálogo coordinado con el perfil UML Consolidado de DC-027:** Cierre en DC-027 §13.19: siete clases, 170 atributos, 24 asociaciones y 204 textos/HTML conformes. Esto no acredita carga de datos o ejecución.

 **Uso 415000 — Modalidad de RectificacionEconomica. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4150000001 | ajuste_interno |
| 4150000002 | devolucion_realizada |
| 4150000003 | compensacion |

**Uso 415100 — Dimensión de RectificacionEconomicaEfecto. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4151000001 | exigencia_obligacion |
| 4151000002 | satisfaccion_obligacion |
| 4151000003 | disponibilidad_pago |
| 4151000004 | aplicacion_pago |
| 4151000005 | incidencia_contable |

**Uso 415200 — Sentido de RectificacionEconomicaEfecto. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4152000001 | aumenta |
| 4152000002 | reduce |

**Uso 222938 — Fechas propias de RectificacionEconomica. Padre explícito: 220.**

| Código funcional | Opción inicial |
|---|---|
| 2229380001 | Hecho de rectificación |
| 2229380002 | Comprobación de realización |
| 2229380003 | Efectividad de rectificación |
| 2229380004 | Registro funcional de rectificación |

Agrupadores no seleccionables, sin valor por defecto. Opciones iniciales ampliables por catálogo dentro del significado y admisión del uso; no identidades, destinos, reglas o autorizaciones creadas por elegir una hoja.

Estos usos corresponden exclusivamente a las dos clases nuevas y sus Fechas propias, definidos en DC-027 §13.17 y DOM-003 §11.14.1. 415000, 415100 y 415200 tienen padre explícito 400; 222938 tiene padre explícito 220. Los códigos no están ligados a un nivel universal. Dieciocho códigos nuevos en total, incluidos agrupadores, sin colisiones con el catálogo vigente o las seis fuentes históricas contrastadas.

La dimensión controla los destinos: exigencia_obligacion/satisfaccion_obligacion → ObligacionEconomica; disponibilidad_pago → Pago; aplicacion_pago → PagoObligacion; incidencia_contable → ApunteContable. Cada efecto elige exactamente un destino. aumenta/reduce se interpreta sobre la magnitud definida por regla y dimensión, sin signo contable o fórmula universal supuestos. modalidad no es Estado, naturaleza de apunte, concepto de obligación o función de causante.

Fechas de rectificación no se heredan de Pago, aplicación, obligación o apunte. Cada Fecha pertenece al episodio y conserva significado, contexto, precisión, fuente e histórico conforme a DC-018. No una Fecha por hoja obligatoria ni nueva colección en el efecto por analogía. Los agrupadores/hojas existentes de apunte, causante, pago y obligación conservan sus usos y códigos. Añadir opciones futuras no crea automáticamente nuevos hechos, destinos o operaciones.

No carga del catálogo o ejecución acreditadas. Se conservan todas las filas anteriores; la nueva ficha es autoridad de sus cuatro usos. El perfil de Tipo y Fecha no se reconstruye por esta ampliación.

## 53. Papel de participante en conjuntos de rectificación

**Contrato técnico preparado; sin nuevos elementos en el diagrama de clases.** Uso **415300 — Papel de participante de rectificación**, padre explícito **400**, para el Tipo que clasifica cada miembro del conjunto técnico de participantes definido en DC-027 §13.20.3. No es Rol de seguridad, función de PersonaContacto ni función de ApunteCausante; no reutilizar sus ramas para otra responsabilidad.

| Código funcional | Opción inicial |
|---|---|
| 4153000001 | obligado |
| 4153000002 | pagador |
| 4153000003 | beneficiario |
| 4153000004 | destinatario |
| 4153000005 | responsable |

Agrupador no seleccionable ni valor por defecto. Cada miembro participante tiene exactamente un papel admitido; una identidad puede ocupar varios papeles mediante miembros distintos justificados. La selección depende de la modalidad, contexto y reglas del episodio; una etiqueta no convierte a alguien en obligado, receptor real o actor autorizado. Extensiones futuras por catálogo necesitan significado y condiciones compatibles, sin admitir participantes arbitrarios o atribuir dinero por escoger una hoja.

Seis códigos nuevos, incluido el agrupador, sin colisiones con DOM-004 previo ni las seis fuentes históricas contrastadas. El uso pertenece al miembro del registro técnico de conjunto, no a una asociación adicional de RectificacionEconomica con Tipo ni a un atributo escalar nuevo del perfil. Las tres clasificaciones de modalidad/dimensión/sentido y las Fechas propias conservan sus códigos y relaciones de §52. El futuro modelo de datos detallará ese registro técnico; no se crea ahora una clase del dominio o tabla física por esta ficha.

Contrato y pruebas previstas en DC-027 §13.20. Catálogo preparado, sin carga o validadores ejecutados acreditados.

## 54. Opciones de Configuracion por Empresa

**Coordinación de selección:** DC-031 §11.1 documenta las siete correspondencias ParametroConfiguracion–UsoTipo–anclaje. Se conservan los siete agrupadores, diecisiete opciones y sus padres de esta sección. La selección admite valores finales de la rama propia y excluye el agrupador, sin valores iniciales impuestos o carga acreditada.

**Condiciones del catálogo:** Siete clasificaciones nuevas para parámetros de DC-002 §14.3.1. Son opciones iniciales de diseño, no datos cargados o capacidades de interfaz/cálculo implementadas. Se utilizan referencias textuales descriptivas estables, admitidas por §10.2 para ramas nuevas; no se deduce jerarquía de su forma. Padre de cada agrupador: **010 — Sistema**. Cada opción tiene como padre explícito su agrupador, sin niveles de relleno. No se reutilizan modalidades de Resultado académico, escalas, materias o módulos: estas opciones configuran cómo se registra/muestra, no qué resultado obtuvo un Alumno.

| Referencia estable del agrupador | Nombre | Elemento asociado |
|---|---|---|
| cfg-resultados-modalidad | Modalidad de registro de resultados | ValorConfiguracion de Modalidad de registro de resultados; anclaje de ParametroConfiguracion para ese uso. |
| cfg-iva-importes | Presentación de importes para IVA | ValorConfiguracion de Modalidad de importes para IVA; anclaje de ParametroConfiguracion para ese uso. |
| cfg-gastos-fijos-modalidad | Modalidad de imputación de gastos fijos | ValorConfiguracion de Modalidad de gastos fijos; anclaje de ParametroConfiguracion para ese uso. |
| cfg-gastos-fijos-base | Base de porcentaje de gastos fijos | ValorConfiguracion de Base de imputación de gastos fijos; anclaje de ParametroConfiguracion para ese uso. |
| cfg-presentacion-formas | Forma de componentes de interfaz | ValorConfiguracion de Forma de componentes; anclaje de ParametroConfiguracion para ese uso. |
| cfg-presentacion-disposicion | Disposición de contenido de interfaz | ValorConfiguracion de Disposición del contenido; anclaje de ParametroConfiguracion para ese uso. |
| cfg-presentacion-detalle | Nivel de detalle de presentación | ValorConfiguracion de Nivel de detalle; anclaje de ParametroConfiguracion para ese uso. |

| Referencia estable de opción | Nombre | Padre explícito | Significado |
|---|---|---|---|
| cfg-resultados-modalidad-final | Sólo resultado final | cfg-resultados-modalidad | Registra el resultado del conjunto; no exige desgloses no utilizados. |
| cfg-resultados-modalidad-combinado | Combinado compatible | cfg-resultados-modalidad | Conserva niveles simultáneos acreditados cuando la evaluación requiere su coherencia; corresponde a la combinación ya admitida por CU-017/DA-016, sin generar resultados automáticamente. |
| cfg-resultados-modalidad-modulos | Por módulos | cfg-resultados-modalidad | Utiliza módulos del contexto; no exige materias por esa sola elección. |
| cfg-resultados-modalidad-materias | Por materias | cfg-resultados-modalidad | Utiliza materias y su correspondencia con el contexto; no calcula por sí sola el resultado de módulos o conjunto. |
| cfg-iva-importes-sin-iva | Importes sin IVA | cfg-iva-importes | La base de entrada excluye el IVA; cálculo sujeto al contrato del hecho. |
| cfg-iva-importes-con-iva | Importes con IVA | cfg-iva-importes | El importe de entrada incluye IVA; no volver a añadirlo ni confundirlo con la base. |
| cfg-gastos-fijos-modalidad-importe | Importe por Acta | cfg-gastos-fijos-modalidad | Propuesta de importe configurado para el Acta en su moneda y alcance. |
| cfg-gastos-fijos-modalidad-porcentaje | Porcentaje sobre base | cfg-gastos-fijos-modalidad | Propuesta calculada sobre una base seleccionada, interpretable y compatible. |
| cfg-gastos-fijos-base-ingresos-acta | Ingresos del Acta | cfg-gastos-fijos-base | Ingresos del criterio/cobertura que se valora; no cobros usados como ingreso sin justificación. |
| cfg-gastos-fijos-base-gastos-directos-acta | Gastos directos del Acta | cfg-gastos-fijos-base | Gastos directos interpretados, excluyendo esta misma imputación para evitar circularidad. |
| cfg-presentacion-formas-rectangular | Rectangular | cfg-presentacion-formas | Contorno rectangular soportado. |
| cfg-presentacion-formas-redondeada | Redondeada | cfg-presentacion-formas | Contorno redondeado soportado; no cambia interacción o validación. |
| cfg-presentacion-disposicion-apilada | Apilada | cfg-presentacion-disposicion | Componentes en sucesión vertical. |
| cfg-presentacion-disposicion-columnas | En columnas | cfg-presentacion-disposicion | Organización en columnas cuando la pantalla y su capacidad lo admiten; adaptación sin perder información exigible. |
| cfg-presentacion-detalle-resumido | Resumido | cfg-presentacion-detalle | Resumen con detalle autorizado accesible; no omite información imprescindible de la actuación. |
| cfg-presentacion-detalle-normal | Normal | cfg-presentacion-detalle | Detalle ordinario definido para la pantalla. |
| cfg-presentacion-detalle-ampliado | Ampliado | cfg-presentacion-detalle | Muestra el detalle adicional disponible y autorizado; no concede acceso nuevo. |

**Selección.** Un valor Tipo por parámetro cuando el uso lo exija, sin selección por defecto en la relación. Los agrupadores quedan fuera de selección final. Se admiten las hojas de su propio uso, disponibles y soportadas, con reglas contextuales de CU-052; no cualquier hoja por existir. Una Empresa puede reorganizar agrupación o ampliar opciones legítimas con significado compatible y trazabilidad; una nueva fórmula, capacidad visual o conducta evaluativa exige definición y soporte del componente responsable, no sólo insertar un Tipo.

**Reutilización.** Idiomas mantienen 012100 y formatos 011220 conforme a §23; no otra rama por Empresa o pantalla. Colores usan valores de texto validados #RRGGBB, no un catálogo de todas las combinaciones. Porcentajes e importes permanecen decimales de Configuracion, no hojas Tipo. Roles/Permisos y hechos económicos conservan sus conceptos responsables. Combustible se limita al gasto realizado que el Gestor decida indicar, utilizando su concepto económico existente y las relaciones de causantes; no nuevo catálogo de consumo, cantidades físicas o precios unitarios.

**Condiciones del catálogo:** 24 referencias nuevas —siete agrupadores y diecisiete hojas—, padres y destinos explícitos, sin ciclos o colisiones con este catálogo vigente; no recodificación de nodos previos. Nombres de opción legibles; referencias técnicas no sustituyen lo mostrado al Usuario. Contratos numéricos, dependencias, exigibilidad e histórico en DC-002 §14.3.1. Consolidado como definición de catálogo, sin carga o pruebas de software acreditadas.

**Precisión de consumo:** se incorpora Combinado compatible porque CU-017 §5 y DA-016 ya contemplan niveles simultáneos compatibles. La modalidad no elimina la correspondencia con la estructura evaluativa o la fuente del Resultado. Las demás seis clasificaciones conservan sus opciones; sin valores elegidos o carga realizada.

## 55. Resultado general de Examen — DC-012

Dos correspondencias adicionales: alumno_examen_general.resultado y alumno_examen_general.fechas_resultado. DC-031 §11.2 concreta ambas claves de UsoTipo y su selección general inicial por nodos explícitos: tres valores de resultado bajo sus condiciones y dos funciones temporales. No se admite toda la rama por compartir anclaje, ni se crean parámetros de Configuracion o se modifican los códigos de esta sección. La clase concreta y perfiles se definen en DC-012 §13; ampliación UML Consolidada tras contraste y revisión final de §14. La admisión documental de estos usos no acredita que los valores de Tipo estén cargados o validados en ejecución. Concepto coordinado en DOM-003 §8.19.

**Tipo de Resultado — junto a la asociación resultado.** Uso 200010, padre explícito 200. Admisión inicial: 2000100001 apto y 2000100002 no_apto cuando la fuente los sustente; 2000100003 pendiente sólo como valoración expresamente provisional, no por ausencia. 2000100004 no_presentado y 2000100005 exento permanecen en el catálogo pero no son calificaciones obtenidas de este uso. Sin Initial value, profundidad fija o nueva hoja. Selección contextual según DC-031; una categoría no acredita una evaluación.

**Fechas — junto a fechas_resultado.** Uso 222800, padre explícito 220. Publicación reutiliza 2228000008; se añade 2228000014 — Determinación de valoración general de Examen, con padre explícito 222800. Distingue el momento sustentado de la valoración de su publicación y del momento técnico de registro. Cero o múltiples Fechas conocidas, no una de cada hoja obligatoria, unicidad universal por Tipo o secuencia deducida de códigos. La Fecha de realización del examen se consulta en la participación/fuente responsable; no se copia automáticamente al general. Las Fechas de RevisionResultadoExamen pertenecen a la actuación de revisión, no se reasignan aquí.

El nuevo 2228000014 no colisiona exactamente con el catálogo vigente ni las cuatro fuentes históricas de atributos/relaciones/documentación/métodos contrastadas. No se recupera resultado_final_id en AlumnoActa ni se añaden hojas de calificación. Los códigos/padres son iniciales explícitos, sin deducir jerarquía por longitud o tratar opciones como datos cargados. La selección de Tipo se resuelve por uso/Configuracion y condiciones; activo, presentación, no presentado y exención no se convierten en valoración por etiqueta. No Fecha de publicación obligatoria, un Tipo por componente de fecha o evento de calendario automático.

