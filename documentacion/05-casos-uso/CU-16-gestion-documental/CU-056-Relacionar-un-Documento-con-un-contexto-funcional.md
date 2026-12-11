# CU-056 — Relacionar un Documento con un contexto funcional

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-056 — Relacionar un Documento con un contexto funcional |
| **Identificador** | CU-056 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-14 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Permite al Gestor autorizado conservar una relación admisible entre un Documento existente y un contexto funcional, manteniendo identidad y relaciones anteriores sin duplicación documental, edición implícita o conclusiones automáticas de aceptación, acreditación y cumplimiento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-013 · CU-055 · CU-056 · DA-055 |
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

Conservar una nueva relación admisible de un Documento ya registrado con un elemento o contexto funcional existente, con finalidad, fundamento y alcance interpretables, sin duplicar identidad documental o ejecutar decisiones probatorias del elemento asociado.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-16-gestion-documental |
| Actor principal | Gestor bajo autorización específica de Documento, contexto y alcance real |
| Actores secundarios | Ninguno confirmado |
| Resultados | Relación nueva o equivalente y alcance conservados; límites de conservación; relación impedida |

Selección en inventario §26.138 e inicio §26.139. RF-DOC-002/008, RN-DOC-002/010/011 y DOM-003 §10.5/cierre D14 permite asociación contextual de identidad documental reutilizable. CU concreta solicitud ordinaria de Gestor según CU-000 §9.5 bis, controles, equivalencia y revalidación; no procedimiento completo atribuido al RF. No PRC, aprobador o Actor Documento/contexto inventados.

## 2. Alcance y fronteras

**Necesidad y unidad:** una propuesta de nueva relación entre un Documento existente e inequívoco y un elemento/contexto existente e identificable, con finalidad documental y datos de contexto exigibles. Objetivo autónomo de gestión documental, aun sin acreditación de requisito en curso. No asociación masiva, copia por elemento asociado, cambio de propietario o sustitución de relaciones anteriores. Identificar necesidad y alcance suficientes sin crear Documento, Persona, Empresa, requisito o contexto ficticios.

CU-055 conserva registro de identidad nueva y relaciones iniciales necesarias/admitidas para ese objetivo. Añadir vínculo a identidad ya registrada no se ejecuta como otro registro documental. CU-013 conserva relacionar evidencia/requisito cuando forma parte de determinar acreditación; ese paso sigue dentro de su recorrido. No CU adicional obligatorio, include o precondición para cada aportación/acreditación. La adición documental autónoma no crea AcreditacionEvidencia por el hecho de vincular: ese concepto conserva participación efectiva en una comprobación, no asociación genérica.

**Autorización de alcance:** Gestor canónico de gestión ordinaria bajo autorización efectiva RN-SEG-001. Acceso al Documento no autoriza relacionarlo con cualquier contexto; acceso al contexto tampoco autoriza usar todo Documento. Valorar facultad sobre ambos y alcance real, incluidas Empresas cuando formen parte de sus reglas, sin uso universal entre Empresas por ser transversal. Información esencial insuficiente sobre acceso/ámbito impide; no inventar permisos o una política de compartición faltante. Documento, emisor, Empresa y contexto son sujetos, no Actores nuevos. Aportación directa por Usuario u otros agentes requiere objetivo/interacción propios.

**Identidades y contexto:** recuperar identidad/significado de Documento y referencia funcional del contexto, su existencia, necesidad documental, finalidad y relaciones previas pertinentes. No inferir identidad por etiqueta, nombre de fichero, contenido aparentemente igual, ruta/URL, posición o clave técnica. Ambigüedad, contradicción o referencia desconocida esencial impide asociación afirmativa; no fusionar, reparar, recodificar o crear sujetos automáticamente. Contextos admitidos heterogéneos según DOM-003 §10.5; no limitar universalmente a Persona, Acta o requisito. Cada relación respeta reglas aplicables al elemento asociado/contexto. Finalidad/fundamento suficientemente interpretables cuando exigibles, sin imponer atributo función, Tipo universal de vínculo o clase intermediaria no definidos.

