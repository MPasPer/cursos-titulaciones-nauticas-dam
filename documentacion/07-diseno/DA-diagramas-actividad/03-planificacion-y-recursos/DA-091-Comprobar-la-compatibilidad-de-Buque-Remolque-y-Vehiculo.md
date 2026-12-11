# DA-091 — Comprobar la compatibilidad de Buque, Remolque y Vehiculo

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-091 — Comprobar la compatibilidad de Buque, Remolque y Vehiculo.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-091 — Comprobar la compatibilidad de Buque, Remolque y Vehiculo |
| **Identificador** | DA-091 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-25 |
| **Última revisión** | 2026-10-26 |
| **Descripción** | Representa la comprobación autorizada de compatibilidad mediante delimitación del alcance, evaluación diferenciada de Buque–Remolque, Remolque–Vehiculo y condiciones del conjunto, síntesis fundada de compatibilidad, incompatibilidad o límites y comunicación permitida, sin modificar recursos, relaciones o Desplazamientos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · CU-011/012/088/089/090/091 · PRC-011/012 · DS-010/011 · DA-011/090 · CU-092 · DA-091 |
| **Dependencias** | RF-REC-005 · RN-REC-008 · RN-REC-002/003/009 · RF-REC-001/002/006 · RN-SEG-001 · RN-AUD-001/002/003 · fuentes de condiciones y vigencias aplicables |
| **Palabras clave** | Buque, Remolque, Vehiculo, compatibilidad, combinación, aplicabilidad, fundamento, límites |

---

## Índice

