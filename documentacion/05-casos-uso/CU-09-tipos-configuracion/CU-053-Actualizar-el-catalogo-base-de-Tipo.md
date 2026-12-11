# CU-053 — Actualizar el catálogo base de Tipo

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-053 — Actualizar el catálogo base de Tipo |
| **Identificador** | CU-053 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Permite al Administrador del Sistema autorizado conservar una actualización posterior del catálogo base de Tipo desde una definición reproducible, evitando duplicación de nodos estándar y preservando identidad, extensiones válidas y referencias históricas dentro del alcance comprobado. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-022 · CU-023 · CU-052 · CU-053 · DA-052 |
| **Dependencias** | RF-CFG-005/006/007 · RN-CFG-001/002/009/010/011/012/013/014 · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §§12.5.2–12.5.7 |
| **Palabras clave** | Tipo, catálogo base, actualización repetible, identidad funcional, ramas, duplicidad contextual, extensiones, elemento asociado, histórico |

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

Conservar una actualización posterior y controlada del catálogo base de Tipo de una instalación existente desde una definición reproducible identificada, evitando duplicación estándar y preservando identidades, extensiones válidas e interpretación histórica.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-09-tipos-configuracion |
| Actor principal | Administrador del Sistema bajo autorización específica para el alcance real de actualización |
| Actores secundarios | Ninguno confirmado |
| Resultados | Catálogo actualizado o equivalente y alcance conservados; límites de conservación; propuesta no confirmada; actualización impedida |

Selección en inventario §26.126 e inicio §26.127. RF-CFG-007 y RN-CFG-011/012 fundamentan actualización posterior reproducible y repetible. CU-000 §9.5 bis respalda responsabilidad administrativa; no se atribuye al Gestor por defecto. El CU concreta solicitud manual, propuesta, confirmación y revalidación: las fuentes respaldan la capacidad y sus límites, sin describir ya ese procedimiento completo. No PRC, aprobador o mecanismo técnico inventados.

## 2. Alcance y fronteras

**Unidad de actuación:** una propuesta coherente de actualización del catálogo base existente desde una definición reproducible, con alcance de ramas, nodos y elementos asociados identificado. Puede incorporar nuevos nodos estándar o ajustar existentes únicamente dentro de políticas y reglas de protección y administración aplicables. No es edición libre de todo Tipo, provisión inicial de una instalación o sucesión automática de actuaciones individuales de CU-022. Precisar qué parte de la definición se propone aplicar y sus dependencias; un subconjunto no evita valorar efectos fuera de él cuando sean esenciales.

**Definición suficiente:** identificar origen funcional, referencia y contenido reproducible de la definición propuesta, derivada de necesidades y elementos asociados vigentes. Recuperar clasificación y descripción general, rama/anclaje, identidades estándar, padre, significado, agrupadores, opciones iniciales y sus descripciones, elementos asociados/campos, política, selección, protección y extensión pertinentes. Orden cuando corresponda. Suficiencia referida al alcance solicitado y dependencias, sin afirmar completado todo el catálogo P2. No inventar definición, política, elemento asociado u opciones para admitir solicitud ni copiar automáticamente taxonomía histórica. Seleccionar definición no equivale a cargar un archivo, importar o elegir una tecnología.

**Identidad y jerarquía:** Tipo único y autorreferenciado, sin Grupo/Subgrupo activos. DOM-003 §12.5.3 adopta codigo como identidad funcional conceptual estable, distinto de clave técnica, profundidad, posición, orden o ruta. Comparar referencias estándar identificadas, pertenencia y significado; no fusionar por etiqueta, deducir identidad mediante parsing de la ruta o fijar formato definitivo del codigo. La referencia utilizada por un elemento asociado identifica nodo concreto en contexto. Identidad ambigua, contradicción semántica, correspondencia incierta o duplicación de la misma referencia estándar impide construir propuesta afirmativamente coherente; no reparar, recodificar, renumerar o fusionar automáticamente. Cambios de alto impacto requieren sus controles; actualización no autoriza reutilizar una identidad con otro significado.

