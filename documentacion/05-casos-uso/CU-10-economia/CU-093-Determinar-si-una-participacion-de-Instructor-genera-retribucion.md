# CU-093 — Determinar si una participación de Instructor genera retribución

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-093 — Determinar si una participación de Instructor genera retribución |
| **Identificador** | CU-093 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-26 |
| **Última revisión** | 2026-10-26 |
| **Descripción** | Permite al Gestor autorizado determinar con fundamento si una participación o trabajo identificado de Instructor genera retribución en un contexto y alcance interpretables, valorando las posibles consecuencias y sus condiciones sin presumir procedencia o ausencia por datos incompletos ni crear obligaciones, Pagos o movimientos contables. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · PRC-015 · CU-025/026/027/046/047/084 · DA-024/026/083 · CU-093 · DA-092 |
| **Dependencias** | PRC-015 §9.31 y §§1.11/5.7/8.41 · RF-ECO-010 · RN-ECO-013 · RN-INS-001 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-001/002 · RN-CFG-001/002/007 cuando proceda |
| **Palabras clave** | Instructor, participación, retribución, procedencia, condiciones, fundamento, alcance, límites |

---

## Índice

- [1. Propósito](#1-propósito)
- [2. Identificación funcional](#2-identificación-funcional)
- [3. Alcance](#3-alcance)
- [4. Actores](#4-actores)
- [5. Disparador](#5-disparador)
- [6. Precondiciones](#6-precondiciones)
- [7. Flujo principal](#7-flujo-principal)
- [8. Flujos alternativos](#8-flujos-alternativos)
- [9. Excepciones](#9-excepciones)
- [10. Postcondiciones](#10-postcondiciones)
- [11. Reglas de negocio relacionadas](#11-reglas-de-negocio-relacionadas)
- [12. Requisitos funcionales relacionados](#12-requisitos-funcionales-relacionados)
- [13. Procesos relacionados](#13-procesos-relacionados)
- [14. Auditoría y trazabilidad](#14-auditoría-y-trazabilidad)
- [15. Comunicaciones y resultados](#15-comunicaciones-y-resultados)
- [16. Conceptos del dominio relacionados](#16-conceptos-del-dominio-relacionados)
- [17. Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
- [18. Representación UML y contraste de precedentes](#18-representación-uml-y-contraste-de-precedentes)
- [19. Criterios de aceptación](#19-criterios-de-aceptación)
- [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)
- [21. Revisión formal y global](#21-revisión-formal-y-global)

---

## 1. Propósito

Obtener una determinación fundada de si una participación o trabajo de Instructor genera retribución en un alcance concreto, manteniendo consecuencias posibles, fundamento y límites diferenciados de sus registros o pagos posteriores.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Fuente decisoria directa | PRC-015 §9.31; §§1.11/5.7/8.41 contextuales |
| Requisito y regla de vínculo | RF-ECO-010 / RN-ECO-013 |
| Resultado | Procedencia confirmada para al menos una consecuencia, ausencia fundada para el alcance o conclusión limitada; impedimento y límites de conservación diferenciados |

Selección §26.376 y desarrollo §26.377. RF-ECO-010 exige vínculo contextual y separación económica, sin atribuirle el detalle íntegro de esta determinación.

## 3. Alcance

Una solicitud sobre una participación o trabajo inequívocamente identificado de Instructor, su Empresa/contexto, finalidad y alcance interpretables. No se deduce procedencia por la mera existencia de Instructor, por pertenecer a Empresa, por la participación general en Acta o por un Pago anterior. Puede tratar ActaInstructor, AlumnoActaInstructor, ActaPracticaInstructor u otra participación válida conforme a fuentes; no lista cerrada, Actor Instructor obligatorio o clase Retribucion creada por el nombre del objetivo.

La misma participación puede originar una o varias consecuencias retributivas según las condiciones aplicables. Se identifican sus posibles fundamentos sin tratarlos como obligaciones o registros ya existentes. Una referencia a un mismo hecho no lo multiplica y un antecedente económico no excluye automáticamente otra consecuencia legítima distinta. No se impone importe único ni unicidad por Instructor/Acta.

Se precisa qué se pregunta y en qué referencia temporal o supuesto: trabajo previsto, intervención realizada, condición cumplida o pendiente se interpretan según las reglas responsables. No se exige universalmente realización previa o Pago. Una posibilidad futura o un supuesto condicionado no se presenta como derecho actual incondicionado; su condición y alcance se conservan. La delimitación no permite suponer cumplidos los hechos pendientes.

Se identifican reglas obligatorias, condiciones económicas y fuentes pertinentes; los valores por defecto u orientativos de Configuracion se utilizan sólo dentro de sus límites y origen identificable. La configuración efectiva conserva su resolución vigente por Empresa y general; no crea una segunda entidad ni sustituye reglas obligatorias, acuerdos aplicables o valores históricos de hechos anteriores. No se inventan salarios, tarifas, mínimos, fórmulas, moneda, redondeos, contratos, aprobaciones, retenciones o reglas de nómina. No se declara verificada legislación laboral o tributaria externa ni se decide un derecho legal individual mediante este documento.

Para cada posible consecuencia se determina aplicabilidad antes de recuperar sus hechos protegidos. No aplicable, aplicabilidad desconocida, datos no recuperados, insuficiencia o contradicción mantienen significados distintos. Las condiciones se valoran conjuntamente según su fuente: una circunstancia desfavorable sólo excluye una consecuencia cuando las reglas lo establecen, y no anula automáticamente otras. No se copia una prioridad universal de exclusión de las consultas de disponibilidad o compatibilidad.

La síntesis distingue: procedencia de al menos una consecuencia suficientemente fundada, con las demás consecuencias y lagunas delimitadas; ausencia de retribución sustentada para todo el alcance; o conclusión limitada/indeterminada. La respuesta positiva no afirma que toda la retribución esté calculada o pagada. La negativa requiere cobertura suficiente de los posibles fundamentos relevantes y sus condiciones, sin causa positiva confirmada; no procede por un único dato desfavorable, cero iteraciones o falta de registros. Falta de cuantía no impide por sí sola responder sobre procedencia si la pregunta y las fuentes permiten ese alcance; cualquier importe comunicado requiere fundamento propio.

Fuera: crear o editar participación, reconocer o registrar una obligación, registrar/acreditar/aplicar Pago, generar ApunteContable/ApunteCausante, ajustar antecedentes, devolver, compensar, aprobar nómina, ejecutar transferencias, producir liquidaciones o cambiar reglas/configuración. PRC-015 §§8.42/9.32 conserva como frontera cuándo una retribución puede generar movimiento interno; esta determinación no lo ejecuta. No produce automáticamente derecho registrado, pago material o situación económica definitiva.

## 4. Actores

Gestor canónico de gestión ordinaria conforme a CU-000 §9.5 bis, con facultad específica sobre consulta, participación, contexto económico, referencias y respuesta. Instructor es sujeto funcional y económico; no se presume autoservicio o interacción directa. No se crean Responsable contable, autoridad laboral, banco o Administrador como Actores por las fuentes utilizadas.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita determinar si una participación o trabajo concreto de Instructor genera retribución, con propósito y alcance precisables, independientemente o desde otro contexto funcional.

## 6. Precondiciones

1. Identidad de acceso y contexto de gestión identificables.
2. Referencias iniciales de la participación/trabajo y finalidad solicitada.

No se exige procedencia, ausencia, cuantía completa, Pago u obligación previos como precondiciones. Autorización, correspondencia de identidad y suficiencia del contexto se comprueban en el flujo; realización previa sólo cuando las reglas del supuesto la exijan.

## 7. Flujo principal

1. El Gestor solicita la determinación retributiva.
2. El Sistema determina contexto y autorización específica sobre actuación y referencias.
3. El Gestor precisa participación/trabajo, propósito, Empresa/contexto, alcance y referencia temporal o supuesto pertinentes; el Sistema resuelve su interpretación sin fabricar hechos.
4. Identifica reglas, condiciones y configuración aplicables, con origen, límites y vigencia; identifica posibles consecuencias y cobertura del alcance.
5. Para cada posible consecuencia pendiente determina si resulta aplicable, no aplicable o de aplicabilidad indeterminada.
6. Para consecuencia aplicable recupera sólo hechos autorizados y comprueba si permiten valorar conjuntamente sus condiciones. Si son suficientes determina su procedencia o ausencia fundada en ese contexto; si no, delimita incertidumbre. No aplicabilidad e incertidumbre siguen A1/A2.
7. Relaciona conclusión, condiciones, hechos, fundamento y límites antes de pasar a la siguiente consecuencia, sin exigir registro persistente por iteración.
8. Fuera del recorrido sintetiza procedencia y cobertura: si hay al menos una consecuencia acreditada determina procedencia de ésta con límites del resto; en otro caso sólo afirma ausencia si está suficientemente sustentada para el alcance completo. Si tampoco puede hacerlo, delimita conclusión limitada/indeterminada.
9. Revalida identidad/contexto, vigencia y autorización de respuesta y atiende conservación exigible.
10. Comunica determinación, alcance, fundamento y límites permitidos, incluyendo los de conservación cuando correspondan, sin generar un registro económico o pago.

## 8. Flujos alternativos

**A1 — Consecuencia no aplicable (paso 5):** identificar significado y fundamento, no recuperar sus hechos protegidos como aplicables y no tratarlo como prueba positiva o negativa de toda la participación; relacionar y continuar.

**A2 — Aplicabilidad, hechos o cobertura limitados (pasos 4–6):** delimitar incertidumbre y seguir los otros aspectos interpretables. El desconocimiento no acredita que no haya retribución. Una circunstancia desfavorable no elimina otras posibles consecuencias sin regla responsable.

**A3 — Procedencia confirmada con otras lagunas (paso 8):** comunicar al menos la consecuencia suficientemente fundada, con su contexto/condiciones y las demás consecuencias limitadas. No declarar exhaustividad, cuantía completa, derecho actual incondicionado o pago si no están sustentados.

**A4 — Ausencia fundada (paso 8):** sólo cuando las fuentes y cobertura suficientes permiten concluir que no procede ninguna consecuencia en el alcance solicitado; no significa ausencia universal o perpetua de derechos.

**A5 — Determinación limitada (paso 8):** sin procedencia confirmada ni ausencia suficientemente fundada, comunicar lo conocido y lo no determinable. Cero consecuencias identificadas no basta para negar retribución.

**A6 — Inicio desde otro objetivo:** devolver resultado identificable dentro del acceso permitido; su continuación y revalidación son propias. No include/extend automático o ejecución de CU-025/026/027. Cambio esencial de participación, supuesto o alcance exige nueva delimitación, sin bucle de reintento impuesto.

## 9. Excepciones

**E1 — Facultad insuficiente:** impedir sin consultar hechos protegidos o atribuir ausencia de retribución al Instructor.

**E2 — Participación o alcance esenciales no interpretables:** comunicar impedimento sin sustituir la identidad, inventar trabajo, cuantía o supuesto alternativos.

**E3 — Fuentes no recuperadas, incoherentes o insuficientes:** delimitar la consecuencia y cobertura; una consecuencia independiente confirmada puede comunicarse con esos límites. No se niega por ello derecho o hecho económico fuera del alcance conocido.

**E4 — Respuesta sin vigencia o autorización suficientes tras revalidación:** impedir su presentación como actual/permitida; no repetir automáticamente o revelar información excluida.

**E5 — Conservación exigible parcial, fallida o indeterminada:** comunicar determinación material conocida y límites, sin finalización íntegra ficticia ni recalcularla como ausencia retributiva. No se presupone reversión, nuevo registro universal o recepción acreditada.

## 10. Postcondiciones

**Procedencia confirmada:** al menos una consecuencia vinculada y suficientemente fundada para el alcance y supuesto, con condiciones y lagunas restantes explícitas; ninguna obligación o pago creado por esta consulta.

**Ausencia fundada:** fuentes y cobertura sostienen que no procede retribución en el alcance comprobado, sin negar otros contextos, periodos o consecuencias ajenos.

**Resultado limitado/indeterminado:** conocimiento y límites preservados sin conclusión positiva o negativa ficticias.

**Conservación limitada:** resultado material conocido separado de conservación no satisfecha o indeterminada, sin afirmar cierre íntegro. **Impedimento:** motivo permitido y límites sin calificar improcedencia económica. En todos los casos se preservan participaciones, hechos económicos e histórico anteriores.

## 11. Reglas de negocio relacionadas

RN-ECO-013 exige vínculo retributivo con participación; RN-INS-001 conserva funciones contextuales. Reglas económicas vigentes distinguen consecuencia, obligación, Pago y ApunteContable; no se asume un derecho por Instructor/Empresa. RN-CFG-001/002/007 limitan configuración y preservan su efecto histórico cuando proceda. RN-SEG-001 y RN-AUD-001/002/003 conservan autorización y trazabilidad aplicables sin autorizar al Gestor a consultar Auditoria.

## 12. Requisitos funcionales relacionados

RF-ECO-010 respalda vínculo y diferenciación; PRC-015 §9.31 es fuente directa de la decisión. RF-ECO-001/002 y PRC-015 §§8.42/9.32 delimitan movimiento y causantes posteriores, sin ejecutarlos. RF-CFG-001/002 conserva configuración efectiva y valores históricos cuando proceda. Sin RF/RN nuevos equivalentes o atribución de un procedimiento salarial completo a estas fuentes.

## 13. Procesos relacionados

PRC-015 §§1.11/5.7/8.41/9.31 vincula participación, contexto y decisión retributiva. §§8.42/9.32 mantiene la frontera de movimiento interno. No se cierra la gestión integral de retribuciones ni se crea otro PRC. Los objetivos que registran participación conservan sus condiciones funcionales, sin consecuencia económica automática por el mero registro.

## 14. Auditoría y trazabilidad

Relacionar participación/trabajo, Empresa/contexto, propósito, referencia temporal o supuesto, reglas y fuentes, posibles consecuencias, conclusión y límites en la medida exigible. No imponer un registro por consulta o iteración, instantánea íntegra o ApunteCausante sin hecho contable. Histórico funcional independiente de Auditoria; sólo Administrador del Sistema puede consultar ésta. Conservar fundamento ordinario no equivale a consultar Auditoria.

## 15. Comunicaciones y resultados

Respuesta directa al Gestor o retorno permitido al contexto originador: procedencia confirmada, ausencia fundada o límites con alcance, condiciones, fundamento y referencia pertinentes. Conservación limitada e impedimento diferenciados. No envío externo, Notificacion, nómina o recepción acreditada obligatorios.

## 16. Conceptos del dominio relacionados

Instructor, participación/trabajo contextual, ActaInstructor, AlumnoActaInstructor, ActaPracticaInstructor u otra participación válida, consecuencia económica, Configuracion, Fecha pertinente y fundamento. DOM-003 §§11.8–11.10 conserva una o varias consecuencias por participación y separación de ApunteContable. Tipo jerárquico y extensible, sin catálogo nuevo de resultados, Grupo/Subgrupo o códigos retributivos históricos obligatorios.

## 17. Relaciones con otros casos de uso

CU-025 registra Pago, CU-026 obligación y CU-027 ajuste; aquí no se ejecutan. CU-046/047 registra participación en sus ámbitos; no acredita por sí sola retribución. CU-084 sintetiza economía de AlumnoActa y no se amplía para cubrir al Instructor. Sin include/extend confirmados. No se cambia contenido externo ni se exige actuación cuando el enlace de Documento externo permanece estable (§26.322).

## 18. Representación UML y contraste de precedentes

| Precedente revisado en selección §26.376 | Patrón pertinente | Decisión en esta unidad |
| --- | --- | --- |
| DA-024 §§1–3 / CU-025 | Controles previos y tratamiento contable condicionado al registro del Pago | Conservar autorización y límites; no copiar registro de Pago o alternativa contable |
| DA-026 §§1–3 / CU-027 | Nuevo ajuste y causantes distintos de interpretación económica posterior | No crear movimiento o corrección para emitir una determinación |
| DA-083 §§1–2 / CU-084 | Síntesis económica fundada, cobertura y límites sin crear hechos | Valorar posibles consecuencias antes de síntesis, manteniendo aquí sujeto Instructor y participación propia |

CU-026 §§1–2 registra una obligación nueva con origen y condiciones suficientes, objetivo distinto de la procedencia consultada. Contraste documental acotado, sin nueva inspección visual/XMI de todos los anteriores. Inventario-Fuentes-Historicas §10.6, H2-ECO-001, apoya vínculo de costes y trabajo, no importa pago_instructor como código obligatorio ni política salarial histórica.

**DA justificado:** aplicabilidad, condiciones conjuntas por posible consecuencia, relación de fundamento antes de continuar y síntesis de varias consecuencias. Procedencia confirmada puede coexistir con lagunas sobre otras; ausencia exige cobertura suficiente del alcance. El diagrama separa además impedimentos y límites de conservación. No Fork/Join o ejecución concurrente confirmados.

**DS no justificado en el alcance actual conforme a DS-000 §§5/6.1:** el recorrido identifica fuentes y valoración, pero no concreta intercambios entre responsabilidades cuya representación temporal añada claridad suficiente al CU/DA. Repetir las Actions como mensajes o crear una lifeline por Instructor, participación, regla o consecuencia no aporta por sí mismo esa colaboración. La ausencia de sistema externo no es el motivo del rechazo. Los precedentes económicos DA-024/026/083 no obligan a copiar su estructura o a crear DS; se reevaluará si se confirma una interacción adicional relevante, sin anticipar negociación, aprobación externa o integración técnica.

**Vista CU:** futura vista temática útil de economía y participación; no UCD individual obligatorio ni include/extend por compartir datos o preceder un registro económico.

**Use Case — Name:** Determinar si una participación de Instructor genera retribución

**Documentation exacta:**

> Permite al Gestor autorizado determinar con fundamento si una participación o trabajo identificado de Instructor genera retribución en un contexto y alcance interpretables, valorando las posibles consecuencias y sus condiciones sin presumir procedencia o ausencia por datos incompletos ni crear obligaciones, Pagos o movimientos contables.

**Association Gestor — Use Case, sin nombre — Documentation exacta:**

> El Gestor solicita determinar la procedencia retributiva de una participación de Instructor, precisa contexto y alcance y recibe la conclusión, fundamento y límites permitidos, sin solicitar por ello un pago o registro económico.

## 19. Criterios de aceptación

1. Gestor con facultad específica, sin permisos universales ni acceso protegido previo a autorización.
2. Identidad y naturaleza de la participación o trabajo, Empresa/contexto y alcance interpretables sin sustituciones automáticas.
3. Instructor o relación general con Empresa no acreditan por sí solos procedencia retributiva.
4. Una participación puede justificar varias consecuencias distintas sin imponer correspondencia uno a uno o duplicar el mismo hecho.
5. Trabajo previsto, realizado o condicionado conserva significado y referencia temporal; no se declara cumplida una condición pendiente.
6. Reglas obligatorias prevalecen sobre valores por defecto u orientativos; condiciones actuales no reescriben hechos históricos.
7. Aplicabilidad se determina antes de recuperar los hechos de cada consecuencia.
8. Consecuencia no aplicable no aporta prueba de retribución ni se consulta como aplicable; incertidumbre no significa ausencia.
9. Hechos insuficientes, acceso parcial, recuperación fallida o contradicción conservan límites.
10. Cada posible consecuencia se valora según el conjunto de sus condiciones, sin veto universal por un dato desfavorable.
11. Fundamento por consecuencia se relaciona antes de continuar y la síntesis queda fuera del bucle.
12. Al menos una consecuencia acreditada permite comunicar procedencia de ésta, manteniendo otras desconocidas o condicionadas visibles.
13. Ausencia de retribución necesita fundamento suficiente para todo el alcance y no se infiere de cero iteraciones o falta de registros.
14. Sin procedencia confirmada ni ausencia suficientemente fundada se comunica resultado limitado o indeterminado.
15. Cualquier importe comunicado está sustentado; falta de cuantía no obliga a negar procedencia si el alcance no exige calcularla.
16. No se inventan tarifas, fórmulas, monedas, mínimos, nóminas, aprobaciones o obligaciones documentales universales.
17. Revalidación de respuesta comprueba identidad/contexto, vigencia y autorización, sin garantía futura o reintento automático.
18. Conservación exigible puede satisfacerse sin nuevo registro; límites transversales no alteran la procedencia material conocida.
19. No se crean participaciones, obligaciones, Pagos, aplicaciones, movimientos contables, causantes, ajustes o transferencias.
20. Histórico funcional independiente de Auditoria; consulta de ésta sólo Administrador del Sistema y emisión distinta de recepción.

## 20. Cuestiones abiertas y estado funcional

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

Ausencia de una política o dato necesario durante una ejecución se expresa como límite y no se suple con regla inventada. Revisión formal/global completada en §26.380; comprobación final y primera consolidación realizadas en §26.381, sin implementación o detalle estructural. DC-031 pausado.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: determinación reconocible para participación/trabajo identificado; Gestor con facultad específica. Instructor es sujeto económico, sin Actor o permiso automáticos; sin secundarios inventados. |
| 7–10 | Conforme | CU §§3/17 diferencia determinar procedencia de registrar Pago CU-025, obligación CU-026, ajuste CU-027, participación CU-046/047 y síntesis de AlumnoActa CU-084. Una solicitud acotada, sin nómina o gestión económica integral. |
| 11–17 | Conforme | CU §§5–10: disparador y referencias iniciales sin procedencia, cuantía, Pago u obligación previa como precondiciones. Diez pasos, seis alternativas y cinco excepciones con procedencia, ausencia fundada, límites e impedimento diferenciados. |
| 18–21 | Conforme | PRC-015 §9.31 directo; RF-ECO-010/RN-ECO-013 respaldan vínculo sin atribuirles un procedimiento salarial completo. DOM-003 §§11.8–11.10 admite varias consecuencias y separa participación, consecuencia y ApunteContable. |
| 22–25 | Conforme | CU §§14–15 conserva fundamento exigible sin registro universal; histórico independiente de Auditoria, consultable ésta sólo por Administrador. Respuesta permitida con límites; emisión no acredita recepción. Fuentes referenciadas sin duplicación íntegra. |
| 26 | Conforme | CU §17 distingue relaciones funcionales y UML; retorno a otro contexto no ejecuta registro ni impone include/extend. |
| 27–28 | No aplicable | Sin include/extend confirmados. Compartir hechos o preceder un registro no los justifica. |
| 29–34 | Conforme | Sin relaciones ornamentales, implementación o dependencias de históricos para comprender el caso. Selección §26.376 y CU §18 mantienen contraste acotado de antecedentes, sin importar códigos o políticas salariales. |
| 35–39 | Conforme | CU §18 justifica DA por valoración progresiva y síntesis de consecuencias; DS evaluado sin colaboración adicional suficiente, no rechazado por ausencia de sistemas externos. Futura vista CU útil sin obligación numérica. |
| 40–42 | Conforme en alcance documental | Actor canónico, Use Case, Association y extremos cotejados con guía CU. Reutilización prevista sin duplicados. Materialización/contraste de futura vista temática CU pendientes, sin atribuirlos al DA ya contrastado. |
| 43 | No aplicable | CU nuevo antes de primera consolidación; no se modifica comportamiento de casos consolidados o sus derivados. |
| 44–48 | Conforme | Índices, rutas y términos coordinados. Estado 0.1 En revisión previo a primera consolidación; sin pendientes esenciales conocidos del alcance. Falta de una condición necesaria en ejecución produce límite, no regla inventada. |

**Balance:** 45 conformes y tres no aplicables de 48, con alcance documental expreso de futura vista CU.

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