- [1. Alcance, particiones y precedentes](#1-alcance-particiones-y-precedentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Resultados y criterios de correspondencia](#3-resultados-y-criterios-de-correspondencia)
- [4. Guía de construcción y contraste](#4-guía-de-construcción-y-contraste)
- [5. Estado y revisión](#5-estado-y-revisión)
- [6. Revisión formal y global](#6-revisión-formal-y-global)

---

## 1. Alcance, particiones y precedentes

Nivel funcional o conceptual. Fuente principal: [CU-092](../../../05-casos-uso/CU-08-recursos-logistica/CU-092-Comprobar-la-compatibilidad-de-Buque-Remolque-y-Vehiculo.md), especialmente §§3/7–10/18–19. RF-REC-005 y RN-REC-008 nucleares; DOM-003 §9.9 y PRC-012 §2.11 / §§7.16–7.19 contextuales. Gestor con facultad específica; ningún Actor nuevo por los recursos evaluados.

Una combinación identificada y un propósito de transporte suficientemente precisado. El alcance ordinario comprende Buque–Remolque, Remolque–Vehiculo y las condiciones del conjunto que realmente correspondan. La referencia temporal se precisa cuando condiciona la vigencia de información o reglas; no se exige un Desplazamiento existente ni un intervalo artificial para cualquier comprobación.

Puede delimitarse expresamente una sola pareja como comprobación parcial del mismo objetivo. Sólo se exigirán las identidades pertinentes a ese alcance. Los bloques ajenos al alcance se identifican como no evaluados y no recuperan información protegida. Una conclusión favorable sobre la pareja no certifica el conjunto de tres elementos; se comunica siempre el alcance comprobado. No se amplía silenciosamente el objetivo por disponer de datos de otra pareja.

Buque–Remolque y Remolque–Vehiculo son compatibilidades independientes. Ninguna permite inferir la otra y no se crea una relación directa Buque–Vehiculo. Dos parejas favorables no permiten omitir las condiciones conjuntas que procedan. Las relaciones N:M siguen simples por defecto; no se introduce identidad, clase, tabla o registro universal de combinación.

Se determina aplicabilidad antes de recuperar información protegida. Dimensiones, pesos, capacidades, características técnicas, autorizaciones, Documento, mantenimiento y demás condiciones se consideran sólo cuando fuentes responsables y contexto lo requieran. No son un conjunto cerrado de atributos ni se inventan valores, fórmulas, tolerancias, unidades, límites legales o reglas de homologación. No se declara verificada normativa técnica externa mediante este documento.

Cada bloque distingue condiciones aplicables, no aplicables, fuera del alcance e indeterminadas; hechos conocidos, vigencia, contradicciones, cobertura y límites de acceso o recuperación. No aplicable no significa evidencia favorable, y desconocimiento de aplicabilidad no significa que no existan condiciones. La evaluación y su fundamento pueden expresar compatibilidad, incompatibilidad o límites, sin requerir un nodo de decisión por cada atributo o condición interna.

La síntesis sólo afirma compatibilidad si todas las condiciones necesarias del alcance solicitado están suficientemente sustentadas y son coherentes. Una causa suficiente permite afirmar incompatibilidad para ese alcance aunque otras condiciones sigan limitadas; esos límites permanecen visibles. Sin causa negativa suficiente ni cobertura positiva suficiente, el resultado es limitado o indeterminado. Falta de datos, cero condiciones conocidas, relación histórica, disponibilidad individual o uso pasado no prueban compatibilidad actual.

Fuera: búsqueda u optimización de combinaciones, edición de características o relaciones, alta de recursos, habilitación personal, validación integral de legalidad del transporte, disponibilidad, reserva, asignación, mantenimiento realizado, planificación, modificación documental o gestión del Desplazamiento. La comprobación no acredita utilización efectiva ni garantía futura; la actuación de origen revalida sus condiciones vigentes.

| Precedente | Aportación pertinente | Aplicación en esta unidad |
| --- | --- | --- |
| DS-010 §§2.1–2.5 | Condiciones, disponibilidad, compatibilidad, selección y asignación diferenciadas | Comprobar una combinación sin seleccionar candidatos ni establecer asignaciones |
| DA-011 §9.2–9.3 | Combinación prevista antes de comprobar compatibilidades; información pendiente distinta de imposibilidad | Identificar el alcance y conservar límites sin tratarlos como incompatibilidad automática |
| DS-011 §§1–5 | Condiciones de recursos distintas de coordinación, condiciones del traslado e histórico | No importar participantes o gestionar el Desplazamiento completo |
| DA-090 / DS-020 | Fundamento, cobertura y límites diferenciados de disponibilidad | Reutilizar el criterio de suficiencia sin copiar bucle por aspectos, participantes o mensajes |

Contraste documental de la selección §26.371, complementado por fuentes vigentes al desarrollar; no nueva inspección material de todos esos modelos. Inventario-Fuentes-Historicas, D6-UML-004, confirma las dos relaciones simples por defecto; los antecedentes no imponen atributos, fórmulas o niveles Tipo.

**Documentation exacta del diagrama:**

> Representa la comprobación autorizada de compatibilidad mediante delimitación del alcance, evaluación diferenciada de Buque–Remolque, Remolque–Vehiculo y condiciones del conjunto, síntesis fundada de compatibilidad, incompatibilidad o límites y comunicación permitida, sin modificar recursos, relaciones o Desplazamientos.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita la comprobación de una combinación identificada y precisa su propósito, alcance y referencias pertinentes, sin decidir por sí solo la compatibilidad o ejecutar el transporte.

**Partición Sistema — Documentation exacta:**

> Representa autorización, delimitación y evaluación de condiciones aplicables de ambas parejas y del conjunto, preservación de fundamento y límites y comunicación de la respuesta, sin establecer compatibilidades o comprometer recursos.

## 2. Nodos y recorrido canónico

33 nodos, dos particiones, 38 flujos, seis decisiones, dos Merge y doce guardas. Números auxiliares fuera del modelo visible y de Documentation; nombres humanos como referencia operativa. Los pasos de evaluación conservan internamente límites de cada condición sin bucle de candidatos o concurrencia.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia la comprobación de compatibilidad solicitada sin crear asignación, reserva o Desplazamiento. | N02 — Solicitar comprobación de compatibilidad |
| N02 | Gestor · Action | Solicitar comprobación de compatibilidad | Solicita comprobar una combinación de transporte o una pareja expresamente delimitada, sin ejecutar una asignación o traslado. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina contexto de actuación y facultad específica sobre comprobación, elementos y referencias antes de recuperar información protegida. | N04 — ¿Está autorizada la comprobación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la comprobación solicitada? | Distingue facultad suficiente para iniciar la comprobación de denegación, sin atribuir autorización universal al Gestor o confundirla con compatibilidad técnica. | [sí] N05 — Precisar elementos, propósito y alcance; [no] N30 — Reunir impedimentos de comprobación |
| N05 | Gestor · Action | Precisar elementos, propósito y alcance | Precisa identidades pertinentes, propósito de transporte, alcance completo o parcial y referencia temporal cuando una condición depende de ella, sin imponer un Desplazamiento existente. | N06 — Resolver identidades y contexto de comprobación |
| N06 | Sistema · Action | Resolver identidades y contexto de comprobación | Resuelve correspondencia inequívoca de elementos y alcance solicitado; para una pareja sólo exige sus elementos y mantiene fuera del alcance el resto. No sustituye identidades o fabrica tiempos esenciales. | N07 — ¿Son interpretables los elementos y el alcance? |
| N07 | Sistema · Decision Node | ¿Son interpretables los elementos y el alcance? | Comprueba identidades pertinentes, propósito, alcance y referencia temporal esencial suficientes para comprobar; la insuficiencia esencial produce impedimento y no incompatibilidad técnica. | [sí] N08 — Determinar condiciones de Buque–Remolque; [no] N30 — Reunir impedimentos de comprobación |
| N08 | Sistema · Action | Determinar condiciones de Buque–Remolque | Determina condiciones y fuentes pertinentes a Buque–Remolque y su aplicabilidad antes de recuperar hechos protegidos. Si la pareja está fuera del alcance la identifica como no evaluada; preserva desconocimiento de aplicabilidad sin declararlo ausencia de condición. | N09 — Evaluar condiciones de Buque–Remolque |
| N09 | Sistema · Action | Evaluar condiciones de Buque–Remolque | Recupera sólo información autorizada de condiciones confirmadas aplicables de Buque–Remolque y evalúa hechos, vigencia y coherencia. Si está fuera del alcance no recupera sus hechos. Mantiene límites de acceso, recuperación, precisión o contradicción y no inventa dimensiones, pesos, capacidades o reglas. | N10 — Relacionar conclusión y límites de Buque–Remolque |
| N10 | Sistema · Action | Relacionar conclusión y límites de Buque–Remolque | Relaciona la conclusión de Buque–Remolque con condiciones, hechos y fundamento; distingue favorabilidad sustentada, causa de incompatibilidad, no aplicabilidad, no evaluación por alcance e incertidumbre. No infiere Remolque–Vehiculo ni exige nuevo registro. | N11 — Determinar condiciones de Remolque–Vehiculo |
| N11 | Sistema · Action | Determinar condiciones de Remolque–Vehiculo | Determina condiciones y fuentes pertinentes a Remolque–Vehiculo y su aplicabilidad antes de recuperar hechos protegidos, independientemente de Buque–Remolque. Mantiene fuera del alcance la pareja no solicitada y conserva aplicabilidad desconocida como límite. | N12 — Evaluar condiciones de Remolque–Vehiculo |
| N12 | Sistema · Action | Evaluar condiciones de Remolque–Vehiculo | Recupera sólo información autorizada de condiciones confirmadas aplicables de Remolque–Vehiculo y evalúa hechos, vigencia y coherencia. No recupera hechos fuera del alcance ni deduce compatibilidad de disponibilidad individual; conserva fallos y lagunas sin inventar capacidad de arrastre, enganche o límites técnicos. | N13 — Relacionar conclusión y límites de Remolque–Vehiculo |
| N13 | Sistema · Action | Relacionar conclusión y límites de Remolque–Vehiculo | Relaciona conclusión, condiciones, hechos, fundamento y límites de Remolque–Vehiculo, independientemente de la otra pareja, sin crear relación Buque–Vehiculo o confundir posibilidad con uso efectivo. | N14 — Determinar condiciones del conjunto y cobertura |
| N14 | Sistema · Action | Determinar condiciones del conjunto y cobertura | Determina condiciones conjuntas y cobertura necesarias para el propósito y alcance solicitados, con aplicabilidad previa a hechos. No inventa condiciones comunes universales ni concluye compatibilidad del conjunto por dos parejas favorables; en alcance parcial sólo considera condiciones pertinentes a éste. | N15 — Evaluar condiciones aplicables del conjunto |
| N15 | Sistema · Action | Evaluar condiciones aplicables del conjunto | Recupera sólo hechos autorizados de condiciones conjuntas confirmadas aplicables y evalúa coherencia, vigencia y límites del alcance. No duplica restricciones ya valoradas, no exige una condición conjunta inexistente ni transforma aplicabilidad o cobertura desconocidas en conjunto vacío favorable. | N16 — Relacionar fundamento del conjunto y cobertura |
| N16 | Sistema · Action | Relacionar fundamento del conjunto y cobertura | Relaciona evaluación conjunta y cobertura con fuentes, referencia temporal pertinente y límites; conserva ausencia sustentada de condiciones conjuntas adicionales distinta de ausencia de información. No crea identidad o registro universal de combinación. | N17 — Sintetizar compatibilidades y límites del alcance |
| N17 | Sistema · Action | Sintetizar compatibilidades y límites del alcance | Integra ambas parejas y condiciones conjuntas sólo en el alcance solicitado, preservando independencia, cobertura, vigencia y lagunas; un bloque fuera del alcance no aporta evidencia favorable o negativa y no permite extender la conclusión al conjunto. | N18 — ¿Existe causa suficiente de incompatibilidad? |
| N18 | Sistema · Decision Node | ¿Existe causa suficiente de incompatibilidad? | Comprueba una causa autorizada suficiente que impida compatibilidad del alcance solicitado, aunque otros datos sigan limitados; falta de información por sí sola no es incompatibilidad. | [sí] N19 — Determinar incompatibilidad fundamentada; [no] N20 — ¿Está sustentada la compatibilidad del alcance? |
| N19 | Sistema · Action | Determinar incompatibilidad fundamentada | Determina incompatibilidad para elementos, propósito y alcance comprobados con causa suficiente y fundamento permitido; conserva otras lagunas sin afirmar conocimiento exhaustivo o inutilidad universal de los recursos. | N23 — Reunir conclusión de compatibilidad y límites |
| N20 | Sistema · Decision Node | ¿Está sustentada la compatibilidad del alcance? | Comprueba cobertura suficiente y coherente de todas las condiciones necesarias del alcance solicitado. Para conjunto completo no bastan dos parejas favorables con condiciones conjuntas desconocidas; para pareja no se exige el resto ni se extiende la conclusión. | [sí] N21 — Determinar compatibilidad del alcance comprobado; [no] N22 — Delimitar conclusión limitada o indeterminada |
| N21 | Sistema · Action | Determinar compatibilidad del alcance comprobado | Determina compatibilidad fundada sólo para elementos, propósito, condiciones y referencia temporal pertinentes al alcance comprobado. Una pareja favorable no acredita el conjunto ni disponibilidad, asignación, habilitación personal o transporte efectivo. | N23 — Reunir conclusión de compatibilidad y límites |
| N22 | Sistema · Action | Delimitar conclusión limitada o indeterminada | Delimita lo conocido y lo no determinable cuando no existe causa negativa suficiente y tampoco puede sostenerse compatibilidad positiva; no convierte ausencia de conflicto, relación histórica o datos desconocidos en compatibilidad. | N23 — Reunir conclusión de compatibilidad y límites |
| N23 | Sistema · Merge Node | Reunir conclusión de compatibilidad y límites | Reúne alternativamente incompatibilidad, compatibilidad o conclusión limitada con fundamento y alcance propios antes de revalidar la respuesta; no sincroniza evaluaciones concurrentes. | N24 — Revalidar contexto y autorización de respuesta |
| N24 | Sistema · Action | Revalidar contexto y autorización de respuesta | Revalida identidades, propósito, alcance, vigencia del fundamento y autorización de información comunicable. Un cambio esencial impide presentar como actual la conclusión; no garantiza condiciones futuras ni repite automáticamente la comprobación. | N25 — ¿Puede comunicarse una respuesta vigente y autorizada? |
| N25 | Sistema · Decision Node | ¿Puede comunicarse una respuesta vigente y autorizada? | Distingue respuesta todavía fundada y permitida de impedimento por cambio esencial o autorización insuficiente, sin convertir este impedimento en incompatibilidad técnica. | [sí] N26 — Conservar fundamento y trazabilidad exigibles; [no] N30 — Reunir impedimentos de comprobación |
| N26 | Sistema · Action | Conservar fundamento y trazabilidad exigibles | Atiende conservación realmente exigible de alcance, fundamento, límites, referencia temporal pertinente y actor u origen. Puede satisfacerse sin nuevo registro y no impone copia íntegra, instantánea o Auditoria por consulta. | N27 — ¿Está satisfecha la conservación exigible? |
| N27 | Sistema · Decision Node | ¿Está satisfecha la conservación exigible? | Comprueba conservación aplicable y distingue satisfacción de parcialidad, fallo o indeterminación; sus límites no cambian la compatibilidad material determinada. | [sí] N28 — Comunicar conclusión, fundamento y alcance; [no] N29 — Comunicar conclusión y límites de conservación |
| N28 | Sistema · Action | Comunicar conclusión, fundamento y alcance | Comunica conclusión de compatibilidad, incompatibilidad o información limitada con fundamento, alcance completo o parcial y límites permitidos; no acredita recepción, garantiza futuro o realiza transporte. | N33 — Fin |
| N29 | Sistema · Action | Comunicar conclusión y límites de conservación | Comunica resultado material conocido y límites de conservación exigible no satisfecha o indeterminada, sin afirmar finalización íntegra ni recalcularlo como incompatibilidad técnica. | N33 — Fin |
| N30 | Sistema · Merge Node | Reunir impedimentos de comprobación | Reúne falta de autorización inicial, identidades o alcance esenciales no interpretables y respuesta sin vigencia o autorización suficientes; no sincroniza ni concluye incompatibilidad material. | N31 — Conservar motivo permitido del impedimento |
| N31 | Sistema · Action | Conservar motivo permitido del impedimento | Atiende motivo y trazabilidad exigibles y permitidos del impedimento; mantiene límites conocidos y no revela datos protegidos ni impone registro de Auditoria universal. | N32 — Comunicar comprobación impedida |
| N32 | Sistema · Action | Comunicar comprobación impedida | Comunica impedimento y límites permitidos sin sustituir elementos, inventar valores o presentar incompatibilidad del conjunto no evaluado; los límites de conservación conocidos se incluyen sin afirmar cierre íntegro. | N33 — Fin |
| N33 | Sistema · Activity Final Node | Fin | Finaliza con conclusión de compatibilidad, incompatibilidad, información limitada, límites de conservación o impedimento comunicados para el alcance permitido, sin modificar recursos, relaciones o compromisos ni acreditar transporte efectivo. | Sin salida |


| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar comprobación de compatibilidad | Sin guarda |
| N02 — Solicitar comprobación de compatibilidad | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Está autorizada la comprobación solicitada? | Sin guarda |
| N04 — ¿Está autorizada la comprobación solicitada? | N05 — Precisar elementos, propósito y alcance | sí |
| N04 — ¿Está autorizada la comprobación solicitada? | N30 — Reunir impedimentos de comprobación | no |
| N05 — Precisar elementos, propósito y alcance | N06 — Resolver identidades y contexto de comprobación | Sin guarda |
| N06 — Resolver identidades y contexto de comprobación | N07 — ¿Son interpretables los elementos y el alcance? | Sin guarda |
| N07 — ¿Son interpretables los elementos y el alcance? | N08 — Determinar condiciones de Buque–Remolque | sí |
| N07 — ¿Son interpretables los elementos y el alcance? | N30 — Reunir impedimentos de comprobación | no |
| N08 — Determinar condiciones de Buque–Remolque | N09 — Evaluar condiciones de Buque–Remolque | Sin guarda |
| N09 — Evaluar condiciones de Buque–Remolque | N10 — Relacionar conclusión y límites de Buque–Remolque | Sin guarda |
| N10 — Relacionar conclusión y límites de Buque–Remolque | N11 — Determinar condiciones de Remolque–Vehiculo | Sin guarda |
| N11 — Determinar condiciones de Remolque–Vehiculo | N12 — Evaluar condiciones de Remolque–Vehiculo | Sin guarda |
| N12 — Evaluar condiciones de Remolque–Vehiculo | N13 — Relacionar conclusión y límites de Remolque–Vehiculo | Sin guarda |
| N13 — Relacionar conclusión y límites de Remolque–Vehiculo | N14 — Determinar condiciones del conjunto y cobertura | Sin guarda |
| N14 — Determinar condiciones del conjunto y cobertura | N15 — Evaluar condiciones aplicables del conjunto | Sin guarda |
| N15 — Evaluar condiciones aplicables del conjunto | N16 — Relacionar fundamento del conjunto y cobertura | Sin guarda |
| N16 — Relacionar fundamento del conjunto y cobertura | N17 — Sintetizar compatibilidades y límites del alcance | Sin guarda |
| N17 — Sintetizar compatibilidades y límites del alcance | N18 — ¿Existe causa suficiente de incompatibilidad? | Sin guarda |
| N18 — ¿Existe causa suficiente de incompatibilidad? | N19 — Determinar incompatibilidad fundamentada | sí |
| N18 — ¿Existe causa suficiente de incompatibilidad? | N20 — ¿Está sustentada la compatibilidad del alcance? | no |
| N19 — Determinar incompatibilidad fundamentada | N23 — Reunir conclusión de compatibilidad y límites | Sin guarda |
| N20 — ¿Está sustentada la compatibilidad del alcance? | N21 — Determinar compatibilidad del alcance comprobado | sí |
| N20 — ¿Está sustentada la compatibilidad del alcance? | N22 — Delimitar conclusión limitada o indeterminada | no |
| N21 — Determinar compatibilidad del alcance comprobado | N23 — Reunir conclusión de compatibilidad y límites | Sin guarda |
| N22 — Delimitar conclusión limitada o indeterminada | N23 — Reunir conclusión de compatibilidad y límites | Sin guarda |
| N23 — Reunir conclusión de compatibilidad y límites | N24 — Revalidar contexto y autorización de respuesta | Sin guarda |
| N24 — Revalidar contexto y autorización de respuesta | N25 — ¿Puede comunicarse una respuesta vigente y autorizada? | Sin guarda |
| N25 — ¿Puede comunicarse una respuesta vigente y autorizada? | N26 — Conservar fundamento y trazabilidad exigibles | sí |
| N25 — ¿Puede comunicarse una respuesta vigente y autorizada? | N30 — Reunir impedimentos de comprobación | no |
| N26 — Conservar fundamento y trazabilidad exigibles | N27 — ¿Está satisfecha la conservación exigible? | Sin guarda |
| N27 — ¿Está satisfecha la conservación exigible? | N28 — Comunicar conclusión, fundamento y alcance | sí |
| N27 — ¿Está satisfecha la conservación exigible? | N29 — Comunicar conclusión y límites de conservación | no |
| N28 — Comunicar conclusión, fundamento y alcance | N33 — Fin | Sin guarda |
| N29 — Comunicar conclusión y límites de conservación | N33 — Fin | Sin guarda |
| N30 — Reunir impedimentos de comprobación | N31 — Conservar motivo permitido del impedimento | Sin guarda |
| N31 — Conservar motivo permitido del impedimento | N32 — Comunicar comprobación impedida | Sin guarda |
| N32 — Comunicar comprobación impedida | N33 — Fin | Sin guarda |

## 3. Resultados y criterios de correspondencia

Compatibilidad sustentada del alcance completo o parcial; incompatibilidad con causa suficiente; conclusión limitada/indeterminada; impedimento diferenciado y límites transversales de conservación. CU-092 §§8–10/19 conserva escenarios. Bloques 08–16 no modifican datos fuente y no abandonan otras comprobaciones interpretables por una laguna; síntesis 17–23 distingue causa negativa suficiente de cobertura positiva suficiente. Alcance parcial nunca se convierte en compatibilidad del conjunto.

Comprobar 33 nodos, dos particiones, 38 flujos, seis decisiones, dos Merge y doce guardas. Cada Action tiene una entrada y una salida. Las seis decisiones tienen una entrada y dos salidas excluyentes sí/no. N23 reúne tres conclusiones alternativas; N30 reúne tres impedimentos alternativos. Las tres comunicaciones terminales llegan al mismo Fin. Sin Fork/Join, bucle, reintento automático o confirmación de modificación. Todos los nodos son alcanzables y tienen recorrido hasta Fin.

**DA justificado:** hace explícitos los dos contrastes independientes y la evaluación del conjunto antes de sintetizar, además de distinguir impedimento, conclusión limitada y límites de conservación. Se utiliza secuencia de tres bloques; no repetición de candidatos, bucle de aspectos de DA-090, concurrencia o confirmación de una modificación.

**DS no justificado en el alcance actual, conforme a DS-000 §§5/6.1:** las fuentes confirman condiciones y un orden de evaluación, pero esta unidad no concreta una colaboración adicional entre responsabilidades que aporte información suficiente más allá del CU/DA. Separar las dos parejas como lifelines por sus entidades o repetir cada Action como mensaje no añade esa colaboración. DS-010 y DS-011 ya sitúan estas comprobaciones dentro de asignación y traslado; DS-020 justifica su colaboración propia de disponibilidad y no obliga a reproducirla aquí. Si posteriormente se concreta una colaboración relevante, se reevaluará con sus fuentes, sin reservar ahora otro identificador.

**Vista CU:** reutilización futura en una vista temática útil; no UCD individual obligatorio, ni include/extend por compartir condiciones o preceder una asignación.

## 4. Guía de construcción y contraste

Guía DA-091 (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-091-Implementacion-Visual-Paradigm.md`). Documentation exacta adyacente, creación secuencial y flujos sólo con extremos existentes.

| Documento | Ruta relativa al repositorio |
| --- | --- |
| Fuente CU | `documentacion/05-casos-uso/CU-08-recursos-logistica/CU-092-Comprobar-la-compatibilidad-de-Buque-Remolque-y-Vehiculo.md` |
| Fuente DA | `documentacion/07-diseno/DA-diagramas-actividad/03-planificacion-y-recursos/DA-091-Comprobar-la-compatibilidad-de-Buque-Remolque-y-Vehiculo.md` |
| Guía CU | `documentacion/implementacion/visual-paradigm/diagramas-casos-uso/CU-092-Implementacion-Visual-Paradigm.md` |
| Guía DA | `documentacion/implementacion/visual-paradigm/diagramas-actividad/DA-091-Implementacion-Visual-Paradigm.md` |


Contraste visual: legibilidad, sentido de las dos parejas y conjunto, salidas y finales, cruces sin uniones ficticias. XMI: nombres, tipos, particiones, Documentation de diagrama/particiones/33 nodos, doce guardas y 38 flujos con sus extremos. Documentation de Fin se comprueba en XMI sin exigir verla en imagen. No exigir otra exportación de modelos anteriores sin cambio material.

## 5. Estado y revisión

**Contraste material cerrado 2026-10-26 (§26.373):** inspeccionados visualmente **DA-091 — Comprobar la compatibilidad de Buque, Remolque y Vehiculo.jpg** y estructuralmente **fav(20261026-102620).xmi** de esta aportación. Confirmados **33 nodos, dos particiones, 38 flujos, seis decisiones, dos Merge y doce guardas**. Nombres, tipos y marcadores, Documentation del diagrama, ambas particiones y todos los nodos —incluido Fin—, guardas y extremos semánticos/gráficos conformes, con la armonización de pertenencia de Inicio indicada a continuación.

**Única diferencia detectada y resuelta documentalmente:** N01 — Inicio pertenece a **Gestor** tanto en imagen como en XMI; la tabla de DA-091 y el paso 01 de su guía indicaban Sistema. Se adopta **Gestor** en ambas fuentes documentales por coherencia con la solicitud externa que inicia este recorrido, sin alterar el significado del nodo, su Documentation, tipo o flujo hacia Solicitar comprobación de compatibilidad. DA-000 §§8/11 permite interpretar inicio y particiones en su contexto sin exigir Sistema para todo Initial Node. No se modifica el archivo aportado ni se solicita mover el nodo o repetir la exportación. El resto de pertenencias coincide con la fuente. Esta armonización no establece una regla para cambiar Inicio en otros diagramas.

La revisión visual permite seguir autorización y precisión del alcance, los tres bloques secuenciales Buque–Remolque, Remolque–Vehiculo y condiciones del conjunto, y la síntesis posterior. La rama sí de causa suficiente llega a incompatibilidad; sólo no continúa a la comprobación de compatibilidad positiva. Compatibilidad, incompatibilidad y resultado limitado convergen en el Merge de conclusión antes de revalidar. Los tres impedimentos convergen en su Merge propio; las tres comunicaciones terminales llegan al mismo Fin. Guardas legibles, nombres completos y cruce inicial con puente diferenciado de una conexión. Actions con una entrada y una salida, decisiones binarias y Merge con grados conformes; todos los nodos alcanzables y con recorrido hasta Fin. Sin Fork/Join, bucle, reintento o confirmación de cambio introducidos.

Comprobación parcial conserva su alcance en la Documentation: bloques ajenos identificados como no evaluados, sin recuperar hechos protegidos; conclusión favorable de pareja no acredita el conjunto. Aplicabilidad precede a hechos y fundamento de cada bloque precede al siguiente. Dos parejas favorables no sustituyen condiciones conjuntas; causa negativa suficiente y desconocimiento siguen diferenciados. La pertenencia inicial corregida no afecta estos recorridos. Fin tiene Documentation exacta comprobada en XMI; no se exige mostrarla en la imagen.

CU-092, DA-091 y ambas guías mantienen **0.1 — En elaboración**. Sin diferencias materiales pendientes en Visual Paradigm tras la armonización documental. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18, con fase En revisión guardada antes de primera consolidación. No se declara todavía revisión formal/global completa ni Consolidado. Sin DS adicional justificado en este alcance; futura materialización y contraste de vista CU independientes.

Evidencia: imagen libfile_7c626e0cc18c8191b53459fa0463134f; XMI libfile_da7b699f4a488191925b5752bc6cce93, SHA-256 cb3c63a2629de5c368dd86b183934fb6cbccddb517f302983a3da1e38301942a. El nombre fav(20261026-102620).xmi identifica esta aportación concreta. Archivos aportados sin modificar.

**1.0 — Consolidado.** Primera consolidación de CU-092/DA-091 y guía DA (§26.375), tras fase 0.1 En revisión guardada (§26.374), contraste material cerrado (§26.373) y comprobación global final. Sin pendientes esenciales conocidos en el alcance consolidado. Futura vista CU independiente; sin DS adicional justificado.

Activity material contrastada en §26.373, revisión formal/global completada en §26.374 y primera consolidación realizada en §26.375. No clases, métodos, atributos, tablas o implementación; DC-031 pausado.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | Fuente CU-092 y RF-REC-005/RN-REC-008 identificadas; DOM-003 §9.9 y PRC-012 contextuales. Precedentes antiguos de selección §26.371 conservan carácter de apoyo; nivel funcional/conceptual explícito. |
| 7–10 | Conforme | 33 nodos con significado y granularidad de bloques; Documentation junto a cada elemento en guía y canónica en fuente. Determinación, evaluación y fundamento diferenciados por pareja y conjunto. |
| 11–16 | Conforme | Seis decisiones binarias con doce guardas sí/no, dos Merge de alternativas. Causa negativa suficiente antes de prueba positiva; conclusión limitada diferenciada y guardas humanas, sin referencias auxiliares en Name/Documentation. |
| 17 | No aplicable | Sin concurrencia funcional confirmada o Fork/Join requerido. |
| 18–24 | Conforme | Dos particiones Gestor/Sistema; Inicio en Gestor armonizado con solicitud externa en §26.373. Convergencias alternativas distintas de sincronización; impedimentos de autorización/contexto y excepciones E1–E5 sin clases o participantes técnicos. |
| 25 | No aplicable | Consulta sin cancelación voluntaria funcional específica definida. No se inventa confirmación o cancelación de cambio. |
| 26 | No aplicable | Sin interrupción UML específica requerida. Impedimento o límite de consulta no equivale a interrupción de una modificación en curso. |
| 27–31 | Conforme | N18 distingue causa suficiente; N20 cobertura positiva del alcance. N26/N27/N29 separan conservación de compatibilidad material. No se modifican recursos, relaciones o compromisos ni se anticipa implementación. |
| 32–34 | Conforme | Trazabilidad a CU/RF/RN/DOM y procesos, sin DS obligatorio. Guía de 33 pasos, 38 flujos sólo con extremos creados, cuatro comprobaciones progresivas y Documentation adyacente. |
| 35 | Conforme | Imagen revisada §26.373: dos parejas y conjunto secuenciales, síntesis, tres conclusiones, revalidación, impedimentos laterales y tres comunicaciones hacia Fin. Nombres completos, guardas legibles y cruce con puente diferenciado de conexión. |
| 36 | No aplicable | Sin notas UML utilizadas para completar o sustituir comportamiento. |
| 37–40 | Conforme | fav(20261026-102620).xmi y revisión visual complementarios: nombres/tipos/marcadores, pertenencias, Documentation del diagrama, dos particiones y 33 nodos, incluido Fin; 38 flujos y doce guardas. Cierre §26.373 tras armonizar Inicio en documentación. |
| 41–43 | Conforme | DA explicita independencia de parejas, evaluación conjunta, suficiencia y límites sin bucles o concurrencia artificiales. Identificador, rutas e índice estables y estado coordinado. |

**Balance:** 39 conformes y cuatro no aplicables de 43.

**Veinte comprobaciones específicas:**

1. Conforme: Gestor con facultad específica antes de recuperar información protegida; no acceso universal por función.
2. Conforme: Identidades pertinentes, propósito y referencia temporal esencial interpretables; ambigüedad no se resuelve sustituyendo elementos.
3. Conforme: Alcance completo exige tres elementos; pareja parcial exige sólo sus elementos y no extiende conclusión al conjunto.
4. Conforme: Bloques fuera del alcance se identifican como no evaluados y no recuperan hechos protegidos.
5. Conforme: Aplicabilidad precede a hechos en cada bloque; no aplicabilidad no aporta prueba favorable.
6. Conforme: Aplicabilidad indeterminada, acceso parcial, recuperación fallida o cobertura desconocida conservan límites.
7. Conforme: Buque–Remolque y Remolque–Vehiculo se evalúan y fundamentan de forma independiente.
8. Conforme: No se crea relación directa Buque–Vehiculo, clase relacional o identidad universal de combinación.
9. Conforme: Las condiciones conjuntas pertinentes se comprueban sin requisitos adicionales universales inventados.
10. Conforme: Dos parejas favorables no prueban por sí solas compatibilidad del conjunto.
11. Conforme: Una causa negativa suficiente sostiene incompatibilidad para el alcance aunque otras circunstancias sigan limitadas.
12. Conforme: Compatibilidad positiva exige cobertura suficiente y coherente de todas las condiciones necesarias del alcance.
13. Conforme: Sin causa negativa suficiente ni cobertura positiva suficiente el resultado es limitado o indeterminado.
14. Conforme: Cero condiciones conocidas, ausencia de conflicto, uso pasado o disponibilidad individual no prueban compatibilidad.
15. Conforme: No se inventan fórmulas, tolerancias, unidades, límites legales, homologaciones o Documentos obligatorios universales.
16. Conforme: Fundamento de cada bloque relacionado antes del siguiente; síntesis posterior a ambos y al conjunto.
17. Conforme: Respuesta revalidada en contexto, vigencia y autorización, sin garantía futura o reintento automático.
18. Conforme: Conservación exigible puede satisfacerse sin nuevo registro; límites no alteran compatibilidad material.
19. Conforme: Histórico funcional independiente de Auditoria; sólo Administrador del Sistema puede consultar ésta.
20. Conforme: No se modifican recursos, relaciones, reserva, asignación, habilitación personal, mantenimiento o Desplazamiento; emisión no acredita recepción.


**Fuentes y límites del contraste:** RF-REC-005 y RN-REC-008 nucleares; RN-REC-002/003/009, RF-REC-001/002/006 y RF-REC-011 delimitan adecuación, disponibilidad, asignación y utilización. RN-SEG-001 y RN-AUD-001/002/003 conservan autorización y trazabilidad exigibles sin atribuir consulta de Auditoria al Gestor. DOM-003 §§9.7–9.9 conserva identidades y dos compatibilidades N:M independientes; Tipo mantiene su significado vigente sin nuevos catálogos o códigos. Fronteras CU-011/012/088/089/090/091 y PRC-011/012 conforme a selección §26.371 y desarrollo §26.372, en especial PRC-012 §2.11 / §§7.16–7.19. Contraste previo de DS-010 §§2.1–2.5, DA-011 §9.2–9.3 y DS-011 §§1–5, con referencia adicional DA-090/DS-020, sin nueva revisión material integral de modelos anteriores. Histórico D6-UML-004 como apoyo, no fuente de atributos o reglas técnicas recuperadas automáticamente. CU-000 §25, DA-000 §§8/11/19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4 y NOM-002/004, especialmente NOM-004 §§10.3–10.4. No se declara verificada normativa técnica externa ni legalidad integral de un transporte concreto.

**Revisión global ARQ-000 §21.18 — 17 aspectos:**

| Aspecto | Dictamen y evidencia |
| --- | --- |
| Propósito | Conforme: Comprobación fundada de una combinación identificada, sin ejecutar su utilización. |
| Alcance | Conforme: Completo o pareja parcial explícita; límites frente a disponibilidad, asignación y traslado conservados. |
| Estructura | Conforme: Cabeceras estándar, índices reales, secciones canónicas y guías separadas con metadatos de implementación. |
| Coherencia interna | Conforme: Precondiciones, flujo, seis alternativas, cinco excepciones y resultados compatibles con recorrido DA. |
| Coherencia con otros documentos | Conforme: RF/RN nucleares, dominio y fronteras de procesos/casos previos respetados. |
| Referencias | Conforme: Fuentes responsables identificadas; antecedentes acotados y futura vista CU no declarada materializada. |
| Enlaces y rutas relativas | Conforme: Enlaces y anclas de la unidad comprobados; carpetas CU-08 y DA03 existentes. Sin certificación de todos los enlaces históricos o externos. |
| Dependencias | Conforme: No compatibilidad positiva, datos completos o Desplazamiento previo exigidos como entrada; condiciones desconocidas delimitadas. |
| Terminología | Conforme: Buque, Remolque, Vehiculo, Gestor, Tipo, alcance y fundamento coherentes; sin Grupo/Subgrupo o consumidor. |
| Pendientes | Conforme: Sin esenciales conocidos en este alcance; revisión de futura vista CU y primera consolidación diferenciadas. |
| Ejemplos y escenarios | Conforme: Pareja parcial, identidad ambigua, autorización insuficiente, condición no aplicable/indeterminada, dos parejas favorables con conjunto insuficiente, causa negativa con lagunas y conservación limitada revisados. |
| Estado | Conforme: CU, DA y guía DA en 0.1 En revisión; guía CU 0.1 En elaboración con revisión documental completada. |
| Versión | Conforme: 0.1 previa a primera 1.0; no Consolidado anticipado. |
| Fecha de revisión | Conforme: 2026-10-26; fecha de creación 2026-10-25 preservada. |
| Trazabilidad relevante | Conforme: Selección §26.371, desarrollo §26.372, cierre material §26.373 y revisión actual §26.374 relacionados. |
| Normas aplicables | Conforme: Criterios CU/DA completos, evaluación DS y gobierno revisados; Documentation adyacente y guía subordinada a fuente. |
| Estructura activa del repositorio | Conforme: Fuentes en carpetas funcionales y guías por tipo; índices actualizados sin nuevos paquetes o clases UML. |


**Revisión formal y global 2026-10-26 (§26.374):** CU-092: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-091: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos en el alcance de la unidad.

CU-092, DA-091 y guía DA pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Contraste material DA cerrado §26.373, con Inicio en Gestor ya armonizado en fuente/guía. Sin cambios adicionales de nombres, Documentation, guardas o conexiones; no se requiere nueva exportación. Se mantiene evaluación sin DS adicional justificado. Todavía no se declara Consolidado.

**Primera consolidación 2026-10-26 (§26.375):** CU-092, DA-091 y guía DA alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.374), contraste material cerrado (§26.373) y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos en el alcance consolidado.

Gestor con facultad específica comprueba elementos identificados, propósito y alcance completo o parcial. Buque–Remolque y Remolque–Vehiculo se evalúan independientemente y no sustituyen las condiciones conjuntas pertinentes. Aplicabilidad antes de recuperar hechos; fundamento de cada bloque antes del siguiente. Causa negativa suficiente puede sostener incompatibilidad aunque existan otras lagunas, que permanecen visibles. Compatibilidad positiva exige cobertura suficiente y coherente de todo el alcance solicitado; una pareja favorable no acredita el conjunto. Sin causa negativa suficiente ni cobertura positiva suficiente, conclusión limitada o indeterminada.

DA conserva **33 nodos, dos particiones, 38 flujos, seis decisiones, dos Merge y doce guardas**. Inicio permanece en Gestor, conforme a la armonización documental de §26.373. Documentation completa, incluida Fin comprobada en XMI. Sin cambios adicionales de nombres, tipos, Documentation, guardas o conexiones respecto de la evidencia de cierre; no nueva exportación requerida.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. Se mantiene evaluación sin DS adicional justificado en este alcance; no número reservado. Esta consolidación no cierra la gestión integral de recursos, compatibilidades o transportes ni valida la legalidad de un transporte concreto.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RF-REC-005/RN-REC-008 permanecen compatibles con DOM-003 §§9.7–9.9 y las fronteras de CU-011/PRC-011, CU-012/PRC-012, altas CU-088/089/090 y disponibilidad CU-091. Dos relaciones N:M independientes, simples por defecto, sin relación directa Buque–Vehiculo, clase relacional o registro universal de combinación. Tipo conserva jerarquía y extensibilidad; no nuevos códigos o catálogos. Contraste previo de diagramas antiguos e histórico de §26.371 se mantiene como antecedente acotado, sin declarar revisión integral nueva.

Comprobados escenarios de alcance parcial, identidad/contexto esenciales insuficientes, autorización inicial/final, condición no aplicable o de aplicabilidad indeterminada, información incoherente o no recuperada, dos parejas favorables con conjunto insuficiente, causa negativa con otras lagunas, cobertura positiva suficiente, conclusión limitada y conservación parcial/fallida/indeterminada. La falta de información no prueba incompatibilidad ni compatibilidad; bloques fuera del alcance no recuperan hechos ni aportan evidencia favorable. No disponibilidad, asignación, habilitación personal o utilización efectiva inferidas. Sin modificación de recursos o relaciones, reserva, planificación, mantenimiento realizado o gestión del Desplazamiento. Conservación exigible distinta del resultado material y emisión distinta de recepción; Auditoria independiente y sólo consultable por Administrador del Sistema. Sin reglas numéricas, fórmulas o límites legales inventados. Primera versión 1.0 conforme a NOM-001 §14.4, sin modificación del modelo material.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
