# CU-057 — Registrar un Enlace de localización

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-057 — Registrar un Enlace de localización |
| **Identificador** | CU-057 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-14 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Permite al Gestor autorizado conservar un Enlace de localización clasificado por su función para un único elemento asociado existente, sin duplicación contextual, alteración de referencias anteriores o conclusiones automáticas sobre acceso, validez y uso probatorio del recurso. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-013 · CU-055 · CU-056 · CU-057 · DA-056 |
| **Dependencias** | RF-DOC-009 · RN-DOC-016 · RN-DOC-010/011/014/015 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005 · RN-CFG-009 · DOM-003 §§10.5/10.6 y cierre D14 |
| **Palabras clave** | Enlace, localización, elemento asociado único, clasificación funcional, equivalencia contextual, conservación, histórico |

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

Conservar una referencia de localización clasificada por su función para un único elemento asociado existente, con alcance y significado interpretables, sin sustituir la identidad del elemento al que se refiere.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-16-gestion-documental |
| Actor principal | Gestor bajo autorización específica sobre elemento asociado y actuación |
| Actores secundarios | Ninguno confirmado |
| Resultados | Enlace nuevo o equivalente y alcance conservados; límites de conservación; registro impedido |

Selección en inventario §26.143 e inicio §26.144. RF-DOC-009 admite localizaciones heterogéneas clasificadas por función mediante Tipo. RN-DOC-016 y DOM-003 cierre D14 define un elemento asociado por Enlace, cero/múltiples Enlaces por elemento asociado y separación entre localización e identidad funcional. El CU concreta solicitud ordinaria de Gestor según CU-000 §9.5 bis y controles de registro; no atribuye ese procedimiento completo al RF. No PRC, aprobador o Actor recurso inventados.

## 2. Alcance y fronteras

**Unidad y necesidad:** una propuesta de Enlace para exactamente un elemento asociado existente e identificado, con función y localización suficientemente interpretables. Elementos asociados heterogéneos según D14 y sus contratos, sin limitar a Documento o imponer una superclase Enlazable. No crear elemento asociado, Documento, fichero, carpeta o recurso para habilitar el registro. Cada elemento asociado puede disponer de cero o múltiples Enlaces; no exigir referencia universal a todo elemento.

**Autorización:** Gestor canónico de gestión ordinaria bajo RN-SEG-001; comprobar facultad sobre elemento asociado, actuación y alcance real, incluidas Empresas cuando su contexto lo requiera. Poder consultar una referencia no autoriza registrar Enlaces en cualquier elemento asociado o acceder al recurso externo. Ámbito o autorización esenciales desconocidos impide actuación afirmativa; no inventar políticas o nuevos permisos. Elemento asociado, recurso, proveedor y Enlace son sujetos, no nuevos Actores. Intervención directa de Usuario u otros agentes requiere interacción propia sustentada.

**Identidades y correspondencia:** distinguir elemento asociado, elemento/recurso referido y localización. Enlace localiza; no reemplaza identidad de Documento u otro elemento ni acredita correspondencia por etiqueta o apariencia. Recuperar elemento asociado, necesidad y referencias anteriores pertinentes; comprobar que la propuesta corresponde inequívocamente al elemento asociado y al recurso declarado en el alcance que pueda sustentarse. Igual URL, ruta, nombre, posición o clave técnica no prueba identidad funcional, equivalencia o validez. Contradicción o ambigüedad esencial impide sin fusión, reparación o cambio de elemento asociado implícitos. No exigir identidad documental a toda página web o carpeta; datos necesarios dependen de modalidad y finalidad.

**Clasificación funcional:** D14 define tipoEnlace mediante Tipo, sin clase TipoEnlace independiente. Seleccionar según función, elemento asociado y apartado/contrato correspondiente, con descripción general, rama/anclaje, agrupadores y hojas disponibles diferenciados. Otros nodos con descendientes sólo son seleccionables si el contrato lo admite. No catálogo cerrado, profundidad universal o clasificación automática por protocolo, extensión o nombre del recurso. Tipo de Documento, función de evidencia y Resultado de Acreditacion son clasificaciones distintas; no sustituirlas por tipoEnlace.

RF-CFG-005/RN-CFG-009 permite ampliar hojas compatibles mediante catálogo y reglas sin código por opción, preservando significado y usos históricos. Etiquetas pueden repetirse en ramas distintas, sin fusionar opciones: Pendiente en diferentes grupos no es una identidad universal. Dentro del mismo ámbito de selección no duplicar la misma opción. Existencia o disponibilidad del nodo no acredita admisibilidad universal. Falta de rama/contrato o clasificación esenciales impide registro completo; no administrar Tipo aquí ni atribuir nueva capacidad funcional por añadir una etiqueta.