**Etiquetas y duplicidad contextual:** nombre o texto visible no exige unicidad global. «Pendiente» puede ser una hoja distinta de «Estados de Inscripción», otra de «Estados de pago» y otra de «Estados de Factura», con identidades, significados y elementos asociados propios. En cada uno de esos ámbitos no habrá dos opciones «Pendiente» que dupliquen la misma opción. Coincidencia entre ramas distintas no es duplicación ni motivo para fusionarlas. Grupo en estos ejemplos designa rama de Tipo, sin reintroducir clase Grupo. Descripciones explicativas suficientes para interpretar el contexto, aunque compartan palabras. Estos ejemplos ilustran la regla; no declaran creadas esas ramas o cerradas sus opciones. No imponer restricción física de unicidad por nombre o padre: el ámbito funcional se define por rama y contrato, no por un índice técnico anticipado.

**Propuesta e impacto conjunto:** determinar altas y ajustes propuestos y diferencias respecto del estado actual en alcance declarado. Comprobar políticas de rama y reglas aplicables al elemento asociado según RF-CFG-005/006 y RN-CFG-009/010. Origen, protección, editabilidad, disponibilidad y validez contextual son responsabilidades distintas; una actualización base no elude protección ni habilita un nodo indisponible o ajeno al elemento asociado. Diferenciar agrupadores de hojas; admitir otros nodos seleccionables sólo cuando esté previsto. No profundidad universal. Valorar dependencias de padre/rama, referencias actuales e históricas, elementos asociados y particularizaciones pertinentes de Configuracion/Empresa. No sobrescribir extensiones o particularizaciones por omitirlas en la definición estándar. Ausencia de un nodo en la nueva definición no autoriza eliminarlo.

La propuesta conjunta debe ser coherente y admisible dentro de su alcance completo. Un componente o dependencia esencial inadmisible o desconocido impide aplicar esa propuesta; no ejecutar sólo la parte aceptable por defecto. Presentar las diferencias y límites conocidos no acredita admisibilidad. No imponer un bucle por cada nodo, orden técnico de inserciones, transacción, bloqueo o atomicidad física. Propuesta, confirmación, aplicación y conservación permanecen diferenciadas.

**Extensiones y adaptación futura:** conservar extensiones legítimas de instalación o Empresa admitidas por políticas, y referencias que las utilizan. Nuevas hojas o distinciones compatibles podrán incorporarse mediante catálogo y reglas declaradas a selecciones futuras sin cambiar código por cada opción; las opciones iniciales no son enumeración cerrada. Nueva etiqueta no implementa regla, permiso o capacidad funcional. Añadir descendientes a hoja usada exige valorar su selección futura sin reinterpretar hechos anteriores. No hacer seleccionable todo nodo nuevo ni desplazar extensiones válidas al actualizar el estándar. Las descripciones generales de clasificaciones y elementos asociados se distinguen de las de agrupadores/opciones seleccionables.

**Equivalencia y repetición:** comparar definición aplicable, identidades y significado, estructura pertinente, propiedades admitidas, alcance y resultado completo comprobado. Si el catálogo ya satisface la propuesta equivalente, conservar trazabilidad de solicitud y estado verificado sin cambio ficticio o duplicación de nodos estándar. Repetir una actualización no vuelve a crear las mismas referencias estándar. Igual nombre, misma cantidad de nodos o coincidencia parcial no acredita equivalencia completa; una declaración anterior de éxito tampoco sustituye comprobación del estado actual. Etiquetas iguales en ramas diferentes se conservan como nodos distintos. No inventar un identificador técnico de ejecución o historial de versiones completo como requisito universal.

**Confirmación y revalidación:** ante cambios admisibles, presentar definición/referencia, propuesta concreta, diferencias, efectos y alcance de ramas, nodos, elementos asociados y extensiones pertinentes. Administrador confirma o no confirma esa propuesta. Confirmar no aplica todavía ni elude autorización y políticas. No confirmación conserva respuesta sin ejecutar propuesta; no es fallo o reversión. Antes de aplicar, revalidar definición y referencia, catálogo, identidades, políticas, dependencias, usos/elementos asociados, extensiones/particularizaciones pertinentes, alcance y autorización. Cambio relevante o información esencial desconocida impide esa aplicación, sin ampliar alcance, sobrescribir cambios intervenidos o sustituir la propuesta silenciosamente. Sin aprobación externa o espera indefinida impuestas.

