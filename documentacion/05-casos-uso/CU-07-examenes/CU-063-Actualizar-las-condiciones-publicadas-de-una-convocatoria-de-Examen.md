# CU-063 — Actualizar las condiciones publicadas de una convocatoria de Examen

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-063 — Actualizar las condiciones publicadas de una convocatoria de Examen |
| **Identificador** | CU-063 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-10-15 |
| **Descripción** | Permite al Gestor autorizado actualizar la representación interna de las condiciones publicadas de una convocatoria de Examen mediante propuesta confirmada y revalidada, conservando identidad, procedencia, aplicación e histórico sin modificar automáticamente participaciones o Resultados. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-016 · CU-017 · CU-018 · CU-037 · CU-038 · CU-061 · CU-062 · CU-063 · DA-062 |
| **Dependencias** | RF-EVA-005 · RN-EVA-007 · DOM-003 §§8.24/8.26/8.27 · RN-SEG-001 · RN-AUD-001/002/003 · RF-EVA-001 contextual · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | condiciones publicadas, convocatoria, aplicación temporal, procedencia, rectificación sustentada, confirmación, histórico |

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

Actualizar de forma sustentada las condiciones publicadas conservadas para una convocatoria de Examen existente, manteniendo identidad, procedencia, fundamento, aplicación e histórico, sin modificar la publicación del organismo o los hechos individuales automáticamente.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-07-examenes |
| Actor principal | Gestor bajo autorización específica sobre convocatoria, actuación y alcance real |
| Actores secundarios | Ninguno confirmado |
| Resultados | Actualización o condiciones equivalentes y alcance conservados; límites; propuesta no confirmada; actualización impedida |

Selección en inventario §26.171 e inicio §26.172. RF-EVA-005/RN-EVA-007 y DOM-003 §§8.24/8.26/8.27 fundamentan condiciones y cambios publicados de periodos/Plazos y lugares. CU concreta propuesta, confirmación/revalidación y controles ordinarios como decisión de cobertura sin atribuir Actor expreso o procedimiento detallado a fuentes que no lo establecen. Gestor canónico según CU-000 §9.5 bis; no PRC específico de actualización inventado.

## 2. Alcance y fronteras

**Unidad e identidad:** una propuesta conjunta acotada sobre TituloConvocatoriaExamen existente e inequívoca y su Titulo conocido. Misma identidad y pertenencia a Titulo, aunque cambien Fecha, Plazo, Documento, lugar o condición. No nueva convocatoria por cambio de datos, fusión, reasignación de Titulo o reparación de identidad ambigua. Nombre/año/URL coincidentes no prueban identidad. Convocatoria realmente distinta corresponde a registro CU-062. Una publicación que afecte a varias convocatorias se interpreta para la concreta: no actualización masiva implícita.

**Actor y ámbito:** Gestor canónico bajo RN-SEG-001 para convocatoria, actuación y alcance real, incluidas Empresas/contextos pertinentes. Acceder a publicación no autoriza actualizar cualquier ámbito. Organismo, Titulo, Documento, lugar y convocatoria son fuentes/sujetos, no Actores secundarios sin interacción externa directa. Sin Administrador obligatorio, segundo aprobador, permiso universal entre Empresas o autoservicio supuesto. Información esencial de autorización/regla desconocida impide sin política ficticia.

**Contexto y naturaleza:** recuperar identidad/Titulo, información anterior pertinente suficiente para interpretar cambios, fuentes, aplicación e histórico, nueva publicación/rectificación y referencias de usos afectados. Precisar modificación, ampliación, concreción o rectificación sustentada, qué cambia, qué se conserva y por qué. Distinguir publicación oficial posterior que altera condiciones de rectificación de cómo se incorporó la información publicada al Sistema. Esta distinción documenta procedencia y significado, no faculta al Gestor a decidir condiciones oficiales ni crea proceso universal de rectificación. Fuente suficiente determina contenido y aplicación; no atribuir al organismo un cambio que sólo subsana transcripción interna. Identidad, fuente, significado o aplicación esenciales indeterminados impiden sin inventarlos.

