# CU-062 — Registrar una convocatoria oficial de Examen

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-062 — Registrar una convocatoria oficial de Examen |
| **Identificador** | CU-062 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-10-15 |
| **Descripción** | Permite al Gestor autorizado registrar internamente una convocatoria oficial de Examen para un Titulo existente, conservando identidad, procedencia y condiciones publicadas sin duplicación o alteración de convocatorias anteriores ni atribuir participación individual. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-016 · CU-055 · CU-057 · CU-061 · CU-062 · DA-061 |
| **Dependencias** | RF-EVA-005 · RN-EVA-007 · DOM-003 §§8.24/8.26/8.27 · RN-SEG-001 · RN-AUD-001/002/003 · RF-EVA-001 contextual · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | convocatoria oficial, Examen, TituloConvocatoriaExamen, procedencia, condiciones publicadas, identidad, equivalencia, histórico |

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

Conservar una convocatoria oficial de Examen como contexto reutilizable de un Titulo existente, con identidad inequívoca, procedencia y condiciones publicadas suficientes, mediante registro interno autónomo sin emitir o alterar su publicación oficial.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-07-examenes |
| Actor principal | Gestor bajo autorización específica de registro, Titulo, contexto y alcance real |
| Actores secundarios | Ninguno confirmado |
| Resultados | Convocatoria nueva o equivalente completa y alcance conservados; límites de conservación; registro impedido |

Selección en inventario §26.167 e inicio §26.168. RF-EVA-005/RN-EVA-007 y DOM-003 §§8.24/8.26/8.27 fundamentan conservar identidad y condiciones oficiales. CU concreta registro inicial, comprobaciones y revalidación como decisión de cobertura, sin atribuir Actor expreso o procedimiento detallado a fuentes que no lo establecen. Gestor canónico según CU-000 §9.5 bis; no PRC específico de registro inventado.

## 2. Alcance y fronteras

**Unidad:** una convocatoria oficial identificable correspondiente a un único Titulo existente. Solicitud de registro autónomo con necesidad y alcance precisados, sin Acta o AlumnoActa obligatorios. No importación masiva, emisión oficial, alta ficticia de Titulo/organismo/lugar, fusión de identidades o gestión completa de Examen. La publicación puede comprender varios Titulos; cada convocatoria se interpreta en su Titulo sin fusionarlas por compartir Documento. No Examen universal por existir Titulo: RF-EVA-001 conserva sus condiciones propias.

**Actor y ámbito:** Gestor canónico bajo RN-SEG-001 para registro, Titulo, contexto y alcance real, incluidas Empresas/ámbitos pertinentes cuando corresponda. Consultar publicación no autoriza registrar en cualquier contexto. Organismo competente, Titulo, Documento y convocatoria son fuentes/sujetos, no Actores secundarios sin interacción externa directa. Sin Administrador obligatorio, segundo aprobador, permiso universal entre Empresas o autoservicio supuesto. Autorización o regla esencial desconocida impide sin inventar política.

**Identidad y procedencia:** precisar Titulo/Examen, convocatoria concreta, organismo competente, publicación o referencia oficial suficiente y periodo/ámbito cuando resulten relevantes. Información publicada distinta de propuesta o interpretación interna. Nombre, año, Fecha, lugar o URL iguales no prueban identidad; varias convocatorias de mismo Titulo/año pueden ser distintas. No identificador oficial, URL, fichero o firma digital universales obligatorios inventados: datos y procedencia deben permitir interpretar inequívocamente esta convocatoria. Conservar Documento o Enlace no demuestra por sí solo autenticidad, aceptación o vigencia. Desconocimiento, ambigüedad o contradicción esenciales impide sin fabricar oficialidad o fusionar referencias.

**Contexto y condiciones:** recuperar reglas, Titulo, referencias oficiales, condiciones pertinentes y convocatorias ya conservadas antes de valorar. Conservar Fechas mediante Fecha/Tipo, periodos/Plazos, Documento o referencia pertinente, ámbito, Normativa, condiciones administrativas y lugares cuando sean necesarios para interpretar la convocatoria. Lista conceptual no exige todos los campos a toda convocatoria; ausencia conocida/no aplicabilidad distinta de desconocimiento esencial. Coherencia del conjunto, fuente, significado y alcance exigibles, sin registrar sólo partes aceptables de una propuesta cuyo componente esencial no esté sustentado.