**Conservación e histórico:** aplicar únicamente propuesta confirmada y todavía sustentada. Conservar catálogo resultante, nodos/identidades, diferencias y fundamento, definición/alcance pertinentes, extensiones legítimas y valores o referencias necesarios para interpretar hechos anteriores. RN-CFG-001/002/012/013/014 y RN-AUD-001/002/003 exigen conservación funcional independiente de Auditoria y del catálogo actual. No borrar, recalcular, reetiquetar o invalidar hechos históricos; indisponibilidad futura no elimina significado pasado. Referencias suficientes sin copia íntegra o versionado completo obligatorios. Fechas pertinentes con naturaleza y precisión conocidas, sin timestamp universal.

Comprobar resultado realmente conservado e histórico/extensiones exigibles. Parcialidad, fallo o indeterminación esenciales no se presentan como actualización completa o equivalencia acreditada. Comunicar un límite no satisface obligación esencial ni prueba ausencia absoluta de cambios, rollback o reparación automática. Conservar información válida conocida e identificar efectos que requieran otra actuación, sin ejecutarla implícitamente. Una actualización parcial posterior no constituye éxito completo aunque parte de los nodos ya exista.

**Fronteras:** CU-022 administra nodo/propuesta individual; CU-023 cambia asignación de Configuracion; CU-052 particulariza contenido permitido de un perfil. El CU no reasigna perfiles, crea Empresas/Configuracion, edita particularizaciones, define permisos nuevos o modifica hechos académicos/económicos. Compartir contexto no impone include/extend. Provisión inicial, elaboración completa del catálogo/elementos asociados P2, diseño de políticas ausentes y nuevas capacidades conservan objetivos independientes. RF-CFG-007 y DOM-003 §12.5.5 difieren seeds, migraciones, importación, sincronización, estructura persistente y algoritmos a fases posteriores. No iniciar ahora clases, datos o implementación.

## 3. Disparador y precondiciones

Administrador del Sistema solicita actualizar el catálogo base existente desde una definición reproducible por una necesidad administrativa sustentada.

Referencias a instalación/catálogo y definición propuesta permiten iniciar identificación. Existencia, autorización, suficiencia, identidad, políticas, dependencias, alcance y admisibilidad se comprueban durante recorrido; no se presuponen por identidad administrativa. El catálogo completo aún pendiente no se inventa para hacer ejecutable el CU. Solicitud insuficiente se trata expresamente, sin provisión inicial o corrección automática.

## 4. Flujo principal