**Propuesta y conjunto:** precisar valores anteriores/propuestos, fuente/fundamento y alcance de aplicación de Fechas/Plazos, ámbito, Normativa, condiciones administrativas, Documento/referencia y lugares pertinentes. Si cambia un subconjunto, conservar contexto de los restantes componentes y valorar coherencia global; omisión en nueva publicación no retira automáticamente condiciones anteriores. Retirada/sustitución de condición concreta sólo con sustento y aplicación interpretables. No retirar/anular globalmente convocatoria por editar condiciones. No exigir todos los campos conceptuales a toda convocatoria ni tratar información desconocida como ausencia conocida/no aplicabilidad. Componente esencial incompatible o indeterminado impide conjunto sin aplicar automáticamente sólo partes aceptables.

**Temporalidad y significado:** conservar naturaleza, precisión y fundamento de Fecha publicada, actuación interna, periodo/Plazo y momento/alcance de aplicación que sean necesarios. Publicación posterior no se aplica automáticamente desde su registro o durante todo el pasado; no regla universal retroactiva o sólo futura. Determinar aplicación desde fuente/reglas responsables; si falta sustento esencial, impedir. Registrar condiciones con aplicación futura no demuestra efectos futuros realizados ni crea espera o agenda automática. Actualización de representación interna se realiza ahora con aplicación documentada, sin adelantar efectos normativos o administrativos.

Corrección de transcripción no se presenta como condición oficial que antes fuera realmente distinta. Preservar qué información se conservó y qué sustentó actuaciones anteriores, sin borrar errores o tratarlos como datos oficiales verdaderos. No exigir atributos, doble temporalidad técnica, instante exacto, zona horaria o copia/versionado íntegros universales. Varios periodos/Plazos o ampliación no inscriben automáticamente Alumnos. Plazo pasado no impide por sí solo actualización histórica legítima ni demuestra que esté abierto hoy. Fecha o fuente actuales no reescriben significado pasado.

**Lugares:** conservar significado y procedencia de lugares publicados/concretados y su aplicación. No sustituir LugarExamen asignado/efectivo de AlumnoActaConvocatoria o lugar previsto de Acta. No confundir Centro y LugarExamen ni mover automáticamente participantes, reservas, recursos o actividad por cambio publicado. Cero referencias no demuestra inexistencia de lugar exigible. Lugar esencial no identificado requiere objetivo responsable, sin alta ficticia. DOM-003 §8.27 mantiene abierta denominación/representación de relación con contenido propio; no clase nueva por comodidad.

**Tipo:** sólo para clasificaciones y Fechas pertinentes, con apartado general, significado, rama/anclaje, agrupadores/hojas y otras opciones admitidas según RF-CFG-005/RN-CFG-009. Extensiones compatibles por catálogo/reglas sin código por opción; etiquetas entre ramas conservan identidad contextual sin duplicar opción del mismo ámbito de selección. No lista cerrada universal de Estados/Plazos, profundidad fija, Tipo paralelo o capacidad nueva por etiqueta. Disponibilidad no acredita admisibilidad universal. No administración de catálogo dentro del objetivo.

**Efectos:** identificar qué Actas previstas, participaciones, condiciones individuales, plazos, lugares, comunicaciones o Resultados podrían requerir revisión, sin darla por ejecutada. No modificar automáticamente CU-061/previsión, AlumnoActaConvocatoria, inscripción/admisión/presentación, lugar efectivo, Resultados o situación académica desde condiciones actuales. Revisión legítima posterior conserva fuente, aplicación y objetivo responsable: no prohibir toda evolución ni reescribir histórico silenciosamente. Actualizar convocatoria no actualiza Notificacion pendiente por sí sola; CU-037/038 y objetivos de comunicación conservan responsabilidades. No nuevas convocatorias, reasignaciones, recálculo o cobros automáticos. Preservar actuaciones anteriores e información que las sustentó, sin aparentar que datos corregidos siempre estuvieron conservados así.

