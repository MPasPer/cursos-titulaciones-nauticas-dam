# CU-060 — Mantener el Centro de referencia de un Buque

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-060 — Mantener el Centro de referencia de un Buque |
| **Identificador** | CU-060 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-10-15 |
| **Descripción** | Permite al Gestor autorizado mantener el Centro de referencia opcional de un Buque mediante una propuesta admisible, confirmada y revalidada, conservando como máximo una referencia e histórico sin alterar base física, propiedad o hechos de actividad. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-011 · CU-012 · CU-049 · CU-050 · CU-051 · CU-059 · CU-060 · DA-059 |
| **Dependencias** | DOM-003 §§7.9/9.4 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CEN-004 · RN-CEN-004/006 como fronteras · RF-CFG-005/RN-CFG-009 contextuales |
| **Palabras clave** | Buque, Centro de referencia, relación organizativa, referencia opcional, singularidad, confirmación, histórico |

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

---

## 1. Objetivo y selección

Conservar la referencia organizativa opcional de un Buque a un Centro y su evolución histórica, mediante una propuesta acotada de establecimiento, cambio o retirada sustentados.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor bajo autorización específica sobre Buque, Centro y actuación cuando corresponda |
| Actores secundarios | Ninguno confirmado |
| Resultados | Referencia o ausencia conocida nuevas/equivalentes y alcance conservados; límites; propuesta no confirmada; actuación impedida |

Selección en inventario §26.157 e inicio §26.158. DOM-003 §§7.9/9.4 define relación organizativa opcional y singular por Buque, independiente de Acta y base física. RF-CEN-004/RN-CEN-004/006 contextual para funciones distintas, no requisitos de procedimiento. No RF/PRC específico de mantenimiento o Actor expresamente atribuido confirmados. CU concreta solicitud, propuesta, confirmación/revalidación y controles ordinarios como decisión trazable de cobertura, con Gestor canónico según CU-000 §9.5 bis; no fuentes o identificadores ficticios.

## 2. Alcance y fronteras

**Unidad:** una propuesta conjunta acotada sobre Buque existente e inequívoco, con referencia anterior conocida o ausencia conocida. Establecer, cambiar o retirar una referencia sustentada son modalidades del mismo objetivo, no tres CU o gestión universal de Buque/Centro. No alta masiva, borrado físico, fusión, reparación de múltiples referencias o creación de sujetos para continuar. Centro propuesto existente e identificable cuando proceda; retirada no elimina Centro/Buque ni exige sustituto.

**Actor y ámbito:** Gestor canónico bajo autorización efectiva RN-SEG-001 sobre Buque, Centro si procede, actuación y alcance real, incluidas Empresas pertinentes. Consultar un extremo o coincidir con propietario declarado no autoriza relacionar ambos. Buque, Centro, Empresa y titular son sujetos, no nuevos Actores. Sin Administrador obligatorio o autoservicio supuesto. Dato/regla/permiso esenciales desconocidos impide sin inventar política de compartición, mismo ámbito empresarial obligatorio o autorización universal entre Empresas.

**Relación opcional y singular:** Buque tiene cero o un Centro de referencia; un Centro puede ser referencia de cero/múltiples Buques. Ausencia conocida legítima distinta de referencia desconocida; no obligar Centro por existir base, Acta o propiedad. Buque alquilado/prestado puede carecer de referencia organizativa. No mantener segundo Centro simultáneo o borrar otras relaciones para cumplir singularidad. Situación previa contradictoria, con múltiples referencias no resueltas o información esencial desconocida impide mantenimiento ordinario sin reparación implícita. Un Centro puede existir sin Empresa: no exigir adscripción o mismo propietario para toda relación.

**Significado:** referencia organizativa entre Centro y Buque concretos, sin depender de participación simultánea en Acta. No puerto, amarre, BuqueBase, propiedad jurídica, autorización de uso, disponibilidad para Acta o utilización efectiva. Coincidencia física no fusiona funciones o concede habilitación. Mantener referencia no cambia base/periodos, adscripción Centro–Empresa, ActaCentro/Centro principal, ActaBuque, Desplazamientos o hechos de actividad. No crear clase BuqueCentro, generalización o Tipo de vínculo/principalidad por comodidad técnica.

