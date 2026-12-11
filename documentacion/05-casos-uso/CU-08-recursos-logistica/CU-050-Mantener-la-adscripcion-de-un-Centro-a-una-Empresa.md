# CU-050 — Mantener la adscripción de un Centro a una Empresa

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-050 — Mantener la adscripción de un Centro a una Empresa |
| **Identificador** | CU-050 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-13 |
| **Descripción** | Permite al Gestor autorizado mantener la adscripción organizativa opcional de un Centro a una Empresa, estableciendo, cambiando o retirando la relación cuando proceda y conservando fundamento e histórico, sin modificar automáticamente su participación o principalidad en Actas. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-011 · CU-049 · CU-050 · DA-049 |
| **Dependencias** | RF-CEN-001 · RN-CEN-001 · RN-CEN-002/003 y RF-CEN-002/003 como fronteras · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §7.2 y §§7.3–7.8 como fronteras |
| **Palabras clave** | Centro, Empresa, adscripción opcional, relación organizativa, Tipo, confirmación, histórico |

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

Mantener la situación de adscripción organizativa de un Centro existente, conservando relación con una Empresa o ausencia conocida de adscripción cuando proceda, junto con fundamento, alcance e histórico interpretables.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor bajo autorización específica para mantenimiento de adscripción |
| Actores secundarios | Ninguno confirmado |
| Resultados | Situación organizativa cambiada o equivalente conservada; límites de conservación; propuesta no confirmada; mantenimiento impedido |

Selección en inventario §26.112 e inicio §26.113. RF-CEN-001/RN-CEN-001 y DOM-003 §7.2 fundamentan relación opcional e independiente de ActaCentro. Establecer, cambiar o retirar la adscripción concreta el mantenimiento solicitado; no se atribuye a las fuentes un procedimiento ya detallado ni permiso universal para desvincular. Confirmación explícita y revalidación posterior constituyen el recorrido funcional elegido para cambios, sin inventar otro aprobador o un PRC específico. Gestor conforme a CU-000 §9.5 bis; Centro y Empresa son sujetos, no Actores por existir.

## 2. Alcance y fronteras

Identificar Centro y contexto de acceso; verificar autorización; recuperar adscripción conocida, antecedentes y restricciones pertinentes; precisar situación propuesta y fundamento; valorar admisibilidad; distinguir equivalencia completa de cambio; presentar y confirmar propuesta concreta; revalidar referencia y propuesta; aplicar únicamente cambio admisible confirmado; conservar situación, fundamento e histórico; verificar alcance exigible y comunicar resultado real, límites, no confirmación o impedimento.

**Identidades y opcionalidad:** Centro existente e identificable. Empresa existente e identificable cuando la propuesta conserva o establece adscripción; no exigir Empresa de destino para retirada o ausencia legítima de adscripción. DOM-003 §7.2 permite como máximo una Empresa vigente por Centro y múltiples Centros por Empresa. Ausencia conocida de adscripción es válida; información no recuperable, contradictoria o desconocida no demuestra ausencia. Varias adscripciones vigentes incompatibles impiden mantenimiento afirmativo con este recorrido; no elegir una arbitrariamente ni reparar histórico por defecto.

**Operaciones:** establecimiento cuando Centro sin Empresa debe quedar adscrito a Empresa concreta; cambio cuando se sustituye Empresa vigente por otra; retirada cuando deja de existir adscripción organizativa y procede conservar Centro sin Empresa. No borrar Centro o Empresa. Valorar fundamento y condiciones aplicables para cada operación; ser opcional no concede retirada incondicional. La modificación de naturaleza o información organizativa relevante de una relación también se valora como propuesta, aunque coincida Empresa. No presentar este caso como edición libre de todos los datos del Centro.

**Fundamento y restricciones:** comprobar autorización específica, identidad, situación conocida, relación organizativa real y límites del contexto. No deducir adscripción por dirección, proximidad, pertenencia de un Usuario, participación en Acta o coincidencia de etiquetas. No imponer contrato, propiedad jurídica, capacidad física, documentos, aprobación externa o pertenencia a la misma Empresa de todas las Actas como requisitos universales. Información esencial insuficiente impide afirmar admisibilidad. Relación organizativa no equivale automáticamente a propiedad jurídica.