**Equivalencia:** misma convocatoria/Titulo, conjunto de condiciones, fuente/fundamento, aplicación y alcance realmente conservados. Igual valor o etiqueta con nueva aplicación/procedencia relevante puede requerir actuación. Ante equivalente completo actual, conservar trazabilidad sin duplicación o cambio ficticio; antecedente retirado/incompleto/desconocido no se reactiva ni acredita equivalencia. No reparar datos para aparentar equivalencia.

**Confirmación:** presentar propuesta nueva admisible con diferencias, fuente/naturaleza, aplicación y efectos antes de decisión del Gestor. Se justifica por sustituir/concretar información conservada y su alcance; no permite cambiar condiciones oficiales. Gestor confirma o no confirma propuesta concreta. No confirmación voluntaria previa distinta de impedimento/fallo y de cancelación/reversión de cambios aplicados. Confirmación no subsana incompatibilidad, falta de fuente o desconocimiento esencial.

**Revalidación:** antes de aplicar, comprobar convocatoria/Titulo, condiciones anteriores, propuesta confirmada, fuentes, aplicación, reglas, autorización y alcance actuales. Cambio esencial, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente. Otra propuesta requiere valoración/confirmación propias. Sin bucle, espera, bloqueo, transacción, rollback, segundo aprobador o reintento técnico impuestos.

**Aplicación, conservación e histórico:** actualizar sólo representación interna confirmada y todavía admisible de las condiciones, con misma identidad y aplicación sustentada. Conservar condiciones resultantes, procedencia/naturaleza, fundamento, aplicación, alcance e histórico/trazabilidad exigibles. Propuesta, confirmación, actualización y conservación efectiva diferenciadas. Parcialidad/fallo/indeterminación esencial no acredita completitud, ausencia absoluta de efectos o reversión; comunicar límites no satisface obligación esencial ausente. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Incidencia de comunicación no borra actualización válida. RN-AUD-001/002 preserva histórico funcional independientemente de Auditoria; RN-AUD-003 para trazabilidad de acciones relevantes. Valores/referencias suficientes sin copia/versionado íntegros universales.

**Fronteras:** registro inicial CU-062, cambio de identidad/Titulo, emisión oficial, retirada/anulación global de convocatoria, administración de Normativa, alta de lugares, preparación CU-009, previsión CU-061, participación CU-016, Resultados/revisiones CU-017/018, situación académica, tasas/cobros, reprogramación, comunicaciones automáticas, permisos/políticas ausentes, clases y persistencia. Compartir contexto no crea include/extend o Actor. Cierres anteriores y demás mantenimientos conservados. Esta actualización no concede permiso para editar libremente todos los datos de Examen.

## 3. Disparador y precondiciones

Gestor necesita incorporar un cambio publicado o una rectificación sustentada de información publicada en una convocatoria de Examen ya conservada.

Convocatoria/Titulo y referencia de fuente o rectificación identificables permiten iniciar comprobaciones. Autorización, identidad/correspondencia, suficiencia de información anterior y nueva, naturaleza, aplicación, admisibilidad y equivalencia se comprueban durante flujo. No se presume oficialidad o aplicación por aportar Documento/URL ni se crea convocatoria para habilitar actuación.

## 4. Flujo principal