**Contexto y propuesta:** recuperar Buque, Centro vigente o ausencia conocida, Centro propuesto si procede, necesidad/fundamento, reglas/ámbito y referencias históricas pertinentes. Identidad/significado no inferidos de nombre, ubicación o titular declarado; ambigüedad/contradicción esenciales impide sin fusión, reasignación del Buque o creación automática. Precisar resultado propuesto, alcance y fundamento de establecimiento/cambio/retirada. No convertir falta de información en retirada o ausencia conocida. Valorar propuesta completa y sus efectos sobre la referencia, autorizaciones y alcance; componente esencial incompatible o desconocido impide conjunto sin aplicar partes aceptables.

Clasificaciones de Buque/Centro se consideran sólo si sus reglas afectan admisibilidad; no nueva clasificación obligatoria de relación. Cuando intervenga Tipo, RF-CFG-005/RN-CFG-009 exige apartado/rama y descripción general, agrupadores/hojas y otras opciones admitidas, sin profundidad o lista cerrada. Hojas compatibles futuras por catálogo/reglas sin código por opción, etiquetas entre ramas con identidad contextual propia. Nodo disponible no acredita admisibilidad universal ni crea capacidad por etiqueta. No administrar Tipo o completar políticas faltantes dentro de este objetivo.

**Equivalencia:** comparar mismo Buque, misma referencia organizativa o ausencia conocida y condiciones/alcance exigibles realmente conservados. Etiqueta o ubicación iguales no basta. Ante equivalente completo actual, conservar trazabilidad sin duplicación o cambio ficticio. Antecedente retirado/histórico/desconocido no demuestra referencia actual ni se reactiva automáticamente. Referencia previa insuficiente no se corrige silenciosamente para hacerla equivalente; reparar identidades, estados desconocidos o relaciones contradictorias conserva otro mantenimiento.

**Confirmación y revalidación:** presentar propuesta nueva admisible, referencia anterior y resultado propuesto, diferencias, efectos y alcance pertinentes. Gestor confirma o no confirma esa propuesta concreta. No confirmación voluntaria previa distinta de fallo/impedimento y de cancelación de cambios ya aplicados; no rollback o aprobador adicional. Antes de aplicar, revalidar Buque, referencia previa y propuesta, Centro, reglas/ámbito y autorización actuales. Cambio esencial, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente. Propuesta modificada necesitaría nueva valoración/confirmación; sin bucle, espera, bloqueo, transacción o reintentos técnicos impuestos.

**Aplicación y conservación:** conservar referencia nueva o ausencia conocida permitida, fundamento/alcance y referencias históricas/trazabilidad exigibles. Al cambiar, resultado con como máximo un Centro, sin presentar fase intermedia técnica de dos referencias o borrado general. Al retirar, conservar significado de ausencia resultante e histórico anterior, sin eliminar Centro/Buque. Propuesta, confirmación, aplicación y conservación diferenciadas; parcialidad/fallo/indeterminación esenciales no acredita resultado completo. Comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de efectos, reversión o reparación. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Incidencia transversal de comunicación no borra relación válida o reinterpreta pasado.

**Histórico:** conservar atribución organizativa anterior y fundamento/alcance exigibles independientemente de Auditoria, sin reescribir Actas, prácticas, asignaciones, Desplazamientos o Resultados anteriores desde la referencia actual. No Fecha/periodo universal de vínculo o herencia de temporalidad de BuqueBase. Cuando una necesidad funcional exija información temporal, conservar naturaleza/precisión/fundamento pertinentes. No borrado físico, copia íntegra o versionado universales impuestos.

**Fronteras:** identidad de Buque/Centro, propiedad, base física CU-059, adscripción Centro–Empresa CU-050, participación/principalidad de Centro CU-049/051, asignación CU-011, Desplazamiento CU-012, actividad efectiva, contactos/documentos, permisos/políticas ausentes y persistencia. Compartir elementos/contexto no genera include/extend o nuevos Actores. Otros mantenimientos de Buque/lugares siguen abiertos; cierres anteriores conservados. Sin clases, datos o implementación.

## 3. Disparador y precondiciones

Gestor solicita mantener el Centro de referencia de un Buque existente y precisa resultado y alcance.

Referencia inicial de Buque/contexto permite identificar y verificar acceso. Autorización, referencia previa o ausencia, suficiencia/identidad, reglas y admisibilidad se comprueban durante flujo; no asumir Centro obligatorio, relación inexistente o propiedad. Centro propuesto debe poder identificarse cuando proceda; no crearlo para habilitar actuación. Desconocimiento esencial no equivale a ausencia legítima.

