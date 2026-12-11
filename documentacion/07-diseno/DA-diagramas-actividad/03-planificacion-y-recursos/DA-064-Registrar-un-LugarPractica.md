# DA-064 — Registrar un LugarPractica

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-064 — Registrar un LugarPractica.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-064 — Registrar un LugarPractica |
| **Identificador** | DA-064 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-10-15 |
| **Descripción** | Representa el registro de un lugar de práctica mediante autorización, suficiencia, identidad funcional, admisibilidad, equivalencia, revalidación y conservación, sin crear localizaciones específicas innecesarias cuando basta el Centro ni acreditar adecuación universal o utilización efectiva. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-004 · PRC-011 · CU-009 · CU-011 · CU-014 · CU-055 · CU-056 · CU-057 · CU-058 · CU-064 · CU-065 · DA-064 · DC-022 |
| **Dependencias** | DOM-001 LugarPractica/§5.6 · DOM-003 §§3.7/9.11/9.12 · RF-CEN-004/RN-CEN-004/006 · RN-PRA-018 · RF-CEN-005/RN-CEN-005 como frontera de adecuación contextual · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | LugarPractica, localización específica, Centro, identidad funcional, reutilización, equivalencia, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones, convergencias y fronteras](#3-decisiones-convergencias-y-fronteras)
- [4. Estado y comprobación para construcción](#4-estado-y-comprobación-para-construcción)
  - [4.1. Revisión material y conexiones terminales pendientes](#41-revisión-material-y-conexiones-terminales-pendientes)
  - [4.2. Correcciones confirmadas y cierre material](#42-correcciones-confirmadas-y-cierre-material)
- [5. Revisión formal y global y primera consolidación](#5-revisión-formal-y-global-y-primera-consolidación)
  - [5.1. Criterios de DA-000 §19](#51-criterios-de-da-000-19)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-065](../../../05-casos-uso/CU-08-recursos-logistica/CU-065-Registrar-un-LugarPractica.md). Registro autónomo de identidad reutilizable, sin una realización concreta obligatoria.

**Documentation exacta del diagrama:**

> Representa el registro de un lugar de práctica mediante autorización, suficiencia, identidad funcional, admisibilidad, equivalencia, revalidación y conservación, sin crear localizaciones específicas innecesarias cuando basta el Centro ni acreditar adecuación universal o utilización efectiva.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa el registro de una localización funcional específica de práctica bajo autorización concreta, sin decidir aptitud universal, asignación, reserva o utilización efectiva.

**Partición Sistema — Documentation exacta:**

> Representa identificación del ámbito, recuperación de referencias, contraste de identidad, suficiencia y necesidad funcional del registro específico, admisibilidad, equivalencia, revalidación y conservación del lugar y su histórico.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation funcionales. Toda salida de decisión tiene su guarda; restantes Control Flows sin nombre ni guarda.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia el registro de una identidad funcional reutilizable de lugar de práctica bajo contexto de gestión verificable. | N02 — Solicitar registro de lugar de práctica |
| N02 | Gestor · Action | Solicitar registro de lugar de práctica | Solicita conservar una identidad funcional de lugar de práctica sin asignarla a una actividad, acreditar su aptitud universal o registrar utilización efectiva. | N03 — Identificar ámbito y contexto del lugar |
| N03 | Sistema · Action | Identificar ámbito y contexto del lugar | Identifica contexto y alcance real del registro para comprobar autorización específica, sin imponer pertenencia a Empresa o Centro ni acceso general entre Empresas. | N04 — ¿Está autorizado registrar el lugar en este ámbito? |
| N04 | Sistema · Decision Node | ¿Está autorizado registrar el lugar en este ámbito? | Distingue autorización efectiva para registrar en el alcance concreto de ausencia o indeterminación, sin deducir permiso universal por el papel de gestión. | [sí] N05 — Precisar lugar, función específica y alcance; [no] N23 — Reunir impedimentos de registro del lugar |
| N05 | Gestor · Action | Precisar lugar, función específica y alcance | Precisa identidad funcional, localización o referencias significativas, función específica e información pertinente al alcance, sin exigir Acta o realización previas ni afirmar aptitud universal. | N06 — Recuperar reglas, referencias y lugares existentes |
| N06 | Sistema · Action | Recuperar reglas, referencias y lugares existentes | Recupera reglas, referencias y lugares existentes en el alcance permitido, diferenciando ausencia conocida de información esencial desconocida sin revelar datos ajenos. | N07 — ¿Es suficiente el contexto de registro del lugar? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de registro del lugar? | Comprueba información esencial para distinguir, localizar o referenciar el lugar e interpretar su función específica y alcance, sin imponer campos universales o suplir desconocimiento con suposiciones. | [sí] N08 — Contrastar identidad funcional y antecedentes del lugar; [no] N23 — Reunir impedimentos de registro del lugar |
| N08 | Sistema · Action | Contrastar identidad funcional y antecedentes del lugar | Contrasta identidad, contexto y referencias con antecedentes; diferencia homónimos y coincidencia física con Centro, lugar de examen o base de Buque sin fusionar sus funciones. | N09 — ¿Es inequívoca la identidad funcional del lugar? |
| N09 | Sistema · Decision Node | ¿Es inequívoca la identidad funcional del lugar? | Comprueba identidad funcional suficientemente distinguible; coincidencia de nombre o dirección no acredita identidad y ambigüedad esencial impide crear una identidad ficticia. | [sí] N10 — Valorar necesidad específica y admisibilidad del registro; [no] N23 — Reunir impedimentos de registro del lugar |
| N10 | Sistema · Action | Valorar necesidad específica y admisibilidad del registro | Valora necesidad funcional de localización propia y suficiencia conjunta como alta nueva o equivalente completo, sin crear subdivisiones internas innecesarias del Centro, eludir mantenimiento o certificar un uso concreto. | N11 — ¿Es admisible registrar el lugar específico? |
| N11 | Sistema · Decision Node | ¿Es admisible registrar el lugar específico? | Comprueba propuesta permitida y suficiente de identidad específica; subdivisión innecesaria del Centro, identidad existente que requiere mantenimiento o incertidumbre esencial impide registrar sin duplicar o sobrescribir. | [sí] N12 — ¿Ya está conservado un lugar equivalente completo?; [no] N23 — Reunir impedimentos de registro del lugar |
| N12 | Sistema · Decision Node | ¿Ya está conservado un lugar equivalente completo? | Comprueba misma identidad funcional, contexto, información, referencias significativas y alcance realmente conservados; etiqueta coincidente o antecedente incompleto no acredita equivalencia completa. | [sí] N13 — Conservar trazabilidad de lugar equivalente; [no] N14 — Revalidar lugar y alcance antes del registro |
| N13 | Sistema · Action | Conservar trazabilidad de lugar equivalente | Conserva solicitud y equivalencia completas en el alcance permitido sin duplicar o reactivar identidades ni asignar el lugar a nuevas actividades. | N19 — Reunir lugar nuevo o equivalente |
| N14 | Sistema · Action | Revalidar lugar y alcance antes del registro | Antes de crear, comprueba identidad, necesidad funcional específica, información y referencias, antecedentes, autorización y alcance actuales sin sobrescribir cambios intervenidos. | N15 — ¿Sigue siendo admisible crear el lugar propuesto? |
| N15 | Sistema · Decision Node | ¿Sigue siendo admisible crear el lugar propuesto? | Comprueba continuidad de propuesta nueva; equivalente surgido, cambio esencial o indeterminación impide la propuesta anterior sin duplicar, modificar otra identidad o ampliar alcance silenciosamente. | [sí] N16 — Registrar nueva identidad funcional de lugar de práctica; [no] N23 — Reunir impedimentos de registro del lugar |
| N16 | Sistema · Action | Registrar nueva identidad funcional de lugar de práctica | Registra una identidad funcional nueva y reutilizable de lugar de práctica, distinta de Centro, lugar de examen y base de Buque, sin crear un lugar por cada realización ni registrar asignación o uso efectivo. | N17 — Conservar información, procedencia y alcance del lugar |
| N17 | Sistema · Action | Conservar información, procedencia y alcance del lugar | Conserva información, referencias significativas, procedencia y alcance exigibles sin presentar recepción de datos o información esencial incompleta como registro completo o aptitud universal. | N18 — Preservar identidades y usos históricos anteriores |
| N18 | Sistema · Action | Preservar identidades y usos históricos anteriores | Preserva identidades y referencias históricas exigibles independientemente de Auditoria, sin modificar lugares existentes, planificaciones, realizaciones, tramos, participaciones o Resultados desde el alta actual. | N19 — Reunir lugar nuevo o equivalente |
| N19 | Sistema · Merge Node | Reunir lugar nuevo o equivalente | Reúne registro nuevo o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible. | N20 — ¿Se ha conservado el alcance exigible del lugar? |
| N20 | Sistema · Decision Node | ¿Se ha conservado el alcance exigible del lugar? | Comprueba identidad funcional, información y referencias, procedencia, alcance e histórico o trazabilidad exigibles, diferenciando completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N21 — Comunicar lugar y alcance conservados; [no] N22 — Comunicar límites de conservación del lugar |
| N21 | Sistema · Action | Comunicar lugar y alcance conservados | Comunica identidad nueva o equivalente y alcance realmente conservados en el contexto permitido, sin afirmar aptitud universal, disponibilidad, reserva, asignación, comunicación administrativa o uso efectivo. | N26 — Fin |
| N22 | Sistema · Action | Comunicar límites de conservación del lugar | Comunica alcance conocido y límites esenciales sin afirmar registro completo, ausencia absoluta de efectos, reversión o reparación automáticas. | N26 — Fin |
| N23 | Sistema · Merge Node | Reunir impedimentos de registro del lugar | Reúne falta de autorización, contexto insuficiente, identidad ambigua, registro específico inadmisible o pérdida de sustento antes de crear como alternativas previas al registro. | N24 — Conservar motivo de registro de lugar impedido |
| N24 | Sistema · Action | Conservar motivo de registro de lugar impedido | Conserva motivo y trazabilidad permitidos sin crear localización específica innecesaria o identidad ficticia, completar, corregir, fusionar o reparar lugares existentes ni cambiar usos anteriores. | N25 — Comunicar registro de lugar impedido |
| N25 | Sistema · Action | Comunicar registro de lugar impedido | Comunica impedimento y límites permitidos sin revelar información ajena ni atribuir identidad nueva conservada, aptitud, asignación o utilización no realizadas. | N26 — Fin |
| N26 | Sistema · Activity Final Node | Fin | Finaliza con identidad nueva o equivalente y alcance conservados, límites de conservación o registro impedido, sin extender el resultado a adecuación para una práctica, asignación o utilización efectiva. | Sin salida |

## 3. Decisiones, convergencias y fronteras

Siete decisiones: autorización, suficiencia, identidad inequívoca, admisibilidad del registro específico, equivalencia completa, continuidad antes de crear y conservación exigible. La necesidad funcional de localización propia se valora en N10/N11 y se revalida en N14/N15; no se crea una rama de alta automática de aulas o salas. Si Centro basta y no existe una identidad específica justificada, la propuesta de alta se impide sin afirmar que falte ubicación.

Gestor contiene Inicio/solicitud/precisión 1/2/5; Sistema restantes. Revalidación 14/15 antes de registro 16. Merge 19 recibe equivalente/nuevo desde 13/18; Merge 23 reúne cinco impedimentos desde 4/7/9/11/15. Tres comunicaciones 21/22/25 alcanzan Fin 26. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera, cancelación, no confirmación o interrupción definidos.

Solicitud/precisión expresa voluntad de alta sin una confirmación independiente: no sustituye identidad conservada ni decide asignación o uso. Nueva propuesta tras cambio esencial requiere valoración propia. La falta de confirmación independiente no elimina controles o revalidación.

Identidad nueva o equivalente no demuestra aptitud universal o utilización efectiva. Registrar no cambia previsiones, asignaciones, lugares comunicados o efectivos, ActaPractica, TramoActaPractica, participaciones o Resultados anteriores. Fuente CU §§2/7 conserva fronteras y trazabilidad con DOM/RF/RN/PRC/DC; no se recupera ActaLugarPractica histórica ni se cambia la multiplicidad ordinaria de localización.

## 4. Estado y comprobación para construcción

**0.1 — En elaboración.** Grafo documental previsto: 26 nodos, dos particiones, 32 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. En la definición canónica todos los nodos son alcanzables desde Inicio y los recorridos tienen salida terminal. Tabla canónica y guía coincidentes; construcción recibida y correcciones terminales confirmadas según §4.2.

**Primera consolidación 2026-10-15:** CU-065, DA-064 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste en futura vista temática pendientes. Sin correcciones materiales pendientes en DA-064 ni nuevo DS.

### 4.1. Revisión material y conexiones terminales pendientes

**Revisión material 2026-10-15:** imagen DA-064 — Registrar un LugarPractica.jpg y fav(6).xmi de esta entrega. Confirmados 26 nodos, dos particiones, siete Decision Nodes, dos Merge Nodes y catorce guardas conformes. Nombres, tipos de representación, Documentation exacta de diagrama/particiones/todos los nodos, pertenencias y extremos presentes coinciden con fuente y guía. Flujos sin nombre, sin elementos funcionales adicionales o duplicados. Hay **30 Control Flows de los 32 previstos**: faltan dos conexiones terminales.

**Correcciones pendientes en Visual Paradigm — paso 26 de la guía:**

| Origen | Destino | Tipo UML | Nombre | Guarda |
| --- | --- | --- | --- | --- |
| N22 — Comunicar límites de conservación del lugar | N26 — Fin | Control Flow | Sin nombre | Sin guarda |
| N25 — Comunicar registro de lugar impedido | N26 — Fin | Control Flow | Sin nombre | Sin guarda |

Crear únicamente esas dos conexiones. N21 — Comunicar lugar y alcance conservados → N26 — Fin ya existe y es correcto; conservarlo. No crear otro Fin, decisiones, Merge o guardas ni modificar nombres o Documentation. Total resultante previsto: 32 flujos. Proximidad gráfica no sustituye conexiones.

**Revisión visual independiente:** imagen accesible y revisada pese al aviso inicial de ruta local. Nombres íntegros, catorce guardas visibles, recorridos presentes legibles y cruces diferenciados de convergencias. Confirma ausencia de ambas conexiones terminales, sin otros ajustes visuales detectados. El aviso no constituye un defecto del diagrama.

Gestor contiene Inicio/solicitud/precisión 1/2/5; Sistema restantes. Necesidad/admisibilidad 10/11, revalidación 14/15 antes de registro 16. Merge 19 recibe 13/18 y Merge 23 cinco impedimentos desde 4/7/9/11/15. Única comunicación conectada a Fin: paso 21; pasos 22 y 25 sin salida hasta corregir. No se afirma que todos los recorridos alcancen Fin en esta exportación. Inicio sin entrada, Fin sin salida y cada Action con una entrada; restantes flujos/guardas conformes. Sin Fork/Join, bucle, espera, cancelación o interrupción definidos.

Se mantienen identidad específica reutilizable, Centro como referencia habitual sin lugares ficticios, equivalencia completa, revalidación y conservación efectiva. Registro no acredita aptitud universal, disponibilidad, reserva, asignación, comunicación administrativa o uso efectivo ni cambia usos previos. No hay cambio funcional para acomodar la omisión: ambos flujos ya están definidos en fuente y guía.

**Estado:** CU-065, DA-064 y guías mantienen 0.1 En elaboración. Pendientes imagen y XMI actualizados que confirmen los dos flujos; después cierre material, revisión formal/global y fase En revisión antes de primera consolidación. Guía CU con materialización futura independiente; DS evaluado sin nuevo identificador. Conformidad limitada a DA-064, no al conjunto de diagramas de fav(6).xmi. Adjuntos conservados sin modificación; sufijo automático del XMI no es error documental.

### 4.2. Correcciones confirmadas y cierre material

**Contraste material cerrado 2026-10-15:** nueva imagen DA-064 — Registrar un LugarPractica(1).jpg y fav(7).xmi de esta entrega. Ambos confirman las dos conexiones que faltaban: N22 — Comunicar límites de conservación del lugar → N26 — Fin y N25 — Comunicar registro de lugar impedido → N26 — Fin. Son Control Flows sin nombre ni guarda; N21 — Comunicar lugar y alcance conservados → N26 — Fin permanece correcto. Queda resuelto el pendiente de §26.184.

El contraste completo de la nueva exportación, no sólo de los dos flujos, confirma **26 nodos, dos particiones, 32 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas**. Nombres, tipos de representación, Documentation exacta del diagrama, particiones y todos los nodos, pertenencias, extremos y guardas coinciden con fuente y guía. Flujos sin nombre, sin conexiones adicionales o duplicadas. Las dos comunicaciones antes sin salida alcanzan ahora el mismo Fin; todos los recorridos canónicos quedan completos.

Revisión visual independiente: imagen accesible y revisada pese al aviso inicial de ruta local. Nombres íntegros, catorce guardas visibles, recorridos legibles y conexiones de las tres comunicaciones finales reconocibles. Cruces diferenciados de convergencias, sin ajustes de tamaño o trazado pendientes. El sufijo automático del archivo no es error documental.

Gestor contiene Inicio/solicitud/precisión 1/2/5; Sistema restantes. Necesidad específica/admisibilidad 10/11, revalidación 14/15 antes de registro 16. Merge 19 recibe 13/18 y Merge 23 cinco impedimentos desde 4/7/9/11/15. Comunicaciones 21/22/25 alcanzan Fin 26. Cada Action tiene una entrada y una salida, Inicio sin entrada y Fin sin salida. Sólo salidas de decisiones con guardas; precisión hacia recuperación y recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera, cancelación, no confirmación o interrupción definidos.

Se conserva identidad funcional específica reutilizable y Centro como referencia habitual sin lugares ficticios. Equivalencia completa, revalidación y conservación efectiva se distinguen de solicitud o intento; registro no acredita aptitud universal, disponibilidad, reserva, asignación, comunicación administrativa o utilización efectiva. Histórico independiente de Auditoria y usos anteriores preservados. Ningún cambio funcional para acomodar las correcciones materiales; fuente y guía ya contenían los flujos.

**Estado:** CU-065, DA-064 y guías mantienen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión guardada y primera consolidación. Guía CU con materialización/contraste en futura vista temática independiente. DS evaluado sin nuevo identificador. Conformidad limitada a DA-064, no a otros diagramas de la exportación. Adjuntos conservados sin modificación. Este cierre sustituye los pendientes materiales anteriores, que se conservan como antecedentes.

## 5. Revisión formal y global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. CU-065, DA-064 y guía DA se guardaron previamente en 0.1 En revisión, diferenciando esta fase de la primera consolidación. Criterios literales con evidencia individual; no se presenta la revisión documental del CU como materialización futura ya realizada.

Comprobados propósito, alcance, estructura, coherencia interna y entre CU/DA/guías, fuentes responsables, referencias, rutas y enlaces afectados, dependencias, terminología, ejemplos, fechas, versiones, estados, trazabilidad y pendientes. Identidad específica reutilizable fundamentada en DOM-001 LugarPractica/§5.6, DOM-003 §§9.11/9.12 y DC-022. RF-CEN-004/RN-CEN-004/006 separa funciones físicas coincidentes; RF-CEN-005/RN-CEN-005 regula adecuación de uso y no se presenta como requisito expreso de alta. RN-PRA-018 y PRC-004 §§7.9/8.8 mantiene Centro como referencia habitual. RF-000 y DOM-002 conservan su estado 0.9 En revisión; la consolidación de esta unidad no modifica sus estados ni cierra globalmente esas familias.

Una propuesta de identidad funcional específica con información, localización o referencias, función y alcance suficientes. El registro autónomo puede preceder a Acta, ActaPractica o TramoActaPractica concretos. Centro suficiente no obliga a crear aulas/salas o identidades ficticias; una localización propia exige necesidad funcional distinguible. No pertenencia organizativa, titularidad jurídica, dirección postal, coordenadas, aforo, código global o conjunto universal de campos inferidos. Son posibles naturalezas marítimas, portuarias, terrestres, temporales o externas sustentadas por contexto, sin lista cerrada ni subclases anticipadas.

Gestor canónico bajo RN-SEG-001 para actuación y alcance real; papel de gestión no concede permiso universal o acceso entre todas las Empresas. Lugares, Centro, Practica, Buque o Administración son sujetos/fuentes sin interacción externa directa representada. Información sólo consultada o comunicada dentro del ámbito permitido. No segundo aprobador, Administrador obligatorio, servicio geográfico, proveedor o portal inventados.

Información esencial suficiente antes de contrastar identidad; nombre, dirección o coincidencia física no prueban identidad funcional. Equivalencia completa requiere identidad, contexto, información/referencias y alcance realmente conservados. Identidad existente incompleta, antigua o distinta requiere mantenimiento responsable, sin duplicación, corrección, reactivación o fusión silenciosas. Revalidación N14/N15 precede creación N16: cambio esencial, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir ni ampliar alcance.

Tipo sólo cuando proceda conforme a RF-CFG-005/RN-CFG-009: significado general, rama/anclaje y opciones admitidas, agrupadores/hojas según reglas aplicables al elemento asociado. Sin ramas, códigos, niveles, obligatoriedad o catálogo histórico fijos. Etiquetas iguales entre ramas conservan identidad contextual; opciones compatibles ampliables por catálogo/reglas sin código por etiqueta. No nueva capacidad funcional por añadir una denominación. Catálogo documental completo y políticas generales mantienen seguimiento independiente.

CU-009 conserva preparación, CU-011/PRC-011 asignación y CU-014/PRC-004 realización y ubicación aplicables. Registrar no extrae ni sustituye sus pasos ni les impone include/extend universal. CU-064 conserva lugar de examen y CU-055/056/057/058 sus objetivos documentales, localización y contacto autónomos. Contactos múltiples mediante modelo transversal, sin imponer contacto único o los tres mecanismos; datos conservados no acreditan consentimiento o autorización de comunicación. El registro no decide disponibilidad, reserva, asignación, comunicación administrativa o utilización efectiva ni sustituye validación para una actividad concreta.

DOM-003 §9.12, RN-PRA-018 y DC-022 preserva ActaPractica con cero o un LugarPractica específico y TramoActaPractica opcional cuando hay identidad/histórico internos necesarios. No convertir relación ordinaria en N:M ni imponer tramos. IFH §§10.7/10.8 y fuentes H2 de migracion-v2 conservan intención histórica de reutilización como apoyo. DC-022 §7.8 confirma que no se recupera ActaLugarPractica. No importar claves, índices, actores o ramas históricas como autoridad. El comportamiento activo se comprende sin reconstruir aquellos documentos.

Solicitud/precisión expresa voluntad de alta; no se añade confirmación independiente porque no se sustituye identidad conservada ni se decide asignación o uso. La ausencia de ese recorrido no elimina controles o revalidación. No cancelación, no confirmación, bucle, espera o interrupción definidos. Propuesta, registro y conservación efectiva diferenciados. Parcialidad/fallo/indeterminación esencial no acredita completitud, ausencia absoluta de efectos o reversión; comunicar límites no suple una obligación esencial. Conservar lo válido conocido y un fallo de comunicación no borra conservación válida. RN-AUD-001/002 mantiene histórico funcional independiente de Auditoria y RN-AUD-003 trazabilidad pertinente; usos anteriores y Resultados no se reescriben.

DA-064 y guía coinciden en 26 nodos, dos particiones, 32 flujos y catorce guardas. Gestor 1/2/5; Sistema restantes. Necesidad/admisibilidad N10/N11 y revalidación N14/N15 antes de N16. Merge N19 recibe N13/N18 y Merge N23 cinco impedimentos; comunicaciones N21/N22/N25 alcanzan Fin N26. Fuente/guía con Documentation exacta junto a cada elemento y conexiones creadas con extremos disponibles, identificados por código auxiliar y nombre completo. Sólo decisiones tienen guardas; precisión hacia recuperación y recuperación hacia suficiencia sin guarda. Sin Fork/Join o sincronización artificial.

Se conserva el contraste material cerrado en §26.185 y DA-064 §4.2 con imagen DA-064 — Registrar un LugarPractica(1).jpg y fav(7).xmi, revisados de forma independiente. Incluye las dos conexiones terminales corregidas, las restantes conexiones y todos los nombres/Documentation, tipos y pertenencias, sin diferencias pendientes. Esta revisión formal no modifica el comportamiento ni los textos UML y no exige reconstruir el diagrama o aportar nuevos adjuntos. Conformidad limitada a esta unidad, sin extenderla al resto del XMI.

DS reevaluado según DS-000 §§5/6.1: controles y conservación ya ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. Ausencia de sistema externo no excluye DS; reevaluar cuando existan mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU revisada documentalmente, Gestor/Use Case/Association y Documentation conformes; materialización y contraste en futura vista temática siguen pendientes, sin UCD individual aislado.

Rutas CU-08-recursos-logistica y DA 03-planificacion-y-recursos verificadas, guías por tipo e índices coordinados: 65 CU y 64 DA, diez grupos DA y seis en planificación/recursos. Sin cambio de carpetas o paquetes/modelos UML por consolidar. Ningún pendiente esencial impide comprender el objetivo delimitado. Mantenimiento restante de lugares, catálogo completo de Tipo, ajustes terminológicos de otros diagramas, materialización futura CU y pausa de DC-031 conservan seguimiento propio. No se inicia implementación técnica.

### 5.1. Criterios de DA-000 §19

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: suficiencia, identidad específica, necesidad/admisibilidad, equivalencia, revalidación y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1: CU-065 enlazado como fuente canónica. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera/§1 y CU §7: dominio, reglas y requisitos contextuales identificados. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | CU §7: histórico IFH/H2 contrastado con DOM y DC-022; no recupera ActaLugarPractica. |
| 5 | su nivel de representación está declarado; | Conforme | §1: nivel funcional o conceptual declarado. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: responsabilidades funcionales, sin solución técnica anticipada. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: 26 nodos con nombre y significado definidos. |
| 8 | la granularidad resulta coherente; | Conforme | §§2/3: acciones relevantes, siete decisiones y dos convergencias sin objetivos ajenos. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: Documentation exacta de cada Action. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía: Documentation junto a cada elemento en su paso de creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §§2/3: siete decisiones reales; N10/N11 valora necesidad/admisibilidad de la identidad específica. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2/7: RN-PRA-018, DOM-003 §§9.11/9.12 y DC-022 sustentan Centro suficiente y localización propia cuando se necesita. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2: siete pares sí/no; no incluye indeterminación como resultado afirmativo. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N26 sólo referencias auxiliares; nombres y Documentation funcionales sin códigos. |
| 15 | las alternativas relevantes están representadas; | Conforme | §2: nuevo, equivalente, impedimento y límites tienen recorrido. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | N19 reúne N13/N18 y N23 reúne cinco impedimentos alternativos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia definida; no hay Fork/Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: Merge de alternativas, sin sincronización implícita. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | §3: sin concurrencia ni mecanismo técnico impuesto. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §1 y §2: Gestor 1/2/5; Sistema los demás nodos. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1: particiones expresan responsabilidades, no clases. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU paso 1 ordena reutilizar Gestor canónico; su materialización futura no se acredita con el DA. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | §§1–3: sólo Gestor/Sistema; sin servicios, clases u organismos participantes inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | N23/N24/N25 conserva impedimentos, incluida localización innecesaria; N20/N22 trata conservación incompleta. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | CU §4: sin cancelación o no confirmación independiente definidas; no se inventa ese recorrido. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción funcional definida; N26 finaliza recorridos ordinarios. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | N21/N22/N25 permiten derivar resultado según recorrido. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | N20 diferencia intento/registro y conservación exigible. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | N14/N15 revalida antes de N16; N20 comprueba conservación posterior sin suponer éxito. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | CU §6 y N22: fallo/indeterminación no acredita completitud o reversión; fallo de comunicación no borra conservación válida. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | §§1–3: sin bloqueo, transacción, controlador o persistencia anticipados. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Fuente CU-065 §§1/7 y referencias DOM/RF/RN/PRC/DC suficientes; DS reevaluado sin identificador. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 26 pasos con tipo, nombre, partición, Documentation y 32 conexiones con extremos completos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía en bloques amplios 1–9/10–19/20–26 y revisión material en §§4.1/4.2. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §4.2: imagen corregida revisada, nombres íntegros, recorridos legibles y tres comunicaciones conectadas a Fin. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No se utilizan notas UML como sustituto de comportamiento. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §4.2: fav(7).xmi confirma nodos, tipos, Documentation, pertenencias, 32 flujos y 14 guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §4.2: imagen DA-064 — Registrar un LugarPractica(1).jpg revisada de forma independiente al XMI. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Tabla §2, guía y contraste cerrado en §4.2 representan el mismo comportamiento. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §4.2 e inventario §26.185: imagen/XMI identificados como evidencia de materialización, subordinados a fuente. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §§2/3: bifurcaciones, convergencias y responsabilidades más claras que sólo prosa. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Cabecera/ruta y README: DA-064 estable en 03-planificacion-y-recursos. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | README DA e inventario §26.186 coordinan existencia, versión y estado. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
