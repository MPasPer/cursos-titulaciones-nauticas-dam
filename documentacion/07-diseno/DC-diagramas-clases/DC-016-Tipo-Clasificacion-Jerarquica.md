# DC-016 — Tipo y clasificación jerárquica

**Descripción:** Define la vista estructural de Tipo como mecanismo central y único de clasificación jerárquica del dominio, mediante una relación autorreferenciada padre–hijos de profundidad abierta y sin recuperar Grupo, Subgrupo ni una taxonomía histórica rígida.

**Entrega provisional para revisión del tutor — no definitiva.**

## Índice

1. [Alcance](#1-alcance)
2. [Clase y atributos](#2-clase-y-atributos)
3. [Asociaciones](#3-asociaciones)
4. [Contratos y restricciones](#4-contratos-y-restricciones)
5. [Catálogos del perfil](#5-catálogos-del-perfil)
6. [Correspondencia y verificación](#6-correspondencia-y-verificación)

| Campo | Valor |
|---|---|
| Identificador | DC-016 |
| Versión | 1.1 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance

Perfil de Tipo, en Clasificacion, con 9 atributos propios. Las clases relacionadas conservan sus perfiles responsables. El diseño documentado y su realización técnica tienen verificaciones diferenciadas.

## 2. Clase y atributos

### 2.1. Tipo

> Representa un nodo del mecanismo central de clasificación jerárquica y reutilizable del dominio. Puede actuar como raíz, agrupador, nodo intermedio o valor admisible según las reglas aplicables al elemento asociado y se organiza mediante una relación autorreferenciada opcional con un Tipo padre y cero o múltiples Tipos hijos. La profundidad no es universal ni fija, y la jerarquía no se deduce del codigo ni requiere clases Grupo o Subgrupo.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 1 | — | — |
| nombre | string | 1 | — | — |
| orden | int | 1 | 0 | — |
| descripcion | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

### 2.2. id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

### 2.3. codigo

> Referencia funcional textual única de Tipo, independiente de su identificador interno, profundidad, padre y orden. Conserva ceros iniciales y no se interpreta por prefijos. Sólo puede recodificarse mediante una actuación autorizada con correspondencia e histórico; no se reutiliza para otro significado.

### 2.4. nombre

> Denominación legible del nodo en su contexto de clasificación. Puede repetirse en ramas distintas con significados propios; no identifica globalmente el registro ni permite duplicar la misma opción dentro de su ámbito funcional.

### 2.5. orden

> Posición relativa no negativa para presentar nodos bajo un mismo padre, o entre raíces. No define identidad, jerarquía, prioridad funcional o seleccionabilidad. Admite empates; a igualdad de orden se utiliza el identificador interno como desempate estable.

### 2.6. descripcion

> Explicación funcional del nodo y de las distinciones necesarias para entenderlo en su contexto. No contiene instrucciones ejecutables ni sustituye las reglas de selección, origen, protección o extensión aplicables. Se informa cuando sea necesaria para interpretar el significado sin ambigüedad.

### 2.7. activo

> Indica la disponibilidad operativa del nodo para nuevas actuaciones según las reglas de su uso. Se crea activo por defecto; desactivarlo conserva identidad, estructura e interpretación histórica. Estar activo no concede autorización, función de valor o seleccionabilidad universal ni cambia automáticamente a sus descendientes.

### 2.8. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

### 2.9. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

### 2.10. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad se indica junto a la clase de su extremo.

### 3.1. jerarquiaTipos

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | padre | 0..1 |
| Tipo | hijos | 0..* |

> Relaciona cada Tipo con su padre jerárquico opcional y con sus posibles hijos. Cada Tipo puede disponer de cero o un padre y de cero o múltiples hijos. La relación constituye la estructura del árbol de clasificación y permite profundidad variable, sin imponer niveles fijos, sin codificar la jerarquía mediante el codigo y sin introducir Grupo o Subgrupo como clases activas.

## 4. Contratos y restricciones

- codigo es texto obligatorio no vacío y único en el catálogo, incluidos nodos inactivos o eliminados lógicamente; no se reutiliza una referencia retirada para otro significado. Puede ser numérico o textual y no determina padre, nivel o selección. La recodificación excepcional requiere autorización, correspondencia e impacto; por ello codigo no se marca Read Only universal.
- nombre es obligatorio y comprensible. Repetir Pendiente en ramas diferentes es válido; duplicar la misma opción en su ámbito no. Conforme a CU-053 §2, no imponer una UK física universal por nombre ni por nombre/padre: el ámbito funcional lo define el uso, no sólo la proximidad visual. Normalización, comparación y controles de duplicidad se concretarán antes de persistir.
- descripcion es opcional estructuralmente; debe informarse cuando el significado, uso o fuente lo requieran. No se compensa un contexto insuficiente inventando una descripción o admitiendo cualquier opción.
- orden es un entero no negativo, inicial 0, relativo a hermanos o raíces. La decisión 0 como valor neutro y el desempate por id son diseño de presentación de este perfil, no una regla atribuida retrospectivamente al histórico. El dato inicial concreto puede indicar otros órdenes; el orden no constituye prioridad o calificación.
- La asociación padre [0..1]/hijos [0..*] admite varias raíces; debe impedir autopadre y ciclos de cualquier longitud. Reparentar requiere valorar todos los descendientes y usos/anclajes afectados. Un nodo no se recodifica por moverse; no se crean agrupadores de relleno.
- La disponibilidad no se propaga automáticamente a hijos ni redefine hechos previos. El contexto decide la disponibilidad requerida del recorrido o anclaje; no se deduce una política global de una única bandera.
- Cada uso identifica anclaje efectivo, modo, función y condiciones. Ser hoja o estar activo no basta; un agrupador vacío no pasa a ser valor. Los nodos con descendientes sólo se seleccionan cuando el uso los admite. Datos esenciales indeterminados impiden afirmar admisibilidad.
- Eliminar lógicamente tampoco habilita retirar referencias necesarias. Comprobar dependencias presentes e históricas, padre/hijos y anclajes; no cascadas de borrado o desactivación por rutina. updated_at y Auditoria no reconstruyen por sí solos los nombres/códigos/ramas aplicados antes.

## 5. Catálogos del perfil

La selección de Tipo se resuelve por uso y Configuracion efectiva, diferenciada de los permisos de acceso. Los siguientes códigos documentales no acreditan carga de datos.

Los significados y usos se conservan junto a las descripciones de los elementos y en DOM-004/DC-031; no se incorpora otro catálogo por esta ficha.

## 6. Correspondencia y verificación

Las descripciones de la clase, sus 9 atributos y 1 asociaciones presentes en `cursos.xmi` coinciden con las fichas fuente. Los tipos, multiplicidades y propiedades de la tabla se han leído de esa exportación; esta revisión no certifica el ERD, SQL, ejecución de validadores o imágenes actualizadas.

No se requiere modificar estas clases por su transferencia documental.
