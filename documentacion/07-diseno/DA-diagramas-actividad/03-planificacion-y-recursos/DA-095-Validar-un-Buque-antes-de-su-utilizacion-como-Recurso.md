# DA-095 — Validar un Buque antes de su utilización como Recurso

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-095 — Validar un Buque antes de su utilización como Recurso.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-095 — Validar un Buque antes de su utilización como Recurso |
| **Identificador** | DA-095 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-26 |
| **Última revisión** | 2026-10-27 |
| **Descripción** | Representa la validación previa de un Buque mediante autorización y delimitación del uso y compromiso temporal, comprobación de activo, interpretación de disponibilidad, valoración de condiciones especializadas y síntesis conjunta de uso sustentado, impedimento material decisivo o límites, con revalidación y conservación exigible sin activar, asignar o registrar utilización efectiva. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · PRC-004/011/012/013 · CU-011/012/013/014/059/060/088/091/092/094/095 · DA-010/013/087/090/091/094 · DS-010/020 · CU-096 · DA-095 · DS-022 |
| **Dependencias** | RF-REC-003 · RN-REC-001/002/003/006 · RN-PRA-005 cuando corresponda · DOM-003 §§9.2–9.6 · RN-SEG-001 · RN-AUD-001/002/003 · fuentes temporales, documentales y normativas aplicables |
| **Palabras clave** | Buque, Recurso, actividad, uso, activo, disponibilidad, compromiso, condiciones, fundamento, límites |

---

## Índice

