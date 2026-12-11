# CU-045 — Registrar la impartición de una ActividadTeorica

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-045 — Registrar la impartición de una ActividadTeorica |
| **Identificador** | CU-045 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-09 |
| **Última revisión** | 2026-10-10 |
| **Descripción** | Permite al Gestor autorizado registrar impartición teórica sustentada y sus condiciones efectivas, conservando participaciones exigibles y límites sin deducir realización de planificación ni acreditar cumplimiento individual automáticamente. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-010 · CU-011 · CU-013 · CU-014 · CU-019 · CU-020 · CU-021 · CU-045 · DA-044 |
| **Dependencias** | RF-FOR-002/003/004 · RN-FOR-001/002/003/004/005/006 · DOM-003 §§6.11–6.16 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | impartición, ActividadTeorica, Acta, participación, Instructor, duración, histórico, Tipo |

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

Registrar qué se impartió efectivamente en una ActividadTeorica de un Acta y bajo qué condiciones, conservando las intervenciones docentes y participaciones individuales exigibles con su fundamento y límites.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-05-actas |
| Actor principal | Gestor bajo autorización específica para registro docente y alcance individual correspondiente |
| Actores secundarios | Ninguno obligatorio confirmado en esta interacción |
| Resultados | Registro nuevo o existente y alcance conservados; límites esenciales de conservación; registro impedido |

Selección en inventario §26.89 e inicio §26.90. RF-FOR-002/003/004 y RN-FOR-003/004/005 respaldan realización y participación; DOM-003 ya define sus conceptos. Gestor conforme a CU-000 §9.5 bis. Instructor y Alumno intervienen como sujetos del dominio sin convertirse en Actores por impartir o recibir formación. No se afirma existencia de un PRC específico de docencia ni una interacción directa de Instructor no confirmada.

## 2. Alcance y fronteras

Incluye identificar Acta y ámbito, recuperar contexto docente y condiciones, precisar hecho de impartición y fundamentos, valorar admisibilidad de su registro, distinguir información equivalente ya conservada de novedad real, registrar el alcance sustentado, conservar intervención docente y condiciones efectivas, tratar participaciones individuales exigibles, conservar histórico/trazabilidad y comunicar qué quedó registrado y sus límites.

**Contexto e identidad:** ActividadTeorica representa realización docente concreta dentro de exactamente un Acta según DOM-003 §6.13. Recuperar una actividad prevista cuando exista; si no hubo previsión materializada, puede identificarse o constituirse el contexto docente necesario según reglas sin exigir planificación previa universal o crear otra Acta. Identidad suficiente antes de conservar evita duplicar una realización existente. El Acta debe existir e identificarse; su existencia no acredita preparación, validez del hecho o autorización. Cierre previo u otra restricción del Acta se interpreta según reglas: no reabrirla, alterar su cierre o prohibir todo conocimiento posterior por defecto.

ProgramaTeorico y ContenidoTeorico son definición y estructura, no impartición. PlantillaActividadTeorica es previsión reutilizable; actividad concreta conserva identidad y contexto propios sin depender dinámicamente de plantilla modificada. Cuando no sea necesario conservar detalle de contenido se admite su ausencia según DOM-003 §6.14; no exigir programa, plantilla o contenido detallado en todos los registros. ContenidoTeorico no se identifica automáticamente con estructura de Examen. Componentes teóricos de una Practica reglamentaria mantienen su identidad y cobertura de CU-014; no trasladarlos automáticamente a formación teórica general del Titulo.

**Hecho y condiciones efectivas:** precisar qué ocurrió, fundamento, Fechas y horario pertinentes, duración efectiva, contenido trabajado cuando sea exigible, modalidad/lugar/medio, Instructores, recursos, observaciones e incidencias. Diferenciar datos previstos de utilizados y conservar cambios relevantes. No deducir impartición desde calendario, reserva de recurso, fecha vencida o ausencia de incidencia. Realización parcial puede conservarse con alcance sustentado; no equivale a actividad íntegramente impartida. Falta de dato no acredita no realización, ausencia de Instructor o ausencia de participación.