1. Gestor solicita actualización; Sistema identifica convocatoria/Titulo y ámbito y comprueba autorización específica.
2. Sistema recupera condiciones anteriores, fuentes, aplicación, histórico y contexto pertinente y comprueba suficiencia. Gestor precisa propuesta, fuente/naturaleza, fundamento y aplicación.
3. Sistema valora contenido y correspondencia, legitimidad de fuente, temporalidad y efectos como conjunto; comprueba admisibilidad y equivalente completo. Ante equivalencia conserva trazabilidad sin cambio ficticio.
4. Ante propuesta nueva admisible, Sistema presenta diferencias, aplicación y efectos. Gestor confirma o no confirma. Si confirma, Sistema revalida contexto/propuesta antes de aplicar; cambio esencial o indeterminación impide propuesta anterior.
5. Sistema actualiza representación interna permitida con identidad y aplicación conservadas, conserva condiciones resultantes, procedencia/fundamento e histórico y revisiones ajenas identificadas. Reúne nuevo/equivalente, comprueba conservación y comunica alcance o límites. No confirmación e impedimento conservan motivo/trazabilidad y comunicación propios.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Falta autorización o identidad ambigua | Impedir sin permisos, fusión o reparación inventados |
| Publicación oficial posterior o rectificación de transcripción | Distinguir naturaleza/procedencia y aplicación sustentadas |
| Cambia sólo un subconjunto | Mantener contexto restante y valorar coherencia del conjunto |
| Nueva publicación omite una condición | No retirar automáticamente; comprobar fuente y aplicación |
| Igual valor con distinta aplicación/procedencia relevante | No descartar por coincidencia de valor |
| Conjunto/fundamento/aplicación y alcance completos ya conservados | Conservar trazabilidad sin duplicación o cambio ficticio |
| Aplicación futura o actualización histórica legítima | Conservar significado según fuente, sin efectos futuros realizados o retroactividad universal |
| Efecto sobre participación, lugar o comunicación | Identificar revisión responsable sin ejecutarla automáticamente |
| No confirmación | Mantener información previa sin aplicar propuesta ni revertir |
| Cambio esencial antes de aplicar | Impedir propuesta anterior sin sobrescribir o ampliar |
| Conservación parcial/fallida/indeterminada | Comunicar alcance/límites sin completitud o rollback presumidos |

## 6. Postcondiciones e histórico

Ante conservación exigible acreditada, condiciones actualizadas o equivalentes, con misma identidad/Titulo, fuente/naturaleza, fundamento, aplicación y alcance e histórico exigibles quedan interpretables. Publicación oficial y hechos individuales conservan sus responsabilidades; actualización interna no acredita revisiones ajenas realizadas o efectos futuros consumados.

No confirmación conserva contexto anterior sin aplicar propuesta. Impedimento conserva motivo permitido sin reparar datos o emitir cambios oficiales; límites informan lo conocido sin completitud, ausencia absoluta de efectos o reversión presumidas. Histórico funcional independiente de Auditoria, sin borrar errores o reescribir qué información sustentó actuaciones previas.

## 7. Fuentes y representación UML

RF-EVA-005/RN-EVA-007 y DOM-003 §§8.24/8.26/8.27 directas para identidad/condiciones publicadas y modificaciones de periodos/Plazos/lugares. RN-SEG-001/CU-000 §9.5 bis para autorización y Gestor; RN-AUD-001/002/003 para histórico/trazabilidad. RF-CFG-005/RN-CFG-009 sólo cuando Tipo proceda. CU-062 delimita registro inicial; CU-061 y CU-016 previsión y participación; CU-017/018 Resultados/revisiones y CU-037/038 efectos en Notificacion. Procedimiento de actualización interna y distinción de rectificación se concretan como decisión de cobertura y trazabilidad, no potestad normativa o PRC específico inventado. Estados y cierres de fuentes conservados.

Actor **Gestor**, Use Case **Actualizar las condiciones publicadas de una convocatoria de Examen**, Association sin nombre. Sin Actores secundarios, include, extend o generalización confirmados. Códigos fuera de nombres/Documentation.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado actualizar la representación interna de las condiciones publicadas de una convocatoria de Examen mediante propuesta confirmada y revalidada, conservando identidad, procedencia, aplicación e histórico sin modificar automáticamente participaciones o Resultados.

**Documentation exacta de la Association Gestor → Actualizar las condiciones publicadas de una convocatoria de Examen:**

> Gestor solicita y precisa una actualización sustentada de las condiciones publicadas de una convocatoria de Examen, confirma o no confirma la propuesta y recibe el alcance conservado o sus límites bajo autorización específica, sin decidir condiciones oficiales o alterar automáticamente actuaciones individuales.

DA-062 justificado por propuesta conjunta, procedencia/naturaleza, aplicación temporal, valoración de efectos, equivalencia, confirmación/revalidación y conservación. Dos particiones Gestor/Sistema; no confirmación voluntaria diferenciada de fallo/impedimento.