**Modalidad y localización:** admitir referencias a ficheros, carpetas, recursos externos, páginas web u otras localizaciones previstas, con datos suficientes para interpretar función y alcance. No imponer URL, protocolo, sintaxis, normalización, hash, índice, descarga, almacenamiento de bytes o mecanismo técnico. Una referencia externa no elude datos esenciales exigidos por su elemento asociado.

Registrar conserva referencia, no afirma que el recurso exista, sea accesible ahora, válido, oficial, vigente o suficiente como evidencia. No comprobación remota universal ni permiso de acceso automático. Si el elemento asociado exige disponibilidad o correspondencia verificable para admitir ese uso, valorar la exigencia y límites con fundamento suficiente. Inaccesibilidad conocida puede coexistir con referencia conservable cuando el contrato lo permita; no declarar completitud si falta un dato o comprobación esenciales. Incidencia posterior de acceso no elimina identidad del elemento asociado o usos históricos.

**Elemento asociado único y multiplicidad:** cada instancia de Enlace pertenece a un solo elemento asociado. El mismo destino puede registrarse para elementos asociados distintos mediante Enlaces distintos admisibles; no compartir una instancia entre elementos asociados o imponer unicidad global de URL, ruta o nombre. Tampoco crear duplicados equivalentes dentro de la misma actuación contextual. No mover, reasignar, editar, retirar o sustituir un Enlace previo como parte de registrar otro.

**Equivalencia completa:** comparar elemento asociado, función, recurso/destino y referencia de localización, junto con condiciones y alcance pertinentes realmente conservados. Mismo destino en otro elemento asociado o misma etiqueta no basta. Ante equivalencia actual completa, conservar trazabilidad sin duplicar referencia o producir cambio ficticio. Antecedente retirado, sustituido o de condición desconocida no se reactiva ni se declara equivalente automáticamente; valorar su interpretación real sin imponer estado o versión técnicos universales. Enlace previo incompleto o distinto requiere mantenimiento propio, no edición silenciosa para hacerlo equivalente.

**Temporalidad e histórico:** RN-DOC-016 no exige Fecha propia universal del Enlace. No timestamp, caducidad o versión obligatorios, ni herencia de Fechas de Documento o Acreditacion. Si necesidad funcional posterior o regla contextual exige datos temporales, conservar naturaleza, precisión y fundamento pertinentes; no reconstruir pasado desde condiciones actuales. Preservar referencias anteriores e interpretación de usos históricos y evidencias efectivamente empleadas, independientemente de Auditoria o disponibilidad actual. No alterar identidad del recurso, Documento, AcreditacionEvidencia o conclusiones académicas al registrar localización nueva. Sin copia íntegra del recurso o historial de versiones universal impuestos.

**Admisibilidad y revalidación:** valorar propuesta conjunta con elemento asociado único, correspondencia, función, localización y reglas actuales. Componente esencial incompatible o desconocido impide el conjunto, sin registrar sólo partes aceptables por defecto. Registro ordinario solicitado y precisado por Gestor; no segunda confirmación humana o aprobador obligatorio. Antes de crear, revalidar elemento asociado, propuesta, clasificación/contrato, referencias previas, autorización y alcance. Aparición de Enlace previo o cambio relevante impide aplicar propuesta anterior sin duplicar, sobrescribir o reasignar; no bucle, bloqueo, espera, transacción o rollback impuestos. Una nueva solicitud se evalúa en su contexto propio.

**Conservación:** registrar Enlace nuevo con un elemento asociado y conservar función, localización, alcance/fundamento y referencias históricas exigibles. Separar propuesta, creación y conservación efectiva. Comprobar resultado nuevo/equivalente realmente conservado; parcialidad, fallo o indeterminación esenciales no acredita completitud. Comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Incidencia transversal de comunicación no retira referencia válida ni reinterpreta pasado.