**Admisibilidad contextual:** comprobar coherencia entre Documento, contexto, finalidad y uso admitido. Clasificación documental y restricciones pertinentes se recuperan de contratos existentes; nodo activo, fichero accesible o apariencia oficial no acredita aceptación universal. No editar tipoDocumento, emitir Documento oficial o inventar catálogo al vincular. RF-CFG-005/RN-CFG-009 delimita selección contextual cuando clasificación intervenga: apartados con descripción general, rama/anclaje, agrupadores y hojas admitidas, otros nodos con descendientes sólo si previsto. Extensiones compatibles por catálogo/reglas sin código por opción; etiquetas repetidas entre ramas no fusionan identidades. No crear Tipo de relación universal para poder continuar.

Valorar propuesta conjunta y dependencias esenciales. Componente, dato o regla esencial incompatibles o desconocidos impide aplicar el conjunto; no conservar sólo partes aceptables por defecto. Relación anterior que requiera corregirse, sustituirse o retirar no se trata como simple nueva adición. La correspondencia documental es admisibilidad del vínculo; validez, vigencia, suficiencia probatoria, aceptación y cumplimiento son conclusiones del elemento asociado, no consecuencias automáticas.

**Relaciones múltiples e histórico:** una identidad puede utilizarse en contextos heterogéneos sin duplicar Documento o soporte. Conservar asociaciones previas y su interpretación, sin retirarlas, moverlas, sustituir evidencia utilizada o reescribir acreditaciones al añadir otra. No relación exclusiva universal o igualdad de permisos/decisiones entre elementos asociados. No crear DocumentoContexto, Documentable u otro intermediario por comodidad técnica; referencias heterogéneas, claves e índices diferidos a persistencia. La nueva relación no traslada al nuevo contexto otros hechos académicos/económicos o todos los usos del Documento.

**Equivalencia completa:** comprobar misma identidad documental y contexto, finalidad/condiciones pertinentes y alcance exigible realmente conservado para la actuación actual. Documento utilizado en otro contexto, etiqueta igual o relación meramente declarada no basta. Conservar trazabilidad de relación completa equivalente sin duplicar vínculo o producir cambio ficticio. Un antecedente histórico de asociación no acredita por sí solo disponibilidad o equivalencia actual; si fue retirado, sustituido o condicionado, valorar reglas/estado reales, sin reactivarlo automáticamente. Relación previa insuficiente o diferente no se corrige/reescribe para hacerla equivalente: identificar mantenimiento fuera de adición. No atribuir estados/versiones técnicos obligatorios a toda relación.

**Soporte y localización:** RN-DOC-010 conserva identidad independiente de ubicación; pérdida/cambio/inaccesibilidad no elimina Documento o relaciones históricas. Cuando el contexto requiera soporte, disponibilidad o evidencia formal para admitir la asociación, comprobar la exigencia y su suficiencia pertinente. No descargar, verificar recurso remoto o cargar PDF universalmente; referencia admitida no elude información esencial. Inaccesibilidad no impide toda relación por defecto, pero tampoco demuestra admisibilidad cuando falta soporte exigible. Enlace localiza con elemento asociado propio conforme a RN-DOC-016/D14: vincular Documento no crea Enlace obligatorio ni cambia elemento asociado de uno previo. Mantenimiento de Enlaces fuera de este objetivo.

**Temporalidad:** Documento y Acreditacion conservan Fechas funcionales independientes, cero/múltiples según necesidad. No heredar Fechas al contexto, alterar Fechas de Documento o imponer Fecha universal de vínculo/caducidad/timestamp. Si la regla contextual exige información temporal para interpretar la relación, conservar naturaleza/precisión y fundamento pertinentes. Relación histórica y nueva propuesta diferenciadas sin reconstrucción automática desde condiciones hoy vigentes.