**Tipo:** cuando exista necesidad funcional de distinguir naturaleza de la relación Empresa–Centro, utilizar apartado semántico pertinente y hoja admisible. Apartados generales y hojas seleccionables diferenciados; la clasificación de adscripción se mantiene separada de función del Centro en Acta o clasificación de lugar. No imponer Tipo universal o catálogo cerrado. Hojas compatibles futuras ampliables y seleccionables sin código por hoja; nueva etiqueta no crea regla, permiso o capacidad normativa. Si se retira relación, conservar interpretación de clasificación anterior sin atribuir a una relación vigente inexistente su naturaleza histórica.

**Equivalencia:** comparar Centro, Empresa o ausencia conocida, naturaleza pertinente, fundamento, alcance y contexto temporal exigibles. Identidad de Empresa o etiqueta sola no acredita equivalencia completa. Si la situación solicitada ya está completa y sustentada, conservar trazabilidad de solicitud y alcance anterior verificado sin otra relación o cambio ficticios. Novedad relevante, incluso con igual Empresa, sigue valoración y confirmación de cambio. Ausencia conocida equivalente tampoco crea relación con una Empresa ficticia. Una falta esencial no se oculta como equivalencia.

**Propuesta y confirmación:** ante cambio presentar alcance concreto: situación de referencia y situación propuesta, establecimiento, cambio o retirada, fundamento y consecuencias conocidas. Gestor confirma esa propuesta específica. Confirmar no aplica todavía ni sustituye autorización o admisibilidad. Si no confirma, no ejecutar esta propuesta; conservar respuesta y comunicar no confirmación sin borrar relación anterior. No tratar rechazo como fallo técnico o reversión de un cambio ya aplicado. No una espera futura o petición a otro Actor.

**Revalidación:** después de confirmar y antes de aplicar, comprobar que Centro, situación de referencia, propuesta, autorización y condiciones siguen sustentados. Si referencia o condiciones relevantes ya no permiten aplicar lo confirmado, impedir esa aplicación; no sustituir silenciosamente por otra propuesta o sobrescribir cambios intervenidos. Este control expresa coherencia funcional sin fijar bloqueo, transacción, servicio, repositorio o tecnología. Nuevo planteamiento requiere nueva actuación; no bucle indefinido. Información esencial indeterminada no se interpreta como continuidad.

**Participaciones y principalidad:** RN-CEN-001/002 y DOM-003 §§7.2/7.3 distingue adscripción organizativa de ActaCentro. La adscripción no se establece automáticamente al participar ni al seleccionar principal. El cambio o retirada no modifica automáticamente funciones, participaciones, Centro principal, Empresa responsable del Acta o hechos académicos anteriores. No exigir coincidencia empresarial universal ni revalidar todas las Actas por defecto; comprobar restricciones reales cuando procedan. RN-CEN-003 y DOM-003 §7.6 mantiene principalidad en ActaCentro; este CU no sustituye principal ni repara conjunto académico. Centro sin Empresa puede participar cuando sus reglas lo permitan, sin otorgar por ello autorización automática para cualquier actuación futura.

**Fechas y conservación:** conservar contexto temporal con naturaleza y precisión pertinentes, sin imponer timestamp universal o fecha jurídica ficticia. Distinguir situación vigente, propuesta confirmada, aplicación conocida y antecedentes históricos. RN-AUD-001/002/003 mantiene interpretación de relación anterior independiente de Auditoria y de cambios posteriores de Empresa, Centro, Tipo o Configuracion. Retirada conserva ausencia conocida junto al antecedente; no borra relación anterior del histórico. No elegir representación técnica anticipada. Comprobar situación, fundamento, histórico/trazabilidad y alcance efectivamente conservados. Fallo, parcialidad o indeterminación esenciales no se presentan como mantenimiento completo; describir límite no satisface obligación esencial ausente. Fallo al conservar o comunicar no demuestra ausencia absoluta de cambios, rollback o reparación automática.

