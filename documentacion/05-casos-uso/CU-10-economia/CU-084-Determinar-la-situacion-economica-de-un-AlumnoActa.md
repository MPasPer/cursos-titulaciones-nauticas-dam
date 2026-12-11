# CU-084 — Determinar la situación económica de un AlumnoActa

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-084 — Determinar la situación económica de un AlumnoActa |
| **Identificador** | CU-084 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-22 |
| **Última revisión** | 2026-10-22 |
| **Descripción** | Permite al Gestor autorizado determinar la situación económica de un AlumnoActa a partir de obligaciones, Pagos, aplicaciones y demás hechos pertinentes, conservando fundamento, alcance y límites sin crear movimientos, sustituir el histórico o modificar la situación académica. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · PRC-015 · CU-024/025/026/027/028/029 · CU-020 · CU-084 · DA-083 |
| **Dependencias** | RF-ECO-005 · RN-ECO-005/006/007/008 · RN-ALU-012 · RN-SEG-001 · RN-AUD-001/002 · RN-CFG-009 |
| **Palabras clave** | AlumnoActa, situación económica, hechos, obligación, Pago, síntesis, límites, histórico |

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
- [18. Representación UML canónica](#18-representación-uml-canónica)
- [19. Criterios de aceptación](#19-criterios-de-aceptación)
- [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)
- [21. Revisión formal y global](#21-revisión-formal-y-global)

---

## 1. Propósito

Obtener una interpretación económica de una participación AlumnoActa existente a partir de los hechos pertinentes, sin necesitar registrar un nuevo Pago o movimiento para solicitarla. La síntesis puede contener varios aspectos económicos y límites; no se reduce obligatoriamente a una etiqueta o saldo universal.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Proceso relacionado | PRC-015 |
| Requisito nuclear | RF-ECO-005 |
| Origen | Inventario §26.323; inicio §26.324 |
| Resultado | Síntesis fundada, síntesis limitada/indeterminada o impedimento; límites de conservación diferenciados |

## 3. Alcance

Un AlumnoActa identificable y un alcance contextual/temporal interpretable. Recuperar obligaciones, Pagos acreditados o con la situación de comprobación realmente conservada, aplicaciones PagoObligacion, ajustes, devoluciones, compensaciones y demás hechos aplicables; distinguir obligaciones, hechos, aplicación, evidencia, circuito interno/externo y situación resultante. No síntesis económica global de Persona, Empresa o todas las Actas.

Interpretar progresivamente componentes pertinentes y después su conjunto. Componente significa unidad funcional necesaria para la síntesis —por ejemplo, obligación y sus hechos relacionados—, no nueva clase, tabla o agregado físico. El recorrido no exige un componente por apunte, ni multiplica un Pago compartido al aparecer relacionado con varias obligaciones. Las aplicaciones y alcances reales evitan atribuir íntegramente el mismo hecho a varios destinos. Hechos no aplicados o sin correspondencia suficiente no satisfacen obligaciones por su mera existencia.

Suficiencia de conjunto, pertenencia, reglas, Fechas y cobertura deben poder sustentarse. Datos ausentes, recuperación fallida, hechos contradictorios o clasificación sin significado suficiente no acreditan deuda cero o situación completa. Un ámbito completo sin obligaciones exigibles puede sustentar una conclusión apropiada cuando las reglas lo permiten; el conjunto vacío por sí solo no basta.

Tipo clasifica dimensiones distintas cuando procede: situación del AlumnoActa, obligación, validación del Pago y aplicación no son una rama universal. DOM-004 §9.4 e IFH H2-ALU-002 son contraste: no se importa fórmula total menos pagado, etiquetas históricas o lista cerrada como reglas actuales. No sumar monedas/contextos incompatibles, inventar conversiones, redondeos, tolerancias, importes o políticas. No determinar exención por falta de Pago ni crear Pago ficticio.

Fuera: alta/corrección de hechos, aplicación de Pago, ajustes/devoluciones/compensaciones, acreditación de evidencia externa, cobro/transferencia, contabilidad nueva, emisión de informes/exportaciones, edición manual de Estado económico, situación académica, cierre de Acta u otorgamiento de Titulo. No versión física, instantánea o Estado persistente nuevo obligatorios.

## 4. Actores

Gestor canónico según CU-000 §9.5 bis, con autorización efectiva para determinar la situación de un AlumnoActa y acceder a los hechos económicos pertinentes dentro del ámbito permitido. No se crea Responsable contable o Actor Alumno por ser el sujeto, ni se concede acceso universal a información económica o Auditoria.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita conocer la situación económica derivada de un AlumnoActa en un alcance pertinente, sin proponer un movimiento económico nuevo. Puede iniciarse desde su contexto de gestión sin ampliar permisos por la vía de entrada.

## 6. Precondiciones

1. Identidad de acceso y contexto de gestión identificables.
2. Referencia suficiente a una participación AlumnoActa y alcance solicitado.
3. Reglas y fuentes pertinentes identificables para iniciar la valoración.

Existencia, autorización, suficiencia de hechos y reglas se comprueban durante el flujo; no se presupone que todos los hechos existan, estén acreditados o permitan una conclusión íntegra.

## 7. Flujo principal

1. El Gestor solicita la síntesis e identifica AlumnoActa.
2. El Sistema determina contexto y autorización para actuación y ámbito económico.
3. El Gestor precisa el alcance pertinente; el Sistema recupera participación y contexto e interpreta su delimitación.
4. Recupera hechos y reglas aplicables y valora si la base permite interpretar los componentes pertinentes.
5. Prepara el recorrido de ese conjunto sin crear hechos o componentes persistentes.
6. Mientras queden componentes, identifica el siguiente y valora sus obligaciones, hechos relacionados, aplicaciones, condiciones y reglas.
7. Si puede interpretarlo con fundamento, incorpora su conclusión y fundamento; si no, incorpora parte conocida y límites expresos. Cada componente se incorpora una vez al recorrido, sin duplicar atribuciones de un mismo hecho.
8. Reúne los componentes y valora conjuntamente alcance, coherencia, cobertura y reglas, sin asumir que conclusiones parciales resuelven el total.
9. Prepara síntesis fundada o delimitación de información conocida y límites.
10. Revalida autorización, contexto y vigencia suficiente de la respuesta antes de presentarla.
11. Conserva fundamento, alcance, referencia pertinente de hechos y trazabilidad realmente exigibles, sin reemplazar el histórico económico.
12. Comprueba esa conservación y comunica resultado y alcance autorizado, o los límites conocidos de conservación.

## 8. Flujos alternativos

**A1 — Base insuficiente (paso 4):** delimitar información disponible y límites sin afirmar vacío, deuda cero o satisfacción; no recorrer componentes que no pueden identificarse suficientemente.

**A2 — Componente limitado (paso 7):** conservar parte interpretable y causa/límite, continuar con componentes identificados y trasladar los límites a la síntesis conjunta; no convertir indeterminación material en importe cero.

**A3 — Conclusión conjunta limitada (paso 8):** comunicar parte conocida y límites del conjunto aunque existan componentes fundados. Una conclusión global sólo se considera fundada si la cobertura e información material son suficientes para ese alcance.

**A4 — Sin obligaciones o componentes (pasos 5–8):** el recorrido puede no iterar; valorar cobertura y reglas igualmente. No se fabrica obligación o Pago para recorrer el diagrama.

**A5 — Trazabilidad no exigible:** obligaciones de conservación satisfechas sin crear otro registro cuando no existe exigencia adicional. No Auditoria recursiva universal.

**A6 — Hechos externos:** incluir sólo significado y fundamento efectivamente conservados; Pago externo no equivale a ingreso interno, y la síntesis no realiza su acreditación.

## 9. Excepciones

**E1:** autorización inicial insuficiente: impedir sin revelar información protegida.

**E2:** AlumnoActa o alcance esencial no interpretables: impedir sin seleccionar otra participación silenciosamente.

**E3:** hechos o reglas insuficientes, contradictorios o recuperación limitada: delimitar alcance conocido; no inventar políticas, hechos o conclusión completa.

**E4:** autorización o contexto dejan de permitir respuesta vigente y protegida al revalidar: no presentar la síntesis preparada como actual o autorizada; comunicar impedimento permitido. No bucle automático de recálculo.

**E5:** conservación exigible parcial/fallida/indeterminada: comunicar alcance conocido y obligación no satisfecha sin afirmar finalización íntegra, repetir actuación o suponer rollback. No invalida retroactivamente hechos económicos recuperados. Fallo de comunicación no demuestra recepción ni borra conservación válida.

## 10. Postcondiciones

**Síntesis fundada:** resultado sustentado en hechos, reglas, ámbito y cobertura suficientes, con fundamento exigible conservado.

**Síntesis limitada/indeterminada:** parte conocida y límites explícitos, sin afirmar situación económica completa.

**Impedimento:** no se presenta información fuera de autorización o una síntesis de otra participación/contexto.

**Conservación limitada:** límites de la responsabilidad no satisfecha conocidos; sin éxito íntegro ficticio o reescritura de hechos. Ningún desenlace crea Pago, obligación, aplicación, movimiento o cambio académico.

## 11. Reglas de negocio relacionadas

RN-ECO-005/006/007/008: aplicaciones, parcialidad, situación económica separada e histórico; RN-ALU-012: separación de síntesis académica; RN-SEG-001: autorización; RN-AUD-001/002: fundamento/histórico y trazabilidad exigibles; RN-CFG-009: selección contextual de Tipo. No nuevas reglas económicas deducidas de ejemplos.

## 12. Requisitos funcionales relacionados

RF-ECO-005 sustenta síntesis desde conjunto de hechos; RF-ECO-004 delimita aplicación y RF-ECO-009 el Pago externo. Los restantes RF económicos sustentan hechos de entrada en sus objetivos responsables, sin que esta síntesis los ejecute.

## 13. Procesos relacionados

PRC-015 §§1.5/8.22/9.17 determina situación derivada del conjunto; la actuación concreta no absorbe el macroproceso económico. PRC-015 §9.19 mantiene acreditación de evidencia en PRC-013. No nuevo PRC requerido.

## 14. Auditoría y trazabilidad

Referenciar hechos, alcance, fundamentos, momento pertinente y límites necesarios conforme a exigencias aplicables, sin copia íntegra de todo el histórico, timestamp convertido en Fecha funcional o nueva clase persistente. Auditoria complementa y no sustituye los hechos. Consultarla sigue reservada al Administrador del Sistema; Gestor no recibe ese permiso por sintetizar economía.

## 15. Comunicaciones y resultados

Respuesta distingue conclusión fundada, información limitada, impedimento y límites de conservación. Sin certificación de pago, envío externo o informe/exportación universal. Se mantienen diferenciadas satisfacción de obligación, validación de Pago y situación conjunta. Impago o satisfacción no cambian automáticamente situación académica; sólo otra regla expresa podría fundamentar otra actuación responsable.

## 16. Conceptos del dominio relacionados

AlumnoActa, ObligacionEconomica, Pago, PagoObligacion, ajuste, devolución, compensación, ApunteContable/ApunteCausante como antecedentes cuando correspondan, Tipo, Estado y Fecha. Hechos del circuito externo pueden ser pertinentes aunque no exista ApunteContable. Sin nuevas clases o agregados técnicos.

## 17. Relaciones con otros casos de uso

CU-024 aplica Pago y valora efecto de esa actuación; CU-025–029 registran hechos distintos. CU-084 no necesita producir otro hecho para sintetizar los existentes. CU-020 conserva síntesis académica y CU-021 cierre general. No include/extend/generalización nuevos por compartir datos o secuencia.

## 18. Representación UML canónica

**Use Case — Name:** Determinar la situación económica de un AlumnoActa

**Documentation exacta:**

> Permite al Gestor autorizado determinar la situación económica de un AlumnoActa a partir de obligaciones, Pagos, aplicaciones y demás hechos pertinentes, conservando fundamento, alcance y límites sin crear movimientos, sustituir el histórico o modificar la situación académica.

**Actor:** Gestor canónico de §4.

**Association:** Gestor — Determinar la situación económica de un AlumnoActa, sin nombre visible.

**Documentation exacta:**

> El Gestor identifica el AlumnoActa y el alcance pertinente de la solicitud y recibe la síntesis económica fundada, sus límites o el impedimento dentro de su autorización efectiva.

[DA-083](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-083-Determinar-la-situacion-economica-de-un-AlumnoActa.md) justificado por interpretación por componentes, síntesis conjunta y límites, autorización/revalidación y conservación exigible. DS evaluado según DS-000 §§5/6.1: el recorrido iterativo ya se aclara en DA; no hay colaboración temporal adicional suficientemente definida que justifique lifelines o mensajes nuevos. Sin DS reservado; reevaluar si cambia la interacción, sin servicio contable ficticio.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-084-Implementacion-Visual-Paradigm.md`). Futura vista temática útil; no UCD individual impuesto.

## 19. Criterios de aceptación

1. Una participación y alcance autorizados, no síntesis universal de Persona.
2. Conjunto de hechos y reglas sin depender sólo de último Pago/Estado/Apunte.
3. Interpretación por componentes sin doble atribución de hechos o sumas incompatibles.
4. Límites individuales trasladados a síntesis; vacío no equivale a cero/satisfacción.
5. Clasificación contextual sin fórmula o catálogo histórico importado.
6. Revalidación antes de comunicar información económica.
7. Conservación sólo exigible y límites reales diferenciados.
8. Histórico preservado, sin producir hechos nuevos o situación académica.
9. Fuente/guía coordinadas y contraste material cerrado §26.325.
10. Revisión formal/global completada §26.326; fase En revisión guardada antes de primera consolidación.

## 20. Cuestiones abiertas y estado funcional

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.327 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.325. Sin pendientes esenciales conocidos; fase diferenciada que debe guardarse antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste:**

**0.1 — En elaboración.** Comprobación documental inicial realizada; construcción/contraste visual y XMI del DA cerrados (§26.325); revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18 pendientes. Primera consolidación requiere fase En revisión guardada. Futura vista CU y contraste independientes; modelo DA construido y contrastado; elementos CU no declarados materializados.

**Contraste material cerrado 2026-10-22 (§26.325).** Inspeccionados visualmente **DA-083 — Determinar la situación económica de un AlumnoActa.jpg** y estructuralmente **fav(7).xmi** frente a fuente y guía. Coinciden **35 nodos, dos particiones, 42 flujos, ocho decisiones, cinco Merge y 16 guardas**. Nombres, tipos y marcadores de decisión/convergencia, pertenencias, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos conformes. Documentation de Fin comprobada en XMI sin exigir su visibilidad en imagen.

Imagen legible: preparación y continuación confluyen en N11; N12 controla componentes pendientes; interpretación fundada y limitada confluyen en N18, se incorporan en N19 y vuelven a N11. El bucle es funcional, sin Fork/Join ni reintento automático de operación fallida. N23 reúne insuficiencia de base y de síntesis conjunta; N25 reúne respuesta fundada/limitada antes de revalidar; N32 reúne tres impedimentos. Cada Action tiene una entrada y una salida; tres comunicaciones terminales llegan a Fin. Cruces con puentes diferenciados de conexiones. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Se conserva síntesis desde hechos aplicables, con límites individuales y conjuntos, sin producir movimientos, sustituir el histórico o modificar situación académica. La insuficiencia de conservación exigible tiene respuesta propia; no se convierte en satisfacción económica o pérdida de los hechos recuperados. Sin cambios funcionales nuevos ni DS adicional.

CU-084, DA-083 y guía DA mantienen **0.1 — En elaboración**. Pendientes revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión guardada antes de primera consolidación. Guía CU mantiene materialización/contraste futuro en vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: síntesis individual autónoma, Gestor canónico y autorización por actuación, participación y hechos; sin Responsable contable o Alumno como actor artificial. |
| 7–10 | Conforme | CU §§2–3/17 distingue síntesis de producir hechos CU-024–029, situación académica CU-020 y cierre CU-021; una participación, sin informe económico global. |
| 11–17 | Conforme | CU §§5–10: inicio, condiciones previas, recorrido por componentes y síntesis conjunta; seis alternativas y cinco excepciones con postcondiciones de fundamento, límites, impedimento y conservación. |
| 18–21 | Conforme | RF-ECO-005, RN-ECO-005/006/007/008, DOM-003 §§11.15/11.16 y PRC-015 §§1.5/8.22/9.17 sustentan hechos, parcialidad, síntesis e histórico; proceso distinto del CU concreto. |
| 22–25 | Conforme | CU §§11–16: histórico independiente de Auditoria, respuesta autorizada y alcance/límites, sin copiar fuentes completas ni generar hechos o conclusiones académicas. |
| 26 | Conforme | CU §17 separa relaciones funcionales de relaciones UML; compartir hechos no exige dependencias de ejecución. |
| 27–28 | No aplicable | Sin include/extend confirmados; ausencia justificada sin conexiones por secuencia o datos comunes. |
| 29–34 | Conforme | Sin tecnología, fórmulas o algoritmos anticipados; IFH H2-ALU-002 y DOM-004 §9.4 son contraste, sin copiar fórmula histórica o rama universal Estados de Pago. |
| 35–39 | Conforme | CU §18: futura vista CU útil, DA justificado por progresión y límites y DS evaluado sin colaboración temporal adicional suficiente. |
| 40–42 | Conforme en alcance documental | Actor Gestor, Use Case y Association con Documentation concordantes con guía CU; reutilización material/contraste de futura vista pendientes expresos e independientes del XMI DA. |
| 43 | No aplicable | Primera consolidación de un CU nuevo, sin modificación de CU ya consolidado. |
| 44–48 | Conforme | Índice y estado coordinados, terminología estable y sin pendiente esencial conocido dentro del alcance; evolución conserva identidad y responsabilidad. |

**Balance:** 48 criterios, 45 conformes y tres no aplicables (27/28/43).

**Fuentes contrastadas:** RF-ECO-005 y fronteras RF-ECO-004/009; RN-ECO-005/006/007/008, RN-ALU-012, RN-SEG-001, RN-AUD-001/002 y RN-CFG-009; DOM-003 §§11.15/11.16, PRC-015 §§1.5/8.22/9.17/9.19. DOM-004 §9.4 e IFH H2-ALU-002 contrastados sin adoptar fórmula o taxonomía histórica como regla vigente. Frontera CU-024 leída y objetivos CU-025–029/CU-020/CU-021 diferenciados. CU-000 §§9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin nuevo RF/RN o cierre global implícito de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: autorizado/impedido, alcance no interpretable, base insuficiente, conjunto sin componentes, componente fundado/limitado, límites trasladados al conjunto, conclusión fundada/limitada, hecho externo o compartido, revalidación insuficiente y conservación exigible/no exigible/insuficiente. Sin contradicción esencial conocida; no se declara auditoría universal de rutas históricas o enlaces externos ajenos al conjunto.

**Revisión formal y global 2026-10-22 (§26.326):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.325; no se requieren cambios de nombres, Documentation, guardas o conexiones.

CU-084, DA-083 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-22 (§26.327):** CU-084, DA-083 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.326), contraste material cerrado (§26.325) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados, sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Gestor** bajo autorización efectiva para actuación, AlumnoActa y hechos económicos pertinentes. Síntesis desde el conjunto de hechos con interpretación por componentes, valoración conjunta, alcance y límites, sin crear movimientos, sustituir el histórico o modificar situación académica. Se mantienen 35 nodos, dos particiones, 42 flujos y 16 guardas, ocho decisiones y cinco Merge. Sin cambios de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. CU-024–029 conservan producción/aplicación de hechos económicos; CU-020 mantiene síntesis académica y CU-021 cierre general. La consulta de Auditoria sigue exclusiva del Administrador del Sistema y la precisión §26.322 sobre documento externo con enlace estable permanece intacta.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RF-ECO-005, RN-ECO-005/006/007/008, RN-ALU-012, PRC-015 §§1.5/8.22/9.17, DOM-003 §§11.15/11.16 y fronteras de CU-024–029/CU-020/CU-021 permanecen compatibles. DOM-004 §9.4 e IFH H2-ALU-002 utilizados como contraste sin fórmula o taxonomía histórica obligatorias. Componentes incorporados sin doble atribución, límites trasladados al conjunto y vacío sin satisfacción automática. Respuesta vigente/autorizada, conservación sólo exigible y límites reales sin crear hechos, rollback supuesto o sincronización técnica. Sin contradicción esencial conocida; fuentes, cabeceras, índices y guías coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.