**Revalidación:** registro ordinario de relación solicitada por Gestor, sin un segundo paso de confirmación o aprobador obligatorio. Antes de conservar nueva asociación, revalidar Documento, contexto, finalidad/propuesta, relaciones previas, reglas/ámbito y autorización actuales. Aparición de vínculo previo, cambio relevante o indeterminación impide aplicación de esa propuesta anterior, sin duplicar, ampliar, sustituir o sobrescribir silenciosamente. Reiteración futura se valora en contexto propio; no bucle, espera, bloqueo, transacción o rollback impuestos.

**Conservación y decisiones:** aplicar sólo vínculo nuevo todavía admisible; conservar relación, finalidad/fundamento, alcance y referencias históricas exigibles. RN-DOC-011/014/015 y RN-AUD-001/002/003 conserva identidad y evidencias efectivamente usadas independientemente de Auditoria, soporte actual o vínculo vigente. Relacionar no concluye validez, vigencia, aceptación, acreditación, reconocimiento o cumplimiento, ni fabrica participación de evidencia en comprobación. No generar Resultado académico/económico o Documento emitido. Valores/referencias suficientes sin copia/versionado íntegros obligatorios.

Propuesta, aplicación y conservación diferenciadas. Comprobar vínculo/fundamento/alcance e histórico o trazabilidad exigibles realmente conservados. Parcialidad, fallo o indeterminación esenciales no acredita relación completa; comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. Conservar lo válido e identificar otras actuaciones sin ejecutarlas. Incidencia transversal de comunicación no retira relación válida o reinterpreta pasado.

**Fronteras:** registro de identidad CU-055 y relaciones iniciales en ese objetivo, relación evidencia/requisito dentro de CU-013 y decisiones de acreditación/elemento asociado, mantenimiento de Enlaces, edición documental, renovación/sustitución, retirada/desvinculación, creación de sujetos, permisos nuevos, políticas ausentes y almacenamiento técnico. Compartir contexto no impone include/extend. No crear Documentable, Enlazable, Evidencia, DocumentoContexto, VersionDocumento o clases paralelas fuera de D14. Cierres y fuentes responsables conservados; sin clases, datos o implementación.

## 3. Disparador y precondiciones

Gestor solicita una relación documental autónoma entre Documento y contexto funcional existentes y precisa finalidad.

Referencias/contexto permiten iniciar identificación y acceso. Existencia, autorización sobre ambos, identidad inequívoca, suficiencia, relaciones previas y admisibilidad se comprueban durante flujo; no asumir vínculo inexistente, Documento válido universalmente o requisito satisfecho. Si la relación sólo forma parte de registrar Documento o acreditar requisito, no forzar otro CU autónomo.

## 4. Flujo principal