**Fronteras:** CU-049 registra función contextual del Centro en Acta y excluye adscripción. CU-009 conserva preparación inicial del Acta; CU-011 asigna recursos a actividades. Compartir contexto no impone include/extend. Separar Centro organizativo de LugarPractica, LugarExamen y BuqueBase; coincidencia física no fusiona funciones. No alta/mantenimiento completo de Centro o Empresa, propiedad jurídica, Usuario del Centro, permisos, perfil de Configuracion, participación o sustitución de principal, planificación, recursos, condiciones del Acta, docencia, práctica/examen, cumplimiento académico, cierre/reapertura o generación automática de economía/comunicaciones.

## 3. Disparador y precondiciones

Gestor necesita reflejar una situación organizativa real o una modificación sustentada de la adscripción de un Centro a una Empresa.

Centro existente e identificable y contexto de acceso verificable. Empresa de destino identificable sólo cuando se proponga una adscripción. Autorización, situación conocida, suficiencia, admisibilidad, equivalencia y continuidad se comprueban en recorrido; no se presuponen por existir identidades. No es precondición que Centro ya disponga de Empresa.

## 4. Flujo principal

1. Gestor solicita mantenimiento; Sistema identifica Centro y comprueba autorización específica.
2. Sistema recupera adscripción actual conocida, contexto y antecedentes y comprueba suficiencia.
3. Gestor precisa situación propuesta, operación y fundamento; Sistema valora relación, clasificación cuando proceda y restricciones.
4. Sistema comprueba admisibilidad y equivalencia completa. Ante equivalencia conserva trazabilidad y alcance verificado sin cambio ficticio.
5. Ante cambio admisible, Sistema presenta situación de referencia y propuesta concreta; Gestor confirma o no confirma.
6. Si confirma, Sistema revalida referencia, propuesta, autorización y condiciones antes de aplicar. Si ya no sigue siendo admisible, impide aplicación.
7. Sistema aplica establecimiento, cambio o retirada sustentados y conserva situación organizativa, fundamento e histórico exigibles.
8. Sistema reúne situación modificada o equivalente, comprueba conservación exigible y comunica situación/alcance o límites. No confirmación e impedimento tienen comunicaciones propias.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Falta de autorización, Centro no identificable o contexto insuficiente | Impedir actuación afirmativa; conservar motivo y comunicar límites permitidos |
| Centro sin adscripción conocida y propuesta de Empresa | Valorar establecimiento, sin exigir relación anterior |
| Cambio a otra Empresa existente | Valorar sustitución organizativa; conservar antecedente y como máximo una Empresa vigente |
| Retirada sustentada | No exigir Empresa de destino; conservar ausencia conocida y antecedente sin borrar identidades |
| Adscripción desconocida o varias vigentes incompatibles | No asumir ausencia ni seleccionar referencia arbitraria; impedir este mantenimiento |
| Naturaleza o información relevante nueva con misma Empresa | No equivalencia automática; valorar y confirmar propuesta concreta |
| Situación completa equivalente, incluida ausencia conocida | Conservar trazabilidad sin relación o cambio ficticios |
| Propuesta inadmisible o clasificación ajena | No aplicar ni sustituir fundamento por etiqueta |
| Gestor no confirma | No ejecutar propuesta; conservar respuesta y comunicar no confirmación |
| Referencia, autorización o condiciones dejan de sustentar lo confirmado | Impedir aplicación de esa propuesta sin sobrescritura silenciosa |
| Conservación parcial, fallida o indeterminada | Comunicar alcance conocido y límites; no afirmar completitud o rollback |
| Actas donde participa Centro | No reescribir participaciones o principalidad por cambio organizativo |

## 6. Postcondiciones e histórico

Cuando conservación exigible esté acreditada, situación organizativa modificada o equivalente, fundamento y alcance quedan interpretables. Centro puede conservar una Empresa o ausencia conocida. Histórico anterior no se reinterpreta ni depende exclusivamente de Auditoria. Resultado no confirma propiedad jurídica, uso físico o nueva participación académica.