**Fronteras:** CU-055 mantiene localización inicial pertinente dentro de registro de Documento; no exigir otro CU/include para cada dato inicial. CU-056 relaciona Documento/contexto sin crear Enlace obligatorio. CU-013 mantiene incorporación y valoración de evidencia dentro de acreditación; registrar una referencia no crea participación probatoria ni conclusión. Este objetivo atiende necesidad autónoma de registro, no sustituye pasos existentes o fuerza una dependencia entre ellos. Fuera mantenimiento de Enlace/elemento asociado, retirada/sustitución/reasignación, registro documental, emisión oficial, creación de sujetos, comprobación de acceso remota, descarga, permisos/políticas faltantes, clases, datos y almacenamiento técnico. D14 conserva conceptos y fronteras sin Enlazable, VersionEnlace o clases de Tipo paralelas.

## 3. Disparador y precondiciones

Gestor solicita una localización nueva para un elemento asociado existente y precisa función y referencia.

Información de elemento asociado/necesidad permite iniciar identificación y acceso. Autorización, elemento asociado único e inequívoco, suficiencia, clasificación, referencias previas y admisibilidad se comprueban en el flujo; no asumir inexistencia de Enlace, accesibilidad del recurso o validez probatoria. Si localización sólo forma parte de registro documental o acreditación en curso, mantener ese paso dentro de su objetivo existente.

## 4. Flujo principal

1. Gestor solicita registro; Sistema identifica elemento asociado, necesidad y alcance y comprueba autorización específica.
2. Gestor precisa función y localización; Sistema recupera elemento asociado, contrato/clasificación y referencias anteriores y comprueba suficiencia esencial.
3. Sistema compara elemento asociado, recurso y referencias previas; comprueba correspondencia inequívoca. Valora admisibilidad conjunta y frontera con mantenimiento, según modalidad y exigencias del elemento asociado.
4. Sistema distingue equivalencia contextual completa; ante equivalencia conserva trazabilidad sin duplicar ni reactivar automáticamente antecedentes.
5. Ante propuesta nueva admisible, Sistema revalida elemento asociado, función, localización, referencias previas, reglas y autorización antes de crear. Cambio relevante o indeterminación impide aplicar propuesta anterior.
6. Sistema registra Enlace con elemento asociado único y conserva función/localización/fundamento e histórico exigible. Reúne nuevo/equivalente, comprueba conservación completa y comunica alcance o límites. Impedimentos tienen motivo y comunicación propios.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización para actuación y elemento asociado | Impedir sin permiso universal o acceso externo automático |
| Elemento asociado ausente o propuesta esencial insuficiente | No crear elemento asociado, recurso, catálogo o datos ficticios |
| Elemento asociado, recurso o correspondencia ambiguos | Impedir sin inferir identidad por URL/nombre |
| Función o localización incompatibles con contrato | Impedir conjunto sin selección automática por protocolo |
| Mismo destino para otro elemento asociado | Evaluar Enlace distinto admisible; no unicidad global |
| Mismo Enlace contextual completo y actual equivalente | Conservar trazabilidad sin duplicación |
| Antecedente retirado, sustituido o desconocido | No reactivar o declarar equivalencia automáticamente |
| Propuesta exige editar, retirar o reasignar Enlace | Identificar mantenimiento ajeno sin ejecutarlo como registro |
| Recurso inaccesible | Valorar necesidad contextual; no validar ni bloquear universalmente |
| Fecha propia sin necesidad funcional | No inventarla o heredar Fechas ajenas |
| Referencia previa aparece o contexto cambia antes de crear | Impedir propuesta anterior sin duplicar/sobrescribir |
| Conservación parcial, fallida o indeterminada | Comunicar alcance conocido y límites sin completitud o rollback presumidos |

## 6. Postcondiciones e histórico

Ante conservación exigible acreditada, Enlace nuevo o equivalente, elemento asociado único, clasificación funcional, localización y alcance/fundamento pertinentes quedan interpretables. Referencias anteriores, identidad del elemento asociado/recurso y usos históricos preservados. No accesibilidad, validez, vigencia, oficialidad, aceptación, acreditación o cumplimiento automáticos.

Impedimento conserva motivo permitido sin crear lo solicitado o reparar/reasignar referencias. Límites informan lo conocido sin acreditar registro completo, ausencia absoluta de efectos o reversión. Histórico independiente de Auditoria; nueva localización no reescribe evidencias o conclusiones anteriores.

## 7. Fuentes y representación UML

RF-DOC-009, RN-DOC-016 y DOM-003 cierre D14 fundamentan localización heterogénea, clasificación funcional, elemento asociado único y ausencia de Fecha propia obligatoria. RN-DOC-010/011/014/015 contextual para identidad/histórico y separación de decisiones; RN-AUD-001/002/003 para trazabilidad exigible independiente de Auditoria. RF-CFG-005/RN-CFG-009 para selección contextual ampliable; RN-SEG-001 para autorización. CU-000 §9.5 bis para Gestor. CU-055 §2, CU-056 §2 y CU-013 §2.1 delimitan localización inicial, relación documental e incorporación de evidencia sin dependencias obligatorias. Estados de fuentes y cierres previos conservados.