1. Gestor solicita relación; Sistema identifica necesidad y ambos extremos y comprueba autorización de alcance.
2. Gestor precisa finalidad y propuesta; Sistema recupera identidades, contexto, reglas y relaciones pertinentes y comprueba suficiencia esencial.
3. Sistema compara identidades de Documento/contexto y relación previa; comprueba correspondencia inequívoca. Valora coherencia y admisibilidad conjunta de finalidad/uso, con soporte/temporalidad cuando exigibles y frontera con otro mantenimiento.
4. Sistema comprueba admisibilidad y distingue relación equivalente completa; ante equivalencia conserva trazabilidad sin duplicación.
5. Ante nueva relación admisible, Sistema revalida identidades, propuesta, contexto/reglas, relaciones y autorización antes de aplicar. Cambio relevante o indeterminación impide aplicación de propuesta anterior.
6. Sistema conserva nueva relación y finalidad/fundamento, manteniendo identidad, asociaciones previas e histórico exigible. Reúne relación nueva/equivalente, comprueba conservación completa y comunica alcance o límites; impedimentos tienen motivo y comunicación propios.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Acceso a un extremo pero no facultad para asociar ambos | Impedir; transversalidad no concede permiso universal |
| Documento/contexto/reglas esenciales insuficientes | No crear identidades, sujetos o políticas ficticias |
| Etiqueta, fichero o ruta coincidentes | No equivalencia automática de identidad o relación |
| Identidades ambiguas o contradictorias | Impedir sin fusión/reparación automática |
| Documento usado en otro contexto | No supone que esté relacionado con el solicitado |
| Misma relación completa y actual equivalente | Conservar trazabilidad sin duplicar vínculo |
| Asociación histórica retirada/sustituida o con condiciones distintas | No reactivar o presentar equivalencia actual sin sustento |
| Propuesta exige corregir, retirar o sustituir vínculo previo | Identificar mantenimiento ajeno, sin ejecutar como adición |
| Soporte/localización inaccesible | Valorar exigencia contextual; no eliminar identidad/histórico o universalizar bloqueo |
| Información temporal exigible ausente | No inventar Fecha o declarar relación completa |
| Vínculo previo aparece o condiciones cambian antes de aplicar | Impedir propuesta anterior sin duplicar/sobrescribir |
| Conservación parcial, fallida o indeterminada | Informar alcance conocido y límites sin completitud o rollback presumidos |

## 6. Postcondiciones e histórico

Ante conservación exigible acreditada, relación nueva o equivalente, finalidad/fundamento, alcance y referencias pertinentes quedan interpretables. Identidad documental y asociaciones previas conservadas sin duplicación por contexto. No aceptación, acreditación, reconocimiento, cumplimiento, Resultado académico o emisión oficial automáticos.

Impedimento conserva motivo permitido sin aplicar propuesta, crear sujetos o reparar contexto. Límites informan lo conocido sin acreditar relación completa, ausencia absoluta de efectos o reversión. Relación histórica no se reescribe por otras asociaciones, soporte actual o decisiones posteriores; histórico independiente de Auditoria.

## 7. Fuentes y representación UML

RF-DOC-002/008 y RN-DOC-002/010/011 fundamenta relación contextual de identidad existente. RN-DOC-014/015 y RN-AUD-001/002/003 para evidencia/histórico y decisiones; RF-DOC-009/RN-DOC-016 contextual como frontera de Enlace. RF-CFG-005/RN-CFG-009 clasificación contextual cuando pertinente; RN-SEG-001 autorización. DOM-003 §§10.5/10.6 y D14 define usos heterogéneos sin duplicación y conceptos diferenciados. CU-000 §9.5 bis para Gestor. CU-055 §2 y CU-013 §2.1 para relaciones iniciales/incorporación de evidencia dentro de objetivos existentes. Estados de fuentes se conservan.

Actor principal **Gestor**, Use Case **Relacionar un Documento con un contexto funcional**, Association sin nombre. Referencia documental fuera de nombre y Documentation. Sin Actores secundarios, include, extend o generalización confirmados. Documento, contexto y emisor sujetos, no nuevos Actores.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado conservar una relación admisible entre un Documento existente y un contexto funcional, manteniendo identidad y relaciones anteriores sin duplicación documental, edición implícita o conclusiones automáticas de aceptación, acreditación y cumplimiento.

**Documentation exacta de la Association Gestor → Relacionar un Documento con un contexto funcional:**

> Gestor solicita y precisa una relación documental autónoma bajo autorización específica sobre Documento, contexto y alcance real, y recibe la relación conservada o sus límites sin registrar otra identidad documental, modificar relaciones anteriores o concluir acreditación.

DA-055 distingue ámbito de ambos extremos, identidades, admisibilidad contextual, equivalencia y conservación con revalidación previa. Dos particiones Gestor/Sistema; sin segundo paso de confirmación impuesto a asociación ordinaria.

