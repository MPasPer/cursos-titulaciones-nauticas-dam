# CU-052 — Particularizar opciones de Tipo en una Configuracion específica

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-052 — Particularizar opciones de Tipo en una Configuracion específica |
| **Identificador** | CU-052 |
| **Versión** | 1.3 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-19 |
| **Descripción** | Permite al Administrador del Sistema autorizado particularizar la selección de Tipo de un uso en una Configuracion específica existente, incluyendo anclaje, modo, reglas y excepciones contextuales, disponibilidad, restricción, prioridad y opciones propuestas, comprobando política, origen y alcance empresarial compartido, sin alterar nodos comunes ni reinterpretar hechos históricos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · DOM-004 · CU-022 · CU-023 · CU-052 · DA-051 |
| **Dependencias** | RF-CFG-005/006/009 · RN-CFG-001/002/007/009/010/015 · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §§7.10/7.11/12.2/12.3/12.5.2/12.5.7 · DOM-004 §§10.5/10.6/14/15 |
| **Palabras clave** | Tipo, Configuracion específica, política de rama, elemento asociado, opciones, alcance compartido, valores heredados, histórico |


**Mantenimiento 2026-10-19 (§26.258):** ampliación compatible 1.3; se mantiene Consolidado conforme a ARQ-000 §21.18 y NOM-001 §14.5. La ampliación está redactada; contraste material de DA-051 cerrado en §26.259, incluida su Documentation actualizada. Revisión formal/global cerrada en §26.260. Los cierres anteriores conservan su alcance; la entrega de §26.259 acredita los textos DA actuales.

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas y límites](#5-alternativas-y-límites)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión formal, global y primera consolidación](#9-revisión-formal-global-y-primera-consolidación)
- [10. Ampliación de selección contextual y pendientes](#10-ampliación-de-selección-contextual-y-pendientes)
- [11. Revisión formal y global de la ampliación](#11-revisión-formal-y-global-de-la-ampliación)
  - [11.1. Criterios CU vigentes](#111-criterios-cu-vigentes)
  - [11.2. Criterios específicos de selección contextual](#112-criterios-específicos-de-selección-contextual)
  - [11.3. Revisión global de gobierno](#113-revisión-global-de-gobierno)

---

## 1. Objetivo y selección

Conservar una particularización coherente de la selección de Tipo para un uso en una Configuracion específica existente: anclaje, modo, reglas y excepciones contextuales junto a disponibilidad, restricción, prioridad y opciones propuestas. Política, elemento asociado, origen y alcance empresarial deben ser interpretables, sin duplicar el catálogo o alterar hechos anteriores.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-09-tipos-configuracion |
| Actor principal | Administrador del Sistema bajo autorización específica para contenido particularizado del perfil |
| Actores secundarios | Ninguno confirmado |
| Resultados | Particularización nueva o equivalente y alcance conservados; límites de conservación; propuesta no confirmada; particularización impedida |

Selección en inventario §26.121 e inicio §26.122. RF-CFG-009/RN-CFG-015 y DOM-003 §12.5.7 permite adaptación por Empresa con condiciones concretas documentadas por uso, sin prohibición general por familia; DOM-003 §12.2 permite perfil específico compartido. Este CU concreta mantenimiento administrativo del contenido mediante el perfil, sin inventar otra capa de particularización por Empresa. El recorrido se atribuye expresamente al Administrador del Sistema por impacto en configuración y selecciones, conforme a CU-000 §9.5 bis y responsabilidad de CU-022/023; sin permiso universal o Gestor administrador por defecto. Propuesta, confirmación y revalidación son concreción funcional de este CU, no procedimiento completo atribuido literalmente al RF. No PRC u órgano aprobador inventados.

## 2. Alcance y fronteras

Identificar Configuracion específica y ámbito; comprobar autorización; recuperar política, reglas aplicables a los elementos asociados, contenido previo, origen expreso/heredado y alcance empresarial; precisar propuesta acotada; valorar política/selección y alcance compartido; distinguir equivalencia completa de cambio; presentar diferencias y efectos; confirmar; revalidar referencia y alcance antes de aplicar; conservar contenido permitido, fundamento e histórico; comprobar conservación exigible y comunicar alcance, límites, no confirmación o impedimento.

**Perfil y propuesta:** Configuracion específica existente e identificable. Una actuación sobre una propuesta conjunta de anclaje/grupo de entrada, modo de selección, reglas de función agrupador/valor y excepciones para ese uso, disponibilidad, restricción, prioridad u opciones propuestas, con ámbito identificado. No exige modificar todos esos componentes en cada actuación, pero valora su combinación resultante. Introducir, modificar o retirar contenido particularizado son modalidades dentro de esos límites; no edición libre de todas las propiedades del perfil o operación sobre todo el catálogo. No crear Configuracion o Empresa, editar general o modificar asignaciones. Existencia y carácter específico se comprueban; información desconocida no demuestra que perfil sea específico.

**Política expresa:** RF-CFG-006/RN-CFG-010 y RF-CFG-009/RN-CFG-015 exige declaración de rama particularizable, operaciones y nodos admitidos y condiciones de elemento asociado. Jerarquía abierta no concede editabilidad universal. DOM-003 §12.5.7 y DOM-004 §§10–15 permiten adaptar el catálogo inicial sin prohibición general por familia; las condiciones se justifican por obligación, responsabilidad del uso e histórico concretos. El nombre de familia no concede autorización universal ni congela sus opciones. Ausencia, ambigüedad o indeterminación de política esencial impide aplicar, sin inventar una política o rama para hacer viable la solicitud. No se completa aquí catálogo base, contratos o política integral; esos pendientes permanecen independientes.

**Elemento asociado y selección:** RF-CFG-005/RN-CFG-009 exige clasificación general y descripción, rama/anclaje, conceptos/relaciones/campos/operaciones afectados y opciones documentados. Comprobar contratos y condiciones de los elementos asociados pertinentes dentro del alcance real de la propuesta; no suponer que particularización válida para uno lo sea para todos. Distinguir función agrupadora, de valor o ambas para ese uso. En modo valores finales se admiten nodos terminales con función de valor y demás condiciones cumplidas; un agrupador vacío no se convierte en valor. En modo agrupaciones se admiten sólo los grupos permitidos por el uso, incluido un grupo vacío si se permite expresamente. En mixto se distinguen agrupación y valor; anclaje y nodos con descendientes sólo se seleccionan cuando el uso lo admite. Reglas de rama y excepciones son contextuales, sin booleano global de seleccionabilidad. Existencia/actividad de un nodo no implica validez contextual. Orden conceptual: catálogo maestro, reglas aplicables al elemento asociado, particularización permitida y selección efectiva.

Disponibilidad local, prioridad o propuesta no habilita un nodo maestro indisponible o ajeno al contrato. Restricción debe ser legítima; no ocultar o invalidar valores exigidos por Normativa, requisito mínimo o regla superior. Particularización no concede autorización de uso, satisface requisitos académicos o implementa otra funcionalidad. Comprobar coherencia de la propuesta conjunta; un componente esencial inadmisible o desconocido impide aplicar el conjunto, sin ejecutar sólo partes aceptables por defecto.

**Anclaje, jerarquía y propuesta conjunta:** el anclaje identifica la entrada principal y el ámbito del uso mediante relaciones padre–hijo; no se obtiene de prefijos, longitud, nombre o posición visual. Comprobar cero o un padre y ausencia de ciclos/autoparentesco en la jerarquía pertinente, admitiendo varias raíces. Elegir otro anclaje no mueve, recodifica ni cambia padres: esas actuaciones corresponden a CU-022. Cambiar rama obliga a valorar también restricciones, prioridades, valores propuestos y excepciones previas que queden fuera del nuevo ámbito. Reunir varias ramas exige un agrupador y alcance definidos, sin unión implícita por prefijo. No se conserva una combinación incompatible ni se aplican sólo sus partes aceptables. Si faltan anclaje, función, modo u otras condiciones esenciales, impedir la aplicación sustentada; no ofrecer todo el catálogo ni escoger un sustituto ficticio. La selección futura conserva hechos y referencias anteriores.

**Alcance empresarial compartido:** DOM-003 §12.2 permite que varias Empresas utilicen la misma Configuracion específica. Recuperar asignaciones pertinentes y contextos afectados; presentar y valorar alcance completo del contenido propuesto. Solicitud desde una Empresa no hace individual al perfil. Si pretende un efecto exclusivo que no puede obtenerse mediante ese contenido compartido, impedir su aplicación como si afectara sólo a una Empresa; no duplicar árbol, crear otro perfil o una capa empresarial paralela, ni reasignar automáticamente. Autorización debe cubrir alcance real. Información esencial desconocida sobre Empresas/contextos afectados impide afirmar admisibilidad. Asignaciones y usos posteriores se resuelven mediante sus objetivos responsables, sin autorización universal para toda futura Empresa.

**Origen y resolución:** cada Empresa conserva una única Configuracion asignada. RN-CFG-007 y DOM-003 §§7.10/7.11/12.2/12.3 utiliza valores explícitos válidos del perfil y, para valores ausentes, general. Configuración efectiva es resultado de resolución, no otra entidad persistente o segunda asignación. Recuperar origen expreso/heredado y valores generales pertinentes para comparar referencia/propuesta y efectos. Un falso o cero legítimo no es ausencia. Retirada de contenido explícito debe valorar el valor general resultante y su validez; no significa necesariamente opción deshabilitada o inexistencia de valor efectivo. Si falta información esencial para resolver efecto, no inventarlo. El fallback general se utiliza conforme a su regla para contenido ausente, nunca para reparar contradicciones, sustituir un anclaje inválido o eludir una política esencial desconocida.

**Equivalencia:** comparar perfil, uso y ámbito, anclaje, modo, reglas de función y excepciones, nodos/opciones y propiedades, contenido explícito/ausente/heredado, fundamento, origen y alcance pertinentes. Iguales hojas ofrecidas no bastan si cambia el anclaje o las reglas. Etiqueta o valor efectivo igual no basta. Añadir un valor explícito coincidente con el heredado, o retirarlo, puede cambiar dependencia de valores generales y evolución futura; no descartarlo como reiteración automática. Ante equivalencia completa, conservar trazabilidad de solicitud y alcance anterior verificado sin cambio ficticio. Novedad sustentada sigue presentación y confirmación. No duplicar indiscriminadamente todos los valores generales en el perfil.

**Confirmación y revalidación:** presentar propuesta concreta, referencia, diferencias de contenido/origen, efecto conocido en selección y alcance sobre Empresas/elementos asociados antes de decisión. Administrador confirma esa propuesta o no la confirma. No confirmación conserva respuesta sin ejecutar; no es fallo ni reversión de contenido ya aplicado. Confirmar no aplica todavía ni elude límites normativos, política o autorización. Después de confirmar y antes de aplicar, revalidar perfil, referencia, catálogo/nodos, política, contratos, valores generales pertinentes, asignaciones/alcance y autorización. Cambio relevante o indeterminación impide aplicar lo confirmado, sin sustituir por otra propuesta, ampliar alcance silenciosamente o sobrescribir cambios intervenidos. Sin bloqueo, transacción, servicio, bucle o espera futura impuestos.

**Catálogo y extensión:** Tipo único y jerárquico autorreferenciado, sin Grupo/Subgrupo activos, árbol por Empresa o cambio de identidad de nodos comunes. No crear, renombrar, mover, cambiar padre, significado o identidad mediante este CU; administración del catálogo corresponde a CU-022 cuando proceda. Apartados generales y hojas seleccionables diferenciados con descripciones comprensibles sin códigos auxiliares. Hojas compatibles futuras incorporables a selecciones mediante catálogo y reglas declaradas sin código por opción. Una restricción/subconjunto particularizado precisa su efecto sobre extensiones futuras: no asumir lista cerrada universal o admisión automática de toda hoja nueva. Clasificación o etiqueta nueva no implementa regla o capacidad normativa adicional.

**Conservación:** aplicar únicamente contenido permitido confirmado y aún admisible dentro del alcance valorado. Conservar perfil, particularización, opciones/propiedades afectadas, origen, fundamento, contexto y referencias/valores históricos exigibles. RN-CFG-001/002 y RN-AUD-001/002/003 conserva interpretación de hechos que usaron valores o Tipo anteriores, independiente de Auditoria y de modificaciones posteriores. No versionado/copia íntegros obligatorios si bastan valores/referencias suficientes; no diseño técnico anticipado. Fechas pertinentes mantienen naturaleza y precisión conocidas sin timestamp universal.

Propuesta, confirmación, aplicación y conservación diferenciadas. Comprobar contenido, fundamento, origen, alcance empresarial/funcional e histórico/trazabilidad efectivamente conservados; parcialidad, fallo o indeterminación esenciales no se presentan como particularización completa. Describir límite no satisface obligación esencial ni valida contenido desconocido. Fallo al comunicar o conservar no prueba ausencia absoluta de cambios, rollback o reparación automática; conservar información válida conocida. Efectos que requieran otra actuación se identifican sin afirmar su ejecución automática. No reetiquetar, recalcular o invalidar hechos anteriores por nueva disponibilidad.

**Fronteras:** CU-022 administra catálogo y excluye particularización; CU-023 cambia asignación y excluye contenido de perfiles. Compartir contexto no impone include/extend. Resolución de opciones válidas RF-CFG-005 es responsabilidad transversal utilizada cuando proceda, sin nueva consulta aislada. Fuera alta/edición general de Configuracion o Empresa, Configuracion general, reasignación, políticas/provisión/catálogo completos, permisos, nuevas funcionalidades configurables, jerarquías/identidades paralelas, preferencias personales, hechos académicos/económicos y generación automática de comunicaciones. La tarea P2 de catálogo/elementos asociados permanece independiente.

## 3. Disparador y precondiciones

Administrador del Sistema solicita una particularización acotada de opciones de Tipo en un perfil específico por necesidad configurativa sustentada.

Referencia a Configuracion específica y rama/contexto que permite iniciar identificación y acceso. Existencia/caracterización, autorización, suficiencia, política, elemento asociado, origen, alcance y admisibilidad se comprueban durante recorrido; no se presuponen por disponer de identidad administrativa. No suponer Empresa única usuaria del perfil ni una política de particularización definida por defecto.

## 4. Flujo principal

1. Administrador solicita particularización; Sistema identifica perfil/ámbito y comprueba autorización.
2. Sistema recupera política, elementos asociados, contenido/origen y alcance empresarial; comprueba suficiencia esencial.
3. Administrador precisa propuesta conjunta y fundamento, con anclaje, modo, reglas/excepciones y opciones que se introducen, modifican o retiran; Sistema valora pertenencia, jerarquía y selección contextual permitida.
4. Sistema comprueba compatibilidad con política y elemento asociado, incluidas referencias previas afectadas por el cambio de rama; valora alcance compartido, origen y valores efectivos y comprueba la admisibilidad conjunta, sin aplicar partes aisladas.
5. Sistema distingue equivalencia completa; ante reiteración conserva trazabilidad sin cambio ficticio.
6. Ante cambio admisible, Sistema presenta propuesta y alcance; Administrador confirma o no confirma.
7. Si confirma, Sistema revalida referencia, anclaje, modo, función contextual, reglas/excepciones, política, elementos asociados, catálogo, valores generales, asignaciones/alcance y autorización antes de aplicar. Si perdió sustento, impide esa aplicación.
8. Sistema aplica particularización sustentada y conserva contenido, fundamento, origen e histórico. Reúne situación modificada/equivalente, comprueba conservación exigible y comunica alcance o límites; no confirmación e impedimento tienen comunicaciones propias.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización, perfil no específico o contexto esencial insuficiente | Impedir aplicación y conservar motivo permitido |
| Rama no declarada particularizable o política desconocida | No habilitar por extensibilidad general o nombre de familia |
| Nodo activo pero inválido para elemento asociado | No convertir disponibilidad local en validez de selección |
| Opción obligatoria por regla superior | No ocultar/invalidar mediante restricción particularizada |
| Perfil compartido y solicitud de efecto exclusivo incompatible | Impedir aplicación como individual; no crear aislamiento o reasignación automáticamente |
| Introducción o modificación permitida | Valorar propuesta completa, origen y alcance real |
| Retirada de valor explícito | Resolver general cuando corresponda y valorar efecto, sin asumir deshabilitación |
| Falso/cero válido | Tratar como valor explícito, no como ausencia |
| Mismo valor efectivo con distinto origen expreso/heredado | No equivalencia automática; valorar cambio de contenido/dependencia |
| Cambio de rama deja reglas u opciones fuera del ámbito | Impedir combinación incompatible; no descartar silenciosamente contenido previo |
| Anclaje, modo o función esenciales desconocidos | Impedir aplicación sustentada, sin oferta de todo el catálogo o sustitución ficticia |
| Agrupador vacío en modo valores finales | Excluirlo como valor; no deducir función de ausencia de hijos |
| Mismas hojas visibles con distinto anclaje, modo o reglas | Comparar contenido completo y origen; no declarar equivalencia automática |
| Situación completa equivalente | Conservar trazabilidad sin cambio ficticio |
| No confirmación | No ejecutar propuesta; conservar respuesta y comunicarla |
| Política, referencia, valores generales o alcance cambian tras confirmar | Impedir esa aplicación sin ampliar propuesta o sobrescribir silenciosamente |
| Conservación parcial, fallida o indeterminada | Informar alcance conocido y límites sin afirmar completitud o rollback |

## 6. Postcondiciones e histórico

Cuando conservación exigible esté acreditada, contenido particularizado nuevo o equivalente y alcance empresarial/funcional, origen y fundamento quedan interpretables. Catálogo maestro e identidades comunes permanecen; asignaciones no cambian por particularizar. Histórico anterior se conserva sin depender exclusivamente de Auditoria o de resolver hoy los valores generales.

No confirmación conserva respuesta sin ejecutar propuesta. Impedimento previo conserva motivo permitido y no aplica contenido solicitado. Límite de conservación informa lo conocido sin afirmar particularización completa, ausencia absoluta de efectos o reversión automática. Disponibilidad/prioridad/propuesta no concede permiso, selecciona automáticamente opción inválida o acredita requisitos académicos.

## 7. Fuentes y representación UML

RF-CFG-009/RN-CFG-015 y DOM-003 §12.5.7 fundamenta particularización; RF-CFG-005/006 y RN-CFG-009/010 política/elemento asociado. RN-CFG-001/002/007 y DOM-003 §§7.10/7.11/12.2/12.3 delimita límites, origen/fallback y perfil compartido. RN-SEG-001 autorización y RN-AUD-001/002/003 histórico. CU-000 §9.5 bis para Actor administrativo canónico; CU-022/023 como fronteras. DOM-004 1.1 §§10.5–10.6/14/15 y DOM-003 1.9 §§12.5.2/12.5.7 sustentan anclaje, modos y función contextual; la delimitación del mantenimiento se registra en inventario §26.257. Estados RF/RN/DOM se conservan.

Actor principal **Administrador del Sistema**, Use Case **Particularizar opciones de Tipo en una Configuracion específica** y Association sin nombre. Referencia documental fuera de nombre y Documentation funcional. Sin actores secundarios, include, extend o generalización confirmados. No Actor Configuracion, Tipo, elemento asociado o Empresa por ser sujetos/responsabilidades.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema autorizado particularizar la selección de Tipo de un uso en una Configuracion específica existente, incluyendo anclaje, modo, reglas y excepciones contextuales, disponibilidad, restricción, prioridad y opciones propuestas, comprobando política, origen y alcance empresarial compartido, sin alterar nodos comunes ni reinterpretar hechos históricos.

**Documentation exacta de la Association Administrador del Sistema → Particularizar opciones de Tipo en una Configuracion específica:**

> Administrador del Sistema solicita y precisa la particularización de la selección de Tipo para un uso y perfil específicos, incluyendo anclaje, modo y condiciones contextuales permitidos; confirma o no confirma la propuesta y su alcance empresarial bajo autorización específica y recibe el resultado conservado o sus límites.

DA-051 aporta controles separados de política/selección y alcance compartido/origen, equivalencia, confirmación, revalidación y conservación. Dos particiones Administrador del Sistema/Sistema. DS evaluado según DS-000 §§5/6.1: origen/fallback y efecto compartido requieren orden de valoración explícito en DA, sin colaboración temporal adicional suficientemente definida para otro diagrama ahora. Ausencia de sistema externo no excluye DS; reevaluar ante responsabilidades con mensajes relevantes o interacción directa. Sin identificador reservado. UCD diferido a futura vista temática útil; no diseño técnico nuevo.

Fuente CU en CU-09-tipos-configuracion, DA en 04-tipos-y-configuracion y guías por tipo; rutas completas en preparación de guías e inventario §26.122. No nueva carpeta o cambio de organización UML por ubicación documental.

## 8. Aceptación y estado

**Primera consolidación 2026-10-13:** CU-052, DA-051 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Catálogo base/elementos asociados y gestión completa de Configuracion mantienen sus objetivos independientes.

Contraste material cerrado 2026-10-13 mediante imagen DA-051 — Particularizar opciones de Tipo en una Configuracion específica(1).jpg y fav(8).xmi: 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación/decisión 15/16 realmente contenidas en Administrador del Sistema; presentación 14, revalidación 17/18 y aplicación 19 en Sistema. Merge 22 recibe 13/21; Merge 28 impedimentos de 4/6/9/11/18. No confirmación sigue 26/27; cuatro comunicaciones 24/25/27/30 llegan al Fin 31. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces, rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental y material diferenciadas.

RF-CFG-009/RN-CFG-015 y DOM-003 §12.5.7 respalda adaptación del catálogo inicial y particularización conforme a condiciones documentadas por uso y límites concretos. RF-CFG-005/006 y RN-CFG-009/010 exige política y reglas aplicables a los elementos asociados pertinentes. El CU concreta propuesta administrativa, confirmación/revalidación y conservación de contenido acotado de opciones en perfil específico existente, sin atribuir al RF un procedimiento ya detallado. Disponibilidad, restricción, prioridad o propuesta son modalidades del mismo resultado, sin CU por propiedad o edición libre del perfil.

Administrador del Sistema canónico según CU-000 §9.5 bis bajo autorización específica RN-SEG-001 por impacto administrativo sobre configuración/selecciones; sin permiso universal o Gestor administrador por defecto. Perfil, Tipo, Empresa y elemento asociado sujetos/responsabilidades. No Actor, PRC específico o aprobador adicional inventados. CU-022 mantiene administración del catálogo y excluye particularización; CU-023 cambia asignación y excluye edición de perfiles. No include/extend por compartir contexto. RF-CFG-005 aporta resolución transversal sin otra consulta aislada duplicada.

Política expresa identifica rama particularizable, operaciones/nodos admitidos y límites; desconocimiento no habilita modificación. La pertenencia a una familia no impone inmutabilidad ni prohibición general de particularización; se preservan las obligaciones, responsabilidades y referencias concretas según la precisión de 2026-10-19 (§26.252 del Inventario). Clasificación general y descripción, rama/anclaje, elementos asociados y opciones documentados. Agrupadores/hojas diferenciados, nodos con descendientes sólo cuando se admita y sin profundidad universal. Nodo existente/activo no acredita validez de selección. Particularización no sustituye disponibilidad maestra, contrato, autorización, Normativa o requisito mínimo; no ocultar/invalidar valor obligatorio ni proponer opción inválida como selección automática. No inventar rama concreta o completar catálogo base para dar por satisfecho el control.

DOM-003 §12.2 admite perfil específico compartido por múltiples Empresas. Recuperar asignaciones y contextos pertinentes, valorar y confirmar alcance real completo. Solicitud desde una Empresa no convierte perfil en individual. Efecto exclusivo incompatible o alcance esencial desconocido impide aplicar como si fuera exclusivo, sin crear perfil, duplicar árbol, reasignar o inventar capa empresarial paralela. Autorización cubre alcance actual valorado, sin permiso universal para cualquier uso futuro. Propuesta conjunta no aplica sólo partes aceptables si falta sustento de componente esencial.

RN-CFG-007 y DOM-003 §§7.10/7.11/12.2/12.3 conserva una Configuracion asignada por Empresa, valores explícitos válidos prioritarios y general para ausentes. Configuración efectiva es resultado de resolución, no perfil nuevo o segunda asignación. Falso/cero legítimos no son ausencia. Retirada de contenido explícito valora general resultante y su validez; no supone necesariamente deshabilitación o inexistencia de valor efectivo. Equivalencia completa compara perfil, rama/contexto, opciones/propiedades, contenido/origen, fundamento y alcance. Mismo valor efectivo o etiqueta no basta: introducir explícito igual al heredado o retirarlo puede modificar dependencia y evolución futura. Reiteración completa conserva trazabilidad sin cambio ficticio; no copia indiscriminada de valores generales.

Presentar referencia, propuesta concreta, diferencias de contenido/origen, efecto conocido en selección y alcance de Empresas/elementos asociados. Administrador confirma o no confirma; no confirmación no ejecuta propuesta ni revierte contenido aplicado. Confirmar no aplica todavía o elude política/Normativa/contrato. Antes de aplicar, revalidar perfil, referencia, catálogo, política, elementos asociados, valores generales pertinentes, asignaciones/alcance y autorización. Cambio relevante o indeterminación impide aplicar lo confirmado sin ampliar alcance, sustituir propuesta o sobrescribir silenciosamente. Sin transacción, bloqueo, bucle o espera futura impuestos.

Tipo único y jerárquico autorreferenciado, sin Grupo/Subgrupo activos o árbol por Empresa. Identidad, padre y significado de nodos comunes no cambian aquí. Apartados/hojas con descripciones comprensibles sin códigos auxiliares; hojas compatibles futuras incorporables a selecciones mediante catálogo/reglas sin código por opción. Restricción o subconjunto particularizado precisa efecto sobre extensiones futuras, sin lista cerrada universal o admisión automática. Etiqueta nueva no implementa regla, permiso o capacidad normativa. Catálogo base/políticas/elementos asociados completos conservan tarea P2 independiente; política indeterminada es impedimento del recorrido, no decisión pendiente sobre su comportamiento.

RN-CFG-001/002 y RN-AUD-001/002/003 conserva contenido/origen, fundamento, alcance y valores/referencias para interpretar hechos anteriores independientemente de Auditoria o configuración actual. No copiar/versionar íntegramente perfiles cuando bastan valores/referencias. Fechas pertinentes mantienen naturaleza/precisión sin timestamp universal. Propuesta, confirmación, aplicación y conservación diferenciadas; comprobar contenido, origen, fundamento, alcance e histórico/trazabilidad exigibles. Parcialidad, fallo o indeterminación no acredita completitud. Describir límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. No reetiquetar, recalcular o invalidar históricos; identificar efectos sin ejecutar otras actuaciones automáticamente.

DA-051 justificado por ocho decisiones, controles separados de política/selección y efectos/alcance/origen, dos Merge y cuatro resultados terminales. Guía de 31 pasos con Documentation junto al elemento y 38 conexiones al existir extremos por nombre/referencia auxiliar; códigos fuera de nombres/descripciones UML. Sin Fork/Join, bucle o espera. Criterio DA 25 conforme por no confirmación voluntaria distinta de fallo/impedimento, sin cancelación de contenido aplicado. Tres conexiones terminales omitidas en primera entrega están confirmadas en imagen/XMI corregidos; no se modifica fuente para acomodar omisión de construcción.

DS reevaluado tras materialización según DS-000 §§5/6.1: origen/fallback y alcance compartido tienen orden de valoración explícito en DA, sin colaboración temporal adicional suficientemente definida para otro diagrama ahora. Ausencia de sistema externo no lo excluye; reevaluar ante responsabilidades con mensajes relevantes o interacción directa. Sin identificador reservado. Guía CU revisada documentalmente con Actor/Use Case/Association coincidentes, sin acreditar materialización en futura vista temática.

Rutas verificadas: CU en CU-09-tipos-configuracion, DA en 04-tipos-y-configuracion y guías por tipo. Índices y seguimiento coordinados; 51 DA en ocho grupos, tres en tipos/configuración. No nueva carpeta, renumeración o cambio de paquetes UML. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Sin modificar esos estados o iniciar clases, datos o implementación. No gestión completa de Configuracion, catálogo/políticas/provisión, reasignación, preferencias personales, hechos académicos/económicos o comunicaciones automáticas. Sin pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-13 mediante imagen DA-051 — Particularizar opciones de Tipo en una Configuracion específica(1).jpg y fav(8).xmi: 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación/decisión 15/16 realmente contenidas en Administrador del Sistema; presentación 14, revalidación 17/18 y aplicación 19 en Sistema. Merge 22 recibe 13/21; Merge 28 impedimentos de 4/6/9/11/18. No confirmación sigue 26/27; cuatro comunicaciones 24/25/27/30 llegan al Fin 31. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de esta unidad; registros materiales previos permanecen como antecedentes. Nombres, Documentation, particiones y conexiones se conservan. Actualización documental sin reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar particularización permitida de opciones en un perfil específico existente. |
| 2 | existe un actor externo justificable; | Conforme | Administrador del Sistema externo canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 atribuye recorrido administrativo por impacto de configuración, con autorización específica. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin participación externa directa confirmada de Empresa, Tipo o elemento asociado. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Valoración/resolución y conservación son responsabilidades de Sistema, no Actores nuevos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 diferencia identidad administrativa, sujetos del dominio y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa CU-022 catálogo maestro y CU-023 asignación, ambos excluyen particularización de contenido. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Disponibilidad/restricción/prioridad/propuesta son modalidades de un resultado acotado; no CU por propiedad. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No incorpora edición libre del perfil, políticas completas, catálogo o reasignación. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Perfil específico existente, rama/contexto, elemento asociado y alcance empresarial expresos. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud administrativa de particularización sustentada. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencias para iniciar identificación; autorización, política y suficiencia se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena contexto, propuesta, política/elemento asociado, efectos/alcance, equivalencia, confirmación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 contempla introducción, modificación, retirada y equivalencia completa según contenido/origen. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 separa incompatibilidad de política/alcance, no confirmación y fallo de conservación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia contenido nuevo/equivalente conservado, límites, no confirmación e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Cuatro resultados derivan de admisibilidad, confirmación y alcance realmente conservado. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 refiere RN-CFG-001/002/007/009/010/015, RN-SEG-001 y RN-AUD-001/002/003. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-CFG-009 fundamenta particularización; RF-CFG-005/006 delimitan elemento asociado y política. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | No PRC específico inventado ni proceso completo atribuido literalmente a RF-CFG-009. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | DOM-003 §§12.2/12.5.7 conserva perfil compartido, catálogo común y particularización contextual. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Conservación funcional independiente de Auditoria; sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 informa al Administrador contenido, alcance y motivos permitidos sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.121/26.122 traza respaldo funcional y selección del objetivo. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 identifica aportación de fuentes sin duplicar catálogo íntegro RF/RN/DOM. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Empresa–Configuracion y selección de Tipo son relaciones del dominio, distintas de Association UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Orden de resolución o actuación futura no crea relaciones UML entre casos. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association administrativa justificada por solicitud, precisión, confirmación y resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, tabla, atributo físico, endpoint, transacción o capa empresarial paralela impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes sostienen objetivo; histórico únicamente como posible apoyo de contraste. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora automáticamente identificadores, Actores o soluciones históricas. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión mediante fuentes actuales sin consultar modelo antiguo. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-051 justificado por política, alcance compartido/origen, equivalencia y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS reevaluado según DS-000 §§5/6.1 tras contraste material. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Orden explícito en DA; sin colaboración temporal adicional suficientemente definida para nuevo DS. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No convierte cada opción, propiedad, Empresa o elemento asociado en elemento UML independiente. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Administrador del Sistema con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige crear o reutilizar Use Case y Association en futuras vistas sin duplicarlos. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association coincidente en guía; modelo DA coincide con fuente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU actualizado a Consolidado con materialización futura pendiente diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de primera consolidación 1.0 según ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Tipo/Configuracion y elemento asociado canónicos; códigos auxiliares fuera de nombres/Documentation UML. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Comportamiento delimitado sin pendiente esencial: política desconocida impide actuar; catálogo base P2 independiente. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Perfil, contenido/origen, fundamento, alcance e histórico conservan identidad y responsabilidad documental. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.

 
**Corrección compatible 2026-10-19 — 1.2 En revisión (§26.254):** actualizadas las referencias explicativas de política al catálogo inicial adaptable DOM-004 y DOM-003 1.8. No prohibición general por familia. La política del uso debe ser conocida; adaptación no elude autorización, alcance compartido u obligaciones/histórico concretos. Guardados en fase En revisión antes de cerrar la corrección.

No se amplía el alcance del recorrido a editar cualquier valor de Configuracion o cambiar anclajes/grupos superiores: esa capacidad general de las fuentes necesita delimitar su cobertura funcional específica. Este CU/DA mantiene particularización acotada de disponibilidad, restricción, prioridad o propuesta de opciones. Administración de nodos sigue en CU-022; provisión/actualización siguen en CU-054/053.

Nombres, Documentation exacta, particiones, flujos, guardas, Actor, Use Case y Association se conservan. La corrección explicativa no requiere otra imagen/XMI del modelo sin cambios ni reevalúa materialmente una entrega nueva; la evidencia consolidada previa mantiene su alcance. No se cambia la guía de construcción por no variar los campos que introduce.

 
**Cierre de corrección compatible 2026-10-19 (§26.254):** **1.2 Consolidado** tras fase En revisión guardada. Revisados los pasajes de política frente a DOM-003 1.8, DOM-004 1.0 y RF-CFG-009/RN-CFG-015 actuales: adaptación por uso sin veto general por familia, conservando condiciones conocidas, autorización, alcance compartido, valores por defecto e histórico. Revisión limitada al cambio explicativo y su coherencia global; no se reutiliza la matriz antigua como si hubiera revisado esta precisión. Nombres, Documentation exacta y recorrido canónico no cambian, sin nueva revisión material o guía que reconstruir. El alcance de particularización de opciones se mantiene; configuración de anclajes/grupos superiores requiere delimitar cobertura funcional posterior.


## 10. Ampliación de selección contextual y pendientes

**2026-10-19 — 1.3 Consolidado, mantenimiento §26.258:** se desarrolla la delimitación §26.257. Anclaje, modo y reglas/excepciones contextuales se incorporan expresamente al mismo objetivo; el nombre Particularizar opciones de Tipo conserva el significado de configurar su selección para un uso. No se añade un CU por propiedad ni se habilita edición general de Configuracion. Los límites a estos componentes registrados en la corrección 1.2 son antecedentes sustituidos por esta ampliación, no exclusiones actuales.

Actor, Use Case y Association conservan identidad y nombres. Cambia la Documentation exacta de Use Case y Association de §7, reproducida en su guía 0.2 En elaboración; su materialización sigue pendiente en una vista temática útil. DA-051 1.3 y guía DA 1.2 mantienen estructura y nombres; amplían Documentation de diagrama, partición Sistema y catorce nodos. No se reutiliza el contraste antiguo como prueba de los nuevos textos.

La revisión documental de desarrollo ha comprobado propuesta conjunta, anclaje y pertenencia por relación padre–hijo, modos, agrupador vacío, excepciones por uso, ausencia esencial, retirada/fallback, equivalencia completa, alcance compartido, confirmación/revalidación e histórico. La revisión formal/global de la ampliación y su contraste material quedan pendientes; la matriz de §9 corresponde a la primera consolidación y no acredita esta ampliación.

DS reevaluado conforme a DS-000 §§5/6.1: las nuevas condiciones se resuelven en controles ya existentes del DA, sin nueva colaboración temporal suficientemente definida. No se reserva DS. UCD sigue diferido; no se introducen include/extend, Actor nuevo ni colaboración técnica. CU-022 administra nodos, CU-023 asignaciones, CU-053/054 catálogo; mantenimiento general de Configuracion permanece independiente. Sin cambios de clases, atributos, tablas, métodos o carga inicial.


**Cierre material de la ampliación 2026-10-19 (§26.259):** DA-051 1.3 y guía DA 1.2 contrastados con la imagen DA-051 — Particularizar opciones de Tipo en una Configuracion específica(2).jpg y fav(3).xmi. Confirmados 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y 16 guardas. Nombres, tipos, Documentation de diagrama, particiones y todos los nodos, pertenencias, extremos semánticos/gráficos y guardas coinciden con la fuente. Incluye los nuevos textos de partición Sistema y catorce nodos. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm para DA-051. Imagen legible, nombres completos, guardas y recorridos reconocibles; cruces diferenciados de conexiones. Los archivos se han leído correctamente; los sufijos de subida no son errores documentales.

Se conserva CU-052 1.3 Consolidado. Este contraste acredita el DA; no acredita materialización del Use Case y Association, pendientes en futura vista temática con guía CU 0.2 En elaboración. Revisión formal/global de la ampliación aún pendiente.


## 11. Revisión formal y global de la ampliación

**Cierre formal y global 2026-10-19 (§26.260):** ampliación de CU-052/DA-051 1.3 y guía DA 1.2 revisada y reconsolidada manteniendo Consolidado. CU-000 §25: 48 criterios, 46 conformes y dos no aplicables (27/28); DA-000 §19: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte criterios específicos de selección contextual y los 17 aspectos de ARQ-000 §21.18 conformes. Contraste material actual cerrado en §26.259; sin cambios adicionales en nombres, Documentation o estructura UML durante esta revisión.

Fuentes contrastadas: CU-000 1.0 §25; DA-000 1.0 §19; DS-000 1.1 §§5/6.1; ARQ-000 1.1 En revisión §21.18; NOM-001 1.5 §§14.5/14.6; NOM-002 1.0 §§24.8/24.9; NOM-004 1.2 §§10/12–16/19; DOM-003 1.9 §§12.2/12.3/12.5.2/12.5.7; DOM-004 1.1 §§10.5–10.6/14/15; RF-000 y DOM-002 0.9 En revisión, RF-CFG-005/006/009, RN-CFG-001/002/007/009/010/015, RN-SEG-001 y RN-AUD-001/002/003. Se respeta el estado de las fuentes; utilizarlas no equivale a consolidarlas.

Esta es una evaluación actual del conjunto ampliado, no reutilización de la matriz de primera consolidación. Criterio CU 43 ahora aplicable y conforme: se revisaron derivados por impacto real. Las matrices y estados anteriores son antecedentes de sus versiones. Guía CU 0.2 conserva En elaboración con revisión documental actual completada y materialización/contraste de Use Case/Association pendientes en futura vista temática útil; no bloquea el cierre de la especificación funcional y del DA.

### 11.1. Criterios CU vigentes

| Nº | Criterio literal del marco | Evaluación actual | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §§1–2: conservar selección contextual de un uso en un perfil específico existente. |
| 2 | existe un actor externo justificable; | Conforme | Administrador del Sistema solicita, precisa, confirma y recibe resultado; participación externa real. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 y CU-000 §9.5 bis: Actor canónico administrativo bajo autorización específica. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: no se confirma otro participante externo; Empresa no es Actor por estar afectada. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: Tipo, Configuracion y elemento asociado no se convierten en Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: configuración de selección no concede Rol, Permiso o autorización de Usuario. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | Fronteras con CU-022 (nodos), CU-023 (asignación), CU-053/054 (catálogo) y edición general del perfil. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Anclaje, modo y reglas son componentes de la misma propuesta; sin CU por propiedad. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Un uso y perfil existentes; fuera edición libre del perfil, nodos comunes y otras actuaciones. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 identifica operaciones permitidas, política conocida y fronteras; §10 traza ampliación expresa. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud administrativa sustentada de particularización inicia identificación y acceso. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: referencia suficiente para comenzar; existencia, autorización y suficiencia se comprueban después. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: recuperar contexto, proponer, valorar conjuntamente, comparar, confirmar, revalidar y conservar. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: equivalencia, retirada, origen y no confirmación tienen tratamiento explícito. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: falta esencial, incompatibilidad y cambio de referencia impiden aplicar; límite de conservación separado. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: conservación acreditada, no confirmación, impedimento y límites coinciden con finales DA. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 y DA N23–N31: resultado deriva de aplicación/conservación comprobadas. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-CFG-001/002/007/009/010/015, RN-SEG-001 y RN-AUD-001/002/003. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-CFG-005/006/009 justifican selección, política y adaptación; no se atribuye al RF el procedimiento completo. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | No PRC inventado ni proceso completo confundido con el objetivo de particularización. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | DOM-003 1.9 y DOM-004 1.1: Tipo único, jerarquía explícita, función contextual y perfil compartido. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §2: histórico funcional independiente de Auditoria; sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA N24/N25/N27/N30 comunican alcance conocido sin generar Notificacion automáticamente. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.257–26.259: selección, desarrollo y evidencia material identificables. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 remite a fuentes responsables; no duplica las 632 opciones del catálogo. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: relaciones Empresa–Configuracion/Tipo son distintas de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido; no se introduce por compartir contexto. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido; no se introduce por secuencia de actuaciones. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | CU-022/023/053/054 son fronteras, sin relación UML inferida del orden funcional. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association sin nombre justificada por intervención administrativa; sin enlaces decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin tablas, atributos, endpoints, frameworks, servicios o transacción impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | La ampliación se apoya en fuentes vigentes; fuentes históricas del catálogo son apoyo trazado por DOM-004. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No reserva o incorpora nuevos identificadores, Actores o diseño antiguo. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7 permiten comprender el recorrido sin consultar el modelo anterior. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: vista UCD temática diferida; guía CU prepara reutilización sin UCD individual artificial. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-051 justificado por controles, alternativas y responsabilidades de la propuesta conjunta. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS-000 §§5/6.1 reevaluado: no nueva colaboración temporal suficientemente definida. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | No DS por numeración o existencia del CU; decisión fundamentada en valor adicional. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No nodo UML por propiedad/opción; anclaje y modo se valoran en controles existentes. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1 exige reutilizar Administrador del Sistema con Documentation canónica. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2–3 exige crear o reutilizar Use Case y Association en futura vista útil. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7 coincide con guía CU; fuente/guía DA y XMI actual conformes en §26.259. No se acredita aún UCD. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | Conforme | Impacto real propagado a DA y ambas guías; catorce nodos actualizados y contraste material cerrado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU refleja objetivo ampliado, estado Consolidado y pendiente propio de la guía CU. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 1.3 compatible con la misma responsabilidad; mantiene Consolidado conforme a ARQ §21.18/NOM §14.5. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Elemento asociado y por defecto; anclaje/función/modo según DOM; referencias auxiliares fuera de nombres UML. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin cuestión esencial abierta del comportamiento; política desconocida tiene impedimento definido. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Perfil, uso, origen, reglas y alcance trazados; histórico y referencias conservados sin alterar nodos comunes. |

### 11.2. Criterios específicos de selección contextual

| Nº | Aspecto | Evaluación | Evidencia |
| --- | --- | --- | --- |
| 1 | Propuesta acotada por uso/perfil | Conforme | CU §§1–2 y DA N03/N07: no edición libre de Configuracion ni catálogo. |
| 2 | Anclaje por jerarquía explícita | Conforme | CU §2 y N03/N08: no inferir rama por código, nombre o profundidad. |
| 3 | Jerarquía coherente | Conforme | CU §2: cero o un padre, sin ciclos/autopadre y con varias raíces; no se modifica aquí. |
| 4 | Función contextual | Conforme | N05/N08/N09: agrupador, valor o ambas funciones conforme al uso; sin booleano global. |
| 5 | Modo valores finales | Conforme | CU §2/N08: terminal, función de valor, pertenencia, disponibilidad y condiciones concurrentes. |
| 6 | Agrupador vacío | Conforme | CU §2 y N08: excluido como valor final; como agrupación requiere admisión expresa. |
| 7 | Agrupaciones y modo mixto | Conforme | CU §2/N08/N09: sólo grupos/nodos admitidos, sin seleccionar anclaje por mera existencia. |
| 8 | Contexto esencial desconocido | Conforme | N06 impide aplicar, sin ofrecer todo el árbol ni inventar sustituto. |
| 9 | Reglas de rama y excepciones | Conforme | N05/N07/N09: cambio contextual para ese uso; no alteración global de función. |
| 10 | Cambio de anclaje con contenido previo | Conforme | N08/N10/N11: incompatibilidades de reglas/opciones anteriores impiden el conjunto. |
| 11 | Valoración conjunta | Conforme | CU §2 y N08/N11/N19: no ejecutar sólo componentes aceptables por defecto. |
| 12 | Configuracion compartida | Conforme | N10/N11: autorización y alcance real de Empresas; sin exclusividad ficticia. |
| 13 | Origen y retirada | Conforme | CU §2/N10: resolver general para ausencia conforme a regla; falso/cero no son ausencia. |
| 14 | Fallback sin reparar contradicciones | Conforme | CU §2/N06/N10: no sustituye un anclaje inválido ni una política esencial desconocida. |
| 15 | Equivalencia completa | Conforme | N12 compara anclaje, modo, reglas/excepciones, opciones, origen y alcance; no sólo hojas visibles. |
| 16 | Presentación y confirmación | Conforme | N14/N15/N16: confirmar propuesta concreta y alcance antes de aplicar. |
| 17 | Revalidación | Conforme | N17/N18: contexto actual y todos los componentes confirmados; sin sobrescritura silenciosa. |
| 18 | Conservación e histórico | Conforme | N20/N21/N23: contenido, origen, fundamento y referencias interpretables; no reclasificación previa. |
| 19 | Disponibilidad, funcionalidad y autorización | Conforme | CU §2/RN-CFG-015: responsabilidades diferenciadas; catálogo no concede acceso. |
| 20 | Fronteras y materialización | Conforme | CU-022 nodos, CU-023 asignación, CU-053/054 catálogo; 31/38/16 conservados y contrastados. |

### 11.3. Revisión global de gobierno

| Nº | Aspecto | Evaluación | Evidencia |
| --- | --- | --- | --- |
| 1 | Propósito | Conforme | Un mismo objetivo de particularización contextual; sin CU por propiedad. |
| 2 | Alcance | Conforme | Perfil específico existente y uso identificado; fronteras expresas. |
| 3 | Estructura | Conforme | Cabeceras completas, índices ampliados y secciones de revisión identificables. |
| 4 | Coherencia interna | Conforme | Propuesta, controles, resultados y postcondiciones concordantes. |
| 5 | Coherencia con otros documentos | Conforme | DOM-003/004, RF/RN y marcos contrastados; remisiones de cobertura actualizadas. |
| 6 | Referencias | Conforme | Fuentes responsables y versiones identificadas; matrices anteriores no sustituyen esta revisión. |
| 7 | Enlaces y rutas relativas | Conforme | CU↔DA, guías→fuentes y nuevas anclas comprobados; ubicaciones preservadas. |
| 8 | Dependencias | Conforme | Política/contexto identificables; indeterminación esencial tiene impedimento definido. |
| 9 | Terminología | Conforme | Elemento asociado, por defecto, función contextual y nombres descriptivos coherentes. |
| 10 | Pendientes | Conforme | Cerrados desarrollo/material/formal de ampliación; guía CU/UCD y Configuracion general separados. |
| 11 | Ejemplos | Conforme | Ejemplo DOM-004 coherente; no afirma nodos, perfiles o datos creados. |
| 12 | Estado | Conforme | CU/DA/guía DA mantienen Consolidado; guía CU En elaboración; RF/RN En revisión. |
| 13 | Versión | Conforme | CU/DA 1.3, guía DA 1.2, guía CU 0.2; cierre sin nuevo cambio funcional. |
| 14 | Fecha de revisión | Conforme | 2026-10-19; fases anteriores se conservan como antecedentes. |
| 15 | Trazabilidad relevante | Conforme | §§26.257–26.260 enlazan delimitación, desarrollo, material y cierre formal. |
| 16 | Adecuación a normas aplicables | Conforme | CU-000/DA-000, DS-000, NOM-001/002/004 y ARQ-000 §21.18 aplicados. |
| 17 | Coherencia con estructura activa | Conforme | Fuentes y guías en sus carpetas actuales; sin renumeración ni nuevos paquetes. |

DS reevaluado sin nuevo identificador: anclaje/modo/reglas amplían condiciones de controles existentes; no nueva colaboración temporal suficientemente definida que aporte valor adicional ahora. No se excluye DS por ausencia de sistema externo. CU-022/023/053/054 y edición general de Configuracion conservan sus fronteras. Sin pendiente esencial de esta ampliación; permanecen independientes el mantenimiento general de Configuracion y futuros objetivos del inventario. Sin clases, tablas, atributos, métodos, carga inicial o implementación.