La admisibilidad se refiere a registro fiel e interpretable de lo ocurrido. Una incidencia o condición incumplida no obliga a borrar el hecho material si puede conservarse legítimamente con esa limitación; tampoco lo convierte en formación válida o cumplimiento acreditado. Si el hecho esencial no se sustenta o el contexto resulta incoherente, impedir registro afirmativo sin fabricar realización. Conservar motivo permitido y antecedentes válidos. No transformar la validación de registro en una autorización retrospectiva para impartir o eludir condiciones obligatorias.

Intervención de Instructor se diferencia de su vinculación general al Acta. Cuando requiera identidad o información propia, usar ActividadTeoricaInstructor conforme a DOM-003 §6.16; conservar función, duración e incidencias pertinentes. La capacitación y condiciones aplicables deben ser interpretables cuando afecten al alcance; no generar certificados o modificar capacitación. Asignación previa de Instructor o recurso no acredita intervención efectiva. No inventar una obligación universal de número de docentes, modalidad o lugar.

**Magnitudes y Fechas:** RF-FOR-004/RN-FOR-005 diferencia referencia, mínimo normativo, previsión de plantilla, horas programadas, duración efectiva, horas-persona de Instructor y duración/participación individual acreditable. No sumar intervenciones simultáneas como duración recibida por alumnado ni sustituir horas previstas por efectivas. Conservar significado, unidad y precisión conocida cuando sean pertinentes, sin fórmula universal o campo físico nuevo impuesto. Fechas funcionales mediante Fecha/Tipo cuando corresponda, sin sustituirlas obligatoriamente por timestamp técnico.

**Participación individual:** cuando sea exigible identificar conjunto y contextos de AlumnoActaActividadTeorica, que relaciona exactamente un AlumnoActa con exactamente una ActividadTeorica. Verificar pertenencia y autorización, hechos/fundamentos y alcance individual. Matrícula o previsión no acredita asistencia. Conservar asistencia, participación efectiva, duración/proporción, finalización, incidencias y evidencia pertinente sólo cuando estén sustentadas y sean necesarias; no imponer control detallado universal. Ausencia efectiva sustentada se diferencia de participación desconocida; no convertir dato faltante en ausencia. No inventar alumno o matrícula para completar un registro.

El bucle trata cada contexto individual exigible una vez en esta solicitud: el registro sustentado o límite conocido queda marcado funcionalmente como tratado y permite avanzar; no se impone atributo físico de recorrido. Si no puede establecerse el conjunto exigible o falta un hecho esencial, mantener límite de alcance global, no afirmar conjunto completo sólo porque no queden elementos conocidos por recorrer. La rama de límite individual no registra presencia o ausencia ficticia; conserva razón y alcance permitido. Un dato faltante puede quedar correctamente documentado como límite, pero no satisface una obligación de conservar un hecho efectivo cuando sea esencial.

Registrar participación no acredita automáticamente formación, aptitud, superación de Examen o Titulo. RF-FOR-003/RN-FOR-004/DOM-003 §6.15 exige interpretación posterior conforme a condiciones aplicables. CU-013 gestiona acreditación y CU-020 síntesis académica; este CU aporta hechos disponibles sin duplicar esas decisiones o invocarlas obligatoriamente. Aunque una regla permita que asistencia suficiente contribuya a una condición, conservar asistencia no declara aquí por sí solo cumplimiento completo.

**Novedad e histórico:** equivalencia se comprueba sobre mismo hecho, contexto, fundamento, alcance y participaciones exigibles ya conservadas, no sólo estado o etiqueta. Si existe novedad relevante en duración, intervención o participación, no seguir rama de equivalencia completa. Registrar información sustentada preservando interpretación anterior, sin duplicar actividad/participación o sobrescribir silenciosamente antecedentes. Rectificación incompatible o reversión con objetivo propio no se inventa como edición libre; conservar límites y tratarla desde fuente responsable cuando corresponda. Reiteración sin novedad conserva trazabilidad exigible sin otro hecho ficticio.

Cambios posteriores de programa, plantilla, Normativa, condiciones, recursos, Tipo o Configuracion no reinterpretan hechos históricos. Tipo conserva apartados semánticos y hojas admisibles diferenciados para clasificaciones pertinentes de actividad, modalidad, estados, participación y significados temporales. Opciones futuras compatibles seleccionables sin código por hoja; etiqueta nueva no crea exigencia normativa, capacidad docente, cálculo o cumplimiento automático. No convertir toda noción en valor de Tipo ni crear SesionTeorica o clase nueva por este CU: se utilizan conceptos vigentes de DOM-003 sin iniciar su diseño estructural.