## 4. Flujo principal

1. Gestor solicita mantenimiento; Sistema identifica Buque/ámbito y comprueba autorización específica.
2. Sistema recupera referencia anterior o ausencia conocida, reglas y contexto y comprueba suficiencia esencial. Gestor precisa propuesta de establecimiento, cambio o retirada.
3. Sistema valora identidades, relación organizativa, singularidad, alcance y efectos del conjunto; comprueba admisibilidad y distingue equivalente completo actual. Ante equivalencia conserva trazabilidad sin cambio ficticio.
4. Ante propuesta nueva admisible, Sistema presenta diferencias/efectos/alcance. Gestor confirma o no confirma. Si confirma, Sistema revalida contexto y propuesta actuales antes de aplicar; cambio esencial o indeterminación impide propuesta anterior.
5. Sistema aplica mantenimiento permitido y conserva referencia o ausencia resultantes, fundamento/alcance e histórico. Reúne nuevo/equivalente, comprueba conservación y comunica alcance o límites. No confirmación e impedimento conservan motivo/trazabilidad y comunicación propios.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización específica de actuación/alcance | Impedir sin permiso universal |
| Referencia anterior ausente y ausencia conocida | Situación legítima; valorar establecimiento o equivalente sin cambio |
| Referencia desconocida/ambigua o múltiples Centros no resueltos | Impedir sin inferir ausencia o reparar automáticamente |
| Centro propuesto sin Empresa | No bloqueo universal; valorar reglas reales sin adscripción ficticia |
| Coincidencia física con base o lugar | No crea relación organizativa por sí sola |
| Propuesta exige crear sujeto, fusionar o reasignar Buque | Identificar mantenimiento ajeno |
| Misma referencia o ausencia y alcance completo actuales | Conservar trazabilidad sin cambio ficticio |
| Retirada permitida | Conservar ausencia conocida e histórico sin eliminar Buque/Centro |
| No confirmación | Mantener situación previa y trazabilidad, sin reversión |
| Cambio esencial antes de aplicar | Impedir propuesta anterior sin sobrescribir o ampliar |
| Conservación parcial/fallida/indeterminada | Informar alcance/límites sin completitud o rollback presumidos |

## 6. Postcondiciones e histórico

Ante conservación exigible acreditada, referencia organizativa nueva/equivalente o ausencia conocida, con como máximo un Centro, y fundamento/alcance e histórico pertinentes quedan interpretables. Centro de referencia no acredita propiedad, base física, disponibilidad, asignación o uso.

No confirmación conserva situación previa sin aplicar propuesta. Impedimento conserva motivo permitido sin reparación automática; límites informan lo conocido sin acreditar completitud, ausencia absoluta de efectos o rollback. Histórico independiente de Auditoria; relación actual no reinterpreta hechos anteriores.

## 7. Fuentes y representación UML

DOM-003 §§7.9/9.4 directas para relación organizativa opcional/singular y autonomía frente a Acta/base física. RF-CEN-004/RN-CEN-004/006 contextuales para funciones distintas; RF-REC-004/CU-059 frontera de base, no requisitos de Centro organizativo. RN-SEG-001/CU-000 §9.5 bis para autorización y Gestor canónico; RN-AUD-001/002/003 para histórico/trazabilidad. RF-CFG-005/RN-CFG-009 sólo cuando clasificaciones existentes afecten el caso. No RF/PRC específico confirmado o inventado; procedimiento concretado por CU como decisión de cobertura. Cierres y estados de fuentes conservados.

Actor **Gestor**, Use Case **Mantener el Centro de referencia de un Buque**, Association sin nombre. Sin Actores secundarios, include, extend o generalización confirmados. Códigos fuera de nombres/Documentation.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado mantener el Centro de referencia opcional de un Buque mediante una propuesta admisible, confirmada y revalidada, conservando como máximo una referencia e histórico sin alterar base física, propiedad o hechos de actividad.

**Documentation exacta de la Association Gestor → Mantener el Centro de referencia de un Buque:**

> Gestor solicita y precisa establecimiento, cambio o retirada del Centro de referencia de un Buque, confirma o no confirma la propuesta concreta y recibe el alcance conservado o sus límites bajo autorización específica, sin propiedad o disponibilidad universales inferidas.

DA-059 justificado por referencia/ausencia conocidas, singularidad y suficiencia, propuesta/equivalencia, confirmación/revalidación y conservación. Dos particiones Gestor/Sistema, con no confirmación voluntaria diferenciada de fallo/impedimento.

