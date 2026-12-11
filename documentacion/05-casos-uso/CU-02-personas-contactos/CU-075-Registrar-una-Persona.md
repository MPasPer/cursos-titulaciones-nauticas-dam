# CU-075 — Registrar una Persona

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-075 — Registrar una Persona |
| **Identificador** | CU-075 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-19 |
| **Última revisión** | 2026-10-19 |
| **Descripción** | Permite al Gestor registrar una Persona física bajo facultad específica, de forma independiente o desde la creación o mantenimiento de un contexto donde participará, conservando identidad personal e histórico y comunicando el resultado para continuar, sin duplicar identidades ni conceder funciones o acceso automáticamente. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-001 · DOM-002 · DOM-003 · RF-000 · CU-058 · CU-074 · CU-075 · DA-074 |
| **Dependencias** | RN-PER-001/002 · RF-PER-001/002 · RN-SEG-004 · RN-AUD-001/002/003/004 · RF-CAL-001/006 · RN-CAL-001/002 · DOM-003 §§4.4/4.5/5.1/5.2 · Inventario §26.236 |
| **Palabras clave** | Persona, Gestor, identidad personal, alta contextual, función, histórico |

**Consolidación 2026-10-19:** CU-075, DA-074 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global. CU-075: 48 criterios, 45 conformes y tres no aplicables; DA-074: 43 criterios, 40 conformes y tres no aplicables. CU-074 **1.1 — Consolidado** tras revisión de ampliación: 48 criterios, 46 conformes y dos no aplicables. Guías CU-075/CU-074 **0.1 — En elaboración**, revisión documental completada y materialización/contraste temáticos futuros pendientes. DA-073/DS-019 y guías DA/DS conservan 1.0 Consolidado, sin cambios de modelo. RF-000/DOM-002 conservan 0.9 En revisión. Véase Inventario §26.239.

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance, condiciones y fronteras](#2-alcance-condiciones-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Recorrido principal](#4-recorrido-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Trazabilidad y representación UML](#7-trazabilidad-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Contraste material de DA-074](#9-contraste-material-de-da-074)
- [10. Revisión formal y global y primera consolidación](#10-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Registrar una Persona física como identidad personal común reutilizable, o reconocer inequívocamente una Persona existente admisible sin duplicarla. El Gestor puede iniciar el alta de forma independiente o desde creación/mantenimiento de Usuario u otro documento donde vaya a participar, sin exigir una especialización o cuenta previa.

| Elemento | Definición |
| --- | --- |
| Actor principal | Gestor bajo facultad específica de alta y alcance |
| Actores secundarios | Ninguno confirmado; Persona registrada sin interacción externa propia definida |
| Grupo | CU-02-personas-contactos |
| Disparador | Necesidad de conservar identidad personal, independiente o detectada durante otra actuación |
| Fuentes de la nueva capacidad | Decisión funcional §26.236, RN-PER-001/002 y RF-PER-001/002 |
| Resultado | Identidad nueva o existente admisible conservada; límites; no confirmación; impedimento |

No se atribuye a un PRC de otro ámbito un proceso íntegro de alta personal. El CU concreta este objetivo confirmado y su procedimiento; no es una copia del CU histórico. Inicio documental §26.237.

## 2. Alcance, condiciones y fronteras

**Identidad y contexto:** Persona es una persona física identificada. Información personal común conservada en Persona sin duplicarla al adquirir funciones. El contexto y Empresa responsables, cuando procedan, delimitan actuación y acceso; no se inventa una nueva asociación estructural o pertenencia universal. Alta independiente válida sin Alumno, Instructor, cuenta, matrícula o documento de origen. Desde contexto, identificar el trabajo de origen y preservar sus datos pertinentes; no crear un CU de alta por cada acceso al mismo procedimiento.

**Suficiencia y duplicidad:** determinar identidad, información suficiente y legitimidad según reglas responsables, sin DNI/NIE, email, teléfono, sexo, dirección o prueba documental universal inventados. Regla esencial desconocida o identidad ambigua impide. Contrastar antecedentes dentro de facultad; no revelar datos ajenos por buscar equivalencias. Nombre o contacto coincidentes no prueban identidad. Persona existente inequívoca puede reconocerse/reutilizarse sin crear otra; si requiere modificación, fusión o corrección, no hacerlas silenciosamente ni duplicar para evitarlas. No introducir políticas técnicas de unicidad o catálogo cerrado de identidades.

**Función dentro del proyecto:** el Gestor precisa y determina la función o participación pertinente en su actuación responsable. La identidad de Persona, condición de Alumno/Instructor y participación contextual se representan mediante sus conceptos correspondientes. El alta personal prepara una identidad utilizable; no ejecuta de forma genérica todos los procedimientos para constituir funciones. En una actuación contextual podrán completarse las funciones y relaciones admitidas con sus propias facultades y validaciones, conservando resultados diferenciados. Sin función previa obligatoria ni función única universal.

**Seguridad:** RN-SEG-004 distingue función de Rol. Si se determina un Rol de acceso, requiere Usuario y UsuarioRol, facultad específica y reglas de asignación; no se asigna directamente a Persona. Alta personal no crea Usuario ni concede acceso. CU-074 registra Usuario con garantía efectiva inicial del Rol por defecto; CU-066 gestiona asignación adicional autorizada. La condición Gestor no equivale por sí sola a Administrador del Sistema ni a autorización universal. Persona–Usuario opcional 0..1 en ambos extremos; no vinculación automática por contacto o identidad semejante.

**Propuesta y actuación:** tras facultad, suficiencia e identidad, valorar admisibilidad. Para identidad existente suficiente, reconocer sin mantenerla silenciosamente. Para nueva, presentar información, finalidad, contexto y alcance antes de confirmación expresa. No confirmación no registra. Revalidar facultad, fuentes/reglas, identidad/equivalencia y propuesta inmediatamente antes de registrar. Cambio esencial, conflicto o equivalente surgido impide propuesta anterior; otra exige valoración y confirmación propias. Confirmación no suple regla o facultad ausentes.

**Conservación y continuidad:** alta válida conserva identidad e información admitida, fundamento, origen, actor real, Fechas funcionales e histórico exigibles, independiente de Auditoria. Comprobar resultado completo antes de comunicar éxito. Ante parcialidad/fallo/indeterminación comunicar hechos y límites sin éxito ficticio ni rollback supuesto. Si hay origen, devolver referencia identificable para continuar y revalidar sus condiciones; no afirmar que documento, participación, función o vínculo se hayan completado. Persona creada válidamente no desaparece porque después se cancele el documento de origen; no imponer eliminación o reversión automáticas. Fallo de comunicación no elimina el hecho ya conservado.

Fuera: edición/fusión/corrección general de Persona, autorregistro, altas masivas/migración, política universal de identificación, creación de todas las especializaciones o participaciones, vínculo posterior con Usuario, credenciales, catálogos/seguridad, contactos y Documentos como altas automáticas, atributos/métodos/datos e implementación. CU-058 conserva contacto para elemento existente; CU-055/056 documentación; los restantes procesos mantienen sus propios resultados.

## 3. Disparador y precondiciones

Gestor solicita alta personal con alcance inicial identificable, directamente o desde trabajo de origen pertinente. La solicitud no presume facultad, datos suficientes o identidad nueva. No exigir Persona inexistente como precondición: debe comprobarse posible identidad conservada. Facultad y reglas se comprueban antes de consultas protegidas. Si hay origen, su autorización no basta para esta alta ni el éxito del alta completa su actuación.

## 4. Recorrido principal

1. Gestor solicita alta; Sistema identifica actor, alcance y origen y comprueba autorización específica.
2. Gestor precisa identidad, finalidad y función prevista pertinente. Sistema recupera antecedentes/reglas permitidos y comprueba suficiencia.
3. Contrasta identidad sin conflicto y valora admisibilidad. Si hay Persona existente inequívoca admisible, conserva reconocimiento sin duplicar.
4. Para alta nueva, presenta propuesta; Gestor confirma o no confirma. No confirmación conserva decisión y comunica sin alta.
5. Revalida identidad, facultad, reglas, equivalencia, alcance y continuidad antes de registrar; cambio esencial impide propuesta anterior.
6. Registra identidad personal común, conserva fundamento e histórico y comprueba conservación exigible.
7. Comunica identidad nueva o existente y alcance; con origen aporta referencia para continuar y revalidar. Si conservación incierta, comunica hechos/límites sin Persona completa ficticia.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Alta independiente sin función/cuenta previa | Admitir si cumple identidad, facultad y reglas; no crear origen ficticio |
| Alta desde creación/mantenimiento | Conservar referencia al origen y su trabajo pertinente; misma alta personal, no procedimiento duplicado |
| Facultad, reglas o información esenciales insuficientes | Impedir y conservar motivo permitido |
| Identidad ambigua/conflictiva | Impedir sin fusión, sustitución o duplicación para eludir conflicto |
| Persona existente inequívoca admisible | Reconocer identidad sin repetir alta, editarla o asignar funciones |
| No confirmación | Conservar decisión y comunicar sin nueva Persona |
| Cambio esencial antes de registrar | Impedir propuesta anterior; nueva valoración/confirmación si procede |
| Parcialidad/fallo/indeterminación de conservación | Hechos y límites; no éxito completo ni retorno de identidad nueva ficticia |
| Origen modificado o cancelado posteriormente | Mantener estado real de identidad; revalidar continuación sin rollback automático |

## 6. Postcondiciones e histórico

Éxito de alta: Persona nueva inequívoca, información admitida, finalidad/alcance, origen pertinente, actor, Fechas y fundamento/histórico exigibles conservados. Equivalente: identidad existente suficientemente reconocida dentro del alcance, sin nueva Persona o cambios silenciosos. No confirmación/impedimento previo no crea Persona por esa propuesta. Límites no acreditan ausencia absoluta de efectos. La continuación del contexto de origen usa identidad real y vuelve a comprobar sus propias condiciones; no presume función, cuenta, vínculo o documento completados. Fechas funcionales distintas de marcas técnicas, histórico no reconstruido desde datos actuales, Auditoria complementaria. Sin unicidad general por Tipo, ramas fijas o número universal de contactos/documentos.

## 7. Trazabilidad y representación UML

RN-PER-001/002 y RF-PER-001/002 formalizan la decisión del responsable funcional (§26.236). DOM-001 Persona y DOM-003 §§4.4/4.5/5.1/5.2: identidad común, Alumno e Instructor como especializaciones, participación contextual propia y Usuario opcional 0..1 en ambos extremos. RN-SEG-004 separa función y seguridad; RN-AUD-001/002/003/004 conserva significado histórico y actor/origen; RF-CAL-001/006 y RN-CAL-001/002 para Fechas pertinentes. Tipo según RF-CFG-005/RN-CFG-009 sólo cuando resulte aplicable, sin obligación universal añadida. RF-000/DOM-002 conservan 0.9 En revisión.

Antecedente H2: Relaciones_Unificadas.md, Clase 33 §§6.1–6.5, e inventario histórico de clases. No importar personas jurídicas, campos obligatorios, códigos Tipo, FK/índices/constraints o unicidad por documento del diseño histórico; el dominio activo y la decisión funcional rigen esta alta. Inventarios de fuentes mantienen procedencia sin nueva fuente externa. La nueva fuente de decisión es el responsable funcional, trazado en §26.236.

Actor **Gestor**, Use Case **Registrar una Persona** y Association sin nombre; reutilizar elementos canónicos en futura vista temática, sin UCD individual aislado o Actors por Persona no interactiva/Tipo/Auditoria. La entrada desde otros CU no establece automáticamente include/extend; debe justificarse según su semántica y cobertura.

**Documentation exacta del Use Case:**

> Permite al Gestor registrar una Persona física bajo facultad específica, de forma independiente o desde la creación o mantenimiento de un contexto donde participará, conservando identidad personal e histórico y comunicando el resultado para continuar, sin duplicar identidades ni conceder funciones o acceso automáticamente.

**Documentation exacta de la Association:**

> El Gestor solicita y precisa el alta de Persona, identifica su contexto y función prevista cuando corresponda, confirma o no confirma la propuesta y recibe la identidad conservada o los límites para continuar su trabajo bajo autorización específica.

DA-074 útil por entrada independiente/contextual, facultad, identidad/equivalencia, confirmación/revalidación, conservación y retorno con resultado real. DS evaluado según DS-000 §§5/6.1: en este alcance no se ha identificado colaboración temporal adicional que aporte información frente al DA; no inventar servicios, clases técnicas, sistema externo o una segunda coordinación sólo por la entrada contextual. No nuevo DS por ahora. DS-019 conserva su colaboración de Usuario/asignación inicial; no representa el alta personal.

## 8. Aceptación y estado

**Consolidación 2026-10-19:** CU-075, DA-074 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global. CU-075: 48 criterios, 45 conformes y tres no aplicables; DA-074: 43 criterios, 40 conformes y tres no aplicables. CU-074 **1.1 — Consolidado** tras revisión de ampliación: 48 criterios, 46 conformes y dos no aplicables. Guías CU-075/CU-074 **0.1 — En elaboración**, revisión documental completada y materialización/contraste temáticos futuros pendientes. DA-073/DS-019 y guías DA/DS conservan 1.0 Consolidado, sin cambios de modelo. RF-000/DOM-002 conservan 0.9 En revisión. Véase Inventario §26.239.

Revisión y evidencia en la sección final de este documento. Las notas previas son antecedentes, sin pendientes operativos incompatibles con este cierre.

## 9. Contraste material de DA-074

**Cierre material 2026-10-19:** DA-074 — Registrar una Persona, imagen y fav(20261019-140046).xmi conformes: 30 nodos, dos particiones, 37 Control Flows y 16 guardas, sin diferencias en nombres, tipos, Documentation, pertenencias, extremos o guardas. Sin correcciones pendientes en Visual Paradigm. CU-075, DA-074 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.238). CU-074 1.1 En elaboración mantiene pendiente revisión documental de su ampliación; DA-073/DS-019 conservan sus cierres independientes.

**Entrega:** DA-074 — Registrar una Persona.jpg y fav(20261019-140046).xmi recibidos el 2026-10-19. Imagen local abierta e inspeccionada independientemente pese al aviso de ruta ausente. Adjuntos conservados sin modificación. Conformidad limitada a DA-074; no acredita los demás diagramas contenidos en el XMI.

**Contraste estructural:** 30 nodos: 18 Actions, ocho Decision Nodes, dos Merge, Initial y Activity Final; dos particiones Gestor/Sistema, 37 flujos tanto en modelo como representación y 16 guardas sí/no. Correspondencia completa con tabla canónica y guía: nombres, tipos UML, Documentation de diagrama/particiones/nodos, pertenencias y extremos. Multiconjunto de conexiones idéntico al previsto, sin duplicadas, omitidas, adicionales o con nombre; guardas sólo en decisiones. Actions con una entrada/salida; decisiones una entrada y dos salidas guardadas; Merge con entradas alternativas y una salida. Inicio sin entrada, Fin con cuatro entradas/sin salida.

**Responsabilidades y recorrido:** Gestor contiene Inicio/solicitud/precisión/confirmación y su decisión (1/2/5/15/16), Sistema restantes. Contexto de origen identificado antes de facultad, identidad y admisibilidad. Equivalente 12 [sí] → 13 → Merge 21 sin registrar; alta nueva 12 [no] → 14/15/16 → revalidación 17/18 → registro 19 e histórico 20 → Merge 21. Completitud 22 conduce a 23 o límites 24; no confirmación 16 [no] → 25/26. Impedimentos 4/7/9/11/18 → Merge 27 → 28/29. Comunicaciones 23/24/26/29 → Fin 30. Diez caminos documentados, todos los nodos alcanzables con continuación a Fin; sin concurrencia, bucle, espera o interrupción. Función prevista no se convierte en Rol ni en participación completada; retorno comunica identidad real y obliga a revalidar el origen.

**Revisión visual independiente:** particiones delimitadas, nombres completos legibles, guardas visibles y recorrido principal identificable. Saltos distinguen cruces de convergencias; la rama de identidad existente rodea la nueva alta hasta el Merge propio, sin concurrencia aparente. No confirmación y columna de impedimentos separadas del registro. Cuatro resultados diferenciados llegan a Fin. Sin nombres recortados, conexiones ambiguas o ajustes visuales pendientes. El XMI complementa esta inspección, no la sustituye.

**Estado:** contraste material de DA-074 cerrado. No se requiere nueva imagen o XMI mientras no cambie el modelo. Pendiente revisión formal/global de CU-075/DA-074 y guías con fase En revisión guardada antes de consolidación; revisar también ampliación documental CU-074/guía, con sus límites propios. Futura vista temática CU pendiente y DS evaluado sin nuevo identificador. Fuentes normativas siguen 0.9 En revisión; no se inicia implementación ni se reabre material de otros diagramas.


## 10. Revisión formal y global y primera consolidación

**Consolidación 2026-10-19:** CU-075, DA-074 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global. CU-075: 48 criterios, 45 conformes y tres no aplicables; DA-074: 43 criterios, 40 conformes y tres no aplicables. CU-074 **1.1 — Consolidado** tras revisión de ampliación: 48 criterios, 46 conformes y dos no aplicables. Guías CU-075/CU-074 **0.1 — En elaboración**, revisión documental completada y materialización/contraste temáticos futuros pendientes. DA-073/DS-019 y guías DA/DS conservan 1.0 Consolidado, sin cambios de modelo. RF-000/DOM-002 conservan 0.9 En revisión. Véase Inventario §26.239.

**Normas y fase:** aplicados CU-000 §25, DA-000 §19, DS-000 §§5/6.1 para decisión de no crear un nuevo DS, ARQ-000 §21.18, NOM-001 §14.4/14.5, NOM-002 §§24.8/24.9 y reglas de Actor/Activity Partition, NOM-004 §§9/10. Guardadas fases 0.1 En revisión de CU-075/DA-074/guía DA y 1.1 En revisión de CU-074 antes de decidir consolidación. Guías CU con ciclo de futura materialización independiente. Matrices literales por criterio con evidencia, no acreditación de vistas CU aún no construidas.

**Fuentes, objetivo y Actor:** RN-PER-001/002 y RF-PER-001/002 formalizan la decisión directa del responsable funcional (§26.236). Objetivo de identidad personal autónomo, Gestor bajo facultad específica; alta independiente o desde documentos participantes reutiliza identidad/capacidad y conserva trabajo de origen. DOM-001 Persona y DOM-003 §§4.4/4.5/5.1/5.2 mantienen persona física, información común y especializaciones/participaciones propias. Usuario opcional 0..1 en ambos extremos. CU-058 contacto y CU-074 cuenta conservan objetivos distintos. No PRC de otro ámbito presentado como procedimiento completo personal.

**Identidad, funciones y seguridad:** información suficiente conforme a reglas responsables, sin documento, email, sexo, contacto o cuenta universales impuestos. Identidad ambigua o condición esencial desconocida impide; coincidencia de nombre/contacto no prueba identidad ni autoriza fusión, corrección o duplicación. Equivalente requiere Persona existente inequívoca y admisible en alcance sin mantenimiento silencioso. El Gestor determina la función pertinente en su procedimiento responsable; no se crea automáticamente toda especialización o participación por registrar Persona. RN-SEG-004 mantiene Rol de seguridad para Usuario/UsuarioRol y no para función de Persona. Gestor no adquiere facultad universal de cuentas o asignaciones por el alta personal.

**Propuesta, efectos y continuidad:** alta nueva con presentación, confirmación y revalidación de facultad, identidad/equivalencia, reglas y alcance. Cambio esencial impide propuesta anterior; no confirmación no registra. Conservación de identidad, información admitida, finalidad/fundamento, contexto/origen, actor y Fechas/histórico exigibles antes de resultado completo. RN-AUD-001/002/003/004 mantiene histórico independiente de Auditoria y origen real; RF-CAL-001/006 y RN-CAL-001/002 distinguen Fecha funcional y marca técnica, naturaleza/precisión y multiplicidad pertinentes. Tipo sólo cuando proceda, sin ramas fijas o unicidad general. Parcialidad o indeterminación comunica hechos/límites sin éxito ficticio, ausencia absoluta de efectos o rollback supuesto; fallo posterior de comunicación no elimina alta válida.

Desde contexto, resultado devuelve identidad identificable para continuar y revalidar documento, vínculo, función o participación según sus propias reglas. No equivale a haberlos completado. Cancelación del origen no elimina automáticamente identidad reutilizable conservada. No CU distinto por punto de entrada, include/extend forzado, interfaz, transacción o clase técnica inventados. La pauta transversal de RF-000 §7.7 se aplica a elementos participantes con fuente propia y facultades, no a cualquier concepto desde cualquier documento.

**Ampliación CU-074:** §13, frontera y paso 2 admiten iniciar CU-075 por Gestor autorizado y volver con Persona realmente conservada; no se presupone que Administrador y Gestor sean el mismo Actor ni que una facultad implique la otra. Comprobar identidad, vínculo opcional singular y nueva continuidad de propuesta/garantía de Usuario. Cancelación/impedimento/límites personales no crean vínculo ficticio; continuar sin Persona sólo como propuesta propia admitida, sin adaptar silenciosamente lo confirmado. Usuario válido conserva asignación inicial efectiva del Rol por defecto según RN-SEG-002/RF-SEG-001, sin fase estable de cuenta sin Rol ni capacidad directa desde Configuracion.

Revisado impacto según criterio CU 43: CU-074 y guía CU/índice/inventario actualizados. DA-073 y DS-019 y sus guías se conservan byte a byte respecto al inicio de esta revisión: siguen comprobando Persona existente si se propone; no pretenden representar el alta personal complementaria externa. Nombres, Documentation, extremos, guardas, participantes y operandos exactos inalterados. Sus cierres previos conservan alcance, no se extienden a un recorrido nuevo no dibujado; no es necesaria nueva exportación por la ampliación de frontera. Tampoco se añade Gestor a sus diagramas por inferencia. Use Case/Association y Actor canónicos de CU-074 compatibles, sin cambio de textos exactos.

**DA-074, construcción y material:** 30 nodos, dos particiones, 37 flujos y 16 guardas; 18 Actions, ocho decisiones, dos Merge, Initial y Activity Final. Diez caminos comprobados, nodos alcanzables con continuación a Fin; alta sólo tras presentación, confirmación y revalidación; equivalente sin alta y cuatro resultados diferenciados. Sin Fork/Join, bucle, espera o interrupción. Fuente/guía coinciden: 30 pasos con tipo/nombre/partición/posición y Documentation íntegra local, 37 flujos con extremos/guardas cuando existen ambos nodos. Actor Gestor general reutilizado y partición contextual diferenciada según NOM-002; sin conexiones artificiales Actor–Partition.

Imagen DA-074 — Registrar una Persona.jpg inspeccionada independientemente y fav(20261019-140046).xmi contrastado en §26.238: nombres, tipos, Documentation, pertenencias, extremos y guardas sin diferencias. Legibilidad, cruces/convergencias, rama equivalente, no confirmación, impedimentos y cuatro finales conformes. Cierre material de esa entrega mantenido, sin modificar campos UML; no se requieren nuevos adjuntos. No se extiende revisión material a otros diagramas del XMI.

**DS, UCD y guías:** DA aporta representación suficiente del alcance actual; no colaboración temporal adicional confirmada que justifique DS nuevo según DS-000 §§5/6.1. No se descarta por ausencia de externo; no se inventan lifelines o servicios para fabricarlo. Futura vista temática CU evaluará objetivos y asociaciones sin duplicar Actor/Use Case o forzar include/extend. Guías CU mantienen propiedades y Documentation exacta compatibles con fuentes; revisión documental cerrada sin afirmar materialización temática. DA construido no acredita por sí solo Use Case/Association de esa vista.

**Histórico y gobierno:** H2, inventario de clases y Relaciones_Unificadas.md Clase 33 §§6.1–6.5, apoyo contrastado. No importar personas jurídicas, documento/sexo obligatorios, códigos Tipo, servicios, métodos, unicidades técnicas, FK/índices/constraints del histórico. Inventarios de fuentes conservan procedencia sin nueva fuente externa; la decisión funcional nueva está trazada en §26.236 y formalizada en RN/RF-PER. RF-000/DOM-002 siguen 0.9 En revisión sin consolidación global implícita. Revisión actual comprensible sin consultar el histórico.

Comprobados propósito, alcance, estructura, coherencia interna/transversal, fuentes, referencias, enlaces/rutas, dependencias, términos, ejemplos, pendientes, cabeceras, fecha, versiones/estados y trazabilidad según ARQ-000 §21.18. Sin pendiente esencial de estos objetivos; detalle futuro de datos/identificación no se convierte en política inventada. Pausa DC-031, implementación, atributos/métodos/datos y otros objetivos independientes. Índices e inventario reflejan decisiones actuales; notas fechadas previas permanecen como antecedentes y quedan sustituidas operativamente por este cierre.

| Nº | Criterio literal | Resultado | Evidencia y alcance |
| ---: | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar identidad personal común nueva o reconocer existente admisible como objetivo propio. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3/4: Gestor externo solicita, precisa y confirma o no confirma nueva alta. |
| 3 | el actor principal está correctamente identificado; | Conforme | §§1/2/7: Gestor confirmado en decisión §26.236 y RN/RF-PER; facultad específica conforme a CU-000 §9.5 bis. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: Persona registrada carece de interacción externa propia; no Actor secundario ficticio. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: Persona no interactiva, Tipo, Auditoria y documento de origen no se convierten en Actors. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: identidad, especializaciones, función/participación y seguridad del Usuario diferenciadas. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §§1/2: CU-058 registra contacto para elemento existente, CU-074 registra Usuario; no duplican Persona. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §1: alta de identidad común reutilizable con resultado propio, no un control trivial. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: alta personal no agrupa constitución de todas las funciones, cuentas o participaciones. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: una identidad física, alcance independiente/contextual, suficiencia, duplicidad y límites explícitos. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 y DA: necesidad personal inicia solicitud identificable, directa o desde origen pertinente. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto inicial identificable; facultad, identidad, reglas y admisibilidad son comprobaciones del flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: contexto/facultad, identidad/suficiencia, admisibilidad/equivalente, propuesta, confirmación/revalidación, conservación y resultado. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: alta independiente/contextual, Persona existente y no confirmación con continuidad propia. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: conflictos/insuficiencia previos y parcialidad o indeterminación tras actuación separados de no confirmación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: Persona nueva o existente identificada con fundamento/histórico; sin identidad o participación ficticias. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultados comunicados derivan de alta, reconocimiento, límites, no confirmación o impedimento. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-PER-001/002, RN-SEG-004, RN-AUD y RN-CAL desde DOM-002 responsable. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §7: RF-PER-001/002 directos; temporalidad y clasificación contextuales sin política universal inventada. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §1: no se atribuye a PRC de otro ámbito el procedimiento íntegro del alta personal. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §§2/7: Persona física e información común; Alumno/Instructor y Usuario opcional conservan identidad y relaciones vigentes. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§2/6/7: Auditoria complementa histórico y no es Actor externo. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §§4–6: cuatro resultados comunican estado real e identidad para revalidar origen cuando exista. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: decisión funcional §26.236 formalizada en RN/RF-PER justifica objetivo y Actor. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: trazabilidad puntual; no duplicación íntegra de normas o procesos en lugar de especificar objetivo. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: entrada contextual y relación funcional no imponen relación UML de invocación. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplica | §7: no include confirmado. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplica | §7: no extend confirmado. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §7: iniciar desde otro CU no convierte secuencia temporal automáticamente en include/extend. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7 y guía CU: Association Actor–objetivo, sin conexiones decorativas o Actors internos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin framework, atributos, datos, mecanismos de persistencia o rollback impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §7: H2 Clase 33 sólo apoyo contrastado con fuentes activas. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §7: no importar personas jurídicas, campos obligatorios, códigos Tipo, servicios o constraints históricos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: comportamiento autosuficiente con dominio y nuevas reglas/requisitos vigentes. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática evaluada sin UCD individual aislado o construcción ficticia. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA-074 justificado por decisiones, equivalencia, confirmación/revalidación, conservación y retorno. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS evaluado según DS-000 §§5/6.1; no colaboración temporal adicional confirmada que mejore este alcance. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: no nuevo DS por mera entrada contextual, correspondencia numérica o antecedente histórico. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §7: término contextual no crea automáticamente Actor, clase, lifeline o conector. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: reutilización del Gestor canónico con Documentation general exacta; futura materialización declarada pendiente. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3: Use Case y Association reutilizables entre vistas sin duplicar objetivo. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7 y guía CU: texto exacto, nombres y extremos coinciden; contraste material de futura vista CU pendiente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplica | Primera consolidación de CU-075; impacto sobre CU-074 se revisa separadamente con criterio 43 aplicable. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU e inventario §26.239 reflejan 1.0 Consolidado y futuro material CU independiente. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión guardada antes de primera consolidación 1.0, según ARQ-000 §21.18/NOM-001 §14.4. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §2: Persona, función, participación, Usuario, Rol por defecto, Fecha, Tipo e histórico según fuentes activas. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/5/6: sin pendiente esencial del objetivo; detalle de identificación procede de reglas responsables, no campos universales inventados. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§2/6/7: identidad común, contexto/origen y responsabilidad histórica preservados para evolución. |