DS evaluado según DS-000 §§5/6.1: solicitud/propuesta, comparación de extremos/relación y conservación están ordenadas en DA; no colaboración temporal adicional suficientemente definida ahora. No inventar repositorio, servicio de compartición, almacenamiento o comprobación externa para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante aportantes directos o mensajes relevantes entre responsabilidades. Sin nuevo identificador reservado. UCD diferido a futura vista útil.

Fuente CU en CU-16-gestion-documental y DA en 09-gestion-documental, guías por tipo; rutas completas en preparación e inventario §26.139. Grupos existentes sin renumeración, traslado o reorganización de modelos UML.

## 8. Aceptación y estado

**Primera consolidación 2026-10-14:** CU-056, DA-055 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Otras relaciones, edición/retirada documental y Enlaces mantienen sus fronteras/pendientes; registro CU-055 y acreditación CU-013 conservan cobertura.

Contraste material cerrado 2026-10-14 con imagen DA-055 — Relacionar un Documento con un contexto funcional.jpg de la primera entrega y fav(20261014-151245).xmi corregido: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes, incluida descripción de Comunicar relación documental impedida (paso 25). Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de vínculo 16. Merge 19 recibe 13/18; Merge 23 impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen salidas guardadas; recuperación hacia suficiencia sin guarda. Imagen previa aporta revisión visual; nuevo XMI confirma corrección documental y estructura sin afirmar imagen actualizada. Sin cambios pendientes en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-14 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental diferenciada de materialización futura de CU.

RF-DOC-002/008, RN-DOC-002/010/011 y DOM-003 §10.5/D14 fundamenta relación contextual de una identidad documental existente y reutilizable. CU concreta solicitud/propuesta de Gestor y controles de relación ordinaria; no procedimiento ya detallado atribuido al RF. Necesidad documental autónoma de adición posterior, aun sin acreditación en curso. CU-055 conserva identidad nueva y relaciones iniciales pertinentes; CU-013 §2.1 conserva relación evidencia/requisito dentro de acreditación. Esos pasos no se separan automáticamente, no se exige include/precondición entre casos ni se crea AcreditacionEvidencia genérica por asociar Documento. No reabrir o trasladar esos cierres por compartir contexto.

Gestor canónico conforme a CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 sobre Documento, contexto y alcance real. Acceso a uno no concede facultad de relacionar ambos; transversalidad no permite todo uso entre Empresas. Valorar ámbitos/reglas pertinentes sin inventar política de compartición si falta sustento esencial. Documento, contexto, Empresa o emisor son sujetos, no Actores externos por su existencia. No PRC, aprobador, Administrador obligatorio o servicio de compartición inventados.

Una propuesta entre identidades existentes, con finalidad/fundamento y datos exigibles, sin crear sujetos, asociación masiva, cambio de propietario o reemplazo de relaciones previas. Contextos heterogéneos según contratos, no limitados universalmente a Persona, Acta o requisito. Identidad/correspondencia inequívoca por significado y referencia funcional, no nombre, fichero, contenido aparente, etiqueta o ruta/URL. Ambigüedad/contradicción o indeterminación esencial impide sin fusión, recodificación o reparación. No atributo de función o Tipo universal de vínculo impuestos. Representación física heterogénea, claves e índices aplazados; sin DocumentoContexto o Documentable.

Admisibilidad por coherencia de finalidad/uso y reglas de ambos extremos. Clasificación/restricciones pertinentes desde contratos existentes sin editar tipoDocumento, emitir Documento o inventar catálogo. RF-CFG-005/RN-CFG-009 distingue apartados/ramas, agrupadores y hojas, otros nodos sólo cuando admitidos, sin profundidad universal o actividad como validez global. Hojas compatibles futuras por catálogo/reglas sin código por opción; etiqueta igual entre ramas conserva identidad/contexto propios. Componente/regla esencial incompatible o desconocido impide conjunto sin conservar sólo partes aceptables. Modificar, retirar o sustituir relación previa tiene frontera distinta de adición; no mantenimiento implícito.