1. Administrador solicita actualización; Sistema identifica catálogo, definición y alcance inicial y comprueba autorización específica.
2. Sistema recupera definición, estado actual y contexto pertinente; comprueba suficiencia esencial para valorar propuesta.
3. Administrador precisa alcance y fundamento; Sistema compara identidades y diferencias y comprueba coherencia de referencias y duplicidad contextual.
4. Sistema valora conjuntamente políticas, dependencias, elementos asociados, protección, extensiones/particularizaciones pertinentes e histórico; comprueba admisibilidad del conjunto.
5. Sistema distingue equivalencia completa: conserva trazabilidad y alcance verificado sin cambio ficticio cuando corresponda.
6. Ante novedad admisible, Sistema presenta propuesta y efectos; Administrador confirma o no confirma.
7. Si confirma, Sistema revalida definición, catálogo y condiciones pertinentes antes de aplicar. Pérdida de sustento impide aplicar esa propuesta.
8. Sistema aplica actualización sustentada y conserva resultado/fundamento, extensiones e histórico. Reúne resultado modificado/equivalente, comprueba conservación exigible y comunica alcance o límites. No confirmación e impedimento tienen comunicaciones propias.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Autorización ausente o indeterminada | Impedir aplicación; no permiso universal |
| Catálogo existente o definición no identificables, o contexto esencial insuficiente | Impedir sin inventar provisión, políticas o contenido |
| Misma etiqueta en ramas diferentes | Mantener nodos distintos por identidad/contexto; no duplicidad global |
| Dos opciones Pendiente que duplican la misma opción en el mismo ámbito | Impedir propuesta incoherente; no fusionar automáticamente |
| Identidad estándar o significado ambiguos | Esclarecimiento necesario, sin correspondencia por etiqueta/ruta |
| Política, protección o contrato incompatibles | No admitir conjunto ni ejecutar sólo parte aceptable por defecto |
| Extensión válida no recogida por nueva definición estándar | Preservarla; omisión no autoriza borrado |
| Nueva hoja compatible o descendientes de una hoja utilizada | Valorar selección futura y conservar referencias históricas |
| Actualización repetida con resultado completo equivalente | Conservar trazabilidad sin recrear estándar o cambio ficticio |
| Coincidencia parcial o éxito anterior declarado | No equivalencia automática; comprobar resultado actual completo |
| Propuesta no confirmada | Conservar respuesta sin ejecutar; no reversión |
| Cambios relevantes o indeterminación después de confirmar | Impedir aplicación de esa propuesta sin sobrescribir o ampliar |
| Conservación parcial, fallida o indeterminada | Informar alcance conocido y límites, sin completitud o rollback presumidos |

## 6. Postcondiciones e histórico

Ante conservación exigible acreditada, catálogo actualizado o equivalente, definición/alcance, identidades, fundamento, extensiones válidas y referencias históricas pertinentes quedan interpretables. Repetición no duplica nodos estándar; etiquetas iguales entre ramas no se fusionan. Ningún resultado concede permisos nuevos o modifica por sí mismo hechos anteriores.

No confirmación conserva respuesta y no ejecuta propuesta. Impedimento previo conserva motivo permitido sin aplicar actualización solicitada ni reparar automáticamente contexto. Límites de conservación informan lo conocido sin acreditar resultado completo, ausencia absoluta de efectos o reversión. Interpretación histórica no depende exclusivamente de Auditoria o de resolver hoy el catálogo.

## 7. Fuentes y representación UML

RF-CFG-007 y RN-CFG-011/012 fundamentan actualización posterior reproducible/repetible. RF-CFG-005/006 y RN-CFG-009/010 delimita elemento asociado/política; RN-CFG-001/002/013/014 conservación, administración y protección; RN-SEG-001 autorización; RN-AUD-001/002/003 histórico. DOM-003 §§12.5.2–12.5.7 para extensión, identidad, metadatos, catálogo y fronteras. CU-000 §9.5 bis para Actor canónico; CU-022/023/052 como fronteras. Precisión del usuario sobre etiquetas repetidas registrada en inventario §26.126. Estados de RF/RN/DOM se conservan.

Actor principal **Administrador del Sistema**, Use Case **Actualizar el catálogo base de Tipo** y Association sin nombre. Referencia documental fuera de nombre y Documentation. Sin Actores secundarios, include, extend o generalización confirmados. Tipo, catálogo, definición, instalación, Configuracion y elemento asociado son sujetos/contexto, no nuevos Actores.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema autorizado conservar una actualización posterior del catálogo base de Tipo desde una definición reproducible, evitando duplicación de nodos estándar y preservando identidad, extensiones válidas y referencias históricas dentro del alcance comprobado.

**Documentation exacta de la Association Administrador del Sistema → Actualizar el catálogo base de Tipo:**

> Administrador del Sistema solicita y precisa el alcance de una actualización del catálogo base de Tipo, confirma o no confirma la propuesta concreta bajo autorización específica y recibe el resultado conservado o sus límites, sin autorización universal ni sustitución de referencias históricas.

DA-052 aporta recorrido conjunto con controles de identidad/contexto separados de admisibilidad, equivalencia, confirmación, revalidación y conservación. Dos particiones Administrador del Sistema/Sistema. No bucle por nodo: propuesta y dependencias se valoran como conjunto funcional; no se prescribe algoritmo de actualización.