**Temporalidad:** Fecha publicada, apertura/cierre o ampliación de inscripción, Fecha de Examen y actuación interna conservan naturaleza, precisión y fundamento; no Fecha genérica única, extremos exactos o zona horaria universales inventados. Puede haber varios periodos/Plazos cuando la publicación lo determine; no inscripción oficial automática. Convocatoria pasada puede requerir registro histórico legítimo: periodo cerrado no invalida por sí solo su existencia ni demuestra convocatoria abierta hoy. Valorar finalidad/momento y reglas reales. Fuente anterior o posterior no reinterpreta pasado sin fundamento de aplicación; no sustituir condiciones históricas por las actuales. No corregir datos oficiales dentro del registro para hacerlos compatibles.

**Lugares:** conservar referencias oficiales a cero o múltiples LugarExamen cuando corresponda, con significado y suficiencia conocidos. Cero referencias no demuestra ausencia de un lugar exigible. No elegir lugar asignado/efectivo de participación individual, sustituirlo por previsión de Acta o confundir LugarExamen y Centro. Si lugar esencial no es identificable, impedir o identificar objetivo responsable sin alta ficticia. DOM-003 §8.27 reserva denominación/representación de relación con contenido propio para cuando necesidad funcional esté consolidada; no crear clase asociativa por comodidad o definir ahora su implementación.

**Tipo:** sólo para Fechas y clasificaciones pertinentes. RF-CFG-005/RN-CFG-009 exige apartado general, significado, rama/anclaje y agrupadores/hojas u otras opciones admitidas por contexto. Hojas compatibles futuras por catálogo/reglas sin código por opción; etiquetas entre ramas con identidad contextual propia, sin duplicación de opción del mismo ámbito. No lista cerrada universal de Estados/Plazos, profundidad fija o capacidad nueva por etiqueta. Nodo disponible no acredita admisibilidad universal. Sin Tipo paralelo o administración de catálogo dentro del objetivo.

**Correspondencia y admisibilidad:** comprobar Titulo/Examen, identidad y procedencia oficiales, condiciones y alcance como conjunto. Referencia esencial insuficiente, identidad ambigua o incompatibilidad impide registro afirmativo, sin convertir ausencia de información en permiso. Misma identidad con condiciones nuevas, corregidas, incompletas o contradictorias ya conservadas no se duplica ni se sobrescribe mediante otro registro: identificar mantenimiento/actualización ajenos al registro inicial. Publicación rectificativa posterior no crea por sí sola nueva convocatoria; convocatoria realmente distinta requiere identidad/fundamento suficientes. No reparar información anterior dentro de este caso ni declarar completa toda gestión de convocatorias.

**Equivalencia:** misma convocatoria y Titulo, condiciones/procedencia, fundamento/alcance e información exigible realmente conservados. Nombre, año, Fecha o URL iguales no basta. Ante equivalente completo actual, conservar trazabilidad sin duplicación, reactivación o registro ficticio. Antecedente retirado/desconocido o identidad con conjunto incompleto no acredita equivalencia completa. Nueva convocatoria distinta admisible puede registrarse sin alterar la anterior.

**Revalidación:** antes de crear, comprobar identidad/correspondencia, Titulo, fuentes y condiciones, registros previos, autorización y alcance actuales. Aparición de equivalente, cambio relevante o indeterminación impide aplicar propuesta anterior sin duplicar, sobrescribir o ampliar silenciosamente. Nueva solicitud o actualización mantiene su objetivo responsable, sin bucle, bloqueo, transacción, rollback o reintento técnico impuestos.

No se añade confirmación explícita independiente por simetría con otros DA: Gestor precisa solicitud de incorporar información oficial, sin decidir nuevas condiciones o sustituir relaciones previas. Controles y revalidación siguen siendo exigibles; solicitud no acredita admisibilidad. Si se concreta en el futuro una decisión funcional de confirmación con efectos propios, se revisará su necesidad en la fuente. No se inventa ahora recorrido de no confirmación o cancelación posterior.

