# CU-049 — Registrar la participación de un Centro en un Acta

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-049 — Registrar la participación de un Centro en un Acta |
| **Identificador** | CU-049 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-13 |
| **Descripción** | Permite al Gestor autorizado registrar la participación y función contextual de un Centro en un Acta, conservando fundamento e histórico y preservando un Centro principal único, sin modificar adscripción organizativa o atribuir otras funciones físicas. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-011 · CU-014 · CU-016 · CU-048 · CU-049 · DA-048 |
| **Dependencias** | RF-CEN-002/003; RF-CEN-001/004 como fronteras · RN-ACT-005 · RN-CEN-001/002/003/004/006 · RN-AUD-001/002/003 · RN-SEG-001 · DOM-003 §§7.2–7.8 |
| **Palabras clave** | Centro, Acta, función contextual, ActaCentro, principal único, Tipo, adscripción, histórico |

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

Dejar registrada la participación y función de un Centro en un Acta existente, con contexto, fundamento e histórico interpretables, manteniendo un único Centro principal.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor bajo autorización específica para registro de participación de Centro |
| Actores secundarios | Ninguno confirmado |
| Resultados | Participación nueva o equivalente y alcance conservados; límites de conservación; registro impedido |

Selección en inventario §26.107 e inicio §26.108. RF-CEN-002 y RN-ACT-005/RN-CEN-002 fundamentan participación contextual; RF-CEN-003/RN-CEN-003 exige principal único. Gestor conforme a CU-000 §9.5 bis; Centro, Acta y Empresa son sujetos/contexto, no Actores por existir. No se inventa PRC específico ni interacción directa del Centro.

## 2. Alcance y fronteras

Identificar Acta y Centro, comprobar autorización, recuperar contexto y participaciones anteriores, precisar función y alcance, valorar admisibilidad, comprobar conjunto y principal único, distinguir equivalencia completa de novedad compatible, conservar participación/fundamentos/histórico y comunicar alcance real o límites.

**Identidad:** ActaCentro relaciona exactamente un Acta y un Centro según DOM-003 §7.4. Acta y Centro existentes e identificables; no crear otra Acta, Centro o Empresa. Función pertenece a esa participación, no a característica permanente del Centro. Participación no demuestra realización docente, utilización efectiva de un espacio o relación jurídica de propiedad.

**Adscripción:** RF-CEN-001/RN-CEN-001 y DOM-003 §7.2 admite Centro externo, independiente o colaborador sin Empresa asociada. Participar en Acta no adscribe automáticamente Centro a Empresa responsable ni exige universalmente la misma Empresa. Adscripción organizativa y clasificación de su naturaleza son distintas de función dentro del Acta. No cambiar adscripción como consecuencia del registro ni exigir identidad de Usuario al Centro.

**Función y Tipo:** precisar función sustentada y contexto propio: organización, impartición, administración, colaboración, referencia o apoyo son ejemplos abiertos. Cuando corresponda clasificación, utilizar apartado semántico pertinente para función Centro en Acta y hoja admisible, distinta de adscripción o función de lugar. La condición de Centro principal siempre se identifica mediante clasificación correspondiente de ActaCentro, sin referencia directa adicional desde Acta. Hoja de otra rama o igual etiqueta no acredita función equivalente o principalidad.

Apartados y hojas seleccionables diferenciados; opciones compatibles futuras ampliables sin código por hoja, sin que nueva etiqueta implemente permiso, regla o capacidad normativa. No una clase asociativa por función. DOM-003 §7.5 permite funciones diferentes del mismo Centro en la misma Acta cuando reglas lo admitan; cada participación diferenciada puede conservar su propio ActaCentro. No unicidad por pareja Acta/Centro ni fusión de funciones distintas por etiquetas parecidas.