DS evaluado según DS-000 §§5/6.1: contexto, propuesta/decisión, revalidación y conservación ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. Identificar efectos ajenos no demuestra interacción ejecutada con esos objetivos. No inventar portal, agenda, proveedor o servicio para lifelines; ausencia de sistema externo no excluye DS. Reevaluar ante mensajes relevantes entre responsabilidades. Sin identificador reservado; UCD diferido a futura vista temática útil.

Fuente CU en CU-07-examenes y DA en 02-gestion-academica; guías por tipo. Rutas en inventario §26.172. Carpetas existentes sin renumerar o cambiar paquetes/modelos Visual Paradigm.

## 8. Aceptación y estado

**Primera consolidación 2026-10-15:** CU-063, DA-062 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36); criterio 25 conforme por no confirmación voluntaria diferenciada de fallos. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Otros mantenimientos de convocatorias y ajustes de otros diagramas conservan fronteras y seguimiento independientes.

Contraste material cerrado 2026-10-15 con imagen DA-062 — Actualizar las condiciones publicadas de una convocatoria de Examen(1).jpg y fav(2).xmi de la entrega anterior: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres internos, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes desde el primer XMI. Imagen nueva confirma nombre del paso 27 íntegro y recorridos conservados; no se afirma recepción de XMI nuevo. Gestor contiene 1/2/7/13/14; Sistema restantes. Revalidación 15/16 antes de aplicación 17; Merge 20 recibe 11/19 y Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 lleva a 24/25; cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada, Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Flujos sin nombre, sin diferencias, duplicados o elementos adicionales. Nombres íntegros y recorridos legibles con cruces diferenciados de convergencias mediante saltos. Sin Fork/Join, bucle, espera o interrupción. Sin correcciones materiales pendientes en Visual Paradigm para este DA.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura del CU.

RF-EVA-005/RN-EVA-007 y DOM-003 §§8.24/8.26/8.27 fundamentan conservar/aplicar condiciones publicadas y sus modificaciones, ampliaciones o concreciones en periodos/Plazos y lugares. Se mantiene identidad de TituloConvocatoriaExamen y su Titulo, distinta de datos o publicación compartidos. CU concreta propuesta, confirmación/revalidación y controles ordinarios como decisión de cobertura, sin atribuir Actor expreso o procedimiento detallado a fuentes que no lo establecen ni inventar PRC específico. Diferenciar rectificación de incorporación interna de publicación oficial posterior es trazabilidad de significado/procedencia, sin potestad normativa del Gestor o proceso universal de rectificación.

Gestor canónico según CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 para convocatoria, actuación y alcance real, incluidas Empresas/contextos pertinentes. Identidad de acceso, papel funcional y autorización diferenciados. Acceder a publicación no autoriza modificar cualquier ámbito. Organismo, Titulo, Documento, lugar y convocatoria son sujetos/fuentes sin interacción directa externa representada. Sin Administrador, segundo aprobador, autoservicio o permisos universales entre Empresas inventados. Autorización/regla esencial desconocida impide sin política ficticia.

Una propuesta conjunta acotada sobre convocatoria existente inequívoca y Titulo conocido. Cambiar Fecha/Plazo/Documento/lugar/condición no crea por sí solo nueva identidad; nombre/año/URL iguales tampoco demuestran identidad. Convocatoria realmente distinta requiere registro CU-062. Publicación que afecta a varias se interpreta para la concreta, sin actualización masiva o fusión. No reasignar Titulo, reparar identidad ambigua, emitir publicación oficial o retirar/anular globalmente convocatoria mediante edición de condiciones.

Recuperar condiciones anteriores pertinentes suficientes para interpretar cambios, fuentes y aplicación, histórico y referencias de usos afectados, nueva publicación o rectificación sustentada. Precisar qué cambia, qué se conserva y por qué. Fuente debe sustentar contenido y aplicación: no atribuir al organismo cambio que sólo corrige transcripción ni fabricar oficialidad. Identidad, fuente, significado o aplicación esenciales indeterminados impiden. Propuesta de subconjunto conserva contexto restante y coherencia global. Omitir condición en publicación posterior no la retira automáticamente; retirada/sustitución concreta requiere sustento. Lista conceptual no exige todos los campos a toda convocatoria y desconocimiento no equivale a ausencia conocida/no aplicabilidad. Componente esencial incompatible o indeterminado impide conjunto sin aplicación parcial automática.