**Registro, conservación e histórico:** conservar identidad de TituloConvocatoriaExamen para exactamente un Titulo, condiciones y procedencia, fundamento/alcance e histórico/trazabilidad exigibles. Propuesta/recepción de publicación, registro y conservación efectiva diferenciados. Parcialidad/fallo/indeterminación esencial no acredita completitud, ausencia absoluta de efectos o reversión. Comunicar límite no satisface obligación esencial ausente; conservar lo válido conocido e identificar otra actuación sin ejecutarla. Incidencia de comunicación no borra registro válido. RN-AUD-001/002 preserva histórico funcional independientemente de Auditoria; RN-AUD-003 para trazabilidad de acciones relevantes. Valores/referencias suficientes sin copia/versionado íntegros universales.

Estado o condiciones actuales no reescriben convocatorias, participaciones, lugares efectivos o Resultados anteriores. El registro no obliga a usar convocatoria en Acta. Tampoco inscribe, admite o presenta Alumnos, acredita cumplimiento o genera Resultado. Tampoco demuestra publicación emitida por Sistema o autenticidad garantizada por mero almacenamiento. Otros objetivos comprobarán la aplicabilidad y condiciones para la actuación que realicen.

**Cobertura y fronteras:** CU-016 conserva identificación de candidata o referencia oficial y comprobaciones contextuales dentro de participar; este registro autónomo no extrae esos pasos ni crea include/requisito UML universal. CU-061 mantiene previsión de Acta y excluye alta/edición de convocatoria; CU-009 conserva preparación inicial. Aquí convocatoria reutilizable existe independientemente de Acta/AlumnoActa concretos. CU-055/057 conserva gestión documental/localización sin que registrar Documento/Enlace equivalga a registrar convocatoria o acreditar sus condiciones. Fuera actualizar/retirar convocatoria o corregir condiciones ya registradas, emitir publicación oficial, gestionar Normativa, crear lugares/Titulos, previsión, participación/Resultados, situación académica, tasas/cobros, reprogramación, comunicaciones automáticas, permisos/políticas ausentes, clases y persistencia. Cierres anteriores y demás mantenimientos conservados; no include/extend por contexto compartido.

## 3. Disparador y precondiciones

Gestor solicita registrar internamente una convocatoria oficial de Examen para un Titulo existente y precisa sus referencias, condiciones y alcance.

Titulo/contexto y al menos una publicación o referencia oficial identificable permiten iniciar comprobaciones. Autorización, oficialidad/correspondencia, suficiencia, identidad, admisibilidad y equivalencia se verifican en flujo; no se presuponen por señalar una URL o aportar Documento. No crear Titulo o convocatoria ficticios para habilitar recorrido ni imponer Acta/AlumnoActa previos.

## 4. Flujo principal

1. Gestor solicita registro; Sistema identifica Titulo/ámbito y comprueba autorización específica.
2. Gestor precisa convocatoria, procedencia, condiciones y alcance. Sistema recupera reglas, referencias oficiales y registros previos y comprueba suficiencia esencial.
3. Sistema contrasta identidad y correspondencia con Titulo, fuentes y antecedentes; comprueba inequívoco significado. Valora admisibilidad conjunta como registro inicial, distinguiendo misma convocatoria que requiere mantenimiento de nueva convocatoria o equivalente completo.
4. Si existe equivalente completo, conserva trazabilidad sin duplicación. Si propuesta nueva admisible, revalida contexto, fuentes, registros previos y alcance antes de crear; aparición de equivalente, cambio esencial o indeterminación impide propuesta anterior.
5. Sistema registra convocatoria nueva para un Titulo, conserva condiciones/procedencia y fundamento/alcance e histórico. Reúne nuevo/equivalente, comprueba conservación y comunica alcance o límites. Impedimento conserva motivo permitido y comunica sin registro ficticio.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Falta autorización | Impedir sin permiso universal |
| Fuente/identidad/condición esencial desconocida o contradictoria | No afirmar convocatoria válida o conjunto completo |
| Misma denominación/año/Fecha y convocatoria realmente distinta | Diferenciar por identidad oficial y contexto sustentados |
| Una publicación abarca varios Titulos | Interpretar convocatoria del Titulo concreto sin fusión por Documento común |
| Convocatoria pasada o plazo cerrado | Valorar finalidad histórica y reglas reales, sin afirmar inscripción abierta o invalidez universal |
| Condición o lugar no aplicable con ausencia conocida | Conservar significado sin exigir todos los campos conceptuales |
| Misma convocatoria y conjunto completo ya conservados | Conservar trazabilidad sin duplicación |
| Misma identidad con condiciones nuevas/incompletas/rectificadas | Identificar mantenimiento ajeno, sin duplicar o sobrescribir |
| Cambio esencial o equivalente surgido antes de crear | Impedir propuesta anterior sin ampliar o duplicar |
| Conservación parcial/fallida/indeterminada | Comunicar alcance/límites sin completitud o rollback presumidos |