No confirmación conserva respuesta sin ejecutar esa propuesta. Impedimento previo conserva motivo permitido y no ejecuta el cambio solicitado. Límites de conservación informan estado conocido sin declarar mantenimiento completo, ausencia absoluta de efectos o reversión automática. Participaciones y principalidad previas no se modifican automáticamente.

## 7. Fuentes y representación UML

Fuentes directas: RF-CEN-001, RN-CEN-001 y DOM-003 §7.2. RN-CEN-002/003, RF-CEN-002/003 y DOM-003 §§7.3–7.8 delimitan independencia de participación, principalidad y lugares. RN-SEG-001 rige autorización; RN-AUD-001/002/003 conservación e histórico. CU-000 §9.5 bis mantiene Actor Gestor canónico. RF-000 y DOM-002 mantienen sus estados; no consolidarlos por crear este caso.

Actor principal **Gestor**, Use Case **Mantener la adscripción de un Centro a una Empresa** y Association sin nombre. Identificador documental fuera del nombre y de Documentation UML. Sin actores secundarios, include, extend o generalización confirmados. No crear Actor Centro o Empresa por representar sujetos.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado mantener la adscripción organizativa opcional de un Centro a una Empresa, estableciendo, cambiando o retirando la relación cuando proceda y conservando fundamento e histórico, sin modificar automáticamente su participación o principalidad en Actas.

**Documentation exacta de la Association Gestor → Mantener la adscripción de un Centro a una Empresa:**

> Gestor solicita y precisa la situación organizativa de un Centro, confirma el cambio propuesto bajo autorización específica y recibe la adscripción o ausencia de Empresa conservadas y sus límites, sin autorización universal ni modificación automática de participaciones en Actas.

DA-049 aporta opciones, controles, confirmación y revalidación, equivalencia, histórico y resultados separados. Dos particiones Gestor/Sistema. DS evaluado según DS-000 §§5/6.1: el orden confirmar–revalidar–aplicar es significativo y queda explícito en DA; no se ha definido otra colaboración temporal de valor suficiente. Ausencia de sistema externo no excluye DS por sí sola. Reevaluar cuando se precisen responsabilidades con mensajes relevantes o colaboración interactiva; sin identificador reservado. UCD diferido a futura vista temática útil; no iniciar diseño técnico.

Guías y fuente DA separadas; rutas completas en preparación de ambas guías e inventario §26.113. Fuente CU en CU-08-recursos-logistica, fuente DA en nuevo grupo 08-organizacion. Guías por tipo; no modificar organización UML por agrupación documental.

## 8. Aceptación y estado

**Primera consolidación 2026-10-13:** CU-050, DA-049 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; pendientes materialización/contraste de Use Case y Association en futura vista temática. DS evaluado sin nuevo identificador. No se declara cubierta gestión completa de Centro/Empresa o sustitución de principal en Acta.

Contraste material cerrado 2026-10-13 mediante imagen DA-049 — Mantener la adscripción de un Centro a una Empresa(1).jpg y fav(5).xmi: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación y decisión de confirmar (13/14) contenidas en Gestor; presentación (12), revalidación (15/16) y aplicación (17) en Sistema. Merge 20 recibe 11/19; Merge 26 recibe impedimentos de 4/6/9/16. Cuatro comunicaciones 22/23/25/28 llegan al Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; no cambios pendientes en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§10.9/14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces, rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental y material diferenciadas.

RF-CEN-001/RN-CEN-001 y DOM-003 §7.2 sustentan adscripción opcional de Centro existente, como máximo una Empresa vigente por Centro y múltiples Centros por Empresa. Ausencia conocida es legítima; desconocimiento o varias adscripciones incompatibles no acreditan ausencia ni referencia válida. Empresa existente cuando se proponga adscripción; retirada no exige destino empresarial ni borra identidades. Naturaleza organizativa no acredita propiedad jurídica. No coincidencia universal con Empresa de todas las Actas.