**Conservación:** comprobar conjunto esencial de hecho, condiciones efectivas, intervenciones/participaciones exigibles e histórico/trazabilidad. Registro parcial o indeterminado del conjunto no se comunica como conservación completa. Conservar suficientemente impartición parcial o límites conocidos permite informar ese alcance, sin certificar formación completa. Si falta un componente esencial exigible, comunicar límites aunque otros registros válidos estén conservados. Fallo al registrar participación no borra impartición válida; fallo al comunicar no elimina datos ya conservados. Auditoria complementa histórico funcional; no transacción, rollback o infraestructura obligatorios.

**Fuera de alcance:** crear/preparar Acta como objetivo completo CU-009, planificación CU-010, recursos CU-011, definición de condiciones CU-019, programas/contenidos/plantillas reutilizables, impartición de Practica CU-014, Resultados/revisiones de Examen, reconocimiento, acreditación CU-013, situación académica CU-020 y cierre CU-021. No genera/envía comunicaciones automáticamente ni modifica Normativa o permisos. Compartir contexto no impone include/extend.

## 3. Disparador y precondiciones

**Disparador:** Gestor necesita registrar impartición efectivamente ocurrida o completar información pertinente del mismo hecho docente.

Existe Acta identificable y contexto de acceso verificable. Autorización, contexto docente suficiente, fundamentos, admisibilidad y conservación se comprueban en flujo. No se exige actividad previamente planificada, plantilla, asistencia de todo matriculado o cumplimiento individual previo.

## 4. Flujo principal

1. Gestor solicita registro; Sistema identifica Acta y ámbito y comprueba autorización.
2. Sistema recupera contexto y condiciones y comprueba suficiencia para registro docente.
3. Gestor precisa impartición y condiciones reales; Sistema valida fundamento y contexto y comprueba admisibilidad del registro.
4. Sistema comprueba equivalencia completa con información ya conservada. Si existe, conserva trazabilidad de solicitud y su alcance verificado.
5. Ante novedad, Sistema registra impartición sustentada y conserva intervención docente y condiciones efectivas.
6. Para cada participación exigible identificada, Gestor precisa información; Sistema valora contexto y fundamento y conserva participación sustentada o sus límites permitidos, avanzando al siguiente contexto.
7. Sistema conserva histórico y trazabilidad del registro nuevo y reúne su alcance con la alternativa de información ya existente.
8. Sistema comprueba conjunto esencial exigible y comunica registro/alcance conservados o límites de conservación.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización, contexto esencial insuficiente o hecho afirmativo no sustentable | Impedir registro solicitado, conservar motivo permitido y no fabricar impartición |
| Sin previsión materializada previa | Identificar o constituir contexto docente conforme a reglas, sin duplicar hecho o crear Acta nueva |
| Impartición parcial sustentada o con incidencia | Registrar alcance real legítimo e incidencia, sin declarar realización íntegra o validez académica automática |
| Mismo hecho y alcance completo ya conservados | Conservar trazabilidad exigible de solicitud; no duplicar registros |
| Aporte nuevo relevante sobre el mismo hecho | Conservar novedad y contexto previo interpretable; no descartar por coincidencia de estado |
| Ninguna participación individual detallada exigible | Omitir tratamiento individual sin inventar asistencia o nuevo requisito |
| Participación sustentada, incluida ausencia efectiva cuando proceda | Conservar significado propio, sin confundir ausencia con dato faltante o asistencia con cumplimiento |
| Participación insuficientemente sustentada o contexto individual incompatible | Conservar límite permitido, no presencia ficticia; avanzar sin repetir indefinidamente el mismo contexto |
| Conjunto individual exigible no suficientemente establecido | Mantener límite global y no comunicar completitud por agotar sólo elementos conocidos |
| Fallo, parcialidad o indeterminación esencial de conservación | Comunicar alcance real y preservar registros válidos ya conservados |

Parcialidad del hecho, límite de interpretación y fallo de conservación se distinguen. No acreditar cumplimiento o borrar hecho ocurrido para resolver un límite.

## 6. Postcondiciones e histórico