**Condiciones:** valorar identidad, fundamento, función interpretable, alcance autorizado, compatibilidad y restricciones reales de Acta y contexto. No inventar obligación universal de adscripción, documentos, disponibilidad, pertenencia empresarial, uso físico o capacitación. Información esencial desconocida no demuestra validez. Restricción de cierre se interpreta por reglas reales, sin reapertura automática o prohibición absoluta inventada de toda información posterior. Impedimento no borra participaciones válidas ni demuestra ausencia de toda intervención material fuera del Sistema.

**Conjunto y principalidad:** RF-CEN-003/RN-CEN-003 y DOM-003 §7.6 exige exactamente un ActaCentro clasificado como Centro principal para cada Acta. Recuperar y comprobar conjunto anterior y alcance resultante del registro, no sólo relación aislada. Principalidad no se infiere de dirección, antigüedad, proximidad, previsión de Plantilla o etiqueta similar. No una segunda referencia independiente Acta–Centro.

Este registro preserva el principal establecido. Si no puede determinarse un principal único en el conjunto de referencia, impedir registro afirmativo y conservar motivo permitido; no asumir validez o reparar automáticamente una inconsistencia desconocida. Si la propuesta crea otro principal o requiere sustituir/finalizar el existente, no admitirla como simple registro. La sustitución del principal requiere objetivo y tratamiento histórico propios, fuera de esta actuación. Un principal ya conservado puede seguir equivalencia completa si cumple alcance exigible; otro Centro o función compatible no principal se registra manteniendo la restricción. Una función nueva de apoyo del mismo Centro principal no duplica principalidad por compartir identidad. No aplicar registro inadmisible y corregir conjunto después por defecto.

**Equivalencia:** verificar mismo Acta, Centro, función, alcance, fundamento y contexto temporal pertinente ya conservados. Pareja o etiqueta no basta; nueva función o información compatible no se descarta por coincidencia de extremos. Distinguir reiteración completa de novedad legítima: conservar trazabilidad de la solicitud equivalente y alcance verificado sin otra participación ficticia. Conservar novedad compatible en contexto correcto con antecedente interpretable, sin sobrescribir silenciosamente significado anterior. Sustitución, finalización o rectificación incompatible no se incorpora como edición libre.

**Lugares y previsión:** RF-CEN-004/RN-CEN-004/006 y DOM-003 §7.8 separa Centro organizativo de LugarPractica, LugarExamen y BuqueBase. Coincidencia física no fusiona conceptos ni acredita condiciones de una actividad. Centro principal no obliga a realizar toda actividad allí ni excluye otros Centros/lugares. Plantilla puede proponer principal según DOM-003 §7.7; previsión no acredita participación efectiva y cambios posteriores no alteran Actas ya creadas.

**Fechas y conservación:** Fechas funcionales pertinentes conservan naturaleza y precisión conocidas cuando contexto las requiera, sin asistencia, duración o timestamp universal. RN-AUD-001/002/003 mantiene histórico interpretable independiente de Auditoria, sin reinterpretación por cambios de Tipo, Centro, Empresa, Configuracion o Plantilla. Conservar función, contexto, fundamento e histórico/trazabilidad exigibles. Comprobar alcance efectivamente conservado y coherencia de principalidad en conjunto conocido; parcialidad, fallo o indeterminación esenciales no se presentan como registro completo. Describir límite no satisface obligación esencial ausente. Fallo de comunicación o conservación no borra información válida ni presume rollback o reparación automática.

**Fronteras:** CU-009 determina Centros al crear/preparar Acta; este objetivo atiende participación autónoma en Acta existente. CU-011 asigna recursos a actividades; si sólo se pide asignación, usar su cobertura. CU-014 registra realización práctica y CU-016 participación en convocatoria; identificar ubicación o Centro no incorpora este objetivo completo. CU-048 adapta condiciones concretas; Centro como fuente no genera participación ficticia. Compartir contexto no impone include/extend.

No alta/mantenimiento general de Centro/Empresa, adscripción organizativa, cambio de Centro principal, sustitución/finalización genéricas, reparación global de Acta, lugares o BuqueBase, adaptación completa, planificación, recursos como objetivo completo, docencia/práctica efectivas, convocatoria/Resultados, cumplimiento/situación, cierre/reapertura, permisos o generación automática de economía/comunicaciones.