Establecimiento, cambio y retirada sustentados concretan mantenimiento sin permiso universal de desvinculación. Nueva información relevante puede exigir propuesta aun coincidiendo Empresa. Equivalencia completa considera Centro, Empresa o ausencia conocida, naturaleza pertinente, fundamento, alcance y contexto temporal; misma Empresa o etiqueta no basta. Reiteración completa conserva trazabilidad sin cambio ficticio. Propuesta concreta presentada se confirma por Gestor y se revalida antes de aplicación, sin atribuir al RF ese procedimiento literal. Confirmar no aplica ni elude autorización; no confirmación tiene recorrido propio y no cancela un cambio aplicado. Pérdida de sustento de referencia, propuesta, autorización o condiciones impide aplicar lo confirmado sin sobrescritura silenciosa. No bucle, espera futura, aprobador adicional o tecnología anticipados.

Gestor canónico según CU-000 §9.5 bis bajo autorización específica RN-SEG-001; Centro/Empresa sujetos del dominio. No Actor Centro, Actor Empresa, Persona con permiso universal o PRC específico inventado. Cuando se diferencie naturaleza de relación, usar apartado semántico de Tipo y hoja admisible separados de función Centro en Acta o lugar. No clasificación universal o catálogo cerrado; hojas compatibles futuras seleccionables sin código por hoja no implementan reglas, permisos o capacidades normativas nuevas. Retirada conserva significado histórico de clasificación sin atribuirlo a relación vigente inexistente.

RF-CEN-002/003, RN-CEN-002/003 y DOM-003 §§7.3–7.8 delimita independencia de participación, principalidad y lugar físico. Cambio organizativo no reescribe ActaCentro, funciones, Centro principal, Empresa responsable del Acta o hechos académicos anteriores. No revalidación indiscriminada de todas las Actas; restricciones reales se comprueban cuando procedan. Centro sin Empresa puede participar conforme a reglas de cada actuación, sin autorización universal futura. CU-049 participación, CU-009 preparación inicial y CU-011 recursos mantienen sus ámbitos; compartir contexto no impone include/extend. Alta/mantenimiento general, principalidad, configuración completa, lugares, actividades y economía/comunicaciones automáticas fuera de alcance.

RN-AUD-001/002/003 conserva antecedente, situación, fundamento y contexto independientes de Auditoria y de cambios de Tipo, Centro, Empresa o Configuracion. Fechas pertinentes mantienen naturaleza y precisión, sin fecha jurídica ficticia o timestamp universal. Situación conocida, propuesta, confirmación, aplicación e histórico diferenciados. Comprobar conservación exigible; parcialidad, fallo o indeterminación no acreditan completitud. Describir límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática.

DA-049 justificado por controles, confirmación y revalidación, equivalencia, aplicación/conservación y resultados distintos. Guía de 29 pasos y 35 conexiones al existir ambos extremos, con Documentation junto a cada elemento y nombres de origen/destino junto a referencia auxiliar; códigos fuera de nombres/descripciones UML. Corrección material de pertenencia de 13/14 confirmada por imagen/XMI actualizados. No se altera contenido canónico para acomodar error de construcción. Sin Fork/Join, bucle o espera futura. Criterio DA 25 conforme por no confirmación voluntaria diferenciada de fallo e impedimento, sin afirmar reversión de cambio ya aplicado.

DS reevaluado tras materialización: orden confirmar–revalidar–aplicar significativo y explícito en DA; no colaboración temporal adicional suficientemente definida que justifique otro diagrama ahora. Ausencia de sistema externo no lo excluye; reevaluar cuando haya mensajes relevantes entre responsabilidades o colaboración interactiva. Sin identificador reservado. Guía CU revisada documentalmente con Documentation Actor/Use Case/Association coincidente; no acredita construcción material en futura vista temática.

Rutas verificadas: CU en CU-08-recursos-logistica, DA en 08-organizacion y guías por tipo. Nuevo grupo organizativo mantiene ocho grupos y 49 DA sin renumeración o cambio de paquetes UML. Índices y seguimiento coordinados. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierre no modifica esos estados ni inicia clases, datos o implementación. Sin pendiente esencial dentro del mantenimiento delimitado.