**Registro y alcance conservados:** información nueva sustentada o información equivalente anterior verificable, condiciones efectivas y participación exigible quedan conservadas con histórico/trazabilidad y alcance real. Puede referirse a impartición parcial suficientemente documentada, sin certificar totalidad o cumplimiento académico.

**Límites de conservación:** se informa qué quedó registrado y qué componente esencial falta o no puede afirmarse, sin declarar conjunto completo ni borrar datos válidos.

**Registro impedido:** no se afirma impartición ficticia; motivo/trazabilidad dentro del alcance permitido, antecedentes conservados. Impedir registro no demuestra que nada ocurrió fuera del Sistema.

No se ha acreditado automáticamente condición individual, obtenido Titulo, generado Examen o reabierto/cerrado Acta. Fundamentos y contexto permiten interpretar lo ocurrido sin reconstruirlo desde condiciones actuales cambiadas.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| RF-FOR-002; RN-FOR-003 | Impartición real distinta de planificación |
| RF-FOR-003; RN-FOR-004 | Participación individual distinta de matrícula y cumplimiento |
| RF-FOR-004; RN-FOR-005 | Magnitudes temporales diferenciadas |
| RF-FOR-001; RN-FOR-001/002/006 | Naturaleza contextual de formación y separación de estructura de Examen |
| DOM-003 §§6.11–6.14 | Programa, contenido, plantilla y ActividadTeorica diferenciados |
| DOM-003 §6.15 y primer §6.16, Participación del Instructor en ActividadTeorica | Participación individual e intervención docente contextual; fuente contiene dos encabezados 6.16 y se identifica éste por título |
| CU-000 §9.5 bis; RN-SEG-001 | Gestor y autorización específica |
| RN-AUD-001/002/003 | Histórico funcional y trazabilidad |
| CU-009/010/011/013/014/019/020/021 | Fronteras con otros objetivos, sin llamadas UML obligatorias |

DA-044 justificado por fundamento, novedad, tratamiento individual y conservación global. DS evaluado conforme a DS-000 §§5/6.1: el bucle se refiere a registrar hechos disponibles, no interacción directa con cada Alumno/Instructor o ejecución externa. El DA aclara orden y límites sin colaboración temporal adicional confirmada que justifique otro diagrama en esta solicitud. No se crea ni reserva DS; reevaluar ante registro directo de Instructor, evidencia externa interactiva o diseño con colaboración relevante. UCD diferido a futura vista temática útil.

**Nombre UML:** Registrar la impartición de una ActividadTeorica.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado registrar impartición teórica sustentada y sus condiciones efectivas, conservando participaciones exigibles y límites sin deducir realización de planificación ni acreditar cumplimiento individual automáticamente.

**Association Gestor → Registrar la impartición de una ActividadTeorica — Documentation exacta:**

> Gestor solicita y precisa un registro docente bajo autorización específica y recibe su alcance, sin que la solicitud o la matrícula de los participantes pruebe impartición, asistencia o cumplimiento.

## 8. Aceptación y estado

**Primera consolidación 2026-10-10:** CU-045, DA-044 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierto todo el ciclo docente.

Contraste material cerrado mediante imagen DA-044 actualizada y fav(20261009-233945).xmi: 30 nodos, dos particiones, 36 Control Flows, siete Decision Nodes, cuatro Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Precisar participación efectiva individual pertenece a Gestor; Reunir tratamiento individual y avanzar tiene Documentation exacta. Cada Action dispone de una entrada; Inicio ninguna y Fin sin salida. Imagen y XMI revisados de forma complementaria. No quedan cambios materiales necesarios en Visual Paradigm para este DA.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-10 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 y NOM-004. La fase 0.1 En revisión quedó guardada antes de consolidar. Comprobados propósito, alcance, coherencia interna y entre fuente/DA/guías, estructura, referencias, enlaces, rutas, dependencias, terminología, estados, fechas, trazabilidad y pendientes. Los criterios se conservan literalmente con evidencia individual.

