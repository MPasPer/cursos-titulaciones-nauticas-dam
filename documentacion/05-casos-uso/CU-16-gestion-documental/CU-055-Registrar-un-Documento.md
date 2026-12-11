# CU-055 — Registrar un Documento

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-055 — Registrar un Documento |
| **Identificador** | CU-055 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-14 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Permite al Gestor autorizado conservar un Documento con identidad, clasificación y referencias pertinentes independientes de la ubicación de su soporte, sin duplicarlo por contexto o localización ni concluir aceptación, acreditación o cumplimiento por su mera existencia. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-013 · CU-055 · DA-054 |
| **Dependencias** | RF-DOC-001/002/007/008/009 · RN-DOC-001/002/010/011/014/015/016 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005 · RN-CFG-009 · DOM-003 §§10.5/10.6 y cierre D14 |
| **Palabras clave** | Documento, identidad documental, clasificación, soporte, Enlace, contexto, Fecha, conservación, histórico |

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

Conservar un Documento identificable por una necesidad documental propia del dominio, con clasificación y referencias pertinentes, independientemente de una ubicación concreta, sin concluir aceptación, acreditación, reconocimiento o cumplimiento.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-16-gestion-documental |
| Actor principal | Gestor bajo autorización específica de registro y ámbito real |
| Actores secundarios | Ninguno confirmado |
| Resultados | Documento nuevo o registro equivalente y alcance conservados; límites de conservación; registro impedido |

Selección en inventario §26.134 e inicio §26.135. RF-DOC-007 reconoce conservación de identidad; RF-DOC-001 admite soportes heterogéneos. RN-DOC-010/011 y DOM-003 §10.5/cierre D14 separa identidad, localización y decisiones funcionales. CU concreta solicitud de Gestor según CU-000 §9.5 bis, propuesta, controles y revalidación; no procedimiento completo atribuido al RF. No PRC o aprobador inventado.

## 2. Alcance y fronteras

**Necesidad y unidad:** un Documento concreto con propuesta inicial contextualizada y finalidad documental interpretable. Objetivo autónomo: disponer de identidad documental conservada y reutilizable aun sin acreditación de requisito en curso. Si la única necesidad de aportar/incorporar evidencia pertenece a CU-013, ese paso sigue dentro de su recorrido; no separar artificialmente ni exigir este registro como include o precondición universal. Registrar no crea una Acreditacion, Reconocimiento o CumplimientoRequisito. No copia del CU-013 para evitar comprobar contexto.

**Actor y ámbito:** Gestor canónico para gestión ordinaria, con autorización efectiva sobre actuación y ámbito real. Identificar necesidad, sujeto/contexto pertinente y propuesta suficiente para iniciar controles, sin crear Persona, Empresa, emisor o requisito ficticios. No permiso universal, Administrador obligatorio o Actor Documento/Enlace/emisor por ser concepto. Aportación directa por Usuario u otros agentes necesita objetivo/interacción propios; no se presupone aquí.

**Contenido e identidad:** precisar identidad y significado, denominación/referencia suficientes y clasificación funcional de Documento mediante Tipo. Referencia, procedencia/emisor y Fechas pertinentes cuando correspondan conforme a RF-DOC-007. No inferir identidad sólo de nombre de fichero, etiqueta, contenido aparentemente igual, ruta, URL o clave técnica; no formato de identificador, hashing, deduplicación automática o unicidad física impuestos. La información necesaria varía con la modalidad y el contexto; no eliminar requisitos esenciales por llamarlo referencia externa.

DOM-003 D14 exige una clasificación tipoDocumento, sin clase TipoDocumento independiente. RF-CFG-005/RN-CFG-009 exige rama/anclaje, descripción general, elemento asociado, agrupadores y opciones admisibles. Nodo existente/activo no acredita validez de clasificación. Hojas disponibles y otros nodos con descendientes sólo cuando contrato admita, sin profundidad universal. Futuras hojas compatibles incorporables mediante catálogo/reglas sin código por opción, sin lista cerrada de tipos documentales. Etiqueta igual entre ramas conserva identidad/contexto distinto; duplicación de la misma opción en ámbito no se admite. Falta de clasificación/contrato esencial impide registro completo; no administrar Tipo o inventar su catálogo aquí.