DS evaluado según DS-000 §§5/6.1: solicitud, recuperación de contexto, propuesta/confirmación y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida ahora. No inventar servicio organizativo, repositorio o aprobador para lifelines; ausencia de sistema externo no excluye DS. Reevaluar ante mensajes relevantes entre responsabilidades. Sin identificador reservado; UCD diferido a futura vista útil.

Fuente CU en CU-08-recursos-logistica y DA en 08-organizacion por su finalidad organizativa; guías por tipo. Rutas en guías/inventario §26.158. Carpetas existentes sin renumerar grupos o cambiar paquetes/modelos Visual Paradigm.

## 8. Aceptación y estado

**Primera consolidación 2026-10-15:** CU-060, DA-059 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36); criterio 25 conforme por no confirmación voluntaria diferenciada de fallos. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Otras funciones de Buque/Centro y ajustes de otros diagramas conservan fronteras y seguimiento independientes.

Contraste material cerrado 2026-10-15 con imagen DA-059 — Mantener el Centro de referencia de un Buque(1).jpg y fav(2).xmi corregidos: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation de diagrama/particiones/nodos, pertenencias, extremos y guardas conformes. Documentation del Merge del paso 20 incorporada; nombre del paso 27 íntegro visible. Gestor contiene 1/2/7/13/14; Sistema restantes. Revalida 15/16 antes de aplicar 17. Merge 20 recibe 11/19; Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 conduce a 24/25; cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas. Sin diferencias, duplicados, elementos adicionales, Fork/Join, bucle, espera o interrupción. Revisión visual y estructural independientes, sin correcciones pendientes en Visual Paradigm para este DA.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura del CU.

DOM-003 §§7.9/9.4 fundamenta directamente la referencia organizativa opcional: un Buque dispone de cero o un Centro de referencia y un Centro puede ser referencia de cero o múltiples Buques. No depende de participación simultánea en Acta. RF-CEN-004/RN-CEN-004/006 conserva diferenciación de funciones pese a coincidencia física. RF-REC-004/CU-059 delimita base física, no aporta procedimiento de mantenimiento de referencia organizativa. No RF/PRC específico de este mantenimiento o Actor expresamente atribuido confirmado; CU concreta solicitud, propuesta, confirmación/revalidación y controles ordinarios como decisión de cobertura registrada en inventario §§26.157/26.158, sin atribuir contenido inexistente a fuentes.

Gestor canónico según CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 sobre Buque, Centro cuando proceda, actuación y alcance real, incluidas Empresas pertinentes. Identidad de acceso, papel funcional y autorización diferenciados. Consultar uno de los extremos, coincidir con titular o desempeñar otro papel no autoriza el conjunto. Sin Administrador obligatorio, segundo aprobador, autoservicio o permisos universales inventados. Buque, Centro, Empresa y titular son sujetos, no Actores adicionales. Centro sin Empresa no obliga a adscripción ficticia; tampoco se inventa política universal de mismo ámbito empresarial o compartición entre Empresas. Desconocimiento esencial de reglas/permisos impide la actuación ordinaria.

Una propuesta acotada sobre Buque existente e inequívoco y Centro existente e identificable cuando corresponda. Establecer, cambiar o retirar son modalidades del mismo objetivo; no CRUD universal, alta masiva, borrado físico, fusión, reparación de referencias contradictorias o creación de sujetos. La referencia es opcional: ausencia conocida legítima distinta de desconocimiento y de múltiples referencias no resueltas. No imponer Centro por existir base, Acta, propiedad o utilización; Buque alquilado/prestado puede carecer de referencia organizativa. Un Centro puede ser referencia de varios Buques sin permitir varios Centros simultáneos para el mismo Buque.

Relación organizativa distinta de propiedad jurídica, puerto, amarre, BuqueBase, disponibilidad, autorización de uso, asignación o utilización efectiva. Identidad y significado no inferidos por nombre, dirección, titular o coincidencia física. Recuperar referencia anterior o ausencia conocida, Centro propuesto, fundamento, reglas, ámbito e histórico pertinente; contexto esencial ambiguo/contradictorio impide sin asumir ausencia o retirada. Propuesta completa y efectos se valoran conjuntamente: no aplicar sólo partes aceptables cuando el conjunto no sea admisible. Retirar referencia conserva ausencia conocida e histórico, sin eliminar Buque/Centro ni exigir sustituto.