Actor principal **Gestor**, Use Case **Registrar un Enlace de localización**, Association sin nombre. Referencias documentales fuera de nombre y Documentation. Sin Actores secundarios, include, extend o generalización confirmados. Elemento asociado, recurso y proveedor son sujetos, no Actores nuevos.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado conservar un Enlace de localización clasificado por su función para un único elemento asociado existente, sin duplicación contextual, alteración de referencias anteriores o conclusiones automáticas sobre acceso, validez y uso probatorio del recurso.

**Documentation exacta de la Association Gestor → Registrar un Enlace de localización:**

> Gestor solicita y precisa un Enlace para un elemento asociado existente bajo autorización específica y recibe referencia, función y alcance conservados o sus límites, sin cambiar elementos asociados de Enlaces anteriores ni concluir accesibilidad, validez o acreditación.

DA-056 distingue autorización, elemento asociado y correspondencia, admisibilidad, equivalencia y conservación, con revalidación antes de crear. Dos particiones Gestor/Sistema; registro ordinario sin segundo paso de confirmación.

DS evaluado según DS-000 §§5/6.1: solicitud/propuesta, comparación contextual y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida ahora. No inventar servicio de enlaces, almacenamiento, proveedor externo o validador remoto para crear lifelines. Ausencia de sistema externo no excluye DS; reevaluar cuando interacción o mensajes entre responsabilidades aporte información relevante. Sin nuevo identificador reservado. UCD diferido a futura vista útil.

Fuente CU en CU-16-gestion-documental, DA en 09-gestion-documental y guías por tipo. Rutas completas en guías e inventario §26.144; grupos existentes sin nuevos paquetes o reorganización de modelos Visual Paradigm.

## 8. Aceptación y estado

**Primera consolidación 2026-10-14:** CU-057, DA-056 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Edición, retirada, sustitución y reasignación de Enlaces conservan objetivos por delimitar; CU-055, CU-056 y CU-013 mantienen sus fronteras y cobertura.

Contraste material cerrado 2026-10-14 con imagen DA-056 — Registrar un Enlace de localización.jpg y fav(20261014-164108).xmi: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen salidas guardadas; recuperación de contexto hacia suficiencia sin guarda. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-14 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental diferenciada de materialización futura de CU.

RF-DOC-009 y RN-DOC-016 fundamentan localización de ficheros, carpetas, recursos externos, páginas web u otras ubicaciones admitidas, con clasificación por función mediante Tipo. DOM-003 cierre D14 confirma exactamente un elemento asociado por instancia de Enlace, cero/múltiples Enlaces por elemento asociado heterogéneo y separación entre localización, identidad documental y decisiones de acreditación/evidencia. CU concreta solicitud ordinaria y controles de registro sin atribuir procedimiento detallado al RF. No PRC o aprobador inventados.

Gestor canónico conforme a CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 sobre actuación, elemento asociado y alcance real, incluidas Empresas pertinentes. Consultar una referencia no habilita todo registro o acceso externo. Ámbito/autorización/reglas esenciales desconocidos impide actuación afirmativa sin política o permisos ficticios. Elemento asociado, recurso, proveedor y Enlace son sujetos, no Actores nuevos; no Administrador obligatorio por tratarse de gestión transversal. Intervención directa de otros agentes debe sustentarse en su propio objetivo e interacción.

Una propuesta autónoma para un elemento asociado existente e inequívoco, función y localización interpretables; no crear elemento asociado, Documento, fichero, carpeta o recurso para habilitar registro. Elementos asociados heterogéneos según contratos sin limitar a Documento. Separar elemento asociado, elemento/recurso y referencia de localización; igual destino, URL/ruta, nombre o clave técnica no demuestra identidad funcional, correspondencia o equivalencia. Ambigüedad/contradicción esencial impide sin fusión, reparación o reasignación. No exigir identidad documental a toda página/carpeta o recurso heterogéneo.