## 6. Postcondiciones e histórico

Ante conservación exigible acreditada, convocatoria nueva o equivalente completa, Titulo único, identidad y condiciones/procedencia, fundamento/alcance e histórico/trazabilidad exigibles quedan interpretables. No publicación emitida por Sistema, apertura actual, participación o Resultado inferidos.

Impedimento conserva motivo/trazabilidad permitidos sin actualizar o reparar convocatorias anteriores. Límites informan alcance conocido sin afirmar completitud, ausencia absoluta de efectos o reversión. Histórico independiente de Auditoria; condiciones actuales no reescriben hechos anteriores.

## 7. Fuentes y representación UML

RF-EVA-005/RN-EVA-007 y DOM-003 §§8.24/8.26/8.27 directas para identidad, procedencia, condiciones, periodos/Plazos y lugares publicados. RF-EVA-001 recuerda no universalidad del Examen. RN-SEG-001/CU-000 §9.5 bis para autorización y Gestor; RN-AUD-001/002/003 para histórico/trazabilidad. RF-CFG-005/RN-CFG-009 sólo cuando Tipo proceda. CU-009/016/061 y CU-055/057 delimitan preparación, participación, previsión y gestión documental. No PRC específico, Actor expreso o integración con publicación oficial inventados; concreción trazable del procedimiento de registro interno.

Actor **Gestor**, Use Case **Registrar una convocatoria oficial de Examen**, Association sin nombre. Sin Actores secundarios, include, extend o generalización confirmados. Códigos fuera de nombres/Documentation.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado registrar internamente una convocatoria oficial de Examen para un Titulo existente, conservando identidad, procedencia y condiciones publicadas sin duplicación o alteración de convocatorias anteriores ni atribuir participación individual.

**Documentation exacta de la Association Gestor → Registrar una convocatoria oficial de Examen:**

> Gestor solicita y precisa el registro de una convocatoria oficial de Examen para un Titulo existente bajo autorización específica y recibe la convocatoria y alcance conservados o sus límites, sin emitir la publicación oficial, modificar condiciones anteriores o inscribir Alumnos.

DA-061 justificado por suficiencia de condiciones/procedencia, identidad/correspondencia, admisibilidad, equivalencia/revalidación y conservación. Dos particiones Gestor/Sistema, sin concurrencia, espera o cancelación definida.

DS evaluado según DS-000 §§5/6.1: precisión de información oficial, controles y conservación ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar portal, proveedor o servicio de convocatorias para lifelines; ausencia de sistema externo no excluye DS. Reevaluar ante mensajes relevantes entre responsabilidades. Sin identificador reservado; UCD diferido a futura vista temática útil.

Fuente CU en CU-07-examenes y DA en 02-gestion-academica; guías por tipo. Rutas en inventario §26.168. Carpetas existentes sin renumerar o cambiar paquetes/modelos Visual Paradigm.

## 8. Aceptación y estado

**Primera consolidación 2026-10-15:** CU-062, DA-061 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36); sin cancelación o no confirmación definida en este registro. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Actualización/retirada de convocatorias y ajustes de otros diagramas mantienen fronteras y seguimiento independientes.

Contraste material cerrado 2026-10-15 con imagen DA-061 — Registrar una convocatoria oficial de Examen.jpg y fav(1).xmi de esta unidad: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes, sin diferencias, duplicados o elementos adicionales. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 cinco impedimentos desde 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan a Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Flujos sin nombre, nombres íntegros visibles y recorridos legibles, con cruces diferenciados de convergencias mediante saltos. Sin Fork/Join, bucle, espera, no confirmación o interrupción definidos. Sin correcciones materiales pendientes en Visual Paradigm para este DA.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura del CU.