**Temporalidad:** Documento puede conservar cero o múltiples Fecha funcionales según necesidad, con significado, naturaleza y precisión pertinentes. No fecha de caducidad, emisión, registro técnico o instante universal obligatorios por defecto; no heredar Fechas de Acreditacion, soporte o Enlace. Fecha de un hecho y existencia documental no confieren vigencia universal. Requisitos temporales de un elemento asociado se evalúan en su proceso, sin declarar válido el Documento para todo momento.

**Soporte y localización:** Documento no equivale a fichero digital obligatorio. Modalidades admitidas incluyen fichero, imagen/copia, referencia a archivo físico o externa u otra admitida. Precisar soporte y datos necesarios para conservar significado según modalidad, sin obligar PDF, escaneo, descarga o almacenamiento técnico. El recurso puede ser pertinente sin fichero cargado, pero referencia insuficiente no acredita soporte suficiente si la modalidad/contexto lo requiere.

Enlace localiza y no sustituye identidad funcional. RF-DOC-009/RN-DOC-016 y D14 permite cero o múltiples Enlaces por elemento asociado, cada uno con exactamente un elemento asociado y clasificación propia. Información inicial de localización puede acompañar registro cuando sea pertinente y admisible; no crear obligatoriamente Enlace, Fecha propia, comprobación remota o método técnico. Valorar cada dato incluido según función/elemento asociado, sin añadir Enlaces arbitrarios a contextos ajenos. Mantenimiento autónomo de Enlaces tiene frontera propia. Pérdida, cambio o inaccesibilidad posterior no elimina Documento ni reinterpreta sus usos.

Identidad registrada, disponibilidad de soporte y validez contextual son distintas. Si soporte/localización esencial exigible no queda conservado o interpretable, no declarar registro completo. Una incidencia posterior de acceso no borra una identidad válida ya conservada ni demuestra que nunca hubo soporte, aunque pueda limitar uso futuro.

**Contexto inicial y reutilización:** RF-DOC-002/008 y DOM-003 §10.5/10.6/D14 permite una identidad documental utilizada en contextos heterogéneos sin duplicación. Conservar relaciones iniciales necesarias y admitidas para interpretar finalidad de registro, con autorización y coherencia contextual; no relacionar automáticamente todos los sujetos o ejecutar decisión del elemento asociado. No exigir relación universal a un requisito si la necesidad documental tiene otro ámbito. Representación física de relaciones heterogéneas aplazada; no superclase Documentable o DocumentoContexto.

Comprobar si existe identidad suficientemente sustentada. Si ya satisface propuesta y alcance exigibles completos, conservar trazabilidad y resultado equivalente sin crear duplicado o cambio ficticio. Equivalencia compara identidad, significado, clasificación, referencia/procedencia, Fechas, modalidad/soporte y relaciones/localización pertinentes al alcance; mismo nombre/ruta no basta. Si identidad es ambigua o contradictoria, impedir, sin fusionar automáticamente. Si Documento previo necesita editarse/sustituirse o sólo añadir otro vínculo/Enlace, esa actuación no se convierte en registro nuevo; identificar frontera sin ejecutar mantenimiento implícito. No reescribir identidad o histórico para hacer equivalente otra evidencia.

**Admisibilidad y revalidación:** comprobar propuesta conjunta y suficiencia de contenido, clasificación, modalidad, referencias, Fechas y relaciones iniciales pertinentes. Componente esencial incompatible o desconocido impide aplicar conjunto; no registrar sólo partes aceptables por defecto. No confirmación humana adicional obligatoria: el Gestor solicita y precisa el registro admisible, actuación ordinaria sin un segundo aprobador. Revalidar inmediatamente antes de crear identidad nueva el ámbito/autorización, propuesta, contexto, clasificación y existencia/identidad documental actuales. Cambio relevante, aparición de registro previo o indeterminación impide creación bajo propuesta anterior, sin duplicar, sobrescribir o ampliar silenciosamente. Una reiteración posterior se evalúa por su propio contexto; no bucle, espera, bloqueo, transacción o rollback impuestos.

**Conservación y decisiones:** conservar Documento, identidad y clasificación, contenido/fundamento, soporte/referencias/localización y relaciones/Fechas exigibles dentro de alcance. RN-DOC-011 excluye validez, vigencia, suficiencia probatoria, aceptación, reconocimiento o cumplimiento automáticos. Registro documental admisible no significa evidencia suficiente para un requisito. Documento conserva identidad; Enlace localiza; AcreditacionEvidencia conserva participación; Acreditacion conserva conclusión. RN-DOC-014/015 y RN-AUD-001/002/003 protege uso histórico sin reescribir comprobaciones anteriores o generar cumplimiento. Valores/referencias suficientes, sin versionado/copia íntegros o entidades paralelas obligatorios.