## 3. Disparador y precondiciones

Gestor necesita registrar una función contextual de Centro en Acta o aportar información nueva compatible sobre esa participación.

Acta y Centro existentes e identificables y contexto de acceso verificable. Autorización, suficiencia, función, conjunto/principalidad y condiciones se comprueban en flujo; no se presuponen satisfechos por existir identidades. No se exige adscripción del Centro a Empresa ni coincidencia empresarial universal.

## 4. Flujo principal

1. Gestor solicita registro; Sistema identifica Acta/Centro y comprueba autorización.
2. Sistema recupera contexto y participaciones anteriores y comprueba suficiencia.
3. Gestor precisa función, fundamento y alcance; Sistema valora condiciones y admisibilidad funcional.
4. Sistema comprueba conjunto de participaciones y principal establecido; verifica que el alcance del registro preserva un único principal sin sustitución encubierta.
5. Sistema comprueba equivalencia completa; ante reiteración conserva trazabilidad y alcance anterior verificado sin duplicación.
6. Ante novedad legítima compatible, Sistema registra participación y conserva función, fundamentos e histórico.
7. Sistema reúne registro nuevo o existente y verifica conservación del alcance exigible.
8. Sistema comunica participación/alcance conservados o límites esenciales de conservación.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización o contexto/identidades esenciales insuficientes | Impedir registro, conservar motivo y comunicar límites permitidos |
| Centro externo o sin Empresa asociada | No excluir por esa sola condición; comprobar reglas reales |
| Función inadmisible o no interpretable | No fabricar función o aceptar hoja ajena por etiqueta |
| Varias funciones permitidas de la misma pareja | Conservar significado diferenciado; no unicidad universal por pareja |
| Principal de referencia inexistente, múltiple o no determinable | No afirmar conjunto válido ni reparación automática; impedir registro solicitado |
| Solicitud crea segundo principal o sustituye el existente | No admitir como simple registro; conservar motivo y frontera del objetivo responsable |
| Principal existente completo equivalente | Conservar trazabilidad y alcance anterior sin otra relación principal |
| Centro adicional o función no principal compatible | Continuar preservando principal único |
| Equivalencia completa ya conservada | No duplicar participación; conservar trazabilidad de solicitud |
| Novedad compatible sobre contexto identificable | Conservar información nueva e interpretación anterior |
| Coincidencia de espacio con lugar o base | Mantener identidades funcionales; no afirmar otra habilitación o uso |
| Fallo, parcialidad o indeterminación esencial de conservación | Comunicar alcance real y preservar registros válidos |

No cancelación, sustitución o finalización genérica añadidas como recorrido libre. Tres comunicaciones finales no acreditan docencia efectiva, uso físico, adscripción o cumplimiento académico.

## 6. Postcondiciones e histórico

**Participación y alcance conservados:** nueva función contextual legítima o participación equivalente verificable, con Acta/Centro correctos, principal único preservado y función, fundamento e histórico/trazabilidad exigibles conservados.

**Límites:** comunicar alcance conocido y parte esencial no afirmable, sin registro completo ficticio, ausencia absoluta de cambios, borrado o rollback automáticos.

**Impedimento:** no crear participación inadmisible o que duplique/sustituya principal como simple registro; motivo permitido y antecedentes válidos conservados. No se afirma que no hubo intervención material fuera de este registro ni que la inconsistencia anterior haya sido reparada.