RF-EVA-005/RN-EVA-007 y DOM-003 §§8.24/8.26/8.27 fundamentan conservar identidad, procedencia y condiciones publicadas de TituloConvocatoriaExamen. Una convocatoria corresponde a un único Titulo existente y no es sólo Fecha de calendario. Periodos/Plazos y lugares oficiales conservan significado propio. Registro interno distinto de emitir la convocatoria por el organismo o modificar condiciones oficiales. CU concreta solicitud, precisión, controles y revalidación como decisión de cobertura, sin atribuir Actor expreso o procedimiento detallado a fuentes que no lo establecen, ni inventar PRC específico.

Gestor canónico según CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 para registro, Titulo, contexto y alcance real, incluidas Empresas/ámbitos pertinentes. Identidad de acceso, papel funcional y autorización diferenciados. Consultar publicación no autoriza registrar en cualquier contexto. Organismo, Titulo, Documento y convocatoria son fuentes/sujetos, no Actores sin interacción externa directa. Sin Administrador, segundo aprobador, autoservicio o permiso entre Empresas universales inventados. Desconocimiento esencial impide sin política ficticia.

Una convocatoria oficial identificable por actuación, para Titulo existente, sin Acta/AlumnoActa obligatorios. Sin importación masiva, alta ficticia de Titulo/lugar/organismo, fusión o emisión oficial. RF-EVA-001 recuerda que no todos los Titulos exigen Examen. Publicación compartida por varios Titulos no fusiona convocatorias; nombre, año, Fecha, lugar o URL iguales no acreditan identidad. Varias convocatorias del mismo Titulo/año pueden ser distintas. Procedencia y datos suficientes deben distinguir convocatoria y contexto, sin número oficial, URL, fichero o firma digital obligatorios universales inventados. Guardar Documento/Enlace no demuestra por sí solo autenticidad, aceptación o vigencia; fuente esencial desconocida/ambigua/contradictoria impide registro afirmativo sin fabricar oficialidad.

Recuperar reglas, Titulo, referencias oficiales y convocatorias previas. Condiciones temporales, territoriales, administrativas, normativas, Documentos y lugares se conservan cuando sean necesarios para interpretar esta convocatoria. Lista conceptual no obliga a todos los campos en cada registro. Ausencia conocida o no aplicabilidad distinta de desconocimiento esencial; propuesta conjunta con componente esencial no sustentado no se aplica parcialmente como completa. Condiciones no se alteran para hacer compatible la propuesta ni se confunden con participación individual.

Temporalidad mediante Fecha/Tipo cuando corresponde: Fecha publicada, apertura/cierre/ampliación, Fecha de Examen y actuación interna diferenciadas, con naturaleza, precisión y fundamento pertinentes. Sin Fecha genérica única, extremos exactos o zona horaria universales inventados. Varios periodos/Plazos pueden proceder de la publicación; su existencia no inscribe oficialmente al Alumno. Periodo cerrado no invalida por sí solo existencia de convocatoria pasada; finalidad/momento y reglas reales permiten interpretar registro histórico legítimo sin afirmar inscripción abierta hoy. Fuentes actuales no sustituyen condiciones históricas o reinterpretan pasado sin fundamento de aplicación.

Lugares oficiales: cero o múltiples referencias cuando correspondan, sin que cero demuestre inexistencia de un lugar exigible. LugarExamen distinto de Centro y del lugar previsto, asignado o efectivamente utilizado por participación individual. Lugar esencial no identificado no se inventa para continuar. DOM-003 §8.27 reserva denominación/representación de relación con contenido propio para necesidad consolidada: no nueva clase asociativa por comodidad o diseño estructural anticipado. No se declara cubierta gestión universal de lugares.

Tipo conserva descripción general, significado y rama/anclaje, agrupadores/hojas y otras opciones expresamente admitidas según RF-CFG-005/RN-CFG-009. Hojas compatibles futuras por catálogo/reglas sin código por opción; etiquetas entre ramas con identidad contextual, sin duplicación de opción del mismo ámbito. No catálogo cerrado universal de Estados/Plazos, profundidad fija, Tipo paralelo o capacidad nueva por etiqueta. Disponibilidad de nodo no acredita admisibilidad universal. Registro no administra catálogo o completa políticas ausentes.