Propuesta, creación y conservación se diferencian. Comprobar alcance realmente conservado; parcialidad, fallo o indeterminación esenciales no se presenta como registro completo. Comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación. Conservar lo válido conocido; identificar otras actuaciones sin ejecutarlas. Incidencia transversal de comunicación no borra identidad válida o reinterpreta histórico.

**Fronteras:** CU-013 mantiene acreditación de requisito y adquisición/utilización contextual de evidencia. Compartir Documento no impone include/extend, ni exige registro separado para toda acreditación. Fuera validación universal, emisión oficial o de Titulo, creación de sujetos, administración de Tipo, mantenimiento general de Documento/Enlace/relaciones, sustitución/renovación, políticas ausentes, permisos nuevos y almacenamiento técnico. RF-DOC-005 contextual cuando identidad oficial resulte exigible; no todo Documento es oficial ni Gestor emisor por registrarlo. No crear Documentable, Enlazable, Evidencia, VersionDocumento, DocumentoOficial o clases paralelas cerradas fuera de D14. No iniciar clases, datos o implementación.

## 3. Disparador y precondiciones

Gestor solicita conservar un Documento por necesidad documental autónoma y precisa propuesta inicial.

Contexto e información de referencia permiten iniciar identificación y acceso. Autorización, suficiencia, identidad previa, clasificación, modalidad y coherencia se comprueban durante recorrido; no asumir inexistencia de Documento o acreditación positiva. Si sólo se está incorporando evidencia dentro de CU-013, no forzar otro registro autónomo.

## 4. Flujo principal

1. Gestor solicita registro; Sistema identifica necesidad y ámbito y comprueba autorización.
2. Gestor precisa propuesta de identidad/contenido y finalidad; Sistema recupera contexto, clasificación, referencias, soporte/Fechas y relaciones pertinentes y comprueba suficiencia esencial.
3. Sistema compara identidad documental previa y contexto; comprueba identidad inequívoca. Valora admisibilidad conjunta y frontera entre registro nuevo/equivalente y mantenimiento de Documento existente.
4. Sistema comprueba admisibilidad y distingue equivalente completo. Ante equivalencia conserva trazabilidad y alcance verificado sin duplicación.
5. Ante registro nuevo admisible, Sistema revalida contexto, clasificación, autorización y existencia/identidad actuales antes de crear; cambio relevante o indeterminación impide esa creación.
6. Sistema registra identidad nueva y conserva contenido/fundamento, referencias/soporte/contexto e histórico exigibles. Reúne registro nuevo/equivalente, comprueba conservación completa y comunica alcance o límites. Impedimentos tienen motivo y comunicación propios.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización o ámbito esencial indeterminado | Impedir actuación sin permiso universal |
| Propuesta/contexto/clasificación esenciales insuficientes | No inventar referencias, soporte, sujetos o catálogo |
| Mismo nombre, fichero o ruta | No prueba identidad o equivalencia por sí solo |
| Identidad previa ambigua o contradictoria | Impedir sin fusión automática |
| Registro existente completo equivalente | Conservar trazabilidad sin duplicar identidad |
| Registro previo exige edición, sustitución, vínculo o Enlace nuevos | Identificar otro mantenimiento sin hacerlo pasar por registro nuevo |
| Referencia física/externa admitida | Valorar datos de modalidad/contexto, sin fichero digital obligatorio |
| Fecha no necesaria | No inventarla; Fechas funcionales cero o múltiples cuando correspondan |
| Soporte/localización esencial insuficiente o inaccesible | No declarar alcance completo; no borrar identidad/histórico válidos |
| Registro aparece o cambian condiciones antes de crear | Impedir creación según propuesta anterior sin duplicar o sobrescribir |
| Conservación parcial, fallida o indeterminada | Comunicar alcance conocido y límites sin completitud o rollback presumidos |

## 6. Postcondiciones e histórico

Ante conservación exigible acreditada, Documento nuevo o registro equivalente e identidad, clasificación, fundamento y referencias/soporte/contexto pertinentes quedan interpretables. Referencias históricas y usos se conservan, sin duplicar por ubicación o contexto. No se concluye aceptación, acreditación, reconocimiento, cumplimiento, vigencia universal o emisión oficial.