Clasificaciones existentes de Buque/Centro sólo cuando afectan admisibilidad, sin nuevo Tipo de vínculo o principalidad obligatorio. RF-CFG-005/RN-CFG-009 para apartado general, rama/anclaje, agrupadores, hojas y otras opciones admitidas por contexto; extensiones compatibles por catálogo/reglas sin código por opción. Etiquetas pueden repetirse entre ramas con identidad contextual distinta, sin duplicación de opción en un mismo ámbito de selección; sin lista cerrada o profundidad universal. Opción disponible no acredita admisibilidad universal ni crea capacidad por etiqueta. No se administra Tipo ni se completan políticas ausentes dentro de este CU.

Equivalencia completa exige mismo Buque, misma referencia o ausencia conocida y condiciones/alcance realmente conservados. Nombre, ubicación o antecedente histórico no basta; referencia retirada o desconocida no se reactiva automáticamente. Conservar trazabilidad del equivalente actual sin duplicación, cambio ficticio o reparación silenciosa. Propuesta nueva admisible se presenta con situación anterior, resultado, diferencias, efectos y alcance. Gestor confirma o no confirma la propuesta concreta. No confirmación voluntaria anterior a aplicación diferenciada de impedimento/fallo o cancelación posterior, sin reversión de relación previa válida.

Antes de aplicar, revalidar Buque, referencia anterior/propuesta, Centro, reglas/Tipo pertinentes, autorización y alcance actuales. Cambio esencial, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente. Propuesta modificada requeriría nueva valoración/confirmación; no bucle, espera, bloqueo, transacción o reintento técnico impuesto. Aplicar sólo mantenimiento confirmado todavía admisible, conservando como máximo una referencia, sin representar estados intermedios técnicos o borrado general.

Propuesta, confirmación, aplicación y conservación efectiva diferenciadas. Conservar referencia o ausencia conocida, fundamento/alcance e histórico o trazabilidad exigibles. Parcialidad/fallo/indeterminación esenciales no acredita completitud, ausencia absoluta de efectos, rollback o reparación; comunicar límites no satisface obligaciones esenciales. Conservar lo válido e identificar otras actuaciones sin ejecutarlas. Incidencia transversal de comunicación no borra relación válida ni reinterpreta pasado. Histórico funcional RN-AUD-001/002/003 independiente de activación de Auditoria, con valores/referencias suficientes sin copia/versionado íntegros universales.

Cambio organizativo posterior no reescribe Actas, prácticas, asignaciones, Desplazamientos o Resultados anteriores. No heredar temporalidad de BuqueBase ni imponer Fecha/periodo universal de vínculo: sólo información temporal funcionalmente necesaria con naturaleza, precisión y fundamento pertinentes. Base física CU-059, adscripción Centro–Empresa CU-050, participación/principalidad CU-049/051, asignación CU-011 y Desplazamiento CU-012 mantienen objetivos independientes. Compartir contexto no genera include/extend. Fuera identidad de sujetos, propiedad, actividad efectiva, contactos/documentos, permisos/políticas ausentes, clases, datos y persistencia. Cierres anteriores conservados.

DA-059 y guía mantienen 29 pasos y 35 conexiones creadas al existir ambos extremos, con nombres completos y códigos sólo auxiliares fuera de textos UML; Documentation junto a cada elemento. Siete decisiones, dos Merge y cuatro comunicaciones terminales. No confirmación voluntaria diferenciada de fallo: criterio DA 25 conforme. Sin concurrencia de ejecución, interrupciones o notas UML: criterios 17/26/36 no aplicables. Documentation del Merge del paso 20 y nombre visible del paso 27 corregidos y contrastados en imagen/XMI nuevos; textos canónicos y comportamiento no alterados para acomodar la herramienta. Antecedentes de las omisiones permanecen trazables.

DS reevaluado según DS-000 §§5/6.1: solicitud, contexto, propuesta/confirmación, revalidación y conservación quedan ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar servicio organizativo, repositorio o aprobador para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU revisada documentalmente: Gestor, Use Case, Association y Documentation coincidentes; materialización futura en vista temática útil pendiente, sin acreditarla.

