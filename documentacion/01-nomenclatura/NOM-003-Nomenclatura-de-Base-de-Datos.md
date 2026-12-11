# NOM-003 — Nomenclatura de base de datos

| Campo                       | Valor                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |
|-----------------------------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Nomenclatura de base de datos                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| **Identificador**           | `NOM-003`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| **Versión**                 | 1.1                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |
| **Estado**                  | Consolidado                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| **Fecha de creación**       | 2026-08-08                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |
| **Última revisión**         | 2026-10-14 |
| **Descripción**             | Establece las convenciones utilizadas para identificar y nombrar los elementos del modelo relacional y físico de base de datos del proyecto, así como los criterios de correspondencia con el modelo UML y otros ámbitos técnicos relacionados.                                                                                                                                                                                                                                                                                                                                                                                                      |
| **Documentos relacionados** | [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md) · [NOM-001 — Nomenclatura documental](NOM-001-Nomenclatura-Documental.md) · [NOM-002 — Nomenclatura de diseño y UML](NOM-002-Nomenclatura-de-Diseno-y-UML.md) · [DOM-000 — Mapa del dominio](../02-dominio/DOM-000-Mapa-Dominio.md) · [DOM-001 — Glosario del dominio](../02-dominio/DOM-001-Glosario-Dominio.md) · [DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md) · [DOM-003 — Modelo conceptual del dominio](../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md) |
| **Dependencias**            | [NOM-000 — Nomenclatura general del proyecto](NOM-000-Nomenclatura-General.md) · [NOM-001 — Nomenclatura documental](NOM-001-Nomenclatura-Documental.md) · [NOM-002 — Nomenclatura de diseño y UML](NOM-002-Nomenclatura-de-Diseno-y-UML.md)                                                                                                                                                                                                                                                                                                                                                                                                         |
| **Palabras clave**          | nomenclatura, base de datos, SQL, tablas, columnas, claves, índices, constraints, relaciones, polimorfismo, Visual Paradigm                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |

---

## Índice