- [1. Alcance, particiones y precedentes](#1-alcance-particiones-y-precedentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Resultados y correspondencia](#3-resultados-y-correspondencia)
- [4. Construcción y contraste](#4-construcción-y-contraste)
- [5. Estado y revisión](#5-estado-y-revisión)
- [6. Primer contraste material](#6-primer-contraste-material)
- [7. Corrección y cierre material](#7-corrección-y-cierre-material)
- [8. Revisión formal y global](#8-revisión-formal-y-global)

---

## 1. Alcance, particiones y precedentes

Nivel funcional o conceptual. Fuente principal [CU-096](../../../05-casos-uso/CU-08-recursos-logistica/CU-096-Validar-un-Buque-antes-de-su-utilizacion-como-Recurso.md), §§3/7–10/18–19. RF-REC-003/RN-REC-006 directos, RN-REC-001/002/003 y RN-PRA-005 cuando corresponda; DOM-003 §§9.2–9.6 contextual. Selección §26.394 y desarrollo §26.395.

Una solicitud sobre un Buque inequívocamente identificado, actividad concreta identificable, función/uso, Empresa/ámbito, momentos exigibles y periodo de compromiso interpretables. Puede iniciarse independientemente o desde otro contexto que necesite comprobar el uso; no búsqueda de todos los candidatos o selección de sustitutos. Recurso expresa función contextual, sin crear una clase general Recurso o perder naturaleza de Buque.

La comprobación conjunta mantiene tres dimensiones necesarias para una respuesta integral favorable: condición funcional de activo, disponibilidad suficiente para el compromiso y condiciones exigibles de adecuación/uso. Son significados funcionales, no atributos físicos obligatorios o un Estado único. Registro, clasificación, propiedad, previsión, asignación o uso anterior no prueban por sí solos ninguna de ellas. No se activa un Buque para hacer favorable la consulta, ni ausencia de baja conocida equivale a activo si falta fundamento suficiente.

Delimitar antes de comprobar los momentos en que se exige cada condición y el periodo completo de compromiso: preparación, desplazamientos, utilización, regreso, descarga, reacondicionamiento u otras operaciones necesarias cuando lo requieran sus fuentes. No imponer todas esas fases o inventar duraciones, límites temporales o equivalencias para completar datos desconocidos. Una consulta acotada sólo responde sobre ese alcance y no permite declarar validación integral favorable de todo el uso si faltan dimensiones o periodos necesarios. Fecha de consulta no sustituye momento exigible; la situación actual no reescribe hechos históricos ni garantiza futuro.

La condición de activo se comprueba mediante hechos y fuentes pertinentes y autorizados para su momento funcional, conservando activo sustentado, no activo sustentado o incertidumbre. No se crea un campo activo universal, una taxonomía fija de Estados o un nuevo procedimiento administrativo. Si el fundamento es insuficiente, antiguo, incoherente o parcial, no se fabrica actividad o inactividad.

La disponibilidad conserva la responsabilidad especializada de CU-091/DA-090/DS-020. Obtener e interpretar una comprobación o fundamento ya utilizable y pertinente, con identidad, finalidad, periodo, cobertura, vigencia y límites. No se representa aquí el recorrido interno completo de CU-091, ni la mera llamada o existencia de un resultado equivale a disponibilidad positiva. Si falta comprobación suficiente, se conserva el límite y la actuación responsable necesaria, sin simular un resultado. Disponibilidad de una parte del compromiso no cubre el resto; ausencia de conflictos conocidos no basta con cobertura desconocida. Se mantienen causa de indisponibilidad suficiente, disponibilidad sustentada o información limitada según sus fuentes, sin reservar, resolver conflictos o realizar mantenimiento.

Las condiciones especializadas se determinan según actividad, función, ámbito, Normativa y demás fuentes: características, capacidad, medios/equipamiento, documentación, autorizaciones, vigencia, compatibilidad u otras sólo cuando realmente procedan. No lista cerrada, inspecciones, seguros, titulaciones, equipos, umbrales o reglas legales externas inventados. Clasificación Tipo no crea capacidades o autorización; DOM-004 aporta catálogo inicial contextual adaptable, no una obligación por cada etiqueta. Centro de referencia o BuqueBase no prueba ubicación física actual, disponibilidad o aptitud del Buque.

Determinar aplicabilidad antes de recuperar hechos protegidos de cada condición. Utilizar hechos/acreditaciones/resultados existentes correspondientes a Buque, contexto y momentos exigibles; no crear nueva evidencia, reconocimiento o acreditación CU-013/PRC-013. No aplicable no es prueba favorable o desfavorable, y aplicabilidad desconocida no implica ausencia de exigencia. Incertidumbre, pendiente, recuperación fallida, acceso parcial, contradicción o expediente vacío conservan límites. Condiciones comunes, combinaciones y alternativas se interpretan sólo conforme a fuentes, sin imponer que todo sea acumulativo o que existan vías alternativas.

Compatibilidad con actividad, lugar, participantes y otros recursos se valora cuando sea exigible. Si procede transportar con Remolque/Vehiculo, CU-092 conserva ambas parejas y condiciones conjuntas: utilizar fundamento pertinente o mantener límite, sin duplicar su recorrido ni suponer esos medios necesarios para todo uso náutico. Compatibilidad del transporte no prueba aptitud de la actividad. CU-012 conserva Desplazamiento distinto de utilización formativa; CU-094/095 conserva capacitación/lugar y no queda globalmente satisfecho por validar Buque.

La síntesis integra fundamentos y límites de activo, disponibilidad y condiciones. Uso sustentado sólo con las tres dimensiones suficientemente fundadas y coherentes en todo el alcance necesario. Una condición necesaria con incumplimiento decisivo según fuente, como no activo o indisponibilidad suficientemente sustentados para el uso, puede impedirlo aunque existan otras lagunas explícitas que no invaliden su carácter decisivo. Un dato desfavorable de una alternativa no veta otra vía realmente admitida automáticamente. Sin fundamento suficiente de uso favorable ni impedimento material decisivo se comunica comprobación limitada/indeterminada. Una contradicción no resuelta no se resuelve eligiendo arbitrariamente fuentes.

Revalidar contexto, fundamento, periodo y autorización antes de comunicar Buque, uso, ámbito, tiempos, conclusión y límites permitidos. El proceso que finalmente utiliza conserva sus controles y comprobación de cambios relevantes en el momento exigible; consulta anticipada o asignación anterior no los sustituye. No garantía futura, habilitación legal, consentimiento del propietario, certificación de navegación, reserva, selección, asignación o utilización efectiva. Conservar fundamento sólo en la medida exigible, sin instantánea o registro universales por consulta/condición.

Fuera alta/modificación/baja/reactivación o activación del Buque, fusión, inscripción oficial, mantenimiento realizado, base o Centro de referencia, contactos, Documento/Enlace, cambios de fuentes/Normativa/Configuracion o permisos, reserva/ocupación, planificación, Desplazamiento, asignación, participación, realización, Resultado académico o retribución. Sin clase ValidacionBuque, atributo apto universal, tablas o implementación. Histórico funcional independiente de Auditoria, consultable ésta sólo por Administrador del Sistema. Documento externo con enlace estable conserva §26.322.

| Precedente contrastado en §26.394 | Frontera o colaboración pertinente | Decisión de esta unidad |
| --- | --- | --- |
| CU-011 flujo principal; DA-010 §§9.3–9.4 | Naturaleza/adecuación, periodo, disponibilidad, compatibilidad y condiciones en asignación | No buscar candidatos, seleccionar o consolidar asignación; comprobación antes de uso conserva valor propio |
| DS-010 §§5.4–5.5 | Condiciones del recurso separadas de disponibilidad/compatibilidad | Conservar respuesta temporal especializada de disponibilidad distinta de condiciones del uso |
| CU-014 pasos 5/9/17; DA-013 §8.3 | Condiciones de recursos y coherencia global de realización | No registrar utilización, participación o realización por validar |
| CU-088 §3; DA-087 | Identidad y características no acreditan activo/aptitud/disponibilidad | No repetir alta, editar o activar para completar la consulta |
| CU-091 §3; DA-090/DS-020 | Compromiso completo, cobertura y límites de disponibilidad | No aceptar respuesta parcial/antigua como cobertura integral o duplicar evaluación interna |
| CU-092/DA-091 | Dos parejas y conjunto de transporte | Sólo cuando proceda, sin sustituir aptitud del uso náutico |

Inventario-Fuentes-Historicas §10.7 H2-REC-007: recurso, finalidad, intervalo y situación operativa, con mantenimiento/revisiones que podían impedir uso. No importar uso_id, métodos históricos, exclusividad universal o estructura antigua. Contraste documental acotado de modelos antiguos y recientes, sin nueva inspección visual/XMI de anteriores.

**Documentation exacta del diagrama:**

> Representa la validación previa de un Buque mediante autorización y delimitación del uso y compromiso temporal, comprobación de activo, interpretación de disponibilidad, valoración de condiciones especializadas y síntesis conjunta de uso sustentado, impedimento material decisivo o límites, con revalidación y conservación exigible sin activar, asignar o registrar utilización efectiva.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita validar un Buque y precisa actividad, función, ámbito y referencias temporales, sin activar la embarcación, asignarla o confirmar su utilización efectiva.

**Partición Sistema — Documentation exacta:**

> Representa autorización, interpretación del uso y compromiso, comprobación de activo, disponibilidad y condiciones, síntesis conjunta, revalidación y conservación exigible con límites, sin modificar Buque, asignaciones, planificación o realizaciones.

## 2. Nodos y recorrido canónico

39 nodos, dos particiones, 48 flujos, ocho decisiones, cinco Merge y 18 guardas. Referencias auxiliares fuera de Name y Documentation; nombres humanos como referencia operativa.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia solicitud de validar un Buque antes de utilización como Recurso, sin activarlo, asignarlo o registrar utilización efectiva. | N02 — Solicitar validación de un Buque |
| N02 | Gestor · Action | Solicitar validación de un Buque | Solicita comprobar conjuntamente activo, disponibilidad y condiciones exigibles de un Buque para una actividad concreta, sin alta, activación, reserva o asignación. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina contexto de gestión y facultad específica sobre consulta, Buque, actividad y referencias antes de recuperar hechos protegidos. | N04 — ¿Está autorizada la validación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la validación solicitada? | Distingue facultad suficiente de denegación sin permiso universal por función, propiedad o asignación; denegación no demuestra inactividad o ineptitud material. | [sí] N05 — Precisar Buque, actividad y uso; [no] N36 — Reunir impedimentos de validación |
| N05 | Gestor · Action | Precisar Buque, actividad y uso | Precisa Buque, actividad, función o uso, Empresa o ámbito y referencias temporales pertinentes sin elegir sustituto, activar, asignar o confirmar utilización efectiva. | N06 — Resolver Buque y alcance de utilización |
| N06 | Sistema · Action | Resolver Buque y alcance de utilización | Resuelve identidad del Buque y contexto/alcance esenciales sin sustituir recurso, actividad o tiempo. Registro, previsión o asignación anteriores no acreditan por sí solos condiciones del uso. | N07 — ¿Son interpretables el Buque y el alcance? |
| N07 | Sistema · Decision Node | ¿Son interpretables el Buque y el alcance? | Distingue identidad, uso y referencias temporales esenciales interpretables de impedimento que no se completa inventando recursos, tiempos o duraciones. | [sí] N08 — Determinar momentos y compromiso del uso; [no] N36 — Reunir impedimentos de validación |
| N08 | Sistema · Action | Determinar momentos y compromiso del uso | Delimita momentos exigibles y periodo completo de compromiso conforme a fuentes: preparación, desplazamientos, uso, regreso u otras fases sólo cuando procedan. No impone todas, inventa duraciones o equipara consulta parcial a compromiso completo. | N09 — Comprobar condición funcional de activo |
| N09 | Sistema · Action | Comprobar condición funcional de activo | Comprueba mediante hechos pertinentes y autorizados si la condición funcional de activo está sustentada, no está satisfecha o resulta indeterminada para el momento exigible, con fundamento y límites. No activa Buque ni impone atributo o Estado único. | N10 — Obtener e interpretar disponibilidad del Buque |
| N10 | Sistema · Action | Obtener e interpretar disponibilidad del Buque | Obtiene e interpreta comprobación o fundamento de disponibilidad utilizable mediante su responsabilidad especializada para Buque, finalidad y periodo. Conserva cobertura, vigencia, causa suficiente de indisponibilidad o límites; no ejecuta el recorrido interno completo de CU-091 ni presume disponibilidad por solicitarla o carecer de conflictos conocidos. | N11 — Identificar condiciones del uso y cobertura |
| N11 | Sistema · Action | Identificar condiciones del uso y cobertura | Identifica fuentes, condiciones especializadas, combinaciones o alternativas admitidas, momentos y cobertura pertinentes al uso, sin catálogo universal. Compatibilidad de transporte sólo cuando proceda y distinta de aptitud náutica. | N12 — Reunir entrada a la siguiente condición |
| N12 | Sistema · Merge Node | Reunir entrada a la siguiente condición | Reúne entrada inicial y continuación tras relacionar fundamento para comprobar otra condición pertinente, sin sincronizar actividades concurrentes. | N13 — ¿Quedan condiciones por comprobar? |
| N13 | Sistema · Decision Node | ¿Quedan condiciones por comprobar? | Distingue condiciones pertinentes pendientes de paso a síntesis conjunta; no exige comprobaciones innecesarias por una lista fija. Cero iteraciones o conjunto desconocido no acredita aptitud ni las tres dimensiones del uso. | [sí] N14 — Determinar aplicabilidad de la condición; [no] N24 — Interpretar conjuntamente activo, disponibilidad y condiciones |
| N14 | Sistema · Action | Determinar aplicabilidad de la condición | Determina aplicabilidad a Buque, función, actividad, ámbito y momentos exigibles antes de recuperar hechos protegidos de la condición; conserva fundamento o incertidumbre. | N15 — ¿Qué aplicabilidad tiene la condición? |
| N15 | Sistema · Decision Node | ¿Qué aplicabilidad tiene la condición? | Separa aplicable, no aplicable o indeterminada; desconocida no equivale a ausencia de exigencia y no aplicable no es evidencia favorable o negativa. | [aplicable] N16 — Recuperar hechos y acreditaciones utilizables; [no aplicable] N19 — Identificar condición no aplicable; [indeterminada] N20 — Reunir límites de la condición |
| N16 | Sistema · Action | Recuperar hechos y acreditaciones utilizables | Recupera hechos, documentación, acreditaciones o comprobaciones existentes pertinentes y autorizados de condición aplicable, con correspondencia y vigencia. No acredita evidencia nueva, realiza inspección, mantenimiento o concede autorización. | N17 — ¿Permiten los hechos valorar la condición? |
| N17 | Sistema · Decision Node | ¿Permiten los hechos valorar la condición? | Comprueba suficiencia, coherencia, correspondencia y vigencia del fundamento; pendiente, fallo de recuperación, incoherencia o acceso parcial no se convierten en incumplimiento material. | [sí] N18 — Valorar condición del Buque para el uso; [no] N20 — Reunir límites de la condición |
| N18 | Sistema · Action | Valorar condición del Buque para el uso | Valora cumplimiento contextual conforme a fuente y momentos exigibles, sin convertir una etiqueta Tipo, registro, base, Centro o uso anterior en aptitud universal. Un dato desfavorable sólo tendrá efecto decisivo conforme a reglas y alternativas. | N22 — Reunir comprobación de la condición |
| N19 | Sistema · Action | Identificar condición no aplicable | Identifica y fundamenta no aplicabilidad sin consultar hechos como aplicables ni tratarla como cumplimiento o causa material contraria al uso. | N22 — Reunir comprobación de la condición |
| N20 | Sistema · Merge Node | Reunir límites de la condición | Reúne aplicabilidad indeterminada o hechos insuficientes o incoherentes para delimitar incertidumbre, sin sincronizar ramas alternativas. | N21 — Delimitar incertidumbre de la condición |
| N21 | Sistema · Action | Delimitar incertidumbre de la condición | Delimita fuentes, hechos, acreditaciones, resultados, acceso o vigencia insuficientes sin fabricar cumplimiento, actividad, disponibilidad o causa material contraria al uso. | N22 — Reunir comprobación de la condición |
| N22 | Sistema · Merge Node | Reunir comprobación de la condición | Reúne valoración, no aplicabilidad o incertidumbre con sus significados y fundamentos antes de relacionarlos con las otras condiciones y dimensiones. | N23 — Relacionar condición, fundamento y límites |
| N23 | Sistema · Action | Relacionar condición, fundamento y límites | Relaciona condición, fuentes, hechos y valoración o límites antes de continuar, sin registro persistente por iteración, acreditación nueva o modificación del Buque. | N12 — Reunir entrada a la siguiente condición |
| N24 | Sistema · Action | Interpretar conjuntamente activo, disponibilidad y condiciones | Integra fuera del bucle condición funcional de activo, disponibilidad para compromiso y condiciones exigibles. Uso sustentado requiere las tres dimensiones suficientemente fundadas; causa decisiva puede impedir uso con otros límites explícitos si éstos no alteran su fundamento. Sin conclusión suficiente o con contradicción no resuelta conserva comprobación limitada. | N25 — ¿Qué utilización puede sustentarse? |
| N25 | Sistema · Decision Node | ¿Qué utilización puede sustentarse? | Separa resultados excluyentes: uso sustentado con activo, disponibilidad y condiciones necesarias o vía íntegra admitida suficientemente comprobados; uso impedido por causa material decisiva conforme a fuente; comprobación limitada cuando no se sustenta ninguna conclusión material. Falta de datos o expediente vacío no prueban aptitud o impedimento material. | [uso sustentado] N26 — Determinar uso sustentado del Buque; [uso impedido por causa decisiva] N27 — Determinar causa material que impide el uso; [comprobación limitada] N28 — Delimitar comprobación limitada o indeterminada |
| N26 | Sistema · Action | Determinar uso sustentado del Buque | Determina cumplimiento suficientemente fundado de activo, disponibilidad y condiciones del alcance para Buque, actividad, función, ámbito y tiempos. No garantiza futuro ni activa, habilita legalmente, reserva, asigna o registra utilización efectiva. | N29 — Reunir conclusión y límites de validación |
| N27 | Sistema · Action | Determinar causa material que impide el uso | Determina causa necesaria y decisiva que impide utilización conforme a fuentes, como no activo o indisponibilidad sustentados cuando proceda; conserva otros límites sin negar todo uso futuro o deducir incumplimiento por información ausente. | N29 — Reunir conclusión y límites de validación |
| N28 | Sistema · Action | Delimitar comprobación limitada o indeterminada | Delimita fundamentos conocidos y lagunas cuando no se sustenta uso favorable integral ni causa material decisiva; no presenta dimensión o periodo parcial como validación completa. | N29 — Reunir conclusión y límites de validación |
| N29 | Sistema · Merge Node | Reunir conclusión y límites de validación | Reúne uso sustentado, uso impedido por causa decisiva o comprobación limitada antes de revalidar respuesta, sin sincronizar alternativas. | N30 — Revalidar alcance y autorización de respuesta |
| N30 | Sistema · Action | Revalidar alcance y autorización de respuesta | Revalida Buque, uso, ámbito, compromiso, momentos, vigencia del fundamento y autorización antes de responder. No sustituye controles del proceso que finalmente utiliza ni garantiza futuro o reintento automático. | N31 — ¿Puede comunicarse una respuesta vigente y autorizada? |
| N31 | Sistema · Decision Node | ¿Puede comunicarse una respuesta vigente y autorizada? | Comprueba respuesta fundada y permitida; cambio esencial o restricción impiden presentarla como actual sin transformar por ello resultado material en inactividad o ineptitud. | [sí] N32 — Conservar fundamento y trazabilidad exigibles; [no] N36 — Reunir impedimentos de validación |
| N32 | Sistema · Action | Conservar fundamento y trazabilidad exigibles | Atiende conservación realmente exigible de contexto, fundamentos de activo/disponibilidad/condiciones, conclusión y límites. Puede satisfacerse sin registro nuevo y no crea autorización legal, asignación o Auditoria universales. | N33 — ¿Está satisfecha la conservación exigible? |
| N33 | Sistema · Decision Node | ¿Está satisfecha la conservación exigible? | Distingue satisfacción de conservación de parcialidad, fallo o indeterminación, sin recalcular condición funcional, disponibilidad o aptitud del uso. | [sí] N34 — Comunicar validación, fundamento y límites; [no] N35 — Comunicar validación y límites de conservación |
| N34 | Sistema · Action | Comunicar validación, fundamento y límites | Comunica uso sustentado, causa material decisiva o comprobación limitada con alcance y fundamento permitidos; emisión no demuestra recepción, disponibilidad futura, asignación o utilización efectiva. | N39 — Fin |
| N35 | Sistema · Action | Comunicar validación y límites de conservación | Comunica resultado material conocido y conservación exigible no satisfecha o indeterminada, sin afirmar cierre íntegro o recalcular el resultado material del uso. | N39 — Fin |
| N36 | Sistema · Merge Node | Reunir impedimentos de validación | Reúne facultad inicial insuficiente, Buque o alcance esenciales no interpretables o respuesta sin vigencia/autorización suficientes; impedimento de consulta/respuesta distinto de causa material contraria al uso. | N37 — Conservar motivo permitido del impedimento |
| N37 | Sistema · Action | Conservar motivo permitido del impedimento | Atiende motivo y trazabilidad exigibles y permitidos del impedimento, con límites conocidos sin revelar información protegida o exigir registro universal de Auditoria. | N38 — Comunicar validación impedida |
| N38 | Sistema · Action | Comunicar validación impedida | Comunica impedimento de consulta/respuesta y límites permitidos sin inventar inactividad, indisponibilidad o ineptitud del Buque; incluye conservación limitada conocida sin cierre íntegro ficticio. | N39 — Fin |
| N39 | Sistema · Activity Final Node | Fin | Finaliza con uso sustentado, causa material contraria al uso, comprobación limitada, límites de conservación o impedimento de consulta/respuesta comunicados para el alcance permitido, sin activar, asignar o registrar utilización efectiva. | Sin salida |


| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar validación de un Buque | Sin guarda |
| N02 — Solicitar validación de un Buque | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Está autorizada la validación solicitada? | Sin guarda |
| N04 — ¿Está autorizada la validación solicitada? | N05 — Precisar Buque, actividad y uso | sí |
| N04 — ¿Está autorizada la validación solicitada? | N36 — Reunir impedimentos de validación | no |
| N05 — Precisar Buque, actividad y uso | N06 — Resolver Buque y alcance de utilización | Sin guarda |
| N06 — Resolver Buque y alcance de utilización | N07 — ¿Son interpretables el Buque y el alcance? | Sin guarda |
| N07 — ¿Son interpretables el Buque y el alcance? | N08 — Determinar momentos y compromiso del uso | sí |
| N07 — ¿Son interpretables el Buque y el alcance? | N36 — Reunir impedimentos de validación | no |
| N08 — Determinar momentos y compromiso del uso | N09 — Comprobar condición funcional de activo | Sin guarda |
| N09 — Comprobar condición funcional de activo | N10 — Obtener e interpretar disponibilidad del Buque | Sin guarda |
| N10 — Obtener e interpretar disponibilidad del Buque | N11 — Identificar condiciones del uso y cobertura | Sin guarda |
| N11 — Identificar condiciones del uso y cobertura | N12 — Reunir entrada a la siguiente condición | Sin guarda |
| N12 — Reunir entrada a la siguiente condición | N13 — ¿Quedan condiciones por comprobar? | Sin guarda |
| N13 — ¿Quedan condiciones por comprobar? | N14 — Determinar aplicabilidad de la condición | sí |
| N13 — ¿Quedan condiciones por comprobar? | N24 — Interpretar conjuntamente activo, disponibilidad y condiciones | no |
| N14 — Determinar aplicabilidad de la condición | N15 — ¿Qué aplicabilidad tiene la condición? | Sin guarda |
| N15 — ¿Qué aplicabilidad tiene la condición? | N16 — Recuperar hechos y acreditaciones utilizables | aplicable |
| N15 — ¿Qué aplicabilidad tiene la condición? | N19 — Identificar condición no aplicable | no aplicable |
| N15 — ¿Qué aplicabilidad tiene la condición? | N20 — Reunir límites de la condición | indeterminada |
| N16 — Recuperar hechos y acreditaciones utilizables | N17 — ¿Permiten los hechos valorar la condición? | Sin guarda |
| N17 — ¿Permiten los hechos valorar la condición? | N18 — Valorar condición del Buque para el uso | sí |
| N17 — ¿Permiten los hechos valorar la condición? | N20 — Reunir límites de la condición | no |
| N18 — Valorar condición del Buque para el uso | N22 — Reunir comprobación de la condición | Sin guarda |
| N19 — Identificar condición no aplicable | N22 — Reunir comprobación de la condición | Sin guarda |
| N20 — Reunir límites de la condición | N21 — Delimitar incertidumbre de la condición | Sin guarda |
| N21 — Delimitar incertidumbre de la condición | N22 — Reunir comprobación de la condición | Sin guarda |
| N22 — Reunir comprobación de la condición | N23 — Relacionar condición, fundamento y límites | Sin guarda |
| N23 — Relacionar condición, fundamento y límites | N12 — Reunir entrada a la siguiente condición | Sin guarda |
| N24 — Interpretar conjuntamente activo, disponibilidad y condiciones | N25 — ¿Qué utilización puede sustentarse? | Sin guarda |
| N25 — ¿Qué utilización puede sustentarse? | N26 — Determinar uso sustentado del Buque | uso sustentado |
| N25 — ¿Qué utilización puede sustentarse? | N27 — Determinar causa material que impide el uso | uso impedido por causa decisiva |
| N25 — ¿Qué utilización puede sustentarse? | N28 — Delimitar comprobación limitada o indeterminada | comprobación limitada |
| N26 — Determinar uso sustentado del Buque | N29 — Reunir conclusión y límites de validación | Sin guarda |
| N27 — Determinar causa material que impide el uso | N29 — Reunir conclusión y límites de validación | Sin guarda |
| N28 — Delimitar comprobación limitada o indeterminada | N29 — Reunir conclusión y límites de validación | Sin guarda |
| N29 — Reunir conclusión y límites de validación | N30 — Revalidar alcance y autorización de respuesta | Sin guarda |
| N30 — Revalidar alcance y autorización de respuesta | N31 — ¿Puede comunicarse una respuesta vigente y autorizada? | Sin guarda |
| N31 — ¿Puede comunicarse una respuesta vigente y autorizada? | N32 — Conservar fundamento y trazabilidad exigibles | sí |
| N31 — ¿Puede comunicarse una respuesta vigente y autorizada? | N36 — Reunir impedimentos de validación | no |
| N32 — Conservar fundamento y trazabilidad exigibles | N33 — ¿Está satisfecha la conservación exigible? | Sin guarda |
| N33 — ¿Está satisfecha la conservación exigible? | N34 — Comunicar validación, fundamento y límites | sí |
| N33 — ¿Está satisfecha la conservación exigible? | N35 — Comunicar validación y límites de conservación | no |
| N34 — Comunicar validación, fundamento y límites | N39 — Fin | Sin guarda |
| N35 — Comunicar validación y límites de conservación | N39 — Fin | Sin guarda |
| N36 — Reunir impedimentos de validación | N37 — Conservar motivo permitido del impedimento | Sin guarda |
| N37 — Conservar motivo permitido del impedimento | N38 — Comunicar validación impedida | Sin guarda |
| N38 — Comunicar validación impedida | N39 — Fin | Sin guarda |

## 3. Resultados y correspondencia

Comprobar 39 nodos, dos particiones, 48 flujos, ocho decisiones, cinco Merge y 18 guardas. Actions con una entrada y una salida. N15 tiene aplicable/no aplicable/indeterminada; N25 uso sustentado/uso impedido por causa decisiva/comprobación limitada; otras seis decisiones sí/no. N12 reúne entrada/continuación, N20 límites, N22 comprobación de condición, N29 conclusiones y N36 impedimentos. N23 relaciona fundamento antes de volver a N12; N24 sintetiza las tres dimensiones fuera del bucle. Activo y disponibilidad se comprueban explícitamente antes de condiciones especializadas, conservando sus límites como datos de síntesis, sin ramas artificiales con idéntica continuación. Tres comunicaciones llegan a Fin. Sin Fork/Join o reintento; todos los nodos alcanzables y con recorrido hasta Fin.

CU-096 §§8–10/19 mantiene activo, disponibilidad y condiciones como tres dimensiones necesarias para uso favorable integral. Causa material decisiva no equivale a impedimento de consulta/respuesta. Condiciones desconocidas conservan límites; consulta anticipada no sustituye controles del momento de uso.

**DA justificado:** representa explícitamente activo, interpretación de disponibilidad para compromiso y condiciones especializadas, fundamento por condición y síntesis conjunta. La incertidumbre de una dimensión no equivale a incumplimiento; una causa decisiva suficientemente sustentada puede impedir uso con otros límites explícitos. Revalidación, conservación e impedimentos diferenciados; sin Fork/Join o concurrencia funcional requerida.

**DS complementario justificado conforme a DS-000 §§5/6.1:** delimitar uso/periodo antes de solicitar a la responsabilidad de disponibilidad una comprobación/fundamento contextual y recibir su cobertura y límites; obtener interpretación de condición funcional de activo y condiciones del uso y reunir esas respuestas antes de emitir validación integral. La respuesta de disponibilidad tiene responsabilidad y alcance temporal propios, no intercambiables con activo o adecuación. DS-010 §§5.4–5.5 y DS-020 ya distinguen estas colaboraciones; no se copia su recorrido interno ni se crean lifelines por Buque, documento o condición. Se representará la consulta de fundamento utilizable y la síntesis, sin ejecutar reserva, mantenimiento o asignación y sin inventar sistema externo o servicio técnico. Aporta frontera y orden de responsabilidades, no justificación por mera existencia de bucle o analogía con DS-021. DS-022 desarrolla esa colaboración (§26.398), con contraste material cerrado (§26.400) y revisión formal/global completada (§26.401).

**Vista CU:** futura vista temática útil de recursos y actividades, reutilizando Gestor/Use Case sin UCD individual obligatorio. Relación funcional con disponibilidad o inicio desde realización/asignación no impone include/extend.

## 4. Construcción y contraste

Guía DA-095 (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-095-Implementacion-Visual-Paradigm.md`) con Documentation adyacente y flujos al existir extremos.

| Documento | Ruta relativa al repositorio |
| --- | --- |
| Fuente CU | `documentacion/05-casos-uso/CU-08-recursos-logistica/CU-096-Validar-un-Buque-antes-de-su-utilizacion-como-Recurso.md` |
| Fuente DA | `documentacion/07-diseno/DA-diagramas-actividad/03-planificacion-y-recursos/DA-095-Validar-un-Buque-antes-de-su-utilizacion-como-Recurso.md` |
| Guía CU | `documentacion/implementacion/visual-paradigm/diagramas-casos-uso/CU-096-Implementacion-Visual-Paradigm.md` |
| Guía DA | `documentacion/implementacion/visual-paradigm/diagramas-actividad/DA-095-Implementacion-Visual-Paradigm.md` |


Contraste visual: comprobaciones explícitas de activo y disponibilidad, bucle por condiciones, fundamento antes de repetir y síntesis conjunta fuera; tres resultados materiales frente a impedimento de consulta/respuesta y tres comunicaciones terminales. XMI: nombres/tipos, particiones, Documentation del diagrama/particiones/39 nodos, 48 flujos y 18 guardas. Fin documentado y comprobable en XMI sin exigir mostrar su Documentation en imagen.

## 5. Estado y revisión

**1.0 — Consolidado.** Primera consolidación de CU-096/DA-095/DS-022 y guías DA/DS (§26.402), tras fase 0.1 En revisión guardada (§26.401), contrastes materiales cerrados (§26.397/400) y comprobación global final. Sin pendientes esenciales conocidos del alcance consolidado; futura vista CU independiente.

DA y DS materialmente contrastados (§26.397/400); revisión formal/global completada (§26.401), comprobación final y primera consolidación realizadas (§26.402). DS-022 y guía creados (§26.398), contraste cerrado (§26.400) y revisión formal/global completada (§26.401). Sin cambios de consolidados; DC-031 pausado.

## 6. Primer contraste material

**Primer contraste material 2026-10-26 (§26.396): Documentation de N02 pendiente de corrección.** Inspeccionados visualmente **DA-095 — Validar un Buque antes de su utilización como Recurso.jpg** y estructuralmente **fav(5).xmi** de esta aportación. Confirmados **39 nodos, dos particiones, 48 flujos, ocho decisiones, cinco Merge y 18 guardas**. Nombres, tipos/marcadores, pertenencias, guardas y extremos semánticos/gráficos conformes. Documentation del diagrama, ambas particiones y 38 nodos —incluido Fin— coincide con fuente y guía. Única diferencia: **N02 — Solicitar validación de un Buque** contiene la Documentation de Inicio, en vez de la propia Action.

**Único ajuste en Visual Paradigm:** en la Action **Solicitar validación de un Buque**, partición **Gestor**, paso **02** de la guía, sustituir el contenido de Documentation por este texto exacto:

> Solicita comprobar conjuntamente activo, disponibilidad y condiciones exigibles de un Buque para una actividad concreta, sin alta, activación, reserva o asignación.

El texto actualmente exportado en esa Action comienza «Inicia solicitud de validar un Buque» y corresponde a Inicio; Inicio permanece conforme. Entrada de la Action desde **Inicio** y salida a **Determinar contexto y autorización**, ambas sin guarda. Nombre, tipo, partición, guardas y conexiones no requieren cambios. Fuente y guía ya contienen el texto correcto, sin modificación canónica. Sólo se requiere XMI actualizado para verificar la corrección; no otra imagen si el dibujo no cambia ni mostrar la Documentation en ella.

La revisión visual permite seguir Inicio en Gestor, autorización y precisión, compromiso temporal, activo y disponibilidad explícitos antes de condiciones especializadas. Bucle a la derecha: tres ramas de aplicabilidad, hechos sólo en aplicable, valoración/no aplicabilidad/incertidumbre convergentes antes de relacionar fundamento y volver al Merge de entrada. La síntesis de activo, disponibilidad y condiciones queda fuera del bucle. Tres guardas excluyentes y acciones de conclusión propias convergen antes de revalidar; causa material que impide uso diferenciada de impedimento de consulta/respuesta. Conservación y sus límites no recalculan resultado material.

Nombres y guardas legibles, cruces iniciales con puentes diferenciados de conexiones. Actions con una entrada y una salida; N15 y N25 con tres alternativas y otras seis decisiones sí/no. Cinco Merge de alternativas sin sincronización, todos los nodos alcanzables y con recorrido hasta Fin; sin Fork/Join o reintento automático. Tres comunicaciones terminales llegan al mismo Fin. Fin con Documentation exacta comprobada en XMI sin exigir visibilidad en imagen. Sin otros ajustes materiales detectados.

CU-096, DA-095 y ambas guías mantienen **0.1 — En elaboración**. Contraste material abierto hasta corregir N02 y verificar XMI. Después desarrollar el DS complementario justificado (§26.395), sin identificador reservado ahora, antes de revisión formal/global completa de la unidad y primera consolidación con fase En revisión guardada. Futura vista CU independiente. Sin cambios del comportamiento o de los archivos aportados.

Evidencia: imagen libfile_c95d4bbb35808191b0b5e0ab9bef4bf8; XMI libfile_73315c26b8c08191b60a5a468227d206, SHA-256 6b4ce6395ae18578cc0025a875b5f77bf5e95c55443f9e20570da001a9821fbc. fav(5).xmi identifica esta aportación concreta, sin confundir exportaciones anteriores con igual nombre.

## 7. Corrección y cierre material

**Corrección y cierre material 2026-10-26 (§26.397):** **fav(6).xmi** confirma corregida la Documentation de **N02 — Solicitar validación de un Buque**, que ahora coincide exactamente con fuente y guía. Resuelta la única diferencia registrada en §26.396; Inicio conserva su Documentation propia conforme.

Conformes **39 nodos, dos particiones, 48 flujos, ocho decisiones, cinco Merge y 18 guardas**. Nombres, tipos/marcadores, pertenencias, Documentation del diagrama, ambas particiones y todos los nodos —incluido Fin—, guardas y extremos semánticos/gráficos coinciden con fuente y guía. Atributos de todos los elementos gráficos idénticos entre fav(5).xmi y fav(6).xmi: se conserva la revisión visual de la imagen aportada en §26.396, sin requerir nueva imagen para la corrección documental. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Se mantienen activo y disponibilidad explícitos antes de condiciones especializadas; aplicabilidad de tres alternativas, fundamento por condición antes de repetir y síntesis conjunta fuera del bucle. Tres resultados materiales distintos de impedimento de consulta/respuesta; conservación y sus límites sin recalcular resultado material. Actions con una entrada y una salida, N15/N25 con tres alternativas y otras seis decisiones binarias; cinco Merge sin sincronización, todos los nodos alcanzables y con recorrido hasta Fin, tres comunicaciones terminales. Sin Fork/Join o reintento automático. Fin documentado en XMI sin exigir mostrar Documentation en imagen.

CU-096, DA-095 y ambas guías mantienen **0.1 — En elaboración**. El siguiente paso es desarrollar el **DS complementario ya justificado (§26.395)** sobre el recorrido DA contrastado, sin identificador DS reservado ahora. Después de su construcción/contraste se realizará la revisión formal/global completa de la unidad y fase En revisión guardada antes de primera consolidación. Futura vista CU independiente. Sin cambios de comportamiento o Documentation canónica y sin modificación de los archivos aportados.

Evidencia de cierre: XMI libfile_d9a92983a2d481918e68388587a86d29, SHA-256 2a2e00556db3e3c131412d8d6995b2dca839986cd34b91690d608681e330a106. Revisión visual conservada de imagen libfile_c95d4bbb35808191b0b5e0ab9bef4bf8 (§26.396). fav(6).xmi identifica esta aportación concreta.

**Inicio 2026-10-26 (§26.398):** DS-022 — Validar un Buque antes de su utilización como Recurso y su guía **0.1 — En elaboración**, sobre CU-096 y DA-095 materialmente cerrado. Cinco participantes, 43 mensajes: 21 síncronos —19 entre participantes y dos self-messages— y 22 replies; seis combined fragments —cinco alt y un loop— y doce operandos/guardas. Compromiso antes de activo/disponibilidad, respuesta especializada de disponibilidad con cobertura/límites, aplicabilidad antes de hechos, fundamento por condición dentro del loop y síntesis de las tres dimensiones fuera. Revalidación y conservación antes de respuesta; cuatro replies terminales alternativos a solicitud inicial. Construcción/contraste y revisión formal/global pendientes; DA conserva 39 nodos, 48 flujos y 18 guardas sin cambios, futura vista CU independiente.

**Primer contraste material 2026-10-27 (§26.399): dos mensajes con ajustes.** Inspeccionados visualmente **DS-022 — Validar un Buque antes de su utilización como Recurso.jpg** y estructuralmente **fav(7).xmi** de esta aportación. Confirmados **cinco participantes, 43 mensajes, dos self-messages, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Se exportan 21 replies en vez de los 22 previstos por el tipo incorrecto de Informar impedimento de autorización.

**Ajuste 1 — M26 — Devolver límites de aplicabilidad, paso 26 de la guía.** Es Reply Message con origen **Valoración del uso y fundamento** y destino **Coordinación de validación del Buque**, como respuesta a **Delimitar aplicabilidad indeterminada** (M25). Tipo, extremos, nombre y Documentation ya conformes. Sus eventos de envío y recepción están exportados directamente en el loop, fuera del alt de aplicabilidad; la imagen también lo sitúa bajo el borde inferior de ese alt. Ambos eventos deben pertenecer al siguiente camino completo:

**Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [indeterminada].**

Situarlo después de **Delimitar aplicabilidad indeterminada** y antes de cerrar **Aplicabilidad de la condición**, al final de [indeterminada]. Corregir pertenencia de ambos eventos, no sólo apariencia gráfica. **Relacionar condición, fundamento y límites** (M27) y **Confirmar fundamento de la condición** (M28) permanecen después de cerrar ese alt, dentro del loop, ya conformes. No cambiar Documentation, origen/destino o tipo de M26 ni crear mensaje adicional.

**Ajuste 2 — M43 — Informar impedimento de autorización, paso 43 de la guía.** Cambiar **Synchronous Message** por **Reply Message**. Origen **Coordinación de validación del Buque**, destino **Gestor**, como respuesta directa a **Solicitar validación de un Buque** (M01). Ubicación **Autorización de validación → [no autorizada]**, después de **Devolver fundamento del impedimento de autorización** (M42), como respuesta terminal alternativa sin continuación por operandos hermanos. Extremos, nombre, Documentation y ubicación ya conformes; conservarlos. No crear mensaje adicional. Tras corregir el tipo habrá **21 síncronos —incluidos dos self-messages— y 22 replies**, manteniendo 43 mensajes.

**Resto conforme:** nombres, Documentation de diagrama, cinco participantes, 43 mensajes, seis fragmentos y doce operandos; operadores, guardas y jerarquía de fragmentos. Tipos y extremos de los otros mensajes conformes; ambos eventos de todos los demás pertenecen al operando esperado y el orden vertical es correcto. Replies conformes con extremos inversos a sus solicitudes. La Interaction no exporta Documentation independiente en esta aportación, sin atribuir omisión editable; la del diagrama está comprobada.

La imagen confirma precisión del Gestor, momentos/compromiso antes de activo/disponibilidad, respuesta especializada de disponibilidad antes de condiciones y Hechos interpretables sólo en aplicable. Fundamento de condición dentro del loop después del alt; síntesis de las tres dimensiones y revalidación fuera. Continuidad de la respuesta conserva sus dos alternativas; los otros tres replies terminales llegan al Gestor. Sin otros ajustes detectados. Activaciones automáticas admitidas sin número fijo o cambios imposibles exigidos.

CU-096, DA-095, DS-022 y sus guías mantienen **0.1 — En elaboración**. Contraste material DS abierto hasta corregir/verificar ambos ajustes; DA mantiene cierre §26.397 sin nueva exportación exigida. Revisión formal/global completa y primera consolidación posteriores, con fase En revisión guardada. Futura vista CU independiente. Fuentes y guías canónicas ya contienen estructura/tipo correctos; no se cambia comportamiento, nombres, Documentation o archivos aportados.

Evidencia: imagen libfile_b6fe6805b0848191ab5ed139b43e30fc; XMI libfile_8e5522d278e4819196eb901956fd41c1, SHA-256 47d41dfcf63cb2b0d13f45e24b6dfea26e7d2e002420a13658273bf9035d76d7. fav(7).xmi identifica esta aportación concreta.

**Corrección y cierre material 2026-10-27 (§26.400):** inspeccionados visualmente **DS-022 — Validar un Buque antes de su utilización como Recurso(1).jpg** y estructuralmente **fav(8).xmi** de esta aportación. Resueltos ambos ajustes de §26.399: **M26 — Devolver límites de aplicabilidad** tiene eventos de envío y recepción dentro de Aplicabilidad de la condición → [indeterminada], después de Delimitar aplicabilidad indeterminada y antes de cerrar el alt; **M43 — Informar impedimento de autorización** es Reply Message de Coordinación de validación del Buque hacia Gestor como respuesta a Solicitar validación de un Buque.

Conformes **cinco participantes, 43 mensajes —21 síncronos, incluidos dos self-messages, y 22 replies—, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Nombres, tipos, extremos, Documentation del diagrama, participantes, mensajes, fragmentos y operandos, guardas, jerarquía, pertenencia de ambos eventos y orden vertical conformes. Replies con extremos inversos a sus solicitudes; cuatro respuestas terminales alternativas a una misma solicitud inicial. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

La imagen confirma momentos/compromiso antes de activo/disponibilidad, respuesta especializada de disponibilidad antes de condiciones y Hechos interpretables sólo en aplicable. Relacionar condición, fundamento y límites y su reply permanecen dentro del loop después de cerrar el alt de aplicabilidad; síntesis conjunta de las tres dimensiones y revalidación fuera del loop. Continuidad de la respuesta y los cuatro replies terminales conservan alternativas sin continuación entre operandos hermanos. Activaciones automáticas aceptadas sin número fijo o ajustes imposibles exigidos. La Interaction no exporta Documentation independiente en esta aportación, sin atribuir omisión editable; la del diagrama está comprobada.

CU-096, DA-095, DS-022 y sus guías mantienen **0.1 — En elaboración**. Ambos contrastes materiales cerrados: DA-095 §26.397 y DS-022 §26.400. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 / DS-000 §17 y global ARQ-000 §21.18 de la unidad, con fase En revisión guardada antes de primera consolidación. Futura vista CU independiente. Sin cambios de comportamiento o Documentation canónica ni modificación de los archivos aportados.

Evidencia: imagen libfile_1ca50d9cef148191bd3e918f60d722ef; XMI libfile_69957afe74fc8191bcfe04162a447df7, SHA-256 e51e09bc5e32e6c07471645530c655c5688a16b84aed729949fe60f22937a553. fav(8).xmi identifica esta aportación concreta.

## 8. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU-096 principal; RF/RN/DOM y PRC contextuales identificados, nivel funcional/conceptual. DA-010/013/087/090/091 y DS-010/020 como contraste, sin estructura obligatoria. |
| 7–10 | Conforme | 39 nodos de granularidad funcional con Documentation exacta coincidente con guía. N09 activo y N10 disponibilidad explícitos, con resultados/límites antes de condiciones. |
| 11–16 | Conforme | Ocho decisiones, 18 guardas, cinco Merge; N15 y N25 tienen tres alternativas, resto sí/no. Resultados materiales excluyentes, convergencias de alternativas y referencias N auxiliares. |
| 17 | No aplicable | Sin concurrencia funcional real que requiera Fork/Join. |
| 18–24 | Conforme | Gestor/Sistema aclaran responsabilidades, Inicio en Gestor; convergencias no sincronizan. Sin clases/Actores inventados por particiones; impedimentos y excepciones significativos representados. |
| 25–26 | No aplicable | Consulta sin cancelación voluntaria o interrupción UML específica; no se importan desde un mantenimiento. |
| 27–31 | Conforme | Uso favorable exige tres dimensiones fundadas; causa material decisiva distinta de impedimento de consulta. N32–N35 separan conservación de resultado; sin activación o utilización producida por validar. |
| 32–34 | Conforme | Trazabilidad y guía de 39 pasos con cuatro comprobaciones amplias, Documentation adyacente y 48 flujos al existir ambos extremos. |
| 35 | Conforme | Cierre visual §26.396/397: compromiso/activo/disponibilidad antes del bucle, fundamento antes de repetir, síntesis fuera y tres comunicaciones a Fin; cruces con puentes y recorridos legibles. |
| 36 | No aplicable | Sin notas UML específicas que sustituyan comportamiento. |
| 37–40 | Conforme | fav(6).xmi cierra §26.397: N02 corregida, Documentation completa incluido Fin, nombres/tipos/marcadores/pertenencias, 48 flujos y 18 guardas conformes. Gráfica igual a imagen revisada, XMI complementario. |
| 41–43 | Conforme | DA aclara las tres dimensiones, aplicabilidad y resultados, con identificador/ruta estables e índice fiel al estado. |

**Balance:** 39 conformes y cuatro no aplicables de 43.

**Veinte comprobaciones funcionales de CU-096 §19: conformes en CU/DA/DS.**

1. Gestor con facultad específica sobre consulta, Buque, contexto, hechos y respuesta; sin acceso universal por propiedad o función.
2. Buque, actividad, uso, Empresa/ámbito y referencias temporales esenciales interpretables sin sustitución o datos fabricados.
3. Activo, disponibilidad y condiciones del uso permanecen diferenciados; registro, Tipo, previsión, asignación o uso previo no los acreditan.
4. Condición funcional de activo se fundamenta para momento exigible sin imponer atributo/Estado único o activar el Buque.
5. Periodo de compromiso comprende fases necesarias según fuente, sin imponer todas o inventar duraciones.
6. Consulta temporal o material parcial no se presenta como validación integral favorable de todo el uso.
7. Disponibilidad usa comprobación/fundamento pertinente, autorizado, vigente y con cobertura suficiente, distinto de activo o adecuación.
8. Disponibilidad parcial, antigua, ausente o limitada no se convierte en disponibilidad total; ausencia de conflictos no basta sin cobertura.
9. Condiciones, combinaciones y alternativas sólo según fuentes, sin listas de equipo, autorizaciones o umbrales universales inventados.
10. Aplicabilidad antes de recuperar hechos de condición; no aplicable no es evidencia favorable y desconocida conserva límite.
11. Hechos/acreditaciones corresponden a Buque, uso, ámbito y tiempos; pendiente, contradicción, recuperación fallida o acceso parcial no implican incumplimiento material.
12. Fundamento por condición relacionado antes de repetir; síntesis de las tres dimensiones fuera del bucle.
13. Uso sustentado exige activo, disponibilidad y conjunto necesario o vía íntegra admitida con condiciones comunes suficientemente comprobados.
14. Causa material decisiva puede impedir uso con otros límites explícitos; no se infiere de mera falta de datos o de una alternativa aislada.
15. Sin conclusión suficiente se comunica comprobación limitada; expediente vacío o cero condiciones no acreditan aptitud.
16. Compatibilidad de transporte sólo cuando corresponda; no sustituye aptitud náutica y no supone Remolque/Vehiculo obligatorios.
17. Revalidación antes de responder y controles del proceso que utiliza en momento exigible, sin garantía futura o reintento automático.
18. Conservación sólo exigible, sin registro universal; sus límites no recalculan resultado material.
19. No activación, acreditación nueva, mantenimiento, reserva, asignación, Desplazamiento o utilización efectiva producidos por validar.
20. Histórico funcional independiente de Auditoria; consulta de ésta sólo Administrador del Sistema y emisión distinta de recepción.

Escenarios contrastados: Buque registrado o asignado sin aptitud acreditada; activo desconocido; no activo o indisponibilidad decisivos con otras lagunas explícitas; disponibilidad parcial/antigua, solicitud sin resultado suficiente o ausencia de conflictos con cobertura desconocida; compromiso que exige preparación/desplazamiento; compatibilidad terrestre no requerida o distinta de aptitud náutica; alternativa admitida con otra limitada; fuente contradictoria, cero condiciones, periodo esencial desconocido, acceso parcial y conservación limitada. No se fabrica aptitud o incumplimiento a partir de desconocimiento.

**Fuentes y alcance:** RF-REC-003 y RN-REC-006 releídos como obligación previa al uso de activo, disponible y condiciones; RN-REC-001/002/003 y RN-PRA-005 cuando corresponda delimitan naturaleza, adecuación, compromiso y condiciones especializadas. DOM-003 §§9.2–9.6 mantiene identidad, previsión, asignación y utilización diferentes; no asignación previa al Acta universal sin regla expresa. CU-091/DA-090/DS-020 preserva disponibilidad por identidad/finalidad/periodo, con cobertura y límites; CU-092 compatibilidad de transporte sólo cuando proceda. CU-011/PRC-011, CU-014/PRC-004, CU-012/PRC-012 y CU-013/PRC-013 conservan asignación, realización, Desplazamiento y acreditación nueva. RN-SEG-001 y RN-AUD-001/002/003 preservan acceso e histórico sin consulta de Auditoria por Gestor. Precedentes DA-010/013/087/090/091, DS-010 §§5.4–5.5 y DS-020, e histórico H2-REC-007 contrastados en §26.394/395; DS-021 como forma de guía/replies, sin importar capacitación profesional. Contraste acotado, sin nueva revisión material integral de anteriores. Normas CU-000 §25, DA-000 §19, DS-000 §§14.8/17, ARQ-000 §21.18, NOM-001 §14.4 y NOM-002/004, especialmente NOM-004 §§10.3–10.4. No nuevas RF/RN/PRC, campos activo/Estado universales, catálogos Tipo, autorizaciones, equipos o reglas legales externas inventados. No se certifica legislación externa ni aptitud real de un Buque concreto.

**Revisión global ARQ-000 §21.18 — 17 aspectos:**

| Aspecto | Dictamen y evidencia |
| --- | --- |
| Propósito | Conforme: Validación conjunta antes del uso sin activar, reservar, asignar o registrar utilización. |
| Alcance | Conforme: Un Buque, actividad/función, Empresa/ámbito, momentos y compromiso; tres dimensiones necesarias para positivo integral. |
| Estructura | Conforme: Cabeceras completas, índices y fuentes/guías separadas conforme a NOM-004. |
| Coherencia interna | Conforme: Diez pasos, seis alternativas, cinco excepciones y resultados corresponden a DA/DS sin igualdad obligatoria de elementos. |
| Coherencia con otros documentos | Conforme: Identidad, disponibilidad, condiciones, asignación y uso diferenciados; fuentes y comprobaciones especializadas preservadas. |
| Referencias | Conforme: Fuentes responsables y precedentes identificados; históricos como apoyo y futura vista CU no materializada por DA/DS. |
| Enlaces y rutas relativas | Conforme: Anclas y enlaces locales de seis documentos comprobados; CU-08, DA03 y rama DS existentes. Sin certificación universal de históricos/enlaces externos. |
| Dependencias | Conforme: Sin activo/disponibilidad/aptitud positivos, evidencia completa o asignación previos como entrada; carencias esenciales producen impedimento, otras límites. |
| Terminología | Conforme: Recurso contextual, activo, disponibilidad, compromiso, aptitud y causa decisiva distintos de Actor/Rol/Permiso y de activaciones UML. |
| Pendientes | Conforme: Sin esenciales conocidos del alcance; vista CU futura y primera consolidación independientes. |
| Ejemplos y escenarios | Conforme: Activo desconocido, causa negativa decisiva con otras lagunas, compromiso parcial/antiguo, alternativas, vacío/contradicción y conservación limitada revisados. |
| Estado | Conforme: CU/DA/DS y guías DA/DS 0.1 En revisión; guía CU 0.1 En elaboración con revisión documental completada y futura vista pendiente. |
| Versión | Conforme: 0.1 anterior a primera 1.0; sin Consolidado anticipado. |
| Fecha de revisión | Conforme: 2026-10-27; creación 2026-10-26 preservada. |
| Trazabilidad relevante | Conforme: Selección §26.394, desarrollo §26.395/398, cierres §26.397/400 y revisión §26.401 relacionados; ajustes N02/M26/M43 resueltos. |
| Normas aplicables | Conforme: 48 CU, 43 DA, 45 DS y 20 comprobaciones funcionales cubiertos por aplicabilidad. |
| Estructura activa del repositorio | Conforme: Fuentes por tipo/grupo, guías por tipo e índices coordinados; sin nuevos paquetes estructurales o implementación. |


**Revisión formal y global 2026-10-27 (§26.401):** CU-096: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-095: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**. DS-022: **45 criterios, 44 conformes y uno no aplicable (17)**. Veinte comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos del alcance.

CU-096, DA-095, DS-022 y guías DA/DS pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Contrastes materiales cerrados DA §26.397 y DS §26.400; N02, M26 y M43 conformes. Sin cambios de nombres, Documentation canónica, tipos, guardas o conexiones ni nueva exportación requerida. Todavía no se declara Consolidado.

**Primera consolidación 2026-10-27 (§26.402):** CU-096, DA-095, DS-022 y guías DA/DS alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.401), contrastes materiales cerrados DA §26.397 / DS §26.400 y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). DS: 45 criterios, 44 conformes y uno no aplicable (17). Veinte comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos del alcance consolidado.

Validación conjunta para un Buque, actividad/función, Empresa/ámbito y tiempos interpretables. Uso favorable integral sólo con activo, disponibilidad para el compromiso y condiciones exigibles suficientemente fundados. Registro, clasificación, previsión, asignación o utilización anterior no equivalen a esas comprobaciones. Compromiso/momentos antes de activo y disponibilidad, condiciones especializadas con aplicabilidad antes de hechos y fundamento por condición antes de repetir; síntesis conjunta fuera del bucle. Causa necesaria decisiva puede impedir uso con otros límites explícitos que no alteren su fundamento; datos desconocidos, contradicción no resuelta o comprobación parcial no se convierten en aptitud o incumplimiento ficticios.

DA conserva **39 nodos, dos particiones, 48 flujos, ocho decisiones, cinco Merge y 18 guardas**, incluida Documentation exacta de N02 y Fin comprobada en XMI. DS conserva **cinco participantes, 43 mensajes —21 síncronos, incluidos dos self-messages, y 22 replies—, seis fragmentos —cinco alt y un loop— y doce operandos/guardas**. Ambos eventos de M26 dentro de [indeterminada] y M43 Reply Message hacia Gestor conformes; cuatro replies terminales alternativos a la solicitud inicial. Activaciones automáticas admitidas sin número fijo. Sin cambios adicionales de nombres, tipos, Documentation, guardas o conexiones; no nueva exportación requerida.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. La consolidación no activa, reserva, asigna, acredita evidencia nueva o registra utilización efectiva del Buque, ni cierra su mantenimiento integral.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RF-REC-003/RN-REC-006 mantienen activo/disponible/condiciones antes de uso; RN-REC-001/002/003, RN-PRA-005 cuando corresponda y DOM-003 §§9.2–9.6 conservan naturaleza, compromiso, identidad/asignación/utilización y condiciones contextuales. Disponibilidad CU-091/DA-090/DS-020 aporta fundamento pertinente y vigente con cobertura/límites, sin copiar su recorrido interno. CU-092 conserva transporte sólo cuando proceda y no sustituye aptitud náutica. CU-011/PRC-011, CU-014/PRC-004, CU-012/PRC-012 y CU-013/PRC-013 mantienen asignación, realización, Desplazamiento y acreditación nueva. Precedentes antiguos DA-010/013, DS-010 §§5.4–5.5 y posteriores DA-087/090/091, DS-020 e histórico H2-REC-007 mantienen contraste acotado de §26.394/395, sin importar diseño histórico o nueva revisión material integral.

Revisados escenarios de activo desconocido, no activo/indisponibilidad decisivos con otras lagunas, resultado de disponibilidad parcial/antiguo o ausente, ausencia de conflictos con cobertura desconocida, compromiso con preparación/desplazamiento, causa necesaria incumplida, alternativa admitida con otra limitada, transporte no requerido, identidad/periodo esenciales no interpretables, contradicción, cero condiciones, acceso parcial y conservación parcial/fallida/indeterminada. No registro universal ni campos activo/Estado, listas de equipo, inspecciones, seguros, autorizaciones o reglas legales externas inventados. Revalidación antes de respuesta y controles del proceso que finalmente utiliza en momento exigible; sin garantía futura o reintento automático. Conservación sólo exigible, distinta del resultado material; emisión distinta de recepción y utilización efectiva. Histórico funcional independiente de Auditoria, consultable ésta sólo por Administrador del Sistema. Primera 1.0 conforme a NOM-001 §14.4; guías conforme a NOM-004 §§10.3–10.4. Modelo material sin cambios.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