DS evaluado según DS-000 §§5/6.1: la colaboración actualmente sustentada es solicitud, presentación, confirmación y resultado entre Actor y responsabilidad funcional, con valoración conjunta y conservación ordenadas en DA. No se ha definido otra colaboración temporal de responsabilidades que añada información suficiente; no crear lifelines técnicas para justificarla. La ausencia de sistema externo no excluye un DS; reevaluar al precisar mensajes entre responsabilidades o tratamientos parciales que requieran explicación temporal adicional. Sin nuevo identificador reservado. UCD diferido a futura vista temática útil.

Fuente CU en CU-09-tipos-configuracion, DA en 04-tipos-y-configuracion y guías por tipo; rutas completas en preparación e inventario §26.127. Sin nuevas carpetas o cambio de organización UML por documentos de apoyo.

## 8. Aceptación y estado

**Primera consolidación 2026-10-13:** CU-053, DA-052 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Catálogo documental completo y provisión inicial conservan sus pendientes independientes.

Contraste material cerrado con imagen DA-052 — Actualizar el catálogo base de Tipo.jpg y fav(9).xmi: 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación/decisión 15/16 contenidas realmente en Administrador del Sistema; presentación 14, revalidación 17/18 y aplicación 19 en Sistema. Merge 22 recibe 13/21; Merge 28 reúne impedimentos de 4/6/9/11/18. No confirmación sigue 26/27; cuatro comunicaciones 24/25/27/30 llegan al Fin 31. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces y rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales evaluados individualmente con evidencia; comprobación documental diferenciada de materialización futura de CU.

RF-CFG-007 y RN-CFG-011/012 sustenta actualización posterior repetible del catálogo base desde definición reproducible. Su resultado conserva identidad de nodos referenciados, extensiones admitidas e interpretación histórica. El procedimiento administrativo, presentación de propuesta, confirmación y revalidación se concreta en CU-053; no se atribuye al RF un recorrido ya detallado. Provisión inicial y definición documental completa P2 quedan fuera; definición suficiente para el alcance solicitado y dependencias es control del recorrido, sin inventar contenido faltante o copiar taxonomía histórica. Las fuentes permiten incorporar estándares o ajustar elementos sólo dentro de protección y administración aplicables; no edición libre de todo Tipo.

Administrador del Sistema canónico bajo autorización específica RN-SEG-001 para alcance real, con responsabilidad expresa de este CU según CU-000 §9.5 bis. Catálogo, definición, instalación, Tipo, Configuracion y elementos asociados son contexto/sujetos; no Actores, PRC o aprobadores adicionales inventados. CU-022 mantiene actuación individual sobre nodo y excluye actualización masiva; CU-023 cambia asignación; CU-052 particulariza perfil. No include/extend por compartir referencias ni ejecución automática de esos objetivos.

Tipo único y jerárquico autorreferenciado sin Grupo/Subgrupo activos. DOM-003 §§12.5.2–12.5.6 diferencia codigo funcional de clave técnica, profundidad, orden y ruta. No parsing o formato definitivo de codigo impuestos. Comparación por identidad y significado sustentados, sin correspondencia automática por etiqueta o ruta. Identidad ambigua, significado contradictorio o duplicación de la misma referencia estándar impide propuesta coherente; no fusión, recodificación o reparación automática. Repetición verifica resultado actual completo y conserva trazabilidad sin recrear estándares. Coincidencia parcial, cantidad o declaración previa de éxito no acredita equivalencia.

Precisión del usuario conservada: «Pendiente» puede aparecer como hoja distinta en Estados de Inscripción, Estados de pago y Estados de Factura. Cada nodo tiene identidad, significado y elementos asociados propios; coincidencia entre ramas no es duplicidad global. Dentro de cada ámbito de selección no habrá dos opciones que dupliquen la misma opción. La selección refiere nodo/contexto, no sólo texto visible. Ejemplos ilustrativos sin declarar creadas esas ramas ni diseñar restricción física por nombre/padre. Las descripciones explican contexto sin códigos auxiliares. NOM-002 exige reutilizar el mismo concepto UML; no obliga a fusionar conceptos distintos por nombre igual.