Adscripción a Empresa, lugares físicos, condiciones generales, permisos y otras actuaciones no cambian automáticamente. Histórico permite interpretar función y conjunto sin reconstruirlos desde etiquetas actuales modificadas.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| RF-CEN-002; RN-ACT-005; RN-CEN-002 | Participación contextual ActaCentro |
| DOM-003 §§7.3/7.4/7.5 | Identidad, función propia y distintas participaciones de misma pareja |
| RF-CEN-003; RN-CEN-003; DOM-003 §7.6 | Exactamente un principal mediante ActaCentro/Tipo |
| RF-CEN-001; RN-CEN-001; DOM-003 §7.2 | Adscripción opcional independiente |
| RF-CEN-004; RN-CEN-004/006; DOM-003 §7.8 | Diferencia Centro/lugar/base física |
| DOM-003 §7.7 | Previsión de Plantilla distinta de participación efectiva |
| CU-000 §9.5 bis; RN-SEG-001; RN-AUD-001/002/003 | Gestor autorizado e histórico/trazabilidad |
| CU-009/011/014/016/048 | Fronteras organizativas, operativas y de adaptación |

DA-048 justificado por función, conjunto/principalidad, equivalencia y conservación. DS evaluado conforme a DS-000 §§5/6.1: controles y orden quedan explícitos en DA, sin intercambio temporal adicional confirmado de valor suficiente para otro diagrama. Sin DS o número reservado; reevaluar ante colaboración directa, comprobación externa interactiva o responsabilidades con mensajes relevantes. Ausencia de sistema externo no lo excluye. UCD diferido a futura vista temática útil.

**Nombre UML:** Registrar la participación de un Centro en un Acta.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado registrar la participación y función contextual de un Centro en un Acta, conservando fundamento e histórico y preservando un Centro principal único, sin modificar adscripción organizativa o atribuir otras funciones físicas.

**Association Gestor → Registrar la participación de un Centro en un Acta — Documentation exacta:**

> Gestor solicita y precisa la función de un Centro en un Acta bajo autorización específica y recibe el alcance conservado o sus límites, sin que el registro cambie adscripción organizativa o permita duplicar el Centro principal.

## 8. Aceptación y estado

**Primera consolidación 2026-10-13:** CU-049, DA-048 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierta gestión completa de Centros, sustitución del principal o adscripción organizativa.

Contraste material cerrado 2026-10-13 con imagen DA-048 — Registrar la participación de un Centro en un Acta(1).jpg y contraste estructural previo de fav(2).xmi: 24 nodos, dos particiones, 29 Control Flows, seis Decision Nodes, dos Merge Nodes y doce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Nombres de pasos 20/22 completos en imagen corregida. Merge 17 reúne nuevo/equivalente; Merge 21 cuatro impedimentos. Tres comunicaciones de 19/20/23 llegan al Fin 24. Cada Action una entrada, Inicio ninguna y Fin sin salida. Sin cambios pendientes en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 y NOM-004. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, rutas, dependencias, terminología, estados, fechas, trazabilidad y pendientes. Criterios literales con evidencia individual.

RF-CEN-002, RN-ACT-005 y RN-CEN-002 fundamentan función contextual mediante ActaCentro. DOM-003 §§7.3/7.4 vincula exactamente un Acta y un Centro por participación, con información propia. §7.5 permite distintas funciones de misma pareja cuando reglas lo admiten; no unicidad universal por pareja, fusión de etiquetas o clase asociativa diferente por función. Equivalencia completa incluye función, fundamento, alcance y contexto temporal pertinente. Reiteración conserva trazabilidad sin participación ficticia; novedad compatible conserva interpretación anterior sin duplicación o sobrescritura silenciosa.

RF-CEN-001/RN-CEN-001 y DOM-003 §7.2 mantiene adscripción organizativa independiente y opcional. Centro externo, independiente o colaborador no requiere Empresa asociada universalmente; participar no adscribe a Empresa del Acta, exige misma Empresa o acredita propiedad jurídica. Acta y Centro existentes, sin alta de identidades o Usuario obligatorio al Centro. Gestor canónico conforme a CU-000 §9.5 bis bajo autorización específica RN-SEG-001; Centro, Acta y Empresa no son Actores por su sola condición. Sin PRC específico inventado.

