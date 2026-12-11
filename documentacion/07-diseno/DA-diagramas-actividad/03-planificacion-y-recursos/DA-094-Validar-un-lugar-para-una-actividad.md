# DA-094 — Validar un lugar para una actividad

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-094 — Validar un lugar para una actividad.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-094 — Validar un lugar para una actividad |
| **Identificador** | DA-094 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-26 |
| **Última revisión** | 2026-10-26 |
| **Descripción** | Representa la validación contextual de un LugarPractica o LugarExamen mediante autorización y delimitación del uso, condiciones y momentos exigibles, aplicabilidad antes de hechos, fundamento por condición y síntesis de validez, falta decisiva de validez o límites, con revalidación y conservación exigible sin asignar, designar oficialmente o registrar utilización efectiva. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · PRC-004/006/011/013 · CU-011/013/014/016/062/063/064/065/091/092 · DA-010/013/015/063/064 · DS-010 · CU-095 · DA-094 |
| **Dependencias** | RF-CEN-005 · RN-CEN-005 · RN-CEN-004/006 · RN-PRA-005 · RN-EVA-007 · DOM-003 §§7.8/9.11–9.13 · RN-SEG-001 · RN-AUD-001/002/003 · fuentes documentales, temporales y normativas aplicables |
| **Palabras clave** | lugar, LugarPractica, LugarExamen, actividad, adecuación, condiciones, vigencia, fundamento, límites |

---

## Índice