RF-CFG-005/006, RN-CFG-009/010/013/014 y DOM-003 mantiene política de rama, protección, origen, editabilidad, disponibilidad y validez contextual diferenciados. Agrupadores y hojas admitidas, nodos con descendientes sólo cuando el contrato lo prevea; no profundidad universal o disponibilidad como permiso. Propuesta conjunta valora dependencias, elementos asociados y particularizaciones pertinentes incluso fuera del subconjunto solicitado cuando sean esenciales. Componente esencial incompatible o desconocido impide aplicar el conjunto; no ejecutar sólo partes aceptables por defecto. Extensión legítima no recogida en definición estándar se conserva; omisión no autoriza borrar. No sobrescribir particularizaciones/asignaciones al actualizar base.

Clasificaciones generales, ramas, elementos asociados/campos, agrupadores y opciones con descripciones diferenciadas. Hojas compatibles futuras incorporables por catálogo/reglas declaradas a selecciones sin código por opción; conjunto inicial abierto. Añadir descendientes a hoja utilizada exige valorar selección futura sin reinterpretar pasado. Etiqueta nueva no implementa regla, permiso o capacidad nueva. Catálogo completo P2 y nuevas funcionalidades mantienen sus responsabilidades documentales.

Ante cambios admisibles, presentar definición/referencia, diferencias, efectos y alcance para confirmación administrativa. No confirmación conserva respuesta sin ejecutar, distinta de fallo o reversión. Confirmar no aplica todavía. Antes de aplicar, revalidar definición, catálogo, identidades, política, dependencias, usos/elementos asociados, extensiones/particularizaciones pertinentes, alcance y autorización. Cambio relevante o indeterminación impide aplicar esa propuesta, sin ampliar alcance, sustituirla o sobrescribir cambios intervenidos. Propuesta y dependencias se valoran funcionalmente como conjunto, sin bucle por nodo, espera, bloqueo, atomicidad física o algoritmo técnico impuestos.

RN-CFG-001/002/012/013/014 y RN-AUD-001/002/003 preserva identidad, fundamento, extensiones e histórico funcional independiente de Auditoria y catálogo actual. Referencias/valores suficientes sin copiar o versionar íntegramente por obligación universal. Fechas con naturaleza y precisión pertinente, sin timestamp universal. Propuesta, confirmación, aplicación y conservación distinguidas; verificar resultado realmente conservado. Parcialidad, fallo o indeterminación no acredita actualización completa; informar un límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. No borrar, recalcular, reetiquetar o invalidar hechos históricos; identificar efectos sin ejecutar otras actuaciones.

DA-052 conserva ocho decisiones, dos Merge y cuatro resultados terminales. Guía de 31 pasos con Documentation exacta junto al elemento y 38 conexiones al disponer de extremos, por referencia auxiliar y nombre completo. Códigos fuera de nombres/descripciones UML. Criterio DA 25 conforme por no confirmación voluntaria separada de fallo/impedimento, sin reversión de contenido aplicado. Sin Fork/Join, interrupción o notas UML que evaluar. Revisión visual y XMI cerradas, sin ajustes de modelo.

DS reevaluado según DS-000 §§5/6.1: solicitud, presentación, confirmación y resultado entre Actor y responsabilidad funcional, con comparación, valoración conjunta y conservación ordenadas en DA. No colaboración temporal adicional suficientemente definida ahora; no crear lifelines técnicas para justificar otro diagrama. Ausencia de sistema externo no excluye DS. Reevaluar ante responsabilidades/mensajes o tratamiento parcial que aporte explicación temporal adicional; sin nuevo identificador. Guía CU revisada documentalmente con Actor, Use Case, Association y Documentation coincidentes, sin acreditar su materialización futura.

Rutas comprobadas: CU-09-tipos-configuracion, DA 04-tipos-y-configuracion, guías por tipo. Índices y panel coordinados: 52 DA en ocho grupos, cuatro en tipos/configuración. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierres anteriores y fuentes responsables conservados; sin nueva carpeta, renumeración, agrupamientos, clases, datos o implementación. Fuera provisión inicial, catálogo completo P2, políticas ausentes, edición/asignación de perfiles, permisos o capacidades nuevos y hechos académicos/económicos. Ningún pendiente esencial impide comprender el objetivo delimitado.