RF-CEN-003/RN-CEN-003 y DOM-003 §7.6 exige exactamente un ActaCentro clasificado como Centro principal por Acta, sin segunda referencia directa. Este registro conserva principal establecido; comprobar conjunto anterior y alcance resultante, no sólo relación aislada. Principal inexistente, múltiple o no determinable impide registro afirmativo sin reparación automática. Propuesta de segundo principal o sustitución no se admite como simple registro. Sustitución/finalización mantiene objetivo propio fuera de alcance; no se presenta como prohibición general para toda evolución futura. Principal equivalente no se duplica; Centro adicional o función no principal compatible puede registrarse preservando restricción. Dirección, antigüedad o etiqueta similar no determina principalidad.

Cuando corresponda clasificar función, usar apartado semántico pertinente y hoja admisible de Tipo, separados de adscripción y lugar. Principalidad siempre clasificada en ActaCentro. Ejemplos abiertos, sin catálogo cerrado; hojas compatibles futuras seleccionables sin código por hoja no implementan permiso, regla o capacidad normativa nueva. No inventar documentos, disponibilidad, adscripción, uso físico o capacitación universales. Condición esencial desconocida no demuestra validez. Restricciones reales de Acta/cierre se comprueban sin reapertura automática o prohibición absoluta de información posterior.

RF-CEN-004/RN-CEN-004/006 y DOM-003 §7.8 separa Centro, LugarPractica, LugarExamen y BuqueBase. Coincidencia espacial no fusiona identidad ni acredita habilitación o uso. Principal no obliga a realizar toda actividad allí ni excluye otros Centros/lugares. DOM-003 §7.7 distingue principal previsto en Plantilla de participación efectiva; cambios de Plantilla no alteran Actas creadas. CU-009 cubre preparación inicial; CU-011 asignación de recursos; CU-014 realización práctica; CU-016 participación en convocatoria y CU-048 adaptación. Compartir contexto no impone include/extend ni transforma Centro como fuente en otra participación automáticamente.

RN-AUD-001/002/003 conserva función e histórico independientes de Auditoria, sin reinterpretación por Tipo, Centro, Empresa, Configuracion o Plantilla modificados. Fechas pertinentes preservan naturaleza y precisión, sin duración, asistencia o timestamp universal. Comprobar alcance realmente conservado, fundamento, histórico/trazabilidad y coherencia conocida del principal. Parcialidad, fallo o indeterminación no acredita completitud; describir límite no satisface obligación esencial ausente. Fallo al comunicar/conservar no borra información válida ni presume rollback, ausencia absoluta de cambios o reparación automática.

DA-048 justificado por seis decisiones, dos Merge y tres comunicaciones finales. Guía de 24 pasos incorpora Documentation exacta junto al elemento y 29 conexiones al existir ambos extremos por referencia auxiliar/nombre; códigos fuera de nombres y Documentation UML. Gestor contiene Inicio, solicitud y precisión; Sistema valora función y conjunto, registra y conserva. Sin concurrencia, bucle o espera futura. Ajustes exclusivamente gráficos de pasos 20/22 confirmados por imagen actualizada; no se requiere nuevo XMI por ampliación de tamaño. Revisión visual complementa contraste estructural previo.

DS reevaluado después de materializar según DS-000 §§5/6.1: controles y orden explícitos en DA, sin intercambio temporal adicional confirmado de valor suficiente para otro diagrama. Ausencia de sistema externo no lo excluye; reevaluar ante interacción directa, comprobación externa interactiva o responsabilidades con mensajes relevantes. Sin identificador reservado. Guía CU revisada documentalmente, sin acreditar creación de Use Case/Association en futura vista temática.

Rutas conforme a NOM-001 §10.9 y NOM-004 §10.4: fuente CU en CU-08-recursos-logistica, DA en 02-gestion-academica por participación organizativa del Acta y guías por tipo. Índices y seguimiento coordinados; grupos no obligan a replicar carpetas CU ni cambiar modelo. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado; no se modifican por este cierre. No gestión completa de Centros, adscripción, sustitución del principal, lugares, cumplimiento o economía/comunicaciones automáticas. Sin pendiente esencial del objetivo delimitado; no se inicia clases, datos o implementación.

