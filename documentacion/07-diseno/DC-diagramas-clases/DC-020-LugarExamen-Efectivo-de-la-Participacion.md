# DC-020 — LugarExamen efectivo de la participación

**Ajuste documental — 22/11/2026.** Las reglas de planificación y catálogo de lugares de esta revisión sustituyen las exigencias anteriores incompatibles. Los registros de revisión previos se conservan como evidencia histórica, no como verificación del ajuste actual. Construcción y contraste de los cambios en Visual Paradigm pendientes; se conserva el estado de la base ya consolidada.

| Campo | Valor |
|---|---|
| **Documento** | LugarExamen efectivo de la participación |
| **Identificador** | `DC-020` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-14 |
| **Última revisión** | 2026-11-22 |
| **Descripción** | Define la vista estructural mínima de LugarExamen como recurso logístico con identidad propia y su relación con AlumnoActaConvocatoria para conservar el lugar efectivo o históricamente utilizado por una participación concreta, manteniendo fuera de esta vista la relación oficial N:M entre convocatoria y lugares disponibles. |
| **Documentos relacionados** | `DC-000`, `DC-012`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `RF-000`, `PRC-006`, `NOM-001`, `NOM-002`, `NOM-004`, `ARQ-000` |
| **Dependencias** | Organización UML D8 y decisiones activas sobre TituloConvocatoriaExamen, AlumnoActaConvocatoria, LugarExamen, planificación, lugar efectivo e histórico académico |
| **Palabras clave** | LugarExamen, AlumnoActaConvocatoria, examen, convocatoria, lugar efectivo, histórico, RecursosLogistica, Evaluacion, Visual Paradigm |
| **Ampliación del perfil** | Adaptación Consolidada — contraste y revisión final completados el 2026-11-10 |

**Situación vigente — 2026-11-10:** adaptación de localización de LugarExamen **Consolidada**, fuente **0.6** y guía **1.5**: **25 atributos, tres asociaciones y 31 textos/HTML conformes**. Retirada de ubicacion_referencia y tres Documentation verificadas; revisión formal/global final registrada. Siguiente bloque: revisar LugarPractica y preparar sólo las diferencias confirmadas. Matriz 0.27; inventario §26.590; plan §118.

**Antecedente — 2026-11-08 — Perfil anterior de DC-020 cerrado y Consolidado dentro de su alcance.** Fuente **0.4**, guía **1.3**: **26 atributos, tres asociaciones y 32 descripciones/HTML conformes**, cero operaciones. Rol **participaciones_examen** y descripción del diagrama corregidos y comprobados. Revisión formal/global final completada. **La adaptación transversal de contactos/localización continúa pendiente en el lote diferido acordado**, sin presentarse como implementada o cubierta por este cierre. La base Consolidada se conserva.


---

## Índice