Misma identidad documental utilizable en varios contextos sin duplicación de Documento/soporte. Preservar asociaciones y referencias históricas, sin trasladar hechos de otros elementos asociados, retirar usos o sustituir evidencia utilizada al añadir otra relación. No exclusividad universal o igualdad de permisos/decisiones. Equivalencia actual completa exige mismos extremos, finalidad/condiciones y alcance realmente conservados. Uso en otro contexto, etiqueta o relación declarada no basta. Antecedente retirado/sustituido/condicionado no demuestra disponibilidad actual ni se reactiva automáticamente. Relación previa insuficiente/diferente no se reescribe como equivalente; no estados/versiones técnicos universales.

RN-DOC-010/016 y D14 conserva identidad independientemente de soporte/localización. Cambio/pérdida/inaccesibilidad no elimina Documento o asociaciones históricas. Cuando contexto exige soporte/disponibilidad, valorar suficiencia y límites: inaccesibilidad no bloquea todo vínculo universalmente ni acredita admisibilidad cuando falta soporte exigible. No descarga, comprobación remota o PDF obligatorios. Relacionar no crea Enlace obligatorio ni cambia elemento asociado de uno previo. Documento/Acreditacion con Fechas funcionales independientes; no heredar al contexto o imponer Fecha universal de vínculo/caducidad/timestamp. Si regla exige información temporal, conservar naturaleza/precisión pertinentes sin reconstruir pasado desde reglas actuales.

Gestor solicita/precisa vínculo ordinario sin segundo paso de confirmación impuesto. Revalidar Documento, contexto, finalidad/propuesta, reglas/ámbito, vínculos previos y autorización antes de aplicar. Aparición de relación anterior, cambio relevante o indeterminación impide propuesta previa sin duplicar, ampliar, sustituir o sobrescribir silenciosamente. Sin bucle, espera, bloqueo, transacción o rollback impuestos. Propuesta, aplicación y conservación diferenciadas; comprobar vínculo/fundamento/alcance e histórico o trazabilidad exigibles. Parcialidad/fallo/indeterminación no acredita completitud. Informar límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. Conservar lo válido e identificar otras actuaciones sin ejecutarlas.

RN-DOC-011/014/015 y RN-AUD-001/002/003 mantiene identidad, relaciones previas y evidencia efectivamente usada independientes de Auditoria, soporte actual o vínculo vigente, sin copia/versionado íntegros obligatorios. Relación documental no concluye aceptación, validez, vigencia, acreditación, reconocimiento, cumplimiento o Resultado académico/económico, ni fabrica participación de evidencia en comprobación o emite Documento oficial. Incidencia de comunicación no retira relación válida o reinterpreta pasado. Decisiones probatorias pertenecen al elemento asociado/CU-013.

DA-055 conserva siete decisiones, dos Merge y tres resultados terminales. Guía de 26 pasos con Documentation junto al elemento y 32 conexiones al existir extremos por referencia auxiliar/nombre completo; códigos fuera de textos UML. Sin concurrencia, cancelación/no confirmación independiente, interrupción o notas UML que evaluar: criterios DA 17/25/26/36 no aplicables por esos motivos. Omisión inicial de Documentation de paso 25 corregida en XMI actualizado; fuente/guía conservan texto canónico. Contraste material cerrado; no se modifica comportamiento para acomodar omisión de herramienta.

DS reevaluado según DS-000 §§5/6.1: solicitud/propuesta, comparación de extremos/relación, revalidación y conservación ordenadas en DA; sin colaboración temporal adicional suficientemente definida. No inventar repositorio, servicio de compartición, almacenamiento o comprobación externa para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante aportantes directos o mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU con revisión documental cerrada: Gestor, Use Case, Association y Documentation coincidentes, sin acreditar materialización futura.

