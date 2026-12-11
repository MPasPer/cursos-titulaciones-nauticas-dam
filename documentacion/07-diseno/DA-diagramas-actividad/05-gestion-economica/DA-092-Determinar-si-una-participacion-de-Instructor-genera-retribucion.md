# DA-092 — Determinar si una participación de Instructor genera retribución

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-092 — Determinar si una participación de Instructor genera retribución.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-092 — Determinar si una participación de Instructor genera retribución |
| **Identificador** | DA-092 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-26 |
| **Última revisión** | 2026-10-26 |
| **Descripción** | Representa la determinación autorizada de procedencia retributiva mediante delimitación de participación y alcance, valoración de posibles consecuencias conforme a reglas y hechos aplicables, fundamento por consecuencia y síntesis de procedencia confirmada, ausencia fundada o límites, sin modificar participaciones o crear hechos económicos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · PRC-015 · CU-025/026/027/046/047/084 · DA-024/026/083 · CU-093 · DA-092 |
| **Dependencias** | PRC-015 §9.31 y §§1.11/5.7/8.41 · RF-ECO-010 · RN-ECO-013 · RN-INS-001 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-001/002 · RN-CFG-001/002/007 cuando proceda |
| **Palabras clave** | Instructor, participación, retribución, procedencia, condiciones, fundamento, alcance, límites |

---

## Índice