Contraste material cerrado 2026-10-13 con imagen DA-048 — Registrar la participación de un Centro en un Acta(1).jpg y contraste estructural previo de fav(2).xmi: 24 nodos, dos particiones, 29 Control Flows, seis Decision Nodes, dos Merge Nodes y doce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Nombres de pasos 20/22 completos en imagen corregida. Merge 17 reúne nuevo/equivalente; Merge 21 cuatro impedimentos. Tres comunicaciones de 19/20/23 llegan al Fin 24. Cada Action una entrada, Inicio ninguna y Fin sin salida. Sin cambios pendientes en Visual Paradigm.

El cierre conserva nombres, Documentation, particiones y conexiones; las actualizaciones documentales no requieren reconstrucción del diagrama.
Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar participación y función contextual de Centro en Acta existente. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo conforme a CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 identifica Gestor autorizado para registro de participación de Centro. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin intervención externa directa confirmada de Centro. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Valoración, histórico y conservación son responsabilidades del Sistema, no Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 distingue Centro, Acta, adscripción, función, Usuario y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa preparación CU-009, recursos CU-011, práctica CU-014, convocatoria CU-016 y adaptación CU-048. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | No crea un CU o clase asociativa por función o hoja de Tipo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No incorpora mantenimiento general, adscripción, lugares, sustitución del principal o actividades independientes. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita participación contextual sustentada y principal establecido preservado. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Gestor solicita registro o aporta novedad contextual compatible. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Acta/Centro identificables y acceso verificable; autorización, función y conjunto se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena contexto, función, principalidad, equivalencia, registro y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 contempla Centro externo, funciones múltiples, equivalencia y novedad compatibles. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 distingue impedimento de principalidad/contexto y fallo esencial de conservación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 distingue alcance conservado, límites e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Los tres resultados derivan de admisibilidad y conservación efectiva. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 refiere RN-ACT-005, RN-CEN-001/002/003/004/006, RN-SEG-001 y RN-AUD-001/002/003. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-CEN-002 fundamenta función; RF-CEN-003 restricción de conjunto; RF-CEN-001/004 fronteras. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | No inventa PRC específico ni equipara registro con asignación o docencia. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | DOM-003 §§7.2–7.8 diferencia adscripción, ActaCentro, principal y lugar físico. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Auditoria complementa histórico funcional sin sustituirlo ni convertirse en Actor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica al Gestor alcance real y motivos permitidos, sin crear Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.107/26.108 y RF-CEN-002/003 justifican selección y existencia. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 identifica aportación de fuentes sin reproducirlas íntegramente. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §2/7 distingue contexto funcional de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Registro y futuras actuaciones no imponen relación UML por orden temporal. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association Gestor justificada por solicitud, precisión y recepción del resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, endpoint, atributo físico, transacción o clase técnica impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes sustentan objetivo; histórico sólo podría apoyar contraste. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No traslada automáticamente Actor, relación o comportamiento histórico. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión completa mediante fuentes vigentes sin documentación antigua. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-048 justificado por función, principalidad del conjunto, equivalencia y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS reevaluado conforme a DS-000 §§5/6.1 tras contraste material. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | No hay intercambio temporal adicional confirmado con valor suficiente para nuevo DS. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No convierte cada concepto del texto en clase, Tipo o participante UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige crear o reutilizar el mismo Use Case y Association en futuras vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association coincide en guía; DA coincide con imagen/XMI. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no es cambio de un CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice general actualizado a Consolidado, con pendiente material de futura vista diferenciado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de primera consolidación 1.0. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Terminología canónica; códigos auxiliares fuera de nombres y Documentation UML. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendiente esencial dentro del registro; sustitución del principal mantiene objetivo propio. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, función, contexto y fundamento conservados para evolución compatible. |