1. [Propósito del documento](#1-propósito-del-documento)
2. [Principios de nomenclatura de base de datos](#2-principios-de-nomenclatura-de-base-de-datos)
3. [Ámbito de aplicación](#3-ámbito-de-aplicación)
4. [Relación entre dominio, UML y modelo relacional](#4-relación-entre-dominio-uml-y-modelo-relacional)
5. [Bases de datos y esquemas](#5-bases-de-datos-y-esquemas)
6. [Tablas](#6-tablas)
7. [Tablas asociativas](#7-tablas-asociativas)
8. [Columnas](#8-columnas)
9. [Claves primarias](#9-claves-primarias)
10. [Claves foráneas](#10-claves-foráneas)
11. [Restricciones únicas](#11-restricciones-únicas)
12. [Restricciones de comprobación](#12-restricciones-de-comprobación)
13. [Índices](#13-índices)
14. [Índices polimórficos](#14-índices-polimórficos)
15. [Relaciones polimórficas](#15-relaciones-polimórficas)
16. [Campos técnicos estándar](#16-campos-técnicos-estándar)
17. [Borrado lógico](#17-borrado-lógico)
18. [Valores por defecto y nulabilidad](#18-valores-por-defecto-y-nulabilidad)
19. [Restricciones y reglas de integridad](#19-restricciones-y-reglas-de-integridad)
20. [Nomenclatura de constraints](#20-nomenclatura-de-constraints)
21. [Vistas](#21-vistas)
22. [Procedimientos y funciones](#22-procedimientos-y-funciones)
23. [Triggers](#23-triggers)
24. [Secuencias y mecanismos de generación](#24-secuencias-y-mecanismos-de-generación)
25. [Tablas y elementos técnicos](#25-tablas-y-elementos-técnicos)
26. [Particionamiento](#26-particionamiento)
27. [Correspondencia con UML](#27-correspondencia-con-uml)
28. [Correspondencia con frameworks y ORM](#28-correspondencia-con-frameworks-y-orm)
29. [Elementos externos y nomenclatura impuesta](#29-elementos-externos-y-nomenclatura-impuesta)
30. [Tratamiento de excepciones](#30-tratamiento-de-excepciones)
31. [Aplicación en Visual Paradigm](#31-aplicación-en-visual-paradigm)
32. [Ejemplos de aplicación](#32-ejemplos-de-aplicación)
33. [Resumen de convenciones](#33-resumen-de-convenciones)
34. [Referencias relacionadas](#34-referencias-relacionadas)

---

## 1. Propósito del documento

`NOM-003` establece las convenciones utilizadas para identificar y nombrar los elementos pertenecientes al modelo relacional y físico de base de datos del proyecto.

Su finalidad es disponer de una nomenclatura:

* clara;
* coherente;
* previsible;
* mantenible;
* técnicamente válida;
* suficientemente independiente de un framework concreto;
* y trazable respecto del modelo UML.

La norma deberá permitir que una persona que conozca las reglas del proyecto pueda reconocer razonablemente la naturaleza y finalidad de los principales elementos de base de datos a partir de sus nombres.

### 1.1. Objetivo

Los objetivos principales de `NOM-003` son:

* establecer convenciones homogéneas para bases de datos y esquemas;
* definir la nomenclatura de tablas y columnas;
* establecer la nomenclatura de claves primarias y foráneas;
* establecer la nomenclatura de índices;
* diferenciar índices ordinarios de índices asociados a relaciones polimórficas;
* definir la nomenclatura de restricciones únicas;
* definir la nomenclatura de restricciones de comprobación;
* establecer criterios nominales para las relaciones polimórficas;
* definir el tratamiento nominal de campos técnicos estándar;
* establecer convenciones para otros elementos relacionales y físicos incluidos en su ámbito;
* mantener trazabilidad entre UML y persistencia;
* diferenciar las convenciones de base de datos de las convenciones propias de frameworks, ORM y lenguajes de programación;
* establecer criterios reproducibles para representar el modelo de datos mediante Visual Paradigm;
* y proporcionar una base estable para migraciones, modelos ORM, generación de DDL y demás mecanismos técnicos que utilicen el modelo de persistencia.

`NOM-003` determina cómo deben nombrarse y representarse nominalmente los elementos de persistencia cuando existan.

No determina por sí misma:

* qué conceptos del dominio deben persistirse;
* qué tablas deben existir;
* qué atributos deben convertirse en columnas;
* qué asociaciones deben materializarse mediante claves foráneas;
* qué estrategia de persistencia debe aplicarse a una jerarquía;
* ni qué estructuras físicas concretas necesita el sistema.

Estas decisiones deberán proceder del dominio, de las reglas de negocio y del diseño de datos correspondientes.

### 1.2. Relación con NOM-000

`NOM-003` especializa para el ámbito de base de datos los principios generales definidos en `NOM-000`.

Por tanto, deberá respetar especialmente:

* claridad;
* coherencia;
* previsibilidad;
* estabilidad;
* ausencia de ambigüedad;
* adecuación al contexto;
* mantenibilidad;
* fundamentación;
* y trazabilidad.

Cuando exista una regla específica en `NOM-003`, esta constituirá la fuente principal para la nomenclatura del elemento de base de datos correspondiente.

Las decisiones sobre la existencia, significado, responsabilidad e integridad de los elementos de persistencia deberán proceder de las fuentes responsables correspondientes.

`NOM-003` aplicará posteriormente las convenciones nominales establecidas para cada tipo de elemento.

### 1.3. Relación con NOM-001

`NOM-001` gobierna la representación documental de esta norma y del resto de documentación asociada al diseño de persistencia.

Por tanto, `NOM-003` deberá respetar las convenciones de `NOM-001` para:

* identificador;
* nombre físico;
* cabecera;
* versión;
* estado;
* referencias;
* enlaces;
* documentos relacionados;
* y dependencias.

### 1.4. Relación con NOM-002

`NOM-002` gobierna la nomenclatura de los elementos UML.

`NOM-003` gobierna la nomenclatura del modelo relacional y físico.

La existencia de una relación entre ambos ámbitos no implica equivalencia automática.

Por tanto:

* una clase no implica necesariamente una tabla;
* un atributo UML no implica necesariamente una columna;
* una asociación no implica necesariamente una clave foránea;
* una jerarquía de generalización no determina por sí sola una estrategia de persistencia;
* una composición UML no determina automáticamente una regla física de borrado;
* y una clase de asociación no implica necesariamente una tabla con una estructura concreta.

Cuando exista correspondencia directa deberá mantenerse una transformación suficientemente previsible.

Cuando exista una correspondencia entre ambos modelos:

* `NOM-002` gobernará la nomenclatura y representación nominal del elemento UML;
* `NOM-003` gobernará la nomenclatura y representación nominal del elemento relacional o físico;
* y el diseño de datos determinará la transformación existente entre ambos.

La nomenclatura no deberá utilizarse para decidir artificialmente dicha transformación.

### 1.5. Independencia respecto de frameworks

Las convenciones de `NOM-003` deberán definir primero una base de datos coherente por sí misma.

No deberán depender exclusivamente de convenciones automáticas de:

* Laravel;
* Eloquent;
* Hibernate;
* JPA;
* Room;
* u otros ORM o frameworks.

Cuando una convención propia de un framework resulte compatible con el diseño y mejore la mantenibilidad podrá adoptarse.

La adopción deberá considerarse una decisión consciente del proyecto y no una consecuencia automática del framework.

La compatibilidad con las convenciones de un framework podrá considerarse una ventaja cuando no perjudique:

* el significado del modelo;
* la integridad de los datos;
* la claridad de la nomenclatura;
* la independencia tecnológica razonable;
* ni las convenciones establecidas por esta norma.

La comodidad de generación automática no deberá utilizarse por sí sola para redefinir una estructura o denominación del modelo de datos.

### 1.6. Contenido fuera del alcance

`NOM-003` no establecerá las convenciones específicas correspondientes a:

* clases PHP;
* modelos Eloquent;
* entidades Java;
* clases o estructuras Kotlin;
* repositorios;
* servicios;
* controladores;
* nombres físicos de archivos de migración;
* nombres de métodos ORM;
* endpoints;
* recursos API;
* componentes Android;
* ni otros elementos cuya nomenclatura pertenezca a un ámbito tecnológico diferente.

Cuando exista una norma especializada para alguno de estos ámbitos, dicha norma será responsable de sus convenciones específicas.

Mientras no exista una norma especializada deberán aplicarse:

* los principios generales de `NOM-000`;
* las convenciones oficiales de la tecnología correspondiente;
* y las decisiones específicas adoptadas por el proyecto cuando resulten necesarias.

La ausencia de una norma especializada no trasladará automáticamente estas convenciones al ámbito de `NOM-003`.

Podrán incluirse ejemplos de correspondencia cuando resulten útiles para explicar la relación entre persistencia e implementación, pero dichos ejemplos no constituirán automáticamente reglas para las capas tecnológicas correspondientes.

---

## 2. Principios de nomenclatura de base de datos

La nomenclatura de base de datos deberá permitir reconocer los elementos del modelo sin depender únicamente de la herramienta utilizada para visualizarlos.

Los nombres deberán continuar siendo comprensibles al consultar directamente:

* diagramas;
* definición SQL;
* herramientas de administración;
* consultas;
* logs;
* migraciones;
* código de persistencia;
* y documentación técnica.

### 2.1. Convención general

Como convención general, los nombres técnicos controlados por el proyecto utilizarán:

**`snake_case`**

cuando representen elementos para los que no exista una regla especializada diferente.

Esta convención se aplicará, entre otros, a:

* tablas;
* columnas;
* bases de datos cuando corresponda;
* esquemas;
* vistas;
* procedimientos;
* funciones;
* triggers;
* secuencias;
* y componentes descriptivos de constraints e índices.

Ejemplos de aplicación de la convención:

* `tipos`
* `numero_registro`
* `empresa_id`
* `numero_expediente`
* `fecha_inicio`

La forma concreta dependerá además de la regla especializada aplicable al tipo de elemento, por ejemplo singular o plural, prefijos de constraints o sufijo `_id`.

### 2.2. Uso de minúsculas

Los nombres técnicos de base de datos se escribirán normalmente en minúsculas.

Se evitarán formas como:

* `Persona`
* `NUMERO_REGISTRO`
* `fechaNacimiento`
* `Empresa_Id`

cuando se trate de elementos controlados por el proyecto.

La utilización sistemática de minúsculas reduce diferencias de interpretación entre herramientas, sistemas operativos y motores de base de datos.

### 2.3. Separación mediante guion bajo

Cuando un nombre esté formado por varias palabras se utilizará:

`_`

como separador.

Ejemplos:

* `numero_registro`
* `codigo_postal`
* `titulo_practica`
* `numero_acta`
* `fecha_inicio`

No se utilizarán normalmente:

* espacios;
* guiones medios;
* puntos;
* ni concatenación mediante cambios de mayúscula.

### 2.4. Caracteres

Los nombres técnicos no utilizarán:

* acentos;
* `ñ`;
* diéresis;
* espacios;
* ni caracteres especiales innecesarios.

Ejemplos:

| Concepto      | Representación técnica |
|---------------|------------------------|
| Dirección     | `direccion`            |
| Año académico | `anio_academico`       |
| Número        | `numero`               |
| Configuración | `configuracion`        |

Esta normalización afecta únicamente al nombre técnico.

La documentación deberá conservar la ortografía correcta.

### 2.5. Nombres significativos

Los nombres deberán describir suficientemente el elemento representado.

Se evitarán nombres genéricos como:

* `datos`
* `info`
* `tabla1`
* `campo1`
* `valor`
* `auxiliar`

cuando exista una denominación más precisa.

Los términos genéricos podrán utilizarse cuando formen parte de un concepto definido y no constituyan únicamente una denominación temporal.

### 2.6. Abreviaturas

Las abreviaturas deberán evitarse cuando reduzcan la claridad.

Por ejemplo, se preferirá:

`numero_documento`

frente a:

`num_doc`

cuando la abreviación reduzca innecesariamente la claridad.

Las abreviaturas podrán utilizarse cuando:

* estén ampliamente reconocidas;
* formen parte de un estándar;
* sean propias del dominio;
* sean necesarias por interoperabilidad;
* o estén definidas explícitamente por el proyecto.

### 2.7. Siglas

Las siglas incluidas dentro de nombres `snake_case` se escribirán normalmente en minúsculas.

Ejemplos:

* `api`
* `url`
* `pdf`
* `dni`
* `nif`
* `xml`

Dentro de nombres compuestos:

* `api_externa`
* `url_documento`
* `archivo_pdf`
* `numero_dni`
* `documento_xml`

Cuando deba conservarse literalmente una denominación externa, podrá utilizarse la forma exigida por dicha fuente en el contexto de interoperabilidad correspondiente.

### 2.8. Palabras reservadas

Se evitarán nombres que coincidan con palabras reservadas del sistema gestor cuando exista una alternativa clara.

No se dependerá de delimitadores o caracteres de escape para utilizar de forma ordinaria nombres que puedan provocar conflictos.

Cuando el término canónico de un concepto del dominio produzca una representación técnica que coincida con una palabra reservada del sistema gestor, deberá buscarse para el elemento físico una denominación técnica suficientemente precisa que:

* evite el conflicto;
* conserve el significado;
* y mantenga una correspondencia trazable con el concepto original.

La necesidad de adaptar el nombre físico no deberá utilizarse para modificar el término canónico establecido por el dominio.

### 2.9. Longitud

Los nombres deberán ser suficientemente descriptivos sin convertirse en expresiones excesivamente largas.

La brevedad no tendrá prioridad sobre la claridad.

Cuando un nombre de constraint o índice pueda superar límites técnicos del sistema gestor, deberá aplicarse una abreviación controlada y previsible.

No se utilizarán abreviaciones arbitrarias diferentes para el mismo concepto.

### 2.10. Estabilidad

Un nombre físico deberá mantenerse estable mientras continúe representando correctamente el mismo elemento.

Cuando un elemento todavía no haya generado dependencias técnicas consolidadas podrán realizarse cambios para:

* corregir inconsistencias;
* unificar convenciones;
* eliminar ambigüedades;
* mejorar la correspondencia con el modelo;
* o adaptar el nombre a una decisión de diseño revisada.

Cuando el elemento sea utilizado por:

* implementaciones;
* migraciones;
* consultas;
* APIs;
* integraciones;
* procesos de sincronización;
* informes;
* o cualquier otro elemento asociado;

un cambio de nombre deberá analizar su impacto y realizarse mediante el mecanismo de migración correspondiente.

La estabilidad no deberá utilizarse como justificación para conservar indefinidamente una nomenclatura incorrecta, pero el coste de cambio deberá aumentar el nivel de análisis necesario.

### 2.11. Independencia semántica

El nombre de un elemento deberá expresar su significado y no únicamente su implementación.

Por ejemplo, una tabla no deberá denominarse:

`tabla_personas`

únicamente para señalar que es una tabla.

El contexto de base de datos ya expresa el tipo de elemento.

Se preferirá una denominación centrada en el concepto.

### 2.12. Prefijos funcionales

No se utilizarán prefijos generales para todas las tablas o columnas como:

* `tbl_`
* `col_`
* `tb_`
* `t_`

únicamente para identificar el tipo físico del elemento.

Sí se utilizarán prefijos especializados cuando la propia norma los establezca para elementos cuyo nombre necesite expresar su naturaleza.

Entre ellos:

* `pk`
* `fk`
* `uk`
* `chk`
* `idx`
* `idxp`

Estos prefijos se desarrollarán en los apartados correspondientes.

---

## 3. Ámbito de aplicación

`NOM-003` se aplicará a los elementos de base de datos creados y controlados por el proyecto.

La norma abarcará tanto el modelo lógico como, cuando corresponda, su representación física.

### 3.1. Bases de datos

Comprenderá las convenciones necesarias para nombrar:

* bases de datos;
* catálogos;
* esquemas;
* y otras agrupaciones equivalentes cuando sean utilizadas.

### 3.2. Tablas

Comprenderá:

* tablas de entidades;
* tablas asociativas;
* tablas de catálogo;
* tablas técnicas;
* tablas históricas;
* tablas de auditoría;
* y cualquier otra tabla controlada por el proyecto.

### 3.3. Columnas

Comprenderá:

* columnas de datos;
* identificadores;
* claves foráneas;
* campos de auditoría temporal;
* campos de borrado lógico;
* discriminadores;
* campos polimórficos;
* códigos externos;
* y demás columnas persistentes.

### 3.4. Claves y restricciones

Comprenderá:

* claves primarias;
* claves foráneas;
* restricciones únicas;
* restricciones de comprobación;
* restricciones de nulabilidad cuando deban documentarse;
* y demás mecanismos de integridad.

### 3.5. Índices

Comprenderá:

* índices ordinarios;
* índices únicos cuando se representen como índices;
* índices compuestos;
* índices asociados a claves foráneas;
* índices polimórficos;
* y otros índices creados explícitamente por el proyecto.

### 3.6. Objetos adicionales

Cuando estos elementos formen parte del modelo físico controlado por el proyecto, `NOM-003` será también aplicable a:

* vistas;
* vistas materializadas;
* procedimientos;
* funciones;
* triggers;
* eventos;
* secuencias;
* particiones;
* y otros objetos del motor.

### 3.7. Modelo lógico

Las convenciones se aplicarán al modelo lógico cuando este represente estructuras de datos independientes de detalles específicos del sistema gestor.

El modelo lógico podrá servir como base para una representación física, pero no deberá confundirse con ella.

Las convenciones comunes deberán mantenerse previsibles entre ambos niveles cuando exista correspondencia.

### 3.8. Modelo físico

El modelo físico podrá incorporar características específicas del sistema gestor utilizado, por ejemplo:

* MySQL;
* MariaDB;
* u otro motor adoptado por el proyecto.

Las reglas específicas del motor deberán distinguirse de las convenciones generales de `NOM-003` cuando exista riesgo de confusión.

Una característica propia de un motor no deberá convertirse automáticamente en una convención general del proyecto.

### 3.9. Elementos generados por herramientas

Cuando Visual Paradigm, un ORM, una migración o un sistema gestor genere automáticamente un nombre, deberá comprobarse si cumple las convenciones definidas por el proyecto.

Cuando el nombre sea controlable por el proyecto deberá normalizarse.

Cuando sea estrictamente interno a la herramienta y no deba modificarse podrá mantenerse como excepción técnica.

---

## 4. Relación entre dominio, UML y modelo relacional

El proyecto distinguirá entre:

**concepto de dominio → representación UML → representación relacional → representación física**

Cada nivel tiene una responsabilidad distinta.

La correspondencia entre ellos deberá ser reconocible cuando exista relación directa, pero no deberá forzarse una equivalencia que distorsione el modelo.

### 4.1. Dominio como origen semántico

Las fuentes de dominio determinan el significado funcional de los conceptos y sus relaciones.

Cuando un concepto necesite persistencia, el diseño de datos deberá conservar su significado sin utilizar una decisión física de base de datos para redefinirlo.

En particular:

* `DOM-001` establece el vocabulario y los términos canónicos;
* `DOM-002` establece las reglas de negocio;
* `DOM-003` establece las relaciones, responsabilidades y cardinalidades conceptuales;
* y el diseño de datos determina cómo deben persistirse cuando corresponda.

`NOM-003` aplicará posteriormente las convenciones nominales a los elementos relacionales y físicos resultantes.

### 4.2. UML como representación conceptual y de diseño

El modelo UML representa:

* clases;
* atributos;
* asociaciones;
* generalizaciones;
* composiciones;
* restricciones;
* y otros elementos del diseño.

Estas estructuras no tienen una transformación única hacia base de datos.

La persistencia deberá diseñarse explícitamente conforme a las necesidades del dominio, la integridad requerida y el modelo de datos correspondiente.

### 4.3. Modelo relacional

El modelo relacional representa la información mediante elementos como:

* relaciones o tablas;
* atributos o columnas;
* claves;
* restricciones;
* y dependencias entre datos.

El modelo relacional deberá expresar correctamente la estructura necesaria para conservar la información y sus reglas de integridad.

### 4.4. Modelo físico

El modelo físico incorpora decisiones concretas del sistema gestor, como:

* tipos SQL;
* longitudes;
* precisión;
* índices;
* almacenamiento;
* particionamiento;
* generación de identificadores;
* y otras capacidades propias del motor.

Estas decisiones deberán mantenerse separadas de la semántica conceptual cuando sea necesario.

### 4.5. Clase y tabla

Una clase UML no implica automáticamente una tabla.

Una clase podrá:

* no persistirse;
* persistirse parcialmente;
* corresponder a varias tablas;
* compartir persistencia con otras clases;
* representar únicamente comportamiento;
* o transformarse mediante otra estrategia.

Del mismo modo, una tabla técnica podrá no disponer de una clase UML equivalente.

### 4.6. Atributo y columna

Un atributo UML no implica automáticamente una columna.

Un atributo podrá:

* ser derivado;
* calcularse;
* componerse;
* no persistirse;
* o requerir varias columnas.

Una columna también podrá existir sin atributo UML equivalente cuando responda a una necesidad física o técnica.

### 4.7. Asociación y clave foránea

Una asociación UML no implica automáticamente una clave foránea física.

Cuando una relación se implemente mediante una FK, la columna y la restricción deberán seguir las reglas de `NOM-003`.

El modelo UML seguirá representando la relación mediante su asociación correspondiente.

Por ejemplo:

Clase UML:

`Acta`

relacionada con:

`Empresa`

podrá transformarse en una columna:

`empresa_id`

si el diseño relacional determina que esa es la solución adecuada.

### 4.8. Relación muchos a muchos

Una relación muchos a muchos UML podrá transformarse en:

* una tabla asociativa simple;
* una entidad asociativa con identidad propia;
* varias relaciones;
* o cualquier otra solución apropiada.

La existencia de una tabla intermedia no obliga a que exista una clase equivalente si la tabla responde únicamente a una necesidad relacional.

### 4.9. Herencia

Una jerarquía UML no determina automáticamente la estrategia relacional.

La estrategia de persistencia deberá establecerse mediante el diseño de datos cuando la jerarquía necesite persistirse.

`NOM-003` no establece una estrategia única de herencia; determina cómo deberán nombrarse los elementos relacionales resultantes una vez adoptada la estrategia.

### 4.10. Agregación y composición

La agregación o composición UML no determina automáticamente:

* clave foránea;
* `CASCADE`;
* nulabilidad;
* borrado lógico;
* ni reglas de eliminación física.

Estas decisiones deberán establecerse expresamente en el modelo de persistencia.

### 4.11. Clase de asociación

Una clase de asociación UML podrá corresponder a una tabla cuando represente un concepto persistente.

Sin embargo, una tabla asociativa técnica no implica necesariamente una clase de asociación UML.

Se mantendrá la diferencia entre:

* concepto del dominio;
* necesidad estructural del modelo;
* y solución técnica de persistencia.

### 4.12. Identificador UML e identificador físico

La existencia de un atributo UML:

`id`

no determina automáticamente:

* tipo SQL;
* autoincremento;
* UUID;
* secuencia;
* tamaño;
* signo;
* o mecanismo de generación.

Estas características deberán establecerse en el diseño físico.

### 4.13. Relaciones polimórficas

Una relación polimórfica deberá analizarse primero desde el dominio y el modelo UML.

Cuando posteriormente se implemente mediante columnas como:

`entidad_type`

y:

`entidad_id`

ambas columnas formarán conjuntamente el mecanismo de referencia polimórfica.

La columna:

`entidad_id`

no deberá considerarse por sí sola equivalente a una clave foránea convencional, ya que la tabla de destino dependerá del valor almacenado en:

`entidad_type`

Por tanto, una referencia polimórfica no deberá representarse automáticamente mediante una FK SQL convencional hacia una tabla única.

Las reglas detalladas de nomenclatura, índices e integridad para estas relaciones se desarrollarán en los apartados 14 y 15.

### 4.14. Trazabilidad

Cuando la correspondencia entre UML y base de datos no sea evidente deberá mantenerse información suficiente para relacionar:

* clase;
* tabla;
* atributo;
* columna;
* asociación;
* FK;
* clase de asociación;
* tabla asociativa;
* y demás elementos correspondientes.

La trazabilidad podrá mantenerse mediante:

* documentación;
* modelos;
* notas;
* valores etiquetados;
* tablas de correspondencia;
* o mecanismos específicos definidos posteriormente.

---

## 5. Bases de datos y esquemas

La nomenclatura de bases de datos y esquemas deberá permitir identificar claramente el entorno y la responsabilidad de cada estructura sin introducir información redundante o dependiente de una máquina concreta.

La convención general será `snake_case`.

### 5.1. Nombre de base de datos

El nombre de la base de datos utilizará:

**`snake_case`**

y deberá representar el sistema o contexto al que pertenece cuando el proyecto controle dicho nombre.

Ejemplos ilustrativos:

* `sistema_principal`
* `datos_formacion`
* `integracion_externa`

Estos ejemplos muestran únicamente la convención de escritura y no establecen el nombre definitivo de ninguna base de datos del proyecto.

No deberán utilizarse nombres excesivamente ligados a una institución concreta cuando la base de datos represente una solución reutilizable.

Se evitarán igualmente nombres genéricos como:

* `database`
* `db`
* `app`
* `proyecto`

cuando no permitan reconocer suficientemente su finalidad.

### 5.2. Nombre de esquema

Cuando el sistema gestor utilice esquemas diferenciados, sus nombres utilizarán igualmente:

**`snake_case`**

Los esquemas deberán representar una agrupación técnica o funcional real.

Podrán utilizarse, por ejemplo, para separar:

* datos funcionales;
* auditoría;
* integración;
* datos temporales;
* o elementos técnicos;

si existe una necesidad suficiente.

No deberán crearse esquemas únicamente para reproducir los paquetes UML.

### 5.3. Entornos

El entorno no formará parte necesariamente del nombre lógico de la base de datos.

Cuando sea necesario diferenciar físicamente:

* desarrollo;
* pruebas;
* preproducción;
* producción;

podrá utilizarse un sufijo o mecanismo de configuración externo.

Ejemplos posibles:

* `sistema_principal_dev`
* `sistema_principal_test`
* `sistema_principal_prod`

Esta convención deberá utilizarse únicamente cuando el nombre físico necesite distinguir realmente los entornos.

La aplicación deberá evitar depender del nombre fijo de una base de datos siempre que pueda utilizar configuración.

### 5.4. Nombres técnicos y configuración de despliegue

Los nombres físicos específicos de:

* servidor;
* instancia;
* puerto;
* credenciales;
* base de datos;
* esquema;

deberán mantenerse preferentemente mediante configuración.

Estos valores deberán mantenerse preferentemente mediante mecanismos técnicos de configuración del entorno o despliegue.

No deberán confundirse con el concepto funcional `Configuracion` definido por el dominio.

### 5.5. Nombre del sistema gestor

El nombre del sistema gestor no deberá incorporarse normalmente al nombre de la base de datos.

Por ejemplo, no será necesario utilizar:

`gestion_actas_mysql`

únicamente porque la implementación actual utilice MySQL.

El motor podrá cambiar sin que ello deba obligar a renombrar conceptualmente la base de datos.

### 5.6. Bases de datos externas

Cuando el sistema necesite acceder a una base de datos externa cuyo nombre no esté bajo control del proyecto, se conservará el nombre impuesto por dicho sistema.

La nomenclatura interna se aplicará únicamente a los elementos controlados por el proyecto.

---

## 6. Tablas

Las tablas controladas por el proyecto utilizarán nombres en:

**`snake_case` y plural**

Esta decisión se aplicará como regla general a las tablas que representen conjuntos de entidades o registros persistentes.

Ejemplos:

* `personas`
* `alumnos`
* `instructores`
* `empresas`
* `centros`
* `actas`
* `tipos`

### 6.1. Convención general

El nombre de una tabla deberá representar el conjunto de registros que contiene.

Por este motivo, la forma general será:

**plural + `snake_case`**

Ejemplos de correspondencia directa cuando el diseño de datos determine que existe:

| Concepto o clase | Tabla             |
|------------------|-------------------|
| Persona          | `personas`        |
| Empresa          | `empresas`        |
| Acta             | `actas`           |
| Buque            | `buques`          |
| Tipo             | `tipos`           |
| Configuracion    | `configuraciones` |

La transformación exacta desde el dominio o UML deberá mantener el significado y no limitarse a una conversión automática de caracteres.

La inclusión de una correspondencia en esta tabla no determina por sí sola que todas estas estructuras deban persistirse de la misma forma; cuando una estructura ya esté establecida por el diseño, como `Tipo` → `tipos`, la convención deberá respetarla.

### 6.2. Uso de plural

El plural se utilizará porque una tabla representa normalmente una colección de registros del mismo tipo conceptual.

Por ejemplo:

`personas`

representa el conjunto de personas persistidas.

No se utilizará normalmente:

`persona`

para una tabla de entidades controlada por el proyecto.

### 6.3. Plurales compuestos

Cuando el nombre contenga varias palabras, deberá pluralizarse el término principal conforme al significado del concepto.

Ejemplos sintácticos:

* `registros_academicos`
* `documentos_externos`
* `datos_adicionales`
* `periodos_formativos`

No deberán pluralizarse automáticamente todas las palabras del nombre.

La forma deberá respetar el significado lingüístico del concepto representado.

Cuando exista un término canónico de dominio, este deberá servir de base para determinar la forma nominal antes de aplicar la convención física.

### 6.4. Plurales irregulares

Cuando el plural no pueda obtenerse añadiendo simplemente una letra, se utilizará la forma correcta del término.

Ejemplos:

* `pais` → `paises`
* `rol` → `roles`

La nomenclatura deberá priorizar claridad frente a transformaciones automáticas simples.

### 6.5. Transformación desde clases UML

Cuando exista correspondencia directa entre una clase UML y una tabla, la transformación seguirá normalmente:

**`PascalCase` singular → `snake_case` plural**

Ejemplos:

| Clase UML       | Tabla              |
|-----------------|--------------------|
| `Persona`       | `personas`         |
| `Alumno`        | `alumnos`          |
| `Instructor`    | `instructores`     |
| `Empresa`       | `empresas`         |
| `Buque`         | `buques`           |
| `Tipo`          | `tipos`            |
| `Configuracion` | `configuraciones`  |

La correspondencia no será automática cuando:

* una clase no sea persistente;
* varias clases compartan persistencia;
* una clase necesite varias tablas;
* exista una estrategia específica de herencia;
* o el diseño de datos establezca otra representación.

### 6.6. Tablas sin clase UML

Las tablas creadas por necesidades exclusivamente relacionales o técnicas seguirán igualmente:

* `snake_case`;
* plural cuando representen conjuntos de registros.

Su nombre deberá expresar claramente su función.

No será obligatorio crear una clase UML únicamente para justificar su existencia.

### 6.7. Tablas de clasificación y catálogos

Cuando el diseño de datos determine que un conjunto de valores necesita una tabla independiente, dicha tabla seguirá igualmente la convención general:

**`snake_case` y plural**

No deberá crearse automáticamente una tabla específica para cada conjunto de valores únicamente porque estos formen un catálogo funcional.

El proyecto dispone de la estructura general:

`Tipo` → `tipos`

para las clasificaciones que el dominio determine que deben utilizar dicho mecanismo.

Por tanto, nombres como:

* `estados`;
* `tipos_documento`;
* `categorias`;

no deberán deducirse automáticamente como tablas independientes sin comprobar primero si el concepto corresponde a la estructura general `Tipo`, a una enumeración, a una entidad propia o a otro mecanismo.

Cuando exista realmente una tabla de catálogo independiente, no se utilizarán prefijos genéricos como:

* `cat_`;
* `catalogo_`;
* `tbl_`;

salvo que una necesidad técnica suficientemente justificada establezca otra convención.

### 6.8. Tabla `tipos`

La clase de dominio:

`Tipo`

dispone de la tabla:

`tipos`

como representación persistente de la estructura general de clasificación utilizada por el proyecto.

La tabla utilizará la convención general de plural y `snake_case`.

Su carácter jerárquico y autorreferenciado no modifica el nombre de la tabla.

Las columnas, claves, índices y constraints asociados a dicha jerarquía deberán seguir las convenciones establecidas en los apartados correspondientes de `NOM-003`.

La definición funcional de:

* qué representa `Tipo`;
* qué clasificaciones utilizan este mecanismo;
* cómo funciona su jerarquía;
* y qué reglas funcionales gobiernan sus valores;

corresponderá a las fuentes de dominio y diseño de datos responsables.

`NOM-003` gobierna su representación nominal y física.

### 6.9. Tablas históricas

Cuando exista una tabla dedicada explícitamente a información histórica deberá utilizarse un nombre que describa dicha responsabilidad.

Ejemplos sintácticos posibles:

* `registros_historicos`
* `eventos_auditoria`
* `versiones_registro`

cuando dichas estructuras existan realmente en el diseño.

No se utilizará un sufijo como `_old` o `_backup` para elementos permanentes del modelo.

Los backups operativos no forman parte de la nomenclatura funcional ordinaria.

### 6.10. Tablas temporales

Las tablas temporales creadas internamente por el motor o por procesos transitorios podrán quedar fuera de la convención general cuando su nombre sea gestionado automáticamente.

Cuando el proyecto controle su nombre, deberá utilizar:

* `snake_case`;
* una denominación claramente técnica;
* y una convención específica si el uso se vuelve recurrente.

### 6.11. Nombre y tecnología

No deberá modificarse el nombre de una tabla únicamente para seguir una expectativa automática de un ORM.

Cuando la convención del ORM coincida con esta norma podrá aprovecharse.

Cuando no coincida, la implementación deberá configurar explícitamente la correspondencia.

---

## 7. Tablas asociativas

Las tablas asociativas representan relaciones entre otras tablas.

Podrán existir como:

* tablas intermedias simples;
* o tablas correspondientes a conceptos asociativos con información propia.

La nomenclatura deberá permitir diferenciar ambos casos sin necesidad de introducir prefijos técnicos innecesarios.

### 7.1. Finalidad

Cuando el diseño de datos determine que una relación se representa mediante una tabla asociativa, deberá distinguirse entre:

* una tabla cuya responsabilidad principal sea mantener la relación entre entidades;
* y una tabla que represente un concepto persistente con información y significado propios.

La nomenclatura deberá reflejar la naturaleza real de la estructura.

`NOM-003` no determina por sí misma cuándo una relación muchos a muchos necesita una tabla asociativa ni cuándo dicha relación constituye una entidad propia.

### 7.2. Nomenclatura general

Las tablas asociativas utilizarán también:

**`snake_case` y plural**

cuando representen una colección de asociaciones.

No se establecerá una excepción general de singular para este tipo de tablas.

Por tanto, se evitarán convenciones inconsistentes como combinar:

* `personas`
* `roles`
* y `persona_rol`

sin una razón funcional concreta.

### 7.3. Relación simple sin término propio

Cuando una relación asociativa no disponga de un término canónico propio, podrá utilizarse una combinación de los nombres de las tablas relacionadas.

Los términos se utilizarán en plural.

Por ejemplo:

* `autores_publicaciones`
* `documentos_etiquetas`
* `recursos_permisos`

Estos ejemplos son únicamente sintácticos.

La concatenación solo deberá utilizarse cuando la relación no represente un concepto funcional propio.

### 7.4. Orden de los términos

El orden de los términos deberá mantenerse estable y previsible.

Como criterio general, se utilizará el orden conceptual establecido por la relación o por el elemento que actúe como contexto principal.

Cuando no exista una dirección conceptual clara, podrá utilizarse orden alfabético.

No se deberá cambiar arbitrariamente el orden entre tablas equivalentes.

Por ejemplo, si se adopta:

`autores_publicaciones`

no deberá utilizarse para otra relación equivalente:

`publicaciones_autor`

sin una razón justificada.

### 7.5. Término de dominio preferente

Cuando la relación disponga de un término canónico propio del dominio, se preferirá dicho término frente a la concatenación de las tablas relacionadas.

Por ejemplo, si una relación entre dos entidades representa un concepto persistente denominado canónicamente:

`Asignacion`

la tabla podrá denominarse:

`asignaciones`

en lugar de construir automáticamente un nombre mediante la concatenación de las tablas participantes.

Esta será la opción preferente cuando la relación posea significado propio, por ejemplo mediante:

* identidad;
* estado;
* fechas;
* reglas;
* documentación;
* importes;
* auditoría;
* u otra información que pertenezca a la propia relación.

La existencia de alguno de estos elementos no determina por sí sola la estructura; el diseño de datos deberá decidir si se trata realmente de una entidad asociativa.

### 7.6. Tabla asociativa simple

Una tabla asociativa simple contendrá las claves y restricciones necesarias para representar correctamente la relación definida por el diseño de datos.

Podrá disponer, cuando corresponda, de:

* claves hacia las entidades relacionadas;
* restricciones de unicidad;
* clave primaria propia;
* campos técnicos estándar;
* campos de auditoría;
* o cualquier otro elemento físico requerido por el diseño.

No será obligatorio añadir:

`id`

cuando la combinación de las claves relacionadas constituya adecuadamente la clave primaria.

Del mismo modo, la existencia de campos como:

* `activo`;
* `created_at`;
* `updated_at`;
* `deleted_at`;

no deberá considerarse automática para toda tabla asociativa.

Su utilización deberá responder a las reglas generales establecidas para campos técnicos y a las necesidades reales de persistencia.

La incorporación de campos técnicos no convierte por sí sola una tabla asociativa simple en una entidad de dominio.

### 7.7. Entidad asociativa

Cuando el diseño determine que una relación constituye una entidad persistente con significado propio, deberá tratarse nominalmente como una tabla ordinaria.

Su nombre derivará del término canónico del concepto y utilizará:

**`snake_case` y plural**

Podrá disponer de:

* identidad propia;
* claves hacia otras tablas;
* estado;
* campos técnicos;
* relaciones temporales;
* y otros datos propios;

según lo establecido por el diseño de datos.

Cuando las fechas funcionales del concepto correspondan al modelo temporal polimórfico del proyecto, deberán utilizar la estructura persistente asociada a `Fecha` conforme a las reglas correspondientes.

La existencia de una relación entre varias tablas no convierte automáticamente dicha relación en una entidad asociativa.

### 7.8. Correspondencia con clases de asociación UML

Una clase de asociación UML podrá corresponder a una tabla asociativa con nombre de dominio.

Por ejemplo:

Clase de asociación UML:

`Asignacion`

Tabla:

`asignaciones`

cuando el diseño determine que ambas representaciones corresponden al mismo concepto persistente.

No será obligatorio construir el nombre físico concatenando las clases relacionadas.

### 7.9. Relaciones de más de dos entidades

Cuando una tabla relacione más de dos entidades deberá evitarse construir nombres excesivamente largos mediante la concatenación de todos los participantes.

Cuando la relación disponga de significado propio deberá utilizarse preferentemente el término canónico de dicho concepto en lugar de concatenar todos los participantes.

Se evitarán nombres artificialmente largos construidos únicamente a partir de todas las tablas relacionadas.

### 7.10. Tablas autorreferenciadas

Una relación muchos a muchos entre registros de una misma tabla deberá utilizar un nombre que permita comprender la naturaleza de la relación.

No se utilizará una repetición del mismo término como:

`tipos_tipos`

si existe una denominación más clara.

Podrán utilizarse nombres conceptuales como:

* `relaciones_tipos`
* `dependencias_tipos`

cuando representen correctamente el significado.

La jerarquía principal de la tabla `tipos`, basada en la relación autorreferenciada padre-hijos definida por el modelo, no constituye por sí misma una relación muchos a muchos y no requiere una tabla asociativa como:

`tipos_tipos`

Su representación física deberá resolverse mediante la FK autorreferenciada correspondiente cuando así lo establezca el diseño de datos.

### 7.11. Singular y plural en tablas asociativas

Se establece como convención general que las tablas asociativas también utilizarán plural.

Por tanto, ejemplos históricos como:

`permiso_rol`

deberán revisarse antes de ser incorporados al modelo activo.

Si la tabla representa simplemente una relación entre permisos y roles, una forma coherente con esta norma sería:

`permisos_roles`

Si, en cambio, existe un concepto funcional específico para dicha relación, deberá utilizarse el nombre plural de ese concepto.

### 7.12. Laravel y tablas asociativas

La convención de Laravel para tablas intermedias no determinará automáticamente el nombre utilizado por el proyecto.

Cuando Laravel espere una forma distinta, podrá configurarse explícitamente el nombre de la tabla.

La prioridad será mantener:

* coherencia;
* claridad;
* previsibilidad;
* y correspondencia con el modelo.

Las ventajas de utilizar las convenciones automáticas del framework deberán evaluarse en el ámbito tecnológico correspondiente.

Cuando exista una norma especializada aplicable, esta podrá formalizar la correspondencia.

Mientras no exista, deberán utilizarse las convenciones oficiales de Laravel y las decisiones específicas documentadas por el proyecto sin modificar por ello las convenciones de `NOM-003`.

---

## 8. Columnas

Las columnas controladas por el proyecto utilizarán nombres en:

**`snake_case`**

Su nombre deberá expresar claramente el dato almacenado sin incorporar información que corresponda a otros elementos del modelo, como:

* tipo SQL;
* nulabilidad;
* longitud;
* índice;
* restricción;
* o visibilidad.

### 8.1. Convención general

Las columnas utilizarán:

**minúsculas + palabras separadas mediante `_`**

Ejemplos:

* `nombre`
* `primer_apellido`
* `numero_expediente`
* `numero_documento`
* `codigo_postal`
* `empresa_id`

No se utilizarán normalmente:

* `Nombre`
* `fechaNacimiento`
* `FECHA_NACIMIENTO`
* `fecha-nacimiento`

### 8.2. Singular y plural

Las columnas que representen un único valor utilizarán normalmente singular.

Ejemplos:

* `nombre`
* `importe_total`
* `importe`
* `activo`

El plural podrá utilizarse cuando el propio dato represente conceptualmente un conjunto o término plural.

No deberá utilizarse una columna plural para simular una relación con múltiples registros cuando dicha relación deba representarse mediante otra tabla.

### 8.3. Identificadores

El identificador interno principal de una tabla utilizará, con carácter general:

`id`

Este nombre será preferente cuando la tabla disponga de una clave primaria técnica simple.

No se utilizarán normalmente formas como:

* `persona_id` como PK de `personas`;
* `id_persona`;
* `persona_pk`;

si el identificador no necesita diferenciarse de otros dentro de la propia tabla.

El uso de `id` facilita una convención homogénea y separa:

* el nombre de la PK propia;
* de las FK hacia otras tablas, que utilizarán sufijo `_id`.

La utilización de `id` constituye una convención nominal cuando la tabla disponga de una clave primaria técnica simple.

`NOM-003` no obliga mediante esta regla a introducir una clave técnica simple en todas las tablas.

Cuando el diseño de datos determine una clave primaria compuesta u otra estrategia de identidad, deberán aplicarse las reglas correspondientes a dicha estructura.

### 8.4. Identificadores externos

Los identificadores procedentes de sistemas u organismos externos deberán disponer de nombres suficientemente específicos.

Ejemplos:

* `codigo_externo`
* `numero_expediente`
* `codigo_organismo`
* `id_externo`

No se utilizará `id` para un identificador externo si la tabla ya utiliza `id` como identidad interna.

Cuando el organismo o sistema tenga una denominación reconocible podrá utilizarse:

* `codigo_federacion`
* `codigo_ministerio`
* u otra forma equivalente,

si resulta suficientemente estable y no liga innecesariamente el modelo a una implantación concreta.

### 8.5. Códigos

Las columnas que representen códigos utilizarán nombres como:

* `codigo`
* `codigo_tipo`
* `codigo_externo`
* `codigo_postal`

según su significado.

Un código no deberá confundirse automáticamente con una clave primaria.

Podrá existir:

`id`

como identificador técnico y:

`codigo`

como identificador funcional.

La existencia de una columna `codigo` no será obligatoria para todas las tablas.

Deberá existir únicamente cuando el diseño funcional o de datos determine que el concepto dispone realmente de un código diferenciado de su identidad técnica.

### 8.6. Booleanos

Las columnas booleanas utilizarán nombres que permitan interpretar claramente el valor verdadero.

Ejemplos:

* `activo`
* `obligatorio`
* `visible`
* `permite_envio_manual`
* `requiere_documentacion`

Se evitarán nombres ambiguos como:

* `estado`
* `marca`
* `valor`

cuando el dato represente una condición booleana.

### 8.7. Negaciones

Se evitarán negaciones innecesarias en nombres booleanos.

Se preferirá:

`activo`

frente a:

`no_inactivo`

y:

`permite_envio_manual`

frente a:

`no_bloquea_envio_manual`

La interpretación de `TRUE` y `FALSE` deberá resultar natural.

### 8.8. Fechas funcionales y tabla `fechas`

El proyecto dispone de la clase persistente polimórfica:

`Fecha`

y de su tabla correspondiente:

`fechas`

para representar los hitos temporales funcionales asociados a las diferentes entidades del dominio.

Por tanto, las fechas funcionales que el modelo determine que pertenecen a esta estructura no deberán convertirse automáticamente en columnas específicas distribuidas por las distintas tablas.

Podrán corresponder, entre otros, a conceptos temporales como:

* fecha de nacimiento;
* fecha de examen;
* fecha de práctica;
* fecha de emisión;
* fecha de vigencia;
* fecha de finalización;
* y otros hitos temporales definidos por el dominio.

La representación persistente deberá permitir identificar, según el diseño correspondiente:

* la entidad relacionada;
* la clasificación o significado de la fecha;
* el valor temporal;
* y la información complementaria necesaria.

`NOM-003` establece las convenciones nominales y físicas aplicables a esta estructura.

La definición de:

* qué fechas funcionales existen;
* qué significado tiene cada una;
* qué entidades pueden utilizarlas;
* qué reglas de negocio las gobiernan;
* y qué clasificación mediante `Tipo` corresponda;

deberá mantenerse en las fuentes de dominio y diseño de datos responsables.

### 8.9. Fechas técnicas

Los campos temporales propios del funcionamiento interno de persistencia deberán mantenerse diferenciados de las fechas funcionales representadas mediante `Fecha`.

Cuando una tabla disponga de los campos técnicos estándar:

* `created_at`;
* `updated_at`;
* `deleted_at`;

estos nombres tendrán respectivamente el significado técnico establecido por el diseño:

* creación técnica del registro;
* última actualización técnica;
* borrado lógico.

Estos campos no representan hitos temporales funcionales del dominio y no deberán trasladarse por ello a la tabla polimórfica `fechas`.

La decisión sobre qué tablas deben disponer de cada uno de estos campos deberá proceder del diseño de datos y de las reglas generales sobre auditoría y borrado lógico.

`NOM-003` establece su nomenclatura cuando existan.

### 8.10. Marcas temporales de auditoría

Los registros de auditoría podrán necesitar información temporal propia para identificar cuándo ocurrió una acción o evento auditado.

Dicha información deberá establecerse dentro del diseño específico de auditoría.

Un campo técnico como:

`created_at`

podrá representar el momento de persistencia del registro de auditoría.

Cuando sea necesario distinguir entre:

* momento del evento auditado;
* y momento de persistencia del registro;

deberán representarse mediante conceptos diferenciados.

Las marcas temporales técnicas de auditoría no deberán incorporarse automáticamente al mecanismo polimórfico `Fecha` si no representan hitos funcionales del dominio.

### 8.11. Cantidades

Las columnas que representen cantidades deberán expresar qué se está contando o midiendo.

Ejemplos:

* `numero_plazas`
* `horas_teoria`
* `horas_practica`
* `importe_total`

Se evitarán nombres genéricos como:

`cantidad`

cuando no pueda determinarse qué representa.

### 8.12. Unidades

La unidad no formará parte del nombre cuando esté definida inequívocamente por el dominio o documentación.

Cuando sea necesario evitar ambigüedad podrá incorporarse al nombre.

Ejemplos posibles:

* `duracion_minutos`
* `peso_kg`

La utilización de unidades en nombres deberá mantenerse coherente dentro de un mismo ámbito.

### 8.13. Texto descriptivo

Las columnas de texto deberán describir su función.

Ejemplos:

* `descripcion`
* `observaciones`
* `motivo_cancelacion`
* `notas_internas`

No se utilizarán nombres como:

* `texto1`
* `comentario2`
* `campo_texto`

### 8.14. Columnas derivadas o calculadas

Una columna derivada o calculada almacenada físicamente deberá mantener un nombre centrado en el concepto.

No se utilizarán automáticamente prefijos como:

* `calc_`
* `derivado_`

salvo que formen parte de una convención técnica específica.

La condición de columna calculada deberá representarse mediante:

* definición física;
* documentación;
* generación;
* o metadatos.

### 8.15. Tipo SQL en el nombre

No se incorporará el tipo SQL al nombre.

Se evitarán:

* `nombre_varchar`
* `edad_int`
* `activo_bool`
* `importe_decimal`

El tipo pertenece a la definición física, no a la identidad de la columna.

### 8.16. Longitud en el nombre

No se utilizarán nombres como:

* `nombre_100`
* `codigo_20`

para expresar longitud máxima.

La longitud deberá definirse mediante el tipo o restricción correspondiente.

---

## 9. Claves primarias

Las claves primarias deberán identificar de forma única cada registro de una tabla.

La nomenclatura distinguirá entre:

* columna o columnas que forman la clave;
* y nombre del constraint de clave primaria.

### 9.1. Columna identificadora

Como convención general, las tablas persistentes con clave primaria técnica simple utilizarán:

`id`

Ejemplo:

`personas.id`

No se utilizará normalmente:

`persona_id`

como nombre de la PK propia.

El sufijo `_id` se reservará principalmente para referencias hacia otras tablas.

### 9.2. Nombre del constraint

Los constraints de clave primaria utilizarán el prefijo:

`pk`

La forma general será:

`pk_<tabla>`

Ejemplos:

* `pk_personas`
* `pk_empresas`
* `pk_actas`
* `pk_tipos`

El nombre utilizará el nombre físico de la tabla.

### 9.3. Clave primaria simple

Cuando la PK esté formada por una única columna:

`id`

el constraint seguirá igualmente:

`pk_<tabla>`

Ejemplo:

Tabla:

`personas`

Columna:

`id`

Constraint:

`pk_personas`

### 9.4. Claves primarias compuestas

Las claves primarias compuestas podrán utilizarse cuando representen adecuadamente la identidad física de una tabla.

No deberán evitarse únicamente para imponer `id` en todas las estructuras.

No obstante, su utilización deberá ser consciente debido a su impacto sobre:

* FK dependientes;
* ORM;
* relaciones;
* índices;
* sincronización;
* y mantenimiento.

El nombre del constraint continuará siendo:

`pk_<tabla>`

sin necesidad de enumerar todas las columnas.

Ejemplo:

`pk_autores_publicaciones`

La elección entre clave primaria técnica simple y clave primaria compuesta corresponde al diseño de datos.

`NOM-003` determina cómo deberán nombrarse las columnas y el constraint una vez establecida dicha elección.

### 9.5. `id` en tablas asociativas

Una tabla asociativa simple no necesitará automáticamente una columna `id`.

Podrá utilizar una PK compuesta formada por las FK relacionadas cuando ello represente correctamente su identidad.

Por ejemplo:

`autores_publicaciones`

podría utilizar como PK:

* `autor_id`
* `publicacion_id`

si la relación únicamente puede existir una vez para cada pareja.

En cambio, cuando la relación tenga identidad funcional propia podrá utilizar:

`id`

como PK.

### 9.6. Identidad técnica e identidad funcional

La PK física no deberá confundirse necesariamente con la identidad funcional.

Una tabla podrá utilizar:

`id`

como PK técnica y mantener además una restricción única sobre un código funcional.

Ejemplo:

* `id`
* `codigo`

donde:

`id`

es la PK y:

`codigo`

dispone de un `UNIQUE`.

### 9.7. Generación

La nomenclatura de la clave primaria no determinará automáticamente su mecanismo de generación.

Una columna `id` podrá generarse mediante:

* autoincremento;
* secuencia;
* UUID;
* ULID;
* u otro mecanismo;

según las decisiones físicas correspondientes.

### 9.8. Claves primarias y referencias polimórficas

La clave primaria de una tabla susceptible de ser referenciada mediante una relación polimórfica continuará siguiendo las reglas ordinarias de identidad establecidas para dicha tabla.

La utilización de una referencia polimórfica no modifica por sí misma:

* el nombre de la PK de la tabla destino;
* su constraint;
* su mecanismo de generación;
* ni su naturaleza como clave primaria.

Por ejemplo, una tabla con PK técnica simple continuará utilizando:

`id`

aunque pueda ser referenciada desde estructuras como:

`entidad_type + entidad_id`.

La columna polimórfica `entidad_id` contiene el valor identificador del registro referenciado, pero no constituye por sí sola una FK convencional hacia una tabla única.

---

## 10. Claves foráneas

Las claves foráneas representan referencias relacionales entre tablas.

Deberán distinguirse:

* la columna FK;
* y el constraint de integridad referencial.

### 10.1. Columnas FK

Las columnas que representen claves foráneas utilizarán:

**`<concepto>_id`**

Ejemplos:

* `empresa_id`
* `acta_id`
* `alumno_id`
* `instructor_id`
* `tipo_id`

El término anterior a `_id` deberá representar el rol o concepto referenciado.

Cuando exista un nombre de rol más preciso que el nombre genérico del concepto referenciado, deberá preferirse el rol.

Por tanto, `<concepto>` representa en esta regla el significado de la referencia y no necesariamente el nombre literal de la tabla destino.

### 10.2. Sufijo `_id`

El sufijo `_id` se reserva para indicar que la columna contiene un identificador utilizado como referencia hacia otra entidad o tabla.

No deberá utilizarse:

`id_empresa`

`fk_empresa`

`empresa_fk`

cuando la convención ordinaria sea:

`empresa_id`

### 10.3. Nombre basado en rol

Cuando existan varias FK hacia la misma tabla, el nombre deberá expresar el rol.

Por ejemplo, una tabla que referencie dos personas diferentes podrá utilizar:

* `creador_id`
* `responsable_id`

en lugar de:

* `persona_1_id`
* `persona_2_id`

El nombre deberá describir el significado de la relación.

### 10.4. Nombre del constraint

Los constraints de clave foránea utilizarán el prefijo:

`fk`

Como forma general:

`fk_<tabla_origen>_<concepto>`

Ejemplos:

* `fk_actas_empresa`
* `fk_documentos_creador`
* `fk_documentos_revisor`
* `fk_tipos_tipo_padre`

No será necesario añadir `_id` al nombre del constraint cuando el concepto quede suficientemente identificado.

### 10.5. Varias FK hacia la misma tabla

Cuando existan varias referencias hacia la misma tabla, el nombre del constraint deberá diferenciar el rol.

Por ejemplo:

* `fk_documentos_creador`
* `fk_documentos_revisor`

y columnas:

* `creador_id`
* `revisor_id`

### 10.6. FK compuestas

Cuando una FK esté formada por varias columnas, el nombre del constraint continuará utilizando:

`fk_<tabla_origen>_<concepto>`

si el concepto es suficiente para identificar la referencia.

No será obligatorio incluir todos los nombres de columna en el constraint.

Cuando existan varias FK compuestas hacia el mismo destino, deberá añadirse información suficiente para diferenciarlas.

### 10.7. FK hacia `tipos` y otras tablas de clasificación

Las referencias convencionales hacia la tabla:

`tipos`

seguirán la regla general de claves foráneas.

Cuando una referencia genérica sea suficientemente clara podrá utilizarse:

`tipo_id`

Sin embargo, cuando el rol de la clasificación sea más específico deberá preferirse un nombre que exprese dicho rol.

Por ejemplo:

* `tipo_documento_id`;
* `tipo_fecha_id`;
* `estado_id`;

podrán resultar adecuados cuando esos nombres correspondan realmente a los roles definidos por el dominio y todos ellos referencien registros de `tipos`.

El hecho de utilizar distintos nombres de columna no implica la existencia de tablas independientes como:

* `tipos_documento`;
* `tipos_fecha`;
* `estados`;

cuando el diseño establezca que dichas clasificaciones utilizan la tabla general `tipos`.

Los constraints correspondientes deberán conservar igualmente el significado del rol.

Por ejemplo:

* `fk_documentos_tipo_documento`;
* `fk_fechas_tipo_fecha`;

cuando esas tablas y relaciones formen parte del diseño vigente.

### 10.8. Acciones de actualización y borrado

Las acciones:

* `ON UPDATE`;
* `ON DELETE`;

no formarán parte del nombre del constraint.

No se utilizarán nombres como:

`fk_actas_empresa_cascade`

La acción deberá definirse como propiedad del constraint y documentarse cuando sea relevante.

### 10.9. Índice asociado

Cuando se cree un índice explícito sobre una columna FK, su nombre seguirá la convención de índices definida en el apartado 13.

Para un índice simple podrá utilizarse directamente el nombre de la columna:

`idx_<tabla>_<columna>`

Por ejemplo:

`idx_actas_empresa_id`

El constraint FK y el índice continuarán siendo elementos diferentes.

### 10.10. FK y nulabilidad

El sufijo `_id` no indica si la relación es:

* obligatoria;
* u opcional.

La nulabilidad deberá establecerse mediante la definición de columna y las reglas de integridad correspondientes.

### 10.11. Referencias polimórficas

La terminación `_id` no implica por sí sola la existencia de un constraint `FOREIGN KEY`.

Una columna como:

`entidad_id`

que forme parte de una referencia polimórfica junto con:

`entidad_type`

no deberá declararse automáticamente como FK convencional, puesto que el registro destino puede pertenecer a diferentes tablas según el valor del discriminador.

Por tanto:

**sufijo `_id` ≠ FK SQL automática**

En una referencia polimórfica, ambas columnas forman conjuntamente el mecanismo técnico de referencia.

Las reglas específicas sobre:

* nomenclatura del par;
* índices `idxp`;
* discriminadores;
* integridad;
* y representación física;

se establecen en los apartados 14 y 15.

### 10.12. FK autorreferenciada de `tipos`

La jerarquía de la tabla:

`tipos`

se representará mediante la referencia autorreferenciada definida por el diseño de datos.

La columna deberá expresar el rol del elemento relacionado.

Por coherencia con el modelo UML, se utilizará:

`tipo_padre_id`

cuando represente la referencia desde un tipo hacia su tipo padre.

El constraint correspondiente utilizará:

`fk_tipos_tipo_padre`

Esta relación es una clave foránea convencional porque:

* la tabla origen es `tipos`;
* la tabla destino es igualmente `tipos`;
* y existe un único destino relacional conocido.

No deberá confundirse con una referencia polimórfica.

Los elementos hijos no requieren una columna:

`tipos_hijos_id`

porque el rol plural `tipos_hijos` se obtiene mediante la relación inversa de los registros cuya columna `tipo_padre_id` referencia al elemento padre.

La nulabilidad y demás reglas de integridad de `tipo_padre_id` deberán proceder del diseño de la jerarquía.

---

## 11. Restricciones únicas

Las restricciones únicas garantizan que determinados valores o combinaciones de valores no puedan repetirse.

Su nomenclatura utilizará el prefijo:

`uk`

### 11.1. Nombre

La forma general será:

`uk_<tabla>_<concepto>`

Ejemplos:

* `uk_persona_email`
* `uk_tipos_codigo`
* `uk_actas_referencia`

Cuando el concepto no sea suficientemente evidente podrá utilizarse el nombre de las columnas relevantes.

La existencia de una restricción `UNIQUE` concreta deberá proceder de una regla de integridad del modelo de datos.

La presencia de un ejemplo en esta norma únicamente ilustra la convención nominal y no establece por sí misma la necesidad de crear dicha restricción.

### 11.2. Una columna

Para una restricción única sobre una sola columna podrá utilizarse el nombre de dicha columna como concepto cuando resulte suficientemente claro.

Por ejemplo, supóngase una tabla:

`registros_ejemplo`

con una columna:

`codigo_externo`

cuya unicidad haya sido establecida expresamente por el diseño de datos.

El constraint podrá denominarse:

`uk_registros_ejemplo_codigo_externo`

Este ejemplo tiene finalidad exclusivamente sintáctica y no establece la existencia de dicha tabla, columna o regla de unicidad en el modelo del proyecto.

### 11.3. Varias columnas

Cuando la unicidad dependa de varias columnas, el nombre deberá representar la combinación de forma suficientemente reconocible.

Ejemplo:

Tabla:

`autores_publicaciones`

Columnas:

* `autor_id`
* `publicacion_id`

Constraint:

`uk_autores_publicaciones_autor_publicacion`

No será necesario incluir el sufijo `_id` de cada columna si su eliminación mejora claridad sin introducir ambigüedad.

### 11.4. Concepto o regla de unicidad

Cuando la combinación de columnas represente una regla de unicidad con una denominación suficientemente clara, podrá utilizarse dicha denominación en el nombre del constraint.

La denominación deberá permitir comprender qué regla se garantiza sin necesidad de reproducir literalmente todos los nombres de columna.

Cuando no exista un término suficientemente preciso deberán utilizarse los componentes relevantes de la combinación.

### 11.5. PK frente a UK

No deberá crearse una restricción `UNIQUE` duplicando exactamente una PK.

La PK ya garantiza unicidad.

Un `uk` deberá representar una regla adicional diferente de la identidad primaria.

### 11.6. Índice único y restricción única

Cuando el motor implemente internamente una restricción única mediante un índice, la nomenclatura conceptual continuará tratándola como:

`uk`

cuando su finalidad principal sea garantizar una regla de integridad de unicidad.

No deberá utilizarse `idx` únicamente porque físicamente exista un índice subyacente.

---

## 12. Restricciones de comprobación

Las restricciones de comprobación permitirán expresar reglas que puedan validarse directamente mediante el sistema gestor.

Utilizarán el prefijo:

`chk`

### 12.1. Nombre

La forma general será:

`chk_<tabla>_<regla>`

Ejemplos de aplicación de la convención:

* `chk_actas_numero_plazas`
* `chk_periodos_rango`
* `chk_importes_limites`
* `chk_fechas_coherencia`

Los ejemplos ilustran la nomenclatura y no establecen la existencia de las restricciones concretas.

### 12.2. Expresión de la regla

La expresión SQL concreta no deberá incorporarse literalmente al nombre.

Por ejemplo, para una regla equivalente a:

`numero_plazas >= 0`

se utilizará un nombre como:

`chk_actas_numero_plazas`

### 12.3. Regla de una columna

Cuando la comprobación afecte principalmente a una columna podrá utilizarse esta como concepto.

Ejemplo:

`chk_actas_numero_plazas`

para una regla sobre valores válidos de:

`numero_plazas`

### 12.4. Regla de varias columnas

Cuando la comprobación relacione varias columnas deberá utilizarse un término funcional que describa la regla.

Ejemplos:

* `chk_actas_fechas`
* `chk_periodos_rango`
* `chk_importes_limites`

### 12.5. Valores permitidos

Una restricción `CHECK` podrá utilizarse para validar conjuntos de valores muy pequeños y verdaderamente cerrados cuando el diseño determine que esa representación física es adecuada.

No deberá utilizarse una lista fija dentro de un `CHECK` para sustituir artificialmente:

* la estructura general `Tipo`;
* una tabla de clasificación;
* una enumeración definida en otro nivel;
* una entidad propia;
* o cualquier conjunto de valores que necesite evolucionar dinámicamente.

La elección de la estructura deberá proceder del dominio y del diseño de datos.

`NOM-003` establece únicamente cómo deberá nombrarse el constraint cuando exista.

### 12.6. Booleanos relacionados

Podrá utilizarse un `CHECK` para validar combinaciones de booleanos cuando exista una regla física clara.

Por ejemplo, si dos opciones fueran mutuamente excluyentes podría existir una restricción específica.

No obstante, antes deberá comprobarse que la exclusión representa realmente una regla del dominio.

### 12.7. Reglas no expresables mediante CHECK

No todas las reglas funcionales deberán implementarse como `CHECK`.

Cuando una regla dependa de:

* otras tablas;
* contexto temporal;
* valores administrables;
* una configuración funcional o técnica externa a la propia fila;
* normativa;
* lógica compleja;
* servicios externos;
* o cualquier otra información que el `CHECK` no pueda validar correctamente;

deberá documentarse y aplicarse mediante el mecanismo adecuado.

La nomenclatura de `chk` no deberá utilizarse para aparentar que toda regla funcional puede trasladarse a una restricción física.

La capacidad técnica del SGBD para expresar parcialmente una condición no será suficiente si la restricción resultante no representa correctamente la regla completa.

---

## 13. Índices

Los índices se utilizarán para mejorar el acceso a los datos y, cuando corresponda, como soporte físico de determinadas restricciones.

La existencia de un índice deberá responder a una necesidad concreta.

No deberán crearse índices únicamente para mantener una apariencia uniforme entre tablas.

La nomenclatura distinguirá entre:

* índices ordinarios;
* índices únicos cuando no representen una restricción de integridad;
* índices compuestos;
* índices asociados a claves foráneas;
* e índices destinados a relaciones polimórficas.

### 13.1. Prefijo `idx`

Los índices ordinarios controlados por el proyecto utilizarán el prefijo:

`idx`

La forma general será:

`idx_<tabla>_<concepto>`

Ejemplos:

* `idx_personas_apellidos`
* `idx_actas_empresa_id`
* `idx_tipos_tipo_padre_id`

El nombre deberá permitir identificar razonablemente:

* la tabla;
* la finalidad o las columnas principales;
* y su naturaleza como índice ordinario.

### 13.2. Índices simples

Cuando el índice esté formado por una única columna podrá utilizarse directamente el nombre de dicha columna.

Cuando la columna sea una FK podrá conservarse el sufijo `_id`.

Ejemplo:

`idx_actas_empresa_id`

Esto permite diferenciar claramente el nombre físico de la columna indexada.

### 13.3. Índices compuestos

Cuando un índice esté formado por varias columnas, el nombre deberá identificar suficientemente la combinación.

Ejemplo:

Tabla:

`personas`

Columnas:

* `primer_apellido`
* `segundo_apellido`
* `nombre`

Índice:

`idx_personas_apellidos_nombre`

No será obligatorio reproducir literalmente todos los nombres de columna cuando exista una denominación más breve y suficientemente clara.

La definición física del índice será la fuente exacta para conocer las columnas que lo forman.

### 13.4. Orden de columnas

El orden de las columnas de un índice compuesto forma parte de su definición física y puede afectar significativamente a su utilidad.

El nombre del índice no deberá utilizarse como única fuente para determinar dicho orden.

Cuando resulte conveniente podrá mantenerse el orden de los términos del nombre de acuerdo con el orden principal de las columnas.

No obstante, deberá consultarse la definición física para conocerlo con exactitud.

### 13.5. Índices de claves foráneas

Una FK podrá requerir un índice por:

* rendimiento;
* funcionamiento del sistema gestor;
* consultas habituales;
* operaciones de integridad;
* o características concretas de la implementación.

El índice y la FK son elementos diferentes.

Por ejemplo:

Columna:

`tipo_padre_id`

Constraint:

`fk_tipos_tipo_padre`

Índice:

`idx_tipos_tipo_padre_id`

El constraint:

`fk_tipos_tipo_padre`

representa la integridad referencial.

El índice:

`idx_tipos_tipo_padre_id`

representa una estructura de acceso físico cuando el diseño determine que resulta necesaria.

Ambos elementos tienen responsabilidades diferentes aunque actúen sobre la misma columna.

### 13.6. Índices y restricciones únicas

Cuando la finalidad de una estructura sea garantizar una regla de unicidad del modelo, se utilizará la nomenclatura:

`uk`

aunque el sistema gestor implemente físicamente dicha restricción mediante un índice único.

Por ejemplo, si una tabla hipotética:

`registros_ejemplo`

dispone de una regla de unicidad sobre:

`codigo_externo`

el constraint podrá denominarse:

`uk_registros_ejemplo_codigo_externo`

El prefijo:

`idx`

se reservará para índices cuya finalidad principal sea de acceso o rendimiento y no para representar una regla de integridad única.

Los ejemplos de este apartado tienen finalidad exclusivamente sintáctica y no establecen reglas de unicidad concretas para las entidades del dominio.

### 13.7. Índices únicos sin regla funcional

Si en un caso excepcional se utilizara un índice físicamente único por una razón técnica que no represente una restricción funcional de unicidad, deberá documentarse dicha circunstancia.

No se utilizará automáticamente `uk` si la unicidad no forma parte de las reglas de integridad del modelo.

### 13.8. Índices de texto y especializados

Los índices especializados del sistema gestor, como los destinados a:

* texto completo;
* búsqueda espacial;
* expresiones;
* funciones;
* o mecanismos específicos del motor;

podrán requerir una convención adicional.

Mientras no exista una necesidad real no se establecerán prefijos específicos para cada tipo.

Cuando aparezca un caso concreto deberá estudiarse si:

* `idx` resulta suficiente;
* se necesita una especialización;
* o el nombre viene impuesto por la tecnología.

### 13.9. Índices redundantes

No deberán mantenerse índices redundantes sin una justificación técnica.

Antes de crear un índice deberá comprobarse si:

* ya existe otro equivalente;
* una PK proporciona el acceso necesario;
* una restricción única genera una estructura suficiente;
* un índice compuesto existente cubre la necesidad;
* o el sistema gestor crea automáticamente una estructura equivalente.

La nomenclatura no deberá provocar la creación de elementos innecesarios.

### 13.10. Longitud de nombres

Cuando un índice compuesto produzca un nombre excesivamente largo deberá utilizarse una abreviación controlada.

Se priorizará:

* tabla;
* concepto principal;
* y diferenciación respecto de otros índices.

No deberán utilizarse abreviaturas arbitrarias difíciles de interpretar.

### 13.11. Índices generados automáticamente

Cuando una herramienta o sistema gestor genere automáticamente un índice, deberá comprobarse si:

* el nombre puede controlarse;
* forma parte del modelo mantenido por el proyecto;
* o es estrictamente interno al motor.

Cuando sea un elemento explícito del modelo y pueda nombrarse, deberá seguir esta norma.

### 13.12. Índices y consultas

La decisión de crear un índice no pertenece exclusivamente a la nomenclatura.

Deberá fundamentarse mediante aspectos como:

* patrones de consulta;
* volumen de datos;
* selectividad;
* operaciones de escritura;
* necesidades de sincronización;
* restricciones de integridad;
* y comportamiento real del sistema gestor.

`NOM-003` establece cómo deberá nombrarse un índice una vez decidida su existencia, pero no obliga a crear índices indiscriminadamente.

---

## 14. Índices polimórficos

Los índices destinados específicamente a soportar referencias polimórficas utilizarán el prefijo:

`idxp`

Esta convención permite distinguirlos de los índices ordinarios y reconocer que trabajan sobre un par de columnas cuyo significado conjunto determina el destino de la referencia.

### 14.1. Prefijo `idxp`

La forma general será:

`idxp_<tabla>_<concepto>`

Ejemplos:

* `idxp_direcciones_entidad`
* `idxp_fechas_entidad`

Otros conceptos reutilizables podrán aplicar la misma convención cuando el diseño determine que utilizan persistencia polimórfica.

El prefijo:

`idxp`

indica que el índice está asociado a una referencia polimórfica tratada como unidad conceptual.

### 14.2. Columnas del índice

Una referencia polimórfica convencional formada por:

`entidad_type`

y:

`entidad_id`

utilizará normalmente un índice compuesto que incluya ambas columnas.

Ejemplo:

Tabla:

`direcciones`

Columnas:

* `entidad_type`
* `entidad_id`

Índice:

`idxp_direcciones_entidad`

Del mismo modo, para la tabla:

`fechas`

con las columnas:

* `entidad_type`;
* `entidad_id`;

el índice polimórfico correspondiente podrá denominarse:

`idxp_fechas_entidad`

### 14.3. Unidad conceptual

Aunque físicamente existan dos columnas, ambas forman una única referencia polimórfica.

Por este motivo, el nombre del índice utilizará normalmente el concepto común:

`entidad`

y no será necesario denominarlo:

`idxp_direcciones_entidad_type_entidad_id`

La definición del índice contendrá las columnas exactas.

### 14.4. Orden de columnas

El orden físico de:

* `<concepto>_type`
* `<concepto>_id`

deberá establecerse según las necesidades reales de consulta y del sistema gestor.

La nomenclatura `idxp` no impondrá por sí sola el orden físico.

No deberá deducirse el orden exclusivamente del nombre del índice.

### 14.5. Varios pares polimórficos

Cuando una misma tabla disponga de más de una referencia polimórfica, cada una deberá utilizar un concepto diferente.

Por ejemplo:

* `origen_type`
* `origen_id`
* `destino_type`
* `destino_id`

podrían producir:

* `idxp_relaciones_origen`
* `idxp_relaciones_destino`

No deberán utilizarse nombres genéricos que impidan distinguir ambos pares.

### 14.6. Índices adicionales

La existencia de:

`idxp_<tabla>_<concepto>`

no impedirá crear otros índices cuando existan necesidades diferentes.

Por ejemplo, podrían existir consultas justificadas únicamente por:

`entidad_type`

u otras combinaciones.

Esos índices adicionales utilizarán:

`idx`

si no representan el par polimórfico como unidad.

### 14.7. Índice polimórfico y FK

El prefijo:

`idxp`

no representa una clave foránea.

Indica únicamente que el índice está asociado a una referencia polimórfica.

Por tanto:

`idxp_direcciones_entidad`

no deberá interpretarse como equivalente a:

`fk_direcciones_entidad`

### 14.8. Índice y garantía de integridad

Un índice polimórfico mejora el acceso a los registros, pero no garantiza por sí mismo que:

* `entidad_type` represente un tipo válido;
* `entidad_id` exista en la tabla indicada;
* ambos campos sean coherentes;
* o la entidad destino continúe existiendo.

Estas cuestiones pertenecen a la integridad de la relación polimórfica.

### 14.9. Índices polimórficos y unicidad

El prefijo:

`idxp`

no implica que el índice sea único.

Una referencia polimórfica podrá aparecer varias veces cuando las reglas del dominio permitan que una entidad disponga de varios elementos relacionados.

Por ejemplo:

`idxp_direcciones_entidad`

o:

`idxp_fechas_entidad`

no deberán convertirse automáticamente en índices `UNIQUE`.

Cuando exista una regla de unicidad adicional deberá representarse mediante el mecanismo de integridad correspondiente, utilizando:

`uk`

cuando se trate de una restricción única del modelo.

La finalidad de `idxp` es identificar un índice destinado al acceso sobre una referencia polimórfica, no expresar cardinalidad ni unicidad.

---

## 15. Relaciones polimórficas

Una relación polimórfica permite que un mismo elemento pueda relacionarse con registros pertenecientes a diferentes tipos de entidad.

El proyecto utiliza relaciones polimórficas en aquellas estructuras transversales para las que el diseño ha determinado que este mecanismo resulta adecuado.

Entre las estructuras que utilizan este patrón se encuentra:

* `Fecha` → tabla `fechas`.

Otras estructuras transversales podrán utilizarlo cuando así lo determine expresamente el diseño de datos.

La adopción del patrón polimórfico deberá responder a una responsabilidad común real y no utilizarse únicamente como mecanismo técnico para evitar relaciones explícitas.

`NOM-003` establece:

* la nomenclatura del par polimórfico;
* la nomenclatura de los índices asociados;
* su diferenciación respecto de las claves foráneas convencionales;
* y los criterios de representación nominal y física relacionados con el patrón.

La determinación de qué conceptos utilizan relaciones polimórficas corresponde al dominio y al diseño de datos.

### 15.1. Estructura

La representación física general de una referencia polimórfica utilizará un par de columnas:

`<concepto>_type`

y:

`<concepto>_id`

Por ejemplo:

`entidad_type`

`entidad_id`

Ambas columnas forman conjuntamente la referencia polimórfica y deberán interpretarse como una unidad.

Ninguna de ellas identifica por sí sola de forma completa el destino de la relación.

### 15.2. Sufijo `_type`

La columna:

`<concepto>_type`

identifica el tipo de entidad al que pertenece el registro referenciado.

Ejemplos:

* `entidad_type`
* `origen_type`
* `destino_type`
* `documentable_type`

El valor almacenado deberá seguir una estrategia estable, controlada y documentada conforme a lo establecido en el apartado 15.9.

### 15.3. Sufijo `_id`

La columna:

`<concepto>_id`

contiene el identificador del registro dentro del tipo indicado por:

`<concepto>_type`

Ejemplos:

* `entidad_id`
* `origen_id`
* `destino_id`
* `documentable_id`

Su significado no puede interpretarse correctamente sin conocer también el valor de `_type`.

La terminación `_id` identifica la función de la columna dentro de la referencia, pero no implica por sí misma la existencia de un constraint SQL `FOREIGN KEY`.

### 15.4. Par polimórfico

El par:

`<concepto>_type + <concepto>_id`

constituye conjuntamente la referencia polimórfica.

Conceptualmente, una combinación:

`entidad_type = <tipo_a>`

`entidad_id = 25`

representa una referencia diferente de:

`entidad_type = <tipo_b>`

`entidad_id = 25`

aunque el valor de `entidad_id` sea idéntico.

Por tanto, la identidad del destino no puede determinarse únicamente mediante `<concepto>_id`.

### 15.5. No constituye una FK compuesta convencional

El par polimórfico no deberá confundirse con una FK compuesta SQL ordinaria.

En una FK compuesta convencional, todas las columnas referencian una clave perteneciente a una tabla destino determinada.

En una relación polimórfica, el valor de:

`<concepto>_type`

determina qué conjunto o tabla debe interpretarse como destino de:

`<concepto>_id`

Por tanto, no existe necesariamente una única tabla destino contra la que declarar una FK SQL convencional.

### 15.6. `entidad_type` no es una FK

La columna:

`entidad_type`

no deberá modelarse como FK hacia las posibles tablas destino.

Representa el discriminador necesario para interpretar la referencia polimórfica.

Tampoco deberá confundirse automáticamente con una FK hacia la tabla:

`tipos`

La estructura:

`Tipo` → `tipos`

representa el mecanismo general de clasificación funcional definido por el proyecto.

El campo:

`entidad_type`

representa el discriminador de una referencia polimórfica.

Ambas responsabilidades son diferentes.

Solo podrán relacionarse entre sí si una decisión expresa del diseño de datos establece dicha correspondencia; no deberá deducirse por compartir el término «tipo».

### 15.7. `entidad_id` no es una FK convencional

La columna:

`entidad_id`

tampoco deberá declararse por sí sola como FK hacia una tabla concreta si puede contener identificadores de diferentes tablas.

Hacerlo representaría incorrectamente la semántica de la relación.

Por tanto, tanto en Visual Paradigm como en el modelo físico deberá distinguirse entre:

* una columna cuyo nombre utiliza el sufijo `_id`;
* y una columna que dispone realmente de un constraint `FOREIGN KEY`.

El sufijo `_id` por sí solo no convierte una columna en FK SQL.

### 15.8. Integridad referencial

Las relaciones polimórficas plantean una limitación importante: la integridad referencial hacia diferentes tablas no puede representarse normalmente mediante una FK SQL convencional única.

Por tanto, deberá definirse cómo se garantiza:

* validez de `<concepto>_type`;
* existencia de `<concepto>_id`;
* correspondencia entre ambos;
* tratamiento de eliminaciones;
* y ausencia de referencias huérfanas.

La solución concreta podrá depender de:

* diseño de aplicación;
* servicios de dominio;
* ORM;
* procedimientos;
* triggers;
* restricciones adicionales;
* decisiones arquitectónicas y de diseño de datos.

`NOM-003` no deberá ocultar esta limitación.

La estrategia concreta de integridad no forma parte exclusivamente de la nomenclatura y deberá quedar definida en la documentación de diseño correspondiente.

`NOM-003` deberá reflejar correctamente las estructuras resultantes sin simular mediante constraints nominales una integridad que el SGBD no garantiza realmente.

### 15.9. Valores de `_type`

Los valores almacenados en:

`<concepto>_type`

deberán utilizar una representación:

* estable;
* controlada;
* inequívoca;
* suficientemente compacta;
* independiente de reorganizaciones internas del código;
* y documentada.

No deberán almacenarse directamente nombres completos de clases de implementación como:

`App\Models\Empresa`

cuando ello convierta una decisión interna del framework en parte permanente de los datos.

Los valores tampoco deberán deducirse automáticamente del nombre físico de las tablas si dicha dependencia pudiera dificultar la evolución del modelo.

La estrategia concreta podrá utilizar, entre otras posibilidades:

* alias estables;
* códigos controlados;
* identificadores técnicos;
* u otro mecanismo explícitamente definido.

La estrategia adoptada deberá permitir resolver inequívocamente cada valor de `_type` hacia el tipo de entidad correspondiente.

La decisión definitiva sobre el formato y catálogo de valores de `_type` deberá documentarse en el diseño de datos y coordinarse con las capas de persistencia y ORM.

`NOM-003` establece los requisitos nominales de estabilidad y trazabilidad, pero no deberá anticipar una representación concreta mientras esta no haya sido adoptada formalmente.

### 15.10. Nomenclatura del concepto

El término utilizado antes de:

* `_type`
* `_id`

deberá describir el rol de la relación.

Cuando exista una única relación polimórfica genérica podrá utilizarse:

`entidad`

Cuando el contexto disponga de un término más específico deberá preferirse este.

Ejemplos:

* `propietario_type` + `propietario_id`
* `origen_type` + `origen_id`
* `destino_type` + `destino_id`

No deberá utilizarse siempre `entidad` si ello reduce la claridad.

### 15.11. Nulabilidad conjunta

Cuando una relación polimórfica sea opcional deberá evitarse que solo una de sus columnas tenga valor.

Conceptualmente deberán ser válidos:

* ambos campos informados;
* o ambos campos nulos,

cuando la relación permita ausencia.

Estados como:

`entidad_type = NULL`

`entidad_id = 25`

o:

`entidad_type = 'empresa'`

`entidad_id = NULL`

deberán considerarse inconsistentes salvo que exista una regla específica que los justifique.

La posibilidad de expresar esta regla mediante un `CHECK` deberá estudiarse según el sistema gestor utilizado.

Cuando el sistema gestor permita expresar adecuadamente esta regla mediante un constraint `CHECK`, su nombre deberá seguir la convención `chk` establecida en el apartado 12.

### 15.12. Unicidad

La existencia de una relación polimórfica no implica automáticamente unicidad.

Por ejemplo, una empresa podrá disponer de varias direcciones.

Por tanto, un índice:

`idxp_direcciones_entidad`

no deberá convertirse automáticamente en `UNIQUE`.

Cuando exista una regla de unicidad deberá modelarse explícitamente.

### 15.13. Borrado

La eliminación de una entidad referenciada mediante una relación polimórfica no dispondrá necesariamente de un `ON DELETE` SQL convencional.

Deberá establecerse explícitamente qué ocurre con los registros relacionados.

Las alternativas podrán incluir:

* eliminación;
* borrado lógico;
* conservación histórica;
* reasignación;
* rechazo de la operación;
* o cualquier otra regla funcional.

La elección dependerá del dominio y del diseño de datos, no de la nomenclatura.

### 15.14. Uso controlado

La existencia de relaciones polimórficas consolidadas en el proyecto no implica que el patrón deba utilizarse como solución universal.

Antes de aplicarlo a un nuevo concepto deberá comprobarse que:

* existe realmente una responsabilidad transversal común;
* los elementos relacionados comparten una semántica suficiente;
* la reutilización aporta valor al modelo;
* la ausencia de una FK convencional única resulta aceptable;
* la integridad puede garantizarse adecuadamente;
* y la solución reduce duplicación o rigidez sin ocultar diferencias relevantes del dominio.

Cuando el conjunto de posibles destinos sea pequeño, estable y semánticamente diferente, podrán resultar preferibles relaciones explícitas.

Cada incorporación de un nuevo concepto al patrón polimórfico deberá proceder de una decisión de diseño y no únicamente de conveniencia de implementación.

### 15.15. Ejemplo con `Direccion`

Si:

`direcciones`

puede relacionarse con distintos tipos de entidades, una representación física posible será:

| Columna        | Finalidad                                 |
|----------------|-------------------------------------------|
| `id`           | Identificador de la dirección             |
| `entidad_type` | Tipo de entidad propietaria o relacionada |
| `entidad_id`   | Identificador de dicha entidad            |
| ...            | Datos propios de la dirección             |

Índice polimórfico:

`idxp_direcciones_entidad`

No deberán crearse constraints ficticios como:

* `fk_direcciones_entidad_type`
* `fk_direcciones_entidad_id`

si no existe una tabla destino única que permita garantizar esas referencias.

Este ejemplo muestra la representación física del patrón y no constituye por sí solo la fuente que determina qué entidades pueden disponer de direcciones.

### 15.16. `Fecha` como aplicación consolidada

La estructura persistente:

`Fecha` → `fechas`

utiliza una relación polimórfica para asociar fechas funcionales a diferentes entidades del dominio.

La referencia utilizará:

* `entidad_type`;
* `entidad_id`.

Por tanto, la tabla:

`fechas`

podrá disponer del índice polimórfico:

`idxp_fechas_entidad`

cuando corresponda conforme al diseño físico y a los patrones de acceso.

Las columnas:

`entidad_type`

y:

`entidad_id`

no deberán modelarse como claves foráneas convencionales hacia las distintas tablas susceptibles de disponer de fechas.

La clasificación funcional de la fecha podrá relacionarse, cuando así lo establezca el modelo de datos, con la estructura general:

`Tipo` → `tipos`

mediante una FK convencional diferenciada de la referencia polimórfica.

Por ejemplo:

`tipo_fecha_id`

podrá ser una FK convencional hacia:

`tipos`

mientras que:

`entidad_type + entidad_id`

constituirá la referencia polimórfica.

Ambos mecanismos deberán mantenerse conceptualmente diferenciados.

### 15.17. Otros elementos reutilizables

El mismo patrón podrá evaluarse para otros conceptos transversales, por ejemplo:

* teléfonos;
* correos electrónicos;
* documentos;
* adjuntos;
* observaciones;
* u otros elementos reutilizables.

Su inclusión en esta lista no establece que deban utilizar persistencia polimórfica.

Cada concepto deberá analizarse individualmente y adoptar este patrón únicamente cuando el dominio y el diseño de datos determinen que resulta adecuado.

La posibilidad técnica de reutilizar el mecanismo no constituye por sí sola una justificación de diseño.

### 15.18. Representación en Visual Paradigm

En el modelo físico de Visual Paradigm, una referencia polimórfica formada por:

`entidad_type`

y:

`entidad_id`

se representará mediante columnas ordinarias de la tabla correspondiente.

No deberá crearse un constraint `FOREIGN KEY` para:

`entidad_id`

cuando no exista una única tabla destino que pueda ser referenciada mediante dicho constraint.

Del mismo modo:

`entidad_type`

no deberá modelarse como FK hacia:

`tipos`

ni hacia las posibles tablas destino únicamente por desempeñar la función de discriminador.

Cuando corresponda, deberá representarse el índice compuesto asociado mediante la convención:

`idxp_<tabla>_<concepto>`

Por ejemplo:

`idxp_fechas_entidad`

o:

`idxp_direcciones_entidad`

La relación conceptual con las entidades susceptibles de actuar como destino deberá quedar documentada mediante los diagramas UML, documentación de diseño, notas del modelo u otros mecanismos adecuados.

Visual Paradigm deberá representar la estructura física realmente existente y no constraints ficticios utilizados únicamente para hacer visible una relación conceptual.

### 15.19. Diferencia entre UML y modelo físico

En UML podrá existir una relación conceptual entre:

`Direccion`

y los conceptos capaces de disponer de direcciones.

En el modelo físico podrá implementarse mediante:

`entidad_type`

`entidad_id`

Ambas representaciones describen niveles diferentes.

No deberán introducirse los dos campos polimórficos en una clase UML únicamente para reproducir la implementación física si no forman parte del concepto del dominio.

La trazabilidad entre ambas representaciones deberá conservarse sin obligarlas a tener una estructura idéntica.

### 15.20. Índice asociado

Cuando una referencia polimórfica necesite un índice asociado, su nomenclatura seguirá las reglas establecidas en el apartado 14.

Por ejemplo, para:

`fechas`

con:

`entidad_type + entidad_id`

el índice podrá denominarse:

`idxp_fechas_entidad`

La definición física y el orden de sus columnas deberán responder a los patrones reales de acceso.

### 15.21. Documentación de destinos permitidos

Cada relación polimórfica deberá permitir conocer qué tipos de entidad pueden actuar como destino.

No deberá considerarse que cualquier tabla del sistema es automáticamente válida por el mero hecho de utilizar:

`entidad_type`

La lista o mecanismo que determine los destinos permitidos deberá mantenerse de forma:

* explícita;
* controlada;
* trazable;
* y extensible cuando el dominio lo requiera.

La documentación de destinos permitidos deberá identificar el concepto o estructura polimórfica a la que corresponde la lista.

No deberá existir necesariamente un único conjunto global de destinos para todas las relaciones polimórficas del sistema.

Por ejemplo, los destinos permitidos para:

`Fecha`

podrán ser diferentes de los permitidos para:

`Direccion`

u otra estructura transversal.

---

## 16. Campos técnicos estándar

Las tablas persistentes propias del proyecto incorporarán, como criterio general, un conjunto común de campos técnicos destinados al funcionamiento interno de persistencia, mantenimiento y borrado lógico.

Estos campos deberán diferenciarse expresamente de los atributos funcionales del dominio.

La convención se ha definido de forma compatible con los mecanismos de persistencia previstos para el proyecto, sin convertir las convenciones de un framework concreto en la fuente conceptual del modelo de datos.

### 16.1. Campos comunes

Como criterio general, las tablas persistentes propias del proyecto dispondrán de:

* `activo`;
* `created_at`;
* `updated_at`;
* `deleted_at`;

además de su mecanismo de identificación y de los campos funcionales correspondientes.

Esta estructura constituye la convención técnica común del proyecto.

Podrá exceptuarse únicamente una tabla cuando su naturaleza técnica o estructural haga que alguno de estos campos carezca realmente de significado o produzca una representación incorrecta.

Toda excepción deberá:

* estar justificada por el diseño de datos;
* quedar documentada;
* aplicarse de forma consciente;
* y no introducirse únicamente para reducir columnas o simplificar una implementación.

Las tablas funcionales ordinarias no deberán omitir estos campos sin una razón expresa.

### 16.2. Campo `activo`

Las tablas a las que resulte aplicable la estructura técnica común incorporarán:

`activo`

como campo booleano destinado a indicar si el registro se encuentra funcionalmente activo o habilitado.

El valor deberá interpretarse como:

`activo = TRUE`

registro activo.

`activo = FALSE`

registro inactivo.

### 16.3. `activo` y borrado lógico

El campo:

`activo`

no deberá confundirse con:

`deleted_at`

Ambos representan conceptos diferentes.

`activo` permite desactivar un registro manteniéndolo como parte ordinaria de los datos.

`deleted_at` indica que el registro ha sido eliminado lógicamente.

Por tanto, podrán existir registros:

* activos y no eliminados;
* inactivos y no eliminados;
* o eliminados lógicamente.

Las reglas funcionales deberán determinar qué operaciones están permitidas en cada situación.

### 16.4. `created_at`

Las tablas a las que resulte aplicable la estructura técnica común incorporarán:

`created_at`

para registrar la fecha y hora de creación técnica del registro.

Este campo utiliza deliberadamente una convención técnica ampliamente reconocida en mecanismos de persistencia y compatible con las tecnologías previstas para el proyecto.

No deberá sustituirse por:

`fecha_creacion`

cuando represente exclusivamente la creación técnica del registro, ya que no constituye una fecha funcional del dominio.

### 16.5. `updated_at`

Las tablas a las que resulte aplicable la estructura técnica común incorporarán:

`updated_at`

para registrar la fecha y hora de la última actualización técnica del registro.

Este campo no deberá confundirse con una fecha funcional del dominio.

### 16.6. `deleted_at`

Las tablas que utilicen el mecanismo común de borrado lógico incorporarán:

`deleted_at`

para registrar la fecha y hora correspondiente.

Su valor será:

`NULL`

mientras el registro no haya sido eliminado lógicamente.

Cuando se produzca el borrado lógico contendrá la marca temporal correspondiente.

### 16.7. Convención técnica deliberada

Los nombres:

* `created_at`;
* `updated_at`;
* `deleted_at`;

constituyen una excepción deliberada a la preferencia general por terminología derivada del vocabulario funcional en español.

Se mantienen porque:

* representan conceptos técnicos internos de persistencia;
* poseen una semántica ampliamente reconocible;
* favorecen la interoperabilidad con las tecnologías de persistencia previstas;
* son compatibles con convenciones ampliamente utilizadas por frameworks como Laravel;
* y no forman parte del vocabulario funcional mostrado a los usuarios.

Esta excepción pertenece exclusivamente al ámbito técnico de persistencia.

No deberá trasladarse automáticamente a:

* atributos funcionales UML;
* términos del dominio;
* nombres de operaciones;
* documentación funcional;
* ni otros elementos ajenos a la persistencia.

### 16.8. Campos internos y clase `Fecha`

Los campos:

* `created_at`
* `updated_at`
* `deleted_at`

no deberán almacenarse mediante la clase polimórfica `Fecha`.

La clase `Fecha` se reserva para fechas funcionales o de dominio.

Por tanto deberá mantenerse la separación:

**fechas de dominio → `Fecha`**

**fechas técnicas de persistencia → `created_at`, `updated_at`, `deleted_at`**

### 16.9. Tabla `fechas`

La tabla:

`fechas`

forma parte de las estructuras persistentes ordinarias del proyecto y utilizará los campos técnicos comunes:

* `activo`;
* `created_at`;
* `updated_at`;
* `deleted_at`.

Estos campos describen el ciclo de vida del propio registro de `Fecha`.

No deberán confundirse con:

`fecha`

que representa el valor temporal funcional almacenado por dicho registro.

### 16.10. Estructura de referencia de `fechas`

La tabla:

`fechas`

utilizará como estructura persistente básica los elementos necesarios para representar:

* su identidad;
* la referencia polimórfica al concepto relacionado;
* la clasificación funcional de la Fecha mediante `Tipo`;
* el valor temporal funcional;
* y los campos técnicos comunes que resulten aplicables.

Como elementos actualmente consolidados se utilizarán:

| Campo           | Finalidad                                           |
|-----------------|-----------------------------------------------------|
| `id`            | Identificador interno                               |
| `entidad_type`  | Discriminador de la entidad relacionada             |
| `entidad_id`    | Identificador de la entidad relacionada             |
| `tipo_fecha_id` | Clasificación funcional de la fecha mediante `Tipo` |
| `fecha`         | Valor temporal funcional                            |
| `activo`        | Estado funcional del registro                       |
| `created_at`    | Creación técnica                                    |
| `updated_at`    | Última actualización técnica                        |
| `deleted_at`    | Borrado lógico                                      |

En esta estructura deberán distinguirse expresamente:

**Referencia polimórfica**

`entidad_type + entidad_id`

**Referencia convencional hacia `tipos`**

`tipo_fecha_id`

La primera no constituye una FK SQL convencional hacia las entidades destino.

La segunda podrá constituir una FK convencional hacia:

`tipos`

conforme al diseño físico correspondiente.

La tabla `fechas` podrá incorporar otros campos propios cuando el dominio y el diseño de datos determinen que resultan necesarios.

Dichos campos adicionales no deberán deducirse automáticamente de ejemplos históricos ni considerarse obligatorios únicamente por aparecer en versiones anteriores del modelo.

La definición detallada de tipos SQL, nulabilidad, restricciones, índices y demás propiedades físicas deberá mantenerse en el diseño de datos correspondiente.

### 16.11. Excepciones a los campos técnicos comunes

La omisión de alguno de los campos técnicos comunes deberá considerarse una excepción al modelo ordinario de persistencia.

Podrá justificarse, entre otros casos, para estructuras:

* estrictamente técnicas;
* auxiliares;
* temporales;
* generadas o gestionadas por el sistema gestor;
* asociativas cuya semántica no admita determinado estado;
* o externas al control directo del proyecto.

La excepción deberá evaluarse individualmente.

No deberá deducirse que una tabla carece de:

`activo`

o:

`deleted_at`

únicamente porque sea pequeña, asociativa o de clasificación.

En particular, las tablas funcionales centrales del proyecto deberán seguir la estructura común salvo decisión expresa de diseño.

---

## 17. Borrado lógico

El borrado lógico mediante:

`deleted_at`

constituye el mecanismo ordinario de eliminación de registros persistentes propios del proyecto.

Esta decisión forma parte de la estructura técnica común del modelo.

Las excepciones deberán responder a una necesidad técnica o de diseño suficientemente justificada y documentarse conforme al apartado 16.11.

### 17.1. Campo estándar

El campo será:

`deleted_at`

y representará la fecha y hora en la que el registro fue eliminado lógicamente.

Mientras el registro no se encuentre eliminado:

`deleted_at = NULL`

### 17.2. Aplicación general

El campo:

`deleted_at`

se incorporará a las tablas persistentes propias del proyecto sujetas al mecanismo ordinario de borrado lógico.

Su existencia no implica que todas las operaciones funcionales permitan eliminar cualquier registro.

Las reglas del dominio podrán:

* impedir la eliminación;
* limitarla;
* requerir permisos;
* exigir auditoría;
* utilizar únicamente desactivación mediante `activo`;
* o establecer otras condiciones.

Por tanto, disponer físicamente de `deleted_at` no constituye por sí solo autorización funcional para eliminar el registro.

### 17.3. Diferencia entre desactivación y eliminación

Se distinguirá entre:

**Desactivación**

`activo = FALSE`

El registro continúa existiendo funcionalmente pero deja de estar disponible para determinadas operaciones.

**Borrado lógico**

`deleted_at IS NOT NULL`

El registro se considera eliminado sin desaparecer físicamente de la base de datos.

Ambos mecanismos podrán coexistir porque representan estados distintos.

### 17.4. Borrado físico

La existencia de `deleted_at` no prohíbe de forma absoluta el borrado físico.

Podrá ser necesario para:

* mantenimiento técnico;
* obligaciones legales;
* limpieza de datos temporales;
* datos erróneos sin valor histórico;
* o procesos específicos.

El borrado físico deberá considerarse una operación excepcional y controlada cuando afecte a información funcional.

### 17.5. Relaciones

Las relaciones deberán tener en cuenta que un registro físicamente presente puede encontrarse eliminado lógicamente.

Por tanto, el diseño de datos y las capas responsables deberán establecer reglas para:

* consultas;
* FK;
* unicidad;
* relaciones asociativas;
* relaciones polimórficas;
* auditoría;
* sincronización;
* y cualquier otro mecanismo afectado por el ciclo de vida del registro.

La existencia de `deleted_at` no determina automáticamente cómo deberán comportarse estas relaciones.

### 17.6. Relaciones polimórficas

En las relaciones polimórficas deberá prestarse especial atención al borrado lógico del destino.

Un par:

`entidad_type`

`entidad_id`

puede continuar apuntando a un registro existente físicamente pero con:

`deleted_at IS NOT NULL`

La aplicación deberá distinguir esta situación de una referencia realmente huérfana.

### 17.7. Auditoría

Cuando una operación de borrado lógico deba ser auditada, el mecanismo de auditoría correspondiente deberá registrar la acción conforme a las reglas establecidas para dicho ámbito.

La auditoría constituye un mecanismo diferente de:

`deleted_at`

`deleted_at` representa el estado técnico de borrado lógico del registro.

La auditoría, cuando corresponda, conserva información sobre las acciones realizadas y su contexto.

Ambos mecanismos no deberán confundirse ni utilizarse como sustitutos entre sí.

## 18. Valores por defecto y nulabilidad

Los valores por defecto y la nulabilidad forman parte de la definición física de los datos y deberán representar correctamente la semántica del modelo.

No deberán utilizarse únicamente para simplificar:

* formularios;
* migraciones;
* ORM;
* código de aplicación;
* importaciones;
* o procesos de sincronización.

Deberá distinguirse entre:

* valor conocido;
* ausencia de valor;
* valor todavía no determinado;
* valor no aplicable;
* y valor predeterminado.

### 18.1. Valores por defecto

Un valor por defecto deberá utilizarse únicamente cuando exista un valor inicial válido y conocido para todos los registros a los que se aplique.

No deberá utilizarse un valor por defecto para ocultar la ausencia de un dato que funcionalmente debería proporcionarse.

Ejemplos de valores por defecto que podrán resultar válidos:

* `activo = TRUE`;
* valores iniciales de contadores cuando exista una regla clara;
* estados iniciales cuando estos estén definidos inequívocamente;
* o valores técnicos establecidos de forma automática.

La existencia de un valor por defecto deberá formar parte de la definición del modelo y no depender únicamente del comportamiento de una interfaz.

### 18.2. Campo `activo`

Las tablas que utilicen el campo técnico común:

`activo`

tendrán como criterio general el valor por defecto:

`TRUE`

De esta forma, un nuevo registro se considerará activo mientras no exista una decisión expresa que determine otro estado inicial.

Cuando un concepto necesite comenzar funcionalmente inactivo deberá documentarse la excepción en el diseño correspondiente.

### 18.3. `created_at`

El campo técnico:

`created_at`

deberá establecerse automáticamente cuando se cree el registro.

No se utilizará un valor temporal artificial como valor por defecto.

La implementación podrá utilizar:

* mecanismos del sistema gestor;
* ORM;
* migraciones;
* o lógica de persistencia;

siempre que el resultado respete la semántica establecida.

### 18.4. `updated_at`

El campo:

`updated_at`

representará la fecha y hora de la última modificación técnica del registro.

Su tratamiento inicial deberá ser coherente con el mecanismo de persistencia utilizado.

Podrá:

* establecerse inicialmente en el momento de creación;
* o quedar `NULL` hasta que se produzca una primera modificación;

siempre que la decisión se aplique de forma homogénea.

La estrategia deberá establecerse de forma homogénea en el diseño físico antes de su implementación.

La tecnología de persistencia deberá respetar posteriormente la semántica adoptada.

### 18.5. `deleted_at`

El campo:

`deleted_at`

utilizará como valor ordinario:

`NULL`

mientras el registro no se encuentre eliminado lógicamente.

No se utilizarán:

* fechas artificiales;
* valores mínimos;
* valores máximos;
* `0`;
* ni otras marcas especiales;

para representar que un registro no ha sido eliminado.

### 18.6. Uso de `NULL`

`NULL` representará ausencia de valor cuando dicha ausencia sea válida en el modelo.

No deberá interpretarse automáticamente siempre como:

`desconocido`

porque su significado dependerá de la columna.

Según el contexto podrá representar:

* dato no informado;
* dato todavía no conocido;
* dato no aplicable;
* relación inexistente;
* o ausencia técnica de un evento.

El significado deberá ser inequívoco dentro de cada elemento.

### 18.7. `NOT NULL`

Se utilizará `NOT NULL` cuando el dato deba existir para que el registro sea válido en el nivel físico correspondiente.

La obligatoriedad deberá derivarse de:

* modelo;
* dominio;
* integridad;
* o requisito técnico real.

No deberá aplicarse automáticamente a todas las columnas únicamente para evitar valores nulos.

### 18.8. Nulabilidad durante el ciclo de vida

Un dato puede ser funcionalmente obligatorio en un estado final pero todavía desconocido durante la creación inicial del registro.

Cuando esto ocurra deberá distinguirse entre:

* obligatoriedad estructural;
* obligatoriedad según estado;
* y obligatoriedad de proceso.

No deberá utilizarse `NOT NULL` si impide representar estados transitorios válidos del sistema.

Cuando la obligatoriedad dependa de un estado o proceso deberá garantizarse mediante el mecanismo más adecuado.

### 18.9. Cadena vacía

Una cadena vacía:

`''`

no se considerará equivalente a:

`NULL`

Como criterio general:

* `NULL` representa ausencia de dato;
* `''` representa un texto existente cuya longitud es cero.

No deberá utilizarse una cadena vacía para evitar una columna nullable cuando conceptualmente no existe información.

### 18.10. Espacios

No deberán utilizarse cadenas formadas únicamente por espacios para representar ausencia de información.

Cuando proceda, los valores textuales deberán normalizarse antes de persistirse.

### 18.11. Valores numéricos artificiales

No deberán utilizarse valores como:

* `0`;
* `-1`;
* `9999`;

para representar ausencia de información salvo que formen parte legítima del dominio.

Especialmente, una FK opcional deberá utilizar normalmente:

`NULL`

y no un identificador artificial como:

`0`

### 18.12. Fechas desconocidas

Las fechas funcionales desconocidas no deberán representarse mediante valores artificiales como:

* `1900-01-01`;
* `1970-01-01`;
* `9999-12-31`;

salvo que un sistema externo imponga dicha convención.

Cuando una fecha funcional todavía no exista, simplemente no deberá existir el registro correspondiente en:

`fechas`

si esa es la representación adecuada al dominio.

Cuando exista un registro `Fecha` cuyo valor pueda legítimamente desconocerse deberá analizarse específicamente si:

`fecha`

puede admitir `NULL`.

No deberá decidirse de forma genérica para todos los tipos de fecha.

### 18.13. Relaciones opcionales

Cuando una relación convencional sea opcional, su FK podrá admitir:

`NULL`

cuando el modelo permita realmente la ausencia de dicha relación.

No deberán crearse registros artificiales denominados, por ejemplo:

* `ninguno`;
* `sin_asignar`;
* `desconocido`;

únicamente para evitar una FK nullable.

La nulabilidad deberá representar la semántica real de la relación.

### 18.14. Relaciones polimórficas opcionales

Cuando una relación polimórfica sea opcional, el par:

`<concepto>_type`

`<concepto>_id`

deberá mantenerse coherente.

Como regla general serán válidos únicamente:

**Relación existente**

* `<concepto>_type IS NOT NULL`
* `<concepto>_id IS NOT NULL`

**Relación ausente**

* `<concepto>_type IS NULL`
* `<concepto>_id IS NULL`

No deberán considerarse estados válidos ordinarios aquellos en los que solo una de las dos columnas tenga valor.

### 18.15. Booleanos

Los campos booleanos deberán utilizar únicamente los estados necesarios para representar el concepto.

Cuando la propiedad sea estrictamente binaria deberán utilizarse:

* `TRUE`;
* `FALSE`.

No deberá incorporarse `NULL` como tercer estado por comodidad.

Si existe funcionalmente un tercer significado como:

* desconocido;
* pendiente;
* no aplicable;

deberá analizarse si el concepto continúa siendo realmente booleano.

### 18.16. Valores pertenecientes a `Configuracion`

Cuando un valor forme parte del concepto funcional:

`Configuracion`

su valor por defecto, posibilidad de sobrescritura y comportamiento de fallback deberán proceder de las fuentes de dominio y reglas de negocio responsables.

El modelo vigente establece que cada `Empresa` dispone exactamente de una `Configuracion` asignada.

Dicha asignación podrá corresponder a:

* la configuración general de código `1`;
* o una configuración específica.

Cuando una configuración específica no defina un valor, deberá utilizarse el valor correspondiente de la configuración general `1`.

Este mecanismo de fallback no implica que la `Empresa` tenga asignadas simultáneamente dos configuraciones.

Desde el punto de vista de persistencia, `NOM-003` deberá respetar esta semántica y establecer únicamente las convenciones nominales y físicas necesarias para representarla.

Un valor de configuración podrá:

* admitir `NULL` cuando este represente expresamente «no definido en esta configuración» y permita aplicar el fallback;
* disponer de un valor explícito cuando la configuración lo sobrescriba;
* o utilizar otra representación cuando así lo establezca el diseño de datos.

No deberá utilizarse un valor por defecto físico de base de datos si este impide distinguir entre:

* un valor definido explícitamente;
* y la ausencia de valor que debe activar el fallback hacia la configuración general.

La estructura de `Configuracion` no deberá extenderse automáticamente a configuraciones por:

* centro;
* usuario;
* proceso;
* dispositivo;
* u otros ámbitos;

salvo que el dominio establezca expresamente un mecanismo diferente.

### 18.17. Valores por defecto y migraciones

Las migraciones deberán reflejar los valores por defecto establecidos por el modelo de datos.

No deberá utilizarse un valor diferente únicamente porque:

* Laravel;
* un ORM;
* el sistema gestor;
* o una herramienta de generación;

proponga automáticamente otra opción.

Cuando la tecnología proporcione de forma nativa el mismo comportamiento definido por el modelo podrá aprovecharse dicha convención.

La implementación deberá adaptarse a la semántica del modelo y no redefinirla mediante valores por defecto tecnológicos.

### 18.18. Valores por defecto e importación

La ausencia de datos durante una importación no deberá provocar automáticamente la utilización del valor por defecto.

Deberá diferenciarse entre:

* dato omitido porque corresponde aplicar el valor predeterminado;
* dato desconocido;
* dato inválido;
* y dato no disponible en la fuente.

Esta diferencia será especialmente importante en importaciones o migraciones desde otros sistemas.

---

## 19. Restricciones y reglas de integridad

La base de datos deberá garantizar todas aquellas invariantes que puedan expresarse razonablemente en el nivel físico sin trasladar indebidamente al sistema gestor reglas que pertenezcan al dominio, los procesos o las reglas funcionales de `Configuracion`.

La integridad deberá considerarse una responsabilidad compartida entre:

* modelo de datos;
* sistema gestor;
* dominio;
* aplicación;
* servicios;
* integraciones;
* y procesos de sincronización.

### 19.1. Integridad de entidad

Toda tabla persistente deberá disponer de un mecanismo inequívoco para identificar sus registros.

Este mecanismo será normalmente:

* una PK simple;
* o una PK compuesta cuando exista una razón suficientemente justificada.

La identidad deberá mantenerse estable durante la vida del registro.

### 19.2. Integridad referencial

Las relaciones convencionales entre tablas deberán utilizar claves foráneas cuando:

* exista una tabla destino única;
* la relación pueda expresarse mediante SQL;
* y no exista una razón técnica o funcional suficiente para impedirlo.

La aplicación no deberá sustituir innecesariamente la integridad que puede garantizar directamente la base de datos.

### 19.3. Relaciones polimórficas

Las referencias polimórficas constituyen una excepción a la FK convencional.

El par:

`<concepto>_type`

`<concepto>_id`

no podrá garantizar normalmente su destino mediante una única FK SQL.

Por tanto, deberán existir mecanismos complementarios para controlar:

* tipos permitidos;
* existencia del registro;
* coherencia del par;
* eliminaciones;
* restauraciones;
* y referencias huérfanas.

La ausencia de una FK convencional no deberá interpretarse como ausencia de una regla de integridad.

La ubicación concreta de cada mecanismo complementario deberá quedar documentada.

### 19.4. Integridad de `Fecha`

La tabla:

`fechas`

deberá garantizar que cada registro mantenga coherencia entre:

* `entidad_type`;
* `entidad_id`;
* `tipo_fecha_id`;
* y `fecha`.

No será suficiente comprobar que:

`tipo_fecha_id`

existe en:

`tipos`

También deberá garantizarse, mediante el nivel adecuado de la aplicación, que el tipo de fecha sea válido para la clase de entidad indicada.

La FK convencional de:

`tipo_fecha_id`

hacia:

`tipos`

podrá garantizar que el registro de clasificación exista.

Sin embargo, la base de datos no garantizará necesariamente por sí sola que dicho `Tipo` pertenezca a la rama funcional válida para:

* fechas;
* la entidad referenciada;
* y el contexto correspondiente.

Estas compatibilidades deberán proceder de las reglas de dominio y garantizarse mediante el mecanismo apropiado.

`NOM-003` deberá reflejar las estructuras físicas resultantes sin convertirse en la fuente que determine qué tipos de fecha son funcionalmente válidos para cada entidad.

### 19.5. Integridad de referencias hacia `tipos`

Las FK hacia:

`tipos`

garantizarán mediante integridad referencial la existencia del registro referenciado.

Sin embargo, una FK SQL convencional no podrá garantizar por sí sola que el registro pertenezca a la rama funcional esperada de la jerarquía de `Tipo`.

Por tanto, deberán distinguirse:

**Integridad referencial**

El registro de `tipos` existe.

**Validez funcional**

El registro pertenece a la clasificación, rama o contexto permitido para la referencia concreta.

La primera podrá garantizarse mediante FK.

La segunda deberá garantizarse mediante las reglas de dominio y los mecanismos de validación establecidos por el diseño.

`NOM-003` no deberá introducir tablas específicas por rama únicamente para obtener una FK más restrictiva si el modelo ha establecido que dichas clasificaciones utilizan la tabla general `tipos`.

### 19.6. Restricciones únicas

Las reglas de unicidad reales deberán trasladarse a la base de datos mediante:

`UNIQUE`

cuando puedan expresarse físicamente.

No deberá dependerse únicamente de una consulta previa realizada por la aplicación.

Esto resulta especialmente importante ante operaciones concurrentes.

### 19.7. Restricciones de comprobación

Los `CHECK` deberán utilizarse cuando permitan garantizar de forma clara una invariante local de la tabla.

Ejemplos posibles:

* rangos;
* valores mínimos;
* coherencia entre columnas;
* pares opcionales;
* o combinaciones sencillas de valores.

No se utilizarán para introducir lógica funcional excesivamente compleja.

### 19.8. Coherencia de pares polimórficos

Cuando el sistema gestor lo permita de forma adecuada, podrá existir un `CHECK` que garantice que los pares polimórficos sean:

* ambos `NULL`;
* o ambos no `NULL`.

Conceptualmente:

`(<concepto>_type IS NULL AND <concepto>_id IS NULL)`

o:

`(<concepto>_type IS NOT NULL AND <concepto>_id IS NOT NULL)`

El nombre seguiría la convención:

`chk_<tabla>_<concepto>`

o una forma suficientemente descriptiva.

### 19.9. Campo `activo`

Cuando una tabla utilice:

`activo`

como estado booleano binario, el campo deberá definirse:

`NOT NULL`

y utilizar normalmente:

`TRUE`

como valor por defecto, salvo que el diseño funcional determine otro estado inicial.

No deberá existir:

`activo = NULL`

cuando el concepto únicamente admita los estados activo e inactivo.

### 19.10. Campos técnicos temporales

Las tablas sujetas a la estructura técnica común deberán mantener reglas coherentes para:

* `created_at`;
* `updated_at`;
* `deleted_at`.

Como criterio general:

`created_at`

deberá disponer de valor una vez creado el registro.

`deleted_at`

admitirá:

`NULL`

mientras no exista borrado lógico.

La nulabilidad y comportamiento inicial de:

`updated_at`

deberán establecerse homogéneamente en el diseño físico.

### 19.11. `activo` y `deleted_at`

No se establecerá una equivalencia automática entre:

`activo`

y:

`deleted_at`.

Ambos campos representan conceptos distintos.

Por tanto:

`deleted_at IS NOT NULL`

no implicará por definición normativa que:

`activo = FALSE`

salvo que una regla específica del modelo establezca dicha relación.

Las reglas de borrado, restauración y actividad deberán definir expresamente las combinaciones válidas cuando sea necesario.

### 19.12. Integridad temporal del dominio

Las fechas funcionales almacenadas mediante `Fecha` podrán necesitar reglas entre distintos tipos temporales.

Por ejemplo, podrá existir una regla conceptual equivalente a:

**fecha de fin posterior o igual a fecha de inicio**

Dado que estas fechas pueden existir como filas diferentes de `fechas`, la regla no será necesariamente expresable mediante un `CHECK` convencional de una única fila.

Deberá garantizarse mediante:

* dominio;
* servicio;
* validación;
* procedimiento;
* o mecanismo adecuado.

### 19.13. Integridad de tablas asociativas

Las tablas asociativas deberán impedir duplicaciones cuando una misma relación no pueda existir más de una vez.

Por ejemplo, si una asignación entre autor y publicacion debe ser única, deberá existir una restricción apropiada sobre:

* `autor_id`;
* `publicacion_id`;

aunque la tabla disponga además de su propia columna:

`id`

La existencia de una PK técnica `id` no sustituirá una restricción de unicidad funcional sobre la combinación de FK cuando esta sea necesaria.

### 19.14. Registros inactivos y unicidad

Cuando exista:

`activo`

deberá analizarse si las restricciones únicas afectan también a registros inactivos.

No deberá suponerse automáticamente que desactivar un registro permite crear otro con los mismos valores.

La regla dependerá de la identidad funcional del concepto.

### 19.15. Registros eliminados y unicidad

La existencia de:

`deleted_at`

también puede afectar a la interpretación funcional de las restricciones únicas.

Deberá decidirse para cada caso si un registro eliminado lógicamente:

* continúa reservando el valor único;
* o permite reutilizarlo.

Esta cuestión no deberá resolverse únicamente desde el ORM.

### 19.16. Integridad y auditoría

Cuando el proyecto utilice mecanismos de auditoría, estos deberán conservar la información necesaria conforme al diseño específico de dicho ámbito.

La auditoría no deberá utilizarse como sustituto de:

* PK;
* FK;
* UK;
* CHECK;
* ni otros mecanismos de integridad física.

La auditoría registra acciones y cambios.

Los constraints impiden o limitan estados inválidos.

Ambas responsabilidades deberán mantenerse diferenciadas.

### 19.17. Integridad y borrado lógico

El borrado lógico deberá respetar las relaciones existentes.

La utilización de:

`deleted_at`

no deberá permitir que el sistema considere inexistente un registro mientras continúan existiendo relaciones que requieren su presencia funcional.

Las reglas deberán distinguir entre:

* existencia física;
* eliminación lógica;
* actividad;
* y validez funcional.

### 19.18. Integridad y sincronización

Los mecanismos de sincronización que utilicen el modelo de datos deberán respetar las mismas invariantes de integridad que resulten aplicables al sistema central.

`NOM-003` no define:

* la estrategia de sincronización;
* el funcionamiento sin conexión;
* la resolución de conflictos;
* ni la selección de subconjuntos de datos.

Estas responsabilidades deberán documentarse en el ámbito arquitectónico y de diseño correspondiente.

La sincronización no deberá modificar la semántica de:

* PK;
* FK;
* UK;
* referencias a `Tipo`;
* relaciones polimórficas;
* ni otras reglas de integridad establecidas por el modelo de datos.

### 19.19. Integridad y particionamiento

Cuando el modelo físico utilice particionamiento, dicha estrategia no deberá alterar el significado lógico de:

* identificadores;
* relaciones;
* claves;
* referencias;
* ni reglas de integridad.

Una entidad deberá continuar siendo identificable inequívocamente con independencia de su ubicación física.

La estrategia concreta de particionamiento, incluidos sus criterios y ciclos de mantenimiento, deberá documentarse fuera de `NOM-003` salvo en aquello que afecte directamente a las convenciones nominales de los objetos físicos.

### 19.20. Reglas no expresables físicamente

Cuando una regla no pueda garantizarse adecuadamente mediante el sistema gestor deberá documentarse dónde se garantiza.

La documentación deberá permitir distinguir entre reglas controladas por:

* base de datos;
* dominio;
* aplicación;
* servicio;
* integración;
* sincronización;
* o procedimiento manual.

La ausencia de un constraint SQL no implica que la regla deje de existir.

---

## 20. Nomenclatura de constraints

Los constraints controlados por el proyecto utilizarán nombres explícitos, estables y previsibles.

Siempre que sea posible se evitará depender de identificadores automáticos generados por:

* sistema gestor;
* ORM;
* migraciones;
* Visual Paradigm;
* u otras herramientas.

### 20.1. Convención general

Los nombres de constraints utilizarán:

**`snake_case`**

y comenzarán mediante un prefijo que identifique su naturaleza.

Las convenciones establecidas son:

| Tipo             | Prefijo |
|------------------|---------|
| Primary key      | `pk`    |
| Foreign key      | `fk`    |
| Unique key       | `uk`    |
| Check constraint | `chk`   |

### 20.2. Primary key

La forma general será:

`pk_<tabla>`

Ejemplos:

* `pk_personas`
* `pk_empresas`
* `pk_tipos`
* `pk_fechas`

La forma será la misma independientemente de que la PK sea:

* simple;
* o compuesta.

### 20.3. Foreign key

La forma general será:

`fk_<tabla_origen>_<concepto>`

Ejemplos:

* `fk_actas_empresa`
* `fk_fechas_tipo_fecha`
* `fk_tipos_tipo_padre`
* `fk_documentos_creador`

El concepto deberá describir la responsabilidad de la relación.

### 20.4. Foreign keys hacia `tipos`

Cuando una tabla disponga de una o varias FK hacia:

`tipos`

las columnas y constraints deberán utilizar el nombre funcional del rol representado.

Por ejemplo, podrán existir columnas como:

* `tipo_fecha_id`;
* `tipo_documento_id`;
* `estado_id`;

cuando esas denominaciones correspondan realmente a clasificaciones representadas mediante la tabla general:

`tipos`

Los constraints correspondientes utilizarán igualmente el rol:

* `fk_fechas_tipo_fecha`;
* `fk_personas_tipo_documento`;
* `fk_actas_estado`;

cuando dichas relaciones formen parte del diseño.

No se utilizará una denominación genérica como:

`tipo_id`

o:

`fk_fechas_tipo`

cuando exista más de una clasificación posible o cuando el rol específico mejore sustancialmente la interpretación.

La existencia de nombres como:

`tipo_documento_id`

no implica una tabla:

`tipos_documento`

ni una clase:

`TipoDocumento`.

Representa un rol concreto de una FK cuya tabla destino es:

`tipos`.

### 20.5. Unique key

La forma general será:

`uk_<tabla>_<concepto>`

Ejemplos sintácticos:

* `uk_registros_ejemplo_codigo_externo`
* `uk_autores_publicaciones_autor_publicacion`

Cuando la regla afecte a varias columnas podrá utilizarse una expresión abreviada que identifique suficientemente la combinación.

La aparición de un ejemplo en este apartado no establece la existencia de la tabla, columnas o regla de unicidad correspondiente.

Toda restricción `UNIQUE` deberá proceder del diseño de datos y de la regla de integridad que deba garantizar.

### 20.6. Check constraint

La forma general será:

`chk_<tabla>_<regla>`

Ejemplos:

* `chk_actas_numero_plazas`
* `chk_fechas_entidad`
* `chk_periodos_rango`

El término final deberá describir la regla y no reproducir literalmente toda la expresión SQL.

### 20.7. Constraint para pares polimórficos

Cuando se utilice un `CHECK` para garantizar la coherencia de:

`entidad_type`

y:

`entidad_id`

podrá utilizarse:

`chk_<tabla>_entidad`

Ejemplos:

* `chk_fechas_entidad`
* `chk_direcciones_entidad`

Si una tabla dispone de varios pares polimórficos deberá utilizarse el nombre de cada rol.

### 20.8. Nombre físico de la tabla

El constraint utilizará el nombre físico real de la tabla, incluido su plural.

Por ejemplo:

Tabla:

`fechas`

PK:

`pk_fechas`

y no:

`pk_fecha`

### 20.9. `_id` en nombres de FK

El sufijo:

`_id`

se utilizará en la columna FK.

No será necesario conservarlo en el nombre del constraint cuando el concepto resulte claro.

Ejemplo:

Columna:

`tipo_fecha_id`

Constraint:

`fk_fechas_tipo_fecha`

Esta diferencia será deliberada.

### 20.10. Constraints y relaciones polimórficas

No deberán crearse nombres:

`fk_...`

para relaciones que no dispongan realmente de un constraint `FOREIGN KEY`.

Por ejemplo:

`entidad_id`

dentro de:

`fechas`

no deberá producir:

`fk_fechas_entidad`

si no existe una tabla destino única.

La nomenclatura deberá representar la estructura real y no una relación conceptual inexistente a nivel SQL.

### 20.11. Nombres autogenerados

Cuando una herramienta proponga nombres automáticos deberá sustituirse el nombre si no cumple `NOM-003`, siempre que el elemento se encuentre bajo control del proyecto y pueda renombrarse sin incumplir una restricción técnica externa.

Esta regla será aplicable, entre otros, a elementos generados mediante:

* Visual Paradigm;
* migraciones;
* ORM;
* herramientas SQL;
* generación de DDL;
* y mecanismos equivalentes.

Cuando el nombre sea estrictamente interno al sistema gestor o venga impuesto por una herramienta o tecnología externa, podrá conservarse conforme a las reglas de excepciones establecidas por esta norma.

### 20.12. Longitud

Cuando un nombre exceda el límite permitido por el sistema gestor deberá abreviarse manteniendo prioritariamente:

1. prefijo;
2. tabla;
3. concepto principal;
4. diferenciador necesario.

Las abreviaturas deberán ser:

* consistentes;
* reconocibles;
* documentadas cuando sean recurrentes;
* y utilizadas siempre de la misma forma.

### 20.13. Unicidad del nombre

Aunque determinados sistemas gestores permitan reutilizar nombres de constraints en diferentes tablas, el proyecto utilizará nombres que identifiquen por sí mismos su contexto.

Se preferirá, por ejemplo:

`fk_tipos_tipo_padre`

frente a:

`fk_tipo_padre`

porque el primer nombre permite reconocer también la tabla de origen.

### 20.14. Renombrado

Cuando se modifique el nombre de:

* una tabla;
* una columna;
* una relación;
* una regla de integridad;
* o cualquier concepto utilizado para construir el nombre de un constraint;

deberán revisarse los nombres de los constraints relacionados.

Mientras el elemento no disponga de dependencias técnicas consolidadas, la inconsistencia deberá corregirse directamente.

Cuando el elemento ya sea utilizado por implementaciones, migraciones, integraciones u otros elementos asociados, el renombrado deberá realizarse mediante el mecanismo de evolución o migración correspondiente.

No deberán conservarse denominaciones obsoletas únicamente por compatibilidad con artefactos que todavía no constituyan una dependencia real.

## 21. Vistas

Cuando el diseño de datos determine que debe existir una vista, su nomenclatura seguirá las reglas establecidas en este apartado.

Una vista podrá representar una consulta persistente o reutilizable sobre una o varias estructuras de datos.

`NOM-003` no determina por sí misma cuándo debe crearse una vista ni qué lógica deberá contener.

La existencia de una vista deberá proceder de una necesidad de diseño suficientemente justificada.

### 21.1. Convención general

Las vistas controladas por el proyecto utilizarán:

**`snake_case`**

y, con carácter general, nombres en plural cuando representen conjuntos de filas.

Ejemplos sintácticos:

* `personas_activas`
* `tipos_vigentes`
* `registros_recientes`

Estos ejemplos ilustran únicamente la convención nominal.

### 21.2. Prefijos

No se utilizará un prefijo obligatorio como:

* `vw_`;
* `view_`;
* `v_`;

únicamente para identificar una vista.

Cuando una necesidad técnica o un sistema externo requiera una diferenciación nominal adicional podrá establecerse una excepción o convención especializada suficientemente justificada.

### 21.3. Nombres basados en resultado

El nombre deberá describir preferentemente el conjunto de datos que devuelve.

Por ejemplo:

`personas_activas`

será preferible a:

`vista_personas_activas`

cuando no exista ambigüedad.

### 21.4. Vistas técnicas

Cuando una vista exista por motivos de:

* compatibilidad con un sistema externo;
* migración;
* integración;
* seguridad;
* o adaptación de estructuras;

su nombre deberá expresar suficientemente su finalidad.

No deberán utilizarse nombres genéricos como:

* `vista1`
* `datos_auxiliares`
* `temporal`

### 21.5. Vistas materializadas

Cuando el modelo físico utilice vistas materializadas y el proyecto controle sus nombres, se aplicará inicialmente la misma convención nominal general de las vistas:

**`snake_case`**

No se establece un prefijo específico únicamente para indicar que la vista es materializada.

Si resulta necesario distinguir nominalmente vistas ordinarias y materializadas debido a una restricción técnica real, deberá documentarse la convención especializada correspondiente.

### 21.6. Vistas y lógica de dominio

Una vista no deberá convertirse en el mecanismo principal para implementar lógica funcional compleja.

Podrá facilitar consultas y agregaciones, pero las reglas del dominio deberán continuar manteniéndose en el nivel adecuado.

---

## 22. Procedimientos y funciones

Cuando el diseño físico determine que deben existir procedimientos o funciones almacenadas, su nomenclatura seguirá las reglas establecidas en este apartado.

`NOM-003` no determina por sí misma qué lógica debe implementarse dentro del sistema gestor.

La decisión de utilizar estos mecanismos deberá proceder de la arquitectura y del diseño técnico correspondiente.

### 22.1. Procedimientos

Los procedimientos almacenados controlados por el proyecto utilizarán:

**`snake_case`**

y comenzarán preferentemente por un verbo.

Ejemplos sintácticos:

* `generar_resumen`
* `recalcular_estadisticas`
* `preparar_exportacion`

El nombre deberá expresar la acción realizada.

### 22.2. Funciones

Las funciones utilizarán igualmente:

**`snake_case`**

y deberán describir el valor calculado o devuelto.

Ejemplos:

* `calcular_importe_total`
* `obtener_anio_academico`
* `validar_codigo`

### 22.3. Prefijos

No se utilizarán de forma general prefijos como:

* `sp_`;
* `proc_`;
* `fn_`;

únicamente para indicar el tipo de objeto.

El sistema gestor ya permite distinguir procedimientos y funciones.

Cuando una restricción técnica o externa requiera otra convención deberá documentarse expresamente.

### 22.4. Parámetros

Los parámetros utilizarán:

**`snake_case`**

cuando formen parte de objetos de base de datos.

Ejemplos:

* `usuario_id`
* `fecha_desde`
* `fecha_hasta`
* `tipo_id`

No se utilizarán prefijos como:

* `p_`
* `param_`

salvo que una tecnología o estándar externo lo exija.

### 22.5. Lógica funcional

La existencia de procedimientos o funciones almacenadas no deberá utilizarse para trasladar automáticamente al sistema gestor responsabilidades pertenecientes al dominio, servicios u otras capas.

La distribución de responsabilidades deberá establecerse en la arquitectura correspondiente.

`NOM-003` gobierna la nomenclatura de estos objetos cuando existan.

---

## 23. Triggers

Los triggers deberán utilizarse con especial prudencia porque introducen comportamiento automático dentro de la base de datos que puede no ser visible desde la capa de aplicación.

Su existencia deberá responder a una necesidad suficientemente justificada.

### 23.1. Convención general

Los triggers controlados por el proyecto utilizarán:

**`snake_case`**

y su nombre deberá identificar:

* tabla;
* evento;
* y, cuando resulte útil, momento de ejecución.

### 23.2. Forma general

La forma recomendada será:

`trg_<tabla>_<evento>`

o, cuando sea necesario:

`trg_<tabla>_<momento>_<evento>`

Ejemplos:

* `trg_personas_before_update`
* `trg_actas_after_delete`

### 23.3. Prefijo `trg`

Se utilizará:

`trg`

como prefijo específico para triggers.

Esta convención permite diferenciarlos claramente de:

* constraints;
* índices;
* tablas;
* procedimientos;
* y funciones.

### 23.4. Evento

El evento podrá expresarse mediante:

* `insert`
* `update`
* `delete`

cuando corresponda.

### 23.5. Momento

Cuando el mismo evento disponga de triggers distintos según el momento de ejecución, podrá añadirse:

* `before`
* `after`

Ejemplos:

* `trg_personas_before_update`
* `trg_actas_after_delete`

### 23.6. Uso limitado

La utilización de triggers deberá proceder del diseño técnico correspondiente.

No deberán utilizarse para ocultar reglas cuya responsabilidad pertenezca a:

* dominio;
* servicios;
* procesos;
* o cualquier otra fuente funcional.

`NOM-003` establece su nomenclatura cuando existan, pero no prescribe su utilización.

### 23.7. Triggers y auditoría

La existencia de un mecanismo de auditoría no implica que este deba implementarse mediante triggers.

Cuando la arquitectura de auditoría utilice triggers, estos deberán seguir las convenciones nominales establecidas en este apartado.

La elección entre trigger, servicio, ORM, observer u otro mecanismo deberá documentarse fuera de `NOM-003`.

---

## 24. Secuencias y mecanismos de generación

Los mecanismos utilizados para generar identificadores deberán diferenciarse de la nomenclatura de las claves.

La existencia de una columna:

`id`

no determina por sí sola cómo se genera su valor.

### 24.1. Autoincremento

Cuando el sistema gestor utilice autoincremento, no será necesario incorporar dicha característica al nombre de la columna.

Se utilizará:

`id`

y no:

* `id_auto`
* `autoincrement_id`
* `id_sequence`

### 24.2. Secuencias

Cuando un sistema gestor utilice secuencias explícitas y el proyecto controle su nombre, se utilizará:

`seq_<tabla>_<concepto>`

Ejemplos:

* `seq_personas_id`
* `seq_actas_id`
* `seq_tipos_id`

No obstante, esta convención solo se aplicará si el motor utilizado requiere realmente secuencias explícitas.

### 24.3. UUID

Cuando una entidad necesite UUID, la columna deberá utilizar un nombre que exprese su responsabilidad.

Podrá utilizarse:

`uuid`

cuando constituya un identificador adicional claramente definido.

No deberá sustituirse automáticamente:

`id`

por:

`uuid`

sin analizar:

* persistencia;
* sincronización;
* índices;
* tamaño;
* relaciones;
* y compatibilidad con las herramientas y tecnologías utilizadas.

### 24.4. ULID y otros mecanismos

La misma regla se aplicará a:

* ULID;
* identificadores distribuidos;
* secuencias propias;
* o cualquier otro mecanismo.

La tecnología de generación no deberá incorporarse al nombre salvo que el concepto deba diferenciarse explícitamente.

### 24.5. Identificadores distribuidos y sincronización

Los mecanismos de sincronización podrán requerir identificadores capaces de generarse de forma distribuida o sin conexión.

La necesidad y estrategia correspondiente deberán definirse en la arquitectura de sincronización.

`NOM-003` no establece que las tablas deban utilizar UUID, ULID u otro mecanismo distribuido por el mero hecho de poder participar en sincronización.

Cuando dicho identificador exista, su nomenclatura deberá seguir las reglas generales de columnas establecidas por esta norma.

---

## 25. Tablas y elementos técnicos

El sistema podrá necesitar tablas u objetos cuya finalidad no represente directamente conceptos del dominio.

Estos elementos deberán distinguirse de las estructuras funcionales sin introducir prefijos genéricos innecesarios.

### 25.1. Elementos del framework

Los frameworks y herramientas utilizados podrán necesitar tablas técnicas como:

* sesiones;
* colas;
* trabajos fallidos;
* tokens;
* caché;
* migraciones;
* u otros elementos internos.

Cuando el nombre venga establecido por el framework y modificarlo no aporte valor, podrá conservarse.

Estas tablas deberán considerarse infraestructura técnica y no convenciones de dominio.

### 25.2. Elementos del motor

El sistema gestor podrá crear estructuras internas cuyo nombre no esté bajo control del proyecto.

Estos elementos quedan fuera de la nomenclatura funcional de `NOM-003`.

### 25.3. Elementos internos del proyecto

Cuando el proyecto cree una tabla técnica propia deberá utilizar:

* `snake_case`;
* plural cuando represente registros;
* y un nombre suficientemente descriptivo.

Ejemplos sintácticos:

* `procesos_importacion`
* `registros_tecnicos`
* `tareas_internas`

No se utilizará automáticamente:

* `sys_`
* `tmp_`
* `aux_`

salvo que exista una convención específica justificada para el tipo de estructura correspondiente.

### 25.4. Tablas temporales

Las tablas temporales controladas explícitamente por el proyecto podrán utilizar un prefijo:

`tmp_`

cuando su naturaleza efímera deba identificarse claramente.

Ejemplos:

* `tmp_importaciones`
* `tmp_calculos`

Esta convención se utilizará únicamente para tablas realmente temporales y no para tablas permanentes que todavía estén en fase de diseño.

### 25.5. Tablas de staging

Cuando exista una zona de carga o staging para:

* importación;
* migración;
* integración;
* o transformación;

podrá utilizarse el prefijo:

`stg_`

Ejemplos:

* `stg_personas`
* `stg_documentos`

Estos elementos deberán mantenerse claramente separados de las tablas funcionales finales.

### 25.6. Tablas históricas

No se utilizarán automáticamente sufijos como:

* `_old`
* `_bak`
* `_backup`

para conservar versiones anteriores dentro del esquema principal.

El histórico funcional deberá disponer de un diseño explícito.

Los backups pertenecen a la estrategia de operación y no al modelo relacional ordinario.

### 25.7. Tablas de auditoría

Cuando el diseño de auditoría determine que debe existir una estructura persistente centralizada, su tabla deberá utilizar un nombre que represente el concepto correspondiente.

Por ejemplo:

`auditorias`

podrá resultar adecuado si la estructura adoptada representa registros de auditoría como concepto propio.

No deberá crearse automáticamente una tabla específica por cada tabla funcional mediante formas como:

* `personas_audit`;
* `actas_audit`;
* `<tabla>_audit`;

salvo que la arquitectura de auditoría adopte expresamente dicho mecanismo.

`NOM-003` determina la nomenclatura una vez elegida la estrategia de auditoría, pero no establece por sí misma que esta deba ser centralizada, polimórfica o distribuida.

---

## 26. Particionamiento

Cuando el diseño físico determine que una o varias tablas deben utilizar particionamiento del sistema gestor, los objetos resultantes deberán seguir las convenciones nominales establecidas en este apartado.

`NOM-003` no determina:

* qué tablas deben particionarse;
* qué criterio debe utilizarse;
* cuándo debe comenzar a utilizarse particionamiento;
* qué datos deben conservarse en cada partición;
* cómo deben archivarse periodos históricos;
* ni qué subconjuntos de datos deben sincronizarse con dispositivos.

Estas decisiones deberán establecerse mediante la arquitectura y el diseño de datos correspondientes.

Deberán mantenerse diferenciados:

* particionamiento lógico de la información;
* particionamiento físico del sistema gestor;
* archivado;
* y selección de subconjuntos de datos para sincronización.

La utilización de un mismo criterio temporal en varios de estos mecanismos no implica que constituyan la misma solución.

### 26.1. Nomenclatura de particiones

Cuando el sistema gestor permita o requiera nombrar explícitamente las particiones y estas se encuentren bajo control del proyecto, se utilizará un nombre breve y suficientemente descriptivo.

Para particiones anuales podrá utilizarse:

`p_<anio>`

Por ejemplo:

* `p_2025`
* `p_2026`
* `p_2027`

La utilización de este patrón no implica que el año sea el criterio general de particionamiento de todas las tablas.

### 26.2. Particiones especiales

Cuando exista una necesidad real de disponer de particiones adicionales fuera de la serie ordinaria podrán utilizarse nombres descriptivos como:

* `p_anteriores`;
* `p_futuras`;

siempre que su significado sea inequívoco dentro del diseño físico correspondiente.

No deberán crearse nombres especiales anticipadamente.

### 26.3. Subperiodos

Cuando el diseño requiera particiones inferiores al año deberá establecerse una convención consistente con el periodo representado.

Podrán resultar posibles formas como:

* `p_2026_01`;
* `p_2026_q1`;

pero ninguna de ellas se considerará convención general del proyecto hasta que exista una necesidad real y se adopte formalmente.

### 26.4. Identidad e integridad

El particionamiento físico no deberá modificar arbitrariamente la identidad lógica de los registros.

La estrategia adoptada deberá mantener correctamente las reglas aplicables a:

* claves primarias;
* claves foráneas;
* restricciones únicas;
* índices;
* relaciones polimórficas;
* y demás mecanismos de integridad.

Las limitaciones concretas del sistema gestor deberán resolverse en el diseño físico.

### 26.5. Particionamiento y `Fecha`

La tabla:

`fechas`

no deberá adoptar automáticamente como clave de particionamiento:

`fecha`

únicamente por almacenar valores temporales.

Al tratarse de una estructura polimórfica, el criterio de particionamiento, si alguna vez resulta necesario, deberá establecerse mediante el diseño de datos atendiendo a sus patrones reales de volumen, consulta e integridad.

`NOM-003` no establece un criterio específico de particionamiento para `fechas`.

### 26.6. Particionamiento y sincronización

El particionamiento físico y la selección de datos para sincronización son mecanismos diferentes.

Una estrategia de sincronización podrá utilizar filtros temporales o funcionales sin que las tablas centrales estén físicamente particionadas.

Por tanto:

**partición física ≠ subconjunto de sincronización**

La arquitectura de sincronización deberá documentarse fuera de `NOM-003`.

## 27. Correspondencia con UML

La correspondencia entre UML y base de datos deberá mantener trazabilidad suficiente sin imponer equivalencias automáticas entre ambos modelos.

`NOM-002` gobierna la nomenclatura y semántica de los elementos UML.

`NOM-003` gobierna la nomenclatura y estructura de los elementos relacionales y físicos.

### 27.1. Clase y tabla

Una clase UML podrá corresponder a una tabla cuando represente una entidad persistente.

La transformación nominal seguirá normalmente:

**`PascalCase` singular → `snake_case` plural**

Ejemplos:

| Clase UML       | Tabla             |
|-----------------|-------------------|
| `Persona`       | `personas`        |
| `Alumno`        | `alumnos`         |
| `Instructor`    | `instructores`    |
| `Empresa`       | `empresas`        |
| `Tipo`          | `tipos`           |
| `Fecha`         | `fechas`          |

La correspondencia no deberá considerarse automática.

Una clase podrá:

* no persistirse;
* compartir persistencia;
* representar comportamiento;
* requerir varias estructuras físicas;
* o utilizar una estrategia de persistencia diferente.

### 27.2. Atributo y columna

Cuando un atributo UML se persista directamente podrá mantener una correspondencia reconocible con una columna.

Ejemplo:

Atributo UML:

`numero_documento`

Columna:

`numero_documento`

La coincidencia de `snake_case` facilita la trazabilidad, pero no implica que todos los atributos UML deban convertirse en columnas.

### 27.3. Fechas funcionales

Las fechas funcionales cuya persistencia corresponda a la estructura polimórfica `Fecha` se almacenarán mediante la tabla:

`fechas`

utilizando los elementos definidos por el diseño, entre ellos:

* `entidad_type`;
* `entidad_id`;
* `tipo_fecha_id`;
* `fecha`.

No deberán duplicarse automáticamente mediante columnas como:

* `fecha_nacimiento`;
* `fecha_examen`;
* `fecha_fin`;

en las tablas relacionadas cuando el concepto temporal corresponda a `Fecha`.

La fuente responsable deberá determinar qué fechas funcionales utilizan esta estructura.

### 27.4. Campos técnicos sin atributo de dominio equivalente

Los campos:

* `created_at`;
* `updated_at`;
* `deleted_at`;

podrán existir físicamente sin necesidad de representar atributos conceptuales de dominio.

Son campos técnicos internos.

El campo:

`activo`

sí podrá representar además una propiedad funcional común cuando resulte relevante en el modelo.

### 27.5. Asociación y FK

Una asociación UML podrá transformarse mediante una FK cuando el diseño relacional determine que existe:

* un destino único;
* una relación físicamente representable;
* y una necesidad real de persistencia.

Por ejemplo, si una relación entre:

`Acta`

y:

`Empresa`

se representa físicamente mediante una FK, podrán existir:

Columna:

`empresa_id`

Constraint:

`fk_actas_empresa`

La asociación UML no determina por sí sola esta transformación.

### 27.6. Rol de asociación y nombre de FK

Cuando el rol UML aporte significado deberá utilizarse como base para la columna FK.

Por ejemplo, si una clase mantiene dos relaciones hacia `autor` con publicacion:

* creador;
* revisor;

podrán generarse:

* `creador_id`;
* `revisor_id`.

Esto mantiene correspondencia entre semántica UML y representación física.

### 27.7. Multiplicidad y nulabilidad

La multiplicidad UML podrá influir en:

* nulabilidad;
* existencia de FK;
* unicidad;
* o tabla asociativa.

Ejemplo:

`0..1`

podrá corresponder a una FK nullable.

`1`

podrá corresponder a una FK `NOT NULL`.

Sin embargo, deberán considerarse también:

* ciclo de vida;
* estados transitorios;
* y reglas de proceso.

### 27.8. Asociación muchos a muchos

Una asociación UML muchos a muchos podrá producir una tabla asociativa cuando así lo determine el diseño de datos.

Por ejemplo:

`EntidadA ↔ EntidadB`

Si la relación es puramente asociativa y no dispone de un concepto funcional propio, la tabla asociativa podrá derivarse de los nombres físicos de ambas tablas conforme a las reglas de esta norma.

Si la relación dispone de un concepto funcional propio, deberá preferirse el nombre canónico de dicho concepto.

La existencia de una asociación muchos a muchos en UML no determina por sí sola:

* la creación de una tabla asociativa concreta;
* la existencia de una PK técnica;
* la utilización de una PK compuesta;
* la incorporación de atributos adicionales;
* ni las reglas físicas de integridad correspondientes.

Estas decisiones deberán proceder del diseño de datos.

### 27.9. Clase de asociación y tabla

Una clase de asociación UML con identidad, atributos o significado propios podrá corresponder a una tabla persistente ordinaria.

Cuando exista correspondencia directa, el nombre de la tabla deberá derivarse del término canónico del concepto y seguir las reglas generales de tablas.

La existencia de una clase de asociación UML no implica automáticamente la creación de una tabla asociativa puramente técnica.

### 27.10. Generalización

Las jerarquías UML deberán transformarse según una estrategia explícita de persistencia.

La nomenclatura resultante deberá seguir las reglas de `NOM-003`.

No se establecerá una estrategia única de herencia desde esta norma.

### 27.11. Composición y FK

Una composición UML podrá influir en:

* nulabilidad;
* obligatoriedad;
* reglas de eliminación;
* y ciclo de vida.

Sin embargo, no implica automáticamente:

`ON DELETE CASCADE`

La regla física deberá definirse expresamente.

### 27.12. Enumeraciones

Una enumeración UML cerrada podrá corresponder físicamente a:

* `CHECK`;
* `ENUM`;
* código;
* u otra representación adecuada.

No deberá transformarse automáticamente en tabla.

Del mismo modo, un conjunto extensible o administrable no deberá transformarse en una representación física cerrada cuando el modelo exija evolución dinámica de sus valores.

### 27.13. Clase `Tipo`

La clase:

`Tipo`

y su tabla:

`tipos`

representan la estructura jerárquica general de clasificación utilizada por el proyecto.

Las referencias hacia:

`tipos`

deberán utilizar nombres que expresen el rol funcional de la clasificación.

Ejemplos:

* `tipo_fecha_id`;
* `estado_id`;
* `tipo_documento_id`.

La existencia de estos roles no implica la existencia de clases o tablas independientes como:

* `TipoFecha`;
* `TipoDocumento`;
* `tipos_fecha`;
* `tipos_documento`.

La validez de cada clasificación y su ubicación dentro de la jerarquía de `Tipo` deberán proceder del dominio y del diseño de datos.

### 27.14. Polimorfismo

Las relaciones polimórficas UML deberán traducirse físicamente mediante el mecanismo establecido:

`<concepto>_type`

`<concepto>_id`

cuando esa sea la estrategia seleccionada.

No deberán representarse mediante FK ficticias.

### 27.15. Trazabilidad

Cuando la transformación no sea evidente deberá mantenerse documentación suficiente para relacionar:

* clase;
* tabla;
* atributo;
* columna;
* asociación;
* FK;
* clase de asociación;
* tabla asociativa;
* estereotipo;
* y elemento técnico derivado.

---

## 28. Correspondencia con frameworks y ORM

La base de datos deberá conservar una estructura coherente aunque sea utilizada desde distintos lenguajes, frameworks o herramientas.

Las convenciones automáticas de un ORM podrán aprovecharse cuando coincidan con `NOM-003`.

Cuando no coincidan deberá configurarse explícitamente la correspondencia.

### 28.1. Laravel y Eloquent

Cuando Laravel y Eloquent utilicen la base de datos como capa de persistencia, se procurará aprovechar las convenciones compatibles con `NOM-003` sin convertir las reglas del framework en fuente del diseño de datos.

Cuando exista una diferencia, deberá configurarse expresamente la correspondencia desde la implementación.

### 28.2. Tablas plurales

La utilización de tablas en plural favorecerá la correspondencia natural con modelos Eloquent.

Ejemplo:

Clase o modelo correspondiente:

`Persona`

Tabla:

`personas`

Esta coincidencia se considera favorable, pero la regla de plural pertenece a `NOM-003` y no se adopta únicamente por Laravel.

### 28.3. Clave primaria

La utilización de:

`id`

como PK técnica simple también facilita las convenciones habituales de ORM.

Cuando una tabla utilice otra estrategia deberá configurarse explícitamente.

### 28.4. Foreign keys

El patrón:

`<concepto>_id`

mantiene una correspondencia previsible con relaciones ORM.

Ejemplos:

* `empresa_id`;
* `alumno_id`;
* `acta_id`.

Cuando el rol sea diferente del nombre de la clase deberá configurarse la relación según corresponda.

### 28.5. Timestamps

Los campos:

* `created_at`;
* `updated_at`;

se mantienen deliberadamente por su utilidad técnica y compatibilidad con Laravel.

No deberán traducirse a:

* `fecha_creacion`;
* `fecha_actualizacion`.

### 28.6. SoftDeletes

El campo:

`deleted_at`

se adopta como estándar técnico para permitir borrado lógico y facilitar su futura correspondencia con mecanismos de SoftDeletes.

La utilización del framework no altera la diferencia conceptual entre:

* `activo`;
* y `deleted_at`.

### 28.7. Campo `activo`

Laravel no determinará automáticamente el comportamiento de:

`activo`

El campo representa una regla propia del proyecto.

Los modelos y consultas deberán respetar su semántica cuando corresponda.

### 28.8. Relaciones polimórficas

Las relaciones polimórficas podrán corresponder posteriormente a mecanismos ORM específicos.

Sin embargo, los valores almacenados en:

`<concepto>_type`

deberán mantenerse estables y controlados.

No deberán depender innecesariamente del nombre completo de una clase PHP.

### 28.9. Mapeo ORM de referencias polimórficas

Cuando un ORM necesite relacionar los valores estables almacenados en:

`<concepto>_type`

con clases de implementación, deberá utilizarse un mecanismo explícito de mapeo cuando resulte necesario.

Por ejemplo, podrá mantenerse un alias estable como:

`empresa`

en lugar de almacenar directamente:

`App\Models\Empresa`

si esa es la estrategia adoptada por el diseño.

La correspondencia concreta deberá documentarse en el diseño de persistencia o implementación correspondiente.

Los nombres de clases de implementación no deberán convertirse accidentalmente en valores permanentes de la base de datos.

### 28.10. Tablas asociativas

Las convenciones automáticas de Laravel para tablas intermedias no prevalecerán sobre `NOM-003`.

Si el framework espera otro nombre, deberá configurarse expresamente.

Ejemplo:

`autores_publicaciones`

podrá mantenerse aunque el framework sugiera otra combinación o orden.

### 28.11. Pivot simple y entidad asociativa

La decisión entre una tabla pivot puramente técnica y una entidad asociativa deberá proceder del modelo y del diseño de datos.

La presencia de:

* identidad propia;
* atributos funcionales;
* estado;
* fechas;
* reglas;
* comportamiento;
* o ciclo de vida independiente;

podrá indicar que la relación representa un concepto persistente propio.

Los campos técnicos comunes por sí solos no deberán utilizarse como único criterio para convertir una tabla asociativa en entidad de dominio.

El ORM deberá adaptarse posteriormente a la estructura adoptada.

### 28.12. Java y ORM

Las implementaciones Java podrán utilizar tecnologías ORM que requieran:

* anotaciones;
* entidades;
* columnas;
* relaciones;
* estrategias de herencia;
* o nombres explícitos.

Estas configuraciones deberán adaptarse al modelo físico definido por `NOM-003`.

No deberá renombrarse la base de datos únicamente para satisfacer convenciones predeterminadas de una implementación Java.

### 28.13. Persistencia local y otras bases de datos

Una base de datos local utilizada por una aplicación cliente no tendrá que reproducir necesariamente de forma íntegra el modelo físico central.

Cuando exista una representación local diferente deberá mantenerse trazabilidad suficiente entre ambos modelos.

Las convenciones específicas de persistencia local, sincronización, metadatos offline o almacenamiento auxiliar deberán documentarse en el diseño tecnológico correspondiente.

`NOM-003` no determina la arquitectura de la base de datos local.

### 28.14. Transformaciones automáticas

La generación automática desde:

* Visual Paradigm;
* ORM;
* migraciones;
* ingeniería inversa;

deberá revisarse antes de considerarse parte definitiva del modelo.

La automatización deberá respetar las convenciones definidas por esta norma.

### 28.15. Independencia del ORM

La base de datos deberá continuar siendo interpretable y utilizable mediante:

* SQL directo;
* DataGrip;
* MySQL Workbench;
* phpMyAdmin;
* herramientas de administración;
* scripts;
* o aplicaciones diferentes;

sin depender exclusivamente de metadatos del ORM.

---

## 29. Elementos externos y nomenclatura impuesta

Las estructuras de base de datos definidas por sistemas externos podrán utilizar nombres diferentes de las convenciones internas cuando exista una obligación de compatibilidad.

### 29.1. Bases de datos externas

Cuando el proyecto consulte una base de datos gestionada por otro sistema deberá conservarse su nomenclatura original.

No deberán renombrarse físicamente sus elementos únicamente para adaptarlos a `NOM-003`.

La capa de integración podrá realizar la transformación conceptual necesaria.

### 29.2. Tablas externas

Las tablas pertenecientes a:

* organismos;
* proveedores;
* paquetes;
* frameworks;
* aplicaciones heredadas;
* o sistemas externos;

podrán conservar sus nombres originales.

La excepción deberá mantenerse diferenciada de las tablas propias.

### 29.3. Campos impuestos

Cuando un formato o sistema externo exija nombres concretos de campos deberán conservarse en el contrato externo.

El modelo interno podrá utilizar otra nomenclatura.

Ejemplo:

Campo externo:

`FECHA_NAC`

Representación conceptual interna:

registro en `fechas` con el tipo correspondiente.

La capa de integración mantendrá la correspondencia.

### 29.4. Códigos externos

Los valores de códigos externos no deberán modificarse para adaptarse a:

* minúsculas;
* plural;
* `snake_case`;
* o cualquier otra regla interna.

La convención se aplicará al nombre de la columna que almacena el código, no necesariamente al valor.

### 29.5. Elementos del framework

Las tablas técnicas creadas por Laravel u otros frameworks podrán conservar los nombres previstos por estos cuando:

* sean estrictamente técnicas;
* no entren en conflicto con el modelo;
* y modificar su nombre no aporte valor suficiente.

### 29.6. Migraciones e importaciones desde otros sistemas

Durante una migración podrán existir temporalmente estructuras que conserven nomenclatura histórica.

Deberán distinguirse claramente de las estructuras destino.

Podrán utilizarse mecanismos de staging para realizar la transformación.

### 29.7. Compatibilidad histórica

No deberá conservarse indefinidamente una nomenclatura anterior dentro del modelo activo únicamente porque aparezca en documentación, bases de datos o implementaciones históricas.

Cuando no exista una dependencia real que obligue a conservarla deberá preferirse la nomenclatura vigente.

Cuando exista una dependencia efectiva, la transición deberá realizarse mediante el mecanismo de compatibilidad o migración correspondiente.

### 29.8. Documentación de correspondencias

Cuando un nombre externo difiera significativamente del interno deberá existir una correspondencia documentada.

La correspondencia podrá mantenerse mediante:

* documentación de interoperabilidad;
* tablas de mapeo;
* configuración técnica de integración;
* esquemas de importación;
* metadatos;
* o mecanismos equivalentes.

---

## 30. Tratamiento de excepciones

Las reglas de `NOM-003` se aplicarán a todos los elementos controlados por el proyecto salvo que exista una razón suficientemente justificada.

Las excepciones deberán ser explícitas y limitadas.

### 30.1. Excepciones justificadas

Podrán constituir excepciones:

* requisitos del sistema gestor;
* estándares;
* contratos externos;
* herramientas;
* frameworks;
* compatibilidad histórica;
* límites de longitud;
* restricciones técnicas;
* o necesidades de rendimiento.

### 30.2. Preferencia tecnológica

La simple preferencia de una herramienta no será suficiente para alterar una convención cuando pueda configurarse sin impacto significativo.

Por ejemplo, un nombre por defecto propuesto por un ORM no sustituirá automáticamente el nombre definido en `NOM-003`.

### 30.3. Limitaciones del motor

Cuando el sistema gestor imponga:

* longitud máxima;
* palabras reservadas;
* tipos de índice;
* sintaxis;
* o limitaciones de constraints;

deberá adaptarse la representación manteniendo el significado tanto como sea posible.

### 30.4. Nombres excesivamente largos

Cuando un nombre supere límites técnicos se utilizará una abreviación controlada.

No se eliminarán arbitrariamente fragmentos diferentes en cada caso.

Cuando aparezca un patrón recurrente deberá formalizarse.

### 30.5. Elementos generados

Un elemento generado automáticamente podrá mantener un nombre fuera de norma si:

* no está bajo control del proyecto;
* es estrictamente interno;
* y modificarlo puede afectar al funcionamiento.

Si puede configurarse y forma parte visible del modelo, deberá ajustarse.

### 30.6. Compatibilidad con estructuras en uso

Cuando una estructura de base de datos ya sea utilizada por implementaciones o entornos operativos, un cambio de nomenclatura deberá considerar su impacto sobre:

* migraciones;
* APIs;
* integraciones;
* vistas;
* scripts;
* copias de seguridad;
* sincronización;
* consultas;
* y aplicaciones existentes.

Mientras un elemento todavía no haya generado dependencias técnicas consolidadas se preferirá corregir directamente las inconsistencias de nomenclatura.

La existencia de dependencias no impedirá corregir una nomenclatura inadecuada, pero podrá requerir una estrategia explícita de migración o compatibilidad.

### 30.7. Excepciones temporales

Durante una revisión podrá existir provisionalmente una cuestión de nomenclatura todavía no resuelta.

La situación deberá quedar identificada mediante documentación, nota, tarea, metadato u otro mecanismo apropiado.

La representación provisional no deberá considerarse consolidada únicamente por haber permanecido durante un periodo prolongado.

Cuando la cuestión se resuelva deberá normalizarse el elemento o documentarse formalmente la excepción definitiva.

### 30.8. Excepciones recurrentes

Cuando una misma excepción se repita deberá revisarse la norma.

Podría indicar:

* una regla demasiado rígida;
* una nueva categoría de elemento;
* una necesidad tecnológica;
* o una convención incompleta.

### 30.9. ADR

No será obligatorio crear un ADR para cada excepción.

Deberá valorarse cuando exista:

* impacto arquitectónico;
* controversia;
* alternativas significativas;
* coste de reversión;
* o necesidad de conservar el razonamiento.

---

## 31. Aplicación en Visual Paradigm

Visual Paradigm es la herramienta adoptada por el proyecto para representar y mantener los modelos de datos correspondientes mientras esta decisión permanezca vigente.

La herramienta deberá reflejar las convenciones establecidas por `NOM-003` sin convertirse en la fuente de dichas convenciones.

Deberán distinguirse:

* modelo lógico;
* modelo físico;
* representación gráfica;
* propiedades específicas de la herramienta;
* y estructuras generadas automáticamente.

Visual Paradigm deberá representar el diseño de datos aprobado y no decidirlo mediante sus valores predeterminados.

### 31.1. Modelo lógico

El modelo lógico deberá representar:

* entidades;
* atributos;
* relaciones;
* claves;
* cardinalidades;
* y reglas;

con independencia suficiente respecto de la implementación física.

Los nombres deberán seguir las convenciones aplicables al nivel representado.

`NOM-003` no determina mediante este apartado qué entidades, relaciones o reglas deben existir en el modelo lógico.

Su contenido deberá proceder del diseño de datos correspondiente.

### 31.2. Modelo físico

Cuando se cree el modelo físico se utilizarán los nombres definitivos de:

* tablas;
* columnas;
* PK;
* FK;
* UK;
* `CHECK`;
* índices;
* y demás objetos.

La representación deberá coincidir con `NOM-003`.

### 31.3. Tablas

Las tablas físicas deberán utilizar:

* `snake_case`;
* plural.

Ejemplos:

* `personas`;
* `empresas`;
* `tipos`;
* `fechas`.

### 31.4. Columnas

Las columnas deberán introducirse mediante sus propiedades reales.

No deberá escribirse información de tipo, nulabilidad o clave dentro del propio nombre.

Ejemplo:

Nombre:

`empresa_id`

y propiedades independientes para:

* tipo;
* `NOT NULL`;
* FK;
* índice;
* valor por defecto.

### 31.5. Campos técnicos comunes

Las tablas sujetas a la estructura técnica común definida en el apartado 16 deberán representar como columnas reales:

* `activo`;
* `created_at`;
* `updated_at`;
* `deleted_at`.

Cuando exista una excepción documentada conforme a `16.11`, el modelo físico deberá reflejarla expresamente y no añadir campos únicamente para satisfacer una plantilla de Visual Paradigm.

### 31.6. Claves primarias

Las PK deberán recibir nombre explícito:

`pk_<tabla>`

Ejemplo:

`pk_personas`

No deberá dejarse un nombre automático definitivo si puede configurarse.

### 31.7. Claves foráneas

Las FK convencionales deberán representarse mediante relaciones físicas reales y recibir nombres:

`fk_<tabla>_<concepto>`

Ejemplos:

* `fk_actas_empresa`;
* `fk_tipos_tipo_padre`;
* `fk_fechas_tipo_fecha`.

### 31.8. Relaciones polimórficas

En tablas polimórficas deberán crearse como columnas normales:

`<concepto>_type`

`<concepto>_id`

No deberán marcarse como FK hacia una tabla arbitraria.

### 31.9. Índices polimórficos

Deberá crearse el índice correspondiente mediante:

`idxp_<tabla>_<concepto>`

Ejemplo:

`idxp_fechas_entidad`

sobre el par correspondiente.

### 31.10. Tabla `fechas`

La tabla:

`fechas`

deberá reflejar la estructura persistente definida para `Fecha` en el diseño de datos y en los apartados correspondientes de esta norma.

Como elementos actualmente consolidados deberá representar:

* identidad;
* par polimórfico;
* `tipo_fecha_id`;
* valor temporal funcional;
* `activo`;
* timestamps;
* borrado lógico.

La FK:

`tipo_fecha_id`

sí podrá representarse como FK convencional hacia:

`tipos`

porque dispone de una tabla destino única.

El par:

`entidad_type`

`entidad_id`

no deberá representarse como FK convencional.

Otros campos propios de `Fecha` se incorporarán cuando hayan sido determinados por las fuentes responsables del dominio y del diseño de datos.

### 31.11. Otras estructuras polimórficas

Cuando otra tabla utilice una relación polimórfica aprobada por el diseño, Visual Paradigm deberá aplicar las mismas reglas establecidas para:

`Fecha`

en lo relativo a:

* columnas `<concepto>_type`;
* columnas `<concepto>_id`;
* ausencia de FK ficticias;
* índices `idxp`;
* y documentación de los posibles destinos.

Las FK convencionales adicionales de dicha tabla se representarán de forma ordinaria cuando exista una tabla destino única.

### 31.12. Constraints

Los nombres de constraints deberán configurarse expresamente según:

* `pk`;
* `fk`;
* `uk`;
* `chk`.

No deberá aceptarse un nombre automático definitivo si el proyecto puede controlarlo.

### 31.13. Índices

Los índices deberán disponer de nombres:

`idx_<tabla>_<concepto>`

o:

`idxp_<tabla>_<concepto>`

según corresponda.

La herramienta deberá distinguir entre índices ordinarios e índices asociados a referencias polimórficas conforme a la finalidad real del índice y no únicamente por las columnas que lo componen.

### 31.14. Comentarios y documentación

Visual Paradigm podrá utilizar:

* notas;
* documentación;
* estereotipos;
* tagged values;
* u otros mecanismos de metadatos;

para registrar información auxiliar que no pueda representarse adecuadamente mediante los elementos físicos del modelo.

Podrán resultar especialmente útiles para:

* destinos permitidos de relaciones polimórficas;
* restricciones funcionales sobre ramas de `Tipo`;
* trazabilidad;
* referencias documentales;
* decisiones de diseño relevantes para interpretar una estructura;
* y cuestiones abiertas de modelado.

Estos mecanismos no deberán convertirse en la única fuente de información cuya responsabilidad corresponda a:

* documentos de dominio;
* reglas de negocio;
* diseño de datos;
* ADR;
* arquitectura;
* o cualquier otra fuente formal del proyecto.

Cuando una cuestión abierta se resuelva, la información provisional deberá actualizarse o eliminarse.

### 31.15. Relaciones conceptuales y físicas

Deberá evitarse forzar el modelo físico para que todas las relaciones conceptuales aparezcan como FK.

La ausencia de FK física en una relación polimórfica no significa que la relación no exista.

Del mismo modo, no deberá crearse una FK ficticia únicamente para hacer visible en el modelo físico una relación que el SGBD no puede garantizar mediante integridad referencial convencional.

Deberá documentarse adecuadamente.

### 31.16. Generación DDL

Antes de utilizar generación DDL desde Visual Paradigm deberá comprobarse:

* nombres;
* tipos;
* PK;
* FK;
* UK;
* `CHECK`;
* índices;
* valores por defecto;
* nulabilidad;
* campos técnicos;
* y compatibilidad con el motor seleccionado.

El DDL generado no deberá aceptarse sin revisión.

### 31.17. Ingeniería inversa

Cuando se utilice ingeniería inversa desde una base de datos hacia Visual Paradigm, los elementos obtenidos deberán revisarse antes de incorporarlos al modelo mantenido por el proyecto.

Deberá comprobarse especialmente que:

* no duplican elementos existentes;
* mantienen la nomenclatura establecida;
* representan correctamente las referencias polimórficas;
* distinguen columnas `_id` de FK reales;
* conservan los nombres de constraints e índices;
* y no sustituyen automáticamente el modelo de diseño vigente.

La ingeniería inversa representa la estructura física existente y no deberá considerarse por sí sola fuente del significado funcional del modelo.

### 31.18. Visual Paradigm y fuentes de diseño

Visual Paradigm constituye la herramienta de referencia para mantener los modelos lógico y físico de datos controlados por el proyecto mientras esta decisión permanezca vigente.

El modelo deberá representar las decisiones procedentes de las fuentes responsables correspondientes.

Deberá distinguirse entre:

* significado funcional del dominio;
* reglas de negocio;
* relaciones y cardinalidades conceptuales;
* diseño lógico de datos;
* diseño físico;
* nomenclatura;
* y estructuras de implementación.

Visual Paradigm no deberá convertirse por sí mismo en la fuente funcional de una decisión únicamente porque esta haya sido representada dentro del modelo.

Cuando exista discrepancia entre el modelo y una fuente documental responsable deberá revisarse la inconsistencia atendiendo a la distribución de responsabilidades establecida por `ARQ-000`.

La generación de migraciones, DDL u otros artefactos deberá realizarse únicamente a partir del nivel de modelo adecuado y suficientemente revisado para dicha finalidad.

## 32. Ejemplos de aplicación

Los siguientes ejemplos muestran la aplicación conjunta de las convenciones definidas en `NOM-003`.

Su finalidad es servir como referencia para:

* documentación;
* creación y revisión del modelo físico;
* trabajo en Visual Paradigm;
* migraciones;
* generación de DDL;
* y comprobación de coherencia.

Los ejemplos no determinan por sí solos que una tabla o estructura deba existir definitivamente en el modelo.

Cuando un ejemplo corresponda a un concepto vigente del proyecto deberá interpretarse junto con la documentación responsable de dicho concepto.

### 32.1. Tabla ordinaria

Clase UML:

`Empresa`

Tabla:

`empresas`

Convenciones aplicadas:

* transformación de `PascalCase` a `snake_case`;
* utilización de plural;
* ausencia de prefijos como `tbl_`.

Ejemplo de estructura:

| Columna      | Finalidad                    |
|--------------|------------------------------|
| `id`         | Identificador interno        |
| `nombre`     | Nombre de la empresa         |
| `activo`     | Estado funcional             |
| `created_at` | Creación técnica             |
| `updated_at` | Última actualización técnica |
| `deleted_at` | Borrado lógico               |

Primary key:

`pk_empresas`

La estructura mostrada representa la estructura técnica común aplicable a una tabla persistente ordinaria.

### 32.2. Tabla con varias palabras

Supóngase una clase persistente hipotética:

`RegistroAcademico`

Tabla:

`registros_academicos`

La transformación aplica:

**`PascalCase` singular → `snake_case` plural**

No se utilizarán:

* `registro_academico`;
* `registros_academico`;
* `RegistroAcademico`;
* `tbl_registros_academicos`.

La pluralización deberá respetar el significado del concepto y no aplicarse mecánicamente a todas las palabras.

### 32.3. Columna ordinaria

Concepto:

`Número de documento`

Columna:

`numero_documento`

No se utilizarán:

* `numeroDocumento`;
* `NúmeroDocumento`;
* `num_doc`;
* `numero_documento_varchar`.

El tipo SQL se definirá independientemente.

### 32.4. Estado funcional común

Las tablas sujetas a la estructura técnica común utilizarán:

`activo`

como campo booleano destinado a representar el estado funcional ordinario del registro.

Como regla general:

`activo = TRUE`

representará un registro funcionalmente activo.

`activo = FALSE`

representará un registro existente pero desactivado.

No deberá confundirse con el borrado lógico.

### 32.5. Campos técnicos comunes

Las tablas sujetas a la estructura técnica común utilizarán:

* `created_at`;
* `updated_at`;
* `deleted_at`.

Estos campos representan información técnica de persistencia y no forman parte de la gestión funcional de fechas mediante `Fecha`.

| Campo        | Significado                     |
|--------------|---------------------------------|
| `created_at` | Momento de creación técnica     |
| `updated_at` | Momento de última actualización |
| `deleted_at` | Momento de borrado lógico       |

Las excepciones deberán ajustarse a las reglas establecidas en el apartado 16.

### 32.6. Desactivación frente a eliminación

Registro activo:

`activo = TRUE`

`deleted_at = NULL`

Registro desactivado:

`activo = FALSE`

`deleted_at = NULL`

Registro eliminado lógicamente:

`deleted_at IS NOT NULL`

La desactivación y el borrado lógico representan situaciones diferentes.

### 32.7. Clave primaria

Tabla:

`personas`

Columna PK:

`id`

Constraint:

`pk_personas`

No se utilizará normalmente como PK propia:

`persona_id`

cuando:

`id`

resulta suficiente dentro de la tabla.

### 32.8. Clave foránea

Supóngase que el diseño establece una relación persistente:

`Acta` → `Empresa`

Tabla origen:

`actas`

Columna:

`empresa_id`

Constraint:

`fk_actas_empresa`

Índice ordinario, cuando corresponda:

`idx_actas_empresa_id`

Cada nombre representa un elemento diferente:

* `empresa_id` → columna;
* `fk_actas_empresa` → constraint de integridad;
* `idx_actas_empresa_id` → índice físico.

### 32.9. Varias FK hacia la misma tabla

Supóngase una tabla que referencia dos veces a:

`usuarios`

con funciones diferentes.

Columnas:

* `creador_id`;
* `revisor_id`.

Constraints:

* `fk_documentos_creador`;
* `fk_documentos_revisor`.

No deberán utilizarse:

* `usuario_1_id`;
* `usuario_2_id`;

si existen roles funcionales más precisos.

### 32.10. FK hacia `tipos`

Tabla:

`fechas`

Columna:

`tipo_fecha_id`

Constraint:

`fk_fechas_tipo_fecha`

El nombre:

`tipo_fecha_id`

expresa el papel desempeñado por el registro de `tipos`.

No se utilizará simplemente:

`tipo_id`

cuando la especificidad resulte necesaria para distinguirlo de otras posibles FK hacia `tipos`.

### 32.11. Restricción única

Tabla:

`tipos`

Columna o combinación funcional:

`codigo`

Constraint:

`uk_tipos_codigo`

La finalidad del prefijo:

`uk`

es indicar una regla de integridad de unicidad y no simplemente la existencia física de un índice.

Este ejemplo presupone que el diseño haya establecido realmente la unicidad de `codigo` dentro de `tipos`.

### 32.12. Restricción única compuesta

Supóngase una tabla:

`autores_publicaciones`

donde una misma asignación autor-publicacion no pueda repetirse.

Columnas:

* `autor_id`;
* `publicacion_id`.

Constraint:

`uk_autores_publicaciones_autor_publicacion`

La presencia de:

`activo`

o:

`deleted_at`

requiere que el diseño determine expresamente cómo debe interpretarse la unicidad frente a registros inactivos o eliminados lógicamente.

### 32.13. Check constraint

Supóngase una columna:

`numero_plazas`

que no pueda contener valores negativos.

Un posible nombre sería:

`chk_actas_numero_plazas`

El nombre describe la regla de manera breve.

No deberá reproducir literalmente toda la expresión SQL.

### 32.14. Índice ordinario

Tabla:

`personas`

Columnas:

* `primer_apellido`;
* `segundo_apellido`;
* `nombre`.

Índice posible:

`idx_personas_apellidos_nombre`

La definición física será la fuente exacta para conocer:

* columnas;
* orden;
* tipo;
* y demás características del índice.

### 32.15. Tabla `Fecha`

Clase UML:

`Fecha`

Tabla:

`fechas`

Estructura persistente básica actualmente consolidada:

| Columna         | Finalidad                            |
|-----------------|--------------------------------------|
| `id`            | Identificador interno                |
| `entidad_type`  | Tipo de entidad asociada             |
| `entidad_id`    | Identificador de la entidad asociada |
| `tipo_fecha_id` | Tipo funcional de fecha              |
| `fecha`         | Valor temporal funcional             |
| `activo`        | Estado funcional                     |
| `created_at`    | Creación técnica                     |
| `updated_at`    | Actualización técnica                |
| `deleted_at`    | Borrado lógico                       |

Primary key:

`pk_fechas`

FK convencional:

`fk_fechas_tipo_fecha`

Índice polimórfico:

`idxp_fechas_entidad`

La tabla podrá incorporar otros campos propios cuando el dominio y el diseño de datos determinen que resultan necesarios.

La aparición de campos adicionales en modelos o documentación históricos no determinará por sí sola su incorporación a la estructura persistente vigente.

### 32.16. Fecha funcional

Supóngase que una persona necesita disponer de una fecha funcional de determinado tipo.

No deberá añadirse automáticamente a:

`personas`

una columna como:

`fecha_nacimiento`

cuando dicha fecha funcional pertenezca a la estructura polimórfica `Fecha` definida por el modelo.

La representación será conceptualmente:

`Persona`

relacionada con:

`Fecha`

y físicamente el registro correspondiente se almacenará en:

`fechas`

mediante:

* `entidad_type`;
* `entidad_id`;
* `tipo_fecha_id`;
* `fecha`.

### 32.17. Varias fechas de una misma entidad

Una misma entidad podrá disponer de múltiples registros en:

`fechas`

cuando necesite representar distintos hitos temporales.

La diferenciación se realizará mediante:

`tipo_fecha_id`

y las demás reglas del modelo.

Esto permite añadir nuevos tipos de fecha sin modificar físicamente todas las tablas relacionadas.

### 32.18. Fecha técnica frente a fecha funcional

Para un registro de:

`personas`

podrán existir simultáneamente:

`created_at`

como fecha técnica de creación del registro,

y registros en:

`fechas`

que representen fechas funcionales de la persona.

Ambos mecanismos son independientes.

No deberá crearse un registro `Fecha` para representar:

`created_at`

`updated_at`

o:

`deleted_at`.

### 32.19. Ejemplo de otra relación polimórfica

Supóngase que la tabla:

`direcciones`

utiliza la estrategia polimórfica aprobada por el diseño.

Columnas:

* `entidad_type`;
* `entidad_id`.

Índice:

`idxp_direcciones_entidad`

No deberán existir automáticamente:

* `fk_direcciones_entidad_type`;
* `fk_direcciones_entidad_id`;

porque no existe una única tabla destino para la referencia.

### 32.20. Coherencia del par polimórfico

Para una relación polimórfica opcional podrán considerarse válidos:

**Con relación**

`entidad_type IS NOT NULL`

`entidad_id IS NOT NULL`

**Sin relación**

`entidad_type IS NULL`

`entidad_id IS NULL`

No deberá aceptarse ordinariamente:

`entidad_type IS NULL`

con:

`entidad_id IS NOT NULL`

ni la situación inversa.

Cuando proceda podrá utilizarse un constraint como:

`chk_fechas_entidad`

para garantizar esta coherencia local.

### 32.21. Índice polimórfico

Tabla:

`fechas`

Par:

* `entidad_type`;
* `entidad_id`.

Índice:

`idxp_fechas_entidad`

El prefijo:

`idxp`

diferencia este índice de un índice ordinario:

`idx`

No representa una FK ni implica unicidad.

### 32.22. Tabla asociativa simple

Relación:

`entidades_a_entidades_b`

Si la relación no dispusiera de un concepto funcional adicional, una tabla coherente con la convención de plural sería:

`autores_publicaciones`

Columnas principales:

* `autor_id`;
* `publicacion_id`.

Constraints posibles:

* `fk_autores_publicaciones_autor`;
* `fk_autores_publicaciones_publicacion`;
* `uk_autores_publicaciones_autor_publicacion`.

### 32.23. Entidad asociativa

Cuando una relación posea:

* identidad;
* estado;
* comportamiento;
* atributos;
* fechas funcionales;
* reglas propias;
* o significado independiente;

el diseño podrá determinar que representa una entidad persistente propia.

En ese caso deberá utilizarse preferentemente el término canónico del concepto.

Por ejemplo, si una relación dispone del término canónico:

`Asignacion`

su tabla podrá denominarse:

`asignaciones`

cuando exista correspondencia directa.

Los campos funcionales y técnicos deberán proceder del diseño de dicha entidad.

La existencia de campos técnicos comunes no deberá ser por sí sola el criterio que determine que una relación constituye una entidad funcional.

### 32.24. Tabla asociativa persistente con estado

Si una relación como autor-publicacion es considerada una entidad persistente propia porque necesita:

* activación;
* borrado lógico;
* auditoría;
* vigencia;
* u otra información;

deberá modelarse atendiendo a dicho concepto.

La decisión sobre su nombre definitivo deberá respetar la regla vigente de tablas en plural y el significado funcional de la relación.

No deberá conservarse automáticamente un nombre histórico en singular únicamente porque aparezca en documentación anterior.

### 32.25. Tabla `tipos`

Clase:

`Tipo`

Tabla:

`tipos`

La tabla representa la estructura jerárquica general de clasificación del proyecto.

Entre sus elementos podrán encontrarse, conforme al diseño vigente:

* `id`;
* referencia autorreferenciada mediante `tipo_padre_id`;
* campos propios de la clasificación;
* `activo`;
* `created_at`;
* `updated_at`;
* `deleted_at`.

La FK autorreferenciada utilizará:

`fk_tipos_tipo_padre`

Las diferentes referencias externas hacia `tipos` deberán expresar su rol funcional mediante nombres como:

* `tipo_fecha_id`;
* `tipo_documento_id`;
* `estado_id`;

cuando correspondan al dominio.

### 32.26. Booleano común

Las tablas sujetas a la estructura técnica común utilizarán:

`activo`

No se utilizarán para representar el mismo concepto variantes como:

* `es_activo`;
* `is_active`;
* `habilitado`;

salvo que representen realmente un concepto diferente o exista una excepción justificada.

### 32.27. Tabla técnica de framework

Una tabla estrictamente interna creada por un framework podrá conservar el nombre previsto por este cuando:

* no represente un concepto del dominio;
* su modificación no aporte valor;
* y mantenerlo simplifique la integración.

Esta excepción no modifica la regla general para las tablas propias del proyecto.

### 32.28. Tabla temporal

Una tabla temporal controlada por el proyecto podrá utilizar:

`tmp_`

Ejemplo:

`tmp_importaciones`

El prefijo deberá reservarse para estructuras realmente temporales.

No deberá utilizarse para identificar tablas todavía provisionales durante el diseño.

### 32.29. Tabla de staging

Una estructura utilizada para carga previa de información.

Ejemplos:

* `stg_personas`;
* `stg_documentos`.

cuando su responsabilidad sea recibir datos antes de su:

* validación;
* transformación;
* normalización;
* o traslado al modelo definitivo.

### 32.30. Vista

Vista conceptual:

`Personas activas`

Nombre:

`personas_activas`

No se utilizará obligatoriamente:

`vw_personas_activas`

mientras no exista una necesidad técnica que justifique dicho prefijo.

### 32.31. Procedimiento

Concepto:

`Preparar exportación`

Procedimiento:

`preparar_exportacion`

Se aplica:

* `snake_case`;
* forma verbal;
* ausencia de prefijo `sp_` obligatorio.

### 32.32. Función

Concepto:

`Calcular importe total`

Función:

`calcular_importe_total`

No será necesario:

`fn_calcular_importe_total`

mientras la herramienta permita reconocer inequívocamente que se trata de una función.

### 32.33. Trigger

Tabla:

`personas`

Trigger ejecutado antes de actualización:

`trg_personas_before_update`

El prefijo:

`trg`

queda reservado para triggers.

### 32.34. Partición anual

Para una tabla que el diseño físico determine que debe particionarse por años podrán utilizarse:

* `p_2025`;
* `p_2026`;
* `p_2027`.

El nombre de la partición no deberá incorporarse al nombre lógico de la tabla.

Por ejemplo, una tabla:

`registros`

continuará denominándose:

`registros`

y no:

* `registros_2025`;
* `registros_2026`;

cuando la separación se implemente realmente mediante el mecanismo de particiones del sistema gestor.

### 32.35. Particionamiento y sincronización

La selección de datos de un periodo concreto para sincronización no implica que las tablas centrales deban estar físicamente particionadas por ese mismo periodo.

Por tanto:

**partición física ≠ subconjunto de sincronización**

La arquitectura de sincronización y el diseño físico deberán mantenerse diferenciados.

### 32.36. Clase sin tabla

Una clase técnica como:

`ServicioImportacion`

no deberá generar automáticamente una tabla:

`servicios_importacion`

si su responsabilidad no requiere persistencia.

La transformación:

**clase → tabla**

solo se aplicará cuando exista una decisión real de persistencia.

### 32.37. Tabla sin clase

Una estructura técnica de persistencia podrá existir sin clase conceptual equivalente.

Por ejemplo, una tabla de staging podrá no necesitar una clase UML de dominio.

Esto no constituye una incoherencia.

### 32.38. Elemento externo

Una tabla externa denominada:

`CUSTOMER_DATA`

podrá conservar dicho nombre si pertenece a un sistema que no controla el proyecto.

La capa interna podrá mapearla conceptualmente a la representación correspondiente sin renombrar físicamente el origen.

---

## 33. Resumen de convenciones

Las siguientes reglas resumen las convenciones principales establecidas por `NOM-003`.

Cuando exista discrepancia entre este resumen y el desarrollo detallado de un apartado, prevalecerá la regla especializada correspondiente.

### 33.1. Convenciones generales

| Elemento              | Convención                                                |
|-----------------------|-----------------------------------------------------------|
| Base de datos         | `snake_case`                                              |
| Esquema               | `snake_case`                                              |
| Tabla                 | `snake_case` y plural                                     |
| Tabla asociativa      | `snake_case` y plural; nombre de dominio cuando exista    |
| Columna               | `snake_case`                                              |
| Vista                 | `snake_case`, normalmente plural                          |
| Procedimiento         | `snake_case`, preferentemente verbo inicial               |
| Función               | `snake_case`                                              |
| Trigger               | `trg_<tabla>_<evento>` o `trg_<tabla>_<momento>_<evento>` |
| Secuencia             | `seq_<tabla>_<concepto>` cuando exista                    |
| Tabla temporal propia | `tmp_<concepto>`                                          |
| Tabla de staging      | `stg_<concepto>`                                          |
| Partición anual       | `p_<anio>`                                                |

### 33.2. Identificación y relaciones

| Elemento                           | Convención                          |
|------------------------------------|-------------------------------------|
| PK técnica simple                  | `id`                                |
| Columna FK                         | `<concepto>_id`                     |
| Campo polimórfico de tipo          | `<concepto>_type`                   |
| Campo polimórfico de identificador | `<concepto>_id`                     |
| Par polimórfico                    | `<concepto>_type` + `<concepto>_id` |

El sufijo:

`_id`

no implica por sí mismo la existencia de un constraint `FOREIGN KEY`.

En particular, el componente `_id` de una relación polimórfica no deberá considerarse FK convencional.

### 33.3. Campos técnicos comunes

Las tablas sujetas a la estructura técnica común utilizarán:

| Campo        | Uso                    |
|--------------|------------------------|
| `activo`     | Estado funcional común |
| `created_at` | Creación técnica       |
| `updated_at` | Actualización técnica  |
| `deleted_at` | Borrado lógico         |

Las excepciones deberán ajustarse a lo establecido en el apartado 16.

Como regla general, cuando exista:

`activo`

será:

* `NOT NULL`;
* booleano;
* y tendrá `TRUE` como valor predeterminado salvo decisión funcional diferente.

### 33.4. Fechas funcionales

Las fechas funcionales se gestionarán mediante:

Clase:

`Fecha`

Tabla:

`fechas`

Elementos principales:

| Elemento                 | Convención            |
|--------------------------|-----------------------|
| Tipo de entidad          | `entidad_type`        |
| Identificador de entidad | `entidad_id`          |
| Tipo funcional de fecha  | `tipo_fecha_id`       |
| Valor temporal           | `fecha`               |
| Índice polimórfico       | `idxp_fechas_entidad` |

Los campos técnicos:

* `created_at`;
* `updated_at`;
* `deleted_at`;

no se gestionarán mediante `Fecha`.

### 33.5. Constraints

| Elemento         | Convención              |
|------------------|-------------------------|
| Primary key      | `pk_<tabla>`            |
| Foreign key      | `fk_<tabla>_<concepto>` |
| Unique key       | `uk_<tabla>_<concepto>` |
| Check constraint | `chk_<tabla>_<regla>`   |

Ejemplos:

* `pk_personas`;
* `fk_tipos_tipo_padre`;
* `uk_tipos_codigo`;
* `chk_fechas_entidad`.

### 33.6. Índices

| Elemento           | Convención                |
|--------------------|---------------------------|
| Índice ordinario   | `idx_<tabla>_<concepto>`  |
| Índice polimórfico | `idxp_<tabla>_<concepto>` |

Ejemplos:

* `idx_tipos_tipo_padre_id`;
* `idx_personas_apellidos_nombre`;
* `idxp_fechas_entidad`.

### 33.7. Transformaciones principales

| UML                                     | Base de datos                                               |
|-----------------------------------------|-------------------------------------------------------------|
| `Persona`                               | `personas`, cuando exista correspondencia directa           |
| `Empresa`                               | `empresas`, cuando exista correspondencia directa           |
| `Tipo`                                  | `tipos`                                                     |
| `Fecha`                                 | `fechas`                                                    |
| atributo `snake_case` persistente       | columna `snake_case`, cuando exista correspondencia directa |
| asociación convencional                 | FK cuando el diseño relacional lo determine                 |
| clase de asociación con concepto propio | tabla plural con nombre del concepto cuando corresponda     |
| relación polimórfica persistente        | par `<concepto>_type` + `<concepto>_id`                     |

La transformación no deberá aplicarse automáticamente cuando los elementos de ambos modelos no sean equivalentes.

### 33.8. Convenciones no utilizadas

Con carácter general no se utilizarán prefijos ordinarios como:

* `tbl_`;
* `tb_`;
* `t_`;
* `col_`;
* `vw_`;
* `sp_`;
* `fn_`;

únicamente para indicar el tipo de objeto.

Sí se utilizarán los prefijos definidos expresamente:

* `pk`;
* `fk`;
* `uk`;
* `chk`;
* `idx`;
* `idxp`;
* `trg`;
* `seq`;
* `tmp`;
* `stg`.

### 33.9. Singular y plural

Las tablas utilizarán plural.

Las columnas utilizarán singular cuando representen un único valor, salvo que el concepto sea naturalmente plural.

Los constraints e índices utilizarán exactamente el nombre físico plural de la tabla correspondiente.

Ejemplo:

Tabla:

`personas`

PK:

`pk_personas`

### 33.10. Independencia tecnológica

Las convenciones deberán permitir utilizar la base de datos desde tecnologías diferentes.

Los campos:

* `created_at`;
* `updated_at`;
* `deleted_at`;

se mantienen deliberadamente como convenciones técnicas de persistencia ampliamente reconocibles y compatibles con las tecnologías previstas para el proyecto.

Su compatibilidad con Laravel constituye una ventaja técnica, pero no convierte las convenciones del framework en la fuente general de nomenclatura del modelo de datos.

---

## 34. Referencias relacionadas

### 34.1. Documentación del proyecto

* [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md)
* [NOM-000 — Nomenclatura general del proyecto](NOM-000-Nomenclatura-General.md)
* [NOM-001 — Nomenclatura documental](NOM-001-Nomenclatura-Documental.md)
* [NOM-002 — Nomenclatura de diseño y UML](NOM-002-Nomenclatura-de-Diseno-y-UML.md)
* [DOM-000 — Mapa del dominio](../02-dominio/DOM-000-Mapa-Dominio.md)
* [DOM-001 — Glosario del dominio](../02-dominio/DOM-001-Glosario-Dominio.md)
* [DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md)
* [DOM-003 — Modelo conceptual del dominio](../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md)

Los documentos `DOM-*` constituyen las fuentes conceptuales para determinar el vocabulario, las reglas, las relaciones, las cardinalidades y demás decisiones de dominio que posteriormente puedan requerir representación persistente.

`NOM-003` regula la nomenclatura y los criterios de representación relacional y física, pero no sustituye las decisiones conceptuales ni determina por sí misma qué elementos deben persistirse.

### 34.2. Documentación histórica de referencia

Durante la elaboración de esta norma se ha utilizado como fuente de análisis la documentación histórica anterior relacionada con:

* convenciones de base de datos;
* índices;
* claves foráneas;
* relaciones polimórficas;
* jerarquía de tipos;
* paquetes y módulos;
* clases persistentes;
* auditoría;
* y particionamiento.

Entre los documentos históricos relevantes se encuentra:

`07-CONVENCIONES-BD-INDICES-FK.md`

Las decisiones contenidas en documentación histórica no deberán considerarse automáticamente vigentes cuando contradigan las convenciones consolidadas posteriormente en `NOM-003`.

### 34.3. Referencias normativas y técnicas

Las fuentes técnicas utilizadas para fundamentar o interpretar las reglas de esta norma deberán mantenerse identificadas conforme a `NOM-001`.

Podrán incluir, cuando resulten aplicables:

* estándares SQL;
* documentación oficial del sistema gestor utilizado;
* documentación oficial de Visual Paradigm;
* documentación oficial de los frameworks y ORM utilizados;
* documentación de los sistemas de persistencia relacionados;
* y otras fuentes técnicas relevantes.

La inclusión de una fuente no implica adoptar automáticamente todas sus convenciones.

Deberá distinguirse siempre entre:

* requisitos de un estándar;
* restricciones del sistema gestor;
* capacidades de una herramienta;
* convenciones de un framework;
* y decisiones propias del proyecto.

### 34.4. Decisiones propias consolidadas

Entre las principales convenciones propias consolidadas en `NOM-003` se encuentran:

* `snake_case` para los nombres técnicos;
* tablas en plural;
* tablas asociativas también en plural;
* utilización preferente de nombres de dominio para relaciones con identidad propia;
* `id` para PK técnica simple;
* sufijo `_id` para FK;
* pares `_type` + `_id` para relaciones polimórficas;
* prefijo `pk`;
* prefijo `fk`;
* prefijo `uk`;
* prefijo `chk`;
* prefijo `idx`;
* prefijo `idxp`;
* `trg` para triggers;
* `seq` para secuencias explícitas cuando existan;
* `tmp` para tablas temporales controladas por el proyecto;
* `stg` para estructuras de staging;
* `p_<anio>` para particiones anuales cuando dicho esquema de particionamiento sea utilizado;
* campo común `activo`;
* campos técnicos `created_at`, `updated_at` y `deleted_at`;
* y gestión de fechas funcionales mediante `Fecha`.

### 34.5. Cuestiones de diseño todavía no determinadas

La consolidación de las convenciones de `NOM-003` no exige cerrar todas las decisiones de diseño físico o implementación relacionadas.

Entre las cuestiones que deberán resolverse en sus ámbitos correspondientes cuando sean necesarias se encuentran:

* estrategia concreta de tipos SQL;
* mecanismo de generación de identificadores;
* estrategia de sincronización sin conexión;
* identificación global para altas distribuidas;
* resolución de conflictos;
* estrategia de particionamiento físico cuando resulte necesaria;
* tipos concretos de datos temporales;
* precisión temporal;
* tratamiento de zonas horarias;
* diseño definitivo de auditoría;
* valores estables de los discriminadores `_type`;
* mecanismo de mapeo ORM de referencias polimórficas;
* y convenciones específicas de migraciones cuando sea necesario formalizarlas.

Estas cuestiones no impiden consolidar las convenciones nominales y de representación física ya establecidas por `NOM-003`.

### 34.6. Decisiones arquitectónicas

Cuando una decisión de base de datos tenga suficiente impacto, alternativas relevantes o consecuencias difíciles de revertir, deberá valorarse su documentación mediante ADR.

Entre las cuestiones que podrían llegar a justificar un ADR se encuentran:

* estrategia de polimorfismo;
* particionamiento físico;
* estrategia de identificación distribuida;
* arquitectura de sincronización;
* persistencia de jerarquías;
* y mecanismos de auditoría.

### 34.7. Responsabilidad de NOM-003

`NOM-003` constituye la fuente normativa interna para la nomenclatura de los elementos relacionales y físicos de base de datos controlados por el proyecto.

Entre sus responsabilidades se encuentran:

* nombres de bases de datos y esquemas;
* nombres de tablas;
* nombres de columnas;
* nombres de claves primarias;
* nombres de claves foráneas;
* nombres de restricciones únicas;
* nombres de restricciones `CHECK`;
* nombres de índices ordinarios;
* nombres de índices polimórficos;
* nomenclatura de referencias polimórficas;
* nombres de triggers;
* nombres de secuencias;
* nombres de estructuras temporales y de staging;
* nombres de particiones cuando existan;
* y criterios de correspondencia nominal con UML y tecnologías de persistencia.

`NOM-003` no determina por sí misma:

* qué conceptos deben persistirse;
* qué tablas deben existir;
* qué relaciones funcionales deben existir;
* qué cardinalidades corresponden al dominio;
* qué reglas de negocio deben aplicarse;
* qué estrategia de sincronización debe utilizarse;
* qué tablas deben particionarse;
* cómo debe diseñarse la auditoría;
* ni qué arquitectura de implementación debe adoptar el sistema.

Las convenciones de nomenclatura deberán aplicarse después de determinar la naturaleza y responsabilidad del elemento de datos correspondiente.

Las decisiones firmes de diseño ya adoptadas por el proyecto, como:

* `Tipo` → `tipos`;
* la jerarquía autorreferenciada de `Tipo`;
* `Fecha` → `fechas`;
* y la persistencia polimórfica de `Fecha`;

podrán utilizarse en esta norma como contexto real para definir sus convenciones físicas, sin convertir `NOM-003` en la fuente principal de su significado funcional.

---