RF-FOR-002 y RN-FOR-003 fundamentan conservar realización docente relevante diferenciada de planificación. RF-FOR-003/RN-FOR-004 y DOM-003 §6.15 fundamentan participación individual contextual sin equiparar matrícula, previsión, asistencia, finalización o cumplimiento. RF-FOR-004/RN-FOR-005 separan duración efectiva, prevista, horas-persona de Instructor e individual acreditable; intervenciones simultáneas no multiplican duración recibida. RF-FOR-001 y RN-FOR-001/002/006 delimitan naturaleza contextual y separación del Examen. No se deduce normativa nueva de una etiqueta.

DOM-003 §§6.11/6.12 distinguen definición y previsión de ActividadTeorica §6.13. Actividad concreta pertenece a un Acta y conserva identidad y contexto propios; puede identificarse o constituirse sin planificación previa universal. No duplicar un hecho ni crear otra Acta. §6.14 permite ausencia de detalle de contenido cuando no sea necesario; no imponer programa, plantilla o contenido detallado universal. ActividadTeoricaInstructor se cita mediante el primer §6.16, Participación del Instructor en ActividadTeorica, porque la fuente contiene otro encabezado 6.16; no se modifica ese marco durante este cierre.

Gestor corresponde a CU-000 §9.5 bis bajo autorización específica conforme a RN-SEG-001. Instructor y Alumno son sujetos del dominio sin participación externa directa confirmada. Se conserva la diferencia entre admisibilidad de un registro fiel y validez académica del hecho: una realización parcial o con incidencia puede registrarse con alcance legítimo, sin certificar integridad o autorizarla retrospectivamente. Hecho esencial no sustentado impide registro afirmativo; información ausente no demuestra no realización o ausencia individual.

El bucle individual trata cada contexto exigible, conserva participación sustentada o límite permitido y avanza sin repetir indefinidamente ni imponer atributo físico. Agotar lista conocida no acredita que el conjunto exigible esté establecido. Conservar la descripción de un dato faltante no satisface una obligación de conservar ese hecho cuando sea esencial. Ausencia efectiva conocida se distingue de dato desconocido. La participación no declara automáticamente cumplimiento, aptitud, Examen o Titulo; CU-013 y CU-020 conservan acreditación y situación académica.

Equivalencia completa exige mismo hecho, contexto, fundamento, alcance y participaciones exigibles ya conservados. Información individual nueva no se descarta por igual etiqueta. Conservar novedad sin duplicar identidad ni sobrescribir silenciosamente contexto previo; no habilitar edición libre o reversión de histórico. Cambios posteriores de programa, plantilla, condiciones, Normativa, Tipo, Configuracion o recursos no reinterpretan hechos anteriores. RN-AUD-001/002/003 preservan histórico y trazabilidad; Auditoria complementa información funcional. Fallo individual o al informar no borra registros válidos.

La conservación global comprueba conjunto esencial exigible de hecho, condiciones, intervenciones/participaciones e histórico. Conservar plenamente un hecho parcial no equivale a formación completa; límite de validez académica no equivale a fallo de registro. Obligación esencial incumplida o indeterminada se comunica como límite sin afirmar completitud. Fechas pertinentes conservan significado y precisión conocida mediante Fecha/Tipo cuando proceda. Tipo mantiene apartados semánticos y hojas seleccionables diferenciados; nuevas opciones compatibles sin código por hoja, sin convertir una etiqueta en nueva capacidad o regla normativa.

CU-009 prepara Acta, CU-010 planifica, CU-011 asigna recursos, CU-014 registra Practica, CU-019 define condiciones, CU-013 acredita, CU-020 determina situación y CU-021 cierra. Compartir contexto no impone include/extend ni convierte este registro en sus objetivos completos. No reabre o cierra Acta automáticamente, realiza Examen, genera comunicaciones o diseña programas/plantillas. No se declara cubierto todo RF-FOR, toda participación autónoma o toda formación.

DA-044 justificado por siete decisiones, cuatro Merge, tratamiento individual y tres comunicaciones finales. Guía secuencial mantiene 30 pasos, Documentation exacta junto a cada nodo y conexiones cuando existen ambos extremos identificados por nombre y referencia auxiliar; códigos fuera de nombres y Documentation UML. DS reevaluado después de materializar conforme a DS-000 §§5/6.1: no hay colaboración temporal adicional confirmada que aporte claridad suficiente. No se descarta por ausencia de sistema externo, ni se crea por número de ramas; reevaluar ante interacción directa, evidencia externa interactiva o responsabilidades con mensajes relevantes. Sin identificador reservado.

