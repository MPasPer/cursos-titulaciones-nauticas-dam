# Modelo lógico del recorrido académico inicial

**Descripción:** Persistencia lógica del recorrido académico inicial, su contexto organizativo, catálogos y configuración, con revisiones, aplicación al hecho y soporte recuperable de condiciones y contratos mínimos de conservación y temporalidad funcional, identidad docente y seguridad por ámbitos con versiones conservadas, Enlace y contacto transversal con versiones conservadas. Distingue el diseño lógico del modelo físico y de su ejecución.

| Campo | Valor |
|---|---|
| Documento | Modelo lógico del recorrido académico inicial |
| Identificador | — |
| Versión | 0.16 |
| Estado | En elaboración |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-11-16 |
| Última revisión | 2026-11-16 |
| Documentos relacionados | DOM-003/004; NOM-001/003; RF-000/RNF-000; PRC-002/003; CU-008/009; perfiles DC de referencia |
| Dependencias | Identidad, tipos admitidos, comparación, pertenencia, contexto histórico y contratos de escritura |
| Palabras clave | modelo lógico, persistencia, Persona, Alumno, Acta, AlumnoActa, integridad |

## Índice

1. [1. Alcance y estado](#1-alcance-y-estado)
2. [2. Fuentes y decisiones de correspondencia](#2-fuentes-y-decisiones-de-correspondencia)
3. [3. Relaciones y claves de referencia](#3-relaciones-y-claves-de-referencia)
4. [4. Columnas lógicas completas del bloque](#4-columnas-lógicas-completas-del-bloque)
5. [5. Unicidad y comparación](#5-unicidad-y-comparación)
6. [6. Colecciones derivadas y temporalidad](#6-colecciones-derivadas-y-temporalidad)
7. [7. Conservación, autorización y normalización relacional](#7-conservación-autorización-y-normalización-relacional)
8. [8. Aceptación y bloqueos de realización](#8-aceptación-y-bloqueos-de-realización)
9. [9. Cobertura y límites de realización](#9-cobertura-y-límites-de-realización)

Accesos específicos: [histórico de contacto](#727-publicación-del-histórico-tipado-de-contacto) y [destino utilizado](#729-contrato-contactodestino_utilizado) y [vinculación de consumidores](#731-vinculación-de-destinos-de-notificaciondestinatario); [trazabilidad del recorrido](#21-trazabilidad-funcional-del-recorrido), [resolución de configuración](#73-contenido-exclusivo-y-resolución-efectiva-de-configuración) y [aplicabilidad por Empresa](#74-aplicabilidad-por-empresa-precisión-y-conservación).

## 1. Alcance y estado

Bloque lógico inicial: cuarenta y tres relaciones, 589 columnas lógicas y ciento treinta y cinco referencias de integridad. Describe filas, obligatoriedad, identidades y límites; no constituye el modelo de datos completo del recorrido de entrega. Los núcleos de clasificación, Titulo y Normativa quedan definidos en §§4.9–4.12; los perfiles/parámetros/valores se definen en §§4.13–4.15. Las revisiones de configuración/parámetros se definen en §§4.16–4.18. La aplicación de configuración al hecho se define en §§4.19–4.20. Los soportes/conjuntos y resolución de referencias se definen en §§4.21–4.23 y §§7.9–7.11. Los contratos mínimos de tres usos iniciales se definen en §§7.12–7.15. Fecha se define en §4.24 y §§6.3–6.4. Los diccionarios actuales de seguridad y ficha docente se definen en §§4.25–4.30; Las versiones de asignaciones se definen en §§4.31–4.32; Enlace/medios/vínculos y funciones se definen en §§4.33–4.38. Versiones de medios y vínculo/funciones se definen en §§4.39–4.43; contexto y destino utilizado en §§7.27–7.30. La vinculación lógica acotada de consumidores se define en §§7.31–7.34. Autorización ejecutable, resto del historial consumidor, validadores/formatos, selección especializada y repositorio físico siguen pendientes. No se acredita un ERD construido, esquema creado, datos cargados, consulta ejecutada o aplicación instalada.

El diseño lógico mantiene separación del físico. **Entorno previsto confirmado:** MySQL como base central y Laravel/PHP como servidor de aplicación, ya recogidos en el anteproyecto. Lo pendiente es registrar versiones y comprobar compatibilidad. Una representación ERD o un DDL candidato debe contrastarse con esta especificación y sus dependencias; su generación no demuestra integridad funcional o ejecución validada. Identidad/Entero de 64 bits, Texto, Entero, Booleano, Decimal exacto, Fecha de calendario, Instante UTC e Instante interpretable son tipos lógicos: no SQL, tamaño de columna, cotejamiento, precisión física o estrategia de generación seleccionados. En las tablas, «—» significa que no se fija un valor inicial de dominio; no es una cadena a almacenar. Nulabilidad permitida no elimina una exigencia condicional del proceso. Un texto obligatorio no admite blanco como sustitución; false/0 válidos no se interpretan como ausencia.

No se crean clases UML para las tablas de enlace o auxiliares técnicas. Tampoco se cambia el modelo de clases por dibujar una FK. Las formas de persistencia desarrollan las responsabilidades ya definidas; cualquier necesidad funcional nueva se resolvería primero en su fuente.

## 2. Fuentes y decisiones de correspondencia

| Fuente | Responsabilidad utilizada |
|---|---|
| [DOM-003 — Modelo conceptual](../../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md), §§5/6/7/12 y perfiles | Identidad personal/académica, participación, contexto de Acta, Centro principal y configuración. El dominio no fija por esta cita una tabla o mecanismo físico. |
| [DOM-004 — Catálogo funcional](../../02-dominio/DOM-004-Catalogo-Funcional-Tipo-y-Elementos-Asociados.md), usos de Persona y Acta | Admisión contextual de Tipo y clasificación. La existencia de una referencia no valida por sí sola su uso. |
| [NOM-003 — Nomenclatura de datos](../../01-nomenclatura/NOM-003-Nomenclatura-de-Base-de-Datos.md) | Nombres, claves, excepciones técnicas y separación lógico/físico. Las correspondencias propuestas se especifican en este documento. |
| [CU-008](../../05-casos-uso/CU-03-alumnos-instructores/CU-008-Incorporar-un-Alumno-a-un-Acta.md) y [CU-009](../../05-casos-uso/CU-05-actas/CU-009-Crear-y-preparar-un-Acta.md) | Incorporación y preparación, facultades, resultados y fronteras. |
| [PRC-002](../../04-procesos/PRC-002-Crear-y-Preparar-un-Acta.md) y [PRC-003](../../04-procesos/PRC-003-Incorporar-un-Alumno-a-un-Acta.md) | Recorridos funcionales; PRC-002 conserva En revisión. |
| [Requisitos funcionales y no funcionales](../../03-requisitos/README.md) | Capacidades, integridad, precisión, histórico y evidencia de comprobación según alcance. |

Antecedentes de correspondencia: perfiles de DC-001/003/005/016/018/025/031 identificados en la documentación del modelo. Su referencia nominal no declara esos archivos incluidos en esta selección. Este documento conserva explícitamente sus decisiones de persistencia y el diccionario del bloque; la nomenclatura y el dominio mantienen sus responsabilidades.

Decisiones del bloque:

- Persona → personas; Alumno → alumnos; Acta → actas. Para la entidad AlumnoActa se propone **alumnos_acta**, pluralizando el término principal conforme a NOM-003 §6.3. No es una pivot sin identidad, un nombre impuesto por ORM ni una migración ejecutada del histórico alumno_acta.
- Alumno conserva la estrategia ya fijada en DC-001 §26.5: alumnos.id es simultáneamente PK y FK a personas.id. No segundo id generado ni persona_id redundante. Persona puede existir sin Alumno; cada extensión Alumno corresponde a una sola Persona.
- La participación tiene id propio y referencias obligatorias a Alumno y Acta. No usa alumno_id como PK ni se identifica exclusivamente por un par o código visible. Un traslado conserva la participación de origen y crea el destino por su actuación responsable.
- Acta–Normativa se representa mediante actas_normativas para el conjunto de referencias actual, con PK compuesta (acta_id, normativa_id). No se añaden propiedades de aplicación a un vínculo que no las tiene en el modelo. La relación actual no representa las versiones históricas utilizadas.
- **Excepción evaluada de actas_normativas:** se omiten id técnico, activo y timestamps propios porque esta relación sólo expresa pertenencia actual del par, sin disponibilidad o ciclo de vida independientes. No deriva de que sea pequeña o asociativa (NOM-003 §16.11). La historia y autoría que requiera un cambio se conservarán en la actuación/conjunto versionado responsable antes de permitir mantenimiento; la omisión no permite borrar la evidencia anterior. Si aparecen datos propios del vínculo, debe revisarse su representación antes de usarlos.

### 2.1. Trazabilidad funcional del recorrido

La tabla relaciona comportamiento y persistencia propuesta. «Representado» se refiere al diccionario lógico de este documento, no a una funcionalidad implementada, a una FK creada o a una prueba superada. Las referencias a acciones y mensajes son auxiliares de trazabilidad y no originan tablas por sí solas.

| Comportamiento y fuente | Representación en este bloque | Dependencia o límite |
|---|---|---|
| Identificar Persona o conservar su alta responsable; CU-008 §7, complemento CU-075, DA-007 Preparar Persona y condición de Alumno | personas y su clave documental lógica | La identidad y comparación no se resuelven mediante una cuenta ficticia. Autorización y resultado del alta conservan sus fuentes. |
| Reutilizar o constituir Alumno durante incorporación válida; CU-008/PRC-003, DA-007 Constituir participación y condición de Alumno | alumnos.id compartido con personas.id; alumnos_acta con identidad propia | Revalidar identidad, facultad y datos; una propuesta no completa la condición inicial. La PK compartida es una decisión de correspondencia lógica, no un atributo UML nuevo. |
| Crear contexto inicial de Acta; CU-009 §7.1, DA-008 Crear contexto inicial del Acta, DS-008 Constituir contexto inicial del Acta | actas, con Titulo/Empresa/Estado y campos de contexto | Diccionarios de destinos definidos; selección y datos admisibles pendientes de realización. Existencia no equivale a preparación. |
| Determinar Empresa y Centros; PRC-002 §§6.3/8.4, DA-008 Determinar Empresa y Centros aplicables | empresas, centros y centros_acta, además de actas.empresa_id | Diccionarios en §§4.6–4.8 y restricción de principal en §7.1. Pendientes su realización física y conservación histórica; la adscripción de Centro no sustituye su participación. |
| Resolver Configuracion y disponibilidad; CU-009 §7.2, DA-008 Resolver Configuracion efectiva; condiciones de CU-008 | configuraciones, parametros_configuracion y valores_configuracion; resolución en §§7.3–7.4 | Diccionarios definidos; selección especializada, autorización ejecutable e histórico siguen pendientes. false/cero, ausencia e invalidez distintos; obligaciones independientes vigentes. |
| Determinar Normativa y condiciones aplicables; PRC-002 §§8.5/8.6/8.10, CU-009 | actas_normativas conserva pertenencia actual; referencia_condiciones conserva una referencia exigible | El par actual no representa versión histórica ni contenido recuperable. Normativa tiene diccionario en §4.11; vigencia, ámbito y conservación siguen sus contratos responsables. |
| Decisión del Gestor; CU-009 §7.4, DA-008 ¿Decide el Gestor realizar el Acta?, DS-008 Decisión sobre realización | decision_realizacion, fundamento_decision y contexto del Acta | Ausencia, decisión negativa y positiva no se confunden. Una valoración económica desfavorable no sustituye la decisión ni neutraliza impedimentos obligatorios. |
| Consolidar preparación; CU-009 §7.5, DA-008/DS-008 Consolidar preparación del Acta | preparacion_consolidada y referencia/contexto de condiciones | El Booleano no prueba preparación válida. Exige contexto obligatorio suficiente, Centro principal por Acta y conservación recuperable; este bloque aislado no basta. |
| Incorporación válida y participación independiente; CU-008 §7, PRC-003, DA-007 | alumnos_acta.id, alumno_id, acta_id y estado_participacion_id | No UK universal del par Alumno–Acta. Comparación de participación y control concurrente conservan política pendiente; no duplicar por cambiar código, Estado o texto. |
| Fechas funcionales y colecciones; CU-008/009 y §6 de este modelo | Contratos transversales referenciados; timestamps propios de las filas | Fecha se especifica en §4.24; Enlace/contactos se definen en §§4.33–4.38 y conservan dependencias de realización/histórico. La marca técnica no sustituye Fecha; no lista de ids o unicidad universal por Tipo. |
| Histórico y fundamento; CU-008/009, PRC-002/003 y §7 de este modelo | Referencias y contextos de filas actuales como parte del conjunto | Revisiones y aplicación de configuración definidas en §§4.16–4.20; vinculación y soporte recuperable definidos; faltan realización y contratos/comprobación completos de cada uso. Auditoria deshabilitada no elimina esa necesidad. |
| Acceso y pertenencia organizativa; fuentes de seguridad y configuración | Referencias permiten identificar contexto, no conceder permiso | Usuario/Rol/Permiso y asignaciones actuales tienen diccionario en §§4.26–4.30; historia, selección admisible y comprobación efectiva siguen pendientes de realización. |
| Economía y hechos académicos posteriores; fronteras de CU-008/009 | Fuera de las treinta y ocho relaciones del bloque | No se afirma cobro, rentabilidad, cumplimiento, realización de práctica o Resultado por existir Persona, Alumno, Acta o participación. |

El recorrido completo requiere resolver sus dependencias aplicables; no obliga a completar todos los módulos opcionales del producto. La representación lógica de ActaCentro no acredita su realización; no se añade un centro_id directo a Acta para sustituir la participación contextual.

### 2.2. Correspondencia organizativa

Empresa → empresas; Centro → centros; ActaCentro → centros_acta con identidad y datos propios. Contratos: DOM-003 §§7.1–7.6/12.24/30, DC-002 §§6.1–6.2/14.5–14.6/17–20 y DC-011 §§13.4/14 (asociaciones de ActaCentro). Estas fuentes fijan nulabilidad, clasificación, contactos y principalidad; su cita nominal no implica que todos los documentos DC estén seleccionados para entrega. El diccionario de esta especificación desarrolla la correspondencia de persistencia sin añadir atributos UML. El diccionario de Configuracion se desarrolla en §§4.13–4.15; selección contextual/metadatos de Tipo y conservación histórica continúan pendientes.

### 2.3. Correspondencia de clasificación y marco académico

Tipo → tipos, Titulo → titulos, Normativa → normativas; Titulo–Normativa → titulos_normativas para su pertenencia actual. Fuentes: DC-016 §§13.1–13.4 y DC-005 §§5/11–13, en coherencia con DOM-003 §§6/12.4–12.5 y DOM-004. Se reutiliza padre_id ya propuesto por el perfil; no se añade atributo UML padre_id. Naturaleza y nivel_descriptivo son usos distintos de Tipo. No se crea TituloNormativa como clase UML ni un concepto artificial de normativa aplicable.

### 2.4. Correspondencia de configuración

Configuracion → configuraciones; ParametroConfiguracion → parametros_configuracion; ValorConfiguracion → valores_configuracion. Fuente: DC-002 §§6.2/14.2–14.6, DOM-003 §§7.10–7.11/12 y catálogo DOM-004. Se conserva una Configuracion asignada por Empresa, compartible, más resolución de valores desde la general cuando proceda. No se crean ConfiguracionGeneral, ConfiguracionEspecifica o ConfiguracionEfectiva como nuevas clases o tablas. Parámetro define el contrato; valor conserva contenido propio de una pareja perfil–parámetro, no todo el conjunto efectivo.

### 2.5. Revisiones auxiliares de persistencia

Se proponen revisiones_parametros_configuracion, revisiones_configuracion y valores_revision_configuracion para desarrollar la historia exigida por DC-002 §14.4, DOM-003 y NOM-003 §§16.11/25.6. Son estructuras de datos con diccionario y garantías explícitas, no clases funcionales nuevas o una ampliación de Auditoria. Se distingue conservar una revisión completa de acreditar que una actuación la utilizó (§7.6).

### 2.6. Aplicación de configuración al episodio funcional

Se proponen aplicaciones_configuracion y valores_aplicacion_configuracion para enlazar un episodio de Acta o AlumnoActa con las revisiones y resoluciones utilizadas. Desarrollo de persistencia de DC-002 §14.4 y la conservación del contexto exigida por CU-008/009/DOM-003; no nuevas clases funcionales, superclase de actuaciones o sustituto de Auditoria. Referencias tipadas y condiciones conservan sus contratos responsables.

### 2.7. Soporte recuperable de condiciones

Se proponen contenidos_conservados, conjuntos_condiciones y componentes_condiciones como soporte auxiliar de persistencia de las referencias/contexto exigidos por DC-003 §6.10, DC-002 §14.4 y CU-008/009, coherente con las responsabilidades documentales de DC-028 y NOM-003 §§16.11/25.6. No se duplican las clases Documento/Enlace o Normativa ni se declara un nuevo mecanismo funcional de reconocimiento o auditoría.

### 2.8. Contratos mínimos de conservación

Se delimitan acta.contexto_inicial, acta.preparacion y alumno_acta.incorporacion_ordinaria desde CU-009 §§7.1–7.5, CU-008 §7 y DC-003 §6.10, con procesos PRC-002/003 y sus diagramas del recorrido inicial como trazabilidad complementaria. Definen contenido/cobertura del conjunto, sin añadir tablas o cambiar requisitos funcionales. Los contratos pendientes de otros recorridos no se consideran cubiertos por analogía.

### 2.9. Fecha y temporalidad

Fecha → fechas, con los diecinueve atributos de DC-018 §§13.1–13.3 y dos columnas derivadas de sus asociaciones: tipo_fecha_id y rectificada_id. Se elige la representación por componentes permitida por la fuente, conservando la precisión/ausencia y contexto. DOM-003 y los contratos de cada propietario delimitan el uso; no nueva clase Fechable, EventoCalendario obligatorio, columna temporal universal o formato SQL ya elegido.

### 2.10. Identidad docente y seguridad por ámbitos

Fuentes DC-001 §§21.2–21.3/26.2–26.5, DOM-003 y reglas de seguridad/configuración. Instructor → instructores, Usuario → usuarios, Rol → roles, Permiso → permisos; UsuarioRol → usuarios_rol y PermisoRol → permisos_rol. Las dos últimas son nombres lógicos propuestos para entidades con id propio conforme a NOM-003 §6.3: plural del término principal, sin convertirlas en pares sin identidad. Los nombres históricos usuario_rol/permiso_rol no se declaran tablas creadas ni migración ejecutada. No se añaden roles docentes/acceso a Persona ni atributos FK duplicados en UML.

### 2.11. Versiones y prueba de autorización

Versiones_usuarios_rol y versiones_permisos_rol desarrollan el histórico exigido por DC-001 §26.5, con Fechas/contexto de DC-018 y conservación de NOM-003 §16.11. Los perfiles lógicos de contenido de §§7.20–7.21 delimitan interpretación de asignación y autorización comprobada; no nuevas clases de dominio o sustituto de Auditoria. Los nombres auxiliares previstos en la fuente se adaptan a la correspondencia de datos actual, sin declarar una migración ejecutada.

### 2.12. Enlace y contactos del recorrido

Enlace → enlaces desde DC-028 §13.4; Direccion → direcciones, Email → emails, Telefono → telefonos desde DC-025 §§13/16; PersonaContacto → personas_contacto desde DC-032 y sus colecciones de DOM-003 §30/DC-002. La clasificación múltiple actual se representa mediante personas_contacto_funciones, sin nueva clase UML. Se reutilizan Tipo y referencias polimórficas con admisión por mecanismo; no un contacto universal o Persona copiada por organización.

### 2.13. Histórico tipado y destinos utilizados

DC-025 §13.4 exige versiones auxiliares por mecanismo antes de modificar y referencia a la versión/instantánea utilizada en comunicaciones/documentos cuando sea necesaria. DC-032 conserva identidad del vínculo al cambiar funciones y la trazabilidad exigible, sin periodos laborales añadidos. Este bloque concreta esas obligaciones en datos bajo NOM-003 §16.11: versiones_direcciones, versiones_emails, versiones_telefonos, versiones_personas_contacto y funciones_version_persona_contacto. No se prescribe una nueva clase UML ni se declara que las fuentes impongan estos nombres/tablas físicos.

### 2.14. Consumidores de capturas de destino

DC-026 §§13.4/13.9 fija referencia_historico, referencia_medio_contacto y destino_utilizado de NotificacionDestinatario, y separa uso, previsión, intento, envío, entrega, lectura y confirmación. DC-028 §§13.2–13.3 conserva identidad/uso documental y prohíbe recuperar una operación de modificación de Documento externo. §§7.31–7.34 concretan referencias de contenido y una ampliación acotada de conservación del recorrido inicial, sin nuevas tablas, clases UML o capacidades de comunicación.

## 3. Relaciones y claves de referencia

Cada referencia de la tabla siguiente es obligatoria. Son restricciones lógicas y nombres candidatos, no FK SQL construidas.

| Origen | Columna | Destino | Nombre lógico candidato |
|---|---|---|---|
| personas | tipo_documento_id | tipos.id | fk_personas_tipo_documento |
| personas | sexo_id | tipos.id | fk_personas_sexo |
| alumnos | id | personas.id | fk_alumnos_persona |
| actas | titulo_id | titulos.id | fk_actas_titulo |
| actas | empresa_id | empresas.id | fk_actas_empresa |
| actas | estado_acta_id | tipos.id | fk_actas_estado_acta |
| alumnos_acta | alumno_id | alumnos.id | fk_alumnos_acta_alumno |
| alumnos_acta | acta_id | actas.id | fk_alumnos_acta_acta |
| alumnos_acta | estado_participacion_id | tipos.id | fk_alumnos_acta_estado_participacion |
| actas_normativas | acta_id | actas.id | fk_actas_normativas_acta |
| actas_normativas | normativa_id | normativas.id | fk_actas_normativas_normativa |

PK simples: pk_personas(id), pk_alumnos(id), pk_actas(id) y pk_alumnos_acta(id). PK compuesta: pk_actas_normativas(acta_id, normativa_id); no otra UK idéntica redundante. Las referencias a tipos conservan usos distintos, aun apuntando a la misma tabla. Los destinos titulos/tipos/normativas se describen en §§4.9–4.11 y empresas en §4.6. Todos los destinos deben existir al realizar la referencia; no se crean registros ficticios para completar una FK.

Cardinalidades: Persona 1 → Alumno 0..1; Alumno 1 → AlumnoActa 0..*; Acta 1 → AlumnoActa 0..*; cada Acta tiene exactamente un Titulo, Empresa y Estado. Acta–Normativa mantiene 0..* bilateral mediante pares. Los catálogos referenciados pueden tener múltiples usos, sin exigir que una Persona o Acta ya tenga hijos para poder existir. Las demás participaciones de Acta permanecen en sus bloques, no se eliminan por quedar fuera de esta primera especificación.

### 3.1. Referencias organizativas

Estas ocho referencias se añaden a las once de la tabla anterior. La columna de ausencia distingue los extremos opcionales; no se modifica la obligatoriedad del bloque académico.

| Origen | Columna | Destino | Admite ausencia | Nombre lógico candidato |
|---|---|---|---|---|
| empresas | responsable_id | personas.id | Sí | fk_empresas_responsable |
| empresas | configuracion_id | configuraciones.id | No | fk_empresas_configuracion |
| centros | empresa_id | empresas.id | Sí | fk_centros_empresa |
| centros | responsable_id | personas.id | Sí | fk_centros_responsable |
| centros | tipo_centro_id | tipos.id | No | fk_centros_tipo_centro |
| centros_acta | acta_id | actas.id | No | fk_centros_acta_acta |
| centros_acta | centro_id | centros.id | No | fk_centros_acta_centro |
| centros_acta | funcion_id | tipos.id | No | fk_centros_acta_funcion |

PK simples añadidas: pk_empresas(id), pk_centros(id) y pk_centros_acta(id). Centro tiene cero o una Empresa y cero o una Persona responsable; Empresa tiene cero o una Persona responsable y exactamente una Configuracion asignada, compartible por varias Empresas. La consulta de la general para resolver un valor ausente no crea otra FK de Empresa.

Cada centros_acta identifica exactamente un Acta, un Centro y una función admitida. No hay UK universal del par Acta–Centro: el mismo Centro puede intervenir con funciones distintas. Las cardinalidades generales siguen siendo 0..* de participaciones para cada extremo, con la restricción adicional de principal de §7.1. No se copia la adscripción organizativa de Centro a la participación ni se exige igualdad centros.empresa_id = actas.empresa_id. La admisibilidad de un Centro externo se comprueba por su contexto.

Configuraciones se define en §4.13 y tipos en §4.9. Referenciar estos destinos no acredita que estén cargados o disponibles.

### 3.2. Referencias de clasificación y catálogo académico

| Origen | Columna | Destino | Admite ausencia | Nombre lógico candidato |
|---|---|---|---|---|
| tipos | padre_id | tipos.id | Sí | fk_tipos_padre |
| titulos | naturaleza_id | tipos.id | No | fk_titulos_naturaleza |
| titulos | nivel_descriptivo_id | tipos.id | Sí | fk_titulos_nivel_descriptivo |
| titulos_normativas | titulo_id | titulos.id | No | fk_titulos_normativas_titulo |
| titulos_normativas | normativa_id | normativas.id | No | fk_titulos_normativas_normativa |

PK simples añadidas: pk_tipos(id), pk_titulos(id), pk_normativas(id). PK compuesta pk_titulos_normativas(titulo_id, normativa_id), sin UK redundante idéntica. Un Tipo tiene cero o un padre y cero o múltiples hijos; se admiten varias raíces. Cada Titulo tiene una naturaleza y cero o un nivel descriptivo. Titulo–Normativa conserva multiplicidad 0..* bilateral, sin información propia de combinación. No se añade una relación entre Tipo y Normativa por analogía.

La FK autorreferenciada sólo asegura un destino existente: no evita ciclos largos, no verifica pertenencia a la rama efectiva y no materializa una política de administración. Las referencias académicas tampoco acreditan fuente oficial, vigencia o habilitación de una Persona.

### 3.3. Referencias de configuración

| Origen | Columna | Destino | Admite ausencia | Nombre lógico candidato |
|---|---|---|---|---|
| parametros_configuracion | tipo_valor_id | tipos.id | No | fk_parametros_configuracion_tipo_valor |
| parametros_configuracion | grupo_valores_tipo_id | tipos.id | Sí | fk_parametros_configuracion_grupo_valores_tipo |
| valores_configuracion | configuracion_id | configuraciones.id | No | fk_valores_configuracion_configuracion |
| valores_configuracion | parametro_id | parametros_configuracion.id | No | fk_valores_configuracion_parametro |
| valores_configuracion | valor_rol_id | roles.id | Sí | fk_valores_configuracion_valor_rol |
| valores_configuracion | valor_centro_id | centros.id | Sí | fk_valores_configuracion_valor_centro |
| valores_configuracion | valor_instructor_id | instructores.id | Sí | fk_valores_configuracion_valor_instructor |
| valores_configuracion | valor_tipo_id | tipos.id | Sí | fk_valores_configuracion_valor_tipo |

PK simples añadidas: pk_configuraciones(id), pk_parametros_configuracion(id), pk_valores_configuracion(id). La pareja (configuracion_id,parametro_id) distingue una única ficha, incluidos estados inactivos/eliminados lógicamente. Los extremos valor_* son opcionales individualmente, pero forman parte de la elección exclusiva de §7.3. Cada perfil tiene cero o múltiples fichas; cada definición puede utilizarse en cero o múltiples perfiles. No se crea segunda FK Empresa–Configuracion para resolver desde la general.

Roles e instructores tienen diccionario en §§4.25/4.27; sus garantías de uso, historia y aptitud siguen pendientes de realización. Su mención no crea una identidad ficticia, un Usuario, una concesión o un Instructor apto. Las referencias deben ser reales y admisibles al utilizarlas.

### 3.4. Referencias de las revisiones de configuración

| Origen | Columna | Destino | Admite ausencia | Nombre lógico candidato |
|---|---|---|---|---|
| revisiones_parametros_configuracion | parametro_id | parametros_configuracion.id | No | fk_rev_param_config_parametro |
| revisiones_parametros_configuracion | revision_anterior_id | revisiones_parametros_configuracion.id | Sí | fk_rev_param_config_anterior |
| revisiones_parametros_configuracion | tipo_valor_id | tipos.id | No | fk_rev_param_config_tipo_valor |
| revisiones_parametros_configuracion | grupo_valores_tipo_id | tipos.id | Sí | fk_rev_param_config_grupo_tipo |
| revisiones_configuracion | configuracion_id | configuraciones.id | No | fk_rev_config_configuracion |
| revisiones_configuracion | revision_anterior_id | revisiones_configuracion.id | Sí | fk_rev_config_anterior |
| valores_revision_configuracion | revision_configuracion_id | revisiones_configuracion.id | No | fk_val_rev_config_revision |
| valores_revision_configuracion | valor_configuracion_id | valores_configuracion.id | No | fk_val_rev_config_valor |
| valores_revision_configuracion | revision_parametro_id | revisiones_parametros_configuracion.id | No | fk_val_rev_config_rev_parametro |
| valores_revision_configuracion | valor_rol_id | roles.id | Sí | fk_val_rev_config_rol |
| valores_revision_configuracion | valor_centro_id | centros.id | Sí | fk_val_rev_config_centro |
| valores_revision_configuracion | valor_instructor_id | instructores.id | Sí | fk_val_rev_config_instructor |
| valores_revision_configuracion | valor_tipo_id | tipos.id | Sí | fk_val_rev_config_tipo |

PK simples en las tres tablas por id. Una definición y un perfil pueden tener cero o múltiples revisiones conservadas; cada revisión pertenece a una sola identidad actual, cuya conservación sigue exigible. Un perfil puede tener cero componentes de valor en una revisión que documente un conjunto propio realmente vacío. Cada componente pertenece a una revisión de perfil, una ficha de valor y una revisión de definición.

La ficha valor_configuracion_id debe corresponder al mismo perfil de la revisión y al mismo parámetro de revision_parametro_id. Se comprueba la correspondencia completa, no sólo tres FK independientes. No se añaden configuracion_id/parametro_id redundantes al componente histórico. Predecesor, secuencia y ausencia de bifurcaciones exigen las garantías de §7.5.

### 3.5. Referencias de aplicación de configuración

| Origen | Columna | Destino | Admite ausencia | Nombre lógico candidato |
|---|---|---|---|---|
| aplicaciones_configuracion | empresa_id | empresas.id | No | fk_aplic_config_empresa |
| aplicaciones_configuracion | revision_asignada_id | revisiones_configuracion.id | No | fk_aplic_config_revision_asignada |
| aplicaciones_configuracion | revision_general_id | revisiones_configuracion.id | No | fk_aplic_config_revision_general |
| valores_aplicacion_configuracion | aplicacion_id | aplicaciones_configuracion.id | No | fk_val_aplic_config_aplicacion |
| valores_aplicacion_configuracion | revision_parametro_id | revisiones_parametros_configuracion.id | No | fk_val_aplic_config_rev_parametro |
| valores_aplicacion_configuracion | valor_revision_id | valores_revision_configuracion.id | Sí | fk_val_aplic_config_valor_revision |

PK simples por id en las dos tablas. Cada aplicación pertenece a un elemento admitido y una Empresa contextual; puede tener cero o múltiples componentes únicamente según el conjunto completo declarado por el uso. Cada componente pertenece a una aplicación y una definición revisada. La opcionalidad individual de valor_revision_id no permite ausencia en los orígenes que exigen valor.

El par entidad_type + entidad_id no se cuenta entre estas seis FK: requiere admisión/resolución verificables y no una FK SQL convencional a cualquier tabla. En este bloque se admiten Acta y AlumnoActa, con identificadores de actas y alumnos_acta respectivamente. Otros conceptos/actuaciones quedan fuera de la admisión inicial, sin superclase artificial o ampliación automática del alcance. No se confunde AlumnoActa con Alumno/Persona por compartir números.

Los extremos de revisión asignada/general conservan funciones diferentes aunque puedan señalar la misma revisión cuando el perfil asignado sea la propia general. No se exige que sean distintos ni se añade una Configuracion efectiva asignada a Empresa.

### 3.6. Referencias de contenidos y conjuntos de condiciones

| Origen | Columna | Destino | Admite ausencia | Nombre lógico candidato |
|---|---|---|---|---|
| conjuntos_condiciones | empresa_id | empresas.id | No | fk_conj_condiciones_empresa |
| conjuntos_condiciones | contenido_regla_id | contenidos_conservados.id | No | fk_conj_condiciones_regla |
| componentes_condiciones | conjunto_id | conjuntos_condiciones.id | No | fk_comp_condiciones_conjunto |
| componentes_condiciones | contenido_id | contenidos_conservados.id | Sí | fk_comp_condiciones_contenido |
| componentes_condiciones | aplicacion_configuracion_id | aplicaciones_configuracion.id | Sí | fk_comp_condiciones_aplicacion |
| componentes_condiciones | normativa_id | normativas.id | Sí | fk_comp_condiciones_normativa |

PK simples por id en las tres tablas. Un contenido puede ser referenciado por varios componentes o contratos; no se le impone propietario funcional exclusivo por ese hecho. Cada conjunto corresponde a un único elemento/episodio y puede tener cero o múltiples componentes sólo según su contrato completo; cada componente pertenece a un solo conjunto. Se exige exactamente uno de contenido_id o aplicacion_configuracion_id. Normativa_id es contexto adicional condicional, no una tercera alternativa de soporte.

El par entidad_type/id del conjunto conserva la misma admisión/resolución inicial de §3.5 y no se cuenta como FK convencional. Las referencias textuales a contenido/conjunto de §7.9 se resuelven por identidad interna inequívoca y se comprueban por su contrato; no se añaden a este recuento como si fueran FK SQL creadas.

### 3.7. Clasificación y rectificación de Fecha

| Origen | Columna | Destino | Admite ausencia | Nombre lógico candidato |
|---|---|---|---|---|
| fechas | tipo_fecha_id | tipos.id | No | fk_fechas_tipo_fecha |
| fechas | rectificada_id | fechas.id | Sí | fk_fechas_rectificada |

PK pk_fechas(id). Cada Fecha tiene exactamente un Tipo y cero o una Fecha antecedente rectificada; una Fecha puede conservar cero o múltiples rectificaciones históricas. Multiplicidad no significa aceptar automáticamente propuestas incompatibles. La referencia al propietario por entidad_type/id no es una FK SQL convencional y no forma parte del recuento de estas dos referencias.

Admisión inicial del recorrido, por concepto y tabla responsable:

| Concepto propietario | Destino | Colección/uso que justifica su admisión |
|---|---|---|
| Persona | personas | fechas_personales |
| Alumno | alumnos | fechas_academicas |
| Acta | actas | fechas_acta |
| AlumnoActa | alumnos_acta | fechas_participacion |
| ActaCentro | centros_acta | fechas_participacion |
| Titulo | titulos | fechas_definicion |
| Normativa | normativas | fechas_normativas |
| Instructor | instructores | fechas_docentes |
| Usuario | usuarios | fechas_acceso |
| UsuarioRol | usuarios_rol | fechas_asignacion |
| PermisoRol | permisos_rol | fechas_asignacion |

La tabla anterior documenta conceptos admitidos, no literales físicos de entidad_type ni permiso para construir consultas desde el texto recibido. El registro de discriminadores debe fijar tokens estables, resolución y usos antes de escritura real; se conserva la misma identidad semántica en todas las referencias del recorrido. No se admite automáticamente toda tabla del esquema. Compartir un id Persona/Alumno no permite resolver el propietario sin el discriminador ni cambiarlo por conveniencia.

### 3.8. Referencias de identidad docente, acceso y asignaciones

| Origen | Columna | Destino | Admite ausencia | Nombre lógico candidato |
|---|---|---|---|---|
| instructores | id | personas.id | No | fk_instructores_persona |
| usuarios | persona_id | personas.id | Sí | fk_usuarios_persona |
| usuarios | situacion_acceso_id | tipos.id | Sí | fk_usuarios_situacion_acceso |
| usuarios_rol | usuario_id | usuarios.id | No | fk_usuarios_rol_usuario |
| usuarios_rol | rol_id | roles.id | No | fk_usuarios_rol_rol |
| usuarios_rol | asignado_por_usuario_id | usuarios.id | Sí | fk_usuarios_rol_asignador |
| usuarios_rol | origen_id | tipos.id | No | fk_usuarios_rol_origen |
| usuarios_rol | tipo_ambito_id | tipos.id | No | fk_usuarios_rol_tipo_ambito |
| usuarios_rol | empresa_ambito_id | empresas.id | Sí | fk_usuarios_rol_empresa_ambito |
| usuarios_rol | centro_ambito_id | centros.id | Sí | fk_usuarios_rol_centro_ambito |
| usuarios_rol | acta_ambito_id | actas.id | Sí | fk_usuarios_rol_acta_ambito |
| permisos_rol | rol_id | roles.id | No | fk_permisos_rol_rol |
| permisos_rol | permiso_id | permisos.id | No | fk_permisos_rol_permiso |
| permisos_rol | asignado_por_usuario_id | usuarios.id | Sí | fk_permisos_rol_asignador |
| permisos_rol | origen_id | tipos.id | No | fk_permisos_rol_origen |
| permisos_rol | tipo_ambito_id | tipos.id | No | fk_permisos_rol_tipo_ambito |
| permisos_rol | empresa_ambito_id | empresas.id | Sí | fk_permisos_rol_empresa_ambito |
| permisos_rol | centro_ambito_id | centros.id | Sí | fk_permisos_rol_centro_ambito |
| permisos_rol | acta_ambito_id | actas.id | Sí | fk_permisos_rol_acta_ambito |

PK simples por id en las seis tablas, con id compartido con Persona sólo en Instructor. Usuario tiene identidad propia y cero o una Persona; una Persona tiene cero o un Usuario por la unicidad de persona_id informado. No se obliga a que toda Persona sea Usuario ni a toda cuenta sin Persona a ser técnica.

UsuarioRol enlaza exactamente Usuario/Rol; PermisoRol exactamente Rol/Permiso. Los extremos inversos admiten 0..* asignaciones en la estructura general. La garantía funcional de Rol por defecto es una restricción adicional sobre el conjunto aplicable, no una multiplicidad que se satisfaga contando cualquier fila histórica/futura. Asignador inicial no es sujeto ni autor de todos los cambios posteriores. No FK universal Usuario–Empresa ni concesión directa Usuario–Permiso añadidas por rutina.

### 3.9. Referencias del historial de asignaciones

| Origen | Columna | Destino | Admite ausencia | Nombre lógico candidato |
|---|---|---|---|---|
| versiones_usuarios_rol | asignacion_id | usuarios_rol.id | No | fk_v_usr_rol_asignacion |
| versiones_usuarios_rol | version_anterior_id | versiones_usuarios_rol.id | Sí | fk_v_usr_rol_anterior |
| versiones_usuarios_rol | actor_usuario_id | usuarios.id | Sí | fk_v_usr_rol_actor |
| versiones_usuarios_rol | contenido_contexto_id | contenidos_conservados.id | No | fk_v_usr_rol_contexto |
| versiones_usuarios_rol | fecha_actuacion_id | fechas.id | No | fk_v_usr_rol_fecha |
| versiones_usuarios_rol | usuario_id | usuarios.id | No | fk_v_usr_rol_usuario |
| versiones_usuarios_rol | rol_id | roles.id | No | fk_v_usr_rol_rol |
| versiones_usuarios_rol | asignado_por_usuario_id | usuarios.id | Sí | fk_v_usr_rol_asignador |
| versiones_usuarios_rol | origen_id | tipos.id | No | fk_v_usr_rol_origen |
| versiones_usuarios_rol | tipo_ambito_id | tipos.id | No | fk_v_usr_rol_tipo_ambito |
| versiones_usuarios_rol | empresa_ambito_id | empresas.id | Sí | fk_v_usr_rol_empresa |
| versiones_usuarios_rol | centro_ambito_id | centros.id | Sí | fk_v_usr_rol_centro |
| versiones_usuarios_rol | acta_ambito_id | actas.id | Sí | fk_v_usr_rol_acta |
| versiones_permisos_rol | asignacion_id | permisos_rol.id | No | fk_v_perm_rol_asignacion |
| versiones_permisos_rol | version_anterior_id | versiones_permisos_rol.id | Sí | fk_v_perm_rol_anterior |
| versiones_permisos_rol | actor_usuario_id | usuarios.id | Sí | fk_v_perm_rol_actor |
| versiones_permisos_rol | contenido_contexto_id | contenidos_conservados.id | No | fk_v_perm_rol_contexto |
| versiones_permisos_rol | fecha_actuacion_id | fechas.id | No | fk_v_perm_rol_fecha |
| versiones_permisos_rol | rol_id | roles.id | No | fk_v_perm_rol_rol |
| versiones_permisos_rol | permiso_id | permisos.id | No | fk_v_perm_rol_permiso |
| versiones_permisos_rol | asignado_por_usuario_id | usuarios.id | Sí | fk_v_perm_rol_asignador |
| versiones_permisos_rol | origen_id | tipos.id | No | fk_v_perm_rol_origen |
| versiones_permisos_rol | tipo_ambito_id | tipos.id | No | fk_v_perm_rol_tipo_ambito |
| versiones_permisos_rol | empresa_ambito_id | empresas.id | Sí | fk_v_perm_rol_empresa |
| versiones_permisos_rol | centro_ambito_id | centros.id | Sí | fk_v_perm_rol_centro |
| versiones_permisos_rol | acta_ambito_id | actas.id | Sí | fk_v_perm_rol_acta |

PK simples por id en las dos tablas. Cada versión pertenece a exactamente una asignación y conserva su estado completo, con un predecesor opcional de esa misma identidad. Los sujetos/ámbito capturados deben corresponder al estado realmente conservado en el episodio; no se validan contra la fila actual posterior para reinterpretarlos.

Fecha_actuacion_id debe pertenecer a la UsuarioRol o PermisoRol de asignacion_id, con Tipo/contexto de actuación compatibles. No se añade el historial como propietario de Fecha. Contenido_contexto_id debe contener el contexto de la misma asignación/versión y ser recuperable. Existencia aislada de las FK no asegura esas correspondencias ni la autorización del cambio.

### 3.10. Referencias de Enlace y contacto

| Origen | Columna | Destino | Admite ausencia | Nombre lógico candidato |
|---|---|---|---|---|
| enlaces | tipo_enlace_id | tipos.id | No | fk_enlaces_tipo_enlace |
| direcciones | tipo_direccion_id | tipos.id | No | fk_direcciones_tipo_direccion |
| direcciones | tipo_via_id | tipos.id | Sí | fk_direcciones_tipo_via |
| emails | tipo_email_id | tipos.id | No | fk_emails_tipo_email |
| telefonos | tipo_telefono_id | tipos.id | No | fk_telefonos_tipo_telefono |
| personas_contacto | persona_id | personas.id | No | fk_personas_contacto_persona |
| personas_contacto_funciones | persona_contacto_id | personas_contacto.id | No | fk_contacto_funciones_vinculo |
| personas_contacto_funciones | tipo_id | tipos.id | No | fk_contacto_funciones_tipo |

PK simples por id en las cinco entidades. PK compuesta de personas_contacto_funciones(persona_contacto_id,tipo_id), sin UK redundante. La clasificación del vínculo es múltiple 0..*; la de cada medio/Enlace es una función principal obligatoria. Tipo_via es segunda clasificación opcional de Dirección, no otra función principal.

Propiedad y admisión inicial del bloque de datos:

| Mecanismo | Elementos del recorrido incluidos | Delimitación |
|---|---|---|
| Direccion/Email/Telefono | Persona, Empresa y Centro | Tokens persona/empresa/centro de DC-025 §16. La admisión global de otros propietarios en esa fuente se conserva, pero sus diccionarios/usos externos no se incorporan aquí por arrastre. |
| PersonaContacto | Empresa o Centro, con una Persona real | Tokens empresa/centro ya fijados por DC-032; no se extiende a lugares o recursos sin cerrar su contrato. |
| Enlace | Empresa, Acta, AlumnoActa, ActaCentro y Normativa mediante sus colecciones actuales | Admisión lógica de este recorrido; registro de tokens/control de existencia y contexto pendientes de realización. Documento y otros propietarios funcionalmente admitidos conservan su diseño responsable. |

Los pares entidad_type/id no se cuentan como las ocho FK: son referencias polimórficas admitidas que necesitan resolución verificable. No crear una FK a cualquier tabla ni sustituir Persona por Alumno/Instructor en medios personales heredados. Un valor de id compartido o texto de nombre no resuelve propietario por sí solo.

### 3.11. Referencias de versiones de medios y vínculos

| Origen | Columna | Destino | Admite ausencia | Nombre lógico candidato |
|---|---|---|---|---|
| versiones_direcciones | registro_id | direcciones.id | No | fk_versiones_direcciones_registro |
| versiones_direcciones | version_anterior_id | versiones_direcciones.id | Sí | fk_versiones_direcciones_anterior |
| versiones_direcciones | actor_usuario_id | usuarios.id | Sí | fk_versiones_direcciones_actor |
| versiones_direcciones | contenido_contexto_id | contenidos_conservados.id | No | fk_versiones_direcciones_contexto |
| versiones_direcciones | tipo_direccion_id | tipos.id | No | fk_versiones_direcciones_tipo_direccion |
| versiones_direcciones | tipo_via_id | tipos.id | Sí | fk_versiones_direcciones_tipo_via |
| versiones_emails | registro_id | emails.id | No | fk_versiones_emails_registro |
| versiones_emails | version_anterior_id | versiones_emails.id | Sí | fk_versiones_emails_anterior |
| versiones_emails | actor_usuario_id | usuarios.id | Sí | fk_versiones_emails_actor |
| versiones_emails | contenido_contexto_id | contenidos_conservados.id | No | fk_versiones_emails_contexto |
| versiones_emails | tipo_email_id | tipos.id | No | fk_versiones_emails_tipo_email |
| versiones_telefonos | registro_id | telefonos.id | No | fk_versiones_telefonos_registro |
| versiones_telefonos | version_anterior_id | versiones_telefonos.id | Sí | fk_versiones_telefonos_anterior |
| versiones_telefonos | actor_usuario_id | usuarios.id | Sí | fk_versiones_telefonos_actor |
| versiones_telefonos | contenido_contexto_id | contenidos_conservados.id | No | fk_versiones_telefonos_contexto |
| versiones_telefonos | tipo_telefono_id | tipos.id | No | fk_versiones_telefonos_tipo_telefono |
| versiones_personas_contacto | registro_id | personas_contacto.id | No | fk_versiones_personas_contacto_registro |
| versiones_personas_contacto | version_anterior_id | versiones_personas_contacto.id | Sí | fk_versiones_personas_contacto_anterior |
| versiones_personas_contacto | actor_usuario_id | usuarios.id | Sí | fk_versiones_personas_contacto_actor |
| versiones_personas_contacto | contenido_contexto_id | contenidos_conservados.id | No | fk_versiones_personas_contacto_contexto |
| versiones_personas_contacto | persona_id | personas.id | No | fk_versiones_personas_contacto_persona |
| funciones_version_persona_contacto | version_persona_contacto_id | versiones_personas_contacto.id | No | fk_funciones_version_contacto_version |
| funciones_version_persona_contacto | tipo_id | tipos.id | No | fk_funciones_version_contacto_tipo |

PK simples por id de las cuatro versiones. PK compuesta funciones_version_persona_contacto(version_persona_contacto_id,tipo_id), sin otra UK redundante. La pertenencia de cada versión a su registro y a su predecesora exige correspondencia del mismo mecanismo y registro, no sólo existencia de las FK.

Entidad_type/id y persona_id se capturan para interpretar la historia, pero deben coincidir con los extremos invariables de su registro. La pareja polimórfica conserva la admisión de §3.10; no se cuenta como FK convencional. No se añaden propietarios admitidos, Fechas universales ni columnas de historial en las clases UML. Las referencias tipadas de destinos en contenido de §7.29 requieren resolución propia; no se contabilizan como FK SQL de estas tablas.

## 4. Columnas lógicas completas del bloque

### 4.1. personas

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK; identidad estable de Persona |
| numero_documento | Texto | No | — | Identificación principal con tipo_documento_id; conservar letras/ceros y validar según su Tipo |
| nombre | Texto | No | — | Nombre no blanco |
| primer_apellido | Texto | No | — | Primer apellido no blanco |
| segundo_apellido | Texto | Sí | — | Ausencia legítima; no texto de relleno |
| observaciones | Texto | Sí | — | Anotación complementaria, no dato estructural sustitutivo |
| activo | Booleano | No | true | Disponibilidad de Persona |
| created_at | Instante UTC | No | Sistema | Creación técnica de esta fila |
| updated_at | Instante UTC | No | Sistema | Última modificación; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica sólo bajo actuación autorizada |
| tipo_documento_id | Identidad de 64 bits | No | — | Referencia a tipos.id; uso persona.tipo_documento |
| sexo_id | Identidad de 64 bits | No | — | Referencia a tipos.id; uso persona.sexo |

### 4.2. alumnos

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Desde personas.id | PK y FK compartida; no generación independiente ni persona_id adicional |
| codigo_alumno | Texto | Sí | — | Referencia académica opcional, única cuando informada en el Sistema |
| observaciones_academicas | Texto | Sí | — | Información propia de la condición de Alumno |
| activo | Booleano | No | true | Disponibilidad académica independiente de Persona.activo |
| created_at | Instante UTC | No | Sistema | Creación técnica de la extensión Alumno |
| updated_at | Instante UTC | No | Sistema | Modificación de la extensión, no de Persona |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica de esta extensión bajo actuación admitida |

### 4.3. actas

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK; no sustituida por referencia |
| referencia | Texto | No | — | No blanca; distinción por Empresa + ejercicio + referencia |
| ejercicio_referencia | Entero | No | — | Ejercicio informado, no calculado desde created_at o año actual |
| codigo | Texto | Sí | — | Auxiliar; ámbito de unicidad por resolver antes del uso que lo requiera |
| nombre | Texto | No | — | Denominación no blanca; no clave única |
| descripcion | Texto | Sí | — | Descripción complementaria |
| motivo_iniciativa | Texto | Sí | — | Motivo cuando conste |
| procedencia_iniciativa | Texto | Sí | — | Procedencia cuando conste |
| decision_realizacion | Booleano | Sí | — | Decisión expresa; ausencia, false y true distintos |
| fundamento_decision | Texto | Sí | — | Necesario en contenido suficiente cuando la decisión lo exija |
| preparacion_consolidada | Booleano | No | false | Hecho de preparación; no equivalente a Estado o activo |
| contexto_condiciones | Texto | Sí | — | Contenido suficiente cuando se requiera preparar; no motor de reglas por texto libre |
| referencia_condiciones | Texto | Sí | — | Referencia recuperable a condiciones/fuentes usadas; necesaria al consolidar preparación |
| observaciones | Texto | Sí | — | Anotación complementaria |
| activo | Booleano | No | true | Disponibilidad, no cierre o preparación |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Modificación técnica, no Fecha funcional |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica autorizada; no efecto de desactivación |
| titulo_id | Identidad de 64 bits | No | — | Referencia a titulos.id |
| empresa_id | Identidad de 64 bits | No | — | Referencia a empresas.id responsable |
| estado_acta_id | Identidad de 64 bits | No | — | Referencia a tipos.id; uso acta.estado_acta, sin estado inicial inventado |

### 4.4. alumnos_acta

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK propia de la participación; distinta de Alumno.id |
| codigo_expediente | Texto | Sí | — | Distinción cuando informado dentro del Acta concreta |
| contexto_incorporacion | Texto | No | — | Contexto suficiente, no blanco |
| referencia_condiciones | Texto | No | — | Referencia suficiente y recuperable al conjunto utilizado |
| observaciones | Texto | Sí | — | Complementaria; no acredita cumplimiento |
| activo | Booleano | No | true | Disponibilidad de esta participación |
| created_at | Instante UTC | No | Sistema | Creación técnica de la participación |
| updated_at | Instante UTC | No | Sistema | Modificación técnica de esta fila |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica bajo actuación admitida |
| alumno_id | Identidad de 64 bits | No | — | Referencia a alumnos.id, no a una Persona sin condición de Alumno |
| acta_id | Identidad de 64 bits | No | — | Referencia al Acta de esta participación |
| estado_participacion_id | Identidad de 64 bits | No | — | Referencia a tipos.id; uso alumno_acta.estado_participacion |

### 4.5. actas_normativas

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| acta_id | Identidad de 64 bits | No | — | Parte de PK compuesta y referencia a actas.id |
| normativa_id | Identidad de 64 bits | No | — | Parte de PK compuesta y referencia a normativas.id |

Los timestamps de alumnos son de su propia fila, ya previstos por DC-001 §26.5, aunque no se redeclaren como miembros UML heredados. No se copian las modificaciones de Persona a Alumno por rutina. Persona.activo, Alumno.activo y AlumnoActa.activo tienen ámbitos distintos. La eliminación lógica y la disponibilidad no se sincronizan automáticamente ni crean nuevas facultades de borrado.

### 4.6. empresas

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable de Empresa |
| codigo | Texto | Sí | — | Referencia interna única cuando informada dentro del Sistema, incluso para antecedentes inactivos o eliminados lógicamente |
| razon_social | Texto | No | — | Denominación legal o administrativa no blanca; no única por sí sola |
| nombre_comercial | Texto | Sí | — | Denominación distinta cuando exista; sin copia automática de razon_social |
| identificacion_fiscal | Texto | Sí | — | Conservar letras y ceros; validación según esquema/emisor, sin equipararla al documento personal |
| descripcion | Texto | Sí | — | Contexto organizativo; no sustituye relaciones o facultades |
| observaciones | Texto | Sí | — | Anotación complementaria |
| activo | Booleano | No | true | Disponibilidad propia, sin cascada |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica bajo actuación admitida |
| responsable_id | Identidad de 64 bits | Sí | — | Persona responsable de referencia; no Usuario, autor o permiso implícitos |
| configuracion_id | Identidad de 64 bits | No | — | Configuracion asignada, general o específica; referencia resuelta, sin id numérico inicial supuesto |

### 4.7. centros

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable de Centro |
| codigo | Texto | Sí | — | Referencia interna única cuando informada dentro del Sistema, sin liberación por baja lógica |
| nombre | Texto | No | — | Denominación no blanca; no prueba aptitud, propiedad o personalidad jurídica |
| nombre_comercial | Texto | Sí | — | Denominación alternativa significativa; sin copia automática |
| descripcion | Texto | Sí | — | Contexto organizativo; sin aforo general o principalidad implícitos |
| observaciones | Texto | Sí | — | Información complementaria del Centro |
| activo | Booleano | No | true | Disponibilidad propia; no prueba aptitud de una actividad |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica bajo actuación admitida |
| empresa_id | Identidad de 64 bits | Sí | — | Adscripción o referencia organizativa opcional; no propiedad jurídica |
| responsable_id | Identidad de 64 bits | Sí | — | Persona responsable opcional, independiente de la responsable de Empresa |
| tipo_centro_id | Identidad de 64 bits | No | — | Modalidad de Centro admitida por el uso y Configuracion; no función en Acta |

### 4.8. centros_acta

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad propia de ActaCentro, no PK compuesta del par |
| contexto_participacion | Texto | No | — | Objeto y alcance suficientes de la participación funcional |
| referencia_condiciones | Texto | No | — | Referencia interpretable y recuperable a las condiciones aplicables |
| referencia_fuente | Texto | No | — | Procedencia identificable de la información conservada |
| contexto_planificacion | Texto | Sí | — | Previsión organizativa, diferenciada de confirmación o ejecución |
| fundamento_registro | Texto | No | — | Fundamento suficiente de la participación; no determina principalidad por texto |
| limites_conservacion | Texto | Sí | — | Límites conocidos; no implementa recuperación histórica por sí solo |
| incidencias | Texto | Sí | — | Incidencias propias de esta relación |
| observaciones | Texto | Sí | — | Información complementaria |
| activo | Booleano | No | true | Disponibilidad de la relación; no equivale a vigencia temporal o intervención realizada |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica sólo bajo actuación admitida |
| acta_id | Identidad de 64 bits | No | — | Acta de esta participación |
| centro_id | Identidad de 64 bits | No | — | Centro participante; no ubicación física automática |
| funcion_id | Identidad de 64 bits | No | — | Función contextual admitida; principalidad sólo mediante esta clasificación |

La correspondencia lógica propuesta de ActaCentro es centros_acta: pluraliza el Centro participante y explicita el contexto Acta, como nombre funcional de la participación (NOM-003 §§6.3/7.11). No es una asociación simple sin datos propios, ni un cambio del nombre UML, ni un nombre deducido por el ORM. No se incorporan es_principal, centro_principal_id en Empresa, centro_id en Acta o aforo general en Centro.

### 4.9. tipos

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable, sin reutilización |
| codigo | Texto | No | — | Referencia funcional única del catálogo, incluidos antecedentes; conserva ceros y no codifica nivel/padre |
| nombre | Texto | No | — | Denominación comprensible en su contexto; no UK global |
| descripcion | Texto | Sí | — | Explicación exigible cuando el uso o significado la necesite; no depósito de reglas ejecutables |
| orden | Entero | No | 0 | No negativo, relativo a hermanos o raíces; admite empates y desempate estable por id |
| activo | Booleano | No | true | Disponibilidad operativa; no vigencia ni cascada |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica bajo actuación admitida; conserva identidad y referencias |
| padre_id | Identidad de 64 bits | Sí | — | Referencia a tipos.id; ausencia para raíz, sin autopadre o ciclos |

### 4.10. titulos

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable, sin reutilización |
| codigo | Texto | Sí | — | Código interno único cuando informado en el catálogo académico; no se reutiliza para otra identidad |
| nombre | Texto | No | — | Denominación oficial o reconocida, diferenciando título/licencia |
| abreviatura | Texto | Sí | — | Denominación abreviada, no clave única o acreditación |
| descripcion | Texto | Sí | — | Síntesis general; no sustituye requisitos estructurados |
| atribuciones | Texto | Sí | — | Síntesis respaldada por autoridad; no habilitación individual |
| observaciones | Texto | Sí | — | Anotación complementaria, sin sustituir fundamento o histórico |
| activo | Booleano | No | true | Disponibilidad operativa; no vigencia ni cascada |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica bajo actuación admitida; conserva identidad y referencias |
| naturaleza_id | Identidad de 64 bits | No | — | Tipo admitido por el uso naturaleza de entrada académica; no una hoja con el nombre del título |
| nivel_descriptivo_id | Identidad de 64 bits | Sí | — | Tipo descriptivo contextual; no requisito o jerarquía de habilitación |

### 4.11. normativas

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable, sin reutilización |
| codigo | Texto | Sí | — | Referencia interna única cuando informada en su catálogo |
| denominacion | Texto | No | — | Denominación identificable de la disposición |
| referencia_oficial | Texto | No | — | Cita o identificador suficiente y estable de la disposición; no reasignable a otra norma |
| organismo_emisor | Texto | Sí | — | Denominación respaldada del emisor cuando conocida |
| ambito | Texto | Sí | — | Descripción territorial/material/funcional; no regla ejecutable de aplicabilidad |
| version_fuente | Texto | Sí | — | Edición o redacción consultada cuando conocida/exigible; no historial completo |
| descripcion | Texto | Sí | — | Síntesis documental sin modificar el documento externo |
| observaciones | Texto | Sí | — | Anotación complementaria, sin sustituir fundamento o histórico |
| activo | Booleano | No | true | Disponibilidad operativa; no vigencia ni cascada |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica bajo actuación admitida; conserva identidad y referencias |

### 4.12. titulos_normativas

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| titulo_id | Identidad de 64 bits | No | — | Parte de PK compuesta y referencia a titulos.id |
| normativa_id | Identidad de 64 bits | No | — | Parte de PK compuesta y referencia a normativas.id |

### 4.13. configuraciones

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable, sin reutilización |
| codigo | Texto | No | — | Código funcional estable y único; el texto 1 queda reservado a la general, sin imponer id=1 |
| nombre | Texto | No | — | Denominación no blanca; coincidencia no permite fusionar perfiles |
| descripcion | Texto | Sí | — | Finalidad del perfil, sin propiedad exclusiva de una Empresa |
| observaciones | Texto | Sí | — | Anotación complementaria; no sustituye contenido tipado o histórico |
| activo | Booleano | No | true | Disponibilidad de esta fila; sin cascada ni permisos implícitos |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica bajo actuación admitida; conserva identidad y referencias |

### 4.14. parametros_configuracion

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable, sin reutilización |
| clave | Texto | No | — | Clave funcional estable y única del ajuste, no reutilizable para otro significado |
| nombre | Texto | No | — | Denominación reconocible y no blanca |
| descripcion | Texto | Sí | — | Explicación del contrato; no código, expresión o consulta ejecutables |
| editable | Booleano | No | — | Admisibilidad de mantener valores; se informa expresamente, sin inicial supuesto ni permiso implícito |
| admite_especifica | Booleano | No | — | Admite valor propio en perfil específico; se informa expresamente |
| obligatorio_en_general | Booleano | No | — | Exige valor general admisible; false no elimina exigencia de un uso concreto |
| observaciones | Texto | Sí | — | Anotación complementaria; no sustituye contenido tipado o histórico |
| activo | Booleano | No | true | Disponibilidad de esta fila; sin cascada ni permisos implícitos |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica bajo actuación admitida; conserva identidad y referencias |
| tipo_valor_id | Identidad de 64 bits | No | — | Tipo que define la única representación de contenido admitida |
| grupo_valores_tipo_id | Identidad de 64 bits | Sí | — | Anclaje general admitido; obligatorio para contenido Tipo y ausente para otros tipos de contenido |

### 4.15. valores_configuracion

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable, sin reutilización |
| valor_texto | Texto | Sí | — | Representación de texto; blanco sólo si lo permite el contrato de la clave |
| valor_booleano | Booleano | Sí | — | Representación booleana; false es contenido presente |
| valor_entero | Entero de 64 bits | Sí | — | Representación entera; cero es contenido presente |
| valor_decimal | Decimal exacto | Sí | — | Representación decimal exacta; cero presente; escala/capacidad física pendientes |
| valor_fecha | Fecha de calendario | Sí | — | Opción de calendario sin hora; no registro de hecho funcional Fecha |
| valor_instante | Instante interpretable | Sí | — | Opción con fecha/hora, zona y precisión interpretables; no timestamp técnico |
| observaciones | Texto | Sí | — | Anotación complementaria; no sustituye contenido tipado o histórico |
| activo | Booleano | No | true | Disponibilidad de esta fila; sin cascada ni permisos implícitos |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Eliminación lógica bajo actuación admitida; conserva identidad y referencias |
| configuracion_id | Identidad de 64 bits | No | — | Perfil propietario único de la ficha |
| parametro_id | Identidad de 64 bits | No | — | Definición única que interpreta su contenido |
| valor_rol_id | Identidad de 64 bits | Sí | — | Referencia tipada a Rol cuando el parámetro la admite; no asigna Roles |
| valor_centro_id | Identidad de 64 bits | Sí | — | Referencia tipada a Centro propuesto, no participación efectiva |
| valor_instructor_id | Identidad de 64 bits | Sí | — | Referencia tipada a Instructor propuesto, no asignación efectiva |
| valor_tipo_id | Identidad de 64 bits | Sí | — | Referencia tipada a valor Tipo admisible según anclaje/contexto efectivos |

### 4.16. revisiones_parametros_configuracion

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable de la revisión o componente; no identidad nueva de dominio |
| parametro_id | Identidad de 64 bits | No | — | Definición actual cuya identidad estable se revisa |
| numero_revision | Entero | No | — | Ordinal positivo por parámetro, único y creciente; no calculado por fecha |
| revision_anterior_id | Identidad de 64 bits | Sí | — | Revisión previa del mismo parámetro; ausente sólo en primera revisión conservada |
| clave | Texto | No | Desde definición | Clave funcional conservada de la definición |
| nombre | Texto | No | Desde definición | Denominación conservada |
| descripcion | Texto | Sí | Desde definición | Descripción conservada, sin ejecución como regla |
| editable | Booleano | No | Desde definición | Contrato conservado; false es valor presente |
| admite_especifica | Booleano | No | Desde definición | Contrato conservado de particularización |
| obligatorio_en_general | Booleano | No | Desde definición | Contrato conservado de exigencia general |
| tipo_valor_id | Identidad de 64 bits | No | Desde definición | Identidad de la clase de contenido utilizada, junto con significado recuperable |
| grupo_valores_tipo_id | Identidad de 64 bits | Sí | Desde definición | Anclaje utilizado cuando el contenido sea Tipo |
| referencia_contrato | Texto | No | — | Referencia estable a contenido/versión recuperables del contrato del ajuste, unidad/límites/uso pertinentes |
| referencia_clasificacion | Texto | No | — | Contenido/versión recuperables de semántica y selección de Tipo necesarias para interpretar la definición; no enlace a fila mutable aislada |
| observaciones | Texto | Sí | Desde definición | Anotación conservada |
| activo_origen | Booleano | No | Desde definición | Disponibilidad de la definición en el estado capturado, no disponibilidad de la revisión |
| deleted_at_origen | Instante UTC | Sí | Desde definición | Eliminación lógica de la definición capturada cuando exista |
| registrado_at | Instante UTC | No | Sistema | Registro técnico de la revisión, no Fecha funcional ni prueba de aplicación anterior |
| referencia_actor | Texto | Sí | — | Identidad/origen de actuación interpretable cuando exista; no Persona o Usuario ficticios |
| referencia_origen | Texto | No | — | Procedencia verificable de la actuación o establecimiento de la referencia inicial |
| fundamento_revision | Texto | No | — | Motivo y alcance suficientes de lo conservado; no declaración de auditoría |

### 4.17. revisiones_configuracion

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable de la revisión o componente; no identidad nueva de dominio |
| configuracion_id | Identidad de 64 bits | No | — | Perfil actual cuya identidad estable se conserva |
| numero_revision | Entero | No | — | Ordinal positivo por perfil, único y creciente |
| revision_anterior_id | Identidad de 64 bits | Sí | — | Revisión anterior del mismo perfil; ausente sólo en primera conservada |
| codigo | Texto | No | Desde perfil | Código funcional conservado; texto 1 identifica general, no PK |
| nombre | Texto | No | Desde perfil | Nombre conservado |
| descripcion | Texto | Sí | Desde perfil | Descripción conservada |
| observaciones | Texto | Sí | Desde perfil | Anotaciones conservadas |
| activo_origen | Booleano | No | Desde perfil | Disponibilidad del perfil capturado |
| deleted_at_origen | Instante UTC | Sí | Desde perfil | Baja lógica capturada, no retirada de esta revisión |
| registrado_at | Instante UTC | No | Sistema | Registro técnico de la revisión, no Fecha funcional ni prueba de aplicación anterior |
| referencia_actor | Texto | Sí | — | Identidad/origen de actuación interpretable cuando exista; no Persona o Usuario ficticios |
| referencia_origen | Texto | No | — | Procedencia verificable de la actuación o establecimiento de la referencia inicial |
| fundamento_revision | Texto | No | — | Motivo y alcance suficientes de lo conservado; no declaración de auditoría |

### 4.18. valores_revision_configuracion

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable de la revisión o componente; no identidad nueva de dominio |
| revision_configuracion_id | Identidad de 64 bits | No | — | Revisión completa del perfil a la que pertenece este componente |
| valor_configuracion_id | Identidad de 64 bits | No | — | Ficha de valor propia y estable cuyo estado se captura |
| revision_parametro_id | Identidad de 64 bits | No | — | Definición revisada que interpreta el contenido de este componente |
| valor_texto | Texto | Sí | Desde ficha | Texto conservado, incluido blanco sólo si contrato lo permite |
| valor_booleano | Booleano | Sí | Desde ficha | Booleano conservado; false presente |
| valor_entero | Entero de 64 bits | Sí | Desde ficha | Entero conservado; cero presente |
| valor_decimal | Decimal exacto | Sí | Desde ficha | Decimal exacto conservado; cero presente |
| valor_fecha | Fecha de calendario | Sí | Desde ficha | Opción de fecha conservada |
| valor_instante | Instante interpretable | Sí | Desde ficha | Opción de instante conservada con zona/precisión interpretables |
| valor_rol_id | Identidad de 64 bits | Sí | Desde ficha | Referencia tipada conservada a Rol; su existencia actual no basta para reconstruir semántica/aptitud anterior |
| valor_centro_id | Identidad de 64 bits | Sí | Desde ficha | Referencia tipada conservada a Centro; su existencia actual no basta para reconstruir semántica/aptitud anterior |
| valor_instructor_id | Identidad de 64 bits | Sí | Desde ficha | Referencia tipada conservada a Instructor; su existencia actual no basta para reconstruir semántica/aptitud anterior |
| valor_tipo_id | Identidad de 64 bits | Sí | Desde ficha | Referencia tipada conservada a Tipo; su existencia actual no basta para reconstruir semántica/aptitud anterior |
| observaciones | Texto | Sí | Desde ficha | Anotación del valor conservada |
| activo_origen | Booleano | No | Desde ficha | Disponibilidad de la ficha en el estado capturado |
| deleted_at_origen | Instante UTC | Sí | Desde ficha | Baja lógica capturada; no eliminación de este componente histórico |

### 4.19. aplicaciones_configuracion

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable del episodio o componente auxiliar |
| entidad_type | Texto | No | — | Discriminador estable del concepto admitido, inicialmente Acta o AlumnoActa; no nombre libre de tabla/clase |
| entidad_id | Identidad de 64 bits | No | — | Identidad real del único elemento asociado; se interpreta con entidad_type |
| empresa_id | Identidad de 64 bits | No | — | Empresa del contexto de aplicación comprobado; no se reconstruye sólo desde pertenencia actual |
| referencia_actuacion | Texto | No | — | Referencia estable del episodio funcional, no simple nombre de operación o timestamp |
| uso_configuracion | Texto | No | — | Uso conocido con contrato de parámetros/condiciones; no expresión ejecutable libre |
| revision_asignada_id | Identidad de 64 bits | No | — | Revisión concreta del perfil asignado que se consultó |
| revision_general_id | Identidad de 64 bits | No | — | Revisión concreta de la general pertinente a la resolución |
| referencia_condiciones | Texto | No | — | Referencia estable al conjunto/contexto recuperable que fundamentó la aplicación; no fila mutable aislada |
| referencia_regla_resolucion | Texto | No | — | Identidad/versión recuperable del contrato de resolución y alcance de parámetros del uso |
| contexto_aplicacion | Texto | No | — | Objeto y alcance suficientes; no depósito arbitrario de parámetros |
| registrado_at | Instante UTC | No | Sistema | Conservación técnica, no fecha funcional ni selector de revisión |
| referencia_actor | Texto | Sí | — | Actor/origen interpretable cuando exista, sin identidad ficticia o permiso implícito |
| fundamento_aplicacion | Texto | No | — | Fundamento suficiente del episodio conservado |

### 4.20. valores_aplicacion_configuracion

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable del episodio o componente auxiliar |
| aplicacion_id | Identidad de 64 bits | No | — | Cabecera única de aplicación a la que pertenece |
| revision_parametro_id | Identidad de 64 bits | No | — | Definición revisada realmente consultada para resolver este ajuste |
| valor_revision_id | Identidad de 64 bits | Sí | — | Componente inmutable elegido; obligatorio para origen general/especifico y ausente para ausencia_admitida |
| origen_valor | Texto de discriminación | No | — | general, especifico o ausencia_admitida según contrato cerrado de persistencia del §7.7 |
| fundamento_resolucion | Texto | No | — | Motivo suficiente de origen/ausencia y condiciones de admisibilidad, sin código ejecutable |
| referencia_contexto_valor | Texto | Sí | — | Contenido/versión recuperable del contexto adicional de interpretación; exigible cuando sea necesario, especialmente en referencias tipadas |

### 4.21. contenidos_conservados

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable de la estructura auxiliar; sin reutilización |
| referencia | Texto | No | Generación controlada | Referencia interna estable y única, de espacio contenido, sin dirección pública implícita |
| tipo_medio | Texto | No | — | Formato/medio conocido que permite interpretar los bytes; no ejecución del contenido |
| codificacion | Texto | Sí | — | Codificación cuando la interpretación del formato la requiera |
| contenido | Secuencia de octetos | No | — | Contenido suficiente conservado; no URL o puntero mutable en lugar de bytes |
| longitud_bytes | Entero de 64 bits | No | Calculada | Tamaño positivo real del contenido conservado, no tamaño supuesto desde la fuente |
| algoritmo_huella | Texto | No | — | Algoritmo técnico conocido para comprobar la huella; selección física pendiente |
| huella | Texto | No | Calculada | Huella recalculable de los bytes exactos con el algoritmo declarado; no acredita autenticidad por sí sola |
| referencia_fuente | Texto | No | — | Procedencia identificable del contenido capturado o elaborado de forma responsable |
| version_fuente | Texto | Sí | — | Edición/versión conocida o exigible; ausencia no se sustituye por fecha técnica |
| registrado_at | Instante UTC | No | Sistema | Conservación técnica; no publicación/vigencia o hecho funcional |
| fundamento_conservacion | Texto | No | — | Objeto, alcance y motivo suficientes del contenido conservado |

### 4.22. conjuntos_condiciones

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable de la estructura auxiliar; sin reutilización |
| referencia | Texto | No | Generación controlada | Referencia interna estable y única del espacio condiciones |
| entidad_type | Texto | No | — | Concepto asociado admitido, inicialmente Acta o AlumnoActa |
| entidad_id | Identidad de 64 bits | No | — | Elemento real cuyo episodio queda fundamentado |
| empresa_id | Identidad de 64 bits | No | — | Empresa del contexto conservado |
| referencia_actuacion | Texto | No | — | Episodio funcional estable, coordinado con la aplicación cuando exista |
| uso_conjunto | Texto | No | — | Uso conocido del conjunto con alcance de componentes exigibles |
| contenido_regla_id | Identidad de 64 bits | No | — | Contenido inmutable que identifica versión/contrato y cobertura exigible del conjunto |
| registrado_at | Instante UTC | No | Sistema | Conservación técnica del conjunto, no fecha efectiva inventada |
| referencia_actor | Texto | Sí | — | Actuación atribuible cuando corresponda, sin Persona/Usuario ficticios |
| fundamento_conservacion | Texto | No | — | Fundamento suficiente del contexto y conjunto conservados |

### 4.23. componentes_condiciones

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | PK estable de la estructura auxiliar; sin reutilización |
| conjunto_id | Identidad de 64 bits | No | — | Único conjunto propietario del componente |
| clave_componente | Texto | No | — | Distinción estable dentro del conjunto, admitida por el contrato; no ruta o algoritmo libre |
| uso_componente | Texto | No | — | Responsabilidad conocida: contrato, contexto, fuente normativa, selección u otro uso admitido |
| contenido_id | Identidad de 64 bits | Sí | — | Contenido inmutable elegido; exclusivo de aplicacion_configuracion_id |
| aplicacion_configuracion_id | Identidad de 64 bits | Sí | — | Aplicación conservada elegida; exclusiva de contenido_id |
| normativa_id | Identidad de 64 bits | Sí | — | Disposición identificada cuando el componente conserve fuente normativa; no prueba de aplicabilidad |
| fundamento_inclusion | Texto | No | — | Motivo y alcance suficientes de la inclusión en este episodio |
| limites_conservacion | Texto | Sí | — | Límites conocidos; no subsana falta de soporte esencial |

### 4.24. fechas

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable del hecho temporal, no del propietario |
| entidad_type | Texto | No | — | Discriminador estable admitido junto con entidad_id; propietario único e inmutable |
| entidad_id | Identidad de 64 bits | No | — | Registro real admitido, interpretado con entidad_type; no FK multitabla |
| anio | Entero | No | — | Año positivo conocido del calendario gregoriano; no ejercicio de Acta deducido |
| mes | Entero | Sí | — | 1–12 si conocido; ausencia no es enero |
| dia | Entero | Sí | — | Día válido para año/mes; requiere mes, sin primer día supuesto |
| hora | Entero | Sí | — | 0–23 sobre fecha completa; ausencia no es medianoche |
| minuto | Entero | Sí | — | 0–59, requiere hora; cero conocido se conserva expresamente |
| segundo | Entero | Sí | — | 0–59 en el perfil vigente, requiere minuto; sin fracciones/intercalares normalizados silenciosamente |
| zona_horaria | Texto | Sí | — | Zona conocida sobre fecha completa con hora; repertorio/reglas históricas de ejecución pendientes |
| desfase_utc_minutos | Entero | Sí | — | Desfase con signo sobre fecha/hora conocidas; cero significa UTC conocido y ausencia desconocimiento |
| origen_oficial | Booleano | Sí | — | true oficial acreditado, false organizativo, ausencia no determinado; sin valor por defecto |
| referencia_origen | Texto | Sí | — | Procedencia estable e interpretable; respaldo verificable exigible para origen oficial |
| referencia_contexto | Texto | Sí | — | Contexto/versión del propietario; exigible cuando distingue actuaciones o periodos |
| descripcion | Texto | Sí | — | Explicación complementaria; no cambia valor, origen, clasificación o significado histórico |
| activo | Booleano | No | true | Disponibilidad de esta Fecha; no vigencia/anulación o Estado universal |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila, no valor funcional |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; no fecha efectiva del hecho |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida; no informada por desactivar |
| tipo_fecha_id | Identidad de 64 bits | No | — | Tipo temporal admitido por propietario, uso y configuración |
| rectificada_id | Identidad de 64 bits | Sí | — | Fecha antecedente que rectifica, mismo propietario/Tipo/contexto, sin autorreferencia o ciclos |

### 4.25. instructores

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Desde personas.id | PK y FK compartidas; sin autogeneración o persona_id redundantes |
| codigo_instructor | Texto | Sí | — | Código docente único cuando informado en el Sistema, incluidos antecedentes |
| observaciones_docentes | Texto | Sí | — | Anotación propia; no capacitación o acreditación |
| activo | Booleano | No | true | Disponibilidad docente independiente de Persona/Alumno/Usuario |
| created_at | Instante UTC | No | Sistema | Creación técnica de esta fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado |

### 4.26. usuarios

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable propia, sin reutilización |
| username | Texto | Sí | — | Identificador de acceso único cuando informado; username o email exigibles conjuntamente |
| email | Texto | Sí | — | Identificador de acceso único cuando informado, distinto de correos de contacto |
| password_hash | Texto | No | — | Hash adaptativo de credencial local, generado por mecanismo autorizado; sin contraseña en claro o cifrado reversible |
| email_verificado_at | Instante UTC | Sí | — | Verificación válida del email actual; ausente sin dirección/verificación, se invalida ante cambio de dirección |
| es_sistema | Booleano | No | false | Identidad técnica expresamente constituida; no privilegio o exención de controles |
| intentos_fallidos | Entero | No | 0 | Contador no negativo según ventana/política, sin umbral universal supuesto |
| ultimo_acceso_at | Instante UTC | Sí | — | Último inicio de sesión satisfactorio; no fallo, consulta o mera actividad |
| bloqueado_hasta | Instante UTC | Sí | — | Límite técnico de bloqueo según política, no suspensión administrativa |
| observaciones | Texto | Sí | — | Anotación sin contraseñas, tokens o secretos |
| activo | Booleano | No | true | Disponibilidad de cuenta; no autenticación/autorización |
| created_at | Instante UTC | No | Sistema | Creación técnica de esta fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado |
| persona_id | Identidad de 64 bits | Sí | — | Persona asociada opcional y única cuando informada; no herencia ni mismo id |
| situacion_acceso_id | Identidad de 64 bits | Sí | — | Restricción administrativa adicional admitida, no duplicación de activo |

### 4.27. roles

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable propia, sin reutilización |
| codigo | Texto | No | — | Referencia funcional única en catálogo de Rol, sin reutilización para otra identidad |
| nombre | Texto | No | — | Denominación informada; no concesión por nombre |
| descripcion | Texto | Sí | — | Finalidad/capacidad y límites, sin reglas ejecutables |
| es_sistema | Booleano | No | false | Definición reservada cuando true; no concesión automática o privilegio universal |
| activo | Booleano | No | true | Disponibilidad de definición; no asignación válida por sí sola |
| created_at | Instante UTC | No | Sistema | Creación técnica de esta fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado |

### 4.28. permisos

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable propia, sin reutilización |
| codigo | Texto | No | — | Referencia funcional única en catálogo de Permiso, sin reutilización para otra identidad |
| nombre | Texto | No | — | Denominación informada; no concesión por nombre |
| descripcion | Texto | Sí | — | Finalidad/capacidad y límites, sin reglas ejecutables |
| es_sistema | Booleano | No | false | Definición reservada cuando true; no concesión automática o privilegio universal |
| activo | Booleano | No | true | Disponibilidad de definición; no asignación válida por sí sola |
| created_at | Instante UTC | No | Sistema | Creación técnica de esta fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado |

### 4.29. usuarios_rol

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable propia, sin reutilización |
| referencia_origen | Texto | Sí | — | Antecedente/proceso/configuración utilizada cuando necesario, no origen reconstruido desde valores actuales |
| fundamento | Texto | Sí | — | Causa de constitución cuando exigible; actuaciones posteriores conservan fundamento propio |
| observaciones | Texto | Sí | — | Anotación complementaria, no ámbito/vigencia/histórico |
| activo | Booleano | No | true | Disponibilidad de asignación; no vigencia o autorización por sí sola |
| created_at | Instante UTC | No | Sistema | Creación técnica de esta fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado |
| usuario_id | Identidad de 64 bits | No | — | Sujeto real de la asignación |
| rol_id | Identidad de 64 bits | No | — | Definición real asignada |
| asignado_por_usuario_id | Identidad de 64 bits | Sí | — | Usuario asignador inicial; obligatorio para origen manual, sin cuenta ficticia |
| origen_id | Identidad de 64 bits | No | — | Tipo de origen admitido; sin default manual/automático supuesto |
| tipo_ambito_id | Identidad de 64 bits | No | — | Clase de ámbito explícita; sin general por defecto |
| empresa_ambito_id | Identidad de 64 bits | Sí | — | Empresa objetivo sólo para clase Empresa |
| centro_ambito_id | Identidad de 64 bits | Sí | — | Centro objetivo sólo para clase Centro |
| acta_ambito_id | Identidad de 64 bits | Sí | — | Acta objetivo sólo para clase Acta |

### 4.30. permisos_rol

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable propia, sin reutilización |
| referencia_origen | Texto | Sí | — | Antecedente/proceso/configuración utilizada cuando necesario, no origen reconstruido desde valores actuales |
| fundamento | Texto | Sí | — | Causa de constitución cuando exigible; actuaciones posteriores conservan fundamento propio |
| observaciones | Texto | Sí | — | Anotación complementaria, no ámbito/vigencia/histórico |
| activo | Booleano | No | true | Disponibilidad de asignación; no vigencia o autorización por sí sola |
| created_at | Instante UTC | No | Sistema | Creación técnica de esta fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; coincide con created_at al crear |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado |
| rol_id | Identidad de 64 bits | No | — | Sujeto real de la asignación |
| permiso_id | Identidad de 64 bits | No | — | Definición real asignada |
| asignado_por_usuario_id | Identidad de 64 bits | Sí | — | Usuario asignador inicial; obligatorio para origen manual, sin cuenta ficticia |
| origen_id | Identidad de 64 bits | No | — | Tipo de origen admitido; sin default manual/automático supuesto |
| tipo_ambito_id | Identidad de 64 bits | No | — | Clase de ámbito explícita; sin general por defecto |
| empresa_ambito_id | Identidad de 64 bits | Sí | — | Empresa objetivo sólo para clase Empresa |
| centro_ambito_id | Identidad de 64 bits | Sí | — | Centro objetivo sólo para clase Centro |
| acta_ambito_id | Identidad de 64 bits | Sí | — | Acta objetivo sólo para clase Acta |

### 4.31. versiones_usuarios_rol

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable de versión auxiliar, no nueva asignación |
| asignacion_id | Identidad de 64 bits | No | — | Asignación actual cuya identidad e historia se conservan |
| numero_version | Entero | No | — | Ordinal positivo único por asignación |
| version_anterior_id | Identidad de 64 bits | Sí | — | Versión inmediatamente anterior de la misma asignación; ausente en primera conservada |
| actor_usuario_id | Identidad de 64 bits | Sí | — | Usuario real de esta actuación cuando exista; exigible para manual, no asignador inicial sobrescrito |
| referencia_actuacion | Texto | No | — | Episodio estable cuya conservación se comprueba, no nombre genérico o timestamp |
| origen_actuacion | Texto | No | — | Procedimiento/origen conocido de este episodio; no permiso o expresión ejecutable libre |
| referencia_origen_actuacion | Texto | Sí | — | Antecedente/configuración/fuente utilizada por este episodio cuando sea exigible |
| fundamento_actuacion | Texto | No | — | Fundamento suficiente de la actuación conservada |
| contenido_contexto_id | Identidad de 64 bits | No | — | Contenido inmutable con condiciones/interpretación/versiones pertinentes del episodio |
| fecha_actuacion_id | Identidad de 64 bits | No | — | Fecha funcional del episodio, propiedad de la asignación real |
| registrado_at | Instante UTC | No | Sistema | Registro técnico de la versión, no Fecha efectiva o prueba de vigencia |
| usuario_id | Identidad de 64 bits | No | Desde asignación | Sujeto conservado del estado capturado |
| rol_id | Identidad de 64 bits | No | Desde asignación | Definición asignada conservada |
| asignado_por_usuario_id | Identidad de 64 bits | Sí | Desde asignación | Asignador inicial conservado, independiente del actor del episodio |
| origen_id | Identidad de 64 bits | No | Desde asignación | Origen de constitución conservado, distinto del origen de esta actuación |
| tipo_ambito_id | Identidad de 64 bits | No | Desde asignación | Clase de ámbito conservada y semántica recuperable |
| empresa_ambito_id | Identidad de 64 bits | Sí | Desde asignación | Destino Empresa sólo bajo clase compatible |
| centro_ambito_id | Identidad de 64 bits | Sí | Desde asignación | Destino Centro sólo bajo clase compatible |
| acta_ambito_id | Identidad de 64 bits | Sí | Desde asignación | Destino Acta sólo bajo clase compatible |
| referencia_origen | Texto | Sí | Desde asignación | Referencia de origen de constitución conservada |
| fundamento | Texto | Sí | Desde asignación | Fundamento inicial conservado cuando exista |
| observaciones | Texto | Sí | Desde asignación | Anotación del estado capturado |
| activo_asignacion | Booleano | No | Desde asignación | Disponibilidad de la asignación capturada; no activo editable de esta versión |
| deleted_at_asignacion | Instante UTC | Sí | Desde asignación | Baja lógica capturada cuando exista; no retirada del histórico |

### 4.32. versiones_permisos_rol

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable de versión auxiliar, no nueva asignación |
| asignacion_id | Identidad de 64 bits | No | — | Asignación actual cuya identidad e historia se conservan |
| numero_version | Entero | No | — | Ordinal positivo único por asignación |
| version_anterior_id | Identidad de 64 bits | Sí | — | Versión inmediatamente anterior de la misma asignación; ausente en primera conservada |
| actor_usuario_id | Identidad de 64 bits | Sí | — | Usuario real de esta actuación cuando exista; exigible para manual, no asignador inicial sobrescrito |
| referencia_actuacion | Texto | No | — | Episodio estable cuya conservación se comprueba, no nombre genérico o timestamp |
| origen_actuacion | Texto | No | — | Procedimiento/origen conocido de este episodio; no permiso o expresión ejecutable libre |
| referencia_origen_actuacion | Texto | Sí | — | Antecedente/configuración/fuente utilizada por este episodio cuando sea exigible |
| fundamento_actuacion | Texto | No | — | Fundamento suficiente de la actuación conservada |
| contenido_contexto_id | Identidad de 64 bits | No | — | Contenido inmutable con condiciones/interpretación/versiones pertinentes del episodio |
| fecha_actuacion_id | Identidad de 64 bits | No | — | Fecha funcional del episodio, propiedad de la asignación real |
| registrado_at | Instante UTC | No | Sistema | Registro técnico de la versión, no Fecha efectiva o prueba de vigencia |
| rol_id | Identidad de 64 bits | No | Desde asignación | Sujeto conservado del estado capturado |
| permiso_id | Identidad de 64 bits | No | Desde asignación | Definición asignada conservada |
| asignado_por_usuario_id | Identidad de 64 bits | Sí | Desde asignación | Asignador inicial conservado, independiente del actor del episodio |
| origen_id | Identidad de 64 bits | No | Desde asignación | Origen de constitución conservado, distinto del origen de esta actuación |
| tipo_ambito_id | Identidad de 64 bits | No | Desde asignación | Clase de ámbito conservada y semántica recuperable |
| empresa_ambito_id | Identidad de 64 bits | Sí | Desde asignación | Destino Empresa sólo bajo clase compatible |
| centro_ambito_id | Identidad de 64 bits | Sí | Desde asignación | Destino Centro sólo bajo clase compatible |
| acta_ambito_id | Identidad de 64 bits | Sí | Desde asignación | Destino Acta sólo bajo clase compatible |
| referencia_origen | Texto | Sí | Desde asignación | Referencia de origen de constitución conservada |
| fundamento | Texto | Sí | Desde asignación | Fundamento inicial conservado cuando exista |
| observaciones | Texto | Sí | Desde asignación | Anotación del estado capturado |
| activo_asignacion | Booleano | No | Desde asignación | Disponibilidad de la asignación capturada; no activo editable de esta versión |
| deleted_at_asignacion | Instante UTC | Sí | Desde asignación | Baja lógica capturada cuando exista; no retirada del histórico |

### 4.33. enlaces

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable propia del registro, sin reutilización |
| entidad_type | Texto | No | — | Discriminador estable del único elemento asociado admitido |
| entidad_id | Identidad de 64 bits | No | — | Identidad real interpretada junto con entidad_type; no FK convencional multitabla |
| nombre | Texto | Sí | — | Denominación complementaria del recurso |
| localizacion | Texto | No | — | Referencia funcional suficiente de localización según modalidad; no URL universal ni permiso de acceso |
| contexto_localizacion | Texto | No | — | Objeto y alcance de la referencia en el elemento asociado |
| referencia_recurso | Texto | No | — | Identificación interpretable del recurso referenciado, no identidad documental o validez automática |
| fundamento_registro | Texto | No | — | Fundamento suficiente de la conservación del Enlace |
| condiciones_acceso | Texto | Sí | — | Condiciones conocidas, sin conceder facultades o guardar secretos |
| limites_conservacion | Texto | Sí | — | Límites conocidos del recurso/referencia, sin conservar automáticamente sus bytes |
| incidencias | Texto | Sí | — | Incidencias pertinentes de localización/uso |
| observaciones | Texto | Sí | — | Anotación complementaria, no dato estructural o destino alternativo |
| activo | Booleano | No | true | Disponibilidad propia, sin cascada, consentimiento o vigencia implícitos |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; no histórico por sí sola |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida, distinta de desactivar |
| tipo_enlace_id | Identidad de 64 bits | No | — | Naturaleza funcional principal admitida, distinta de protocolo/formato o validez |

### 4.34. direcciones

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable propia del registro, sin reutilización |
| entidad_type | Texto | No | — | Discriminador estable del único elemento asociado admitido |
| entidad_id | Identidad de 64 bits | No | — | Identidad real interpretada junto con entidad_type; no FK convencional multitabla |
| via | Texto | Sí | — | Vía conocida, contenido sustantivo cuando se utiliza |
| numero | Texto | Sí | — | Número alfanumérico cuando proceda; conserva ceros y letras |
| bloque | Texto | Sí | — | Bloque conocido |
| portal | Texto | Sí | — | Portal conocido |
| piso | Texto | Sí | — | Piso conocido |
| puerta | Texto | Sí | — | Puerta conocida |
| codigo_postal | Texto | Sí | — | Texto postal con ceros/letras según país; no entero o verificación por presencia |
| localidad | Texto | Sí | — | Localidad/población informada, sin equivalencia automática a municipio |
| provincia | Texto | Sí | — | Provincia o unidad pertinente conocida |
| pais | Texto | Sí | — | País conocido, no deducido de Empresa/Usuario |
| referencia_localizacion | Texto | Sí | — | Referencia sustantiva alternativa/complementaria de localización |
| observaciones | Texto | Sí | — | Anotación complementaria, no dato estructural o destino alternativo |
| activo | Booleano | No | true | Disponibilidad propia, sin cascada, consentimiento o vigencia implícitos |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; no histórico por sí sola |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida, distinta de desactivar |
| tipo_direccion_id | Identidad de 64 bits | No | — | Función principal del dato de dirección según uso |
| tipo_via_id | Identidad de 64 bits | Sí | — | Clasificación de vía cuando proceda; distinta de función principal |

### 4.35. emails

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable propia del registro, sin reutilización |
| entidad_type | Texto | No | — | Discriminador estable del único elemento asociado admitido |
| entidad_id | Identidad de 64 bits | No | — | Identidad real interpretada junto con entidad_type; no FK convencional multitabla |
| email | Texto | No | — | Dirección de contacto no blanca, validada según política; distinta de identificador Usuario.email |
| observaciones | Texto | Sí | — | Anotación complementaria, no dato estructural o destino alternativo |
| activo | Booleano | No | true | Disponibilidad propia, sin cascada, consentimiento o vigencia implícitos |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; no histórico por sí sola |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida, distinta de desactivar |
| tipo_email_id | Identidad de 64 bits | No | — | Única función principal admitida del medio |

### 4.36. telefonos

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable propia del registro, sin reutilización |
| entidad_type | Texto | No | — | Discriminador estable del único elemento asociado admitido |
| entidad_id | Identidad de 64 bits | No | — | Identidad real interpretada junto con entidad_type; no FK convencional multitabla |
| numero | Texto | No | — | Número no blanco conservando prefijo y ceros; no entero |
| extension | Texto | Sí | — | Extensión cuando exista; no se borra por normalización del número |
| observaciones | Texto | Sí | — | Anotación complementaria, no dato estructural o destino alternativo |
| activo | Booleano | No | true | Disponibilidad propia, sin cascada, consentimiento o vigencia implícitos |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; no histórico por sí sola |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida, distinta de desactivar |
| tipo_telefono_id | Identidad de 64 bits | No | — | Única función principal admitida del medio |

### 4.37. personas_contacto

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad estable propia del registro, sin reutilización |
| entidad_type | Texto | No | — | Discriminador estable del único elemento asociado admitido |
| entidad_id | Identidad de 64 bits | No | — | Identidad real interpretada junto con entidad_type; no FK convencional multitabla |
| contexto_contacto | Texto | No | — | Objeto y límites informados del vínculo, no cargo libre o permiso de comunicar |
| referencia_fuente | Texto | Sí | — | Procedencia recuperable conocida; no evidencia ficticia para rellenar |
| responsabilidad | Texto | Sí | — | Precisiones conocidas de atención/responsabilidad sin representación legal o relación laboral implícitas |
| fundamento_registro | Texto | No | — | Fundamento suficiente para conservar el vínculo |
| limites_conservacion | Texto | Sí | — | Límites pertinentes, sin periodo laboral o retención universal impuestos |
| observaciones | Texto | Sí | — | Anotación complementaria, no dato estructural o destino alternativo |
| activo | Booleano | No | true | Disponibilidad propia, sin cascada, consentimiento o vigencia implícitos |
| created_at | Instante UTC | No | Sistema | Creación técnica de la fila |
| updated_at | Instante UTC | No | Sistema | Última modificación técnica; no histórico por sí sola |
| deleted_at | Instante UTC | Sí | Ausente | Baja lógica bajo actuación admitida, distinta de desactivar |
| persona_id | Identidad de 64 bits | No | — | Persona única del vínculo, cuyos medios se consultan sin copiar |

### 4.38. personas_contacto_funciones

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| persona_contacto_id | Identidad de 64 bits | No | — | Parte de PK compuesta y vínculo al que se atribuye la función |
| tipo_id | Identidad de 64 bits | No | — | Parte de PK compuesta y función admitida; no Rol de acceso |

### 4.39. versiones_direcciones

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad de la versión auxiliar, no un nuevo medio o vínculo |
| registro_id | Identidad de 64 bits | No | — | Identidad del medio o vínculo en la tabla específica de este mecanismo |
| numero_version | Entero | No | — | Ordinal positivo único por registro, no reutilizable |
| version_anterior_id | Identidad de 64 bits | Sí | — | Antecedente inmediatamente anterior del mismo registro; ausente en primera conservada |
| actor_usuario_id | Identidad de 64 bits | Sí | — | Usuario real de esta actuación cuando exista; exigible en modificación manual autorizada |
| referencia_actuacion | Texto | No | — | Referencia estable del episodio, no nombre genérico o timestamp |
| origen_actuacion | Texto | No | — | Procedimiento conocido; no expresión ejecutable o permiso libre |
| referencia_origen_actuacion | Texto | Sí | — | Fuente o antecedente utilizado cuando sea pertinente |
| fundamento_actuacion | Texto | No | — | Fundamento suficiente de la captura o modificación |
| contenido_contexto_id | Identidad de 64 bits | No | — | Contenido inmutable contacto.contexto_version, con límites, clasificación y condiciones pertinentes |
| registrado_at | Instante UTC | No | Sistema | Marca técnica de conservación; no fecha efectiva ni periodo laboral |
| entidad_type | Texto | No | Desde estado capturado | Estado capturado: Discriminador estable del único elemento asociado admitido |
| entidad_id | Identidad de 64 bits | No | Desde estado capturado | Estado capturado: Identidad real interpretada junto con entidad_type; no FK convencional multitabla |
| via | Texto | Sí | Desde estado capturado | Estado capturado: Vía conocida, contenido sustantivo cuando se utiliza |
| numero | Texto | Sí | Desde estado capturado | Estado capturado: Número alfanumérico cuando proceda; conserva ceros y letras |
| bloque | Texto | Sí | Desde estado capturado | Estado capturado: Bloque conocido |
| portal | Texto | Sí | Desde estado capturado | Estado capturado: Portal conocido |
| piso | Texto | Sí | Desde estado capturado | Estado capturado: Piso conocido |
| puerta | Texto | Sí | Desde estado capturado | Estado capturado: Puerta conocida |
| codigo_postal | Texto | Sí | Desde estado capturado | Estado capturado: Texto postal con ceros/letras según país; no entero o verificación por presencia |
| localidad | Texto | Sí | Desde estado capturado | Estado capturado: Localidad/población informada, sin equivalencia automática a municipio |
| provincia | Texto | Sí | Desde estado capturado | Estado capturado: Provincia o unidad pertinente conocida |
| pais | Texto | Sí | Desde estado capturado | Estado capturado: País conocido, no deducido de Empresa/Usuario |
| referencia_localizacion | Texto | Sí | Desde estado capturado | Estado capturado: Referencia sustantiva alternativa/complementaria de localización |
| observaciones | Texto | Sí | Desde estado capturado | Estado capturado: Anotación complementaria, no dato estructural o destino alternativo |
| activo_registro | Booleano | No | Desde estado capturado | Disponibilidad capturada; no activo editable de la versión |
| deleted_at_registro | Instante UTC | Sí | Desde estado capturado | Baja lógica capturada del registro; no eliminación de la versión |
| tipo_direccion_id | Identidad de 64 bits | No | Desde estado capturado | Estado capturado: Función principal del dato de dirección según uso |
| tipo_via_id | Identidad de 64 bits | Sí | Desde estado capturado | Estado capturado: Clasificación de vía cuando proceda; distinta de función principal |

### 4.40. versiones_emails

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad de la versión auxiliar, no un nuevo medio o vínculo |
| registro_id | Identidad de 64 bits | No | — | Identidad del medio o vínculo en la tabla específica de este mecanismo |
| numero_version | Entero | No | — | Ordinal positivo único por registro, no reutilizable |
| version_anterior_id | Identidad de 64 bits | Sí | — | Antecedente inmediatamente anterior del mismo registro; ausente en primera conservada |
| actor_usuario_id | Identidad de 64 bits | Sí | — | Usuario real de esta actuación cuando exista; exigible en modificación manual autorizada |
| referencia_actuacion | Texto | No | — | Referencia estable del episodio, no nombre genérico o timestamp |
| origen_actuacion | Texto | No | — | Procedimiento conocido; no expresión ejecutable o permiso libre |
| referencia_origen_actuacion | Texto | Sí | — | Fuente o antecedente utilizado cuando sea pertinente |
| fundamento_actuacion | Texto | No | — | Fundamento suficiente de la captura o modificación |
| contenido_contexto_id | Identidad de 64 bits | No | — | Contenido inmutable contacto.contexto_version, con límites, clasificación y condiciones pertinentes |
| registrado_at | Instante UTC | No | Sistema | Marca técnica de conservación; no fecha efectiva ni periodo laboral |
| entidad_type | Texto | No | Desde estado capturado | Estado capturado: Discriminador estable del único elemento asociado admitido |
| entidad_id | Identidad de 64 bits | No | Desde estado capturado | Estado capturado: Identidad real interpretada junto con entidad_type; no FK convencional multitabla |
| email | Texto | No | Desde estado capturado | Estado capturado: Dirección de contacto no blanca, validada según política; distinta de identificador Usuario.email |
| observaciones | Texto | Sí | Desde estado capturado | Estado capturado: Anotación complementaria, no dato estructural o destino alternativo |
| activo_registro | Booleano | No | Desde estado capturado | Disponibilidad capturada; no activo editable de la versión |
| deleted_at_registro | Instante UTC | Sí | Desde estado capturado | Baja lógica capturada del registro; no eliminación de la versión |
| tipo_email_id | Identidad de 64 bits | No | Desde estado capturado | Estado capturado: Única función principal admitida del medio |

### 4.41. versiones_telefonos

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad de la versión auxiliar, no un nuevo medio o vínculo |
| registro_id | Identidad de 64 bits | No | — | Identidad del medio o vínculo en la tabla específica de este mecanismo |
| numero_version | Entero | No | — | Ordinal positivo único por registro, no reutilizable |
| version_anterior_id | Identidad de 64 bits | Sí | — | Antecedente inmediatamente anterior del mismo registro; ausente en primera conservada |
| actor_usuario_id | Identidad de 64 bits | Sí | — | Usuario real de esta actuación cuando exista; exigible en modificación manual autorizada |
| referencia_actuacion | Texto | No | — | Referencia estable del episodio, no nombre genérico o timestamp |
| origen_actuacion | Texto | No | — | Procedimiento conocido; no expresión ejecutable o permiso libre |
| referencia_origen_actuacion | Texto | Sí | — | Fuente o antecedente utilizado cuando sea pertinente |
| fundamento_actuacion | Texto | No | — | Fundamento suficiente de la captura o modificación |
| contenido_contexto_id | Identidad de 64 bits | No | — | Contenido inmutable contacto.contexto_version, con límites, clasificación y condiciones pertinentes |
| registrado_at | Instante UTC | No | Sistema | Marca técnica de conservación; no fecha efectiva ni periodo laboral |
| entidad_type | Texto | No | Desde estado capturado | Estado capturado: Discriminador estable del único elemento asociado admitido |
| entidad_id | Identidad de 64 bits | No | Desde estado capturado | Estado capturado: Identidad real interpretada junto con entidad_type; no FK convencional multitabla |
| numero | Texto | No | Desde estado capturado | Estado capturado: Número no blanco conservando prefijo y ceros; no entero |
| extension | Texto | Sí | Desde estado capturado | Estado capturado: Extensión cuando exista; no se borra por normalización del número |
| observaciones | Texto | Sí | Desde estado capturado | Estado capturado: Anotación complementaria, no dato estructural o destino alternativo |
| activo_registro | Booleano | No | Desde estado capturado | Disponibilidad capturada; no activo editable de la versión |
| deleted_at_registro | Instante UTC | Sí | Desde estado capturado | Baja lógica capturada del registro; no eliminación de la versión |
| tipo_telefono_id | Identidad de 64 bits | No | Desde estado capturado | Estado capturado: Única función principal admitida del medio |

### 4.42. versiones_personas_contacto

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| id | Identidad de 64 bits | No | Generación del sistema | Identidad de la versión auxiliar, no un nuevo medio o vínculo |
| registro_id | Identidad de 64 bits | No | — | Identidad del medio o vínculo en la tabla específica de este mecanismo |
| numero_version | Entero | No | — | Ordinal positivo único por registro, no reutilizable |
| version_anterior_id | Identidad de 64 bits | Sí | — | Antecedente inmediatamente anterior del mismo registro; ausente en primera conservada |
| actor_usuario_id | Identidad de 64 bits | Sí | — | Usuario real de esta actuación cuando exista; exigible en modificación manual autorizada |
| referencia_actuacion | Texto | No | — | Referencia estable del episodio, no nombre genérico o timestamp |
| origen_actuacion | Texto | No | — | Procedimiento conocido; no expresión ejecutable o permiso libre |
| referencia_origen_actuacion | Texto | Sí | — | Fuente o antecedente utilizado cuando sea pertinente |
| fundamento_actuacion | Texto | No | — | Fundamento suficiente de la captura o modificación |
| contenido_contexto_id | Identidad de 64 bits | No | — | Contenido inmutable contacto.contexto_version, con límites, clasificación y condiciones pertinentes |
| registrado_at | Instante UTC | No | Sistema | Marca técnica de conservación; no fecha efectiva ni periodo laboral |
| entidad_type | Texto | No | Desde estado capturado | Estado capturado: Discriminador estable del único elemento asociado admitido |
| entidad_id | Identidad de 64 bits | No | Desde estado capturado | Estado capturado: Identidad real interpretada junto con entidad_type; no FK convencional multitabla |
| contexto_contacto | Texto | No | Desde estado capturado | Estado capturado: Objeto y límites informados del vínculo, no cargo libre o permiso de comunicar |
| referencia_fuente | Texto | Sí | Desde estado capturado | Estado capturado: Procedencia recuperable conocida; no evidencia ficticia para rellenar |
| responsabilidad | Texto | Sí | Desde estado capturado | Estado capturado: Precisiones conocidas de atención/responsabilidad sin representación legal o relación laboral implícitas |
| fundamento_registro | Texto | No | Desde estado capturado | Estado capturado: Fundamento suficiente para conservar el vínculo |
| limites_conservacion | Texto | Sí | Desde estado capturado | Estado capturado: Límites pertinentes, sin periodo laboral o retención universal impuestos |
| observaciones | Texto | Sí | Desde estado capturado | Estado capturado: Anotación complementaria, no dato estructural o destino alternativo |
| activo_registro | Booleano | No | Desde estado capturado | Disponibilidad capturada; no activo editable de la versión |
| deleted_at_registro | Instante UTC | Sí | Desde estado capturado | Baja lógica capturada del registro; no eliminación de la versión |
| persona_id | Identidad de 64 bits | No | Desde estado capturado | Estado capturado: Persona única del vínculo, cuyos medios se consultan sin copiar |

### 4.43. funciones_version_persona_contacto

| Columna | Tipo lógico | Admite ausencia | Inicial | Significado y condición |
|---|---|---|---|---|
| version_persona_contacto_id | Identidad de 64 bits | No | — | Versión propietaria del conjunto de funciones capturado; parte de PK |
| tipo_id | Identidad de 64 bits | No | Desde conjunto capturado | Función conservada una vez; segunda parte de PK, no Rol de acceso |

## 5. Unicidad y comparación

| Dato | Regla lógica | Límite antes de su realización física |
|---|---|---|
| Persona | Tipo de documento + número identifican una Persona en el Sistema, incluidos inactivos/eliminados lógicamente | Comparación/normalización y validación según Tipo. No convertir número a entero o definir equivalencia por el cotejamiento por defecto. |
| Alumno.codigo_alumno | Único cuando se informa, dentro del Sistema; no se libera por desactivar | Determinar normalización y tratamiento de ausencia/colisión antes de índice físico. |
| Acta.referencia | Distinción por Empresa responsable + ejercicio_referencia + referencia; no se reutiliza una referencia histórica de otra identidad en ese ámbito | Aplicar el contrato de comparación de DC-003 §6.9; no elegir collation, longitud o numeración por conveniencia. |
| Acta.codigo | Opcional; ámbito de distinción aún no fijado universalmente | Resolver el ámbito antes de un uso que dependa de su unicidad. No copiar automáticamente la clave de referencia. |
| AlumnoActa.codigo_expediente | Distingue cuando informado dentro del Acta concreta | No UK global del código ni conversión de ausencia a id, 0 o código inventado. |
| Participación AlumnoActa | No dos registros que representen exactamente la misma participación funcional | DC-003 §6.8 mantiene pendiente la política de contextos/reincorporación. No se aprueba una UK universal (alumno_id, acta_id), ni se admite duplicación por cambiar Estado, código o texto. |

Estas claves lógicas no acreditan su implementación por comparar cadenas originales o por una UK candidata escrita aquí. La política deberá concretar espacios, mayúsculas, signos, separadores y equivalencias admitidas por dato, sin equiparar 001 y 1 por rutina. La representación comparada debe corresponder al valor conservado; este bloque no obliga a añadir una columna normalizada o una lista arbitraria de parámetros. Ausencias legítimas se distinguen de contenido inválido y no se ignoran registros protegidos/inactivos para comprobar integridad.

### 5.1. Distinción organizativa y de participación

| Dato | Regla lógica | Límite de realización |
|---|---|---|
| Empresa.codigo | Opcional y único en el Sistema cuando informado, incluidos antecedentes inactivos/eliminados lógicamente | Fijar comparación y normalización antes del índice; razon_social no es UK sustituta. |
| Centro.codigo | Opcional y único en el Sistema cuando informado; no sólo por Empresa | No exigir Empresa para distinguirlo ni liberar un código por baja lógica. |
| Empresa.identificacion_fiscal | Texto opcional según esquema y emisor | No se adopta UK universal de este campo ni se declara auténtico por estar informado; cualquier necesidad de identidad fiscal exige su contrato completo. |
| ActaCentro | No duplicar la misma participación funcional; admitir funciones distintas del mismo Centro en el Acta | Resolver comparación de contexto, función, episodios y concurrencia; no UK universal del par ni del triple sin evaluar el histórico. |

Los nombres de Empresa y Centro pueden coincidir y no conceden identidad o permisos. La restricción de exactamente un principal por Acta es distinta de la distinción general de participaciones.

### 5.2. Identidad de catálogo y comparación

| Dato | Regla lógica | Límite de realización |
|---|---|---|
| Tipo.codigo | Obligatorio, no blanco y único en el catálogo, incluidos inactivos y eliminados lógicamente | La UK del valor actual no basta para reservar códigos recodificados; conservar correspondencia e impedir reutilización histórica para otro significado. |
| Tipo.nombre | Puede repetirse entre ramas; no duplicar la misma opción en su ámbito funcional | No UK universal de nombre o nombre/padre. El ámbito no se deduce sólo del padre; fijar comparación y control contextual. |
| Titulo.codigo / Normativa.codigo | Opcionales; únicos entre informados dentro de sus respectivos catálogos y sin reutilización para otra identidad | No UK compartida entre ambos catálogos. Definir normalización sin equiparar por rutina 001 y 1. |
| Normativa.referencia_oficial | Identifica de forma suficiente y estable la disposición; no reasigna el registro a otra norma | Verificar identidad y correspondencia según fuente. No se prescribe aún una UK textual universal sin resolver equivalencias, emisor y formas de cita. |
| titulos_normativas | Una sola pertenencia actual por par | El par no define aplicabilidad o versión y no conserva por sí solo altas/retiradas anteriores. |

Nombre, abreviatura, denominacion y URL no son claves globales por coincidencia textual. Un cambio de dirección de consulta no crea otra disposición. La recodificación o cambio de padre no cambia el id del Tipo ni permite perder el significado anterior.

### 5.3. Distinción de configuración, parámetros y valores

| Dato | Regla lógica | Límite de realización |
|---|---|---|
| Configuracion.codigo | Obligatorio, único y estable; texto 1 reservado a la general, incluso ante antecedentes inactivos/eliminados lógicamente | Definir comparación que preserve la reserva, sin confundir texto funcional e id técnico; no modificar código por cambiar valores o Empresas. |
| ParametroConfiguracion.clave | Obligatoria, única, estable y no reutilizable para otro ajuste | No clave libre creada al editar un valor; validar definición/contrato y conservar procedencia. |
| ValorConfiguracion | Una ficha por (configuracion_id,parametro_id), incluso tras retirada/baja lógica | UK lógica del par sin filtrar sólo activos. Una particularización recuperada conserva identidad mediante actuación admitida; no se duplica para simular revisión. |

Nombre de perfil/parámetro o igualdad de valores no permiten fusionar identidades. El perfil general debe ser localizable de forma inequívoca por su código funcional y estar disponible para los usos exigibles; no se inventa un id fijo. La conservación de revisiones necesita representación separada de la ficha actual, sin debilitar la unicidad de ésta.

### 5.4. Distinción de revisiones y componentes

| Dato | Regla lógica | Límite de realización |
|---|---|---|
| Revisión de parámetro | Una por (parametro_id,numero_revision), ordinal positivo y no reutilizable | Encadenamiento del mismo parámetro y exclusión de bifurcaciones/concurrencia; no MAX+1 sin garantía. |
| Revisión de perfil | Una por (configuracion_id,numero_revision), ordinal positivo y no reutilizable | Encadenamiento del mismo perfil y publicación coherente del conjunto; fecha no decide la secuencia. |
| Predecesor de revisión | La primera conservada usa ordinal 1 sin predecesor; cada posterior identifica la inmediatamente previa de la misma identidad y ordinal anterior | Una misma revisión no puede ser predecesora de dos sucesoras publicadas. La presencia de FK no garantiza identidad/ordinal o ausencia de ramas. |
| Componente de perfil | Una captura por (revision_configuracion_id,valor_configuracion_id) | Ningún parámetro puede aparecer mediante dos fichas distintas en la misma revisión; se conserva la distinción de ficha actual del §5.3 y se comprueba correspondencia. |

No se usa registrado_at como id, versión funcional, fecha efectiva o criterio para elegir qué utilizó una actuación. Revisiones idénticas en contenido pueden responder a actuaciones diferentes justificadas; no se fusionan por igualdad de campos. Un reintento de la misma actuación no crea automáticamente otro episodio: identificar y comprobar su resultado requiere la realización responsable.

### 5.5. Identidad del episodio y de sus resoluciones

| Dato | Regla lógica | Límite de realización |
|---|---|---|
| Aplicación conservada | Una por (empresa_id,referencia_actuacion,uso_configuracion,entidad_type,entidad_id) | Definir comparación de referencias/discriminadores y control concurrente. Reintento igual recupera resultado comprobado; mismo episodio con intención/contenido incompatible es conflicto, sin sobrescritura. |
| Componente | Una resolución por identidad estable de parámetro dentro de la aplicación | Se deriva parametro_id de revision_parametro_id; dos revisiones del mismo parámetro no permiten dos componentes. No basta UK de (aplicacion_id,revision_parametro_id) para garantizar el invariante. |
| Ausencia admitida | Es resolución explícita de un parámetro conocido, con definición y fundamento suficientes | No omisión de fila para simular ausencia ni origen vacío, desconocido o inválido. |

La referencia de actuación distingue el episodio, no sólo una operación llamada crear/preparar/incorporar. Una reevaluación responsable es otro episodio y conserva sus antecedentes en su mecanismo funcional; no actualiza el anterior. No se fija aquí una UK universal por elemento, por Empresa o por revisiones consultadas.

### 5.6. Referencias internas y componentes de condiciones

| Dato | Regla lógica | Límite de realización |
|---|---|---|
| Contenido.referencia | Única, estable y no reutilizable en su espacio de resolución | Comparación exacta del token; no convertir mayúsculas, números o ceros como referencia de negocio. No dirección web o permiso. |
| Conjunto.referencia | Única, estable y no reutilizable en su espacio | Distinguir el espacio condiciones del de contenido; no resolver una referencia al primer objeto de igual texto. |
| Conjunto de episodio | Uno por (empresa_id,referencia_actuacion,uso_conjunto,entidad_type,entidad_id) | Reintento recupera el mismo resultado íntegro o conflicto, sin sobrescribir o duplicar silenciosamente. |
| Componente | Una clave_componente por conjunto | El contrato admite/distinge los componentes; cambiar una clave no justifica duplicar un mismo hecho sin finalidad. |
| Huella de contenido | Verifica bytes y algoritmo declarados | No UK universal ni identidad automática por huella; coincidencia de bytes no fusiona procedencias o contextos por rutina. |

El uso de referencias internas no crea una capacidad de acceso general. Los formatos físicos de token, cotejamiento, algoritmo, longitud y restricciones ejecutables se concretarán antes de realizar el esquema, preservando la resolución inequívoca descrita en §7.9.

### 5.7. Distinción y contexto de Fecha

No hay UK universal por propietario/Tipo, valor temporal o (propietario,Tipo,contexto). Pueden existir hechos distintos con iguales componentes o Tipo; cada Fecha mantiene identidad y significado propios. La comprobación del hecho existente y los reintentos corresponde al episodio funcional, sin duplicar por una nueva respuesta de red.

Rectificada_id debe apuntar a un antecedente real del mismo propietario, Tipo y contexto funcional. Se rechazan el vínculo consigo misma y ciclos de cualquier longitud. Un cambio de propietario, Tipo o versión/reprogramación no se disfraza como rectificación de otro hecho. Las propuestas incompatibles se resuelven por su actuación y fundamento, no por mayor id, timestamp o simple existencia de una FK.

No se presupone índice único para impedir toda bifurcación de rectificaciones: el perfil admite varios antecedentes conservados y exige decidir compatibilidad/aplicabilidad según contexto. Índices de acceso por entidad_type/id, clasificación, componentes o contexto se concretarán con consultas/motor; no se afirman creados.

### 5.8. Comparación de acceso, catálogos y asignaciones

| Dato | Regla lógica | Realización pendiente |
|---|---|---|
| Instructor.codigo_instructor | Opcional y único cuando informado en el Sistema, incluidos inactivos/eliminados lógicamente | Normalización/comparación acordada; no liberar código por desactivar. |
| Usuario.username | Único entre informados, incluidos antecedentes; al menos username o email | Retirar espacios exteriores; comparar texto exacto distinguiendo mayúsculas y caracteres, sin equivalencias de acentos/variantes por deducción. Escritura/búsqueda/UK coherentes. |
| Usuario.email | Único entre informados, incluidos antecedentes, con la condición conjunta anterior | Dirección admitida; parte local conservada, dominio comparado sin distinguir mayúsculas. Sin quitar puntos o sufijos + de proveedores. Representación de dominio/validación y mapeo físico deben completarse. |
| Usuario.persona_id | Única cuando informada | No varias cuentas para la misma Persona ni vinculación automática por coincidencia de email de contacto. |
| Rol.codigo / Permiso.codigo | Obligatorios, únicos en sus catálogos respectivos e incluidos antecedentes | Retirar espacios exteriores y comparación textual exacta del perfil DC-001 §21.3. No inferir Permisos del texto o prefijo. |
| Asignaciones | Equivalencia por sujetos, ámbito, condiciones, efecto/vigencia y estado pertinente | No UK perpetua universal del par Usuario–Rol o Rol–Permiso que destruya contextos/historia. No duplicación por cambio de etiqueta o timestamp. Control concurrente y versiones pendientes. |

Una cadena vacía tras retirar espacios exteriores representa ausencia para el identificador opcional, nunca id ficticio; ambos ausentes no constituyen Usuario válido. Los identificadores de acceso username/email son espacios distintos: si una entrada acepta ambos, debe resolver una sola cuenta. Coincidencia del mismo texto con Usuarios diferentes impide selección ambigua, sin elegir el primero, fusionar o revelar cuentas.

No se incorpora email_normalizado u otra copia editable por esta especificación. Un cambio de política de comparación exige coordinar almacenamiento, búsquedas y unicidad, comprobando colisiones previamente. Los correos de contacto mantienen su propia multiplicidad/política y no heredan la UK de acceso.

### 5.9. Identidad y secuencia del historial de seguridad

Cada asignación tiene una sola versión por numero_version, ordinal positivo no reutilizable. La primera conservada usa 1 y predecesor ausente; cada posterior enlaza la inmediatamente anterior de la misma asignación, con ordinal consecutivo. No se publican bifurcaciones o versiones duplicadas por escrituras concurrentes. No calcular MAX+1 sin garantía de concurrencia ni ordenar la historia por registrado_at.

Referencia_actuacion distingue el episodio responsable dentro de la asignación y permite comprobar su resultado: el mismo episodio no genera dos versiones publicadas. Ante reintento, recuperar versión íntegra comprobada o delimitar conflicto/conservación no verificable, sin cambiar identidad o sobrescribir. Actuaciones diferentes no se fusionan por estados iguales.

La primera captura verificada de una asignación preexistente no acredita hechos anteriores no conservados. Su Fecha debe identificar una actuación real/admitida de establecimiento de referencia, con significado y precisión suficientes; no se atribuye el alta original ni se copia registrado_at como Fecha de constitución. Si no puede determinarse ese hecho/Tipo y su contexto, no se publica una versión que afirme conservación completa. Deben distinguirse la referencia inicial y las actuaciones reales posteriores; no fabricar retrospectivamente Fechas, actor o autorización. Los límites de historia se conservan explícitamente. La secuencia es técnica del histórico y no convierte automáticamente cada versión en un periodo de vigencia distinto.

### 5.10. Equivalencia de medios, vínculos y funciones

Direccion/Email/Telefono no tienen UK global del valor o del par propietario/Tipo. La equivalencia se comprueba dentro del mismo elemento, mecanismo, Tipo, valores y condiciones relevantes; compartir un número/correo/dirección entre propietarios legítimos no fusiona identidades. Pueden existir varios medios de la misma función. La política de comparación/normalización debe preservar diferencias significativas y coordinar consultas/escritura; la UK de Usuario.email no se aplica a emails de contacto.

PersonaContacto utiliza un único vínculo operativo activo por Persona y elemento asociado. Sus funciones múltiples se conservan en personas_contacto_funciones, no en otra fila de vínculo por puesto. Equivalencia y concurrencia deben impedir activos equivalentes; cambiar texto de contexto no justifica duplicar. No UK física universal que impida conservar vínculos inactivos/históricos. Persona y elemento asociado se fijan al constituir el vínculo; otro extremo requiere el vínculo correspondiente, preservando lo anterior.

Cada función aparece una sola vez en el conjunto actual del vínculo por su PK de par. Excepción evaluada de NOM-003 §16.11 para personas_contacto_funciones: sólo pertenencia actual, sin id/activo/timestamps propios, al no existir ciclo de vida independiente. La historia de funciones/actuaciones necesarias se define en §§4.42–4.43/7.27 y debe realizarse antes de cambios reales; la excepción no autoriza borrar evidencia. Una función desconocida permite conjunto vacío, sin etiqueta inventada o cargo contractual obligatorio.

Enlace conserva identidad de localización contextual, no UK universal de localizacion o referencia_recurso. Un mismo recurso puede ser utilizado en contextos distintos sin fusionar automáticamente Enlace/Documento o propietarios. Su equivalencia y mantenimiento conservan CU-057/083 y las condiciones documentales responsables.

### 5.11. Identidad y secuencia del histórico de contacto

Cada tabla de versiones conserva una única fila por (registro_id,numero_version) y por (registro_id,referencia_actuacion) bajo comparación exacta de la referencia de episodio. La primera captura conservada usa ordinal 1 sin antecedente; las posteriores señalan la inmediatamente anterior del mismo registro y ordinal anterior. Impedir ciclos, saltos y dos sucesoras publicadas de la misma versión; no obtener garantías de MAX+1 sin control concurrente. Las secuencias son independientes por mecanismo: el mismo id numérico no identifica un contacto universal.

Una actuación admitida publica una sola captura completa del resultado del registro y, para PersonaContacto, su conjunto completo de funciones. Un reintento igual reconoce el resultado comprobado; la misma referencia con propuesta incompatible produce conflicto sin sobrescritura. Igualdad de valores entre episodios distintos no obliga a fusionar versiones. No UK del valor de contacto, propietario/Tipo o Persona/función que contradiga §5.10.

Cada función aparece una sola vez por versión por su PK de par. No se consulta personas_contacto_funciones actual para completar una versión pasada. La ausencia de filas significa conjunto vacío conocido sólo en una captura íntegra; una captura incompleta no se publica ni se interpreta como funciones desconocidas o vacías.

## 6. Colecciones derivadas y temporalidad

| Propietario y colección UML | Representación responsable |
|---|---|
| Persona.fechas_personales | Fechas de la Persona mediante su elemento asociado y uso persona.fechas_personales. |
| Alumno.fechas_academicas | Fechas de la condición académica, distintas de Persona y de cada participación. |
| Acta.fechas_acta | Fechas propias de Acta; no examen, práctica o aprobación individual copiados. |
| AlumnoActa.fechas_participacion | Fechas de esa participación; caducidad sólo de condiciones de participación cuando proceda. |
| Persona.direcciones/emails/telefonos | Medios asociados a Persona mediante los mecanismos transversales existentes; cero o múltiples, sin un campo escalar por medio. |
| Acta.enlaces / AlumnoActa.enlaces | Enlaces cuyo elemento asociado sea el hecho correspondiente; no URL escalar añadida. |

Ninguna colección se almacena como columna con una lista de ids, CSV o JSON por la mera multiplicidad. Fecha se desarrolla en §4.24 y sus controles en §§6.3–6.4; Enlace/contactos se desarrollan en §§4.33–4.38, con controles/históricos pendientes de realización. Los pares polimórficos entidad_type + entidad_id requieren admisión y resolución verificables: no son una FK SQL convencional a todas las tablas. Persona y Alumno comparten número de id, pero una referencia debe conservar qué concepto y función pretende identificar; no resolver sólo por id.

Cada Fecha mantiene propietario único, Tipo, fuente, precisión y contexto del perfil vigente de DC-018. Este bloque no copia una plantilla histórica de fecha escalar, no exige una Fecha por hoja o unicidad universal por propietario/Tipo, ni convierte timestamps en Fechas funcionales. Una instancia puede ser válida con precisión parcial según sus condiciones; ese diseño se mantiene en la fuente responsable.

### 6.1. Colecciones organizativas

Empresa.direcciones/emails/telefonos/enlaces/personas_contacto y Centro.direcciones/emails/telefonos/personas_contacto permanecen como colecciones derivadas en sus mecanismos responsables. No se copian los medios de la Persona responsable o de contacto; pueden existir varios de la misma función. PersonaContacto mantiene identidad de Persona y un único elemento asociado admitido; vínculo no equivale a autorización de comunicación.

ActaCentro.fechas_participacion y ActaCentro.enlaces conservan un único propietario por registro transversal, fuente, contexto y clasificación admitidos. No se copian las Fechas de Acta/Centro ni se deduce intervención de una Fecha prevista. Fecha se define en §4.24; Enlace se define en §4.33, con garantías ejecutables/histórico pendientes. Omitir columnas de colecciones no significa excluir la función del producto.

### 6.2. Colecciones de definición académica y normativa

Titulo.fechas_definicion conserva hechos de aplicación de la definición, no expedición, renovación o caducidad individual. Normativa.fechas_normativas diferencia publicación, inicio/fin de vigencia y sus contextos o versiones; no se emparejan episodios distintos ni se elige automáticamente la última Fecha. Normativa.enlaces_normativos usa el mecanismo Enlace; no columna URL adicional ni copia editable del documento externo.

Fecha tiene diccionario en §4.24 y contratos en §§6.3–6.4; Enlace se define en §4.33. Resolución y garantías ejecutables de ambos deben realizarse. Estas colecciones no justifican columnas de listas, Fechas escalares duplicadas o una UK universal por propietario/Tipo. La tabla de pares titulos_normativas no sustituye estos hechos o su histórico.

### 6.3. Precisión, calendario y comparación temporal

El valor funcional se conserva exclusivamente mediante los componentes de fechas: anio; anio/mes; anio/mes/dia; y sucesivamente hora, minuto, segundo. No se admite componente posterior sin los anteriores. Ausencia conserva precisión menor o desconocimiento; no se rellena con 1, 0, fecha actual, created_at o registrado_at. Ceros conocidos de hora/minuto/segundo son valores presentes. No se añade una bandera o Tipo de precisión redundantes.

Año positivo, mes 1–12, día válido según año/mes del calendario gregoriano y horas/minutos/segundos del perfil se comprueban antes de conservar. El rango físico soportado se fijará sin truncar o normalizar silenciosamente; fracciones o segundos intercalares exigen ampliación explícita si una fuente los requiere. Una combinación de columnas enteras no equivale a un calendario ya validado por MySQL.

Zona y desfase sólo se informan si hay hora sobre fecha completa. Un desfase 0 conocido difiere de su ausencia. Se requiere coherencia de zona/desfase con las reglas históricas aplicables: una hora local inexistente no se acepta; una repetida debe desambiguarse cuando el uso exige instante inequívoco. No deducir zona del dispositivo/Usuario ni aplicar el desfase actual a un hecho anterior. La ausencia no convierte el dato en UTC. Repertorio, versión/reglas históricas y rango admitido de desfases deben concretarse en la realización.

La precisión necesaria depende del uso. Admitir año/mes en el mecanismo no permite calcular edad exacta, autorización temporal, vencimiento o precedencia si faltan componentes exigibles. Cuando no pueda determinarse la comparación con la precisión/contexto disponibles, el resultado es indeterminado y se aplica la regla responsable; no se presenta igualdad, anterioridad o caducidad ficticias. Si el uso permite comparación por periodo, sus límites y criterio deben estar definidos, sin una conversión universal a medianoche o al primer día.

Inicio y fin se conservan como Fechas distintas con Tipo y contexto/versión pertinentes. Extremos ausentes, abiertos/cerrados y precisión exigible pertenecen a la regla del periodo; no se emparejan episodios por proximidad o id. No nuevas columnas universales fecha_inicio/fecha_fin en Fecha ni una segunda columna Date/DateTime editable como fuente independiente.

### 6.4. Resolución de contexto, origen y conservación temporal

Fecha tiene propietario único y uso de Tipo admitido. Selección efectiva, disponibilidad y función temporal se comprueban por el contrato del propietario/configuración: una FK a tipos.id no acepta cualquier nodo. Los significados de persona/alumno/participación/definición normativa no se intercambian por conveniencia. No se crea una Fecha de cada opción del catálogo ni se copian Fechas de un Acta a cada participación por rutina.

| Propietario/uso | Resolución exigida para referencia_contexto cuando sea necesaria |
|---|---|
| Acta o AlumnoActa | Puede utilizar el conjunto de condiciones interno del episodio, con correspondencia de elemento/Empresa/actuación y significado temporal comprobados. No elegir la referencia actual para un hecho de un episodio anterior. |
| Persona o Alumno | Contenido/versionado recuperable del contexto personal/académico pertinente y propietario identificado; no obligar a una falsa pertenencia a un Acta. |
| ActaCentro | Contenido recuperable de su participación/función/periodo, incluyendo la Acta contextual pertinente; no confundir propietario de Fecha con la Acta que la contiene. |
| Titulo o Normativa | Contenido/versionado de la definición/disposición pertinente y ámbito temporal; no fechas de obtención individual ni versión elegida por updated_at. |

La referencia puede resolverse mediante soporte de contenido o conjunto cuando su contrato lo admita. Debe existir correspondencia con propietario, versión y periodo; no es una nota libre ni una obligación de crear conjuntos de Acta para propietarios ajenos. Las estructuras de §§4.21–4.23 soportan el contenido pertinente; los contratos concretos de contextos adicionales y el registro de resolución deben materializarse antes de sus escrituras.

Referencia_origen se resuelve según la fuente responsable del hecho: disposición, comunicación, documento o actuación identificable. No se fuerza toda procedencia a un conjunto interno. Origen_oficial=true requiere evidencia verificable pertinente; false o ausencia no otorgan facultad de alterar el hecho. La copia de soporte y el texto de referencia no acreditan autenticidad por sí solos.

Los componentes de valor, propietario, Tipo, origen/contexto y vínculo de antecedente se fijan al conservar el hecho. Una rectificación legítima crea otra Fecha y conserva evidencia/fundamento de su actuación; no sobrescribe esos datos ni borra el antecedente. Descripcion y disponibilidad no permiten reinterpretar silenciosamente lo conservado. La nueva Fecha no desactiva ni sustituye automáticamente a todas las del mismo Tipo. Consultas aplicables/históricas deben determinar hechos compatibles según contexto, no contar sólo activos o elegir la última fila.

Las capturas temporalidad_funcional de §7.14 conservan referencias y datos suficientes de las Fechas realmente utilizadas, precisión, fuentes y contexto de interpretación, junto a la clasificación/versión pertinente. Son soporte histórico del episodio, no otra Fecha operativa ni un mecanismo alternativo de edición. Esto sigue exigible cuando cambien textos/selecciones o disponibilidad, y con Auditoria opcional deshabilitada.

### 6.5. Temporalidad docente y de seguridad

Instructor.fechas_docentes pertenece a su extensión, no a Persona o cada intervención docente. Usuario.fechas_acceso registra hechos funcionales de la identidad, no sus instantes técnicos de acceso/bloqueo. UsuarioRol.fechas_asignacion y PermisoRol.fechas_asignacion pertenecen a la asignación real, nunca a un propietario ficticio de historial. Los cuatro conceptos se añaden a la admisión de Fecha de §3.7; los tokens/resolución físicos siguen pendientes.

La vigencia de asignaciones necesita asociar inicio/fin/hechos con su versión/actuación y condiciones. No seleccionar la última Fecha de cada Tipo o emparejar episodios por id. El diseño de versiones de §§4.31–4.32 conserva esas correspondencias y requiere realización antes de cambios ejecutables; no se impone una Fecha de cada opción ni intervalos/caducidad universales.

### 6.6. Colecciones de Enlace, medios y personas de contacto

Las colecciones existentes de Enlace, Direccion, Email, Telefono y PersonaContacto se obtienen por propietario y uso de las tablas de §§4.33–4.38. No columnas de listas, URL añadidas a cada clase o copias de medios personales en Empresa/Centro. La consulta respeta disponibilidad/acceso y no crea una preferencia o selección de destinatario por nombre de Tipo.

PersonaContacto no incorpora colección Fecha o periodos laborales por analogía; sus actuaciones/usos conservan la trazabilidad pertinente. Los medios son modificables por su proceso y requieren historia de sus valores usados, distinta de la inmutabilidad del valor de Fecha. Enlace no recibe una colección de Fechas o enlaces a sí mismo por completar su diccionario.

### 6.7. Colecciones históricas de contacto

Las versiones se consultan por mecanismo/registro y referencia exacta del hecho; las funciones históricas por version_persona_contacto_id. No reemplazan las colecciones actuales de contacto o personas de contacto ni una Fecha funcional. Su marca técnica ordena el registro de la captura, no acredita el inicio/fin de uso real o una relación laboral. El contexto conserva temporalidad conocida/precisión y límites de la actuación; no se añade colección Fecha a medios o PersonaContacto por analogía.

## 7. Conservación, autorización y normalización relacional

Separación relacional inicial: los datos personales dependen de la identidad de Persona; los propios de Alumno, de su condición; Acta conserva contexto colectivo y AlumnoActa la participación individual. No se duplican nombres/documentos personales en participación, razón social de Empresa o descripciones de Tipo en cada fila. Actas_normativas sólo contiene el par y sus referencias. Las claves y relaciones evitan grupos repetidos, dependencias descriptivas copiadas y mezcla de ámbitos; la verificación completa de tercera forma normal se cerrará al completar dependencias funcionales y entidades externas. Empresa y Centro conservan datos propios; las referencias responsable_id evitan copiar datos de Persona y centros_acta conserva lo que depende de su participación. No se declara todo el modelo en 3FN por estas treinta y ocho tablas.

La referencia a condiciones debe conducir al conjunto/contenido realmente utilizado o permitir su recuperación suficiente. Una cadena a una fila mutable, una lista actual de normativas, created_at/updated_at o Auditoria no bastan. Antes de preparar/conservar Acta o incorporar AlumnoActa se debe completar la representación recuperable de contenido, pertenencia, fuente, ámbito, momento y resultado de la actuación conforme a DC-003 §6.10. Se requiere esa garantía aunque Auditoria esté deshabilitada; su consulta mantiene la responsabilidad exclusiva del Administrador del Sistema.

No se generan cascadas de eliminación física o cambios de identidad por defecto. Las referencias y el histórico necesario deben preservarse; activo=false o deleted_at no autorizan borrar dependientes o reutilizar identidades. Cambios de pertenencia o definición no pueden destruir el contexto previo. El mantenimiento de la fila actual y la conservación de sus antecedentes deben ser coherentes ante concurrencia, sin presentar una transacción, bloqueo o versionado como ya implementados.

Las FK a Empresa/Acta/Tipo no otorgan acceso. Se comprobarán autorización efectiva, ámbito, disponibilidad y condiciones del uso. Configuracion deshabilitada excluye datos exclusivos inaplicables conforme a sus contratos, sin relajar obligaciones independientes o crear un esquema distinto por Empresa. Un resultado de falta de autorización tampoco informa libremente de la existencia de un antecedente protegido.

### 7.1. Integridad del Centro principal y conservación organizativa

El conjunto de ActaCentro de cada Acta debe representar exactamente un Centro principal conforme a DOM-003 §7.6. La función principal se determina mediante el Tipo admitido por el uso; no por la descripción, orden de fila, primer Centro encontrado, prefijo del código o empresa_id. El catálogo inicial propone la opción funcional 2115100007 dentro del uso 211510; se resuelve su identidad/contexto, sin convertir esos textos en ids técnicos o una ruta universal inmutable.

Crear un contexto inicial no permite declarar preparada un Acta sin principal suficiente. La aplicación física deberá definir el límite de conservación coherente del contexto y su principal: no admitir como resultado válido un Acta huérfana de principal ni dos principales por escrituras concurrentes. No se prescribe aquí trigger, índice condicional, bloqueo o nivel de aislamiento; una FK sólo asegura existencia del destino y no garantiza esta restricción de conjunto.

La sustitución de principal debe conservar interpretación del anterior y del nuevo, condiciones, función y momento aplicables sin sobrescribir la historia. Mantener los antecedentes no autoriza contarlos como varios principales simultáneos del contexto efectivo; activo y deleted_at, aislados, no demuestran vigencia. El diseño histórico debe distinguir el contexto vigente de sus antecedentes antes de aprobar la restricción física. El cambio de adscripción de un Centro o su configuración actual tampoco reinterpreta participaciones anteriores.

La propuesta de Centro desde Configuracion o una plantilla sigue siendo previsión hasta materializar y comprobar ActaCentro. Empresa no adquiere por ello un Centro principal estable. Una Configuracion compartida puede afectar a varias Empresas; su asignación actual no reconstruye los valores efectivos empleados en una actuación anterior. La recuperación de esos contenidos y su selección sigue pendiente del bloque histórico/configurable, incluso sin Auditoria.

### 7.2. Integridad del árbol y límites del catálogo académico

Tipo mantiene un único árbol autorreferenciado de profundidad abierta y varias raíces posibles, sin Grupo/Subgrupo o nivel escalar obligatorio. Deben rechazarse autopadre y ciclos de cualquier longitud; el control debe seguir siendo correcto ante reparentados concurrentes. Orden es no negativo, admite empates y no determina identidad, función o prioridad. Su comprobación local y el control de ciclos tienen responsabilidades diferentes; no se afirma que una FK o check de fila resuelvan ambos.

Mover, recodificar o retirar disponibilidad exige valorar descendientes, anclajes, usos y antecedentes. El estado de un nodo no se propaga automáticamente a sus hijos. La selección efectiva requiere anclaje, función, modo, disponibilidad y condiciones del uso; ser hoja o activo no basta y un agrupador vacío no se convierte en opción. No se añade un seleccionable global a tipos. Origen, protección, extensión, reglas por uso y Configuracion efectiva siguen pendientes de representación estructurada según DC-016 §13.4/DC-031; no se ocultan en descripcion o un es_sistema universal.

Titulo representa una entrada del catálogo regulado; no oferta comercial, logro individual o Tipo con nombre PNB/PER. Su naturaleza y nivel son clasificaciones distintas. La carga inicial del catálogo oficial del ámbito del proyecto y sus fuentes sigue pendiente de validación y realización; esta revisión no enumera ni carga titulaciones. No altas libres por Empresa ni cambios de atribuciones sin respaldo competente. Precio, duración y exigencias no se incorporan como escalares universales de Titulo.

Normativa conserva identidad de disposición y referencia oficial; version_fuente es un dato de la fuente consultada, no una estructura histórica suficiente. Activo no equivale a vigente, aplicable o derogada. Titulo–Normativa expresa relación potencial y Acta–Normativa pertenencia actual: ninguna decide automáticamente aplicación al caso. Debe conservarse la definición, versión, alcance y condiciones realmente utilizadas, junto con fundamento y temporalidad suficientes. Cambiar el catálogo, la relación actual o una fuente de consulta no reinterpreta hechos anteriores. Auditoria no sustituye esa conservación.

Excepción evaluada de titulos_normativas conforme a NOM-003 §16.11: sólo el par actual, sin id adicional, activo o timestamps, al no existir identidad/ciclo de vida propios del vínculo. El histórico recuperable del conjunto se conserva por el mecanismo responsable antes de admitir cambios reales. No autoriza borrado de evidencia ni atributos ocultos de territorio, vigencia o excepción en la asociación. Si aparece información funcional propia de la combinación, se revisa primero el diseño conceptual.

### 7.3. Contenido exclusivo y resolución efectiva de configuración

Cada fila de valores_configuracion contiene exactamente una representación informada entre valor_texto, valor_booleano, valor_entero, valor_decimal, valor_fecha, valor_instante, valor_rol_id, valor_centro_id, valor_instructor_id y valor_tipo_id. Las otras nueve permanecen ausentes. False, cero y decimal cero cuentan como presentes; una fila con cero representaciones o varias es inválida y no expresa herencia. La representación elegida debe corresponder al tipo_valor de la definición y cumplir su contrato. Una FK o la mera elección de columna no garantiza esa coherencia.

Si la clase de contenido es Tipo, grupo_valores_tipo_id debe resolver un anclaje admisible; en los demás casos queda ausente. La referencia valor_tipo_id se comprueba con función, modo, rama efectiva y restricciones del uso, no sólo con la FK. El anclaje general no representa por sí solo las reglas/excepciones específicas de selección; sus estructuras siguen pendientes. Una referencia a Rol, Centro o Instructor tampoco sustituye disponibilidad, ámbito o condiciones de su uso.

| Situación del parámetro/uso | Resultado exigido |
|---|---|
| Perfil, definición o contexto esencial inválidos | Impedimento; no reparar silenciosamente por fallback. |
| Perfil asignado general | Usar su valor propio válido; no hay perfil superior de fallback. |
| Perfil específico con valor propio válido y permitido | Usarlo conservando su origen específico, incluidos false/cero. |
| Perfil específico sin valor propio vigente por ausencia o retirada autorizada | Resolver el valor general admisible y su origen; no copiarlo como ficha propia. |
| Valor propio presente pero inválido, o particularización prohibida | Impedimento; no ignorarlo como si faltara. |
| General ausente/inválida para parámetro obligatorio o exigido por el uso | Impedimento, sin valor de relleno. |
| Ausencia admitida por definición y uso | Resultado opcional ausente explícito, distinto de dato inválido o cero. |

La general debe mantener un Rol por defecto apto conforme al contrato de seguridad; configurar su referencia no asigna Roles. Editable, admite_especifica y obligatorio_en_general se informan en cada definición sin valores iniciales supuestos y no son Permisos. Un false de obligatorio_en_general no relaja una exigencia del proceso. No se retira un perfil asignado o dependencia esencial sin resolución válida y actuación responsable; no reasignar Empresas automáticamente.

### 7.4. Aplicabilidad por Empresa, precisión y conservación

Una actuación resuelve la Empresa, su único perfil asignado, modalidad, dependencias, autorización efectiva y contexto antes de ofrecer o exigir datos. Deshabilitar un ámbito opcional excluye pantallas, archivos, datos, tareas y validaciones exclusivos de ese ámbito donde corresponda; también se controla al ejecutar y conservar, no sólo ocultando elementos visuales. Su ausencia no se rellena con cero, texto o relaciones ficticias. Las obligaciones independientes y atributos esenciales de una entidad que sí se registra mantienen su contrato. Se comparte estructura de datos: cambiar configuración no ejecuta migraciones ni crea otro esquema por Empresa.

Este mecanismo cubre, mediante parámetros definidos, Buques, economía, modalidades de examen, AlumnoActaInstructor, IVA, gastos fijos, gasto voluntario de combustible indicado por el Gestor, presentación e idiomas y otros usos admitidos. No controla consumo de combustible. No usar IVA no convierte hechos en exentos; omitir un gasto no prueba gasto cero. Las preferencias visuales o de idioma no modifican facultades, identidades o significado funcional. Una opción nueva necesita contrato y capacidad soportada; una fila configurable no crea comportamiento no implementado.

La precisión fraccionaria intermedia y demás elecciones configurables de cálculo se resuelven centralmente con unidad, límites, operador, etapa y dependencias del uso. No se fija aquí un número de decimales o porcentaje universal ni se toma el máximo de la columna SQL como política de negocio. Los contenidos decimales son exactos; sumas/productos no se cuantizan por rutina. La política aplicada y su revisión deberán poder recuperarse; no se reconstruye un cálculo anterior desde valores actuales.

El perfil puede compartirse: identificar las Empresas afectadas por cambiar su contenido o general antes de aplicar. Si hace falta decisión exclusiva, asignar un perfil adecuado mediante la actuación responsable. Una operación debe usar una revisión coherente de sus ajustes relacionados y revalidar condiciones antes de conservar si cambiaron. La tabla actual no implementa por sí sola esa consistencia, propagación o histórico; las revisiones de §7.5 requieren realización y vinculación al uso. No se almacena una segunda copia editable del valor efectivo ni se duplica el perfil general completo al crear uno específico.

Las revisiones de configuración y valor deben conservar identidad, contenido, origen, ámbito y fundamento pertinentes, con referencias recuperables a lo efectivamente aplicado al hecho. Las revisiones se desarrollan en §§4.16–4.18 y §7.5; su utilización por el hecho se desarrolla en §§4.19–4.20; realización y demás contenidos recuperables siguen pendientes. updated_at, valores actuales y Auditoria aislada no bastan. Deshabilitar Auditoria opcional desde el inicio no elimina histórico funcional. Retirar auditabilidad ya efectiva requiere su solicitud, periodo y refrendo propios; mientras no se cumpla la transición, no se publica false como efectivo ni se elimina/oculta la Auditoria anterior. La transición no se impone por analogía a todas las opciones.

La generación/caché, precisión física, comprobación de revisión concurrente y almacenamiento del histórico deben concretarse y probarse en implementación. Este contrato lógico no acredita ninguno como ejecutado.

### 7.5. Revisiones completas, inmutabilidad y publicación coherente

Las tres tablas de §§4.16–4.18 son auxiliares de persistencia, propuestas para desarrollar la conservación ya exigida por DC-002 §14.4 y NOM-003 §§16.11/25.6. No crean clases de dominio ni sustituyen Auditoria. Las filas actuales de Configuracion/ParametroConfiguracion/ValorConfiguracion mantienen identidad y contratos; una revisión captura contenido suficiente sin convertir cada cambio de valor en otra ficha actual.

**Unidad de captura.** Una revisión de perfil contiene sus datos y el conjunto completo de fichas propias en el estado observado, incluidas las retiradas/inactivas o eliminadas lógicamente que sigan formando parte de su historia de identidad. Cada componente conserva su contenido tipado, disponibilidad capturada y revisión de definición. Un valor específico retirado permanece capturado como retirado; no se convierte en un valor propio válido para ese estado. Cada componente conserva exactamente una de las diez representaciones, con false/cero presentes y coherencia con su definición revisada. La retirada no transforma una ficha sin contenido o contradictoria en un valor válido. Los valores heredados de la general no se copian como propios. Una revisión realmente sin fichas propias se publica con conjunto vacío completo, no como carga parcial.

Una revisión de definición conserva sus escalares, clasificación y referencias a contrato/selección recuperables. No basta que tipo_valor_id o grupo_valores_tipo_id apunten hoy a filas existentes: debe recuperarse el significado con el que se interpretó el ajuste. Referencia_contrato y referencia_clasificacion deben conducir a contenido estable/versionado suficiente, no a la definición mutable actual o URL susceptible de sobrescritura. La representación lógica del soporte se desarrolla en §§4.21–4.23; contratos concretos, repositorio físico y metadatos de Tipo permanecen pendientes. Estos textos no los implementan por sí solos.

**Publicación indivisible y concurrencia.** El mantenimiento admitido debe conservar coherentemente fila actual, revisión completa y componentes. Un cambio de definición que afecte a la interpretación de fichas exige revisar los perfiles afectados y publicar sus nuevas capturas coherentes antes de aplicar ese cambio. No se conserva como estado actual una captura que declare una definición anterior mientras se utilizan reglas nuevas sin referencia. La nueva revisión sólo es utilizable cuando se comprueba íntegra la conservación de todo su conjunto y las definiciones referenciadas; no exponer cabecera sin valores o mezcla de dos capturas. El mecanismo físico transaccional/equivalente y la identidad de solicitud quedan pendientes de realización. Deben impedirse secuencias duplicadas/bifurcadas, pérdidas de cambios y reintentos ciegos tras respuesta incierta. Si la publicación no puede comprobarse, no se comunica éxito o una revisión supuesta.

La primera revisión conservada establece una referencia inicial desde el estado realmente verificado. No acredita automáticamente historia anterior ni todas las condiciones de actuaciones previas. Un vacío de conservación debe indicarse como límite; no rellenarlo con valores actuales o fechas inventadas. No se exige continuidad retrospectiva antes de esa referencia inicial. Desde ella, cada episodio posterior conservado enlaza el anterior conforme a §5.4.

**Excepciones a campos comunes, evaluadas individualmente.** Revisiones de parámetro y perfil conservan registrado_at y procedencia/fundamento; se omiten activo, updated_at y deleted_at propios porque la revisión publicada es inmutable y no tiene disponibilidad operativa editable. Valores_revision_configuracion es componente inmutable de la revisión; no añade timestamps/activo/baja propios, al compartir episodio con su cabecera y carecer de mantenimiento independiente. Activo_origen y deleted_at_origen son datos del estado capturado, no facultades para editar o borrar la revisión. La ficha actual sí conserva sus campos técnicos ordinarios. Estas excepciones no se extienden a otras tablas por ser históricas o pequeñas.

La corrección posterior produce una nueva revisión fundada; no modifica, elimina, desactiva u oculta revisiones publicadas. El acceso histórico conserva sus permisos y límites propios. La política de conservación y cualquier tratamiento excepcional de datos se resolverán en su responsabilidad, sin introducir aquí borrado libre o retención ilimitada implícitos. La excepción de campos no elimina necesidades de control técnico, respaldo, integridad o atribución de actuación. Estas copias históricas son una desnormalización controlada por revisión: cada componente depende de su episodio y no se actualiza al cambiar la fila actual; no se afirma una normalización global del esquema por esta decisión.

### 7.6. Revisión conservada y condiciones realmente aplicadas

Conservar revisiones de perfil no demuestra todavía cuáles utilizó un Acta, AlumnoActa o una asignación de seguridad. Cada actuación que deba ser reconstruible debe conservar las identidades concretas de perfil/parámetro/revisión utilizados, el origen general/específico de cada valor pertinente y su resultado/condiciones suficientes. Si una lectura combina perfil específico y general, ambas revisiones deben quedar determinadas coherentemente; elegir hoy la última revisión o la que tenga fecha cercana no recupera ese hecho.

Los campos referencia_condiciones actuales de Acta/AlumnoActa deben resolver el conjunto realmente aplicado; no una referencia genérica a la historia del perfil. Las estructuras de revisión no representan por sí solas utilización. La vinculación de configuración se desarrolla en §§4.19–4.20 y §§7.7–7.8, sin representar versiones completas de Normativa, árbol/metadatos de Tipo, autorización o principalidad de ActaCentro. El catálogo oficial actual, un conjunto de pares o una revisión de configuración no sustituyen esas otras condiciones.

El diseño de utilización de configuración cubre referencias de asignación/contexto, valores elegidos y regla/versión; el soporte y resolución de esas referencias se desarrollan en §§4.21–4.23, pendientes de realizar y completar sus contratos específicos antes de declarar recuperable el recorrido entero. Esta garantía sigue exigible con Auditoria opcional deshabilitada. Las referencias actor/origen de las revisiones representan la actuación de conservación, sin afirmar que se generó Auditoria o que el actor sea una Persona/Usuario artificial.

Hasta completar esas representaciones, publicación/control concurrente y comprobación ejecutable, el modelo permanece parcial. Se definen tres estructuras lógicas y sus garantías exigidas; no se declara que existan capturas, historial cargado o escrituras implementadas.

### 7.7. Vinculación al hecho y origen de cada valor

Las tablas de §§4.19–4.20 desarrollan la vinculación de configuración a un episodio funcional de Acta o AlumnoActa cuando su uso deba conservarse. No son un registro general de cada lectura de pantalla, un nuevo concepto de actuación universal ni una Auditoria. El tipo de elemento asociado se resuelve mediante una lista de conceptos admitidos y correspondencia estable de persistencia; no se acepta nombre de clase/tabla suministrado libremente. El mantenimiento de ese registro de admisión y su implementación sigue pendiente, pero su alcance inicial queda delimitado.

Antes de conservar, comprobar existencia del elemento, Empresa del contexto, autorización y congruencia de la actuación. Para Acta se verifica su responsabilidad empresarial; para AlumnoActa, la de su Acta asociada. La FK empresa_id no basta y tampoco concede acceso. Se conserva el contexto utilizado sin recalcularlo desde pertenencias actuales al consultar historia. El origen de la asignación del perfil debe ser recuperable en referencia_condiciones; la revisión de perfil no contiene por sí sola la historia de asignación de Empresa.

Revision_general_id debe identificar una captura admisible de la general cuyo código funcional conservado es 1. Revision_asignada_id corresponde al perfil efectivamente asignado en ese contexto. Si la asignada es la general, ambas referencias deben coincidir. Si es específica, se distinguen sus identidades y se comprueba una lectura coherente de ambas revisiones y de las definiciones utilizadas. No se eligen revisiones retrospectivamente por MAX, última fecha o semejanza de contenido.

| Origen conservado | Correspondencia exigida |
|---|---|
| especifico | Perfil asignado específico; valor_revision_id informado y perteneciente a revision_asignada_id; contenido propio válido/admisible. |
| general | valor_revision_id informado y perteneciente a revision_general_id. Si la asignada es específica, justificar ausencia/retirada válida de particularización y no ocultar un valor propio inválido o prohibido. |
| ausencia_admitida | valor_revision_id ausente; definición revisada conocida, regla/uso y conjunto consultado permiten ausencia. Conservar fundamento; no declarar resolución válida ante invalidez o falta de datos esenciales. |

Para cualquier origen con valor, la revision_parametro_id del componente elegido debe coincidir con la declarada por la resolución. Se comprueba parámetro estable, representación exclusiva, disponibilidad/retirada capturadas, reglas de particularización, selección y contexto. FK existentes o etiqueta de origen no prueban estas correspondencias. False/cero mantienen el origen del valor elegido y nunca se convierten en ausencia.

Los discriminadores general/especifico/ausencia_admitida son estados técnicos cerrados de este contrato de representación, no opciones de negocio ampliables introducidas por un Usuario ni otra rama Tipo. Uso_configuracion sí identifica un contrato funcional conocido/versionado: no se crean fórmulas, campos o usos arbitrarios al conservarlo. Referencia_regla_resolucion debe permitir recuperar el alcance y los parámetros requeridos para comprobar que el conjunto guardado está completo. No copiar el catálogo entero o parámetros ajenos al hecho por rutina. Conjunto vacío sólo cuando el contrato permita realmente un episodio sin componentes; una conservación parcial no lo satisface.

Referencia_contexto_valor debe informarse cuando la interpretación necesite condiciones adicionales, por ejemplo significado/selección de Tipo o aptitud de Rol/Centro/Instructor en el momento de uso. Su contenido recuperable no se reemplaza por el estado actual de la referencia. El soporte lógico de esos contenidos se desarrolla en §§4.21–4.23; contratos y garantías ejecutables continúan pendientes de sus bloques responsables. No se declara aptitud histórica por existir la FK o una cadena de referencia.

### 7.8. Conservación de aplicación, integridad y límites

La cabecera, sus resoluciones completas y el hecho al que fundamentan se conservan de forma coherente mediante el límite de escritura responsable. Antes de comunicar éxito deben comprobarse las revisiones íntegras publicadas, la correspondencia de Empresa/perfil/definiciones/valores, los contenidos exigibles y la conservación del episodio. Revalidar las condiciones cuando cambien durante la actuación; no mezclar valores capturados antes y después del cambio. Las garantías físicas transaccionales/equivalentes, control de solicitudes y pruebas de concurrencia siguen pendientes de realización.

Una respuesta incierta no autoriza repetir creando otra aplicación o afirmar que el hecho no existe. Resolver identidad e integridad del resultado, distinguiendo resultado comprobado, conflicto y conservación no verificable sin sobrescribir. Las rectificaciones/reevaluaciones conservan otro episodio con su fundamento y mantienen el anterior. No recalcular historia automáticamente con las opciones actuales.

Excepciones individualizadas conforme a NOM-003 §16.11: aplicaciones_configuracion es cabecera inmutable del uso conservado, con registrado_at y atribución/fundamento; no tiene activo, updated_at o deleted_at propios. Valores_aplicacion_configuracion es componente inmutable sin ciclo de mantenimiento independiente y comparte el episodio; no añade esos campos ni timestamps propios. No se extiende la excepción a tablas funcionales actuales. El diseño de acceso, conservación y tratamientos excepcionales de datos conserva su responsabilidad; inmutabilidad no declara retención ilimitada o borrado libre.

Acta.referencia_condiciones y AlumnoActa.referencia_condiciones deben resolver un conjunto/contexto recuperable que permita localizar la aplicación pertinente y las otras condiciones realmente utilizadas. Una referencia sólo a aplicaciones_configuracion no acredita por sí sola Normativa, selección de Tipo, autorización, principalidad de Centro o cumplimiento académico. Esta edición añade la vinculación lógica del componente de configuración; el soporte del conjunto y correspondencia de referencias se define en §§4.21–4.23 y §§7.9–7.11; quedan pendientes perfiles concretos de contenido y realización de sus garantías. No se incorporan FKs redundantes a los perfiles UML ni se sustituyen todas las fuentes por esta pareja de tablas.

Un ámbito deshabilitado puede ser un valor false legítimamente aplicado a una decisión del recorrido que siga existiendo; no exige crear registros del módulo deshabilitado para alojar la aplicación. Una actuación no admitida o un dato inválido no se publican como aplicación válida. El histórico funcional se conserva aunque Auditoria opcional esté deshabilitada, sin simular registros de Auditoria o modificar sus permisos de consulta.

Ninguna tabla de este bloque acredita persistencia ejecutada. Condiciones/contratos recuperables, resolución polimórfica, seguridad, fuentes normativas, selección de Tipo, Fechas y demás dependencias aplicables deben completarse antes de declarar el recorrido reconstruible y ejecutable.

### 7.9. Resolución recuperable de referencias y contenido conservado

Las tablas de §§4.21–4.23 desarrollan el soporte técnico de conservación del contexto ya exigido en el recorrido. No son nuevas clases de dominio Documento/Enlace/Condicion, un gestor documental paralelo o una autorización para copiar todos los documentos externos. Contenidos_conservados guarda bytes suficientes del contenido seleccionado para una responsabilidad de conservación: contrato versionado, contexto comprobado, definición consultada o fuente pertinente cuando corresponda. Documento, Enlace, Acreditacion, Normativa y Fecha mantienen sus responsabilidades funcionales y su modelo propio.

El almacenamiento de octetos es lógico, sin elegir BLOB/tamaño SQL, servicio de ficheros o proveedor externo. El modelo físico debe garantizar que referencia, bytes exactos, formato/codificación, longitud, huella y procedencia permanezcan recuperables de forma coherente. Un enlace a recurso mutable o inaccesible no reemplaza el contenido exigible. Longitud/huella se comprueban sobre los bytes conservados; una coincidencia no acredita autenticidad, autoridad, vigencia o aplicabilidad. No se fabrican documentos de relleno o contenido vacío para superar obligatoriedad.

Se establecen dos espacios internos de resolución: contenido y condiciones. Cada referencia incluye el espacio correspondiente y un token estable único en él; el formato físico queda pendiente. Para este recorrido, los campos siguientes deben resolverse de manera verificable:

| Campo o responsabilidad | Destino y comprobación |
|---|---|
| revisiones_parametros_configuracion.referencia_contrato | contenidos_conservados.referencia: contrato/versionado suficiente del ajuste y su uso. |
| revisiones_parametros_configuracion.referencia_clasificacion | contenidos_conservados.referencia: contexto/versión suficiente de clasificación/selección utilizado; no sólo ids o nombres actuales. |
| aplicaciones_configuracion.referencia_regla_resolucion | contenidos_conservados.referencia: contrato/versionado que delimita parámetros, resolución y cobertura del uso. |
| valores_aplicacion_configuracion.referencia_contexto_valor, cuando exigible | contenidos_conservados.referencia: contexto histórico adicional de interpretación/admisibilidad del valor referenciado. |
| Acta.referencia_condiciones y AlumnoActa.referencia_condiciones | conjuntos_condiciones.referencia del episodio pertinente; resolver elemento, Empresa y contexto, no sólo existencia del token. |
| aplicaciones_configuracion.referencia_condiciones | conjuntos_condiciones.referencia que fundamenta el mismo episodio, con correspondencia comprobada. |

La referencia_fuente de un contenido identifica su procedencia y no se fuerza a otro contenido/conjunto. Puede describir una fuente externa o una elaboración responsable, con alcance y versión cuando sean exigibles. Las referencias preexistentes que no satisfagan esta correspondencia no se convierten retrospectivamente en válidas cambiando su texto: comprobar contenido real y límites o declarar conservación no verificable.

Un uso exige formato y contrato de contenido conocidos y suficientes. El soporte puede conservar texto legible o recurso en formato admitido; no se ejecuta el contenido como código ni se usa para ocultar campos, reglas o colecciones estructuradas que tengan su propia representación. El contrato versionado describe responsabilidad, cobertura y correspondencias que la aplicación debe comprobar; guardar bytes no implementa un intérprete de negocio. Los contratos mínimos de §§7.12–7.15 delimitan tres usos; su formato físico/validador y los mecanismos de lectura/migración deben materializarse y comprobarse antes del uso real. No se declara completada selección de Tipo o interpretación normativa por disponer de un contenedor genérico.

### 7.10. Conjunto de condiciones completo y componentes

Contenido_regla_id identifica un contrato recuperable que declara componentes y condiciones exigibles según el uso, modalidad y contexto. No se considera completo un conjunto por contar filas o tener un soporte cualquiera. Debe comprobarse la presencia y correspondencia de todos sus componentes aplicables, ausencia de alternativas incompatibles y suficiencia del contenido. Un conjunto vacío sólo es válido si un contrato conocido permite realmente que no haya componentes; no representa fallo de conservación o desconocimiento.

Cada componente usa exactamente un soporte: contenido conservado o aplicación de configuración ya definida. Uso_componente identifica su responsabilidad conocida; no se inventa una clase funcional o un nuevo comportamiento mediante una etiqueta. Para una fuente normativa, normativa_id y contenido_id deben estar informados, aplicacion_configuracion_id ausente y la identidad/referencia oficial, versión y alcance del soporte deben corresponder a la disposición consultada. La FK a Normativa no lo prueba. El contenido puede conservar el soporte pertinente y contexto suficiente sin transformar el recurso externo en editable ni duplicar una norma por otra URL.

Cuando el soporte sea una aplicación de configuración, verificar elemento, Empresa, referencia_actuacion y uso compatibles. La aplicación debe señalar el conjunto que efectivamente la fundamenta. Esta referencia de retorno representa correspondencia del mismo episodio, no otro conjunto a expandir recursivamente. No se permiten conjuntos anidados ni localización por seguimiento indiscriminado de cadenas externas en este bloque. La publicación coherente conserva cabecera, componentes, aplicación y resoluciones requeridas sin exponer estados incompletos; su realización transaccional/equivalente sigue pendiente.

La recuperación de un conjunto debe devolver exactamente el contexto conservado, sus soportes y límites, con referencias íntegras. Las referencias actuales de Acta/AlumnoActa pueden localizar el episodio pertinente sin borrar conjuntos anteriores; una reevaluación conserva otro episodio y mantiene sus antecedentes por la responsabilidad funcional. No se reconstruye el contexto anterior desde una referencia actual cambiada, el catálogo actual, MAX de fecha, Auditoria o un conjunto de pares vigente.

### 7.11. Conservación, permisos y límites de interpretación

Excepciones individualizadas de NOM-003 §16.11: contenidos_conservados es soporte inmutable, con registrado_at, procedencia y fundamento, sin activo/updated_at/deleted_at propios. Conjuntos_condiciones es cabecera inmutable del episodio publicado, con registrado_at y atribución/fundamento; tampoco admite esos campos editables. Componentes_condiciones comparte publicación y ciclo de conservación con su conjunto, sin disponibilidad, timestamps o baja independientes. Se conserva la identidad del soporte y de sus usos; una rectificación produce nuevo contenido/conjunto cuando corresponda, sin modificar el anterior. Esta excepción no determina retención ilimitada o borrado libre: los tratamientos y políticas de conservación se resuelven por su responsabilidad.

La copia técnica que conserve una fuente no modifica el documento externo. Su mera existencia no obliga a vigilar el recurso externo, detectar cambios con la misma URL o crear otra actuación por ese cambio. El episodio conserva lo realmente consultado/comprobado cuando sea necesario; una fuente accesible después no sustituye silenciosamente la utilizada. Procedencia, autoridad, aplicabilidad y cumplimiento siguen requiriendo sus comprobaciones funcionales; no se deducen de almacenamiento, huella, enlace o nombre del soporte.

Antes de recuperar o mostrar bytes, comprobar autorización y contexto de acceso de todos los elementos pertinentes; la referencia/huella no concede permiso. Un contenido compartido por varios usos no se vuelve público ni se presenta automáticamente a cualquier Empresa. Los accesos funcionales mantienen su responsabilidad sin imponer a todo el histórico la consulta exclusiva de Auditoria. No simular Auditoria cuando esté deshabilitada ni usarla como único soporte de conservación.

Los perfiles mínimos de creación/preparación e incorporación se concretan en §§7.12–7.15; faltan sus validadores/formato físico, selección/metadatos de Tipo, comprobación de condiciones, repositorio físico/recuperación, permisos, temporalidad y demás dependencias aplicables. Esta edición define localización y soporte lógico, no datos cargados o historia de todo el dominio. No se declara recuperable el recorrido entero hasta realizar y verificar la totalidad de sus condiciones exigibles.

### 7.12. Contratos mínimos del recorrido inicial

**Revisiones del contrato:** el contenido mínimo descrito aquí corresponde a revisión 1. La ampliación opcional revisión 2 de §7.33 sólo añade la vinculación de destinos a evidencia_antecedente cuando el episodio lo necesite; conserva los usos, componentes y demás condiciones previas. Los soportes anteriores mantienen su revisión efectiva y no se reescriben.

Se proponen los contratos lógicos siguientes, revisión de contenido 1, para los usos de conjuntos_condiciones. Su identidad textual identifica un contrato de persistencia, no una nueva hoja Tipo, clase, Permiso o capacidad. La revisión 1 de un contrato de datos no equivale a consolidar este documento: el modelo permanece En elaboración. El contenido_regla_id del conjunto debe resolver una copia conservada del contrato y su revisión efectivamente utilizados.

| Uso de conjunto | Fuente y momento | Resultado que puede fundamentar |
|---|---|---|
| acta.contexto_inicial | CU-009 §7.1, creación de contexto identificable | Existencia/contexto inicial comprobados y preparación todavía no consolidada. No convierte el contexto incompleto en Acta preparada ni rebaja las exigencias de dominio del Acta válida. |
| acta.preparacion | CU-009 §§7.2–7.5, consolidación de contexto suficiente | Preparación comprobada, decisión positiva del Gestor y condiciones obligatorias suficientes. No materializa anticipadamente hechos académicos o recursos futuros. |
| alumno_acta.incorporacion_ordinaria | CU-008 §7, incorporación válida | AlumnoActa propio y sujeto realmente constituidos/reutilizados, naturaleza ordinaria, condiciones exigibles y contexto individual suficientes. No cumplimiento académico posterior, traslado o cambio de titulación implícitos. |

Estos contratos no cubren por arrastre todos los rechazos, cancelaciones, cierres, determinaciones finales o revisiones de otros procesos. Los hechos parciales o efectos ya conservados mantienen su responsabilidad, incluso cuando la actuación no culmina. No se usa un contrato de éxito para registrar una operación impedida como realizada ni se elimina un alta personal previa válida porque no termine la incorporación.

### 7.13. Componentes y cobertura de los conjuntos

En la matriz, 1 significa un componente de esa responsabilidad; 0..* significa componentes pertinentes según el contexto, nunca carga indiscriminada; condicional exige comprobar expresamente si procede. La regla conservada identifica la cobertura requerida. Contenido_regla_id ya conserva el contrato del conjunto y no exige duplicarlo como otro componente.

| Responsabilidad / uso_componente | Contexto inicial de Acta | Preparación de Acta | Incorporación ordinaria |
|---|---|---|---|
| contexto_episodio | 1 | 1 | 1 |
| condiciones_valoradas | 1, con conocidos/faltantes diferenciados | 1, cubre las condiciones exigibles | 1, distingue incorporación de fases posteriores |
| decision_resultado | 1, expresa lo realmente conocido | 1, decisión y preparación comprobadas | 1, resultado de incorporación comprobado |
| configuracion_aplicada | Condicional: si ya se resolvió para ese episodio | 1 aplicación coherente del uso | 1 aplicación coherente del uso |
| fuente_normativa | 0..* de fuentes realmente usadas; incertidumbre explícita si aún no resuelta | Las necesarias para fundamentar las condiciones aplicables | Las que fundamenten condiciones relevantes de incorporación, sin exigir repetir todas las de Acta |
| seleccion_tipo | 0..* cuando su significado/selección influya en lo conservado | Las necesarias para interpretar clasificaciones/contexto | Las necesarias para interpretar clasificaciones/contexto |
| evidencia_antecedente | 0..* si se utilizaron | 0..* si se utilizaron | Las necesarias cuando se invoca evidencia, antecedente o reconocimiento válido |
| temporalidad_funcional | Condicional según hechos/precisión exigibles | Condicional según decisión/preparación | Las Fechas funcionales necesarias para interpretar la incorporación |

Todos los usos excepto configuracion_aplicada utilizan contenido_id. Configuracion_aplicada utiliza aplicacion_configuracion_id, con correspondencia de episodio conforme a §7.10. Fuente_normativa exige además normativa_id, identidad oficial y soporte contextual suficiente. Cada clave_componente distingue su responsabilidad y, cuando haya múltiples, su fuente/episodio real; no es una numeración que permita duplicar arbitrariamente el mismo hecho.

La ausencia de un componente condicional sólo es admisible cuando se conserva por qué no resulta necesario en condiciones_valoradas; no se omite para ocultar información faltante. La matriz no impone crear Fechas, Documentos, reconocimientos, vínculos de Buque o módulos deshabilitados que no procedan. Cuando la información sea necesaria y falte, no se publica un conjunto de éxito completo; el contexto inicial puede conservar explícitamente el pendiente sin afirmar preparación suficiente.

### 7.14. Campos lógicos de los contenidos mínimos

Los campos siguientes delimitan el contenido histórico que se representa mediante bytes en contenidos_conservados. No son nuevas columnas de Acta/AlumnoActa ni un sustituto de sus datos operativos. La captura selecciona lo pertinente para reconstruir el episodio; no clona todas las tablas. Las colecciones tienen elementos con los campos indicados, referencias verificables y multiplicidad limitada por el uso, sin campos arbitrarios. La serialización física y su validador se completarán con el formato de persistencia; estos campos no constituyen una expresión ejecutable ni reglas libres introducidas por quien edita un valor.

**Comunes de las capturas específicas del episodio.** Identidad y revisión del contrato de contenido, referencia_actuacion, uso_conjunto, entidad_type/id, Empresa y uso_componente deben coincidir con la cabecera y componente propietarios. Las referencias a soportes incluyen su identidad estable y deben poder resolverse; límites o ausencia admitida se expresan cuando correspondan. Estas correspondencias son datos de control de la captura, no concesiones de acceso. Los soportes documentales o contratos compartidos conservan su identidad/procedencia propias: no se exige insertar datos del episodio en el documento fuente o duplicar sus bytes. La captura contextual puede referenciar esos soportes internos de forma verificable y conservar lo específico del uso; su ámbito no se traslada al recurso compartido.

| Contenido | Campos y tipos lógicos mínimos | Regla de suficiencia |
|---|---|---|
| contexto_episodio | Identidades estables; ámbito responsable; contexto anterior pertinente mediante referencia recuperable; lista de referencias de contexto con concepto/id, función, soporte conservado y límites cuando influyan | Cada referencia debe permitir interpretar el dato usado, no sólo su estado actual mutable. No duplicar datos personales o de Empresa ajenos al episodio. |
| condiciones_valoradas | Lista de condiciones: identidad/regla conocida, fase exigible, fuente y versión/soporte, aplicabilidad, comprobación, fundamento, datos/evidencias pertinentes y límites; síntesis del alcance cubierto | Distinguir aplicable/no aplicable/indeterminado; para las aplicables, satisfecha/no satisfecha/pendiente/indeterminada según el hecho. Estos términos describen comprobación conservada, no nuevos Estados académicos globales. Una condición no aplicable no se registra como satisfecha ficticiamente. |
| decision_resultado | Actor responsable cuando exigible; referencia recuperable de la comprobación de facultad/ámbito; propuesta/alcance confirmados cuando proceda; decisión y fundamento; resultado funcional propio y límites; Fechas pertinentes mediante soporte temporal | Autoridad y resultado deben corresponder al recorrido. Una bandera, texto de éxito, actor o marca temporal aislados no acreditan el conjunto. |
| fuente_normativa | Normativa.id; referencia oficial conservada; versión/edición cuando necesaria; ámbito y partes pertinentes consultadas; procedencia/soporte; fundamento de aplicación al caso y límites | Copia/URL, activo o coincidencia de denominación no prueban aplicabilidad. No se exige copiar íntegramente toda la disposición si basta conservar lo pertinente de modo suficiente y recuperable. |
| seleccion_tipo | Uso de selección, identidad/código/significado conservados de nodos relevantes, anclaje y camino pertinente cuando influyan, función y modo, disponibilidad/condiciones y referencia de regla/configuración usadas | El id, código actual o condición de hoja no bastan. No deducir padre/nivel desde prefijos ni capturar todo el árbol sin necesidad. No se implementa selección especializada por guardar este contenido. |
| evidencia_antecedente | Identidad/naturaleza del antecedente o evidencia utilizada, sujeto/condición destino pertinentes, referencia de decisión/acreditación ya válida cuando se invoque, soporte/fuente, alcance y comprobación efectuada | No crear reconocimiento, acreditación, traslado o pago implícitos por incluir una referencia. Conservar qué se utilizó y qué se comprobó realmente. |
| temporalidad_funcional | Referencias de Fecha pertinentes con significado/Tipo, componentes conocidos, precisión, fuente y contexto/versión; relación con el hecho y límites | No inventar hora/día o caducidad, emparejar episodios incompatibles ni sustituir Fecha por registrado_at. La captura histórica no crea una segunda Fecha operativa. |

**Acta, contexto inicial.** Identificar Acta, Titulo y Empresa suficiente conforme a CU-009; conservar motivo/procedencia cuando consten, contexto de creación y qué información permanece por determinar. La decisión puede no estar aún expresada y la preparación no se declara consolidada. La falta de Centro principal u otra condición necesaria se conserva como pendiente/impedimento, sin suponer una excepción a DOM-003 §7.6 o afirmar Acta preparada válida. Si no se logra identificar suficientemente el Titulo o contexto esencial no se comunica una creación funcional completa por disponer de una captura.

**Acta, preparación.** Contexto_episodio debe identificar el Titulo/Empresa, exactamente un Centro principal válido mediante ActaCentro y los otros participantes pertinentes, su función y condiciones conservadas. La decisión positiva del Gestor, fundamento, propuesta valorada, impedimentos descartados o resueltos y preparación suficiente se conservan diferenciados. Condiciones_valoradas distingue requisitos obligatorios de previsiones organizativas/económicas: curso, medios, prácticas y horizonte de Examen se valoran con suficiente fundamento cuando correspondan, sin exigir como hechos realizados todas sus materializaciones futuras. Una rentabilidad desfavorable no impide por sí sola la decisión autorizada, ni una decisión favorable neutraliza un impedimento obligatorio.

**AlumnoActa, incorporación ordinaria.** Contexto_episodio identifica AlumnoActa, Alumno, Persona, Acta y Empresa; distingue reutilización de Alumno de constitución inicial y, cuando corresponda, alta personal complementaria realmente conservada bajo facultad propia. Conservar el contexto de Acta preparada utilizado, admisión de incorporaciones, Prerrequisitos exigibles, antecedentes/evidencias efectivamente usados, comprobación de participación equivalente y naturaleza ordinaria. No una UK universal Alumno–Acta ni otro registro por cambiar código/Estado. Un equivalente ya existente se recupera por su resultado responsable, sin fabricar otra incorporación realizada. No hay traslado/cambio de titulación/rectificación implícitos; no se comunica condición inicial completada por una propuesta sin incorporación válida.

La autorización conservada se refiere a la comprobación concreta del actor/contexto/uso, no a una lista actual de Roles. CU-009 requiere Gestor; CU-008 usa Usuario y sus facultades efectivas, con Gestor autorizado sólo cuando corresponda a actuaciones complementarias. No se impone Gestor a todo el histórico ni se confunden Persona y Usuario. Los diccionarios actuales de seguridad se definen en §§4.26–4.30; historial definido en §§4.31–4.32, con interpretación de referencias y comprobación ejecutable de autorización pendientes de realización.

### 7.15. Validación documental y límites de ejecución de los contratos

La suficiencia de cada conjunto exige comprobar identidad/contexto coincidentes, contrato/revisión conocidos, cobertura de componentes aplicables, campos tipados suficientes, soportes resolubles, fuentes/versiones usadas y correspondencia de resultado con lo realmente conservado. La mera presencia de campos, bytes, filas o referencias no acredita los hechos. Una condición esencial indeterminada no pasa a satisfecha por texto de relleno; tampoco se exige hoy un resultado de una fase futura sólo porque se conozca su condición.

El contrato inicial puede conservar un contexto pendiente real; el de preparación y el de incorporación ordinaria no representan éxito con condiciones obligatorias insuficientes. Conservar un impedimento relevante sigue su responsabilidad funcional y no se transforma en uno de estos dos contratos de éxito. Una respuesta de conservación incierta se comunica con sus límites, sin afirmar reversión completa o reintento seguro.

Esta edición concreta contratos mínimos y cobertura lógica de tres usos; no crea sus contenidos reales, validadores, autorización, selección de Tipo o mecanismos físicos. Los diccionarios de tablas se conservan. Las verificaciones de persistencia deben demostrar captura/publicación coherentes, recuperación exacta ante cambios posteriores y rechazo de correspondencias inválidas, además de resolver las dependencias de §8. No se consolida el modelo por tener los contratos escritos ni se acredita la aplicación ejecutable.

### 7.16. Origen y ámbito explícitos de asignación

Cada UsuarioRol/PermisoRol conserva un origen y tipo de ámbito obligatorios admitidos por su uso, sin inicial que otorgue general. Los ámbitos iniciales de DC-001 §26.3 se representan así:

| Clase de ámbito | empresa_ambito_id | centro_ambito_id | acta_ambito_id | Condición |
|---|---|---|---|---|
| General | Ausente | Ausente | Ausente | Clasificación general expresa y autorización específica; no inferida de tres ausencias. |
| Empresa | Informada | Ausente | Ausente | Sólo la Empresa referida. |
| Centro | Ausente | Informada | Ausente | Sólo el Centro referido; no toda su Empresa. |
| Acta | Ausente | Ausente | Informada | Sólo el Acta referida; no todas las de su Empresa. |

Se rechazan dos referencias simultáneas, falta de la esencial, clase no admitida o destino incompatible. No se guarda también la Empresa deducida de Centro/Acta como otro ámbito. Las referencias exclusivas no son una expresión libre o Tipo que sustituya identidad organizativa. Un cambio posterior de adscripción no reinterpreta automáticamente el contexto anterior de una asignación.

Origen manual exige Usuario asignador real con facultad, ámbito y condiciones pertinentes. El automático del Rol por defecto sólo se admite inicialmente en UsuarioRol mediante su actuación responsable, conservando solicitante/origen/configuración aplicada sin inventar cuenta. PermisoRol inicial usa origen manual; importaciones/automatismos adicionales requieren su contrato propio. La referencia de origen no sustituye actor, autorización, Fechas o contenido histórico.

Las referencias tipo_ambito/origen/situacion_acceso apuntan a Tipo único y se seleccionan por uso/configuración admisibles, no por prefijo o id fijo. La situación adicional de Usuario representa restricciones administrativas, no otra bandera de activo. Sin clase general explícita no se concede alcance general por ausencia de datos.

### 7.17. Autorización efectiva, cobertura por defecto y reserva

La autorización de una actuación requiere identidad de acceso admisible/autenticación según mecanismo, disponibilidad y restricciones, asignación de Rol aplicable y asignación de Permiso al mismo Rol aplicable al contexto, más la capacidad y reglas de dominio correspondientes. Se comprueban ambas asignaciones, sus sujetos, ámbitos y vigencia; no se unen partes incompatibles de distintas cadenas para fabricar una concesión. La existencia de una cadena válida no habilita un ámbito funcional desactivado por Empresa ni neutraliza una obligación de dominio.

Un ámbito Centro no se eleva a Empresa ni Acta a todas las Actas por deducción. El código/nombre de Rol, Permiso o Tipo, activo=true, es_sistema o existencia de una FK no prueban autorización. No se introduce aquí un algoritmo de denegaciones/prevalencias que no esté definido por las fuentes. La realización debe resolver coherentemente las cadenas pertinentes y revalidar el contexto al conservar si cambian sus condiciones.

Un Usuario no puede quedar sin la cobertura de Rol por defecto exigible según Configuracion y el proceso responsable. El alta inicial y una retirada de Rol deben preservar una asignación por defecto apta cuando corresponda, con origen, ámbito y vigencia suficientes. No basta un Rol configurado, una asignación futura/inactiva o contar historia. El Rol por defecto no significa permiso universal ni superusuario; su mantenimiento y el cambio de la configuración no reescriben asignaciones previas ni conceden capacidades por sí solos.

Es_sistema de Usuario identifica cuenta técnica, no Administrador ni privilegio. Es_sistema de Rol/Permiso reserva la definición frente al mantenimiento ordinario, sin congelar automáticamente todas sus asignaciones o concederlas. Evolución de definiciones reservadas requiere mantenimiento controlado autorizado y trazable; false tampoco significa libre edición. Instructor es condición docente con identidad compartida con Persona, no un Rol ni una acreditación de capacitación: proponerlo desde Configuracion no crea participación o aptitud.

### 7.18. Acceso, conservación y límites de seguridad

El diccionario de Usuario representa el perfil local de credenciales vigente en DC-001: password_hash obligatorio y controlado por el mecanismo responsable, sin valor inicial o secreto de relleno. No se muestra en informes, comunicaciones o capturas de condiciones. Algoritmo/parámetros, sesiones, recuperación y políticas de bloqueo/acceso se concretarán con sus fuentes y compatibilidad de ejecución; estas columnas no implementan autenticación. Una cuenta técnica sigue sus exigencias; no se añade otro proveedor de identidad o modalidad de acceso por omitir el hash.

Intentos_fallidos es no negativo y responde a su ventana/política, sin umbral inventado. Ultimo_acceso_at sólo registra inicio satisfactorio. Email_verificado_at requiere email actual y comprobación válida, y deja de acreditar una dirección nueva cuando ésta cambia. Bloqueado_hasta ausente/vencido no significa autenticación permitida ni sustituye suspensión administrativa. Ninguno de esos instantes es Fecha funcional.

Las asignaciones conservan id actual a través de sus actuaciones admitidas y necesitan historial/versiones inmutables antes de implementar cambios: misma asignación, versión, actor real cuando exista, origen/fundamento, condiciones/ámbito/disponibilidad y Fechas funcionales del episodio. No se reconstruyen desde el estado actual, el asignador inicial, updated_at o Auditoria. Las tablas históricas de seguridad se definen en §§4.31–4.32 y sus contratos en §§7.19–7.22; las revisiones de Configuracion no las sustituyen. Tampoco se amplía aplicaciones_configuracion o conjuntos_condiciones a UsuarioRol por analogía: esos mecanismos tienen alcance inicial Acta/AlumnoActa delimitado y la seguridad conserva su propio contrato de utilización/histórico.

Antes de afirmar una autorización histórica recuperable, deben existir versiones/contextos de las asignaciones y referencias a lo realmente comprobado en el episodio. La captura de condiciones de §7.14 no acredita autenticación o concesión por contener actor/etiqueta. La conservación funcional sigue exigible sin Auditoria; su consulta exclusiva por Administrador del Sistema no se extiende automáticamente a todas las consultas funcionales.

No se ejecutan credenciales, concesiones, Rol por defecto, bloqueos, políticas, consultas de autorización, versiones o transacciones por escribir estos diccionarios. Faltan catálogo concreto de capacidades/correspondencia con operaciones, selección/ámbitos pertinentes, historia, configuración de seguridad, validadores y comprobación concurrente. No se crean Usuarios, Roles o Permisos de ejemplo con facultades reales para rellenar dependencias.

### 7.19. Versiones inmutables y actuación de seguridad

Versiones_usuarios_rol y versiones_permisos_rol desarrollan el histórico previsto por DC-001 §26.5; son estructuras auxiliares de datos, no nuevas clases de dominio. Conservan identidad de la asignación, estado/ámbito completo, versión, actor/origen/fundamento del episodio y Fecha funcional. Los nombres históricos usuario_rol_historial/permiso_rol_historial no se consideran tablas ejecutadas ni una obligación de conservar el singular: la correspondencia propuesta sigue el significado de versión y NOM-003.

Asignado_por_usuario_id y origen_id capturan la constitución original; actor_usuario_id y origen_actuacion identifican este cambio. No sustituir el asignador inicial por quien retira o modifica condiciones. El actor del episodio manual debe ser real y autorizado; otros orígenes sólo se admiten con procedimiento definido y atribución suficiente, sin cuenta ficticia. El origen del procedimiento no crea por texto nuevas facultades o automatismos.

La publicación de la nueva versión, contenido contextual, Fecha funcional y estado actual correspondiente debe ser coherente mediante la escritura responsable. Un estado actual modificado no puede quedar presentado como válido con una versión parcial, falta de fundamento o mezcla de capturas. Conservar la identidad no permite trasladar silenciosamente una asignación a otros sujetos o ámbitos; la actuación debe estar admitida y mantener interpretación anterior. Revalidar facultad, antecedente, equivalencia y cobertura por defecto cuando corresponda, con control concurrente y resultado comprobado.

Excepciones individualizadas de NOM-003 §16.11: cada tabla de versiones es inmutable tras publicación, dispone de registrado_at y atribución/fundamento; no usa activo, updated_at o deleted_at propios. Activo_asignacion y deleted_at_asignacion describen el estado capturado, no permisos de editar o eliminar la versión. La corrección posterior conserva otro episodio, sin borrar u ocultar el anterior. No se declara retención ilimitada o borrado libre: políticas/tratamientos pertinentes conservan su responsabilidad.

Fecha_actuacion_id es obligatoria para el episodio publicado y conserva significado/precisión exigibles. Pertenece a la asignación, no a su fila histórica. Su referencia_contexto puede resolver el contenido contextual con asignación/versión/actuación identificadas; no requiere crear un conjunto de Acta o fingir otro propietario. Los hechos de inicio/fin pertinentes se asocian explícitamente a la versión por su contenido, sin elegir últimas Fechas por Tipo o duplicar comienzos desconocidos. Registrado_at no sustituye ese hecho funcional.

### 7.20. Contrato del contenido contextual de asignación

Se propone el perfil lógico seguridad.contexto_asignacion, revisión de contenido 1. Cada contenido_contexto_id debe resolver contenido de formato/contrato conocido y corresponder a la misma clase de asignación, id, numero_version y referencia_actuacion. Delimita condiciones/versiones que no pueden reconstruirse desde datos actuales, sin almacenar credenciales o una copia genérica de la base de datos.

| Responsabilidad | Contenido lógico exigible |
|---|---|
| Asignación y episodio | Clase UsuarioRol/PermisoRol, id y versión, referencia/alcance de actuación, estado capturado, referencia recuperable del procedimiento/regla utilizado y límites. |
| Interpretación de definiciones | Identidad/código/significado y disponibilidad/reserva pertinentes del Rol/Permiso y semántica de Tipo de origen/ámbito realmente usadas; referencias a soportes/versiones suficientes, no sólo filas mutables. |
| Ámbito y sujetos | Identidades reales y condiciones comprobadas; contexto organizativo pertinente al episodio y justificación de alcance. No Empresa deducida guardada como segunda concesión. |
| Temporalidad | Fecha de actuación; referencias de inicio/fin y demás hechos que se consideraron, o ausencia/limitación permitida; correspondencia de propietario, contexto/periodo, precisión y regla de límites. No hechos o periodos inventados. |
| Origen por defecto/configuración, cuando corresponda | Revisiones concretas de perfil/definición/valor utilizados y origen general/específico, significado y regla aplicados. No enlace exclusivo a Configuracion actual ni uso de aplicaciones_configuracion fuera de su admisión Acta/AlumnoActa. |
| Facultad y antecedentes | Comprobación de autorización del actor para esta actuación, referencia a su fundamento/versiones pertinentes y efectos verificados sobre cobertura por defecto/equivalencia. No el texto actor como prueba suficiente. |

Los datos capturados de las definiciones describen lo necesario para interpretar la asignación en el momento; no permiten recrear facultades actuales o modificar una definición reservada. Si el fundamento utiliza otro antecedente de autorización, debe resolver contenido conservado concreto; no formar una cadena recursiva indefinida para suplir una facultad que nunca se acreditó. El establecimiento inicial de identidades/definiciones/autorización del Sistema requiere su procedimiento de provisión específico, pendiente, sin bootstrap administrativo inventado.

Los límites abiertos/cerrados, precisión temporal y consecuencias de retirada/reactivación proceden de la actuación responsable. Activo_asignacion=true no demuestra vigencia por sí solo. La baja conserva historia y debe preservar la cobertura por defecto exigible. El catálogo de procedimientos, formato/validador y garantías físicas se completarán antes de escrituras, sin ejecutar un lenguaje de reglas libre contenido en estos bytes.

### 7.21. Autorización realmente comprobada en el recorrido inicial

Se propone el perfil lógico seguridad.autorizacion_comprobada, revisión de contenido 1, para el soporte pertinente de decision_resultado/condiciones del episodio Acta/AlumnoActa ya admitido. No es una nueva clase, concesión o permiso persistente y no amplía conjuntos_condiciones a propietarios de seguridad. Describe qué se comprobó, bajo qué versiones y con qué resultado; no sustituye la comprobación efectiva en servidor.

| Campo o grupo lógico | Contenido necesario |
|---|---|
| Episodio/contexto | Referencia de actuación, operación/capacidad concreta solicitada, elemento/Empresa pertinentes, contexto temporal de la decisión y soporte de regla/versión utilizada. |
| Identidad y acceso | Usuario real y resultado/contexto de autenticación/acceso comprobados, disponibilidad y restricciones relevantes. No copiar password_hash, contraseña, tokens o secretos de sesión. |
| Cadena o cadenas que fundamentaron la decisión | Pares explícitos de id de version_usuarios_rol y version_permisos_rol efectivamente usados, con sujetos, mismo Rol, Permiso/capacidad, ámbitos y vigencia compatibles con el objetivo. No unión de fragmentos incompatibles. |
| Definiciones y significado | Referencias recuperables de Rol/Permiso/Tipo y condiciones consideradas, incluidas disponibilidad/reserva pertinentes; no reconstruirlas desde nombres actuales. |
| Resultado y fundamento | Decisión autorizada/no autorizada/no verificable según lo comprobado, límites e impedimentos pertinentes. Una cadena vacía no fundamenta éxito si esa capacidad exige concesión. |
| Disponibilidad funcional y revalidación | Configuración pertinente/ámbito habilitado cuando corresponda y resultado de revalidación antes de conservar si cambiaron las condiciones; autorización no activa funcionalidades false. |

En el contenido, version_usuarios_rol y version_permisos_rol son referencias tipadas a las dos tablas nuevas, no campos libres. Deben existir y corresponder a los estados/condiciones realmente comprobados. Su localización dentro del contenido no se cuenta como FK SQL nueva: formato y validadores deben garantizar referencias y completitud. Guardar una lista de ids sin esa interpretación y correspondencia no acredita autorización.

Para operaciones que mantienen su propio actor funcional se conserva el rol de interacción real: Gestor en CU-009 y Usuario/facultades efectivas en CU-008. El soporte explica la decisión de acceso y no transforma Usuario en Persona o Gestor universal. La prohibición o imposibilidad de verificar no produce un registro de éxito o una entidad ficticia para alojarlo. El tratamiento de actuaciones impedidas conserva el recorrido responsable y los efectos ya conocidos.

### 7.22. Garantías y límites de la historia de seguridad

La captura sólo se considera publicable cuando estado actual, versiones, contexto, Fechas y resultado de la actuación necesaria quedan coherentes y verificables. La lectura de autorización debe identificar versiones concretas y un contexto consistente, revalidando al conservar cuando corresponda; no usar una combinación que nunca fue aplicable. No se identifica la versión usada por MAX, timestamp cercano o última fila activa.

Reintentos, concurrencia y pérdida de respuesta exigen resolver resultado/identidad y no duplicar episodios, bifurcar secuencias o anunciar reversión completa supuesta. La publicación indivisible/equivalente, protección de inmutabilidad, índices, validadores y pruebas de recuperación/concurrencia quedan pendientes de realización. Una versión inicial obtenida del estado actual no otorga facultades retrospectivas ni completa periodos anteriores sin evidencia.

Auditoria es complementaria y su consulta conserva su responsabilidad; deshabilitar su generación opcional no elimina la historia funcional de asignaciones ni acredita que se auditó el intervalo. Conocer un id de versión o contenido no concede acceso histórico. Las políticas de acceso y conservación de estos soportes deben respetar las capacidades y contexto correspondientes, sin revelar cuentas o ámbitos protegidos por comprobar su existencia.

Estas tablas y perfiles no ejecutan credenciales, concesiones, políticas de seguridad, provisión inicial o una autorización. Las dependencias técnicas y funcionales deben completarse/probarse antes de declarar el recorrido ejecutable. La recuperación de evidencia pasada tampoco concede hoy la facultad capturada: para una actuación nueva se comprueban de nuevo las condiciones aplicables.

### 7.23. Propiedad, suficiencia y modificación de contactos

Los medios pertenecen a un único elemento existente admitido. Entidad_type/id se fijan al alta; no se reatribuyen a otro propietario para reinterpretar usos anteriores. La modificación autorizada conserva identidad del medio conforme al recorrido responsable, sin aplicar a sus valores la inmutabilidad propia del valor de Fecha. Antes de modificar deben existir versiones/instantáneas suficientes de valores, Tipo, disponibilidad y contexto usados; un destino histórico no se recupera de la fila actual, updated_at o Auditoria aislada.

Direccion admite componentes opcionales individualmente, pero exige contenido sustantivo en via o referencia_localizacion y los demás datos que su uso necesite. Observaciones o sólo país/provincia no constituyen localización suficiente. Una dirección postal puede exigir un conjunto que otra ubicación funcional no utiliza; no esquema nacional o NOT NULL universal por cada componente. Numero y codigo_postal son texto, conservando ceros/letras cuando proceda.

Email.email y Telefono.numero son obligatorios y no blancos. Validar formato con política técnica y contexto admitidos sin afirmar titularidad, recepción, verificación o consentimiento. No convertir indiscriminadamente todo correo a minúsculas ni eliminar prefijos, ceros/extensión. La pertenencia de un medio a Persona, ser principal/profesional según Tipo o estar activo no prueba selección para una comunicación concreta.

No se añaden es_principal, verificado o permite_notificaciones universales. Preferencias y condiciones del proceso determinan elección/admisibilidad; las capacidades del Usuario y habilitación por Empresa siguen siendo necesarias. CU-058 conserva Gestor para registro; CU-082 permite Usuario con autorización efectiva para modificación, sin ampliar permisos por ser Alumno/Instructor o propietario. La consulta de Auditoria mantiene su responsable específico.

La ayuda postal española de DC-025 §13.6 conserva su alcance de propuesta editable: país conocido, código textual de cinco cifras, formato antes de consulta exacta, correspondencia suficiente o elección ante varias localidades, sin sobrescribir edición manual/respuesta vigente con otra obsoleta. Indisponibilidad del servicio o ausencia de coincidencias no equivalen a inexistencia. No se incorpora proveedor, integración, verificación remota universal o nuevas columnas de geocodificación por este diseño de datos; fuente/alcance de la comprobación se conservan cuando resulte exigible en la actuación.

### 7.24. PersonaContacto, funciones y selección de medios

PersonaContacto representa una Persona en un contexto de Empresa o Centro, no otro dato de teléfono/email o un Rol de seguridad. No implica relación laboral, representación legal, cargo global o autorización de comunicación. Puede coincidir con la Persona responsable, sin sustituir esa relación o deducirla de sus funciones. Las colecciones personas_contacto de Empresa/Centro son consultas derivadas del vínculo, sin asociaciones rígidas adicionales o columnas de listas.

El vínculo no contiene medios propios, copia de los personales o una referencia preferente añadida por defecto. Consultar los medios de su Persona bajo disponibilidad, condiciones, preferencias y permisos pertinentes. Si una futura actuación necesita un subconjunto persistente, debe definirlo y comprobar que los medios pertenecen a esa Persona, sin crear segundo propietario. Los medios generales de Empresa/Centro siguen independientes.

Cambiar funciones mediante actuación autorizada no cambia el vínculo cuando los extremos son los mismos ni afecta a los de otros vínculos. Se conserva lo utilizado en actuaciones/comunicaciones y las condiciones pertinentes; no exigir fechas de inicio/fin laborales por rutina. Los destinos efectivamente usados deben permanecer interpretables aunque cambie PersonaContacto o un medio, sin deducir duración laboral de un timestamp.

### 7.25. Enlace, localización y soporte histórico

Enlace clasifica una localización funcional de recurso, con un único elemento asociado y fundamento suficiente. El par polimórfico es decisión lógica de persistencia de la semántica heterogénea ya prevista; no nuevos atributos UML o superclase Enlazable. Validar modalidad, contexto, propietario y acceso antes de utilizar la localización. Una cadena localizacion no es necesariamente web, una ruta SQL, permiso o prueba de recurso accesible.

Conservar Enlace no conserva automáticamente los bytes del recurso. Los contenidos/versiones necesarios para interpretar una actuación se mantienen mediante el soporte responsable de §§4.21–4.23 u otro mecanismo admitido; no se da por satisfecho el histórico por una URL actual mutable. Enlace tampoco es una identidad de Documento o una acreditación de validez/autenticidad.

Los documentos externos no se modifican desde este mecanismo. Un cambio del recurso con la misma localización no obliga por sí solo a editar el Enlace, copiar todo el recurso o crear otra actuación. Cuando el episodio utiliza una fuente, debe mantener la evidencia/versión suficiente realmente empleada conforme a su contrato, sin reescribir usos anteriores. Cambiar la localización o disponibilidad no altera automáticamente el significado documental conservado.

### 7.26. Historia, conservación y límites de contacto

Los medios actuales conservan sus campos comunes y pueden modificarse bajo su proceso. Sus versiones auxiliares y el conjunto histórico de funciones se definen en §§4.39–4.43; el contexto/destino utilizado se delimita en §§7.27–7.30. Falta realizar sus garantías y las de los consumidores, cuya vinculación lógica acotada se define en §§7.31–7.34. No se presume que los contenidos genéricos sustituyan las instantáneas tipadas de medios exigidas por DC-025 §13.4. Debe preservarse el resultado real ante concurrencia, revalidación, retirada de autorización o conservación incierta, sin éxito íntegro/histórico completo supuestos.

Desactivar un medio o vínculo no informa deleted_at, no elimina Persona/Empresa/Centro y no borra comunicaciones o usos previos. El acceso histórico conserva permisos y límites de conservación; no se declara retención ilimitada. La tabla de funciones actual no reconstruye por sí sola sus conjuntos anteriores. No se construye una Notificacion por registrar contactos, ni se activa envío/canal, OTP o integración por el hecho de disponer de teléfono/email.

No se han creado medios, vínculos, Enlaces o funciones reales, ni tablas/índices/validadores ejecutados. Falta realizar discriminadores/selección, normalización/equivalencia, publicación/recuperación de históricos, vinculación/consulta de destinos por sus consumidores, permisos, ayuda postal y mecanismos físicos pertinentes antes de su operación. El alcance no se amplía a todos los propietarios externos o Documentos por completar estas seis tablas.

### 7.27. Publicación del histórico tipado de contacto

Versiones_direcciones, versiones_emails y versiones_telefonos conservan la instantánea completa de datos, propietario, Tipo principal, Tipo de vía cuando proceda, observaciones y disponibilidad/baja lógica. Versiones_personas_contacto conserva extremos, contexto y datos del vínculo, junto con funciones_version_persona_contacto para su conjunto completo. Son auxiliares de persistencia, no clases de dominio o nuevas Personas/medios por modificación. No sustituyen historial documental o prueba de entrega.

Cada captura publicada es inmutable. Excepción individualizada de NOM-003 §16.11: las cuatro versiones usan registrado_at y no activo/updated_at/deleted_at propios porque su vida es la de la evidencia conservada; activo_registro y deleted_at_registro son datos capturados, no controles de edición. Funciones_version_persona_contacto es componente inmutable de la versión, con PK de par y sin id/activo/timestamps independientes. Sus cambios corresponden a otra versión íntegra del vínculo. La excepción no fija retención ilimitada ni un borrado permitido; acceso y disposición siguen su contrato responsable.

Al constituir un registro nuevo se conserva su estado inicial conocido. Antes de la primera modificación de un registro preexistente sin versiones se captura una base conocida y sus límites, mediante actuación distinta del cambio, seguida por la versión del resultado autorizado. No se atribuyen valores actuales a fechas anteriores ni se inventan autor original, verificación, fechas de vigencia o versiones omitidas. Una base inicial no acredita cómo estuvo el contacto en el pasado; si no se puede comprobar la base o el resultado, comunicar el límite real sin éxito íntegro supuesto.

Las modificaciones de valores, clasificación, observaciones/disponibilidad pertinentes o funciones publican la nueva captura conjuntamente con el estado actual. La publicación debe comprobar la versión esperada del registro y las dependencias relevantes antes de aplicar; si hay cambio incompatible, pérdida de autorización o resultado incierto no se reutiliza la confirmación anterior ni se repite automáticamente la escritura. La conservación conjunta y recuperación verificable son requisitos pendientes de realización física, no rollback o atomicidad acreditados por describirlos.

Los extremos fijos de propietario y Persona no se reasignan entre versiones. Otro propietario/Persona exige el registro correspondiente por su recorrido. Una reclasificación no reescribe la semántica histórica del Tipo: además del id, el contenido contextual conserva la interpretación necesaria. La captura del vínculo no copia los medios de Persona ni convierte una función en facultad para comunicar.

### 7.28. Contrato contacto.contexto_version

Perfil lógico de contenido conservado, revisión de contrato 1; no versión documental consolidada. Se almacena mediante contenidos_conservados, con reglas de recuperación/integridad de §§7.9–7.11. El formato físico y validador no se seleccionan aquí. Debe identificar inequívocamente el mecanismo, registro, ordinal y referencia de actuación coincidentes con la versión, y el uso de captura inicial, base conocida o resultado de modificación. No sustituye las columnas tipadas con una copia libre indistinta.

| Contenido mínimo | Condición y significado |
|---|---|
| Actuación y procedencia | Origen/fundamento, actor Usuario real cuando exista y autoridad/procedimiento comprobado; referencia de evidencia cuando sea exigible, sin cuentas ficticias o secretos. |
| Interpretación de clasificación | Tipo principal, vía o funciones según mecanismo: identidad, significado/ámbito y disponibilidad relevantes en el episodio; no recuperar nombres o jerarquía exclusivamente actuales. |
| Condiciones de dato | Política de comparación/normalización/suficiencia realmente aplicada y referencias/versiones utilizadas cuando sean necesarias; valor original tipado conservado sin perder prefijos, ceros o extensión. |
| Contexto temporal | Hechos funcionales conocidos, significado, precisión, fuente y límites cuando importen. Puede referenciar una Fecha real ya admitida por su propietario o conservar contenido temporal suficiente; no crea Fecha de PersonaContacto o medio por analogía, periodos laborales ni fechas de efectividad desde registrado_at. |
| Condiciones de uso y conservación | Límites conocidos, incidencias pertinentes y autorización comprobada en el alcance necesario. Estar activo no demuestra consentimiento, preferencia o entrega. |
| Ayuda postal, si se utilizó y resulta exigible | Fuente y alcance de comprobación, momento conocido, propuestas pertinentes y elección/edición; distinguir coincidencia, ausencia, indisponibilidad o dato manual sin simular verificación. No enviar ni conservar información innecesaria. |
| Cobertura inicial o parcial | Declarar desde qué captura existe evidencia, lagunas conocidas y procedencia de la base. Nunca completar lo desconocido con la fila actual. |

Configuracion utilizada se identifica con sus revisiones exactas y resultado aplicable cuando sea relevante, sin extender por analogía aplicaciones_configuracion/conjuntos_condiciones a los medios. No copiar todos los valores de Empresa o una autorización genérica por conocer un Rol. La historia funcional sigue siendo exigible si Auditoria está deshabilitada, con acceso conforme a las facultades de la consulta funcional y sin ampliar la consulta de Auditoria.

### 7.29. Contrato contacto.destino_utilizado

Perfil de contenido conservado, revisión de contrato 1, para el destino realmente utilizado en una actuación identificada. Una selección propuesta, envío intentado y entrega confirmada son hechos distintos. Esta captura no afirma por sí sola que se haya producido ninguno de ellos: el recorrido consumidor conserva su hecho, estado/evidencia y las referencias correspondientes. No nueva clase Destinatario universal ni tabla de envíos introducida en este bloque.

| Dato conservado | Regla |
|---|---|
| Episodio y finalidad | Identidad funcional del documento/comunicación/actuación y uso concreto del destino; referencia estable que permita distinguir intentos/episodios sin inventar un registro consumidor. |
| Valor utilizado | Dirección postal completa pertinente o email, o número y extensión realmente empleados, con formato/transformación aplicada cuando exista y contexto territorial necesario. No reconstrucción posterior desde el medio actual. |
| Procedencia del medio | Para medio del sistema: mecanismo explícito y exactamente una referencia tipada version_direccion_id, version_email_id o version_telefono_id, resuelta contra su tabla; la captura debe pertenecer al medio/propietario elegido y al episodio comprobado. Para destino externo aportado por un recorrido que lo admita: valor y procedencia explícitos, sin crear un medio, versión o id ficticio. |
| Correspondencia del valor | Comprobar valor de la versión y valor utilizado. Si hubo formato/selección/transformación autorizada, conservar regla y resultado; no sustituir silenciosamente por el contacto vigente al consultar. |
| Vínculo organizativo, cuando intervino | Referencia a la versión de PersonaContacto realmente utilizada, Persona/organización coincidentes y funciones relevantes presentes en su conjunto. Si se usó un medio personal, su propietario es esa Persona. Para medios generales de Empresa/Centro sin vínculo, no inventarlo. |
| Condiciones y límites | Selección, preferencia/regla, canal, autorización y configuración efectivamente aplicadas cuando sean pertinentes, con referencias recuperables; no deducidas de Tipo o activo. Capturar sólo lo necesario y proteger acceso. |

Estas referencias son campos tipados del contrato de contenido y no nuevas columnas de las tablas consumidoras ni FK SQL convencionales. En el recorrido inicial, cuando una actuación Acta/AlumnoActa conserve este uso, el contenido se incorpora con clave admitida por su contrato en componentes_condiciones. Otros consumidores —Documento/Notificacion/NotificacionDestinatario— deberán cerrar su referencia al soporte y a su episodio antes de operar; no se declaran incorporados a conjuntos_condiciones o realizados por este contrato. La vinculación acotada de NotificacionDestinatario y de evidencia documental del recorrido inicial se concreta en §§7.31–7.34. No completa el resto de su historial operativo. La revisión 1 de los contratos mínimos no admite una clave nueva de destino; §7.33 define la ampliación opcional revisión 2 dentro de evidencia_antecedente, sin componentes libres.

Una comunicación con varios destinos o intentos conserva la correspondencia de cada hecho con su captura, sin inventar una versión por destinatario si no cambió el medio ni combinar intentos como un único resultado. Un cambio, baja o reclasificación posterior del medio/vínculo no altera el contenido utilizado. Una captura de destino externo no prueba existencia de Persona, titularidad, validez documental, recepción o consentimiento.

### 7.30. Recuperación y límites del histórico de contacto

Para un hecho anterior se recupera la versión/captura indicada por ese hecho, sus funciones y contexto conservados; no la última fila por id, updated_at o el contacto actualmente activo. Si falta la referencia, soporte, correspondencia o cobertura temporal, comunicar información conocida y límites; no afirmar qué destino se utilizó basándose sólo en que sus valores coincidan hoy.

Las versiones pueden guardar estados que hoy no serían admisibles por retirada de un Tipo o cambio de política. Se conserva su interpretación histórica sin convertir esa captura en medio elegible para una nueva actuación. Reutilizar un destino anterior exige selección y autorización actuales del recorrido; conocer la referencia histórica no concede acceso o permiso de comunicar.

No se diseñan aquí versiones de Enlace ni mecanismos de conservación de Documento, medios de otros propietarios o el envío efectivo. La URL actual no conserva bytes de recurso ni sustituye contenidos_conservados. No se han creado versiones reales, migrado registros, ejecutado un validador/consulta o verificado persistencia MySQL. Son contratos y diccionarios lógicos, sujetos a las garantías de publicación/recuperación y pruebas futuras.

### 7.31. Vinculación de destinos de NotificacionDestinatario

Se concreta una vinculación lógica acotada al subconjunto de destinos utilizados, desde DC-026 §§13.4/13.9. No se implementa por ella todo el historial de comunicaciones ni se incorporan las tablas de Notificacion/NotificacionDestinatario al diccionario de este bloque. Sus identidades reales y pertenencia deberán resolverse bajo el contrato consumidor antes de operaciones dependientes. El medio elegido, el destinatario funcional, su materialización y la captura de destino son identidades distintas.

| Campo existente del consumidor | Vinculación y límite |
|---|---|
| NotificacionDestinatario.referencia_historico | Cuando se conserve este subconjunto, referencia del espacio contenido a un soporte comunicaciones.indice_destinos de la misma materialización individual y Notificacion. No cadena libre o id de contacto actual. Si ya existe un histórico con otro contrato, no sustituirlo por este índice perdiendo otros hechos; cerrar su composición compatible antes de actualizarlo. |
| referencia_medio_contacto | Conserva referencia verificable al medio seleccionado y su propietario según el consumidor. No es la referencia al índice ni demuestra el valor utilizado; la versión exacta queda en la captura contacto.destino_utilizado. Un destino externo admitido no exige fabricar este medio. |
| destino_previsto | Valor previsto en su episodio, si se conoce y es pertinente; no se copia como utilizado al generar/materializar la Notificacion. |
| destino_utilizado | Valor del uso individual vigente identificado por su contexto y Fechas, coherente con su captura histórica. No puede sobrescribir un uso anterior sin conservarlo, ni elegir automáticamente el último índice/id como hecho vigente. |
| numero_intentos, canal efectivo, resultado, lectura y confirmación | Conservan el significado de DC-026. El índice de destinos no cuenta intentos ni acredita envío, recepción, lectura o confirmación. La existencia de varios usos no obliga a que haya varios intentos, ni una entrada significa un intento nuevo. |

No se cambia la multiplicidad conceptual 0..1 de referencia_historico o destino_utilizado: las exigencias son condicionales al hecho y a su conservación, no campos obligatorios al generar un borrador. La clasificación/Estado individual mantienen sus propios contratos; ninguno se infiere del perfil de contenido.

**Perfil comunicaciones.indice_destinos, revisión de contrato 1.** Contenido inmutable en contenidos_conservados. Define los siguientes campos lógicos, no una nueva tabla, atributo UML, columna JSON o formato físico decidido:

| Campo lógico | Tipo/presencia | Correspondencia |
|---|---|---|
| contrato y revision_contrato | Texto y entero obligatorios | comunicaciones.indice_destinos y 1; valores de control de formato, no hojas Tipo. |
| notificacion y destinatario_materializado | Referencias de dominio tipadas obligatorias | Identidad real de Notificacion y NotificacionDestinatario; el segundo pertenece a la primera. No sustituirlos por Persona/email o texto de nombre. |
| numero_publicacion | Entero positivo obligatorio | Secuencia de conservación del índice para esa materialización; no número de intentos o fecha funcional. |
| indice_anterior | Referencia de contenido condicional | Ausente en primera publicación; cada posterior identifica la inmediatamente anterior de la misma materialización y ordinal anterior. |
| referencia_actuacion | Texto obligatorio | Episodio estable de publicación, con resultado comprobable y tratamiento de reintentos. |
| usos | Colección de pares referencia_uso/referencia_contenido | Cada referencia_contenido resuelve comunicaciones.uso_destino, con referencia_uso y destinatario coincidentes. Un uso aparece una sola vez. Conjunto íntegro de usos conocidos dentro de la cobertura declarada. |
| cobertura y limites | Descripción estructurada obligatoria | Identifica el alcance conocido de destinos y lagunas; distingue cobertura suficiente para ese subconjunto de histórico total de intentos/contenido/resultados. Vacío sólo si se conoce ausencia de usos en el alcance, no si falta información. |
| fundamento y procedencia | Texto y referencias recuperables obligatorias según el hecho | Origen de publicación y soporte de cobertura; no completar hechos desconocidos desde valores actuales. |

Una publicación posterior conserva todos los usos ya publicados con sus mismas referencias/soportes y añade los nuevos conocidos; no retira ni reescribe entradas para cambiar el pasado. No bifurcar publicaciones, saltar ordinales o reusar referencia_actuacion para una propuesta incompatible. Una corrección agrega otro uso/constancia con antecedente explícito y fundamento; no borra el anterior ni se presenta como otro envío. La primera captura de una materialización preexistente declara lo que se puede recuperar y sus límites, sin fabricar un histórico completo.

El índice no es un catálogo de envíos y sólo cubre destinos usados. La parte del histórico de DC-026 relativa a intentos, eventos posteriores, estados/resultados y su evidencia requiere su representación responsable antes de operar; este perfil no permite ejecutar comunicaciones con conservación insuficiente. No interpretar ausencia de usos como numero_intentos=0 o lectura_confirmada=false.

### 7.32. Perfil comunicaciones.uso_destino

Contrato de contenido, revisión 1, para vincular un uso individual conocido con contacto.destino_utilizado. Se conserva mediante contenidos_conservados; la referencia a este soporte es la de usos[].referencia_contenido del índice. Todos los campos son tipados por este contrato; no se admiten propiedades ejecutables libres o secretos.

| Campo lógico | Presencia | Regla |
|---|---|---|
| contrato y revision_contrato | Obligatoria | comunicaciones.uso_destino y 1. |
| referencia_uso | Obligatoria | Identidad estable del uso/constancia dentro de la materialización; distinta de la referencia de publicación del índice. Un reintento de conservación no crea un uso o intento de comunicación nuevo. |
| notificacion y destinatario_materializado | Obligatoria | Referencias tipadas reales, coincidentes con el índice y con el episodio de la captura. |
| referencia_hecho y naturaleza_hecho | Obligatorias | Identifican el hecho realmente conocido y su alcance de uso del destino, según el recorrido consumidor. No se acepta una mera previsión como uso efectuado ni se inventa un intento para completar la referencia. |
| referencia_intento | Condicional | Si el uso corresponde a un intento identificado por su historial responsable, referencia estable a ese intento. Ausencia no implica cero; no se inventa una clase Intento o se usa numero_intentos como identidad. |
| captura_destino | Obligatoria | Referencia del espacio contenido a contacto.destino_utilizado §7.29; episodio/uso/destinatario/valor deben corresponder al hecho conservado. |
| canal_utilizado | Condicional al hecho | Identidad Tipo, significado y condiciones conservados del canal realmente aplicable; no canal sugerido/previsto copiado como efectivo. |
| contenido_utilizado | Condicional al alcance exigible | Referencia recuperable al contenido materializado realmente usado, común o individual, con procedencia y límites. No reconstruirlo desde plantilla/variables actuales. No se exige clonar el recurso si su soporte ya es suficiente. |
| temporalidad y evidencias | Las necesarias para el hecho | Referencias a Fechas reales admitidas y/o soporte temporal suficiente, con significado, precisión, episodio y fuente; evidencia pertinente del uso, sin convertir registrado_at en envío o forzar Fecha ficticia. |
| condiciones_seleccion y limites | Obligatorias en su alcance | Fundamento conocido, configuración/preferencias/autoridad realmente utilizadas cuando influyan, procedencia recuperable y límites. Sólo referencias/versiones pertinentes; no extensión de aplicaciones_configuracion o conjuntos_condiciones a Notificacion por analogía. |
| antecedente_corregido y fundamento_correccion | Condicionales conjuntamente | Otra constancia del mismo destinatario cuando ésta corrige conocimiento anterior; sin ciclos ni sustitución silenciosa de la evidencia previa. No toda corrección significa nuevo intento. |

Los valores de contexto_seleccion/referencia_configuracion/referencia_preferencias actuales del consumidor no bastan para la historia. Se conserva lo utilizado mediante este contenido y sus soportes exactos. Si intervino PersonaContacto, la captura de §7.29 debe señalar su versión y medio personal compatibles. No se fuerza una Persona o Usuario como destinatario de toda comunicación; los otros destinatarios funcionales admitidos conservan su resolución propia.

El episodio, el uso y el intento no son equivalentes. Varias constancias pueden aportar conocimiento del mismo hecho/intento sin multiplicar pagos, notificaciones, destinatarios o intentos. Cuando no puede comprobarse si se realizó una comunicación, la conservación expresa esa incertidumbre por su historial responsable; no se transforma en un uso efectivo inventado o en un reenvío automático.

### 7.33. Destino utilizado en evidencia documental del recorrido inicial

Documento conserva su identidad funcional y puede participar en distintos contextos. La dirección que aparece en un soporte o la que utilizó una actuación se conserva en ese uso, no como un nuevo medio maestro de Documento. No se añade referencia_historico, Direccion/Email/Telefono, versión propia o campo de destino al perfil UML de DC-028. No se modifica el contenido de un Documento externo ni se exige detectar su cambio con la misma URL.

Para los tres usos mínimos de §§7.12–7.15 se admite una **revisión 2 opcional del contrato del conjunto**, únicamente al necesitar conservar una captura de destino realmente utilizada y pertinente en evidencia_antecedente. La revisión 1 conserva su significado, validez documental y posibilidad de lectura: no se reescriben sus conjuntos, no se inventan capturas anteriores y no se declara que cualquier actuación deba adoptar revisión 2. El contenido_regla_id debe señalar la revisión efectivamente utilizada; su aceptación debe distinguir ambas revisiones y rechazar un campo nuevo en contenido declarado revisión 1.

| Parte del contrato revisión 2 | Precisión respecto de revisión 1 |
|---|---|
| Uso de conjunto | Se conservan acta.contexto_inicial, acta.preparacion y alumno_acta.incorporacion_ordinaria con las responsabilidades/exigencias previas. La revisión no crea una notificación, entrega documental o actuación adicional. |
| Matriz de §7.13 | Mismos componentes y multiplicidades; no nuevo uso_componente destino_utilizado. La captura se vincula a la evidencia/antecedente realmente usado dentro de su componente existente. |
| evidencia_antecedente de §7.14 | Añade destinos_utilizados, colección opcional de referencias del espacio contenido a contacto.destino_utilizado. Cada entrada corresponde al mismo uso documental/episodio; sin duplicados del mismo uso. La ausencia significa que el contrato no invoca una captura de destino para esa evidencia, nunca que se haya probado ausencia de envío. |
| Campos del resto de contenidos | Se mantienen sin cambios. No permitir extensiones arbitrarias en decision_resultado, configuración o temporalidad por incorporar esta colección. |
| Obligación condicional | Si el hecho invoca un destino utilizado y su recuperación es necesaria para interpretar la evidencia, la captura y su correspondencia son exigibles antes de comunicar resultado suficiente. Si no hay ese uso, no se crea un componente, Documento, contacto o comunicación para rellenar la colección. |

Cada captura debe identificar el Documento real cuando intervenga, el soporte/edición o contenido realmente utilizado cuando sea necesario, el elemento/actuación y la función del destino. El propietario del medio puede ser Persona, Empresa o Centro según la admisión actual; no se reasigna a Documento. Si se conserva un dato que figura en el soporte, la naturaleza del hecho debe expresarlo sin afirmar que se utilizó para enviar o entregar. Si sólo se planificó un destino, no es una captura contacto.destino_utilizado de hecho efectivo.

Comprobar el vínculo de Documento con el contexto bajo el mecanismo documental responsable antes de aceptarlo; el contenido de condiciones no crea esa relación heterogénea por ser texto. Conservar una evidencia documental puede fundamentar una condición, pero no genera Acreditacion, Reconocimiento, resultado académico, cobro o recepción implícitos. Una comunicación posterior de otra actuación necesita su propio episodio; no se introduce retrospectivamente en la captura de incorporación/preparación ya publicada.

### 7.34. Publicación, coherencia y límites de los consumidores

La publicación del uso, captura de destino, soportes exigibles e índice/conjunto correspondiente debe conservarse coherentemente con el hecho y el estado vigente del consumidor. Se comprueba su referencia y versión esperadas, materialización/Notificacion o elemento/Empresa correctos, identidad de medio/propietario y PersonaContacto cuando proceda, cobertura y autorización aplicables. No basta que todas las referencias existan por separado. El usuario debe poder recuperar el resultado exacto de su petición sin duplicar hechos ante una respuesta perdida.

Actualizar referencia_historico al nuevo índice no permite editar el anterior ni sobrescribir un histórico de otro contrato. Las escrituras concurrentes deben revalidar su base y el estado real, sin perder publicaciones o mezclar destinos/contenido de episodios distintos. La estrategia transaccional/equivalente, serialización, límites de tamaño/recuperación, índices de consulta y validadores siguen pendientes; una lista de referencias no garantiza por sí sola estas propiedades.

La resolución de referencias de contenido conserva §7.9: espacio y token estables, perfil/revisión comprobados, existencia y autorización. Las referencias de Notificacion/NotificacionDestinatario/Documento de estos contratos son referencias de dominio tipadas con resolución responsable; no FK SQL implementadas ni nuevos propietarios de conjuntos_condiciones. No se aceptan clases/tablas arbitrarias o se prueban ids en varios conceptos hasta hallar coincidencia. El cierre lógico de esta vinculación no completa sus diccionarios operativos, identidad/equivalencia o ciclo de comunicación/documental.

Ante soporte inaccesible, cobertura insuficiente, conflicto o resultado incierto se comunica el límite conocido; no se reconstruye desde el contacto actual, un enlace externo o Auditoria. Los datos y evidencias conservados mantienen permisos y límites de conservación, sin acceso por poseer el token. Configuracion puede deshabilitar comunicaciones opcionales, sin borrar hechos previos ni eliminar su historia exigible; tampoco habilita permisos o facultades por sí sola.

Este bloque no ejecuta envíos, servicios postales o integraciones, ni crea contenido real, claves/validadores, tablas MySQL o pruebas de persistencia. El contrato acotado de destinos no autoriza a operar mientras la conservación del resto de hechos del consumidor sea insuficiente. Puede avanzarse en la ingeniería del núcleo ya descrito sin incorporar preventivamente todos los módulos opcionales.

## 8. Aceptación y bloqueos de realización

| Caso de aceptación | Resultado exigido |
|---|---|
| Persona sin condición de Alumno | Puede conservarse sin crear extensión académica o Usuario ficticios. |
| Constitución de Alumno de una Persona existente | Mismo id por PK/FK, sin otra identidad personal o persona_id duplicado. |
| Misma Persona con Alumno e Instructor | Cada condición conserva su fila y disponibilidad; no copia datos personales por papel. |
| Dos Empresas o ejercicios con igual referencia de Acta | No colisión de la clave por ese solo texto fuera de su ámbito. |
| Referencia de Acta ya usada por otra identidad en el mismo ámbito | No liberarla por desactivar o eliminar lógicamente el antecedente. |
| Repetición de incorporación o diferencia sólo de código/Estado | Comprobar participación funcional existente y no duplicarla por esas diferencias. |
| Traslado | Conservar id y pertenencia del origen; no reasignar su acta_id o alumno_id para representar destino. |
| Código opcional ausente o inválido | Distinguir ausencia admitida de dato inválido; no valor de relleno. |
| Tipo existente pero incompatible con el rol | No aceptarlo por superar una FK a tipos.id. |
| Cambio de condiciones o normas actuales | Recuperar contexto utilizado; no reconstruirlo sólo desde los padres actuales. |
| Varias Fechas del mismo Tipo con contextos legítimos | No rechazarlas con una UK universal no justificada. |
| Escrituras concurrentes o pérdida de respuesta | Mantener identidad/coherencia y comprobar resultado; no reintento ciego o éxito ficticio. |
| Consolidación de preparación sin Centro principal válido | No declarar el Acta preparada por existir preparacion_consolidada=true; debe satisfacerse la participación ActaCentro exigible conforme a su contrato. |
| Centro externo sin Empresa | Conservar empresa_id ausente y permitir su participación si las condiciones lo admiten, sin Empresa ficticia. |
| Responsables de Empresa y Centro distintos o ausentes | Admitir referencias opcionales independientes, sin crear Usuario o conceder permiso. |
| Empresa sin Configuracion asignada | No aceptar la fila válida por suplir ausencia con un número supuesto; resolver una Configuracion real y admisible. |
| Un Centro con dos funciones en la misma Acta | Mantener participaciones con identidad propia cuando sean funcionalmente distintas; no rechazarlas por una UK del par. |
| Dos altas concurrentes de principal | No conservar como válido un contexto con dos principales; comprobar el resultado de ambas actuaciones. |
| Retirada o sustitución del principal | Mantener el principal exigible y el antecedente recuperable; no usar activo como prueba suficiente de vigencia o borrar la relación anterior. |
| Cambio de adscripción o Configuracion posterior | Interpretar el hecho anterior por su contexto conservado, no sólo por los valores actuales. |
| Códigos de Empresa/Centro repetidos tras baja lógica | No reutilizarlos para otra identidad dentro del Sistema por la baja del antecedente. |

| Tipo raíz y profundidad abierta | Admitir padre ausente y múltiples raíces sin niveles de relleno o profundidad fijada por código. |
| Autopadre, ciclo largo o reparentados concurrentes | Rechazar un resultado cíclico; no dar por suficiente FK o check local. |
| Orden coincidente y nombres repetidos entre ramas | Admitir empate con desempate por id y nombres contextuales, sin permitir duplicar la misma opción en su ámbito. |
| Recodificación de un Tipo utilizado | Mantener id, correspondencia e histórico; no reutilizar el código anterior para otro significado por desaparecer de la fila actual. |
| Hoja activa o agrupador vacío | No ofrecerlos como valor por esa sola condición; resolver uso, función, anclaje y reglas efectivas. |
| Título/licencia y nivel descriptivo | Conservar naturaleza obligatoria y nivel opcional; no deducir requisitos, atribuciones u obtención individual del nivel o una hoja. |
| Misma disposición con otra URL o redacción | No crear otra identidad sólo por URL ni sustituir silenciosamente el soporte utilizado anteriormente. |
| Normativa relacionada o activa | No afirmar aplicabilidad al Acta sin fuente, ámbito, versión y condiciones suficientes. |
| Modificación de titulos_normativas | Mantener un par actual por pertenencia y recuperar la composición anterior mediante su mecanismo histórico responsable. |

| Perfil general con codigo textual 1 e id distinto de 1 | Resolver la general por identidad funcional, sin fijar su PK a 1. |
| Dos fichas para la misma pareja perfil–parámetro | Rechazar duplicación, incluidos antecedentes inactivos o eliminados lógicamente; no nueva identidad para cada revisión. |
| Valor booleano false o numérico cero válido | Considerar contenido presente y propio; no heredar true u otro número desde general. |
| Ficha sin contenido o con varias representaciones | Rechazar como inválida; no tratarla como ausencia admisible o herencia. |
| Representación incompatible con tipo_valor | Rechazar aunque una columna o FK sea estructuralmente válida. |
| Particularización prohibida o valor propio inválido | Comunicar impedimento; no ignorar para aplicar la general silenciosamente. |
| Ausencia/retirada específica autorizada | Resolver general cuando proceda, conservando origen y antecedente sin copiarla como ficha específica. |
| Ámbito opcional deshabilitado | No exigir datos exclusivos en operaciones ajenas; mantener integridad y obligaciones independientes, sin otra migración por Empresa. |
| Perfil compartido, habilitación y permisos | Identificar alcance del cambio; true no concede permisos y permisos no activan un ámbito false. |
| Cambio de política de cálculo durante/después de una actuación | Mantener revisión coherente y contenido aplicado recuperable; no recalcular ni reescribir historia automáticamente. |
| Retirada de auditabilidad ya efectiva | Mantener valor efectivo previo hasta transición autorizada completa; preservar Auditoria anterior e histórico funcional. |

| Primera revisión conservada de un perfil existente | Capturar estado comprobado como referencia inicial y declarar límite anterior; no fabricar revisiones retrospectivas. |
| Revisión de perfil sin valores propios | Admitir conjunto vacío completo si es real; no confundirlo con una conservación parcial fallida. |
| Valor específico retirado | Capturar contenido y retirada con la misma identidad de ficha; no reactivarlo al reconstruir ese estado ni borrarlo del antecedente. |
| Cambio posterior de definición de parámetro | Interpretar componente anterior con su revision_parametro_id y contrato recuperable, no con la definición actual. |
| Componente vinculado a ficha de otro perfil o parámetro | Rechazar aunque sus FK individuales existan; comprobar correspondencia completa. |
| Dos cambios concurrentes con mismo predecesor | No publicar dos sucesoras o un ordinal duplicado; conservar secuencia coherente y comprobar resultados. |
| Captura incompleta o respuesta de publicación incierta | No exponer cabecera incompleta o éxito supuesto; delimitar conservación comprobada y resolver resultado sin duplicar a ciegas. |
| Intento de editar/borrar revisión publicada | Mantenerla inmutable; una rectificación posterior conserva otro episodio con fundamento. |
| Recuperación del valor usado por una actuación | Exigir vinculación a revisiones concretas y origen; no elegir última revisión o timestamp cercano. |
| Auditoria deshabilitada e histórico previo limitado | Conservar revisiones funcionales responsables y sus límites sin simular Auditoria ni historia no disponible. |

| Aplicación al elemento o Empresa incorrectos | Rechazar aunque exista empresa_id; resolver entidad_type/id y contexto de Acta o AlumnoActa sin identidad ficticia. |
| Perfil asignado general | Ambas referencias de revisión coinciden; valor con origen general, sin perfil efectivo adicional. |
| Origen específico con valor de otra revisión de perfil | Rechazar correspondencia incorrecta aunque las FK existan. |
| Fallback desde específica | Verificar ausencia/retirada admisible, revisión general y definición realmente usadas; no ignorar particularización inválida. |
| Ausencia admisible frente a falta/invalidez | Conservar resolución explícita con definición/fundamento y sin valor_revision_id; no éxito ante invalidez esencial. |
| Dos revisiones del mismo parámetro en una aplicación | Rechazar doble resolución del parámetro estable, no sólo duplicación del id de revisión. |
| Reintento del mismo episodio | Recuperar resultado íntegro comprobado o comunicar conflicto/no verificable; no crear otro por cambiar respuesta o timestamp. |
| Publicación parcial o cambios durante la actuación | No presentar aplicación completa con cabecera/resoluciones/hecho incoherentes; revalidar y comprobar conservación. |
| Reconstrucción de un Acta desde sólo aplicación de configuración | Informar límite: faltan otras condiciones/versiones si no son recuperables; no afirmar recuperación completa por estas tablas. |

| Referencia de condiciones al conjunto de otro elemento o Empresa | Rechazar correspondencia aunque el token exista; resolver contexto y episodio. |
| Referencia interna de espacio incorrecto o no resoluble | No elegir otro objeto por texto parecido ni consultar una URL libre como sustitución; informar límite/impedimento. |
| Contenido con bytes ausentes o tamaño/huella incoherentes | No publicar soporte íntegro ni comunicar recuperación válida. |
| Contenido con igual huella pero procedencia distinta | No fusionar identidades/contextos o demostrar autenticidad por la coincidencia. |
| Componente sin soporte o con contenido y aplicación simultáneos | Rechazar elección inválida de soporte. |
| Fuente normativa sin identidad/versión/alcance suficientes | No afirmar aplicabilidad por la FK, nombre o conservación de bytes. |
| Conjunto incompleto o vacío sin contrato que lo admita | No comunicar conservación completa; comprobar cobertura del uso/contexto. |
| Aplicación y conjunto con referencia de retorno | Verificar el mismo episodio sin expansión recursiva; conservar conjuntamente lo exigible. |
| Cambio posterior del recurso externo con la misma URL | No modificar el soporte anterior o exigir actuación por ese solo cambio; conservar lo realmente utilizado en el episodio. |
| Consulta de contenido compartido sin permiso contextual | No dar acceso por conocer referencia/huella o por compartir soporte; aplicar autorización efectiva. |

| Contexto inicial sin decisión/preparación completas | Conservar lo realmente determinado y los pendientes, sin presentar preparación consolidada o relajar Centro principal exigible. |
| Preparación sin Centro principal válido o fuente obligatoria suficiente | No publicar conjunto de preparación satisfactoria por una bandera o por contar componentes. |
| Valoración económica desfavorable con decisión autorizada y sin impedimento obligatorio | Conservar valoración y decisión diferenciadas; no inventar un umbral universal de rentabilidad. |
| Previsión de Examen/prácticas todavía no materializada | Exigir fundamento y compatibilidad de lo necesario, sin inventar convocatoria, realización o resultado futuros. |
| Constitución inicial de Alumno durante incorporación válida | Conservar sujetos, facultades y resultado real; un intento fallido no completa la condición por una captura de éxito. |
| Participación equivalente u otro hecho funcional | Recuperar/delimitar lo existente; no crear otra incorporación ordinaria ni traslado o cambio de titulación encubiertos. |
| Condición posterior frente a condición exigible en incorporación | No bloquear por un hecho futuro no exigible; sí impedir éxito ante una condición actual esencial no resuelta. |
| Componentes presentes con fundamento/autorización o interpretación insuficientes | No declarar conservación suficiente por bytes, etiquetas o referencias meramente existentes. |

| Fecha conocida sólo por año/mes | Conservar componentes ausentes; no inventar día ni admitir precisión insuficiente para un uso que exige fecha completa. |
| Saltos de componentes o calendario inválido | Rechazar día sin mes, hora sin fecha completa y combinaciones imposibles, incluidos bisiestos; no normalizar silenciosamente. |
| Hora/minuto/segundo cero conocidos | Conservar el 0 como dato y precisión, sin convertirlo en ausencia. |
| Zona desconocida o desfase cero conocido | Distinguir ausencia de UTC conocido; no deducir desde dispositivo o zona actual. |
| Hora local inexistente, repetida o desfase incompatible | Rechazar contradicción o exigir desambiguación cuando el uso precisa un instante; no comparación exacta supuesta. |
| Propietario/Tipo/contexto temporal incorrectos | Rechazar aunque el id exista; mismo número Persona/Alumno no resuelve el concepto. |
| Dos Fechas iguales de hechos legítimos distintos | No rechazarlas con UK universal de propietario/Tipo/valor. |
| Rectificación con otro propietario, Tipo/contexto o ciclo | No admitir vínculo inválido; conservar antecedente y fundamento de la corrección legítima. |
| Rectificaciones concurrentes incompatibles | Revalidar actuación/antecedente y resolver conflicto; no seleccionar mayor id o fecha como corrección válida automática. |
| Origen oficial, periodos y baja de disponibilidad | Exigir respaldo/contexto; no inferir vigencia/anulación, borrar historia o emparejar versiones distintas por activo/timestamps. |

| Persona sin Usuario o Usuario sin Persona | Mantener la opcionalidad sin cuentas/personas ficticias; no inferir cuenta técnica de la ausencia de Persona. |
| Instructor de Persona existente | Compartir PK/FK, sin otra identidad personal o copia de datos; disponibilidad no acredita capacitación. |
| Username/email ambos ausentes o colisión en antecedentes | No aceptar cuenta inválida ni liberar identificadores por desactivar/eliminar lógicamente. |
| Entrada de acceso ambigua entre username y email | No seleccionar la primera cuenta o fusionarlas; resolver canal/candidato único sin revelar otras identidades. |
| Ámbito vacío sin clase general explícita o con dos destinos | Rechazar propuesta; no otorgar general por NULL ni guardar Empresa derivada como ámbito adicional. |
| Origen manual sin asignador o automatismo no admitido | No crear cuenta ficticia o concesión; comprobar origen, actor y procedimiento responsable. |
| Asignaciones con ámbitos/periodos incompatibles o sólo futuras | No fabricar autorización contando filas activas o combinando fragmentos de cadenas distintas. |
| Alta o retirada de Rol sin cobertura por defecto apta | No dar por cumplida garantía por un valor de Configuracion, historia o asignación inaplicable. |
| Reserva es_sistema o función deshabilitada con Permiso | No conceder privilegios por reserva o activar módulo desde Permisos; mantener condiciones independientes. |
| Cambio de email, bloqueo o referencia histórica de autorización | No reutilizar verificación antigua ni interpretar ausencia de bloqueo como permiso; exigir historia/contexto recuperables para el pasado. |

| Versión de asignación enlazada a otra identidad o predecesor incompatible | Rechazar correspondencia/ordinal inválidos; no crear historia por una FK existente aislada. |
| Actor de cambio distinto del asignador inicial | Conservar ambos significados sin sobrescribir autoría de constitución; manual exige actor real autorizado. |
| Fecha de actuación con propietario de historial u otra asignación | Rechazar; Fecha pertenece a la UsuarioRol/PermisoRol real y contexto pertinente. |
| Inicio/fin de versiones o episodios distintos | No emparejar por Tipo/última fecha; preservar asociación temporal explícita y precisión exigible. |
| Dos actuaciones concurrentes sobre el mismo predecesor | No publicar bifurcación/ordinal duplicado ni estado actual sin versión coherente. |
| Primera versión de asignación preexistente sin historia anterior | Declarar referencia inicial/límites, sin fabricar fechas, actor o facultades retrospectivas. |
| Prueba de autorización con versiones incompatibles | No conceder por lista de ids; comprobar mismo Rol, Permiso, sujeto, ámbitos, vigencia y contexto. |
| Cambio posterior de Rol/Permiso/Tipo o Configuracion | Interpretar la decisión pasada con contenido/versiones conservados, no con las definiciones actuales. |
| Retirada/reactivación con cobertura por defecto insuficiente | No comunicar resultado válido por activo o historia; comprobar cobertura apta y efecto de la actuación. |
| Reintento incierto o intento de editar versión publicada | Recuperar resultado comprobado/conflicto/límite sin duplicar o sobrescribir; no éxito de autorización supuesto. |

| Medio con propietario no admitido o id interpretado sin discriminador | Rechazar referencia; no inferir Persona/Alumno/Instructor o tabla por coincidencia numérica. |
| Dirección sin vía/referencia sustantiva o con componentes insuficientes para el uso | No aceptar por observar país/provincia o campos opcionales estructurales; exigir conjunto aplicable. |
| Email/teléfono no blancos y valores compartidos entre propietarios legítimos | Validar contexto sin UK global, fusión de identidades o pérdida de prefijos/ceros por normalización. |
| Varias funciones de una Persona en una organización | Un vínculo activo y conjunto de funciones sin duplicación; no un vínculo por cada puesto. |
| Vínculo equivalente concurrente o cambio de extremos | Resolver equivalencia/concurrencia y conservar historia; no duplicar por texto o reasignar identidad para reinterpretar lo anterior. |
| Contacto principal/profesional, activo o Persona responsable | No deducir preferencia, permiso de Usuario, representación legal o autorización para comunicar. |
| Modificación de medio usado anteriormente | Mantener identidad actual y exigir versión/destino histórico suficiente; no recuperar desde fila actual mutable. |
| Enlace existente o recurso con misma URL y otro contenido | No afirmar soporte histórico/autenticidad ni exigir cambio del Enlace por ese solo hecho; conservar lo realmente usado cuando proceda. |
| Ayuda postal con varias opciones, edición manual o respuesta obsoleta | Mantener propuesta editable/contexto exacto; no elegir primera opción o sobrescribir manualmente con respuesta atrasada. |
| Desactivar vínculo/medio o desconocer puesto | Conservar historia y extremos; función desconocida no exige etiqueta ni fechas laborales ficticias. |

| Cambio de email y consulta de una actuación anterior | Recuperar versión y valor usados; el nuevo valor actual no cambia el destino anterior. |
| Teléfono con extensión o ceros significativos | Conservar número/extensión y transformación real; no convertir a entero ni aplicar otra versión. |
| Cambio de dirección tras propuesta postal editada | Capturar componentes elegidos y contexto exigible, sin declarar verificada una discrepancia manual. |
| Primera captura de contacto preexistente sin historial | Publicar base conocida con límites y resultado separado; no inventar el estado anterior. |
| Dos modificaciones concurrentes del mismo medio | Comprobar antecedente esperado y resultado real; no bifurcar secuencia ni reutilizar confirmación incompatible. |
| Referencia de reintento repetida con distinto contenido | Identificar conflicto sin sobrescribir o crear otra versión del mismo episodio. |
| Cambio de funciones de PersonaContacto | Publicar vínculo y conjunto completo; la historia no consulta las funciones actuales. |
| Captura de funciones vacía frente a incompleta | Vacío sólo si se conoce el conjunto completo; no publicar una captura incompleta como vacío. |
| Medio personal elegido mediante vínculo de otra Persona u organización | Rechazar correspondencia; no basta existencia de referencias independientes. |
| Destino externo admitido sin medio del sistema | Conservar valor/procedencia y hecho del recorrido; no fabricar medio o versión. |
| Selección de destino conservada sin evidencia de envío o entrega | No comunicar envío/recepción por existencia de captura; hechos y estados conservan responsabilidad. |
| Retirada de Tipo o medio tras un uso | Conservar significado/estado histórico sin habilitarlo para un nuevo uso. |
| Histórico inaccesible o soporte ausente | Comunicar límite real sin reconstruir desde contacto actual o Auditoria. |
| Auditoria deshabilitada o ausencia de fechas laborales | Mantener historia funcional exigible; no crear periodos laborales o Fecha de medio por analogía. |

| referencia_historico que identifica otro destinatario o Notificacion | Rechazar correspondencia aunque el contenido sea recuperable y el id exista. |
| Referencia a un medio actual como sustituto de índice histórico | No aceptar como evidencia del destino utilizado; exigir la captura y episodio responsables. |
| Nuevo uso publicado sobre un índice ya desactualizado | Revalidar base y publicación; no perder entradas previas ni bifurcar el historial. |
| Reintento de conservación de la misma referencia_uso | Recuperar su resultado comprobado o conflicto; no crear otro intento o destinatario. |
| Histórico ya existente con otro contrato | No reemplazarlo por índice de destinos perdiendo hechos; exigir composición compatible. |
| Índice vacío con historia anterior desconocida | Expresar límites de cobertura; no inferir cero intentos, ausencia de envíos o false de lectura. |
| Corrección de conocimiento de destino anterior | Agregar constancia/antecedente con fundamento sin reescribir captura o inferir otro envío. |
| Documento con dirección en su contenido | Identificar ese uso documental; no afirmar entrega/envío ni añadir contacto maestro al Documento. |
| Contrato revisión 1 que incluye destinos_utilizados | Rechazar formato incompatible; conservar la lectura de revisión 1 sin añadir campos retrospectivos. |
| Contrato revisión 2 sin uso de destino pertinente | Mantener componentes previos; no fabricar Documento, medio, captura o comunicación. |
| Captura de otra evidencia o actuación posterior | Rechazar asociación al episodio original; conservar el uso en su actuación responsable. |
| Destino capturado sin resto de historial suficiente para operar | No habilitar comunicación por completar el subconjunto de contacto; mantener bloqueos. |
| Comunicación opcional deshabilitada por Configuracion | No generar nuevos envíos por el contrato; conservar hechos e historia ya exigibles. |
| Contenido o plantilla actual diferente del usado | Recuperar soporte materializado real o expresar límite, sin reconstrucción retrospectiva. |

Criterios documentales, no pruebas ejecutadas. Bloqueos concretos antes de escrituras reales:

| Decisión pendiente | Consecuencia |
|---|---|
| Versiones MySQL/Laravel/PHP, edición/build de VP17 y empaquetado aplicable | MySQL y Laravel/PHP están previstos; registrar compatibilidad y completar el mapeo antes de validar tipos físicos o migraciones. Contrastar cualquier base de código existente. |
| Comparación/normalización de identificadores | No cerrar índices físicos que acepten o rechacen equivalencias sin contrato. |
| Política del uso ordinario y tratamiento de antecedentes de participación | No aprobar UK universal del par ni otra participación sin finalidad y condiciones suficientes; realizar control concurrente. |
| Realización del soporte/conjunto y contratos de condiciones | Tres contratos mínimos y soporte definidos; falta formato/validador, recuperación/publicación, seguridad, selección/normativa y comprobación de condiciones. Otros recorridos no se declaran cubiertos. No usar textos o pares actuales como garantía del pasado. |
| Realización de Centro/ActaCentro y principalidad | Diccionarios definidos en §§4.7–4.8; falta realizar la selección funcional, integridad del conjunto, control concurrente y conservación de contextos anteriores. |
| Selección/metadatos de Tipo, resolución polimórfica/temporal, seguridad y referencias tipadas de configuración | Perfiles/parámetros/valores y diccionarios de Rol/Instructor/seguridad actuales definidos; historia de asignaciones definida; completar políticas, selección, autorización/integridad ejecutables y demás dependencias aplicables sin registros ficticios. |

## 9. Cobertura y límites de realización

Cuarenta y tres relaciones y sus 589 columnas lógicas quedan descritas, con ciento treinta y cinco referencias de integridad y ciento cuarenta y seis casos de aceptación documental. Las correspondencias funcionales y los límites están en §2.1. Los diccionarios no cambian el dominio ni acreditan un esquema completo o ejecutado.

La especificación mantiene **0.16 — En elaboración**. No se ha construido o contrastado por esta edición un ERD, DDL, migración o esquema MySQL, ni ejecutado pruebas de persistencia. Las decisiones y dependencias de §8 impiden interpretar el bloque aislado como una realización completa de CU-008/009.

La realización física necesita versiones y compatibilidad identificadas, mapeo de datos, comparación de identificadores, integridad, conservación histórica y las dependencias aplicables. La generación exploratoria no obliga a completar todos los módulos opcionales, ni permite probar un diseño incompleto sobre datos reales.

[Índice de datos](../README.md) · [Índice documental](../../README.md).