Correspondencia inequívoca con Titulo y procedencia precede admisibilidad conjunta de condiciones y alcance. Misma identidad ya conservada con condiciones nuevas, rectificadas, incompletas o contradictorias requiere mantenimiento ajeno: no se duplica ni sobrescribe por registro inicial. Publicación rectificativa no genera automáticamente nueva convocatoria; convocatoria realmente distinta requiere fundamento suficiente. No reparación o fusión de antecedentes. Equivalente completo exige misma convocatoria/Titulo, condiciones/procedencia, fundamento/alcance e información exigible realmente conservados, sin reactivación o registro ficticio. Ante equivalente actual, conservar trazabilidad sin duplicación.

Antes de crear, revalidar identidad/correspondencia, Titulo, fuentes/condiciones, registros previos, autorización y alcance. Aparición de equivalente, cambio relevante o indeterminación impide propuesta anterior sin duplicar, sobrescribir o ampliar silenciosamente. Otra solicitud o actualización conserva objetivo responsable; sin bucle, bloqueo, transacción, rollback o reintento técnico impuestos. No se añade confirmación independiente por simetría: Gestor precisa incorporar información oficial, sin decidir condiciones nuevas o sustituir relaciones. Solicitud no acredita admisibilidad y revalidación sigue exigible. Si futura decisión de confirmación aporta efectos propios, se revisará fuente; no se presenta como pendiente esencial actual o se inventa cancelación posterior.

Solicitud/propuesta, recepción de publicación, registro y conservación efectiva diferenciados. Conservar convocatoria para Titulo único, condiciones/procedencia, fundamento/alcance e histórico/trazabilidad exigibles. Parcialidad/fallo/indeterminación esencial no acredita completitud, ausencia absoluta de efectos o reversión; comunicar límites no satisface obligación esencial ausente. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Fallo de comunicación no borra registro válido. RN-AUD-001/002 exige preservar histórico independientemente de Auditoria; RN-AUD-003 aporta trazabilidad de acciones relevantes. Valores/referencias suficientes sin copia/versionado íntegros universales.

Estado o condiciones actuales no reescriben convocatorias, previsiones, participaciones, lugares efectivos o Resultados anteriores. Registro no emite publicación, demuestra apertura actual, obliga a usar convocatoria en Acta, inscribe/admite/presenta Alumnos o acredita Resultado. CU-016 conserva identificación de candidata/referencia oficial y controles contextuales dentro de participación: no se extraen pasos ni se impone include o prerrequisito UML universal. CU-061 conserva mantenimiento de previsión y CU-009 preparación inicial. CU-055/057 conserva gestión documental/localización, distinta de registrar convocatoria o acreditar condiciones. Fuera actualizar/retirar convocatoria ya registrada o corregir condiciones, emitir publicación, crear sujetos/lugares, gestionar Normativa, previsión, participación, Resultados, situación académica, tasas/cobros, reprogramación, comunicaciones automáticas, permisos/políticas ausentes y persistencia. Cierres previos y estados de fuentes conservados.

DA-061 y guía: 26 pasos y 32 conexiones al existir extremos con nombre completo/código auxiliar; Documentation junto a diagrama, particiones y todos los nodos, incluidas decisiones y Merge. Siete decisiones, dos Merge, tres comunicaciones terminales. Sin concurrencia de ejecución, cancelación/no confirmación, interrupciones o notas UML: criterios DA 17/25/26/36 no aplicables. Resto de 39 criterios conforme con evidencia individual; CU 45 conformes y tres no aplicables. Imagen y XMI revisados independientemente, ambos conformes desde esta entrega, sin omisiones o ajustes gráficos pendientes. No se atribuyen correcciones inexistentes o conformidad a otros diagramas del XMI.

DS reevaluado según DS-000 §§5/6.1: precisión de información oficial, controles y conservación suficientemente ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar portal/proveedor/servicio para lifelines; ausencia de sistema externo no excluye DS. Reevaluar ante mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU revisada documentalmente: Gestor, Use Case, Association y Documentation coincidentes; materialización/contraste en futura vista temática útil permanece pendiente, sin acreditarla. No UCD individual aislado.