D14 clasifica tipoEnlace mediante Tipo, sin clase TipoEnlace independiente. Función y elemento asociado determinan rama/apartado/contrato; no derivarla automáticamente de protocolo, extensión o nombre, ni sustituir tipoDocumento, función de evidencia o Resultado de Acreditacion. RF-CFG-005/RN-CFG-009 distingue descripción general, anclaje, agrupadores y hojas admitidas, otros nodos sólo cuando contrato permita; sin profundidad o catálogo cerrado. Opciones compatibles futuras por catálogo/reglas sin código por opción, sin atribuir nueva capacidad al añadir etiqueta. Etiquetas iguales entre ramas mantienen identidad/contexto distinto; no duplicar misma opción dentro de ámbito de selección. Nodo existente/disponible no acredita admisibilidad universal. Clasificación/contrato esenciales ausentes impide, sin administrar Tipo aquí.

Modalidad y referencia suficientes según elemento asociado; no URL universal, normalización, protocolo, hash, índices, descarga o almacenamiento impuestos. Registrar conserva localización, no acredita existencia, accesibilidad actual, validez, vigencia, oficialidad o suficiencia probatoria. Sin comprobación remota universal ni permiso de acceso automático. Si elemento asociado exige disponibilidad/correspondencia comprobables, valorar exigencia y límites con fundamento suficiente. Inaccesibilidad conocida puede coexistir con referencia conservable cuando se admita, sin presentar completitud ante información esencial ausente. Pérdida/cambio posterior de acceso no elimina identidad ni usos históricos.

Cada Enlace tiene un elemento asociado; mismo destino puede figurar en Enlaces distintos para elementos asociados distintos sin unicidad global de URL/ruta/nombre o instancia compartida entre elementos asociados. Equivalencia actual completa exige elemento asociado, función, recurso/referencia y condiciones/alcance realmente conservados. Otro elemento asociado, etiqueta coincidente o antecedente retirado/sustituido/desconocido no basta. No reactivar o editar antecedente para hacerlo equivalente ni crear duplicación contextual. Registrar nuevo Enlace no retira, sustituye, mueve o reasigna referencias anteriores. No estado o versión técnicos universales impuestos.

RN-DOC-016 no exige Fecha propia universal; no timestamp, caducidad, versión o herencia temporal de Documento/Acreditacion. Datos temporales sólo por necesidad funcional o regla contextual pertinente, con naturaleza/precisión y fundamento interpretables. RN-DOC-010/011/014/015 contextual y RN-AUD-001/002/003 preserva identidad, referencias anteriores y usos/evidencia efectivamente empleados independientemente de Auditoria y acceso actual, sin reconstruir pasado desde condiciones actuales o copia íntegra universal. Enlace no reemplaza identidad del recurso, crea AcreditacionEvidencia o reescribe conclusiones académicas por conservar localización nueva.

Admisibilidad conjunta de elemento asociado único, función, correspondencia, modalidad/referencia y reglas. Componente esencial incompatible/desconocido impide conjunto sin registrar sólo partes aceptables por defecto. Solicitud/propuesta ordinaria de Gestor sin segunda confirmación humana o aprobador. Revalidar elemento asociado, propuesta, clasificación/contrato, referencias previas, autorización y alcance antes de crear. Aparición de referencia previa, cambio relevante o indeterminación impide aplicar propuesta anterior sin duplicar/sobrescribir/reasignar. Sin bucle, espera, bloqueo, transacción o rollback impuestos. Reiteración se evalúa por su contexto propio.

Propuesta, creación y conservación diferenciadas. Conservar Enlace con elemento asociado único, función, localización, fundamento/alcance y referencias históricas exigibles; comprobar nuevo/equivalente realmente conservado. Parcialidad/fallo/indeterminación esenciales no acredita completitud. Comunicar límite no cumple obligación esencial ni demuestra ausencia absoluta de cambios, reversión o reparación automática. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Incidencia de comunicación no retira referencia válida o reinterpreta pasado; acceso y decisiones probatorias permanecen en sus responsabilidades.

CU-055 mantiene localización inicial pertinente dentro de registro documental; CU-056 relación Documento/contexto no crea Enlace obligatorio; CU-013 incorporación/valoración de evidencia sigue dentro de acreditación. No separar artificialmente esos pasos, imponer registro autónomo/include como precondición o crear dependencia por compartir datos. Este CU cubre necesidad autónoma de conservar referencia, no sustituye esos objetivos. Fuera edición, retirada, sustitución, reasignación, registro documental, emisión oficial, sujetos, permisos/políticas ausentes, comprobación remota y almacenamiento. Sin Enlazable, VersionEnlace o clases de Tipo paralelas fuera de D14.