Impedimento previo conserva motivo permitido sin crear lo solicitado o reparar contexto automáticamente. Límites informan lo conocido sin acreditar registro completo, ausencia absoluta de efectos o reversión. Localización y disponibilidad no sustituyen identidad ni histórico funcional independiente de Auditoria.

## 7. Fuentes y representación UML

RF-DOC-001/007 y RN-DOC-010/011 fundamenta registro de identidad documental independiente. RF-DOC-002/008/009 y RN-DOC-001/002/016 para contexto, soporte y localización pertinente; RF-DOC-005 contextual si se exige identidad oficial. RN-DOC-014/015 y RN-AUD-001/002/003 histórico y separación de decisiones. RF-CFG-005/RN-CFG-009 clasificación contextual; RN-SEG-001 autorización. DOM-003 §§10.5/10.6 y D14 conserva Documento, Enlace, Acreditacion y participación de evidencia diferenciados. CU-000 §9.5 bis para Gestor canónico. CU-013 §§2.1/3 para frontera entre incorporación de evidencia y objetivo documental autónomo. Estados de fuentes se conservan.

Actor principal **Gestor**, Use Case **Registrar un Documento**, Association sin nombre. Referencia documental fuera de nombre y Documentation. Sin Actores secundarios, include, extend o generalización confirmados. No nuevo Actor Documento, Enlace, emisor o contexto por ser sujeto.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado conservar un Documento con identidad, clasificación y referencias pertinentes independientes de la ubicación de su soporte, sin duplicarlo por contexto o localización ni concluir aceptación, acreditación o cumplimiento por su mera existencia.

**Documentation exacta de la Association Gestor → Registrar un Documento:**

> Gestor solicita y precisa un registro documental autónomo bajo autorización específica y recibe el Documento y alcance conservados o sus límites, sin acreditar requisitos, emitir Documentos oficiales o modificar una identidad documental previa por defecto.

DA-054 distingue identidad, admisibilidad, equivalencia y conservación exigible, con revalidación antes de crear. Dos particiones Gestor/Sistema. No segundo paso de confirmación impuesto al registro ordinario.

DS evaluado según DS-000 §§5/6.1: solicitud/propuesta, comparación de identidad y conservación están ordenadas en DA; no colaboración temporal adicional suficientemente definida ahora. No inventar repositorio, almacenamiento, validación externa o descarga para justificar lifelines. Ausencia de sistema externo no excluye DS; reevaluar al precisar interacción directa de aportantes o mensajes relevantes entre responsabilidades. Sin nuevo identificador reservado. UCD diferido a futura vista útil.

Fuente CU en CU-16-gestion-documental y DA en 09-gestion-documental, guías por tipo; rutas completas en preparación e inventario §26.135. Nuevos grupos documentales sin mover CU-013/DA-012/DS-012 o reorganizar modelo de Visual Paradigm.

## 8. Aceptación y estado

**Primera consolidación 2026-10-14:** CU-055, DA-054 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Mantenimiento de Documento, relaciones y Enlaces conserva sus objetivos por delimitar; acreditación de requisitos permanece en CU-013.

Contraste material cerrado 2026-10-14 con imagen DA-054 — Registrar un Documento.jpg y fav(20261014-105116).xmi: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo salidas de Decision Nodes tienen guarda; recuperación de contexto hacia suficiencia sin guarda. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-14 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental diferenciada de materialización futura de CU.

RF-DOC-001/007 y RN-DOC-010/011 respalda identidad documental conservada e independiente de ubicación. Registro autónomo concretado por CU-055 por necesidad documental propia, aun sin acreditación en curso. Solicitud, propuesta y revalidación no se atribuyen como procedimiento ya detallado en RF. Gestor canónico según CU-000 §9.5 bis bajo autorización específica RN-SEG-001 de ámbito real; sin administrador obligatorio, permiso universal, nuevo Actor Documento/Enlace/emisor/contexto o aprobador adicional. No PRC inventado.

CU-013 §2.1/§3 conserva acreditación de requisito e incorporación/utilización de evidencia dentro de ese objetivo. No separar esos pasos por defecto, imponer CU-055 como requisito previo/include o crear otro CU de registrar Acreditacion por el título de RF-DOC-010. Registro documental propio obtiene identidad reutilizable, sin concluir validez, vigencia, suficiencia probatoria, aceptación, acreditación, reconocimiento o cumplimiento. Documento conserva identidad; Enlace localiza; AcreditacionEvidencia conserva participación; Acreditacion conserva conclusión. Las decisiones del elemento asociado siguen en sus fuentes. CU-013/DA-012/DS-012 no se trasladan ni se reabren por esta unidad.

