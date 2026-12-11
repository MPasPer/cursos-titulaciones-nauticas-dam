# CU-023 — Cambiar la Configuracion asignada a una Empresa

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-023 — Cambiar la Configuracion asignada a una Empresa |
| **Identificador** | CU-023 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-04 |
| **Última revisión** | 2026-10-28 |
| **Descripción** | Permite cambiar la Configuracion asignada a una Empresa existente mediante autorización y comprobación de valores efectivos, límites funcionales e histórico, manteniendo una única asignación y comunicando si se modifica, ya coincide o no puede realizarse. |
| **Documentos relacionados** | CU-000 · DA-000 · RF-000 · DOM-002 · DOM-003 · CU-023 · DA-022 |
| **Dependencias** | RF-ORG-002 · RF-CFG-001/002 · RF-SEG-001 · RN-ORG-003/004 · RN-CFG-001/002/007/008 · DOM-003 §§7.10/7.11/12.1–12.3 |
| **Palabras clave** | Empresa, Configuracion, asignación, valores efectivos, histórico |

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes, relaciones y UML](#7-fuentes-relaciones-y-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión global y primera consolidación](#9-revisión-global-y-primera-consolidación)
- [10. Compleción de Documentation de la Association](#10-compleción-de-documentation-de-la-association)

---

## 1. Objetivo y selección

Cambiar, cuando sea válido y autorizado, la Configuracion asignada a una Empresa existente, conservando una sola asignación y el significado de los hechos anteriores.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-09-tipos-configuracion |
| Actor principal | Administrador del Sistema bajo contexto y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado |
| Resultados | Asignación modificada; asignación sin cambio; cambio no realizado con motivo |

El recorrido manual se atribuye expresamente al Administrador del Sistema conforme a CU-000 §9.5 bis por su impacto sobre configuración organizativa. Esa atribución no concede autorización universal. RF-ORG-002 y DOM-003 sustentan la asignación; este CU particulariza su cambio administrativo para una Empresa existente, sin presentar el requisito como una descripción previa completa de este procedimiento.

Se selecciona por respaldo funcional directo y frontera delimitada. Registrar Persona mantiene pendiente completar su respaldo para un objetivo general autónomo; no se deduce dicho objetivo de registros en contextos particulares. Pago conserva su candidato propio. La selección no depende de la numeración.

## 2. Alcance y fronteras

Comprende proponer una Configuracion existente, comprobar ámbito y autorización, recuperar la asignación vigente y el contexto pertinente, resolver los valores efectivos necesarios, valorar límites y conservación histórica y realizar o denegar el cambio.

Cada Empresa mantiene exactamente una Configuracion asignada, general o específica. La general, identificada en el dominio por codigo 1, completa valores no definidos en la específica; no constituye una segunda asignación. Varias Empresas pueden compartir una Configuracion. Este objetivo cambia la referencia de una Empresa y no modifica el contenido de perfiles compartidos.

Quedan fuera crear Empresa, su asignación inicial, crear o editar Configuracion, administrar Tipo, establecer nuevas posibilidades configurables, alterar mínimos normativos, gestionar permisos y modificar hechos académicos o económicos. La configuración efectiva es un resultado de resolución, no otra Configuracion que deba crearse. No se prescribe estructura de tablas, versión completa de perfiles, algoritmo ni transacción técnica.

## 3. Disparador y precondiciones

**Disparador:** el Administrador solicita cambiar la Configuracion de una Empresa existente.

**Precondiciones:** identidad y contexto administrativo verificables y referencia suficiente a la Empresa para iniciar la comprobación de acceso. La autorización efectiva, existencia de la Configuracion propuesta y suficiencia del contexto se comprueban en el recorrido; no se presuponen como resultados ya obtenidos.

## 4. Flujo principal

1. El Administrador solicita el cambio e identifica la Empresa y ámbito.
2. El Sistema comprueba autorización efectiva para esta actuación.
3. El Administrador precisa la Configuracion existente de destino.
4. El Sistema recupera asignación vigente, identidad y carácter general o específico de la propuesta, valores y reglas pertinentes, alcance de aplicación y antecedentes que deben conservarse.
5. Comprueba la suficiencia y coherencia del contexto. La falta de clasificación de la propuesta no se interpreta como configuración específica.
6. Si la propuesta es general, obtiene sus valores pertinentes. Si es específica, utiliza los valores propios definidos y válidos y completa los ausentes con la general. Un valor legítimo falso o cero no es un valor ausente. No inventa valores si no puede resolver alguno necesario.
7. Valora compatibilidad del ámbito y autorización de la propuesta concreta, valores efectivos, funcionalidades expresamente configurables, límites normativos, alcance temporal y capacidad de conservar la interpretación histórica.
8. Comprueba la validez de la asignación completa antes de decidir si coincide con la vigente.
9. Si la Configuracion propuesta es distinta de la asignada, cambia únicamente la asignación de esa Empresa, manteniendo exactamente una referencia.
10. Conserva el contexto anterior y resultante y los valores o referencias necesarios para interpretar hechos afectados, junto con fundamento, autor y resultado conforme a las reglas aplicables.
11. Comunica el cambio y su alcance sin declarar que la disponibilidad de una funcionalidad equivale a permiso o cumplimiento.

## 5. Alternativas e impedimentos

| Situación | Resultado |
| --- | --- |
| Propuesta válida que identifica la misma Configuracion vigente | Conserva la asignación; comunica asignación sin cambio y registra fundamento cuando corresponda, sin inventar otra revisión de asignación |
| Configuracion distinta con valores efectivos iguales | Sigue siendo un cambio real de asignación; no se compara solo el contenido resuelto |
| Falta de autorización efectiva | Cambio no realizado; comunicación y conservación del motivo dentro del acceso permitido |
| Empresa, asignación, propuesta, reglas o antecedentes insuficientes o incoherentes | Cambio no realizado; no se repara automáticamente el contexto |
| Valores necesarios no resolubles, ámbito incompatible o propuesta que rebaja mínimos obligatorios | Cambio no realizado |
| No puede asegurarse el fundamento histórico requerido | Cambio no realizado |

Las propuestas general/específica y la coincidencia válida son alternativas funcionales; la falta de autorización, la insuficiencia y la invalidez son impedimentos. Las alternativas general/específica no son dos actuaciones simultáneas. Una propuesta inválida no se transforma automáticamente en otra Configuracion ni en una edición del perfil.

## 6. Postcondiciones e histórico

En cambio realizado, la Empresa conserva exactamente una Configuracion asignada: la propuesta validada. Otras Empresas que comparten los perfiles mantienen su asignación y los perfiles conservan su contenido. En asignación sin cambio o cambio no realizado, se mantiene la asignación anterior.

Los hechos anteriores conservan su interpretación mediante valores aplicados o referencias funcionales suficientes conforme a RF-CFG-002, RN-ORG-004 y RN-CFG-002; no se exige duplicar necesariamente una versión completa de Configuracion. Auditoria complementa ese fundamento y no lo sustituye. Los efectos sobre actuaciones futuras o en curso se aplican según sus reglas expresas: no se inventa un corte temporal universal ni se recalculan silenciosamente hechos previos.

La configuración no permite reducir, eliminar, convertir en opcionales o eludir mínimos normativos. Una funcionalidad solo se configura cuando está expresamente definida como configurable; disponibilidad, permiso, cumplimiento y hecho realizado mantienen significados distintos.

## 7. Fuentes, relaciones y UML

| Fuente vigente | Aportación |
| --- | --- |
| RF-ORG-002; RN-ORG-003; DOM-003 §7.10 | Asignación única general o específica y posibilidad de compartir perfiles |
| RF-CFG-001; RN-CFG-007; DOM-003 §§7.11/12.1–12.3 | Resolución de valores propios y generales sin segunda asignación |
| RF-CFG-002; RN-ORG-004; RN-CFG-002 | Conservación de contexto y significado histórico |
| RN-CFG-001/008; RF-NOR-004; RN-NOR-006/007 | Variación permitida, configuración expresa y mínimos obligatorios |
| RF-SEG-001; RN-SEG-001/002/003 | Autorización efectiva específica |
| RN-AUD-001/002 | Diferencia entre fundamento funcional y auditoría |
| ARQ-000 §13.7; CU-000 §§4.5/9.5 bis | Configuración organizativa y justificación del objetivo y actor |

No se crea un PRC para completar artificialmente una cadena: las fuentes directas bastan conforme a CU-000 §4.5.

**Documentation exacta del Use Case:**

> Permite cambiar la Configuracion asignada a una Empresa existente mediante autorización y comprobación de valores efectivos, límites funcionales e histórico, manteniendo una única asignación y comunicando si se modifica, ya coincide o no puede realizarse.

**Documentation exacta de la Association Administrador del Sistema — Cambiar la Configuracion asignada a una Empresa:**

> El Administrador del Sistema inicia y precisa el cambio de Configuracion asignada a una Empresa bajo contexto y autorización efectiva específicos, sin que su condición conceda permisos universales.

Un Use Case asociado al Administrador del Sistema, sin include/extend/generalización no justificados. Reutilizar el actor canónico. [DA-022](../../07-diseno/DA-diagramas-actividad/04-tipos-y-configuracion/DA-022-Cambiar-la-Configuracion-asignada-a-una-Empresa.md) representa las decisiones. DS evaluado conforme a DS-000 §5: el recorrido actual no identifica colaboración temporal adicional que aporte valor sobre el DA; no se reserva identificador. Reconsiderar si aparece dicha necesidad. Materializar el caso junto a objetivos relacionados en una futura vista temática; no crear UCD individual aislado.

## 8. Aceptación y estado

Versión 1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05. Cerrado el contraste material del DA mediante imagen y nuevo fav(1).xmi, sin diferencias. No quedan pendientes funcionales esenciales de este caso.

La guía CU conserva 0.1 En elaboración, con revisión documental cerrada y materialización/contraste del Use Case y Association pendientes en futura vista temática. Esa tarea no impide consolidar la especificación funcional ni inicia un UCD aislado. El catálogo completo de Tipo y la edición de perfiles mantienen sus fronteras en el inventario.

## 9. Revisión global y primera consolidación

Fuentes contrastadas: CU-000 1.0 (revisión guardada 8), DA-000 1.0 (13), RF-000 0.9 En revisión (25), DOM-002 0.9 En revisión (28), DOM-003 1.2 Consolidado (38), ARQ-000 1.1 En revisión (3), NOM-001 1.3 (4), NOM-002 1.0 (6), NOM-004 1.1 (7) y DS-000 §5. Los estados En revisión de fuentes vigentes se mantienen y no se presenta su contenido como una consolidación nueva. Comprobados RF-ORG-002, RF-CFG-001/002, RF-SEG-001, RF-NOR-004, RN-ORG-003/004, RN-CFG-001/002/007/008, RN-NOR-006/007, RN-SEG-001/002/003 y RN-AUD-001/002, DOM-003 §§7.10/7.11/12.1–12.3, ARQ-000 §§13.7/21.18 y CU-000 §§4.5/9.5 bis.

Evaluados individualmente los **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con motivos explícitos. No se añaden relaciones UML ni comportamiento para forzar aplicabilidad.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: cambiar la asignación de una Empresa existente; tres resultados explícitos. |
| 2 | existe un actor externo justificable; | Conforme | §1 y CU-000 §9.5 bis: actuación externa administrativa expresamente atribuida. |
| 3 | el actor principal está correctamente identificado; | Conforme | Administrador del Sistema identificado; no se sustituye por Gestor. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | No hay actor secundario: perfiles y datos pertenecen al contexto interno. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Actor externo; Sistema, Configuracion y Empresa no se presentan como otros actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1/3/4: papel administrativo distinto de identidad y autorización efectiva conforme a RF-SEG-001. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | Catálogo: CU-022 administra Tipo; CU-023 cambia una asignación, sin duplicarlo. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Resolución de valores y comparación son pasos internos, no nuevos CU. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: una asignación concreta; excluidos creación de Empresa y edición de perfiles. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita una Empresa y Configuracion existente, ámbito e histórico. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud administrativa coherente con Inicio y Solicitar cambio de configuración. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: identidad y referencia mínima previas; autorización y validez se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: solicitud, acceso, propuesta, contexto, resolución, validez, cambio y comunicación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: general/específica y coincidencia válida sin cambio; perfiles distintos aunque valores iguales. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 diferencia recorridos válidos de impedimentos de autorización, contexto, validez o histórico. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: referencia propuesta en cambio realizado y anterior en los otros dos resultados. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: cambio, coincidencia o impedimento comunicados conforme al recorrido. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 referencia RN responsables de asignación, resolución, límites, histórico y acceso. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §§1/7: RF-ORG-002 sustenta capacidad; CU concreta procedimiento, sin atribuírselo íntegramente al RF. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §7: no se fuerza PRC ni se confunde proceso con objetivo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §§2/6 y DOM-003: Configuracion asignada única y efectiva como resultado, no nueva entidad. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §6: valores o referencias conservan significado; Auditoria complementa, no sustituye. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §§4/5: cada uno de los tres resultados se comunica con su alcance. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: RF/RN/DOM justifican objetivo y controles. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Tabla de fuentes y síntesis propia; no copia íntegra de RF/RN/DOM. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: relación funcional con configuración e histórico separada de Association UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No se define include; no existe relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No se define extend; no existe relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | No se convierte el orden respecto de otros CU en relación UML. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7 y guía CU: única Association actor–caso; sin conectores decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin clases técnicas, endpoints, tablas, frameworks ni algoritmo. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | No se requiere histórico antiguo: revisión basada en fuentes vigentes identificadas. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Actor actual reutilizado y numeración comprobada; ninguna incorporación automática histórica. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Documento autosuficiente dentro de sus fuentes vigentes; sin consulta histórica obligada. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática útil; descartado UCD aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-022 justificado por cinco decisiones y tres resultados. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7 y DS-000 §5: evaluado valor temporal, sin colaboración adicional justificada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS motivada; DA aporta flujo y alternativas suficientes al alcance actual. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Resolución e histórico no se convierten automáticamente en actores ni CU adicionales. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía paso 1: reutiliza Administrador del Sistema y conserva Documentation canónica. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía paso 2: crear o reutilizar un mismo Use Case; materialización temática futura pendiente. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation literal CU/guía comprobada; DA contrastado; sin afirmar contraste gráfico futuro del CU. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación: no se revisa un CU previamente consolidado ni se propagan cambios hipotéticos. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU actualizado a Consolidado con ruta e identidad vigentes. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de 1.0 Consolidado; guía CU mantiene ciclo propio pendiente. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Configuracion, Empresa, autorización, ámbito y hechos coherentes con DOM/NOM. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendientes funcionales esenciales; futura vista CU y catálogo completo son tareas distintas. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad estable, fuentes responsables y seguimiento centralizado en inventario. |

La revisión confirma asignación única, comparación por identidad, autorización específica, resolución de valores ausentes y conservación histórica. No modifica la Documentation del Use Case ni del actor, ni el comportamiento materializado en DA-022. Primera consolidación 1.0 conforme a NOM-001 §14.4 después de ARQ-000 §21.18.


## 10. Compleción de Documentation de la Association

**Revisión compatible 2026-10-28 (§26.440): CU-023 1.1 — Consolidado.** Se incorpora en §7 la Documentation de Association ya existente en la guía CU-023, sin cambiar Actor, Name, relación, extremos, objetivo, recorrido, condiciones, reglas o resultados. Omisión documental resuelta antes de entregar la vista conjunta; no nueva Association ni comportamiento.

Comprobados el texto frente al Actor de §1, solicitud/precisión del flujo y autorización efectiva de las fuentes; reutilización según CU-000 §§9.5 bis/17, correspondencia UML del criterio 42 y actualización compatible según NOM-001 §14.5. Revisión global ARQ-000 §21.18 aplicada al cambio: propósito, alcance y estructura conservados; coherencia interna y con guía/fuentes verificada; referencias, enlaces/rutas y dependencias vigentes; terminología, pendientes y escenarios sin alteración funcional; estado Consolidado, versión 1.1, fecha actual, trazabilidad y normas coherentes con la estructura activa. La matriz de 48 criterios de la primera versión se conserva como antecedente de su alcance; no se presenta como una nueva reevaluación integral.

DA-022 y su guía conservan versión, Consolidado y cierre material: ningún elemento del DA cambia. La guía CU-023 permanece 0.1 En elaboración, pendiente materialización/contraste de sus elementos en la vista temática y su revisión propia; la fuente no acredita ese modelo construido.