Temporalidad conserva naturaleza, precisión y fundamento pertinentes de Fecha publicada, actuación interna, periodo/Plazo y alcance/momento de aplicación. Publicación posterior no es automáticamente aplicable desde su registro ni durante todo el pasado; tampoco se prohíbe aplicación histórica legítima con regla universal sólo futura. Fuente/reglas determinan aplicación y falta de sustento esencial impide. Representación interna puede actualizarse ahora con aplicación futura documentada, sin adelantar efecto normativo/administrativo, afirmar futuro consumado o introducir espera/agenda automática. Varios periodos/Plazos o ampliación no inscriben Alumnos. Plazo pasado no invalida por sí solo actualización histórica legítima ni demuestra apertura actual.

Rectificación de transcripción conserva diferencia entre dato incorporado y contenido oficial: no presenta error como condición que antes fuera oficialmente distinta. Preservar qué información se conservó y qué sustentó actuaciones anteriores, sin borrar errores o aparentar que siempre estuvo corregida. No atributos, doble temporalidad técnica, instante exacto, zona horaria o copia/versionado íntegros universales impuestos. Fecha/fuente actuales no reescriben significado pasado. RN-AUD-001/002 exige histórico funcional independiente de activación de Auditoria; RN-AUD-003 aporta trazabilidad de acciones relevantes mediante valores/referencias suficientes.

Lugares publicados/concretados conservan significado, fuente y aplicación. No sustituir lugar asignado/efectivo de AlumnoActaConvocatoria o previsto de Acta ni confundir Centro y LugarExamen. Cambio publicado no mueve participantes, reservas, recursos o actividad automáticamente. Cero referencias no demuestra inexistencia de lugar exigible; lugar esencial no identificado requiere objetivo responsable sin alta ficticia. DOM-003 §8.27 reserva denominación/representación de relación con contenido propio para necesidad consolidada, sin nueva clase por comodidad.

Tipo conserva descripción general, significado, rama/anclaje, agrupadores/hojas y otras opciones admitidas según RF-CFG-005/RN-CFG-009. Extensiones compatibles por catálogo/reglas sin código por opción; etiquetas entre ramas con identidad contextual sin duplicar opción del mismo ámbito. No lista cerrada universal de Estados/Plazos, profundidad fija, Tipo paralelo o capacidad nueva por etiqueta. Nodo disponible no demuestra admisibilidad universal. No administración de catálogo dentro del objetivo.

Efectos sobre previsiones de Acta, participaciones, condiciones individuales, plazos, lugares, comunicaciones o Resultados se identifican sin acreditar revisión ejecutada. No modificar automáticamente CU-061/previsión, AlumnoActaConvocatoria, inscripción/admisión/presentación, lugar efectivo, Resultados o situación académica desde condiciones actuales. Revisión legítima posterior conserva fuente, aplicación y objetivo responsable; no prohibir toda evolución ni sobrescribir histórico silenciosamente. CU-037/038 mantiene revisión/actualización de Notificacion pendiente: actualizar origen no las ejecuta automáticamente. No nuevas convocatorias, reasignaciones, recálculos o cobros por cerrar esta actuación. Identificar efectos ajenos no prueba interacción temporal con otros participantes.

Equivalencia completa exige misma convocatoria/Titulo, conjunto, fuente/fundamento, aplicación y alcance realmente conservados. Igual valor o etiqueta con nueva aplicación/procedencia relevante puede requerir actuación. Ante equivalente completo actual, conservar trazabilidad sin duplicación o cambio ficticio; antecedente retirado/incompleto/desconocido no se reactiva o repara para aparentar equivalencia. Propuesta nueva admisible presentada con diferencias, fuente/naturaleza, fundamento, aplicación y efectos. Confirmación del Gestor justificada por sustitución/concreción de información conservada, no por facultad para cambiar condiciones oficiales. No confirmación voluntaria previa distinta de fallo/impedimento o cancelación/reversión posterior. Confirmar no subsana incompatibilidad o falta de fuente/aplicación.