- [1. Alcance, particiones y precedentes](#1-alcance-particiones-y-precedentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Resultados y correspondencia](#3-resultados-y-correspondencia)
- [4. Construcción y contraste](#4-construcción-y-contraste)
- [5. Estado y revisión](#5-estado-y-revisión)
- [6. Cierre del contraste material](#6-cierre-del-contraste-material)
- [7. Revisión formal y global](#7-revisión-formal-y-global)

---

## 1. Alcance, particiones y precedentes

Nivel funcional o conceptual. Fuente principal [CU-095](../../../05-casos-uso/CU-08-recursos-logistica/CU-095-Validar-un-lugar-para-una-actividad.md), §§3/7–10/18–19. RF-CEN-005/RN-CEN-005 directos; RN-PRA-005 y RN-EVA-007 condicionados, RN-CEN-004/006 y DOM-003 §§7.8/9.11–9.13 de contexto. Selección §26.389 y desarrollo §26.390.

Una solicitud sobre un lugar inequívocamente identificado en su función de LugarPractica o LugarExamen, una actividad concreta identificable, uso, Empresa/ámbito y referencia temporal interpretables. No se exigen ambos tipos de lugar ni se crean dos casos por su naturaleza. El término lugar no introduce una clase genérica Lugar. La validez para otro uso, actividad, grupo, convocatoria, ámbito o momento no se traslada automáticamente.

Centro, LugarPractica, LugarExamen y BuqueBase conservan sus responsabilidades aunque compartan dirección o espacio físico. Si la referencia ordinaria de Centro basta para una práctica, CU-014 conserva ese recorrido y no se crea o exige un LugarPractica para representar aulas o espacios internos. Esta consulta no resuelve una referencia insuficiente creando un lugar, cambiando su función o eligiendo otra identidad. Si falta la identidad funcional necesaria para la pregunta, se comunica impedimento y se mantiene la actuación responsable separada.

Para Examen se utiliza la convocatoria concreta cuando su información sea necesaria para determinar condiciones. La previsión de Acta/Plantilla no prevalece sobre la fuente oficial de TituloConvocatoriaExamen. Una convocatoria con varios lugares exige interpretar el lugar admisible o pertinente para el alcance individual cuando corresponda; no se presupone que todos los lugares admitidos sean intercambiables. Validar un candidato no lo designa oficialmente, no sustituye un lugar asignado ni modifica convocatoria o participación.

Se determinan las condiciones realmente exigibles y los momentos en que deben satisfacerse, conforme a fuentes identificables: naturaleza de actividad y uso, capacidad y grupo cuando procedan, instalaciones, medios, documentación o autorizaciones, vigencia, ámbito territorial/normativo, condiciones de convocatoria u otras pertinentes. No son campos obligatorios universales ni una lista cerrada de requisitos. Tipo puede clasificar función o actividad dentro del apartado admitido; una etiqueta o estar registrado no demuestra aptitud. No se inventan aforos, titulaciones, seguros, autorizaciones, distancias, plazos o reglas legales externas.

La condición se interpreta según su fuente y combinación: requisitos necesarios, condiciones comunes y alternativas sólo cuando estén realmente admitidas. No se inventa que todo sea acumulativo o que una alternativa exista. Si una alternativa íntegra y las condiciones comunes sustentan el alcance, la limitación de otra no utilizada no invalida automáticamente la conclusión. Un dato desfavorable sólo fundamenta falta de validez cuando es decisivo conforme a las reglas del uso. Datos contradictorios sin interpretación suficiente conservan límites; no se elige arbitrariamente entre fuentes.

Aplicabilidad antes de recuperar hechos protegidos de cada condición. Para las aplicables se utilizan hechos, documentación, acreditaciones o resultados de comprobaciones ya pertinentes y utilizables, con sujeto, procedencia, alcance, validez y vigencia suficientes. No aplicable no es prueba favorable o desfavorable; desconocimiento, acreditación pendiente, recuperación fallida, insuficiencia, incoherencia o acceso parcial no equivalen a invalidez material. CU-013/PRC-013 conserva aportación, subsanación y acreditación nueva: esta consulta no las ejecuta.

Cuando una condición del uso requiera disponibilidad u otra comprobación especializada, se utiliza un resultado existente pertinente, suficientemente fundado y vigente o se delimita lo que falta. No se ejecuta automáticamente CU-091 ni se duplica su recorrido de disponibilidad; CU-092 conserva compatibilidad de Buque/Remolque/Vehiculo. Una comprobación acotada de ciertas condiciones declara ese alcance y no se presenta como validación global del uso, disponibilidad, reserva o garantía futura. La Fecha de consulta no sustituye el momento exigible; tampoco se impone vigencia durante cualquier intervalo universal. Si el tiempo esencial de la pregunta no es interpretable hay impedimento; si la pregunta es conocida y faltan hechos de vigencia, hay limitación de valoración.

La síntesis diferencia validez sustentada para todas las condiciones necesarias del alcance, falta de validez fundada en condición decisiva o comprobación limitada/indeterminada cuando no se sustenta ninguna de las anteriores. La falta de datos no se convierte en falta de validez. Cero condiciones conocidas o expediente vacío tampoco sustentan validez ni invalidez. La respuesta identifica lugar, función, actividad/uso, ámbito, tiempo, fuentes, fundamento y límites permitidos; una validez parcial no certifica el resto del uso. Revalidación antes de responder sin reintento automático.

Fuera alta, modificación, baja o fusión del lugar; gestión de Persona/contactos, Documento/Enlace, Normativa/Configuracion o permisos; ocupación, reserva, búsqueda/selección de lugares, asignación de recursos, designación oficial o cambio de convocatoria, planificación, comunicación administrativa, participación, realización efectiva o Resultado académico. No clase Validez, atributo apto universal, registro o instantánea por consulta, ni autorización oficial producida por el resultado. Conservar fundamento sólo en la medida exigible; histórico funcional independiente de Auditoria, consultable ésta sólo por Administrador del Sistema. Documento externo con enlace estable conserva §26.322.

| Precedente contrastado en §26.389 | Patrón o frontera | Aplicación |
| --- | --- | --- |
| DA-010 §§9.3–9.4; CU-011 flujo principal | Adecuación y condiciones dentro de asignación; disponibilidad, compatibilidad y selección diferenciadas | Consulta acotada sin buscar candidatos o consolidar asignación |
| DS-010 §5.4 | Condiciones del recurso como responsabilidad conceptual especializada | No crear lifeline por lugar/condición ni imponer un DS por analogía |
| DA-013 §§4.3/8.3; CU-014 pasos 5/8/17 | Centro suficiente o ubicación específica, condiciones y coherencia global de realización | No forzar LugarPractica o tramos ni gestionar realización desde la consulta |
| DA-015 §2 N06–N08/N14 y §3 | Condiciones de convocatoria y lugar, lugar asignado/efectivo y hechos individuales | No modificar lugar oficial, participación o Resultado por validar |
| DA-063/064; CU-064/065 §2 | Alta de identidad sin aptitud universal o asignación implícita | No repetir registro ni convertir existencia en validez |

Inventario-Fuentes-Historicas §10.7, H2-REC-008/009, distingue aptitud contextual, capacidad, vigencia/intervalo y lugar previsto/asignado/efectivo frente al oficial de convocatoria. Se conserva necesidad funcional, no clases ActaLugarPractica/ActaLugarExamen, atributos o métodos históricos. Contraste documental acotado de diagramas antiguos y recientes, sin nueva inspección visual/XMI de anteriores; fuentes vigentes prevalecen.

**Documentation exacta del diagrama:**

> Representa la validación contextual de un LugarPractica o LugarExamen mediante autorización y delimitación del uso, condiciones y momentos exigibles, aplicabilidad antes de hechos, fundamento por condición y síntesis de validez, falta decisiva de validez o límites, con revalidación y conservación exigible sin asignar, designar oficialmente o registrar utilización efectiva.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita validar un lugar y precisa su identidad funcional, actividad, uso, contexto y referencia temporal, sin conceder autorización oficial, asignar el lugar o confirmar su utilización efectiva.

**Partición Sistema — Documentation exacta:**

> Representa autorización, interpretación del lugar y uso, determinación y comprobación de condiciones, valoración conjunta, revalidación y conservación exigible con fundamento y límites, sin modificar lugares, convocatorias, asignaciones o realizaciones.

## 2. Nodos y recorrido canónico

36 nodos, dos particiones, 45 flujos, ocho decisiones, cinco Merge y 18 guardas. Referencias auxiliares fuera de Name y Documentation; nombres humanos como referencia operativa.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia la solicitud de validar un lugar para una actividad sin asignar, designar oficialmente o registrar utilización efectiva. | N02 — Solicitar validación de un lugar |
| N02 | Gestor · Action | Solicitar validación de un lugar | Solicita comprobar validez funcional de un lugar identificado para una actividad y uso concretos, sin alta, reserva, asignación o cambio de convocatoria. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina contexto de gestión y facultad específica sobre consulta, lugar, actividad y referencias antes de recuperar hechos protegidos. | N04 — ¿Está autorizada la validación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la validación solicitada? | Distingue facultad suficiente de denegación sin permiso universal por función o propiedad del lugar; denegación no significa invalidez material. | [sí] N05 — Precisar lugar, actividad y uso; [no] N33 — Reunir impedimentos de validación |
| N05 | Gestor · Action | Precisar lugar, actividad y uso | Precisa identidad funcional de LugarPractica o LugarExamen, actividad, uso, Empresa o ámbito y referencia temporal pertinentes sin designar oficialmente o asignar el lugar. | N06 — Resolver identidad funcional y alcance |
| N06 | Sistema · Action | Resolver identidad funcional y alcance | Resuelve lugar y función, actividad, uso y tiempo sin sustituir identidades o crear un lugar. Centro suficiente no obliga a LugarPractica; previsión de Acta no sustituye información oficial de convocatoria. | N07 — ¿Son interpretables el lugar y el alcance? |
| N07 | Sistema · Decision Node | ¿Son interpretables el lugar y el alcance? | Distingue identidad funcional y contexto esenciales interpretables de impedimento que no se resuelve fabricando lugar, función, actividad, convocatoria o referencia temporal. | [sí] N08 — Determinar condiciones y momentos exigibles; [no] N33 — Reunir impedimentos de validación |
| N08 | Sistema · Action | Determinar condiciones y momentos exigibles | Determina fuentes, condiciones, combinaciones o alternativas admitidas, cobertura y momentos exigibles del uso. Incluye capacidad, medios, autorizaciones o convocatoria sólo cuando procedan; no inventa campos o reglas universales. | N09 — Reunir entrada a la siguiente condición |
| N09 | Sistema · Merge Node | Reunir entrada a la siguiente condición | Reúne entrada inicial y continuación tras relacionar fundamento para comprobar otra condición, sin sincronizar ramas concurrentes. | N10 — ¿Quedan condiciones por comprobar? |
| N10 | Sistema · Decision Node | ¿Quedan condiciones por comprobar? | Distingue condición potencial pendiente del paso a valoración conjunta; cero iteraciones o conjunto desconocido no acredita validez o invalidez. | [sí] N11 — Determinar aplicabilidad de la condición; [no] N21 — Interpretar conjuntamente la validez del uso |
| N11 | Sistema · Action | Determinar aplicabilidad de la condición | Determina si la condición es aplicable al lugar, función, actividad, uso, ámbito y tiempo antes de recuperar sus hechos protegidos; conserva fundamento o incertidumbre. | N12 — ¿Qué aplicabilidad tiene la condición? |
| N12 | Sistema · Decision Node | ¿Qué aplicabilidad tiene la condición? | Separa condición aplicable, no aplicable o indeterminada; desconocimiento no equivale a no exigencia y no aplicable no es prueba favorable o desfavorable. | [aplicable] N13 — Recuperar hechos y comprobaciones utilizables; [no aplicable] N16 — Identificar condición no aplicable; [indeterminada] N17 — Reunir límites de la condición |
| N13 | Sistema · Action | Recuperar hechos y comprobaciones utilizables | Recupera hechos, documentación, acreditaciones o resultados existentes pertinentes y autorizados de la condición aplicable. Disponibilidad u otra comprobación requerida debe corresponder a uso y tiempo, sin ejecutar automáticamente su proceso o acreditar evidencia nueva. | N14 — ¿Permiten los hechos valorar la condición? |
| N14 | Sistema · Decision Node | ¿Permiten los hechos valorar la condición? | Comprueba suficiencia, coherencia, correspondencia y vigencia del fundamento; pendiente, acceso parcial, recuperación fallida o contradicción no se convierten en incumplimiento material. | [sí] N15 — Valorar cumplimiento contextual de la condición; [no] N17 — Reunir límites de la condición |
| N15 | Sistema · Action | Valorar cumplimiento contextual de la condición | Valora condición según fuente, sujeto y momentos exigibles; contrasta condiciones oficiales cuando correspondan, sin convertir previsión, registro o clasificación en autorización o aptitud universal. | N19 — Reunir comprobación de la condición |
| N16 | Sistema · Action | Identificar condición no aplicable | Identifica y fundamenta no aplicabilidad sin consultar hechos como aplicables ni tratarla como validez o falta de validez del uso. | N19 — Reunir comprobación de la condición |
| N17 | Sistema · Merge Node | Reunir límites de la condición | Reúne aplicabilidad indeterminada o hechos insuficientes o incoherentes antes de delimitar incertidumbre; no sincroniza alternativas. | N18 — Delimitar incertidumbre de la condición |
| N18 | Sistema · Action | Delimitar incertidumbre de la condición | Delimita fuentes, hechos, acreditaciones, resultados especializados, acceso o vigencia insuficientes; mantiene lo conocido sin fabricar validez o invalidez. | N19 — Reunir comprobación de la condición |
| N19 | Sistema · Merge Node | Reunir comprobación de la condición | Reúne valoración, no aplicabilidad o incertidumbre con significados y fundamentos propios antes de relacionarlos con el resto del alcance. | N20 — Relacionar condición, fundamento y límites |
| N20 | Sistema · Action | Relacionar condición, fundamento y límites | Relaciona condición, fuentes, hechos o comprobaciones utilizados, valoración y límites antes de continuar; no crea acreditación, registro persistente por iteración o asignación. | N09 — Reunir entrada a la siguiente condición |
| N21 | Sistema · Action | Interpretar conjuntamente la validez del uso | Interpreta condiciones necesarias, combinaciones, alternativas realmente admitidas y cobertura fuera del bucle. Validez requiere fundamento suficiente; falta de validez exige condición decisiva. Con contradicción no resuelta o sin conclusión suficiente conserva límites; expediente vacío no acredita ningún resultado material. | N22 — ¿Qué validez puede sustentarse? |
| N22 | Sistema · Decision Node | ¿Qué validez puede sustentarse? | Separa conclusiones excluyentes: validez sustentada si se demuestra el conjunto necesario o vía admitida completa con condiciones comunes; falta de validez decisiva si una condición impide el uso conforme a fuentes y alternativas; comprobación limitada cuando ninguna conclusión material puede sustentarse. No decide por mera existencia o ausencia de registros. | [validez sustentada] N23 — Determinar validez del lugar para el uso; [falta de validez decisiva] N24 — Determinar falta de validez fundamentada; [comprobación limitada] N25 — Delimitar comprobación limitada o indeterminada |
| N23 | Sistema · Action | Determinar validez del lugar para el uso | Determina validez suficientemente fundada para lugar, función, actividad, uso, ámbito y tiempo del alcance; no certifica el resto de usos, designación oficial, disponibilidad futura, reserva o asignación. | N26 — Reunir conclusión y límites de validación |
| N24 | Sistema · Action | Determinar falta de validez fundamentada | Determina condición decisiva que impide el uso según fuentes y alternativas pertinentes, con causa y alcance, sin deducir invalidez universal de un dato aislado o de falta de información. | N26 — Reunir conclusión y límites de validación |
| N25 | Sistema · Action | Delimitar comprobación limitada o indeterminada | Delimita hechos conocidos y lagunas cuando no se sustenta validez ni falta decisiva de validez; no emite aptitud o invalidez ficticias por cobertura desconocida o expediente vacío. | N26 — Reunir conclusión y límites de validación |
| N26 | Sistema · Merge Node | Reunir conclusión y límites de validación | Reúne validez, falta decisiva de validez o comprobación limitada con fundamento y alcance propios antes de revalidar; no sincroniza alternativas. | N27 — Revalidar alcance y autorización de respuesta |
| N27 | Sistema · Action | Revalidar alcance y autorización de respuesta | Revalida lugar, función, actividad, uso, ámbito, referencia temporal, vigencia del fundamento y autorización para responder; no garantiza futuro, asigna o repite automáticamente. | N28 — ¿Puede comunicarse una respuesta vigente y autorizada? |
| N28 | Sistema · Decision Node | ¿Puede comunicarse una respuesta vigente y autorizada? | Comprueba fundamento vigente y autorización suficiente; cambio esencial o restricción impiden presentar respuesta como actual o permitida, sin recalcular validez material por ese motivo. | [sí] N29 — Conservar fundamento y trazabilidad exigibles; [no] N33 — Reunir impedimentos de validación |
| N29 | Sistema · Action | Conservar fundamento y trazabilidad exigibles | Atiende conservación realmente exigible de contexto, condiciones, fuentes, hechos, conclusión y límites; puede satisfacerse sin registro nuevo y no produce autorización oficial, asignación o Auditoria universales. | N30 — ¿Está satisfecha la conservación exigible? |
| N30 | Sistema · Decision Node | ¿Está satisfecha la conservación exigible? | Distingue conservación satisfecha de parcialidad, fallo o indeterminación, sin recalcular validez material o imponer un registro no obligatorio. | [sí] N31 — Comunicar validación, fundamento y límites; [no] N32 — Comunicar validación y límites de conservación |
| N31 | Sistema · Action | Comunicar validación, fundamento y límites | Comunica validez sustentada, falta decisiva de validez o comprobación limitada con alcance y fundamento permitidos; emisión no acredita recepción, designación oficial, asignación o utilización efectiva. | N36 — Fin |
| N32 | Sistema · Action | Comunicar validación y límites de conservación | Comunica resultado material conocido y conservación exigible no satisfecha o indeterminada, sin afirmar cierre íntegro o reinterpretar esos límites como invalidez del lugar. | N36 — Fin |
| N33 | Sistema · Merge Node | Reunir impedimentos de validación | Reúne facultad inicial insuficiente, lugar o contexto esenciales no interpretables o respuesta sin vigencia o autorización suficientes; no convierte impedimento en invalidez material. | N34 — Conservar motivo permitido del impedimento |
| N34 | Sistema · Action | Conservar motivo permitido del impedimento | Atiende motivo y trazabilidad exigibles y permitidos del impedimento, con límites conocidos, sin revelar información protegida o exigir un registro universal de Auditoria. | N35 — Comunicar validación impedida |
| N35 | Sistema · Action | Comunicar validación impedida | Comunica impedimento y límites permitidos sin sustituir lugar o actividad, crear identidades, designar lugares o afirmar invalidez material; conserva límites de trazabilidad conocidos sin cierre íntegro ficticio. | N36 — Fin |
| N36 | Sistema · Activity Final Node | Fin | Finaliza con validez, falta decisiva de validez, comprobación limitada, límites de conservación o impedimento comunicados para el alcance permitido, sin asignar, designar oficialmente o registrar utilización efectiva del lugar. | Sin salida |


| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar validación de un lugar | Sin guarda |
| N02 — Solicitar validación de un lugar | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Está autorizada la validación solicitada? | Sin guarda |
| N04 — ¿Está autorizada la validación solicitada? | N05 — Precisar lugar, actividad y uso | sí |
| N04 — ¿Está autorizada la validación solicitada? | N33 — Reunir impedimentos de validación | no |
| N05 — Precisar lugar, actividad y uso | N06 — Resolver identidad funcional y alcance | Sin guarda |
| N06 — Resolver identidad funcional y alcance | N07 — ¿Son interpretables el lugar y el alcance? | Sin guarda |
| N07 — ¿Son interpretables el lugar y el alcance? | N08 — Determinar condiciones y momentos exigibles | sí |
| N07 — ¿Son interpretables el lugar y el alcance? | N33 — Reunir impedimentos de validación | no |
| N08 — Determinar condiciones y momentos exigibles | N09 — Reunir entrada a la siguiente condición | Sin guarda |
| N09 — Reunir entrada a la siguiente condición | N10 — ¿Quedan condiciones por comprobar? | Sin guarda |
| N10 — ¿Quedan condiciones por comprobar? | N11 — Determinar aplicabilidad de la condición | sí |
| N10 — ¿Quedan condiciones por comprobar? | N21 — Interpretar conjuntamente la validez del uso | no |
| N11 — Determinar aplicabilidad de la condición | N12 — ¿Qué aplicabilidad tiene la condición? | Sin guarda |
| N12 — ¿Qué aplicabilidad tiene la condición? | N13 — Recuperar hechos y comprobaciones utilizables | aplicable |
| N12 — ¿Qué aplicabilidad tiene la condición? | N16 — Identificar condición no aplicable | no aplicable |
| N12 — ¿Qué aplicabilidad tiene la condición? | N17 — Reunir límites de la condición | indeterminada |
| N13 — Recuperar hechos y comprobaciones utilizables | N14 — ¿Permiten los hechos valorar la condición? | Sin guarda |
| N14 — ¿Permiten los hechos valorar la condición? | N15 — Valorar cumplimiento contextual de la condición | sí |
| N14 — ¿Permiten los hechos valorar la condición? | N17 — Reunir límites de la condición | no |
| N15 — Valorar cumplimiento contextual de la condición | N19 — Reunir comprobación de la condición | Sin guarda |
| N16 — Identificar condición no aplicable | N19 — Reunir comprobación de la condición | Sin guarda |
| N17 — Reunir límites de la condición | N18 — Delimitar incertidumbre de la condición | Sin guarda |
| N18 — Delimitar incertidumbre de la condición | N19 — Reunir comprobación de la condición | Sin guarda |
| N19 — Reunir comprobación de la condición | N20 — Relacionar condición, fundamento y límites | Sin guarda |
| N20 — Relacionar condición, fundamento y límites | N09 — Reunir entrada a la siguiente condición | Sin guarda |
| N21 — Interpretar conjuntamente la validez del uso | N22 — ¿Qué validez puede sustentarse? | Sin guarda |
| N22 — ¿Qué validez puede sustentarse? | N23 — Determinar validez del lugar para el uso | validez sustentada |
| N22 — ¿Qué validez puede sustentarse? | N24 — Determinar falta de validez fundamentada | falta de validez decisiva |
| N22 — ¿Qué validez puede sustentarse? | N25 — Delimitar comprobación limitada o indeterminada | comprobación limitada |
| N23 — Determinar validez del lugar para el uso | N26 — Reunir conclusión y límites de validación | Sin guarda |
| N24 — Determinar falta de validez fundamentada | N26 — Reunir conclusión y límites de validación | Sin guarda |
| N25 — Delimitar comprobación limitada o indeterminada | N26 — Reunir conclusión y límites de validación | Sin guarda |
| N26 — Reunir conclusión y límites de validación | N27 — Revalidar alcance y autorización de respuesta | Sin guarda |
| N27 — Revalidar alcance y autorización de respuesta | N28 — ¿Puede comunicarse una respuesta vigente y autorizada? | Sin guarda |
| N28 — ¿Puede comunicarse una respuesta vigente y autorizada? | N29 — Conservar fundamento y trazabilidad exigibles | sí |
| N28 — ¿Puede comunicarse una respuesta vigente y autorizada? | N33 — Reunir impedimentos de validación | no |
| N29 — Conservar fundamento y trazabilidad exigibles | N30 — ¿Está satisfecha la conservación exigible? | Sin guarda |
| N30 — ¿Está satisfecha la conservación exigible? | N31 — Comunicar validación, fundamento y límites | sí |
| N30 — ¿Está satisfecha la conservación exigible? | N32 — Comunicar validación y límites de conservación | no |
| N31 — Comunicar validación, fundamento y límites | N36 — Fin | Sin guarda |
| N32 — Comunicar validación y límites de conservación | N36 — Fin | Sin guarda |
| N33 — Reunir impedimentos de validación | N34 — Conservar motivo permitido del impedimento | Sin guarda |
| N34 — Conservar motivo permitido del impedimento | N35 — Comunicar validación impedida | Sin guarda |
| N35 — Comunicar validación impedida | N36 — Fin | Sin guarda |

## 3. Resultados y correspondencia

Comprobar 36 nodos, dos particiones, 45 flujos, ocho decisiones, cinco Merge y 18 guardas. Actions con una entrada y una salida. N12 tiene aplicable/no aplicable/indeterminada; N22 tiene validez sustentada/falta de validez decisiva/comprobación limitada; otras seis decisiones sí/no. N09 reúne inicio/continuación, N17 límites, N19 comprobación por condición, N26 conclusiones y N33 impedimentos. N20 vuelve a N09 tras relacionar fundamento; N21 sintetiza fuera del bucle. Las salidas de N22 son excluyentes conforme a su Documentation, con incertidumbre o contradicción no resuelta conservadas como límites. Tres comunicaciones llegan a Fin. Sin Fork/Join o reintento; todos los nodos alcanzables y con recorrido hasta Fin.

CU-095 §§8–10/19 conserva identidad funcional, Centro suficiente, fuente oficial de convocatoria, cobertura y resultados especializados pertinentes. Fundamento por condición y síntesis no crean acreditaciones, asignaciones o hechos efectivos.

**DA justificado:** delimita función/uso, condiciones y momentos, aplicabilidad antes de hechos, fundamento por condición, valoración conjunta y resultados distintos de impedimento o conservación limitada. Una decisión de síntesis con tres salidas representa conclusiones excluyentes; no impone dos decisiones binarias por imitación de otro DA. Sin concurrencia real o Fork/Join.

**DS no adicionalmente justificado conforme a DS-000 §§5/6.1 en el alcance actual:** fuentes y hechos/resultados existentes son entradas de la comprobación; todavía no se confirma un intercambio entre responsabilidades cuya secuencia aporte claridad adicional suficiente al CU/DA. Dividir la misma comprobación en lifelines de condiciones/hechos/valoración, copiar DS-021 o repetir Actions como mensajes no constituye por sí solo esa justificación. DS-010 §5.4 respalda la responsabilidad especializada, sin obligar a subdividirla. La ausencia de un sistema externo no es el motivo. Se reevaluará si surge una colaboración temporal concreta —por ejemplo, una intervención responsable confirmada con respuesta propia—, sin inventarla ni reservar número ahora.

**Vista CU:** futura vista temática útil de recursos/logística y actividades, reutilizando Actor Gestor y Use Case sin UCD individual obligatorio. Inicio desde otro contexto no establece include/extend automáticamente.

## 4. Construcción y contraste

Guía DA-094 (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-094-Implementacion-Visual-Paradigm.md`) con Documentation adyacente y flujos al existir extremos.

| Documento | Ruta relativa al repositorio |
| --- | --- |
| Fuente CU | `documentacion/05-casos-uso/CU-08-recursos-logistica/CU-095-Validar-un-lugar-para-una-actividad.md` |
| Fuente DA | `documentacion/07-diseno/DA-diagramas-actividad/03-planificacion-y-recursos/DA-094-Validar-un-lugar-para-una-actividad.md` |
| Guía CU | `documentacion/implementacion/visual-paradigm/diagramas-casos-uso/CU-095-Implementacion-Visual-Paradigm.md` |
| Guía DA | `documentacion/implementacion/visual-paradigm/diagramas-actividad/DA-094-Implementacion-Visual-Paradigm.md` |


Contraste visual: bucle, aplicabilidad de tres ramas, fundamento antes de repetir, síntesis fuera, clasificación de validez con tres ramas, impedimentos y tres comunicaciones hacia Fin. XMI: nombres/tipos, particiones, Documentation del diagrama/particiones/36 nodos, 45 flujos y 18 guardas. Fin documentado y comprobable en XMI sin exigir mostrar su Documentation en imagen.

## 5. Estado y revisión

**1.0 — Consolidado.** Primera consolidación de CU-095/DA-094 y guía DA (§26.393), tras fase 0.1 En revisión guardada (§26.392), contraste material cerrado (§26.391) y comprobación global final. Sin pendientes esenciales conocidos del alcance consolidado. Futura vista CU independiente; sin DS adicional justificado.

Modelo aportado y contraste material cerrado (§26.391); revisión formal/global completada (§26.392), comprobación final y primera consolidación realizadas (§26.393). Sin cambios de consolidados; DC-031 pausado.

## 6. Cierre del contraste material

**Contraste material cerrado 2026-10-26 (§26.391):** inspeccionados visualmente **DA-094 — Validar un lugar para una actividad.jpg** y estructuralmente **fav(3).xmi** de esta aportación. Coinciden **36 nodos, dos particiones, 45 flujos, ocho decisiones, cinco Merge y 18 guardas**. Nombres, tipos/marcadores, pertenencias, Documentation del diagrama, ambas particiones y todos los nodos —incluido Fin—, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

La imagen permite seguir Inicio en Gestor, solicitud, autorización y precisión de lugar/actividad/uso, condiciones y momentos antes del recorrido. Bucle por condiciones a la derecha, con tres ramas de aplicabilidad: sólo aplicable recupera hechos y comprobaciones utilizables. Valoración, no aplicabilidad e incertidumbre convergen antes de relacionar fundamento y volver al Merge de entrada. La valoración conjunta queda fuera del bucle. La síntesis conserva tres guardas excluyentes: validez sustentada, falta de validez decisiva y comprobación limitada, con acciones de conclusión propias antes de converger y revalidar. No se convierte información ausente en invalidez ni se certifica el uso por existir el lugar.

Impedimentos iniciales, de contexto o sobrevenidos convergen en su Merge; conservación exigible diferenciada de validez material; tres comunicaciones terminales llegan al mismo Fin. Nombres y guardas legibles, cruces iniciales diferenciados con puentes. Actions con una entrada y una salida; N12 y N22 con tres alternativas, otras seis decisiones binarias; cinco Merge de alternativas, sin Fork/Join. Todos los nodos alcanzables y con recorrido hasta Fin; sin reintento automático. Fin tiene Documentation exacta comprobada en XMI sin exigir mostrarla en imagen.

CU-095, DA-094 y ambas guías mantienen **0.1 — En elaboración**. El siguiente paso es revisión formal/global completa de la unidad y fase En revisión guardada antes de primera consolidación. Se mantiene evaluación sin DS adicional justificado; futura materialización/contraste de vista CU independientes. Sin cambios de comportamiento, nombres, Documentation canónica, guardas, tipos o conexiones; no nueva exportación requerida. No se modifican los archivos aportados. Quedan disponibles las fuentes, guías y referencias preparadas en §26.390, cuyo guardado anterior no había quedado completado.

Evidencia: imagen libfile_4342826eb450819190e6ea540db1d55e; XMI libfile_68a2829bab348191b423aff95df39d66, SHA-256 cf169a7e7a2005c3ee526b22daaf087ec6d5768ce21d4d83c50465e8b5e28697. fav(3).xmi identifica esta aportación concreta, sin confundir exportaciones anteriores con igual nombre.

## 7. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU-095 principal, RF/RN/DOM y PRC contextuales identificados; nivel funcional/conceptual declarado. DA-010/013/015/063/064 y DS-010 contrastados como apoyo, sin estructura obligatoria. |
| 7–10 | Conforme | 36 nodos de granularidad funcional y Documentation canónica coincidente con guía, adyacente a cada paso. Lugar/uso determina condiciones sin duplicar recorridos por tipo. |
| 11–16 | Conforme | Ocho decisiones, 18 guardas y cinco Merge. N12 aplicabilidad y N22 síntesis tienen tres ramas; otras seis sí/no. Conclusiones excluyentes y convergencias de alternativas; referencias N auxiliares. |
| 17 | No aplicable | Sin concurrencia real o Fork/Join requerido. |
| 18–24 | Conforme | Gestor/Sistema aclaran responsabilidades; Inicio en Gestor, convergencias distintas de sincronización. No clases/Actores inventados por particiones; excepciones y límites conservan significado. |
| 25–26 | No aplicable | Consulta sin cancelación voluntaria o interrupción UML específica; no se añaden por analogía con una modificación. |
| 27–31 | Conforme | Validez requiere cobertura suficiente; falta de validez exige condición decisiva; sin conclusión suficiente se conservan límites. N29–N32 separan conservación de resultado material. Sin autorización oficial, asignación o uso producido. |
| 32–34 | Conforme | Trazabilidad suficiente y guía de 36 pasos, cuatro comprobaciones amplias y 45 flujos creados sólo al existir ambos extremos, con Documentation exacta local. |
| 35 | Conforme | Cierre visual §26.391: bucle a la derecha, fundamento antes de repetir, síntesis fuera con tres guardas, revalidación, conservación e impedimentos claros; tres comunicaciones a Fin y cruces con puentes. |
| 36 | No aplicable | Sin notas UML específicas que sustituyan o completen comportamiento estructural. |
| 37–40 | Conforme | Imagen y fav(3).xmi de §26.391 complementarios: nombres/tipos/marcadores, pertenencias, Documentation de diagrama/particiones/36 nodos, incluido Fin, 45 flujos y 18 guardas conformes. |
| 41–43 | Conforme | DA aclara aplicabilidad, cobertura y tres conclusiones sin confundir datos ausentes con invalidez; nombre/identificador estables e índice actualizado al estado real. |

**Balance:** 39 conformes y cuatro no aplicables de 43.

**Veinte comprobaciones funcionales de CU-095 §19: conformes en CU/DA.**

1. Gestor con facultad específica sobre lugar, actividad, contexto, información y respuesta antes de consultar hechos protegidos.
2. Identidad funcional LugarPractica o LugarExamen, actividad/uso, Empresa/ámbito y tiempo esenciales interpretables; no se exigen ambos tipos ni se inventa clase Lugar.
3. Centro suficiente para una práctica no obliga a crear LugarPractica, aulas, salas o tramos.
4. Coincidencia física con Centro, BuqueBase u otra función no fusiona identidades ni acredita adecuación.
5. Lugar previsto de Acta/Plantilla no prevalece sobre convocatoria oficial; validar candidato no designa, sustituye o modifica lugares oficiales.
6. Condiciones y combinaciones proceden de fuentes responsables; no catálogo cerrado, campos universales o alternativas inventadas.
7. Momentos exigibles diferenciados de Fecha de consulta y de intervalos universales no justificados.
8. Aplicabilidad antes de recuperar hechos de la condición; no aplicable no significa favorable y desconocida conserva límite.
9. Hechos, acreditaciones y resultados utilizados corresponden al lugar, función, uso, ámbito y tiempo pertinentes.
10. Pendiente, recuperación fallida, incoherencia, acceso parcial o falta de datos no se convierten automáticamente en invalidez material.
11. Fundamento por condición relacionado antes de repetir; valoración conjunta fuera del bucle.
12. Validez sustentada exige cobertura suficiente y conjunto necesario o vía íntegra realmente admitida con condiciones comunes satisfechas.
13. Falta de validez requiere condición decisiva conforme a fuentes; un dato aislado no veta alternativas válidas automáticamente.
14. Sin conclusión material suficiente se comunica comprobación limitada; cero condiciones o expediente vacío no prueban validez o invalidez.
15. Disponibilidad u otra comprobación requerida usa resultado pertinente y vigente o conserva límite, sin ejecutar automáticamente CU-091/092 o garantizar uso global.
16. Revalidación de contexto, vigencia del fundamento y autorización antes de respuesta; no garantía futura o reintento automático.
17. Conservación sólo exigible y sin registro universal; sus límites no cambian la validez material conocida.
18. No se crean acreditaciones, autorizaciones oficiales, reservas, asignaciones, participaciones o realizaciones ni se alteran fuentes.
19. Respuesta acotada a lugar/función/actividad/uso/ámbito/tiempo; emisión no acredita recepción o utilización efectiva.
20. Histórico funcional independiente de Auditoria; consulta de ésta sólo Administrador del Sistema.

Escenarios: Centro suficiente sin crear LugarPractica; lugar previsto distinto del oficial; convocatoria con varios lugares sin intercambiabilidad universal; mismo espacio con funciones diferentes; capacidad o autorización decisiva según fuente; resultado de disponibilidad ausente o fuera de tiempo; vía admitida completa con otra limitada; condición común necesaria incumplida; contradicción sin resolver; cero condiciones, acceso parcial y conservación limitada. No se fabrica aptitud o invalidez por ninguno de los supuestos de desconocimiento.

**Fuentes y alcance:** RF-CEN-005 y RN-CEN-005 directos; RN-CEN-004/006 y DOM-003 §§7.8/9.11–9.13 para funciones, Centro suficiente, lugar previsto/asignado/efectivo y fuente oficial de convocatoria. RN-PRA-005 y RN-EVA-007 releídos como condiciones según sujeto/contexto y momento exigible, no catálogo universal. CU-014/PRC-004 conserva realización, CU-016/PRC-006 participación, CU-011/PRC-011 asignación y CU-013/PRC-013 acreditación nueva; CU-062/063 mantiene convocatoria oficial. CU-091/092 conserva comprobaciones especializadas: utilizar resultado existente pertinente o conservar límite no ejecuta automáticamente esos objetivos. RN-SEG-001 y RN-AUD-001/002/003 preservan acceso, fundamento e histórico sin consulta de Auditoria por Gestor. Precedentes DA-010/013/015/063/064 y DS-010 §5.4 e históricos H2-REC-008/009 contrastados en §26.389/390, sin nueva revisión material integral o importación de estructuras antiguas. Normas: CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4 y NOM-002/004, especialmente NOM-004 §§10.3–10.4. Sin nuevas RF/RN/PRC, autorizaciones, aforos, equivalencias o reglas externas inventadas; no se certifica legislación externa ni validez real de un lugar concreto.

**Revisión global ARQ-000 §21.18 — 17 aspectos:**

| Aspecto | Dictamen y evidencia |
| --- | --- |
| Propósito | Conforme: Validar un lugar para un uso concreto sin asignar, designar oficialmente o registrar utilización. |
| Alcance | Conforme: LugarPractica o LugarExamen, identidad/función, actividad/uso, Empresa/ámbito y tiempo interpretables; un solo objetivo. |
| Estructura | Conforme: Cabeceras estándar, índices y fuentes/guías separadas; secciones responsables claras. |
| Coherencia interna | Conforme: Diez pasos, seis alternativas y cinco excepciones corresponden a DA y resultados; síntesis de tres ramas excluyentes. |
| Coherencia con otros documentos | Conforme: Centro suficiente, fuente oficial de convocatoria y funciones distintas preservadas; alta, asignación y acreditación independientes. |
| Referencias | Conforme: Fuentes responsables y precedentes identificados; históricos sólo apoyo, futura vista CU no declarada materializada. |
| Enlaces y rutas relativas | Conforme: Anclas y enlaces locales de los cuatro documentos comprobados; carpetas CU-08 y DA03 existentes. Sin certificación universal de enlaces históricos/externos. |
| Dependencias | Conforme: Sin validez positiva, acreditación completa, reserva o asignación previas impuestas; carencias esenciales producen impedimento, otras límites. |
| Terminología | Conforme: Lugar funcional, Centro, validez, uso y fuente oficial conservan significado; sin clase Lugar/Validez o atributo apto universal. |
| Pendientes | Conforme: Sin esenciales conocidos del alcance; vista CU futura y primera consolidación mantienen tratamiento independiente. |
| Ejemplos y escenarios | Conforme: Centro suficiente, lugar oficial distinto, varios lugares admitidos, falta de capacidad decisiva, resultados especializados limitados y vacío/contradicción revisados. |
| Estado | Conforme: CU/DA y guía DA 0.1 En revisión; guía CU 0.1 En elaboración con revisión documental completada y futura materialización pendiente. |
| Versión | Conforme: 0.1 anterior a primera 1.0; sin Consolidado anticipado. |
| Fecha de revisión | Conforme: 2026-10-26; creación preservada. |
| Trazabilidad relevante | Conforme: Selección §26.389, desarrollo §26.390, cierre material §26.391 y revisión §26.392 relacionados. |
| Normas aplicables | Conforme: 48 criterios CU, 43 DA, 20 comprobaciones funcionales y evaluación DS revisados por aplicabilidad. |
| Estructura activa del repositorio | Conforme: Fuentes por tipo/grupo, guías por tipo e índices coordinados; sin nuevas clases, tablas o implementación. |


**Revisión formal y global 2026-10-26 (§26.392):** CU-095: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-094: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos del alcance.

CU-095, DA-094 y guía DA pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Contraste material DA cerrado (§26.391); sin cambios de nombres, Documentation canónica, tipos, guardas o conexiones y sin nueva exportación requerida. Se mantiene evaluación sin DS adicional justificado; todavía no se declara Consolidado.

**Primera consolidación 2026-10-26 (§26.393):** CU-095, DA-094 y guía DA alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.392), contraste material cerrado (§26.391) y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos en el alcance consolidado.

Validación acotada a LugarPractica o LugarExamen, función, actividad/uso, Empresa/ámbito y tiempo interpretables. Centro suficiente no exige crear LugarPractica, y previsión de Acta/Plantilla no prevalece sobre fuente oficial de convocatoria. Condiciones y momentos proceden de fuentes responsables; aplicabilidad antes de hechos protegidos, fundamento por condición antes de repetir y valoración conjunta fuera del bucle. Validez requiere cobertura suficiente y conjunto necesario o vía íntegra admitida con condiciones comunes; falta de validez exige condición decisiva conforme a sus fuentes. Falta de datos, expediente vacío, contradicción no resuelta o resultados especializados pendientes conservan límites, sin fabricar validez o invalidez.

DA conserva **36 nodos, dos particiones, 45 flujos, ocho decisiones, cinco Merge y 18 guardas**. Documentación completa, incluida Fin, comprobada en fav(3).xmi. N12 y N22 mantienen tres alternativas; otras seis decisiones sí/no. Cinco Merge de alternativas sin concurrencia y tres comunicaciones terminales a Fin. Sin cambios adicionales de nombres, tipos, Documentation, guardas o conexiones; no nueva exportación requerida.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. Se mantiene evaluación sin DS adicional justificado, sin número reservado. Esta consolidación no asigna el lugar, lo designa oficialmente, acredita evidencia nueva o registra utilización efectiva, ni cierra la gestión integral de lugares o actividades.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RF-CEN-005/RN-CEN-005 directos, RN-CEN-004/006 y DOM-003 §§7.8/9.11–9.13 conservan funciones y ubicación; RN-PRA-005/RN-EVA-007 condicionan práctica/convocatoria y momentos realmente exigibles. CU-011/PRC-011, CU-014/PRC-004, CU-016/PRC-006, CU-013/PRC-013 y CU-062/063 conservan asignación, realización, participación, acreditación nueva y convocatoria oficial. Disponibilidad CU-091 o compatibilidad CU-092 no se ejecutan automáticamente: resultado existente pertinente y vigente o límite explícito. Precedentes DA-010/013/015/063/064, DS-010 §5.4 e históricos H2-REC-008/009 de §26.389/390 mantienen contraste acotado, sin importar estructura anterior o nueva revisión material integral.

Revisados escenarios de Centro suficiente sin lugar específico, funciones coincidentes físicamente, lugar previsto distinto del oficial, convocatoria con varios lugares sin intercambiabilidad universal, condición necesaria incumplida, alternativa completa con otra limitada, capacidad o autorización decisiva según fuente, resultado especializado ausente o fuera de tiempo, identidad/tiempo esenciales no interpretables, acceso parcial, cobertura desconocida, cero condiciones, contradicción y conservación parcial/fallida/indeterminada. Revalidación antes de responder; conservación sólo exigible y diferenciada del resultado material. Sin aforos, autorizaciones, equivalencias, requisitos universales o normas externas inventados. Emisión distinta de recepción y uso efectivo; histórico funcional independiente de Auditoria, consultable ésta sólo por Administrador del Sistema. Primera 1.0 conforme a NOM-001 §14.4; guías conforme a NOM-004 §§10.3–10.4. Modelo material sin cambios.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