Contraste material cerrado 2026-10-13 mediante imagen DA-049 — Mantener la adscripción de un Centro a una Empresa(1).jpg y fav(5).xmi: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación y decisión de confirmar (13/14) contenidas en Gestor; presentación (12), revalidación (15/16) y aplicación (17) en Sistema. Merge 20 recibe 11/19; Merge 26 recibe impedimentos de 4/6/9/16. Cuatro comunicaciones 22/23/25/28 llegan al Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; no cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de esta unidad; los registros materiales previos se conservan como antecedentes. Nombres, Documentation, particiones y conexiones permanecen. Actualización documental sin reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: mantener adscripción organizativa opcional de Centro existente. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo y canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 identifica Gestor bajo autorización específica de mantenimiento. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin participación externa directa confirmada de Centro o Empresa. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Sistema valora, revalida y conserva; esas responsabilidades no se crean como Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 diferencia sujeto Centro/Empresa, contexto de acceso y autorización RN-SEG-001. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 diferencia CU-049 participación, CU-009 preparación y CU-011 recursos. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Establecimiento, cambio y retirada concretan un mismo resultado organizativo, sin CU por paso o hoja. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2 excluye alta general, principalidad, lugares y actividades independientes. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Centro existente, adscripción opcional, alcance organizativo y restricciones expresos. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: necesidad de reflejar situación organizativa o modificación sustentada. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 separa Centro identificable de autorización, suficiencia y admisibilidad comprobadas durante flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: contexto, propuesta, equivalencia, confirmación, revalidación, aplicación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: establecimiento, cambio, retirada y equivalencia con ausencia conocida. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 diferencia no confirmación, impedimento y conservación parcial/fallida/indeterminada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia situación conservada, límites, no confirmación e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Cuatro comunicaciones coherentes con decisión de confirmar y conservación real. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 refiere RN-CEN-001, RN-SEG-001 y RN-AUD-001/002/003; RN-CEN-002/003 como fronteras. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-CEN-001 fundamenta mantenimiento; RF-CEN-002/003 delimitan participación y principalidad. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | Sin PRC específico inventado; mantenimiento no se equipara a preparación o asignación de recursos. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | DOM-003 §7.2 conserva Centro → 0..1 Empresa y naturaleza organizativa distinta de propiedad. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §2/6 conserva antecedente e interpretación independientes de Auditoria; sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 informa al Gestor alcance conocido, no confirmación o impedimento sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Selección inventario §26.112 e inicio §26.113 derivados de RF-CEN-001. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 identifica fuentes y aportación sin reproducir íntegramente catálogo RF/RN. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Adscripción de dominio distinta de Association Actor–Use Case; no relaciones UML por compartir contexto. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Confirmar–revalidar–aplicar no crea relaciones entre casos sólo por secuencia temporal. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association Gestor justificada por solicitud, precisión, confirmación y recepción del resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin frameworks, atributos físicos, endpoints, transacción o bloqueo técnico impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes sostienen objetivo; histórico únicamente como posible apoyo de contraste. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora identificadores, Actores o comportamientos históricos automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Especificación comprensible mediante RF/RN/DOM vigentes sin consultar modelo antiguo. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-049 justificado por adscripción opcional, equivalencia, confirmación, revalidación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS reevaluado según DS-000 §§5/6.1 tras contraste material. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Orden explícito en DA; sin colaboración temporal adicional suficientemente definida para nuevo DS. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Centro y Empresa no se convierten automáticamente en nuevos Actores o clases técnicas. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige crear o reutilizar Use Case y Association en futuras vistas sin duplicarlos. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association idéntica en guía; DA material coincide con su fuente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU actualizado a Consolidado con pendiente material de futura vista separado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión guardada antes de primera consolidación 1.0 según ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Terminología Centro/Empresa/Tipo y códigos auxiliares fuera de nombres y Documentation UML. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendiente esencial dentro de mantenimiento delimitado; gestión completa de Centro y principalidad fuera de alcance. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Centro, situación, fundamento e histórico conservan identidad y trazabilidad para evolución compatible. |
