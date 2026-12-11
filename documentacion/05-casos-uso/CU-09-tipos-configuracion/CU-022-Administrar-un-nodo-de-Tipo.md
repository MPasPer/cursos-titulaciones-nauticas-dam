# CU-022 — Administrar un nodo de Tipo

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-022 — Administrar un nodo de Tipo |
| **Identificador** | `CU-022` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-03 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Administra una actuación sobre un nodo de clasificación con controles diferenciados por impacto. |
| **Documentos relacionados** | `CU-000` · `DA-000` · `RF-000` · `DOM-002` · `DOM-003` · `CU-022` · `DA-021` |
| **Dependencias** | `RF-CFG-008` · `RN-CFG-013/014` · `DOM-003 §12.5.6` |
| **Palabras clave** | Tipo, administración, rama, protección, identidad, elementos asociados, histórico |

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Modalidades y controles específicos](#5-modalidades-y-controles-específicos)
- [6. Alternativas e impedimentos](#6-alternativas-e-impedimentos)
    - [6.1. Alternativas válidas](#61-alternativas-válidas)
    - [6.2. Impedimentos](#62-impedimentos)
- [7. Postcondiciones y trazabilidad](#7-postcondiciones-y-trazabilidad)
- [8. Fuentes, relaciones y UML](#8-fuentes-relaciones-y-uml)
- [9. Aceptación y estado](#9-aceptación-y-estado)
- [10. Revisión global y primera consolidación](#10-revisión-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Realizar una actuación administrativa permitida sobre un nodo del catálogo de Tipo, preservando las referencias necesarias y la interpretación histórica.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-09-tipos-configuracion |
| Actor principal | Administrador del Sistema, bajo contexto y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado; elementos asociados y catálogo son contexto interno |
| Resultado | Actuación realizada con fundamento conservado; o actuación no realizada con motivo |

RF-CFG-008 y RN-CFG-013/014 establecen operaciones administrativas diferenciadas. DOM-003 §12.5.6 confirma el impacto sobre referencias y la exigencia de controles específicos. Este CU atribuye expresamente su recorrido manual de administración del catálogo al Administrador del Sistema conforme a CU-000 §9.5 bis. No atribuye permisos universales ni convierte al Gestor en administrador del catálogo.

Se selecciona por respaldo directo, frontera delimitable y utilidad transversal. Persona y contactos continúan candidatos que requieren delimitar fuentes funcionales; configuración efectiva y pagos conservan objetivos propios. No se selecciona por orden numérico ni se convierte automáticamente un concepto de dominio en caso de uso.

## 2. Alcance y fronteras

El CU trata una actuación concreta sobre un nodo existente o una propuesta de nuevo nodo dentro de una rama identificada. Crear, renombrar o modificar explicación, reordenar, activar/desactivar, mover, cambiar codigo y eliminar son modalidades sometidas a controles diferentes del mismo objetivo administrativo; no un permiso ni un CRUD indiferenciados. No se administra todo el catálogo en una única operación implícita.

Comprende identificar ámbito y operación, comprobar autorización, recuperar política de extensión, origen, protección, usos y reglas aplicables a los elementos asociados pertinentes, valorar el impacto, aplicar solo una propuesta válida y conservar fundamento e histórico.

La creación de nuevas hojas o distinciones legítimas permite ampliar una clasificación existente mediante catálogo, sin modificar código para añadir cada opción. La clasificación general, su descripción, la rama de uso, los agrupadores y las hojas disponibles deberán estar diferenciados para cada elemento asociado. Las nuevas opciones se incorporarán a selecciones futuras cuando cumplan sus reglas; no se añaden a todos los campos por el mero hecho de existir. Si una hoja utilizada recibe descendientes, se comprobará su efecto sobre la selección futura sin alterar referencias anteriores.

Quedan fuera provisión o actualización masiva del catálogo base, definición completa de políticas o nodos estándar, particularización por Empresa, mantenimiento de Configuracion, asignación de Roles/Permisos y cualquier cambio de hechos académicos, económicos u otros elementos asociados. RF-CFG-006/007/009 son fuentes contextuales que no quedan cubiertas íntegramente por este CU. No se crea un PRC solo para completar una cadena documental: el respaldo directo RF/RN/DOM es suficiente conforme a CU-000 §4.5.

No se diseñan clases, atributos, tablas, semillas, migraciones, algoritmos de árbol ni borrado lógico. Tipo mantiene su jerarquía autorreferenciada y no se reintroducen Grupo/Subgrupo. La expresión codigo corresponde a la identidad funcional del dominio, no a códigos internos de pasos o diagramas; no se prescribe su formato ni una codificación basada en profundidad.

## 3. Disparador y precondiciones

**Disparador:** el Administrador del Sistema solicita una actuación administrativa concreta sobre un nodo o una propuesta de nodo.

**Precondiciones:** existe una identidad y contexto administrativo verificable y una referencia al nodo o rama que permite iniciar la comprobación. No se exige que la actuación sea previamente autorizada o válida: se comprueba durante el recorrido. En creación no se exige que el nodo nuevo exista.

## 4. Flujo principal

1. El Administrador solicita la modalidad y señala el nodo o rama objeto de actuación.
2. El Sistema identifica el ámbito mínimo y comprueba la autorización de acceso a esta actuación.
3. El Administrador precisa la propuesta y su contexto: nodo nuevo, denominación, explicación, orden, disponibilidad, padre de destino, codigo o eliminación, según corresponda.
4. El Sistema recupera política de rama, origen, protección/editabilidad, disponibilidad, identidad, relaciones, definición de la clasificación, campos elementos asociados, opciones admitidas y usos históricos pertinentes.
5. Comprueba que el contexto permite valorar la propuesta sin suponer una política de rama ausente ni confundir protección con disponibilidad o validez de selección.
6. Comprueba compatibilidad con la política y autorización específica para la operación y su impacto; un permiso genérico de administración no sustituye controles de alto impacto.
7. Cuando la propuesta afecta identidad, estructura o referencias necesarias, comprueba los efectos sobre rama, anclajes, padre, descendientes, codigo, elementos asociados y usos históricos pertinentes.
8. Valora la propuesta completa, incluidas las restricciones del elemento asociado y la conservación de significado e histórico. En ampliaciones, comprueba que la nueva opción tiene significado y rama claros y puede incorporarse a selecciones futuras mediante catálogo y reglas declaradas, sin modificar código para añadirla. Los cambios de nombre o presentación también se comprueban si alteran significado.
9. Si es válida y segura, aplica únicamente la actuación permitida, sin reescribir hechos anteriores ni eliminar referencias necesarias.
10. Conserva la identificación de lo afectado, contexto anterior y resultante cuando sea necesario, operación, fundamento y autor de la actuación; Auditoria complementa el histórico funcional.
11. Comunica el resultado y alcance, sin afirmar que todo nodo existente o activo es seleccionable por cualquier elemento asociado.

## 5. Modalidades y controles específicos

| Modalidad | Control funcional mínimo aplicable |
| --- | --- |
| Crear | Extensión legítima, rama y padre permitidos, identidad coherente, denominación y descripción funcional suficientes y ausencia de duplicación funcional. La nueva opción debe poder incorporarse a las selecciones futuras de sus elementos asociados mediante catálogo, sin cambios de código para añadirla y respetando sus reglas. Si añade descendientes a una hoja usada, conservar referencias anteriores y revisar su selección futura; Tipo no sustituye una entidad con responsabilidad propia. |
| Renombrar o modificar explicación | Mantener significado interpretable; una modificación nominal no autoriza a reutilizar silenciosamente un nodo usado con otro significado. |
| Reordenar | Distinguir orden de identidad y jerarquía; conservar condiciones del elemento asociado que dependan del contexto. |
| Activar o desactivar | Disponibilidad para nuevas actuaciones, sin borrar existencia o referencias históricas; activación no implica seleccionabilidad universal. |
| Mover | Política y protección de origen/destino, coherencia de padre y rama, descendientes, anclajes y reglas aplicables a los elementos asociados; no introducir una relación jerárquica incoherente. |
| Cambiar codigo | Preservar identidad funcional y referencias de catálogo, reglas, documentación, configuración o integración pertinentes; no tratar como cambio de presentación. |
| Eliminar | Impedir eliminación de nodos referenciados o estructuralmente necesarios; solo admitir lo respaldado por política y ausencia de dependencias impeditivas. Indisponibilidad es alternativa funcional preferente cuando debe preservarse histórico, no una conversión automática de la solicitud. |

Estas modalidades no fijan una matriz cerrada de permisos ni una taxonomía completa. La política debe estar identificada para la actuación concreta; un dato desconocido no concede libertad de modificación.

## 6. Alternativas e impedimentos

### 6.1. Alternativas válidas

- Crear utiliza una propuesta y la rama receptora; otras modalidades parten del nodo existente.
- Si el impacto no requiere examen ampliado de identidad o referencias, continúa con la validación común; no se omite la conservación histórica exigible.
- Una desactivación permitida conserva el nodo y su contexto anterior; no altera referencias pasadas.
- Si eliminar no es admisible, puede comunicarse una alternativa de indisponibilidad. Adoptarla exige otra propuesta válida y autorizada; no se aplica automáticamente.

### 6.2. Impedimentos

| Causa | Tratamiento |
| --- | --- |
| Autorización insuficiente | No aplicar y comunicar conforme al acceso permitido. |
| Nodo/rama ambiguos, política o usos esenciales indeterminados | No aplicar por suposiciones; conservar motivo y ámbito que deba completar el contexto. |
| Operación incompatible con política, protección u origen | No aplicar; no reducir controles porque la persona sea Administrador. |
| Alteración de identidad, referencias, estructura o significado histórico | No aplicar la propuesta incompatible; no eliminar ni reutilizar silenciosamente el nodo. |
| Propuesta inválida para los elementos asociados afectados o requisitos obligatorios | No aplicar; validez contextual y disponibilidad permanecen diferenciadas. |

El resultado no realizado no equivale a baja, desactivación ni eliminación del nodo. Una propuesta posterior debe comprobarse nuevamente; no se define un protocolo técnico de reintentos.

## 7. Postcondiciones y trazabilidad

Cuando se realiza, queda únicamente la actuación permitida, con contexto e histórico suficientes para interpretar sus efectos sin alterar hechos elementos asociados. Cuando no se realiza, permanece la situación anterior y se conserva el motivo cuando corresponda. No se presupone una operación técnica de transacción, reversión o persistencia.

La trazabilidad identifica actor, objeto o propuesta, ámbito, modalidad, fundamentos y resultado cuando sean necesarios. Histórico funcional y Auditoria mantienen responsabilidades distintas. Un problema posterior de comunicación o Auditoria no convierte por sí solo una actuación ya efectiva en no realizada; cualquier incidencia futura deberá interpretarse desde el resultado efectivo, sin inventar un fallo técnico en este recorrido conceptual.

## 8. Fuentes, relaciones y UML

| Fuente | Efecto particular |
| --- | --- |
| RF-CFG-008 | Operaciones administrativas con controles diferenciados y conservación de referencias |
| RF-CFG-003/005/006/007/009 | Clasificación extensible, reglas aplicables al elemento asociado, política, límites de actualización base y particularización; fuentes contextuales sin cobertura total en este CU |
| RN-CFG-003/004/005/006/009/010/011/012/013/014/015 | Clasificación legítima, jerarquía, extensión, identidad, protección y disponibilidad diferenciadas |
| RN-SEG-001/002/003 y RF-SEG-001 | Autorización efectiva según la operación y ámbito |
| RN-AUD-001/002 | Histórico reconstruible y distinto de Auditoria |
| DOM-003 §§12.4–12.6, en especial §12.5.6 | Identidad funcional, metadatos conceptuales, administración y límites de Tipo |
| CU-000 §9.5 bis y §§4.5/8 | Actor administrativo, objetivo autónomo y derivación directa de fuentes |

**Contraste histórico:** 06-JERARQUIA-TIPOS.md y 11-JERARQUIA-TIPOS-CODIGOS.md se han utilizado para comprobar la intención de clasificación común, jerarquía y ampliación de opciones. El diseño vigente conserva esa capacidad fundamental con descripciones y ramas diferenciadas por elemento asociado, hojas ampliables mediante catálogo y conservación histórica. No se trasladan como reglas vigentes cinco niveles fijos, longitudes o prefijos jerárquicos de codigo, nivel descriptor obligatorio ni selección exclusiva universal de un nivel. La fuente activa sigue siendo DOM-003; la comprensión del caso no depende de los documentos históricos.

No se confirman include/extend ni generalizaciones. La consulta de política y usos es comportamiento interno del caso, no otro actor o CU obligatorio. Este caso no sustituye asignaciones de seguridad ni la particularización de opciones por Empresa.

**Use Case:** Administrar un nodo de Tipo. **Documentation exacta:**

> Permite al Administrador del Sistema realizar una actuación administrativa sobre un nodo de Tipo únicamente cuando la autorización, la política de la rama, el origen, la protección y el impacto sobre elementos asociados y referencias históricas lo permiten, conservando el significado y el fundamento de la actuación. Incluye ampliar las opciones de una clasificación existente mediante catálogo para su uso en selecciones futuras, sin cambios de código para añadir cada opción legítima y respetando las reglas de cada elemento asociado.

**Actor:** reutilizar Administrador del Sistema con su descripción general. **Association:** Administrador del Sistema — Administrar un nodo de Tipo; sin nombre visible. **Documentation exacta:**

> El Administrador del Sistema solicita y precisa una actuación sobre un nodo de Tipo y recibe su resultado bajo autorización efectiva específica, sin que su condición administrativa permita modificar cualquier rama o referencia.

**DA-021:** justificado por autorización, contexto suficiente, política, impacto y desenlaces. **DS:** evaluado sin nuevo identificador; esta delimitación no confirma colaboración temporal adicional que justifique otro diagrama sobre las decisiones ya visibles en el DA. Reevaluar si la colaboración futura aporta intercambio útil. **UCD:** diferido a futura vista temática; no crear diagrama individual aislado.

Guías derivadas: implementación de CU-022 (referencia de trabajo: `../../implementacion/visual-paradigm/casos-uso/CU-022-Implementacion-Visual-Paradigm.md`) y construcción de DA-021 (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-actividad/DA-021-Implementacion-Visual-Paradigm.md`).

## 9. Aceptación y estado

1. Se identifica una actuación concreta y la rama/nodo/propuesta pertinentes.
2. Administrador, contexto y autorización efectiva permanecen diferenciados.
3. La política, el origen y la protección condicionan cada modalidad.
4. No se presupone que toda rama pueda editarse, extenderse o particularizarse.
5. Se distinguen identidad, jerarquía, presentación, disponibilidad y seleccionabilidad contextual.
6. Mover, recodificar y eliminar aplican controles acordes al impacto.
7. No se eliminan referencias necesarias ni se altera silenciosamente el significado histórico.
8. Tipo no absorbe conceptos con identidad y responsabilidad propias.
9. El fundamento, resultado y alcance quedan conservados y comunicados.
10. No se anticipa diseño técnico ni un catálogo base completo.
11. La clasificación general, rama de uso, agrupadores y opciones seleccionables quedan suficientemente diferenciados para los elementos asociados pertinentes.
12. Una nueva hoja legítima y disponible puede incorporarse a selecciones futuras mediante catálogo y reglas declaradas, sin cambios de código para añadirla; recibir descendientes no altera automáticamente referencias anteriores.

**Estado: 1.0 — Consolidado.** Revisión global completada el 2026-10-04 y contraste material de DA-021 cerrado sin diferencias. La guía CU conserva pendiente la materialización y contraste de sus elementos en una futura vista temática; ello no altera el cierre de esta especificación funcional.

## 10. Revisión global y primera consolidación

El 2026-10-04 se registró la fase **0.1 — En revisión** y se completó la revisión global previa a **1.0 — Consolidado**, conforme a ARQ-000 §21.18 y NOM-001 §§13–14.

Se revisaron los 48 criterios de CU-000 §25: 45 conformes y tres no aplicables justificados; no queda ningún criterio pendiente ni incumplimiento esencial del objetivo delimitado. La conformidad documental de la reutilización y de la vista temática futura no afirma que los elementos de CU-022 estén ya materializados en un UCD.

| Criterio | Comprobación del marco | Resultado | Evidencia particular |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §§1–2: actuación administrativa concreta sobre un nodo o propuesta. |
| 2 | existe un actor externo justificable; | Conforme | §1: Administrador del Sistema externo; catálogo y elementos asociados son contexto interno. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 y CU-000 §9.5 bis: responsabilidad administrativa expresamente delimitada. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: no se introducen actores secundarios ficticios. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §§1/8: no se convierten catálogo, reglas ni permisos en actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1/3/4: actor funcional, identidad de acceso y autorización efectiva diferenciados. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | Catálogo CU: objetivo distinto de credenciales, gestión académica y configuración efectiva. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §§2/4: comprobaciones internas integradas en el objetivo administrativo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §§2/5: una actuación sobre un objeto; modalidades alternativas, no gestión masiva de todo el catálogo. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: exclusiones explícitas de provisión, políticas completas, particularización y hechos elementos asociados. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud del Administrador da comienzo al recorrido. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto verificable y referencia inicial; autorización y validez se comprueban en el flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: solicitud, comprobaciones, aplicación, conservación y comunicación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §6.1: creación, comprobación ampliada y desactivación mantienen recorridos válidos. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §6.2: impedimentos diferenciados de alternativas; no se inventan errores técnicos. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §7: actuación efectiva o situación anterior conservada según resultado. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4/6/7: resultado realizado y no realizado con alcance interpretable. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §8: referencias a RN-CFG, RN-SEG y RN-AUD y efecto particular. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §8: RF-CFG-008 directo; otros RF contextuales sin afirmar cobertura completa. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §2 y CU-000 §4.5: derivación directa RF/RN/DOM, sin PRC artificial. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §§2/5/8: Tipo jerárquico, identidad estable y elementos asociados conforme a DOM-003. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §7: histórico funcional conservado; Auditoria complementaria, sin actor adicional. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §§4/6/7: se comunica resultado y alcance respetando acceso y efecto real. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/8: necesidad sustentada en administración diferenciada y protección de referencias. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §8: tabla de efectos particulares, sin reproducción íntegra de RF/RN. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §8: trazabilidad funcional separada de relaciones UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplica | §8: no se confirma include; controles de política son comportamiento interno. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplica | §8: no se confirma extend ni punto de extensión artificial. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §8: no se convierten orden ni relación con otros objetivos en dependencia UML. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §8 y guía CU: únicamente asociación Actor–Use Case justificada. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: no se anticipan clases técnicas, persistencia ni mecanismos de implementación. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §8: contraste histórico explícito y subordinado a fuentes vigentes. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §8: se conserva la idea común sin copiar códigos, cinco niveles o catálogo antiguo. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–9: comprensión autosuficiente desde fuentes activas. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §8: vista temática futura evaluada; no UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §8: DA-021 justificado por decisiones y desenlaces. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §8 y DS-000 §5: no se confirma colaboración temporal adicional de valor suficiente. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §8: ausencia de nuevo DS justificada y reevaluable por valor añadido. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §8 y guías: acciones y comprobaciones no se convierten en Use Cases adicionales. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: reutilización del Actor canónico y su descripción general; contraste UCD futuro. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU paso 2: localizar y reutilizar Use Case; materialización en vista temática pendiente. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §8, guías y DA-021: nombres y Documentation coherentes; contraste DA completado. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplica | Primera consolidación: no se aplica reapertura de un CU ya consolidado; derivados revisados en este cierre. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | README de casos de uso actualizado con CU-022 Consolidado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | §10: fase En revisión registrada antes de 1.0 Consolidado; guía CU con materialización pendiente. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §§2/5/8 y guías: términos de dominio y nombres humanos sin códigos auxiliares. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/10: no quedan pendientes esenciales del recorrido; catálogo completo y permisos concretos fuera de alcance. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§7/8/10: identidad, histórico y fuentes preservados para evolución posterior. |

Se contrastaron las fuentes vigentes RF-000 (CFG-003/005–009 y SEG-001), DOM-002 (CFG-003–006/009–015, SEG-001–003 y AUD-001/002), DOM-003 §§12.4–12.6, CU-000, DA-000, DS-000 §5, NOM-001, NOM-002, NOM-004 y ARQ-000. Se comprobaron cabeceras, índices, referencias, rutas relativas, responsabilidades documentales y correspondencia con las guías. Las 12 condiciones particulares de aceptación del §9 son conformes en esta especificación; no constituyen pruebas de una aplicación implementada.

La definición completa del catálogo, sus ramas y hojas iniciales, la provisión, la particularización por Empresa, el diseño de permisos concretos y la futura vista temática permanecen tareas de alcance propio centralizadas en el inventario lógico. No son pendientes esenciales del recorrido administrativo aquí definido. No se crea un DS adicional porque, conforme a DS-000 §5, no se ha identificado una colaboración temporal adicional que aporte valor suficiente sobre el flujo ya representado.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.