Propuesta concreta conserva identidad/significado, clasificación, referencia/procedencia y Fechas cuando correspondan. Identidad no se deduce sólo de nombre, etiqueta, fichero, contenido aparentemente igual, ruta/URL o clave técnica. D14 exige tipoDocumento mediante Tipo, sin clase TipoDocumento independiente. RF-CFG-005/RN-CFG-009 requiere rama/anclaje, elemento asociado y clasificación admisible, distinguiendo agrupadores/hojas y otros nodos con descendientes sólo si contrato lo permite; no profundidad universal o actividad como validez universal. Opciones futuras compatibles por catálogo/reglas sin código por opción; etiquetas entre ramas pueden coincidir sin fusionar identidades. No inventar catálogo, política o sujetos para salvar insuficiencia esencial.

RF-DOC-001/009, RN-DOC-016 y DOM-003 §10.5/D14 diferencia identidad y modalidades de soporte/localización. Documento no exige fichero digital, PDF, escaneo, descarga o almacenamiento concreto. Referencia física/externa admitida exige información suficiente para su modalidad/contexto; no presentar soporte esencial insuficiente como registro completo. Enlace con exactamente un elemento asociado y cero/múltiples Enlaces por elemento asociado, clasificación propia y sin Fecha obligatoria por defecto. Información inicial pertinente puede acompañar registro; mantenimiento autónomo de Enlaces no se ejecuta implícitamente. Cambio/pérdida/inaccesibilidad posterior no borra identidad o usos históricos, aunque limite uso futuro. Identidad, disponibilidad y validez contextual distintas.

Documento y Acreditacion pueden conservar cero/múltiples Fecha funcionales, independientes. No heredar Fechas de acreditación, soporte o Enlace, ni emisión/caducidad/timestamp universal. Naturaleza y precisión pertinente sin validez temporal global por registro. RF-DOC-002/008, RN-DOC-002 y D14 permite relaciones heterogéneas iniciales necesarias/admitidas para finalidad, con autorización/contexto, sin exigir un requisito para cada Documento o vincularlo a todos los sujetos. Misma identidad utilizable en varios contextos sin duplicación; representación física aplazada. No superclases/entidades Documentable, Enlazable, Evidencia, DocumentoContexto, VersionDocumento, DocumentoOficial o clases paralelas fuera de D14.

Comparación identifica Documento previo inequívoco y propuesta admisible. Registro equivalente completo conserva trazabilidad sin crear duplicado o cambio ficticio; comparar identidad/significado, clasificación, referencia/procedencia, Fechas, modalidad/soporte y contexto pertinentes, no sólo etiqueta/ruta. Identidad ambigua/contradictoria impide sin fusión automática. Edición, sustitución o incorporación de vínculo/Enlace a identidad previa pertenece a otro mantenimiento y no se presenta como registro nuevo. No reescribir evidencia anterior para hacerla equivalente. Propuesta conjunta: componente esencial incompatible/desconocido impide conjunto sin crear sólo partes aceptables por defecto.

Revalidar ámbito/autorización, propuesta/contexto, clasificación y existencia/identidad actuales antes de crear. Aparición de registro previo, cambio relevante o indeterminación impide creación por propuesta anterior, sin duplicar/sobrescribir o ampliar. Registro ordinario sin segundo paso de confirmación impuesto; sin bucle, espera, bloqueo, transacción o rollback. Sólo decisiones llevan guarda; acciones de recuperación/comparación no incorporan alternativas falsas por anotación técnica.

RN-DOC-011/014/015 y RN-AUD-001/002/003 conserva identidad, fundamentos, referencias y usos históricos independientes de Auditoria y ubicación actual; no reescribir acreditaciones previas ni generar reconocimiento/cumplimiento. Conservación por referencias/valores suficientes sin copia/versionado íntegros obligatorios. Propuesta, creación y conservación diferenciadas; comprobar alcance realmente conservado. Parcialidad/fallo/indeterminación no acredita completitud. Comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. Conservar lo válido e identificar otras actuaciones sin ejecutarlas. Incidencia de comunicación no borra identidad válida o reinterpreta histórico. RF-DOC-005 contextual si identidad oficial exigible; no Gestor emisor o Documento oficial por defecto.