Revalidar identidad/Titulo, condiciones anteriores, propuesta confirmada, fuentes, aplicación, reglas, autorización y alcance antes de aplicar. Cambio esencial, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente. Otra propuesta requiere valoración/confirmación propias; sin bucle, espera, bloqueo, transacción, rollback, aprobador adicional o reintento técnico impuestos. Aplicar sólo actualización interna confirmada y todavía admisible con identidad y aplicación documentada. Propuesta, confirmación, actualización y conservación efectiva diferenciadas. Conservar condiciones resultantes, fuente/naturaleza, fundamento, aplicación, alcance e histórico/trazabilidad exigibles.

Parcialidad/fallo/indeterminación esencial no acredita completitud, ausencia absoluta de efectos o reversión; comunicar límites no satisface obligación esencial ausente. Conservar lo válido conocido e identificar otra actuación sin ejecutarla. Incidencia de comunicación no borra actualización válida. Histórico preserva condiciones e información que sustentaron actuaciones previas. Registro CU-062, preparación CU-009, previsión CU-061, participación CU-016, Resultados/revisiones CU-017/018 y comunicaciones conservan sus objetivos. Compartir contexto no crea include/extend, Actor o potestad administrativa. Fuera cambio de identidad/Titulo, emisión/anulación global, Normativa, alta de lugares, hechos individuales, tasas/cobros, reprogramación, permisos/políticas ausentes y persistencia. Cierres anteriores y estados de fuentes conservados.

DA-062 y guía mantienen 29 pasos y 35 conexiones al existir extremos, con nombres completos y códigos sólo auxiliares fuera de textos UML; Documentation junto a diagrama, particiones y cada nodo, incluidas decisiones y Merge. Siete decisiones, dos Merge y cuatro comunicaciones terminales. No confirmación voluntaria diferenciada de fallo: criterio DA 25 conforme. Sin concurrencia de ejecución, interrupciones o notas UML: criterios 17/26/36 no aplicables. XMI inicial completo conforme; única incidencia visual de nombre recortado del paso 27 corregida con imagen nueva. No se exige exportación XMI nueva por cambio de tamaño ni se afirma haberla recibido. Revisión visual y estructural independientes; antecedentes conservados sin cambiar texto funcional para acomodar herramienta.

DS reevaluado según DS-000 §§5/6.1: contexto, propuesta/decisión, revalidación y conservación suficientemente ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar portal, agenda, proveedor o servicio para lifelines; ausencia de sistema externo no excluye DS. Reevaluar ante mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU revisada documentalmente: Gestor, Use Case, Association y Documentation coincidentes; materialización/contraste futuros en vista temática útil pendientes sin acreditarlos. No UCD individual aislado.

Rutas verificadas: CU-07-examenes, DA 02-gestion-academica y guías por tipo. Índices/panel coordinados: 62 DA en diez grupos, veintidós en gestión académica. Carpetas existentes, sin renumeración o movimientos de paquetes/modelos UML. Terminología vigente preservada; textos UML sin códigos internos. Conformidad material limitada a este DA, sin acreditar otros diagramas de la exportación o ajustes terminológicos independientes. Sin agrupamientos, clases, datos o implementación y ningún pendiente esencial que impida comprender el objetivo delimitado. Evolución posterior conserva identidad, trazabilidad y responsabilidad documental.