Rutas verificadas: CU-16-gestion-documental, DA 09-gestion-documental y guías por tipo. Índices/panel coordinados: 55 DA en nueve grupos, dos en gestión documental. Sin nueva carpeta, renumeración o cambios de paquetes/modelos UML. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierres previos conservados. Fuera registro CU-055, incorporación de evidencia dentro de CU-013, acreditación/decisiones del elemento asociado, Enlaces, edición/renovación/sustitución, retirada/desvinculación, sujetos, permisos/políticas ausentes y almacenamiento técnico. Sin agrupamientos, clases, datos o implementación. Ningún pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-14 con imagen DA-055 — Relacionar un Documento con un contexto funcional.jpg de la primera entrega y fav(20261014-151245).xmi corregido: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes, incluida descripción de Comunicar relación documental impedida (paso 25). Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de vínculo 16. Merge 19 recibe 13/18; Merge 23 impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen salidas guardadas; recuperación hacia suficiencia sin guarda. Imagen previa aporta revisión visual; nuevo XMI confirma corrección documental y estructura sin afirmar imagen actualizada. Sin cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de la unidad; registros materiales y corrección permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Actualización documental sin reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar relación autónoma de Documento existente con contexto funcional existente. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1/7 atribuye relación ordinaria a Gestor autorizado sobre ambos extremos/alcance. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | No otros participantes externos confirmados; emisor/contexto son sujetos. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Identidad, soporte y conservación son responsabilidades, no Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 distingue Actor, identidad de acceso y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa adición contextual de registro CU-055 y relación de evidencia dentro de CU-013. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Una propuesta entre Documento/contexto existentes; no CU por cada extremo o control. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Excluye registro documental, asociación masiva, edición, retirada y acreditación. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Documento, contexto, finalidad y alcance de adición delimitados. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud de relación documental autónoma por Gestor. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencias iniciales; existencia, autorización, identidad y suficiencia comprobadas en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena propuesta, extremos/correspondencia, admisibilidad, equivalencia, revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 contempla usos heterogéneos y vínculo equivalente completo actual sin duplicación. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 separa ambigüedad, condiciones ajenas y cambios antes de aplicar de conservación limitada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia relación nueva/equivalente conservada, límites e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Tres resultados derivan de admisibilidad, equivalencia y conservación real. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 identifica RN-DOC-002/010/011/014/015/016, SEG/AUD y clasificación contextual. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-DOC-002/008 sustenta asociación contextual sin duplicación; Enlace tiene frontera RF-DOC-009. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | No PRC artificial; CU-013 conserva proceso de acreditación de requisito. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Documento conserva identidad, Enlace localiza y AcreditacionEvidencia conserva participación efectiva. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Histórico independiente de Auditoria; sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica identidad/alcance/motivo, sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.138–26.141 registra selección, inicio, omisión y corrección material. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Fuentes referidas por aportación sin duplicar catálogos completos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Relación documental con contexto heterogéneo distinta de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Adición posterior no exige include con registro o acreditación. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association justificada por solicitud, finalidad/propuesta y recepción de resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin intermediario técnico, referencia polimórfica física, transacción o compartición inventados. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; histórico sólo como eventual apoyo, sin copia automática. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora identificadores, Actores o soluciones históricas automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión por fuentes actuales sin reconstruir documentación antigua. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-055 justificado por alcance de ambos extremos, correspondencia y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado y reevaluado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA explicita recorrido; sin colaboración temporal adicional suficientemente definida. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No convierte extremos heterogéneos o cada relación documental en Actor/clase UML independiente. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Use Case y Association se crean/reutilizan en futuras vistas sin duplicación. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation fuente/guía coincide; modelo DA conforme. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado; futura materialización diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de 1.0 conforme a ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Documento/Enlace/Fecha/Tipo canónicos; textos UML sin códigos auxiliares. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Reglas/contexto esenciales insuficientes impiden adición; ningún pendiente esencial del recorrido. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, relaciones previas, finalidad/fundamento e histórico preservan trazabilidad. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.