DA-054 conserva siete decisiones, dos Merge y tres resultados terminales. Guía de 26 pasos con Documentation junto al elemento y 32 conexiones al existir extremos por referencia auxiliar/nombre completo; códigos fuera de textos UML. Sin concurrencia, cancelación/no confirmación independiente, interrupción o notas UML que evaluar. Criterios DA 17/25/26/36 no aplicables por esos motivos. Contraste visual y XMI cerrado sin ajustes de modelo; fuente no se modifica para acomodar construcción diferente.

DS reevaluado según DS-000 §§5/6.1: solicitud/propuesta, comparación de identidad, revalidación y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida. No inventar repositorio, almacenamiento, descarga o validador externo para justificar lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante interacción directa de aportantes o mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU con revisión documental cerrada: Gestor, Use Case, Association y Documentation coincidentes sin acreditar materialización futura.

Rutas verificadas: CU-16-gestion-documental, DA 09-gestion-documental, guías por tipo. Índices/panel coordinados: 54 DA en nueve grupos, uno en gestión documental. Grupos creados con objetivo propio, sin carpetas vacías futuras, renumeración o cambios de paquetes del modelo. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierres anteriores conservados. Fuera acreditación, validación universal, emisión, mantenimiento general de identidad/Enlaces/relaciones, sustitución/renovación, políticas ausentes, creación de sujetos, permisos nuevos y almacenamiento técnico. Sin agrupamientos, clases, datos o implementación. Ningún pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-14 con imagen DA-054 — Registrar un Documento.jpg y fav(20261014-105116).xmi: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo salidas de Decision Nodes tienen guarda; recuperación de contexto hacia suficiencia sin guarda. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de la unidad; registros materiales permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Actualización documental sin reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar un Documento por necesidad documental autónoma. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1/7 atribuye registro ordinario a Gestor con autorización específica. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | No otros participantes externos confirmados; emisor/contexto son sujetos. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Identidad, soporte y conservación son responsabilidades, no Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 distingue Actor, identidad de acceso y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa registro autónomo de incorporación de evidencia dentro de CU-013. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Un Documento concreto; no CU por campo, soporte o paso trivial. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No agrupa acreditación, edición general, emisión oficial o mantenimiento universal. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Identidad, propuesta inicial y finalidad/ámbito delimitados. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud de Gestor para conservar Documento por necesidad propia. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Contexto/referencias iniciales; autorización/suficiencia/identidad se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena propuesta, identidad, admisibilidad, equivalencia, revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 contempla modalidades admitidas y registro equivalente sin duplicación. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 separa ambigüedad/insuficiencia y conservación limitada de registro completo. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia Documento nuevo/equivalente conservado, límites e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Tres resultados derivan de admisibilidad, equivalencia y conservación real. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 identifica RN-DOC-001/002/010/011/014/015/016, SEG/AUD y clasificación contextual. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-DOC-001/007 respalda identidad; RF-DOC-002/008/009 delimita contexto/localización. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | No PRC artificial; CU-013 conserva proceso de acreditación de requisito. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Documento, Enlace, Acreditacion y participación de evidencia conservan significado D14. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Histórico independiente de Auditoria; sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica identidad/alcance/motivo, sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.134–26.136 registra selección, inicio y contraste. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Fuentes referidas por aportación sin duplicar catálogos completos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Relaciones heterogéneas de Documento distintas de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Registro no se impone como paso previo UML a toda acreditación. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association justificada por solicitud, precisión y recepción de resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin almacenamiento, hash, índice físico, descarga, endpoint o framework impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; histórico sólo como eventual apoyo, sin copia automática. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora identificadores, Actores o soluciones históricas automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión por fuentes actuales sin reconstruir documentación antigua. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-054 justificado por identidad, equivalencia, revalidación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado y reevaluado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA explicita recorrido; sin colaboración temporal adicional suficientemente definida. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Cada dato, Documento o elemento asociado no se convierte automáticamente en UML separado. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Use Case y Association se crean/reutilizan en futuras vistas sin duplicación. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation fuente/guía coincide; modelo DA conforme. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado; futura materialización diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de 1.0 conforme a ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Documento/Enlace/Fecha/Tipo canónicos; textos UML sin códigos auxiliares. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Información esencial insuficiente impide; no pendiente esencial del recorrido delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, contexto, fundamento e histórico conservan trazabilidad y responsabilidad. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.