Contraste material cerrado 2026-10-15 con imagen DA-062 — Actualizar las condiciones publicadas de una convocatoria de Examen(1).jpg y fav(2).xmi de la entrega anterior: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres internos, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes desde el primer XMI. Imagen nueva confirma nombre del paso 27 íntegro y recorridos conservados; no se afirma recepción de XMI nuevo. Gestor contiene 1/2/7/13/14; Sistema restantes. Revalidación 15/16 antes de aplicación 17; Merge 20 recibe 11/19 y Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 lleva a 24/25; cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada, Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Flujos sin nombre, sin diferencias, duplicados o elementos adicionales. Nombres íntegros y recorridos legibles con cruces diferenciados de convergencias mediante saltos. Sin Fork/Join, bucle, espera o interrupción. Sin correcciones materiales pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad; ajuste visual y corrección permanecen como antecedentes. Sin nuevas correcciones o reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: actualizar representación interna de condiciones publicadas conservando identidad, fuente, aplicación e histórico. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1/7 concreta Gestor bajo autorización para convocatoria, actuación y alcance real. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin interacción externa adicional; organismo, Titulo, Documento, lugar y convocatoria fuentes/sujetos. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Valoración de fuentes/efectos, revalidación y conservación son responsabilidades, no Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 diferencia Actor funcional, identidad de acceso y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 distingue registro inicial CU-062, previsión CU-061, participación CU-016 y Resultados/revisiones CU-017/018. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Una propuesta conjunta acotada; no CU por Fecha, Plazo, lugar o campo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Fuera emisión oficial, cambio de identidad/Titulo, anulación global y revisión automática de hechos individuales. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Convocatoria existente e inequívoca y Titulo conocido; contenido/fuente/aplicación y alcance delimitados. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Gestor solicita incorporar cambio publicado o rectificación sustentada de información publicada. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencias iniciales permiten identificar contexto; autorización, suficiencia y admisibilidad se comprueban durante flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena contexto, propuesta/fuente/aplicación, valoración, equivalencia, confirmación/revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 distingue subconjunto coherente, nueva aplicación con igual valor, rectificación y no confirmación. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | Ambigüedad, falta de fuente/aplicación, incompatibilidad o cambio previo separados de conservación limitada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: actualización/equivalente y alcance, límites, no confirmación o impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Cuatro resultados derivados de admisibilidad, decisión, revalidación y conservación efectiva. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | RF-EVA-005/RN-EVA-007/DOM directas; SEG/AUD y CFG referidas desde fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-EVA-005 directo para conservar/aplicar condiciones publicadas, sin potestad del Gestor para cambiarlas oficialmente. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | Procedimiento concretado por CU sin PRC específico; revisión de Notificacion u otros objetivos no se ejecuta aquí. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Convocatoria, publicación, rectificación interna, aplicación temporal y hecho individual conservan significados distintos. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Histórico funcional independiente de Auditoria; sin Actor Auditoria o borrado de errores previos. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica condiciones/aplicación/alcance, límites, no confirmación o motivo; comunicaciones independientes diferenciadas. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.171–26.174 traza selección, inicio, ajuste visual y cierre material. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Fuentes referidas por aportación sin duplicar íntegramente catálogos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Condiciones y referencias del dominio distintas de Association Gestor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Compartir convocatoria o identificar efectos posteriores no crea include/extend por secuencia temporal. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association responde a solicitud/propuesta, confirmación y recepción del alcance conservado o sus límites. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin portal obligatorio, agenda, atributos de temporalidad, columnas, transacción o rollback impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; histórico sólo como eventual apoyo, sin copia automática. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora identificadores, Actores o soluciones históricas automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión por fuentes actuales sin reconstruir documentación antigua. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-062 justificado por procedencia/aplicación, propuesta conjunta, efectos, equivalencia, confirmación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado y reevaluado según DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA explicita recorrido; sin colaboración temporal adicional suficientemente definida ahora. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Titulo/organismo/lugar no se convierten automáticamente en Actores; sin nueva clase asociativa o versión documental impuesta. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía prevé reutilizar Use Case en futuras vistas sin duplicación conceptual. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation fuente/guía coincide; XMI conforme e imagen nueva confirma nombre íntegro del paso 27. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación, no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado, materialización futura diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de 1.0 conforme a ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | TituloConvocatoriaExamen, Fecha/Tipo, LugarExamen y Notificacion canónicos; textos UML sin códigos internos. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Fuente/aplicación esenciales insuficientes impiden propuesta; sin pendiente esencial del objetivo delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Misma identidad e información anterior preservadas sin reescribir actuaciones o aparentar que datos corregidos siempre fueron iguales. |