Rutas verificadas: CU-08-recursos-logistica, DA 08-organizacion y guías por tipo. Índices/panel coordinados: 59 DA en diez grupos, dos en organización. Sin nuevas carpetas, renumeración o cambios de paquetes/modelos UML. Terminología vigente elemento asociado/proceso asociado preservada cuando proceda. Fuentes RF/DOM/NOM conservan sus estados. Cierre material limitado a DA-059, sin afirmar actualización de otros diagramas de la exportación o de ajustes terminológicos independientes. Ningún pendiente esencial impide comprender el objetivo delimitado; evolución posterior preservará identidad, trazabilidad y responsabilidad documental.

Contraste material cerrado 2026-10-15 con imagen DA-059 — Mantener el Centro de referencia de un Buque(1).jpg y fav(2).xmi corregidos: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation de diagrama/particiones/nodos, pertenencias, extremos y guardas conformes. Documentation del Merge del paso 20 incorporada; nombre del paso 27 íntegro visible. Gestor contiene 1/2/7/13/14; Sistema restantes. Revalida 15/16 antes de aplicar 17. Merge 20 recibe 11/19; Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 conduce a 24/25; cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas. Sin diferencias, duplicados, elementos adicionales, Fork/Join, bucle, espera o interrupción. Revisión visual y estructural independientes, sin correcciones pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad; omisiones y correcciones materiales permanecen como antecedentes. Sin nuevas correcciones o reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: mantener referencia organizativa opcional de un Buque y su evolución histórica. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1/7 concreta Gestor bajo autorización sobre Buque, Centro y actuación pertinentes. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin otros participantes externos confirmados; Buque, Centro, Empresa y titular son sujetos. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Valoración, revalidación y conservación son responsabilidades, no Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 diferencia Actor funcional, identidad de acceso y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 distingue relación organizativa de base CU-059, adscripción CU-050 y asignación CU-011. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Una propuesta acotada; establecer, cambiar o retirar son modalidades del mismo objetivo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No agrupa identidad Buque/Centro, propiedad, base física o actividad efectiva. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Buque existente y referencia/ausencia conocidas, Centro propuesto identificable cuando procede. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Gestor solicita mantener el Centro de referencia de un Buque existente. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencia inicial permite identificar contexto; autorización y suficiencia se verifican en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena contexto, propuesta/admisibilidad, equivalencia, confirmación/revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 distingue ausencia conocida, equivalente completo, retirada y no confirmación. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | Ambigüedad, referencias contradictorias y cambio previo distintos de conservación limitada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: nuevo/equivalente conservado, límites, no confirmación o impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Cuatro resultados derivados de admisibilidad, confirmación y conservación efectiva. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | DOM-003 §§7.9/9.4 directas; SEG/AUD y CEN/CFG referidas desde sus fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-CEN-004 contextual; RF-REC-004 frontera de base. No RF específico de mantenimiento organizativo inventado. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | Procedimiento concretado por CU como decisión trazable de cobertura, sin PRC específico inventado. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Centro de referencia, BuqueBase, propiedad, disponibilidad y actividad mantienen significados distintos. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Histórico funcional independiente de Auditoria, sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica referencia/ausencia y alcance o límites, no confirmación o motivo sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.157–26.160 traza selección, inicio, dos ajustes y cierre material. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Fuentes referidas por aportación sin duplicar íntegramente sus catálogos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Relación organizativa Buque–Centro distinta de Association Gestor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Compartir Buque/Centro o precedencia respecto de base no genera include/extend. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association responde a solicitud/propuesta, confirmación y recepción del resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin repositorio, servicio organizativo, columnas, transacción o rollback impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; histórico sólo como eventual apoyo, sin copia automática. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora identificadores, Actores o soluciones históricas automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión por fuentes actuales sin reconstruir documentación antigua. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-059 justificado por suficiencia/singularidad, equivalencia, confirmación/revalidación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado y reevaluado según DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA explicita recorrido; sin colaboración temporal adicional suficientemente definida ahora. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Buque/Centro/Empresa no se convierten en Actores ni la relación exige clase BuqueCentro. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía prevé reutilizar Use Case en futuras vistas sin duplicación conceptual. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation fuente/guía coincidente; modelo DA conforme tras correcciones de pasos 20/27. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación, no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado; futura materialización diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de 1.0 según ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Centro de referencia y Tipo canónicos; textos UML legibles sin códigos internos. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Desconocimiento esencial impide propuesta; sin pendiente esencial del objetivo delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Buque/Centro y antecedentes organizativos conservan identidad y trazabilidad sin reescribir actividad. |