Las rutas quedan conforme a NOM-001 §10.9, NOM-004 §10.4 e inventario §3.1: fuente DA en 02-gestion-academica, guías por tipo. Se conserva numeración global. Revisión documental de guía CU completada, sin acreditar materialización de la futura vista temática. RF-000 y DOM-002 mantienen sus estados En revisión y DOM-003 Consolidado; no se alteran por este cierre. Sin pendientes esenciales del objetivo delimitado. No se inicia clases, datos o implementación.

Contraste material cerrado mediante imagen DA-044 actualizada y fav(20261009-233945).xmi: 30 nodos, dos particiones, 36 Control Flows, siete Decision Nodes, cuatro Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Precisar participación efectiva individual pertenece a Gestor; Reunir tratamiento individual y avanzar tiene Documentation exacta. Cada Action dispone de una entrada; Inicio ninguna y Fin sin salida. Imagen y XMI revisados de forma complementaria. No quedan cambios materiales necesarios en Visual Paradigm para este DA.

El cierre conserva Actor, nombres, Documentation, particiones y conexiones. Los cambios documentales incorporan evidencias, estados y seguimiento; no requieren reconstruir el diagrama.
Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar impartición efectiva sustentada y alcance docente. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo conforme a CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 identifica Gestor con autorización específica para registro y alcance individual. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | No se confirma intervención externa directa de Instructor o Alumno. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Validación, conservación e histórico no se convierten en Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §1/2 separa Gestor, sujetos del dominio y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 diferencia planificación CU-010, recursos CU-011, Practica CU-014 y situación CU-020. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | No crea un CU por alumno, duración, modalidad o etiqueta. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Registro docente delimitado; no absorbe programas, cumplimiento, Examen o cierre. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita un hecho docente en Acta identificable y participación exigible. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Gestor solicita registrar hecho ocurrido o completar información pertinente. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Acta identificable y acceso verificable; autorización y sustento se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena contexto, fundamento, equivalencia, registro, participaciones y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 incluye ausencia legítima de previsión, hecho parcial y límites individuales. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 distingue impedimento previo, dato no sustentado y fallo esencial de conservación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 distingue registro/alcance conservados, límites e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Los tres resultados se derivan de validación y conservación real exigible. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 referencia RN-FOR-001/006, RN-SEG-001 y RN-AUD-001/003 desde fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-FOR-002/003/004 respalda hecho y participación; no declara cumplimiento completo. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | No inventa PRC específico docente ni identifica este CU con planificación. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | DOM-003 §§6.11/6.16 separa programa, plantilla, actividad e intervenciones. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Auditoria complementa fundamento e histórico; no Actor ni sustitución de evidencia. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | Comunica al Gestor alcance realmente conservado sin generar otra Notificacion. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.89/26.90 y RF-FOR/RN-FOR explican necesidad y selección. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 identifica aportación de fuentes sin duplicarlas íntegramente. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §2/7 separa relaciones de contexto de Association Actor-Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido que deba justificarse. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido que deba justificarse. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Registro y acreditación posterior no imponen secuencia UML entre casos. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association Gestor justificada por solicitud y aportación real; sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, endpoint, transacción técnica o campo físico impuesto. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes actuales sustentan el objetivo; histórico no actúa como autoridad. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora automáticamente actores, códigos o comportamientos de versiones antiguas. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensible con fuentes actuales sin consultar documentación histórica. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-044 justificado por fundamento, novedad, bucle individual y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS reevaluado conforme a DS-000 §§5/6.1 tras construcción material. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Sin DS por número de nodos o personas; reevaluar ante colaboración temporal relevante. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No convierte todo concepto textual en Tipo, clase, atributo o lifeline. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor canónico del paquete Actores con Documentation exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía reutiliza el mismo Use Case y Association en futuras vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | CU/Association coinciden en guía; DA coincide con XMI e imagen corregidos. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no existe modificación de CU ya consolidado que propagar. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU e inventario coordinados con Consolidado; materialización futura CU diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de primera consolidación 1.0. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Terminología canónica; códigos auxiliares fuera de nombres y Documentation UML. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendiente esencial del objetivo; la determinación académica mantiene alcance propio. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad docente, fundamento y contexto conservados para evolución compatible. |
