# CU-044 — Determinar una visión agregada de los Resultados de comunicación

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-044 — Determinar una visión agregada de los Resultados de comunicación |
| **Identificador** | CU-044 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-09 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Usuario autorizado obtener una visión conjunta sustentada de los Resultados individuales de una Notificacion, precisando ámbito, cobertura y límites sin sustituirlos ni presentar un alcance menor como totalidad. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-040 · CU-041 · CU-042 · CU-043 · CU-044 · DA-043 |
| **Dependencias** | PRC-014 §§7.6/8.35–8.37/9.34–9.35 · RF-NOT-005/007 · RN-NOT-005/009/011 · DOM-003 §§10.10–10.11 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | visión agregada, ámbito, cobertura, resultados individuales, fundamentos, límites, histórico, Tipo |

---

## Índice

- [Revisión acotada de ámbito — 2026-11-19](#revisión-acotada-de-ámbito--2026-11-19)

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

Obtener una visión conjunta interpretable de los Resultados individuales de una Notificacion cuando resulte necesaria, mostrando ámbito, cobertura, diversidad y límites sin perder la información individual.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actor principal | Usuario autorizado para conocer la visión y conservar la información exigible en su ámbito |
| Actores secundarios | Ninguno obligatorio confirmado en esta solicitud |
| Resultados | Visión y alcance comunicados con conservación exigible satisfecha; límites de conservación; solicitud impedida |

Selección en inventario §26.84 e inicio §26.85. PRC-014 §§8.35/9.34 respalda visión general derivada de Resultados individuales sin sustituirlos. La solicitud por Usuario se deriva de actuaciones autorizadas de §7.6; no se atribuye una interfaz literal al proceso ni Actor Gestor o Administrador exclusivo. No se crea un caso por cada canal, valor o combinación de Resultados.

## 2. Alcance y fronteras

**Ámbito de Usuario:** la autorización efectiva debe cubrir la actuación concreta, la Empresa y el alcance solicitado. Habilitar una función en Configuracion no concede permiso ni extiende el acceso a otra Empresa. La participación en este objetivo no da acceso general al registro de Persona ni permite delimitar libremente mensajes o destinatarios; se mantienen las condiciones e indicaciones del Gestor y las reglas responsables. La condición de destinatario o titular tampoco sustituye la autorización.

La visión agregada utiliza exclusivamente el ámbito autorizado y presenta cobertura y límites sin revelar identidades, recuentos o hechos protegidos. Obtener un agregado no habilita mantener Personas, modificar comunicaciones o acceder a Auditoria.

Incluye identificar Notificacion y ámbito, comprobar autorización, precisar conjunto solicitado y utilidad de la visión, recuperar Resultados individuales y contexto pertinente, valorar cobertura e interpretabilidad, determinar una visión sustentada del ámbito solicitado o de alcance menor admisible, o precisar límites de síntesis; resolver y cumplir conservación/trazabilidad exigibles y comunicar el alcance real.

**Ámbito solicitado:** pertenece a una Notificacion identificable y distingue la totalidad de sus destinatarios de un subconjunto legítimo. Cada NotificacionDestinatario mantiene identidad, único destinatario y referencia a su Notificacion. No fusionar por Persona, canal o igualdad de etiqueta. Solicitar visión del subconjunto no autoriza presentarlo como totalidad; una visión que cubre todo el ámbito solicitado puede seguir siendo parcial respecto de la Notificacion. La solicitud identifica propósito y alcance sin exigir un nuevo campo persistente.

Autorización se comprueba para el alcance requerido. Restricciones no permiten revelar o inferir información individual fuera del ámbito permitido. Si se solicita un ámbito no autorizado, impedir esa solicitud; no convertir silenciosamente la parte visible en el conjunto autorizado completo. La reformulación admisible constituye otro alcance explícito, no una autorización implícita. Contexto suficientemente identificable no exige que todos los Resultados estén ya determinados. Ámbito esencial no identificable impide iniciar valoración; lagunas de información dentro de ámbito identificable pueden expresarse como límites.

**Cobertura y conocimiento:** precisar qué contextos individuales corresponden al ámbito y qué información se ha considerado. Ausencia de Resultado no es fallo, y registro individual no prueba Resultado final. Diferenciar recorrido conocido como abierto, conclusión desconocida, recorrido concluido sin Resultado suficientemente determinable y Resultado sustentado según CU-043. Estado individual, resultado de intento, entrega, lectura, confirmación y Resultado vigente/consolidado mantienen significados propios. No inferir éxito desde generación, programación, inicio o ausencia de error conocido.

Una visión descriptiva puede ser suficientemente sustentada aunque refleje diversidad, Resultados todavía ausentes o límites individuales conocidos. Su suficiencia se refiere a lo que afirma con su alcance explícito, no a que todos los recorridos hayan concluido. Si el propósito exige una conclusión que no puede sustentarse, no sustituirla silenciosamente por otra: valorar una visión de alcance menor sólo si resulta útil y admisible según reglas y expresar la diferencia. No descartar destinatarios con lagunas para fabricar totalidad de los valores conocidos. Cobertura no establecida no se presenta como completa; desconocimiento no se convierte en inexistencia de destinatarios.

**Síntesis:** derivar de Resultados individuales y fundamentos interpretables. PRC-014 §§8.35/9.34 prohíbe sustituirlos y equiparar un éxito o fallo individual a éxito o fallo total. No exige un único valor agregado. Una descripción sustentada de diversidad y límites puede satisfacer el objetivo sin clasificación única. Coincidencia de etiquetas no implica equivalencia entre significados, canales, contexto o reglas.

Las fuentes no establecen fórmula universal de mayoría, peor Resultado, último Resultado, ponderación o prioridad de canal. No se inventan esas reglas ni porcentajes con denominador incompleto. Cuando una regla responsable permita una conclusión o clasificación concreta se aplica con fundamentos suficientes y significado explícito. Si no puede interpretarse una regla esencial, precisar límites; una descripción de lo conocido sólo se presenta como visión admisible si conserva su utilidad y alcance. No forzar conclusión individual, ejecutar CU-043 por cada destinatario o esperar indefinidamente evidencia futura para rellenar un agregado.

**Tres alcances de valoración:** visión suficientemente sustentada del ámbito solicitado; visión admisible de alcance menor explícito; y límites que impiden afirmar una visión útil sustentada. La segunda no equivale automáticamente a Resultado general definitivo y la tercera no es una etiqueta de fallo total. Una visión del ámbito completo tampoco constituye por sí sola conclusión definitiva de todos los recorridos: su significado, vigencia y limitaciones se mantienen explícitos.

**Estado general y Tipo:** RF-NOT-007/RN-NOT-011/DOM-003 §10.10 mantienen estado general de Notificacion distinto de estado y Resultado individuales. Este CU no modifica ese estado automáticamente. RF-NOT-005/RN-NOT-005/DOM-003 §10.11 mantiene estado individual exactamente un Tipo y Resultado opcional; no lo sobrescribe o sustituye mediante síntesis. No crea clase ResultadoAgregado, entidad de evaluación o atributo obligatorio.

Tipo mantiene apartados semánticos y hojas admisibles diferenciados para estado general, estados y Resultados individuales, canales y significados de Fecha. Si se justifica una clasificación de la visión agregada, identificar su apartado responsable y hojas propias admisibles, sin reutilizar indiscriminadamente etiquetas individuales o imponer ahora un catálogo rígido. Opciones futuras compatibles podrán añadirse sin código por cada hoja; una etiqueta nueva no aporta automáticamente reglas para combinar significados nuevos ni capacidades técnicas del canal.

**Vigencia e histórico:** identificar información y momento funcional que sustenta la visión cuando sea pertinente. Un valor individual anterior no se presenta como recién comprobado si no se ha verificado; un cambio relevante de contexto no se descarta por mantener la etiqueta. No reinterpretar hechos anteriores desde contactos, preferencias, Plantilla, Configuracion, Tipo o reglas modificados. Información posterior legítima puede producir otra visión sustentada sin borrar interpretación anterior cuando deba conservarse. Fechas funcionales pertinentes conservan significado y precisión conocida mediante Fecha/Tipo, sin timestamp técnico obligatorio.

**Conservación exigible:** resolver qué alcance, fundamentos, contexto temporal y trazabilidad de la solicitud deben conservarse según reglas. No toda consulta exige materializar o historizar un nuevo agregado. Cuando no sea exigible conservar un valor agregado, su ausencia no es fallo: cumplir las obligaciones aplicables, incluida trazabilidad cuando corresponda. Si no puede establecerse qué conservación esencial es exigible, comunicar ese límite y no afirmar cumplimiento. No fabricar otra determinación histórica ante reiteración del mismo ámbito, fundamento y alcance.

La conservación individual permanece íntegra; obtener la visión no modifica Resultados o hechos de sus destinatarios. Si se exige conservar fundamentos o visión, comprobar el conjunto esencial; cálculo sustentado no acredita conservación completa. Fallo, parcialidad o indeterminación esencial se comunica con alcance real sin eliminar información válida. Conservar completamente un límite de conocimiento no acredita conclusión agregada. Auditoria complementa información funcional y no la sustituye; incidencia al comunicar no borra lo ya conservado. Sin transacción, rollback o nueva clase obligatorios.

**Fronteras:** CU-040 realiza intento inicial o reintento solicitado, CU-041 evalúa procedencia, CU-042 registra información posterior y CU-043 determina Resultado final individual o conserva su alcance. CU-044 utiliza información disponible sin invocarlos obligatoriamente ni registrar por sí mismo hecho externo nuevo. No añadir include/extend por contexto compartido o secuencia temporal.

Quedan fuera búsqueda/listado general de comunicaciones, agregación entre Notificaciones, estadísticas de campañas, generación, programación, actualización/cancelación pendiente, ejecución o evaluación de intentos, coordinación automática, modificación de reglas y perfiles, y cambio automático del estado general. No se declara cubierto todo PRC-014.

## 3. Disparador y precondiciones

**Disparador:** Usuario solicita una visión conjunta de Resultados de una Notificacion, indicando alcance y utilidad cuando sean necesarios para interpretarla.

Referencia inicial y acceso permiten identificar contexto. Autorización, ámbito suficiente, cobertura, fundamentos y conservación se comprueban durante flujo; no se presuponen por solicitar. No se exige que todos los recorridos hayan concluido, que todos tengan Resultado o que ya exista agregado persistente.

## 4. Flujo principal

1. Usuario solicita visión agregada.
2. Sistema identifica Notificacion y ámbito inicial y comprueba autorización de solicitud.
3. Sistema precisa ámbito solicitado y comprueba suficiencia de contexto esencial.
4. Sistema recupera Resultados individuales y antecedentes pertinentes y valora cobertura, vigencia y reglas de síntesis.
5. Si puede sustentar la visión solicitada, la determina con sus fundamentos y límites explícitos.
6. Si no puede, valora una visión de alcance menor admisible; la determina cuando esté sustentada o precisa límites que impiden síntesis útil.
7. Sistema precisa conservación y trazabilidad exigibles y las satisface dentro del alcance aplicable, sin modificar información individual.
8. Sistema comprueba cumplimiento de conservación exigible y comunica visión/alcance o límites de conservación.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Solicitud no autorizada o contexto esencial no identificable | Impedir solicitud y conservar motivo/trazabilidad dentro del alcance permitido |
| Ámbito solicitado cubierto y visión sustentada | Determinar visión con fundamentos; no confundir cobertura del subconjunto con totalidad |
| Diversidad o Resultados ausentes conocidos compatibles con visión descriptiva | Mostrar diferencias y límites si satisfacen finalidad y reglas, sin forzar valor único |
| Visión solicitada insuficientemente sustentada y alcance menor útil admisible | Determinar ese alcance menor, mostrando diferencia, cobertura y límites |
| Sin visión solicitada ni de alcance menor suficientemente sustentables | Precisar qué no puede afirmarse; no fabricar fallo o éxito total |
| Valor anterior o información de vigencia insuficiente | Mostrar alcance histórico verificable o límite actual sin afirmar comprobación reciente |
| Reiteración del mismo ámbito y fundamento | No crear nuevo hecho ficticio; cumplir trazabilidad exigible |
| Sin obligación de materializar un agregado | Satisfacer obligaciones aplicables sin imponer persistencia del valor |
| Conservación exigible no interpretable, fallida, parcial o indeterminada | Comunicar alcance real y límite sin afirmar cumplimiento completo |

Cobertura incompleta, conocimiento insuficiente y fallo de conservación son situaciones distintas. No concluir recorridos ni acceder a información no autorizada para eliminar un límite.

## 6. Postcondiciones e histórico

**Visión y alcance comunicados con conservación exigible satisfecha:** se informa visión sustentada del ámbito solicitado, visión admisible de alcance menor o límites de síntesis, diferenciados. Se han cumplido obligaciones de conservación aplicables, sin exigir un nuevo agregado persistente cuando no corresponda.

**Límites de conservación:** se comunica visión o límites conocidos con alcance real de lo conservado y sus restricciones; no se afirma cumplimiento íntegro.

**Solicitud impedida:** no se determina visión ficticia; motivo y trazabilidad dentro del alcance permitido. Impedir acceso no acredita fallo de la comunicación externa.

Resultados individuales e información histórica siguen preservados. No se ha realizado otro intento, registrado un hecho externo nuevo, determinado Resultado individual nuevo ni modificado automáticamente el estado general.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| PRC-014 §§8.35/9.34 | Visión general cuando resulte necesaria, derivada sin sustituir Resultados individuales |
| PRC-014 §§8.36–8.37/9.35 | Interpretabilidad histórica de información individual |
| PRC-014 §7.6 | Actor derivado de actuaciones autorizadas de Usuario |
| RF-NOT-005; RN-NOT-005/009; DOM-003 §10.11 | Resultados individuales, estado e histórico preservados |
| RF-NOT-007; RN-NOT-011; DOM-003 §10.10 | Estado general distinto; no algoritmo agregado obligatorio |
| RN-SEG-001; RN-AUD-001/002/003 | Autorización específica e histórico/trazabilidad |
| CU-040/041/042/043 | Fronteras de intento, evaluación, información posterior y determinación individual |

DA-043 justificado por ámbito, cobertura, suficiencia, alcance menor y conservación exigible. DS evaluado conforme a DS-000 §§5/6.1: pluralidad de destinatarios no implica interacción directa con ellos; recuperar y sintetizar información disponible no aporta colaboración temporal adicional confirmada que justifique otro diagrama sobre este DA. No se ejecuta canal o espera abierta desde envío. No se crea ni reserva DS; reevaluar ante colaboración externa, automatización o diseño con interacción adicional pertinente. UCD diferido a futura vista temática útil.

**Nombre UML:** Determinar una visión agregada de los Resultados de comunicación.

**Documentation exacta del Use Case:**

> Permite al Usuario autorizado obtener una visión conjunta sustentada de los Resultados individuales de una Notificacion, precisando ámbito, cobertura y límites sin sustituirlos ni presentar un alcance menor como totalidad.

**Association Usuario → Determinar una visión agregada de los Resultados de comunicación — Documentation exacta:**

> Usuario solicita y recibe una visión conjunta dentro del ámbito autorizado, con cobertura y límites explícitos, sin que la solicitud acredite éxito total, concluya recorridos o realice otra comunicación.

## 8. Aceptación y estado

**Primera consolidación 2026-10-09:** CU-044, DA-043 y guía DA 1.0 Consolidados tras fase persistida En revisión, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables. DA: 43 criterios, 39 conformes y cuatro no aplicables. XMI corregido confirma 24 nodos, dos particiones y 28 flujos; Documentation de Sistema y Fin subsanada. Imagen previa revisada como complemento visual. Sin cambios adicionales necesarios en Visual Paradigm. Guía CU 0.1 En elaboración con revisión documental completada y materialización futura pendiente. DS evaluado sin nuevo identificador.

Contraste material cerrado 2026-10-09 mediante fav(20261009-185928).xmi: 24 nodos, dos particiones, 28 Control Flows sin nombre, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, pertenencias, extremos y Documentation de diagrama, particiones y nodos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres alcances confluyen antes de conservación y dos impedimentos previos al otro Merge; tres comunicaciones finales alcanzan Fin. Imagen DA-043 — Determinar una visión agregada de los Resultados de comunicación.jpg revisada junto a fav(20261009-185545).xmi; Documentation de Sistema y Fin subsanada en el XMI actualizado. No se afirma disponer de imagen posterior. Revisión visual y estructural complementarias; sin cambios adicionales necesarios en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-09 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 y NOM-004. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuente/DA/guías, referencias, enlaces y rutas relativas, dependencias, terminología, pendientes, estado, versión, fecha y trazabilidad. Se conservan criterios literales y evidencias individuales.

PRC-014 §§8.35/9.34 respalda visión general cuando resulte necesaria, derivada de Resultados individuales sin eliminarlos o sustituirlos. Usuario se deriva de actuaciones autorizadas de §7.6; no se atribuye interfaz literal de consulta al proceso. RF-NOT-005/RN-NOT-005/009 y DOM-003 §10.11 preservan información individual; RF-NOT-007/RN-NOT-011 y DOM-003 §10.10 distingue estado general y no prescribe algoritmo agregado. Autorización específica conforme a RN-SEG-001.

Ámbito identifica una Notificacion y conjunto solicitado: totalidad o subconjunto legítimo. Cobertura completa del subconjunto no prueba totalidad de Notificacion. Solicitud no autorizada se impide sin reducir silenciosamente alcance o revelar información restringida. Contexto esencial no identificable impide valoración; lagunas dentro de ámbito identificable pueden expresarse como límites. Cada NotificacionDestinatario preserva identidad y significado, sin fusionar por Persona, canal o etiqueta.

La visión solicitada puede ser descriptiva y expresar diversidad, Resultados ausentes o límites conocidos cuando satisfaga finalidad y reglas. No exige universalmente concluir todos los recorridos o producir un único valor. Si no puede sustentarse lo solicitado, se valora alcance menor útil y admisible, con diferencia explícita; si tampoco es sustentable, se precisan límites. No presentar valores conocidos como totalidad, ausencia de Resultado como fallo o dato anterior como recién verificado. Un éxito o fallo individual no acredita totalidad. Coincidencia de etiquetas no acredita equivalencia de significado o fundamento.

No se inventa fórmula de mayoría, peor Resultado, último valor, prioridad de canal o ponderación universal. Regla esencial no interpretable se comunica como límite, sin conclusión ficticia; descripción de lo conocido sólo cuando conserva utilidad y alcance admisible. No se fuerza conclusión individual o invoca CU-043 por cada destinatario. Visión suficientemente sustentada sobre ámbito completo no equivale automáticamente a Resultado global definitivo de recorridos todavía abiertos.

Estado general, estado individual y Resultado individual permanecen diferenciados; no hay cambio automático de estado general ni sobrescritura de Resultados. Tipo conserva apartados semánticos y hojas admisibles diferenciados; eventual clasificación agregada exige justificación y apartado responsable, sin catálogo rígido, clase ResultadoAgregado o atributo nuevo obligatorio. Opciones futuras compatibles pueden añadirse sin código por hoja; una etiqueta no aporta por sí sola reglas de combinación nuevas o capacidad técnica.

Conservación y trazabilidad exigibles se precisan antes de satisfacerlas. No se impone materializar un agregado en toda consulta. Ausencia legítima de agregado persistente es compatible con obligaciones satisfechas; obligación esencial desconocida, fallo, parcialidad o indeterminación no acredita cumplimiento. Visión calculada y conservación completa son distintos. Límite de síntesis completamente conservado no acredita conclusión agregada. Reiteración del mismo ámbito, fundamento y alcance no produce otro hecho ficticio; contexto relevante nuevo no se descarta por coincidir etiqueta.

PRC-014 §§8.36–8.37/9.35, RN-AUD-001/002/003 y fuentes individuales preservan fundamentos, histórico y contexto temporal cuando corresponda. Cambios actuales de contactos, preferencias, Plantilla, Configuracion, Tipo o reglas no reinterpretan hechos anteriores. Información posterior puede fundamentar otra visión preservando interpretación anterior exigible. Fechas funcionales pertinentes conservan significado y precisión conocida mediante Fecha/Tipo, sin tiempo técnico obligatorio. Auditoria complementa información funcional; fallos al comunicar no borran lo conservado.

CU-040 realiza intento, CU-041 evalúa procedencia, CU-042 registra información posterior y CU-043 determina Resultado final individual. CU-044 utiliza antecedentes disponibles sin llamadas include/extend obligatorias, otro intento o hecho externo nuevo. Búsqueda/listado general, agregación entre Notificaciones, estadísticas, coordinación automática y edición de reglas mantienen fronteras. No se declara totalmente cubierto PRC-014.

DA-043 distingue cinco decisiones, tres alcances de síntesis y tres comunicaciones finales. Guía secuencial de 24 pasos y 28 conexiones con Documentation junto al elemento y extremos por referencia auxiliar/nombre al existir ambos. Nombres y descripciones UML no incorporan códigos internos. DS evaluado conforme a DS-000 §§5/6.1: pluralidad de destinatarios y síntesis de información disponible no confirman colaboración temporal adicional que aporte claridad sobre DA. Sin interacción nueva de canal o espera abierta desde envío; no se reserva identificador. Reevaluar ante automatización, colaboración externa o diseño pertinente.

RF-000 0.9 En revisión, DOM-002 0.9 En revisión y DOM-003 1.3 Consolidado conservan estados. No quedan pendientes esenciales del objetivo delimitado; precisión futura de reglas compatibles no se confunde con fórmula universal ya decidida. Guía CU mantiene únicamente materialización/contraste en futura vista temática; no se acredita creación del Use Case ni se inicia UCD aislado, agrupamiento, clases, datos o implementación. Cierres previos permanecen.

Contraste material cerrado 2026-10-09 mediante fav(20261009-185928).xmi: 24 nodos, dos particiones, 28 Control Flows sin nombre, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, pertenencias, extremos y Documentation de diagrama, particiones y nodos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres alcances confluyen antes de conservación y dos impedimentos previos al otro Merge; tres comunicaciones finales alcanzan Fin. Imagen DA-043 — Determinar una visión agregada de los Resultados de comunicación.jpg revisada junto a fav(20261009-185545).xmi; Documentation de Sistema y Fin subsanada en el XMI actualizado. No se afirma disponer de imagen posterior. Revisión visual y estructural complementarias; sin cambios adicionales necesarios en Visual Paradigm.

Esta revisión conserva comportamiento, Actor, nombres, Documentation y conexiones; añade criterios, evidencias, cierre y estados coordinados.
Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43).

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: obtener visión conjunta interpretable con ámbito, cobertura y límites. |
| 2 | existe un actor externo justificable; | Conforme | Usuario externo derivado de actuaciones autorizadas de PRC-014 §7.6, derivación declarada. |
| 3 | el actor principal está correctamente identificado; | Conforme | Usuario con autorización específica del alcance solicitado y conservación exigible. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin secundarios obligatorios; no hay contacto directo con destinatarios confirmado. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Síntesis, reglas y conservación no se convierten en Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | Usuario, Persona, destinatario y autorización diferenciados en §2. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa visión conjunta de intento, procedencia, información posterior y Resultado individual. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | No crea CU por canal, etiqueta, combinación o recuento. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No absorbe comunicación integral, estadísticas o búsqueda general. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita una Notificacion, finalidad, ámbito y obligaciones aplicables. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud de visión conjunta por Usuario; no se atribuye interfaz literal a PRC. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencia y acceso iniciales; autorización, cobertura y conservación se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena identificación, ámbito, recuperación, síntesis y comunicación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 distingue alcance solicitado, alcance menor útil y límites de síntesis. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 diferencia impedimento previo de insuficiencia de conocimiento y fallo de conservación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 distingue alcance con conservación satisfecha, límites de conservación e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Tres alcances de síntesis y tres comunicaciones finales derivan del recorrido. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 referencia RN-NOT-005/009/011, RN-SEG-001 y RN-AUD-001/002/003. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-NOT-005 preserva información individual; RF-NOT-007 sólo delimita estado general. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-014 §§8.35/9.34 fundamenta visión; no se copia todo proceso como CU. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Notificacion, NotificacionDestinatario, Tipo, Fecha y estado general conservan significado. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Auditoria complementa histórico y no sustituye fundamentos o información individual. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | Comunica visión/alcance al Usuario, sin realizar otro envío. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.84–26.85 y PRC-014 sustentan selección. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 identifica aportaciones sin duplicar íntegramente fuentes responsables. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Relación funcional con CU-043 no impone llamada include ni relación UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin relación include definida que deba justificarse. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin relación extend definida que deba justificarse. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Antecedentes de intentos no crean interacción abierta o relación temporal UML. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association Usuario responde a participación externa; sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin algoritmo universal, framework, endpoint, transacción o entidad técnica impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | No usa documentación histórica como autoridad del recorrido actual. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora automáticamente elementos o comportamiento antiguos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensible con fuentes vigentes sin consultar histórico. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-043 justificado por ámbito, cobertura, alcance menor y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §§5/6.1; sin colaboración temporal adicional confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | No se crea DS por pluralidad de destinatarios o cálculo; reevaluar si cambia colaboración. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No convierte agregado, consulta o fundamentos en clase/atributo persistente obligatorio. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Usuario canónico del paquete Actores. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía reutiliza mismo Use Case y Association en futuras vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation de CU/Association coincide en guía; DA conforme en XMI corregido. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no hay modificación de CU ya consolidado que propagar. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU e inventario coordinados con 1.0; futura materialización CU diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de primera consolidación 1.0. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Descripciones sin códigos internos; Tipo mantiene apartados y hojas diferenciados. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendientes esenciales: reglas no interpretables se expresan como límites, sin fórmula ficticia. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, fundamentos e histórico preservados para evolución compatible. |

Revisión global cerrada, sin pendientes esenciales de este objetivo.


## Revisión acotada de ámbito — 2026-11-19

Se revisan autorización, ámbito de Empresa, separación de Persona y límites de gestión. Precisión compatible del alcance ya autorizado: se conserva Consolidado. No cambian actor, objetivo, flujos ni Documentation UML; no se afirma un nuevo contraste material. La revisión no equivale al cierre global del bloque. Las vistas agrupadas mantienen sus identidades y asociaciones.