Rutas verificadas: CU-07-examenes, DA 02-gestion-academica y guías por tipo. Índices/panel coordinados: 61 DA en diez grupos, veintiuno en gestión académica. Carpetas existentes, sin renumeración o cambios de paquetes/modelos UML. Terminología vigente preservada y textos UML sin códigos internos. Otros ajustes terminológicos conservan seguimiento independiente. Sin agrupamientos, clases, datos o implementación y ningún pendiente esencial que impida comprender el objetivo delimitado. Evolución posterior conserva identidad, trazabilidad y responsabilidad documental.

Contraste material cerrado 2026-10-15 con imagen DA-061 — Registrar una convocatoria oficial de Examen.jpg y fav(1).xmi de esta unidad: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes, sin diferencias, duplicados o elementos adicionales. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 cinco impedimentos desde 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan a Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Flujos sin nombre, nombres íntegros visibles y recorridos legibles, con cruces diferenciados de convergencias mediante saltos. Sin Fork/Join, bucle, espera, no confirmación o interrupción definidos. Sin correcciones materiales pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad. Contraste material conservado, sin nuevas correcciones o reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar internamente convocatoria oficial para Titulo existente con identidad, procedencia y condiciones publicadas. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1/7 concreta Gestor bajo autorización de registro, Titulo, contexto y alcance real. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin interacción externa adicional; organismo, Documento, Titulo y convocatoria son fuentes/sujetos. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Contraste de identidad, revalidación y conservación son responsabilidades, no Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 diferencia Actor funcional, identidad de acceso y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 distingue participación CU-016, previsión CU-061 y gestión documental CU-055/057. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Una convocatoria para un Titulo; no CU por campo, periodo, lugar o condición. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Fuera emisión oficial, actualización de convocatoria anterior, inscripción, Resultados y gestión universal de Examen. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita registro inicial de información oficial reutilizable, sin Acta/AlumnoActa obligatorios. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Gestor solicita registro interno de convocatoria oficial para Titulo existente. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Titulo y referencia oficial identificables permiten iniciar; autorización, suficiencia y admisibilidad se verifican en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena solicitud/datos, contexto, identidad, admisibilidad/equivalencia, revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 distingue convocatorias homónimas, pasado legítimo, ausencia conocida y equivalente completo. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | Desconocimiento, contradicción, incompatibilidad y cambio previo separados de conservación limitada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: convocatoria nueva/equivalente y alcance, límites de conservación o impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Tres resultados derivados de admisibilidad, revalidación y conservación efectiva. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | RF-EVA-005/RN-EVA-007/DOM directas, SEG/AUD y CFG referidas desde fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-EVA-005 directo para conservación de condiciones; RF-EVA-001 contextual sin Examen universal. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | Registro autónomo no se confunde con PRC-006/participación ni inventa PRC específico. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Convocatoria oficial, publicación, Fecha, Plazo, lugar y participación mantienen significados distintos. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Histórico funcional independiente de Auditoria, sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica convocatoria/alcance, límites o motivo, sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.167–26.169 traza selección, inicio y contraste material cerrado. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Fuentes referidas por aportación, sin reproducir íntegramente catálogos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Pertenencia convocatoria–Titulo distinta de Association Gestor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Usar convocatoria como contexto no crea include/extend con previsión o participación. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association responde a solicitud/precisión y recepción del alcance conservado o sus límites. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin portal obligatorio, proveedor, agenda, columnas, transacción o rollback impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; histórico sólo como eventual apoyo, sin copia automática. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora identificadores, Actores o soluciones históricas automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión por fuentes actuales sin reconstruir documentación antigua. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-061 justificado por identidad/procedencia, suficiencia, admisibilidad/equivalencia y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado y reevaluado según DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA explicita recorrido; sin colaboración temporal adicional suficientemente definida ahora. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Publicación, Titulo u organismo no son Actores por existir; relación con lugar no crea clase asociativa por comodidad. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía prevé reutilizar Use Case en futuras vistas sin duplicación conceptual. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation fuente/guía coincide; imagen y XMI de DA conformes sin correcciones. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación, no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado, materialización futura diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de 1.0 conforme a ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | TituloConvocatoriaExamen, Fecha/Tipo y LugarExamen canónicos; textos UML sin códigos internos. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Información esencial insuficiente impide registro; sin pendiente esencial del objetivo delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad y condiciones/procedencia históricas preservadas sin reescribir participaciones o Resultados. |