DA-056 y guía conservan 26 pasos, Documentation junto a cada elemento y 32 conexiones al existir ambos extremos por referencia auxiliar/nombre completo; códigos fuera de nombres y descripciones UML. Siete decisiones reales y dos Merge de alternativas, sin concurrencia, cancelación/no confirmación independiente, interrupción o notas UML: criterios DA 17/25/26/36 no aplicables por esos motivos. Recorridos completos hacia Fin, revalidación antes de crear y conservación posterior diferenciadas; contraste material cerrado sin ajustes.

DS reevaluado según DS-000 §§5/6.1: interacción/propuesta, comparación contextual, revalidación y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida que añada claridad ahora. No inventar servicio de enlaces, almacenamiento o validador remoto para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante interacción o mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU con revisión documental cerrada: Gestor, Use Case, Association y Documentation coincidentes, sin acreditar su materialización futura. UCD diferido a vista útil.

Rutas verificadas: CU-16-gestion-documental, DA 09-gestion-documental y guías por tipo. Índices/panel coordinados: 56 DA en nueve grupos, tres en gestión documental. Sin nueva carpeta, renumeración o cambios de paquetes/modelos UML. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierres anteriores conservados; ninguna modificación funcional de Actores o diagramas previos. Sin agrupamientos, clases, datos o implementación. Ningún pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-14 con imagen DA-056 — Registrar un Enlace de localización.jpg y fav(20261014-164108).xmi: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen salidas guardadas; recuperación de contexto hacia suficiencia sin guarda. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de la unidad; registros materiales permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Actualización documental sin reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar localización clasificada para un único elemento asociado existente. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1/7 atribuye registro ordinario a Gestor autorizado sobre elemento asociado y actuación. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin otros participantes externos confirmados; elemento asociado, recurso y proveedor son sujetos. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Correspondencia, clasificación y conservación son responsabilidades, no Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 distingue Actor, identidad de acceso y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 distingue registro autónomo de localización inicial en CU-055, relación CU-056 y evidencia dentro de CU-013. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Una propuesta de Enlace; no CU por elemento asociado, función, modalidad o paso trivial. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Excluye edición/retirada/reasignación, acceso remoto, registro documental y acreditación. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Elemento asociado único, función, localización y alcance delimitados. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud de localización para elemento asociado existente por Gestor. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencias iniciales; existencia, autorización, correspondencia y suficiencia se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena propuesta, contexto/correspondencia, admisibilidad, equivalencia, revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 contempla modalidades admitidas y Enlace equivalente actual sin duplicación contextual. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 separa insuficiencia/ambigüedad y mantenimiento ajeno de conservación limitada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia Enlace nuevo/equivalente conservado, límites e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Tres resultados derivan de admisibilidad, equivalencia y conservación real. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 identifica RN-DOC-016 directa; DOC-010/011/014/015 contextual, SEG/AUD y clasificación. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-DOC-009 sustenta localización heterogénea clasificada; acceso/validez del recurso no se deducen. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | No PRC artificial; CU-013 conserva proceso de acreditación de requisito. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Enlace localiza, Documento conserva identidad y acreditación/evidencia mantienen decisiones propias D14. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Histórico independiente de Auditoria; sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica referencia, alcance o motivo sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.143–26.145 registra selección, inicio y cierre material. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Fuentes referidas por aportación sin duplicar catálogos completos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Elemento asociado de Enlace distinto de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Localización inicial o evidencia no exige include con registro autónomo de Enlace. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association justificada por solicitud, función/localización y recepción de resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin URL universal, normalización, hash, índice físico, descarga o almacenamiento impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; histórico sólo como eventual apoyo, sin copia automática. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora identificadores, Actores o soluciones históricas automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión por fuentes actuales sin reconstruir documentación antigua. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-056 justificado por elemento asociado/correspondencia, equivalencia, revalidación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado y reevaluado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA explicita recorrido; sin colaboración temporal adicional suficientemente definida. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Elemento asociado, recurso o cada clasificación no se convierten automáticamente en Actor/clase UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Use Case y Association se crean/reutilizan en futuras vistas sin duplicación. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation fuente/guía coincide; modelo DA conforme. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado; futura materialización diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de 1.0 conforme a ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Enlace/Tipo/elemento asociado canónicos, sin Fecha propia universal; textos UML sin códigos auxiliares. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Información esencial insuficiente impide; ningún pendiente esencial del registro delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Elemento asociado, función, referencia y usos históricos conservan identidad y trazabilidad. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.