- [1. Alcance, particiones y precedentes](#1-alcance-particiones-y-precedentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Resultados y correspondencia](#3-resultados-y-correspondencia)
- [4. Construcción y contraste](#4-construcción-y-contraste)
- [5. Estado y revisión](#5-estado-y-revisión)
- [6. Revisión formal y global](#6-revisión-formal-y-global)

---

## 1. Alcance, particiones y precedentes

Desarrollo registrado en el inventario lógico, §26.377, tras selección §26.376.

Nivel funcional o conceptual. Fuente principal [CU-093](../../../05-casos-uso/CU-10-economia/CU-093-Determinar-si-una-participacion-de-Instructor-genera-retribucion.md), especialmente §§3/7–10/18–19. Fuente decisoria directa PRC-015 §9.31; RF-ECO-010/RN-ECO-013 respaldan vínculo. Gestor con facultad específica; no Actor Instructor por ser sujeto.

Una solicitud sobre una participación o trabajo inequívocamente identificado de Instructor, su Empresa/contexto, finalidad y alcance interpretables. No se deduce procedencia por la mera existencia de Instructor, por pertenecer a Empresa, por la participación general en Acta o por un Pago anterior. Puede tratar ActaInstructor, AlumnoActaInstructor, ActaPracticaInstructor u otra participación válida conforme a fuentes; no lista cerrada, Actor Instructor obligatorio o clase Retribucion creada por el nombre del objetivo.

La misma participación puede originar una o varias consecuencias retributivas según las condiciones aplicables. Se identifican sus posibles fundamentos sin tratarlos como obligaciones o registros ya existentes. Una referencia a un mismo hecho no lo multiplica y un antecedente económico no excluye automáticamente otra consecuencia legítima distinta. No se impone importe único ni unicidad por Instructor/Acta.

Se precisa qué se pregunta y en qué referencia temporal o supuesto: trabajo previsto, intervención realizada, condición cumplida o pendiente se interpretan según las reglas responsables. No se exige universalmente realización previa o Pago. Una posibilidad futura o un supuesto condicionado no se presenta como derecho actual incondicionado; su condición y alcance se conservan. La delimitación no permite suponer cumplidos los hechos pendientes.

Se identifican reglas obligatorias, condiciones económicas y fuentes pertinentes; los valores por defecto u orientativos de Configuracion se utilizan sólo dentro de sus límites y origen identificable. La configuración efectiva conserva su resolución vigente por Empresa y general; no crea una segunda entidad ni sustituye reglas obligatorias, acuerdos aplicables o valores históricos de hechos anteriores. No se inventan salarios, tarifas, mínimos, fórmulas, moneda, redondeos, contratos, aprobaciones, retenciones o reglas de nómina. No se declara verificada legislación laboral o tributaria externa ni se decide un derecho legal individual mediante este documento.

Para cada posible consecuencia se determina aplicabilidad antes de recuperar sus hechos protegidos. No aplicable, aplicabilidad desconocida, datos no recuperados, insuficiencia o contradicción mantienen significados distintos. Las condiciones se valoran conjuntamente según su fuente: una circunstancia desfavorable sólo excluye una consecuencia cuando las reglas lo establecen, y no anula automáticamente otras. No se copia una prioridad universal de exclusión de las consultas de disponibilidad o compatibilidad.

La síntesis distingue: procedencia de al menos una consecuencia suficientemente fundada, con las demás consecuencias y lagunas delimitadas; ausencia de retribución sustentada para todo el alcance; o conclusión limitada/indeterminada. La respuesta positiva no afirma que toda la retribución esté calculada o pagada. La negativa requiere cobertura suficiente de los posibles fundamentos relevantes y sus condiciones, sin causa positiva confirmada; no procede por un único dato desfavorable, cero iteraciones o falta de registros. Falta de cuantía no impide por sí sola responder sobre procedencia si la pregunta y las fuentes permiten ese alcance; cualquier importe comunicado requiere fundamento propio.

Fuera: crear o editar participación, reconocer o registrar una obligación, registrar/acreditar/aplicar Pago, generar ApunteContable/ApunteCausante, ajustar antecedentes, devolver, compensar, aprobar nómina, ejecutar transferencias, producir liquidaciones o cambiar reglas/configuración. PRC-015 §§8.42/9.32 conserva como frontera cuándo una retribución puede generar movimiento interno; esta determinación no lo ejecuta. No produce automáticamente derecho registrado, pago material o situación económica definitiva.

| Precedente revisado en selección §26.376 | Patrón pertinente | Decisión en esta unidad |
| --- | --- | --- |
| DA-024 §§1–3 / CU-025 | Controles previos y tratamiento contable condicionado al registro del Pago | Conservar autorización y límites; no copiar registro de Pago o alternativa contable |
| DA-026 §§1–3 / CU-027 | Nuevo ajuste y causantes distintos de interpretación económica posterior | No crear movimiento o corrección para emitir una determinación |
| DA-083 §§1–2 / CU-084 | Síntesis económica fundada, cobertura y límites sin crear hechos | Valorar posibles consecuencias antes de síntesis, manteniendo aquí sujeto Instructor y participación propia |

CU-026 §§1–2 registra una obligación nueva con origen y condiciones suficientes, objetivo distinto de la procedencia consultada. Contraste documental acotado, sin nueva inspección visual/XMI de todos los anteriores. Inventario-Fuentes-Historicas §10.6, H2-ECO-001, apoya vínculo de costes y trabajo, no importa pago_instructor como código obligatorio ni política salarial histórica.

**Documentation exacta del diagrama:**

> Representa la determinación autorizada de procedencia retributiva mediante delimitación de participación y alcance, valoración de posibles consecuencias conforme a reglas y hechos aplicables, fundamento por consecuencia y síntesis de procedencia confirmada, ausencia fundada o límites, sin modificar participaciones o crear hechos económicos.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita determinar si una participación o trabajo de Instructor genera retribución y precisa contexto, propósito y alcance, sin fijar libremente el derecho económico o ejecutar un pago.

**Partición Sistema — Documentation exacta:**

> Representa autorización, interpretación de participación y reglas, valoración de posibles consecuencias, síntesis de procedencia o ausencia fundada con límites, revalidación y conservación exigible, sin registrar obligaciones, Pagos o movimientos contables.

## 2. Nodos y recorrido canónico

38 nodos, dos particiones, 47 flujos, nueve decisiones, cinco Merge y 19 guardas. Referencias auxiliares fuera de Name y Documentation.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia la solicitud de determinar si una participación o trabajo de Instructor genera retribución sin registrar un hecho económico. | N02 — Solicitar determinación retributiva |
| N02 | Gestor · Action | Solicitar determinación retributiva | Solicita conocer si una participación o trabajo concreto de Instructor genera retribución, sin iniciar registro de obligación, Pago o movimiento contable. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina contexto de gestión y facultad específica sobre determinación, participación e información consultable antes de recuperar hechos protegidos. | N04 — ¿Está autorizada la determinación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la determinación solicitada? | Comprueba facultad suficiente para iniciar la determinación, sin permiso universal por Gestor o Instructor y sin calificar la denegación como ausencia de retribución. | [sí] N05 — Precisar participación, propósito y alcance; [no] N35 — Reunir impedimentos de determinación |
| N05 | Gestor · Action | Precisar participación, propósito y alcance | Precisa participación o trabajo, Empresa/contexto, pregunta, alcance y referencia temporal o supuesto pertinentes; no presupone realización, procedencia, importe completo o Pago previo. | N06 — Resolver participación y contexto retributivo |
| N06 | Sistema · Action | Resolver participación y contexto retributivo | Resuelve correspondencia inequívoca de participación/trabajo y alcance, preservando naturaleza prevista, realizada o condicionada según fuentes, sin fabricar hechos o sustituir identidades. | N07 — ¿Son interpretables la participación y el alcance? |
| N07 | Sistema · Decision Node | ¿Son interpretables la participación y el alcance? | Comprueba identidad, Empresa/contexto, propósito y referencia temporal o supuesto esenciales suficientes para valorar la pregunta; su carencia produce impedimento, no ausencia económica. | [sí] N08 — Determinar reglas y condiciones del contexto; [no] N35 — Reunir impedimentos de determinación |
| N08 | Sistema · Action | Determinar reglas y condiciones del contexto | Determina fuentes, reglas obligatorias y condiciones aplicables con origen y vigencia; resuelve valores por defecto u orientativos sólo cuando procede y sin sustituir reglas o reescribir valores históricos. | N09 — Identificar posibles consecuencias y cobertura |
| N09 | Sistema · Action | Identificar posibles consecuencias y cobertura | Identifica los posibles fundamentos retributivos de la participación y la cobertura conocida o limitada del alcance. Admite varias consecuencias legítimas sin duplicar el mismo hecho, crear registros o inferir ausencia de un conjunto desconocido. | N10 — Reunir entrada a la siguiente consecuencia |
| N10 | Sistema · Merge Node | Reunir entrada a la siguiente consecuencia | Reúne entrada inicial y continuación tras relacionar fundamento para valorar la siguiente posible consecuencia, sin sincronización o concurrencia. | N11 — ¿Quedan consecuencias por valorar? |
| N11 | Sistema · Decision Node | ¿Quedan consecuencias por valorar? | Distingue posibles consecuencias pendientes de valorar del paso a síntesis; terminar con cero iteraciones no acredita ausencia de retribución o cobertura suficiente. | [sí] N12 — Determinar aplicabilidad de la consecuencia; [no] N22 — Sintetizar procedencia y cobertura del alcance |
| N12 | Sistema · Action | Determinar aplicabilidad de la consecuencia | Determina si la posible consecuencia resulta aplicable al alcance y supuesto antes de recuperar sus hechos protegidos; no aplicabilidad e incertidumbre conservan significados distintos. | N13 — ¿Qué aplicabilidad tiene la consecuencia? |
| N13 | Sistema · Decision Node | ¿Qué aplicabilidad tiene la consecuencia? | Separa consecuencia aplicable, no aplicable o de aplicabilidad indeterminada; desconocimiento no se trata como ausencia o procedencia económica. | [aplicable] N14 — Recuperar hechos autorizados de la consecuencia; [no aplicable] N17 — Identificar consecuencia no aplicable; [indeterminada] N18 — Reunir límites de la consecuencia |
| N14 | Sistema · Action | Recuperar hechos autorizados de la consecuencia | Recupera sólo hechos pertinentes y permitidos para consecuencia confirmada aplicable, conservando referencia temporal, significado de trabajo previsto/realizado, antecedentes, lagunas y fallos sin deducir pago o derecho por un registro previo. | N15 — ¿Permiten los hechos valorar la consecuencia? |
| N15 | Sistema · Decision Node | ¿Permiten los hechos valorar la consecuencia? | Comprueba suficiencia y coherencia para valorar conjuntamente las condiciones de esta consecuencia según sus reglas. Un dato desfavorable sólo es decisivo cuando la fuente lo establece; la insuficiencia va a límites, no a ausencia automática. | [sí] N16 — Valorar procedencia de la consecuencia; [no] N18 — Reunir límites de la consecuencia |
| N16 | Sistema · Action | Valorar procedencia de la consecuencia | Determina procedencia o ausencia suficientemente fundada de esta consecuencia para contexto y supuesto, según conjunto de condiciones. Mantiene condiciones pendientes y límites sin suponer derechos actuales incondicionados; no anula otras consecuencias o inventa importe. | N20 — Reunir valoración de la consecuencia |
| N17 | Sistema · Action | Identificar consecuencia no aplicable | Identifica no aplicabilidad y su fundamento sin recuperar sus hechos como aplicables ni tratarla como prueba positiva o negativa de toda retribución. | N20 — Reunir valoración de la consecuencia |
| N18 | Sistema · Merge Node | Reunir límites de la consecuencia | Reúne aplicabilidad indeterminada o hechos insuficientes para delimitar incertidumbre; no sincroniza ni transforma lagunas en exclusión económica. | N19 — Delimitar incertidumbre de la consecuencia |
| N19 | Sistema · Action | Delimitar incertidumbre de la consecuencia | Delimita condiciones, hechos, acceso, vigencia o cobertura no conocidos o incoherentes, preservando lo interpretable y sin concluir procedencia o ausencia por falta de información. | N20 — Reunir valoración de la consecuencia |
| N20 | Sistema · Merge Node | Reunir valoración de la consecuencia | Reúne valoración fundada, no aplicabilidad o incertidumbre antes de relacionar fundamento y continuar, manteniendo el significado de cada alternativa. | N21 — Relacionar consecuencia, fundamento y límites |
| N21 | Sistema · Action | Relacionar consecuencia, fundamento y límites | Relaciona posible consecuencia, condiciones y hechos, conclusión, referencia pertinente y límites antes de repetir. Es fundamento funcional, sin registro persistente, ApunteCausante o Auditoria universal por iteración. | N10 — Reunir entrada a la siguiente consecuencia |
| N22 | Sistema · Action | Sintetizar procedencia y cobertura del alcance | Integra consecuencias y cobertura sin duplicar el mismo hecho; preserva condiciones, supuestos y lagunas de cada una. Una consecuencia desfavorable no excluye otras sin regla y cero iteraciones no demuestra ausencia retributiva. | N23 — ¿Está acreditada alguna consecuencia retributiva? |
| N23 | Sistema · Decision Node | ¿Está acreditada alguna consecuencia retributiva? | Comprueba al menos una consecuencia suficientemente fundada para el supuesto consultado; otras lagunas no la eliminan ni permiten afirmar exhaustividad o pago material. | [sí] N24 — Determinar procedencia retributiva y límites; [no] N25 — ¿Está sustentada la ausencia de retribución en el alcance? |
| N24 | Sistema · Action | Determinar procedencia retributiva y límites | Determina procedencia al menos de las consecuencias acreditadas, con su contexto y condiciones y los límites de las demás. No declara cuantía completa, derecho actual incondicionado o pago cuando no están sustentados. | N28 — Reunir determinación retributiva y límites |
| N25 | Sistema · Decision Node | ¿Está sustentada la ausencia de retribución en el alcance? | Sin consecuencia positiva acreditada, comprueba fuentes, condiciones y cobertura suficientes para concluir que no procede ninguna en el alcance solicitado. Falta de registros, una exclusión aislada o incertidumbre no bastan. | [sí] N26 — Determinar ausencia retributiva fundamentada; [no] N27 — Delimitar determinación limitada o indeterminada |
| N26 | Sistema · Action | Determinar ausencia retributiva fundamentada | Determina ausencia fundada de retribución sólo para la participación, contexto y alcance comprobados, sin negar otros periodos, trabajos o consecuencias ajenos ni producir un cambio económico. | N28 — Reunir determinación retributiva y límites |
| N27 | Sistema · Action | Delimitar determinación limitada o indeterminada | Delimita lo conocido y lo no determinable cuando no hay procedencia confirmada ni ausencia suficientemente fundada, sin conclusión positiva o negativa ficticia. | N28 — Reunir determinación retributiva y límites |
| N28 | Sistema · Merge Node | Reunir determinación retributiva y límites | Reúne procedencia confirmada, ausencia fundada o conclusión limitada con su fundamento y alcance antes de revalidar la respuesta, sin sincronizar alternativas. | N29 — Revalidar alcance y autorización de respuesta |
| N29 | Sistema · Action | Revalidar alcance y autorización de respuesta | Revalida participación/contexto, alcance, vigencia de fuentes y autorización de conclusión, fundamento y límites comunicables; no garantiza condiciones futuras o repite automáticamente la consulta. | N30 — ¿Puede comunicarse una respuesta vigente y autorizada? |
| N30 | Sistema · Decision Node | ¿Puede comunicarse una respuesta vigente y autorizada? | Comprueba que la respuesta sigue fundada y permitida; cambio esencial o facultad insuficiente impiden presentarla como actual sin declarar ausencia retributiva material. | [sí] N31 — Conservar fundamento y trazabilidad exigibles; [no] N35 — Reunir impedimentos de determinación |
| N31 | Sistema · Action | Conservar fundamento y trazabilidad exigibles | Atiende conservación realmente exigible de participación, contexto, fuentes, conclusión y límites. Puede satisfacerse sin nuevo registro y no crea obligación, Pago, movimiento contable o Auditoria por consulta. | N32 — ¿Está satisfecha la conservación exigible? |
| N32 | Sistema · Decision Node | ¿Está satisfecha la conservación exigible? | Distingue conservación satisfecha de parcialidad, fallo o indeterminación sin alterar por ello la procedencia material conocida o exigir un registro que no era obligatorio. | [sí] N33 — Comunicar procedencia, fundamento y límites; [no] N34 — Comunicar determinación y límites de conservación |
| N33 | Sistema · Action | Comunicar procedencia, fundamento y límites | Comunica procedencia confirmada, ausencia fundada o conclusión limitada con alcance y condiciones permitidos. No acredita recepción, pago, obligación registrada o liquidación íntegra por esta respuesta. | N38 — Fin |
| N34 | Sistema · Action | Comunicar determinación y límites de conservación | Comunica resultado material conocido y límites de conservación no satisfecha o indeterminada, sin afirmar finalización íntegra ni recalcularlos como ausencia económica. | N38 — Fin |
| N35 | Sistema · Merge Node | Reunir impedimentos de determinación | Reúne falta de facultad inicial, participación/alcance esenciales no interpretables o respuesta sin vigencia/autorización suficientes, sin concluir improcedencia retributiva material. | N36 — Conservar motivo permitido del impedimento |
| N36 | Sistema · Action | Conservar motivo permitido del impedimento | Atiende motivo y trazabilidad permitidos y exigibles del impedimento, con límites conocidos, sin revelar hechos protegidos o imponer nuevo registro de Auditoria. | N37 — Comunicar determinación impedida |
| N37 | Sistema · Action | Comunicar determinación impedida | Comunica impedimento y límites permitidos sin sustituir participación, inventar reglas o declarar que no existe retribución; incluye límites conocidos de conservación sin cierre íntegro ficticio. | N38 — Fin |
| N38 | Sistema · Activity Final Node | Fin | Finaliza con procedencia confirmada, ausencia fundada, conclusión limitada, límites de conservación o impedimento comunicados en el alcance permitido, sin crear o modificar participaciones, obligaciones, Pagos o movimientos contables. | Sin salida |


| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar determinación retributiva | Sin guarda |
| N02 — Solicitar determinación retributiva | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Está autorizada la determinación solicitada? | Sin guarda |
| N04 — ¿Está autorizada la determinación solicitada? | N05 — Precisar participación, propósito y alcance | sí |
| N04 — ¿Está autorizada la determinación solicitada? | N35 — Reunir impedimentos de determinación | no |
| N05 — Precisar participación, propósito y alcance | N06 — Resolver participación y contexto retributivo | Sin guarda |
| N06 — Resolver participación y contexto retributivo | N07 — ¿Son interpretables la participación y el alcance? | Sin guarda |
| N07 — ¿Son interpretables la participación y el alcance? | N08 — Determinar reglas y condiciones del contexto | sí |
| N07 — ¿Son interpretables la participación y el alcance? | N35 — Reunir impedimentos de determinación | no |
| N08 — Determinar reglas y condiciones del contexto | N09 — Identificar posibles consecuencias y cobertura | Sin guarda |
| N09 — Identificar posibles consecuencias y cobertura | N10 — Reunir entrada a la siguiente consecuencia | Sin guarda |
| N10 — Reunir entrada a la siguiente consecuencia | N11 — ¿Quedan consecuencias por valorar? | Sin guarda |
| N11 — ¿Quedan consecuencias por valorar? | N12 — Determinar aplicabilidad de la consecuencia | sí |
| N11 — ¿Quedan consecuencias por valorar? | N22 — Sintetizar procedencia y cobertura del alcance | no |
| N12 — Determinar aplicabilidad de la consecuencia | N13 — ¿Qué aplicabilidad tiene la consecuencia? | Sin guarda |
| N13 — ¿Qué aplicabilidad tiene la consecuencia? | N14 — Recuperar hechos autorizados de la consecuencia | aplicable |
| N13 — ¿Qué aplicabilidad tiene la consecuencia? | N17 — Identificar consecuencia no aplicable | no aplicable |
| N13 — ¿Qué aplicabilidad tiene la consecuencia? | N18 — Reunir límites de la consecuencia | indeterminada |
| N14 — Recuperar hechos autorizados de la consecuencia | N15 — ¿Permiten los hechos valorar la consecuencia? | Sin guarda |
| N15 — ¿Permiten los hechos valorar la consecuencia? | N16 — Valorar procedencia de la consecuencia | sí |
| N15 — ¿Permiten los hechos valorar la consecuencia? | N18 — Reunir límites de la consecuencia | no |
| N16 — Valorar procedencia de la consecuencia | N20 — Reunir valoración de la consecuencia | Sin guarda |
| N17 — Identificar consecuencia no aplicable | N20 — Reunir valoración de la consecuencia | Sin guarda |
| N18 — Reunir límites de la consecuencia | N19 — Delimitar incertidumbre de la consecuencia | Sin guarda |
| N19 — Delimitar incertidumbre de la consecuencia | N20 — Reunir valoración de la consecuencia | Sin guarda |
| N20 — Reunir valoración de la consecuencia | N21 — Relacionar consecuencia, fundamento y límites | Sin guarda |
| N21 — Relacionar consecuencia, fundamento y límites | N10 — Reunir entrada a la siguiente consecuencia | Sin guarda |
| N22 — Sintetizar procedencia y cobertura del alcance | N23 — ¿Está acreditada alguna consecuencia retributiva? | Sin guarda |
| N23 — ¿Está acreditada alguna consecuencia retributiva? | N24 — Determinar procedencia retributiva y límites | sí |
| N23 — ¿Está acreditada alguna consecuencia retributiva? | N25 — ¿Está sustentada la ausencia de retribución en el alcance? | no |
| N24 — Determinar procedencia retributiva y límites | N28 — Reunir determinación retributiva y límites | Sin guarda |
| N25 — ¿Está sustentada la ausencia de retribución en el alcance? | N26 — Determinar ausencia retributiva fundamentada | sí |
| N25 — ¿Está sustentada la ausencia de retribución en el alcance? | N27 — Delimitar determinación limitada o indeterminada | no |
| N26 — Determinar ausencia retributiva fundamentada | N28 — Reunir determinación retributiva y límites | Sin guarda |
| N27 — Delimitar determinación limitada o indeterminada | N28 — Reunir determinación retributiva y límites | Sin guarda |
| N28 — Reunir determinación retributiva y límites | N29 — Revalidar alcance y autorización de respuesta | Sin guarda |
| N29 — Revalidar alcance y autorización de respuesta | N30 — ¿Puede comunicarse una respuesta vigente y autorizada? | Sin guarda |
| N30 — ¿Puede comunicarse una respuesta vigente y autorizada? | N31 — Conservar fundamento y trazabilidad exigibles | sí |
| N30 — ¿Puede comunicarse una respuesta vigente y autorizada? | N35 — Reunir impedimentos de determinación | no |
| N31 — Conservar fundamento y trazabilidad exigibles | N32 — ¿Está satisfecha la conservación exigible? | Sin guarda |
| N32 — ¿Está satisfecha la conservación exigible? | N33 — Comunicar procedencia, fundamento y límites | sí |
| N32 — ¿Está satisfecha la conservación exigible? | N34 — Comunicar determinación y límites de conservación | no |
| N33 — Comunicar procedencia, fundamento y límites | N38 — Fin | Sin guarda |
| N34 — Comunicar determinación y límites de conservación | N38 — Fin | Sin guarda |
| N35 — Reunir impedimentos de determinación | N36 — Conservar motivo permitido del impedimento | Sin guarda |
| N36 — Conservar motivo permitido del impedimento | N37 — Comunicar determinación impedida | Sin guarda |
| N37 — Comunicar determinación impedida | N38 — Fin | Sin guarda |

## 3. Resultados y correspondencia

Comprobar 38 nodos, dos particiones, 47 flujos, nueve decisiones, cinco Merge y 19 guardas. Cada Action tiene una entrada y una salida. N13 tiene tres salidas excluyentes aplicable/no aplicable/indeterminada; las otras ocho decisiones tienen sí/no. N10 reúne inicio/continuación del recorrido, N18 límites, N20 valoración por consecuencia, N28 determinaciones y N35 impedimentos. N21 vuelve a N10 sólo tras relacionar fundamento; N22 sintetiza fuera del bucle. N23 prueba existencia de consecuencia acreditada antes de N25, que exige ausencia fundada de todo el alcance. Tres comunicaciones finales llegan a Fin. Sin Fork/Join o reintento automático; todos los nodos alcanzables y con recorrido hasta Fin.

CU-093 §§8–10/19 conserva casos de no aplicabilidad, incertidumbre y procedencia parcial respecto de varias consecuencias. Fundamento de consecuencia y síntesis no son nuevos hechos económicos. Una retribución condicionada se comunica sólo en su supuesto, sin afirmar cumplidas las condiciones pendientes. La decisión de ausencia necesita cobertura suficiente; el bucle vacío no la acredita.

**DA justificado:** aplicabilidad, condiciones conjuntas por posible consecuencia, relación de fundamento antes de continuar y síntesis de varias consecuencias. Procedencia confirmada puede coexistir con lagunas sobre otras; ausencia exige cobertura suficiente del alcance. El diagrama separa además impedimentos y límites de conservación. No Fork/Join o ejecución concurrente confirmados.

**DS no justificado en el alcance actual conforme a DS-000 §§5/6.1:** el recorrido identifica fuentes y valoración, pero no concreta intercambios entre responsabilidades cuya representación temporal añada claridad suficiente al CU/DA. Repetir las Actions como mensajes o crear una lifeline por Instructor, participación, regla o consecuencia no aporta por sí mismo esa colaboración. La ausencia de sistema externo no es el motivo del rechazo. Los precedentes económicos DA-024/026/083 no obligan a copiar su estructura o a crear DS; se reevaluará si se confirma una interacción adicional relevante, sin anticipar negociación, aprobación externa o integración técnica.

**Vista CU:** futura vista temática útil de economía y participación; no UCD individual obligatorio ni include/extend por compartir datos o preceder un registro económico.

## 4. Construcción y contraste

Guía DA-092 (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-092-Implementacion-Visual-Paradigm.md`) con Documentation adyacente y flujos al existir extremos.

| Documento | Ruta relativa al repositorio |
| --- | --- |
| Fuente CU | `documentacion/05-casos-uso/CU-10-economia/CU-093-Determinar-si-una-participacion-de-Instructor-genera-retribucion.md` |
| Fuente DA | `documentacion/07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-092-Determinar-si-una-participacion-de-Instructor-genera-retribucion.md` |
| Guía CU | `documentacion/implementacion/visual-paradigm/diagramas-casos-uso/CU-093-Implementacion-Visual-Paradigm.md` |
| Guía DA | `documentacion/implementacion/visual-paradigm/diagramas-actividad/DA-092-Implementacion-Visual-Paradigm.md` |


Contraste visual: bucle y síntesis separados, tres ramas de aplicabilidad, salidas de procedencia y ausencia/límites, revalidación, impedimentos y tres comunicaciones a Fin legibles; cruces diferenciados de conexiones. XMI: nombres, tipos/marcadores, particiones, Documentation de diagrama/particiones/38 nodos, 47 flujos con extremos y 19 guardas. Documentation de Fin comprobable en XMI sin exigir mostrarla en imagen.

## 5. Estado y revisión

**Primer contraste material 2026-10-26 (§26.378): Documentation de N26 pendiente.** Inspeccionados visualmente **DA-092 — Determinar si una participación de Instructor genera retribución.jpg** y estructuralmente **fav(1).xmi** de esta aportación. Confirmados **38 nodos, dos particiones, 47 flujos, nueve decisiones, cinco Merge y 19 guardas**. Nombres, tipos/marcadores, pertenencias, guardas y extremos semánticos/gráficos conformes. Documentation del diagrama, ambas particiones y 37 nodos —incluido Fin— coincide con fuente y guía. Única omisión: Documentation vacía de **N26 — Determinar ausencia retributiva fundamentada**.

**Único ajuste en Visual Paradigm:** en la Action **Determinar ausencia retributiva fundamentada**, partición **Sistema**, paso **26** de la guía, incorporar esta Documentation exacta:

> Determina ausencia fundada de retribución sólo para la participación, contexto y alcance comprobados, sin negar otros periodos, trabajos o consecuencias ajenos ni producir un cambio económico.

No modificar nombre, tipo, partición, guardas o conexiones. Su entrada procede de **¿Está sustentada la ausencia de retribución en el alcance?** con guarda **sí** y su salida llega a **Reunir determinación retributiva y límites**, sin guarda. El texto ya está definido en la fuente y la guía. Sólo se requiere XMI actualizado para comprobar la Documentation; no otra imagen si el dibujo no cambia ni mostrar la Documentation en ella.

La revisión visual permite seguir inicio en Gestor, autorización y delimitación; reglas/contexto y posibles consecuencias antes del bucle. La valoración por consecuencia está a la derecha y la síntesis fuera del bucle. Las ramas aplicable/no aplicable/indeterminada corresponden a su decisión; recuperación sólo en aplicable. Valoración fundada, no aplicabilidad e incertidumbre convergen antes de relacionar fundamento; esa Action vuelve al Merge de entrada al siguiente elemento. En síntesis se comprueba primero procedencia acreditada de alguna consecuencia; sólo su rama no llega a la comprobación de ausencia fundada para todo el alcance. Procedencia, ausencia y resultado limitado convergen antes de revalidar. Tres impedimentos se reúnen en su Merge propio y tres comunicaciones finales llegan al mismo Fin.

Nombres completos, guardas legibles y cruces iniciales con puentes diferenciados de conexiones. Actions con una entrada y una salida; decisión de aplicabilidad con tres alternativas y las otras ocho binarias. Cinco Merge reúnen alternativas sin sincronización. Todos los nodos alcanzables y con recorrido hasta Fin; sin Fork/Join o reintento automático. Fin tiene Documentation exacta comprobada en XMI, sin exigir visibilidad en imagen. Sin otros ajustes materiales detectados.

CU-093, DA-092 y ambas guías mantienen **0.1 — En elaboración**. Contraste material abierto hasta incorporar y verificar la Documentation de N26 en XMI actualizado. Revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18 posteriores, con fase En revisión guardada antes de primera consolidación. No se declara todavía revisión formal/global cerrada ni Consolidado. Sin DS adicional justificado en este alcance; futura vista CU independiente. No se modifican las fuentes funcionales del recorrido o los archivos aportados.

Evidencia: imagen libfile_de4bb006a38081918384779a12760e7d; XMI libfile_4b7a0515e9cc8191849f5fee58ff2214, SHA-256 3059daa5fa48c608c4b0847284d3c08c9843f7765a91f3fb978e1b64e62904c7. El nombre fav(1).xmi identifica esta aportación concreta y no sustituye la identidad de exportaciones anteriores con el mismo nombre.

**Contraste material cerrado 2026-10-26 (§26.379):** verificado **fav(2).xmi** de esta aportación frente a DA-092 y su guía. La Documentation de **N26 — Determinar ausencia retributiva fundamentada** contiene ahora el texto exacto previsto. Resuelta la única omisión de §26.378.

Coinciden **38 nodos, dos particiones, 47 flujos, nueve decisiones, cinco Merge y 19 guardas**. Nombres, tipos/marcadores, pertenencias, Documentation del diagrama, ambas particiones y todos los nodos —incluidos N26 y Fin—, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales pendientes en Visual Paradigm.

Se conserva la revisión visual de **DA-092 — Determinar si una participación de Instructor genera retribución.jpg**, aportada con fav(1).xmi. Los elementos de representación gráfica del diagrama son idénticos entre fav(1).xmi y fav(2).xmi; no se ha aportado ni requerido otra imagen. Bucle por posibles consecuencias con aplicabilidad previa a hechos, relación de fundamento antes de continuar y síntesis fuera del bucle. Procedencia acreditada de alguna consecuencia se comprueba antes de ausencia fundada del alcance completo; otras lagunas se mantienen explícitas y no se convierten en improcedencia. Tres conclusiones convergen antes de revalidar; tres impedimentos alternativos y tres comunicaciones terminales a Fin. Sin cambios de comportamiento, nombres, Documentation canónica, guardas o conexiones. Fin comprobado en XMI sin exigir visibilidad de Documentation en imagen.

CU-093, DA-092 y ambas guías mantienen **0.1 — En elaboración**. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18, con fase En revisión guardada antes de primera consolidación. No se declara todavía revisión formal/global cerrada ni Consolidado. Sin DS adicional justificado en este alcance; futura materialización y contraste de vista CU independientes. Archivos aportados sin modificar.

Evidencia: XMI libfile_469b2cd4bf388191abac2cf48dd0c3cf, SHA-256 df2fcc7f98bd11d81af6d2a7608262ec384118e1638895569760f035ad996e57; imagen ya revisada libfile_de4bb006a38081918384779a12760e7d. El nombre fav(2).xmi identifica esta aportación concreta, sin confundir otras exportaciones con el mismo nombre.

**1.0 — Consolidado.** Primera consolidación de CU-093/DA-092 y guía DA (§26.381), tras fase 0.1 En revisión guardada (§26.380), contraste material cerrado (§26.379) y comprobación global final. Sin pendientes esenciales conocidos en el alcance consolidado. Futura vista CU independiente; sin DS adicional justificado.

Modelo aportado y contraste material cerrado en §26.379; revisión formal/global completada en §26.380 y primera consolidación realizada en §26.381. Sin cambios de fuentes o diagramas consolidados; DC-031 pausado.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU-093, PRC-015 §9.31, RF-ECO-010/RN-ECO-013 y DOM-003 §§11.8–11.10 identificados; nivel funcional/conceptual. Precedentes DA-024/026/083 tratados como apoyo, no como mandato de estructura. |
| 7–10 | Conforme | 38 nodos de granularidad funcional, con Documentation canónica y adyacente en guía. Reglas/contexto, posibles consecuencias, aplicabilidad, valoración y fundamento mantienen responsabilidades claras. |
| 11–16 | Conforme | Nueve decisiones y 19 guardas: N13 aplicable/no aplicable/indeterminada y otras ocho sí/no. Cinco Merge de alternativas. Referencias N auxiliares fuera de Name/Documentation; nombres y guardas comprensibles. |
| 17 | No aplicable | Sin concurrencia funcional o Fork/Join requerido. |
| 18–24 | Conforme | Dos particiones Gestor/Sistema, Inicio en Gestor y convergencias alternativas distintas de sincronización. Impedimentos y E1–E5 sin clases o componentes técnicos inventados. |
| 25 | No aplicable | Consulta sin cancelación voluntaria específica definida; no se añade confirmación o cancelación de modificación por analogía. |
| 26 | No aplicable | Sin interrupción UML específica requerida; impedimento o incertidumbre no representan interrupción de una modificación en curso. |
| 27–31 | Conforme | N23 permite procedencia acreditada con otras lagunas; N25 exige ausencia fundada del alcance. N31/N32/N34 separan conservación de resultado material. Sin creación o modificación de hechos económicos o implementación. |
| 32–34 | Conforme | Trazabilidad a CU/PRC/RF/RN/DOM y evaluación DS; guía con 38 pasos, 47 flujos al existir extremos, cuatro comprobaciones progresivas y Documentation adyacente. |
| 35 | Conforme | Imagen revisada §26.378: bucle por consecuencias a la derecha, síntesis fuera, tres ramas de aplicabilidad, tres conclusiones y respuestas terminales. Cruces con puentes, guardas y nombres legibles. Gráfica idéntica en §26.379. |
| 36 | No aplicable | Sin notas UML específicas que sustituyan o completen comportamiento. |
| 37–40 | Conforme | fav(2).xmi y revisión visual complementarios: nombres, tipos/marcadores, pertenencias, Documentation de diagrama/particiones/38 nodos, incluidos N26 y Fin; 47 flujos y 19 guardas conformes. Cierre §26.379. |
| 41–43 | Conforme | DA aclara multiplicidad, fundamento y diferencia entre procedencia de alguna consecuencia y ausencia fundada del alcance. Identificador y rutas estables; inventario actualizado al estado real. |

**Balance:** 39 conformes y cuatro no aplicables de 43.

**Veinte comprobaciones específicas:**

1. Conforme: Gestor con facultad específica antes de recuperar hechos protegidos; Instructor no obtiene permiso por ser sujeto económico.
2. Conforme: Participación/trabajo y Empresa/contexto identificados sin sustitución automática o derecho por relación general.
3. Conforme: Pregunta, alcance y referencia temporal/supuesto interpretables, sin requisito universal de realización, Pago u obligación previos.
4. Conforme: Una participación admite varias consecuencias legítimas sin correspondencia uno a uno o duplicación del mismo hecho.
5. Conforme: Reglas obligatorias diferenciadas de valores por defecto u orientativos; condiciones actuales no reescriben hechos históricos.
6. Conforme: Trabajo previsto, realizado y condicionado conservan significado; condición pendiente no se declara cumplida.
7. Conforme: Aplicabilidad se determina antes de recuperar hechos de cada consecuencia.
8. Conforme: No aplicabilidad no acredita procedencia o ausencia global y no habilita recuperación de hechos como aplicables.
9. Conforme: Aplicabilidad desconocida, acceso parcial, recuperación fallida, incoherencia y cobertura desconocida conservan límites.
10. Conforme: Cada consecuencia se valora por conjunto de condiciones; un dato desfavorable sólo excluye según su regla y no anula otras consecuencias automáticamente.
11. Conforme: Fundamento y límites relacionados antes de repetir; síntesis fuera del bucle sin registro persistente por iteración impuesto.
12. Conforme: Al menos una consecuencia acreditada permite comunicar su procedencia con otras lagunas explícitas, sin afirmar exhaustividad.
13. Conforme: Ausencia requiere fundamento suficiente del alcance completo y no se deriva de cero iteraciones o falta de registros.
14. Conforme: Sin procedencia confirmada ni ausencia suficientemente fundada se comunica resultado limitado o indeterminado.
15. Conforme: Cualquier cuantía comunicada está sustentada; un alcance sobre procedencia no exige calcular una cuantía desconocida universalmente.
16. Conforme: No se inventan tarifas, fórmulas, moneda, mínimos, nómina, aprobaciones o reglas legales externas.
17. Conforme: Revalidación comprueba identidad/contexto, alcance, vigencia y autorización de respuesta; sin garantía futura o reintento automático.
18. Conforme: Conservación sólo exigible y límites transversales distintos del resultado económico material.
19. Conforme: No se crean participaciones, obligaciones, Pagos, aplicaciones, movimientos/causantes contables, ajustes o transferencias.
20. Conforme: Histórico funcional independiente de Auditoria; consulta de ésta sólo Administrador del Sistema y emisión distinta de recepción.


**Fuentes y alcance del contraste:** PRC-015 §9.31 como fuente decisoria directa, §§1.11/5.7/8.41 contextuales y §§8.42/9.32 como frontera de movimiento interno. Releídos §§8.41–8.42 y §§9.31–9.32 en su versión vigente. RF-ECO-010/RN-ECO-013 conserva vínculo retributivo; RN-INS-001 participación contextual y DOM-003 §§11.8–11.10 multiplicidad, separación de consecuencia y reglas/configuración. RF-CFG-001/002 y RN-CFG-001/002/007 cuando proceda limitan valores por defecto y preservan significado histórico; RN-SEG-001 y RN-AUD-001/002/003 mantienen autorización y trazabilidad sin consulta de Auditoria por Gestor. Fronteras CU-025/026/027/046/047/084 conforme a selección §26.376 y desarrollo §26.377; precedentes DA-024/026/083 e histórico H2-ECO-001 como contraste acotado, sin nueva revisión material integral de anteriores o importación de políticas salariales. Normas: CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4 y NOM-002/004, especialmente NOM-004 §§10.3–10.4. No se declara verificada legislación laboral/tributaria externa ni se decide un derecho legal individual. Sin nuevas RN/RF/PRC o catálogos Tipo.

**Revisión global ARQ-000 §21.18 — 17 aspectos:**

| Aspecto | Dictamen y evidencia |
| --- | --- |
| Propósito | Conforme: Determinación fundada de procedencia para una participación/trabajo, distinta de registros o pagos. |
| Alcance | Conforme: Una participación y pregunta/contexto interpretables; posibles consecuencias múltiples y frontera contable posterior. |
| Estructura | Conforme: Cabeceras estándar, índices, secciones CU/DA y guías derivadas completas y separadas. |
| Coherencia interna | Conforme: Precondiciones, diez pasos, seis alternativas, cinco excepciones y resultados corresponden al recorrido DA. |
| Coherencia con otros documentos | Conforme: PRC-015, RF/RN, dominio y configuración preservados; participación y consecuencia económica diferenciadas. |
| Referencias | Conforme: Fuentes responsables identificadas; contraste previo acotado, sin declarar vista CU materializada. |
| Enlaces y rutas relativas | Conforme: Anclas y enlaces locales de la unidad comprobados; carpetas CU-10 y DA05 existentes. Sin certificación universal de enlaces históricos o externos. |
| Dependencias | Conforme: No procedencia, datos completos, Pago, obligación o cuantía previa exigidos como entrada; insuficiencias tratadas en el recorrido. |
| Terminología | Conforme: Gestor, Instructor, participación, consecuencia, procedencia y alcance mantienen significado; valores por defecto diferenciados de mínimos obligatorios. |
| Pendientes | Conforme: Sin esenciales conocidos del alcance; futura vista CU y primera consolidación conservan su tratamiento propio. |
| Ejemplos y escenarios | Conforme: Varias consecuencias, confirmada con otras lagunas, exclusión aislada, vacío/desconocimiento, supuesto condicionado, cuantía parcial y conservación limitada revisados. |
| Estado | Conforme: CU/DA/guía DA 0.1 En revisión; guía CU 0.1 En elaboración con revisión documental completada. |
| Versión | Conforme: 0.1 anterior a primera 1.0, sin Consolidado anticipado. |
| Fecha de revisión | Conforme: 2026-10-26; fecha de creación preservada. |
| Trazabilidad relevante | Conforme: Selección §26.376, desarrollo §26.377, omisión N26 §26.378, cierre §26.379 y revisión §26.380 relacionados. |
| Normas aplicables | Conforme: 48 criterios CU y 43 DA cubiertos por aplicabilidad; evaluación DS, Documentation y gobierno conformes. |
| Estructura activa del repositorio | Conforme: Fuentes funcionales y guías por tipo con índices actualizados, sin paquetes/clases nuevos. |


**Revisión formal y global 2026-10-26 (§26.380):** CU-093: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-092: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos en el alcance de la unidad.

CU-093, DA-092 y guía DA pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Contraste material DA cerrado §26.379, N26 y Fin con Documentation exacta. Sin cambios adicionales de nombres, Documentation, guardas o conexiones; no nueva exportación requerida. Se mantiene evaluación sin DS adicional justificado. Todavía no se declara Consolidado.

**Primera consolidación 2026-10-26 (§26.381):** CU-093, DA-092 y guía DA alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.380), contraste material cerrado (§26.379) y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos en el alcance consolidado.

Gestor con facultad específica determina procedencia retributiva para una participación o trabajo identificado, Empresa/contexto y alcance interpretables. Reglas y condiciones aplicables antes de hechos protegidos; fundamento por posible consecuencia antes de continuar y síntesis fuera del bucle. Una participación admite varias consecuencias legítimas. Al menos una suficientemente fundada permite comunicar procedencia de ésta con límites del resto, sin afirmar exhaustividad, cuantía completa o pago. Ausencia exige fundamento suficiente de todo el alcance; cero iteraciones, falta de registros o una exclusión aislada no bastan. Sin procedencia confirmada ni ausencia suficientemente fundada se comunica conclusión limitada o indeterminada.

DA conserva **38 nodos, dos particiones, 47 flujos, nueve decisiones, cinco Merge y 19 guardas**. Documentation completa, incluidos N26 — Determinar ausencia retributiva fundamentada y Fin, comprobada en fav(2).xmi. Se conserva revisión visual de la imagen aportada y representación gráfica idéntica en ambas exportaciones. Sin cambios adicionales de nombres, tipos, Documentation, guardas o conexiones; no nueva exportación requerida.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. Se mantiene evaluación sin DS adicional justificado en este alcance, sin número reservado. Esta consolidación no cierra la gestión integral de retribuciones, nóminas, obligaciones o pagos ni decide un derecho legal individual.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. PRC-015 §9.31 sigue como fuente directa; RF-ECO-010/RN-ECO-013 preservan vínculo y separación de participación/consecuencia; DOM-003 §§11.8–11.10 conserva multiplicidad y configuración económica. PRC-015 §§8.42/9.32 mantiene movimiento contable como frontera posterior. CU-025/026/027/046/047/084 y precedentes DA-024/026/083 conservan comportamiento y ámbito. Contraste histórico de §26.376 como antecedente acotado, sin nueva revisión integral. Valores por defecto u orientativos no sustituyen reglas obligatorias ni reescriben valores históricos; Tipo conserva jerarquía/extensibilidad sin nuevos códigos o catálogos.

Comprobados escenarios de identidad/contexto insuficientes, autorización inicial/final, trabajo previsto/realizado/condicionado, varias consecuencias, consecuencia confirmada con otras lagunas, no aplicabilidad, aplicabilidad indeterminada, recuperación fallida, contradicción, cobertura desconocida, conjunto vacío, ausencia fundada, cuantía parcial y conservación parcial/fallida/indeterminada. Circunstancia desfavorable sólo es decisiva según su fuente y no excluye otras consecuencias automáticamente. Condiciones pendientes no se declaran cumplidas; falta de datos no equivale a ausencia de retribución. No se crean o modifican participaciones, obligaciones, Pagos, aplicaciones, movimientos/causantes contables, ajustes o transferencias; determinación no acredita pago. Conservación exigible distinta de procedencia material, emisión distinta de recepción y Auditoria independiente, sólo consultable por Administrador del Sistema. Sin tarifas, fórmulas, mínimos salariales, nóminas o reglas legales externas inventados. Primera versión 1.0 conforme a NOM-001 §14.4, sin modificación del modelo material.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