Contraste material cerrado con imagen DA-052 — Actualizar el catálogo base de Tipo.jpg y fav(9).xmi: 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación/decisión 15/16 contenidas realmente en Administrador del Sistema; presentación 14, revalidación 17/18 y aplicación 19 en Sistema. Merge 22 recibe 13/21; Merge 28 reúne impedimentos de 4/6/9/11/18. No confirmación sigue 26/27; cuatro comunicaciones 24/25/27/30 llegan al Fin 31. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de esta unidad; registros materiales permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Actualización documental sin reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar actualización posterior del catálogo base desde definición reproducible. |
| 2 | existe un actor externo justificable; | Conforme | Administrador del Sistema externo canónico; responsabilidad administrativa atribuida expresamente. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 y §7 identifican Administrador bajo autorización específica del alcance real. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin otro participante externo confirmado; definición y catálogo son contexto. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Comparación, admisibilidad y conservación son responsabilidades de Sistema, no Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 diferencia identidad administrativa, autorización y sujetos del dominio. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa actualización base de nodo individual CU-022, asignación CU-023 y particularización CU-052. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Altas/ajustes son modalidades del resultado conjunto; no CU por nodo o propiedad. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Excluye provisión inicial, catálogo documental completo y edición de perfiles. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Catálogo existente, definición reproducible y alcance/dependencias identificados. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud administrativa de actualización posterior sustentada. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencias iniciales permiten identificación; autorización y suficiencia se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena contexto, identidades, admisibilidad conjunta, equivalencia, confirmación, aplicación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 contempla etiquetas entre ramas, extensiones, repetición equivalente y cambios permitidos. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 separa conflicto de identidad/admisibilidad, no confirmación y conservación limitada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia resultado actualizado/equivalente conservado, límites, no confirmación e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Resultados derivan de admisibilidad, confirmación y conservación real. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 refiere RN-CFG-001/002/009/010/011/012/013/014, RN-SEG-001 y RN-AUD-001/002/003. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-CFG-007 respalda capacidad; RF-CFG-005/006 delimita elemento asociado y política. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | No PRC artificial ni procedimiento ya atribuido literalmente al RF. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Tipo único autorreferenciado; codigo funcional distinto de nombre/ruta y clave técnica. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Histórico funcional independiente de Auditoria; sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 informa resultado, alcance y motivo permitido; sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.126–26.128 traza selección, inicio y cierre material. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 explica aportación de fuentes sin copiar catálogos RF/RN/DOM completos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Referencias y jerarquía Tipo distintas de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe relación include definida que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe relación extend definida que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Orden administrativo no impone include/extend entre CU-022/023/052/053. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association justificada por solicitud, precisión de alcance, confirmación y resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin seeds, migraciones, importación, algoritmo, índice físico o transacción impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes responsables; histórico sólo como eventual apoyo, sin copia automática. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No traslada identificadores, actores o taxonomías históricos automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | El CU se comprende con documentación vigente y ejemplos contextualizados. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-052 justificado por identidad, admisibilidad conjunta, equivalencia y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado según DS-000 §§5/6.1 y reevaluado después de materialización. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA explica recorrido; no colaboración temporal adicional suficientemente definida ahora. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No representa cada nodo del catálogo, elemento asociado o propiedad como elemento UML independiente. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Administrador del Sistema y su Documentation canónica. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige crear/reutilizar Use Case y Association sin duplicar en futuras vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association coincide en guía; DA material coincide con fuente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación: no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado; guía futura diferenciada de fuente consolidada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de 1.0 según ARQ-000/NOM-001. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Tipo, identidad, rama y elemento asociado canónicos; referencias auxiliares fuera de textos UML. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Contexto insuficiente impide aplicación; catálogo completo P2 no es pendiente esencial del recorrido delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Conserva identidad, definición/alcance, fundamento, extensiones e histórico para evolución posterior. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.