- [17. Previsión del Acta y trazabilidad de datos — 2026-11-22](#17-previsión-del-acta-y-trazabilidad-de-datos--2026-11-22)
- [16. Adaptación de localización y medios propios — Consolidada](#16-adaptación-de-localización-y-medios-propios--consolidada)

15. [Cierre del perfil actual y revisión formal/global final](#15-cierre-del-perfil-actual-y-revisión-formalglobal-final)

14. [Contraste material y correcciones del perfil actual](#14-contraste-material-y-correcciones-del-perfil-actual)

13. [Perfil completo de LugarExamen](#13-perfil-completo-de-lugarexamen)

1. [Propósito](#1-propósito)
2. [Alcance](#2-alcance-de-la-base-inicial--ampliado-en-13)
3. [Fuentes y precedentes](#3-fuentes-y-precedentes)
4. [Nivel de representación](#4-nivel-de-representación-de-la-base-inicial)
5. [Paquetes y clases incluidas](#5-paquetes-y-clases-incluidas)
6. [Asociación y multiplicidades](#6-asociación-y-multiplicidades)
7. [Decisiones de representación](#7-decisiones-de-representación)
8. [Elementos no incluidos](#8-elementos-no-incluidos-en-la-base-inicial)
9. [Documentation canónica de los elementos UML](#9-documentation-canónica-de-los-elementos-uml)
10. [Implementación en Visual Paradigm 17](#10-implementación-en-visual-paradigm-17)
11. [Checklist de revisión inicial](#11-checklist-de-la-base-inicial-sin-atributos)
12. [Estado y siguiente actuación](#12-cierre-inicial-de-la-base--antecedente-de-la-ampliación)

---

## 1. Propósito

`DC-020 — LugarExamen efectivo de la participación` representa el núcleo estructural mínimo necesario para conservar el lugar de examen asignado o efectivamente utilizado por una `AlumnoActaConvocatoria` concreta.

La vista fija expresamente:

`LugarExamen != Centro`

`LugarExamen != LugarPractica`

`LugarExamen previsto != LugarExamen efectivo`

`lugares oficiales disponibles de la convocatoria != lugar efectivo del AlumnoActaConvocatoria`

`modificación posterior de la convocatoria != modificación retroactiva del LugarExamen histórico`

`LugarExamen efectivo != Resultado académico`

La responsabilidad de esta vista consiste en preservar el contexto espacial efectivo de la participación oficial del Alumno, sin convertir el lugar previsto por el Acta ni la relación general entre convocatoria y lugares disponibles en sustitutos del dato histórico individual.

## 2. Alcance de la base inicial — ampliado en §13

### 2.1. Incluido

Dentro del contenedor técnico `Clases` se reutilizarán:

**`Clases::Academico::Evaluacion`**

* `AlumnoActaConvocatoria`, ya consolidada en `DC-012`.

Se reutilizará o, si todavía no existe materialmente en el modelo, se creará el paquete conceptual:

**`Clases::RecursosLogistica`**

Se creará dentro de dicho paquete:

* `LugarExamen`.

La vista mostrará una única asociación:

1. `AlumnoActaConvocatoria` — `LugarExamen`.

### 2.2. Fuera de alcance

No se representarán todavía:

* `TituloConvocatoriaExamen` — `LugarExamen` como relación N:M de lugares oficiales disponibles;
* una clase relacional para `TituloConvocatoriaExamen` — `LugarExamen`;
* `LugarExamen` previsto por `Acta` o `PlantillaActa`;
* `LugarPractica`;
* `Centro` como sustituto de `LugarExamen`;
* dirección, teléfono o email del lugar mediante asociaciones concretas;
* `Fecha` o `EventoCalendario`;
* disponibilidad;
* capacidad;
* accesibilidad;
* condiciones de uso;
* atributos u operaciones;
* columnas, claves, índices, constraints o tablas;
* relaciones ORM;
* Auditoria;
* detalles de persistencia.

La omisión de la relación N:M `TituloConvocatoriaExamen` — `LugarExamen` no elimina su necesidad conceptual. Se aplaza únicamente su representación UML concreta mientras permanezca abierta la posibilidad de que dicha relación necesite información propia.

## 3. Fuentes y precedentes

La fuente conceptual principal es `DOM-003 — Modelo conceptual del dominio`, que establece:

* `LugarExamen` como concepto con identidad propia;
* la propiedad de `LugarExamen` en `RecursosLogistica`;
* la separación entre `LugarExamen`, `Centro` y `LugarPractica`;
* la existencia de una relación oficial N:M entre `TituloConvocatoriaExamen` y `LugarExamen`;
* el carácter todavía pendiente de la representación UML concreta de dicha relación cuando necesite información propia;
* la relación cerrada entre `AlumnoActaConvocatoria` y su `LugarExamen` efectivo;
* la cardinalidad `AlumnoActaConvocatoria → 0..1 LugarExamen`;
* la cardinalidad inversa `LugarExamen → 0..* AlumnoActaConvocatoria`;
* la obligación de conservar el histórico del lugar efectivo aunque cambie posteriormente la convocatoria o sus lugares disponibles.

Se contrastan además:

* `DOM-000`;
* `DOM-001`;
* `DOM-002`;
* `RF-000`;
* `PRC-006`;
* `NOM-001`;
* `NOM-002`;
* `ARQ-000`;
* `DC-000`;
* `DC-012`.

La documentación histórica se utiliza únicamente como contraste y no determina automáticamente esta representación.

## 4. Nivel de representación de la base inicial

La vista se mantiene en nivel conceptual/estructural inicial:

* sin atributos;
* sin operaciones;
* con multiplicidades visibles;
* mediante clases UML ordinarias;
* mediante una asociación ordinaria entre `AlumnoActaConvocatoria` y `LugarExamen`;
* sin agregación ni composición;
* sin resolver todavía la relación N:M de lugares oficiales disponibles de la convocatoria;
* sin introducir una clase intermedia que no tenga identidad funcional ya consolidada;
* sin detalles físicos de persistencia.

La multiplicidad se deriva del significado funcional y no de una futura FK.

## 5. Paquetes y clases incluidas

### 5.1. `Academico::Evaluacion`

Se reutiliza como paquete propietario de `AlumnoActaConvocatoria`.

No se modifica su `Documentation`.

### 5.2. `AlumnoActaConvocatoria`

Se reutiliza la única clase `AlumnoActaConvocatoria` existente.

Representa la participación administrativa y académica concreta de un `AlumnoActa` respecto de una `TituloConvocatoriaExamen` determinada.

En esta vista actúa como contexto individual en el que debe conservarse el `LugarExamen` asignado o efectivamente utilizado cuando dicho dato resulte aplicable.

No se modifica su `Documentation` consolidada.

### 5.3. `RecursosLogistica`

`RecursosLogistica` es el paquete propietario conceptual de `LugarExamen`.

También es propietario de otros conceptos logísticos como `Buque`, `BuqueBase`, `Vehiculo`, `Remolque`, `Desplazamiento` y `LugarPractica`, pero dichos elementos no tienen que mostrarse por el mero hecho de compartir paquete.

No se crea una superclase `Recurso` para agruparlos.

### 5.4. `LugarExamen`

`LugarExamen` representa un lugar en el que puede celebrarse una prueba de Examen.

Debe mantenerse diferenciado de `Centro` y `LugarPractica`, aunque un mismo espacio físico pueda desempeñar más de una función dentro del dominio.

Puede formar parte del conjunto de lugares oficiales disponibles para una convocatoria y, cuando corresponda, puede conservarse como lugar efectivo de una `AlumnoActaConvocatoria` concreta.

La identidad de `LugarExamen` no depende de pertenecer a una Empresa, a un Centro, a una convocatoria concreta ni a una única participación de alumno.

## 6. Asociación y multiplicidades

### 6.1. `AlumnoActaConvocatoria` — `LugarExamen`

Conceptualmente se representará:

`AlumnoActaConvocatoria 0..* — 0..1 LugarExamen`

Expresado desde cada extremo:

`AlumnoActaConvocatoria → 0..1 LugarExamen efectivo`

`LugarExamen → 0..* AlumnoActaConvocatoria`

Por tanto, en Visual Paradigm:

* extremo junto a `AlumnoActaConvocatoria`: `0..*`;
* extremo junto a `LugarExamen`: `0..1`.

Lectura:

* cada `AlumnoActaConvocatoria` puede carecer todavía de `LugarExamen` efectivo o relacionarse con uno como máximo;
* un mismo `LugarExamen` puede estar asociado a cero o múltiples `AlumnoActaConvocatoria`.

La asociación representa el lugar asignado o efectivamente utilizado por la participación concreta y debe conservarse históricamente cuando resulte necesario interpretar dónde se produjo el Examen del alumno.

## 7. Decisiones de representación

### 7.1. Lugar efectivo no es lugar previsto

El `LugarExamen` previsto por `Acta` o `PlantillaActa` pertenece a la planificación.

El `LugarExamen` asociado a `AlumnoActaConvocatoria` en esta vista representa el dato individual efectivo o históricamente aplicable.

Por tanto:

`LugarExamen previsto != LugarExamen efectivo`

La previsión no deberá sobrescribir el lugar histórico de una participación ya producida.

### 7.2. LugarExamen permanece diferenciado de Centro y LugarPractica

No se modelan generalizaciones:

`LugarExamen -> Centro`

ni:

`LugarExamen -> LugarPractica`

porque representan responsabilidades distintas.

Que un mismo espacio físico pueda ejercer varias funciones no convierte automáticamente esos conceptos en una única clase.

### 7.3. Catálogo reutilizable y alcance de las convocatorias

El catálogo se amplía según las necesidades reales y reutiliza lugares ya registrados. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes oficiales por convocatoria. Esa relación queda fuera del alcance actual; sólo se reconsiderará ante una necesidad funcional concreta. Su ausencia no bloquea el uso del catálogo ni demuestra inexistencia de una sede oficial.

### 7.4. El lugar efectivo debe ser coherente con la convocatoria

La adecuación del lugar individual a la convocatoria se comprueba mediante información oficial o evidencia pertinente, sin exigir un catálogo interno exhaustivo. Puede diferir del lugar previsto del Acta; ninguno de estos vínculos modifica automáticamente al otro.

### 7.5. La modificación posterior no altera el histórico

Una modificación posterior de:

* la convocatoria;
* sus lugares oficiales disponibles;
* el lugar previsto del Acta;
* o cualquier planificación posterior

no deberá modificar retroactivamente el `LugarExamen` histórico de una `AlumnoActaConvocatoria` ya producida.

### 7.6. LugarExamen no implica Resultado

La existencia de un `LugarExamen` efectivo no implica por sí sola:

* presentación efectiva;
* Resultado académico;
* superación del Examen;
* ni obtención del Título.

Estas responsabilidades permanecen en sus conceptos evaluativos correspondientes.

## 8. Elementos no incluidos en la base inicial

Esta vista no representa todavía:

* `TituloConvocatoriaExamen`;
* lugares oficiales disponibles de la convocatoria;
* relación con contenido propio convocatoria–lugar;
* lugar previsto del `Acta`;
* lugar previsto de `PlantillaActa`;
* `LugarPractica`;
* `Centro`;
* `Direccion`, `Email` o `Telefono`;
* `Fecha`;
* `EventoCalendario`;
* disponibilidad;
* capacidad;
* restricciones físicas;
* atributos u operaciones;
* persistencia.

Estos elementos podrán incorporarse en vistas posteriores cuando su responsabilidad estructural concreta se encuentre suficientemente cerrada.

## 9. Documentation canónica de los elementos UML

### 9.1. Clase `LugarExamen`

Representa un lugar en el que puede celebrarse una prueba de Examen. Mantiene identidad funcional reutilizable, distinta de Centro y LugarPractica aunque compartan espacio físico. Se incorpora cuando resulta necesario, sin exigir un catálogo completo de sedes ni convocatoria o alumno previos. Puede ser previsto por un Acta o estar asignado o efectivamente utilizado en una participación individual; estas referencias son independientes. Conserva localización mediante Direccion, contexto, procedencia y características conocidas. Capacidad y aforo son datos opcionales diferenciados; equipamiento y clasificación declarados no acreditan oficialidad, aptitud o disponibilidad.

### 9.2. Asociación `AlumnoActaConvocatoria` — `LugarExamen`

Relaciona una participación concreta en convocatoria con el LugarExamen asignado o efectivamente utilizado por dicha participación. Cada AlumnoActaConvocatoria puede relacionarse con cero o un LugarExamen efectivo y un mismo LugarExamen puede conservarse como lugar de cero o múltiples AlumnoActaConvocatoria. El lugar histórico no debe ser sustituido por el lugar previsto del Acta ni modificarse retroactivamente por cambios posteriores en la convocatoria o en sus lugares disponibles.

### 9.3. Diagrama `DC-020 — LugarExamen efectivo de la participación`

Vista de LugarExamen como identidad funcional reutilizable, con su clasificación y equipamiento declarados. Distingue el lugar previsto opcional del Acta del lugar propio de cada participación. El Gestor puede cambiar la previsión sin historial obligatorio de esa previsión y sin alterar participaciones o Resultados anteriores. No exige un catálogo exhaustivo de sedes oficiales por convocatoria. Registro y clasificación no acreditan presentación, Resultado, oficialidad o disponibilidad.

## 10. Implementación en Visual Paradigm 17

La guía específica de construcción de esta vista se mantiene separada de la definición canónica:

`DC-020-Implementacion-Visual-Paradigm.md` (referencia de trabajo conservada en federacion-vela; no incluida en esta entrega)

`DC-020` conserva la autoridad sobre el significado, los elementos UML, las relaciones, las multiplicidades, las restricciones y la `Documentation` canónica. `NOM-004` y la guía enlazada gobiernan su materialización mediante Visual Paradigm 17.

## 11. Checklist de la base inicial sin atributos

Antes de considerar construida `DC-020` deberá comprobarse:

- [x] Se reutiliza el contenedor `Clases` existente.
- [x] Se reutiliza `Academico::Evaluacion` existente.
- [x] Se reutiliza la única clase `AlumnoActaConvocatoria` existente.
- [x] Se reutiliza el único paquete `RecursosLogistica` existente o se crea una sola vez si aún no estaba materializado.
- [x] Existe una única clase `LugarExamen` dentro de `RecursosLogistica`.
- [x] `LugarExamen` no es abstracta.
- [x] Existe una única asociación `AlumnoActaConvocatoria` — `LugarExamen` en esta vista.
- [x] El extremo junto a `AlumnoActaConvocatoria` muestra `0..*`.
- [x] El extremo junto a `LugarExamen` muestra `0..1`.
- [x] No se ha utilizado agregación ni composición.
- [x] Cada AlumnoActaConvocatoria puede tener cero o un LugarExamen efectivo.
- [x] Un LugarExamen puede relacionarse con cero o múltiples AlumnoActaConvocatoria.
- [x] LugarExamen permanece diferenciado de Centro.
- [x] LugarExamen permanece diferenciado de LugarPractica.
- [x] Lugar previsto permanece diferenciado de lugar efectivo.
- [x] El lugar histórico no se altera por modificaciones posteriores de la convocatoria.
- [x] No se ha representado como definitiva la relación N:M `TituloConvocatoriaExamen` — `LugarExamen`.
- [x] No se ha creado prematuramente una clase de asociación convocatoria–lugar.
- [x] No se interpreta LugarExamen efectivo como Resultado académico.
- [x] No se han añadido atributos ni operaciones.
- [x] No se han representado columnas, claves, índices, constraints ni asociaciones ORM.
- [x] La `Documentation` coincide con este documento.
- [x] La `Documentation` previa de `AlumnoActaConvocatoria` y de los paquetes reutilizados se conserva.
- [x] El diagrama reutiliza el modelo y no crea duplicados por presentación.
- [x] La representación respeta `NOM-002` y `DC-000`.

## 12. Cierre inicial de la base — antecedente de la ampliación

`DC-020` queda en **Versión 0.1 — Consolidado**.

Se han completado satisfactoriamente:

* la construcción de la vista en Visual Paradigm 17;
* la revisión visual del diagrama;
* el contraste estructural y de multiplicidades;
* la revisión de `Documentation`;
* el contraste XMI;
* la comprobación de reutilización de elementos sin duplicados;
* y la revisión transversal frente a las fuentes vigentes y a `DC-000`.

La siguiente actuación será seleccionar y preparar `DC-021` a partir de las responsabilidades y relaciones consolidadas todavía no representadas en la familia `DC`.


## 13. Perfil completo de LugarExamen

**2026-11-08 — Perfil completo de LugarExamen preparado; ampliación En elaboración.** Fuente **0.2**, guía **1.1**. **26 atributos propios, tres asociaciones** (una existente y dos nuevas de clasificación), cero operaciones y **32 textos objetivo**: clase, 26 atributos, tres asociaciones, paquete y diagrama. La base Consolidada se conserva; construcción, contraste material y revisión formal/global final pendientes.

### 13.1. Fuentes y evidencia de preparación

DC-020 **0.1 Consolidado** y guía **1.0 Consolidada** leídos completos como base inicial. DOM-003 **1.34** §§3.7/8.27/8.29/9.13 y DOM-004 **1.25** usos 312000/312100; coordinación compatible del perfil en DOM-003 **1.35** y DOM-004 **1.26**. CU-064 **1.0 Consolidado** y DA-063 **1.0 Consolidado** sustentan identidad reutilizable, información/localización suficientes, equivalencia y mantenimiento separados, sin aptitud universal o designación oficial por el alta. PRC-006 **1.2 Consolidado** §§2.7/2.18/7.5 diferencia lugar previsto, oficial, asignado y utilizado. RF-000 **0.9** RF-CEN-005 y DOM-002 **0.9** RN-CEN-004/005/006 mantienen su revisión global propia. La fuente funcional no obliga un código, aforo, contacto o tipo universal al alta.

DC-012 aporta AlumnoActaConvocatoria ya detallada; DC-016/DC-018/DC-025/DC-028/DC-031 aportan Tipo, Fecha, contactos, Enlace y selección contextual. DC-021/DC-022 conservan funciones distintas de base física y lugar de práctica. No reabrir esos perfiles por numeración histórica o por seleccionar este bloque.

Se contrastan las seis fuentes históricas de 99-historico/migracion-v2: Atributos_Unificados.md, Relaciones_Unificadas.md, Metodos-Unificado.md, Documentacion-Unificada.md, 03-INVENTARIO-CLASES.md y Diagramas-Clase-Unificadas.md. Se registran 26 entradas de atributos/variantes, siete intenciones de métodos de ficha y tres variantes de métodos de diagrama, más dos referencias temporales no declaradas como atributos de la ficha.

XMI de preparación únicamente leído: **fav(2).xmi**, SHA-256 **06d71c7ce419d0532d23068e7cc7bd7ea1ad4da069dd6ec80debe738fd711ae8**. LugarExamen ya existe en RecursosLogistica, sin atributos u operaciones. Su única asociación con AlumnoActaConvocatoria es propiedad de Evaluacion, con extremos 0..* / 0..1 y roles vacíos. No recrear clase o asociación. Mantener el límite independiente del XMI anterior inaccesible de DC-003; esta evidencia no sustituye la comparación histórica que faltaba allí.

Reutilizar **LugarExamen**, Class concreta de **Clases::RecursosLogistica**. Conservar AlumnoActaConvocatoria y su perfil de DC-012. Identificar elementos por nombre y paquete; asociaciones por extremos y roles, sin identificadores internos de VP/XMI.

Mantener defaults salvo los campos/casillas indicados. Orden del editor: **Nombre → Initial value si se indica → Multiplicidad si difiere de 1 → Único para colección → Tipo → Descripción → Derivado → ReadOnly → Identificación**. Atributos privados, clase concreta y cero operaciones. No Static, Ordered, Derived union, agregación/composición o navegabilidad explícita por analogía. Único de colección no equivale a Identificación del id.

Copiar a Documentation HTML la descripción renderizada junto a cada elemento. Los códigos funcionales de Tipo y Fecha se conservan porque sirven para configurar el modelo; no son identificadores técnicos. No escribir vacío como valor literal. Fecha, Direccion, Email, Telefono y Enlace son tipos de colecciones derivadas conforme a sus mecanismos responsables; no requieren dibujar asociaciones directas adicionales con LugarExamen.

### 13.2. Clase completa LugarExamen

**Perfil vigente: 25 atributos.** Adaptación comprobada y Consolidada; las revisiones fechadas de 26 atributos acreditan exclusivamente la base anterior.

**Paquete propietario: RecursosLogistica.** Reutilizar Class concreta existente.

**Descripción exacta de la clase:**

> Representa un lugar en el que puede celebrarse una prueba de Examen. Mantiene identidad funcional reutilizable, distinta de Centro y LugarPractica aunque compartan espacio físico. Se incorpora cuando resulta necesario, sin exigir un catálogo completo de sedes ni convocatoria o alumno previos. Puede ser previsto por un Acta o estar asignado o efectivamente utilizado en una participación individual; estas referencias son independientes. Conserva localización mediante Direccion, contexto, procedencia y características conocidas. Capacidad y aforo son datos opcionales diferenciados; equipamiento y clasificación declarados no acreditan oficialidad, aptitud o disponibilidad.

| Atributo propio | Tipo | Multiplicidad | Initial value |
|---|---|---|---|
| id | long | 1 | vacío |
| codigo | string | 0..1 | vacío |
| nombre | string | 1 | vacío |
| descripcion | string | 0..1 | vacío |
| contexto_localizacion | string | 1 | vacío |
| referencia_condiciones | string | 1 | vacío |
| referencia_fuente | string | 1 | vacío |
| capacidad_referencia | int | 0..1 | vacío |
| aforo_referencia | int | 0..1 | vacío |
| contexto_capacidad | string | 0..1 | vacío |
| contexto_equipamiento | string | 0..1 | vacío |
| condiciones_utilizacion | string | 0..1 | vacío |
| fundamento_registro | string | 1 | vacío |
| limites_conservacion | string | 0..1 | vacío |
| incidencias | string | 0..1 | vacío |
| fechas_condiciones | Fecha | 0..* | vacío |
| direcciones | Direccion | 0..* | vacío |
| emails | Email | 0..* | vacío |
| telefonos | Telefono | 0..* | vacío |
| enlaces | Enlace | 0..* | vacío |
| observaciones | string | 0..1 | vacío |
| activo | boolean | 1 | true |
| created_at | datetime | 1 | vacío |
| updated_at | datetime | 1 | vacío |
| deleted_at | datetime | 0..1 | vacío |

**LugarExamen.id**

1. **Nombre:** id.
2. **Tipo:** long.
3. **Descripción exacta:**

   > Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

4. **ReadOnly:** marcado.
5. **Identificación:** marcado.

**LugarExamen.codigo**

1. **Nombre:** codigo.
2. **Multiplicidad:** 0..1.
3. **Tipo:** string.
4. **Descripción exacta:**

   > Referencia funcional del lugar de examen cuando exista, interpretable en su ámbito. No se impone como código global obligatorio ni basta para acreditar identidad o equivalencia.


**LugarExamen.nombre**

1. **Nombre:** nombre.
2. **Tipo:** string.
3. **Descripción exacta:**

   > Denominación legible de la identidad funcional del lugar de examen. No admite blanco y no es una clave única global; homónimos o coincidencias de etiqueta requieren distinguir contexto y alcance.


**LugarExamen.descripcion**

1. **Nombre:** descripcion.
2. **Multiplicidad:** 0..1.
3. **Tipo:** string.
4. **Descripción exacta:**

   > Información descriptiva complementaria del lugar. No sustituye identidad, localización suficiente, referencias, condiciones o fundamento.


**LugarExamen.contexto_localizacion**

1. **Nombre:** contexto_localizacion.
2. **Tipo:** string.
3. **Descripción exacta:**

   > Función, alcance y contexto que permiten distinguir este lugar de examen de otros lugares en la misma ubicación o con el mismo nombre. Coincidencia física con Centro o LugarPractica no fusiona identidades ni autoriza todos sus usos.


**LugarExamen.referencia_condiciones**

1. **Nombre:** referencia_condiciones.
2. **Tipo:** string.
3. **Descripción exacta:**

   > Referencia interpretable a las condiciones conocidas que delimitan la información del lugar y su alcance, con procedencia suficiente. Conservarlas no acredita su satisfacción para una actividad, convocatoria o periodo concretos.


**LugarExamen.referencia_fuente**

1. **Nombre:** referencia_fuente.
2. **Tipo:** string.
3. **Descripción exacta:**

   > Procedencia identificable de identidad, localización y características conservadas, con alcance y precisión suficientes para interpretarlas. Una fuente declarada no atribuye por sí sola oficialidad, autorización o validez universal.


**LugarExamen.capacidad_referencia**

1. **Nombre:** capacidad_referencia.
2. **Multiplicidad:** 0..1.
3. **Tipo:** int.
4. **Descripción exacta:**

   > Número conocido de personas o plazas que describe la capacidad de referencia del lugar, con criterio, fuente y condiciones interpretables en contexto_capacidad. Es una referencia que puede ser aproximada, no ocupación real, disponibilidad o aforo autorizado. Desconocido no se sustituye por cero.


**LugarExamen.aforo_referencia**

1. **Nombre:** aforo_referencia.
2. **Multiplicidad:** 0..1.
3. **Tipo:** int.
4. **Descripción exacta:**

   > Límite de personas comunicado por una fuente identificable para condiciones concretas cuando conste. Su naturaleza, autoridad, alcance y precisión deben interpretarse en contexto_capacidad; registrar una cifra no certifica un aforo legal o admisible para todo Examen. No copiar capacidad_referencia como si fueran el mismo dato.


**LugarExamen.contexto_capacidad**

1. **Nombre:** contexto_capacidad.
2. **Multiplicidad:** 0..1.
3. **Tipo:** string.
4. **Descripción exacta:**

   > Significado, fuentes, precisión y condiciones de capacidad_referencia y aforo_referencia cuando se informen, diferenciando capacidad aproximada, plazas disponibles en una configuración y límite declarado. No prueba suficiencia para un grupo, reserva o convocatoria concretos.


**LugarExamen.contexto_equipamiento**

1. **Nombre:** contexto_equipamiento.
2. **Multiplicidad:** 0..1.
3. **Tipo:** string.
4. **Descripción exacta:**

   > Alcance y condiciones conocidas del equipamiento declarado. Las categorías no conservan por sí solas cantidad, unidad física, estado, reserva, facultad de uso o disponibilidad para un Examen concreto.


**LugarExamen.condiciones_utilizacion**

1. **Nombre:** condiciones_utilizacion.
2. **Multiplicidad:** 0..1.
3. **Tipo:** string.
4. **Descripción exacta:**

   > Detalle pertinente de condiciones conocidas de utilización cuando exista, con alcance interpretable. No equivale a autorización general, designación oficial o comprobación completa de adecuación para cualquier actividad.


**LugarExamen.fundamento_registro**

1. **Nombre:** fundamento_registro.
2. **Tipo:** string.
3. **Descripción exacta:**

   > Fundamento suficiente de la identidad funcional, información y alcance admitidos al registrar o reconocer un equivalente completo. No acredita asignación a convocatoria o alumno, reserva, presentación o Resultado académico.


**LugarExamen.limites_conservacion**

1. **Nombre:** limites_conservacion.
2. **Multiplicidad:** 0..1.
3. **Tipo:** string.
4. **Descripción exacta:**

   > Alcance y límites conocidos de información e historia conservadas del lugar. Los usos anteriores requieren poder recuperar ubicación, condiciones y referencias pertinentes sin depender sólo de la ficha actual mutable.


**LugarExamen.incidencias**

1. **Nombre:** incidencias.
2. **Multiplicidad:** 0..1.
3. **Tipo:** string.
4. **Descripción exacta:**

   > Incidencias generales conocidas de la identidad o información del lugar, con alcance interpretable. No sustituye incidencias particulares de convocatoria o participación y su ausencia no demuestra aptitud o disponibilidad.


**LugarExamen.fechas_condiciones**

1. **Nombre:** fechas_condiciones.
2. **Multiplicidad:** 0..*.
3. **Único:** marcado — colección.
4. **Tipo:** Fecha.
5. **Descripción exacta:**

   > Colección derivada de Fechas cuyo único elemento asociado es este LugarExamen. Uso inicial 222924 para inicio y fin de aplicabilidad de condiciones generales conocidas cuando necesiten delimitarse temporalmente, con Tipo, fuente, precisión y contexto propios. No fechas de Examen, reserva, designación oficial o participación, ni prueba de disponibilidad.

6. **Derivado:** marcado.
7. **ReadOnly:** marcado.

**Códigos de Fecha — LugarExamen.fechas_condiciones:** uso/agrupador **222924**, padre explícito **220**.

| Código de Tipo de Fecha | Significado inicial |
|---|---|
| 2229240001 | Inicio de aplicabilidad de condiciones del lugar de examen |
| 2229240002 | Fin de aplicabilidad de condiciones del lugar de examen |

El agrupador no es valor final ni Initial value. No una Fecha obligatoria de cada opción o unicidad por Tipo. Precisar condición, naturaleza, fuente y precisión temporal; no emparejar episodios diferentes, fabricar horas o interpretar fin desconocido como vigencia indefinida.

**LugarExamen.direcciones**

1. **Nombre:** direcciones.
2. **Multiplicidad:** 0..*.
3. **Único:** marcado — colección.
4. **Tipo:** Direccion.
5. **Descripción exacta:**

   > Colección derivada de Direccion cuyo único elemento asociado es este LugarExamen. Cada Direccion conserva exactamente un Tipo funcional principal según el uso 140000, padre explícito 100. Opciones iniciales: 1400000001 Principal; 1400000002 Fiscal; 1400000003 Comercial; 1400000004 Envío; 1400000005 Residencia; 1400000006 Centro de formación; 1400000007 Puerto de amarre. La selección depende del contexto admitido para LugarExamen; la pertenencia al grupo no hace aplicables indiscriminadamente todas las opciones. Puede haber varios elementos del mismo Tipo, sin unicidad por propietario y Tipo ni un elemento obligatorio por opción. Principal no establece por sí solo unicidad o preferencia efectiva. Constituye el mecanismo único para conservar su localización física o referencia funcional de ubicación, mediante los datos pertinentes de Direccion y su referencia_localizacion, también cuando no exista domicilio postal. Debe permitir distinguir, localizar o referenciar suficientemente el lugar al registrarlo en su alcance; 0..* no autoriza un registro esencialmente indeterminado. contexto_localizacion conserva la función y alcance del lugar, sin duplicar aquí el dato físico. No comparte instancias con Centro, LugarPractica o base por coincidencia espacial, ni hereda o copia automáticamente sus direcciones. Una dirección actual no basta para reconstruir localizaciones o usos históricos; conservar la referencia y contexto pertinentes en los hechos responsables.

6. **Derivado:** marcado.
7. **ReadOnly:** marcado.

**Clasificación de Direccion: uso 140000, padre explícito 100.**

| Código de Tipo | Significado inicial |
|---|---|
| 1400000001 | Principal |
| 1400000002 | Fiscal |
| 1400000003 | Comercial |
| 1400000004 | Envío |
| 1400000005 | Residencia |
| 1400000006 | Centro de formación |
| 1400000007 | Puerto de amarre |

El agrupador no es valor final ni Initial value. Opciones iniciales sujetas al contexto, sin crear una instancia de cada una o nuevos códigos. La marca Único evita repetir la misma instancia en la colección; no prohíbe varios elementos distintos del mismo Tipo.


**LugarExamen.emails**

1. **Nombre:** emails.
2. **Multiplicidad:** 0..*.
3. **Único:** marcado — colección.
4. **Tipo:** Email.
5. **Descripción exacta:**

   > Colección derivada de Email cuyo único elemento asociado es este LugarExamen. Cada Email conserva exactamente un Tipo funcional principal según el uso 130000, padre explícito 100. Opciones iniciales: 1300000001 Principal; 1300000002 Personal; 1300000003 Profesional; 1300000004 Académico; 1300000005 Notificaciones; 1300000006 Facturación. La selección depende del contexto admitido para LugarExamen; la pertenencia al grupo no hace aplicables indiscriminadamente todas las opciones. Puede haber varios elementos del mismo Tipo, sin unicidad por propietario y Tipo ni un elemento obligatorio por opción. Principal no establece por sí solo unicidad o preferencia efectiva. Conserva medios propios del lugar. Los correos personales permanecen en Persona; no hereda ni copia automáticamente medios de Centro, Empresa o personas de contacto. La elección para una comunicación exige contexto y condiciones aplicables. La existencia del correo no acredita verificación, consentimiento, autorización de envío o contacto efectivo.

6. **Derivado:** marcado.
7. **ReadOnly:** marcado.

**Clasificación de Email: uso 130000, padre explícito 100.**

| Código de Tipo | Significado inicial |
|---|---|
| 1300000001 | Principal |
| 1300000002 | Personal |
| 1300000003 | Profesional |
| 1300000004 | Académico |
| 1300000005 | Notificaciones |
| 1300000006 | Facturación |

El agrupador no es valor final ni Initial value. Opciones iniciales sujetas al contexto, sin crear una instancia de cada una o nuevos códigos. La marca Único evita repetir la misma instancia en la colección; no prohíbe varios elementos distintos del mismo Tipo.


**LugarExamen.telefonos**

1. **Nombre:** telefonos.
2. **Multiplicidad:** 0..*.
3. **Único:** marcado — colección.
4. **Tipo:** Telefono.
5. **Descripción exacta:**

   > Colección derivada de Telefono cuyo único elemento asociado es este LugarExamen. Cada Telefono conserva exactamente un Tipo funcional principal según el uso 130100, padre explícito 100. Opciones iniciales: 1301000001 Principal; 1301000002 Móvil; 1301000003 Fijo; 1301000004 Oficina; 1301000005 Emergencia; 1301000006 Fax. La selección depende del contexto admitido para LugarExamen; la pertenencia al grupo no hace aplicables indiscriminadamente todas las opciones. Puede haber varios elementos del mismo Tipo, sin unicidad por propietario y Tipo ni un elemento obligatorio por opción. Principal no establece por sí solo unicidad o preferencia efectiva. Conserva medios propios del lugar. Los teléfonos personales permanecen en Persona; no hereda ni copia automáticamente medios de Centro, Empresa o personas de contacto. La elección para una comunicación exige contexto y condiciones aplicables. La existencia del teléfono no acredita titularidad, consentimiento, disponibilidad del lugar o contacto efectivo.

6. **Derivado:** marcado.
7. **ReadOnly:** marcado.

**Clasificación de Telefono: uso 130100, padre explícito 100.**

| Código de Tipo | Significado inicial |
|---|---|
| 1301000001 | Principal |
| 1301000002 | Móvil |
| 1301000003 | Fijo |
| 1301000004 | Oficina |
| 1301000005 | Emergencia |
| 1301000006 | Fax |

El agrupador no es valor final ni Initial value. Opciones iniciales sujetas al contexto, sin crear una instancia de cada una o nuevos códigos. La marca Único evita repetir la misma instancia en la colección; no prohíbe varios elementos distintos del mismo Tipo.


**LugarExamen.enlaces**

1. **Nombre:** enlaces.
2. **Multiplicidad:** 0..*.
3. **Único:** marcado — colección.
4. **Tipo:** Enlace.
5. **Descripción exacta:**

   > Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

6. **Derivado:** marcado.
7. **ReadOnly:** marcado.

**LugarExamen.observaciones**

1. **Nombre:** observaciones.
2. **Multiplicidad:** 0..1.
3. **Tipo:** string.
4. **Descripción exacta:**

   > Información complementaria pertinente del lugar. No sustituye identidad, localización, fuentes, condiciones, hechos de utilización o fundamento.


**LugarExamen.activo**

1. **Nombre:** activo.
2. **Initial value:** true.
3. **Tipo:** boolean.
4. **Descripción exacta:**

   > Disponibilidad operativa del registro LugarExamen, inicialmente verdadera. No acredita oficialidad, autorización, aptitud para un Examen o disponibilidad física. Desactivar no borra historia, modifica convocatorias o participaciones en cascada ni informa deleted_at.


**LugarExamen.created_at**

1. **Nombre:** created_at.
2. **Tipo:** datetime.
3. **Descripción exacta:**

   > Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

4. **ReadOnly:** marcado.

**LugarExamen.updated_at**

1. **Nombre:** updated_at.
2. **Tipo:** datetime.
3. **Descripción exacta:**

   > Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.


**LugarExamen.deleted_at**

1. **Nombre:** deleted_at.
2. **Multiplicidad:** 0..1.
3. **Tipo:** datetime.
4. **Descripción exacta:**

   > Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


**Clasificación por asociación, sin FK escalar paralela:** tipo_lugar — 312000; equipamiento_declarado — 312100.

### 13.3. Asociaciones completas

Conservar la relación existente de Evaluacion y completar sólo sus roles vacíos; añadir dos clasificaciones en RecursosLogistica. No invertir/recrear por el orden de redacción. Reutilizar Tipo en Clasificacion y conservar su perfil.

#### Asociación 1: AlumnoActaConvocatoria — LugarExamen

**Reutilizar; completar sólo Nombre de rol. Conservar extremos, multiplicidades y descripción.** Paquete propietario: **Evaluacion**.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| AlumnoActaConvocatoria | participaciones_examen | 0..* |
| LugarExamen | lugar_examen | 0..1 |

**Descripción exacta — conservar:**

**Nombre de asociación:** `lugarExamen`.

> Relaciona una participación concreta en convocatoria con el LugarExamen asignado o efectivamente utilizado por dicha participación. Cada AlumnoActaConvocatoria puede relacionarse con cero o un LugarExamen efectivo y un mismo LugarExamen puede conservarse como lugar de cero o múltiples AlumnoActaConvocatoria. El lugar histórico no debe ser sustituido por el lugar previsto del Acta ni modificarse retroactivamente por cambios posteriores en la convocatoria o en sus lugares disponibles.

#### Asociación 2: Tipo — LugarExamen — tipo_lugar

**Añadir Association ordinaria entre las clases existentes.** Paquete propietario: **RecursosLogistica**.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_lugar | 0..1 |
| LugarExamen | lugares_examen_por_tipo | 0..* |

**Descripción exacta — introducir:**

**Nombre de asociación:** `tipoLugar`.

> Clasifica LugarExamen por tipo_lugar mediante Tipo, con uso inicial 312000 y selección contextual admisible. La ausencia no elige valor por defecto ni representa información negativa. La etiqueta no acredita identidad, oficialidad, autorización, capacidad suficiente, disponibilidad o uso efectivo. Aula, sede, centro colaborador o instalación externa son categorías descriptivas, sin convertir el lugar en Centro ni certificar habilitación.

**Uso inicial 312000; opciones junto a esta asociación:**

| Código funcional de Tipo | Significado inicial |
|---|---|
| 3120000001 | aula |
| 3120000002 | sede |
| 3120000003 | centro colaborador |
| 3120000004 | instalación externa |

Aula, sede, centro colaborador e instalación externa son categorías iniciales descriptivas; no un listado fijo/exhaustivo, una habilitación oficial o conversión a Centro. Ausencia no elige valor por defecto.

#### Asociación 3: Tipo — LugarExamen — equipamiento_declarado

**Añadir Association ordinaria entre las clases existentes.** Paquete propietario: **RecursosLogistica**.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Tipo | equipamiento_declarado | 0..* |
| LugarExamen | lugares_examen_por_equipamiento | 0..* |

**Descripción exacta — introducir:**

**Nombre de asociación:** `equipamientoDeclarado`.

> Clasifica LugarExamen por equipamiento_declarado mediante Tipo, con uso inicial 312100 y selección contextual admisible. La ausencia no elige valor por defecto ni representa información negativa. La etiqueta no acredita identidad, oficialidad, autorización, capacidad suficiente, disponibilidad o uso efectivo. Conserva categorías declaradas de equipamiento; no inventario físico, cantidades, reserva o estado de las unidades.

**Uso inicial 312100; opciones junto a esta asociación:**

| Código funcional de Tipo | Significado inicial |
|---|---|
| 3121000001 | ordenadores |
| 3121000002 | proyector |
| 3121000003 | pizarra |
| 3121000004 | material_nautico |

Ordenadores, proyector, pizarra y material náutico son categorías de equipamiento declarado. No inventario, cantidad, estado de unidad, propiedad o disponibilidad acreditada; no recuperar el Json histórico como un tipo nuevo.

Agrupadores no son valores finales o Initial value. Admisión contextual conforme a Configuracion y reglas responsables; sin profundidad, nivel 5 o longitud de código universal. Opciones ampliables sin código por etiqueta y etiquetas repetibles en ramas distintas, con identidad contextual propia. Las clasificaciones no acreditan uso o aptitud.

### 13.4. Contratos y fronteras

#### Identidad y mantenimiento

LugarExamen conserva identidad funcional reutilizable con localización, información y alcance suficientes. No una identidad por convocatoria, Acta, alumno, aula física o etiqueta. El mismo espacio puede ejercer funciones distintas como Centro o LugarPractica sin fusión automática; no herencias entre esas clases o superclase Lugar/Recurso por analogía. Registro autónomo no exige Acta, convocatoria o participación previas ni propiedad universal de Empresa/Centro, código global, coordenadas o dirección postal.

Coincidencia de nombre/dirección no prueba equivalencia; distinguir homónimos y partes funcionales pertinentes con contexto y referencias suficientes. Identidad existente con información incompleta/antigua remite a mantenimiento responsable, sin duplicar o corregir silenciosamente mediante alta. Código no lleva UK global impuesta y no basta para deduplicar. El ámbito de autorización es contextual y no se implementa por un atributo de lugar o una categoría.

#### Información conocida, capacidad, aforo y equipamiento

capacidad_referencia conserva número de personas/plazas conocido para una configuración, que puede ser aproximado. aforo_referencia conserva un límite comunicado con fuente, naturaleza y alcance; no certifica por sí mismo autorización o capacidad admisible para cualquier examen. Ambos int opcionales no negativos, sin cero por desconocimiento o copia automática entre ellos. Pueden coincidir numéricamente sin expresar el mismo hecho. contexto_capacidad debe permitir interpretar a cuál se refiere cada condición, fuente y precisión; no calcular ocupación, plazas libres o suficiencia mediante resta de una cifra genérica. Otras magnitudes o configuraciones simultáneas que necesiten identidad/detalle propio requieren diseño responsable, no se fuerzan a estos enteros.

La variante histórica aforo no se equipara automáticamente a capacidad aproximada ni se convierte en campo obligatorio para todos los lugares. RF-CEN-005/RN-CEN-005 mantiene la adecuación para actividad, organismo, convocatoria, clasificación y condiciones concretas; alta de identidad no exige ejecutar esa validación completa ni acredita resultado favorable. Una etiqueta sede/centro colaborador no prueba designación u oficialidad.

equipamiento_declarado clasifica categorías conocidas y contexto_equipamiento conserva alcance/condiciones descriptivas. No inventario físico, cantidades, unidad, estado, disponibilidad o contrato/reserva implementados por categorías o texto. Esos hechos conservan responsabilidades propias antes de operaciones que los necesiten.

#### Contactos y Fechas propias

La ubicación física o referencia funcional se concentra en Direccion, con suficiencia al registrar el lugar y sin escalar paralelo. contexto_localizacion conserva función y alcance. Direcciones, Email y Telefono son múltiples y opcionales por mecanismo transversal: cada instancia tiene un único elemento asociado; no compartirla con Centro/LugarPractica por coincidencia física ni imponer todos los contactos o uno principal universal. No herencia Contacto, autenticación, consentimiento, verificación o comunicación acreditados por conservar un valor. Enlace localiza fuentes/evidencia conforme al mecanismo documental; documento externo no se modifica y un cambio de contenido en el mismo enlace no exige actuación.

**Justificación específica de fechas_condiciones:** las condiciones conocidas del lugar pueden cambiar de aplicabilidad y los usos anteriores deben poder interpretarse con sus condiciones pertinentes. Por ello se permite conservar inicio/fin propios de esas condiciones generales cuando temporalmente se delimiten; no se incorpora por copiar otro perfil ni como agenda de exámenes. Uso **222924**, padre **220**, y dos hojas junto a la ficha. Cada Fecha necesita condición/episodio, naturaleza, precisión, fuente y contexto suficientes; no una de cada hoja obligatoria, Fecha única por Tipo o comparación de precisiones/episodios incompatibles. Fin ausente no es final abierto conocido o prueba de disponibilidad. Fechas de convocatoria, asignación, Examen o participación pertenecen a sus hechos responsables, no a esta colección.

#### Previsión, oficialidad, asignación individual y utilización

Lugar previsto del Acta/Plantilla, lugares oficiales disponibles de convocatoria, lugar asignado individual y lugar efectivamente utilizado son hechos distintos. El perfil conserva la asociación individual existente **0..1 LugarExamen** con su descripción canónica, sin alterar AlumnoActaConvocatoria. **Su vínculo actual no representa por sí solo ambos hechos cuando asignado y utilizado difieren, sus cambios o su secuencia histórica.** Antes de operaciones que necesiten ambos, deberá resolverse representación verificable de asignación y utilización, con condiciones, tiempos y cambios responsables. No ejecutar esas operaciones sobrescribiendo un único vínculo ni afirmar que un string/Enlace conserva esa estructura. Esta condición ya se explicita en DC-012 y PRC-006 §2.7; no se declara resuelta por el detalle de la identidad del lugar.

La necesidad conceptual N:M oficial **TituloConvocatoriaExamen–LugarExamen** y su posible información propia se mantienen según DOM-003 §8.27 y DC-020 base. No se dibuja una asociación simple definitiva o se inventa una clase intermedia/nombre por el histórico. Antes de operaciones dependientes deben cerrarse responsabilidad, identidad, condiciones oficiales, modificaciones y temporalidad de ese vínculo en sus fuentes responsables. Referencia contextual en la convocatoria no implementa esa relación por texto.

El lugar individual debe corresponder a los lugares válidos de la convocatoria y a sus modificaciones oficiales justificadas cuando procedan; la ubicación física o una hoja Tipo no demuestra esa correspondencia. Sin traslado automático desde Acta/plantilla o copia de previsión a hecho. Vincular un lugar no acredita presentación, asistencia, Resultado, superación o Título. La multiplicidad singular no autoriza perder varios hechos históricos ni generar participaciones ficticias por cada lugar.

#### Conservación, operaciones y límites del perfil

Cambios en nombre, Dirección, condiciones, capacidad, equipamiento o lugares oficiales actuales no reescriben los hechos y fundamentos de usos anteriores. Deben poder recuperarse valores/referencias históricas suficientes independientemente de Auditoria y de la ficha mutable. limites_conservacion, fechas_condiciones, Enlace o timestamps no implementan por sí solos versiones, integridad o evidencia esencial.

Activo describe disponibilidad operativa del registro; no oficialidad, validez funcional o disponibilidad física. Desactivar no borra histórico, revoca designaciones o modifica participaciones en cascada; no informa deleted_at. Los permisos y ámbitos se diseñan por actuación, no por categoria o posesión de un registro.

No operaciones UML, CRUD, datos, FK/UK, ORM, reservas, asignación, validación académica o disponibilidad ejecutada por esta preparación. Antes de operaciones dependientes: identidad/equivalencia, selección contextual, validadores de capacidad/precisión temporal, adecuación para actividad concreta, integridad de referencias y recuperación histórica suficiente, además de las dos representaciones contextuales pendientes expresadas arriba. Estas reservas delimitan capacidades no implementadas; no autorizan usar información esencial insuficiente ni se presentan como soluciones definitivas. La clase completa puede construirse sin afirmar completado todo el subsistema de lugares de examen.

### 13.5. Paquete y diagrama

**RecursosLogistica — conservar la descripción general:**

> Agrupa los clasificadores responsables de recursos físicos, lugares y operaciones logísticas que existen con identidad propia fuera del contexto académico concreto. La asignación o utilización contextual de estos recursos puede pertenecer al paquete funcional correspondiente sin alterar la propiedad conceptual de su identidad.

**Descripción exacta del diagrama DC-020:**

> Vista de LugarExamen como identidad funcional reutilizable, con su clasificación y equipamiento declarados. Distingue el lugar previsto opcional del Acta del lugar propio de cada participación. El Gestor puede cambiar la previsión sin historial obligatorio de esa previsión y sin alterar participaciones o Resultados anteriores. No exige un catálogo exhaustivo de sedes oficiales por convocatoria. Registro y clasificación no acreditan presentación, Resultado, oficialidad o disponibilidad.

Mostrar LugarExamen detallado, AlumnoActaConvocatoria de referencia y Tipo. No recrear clases para distribuir figuras; mover presentaciones si mejora legibilidad sin modificar propietarios. No añadir Centro, LugarPractica, relación oficial pendiente o asociaciones directas de contactos/Fecha/Enlace por las colecciones. Conservar los perfiles cerrados y sus otras apariciones.

### 13.6. Contraste histórico íntegro

**26 entradas distintas:** 13 de LugarExamen, diez de ActaLugarExamen y tres variantes de diagrama. Tablas históricas repetidas no cuentan como entradas nuevas. Siete intenciones de métodos de las fichas y tres variantes de diagrama, **diez nombres/intenciones por clase/contexto**; cero operaciones UML añadidas.

| Clase histórica / variante | Entrada | Tratamiento vigente / límite |
|---|---|---|
| LugarExamen | id | id |
| LugarExamen | tipo_lugar_examen_id | Asociación tipo_lugar, uso 312000, opcional contextual; no FK/nivel universal |
| LugarExamen | codigo | codigo sin UK global impuesta |
| LugarExamen | nombre | nombre e identidad/contexto suficientes |
| LugarExamen | descripcion | descripcion |
| LugarExamen | capacidad | capacidad_referencia int y contexto_capacidad, distinta de aforo y disponibilidad |
| LugarExamen | ubicacion_referencia | Direccion y su referencia_localizacion para ubicación física; contexto_localizacion conserva función y alcance |
| LugarExamen | equipamiento | equipamiento_declarado hacia Tipo 312100 y contexto_equipamiento; no Json ni inventario |
| LugarExamen | observaciones | observaciones |
| LugarExamen | activo | activo, distinto de oficialidad/disponibilidad física |
| LugarExamen | created_at | created_at |
| LugarExamen | updated_at | updated_at |
| LugarExamen | deleted_at | deleted_at |
| ActaLugarExamen | id | No reactivar clase; identidad de la asignación contextual conserva diseño responsable |
| ActaLugarExamen | acta_id | No recuperar asignación global a Acta; previsión y contexto de convocatoria/participación distintos |
| ActaLugarExamen | lugar_examen_id | Identidad LugarExamen reutilizable y asociación individual vigente; no FK histórica |
| ActaLugarExamen | tipo_examen_id | Clasificación de Examen/contexto responsable, no tipo obligatorio del lugar |
| ActaLugarExamen | capacidad_prevista | Capacidad prevista contextual distinta de capacidad/aforo general; no incorporada a la ficha del lugar |
| ActaLugarExamen | observaciones | Contexto de asignación responsable, no observación general automáticamente |
| ActaLugarExamen | activo | Disponibilidad operativa del registro contextual responsable; no vigencia oficial o autorización por bandera |
| ActaLugarExamen | created_at | Timestamp del hecho/registro contextual responsable; no recuperar clase histórica |
| ActaLugarExamen | updated_at | No sustituye historia de asignación/cambios por timestamp |
| ActaLugarExamen | deleted_at | Borrado lógico responsable sin borrar usos históricos |
| LugarExamen — variante de diagrama | aforo | aforo_referencia distinto de capacidad_referencia, con fuente/contexto; no cifra autorizada universal |
| LugarExamen — variante de diagrama | direccion_texto | direcciones por mecanismo transversal; referencia textual no sustituye Direccion verificable cuando proceda |
| ActaLugarExamen — variante de diagrama | fecha_asignacion | Fecha del hecho contextual responsable; no Fecha de condiciones generales ni campo escalar de LugarExamen |

| Clase histórica / variante | Intención de método | Tratamiento |
|---|---|---|
| LugarExamen | estaActivo() | Consulta de activo; no disponibilidad física u oficialidad |
| LugarExamen | puedeAsignarseAActa() | Admisibilidad contextual futura; no reactivar asignación global al Acta |
| LugarExamen | tieneCapacidadDisponible() | Capacidad contextual comparada con demanda/condiciones, sin disponibilidad por cifra genérica |
| LugarExamen | tieneTipoLugarValido() | Selección contextual, sin nivel 5 o categoría obligatoria universal |
| ActaLugarExamen | estaVigente() | Vigencia de asignación/condiciones en hecho responsable; no activo o fin ausente como sustituto |
| ActaLugarExamen | tieneCapacidadDisponible() | Capacidad prevista de asignación distinta de ficha general; no validador ejecutado |
| ActaLugarExamen | tieneTipoExamenValido() | Clasificación contextual del examen, no clasificación obligatoria de LugarExamen |
| LugarExamen — variante de diagrama | tieneAforoSuficiente() | Adecuación contextual de aforo con fuente y condiciones, separada de capacidad aproximada |
| ActaLugarExamen — variante de diagrama | estaActivo() | Estado operativo de registro contextual, sin reactivar clase histórica |
| ActaLugarExamen — variante de diagrama | esAsignacionValida() | Identidad/condiciones/validación responsable de asignación antes de operaciones dependientes |

**Referencias temporales adicionales, no atributos de la ficha:** fecha_inicio y fecha_fin aparecen en validaciones/método estaVigente de ActaLugarExamen; se interpretan como temporalidad del hecho contextual responsable. No se inventan dos atributos históricos de LugarExamen ni se añaden a su ficha. La variante fecha_asignacion figura expresamente en la tabla anterior. Uso histórico 222900 se conserva como antecedente de relaciones de Acta; no se importa para condiciones generales del lugar de examen.

Relaciones_Unificadas y Documentacion-Unificada sustentan identidad, contactos, capacidad y clasificación, además de la antigua asignación global; 03-INVENTARIO-CLASES reconoce ambas clases en sus ámbitos históricos. Diagramas-Clase-Unificadas aporta aforo, direccion_texto, fecha_asignacion y métodos alternativos, que se trazan sin asumir que la ficha resumida los iguala. ApunteCausante/Auditoria siguen sus conceptos responsables; no asociaciones físicas/polimórficas nuevas o permisos de consulta por recuperar esa referencia. La asignación histórica ActaLugarExamen, su UK y FK, Json y nivel obligatorio no se reactivan. La N:M oficial de convocatoria y la distinción asignado/efectivo no quedan implementadas por restaurar esa clase o copiar sus campos a LugarExamen.

### 13.7. Revisión de preparación y siguiente actuación

- [x] Clase completa contrastada con fuentes vigentes y seis familias históricas; 26 entradas y diez intenciones/variantes de métodos trazadas.
- [x] Fichas con defaults y orden de VP, descripciones junto al elemento e identificación por nombres/contexto.
- [x] Una asociación existente preservada y roles vacíos documentados; dos clasificaciones contextuales justificadas.
- [x] Fecha de condiciones generales justificada, con uso/padre/opciones junto a ficha; no Fechas de asignación o Examen en la ficha del lugar.
- [x] Capacidad, aforo y equipamiento declarados separados de disponibilidad; dos representaciones contextuales pendientes explícitas.
- [x] Construcción recibida y contrastada; dos correcciones de correspondencia registradas, sin reconstrucción.
- [x] Contrastar imagen y XMI: nombres, tipos, multiplicidades, iniciales, marcas, roles, propietarios y Documentation/HTML. Completado dentro del alcance del cierre final.
- [x] Comprobar conservación de AlumnoActaConvocatoria y perfiles compartidos, relaciones y apariciones. Completado dentro del alcance del cierre final.
- [x] Revisión formal/global final del perfil actual completada el 2026-11-08; adaptación transversal diferida registrada.

Actuación completada en el cierre final del 2026-11-08: rol y Documentation del diagrama corregidos y contrastados. La continuidad vigente se recoge en el cierre. Estudio mantiene elaboración independiente; siguiente bloque por dependencias e inventario tras cerrar DC-020. No operaciones, datos, código, validación universal de lugares o capacidad histórica declarados implementados por la clase.


## 14. Contraste material y correcciones del perfil actual

**Antecedente resuelto:** las dos correcciones de este apartado se comprueban cerradas en §15; no requieren repetirse.

**2026-11-08 — Construcción de DC-020 contrastada; dos ajustes pendientes del perfil actual.** Fuente **0.3**, guía **1.2**. Los **26 atributos** de LugarExamen coinciden en nombre, tipo, multiplicidad, valor inicial, marcas y Documentation/HTML. Hay **tres asociaciones** y **31 de 32 textos/HTML conformes**. Pendientes: rol **participantes_examen → participaciones_examen** junto a AlumnoActaConvocatoria y actualización de la descripción del diagrama. Base Consolidada; ampliación En elaboración hasta comprobar esos cambios y registrar la revisión formal/global final. La adaptación transversal nueva permanece en el lote diferido acordado.

Evidencia recibida e inspeccionada: **fav(3).xmi**, SHA-256 **a3cf9e2e48da4f0e522b32f20274b3ca877c5e14725f2d24b6361d530b669b6d**, e imagen **DC-020 — LugarExamen efectivo de la participación.jpg**. XMI únicamente leído. La imagen confirma la representación de la clase y relaciones y permite identificar el rol participantes_examen; la Documentation invisible y las marcas se comprueban en el XMI.

El contraste utiliza expresamente el perfil de fuente **0.2/guía 1.1** que el responsable estaba terminando. Este registro añade correcciones de correspondencia con ese mismo perfil; no introduce la mejora transversal nueva como obligación de reconstrucción inmediata. Los atributos ubicacion_referencia, contexto_localizacion y las colecciones existentes se conservan por ahora conforme al acuerdo.

| Alcance | Resultado material |
|---|---|
| Clase y atributos | LugarExamen concreta en RecursosLogistica; 26 atributos, cero operaciones; nombres, tipos, multiplicidades, iniciales, privacidad y marcas conformes |
| Colecciones | Fecha, Direccion, Email, Telefono y Enlace 0..*, Unique/Derived/ReadOnly conformes; cada descripción coincide |
| Marcas técnicas | id ReadOnly/Identificación, created_at ReadOnly y activo=true conformes |
| Relación individual existente | Identidad conservada, propiedad de Evaluacion; 0..1 junto a LugarExamen y 0..* junto a AlumnoActaConvocatoria; rol lugar_examen y Documentation conformes. Falta corregir el otro rol |
| Clasificaciones nuevas | tipo_lugar y equipamiento_declarado, propietarias de RecursosLogistica; roles inversos, multiplicidades y Documentation/HTML conformes, sin composición/agregación |
| Textos y HTML | 31 de 32 conformes: clase, 26 atributos, tres asociaciones y paquete. La descripción del diagrama sigue siendo la antigua |
| Conservación | Frente a fav(2).xmi, las otras 84 clases y 285 asociaciones coinciden como perfiles XML completos; AlumnoActaConvocatoria conserva su ficha |
| Asociaciones inesperadas | Ninguna adicional sobre LugarExamen fuera de las tres previstas |

La comparación de perfiles de clases/asociaciones no certifica identidad de todos los elementos y diagramas del XMI. La revisión no sustituye el límite independiente del XMI antiguo inaccesible de DC-003. No se han invertido, recreado o modificado elementos por la inspección.

### Corrección 1 — Nombre del rol de la asociación individual

**Elemento:** asociación existente **AlumnoActaConvocatoria — LugarExamen**, propiedad de **Academico::Evaluacion**. Seleccionar el **extremo junto a AlumnoActaConvocatoria**.

**Único campo a cambiar:** Nombre de rol, **participantes_examen → participaciones_examen**.

Conservar multiplicidad **0..*** en ese extremo. El extremo junto a LugarExamen conserva **lugar_examen**, multiplicidad **0..1**. Mantener propietario, identidad, Documentation, agregación/navegabilidad y asociación ordinaria. No invertir o recrear la relación ni renombrar la clase. El rol designa participaciones AlumnoActaConvocatoria, no identidades personales genéricas.

### Corrección 2 — Documentation del diagrama DC-020

**Elemento:** el propio diagrama **DC-020 — LugarExamen efectivo de la participación**. Sustituir sólo su **Descripción/Documentation HTML**, que todavía conserva el texto estructural inicial. No es la descripción de LugarExamen, de AlumnoActaConvocatoria o de la asociación.

**Descripción exacta para introducir junto al elemento:**

> Vista de LugarExamen como identidad funcional reutilizable, con su clasificación y equipamiento declarados. Distingue el lugar previsto opcional del Acta del lugar propio de cada participación. El Gestor puede cambiar la previsión sin historial obligatorio de esa previsión y sin alterar participaciones o Resultados anteriores. No exige un catálogo exhaustivo de sedes oficiales por convocatoria. Registro y clasificación no acreditan presentación, Resultado, oficialidad o disponibilidad.

Conservar nombre y distribución del diagrama, figuras y modelo subyacente. Las fichas de clase/atributos y las tres descripciones de asociaciones ya son conformes; no volver a copiarlas por esta corrección.

### Adaptación transversal diferida — no confundir con estas dos correcciones

El criterio y la matriz de contactos del 2026-11-08 siguen vigentes. Tras completar los diagramas pendientes se revisará la duplicidad de localización con Direccion.referencia_localizacion, se homogeneizarán colecciones y se aplicará el vínculo de persona de contacto donde corresponda. Los medios múltiples se conservan en Persona y no se exige temporalidad del puesto. Los perfiles nuevos incorporarán ese criterio al prepararse.

Esta revisión **no declara implementada esa adaptación**, no cambia el perfil de atributos actual de DC-020 ni exige eliminar ubicacion_referencia ahora. Tampoco cierra por arrastre la representación oficial N:M convocatoria–lugar o la conservación diferenciada de asignado y efectivo cuando difieran; mantienen sus condiciones antes de operaciones dependientes.

No cambios de DOM-003 1.36 o DOM-004 1.26 por este contraste. Fuentes normativas y cierres anteriores conservan su alcance. Sin código, datos, publicación, creación de repositorio futuro de entrega o cambio del Gantt/resumen enviados.

### Resultado y siguiente actuación

- [x] Construcción recibida y contrastada contra fuente 0.2/guía 1.1.
- [x] Verificados 26 atributos y 31 de 32 textos/HTML, las propiedades de las tres asociaciones y conservación de perfiles ajenos dentro del alcance comparado.
- [x] Corregir el nombre del rol indicado. Completado y comprobado en el cierre final.
- [x] Actualizar Documentation del diagrama con el texto exacto anterior. Completado y comprobado en el cierre final.
- [x] Comprobar exportación XMI corregida y rol visible en imagen de DC-020. Completado y comprobado en el cierre final.
- [x] Completar y registrar revisión formal DC-000 §19 y global ARQ-000 §21.18 antes del cierre del perfil actual, con la mejora transversal diferida explícita. Completado dentro del alcance del cierre final.

No reconstrucción del diagrama. Conservar todo lo conforme; después de comprobar los dos cambios se determinará el cierre del alcance actual y la continuidad por dependencias/inventario. El siguiente bloque todavía no se selecciona por este registro. El estudio histórico mantiene elaboración independiente.


## 15. Cierre del perfil actual y revisión formal/global final

**2026-11-08 — Perfil actual de DC-020 cerrado y Consolidado dentro de su alcance.** Fuente **0.4**, guía **1.3**: **26 atributos, tres asociaciones y 32 descripciones/HTML conformes**, cero operaciones. Rol **participaciones_examen** y descripción del diagrama corregidos y comprobados. Revisión formal/global final completada. **La adaptación transversal de contactos/localización continúa pendiente en el lote diferido acordado**, sin presentarse como implementada o cubierta por este cierre. La base Consolidada se conserva.

**Evidencia final inspeccionada:** **fav(5).xmi**, SHA-256 **d3543f38d9c68f9b5bca152037e51489c293fd892a45c386d19d5c6364673618**, e imagen **DC-020 — LugarExamen efectivo de la participación(1).jpg**. Los originales sólo se han leído. El sufijo de la copia adjunta no se considera error de nomenclatura del repositorio.

Coinciden los **26 atributos** de LugarExamen: nombres, tipos, multiplicidades, iniciales, privacidad y marcas. Clase concreta de RecursosLogistica, sin operaciones. id ReadOnly/Identificación, created_at ReadOnly, activo=true y colecciones Fecha/Direccion/Email/Telefono/Enlace Unique/Derived/ReadOnly conformes.

Las **tres asociaciones** coinciden en identidad cuando ya existía, extremos, roles, multiplicidades, propietario y Documentation/HTML. La relación individual de Evaluacion conserva **lugar_examen 0..1** junto a LugarExamen y ahora **participaciones_examen 0..*** junto a AlumnoActaConvocatoria. Las clasificaciones tipo_lugar y equipamiento_declarado conservan los roles inversos y propietarios de RecursosLogistica previstos. Sin agregación/composición o asociaciones inesperadas sobre LugarExamen.

**32 textos/HTML conformes:** una clase, 26 atributos, tres asociaciones, un paquete y un diagrama. La Documentation del diagrama ya coincide con el texto objetivo de la ampliación; la imagen muestra el rol corregido. No ajuste material pendiente del perfil construido.

Frente a **fav(3).xmi**, las otras **84 clases y 285 asociaciones** coinciden como perfiles XML completos, incluida la ficha compartida AlumnoActaConvocatoria. La comparación no certifica todos los elementos y diagramas del XMI ni sustituye el límite del XMI antiguo inaccesible de DC-003. La revisión anterior y sus dos incidencias se conservan como antecedentes resueltos por esta evidencia final.

### 15.1. Revisión formal final

| Criterio DC-000 §19 | Resultado | Comprobación |
|---|---|---|
| Fuentes vigentes | Conforme en el alcance actual | Perfil fuente 0.2/guía 1.1 contrastado; DOM-003 1.36, DOM-004 1.26, CU-064/DA-063, PRC-006 y contraste histórico. Acuerdo posterior de aplicación diferida explícito. |
| Modelo único | Conforme | LugarExamen y asociación individual reutilizados; dos clasificaciones nuevas sin copias, ActaLugarExamen o conexiones redundantes. |
| Paquetes propietarios | Conforme | Clase y clasificaciones en RecursosLogistica; relación individual en Evaluacion; Tipo en Clasificacion. |
| Nombres y representación | Conforme | 26 atributos y sus propiedades conformes; participaciones_examen corregido. Identificación documental por nombres y contexto. |
| Asociaciones y multiplicidades | Conforme | Tres asociaciones, rol singular lugar_examen y relaciones de clasificación conformes; sin agregación/composición. |
| Generalizaciones justificadas | No aplicable | No herencia añadida o modificada. |
| Sin persistencia prematura | Conforme | Sin FK/UK/ORM, datos o operaciones ejecutadas; referencias e historia conservan diseño responsable. |
| Omisiones visuales | Conforme | XMI verifica marcas y Documentation invisibles; 84 clases ajenas preservadas dentro del alcance comparado. |
| Documentation suficiente | Conforme | 32 textos/HTML conformes, incluida descripción actualizada del diagrama; dos incidencias resueltas. |
| Markdown–Visual Paradigm | Conforme en el alcance actual | Imagen y XMI corresponden al perfil construido; no se acredita la adaptación transversal que permanece diferida. |
| Índice de familia | Conforme | README refleja cierre del perfil actual, mejora pendiente y selección de DC-023 por dependencias. |

**Resultado: diez criterios conformes dentro del alcance actual y uno no aplicable.**

### 15.2. Revisión global final

| Aspecto ARQ-000 §21.18 | Resultado | Comprobación |
|---|---|---|
| Propósito | Conforme dentro del alcance actual | Identidad reutilizable de lugar de examen y contexto individual singular; no disponibilidad u oficialidad por registro. |
| Alcance | Conforme dentro del alcance actual | 26 atributos, tres asociaciones y 32 textos; cierre limitado al perfil actual y acuerdo de adaptación posterior. |
| Estructura | Conforme dentro del alcance actual | Descripción inicial, fichas completas con defaults/orden de VP, textos y códigos funcionales junto al elemento; cierre en fuente §15/guía §9. |
| Coherencia interna | Conforme dentro del alcance actual | Rol y diagrama corregidos; capacidad y aforo conocidos diferenciados de disponibilidad y adecuación. |
| Coherencia externa | Conforme dentro del alcance actual | Acuerdo de contactos del responsable conservado como mejora pendiente; no declarar el perfil ya adaptado al criterio nuevo. |
| Referencias | Conforme dentro del alcance actual | Fuentes vigentes y seis históricas conservadas; evidencias intermedia/final distinguidas. |
| Enlaces y rutas | Conforme dentro del alcance actual | Fuente–guía con rutas recíprocas del árbol activo; documentos de coordinación en 00-gobierno conservados. |
| Dependencias | Conforme dentro del alcance actual | Usos 312000/312100 y Fecha 222924 con padre 220 y opciones junto a fichas; selección contextual y mecanismos transversales responsables. |
| Terminología | Conforme dentro del alcance actual | Previsto, oficial disponible, asignado, efectivo, capacidad, aforo y contacto personal conservan significados distintos. |
| Pendientes | Conforme dentro del alcance actual | Sin ajustes materiales del perfil actual; mejora transversal y representaciones espaciales responsables pendientes explícitas, sin capacidades declaradas por texto. |
| Ejemplos | Conforme dentro del alcance actual | Tipo sede no acredita oficialidad; equipamiento declarado no es inventario; vínculo individual no prueba presentación o Resultado. |
| Estado | Conforme dentro del alcance actual | Perfil actual Consolidado; adaptación diferida no Consolidada. Estudio 0.3, matriz 0.3 y plan 0.80 siguen En elaboración. |
| Versión | Conforme dentro del alcance actual | Fuente 0.3→0.4, guía 1.2→1.3, estudio 0.2→0.3, matriz 0.2→0.3 y plan 0.79→0.80, identidades preservadas. |
| Fecha de revisión | Conforme dentro del alcance actual | 2026-11-08; evidencia final identificada por nombre y huella, sin mutación del XMI. |
| Trazabilidad | Conforme dentro del alcance actual | Dos correcciones resueltas y 32 textos conformes; otras 84 clases y 285 asociaciones preservadas frente a exportación intermedia. |
| Normas aplicables | Conforme dentro del alcance actual | DC-000 §19 y ARQ-000 §21.18 aplicados al alcance vigente; base ya Consolidada, sin primera consolidación simulada. |
| Estructura activa del repositorio | Conforme dentro del alcance actual | Fuente en 07-diseno/DC; guía en implementacion/visual-paradigm/diagramas-clases; seguimiento y mejora diferida en 00-gobierno. |

### 15.3. Alcance y mejora diferida

Se cierra **el perfil que el responsable estaba terminando**, con sus dos correcciones de correspondencia resueltas. No se cierra la mejora transversal nueva por arrastre. Conforme al acuerdo del 2026-11-08, ubicacion_referencia y la explicación de los contactos se adaptarán junto con los perfiles ya construidos cuando se complete la familia pendiente. Las nueve fichas de colecciones de Persona/Empresa/Centro, el vínculo de persona de contacto y su clasificación permanecen en la matriz; medios múltiples en Persona y sin temporalidad obligatoria del puesto.

Los perfiles nuevos incorporarán ese criterio desde su preparación: evaluar Direccion/Email/Telefono según mecanismo admitido, evitar localizaciones físicas paralelas y resolver personas de contacto cuando sean necesarias. No significa copiar tres colecciones a todas las clases. Si un perfil nuevo necesita el vínculo, deberá prepararse completo con sus fuentes, relaciones y usos de Tipo antes de ordenar construcción.

La relación oficial N:M TituloConvocatoriaExamen–LugarExamen y la representación recuperable de asignado y efectivo cuando difieran mantienen sus condiciones responsables antes de operaciones dependientes. El vínculo singular, contexto_lugares_oficiales, Enlace o timestamps no implementan esas estructuras por texto. El perfil no declara ejecutadas reservas, validación contextual, asignación, disponibilidad o conservación histórica suficiente.

DOM-003 **1.36** y DOM-004 **1.26** no cambian por este cierre; RF-000/DOM-002 conservan revisión global propia. Cierres anteriores, límite histórico de DC-003 y criterios del tutor preservados; código sólo en GitHub y futuro repositorio separado de entrega. Sin publicación, datos, código, repo nuevo o sustitución del Gantt/resumen enviados.

### 15.4. Continuidad

**Siguiente bloque seleccionado: DC-023 — Compatibilidad logística de Buque, Remolque y Vehiculo**, por dependencias e inventario §§15/18/25.8. Buque ya está detallado en DC-011 y su base física en DC-021. **Remolque y Vehiculo** siguen sin atributos u operaciones en el XMI final. Completar esas identidades y condiciones logísticas permite avanzar después hacia la combinación efectiva del Desplazamiento/DC-024. Calendario/DC-019 conserva su bloque y no es requisito para detallar esas identidades.

Fuente activa leída completa: **documentacion/07-diseno/DC-diagramas-clases/DC-023-Compatibilidad-Logistica-de-Buque-Remolque-y-Vehiculo.md**, versión **1.0 Consolidada**, y guía **1.0 Consolidada**. Se toma la fuente del árbol documental activo; una copia antigua de raíz con el mismo nombre no sustituye esa autoridad. La selección no modifica todavía esos documentos ni ordena construir con la guía estructural antigua.

El XMI final confirma las tres clases existentes en RecursosLogistica: Buque con **25 atributos** y cero operaciones; Remolque y Vehiculo con **cero atributos y cero operaciones**. Las dos asociaciones ordinarias **Buque–Remolque** y **Remolque–Vehiculo** ya existen como N:M, con roles vacíos. Reutilizar clases/relaciones y conservar el perfil de Buque; no recrearlas, invertirlas por orden escrito o añadir una compatibilidad directa Buque–Vehiculo.

Preparar las dos clases completas contrastando condiciones técnicas, identidad, clasificación, Fechas, localización, contactos, documentos e histórico con las fuentes vigentes y las seis familias históricas. No declarar una combinación válida por etiquetas, una cifra aislada o por transitividad de compatibilidades; compatibilidad, disponibilidad, asignación y utilización efectiva permanecen diferentes. La combinación usada y su contexto pertenecen a Desplazamiento. No clase relacional de compatibilidad, permiso universal o datos de seguridad por analogía: cualquier diferencia nueva necesita fundamento concreto.

Aplicar desde la preparación el criterio transversal acordado. Direccion ya admite Vehiculo/Remolque; valorar su necesidad y función, sin ubicación física paralela. No extender automáticamente Email/Telefono o persona de contacto por compartir paquete. Si hay una necesidad concreta de contacto personal, preparar su representación completa y conservar medios en Persona, sin fechas obligatorias del vínculo. Las mejoras de Buque ya construido permanecen en el lote diferido salvo diferencia funcional nueva debidamente sustentada.

| Candidato | Decisión por dependencias |
|---|---|
| DC-023 | Seleccionado: Buque ya detallado; Remolque/Vehiculo pendientes de perfil, dos compatibilidades existentes y reutilizables |
| DC-024 | Continuidad logística posterior: combina recursos y participantes en hechos propios; no absorbido por compatibilidad potencial |
| DC-019 | Mantiene calendario y planificación propios; no bloquea el detalle de identidad de recursos |
| Lote transversal | Permanece diferido sobre clases construidas, incluido DC-020; sus criterios se aplican desde ahora a perfiles nuevos |

**Perfil completo de DC-023 todavía no preparado.** Próximo trabajo: contraste de clases completas y redacción de fichas, defaults/orden del editor, sólo cambios/casillas necesarios y descripciones enriquecidas junto a cada elemento. Toda Fecha justificada llevará uso, padre y opciones junto a su ficha. Identificación por nombres, paquetes, extremos y roles. No nuevas cantidades de atributos o códigos fijados por esta selección.


---

## 16. Adaptación de localización y medios propios — Consolidada

La ubicación física o referencia funcional de LugarExamen se conserva mediante Direccion y sus datos pertinentes, incluida referencia_localizacion cuando no exista domicilio postal. Se retira ubicacion_referencia. contexto_localizacion conserva la explicación de función, alcance y diferenciación. La suficiencia para registrar un lugar se comprueba según su contexto; la multiplicidad 0..* no convierte una identidad esencialmente indeterminada en un registro completo.

Las fichas vigentes de direcciones, emails y telefonos contienen las tres Documentation adaptadas y sus clasificaciones existentes. El cierre se acredita con 25 atributos y 31 textos/HTML conformes; detalle de evidencias y revisión final en el registro único de contraste y revisión (referencia de trabajo conservada en federacion-vela; no incluida en esta entrega), §16.

## 17. Previsión del Acta y trazabilidad de datos — 2026-11-22

El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio.

### Asociación Acta — LugarExamen: lugar previsto

Reutilizar ambas clases. Asociación ordinaria, sin agregación ni composición. Propietario: Actas. Nombre: `lugarExamenPrevisto`.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| LugarExamen | lugar_examen_previsto | 0..1 |
| Acta | actas_con_prevision | 0..* |

**Documentation exacta:**

> Relaciona un Acta con el LugarExamen que sirve como previsión organizativa. Cada Acta puede tener cero o un lugar previsto y un LugarExamen puede ser previsto por cero o múltiples Actas. El Gestor puede establecer, cambiar o retirar esta previsión sin obligación de conservar sus valores anteriores. La relación no asigna lugares a participaciones individuales ni modifica sus lugares o Resultados.

### Correspondencia con el ERD

| Persistencia | Elemento de origen | Fuente responsable |
|---|---|---|
| lugares_examen | Clase LugarExamen; perfil vigente de 25 atributos, con cinco colecciones derivadas | DC-020 §16 |
| lugares_examen_equipamientos | Asociación equipamientoDeclarado entre LugarExamen y Tipo, N:M | DC-020; no clase nueva |
| alumnos_acta_convocatorias.lugar_examen_id | Asociación lugarExamen entre AlumnoActaConvocatoria y LugarExamen | DC-020/DC-012 |
| actas.lugar_examen_previsto_id | Asociación lugarExamenPrevisto entre Acta y LugarExamen | Decisión funcional de 22/11/2026; ampliación DC-020 |

Las referencias de navegación clase–ERD y ERD–clase representan la misma correspondencia. No duplican asociaciones UML ni claves externas. CU-064 y DA-063 justifican el registro y la reutilización; CU-009 la previsión inicial; CU-061/DA-060 su mantenimiento; CU-016/PRC-006 la participación individual.

El perfil vigente conserva 25 atributos y las tres asociaciones existentes. Se añade una cuarta asociación con Acta; los recuentos anteriores describen sus cierres históricos. Los apartados de base inicial que excluían Acta y diferían obligatoriamente convocatoria–sedes quedan superados en esos puntos. Construcción y contraste de esta ampliación pendientes.
